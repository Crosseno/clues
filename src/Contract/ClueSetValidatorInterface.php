<?php

declare(strict_types=1);

namespace Crosseno\Clues\Contract;

use Crosseno\Clues\Assignment\ClueSet;
use Crosseno\Clues\Validation\ClueSetValidationContext;
use Crosseno\Clues\Validation\ValidationViolation;

interface ClueSetValidatorInterface
{
    /** @return list<ValidationViolation> */
    public function validate(ClueSet $clueSet, ClueSetValidationContext $context): array;
}
