<?php
/** @note PHP 8.4+ runtime target (EduBasic modernization) */
// Protect this course content
require_once __DIR__ . '/../../includes/course_auth.php';
require_once __DIR__ . '/../../includes/legacy_course_shell.php';

// Set the content type to HTML
header('Content-Type: text/html; charset=utf-8');

// Add security headers
header('X-Frame-Options: DENY');
header('X-Content-Type-Options: nosniff');
header('X-XSS-Protection: 1; mode=block');
header('Referrer-Policy: no-referrer');

$cspNonce = base64_encode(random_bytes(16));
$cspHeader = "default-src 'self'; base-uri 'self'; form-action 'self'; frame-ancestors 'none'; script-src 'self' 'nonce-{$cspNonce}'; object-src 'none'; img-src 'self' data: https:; style-src 'self' 'unsafe-inline'; font-src 'self'; connect-src 'self'";
header('Content-Security-Policy: ' . $cspHeader);


// =====================================================
// COURSE CONFIGURATION - CUSTOMIZE THESE
// =====================================================
$courseTitle = 'Comprehensive Resuscitation';
$courseSubtitle = 'Multi-System Approach to Critical Care';
$courseId = (int) ($course_id ?? 0);
$authorName = 'AAliMD';
$courseYear = '2026';
$totalSlides = 24;
$estimatedMinutes = 25;
$backToCoursesUrl = rtrim(getBasePath(), '/') . '/student/courses.php';
$backLinkLabel = 'Back to Courses';
$bookmarkConfig = buildLegacyCourseBookmarkConfig($courseId, 'Resuscitation');
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token"
        content="<?php echo isset($_SESSION['csrf_token']) ? htmlspecialchars($_SESSION['csrf_token'], ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') : ''; ?>">
    <meta name="course-id" content="<?php echo (int) $courseId; ?>">
    <meta name="course-author" content="<?php echo htmlspecialchars($authorName, ENT_QUOTES); ?>">
    <meta name="course-year" content="<?php echo htmlspecialchars($courseYear, ENT_QUOTES); ?>">
    <meta name="course-estimated-minutes" content="<?php echo (int) $estimatedMinutes; ?>">
    <meta name="course-total-slides" content="<?php echo (int) $totalSlides; ?>">

    <title><?php echo htmlspecialchars($courseTitle, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8'); ?></title>
    <?php if (function_exists('renderFaviconTags')) { renderFaviconTags(); } ?>

    <!-- Font Awesome 6.5.1 -->
    <link rel="stylesheet" href="../../assets/vendor/fontawesome/css/all.min.css">
    <link rel="stylesheet" href="../../assets/css/site-fonts.css">
    <!-- Using local production-ready Tailwind CSS -->
    <link rel="stylesheet" href="../../css/tailwind.min.css">
    <link rel="stylesheet" href="../../assets/css/course-variables.css">
    <link rel="stylesheet" href="<?php echo htmlspecialchars(asset_relative_url('assets/css/course-shell-ui.css', '../../'), ENT_QUOTES); ?>">
    <link rel="stylesheet" href="<?php echo htmlspecialchars(asset_relative_url('assets/css/course-base.css', '../../'), ENT_QUOTES); ?>">
    <link rel="stylesheet" href="<?php echo htmlspecialchars(asset_relative_url('assets/css/course-components.css', '../../'), ENT_QUOTES); ?>">
    <link rel="stylesheet" href="<?php echo htmlspecialchars(asset_relative_url('assets/css/course-animations.css', '../../'), ENT_QUOTES); ?>">
    <link rel="stylesheet" href="<?php echo htmlspecialchars(asset_relative_url('assets/css/course-dark-mode.css', '../../'), ENT_QUOTES); ?>" data-edu-course-dark="1">
    <link rel="stylesheet" href="<?php echo htmlspecialchars(asset_relative_url('assets/css/course-theme-compat.css', '../../'), ENT_QUOTES); ?>" data-edu-course-compat="1">
    <script nonce="<?php echo $cspNonce; ?>">
        window.DISABLE_FLOATING_BUTTONS = true;
        window.COURSE_ID = <?php echo (int) $courseId; ?>;
        window.EDU_SHELL_COURSE = true;
        window.EDU_SHELL_BOOKMARKS = <?php echo json_encode($bookmarkConfig, JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_UNESCAPED_SLASHES); ?>;
    </script>
    <script nonce="<?php echo $cspNonce; ?>" src="<?php echo htmlspecialchars(asset_relative_url('assets/script.js', '../../'), ENT_QUOTES); ?>"></script>
    <script nonce="<?php echo $cspNonce; ?>" src="<?php echo htmlspecialchars(asset_relative_url('assets/js/course_shell.js', '../../'), ENT_QUOTES); ?>"></script>
    <style>
        /* =====================================================
           THEME CONFIGURATION - CHANGE COLORS HERE
           ===================================================== */

        :root {
            /* Light Mode (Default) */
            --primary: #2563eb;
            --primary-dark: #1e40af;
            --primary-light: #3b82f6;
            --primary-glow: rgba(37, 99, 235, 0.5);
            --secondary: #06b6d4;
            --secondary-dark: #0891b2;
            --accent: #8b5cf6;
            --success: #10b981;
            --success-dark: #059669;
            --warning: #f59e0b;
            --danger: #ef4444;
            --light: #f8fafc;
            --dark: #0f172a;
            --gray-50: #f9fafb;
            --gray-100: #f3f4f6;
            --gray-200: #e5e7eb;
            --gray-300: #d1d5db;
            --gray-600: #4b5563;
            --gray-700: #374151;
            --gray-800: #1f2937;

            /* Component Colors */
            --card-bg: #ffffff;
            --card-border: var(--gray-200);
            --text-main: var(--dark);
            --text-muted: var(--gray-600);
            --slide-bg: linear-gradient(135deg, #f0f9ff 0%, #e0f2fe 50%, #f0fdf4 100%);
        }

        /* Dark Mode Overrides */
        :is(html[data-theme="dark"], html.dark-mode, body.dark-mode, .dark-mode) {
            --primary: #60a5fa;
            --primary-dark: #93c5fd;
            --primary-light: #2563eb;
            --primary-glow: rgba(96, 165, 250, 0.4);
            --secondary: #22d3ee;
            --secondary-dark: #67e8f9;
            --accent: #a78bfa;
            --success: #34d399;
            --success-dark: #6ee7b7;
            --warning: #fbbf24;
            --danger: #f87171;
            --light: #1e293b;
            --dark: #f8fafc;
            --gray-50: #0f172a;
            --gray-100: #1e293b;
            --gray-200: #334155;
            --gray-300: #475569;
            --gray-600: #94a3b8;
            --gray-700: #cbd5e1;
            --gray-800: #f1f5f9;

            /* Dark Mode Component Colors */
            --card-bg: #1e293b;
            --card-border: #334155;
            --text-main: #f1f5f9;
            --text-muted: #cbd5e1;
            --slide-bg: linear-gradient(135deg, #0f172a 0%, #1e293b 100%);
        }

        /* Dark Mode Specific Styles */
        :is(html[data-theme="dark"], html.dark-mode, body.dark-mode, .dark-mode) .card,
        :is(html[data-theme="dark"], html.dark-mode, body.dark-mode, .dark-mode) .icon-card {
            box-shadow: 0 10px 15px -3px rgba(0, 0, 0, 0.5);
            border-color: var(--card-border);
        }

        :is(html[data-theme="dark"], html.dark-mode, body.dark-mode, .dark-mode) .header {
            background: linear-gradient(135deg, #1e3a8a 0%, #0e7490 50%, #5b21b6 100%);
        }

        :is(html[data-theme="dark"], html.dark-mode, body.dark-mode, .dark-mode) .section-title {
            color: var(--primary);
        }

        /* Dark Mode: Highlight Box Overrides */
        :is(html[data-theme="dark"], html.dark-mode, body.dark-mode, .dark-mode) .highlight-box {
            background: rgba(30, 58, 138, 0.3);
            color: var(--text-main);
        }

        :is(html[data-theme="dark"], html.dark-mode, body.dark-mode, .dark-mode) .highlight-box.success {
            background: rgba(16, 185, 129, 0.2);
        }

        :is(html[data-theme="dark"], html.dark-mode, body.dark-mode, .dark-mode) .highlight-box.danger {
            background: rgba(239, 68, 68, 0.2);
        }

        :is(html[data-theme="dark"], html.dark-mode, body.dark-mode, .dark-mode) .highlight-box.warning {
            background: rgba(245, 158, 11, 0.2);
        }

        /* Dark Mode: Text Color Overrides */
        :is(html[data-theme="dark"], html.dark-mode, body.dark-mode, .dark-mode) .text-gray-600,
        :is(html[data-theme="dark"], html.dark-mode, body.dark-mode, .dark-mode) .text-gray-700 {
            color: var(--text-muted) !important;
        }

        :is(html[data-theme="dark"], html.dark-mode, body.dark-mode, .dark-mode) .text-gray-800,
        :is(html[data-theme="dark"], html.dark-mode, body.dark-mode, .dark-mode) .text-gray-900 {
            color: var(--text-main) !important;
        }

        :is(html[data-theme="dark"], html.dark-mode, body.dark-mode, .dark-mode) .card h3,
        :is(html[data-theme="dark"], html.dark-mode, body.dark-mode, .dark-mode) .card h4,
        :is(html[data-theme="dark"], html.dark-mode, body.dark-mode, .dark-mode) .icon-card h3 {
            color: var(--text-main);
        }

        :is(html[data-theme="dark"], html.dark-mode, body.dark-mode, .dark-mode) .quiz-option {
            background: var(--card-bg);
            border-color: var(--card-border);
            color: var(--text-main);
        }

        :is(html[data-theme="dark"], html.dark-mode, body.dark-mode, .dark-mode) .quiz-option .option-letter {
            background: rgba(96, 165, 250, 0.2);
            color: var(--primary);
        }

        :is(html[data-theme="dark"], html.dark-mode, body.dark-mode, .dark-mode) .quiz-explanation {
            background: rgba(30, 58, 138, 0.2);
            color: var(--text-main);
        }



        /* Theme Toggle Button */
        .theme-toggle-btn {
            position: fixed;
            top: 20px;
            right: 20px;
            bottom: auto;
            left: auto;
            width: 45px;
            height: 45px;
            border-radius: 50%;
            background: rgba(255, 255, 255, 0.9);
            border: 1px solid var(--gray-200);
            cursor: pointer;
            z-index: 1000;
            display: flex;
            align-items: center;
            justify-content: center;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
            transition: all 0.3s ease;
            color: var(--gray-700);
        }

        :is(html[data-theme="dark"], html.dark-mode, body.dark-mode, .dark-mode) .theme-toggle-btn {
            position: fixed;
            top: 20px;
            right: 20px;
            bottom: auto;
            left: auto;
            width: 45px;
            height: 45px;
            border-radius: 50%;
            background: rgba(255, 255, 255, 0.9);
            border: 1px solid var(--gray-200);
            cursor: pointer;
            z-index: 1000;
            display: flex;
            align-items: center;
            justify-content: center;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
            transition: all 0.3s ease;
            color: var(--gray-700);
        }

        .theme-toggle-btn:hover {
            transform: rotate(15deg) scale(1.1);
        }


        /* Base styles */
        html {
            scroll-behavior: smooth;
        }

        body {
            font-family: 'Inter', sans-serif;
            background-color: var(--light, #f8fafc);
            color: var(--dark);
            -webkit-font-smoothing: antialiased;
            -moz-osx-font-smoothing: grayscale;
            margin: 0;
            padding: 0;
        }

        /* Progress bar */
        .progress-bar {
            height: 5px;
            background: #e5e7eb;
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            z-index: 1000;
        }

        .progress-fill {
            height: 100%;
            background: var(--primary);
            width: 0%;
            transition: width 0.4s ease-in-out;
            border-radius: 0 2px 2px 0;
        }

        .home-btn {
            position: fixed;
            bottom: 20px;
            right: 20px;
            background-color: #3b82f6;
            color: white;
            width: 50px;
            height: 50px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.5rem;
            text-decoration: none;
            z-index: 1002;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.2);
            transition: all 0.3s ease;
        }

        .home-btn:hover {
            background: var(--secondary);
            transform: scale(1.1);
            box-shadow: 0 4px 12px rgba(59, 130, 246, 0.4);
        }

        .complete-btn {
            position: fixed;
            bottom: 20px;
            left: 50%;
            transform: translateX(-50%);
            background: linear-gradient(135deg, #10b981, #059669);
            color: white;
            width: 160px;
            height: 45px;
            font-size: 0.8rem;
            font-weight: 600;
            border-radius: 22px;
            cursor: pointer;
            z-index: 1002;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 6px;
            box-shadow: 0 6px 20px rgba(16, 185, 129, 0.35), 0 3px 8px rgba(0, 0, 0, 0.15);
            border: 2px solid rgba(255, 255, 255, 0.3);
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            text-transform: uppercase;
            letter-spacing: 0.5px;
            overflow: hidden;
        }

        .complete-btn::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.3), transparent);
            transition: left 0.5s;
        }

        .complete-btn:hover::before {
            left: 100%;
        }

        .complete-btn:hover {
            background: linear-gradient(135deg, #059669, #047857);
            box-shadow: 0 12px 35px rgba(16, 185, 129, 0.6), 0 6px 15px rgba(0, 0, 0, 0.3);
            transform: translateX(-50%) translateY(-2px);
        }

        .complete-btn:active {
            transform: translateX(-50%) translateY(0);
            transition: all 0.1s ease;
        }

        .complete-btn:disabled {
            background: linear-gradient(135deg, #6b7280, #4b5563);
            cursor: not-allowed;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.2);
            opacity: 0.7;
            transform: translateX(-50%);
        }

        .complete-btn i {
            font-size: 0.9rem;
            transition: transform 0.3s ease;
        }

        .complete-btn:hover i {
            transform: scale(1.2) rotate(5deg);
        }

        :root {
            --primary: #3b82f6;
            --secondary: #4b5563;
            --success: #22c55e;
            --warning: #f59e0b;
            --info: #06b6d4;
            --light: #fefefe;
            --dark: #0f172a;
            --accent: #9ca3af;
            --course-id:
                <?php echo (int) ($course_id ?? 0); ?>
            ;
        }

        html {
            scroll-behavior: smooth;
        }

        body {
            font-family: 'Inter', sans-serif;
            background-color: var(--light, #f8fafc);
            color: var(--dark);
            -webkit-font-smoothing: antialiased;
            -moz-osx-font-smoothing: grayscale;
        }

        .slide {
            min-height: 100vh;
            width: 100%;
            display: none;
            align-items: center;
            justify-content: center;
            padding: 2rem 1rem;
            transition: opacity 0.5s ease-in-out;
        }

        .slide.active {
            display: flex;
            animation: fadeIn 0.6s ease-in-out;
        }

        .container {
            max-width: 1200px;
            width: 100%;
            background: var(--card-bg);
            border-radius: 16px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
            overflow: hidden;
            border: 1px solid var(--card-border);
        }

        .header {
            background: linear-gradient(135deg, var(--primary), var(--secondary));
            color: white;
            padding: 2.5rem;
            text-align: center;
            position: relative;
        }

        .header h1 {
            font-size: clamp(2rem, 5vw, 2.8rem);
            font-weight: 700;
            margin-bottom: 0.5rem;
        }

        .header p {
            font-size: clamp(1rem, 3vw, 1.3rem);
            opacity: 0.9;
        }

        .content {
            padding: clamp(1.5rem, 5vw, 3rem);
        }

        .section-title {
            color: var(--primary);
            font-size: clamp(1.5rem, 4vw, 2rem);
            margin-bottom: 1.5rem;
            border-left: 5px solid var(--primary);
            padding-left: 1rem;
            font-weight: 600;
        }

        .icon-container {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 1.5rem;
            margin: 2rem 0;
        }

        /* Grid layouts for side-by-side content */
        .grid-2 {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 1.5rem;
        }

        .grid-3 {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 1.5rem;
        }

        .icon-card {
            background: var(--card-bg);
            border-radius: 12px;
            padding: 1.5rem;
            text-align: center;
            transition: transform 0.3s ease, box-shadow 0.3s ease, border-color 0.3s ease;
            cursor: pointer;
            border: 1px solid var(--card-border);
        }

        .icon-card:hover {
            box-shadow: 0 12px 24px rgba(245, 158, 11, 0.15);
            border-color: var(--primary);
        }

        .icon-card i {
            font-size: 3rem;
            margin-bottom: 1rem;
            transition: color 0.3s ease;
        }

        .icon-card:hover i {
            color: var(--accent);
        }

        .btn {
            background: var(--primary);
            color: white;
            border: none;
            padding: 0.85rem 1.75rem;
            border-radius: 8px;
            cursor: pointer;
            font-size: 1rem;
            font-weight: 500;
            transition: background 0.3s ease, transform 0.3s ease, box-shadow 0.3s ease;
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
        }

        .btn:hover {
            background: var(--secondary);
            box-shadow: 0 4px 15px rgba(245, 158, 11, 0.3);
        }

        .btn-secondary {
            background: #64748b;
        }

        .btn-secondary:hover {
            background: #475569;
            box-shadow: 0 4px 15px rgba(100, 116, 139, 0.3);
        }

        .nav-buttons {
            display: flex;
            justify-content: space-between;
            margin-top: 2rem;
        }

        .quiz-option {
            background: white;
            border: 2px solid #e5e7eb;
            border-radius: 8px;
            padding: 1rem;
            margin: 0.5rem 0;
            cursor: pointer;
            transition: all 0.3s ease;
        }

        .quiz-option:hover {
            border-color: var(--primary);
            background: #fefefe;
        }

        .quiz-option.correct {
            border-color: #22c55e;
            background: #f0fdf4;
        }

        .quiz-option.incorrect {
            border-color: #ef4444;
            background: #fef2f2;
        }

        .quiz-option.disabled {
            cursor: default;
            opacity: 0.6;
        }

        .quiz-explanation {
            margin-top: 1rem;
            padding: 1rem;
            background: #f9fafb;
            border-radius: 8px;
            border-left: 4px solid var(--primary);
        }

        .author-box {
            position: fixed;
            bottom: 20px;
            left: 20px;
            top: auto;
            right: auto;
            background: rgba(255, 255, 255, 0.95);
            border-radius: 12px;
            padding: 0.75rem 1rem;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.15);
            z-index: 1001;
            display: flex;
            align-items: center;
            gap: 0.5rem;
            font-size: 0.875rem;
            color: #374151;
        }

        .author-box a {
            color: var(--primary);
            text-decoration: none;
            font-weight: 600;
        }

        .author-close-btn {
            background: none;
            border: none;
            color: #6b7280;
            cursor: pointer;
            font-size: 1.25rem;
            line-height: 1;
            padding: 0;
            width: 20px;
            height: 20px;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .author-close-btn:hover {
            color: #374151;
        }

        .copyright-btn {
            position: fixed;
            bottom: 140px;
            right: 20px;
            background: var(--primary);
            color: white;
            width: 50px;
            height: 50px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.2rem;
            text-decoration: none;
            z-index: 1002;
            border: 2px solid rgba(255, 255, 255, 0.3);
            transition: all 0.3s ease;
            cursor: pointer;
        }

        .copyright-btn:hover {
            background: var(--secondary);
            transform: scale(1.1);
            box-shadow: 0 4px 12px rgba(59, 130, 246, 0.4);
        }

        .forum-btn {
            position: fixed;
            bottom: 80px;
            right: 20px;
            background: var(--primary);
            color: white;
            width: 50px;
            height: 50px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.2rem;
            text-decoration: none;
            z-index: 1002;
            border: 2px solid rgba(255, 255, 255, 0.3);
            transition: all 0.3s ease;
            cursor: pointer;
        }

        .forum-btn:hover {
            background: var(--secondary);
            transform: scale(1.1);
            box-shadow: 0 4px 12px rgba(59, 130, 246, 0.4);
        }

        @keyframes fadeIn {
            from {
                opacity: 0;
                transform: translateY(20px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }
    </style>
    <link rel="stylesheet" href="../../css/style.css">
    <link rel="stylesheet" href="../../css/course_style.css">

    <script nonce="<?php echo $cspNonce; ?>" src="<?php echo htmlspecialchars(asset_relative_url('assets/course_event_runtime.js', '../../'), ENT_QUOTES); ?>" defer></script>
    <link rel="stylesheet" href="../../assets/css/course-dual-mode-fix.css" data-edu-dual-mode="1">
    <link rel="stylesheet" href="../../assets/css/course-ux-polish.css" data-edu-ux-polish="1">
</head>

<body data-on-contextmenu="return false;" data-course-shell="1">
    <script nonce="<?php echo $cspNonce; ?>">
        const CURRENT_COURSE_ID = <?php echo $courseId; ?>;
        // Instant theme application
        (function () {
            const savedTheme = localStorage.getItem('theme');
            if (savedTheme === 'dark') {
                document.documentElement.classList.add('dark-mode');
            }
        })();

    </script>
    <?php renderLegacyCourseShellStart(
        $courseTitle,
        $courseSubtitle,
        $estimatedMinutes,
        $totalSlides,
        $backToCoursesUrl,
        $bookmarkConfig,
        $backLinkLabel
    ); ?>

<!-- Slide 1: Title Page -->
    <div class="slide active" id="slide1">
        <div class="container">
            <div class="header" style="background: linear-gradient(135deg, #1e3a8a, #0e7490);">
                <h1><i class="fas fa-heartbeat pulse"></i> Comprehensive Resuscitation</h1>
                <p>Advanced Multidisciplinary Critical Care & ACLS/ATLS mastery</p>
            </div>
            <div class="content">
                <h2 class="section-title">Evidence-Based Resuscitation</h2>
                <p class="text-lg text-gray-700 mb-6">This curriculum is aligned with the <strong>2025 AHA Guidelines for CPR & ECC</strong>, the <strong>2025 ERC/ESICM Post-Resuscitation Care Guidelines</strong>, <strong>Surviving Sepsis Campaign 2021</strong>, and <strong>ATLS (11th Ed)</strong>. Focused on high-acuity resuscitation and post-ROSC care.</p>
                <div class="icon-container">
                    <div class="icon-card">
                        <i class="fas fa-project-diagram text-blue-600"></i>
                        <h3 class="font-bold text-xl mb-2">Systems Pathway</h3>
                        <p>Cardiovascular, Respiratory, Neuro, Metabolic & Trauma stabilization.</p>
                    </div>
                    <div class="icon-card">
                        <i class="fas fa-pills text-red-500"></i>
                        <h3 class="font-bold text-xl mb-2">Vasopressors & Pharmacology</h3>
                        <p>Advanced hemodynamics, push-dose pressors, and RSI induction algorithms.</p>
                    </div>
                    <div class="icon-card">
                        <i class="fas fa-stopwatch text-green-600"></i>
                        <h3 class="font-bold text-xl mb-2">Time-Critical Bundles</h3>
                        <p>Hour-1 Sepsis bundle, MTP initiation, and Target Temperature Management.</p>
                    </div>
                </div>
                <div class="nav-buttons">
                    <div></div>
                    <button class="btn" data-on-click="nextSlide()">Begin Course <i
                            class="fas fa-arrow-right"></i></button>
                </div>
            </div>
        </div>
    </div>


    <!-- Slide 2: ACLS Algorithm -->
    <div class="slide" id="slide2">
        <div class="container">
            <div class="header" style="background: linear-gradient(135deg, #7f1d1d, #b91c1c);">
                <h1><i class="fas fa-file-medical-alt"></i> ACLS Cardiac Arrest Algorithm</h1>
                <p>Systematic Approach to Adult Cardiac Arrest</p>
            </div>
            <div class="content">
                <h2 class="section-title">Shockable vs Non-Shockable Rhythms</h2>
                <div class="grid grid-cols-2 gap-4 mb-4">
                    <div class="bg-red-50 p-4 rounded-lg border-l-4 border-red-600">
                        <h3 class="font-bold text-red-800 text-lg mb-2">VF / pVT (Shockable)</h3>
                        <ul class="space-y-2 text-sm text-gray-800">
                            <li><i class="fas fa-bolt text-red-500"></i> <strong>Shock 1:</strong> 120-200J Biphasic
                            </li>
                            <li><i class="fas fa-hands text-blue-500"></i> <strong>CPR 2 min:</strong> High-quality,
                                minimize interruptions</li>
                            <li><i class="fas fa-bolt text-red-500"></i> <strong>Shock 2</strong></li>
                            <li><i class="fas fa-syringe text-purple-500"></i> <strong>Epinephrine:</strong> 1mg IV/IO
                                q3-5 min</li>
                            <li><i class="fas fa-bolt text-red-500"></i> <strong>Shock 3</strong></li>
                            <li><i class="fas fa-syringe text-purple-500"></i> <strong>Amiodarone:</strong> 300mg IV/IO
                                (first dose), 150mg (second dose) OR <strong>Lidocaine:</strong> 1-1.5mg/kg</li>
                        </ul>
                    </div>
                    <div class="bg-blue-50 p-4 rounded-lg border-l-4 border-blue-600">
                        <h3 class="font-bold text-blue-800 text-lg mb-2">PEA / Asystole (Non-Shockable)</h3>
                        <ul class="space-y-2 text-sm text-gray-800">
                            <li><i class="fas fa-hands text-blue-500"></i> <strong>Immediate CPR:</strong> 2 minutes
                                continuous</li>
                            <li><i class="fas fa-syringe text-purple-500"></i> <strong>Epinephrine ASAP:</strong> 1mg
                                IV/IO q3-5 min</li>
                            <li><i class="fas fa-search text-orange-500"></i> <strong>Identify Reversible Causes (H's &
                                    T's):</strong>
                                <br>- Hypovolemia, Hypoxia, Hydrogen ion (acidosis)
                                <br>- Hypo/Hyperkalemia, Hypothermia
                                <br>- Tension pneumothorax, Tamponade, Toxins
                                <br>- Thrombosis (pulmonary or coronary)
                            </li>
                        </ul>
                    </div>
                </div>
                <div class="bg-gray-100 p-4 rounded text-sm text-center">
                    <i class="fas fa-exclamation-triangle text-warning"></i> <strong>HQ-CPR Metrics:</strong> Rate
                    100-120/min, Depth 2-2.4", full recoil, PETCO2 > 10mmHg
                </div>
                <div class="nav-buttons">
                    <button class="btn btn-secondary" data-on-click="prevSlide()"><i class="fas fa-arrow-left"></i>
                        Previous</button>
                    <button class="btn" data-on-click="nextSlide()">Next <i class="fas fa-arrow-right"></i></button>
                </div>
            </div>
        </div>
    </div>


    <!-- Slide 3: Sepsis -->
    <div class="slide" id="slide3">
        <div class="container">
            <div class="header" style="background: linear-gradient(135deg, #064e3b, #047857);">
                <h1><i class="fas fa-bacteria"></i> Sepsis & Septic Shock</h1>
                <p>Hour-1 Priorities & Hemodynamic Reassessment</p>
            </div>
            <div class="content">
                <h2 class="section-title">Surviving Sepsis Campaign (SSC)</h2>
                <div class="grid grid-cols-2 gap-6">
                    <div>
                        <div class="icon-card mb-4 border-t-4 border-green-500">
                            <h3 class="font-bold text-lg text-green-800"><i class="fas fa-stopwatch"></i> The Hour-1
                                Bundle</h3>
                            <ol class="list-decimal pl-5 text-sm text-left space-y-2 mt-2">
                                <li>Measure lactate (remeasure if initial >2 mmol/L).</li>
                                <li>Obtain blood cultures <strong>prior</strong> to antibiotics.</li>
                                <li>Administer broad-spectrum antibiotics (e.g., Vanco + Cefepime).</li>
                                <li>Administer 30 mL/kg crystalloid for hypotension or lactate ≥4.</li>
                                <li>Apply vasopressors if hypotensive during/after fluid to maintain MAP ≥ 65.</li>
                            </ol>
                        </div>
                    </div>
                    <div>
                        <div class="icon-card border-t-4 border-purple-500">
                            <h3 class="font-bold text-lg text-purple-800"><i class="fas fa-tint"></i> Vasopressor
                                Strategy</h3>
                            <ul class="text-sm text-left space-y-2 mt-2">
                                <li><strong>1st Line:</strong> Norepinephrine (Levophed) 0.01-3.0 mcg/kg/min.</li>
                                <li><strong>2nd Line:</strong> Add Vasopressin 0.03-0.04 U/min (do not titrate) if
                                    refractory.</li>
                                <li><strong>3rd Line:</strong> Epinephrine infusion.</li>
                                <li><em>Adjuncts:</em> Consider IV Hydrocortisone 200mg/day if MAP unresponsive.</li>
                                <li><em>Reassess Dynamically:</em> Capillary refill, urine output, serial lactate, passive
                                    leg raise, and bedside echo rather than routine static CVP/ScvO2 targets.</li>
                            </ul>
                        </div>
                    </div>
                </div>
                <div class="nav-buttons">
                    <button class="btn btn-secondary" data-on-click="prevSlide()"><i class="fas fa-arrow-left"></i>
                        Previous</button>
                    <button class="btn" data-on-click="nextSlide()">Next <i class="fas fa-arrow-right"></i></button>
                </div>
            </div>
        </div>
    </div>


    <!-- Slide 4: Hemorrhagic Shock -->
    <div class="slide" id="slide4">
        <div class="container">
            <div class="header" style="background: linear-gradient(135deg, #7c2d12, #c2410c);">
                <h1><i class="fas fa-tint"></i> Hemorrhagic Shock & ATLS</h1>
                <p>Massive Transfusion & Damage Control</p>
            </div>
            <div class="content">
                <h2 class="section-title">Damage Control Resuscitation (DCR)</h2>

                <div class="grid grid-cols-3 gap-4 mb-6">
                    <div class="bg-white border rounded p-3 text-center shadow-sm">
                        <i class="fas fa-vial text-red-600 text-3xl mb-2"></i>
                        <h4 class="font-bold text-sm">Permissive Hypotension</h4>
                        <p class="text-xs text-gray-600 mt-1">Target SBP 80-90 mmHg (or palpable radial) to prevent clot
                            disruption. Contraindicated in TBI (Target MAP >80).</p>
                    </div>
                    <div class="bg-white border rounded p-3 text-center shadow-sm">
                        <i class="fas fa-layer-group text-blue-600 text-3xl mb-2"></i>
                        <h4 class="font-bold text-sm">Balanced MTP (1:1:1)</h4>
                        <p class="text-xs text-gray-600 mt-1">1 PRBC : 1 FFP : 1 Platelet pack. Prevents dilutional
                            coagulopathy compared to crystalloid-heavy regimens.</p>
                    </div>
                    <div class="bg-white border rounded p-3 text-center shadow-sm">
                        <i class="fas fa-capsules text-purple-600 text-3xl mb-2"></i>
                        <h4 class="font-bold text-sm">TXA (Tranexamic Acid)</h4>
                        <p class="text-xs text-gray-600 mt-1">Administer within 3 hours. 1g IV over 10 min, then 1g IV
                            infused over 8 hours (CRASH-2/MATTERs trials).</p>
                    </div>
                </div>

                <div class="bg-red-50 p-4 rounded-lg">
                    <h3 class="font-bold text-red-800">Lethal Triad of Trauma</h3>
                    <div class="flex justify-between mt-2">
                        <div class="text-center w-1/3"><strong>Hypothermia</strong><br><span
                                class="text-xs text-gray-600">Loss of coagulation enzyme function at &lt; 34°C</span>
                        </div>
                        <div class="text-center w-1/3"><strong>Acidosis</strong><br><span
                                class="text-xs text-gray-600">Poor perfusion generates lactate. Reduces clot
                                strength.</span></div>
                        <div class="text-center w-1/3"><strong>Coagulopathy</strong><br><span
                                class="text-xs text-gray-600">Factor consumption and fibrinolysis.</span></div>
                    </div>
                </div>

                <div class="nav-buttons">
                    <button class="btn btn-secondary" data-on-click="prevSlide()"><i class="fas fa-arrow-left"></i>
                        Previous</button>
                    <button class="btn" data-on-click="nextSlide()">Next <i class="fas fa-arrow-right"></i></button>
                </div>
            </div>
        </div>
    </div>


    <!-- Slide 5: RSI Pharmacology -->
    <div class="slide" id="slide5">
        <div class="container">
            <div class="header" style="background: linear-gradient(135deg, #1e40af, #4338ca);">
                <h1><i class="fas fa-lungs"></i> Airway Management & RSI</h1>
                <p>Rapid Sequence Intubation Pharmacology</p>
            </div>
            <div class="content">
                <h2 class="section-title">Induction & Paralytic Agents</h2>
                <div class="overflow-x-auto mb-6">
                    <table class="min-w-full text-sm border-collapse border border-gray-300">
                        <thead class="bg-gray-100">
                            <tr>
                                <th class="border p-2">Agent Category</th>
                                <th class="border p-2">Drug</th>
                                <th class="border p-2">Dose (IV)</th>
                                <th class="border p-2">Pros / Considerations</th>
                                <th class="border p-2">Contraindications</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td class="border p-2 font-bold bg-blue-50" rowspan="3">Induction</td>
                                <td class="border p-2"><strong>Ketamine</strong></td>
                                <td class="border p-2">1-2 mg/kg</td>
                                <td class="border p-2">Preserves airway reflexes, Bronchodilator, Hemodynamically stable
                                    (sympathomimetic)</td>
                                <td class="border p-2">Severe HTN, known schizophrenia</td>
                            </tr>
                            <tr>
                                <td class="border p-2"><strong>Etomidate</strong></td>
                                <td class="border p-2">0.3 mg/kg</td>
                                <td class="border p-2">Cardiostable, decreases ICP</td>
                                <td class="border p-2">Septic shock (adrenal suppression risk)</td>
                            </tr>
                            <tr>
                                <td class="border p-2"><strong>Propofol</strong></td>
                                <td class="border p-2">1-2.5 mg/kg</td>
                                <td class="border p-2">Rapid onset, neuroprotective, anticonvulsant</td>
                                <td class="border p-2">Hemodynamic instability (causes hypotension), soy/egg allergy
                                </td>
                            </tr>
                            <tr>
                                <td class="border p-2 font-bold bg-red-50" rowspan="2">Paralytics</td>
                                <td class="border p-2"><strong>Rocuronium</strong></td>
                                <td class="border p-2">1.0-1.2 mg/kg</td>
                                <td class="border p-2">No hyperkalemia risk, sustained duration (45-60m)</td>
                                <td class="border p-2">Allergy (reversal requires Sugammadex)</td>
                            </tr>
                            <tr>
                                <td class="border p-2"><strong>Succinylcholine</strong></td>
                                <td class="border p-2">1.5-2.0 mg/kg</td>
                                <td class="border p-2">Depolarizing, rapid offset (5-10m)</td>
                                <td class="border p-2">Hyperkalemia, crush injury, burns > 72hr, neurogenic myopathy
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
                <div class="bg-gray-50 border-l-4 border-gray-400 p-3 text-sm">
                    <strong>Pretreatment considerations (LOAD):</strong> Lidocaine (for reactive airways/TBI), Opioids
                    (Fentanyl 3mcg/kg for sympathetic blunting), Atropine (pediatrics to prevent reflex bradycardia),
                    Defasciculating dose.
                </div>
                <div class="nav-buttons">
                    <button class="btn btn-secondary" data-on-click="prevSlide()"><i class="fas fa-arrow-left"></i>
                        Previous</button>
                    <button class="btn" data-on-click="nextSlide()">Next <i class="fas fa-arrow-right"></i></button>
                </div>
            </div>
        </div>
    </div>


    <!-- Slide 6: Post-Cardiac Arrest -->
    <div class="slide" id="slide6">
        <div class="container">
            <div class="header" style="background: linear-gradient(135deg, #1e293b, #334155);">
                <h1><i class="fas fa-snowflake"></i> Post-Cardiac Arrest Care</h1>
                <p>Targeted Temperature Management & Neuroprognostication</p>
            </div>
            <div class="content">
                <h2 class="section-title">ROSC Management Pathway</h2>
                <div class="grid grid-cols-2 gap-6">
                    <div class="bg-blue-50 p-4 rounded-lg">
                        <h3 class="font-bold text-blue-800 mb-2"><i class="fas fa-thermometer-half"></i> Targeted Temperature Management (2025 ERC/ESICM)</h3>
                        <p class="text-sm">For comatose adult patients after ROSC. Individualized approach preferred over strict hypothermia.</p>
                        <ul class="list-disc pl-5 mt-2 text-sm text-gray-700">
                            <li>Use protocolized temperature control with strict fever prevention; no single low target is clearly superior for every patient.</li>
                            <li>Maintain active temperature control for at least 36 hours, with continued fever prevention afterward per local protocol.</li>
                            <li><strong>Shivering control:</strong> Acetaminophen, buspirone, magnesium, dexmedetomidine, or neuromuscular blockade as needed.</li>
                            <li>Continuous temperature monitoring and protocolized care.</li>
                        </ul>
                    </div>
                    <div class="bg-green-50 p-4 rounded-lg">
                        <h3 class="font-bold text-green-800 mb-2"><i class="fas fa-brain"></i> Neuroprognostication (2025 ERC/ESICM)</h3>
                        <p class="text-sm">Multimodal prognostication delayed to avoid self-fulfilling prophecy. Must wait at least 72 hours after return to normothermia.</p>
                        <ul class="list-disc pl-5 mt-2 text-sm text-gray-700">
                            <li><strong>Timing:</strong> ≥72 hours after normothermia (or longer if sedatives used).</li>
                            <li><strong>Clinical:</strong> Bilateral absence of pupillary and corneal reflexes.</li>
                            <li><strong>Electrophysiology:</strong> Bilateral absent N20 SSEP or highly malignant EEG patterns.</li>
                            <li><strong>Imaging/Biomarkers:</strong> Use in combination (CT/MRI, NSE levels).</li>
                        </ul>
                    </div>
                </div>
                <div class="nav-buttons">
                    <button class="btn btn-secondary" data-on-click="prevSlide()"><i class="fas fa-arrow-left"></i>
                        Previous</button>
                    <button class="btn" data-on-click="nextSlide()">Next <i class="fas fa-arrow-right"></i></button>
                </div>
            </div>
        </div>
    </div>


    <!-- Slide 7: Anaphylaxis -->
    <div class="slide" id="slide7">
        <div class="container">
            <div class="header" style="background: linear-gradient(135deg, #d97706, #b45309);">
                <h1><i class="fas fa-allergies"></i> Anaphylaxis & Allergy Resuscitation</h1>
                <p>Rapid Diagnosis and Multi-System Intervention</p>
            </div>
            <div class="content">
                <h2 class="section-title">Epinephrine is First-Line</h2>
                <div class="grid grid-cols-2 gap-6">
                    <div>
                        <div class="bg-red-50 p-4 rounded border-l-4 border-red-500 mb-4">
                            <h3 class="font-bold text-red-800"><i class="fas fa-syringe"></i> Epinephrine Administration
                            </h3>
                            <p class="text-sm mt-2 text-gray-800">
                                <strong>Dose (Adult):</strong> 0.3 - 0.5 mg IM (1:1,000 / 1mg/mL solution)<br>
                                <strong>Site:</strong> Anterolateral thigh (vastus lateralis) for fastest
                                absorption.<br>
                                <strong>Repeat:</strong> Every 5-15 minutes if no response.
                            </p>
                        </div>
                        <div class="bg-blue-50 p-4 rounded border-l-4 border-blue-500">
                            <h3 class="font-bold text-blue-800">Refractory Anaphylaxis</h3>
                            <ul class="text-sm mt-2 space-y-2 text-gray-800 list-disc pl-4">
                                <li><strong>IV Epinephrine Drip:</strong> 1-10 mcg/min titrated to effect.</li>
                                <li><strong>Glucagon:</strong> For beta-blocked patients unresponsive to epi. Dose:
                                    1-5mg IV over 5 min, followed by 5-15mcg/min infusion.</li>
                                <li><strong>Fluids:</strong> Large volume (1-2L initially) due to profound
                                    vasodilation/third-spacing.</li>
                            </ul>
                        </div>
                    </div>
                    <div>
                        <div class="icon-card border-t-4 border-green-500 h-full">
                            <h3 class="font-bold text-green-800"><i class="fas fa-pills"></i> Adjunctive Therapies</h3>
                            <span class="text-xs text-gray-500 italic mb-2 block">These do NOT replace
                                epinephrine.</span>
                            <ul class="text-sm mt-3 space-y-3 text-left">
                                <li><strong>Steroids:</strong> Methylprednisolone 125mg IV. Prevents biphasic reaction
                                    (onset hours later).</li>
                                <li><strong>H1 Antagonist:</strong> Diphenhydramine 25-50mg IV for pruritus/urticaria.
                                </li>
                                <li><strong>H2 Antagonist:</strong> Famotidine 20mg IV. Combined with H1 blockers is
                                    superior.</li>
                                <li><strong>Albuterol:</strong> 2.5-5mg neb for bronchospasm resistant to epi.</li>
                            </ul>
                        </div>
                    </div>
                </div>
                <div class="nav-buttons">
                    <button class="btn btn-secondary" data-on-click="prevSlide()"><i class="fas fa-arrow-left"></i>
                        Previous</button>
                    <button class="btn" data-on-click="nextSlide()">Next <i class="fas fa-arrow-right"></i></button>
                </div>
            </div>
        </div>
    </div>


    <!-- Slide 8: ATLS Primary Survey -->
    <div class="slide" id="slide8">
        <div class="container">
            <div class="header" style="background: linear-gradient(135deg, #1f2937, #111827);">
                <h1><i class="fas fa-user-shield"></i> ATLS Primary Survey</h1>
                <p>The Alphabet of Resuscitation: ABCDE</p>
            </div>
            <div class="content">
                <h2 class="section-title">Sequential Lifesaving Approach</h2>
                <div class="space-y-3">
                    <div class="p-3 bg-white border border-gray-200 rounded shadow-sm flex items-start gap-4">
                        <div
                            class="w-12 h-12 rounded-full bg-blue-100 flex items-center justify-center text-blue-700 font-bold text-xl shrink-0">
                            A</div>
                        <div>
                            <h4 class="font-bold">Airway & C-Spine</h4>
                            <p class="text-sm text-gray-700">Assess patency (vocalization, stridor). Clear obstruction.
                                Secure with definitive airway (ETT/surgical) if GCS &lt; 8 or unable to protect. <span
                                    class="bg-blue-50 px-1 py-0.5 rounded border border-blue-200 text-blue-800">
                                    C-collar</span> simultaneously.</p>
                        </div>
                    </div>
                    <div class="p-3 bg-white border border-gray-200 rounded shadow-sm flex items-start gap-4">
                        <div
                            class="w-12 h-12 rounded-full bg-green-100 flex items-center justify-center text-green-700 font-bold text-xl shrink-0">
                            B</div>
                        <div>
                            <h4 class="font-bold">Breathing & Ventilation</h4>
                            <p class="text-sm text-gray-700">Inspect/auscultate. Identify <span
                                    class="text-red-600 font-bold">tension pneumothorax</span> (needs needle
                                decompression or finger thoracostomy), massive hemothorax, or flail chest. Apply
                                high-flow O2.</p>
                        </div>
                    </div>
                    <div class="p-3 bg-white border border-gray-200 rounded shadow-sm flex items-start gap-4">
                        <div
                            class="w-12 h-12 rounded-full bg-red-100 flex items-center justify-center text-red-700 font-bold text-xl shrink-0">
                            C</div>
                        <div>
                            <h4 class="font-bold">Circulation & Hemorrhage Control</h4>
                            <p class="text-sm text-gray-700">Stop bleeding (tourniquets, pelvic binders, direct
                                pressure). 2 large-bore IVs / IO. FAST exam. Initiate MTP if indicated. Assess perfusion
                                (cap refill, HR, BP).</p>
                        </div>
                    </div>
                    <div class="p-3 bg-white border border-gray-200 rounded shadow-sm flex items-start gap-4">
                        <div
                            class="w-12 h-12 rounded-full bg-purple-100 flex items-center justify-center text-purple-700 font-bold text-xl shrink-0">
                            D</div>
                        <div>
                            <h4 class="font-bold">Disability (Neuro)</h4>
                            <p class="text-sm text-gray-700">Rapid neuro exam: GCS (Eye, Motor, Verbal). Pupillary light
                                response. Lateralizing signs indicating herniation (prepare mannitol/hypertonic saline).
                            </p>
                        </div>
                    </div>
                    <div class="p-3 bg-white border border-gray-200 rounded shadow-sm flex items-start gap-4">
                        <div
                            class="w-12 h-12 rounded-full bg-orange-100 flex items-center justify-center text-orange-700 font-bold text-xl shrink-0">
                            E</div>
                        <div>
                            <h4 class="font-bold">Exposure & Environment</h4>
                            <p class="text-sm text-gray-700">Completely undress the patient. Log-roll to examine the
                                back (maintain spine precautions). Prevent hypothermia (warm blankets, warmed
                                fluids/blood rooms).</p>
                        </div>
                    </div>
                </div>
                <div class="nav-buttons">
                    <button class="btn btn-secondary" data-on-click="prevSlide()"><i class="fas fa-arrow-left"></i>
                        Previous</button>
                    <button class="btn" data-on-click="nextSlide()">Next <i class="fas fa-arrow-right"></i></button>
                </div>
            </div>
        </div>
    </div>


    <!-- Slide 9: ATLS Secondary Survey -->
    <div class="slide" id="slide9">
        <div class="container">
            <div class="header" style="background: linear-gradient(135deg, #1f2937, #111827);">
                <h1><i class="fas fa-search-plus"></i> ATLS Secondary Survey</h1>
                <p>Head-to-Toe Evaluation</p>
            </div>
            <div class="content">
                <h2 class="section-title">The "Tubes and Fingers in Every Orifice" Phase</h2>
                <div class="mb-4 bg-yellow-50 p-4 border-l-4 border-yellow-500 text-sm">
                    <strong>Rule:</strong> Only proceeds AFTER primary survey is complete, ABCDEs reassessed, and
                    resuscitation initiated. If patient destabilizes, RETURN TO PRIMARY SURVEY!
                </div>

                <div class="grid grid-cols-2 gap-6">
                    <div>
                        <ul class="space-y-4">
                            <li class="bg-gray-50 border p-3 rounded shadow-sm">
                                <h4 class="font-bold text-blue-800 border-b pb-1 mb-2">History (AMPLE)</h4>
                                <ul class="text-sm text-gray-700 list-disc pl-5">
                                    <li><strong>A</strong>llergies</li>
                                    <li><strong>M</strong>edications (blood thinners!)</li>
                                    <li><strong>P</strong>ast Medical/Surgical Hx</li>
                                    <li><strong>L</strong>ast meal</li>
                                    <li><strong>E</strong>vents/Environment of injury</li>
                                </ul>
                            </li>
                            <li class="bg-gray-50 border p-3 rounded shadow-sm">
                                <h4 class="font-bold text-blue-800 border-b pb-1 mb-2">Head/Maxillofacial</h4>
                                <p class="text-sm text-gray-700">Examine scalp for lacerations. Palpate facial bones.
                                    Assess for basilar skull fracture signs (Raccoon eyes, Battle's sign, CSF leak,
                                    hemotympanum).</p>
                            </li>
                        </ul>
                    </div>
                    <div>
                        <ul class="space-y-4">
                            <li class="bg-gray-50 border p-3 rounded shadow-sm">
                                <h4 class="font-bold text-blue-800 border-b pb-1 mb-2">Chest & Abdomen</h4>
                                <p class="text-sm text-gray-700">Palpate sternum and clavicles. CXR, Pelvic X-Ray.
                                    Abdomen: Distention, rigidity, guarding. Seatbelt sign.</p>
                            </li>
                            <li class="bg-gray-50 border p-3 rounded shadow-sm">
                                <h4 class="font-bold text-blue-800 border-b pb-1 mb-2">Pelvis/Perineum/Extremities</h4>
                                <p class="text-sm text-gray-700">Assess pelvic stability (spring only ONCE!).
                                    Genitourinary exam (blood at meatus? high-riding prostate?). Full MSK and
                                    neuromuscular evaluation (pulses, compartments).</p>
                            </li>
                        </ul>
                    </div>
                </div>

                <div class="nav-buttons">
                    <button class="btn btn-secondary" data-on-click="prevSlide()"><i class="fas fa-arrow-left"></i>
                        Previous</button>
                    <button class="btn" data-on-click="nextSlide()">Next <i class="fas fa-arrow-right"></i></button>
                </div>
            </div>
        </div>
    </div>


    <!-- Slide 10: ARDS & Respiratory -->
    <div class="slide" id="slide10">
        <div class="container">
            <div class="header" style="background: linear-gradient(135deg, #0369a1, #0c4a6e);">
                <h1><i class="fas fa-lungs-virus"></i> ARDS & Respiratory Resuscitation</h1>
                <p>Lung Protective Ventilation Strategies</p>
            </div>
            <div class="content">
                <h2 class="section-title">ARDSnet Protocol Essentials</h2>

                <div class="bg-white border rounded-lg overflow-hidden shadow mb-6">
                    <table class="w-full text-sm">
                        <thead class="bg-blue-900 text-white">
                            <tr>
                                <th class="py-3 px-4 text-left font-semibold">Parameter</th>
                                <th class="py-3 px-4 text-left font-semibold">ARDSnet Target</th>
                                <th class="py-3 px-4 text-left font-semibold">Rationale</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-200">
                            <tr class="bg-blue-50">
                                <td class="py-3 px-4 font-bold">Tidal Volume (Vt)</td>
                                <td class="py-3 px-4">4 - 6 mL/kg <strong>Predicted Body Weight (PBW)</strong></td>
                                <td class="py-3 px-4">Prevents volutrauma and alveolar overdistension. (Calculate PBW
                                    based on height, not actual weight).</td>
                            </tr>
                            <tr>
                                <td class="py-3 px-4 font-bold">Plateau Pressure (Pplat)</td>
                                <td class="py-3 px-4">
                                    &lt; 30 cm H<sub>2</sub>O
                                </td>
                                <td class="py-3 px-4">Prevents barotrauma. Measured via end-inspiratory hold. Decrease
                                    Vt by 1mL/kg if >30.</td>
                            </tr>
                            <tr class="bg-blue-50">
                                <td class="py-3 px-4 font-bold">Oxygenation (PaO2/SpO2)</td>
                                <td class="py-3 px-4">PaO2: 55-80 mmHg<br>SpO2: 88-95%</td>
                                <td class="py-3 px-4">Minimizes oxygen toxicity while ensuring adequate end-organ
                                    perfusion.</td>
                            </tr>
                            <tr>
                                <td class="py-3 px-4 font-bold">PEEP & FiO2</td>
                                <td class="py-3 px-4">Follow ARDSnet PEEP/FiO2 Ladder</td>
                                <td class="py-3 px-4">High PEEP recruits alveoli, improves compliance, prevents
                                    atelectrauma (cyclic opening/closing).</td>
                            </tr>
                        </tbody>
                    </table>
                </div>

                <div class="grid grid-cols-2 gap-4">
                    <div class="bg-gray-50 border p-3 rounded border-l-4 border-gray-400">
                        <h4 class="font-bold">Permissive Hypercapnia</h4>
                        <p class="text-xs text-gray-600">Accepting high PaCO2 to achieve low Vt/Pplat. Target pH > 7.20.
                            Administer bicarb infusion if pH drops dangerously low, or increase Respiratory Rate (max
                            35) as long as no auto-PEEP.</p>
                    </div>
                    <div class="bg-gray-50 border p-3 rounded border-l-4 border-gray-400">
                        <h4 class="font-bold">Prone Positioning / Paralytics</h4>
                        <p class="text-xs text-gray-600">Severe ARDS (P/F ratio &lt; 150): Early continuous neuromuscular
                                blockade (48h) and proning (16h/day) shown to improve mortality (PROSEVA trial).</p>
                    </div>
                </div>

                <div class="nav-buttons">
                    <button class="btn btn-secondary" data-on-click="prevSlide()"><i class="fas fa-arrow-left"></i>
                        Previous</button>
                    <button class="btn" data-on-click="nextSlide()">Next <i class="fas fa-arrow-right"></i></button>
                </div>
            </div>
        </div>
    </div>


    <!-- Slide 11: Neuro Resuscitation -->
    <div class="slide" id="slide11">
        <div class="container">
            <div class="header" style="background: linear-gradient(135deg, #1d4ed8, #1e3a8a);">
                <h1><i class="fas fa-brain"></i> Neuro Resuscitation</h1>
                <p>Elevated Intracranial Pressure (ICP) Management</p>
            </div>
            <div class="content">
                <h2 class="section-title">Brain Trauma Foundation Guidelines</h2>

                <div class="grid grid-cols-3 gap-4 mb-6">
                    <div class="bg-blue-50 border border-blue-200 rounded p-4 text-center">
                        <i class="fas fa-bed text-blue-600 text-3xl mb-2"></i>
                        <h4 class="font-bold text-sm">Tier 1 (Basics)</h4>
                        <ul class="text-xs text-left mt-2 space-y-1 text-gray-700">
                            <li>• Head elevated 30 degrees</li>
                            <li>• Head midline (jugular drainage)</li>
                            <li>• Sedation / Analgesia</li>
                            <li>• Normocarbia (PaCO2 35-40)</li>
                            <li>• Normoxia (SpO2 > 95%)</li>
                        </ul>
                    </div>
                    <div class="bg-yellow-50 border border-yellow-200 rounded p-4 text-center">
                        <i class="fas fa-vial text-yellow-600 text-3xl mb-2"></i>
                        <h4 class="font-bold text-sm">Tier 2 (Osmotherapy)</h4>
                        <ul class="text-xs text-left mt-2 space-y-1 text-gray-700">
                            <li>• Hypertonic Saline (3% or 23.4%) OR</li>
                            <li>• Mannitol (0.25-1g/kg) via central line</li>
                            <li>• CSF drainage (EVD)</li>
                            <li>• Mild hyperventilation (temporary)</li>
                        </ul>
                    </div>
                    <div class="bg-red-50 border border-red-200 rounded p-4 text-center">
                        <i class="fas fa-procedures text-red-600 text-3xl mb-2"></i>
                        <h4 class="font-bold text-sm">Tier 3 (Refractory)</h4>
                        <ul class="text-xs text-left mt-2 space-y-1 text-gray-700">
                            <li>• Barbiturate coma (Pentobarbital)</li>
                            <li>• Decompressive Craniectomy</li>
                            <li>• Deep hypothermia</li>
                        </ul>
                    </div>
                </div>

                <div class="bg-gray-100 p-4 border-l-4 border-purple-500 mb-4 text-sm text-gray-800">
                    <strong>Cerebral Perfusion Pressure (CPP):</strong> MAP - ICP. In traumatic brain injury, target CPP
                    > 60 mmHg. Thus, <strong>hypotension must be aggressively avoided</strong> (Target SBP > 100-110).
                </div>

                <div class="nav-buttons">
                    <button class="btn btn-secondary" data-on-click="prevSlide()"><i class="fas fa-arrow-left"></i>
                        Previous</button>
                    <button class="btn" data-on-click="nextSlide()">Next <i class="fas fa-arrow-right"></i></button>
                </div>
            </div>
        </div>
    </div>


    <!-- Slide 12: Metabolic Emergencies -->
    <div class="slide" id="slide12">
        <div class="container">
            <div class="header" style="background: linear-gradient(135deg, #059669, #065f46);">
                <h1><i class="fas fa-vial"></i> Metabolic Emergencies</h1>
                <p>Severe Hyperkalemia & Acid-Base Disorders</p>
            </div>
            <div class="content">
                <h2 class="section-title">Severe Hyperkalemia Management</h2>

                <div class="flex flex-col space-y-4 mb-6">
                    <div class="flex items-start bg-red-50 border border-red-200 rounded p-4 shadow-sm w-full">
                        <div class="w-1/4 text-red-700 font-bold text-lg"><i class="fas fa-heartbeat"></i> 1. Stabilize
                            Myocardium</div>
                        <div class="w-3/4 pl-4 border-l border-red-200 text-sm">
                            <p><strong>Immediate action if ECG changes</strong> (peaked T waves, QRS widening, sine
                                wave, bradycardia).<br>
                                <strong>Drug:</strong> Calcium Gluconate (10% 10-20mL) OR Calcium Chloride (10% 10mL via
                                central line). Stabilizes resting membrane potential. Lasts 30-60 min.
                            </p>
                        </div>
                    </div>

                    <div class="flex items-start bg-blue-50 border border-blue-200 rounded p-4 shadow-sm w-full">
                        <div class="w-1/4 text-blue-700 font-bold text-lg"><i class="fas fa-exchange-alt"></i> 2. Shift
                            Potassium (Intracellular)</div>
                        <div class="w-3/4 pl-4 border-l border-blue-200 text-sm">
                            <ul class="list-disc pl-5 space-y-1">
                                <li><strong>Insulin & Glucose:</strong> Regular Insulin 10 units IV + D50W (1 amp /
                                    25g). Drives K+ into cells. Monitor glucose!</li>
                                <li><strong>Beta-Agonists:</strong> Albuterol 10-20mg nebulized. High doses required.
                                </li>
                                <li><strong>Sodium Bicarbonate:</strong> 1 amp IV push. Efficacy debated; best if
                                    patient is severely acidotic.</li>
                            </ul>
                        </div>
                    </div>

                    <div class="flex items-start bg-green-50 border border-green-200 rounded p-4 shadow-sm w-full">
                        <div class="w-1/4 text-green-700 font-bold text-lg"><i class="fas fa-trash-alt"></i> 3. Excrete
                            Potassium</div>
                        <div class="w-3/4 pl-4 border-l border-green-200 text-sm">
                            <p><strong>Loop Diuretics:</strong> Furosemide (if renal function intact).<br>
                                <strong>GI Binders:</strong> Patiromer, Lokelma, SPS (Kayexalate - controversial).<br>
                                <strong>Hemodialysis:</strong> Definitive treatment for severe/refractory cases,
                                especially in end-stage renal disease (ESRD).
                            </p>
                        </div>
                    </div>
                </div>

                <div class="nav-buttons">
                    <button class="btn btn-secondary" data-on-click="prevSlide()"><i class="fas fa-arrow-left"></i>
                        Previous</button>
                    <button class="btn" data-on-click="nextSlide()">Next <i class="fas fa-arrow-right"></i></button>
                </div>
            </div>
        </div>
    </div>


    <!-- Slide 13: Toxicology -->
    <div class="slide" id="slide13">
        <div class="container">
            <div class="header" style="background: linear-gradient(135deg, #4c1d95, #3b0764);">
                <h1><i class="fas fa-skull-crossbones"></i> Toxicology Resuscitation</h1>
                <p>Crucial Toxidromes & Specific Antidotes</p>
            </div>
            <div class="content">
                <h2 class="section-title">Critical Overdose Pathways</h2>
                <div class="grid grid-cols-2 gap-4 mb-4">
                    <div class="bg-gray-100 p-3 rounded">
                        <h4 class="font-bold text-gray-800"><i class="fas fa-eye"></i> Opiate Toxidrome</h4>
                        <p class="text-xs mt-1"><strong>Signs:</strong> Miosis (pinpoint), respiratory depression, CNS
                            depression.<br>
                            <strong>Resuscitation:</strong> Naloxone (0.4-2mg IV/IM/IN). Support airway first if
                            hypoxemic.
                        </p>
                    </div>
                    <div class="bg-gray-100 p-3 rounded">
                        <h4 class="font-bold text-gray-800"><i class="fas fa-eye-slash"></i> Sympathomimetic vs
                            Anticholinergic</h4>
                        <p class="text-xs mt-1"><strong>Sympathomimetic (Cocaine/Meth):</strong> Diaphoretic,
                            tachycardia, HTN, mydriasis. Treat: Benzodiazepines.<br>
                            <strong>Anticholinergic (TCAs/Diphenhydramine):</strong> "Dry as a bone, red as a beet". Dry
                            skin, decreased bowel sounds. Treat: Physostigmine (carefully!).
                        </p>
                    </div>
                </div>

                <div class="overflow-x-auto border rounded-lg shadow-sm">
                    <table class="min-w-full text-sm">
                        <thead class="bg-purple-900 text-white">
                            <tr>
                                <th class="py-2 px-3 text-left">Toxin</th>
                                <th class="py-2 px-3 text-left">Specific Antidote / Treatment</th>
                                <th class="py-2 px-3 text-left">Notes</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y">
                            <tr>
                                <td class="py-2 px-3 font-bold bg-purple-50">Tricyclic Antidepressants (TCA)</td>
                                <td class="py-2 px-3">Sodium Bicarbonate</td>
                                <td class="py-2 px-3">Given for QRS widening > 100ms or ventricular arrhythmias to
                                    overcome Na channel blockade.</td>
                            </tr>
                            <tr>
                                <td class="py-2 px-3 font-bold bg-purple-50">Beta-Blockers / CCBs</td>
                                <td class="py-2 px-3">High-Dose Insulin Euglycemia, Glucagon, Calcium</td>
                                <td class="py-2 px-3">Refractory shock requires pacing and vasopressors. Lipid emulsion
                                    for lipid-soluble agents.</td>
                            </tr>
                            <tr>
                                <td class="py-2 px-3 font-bold bg-purple-50">Acetaminophen (APAP)</td>
                                <td class="py-2 px-3">N-Acetylcysteine (NAC)</td>
                                <td class="py-2 px-3">Plot level on Rumack-Matthew nomogram at 4 hours post-ingestion.
                                </td>
                            </tr>
                            <tr>
                                <td class="py-2 px-3 font-bold bg-purple-50">Local Anesthetic Systemic Toxicity (LAST)
                                </td>
                                <td class="py-2 px-3">20% Intravenous Lipid Emulsion (Intralipid)</td>
                                <td class="py-2 px-3">1.5 mL/kg bolus, then 0.25 mL/kg/min infusion. Common after
                                    epidural/blocks.</td>
                            </tr>
                        </tbody>
                    </table>
                </div>

                <div class="nav-buttons mt-4">
                    <button class="btn btn-secondary" data-on-click="prevSlide()"><i class="fas fa-arrow-left"></i>
                        Previous</button>
                    <button class="btn" data-on-click="nextSlide()">Next <i class="fas fa-arrow-right"></i></button>
                </div>
            </div>
        </div>
    </div>


    <!-- Slide 14: Mass Casualty/START -->
    <div class="slide" id="slide14">
        <div class="container">
            <div class="header" style="background: linear-gradient(135deg, #be185d, #9d174d);">
                <h1><i class="fas fa-ambulance"></i> Mass Casualty & Disaster</h1>
                <p>START Adult Triage Algorithm</p>
            </div>
            <div class="content">
                <h2 class="section-title">Simple Triage and Rapid Treatment (START)</h2>

                <div class="bg-gray-100 p-4 rounded-lg shadow-inner mb-6 relative">
                    <div class="text-center font-bold text-lg mb-2">Can the patient walk?</div>
                    <div class="grid grid-cols-2 gap-4">
                        <div class="border-r border-gray-300 pr-4">
                            <div
                                class="bg-green-100 text-green-800 p-2 font-bold text-center rounded border border-green-500">
                                YES -> MINOR (Green)</div>
                            <p class="text-xs text-center mt-1">Direct to secondary staging area.</p>
                        </div>
                        <div class="pl-4">
                            <div class="bg-gray-200 text-gray-800 p-2 font-bold text-center rounded">NO -> Assess
                                Respiration</div>
                        </div>
                    </div>
                </div>

                <div class="grid grid-cols-3 gap-2">
                    <div class="bg-white border rounded p-2 text-center text-sm shadow">
                        <h4 class="font-bold border-b pb-1 mb-1">Respirations (RPM)</h4>
                        <ul class="text-xs text-left list-disc pl-4 space-y-1">
                            <li><strong>None:</strong> Open airway. Still none? -> <span
                                    class="bg-black text-white px-1">EXPECTANT</span></li>
                            <li><strong>> 30/min:</strong> -> <span class="bg-red-500 text-white px-1">IMMEDIATE</span>
                            </li>
                            <li><strong>
                                    &lt; 30/min:</strong> Check circulation.</li>
                        </ul>
                    </div>
                    <div class="bg-white border rounded p-2 text-center text-sm shadow">
                        <h4 class="font-bold border-b pb-1 mb-1">Perfusion (RPM)</h4>
                        <ul class="text-xs text-left list-disc pl-4 space-y-1">
                            <li><strong>Cap refill > 2s OR No radial:</strong> Stop bleeding! -> <span
                                    class="bg-red-500 text-white px-1">IMMEDIATE</span></li>
                            <li><strong>Cap refill &lt; 2s OR Radial present:</strong> Check mental status.</li>
                        </ul>
                    </div>
                    <div class="bg-white border rounded p-2 text-center text-sm shadow">
                        <h4 class="font-bold border-b pb-1 mb-1">Mental Status (RPM)</h4>
                        <ul class="text-xs text-left list-disc pl-4 space-y-1">
                            <li><strong>Cannot follow simple commands:</strong> -> <span
                                    class="bg-red-500 text-white px-1">IMMEDIATE</span></li>
                            <li><strong>Can follow commands:</strong> -> <span
                                    class="bg-yellow-400 text-black px-1 font-bold">DELAYED</span></li>
                        </ul>
                    </div>
                </div>

                <div class="mt-4 text-center bg-gray-50 p-2 text-sm rounded border-dashed border-2 border-gray-300">
                    <strong>Rule of 30-2-Can Do:</strong> RR > <strong>30</strong>, Cap Refill > <strong>2</strong>,
                    <strong>Can Do</strong> (Follows commands). If ANY are abnormal -> IMMEDIATE (Red).
                </div>

                <div class="nav-buttons mt-4">
                    <button class="btn btn-secondary" data-on-click="prevSlide()"><i class="fas fa-arrow-left"></i>
                        Previous</button>
                    <button class="btn" data-on-click="nextSlide()">Next <i class="fas fa-arrow-right"></i></button>
                </div>
            </div>
        </div>
    </div>


    <!-- Slide 15: Team Dynamics -->
    <div class="slide" id="slide15">
        <div class="container">
            <div class="header" style="background: linear-gradient(135deg, #0f766e, #0f172a);">
                <h1><i class="fas fa-users"></i> Team Dynamics in Resuscitation</h1>
                <p>Crisis Resource Management (CRM)</p>
            </div>
            <div class="content">
                <h2 class="section-title">High-Performance Team Roles</h2>

                <div class="grid grid-cols-2 lg:grid-cols-3 gap-4 mb-6">
                    <div class="bg-indigo-50 border-t-4 border-indigo-600 rounded p-3 shadow-sm">
                        <h4 class="font-bold text-indigo-900"><i class="fas fa-user-md"></i> Team Leader</h4>
                        <p class="text-xs mt-1 text-gray-700">Stands at the foot of bed. Oversees the entire
                            resuscitation. Avoids doing physical tasks to maintain situational awareness. Gives clear,
                            closed-loop communications.</p>
                    </div>
                    <div class="bg-blue-50 border-t-4 border-blue-600 rounded p-3 shadow-sm">
                        <h4 class="font-bold text-blue-900"><i class="fas fa-lungs"></i> Airway</h4>
                        <p class="text-xs mt-1 text-gray-700">Positioned at the head. Manages BVM, intubation,
                            oxygenation, and capnography monitoring.</p>
                    </div>
                    <div class="bg-red-50 border-t-4 border-red-600 rounded p-3 shadow-sm">
                        <h4 class="font-bold text-red-900"><i class="fas fa-heartbeat"></i> Compressor</h4>
                        <p class="text-xs mt-1 text-gray-700">Performs high-quality CPR (100-120/min). Rotates every 2
                            minutes or when fatigued to maintain depth and rate.</p>
                    </div>
                    <div class="bg-yellow-50 border-t-4 border-yellow-600 rounded p-3 shadow-sm">
                        <h4 class="font-bold text-yellow-900"><i class="fas fa-bolt"></i> Monitor / Defib</h4>
                        <p class="text-xs mt-1 text-gray-700">Operates the defibrillator. Charges immediately when
                            rhythm check approaches. Clears patient before discharging shock.</p>
                    </div>
                    <div class="bg-purple-50 border-t-4 border-purple-600 rounded p-3 shadow-sm">
                        <h4 class="font-bold text-purple-900"><i class="fas fa-syringe"></i> IV / Meds</h4>
                        <p class="text-xs mt-1 text-gray-700">Establishes IV/IO access safely. Prepares and administers
                            medications exactly as requested. Re-announces when given (closed-loop).</p>
                    </div>
                    <div class="bg-green-50 border-t-4 border-green-600 rounded p-3 shadow-sm">
                        <h4 class="font-bold text-green-900"><i class="fas fa-clipboard-list"></i> Recorder/Timer</h4>
                        <p class="text-xs mt-1 text-gray-700">Logs interventions, times CPR cycles, announces upcoming
                            rhythm checks (e.g., "30 seconds to next rhythm check!"), records medications given.</p>
                    </div>
                </div>

                <div class="bg-gray-100 p-3 text-center text-sm border-l-4 border-gray-600 font-medium">
                    "Closed-Loop Communication": Leader: "Give 1mg Epi IV." -> Meds: "Preparing 1mg Epi." -> Meds: "1mg
                    Epi IV given and flushed."
                </div>

                <div class="nav-buttons mt-4">
                    <button class="btn btn-secondary" data-on-click="prevSlide()"><i class="fas fa-arrow-left"></i>
                        Previous</button>
                    <button class="btn" data-on-click="nextSlide()">Next <i class="fas fa-arrow-right"></i></button>
                </div>
            </div>
        </div>
    </div>


    <!-- Slide 16: Case Study 1 -->
    <div class="slide" id="slide16">
        <div class="container">
            <div class="header">
                <h1><i class="fas fa-laptop-medical"></i> Case Study 1</h1>
                <p>Interactive Clinical Scenario: Out-Of-Hospital Cardiac Arrest</p>
            </div>
            <div class="content">
                <div
                    class="grid grid-cols-1 md:grid-cols-2 gap-6 bg-white p-6 rounded-lg shadow-md border-t-4 border-blue-600">
                    <div>
                        <h2 class="text-xl font-bold text-gray-800 mb-4 border-b pb-2">Patient Presentation</h2>
                        <p class="mb-4 text-justify text-sm">
                            A 68-year-old male with a history of anterior MI collapses at the airport. Bystanders
                            initiate CPR, and EMS arrives 6 minutes later. Initial rhythm shows coarse Ventricular
                            Fibrillation (VF). He is shocked once by an AED prior to EMS arrival, without ROSC. Now in
                            the ED, EMS hands off the patient still intubated and receiving CPR.
                        </p>

                        <div class="bg-blue-50 p-4 rounded-lg">
                            <h3 class="font-bold text-blue-800 mb-2">Current Vitals:</h3>
                            <ul class="list-disc pl-5 space-y-1 text-sm">
                                <li>Pulse: Pulseless</li>
                                <li>BP: Unobtainable</li>
                                <li>Capnography (PETCO2): 18 mmHg</li>
                                <li>Rhythm Check: VF continues.</li>
                            </ul>
                        </div>
                    </div>
                    <div class="flex flex-col justify-center">
                        <div class="bg-gray-100 p-5 rounded-lg">
                            <h3 class="font-bold text-gray-800 mb-3 text-center">Immediate Action Plan</h3>
                            <ul class="text-sm space-y-3">
                                <li class="flex items-center"><i class="fas fa-bolt text-yellow-500 mr-2"></i>
                                    <strong>Shock Immediately:</strong> Provide a second unsynchronized biphasic shock
                                    (120-200J) and instantly resume CPR for 2 minutes.
                                </li>
                                <li class="flex items-center"><i class="fas fa-syringe text-purple-500 mr-2"></i>
                                    <strong>Medication:</strong> Give Epinephrine 1mg IV/IO. If VF persists after the
                                    next cycle and shock, administer Amiodarone 300mg IV/IO push.
                                </li>
                                <li class="flex items-center"><i class="fas fa-lungs text-blue-500 mr-2"></i>
                                    <strong>Monitoring:</strong> Track PETCO2. A sudden spike to >35-40 mmHg is a strong
                                    indicator of ROSC.
                                </li>
                            </ul>
                        </div>
                    </div>
                </div>
                <div class="nav-buttons mt-6">
                    <button class="btn btn-secondary" data-on-click="prevSlide()"><i class="fas fa-arrow-left"></i>
                        Previous</button>
                    <button class="btn" data-on-click="nextSlide()">Next <i class="fas fa-arrow-right"></i></button>
                </div>
            </div>
        </div>
    </div>


    <!-- Slide 17: Case Study 2 -->
    <div class="slide" id="slide17">
        <div class="container">
            <div class="header">
                <h1><i class="fas fa-laptop-medical"></i> Case Study 2</h1>
                <p>Interactive Clinical Scenario: Massive Hemorrhage</p>
            </div>
            <div class="content">
                <div
                    class="grid grid-cols-1 md:grid-cols-2 gap-6 bg-white p-6 rounded-lg shadow-md border-t-4 border-red-600">
                    <div>
                        <h2 class="text-xl font-bold text-gray-800 mb-4 border-b pb-2">Patient Presentation</h2>
                        <p class="mb-4 text-justify text-sm">
                            A 24-year-old male is brought in by EMS after a high-speed MVC. He has a mangled right lower
                            extremity with a makeshift tourniquet applied. The patient is pale, diaphoretic, and
                            confused. The pelvis is unstable to gentle palpation.
                        </p>

                        <div class="bg-red-50 p-4 rounded-lg">
                            <h3 class="font-bold text-red-800 mb-2">Initial Vitals (Primary Survey):</h3>
                            <ul class="list-disc pl-5 space-y-1 text-sm">
                                <li>HR: 145 bpm (thready)</li>
                                <li>BP: 72/40 mmHg</li>
                                <li>RR: 28/min</li>
                                <li>SpO2: 92% on Room Air</li>
                                <li>GCS: 12 (E3, V4, M5)</li>
                            </ul>
                        </div>
                    </div>
                    <div class="flex flex-col justify-center">
                        <div class="bg-gray-100 p-5 rounded-lg">
                            <h3 class="font-bold text-gray-800 mb-3 text-center">Hemostatic Resuscitation Plan</h3>
                            <ul class="text-sm space-y-3">
                                <li class="flex items-center"><i
                                        class="fas fa-compress-arrows-alt text-red-500 mr-2"></i> <strong>Pelvic
                                        Binder:</strong> Apply immediately at the level of the greater trochanters (not
                                    iliac crests) to reduce pelvic volume.</li>
                                <li class="flex items-center"><i class="fas fa-tint text-blue-500 mr-2"></i>
                                    <strong>Activate MTP:</strong> 2 large-bore IVs. Initiate 1:1:1 transfusion (PRBCs,
                                    FFP, Platelets) immediately. Avoid large-volume crystalloid to prevent dilutional
                                    coagulopathy.
                                </li>
                                <li class="flex items-center"><i class="fas fa-capsules text-purple-500 mr-2"></i>
                                    <strong>Tranexamic Acid:</strong> Administer 1g IV over 10 minutes NOW, as injury is
                                    less than 3 hours old.
                                </li>
                            </ul>
                        </div>
                    </div>
                </div>
                <div class="nav-buttons mt-6">
                    <button class="btn btn-secondary" data-on-click="prevSlide()"><i class="fas fa-arrow-left"></i>
                        Previous</button>
                    <button class="btn" data-on-click="nextSlide()">Next <i class="fas fa-arrow-right"></i></button>
                </div>
            </div>
        </div>
    </div>


    <!-- Slide 18: Summary -->
    <div class="slide" id="slide18">
        <div class="container">
            <div class="header" style="background: linear-gradient(135deg, #0284c7, #0369a1);">
                <h1><i class="fas fa-chart-line"></i> Course Summary</h1>
                <p>Key Resuscitation Principles</p>
            </div>
            <div class="content">
                <h2 class="section-title">Critical Takeaways</h2>

                <div class="grid grid-cols-2 md:grid-cols-4 gap-4 text-center">
                    <div class="bg-blue-50 p-4 border rounded border-blue-200 shadow-sm flex flex-col items-center">
                        <i class="fas fa-heartbeat text-3xl text-blue-600 mb-2"></i>
                        <h4 class="font-bold mb-1">HQ-CPR is King</h4>
                        <p class="text-xs">Continuous chest compressions > medications. Maximize coronary perfusion
                            pressure.</p>
                    </div>
                    <div class="bg-red-50 p-4 border rounded border-red-200 shadow-sm flex flex-col items-center">
                        <i class="fas fa-tint text-3xl text-red-600 mb-2"></i>
                        <h4 class="font-bold mb-1">Balanced Blood</h4>
                        <p class="text-xs">Trauma survival dictates 1:1:1 MTP and fast TXA rather than normal saline
                            flooding.</p>
                    </div>
                    <div class="bg-green-50 p-4 border rounded border-green-200 shadow-sm flex flex-col items-center">
                        <i class="fas fa-stopwatch text-3xl text-green-600 mb-2"></i>
                        <h4 class="font-bold mb-1">Time Bundles</h4>
                        <p class="text-xs">Hour-1 Sepsis: lactate, cultures if no delay, antibiotics, balanced
                            crystalloid, and dynamic reassessment.</p>
                    </div>
                    <div class="bg-yellow-50 p-4 border rounded border-yellow-200 shadow-sm flex flex-col items-center">
                        <i class="fas fa-users text-3xl text-yellow-600 mb-2"></i>
                        <h4 class="font-bold mb-1">Team Dynamics</h4>
                        <p class="text-xs">Closed-loop communication. Designated roles. A flat hierarchy prevents
                            medical errors.</p>
                    </div>
                </div>

                <div class="mt-8 text-center">
                    <p class="text-lg font-bold text-gray-800 mb-4">You have completed the core didactic material.</p>
                    <button class="btn btn-primary btn-lg" data-on-click="nextSlide()"><i
                            class="fas fa-graduation-cap"></i>
                        Start the Final Assessment</button>
                </div>
            </div>
        </div>
    </div>



    <!-- Quiz Section -->
    <div class="slide" id="slide19">
        <div class="container">
            <div class="header" style="background: linear-gradient(135deg, #0284c7, #0369a1);">
                <h1><i class="fas fa-question-circle"></i> Question 1</h1>
                <p>Knowledge Assessment</p>
            </div>
            <div class="content">
                <h3 class="text-xl font-bold mb-6" id="q1_text">Which intervention is critical in the first hour of
                    Severe
                    Sepsis management according to the SSC?</h3>
                <div class="space-y-3" id="q1_options"></div>
                <div id="q1_explanation"
                    class="hidden mt-6 p-4 bg-blue-50 rounded-lg text-sm border-l-4 border-blue-500">
                </div>
                <div class="mt-8 flex justify-end">
                    <button id="q1_next" class="btn hidden">Next</button>
                </div>
            </div>
        </div>
    </div>
    <div class="slide" id="slide20">
        <div class="container">
            <div class="header" style="background: linear-gradient(135deg, #0284c7, #0369a1);">
                <h1><i class="fas fa-question-circle"></i> Question 2</h1>
                <p>Knowledge Assessment</p>
            </div>
            <div class="content">
                <h3 class="text-xl font-bold mb-6" id="q2_text">In a Massive Transfusion Protocol for hemorrhagic shock,
                    what is the best ratio of blood products designed to prevent coagulopathy?</h3>
                <div class="space-y-3" id="q2_options"></div>
                <div id="q2_explanation"
                    class="hidden mt-6 p-4 bg-blue-50 rounded-lg text-sm border-l-4 border-blue-500">
                </div>
                <div class="mt-8 flex justify-end">
                    <button id="q2_next" class="btn hidden">Next</button>
                </div>
            </div>
        </div>
    </div>
    <div class="slide" id="slide21">
        <div class="container">
            <div class="header" style="background: linear-gradient(135deg, #0284c7, #0369a1);">
                <h1><i class="fas fa-question-circle"></i> Question 3</h1>
                <p>Knowledge Assessment</p>
            </div>
            <div class="content">
                <h3 class="text-xl font-bold mb-6" id="q3_text">For a patient in Cardiac Arrest with Ventricular
                    Fibrillation (VF), what is the first-line medication administered after the second shock?</h3>
                <div class="space-y-3" id="q3_options"></div>
                <div id="q3_explanation"
                    class="hidden mt-6 p-4 bg-blue-50 rounded-lg text-sm border-l-4 border-blue-500">
                </div>
                <div class="mt-8 flex justify-end">
                    <button id="q3_next" class="btn hidden">Next</button>
                </div>
            </div>
        </div>
    </div>
    <div class="slide" id="slide22">
        <div class="container">
            <div class="header" style="background: linear-gradient(135deg, #0284c7, #0369a1);">
                <h1><i class="fas fa-question-circle"></i> Question 4</h1>
                <p>Knowledge Assessment</p>
            </div>
            <div class="content">
                <h3 class="text-xl font-bold mb-6" id="q4_text">Which finding on the ECG necessitates the immediate
                    administration of IV Calcium Gluconate?</h3>
                <div class="space-y-3" id="q4_options"></div>
                <div id="q4_explanation"
                    class="hidden mt-6 p-4 bg-blue-50 rounded-lg text-sm border-l-4 border-blue-500">
                </div>
                <div class="mt-8 flex justify-end">
                    <button id="q4_next" class="btn hidden">Next</button>
                </div>
            </div>
        </div>
    </div>
    <div class="slide" id="slide23">
        <div class="container">
            <div class="header" style="background: linear-gradient(135deg, #0284c7, #0369a1);">
                <h1><i class="fas fa-question-circle"></i> Question 5</h1>
                <p>Knowledge Assessment</p>
            </div>
            <div class="content">
                <h3 class="text-xl font-bold mb-6" id="q5_text">During a Mass Casualty Incident (START Triage), a
                    patient is
                    found breathing at 35 breaths/min. What is the immediate action?</h3>
                <div class="space-y-3" id="q5_options"></div>
                <div id="q5_explanation"
                    class="hidden mt-6 p-4 bg-blue-50 rounded-lg text-sm border-l-4 border-blue-500">
                </div>
                <div class="mt-8 flex justify-end">
                    <button id="q5_next" class="btn hidden">Next</button>
                </div>
            </div>
        </div>
    </div>
    <div class="slide" id="slide24">
        <div class="container">
            <div class="header" style="background: linear-gradient(135deg, #0284c7, #0369a1);">
                <h1><i class="fas fa-trophy icon-bounce" style="margin-right: 12px; color: #f59e0b;"></i>Results</h1>
                <p>Quiz Summary 🎯</p>
            </div>
            <div class="content text-center">
                <h2 class="section-title">Your Score</h2>
                <!-- Animated Score Circle -->
                <div style="position: relative; width: 150px; height: 150px; margin: 0 auto 20px;">
                    <svg class="progress-ring" viewBox="0 0 100 100"
                        style="width: 100%; height: 100%; transform: rotate(-90deg);">
                        <circle class="bg" cx="50" cy="50" r="45" style="fill: none; stroke: #e5e7eb; stroke-width: 8;">
                        </circle>
                        <circle id="score-circle" cx="50" cy="50" r="45"
                            style="fill: none; stroke: var(--primary); stroke-width: 8; stroke-linecap: round; stroke-dasharray: 283; stroke-dashoffset: 283; transition: stroke-dashoffset 1.5s ease;">
                        </circle>
                    </svg>
                    <div style="position: absolute; top: 50%; left: 50%; transform: translate(-50%, -50%);">
                        <div class="text-4xl font-bold" style="color: var(--primary);" id="final-score">0%</div>
                    </div>
                </div>
                <div class="text-lg mb-6" id="result-message" style="font-size: 1.25rem;">Complete the quiz to see your
                    results.</div>
                <div
                    style="display: grid; grid-template-columns: 1fr 1fr; gap: 16px; max-width: 300px; margin: 0 auto 24px;">
                    <div class="gradient-card"
                        style="background: linear-gradient(135deg, #10b981 0%, #34d399 100%); padding: 16px; color: white;">
                        <i class="fas fa-check fa-2x" style="margin-bottom: 8px;"></i>
                        <div class="font-bold">Correct</div>
                        <div style="font-size: 2rem;" id="correct-count">0</div>
                    </div>
                    <div class="gradient-card"
                        style="background: linear-gradient(135deg, #ef4444 0%, #f87171 100%); padding: 16px; color: white;">
                        <i class="fas fa-times fa-2x" style="margin-bottom: 8px;"></i>
                        <div class="font-bold">Incorrect</div>
                        <div style="font-size: 2rem;" id="incorrect-count">0</div>
                    </div>
                </div>
                <button class="btn btn-secondary mr-4" data-on-click="restartQuiz()"><i
                        class="fas fa-rotate-left mr-2"></i>
                    Retry Quiz</button>
                <button id="finish-btn" class="btn js-complete-btn hidden" data-on-click="handleCourseCompletion()"><i
                        class="fas fa-check-circle mr-2"></i> Complete Course</button>
            </div>
        </div>
    </div>

    <!-- Confetti Container -->
    <div id="confetti-container" class="confetti-container"></div>
    <?php renderLegacyCourseShellEnd(); ?>

    <script nonce="<?php echo $cspNonce; ?>">let currentSlide = 1;
        let totalSlides = 24;

        function showSlide(n) {
            if (window.EDU_SHELL_COURSE && typeof window.__EDU_SHELL_SHOW_SLIDE === 'function') {
                window.__EDU_SHELL_SHOW_SLIDE(n);
                return;
            }
            const currentObj = document.getElementById(`slide${currentSlide}`);
            if (currentObj) currentObj.classList.remove('active');

            currentSlide = n;

            const nextObj = document.getElementById(`slide${currentSlide}`);
            if (nextObj) nextObj.classList.add('active');

            // Progress Bar Update
            const progressFill = document.querySelector('.progress-fill');
            if (progressFill) {
                progressFill.style.width = `${(currentSlide / totalSlides) * 100}%`;
            }

            window.scrollTo(0, 0);

            // Trigger Quiz logic if approaching slides 19 to 23
            if (currentSlide >= 19 && currentSlide <= 23) {
                loadQuestion(currentSlide - 19);
            } else if (currentSlide === 24) {
                showResults();
            }
        }

        function nextSlide() {
            if (window.EDU_SHELL_COURSE && typeof window.__EDU_SHELL_NEXT_SLIDE === 'function') {
                window.__EDU_SHELL_NEXT_SLIDE();
                return;
            }
            if (currentSlide < totalSlides) {
                showSlide(currentSlide + 1);
            }
        }

        function prevSlide() {
            if (window.EDU_SHELL_COURSE && typeof window.__EDU_SHELL_PREV_SLIDE === 'function') {
                window.__EDU_SHELL_PREV_SLIDE();
                return;
            }
            if (currentSlide > 1) {
                showSlide(currentSlide - 1);
            }
        }

        // Keyboard Navigation
        document.addEventListener('keydown', (e) => {
            if (window.EDU_SHELL_COURSE) {
                return;
            }
            if (e.key === 'ArrowRight') nextSlide();
            if (e.key === 'ArrowLeft') prevSlide();
        });

        // ---- NEW QUIZ LOGIC ----

        let score = 0;
        const passingScore = 4;

        const questions = [
            { question: "Which intervention is critical in the first hour of sepsis or septic shock management according to the SSC?", options: ["Administer broad-spectrum antibiotics and measure lactate", "Delay fluid resuscitation until central access is obtained", "Immediate intubation for airway protection", "Start a low-dose Dopamine infusion"], correct: 0, explanation: "The Hour-1 priorities emphasize rapid lactate measurement, cultures if this does not delay therapy, prompt broad-spectrum antibiotics, and fluid resuscitation for hypotension or marked hypoperfusion." },
            { question: "In a Massive Transfusion Protocol for hemorrhagic shock, what is the best ratio of blood products designed to prevent coagulopathy?", options: ["3 PRBC : 1 FFP : 0 Platelets", "1 PRBC : 1 FFP : 1 Platelets", "Large volume crystalloids and 1 PRBC", "Whole blood only, given 2 hours post-injury"], correct: 1, explanation: "A 1:1:1 ratio is recommended in damage control resuscitation to prevent early trauma-induced coagulopathy." },
            { question: "For a patient in Cardiac Arrest with Ventricular Fibrillation (VF), what is the first-line medication administered after the second shock?", options: ["Amiodarone 300mg IV", "Atropine 1mg IV", "Epinephrine 1mg IV", "Lidocaine 100mg IV"], correct: 2, explanation: "Epinephrine 1mg is given after the 2nd shock during CPR. Antiarrhythmics (Amiodarone/Lidocaine) are considered after the 3rd shock." },
            { question: "Which finding on the ECG necessitates the immediate administration of IV Calcium Gluconate?", options: ["Flattened T-waves and U-waves (Hypokalemia)", "Peaked T-waves and widened QRS (Severe Hyperkalemia)", "Prolonged QT interval", "J-waves (Osborn waves)"], correct: 1, explanation: "Severe hyperkalemia with ECG changes requires immediate membrane stabilization with IV Calcium." },
            { question: "During a Mass Casualty Incident (START Triage), a patient is found breathing at 35 breaths/min. What is the immediate action?", options: ["Tag IMMEDIATE (Red) and move to next patient", "Tag DELAYED (Yellow) because they are breathing", "Check capillary refill time before deciding", "Provide aggressive BVM ventilation for 2 minutes"], correct: 0, explanation: "Under the 30-2-Can Do rule, respiratory rate > 30 instantly categorizes the patient as IMMEDIATE (Red)." }
        ];

        function startQuiz() {
            score = 0;
            showSlide(19);
            loadQuestion(0);
        }

        function loadQuestion(index) {
            const q = questions[index];
            const qText = document.getElementById(`q${index + 1}_text`);
            const qOptions = document.getElementById(`q${index + 1}_options`);
            const qExplanation = document.getElementById(`q${index + 1}_explanation`);
            const qNext = document.getElementById(`q${index + 1}_next`);

            if (qText) qText.innerText = q.question;

            if (qExplanation) {
                qExplanation.classList.add('hidden');
                qExplanation.innerHTML = '';
            }

            if (qNext) {
                qNext.classList.add('hidden');
                qNext.setAttribute('data-on-click', 'nextSlide()');
            }

            if (qOptions) {
                qOptions.innerHTML = '';
                q.options.forEach((opt, i) => {
                    const btn = document.createElement('div');
                    btn.className = 'quiz-option';
                    btn.innerHTML = `<span class="option-letter">${String.fromCharCode(65 + i)}</span> <span>${opt}</span>`;
                    btn.onclick = () => selectAnswer(index, i);
                    qOptions.appendChild(btn);
                });
            }
        }

        function selectAnswer(qIndex, optIndex) {
            const q = questions[qIndex];
            const qOptions = document.getElementById(`q${qIndex + 1}_options`);
            const qExplanation = document.getElementById(`q${qIndex + 1}_explanation`);
            const qNext = document.getElementById(`q${qIndex + 1}_next`);

            if (!qOptions) return;
            const options = qOptions.children;
            const isCorrect = optIndex === q.correct;

            for (let i = 0; i < options.length; i++) {
                options[i].onclick = null; // Disable further clicks
                options[i].classList.add('disabled');

                if (i === q.correct) {
                    options[i].classList.add('correct');
                    options[i].classList.add('selected');
                } else if (i === optIndex && !isCorrect) {
                    options[i].classList.add('incorrect');
                    options[i].classList.add('selected');
                    options[i].classList.add('shake');
                }
            }

            if (isCorrect) {
                score++;
                triggerConfetti();
            }

            if (qExplanation) {
                const icon = isCorrect ? '✅' : '❌';
                const bgColor = isCorrect ? 'linear-gradient(135deg, #d1fae5, #ecfdf5)' : 'linear-gradient(135deg, #fee2e2, #fef2f2)';
                const borderColor = isCorrect ? '#10b981' : '#ef4444';

                qExplanation.innerHTML = `<div style="display: flex; align-items: center; gap: 12px; margin-bottom: 8px;"><span style="font-size: 1.5rem;">${icon}</span><strong style="font-size: 1.1rem;">${isCorrect ? 'Correct!' : 'Incorrect'}</strong></div><p>${q.explanation}</p>`;
                qExplanation.style.background = bgColor;
                qExplanation.style.borderLeftColor = borderColor;
                qExplanation.classList.remove('hidden');
                qExplanation.style.display = 'block';
            }

            if (qNext) {
                qNext.classList.remove('hidden');
                if (qIndex === 4) {
                    qNext.innerHTML = 'View Results <i class="fas fa-trophy ml-2"></i>';
                    qNext.onclick = showResults;
                } else {
                    qNext.innerHTML = 'Next Question <i class="fas fa-arrow-right ml-2"></i>';
                    qNext.onclick = () => {
                        nextSlide();
                        loadQuestion(qIndex + 1);
                    };
                }
            }
        }

        // Confetti Animation Function
        function triggerConfetti() {
            const container = document.getElementById('confetti-container');
            if (!container) return;

            const colors = ['#10b981', '#3b82f6', '#8b5cf6', '#f59e0b', '#ef4444', '#ec4899'];

            for (let i = 0; i < 50; i++) {
                const confetti = document.createElement('div');
                confetti.className = 'confetti';
                confetti.style.left = Math.random() * 100 + '%';
                confetti.style.background = colors[Math.floor(Math.random() * colors.length)];
                confetti.style.animationDelay = Math.random() * 0.5 + 's';
                confetti.style.animationDuration = (Math.random() * 1 + 2) + 's';

                container.appendChild(confetti);

                setTimeout(() => {
                    confetti.remove();
                }, 3500);
            }
        }

        function showResults() {
            const finalScorePercent = Math.round((score / 5) * 100);
            const scoreDisplay = document.getElementById('final-score');
            const correctDisplay = document.getElementById('correct-count');
            const incorrectDisplay = document.getElementById('incorrect-count');
            const msgDisplay = document.getElementById('result-message');
            const finishBtn = document.getElementById('finish-btn');
            const scoreCircle = document.getElementById('score-circle');

            showSlide(24);

            // Animate the score circle
            if (scoreCircle) {
                const circumference = 283; // 2 * π * 45
                const offset = circumference - (circumference * finalScorePercent / 100);

                setTimeout(() => {
                    scoreCircle.style.strokeDashoffset = offset;
                    // Change color based on score
                    if (score >= passingScore) {
                        scoreCircle.style.stroke = '#10b981';
                    } else {
                        scoreCircle.style.stroke = '#ef4444';
                    }
                }, 300);
            }

            // Animate score count up
            if (scoreDisplay) {
                let current = 0;
                const increment = finalScorePercent / 30; // 30 steps
                const timer = setInterval(() => {
                    current += increment;
                    if (current >= finalScorePercent) {
                        current = finalScorePercent;
                        clearInterval(timer);
                    }
                    scoreDisplay.innerText = `${Math.round(current)}%`;
                }, 30);
            }

            if (correctDisplay) correctDisplay.innerText = score;
            if (incorrectDisplay) incorrectDisplay.innerText = 5 - score;

            if (msgDisplay) {
                if (score >= passingScore) {
                    msgDisplay.innerHTML = '🎉 <strong>Mastery Achieved!</strong> You can now complete the course.';
                    msgDisplay.style.color = '#10b981';

                    // Trigger celebration confetti
                    setTimeout(() => {
                        triggerConfetti();
                        setTimeout(triggerConfetti, 500);
                    }, 800);

                    if (finishBtn) {
                        finishBtn.classList.remove('hidden');
                        finishBtn.style.display = 'inline-flex';
                    }
                } else {
                    msgDisplay.innerHTML = '📚 Below passing score (80%). <strong>Review and try again!</strong>';
                    msgDisplay.style.color = '#ef4444';

                    if (finishBtn) {
                        finishBtn.classList.add('hidden');
                    }
                }
            }
        }

        function restartQuiz() {
            startQuiz();
        }

        function handleCourseCompletion() {
            const courseId = <?php echo (int) ($course_id ?? 0); ?>;
            const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') ||
                '<?php echo htmlspecialchars($_SESSION['csrf_token'] ?? '', ENT_QUOTES); ?>';

            if (!courseId) {
                alert('Course ID not found. Please refresh the page and try again.');
                return;
            }

            if (!csrfToken) {
                alert('Security token not found. Please refresh the page and try again.');
                return;
            }

            if (typeof window.markCourseAsCompleted === 'function') {
                window.markCourseAsCompleted(courseId, csrfToken);
            } else {
                alert('Completion function not found. Please contact support.');
            }
        }
    </script>

<!-- EDU_EVIDENCE_FOOTER: auto-updated clinical source trail -->
<section class="edu-evidence-footer" aria-label="Key evidence sources" style="max-width:56rem;margin:2rem auto;padding:1.25rem 1.5rem;border:1px solid #e5e7eb;border-radius:0.75rem;background:#f8fafc;">
  <h2 style="font-size:1.1rem;font-weight:700;color:#0f172a;margin:0 0 0.5rem 0;"><i class="fas fa-book-medical" aria-hidden="true"></i> Key Evidence Sources</h2>
  <p style="font-size:0.85rem;color:#475569;margin:0 0 0.75rem 0;">Primary guidelines and landmark sources for this module. Confirm local protocols and the newest society updates before practice change.</p>
  <ul style="margin:0;padding-left:1.1rem;font-size:0.9rem;color:#1e293b;">
    <li style="margin:0.35rem 0;"><a href="https://cpr.heart.org/en/resuscitation-science/cpr-and-ecc-guidelines" target="_blank" rel="noopener noreferrer" style="color:#1d4ed8;text-decoration:underline;">2025 AHA Guidelines for CPR and ECC</a></li>
    <li style="margin:0.35rem 0;"><a href="https://pubmed.ncbi.nlm.nih.gov/34605781/" target="_blank" rel="noopener noreferrer" style="color:#1d4ed8;text-decoration:underline;">Surviving Sepsis Campaign 2021 (when arrest/shock is septic)</a></li>
    <li style="margin:0.35rem 0;"><a href="https://www.facs.org/quality-programs/trauma/education/advanced-trauma-life-support/" target="_blank" rel="noopener noreferrer" style="color:#1d4ed8;text-decoration:underline;">ATLS primary survey and hemorrhage control priorities</a></li>
  </ul>
  <p style="font-size:0.75rem;color:#64748b;margin:0.75rem 0 0 0;">Evidence trail last reviewed: 2026-07 (portfolio quality pass). Educational content — not a substitute for clinical judgment.</p>
</section>

</body>

</html>
