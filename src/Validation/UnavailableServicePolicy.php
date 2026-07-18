<?php

declare(strict_types=1);

namespace Crosseno\Clues\Validation;

enum UnavailableServicePolicy: string
{
    case RejectCandidate = 'reject_candidate';
    case SkipCheck = 'skip_check';
}
