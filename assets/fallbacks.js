// Fallback JavaScript functions for when CDN resources fail to load

// Basic modal functionality fallback
window.showModal = window.showModal || function (content, title) {
    const modal = document.createElement('div');
    modal.style.cssText = `
        position: fixed; top: 0; left: 0; width: 100%; height: 100%;
        background: rgba(0,0,0,0.5); z-index: 10000; display: flex;
        align-items: center; justify-content: center;
    `;

    modal.innerHTML = `
        <div style="background: white; padding: 20px; border-radius: 8px; max-width: 500px; width: 90%;">
            <h3 style="margin: 0 0 16px 0;">${title || 'Message'}</h3>
            <div>${content}</div>
            <button onclick="this.closest('div').parentElement.remove()"
                    style="margin-top: 16px; padding: 8px 16px; background: #007bff; color: white; border: none; border-radius: 4px; cursor: pointer;">
                Close
            </button>
        </div>
    `;

    document.body.appendChild(modal);
};

// Basic AJAX fallback using modern fetch() API
window.ajaxRequest = window.ajaxRequest || function (url, options) {
    options = options || {};

    const fetchOptions = {
        method: options.method || 'GET',
        headers: {
            'Content-Type': 'application/json',
            'X-Requested-With': 'XMLHttpRequest'
        }
    };

    if (options.data) {
        fetchOptions.body = JSON.stringify(options.data);
    }

    fetch(url, fetchOptions)
        .then(response => {
            if (!response.ok) {
                throw new Error(`HTTP error! status: ${response.status}`);
            }
            return response.text();
        })
        .then(text => {
            if (options.success) {
                try {
                    const response = JSON.parse(text);
                    options.success(response);
                } catch (e) {
                    options.success(text);
                }
            }
        })
        .catch(error => {
            if (options.error) {
                options.error(error);
            }
        });
};

// Basic form validation fallback
window.validateForm = window.validateForm || function (form) {
    const required = form.querySelectorAll('[required]');
    let valid = true;

    required.forEach(field => {
        if (!field.value.trim()) {
            field.style.borderColor = 'red';
            valid = false;
        } else {
            field.style.borderColor = '#ccc';
        }
    });

    return valid;
};

// Basic local storage fallback
window.storageGet = window.storageGet || function (key, defaultValue) {
    try {
        const value = localStorage.getItem(key);
        return value ? JSON.parse(value) : defaultValue;
    } catch (e) {
        return defaultValue;
    }
};

window.storageSet = window.storageSet || function (key, value) {
    try {
        localStorage.setItem(key, JSON.stringify(value));
        return true;
    } catch (e) {
        return false;
    }
};

// Progress tracking fallback
window.updateProgress = window.updateProgress || function (courseId, progress) {
    const progressBar = document.querySelector('.progress-fill');
    if (progressBar) {
        progressBar.style.width = progress + '%';
    }

    // Store progress locally
    storageSet('course_' + courseId + '_progress', progress);
};

// Notification system fallback
window.showNotification = window.showNotification || function (message, type) {
    type = type || 'info';

    const notification = document.createElement('div');
    notification.className = 'alert alert-' + type;
    notification.textContent = message;

    // Remove any existing notifications
    const existing = document.querySelector('.alert');
    if (existing) {
        existing.remove();
    }

    // Add to page
    const container = document.querySelector('body > div') || document.body;
    container.insertBefore(notification, container.firstChild);

    // Auto-remove after 5 seconds
    setTimeout(() => {
        if (notification.parentNode) {
            notification.remove();
        }
    }, 5000);
};

// Console polyfill for older browsers
window.console = window.console || {
    log: function () { },
    warn: function () { },
    error: function () { },
    info: function () { }
};
