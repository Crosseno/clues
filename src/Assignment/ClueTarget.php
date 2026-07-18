<?php

declare(strict_types=1);

namespace Crosseno\Clues\Assignment;

use Crosseno\Clues\Exception\InvalidClueValue;
use Crosseno\Core\Answer\Answer;
use Crosseno\Core\Answer\SenseKey;

final readonly class ClueTarget
{
    /** @var list<string> */
    private array $forms;

    /** @param list<string> $forms Inflected or alternate display forms relevant to leakage. */
    public function __construct(
        public int $entryIndex,
        public Answer $answer,
        public ?SenseKey $senseKey,
        array $forms = [],
    ) {
        if ($entryIndex < 0 || !array_is_list($forms)) {
            throw new InvalidClueValue('A clue target requires a non-negative entry index and a list of forms.');
        }
        $unique = [];
        foreach ($forms as $form) {
            if (!\is_string($form) || $form === '' || preg_match('//u', $form) !== 1) {
                throw new InvalidClueValue('Every answer form must be non-empty valid UTF-8.');
            }
            $unique[$form] = $form;
        }
        ksort($unique, SORT_STRING);
        $this->forms = array_values($unique);
    }

    /** @return list<string> */
    public function forms(): array
    {
        return $this->forms;
    }
}
