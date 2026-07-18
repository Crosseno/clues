<?php

declare(strict_types=1);

namespace Crosseno\Clues\Assignment;

use Crosseno\Clues\Model\Clue;
use Crosseno\Clues\Scoring\ClueScore;
use Crosseno\Core\Answer\AnswerKey;

final readonly class ClueAssignment implements \JsonSerializable
{
    public function __construct(public int $entryIndex, public AnswerKey $answerKey, public Clue $clue, public int $score)
    {
        ClueScore::assertValid($score);
    }

    /** @return array{entry_index: int, answer_key: string, clue: mixed, score: int} */
    public function jsonSerialize(): array
    {
        return ['entry_index' => $this->entryIndex, 'answer_key' => $this->answerKey->value, 'clue' => $this->clue, 'score' => $this->score];
    }
}
