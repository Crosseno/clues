<?php

declare(strict_types=1);

namespace Crosseno\Clues\Model;

enum ClueType: string
{
    case Definition = 'definition';
    case Synonym = 'synonym';
    case Translation = 'translation';
    case ExampleSentence = 'example_sentence';
    case Grammar = 'grammar';
    case Factual = 'factual';
    case Category = 'category';
    case Wordplay = 'wordplay';
}
