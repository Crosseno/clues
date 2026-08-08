<?php

declare(strict_types=1);

namespace Crosseno\Clues\Contract;

use Crosseno\Clues\Model\Clue;
use Crosseno\Clues\Query\ClueQuery;
use Crosseno\Core\Answer\AnswerKey;

interface AnswerClueProviderInterface extends ClueProviderInterface
{
    /** @return iterable<Clue> Stable ascending clue-ID order. */
    public function provideForAnswer(AnswerKey $answerKey, ClueQuery $query): iterable;
}
