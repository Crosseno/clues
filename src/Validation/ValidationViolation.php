<?php

declare(strict_types=1);

namespace Crosseno\Clues\Validation;

use Crosseno\Clues\Model\ClueId;

final readonly class ValidationViolation implements \JsonSerializable
{
    public function __construct(public ValidationCode $code, public string $message, public ?ClueId $clueId = null) {}

    /** @return array{code: string, message: string, clue_id: ?string} */
    public function jsonSerialize(): array
    {
        return ['code' => $this->code->value, 'message' => $this->message, 'clue_id' => $this->clueId?->value];
    }
}
