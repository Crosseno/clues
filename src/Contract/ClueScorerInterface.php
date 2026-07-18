<?php

declare(strict_types=1);

namespace Crosseno\Clues\Contract;

use Crosseno\Clues\Selection\ClueCandidate;
use Crosseno\Clues\Selection\ClueSelectionContext;

interface ClueScorerInterface
{
    /** Returns a normalized fixed-point score from 0 through 10,000 inclusive. */
    public function score(ClueCandidate $candidate, ClueSelectionContext $context): int;
}
