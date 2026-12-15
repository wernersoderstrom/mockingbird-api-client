<?php

use Illuminate\Http\Client\Request;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Http;
use Spatie\LaravelData\DataCollection;
use Wernersoderstrom\MockingbirdApiClient\Contacts\ContactService;
use Wernersoderstrom\MockingbirdApiClient\Editions\AwardData;
use Wernersoderstrom\MockingbirdApiClient\Editions\BatteryData;
use Wernersoderstrom\MockingbirdApiClient\Editions\ContributorData;
use Wernersoderstrom\MockingbirdApiClient\Editions\ContributorRoleData;
use Wernersoderstrom\MockingbirdApiClient\Editions\DistributionRuleData;
use Wernersoderstrom\MockingbirdApiClient\Editions\EditionService;
use Wernersoderstrom\MockingbirdApiClient\Editions\LanguageData;
use Wernersoderstrom\MockingbirdApiClient\Editions\LinkData;
use Wernersoderstrom\MockingbirdApiClient\Editions\PriceData;
use Wernersoderstrom\MockingbirdApiClient\Editions\PrintData;
use Wernersoderstrom\MockingbirdApiClient\Editions\StockBalanceData;
use Wernersoderstrom\MockingbirdApiClient\Editions\TextData;
use Wernersoderstrom\MockingbirdApiClient\MockingbirdApiClient;

it('can authenticate and fetch token from the API', function () {
    $client = app(MockingbirdApiClient::class);
    $reflection = new ReflectionClass($client);
    $method = $reflection->getMethod('accessToken');

    $token = $method->invoke($client);

    expect($token)
        ->toBeString()
        ->not->toBeEmpty();
})->group('integration');

