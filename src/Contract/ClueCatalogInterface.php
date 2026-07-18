<?php

declare(strict_types=1);

namespace Crosseno\Clues\Contract;

use Crosseno\Clues\Model\Clue;
use Crosseno\Clues\Model\ClueId;

interface ClueCatalogInterface extends ClueProviderInterface
{
    public function find(ClueId $id): ?Clue;
}
