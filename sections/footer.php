<?php /* Epic 6: Footer */ ?>
<footer class="site-footer">
    <div class="container footer-grid">
        <div class="footer-brand">
            <a class="brand brand-light" href="<?= $linkBase ?>#top">
                <span class="brand-mark" aria-hidden="true">
                    <svg viewBox="0 0 32 32" width="28" height="28"><rect width="32" height="32" rx="9" fill="currentColor"/><path d="M9 16.5l4.5 4.5L23 11" stroke="#fff" stroke-width="3.4" fill="none" stroke-linecap="round" stroke-linejoin="round"/></svg>
                </span>
                <span class="brand-name">Quick<strong>POS</strong></span>
            </a>
            <p>The point of sale for growing stores. Sell faster, stock smarter, know your numbers.</p>
        </div>

        <nav class="footer-col" aria-label="Product">
            <h3>Product</h3>
            <ul>
                <li><a href="<?= $linkBase ?>#features">Features</a></li>
                <li><a href="<?= $linkBase ?>#pricing">Pricing</a></li>
                <li><a href="<?= $linkBase ?>#top">Back to top</a></li>
            </ul>
        </nav>

        <nav class="footer-col" aria-label="Company">
            <h3>Company</h3>
            <ul>
                <li><a href="<?= $linkBase ?>#contact">Contact us</a></li>
                <li><a href="<?= $linkBase ?>#contact">Request a demo</a></li>
                <li><a href="<?= $linkBase ?>#pricing">Sign Up</a></li>
            </ul>
        </nav>

        <div class="footer-col">
            <h3>Follow us</h3>
            <ul class="social">
                <li><a href="#" aria-label="QuickPOS on Facebook (placeholder)"><svg viewBox="0 0 24 24" width="20" height="20" fill="currentColor"><path d="M14 8h3V4h-3c-2.8 0-4 1.7-4 4.3V10H7v4h3v8h4v-8h3l1-4h-4V8.6c0-.4.3-.6.6-.6z"/></svg></a></li>
                <li><a href="#" aria-label="QuickPOS on X (placeholder)"><svg viewBox="0 0 24 24" width="20" height="20" fill="currentColor"><path d="M17.7 3h3.1l-6.8 7.7L22 21h-6.2l-4.9-6.3L5.3 21H2.2l7.3-8.3L2 3h6.4l4.4 5.8L17.7 3zm-1.1 16.2h1.7L7.5 4.7H5.7l10.9 14.5z"/></svg></a></li>
                <li><a href="#" aria-label="QuickPOS on LinkedIn (placeholder)"><svg viewBox="0 0 24 24" width="20" height="20" fill="currentColor"><path d="M4.98 3.5a2.5 2.5 0 11-.02 5 2.5 2.5 0 01.02-5zM3 9h4v12H3V9zm7 0h3.8v1.7h.1c.5-1 1.8-2 3.8-2 4 0 4.8 2.6 4.8 6V21h-4v-5.5c0-1.3 0-3-1.8-3s-2.1 1.4-2.1 2.9V21h-4V9z"/></svg></a></li>
                <li><a href="#" aria-label="QuickPOS on Instagram (placeholder)"><svg viewBox="0 0 24 24" width="20" height="20" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="3" width="18" height="18" rx="5"/><circle cx="12" cy="12" r="4"/><circle cx="17.5" cy="6.5" r="1" fill="currentColor"/></svg></a></li>
            </ul>
        </div>
    </div>
    <div class="container footer-bottom">
        <p>&copy; <?= date('Y') ?> QuickPOS. All rights reserved. A fictional product built for the CS4002 semester project.</p>
    </div>
</footer>
