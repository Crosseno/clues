<?php

declare(strict_types=1);

namespace Crosseno\Clues\Validation;

use Crosseno\Core\Answer\Answer;

final readonly class ClueSetValidationContext
{
    /** @var array<int, Answer> */
    private array $answersByEntryIndex;

    /** @param array<int, Answer> $answersByEntryIndex */
    public function __construct(
        public int $expectedEntryCount,
        public int $targetDifficulty,
        public int $maximumMeanDifficultyDelta,
        array $answersByEntryIndex = [],
        public LeakagePolicy $leakagePolicy = new LeakagePolicy(),
    ) {
        if ($expectedEntryCount < 0 || $targetDifficulty < 0 || $targetDifficulty > 100
            || $maximumMeanDifficultyDelta < 0 || $maximumMeanDifficultyDelta > 100) {
            throw new \InvalidArgumentException('Invalid clue-set validation context.');
        }
        foreach ($answersByEntryIndex as $entryIndex => $answer) {
            if (!\is_int($entryIndex) || $entryIndex < 0 || !$answer instanceof Answer) {
                throw new \InvalidArgumentException('Entry answers must map non-negative entry indexes to Answer instances.');
            }
        }
        ksort($answersByEntryIndex, SORT_NUMERIC);
        $this->answersByEntryIndex = $answersByEntryIndex;
    }

    /** @return array<int, Answer> */
    public function answersByEntryIndex(): array
    {
        return $this->answersByEntryIndex;
    }
}
