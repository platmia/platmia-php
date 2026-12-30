<?php

// Generated from the description of the Platmia API. Do not edit: a change made here is lost
// the next time the file is written.

declare(strict_types=1);

namespace Platmia\Resource;

use Platmia\ApiResource;
use Platmia\Exception\PlatmiaException;

/**
 * Los equipos donde tus clientes pagan.
 *
 * @phpstan-import-type Terminal from \Platmia\Types
 * @phpstan-import-type TerminalList from \Platmia\Types
 * @phpstan-import-type TerminalListParams from \Platmia\Types
 * @phpstan-import-type TerminalCreate from \Platmia\Types
 * @phpstan-import-type TerminalGetParams from \Platmia\Types
 * @phpstan-import-type TerminalUpdate from \Platmia\Types
 * @phpstan-import-type TerminalPairing from \Platmia\Types
 */
class Terminals extends ApiResource
{
    /**
     * Listar terminales
     *
     * Los terminales de tu cuenta, del más nuevo al más antiguo.
     *
     * @param TerminalListParams $params
     * @param float|null $timeout Cuánto esperar la respuesta, en segundos.
     * @param int|null $maxRetries Cuántas veces reintentar la solicitud.
     * @return TerminalList
     *
     * @throws PlatmiaException
     */
    public function list(array $params = [], ?float $timeout = null, ?int $maxRetries = null): array
    {
        /** @var TerminalList $answer */
        $answer = $this->request(
            method: 'GET',
            path: '/v1/terminals',
            query: $params,
            timeout: $timeout,
            maxRetries: $maxRetries,
        );

        return $answer;
    }

    /**
     * Listar terminales, uno por uno y del más nuevo al más antiguo: pide la página siguiente cuando la anterior se termina.
     * Indica desde dónde con `starting_after`; `ending_before` es para `list`.
     *
     * @param TerminalListParams $params
     * @param float|null $timeout Cuánto esperar cada respuesta, en segundos.
     * @param int|null $maxRetries Cuántas veces reintentar cada solicitud.
     * @return \Generator<int, Terminal>
     *
     * @throws PlatmiaException
     */
    public function iterate(array $params = [], ?float $timeout = null, ?int $maxRetries = null): \Generator
    {
        /** @var \Generator<int, Terminal> $items */
        $items = $this->paginate('/v1/terminals', $params, $timeout, $maxRetries);

        return $items;
    }

    /**
     * Crear un terminal
     *
     * Registra un terminal en tu cuenta. Cada proveedor pide datos distintos: sigue la [guía de tu proveedor](https://platmia.com/docs/proveedores). Antes, habilita la integración con ese proveedor en Integraciones, en el panel de Platmia.
     *
     * Códigos de error: `invalid_terminal_type`, `invalid_app`, `terminal_pairing_required`.
     *
     * @param TerminalCreate $body
     * @param float|null $timeout Cuánto esperar la respuesta, en segundos.
     * @param int|null $maxRetries Cuántas veces reintentar la solicitud.
     * @return Terminal
     *
     * @throws PlatmiaException
     */
    public function create(array $body, ?float $timeout = null, ?int $maxRetries = null): array
    {
        /** @var Terminal $answer */
        $answer = $this->request(
            method: 'POST',
            path: '/v1/terminals',
            body: $body,
            timeout: $timeout,
            maxRetries: $maxRetries,
        );

        return $answer;
    }

    /**
     * Obtener un terminal
     *
     * Devuelve un terminal de tu cuenta.
     *
     * @param string $id
     * @param TerminalGetParams $params
     * @param float|null $timeout Cuánto esperar la respuesta, en segundos.
     * @param int|null $maxRetries Cuántas veces reintentar la solicitud.
     * @return Terminal
     *
     * @throws PlatmiaException
     */
    public function get(string $id, array $params = [], ?float $timeout = null, ?int $maxRetries = null): array
    {
        /** @var Terminal $answer */
        $answer = $this->request(
            method: 'GET',
            path: $this->path('/v1/terminals/{id}', $id),
            query: $params,
            timeout: $timeout,
            maxRetries: $maxRetries,
        );

        return $answer;
    }

    /**
     * Actualizar un terminal
     *
     * Cambia los datos de un terminal. Sólo cambian los campos que envías; el proveedor (`type`) no se puede cambiar.
     *
     * Códigos de error: `invalid_terminal_type`, `invalid_app`, `terminal_pairing_required`.
     *
     * @param string $id
     * @param TerminalUpdate $body
     * @param float|null $timeout Cuánto esperar la respuesta, en segundos.
     * @param int|null $maxRetries Cuántas veces reintentar la solicitud.
     * @return Terminal
     *
     * @throws PlatmiaException
     */
    public function update(string $id, array $body, ?float $timeout = null, ?int $maxRetries = null): array
    {
        /** @var Terminal $answer */
        $answer = $this->request(
            method: 'PUT',
            path: $this->path('/v1/terminals/{id}', $id),
            body: $body,
            timeout: $timeout,
            maxRetries: $maxRetries,
        );

        return $answer;
    }

    /**
     * Eliminar un terminal
     *
     * El terminal deja de aparecer en tu cuenta y ya no puedes enviarle pagos. Los pagos que recibió se conservan.
     *
     * @param string $id
     * @param float|null $timeout Cuánto esperar la respuesta, en segundos.
     * @param int|null $maxRetries Cuántas veces reintentar la solicitud.
     * @return Terminal
     *
     * @throws PlatmiaException
     */
    public function delete(string $id, ?float $timeout = null, ?int $maxRetries = null): array
    {
        /** @var Terminal $answer */
        $answer = $this->request(
            method: 'DELETE',
            path: $this->path('/v1/terminals/{id}', $id),
            timeout: $timeout,
            maxRetries: $maxRetries,
        );

        return $answer;
    }

    /**
     * Vincular un terminal Bci Pagos
     *
     * Asocia el equipo físico a este terminal con el código que muestra su pantalla. En el equipo, abre la aplicación Agente TCloud: Config > Connection Mode > Cloud > Bind New EPOS. Al vincular, el número de serie del equipo queda en `external_id` y el terminal puede recibir cobros. Sólo para terminales Bci Pagos.
     *
     * Códigos de error: `invalid_terminal_type`, `invalid_app`, `invalid_app_credentials`, `unable_to_pair_terminal`.
     *
     * @param string $id
     * @param TerminalPairing $body
     * @param float|null $timeout Cuánto esperar la respuesta, en segundos.
     * @param int|null $maxRetries Cuántas veces reintentar la solicitud.
     * @return Terminal
     *
     * @throws PlatmiaException
     */
    public function pair(string $id, array $body, ?float $timeout = null, ?int $maxRetries = null): array
    {
        /** @var Terminal $answer */
        $answer = $this->request(
            method: 'POST',
            path: $this->path('/v1/terminals/{id}/pairing', $id),
            body: $body,
            timeout: $timeout,
            maxRetries: $maxRetries,
        );

        return $answer;
    }
}
