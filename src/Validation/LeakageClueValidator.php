<?php

declare(strict_types=1);

namespace Crosseno\Clues\Validation;

use Crosseno\Clues\Contract\ClueValidatorInterface;
use Crosseno\Clues\Contract\LanguageServiceProviderInterface;
use Crosseno\Clues\Selection\ClueCandidate;

final readonly class LeakageClueValidator implements ClueValidatorInterface
{
    public function __construct(private LanguageServiceProviderInterface $services) {}

    public function validate(ClueCandidate $candidate, ClueValidationContext $context): array
    {
        $policy = $context->leakagePolicy;
        $languageServices = $this->services->forLanguage($candidate->clue->language);
        if ($policy->representation !== LeakageRepresentation::DisplayText && $languageServices === null) {
            return $policy->unavailableService === UnavailableServicePolicy::SkipCheck
                ? []
                : [new ValidationViolation(ValidationCode::LanguageServiceUnavailable, 'Leakage validation requires unavailable language services.', $candidate->clue->id)];
        }

        $answers = [$candidate->target->answer->displayText];
        if ($policy->representation === LeakageRepresentation::InflectedForms) {
            array_push($answers, ...$candidate->target->forms());
        }

        $clueTokens = LeakageMatcher::tokens($candidate->clue->text);
        foreach ($answers as $answer) {
            if ($policy->representation === LeakageRepresentation::DisplayText) {
                if (LeakageMatcher::matchesDisplayText($candidate->clue->text, $clueTokens, $answer, $policy->boundary)) {
                    return [new ValidationViolation(ValidationCode::AnswerLeakage, 'Clue text exposes the answer display text.', $candidate->clue->id)];
                }
                continue;
            }

            /** @var LeakageLanguageServices $languageServices */
            $normalizedAnswers = [$languageServices->normalizer->normalize($answer)];
            foreach (LeakageMatcher::tokens($answer) as $answerToken) {
                $normalizedAnswers[] = $languageServices->normalizer->normalize($answerToken);
            }
            $normalizedAnswers = array_values(array_unique($normalizedAnswers));
            foreach ($clueTokens as $token) {
                $normalizedToken = $languageServices->normalizer->normalize($token);
                foreach ($normalizedAnswers as $normalizedAnswer) {
                    if ($policy->representation === LeakageRepresentation::Lemmas
                        && $languageServices->lexicalRelations->equivalent($normalizedToken, $normalizedAnswer)) {
                        return [new ValidationViolation(ValidationCode::SameRootLeakage, 'Clue text contains a lexical form with the answer root.', $candidate->clue->id)];
                    }
                    if ($policy->representation !== LeakageRepresentation::Lemmas
                        && LeakageMatcher::normalizedMatches($normalizedToken, $normalizedAnswer, $policy->boundary)) {
                        return [new ValidationViolation(ValidationCode::AnswerLeakage, 'Clue text exposes a normalized answer form.', $candidate->clue->id)];
                    }
                }
            }
        }

        return LeakageMatcher::findCrossEntryViolations($candidate->clue, $context->otherAnswers(), $policy, $this->services);
    }
}
