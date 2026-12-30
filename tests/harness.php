<?php

declare(strict_types=1);

/**
 * The few lines these tests need of a test runner: a named check, and an exit code that says
 * whether every one passed. Plain PHP, so the tests run with nothing installed but the SDK.
 */

require __DIR__ . '/../vendor/autoload.php';

final class Checks
{
    private static int $passed = 0;

    /** @var list<string> */
    private static array $failures = [];

    /**
     * @param callable(): void $check Throws when what it checks is not so
     */
    public static function check(string $name, callable $check): void
    {
        try {
            $check();
            self::$passed++;
        } catch (\Throwable $error) {
            self::$failures[] = "✖ {$name}\n    " . get_class($error) . ': ' . str_replace("\n", "\n    ", $error->getMessage());
        }
    }

    public static function same(mixed $expected, mixed $actual, string $what = 'value'): void
    {
        if ($expected !== $actual) {
            throw new \RuntimeException("{$what}: expected " . json_encode($expected) . ', got ' . json_encode($actual));
        }
    }

    public static function true(bool $condition, string $what): void
    {
        if (!$condition) {
            throw new \RuntimeException($what);
        }
    }

    /**
     * @template T of \Throwable
     * @param class-string<T> $class
     * @param callable(): mixed $call
     * @return T
     */
    public static function throws(string $class, callable $call): \Throwable
    {
        try {
            $call();
        } catch (\Throwable $error) {
            if ($error instanceof $class) {
                return $error;
            }
            throw new \RuntimeException("expected {$class}, got " . get_class($error) . ": {$error->getMessage()}");
        }
        throw new \RuntimeException("expected {$class}, nothing was thrown");
    }

    public static function finish(): never
    {
        echo implode("\n", self::$failures), self::$failures === [] ? '' : "\n";
        echo 'pass ', self::$passed, "\nfail ", count(self::$failures), "\n";
        exit(self::$failures === [] ? 0 : 1);
    }
}
