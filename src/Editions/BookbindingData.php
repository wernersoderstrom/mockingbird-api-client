<?php

namespace Wernersoderstrom\MockingbirdApiClient\Editions;

use Spatie\LaravelData\Attributes\MapInputName;
use Spatie\LaravelData\Data;

class BookbindingData extends Data
{
    /**
     * @param  string|null  $binding  E.g. `Glued binding`
     * @param  string|null  $boardThickness  In millimetres, e.g. `2.0`
     * @param  string|null  $ribbonMarker  Ribbon bookmark
     * @param  string|null  $spineType  E.g. `Rounded`
     * @param  float|null  $spineWidth  In millimetres, e.g. `12.88`
     */
    public function __construct(
        #[MapInputName('binding.name')]
        public ?string $binding = null,

        #[MapInputName('boardThickness.name')]
        public ?string $boardThickness = null,

        public ?string $headband = null,

        public ?string $ribbonMarker = null,

        #[MapInputName('spineType.name')]
        public ?string $spineType = null,

        public ?float $spineWidth = null,

        public ?string $comment = null,
    ) {}
}
