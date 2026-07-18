<?php

declare(strict_types=1);

namespace Crosseno\Clues\Selection;

use Crosseno\Clues\Assignment\ClueTarget;
use Crosseno\Clues\Model\Clue;

final readonly class ClueCandidate
{
    public function __construct(public ClueTarget $target, public Clue $clue) {}
}
