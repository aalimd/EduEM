/**
 * Enhanced Responsive Navigation and Touch Interactions
 * EM Edu Platform - Cross-device Compatibility
 * Version: 2.0
 */

(function () {
    const html = document.documentElement;

    const safeGet = (k) => {
        try {
            return localStorage.getItem(k);
        } catch (e) {
            return null;
        }
    };

    const safeSet = (k, v) => {
        try {
            localStorage.setItem(k, v);
        } catch (e) {
        }
    };

    const normalize = (t) => (t === 'dark' || t === 'light') ? t : null;
    const getSystem = () => (window.matchMedia && window.matchMedia('(prefers-color-scheme: dark)').matches) ? 'dark' : 'light';

    const getStored = () => {
        const t = normalize(safeGet('theme'));
        if (t) return t;
        const legacy = normalize(safeGet('edu-platform-theme'));
        if (legacy) {
            safeSet('theme', legacy);
            return legacy;
        }
        return null;
    };

    window.__eduApplyTheme = function (theme, persist = true) {
        // Prefer shared EduTheme when present, but always keep legacy .dark-mode in sync.
        if (window.EduTheme && typeof window.EduTheme.apply === 'function') {
            window.EduTheme.apply(theme, persist);
            const next = window.EduTheme.get ? window.EduTheme.get() : (html.getAttribute('data-theme') || 'light');
            const isDark = next === 'dark';
            html.classList.toggle('dark', isDark);
            html.classList.toggle('dark-mode', isDark);
            if (document.body) {
                document.body.classList.toggle('dark-mode', isDark);
                document.body.classList.toggle('dark', isDark);
            }
            return;
        }

        const next = normalize(theme) || getStored() || getSystem();
        const isDark = next === 'dark';
        html.setAttribute('data-theme', next);
        html.classList.toggle('dark', isDark);
        html.classList.toggle('dark-mode', isDark);
        html.style.colorScheme = next;

        if (document.body) {
            document.body.classList.toggle('dark-mode', isDark);
            document.body.classList.toggle('dark', isDark);
        }

        if (persist) {
            safeSet('theme', next);
            safeSet('edu-platform-theme', next);
        }

        try {
            window.dispatchEvent(new CustomEvent('themechange', { detail: { theme: next } }));
        } catch (e) {
        }
    };

    const initial = getStored() || getSystem();
    window.__eduApplyTheme(initial, false);

    if (window.matchMedia) {
        const systemTheme = window.matchMedia('(prefers-color-scheme: dark)');
        const handleSystemThemeChange = () => {
            if (!getStored()) {
                window.__eduApplyTheme(getSystem(), false);
            }
        };

        if (typeof systemTheme.addEventListener === 'function') {
            systemTheme.addEventListener('change', handleSystemThemeChange);
        } else if (typeof systemTheme.addListener === 'function') {
            systemTheme.addListener(handleSystemThemeChange);
        }
    }

    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', () => {
            window.__eduApplyTheme(getStored() || getSystem(), false);
        }, { once: true });
    }
})();

(function () {
    const head = document.head || document.getElementsByTagName('head')[0];
    if (!head || document.getElementById('edu-course-runtime-styles')) return;

    const style = document.createElement('style');
    style.id = 'edu-course-runtime-styles';
    style.textContent = `
        .quiz-option.disabled,
        .quiz-option[aria-disabled="true"] {
            pointer-events: none !important;
        }
    `;
    head.appendChild(style);
})();

(function () {
    const head = document.head || document.getElementsByTagName('head')[0];
    if (!head) return;

    const detectBasePath = () => {
        const s = document.currentScript || document.querySelector('script[src*="/assets/script.js"],script[src*="assets/script.js"]');
        const src = s && s.getAttribute ? s.getAttribute('src') : null;
        if (!src) return '/';
        try {
            const u = new URL(src, window.location.href);
            const p = u.pathname || '';
            const idx = p.indexOf('/assets/');
            if (idx >= 0) {
                const base = p.slice(0, idx + 1);
                return base || '/';
            }
        } catch (e) {
        }
        if (src.includes('/assets/')) {
            return src.split('/assets/')[0] + '/';
        }
        return '/';
    };

    const basePath = detectBasePath();

    const ensureCss = (key, href) => {
        if (document.querySelector('link[' + key + '="1"]')) return;
        const link = document.createElement('link');
        link.rel = 'stylesheet';
        link.href = href;
        link.setAttribute(key, '1');
        head.appendChild(link);
    };

    ensureCss('data-edu-dark-mode', basePath + 'assets/css/dark-mode.css');
    ensureCss('data-edu-course-compat', basePath + 'assets/css/course-theme-compat.css');
})();

const EDU_DEBUG_ENABLED = (() => {
    try {
        if (window.EDU_DEBUG === true) {
            return true;
        }

        const attr = document.documentElement?.getAttribute('data-edu-debug');
        return attr === 'true';
    } catch (e) {
        return false;
    }
})();

function eduDebugLog(...args) {
    if (EDU_DEBUG_ENABLED) {
        console.log(...args);
    }
}

function eduDebugWarn(...args) {
    if (EDU_DEBUG_ENABLED) {
        console.warn(...args);
    }
}

/**
 * CRITICAL: Global Fetch Interceptor for XAMPP Compatibility & AJAX Headers
 * This intercepts ALL fetch calls and:
 * 1. Fixes absolute paths like /student/ to relative paths
 * 2. Ensures X-Requested-With header is present for AJAX detection
 * This runs BEFORE any other code, ensuring all courses work correctly.
 */
(function () {
    'use strict';

    const originalFetch = window.fetch;

    window.fetch = function (url, options) {
        let fixedUrl = url;
        options = options || {};

        // Fix absolute paths that start with /student/, /admin/, /instructor/, /mentor/, /supervisor/, /auth/
        // These need to be made relative based on current page location
        if (typeof url === 'string' && url.startsWith('/') && !url.startsWith('//')) {
            const pathsToFix = ['/student/', '/admin/', '/instructor/', '/mentor/', '/supervisor/', '/auth/'];

            for (const pathPrefix of pathsToFix) {
                if (url.startsWith(pathPrefix)) {
                    // Determine the correct relative path based on current location
                    const currentPath = window.location.pathname;

                    if (currentPath.includes('/courses/')) {
                        // From courses/CourseName/index.php, we need ../..
                        fixedUrl = '../..' + url;
                    } else if (currentPath.includes('/student/') || currentPath.includes('/admin/') ||
                        currentPath.includes('/instructor/') || currentPath.includes('/mentor/') ||
                        currentPath.includes('/supervisor/') || currentPath.includes('/auth/')) {
                        // From portal directories, we need ..
                        fixedUrl = '..' + url;
                    } else {
                        // From root or unknown location, try relative (remove leading /)
                        fixedUrl = '.' + url;
                    }

                    eduDebugLog('[Fetch Interceptor] Fixed URL:', url, '->', fixedUrl);
                    break;
                }
            }
        }

        // CRITICAL: Ensure X-Requested-With header is present for server-side AJAX detection
        // This is needed because inline fetch calls in courses may not include this header
        if (typeof fixedUrl === 'string' && (fixedUrl.includes('update_progress.php') || fixedUrl.includes('.php'))) {
            // Merge headers, ensuring X-Requested-With is present
            const existingHeaders = options.headers || {};

            // Convert Headers object to plain object if needed
            let headersObj = {};
            if (existingHeaders instanceof Headers) {
                existingHeaders.forEach((value, key) => {
                    headersObj[key] = value;
                });
            } else {
                headersObj = { ...existingHeaders };
            }

            // Add X-Requested-With if not present
            if (!headersObj['X-Requested-With'] && !headersObj['x-requested-with']) {
                headersObj['X-Requested-With'] = 'XMLHttpRequest';
                eduDebugLog('[Fetch Interceptor] Added X-Requested-With header for:', fixedUrl);
            }

            options.headers = headersObj;
        }

        return originalFetch.call(this, fixedUrl, options);
    };

    eduDebugLog('[Fetch Interceptor] Initialized - will fix paths and add AJAX headers');
})();

