<?php

namespace Wernersoderstrom\MockingbirdApiClient\Editions;

use Spatie\LaravelData\Data;

class SalesTypeData extends Data
{
    /**
     * @param  string  $id  `1`, `2` or `3`
     * @param  string  $name  `Unit sales`, `Licencing for libraries` or `Subscription`
     */
    public function __construct(
        public string $id,
        public string $name,
    ) {}
}
