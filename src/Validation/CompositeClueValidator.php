<?php

declare(strict_types=1);

namespace Crosseno\Clues\Validation;

use Crosseno\Clues\Contract\ClueValidatorInterface;
use Crosseno\Clues\Exception\InvalidClueValue;
use Crosseno\Clues\Selection\ClueCandidate;

final readonly class CompositeClueValidator implements ClueValidatorInterface
{
    /** @var list<ClueValidatorInterface> */
    private array $validators;

    /** @param list<ClueValidatorInterface> $validators */
    public function __construct(array $validators)
    {
        if (!array_is_list($validators)) {
            throw new InvalidClueValue('Clue validators must be a list.');
        }
        foreach ($validators as $validator) {
            if (!$validator instanceof ClueValidatorInterface) {
                throw new InvalidClueValue('Every clue validator must implement ClueValidatorInterface.');
            }
        }
        $this->validators = $validators;
    }

    public function validate(ClueCandidate $candidate, ClueValidationContext $context): array
    {
        $violations = [];
        foreach ($this->validators as $validator) {
            array_push($violations, ...$validator->validate($candidate, $context));
        }

        return $violations;
    }
}
