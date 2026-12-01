<?php

namespace Wernersoderstrom\MockingbirdApiClient\Contacts;

use Spatie\LaravelData\Attributes\MapInputName;
use Spatie\LaravelData\Data;

class ContactData extends Data
{
    /**
     * @param  string  $id  Mockingbird contact ID
     * @param  int  $legacyId  Legacy contact ID, the same as `ContributorData::$contactIdLegacy`
     * @param  string  $type  `Person` or `Company`
     */
    public function __construct(
        #[MapInputName('contactId')]
        public string $id,

        #[MapInputName('contactIdLegacy')]
        public int $legacyId,

        #[MapInputName('contactType')]
        public string $type,

        public ?string $firstName,
        public ?string $lastName,
    ) {}

    /**
     * The contact is a company instead of a person
     */
    public function isCompany(): bool
    {
        return $this->type === 'Company';
    }
}