it('can fetch edition data correctly', function () {
    $edition = app(EditionService::class)->get('1ca73850-96c2-4ac3-8b98-44d35c9378d1');

    expect($edition->id)->toBe('1ca73850-96c2-4ac3-8b98-44d35c9378d1');
    expect($edition->legacyId)->toBeInt()->toBe(244940);
    expect($edition->legacyWorkId)->toBeInt()->toBe(244939);
    expect($edition->title)->toBe('Murtuneet mielet');
    expect($edition->salesStatus)->toBe('Passive');
    expect($edition->activeWebPeriodStart->format('Y-m-d'))->toBe('2014-08-29');
    expect($edition->activeWebPeriodEnd)->toBeNull();
    expect($edition->gtin)->toBeInt()->toBe(9789510374665);
    expect($edition->bindingCode->id)->toBe('BB');
    expect($edition->bindingCode->name)->toBe('Hardback');
    expect($edition->bindingCode->onixCodelistValue)->toBe('BB');
    expect($edition->brand)->toBe('WSOY');
    expect($edition->costCenter->id)->toBeInt()->toBe(313);
    expect($edition->costCenter->name)->toBe('WSOY - Tietokirjat');
    expect($edition->governingCode)->toBe('Sold out');
    expect($edition->keywords)->toContain('traumat', 'mielenterveys');

    expect($edition->awards)->toBeInstanceOf(DataCollection::class)
        ->and($edition->awards)->toHaveCount(1)
        ->and($edition->awards->first())->toBeInstanceOf(AwardData::class)
        ->and($edition->awards->first()->name)->toBe('Tieto-Finlandia-palkinto');

    expect($edition->contributors)->toBeInstanceOf(DataCollection::class)
        ->and($edition->contributors)->toHaveCount(5);

    $projectManager = $edition->contributors->toCollection()->firstWhere('role.name', 'Project Manager');

    expect($projectManager)->toBeInstanceOf(ContributorData::class)
        ->and($projectManager->firstName)->toBe('Anssi')
        ->and($projectManager->lastName)->toBe('Mäkinen')
        ->and($projectManager->fullName)->toBe('Anssi Mäkinen')
        ->and($projectManager->role)->toBeInstanceOf(ContributorRoleData::class)
        ->and($projectManager->role->name)->toBe('Project Manager')
        ->and($projectManager->role->id)->toBeInt()->toBe(326);

    expect($edition->languages)->toBeInstanceOf(DataCollection::class)
        ->and($edition->languages)->toHaveCount(1)
        ->and($edition->languages->first())->toBeInstanceOf(LanguageData::class)
        ->and($edition->languages->first()->iso639LanguageCode)->toBe('fin')
        ->and($edition->languages->first()->name)->toBe('Finnish');

    expect($edition->mainGroup->name)->toBe('Tietokirjallisuus');
    expect($edition->mainGroup->id)->toBeInt()->toBe(7);
    expect($edition->subGroup->name)->toBe('Historia');
    expect($edition->subGroup->id)->toBeInt()->toBe(4);
    expect($edition->depth)->toBeFloat()->toBe(37.0000);
    expect($edition->height)->toBeFloat()->toBe(218.0000);
    expect($edition->weight)->toBeFloat()->toBe(0.6150);
    expect($edition->width)->toBeFloat()->toBe(140.000);
    expect($edition->originalLanguages)->toBeEmpty();
    expect($edition->pages)->toBeInt()->toBe(475);
    expect($edition->textAndDataMiningProhibited)->toBeFalse();
    expect($edition->publishingDate->format('Y-m-d'))->toBe('2013-08-15');
    expect($edition->publishingHouse)->toBe('WSOY');
    expect($edition->publishingHouseId)->toBe('wsoy');

    expect($edition->season->period)->toBe('Autumn');
    expect($edition->season->year)->toBeInt()->toBe(2013);
    expect($edition->season->name)->toBe('2013/2');

    expect($edition->stockBalance)->toBe(0);
    expect($edition->technicalProductionTypeName)->toBe('BBF Generic');

    expect($edition->vatRate)->toBeFloat()->toBe(0.1350);

    expect($edition->texts)->toBeInstanceOf(DataCollection::class)
        ->and($edition->texts)->toHaveCount(4)
        ->and($edition->texts->first())->toBeInstanceOf(TextData::class)
        ->and($edition->texts->first()->text)->toContain('Aseiden vaiettua moni veteraani heräsi öisiin painajaisiinsa.')
        ->and($edition->texts->first()->typeId)->toBe(1);

    expect($projectManager->prioLevel)->toBe('Internal')
        ->and($projectManager->sortOrder)->toBeInt()->toBe(1)
        ->and($edition->contributors->toCollection()->firstWhere('role.name', 'Author')->prioLevel)->toBe('Primary')
        ->and($edition->contributors->toCollection()->firstWhere('role.name', 'Author')->sortOrder)->toBe(0);

    expect($edition->libraryCode->id)->toBe('92.73');
    expect($edition->libraryCode->prefixId)->toBeNull();

    expect($edition->links)->toBeInstanceOf(DataCollection::class)
        ->and($edition->links)->toHaveCount(2)
        ->and($edition->links->first())->toBeInstanceOf(LinkData::class)
        ->and($edition->links->first()->name)->toBe('Reading sample')
        ->and($edition->links->first()->url)->toStartWith('https://')
        ->and($edition->links->first()->isWebsite)->toBeFalse()
        ->and($edition->links->first()->isBlog)->toBeFalse();

    expect($edition->webKeywords)->toContain('traumat', 'Tieto-Finlandia-palkinto');

    expect($edition->estimatedPages)->toBeNull();
    expect($edition->durationInSeconds)->toBeNull();
    expect($edition->characters)->toBeNull();

    expect($edition->rightsPeriodStart->format('Y-m-d'))->toBe('2010-06-21');
    expect($edition->rightsPeriodEnd)->toBeNull();

})->group('integration');