/**
 * =====================================================
 * AUTOMATIC PROGRESS TRACKING SYSTEM
 * Tracks student progress as they navigate through slides
 * =====================================================
 */

// Global tracking variables
let _trackingCurrentSlide = 1;
let _trackingTotalSlides = 0;
let _viewedSlides = new Set();
let _trackingEnabled = true;
let _trackingDebounceTimer = null;

/**
 * Initialize slide tracking
 * Call this after DOM is loaded to count slides
 */
function initSlideTracking() {
    const slides = document.querySelectorAll('.slide');
    _trackingTotalSlides = slides.length;

    if (_trackingTotalSlides > 0) {
        eduDebugLog('[Progress Tracker] Initialized with', _trackingTotalSlides, 'slides');
        // Track the first slide as viewed
        trackSlideProgress(1);
    }
}

/**
 * Track slide progress with debouncing
 * This function can be called by course-specific navigation functions
 * @param {number} slideNumber - The slide number being viewed
 */
function trackSlideProgress(slideNumber) {
    // Skip if tracking disabled or invalid
    if (!_trackingEnabled || slideNumber <= 0 || _trackingTotalSlides <= 0) {
        return;
    }

    // Get course ID from multiple sources
    let courseId = window.COURSE_ID ||
        (typeof CURRENT_COURSE_ID !== 'undefined' ? CURRENT_COURSE_ID : null) ||
        window.CURRENT_COURSE_ID;

    // Try to get from CSS variable as fallback
    if (!courseId) {
        const cssVal = getComputedStyle(document.documentElement).getPropertyValue('--course-id');
        if (cssVal) {
            courseId = parseInt(cssVal.trim(), 10);
        }
    }

    if (!courseId || courseId <= 0) {
        // Not in a course page or course_id not set, skip tracking silently
        return;
    }

    // Update tracking current slide
    _trackingCurrentSlide = slideNumber;

    // Skip if already tracked this slide in this session
    if (_viewedSlides.has(slideNumber)) {
        return;
    }

    // Mark as viewed locally
    _viewedSlides.add(slideNumber);

    // Debounce server calls
    if (_trackingDebounceTimer) {
        clearTimeout(_trackingDebounceTimer);
    }

    _trackingDebounceTimer = setTimeout(() => {
        sendTrackingData(courseId, slideNumber);
    }, 500); // Wait 500ms before sending

    // Smart Complete Button Logic
    if (slideNumber === _trackingTotalSlides) {
        if (typeof showSmartCompleteButton === 'function') {
            showSmartCompleteButton();
        }
    }
}

/**
 * Send tracking data to server
 */
function sendTrackingData(courseId, slideNumber) {
    const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') ||
        (typeof CSRF_TOKEN !== 'undefined' ? CSRF_TOKEN : null);

    if (!csrfToken) {
        eduDebugWarn('[Progress Tracker] No CSRF token found');
        return;
    }

    // Determine correct path
    const trackPath = window.location.pathname.includes('/courses/')
        ? '../../student/track_progress.php'
        : '../student/track_progress.php';

    // Send tracking data
    fetch(trackPath, {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-Requested-With': 'XMLHttpRequest'
        },
        body: JSON.stringify({
            course_id: courseId,
            slide_id: slideNumber,
            total_slides: _trackingTotalSlides,
            csrf_token: csrfToken
        }),
        credentials: 'same-origin'
    })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                eduDebugLog('[Progress Tracker] Slide', slideNumber, 'tracked. Progress:', data.progress + '%');
            }
        })
        .catch(error => {
            // Silently fail - tracking is not critical
            eduDebugWarn('[Progress Tracker] Failed to track:', error.message);
        });
}

/**
 * Hook into course navigation
 * This observes DOM changes and slide transitions to track progress
 */
function setupTrackingHooks() {
    // Watch for slide changes via class changes
    const observer = new MutationObserver((mutations) => {
        mutations.forEach((mutation) => {
            if (mutation.type === 'attributes' && mutation.attributeName === 'class') {
                const target = mutation.target;
                if (target.classList.contains('slide') && target.classList.contains('active')) {
                    // Extract slide number from ID (e.g., "slide5" -> 5)
                    const slideId = target.id;
                    if (slideId && slideId.startsWith('slide')) {
                        const slideNum = parseInt(slideId.replace('slide', ''), 10);
                        if (!isNaN(slideNum)) {
                            trackSlideProgress(slideNum);
                        }
                    }
                }
            }
        });
    });

    // Observe all slides for class changes
    document.querySelectorAll('.slide').forEach(slide => {
        observer.observe(slide, { attributes: true, attributeFilter: ['class'] });
    });
}

// Initialize tracking when DOM is ready
document.addEventListener('DOMContentLoaded', function () {
    // Delay initialization to ensure slides are rendered
    setTimeout(() => {
        initSlideTracking();
        setupTrackingHooks();

        // Load dynamic floating buttons if on course page
        if (window.location.pathname.includes('/courses/')) {
            loadFloatingButtons();
        }
    }, 200);
});


/**
 * =====================================================
 * DYNAMIC FLOATING BUTTONS SYSTEM
 * Loads buttons from database and renders them
 * =====================================================
 */

let _floatingButtonsLoaded = false;

/**
 * Load floating buttons from API
 */
function loadFloatingButtons() {
    if (_floatingButtonsLoaded) return;
    if (window.DISABLE_FLOATING_BUTTONS) {
        eduDebugLog('[Floating Buttons] Disabled by page configuration');
        return;
    }
    _floatingButtonsLoaded = true;

    // Get course ID
    const courseId = window.COURSE_ID ||
        (typeof CURRENT_COURSE_ID !== 'undefined' ? CURRENT_COURSE_ID : 0);

    const apiPath = '../../api/get_course_buttons.php?course_id=' + courseId;

    fetch(apiPath, {
        method: 'GET',
        headers: {
            'X-Requested-With': 'XMLHttpRequest'
        },
        credentials: 'same-origin'
    })
        .then(response => response.json())
        .then(data => {
            if (data.success && data.buttons && data.buttons.length > 0) {
                removeExistingFloatingButtons();

                const seenButtons = new Set();
                const uniqueButtons = [];
                data.buttons.forEach((btn) => {
                    const key = btn.name || btn.id;
                    if (seenButtons.has(key)) return;
                    seenButtons.add(key);
                    uniqueButtons.push(btn);
                });

                uniqueButtons.sort((a, b) => (a.offset_bottom || 20) - (b.offset_bottom || 20));

                const mobileStacks = {
                    'bottom-right': 20,
                    'bottom-left': 20,
                    'top-right': 20,
                    'top-left': 20
                };

                uniqueButtons.forEach(button => {
                    const pos = button.position || 'bottom-right';

                    // Assign smart mobile offset (60px increment: 38px button + ~22px gap)
                    if (mobileStacks[pos] !== undefined) {
                        button.mobile_offset_bottom = mobileStacks[pos];
                        mobileStacks[pos] += 60;
                    }

                    renderFloatingButton(button);
                });

                eduDebugLog('[Floating Buttons] Loaded', uniqueButtons.length, 'buttons');
            }
        })
        .catch(error => {
            eduDebugWarn('[Floating Buttons] Failed to load:', error.message);
            // Keep existing hardcoded buttons as fallback
        });
}

/**
 * Remove existing hardcoded floating buttons
 * AGGRESSIVE cleanup to prevent duplicates
 */
