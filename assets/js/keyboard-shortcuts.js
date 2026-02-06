/**
 * Keyboard Shortcuts
 * Global keyboard shortcuts for power users
 */

class KeyboardShortcuts {
    constructor() {
        this.shortcuts = {
            // Navigation
            'g d': { action: () => this.navigate('dashboard'), description: 'Go to Dashboard', category: 'Navigation' },
            'g c': { action: () => this.navigate('courses'), description: 'Go to Courses', category: 'Navigation' },
            'g p': { action: () => this.navigate('profile'), description: 'Go to Profile', category: 'Navigation' },
            'g n': { action: () => this.navigate('notifications'), description: 'Go to Notifications', category: 'Navigation' },

            // Search & Actions
            '/': { action: () => this.focusSearch(), description: 'Focus Search', category: 'Actions' },
            'ctrl+k': { action: () => this.focusSearch(), description: 'Quick Search', category: 'Actions' },
            'ctrl+/': { action: () => this.showHelp(), description: 'Show Shortcuts', category: 'Help' },
            '?': { action: () => this.showHelp(), description: 'Show Help', category: 'Help' },

            // UI Controls
            'esc': { action: () => this.closeModals(), description: 'Close Modals/Dialogs', category: 'UI' },
            't': { action: () => this.toggleTheme(), description: 'Toggle Dark Mode', category: 'UI' },

            // Admin shortcuts (only for admins)
            'g a': { action: () => this.navigate('admin'), description: 'Go to Admin Panel', category: 'Admin', adminOnly: true },
            'g u': { action: () => this.navigate('users'), description: 'Go to Users', category: 'Admin', adminOnly: true }
        };

        this.sequenceKeys = '';
        this.sequenceTimeout = null;
        this.enabled = true;
        this.userRole = this.getUserRole();

        this.init();
    }

    /**
     * Initialize keyboard shortcuts
     */
    init() {
        document.addEventListener('keydown', (e) => this.handleKeyPress(e));
        this.createHelpModal();

        // Add visual indicator
        this.addShortcutIndicator();
    }

    /**
     * Get user role from session
     */
    getUserRole() {
        // Try to get from meta tag or global variable
        const metaRole = document.querySelector('meta[name="user-role"]');
        if (metaRole) {
            return metaRole.getAttribute('content');
        }
        return window.userRole || 'student';
    }

    /**
     * Handle key press events
     */
    handleKeyPress(e) {
        if (!this.enabled) return;

        // Ignore if typing in input fields
        const activeElement = document.activeElement;
        const isInputField = ['INPUT', 'TEXTAREA', 'SELECT'].includes(activeElement.tagName);
        const isContentEditable = activeElement.isContentEditable;

        if (isInputField || isContentEditable) {
            // Allow Ctrl+K even in input fields
            if (e.ctrlKey && e.key === 'k') {
                e.preventDefault();
                this.focusSearch();
            }
            return;
        }

        const key = this.getKeyCombo(e);

        // Handle single-key shortcuts
        if (this.shortcuts[key]) {
            if (this.canExecute(this.shortcuts[key])) {
                e.preventDefault();
                this.shortcuts[key].action();
            }
            return;
        }

        // Handle sequence shortcuts (like "g d")
        if (key.length === 1 && !e.ctrlKey && !e.metaKey && !e.altKey) {
            clearTimeout(this.sequenceTimeout);
            this.sequenceKeys += key;

            // Check if sequence matches
            if (this.shortcuts[this.sequenceKeys]) {
                if (this.canExecute(this.shortcuts[this.sequenceKeys])) {
                    e.preventDefault();
                    this.shortcuts[this.sequenceKeys].action();
                }
                this.sequenceKeys = '';
            } else {
                // Reset sequence after 1 second
                this.sequenceTimeout = setTimeout(() => {
                    this.sequenceKeys = '';
                }, 1000);
            }
        }
    }

