<?php

namespace Wernersoderstrom\MockingbirdApiClient\Editions;

use Spatie\LaravelData\Attributes\MapInputName;
use Spatie\LaravelData\Data;

class EndpapersData extends Data
{
    /**
     * @param  string|null  $paperType  E.g. `Wood-free book paper` or `Other`
     * @param  string|null  $paperName  Custom paper name, e.g. `MUNPC115_15`
     * @param  int|null  $paperWeight  Grammage. `null` when 0 in Mockingbird
     * @param  string|null  $printing  E.g. `0+0`
     */
    public function __construct(
        #[MapInputName('paper.name')]
        public ?string $paperType = null,

        #[MapInputName('paper.customName')]
        public ?string $paperName = null,

        #[MapInputName('weight')]
        public ?int $paperWeight = null,

        #[MapInputName('printing.name')]
        public ?string $printing = null,

        public ?string $colors = null,

        public bool $isSelfEnded = false,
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
