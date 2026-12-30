<?php

declare(strict_types=1);

namespace Platmia;

use Platmia\Exception\ConnectionException;
use Platmia\Exception\PlatmiaException;
use Platmia\Exception\ResponseException;

// The client sends every request of the SDK, so what is common to all of them lives here:
// authentication, the Idempotency-Key, timeouts, retries and errors.

/**
 * El cliente de la API de Platmia. Crea uno por API Key y úsalo para todas tus solicitudes.
 *
 * @property-read Payments $payments Los pagos que envías a un terminal.
 */
final class Client extends Resources
{
    public const VERSION = '0.2.0';

    private const DEFAULT_BASE_URL = 'https://api.platmia.com';
    private const DEFAULT_TIMEOUT_SECONDS = 30.0;
    private const DEFAULT_MAX_RETRIES = 2;
    private const RETRY_BASE_DELAY_SECONDS = 0.5;
    private const RETRY_MAX_DELAY_SECONDS = 8.0;
    private const TOO_MANY_REQUESTS = 429;

    // Safe to send again as they are. A POST is only when it carries an Idempotency-Key
    private const REPEATABLE_METHODS = ['GET', 'PUT'];
    private const METHODS_WITH_BODY = ['POST', 'PUT'];

    // A resource with something written by hand takes the place of the generated one
    private const WRITTEN_BY_HAND = ['payments' => Payments::class];

    /** Los webhooks que Platmia envía a tu `notification_url`. */
    public readonly Webhooks $webhooks;

    private readonly string $apiKey;
    private readonly string $baseUrl;

    /** @var array<string, ApiResource> */
    private array $resources = [];

    // One connection for the requests of a client: a wait asks again every few seconds
    private ?\CurlHandle $curl = null;

    // What sends a request in the place of the network, for a test: it takes the method, the URL,
    // the headers, the body and the timeout, and answers the status, the headers and the text
    /** @var (\Closure(string, string, list<string>, string|null, float): array{int, array<string, string>, string})|null */
    private readonly ?\Closure $transport;

    /**
     * @param string $apiKey Tu API Key: Desarrolladores → API Keys, en el panel de Platmia.
     * @param string|null $baseUrl La dirección de la API, cuando no es la de Platmia.
     * @param float $timeout Cuánto espera cada solicitud, en segundos.
     * @param int $maxRetries Cuántas veces se reintenta una solicitud que es seguro repetir.
     * @param (\Closure(string, string, list<string>, string|null, float): array{int, array<string, string>, string})|null $transport
     *     Para tus pruebas: lo que envía cada solicitud en lugar de la red. Recibe el método, la dirección, los encabezados,
     *     el cuerpo y el tiempo de espera, y responde el código HTTP, los encabezados y el texto de la respuesta.
     *
     * @throws PlatmiaException
     */
    public function __construct(
        #[\SensitiveParameter] string $apiKey,
        ?string $baseUrl = null,
        private readonly float $timeout = self::DEFAULT_TIMEOUT_SECONDS,
        private readonly int $maxRetries = self::DEFAULT_MAX_RETRIES,
        ?\Closure $transport = null,
    ) {
        if ($apiKey === '') {
            throw new PlatmiaException("Falta la API Key: new \\Platmia\\Client((string) getenv('PLATMIA_API_KEY')).");
        }
        $this->apiKey = $apiKey;
        $this->baseUrl = rtrim($baseUrl ?? self::DEFAULT_BASE_URL, '/');
        if (preg_match('~^https?://~i', $this->baseUrl) !== 1) {
            throw new PlatmiaException('`baseUrl` debe ser una dirección completa, como https://api.platmia.com.');
        }
        $this->webhooks = new Webhooks();
        $this->transport = $transport;
    }

    /**
     * @throws PlatmiaException
     */
    public function __get(string $name): ApiResource
    {
        if (!isset($this->resources[$name])) {
            $class = self::WRITTEN_BY_HAND[$name] ?? self::RESOURCES[$name] ?? null;
            if ($class === null) {
                throw new PlatmiaException("El cliente de Platmia no tiene `{$name}`.");
            }
            $this->resources[$name] = new $class($this);
        }

        return $this->resources[$name];
    }

    public function __isset(string $name): bool
    {
        return isset(self::RESOURCES[$name]);
    }

    // What a dump of the client shows: never its API Key
    /**
     * @return array<string, mixed>
     */
    public function __debugInfo(): array
    {
        return ['baseUrl' => $this->baseUrl, 'timeout' => $this->timeout, 'maxRetries' => $this->maxRetries];
    }

