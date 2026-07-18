<?php

declare(strict_types=1);

namespace Crosseno\Clues\Validation;

final readonly class ClueSetValidationContext
{
    public function __construct(
        public int $expectedEntryCount,
        public int $targetDifficulty,
        public int $maximumMeanDifficultyDelta,
    ) {
        if ($expectedEntryCount < 0 || $targetDifficulty < 0 || $targetDifficulty > 100
            || $maximumMeanDifficultyDelta < 0 || $maximumMeanDifficultyDelta > 100) {
            throw new \InvalidArgumentException('Invalid clue-set validation context.');
        }
    }
}