it('can fetch ebook version and audio file correctly', function () {
    $editionService = app(EditionService::class);

    // ePub 2
    $edition = $editionService->getByGtin(9789510383575);
    expect($edition->print->ebookVersion)->toBe('2.0');
    expect($edition->print->ebookHasAudioFile)->toBeFalse();

    // ePub 3 with audio
    $edition = $editionService->getByGtin(9789510504147);
    expect($edition->print->ebookVersion)->toBe('3.0');
    expect($edition->print->ebookHasAudioFile)->toBeTrue();

    // Printed book
    $edition = $editionService->get('1ca73850-96c2-4ac3-8b98-44d35c9378d1');
    expect($edition->print->ebookVersion)->toBeNull();
    expect($edition->print->ebookHasAudioFile)->toBeFalse();
})->group('integration');

it('can fetch print technical data correctly', function () {
    $print = app(EditionService::class)->getByGtin(9789520405786)->print;

    expect($print)->toBeInstanceOf(PrintData::class);
    expect($print->printNumber)->toBe(1);

    expect($print->interior->toArray())->toBe([
        'paperName' => 'HOLBFSC',
        'paperType' => null,
        'paperWeight' => '70',
        'paperWeightCustomValue' => null,
        'paperBulk' => 'Other',
        'paperBulkCustomValue' => 1.8,
        'printing' => '1+1',
        'colors' => null,
        'trimmedFormatWidth' => 135,
        'trimmedFormatHeight' => 215,
    ]);

    expect($print->case->material)->toBe('GEL-LS-191 black')
        ->and($print->case->foil)->toBe('Kurz Luxor 220 gold')
        ->and($print->case->hasBlindEmbossing)->toBeFalse()
        ->and($print->case->foilPlacement)->toBeNull();

    expect($print->printedCase->paperType)->toBe('Other')
        ->and($print->printedCase->paperName)->toBe('GEL')
        ->and($print->printedCase->paperWeight)->toBe(115);

    expect($print->dustJacket->toArray())->toBe([
        'material' => null,
        'paperType' => 'Other',
        'paperName' => 'ARTG130',
        'paperWeight' => 130,
        'printing' => '5+0',
        'colors' => null,
        'lamination' => 'Matt lamination',
        'foil' => 'Yes',
        'foilPlacement' => null,
        'hasBlindEmbossing' => false,
        'hasDispersionVarnish' => false,
        'hasReliefSpotVarnish' => false,
        'hasUvSpotVarnishGlossy' => false,
        'hasUvSpotVarnishMatt' => false,
    ]);

    expect($print->softCover->paperType)->toBeNull()
        ->and($print->softCover->paperWeight)->toBeNull()
        ->and($print->softCover->hasUvSpotVarnishMatt)->toBeFalse();

    expect($print->endpapers->paperWeight)->toBe(115)
        ->and($print->endpapers->colors)->toBe('4+0')
        ->and($print->endpapers->isSelfEnded)->toBeFalse()
        ->and($print->endpapers->paperType)->toBe('Other')
        ->and($print->endpapers->paperName)->toBe('MUNPC115_15');

    expect($print->imageSheet)->toBeNull();

    expect($print->bookbinding->boardThickness)->toBe('2.0')
        ->and($print->bookbinding->headband)->toBe('black')
        ->and($print->bookbinding->ribbonMarker)->toBeNull()
        ->and($print->bookbinding->spineType)->toBe('Rounded')
        ->and($print->bookbinding->spineWidth)->toBe(21.0)
        ->and($print->bookbinding->comment)->toBe('Kannen mittapiirros Saara S/Sanna U  5.11.18');
})->group('integration');

it('can fetch print image sheet, endpapers and binding correctly', function () {
    $print = app(EditionService::class)->getByGtin(9789510439203)->print;

    expect($print->imageSheet->toArray())->toBe([
        'paperName' => 'G-Print',
        'paperType' => 'Wood-free coated',
        'paperWeight' => 115,
        'printing' => '4+4',
        'pages' => 16,
    ]);

    expect($print->endpapers->paperType)->toBe('Wood-free book paper')
        ->and($print->endpapers->printing)->toBe('0+0');

    expect($print->interior->paperType)->toBe('Wood-containing (text)');
    expect($print->case->foilPlacement)->toBe('Spine');
    expect($print->bookbinding->binding)->toBe('Glued binding');
})->group('integration');

