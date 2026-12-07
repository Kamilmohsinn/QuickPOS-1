<?php
/**
 * Automated tests for the contact form validation (src/ContactValidator.php).
 *
 * Run locally:   php tests/run_tests.php
 * Exit code 0 = all tests passed, 1 = at least one assertion failed.
 */

declare(strict_types=1);

require_once __DIR__ . '/../src/helpers.php';
require_once __DIR__ . '/../src/ContactValidator.php';
require_once __DIR__ . '/TestHelper.php';

/** A submission that passes every rule; tests change one field at a time. */
function valid_input(): array
{
    return [
        'name'    => 'Ayesha Khan',
        'email'   => 'ayesha@example.com',
        'message' => 'I would like a demo of the Pro plan for my store.',
    ];
}

// ---- Required cases from the project brief --------------------------------

test('Empty name is rejected', function (): void {
    $result = validate_contact(['name' => ''] + valid_input());
    assert_false($result['valid'], 'form should be invalid');
    assert_array_has_key('name', $result['errors']);
    assert_same('Please enter your name.', $result['errors']['name']);
});

test('Invalid email format is rejected', function (): void {
    foreach (['not-an-email', 'ayesha@', '@example.com', 'ayesha example.com', 'a@b@c.com'] as $bad) {
        $result = validate_contact(['email' => $bad] + valid_input());
        assert_false($result['valid'], "'$bad' should be invalid");
        assert_array_has_key('email', $result['errors']);
    }
});

test('Empty message is rejected', function (): void {
    $result = validate_contact(['message' => ''] + valid_input());
    assert_false($result['valid'], 'form should be invalid');
    assert_same('Please enter a message.', $result['errors']['message'] ?? null);
});

test('Valid input is accepted', function (): void {
    $result = validate_contact(valid_input());
    assert_true($result['valid'], 'form should be valid');
    assert_same([], $result['errors']);
});
