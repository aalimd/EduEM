<?php
/** @note PHP 8.4+ runtime target (EduBasic modernization) */
require_once __DIR__ . '/includes/system_settings.php';
require_once __DIR__ . '/includes/asset_helpers.php';
require_once __DIR__ . '/includes/csp.php';
require_once __DIR__ . '/includes/pwa.php';

$appName = htmlspecialchars(getAppBrandName(), ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
?>
<!DOCTYPE html>
<html lang="en" class="scroll-smooth">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $appName ?> - Emergency Medicine Education</title>
    <?php if (function_exists('renderFaviconTags')) { renderFaviconTags(); } ?>

    <?php renderPwaHeadTags(getAppBrandName()); ?>
    <link rel="stylesheet" href="<?php echo htmlspecialchars(asset_relative_url('assets/css/site-fonts.css', ''), ENT_QUOTES); ?>">
    <link rel="stylesheet" href="<?php echo htmlspecialchars(asset_relative_url('assets/vendor/fontawesome/css/all.min.css', ''), ENT_QUOTES); ?>">
    <link rel="stylesheet" href="<?php echo htmlspecialchars(asset_relative_url('assets/css/tailwind-public.css', ''), ENT_QUOTES); ?>">
    <script nonce="<?php echo function_exists('cspNonceAttr') ? cspNonceAttr() : ''; ?>">
        (function initLandingTheme() {
            const root = document.documentElement;
            const readStoredTheme = () => {
                try {
                    const stored = localStorage.getItem('theme') || localStorage.getItem('edu-platform-theme');
                    return stored === 'dark' || stored === 'light' ? stored : null;
                } catch (e) {
                    return null;
                }
            };
            const systemTheme = window.matchMedia && window.matchMedia('(prefers-color-scheme: dark)').matches
                ? 'dark'
                : 'light';

            const applyTheme = (theme, persist) => {
                const next = theme === 'dark' ? 'dark' : 'light';
                root.classList.toggle('dark', next === 'dark');
                root.setAttribute('data-theme', next);
                if (persist) {
                    try {
                        localStorage.setItem('theme', next);
                        localStorage.setItem('edu-platform-theme', next);
                    } catch (e) {
                    }
                }
                return next;
            };

            const initialTheme = readStoredTheme() || systemTheme;
            applyTheme(initialTheme, false);

            window.__landingTheme = {
                get() {
                    return root.classList.contains('dark') ? 'dark' : 'light';
                },
                set(theme, persist = true) {
                    return applyTheme(theme, persist);
                },
                toggle() {
                    return applyTheme(root.classList.contains('dark') ? 'light' : 'dark', true);
                }
            };
        })();
    </script>
    <style>
        :root {
            color-scheme: light dark;
        }

        body {
            font-family: 'Outfit', system-ui, -apple-system, sans-serif;
            background-image:
                radial-gradient(900px 500px at 0% 0%, rgba(5, 150, 105, 0.06), transparent 55%),
                radial-gradient(760px 420px at 100% 6%, rgba(59, 130, 246, 0.05), transparent 42%),
                radial-gradient(700px 400px at 100% 10%, rgba(245, 158, 11, 0.05), transparent 45%);
        }

        /* Hero gradient with abstract clinical background */
        .hero {
            background:
                radial-gradient(900px 500px at 15% 15%, rgba(52, 211, 153, 0.22), transparent 60%),
                radial-gradient(820px 460px at 80% 18%, rgba(59, 130, 246, 0.18), transparent 52%),
                radial-gradient(780px 420px at 88% 8%, rgba(245, 158, 11, 0.16), transparent 48%),
                radial-gradient(1000px 620px at 50% 115%, rgba(5, 150, 105, 0.22), transparent 55%),
                linear-gradient(135deg, #06131f 0%, #10263a 32%, #134e4a 68%, #0a2030 100%);
            position: relative;
            overflow: hidden;
            isolation: isolate;
        }

        .hero::before {
            content: '';
            position: absolute;
            top: -50%;
            left: -50%;
            width: 200%;
            height: 200%;
            background:
                radial-gradient(circle, rgba(52, 211, 153, 0.12) 0%, transparent 48%),
                radial-gradient(circle at 72% 26%, rgba(96, 165, 250, 0.08) 0%, transparent 34%),
                radial-gradient(circle at 80% 20%, rgba(245, 158, 11, 0.10) 0%, transparent 38%);
            animation: heroFloat 20s ease-in-out infinite;
            pointer-events: none;
        }

        .hero::after {
            content: '';
            position: absolute;
            inset: 0;
            background:
                linear-gradient(120deg, rgba(255, 255, 255, 0.03), transparent 35%, transparent 65%, rgba(255, 255, 255, 0.03)),
                repeating-linear-gradient(90deg, rgba(255, 255, 255, 0.06) 0, rgba(255, 255, 255, 0.06) 1px, transparent 1px, transparent 96px),
                repeating-linear-gradient(0deg, rgba(255, 255, 255, 0.04) 0, rgba(255, 255, 255, 0.04) 1px, transparent 1px, transparent 96px);
            opacity: 0.18;
            pointer-events: none;
            mix-blend-mode: screen;
        }

        @keyframes heroFloat {

            0%,
            100% {
                transform: translate(0, 0) rotate(0deg);
            }

            50% {
                transform: translate(-2%, 2%) rotate(5deg);
            }
        }

        /* Glassmorphism */
        .glass {
            backdrop-filter: blur(18px);
            background: rgba(248, 250, 252, 0.72);
            border: 1px solid rgba(148, 163, 184, 0.16);
        }

        .glass-dark {
            backdrop-filter: blur(18px);
            background: rgba(3, 10, 22, 0.72);
            border: 1px solid rgba(52, 211, 153, 0.12);
        }

        /* Card animations */
        .card {
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            position: relative;
            overflow: hidden;
            box-shadow: 0 22px 40px -34px rgba(15, 23, 42, 0.35);
        }

        .card::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.1), transparent);
            transition: left 0.5s;
        }

        .card::after {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 3px;
            background: linear-gradient(90deg, rgba(52, 211, 153, 0.95), rgba(59, 130, 246, 0.72), rgba(245, 158, 11, 0.72));
            transform: scaleX(0.32);
            transform-origin: left;
            transition: transform 0.35s ease;
        }

        .card:hover::before {
            left: 100%;
        }

        .card:hover::after {
            transform: scaleX(1);
        }

        .card:hover {
            transform: translateY(-8px) scale(1.015);
            box-shadow: 0 30px 70px -28px rgba(6, 78, 59, 0.32);
        }

        /* Navigation effects */
        .nav-scrolled {
            box-shadow: 0 22px 45px -26px rgba(2, 12, 24, 0.55);
        }

        .updates-shell {
            position: relative;
            overflow: hidden;
            border-radius: 2rem;
            border: 1px solid rgba(148, 163, 184, 0.18);
            background:
                linear-gradient(145deg, rgba(255, 255, 255, 0.92), rgba(248, 250, 252, 0.84)),
                radial-gradient(circle at top right, rgba(52, 211, 153, 0.12), transparent 42%);
            box-shadow: 0 32px 80px -44px rgba(15, 23, 42, 0.4);
        }

        .dark .updates-shell {
            border-color: rgba(52, 211, 153, 0.12);
            background:
                linear-gradient(145deg, rgba(8, 15, 30, 0.9), rgba(12, 24, 40, 0.82)),
                radial-gradient(circle at top right, rgba(52, 211, 153, 0.14), transparent 42%);
            box-shadow: 0 36px 90px -48px rgba(2, 12, 24, 0.8);
        }

        .updates-shell::before {
            content: '';
            position: absolute;
            inset: 0;
            background:
                linear-gradient(120deg, rgba(255, 255, 255, 0.06), transparent 35%, transparent 68%, rgba(255, 255, 255, 0.04)),
                radial-gradient(circle at 12% 20%, rgba(59, 130, 246, 0.1), transparent 28%);
            pointer-events: none;
        }

        .updates-shell > * {
            position: relative;
            z-index: 1;
        }

        .updates-kicker {
            display: inline-flex;
            align-items: center;
            gap: 0.55rem;
            padding: 0.5rem 0.9rem;
            border-radius: 999px;
            border: 1px solid rgba(52, 211, 153, 0.18);
            background: rgba(255, 255, 255, 0.72);
            color: rgb(5 150 105);
            font-size: 0.72rem;
            font-weight: 800;
            letter-spacing: 0.18em;
            text-transform: uppercase;
        }

        .dark .updates-kicker {
            background: rgba(15, 23, 42, 0.56);
            border-color: rgba(52, 211, 153, 0.18);
            color: rgb(110 231 183);
        }

        @media (hover: none) {
            .card:hover {
                transform: none;
                box-shadow: 0 22px 40px -34px rgba(15, 23, 42, 0.35);
            }
        }

        @supports not ((backdrop-filter: blur(1px)) or (-webkit-backdrop-filter: blur(1px))) {
            .glass,
            .glass-dark,
            .author-box {
                backdrop-filter: none !important;
                -webkit-backdrop-filter: none !important;
            }

            .glass {
                background: rgba(248, 250, 252, 0.94);
            }

            .glass-dark {
                background: rgba(3, 10, 22, 0.94);
            }

            .author-box {
                background: rgba(255, 255, 255, 0.97);
            }

            .dark .author-box {
                background: rgba(3, 10, 22, 0.97);
            }
        }

        /* Tags */
        .tag {
            font-size: .7rem;
            letter-spacing: .03em;
            text-transform: uppercase;
            font-weight: 600;
        }

        /* Modal */
        body.modal-open {
            overflow: hidden;
        }

        #disclaimer-modal {
            transition: opacity 0.3s ease;
        }

        #disclaimer-modal-content {
            animation: modalSlide 0.5s cubic-bezier(0.34, 1.56, 0.64, 1);
        }

        @keyframes modalSlide {
            from {
                transform: translateY(30px) scale(0.95);
                opacity: 0;
            }

            to {
                transform: translateY(0) scale(1);
                opacity: 1;
            }
        }

        /* Author box */
        .author-box {
            position: fixed;
            bottom: 20px;
            left: 20px;
            background: rgba(255, 255, 255, 0.84);
            backdrop-filter: blur(16px);
            color: #123044;
            padding: 12px 18px;
            border-radius: 12px;
            box-shadow: 0 20px 40px -28px rgba(15, 23, 42, 0.4);
            z-index: 1002;
            font-size: 0.9rem;
            display: flex;
            align-items: center;
            border: 1px solid rgba(52, 211, 153, 0.24);
            animation: floatIn 0.5s ease-out;
        }

        @keyframes floatIn {
            from {
                transform: translateY(100px);
                opacity: 0;
            }

            to {
                transform: translateY(0);
                opacity: 1;
            }
        }

        .author-box a {
            color: #047857;
            text-decoration: none;
            font-weight: 600;
        }

        .dark .author-box {
            background: rgba(3, 10, 22, 0.8);
            color: #dbeafe;
            border: 1px solid rgba(52, 211, 153, 0.2);
        }

        .dark .author-box a {
            color: #34d399;
        }

        .author-close-btn {
            background: none;
            border: none;
            font-size: 1.2rem;
            color: #9ca3af;
            cursor: pointer;
            margin-left: 12px;
            padding: 0;
            line-height: 1;
            transition: color 0.2s;
        }

        .author-close-btn:hover {
            color: #6b7280;
        }

        .dark .author-close-btn {
            color: #94a3b8;
        }

        .dark .author-close-btn:hover {
            color: #e2e8f0;
        }

        /* Demo preview card special styling */
        .demo-card {
            background: linear-gradient(135deg, #065f46 0%, #1d4ed8 52%, #f59e0b 100%);
            position: relative;
            overflow: hidden;
            box-shadow: 0 40px 80px -36px rgba(6, 78, 59, 0.48);
        }

        .demo-card::before {
            content: '';
            position: absolute;
            top: -50%;
            right: -50%;
            width: 100%;
            height: 100%;
            background:
                radial-gradient(circle, rgba(255, 255, 255, 0.16) 0%, transparent 56%),
                linear-gradient(130deg, rgba(255, 255, 255, 0.12), transparent 55%);
            animation: demoShine 3s ease-in-out infinite;
        }

        @keyframes demoShine {

            0%,
            100% {
                transform: translate(0, 0);
                opacity: 0.5;
            }

            50% {
                transform: translate(-10%, 10%);
                opacity: 1;
            }
        }

        /* Floating animation for stats */
        .float-stat {
            animation: floatStat 3s ease-in-out infinite;
        }

        .float-stat:nth-child(2) {
            animation-delay: 0.5s;
        }

        .float-stat:nth-child(3) {
            animation-delay: 1s;
        }

        @keyframes floatStat {

            0%,
            100% {
                transform: translateY(0);
            }

            50% {
                transform: translateY(-5px);
            }
        }

        /* Pulse animation for demo badge */
        .pulse-badge {
            animation: pulseBadge 2s ease-in-out infinite;
        }

        @keyframes pulseBadge {

            0%,
            100% {
                box-shadow: 0 0 0 0 rgba(5, 150, 105, 0.4);
            }

            50% {
                box-shadow: 0 0 0 10px rgba(5, 150, 105, 0);
            }
        }

        /* Feature icons hover effect */
        .feature-icon {
            transition: all 0.3s ease;
        }

        .card:hover .feature-icon {
            transform: scale(1.1) rotate(-5deg);
        }

        /* Ripple effect on buttons */
        .btn-ripple {
            position: relative;
            overflow: hidden;
        }

        .btn-ripple::after {
            content: '';
            position: absolute;
            top: 50%;
            left: 50%;
            width: 5px;
            height: 5px;
            background: rgba(255, 255, 255, 0.5);
            opacity: 0;
            border-radius: 100%;
            transform: scale(1);
            transition: all 0s;
        }

        .btn-ripple:active::after {
            opacity: 1;
            transform: scale(100);
            transition: opacity 0.3s, transform 0.3s;
        }

        /* Smooth scroll indicator */
        .scroll-indicator {
            animation: scrollBounce 2s ease-in-out infinite;
        }

        .filter-btn {
            backdrop-filter: blur(14px);
            box-shadow: 0 14px 28px -24px rgba(15, 23, 42, 0.3);
        }

        .filter-btn[data-active="true"] {
            box-shadow: 0 18px 36px -22px rgba(5, 150, 105, 0.52);
            transform: translateY(-1px);
        }

        @media (max-width: 768px) {
            .author-box {
                left: 12px;
                right: 12px;
                bottom: 12px;
                justify-content: space-between;
            }
        }

        @keyframes scrollBounce {

            0%,
            100% {
                transform: translateY(0);
            }

            50% {
                transform: translateY(10px);
            }
        }
    </style>
</head>

<body class="bg-slate-50 text-slate-800 dark:bg-slate-950 dark:text-slate-100">
    <!-- Disclaimer Modal (Blocking) -->
    <div id="disclaimer-modal"
        class="fixed inset-0 bg-slate-950/85 backdrop-blur-sm flex items-center justify-center p-4 z-[9999] hidden transition-opacity duration-300">
        <div id="disclaimer-modal-content"
            class="bg-white/95 dark:bg-slate-900/95 rounded-2xl shadow-2xl w-full max-w-lg p-8 text-center border border-sky-100/80 dark:border-sky-900/40 relative overflow-hidden transform scale-95 opacity-0 transition-all duration-300">
            <div
                class="w-16 h-16 mx-auto mb-4 rounded-full bg-gradient-to-br from-sky-100 to-indigo-100 dark:from-sky-900/40 dark:to-indigo-900/40 flex items-center justify-center">
                <i class="fas fa-circle-info text-3xl text-sky-600 dark:text-sky-400"></i>
            </div>
            <h2 class="text-2xl font-bold mb-3 text-slate-800 dark:text-slate-100">Beta Version Notice</h2>
            <div class="space-y-4 mb-8 text-slate-600 dark:text-slate-300 leading-relaxed text-sm md:text-base">
                <p>This is a <strong>validating beta version</strong> of <?= $appName ?>.</p>
                <div
                    class="bg-amber-50 dark:bg-amber-900/20 p-4 rounded-xl border border-amber-200/70 dark:border-amber-900/40">
                    <p class="font-semibold text-amber-800 dark:text-amber-300">
                        <i class="fa-solid fa-circle-exclamation mr-2"></i>Content is not for clinical use.
                    </p>
                    <p class="text-xs mt-1 text-amber-700/90 dark:text-amber-200/80">Do not use for direct patient care
                        decisions.</p>
                </div>
                <p>By proceeding, you acknowledge that this platform is for educational and testing purposes only.</p>
            </div>
            <button id="agree-btn"
                class="w-full px-6 py-4 rounded-xl bg-gradient-to-r from-sky-600 to-indigo-600 hover:from-sky-700 hover:to-indigo-700 text-white font-bold text-lg shadow-lg hover:shadow-xl transition-all duration-300 transform hover:scale-[1.02] btn-ripple ring-2 ring-offset-2 ring-sky-500 dark:ring-offset-slate-900">
                I Understand & Agree
            </button>
        </div>
    </div>

    <!-- Welcome Modal -->
    <div id="welcome-modal"
        class="fixed inset-0 bg-slate-950/80 backdrop-blur-md flex items-center justify-center p-4 z-[9998] hidden transition-opacity duration-300">
        <div id="welcome-modal-content"
            class="bg-white/95 dark:bg-slate-900/95 rounded-2xl shadow-2xl shadow-slate-950/20 w-full max-w-lg p-8 text-center border border-white/80 dark:border-white/10 relative overflow-hidden transform scale-95 opacity-0 transition-all duration-300">
            <div class="absolute inset-x-0 top-0 h-1 bg-gradient-to-r from-emerald-400 via-blue-500 to-sky-400"></div>
            <div class="absolute inset-0 bg-gradient-to-br from-emerald-500/[0.08] via-transparent to-blue-500/[0.08] pointer-events-none"></div>

            <div class="relative">
                <div
                    class="inline-flex items-center gap-2 px-3 py-1.5 rounded-full bg-emerald-50 text-emerald-700 dark:bg-emerald-500/10 dark:text-emerald-200 text-xs font-bold uppercase tracking-wider mb-5">
                    <span class="w-2 h-2 rounded-full bg-emerald-500"></span>
                    Free registration
                </div>
            </div>

            <div class="w-16 h-16 mx-auto mb-6 flex items-center justify-center relative">
                <div
                    class="relative w-16 h-16 rounded-2xl bg-gradient-to-br from-emerald-500 to-blue-500 flex items-center justify-center shadow-lg shadow-emerald-950/20">
                    <i class="fas fa-graduation-cap text-3xl text-white"></i>
                </div>
            </div>

            <h2 class="text-3xl font-extrabold mb-3 text-slate-900 dark:text-white">Welcome to EM Edu | أهلاً بكم</h2>

            <div class="text-slate-600 dark:text-slate-300 mb-8 leading-relaxed text-base md:text-lg space-y-4">
                <p>
                    Registration is free. Take your time, explore the lessons, and use EM Edu as a simple place to
                    study emergency medicine step by step.
                </p>
                <p dir="rtl" lang="ar">
                    التسجيل مجاني. خذوا وقتكم في تصفح الدروس، واجعلوا EM Edu مساحة بسيطة تساعدكم على تعلّم طب
                    الطوارئ خطوة بخطوة.
                </p>
            </div>

            <p class="text-sm text-emerald-700 dark:text-emerald-300 font-semibold mb-4">
                Dr. AbdulRahman Alzahrani
            </p>

            <button id="welcome-close-btn"
                class="w-full px-6 py-3.5 rounded-xl bg-gradient-to-r from-emerald-500 via-blue-500 to-emerald-600 hover:from-emerald-600 hover:via-blue-600 hover:to-emerald-700 text-white font-bold text-lg shadow-lg shadow-emerald-950/20 hover:shadow-emerald-500/30 transition-all duration-300 transform hover:scale-[1.02] btn-ripple">
                Start Learning | ابدأ التعلم
            </button>
        </div>
    </div>

    <!-- Header -->
    <header class="fixed inset-x-0 top-0 z-50 transition-all duration-300">
        <nav id="topnav" class="mx-auto max-w-6xl px-4 py-3 rounded-b-2xl mt-2 transition-all duration-300">
            <div class="flex items-center justify-between">
                <a href="#" class="flex items-center gap-2 font-extrabold text-xl tracking-tight group">
                    <div
                        class="w-10 h-10 rounded-xl bg-gradient-to-br from-primary to-primary-dark flex items-center justify-center text-white transition-transform group-hover:scale-110 group-hover:rotate-6">
                        <i class="fa-solid fa-graduation-cap"></i>
                    </div>
                    <span class="bg-gradient-to-r from-primary to-primary-dark bg-clip-text text-transparent"><?= $appName ?></span>
                </a>
                <div class="hidden md:flex items-center gap-6 text-sm font-medium">
                    <a href="#about" class="hover:text-primary transition-colors">About</a>
                    <a href="#modules" class="hover:text-primary transition-colors">Modules</a>
                    <a href="#contact" class="hover:text-primary transition-colors">Contact</a>
                    <a href="auth/login.php"
                        class="px-5 py-2.5 rounded-xl bg-gradient-to-r from-primary to-primary-dark hover:from-primary-dark hover:to-primary text-white font-semibold transition-all duration-300 transform hover:scale-105 btn-ripple">Login</a>
                    <button data-action="open-pwa-install-guide"
                        class="hidden pwa-install-trigger px-5 py-2.5 rounded-xl border border-primary/20 hover:bg-primary/5 text-primary font-semibold transition-all duration-300">
                        <i class="fas fa-mobile-screen mr-2"></i>Install App
                    </button>
                    <button id="themeToggle"
                        class="w-10 h-10 rounded-xl ring-1 ring-slate-200/70 dark:ring-white/10 hover:bg-slate-100 dark:hover:bg-white/10 transition-all"
                        aria-label="Switch to dark mode" aria-pressed="false" title="Switch to dark mode">
                        <i class="fa-solid fa-moon hidden dark:inline-block"></i>
                        <i class="fa-solid fa-sun dark:hidden"></i>
                    </button>
                </div>
                <button id="menuBtn"
                    class="md:hidden w-10 h-10 rounded-xl ring-1 ring-slate-200/70 dark:ring-white/10 transition-all hover:bg-slate-100 dark:hover:bg-white/10"
                    aria-label="Open menu">
                    <i class="fa-solid fa-bars"></i>
                </button>
            </div>
            <div id="mobileMenu"
                class="hidden md:hidden mt-4 space-y-2 text-sm bg-white dark:bg-slate-900 rounded-xl p-4 shadow-lg">
                <a href="#about"
                    class="block px-4 py-3 rounded-lg hover:bg-slate-100 dark:hover:bg-white/10 transition-colors">About</a>
                <a href="#modules"
                    class="block px-4 py-3 rounded-lg hover:bg-slate-100 dark:hover:bg-white/10 transition-colors">Modules</a>
                <a href="#contact"
                    class="block px-4 py-3 rounded-lg hover:bg-slate-100 dark:hover:bg-white/10 transition-colors">Contact</a>
                <button data-action="open-pwa-install-guide"
                    class="hidden pwa-install-trigger w-full text-left px-4 py-3 rounded-lg hover:bg-slate-100 dark:hover:bg-white/10 transition-colors text-primary font-semibold">
                    <i class="fas fa-mobile-screen mr-2"></i>Install App
                </button>
                <a href="auth/login.php"
                    class="block px-4 py-3 rounded-lg bg-gradient-to-r from-primary to-primary-dark text-white font-semibold text-center">Login</a>
                <button id="themeToggleM"
                    class="w-full px-4 py-3 rounded-lg ring-1 ring-slate-200/70 dark:ring-white/10 hover:bg-slate-100 dark:hover:bg-white/10 transition-colors"
                    aria-label="Switch to dark mode" aria-pressed="false" title="Switch to dark mode">Toggle
                    Theme</button>
            </div>
        </nav>
    </header>

    <!-- Hero -->
    <section class="hero text-white pt-28 md:pt-36 pb-24 relative">
        <div class="max-w-6xl mx-auto px-4 relative z-10">
            <div class="mb-8 md:mb-10" data-announcement-slot="landing_banner" data-announcement-limit="2"></div>
            <div class="grid md:grid-cols-2 gap-12 items-center">
                <div>
                    <div
                        class="inline-flex items-center gap-2 px-4 py-2 rounded-full bg-white/10 backdrop-blur-sm border border-white/20 mb-6 text-sm">
                        <span class="w-2 h-2 rounded-full bg-green-400 animate-pulse"></span>
                        <span class="text-white/90">Adaptive emergency learning beta</span>
                    </div>
                    <h1 class="text-4xl md:text-6xl font-extrabold leading-tight mb-6">
                        Emergency Medicine,
                        <span class="bg-gradient-to-r from-emerald-300 via-blue-300 to-amber-300 bg-clip-text text-transparent">
                            clarified.</span>
                    </h1>
                    <p class="text-lg md:text-xl text-white/80 max-w-xl mb-8 leading-relaxed">
                        High-yield, evidence-based modules built for fast, confident emergency department decisions.
                    </p>

                    <!-- Demo Preview Highlight -->
                    <div class="mb-8 p-5 bg-white/8 backdrop-blur-md border border-white/15 rounded-2xl shadow-[0_25px_60px_-35px_rgba(2,12,24,0.9)]">
                        <div class="flex items-center gap-3 mb-3">
                            <div
                                class="w-10 h-10 rounded-xl bg-gradient-to-br from-emerald-400 to-blue-500 flex items-center justify-center shadow-lg shadow-emerald-950/30">
                                <i class="fa-solid fa-play text-white"></i>
                            </div>
                            <div class="flex-1">
                                <span class="text-white font-bold">Start With a Free Sample Course</span>
                                <p class="text-white/70 text-sm">Open a real emergency medicine lesson now. No login required.</p>
                            </div>
                            <span
                                class="px-3 py-1.5 bg-emerald-400/20 text-emerald-100 rounded-full text-xs font-semibold pulse-badge">PREVIEW</span>
                        </div>
                        <p class="text-white/75 text-sm mb-4">Preview the Abdominal Pain course to see the teaching style, slide design, and quiz format before creating your account.</p>
                        <div class="flex flex-col sm:flex-row gap-3">
                            <a href="courses/AbdominalPainDemo/"
                                class="inline-flex items-center justify-center flex-1 px-6 py-3 rounded-xl bg-gradient-to-r from-emerald-500 via-blue-500 to-emerald-600 hover:from-emerald-600 hover:via-blue-600 hover:to-emerald-700 transition-all duration-300 font-bold text-white shadow-lg hover:shadow-xl transform hover:scale-[1.02] btn-ripple">
                                <i class="fa-solid fa-play-circle mr-2"></i>Open Free Demo <i
                                    class="fa-solid fa-arrow-right ml-2"></i>
                            </a>
                            <a href="auth/register.php"
                                class="inline-flex items-center justify-center px-6 py-3 rounded-xl ring-1 ring-white/20 bg-white/5 hover:bg-white/12 transition-all duration-300 font-semibold text-white">
                                Create Free Account
                            </a>
                        </div>
                    </div>

                    <!-- Primary actions -->
                    <div class="flex flex-col sm:flex-row gap-3">
                        <a href="auth/login.php"
                            class="inline-flex items-center justify-center px-6 py-3.5 rounded-xl bg-white text-slate-900 hover:bg-slate-100 transition-all duration-300 font-semibold shadow-lg hover:shadow-xl transform hover:scale-[1.02] btn-ripple">
                            Get Started <i class="fa-solid fa-arrow-right ml-2"></i>
                        </a>
                        <a href="#about"
                            class="inline-flex items-center justify-center px-6 py-3.5 rounded-xl ring-1 ring-white/30 hover:bg-white/10 transition-all duration-300 font-semibold">
                            Learn More
                        </a>
                    </div>

                    <div class="mt-10 flex flex-wrap items-center gap-6 text-sm text-white/70">
                        <div class="flex items-center gap-2">
                            <i class="fa-solid fa-book-medical text-primary-light"></i>
                            <span>Evidence-based</span>
                        </div>
                        <div class="flex items-center gap-2">
                            <i class="fa-solid fa-bolt text-amber-400"></i>
                            <span>Rapid recall</span>
                        </div>
                        <div class="flex items-center gap-2">
                            <i class="fa-solid fa-user-doctor text-emerald-400"></i>
                            <span>Clinically vetted</span>
                        </div>
                    </div>
                </div>

                <div class="relative">
                    <div class="rounded-[28px] p-6 bg-white/8 ring-1 ring-white/15 backdrop-blur-xl shadow-[0_35px_120px_-45px_rgba(2,12,24,0.95)]">
                        <div class="flex items-start justify-between gap-4 mb-4">
                            <div>
                                <p class="text-[11px] uppercase tracking-[0.24em] text-white/50 font-semibold">Platform Preview</p>
                                <p class="text-white font-semibold mt-1">Focused bedside learning, fast enough for the ED.</p>
                            </div>
                        </div>
                        <div class="grid grid-cols-3 gap-4 text-center">
                            <div class="rounded-2xl p-5 bg-white/10 border border-white/10 float-stat">
                                <div
                                    class="text-3xl font-extrabold bg-gradient-to-r from-emerald-300 to-blue-300 bg-clip-text text-transparent">
                                    40+</div>
                                <div class="text-white/70 text-sm mt-1">Modules</div>
                            </div>
                            <div class="rounded-2xl p-5 bg-white/10 border border-white/10 float-stat">
                                <div
                                    class="text-3xl font-extrabold bg-gradient-to-r from-emerald-300 to-green-300 bg-clip-text text-transparent">
                                    5+</div>
                                <div class="text-white/70 text-sm mt-1">Domains</div>
                            </div>
                            <div class="rounded-2xl p-5 bg-white/10 border border-white/10 float-stat">
                                <div
                                    class="text-3xl font-extrabold bg-gradient-to-r from-amber-300 to-orange-300 bg-clip-text text-transparent">
                                    Fast</div>
                                <div class="text-white/70 text-sm mt-1">To the point</div>
                            </div>
                        </div>

                        <!-- Mini course preview cards -->
                        <div class="mt-4 space-y-3">
                            <div class="flex items-center gap-3 p-3 rounded-xl bg-slate-950/20 border border-white/10 backdrop-blur-sm">
                                <div
                                    class="w-8 h-8 rounded-lg bg-emerald-500/20 flex items-center justify-center text-emerald-200">
                                    <i class="fa-solid fa-heart-pulse text-sm"></i>
                                </div>
                                <span class="text-white/80 text-sm">Chest Pain Module</span>
                                <i class="fa-solid fa-check-circle text-emerald-300 ml-auto"></i>
                            </div>
                            <div class="flex items-center gap-3 p-3 rounded-xl bg-slate-950/20 border border-white/10 backdrop-blur-sm">
                                <div
                                    class="w-8 h-8 rounded-lg bg-emerald-500/20 flex items-center justify-center text-emerald-200">
                                    <i class="fa-solid fa-lungs text-sm"></i>
                                </div>
                                <span class="text-white/80 text-sm">Dyspnea Module</span>
                                <i class="fa-solid fa-check-circle text-emerald-300 ml-auto"></i>
                            </div>
                            <div class="flex items-center gap-3 p-3 rounded-xl bg-slate-950/20 border border-white/10 backdrop-blur-sm">
                                <div
                                    class="w-8 h-8 rounded-lg bg-amber-500/20 flex items-center justify-center text-amber-200">
                                    <i class="fa-solid fa-bolt text-sm"></i>
                                </div>
                                <span class="text-white/80 text-sm">Shock Management</span>
                                <i class="fa-solid fa-check-circle text-emerald-300 ml-auto"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Scroll indicator -->
        <div class="absolute bottom-8 left-1/2 -translate-x-1/2 scroll-indicator">
            <a href="#about" class="text-white/50 hover:text-white/80 transition-colors">
                <i class="fa-solid fa-chevron-down text-2xl"></i>
            </a>
        </div>
    </section>

    <section class="py-10 hidden" data-announcement-wrapper="landing_cards">
        <div class="max-w-6xl mx-auto px-4">
            <div class="updates-shell px-6 py-7 md:px-8 md:py-8">
                <div class="flex flex-col gap-4 md:flex-row md:items-end md:justify-between">
                    <div class="max-w-2xl">
                        <span class="updates-kicker">
                            <i class="fa-solid fa-sparkles text-[0.8rem]"></i>
                            Latest Updates
                        </span>
                        <h2 class="text-2xl md:text-3xl font-extrabold mt-4 text-slate-900 dark:text-white">Fresh releases, featured offers, and platform updates</h2>
                    </div>
                    <p class="text-sm md:text-base leading-7 text-slate-600 dark:text-slate-300 max-w-2xl">Stay current with newly released modules, featured announcements, and important improvements across the learning experience.</p>
                </div>
                <div class="mt-6" data-announcement-slot="landing_cards" data-announcement-limit="3"></div>
            </div>
        </div>
    </section>

    <!-- About -->
    <section id="about" class="py-20">
        <div class="max-w-6xl mx-auto px-4">
            <div class="grid md:grid-cols-3 gap-10">
                <div class="md:col-span-1">
                    <span class="text-primary font-semibold text-sm uppercase tracking-wider">Why <?= $appName ?></span>
                    <h2 class="text-3xl md:text-4xl font-extrabold mt-2">Learn what matters.</h2>
                    <p class="mt-3 text-slate-600 dark:text-slate-300 leading-relaxed">Built for pace and accuracy in
                        the ED. Every module is designed to enhance your clinical decision-making.</p>
                </div>
                <div class="md:col-span-2 grid sm:grid-cols-3 gap-6">
                    <div
                        class="p-6 rounded-2xl bg-white ring-1 ring-slate-200 dark:bg-slate-900/60 dark:ring-white/10 card">
                        <div
                            class="w-12 h-12 rounded-xl bg-gradient-to-br from-emerald-500 to-green-600 text-white flex items-center justify-center mb-4 feature-icon">
                            <i class="fa-solid fa-book-medical text-lg"></i>
                        </div>
                        <div class="font-bold text-lg">Evidence-based</div>
                        <p class="text-sm text-slate-600 dark:text-slate-400 mt-2">Guided by landmark trials and current
                            guidelines.</p>
                    </div>
                    <div
                        class="p-6 rounded-2xl bg-white ring-1 ring-slate-200 dark:bg-slate-900/60 dark:ring-white/10 card">
                        <div
                            class="w-12 h-12 rounded-xl bg-gradient-to-br from-indigo-500 to-purple-500 text-white flex items-center justify-center mb-4 feature-icon">
                            <i class="fa-solid fa-puzzle-piece text-lg"></i>
                        </div>
                        <div class="font-bold text-lg">Structured thinking</div>
                        <p class="text-sm text-slate-600 dark:text-slate-400 mt-2">Algorithms and checklists for rapid
                            triage.</p>
                    </div>
                    <div
                        class="p-6 rounded-2xl bg-white ring-1 ring-slate-200 dark:bg-slate-900/60 dark:ring-white/10 card">
                        <div
                            class="w-12 h-12 rounded-xl bg-gradient-to-br from-emerald-500 to-green-500 text-white flex items-center justify-center mb-4 feature-icon">
                            <i class="fa-solid fa-user-doctor text-lg"></i>
                        </div>
                        <div class="font-bold text-lg">Clinically vetted</div>
                        <p class="text-sm text-slate-600 dark:text-slate-400 mt-2">By an EM professional with frontline
                            experience.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Search + Modules -->
    <section id="modules" class="py-12 bg-slate-100/50 dark:bg-slate-900/50">
        <div class="max-w-6xl mx-auto px-4">
            <div class="flex flex-col md:flex-row md:items-end md:justify-between gap-4 mb-8">
                <div>
                    <span class="text-primary font-semibold text-sm uppercase tracking-wider">Course Library</span>
                    <h2 class="text-3xl md:text-4xl font-extrabold mt-2">Browse modules</h2>
                    <p class="text-slate-600 dark:text-slate-300 mt-2">Search or jump into any topic.</p>
                </div>
                <div class="w-full md:w-[28rem]">
                    <div class="relative">
                        <i
                            class="fa-solid fa-magnifying-glass absolute left-4 top-1/2 -translate-y-1/2 text-slate-400"></i>
                        <input id="moduleSearch" type="search"
                            placeholder="Search modules (e.g., chest pain, airway)..."
                            class="w-full pl-12 pr-12 py-3 rounded-xl bg-white ring-1 ring-slate-200 focus:ring-2 focus:ring-primary/70 outline-none dark:bg-slate-800 dark:ring-white/10 transition-all">
                        <button id="clearSearch"
                            class="absolute right-4 top-1/2 -translate-y-1/2 text-slate-400 hover:text-slate-600 hidden transition-colors"
                            aria-label="Clear search">
                            <i class="fa-solid fa-xmark"></i>
                        </button>
                    </div>
                </div>
            </div>

            <!-- Quick filters -->
            <div class="flex flex-wrap gap-2 mb-8 text-sm">
                <button data-filter="all"
                    class="filter-btn px-4 py-2 rounded-full ring-1 ring-slate-200 dark:ring-white/10 bg-primary text-white font-medium transition-all hover:scale-105" data-active="true">All</button>
                <button data-filter="cardiology"
                    class="filter-btn px-4 py-2 rounded-full ring-1 ring-slate-200 dark:ring-white/10 bg-white/90 dark:bg-slate-800/90 font-medium transition-all hover:scale-105 hover:bg-slate-50 dark:hover:bg-slate-700">Cardiology</button>
                <button data-filter="pulmonology"
                    class="filter-btn px-4 py-2 rounded-full ring-1 ring-slate-200 dark:ring-white/10 bg-white/90 dark:bg-slate-800/90 font-medium transition-all hover:scale-105 hover:bg-slate-50 dark:hover:bg-slate-700">Pulmonology</button>
                <button data-filter="neurology"
                    class="filter-btn px-4 py-2 rounded-full ring-1 ring-slate-200 dark:ring-white/10 bg-white/90 dark:bg-slate-800/90 font-medium transition-all hover:scale-105 hover:bg-slate-50 dark:hover:bg-slate-700">Neurology</button>
                <button data-filter="critical"
                    class="filter-btn px-4 py-2 rounded-full ring-1 ring-slate-200 dark:ring-white/10 bg-white/90 dark:bg-slate-800/90 font-medium transition-all hover:scale-105 hover:bg-slate-50 dark:hover:bg-slate-700">Critical
                    Care</button>
                <button data-filter="obgyn"
                    class="filter-btn px-4 py-2 rounded-full ring-1 ring-slate-200 dark:ring-white/10 bg-white/90 dark:bg-slate-800/90 font-medium transition-all hover:scale-105 hover:bg-slate-50 dark:hover:bg-slate-700">OB/GYN</button>
                <button data-filter="endocrine"
                    class="filter-btn px-4 py-2 rounded-full ring-1 ring-slate-200 dark:ring-white/10 bg-white/90 dark:bg-slate-800/90 font-medium transition-all hover:scale-105 hover:bg-slate-50 dark:hover:bg-slate-700">Endocrine</button>
                <button data-filter="hajj"
                    class="filter-btn px-4 py-2 rounded-full ring-1 ring-slate-200 dark:ring-white/10 bg-white/90 dark:bg-slate-800/90 font-medium transition-all hover:scale-105 hover:bg-slate-50 dark:hover:bg-slate-700">Mass Gathering</button>
            </div>

            <!-- Featured Demo Course -->
            <div class="mb-10">
                <a href="courses/AbdominalPainDemo/"
                    class="block demo-card rounded-3xl p-1 shadow-2xl transform hover:scale-[1.01] transition-all duration-300 group">
                    <div class="bg-white/95 dark:bg-slate-900/95 rounded-[22px] p-6 md:p-8">
                        <div class="flex flex-col md:flex-row md:items-center gap-6">
                            <div class="flex items-center gap-4 flex-1">
                                <div
                                    class="w-16 h-16 rounded-2xl bg-gradient-to-br from-emerald-500 to-blue-500 text-white flex items-center justify-center flex-shrink-0 shadow-lg group-hover:scale-110 transition-transform">
                                    <i class="fa-solid fa-stethoscope text-2xl"></i>
                                </div>
                                <div class="flex-1">
                                    <div class="flex items-center gap-2 flex-wrap mb-1">
                                        <h3 class="text-xl md:text-2xl font-bold text-slate-900 dark:text-white">
                                            Abdominal Pain Evaluation</h3>
                                        <span
                                            class="px-3 py-1 bg-gradient-to-r from-emerald-500 to-blue-500 text-white rounded-full text-xs font-bold uppercase tracking-wider">Free Demo</span>
                                    </div>
                                    <p class="text-slate-600 dark:text-slate-300 text-sm md:text-base">See exactly how the platform teaches: a full sample lesson covering abdominal pain approach, red flags, imaging selection, and quiz-based reinforcement.</p>
                                </div>
                            </div>
                            <div class="flex flex-col gap-3 md:items-end">
                                <div class="flex flex-wrap gap-2">
                                    <span
                                        class="px-3 py-1.5 bg-slate-100/90 dark:bg-slate-800/90 text-slate-700 dark:text-slate-300 rounded-full text-xs font-semibold">
                                        <i class="fa-solid fa-unlock mr-1"></i>No Login Required
                                    </span>
                                    <span
                                        class="px-3 py-1.5 bg-slate-100/90 dark:bg-slate-800/90 text-slate-700 dark:text-slate-300 rounded-full text-xs font-semibold">
                                        <i class="fa-solid fa-book-open mr-1"></i>Real Course Format
                                    </span>
                                    <span
                                        class="px-3 py-1.5 bg-slate-100/90 dark:bg-slate-800/90 text-slate-700 dark:text-slate-300 rounded-full text-xs font-semibold">
                                        <i class="fa-solid fa-clock mr-1"></i>28 Slides
                                    </span>
                                </div>
                                <p class="text-sm text-slate-500 dark:text-slate-400 md:text-right">Best first step for new visitors who want to test the learning experience before registering.</p>
                                <div
                                    class="flex items-center gap-2 text-primary dark:text-emerald-300 font-bold group-hover:gap-4 transition-all">
                                    <span>Open Free Sample</span>
                                    <i
                                        class="fa-solid fa-arrow-right group-hover:translate-x-2 transition-transform"></i>
                                </div>
                            </div>
                        </div>
                    </div>
                </a>
            </div>

            <div class="mb-6">
                <h3 class="text-xl font-bold text-slate-800 dark:text-slate-200">All Courses</h3>
            </div>

            <div id="grid" class="grid sm:grid-cols-2 lg:grid-cols-3 gap-6">
                <!-- Card template: add data-tags and data-cat for filtering -->
                <a href="courses/ChestPain/"
                    class="block card bg-white ring-1 ring-slate-200 rounded-2xl p-6 dark:bg-slate-900/60 dark:ring-white/10"
                    data-tags="chest pain acs pei dissection cardiology" data-cat="cardiology">
                    <div class="flex items-center gap-3 mb-4">
                        <div
                            class="w-12 h-12 rounded-xl bg-gradient-to-br from-pink-500 to-rose-500 text-white flex items-center justify-center feature-icon">
                            <i class="fa-solid fa-heart-pulse"></i>
                        </div>
                        <span
                            class="ml-auto tag bg-pink-100 text-pink-700 dark:bg-pink-900/30 dark:text-pink-300 px-3 py-1.5 rounded-full">Cardiology</span>
                    </div>
                    <div class="font-bold text-lg mb-2">Chest Pain</div>
                    <p class="text-sm text-slate-600 dark:text-slate-400">ACS, PE, dissection, and other must-not-miss
                        diagnoses.</p>
                </a>

                <a href="courses/AbdominalPain/"
                    class="block card bg-white ring-1 ring-slate-200 rounded-2xl p-6 dark:bg-slate-900/60 dark:ring-white/10"
                    data-tags="abdominal pain undifferentiated belly gi general" data-cat="critical">
                    <div class="flex items-center gap-3 mb-4">
                        <div
                            class="w-12 h-12 rounded-xl bg-gradient-to-br from-green-500 to-emerald-500 text-white flex items-center justify-center feature-icon">
                            <i class="fa-solid fa-stethoscope"></i>
                        </div>
                        <span
                            class="ml-auto tag bg-green-100 text-green-700 dark:bg-green-900/30 dark:text-green-300 px-3 py-1.5 rounded-full">General
                            EM</span>
                    </div>
                    <div class="font-bold text-lg mb-2">Abdominal Pain</div>
                    <p class="text-sm text-slate-600 dark:text-slate-400">Systematic approach to the undifferentiated
                        abdomen.</p>
                </a>

                <a href="courses/ShortnessOfBreath/"
                    class="block card bg-white ring-1 ring-slate-200 rounded-2xl p-6 dark:bg-slate-900/60 dark:ring-white/10"
                    data-tags="shortness of breath dyspnea asthma copd pe pna respir" data-cat="pulmonology">
                    <div class="flex items-center gap-3 mb-4">
                        <div
                            class="w-12 h-12 rounded-xl bg-gradient-to-br from-blue-500 to-sky-500 text-white flex items-center justify-center feature-icon">
                            <i class="fa-solid fa-lungs"></i>
                        </div>
                        <span
                            class="ml-auto tag bg-blue-100 text-blue-700 dark:bg-blue-900/30 dark:text-blue-300 px-3 py-1.5 rounded-full">Pulmonology</span>
                    </div>
                    <div class="font-bold text-lg mb-2">Shortness of Breath</div>
                    <p class="text-sm text-slate-600 dark:text-slate-400">Evaluation and management of dyspnea.</p>
                </a>

                <a href="courses/Headache/"
                    class="block card bg-white ring-1 ring-slate-200 rounded-2xl p-6 dark:bg-slate-900/60 dark:ring-white/10"
                    data-tags="headache saH migraine thunderclap neuro red flags" data-cat="neurology">
                    <div class="flex items-center gap-3 mb-4">
                        <div
                            class="w-12 h-12 rounded-xl bg-gradient-to-br from-indigo-500 to-violet-500 text-white flex items-center justify-center feature-icon">
                            <i class="fa-solid fa-brain"></i>
                        </div>
                        <span
                            class="ml-auto tag bg-indigo-100 text-indigo-700 dark:bg-indigo-900/30 dark:text-indigo-300 px-3 py-1.5 rounded-full">Neurology</span>
                    </div>
                    <div class="font-bold text-lg mb-2">Headache</div>
                    <p class="text-sm text-slate-600 dark:text-slate-400">Spot red flags and manage dangerous causes.
                    </p>
                </a>

                <a href="courses/Shock/"
                    class="block card bg-white ring-1 ring-slate-200 rounded-2xl p-6 dark:bg-slate-900/60 dark:ring-white/10"
                    data-tags="shock hypotension septic hemorrhagic cardiogenic resus" data-cat="critical">
                    <div class="flex items-center gap-3 mb-4">
                        <div
                            class="w-12 h-12 rounded-xl bg-gradient-to-br from-red-500 to-orange-500 text-white flex items-center justify-center feature-icon">
                            <i class="fa-solid fa-bolt"></i>
                        </div>
                        <span
                            class="ml-auto tag bg-red-100 text-red-700 dark:bg-red-900/30 dark:text-red-300 px-3 py-1.5 rounded-full">Critical
                            Care</span>
                    </div>
                    <div class="font-bold text-lg mb-2">Shock Management</div>
                    <p class="text-sm text-slate-600 dark:text-slate-400">Undifferentiated hypotension, done right.</p>
                </a>

                <a href="courses/Airway/"
                    class="block card bg-white ring-1 ring-slate-200 rounded-2xl p-6 dark:bg-slate-900/60 dark:ring-white/10"
                    data-tags="airway rsi oxygenation intubation difficult airway" data-cat="critical">
                    <div class="flex items-center gap-3 mb-4">
                        <div
                            class="w-12 h-12 rounded-xl bg-gradient-to-br from-emerald-500 to-green-600 text-white flex items-center justify-center feature-icon">
                            <i class="fa-solid fa-syringe"></i>
                        </div>
                        <span
                            class="ml-auto tag bg-red-100 text-red-700 dark:bg-red-900/30 dark:text-red-300 px-3 py-1.5 rounded-full">Critical
                            Care</span>
                    </div>
                    <div class="font-bold text-lg mb-2">Airway Management</div>
                    <p class="text-sm text-slate-600 dark:text-slate-400">RSI, rescue strategies, and human factors.</p>
                </a>

                <a href="courses/Resuscitation/"
                    class="block card bg-white ring-1 ring-slate-200 rounded-2xl p-6 dark:bg-slate-900/60 dark:ring-white/10"
                    data-tags="acls arrest cpr shockable nonshockable aha" data-cat="critical">
                    <div class="flex items-center gap-3 mb-4">
                        <div
                            class="w-12 h-12 rounded-xl bg-gradient-to-br from-rose-500 to-pink-500 text-white flex items-center justify-center feature-icon">
                            <i class="fa-solid fa-heartbeat"></i>
                        </div>
                        <span
                            class="ml-auto tag bg-red-100 text-red-700 dark:bg-red-900/30 dark:text-red-300 px-3 py-1.5 rounded-full">Critical
                            Care</span>
                    </div>
                    <div class="font-bold text-lg mb-2">Adult Resuscitation (ACLS)</div>
                    <p class="text-sm text-slate-600 dark:text-slate-400">Latest algorithms for high-performance CPR.
                    </p>
                </a>

                <a href="courses/MV/"
                    class="block card bg-white ring-1 ring-slate-200 rounded-2xl p-6 dark:bg-slate-900/60 dark:ring-white/10"
                    data-tags="ventilation ards aprv peep plateau respiratory failure" data-cat="critical">
                    <div class="flex items-center gap-3 mb-4">
                        <div
                            class="w-12 h-12 rounded-xl bg-gradient-to-br from-violet-500 to-purple-500 text-white flex items-center justify-center feature-icon">
                            <i class="fa-solid fa-robot"></i>
                        </div>
                        <span
                            class="ml-auto tag bg-red-100 text-red-700 dark:bg-red-900/30 dark:text-red-300 px-3 py-1.5 rounded-full">Critical
                            Care</span>
                    </div>
                    <div class="font-bold text-lg mb-2">Mechanical Ventilation</div>
                    <p class="text-sm text-slate-600 dark:text-slate-400">Settings, strategies, and troubleshooting.</p>
                </a>

                <a href="courses/Neuroresuscitation/"
                    class="block card bg-white ring-1 ring-slate-200 rounded-2xl p-6 dark:bg-slate-900/60 dark:ring-white/10"
                    data-tags="neuroresus ttm postarrest brain targeted temp" data-cat="critical">
                    <div class="flex items-center gap-3 mb-4">
                        <div
                            class="w-12 h-12 rounded-xl bg-gradient-to-br from-emerald-500 to-blue-500 text-white flex items-center justify-center feature-icon">
                            <i class="fa-solid fa-brain"></i>
                        </div>
                        <span
                            class="ml-auto tag bg-red-100 text-red-700 dark:bg-red-900/30 dark:text-red-300 px-3 py-1.5 rounded-full">Critical
                            Care</span>
                    </div>
                    <div class="font-bold text-lg mb-2">Neuroresuscitation</div>
                    <p class="text-sm text-slate-600 dark:text-slate-400">Post-arrest brain protection and TTM.</p>
                </a>

                <a href="courses/Seizures/"
                    class="block card bg-white ring-1 ring-slate-200 rounded-2xl p-6 dark:bg-slate-900/60 dark:ring-white/10"
                    data-tags="seizure status epilepticus benzos keppra mimics" data-cat="neurology">
                    <div class="flex items-center gap-3 mb-4">
                        <div
                            class="w-12 h-12 rounded-xl bg-gradient-to-br from-purple-500 to-fuchsia-500 text-white flex items-center justify-center feature-icon">
                            <i class="fa-solid fa-bolt"></i>
                        </div>
                        <span
                            class="ml-auto tag bg-purple-100 text-purple-700 dark:bg-purple-900/30 dark:text-purple-300 px-3 py-1.5 rounded-full">Neurology</span>
                    </div>
                    <div class="font-bold text-lg mb-2">Seizure Management</div>
                    <p class="text-sm text-slate-600 dark:text-slate-400">Status protocols and first-line agents.</p>
                </a>

                <a href="courses/AlteredMentalStatus/"
                    class="block card bg-white ring-1 ring-slate-200 rounded-2xl p-6 dark:bg-slate-900/60 dark:ring-white/10"
                    data-tags="ams altered mental status coma tox wernicke delirium" data-cat="neurology">
                    <div class="flex items-center gap-3 mb-4">
                        <div
                            class="w-12 h-12 rounded-xl bg-gradient-to-br from-fuchsia-500 to-pink-500 text-white flex items-center justify-center feature-icon">
                            <i class="fa-solid fa-circle-question"></i>
                        </div>
                        <span
                            class="ml-auto tag bg-purple-100 text-purple-700 dark:bg-purple-900/30 dark:text-purple-300 px-3 py-1.5 rounded-full">Neurology</span>
                    </div>
                    <div class="font-bold text-lg mb-2">Altered Mental Status</div>
                    <p class="text-sm text-slate-600 dark:text-slate-400">A diagnostic framework for the hardest chief
                        complaint.</p>
                </a>

                <a href="courses/FemalePain/"
                    class="block card bg-white ring-1 ring-slate-200 rounded-2xl p-6 dark:bg-slate-900/60 dark:ring-white/10"
                    data-tags="female pelvic pain torsion pid ectopic gyne obgyn" data-cat="obgyn">
                    <div class="flex items-center gap-3 mb-4">
                        <div
                            class="w-12 h-12 rounded-xl bg-gradient-to-br from-pink-500 to-rose-400 text-white flex items-center justify-center feature-icon">
                            <i class="fa-solid fa-venus"></i>
                        </div>
                        <span
                            class="ml-auto tag bg-pink-100 text-pink-700 dark:bg-pink-900/30 dark:text-pink-300 px-3 py-1.5 rounded-full">OB/GYN</span>
                    </div>
                    <div class="font-bold text-lg mb-2">Female-Specific Pelvic Pain</div>
                    <p class="text-sm text-slate-600 dark:text-slate-400">Ectopic, torsion, PID—fast rule-in/rule-out.
                    </p>
                </a>

                <a href="courses/VaginalBleeding/"
                    class="block card bg-white ring-1 ring-slate-200 rounded-2xl p-6 dark:bg-slate-900/60 dark:ring-white/10"
                    data-tags="vaginal bleeding first trimester pregnancy obgyn rh" data-cat="obgyn">
                    <div class="flex items-center gap-3 mb-4">
                        <div
                            class="w-12 h-12 rounded-xl bg-gradient-to-br from-rose-400 to-red-400 text-white flex items-center justify-center feature-icon">
                            <i class="fa-solid fa-baby"></i>
                        </div>
                        <span
                            class="ml-auto tag bg-pink-100 text-pink-700 dark:bg-pink-900/30 dark:text-pink-300 px-3 py-1.5 rounded-full">OB/GYN</span>
                    </div>
                    <div class="font-bold text-lg mb-2">1st Trimester Vaginal Bleeding</div>
                    <p class="text-sm text-slate-600 dark:text-slate-400">Stabilize, exclude ectopic, and counsel.</p>
                </a>

                <a href="courses/DKA/"
                    class="block card bg-white ring-1 ring-slate-200 rounded-2xl p-6 dark:bg-slate-900/60 dark:ring-white/10"
                    data-tags="dka hhs insulin fluids potassium anion gap endocrine" data-cat="endocrine">
                    <div class="flex items-center gap-3 mb-4">
                        <div
                            class="w-12 h-12 rounded-xl bg-gradient-to-br from-amber-500 to-orange-500 text-white flex items-center justify-center feature-icon">
                            <i class="fa-solid fa-fire-flame-curved"></i>
                        </div>
                        <span
                            class="ml-auto tag bg-amber-100 text-amber-700 dark:bg-amber-900/30 dark:text-amber-300 px-3 py-1.5 rounded-full">Endocrine</span>
                    </div>
                    <div class="font-bold text-lg mb-2">DKA & HHS</div>
                    <p class="text-sm text-slate-600 dark:text-slate-400">Evidence-based care for hyperglycemic crises.
                    </p>
                </a>

                <a href="courses/Sepsis/"
                    class="block card bg-white ring-1 ring-slate-200 rounded-2xl p-6 dark:bg-slate-900/60 dark:ring-white/10"
                    data-tags="sepsis septic shock lactate vasopressors antibiotics infection" data-cat="critical">
                    <div class="flex items-center gap-3 mb-4">
                        <div
                            class="w-12 h-12 rounded-xl bg-gradient-to-br from-orange-500 to-red-500 text-white flex items-center justify-center feature-icon">
                            <i class="fa-solid fa-biohazard"></i>
                        </div>
                        <span
                            class="ml-auto tag bg-red-100 text-red-700 dark:bg-red-900/30 dark:text-red-300 px-3 py-1.5 rounded-full">Critical
                            Care</span>
                    </div>
                    <div class="font-bold text-lg mb-2">Sepsis Management</div>
                    <p class="text-sm text-slate-600 dark:text-slate-400">Modern, evidence-based sepsis and septic shock
                        care.</p>
                </a>

                <!-- Hajj Readiness Series -->
                <a href="courses/HajjHeatIllnesses/"
                    class="block card bg-white ring-1 ring-slate-200 rounded-2xl p-6 dark:bg-slate-900/60 dark:ring-white/10"
                    data-tags="hajj heatstroke exhaustion dehydration heat pilgrimage sunstroke" data-cat="hajj">
                    <div class="flex items-center gap-3 mb-4">
                        <div
                            class="w-12 h-12 rounded-xl bg-gradient-to-br from-emerald-500 to-teal-600 text-white flex items-center justify-center feature-icon">
                            <i class="fa-solid fa-temperature-high"></i>
                        </div>
                        <span
                            class="ml-auto tag bg-emerald-100 text-emerald-700 dark:bg-emerald-900/30 dark:text-emerald-300 px-3 py-1.5 rounded-full">Mass Gathering</span>
                    </div>
                    <div class="font-bold text-lg mb-2">Hajj Heat-Related Illnesses</div>
                    <p class="text-sm text-slate-600 dark:text-slate-400">Heat exhaustion, heatstroke, and field response planning.</p>
                </a>

                <a href="courses/HajjCardiovascularEmergencies/"
                    class="block card bg-white ring-1 ring-slate-200 rounded-2xl p-6 dark:bg-slate-900/60 dark:ring-white/10"
                    data-tags="hajj chest pain heart syncope pilgrimage cardiovascular arrhythmia" data-cat="hajj">
                    <div class="flex items-center gap-3 mb-4">
                        <div
                            class="w-12 h-12 rounded-xl bg-gradient-to-br from-emerald-500 to-teal-600 text-white flex items-center justify-center feature-icon">
                            <i class="fa-solid fa-heart-pulse"></i>
                        </div>
                        <span
                            class="ml-auto tag bg-emerald-100 text-emerald-700 dark:bg-emerald-900/30 dark:text-emerald-300 px-3 py-1.5 rounded-full">Mass Gathering</span>
                    </div>
                    <div class="font-bold text-lg mb-2">Hajj Cardiovascular Emergencies</div>
                    <p class="text-sm text-slate-600 dark:text-slate-400">Cardiac recognition and management in pilgrimage settings.</p>
                </a>

                <a href="courses/HajjRespiratoryInfectionControl/"
                    class="block card bg-white ring-1 ring-slate-200 rounded-2xl p-6 dark:bg-slate-900/60 dark:ring-white/10"
                    data-tags="hajj respiratory infection pneumonia mask pilgrimage vaccination" data-cat="hajj">
                    <div class="flex items-center gap-3 mb-4">
                        <div
                            class="w-12 h-12 rounded-xl bg-gradient-to-br from-emerald-500 to-teal-600 text-white flex items-center justify-center feature-icon">
                            <i class="fa-solid fa-lungs-virus"></i>
                        </div>
                        <span
                            class="ml-auto tag bg-emerald-100 text-emerald-700 dark:bg-emerald-900/30 dark:text-emerald-300 px-3 py-1.5 rounded-full">Mass Gathering</span>
                    </div>
                    <div class="font-bold text-lg mb-2">Hajj Respiratory Infection Control</div>
                    <p class="text-sm text-slate-600 dark:text-slate-400">Triage and control of respiratory threats in crowds.</p>
                </a>

                <a href="courses/HajjCrowdTraumaFirstResponse/"
                    class="block card bg-white ring-1 ring-slate-200 rounded-2xl p-6 dark:bg-slate-900/60 dark:ring-white/10"
                    data-tags="hajj trauma falls crowd crush first aid pilgrimage sprains hypoglycemia" data-cat="hajj">
                    <div class="flex items-center gap-3 mb-4">
                        <div
                            class="w-12 h-12 rounded-xl bg-gradient-to-br from-emerald-500 to-teal-600 text-white flex items-center justify-center feature-icon">
                            <i class="fa-solid fa-people-group"></i>
                        </div>
                        <span
                            class="ml-auto tag bg-emerald-100 text-emerald-700 dark:bg-emerald-900/30 dark:text-emerald-300 px-3 py-1.5 rounded-full">Mass Gathering</span>
                    </div>
                    <div class="font-bold text-lg mb-2">Hajj Crowd Trauma & Response</div>
                    <p class="text-sm text-slate-600 dark:text-slate-400">First response for crowd-related injury and escalation.</p>
                </a>
            </div>

            <div id="noResults" class="hidden text-center py-16">
                <div
                    class="w-16 h-16 mx-auto mb-4 rounded-full bg-slate-200 dark:bg-slate-700 flex items-center justify-center">
                    <i class="fa-solid fa-search text-2xl text-slate-400"></i>
                </div>
                <p class="text-slate-500 dark:text-slate-400 text-lg">No modules match your search.</p>
                <p class="text-slate-400 dark:text-slate-500 text-sm mt-1">Try different keywords or clear the filter.
                </p>
            </div>
        </div>
    </section>

    <!-- Contact -->
    <section id="contact" class="py-20">
        <div class="max-w-6xl mx-auto px-4">
            <div
                class="rounded-3xl p-8 md:p-12 bg-gradient-to-br from-primary/10 via-blue-500/5 to-amber-500/10 dark:from-primary/20 dark:via-blue-500/10 dark:to-amber-500/15 ring-1 ring-primary/20 dark:ring-white/10">
                <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-8">
                    <div>
                        <span class="text-primary font-semibold text-sm uppercase tracking-wider">Get in Touch</span>
                        <h3 class="text-2xl md:text-3xl font-extrabold mt-2">Have feedback or a suggestion?</h3>
                        <p class="text-slate-600 dark:text-slate-300 mt-2">Help us make <?= $appName ?> even better for
                            healthcare professionals.</p>
                    </div>
                    <a href="mailto:apps@aamd.sa"
                        class="inline-flex items-center justify-center px-8 py-4 rounded-xl bg-gradient-to-r from-primary to-primary-dark hover:from-primary-dark hover:to-primary transition-all duration-300 font-semibold text-white shadow-lg hover:shadow-xl transform hover:scale-105 btn-ripple">
                        Contact Us <i class="fa-solid fa-envelope ml-3"></i>
                    </a>
                </div>
            </div>
        </div>
    </section>

    <!-- Author Box -->
    <div id="author-box" class="author-box">
        <a href="https://x.com/I_am_Doctor" target="_blank">Made by AAliMD 🇸🇦</a>
        <button data-action="close-author-box" class="author-close-btn" aria-label="Close author box">&times;</button>
    </div>

    <!-- Footer -->
    <footer class="bg-slate-900 text-white py-8">
        <div class="max-w-6xl mx-auto px-4">
            <div class="flex flex-col md:flex-row items-center justify-between gap-4">
                <div class="flex items-center gap-2">
                    <div
                        class="w-8 h-8 rounded-lg bg-gradient-to-br from-primary to-primary-dark flex items-center justify-center">
                        <i class="fa-solid fa-graduation-cap text-sm"></i>
                    </div>
                    <span class="font-bold"><?= $appName ?></span>
                </div>
                <p class="text-sm text-slate-400 text-center">This is a beta version, for educational purposes only.</p>
                <div class="flex items-center gap-4 text-slate-400">
                    <a href="mailto:apps@aamd.sa" class="hover:text-white transition-colors"><i
                            class="fa-solid fa-envelope"></i></a>
                    <a href="https://x.com/I_am_Doctor" target="_blank" class="hover:text-white transition-colors"><i
                            class="fa-brands fa-x-twitter"></i></a>
                </div>
            </div>
        </div>
    </footer>

    <script nonce="<?php echo function_exists('cspNonceAttr') ? cspNonceAttr() : ''; ?>">
        const themeToggle = document.getElementById('themeToggle');
        const themeToggleMobile = document.getElementById('themeToggleM');

        function currentLandingTheme() {
            return window.__landingTheme && typeof window.__landingTheme.get === 'function'
                ? window.__landingTheme.get()
                : (document.documentElement.classList.contains('dark') ? 'dark' : 'light');
        }

        function syncThemeButtons() {
            const isDark = currentLandingTheme() === 'dark';
            const nextLabel = isDark ? 'Switch to light mode' : 'Switch to dark mode';
            const mobileText = isDark ? 'Light Mode' : 'Dark Mode';

            [themeToggle, themeToggleMobile].forEach((button) => {
                if (!button) {
                    return;
                }
                button.setAttribute('aria-label', nextLabel);
                button.setAttribute('title', nextLabel);
                button.setAttribute('aria-pressed', isDark ? 'true' : 'false');
            });

            if (themeToggleMobile) {
                themeToggleMobile.innerHTML = `<span class="inline-flex items-center justify-center gap-2"><i class="fa-solid ${isDark ? 'fa-sun' : 'fa-moon'}"></i><span>${mobileText}</span></span>`;
            }
        }

        function toggleTheme() {
            if (window.__landingTheme && typeof window.__landingTheme.toggle === 'function') {
                window.__landingTheme.toggle();
            } else {
                document.documentElement.classList.toggle('dark');
            }
            syncThemeButtons();
            onScroll();
        }

        themeToggle?.addEventListener('click', toggleTheme);
        themeToggleMobile?.addEventListener('click', toggleTheme);
        syncThemeButtons();

        // Modals Management
        const disclaimerModal = document.getElementById('disclaimer-modal');
        const disclaimerContent = document.getElementById('disclaimer-modal-content');
        const agreeBtn = document.getElementById('agree-btn');

        const welcomeModal = document.getElementById('welcome-modal');
        const welcomeContent = document.getElementById('welcome-modal-content');
        const welcomeCloseBtn = document.getElementById('welcome-close-btn');

        function showModal(modal, content) {
            modal.classList.remove('hidden');
            // Small delay to allow display:block to apply before opacity transition
            setTimeout(() => {
                modal.classList.remove('opacity-0');
                content.classList.remove('scale-95', 'opacity-0');
                content.classList.add('scale-100', 'opacity-100');
            }, 10);
            document.body.classList.add('modal-open');
        }

        function hideModal(modal, content) {
            modal.classList.add('opacity-0');
            content.classList.remove('scale-100', 'opacity-100');
            content.classList.add('scale-95', 'opacity-0');
            setTimeout(() => {
                modal.classList.add('hidden');
                // Only remove blocking if no other modals are open
                if (disclaimerModal.classList.contains('hidden') && welcomeModal.classList.contains('hidden')) {
                    document.body.classList.remove('modal-open');
                }
            }, 300);
        }

        // Landing page should not block guests with acknowledgement.
        // Acknowledgement is now enforced server-side after login.
        const hasSeenWelcome = localStorage.getItem('welcome_seen_2026');

        if (!hasSeenWelcome) {
            showModal(welcomeModal, welcomeContent);
        }

        if (agreeBtn) {
            agreeBtn.addEventListener('click', () => {
                localStorage.setItem('edu_beta_agreed_v1', 'true');
                hideModal(disclaimerModal, disclaimerContent);

                if (!hasSeenWelcome) {
                    setTimeout(() => showModal(welcomeModal, welcomeContent), 300);
                }
            });
        }

        if (welcomeCloseBtn) {
            welcomeCloseBtn.addEventListener('click', () => {
                localStorage.setItem('welcome_seen_2026', 'true');
                hideModal(welcomeModal, welcomeContent);
            });
        }

        // Mobile menu
        const menuBtn = document.getElementById('menuBtn');
        const mobileMenu = document.getElementById('mobileMenu');
        menuBtn?.addEventListener('click', () => {
            mobileMenu.classList.toggle('hidden');
        });

        // Nav glass on scroll
        const topnav = document.getElementById('topnav');
        function onScroll() {
            const scrolled = window.scrollY > 20;
            const isDark = currentLandingTheme() === 'dark';
            topnav.classList.toggle('glass', scrolled && !isDark);
            topnav.classList.toggle('glass-dark', scrolled && isDark);
            topnav.classList.toggle('nav-scrolled', scrolled);
        }
        onScroll();
        window.addEventListener('scroll', onScroll);

        // Search + filters
        const search = document.getElementById('moduleSearch');
        const clearBtn = document.getElementById('clearSearch');
        const cards = Array.from(document.querySelectorAll('#grid > a'));
        const noResults = document.getElementById('noResults');
        const filterButtons = Array.from(document.querySelectorAll('[data-filter]'));
        let activeCat = 'all';

        function applyFilters() {
            const q = (search.value || '').trim().toLowerCase();
            let visible = 0;
            cards.forEach(card => {
                const tags = (card.getAttribute('data-tags') || '').toLowerCase();
                const cat = (card.getAttribute('data-cat') || '').toLowerCase();
                const matchesText = !q || tags.includes(q);
                const matchesCat = activeCat === 'all' || cat === activeCat;
                const show = matchesText && matchesCat;
                card.classList.toggle('hidden', !show);
                if (show) visible++;
            });
            noResults.classList.toggle('hidden', visible !== 0);
            clearBtn.classList.toggle('hidden', !q);
        }

        search?.addEventListener('input', applyFilters);
        clearBtn?.addEventListener('click', () => { search.value = ''; applyFilters(); search.focus(); });

        filterButtons.forEach(btn => {
            btn.addEventListener('click', () => {
                activeCat = btn.getAttribute('data-filter');
                filterButtons.forEach(b => {
                    b.setAttribute('data-active', 'false');
                    b.classList.remove('bg-primary', 'text-white');
                    b.classList.add('bg-white/90', 'dark:bg-slate-800/90');
                });
                btn.setAttribute('data-active', 'true');
                btn.classList.remove('bg-white/90', 'dark:bg-slate-800/90');
                btn.classList.add('bg-primary', 'text-white');
                applyFilters();
            });
        });
        applyFilters();

        // Author box close
        function closeAuthorBox() {
            const authorBox = document.getElementById('author-box');
            if (authorBox) {
                authorBox.style.opacity = '0';
                authorBox.style.transform = 'translateY(100px)';
                setTimeout(() => authorBox.style.display = 'none', 300);
            }
        }

        // CSP-safe wiring for former inline handlers (onclick → data-action).
        document.querySelectorAll('[data-action="close-author-box"]').forEach(function (btn) {
            btn.addEventListener('click', closeAuthorBox);
        });
        document.querySelectorAll('[data-action="open-pwa-install-guide"]').forEach(function (btn) {
            btn.addEventListener('click', function () {
                if (typeof openPwaInstallGuide === 'function') {
                    openPwaInstallGuide();
                }
            });
        });

        // Smooth scroll for anchor links
        document.querySelectorAll('a[href^="#"]').forEach(anchor => {
            anchor.addEventListener('click', function (e) {
                e.preventDefault();
                const target = document.querySelector(this.getAttribute('href'));
                if (target) {
                    target.scrollIntoView({ behavior: 'smooth', block: 'start' });
                    // Close mobile menu if open
                    mobileMenu?.classList.add('hidden');
                }
            });
        });

        // Add entrance animations on scroll
        const observerOptions = {
            threshold: 0.1,
            rootMargin: '0px 0px -50px 0px'
        };

        const observer = new IntersectionObserver((entries) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    entry.target.style.opacity = '1';
                    entry.target.style.transform = 'translateY(0)';
                }
            });
        }, observerOptions);

        document.querySelectorAll('.card').forEach((card, index) => {
            card.style.opacity = '0';
            card.style.transform = 'translateY(20px)';
            card.style.transition = `opacity 0.5s ease ${index * 0.05}s, transform 0.5s ease ${index * 0.05}s`;
            observer.observe(card);
        });
    </script>
    <script nonce="<?php echo function_exists('cspNonceAttr') ? cspNonceAttr() : ''; ?>">
        window.EduAnnouncementsConfig = {
            endpoint: 'public_announcements.php'
        };
    </script>
    <script src="<?php echo htmlspecialchars(asset_relative_url('assets/js/public-announcements.js', ''), ENT_QUOTES); ?>"></script>
    <?php renderPwaInstallUI(); ?>
</body>

</html>
