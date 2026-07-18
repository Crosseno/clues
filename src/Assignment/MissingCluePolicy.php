<?php

declare(strict_types=1);

namespace Crosseno\Clues\Assignment;

enum MissingCluePolicy: string
{
    case FailAssignment = 'fail_assignment';
    case AllowPartial = 'allow_partial';
}
