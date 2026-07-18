<?php

declare(strict_types=1);

namespace Crosseno\Clues\Validation;

enum LeakageBoundary: string
{
    case WholeToken = 'whole_token';
    case Substring = 'substring';
}
