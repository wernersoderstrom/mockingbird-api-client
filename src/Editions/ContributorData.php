<?php

namespace Wernersoderstrom\MockingbirdApiClient\Editions;

use Spatie\LaravelData\Attributes\Computed;
use Spatie\LaravelData\Attributes\MapInputName;
use Spatie\LaravelData\Data;

class ContributorData extends Data
{
    /** First and last name joined with a space */
    #[Computed]
    public string $fullName;

    /**
     * @param  string|null  $prioLevel  `Primary`, `Secondary` or `Internal`
     * @param  int|null  $sortOrder  Position of the contributor in the edition, starting from 0
     */
    public function __construct(
        public int $contactIdLegacy,
        public string $contactId,
        public string $firstName,
        public ?string $lastName,
        public ContributorRoleData $role,

        #[MapInputName('prioLevel.name')]
        public ?string $prioLevel = null,

        public ?int $sortOrder = null,
    ) {
        $this->fullName = trim($this->firstName.' '.($this->lastName ?? ''));
    }
}
