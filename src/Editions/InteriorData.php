<?php

namespace Wernersoderstrom\MockingbirdApiClient\Editions;

use Spatie\LaravelData\Attributes\MapInputName;
use Spatie\LaravelData\Data;

class InteriorData extends Data
{
    /**
     * @param  string|null  $paperName  E.g. `HOLMEN Book Cream, FSC`
     * @param  string|null  $paperType  E.g. `Wood-containing (text)`
     * @param  string|null  $paperWeight  Grammage, e.g. `70`, or `Other` when given in `paperWeightCustomValue`
     * @param  string|null  $paperBulk  E.g. `2.0`, or `Other` when given in `paperBulkCustomValue`
     * @param  string|null  $printing  E.g. `1+1`
     * @param  int|null  $trimmedFormatWidth  In millimetres. `null` when 0 in Mockingbird
     * @param  int|null  $trimmedFormatHeight  In millimetres. `null` when 0 in Mockingbird
     */
    public function __construct(
        #[MapInputName('name')]
        public ?string $paperName = null,

        #[MapInputName('paper.name')]
        public ?string $paperType = null,

        #[MapInputName('weight.name')]
        public ?string $paperWeight = null,

        #[MapInputName('weight.customValue')]
        public ?float $paperWeightCustomValue = null,

        #[MapInputName('bulk.name')]
        public ?string $paperBulk = null,

        #[MapInputName('bulk.customValue')]
        public ?float $paperBulkCustomValue = null,

        #[MapInputName('printing.name')]
        public ?string $printing = null,

        public ?string $colors = null,

        #[MapInputName('trimmedFormat.width')]
        public ?int $trimmedFormatWidth = null,

        #[MapInputName('trimmedFormat.height')]
        public ?int $trimmedFormatHeight = null,
    ) {
        $this->paperType = $this->paperType === '' ? null : $this->paperType;
        $this->trimmedFormatWidth = $this->trimmedFormatWidth === 0 ? null : $this->trimmedFormatWidth;
        $this->trimmedFormatHeight = $this->trimmedFormatHeight === 0 ? null : $this->trimmedFormatHeight;
    }
}
