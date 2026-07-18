<?php

declare(strict_types=1);

namespace Crosseno\Clues\Validation;

use Crosseno\Clues\Contract\LanguageServiceProviderInterface;
use Crosseno\Clues\Exception\InvalidClueValue;
use Crosseno\Lexicon\Language\LanguageCode;

final readonly class InMemoryLanguageServiceProvider implements LanguageServiceProviderInterface
{
    /** @var array<string, LeakageLanguageServices> */
    private array $services;

    /** @param array<string, LeakageLanguageServices> $services Canonical language tag to services. */
    public function __construct(array $services)
    {
        foreach ($services as $language => $service) {
            if (!\is_string($language) || !$service instanceof LeakageLanguageServices) {
                throw new InvalidClueValue('Language services must be keyed by canonical BCP 47 language tags.');
            }
            new LanguageCode($language);
        }
        ksort($services, SORT_STRING);
        $this->services = $services;
    }

    public function forLanguage(LanguageCode $language): ?LeakageLanguageServices
    {
        return $this->services[$language->value] ?? null;
    }
}
