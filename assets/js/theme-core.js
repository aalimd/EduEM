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
        if (t)
            return t;
        const legacy = normalize(safeGet('edu-platform-theme'));
        if (legacy) {
            safeSet('theme', legacy);
            return legacy;
        }
        return null;
    };

    const apply = (theme, persist = true) => {
        const next = normalize(theme) || getStored() || getSystem();
        const isDark = next === 'dark';

        // Canonical attribute used by shell / design-system CSS
        html.setAttribute('data-theme', next);
        html.style.colorScheme = next;

        // Legacy course CSS and Tailwind-compat layers still key off these classes
        html.classList.toggle('dark', isDark);
        html.classList.toggle('dark-mode', isDark);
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
        return next;
    };

    const get = () => normalize(html.getAttribute('data-theme')) || getStored() || getSystem();

    const set = (theme, persist = true) => apply(theme, persist);

    const toggle = (persist = true) => set(get() === 'dark' ? 'light' : 'dark', persist);

    // Re-apply current theme to <body> once it exists (script may run in <head>).
    // Safe to call multiple times; also used by pages as an explicit init hook.
    const ensureBodySync = () => apply(get(), false);
    const init = ensureBodySync;

    window.EduTheme = {
        get,
        set,
        toggle,
        apply,
        ensureBodySync,
        init
    };

    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', ensureBodySync, { once: true });
    } else {
        ensureBodySync();
    }

    apply(getStored() || getSystem(), false);

    if (window.matchMedia) {
        const systemTheme = window.matchMedia('(prefers-color-scheme: dark)');
        const handleSystemThemeChange = () => {
            if (!getStored()) {
                apply(getSystem(), false);
            }
        };

        if (typeof systemTheme.addEventListener === 'function') {
            systemTheme.addEventListener('change', handleSystemThemeChange);
        } else if (typeof systemTheme.addListener === 'function') {
            systemTheme.addListener(handleSystemThemeChange);
        }
    }
})();
