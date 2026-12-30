<?php

declare(strict_types=1);

namespace Crosseno\Clues\Tests\Unit;

use Crosseno\Clues\Assignment\ClueTarget;
use Crosseno\Clues\Model\Clue;
use Crosseno\Clues\Model\ClueDifficulty;
use Crosseno\Clues\Model\ClueId;
use Crosseno\Clues\Model\ClueType;
use Crosseno\Clues\Selection\ClueCandidate;
use Crosseno\Clues\Validation\ClueValidationContext;
use Crosseno\Clues\Validation\InMemoryLanguageServiceProvider;
use Crosseno\Clues\Validation\LeakageClueValidator;
use Crosseno\Clues\Validation\LeakageLanguageServices;
use Crosseno\Clues\Validation\LeakagePolicy;
use Crosseno\Clues\Validation\LeakageRepresentation;
use Crosseno\Clues\Validation\SuffixStemEquivalence;
use Crosseno\Clues\Validation\ValidationCode;
use Crosseno\Core\Answer\Answer;
use Crosseno\Core\Answer\AnswerKey;
use Crosseno\Core\Grid\CellSymbol;
use Crosseno\Core\ResourceLimits;
use Crosseno\Lexicon\Identity\StableAnswerKey;
use Crosseno\Lexicon\Identity\StableKeyAlgorithmVersion;
use Crosseno\Lexicon\Language\AnswerNormalizerInterface;
use Crosseno\Lexicon\Language\LanguageCode;
use Crosseno\Lexicon\Language\LanguageMatchingPolicy;
use PHPUnit\Framework\TestCase;

final class SuffixStemEquivalenceTest extends TestCase
{
    public function testInjectedStemmingCatchesInflectionsWithoutShortWordFalsePositives(): void
    {
        $equivalence = new SuffixStemEquivalence(
            suffixes: ['ING', 'ED', 'S'],
            minimumStemLength: 3,
            irregularRoots: ['RUNNING' => 'RUN'],
            collapseDoubledFinalConsonant: true,
        );

        self::assertTrue($equivalence->equivalent('STOPPED', 'STOP'));
        self::assertTrue($equivalence->equivalent('RUNNING', 'RUN'));
        self::assertTrue($equivalence->equivalent('GARDENS', 'GARDEN'));
        self::assertFalse($equivalence->equivalent('CATCH', 'CAT'));
        self::assertFalse($equivalence->equivalent('DOG', 'DO'));
    }

    public function testIntegratesWithLeakageClueValidator(): void
    {
        $normalizer = new class implements AnswerNormalizerInterface {
            public function profileId(): string
            {
                return 'test.upper.v1';
            }

            public function normalize(string $input): string
            {
                return strtoupper(trim($input));
            }
        };

        $services = new InMemoryLanguageServiceProvider([
            'en' => new LeakageLanguageServices(
                $normalizer,
                new SuffixStemEquivalence(suffixes: ['ING', 'ED', 'S'], minimumStemLength: 3),
            ),
        ]);
        $validator = new LeakageClueValidator($services);

        $answer = new Answer(
            new AnswerKey('xk1:answer:en:' . hash('sha256', 'GARDEN')),
            [new CellSymbol('G'), new CellSymbol('A'), new CellSymbol('R'), new CellSymbol('D'), new CellSymbol('E'), new CellSymbol('N')],
            'garden',
            ResourceLimits::standard(),
        );
        $target = new ClueTarget(0, $answer, null);
        $clue = new Clue(
            new ClueId('clue-1'),
            'A tool used for gardening outdoors',
            ClueType::Definition,
            new ClueDifficulty(50),
            new LanguageCode('en'),
            null,
        );

        $violations = $validator->validate(
            new ClueCandidate($target, $clue),
            new ClueValidationContext(new LanguageCode('en'), LanguageMatchingPolicy::Exact, 50, 50, leakagePolicy: new LeakagePolicy(representation: LeakageRepresentation::Lemmas)),
        );

        self::assertCount(1, $violations);
        self::assertSame(ValidationCode::SameRootLeakage, $violations[0]->code);
    }
}
