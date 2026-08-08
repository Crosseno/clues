<?php

declare(strict_types=1);

namespace Crosseno\Clues\Catalog;

use Crosseno\Clues\Contract\AnswerClueProviderInterface;
use Crosseno\Clues\Exception\InvalidClueValue;
use Crosseno\Clues\Model\Clue;
use Crosseno\Clues\Model\ClueDifficulty;
use Crosseno\Clues\Model\ClueId;
use Crosseno\Clues\Model\ClueType;
use Crosseno\Clues\Query\ClueQuery;
use Crosseno\Core\Answer\AnswerKey;
use Crosseno\Lexicon\Catalog\LexicalClueRecord;
use Crosseno\Lexicon\Catalog\LexicalClueType;
use Crosseno\Lexicon\Contract\LexicalClueCatalogInterface;
use Crosseno\Lexicon\Identity\StableAnswerKey;
use Crosseno\Lexicon\Identity\StableKeyAlgorithmVersion;
use Crosseno\Lexicon\Identity\StableSenseKey;
use Crosseno\Lexicon\Language\LanguageMatcherInterface;
use Crosseno\Lexicon\Language\Rfc4647LanguageMatcher;

final readonly class LexicalCatalogClueProvider implements AnswerClueProviderInterface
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

        return $this->mapRecords($this->catalog->cluesForSense(
            new StableSenseKey($query->senseKey, $this->stableKeyVersion),
        ), $query);
    }

    public function provideForAnswer(AnswerKey $answerKey, ClueQuery $query): iterable
    {
        $answer = $this->catalog->answer(new StableAnswerKey($answerKey, $this->stableKeyVersion));
        if ($answer === null) {
            return [];
        }

        $records = [];
        foreach ($answer->senseKeys() as $senseKey) {
            foreach ($this->catalog->cluesForSense($senseKey) as $record) {
                if (isset($records[$record->id])) {
                    throw new InvalidClueValue('Lexical clue IDs must be unique across answer senses.');
                }
                $records[$record->id] = $record;
                if (\count($records) > ClueQuery::MAXIMUM_RESULTS) {
                    throw new InvalidClueValue('Lexical clues across answer senses exceed the supported query bound.');
                }
            }
        }

        return $this->mapRecords(array_values($records), $query);
    }

    /**
     * @param list<LexicalClueRecord> $records
     * @return list<Clue>
     */
    private function mapRecords(array $records, ClueQuery $query): array
    {
        $types = array_fill_keys(array_map(static fn(ClueType $type): string => $type->value, $query->types()), true);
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
