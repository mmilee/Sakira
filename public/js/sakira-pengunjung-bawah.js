(() => {
    'use strict';
    if (window.sakiraVisitorBottomStarted) return;
    window.sakiraVisitorBottomStarted = true;

    let observer;
    function placeAboveTransport() {
        const root = document.querySelector('[data-sv-root], section.sv-visitors');
        if (!root) return;
        const scene = document.getElementById('sakira-transport-scene');
        const anchor = scene || document.getElementById('sakira-global-footer');
        const target = anchor?.parentElement || document.querySelector('.sakira-page-body');
        if (!target) return;

        if (anchor) {
            if (scene && observer) { observer.disconnect(); observer = null; }
            if (root.parentElement !== target || root.nextElementSibling !== anchor) {
                target.insertBefore(root, anchor);
            }
        } else if (target.lastElementChild !== root) {
            target.appendChild(root);
        }
    }

    function start() {
        const page = document.querySelector('.sakira-page-body');
        // The transport script may append its scene and footer after this script.
        // Watch only direct children, never counter updates or the animation frames.
        if (page && !document.getElementById('sakira-transport-scene') && 'MutationObserver' in window) {
            observer = new MutationObserver(placeAboveTransport);
            observer.observe(page, { childList: true });
        }
        placeAboveTransport();
    }

    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', start, { once: true });
    } else {
        start();
    }
})();
