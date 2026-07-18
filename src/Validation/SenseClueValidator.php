<?php

declare(strict_types=1);

namespace Crosseno\Clues\Validation;

use Crosseno\Clues\Contract\ClueValidatorInterface;
use Crosseno\Clues\Selection\ClueCandidate;

final readonly class SenseClueValidator implements ClueValidatorInterface
{
    public function validate(ClueCandidate $candidate, ClueValidationContext $context): array
    {
        $target = $candidate->target->senseKey?->value;
        $clue = $candidate->clue->senseKey?->coreKey->value;
        if ($target !== null && $clue !== null && $target !== $clue) {
            return [new ValidationViolation(ValidationCode::UnsupportedSense, 'Clue does not support the placed answer sense.', $candidate->clue->id)];
        }
        if (($target === null || $clue === null) && $context->missingSensePolicy === MissingSensePolicy::RejectAmbiguous) {
            return [new ValidationViolation(ValidationCode::AmbiguousSense, 'A required answer-to-clue sense mapping is unavailable.', $candidate->clue->id)];
        }

        return [];
    }
}
