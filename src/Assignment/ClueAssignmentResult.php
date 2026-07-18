<?php

declare(strict_types=1);

namespace Crosseno\Clues\Assignment;

use Crosseno\Clues\Validation\ValidationViolation;

final readonly class ClueAssignmentResult implements \JsonSerializable
{
    /** @var list<ValidationViolation> */
    private array $violations;

    /** @param list<ValidationViolation> $violations */
    public function __construct(public ClueSet $clueSet, array $violations, public string $algorithmId)
    {
        $this->violations = array_values($violations);
    }

    /** @return list<ValidationViolation> */
    public function violations(): array
    {
        return $this->violations;
    }

    public function isValid(): bool
    {
        return $this->violations === [];
    }

    /** @return array{algorithm: string, clue_set: ClueSet, violations: list<ValidationViolation>} */
    public function jsonSerialize(): array
    {
        return ['algorithm' => $this->algorithmId, 'clue_set' => $this->clueSet, 'violations' => $this->violations];
    }
}
