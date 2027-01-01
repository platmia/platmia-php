<?php

declare(strict_types=1);

/**
 * How an integrator's code reads with the SDK's types. Never run: PHPStan analyses it with the
 * SDK, at its strictest level. A line marked to be ignored must be an error: the analysis fails
 * when the mark is not needed.
 */

use Platmia\Client;
use Platmia\ErrorCode;
use Platmia\Exception\ConnectionException;
use Platmia\Exception\InvalidRequestException;
use Platmia\Exception\WaitTimeoutException;
use Platmia\Webhooks;

/**
 * @phpstan-import-type Payment from \Platmia\Types
 * @phpstan-import-type Refund from \Platmia\Types
 */
final class Usage
{
    public function __construct(private readonly Client $platmia)
    {
    }

    public function charge(string $terminalId): bool
    {
        $payment = $this->platmia->payments->createAndWait(
            ['terminal_id' => $terminalId, 'amount' => 15990, 'description' => 'Pedido 1042'],
            idempotencyKey: 'pedido-1042',
            waitTimeout: 90,
        );
        $last4 = $payment['payment_method']['last4'] ?? null;

        return $payment['status'] === 'payment_authorized' && $payment['amount'] === 15990 && $last4 !== '0000';
    }

    /**
     * @return Payment|null
     */
    public function cancel(string $id): ?array
    {
        try {
            return $this->platmia->payments->cancel($id);
        } catch (InvalidRequestException $error) {
            if ($error->errorCode !== ErrorCode::INVALID_STATE) {
                throw $error;
            }
        } catch (WaitTimeoutException $error) {
            return $error->payment;
        } catch (ConnectionException) {
        }

        return null;
    }

    /**
     * @return list<Refund>
     */
    public function refunds(string $paymentId): array
    {
        $this->platmia->refunds->create(['payment_id' => $paymentId, 'amount' => 5000], idempotencyKey: 'devolucion-1');
        $page = $this->platmia->refunds->list(['payment_id' => $paymentId, 'limit' => 50]);
        $refunds = $page['has_more'] ? [] : $page['data'];
        foreach ($this->platmia->refunds->iterate(['payment_id' => $paymentId]) as $refund) {
            $refunds[] = $refund;
        }

        return $refunds;
    }

    /**
     * @return list<string>
     */
    public function daysToReview(): array
    {
        $rate = $this->platmia->feeRates->create(['provider' => 'mercadopago', 'kind' => 'processing', 'rate' => 2.37, 'starts_on' => '2026-10-01']);
        $this->platmia->feeRates->update($rate['id'], ['rate' => 2.5]);
        $net = array_sum(array_column($this->platmia->movements->summary(['from' => '2026-12-01', 'to' => '2026-12-31'])['data'], 'net_amount'));

        $days = [];
        foreach ($this->platmia->movements->dailyClose(['from' => '2026-12-01', 'to' => '2026-12-31'])['data'] as $day) {
            if ($day['balance_differs'] && $net > 0) {
                $days[] = $day['date'];
            }
        }

        return $days;
    }

    public function terminal(): string
    {
        $terminal = $this->platmia->terminals->create(['type' => 'simulated', 'description' => 'Caja 1']);
        $this->platmia->terminals->update($terminal['id'], ['description' => 'Caja 2']);

        return $this->platmia->payments->get('ttrx_1', ['expand' => ['terminal']])['terminal']['id'] ?? $terminal['id'];
    }

    public function webhook(string $payload, ?string $header): string
    {
        $event = Webhooks::constructEvent($payload, $header, 'whsec_1', tolerance: 60);

        // `data.object` tells a payment's event from a refund's
        $refunded = $event['data']['object'] === 'refund' ? $event['data']['amount'] : $event['data']['amount_refunded'];

        return $refunded > 0 ? $event['data']['id'] : $this->platmia->webhooks::constructEvent($payload, $header, 'whsec_1')['id'];
    }

    /**
     * What the types must refuse.
     */
    public function refused(): void
    {
        // @phpstan-ignore argument.type
        $this->platmia->payments->create(['amount' => 15990]);
        // @phpstan-ignore argument.type
        $this->platmia->payments->create(['terminal_id' => 'ter_1', 'amount' => '15990']);
        // @phpstan-ignore argument.type
        $this->platmia->terminals->create(['type' => 'printer']);
        // @phpstan-ignore argument.unknown
        $this->platmia->payments->get('ttrx_1', idempotencyKey: 'x');
        // @phpstan-ignore offsetAccess.notFound
        $this->platmia->payments->get('ttrx_1')['total'];
        // @phpstan-ignore property.notFound
        $invoices = $this->platmia->invoices;
    }
}
