<?php

declare(strict_types=1);

namespace Crosseno\Clues\Tests\Unit;

use Crosseno\Clues\Assignment\ClueAssignment;
use Crosseno\Clues\Assignment\ClueSet;
use Crosseno\Clues\Tests\Support\FixtureFactory;
use Crosseno\Clues\Validation\ClueSetValidationContext;
use Crosseno\Clues\Validation\StandardClueSetValidator;
use Crosseno\Clues\Validation\ValidationCode;
use PHPUnit\Framework\TestCase;

final class ClueSetValidatorTest extends TestCase
{
    public function testDuplicatesMissingCoverageAndDifficultyBalanceAreReported(): void
    {
        $entries = FixtureFactory::crossword()->entries();
        $clue = FixtureFactory::clue('same', 'Household companion', FixtureFactory::sense('cat'), 100);
        $set = new ClueSet([
            new ClueAssignment(0, $entries[0]->answer->key, $clue, 1),
            new ClueAssignment(1, $entries[1]->answer->key, $clue, 1),
        ]);

        $codes = array_map(static fn($violation): ValidationCode => $violation->code, (new StandardClueSetValidator())->validate($set, new ClueSetValidationContext(3, 20, 10)));

        self::assertContains(ValidationCode::DuplicateClue, $codes);
        self::assertContains(ValidationCode::MissingClue, $codes);
        self::assertContains(ValidationCode::DifficultyMismatch, $codes);
    }
}
