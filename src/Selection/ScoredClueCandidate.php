<?php

declare(strict_types=1);

namespace Crosseno\Clues\Selection;

final readonly class ScoredClueCandidate
{
    public function __construct(public ClueCandidate $candidate, public int $score) {}
}
