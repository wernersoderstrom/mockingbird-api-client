<?php

namespace Wernersoderstrom\MockingbirdApiClient\Editions;

use Carbon\Carbon;
use Illuminate\Support\Str;
use Spatie\LaravelData\Attributes\Computed;
use Spatie\LaravelData\Attributes\DataCollectionOf;
use Spatie\LaravelData\Attributes\Hidden;
use Spatie\LaravelData\Attributes\MapInputName;
use Spatie\LaravelData\Attributes\WithCast;
use Spatie\LaravelData\Casts\DateTimeInterfaceCast;
use Spatie\LaravelData\Data;
use Spatie\LaravelData\DataCollection;
use Wernersoderstrom\MockingbirdApiClient\Casts\NonEmptyLinksCast;
use Wernersoderstrom\MockingbirdApiClient\Casts\NonEmptyTextsCast;
use Wernersoderstrom\MockingbirdApiClient\Exceptions\UnsupportedBindingCode;

class EditionData extends Data
{
    /** This edition is the work's main edition */
    #[Computed]
    public bool $isMainEdition;

    /** This edition is the work's web edition */
    #[Computed]
    public bool $isWebEdition;

    /** Has a contributor whose role contains "Translator" */
    #[Computed]
    public bool $isTranslated;

    /** The brand, unless it is Johnny Kniga or the same as the publishing house */
    #[Computed]
    public ?string $imprint;

    /**
     * Target groups from the work's communication plan, e.g. `Tapalukijat`
     *
     * @var array<int, string>
     */
    #[Computed]
    public array $targetGroups;

    /** Year the work was first published, e.g. the original of a translation. From the work's `firstPublishedYear` */
    #[Computed]
    public ?int $firstPublishedYear;

