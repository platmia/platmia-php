<?php

// Generated from the description of the Platmia API. Do not edit: a change made here is lost
// the next time the file is written.

declare(strict_types=1);

namespace Platmia;

/**
 * Los códigos de error de la API: el `errorCode` de una `ResponseException`.
 */
final class ErrorCode
{
    /**
     * Falta la API Key o no es válida.
     */
    public const UNAUTHORIZED = 'unauthorized';

    /**
     * El objeto no existe o no pertenece a tu cuenta.
     */
    public const NOT_FOUND = 'not_found';

    /**
     * El monto supera lo que queda por reembolsar del pago.
     */
    public const AMOUNT_ABOVE_REMAINING = 'amount_above_remaining';

    /**
     * Ya tienes una tarifa para los mismos cobros que empieza ese día. Cámbiala, o crea la nueva con otro `starts_on`.
     */
    public const FEE_RATE_ALREADY_EXISTS = 'fee_rate_already_exists';

    /**
     * El monto no es válido: el terminal no lo acepta o, en un reembolso, no es un número entero mayor que cero.
     */
    public const INVALID_AMOUNT = 'invalid_amount';

    /**
     * La integración con el proveedor del terminal no está configurada o está deshabilitada en tu cuenta. Revísala en Integraciones, en el panel de Platmia.
     */
    public const INVALID_APP = 'invalid_app';

    /**
     * El proveedor del terminal rechazó las credenciales de la integración. Revísalas y compruébalas en Integraciones, en el panel de Platmia.
     */
    public const INVALID_APP_CREDENTIALS = 'invalid_app_credentials';

    /**
     * El día o el rango de días no es válido: envía cada día como `AAAA-MM-DD`, y `from` junto con `to`, anterior o igual a él. Un rango abarca hasta 366 días.
     */
    public const INVALID_DATE_RANGE = 'invalid_date_range';

    /**
     * El valor de `group_by` no es uno de los que acepta el resumen.
     */
    public const INVALID_GROUP_BY = 'invalid_group_by';

    /**
     * La `Idempotency-Key` supera los 100 caracteres.
     */
    public const INVALID_IDEMPOTENCY_KEY = 'invalid_idempotency_key';

    /**
     * El pago no está en un estado que permita esta acción. Por ejemplo: cancelar un pago que ya terminó, o reembolsar uno que no fue aprobado o que ya se devolvió por completo.
     */
    public const INVALID_STATE = 'invalid_state';

    /**
     * El proveedor del terminal no permite esta acción. Por ejemplo: cancelar un pago en Getnet o Bci Pagos, o vincular un terminal que no es de Bci Pagos.
     */
    public const INVALID_TERMINAL_TYPE = 'invalid_terminal_type';

    /**
     * En Bci Pagos, el día del pago sólo se reembolsa el pago completo. Un reembolso parcial se puede hacer desde el día siguiente.
     */
    public const PARTIAL_REFUND_NOT_AVAILABLE_YET = 'partial_refund_not_available_yet';

    /**
     * Otra solicitud con la misma `Idempotency-Key` sigue enviando el pago al terminal. Repítela en unos segundos, con la misma clave: recibes ese pago.
     */
    public const PAYMENT_IN_PROGRESS = 'payment_in_progress';

    /**
     * Ya hay un reembolso de este pago en curso. Espera a que termine y consulta los reembolsos del pago antes de pedir otro.
     */
    public const REFUND_IN_PROGRESS = 'refund_in_progress';

    /**
     * Este pago no se puede reembolsar desde la API. En Getnet, los reembolsos se gestionan directamente con el proveedor.
     */
    public const REFUNDS_NOT_SUPPORTED = 'refunds_not_supported';

    /**
     * El número de serie de un terminal Bci Pagos sólo se asigna al vincularlo con el código que muestra el equipo.
     */
    public const TERMINAL_PAIRING_REQUIRED = 'terminal_pairing_required';

    /**
     * El proveedor no pudo cancelar el pago. Consúltalo: puede que el cliente ya haya pagado.
     */
    public const UNABLE_TO_CANCEL_EXTERNAL_PAYMENT_ORDER = 'unable_to_cancel_external_payment_order';

    /**
     * Bci Pagos rechazó el código de vinculación. Genera uno nuevo en el terminal e intenta otra vez.
     */
    public const UNABLE_TO_PAIR_TERMINAL = 'unable_to_pair_terminal';

    /**
     * El reembolso no se completó. El intento queda entre los reembolsos del pago con su estado y, si falló, su motivo. Consúltalo antes de reintentar.
     */
    public const UNABLE_TO_REFUND_EXTERNAL_PAYMENT_ORDER = 'unable_to_refund_external_payment_order';

