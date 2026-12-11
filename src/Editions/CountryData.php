<?php

namespace Wernersoderstrom\MockingbirdApiClient\Editions;

use Spatie\LaravelData\Attributes\MapInputName;
use Spatie\LaravelData\Data;

class CountryData extends Data
{
    /**
     * @param  string  $iso3166CountryCode  ISO 3166-1 alpha-2 code, e.g. `FI`
     */
    public function __construct(
        #[MapInputName('code')]
        public string $iso3166CountryCode,
        public string $name,
    ) {}
}
