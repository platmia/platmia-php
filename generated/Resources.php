<?php

// Generated from the description of the Platmia API. Do not edit: a change made here is lost
// the next time the file is written.

declare(strict_types=1);

namespace Platmia;

/**
 * Los recursos de la API, con el nombre que tienen en el cliente.
 *
 * @property-read Resource\Terminals $terminals Los equipos donde tus clientes pagan.
 * @property-read Resource\Payments $payments Los pagos que envías a un terminal.
 * @property-read Resource\Refunds $refunds El dinero que devuelves a tus clientes, de un pago completo o de una parte.
 */
abstract class Resources
{
    /** @var array<string, class-string<ApiResource>> */
    protected const RESOURCES = [
        'terminals' => Resource\Terminals::class,
        'payments' => Resource\Payments::class,
        'refunds' => Resource\Refunds::class,
    ];
}
