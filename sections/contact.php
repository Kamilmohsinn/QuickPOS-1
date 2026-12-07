<?php
/* Epic 5: Contact - posts to contact.php for server-side validation */
/** @var array<string, string> $contactErrors */
/** @var array<string, string> $contactOld */
$contactErrors = $contactErrors ?? [];
$contactOld    = $contactOld ?? ['name' => '', 'email' => '', 'message' => ''];

$fieldError = static function (string $field) use ($contactErrors): string {
    if (!isset($contactErrors[$field])) {
        return '';
    }
    return '<p class="field-error" id="' . e($field) . '-error">' . e($contactErrors[$field]) . '</p>';
};
$invalid = static function (string $field) use ($contactErrors): string {
    return isset($contactErrors[$field])
        ? ' aria-invalid="true" aria-describedby="' . e($field) . '-error"'
        : '';
};
?>
<section class="section contact" id="contact" aria-labelledby="contact-title">
    <div class="container contact-grid">
        <div class="contact-info">
            <p class="kicker">Contact</p>
            <h2 id="contact-title">Talk to the QuickPOS team</h2>
            <p>Questions about plans, hardware or moving from your current system? Send us a message and we'll reply within one business day.</p>
            <ul class="contact-points">
                <li><span aria-hidden="true">✉</span> hello@quickpos.example</li>
                <li><span aria-hidden="true">☎</span> +92 300 0000000</li>
                <li><span aria-hidden="true">⌖</span> Faisalabad, Pakistan</li>
            </ul>
        </div>

        <form class="contact-form" action="contact.php" method="post" novalidate>
            <?php if ($contactErrors !== []): ?>
                <div class="form-alert" role="alert">
                    <strong>Please fix the highlighted fields.</strong>
                    <?php if (isset($contactErrors['form'])): ?>
                        <p><?= e($contactErrors['form']) ?></p>
                    <?php endif; ?>
                </div>
            <?php endif; ?>

            <input type="hidden" name="csrf_token" value="<?= e($_SESSION['csrf_token'] ?? '') ?>">

            <div class="hp-field" aria-hidden="true">
                <label for="website">Leave this empty</label>
                <input type="text" id="website" name="website" tabindex="-1" autocomplete="off">
            </div>

            <div class="field<?= isset($contactErrors['name']) ? ' has-error' : '' ?>">
                <label for="name">Name</label>
                <input type="text" id="name" name="name" autocomplete="name" maxlength="100"
                       value="<?= e($contactOld['name'] ?? '') ?>"<?= $invalid('name') ?>>
                <?= $fieldError('name') ?>
            </div>

            <div class="field<?= isset($contactErrors['email']) ? ' has-error' : '' ?>">
                <label for="email">Email</label>
                <input type="email" id="email" name="email" autocomplete="email"
                       value="<?= e($contactOld['email'] ?? '') ?>"<?= $invalid('email') ?>>
                <?= $fieldError('email') ?>
            </div>

            <div class="field<?= isset($contactErrors['message']) ? ' has-error' : '' ?>">
                <label for="message">Message</label>
                <textarea id="message" name="message" rows="5" maxlength="2000"<?= $invalid('message') ?>><?= e($contactOld['message'] ?? '') ?></textarea>
                <?= $fieldError('message') ?>
            </div>

            <button class="btn btn-primary btn-block btn-lg" type="submit">Send message</button>
            <p class="form-note">Demo form: messages are validated on the server but not stored or emailed.</p>
        </form>
    </div>
</section>