    // Sends one request and answers what the API answered. An operation of a resource describes it
    // (`method`, `path`, `query`, `body`, `idempotent`, `operationTimeout`); `idempotencyKey`,
    // `timeout` and `maxRetries` are the caller's options
    /**
     * @internal
     *
     * @param array<string, mixed> $query
     * @param array<string, mixed>|null $body
     * @return array<string, mixed>
     *
     * @throws PlatmiaException
     */
    public function request(
        string $method,
        string $path,
        array $query = [],
        ?array $body = null,
        bool $idempotent = false,
        ?string $idempotencyKey = null,
        ?float $operationTimeout = null,
        ?float $timeout = null,
        ?int $maxRetries = null,
    ): array {
        // The API Key is not among them: `send` adds it, so it is in no argument a stack trace could show
        $headers = [
            'Accept: application/json',
            'User-Agent: platmia-php/' . self::VERSION . ' php/' . PHP_VERSION,
            // Without it, a long body waits a second for a "100 Continue" that an API does not send
            'Expect:',
            // With no body, none is announced
            $body === null ? 'Content-Type:' : 'Content-Type: application/json',
        ];
        if ($idempotent) {
            // One key for the request and its retries: that is what makes a retry safe
            $headers[] = 'Idempotency-Key: ' . self::toIdempotencyKey($idempotencyKey);
        }
        $url = $this->baseUrl . $path . self::toQueryString($query);
        $content = $body === null ? null : self::toJson($body);
        $seconds = $timeout ?? $operationTimeout ?? $this->timeout;
        $retries = $maxRetries ?? $this->maxRetries;
        $isRepeatable = in_array($method, self::REPEATABLE_METHODS, true) || $idempotent;

        for ($attempt = 0; ; $attempt++) {
            $canRetry = $attempt < $retries;
            try {
                [$status, $answered, $text] = $this->transport === null
                    ? $this->send($method, $url, $headers, $content, $seconds)
                    : ($this->transport)($method, $url, [...$headers, $this->authorize()], $content, $seconds);
            } catch (ConnectionException $error) {
                if (!$isRepeatable || !$canRetry) {
                    throw $error;
                }
                self::pause(self::getBackoff($attempt));
                continue;
            }

            if ($status >= 200 && $status < 300) {
                $answer = json_decode($text, true);
                if (!is_array($answer)) {
                    throw new PlatmiaException("La API respondió {$status} con un cuerpo que no es JSON.");
                }

                /** @var array<string, mixed> $answer */
                return $answer;
            }
            // Too many requests: this one was not processed, so any request can be sent again
            $isRetryable = $status === self::TOO_MANY_REQUESTS || ($status >= 500 && $isRepeatable);
            $asked = self::getRetryAfter($answered);
            // A pause longer than a call should hold its caller is theirs to take: the error is answered now
            if (!$isRetryable || !$canRetry || ($asked !== null && $asked > self::RETRY_MAX_DELAY_SECONDS)) {
                throw self::toResponseException($status, $answered, $text);
            }
            self::pause($asked ?? self::getBackoff($attempt));
        }
    }

    private function authorize(): string
    {
        return "Authorization: Bearer {$this->apiKey}";
    }

    /**
     * @param list<string> $headers
     * @return array{int, array<string, string>, string} The status, the headers and the text of the answer
     *
     * @throws ConnectionException
     */
    private function send(string $method, string $url, array $headers, ?string $content, float $timeout): array
    {
        $this->curl ??= curl_init();
        curl_reset($this->curl);

        $answered = [];
        $milliseconds = max(1, (int) ceil($timeout * 1000));
        $options = [
            CURLOPT_URL => $url,
            CURLOPT_CUSTOMREQUEST => $method,
            CURLOPT_HTTPHEADER => [...$headers, $this->authorize()],
            // curl sends a request again by itself, and tells nobody, when the connection it reused turns
            // out to be closed. Only a read may go that way: anything else gets a connection of its own,
            // and is sent again here or not at all
            CURLOPT_FRESH_CONNECT => $method !== 'GET',
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_TIMEOUT_MS => $milliseconds,
            CURLOPT_CONNECTTIMEOUT_MS => $milliseconds,
            // What lets a timeout shorter than a second work everywhere
            CURLOPT_NOSIGNAL => true,
            CURLOPT_HEADERFUNCTION => static function (\CurlHandle $curl, string $line) use (&$answered): int {
                $pair = explode(':', $line, 2);
                if (count($pair) === 2) {
                    $answered[strtolower(trim($pair[0]))] = trim($pair[1]);
                }

                return strlen($line);
            },
        ];
        // A POST or a PUT with no body still says so: "Content-Length: 0"
        if ($content !== null || in_array($method, self::METHODS_WITH_BODY, true)) {
            $options[CURLOPT_POSTFIELDS] = $content ?? '';
        }
        curl_setopt_array($this->curl, $options);

        $text = curl_exec($this->curl);
        if (!is_string($text)) {
            $reason = curl_error($this->curl);
            // A connection that failed is not used again
            $this->curl = null;
            throw new ConnectionException("No fue posible comunicarse con la API de Platmia: {$reason}");
        }

        /** @var array<string, string> $answered */
        return [(int) curl_getinfo($this->curl, CURLINFO_RESPONSE_CODE), $answered, $text];
    }

