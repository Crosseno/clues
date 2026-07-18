<?php

declare(strict_types=1);

namespace Crosseno\Clues\Model;

use Crosseno\Clues\Exception\InvalidClueValue;

final readonly class ClueDifficulty
{
    public function __construct(public int $value)
    {
        if ($value < 0 || $value > 100) {
            throw new InvalidClueValue('Clue difficulty must be from 0 through 100.');
        }
    }
}
