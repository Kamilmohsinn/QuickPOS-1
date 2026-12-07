<?php
/* Epic 1: Navigation & Header */
// On the home page links are plain #anchors; other pages link back to index.php.
$linkBase = $linkBase ?? '';
?>
<header class="site-header" id="top">
    <div class="container nav-bar">
        <a class="brand" href="<?= $linkBase ?>#top" aria-label="QuickPOS home">
            <span class="brand-mark" aria-hidden="true">
                <svg viewBox="0 0 32 32" width="32" height="32"><rect width="32" height="32" rx="9" fill="currentColor"/><path d="M9 16.5l4.5 4.5L23 11" stroke="#fff" stroke-width="3.4" fill="none" stroke-linecap="round" stroke-linejoin="round"/></svg>
            </span>
            <span class="brand-name">Quick<strong>POS</strong></span>
        </a>

        <button class="nav-toggle" type="button" aria-controls="site-nav" aria-expanded="false" aria-label="Open menu">
            <span></span><span></span><span></span>
        </button>

        <nav class="site-nav" id="site-nav" aria-label="Main">
            <ul>
                <li><a href="<?= $linkBase ?>#features">Features</a></li>
                <li><a href="<?= $linkBase ?>#pricing">Pricing</a></li>
                <li><a href="<?= $linkBase ?>#contact">Contact</a></li>
            </ul>
            <a class="btn btn-primary btn-sm" href="<?= $linkBase ?>#pricing">Sign Up</a>
        </nav>
    </div>
</header>
