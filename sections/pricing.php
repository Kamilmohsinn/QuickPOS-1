<?php
/* Epic 4: Pricing (display only - no payment processing) */
$plans = [
    [
        'name'     => 'Basic',
        'price'    => '2,499',
        'tagline'  => 'For a single small shop getting started.',
        'features' => ['1 register', 'Up to 500 products', 'Daily sales reports', 'Email support'],
        'cta'      => 'Start with Basic',
        'featured' => false,
    ],
    [
        'name'     => 'Pro',
        'price'    => '5,999',
        'tagline'  => 'For busy stores that need full control.',
        'features' => ['Up to 5 registers', 'Unlimited products', 'Inventory alerts & purchase orders', 'Customer loyalty program', 'Priority chat support'],
        'cta'      => 'Start with Pro',
        'featured' => true,
    ],
    [
        'name'     => 'Enterprise',
        'price'    => 'Custom',
        'tagline'  => 'For chains and franchises with many outlets.',
        'features' => ['Unlimited registers & outlets', 'Multi-branch stock transfer', 'Advanced analytics & API access', 'Dedicated account manager'],
        'cta'      => 'Contact Sales',
        'featured' => false,
    ],
];
?>
<section class="section pricing" id="pricing" aria-labelledby="pricing-title">
    <div class="container">
        <div class="section-head">
            <p class="kicker">Pricing</p>
            <h2 id="pricing-title">Simple plans that grow with your store</h2>
            <p>All plans include a 14-day free trial, free updates and offline mode. Prices are monthly, in PKR.</p>
        </div>

        <div class="pricing-grid">
            <?php foreach ($plans as $plan): ?>
                <article class="plan<?= $plan['featured'] ? ' plan-featured' : '' ?>" aria-labelledby="plan-<?= e(strtolower($plan['name'])) ?>">
                    <?php if ($plan['featured']): ?>
                        <span class="plan-badge">Most popular</span>
                    <?php endif; ?>
                    <h3 id="plan-<?= e(strtolower($plan['name'])) ?>"><?= e($plan['name']) ?></h3>
                    <p class="plan-tagline"><?= e($plan['tagline']) ?></p>
                    <p class="plan-price">
                        <?php if (is_numeric(str_replace(',', '', $plan['price']))): ?>
                            <span class="currency">Rs</span><span class="amount"><?= e($plan['price']) ?></span><span class="period">/month</span>
                        <?php else: ?>
                            <span class="amount"><?= e($plan['price']) ?></span><span class="period">pricing</span>
                        <?php endif; ?>
                    </p>
                    <ul class="plan-features">
                        <?php foreach ($plan['features'] as $item): ?>
                            <li><?= e($item) ?></li>
                        <?php endforeach; ?>
                    </ul>
                    <a class="btn <?= $plan['featured'] ? 'btn-primary' : 'btn-outline' ?> btn-block"
                       href="#contact"
                       data-plan="<?= e($plan['name']) ?>"><?= e($plan['cta']) ?></a>
                </article>
            <?php endforeach; ?>
        </div>
    </div>
</section>
