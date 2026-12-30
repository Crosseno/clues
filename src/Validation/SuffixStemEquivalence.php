<?php

declare(strict_types=1);

namespace Crosseno\Clues\Validation;

use Crosseno\Clues\Exception\InvalidClueValue;
use Crosseno\Lexicon\Language\LexicalEquivalenceInterface;

/**
 * Language-agnostic, rule-based suffix stemmer for morphological clue-leakage detection.
 *
 * All language-specific suffix lists, irregular root maps, and orthographic rules must be
 * injected by the caller or concrete language package rather than hardcoded in crosseno/clues.
 */
final readonly class SuffixStemEquivalence implements LexicalEquivalenceInterface
{
    /** @var list<string> */
    private array $suffixes;

    /** @var array<string, string> */
    private array $irregularRoots;

    /**
     * @param list<string> $suffixes Suffixes in normalized case, ordered longest-first automatically.
     * @param array<string, string> $irregularRoots Map of normalized surface form => canonical root.
     */
    public function __construct(
        array $suffixes,
        private int $minimumStemLength = 3,
        array $irregularRoots = [],
        private bool $collapseDoubledFinalConsonant = false,
    ) {
        if ($this->minimumStemLength < 2) {
            throw new InvalidClueValue('Minimum stem length must be at least 2.');
        }

        $clean = [];
        foreach ($suffixes as $suffix) {
            if ($suffix !== '') {
                $clean[$suffix] = true;
            }
        }
        $list = array_keys($clean);
        usort($list, static fn(string $left, string $right): int => (mb_strlen($right, 'UTF-8') <=> mb_strlen($left, 'UTF-8')) ?: strcmp($left, $right));
        $this->suffixes = $list;
        $this->irregularRoots = $irregularRoots;
    }

    public function root(string $normalizedText): string
    {
        if ($normalizedText === '') {
            return '';
        }

        if (isset($this->irregularRoots[$normalizedText])) {
            return $this->irregularRoots[$normalizedText];
        }

        $length = mb_strlen($normalizedText, 'UTF-8');
        foreach ($this->suffixes as $suffix) {
            $suffixLength = mb_strlen($suffix, 'UTF-8');
            if ($length - $suffixLength < $this->minimumStemLength) {
                continue;
            }
            if (str_ends_with($normalizedText, $suffix)) {
                $stem = mb_substr($normalizedText, 0, $length - $suffixLength, 'UTF-8');
                if ($this->collapseDoubledFinalConsonant && $suffixLength >= 2 && mb_strlen($stem, 'UTF-8') > $this->minimumStemLength) {
                    $last = mb_substr($stem, -1, 1, 'UTF-8');
                    $prev = mb_substr($stem, -2, 1, 'UTF-8');
                    if ($last === $prev) {
                        $stem = mb_substr($stem, 0, -1, 'UTF-8');
                    }
                }

                return $stem;
            }
        }

        return $normalizedText;
    }

    public function equivalent(string $leftNormalizedText, string $rightNormalizedText): bool
    {
        if ($leftNormalizedText === '' || $rightNormalizedText === '') {
            return false;
        }
        if ($leftNormalizedText === $rightNormalizedText) {
            return true;
        }

        return $this->root($leftNormalizedText) === $this->root($rightNormalizedText);
    }
}
