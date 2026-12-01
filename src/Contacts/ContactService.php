<?php

namespace Wernersoderstrom\MockingbirdApiClient\Contacts;

use Wernersoderstrom\MockingbirdApiClient\MockingbirdApiClient;

class ContactService
{
    public function __construct(
        protected MockingbirdApiClient $client,
    ) {}

    /**
     * Get the contact by its legacy ID, e.g. `ContributorData::$contactIdLegacy`
     */
    public function get(int $legacyId): ContactData
    {
        return ContactData::from(
            $this->client->get("v1/Contact/{$legacyId}")
        );
    }
}