it('can fetch battery correctly', function () {
    $editionService = app(EditionService::class);

    // Product with batteries
    $edition = $editionService->getByGtin(9789520483913);
    expect($edition->battery)->toBeInstanceOf(BatteryData::class)
        ->and($edition->battery->description)->toBe('3 batteries included (AG10 x 3 button cell batteries (1.5V x 3 = 4.5V)')
        ->and($edition->battery->chemistry)->toBe('Zinc-Manganese dioxide')
        ->and($edition->battery->chemistryOnixCodelistValue)->toBe('26')
        ->and($edition->battery->info)->toBe('Batteries supplied')
        ->and($edition->battery->infoOnixCodelistValue)->toBe('03');

    // Empty active web period
    expect($edition->activeWebPeriodStart)->toBeNull();

    // Product without batteries
    $edition = $editionService->get('1ca73850-96c2-4ac3-8b98-44d35c9378d1');
    expect($edition->battery)->toBeNull();
})->group('integration');

it('can fetch marketing series correctly', function () {
    $editionService = app(EditionService::class);

    $edition = $editionService->getByGtin(9789510400432);
    expect($edition->marketingSerie)->toBe('Bon-pokkarit');

    // Empty marketing series is mapped to null
    $edition = $editionService->getByGtin(9789520409432);
    expect($edition->marketingSerie)->toBeNull();
})->group('integration');

it('can fetch pocket book price group correctly', function () {
    $editionService = app(EditionService::class);

    // Pocket book with price group
    $edition = $editionService->getByGtin(9789510499887);
    expect($edition->pocketBookPriceGroup)->toBe('G');

    // Not a pocket book
    $edition = $editionService->getByGtin(9789520444884);
    expect($edition->pocketBookPriceGroup)->toBeNull();
})->group('integration');

it('can fetch target groups correctly', function () {
    $editionService = app(EditionService::class);

    // Work with two target groups
    $edition = $editionService->getByGtin(9789510501474);
    expect($edition->targetGroups)->toBe(['Kirjallisuuden arvostajat', 'Tapalukijat']);

    // Work without communication plan
    $edition = $editionService->get('1ca73850-96c2-4ac3-8b98-44d35c9378d1');
    expect($edition->targetGroups)->toBe([]);
})->group('integration');

it('can fetch first published year correctly', function () {
    $editionService = app(EditionService::class);

    // Translation first published in 1942
    $edition = $editionService->getByGtin(9789510379868);
    expect($edition->firstPublishedYear)->toBe(1942);

    // Work without first published year
    $edition = $editionService->get('1ca73850-96c2-4ac3-8b98-44d35c9378d1');
    expect($edition->firstPublishedYear)->toBeNull();
})->group('integration');

it('can fetch media lengths, rights period and library code correctly', function () {
    // Hardback
    $edition = app(EditionService::class)->get('0e859925-ed9e-4fa8-930e-de5e436858d2');
    expect($edition->pages)->toBe(208);
    expect($edition->estimatedPages)->toBe(200);
    expect($edition->rightsPeriodStart->format('Y-m-d'))->toBe('2022-09-27');
    expect($edition->rightsPeriodEnd->format('Y-m-d'))->toBe('2029-09-27');

    // Audiobook
    $edition = app(EditionService::class)->get('d751a8f4-0516-473b-ad3d-164bbf330606');
    expect($edition->durationInSeconds)->toBe(18702);

    // E-book
    $edition = app(EditionService::class)->get('3752e651-a803-4acc-aa8e-2686e2018089');
    expect($edition->characters)->toBe(282133);

    // Library code with prefix, without rights period
    $edition = app(EditionService::class)->get('c0e789e5-eb5f-4834-9e17-83a30d9bdadc');
    expect($edition->libraryCode->id)->toBe('87.3');
    expect($edition->libraryCode->prefixId)->toBe('L');
    expect($edition->rightsPeriodStart)->toBeNull();
    expect($edition->rightsPeriodEnd)->toBeNull();

    // Library code with prefix only
    $edition = app(EditionService::class)->get('0b344192-7142-4094-aeed-635465443872');
    expect($edition->libraryCode->id)->toBeNull();
    expect($edition->libraryCode->prefixId)->toBe('N');
})->group('integration');

