/**
 * Course Template JavaScript
 * Handles course interactions and completion marking
 */

(function () {
    const safeGet = (key) => {
        try {
            return localStorage.getItem(key);
        } catch (e) {
            return null;
        }
    };

    const safeSet = (key, value) => {
        try {
            localStorage.setItem(key, value);
        } catch (e) {
        }
    };

    const html = document.documentElement;

    const existing = safeGet('theme');
    if (!existing) {
        const legacy = safeGet('edu-platform-theme');
        if (legacy === 'dark' || legacy === 'light') {
            safeSet('theme', legacy);
        }
    }

    const resolveTheme = () => {
        const t = safeGet('theme');
        if (t === 'dark' || t === 'light') {
            return t;
        }
        return (window.matchMedia && window.matchMedia('(prefers-color-scheme: dark)').matches) ? 'dark' : 'light';
    };

    window.__eduApplyTheme = function (theme, persist = true) {
        const next = (theme === 'dark' || theme === 'light') ? theme : resolveTheme();
        html.setAttribute('data-theme', next);
        if (next === 'dark') {
            html.classList.add('dark');
        } else {
            html.classList.remove('dark');
        }
        if (persist) {
            safeSet('theme', next);
        }
        try {
            window.dispatchEvent(new CustomEvent('themechange', { detail: { theme: next } }));
        } catch (e) {
        }
    };

    window.__eduApplyTheme(resolveTheme(), false);
})();

document.addEventListener('DOMContentLoaded', function () {
    // Initialize course functionality
    initializeCourse();
});

function initializeCourse() {
    // Set up event listeners for course actions
    const head = document.head || document.getElementsByTagName('head')[0];

    if (head && !document.querySelector('link[data-edu-dark-mode="1"]')) {
        const link = document.createElement('link');
        link.rel = 'stylesheet';
        link.href = window.location.pathname.includes('/courses/')
            ? '../../assets/css/dark-mode.css'
            : '../assets/css/dark-mode.css';
        link.setAttribute('data-edu-dark-mode', '1');
        head.appendChild(link);

        if (!document.getElementById('edu-course-template-dark-overrides')) {
            const style = document.createElement('style');
            style.id = 'edu-course-template-dark-overrides';
            style.textContent = `
[data-theme="dark"] body{background:#0b1220!important;color:#e5e7eb!important}
[data-theme="dark"] .course-content{background:#1e293b!important;color:#e5e7eb!important;box-shadow:0 4px 6px -1px rgba(0,0,0,.35)!important}
[data-theme="dark"] .course-content h1,[data-theme="dark"] .course-content h2,[data-theme="dark"] .course-content h3,[data-theme="dark"] .course-content h4,[data-theme="dark"] .course-content h5,[data-theme="dark"] .course-content h6{color:#f9fafb!important}
[data-theme="dark"] .course-content p,[data-theme="dark"] .course-content li{color:#cbd5e1!important}
[data-theme="dark"] .course-content blockquote{color:#cbd5e1!important;border-left-color:#60a5fa!important}
[data-theme="dark"] .course-content code,[data-theme="dark"] .course-content pre{background:#0f172a!important;color:#e2e8f0!important}
[data-theme="dark"] .course-content table{box-shadow:none!important}
[data-theme="dark"] .course-content th{background:#111827!important;color:#e5e7eb!important}
[data-theme="dark"] .course-content td,[data-theme="dark"] .course-content th{border-bottom:1px solid #334155!important}
`;
            head.appendChild(style);
        }
    }

    if (!document.getElementById('course-theme-toggle')) {
        const btn = document.createElement('button');
        btn.id = 'course-theme-toggle';
        btn.type = 'button';
        btn.setAttribute('aria-label', 'Toggle Theme');
        btn.style.cssText = [
            'position:fixed',
            'right:20px',
            'bottom:20px',
            'width:50px',
            'height:50px',
            'border-radius:50%',
            'display:flex',
            'align-items:center',
            'justify-content:center',
            'z-index:2100',
            'cursor:pointer',
            'border:1px solid var(--border-color)',
            'background:var(--bg-secondary)',
            'color:var(--text-primary)',
            'box-shadow:0 4px 12px rgba(0,0,0,0.25)',
            'transition:transform .2s ease'
        ].join(';');

        const renderIcon = () => {
            const isDark = document.documentElement.getAttribute('data-theme') === 'dark';
            btn.innerHTML = '<i class="fas fa-' + (isDark ? 'sun' : 'moon') + '"></i>';
        };

        renderIcon();

        btn.addEventListener('click', function () {
            const isDark = document.documentElement.getAttribute('data-theme') === 'dark';
            const next = isDark ? 'light' : 'dark';
            if (typeof window.__eduApplyTheme === 'function') {
                window.__eduApplyTheme(next, true);
            } else {
                document.documentElement.setAttribute('data-theme', next);
                if (next === 'dark')
                    document.documentElement.classList.add('dark');
                else
                    document.documentElement.classList.remove('dark');
                try {
                    localStorage.setItem('theme', next);
                } catch (e) {
                }
            }
            renderIcon();
        });

        window.addEventListener('themechange', renderIcon);

        btn.addEventListener('mouseenter', function () {
            btn.style.transform = 'scale(1.08)';
        });
        btn.addEventListener('mouseleave', function () {
            btn.style.transform = 'scale(1)';
        });

        document.body.appendChild(btn);
    }

    const completeBtn = document.querySelector('.btn-primary');
    if (completeBtn && window.COURSE_ID) {
        completeBtn.addEventListener('click', function () {
            markCourseComplete(window.COURSE_ID);
            markCourseComplete(window.COURSE_ID);
        });
    }

    // Add smooth scrolling for anchor links
    const anchorLinks = document.querySelectorAll('a[href^="#"]');
    anchorLinks.forEach(link => {
        link.addEventListener('click', function (e) {
            const targetId = this.getAttribute('href').substring(1);
            const targetElement = document.getElementById(targetId);

            if (targetElement) {
                e.preventDefault();
                targetElement.scrollIntoView({
                    behavior: 'smooth',
                    block: 'start'
                });
            }
        });
    });

    // Add loading states for interactive elements
    const interactiveElements = document.querySelectorAll('a, button, .btn');
    interactiveElements.forEach(element => {
        element.addEventListener('click', function () {
            if (this.tagName === 'BUTTON' || this.classList.contains('btn')) {
                this.classList.add('loading');
                this.disabled = true;

                // Re-enable after a short delay to prevent double-clicks
                setTimeout(() => {
                    this.classList.remove('loading');
                    this.disabled = false;
                }, 1000);
            }
        });
    });
}

