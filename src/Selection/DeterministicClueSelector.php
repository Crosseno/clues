<?php

declare(strict_types=1);

namespace Crosseno\Clues\Selection;

use Crosseno\Clues\Contract\ClueScorerInterface;
use Crosseno\Clues\Contract\ClueSelectorInterface;
use Crosseno\Clues\Exception\InvalidClueValue;

final readonly class DeterministicClueSelector implements ClueSelectorInterface
{
    public const ALGORITHM_ID = 'sha256-score-order-v1';

    public function __construct(private ClueScorerInterface $scorer) {}

    public function select(array $candidates, ClueSelectionContext $context): ?ScoredClueCandidate
    {
        if (!array_is_list($candidates)) {
            throw new InvalidClueValue('Clue candidates must be a list.');
        }
        $scored = [];
        foreach ($candidates as $candidate) {
            if (!$candidate instanceof ClueCandidate) {
                throw new InvalidClueValue('Every clue candidate must be a ClueCandidate.');
            }
            $score = $this->scorer->score($candidate, $context);
            $tie = hash('sha256', self::ALGORITHM_ID . "\0" . $context->seed . "\0" . $candidate->clue->id->value);
            $scored[] = ['result' => new ScoredClueCandidate($candidate, $score), 'tie' => $tie];
        }
        usort($scored, static fn(array $left, array $right): int => $right['result']->score <=> $left['result']->score
            ?: $left['tie'] <=> $right['tie']
            ?: $left['result']->candidate->clue->id->value <=> $right['result']->candidate->clue->id->value);

        return $scored[0]['result'] ?? null;
    }
}
