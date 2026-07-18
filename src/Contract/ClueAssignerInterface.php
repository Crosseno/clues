<?php

declare(strict_types=1);

namespace Crosseno\Clues\Contract;

use Crosseno\Clues\Assignment\ClueAssignmentConstraints;
use Crosseno\Clues\Assignment\ClueAssignmentResult;
use Crosseno\Clues\Assignment\ClueSeed;
use Crosseno\Core\Crossword\Crossword;

interface ClueAssignerInterface
{
    public function assign(
        Crossword $crossword,
        ClueProviderInterface $provider,
        ClueAssignmentConstraints $constraints,
        ClueSeed $seed,
    ): ClueAssignmentResult;
}
