<?php

namespace Wernersoderstrom\MockingbirdApiClient\Editions;

use Spatie\LaravelData\Attributes\MapInputName;
use Spatie\LaravelData\Data;

class ImageSheetData extends Data
{
    /**
     * @param  string|null  $paperName  E.g. `G-Print`
     * @param  string|null  $paperType  E.g. `Wood-free coated`
     * @param  int|null  $paperWeight  Grammage. `null` when 0 in Mockingbird
     * @param  string|null  $printing  E.g. `4+4`
     */
    public function __construct(
        #[MapInputName('name')]
        public ?string $paperName = null,

        #[MapInputName('paper.name')]
        public ?string $paperType = null,

        #[MapInputName('weight')]
        public ?int $paperWeight = null,

        #[MapInputName('printing.name')]
        public ?string $printing = null,

        public ?int $pages = null,
    ) {
        $this->paperWeight = $this->paperWeight === 0 ? null : $this->paperWeight;
    }

    /**
     * Mockingbird sends an unset weight as an empty string.
     *
     * @param  array<array-key, mixed>  $properties
     * @return array<array-key, mixed>
     */
    public static function prepareForPipeline(array $properties): array
    {
        if (($properties['weight'] ?? null) === '') {
            $properties['weight'] = null;
        }

        return $properties;
    }
}
