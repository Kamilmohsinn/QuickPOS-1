<?php
/**
 * QuickPOS - Thank-you page shown after a valid contact submission.
 */

declare(strict_types=1);

require_once __DIR__ . '/includes/bootstrap.php';

$name = flash_get('contact_success_name');

// Opened directly (not after a submission): send the visitor to the form.
if ($name === null) {
    redirect('index.php#contact');
}

$pageTitle = 'Thank you - QuickPOS';
$linkBase  = 'index.php';
require __DIR__ . '/includes/head.php';
require __DIR__ . '/sections/header.php';
?>
<main id="main" class="thanks">
    <div class="container">
        <div class="thanks-card">
            <span class="thanks-icon" aria-hidden="true">
                <svg viewBox="0 0 24 24" width="36" height="36" fill="none" stroke="currentColor" stroke-width="2.6" stroke-linecap="round" stroke-linejoin="round"><path d="M5 12.5l4.5 4.5L19 7.5"/></svg>
            </span>
            <h1>Thanks, <?= e($name) ?>!</h1>
            <p>Your message has been received. A member of the QuickPOS team will get back to you within one business day.</p>
            <p class="form-note">This is a demo: the submission was validated on the server and then simulated, so nothing was stored or emailed.</p>
            <div class="hero-actions center">
                <a class="btn btn-primary" href="index.php">Back to home</a>
                <a class="btn btn-ghost" href="index.php#pricing">View pricing</a>
            </div>
        </div>
    </div>
</main>
<?php
require __DIR__ . '/sections/footer.php';
require __DIR__ . '/includes/foot.php';
