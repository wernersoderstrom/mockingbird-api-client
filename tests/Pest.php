<?php

use Wernersoderstrom\MockingbirdApiClient\Editions\EditionData;
use Wernersoderstrom\MockingbirdApiClient\Tests\TestCase;

uses(TestCase::class)->in(__DIR__);

/**
 * Edition built from the edition, work and print fixtures, with top-level keys replaced by `$overrides`.
 *
 * @param  array<string, mixed>  $overrides
 */
function editionFromFixture(array $overrides = []): EditionData
{
    $fixtures = __DIR__.'/Fixtures';

    return EditionData::from([
        ...json_decode((string) file_get_contents("{$fixtures}/edition.json"), true),
        'work' => json_decode((string) file_get_contents("{$fixtures}/work.json"), true),
        'print' => json_decode((string) file_get_contents("{$fixtures}/print.json"), true),
        'agencyRights' => json_decode((string) file_get_contents("{$fixtures}/agency-rights.json"), true),
        ...$overrides,
    ]);
}
