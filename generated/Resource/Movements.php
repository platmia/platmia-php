<?php

// Generated from the description of the Platmia API. Do not edit: a change made here is lost
// the next time the file is written.

declare(strict_types=1);

namespace Platmia\Resource;

use Platmia\ApiResource;
use Platmia\Exception\PlatmiaException;

/**
 * Conciliación: cada movimiento de dinero de tu cuenta con lo que tus proveedores informan de él, y sus resúmenes. Se habilita por cuenta; sin ella, estas rutas responden 404.
 *
 * @phpstan-import-type Movement from \Platmia\Types
 * @phpstan-import-type MovementList from \Platmia\Types
 * @phpstan-import-type MovementListParams from \Platmia\Types
 * @phpstan-import-type MovementSummary from \Platmia\Types
 * @phpstan-import-type MovementSummaryParams from \Platmia\Types
 * @phpstan-import-type MovementReleaseCalendar from \Platmia\Types
 * @phpstan-import-type MovementBalance from \Platmia\Types
 * @phpstan-import-type MovementDailyClose from \Platmia\Types
 * @phpstan-import-type MovementDailyCloseParams from \Platmia\Types
 * @phpstan-import-type MovementGetParams from \Platmia\Types
 */
class Movements extends ApiResource
{
    /**
     * Listar movimientos
     *
     * Los movimientos de dinero de tu cuenta, del dinero más reciente al más antiguo: se ordenan por `occurred_at`, el momento en que el dinero se movió. Combina los filtros para llegar a lo que buscas, por ejemplo los cobros de un día cuya comisión no es la de tus tarifas, o los cobros que tu proveedor liberó un día.
     *
     * Códigos de error: `invalid_date_range`.
     *
     * @param MovementListParams $params
     * @param float|null $timeout Cuánto esperar la respuesta, en segundos.
     * @param int|null $maxRetries Cuántas veces reintentar la solicitud.
     * @return MovementList
     *
     * @throws PlatmiaException
     */
    public function list(array $params = [], ?float $timeout = null, ?int $maxRetries = null): array
    {
        /** @var MovementList $answer */
        $answer = $this->request(
            method: 'GET',
            path: '/v1/movements',
            query: $params,
            timeout: $timeout,
            maxRetries: $maxRetries,
        );

        return $answer;
    }

    /**
     * Listar movimientos, uno por uno y del más nuevo al más antiguo: pide la página siguiente cuando la anterior se termina.
     * Indica desde dónde con `starting_after`; `ending_before` es para `list`.
     *
     * @param MovementListParams $params
     * @param float|null $timeout Cuánto esperar cada respuesta, en segundos.
     * @param int|null $maxRetries Cuántas veces reintentar cada solicitud.
     * @return \Generator<int, Movement>
     *
     * @throws PlatmiaException
     */
    public function iterate(array $params = [], ?float $timeout = null, ?int $maxRetries = null): \Generator
    {
        /** @var \Generator<int, Movement> $items */
        $items = $this->paginate('/v1/movements', $params, $timeout, $maxRetries);

        return $items;
    }

    /**
     * Resumen de movimientos
     *
     * Suma lo que se movió en un rango de días: cuánto cobraste, cuánto devolviste, cuánto te cobraron de comisión y de qué tipo, cuánto recibes y cuánto de eso falta por liberar. También cuenta los cobros que pagaron más o menos comisión que la de tus tarifas. Con `group_by` recibes una fila por día, por canal o por origen.
     *
     * Códigos de error: `invalid_date_range`, `invalid_group_by`.
     *
     * @param MovementSummaryParams $params
     * @param float|null $timeout Cuánto esperar la respuesta, en segundos.
     * @param int|null $maxRetries Cuántas veces reintentar la solicitud.
     * @return MovementSummary
     *
     * @throws PlatmiaException
     */
    public function summary(array $params, ?float $timeout = null, ?int $maxRetries = null): array
    {
        /** @var MovementSummary $answer */
        $answer = $this->request(
            method: 'GET',
            path: '/v1/movements/summary',
            query: $params,
            timeout: $timeout,
            maxRetries: $maxRetries,
        );

        return $answer;
    }

    /**
     * Calendario de liberaciones
     *
     * El dinero que tus proveedores todavía no liberan, por el día en que lo harán: lo que vas a recibir y cuándo. Un día que ya pasó viene marcado con `overdue`.
     *
     * @param float|null $timeout Cuánto esperar la respuesta, en segundos.
     * @param int|null $maxRetries Cuántas veces reintentar la solicitud.
     * @return MovementReleaseCalendar
     *
     * @throws PlatmiaException
     */
    public function releases(?float $timeout = null, ?int $maxRetries = null): array
    {
        /** @var MovementReleaseCalendar $answer */
        $answer = $this->request(
            method: 'GET',
            path: '/v1/movements/releases',
            timeout: $timeout,
            maxRetries: $maxRetries,
        );

        return $answer;
    }

    /**
     * Saldo en tus proveedores
     *
     * Lo que tienes hoy con cada proveedor: el saldo que informa al cierre del último día y, aparte de ese saldo, el dinero que retiene por reclamos abiertos y el que ya apartó para abonos a tu banco que todavía no envía.
     *
     * @param float|null $timeout Cuánto esperar la respuesta, en segundos.
     * @param int|null $maxRetries Cuántas veces reintentar la solicitud.
     * @return MovementBalance
     *
     * @throws PlatmiaException
     */
    public function balance(?float $timeout = null, ?int $maxRetries = null): array
    {
        /** @var MovementBalance $answer */
        $answer = $this->request(
            method: 'GET',
            path: '/v1/movements/balance',
            timeout: $timeout,
            maxRetries: $maxRetries,
        );

        return $answer;
    }

    /**
     * Cierre diario
     *
     * El cierre de cada día de un rango, por proveedor: lo que el día dejó disponible en tu saldo, los abonos a tu banco, lo que pagaste con tu saldo y lo que el proveedor retuvo por reclamos. Cada día compara el saldo que informa el proveedor con el que corresponde, y marca con `balance_differs` los días para revisar.
     *
     * Códigos de error: `invalid_date_range`.
     *
     * @param MovementDailyCloseParams $params
     * @param float|null $timeout Cuánto esperar la respuesta, en segundos.
     * @param int|null $maxRetries Cuántas veces reintentar la solicitud.
     * @return MovementDailyClose
     *
     * @throws PlatmiaException
     */
    public function dailyClose(array $params, ?float $timeout = null, ?int $maxRetries = null): array
    {
        /** @var MovementDailyClose $answer */
        $answer = $this->request(
            method: 'GET',
            path: '/v1/movements/daily_close',
            query: $params,
            timeout: $timeout,
            maxRetries: $maxRetries,
        );

        return $answer;
    }

    /**
     * Obtener un movimiento
     *
     * Devuelve un movimiento. Con `expand[]=payment` o `expand[]=refund` recibes también el pago o el reembolso de Platmia al que pertenece.
     *
     * @param string $id
     * @param MovementGetParams $params
     * @param float|null $timeout Cuánto esperar la respuesta, en segundos.
     * @param int|null $maxRetries Cuántas veces reintentar la solicitud.
     * @return Movement
     *
     * @throws PlatmiaException
     */
    public function get(string $id, array $params = [], ?float $timeout = null, ?int $maxRetries = null): array
    {
        /** @var Movement $answer */
        $answer = $this->request(
            method: 'GET',
            path: $this->path('/v1/movements/{id}', $id),
            query: $params,
            timeout: $timeout,
            maxRetries: $maxRetries,
        );

        return $answer;
    }
}
