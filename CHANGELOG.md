# Changelog

All notable changes to `mockingbird-api-client` will be documented in this file.

## v0.7.1 - 2026-12-15

### Fixed

- A non-numeric paper weight, such as the material code `Geltex-LS-111`, no longer fails the whole edition with a `TypeError`. `$paperWeight` on `CoverData`, `EndpapersData` and `ImageSheetData` is `null` when the weight is not a whole number.

## v0.7.0 - 2026-12-15

### Changed

- `EditionData::$activeWebPeriodStart` and `$activeWebPeriodEnd` now come from `activeWebPeriod` on the edition, which the External API now returns. `EditionService::get()`, `getByGtin()` and `findByGtin()` no longer make the extra request to `v1/Edition/{id}/AgencyRights`. If you build `EditionData::from()` yourself, `agencyRights` is no longer used.

### Added

- `EditionService::distributionRules($id)` returns the distribution rules of an edition from `v1/Edition/{id}/DistributionRules` as a collection of the new `DistributionRuleData`, with `SalesChannelData` and `SalesTypeData`. Empty when the edition has no rules.

## v0.6.0 - 2026-12-11

### Changed

- `EditionData::$activeWebPeriodStart` and `$activeWebPeriodEnd` now come from `v1/Edition/{id}/AgencyRights`. The External API does not return the period on the edition, so they were always `null` before. `EditionService::get()`, `getByGtin()` and `findByGtin()` make an extra request for it. If you build `EditionData::from()` yourself, pass the AgencyRights response as `agencyRights`.

### Added

- `EditionData::$salesStatus`, e.g. `Passive` or `New`.
- `EditionData::$effortType`, e.g. `Basic` or `Star`.
- `EditionData::$backlistSeason` as `SeasonData`, e.g. `2016/2`.
- `EditionData::$bibliographicCharacters`.
- `EditionData::$countriesIncluded` and `$countriesExcluded` as collections of the new `CountryData` (`iso3166CountryCode`, `name`). Empty when not set.
- `EditionData::$estimatedDepth`, `$estimatedHeight`, `$estimatedWeight` and `$estimatedWidth` from `measurementsEstimated`, set for upcoming editions whose real measurements are still 0.
- `EditionData::$firstSellingDay`.
- `EndpapersData::$paperName`, the custom paper name when the paper type is `Other`, the same as `CoverData`.
- `BatteryData::$info` and `$infoOnixCodelistValue`, e.g. `Batteries supplied` / `03`.

## v0.5.1 - 2026-12-07

### Fixed

- A blank `firstPublishedYear` on the work no longer fails the whole edition with a `TypeError`. `EditionData::$firstPublishedYear` is `null` for blank or non-numeric years.
- `BookbindingData::$spineWidth` is now `?float` instead of `?int`, so widths like `12.88` are no longer truncated to `12`. Whole-number widths now come back as floats, e.g. `21.0`.

## v0.5.0 - 2026-12-02

### Changed

- The default `oauth_url` is now `https://auth.mockingbird.nu/core/token` and the default `scope` is `opus mockingbird`. The old token path returns 404, and tokens with only the `opus` scope are rejected by the API. Set `MOCKINGBIRD_OAUTH_URL` / `MOCKINGBIRD_SCOPE` if you rely on other values.
- `EditionService::get()` and `getByGtin()` make an extra request to `v2/EditionByIsbn/{gtin}/Print` to fill `EditionData::$print`.
- Contributors are sorted by their Mockingbird sort order.
- Links without a URL are removed from `EditionData::$links` instead of failing the whole edition.

### Added

- `EditionService::findByGtin()` returns `null` for unknown GTINs instead of throwing.
- `EditionService::all()` lists all editions, including cancelled ones, as a lazy collection of `EditionSummaryData`, fetched a page at a time.
- `ContactService::get($legacyId)` returns `ContactData` for a contributor's `contactIdLegacy`.
- `EditionData::$publishingHouseId`, e.g. `wsoy`.
- `EditionData`: library code, estimated pages, duration, characters, rights period, active web period, marketing series, pocket book price group, links, web keywords and battery data.
- `EditionData::$print` with print data: interior, covers, endpapers, image sheet, bookbinding and ebook version/audio. The internal title uses "eä-kirja" for ebooks with an audio file.
- `EditionData::$targetGroups` and `$firstPublishedYear` from the work.
- `ContributorData::$prioLevel` and `$sortOrder`.
- `TextData::$typeId`, e.g. `1` for Copy 1 and `19` for Headline.

## v0.4.0 - 2026-10-28

### Breaking changes

- Dropped support for Laravel 11. Laravel 12 and 13 are supported.
- `EditionData::$vatPercentage` is renamed to `EditionData::$vatRate`. The value is unchanged: a fraction, e.g. `0.135` for 13.5 %.
- `EditionData::countryOfManufacture()` moved to `EditionService::countryOfManufacture(EditionData $edition)`.
- `EditionData::mainEditionGtin()` now returns `?int` instead of `int`.
- `EditionData::from()` now requires a `work` key with the work data. `EditionService::get()` and `getByGtin()` add it automatically.
- Missing or `null` config values now throw an `InvalidArgumentException` naming the key, instead of failing later in the HTTP request.

### Added

- `Edition` facade for `EditionService`, with the global alias `MockingbirdEdition`.
- `EditionData::printer()` returns the printer contributor.
- `UnsupportedCountry` exception when a printer's country has no ISO 3166 code.
- Generated reference documentation for all data objects in the README.

### Fixed

- Calculated retail prices are no longer off by 10 cents or 1 € for some round reseller prices (e.g. 60.00 → 86.10, 180.00 → 216.90). The calculation now uses integer arithmetic.
- `ContributorData::$fullName` is a real computed property, so it is included in `toArray()`.
- The access token is refreshed and the request retried once when the API returns 401.
- Requests are retried only on connection errors and 5xx responses. 4xx responses fail immediately instead of after about 4 seconds.
- The token cache lifetime follows the token's `expires_in`, and the cache key is separate per environment and client.
- `put()` no longer fails on empty responses.

### Changed

- `EditionData` no longer calls the API. `EditionService` fetches the work and contact data.
- Exceptions are thrown through named constructors (`UnsupportedBindingCode::forCode()`, `forInternalTitle()`).
- PHPStan raised from level 5 to level 10.
