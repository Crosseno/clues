<?php

declare(strict_types=1);

namespace Crosseno\Clues\Model;

use Crosseno\Clues\Exception\InvalidClueValue;

final readonly class ClueId implements \Stringable
{
    public function __construct(public string $value)
    {
        if ($value === '' || \strlen($value) > 255 || preg_match('//u', $value) !== 1
            || preg_match('/[\p{C}\s]/u', $value) === 1) {
            throw new InvalidClueValue('Clue ID must be non-empty valid UTF-8 of at most 255 bytes without whitespace or controls.');
        }
    }

    public function __toString(): string
    {
        return $this->value;
    }
}