    /**
     * @param  string  $id  Mockingbird product ID
     * @param  string|null  $bibliographicCharacters  Characters of the book as free text, e.g. `Jali Wahlsten`. `null` when empty in Mockingbird
     * @param  int|null  $gtin  EAN-13 / ISBN-13
     * @param  string|null  $publishingHouseId  Mockingbird publishing house, e.g. `wsoy`
     * @param  DataCollection<int, ContributorData>  $contributors
     * @param  DataCollection<int, AwardData>  $awards
     * @param  array<int, string>  $keywords
     * @param  array<int, string>  $webKeywords  Keywords for web shops
     * @param  array<int, string>  $bookTypes
     * @param  float|null  $depth  `null` when 0 in Mockingbird
     * @param  float|null  $height  `null` when 0 in Mockingbird
     * @param  float|null  $weight  `null` when 0 in Mockingbird
     * @param  float|null  $width  `null` when 0 in Mockingbird
     * @param  float|null  $estimatedDepth  Estimate before the real measurements are known. `null` when 0 or not set in Mockingbird
     * @param  float|null  $estimatedHeight  Estimate before the real measurements are known. `null` when 0 or not set in Mockingbird
     * @param  float|null  $estimatedWeight  Estimate before the real measurements are known. `null` when 0 or not set in Mockingbird
     * @param  float|null  $estimatedWidth  Estimate before the real measurements are known. `null` when 0 or not set in Mockingbird
     * @param  DataCollection<int, LanguageData>  $languages
     * @param  DataCollection<int, LanguageData>  $originalLanguages
     * @param  DataCollection<int, CountryData>  $countriesIncluded  Countries where the edition may be sold, empty when not set
     * @param  DataCollection<int, CountryData>  $countriesExcluded  Countries where the edition may not be sold, empty when not set
     * @param  int|null  $pages  `null` when 0 in Mockingbird
     * @param  int|null  $estimatedPages  `null` when 0 in Mockingbird
     * @param  int|null  $durationInSeconds  Length of audio products. `null` when 0 in Mockingbird
     * @param  int|null  $characters  Length of e-books in characters. `null` when 0 in Mockingbird
     * @param  DataCollection<int, LinkData>  $links  E.g. reading samples, links without a URL removed
     * @param  Carbon|null  $firstSellingDay  `null` when not set in Mockingbird
     * @param  Carbon|null  $rightsPeriodStart  Start of the publishing rights period
     * @param  Carbon|null  $activeWebPeriodStart  Start of the period the product is shown in web shops, from `v1/Edition/{id}/AgencyRights`
     * @param  Carbon|null  $activeWebPeriodEnd  End of the period the product is shown in web shops, from `v1/Edition/{id}/AgencyRights`. `null` when open-ended
     * @param  Carbon|null  $rightsPeriodEnd  End of the publishing rights period, `null` when open-ended
     * @param  DataCollection<int, PriceData>  $prices
     * @param  float  $vatRate  VAT as a fraction, e.g. 0.135 for 13.5 %
     * @param  DataCollection<int, TextData>  $texts  Marketing texts as HTML, empty texts removed
     * @param  PrintData|null  $print  Current print from `v2/EditionByIsbn/{gtin}/Print`. `null` when the edition has no prints
     * @param  SeasonData|null  $backlistSeason  `null` when not set in Mockingbird
     * @param  BatteryData|null  $battery  `null` when the product has no batteries
     * @param  string|null  $marketingSerie  `null` when empty in Mockingbird
     * @param  string|null  $effortType  E.g. `Basic` or `Star`
     * @param  string|null  $pocketBookPriceGroup  Price group of pocket books, e.g. `G`
     * @param  string|null  $salesStatus  E.g. `Passive`
     * @param  string|null  $internalTitle  Title shortened so that it and the format suffix (e.g. `kirja`, `e-kirja`) fit in 50 characters
     */
    public function __construct(
        #[MapInputName('productId')]
        public string $id,

        #[MapInputName('editionIdLegacy')]
        public int $legacyId,

        #[MapInputName('workIdLegacy')]
        public int $legacyWorkId,

        public string $title,

        public ?string $subtitle,
        public ?string $originalTitle,

        public ?string $bibliographicCharacters,

        #[MapInputName('ean')]
        public ?int $gtin,

        // Must come before $publishingHouse, which replaces the publishingHouse input with its name
        #[MapInputName('publishingHouse.id')]
        public ?string $publishingHouseId,

        #[MapInputName('publishingHouse.name')]
        public string $publishingHouse,

        #[MapInputName('brand.name')]
        public ?string $brand,

        public BindingCodeData $bindingCode,

        public bool $isDigital,

        #[DataCollectionOf(ContributorData::class)]
        public DataCollection $contributors,

        #[MapInputName('serie.name')]
        public ?string $serie,

        public ?string $marketingSerie,

        #[MapInputName('effortType.name')]
        public ?string $effortType,

        public ?CostCenterData $costCenter,

        public ?SeasonData $season,

        public ?SeasonData $backlistSeason,

        #[MapInputName('governingCode.name')]
        public string $governingCode,

        #[DataCollectionOf(AwardData::class)]
        public DataCollection $awards,

        public array $keywords,
        public array $bookTypes,

        public ?LibraryCodeData $libraryCode,

        public ?MainGroupData $mainGroup,

        #[MapInputName('subgroup')]
        public ?SubGroupData $subGroup,

        #[MapInputName('measurements.depth')]
        public ?float $depth,

        #[MapInputName('measurements.height')]
        public ?float $height,

        #[MapInputName('measurements.weight')]
        public ?float $weight,

        #[MapInputName('measurements.width')]
        public ?float $width,

        #[MapInputName('measurementsEstimated.depth')]
        public ?float $estimatedDepth,

        #[MapInputName('measurementsEstimated.height')]
        public ?float $estimatedHeight,

        #[MapInputName('measurementsEstimated.weight')]
        public ?float $estimatedWeight,

        #[MapInputName('measurementsEstimated.width')]
        public ?float $estimatedWidth,

        #[DataCollectionOf(LanguageData::class)]
        public DataCollection $languages,

        #[DataCollectionOf(LanguageData::class)]
        public DataCollection $originalLanguages,

        #[MapInputName('countries.included')]
        #[DataCollectionOf(CountryData::class)]
        public DataCollection $countriesIncluded,

        #[MapInputName('countries.excluded')]
        #[DataCollectionOf(CountryData::class)]
        public DataCollection $countriesExcluded,

        #[MapInputName('pages')]
        public ?int $pages,

        #[MapInputName('mediaLength.estimatedPages')]
        public ?int $estimatedPages,

        #[MapInputName('mediaLength.durationInSeconds')]
        public ?int $durationInSeconds,

        #[MapInputName('mediaLength.characters')]
        public ?int $characters,

        #[DataCollectionOf(PriceData::class)]
        public DataCollection $prices,

        #[MapInputName('priceGroupPocket.name')]
        public ?string $pocketBookPriceGroup,

        #[MapInputName('prohibitTextAndDataMining')]
        public bool $textAndDataMiningProhibited,

        #[WithCast(DateTimeInterfaceCast::class, format: 'Y-m-d\TH:i:s')]
        public ?Carbon $publishingDate,

        #[WithCast(DateTimeInterfaceCast::class, format: 'Y-m-d\TH:i:s')]
        public ?Carbon $firstSellingDay,

        #[MapInputName('rightsPeriod.start')]
        #[WithCast(DateTimeInterfaceCast::class, format: 'Y-m-d\TH:i:s')]
        public ?Carbon $rightsPeriodStart,

        #[MapInputName('rightsPeriod.end')]
        #[WithCast(DateTimeInterfaceCast::class, format: 'Y-m-d\TH:i:s')]
        public ?Carbon $rightsPeriodEnd,

        #[MapInputName('agencyRights.activeWebPeriod.start')]
        #[WithCast(DateTimeInterfaceCast::class, format: 'Y-m-d\TH:i:s')]
        public ?Carbon $activeWebPeriodStart,

        #[MapInputName('agencyRights.activeWebPeriod.end')]
        #[WithCast(DateTimeInterfaceCast::class, format: 'Y-m-d\TH:i:s')]
        public ?Carbon $activeWebPeriodEnd,

        public ?int $stockBalance,

        public ?string $technicalProductionTypeName,

        #[MapInputName('vat')]
        public float $vatRate,

        #[WithCast(NonEmptyTextsCast::class)]
        #[DataCollectionOf(TextData::class)]
        public DataCollection $texts,

        #[Computed]
        public ?string $internalTitle,

        #[MapInputName('dispositionCode.name')]
        public string $dispositionCode,

        #[MapInputName('salesStatus.name')]
        public ?string $salesStatus,

        #[WithCast(NonEmptyLinksCast::class)]
        #[DataCollectionOf(LinkData::class)]
        public DataCollection $links,

        public ?BatteryData $battery,

        public ?PrintData $print,

        public array $webKeywords,

        #[Hidden]
        public WorkData $work,

        /** TODO
         *
         * assets
         */
    ) {
        $this->internalTitle = $this->resolveInternalTitle();
        $this->isTranslated = $this->resolveIsTranslated();
        $this->pages = $this->pages === 0 ? null : $this->pages;
        $this->estimatedPages = $this->estimatedPages === 0 ? null : $this->estimatedPages;
        $this->durationInSeconds = $this->durationInSeconds === 0 ? null : $this->durationInSeconds;
        $this->characters = $this->characters === 0 ? null : $this->characters;

        $this->isMainEdition = $this->id === $this->work->mainEditionProductId;
        $this->isWebEdition = $this->id === $this->work->webEditionProductId;

        // Map 0.0 value in measurements to null
        $this->depth = $this->depth === 0.0 ? null : $this->depth;
        $this->height = $this->height === 0.0 ? null : $this->height;
        $this->weight = $this->weight === 0.0 ? null : $this->weight;
        $this->width = $this->width === 0.0 ? null : $this->width;
        $this->estimatedDepth = $this->estimatedDepth === 0.0 ? null : $this->estimatedDepth;
        $this->estimatedHeight = $this->estimatedHeight === 0.0 ? null : $this->estimatedHeight;
        $this->estimatedWeight = $this->estimatedWeight === 0.0 ? null : $this->estimatedWeight;
        $this->estimatedWidth = $this->estimatedWidth === 0.0 ? null : $this->estimatedWidth;

        $this->imprint = $this->resolveImprint();

        $this->marketingSerie = $this->marketingSerie === '' ? null : $this->marketingSerie;
        $this->bibliographicCharacters = $this->bibliographicCharacters === '' ? null : $this->bibliographicCharacters;

        /** @var array<int, string> $targetGroups */
        $targetGroups = $this->work->targetGroups;
        $this->targetGroups = $targetGroups;
        $this->firstPublishedYear = $this->work->firstPublishedYear;
    }

