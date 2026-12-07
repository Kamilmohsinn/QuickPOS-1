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

// ---- Extra edge cases --------------------------------------------------------

test('Whitespace-only fields count as empty', function (): void {
    $result = validate_contact(['name' => '   ', 'email' => "\t", 'message' => "\n  "]);
    assert_false($result['valid']);
    assert_same(['name', 'email', 'message'], array_keys($result['errors']));
});

test('Missing fields (nothing posted) are all reported', function (): void {
    $result = validate_contact([]);
    assert_false($result['valid']);
    assert_same(3, count($result['errors']));
});

test('Empty email gets a "required" message, not a "format" message', function (): void {
    $result = validate_contact(['email' => ''] + valid_input());
    assert_same('Please enter your email address.', $result['errors']['email'] ?? null);
});

test('Message shorter than the minimum is rejected', function (): void {
    $result = validate_contact(['message' => 'Hi'] + valid_input());
    assert_false($result['valid']);
    assert_array_has_key('message', $result['errors']);
});

test('Over-long name is rejected', function (): void {
    $result = validate_contact(['name' => str_repeat('a', CONTACT_NAME_MAX + 1)] + valid_input());
    assert_false($result['valid']);
    assert_array_has_key('name', $result['errors']);
});

test('Accepted data is trimmed', function (): void {
    $result = validate_contact([
        'name'    => '  Ali Raza  ',
        'email'   => ' ali@example.com ',
        'message' => '  Please call me about pricing.  ',
    ]);
    assert_true($result['valid']);
    assert_same('Ali Raza', $result['data']['name']);
    assert_same('ali@example.com', $result['data']['email']);
});

test('e() escapes HTML so user input cannot inject markup', function (): void {
    assert_same('&lt;script&gt;alert(&quot;x&quot;)&lt;/script&gt;', e('<script>alert("x")</script>'));
    assert_same('O&#039;Neil', e("O'Neil"));
});