function removeExistingFloatingButtons() {
    const selectorsToRemove = [
        // Legacy hardcoded buttons
        '.home-btn', '.forum-btn', '.copyright-btn', '.complete-btn',
        '#author-box', '.author-box', '.author-btn',
        // Auto-injected buttons (from initStandardButtons/initAuthorButton)
        '.home-btn-auto', '.forum-btn-auto', '.copyright-btn-auto', '.author-btn-auto',
        // Generic dynamic buttons (in case of duplicates)
        '.dynamic-float-btn',
        // By title (for hardcoded inline buttons)
        '[title*="Back to Courses"]', '[title*="Discussion"]',
        '[title*="Copyright"]', '[title*="Made by"]', '[title*="Author"]',
        // Smart complete button
        '#smart-complete-btn'
    ];

    selectorsToRemove.forEach(selector => {
        document.querySelectorAll(selector).forEach(el => el.remove());
    });
}

/**
 * Render a single floating button
 */
function renderFloatingButton(button) {
    const btn = document.createElement('button');
    btn.className = 'dynamic-float-btn';
    btn.title = button.title || button.name;
    btn.setAttribute('data-button-id', button.id);
    btn.setAttribute('data-button-type', button.button_type);

    // Icon
    btn.innerHTML = '<i class="fas ' + button.icon + '"></i>';

    // Styles
    btn.style.cssText = `
        position: fixed;
        width: clamp(38px, 3.5vw, 55px);
        height: clamp(38px, 3.5vw, 55px);
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: clamp(1rem, 1.2vw, 1.3rem);
        cursor: pointer;
        z-index: 1002;
        border: 2px solid rgba(255,255,255,0.3);
        transition: all 0.3s ease;
        box-shadow: 0 4px 12px rgba(0,0,0,0.2);
        background: ${button.background_color};
        color: ${button.text_color};
    `;

    // Position Logic
    const position = button.position || 'bottom-right';
    let offsetBottom = button.offset_bottom || 20;
    const offsetRight = button.offset_right || 20;

    // Apply Smart Stacking Logic GLOBALLY (Desktop & Mobile)
    if (button.mobile_offset_bottom !== undefined) {
        offsetBottom = button.mobile_offset_bottom;
    }

    // Mobile Styling Overrides
    if (window.innerWidth <= 480) {
        btn.style.width = '38px';
        btn.style.height = '38px';
        btn.style.fontSize = '1rem';
    }

    if (position.includes('bottom')) {
        btn.style.bottom = offsetBottom + 'px';
    } else {
        btn.style.top = offsetBottom + 'px';
    }

    if (position.includes('right')) {
        btn.style.right = offsetRight + 'px';
    } else {
        btn.style.left = offsetRight + 'px';
    }

    // Hover effect
    btn.onmouseenter = function () {
        this.style.transform = 'scale(1.1)';
        this.style.boxShadow = '0 6px 20px rgba(0,0,0,0.3)';
    };
    btn.onmouseleave = function () {
        this.style.transform = 'scale(1)';
        this.style.boxShadow = '0 4px 12px rgba(0,0,0,0.2)';
    };

    // Click handler based on type
    switch (button.button_type) {
        case 'modal':
            btn.onclick = function () {
                showDynamicModal(button.modal_title || button.name, button.action_content);
            };
            break;

        case 'link':
            btn.onclick = function () {
                window.location.href = button.action_content;
            };
            break;

        case 'function':
            btn.onclick = function () {
                const fnName = button.action_content;
                if (fnName === 'handleCourseCompletion' && typeof handleCourseCompletion === 'function') {
                    handleCourseCompletion();
                } else if (fnName === 'openCourseForum') {
                    openCourseForum();
                } else if (typeof window[fnName] === 'function') {
                    window[fnName]();
                } else {
                    eduDebugWarn('[Floating Buttons] Function not found:', fnName);
                }
            };
            break;
    }

    document.body.appendChild(btn);
}

/**
 * Open course forum
 */
function openCourseForum() {
    const courseId = window.COURSE_ID ||
        (typeof CURRENT_COURSE_ID !== 'undefined' ? CURRENT_COURSE_ID : 0);
    if (courseId) {
        window.open('../../forums/course_forum.php?course_id=' + courseId, '_blank');
    }
}

/**
 * Show a modern modal dialog
 */
function showDynamicModal(title, content) {
    // Remove existing modal if any
    const existing = document.getElementById('dynamicModal');
    if (existing) existing.remove();

    // Detect dark mode
    const isDarkMode = document.body.classList.contains('dark-mode');
    const modalBg = isDarkMode ? '#1e293b' : 'white';
    const textColor = isDarkMode ? '#f8fafc' : '#333';

    // Create modal
    const modal = document.createElement('div');
    modal.id = 'dynamicModal';
    modal.style.cssText = `
        position: fixed;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        background: rgba(0, 0, 0, 0.5);
        display: flex;
        align-items: center;
        justify-content: center;
        z-index: 9999;
        animation: fadeIn 0.3s ease;
    `;

    modal.innerHTML = `
        <style>
            @keyframes fadeIn { from { opacity: 0; } to { opacity: 1; } }
            @keyframes slideUp { from { opacity: 0; transform: translateY(20px); } to { opacity: 1; transform: translateY(0); } }
        </style>
        <div style="
            background: ${modalBg};
            color: ${textColor};
            border-radius: 1rem;
            max-width: 500px;
            width: 90%;
            max-height: 80vh;
            overflow: hidden;
            box-shadow: 0 25px 50px rgba(0,0,0,0.25);
            animation: slideUp 0.3s ease;
        ">
            <div style="
                background: linear-gradient(135deg, #e11d48, #be123c);
                color: white;
                padding: 1.25rem 1.5rem;
                display: flex;
                justify-content: space-between;
                align-items: center;
            ">
                <h3 style="font-size: 1.25rem; font-weight: 600; margin: 0;">${title}</h3>
                <button type="button" data-modal-close="1" style="
                    background: rgba(255,255,255,0.2);
                    border: none;
                    color: white;
                    width: 32px;
                    height: 32px;
                    border-radius: 50%;
                    cursor: pointer;
                    font-size: 1.25rem;
                    display: flex;
                    align-items: center;
                    justify-content: center;
                    transition: background 0.2s;
                ">&times;</button>
            </div>
            <div style="padding: 1.5rem; overflow-y: auto; max-height: calc(80vh - 80px);">
                ${content}
            </div>
        </div>
    `;

    const closeBtn = modal.querySelector('[data-modal-close="1"]');
    if (closeBtn) {
        closeBtn.addEventListener('click', closeDynamicModal);
        closeBtn.addEventListener('mouseenter', function () {
            this.style.background = 'rgba(255,255,255,0.3)';
        });
        closeBtn.addEventListener('mouseleave', function () {
            this.style.background = 'rgba(255,255,255,0.2)';
        });
    }

    // Close on backdrop click
    modal.onclick = function (e) {
        if (e.target === modal) {
            closeDynamicModal();
        }
    };

    // Close on Escape
    document.addEventListener('keydown', function escHandler(e) {
        if (e.key === 'Escape') {
            closeDynamicModal();
            document.removeEventListener('keydown', escHandler);
        }
    });

    document.body.appendChild(modal);
}

/**
 * Close the dynamic modal
 */
function closeDynamicModal() {
    const modal = document.getElementById('dynamicModal');
    if (modal) {
        modal.style.animation = 'fadeOut 0.2s ease';
        setTimeout(() => modal.remove(), 200);
    }
}



// Touch event detection
const isTouchDevice = 'ontouchstart' in window || navigator.maxTouchPoints > 0;

// Prevent double-tap zoom on iOS
let lastTouchEnd = 0;
document.addEventListener('touchend', function (event) {
    // Keep this behavior only on actual course content pages.
    // Applying it globally can interfere with confirmation dialogs/forms
    // on student/admin dashboards.
    const path = window.location.pathname || '';
    if (!path.includes('/courses/')) {
        return;
    }

    const now = Date.now();
    if (now - lastTouchEnd <= 300) {
        event.preventDefault();
    }
    lastTouchEnd = now;
}, { passive: false });

// Simplified header navigation interactions

