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
 * @phpstan-type Movement array{
 *   id: string,
 *   object: 'movement',
 *   account_id: string,
 *   amount: int,
 *   channel: 'in_person'|'online'|'marketplace'|null,
 *   currency: string,
 *   dispute_status: 'mediation'|'chargeback_open'|'chargeback_withheld'|'chargeback_returned'|null,
 *   fee_amount: int|null,
 *   fee_details: MovementFeeDetails|null,
 *   fee_expected_amount: int|null,
 *   livemode: bool,
 *   merchant_reference: string|null,
 *   net_amount: int|null,
 *   occurred_at: string,
 *   payment_id: string|null,
 *   payment_method: PaymentMethod|null,
 *   provider: string|null,
 *   provider_payment_id: string|null,
 *   provider_payout_id: string|null,
 *   provider_pos_id: string|null,
 *   provider_refund_id: string|null,
 *   provider_store_id: string|null,
 *   provider_updated_at: string|null,
 *   refund_id: string|null,
 *   release_date: string|null,
 *   release_status: 'pending'|'released'|null,
 *   source: 'platmia'|'provider_api',
 *   type: 'charge'|'refund'|'cashback'|'payout'|'expense'|'dispute',
 *   created_at: string,
 *   updated_at: string,
 *   payment?: Payment,
 *   refund?: Refund,
 * }
 * @phpstan-type MovementSummary array{
 *   object: 'movement_summary',
 *   from: string,
 *   to: string,
 *   group_by: string|null,
 *   data: list<MovementSummaryData>,
 * }
 * @phpstan-type MovementReleaseCalendar array{
 *   object: 'movement_release_calendar',
 *   data: list<MovementReleaseCalendarData>,
 * }
 * @phpstan-type MovementBalance array{
 *   object: 'movement_balance',
 *   data: list<MovementBalanceData>,
 * }
 * @phpstan-type MovementDailyClose array{
 *   object: 'movement_daily_close',
 *   from: string,
 *   to: string,
 *   data: list<MovementDailyCloseData>,
 * }
 * @phpstan-type FeeRate array{
 *   id: string,
 *   object: 'fee_rate',
 *   account_id: string,
 *   channel: 'in_person'|'online'|null,
 *   funding: string|null,
 *   brand: string|null,
 *   provider_store_id: string|null,
 *   installments: int|null,
 *   kind: 'processing'|'financing',
 *   provider: string,
 *   rate: float|int,
 *   fixed_amount: int,
 *   starts_on: string,
 *   created_at: string,
 *   updated_at: string,
 * }
 * @phpstan-type FeeRateCreate array{
 *   provider: string,
 *   kind: 'processing'|'financing',
 *   channel?: 'in_person'|'online'|null,
 *   funding?: string|null,
 *   brand?: string|null,
 *   provider_store_id?: string|null,
 *   installments?: int|null,
 *   rate: float|int,
 *   fixed_amount?: int,
 *   starts_on: string,
 * }
 * @phpstan-type FeeRateProposal array{
 *   object: 'fee_rate_proposal',
 *   from: string,
 *   to: string,
 *   data: list<FeeRateProposalData>,
 * }
 * @phpstan-type FeeRateUpdate array{
 *   rate?: float|int,
 *   fixed_amount?: int,
 *   starts_on?: string,
 * }
 * @phpstan-type PaymentWebhookEvent array{
 *   id: string,
 *   event: string,
 *   data: Payment,
 * }
 * @phpstan-type RefundWebhookEvent array{
 *   id: string,
 *   event: string,
 *   data: Refund,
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
 * @phpstan-type MovementListParams array{
 *   limit?: int,
 *   starting_after?: string,
 *   ending_before?: string,
 *   from?: string,
 *   to?: string,
 *   released_on?: string,
 *   type?: 'charge'|'refund'|'cashback'|'payout'|'expense'|'dispute',
 *   channel?: 'in_person'|'online'|'marketplace',
 *   source?: 'platmia'|'provider_api',
 *   fee_check?: 'differs'|'unchecked',
 *   expand?: list<string>,
 *   exclude?: list<string>,
 * }
 * @phpstan-type MovementSummaryParams array{
 *   from: string,
 *   to: string,
 *   group_by?: 'day'|'channel'|'source',
 * }
 * @phpstan-type MovementDailyCloseParams array{
 *   from: string,
 *   to: string,
 * }
 * @phpstan-type MovementGetParams array{
 *   expand?: list<string>,
 *   exclude?: list<string>,
 * }
 * @phpstan-type FeeRateListParams array{
 *   limit?: int,
 *   starting_after?: string,
 *   ending_before?: string,
 *   exclude?: list<string>,
 * }
 * @phpstan-type FeeRateGetParams array{
 *   exclude?: list<string>,
 * }
 * @phpstan-type TerminalServiceConfig array{
 *   test_mode?: bool,
 *   branch_id?: string,
 *   serial_number?: string,
 * }
 * @phpstan-type MovementFeeDetails array{
 *   processing?: int,
 *   financing?: int,
 *   marketplace?: int,
 *   other?: int,
 * }
 * @phpstan-type MovementSummaryData array{
 *   key: string|null,
 *   currency: string,
 *   charge_count: int,
 *   charge_amount: int,
 *   refund_count: int,
 *   refund_amount: int,
 *   refund_fee_amount: int,
 *   cashback_count: int,
 *   cashback_amount: int,
 *   completed_count: int,
 *   completed_amount: int,
 *   fee_amount: int,
 *   processing_fee_amount: int,
 *   financing_fee_amount: int,
 *   marketplace_fee_amount: int,
 *   other_fee_amount: int,
 *   fee_checked_count: int,
 *   fee_overcharged_count: int,
 *   fee_overcharged_amount: int,
 *   fee_undercharged_count: int,
 *   fee_undercharged_amount: int,
 *   fee_unchecked_count: int,
 *   net_amount: int,
 *   pending_release_amount: int,
 *   disputed_count: int,
 *   disputed_amount: int,
 * }
 * @phpstan-type MovementReleaseCalendarData array{
 *   date: string,
 *   provider: string,
 *   currency: string,
 *   charge_count: int,
 *   net_amount: int,
 *   overdue: bool,
 * }
 * @phpstan-type MovementBalanceData array{
 *   provider: string,
 *   currency: string,
 *   date: string,
 *   balance_amount: int,
 *   dispute_held_amount: int,
 *   payout_held_amount: int,
 * }
 * @phpstan-type MovementDailyCloseData array{
 *   date: string,
 *   provider: string,
 *   currency: string,
 *   charge_count: int,
 *   charge_net_amount: int,
 *   refund_count: int,
 *   refund_net_amount: int,
 *   cashback_net_amount: int,
 *   net_amount: int,
 *   payout_count: int,
 *   payout_amount: int,
 *   expense_amount: int,
 *   dispute_amount: int,
 *   balance_amount: int|null,
 *   payout_reserve_amount: int,
 *   dispute_reserve_amount: int,
 *   expected_balance_amount: int|null,
 *   balance_difference_amount: int|null,
 *   balance_differs: bool,
 *   direct_deposit: bool,
 * }
 * @phpstan-type FeeRateProposalData array{
 *   kind: 'processing'|'financing',
 *   provider: string,
 *   channel: 'in_person'|'online'|null,
 *   funding: string|null,
 *   brand: string|null,
 *   provider_store_id: string|null,
 *   installments: int|null,
 *   rate: float|int,
 *   fixed_amount: int,
 *   charge_count: int,
 *   total_count: int,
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
 * @phpstan-type MovementList array{
 *   object: 'list',
 *   has_more: bool,
 *   previous_cursor: string|null,
 *   next_cursor: string|null,
 *   data: list<Movement>,
 * }
 * @phpstan-type FeeRateList array{
 *   object: 'list',
 *   has_more: bool,
 *   previous_cursor: string|null,
 *   next_cursor: string|null,
 *   data: list<FeeRate>,
 * }
 */
final class Types
{
}
