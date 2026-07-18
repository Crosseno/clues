<?php

declare(strict_types=1);

namespace Crosseno\Clues\Validation;

use Crosseno\Clues\Exception\InvalidClueValue;
use Crosseno\Lexicon\Language\LanguageCode;
use Crosseno\Lexicon\Language\LanguageMatchingPolicy;

final readonly class ClueValidationContext
{
    public function __construct(
        public LanguageCode $requestedLanguage,
        public LanguageMatchingPolicy $languageMatching,
        public int $targetDifficulty,
        public int $maximumDifficultyDelta,
        public ClueLengthPolicy $lengthPolicy = new ClueLengthPolicy(),
        public LeakagePolicy $leakagePolicy = new LeakagePolicy(),
        public MissingSensePolicy $missingSensePolicy = MissingSensePolicy::RejectAmbiguous,
    ) {
        if ($targetDifficulty < 0 || $targetDifficulty > 100 || $maximumDifficultyDelta < 0 || $maximumDifficultyDelta > 100) {
            throw new InvalidClueValue('Difficulty target and delta must be from 0 through 100.');
        }
    }
}
