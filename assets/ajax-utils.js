/**
 * Shared AJAX Utility Functions
 * Provides secure, standardized AJAX operations with CSRF protection
 */

/**
 * Get CSRF token from multiple possible sources
 * @returns {string|null} CSRF token or null if not found
 */
function getCsrfToken() {
    // Try meta tag first (recommended approach)
    const metaToken = document.querySelector('meta[name="csrf-token"]');
    if (metaToken) {
        return metaToken.getAttribute('content');
    }

    // Try hidden input field
    const hiddenToken = document.querySelector('input[name="csrf_token"]');
    if (hiddenToken) {
        return hiddenToken.value;
    }

    // Try global variable (fallback)
    if (typeof window.csrfToken !== 'undefined') {
        return window.csrfToken;
    }

    console.error('CSRF token not found! Please ensure token is available.');
    return null;
}

/**
 * Secure fetch wrapper with automatic CSRF token injection
 * @param {string} url - The URL to fetch
 * @param {Object} options - Fetch options
 * @returns {Promise} Promise resolving to parsed JSON response
 */
function secureFetch(url, options = {}) {
    // Add CSRF token to POST requests
    if (options.method === 'POST' && options.body instanceof FormData) {
        const token = getCsrfToken();
        if (token) {
            options.body.append('csrf_token', token);
        } else {
            console.warn('CSRF token not found - request may fail');
        }
    }

    // Add standard headers
    options.headers = {
        ...options.headers,
        'X-Requested-With': 'XMLHttpRequest'
    };

    // Perform fetch with error handling
    return fetch(url, options)
        .then(response => {
            // Check if response is ok
            if (!response.ok) {
                throw new Error(`HTTP ${response.status}: ${response.statusText}`);
            }

            // Parse JSON
            return response.json();
        })
        .catch(error => {
            console.error('Fetch error:', error);
            throw error;
        });
}

/**
 * Show notification to user
 * @param {string} message - Message to display
 * @param {string} type - Notification type (success, error, warning, info)
 * @param {number} duration - Duration in milliseconds (default: 5000)
 */
function showNotification(message, type = 'info', duration = 5000) {
    // Remove existing notifications
    const existingNotifications = document.querySelectorAll('.notification');
    existingNotifications.forEach(notification => notification.remove());

    // Create notification element
    const notification = document.createElement('div');
    notification.className = `notification notification-${type}`;

    // Set icon based on type
    const icons = {
        success: '✓',
        error: '✕',
        warning: '⚠',
        info: 'ℹ'
    };

    notification.innerHTML = `
        <span class="notification-icon">${icons[type] || icons.info}</span>
        <span class="notification-message">${escapeHtml(message)}</span>
    `;

    // Add to page
    document.body.appendChild(notification);

    // Add CSS if not already present
    if (!document.querySelector('#notification-styles')) {
        addNotificationStyles();
    }

    // Auto-hide after duration
    setTimeout(() => {
        notification.style.animation = 'slideOut 0.3s ease-in';
        setTimeout(() => {
            if (notification.parentNode) {
                notification.parentNode.removeChild(notification);
            }
        }, 300);
    }, duration);
}

/**
 * Escape HTML to prevent XSS
 * @param {string} text - Text to escape
 * @returns {string} Escaped text
 */
function escapeHtml(text) {
    const div = document.createElement('div');
    div.textContent = text;
    return div.innerHTML;
}

/**
 * Add notification styles to page
 */
function addNotificationStyles() {
    const styles = document.createElement('style');
    styles.id = 'notification-styles';
    styles.textContent = `
        .notification {
            position: fixed;
            top: 20px;
            right: 20px;
            padding: 1rem 1.5rem;
            border-radius: 0.5rem;
            box-shadow: 0 10px 15px -3px rgba(0, 0, 0, 0.1);
            z-index: 10000;
            display: flex;
            align-items: center;
            gap: 0.75rem;
            font-family: system-ui, -apple-system, sans-serif;
            font-size: 0.875rem;
            font-weight: 500;
            animation: slideIn 0.3s ease-out;
            max-width: 400px;
        }
        
        .notification-success {
            background: #d1fae5;
            color: #065f46;
            border: 1px solid #a7f3d0;
        }
        
        .notification-error {
            background: #fee2e2;
            color: #991b1b;
            border: 1px solid #fecaca;
        }
        
        .notification-warning {
            background: #fef3c7;
            color: #92400e;
            border: 1px solid #fde68a;
        }
        
        .notification-info {
            background: #dbeafe;
            color: #1e40af;
            border: 1px solid #bfdbfe;
        }
        
        .notification-icon {
            font-weight: bold;
            font-size: 1.125rem;
        }
        
        @keyframes slideIn {
            from {
                transform: translateX(100%);
                opacity: 0;
            }
            to {
                transform: translateX(0);
                opacity: 1;
            }
        }
        
        @keyframes slideOut {
            from {
                transform: translateX(0);
                opacity: 1;
            }
            to {
                transform: translateX(100%);
                opacity: 0;
            }
        }
    `;
    document.head.appendChild(styles);
}

/**
 * Add loading state to button
 * @param {HTMLElement} button - Button element
 * @param {string} loadingText - Text to display while loading
 */
function setButtonLoading(button, loadingText = 'Loading...') {
    if (!button) return;

    button.disabled = true;
    button.dataset.originalText = button.innerHTML;
    button.innerHTML = `<span class="spinner"></span> ${loadingText}`;
    button.classList.add('loading');
}

/**
 * Remove loading state from button
 * @param {HTMLElement} button - Button element
 */
function removeButtonLoading(button) {
    if (!button) return;

    button.disabled = false;
    if (button.dataset.originalText) {
        button.innerHTML = button.dataset.originalText;
        delete button.dataset.originalText;
    }
    button.classList.remove('loading');
}

// Export functions for global use
window.getCsrfToken = getCsrfToken;
window.secureFetch = secureFetch;
window.showNotification = showNotification;
window.escapeHtml = escapeHtml;
window.setButtonLoading = setButtonLoading;
window.removeButtonLoading = removeButtonLoading;
