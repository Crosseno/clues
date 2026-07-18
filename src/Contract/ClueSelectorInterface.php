<?php

declare(strict_types=1);

namespace Crosseno\Clues\Contract;

use Crosseno\Clues\Selection\ClueCandidate;
use Crosseno\Clues\Selection\ClueSelectionContext;
use Crosseno\Clues\Selection\ScoredClueCandidate;

interface ClueSelectorInterface
{
    /** @param list<ClueCandidate> $candidates */
    public function select(array $candidates, ClueSelectionContext $context): ?ScoredClueCandidate;
}
