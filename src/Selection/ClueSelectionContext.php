<?php

declare(strict_types=1);

namespace Crosseno\Clues\Selection;

final readonly class ClueSelectionContext
{
    public function __construct(public int $targetDifficulty, public string $seed)
    {
        if ($targetDifficulty < 0 || $targetDifficulty > 100 || $seed === '') {
            throw new \InvalidArgumentException('Selection requires difficulty 0 through 100 and a non-empty seed.');
        }
    }
}
