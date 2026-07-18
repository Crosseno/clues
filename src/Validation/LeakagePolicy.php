<?php

declare(strict_types=1);

namespace Crosseno\Clues\Validation;

final readonly class LeakagePolicy
{
    public function __construct(
        public LeakageRepresentation $representation = LeakageRepresentation::NormalizedTokens,
        public LeakageBoundary $boundary = LeakageBoundary::WholeToken,
        public UnavailableServicePolicy $unavailableService = UnavailableServicePolicy::RejectCandidate,
    ) {}
}
