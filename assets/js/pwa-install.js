(function () {
    'use strict';

    let deferredPrompt;
    const installBtn = document.getElementById('pwa-install-btn');
    const installBanner = document.getElementById('pwa-install-banner');
    const iosBanner = document.getElementById('pwa-ios-banner');

    // Check if already in standalone mode
    const isStandalone = window.matchMedia('(display-mode: standalone)').matches || window.navigator.standalone === true;

    if (isStandalone) {
        return; // Already installed
    }

    // Handle Android/Chrome/Edge/Desktop install prompt
    window.addEventListener('beforeinstallprompt', (e) => {
        // Prevent Chrome 67 and earlier from automatically showing the prompt
        e.preventDefault();
        // Stash the event so it can be triggered later.
        deferredPrompt = e;
        
        // Show all install UI elements
        const triggers = document.querySelectorAll('.pwa-install-trigger');
        triggers.forEach(el => el.classList.remove('hidden'));
        
        if (installBtn) installBtn.classList.remove('hidden');
        if (installBanner) installBanner.classList.remove('hidden');
    });

    // Proactive check: Show triggers for all users who haven't installed the app yet
    if (!isStandalone) {
        const triggers = document.querySelectorAll('.pwa-install-trigger');
        triggers.forEach(el => el.classList.remove('hidden'));
    }

    const triggerInstall = async () => {
        if (!deferredPrompt) return;
        
        // Show the prompt
        deferredPrompt.prompt();
        
        // Wait for the user to respond to the prompt
        const { outcome } = await deferredPrompt.userChoice;
        console.log(`User response to the install prompt: ${outcome}`);
        
        // We've used the prompt, and can't use it again, throw it away
        deferredPrompt = null;
        
        // Hide all install UI elements
        const triggers = document.querySelectorAll('.pwa-install-trigger');
        triggers.forEach(el => el.classList.add('hidden'));
        
        if (installBtn) installBtn.classList.add('hidden');
        if (installBanner) installBanner.classList.add('hidden');
    };

    // Expose triggerInstall to window so it can be called from the guide modal
    window.triggerPwaInstall = triggerInstall;

    if (installBtn) {
        installBtn.addEventListener('click', triggerInstall);
    }

    const sidebarBtn = document.getElementById('pwa-install-sidebar-btn');
    if (sidebarBtn) {
        sidebarBtn.addEventListener('click', (e) => {
            e.preventDefault();
            triggerInstall();
        });
    }

    // iOS specific handling
    const isIOS = /iPad|iPhone|iPod/.test(navigator.userAgent) && !window.MSStream;
    if (isIOS && !isStandalone) {
        // Show all install UI elements
        const triggers = document.querySelectorAll('.pwa-install-trigger');
        triggers.forEach(el => el.classList.remove('hidden'));

        // Show iOS specific "Add to Home Screen" instructions
        if (iosBanner) iosBanner.classList.remove('hidden');
        
        // Update iOS banner to open the full guide on click (optional, but good for better UX)
        if (iosBanner) {
            const textContent = iosBanner.querySelector('.flex-1');
            if (textContent) {
                textContent.style.cursor = 'pointer';
                textContent.addEventListener('click', () => {
                    if (typeof openPwaInstallGuide === 'function') {
                        openPwaInstallGuide();
                        iosBanner.classList.add('hidden');
                    }
                });
            }
        }

        // We can also show the sidebar button but with a different action (showing instructions)
        if (installBtn) {
            installBtn.classList.remove('hidden');
            installBtn.addEventListener('click', () => {
                if (typeof openPwaInstallGuide === 'function') {
                    openPwaInstallGuide();
                } else if (iosBanner) {
                    iosBanner.classList.remove('hidden');
                    iosBanner.scrollIntoView({ behavior: 'smooth' });
                } else {
                    alert('To install this app on your iPhone: tap the Share button and then "Add to Home Screen".');
                }
            });
        }

        // Also show the sidebar button if it exists
        if (sidebarBtn) {
            sidebarBtn.classList.remove('hidden');
            sidebarBtn.addEventListener('click', (e) => {
                e.preventDefault();
                if (typeof openPwaInstallGuide === 'function') {
                    openPwaInstallGuide();
                }
            });
        }
    }

    window.addEventListener('appinstalled', (evt) => {
        console.log('EduBasic was installed');
        const elementsToHide = [installBtn, installBanner, iosBanner, sidebarBtn];
        elementsToHide.forEach(el => {
            if (el) el.classList.add('hidden');
        });
        
        const triggers = document.querySelectorAll('.pwa-install-trigger');
        triggers.forEach(el => el.classList.add('hidden'));

        if (typeof closePwaInstallGuide === 'function') closePwaInstallGuide();
    });
})();
