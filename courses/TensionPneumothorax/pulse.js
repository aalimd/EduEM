(function () {
    'use strict';
    var doc = document;

    /* Theme — integrates platform localStorage keys */
    var root = doc.documentElement;
    var stored = null;
    try { stored = localStorage.getItem('theme') || localStorage.getItem('edu-platform-theme'); } catch (e) {}
    if (stored === 'light' || stored === 'dark') {
        root.setAttribute('data-theme', stored);
    } else if (window.matchMedia && window.matchMedia('(prefers-color-scheme: light)').matches) {
        root.setAttribute('data-theme', 'light');
    }
    var themeBtn = doc.getElementById('plThemeBtn');
    if (themeBtn) themeBtn.addEventListener('click', function () {
        var next = root.getAttribute('data-theme') === 'dark' ? 'light' : 'dark';
        root.setAttribute('data-theme', next);
        try { localStorage.setItem('theme', next); localStorage.setItem('edu-platform-theme', next); } catch (e) {}
    });

    /* Spine progress */
    var fill = doc.getElementById('plFill');
    function onScroll() {
        if (!fill) return;
        var h = doc.documentElement.scrollHeight - window.innerHeight;
        fill.style.height = (h > 0 ? Math.min(100, (window.scrollY / h) * 100) : 0) + '%';
    }
    window.addEventListener('scroll', onScroll, { passive: true });
    onScroll();

    /* Chapter jump buttons */
    Array.prototype.forEach.call(doc.querySelectorAll('[data-pl-jump]'), function (btn) {
        btn.addEventListener('click', function () {
            var t = doc.getElementById(btn.getAttribute('data-pl-jump'));
            if (t) t.scrollIntoView({ behavior: 'smooth', block: 'start' });
        });
    });

    /* Reveal on scroll */
    if ('IntersectionObserver' in window) {
        var rv = new IntersectionObserver(function (entries) {
            entries.forEach(function (en) {
                if (en.isIntersecting) { en.target.classList.add('is-in'); rv.unobserve(en.target); }
            });
        }, { threshold: 0.08 });
        Array.prototype.forEach.call(doc.querySelectorAll('.pl-rv'), function (el) { rv.observe(el); });

        /* Chapter active state on spine dots + ghost numerals */
        var dots = Array.prototype.slice.call(doc.querySelectorAll('.pl-spine__dot'));
        var spy = new IntersectionObserver(function (entries) {
            entries.forEach(function (en) {
                if (!en.isIntersecting) return;
                dots.forEach(function (d) {
                    d.classList.toggle('is-active', d.getAttribute('data-pl-jump') === en.target.id);
                });
            });
        }, { rootMargin: '-35% 0px -55% 0px' });
        Array.prototype.forEach.call(doc.querySelectorAll('.pl-chapter'), function (c) { spy.observe(c); });
    } else {
        Array.prototype.forEach.call(doc.querySelectorAll('.pl-rv'), function (el) { el.classList.add('is-in'); });
    }

    /* ---------- Vitals state machine ---------- */
    var STAGES = {
        tension:      { hr: 132, bp: '82/58',  sp: 91, rr: 30, status: 'TENSION PHYSIOLOGY' },
        decompressed: { hr: 112, bp: '98/64',  sp: 95, rr: 22, status: 'DECOMPRESSED — GET THE DRAIN' },
        drained:      { hr: 94,  bp: '114/72', sp: 97, rr: 18, status: 'POST-DRAIN — IMPROVING' },
        stable:       { hr: 78,  bp: '124/78', sp: 98, rr: 15, status: 'STABLE FOR ICU' }
    };
    var body = doc.body;
    function animNum(el, target) {
        if (!el) return;
        var from = parseInt(el.textContent, 10) || 0;
        var t0 = null;
        function tick(ts) {
            if (t0 === null) t0 = ts;
            var k = Math.min(1, (ts - t0) / 600);
            el.textContent = Math.round(from + (target - from) * (1 - Math.pow(1 - k, 3)));
            if (k < 1) requestAnimationFrame(tick);
        }
        requestAnimationFrame(tick);
    }
    function setStage(name) {
        if (!STAGES[name] || body.getAttribute('data-stage') === name) return;
        body.setAttribute('data-stage', name);
        var s = STAGES[name];
        animNum(doc.getElementById('vHr'), s.hr);
        animNum(doc.getElementById('vSp'), s.sp);
        animNum(doc.getElementById('vRr'), s.rr);
        var bp = doc.getElementById('vBp');
        var st = doc.getElementById('vStatus');
        if (bp) bp.textContent = s.bp;
        if (st) st.textContent = s.status;
        drawWave(s.hr);
    }

    /* ---------- ECG-style waveform (parametric) ---------- */
    var waveEl = doc.getElementById('plWave');
    function drawWave(rate) {
        if (!waveEl) return;
        var W = 220, H = 34, base = 26;
        var cycles = rate >= 120 ? 4 : 3;
        var amp = rate >= 120 ? 16 : 12;
        var seg = W / cycles;
        var d = '';
        for (var c = 0; c < cycles; c++) {
            var x = c * seg;
            d += 'M' + x.toFixed(1) + ',' + base;
            x += seg * 0.18; d += ' L' + x.toFixed(1) + ',' + base;                       // baseline
            x += seg * 0.06; d += ' L' + x.toFixed(1) + ',' + (base - amp * 0.22).toFixed(1); // P wave
            x += seg * 0.06; d += ' L' + x.toFixed(1) + ',' + base;
            x += seg * 0.05; d += ' L' + x.toFixed(1) + ',' + (base - amp * 0.28).toFixed(1); // Q
            x += seg * 0.05; d += ' L' + x.toFixed(1) + ',' + (base - amp).toFixed(1);        // R
            x += seg * 0.05; d += ' L' + x.toFixed(1) + ',' + (base - amp * 0.2).toFixed(1);  // S
            x += seg * 0.07; d += ' L' + x.toFixed(1) + ',' + base;
            x += seg * 0.14; d += ' L' + x.toFixed(1) + ',' + (base - amp * 0.34).toFixed(1); // T
            x += seg * 0.12; d += ' L' + x.toFixed(1) + ',' + base;
            x += seg * 0.32; d += ' L' + x.toFixed(1) + ',' + base;
        }
        waveEl.setAttribute('d', d);
        waveEl.setAttribute('viewBox', '0 0 ' + W + ' ' + H);
    }

    /* Stage driven by chapter visibility */
    function stageForChapter(id) {
        switch (id) {
            case 'ch6':
            case 'ch7':
            case 'ch8':
            case 'ch9':
                return 'drained';
            case 'ch10':
            case 'ch11':
            case 'quiz':
                return 'stable';
            default:
                return body.getAttribute('data-lab-win') === '1' ? 'decompressed' : 'tension';
        }
    }
    if ('IntersectionObserver' in window && doc.getElementById('ch1')) {
        var vitalsSpy = new IntersectionObserver(function (entries) {
            entries.forEach(function (en) { if (en.isIntersecting) setStage(stageForChapter(en.target.id)); });
        }, { rootMargin: '-30% 0px -50% 0px' });
        Array.prototype.forEach.call(doc.querySelectorAll('.pl-chapter'), function (c) { vitalsSpy.observe(c); });
    }

    /* ---------- Decision lab ---------- */
    var labWin = false;
    var triesEl = doc.getElementById('labTries');
    var fb = doc.getElementById('labFeedback');
    var attempts = 0;
    var EXPLAIN = {
        A: 'Correct — 2nd intercostal space at the midclavicular line is the classic site. Insert just above the 3rd rib to spare the neurovascular bundle.',
        B: 'Too medial — that risks the internal mammary vessels and the mediastinum itself.',
        C: 'Too low — the 8th space meets liver on the right or spleen on the left.',
        D: 'Also correct in modern guidance — 4th/5th ICS anterior axillary line (ATLS-preferred alternative). Either accepted answer wins this lab.'
    };
    function labResult(site) {
        attempts += 1;
        if (triesEl) triesEl.textContent = 'attempts: ' + attempts;
        var good = (site === 'A' || site === 'D') && !labWin;
        Array.prototype.forEach.call(doc.querySelectorAll('.pl-site'), function (b) {
            var s = b.getAttribute('data-site');
            b.classList.toggle('is-right', good && s === site);
            b.classList.toggle('is-wrong', !good && s === site);
            if (!good) b.disabled = true;
        });
        Array.prototype.forEach.call(doc.querySelectorAll('.torso-dot'), function (g) {
            var s = g.getAttribute('data-site');
            g.classList.toggle('is-hit', good && s === site);
            g.classList.toggle('is-miss', !good && s === site);
            g.setAttribute('aria-pressed', String(g.getAttribute('aria-pressed') === 'true'));
        });
        if (fb) {
            fb.className = 'pl-feedback ' + (good ? 'is-ok' : 'is-bad');
            fb.textContent = EXPLAIN[site] || '';
        }
        if (good) {
            labWin = true;
            body.setAttribute('data-lab-win', '1');
            setStage('decompressed');
        }
    }
    Array.prototype.forEach.call(doc.querySelectorAll('.pl-site, .torso-dot'), function (el) {
        el.addEventListener('click', function () { labResult(el.getAttribute('data-site')); });
        el.addEventListener('keydown', function (e) {
            if (e.key === 'Enter' || e.key === ' ') { e.preventDefault(); labResult(el.getAttribute('data-site')); }
        });
    });

    /* ---------- Flashcards ---------- */
    Array.prototype.forEach.call(doc.querySelectorAll('.pl-card'), function (card) {
        function flip() {
            card.classList.toggle('is-flipped');
            card.setAttribute('aria-pressed', card.classList.contains('is-flipped') ? 'true' : 'false');
        }
        card.addEventListener('click', flip);
        card.addEventListener('keydown', function (e) {
            if (e.key === 'Enter' || e.key === ' ') { e.preventDefault(); flip(); }
        });
    });

    /* ---------- Quiz ---------- */
    Array.prototype.forEach.call(doc.querySelectorAll('.pl-q'), function (q) {
        var ans = parseInt(q.getAttribute('data-ans'), 10);
        Array.prototype.forEach.call(q.querySelectorAll('.pl-opt'), function (opt) {
            opt.addEventListener('click', function () {
                if (q.classList.contains('answered')) return;
                q.classList.add('answered');
                var pick = parseInt(opt.getAttribute('data-oi'), 10);
                Array.prototype.forEach.call(q.querySelectorAll('.pl-opt'), function (o) {
                    var oi = parseInt(o.getAttribute('data-oi'), 10);
                    o.disabled = true;
                    if (oi === ans) o.classList.add('is-right');
                    else if (oi === pick) o.classList.add('is-wrong');
                });
            });
        });
    });

    /* ---------- Case scenarios ---------- */
    Array.prototype.forEach.call(doc.querySelectorAll('[data-pl-case]'), function (kase) {
        Array.prototype.forEach.call(kase.querySelectorAll('.pl-opt'), function (opt) {
            opt.addEventListener('click', function () {
                if (kase.classList.contains('answered')) return;
                kase.classList.add('answered');
                var correct = opt.getAttribute('data-correct') === '1';
                Array.prototype.forEach.call(kase.querySelectorAll('.pl-opt'), function (o) {
                    o.disabled = true;
                    if (o.getAttribute('data-correct') === '1') o.classList.add('is-right');
                });
                if (!correct) opt.classList.add('is-wrong');
            });
        });
    });

    /* ---------- Completion ---------- */
    var completeBtn = doc.getElementById('plComplete');
    if (completeBtn) completeBtn.addEventListener('click', function () {
        var courseId = parseInt((doc.querySelector('meta[name="course-id"]') || {}).content || '0', 10);
        var csrf = (doc.querySelector('meta[name="csrf-token"]') || {}).content || '';
        if (!courseId) return;
        completeBtn.disabled = true;
        completeBtn.textContent = 'Recording…';
        var base = doc.documentElement.getAttribute('data-app-base') || '';
        fetch(base + '/api/progress.php?action=mark_completed', {
            method: 'POST',
            credentials: 'same-origin',
            headers: {
                'Content-Type': 'application/x-www-form-urlencoded',
                'X-CSRF-Token': csrf,
                'X-Requested-With': 'XMLHttpRequest'
            },
            body: new URLSearchParams({ course_id: String(courseId), action: 'mark_completed' })
        }).then(function (r) { return r.json(); }).then(function (data) {
            if (data && data.success) {
                completeBtn.textContent = '✓ Completion recorded';
            } else {
                completeBtn.disabled = false;
                completeBtn.textContent = data && data.message ? data.message : 'Try again';
            }
        }).catch(function () {
            completeBtn.disabled = false;
            completeBtn.textContent = 'Network error — try again';
        });
    });

    /* Init waveform */
    drawWave(132);
})();
