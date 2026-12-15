<?php

it('maps the active web period', function () {
    $edition = editionFromFixture([
        'activeWebPeriod' => ['start' => '2014-08-15T00:00:00', 'end' => '2030-12-31T00:00:00'],
    ]);

    expect($edition->activeWebPeriodStart->format('Y-m-d'))->toBe('2014-08-15');
    expect($edition->activeWebPeriodEnd->format('Y-m-d'))->toBe('2030-12-31');
});

it('maps an open-ended active web period', function () {
    $edition = editionFromFixture();

    expect($edition->activeWebPeriodStart->format('Y-m-d'))->toBe('2014-08-29');
    expect($edition->activeWebPeriodEnd)->toBeNull();
});

it('maps an empty or missing active web period to null', function (?array $activeWebPeriod) {
    $edition = editionFromFixture(['activeWebPeriod' => $activeWebPeriod]);

    expect($edition->activeWebPeriodStart)->toBeNull();
    expect($edition->activeWebPeriodEnd)->toBeNull();
})->with([
    'empty period' => [[]],
    'no period' => [null],
]);

it('maps the text type of non-empty texts', function () {
    $edition = editionFromFixture();

    expect($edition->texts->toCollection()->pluck('typeId')->all())->toBe([1, 8, 2, 19]);
});

it('removes links without a url', function () {
    $edition = editionFromFixture([
        'links' => [
            ['name' => 'Issuu reading sample', 'isWebsite' => false, 'isBlog' => false],
            ['name' => 'Facebook', 'url' => '', 'isWebsite' => false, 'isBlog' => false],
            ['name' => 'Reading sample', 'url' => 'https://example.com/sample.pdf', 'isWebsite' => false, 'isBlog' => false],
        ],
    ]);

    expect($edition->links)->toHaveCount(1)
        ->and($edition->links->first()->name)->toBe('Reading sample');
});

it('maps the first published year of the work', function (mixed $firstPublishedYear, ?int $expected) {
    $work = json_decode((string) file_get_contents(__DIR__.'/Fixtures/work.json'), true);

    $edition = editionFromFixture([
        'work' => [...$work, 'firstPublishedYear' => $firstPublishedYear],
    ]);

    expect($edition->firstPublishedYear)->toBe($expected);
})->with([
    'integer' => [1942, 1942],
    'numeric string' => ['1942', 1942],
    'null' => [null, null],
    'empty string' => ['', null],
    'blank string' => ['  ', null],
    'non-numeric string' => ['n.d.', null],
]);

it('keeps the decimals of the spine width', function () {
    $print = json_decode((string) file_get_contents(__DIR__.'/Fixtures/print.json'), true);

    $edition = editionFromFixture([
        'print' => [...$print, 'bookbinding' => ['spineWidth' => 12.88]],
    ]);

    expect($edition->print->bookbinding->spineWidth)->toBe(12.88);
});

it('maps the publishing house id', function () {
    expect(editionFromFixture()->publishingHouseId)->toBe('wsoy');
});

it('maps the custom paper name of the endpapers', function () {
    $print = json_decode((string) file_get_contents(__DIR__.'/Fixtures/print.json'), true);

    $edition = editionFromFixture([
        'print' => [...$print, 'endpapers' => [
            'colors' => '4+0',
            'isSelfEnded' => false,
            'paper' => ['customName' => 'MUNPC115_15', 'name' => 'Other'],
            'weight' => '115',
        ]],
    ]);

    expect($edition->print->endpapers->paperType)->toBe('Other')
        ->and($edition->print->endpapers->paperName)->toBe('MUNPC115_15');
});

it('maps the paper weight of the print parts', function (mixed $weight, ?int $expected) {
    $print = json_decode((string) file_get_contents(__DIR__.'/Fixtures/print.json'), true);

    $edition = editionFromFixture([
        'print' => [
            ...$print,
            'covers' => ['dustJacket' => ['paperWeight' => $weight]],
            'endpapers' => ['weight' => $weight],
            'imageSheet' => ['weight' => $weight],
        ],
    ]);

    expect($edition->print->dustJacket->paperWeight)->toBe($expected)
        ->and($edition->print->endpapers->paperWeight)->toBe($expected)
        ->and($edition->print->imageSheet->paperWeight)->toBe($expected);
})->with([
    'numeric string' => ['115', 115],
    'zero' => ['0', null],
    'empty string' => ['', null],
    'material code' => ['Geltex-LS-111', null],
]);

