<?php

declare(strict_types=1);

namespace Crosseno\Clues\Assignment;

use Crosseno\Clues\Exception\InvalidClueValue;

final readonly class ClueSet implements \JsonSerializable
{
    /** @var list<ClueAssignment> */
    private array $assignments;

    /** @param list<ClueAssignment> $assignments */
    public function __construct(array $assignments)
    {
        if (!array_is_list($assignments)) {
            throw new InvalidClueValue('Clue assignments must be a list.');
        }
        $entries = [];
        foreach ($assignments as $assignment) {
            if (!$assignment instanceof ClueAssignment || isset($entries[$assignment->entryIndex])) {
                throw new InvalidClueValue('Clue assignments require unique entry indexes.');
            }
            $entries[$assignment->entryIndex] = $assignment;
        }
        ksort($entries, SORT_NUMERIC);
        $this->assignments = array_values($entries);
    }

    /** @return list<ClueAssignment> */
    public function assignments(): array
    {
        return $this->assignments;
    }

    /** @return array{schema: string, assignments: list<ClueAssignment>} */
    public function jsonSerialize(): array
    {
        return ['schema' => 'crosseno-clue-set-v1', 'assignments' => $this->assignments];
    }
}
