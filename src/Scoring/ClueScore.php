<?php

declare(strict_types=1);

namespace Crosseno\Clues\Scoring;

use Crosseno\Clues\Exception\InvalidClueValue;

final readonly class ClueScore
{
    public const MINIMUM = 0;
    public const MAXIMUM = 10_000;

    public static function assertValid(int $score): void
    {
        if ($score < self::MINIMUM || $score > self::MAXIMUM) {
            throw new InvalidClueValue('Clue score must be between 0 and 10,000 inclusive.');
        }
    }
}
