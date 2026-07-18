<?php

declare(strict_types=1);

namespace Crosseno\Clues\Validation;

use Crosseno\Lexicon\Language\AnswerNormalizerInterface;
use Crosseno\Lexicon\Language\LexicalEquivalenceInterface;

final readonly class LeakageLanguageServices
{
    public function __construct(
        public AnswerNormalizerInterface $normalizer,
        public LexicalEquivalenceInterface $lexicalRelations,
    ) {}
}