    /**
     * @param array<string, string> $headers
     */
    private static function toResponseException(int $status, array $headers, string $text): ResponseException
    {
        $body = json_decode($text, true);
        $error = is_array($body) && is_array($body['error'] ?? null) ? $body['error'] : [];
        $type = is_string($error['type'] ?? null) ? $error['type'] : null;
        $code = is_string($error['code'] ?? null) ? $error['code'] : null;
        $messages = is_array($error['messages'] ?? null) ? array_values(array_filter($error['messages'], 'is_string')) : [];
        $explanation = ErrorCode::DESCRIPTIONS[$code ?? ''] ?? null;
        if ($explanation === null && $messages !== []) {
            $explanation = 'La solicitud no es válida: ' . implode(', ', $messages) . '.';
        }
        $explanation ??= ErrorCode::STATUSES[$status] ?? 'La API respondió con un error.';
        $detail = trim("{$status} " . ($code ?? $type ?? ''));
        $class = ErrorCode::EXCEPTIONS[$type ?? ''] ?? ResponseException::class;

        return new $class("{$explanation} ({$detail})", $status, $type, $code, $messages, $headers['x-request-id'] ?? null, $body ?? $text);
    }

    /**
     * A list goes as `name[]=a&name[]=b`, and what has no value does not go.
     *
     * @param array<string, mixed> $query
     */
    private static function toQueryString(array $query): string
    {
        $pairs = [];
        foreach ($query as $name => $value) {
            if ($value === null) {
                continue;
            }
            foreach (is_array($value) ? $value : [$value] as $item) {
                $text = is_bool($item) ? ($item ? 'true' : 'false') : (is_scalar($item) ? (string) $item : '');
                $pairs[] = urlencode($name . (is_array($value) ? '[]' : '')) . '=' . urlencode($text);
            }
        }

        return $pairs === [] ? '' : '?' . implode('&', $pairs);
    }

    /**
     * @param array<string, mixed> $body
     *
     * @throws PlatmiaException
     */
    private static function toJson(array $body): string
    {
        try {
            // An array with nothing in it is an object with no fields, not a list
            return json_encode($body === [] ? new \stdClass() : $body, JSON_THROW_ON_ERROR | JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE);
        } catch (\JsonException $error) {
            throw new PlatmiaException("El cuerpo de la solicitud no se puede escribir como JSON: {$error->getMessage()}", 0, $error);
        }
    }

    /**
     * The key of a request and of its retries. A blank one counts as none: the API would read it as
     * no key, and sending the request again would not be safe.
     *
     * @throws PlatmiaException
     */
    private static function toIdempotencyKey(?string $given): string
    {
        $key = trim($given ?? '');
        if ($key === '') {
            return bin2hex(random_bytes(16));
        }
        if (preg_match('/^[\x20-\x7E]+$/', $key) !== 1) {
            throw new PlatmiaException('La clave de idempotencia sólo puede llevar letras sin acento, números y signos: viaja en un encabezado HTTP.');
        }

        return $key;
    }

    // Half of the delay is random, so clients that failed together do not come back together
    private static function getBackoff(int $attempt): float
    {
        $delay = min(self::RETRY_BASE_DELAY_SECONDS * (2 ** $attempt), self::RETRY_MAX_DELAY_SECONDS);

        return $delay / 2 + (mt_rand() / mt_getrandmax()) * ($delay / 2);
    }

    /**
     * How long the API asks to wait before the next attempt, when it says so.
     *
     * @param array<string, string> $headers
     */
    private static function getRetryAfter(array $headers): ?float
    {
        $seconds = $headers['retry-after'] ?? null;

        return is_numeric($seconds) && (float) $seconds >= 0 ? (float) $seconds : null;
    }

    private static function pause(float $seconds): void
    {
        usleep((int) round($seconds * 1_000_000));
    }
}
