<?php

declare(strict_types=1);

namespace Crosseno\Clues\Scoring;

use Crosseno\Clues\Contract\ClueScorerInterface;
use Crosseno\Clues\Selection\ClueCandidate;
use Crosseno\Clues\Selection\ClueSelectionContext;

final readonly class DifficultyClueScorer implements ClueScorerInterface
{
    public function score(ClueCandidate $candidate, ClueSelectionContext $context): int
    {
        return 10_000 - (abs($candidate->clue->difficulty->value - $context->targetDifficulty) * 100);
    }
}
