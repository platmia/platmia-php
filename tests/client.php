<?php

declare(strict_types=1);

/**
 * What is the PHP SDK's own. Behaviour every SDK shares is a conformance case, not a check here.
 */

use Platmia\ApiResource;
use Platmia\Client;
use Platmia\ErrorCode;
use Platmia\Exception\ConnectionException;
use Platmia\Exception\PlatmiaException;
use Platmia\Exception\ResponseException;
use Platmia\Payments;
use Platmia\Webhooks;

require __DIR__ . '/harness.php';

const PAYMENT = '{"object":"payment","id":"ttrx_1","status":"payment_authorized"}';

/**
 * A client whose requests are kept in `$sent` and answered with a payment, in the place of the network.
 *
 * @param-out list<array{method: string, url: string, headers: list<string>, body: string|null, timeout: float}> $sent
 */
function makeClient(?array &$sent, ?string $baseUrl = null): Client
{
    $sent = [];
    $transport = static function (string $method, string $url, array $headers, ?string $body, float $timeout) use (&$sent): array {
        $sent[] = ['method' => $method, 'url' => $url, 'headers' => $headers, 'body' => $body, 'timeout' => $timeout];

        return [200, [], PAYMENT];
    };

    return new Client('sk_test_1', baseUrl: $baseUrl, transport: $transport);
}

Checks::check('an API Key is required', static function (): void {
    $error = Checks::throws(PlatmiaException::class, static fn () => new Client(''));
    Checks::true(str_contains($error->getMessage(), 'Falta la API Key'), $error->getMessage());
});

Checks::check('the address of the API is a full one', static function (): void {
    $error = Checks::throws(PlatmiaException::class, static fn () => new Client('sk_test_1', baseUrl: 'api.platmia.com'));
    Checks::true(str_contains($error->getMessage(), 'baseUrl'), $error->getMessage());
});

Checks::check('the API Key is not in the stack trace of a request that failed', static function (): void {
    // The arguments of each call are kept in a trace unless this is on, and it is off where PHP is not configured
    ini_set('zend.exception_ignore_args', '0');
    // Nothing listens on port 1
    $client = new Client('sk_test_secret', baseUrl: 'http://127.0.0.1:1', maxRetries: 0);
    $error = Checks::throws(ConnectionException::class, static fn () => $client->payments->get('ttrx_1'));
    $trace = print_r($error->getTrace(), true) . $error->getTraceAsString();
    Checks::true(str_contains($trace, 'Accept: application/json'), 'the trace does not carry the arguments of the request');
    Checks::true(!str_contains($trace, 'sk_test_secret'), $trace);
});

Checks::check('the API Key is not in what a client prints', static function (): void {
    $client = new Client('sk_test_secret');
    ob_start();
    var_dump($client);
    $dump = ob_get_clean() . print_r($client, true) . json_encode($client);
    Checks::true(!str_contains($dump, 'sk_test_secret'), $dump);
});

Checks::check('every resource of the description is on the client', static function (): void {
    $client = new Client('sk_test_1');
    $names = array_keys((new \ReflectionClassConstant(Client::class, 'RESOURCES'))->getValue());
    Checks::true(in_array('payments', $names, true), 'payments is not a resource');
    foreach ($names as $name) {
        Checks::true($client->{$name} instanceof ApiResource, "{$name} is not a resource");
        Checks::true(isset($client->{$name}), "{$name} is not set");
    }
    // The payments of the client are the ones with the wait, and the same object every time
    Checks::true($client->payments instanceof Payments, get_class($client->payments));
    Checks::true($client->payments === $client->payments, 'a resource is created once');
    Checks::throws(PlatmiaException::class, static fn () => $client->{'invoices'});
});

Checks::check('every error of the description has its class and every code its constant', static function (): void {
    Checks::true(ErrorCode::EXCEPTIONS !== [], 'no error classes');
    foreach (ErrorCode::EXCEPTIONS as $class) {
        Checks::true(is_subclass_of($class, ResponseException::class), "{$class} is not a ResponseException");
    }
    $constants = array_filter((new \ReflectionClass(ErrorCode::class))->getConstants(), 'is_string');
    Checks::same(array_keys(ErrorCode::DESCRIPTIONS), array_values($constants), 'the codes');
    Checks::same('invalid_state', ErrorCode::INVALID_STATE);
});

Checks::check('a request says which SDK sent it and goes to the base URL', static function (): void {
    $client = makeClient($sent, 'https://api.example.test/');
    $client->payments->get('ttrx_1');
    Checks::same('https://api.example.test/v1/payments/ttrx_1', $sent[0]['url']);
    Checks::true(in_array('Authorization: Bearer sk_test_1', $sent[0]['headers'], true), 'no Authorization');
    Checks::true(preg_grep('~^User-Agent: platmia-php/\d+\.\d+\.\d+ php/\d+\.\d+~', $sent[0]['headers']) !== [], 'no User-Agent');
});

Checks::check('an empty id is refused before any request', static function (): void {
    $client = makeClient($sent);
    $error = Checks::throws(PlatmiaException::class, static fn () => $client->payments->get(''));
    Checks::true(str_contains($error->getMessage(), 'El id del objeto falta'), $error->getMessage());
    Checks::same([], $sent);
});

Checks::check('a request waits its own timeout', static function (): void {
    $client = makeClient($sent);
    $client->payments->get('ttrx_1');
    $client->refunds->create(['payment_id' => 'ttrx_1']);
    $client->refunds->create(['payment_id' => 'ttrx_1'], timeout: 5);
    Checks::same([30.0, 70.0, 5.0], array_column($sent, 'timeout'));
});

Checks::check('a body with no fields is an object, and a boolean parameter goes as the API reads it', static function (): void {
    $client = makeClient($sent);
    $client->payments->cancel('ttrx_1', []);
    $client->payments->cancel('ttrx_1');
    $client->request('GET', '/v1/payments', ['test' => true, 'limit' => 2, 'none' => null]);
    Checks::same(['{}', null], [$sent[0]['body'], $sent[1]['body']]);
    Checks::same('https://api.platmia.com/v1/payments?test=true&limit=2', $sent[2]['url']);
});

Checks::check('a key of its own is made for each creation', static function (): void {
    $client = makeClient($sent);
    $client->payments->create(['terminal_id' => 'ter_1', 'amount' => 1000]);
    $client->payments->create(['terminal_id' => 'ter_1', 'amount' => 1000]);
    $keys = array_map(static fn (array $request): array => array_values(preg_grep('~^Idempotency-Key: .{16,}~', $request['headers']) ?: []), $sent);
    Checks::true(count($keys[0]) === 1 && count($keys[1]) === 1 && $keys[0] !== $keys[1], json_encode($keys) ?: '');
});

Checks::check('a webhook needs the signing secret, and its body must be an event', static function (): void {
    Checks::throws(PlatmiaException::class, static fn () => Webhooks::constructEvent('{}', 't=1,v1=a', ''));
    $timestamp = (string) time();
    $signature = hash_hmac('sha256', "{$timestamp}.not json", 'whsec_1');
    $error = Checks::throws(PlatmiaException::class, static fn () => Webhooks::constructEvent('not json', "t={$timestamp},v1={$signature}", 'whsec_1'));
    Checks::true(str_contains($error->getMessage(), 'no es un evento'), $error->getMessage());
});

Checks::finish();
