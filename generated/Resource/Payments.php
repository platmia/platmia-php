<?php

// Generated from the description of the Platmia API. Do not edit: a change made here is lost
// the next time the file is written.

declare(strict_types=1);

namespace Platmia\Resource;

use Platmia\ApiResource;
use Platmia\Exception\PlatmiaException;

/**
 * Los pagos que envías a un terminal.
 *
 * @phpstan-import-type Payment from \Platmia\Types
 * @phpstan-import-type PaymentList from \Platmia\Types
 * @phpstan-import-type PaymentListParams from \Platmia\Types
 * @phpstan-import-type PaymentCreate from \Platmia\Types
 * @phpstan-import-type PaymentGetParams from \Platmia\Types
 * @phpstan-import-type PaymentUpdate from \Platmia\Types
 * @phpstan-import-type PaymentAction from \Platmia\Types
 */
class Payments extends ApiResource
{
    /**
     * Listar pagos
     *
     * Los pagos de tu cuenta, del más nuevo al más antiguo.
     *
     * @param PaymentListParams $params
     * @param float|null $timeout Cuánto esperar la respuesta, en segundos.
     * @param int|null $maxRetries Cuántas veces reintentar la solicitud.
     * @return PaymentList
     *
     * @throws PlatmiaException
     */
    public function list(array $params = [], ?float $timeout = null, ?int $maxRetries = null): array
    {
        /** @var PaymentList $answer */
        $answer = $this->request(
            method: 'GET',
            path: '/v1/payments',
            query: $params,
            timeout: $timeout,
            maxRetries: $maxRetries,
        );

        return $answer;
    }

    /**
     * Listar pagos, uno por uno y del más nuevo al más antiguo: pide la página siguiente cuando la anterior se termina.
     * Indica desde dónde con `starting_after`; `ending_before` es para `list`.
     *
     * @param PaymentListParams $params
     * @param float|null $timeout Cuánto esperar cada respuesta, en segundos.
     * @param int|null $maxRetries Cuántas veces reintentar cada solicitud.
     * @return \Generator<int, Payment>
     *
     * @throws PlatmiaException
     */
    public function iterate(array $params = [], ?float $timeout = null, ?int $maxRetries = null): \Generator
    {
        /** @var \Generator<int, Payment> $items */
        $items = $this->paginate('/v1/payments', $params, $timeout, $maxRetries);

        return $items;
    }

    /**
     * Crear un pago
     *
     * Crea un pago y lo envía al terminal, que le cobra a tu cliente. La respuesta llega de inmediato, sin esperar a que el cliente pague: el resultado lo recibes por [webhook](https://platmia.com/docs/webhooks) en tu `notification_url`, o consultando el pago.
     *
     * Revisa el `status` de la respuesta. Con `sent_to_terminal`, el pago está en el terminal. Con `started`, el terminal no pudo recibirlo (por ejemplo, está apagado, sin conexión u ocupado): revisa el terminal y crea un pago nuevo, con otra `Idempotency-Key`.
     *
     * Envía siempre una [`Idempotency-Key`](https://platmia.com/docs/idempotencia): si la solicitud falla por la red, puedes repetirla sin riesgo de cobrar dos veces.
     *
     * Códigos de error: `invalid_idempotency_key`, `payment_in_progress`, `not_found`.
     *
     * @param PaymentCreate $body
     * @param string|null $idempotencyKey Tu clave de idempotencia. Sin ella, el SDK genera una, que sólo protege sus propios reintentos.
     * @param float|null $timeout Cuánto esperar la respuesta, en segundos.
     * @param int|null $maxRetries Cuántas veces reintentar la solicitud.
     * @return Payment
     *
     * @throws PlatmiaException
     */
    public function create(array $body, ?string $idempotencyKey = null, ?float $timeout = null, ?int $maxRetries = null): array
    {
        /** @var Payment $answer */
        $answer = $this->request(
            method: 'POST',
            path: '/v1/payments',
            body: $body,
            idempotent: true,
            idempotencyKey: $idempotencyKey,
            timeout: $timeout,
            maxRetries: $maxRetries,
        );

        return $answer;
    }

    /**
     * Obtener un pago
     *
     * Devuelve un pago con su estado actual. Es la forma de conocer el resultado cuando no usas webhooks.
     *
     * @param string $id
     * @param PaymentGetParams $params
     * @param float|null $timeout Cuánto esperar la respuesta, en segundos.
     * @param int|null $maxRetries Cuántas veces reintentar la solicitud.
     * @return Payment
     *
     * @throws PlatmiaException
     */
    public function get(string $id, array $params = [], ?float $timeout = null, ?int $maxRetries = null): array
    {
        /** @var Payment $answer */
        $answer = $this->request(
            method: 'GET',
            path: $this->path('/v1/payments/{id}', $id),
            query: $params,
            timeout: $timeout,
            maxRetries: $maxRetries,
        );

        return $answer;
    }

    /**
     * Actualizar un pago
     *
     * Cambia los datos de un pago. Sólo cambian los campos que envías; el monto y el terminal no se pueden cambiar.
     *
     * @param string $id
     * @param PaymentUpdate $body
     * @param float|null $timeout Cuánto esperar la respuesta, en segundos.
     * @param int|null $maxRetries Cuántas veces reintentar la solicitud.
     * @return Payment
     *
     * @throws PlatmiaException
     */
    public function update(string $id, array $body, ?float $timeout = null, ?int $maxRetries = null): array
    {
        /** @var Payment $answer */
        $answer = $this->request(
            method: 'PUT',
            path: $this->path('/v1/payments/{id}', $id),
            body: $body,
            timeout: $timeout,
            maxRetries: $maxRetries,
        );

        return $answer;
    }

    /**
     * Cancelar un pago
     *
     * Retira del terminal un pago que el cliente todavía no hace, y lo deja en `canceled`. Disponible en Mercado Pago y en el terminal simulado. En Getnet y Bci Pagos el pago se cancela en el propio terminal, y termina en `payment_rejected`.
     *
     * Códigos de error: `invalid_state`, `invalid_terminal_type`, `invalid_app`, `unable_to_cancel_external_payment_order`.
     *
     * @param string $id
     * @param PaymentAction|null $body
     * @param float|null $timeout Cuánto esperar la respuesta, en segundos.
     * @param int|null $maxRetries Cuántas veces reintentar la solicitud.
     * @return Payment
     *
     * @throws PlatmiaException
     */
    public function cancel(string $id, ?array $body = null, ?float $timeout = null, ?int $maxRetries = null): array
    {
        /** @var Payment $answer */
        $answer = $this->request(
            method: 'POST',
            path: $this->path('/v1/payments/{id}/cancel', $id),
            body: $body,
            timeout: $timeout,
            maxRetries: $maxRetries,
        );

        return $answer;
    }
}
