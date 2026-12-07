<?php
/**
 * QuickPOS - Contact form validation.
 *
 * Pure functions with no output, sessions or superglobals, so they can be
 * unit-tested from the command line (see tests/run_tests.php).
 */

declare(strict_types=1);

const CONTACT_NAME_MAX    = 100;
const CONTACT_MESSAGE_MIN = 10;
const CONTACT_MESSAGE_MAX = 2000;

/**
 * Validate a contact form submission.
 *
 * @param array<string, mixed> $input Raw input, usually $_POST.
 * @return array{valid: bool, errors: array<string, string>, data: array<string, string>}
 */
function validate_contact(array $input): array
{
    $data = [
        'name'    => trim((string) ($input['name'] ?? '')),
        'email'   => trim((string) ($input['email'] ?? '')),
        'message' => trim((string) ($input['message'] ?? '')),
    ];

    $errors = [];

    // Name
    if ($data['name'] === '') {
        $errors['name'] = 'Please enter your name.';
    } elseif (mb_strlen($data['name']) > CONTACT_NAME_MAX) {
        $errors['name'] = 'Name must be ' . CONTACT_NAME_MAX . ' characters or fewer.';
    }

    // Email
    if ($data['email'] === '') {
        $errors['email'] = 'Please enter your email address.';
    } elseif (filter_var($data['email'], FILTER_VALIDATE_EMAIL) === false) {
        $errors['email'] = 'Please enter a valid email address, e.g. name@example.com.';
    }

    // Message
    if ($data['message'] === '') {
        $errors['message'] = 'Please enter a message.';
    } elseif (mb_strlen($data['message']) < CONTACT_MESSAGE_MIN) {
        $errors['message'] = 'Message must be at least ' . CONTACT_MESSAGE_MIN . ' characters.';
    } elseif (mb_strlen($data['message']) > CONTACT_MESSAGE_MAX) {
        $errors['message'] = 'Message must be ' . CONTACT_MESSAGE_MAX . ' characters or fewer.';
    }

    return [
        'valid'  => $errors === [],
        'errors' => $errors,
        'data'   => $data,
    ];
}
