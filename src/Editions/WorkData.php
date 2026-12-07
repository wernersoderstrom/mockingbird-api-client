<?php

namespace Wernersoderstrom\MockingbirdApiClient\Editions;

use Spatie\LaravelData\Attributes\MapInputName;
use Spatie\LaravelData\Attributes\WithCast;
use Spatie\LaravelData\Data;
use Wernersoderstrom\MockingbirdApiClient\Casts\NullableIntegerCast;

class WorkData extends Data
{
    /**
     * @param  array<int, array{name: string}|string>  $targetGroups  Target group names, normalized to strings
     * @param  int|null  $firstPublishedYear  Year the work was first published, e.g. the original of a translation
     */
    public function __construct(
        public ?string $mainEditionProductId,
        public ?string $webEditionProductId,
        #[MapInputName('mainEditionIsbn')]
        public ?int $mainEditionGtin,
        public ?CostCenterData $costCenter,
        #[MapInputName('communicationPlan.targetGroups')]
        public array $targetGroups = [],
        #[WithCast(NullableIntegerCast::class)]
        public ?int $firstPublishedYear = null,
    ) {
        $this->targetGroups = array_values(array_map(
            fn (array|string $targetGroup) => is_array($targetGroup) ? $targetGroup['name'] : $targetGroup,
            $this->targetGroups
        ));
    }
}
