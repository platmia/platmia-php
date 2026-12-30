<?php

declare(strict_types=1);

namespace Platmia\Exception;

/**
 * No fue posible comunicarse con la API, o no respondió a tiempo.
 *
 * No se sabe si la solicitud llegó: al crear un pago o un reembolso, repítela con la misma clave de idempotencia.
 */
class ConnectionException extends PlatmiaException
{
}