    /** Qué significa cada código. */
    public const DESCRIPTIONS = [
        self::UNAUTHORIZED => 'Falta la API Key o no es válida.',
        self::NOT_FOUND => 'El objeto no existe o no pertenece a tu cuenta.',
        self::AMOUNT_ABOVE_REMAINING => 'El monto supera lo que queda por reembolsar del pago.',
        self::FEE_RATE_ALREADY_EXISTS => 'Ya tienes una tarifa para los mismos cobros que empieza ese día. Cámbiala, o crea la nueva con otro `starts_on`.',
        self::INVALID_AMOUNT => 'El monto no es válido: el terminal no lo acepta o, en un reembolso, no es un número entero mayor que cero.',
        self::INVALID_APP => 'La integración con el proveedor del terminal no está configurada o está deshabilitada en tu cuenta. Revísala en Integraciones, en el panel de Platmia.',
        self::INVALID_APP_CREDENTIALS => 'El proveedor del terminal rechazó las credenciales de la integración. Revísalas y compruébalas en Integraciones, en el panel de Platmia.',
        self::INVALID_DATE_RANGE => 'El día o el rango de días no es válido: envía cada día como `AAAA-MM-DD`, y `from` junto con `to`, anterior o igual a él. Un rango abarca hasta 366 días.',
        self::INVALID_GROUP_BY => 'El valor de `group_by` no es uno de los que acepta el resumen.',
        self::INVALID_IDEMPOTENCY_KEY => 'La `Idempotency-Key` supera los 100 caracteres.',
        self::INVALID_STATE => 'El pago no está en un estado que permita esta acción. Por ejemplo: cancelar un pago que ya terminó, o reembolsar uno que no fue aprobado o que ya se devolvió por completo.',
        self::INVALID_TERMINAL_TYPE => 'El proveedor del terminal no permite esta acción. Por ejemplo: cancelar un pago en Getnet o Bci Pagos, o vincular un terminal que no es de Bci Pagos.',
        self::PARTIAL_REFUND_NOT_AVAILABLE_YET => 'En Bci Pagos, el día del pago sólo se reembolsa el pago completo. Un reembolso parcial se puede hacer desde el día siguiente.',
        self::PAYMENT_IN_PROGRESS => 'Otra solicitud con la misma `Idempotency-Key` sigue enviando el pago al terminal. Repítela en unos segundos, con la misma clave: recibes ese pago.',
        self::REFUND_IN_PROGRESS => 'Ya hay un reembolso de este pago en curso. Espera a que termine y consulta los reembolsos del pago antes de pedir otro.',
        self::REFUNDS_NOT_SUPPORTED => 'Este pago no se puede reembolsar desde la API. En Getnet, los reembolsos se gestionan directamente con el proveedor.',
        self::TERMINAL_PAIRING_REQUIRED => 'El número de serie de un terminal Bci Pagos sólo se asigna al vincularlo con el código que muestra el equipo.',
        self::UNABLE_TO_CANCEL_EXTERNAL_PAYMENT_ORDER => 'El proveedor no pudo cancelar el pago. Consúltalo: puede que el cliente ya haya pagado.',
        self::UNABLE_TO_PAIR_TERMINAL => 'Bci Pagos rechazó el código de vinculación. Genera uno nuevo en el terminal e intenta otra vez.',
        self::UNABLE_TO_REFUND_EXTERNAL_PAYMENT_ORDER => 'El reembolso no se completó. El intento queda entre los reembolsos del pago con su estado y, si falló, su motivo. Consúltalo antes de reintentar.',
    ];

    /**
     * The class of an error, by the `type` the API answers.
     *
     * @internal
     *
     * @var array<string, class-string<Exception\ResponseException>>
     */
    public const EXCEPTIONS = [
        'authentication_error' => Exception\AuthenticationException::class,
        'invalid_request_error' => Exception\InvalidRequestException::class,
        'request_error' => Exception\RequestException::class,
        'idempotency_error' => Exception\IdempotencyException::class,
        'rate_limit_error' => Exception\RateLimitException::class,
        'api_error' => Exception\ApiException::class,
    ];

    /**
     * What each documented HTTP status means.
     *
     * @internal
     */
    public const STATUSES = [
        400 => 'La solicitud no es válida. `code` dice por qué; cuando el problema es un campo, `messages` dice cuál.',
        401 => 'Falta la API Key o no es válida.',
        404 => 'El objeto no existe o no pertenece a tu cuenta.',
        409 => 'La `Idempotency-Key` ya se usó para otra solicitud: un pago con otro monto u otro terminal, o un reembolso de otro pago o por otro monto.',
        429 => 'Demasiadas solicitudes. Espera un momento y reintenta.',
        500 => 'Algo falló de nuestro lado. Puedes reintentar; al crear un pago o un reembolso, hazlo con la misma `Idempotency-Key`.',
    ];
}
