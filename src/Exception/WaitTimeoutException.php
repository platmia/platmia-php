<?php

declare(strict_types=1);

namespace Platmia\Exception;

/**
 * La espera del resultado de un pago terminó sin él. El pago sigue vivo.
 *
 * @phpstan-import-type Payment from \Platmia\Types
 */
class WaitTimeoutException extends PlatmiaException
{
    /**
     * @param Payment $payment El pago, como estaba la última vez que la API lo respondió.
     */
    public function __construct(string $message, public readonly array $payment, ?\Throwable $previous = null)
    {
        parent::__construct($message, 0, $previous);
    }
}
