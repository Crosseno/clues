<?php

declare(strict_types=1);

namespace Crosseno\Clues\Validation;

use Crosseno\Clues\Contract\ClueValidatorInterface;
use Crosseno\Clues\Selection\ClueCandidate;

final readonly class LengthClueValidator implements ClueValidatorInterface
{
    public function validate(ClueCandidate $candidate, ClueValidationContext $context): array
    {
        $text = $candidate->clue->text;

        return \strlen($text) <= $context->lengthPolicy->maximumBytes
            && mb_strlen($text, 'UTF-8') <= $context->lengthPolicy->maximumCells
            ? []
            : [new ValidationViolation(ValidationCode::LengthPolicy, 'Clue text exceeds the assignment length policy.', $candidate->clue->id)];
    }
}