document.addEventListener('DOMContentLoaded', () => {
    const sidebarToggle = document.getElementById('mobile-sidebar-toggle');
    const sidebar = document.getElementById('sidebar');
    const sidebarOverlay = document.getElementById('sidebar-overlay');
    const desktopButton = document.getElementById('desktop-user-button');
    const desktopDropdown = document.getElementById('desktop-dropdown');
    const dropdownArrow = document.getElementById('dropdown-arrow');
    const mobileButton = document.getElementById('mobile-user-button');
    const mobileMenu = document.getElementById('mobile-user-menu');
    const mobileOverlay = document.getElementById('mobile-menu-overlay');



    // Helpers
    const openDropdown = () => {
        if (!desktopDropdown) {
            return;
        }
        desktopDropdown.classList.remove('opacity-0', 'invisible');
        desktopDropdown.style.pointerEvents = 'auto';
        desktopDropdown.style.opacity = '1';
        desktopDropdown.style.visibility = 'visible';
        if (dropdownArrow) dropdownArrow.classList.add('rotate-180');
        if (desktopButton) desktopButton.setAttribute('aria-expanded', 'true');
    };

    const closeDropdown = () => {
        if (!desktopDropdown) return;
        // Removed console.log to reduce console noise
        desktopDropdown.classList.add('opacity-0', 'invisible');
        desktopDropdown.style.pointerEvents = 'none';
        desktopDropdown.style.opacity = '0';
        desktopDropdown.style.visibility = 'hidden';
        if (dropdownArrow) dropdownArrow.classList.remove('rotate-180');
        if (desktopButton) desktopButton.setAttribute('aria-expanded', 'false');
    };

    const toggleDropdown = () => {
        if (!desktopDropdown) return;
        const isVisible = !desktopDropdown.classList.contains('invisible');
        if (isVisible) {
            closeDropdown();
        } else {
            closeMobileMenu();
            closeSidebar();
            openDropdown();
        }
    };

    const openMobileMenu = () => {
        if (!mobileMenu) return;
        mobileMenu.classList.remove('translate-x-full');
        mobileMenu.classList.add('translate-x-0');
        if (mobileOverlay) {
            mobileOverlay.classList.remove('opacity-0', 'invisible');
            mobileOverlay.classList.add('opacity-100', 'visible');
        }
        document.body.style.overflow = 'hidden';
        if (mobileButton) mobileButton.setAttribute('aria-expanded', 'true');
    };

    const closeMobileMenu = () => {
        if (!mobileMenu) return;
        mobileMenu.classList.remove('translate-x-0');
        mobileMenu.classList.add('translate-x-full');
        if (mobileOverlay) {
            mobileOverlay.classList.remove('opacity-100', 'visible');
            mobileOverlay.classList.add('opacity-0', 'invisible');
        }
        document.body.style.overflow = '';
        if (mobileButton) mobileButton.setAttribute('aria-expanded', 'false');
    };

    const toggleMobileMenu = () => {
        if (!mobileMenu) return;
        const isVisible = mobileMenu.classList.contains('translate-x-0');
        if (isVisible) {
            closeMobileMenu();
        } else {
            closeDropdown();
            closeSidebar();
            openMobileMenu();
        }
    };

    const openSidebar = () => {
        if (!sidebar) return;
        sidebar.classList.add('mobile-open');
        if (sidebarOverlay) {
            sidebarOverlay.classList.remove('opacity-0', 'invisible');
            sidebarOverlay.classList.add('opacity-100', 'visible');
        }
        document.body.style.overflow = 'hidden';
    };

    const closeSidebar = () => {
        if (!sidebar) return;
        sidebar.classList.remove('mobile-open');
        if (sidebarOverlay) {
            sidebarOverlay.classList.remove('opacity-100', 'visible');
            sidebarOverlay.classList.add('opacity-0', 'invisible');
        }
        document.body.style.overflow = '';
    };

    const toggleSidebar = () => {
        if (!sidebar) return;
        const isOpen = sidebar.classList.contains('mobile-open');
        if (isOpen) {
            closeSidebar();
        } else {
            closeDropdown();
            closeMobileMenu();
            openSidebar();
        }
    };

    // Enhanced touch handling for sidebar swipe gestures
    if (isTouchDevice && sidebar) {
        let touchStartX = 0;
        let touchEndX = 0;

        sidebar.addEventListener('touchstart', (e) => {
            touchStartX = e.changedTouches[0].screenX;
        }, { passive: true });

        sidebar.addEventListener('touchend', (e) => {
            touchEndX = e.changedTouches[0].screenX;
            handleSwipe();
        }, { passive: true });

        function handleSwipe() {
            const swipeThreshold = 50;
            if (touchStartX - touchEndX > swipeThreshold) {
                // Swipe left - close sidebar
                closeSidebar();
            }
        }
    }

    // Close sidebar when clicking/touching overlay
    if (sidebarOverlay) {
        sidebarOverlay.addEventListener('click', (e) => {
            if (e.target === sidebarOverlay) {
                closeSidebar();
            }
        });

        sidebarOverlay.addEventListener('touchend', (e) => {
            if (e.target === sidebarOverlay) {
                closeSidebar();
            }
        }, { passive: true });
    }

    // Event bindings
    if (desktopButton && desktopDropdown) {
        // Click event for mouse
        desktopButton.addEventListener('click', (e) => {
            e.preventDefault();
            e.stopPropagation();
            toggleDropdown();
        });

        // Touch event for mobile devices
        desktopButton.addEventListener('touchend', (e) => {
            e.preventDefault();
            e.stopPropagation();
            toggleDropdown();
        }, { passive: false });

        // Ensure button is interactive
        desktopButton.style.cursor = 'pointer';
        desktopButton.setAttribute('role', 'button');
        desktopButton.setAttribute('tabindex', '0');

        // Keyboard support
        desktopButton.addEventListener('keydown', (e) => {
            if (e.key === 'Enter' || e.key === ' ') {
                e.preventDefault();
                toggleDropdown();
            }
        });

    }

    if (mobileButton && mobileMenu) {
        mobileButton.addEventListener('click', (e) => {
            e.preventDefault();
            e.stopPropagation();
            toggleMobileMenu();
        });
    }

    if (sidebarToggle && sidebar) {
        sidebarToggle.addEventListener('click', (e) => {
            e.preventDefault();
            e.stopPropagation();
            toggleSidebar();
        });
    }

    if (mobileOverlay) {
        mobileOverlay.addEventListener('click', () => {
            closeMobileMenu();
        });
    }

    if (sidebarOverlay) {
        sidebarOverlay.addEventListener('click', () => {
            closeSidebar();
        });
    }

    // Close on outside click
    document.addEventListener('click', (event) => {
        if (desktopDropdown && !desktopDropdown.contains(event.target) && desktopDropdown !== event.target && desktopButton && !desktopButton.contains(event.target)) {
            closeDropdown();
        }

        if (mobileMenu && !mobileMenu.contains(event.target) && mobileMenu !== event.target && mobileButton && !mobileButton.contains(event.target)) {
            closeMobileMenu();
        }

        if (sidebar && sidebar.classList.contains('mobile-open')) {
            const isInsideSidebar = sidebar.contains(event.target);
            const isToggle = sidebarToggle && sidebarToggle.contains(event.target);
            if (!isInsideSidebar && !isToggle) {
                closeSidebar();
            }
        }
    });

    // Close on escape key
    document.addEventListener('keydown', (event) => {
        if (event.key === 'Escape') {
            closeDropdown();
            closeMobileMenu();
            closeSidebar();
        }
    });

    // Responsive adjustments
    window.addEventListener('resize', () => {
        if (window.innerWidth >= 768) {
            // Reset mobile components on desktop view
            closeMobileMenu();
            closeSidebar();
        }
    });

    // Admin Role Dropdown Functionality
    const roleDropdownToggle = document.getElementById('role-dropdown-toggle');
    const roleDropdownContent = document.getElementById('role-dropdown-content');
    const dropdownIcon = document.getElementById('dropdown-icon');

    if (roleDropdownToggle && roleDropdownContent && dropdownIcon) {
        const toggleRoleDropdown = () => {
            const isHidden = roleDropdownContent.classList.contains('hidden');

            if (isHidden) {
                // Show dropdown
                roleDropdownContent.classList.remove('hidden');
                roleDropdownContent.classList.add('animate-fade-in');
                dropdownIcon.classList.add('rotate-180');
                roleDropdownToggle.setAttribute('aria-expanded', 'true');
            } else {
                // Hide dropdown
                roleDropdownContent.classList.add('hidden');
                roleDropdownContent.classList.remove('animate-fade-in');
                dropdownIcon.classList.remove('rotate-180');
                roleDropdownToggle.setAttribute('aria-expanded', 'false');
            }
        };

        roleDropdownToggle.addEventListener('click', (e) => {
            e.preventDefault();
            e.stopPropagation();
            toggleRoleDropdown();
        });

        // Close dropdown when clicking outside
        document.addEventListener('click', (event) => {
            if (!roleDropdownToggle.contains(event.target) && !roleDropdownContent.contains(event.target)) {
                roleDropdownContent.classList.add('hidden');
                roleDropdownContent.classList.remove('animate-fade-in');
                dropdownIcon.classList.remove('rotate-180');
                roleDropdownToggle.setAttribute('aria-expanded', 'false');
            }
        });

        // Close on escape key
        document.addEventListener('keydown', (event) => {
            if (event.key === 'Escape' && !roleDropdownContent.classList.contains('hidden')) {
                roleDropdownContent.classList.add('hidden');
                roleDropdownContent.classList.remove('animate-fade-in');
                dropdownIcon.classList.remove('rotate-180');
                roleDropdownToggle.setAttribute('aria-expanded', 'false');
            }
        });
    }
});

