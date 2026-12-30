<?php

declare(strict_types=1);

namespace Platmia;

use Platmia\Exception\PlatmiaException;

/**
 * What every resource of the API shares. The generated classes (`generated/Resource`) extend it.
 */
abstract class ApiResource
{
    // An empty id would turn "/v1/payments/{id}" into the address of the list, and "." or ".." are
    // steps of a path: the request would go to another address
    private const NOT_AN_ID = ['', '.', '..'];

    final public function __construct(private readonly Client $client)
    {
    }

    /**
     * @param array<string, mixed> $query
     * @param array<string, mixed>|null $body
     * @return array<string, mixed>
     *
     * @throws PlatmiaException
     */
    protected function request(
        string $method,
        string $path,
        array $query = [],
        ?array $body = null,
        bool $idempotent = false,
        ?string $idempotencyKey = null,
        ?float $operationTimeout = null,
        ?float $timeout = null,
        ?int $maxRetries = null,
    ): array {
        return $this->client->request($method, $path, $query, $body, $idempotent, $idempotencyKey, $operationTimeout, $timeout, $maxRetries);
    }

    /**
     * @throws PlatmiaException
     */
    protected function path(string $template, string $id): string
    {
        if (in_array($id, self::NOT_AN_ID, true)) {
            throw new PlatmiaException("El id del objeto falta o no es uno: {$template}.");
        }

        return str_replace('{id}', rawurlencode($id), $template);
    }

    /**
     * Every object of a list, from the newest: asks for the next page when the one before is used up.
     *
     * @param array<string, mixed> $params
     * @return \Generator<int, mixed>
     *
     * @throws PlatmiaException
     */
    protected function paginate(string $path, array $params, ?float $timeout, ?int $maxRetries): \Generator
    {
        if (($params['ending_before'] ?? null) !== null) {
            throw new PlatmiaException(
                '`iterate` recorre la lista del más nuevo al más antiguo: indica desde dónde con `starting_after`. '
                . 'Para la página anterior a un objeto, usa `list` con `ending_before`.',
            );
        }
        while (true) {
            $page = $this->request(method: 'GET', path: $path, query: $params, timeout: $timeout, maxRetries: $maxRetries);
            // One by one, not `yield from`: that would number the objects of every page from zero again
            foreach (is_array($page['data'] ?? null) ? $page['data'] : [] as $item) {
                yield $item;
            }
            $cursor = $page['next_cursor'] ?? null;
            if (empty($page['has_more']) || !is_string($cursor) || $cursor === '') {
                return;
            }
            $params['starting_after'] = $cursor;
        }
    }
}
