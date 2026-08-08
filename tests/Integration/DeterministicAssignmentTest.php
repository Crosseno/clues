<?php

declare(strict_types=1);

namespace Crosseno\Clues\Tests\Integration;

use Crosseno\Clues\Assignment\ClueAssignmentConstraints;
use Crosseno\Clues\Assignment\ClueSeed;
use Crosseno\Clues\Assignment\MissingCluePolicy;
use Crosseno\Clues\Exception\ClueAssignmentFailed;
use Crosseno\Clues\InMemory\InMemoryClueCatalog;
use Crosseno\Clues\Tests\Support\FixtureFactory;
use Crosseno\Lexicon\Language\LanguageCode;
use Crosseno\Lexicon\Language\Rfc4647LanguageMatcher;
use PHPUnit\Framework\TestCase;

final class DeterministicAssignmentTest extends TestCase
{
    public function testMultipleSensesAreAssignedDeterministicallyAndSerializeCanonically(): void
    {
        $catalog = new InMemoryClueCatalog([
            FixtureFactory::clue('cat-b', 'Whiskered household companion', FixtureFactory::sense('cat'), 55),
            FixtureFactory::clue('dog-a', 'Loyal household companion', FixtureFactory::sense('dog'), 45),
            FixtureFactory::clue('cat-a', 'Small domesticated feline', FixtureFactory::sense('cat'), 45),
            FixtureFactory::clue('dog-b', 'Domesticated canine', FixtureFactory::sense('dog'), 55),
        ], new Rfc4647LanguageMatcher());
        $constraints = new ClueAssignmentConstraints(new LanguageCode('en'), targetDifficulty: 50, maximumDifficultyDelta: 10);
        $assigner = FixtureFactory::assigner();

        $first = $assigner->assign(FixtureFactory::crossword(), $catalog, $constraints, new ClueSeed('fixture-seed'));
        $second = $assigner->assign(FixtureFactory::crossword(), $catalog, $constraints, new ClueSeed('fixture-seed'));

        self::assertTrue($first->isValid());
        self::assertSame(
            json_encode($first, JSON_THROW_ON_ERROR | JSON_UNESCAPED_SLASHES),
            json_encode($second, JSON_THROW_ON_ERROR | JSON_UNESCAPED_SLASHES),
        );
        self::assertStringStartsWith('{"algorithm":"deterministic-greedy-clue-assignment-v2+', json_encode($first, JSON_THROW_ON_ERROR));
    }

    public function testMissingCluePolicyCanFailOrReturnPartialDiagnostics(): void
    {
        $catalog = new InMemoryClueCatalog([
            FixtureFactory::clue('cat-only', 'Small domesticated feline', FixtureFactory::sense('cat')),
        ], new Rfc4647LanguageMatcher());
        $assigner = FixtureFactory::assigner();

        try {
            $assigner->assign(FixtureFactory::crossword(), $catalog, new ClueAssignmentConstraints(new LanguageCode('en')), new ClueSeed('seed'));
            self::fail('FailAssignment must reject incomplete clue coverage.');
        } catch (ClueAssignmentFailed) {
            self::assertTrue(true);
        }

        $result = $assigner->assign(
            FixtureFactory::crossword(),
            $catalog,
            new ClueAssignmentConstraints(new LanguageCode('en'), missingCluePolicy: MissingCluePolicy::AllowPartial),
            new ClueSeed('seed'),
        );
        self::assertFalse($result->isValid());
        self::assertCount(1, $result->clueSet->assignments());
    }
}
