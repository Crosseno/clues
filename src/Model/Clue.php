<?php

declare(strict_types=1);

namespace Crosseno\Clues\Model;

use Crosseno\Clues\Exception\InvalidClueValue;
use Crosseno\Lexicon\Identity\StableSenseKey;
use Crosseno\Lexicon\Language\LanguageCode;

final readonly class Clue implements \JsonSerializable
{
    public function __construct(
        public ClueId $id,
        public string $text,
        public ClueType $type,
        public ClueDifficulty $difficulty,
        public LanguageCode $language,
        public ?StableSenseKey $senseKey,
        ClueTextLimits $limits = new ClueTextLimits(),
    ) {
        if ($text === '' || preg_match('//u', $text) !== 1 || preg_match('/[\x00-\x08\x0B\x0C\x0E-\x1F\x7F]/u', $text) === 1) {
            throw new InvalidClueValue('Clue text must be non-empty valid UTF-8 without disallowed control characters.');
        }
        if (\strlen($text) > $limits->maximumBytes || mb_strlen($text, 'UTF-8') > $limits->maximumCells) {
            throw new InvalidClueValue('Clue text exceeds its byte or cell limit.');
        }
    }

    /** @return array{id: string, text: string, type: string, difficulty: int, language: string, sense_key: ?string} */
    public function jsonSerialize(): array
    {
        return [
            'id' => $this->id->value,
            'text' => $this->text,
            'type' => $this->type->value,
            'difficulty' => $this->difficulty->value,
            'language' => $this->language->value,
            'sense_key' => $this->senseKey?->coreKey->value,
        ];
    }
}
