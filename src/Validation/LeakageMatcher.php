<?php

declare(strict_types=1);

namespace Crosseno\Clues\Validation;

use Crosseno\Clues\Contract\LanguageServiceProviderInterface;
use Crosseno\Clues\Model\Clue;
use Crosseno\Core\Answer\Answer;

final readonly class LeakageMatcher
{
    /**
     * @param list<Answer> $otherAnswers
     *
     * @return list<ValidationViolation>
     */
    public static function findCrossEntryViolations(
        Clue $clue,
        array $otherAnswers,
        LeakagePolicy $policy,
        ?LanguageServiceProviderInterface $services,
    ): array {
        if ($otherAnswers === []) {
            return [];
        }

        $languageServices = $services?->forLanguage($clue->language);
        if ($policy->representation !== LeakageRepresentation::DisplayText && $languageServices === null) {
            return $policy->unavailableService === UnavailableServicePolicy::SkipCheck
                ? []
                : [new ValidationViolation(ValidationCode::LanguageServiceUnavailable, 'Leakage validation requires unavailable language services.', $clue->id)];
        }

        $clueTokens = self::tokens($clue->text);
        $normalizedClueTokens = [];
        if ($languageServices !== null) {
            foreach ($clueTokens as $token) {
                $normalizedClueTokens[] = $languageServices->normalizer->normalize($token);
            }
        }

        foreach ($otherAnswers as $otherAnswer) {
            $answerText = $otherAnswer->displayText;
            if ($policy->representation === LeakageRepresentation::DisplayText) {
                if (self::matchesDisplayText($clue->text, $clueTokens, $answerText, $policy->boundary)) {
                    return [new ValidationViolation(ValidationCode::CrossEntryLeakage, 'Clue text exposes another crossword entry answer.', $clue->id)];
                }
                continue;
            }

            /** @var LeakageLanguageServices $languageServices */
            $normalizedAnswer = $languageServices->normalizer->normalize($answerText);
            if ($normalizedAnswer === '') {
                continue;
            }

            foreach ($normalizedClueTokens as $normalizedToken) {
                if ($normalizedToken === '') {
                    continue;
                }
                if (self::normalizedLeaks($normalizedToken, $normalizedAnswer, $policy, $languageServices)) {
                    return [new ValidationViolation(ValidationCode::CrossEntryLeakage, 'Clue text exposes another crossword entry answer.', $clue->id)];
                }
            }

            $answerTokenCount = \count(self::tokens($answerText));
            if ($answerTokenCount > 1 && \count($clueTokens) >= $answerTokenCount) {
                $limit = \count($clueTokens) - $answerTokenCount;
                for ($offset = 0; $offset <= $limit; ++$offset) {
                    $window = implode(' ', \array_slice($clueTokens, $offset, $answerTokenCount));
                    $normalizedWindow = $languageServices->normalizer->normalize($window);
                    if ($normalizedWindow === '') {
                        continue;
                    }
                    if (self::normalizedLeaks($normalizedWindow, $normalizedAnswer, $policy, $languageServices)) {
                        return [new ValidationViolation(ValidationCode::CrossEntryLeakage, 'Clue text exposes another crossword entry answer.', $clue->id)];
                    }
                }
            }
        }

        return [];
    }

    /** @param list<string> $tokens */
    public static function matchesDisplayText(string $clueText, array $tokens, string $answer, LeakageBoundary $boundary): bool
    {
        if ($boundary === LeakageBoundary::Substring) {
            return str_contains($clueText, $answer);
        }

        if (\in_array($answer, $tokens, true)) {
            return true;
        }

        return preg_match('/(?<![\p{L}\p{M}\p{N}])' . preg_quote($answer, '/') . '(?![\p{L}\p{M}\p{N}])/u', $clueText) === 1;
    }

    public static function normalizedMatches(string $token, string $answer, LeakageBoundary $boundary): bool
    {
        return $boundary === LeakageBoundary::Substring ? str_contains($token, $answer) : $token === $answer;
    }

    /** @return list<string> */
    public static function tokens(string $text): array
    {
        preg_match_all('/[\p{L}\p{M}\p{N}]+(?:[\x{2019}\x{0027}-][\p{L}\p{M}\p{N}]+)*/u', $text, $matches);

        return $matches[0];
    }

    private static function normalizedLeaks(
        string $normalizedToken,
        string $normalizedAnswer,
        LeakagePolicy $policy,
        LeakageLanguageServices $languageServices,
    ): bool {
        if ($policy->representation === LeakageRepresentation::Lemmas) {
            return $languageServices->lexicalRelations->equivalent($normalizedToken, $normalizedAnswer);
        }

        return self::normalizedMatches($normalizedToken, $normalizedAnswer, $policy->boundary);
    }
}
