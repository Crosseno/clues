<?php

declare(strict_types=1);

namespace Crosseno\Clues\Validation;

use Crosseno\Clues\Assignment\ClueSet;
use Crosseno\Clues\Contract\ClueSetValidatorInterface;
use Crosseno\Clues\Contract\LanguageServiceProviderInterface;

final readonly class StandardClueSetValidator implements ClueSetValidatorInterface
{
    public function __construct(private ?LanguageServiceProviderInterface $services = null) {}

    public function validate(ClueSet $clueSet, ClueSetValidationContext $context): array
    {
        $assignments = $clueSet->assignments();
        $violations = [];
        if (\count($assignments) !== $context->expectedEntryCount) {
            $violations[] = new ValidationViolation(ValidationCode::MissingClue, 'Not every crossword entry has an assigned clue.');
        }
        $seenIds = [];
        $seenTexts = [];
        $difficulty = 0;
        foreach ($assignments as $assignment) {
            $id = $assignment->clue->id->value;
            $text = $assignment->clue->text;
            if (isset($seenIds[$id]) || isset($seenTexts[$text])) {
                $violations[] = new ValidationViolation(ValidationCode::DuplicateClue, 'A clue ID or exact clue text is assigned more than once.', $assignment->clue->id);
            }
            $seenIds[$id] = true;
            $seenTexts[$text] = true;
            $difficulty += $assignment->clue->difficulty->value;
        }
        if ($assignments !== []) {
            $mean = intdiv($difficulty + intdiv(\count($assignments), 2), \count($assignments));
            if (abs($mean - $context->targetDifficulty) > $context->maximumMeanDifficultyDelta) {
                $violations[] = new ValidationViolation(ValidationCode::DifficultyMismatch, 'Mean clue difficulty is outside the configured balance.');
            }
        }

        $answersByEntryIndex = $context->answersByEntryIndex();
        if ($answersByEntryIndex !== []
            && ($context->leakagePolicy->representation === LeakageRepresentation::DisplayText || $this->services !== null)) {
            foreach ($assignments as $assignment) {
                $otherAnswers = [];
                foreach ($answersByEntryIndex as $entryIndex => $answer) {
                    if ($entryIndex !== $assignment->entryIndex) {
                        $otherAnswers[] = $answer;
                    }
                }
                if ($otherAnswers === []) {
                    continue;
                }
                array_push(
                    $violations,
                    ...LeakageMatcher::findCrossEntryViolations(
                        $assignment->clue,
                        $otherAnswers,
                        $context->leakagePolicy,
                        $this->services,
                    ),
                );
            }
        }

        return $violations;
    }
}