/**
 * Standardized course completion function
 * This function provides a consistent way to mark courses as completed across all courses
 * 
 * @param {number} courseId - The course ID to mark as completed
 * @param {string} csrfToken - The CSRF token for security
 * 
 * Usage:
 *   window.markCourseAsCompleted(courseId, csrfToken);
 * 
 * Or use handleCourseCompletion() if COURSE_ID and CSRF token are set globally
 */
function getEduAppBasePath() {
    const path = window.location.pathname || '/';
    const markers = ['/courses/', '/student/', '/auth/', '/admin/', '/instructor/', '/supervisor/', '/mentor/', '/certificates/'];

    for (const marker of markers) {
        const index = path.indexOf(marker);
        if (index !== -1) {
            return `${path.slice(0, index + 1)}`;
        }
    }

    return path.endsWith('/') ? path : path.replace(/[^/]*$/, '');
}

function buildEduAppUrl(relativePath) {
    const cleaned = String(relativePath || '').replace(/^\/+/, '');
    const url = new URL(cleaned, `${window.location.origin}${getEduAppBasePath()}`);
    return `${url.pathname}${url.search}${url.hash}`;
}

function normalizeEduAppRedirect(target) {
    if (!target) {
        return '';
    }

    const raw = String(target).trim();
    if (/^https?:\/\//i.test(raw)) {
        return raw;
    }

    if (raw.startsWith('/')) {
        return raw;
    }

    const cleaned = raw.replace(/^(\.\.\/)+/, '').replace(/^\/+/, '');
    return buildEduAppUrl(cleaned);
}

function getStudentAreaUrl(relativePath) {
    return buildEduAppUrl(`student/${String(relativePath || '').replace(/^\/+/, '')}`);
}

function getCertificatesAreaUrl(relativePath) {
    return buildEduAppUrl(`certificates/${String(relativePath || '').replace(/^\/+/, '')}`);
}

