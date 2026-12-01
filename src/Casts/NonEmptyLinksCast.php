<?php

namespace Wernersoderstrom\MockingbirdApiClient\Casts;

use Spatie\LaravelData\Casts\Cast;
use Spatie\LaravelData\Data;
use Spatie\LaravelData\DataCollection;
use Spatie\LaravelData\Support\Creation\CreationContext;
use Spatie\LaravelData\Support\DataProperty;
use Wernersoderstrom\MockingbirdApiClient\Editions\LinkData;

final class NonEmptyLinksCast implements Cast
{
    /**
     * @param  array<string, mixed>  $properties
     * @param  CreationContext<Data>  $context
     * @return DataCollection<int, LinkData>
     */
    public function cast(
        DataProperty $property,
        mixed $value,
        array $properties,
        CreationContext $context,
    ): DataCollection {
        $links = collect(is_array($value) ? $value : [])
            ->filter(
                fn (mixed $item): bool => is_array($item)
                    && is_string($item['url'] ?? null)
                    && filled(trim($item['url']))
            )
            ->map(
                fn (array $item): LinkData => LinkData::from($item)
            )
            ->values()
            ->all();

        return new DataCollection(
            LinkData::class,
            $links,
        );
    }
}
