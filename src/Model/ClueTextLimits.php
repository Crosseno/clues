<?php

declare(strict_types=1);

namespace Crosseno\Clues\Model;

use Crosseno\Clues\Exception\InvalidClueValue;

final readonly class ClueTextLimits
{
    public function __construct(public int $maximumBytes = 1_024, public int $maximumCells = 256)
    {
        if ($maximumBytes < 1 || $maximumCells < 1) {
            throw new InvalidClueValue('Clue text limits must be positive.');
        }
    }
}
