<?php

declare(strict_types=1);

namespace Crosseno\Clues\Tests\Support;

use Crosseno\Clues\Assignment\DeterministicClueAssigner;
use Crosseno\Clues\Contract\ClueValidatorInterface;
use Crosseno\Clues\Model\Clue;
use Crosseno\Clues\Model\ClueDifficulty;
use Crosseno\Clues\Model\ClueId;
use Crosseno\Clues\Model\ClueType;
use Crosseno\Clues\Scoring\DifficultyClueScorer;
use Crosseno\Clues\Selection\DeterministicClueSelector;
use Crosseno\Clues\Validation\CompositeClueValidator;
use Crosseno\Clues\Validation\DifficultyClueValidator;
use Crosseno\Clues\Validation\InMemoryLanguageServiceProvider;
use Crosseno\Clues\Validation\LanguageClueValidator;
use Crosseno\Clues\Validation\LeakageClueValidator;
use Crosseno\Clues\Validation\LeakageLanguageServices;
use Crosseno\Clues\Validation\LengthClueValidator;
use Crosseno\Clues\Validation\SenseClueValidator;
use Crosseno\Clues\Validation\StandardClueSetValidator;
use Crosseno\Core\Answer\Answer;
use Crosseno\Core\Answer\AnswerKey;
use Crosseno\Core\Answer\SenseKey;
use Crosseno\Core\Crossword\Crossword;
use Crosseno\Core\Crossword\CrosswordEntry;
use Crosseno\Core\Crossword\DuplicatePlacementPolicy;
use Crosseno\Core\Grid\CellSymbol;
use Crosseno\Core\Grid\Direction;
use Crosseno\Core\Grid\Grid;
use Crosseno\Core\Grid\GridDimensions;
use Crosseno\Core\Grid\Placement;
use Crosseno\Core\Grid\Position;
use Crosseno\Core\ResourceLimits;
use Crosseno\Lexicon\Identity\StableKeyAlgorithmVersion;
use Crosseno\Lexicon\Identity\StableSenseKey;
use Crosseno\Lexicon\Language\AnswerNormalizerInterface;
use Crosseno\Lexicon\Language\LanguageCode;
use Crosseno\Lexicon\Language\LexicalEquivalenceInterface;
use Crosseno\Lexicon\Language\Rfc4647LanguageMatcher;

final class FixtureFactory
{
    public static function sense(string $name): StableSenseKey
    {
        return new StableSenseKey(
            new SenseKey('xk1:sense:test:' . hash('sha256', $name)),
            StableKeyAlgorithmVersion::v1(),
        );
    }

    public static function clue(string $id, string $text, StableSenseKey $sense, int $difficulty = 50, string $language = 'en'): Clue
    {
        return new Clue(new ClueId($id), $text, ClueType::Definition, new ClueDifficulty($difficulty), new LanguageCode($language), $sense);
    }

    public static function crossword(): Crossword
    {
        $limits = ResourceLimits::standard();
        $cat = self::answer('answer-cat', 'CAT');
        $dog = self::answer('answer-dog', 'DOG');

        return new Crossword(
            Grid::empty(new GridDimensions(2, 3), $limits),
            [
                new CrosswordEntry($cat, new Placement(new Position(0, 0), Direction::Horizontal, 3, $limits), self::sense('cat')->coreKey),
                new CrosswordEntry($dog, new Placement(new Position(1, 0), Direction::Horizontal, 3, $limits), self::sense('dog')->coreKey),
            ],
            DuplicatePlacementPolicy::Forbid,
            $limits,
        );
    }

    public static function languageServices(): InMemoryLanguageServiceProvider
    {
        $services = new LeakageLanguageServices(new TestNormalizer(), new TestEquivalence());

        return new InMemoryLanguageServiceProvider(['en' => $services, 'en-GB' => $services]);
    }

    public static function validator(): ClueValidatorInterface
    {
        return new CompositeClueValidator([
            new LanguageClueValidator(new Rfc4647LanguageMatcher()),
            new SenseClueValidator(),
            new LengthClueValidator(),
            new DifficultyClueValidator(),
            new LeakageClueValidator(self::languageServices()),
        ]);
    }

    public static function assigner(): DeterministicClueAssigner
    {
        return new DeterministicClueAssigner(
            self::validator(),
            new DeterministicClueSelector(new DifficultyClueScorer()),
            new StandardClueSetValidator(self::languageServices()),
        );
    }

    public static function answer(string $key, string $text): Answer
    {
        $cellText = (string) preg_replace('/\s+/u', '', $text);

        return new Answer(
            new AnswerKey($key),
            array_map(static fn(string $cell): CellSymbol => new CellSymbol($cell), str_split($cellText)),
            $text,
            ResourceLimits::standard(),
        );
    }
}

final readonly class TestNormalizer implements AnswerNormalizerInterface
{
    public function profileId(): string
    {
        return 'test-normalizer-v1';
    }

    public function normalize(string $answer): string
    {
        return mb_strtoupper((string) preg_replace('/[^\p{L}\p{N}]+/u', '', $answer), 'UTF-8');
    }
}

final readonly class TestEquivalence implements LexicalEquivalenceInterface
{
    public function root(string $normalizedText): string
    {
        return str_ends_with($normalizedText, 'S') ? substr($normalizedText, 0, -1) : $normalizedText;
    }

    public function equivalent(string $leftNormalizedText, string $rightNormalizedText): bool
    {
        return $this->root($leftNormalizedText) === $this->root($rightNormalizedText);
    }
}