it('maps the battery info', function () {
    $edition = editionFromFixture([
        'battery' => [
            'description' => '3 batteries included',
            'info' => ['name' => 'Batteries supplied', 'onixCode' => '03'],
            'type' => ['name' => 'Zinc-Manganese dioxide', 'onixCode' => '26'],
        ],
    ]);

    expect($edition->battery->info)->toBe('Batteries supplied')
        ->and($edition->battery->infoOnixCodelistValue)->toBe('03');
});

it('maps the sales status', function () {
    expect(editionFromFixture()->salesStatus)->toBe('Passive');
});

it('maps a missing sales status to null', function () {
    expect(editionFromFixture(['salesStatus' => null])->salesStatus)->toBeNull();
});

it('maps the backlist season', function () {
    $edition = editionFromFixture(['backlistSeason' => ['period' => 'Autumn', 'year' => '2016']]);

    expect($edition->backlistSeason->year)->toBe(2016)
        ->and($edition->backlistSeason->period)->toBe('Autumn')
        ->and($edition->backlistSeason->name)->toBe('2016/2');

    expect(editionFromFixture()->backlistSeason)->toBeNull();
});

it('maps the bibliographic characters', function (?string $characters, ?string $expected) {
    expect(editionFromFixture(['bibliographicCharacters' => $characters])->bibliographicCharacters)->toBe($expected);
})->with([
    'set' => ['Jali Wahlsten', 'Jali Wahlsten'],
    'empty' => ['', null],
    'null' => [null, null],
]);

it('maps the included and excluded countries', function () {
    $edition = editionFromFixture([
        'countries' => [
            'included' => [['code' => 'FI', 'name' => 'Finland'], ['code' => 'SE', 'name' => 'Sweden']],
            'excluded' => [['code' => 'NO', 'name' => 'Norway']],
        ],
    ]);

    expect($edition->countriesIncluded->toCollection()->pluck('iso3166CountryCode')->all())->toBe(['FI', 'SE'])
        ->and($edition->countriesExcluded->first()->name)->toBe('Norway');
});

it('maps missing countries to empty collections', function (array $overrides) {
    $edition = editionFromFixture($overrides);

    expect($edition->countriesIncluded)->toHaveCount(0)
        ->and($edition->countriesExcluded)->toHaveCount(0);
})->with([
    'no countries' => [[]],
    'null' => [['countries' => null]],
    'only included' => [['countries' => ['excluded' => []]]],
]);

it('maps the effort type', function () {
    expect(editionFromFixture(['effortType' => ['name' => 'Star']])->effortType)->toBe('Star')
        ->and(editionFromFixture()->effortType)->toBeNull();
});

it('maps the estimated measurements', function () {
    $edition = editionFromFixture([
        'measurementsEstimated' => ['width' => 144, 'height' => 221, 'depth' => 28, 'weight' => 0.478],
    ]);

    expect($edition->estimatedWidth)->toBe(144.0)
        ->and($edition->estimatedHeight)->toBe(221.0)
        ->and($edition->estimatedDepth)->toBe(28.0)
        ->and($edition->estimatedWeight)->toBe(0.478);
});

it('maps zero or missing estimated measurements to null', function (array $overrides) {
    $edition = editionFromFixture($overrides);

    expect($edition->estimatedWidth)->toBeNull()
        ->and($edition->estimatedHeight)->toBeNull()
        ->and($edition->estimatedDepth)->toBeNull()
        ->and($edition->estimatedWeight)->toBeNull();
})->with([
    'missing' => [[]],
    'zero' => [['measurementsEstimated' => ['width' => 0, 'height' => 0, 'depth' => 0, 'weight' => 0]]],
]);

it('maps the first selling day', function () {
    expect(editionFromFixture(['firstSellingDay' => '2016-04-15T00:00:00'])->firstSellingDay->format('Y-m-d'))->toBe('2016-04-15')
        ->and(editionFromFixture()->firstSellingDay)->toBeNull();
});
