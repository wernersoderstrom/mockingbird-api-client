<?php

namespace Wernersoderstrom\MockingbirdApiClient\Editions;

use Spatie\LaravelData\Data;

class LibraryCodeData extends Data
{
    /**
     * @param  string|null  $id  Finnish public library classification (YKL) code, e.g. `84.2`
     * @param  string|null  $prefixId  Prefix of the code, e.g. `L` or `N`
     */
    public function __construct(
        public ?string $id = null,
        public ?string $prefixId = null,
    ) {}
}
