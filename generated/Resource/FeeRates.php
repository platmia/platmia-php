<?php

// Generated from the description of the Platmia API. Do not edit: a change made here is lost
// the next time the file is written.

declare(strict_types=1);

namespace Platmia\Resource;

use Platmia\ApiResource;
use Platmia\Exception\PlatmiaException;

/**
 * Conciliación: las tarifas que acordaste con tus proveedores, contra las que se compara la comisión de cada cobro. Se habilita por cuenta; sin ella, estas rutas responden 404.
 *
 * @phpstan-import-type FeeRate from \Platmia\Types
 * @phpstan-import-type FeeRateList from \Platmia\Types
 * @phpstan-import-type FeeRateListParams from \Platmia\Types
 * @phpstan-import-type FeeRateCreate from \Platmia\Types
 * @phpstan-import-type FeeRateProposal from \Platmia\Types
 * @phpstan-import-type FeeRateGetParams from \Platmia\Types
 * @phpstan-import-type FeeRateUpdate from \Platmia\Types
 */
class FeeRates extends ApiResource
{
    /**
     * Listar tarifas
     *
     * Las tarifas de tu cuenta, de la más nueva a la más antigua.
     *
     * @param FeeRateListParams $params
     * @param float|null $timeout Cuánto esperar la respuesta, en segundos.
     * @param int|null $maxRetries Cuántas veces reintentar la solicitud.
     * @return FeeRateList
     *
     * @throws PlatmiaException
     */
    public function list(array $params = [], ?float $timeout = null, ?int $maxRetries = null): array
    {
        /** @var FeeRateList $answer */
        $answer = $this->request(
            method: 'GET',
            path: '/v1/fee_rates',
            query: $params,
            timeout: $timeout,
            maxRetries: $maxRetries,
        );

        return $answer;
    }

    /**
     * Listar tarifas, uno por uno y del más nuevo al más antiguo: pide la página siguiente cuando la anterior se termina.
     * Indica desde dónde con `starting_after`; `ending_before` es para `list`.
     *
     * @param FeeRateListParams $params
     * @param float|null $timeout Cuánto esperar cada respuesta, en segundos.
     * @param int|null $maxRetries Cuántas veces reintentar cada solicitud.
     * @return \Generator<int, FeeRate>
     *
     * @throws PlatmiaException
     */
    public function iterate(array $params = [], ?float $timeout = null, ?int $maxRetries = null): \Generator
    {
        /** @var \Generator<int, FeeRate> $items */
        $items = $this->paginate('/v1/fee_rates', $params, $timeout, $maxRetries);

        return $items;
    }

    /**
     * Crear una tarifa
     *
     * Registra una tarifa que acordaste con un proveedor. Desde ese momento, cada cobro al que aplica lleva en `fee_expected_amount` la comisión que debió pagar, también los cobros anteriores desde `starts_on`.
     *
     * Una tarifa `processing` puede decir a qué cobros aplica con `channel`, `funding`, `brand` y `provider_store_id`; una `financing`, con `installments`. Lo que dejas vacío vale para cualquiera, y para un cobro rige la tarifa que más dice de él.
     *
     * La comisión es el porcentaje (`rate`) del monto del cobro y, si tu proveedor cobra además un monto fijo por venta, ese monto (`fixed_amount`). Ambos con IVA incluido: una tarifa acordada sin IVA se registra con su IVA, y 0,75 % + IVA es `0.8925`.
     *
     * Cuando tu proveedor cambia una tarifa, crea otra con su nuevo `starts_on`: la anterior sigue valiendo para los cobros de antes.
     *
     * Códigos de error: `fee_rate_already_exists`.
     *
     * @param FeeRateCreate $body
     * @param float|null $timeout Cuánto esperar la respuesta, en segundos.
     * @param int|null $maxRetries Cuántas veces reintentar la solicitud.
     * @return FeeRate
     *
     * @throws PlatmiaException
     */
    public function create(array $body, ?float $timeout = null, ?int $maxRetries = null): array
    {
        /** @var FeeRate $answer */
        $answer = $this->request(
            method: 'POST',
            path: '/v1/fee_rates',
            body: $body,
            timeout: $timeout,
            maxRetries: $maxRetries,
        );

        return $answer;
    }

    /**
     * Proponer tarifas
     *
     * Las tarifas que tus cobros de los últimos 30 días parecen pagar: para cada grupo de cobros que puede tener su tarifa, el porcentaje y el monto fijo que pagó la mayoría. Úsala como punto de partida y confírmala contra lo que acordaste con tu proveedor antes de crear cada tarifa.
     *
     * @param float|null $timeout Cuánto esperar la respuesta, en segundos.
     * @param int|null $maxRetries Cuántas veces reintentar la solicitud.
     * @return FeeRateProposal
     *
     * @throws PlatmiaException
     */
    public function proposal(?float $timeout = null, ?int $maxRetries = null): array
    {
        /** @var FeeRateProposal $answer */
        $answer = $this->request(
            method: 'GET',
            path: '/v1/fee_rates/proposal',
            timeout: $timeout,
            maxRetries: $maxRetries,
        );

        return $answer;
    }

    /**
     * Obtener una tarifa
     *
     * Devuelve una tarifa.
     *
     * @param string $id
     * @param FeeRateGetParams $params
     * @param float|null $timeout Cuánto esperar la respuesta, en segundos.
     * @param int|null $maxRetries Cuántas veces reintentar la solicitud.
     * @return FeeRate
     *
     * @throws PlatmiaException
     */
    public function get(string $id, array $params = [], ?float $timeout = null, ?int $maxRetries = null): array
    {
        /** @var FeeRate $answer */
        $answer = $this->request(
            method: 'GET',
            path: $this->path('/v1/fee_rates/{id}', $id),
            query: $params,
            timeout: $timeout,
            maxRetries: $maxRetries,
        );

        return $answer;
    }

    /**
     * Actualizar una tarifa
     *
     * Corrige el porcentaje de una tarifa, su monto fijo o el día desde el que aplica. La comisión esperada de tus cobros se vuelve a calcular. Para otros cobros (otro canal, otra tarjeta, otro código de comercio, otro número de cuotas), crea otra tarifa.
     *
     * Códigos de error: `fee_rate_already_exists`.
     *
     * @param string $id
     * @param FeeRateUpdate $body
     * @param float|null $timeout Cuánto esperar la respuesta, en segundos.
     * @param int|null $maxRetries Cuántas veces reintentar la solicitud.
     * @return FeeRate
     *
     * @throws PlatmiaException
     */
    public function update(string $id, array $body, ?float $timeout = null, ?int $maxRetries = null): array
    {
        /** @var FeeRate $answer */
        $answer = $this->request(
            method: 'PUT',
            path: $this->path('/v1/fee_rates/{id}', $id),
            body: $body,
            timeout: $timeout,
            maxRetries: $maxRetries,
        );

        return $answer;
    }

    /**
     * Eliminar una tarifa
     *
     * Elimina una tarifa. Los cobros a los que aplicaba dejan de compararse con ella.
     *
     * @param string $id
     * @param float|null $timeout Cuánto esperar la respuesta, en segundos.
     * @param int|null $maxRetries Cuántas veces reintentar la solicitud.
     * @return FeeRate
     *
     * @throws PlatmiaException
     */
    public function delete(string $id, ?float $timeout = null, ?int $maxRetries = null): array
    {
        /** @var FeeRate $answer */
        $answer = $this->request(
            method: 'DELETE',
            path: $this->path('/v1/fee_rates/{id}', $id),
            timeout: $timeout,
            maxRetries: $maxRetries,
        );

        return $answer;
    }
}
