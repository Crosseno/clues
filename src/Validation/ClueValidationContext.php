<?php

declare(strict_types=1);

namespace Crosseno\Clues\Validation;

use Crosseno\Clues\Exception\InvalidClueValue;
use Crosseno\Core\Answer\Answer;
use Crosseno\Lexicon\Language\LanguageCode;
use Crosseno\Lexicon\Language\LanguageMatchingPolicy;

final readonly class ClueValidationContext
{
    /** @var list<Answer> */
    private array $otherAnswers;

    /** @param list<Answer> $otherAnswers */
    public function __construct(
        public LanguageCode $requestedLanguage,
        public LanguageMatchingPolicy $languageMatching,
        public int $targetDifficulty,
        public int $maximumDifficultyDelta,
        public ClueLengthPolicy $lengthPolicy = new ClueLengthPolicy(),
        public LeakagePolicy $leakagePolicy = new LeakagePolicy(),
        public MissingSensePolicy $missingSensePolicy = MissingSensePolicy::RejectAmbiguous,
        array $otherAnswers = [],
    ) {
        if ($targetDifficulty < 0 || $targetDifficulty > 100 || $maximumDifficultyDelta < 0 || $maximumDifficultyDelta > 100) {
            throw new InvalidClueValue('Difficulty target and delta must be from 0 through 100.');
        }
        if (!array_is_list($otherAnswers)) {
            throw new InvalidClueValue('Other crossword answers must be a list.');
        }
        foreach ($otherAnswers as $answer) {
            if (!$answer instanceof Answer) {
                throw new InvalidClueValue('Every other crossword answer must be an Answer instance.');
            }
        }
        $this->otherAnswers = $otherAnswers;
    }

    /** @return list<Answer> */
    public function otherAnswers(): array
    {
        return $this->otherAnswers;
    }
}
