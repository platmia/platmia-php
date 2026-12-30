<?php

declare(strict_types=1);

/**
 * The whole flow against the real API, with a simulated terminal: no device, no money.
 *
 *   PLATMIA_API_KEY=… php examples/simulated.php
 *
 * It creates a simulated terminal, charges it three times (approved, rejected, never answered
 * and then canceled), refunds part of the approved payment and deletes the terminal.
 * `PLATMIA_BASE_URL` points it at another API, for example a local one.
 */

use Platmia\Client;
use Platmia\Exception\WaitTimeoutException;

require __DIR__ . '/../vendor/autoload.php';

// The amount decides what a simulated terminal answers
const REJECTED_AMOUNT = 4001;
const UNANSWERED_AMOUNT = 4002;

$platmia = new Client((string) getenv('PLATMIA_API_KEY'), baseUrl: getenv('PLATMIA_BASE_URL') ?: null);

$terminal = $platmia->terminals->create(['type' => 'simulated', 'description' => 'SDK de PHP: ejemplo']);
echo "Terminal {$terminal['id']}\n";

try {
    $approved = $platmia->payments->createAndWait(['terminal_id' => $terminal['id'], 'amount' => 15990, 'description' => 'Pago aprobado']);
    echo "Aprobado: {$approved['id']} {$approved['status']} ", json_encode($approved['payment_method']), "\n";

    $rejected = $platmia->payments->createAndWait(['terminal_id' => $terminal['id'], 'amount' => REJECTED_AMOUNT, 'description' => 'Pago rechazado']);
    echo "Rechazado: {$rejected['id']} {$rejected['status']}\n";

    try {
        $platmia->payments->createAndWait(['terminal_id' => $terminal['id'], 'amount' => UNANSWERED_AMOUNT, 'description' => 'Sin respuesta'], waitTimeout: 8);
    } catch (WaitTimeoutException $error) {
        $canceled = $platmia->payments->cancel($error->payment['id']);
        echo "Sin respuesta, cancelado: {$canceled['id']} {$canceled['status']}\n";
    }

    $refund = $platmia->refunds->create(['payment_id' => $approved['id'], 'amount' => 5000, 'reason' => 'Ejemplo']);
    $refunded = $platmia->payments->get($approved['id']);
    echo "Reembolso: {$refund['id']} {$refund['status']} reembolsado: {$refunded['amount_refunded']}\n";
} finally {
    $platmia->terminals->delete($terminal['id']);
    echo "Terminal eliminado\n";
}
