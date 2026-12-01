<?php

use Illuminate\Http\Client\RequestException;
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

it('returns null when the api does not know the gtin', function (int $status, array $body) {
    Http::fake([
        'auth.test/*' => Http::response(['access_token' => 'token', 'expires_in' => 3600]),
        'external-api.test/v1/EditionByIsbn/*' => Http::response($body, $status),
    ]);

    expect(app(EditionService::class)->findByGtin(9789510111111))->toBeNull();
})->with([
    'not found' => [404, ['status' => 404, 'title' => 'Item not found', 'detail' => 'editionIdentifiers By Ean with id: editionIdentifiers By Ean not found']],
    'lookup failed' => [400, ['status' => 400, 'title' => 'Bad request', 'detail' => 'editionIdentifiers By Ean']],
]);

it('throws on other errors', function (int $status, array $body) {
    Http::fake([
        'auth.test/*' => Http::response(['access_token' => 'token', 'expires_in' => 3600]),
        'external-api.test/v1/EditionByIsbn/*' => Http::response($body, $status),
    ]);

    app(EditionService::class)->findByGtin(9789510374665);
})->with([
    'other bad request' => [400, ['status' => 400, 'title' => 'Bad request', 'detail' => 'Something else']],
    'server error' => [500, ['status' => 500, 'title' => 'Internal server error']],
])->throws(RequestException::class);
