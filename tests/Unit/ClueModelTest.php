<?php

declare(strict_types=1);

namespace Crosseno\Clues\Tests\Unit;

use Crosseno\Clues\Exception\InvalidClueValue;
use Crosseno\Clues\Model\Clue;
use Crosseno\Clues\Model\ClueDifficulty;
use Crosseno\Clues\Model\ClueId;
use Crosseno\Clues\Model\ClueTextLimits;
use Crosseno\Clues\Model\ClueType;
use Crosseno\Clues\Tests\Support\FixtureFactory;
use Crosseno\Lexicon\Language\LanguageCode;
use PHPUnit\Framework\TestCase;

final class ClueModelTest extends TestCase
{
    public function testSerializationIsStableAndPlainTextIsPreserved(): void
    {
        $clue = new Clue(
            new ClueId('clue-1'),
            '<b>Companion animal</b>',
            ClueType::Definition,
            new ClueDifficulty(25),
            new LanguageCode('en'),
            FixtureFactory::sense('cat'),
        );

        self::assertSame(
            '{"id":"clue-1","text":"<b>Companion animal<\/b>","type":"definition","difficulty":25,"language":"en","sense_key":"' . $clue->senseKey?->coreKey->value . '"}',
            json_encode($clue, JSON_THROW_ON_ERROR),
        );
    }

    public function testByteAndCellLimitsAreEnforced(): void
    {
        $this->expectException(InvalidClueValue::class);
        new Clue(
            new ClueId('too-long'),
            'ąą',
            ClueType::Definition,
            new ClueDifficulty(50),
            new LanguageCode('en'),
            FixtureFactory::sense('long'),
            new ClueTextLimits(maximumBytes: 3, maximumCells: 2),
        );
    }
}
