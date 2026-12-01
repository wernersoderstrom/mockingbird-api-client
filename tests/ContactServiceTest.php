<?php

use Illuminate\Http\Client\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;
use Wernersoderstrom\MockingbirdApiClient\Contacts\ContactService;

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

it('gets a contact by its legacy id', function (string $type, bool $isCompany) {
    Http::fake([
        'auth.test/*' => Http::response(['access_token' => 'token', 'expires_in' => 3600]),
        'external-api.test/v1/Contact/59694' => Http::response([
            'contactId' => 'ea28f302-44d7-ef11-88f8-000d3a2b697f',
            'contactIdLegacy' => 59694,
            'contactType' => $type,
            'firstName' => 'Bookwell Oy',
        ]),
    ]);

    $contact = app(ContactService::class)->get(59694);

    expect($contact->id)->toBe('ea28f302-44d7-ef11-88f8-000d3a2b697f')
        ->and($contact->legacyId)->toBe(59694)
        ->and($contact->type)->toBe($type)
        ->and($contact->firstName)->toBe('Bookwell Oy')
        ->and($contact->lastName)->toBeNull()
        ->and($contact->isCompany())->toBe($isCompany);

    Http::assertSent(fn (Request $request) => $request->url() === 'https://external-api.test/v1/Contact/59694');
})->with([
    'company' => ['Company', true],
    'person' => ['Person', false],
]);
