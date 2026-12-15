<?php

namespace Wernersoderstrom\MockingbirdApiClient\Editions;

use Spatie\LaravelData\Data;

class DistributionRuleData extends Data
{
    public function __construct(
        public SalesChannelData $salesChannel,
        public SalesTypeData $salesType,
        public bool $hasDistribution,
        public bool $hasRights,
        public bool $isBlocked,
    ) {}
}
