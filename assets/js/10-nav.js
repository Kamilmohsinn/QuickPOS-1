// QuickPOS - header and navigation behaviour. The page works without JavaScript.
(function () {
    'use strict';

    var header = document.querySelector('.site-header');

    // Header shadow once the page scrolls
    function onScroll() {
        if (header) header.classList.toggle('scrolled', window.scrollY > 8);
    }
    window.addEventListener('scroll', onScroll, { passive: true });
    onScroll();

    // Highlight the nav link for the section in view
    var links = document.querySelectorAll('.site-nav ul a');
    if ('IntersectionObserver' in window && links.length) {
        var observer = new IntersectionObserver(function (entries) {
            entries.forEach(function (entry) {
                if (!entry.isIntersecting) return;
                links.forEach(function (link) {
                    link.classList.toggle('active', link.hash === '#' + entry.target.id);
                });
            });
        }, { rootMargin: '-45% 0px -50% 0px' });

        ['features', 'pricing', 'contact'].forEach(function (id) {
            var section = document.getElementById(id);
            if (section) observer.observe(section);
        });
    }
})();
