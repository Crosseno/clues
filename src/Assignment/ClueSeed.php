<?php

declare(strict_types=1);

namespace Crosseno\Clues\Assignment;

use Crosseno\Clues\Exception\InvalidClueValue;

final readonly class ClueSeed implements \Stringable
{
    public function __construct(public string $value)
    {
        if ($value === '' || \strlen($value) > 255 || preg_match('//u', $value) !== 1
            || preg_match('/[\x00-\x1F\x7F]/u', $value) === 1) {
            throw new InvalidClueValue('Clue seed must be non-empty valid UTF-8 of at most 255 bytes without controls.');
        }
    }

    public function __toString(): string
    {
        return $this->value;
    }
}
