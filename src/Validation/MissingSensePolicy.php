<?php

declare(strict_types=1);

namespace Crosseno\Clues\Validation;

enum MissingSensePolicy: string
{
    case RejectAmbiguous = 'reject_ambiguous';
    case AllowUnmapped = 'allow_unmapped';
}
