<?php

declare(strict_types=1);

namespace Crosseno\Clues\Contract;

use Crosseno\Clues\Validation\LeakageLanguageServices;
use Crosseno\Lexicon\Language\LanguageCode;

interface LanguageServiceProviderInterface
{
    public function forLanguage(LanguageCode $language): ?LeakageLanguageServices;
}
