<?php

namespace Wernersoderstrom\MockingbirdApiClient\Casts;

use Spatie\LaravelData\Casts\Cast;
use Spatie\LaravelData\Data;
use Spatie\LaravelData\Support\Creation\CreationContext;
use Spatie\LaravelData\Support\DataProperty;

/**
 * Integers the API may send as strings, e.g. `"1942"`. Blank and non-integer values become `null`.
 */
final class NullableIntegerCast implements Cast
{
    /**
     * @param  array<string, mixed>  $properties
     * @param  CreationContext<Data>  $context
     */
    public function cast(
        DataProperty $property,
        mixed $value,
        array $properties,
        CreationContext $context,
    ): ?int {
        $integer = filter_var(
            is_string($value) ? trim($value) : $value,
            FILTER_VALIDATE_INT,
        );

        return $integer === false ? null : $integer;
    }
}
