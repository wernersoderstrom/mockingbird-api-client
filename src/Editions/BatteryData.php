<?php

namespace Wernersoderstrom\MockingbirdApiClient\Editions;

use Spatie\LaravelData\Attributes\MapInputName;
use Spatie\LaravelData\Data;

class BatteryData extends Data
{
    /**
     * @param  string|null  $description  E.g. `3 batteries included (AG10 x 3 button cell batteries (1.5V x 3 = 4.5V)`
     * @param  string|null  $chemistry  Battery chemistry, e.g. `Zinc-Manganese dioxide`
     * @param  string|null  $chemistryOnixCodelistValue  ONIX battery chemistry code, e.g. `26`
     * @param  string|null  $infoOnixCodelistValue  ONIX battery info code, e.g. `03`
     * @param  string|null  $info  Whether batteries are supplied, e.g. `Batteries supplied`
     */
    public function __construct(
        public ?string $description = null,

        #[MapInputName('type.name')]
        public ?string $chemistry = null,

        #[MapInputName('type.onixCode')]
        public ?string $chemistryOnixCodelistValue = null,

        // Must come before $info, which replaces the info input with its name
        #[MapInputName('info.onixCode')]
        public ?string $infoOnixCodelistValue = null,

        #[MapInputName('info.name')]
        public ?string $info = null,
    ) {}
}
