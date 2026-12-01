<?php

namespace Wernersoderstrom\MockingbirdApiClient\Editions;

use Spatie\LaravelData\Data;

class LinkData extends Data
{
    /**
     * @param  string  $name  E.g. `Reading sample`
     */
    public function __construct(
        public string $name,
        public string $url,
        public bool $isWebsite,
        public bool $isBlog,
    ) {}
}
