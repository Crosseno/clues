<?php

declare(strict_types=1);

namespace Crosseno\Clues\Assignment;

use Crosseno\Clues\Exception\InvalidClueValue;
use Crosseno\Clues\Model\ClueType;
use Crosseno\Clues\Validation\ClueLengthPolicy;
use Crosseno\Clues\Validation\LeakagePolicy;
use Crosseno\Clues\Validation\MissingSensePolicy;
use Crosseno\Lexicon\Language\LanguageCode;
use Crosseno\Lexicon\Language\LanguageMatchingPolicy;

final readonly class ClueAssignmentConstraints implements \JsonSerializable
{
    /** @var list<ClueType> */
    private array $types;

    /** @param list<ClueType> $types Empty means every type. */
    public function __construct(
        public LanguageCode $language,
        public LanguageMatchingPolicy $languageMatching = LanguageMatchingPolicy::Exact,
        array $types = [],
        public int $targetDifficulty = 50,
        public int $maximumDifficultyDelta = 50,
        public int $maximumMeanDifficultyDelta = 20,
        public int $maximumCandidatesPerEntry = 100,
        public MissingCluePolicy $missingCluePolicy = MissingCluePolicy::FailAssignment,
        public MissingSensePolicy $missingSensePolicy = MissingSensePolicy::RejectAmbiguous,
        public ClueLengthPolicy $lengthPolicy = new ClueLengthPolicy(),
        public LeakagePolicy $leakagePolicy = new LeakagePolicy(),
    ) {
        if (!array_is_list($types) || $targetDifficulty < 0 || $targetDifficulty > 100
            || $maximumDifficultyDelta < 0 || $maximumDifficultyDelta > 100
            || $maximumMeanDifficultyDelta < 0 || $maximumMeanDifficultyDelta > 100
            || $maximumCandidatesPerEntry < 1 || $maximumCandidatesPerEntry > 10_000) {
            throw new InvalidClueValue('Invalid clue assignment constraints.');
        }
        $unique = [];
        foreach ($types as $type) {
            if (!$type instanceof ClueType) {
                throw new InvalidClueValue('Every allowed clue type must be a ClueType.');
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

    /** @return array<string, int|string|list<string>> */
    public function jsonSerialize(): array
    {
        return [
            'language' => $this->language->value,
            'language_matching' => $this->languageMatching->value,
            'types' => array_map(static fn(ClueType $type): string => $type->value, $this->types),
            'target_difficulty' => $this->targetDifficulty,
            'maximum_difficulty_delta' => $this->maximumDifficultyDelta,
            'maximum_mean_difficulty_delta' => $this->maximumMeanDifficultyDelta,
            'maximum_candidates_per_entry' => $this->maximumCandidatesPerEntry,
            'missing_clue_policy' => $this->missingCluePolicy->value,
            'missing_sense_policy' => $this->missingSensePolicy->value,
            'maximum_clue_bytes' => $this->lengthPolicy->maximumBytes,
            'maximum_clue_cells' => $this->lengthPolicy->maximumCells,
            'leakage_representation' => $this->leakagePolicy->representation->value,
            'leakage_boundary' => $this->leakagePolicy->boundary->value,
            'unavailable_service_policy' => $this->leakagePolicy->unavailableService->value,
        ];
    }
}
