<?php

use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;
use Wernersoderstrom\MockingbirdApiClient\Editions\EditionService;

beforeEach(function () {
    config()->set('mockingbird-api-client.base_url', 'https://external-api.test');
    config()->set('mockingbird-api-client.oauth_url', 'https://auth.test/core/token');
    config()->set('mockingbird-api-client.client_id', 'client');
    config()->set('mockingbird-api-client.client_secret', 'secret');
    config()->set('mockingbird-api-client.username', 'user');
    config()->set('mockingbird-api-client.password', 'password');
    config()->set('mockingbird-api-client.scope', 'opus');

    Cache::flush();
});

/**
 * Printer contributor in the shape the API returns it.
 *
 * @return array<string, mixed>
 */
function printerContributor(int $contactIdLegacy, string $name): array
{
    return [
        'contactIdLegacy' => $contactIdLegacy,
        'contactId' => '00000000-0000-0000-0000-000000000000',
        'firstName' => $name,
        'prioLevel' => ['name' => 'Internal'],
        'role' => ['name' => 'Printer', 'id' => '336'],
        'sortOrder' => 999,
    ];
}

/**
 * @param  list<array<string, mixed>>  $addresses
 */
function fakeContact(array $addresses): void
{
    Http::fake([
        'auth.test/*' => Http::response(['access_token' => 'token', 'expires_in' => 3600]),
        'external-api.test/v1/Contact/*' => Http::response(['contactIdLegacy' => 59694, 'addresses' => $addresses]),
    ]);
}

it('returns the country of the printer address', function () {
    fakeContact([
        ['address1' => 'Teollisuustie 4', 'zip' => '06100', 'city' => 'Porvoo', 'country' => 'Finland', 'addressType' => 'Visitation'],
    ]);

    $edition = editionFromFixture();

    expect(app(EditionService::class)->countryOfManufacture($edition))->toBe('FI');
    Http::assertSent(fn ($request) => $request->url() === 'https://external-api.test/v1/Contact/59694');
});

it('returns null when the printer has no address', function () {
    fakeContact([]);

    expect(app(EditionService::class)->countryOfManufacture(editionFromFixture()))->toBeNull();
});

it('uses the other printer when "Yhteispainatus" is also a printer', function () {
    fakeContact([
        ['address1' => 'Partizánska cesta 59', 'zip' => '974 01', 'city' => 'Banská Bystrica', 'country' => 'Slovakia', 'addressType' => 'Visitation'],
    ]);

    $edition = editionFromFixture([
        'contributors' => [
            printerContributor(59744, 'Yhteispainatus'),
            printerContributor(62489, 'TBB / Slovakia'),
        ],
    ]);

    expect(app(EditionService::class)->countryOfManufacture($edition))->toBe('SK');
    Http::assertSent(fn ($request) => $request->url() === 'https://external-api.test/v1/Contact/62489');
    Http::assertNotSent(fn ($request) => $request->url() === 'https://external-api.test/v1/Contact/59744');
});

it('returns null without fetching a contact when there is no printer to look up', function (array $overrides) {
    Http::fake();

    expect(app(EditionService::class)->countryOfManufacture(editionFromFixture($overrides)))->toBeNull();
    Http::assertNothingSent();
})->with([
    'only "Yhteispainatus" as the printer' => [['contributors' => [printerContributor(59744, 'Yhteispainatus')]]],
    'digital product' => [['isDigital' => true]],
]);
