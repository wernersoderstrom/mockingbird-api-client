<?php

use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;
use Wernersoderstrom\MockingbirdApiClient\Editions\DistributionRuleData;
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

function fakeDistributionRules(string $body): void
{
    Http::preventStrayRequests();
    Http::fake([
        'auth.test/*' => Http::response(['access_token' => 'token', 'expires_in' => 3600]),
        'external-api.test/v1/Edition/product-1/DistributionRules' => Http::response($body, 200, ['Content-Type' => 'application/json']),
    ]);
}

it('returns the distribution rules of the edition', function () {
    fakeDistributionRules((string) file_get_contents(__DIR__.'/Fixtures/distribution-rules.json'));

    $rules = app(EditionService::class)->distributionRules('product-1');

    expect($rules)->toHaveCount(2)->each->toBeInstanceOf(DistributionRuleData::class);
    expect($rules[0]->toArray())->toBe([
        'salesChannel' => ['name' => 'BookBeat', 'onixSalesOutletId' => 'BOO'],
        'salesType' => ['id' => '3', 'name' => 'Subscription'],
        'hasDistribution' => true,
        'hasRights' => true,
        'isBlocked' => false,
    ]);

    // Sales channel without an ONIX sales outlet id
    expect($rules[1]->salesChannel->name)->toBe('Spotify Free');
    expect($rules[1]->salesChannel->onixSalesOutletId)->toBeNull();
    expect($rules[1]->hasDistribution)->toBeFalse();
});

it('returns an empty collection when the edition has no distribution rules', function () {
    fakeDistributionRules('[]');

    expect(app(EditionService::class)->distributionRules('product-1'))->toBeEmpty();
});