it('can fetch prices correctly', function () {
    $edition = app(EditionService::class)->get('1ca73850-96c2-4ac3-8b98-44d35c9378d1');

    expect($edition->prices)->toBeInstanceOf(DataCollection::class)
        ->and($edition->prices)->toHaveCount(4)
        ->and($edition->prices->first())->toBeInstanceOf(PriceData::class)
        ->and($edition->prices->first()->value)->toBeFloat()->toBe(41.32)
        ->and($edition->prices->first()->currency)->toBe('EUR')
        ->and($edition->prices->first()->type)->toBe('PublisherRetailPrice')
        ->and($edition->prices->first()->onixCodelistValue)->toBe('41');
})->group('integration');

it('can fetch calculated publisher retail prices correctly', function () {
    // Hardback
    $edition = app(EditionService::class)->get('81621fd3-648f-412a-b08f-ab325c3bdf3e');
    $price = $edition->calculatedPublisherRetailPrice();

    expect($price)->not->toBeNull();
    expect($price->type)->toBe('CalculatedPublisherRetailPrice');
    expect($price->currency)->toBe('EUR');
    expect($price->onixCodelistValue)->toBeNull();
    expect($price->value)->toBeFloat()->toBe(22.9);

    // Pocket book
    $edition = app(EditionService::class)->get('e56c79de-ebbd-4f71-a0f1-d92304b797f2');
    expect($edition->calculatedPublisherRetailPrice()->value)->toBeFloat()->toBe(10.4);

    // E-book
    $edition = app(EditionService::class)->get('d8a1c1ae-dfe5-476f-88e4-7a3a157dc7d0');
    expect($edition->calculatedPublisherRetailPrice()->value)->toBeFloat()->toBe(7.6);

    // Product without any price
    $edition = app(EditionService::class)->get('4f9414aa-af6a-4c2e-b655-ae6ea32c007f');
    expect($edition->calculatedPublisherRetailPrice()->value)->toBeFloat()->toBe(0.0);

    // CD
    $edition = app(EditionService::class)->get('132692a2-f2bd-43bd-b3cd-61cc6be77485');
    expect($edition->calculatedPublisherRetailPrice()->value)->toBeFloat()->toBe(19.9);
})->group('integration');

it('can handle missing season period correctly', function () {
    $edition = app(EditionService::class)->get('a4451011-aa86-471d-8964-31fc175ff1ee');

    expect($edition->id)->toBe('a4451011-aa86-471d-8964-31fc175ff1ee');
    expect($edition->season->period)->toBeNull();
    expect($edition->season->year)->toBeInt()->toBe(2024);
})->group('integration');

it('can generate internal title correctly', function (string $editionId, string $expectedInternalTitle) {
    $edition = app(EditionService::class)->get($editionId);
    expect($edition->internalTitle)->toBe($expectedInternalTitle);
})->with('internal titles')->group('integration');

it('can generate internal title for ebooks with audio correctly', function (string $editionId, string $expectedInternalTitle) {
    $edition = app(EditionService::class)->get($editionId);
    expect($edition->internalTitle)->toBe($expectedInternalTitle);
})->with('internal titles for ebooks with audio')
    ->group('integration');

it('can update stock balances correctly', function () {
    Http::fake([
        '*/v1/Edition/stock' => Http::response(),
    ]);

    app(EditionService::class)->updateStockBalances([
        new StockBalanceData(gtin: 9789510368633, balance: 5),
        new StockBalanceData(gtin: 9789524161558, balance: 7),
    ]);

    Http::assertSent(fn (Request $request) => $request->method() === 'PUT'
        && str_ends_with($request->url(), 'v1/Edition/stock')
        && $request->data() === [
            ['ean' => '9789510368633', 'balance' => 5],
            ['ean' => '9789524161558', 'balance' => 7],
        ]
    );
})->group('integration');

