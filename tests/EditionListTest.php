<?php

use Illuminate\Http\Client\Request;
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

function editionListItem(int $legacyId, ?string $ean): array
{
    return array_filter([
        'productId' => "product-{$legacyId}",
        'editionIdLegacy' => $legacyId,
        'ean' => $ean,
        'title' => "Title {$legacyId}",
        'publishingHouse' => ['id' => 'wsoy', 'name' => 'WSOY'],
    ], fn (mixed $value) => $value !== null);
}

it('lists all editions page by page', function () {
    Http::fake([
        'auth.test/*' => Http::response(['access_token' => 'token', 'expires_in' => 3600]),
        'external-api.test/v1/Edition?limit=2&page=1' => Http::response(['total' => 3, 'items' => [editionListItem(1, '9789510374665'), editionListItem(2, null)]]),
        'external-api.test/v1/Edition?limit=2&page=2' => Http::response(['total' => 3, 'items' => [editionListItem(3, '9789510382233')]]),
    ]);

    $editions = app(EditionService::class)->all(perPage: 2)->collect();

    expect($editions->pluck('legacyId')->all())->toBe([1, 2, 3])
        ->and($editions->pluck('gtin')->all())->toBe([9789510374665, null, 9789510382233])
        ->and($editions->first()->title)->toBe('Title 1')
        ->and($editions->first()->publishingHouse)->toBe('WSOY');

    Http::assertSentCount(3);
});

it('stops when a page is empty', function () {
    Http::fake([
        'auth.test/*' => Http::response(['access_token' => 'token', 'expires_in' => 3600]),
        'external-api.test/v1/Edition?limit=2&page=1' => Http::response(['total' => 10, 'items' => []]),
    ]);

    expect(app(EditionService::class)->all(perPage: 2)->collect())->toBeEmpty();

    Http::assertSent(fn (Request $request) => str_contains($request->url(), 'page=1'));
    Http::assertSentCount(2);
});
