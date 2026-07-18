<?php

declare(strict_types=1);

namespace Crosseno\Clues\InMemory;

use Crosseno\Clues\Contract\ClueCatalogInterface;
use Crosseno\Clues\Exception\InvalidClueValue;
use Crosseno\Clues\Model\Clue;
use Crosseno\Clues\Model\ClueId;
use Crosseno\Clues\Query\ClueQuery;
use Crosseno\Lexicon\Language\LanguageMatcherInterface;

final readonly class InMemoryClueCatalog implements ClueCatalogInterface
{
    /** @var array<string, Clue> */
    private array $clues;

    /** @param iterable<Clue> $clues */
    public function __construct(iterable $clues, private LanguageMatcherInterface $languageMatcher)
    {
        $indexed = [];
        foreach ($clues as $clue) {
            if (isset($indexed[$clue->id->value])) {
                throw new InvalidClueValue('Duplicate clue ID: ' . $clue->id->value);
            }
            $indexed[$clue->id->value] = $clue;
        }
        ksort($indexed, SORT_STRING);
        $this->clues = $indexed;
    }

    public function find(ClueId $id): ?Clue
    {
        return $this->clues[$id->value] ?? null;
    }

    public function provide(ClueQuery $query): iterable
    {
        $types = array_fill_keys(array_map(static fn($type): string => $type->value, $query->types()), true);
        $result = [];
        foreach ($this->clues as $clue) {
            if ($query->senseKey !== null && $clue->senseKey?->coreKey->value !== $query->senseKey->value) {
                continue;
            }
            if (!$this->languageMatcher->matches($query->language, $clue->language, $query->languageMatching)) {
                continue;
            }
            if ($types !== [] && !isset($types[$clue->type->value])) {
                continue;
            }
            $result[] = $clue;
            if (\count($result) === $query->maximumResults) {
                break;
            }
        }

        return $result;
    }
}