it('can fetch edition with gtin correctly', function () {
    $editionService = app(EditionService::class);

    $editionWithId = $editionService->get('1ca73850-96c2-4ac3-8b98-44d35c9378d1');
    $editionWithGtin = $editionService->getByGtin(9789510374665);

    // The output should be identical
    expect($editionWithGtin->id)->toBe('1ca73850-96c2-4ac3-8b98-44d35c9378d1');
    expect($editionWithGtin->gtin)->toBeInt()->toBe(9789510374665);
    expect($editionWithId->toArray())->toEqual($editionWithGtin->toArray());

})->group('integration');

it('can fetch subtitle correctly', function () {
    $editionService = app(EditionService::class);
    $edition = $editionService->get('ffeea60f-3cdc-479c-8486-620b60695311');
    expect($edition->subtitle)->toBe('Historiaa ja reseptiikkaa');
})->group('integration');

it('can fetch original title correctly', function () {
    $edition = app(EditionService::class)->get('02906b41-c217-4e68-98a0-fa5212ea47b2');
    expect($edition->originalTitle)->toBe('Århundradets kärlekssaga');
})->group('integration');

it('can fetch series correctly', function () {
    $edition = app(EditionService::class)->get('1ca73850-96c2-4ac3-8b98-44d35c9378d1');
    expect($edition->serie)->toBeNull();

    $edition = app(EditionService::class)->get('e207df26-18f7-463b-b0d3-c661fd67eda3');
    expect($edition->serie)->toBe('Mielensäpahoittaja');

})->group('integration');

it('can fetch book types correctly', function () {
    $edition = app(EditionService::class)->get('84113283-4fc8-4f77-9c3f-0f1e71710575');
    expect($edition->bookTypes)->toContain('Booktok', 'Tiktok', 'spicy');
})->group('integration');

it('can get main editions cost center correctly', function () {
    $edition = app(EditionService::class)->get('d8a1c1ae-dfe5-476f-88e4-7a3a157dc7d0');
    expect($edition->mainEditionCostCenter()->id)->toBe(301);
})->group('integration');

it('can get main editions gtin correctly', function () {
    $edition = app(EditionService::class)->get('81621fd3-648f-412a-b08f-ab325c3bdf3e');
    expect($edition->mainEditionGtin())->toBe(9789510366264);

    // ePub version of the same book
    $edition = app(EditionService::class)->get('d8a1c1ae-dfe5-476f-88e4-7a3a157dc7d0');
    expect($edition->mainEditionGtin())->toBe(9789510366264);
})->group('integration');

it('can check if edition is main edition correctly', function () {
    $edition = app(EditionService::class)->get('132692a2-f2bd-43bd-b3cd-61cc6be77485');
    expect($edition->isMainEdition)->toBeTrue();

    // Product that is not main edition
    $edition = app(EditionService::class)->get('26aef4ea-8ae0-4ec7-b2e8-d62f6f82e570');
    expect($edition->isMainEdition)->toBeFalse();
})->group('integration');

it('can check if edition is web edition correctly', function () {
    $edition = app(EditionService::class)->get('e207df26-18f7-463b-b0d3-c661fd67eda3');
    expect($edition->isWebEdition)->toBeTrue();

    // Product that is not web edition
    $edition = app(EditionService::class)->get('416fb675-0cae-466b-ac63-7da5f014eb32');
    expect($edition->isWebEdition)->toBeFalse();
})->group('integration');

it('can get country of manufacture correctly', function () {
    // Edge cases without a printer address are covered offline in CountryOfManufactureTest
    $service = app(EditionService::class);

    // Printed in Slovakia, with "Yhteispainatus" as a second printer
    $edition = $service->get('a44aa24b-4157-45f7-a34d-8cecee8feb49');
    expect($service->countryOfManufacture($edition))->toBe('SK');

    $edition = $service->get('6b0a6e57-8ad1-4e0b-bfde-6b7817e08044');
    expect($service->countryOfManufacture($edition))->toBe('CN');
})->group('integration');

