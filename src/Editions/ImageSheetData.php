<?php

namespace Wernersoderstrom\MockingbirdApiClient\Editions;

use Spatie\LaravelData\Attributes\MapInputName;
use Spatie\LaravelData\Attributes\WithCast;
use Spatie\LaravelData\Data;
use Wernersoderstrom\MockingbirdApiClient\Casts\NullableIntegerCast;

class ImageSheetData extends Data
{
    /**
     * @param  string|null  $paperName  E.g. `G-Print`
     * @param  string|null  $paperType  E.g. `Wood-free coated`
     * @param  int|null  $paperWeight  Grammage. `null` when 0 or not a whole number in Mockingbird
     * @param  string|null  $printing  E.g. `4+4`
     */
    public function __construct(
        #[MapInputName('name')]
        public ?string $paperName = null,

        #[MapInputName('paper.name')]
        public ?string $paperType = null,

        #[MapInputName('weight')]
        #[WithCast(NullableIntegerCast::class)]
        public ?int $paperWeight = null,

        #[MapInputName('printing.name')]
        public ?string $printing = null,

        public ?int $pages = null,
    ) {
        $this->paperWeight = $this->paperWeight === 0 ? null : $this->paperWeight;
    }
}