function eduEscapeHtml(value) {
    return String(value ?? '')
        .replace(/&/g, '&amp;')
        .replace(/</g, '&lt;')
        .replace(/>/g, '&gt;')
        .replace(/"/g, '&quot;')
        .replace(/'/g, '&#39;');
}

function getCurrentCourseTitle(fallback) {
    const candidates = [
        document.querySelector('meta[name="course-title"]')?.getAttribute('content'),
        document.querySelector('.course-shell-topbar__title')?.textContent,
        document.querySelector('.slide.active .header h1')?.textContent,
        document.querySelector('.slide.active .course-title')?.textContent,
        document.querySelector('h1')?.textContent,
        document.title,
        fallback
    ];

    for (const candidate of candidates) {
        const text = String(candidate || '').replace(/\s+/g, ' ').trim();
        if (text) {
            return text;
        }
    }

    return 'Course';
}

function getCourseCompletionLinks() {
    const reviewUrl = new URL(window.location.href);
    reviewUrl.searchParams.set('review', '1');

    return {
        dashboard: getStudentAreaUrl('dashboard.php'),
        courses: getStudentAreaUrl('courses.php'),
        certificates: getCertificatesAreaUrl('my_certificates.php'),
        review: `${reviewUrl.pathname}${reviewUrl.search}${reviewUrl.hash}`
    };
}

function closeCourseCompletionDialog() {
    const dialog = document.querySelector('.edu-course-completion-dialog');
    if (dialog) {
        dialog.remove();
    }

    document.body.classList.remove('course-completion-open');
    if (document.body.hasAttribute('data-course-shell')) {
        document.body.classList.remove('shell-overlay-open');
    }
}

function renderInlineCompletionStatus(payload) {
    const host = document.getElementById('course-shell-completion-inline-status');
    if (!host) {
        return;
    }

    const alreadyCompleted = Boolean(payload.already_completed);
    const certificateAvailable = Boolean(payload.certificate_available);
    const links = getCourseCompletionLinks();

    host.hidden = false;
    host.innerHTML = `
        <div class="course-shell-completion-inline-status__icon">
            <i class="fas ${alreadyCompleted ? 'fa-check-double' : 'fa-circle-check'}"></i>
        </div>
        <div class="course-shell-completion-inline-status__copy">
            <h3>${alreadyCompleted ? 'Completion already recorded' : 'Completion recorded successfully'}</h3>
            <p>${eduEscapeHtml(payload.message || 'Your learning record has been updated and you can continue with your next step whenever you are ready.')}</p>
        </div>
        <div class="course-shell-completion-inline-status__actions">
            <a href="${links.dashboard}" class="course-shell-completion-inline-status__link">Dashboard</a>
            ${certificateAvailable ? `<a href="${links.certificates}" class="course-shell-completion-inline-status__link">Certificates</a>` : ''}
        </div>
    `;
}

function showCourseCompletionDialog(options = {}) {
    closeCourseCompletionDialog();

    const kind = options.kind === 'error' ? 'error' : 'success';
    const actions = Array.isArray(options.actions) ? options.actions.filter(Boolean) : [];
    const metrics = Array.isArray(options.metrics) ? options.metrics.filter(Boolean) : [];
    const tips = Array.isArray(options.tips) ? options.tips.filter(Boolean) : [];

    const dialog = document.createElement('div');
    dialog.className = `edu-course-completion-dialog edu-course-completion-dialog--${kind}`;
    dialog.innerHTML = `
        <div class="edu-course-completion-dialog__backdrop" data-completion-close="true"></div>
        <div class="edu-course-completion-dialog__panel" role="dialog" aria-modal="true" aria-labelledby="edu-course-completion-title">
            <button type="button" class="edu-course-completion-dialog__close" aria-label="Close completion message" data-completion-close="true">
                <i class="fas fa-times"></i>
            </button>
            <div class="edu-course-completion-dialog__hero">
                <span class="edu-course-completion-dialog__eyebrow">${eduEscapeHtml(options.eyebrow || (kind === 'success' ? 'Learning record updated' : 'Completion needs attention'))}</span>
                <div class="edu-course-completion-dialog__icon">
                    <i class="fas ${eduEscapeHtml(options.icon || (kind === 'success' ? 'fa-award' : 'fa-circle-exclamation'))}"></i>
                </div>
                <h2 id="edu-course-completion-title">${eduEscapeHtml(options.title || (kind === 'success' ? 'Course completed' : 'Completion could not be recorded'))}</h2>
                <p>${eduEscapeHtml(options.message || '')}</p>
            </div>
            ${metrics.length ? `
                <div class="edu-course-completion-dialog__metrics">
                    ${metrics.map((metric) => `
                        <div class="edu-course-completion-dialog__metric">
                            <span class="edu-course-completion-dialog__metric-label">${eduEscapeHtml(metric.label || '')}</span>
                            <strong>${eduEscapeHtml(metric.value || '')}</strong>
                        </div>
                    `).join('')}
                </div>
            ` : ''}
            ${tips.length ? `
                <div class="edu-course-completion-dialog__tips">
                    ${tips.map((tip) => `<div class="edu-course-completion-dialog__tip"><i class="fas fa-check"></i><span>${eduEscapeHtml(tip)}</span></div>`).join('')}
                </div>
            ` : ''}
            <div class="edu-course-completion-dialog__actions">
                ${actions.map((action) => action.href
                    ? `<a href="${eduEscapeHtml(action.href)}" class="edu-course-completion-dialog__action edu-course-completion-dialog__action--${eduEscapeHtml(action.tone || 'secondary')}">${action.icon ? `<i class="fas ${eduEscapeHtml(action.icon)}"></i>` : ''}<span>${eduEscapeHtml(action.label || 'Continue')}</span></a>`
                    : `<button type="button" class="edu-course-completion-dialog__action edu-course-completion-dialog__action--${eduEscapeHtml(action.tone || 'secondary')}" ${action.close ? 'data-completion-close="true"' : ''}>${action.icon ? `<i class="fas ${eduEscapeHtml(action.icon)}"></i>` : ''}<span>${eduEscapeHtml(action.label || 'Continue')}</span></button>`
                ).join('')}
            </div>
        </div>
    `;

    dialog.addEventListener('click', (event) => {
        const target = event.target;
        if (!(target instanceof Element)) {
            return;
        }

        if (target.closest('[data-completion-close="true"]')) {
            closeCourseCompletionDialog();
        }
    });

    document.body.appendChild(dialog);
    document.body.classList.add('course-completion-open');
    if (document.body.hasAttribute('data-course-shell')) {
        document.body.classList.add('shell-overlay-open');
    }
}

function buildCompletionSuccessConfig(payload = {}) {
    const links = getCourseCompletionLinks();
    const alreadyCompleted = Boolean(payload.already_completed);
    const certificateAvailable = Boolean(payload.certificate_available);
    const courseTitle = getCurrentCourseTitle(payload.course_title || 'Course');

    return {
        kind: 'success',
        eyebrow: alreadyCompleted ? 'Completion already on file' : 'Course finished successfully',
        icon: alreadyCompleted ? 'fa-circle-check' : 'fa-trophy',
        title: alreadyCompleted ? `${courseTitle} is already complete` : `${courseTitle} is complete`,
        message: alreadyCompleted
            ? 'Your completion was already recorded, so everything is still up to date. You can review the course, return to your dashboard, or open your certificates.'
            : 'Your progress has been saved, your dashboard has been updated, and your learning record is now ready for your next step.',
        metrics: [
            { label: 'Status', value: 'Completed' },
            { label: 'Progress', value: '100%' },
            { label: 'Certificate', value: certificateAvailable ? 'Ready' : 'Tracked' }
        ],
        tips: certificateAvailable
            ? [
                'Your completion is now visible in the dashboard and course library.',
                'Your certificate is available in My Certificates.',
                'Use Quick Review whenever you want a shorter high-yield refresher.'
            ]
            : [
                'Your completion is now visible in the dashboard and course library.',
                'Use Quick Review whenever you want a shorter high-yield refresher.',
                'You can keep studying or move straight into your next course.'
            ],
        actions: [
            { href: links.dashboard, label: 'Open Dashboard', tone: 'primary', icon: 'fa-chart-line' },
            { href: links.review, label: 'Quick Review', tone: 'secondary', icon: 'fa-bolt' },
            certificateAvailable ? { href: links.certificates, label: 'My Certificates', tone: 'accent', icon: 'fa-certificate' } : null,
            { href: links.courses, label: 'Back to Courses', tone: 'ghost', icon: 'fa-grid-2' },
            { label: 'Keep Reviewing Here', tone: 'ghost', icon: 'fa-book-open', close: true }
        ]
    };
}

function buildCompletionErrorConfig(payload = {}) {
    const message = String(payload.message || 'We could not record course completion right now. Please try again.');
    const redirect = normalizeEduAppRedirect(payload.redirect || '');
    const lowerMessage = message.toLowerCase();
    const looksAssessmentRelated = lowerMessage.includes('assessment') || lowerMessage.includes('pass');
    const looksLoginRelated = lowerMessage.includes('login') || redirect.includes('/auth/login.php');
    const looksSubscriptionRelated = lowerMessage.includes('subscription') || redirect.includes('/student/subscription.php');

    return {
        kind: 'error',
        eyebrow: looksAssessmentRelated ? 'One more step required' : 'Completion needs attention',
        icon: looksAssessmentRelated ? 'fa-clipboard-check' : 'fa-circle-exclamation',
        title: looksAssessmentRelated
            ? 'Complete the requirement first'
            : (looksLoginRelated ? 'Sign in again to continue' : 'Completion could not be recorded'),
        message,
        metrics: [
            { label: 'Course status', value: 'Still in progress' },
            { label: 'Next action', value: looksAssessmentRelated ? 'Finish the assessment' : 'Try again' }
        ],
        tips: looksSubscriptionRelated
            ? [
                'Your course progress is still safe.',
                'Once subscription access is restored, you can complete the course normally.',
                'Use the button below to continue to the subscription page.'
            ]
            : [
                'Your course progress is still safe.',
                'You can retry completion after addressing the message above.',
                'If the issue persists, refresh the page once and try again.'
            ],
        actions: [
            redirect ? {
                href: redirect,
                label: looksSubscriptionRelated ? 'Open Subscription' : (looksLoginRelated ? 'Go to Login' : 'Continue'),
                tone: 'primary',
                icon: looksSubscriptionRelated ? 'fa-credit-card' : 'fa-arrow-right'
            } : null,
            { label: 'Keep Learning', tone: 'ghost', icon: 'fa-book-open', close: true }
        ]
    };
}

function setCompletionButtonsPending(completionButtons, originalTexts) {
    completionButtons.forEach((button, index) => {
        originalTexts[index] = button.innerHTML;
        button.disabled = true;
        button.setAttribute('aria-busy', 'true');
        button.classList.add('is-pending');
        button.innerHTML = '<i class="fas fa-spinner fa-spin mr-2"></i>Recording completion...';
    });
}

function restoreCompletionButtons(completionButtons, originalTexts) {
    completionButtons.forEach((button, index) => {
        button.disabled = false;
        button.removeAttribute('aria-busy');
        button.classList.remove('is-pending');
        button.innerHTML = originalTexts[index] || 'Complete Course <i class="fas fa-check-circle"></i>';
    });
}

function markCompletionButtonsDone(completionButtons) {
    completionButtons.forEach((button) => {
        button.disabled = true;
        button.removeAttribute('aria-busy');
        button.classList.remove('is-pending');
        button.classList.add('is-completed');
        button.innerHTML = '<i class="fas fa-circle-check mr-2"></i>Completion Recorded';
    });
}

function parseCourseCompletionResponse(response) {
    const contentType = response.headers.get('content-type') || '';
    if (contentType.includes('application/json')) {
        return response.json();
    }

    return response.text().then((text) => {
        const trimmed = text.trim();
        if (trimmed.startsWith('<!') || trimmed.startsWith('<html')) {
            throw new Error('Server returned an error page. Please refresh the page and try again.');
        }

        try {
            return JSON.parse(trimmed);
        } catch (error) {
            throw new Error('Invalid server response format. Please refresh the page and try again.');
        }
    });
}

window.markCourseAsCompleted = function (courseId, csrfToken) {
    // Validate inputs
    if (!courseId || !csrfToken) {
        console.error('Missing required parameters for course completion');
        // Try to get from global variables or meta tag
        courseId = courseId || window.COURSE_ID || (typeof CURRENT_COURSE_ID !== 'undefined' ? CURRENT_COURSE_ID : null);
        csrfToken = csrfToken || document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') ||
            (typeof CSRF_TOKEN !== 'undefined' ? CSRF_TOKEN : null);

        if (!courseId || !csrfToken) {
            showCourseCompletionDialog(buildCompletionErrorConfig({
                message: 'Missing required course information. Please refresh the page and try again.'
            }));
            return;
        }
    }

    // Create FormData object to send the completion data
    const formData = new FormData();
    formData.append('course_id', courseId);
    formData.append('csrf_token', csrfToken);

    // Support both legacy completion buttons and the newer shell-based course buttons.
    const completionButtons = document.querySelectorAll('.complete-btn, .js-complete-btn');
    const originalTexts = [];
    setCompletionButtonsPending(completionButtons, originalTexts);

    // Determine the correct path to update_progress.php
    // Courses are typically in courses/CourseName/index.php, so we need ../../student/
    const updateProgressPath = window.location.pathname.includes('/courses/')
        ? '../../student/update_progress.php'
        : '../student/update_progress.php';

    // Send the data using fetch API - use relative path for XAMPP compatibility
    fetch(updateProgressPath, {
        method: 'POST',
        body: formData,
        credentials: 'same-origin', // Include cookies for session
        headers: {
            'X-Requested-With': 'XMLHttpRequest' // Critical: This tells the server it's an AJAX request
        }
    })
        .then(parseCourseCompletionResponse)
        .then(data => {
            if (data.success) {
                markCompletionButtonsDone(completionButtons);
                renderInlineCompletionStatus(data);
                showCompletionMessage(data);
            } else {
                console.error('Error marking course as completed:', data.message);
                showCourseCompletionDialog(buildCompletionErrorConfig(data));
                restoreCompletionButtons(completionButtons, originalTexts);
            }
        })
        .catch(error => {
            console.error('Error:', error);
            showCourseCompletionDialog(buildCompletionErrorConfig({
                message: `Network issue: ${error.message} Please check your connection and try again.`
            }));
            restoreCompletionButtons(completionButtons, originalTexts);
        });
};

/**
 * Wrapper function for course completion
 * Can be called directly if COURSE_ID and CSRF token are available globally
 */
window.handleCourseCompletion = function () {
    const courseId = window.COURSE_ID || (typeof CURRENT_COURSE_ID !== 'undefined' ? CURRENT_COURSE_ID : null);
    const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') ||
        (typeof CSRF_TOKEN !== 'undefined' ? CSRF_TOKEN : null);

    if (!courseId || !csrfToken) {
        showCourseCompletionDialog(buildCompletionErrorConfig({
            message: 'Missing course ID or security token. Please refresh the page and try again.'
        }));
        return;
    }

    window.markCourseAsCompleted(courseId, csrfToken);
};

// Function to show completion message
window.showCompletionMessage = function (payload = {}) {
    showCourseCompletionDialog(buildCompletionSuccessConfig(payload));
};

/**
 * =====================================================
 * CENTRALIZED THEME TOGGLE SYSTEM
 * Handles Dark/Light mode switching globally
 * =====================================================
 */

function toggleTheme() {
    if (window.EduTheme && typeof window.EduTheme.toggle === 'function') {
        window.EduTheme.toggle(true);
        return;
    }
    const current = document.documentElement.getAttribute('data-theme') === 'dark' ? 'dark' : 'light';
    const next = current === 'dark' ? 'light' : 'dark';
    if (typeof window.__eduApplyTheme === 'function') {
        window.__eduApplyTheme(next, true);
    }
}

function initThemeToggle() {
    const isCourse = window.location.pathname.includes('/courses/');
    const buttons = Array.from(document.querySelectorAll('.theme-toggle-btn'));
    const shellMetaCluster = document.querySelector('body[data-course-shell] .course-shell-topbar__cluster--meta');
    if (!isCourse) {
        buttons.forEach((el) => el.remove());
        return;
    }

    let btn = buttons[0] || null;
    if (buttons.length > 1) {
        buttons.slice(1).forEach((el) => el.remove());
    }
    if (btn) {
        btn.type = 'button';
        btn.onclick = toggleTheme;
    }

    if (!btn && shellMetaCluster) {
        btn = document.createElement('button');
        btn.type = 'button';
        btn.className = 'theme-toggle-btn course-shell-theme-btn course-shell-icon-btn';
        btn.onclick = toggleTheme;
        btn.setAttribute('aria-label', 'Switch to dark mode');
        btn.setAttribute('title', 'Switch to dark mode');
        btn.innerHTML = '<i class="fas fa-moon"></i>';
        shellMetaCluster.appendChild(btn);
    }

    if (!btn && !window.DISABLE_FLOATING_BUTTONS) {
        btn = document.createElement('button');
        btn.type = 'button';
        btn.className = 'theme-toggle-btn';
        btn.onclick = toggleTheme;
        btn.setAttribute('aria-label', 'Switch to dark mode');
        btn.setAttribute('title', 'Switch to dark mode');
        btn.innerHTML = '<i class="fas fa-moon"></i>';
        document.body.appendChild(btn);
    }

    if (btn && shellMetaCluster) {
        btn.classList.add('course-shell-theme-btn');
        btn.classList.add('course-shell-icon-btn');
        if (!shellMetaCluster.contains(btn)) {
            shellMetaCluster.appendChild(btn);
        }
    }

    const applyIcon = () => {
        const icon = btn ? btn.querySelector('i') : null;
        const isDark = document.documentElement.getAttribute('data-theme') === 'dark' ||
            (document.body && document.body.classList.contains('dark-mode'));
        if (!icon) return;
        if (isDark) {
            icon.classList.remove('fa-moon');
            icon.classList.add('fa-sun');
            btn.setAttribute('aria-label', 'Switch to light mode');
            btn.setAttribute('title', 'Switch to light mode');
        } else {
            icon.classList.remove('fa-sun');
            icon.classList.add('fa-moon');
            btn.setAttribute('aria-label', 'Switch to dark mode');
            btn.setAttribute('title', 'Switch to dark mode');
        }
    };

    if (btn) {
        applyIcon();
        window.addEventListener('themechange', applyIcon);
    }
}

// Initialize on load
// Initialize on load
// Initialize on load
document.addEventListener('DOMContentLoaded', () => {
    // Wait a bit to ensure DOM elements are ready
    setTimeout(() => {
        initThemeToggle();
        // DISABLED: Let API (loadFloatingButtons) be the sole source of buttons
        // initStandardButtons();
        // initAuthorButton();

        // Fallback: If no slides are detected after a delay, and we are in a course, show complete button
        // This covers "single page" courses or those with different structures
        setTimeout(() => {
            if (window.location.pathname.includes('/courses/') &&
                typeof _trackingTotalSlides !== 'undefined' &&
                _trackingTotalSlides <= 1) {
                showSmartCompleteButton();
            }
        }, 1000);
    }, 100);
});

/**
 * Initialize Standard Buttons (Home, Forum, Copyright)
 * Ensures these always exist and are STACKED VERTICALLY on the right
 */
function initStandardButtons() {
    if (window.DISABLE_FLOATING_BUTTONS) return;

    // 1. Clean up potential duplicates first
    const selectorsToRemove = [
        '.home-btn', '.home-btn-auto', '[title*="Back to Courses"]',
        '.forum-btn', '.forum-btn-auto', '[title*="Discussion"]',
        '.copyright-btn', '.copyright-btn-auto', '[title*="Copyright"]'
    ];
    selectorsToRemove.forEach(selector => {
        document.querySelectorAll(selector).forEach(el => el.remove());
    });

    const isMobile = window.innerWidth <= 768;
    const right = isMobile ? '10px' : '20px';

    // 2. Copyright Button (Red C) - Bottom 85px (Above Complete)
    // Complete is at 20px/70px. So this should be above it.
    // Mobile Complete: 80px. So Copyright: 145px.
    // Desktop Complete: 20px. So Copyright: 85px.

    const copyBottom = isMobile ? '145px' : '85px';
    const btnCopy = document.createElement('button');
    btnCopy.className = 'dynamic-float-btn copyright-btn-auto';
    btnCopy.title = 'Copyright Policy';
    btnCopy.innerHTML = '<i class="fas fa-copyright"></i>';
    btnCopy.style.cssText = `
        position: fixed;
        bottom: ${copyBottom};
        right: ${right};
        width: clamp(38px, 3.5vw, 55px);
        height: clamp(38px, 3.5vw, 55px);
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: clamp(1rem, 1.2vw, 1.3rem);
        cursor: pointer;
        z-index: 1999;
        background: #dc2626; /* Red */
        color: white;
        border: 2px solid rgba(255,255,255,0.3);
        box-shadow: 0 4px 12px rgba(0,0,0,0.2);
        transition: all 0.3s ease;
    `;
    btnCopy.onclick = () => showDynamicModal('Copyright Policy', '<p>© 2025 All Rights Reserved.</p>');
    document.body.appendChild(btnCopy);

    // 3. Forum Button (Purple) - Bottom 150px (Above Copyright)
    // Mobile: 145 + 65 = 210px.
    // Desktop: 85 + 65 = 150px.
    const forumBottom = isMobile ? '210px' : '150px';
    const btnForum = document.createElement('button');
    btnForum.className = 'dynamic-float-btn forum-btn-auto';
    btnForum.title = 'Course Discussion';
    btnForum.innerHTML = '<i class="fas fa-comments"></i>';
    btnForum.style.cssText = `
        position: fixed;
        bottom: ${forumBottom};
        right: ${right};
        width: clamp(38px, 3.5vw, 55px);
        height: clamp(38px, 3.5vw, 55px);
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: clamp(1rem, 1.2vw, 1.3rem);
        cursor: pointer;
        z-index: 1999;
        background: #7c3aed; /* Purple */
        color: white;
        border: 2px solid rgba(255,255,255,0.3);
        box-shadow: 0 4px 12px rgba(0,0,0,0.2);
        transition: all 0.3s ease;
    `;
    btnForum.onclick = openCourseForum;
    document.body.appendChild(btnForum);

    // 4. Home Button (Blue) - Bottom 215px (Above Forum)
    // Mobile: 210 + 65 = 275px.
    // Desktop: 150 + 65 = 215px.
    const homeBottom = isMobile ? '275px' : '215px';
    const btnHome = document.createElement('button');
    btnHome.className = 'dynamic-float-btn home-btn-auto';
    btnHome.title = 'Back to Courses';
    btnHome.innerHTML = '<i class="fas fa-home"></i>';
    btnHome.style.cssText = `
        position: fixed;
        bottom: ${homeBottom};
        right: ${right};
        width: clamp(38px, 3.5vw, 55px);
        height: clamp(38px, 3.5vw, 55px);
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: clamp(1rem, 1.2vw, 1.3rem);
        cursor: pointer;
        z-index: 1999;
        background: #2563eb; /* Blue */
        color: white;
        border: 2px solid rgba(255,255,255,0.3);
        box-shadow: 0 4px 12px rgba(0,0,0,0.2);
        transition: all 0.3s ease;
    `;
    btnHome.onclick = () => {
        const path = window.location.pathname.includes('/courses/') ? '../../student/courses.php' : '../student/courses.php';
        window.location.href = path;
    };
    document.body.appendChild(btnHome);
}

/**
 * Initialize Author Button (Green Person)
 * Restores the "Made by" button that might be missing
 */
function initAuthorButton() {
    if (window.DISABLE_FLOATING_BUTTONS) return;

    // 1. Aggressively remove ANY existing author buttons or boxes to prevent duplicates
    const selectorsToRemove = [
        '#author-box',
        '.author-box',
        '.author-btn',
        '.author-btn-auto', // Remove self if re-running
        '[title*="Made by"]',
        '[title*="Author"]'
    ];

    selectorsToRemove.forEach(selector => {
        document.querySelectorAll(selector).forEach(el => el.remove());
    });

    // 2. Create the clean, standard button
    const btn = document.createElement('button');
    btn.className = 'dynamic-float-btn author-btn-auto';
    btn.title = 'About Author';
    btn.innerHTML = '<i class="fas fa-user-md"></i>';

    // Mobile-optimized positioning
    // Theme toggle is at left: 20px (desktop) / 10px (mobile)
    // We place this next to it? Or above it?
    // Screenshot showed it to the left/next to the theme toggle.
    // Desktop: Author is bottom: 20px. Theme is bottom: 85px.
    // Mobile: Author is bottom: 70px. Theme is bottom: 135px.

    const isMobile = window.innerWidth <= 768;
    const bottom = isMobile ? '70px' : '20px';
    const left = isMobile ? '10px' : '20px';

    btn.style.cssText = `
        position: fixed;
        bottom: ${bottom};
        left: ${left};
        width: clamp(38px, 3.5vw, 55px);
        height: clamp(38px, 3.5vw, 55px);
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: clamp(1rem, 1.2vw, 1.3rem);
        cursor: pointer;
        z-index: 1999;
        background: #f97316; /* Orange - Distinct from Green Complete */
        color: white;
        border: 2px solid rgba(255,255,255,0.3);
        box-shadow: 0 4px 12px rgba(0,0,0,0.2);
        transition: all 0.3s ease;
    `;

    btn.onclick = () => {
        window.open('https://x.com/I_am_Doctor', '_blank');
    };

    document.body.appendChild(btn);
}


/**
 * Smart Complete Button
 * Shows when user reaches the last slide
 */
function showSmartCompleteButton() {
    const activeScope = document.querySelector('.slide.active') || document;
    const completionSelector = [
        '.js-complete-btn',
        '.complete-btn',
        'button[data-on-click*="handleCourseCompletion"]',
        'button[data-on-click*="markCourseAsCompleted"]',
        'a[data-on-click*="handleCourseCompletion"]',
        'a[data-on-click*="markCourseAsCompleted"]',
        'button[onclick*="handleCourseCompletion"]',
        'button[onclick*="markCourseAsCompleted"]'
    ].join(',');

    const hasInPageCompletion = !!activeScope.querySelector(completionSelector);
    const existing = document.getElementById('smart-complete-btn');
    if (hasInPageCompletion) {
        if (existing) existing.remove();
        return;
    }
    if (existing) return;

    const btn = document.createElement('button');
    btn.id = 'smart-complete-btn';
    btn.title = 'Complete Course';
    btn.innerHTML = '<i class="fas fa-check-circle"></i>';

    // Position bottom-right
    btn.style.cssText = `
        position: fixed;
        bottom: 20px;
        right: 20px;
        width: clamp(45px, 4vw, 65px); /* Slightly larger */
        height: clamp(45px, 4vw, 65px);
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: clamp(1.2rem, 1.5vw, 1.5rem);
        cursor: pointer;
        z-index: 2000;
        background: #22c55e; /* Green */
        color: white;
        border: 2px solid rgba(255,255,255,0.3);
        box-shadow: 0 4px 12px rgba(0,0,0,0.3);
        animation: popIn 0.5s cubic-bezier(0.175, 0.885, 0.32, 1.275);
    `;

    // Mobile adjustment
    if (window.innerWidth <= 768) {
        btn.style.bottom = '80px'; // Avoid interfering with bottom navigation if any
        btn.style.right = '20px';
    }

    // Add pop-in animation style
    const style = document.createElement('style');
    style.innerHTML = `@keyframes popIn { from { transform: scale(0); opacity: 0; } to { transform: scale(1); opacity: 1; } }`;
    document.head.appendChild(style);

    btn.onclick = handleCourseCompletion;
    document.body.appendChild(btn);
}