it('can get disposition code correctly', function () {
    $edition = app(EditionService::class)->get('81621fd3-648f-412a-b08f-ab325c3bdf3e');
    expect($edition->dispositionCode)->toBe('d');

    // Contact without address information
    $edition = app(EditionService::class)->get('d8a1c1ae-dfe5-476f-88e4-7a3a157dc7d0');
    expect($edition->dispositionCode)->toBe('y');
})->group('integration');

it('can get is translated boolean correctly', function () {
    // Product that is not translated
    $edition = app(EditionService::class)->get('823a10a6-06c7-4aec-9569-b8fa9ce9fc74');
    expect($edition->isTranslated)->toBeFalse();

    // Product that has translator
    $edition = app(EditionService::class)->get('8f242f53-38f4-4231-8e5f-8770ba7cfebe');
    expect($edition->isTranslated)->toBeTrue();

    // Product that has main group "Käännetty L&N" but has no translator
    $edition = app(EditionService::class)->get('bbea8be0-0ed3-4710-a185-4ada1d7d8d94');
    expect($edition->isTranslated)->toBeFalse();

})->group('integration');

it('can handle deleted season data correctly', function () {
    // Product that is not translated
    $edition = app(EditionService::class)->get('f0f99341-af78-465a-9641-11e35d7ec1be');

    expect($edition->season->period)->toBeNull();
    expect($edition->season->year)->toBeNull();

})->group('integration');

it('can handle missing contributor last name correctly', function () {
    // Product that is not translated
    $edition = app(EditionService::class)->get('f0f99341-af78-465a-9641-11e35d7ec1be');

    $contributors = $edition->contributors->toCollection()->where('firstName', 'Keski-Suomen Sivu Oy');

    expect($contributors)->toBeInstanceOf(Collection::class)
        ->and($contributors)->toHaveCount(2)
        ->and($contributors->first()->fullName)->toBe('Keski-Suomen Sivu Oy');

})->group('integration');

it('can handle zero measurement values correctly', function () {
    // Product that is not translated
    $edition = app(EditionService::class)->getByGtin(9789510382233);

    expect($edition->width)->toBeNull();
})->group('integration');

it('can return imprints correctly', function () {
    // Normal WSOY product
    $edition = app(EditionService::class)->getByGtin(9789510366264);
    expect($edition->imprint)->toBeNull();

    // Bazar product without brand
    $edition = app(EditionService::class)->getByGtin(9789522799531);
    expect($edition->imprint)->toBeNull();

    // Readme product with brand "Kids.fi"
    $edition = app(EditionService::class)->getByGtin(9789522563828);
    expect($edition->imprint)->toBe('Kids.fi');

    // Docendo product with brand "CrimeTime"
    $edition = app(EditionService::class)->getByGtin(9789528504627);
    expect($edition->imprint)->toBe('CrimeTime');
})->group('integration');

it('can map contributor roles to Onix codelist values correctly', function () {
    $edition = app(EditionService::class)->getByGtin(9789528504627);

    // Role that does not have an Onix codelist value should return null
    expect($edition->contributors->where('role.name', 'Digital producer')->first()->role->onixCodelistValue)->toBeNull();

    // Author
    expect($edition->contributors->where('role.name', 'Author')->first()->role->onixCodelistValue)->toBe('A01');
})->group('integration');

it('finds an edition by gtin', function () {
    $edition = app(EditionService::class)->findByGtin(9789510374665);

    expect($edition->id)->toBe('1ca73850-96c2-4ac3-8b98-44d35c9378d1');
})->group('integration');

it('returns null for gtins that do not exist', function (int $gtin) {
    expect(app(EditionService::class)->findByGtin($gtin))->toBeNull();
})->with([
    'unknown gtin' => 9789525557213,
    'invalid check digit' => 9789510111111,
])->group('integration');

