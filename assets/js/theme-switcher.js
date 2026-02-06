/**
 * Theme Switcher
 * Manages light/dark theme toggle with localStorage persistence
 */

class ThemeSwitcher {
    constructor() {
        this.storageKey = 'edu-platform-theme';
        this.theme = this.getStoredTheme() || this.getSystemTheme();
        this.init();
    }

    /**
     * Initialize theme switcher
     */
    init() {
        this.applyTheme(this.theme);
        this.createToggleButton();
        this.listenForSystemChanges();
    }

    /**
     * Get stored theme from localStorage
     */
    getStoredTheme() {
        try {
            return localStorage.getItem(this.storageKey);
        } catch (e) {
            console.warn('localStorage not available:', e);
            return null;
        }
    }

    /**
     * Get system theme preference
     */
    getSystemTheme() {
        if (window.matchMedia && window.matchMedia('(prefers-color-scheme: dark)').matches) {
            return 'dark';
        }
        return 'light';
    }

    /**
     * Apply theme to document
     */
    applyTheme(theme) {
        document.documentElement.setAttribute('data-theme', theme);
        this.theme = theme;

        try {
            localStorage.setItem(this.storageKey, theme);
        } catch (e) {
            console.warn('Could not save theme preference:', e);
        }

        // Update button icon if it exists
        this.updateButtonIcon();

        // Dispatch custom event for other components
        window.dispatchEvent(new CustomEvent('themechange', { detail: { theme } }));
    }

    /**
     * Toggle between light and dark themes
     */
    toggle() {
        const newTheme = this.theme === 'light' ? 'dark' : 'light';
        this.applyTheme(newTheme);

        // Add animation class
        document.body.classList.add('theme-transitioning');
        setTimeout(() => {
            document.body.classList.remove('theme-transitioning');
        }, 300);
    }

    /**
     * Create toggle button and add to header
     */
    createToggleButton() {
        // Check if button already exists
        if (document.getElementById('theme-toggle')) {
            return;
        }

        // Create desktop button
        const button = document.createElement('button');
        button.id = 'theme-toggle';
        button.className = 'theme-toggle-btn relative p-2 text-gray-600 hover:text-gray-900 focus:outline-none focus:ring-2 focus:ring-blue-500 rounded-lg transition-colors';
        button.setAttribute('aria-label', 'Toggle theme');
        button.setAttribute('title', 'Toggle dark/light mode');

        this.updateButtonIcon(button);

        button.addEventListener('click', () => this.toggle());

        // Try to add next to notifications button (desktop)
        const notificationsButton = document.getElementById('notifications-button');
        if (notificationsButton && notificationsButton.parentElement) {
            // Insert before notifications button
            notificationsButton.parentElement.insertBefore(button, notificationsButton);
        } else {
            // Fallback: try header actions
            const headerActions = document.querySelector('.header-actions');
            if (headerActions) {
                headerActions.insertBefore(button, headerActions.firstChild);
            }
        }

        // Create mobile button
        const mobileButton = document.createElement('button');
        mobileButton.id = 'mobile-theme-toggle';
        mobileButton.className = 'theme-toggle-btn md:hidden p-3 rounded-lg text-gray-600 hover:text-gray-800 hover:bg-gray-100 focus:outline-none focus:ring-2 focus:ring-blue-500 transition-all duration-200';
        mobileButton.setAttribute('aria-label', 'Toggle theme');
        mobileButton.setAttribute('title', 'Toggle dark/light mode');

        this.updateButtonIcon(mobileButton);

        mobileButton.addEventListener('click', () => this.toggle());

        // Try to add next to mobile notifications button
        const mobileNotificationsButton = document.getElementById('mobile-notifications-button');
        if (mobileNotificationsButton && mobileNotificationsButton.parentElement) {
            // Insert before mobile notifications button
            mobileNotificationsButton.parentElement.insertBefore(mobileButton, mobileNotificationsButton);
        }
    }

    /**
     * Update button icon based on current theme
     */
    updateButtonIcon(button = null) {
        const icon = this.theme === 'dark'
            ? '<i class="fas fa-sun"></i>'
            : '<i class="fas fa-moon"></i>';

        const ariaLabel = `Switch to ${this.theme === 'dark' ? 'light' : 'dark'} mode`;

        if (button) {
            // Update specific button
            button.innerHTML = icon;
            button.setAttribute('aria-label', ariaLabel);
        } else {
            // Update all theme toggle buttons
            const desktopBtn = document.getElementById('theme-toggle');
            const mobileBtn = document.getElementById('mobile-theme-toggle');

            if (desktopBtn) {
                desktopBtn.innerHTML = icon;
                desktopBtn.setAttribute('aria-label', ariaLabel);
            }

            if (mobileBtn) {
                mobileBtn.innerHTML = icon;
                mobileBtn.setAttribute('aria-label', ariaLabel);
            }
        }
    }

    /**
     * Listen for system theme changes
     */
    listenForSystemChanges() {
        if (!window.matchMedia) return;

        const darkModeQuery = window.matchMedia('(prefers-color-scheme: dark)');

        // Modern browsers
        if (darkModeQuery.addEventListener) {
            darkModeQuery.addEventListener('change', (e) => {
                // Only auto-switch if user hasn't manually set a preference
                if (!this.getStoredTheme()) {
                    this.applyTheme(e.matches ? 'dark' : 'light');
                }
            });
        }
        // Older browsers
        else if (darkModeQuery.addListener) {
            darkModeQuery.addListener((e) => {
                if (!this.getStoredTheme()) {
                    this.applyTheme(e.matches ? 'dark' : 'light');
                }
            });
        }
    }

    /**
     * Get current theme
     */
    getCurrentTheme() {
        return this.theme;
    }

    /**
     * Set specific theme
     */
    setTheme(theme) {
        if (theme === 'light' || theme === 'dark') {
            this.applyTheme(theme);
        }
    }
}

// Initialize theme switcher when DOM is ready
if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', () => {
        window.themeSwitcher = new ThemeSwitcher();
    });
} else {
    window.themeSwitcher = new ThemeSwitcher();
}

// Export for use in other scripts
if (typeof module !== 'undefined' && module.exports) {
    module.exports = ThemeSwitcher;
}
