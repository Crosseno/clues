<?php

declare(strict_types=1);

namespace Crosseno\Clues\Assignment;

use Crosseno\Clues\Contract\AnswerClueProviderInterface;
use Crosseno\Clues\Contract\ClueAssignerInterface;
use Crosseno\Clues\Contract\ClueProviderInterface;
use Crosseno\Clues\Contract\ClueSelectorInterface;
use Crosseno\Clues\Contract\ClueSetValidatorInterface;
use Crosseno\Clues\Contract\ClueValidatorInterface;
use Crosseno\Clues\Exception\ClueAssignmentFailed;
use Crosseno\Clues\Query\ClueQuery;
use Crosseno\Clues\Selection\ClueCandidate;
use Crosseno\Clues\Selection\ClueSelectionContext;
use Crosseno\Clues\Selection\DeterministicClueSelector;
use Crosseno\Clues\Validation\ClueSetValidationContext;
use Crosseno\Clues\Validation\ClueValidationContext;
use Crosseno\Clues\Validation\ValidationCode;
use Crosseno\Clues\Validation\ValidationViolation;
use Crosseno\Core\Crossword\Crossword;

final readonly class DeterministicClueAssigner implements ClueAssignerInterface
{
    public const ALGORITHM_ID = 'deterministic-greedy-clue-assignment-v2';

    public function __construct(
        private ClueValidatorInterface $candidateValidator,
        private ClueSelectorInterface $selector,
        private ClueSetValidatorInterface $setValidator,
    ) {}

    public function assign(
        Crossword $crossword,
        ClueProviderInterface $provider,
        ClueAssignmentConstraints $constraints,
        ClueSeed $seed,
    ): ClueAssignmentResult {
        $targets = [];
        $answersByEntryIndex = [];
        foreach ($crossword->entries() as $index => $entry) {
            $answersByEntryIndex[$index] = $entry->answer;
            $targets[] = ['target' => new ClueTarget($index, $entry->answer, $entry->senseKey), 'placement' => $entry->placement->signature()];
        }
        usort($targets, static fn(array $left, array $right): int => $left['placement'] <=> $right['placement']
            ?: $left['target']->answer->key->value <=> $right['target']->answer->key->value
            ?: $left['target']->entryIndex <=> $right['target']->entryIndex);

        $constraintJson = json_encode($constraints, JSON_THROW_ON_ERROR | JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE);
        $usedIds = [];
        $usedTexts = [];
        $assignments = [];
        $missing = [];
        foreach ($targets as $item) {
            /** @var ClueTarget $target */
            $target = $item['target'];
            $otherAnswers = [];
            foreach ($answersByEntryIndex as $entryIndex => $answer) {
                if ($entryIndex !== $target->entryIndex) {
                    $otherAnswers[] = $answer;
                }
            }
            $validationContext = new ClueValidationContext(
                $constraints->language,
                $constraints->languageMatching,
                $constraints->targetDifficulty,
                $constraints->maximumDifficultyDelta,
                $constraints->lengthPolicy,
                $constraints->leakagePolicy,
                $constraints->missingSensePolicy,
                $otherAnswers,
            );
            $query = new ClueQuery(
                $target->senseKey,
                $constraints->language,
                $constraints->languageMatching,
                $constraints->types(),
                $constraints->maximumCandidatesPerEntry,
            );
            $candidates = [];
            $provided = $target->senseKey === null
                ? ($provider instanceof AnswerClueProviderInterface ? $provider->provideForAnswer($target->answer->key, $query) : [])
                : $provider->provide($query);
            foreach ($provided as $clue) {
                if (isset($usedIds[$clue->id->value]) || isset($usedTexts[$clue->text])) {
                    continue;
                }
                $candidateTarget = $target;
                if ($target->senseKey === null && $clue->senseKey !== null) {
                    $candidateTarget = new ClueTarget($target->entryIndex, $target->answer, $clue->senseKey->coreKey, $target->forms());
                }
                $candidate = new ClueCandidate($candidateTarget, $clue);
                if ($this->candidateValidator->validate($candidate, $validationContext) === []) {
                    $candidates[] = $candidate;
                }
            }
            $selectionSeed = hash('sha256', self::ALGORITHM_ID . "\0" . $seed->value . "\0" . $constraintJson . "\0" . $target->answer->key->value);
            $selected = $this->selector->select($candidates, new ClueSelectionContext($constraints->targetDifficulty, $selectionSeed));
            if ($selected === null) {
                $missing[] = new ValidationViolation(ValidationCode::MissingClue, 'No valid clue is available for answer ' . $target->answer->key->value . '.');
                continue;
            }
            $clue = $selected->candidate->clue;
            $usedIds[$clue->id->value] = true;
            $usedTexts[$clue->text] = true;
            $assignments[] = new ClueAssignment($target->entryIndex, $target->answer->key, $clue, $selected->score);
        }

        if ($missing !== [] && $constraints->missingCluePolicy === MissingCluePolicy::FailAssignment) {
            throw new ClueAssignmentFailed($missing[0]->message);
        }

        $clueSet = new ClueSet($assignments);
        $violations = $this->setValidator->validate($clueSet, new ClueSetValidationContext(
            \count($crossword->entries()),
            $constraints->targetDifficulty,
            $constraints->maximumMeanDifficultyDelta,
            $answersByEntryIndex,
            $constraints->leakagePolicy,
        ));

        // The standard set validator already reports missing coverage once.
        if ($missing !== [] && !array_filter($violations, static fn(ValidationViolation $violation): bool => $violation->code === ValidationCode::MissingClue)) {
            array_push($violations, ...$missing);
        }

        return new ClueAssignmentResult($clueSet, $violations, self::ALGORITHM_ID . '+' . DeterministicClueSelector::ALGORITHM_ID);
    }
}
