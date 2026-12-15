<?php

namespace Wernersoderstrom\MockingbirdApiClient\Editions;

use Illuminate\Http\Client\RequestException;
use Illuminate\Support\Arr;
use Illuminate\Support\Collection;
use Illuminate\Support\LazyCollection;
use League\ISO3166\ISO3166;
use OutOfBoundsException;
use Wernersoderstrom\MockingbirdApiClient\Exceptions\UnsupportedCountry;
use Wernersoderstrom\MockingbirdApiClient\MockingbirdApiClient;

class EditionService
{
    public function __construct(
        protected MockingbirdApiClient $client,
    ) {}

    public function get(string $id): EditionData
    {
        return $this->fromResponse(
            $this->client->get("v1/Edition/{$id}")
        );
    }

    public function getByGtin(string|int $gtin): EditionData
    {
        return $this->fromResponse(
            $this->client->get("v1/EditionByIsbn/{$gtin}")
        );
    }

    /**
     * All editions, including cancelled ones, fetched a page at a time.
     *
     * @return LazyCollection<int, EditionSummaryData>
     */
    public function all(int $perPage = 500): LazyCollection
    {
        return LazyCollection::make(function () use ($perPage) {
            $page = 1;

            do {
                /** @var array{total: int, items: list<array<string, mixed>>} $response */
                $response = $this->client->get('v1/Edition', ['limit' => $perPage, 'page' => $page]);

                foreach ($response['items'] as $edition) {
                    yield EditionSummaryData::from($edition);
                }

                $page++;
            } while ($response['items'] !== [] && ($page - 1) * $perPage < $response['total']);
        });
    }

    /**
     * The edition with the GTIN, `null` when no edition has it.
     *
     * The API answers 404 for unknown GTINs and 400 for GTINs it cannot look up, such as ones with an invalid check digit.
     */
    public function findByGtin(string|int $gtin): ?EditionData
    {
        try {
            $edition = $this->client->get("v1/EditionByIsbn/{$gtin}");
        } catch (RequestException $exception) {
            if ($this->isUnknownGtin($exception)) {
                return null;
            }

            throw $exception;
        }

        return $this->fromResponse($edition);
    }

    protected function isUnknownGtin(RequestException $exception): bool
    {
        if ($exception->response->notFound()) {
            return true;
        }

        return $exception->response->badRequest()
            && $exception->response->json('detail') === 'editionIdentifiers By Ean';
    }

    /**
     * The distribution rules of the edition, one per sales channel and sales type.
     *
     * Empty when the edition has no rules, e.g. printed books. The API also returns an empty list for unknown ids.
     *
     * @param  string  $id  Mockingbird product ID, `EditionData::$id`
     * @return Collection<int, DistributionRuleData>
     */
    public function distributionRules(string $id): Collection
    {
        /** @var list<array<string, mixed>> $rules */
        $rules = $this->client->get("v1/Edition/{$id}/DistributionRules");

        return collect($rules)->map(fn (array $rule) => DistributionRuleData::from($rule));
    }

    public function countryOfManufacture(EditionData $edition): ?string
    {
        $printer = $edition->printer();

        if ($printer === null) {
            return null;
        }

        /** @var array{addresses?: list<array{country?: string|null}>|null} $contact */
        $contact = $this->client->get('v1/Contact/'.$printer->contactIdLegacy);

        foreach ($contact['addresses'] ?? [] as $address) {
            if (empty($address['country'])) {
                continue;
            }

            try {
                return (new ISO3166)->name($address['country'])['alpha2'];
            } catch (OutOfBoundsException) {
                throw UnsupportedCountry::forName($address['country']);
            }
        }

        return null;
    }

    /**
     * @param  array<StockBalanceData>  $stockBalances
     */
    public function updateStockBalances(array $stockBalances): void
    {
        /** @var list<array{ean: string, balance: int}> $payload */
        $payload = collect($stockBalances)
            ->map(fn (StockBalanceData $stockBalance) => [
                'ean' => strval($stockBalance->gtin),
                'balance' => $stockBalance->balance,
            ])
            ->values()
            ->all();

        $this->client->put(
            'v1/Edition/stock',
            $payload
        );
    }

    /**
     * @param  array<string, mixed>  $edition
     */
    protected function fromResponse(array $edition): EditionData
    {
        return EditionData::from([
            ...$edition,
            'work' => $this->client->get('v1/Work/'.Arr::integer($edition, 'workIdLegacy')),
            'print' => $this->currentPrint($edition['ean'] ?? null),
        ]);
    }

    /**
     * The current print of the edition, `null` when the edition has no GTIN or no prints.
     *
     * @return array<string, mixed>|null
     */
    protected function currentPrint(mixed $gtin): ?array
    {
        if (! is_string($gtin) && ! is_int($gtin)) {
            return null;
        }

        try {
            // Without a print number the API returns the active print
            return $this->client->get("v2/EditionByIsbn/{$gtin}/Print");
        } catch (RequestException $exception) {
            if ($exception->response->notFound()) {
                return null;
            }

            throw $exception;
        }
    }
}
