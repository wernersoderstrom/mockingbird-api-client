<?php

namespace Wernersoderstrom\MockingbirdApiClient\Editions;

use Spatie\LaravelData\Attributes\MapInputName;
use Spatie\LaravelData\Data;

class PrintData extends Data
{
    /**
     * @param  CoverData|null  $case  Hardback case
     * @param  CoverData|null  $printedCase  Printed hardback case
     * @param  string|null  $ebookVersion  ePub version, e.g. `2.0` or `3.0`
     * @param  bool  $ebookHasAudioFile  The e-book contains audio
     */
    public function __construct(
        public int $printNumber,

        public ?InteriorData $interior = null,

        #[MapInputName('covers.case')]
        public ?CoverData $case = null,

        #[MapInputName('covers.dustJacket')]
        public ?CoverData $dustJacket = null,

        #[MapInputName('covers.printedCase')]
        public ?CoverData $printedCase = null,

        #[MapInputName('covers.softCover')]
        public ?CoverData $softCover = null,

        public ?EndpapersData $endpapers = null,

        public ?ImageSheetData $imageSheet = null,

        public ?BookbindingData $bookbinding = null,

        #[MapInputName('ebook.version')]
        public ?string $ebookVersion = null,

        #[MapInputName('ebook.hasAudioFile')]
        public bool $ebookHasAudioFile = false,
    ) {}

    /**
     * Mockingbird returns empty parts as `[]` instead of `null`.
     *
     * @param  array<array-key, mixed>  $properties
     * @return array<array-key, mixed>
     */
    public static function prepareForPipeline(array $properties): array
    {
        foreach (['interior', 'endpapers', 'imageSheet', 'bookbinding', 'covers'] as $part) {
            if (($properties[$part] ?? null) === []) {
                $properties[$part] = null;
            }
        }

        if (is_array($properties['covers'] ?? null)) {
            $properties['covers'] = array_map(
                fn (mixed $cover) => $cover === [] ? null : $cover,
                $properties['covers']
            );
        }

        return $properties;
    }
}
