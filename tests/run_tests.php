<?php
/**
 * Test runner: loads every *Test.php file in this folder and runs it.
 *
 *   php tests/run_tests.php
 */

declare(strict_types=1);

require_once __DIR__ . '/TestHelper.php';

echo 'QuickPOS test suite (PHP ' . PHP_VERSION . ')' . PHP_EOL . PHP_EOL;

foreach (glob(__DIR__ . '/*Test.php') ?: [] as $file) {
    echo basename($file) . PHP_EOL;
    require $file;
}

exit(run_tests());
