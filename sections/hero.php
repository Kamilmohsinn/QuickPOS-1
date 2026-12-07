<?php /* Epic 2: Hero */ ?>
<section class="hero" aria-labelledby="hero-title">
    <div class="container hero-grid">
        <div class="hero-copy">
            <p class="eyebrow"><span class="dot" aria-hidden="true"></span> Built for shops, cafés and pharmacies</p>
            <h1 id="hero-title">Checkout in seconds. <span class="accent">Run your store</span> from one screen.</h1>
            <p class="lead">QuickPOS brings sales, stock, customers and reports together in a point of sale that your staff learns in minutes, and that keeps working even when the internet doesn't.</p>
            <div class="hero-actions">
                <a class="btn btn-primary btn-lg" href="#pricing">Get Started</a>
                <a class="btn btn-ghost btn-lg" href="#features">See features</a>
            </div>
            <ul class="hero-proof" aria-label="Highlights">
                <li><strong>14-day</strong> free trial</li>
                <li><strong>No</strong> card required</li>
                <li><strong>Offline</strong> mode</li>
            </ul>
        </div>

        <div class="hero-visual">
            <!-- POS product mockup, drawn in HTML/CSS so it stays sharp at every size -->
            <figure class="device" aria-label="QuickPOS checkout screen on a tablet">
                <div class="device-screen">
                    <div class="pos">
                        <aside class="pos-side" aria-hidden="true">
                            <span class="pos-logo"></span>
                            <span class="pos-ico active"></span>
                            <span class="pos-ico"></span>
                            <span class="pos-ico"></span>
                            <span class="pos-ico"></span>
                        </aside>

                        <div class="pos-main">
                            <div class="pos-top">
                                <span class="pos-search">Search products…</span>
                                <span class="pos-chip">Register 1</span>
                            </div>
                            <div class="pos-cats">
                                <span class="on">All</span><span>Drinks</span><span>Bakery</span><span>Snacks</span>
                            </div>
                            <div class="pos-products">
                                <div class="pos-item"><span class="thumb t1"></span><b>Cappuccino</b><i>Rs 450</i></div>
                                <div class="pos-item"><span class="thumb t2"></span><b>Croissant</b><i>Rs 320</i></div>
                                <div class="pos-item"><span class="thumb t3"></span><b>Iced Tea</b><i>Rs 280</i></div>
                                <div class="pos-item"><span class="thumb t4"></span><b>Brownie</b><i>Rs 350</i></div>
                                <div class="pos-item"><span class="thumb t5"></span><b>Sandwich</b><i>Rs 620</i></div>
                                <div class="pos-item"><span class="thumb t6"></span><b>Water</b><i>Rs 90</i></div>
                            </div>
                        </div>

                        <div class="pos-cart">
                            <p class="pos-cart-title">Current order <span>#1042</span></p>
                            <ul>
                                <li><span>2 × Cappuccino</span><b>900</b></li>
                                <li><span>1 × Croissant</span><b>320</b></li>
                                <li><span>1 × Brownie</span><b>350</b></li>
                            </ul>
                            <div class="pos-total">
                                <p><span>Subtotal</span><span>1,570</span></p>
                                <p><span>Tax 5%</span><span>79</span></p>
                                <p class="grand"><span>Total</span><span>Rs 1,649</span></p>
                            </div>
                            <span class="pos-pay">Charge Rs 1,649</span>
                        </div>
                    </div>
                </div>
            </figure>

            <div class="float-card float-sales" aria-hidden="true">
                <span class="fc-label">Today's sales</span>
                <span class="fc-value">Rs 84,230</span>
                <span class="fc-trend">▲ 12% vs yesterday</span>
            </div>
            <div class="float-card float-stock" aria-hidden="true">
                <span class="fc-badge">!</span>
                <span><b>Low stock</b><br>Croissant · 6 left</span>
            </div>
        </div>
    </div>
</section>
