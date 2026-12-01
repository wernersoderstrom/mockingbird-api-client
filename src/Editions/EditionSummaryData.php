<?php

namespace Wernersoderstrom\MockingbirdApiClient\Editions;

use Spatie\LaravelData\Attributes\MapInputName;
use Spatie\LaravelData\Data;

class EditionSummaryData extends Data
{
    /**
     * @param  string  $id  Mockingbird product ID
     * @param  int|null  $gtin  EAN-13 / ISBN-13, `null` when the edition has none
     */
    public function __construct(
        #[MapInputName('productId')]
        public string $id,

        #[MapInputName('editionIdLegacy')]
        public int $legacyId,

        #[MapInputName('ean')]
        public ?int $gtin,

        public string $title,

        #[MapInputName('publishingHouse.name')]
        public string $publishingHouse,
    ) {}
}
