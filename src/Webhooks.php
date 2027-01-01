<?php

declare(strict_types=1);

namespace Platmia;

use Platmia\Exception\PlatmiaException;
use Platmia\Exception\SignatureVerificationException;

// The header is `X-Platmia-Signature: t=<unix seconds>,v1=<hex HMAC-SHA256 of "<t>.<body>">`,
// computed with the account's signing secret (`whsec_…`) over the body as it was sent.

/**
 * Los webhooks que Platmia envía a tu `notification_url`.
 *
 * El evento es de un pago (`payment.<estado>`) o de un reembolso (`refund.<estado>`): `data.object` dice
 * cuál de los dos trae.
 *
 * @phpstan-import-type PaymentWebhookEvent from Types
 * @phpstan-import-type RefundWebhookEvent from Types
 * @phpstan-type WebhookEvent PaymentWebhookEvent|RefundWebhookEvent
 */
final class Webhooks
{
    // A signed request older than this is refused: it may be an old one sent again by someone else
    public const DEFAULT_TOLERANCE_SECONDS = 300;

    /**
     * Comprueba la firma de un webhook y responde su evento.
     *
     * @param string $payload El cuerpo de la solicitud tal como llegó, sin interpretar: `file_get_contents('php://input')`.
     * @param string|null $header El encabezado `X-Platmia-Signature`.
     * @param string $secret El secreto de firma de tu cuenta (`whsec_…`): Desarrolladores → Webhooks, en el panel de Platmia.
     * @param float $tolerance Antigüedad máxima de la firma, en segundos.
     * @return WebhookEvent
     *
     * @throws SignatureVerificationException Cuando la firma falta, no coincide o es demasiado antigua.
     * @throws PlatmiaException
     */
    public static function constructEvent(
        string $payload,
        ?string $header,
        #[\SensitiveParameter] string $secret,
        float $tolerance = self::DEFAULT_TOLERANCE_SECONDS,
    ): array {
        if ($secret === '') {
            throw new PlatmiaException('Falta el secreto de firma de tu cuenta (whsec_…).');
        }

        $timestamp = null;
        $signatures = [];
        foreach (explode(',', (string) $header) as $part) {
            $pair = explode('=', trim($part), 2);
            if (count($pair) === 2 && $pair[0] === 't') {
                $timestamp ??= $pair[1];
            }
            if (count($pair) === 2 && $pair[0] === 'v1') {
                $signatures[] = $pair[1];
            }
        }
        if ($timestamp === null || !ctype_digit($timestamp) || $signatures === []) {
            throw new SignatureVerificationException('El encabezado X-Platmia-Signature falta o no tiene la forma t=…,v1=….');
        }

        $expected = hash_hmac('sha256', "{$timestamp}.{$payload}", $secret);
        $matches = array_filter($signatures, static fn (string $signature): bool => hash_equals($expected, $signature));
        if ($matches === []) {
            throw new SignatureVerificationException('La firma del webhook no coincide: revisa el secreto de firma y que el cuerpo sea el original.');
        }
        if (abs(time() - (int) $timestamp) > $tolerance) {
            throw new SignatureVerificationException("El webhook fue firmado hace más de {$tolerance} segundos.");
        }

        $event = json_decode($payload, true);
        if (!is_array($event)) {
            throw new PlatmiaException('El cuerpo del webhook no es un evento de Platmia.');
        }

        /** @var WebhookEvent $event */
        return $event;
    }
}
