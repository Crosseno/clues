<?php

declare(strict_types=1);

namespace Crosseno\Clues\Catalog;

use Crosseno\Clues\Contract\ClueProviderInterface;
use Crosseno\Clues\Exception\InvalidClueValue;
use Crosseno\Clues\Model\Clue;
use Crosseno\Clues\Model\ClueDifficulty;
use Crosseno\Clues\Model\ClueId;
use Crosseno\Clues\Model\ClueType;
use Crosseno\Clues\Query\ClueQuery;
use Crosseno\Lexicon\Catalog\LexicalClueRecord;
use Crosseno\Lexicon\Catalog\LexicalClueType;
use Crosseno\Lexicon\Contract\LexicalClueCatalogInterface;
use Crosseno\Lexicon\Identity\StableKeyAlgorithmVersion;
use Crosseno\Lexicon\Identity\StableSenseKey;
use Crosseno\Lexicon\Language\LanguageMatcherInterface;
use Crosseno\Lexicon\Language\Rfc4647LanguageMatcher;

final readonly class LexicalCatalogClueProvider implements ClueProviderInterface
{
    public function __construct(
        private LexicalClueCatalogInterface $catalog,
        private StableKeyAlgorithmVersion $stableKeyVersion,
        private LanguageMatcherInterface $languageMatcher = new Rfc4647LanguageMatcher(),
    ) {}

    public function provide(ClueQuery $query): iterable
    {
        if ($query->senseKey === null) {
            throw new InvalidClueValue('The lexical catalog clue provider requires a stable sense-key query.');
        }
        $types = array_fill_keys(array_map(static fn(ClueType $type): string => $type->value, $query->types()), true);
        $records = $this->catalog->cluesForSense(
            new StableSenseKey($query->senseKey, $this->stableKeyVersion),
        );
        usort($records, static fn(LexicalClueRecord $left, LexicalClueRecord $right): int => strcmp($left->id, $right->id));

        $result = [];
        foreach ($records as $record) {
            if (!$this->languageMatcher->matches($query->language, $record->language, $query->languageMatching)) {
                continue;
            }
            $type = self::type($record->type);
            if ($types !== [] && !isset($types[$type->value])) {
                continue;
            }
            if ($record->difficulty === null) {
                throw new InvalidClueValue('Lexical clue difficulty is required by the clue domain.');
            }
            $result[] = new Clue(
                new ClueId($record->id),
                $record->text,
                $type,
                new ClueDifficulty($record->difficulty),
                $record->language,
                $record->senseKey,
            );
            if (\count($result) === $query->maximumResults) {
                break;
            }
        }

        return $result;
    }

    private static function type(LexicalClueType $type): ClueType
    {
        return match ($type) {
            LexicalClueType::Definition => ClueType::Definition,
            LexicalClueType::Synonym => ClueType::Synonym,
            LexicalClueType::Translation => ClueType::Translation,
            LexicalClueType::ExampleSentence => ClueType::ExampleSentence,
            LexicalClueType::Grammar => ClueType::Grammar,
            LexicalClueType::Factual => ClueType::Factual,
            LexicalClueType::Category => ClueType::Category,
            LexicalClueType::Wordplay => ClueType::Wordplay,
        };
    }
}