it('can fetch a contributor contact', function () {
    $author = app(EditionService::class)->getByGtin(9789510374665)->contributors->toCollection()->firstWhere('role.name', 'Author');

    $contact = app(ContactService::class)->get($author->contactIdLegacy);

    expect($contact->legacyId)->toBe($author->contactIdLegacy)
        ->and($contact->isCompany())->toBeFalse();
})->group('integration');

it('can fetch the backlist season correctly', function () {
    $editionService = app(EditionService::class);

    expect($editionService->getByGtin(9789513173241)->backlistSeason->name)->toBe('2016/2');
    expect($editionService->get('1ca73850-96c2-4ac3-8b98-44d35c9378d1')->backlistSeason)->toBeNull();
})->group('integration');

it('can fetch bibliographic characters correctly', function () {
    $editionService = app(EditionService::class);

    expect($editionService->getByGtin(9789523626089)->bibliographicCharacters)->toBe('Jali Wahlsten');
    expect($editionService->get('1ca73850-96c2-4ac3-8b98-44d35c9378d1')->bibliographicCharacters)->toBeNull();
})->group('integration');

it('can fetch countries correctly', function () {
    $editionService = app(EditionService::class);

    $edition = $editionService->getByGtin(9789520496364);
    expect($edition->countriesIncluded->toArray())->toBe([['iso3166CountryCode' => 'FI', 'name' => 'Finland']])
        ->and($edition->countriesExcluded)->toHaveCount(0);

    expect($editionService->get('1ca73850-96c2-4ac3-8b98-44d35c9378d1')->countriesIncluded)->toHaveCount(0);
})->group('integration');

it('can fetch the effort type correctly', function () {
    $editionService = app(EditionService::class);

    expect($editionService->getByGtin(9789510436134)->effortType)->toBe('Star');
    expect($editionService->getByGtin(9789510430248)->effortType)->toBe('Basic');
    expect($editionService->get('1ca73850-96c2-4ac3-8b98-44d35c9378d1')->effortType)->toBeNull();
})->group('integration');

it('can fetch estimated measurements correctly', function () {
    $editionService = app(EditionService::class);

    // Upcoming book: the real measurements are 0, the estimates are set but may still change
    $edition = $editionService->getByGtin(9789528513711);
    expect($edition->width)->toBeNull()
        ->and($edition->estimatedWidth)->toBeGreaterThan(0)
        ->and($edition->estimatedHeight)->toBeGreaterThan(0)
        ->and($edition->estimatedDepth)->toBeGreaterThan(0)
        ->and($edition->estimatedWeight)->toBeGreaterThan(0);

    expect($editionService->get('1ca73850-96c2-4ac3-8b98-44d35c9378d1')->estimatedWidth)->toBeNull();
})->group('integration');

it('can fetch the first selling day correctly', function () {
    $editionService = app(EditionService::class);

    expect($editionService->getByGtin(9789513188801)->firstSellingDay->format('Y-m-d'))->toBe('2016-04-15');
    expect($editionService->get('1ca73850-96c2-4ac3-8b98-44d35c9378d1')->firstSellingDay)->toBeNull();
})->group('integration');

it('can fetch distribution rules correctly', function () {
    $editionService = app(EditionService::class);

    // Ebook
    $rules = $editionService->distributionRules('30ecfcf4-c7d3-4dbe-841f-400f9fde1225');
    $bookBeat = $rules->firstWhere('salesChannel.name', 'BookBeat');

    expect($bookBeat)->toBeInstanceOf(DistributionRuleData::class)
        ->and($bookBeat->salesChannel->onixSalesOutletId)->toBe('BOO')
        ->and($bookBeat->salesType->name)->toBe('Subscription')
        ->and($bookBeat->hasRights)->toBeTrue();

    // Printed book
    expect($editionService->distributionRules('1ca73850-96c2-4ac3-8b98-44d35c9378d1'))->toBeEmpty();
})->group('integration');
