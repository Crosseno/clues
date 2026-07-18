<?php

declare(strict_types=1);

namespace Crosseno\Clues\Validation;

use Crosseno\Clues\Contract\ClueValidatorInterface;
use Crosseno\Clues\Selection\ClueCandidate;
use Crosseno\Lexicon\Language\LanguageMatcherInterface;

final readonly class LanguageClueValidator implements ClueValidatorInterface
{
    public function __construct(private LanguageMatcherInterface $matcher) {}

    public function validate(ClueCandidate $candidate, ClueValidationContext $context): array
    {
        return $this->matcher->matches($context->requestedLanguage, $candidate->clue->language, $context->languageMatching)
            ? []
            : [new ValidationViolation(ValidationCode::LanguageMismatch, 'Clue language does not match the requested language policy.', $candidate->clue->id)];
    }
}
