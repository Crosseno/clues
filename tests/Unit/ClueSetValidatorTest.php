<?php

declare(strict_types=1);

namespace Crosseno\Clues\Tests\Unit;

use Crosseno\Clues\Assignment\ClueAssignment;
use Crosseno\Clues\Assignment\ClueSet;
use Crosseno\Clues\Tests\Support\FixtureFactory;
use Crosseno\Clues\Validation\ClueSetValidationContext;
use Crosseno\Clues\Validation\LeakageBoundary;
use Crosseno\Clues\Validation\LeakagePolicy;
use Crosseno\Clues\Validation\LeakageRepresentation;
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

    public function testCrossEntryLeakageIsReportedByStandardSetValidator(): void
    {
        $hello = FixtureFactory::answer('answer-hello', 'HELLO');
        $aloha = FixtureFactory::answer('answer-aloha', 'ALOHA');
        $helloClue = FixtureFactory::clue('hello-1', 'Friendly greeting', FixtureFactory::sense('hello'));
        $leakingAloha = FixtureFactory::clue('aloha-leak', 'Hello in Honolulu', FixtureFactory::sense('aloha'));
        $cleanAloha = FixtureFactory::clue('aloha-clean', 'Hawaiian greeting', FixtureFactory::sense('aloha'));

        $validator = new StandardClueSetValidator(FixtureFactory::languageServices());
        $context = new ClueSetValidationContext(2, 50, 20, [0 => $hello, 1 => $aloha]);

        $leakingViolations = $validator->validate(new ClueSet([
            new ClueAssignment(0, $hello->key, $helloClue, 100),
            new ClueAssignment(1, $aloha->key, $leakingAloha, 100),
        ]), $context);

        self::assertCount(1, $leakingViolations);
        self::assertSame(ValidationCode::CrossEntryLeakage, $leakingViolations[0]->code);
        self::assertSame('aloha-leak', $leakingViolations[0]->clueId?->value);

        $cleanViolations = $validator->validate(new ClueSet([
            new ClueAssignment(0, $hello->key, $helloClue, 100),
            new ClueAssignment(1, $aloha->key, $cleanAloha, 100),
        ]), $context);

        self::assertSame([], $cleanViolations);
    }

    public function testCrossEntryLeakageSupportsLemmasAndMultiWordSpansWithoutComponentFalsePositives(): void
    {
        $validator = new StandardClueSetValidator(FixtureFactory::languageServices());

        $cats = FixtureFactory::answer('answer-cats', 'CATS');
        $pet = FixtureFactory::answer('answer-pet', 'PET');
        $lemmaViolations = $validator->validate(
            new ClueSet([
                new ClueAssignment(0, $cats->key, FixtureFactory::clue('cats-1', 'Furry felines', FixtureFactory::sense('cats')), 100),
                new ClueAssignment(1, $pet->key, FixtureFactory::clue('pet-leak', 'Household cat', FixtureFactory::sense('pet')), 100),
            ]),
            new ClueSetValidationContext(
                2,
                50,
                20,
                [0 => $cats, 1 => $pet],
                new LeakagePolicy(LeakageRepresentation::Lemmas, LeakageBoundary::WholeToken),
            ),
        );
        self::assertCount(1, $lemmaViolations);
        self::assertSame(ValidationCode::CrossEntryLeakage, $lemmaViolations[0]->code);

        $newYork = FixtureFactory::answer('answer-ny', 'NEW YORK');
        $car = FixtureFactory::answer('answer-car', 'CAR');
        $multiWordContext = new ClueSetValidationContext(2, 50, 20, [0 => $newYork, 1 => $car]);

        self::assertSame([], $validator->validate(new ClueSet([
            new ClueAssignment(0, $newYork->key, FixtureFactory::clue('ny-1', 'Empire State metropolis', FixtureFactory::sense('ny')), 100),
            new ClueAssignment(1, $car->key, FixtureFactory::clue('car-clean', 'A brand new vehicle', FixtureFactory::sense('car')), 100),
        ]), $multiWordContext));

        $multiWordLeaks = $validator->validate(new ClueSet([
            new ClueAssignment(0, $newYork->key, FixtureFactory::clue('ny-1', 'Empire State metropolis', FixtureFactory::sense('ny')), 100),
            new ClueAssignment(1, $car->key, FixtureFactory::clue('car-leak', 'Yellow cab in New York', FixtureFactory::sense('car')), 100),
        ]), $multiWordContext);
        self::assertCount(1, $multiWordLeaks);
        self::assertSame(ValidationCode::CrossEntryLeakage, $multiWordLeaks[0]->code);
    }
}
