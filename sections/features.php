<?php
/* Epic 3: Features */
$features = [
    [
        'title' => 'Inventory',
        'text'  => 'Track stock across every outlet in real time. Get low-stock alerts and create purchase orders in one tap.',
        'icon'  => '<path d="M3 7l9-4 9 4-9 4-9-4z"/><path d="M3 7v10l9 4 9-4V7"/><path d="M12 11v10"/>',
    ],
    [
        'title' => 'Analytics',
        'text'  => 'See best sellers, peak hours and profit margins on a live dashboard, and export reports to Excel.',
        'icon'  => '<path d="M4 20V10"/><path d="M10 20V4"/><path d="M16 20v-7"/><path d="M22 20H2"/>',
    ],
    [
        'title' => 'Customers',
        'text'  => 'Build customer profiles, view purchase history and reward regulars with loyalty points and discounts.',
        'icon'  => '<circle cx="9" cy="8" r="4"/><path d="M2 21c0-4 3-6 7-6s7 2 7 6"/><path d="M17 11a3 3 0 100-6"/><path d="M22 21c0-3-2-5-4.5-5.5"/>',
    ],
    [
        'title' => 'Integrations',
        'text'  => 'Connect card terminals, barcode scanners, receipt printers, accounting tools and your online store.',
        'icon'  => '<path d="M9 7V3"/><path d="M15 7V3"/><path d="M6 7h12v4a6 6 0 01-12 0V7z"/><path d="M12 17v4"/>',
    ],
];
?>
<section class="section features" id="features" aria-labelledby="features-title">
    <div class="container">
        <div class="section-head">
            <p class="kicker">Features</p>
            <h2 id="features-title">Everything your counter needs, nothing it doesn't</h2>
            <p>QuickPOS replaces the cash register, the stock notebook and the spreadsheet with one tool.</p>
        </div>

        <div class="feature-grid">
            <?php foreach ($features as $feature): ?>
                <article class="feature-card">
                    <span class="feature-icon" aria-hidden="true">
                        <svg viewBox="0 0 24 24" width="26" height="26" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><?= $feature['icon'] ?></svg>
                    </span>
                    <h3><?= e($feature['title']) ?></h3>
                    <p><?= e($feature['text']) ?></p>
                </article>
            <?php endforeach; ?>
        </div>
    </div>
</section>
