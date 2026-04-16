(function () {
    function escapeHtml(value) {
        return String(value || '')
            .replace(/&/g, '&amp;')
            .replace(/</g, '&lt;')
            .replace(/>/g, '&gt;')
            .replace(/"/g, '&quot;')
            .replace(/'/g, '&#039;');
    }

    function getLocale() {
        const pageLang = (document.documentElement.getAttribute('lang') || '').trim().toLowerCase();
        return pageLang.indexOf('ar') === 0 ? 'ar' : 'en';
    }

    function getEndpoint(slot) {
        if (slot && slot.dataset && slot.dataset.announcementEndpoint) {
            return slot.dataset.announcementEndpoint;
        }
        if (window.EduAnnouncementsConfig && window.EduAnnouncementsConfig.endpoint) {
            return window.EduAnnouncementsConfig.endpoint;
        }
        return 'public_announcements.php';
    }

    function getDismissStore(mode) {
        if (mode === 'browser') {
            return window.localStorage;
        }
        if (mode === 'session') {
            return window.sessionStorage;
        }
        return null;
    }

    function buildDismissKey(item) {
        return 'edu-announcement-dismissed:' + item.id + ':' + (item.updated_at || 'na');
    }

    function isDismissed(item) {
        if (!item || !item.dismiss_mode || item.dismiss_mode === 'none') {
            return false;
        }

        try {
            const store = getDismissStore(item.dismiss_mode);
            if (!store) {
                return false;
            }

            const raw = store.getItem(buildDismissKey(item));
            if (!raw) {
                return false;
            }

            const payload = JSON.parse(raw);
            if (!payload || !payload.expires_at) {
                return false;
            }

            if (Date.now() > Number(payload.expires_at)) {
                store.removeItem(buildDismissKey(item));
                return false;
            }

            return true;
        } catch (_) {
            return false;
        }
    }

    function dismiss(item) {
        if (!item || !item.dismiss_mode || item.dismiss_mode === 'none') {
            return;
        }

        try {
            const store = getDismissStore(item.dismiss_mode);
            if (!store) {
                return;
            }

            const ttlDays = Math.max(1, parseInt(item.dismiss_ttl_days || 30, 10));
            const expiresAt = Date.now() + (ttlDays * 24 * 60 * 60 * 1000);
            store.setItem(buildDismissKey(item), JSON.stringify({
                expires_at: expiresAt
            }));
        } catch (_) {
            // Never block UI because storage is unavailable.
        }
    }

    const iconMap = {
        bullhorn: 'fas fa-bullhorn',
        sparkles: 'fas fa-sparkles',
        ticket: 'fas fa-ticket-alt',
        book: 'fas fa-book-open',
        rocket: 'fas fa-rocket',
        wrench: 'fas fa-wrench',
        bell: 'fas fa-bell',
        star: 'fas fa-star'
    };

    function toneMeta(style) {
        const tones = {
            info: {
                shell: 'from-sky-50 to-white border-sky-200 text-slate-900',
                accent: 'bg-sky-100 text-sky-700',
                badge: 'bg-sky-600 text-white',
                cta: 'bg-sky-600 text-white'
            },
            success: {
                shell: 'from-emerald-50 to-white border-emerald-200 text-slate-900',
                accent: 'bg-emerald-100 text-emerald-700',
                badge: 'bg-emerald-600 text-white',
                cta: 'bg-emerald-600 text-white'
            },
            warning: {
                shell: 'from-amber-50 to-white border-amber-200 text-slate-900',
                accent: 'bg-amber-100 text-amber-700',
                badge: 'bg-amber-500 text-white',
                cta: 'bg-amber-500 text-white'
            },
            highlight: {
                shell: 'from-indigo-50 via-white to-fuchsia-50 border-indigo-200 text-slate-900',
                accent: 'bg-indigo-100 text-indigo-700',
                badge: 'bg-fuchsia-600 text-white',
                cta: 'bg-slate-900 text-white'
            }
        };

        return tones[style] || tones.info;
    }

    function closeButton(item) {
        if (!item || !item.dismiss_mode || item.dismiss_mode === 'none') {
            return '';
        }

        return '<button type="button" data-announcement-dismiss="' + escapeHtml(item.id) + '" data-dismiss-mode="' + escapeHtml(item.dismiss_mode) + '" data-dismiss-ttl="' + escapeHtml(item.dismiss_ttl_days || 30) + '" data-updated-at="' + escapeHtml(item.updated_at || '') + '" class="shrink-0 rounded-full border border-slate-200 bg-white/90 px-2 py-1 text-xs font-bold text-slate-500 transition hover:text-slate-900" aria-label="Dismiss announcement"><i class="fas fa-times"></i></button>';
    }

    function toggleWrapper(slot, visible) {
        if (!slot || !slot.closest) {
            return;
        }

        const wrapper = slot.closest('[data-announcement-wrapper]');
        if (!wrapper) {
            return;
        }

        wrapper.classList.toggle('hidden', !visible);
    }

    function renderBanner(items) {
        return '<div class="space-y-3">' + items.map(function (item) {
            const tone = toneMeta(item.style);
            const iconClass = iconMap[item.icon] || iconMap.bullhorn;
            return '' +
                '<article data-announcement-id="' + escapeHtml(item.id) + '" data-dismiss-mode="' + escapeHtml(item.dismiss_mode || 'none') + '" data-dismiss-ttl="' + escapeHtml(item.dismiss_ttl_days || 30) + '" data-updated-at="' + escapeHtml(item.updated_at || '') + '" class="rounded-2xl border bg-gradient-to-r ' + tone.shell + ' px-4 py-4 shadow-sm">' +
                    '<div class="flex flex-col gap-3 md:flex-row md:items-center md:justify-between">' +
                        '<div class="flex items-start gap-3 min-w-0">' +
                            '<div class="mt-0.5 flex h-10 w-10 shrink-0 items-center justify-center rounded-2xl ' + tone.accent + '">' +
                                '<i class="' + escapeHtml(iconClass) + '"></i>' +
                            '</div>' +
                            '<div class="min-w-0">' +
                                '<div class="flex flex-wrap items-center gap-2">' +
                                    '<span class="font-bold text-slate-900">' + escapeHtml(item.title || '') + '</span>' +
                                    (item.badge ? '<span class="inline-flex rounded-full px-2.5 py-1 text-[10px] font-extrabold uppercase tracking-[0.14em] ' + tone.badge + '">' + escapeHtml(item.badge) + '</span>' : '') +
                                    (item.is_pinned ? '<span class="inline-flex rounded-full bg-slate-900 px-2.5 py-1 text-[10px] font-extrabold uppercase tracking-[0.14em] text-white">Pinned</span>' : '') +
                                '</div>' +
                                (item.body ? '<p class="mt-1 text-sm text-slate-600">' + escapeHtml(item.body) + '</p>' : '') +
                            '</div>' +
                        '</div>' +
                        '<div class="flex items-center gap-2">' +
                            (item.cta_label && item.cta_url ? '<a class="inline-flex items-center justify-center rounded-full px-4 py-2 text-sm font-bold ' + tone.cta + '" href="' + escapeHtml(item.cta_url) + '">' + escapeHtml(item.cta_label) + '</a>' : '') +
                            closeButton(item) +
                        '</div>' +
                    '</div>' +
                '</article>';
        }).join('') + '</div>';
    }

    function renderCards(items) {
        return '<div class="grid gap-4 md:grid-cols-2 xl:grid-cols-3">' + items.map(function (item) {
            const tone = toneMeta(item.style);
            const iconClass = iconMap[item.icon] || iconMap.bullhorn;
            return '' +
                '<article data-announcement-id="' + escapeHtml(item.id) + '" data-dismiss-mode="' + escapeHtml(item.dismiss_mode || 'none') + '" data-dismiss-ttl="' + escapeHtml(item.dismiss_ttl_days || 30) + '" data-updated-at="' + escapeHtml(item.updated_at || '') + '" class="group rounded-3xl border bg-gradient-to-br ' + tone.shell + ' p-5 shadow-[0_28px_70px_-42px_rgba(15,23,42,0.45)] transition duration-300 hover:-translate-y-1 hover:shadow-[0_34px_80px_-38px_rgba(6,78,59,0.28)]">' +
                    '<div class="flex items-start justify-between gap-3">' +
                        '<div class="flex h-11 w-11 items-center justify-center rounded-2xl ' + tone.accent + ' shadow-sm">' +
                            '<i class="' + escapeHtml(iconClass) + '"></i>' +
                        '</div>' +
                        '<div class="flex items-center gap-2">' +
                            (item.badge ? '<span class="inline-flex rounded-full px-3 py-1 text-[11px] font-extrabold uppercase tracking-[0.12em] ' + tone.badge + '">' + escapeHtml(item.badge) + '</span>' : '') +
                            closeButton(item) +
                        '</div>' +
                    '</div>' +
                    '<div class="mt-4">' +
                        '<div class="text-lg font-extrabold text-slate-900">' + escapeHtml(item.title || '') + '</div>' +
                        (item.body ? '<p class="mt-2 text-sm leading-6 text-slate-600">' + escapeHtml(item.body) + '</p>' : '') +
                    '</div>' +
                    '<div class="mt-4 flex items-center justify-between gap-3">' +
                        '<span class="text-xs font-semibold text-slate-500">' + (item.is_pinned ? 'Pinned update' : 'What’s new') + '</span>' +
                        (item.cta_label && item.cta_url ? '<a class="inline-flex items-center gap-2 rounded-full border border-slate-200 bg-white/95 px-3 py-1.5 text-xs font-bold text-slate-800 shadow-sm transition group-hover:border-emerald-200 group-hover:text-emerald-700" href="' + escapeHtml(item.cta_url) + '">' + escapeHtml(item.cta_label) + '<i class="fas fa-arrow-right text-[10px]"></i></a>' : '') +
                    '</div>' +
                '</article>';
        }).join('') + '</div>';
    }

    function renderAuth(items) {
        return '<div class="space-y-3">' + items.map(function (item) {
            const tone = toneMeta(item.style);
            const iconClass = iconMap[item.icon] || iconMap.bullhorn;
            return '' +
                '<article data-announcement-id="' + escapeHtml(item.id) + '" data-dismiss-mode="' + escapeHtml(item.dismiss_mode || 'none') + '" data-dismiss-ttl="' + escapeHtml(item.dismiss_ttl_days || 30) + '" data-updated-at="' + escapeHtml(item.updated_at || '') + '" class="rounded-2xl border bg-gradient-to-r ' + tone.shell + ' px-4 py-4 shadow-sm">' +
                    '<div class="flex items-start gap-3">' +
                        '<div class="mt-0.5 flex h-10 w-10 shrink-0 items-center justify-center rounded-2xl ' + tone.accent + '">' +
                            '<i class="' + escapeHtml(iconClass) + '"></i>' +
                        '</div>' +
                        '<div class="min-w-0 flex-1">' +
                            '<div class="flex flex-wrap items-center gap-2">' +
                                '<span class="font-bold text-slate-900">' + escapeHtml(item.title || '') + '</span>' +
                                (item.badge ? '<span class="inline-flex rounded-full px-2.5 py-1 text-[10px] font-extrabold uppercase tracking-[0.14em] ' + tone.badge + '">' + escapeHtml(item.badge) + '</span>' : '') +
                            '</div>' +
                            (item.body ? '<p class="mt-1 text-sm text-slate-600">' + escapeHtml(item.body) + '</p>' : '') +
                            (item.cta_label && item.cta_url ? '<div class="mt-3"><a class="inline-flex items-center gap-2 text-sm font-semibold text-slate-900" href="' + escapeHtml(item.cta_url) + '">' + escapeHtml(item.cta_label) + '<i class="fas fa-arrow-right text-xs"></i></a></div>' : '') +
                        '</div>' +
                        closeButton(item) +
                    '</div>' +
                '</article>';
        }).join('') + '</div>';
    }

    function renderSlot(slot, items) {
        const placement = slot.dataset.announcementSlot || '';
        if (!items.length) {
            slot.innerHTML = '';
            slot.classList.add('hidden');
            toggleWrapper(slot, false);
            return;
        }

        slot.classList.remove('hidden');
        toggleWrapper(slot, true);

        if (placement === 'landing_cards') {
            slot.innerHTML = renderCards(items);
            return;
        }

        if (placement === 'auth_banner') {
            slot.innerHTML = renderAuth(items);
            return;
        }

        slot.innerHTML = renderBanner(items);
    }

    async function loadSlot(slot) {
        const placement = slot.dataset.announcementSlot || '';
        if (!placement) {
            return;
        }

        const locale = slot.dataset.announcementLocale || getLocale();
        const endpoint = getEndpoint(slot);
        const url = new URL(endpoint, window.location.href);
        url.searchParams.set('placement', placement);
        url.searchParams.set('locale', locale);

        const limit = slot.dataset.announcementLimit;
        if (limit) {
            url.searchParams.set('limit', limit);
        }

        try {
            const response = await fetch(url.toString(), {
                credentials: 'same-origin',
                headers: {
                    'X-Requested-With': 'XMLHttpRequest'
                }
            });
            const payload = await response.json();
            if (!payload || !payload.success || !payload.data || !Array.isArray(payload.data.items)) {
                slot.innerHTML = '';
                slot.classList.add('hidden');
                return;
            }

            const items = payload.data.items.filter(function (item) {
                return !isDismissed(item);
            });

            renderSlot(slot, items);
        } catch (_) {
            slot.innerHTML = '';
            slot.classList.add('hidden');
        }
    }

    document.addEventListener('click', function (event) {
        const button = event.target.closest('[data-announcement-dismiss]');
        if (!button) {
            return;
        }

        const article = button.closest('article');
        const item = {
            id: button.getAttribute('data-announcement-dismiss'),
            dismiss_mode: button.dataset.dismissMode || article?.dataset.dismissMode || 'browser',
            dismiss_ttl_days: button.dataset.dismissTtl || article?.dataset.dismissTtl || 30,
            updated_at: button.dataset.updatedAt || article?.dataset.updatedAt || 'na'
        };
        dismiss(item);

        if (article) {
            article.remove();
        }

        const slot = button.closest('[data-announcement-slot]');
        if (slot && !slot.querySelector('article')) {
            slot.innerHTML = '';
            slot.classList.add('hidden');
        }
    });

    async function init() {
        const slots = Array.from(document.querySelectorAll('[data-announcement-slot]'));
        if (!slots.length) {
            return;
        }

        await Promise.all(slots.map(loadSlot));
    }

    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', function () {
            try {
                init();
            } catch (_) {
                // Never block page load because of announcements.
            }
        });
    } else {
        try {
            init();
        } catch (_) {
            // Never block page load because of announcements.
        }
    }
})();