    /**
     * Mockingbird leaves `countries` out when no countries are set.
     *
     * @param  array<array-key, mixed>  $properties
     * @return array<array-key, mixed>
     */
    public static function prepareForPipeline(array $properties): array
    {
        $countries = is_array($properties['countries'] ?? null) ? $properties['countries'] : [];

        $properties['countries'] = [
            'included' => $countries['included'] ?? [],
            'excluded' => $countries['excluded'] ?? [],
        ];

        return $properties;
    }

    private function resolveInternalTitle(): string
    {
        $bindingCodeMapping = [
            'Podcast' => 'podcast',
            'Hardback' => 'kirja',
            'Saddle-stitched' => 'kirja',
            'Paperback' => 'kirja',
            'Spiral bound' => 'kirja',
            'Flex' => 'kirja',
            'Pocket book' => 'pokkari',
            'Trade paperback or "Jättipokkari"' => 'kirja',
            'Board book' => 'kirja',
            'Downloadable audio file' => 'ä-kirja',
            'CD' => 'cd',
            'MP3-CD' => 'cd',
            'Other audio format' => 'muu audio',
            'Picture-and-audio book' => 'kä-kirja',
            'ePub2' => 'e-kirja',
            'ePub3' => 'e-kirja',
            'Application' => 'sovellus',
            'Kit' => 'paketti',
            'Miscellaneous' => 'muu',
            'Pre-recorded digital audio player' => 'kirjastosoitin',
            'PDF' => 'pdf',
            'Calendar (Hardback)' => 'kalenteri',
            'Calendar (Paperback)' => 'kalenteri',
            'Calendar (Other)' => 'kalenteri',
            'Marketing material' => 'mark. materiaali',
            'Multiple-component retail product' => 'moniosainen',
        ];

        if (array_key_exists($this->bindingCode->name, $bindingCodeMapping) === false) {
            throw UnsupportedBindingCode::forInternalTitle($this->bindingCode->name);
        }

        $format = $bindingCodeMapping[$this->bindingCode->name];

        if ($this->print?->ebookHasAudioFile === true) {
            $format = 'eä-kirja';
        }

        // Space reserved for format + one space
        $spaceForFormat = mb_strlen($format) + 1;

        return trim(mb_substr($this->title, 0, 50 - $spaceForFormat)).' '.$format;
    }