/**
 * Mark course as completed
 */
function markCourseComplete(courseId) {
    if (!courseId) {
        showNotification('Course ID not found', 'error');
        return;
    }

    // Get CSRF token
    const csrfToken = getCsrfToken();
    if (!csrfToken) {
        showNotification('Security token not found. Please refresh the page.', 'error');
        return;
    }

    // Show loading state
    const completeBtn = document.querySelector('.btn-primary');
    if (completeBtn) {
        completeBtn.disabled = true;
        completeBtn.innerHTML = '<span class="spinner"></span> Completing...';
    }

    // Prepare form data
    const formData = new FormData();
    formData.append('course_id', courseId);
    formData.append('csrf_token', csrfToken);

    // Send request - use relative path for XAMPP compatibility
    const updateProgressPath = window.location.pathname.includes('/courses/')
        ? '../../student/update_progress.php'
        : '../student/update_progress.php';

    fetch(updateProgressPath, {
        method: 'POST',
        body: formData,
        headers: {
            'X-Requested-With': 'XMLHttpRequest'
        }
    })
        .then(response => {
            if (!response.ok) {
                throw new Error('Network response was not ok');
            }
            return response.json();
        })
        .then(data => {
            if (data.success) {
                showNotification('Course completed successfully!', 'success');

                // Update button state
                if (completeBtn) {
                    completeBtn.innerHTML = '✓ Completed';
                    completeBtn.classList.remove('btn-primary');
                    completeBtn.classList.add('btn-success');
                    completeBtn.disabled = true;
                }

                setTimeout(() => {
                    const coursesPath = window.location.pathname.includes('/courses/')
                        ? '../../student/courses.php'
                        : '../student/courses.php';
                    window.location.href = coursesPath;
                }, 2000);

            } else {
                throw new Error(data.message || 'Failed to complete course');
            }
        })
        .catch(error => {
            console.error('Error:', error);
            showNotification('Error: ' + error.message, 'error');

            // Reset button state
            if (completeBtn) {
                completeBtn.disabled = false;
                completeBtn.innerHTML = 'Mark as Complete';
            }
        });
}

/**
 * Get CSRF token from meta tag or form
 */
function getCsrfToken() {
    // Try to get from meta tag first
    const metaToken = document.querySelector('meta[name="csrf-token"]');
    if (metaToken) {
        return metaToken.getAttribute('content');
    }

    // Try to get from hidden input
    const hiddenToken = document.querySelector('input[name="csrf_token"]');
    if (hiddenToken) {
        return hiddenToken.value;
    }

    // Try to get from session (fallback)
    if (typeof window.csrfToken !== 'undefined') {
        return window.csrfToken;
    }

    return null;
}

/**
 * Show notification to user
 */
function showNotification(message, type = 'info') {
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
        <span class="notification-message">${message}</span>
    `;

    // Add to page
    document.body.appendChild(notification);

    // Add CSS if not already present
    if (!document.querySelector('#notification-styles')) {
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

            .spinner {
                display: inline-block;
                width: 1rem;
                height: 1rem;
                border: 2px solid currentColor;
                border-radius: 50%;
                border-right-color: transparent;
                animation: spin 1s linear infinite;
            }

            @keyframes spin {
                to {
                    transform: rotate(360deg);
                }
            }

            .btn.loading {
                opacity: 0.7;
                cursor: not-allowed;
            }

            .btn-success {
                background: #10b981 !important;
                color: white !important;
            }
        `;
        document.head.appendChild(styles);
    }

    // Auto-hide after 5 seconds
    setTimeout(() => {
        notification.style.animation = 'slideOut 0.3s ease-in';
        setTimeout(() => {
            if (notification.parentNode) {
                notification.parentNode.removeChild(notification);
            }
        }, 300);
    }, 5000);
}

// Add slideOut animation
if (!document.querySelector('#notification-slideout')) {
    const slideOutStyle = document.createElement('style');
    slideOutStyle.id = 'notification-slideout';
    slideOutStyle.textContent = `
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
    document.head.appendChild(slideOutStyle);
}

// Export functions for global access
window.markCourseComplete = markCourseComplete;
window.showNotification = showNotification;
