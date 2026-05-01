(function () {
    'use strict';

    if (!('serviceWorker' in navigator)) {
        return;
    }

    var meta = document.querySelector('meta[name="base-path"]');
    var basePath = meta ? meta.getAttribute('content') : '/';
    if (!basePath || basePath.charAt(0) !== '/') {
        basePath = '/';
    }
    if (basePath.charAt(basePath.length - 1) !== '/') {
        basePath += '/';
    }

    window.addEventListener('load', function () {
        navigator.serviceWorker.register(basePath + 'sw.js', { scope: basePath })
            .then(function (registration) {
                if (registration.waiting) {
                    registration.waiting.postMessage({ type: 'SKIP_WAITING' });
                }
            })
            .catch(function (error) {
                if (window.console && console.warn) {
                    console.warn('PWA service worker registration failed:', error);
                }
            });
    });
})();
