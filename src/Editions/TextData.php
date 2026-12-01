<?php

namespace Wernersoderstrom\MockingbirdApiClient\Editions;

use Spatie\LaravelData\Attributes\MapInputName;
use Spatie\LaravelData\Data;

class TextData extends Data
{
    /**
     * @param  string  $text  HTML
     * @param  int|null  $typeId  Mockingbird text type, e.g. `1` for Copy 1 and `19` for Headline
     */
    public function __construct(
        public string $text,

        #[MapInputName('textTypeId')]
        public ?int $typeId = null,
    ) {}
}
