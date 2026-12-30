<?php

// Generated from the description of the Platmia API. Do not edit: a change made here is lost
// the next time the file is written.

declare(strict_types=1);

namespace Platmia;

/**
 * Los objetos y parámetros de la API, como tipos para PHPStan y Psalm. Cada objeto es el arreglo que responde la API.
 *
 * Para usar uno en tu código: `@phpstan-import-type Payment from \Platmia\Types`.
 *
 * @phpstan-type Terminal array{
 *   id: string,
 *   object: 'terminal',
 *   account_id: string,
 *   app_shopify_id: string|null,
 *   description: string|null,
 *   external_id: string|null,
 *   location_id: string|null,
 *   metadata: array<string, mixed>|null,
 *   sales_source: 'shopify'|'vtex'|'bsale'|null,
 *   service_config: TerminalServiceConfig|null,
 *   type: 'bcipagos'|'getnet'|'mercadopago'|'simulated',
 *   type_name: string,
 *   created_at: string,
 *   updated_at: string,
 * }
 * @phpstan-type TerminalCreate array{
 *   type: 'bcipagos'|'getnet'|'mercadopago'|'simulated',
 *   description?: string|null,
 *   external_id?: string|null,
 *   metadata?: array<string, mixed>|null,
 *   service_config?: TerminalServiceConfig|null,
 *   sales_source?: 'shopify'|'vtex'|'bsale'|null,
 *   app_shopify_id?: string|null,
 *   location_id?: string|null,
 * }
 * @phpstan-type TerminalUpdate array{
 *   description?: string|null,
 *   external_id?: string|null,
 *   metadata?: array<string, mixed>|null,
 *   service_config?: TerminalServiceConfig|null,
 *   sales_source?: 'shopify'|'vtex'|'bsale'|null,
 *   app_shopify_id?: string|null,
 *   location_id?: string|null,
 * }
 * @phpstan-type TerminalPairing array{
 *   code: string,
 * }
 * @phpstan-type Payment array{
 *   id: string,
 *   object: 'payment',
 *   account_id: string,
 *   amount: int,
 *   amount_refunded: int,
 *   attempts: int,
 *   authorized_at: string|null,
 *   canceled_at: string|null,
 *   channel: 'in_person',
 *   currency: 'clp',
 *   description: string|null,
 *   external_id: string|null,
 *   failure_code: 'refused'|'unreachable'|'no_response'|null,
 *   failure_message: string|null,
 *   idempotency_key: string|null,
 *   livemode: bool,
 *   metadata: array<string, mixed>|null,
 *   notification_url: string|null,
 *   payment_method: PaymentMethod|null,
 *   provider: string|null,
 *   provider_payment_id: string|null,
 *   refunded: bool,
 *   refunded_at: string|null,
 *   rejected_at: string|null,
 *   sent_at: string|null,
 *   status: 'started'|'sent_to_terminal'|'payment_authorized'|'payment_rejected'|'payment_refunded'|'canceled',
 *   store_external_id: string|null,
 *   store_payment_status: 'pending'|'settling'|'settled'|'voided'|null,
 *   terminal_id: string|null,
 *   tip_amount: int,
 *   created_at: string,
 *   updated_at: string,
 *   terminal?: Terminal,
 * }
 * @phpstan-type PaymentMethod array{
 *   brand: string|null,
 *   brand_name: string|null,
 *   funding: string|null,
 *   last4: string|null,
 *   bin: string|null,
 *   installments: int,
 *   auth_code: string|null,
 * }
 * @phpstan-type PaymentCreate array{
 *   terminal_id: string,
 *   amount: int,
 *   description?: string|null,
 *   metadata?: array<string, mixed>|null,
 *   notification_url?: string|null,
 *   store_external_id?: string|null,
 *   expand?: list<string>,
 *   exclude?: list<string>,
 * }
 * @phpstan-type PaymentUpdate array{
 *   description?: string|null,
 *   metadata?: array<string, mixed>|null,
 *   notification_url?: string|null,
 *   store_external_id?: string|null,
 * }
 * @phpstan-type PaymentAction array{
 *   expand?: list<string>,
 *   exclude?: list<string>,
 * }
 * @phpstan-type Refund array{
 *   id: string,
 *   object: 'refund',
 *   account_id: string,
 *   amount: int,
 *   currency: 'clp',
 *   failure_code: 'refused'|'unreachable'|'no_response'|null,
 *   failure_message: string|null,
 *   idempotency_key: string|null,
 *   metadata: array<string, mixed>|null,
 *   method: 'void'|'return'|null,
 *   payment_id: string,
 *   provider_refund_id: string|null,
 *   reason: string|null,
 *   source: 'api'|'admin'|'store'|'provider'|null,
 *   status: 'pending'|'succeeded'|'failed',
 *   store_refund_id: string|null,
 *   created_at: string,
 *   updated_at: string,
 *   payment?: Payment,
 * }
 * @phpstan-type RefundCreate array{
 *   payment_id: string,
 *   amount?: int,
 *   reason?: string|null,
 *   metadata?: array<string, mixed>|null,
 *   expand?: list<string>,
 *   exclude?: list<string>,
 * }
 * @phpstan-type WebhookEvent array{
 *   id: string,
 *   event: string,
 *   data: Payment,
 * }
 * @phpstan-type TerminalListParams array{
 *   limit?: int,
 *   starting_after?: string,
 *   ending_before?: string,
 *   expand?: list<string>,
 *   exclude?: list<string>,
 * }
 * @phpstan-type TerminalGetParams array{
 *   expand?: list<string>,
 *   exclude?: list<string>,
 * }
 * @phpstan-type PaymentListParams array{
 *   limit?: int,
 *   starting_after?: string,
 *   ending_before?: string,
 *   description?: string,
 *   expand?: list<string>,
 *   exclude?: list<string>,
 * }
 * @phpstan-type PaymentGetParams array{
 *   expand?: list<string>,
 *   exclude?: list<string>,
 * }
 * @phpstan-type RefundListParams array{
 *   limit?: int,
 *   starting_after?: string,
 *   ending_before?: string,
 *   payment_id?: string,
 *   status?: 'pending'|'succeeded'|'failed',
 *   expand?: list<string>,
 *   exclude?: list<string>,
 * }
 * @phpstan-type RefundGetParams array{
 *   expand?: list<string>,
 *   exclude?: list<string>,
 * }
 * @phpstan-type TerminalServiceConfig array{
 *   test_mode?: bool,
 *   branch_id?: string,
 *   serial_number?: string,
 * }
 * @phpstan-type TerminalList array{
 *   object: 'list',
 *   has_more: bool,
 *   previous_cursor: string|null,
 *   next_cursor: string|null,
 *   data: list<Terminal>,
 * }
 * @phpstan-type PaymentList array{
 *   object: 'list',
 *   has_more: bool,
 *   previous_cursor: string|null,
 *   next_cursor: string|null,
 *   data: list<Payment>,
 * }
 * @phpstan-type RefundList array{
 *   object: 'list',
 *   has_more: bool,
 *   previous_cursor: string|null,
 *   next_cursor: string|null,
 *   data: list<Refund>,
 * }
 */
final class Types
{
}
