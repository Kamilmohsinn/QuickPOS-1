<?php
/**
 * A tiny dependency-free test helper (no Composer or PHPUnit needed).
 * A failed assertion throws, the test is marked FAIL and the run exits with 1,
 * which makes the GitHub Actions job fail.
 */

declare(strict_types=1);

final class AssertionFailed extends RuntimeException
{
}

/** @var array<int, array{0: string, 1: callable}> */
$GLOBALS['__tests'] = [];

function test(string $name, callable $fn): void
{
    $GLOBALS['__tests'][] = [$name, $fn];
}

/** @param mixed $expected @param mixed $actual */
function assert_same($expected, $actual, string $message = ''): void
{
    if ($expected !== $actual) {
        throw new AssertionFailed(trim($message . ' expected ' . var_export($expected, true)
            . ', got ' . var_export($actual, true)));
    }
}

/** @param mixed $actual */
function assert_true($actual, string $message = 'expected true'): void
{
    if ($actual !== true) {
        throw new AssertionFailed($message);
    }
}

/** @param mixed $actual */
function assert_false($actual, string $message = 'expected false'): void
{
    if ($actual !== false) {
        throw new AssertionFailed($message);
    }
}

/** @param array<mixed> $array */
function assert_array_has_key(string $key, array $array): void
{
    if (!array_key_exists($key, $array)) {
        throw new AssertionFailed("expected key '$key' in " . json_encode(array_keys($array)));
    }
}

/** Run every registered test and return the process exit code. */
function run_tests(): int
{
    $passed = 0;
    $failed = 0;

    foreach ($GLOBALS['__tests'] as [$name, $fn]) {
        try {
            $fn();
            $passed++;
            echo "  PASS  $name" . PHP_EOL;
        } catch (Throwable $e) {
            $failed++;
            echo "  FAIL  $name" . PHP_EOL . '        ' . $e->getMessage() . PHP_EOL;
        }
    }

    echo PHP_EOL . sprintf('%d passed, %d failed, %d total', $passed, $failed, $passed + $failed) . PHP_EOL;

    return $failed === 0 && $passed > 0 ? 0 : 1;
}
