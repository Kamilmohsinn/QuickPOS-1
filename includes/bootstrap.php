<?php
/**
 * Shared setup for every page: session, helpers and the CSRF token.
 */

declare(strict_types=1);

if (session_status() !== PHP_SESSION_ACTIVE) {
    session_start();
}

require_once __DIR__ . '/../src/helpers.php';
require_once __DIR__ . '/../src/ContactValidator.php';

if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(16));
}

/**
 * Read a one-time ("flash") value from the session and remove it.
 *
 * @return mixed
 */
function flash_get(string $key, $default = null)
{
    $value = $_SESSION['flash'][$key] ?? $default;
    unset($_SESSION['flash'][$key]);
    return $value;
}

/**
 * @param mixed $value
 */
function flash_set(string $key, $value): void
{
    $_SESSION['flash'][$key] = $value;
}

function redirect(string $location): void
{
    header('Location: ' . $location, true, 303);
    exit;
}
