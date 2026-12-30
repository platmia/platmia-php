<?php

declare(strict_types=1);

namespace Platmia\Exception;

/**
 * La API respondió con un error. Cada `type` tiene su clase: `InvalidRequestException`, `AuthenticationException`, …
 */
class ResponseException extends PlatmiaException
{
    /**
     * @param int $status Código HTTP de la respuesta.
     * @param string|null $type Clase del error, como `invalid_request_error`.
     * @param string|null $errorCode Motivo específico, cuando existe. Es estable: úsalo en tu código. Sus valores están en `\Platmia\ErrorCode`.
     * @param list<string> $messages Para un campo inválido: el campo y el motivo, como `amount_is_invalid`.
     * @param string|null $requestId Identificador de la solicitud: inclúyelo cuando escribas a soporte.
     * @param mixed $body El cuerpo de la respuesta, tal como llegó.
     */
    final public function __construct(
        string $message,
        public readonly int $status,
        public readonly ?string $type,
        public readonly ?string $errorCode,
        public readonly array $messages,
        public readonly ?string $requestId,
        public readonly mixed $body,
    ) {
        parent::__construct($message);
    }
}
