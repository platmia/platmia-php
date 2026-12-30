<?php

declare(strict_types=1);

namespace Platmia;

use Platmia\Exception\ConnectionException;
use Platmia\Exception\PlatmiaException;
use Platmia\Exception\ResponseException;
use Platmia\Exception\WaitTimeoutException;

// Payments, with what the API description cannot say: waiting for the result of one. A payment is
// answered as soon as its terminal has it (`sent_to_terminal`), and its result comes later, when
// the customer pays. `createAndWait` is the whole flow in one call.

/**
 * Los pagos que envías a un terminal.
 *
 * @phpstan-import-type Payment from Types
 * @phpstan-import-type PaymentCreate from Types
 * @phpstan-import-type PaymentGetParams from Types
 */
class Payments extends Resource\Payments
{
    private const WAITING_STATUS = 'sent_to_terminal';
    private const DEFAULT_WAIT_TIMEOUT_SECONDS = 300.0;
    private const DEFAULT_POLL_INTERVAL_SECONDS = 2.0;
    // A lookup that hangs must not hold the wait: the next one is seconds away
    private const MAX_LOOKUP_TIMEOUT_SECONDS = 10.0;
    // The last lookup of a wait still gets the time an answer takes
    private const MIN_LOOKUP_TIMEOUT_SECONDS = 1.0;
    private const TOO_MANY_REQUESTS = 429;

    /**
     * Crea un pago y espera su resultado.
     *
     * Responde el pago cuando ya no está en el terminal: aprobado (`payment_authorized`), rechazado
     * (`payment_rejected`) o cancelado (`canceled`). Si el terminal no pudo recibirlo, lo responde de
     * inmediato con `started`. El pago se responde con el `expand` y el `exclude` que indiques al crearlo.
     *
     * Si la espera termina, lanza `WaitTimeoutException` con el pago, que sigue vivo: cancélalo o
     * sigue esperando con `waitForResult`.
     *
     * @param PaymentCreate $body
     * @param string|null $idempotencyKey Tu clave de idempotencia. Sin ella, el SDK genera una, que sólo protege sus propios reintentos.
     * @param float $waitTimeout Cuánto esperar el resultado, en segundos.
     * @param float $pollInterval Cada cuánto consultar el pago, en segundos.
     * @param float|null $timeout Cuánto esperar la respuesta de la creación, en segundos.
     * @param int|null $maxRetries Cuántas veces reintentar la creación.
     * @return Payment
     *
     * @throws WaitTimeoutException
     * @throws PlatmiaException
     */
    public function createAndWait(
        array $body,
        ?string $idempotencyKey = null,
        float $waitTimeout = self::DEFAULT_WAIT_TIMEOUT_SECONDS,
        float $pollInterval = self::DEFAULT_POLL_INTERVAL_SECONDS,
        ?float $timeout = null,
        ?int $maxRetries = null,
    ): array {
        $payment = $this->create($body, $idempotencyKey, $timeout, $maxRetries);
        // What a creation says of how the payment is answered, a lookup must say too
        $params = array_intersect_key($body, ['expand' => true, 'exclude' => true]);

        return $this->wait($payment['id'], $payment, $waitTimeout, $pollInterval, $params);
    }

    /**
     * Espera el resultado de un pago ya creado. Responde y falla como `createAndWait`.
     *
     * @param float $waitTimeout Cuánto esperar el resultado, en segundos.
     * @param float $pollInterval Cada cuánto consultar el pago, en segundos.
     * @return Payment
     *
     * @throws WaitTimeoutException
     * @throws PlatmiaException
     */
    public function waitForResult(
        string $id,
        float $waitTimeout = self::DEFAULT_WAIT_TIMEOUT_SECONDS,
        float $pollInterval = self::DEFAULT_POLL_INTERVAL_SECONDS,
    ): array {
        return $this->wait($id, null, $waitTimeout, $pollInterval);
    }

    /**
     * @param Payment|null $seen The payment as last seen: the one just created, or none when only its id is known
     * @param PaymentGetParams $params
     * @return Payment
     *
     * @throws PlatmiaException
     */
    private function wait(string $id, ?array $seen, float $waitTimeout, float $pollInterval, array $params = []): array
    {
        $deadline = self::now() + $waitTimeout;
        if ($seen !== null && $seen['status'] !== self::WAITING_STATUS) {
            return $seen;
        }

        // A payment just created was seen a moment ago: its first lookup waits its turn
        $pause = $seen === null ? 0.0 : $pollInterval;
        while (true) {
            usleep((int) round(max(min($pause, $deadline - self::now()), 0.0) * 1_000_000));
            $pause = $pollInterval;
            $lookupTimeout = min(max($deadline - self::now(), self::MIN_LOOKUP_TIMEOUT_SECONDS), self::MAX_LOOKUP_TIMEOUT_SECONDS);
            $failure = null;
            try {
                // Sent once: the wait is what tries again
                $seen = $this->get($id, $params, timeout: $lookupTimeout, maxRetries: 0);
            } catch (PlatmiaException $error) {
                if (!self::isTemporary($error)) {
                    throw $error;
                }
                $failure = $error;
            }
            if ($failure === null && $seen !== null && $seen['status'] !== self::WAITING_STATUS) {
                return $seen;
            }
            if (self::now() >= $deadline) {
                // Never seen: a payment known only by its id, whose every lookup failed
                if ($seen === null) {
                    throw $failure ?? new PlatmiaException("No fue posible consultar el pago {$id}.");
                }
                throw new WaitTimeoutException(
                    "El resultado del pago {$id} no llegó en {$waitTimeout} segundos. El pago sigue vivo: cancélalo o sigue esperando con waitForResult.",
                    $seen,
                    $failure,
                );
            }
        }
    }

    // Seconds of a clock that only goes forward: a change of the machine's time does not move a wait
    private static function now(): float
    {
        return hrtime(true) / 1e9;
    }

    // A lookup that failed for now says nothing about the payment: the next one may answer
    private static function isTemporary(PlatmiaException $error): bool
    {
        if ($error instanceof ConnectionException) {
            return true;
        }

        return $error instanceof ResponseException && ($error->status >= 500 || $error->status === self::TOO_MANY_REQUESTS);
    }
}
