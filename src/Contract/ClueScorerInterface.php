<?php

declare(strict_types=1);

namespace Crosseno\Clues\Contract;

use Crosseno\Clues\Selection\ClueCandidate;
use Crosseno\Clues\Selection\ClueSelectionContext;

interface ClueScorerInterface
{
    public function score(ClueCandidate $candidate, ClueSelectionContext $context): int;
}
