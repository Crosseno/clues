<?php

declare(strict_types=1);

namespace Crosseno\Clues\Validation;

enum LeakageRepresentation: string
{
    case DisplayText = 'display_text';
    case NormalizedTokens = 'normalized_tokens';
    case Lemmas = 'lemmas';
    case InflectedForms = 'inflected_forms';
}
