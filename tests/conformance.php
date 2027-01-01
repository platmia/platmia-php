<?php

declare(strict_types=1);

/**
 * Runs the cases every SDK must pass (`sdks/conformance`) with this SDK. The cases are data in
 * neutral terms: this file only translates them into calls of the PHP SDK.
 */

use Platmia\Client;
use Platmia\Exception\ConnectionException;
use Platmia\Exception\PlatmiaException;
use Platmia\Exception\ResponseException;
use Platmia\Exception\SignatureVerificationException;
use Platmia\Exception\WaitTimeoutException;

require __DIR__ . '/harness.php';

const ERROR_KINDS = [
    'connection' => ConnectionException::class,
    'signature' => SignatureVerificationException::class,
    'wait_timeout' => WaitTimeoutException::class,
    'response' => ResponseException::class,
    // The SDK refused the call itself: its plain error, not one about an answer or the lack of one
    'usage' => PlatmiaException::class,
];

function toCamelCase(string $name): string
{
    return lcfirst(str_replace('_', '', ucwords($name, '_')));
}

// The class of the errors of a `type`: invalid_request_error is InvalidRequestException
function toExceptionClass(string $type): string
{
    return 'Platmia\\Exception\\' . preg_replace('/Error$/', '', ucfirst(toCamelCase($type))) . 'Exception';
}

/**
 * @return array<string, mixed>
 */
function ask(string $url, mixed $body = null): array
{
    $curl = curl_init($url);
    curl_setopt($curl, CURLOPT_RETURNTRANSFER, true);
    if ($body !== null) {
        curl_setopt($curl, CURLOPT_POSTFIELDS, json_encode($body, JSON_THROW_ON_ERROR));
    }
    /** @var array<string, mixed> $answer */
    $answer = json_decode((string) curl_exec($curl), true, 512, JSON_THROW_ON_ERROR);

    return $answer;
}

/**
 * A case gives what a call takes in order, and `null` for what is not given; its options go by
 * name, as this SDK takes them.
 *
 * @param array{resource: string, method: string, args: list<mixed>, options: array<string, mixed>} $call
 */
function makeCall(Client $client, array $call): mixed
{
    $resource = $client->{toCamelCase($call['resource'])};
    $method = new \ReflectionMethod($resource, toCamelCase($call['method']));
    $arguments = [];
    foreach ($method->getParameters() as $position => $parameter) {
        $argument = $call['args'][$position] ?? null;
        if ($argument !== null || ($position < count($call['args']) && !$parameter->isOptional())) {
            $arguments[$parameter->getName()] = $argument;
        }
    }
    foreach ($call['options'] as $name => $value) {
        $arguments[toCamelCase($name)] = $value;
    }
    $result = $method->invokeArgs($method->isStatic() ? null : $resource, $arguments);

    // A list read object by object comes as a generator: a case expects all of them
    return $result instanceof \Generator ? iterator_to_array($result) : $result;
}

/**
 * @param array<string, mixed> $expected
 */
function checkError(\Throwable $error, array $expected): void
{
    Checks::true($error instanceof (ERROR_KINDS[$expected['kind']]), get_class($error) . ": {$error->getMessage()}");
    if ($expected['kind'] === 'usage') {
        Checks::same(PlatmiaException::class, get_class($error), 'class of the error');
    }
    if ($error instanceof WaitTimeoutException) {
        Checks::same($expected['payment_status'], $error->payment['status'], 'payment status');
    }
    if ($error instanceof ResponseException) {
        if (isset($expected['type'])) {
            Checks::same(toExceptionClass($expected['type']), get_class($error), 'class of the error');
        }
        Checks::same(
            [$expected['status'] ?? null, $expected['type'] ?? null, $expected['code'] ?? null, $expected['messages'] ?? null, $expected['request_id'] ?? null],
            [$error->status, $error->type, $error->errorCode, $error->messages, $error->requestId],
            'status, type, code, messages and request id',
        );
    }
}

// The code of a docs sample, with `$platmia` as the client it names
function runSample(Client $platmia, string $code): void
{
    eval($code);
}

/** @var array{operations: array<string, array<string, string>>} $samples */
$samples = json_decode((string) file_get_contents(__DIR__ . '/../../samples.json'), true, 512, JSON_THROW_ON_ERROR);

$server = proc_open(['node', __DIR__ . '/../../conformance/server.js'], [1 => ['pipe', 'w']], $pipes);
if ($server === false) {
    throw new \RuntimeException('The conformance server did not start');
}
/** @var array{url: string} $listening */
$listening = json_decode((string) fgets($pipes[1]), true, 512, JSON_THROW_ON_ERROR);
$url = $listening['url'];

try {
    /** @var array{api_key: string, cases: list<array<string, mixed>>} $kit */
    $kit = ask("{$url}/__cases");
    $client = new Client($kit['api_key'], baseUrl: $url);
    Checks::true($kit['cases'] !== [], 'the kit has no cases');

    foreach ($kit['cases'] as $case) {
        Checks::check($case['name'], static function () use ($case, $client, $url, $samples): void {
            ask("{$url}/__start", ['id' => $case['id']]);

            $expect = $case['expect'];
            if (isset($expect['error'])) {
                checkError(Checks::throws(PlatmiaException::class, static fn () => makeCall($client, $case['call'])), $expect['error']);
            } else {
                Checks::same($expect['result'], makeCall($client, $case['call']), 'result');
            }

            $verdict = ask("{$url}/__verify", new \stdClass());
            Checks::true($verdict['ok'] === true, implode("\n", $verdict['failures']));

            if (isset($case['sample'])) {
                ask("{$url}/__start", ['id' => $case['id']]);
                runSample($client, $samples['operations'][$case['sample']]['php']);
                $verdict = ask("{$url}/__verify", new \stdClass());
                Checks::true($verdict['ok'] === true, "the docs sample:\n" . implode("\n", $verdict['failures']));
            }
        });
    }
} finally {
    proc_terminate($server);
    proc_close($server);
}

Checks::finish();
