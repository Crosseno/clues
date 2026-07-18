<?php

declare(strict_types=1);

namespace Crosseno\Clues\Contract;

use Crosseno\Clues\Selection\ClueCandidate;
use Crosseno\Clues\Validation\ClueValidationContext;
use Crosseno\Clues\Validation\ValidationViolation;

interface ClueValidatorInterface
{
    /** @return list<ValidationViolation> */
    public function validate(ClueCandidate $candidate, ClueValidationContext $context): array;
}
