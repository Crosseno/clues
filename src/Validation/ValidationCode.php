<?php

declare(strict_types=1);

namespace Crosseno\Clues\Validation;

enum ValidationCode: string
{
    case AnswerLeakage = 'answer_leakage';
    case SameRootLeakage = 'same_root_leakage';
    case CrossEntryLeakage = 'cross_entry_leakage';
    case DuplicateClue = 'duplicate_clue';
    case UnsupportedSense = 'unsupported_sense';
    case AmbiguousSense = 'ambiguous_sense';
    case LanguageMismatch = 'language_mismatch';
    case LengthPolicy = 'length_policy';
    case DifficultyMismatch = 'difficulty_mismatch';
    case MissingClue = 'missing_clue';
    case LanguageServiceUnavailable = 'language_service_unavailable';
}
