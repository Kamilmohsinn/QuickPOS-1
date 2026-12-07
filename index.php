<?php
/**
 * QuickPOS - Landing page.
 * Each section lives in sections/ so it can be built on its own branch.
 */

declare(strict_types=1);

require_once __DIR__ . '/includes/bootstrap.php';

$pageTitle = 'QuickPOS - Fast, simple Point of Sale for growing stores';

// Values from a failed contact submission (see contact.php).
$contactErrors = flash_get('contact_errors', []);
$contactOld    = flash_get('contact_old', ['name' => '', 'email' => '', 'message' => '']);

require __DIR__ . '/includes/head.php';
require __DIR__ . '/sections/header.php';
?>
<main id="main">
<?php
require __DIR__ . '/sections/hero.php';
require __DIR__ . '/sections/features.php';
require __DIR__ . '/sections/pricing.php';
require __DIR__ . '/sections/contact.php';
?>
</main>
<?php
require __DIR__ . '/sections/footer.php';
require __DIR__ . '/includes/foot.php';
