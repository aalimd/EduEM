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
        // Show iOS specific "Add to Home Screen" instructions
        if (iosBanner) iosBanner.classList.remove('hidden');
        // We can also show the sidebar button but with a different action (showing instructions)
        if (installBtn) {
            installBtn.classList.remove('hidden');
            installBtn.addEventListener('click', () => {
                if (iosBanner) {
                    iosBanner.classList.remove('hidden');
                    iosBanner.scrollIntoView({ behavior: 'smooth' });
                } else {
                    alert('To install this app on your iPhone: tap the Share button and then "Add to Home Screen".');
                }
            });
        }
    }

    window.addEventListener('appinstalled', (evt) => {
        console.log('EduBasic was installed');
        if (installBtn) installBtn.classList.add('hidden');
        if (installBanner) installBanner.classList.add('hidden');
        if (iosBanner) iosBanner.classList.add('hidden');
    });
})();
