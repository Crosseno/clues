<?php

declare(strict_types=1);

namespace Crosseno\Clues\Query;

use Crosseno\Clues\Exception\InvalidClueValue;
use Crosseno\Clues\Model\ClueType;
use Crosseno\Core\Answer\SenseKey;
use Crosseno\Lexicon\Language\LanguageCode;
use Crosseno\Lexicon\Language\LanguageMatchingPolicy;

final readonly class ClueQuery
{
    public const MAXIMUM_RESULTS = 10_000;

    /** @var list<ClueType> */
    private array $types;

    /**
     * @param list<ClueType> $types Empty means all types.
     */
    public function __construct(
        public ?SenseKey $senseKey,
        public LanguageCode $language,
        public LanguageMatchingPolicy $languageMatching,
        array $types = [],
        public int $maximumResults = 100,
    ) {
        if ($maximumResults < 1 || $maximumResults > self::MAXIMUM_RESULTS || !array_is_list($types)) {
            throw new InvalidClueValue('Clue query requires a list of types and 1 to 10,000 results.');
        }
        $unique = [];
        foreach ($types as $type) {
            if (!$type instanceof ClueType) {
                throw new InvalidClueValue('Every clue query type must be a ClueType.');
            }
            $unique[$type->value] = $type;
        }
        ksort($unique, SORT_STRING);
        $this->types = array_values($unique);
    }

    /** @return list<ClueType> */
    public function types(): array
    {
        return $this->types;
    }
}
