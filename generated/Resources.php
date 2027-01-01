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
 * @property-read Resource\Movements $movements Conciliación: cada movimiento de dinero de tu cuenta con lo que tus proveedores informan de él, y sus resúmenes. Se habilita por cuenta; sin ella, estas rutas responden 404.
 * @property-read Resource\FeeRates $feeRates Conciliación: las tarifas que acordaste con tus proveedores, contra las que se compara la comisión de cada cobro. Se habilita por cuenta; sin ella, estas rutas responden 404.
 */
abstract class Resources
{
    /** @var array<string, class-string<ApiResource>> */
    protected const RESOURCES = [
        'terminals' => Resource\Terminals::class,
        'payments' => Resource\Payments::class,
        'refunds' => Resource\Refunds::class,
        'movements' => Resource\Movements::class,
        'feeRates' => Resource\FeeRates::class,
    ];
}
