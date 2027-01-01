<?php

// Generated from the description of the Platmia API. Do not edit: a change made here is lost
// the next time the file is written.

declare(strict_types=1);

namespace Platmia\Resource;

use Platmia\ApiResource;
use Platmia\Exception\PlatmiaException;

/**
 * El dinero que devuelves a tus clientes, de un pago completo o de una parte.
 *
 * @phpstan-import-type Refund from \Platmia\Types
 * @phpstan-import-type RefundList from \Platmia\Types
 * @phpstan-import-type RefundListParams from \Platmia\Types
 * @phpstan-import-type RefundCreate from \Platmia\Types
 * @phpstan-import-type RefundGetParams from \Platmia\Types
 */
class Refunds extends ApiResource
{
    /**
     * Listar reembolsos
     *
     * Los reembolsos de tu cuenta, del más nuevo al más antiguo. Con `payment_id`, los de un pago.
     *
     * @param RefundListParams $params
     * @param float|null $timeout Cuánto esperar la respuesta, en segundos.
     * @param int|null $maxRetries Cuántas veces reintentar la solicitud.
     * @return RefundList
     *
     * @throws PlatmiaException
     */
    public function list(array $params = [], ?float $timeout = null, ?int $maxRetries = null): array
    {
        /** @var RefundList $answer */
        $answer = $this->request(
            method: 'GET',
            path: '/v1/refunds',
            query: $params,
            timeout: $timeout,
            maxRetries: $maxRetries,
        );

        return $answer;
    }

    /**
     * Listar reembolsos, uno por uno y del más nuevo al más antiguo: pide la página siguiente cuando la anterior se termina.
     * Indica desde dónde con `starting_after`; `ending_before` es para `list`.
     *
     * @param RefundListParams $params
     * @param float|null $timeout Cuánto esperar cada respuesta, en segundos.
     * @param int|null $maxRetries Cuántas veces reintentar cada solicitud.
     * @return \Generator<int, Refund>
     *
     * @throws PlatmiaException
     */
    public function iterate(array $params = [], ?float $timeout = null, ?int $maxRetries = null): \Generator
    {
        /** @var \Generator<int, Refund> $items */
        $items = $this->paginate('/v1/refunds', $params, $timeout, $maxRetries);

        return $items;
    }

    /**
     * Crear un reembolso
     *
     * Devuelve a tu cliente un pago aprobado (`payment_authorized`), completo o una parte. Puedes hacer varios reembolsos de un pago, hasta completar su monto.
     *
     * - **Mercado Pago:** total o parcial, sin el terminal ni la tarjeta. La respuesta trae el reembolso en `succeeded`, o en `pending` cuando Mercado Pago todavía no lo confirma.
     *
     * - **Bci Pagos:** el día en que se aprobó el pago, el pago completo y sin la tarjeta. Desde el día siguiente, total o parcial y con la tarjeta del cliente: el terminal la pide y el reembolso se aprueba cuando el cliente la presenta. El terminal debe estar encendido y conectado. La solicitud espera su respuesta hasta 55 segundos; si todavía no llega, recibes el reembolso en `pending`.
     *
     * - **Getnet:** los reembolsos se gestionan directamente con Getnet.
     *
     * El resultado de un reembolso en `pending` lo recibes por [webhook](https://platmia.com/docs/webhooks), como `refund.succeeded` o `refund.failed`, o consultando el reembolso.
     *
     * Cuando el reembolso no se completa recibes un error, y el intento queda entre los reembolsos del pago con su estado y, si falló, su motivo. Consúltalo antes de reintentar, y reintenta con una `Idempotency-Key` nueva: con la misma clave recibes otra vez la respuesta del primer intento.
     *
     * El pago lleva la suma de sus reembolsos en `amount_refunded`, y pasa a `payment_refunded` cuando ya no queda nada por devolver.
     *
     * Envía siempre una [`Idempotency-Key`](https://platmia.com/docs/idempotencia): si la solicitud falla por la red, puedes repetirla sin riesgo de devolver el dinero dos veces.
     *
     * Códigos de error: `invalid_idempotency_key`, `invalid_amount`, `invalid_state`, `invalid_app`, `refunds_not_supported`, `partial_refund_not_available_yet`, `amount_above_remaining`, `refund_in_progress`, `unable_to_refund_external_payment_order`, `not_found`.
     *
     * @param RefundCreate $body
     * @param string|null $idempotencyKey Tu clave de idempotencia. Sin ella, el SDK genera una, que sólo protege sus propios reintentos.
     * @param float|null $timeout Cuánto esperar la respuesta, en segundos.
     * @param int|null $maxRetries Cuántas veces reintentar la solicitud.
     * @return Refund
     *
     * @throws PlatmiaException
     */
    public function create(array $body, ?string $idempotencyKey = null, ?float $timeout = null, ?int $maxRetries = null): array
    {
        /** @var Refund $answer */
        $answer = $this->request(
            method: 'POST',
            path: '/v1/refunds',
            body: $body,
            idempotent: true,
            idempotencyKey: $idempotencyKey,
            operationTimeout: 70,
            timeout: $timeout,
            maxRetries: $maxRetries,
        );

        return $answer;
    }

    /**
     * Obtener un reembolso
     *
     * Devuelve un reembolso con su estado actual. Es la forma de conocer el resultado de uno que quedó en `pending` cuando no usas webhooks.
     *
     * @param string $id
     * @param RefundGetParams $params
     * @param float|null $timeout Cuánto esperar la respuesta, en segundos.
     * @param int|null $maxRetries Cuántas veces reintentar la solicitud.
     * @return Refund
     *
     * @throws PlatmiaException
     */
    public function get(string $id, array $params = [], ?float $timeout = null, ?int $maxRetries = null): array
    {
        /** @var Refund $answer */
        $answer = $this->request(
            method: 'GET',
            path: $this->path('/v1/refunds/{id}', $id),
            query: $params,
            timeout: $timeout,
            maxRetries: $maxRetries,
        );

        return $answer;
    }
}
