<?php

namespace Wernersoderstrom\MockingbirdApiClient\Editions;

use Spatie\LaravelData\Data;

class SalesChannelData extends Data
{
    /**
     * @param  string  $name  E.g. `BookBeat`
     * @param  string|null  $onixSalesOutletId  ONIX sales outlet code, e.g. `BOO`. `null` when the channel has none. Not unique: `Ellibs` and `Ellibs libraries` are both `ELL`
     */
    public function __construct(
        public string $name,
        public ?string $onixSalesOutletId,
    ) {}
}