    /**
     * Get key combination string
     */
    getKeyCombo(e) {
        const parts = [];
        if (e.ctrlKey || e.metaKey) parts.push('ctrl');
        if (e.shiftKey) parts.push('shift');
        if (e.altKey) parts.push('alt');

        const key = e.key.toLowerCase();
        if (key !== 'control' && key !== 'shift' && key !== 'alt' && key !== 'meta') {
            parts.push(key);
        }

        return parts.join('+');
    }

    /**
     * Check if shortcut can be executed
     */
    canExecute(shortcut) {
        if (shortcut.adminOnly && this.userRole !== 'admin') {
            return false;
        }
        return true;
    }

    /**
     * Navigate to a page
     */
    navigate(page) {
        const basePath = this.getBasePath();
        const role = this.userRole;

        const routes = {
            'dashboard': `${basePath}${role}/dashboard.php`,
            'courses': `${basePath}${role}/courses.php`,
            'profile': `${basePath}${role}/profile.php`,
            'notifications': `${basePath}${role}/notifications.php`,
            'admin': `${basePath}admin/dashboard.php`,
            'users': `${basePath}admin/users.php`
        };

        if (routes[page]) {
            window.location.href = routes[page];
        }
    }

    /**
     * Get base path
     */
    getBasePath() {
        const metaBase = document.querySelector('meta[name="base-path"]');
        if (metaBase) {
            return metaBase.getAttribute('content');
        }
        return '/';
    }

    /**
     * Focus search input
     */
    focusSearch() {
        const searchInputs = [
            document.getElementById('global-search'),
            document.querySelector('input[type="search"]'),
            document.querySelector('input[placeholder*="Search"]'),
            document.querySelector('.search-input')
        ];

        for (const input of searchInputs) {
            if (input) {
                input.focus();
                input.select();
                return;
            }
        }

        console.log('No search input found');
    }

    /**
     * Toggle theme
     */
    toggleTheme() {
        if (window.EduTheme && typeof window.EduTheme.toggle === 'function') {
            window.EduTheme.toggle(true);
            return;
        }
        if (typeof window.__eduApplyTheme === 'function') {
            const current = document.documentElement.getAttribute('data-theme') === 'dark' ? 'dark' : 'light';
            const next = current === 'dark' ? 'light' : 'dark';
            window.__eduApplyTheme(next, true);
            return;
        }
        if (window.themeSwitcher) {
            window.themeSwitcher.toggle();
        }
    }

    /**
     * Close all modals
     */
    closeModals() {
        // Close all elements with .modal class
        document.querySelectorAll('.modal, [role="dialog"]').forEach(modal => {
            modal.classList.add('hidden');
            modal.classList.remove('visible');
        });

        // Close dropdowns
        document.querySelectorAll('.dropdown-menu').forEach(dropdown => {
            dropdown.classList.add('hidden');
        });

        // Close help modal
        const helpModal = document.getElementById('keyboard-shortcuts-modal');
        if (helpModal) {
            helpModal.classList.add('hidden');
        }
    }

    /**
     * Show help modal
     */
    showHelp() {
        const modal = document.getElementById('keyboard-shortcuts-modal');
        if (modal) {
            modal.classList.remove('hidden');
        }
    }

