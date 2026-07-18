<?php

declare(strict_types=1);

namespace Crosseno\Clues\Contract;

use Crosseno\Clues\Model\Clue;
use Crosseno\Clues\Query\ClueQuery;

interface ClueProviderInterface
{
    /** @return iterable<Clue> Results must be stable for an unchanged catalog. */
    public function provide(ClueQuery $query): iterable;
}
