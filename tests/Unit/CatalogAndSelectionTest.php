<?php

declare(strict_types=1);

namespace Crosseno\Clues\Tests\Unit;

use Crosseno\Clues\InMemory\InMemoryClueCatalog;
use Crosseno\Clues\Model\ClueType;
use Crosseno\Clues\Query\ClueQuery;
use Crosseno\Clues\Tests\Support\FixtureFactory;
use Crosseno\Lexicon\Language\LanguageCode;
use Crosseno\Lexicon\Language\LanguageMatchingPolicy;
use Crosseno\Lexicon\Language\Rfc4647LanguageMatcher;
use PHPUnit\Framework\TestCase;

final class CatalogAndSelectionTest extends TestCase
{
    public function testCatalogFiltersSenseLanguageAndTypeWithStableOrdering(): void
    {
        $cat = FixtureFactory::sense('cat');
        $catalog = new InMemoryClueCatalog([
            FixtureFactory::clue('z', 'British pet', $cat, language: 'en-GB'),
            FixtureFactory::clue('a', 'General pet', $cat),
            FixtureFactory::clue('other', 'Canine', FixtureFactory::sense('dog')),
        ], new Rfc4647LanguageMatcher());

        $result = [...$catalog->provide(new ClueQuery(
            $cat->coreKey,
            new LanguageCode('en'),
            LanguageMatchingPolicy::BasicFiltering,
            [ClueType::Definition],
        ))];

        self::assertSame(['a', 'z'], array_map(static fn($clue): string => $clue->id->value, $result));
    }
}
