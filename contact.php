<?php
/**
 * QuickPOS - Contact form handler (POST only).
 *
 * Invalid input  -> back to index.php#contact with error messages and the
 *                   user's previous input kept in the form.
 * Valid input    -> submission is simulated (no database or email) and the
 *                   user is redirected to thank-you.php.
 */

declare(strict_types=1);

require_once __DIR__ . '/includes/bootstrap.php';

if (($_SERVER['REQUEST_METHOD'] ?? 'GET') !== 'POST') {
    redirect('index.php#contact');
}

// Reject forged cross-site submissions.
$token = (string) ($_POST['csrf_token'] ?? '');
if (!hash_equals($_SESSION['csrf_token'], $token)) {
    flash_set('contact_errors', ['form' => 'Your session expired. Please submit the form again.']);
    redirect('index.php#contact');
}

// Honeypot: real users never fill this hidden field; bots often do.
if (trim((string) ($_POST['website'] ?? '')) !== '') {
    redirect('thank-you.php');
}

$result = validate_contact($_POST);

if (!$result['valid']) {
    flash_set('contact_errors', $result['errors']);
    flash_set('contact_old', $result['data']);
    redirect('index.php#contact');
}

// Simulated success: nothing is stored or emailed.
flash_set('contact_success_name', $result['data']['name']);
redirect('thank-you.php');