    /**
     * Create help modal
     */
    createHelpModal() {
        const modal = document.createElement('div');
        modal.id = 'keyboard-shortcuts-modal';
        modal.className = 'fixed inset-0 bg-black bg-opacity-50 hidden z-50 flex items-center justify-center p-4';
        modal.style.display = 'none';

        // Group shortcuts by category
        const categories = {};
        Object.entries(this.shortcuts).forEach(([key, data]) => {
            if (!this.canExecute(data)) return;

            const category = data.category || 'Other';
            if (!categories[category]) {
                categories[category] = [];
            }
            categories[category].push({ key, ...data });
        });

        const categoriesHTML = Object.entries(categories).map(([category, shortcuts]) => `
            <div class="mb-6">
                <h3 class="text-sm font-semibold text-gray-500 uppercase mb-3">${category}</h3>
                <div class="space-y-2">
                    ${shortcuts.map(s => `
                        <div class="flex items-center justify-between py-2">
                            <span class="text-gray-700">${s.description}</span>
                            <kbd class="px-2 py-1 text-xs font-semibold text-gray-800 bg-gray-100 border border-gray-300 rounded">${this.formatKey(s.key)}</kbd>
                        </div>
                    `).join('')}
                </div>
            </div>
        `).join('');

        modal.innerHTML = `
            <div class="bg-white rounded-lg shadow-xl max-w-2xl w-full max-h-[80vh] overflow-hidden">
                <div class="p-6 border-b border-gray-200 flex items-center justify-between">
                    <h2 class="text-2xl font-bold text-gray-900">Keyboard Shortcuts</h2>
                    <button onclick="document.getElementById('keyboard-shortcuts-modal').classList.add('hidden')" 
                            class="text-gray-400 hover:text-gray-600">
                        <i class="fas fa-times text-xl"></i>
                    </button>
                </div>
                <div class="p-6 overflow-y-auto max-h-[60vh]">
                    ${categoriesHTML}
                </div>
                <div class="p-4 bg-gray-50 border-t border-gray-200 text-center">
                    <p class="text-sm text-gray-600">Press <kbd class="px-2 py-1 text-xs font-semibold bg-gray-100 border border-gray-300 rounded">ESC</kbd> or <kbd class="px-2 py-1 text-xs font-semibold bg-gray-100 border border-gray-300 rounded">?</kbd> to close</p>
                </div>
            </div>
        `;

        // Click outside to close
        modal.addEventListener('click', (e) => {
            if (e.target === modal) {
                modal.classList.add('hidden');
            }
        });

        // Show/hide with display
        const observer = new MutationObserver((mutations) => {
            mutations.forEach((mutation) => {
                if (mutation.attributeName === 'class') {
                    modal.style.display = modal.classList.contains('hidden') ? 'none' : 'flex';
                }
            });
        });
        observer.observe(modal, { attributes: true });

        document.body.appendChild(modal);
    }

    /**
     * Format key for display
     */
    formatKey(key) {
        return key
            .replace('ctrl+', '⌃ ')
            .replace('shift+', '⇧ ')
            .replace('alt+', '⌥ ')
            .toUpperCase();
    }

    /**
     * Add shortcut indicator
     */
    addShortcutIndicator() {
        // Add a small indicator in the footer or corner
        const indicator = document.createElement('button');
        indicator.className = 'fixed bottom-4 right-4 bg-gray-800 text-white px-3 py-2 rounded-lg shadow-lg hover:bg-gray-700 transition-colors text-sm z-40';
        indicator.innerHTML = '<i class="fas fa-keyboard mr-2"></i>Shortcuts: ?';
        indicator.onclick = () => this.showHelp();

        // Only show on desktop
        if (window.innerWidth >= 768) {
            document.body.appendChild(indicator);
        }
    }

    /**
     * Enable shortcuts
     */
    enable() {
        this.enabled = true;
    }

    /**
     * Disable shortcuts
     */
    disable() {
        this.enabled = false;
    }

    /**
     * Add custom shortcut
     */
    addShortcut(key, action, description, category = 'Custom') {
        this.shortcuts[key] = { action, description, category };
    }

    /**
     * Remove shortcut
     */
    removeShortcut(key) {
        delete this.shortcuts[key];
    }
}

// Initialize on page load
if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', () => {
        window.keyboardShortcuts = new KeyboardShortcuts();
    });
} else {
    window.keyboardShortcuts = new KeyboardShortcuts();
}

// Export
if (typeof module !== 'undefined' && module.exports) {
    module.exports = KeyboardShortcuts;
}