    /**
     * The printer contributor, excluding "Yhteispainatus". `null` for digital products.
     */
    public function printer(): ?ContributorData
    {
        if ($this->isDigital) {
            return null;
        }

        return $this->contributors
            ->toCollection()
            ->where('role.name', 'Printer')
            ->reject(fn (ContributorData $contributor) => Str::contains($contributor->fullName, 'Yhteispainatus'))
            ->first();
    }

    /**
     * Retail price calculated from the reseller price including VAT.
     *
     * Pocket books, manga and digital products are rounded up to the next 10 cents, everything else to the next .90.
     */
    public function calculatedPublisherRetailPrice(): ?PriceData
    {
        $resellerPrice = $this->prices
            ->toCollection()
            ->firstWhere('type', 'ResellerPriceIncludingVat')
            ?->value;

        if ($resellerPrice === null) {
            return null;
        }

        if ($resellerPrice === 0.0) {
            $value = 0.0;
        } else {
            // Integer arithmetic in units of 1/100000 EUR to avoid float rounding errors
            $units = (int) round($resellerPrice * 100) * (int) round($this->retailPriceMultiplier() * 1000);

            // Rounding for pocket books, manga and digital products is up to nearest 10 cents
            if ($this->costCenter?->id === 965 || $this->bindingCode->name === 'Pocket book' || $this->isDigital) {
                $value = intdiv($units + 9999, 10000) / 10;
            } else {
                // All others to nearest 90 cents
                $euros = intdiv($units, 100000);

                if ($units % 100000 > 90000) {
                    $euros++;
                }

                $value = $euros + 0.9;
            }
        }

        return new PriceData(
            currency: 'EUR',
            value: $value,
            type: 'CalculatedPublisherRetailPrice',
            onixCodelistValue: null,
        );
    }

    /**
     * Multiplier from the reseller price including VAT to the retail price.
     */
    public function retailPriceMultiplier(): float
    {
        // Manga and pocket books
        if ($this->costCenter?->id === 965 || $this->bindingCode->name === 'Pocket book') {
            return 1.645;
        }

        // Immaterial
        if ($this->isDigital) {
            return 1.435;
        }

        // Other formats and default
        return match ($this->bindingCode->name) {
            'Application',
            'Downloadable audio file',
            'ePub2',
            'ePub3',
            'PDF',
            'Picture-and-audio book',
            'Podcast' => 1.435,

            default => 1.205,
        };
    }

    /**
     * Cost center of the work.
     */
    public function mainEditionCostCenter(): ?CostCenterData
    {
        return $this->work->costCenter;
    }

    /**
     * GTIN of the work's main edition.
     */
    public function mainEditionGtin(): ?int
    {
        return $this->work->mainEditionGtin;
    }

    public function resolveIsTranslated(): bool
    {
        $translators = $this->contributors
            ->toCollection()
            ->filter(
                fn (ContributorData $contributor) => Str::contains($contributor->role->name, 'Translator')
            );

        return $translators->isNotEmpty();
    }

    private function resolveImprint(): ?string
    {
        if ($this->brand === null) {
            return null;
        }

        if ($this->brand === 'Johnny Kniga') {
            return null;
        }

        if ($this->brand === $this->publishingHouse) {
            return null;
        }

        return $this->brand;
    }
}
