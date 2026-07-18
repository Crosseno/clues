<?php

declare(strict_types=1);

namespace Crosseno\Clues\Tests\Unit;

use Crosseno\Clues\Assignment\ClueTarget;
use Crosseno\Clues\Selection\ClueCandidate;
use Crosseno\Clues\Tests\Support\FixtureFactory;
use Crosseno\Clues\Validation\ClueValidationContext;
use Crosseno\Clues\Validation\LeakageBoundary;
use Crosseno\Clues\Validation\LeakagePolicy;
use Crosseno\Clues\Validation\LeakageRepresentation;
use Crosseno\Clues\Validation\ValidationCode;
use Crosseno\Core\Answer\SenseKey;
use Crosseno\Lexicon\Language\LanguageCode;
use Crosseno\Lexicon\Language\LanguageMatchingPolicy;
use PHPUnit\Framework\TestCase;

final class ValidationTest extends TestCase
{
    public function testWrongSenseAndLanguageAreRejected(): void
    {
        $crossword = FixtureFactory::crossword();
        $target = new ClueTarget(0, $crossword->entries()[0]->answer, FixtureFactory::sense('cat')->coreKey);
        $clue = FixtureFactory::clue('wrong', 'A canine', FixtureFactory::sense('dog'), language: 'en-GB');
        $context = new ClueValidationContext(new LanguageCode('en'), LanguageMatchingPolicy::Exact, 50, 50);

        $codes = array_map(static fn($violation): ValidationCode => $violation->code, FixtureFactory::validator()->validate(new ClueCandidate($target, $clue), $context));

        self::assertContains(ValidationCode::UnsupportedSense, $codes);
        self::assertContains(ValidationCode::LanguageMismatch, $codes);
    }

    public function testNormalizedAndSameRootLeakageAreRejected(): void
    {
        $entry = FixtureFactory::crossword()->entries()[0];
        $target = new ClueTarget(0, $entry->answer, new SenseKey(FixtureFactory::sense('cat')->coreKey->value));
        $candidate = new ClueCandidate($target, FixtureFactory::clue('leak', 'These cats purr', FixtureFactory::sense('cat')));
        $context = new ClueValidationContext(
            new LanguageCode('en'),
            LanguageMatchingPolicy::Exact,
            50,
            50,
            leakagePolicy: new LeakagePolicy(LeakageRepresentation::Lemmas, LeakageBoundary::WholeToken),
        );

        $codes = array_map(static fn($violation): ValidationCode => $violation->code, FixtureFactory::validator()->validate($candidate, $context));

        self::assertContains(ValidationCode::SameRootLeakage, $codes);
    }
}
