<?php

declare(strict_types=1);

namespace Crosseno\Clues\Validation;

use Crosseno\Clues\Exception\InvalidClueValue;

final readonly class ClueLengthPolicy
{
    public function __construct(public int $maximumBytes = 1_024, public int $maximumCells = 256)
    {
        if ($maximumBytes < 1 || $maximumCells < 1) {
            throw new InvalidClueValue('Validation length limits must be positive.');
        }
    }
}
