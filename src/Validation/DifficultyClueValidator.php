<?php

declare(strict_types=1);

namespace Crosseno\Clues\Validation;

use Crosseno\Clues\Contract\ClueValidatorInterface;
use Crosseno\Clues\Selection\ClueCandidate;

final readonly class DifficultyClueValidator implements ClueValidatorInterface
{
    public function validate(ClueCandidate $candidate, ClueValidationContext $context): array
    {
        return abs($candidate->clue->difficulty->value - $context->targetDifficulty) <= $context->maximumDifficultyDelta
            ? []
            : [new ValidationViolation(ValidationCode::DifficultyMismatch, 'Clue difficulty is outside the requested range.', $candidate->clue->id)];
    }
}
