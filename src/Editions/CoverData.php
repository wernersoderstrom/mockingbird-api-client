<?php

namespace Wernersoderstrom\MockingbirdApiClient\Editions;

use Spatie\LaravelData\Attributes\MapInputName;
use Spatie\LaravelData\Data;

class CoverData extends Data
{
    /**
     * @param  string|null  $material  Case material, e.g. `GEL-LS-191 black`
     * @param  string|null  $paperType  E.g. `Wood-free coated` or `Other`
     * @param  string|null  $paperName  Custom paper name, e.g. `ARTG130`
     * @param  int|null  $paperWeight  Grammage. `null` when 0 in Mockingbird
     * @param  string|null  $printing  E.g. `4+0`
     * @param  string|null  $foil  E.g. `Kurz Luxor 220 gold`
     * @param  string|null  $foilPlacement  E.g. `Spine`
     */
    public function __construct(
        public ?string $material = null,

        #[MapInputName('paper.name')]
        public ?string $paperType = null,

        #[MapInputName('paper.customName')]
        public ?string $paperName = null,

        public ?int $paperWeight = null,

        #[MapInputName('printing.name')]
        public ?string $printing = null,

        public ?string $colors = null,

        #[MapInputName('lamination.name')]
        public ?string $lamination = null,

        public ?string $foil = null,

        #[MapInputName('placement.name')]
        public ?string $foilPlacement = null,

        public bool $hasBlindEmbossing = false,
        public bool $hasDispersionVarnish = false,
        public bool $hasReliefSpotVarnish = false,
        public bool $hasUvSpotVarnishGlossy = false,
        public bool $hasUvSpotVarnishMatt = false,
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
        if (($properties['paperWeight'] ?? null) === '') {
            $properties['paperWeight'] = null;
        }

        return $properties;
    }
}
