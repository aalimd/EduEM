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
$courseTitle = 'Emergency Pain Management';
$courseSubtitle = 'Evidence-Based Strategies for Acute Pain Control';
$courseId = (int) ($course_id ?? 0);
$authorName = 'AAliMD';
$courseYear = '2026';
$totalSlides = 27;
$estimatedMinutes = 24;
$backToCoursesUrl = rtrim(getBasePath(), '/') . '/student/courses.php';
$backLinkLabel = 'Back to Courses';
$bookmarkConfig = buildLegacyCourseBookmarkConfig($courseId, 'PainManagement');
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
        /* Base styles */
        html {
            scroll-behavior: smooth;
        }

        body {
            font-family: 'Inter', -apple-system, BlinkMacSystemFont, sans-serif;
            background: var(--slide-bg);
            color: var(--text-main);
            -webkit-font-smoothing: antialiased;
            -webkit-user-select: none;
            -moz-user-select: none;
            user-select: none;
            min-height: 100vh;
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
            background-color: var(--primary);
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
            background: var(--primary-dark);
            transform: scale(1.1);
            box-shadow: 0 4px 12px var(--primary-glow);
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
            --course-id:
                <?php echo (int) ($course_id ?? 0); ?>
            ;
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
            --course-id:
                <?php echo (int) ($course_id ?? 0); ?>
            ;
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

        .slide {
            min-height: 100vh;
            width: 100%;
            display: none;
            align-items: center;
            justify-content: center;
            padding: 2rem 1rem 6rem;
            animation: slideIn 0.5s ease-out;
        }

        .slide.active {
            display: flex;
        }

        @keyframes slideIn {
            from {
                opacity: 0;
                transform: translateY(20px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .container {
            max-width: 1100px;
            width: 100%;
            background: var(--card-bg);
            backdrop-filter: blur(20px);
            border-radius: 24px;
            box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.1);
            overflow: hidden;
            border: 1px solid var(--card-border);
        }

        .header {
            background: linear-gradient(135deg, var(--primary) 0%, var(--secondary) 50%, var(--accent) 100%);
            background-size: 200% 200%;
            animation: gradientShift 8s ease infinite;
            color: white;
            padding: 2.5rem 2rem;
            text-align: center;
        }

        @keyframes gradientShift {

            0%,
            100% {
                background-position: 0% 50%;
            }

            50% {
                background-position: 100% 50%;
            }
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
            color: var(--primary-dark);
            font-size: clamp(1.5rem, 4vw, 2rem);
            margin-bottom: 1.5rem;
            font-weight: 600;
            display: flex;
            align-items: center;
            gap: 0.75rem;
        }

        .section-title::before {
            content: '';
            width: 5px;
            height: 1.5em;
            background: linear-gradient(180deg, var(--primary), var(--secondary));
            border-radius: 3px;
        }

        .btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 0.5rem;
            padding: 0.85rem 1.75rem;
            font-size: 1rem;
            font-weight: 500;
            border-radius: 8px;
            border: none;
            cursor: pointer;
            transition: all 0.3s ease;
        }

        .btn-primary {
            background: linear-gradient(135deg, var(--primary), var(--primary-dark));
            color: white;
            box-shadow: 0 4px 15px var(--primary-glow);
        }

        .btn-primary:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 25px var(--primary-glow);
        }

        .btn-secondary {
            background: white;
            color: var(--gray-700);
            border: 2px solid var(--gray-200);
        }

        .btn-secondary:hover {
            background: var(--gray-50);
            border-color: var(--primary-light);
        }

        .progress-bar {
            height: 4px;
            background: var(--gray-200);
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            z-index: 1000;
        }

        .progress-fill {
            height: 100%;
            background: linear-gradient(90deg, var(--primary), var(--secondary), var(--accent));
            width: 0%;
            transition: width 0.4s ease;
        }

        .highlight-box {
            background: linear-gradient(135deg, #fef2f2 0%, #fff1f2 100%);
            border-left: 4px solid var(--primary);
            padding: 1rem 1.25rem;
            border-radius: 0 12px 12px 0;
            margin: 1rem 0;
        }

        .highlight-box.warning {
            background: linear-gradient(135deg, #fef3c7, #fffbeb);
            border-left-color: var(--warning);
        }

        .highlight-box.success {
            background: linear-gradient(135deg, #d1fae5, #ecfdf5);
            border-left-color: var(--success);
        }

        .card {
            background: var(--card-bg);
            border-radius: 12px;
            padding: 1.25rem;
            border: 1px solid var(--card-border);
            transition: all 0.3s ease;
            position: relative;
        }

        .card:hover {
            transform: translateY(-3px);
            box-shadow: 0 15px 30px -10px rgba(0, 0, 0, 0.1);
        }

        .icon-card {
            background: var(--card-bg);
            border-radius: 12px;
            padding: 1.25rem;
            text-align: center;
            border: 1px solid var(--card-border);
            cursor: pointer;
            transition: all 0.3s ease;
        }

        .icon-card:hover {
            transform: translateY(-4px);
            box-shadow: 0 15px 30px -10px var(--primary-glow);
            border-color: var(--primary);
        }

        .icon-card i {
            font-size: 3rem;
            margin-bottom: 1rem;
            color: var(--primary);
        }

        .grid-2 {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
            gap: 1.5rem;
        }

        .grid-3 {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 1rem;
        }

        .quiz-option {
            background: white;
            padding: 0.875rem 1rem;
            margin: 0.5rem 0;
            border-radius: 10px;
            cursor: pointer;
            transition: all 0.3s ease;
            border: 2px solid var(--gray-200);
            display: flex;
            align-items: center;
            gap: 0.75rem;
        }

        .quiz-option:hover:not(.disabled) {
            border-color: var(--primary);
            transform: translateX(4px);
        }

        .quiz-option.correct {
            background: #d1fae5;
            border-color: var(--success);
        }

        .quiz-option.incorrect {
            background: #fee2e2;
            border-color: var(--danger);
        }

        .quiz-option.disabled {
            pointer-events: none;
            opacity: 0.8;
        }

        .quiz-option .option-letter {
            width: 28px;
            height: 28px;
            border-radius: 6px;
            background: var(--gray-100);
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: 700;
            font-size: 0.8rem;
            flex-shrink: 0;
        }

        .quiz-option.correct .option-letter {
            background: var(--success);
            color: white;
        }

        .quiz-option.incorrect .option-letter {
            background: var(--danger);
            color: white;
        }

        .quiz-explanation {
            display: none;
            margin-top: 1rem;
            padding: 1rem;
            background: #fef2f2;
            border-radius: 10px;
            border-left: 4px solid var(--primary);
        }

        .question-box {
            background: linear-gradient(135deg, #fef2f2 0%, #fff1f2 100%);
            padding: 1.25rem;
            border-radius: 12px;
            margin-bottom: 1.5rem;
            border-left: 4px solid var(--primary);
        }

        .explanation-content {
            color: var(--gray-700);
        }

        .explanation-content h4 {
            color: var(--success);
            margin-bottom: 0.5rem;
            font-weight: 600;
        }

        .explanation-content p {
            font-size: 0.95rem;
            line-height: 1.6;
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

<!-- Slide 1: Title Slide -->

    <!-- Theme Toggle -->

    <div class="slide active" id="slide1">
        <div class="container">
            <div class="header">
                <h1><i class="fas fa-pills"></i> <?php echo htmlspecialchars($courseTitle, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8'); ?></h1>
                <p><?php echo htmlspecialchars($courseSubtitle, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8'); ?> | <?php echo $courseYear; ?> Edition</p>
            </div>
            <div class="content">
                <h2 class="section-title">Clinical Challenge</h2>
                <p style="font-size: 1rem; color: var(--gray-700); line-height: 1.6; margin-bottom: 1rem;">
                    Effective pain management is fundamental to emergency care. Despite advances in analgesics,
                    oligoanalgesia remains prevalent. This course provides evidence-based strategies for optimal
                    acute pain control while minimizing opioid-related risks.
                </p>
                <div class="grid-3">
                    <div class="icon-card">
                        <i class="fas fa-chart-line"></i>
                        <h3 class="font-bold mb-2">Assess & Treat</h3>
                        <p class="text-sm">Comprehensive pain evaluation</p>
                    </div>
                    <div class="icon-card">
                        <i class="fas fa-balance-scale"></i>
                        <h3 class="font-bold mb-2">Multimodal Approach</h3>
                        <p class="text-sm">Beyond opioids alone</p>
                    </div>
                    <div class="icon-card">
                        <i class="fas fa-shield-alt"></i>
                        <h3 class="font-bold mb-2">Safe & Effective</h3>
                        <p class="text-sm">Minimize adverse effects</p>
                    </div>
                </div>
                <div class="nav-buttons">
                    <div></div>
                    <button class="btn btn-primary" data-on-click="nextSlide()">Begin Course <i
                            class="fas fa-arrow-right"></i></button>
                </div>
            </div>
        </div>
    </div>

    <!-- Slide 2: Learning Objectives -->
    <div class="slide" id="slide2">
        <div class="container">
            <div class="header">
                <h1><i class="fas fa-bullseye"></i> Learning Objectives</h1>
                <p>Course Goals & Outcomes</p>
            </div>
            <div class="content">
                <h2 class="section-title">By the end of this course, you will be able to:</h2>
                <div class="grid-2">
                    <div class="card">
                        <h4 class="font-bold mb-3" style="color: var(--primary);"><i class="fas fa-search"></i>
                            Assessment</h4>
                        <ul class="text-sm space-y-2" style="list-style: none; padding: 0;">
                            <li>• Perform systematic pain assessment using validated tools</li>
                            <li>• Differentiate nociceptive from neuropathic pain</li>
                            <li>• Recognize barriers to effective analgesia</li>
                            <li>• Identify high-risk patients for opioid complications</li>
                        </ul>
                    </div>
                    <div class="card">
                        <h4 class="font-bold mb-3" style="color: var(--primary);"><i class="fas fa-pills"></i>
                            Management</h4>
                        <ul class="text-sm space-y-2" style="list-style: none; padding: 0;">
                            <li>• Implement multimodal analgesia strategies</li>
                            <li>• Choose appropriate analgesics based on pain type and severity</li>
                            <li>• Apply opioid-sparing techniques</li>
                            <li>• Monitor for adverse effects and adjust therapy</li>
                        </ul>
                    </div>
                    <div class="card">
                        <h4 class="font-bold mb-3" style="color: var(--primary);"><i class="fas fa-users"></i> Special
                            Populations</h4>
                        <ul class="text-sm space-y-2" style="list-style: none; padding: 0;">
                            <li>• Manage pain in elderly, pediatric, and pregnant patients</li>
                            <li>• Address substance use disorder considerations</li>
                            <li>• Apply regional anesthesia techniques appropriately</li>
                            <li>• Prevent opioid misuse and diversion</li>
                        </ul>
                    </div>
                    <div class="card">
                        <h4 class="font-bold mb-3" style="color: var(--primary);"><i class="fas fa-book-medical"></i>
                            Guidelines</h4>
                        <ul class="text-sm space-y-2" style="list-style: none; padding: 0;">
                            <li>• Apply current opioid-prescribing principles for acute pain</li>
                            <li>• Use syndrome-based multimodal analgesia rather than a rigid step ladder</li>
                            <li>• Use evidence-based protocols for acute pain</li>
                            <li>• Implement quality improvement measures</li>
                        </ul>
                    </div>
                </div>
                <div class="nav-buttons">
                    <button class="btn btn-secondary" data-on-click="prevSlide()"><i class="fas fa-arrow-left"></i>
                        Previous</button>
                    <button class="btn btn-primary" data-on-click="nextSlide()">Continue <i
                            class="fas fa-arrow-right"></i></button>
                </div>
            </div>
        </div>
    </div>

    <!-- Slide 3: Pain Assessment -->
    <div class="slide" id="slide3">
        <div class="container">
            <div class="header">
                <h1><i class="fas fa-search"></i> Pain Assessment</h1>
                <p>Systematic Evaluation of Acute Pain</p>
            </div>
            <div class="content">
                <h2 class="section-title">Comprehensive Pain Assessment</h2>
                <div class="grid-2">
                    <div class="card" style="border-left: 4px solid var(--primary);">
                        <h4 class="font-bold mb-2" style="color: var(--primary);">Pain Characteristics</h4>
                        <ul class="text-sm space-y-2" style="list-style: none; padding: 0;">
                            <li>• Onset: sudden vs gradual</li>
                            <li>• Duration: acute (&lt;6 weeks) vs chronic</li>
                            <li>• Location: focal vs diffuse</li>
                            <li>• Radiation pattern</li>
                            <li>• Quality: sharp, dull, burning, throbbing</li>
                            <li>• Severity: 0-10 numeric rating scale</li>
                        </ul>
                    </div>
                    <div class="card" style="border-left: 4px solid var(--secondary);">
                        <h4 class="font-bold mb-2" style="color: var(--secondary);">Associated Factors</h4>
                        <ul class="text-sm space-y-2" style="list-style: none; padding: 0;">
                            <li>• Aggravating/relieving factors</li>
                            <li>• Temporal pattern (constant vs intermittent)</li>
                            <li>• Impact on function and quality of life</li>
                            <li>• Psychological factors (anxiety, depression)</li>
                            <li>• Previous pain treatments and responses</li>
                            <li>• Substance use history</li>
                        </ul>
                    </div>
                </div>
                <div class="highlight-box">
                    <h4 class="font-bold"><i class="fas fa-info-circle"></i> Critical Point</h4>
                    <p class="text-sm">Pain is subjective and must be believed and assessed. Use validated tools like
                        the Numeric Rating Scale (NRS), Visual Analog Scale (VAS), or Faces Pain Scale for children.</p>
                </div>
                <div class="nav-buttons">
                    <button class="btn btn-secondary" data-on-click="prevSlide()"><i class="fas fa-arrow-left"></i>
                        Previous</button>
                    <button class="btn btn-primary" data-on-click="nextSlide()">Continue <i
                            class="fas fa-arrow-right"></i></button>
                </div>
            </div>
        </div>
    </div>

    <!-- Slide 4: Pain Pathophysiology -->
    <div class="slide" id="slide4">
        <div class="container">
            <div class="header">
                <h1><i class="fas fa-dna"></i> Pain Pathophysiology</h1>
                <p>Understanding Pain Mechanisms</p>
            </div>
            <div class="content">
                <h2 class="section-title">Pain Classification & Mechanisms</h2>
                <div class="grid-2">
                    <div class="card">
                        <h4 class="font-bold mb-2"><i class="fas fa-fire"></i> Nociceptive Pain</h4>
                        <ul class="text-sm space-y-2" style="list-style: none; padding: 0;">
                            <li>• Somatic: well-localized, sharp</li>
                            <li>• Visceral: diffuse, referred patterns</li>
                            <li>• Responds to NSAIDs, opioids</li>
                            <li>• Examples: fractures, appendicitis</li>
                        </ul>
                    </div>
                    <div class="card">
                        <h4 class="font-bold mb-2"><i class="fas fa-bolt"></i> Neuropathic Pain</h4>
                        <ul class="text-sm space-y-2" style="list-style: none; padding: 0;">
                            <li>• Burning, tingling, shooting</li>
                            <li>• Allodynia, hyperalgesia</li>
                            <li>• Responds to anticonvulsants, antidepressants</li>
                            <li>• Examples: herpes zoster, diabetic neuropathy</li>
                        </ul>
                    </div>
                </div>
                <div class="highlight-box warning">
                    <h4 class="font-bold"><i class="fas fa-exclamation-triangle"></i> Mixed Pain States</h4>
                    <p class="text-sm">Many conditions involve both nociceptive and neuropathic components.
                        Consider multimodal analgesia targeting different pain mechanisms simultaneously.</p>
                </div>
                <div class="nav-buttons">
                    <button class="btn btn-secondary" data-on-click="prevSlide()"><i class="fas fa-arrow-left"></i>
                        Previous</button>
                    <button class="btn btn-primary" data-on-click="nextSlide()">Continue <i
                            class="fas fa-arrow-right"></i></button>
                </div>
            </div>
        </div>
    </div>

    <!-- Slide 5: Acute Pain Framework -->
    <div class="slide" id="slide5">
        <div class="container">
            <div class="header">
                <h1><i class="fas fa-layer-group"></i> Acute Pain Framework</h1>
                <p>Multimodal, Syndrome-Based Analgesia</p>
            </div>
            <div class="content">
                <h2 class="section-title">Historical WHO Ladder vs Modern Emergency Practice</h2>
                <div class="grid-3">
                    <div class="icon-card">
                        <i class="fas fa-level-up-alt"></i>
                        <h3 class="font-bold mb-2">Mild Pain</h3>
                        <p class="text-sm">Acetaminophen, NSAIDs, topical agents<br>NRS 1-3</p>
                    </div>
                    <div class="icon-card">
                        <i class="fas fa-level-up-alt"></i>
                        <h3 class="font-bold mb-2">Moderate Pain</h3>
                        <p class="text-sm">Multimodal therapy, consider regional techniques<br>NRS 4-6</p>
                    </div>
                    <div class="icon-card">
                        <i class="fas fa-level-up-alt"></i>
                        <h3 class="font-bold mb-2">Severe Pain</h3>
                        <p class="text-sm">Targeted opioids, ketamine, regional blocks, and reassessment<br>NRS 7-10</p>
                    </div>
                </div>
                <div class="highlight-box">
                    <h4 class="font-bold"><i class="fas fa-lightbulb"></i> Modern Application</h4>
                    <p class="text-sm">The WHO ladder was originally developed for cancer pain and is best viewed as a
                        historical framework. In the ED, choose therapy by syndrome, severity, contraindications,
                        opioid tolerance, and response to reassessment rather than following a rigid stepwise sequence.</p>
                </div>
                <div class="highlight-box success mt-4">
                    <p class="text-sm"><strong>Emergency medicine approach:</strong> use multimodal analgesia early,
                        treat the likely pain mechanism, escalate quickly when pain remains severe, and reassess after
                        every intervention.</p>
                </div>
                <div class="nav-buttons">
                    <button class="btn btn-secondary" data-on-click="prevSlide()"><i class="fas fa-arrow-left"></i>
                        Previous</button>
                    <button class="btn btn-primary" data-on-click="nextSlide()">Continue <i
                            class="fas fa-arrow-right"></i></button>
                </div>
            </div>
        </div>
    </div>

    <!-- Slide 6: Multimodal Analgesia -->
    <div class="slide" id="slide6">
        <div class="container">
            <div class="header">
                <h1><i class="fas fa-layer-group"></i> Multimodal Analgesia</h1>
                <p>Opioid-Sparing Strategies</p>
            </div>
            <div class="content">
                <h2 class="section-title">Beyond Opioids: Comprehensive Pain Control</h2>
                <div class="grid-3">
                    <div class="icon-card">
                        <i class="fas fa-tablets"></i>
                        <h3 class="font-bold mb-2">Acetaminophen</h3>
                        <p class="text-sm">650-1000mg PO/IV q6h<br>Liver-safe, synergistic with opioids</p>
                    </div>
                    <div class="icon-card">
                        <i class="fas fa-pills"></i>
                        <h3 class="font-bold mb-2">NSAIDs</h3>
                        <p class="text-sm">Ibuprofen 600mg PO q6h<br>Ketorolac 15-30mg IV q6h</p>
                    </div>
                    <div class="icon-card">
                        <i class="fas fa-syringe"></i>
                        <h3 class="font-bold mb-2">Local Anesthetics</h3>
                        <p class="text-sm">Lidocaine patches, topical creams</p>
                    </div>
                    <div class="icon-card">
                        <i class="fas fa-brain"></i>
                        <h3 class="font-bold mb-2">Anticonvulsants</h3>
                        <p class="text-sm">Gabapentin, pregabalin for neuropathic pain</p>
                    </div>
                    <div class="icon-card">
                        <i class="fas fa-moon"></i>
                        <h3 class="font-bold mb-2">Antidepressants</h3>
                        <p class="text-sm">Amitriptyline, duloxetine for chronic components</p>
                    </div>
                    <div class="icon-card">
                        <i class="fas fa-hand-paper"></i>
                        <h3 class="font-bold mb-2">Non-Pharmacologic</h3>
                        <p class="text-sm">Ice, elevation, positioning, distraction</p>
                    </div>
                </div>
                <div class="nav-buttons">
                    <button class="btn btn-secondary" data-on-click="prevSlide()"><i class="fas fa-arrow-left"></i>
                        Previous</button>
                    <button class="btn btn-primary" data-on-click="nextSlide()">Continue <i
                            class="fas fa-arrow-right"></i></button>
                </div>
            </div>
        </div>
    </div>

    <!-- Slide 7: Opioid Management -->
    <div class="slide" id="slide7">
        <div class="container">
            <div class="header">
                <h1><i class="fas fa-syringe"></i> Opioid Management</h1>
                <p>Safe & Effective Use in Acute Pain</p>
            </div>
            <div class="content">
                <h2 class="section-title">Current Principles for Acute Opioid Use</h2>
                <div class="grid-2">
                    <div class="card" style="border-left: 4px solid var(--success);">
                        <h4 class="font-bold mb-2" style="color: var(--success);">Immediate Release Opioids</h4>
                        <ul class="text-sm space-y-2" style="list-style: none; padding: 0;">
                            <li>• Morphine: 2-4mg IV q2-4h</li>
                            <li>• Hydromorphone: 0.5-1mg IV q2-4h</li>
                            <li>• Oxycodone: 5-10mg PO q3-4h</li>
                            <li>• Start low, titrate to effect</li>
                            <li>• Monitor sedation and respiratory rate</li>
                        </ul>
                    </div>
                    <div class="card" style="border-left: 4px solid var(--warning);">
                        <h4 class="font-bold mb-2" style="color: var(--warning);">Risk Mitigation</h4>
                        <ul class="text-sm space-y-2" style="list-style: none; padding: 0;">
                            <li>• Use lowest effective dose</li>
                            <li>• Prescribe only for the expected duration of severe pain</li>
                            <li>• Avoid concurrent benzodiazepines</li>
                            <li>• Assess for opioid use disorder</li>
                            <li>• Naloxone co-prescribing for high-risk</li>
                        </ul>
                    </div>
                </div>
                <div class="highlight-box warning">
                    <h4 class="font-bold"><i class="fas fa-exclamation-triangle"></i> Opioid Crisis Context</h4>
                    <p class="text-sm">Use immediate-release opioids only when benefits outweigh risks and nonopioid
                        options are insufficient. Duration should be individualized; many acute pain conditions require
                        only a few days or less, but the CDC guideline does not create a rigid universal maximum.</p>
                </div>
                <div class="nav-buttons">
                    <button class="btn btn-secondary" data-on-click="prevSlide()"><i class="fas fa-arrow-left"></i>
                        Previous</button>
                    <button class="btn btn-primary" data-on-click="nextSlide()">Continue <i
                            class="fas fa-arrow-right"></i></button>
                </div>
            </div>
        </div>
    </div>

    <!-- Slide 8: Special Populations -->
    <div class="slide" id="slide8">
        <div class="container">
            <div class="header">
                <h1><i class="fas fa-users"></i> Special Populations</h1>
                <p>Tailored Pain Management Approaches</p>
            </div>
            <div class="content">
                <h2 class="section-title">High-Risk Patient Groups</h2>
                <div class="grid-2">
                    <div class="card">
                        <h4 class="font-bold mb-2" style="color: var(--primary);"><i class="fas fa-user-plus"></i>
                            Elderly Patients</h4>
                        <ul class="text-sm space-y-2" style="list-style: none; padding: 0;">
                            <li>• Reduced clearance of renally eliminated drugs</li>
                            <li>• Prefer acetaminophen and NSAIDs over opioids</li>
                            <li>• Start with 25-50% of adult doses</li>
                            <li>• Monitor for delirium and falls</li>
                            <li>• Regional blocks often preferable</li>
                        </ul>
                    </div>
                    <div class="card">
                        <h4 class="font-bold mb-2" style="color: var(--primary);"><i class="fas fa-child"></i> Pediatric
                            Patients</h4>
                        <ul class="text-sm space-y-2" style="list-style: none; padding: 0;">
                            <li>• Use age-appropriate pain scales</li>
                            <li>• Weight-based dosing essential</li>
                            <li>• Oral acetaminophen/ibuprofen first-line</li>
                            <li>• Intranasal fentanyl for moderate pain</li>
                            <li>• Consider developmental stage</li>
                        </ul>
                    </div>
                    <div class="card">
                        <h4 class="font-bold mb-2" style="color: var(--primary);"><i class="fas fa-baby"></i> Pregnancy
                        </h4>
                        <ul class="text-sm space-y-2" style="list-style: none; padding: 0;">
                            <li>• Acetaminophen first-line (category B)</li>
                            <li>• Avoid NSAIDs in third trimester</li>
                            <li>• Opioids when benefits outweigh risks</li>
                            <li>• Consider neuraxial analgesia for labor</li>
                            <li>• Regional blocks for extremity injuries</li>
                        </ul>
                    </div>
                    <div class="card">
                        <h4 class="font-bold mb-2" style="color: var(--primary);"><i
                                class="fas fa-exclamation-triangle"></i> Substance Use Disorder</h4>
                        <ul class="text-sm space-y-2" style="list-style: none; padding: 0;">
                            <li>• Avoid stigmatizing language</li>
                            <li>• Use multimodal analgesia liberally</li>
                            <li>• Consider higher opioid doses if tolerant</li>
                            <li>• Co-prescribe naloxone</li>
                            <li>• Connect to addiction treatment resources</li>
                        </ul>
                    </div>
                </div>
                <div class="nav-buttons">
                    <button class="btn btn-secondary" data-on-click="prevSlide()"><i class="fas fa-arrow-left"></i>
                        Previous</button>
                    <button class="btn btn-primary" data-on-click="nextSlide()">Continue <i
                            class="fas fa-arrow-right"></i></button>
                </div>
            </div>
        </div>
    </div>

    <!-- Slide 9: Regional Anesthesia -->
    <div class="slide" id="slide9">
        <div class="container">
            <div class="header">
                <h1><i class="fas fa-map-marker-alt"></i> Regional Anesthesia</h1>
                <p>Targeted Pain Control Techniques</p>
            </div>
            <div class="content">
                <h2 class="section-title">Ultrasound-Guided Regional Blocks</h2>
                <div class="grid-3">
                    <div class="icon-card">
                        <i class="fas fa-hand-paper"></i>
                        <h3 class="font-bold mb-2">Digital Blocks</h3>
                        <p class="text-sm">Finger injuries, 1-2% lidocaine</p>
                    </div>
                    <div class="icon-card">
                        <i class="fas fa-bone"></i>
                        <h3 class="font-bold mb-2">Hematoma Blocks</h3>
                        <p class="text-sm">Fracture reduction, intra-articular</p>
                    </div>
                    <div class="icon-card">
                        <i class="fas fa-knee"></i>
                        <h3 class="font-bold mb-2">Knee Blocks</h3>
                        <p class="text-sm">Patellar fractures, joint injections</p>
                    </div>
                    <div class="icon-card">
                        <i class="fas fa-arm"></i>
                        <h3 class="font-bold mb-2">Brachial Plexus</h3>
                        <p class="text-sm">Upper extremity injuries</p>
                    </div>
                    <div class="icon-card">
                        <i class="fas fa-leg"></i>
                        <h3 class="font-bold mb-2">Femoral Nerve</h3>
                        <p class="text-sm">Femoral fractures, fascia iliaca</p>
                    </div>
                    <div class="icon-card">
                        <i class="fas fa-tooth"></i>
                        <h3 class="font-bold mb-2">Dental Blocks</h3>
                        <p class="text-sm">Mandibular fractures, dental pain</p>
                    </div>
                </div>
                <div class="highlight-box success">
                    <h4 class="font-bold"><i class="fas fa-check-circle"></i> Evidence</h4>
                    <p class="text-sm">Regional anesthesia provides superior analgesia with fewer side effects than
                        systemic opioids. Ultrasound guidance improves success rates and reduces complications.</p>
                </div>
                <div class="nav-buttons">
                    <button class="btn btn-secondary" data-on-click="prevSlide()"><i class="fas fa-arrow-left"></i>
                        Previous</button>
                    <button class="btn btn-primary" data-on-click="nextSlide()">Continue <i
                            class="fas fa-arrow-right"></i></button>
                </div>
            </div>
        </div>
    </div>

    <!-- Slide 10: Chronic Pain Considerations -->
    <div class="slide" id="slide10">
        <div class="container">
            <div class="header">
                <h1><i class="fas fa-clock"></i> Chronic Pain Considerations</h1>
                <p>Acute on Chronic Pain Management</p>
            </div>
            <div class="content">
                <h2 class="section-title">Managing Patients with Chronic Pain</h2>
                <div class="grid-2">
                    <div class="card" style="border-left: 4px solid var(--warning);">
                        <h4 class="font-bold mb-2" style="color: var(--warning);"><i
                                class="fas fa-exclamation-circle"></i> Challenges</h4>
                        <ul class="text-sm space-y-2" style="list-style: none; padding: 0;">
                            <li>• Tolerance to usual opioid doses</li>
                            <li>• Pseudoaddiction vs true addiction</li>
                            <li>• Breakthrough pain episodes</li>
                            <li>• Medication reconciliation issues</li>
                            <li>• Risk of undertreatment</li>
                        </ul>
                    </div>
                    <div class="card" style="border-left: 4px solid var(--success);">
                        <h4 class="font-bold mb-2" style="color: var(--success);"><i
                                class="fas fa-hand-holding-heart"></i> Approach</h4>
                        <ul class="text-sm space-y-2" style="list-style: none; padding: 0;">
                            <li>• Validate patient's pain experience</li>
                            <li>• Respect established treatment plans</li>
                            <li>• Avoid stigmatizing language</li>
                            <li>• Provide adequate analgesia for acute issues</li>
                            <li>• Coordinate with chronic pain providers</li>
                        </ul>
                    </div>
                </div>
                <div class="highlight-box">
                    <h4 class="font-bold"><i class="fas fa-balance-scale"></i> Ethical Considerations</h4>
                    <p class="text-sm">Balance appropriate analgesia with opioid stewardship. Chronic pain patients
                        deserve compassionate care without judgment. Focus on function and quality of life.</p>
                </div>
                <div class="nav-buttons">
                    <button class="btn btn-secondary" data-on-click="prevSlide()"><i class="fas fa-arrow-left"></i>
                        Previous</button>
                    <button class="btn btn-primary" data-on-click="nextSlide()">Continue <i
                            class="fas fa-arrow-right"></i></button>
                </div>
            </div>
        </div>
    </div>

    <!-- Slide 11: Quality & Safety -->
    <div class="slide" id="slide11">
        <div class="container">
            <div class="header">
                <h1><i class="fas fa-shield-alt"></i> Quality & Safety</h1>
                <p>Improving Pain Management Outcomes</p>
            </div>
            <div class="content">
                <h2 class="section-title">Quality Improvement in Acute Pain Management</h2>
                <div class="grid-3">
                    <div class="icon-card">
                        <i class="fas fa-chart-bar"></i>
                        <h3 class="font-bold mb-2">Oligoanalgesia Rate</h3>
                        <p class="text-sm">Track untreated moderate-severe pain</p>
                    </div>
                    <div class="icon-card">
                        <i class="fas fa-clock"></i>
                        <h3 class="font-bold mb-2">Time to Analgesia</h3>
                        <p class="text-sm">Door to drug administration</p>
                    </div>
                    <div class="icon-card">
                        <i class="fas fa-percentage"></i>
                        <h3 class="font-bold mb-2">Pain Score Improvement</h3>
                        <p class="text-sm">Reduction in pain scores over time</p>
                    </div>
                    <div class="icon-card">
                        <i class="fas fa-pills"></i>
                        <h3 class="font-bold mb-2">Opioid Prescribing</h3>
                        <p class="text-sm">Appropriate vs excessive prescribing</p>
                    </div>
                    <div class="icon-card">
                        <i class="fas fa-user-friends"></i>
                        <h3 class="font-bold mb-2">Patient Satisfaction</h3>
                        <p class="text-sm">Pain management experience scores</p>
                    </div>
                    <div class="icon-card">
                        <i class="fas fa-graduation-cap"></i>
                        <h3 class="font-bold mb-2">Staff Education</h3>
                        <p class="text-sm">Training completion and competency</p>
                    </div>
                </div>
                <div class="nav-buttons">
                    <button class="btn btn-secondary" data-on-click="prevSlide()"><i class="fas fa-arrow-left"></i>
                        Previous</button>
                    <button class="btn btn-primary" data-on-click="nextSlide()">Continue <i
                            class="fas fa-arrow-right"></i></button>
                </div>
            </div>
        </div>
    </div>

    <!-- Slide 12: Pediatric Pain Pearls -->
    <div class="slide" id="slide12">
        <div class="container">
            <div class="header">
                <h1><i class="fas fa-child"></i> Pediatric Pain Pearls</h1>
                <p>Special Considerations for Children</p>
            </div>
            <div class="content">
                <h2 class="section-title">The "Small Adult" Fallacy</h2>
                <div class="grid-2">
                    <div class="card" style="border-left: 4px solid var(--accent);">
                        <h4 class="font-bold mb-2" style="color: var(--accent);">Weight-Based Precision</h4>
                        <p class="text-sm">Every dose must be calculated by weight (mg/kg). Check and double-check
                            high-alert meds like fentanyl and morphine.</p>
                    </div>
                    <div class="card" style="border-left: 4px solid var(--primary);">
                        <h4 class="font-bold mb-2" style="color: var(--primary);">Intranasal Routes</h4>
                        <p class="text-sm">IN Fentanyl (1.5 mcg/kg) is rapid, needle-free, and effective for moderate
                            pain. Ideal for children fearing needles.</p>
                    </div>
                </div>
                <div class="highlight-box success">
                    <h4 class="font-bold"><i class="fas fa-magic"></i> Contextual Analgesia</h4>
                    <p class="text-sm">Child life specialists, bubbles, and tablets can reduce pain perception by 30%
                        through distraction alone.</p>
                </div>
                <div class="nav-buttons">
                    <button class="btn btn-secondary" data-on-click="prevSlide()"><i class="fas fa-arrow-left"></i>
                        Previous</button>
                    <button class="btn btn-primary" data-on-click="nextSlide()">Continue <i
                            class="fas fa-arrow-right"></i></button>
                </div>
            </div>
        </div>
    </div>

    <!-- Slide 13: Procedural Sedation -->
    <div class="slide" id="slide13">
        <div class="container">
            <div class="header">
                <h1><i class="fas fa-procedures"></i> Procedural Sedation</h1>
                <p>Pain Control During Procedures</p>
            </div>
            <div class="content">
                <h2 class="section-title">Safe Sedation Strategies (PSA)</h2>
                <div class="grid-3">
                    <div class="icon-card">
                        <i class="fas fa-flask"></i>
                        <h3 class="font-bold mb-2">Propofol</h3>
                        <p class="text-sm">Rapid onset, rapid offset. Monitor for apnea.</p>
                    </div>
                    <div class="icon-card">
                        <i class="fas fa-vial"></i>
                        <h3 class="font-bold mb-2">Ketamine</h3>
                        <p class="text-sm">Preserves airway reflexes. "Dissociative" state.</p>
                    </div>
                    <div class="icon-card">
                        <i class="fas fa-pills"></i>
                        <h3 class="font-bold mb-2">Etomidate</h3>
                        <p class="text-sm">Hemodynamically neutral. Good for RSI.</p>
                    </div>
                </div>
                <div class="highlight-box warning">
                    <h4 class="font-bold"><i class="fas fa-shield-virus"></i> Monitoring</h4>
                    <p class="text-sm">Continuous EtCO2 monitoring is mandatory during deep sedation to detect
                        hypoventilation early.</p>
                </div>
                <div class="nav-buttons">
                    <button class="btn btn-secondary" data-on-click="prevSlide()"><i class="fas fa-arrow-left"></i>
                        Previous</button>
                    <button class="btn btn-primary" data-on-click="nextSlide()">Continue <i
                            class="fas fa-arrow-right"></i></button>
                </div>
            </div>
        </div>
    </div>

    <!-- Slide 14: Comfort Measures -->
    <div class="slide" id="slide14">
        <div class="container">
            <div class="header">
                <h1><i class="fas fa-hand-holding-heart"></i> Non-Pharmacological Comfort</h1>
                <p>Complementary Strategies</p>
            </div>
            <div class="content">
                <h2 class="section-title">The Power of Comfort</h2>
                <div class="grid-2">
                    <div class="card">
                        <h4 class="font-bold mb-2"><i class="fas fa-snowflake"></i> Thermal Therapy</h4>
                        <p class="text-sm">Ice for acute inflammation and trauma. Heat for chronic muscle tension and
                            spasms.</p>
                    </div>
                    <div class="card">
                        <h4 class="font-bold mb-2"><i class="fas fa-bandage"></i> Immobilization</h4>
                        <p class="text-sm">Splinting fractures and elevating limbs significantly reduces pain scores
                            immediately.</p>
                    </div>
                </div>
                <div class="mt-8 p-6 bg-blue-600 text-white rounded-2xl text-center">
                    <p class="text-xl italic">"Never underestimate the analgesic power of a supportive environment."</p>
                </div>
                <div class="nav-buttons">
                    <button class="btn btn-secondary" data-on-click="prevSlide()"><i class="fas fa-arrow-left"></i>
                        Previous</button>
                    <button class="btn btn-primary" data-on-click="nextSlide()">Knowledge Assessment <i
                            class="fas fa-arrow-right"></i></button>
                </div>
            </div>
        </div>
    </div>

    
    <!-- Slide 15: Pain Mechanisms -->
    <div class="slide" id="slide15">
        <div class="container">
            <div class="header">
                <h1><i class="fas fa-project-diagram"></i> Pain Pathophysiology</h1>
                <p>Nociceptive vs Neuropathic Mechanisms</p>
            </div>
            <div class="content">
                <h2 class="nv-section-title">Understanding the Pain Type</h2>
                <div class="grid-2">
                    <div class="nv-icon-card border-l-4 border-l-red-500">
                        <i class="fas fa-fire text-red-500"></i>
                        <h3 class="font-bold text-xl mb-3">Nociceptive Pain</h3>
                        <p class="text-lg">Arises from actual or threatened damage to non-neural tissue. Characterized as somatic (aching, sharp, localized) or visceral (cramping, dull, poorly localized).</p>
                        <p class="text-sm text-gray-600 mt-2">Best treated with: NSAIDs, Acetaminophen, Opioids.</p>
                    </div>
                    <div class="nv-icon-card border-l-4 border-l-purple-500">
                        <i class="fas fa-bolt text-purple-500"></i>
                        <h3 class="font-bold text-xl mb-3">Neuropathic Pain</h3>
                        <p class="text-lg">Caused by a lesion or disease of the somatosensory nervous system. Characterized by burning, shooting, or electrical sensations.</p>
                        <p class="text-sm text-gray-600 mt-2">Best treated with: SNRIs, TCAs, Gabapentinoids, Ketamine.</p>
                    </div>
                </div>
                <div class="nav-buttons">
                    <button class="btn btn-secondary" data-on-click="prevSlide()"><i class="fas fa-arrow-left"></i> Previous</button>
                    <button class="btn btn-primary" data-on-click="nextSlide()">Next <i class="fas fa-arrow-right"></i></button>
                </div>
            </div>
        </div>
    </div>

    <!-- Slide 16: NSAIDs vs Acetaminophen -->
    <div class="slide" id="slide16">
        <div class="container">
            <div class="header">
                <h1><i class="fas fa-pills"></i> Foundation Analgesics</h1>
                <p>NSAIDs vs Acetaminophen</p>
            </div>
            <div class="content">
                <h2 class="nv-section-title">Synergistic Mechanism of Action</h2>
                <p class="text-lg mb-4">Combining an NSAID with Acetaminophen provides analgesia equivalent to weak opioids (like codeine or tramadol) without the side effects.</p>
                <div class="grid-2">
                    <div class="nv-card">
                        <h3 class="font-bold text-xl mb-3 text-primary">NSAIDs (e.g., Ibuprofen, Toradol)</h3>
                        <ul class="list-disc pl-5 text-lg space-y-2">
                            <li><strong>Mechanism:</strong> Inhibits peripheral COX enzymes, reducing prostaglandin synthesis at the injury site.</li>
                            <li><strong>Benefit:</strong> Anti-inflammatory and analgesic.</li>
                            <li><strong>Risk:</strong> GI bleeding, renal impairment (reduces afferent arteriolar blood flow).</li>
                        </ul>
                    </div>
                    <div class="nv-card">
                        <h3 class="font-bold text-xl mb-3 text-primary">Acetaminophen (Paracetamol)</h3>
                        <ul class="list-disc pl-5 text-lg space-y-2">
                            <li><strong>Mechanism:</strong> Primarily central COX inhibition. Minimal peripheral anti-inflammatory effect.</li>
                            <li><strong>Benefit:</strong> Very safe GI and renal profile. Excellent antipyretic.</li>
                            <li><strong>Risk:</strong> Hepatotoxicity in overdose (max 4g/day, lower in severe liver disease).</li>
                        </ul>
                    </div>
                </div>
                <div class="nav-buttons">
                    <button class="btn btn-secondary" data-on-click="prevSlide()"><i class="fas fa-arrow-left"></i> Previous</button>
                    <button class="btn btn-primary" data-on-click="nextSlide()">Next <i class="fas fa-arrow-right"></i></button>
                </div>
            </div>
        </div>
    </div>

    <!-- Slide 17: Equianalgesic Dosing -->
    <div class="slide" id="slide17">
        <div class="container">
            <div class="header">
                <h1><i class="fas fa-exchange-alt"></i> Opioid Conversion</h1>
                <p>Equianalgesic Dosing Principles</p>
            </div>
            <div class="content">
                <h2 class="nv-section-title">Understanding Morphine Milligram Equivalents (MME)</h2>
                <div class="bg-gray-50 p-6 rounded-lg mb-6 border border-gray-200">
                    <h3 class="font-bold text-lg text-gray-800 mb-2">Standard Parenteral (IV) Equivalents:</h3>
                    <table class="w-full text-left text-lg">
                        <tr class="border-b border-gray-300">
                            <th class="py-2">Opioid</th>
                            <th class="py-2">IV Dose Equivalent</th>
                            <th class="py-2">PO Dose Equivalent</th>
                        </tr>
                        <tr class="border-b border-gray-200">
                            <td class="py-2">Morphine</td>
                            <td class="py-2">10 mg</td>
                            <td class="py-2">30 mg</td>
                        </tr>
                        <tr class="border-b border-gray-200">
                            <td class="py-2">Hydromorphone (Dilaudid)</td>
                            <td class="py-2">1.5 mg</td>
                            <td class="py-2">7.5 mg</td>
                        </tr>
                        <tr>
                            <td class="py-2">Fentanyl</td>
                            <td class="py-2">100 mcg (0.1 mg)</td>
                            <td class="py-2">N/A (Use patch)</td>
                        </tr>
                    </table>
                </div>
                <div class="highlight-box warning">
                    <strong>Clinical Pearl:</strong> Hydromorphone is ~7 times stronger than Morphine IV. Giving 2 mg of IV Dilaudid is roughly equivalent to giving 15 mg of IV Morphine. Adjust doses carefully!
                </div>
                <div class="nav-buttons">
                    <button class="btn btn-secondary" data-on-click="prevSlide()"><i class="fas fa-arrow-left"></i> Previous</button>
                    <button class="btn btn-primary" data-on-click="nextSlide()">Next <i class="fas fa-arrow-right"></i></button>
                </div>
            </div>
        </div>
    </div>

    <!-- Slide 18: Sub-dissociative Ketamine -->
    <div class="slide" id="slide18">
        <div class="container">
            <div class="header">
                <h1><i class="fas fa-vial"></i> Ketamine</h1>
                <p>Sub-Dissociative Dosing (SDK)</p>
            </div>
            <div class="content">
                <h2 class="nv-section-title">NMDA Receptor Antagonism</h2>
                <div class="grid-2 mb-4">
                    <div class="nv-card">
                        <h3 class="font-bold text-xl mb-3 text-secondary">SDK Protocol</h3>
                        <p class="text-lg"><strong>Dose:</strong> 0.1 - 0.3 mg/kg IV.</p>
                        <p class="text-lg mt-2">Given ideally as a short infusion over 15 minutes to minimize dysphoria. At this dose, it provides profound analgesia without loss of consciousness or airway reflexes.</p>
                    </div>
                    <div class="nv-card border-l-4 border-l-red-500">
                        <h3 class="font-bold text-xl mb-3 text-red-500">Side Effects</h3>
                        <ul class="list-disc pl-5 text-lg space-y-1 text-gray-700">
                            <li>Dysphoria or "Emergence phenomenon".</li>
                            <li>Tachycardia and Hypertension (sympathomimetic).</li>
                            <li>Nystagmus and dizziness.</li>
                        </ul>
                    </div>
                </div>
                <div class="highlight-box">
                    <strong>Synergy:</strong> SDK is excellent for opioid-tolerant patients or undifferentiated severe pain. It prevents opiate-induced hyperalgesia by blocking the NMDA wind-up phenomenon.
                </div>
                <div class="nav-buttons">
                    <button class="btn btn-secondary" data-on-click="prevSlide()"><i class="fas fa-arrow-left"></i> Previous</button>
                    <button class="btn btn-primary" data-on-click="nextSlide()">Next <i class="fas fa-arrow-right"></i></button>
                </div>
            </div>
        </div>
    </div>

    <!-- Slide 19: Regional Anesthesia -->
    <div class="slide" id="slide19">
        <div class="container">
            <div class="header">
                <h1><i class="fas fa-wave-square"></i> Regional Blocks</h1>
                <p>Ultrasound Guided Nerve Blocks</p>
            </div>
            <div class="content">
                <h2 class="nv-section-title">Targeted Non-Systemic Pain Relief</h2>
                <div class="grid-2 mb-6">
                    <div class="nv-icon-card">
                        <i class="fas fa-image text-blue-500"></i>
                        <h3 class="font-bold text-xl mb-3">Fascia Iliaca Block</h3>
                        <p class="text-lg">Gold standard for hip fractures. Injects large volume of local anesthetic beneath the fascia iliaca to block the femoral, obturator, and lateral femoral cutaneous nerves.</p>
                    </div>
                    <div class="nv-icon-card">
                        <i class="fas fa-shield-virus text-green-500"></i>
                        <h3 class="font-bold text-xl mb-3">LAST Toxicity</h3>
                        <p class="text-lg"><strong>Local Anesthetic Systemic Toxicity:</strong> A rare but fatal complication if injected into a blood vessel. Presents with perioral numbness, tinnitus, seizures, and cardiovascular collapse.</p>
                    </div>
                </div>
                <div class="highlight-box warning">
                    <strong>Intralipid 20%:</strong> The antidote for LAST. It acts as a lipid sink, binding circulating local anesthetic (like Bupivacaine) and restoring cardiac function.
                </div>
                <div class="nav-buttons">
                    <button class="btn btn-secondary" data-on-click="prevSlide()"><i class="fas fa-arrow-left"></i> Previous</button>
                    <button class="btn btn-primary" data-on-click="nextSlide()">Next <i class="fas fa-arrow-right"></i></button>
                </div>
            </div>
        </div>
    </div>

    <!-- Slide 20: Geriatric Considerations -->
    <div class="slide" id="slide20">
        <div class="container">
            <div class="header">
                <h1><i class="fas fa-blind"></i> Geriatric Analgesia</h1>
                <p>Start Low, Go Slow</p>
            </div>
            <div class="content">
                <h2 class="nv-section-title">Renal and Hepatic Clearance</h2>
                <div class="grid-2">
                    <div>
                        <ul class="list-disc pl-5 text-lg space-y-3 text-gray-700">
                            <li><strong>Morphine Avoidance:</strong> Morphine breaks down into active metabolites (M3G and M6G) which are renally cleared. In elderly patients with AKI or CKD, these accumulate and cause prolonged respiratory depression.</li>
                            <li><strong>NSAID Caution:</strong> High risk of GI bleeds and precipitating renal failure. Avoid systemic NSAIDs if possible.</li>
                            <li><strong>Preferred Opiates:</strong> Fentanyl or Hydromorphone (smaller doses) are preferred as their clearance is primarily hepatic and lacks active renally-cleared metabolites.</li>
                        </ul>
                    </div>
                    <div class="bg-blue-50 p-6 rounded-lg border border-blue-200 flex flex-col justify-center">
                        <h3 class="font-bold text-blue-800 text-xl mb-2 text-center">Summary Rule</h3>
                        <p class="text-lg text-blue-900 text-center italic">"For elderly patients, reduce initial opioid doses by 50%, increase the interval between doses, and maximize non-opioid multimodal therapies (especially Tylenol and local blocks)."</p>
                    </div>
                </div>
                <div class="nav-buttons">
                    <button class="btn btn-secondary" data-on-click="prevSlide()"><i class="fas fa-arrow-left"></i> Previous</button>
                    <button class="btn btn-primary" data-on-click="nextSlide()">Next <i class="fas fa-arrow-right"></i></button>
                </div>
            </div>
        </div>
    </div>
<!-- Slide 21: Quiz Start -->
    <div class="slide" id="slide21">
        <div class="container">
            <div class="header">
                <h1><i class="fas fa-question-circle"></i> Knowledge Assessment</h1>
                <p>Test Your Understanding</p>
            </div>
            <div class="content">
                <h2 class="section-title">Pain Management Quiz</h2>
                <div class="question-box">
                    <p class="text-lg font-bold mb-4">Test your knowledge of acute pain management principles with 5
                        interactive questions.</p>
                    <div class="text-center">
                        <i class="fas fa-brain text-6xl text-green-500 mb-4"></i>
                        <p class="text-gray-600">Each question includes detailed explanations and evidence-based
                            answers.</p>
                    </div>
                </div>
                <div class="nav-buttons">
                    <button class="btn btn-secondary" data-on-click="prevSlide()"><i class="fas fa-arrow-left"></i>
                        Previous</button>
                    <button class="btn btn-primary" data-on-click="nextSlide()">Start Quiz <i
                            class="fas fa-play"></i></button>
                </div>
            </div>
        </div>
    </div>

    <!-- Slide 22: Quiz Question 1 -->
    <div class="slide" id="slide22">
        <div class="container">
            <div class="header">
                <h1><i class="fas fa-question-circle"></i> Question 1</h1>
                <p>Acute Pain Framework</p>
            </div>
            <div class="content">
                <div class="question-box">
                    <p class="text-lg font-bold mb-4">Which statement best reflects modern ED management of severe
                        acute pain?</p>
                </div>
                <div class="quiz-options">
                    <div class="quiz-option" data-on-click="selectQuizAnswer(this, 0, 1)">
                        <div class="option-letter">A</div>
                        <div class="option-text">Follow the WHO ladder sequentially for every patient</div>
                    </div>
                    <div class="quiz-option" data-on-click="selectQuizAnswer(this, 1, 1)">
                        <div class="option-letter">B</div>
                        <div class="option-text">Avoid regional anesthesia in the emergency department</div>
                    </div>
                    <div class="quiz-option" data-on-click="selectQuizAnswer(this, 2, 1)">
                        <div class="option-letter">C</div>
                        <div class="option-text">Use syndrome-based multimodal analgesia with reassessment and opioids
                            when indicated</div>
                    </div>
                    <div class="quiz-option" data-on-click="selectQuizAnswer(this, 3, 1)">
                        <div class="option-letter">D</div>
                        <div class="option-text">Reserve nonopioid analgesics only for discharge</div>
                    </div>
                </div>
                <div id="quizExplanation1" class="quiz-explanation" style="display: none;">
                    <div class="explanation-content">
                        <h4><i class="fas fa-check-circle"></i> Correct Answer: C</h4>
                        <p>Modern ED pain care is mechanism-based and multimodal. Severe pain may require opioids, low-dose
                            ketamine, regional anesthesia, nonopioid analgesics, and rapid reassessment rather than a
                            rigid step-ladder sequence.</p>
                    </div>
                </div>
                <div class="nav-buttons">
                    <button class="btn btn-secondary" data-on-click="prevSlide()"><i class="fas fa-arrow-left"></i>
                        Previous</button>
                    <button id="nextBtn1" class="btn btn-primary" data-on-click="nextSlide()" style="display: none;">Next
                        Question <i class="fas fa-arrow-right"></i></button>
                </div>
            </div>
        </div>
    </div>

    <!-- Slide 23: Quiz Question 2 -->
    <div class="slide" id="slide23">
        <div class="container">
            <div class="header">
                <h1><i class="fas fa-question-circle"></i> Question 2</h1>
                <p>Multimodal Analgesia</p>
            </div>
            <div class="content">
                <div class="question-box">
                    <p class="text-lg font-bold mb-4">Which medication class provides synergistic analgesia when
                        combined with opioids?</p>
                </div>
                <div class="quiz-options">
                    <div class="quiz-option" data-on-click="selectQuizAnswer(this, 0, 2)">
                        <div class="option-letter">A</div>
                        <div class="option-text">Beta-blockers</div>
                    </div>
                    <div class="quiz-option" data-on-click="selectQuizAnswer(this, 1, 2)">
                        <div class="option-letter">B</div>
                        <div class="option-text">Acetaminophen</div>
                    </div>
                    <div class="quiz-option" data-on-click="selectQuizAnswer(this, 2, 2)">
                        <div class="option-letter">C</div>
                        <div class="option-text">Antihistamines</div>
                    </div>
                    <div class="quiz-option" data-on-click="selectQuizAnswer(this, 3, 2)">
                        <div class="option-letter">D</div>
                        <div class="option-text">Diuretics</div>
                    </div>
                </div>
                <div id="quizExplanation2" class="quiz-explanation" style="display: none;">
                    <div class="explanation-content">
                        <h4><i class="fas fa-check-circle"></i> Correct Answer: B</h4>
                        <p>Acetaminophen provides synergistic analgesia with opioids, allowing for opioid dose reduction
                            while maintaining pain control. This is a cornerstone of multimodal analgesia.</p>
                    </div>
                </div>
                <div class="nav-buttons">
                    <button class="btn btn-secondary" data-on-click="prevSlide()"><i class="fas fa-arrow-left"></i>
                        Previous</button>
                    <button id="nextBtn2" class="btn btn-primary" data-on-click="nextSlide()" style="display: none;">Next
                        Question <i class="fas fa-arrow-right"></i></button>
                </div>
            </div>
        </div>
    </div>

    <!-- Slide 24: Quiz Question 3 -->
    <div class="slide" id="slide24">
        <div class="container">
            <div class="header">
                <h1><i class="fas fa-question-circle"></i> Question 3</h1>
                <p>Opioid Safety</p>
            </div>
            <div class="content">
                <div class="question-box">
                    <p class="text-lg font-bold mb-4">Which statement best reflects current guidance for discharge
                        opioid prescriptions for acute pain?</p>
                </div>
                <div class="quiz-options">
                    <div class="quiz-option" data-on-click="selectQuizAnswer(this, 0, 3)">
                        <div class="option-letter">A</div>
                        <div class="option-text">Always prescribe exactly 3-7 days</div>
                    </div>
                    <div class="quiz-option" data-on-click="selectQuizAnswer(this, 1, 3)">
                        <div class="option-letter">B</div>
                        <div class="option-text">Use extended-release opioids for convenience</div>
                    </div>
                    <div class="quiz-option" data-on-click="selectQuizAnswer(this, 2, 3)">
                        <div class="option-letter">C</div>
                        <div class="option-text">Prescribe the lowest effective dose of an immediate-release opioid for
                            no longer than needed for severe pain</div>
                    </div>
                    <div class="quiz-option" data-on-click="selectQuizAnswer(this, 3, 3)">
                        <div class="option-letter">D</div>
                        <div class="option-text">Avoid follow-up once pain improves</div>
                    </div>
                </div>
                <div id="quizExplanation3" class="quiz-explanation" style="display: none;">
                    <div class="explanation-content">
                        <h4><i class="fas fa-check-circle"></i> Correct Answer: C</h4>
                        <p>Current CDC and ACEP guidance favors immediate-release opioids at the lowest effective dose
                            for the shortest feasible duration based on the expected course of severe pain, not a rigid
                            universal day limit.</p>
                    </div>
                </div>
                <div class="nav-buttons">
                    <button class="btn btn-secondary" data-on-click="prevSlide()"><i class="fas fa-arrow-left"></i>
                        Previous</button>
                    <button id="nextBtn3" class="btn btn-primary" data-on-click="nextSlide()" style="display: none;">Next
                        Question <i class="fas fa-arrow-right"></i></button>
                </div>
            </div>
        </div>
    </div>

    <!-- Slide 25: Quiz Question 4 -->
    <div class="slide" id="slide25">
        <div class="container">
            <div class="header">
                <h1><i class="fas fa-question-circle"></i> Question 4</h1>
                <p>Special Populations</p>
            </div>
            <div class="content">
                <div class="question-box">
                    <p class="text-lg font-bold mb-4">In elderly patients with acute pain, what is the preferred
                        first-line analgesic approach?</p>
                </div>
                <div class="quiz-options">
                    <div class="quiz-option" data-on-click="selectQuizAnswer(this, 0, 4)">
                        <div class="option-letter">A</div>
                        <div class="option-text">High-dose opioids due to tolerance</div>
                    </div>
                    <div class="quiz-option" data-on-click="selectQuizAnswer(this, 1, 4)">
                        <div class="option-letter">B</div>
                        <div class="option-text">Acetaminophen and NSAIDs as first-line</div>
                    </div>
                    <div class="quiz-option" data-on-click="selectQuizAnswer(this, 2, 4)">
                        <div class="option-letter">C</div>
                        <div class="option-text">Benzodiazepines for sedation and pain</div>
                    </div>
                    <div class="quiz-option" data-on-click="selectQuizAnswer(this, 3, 4)">
                        <div class="option-letter">D</div>
                        <div class="option-text">Avoid all analgesics due to side effects</div>
                    </div>
                </div>
                <div id="quizExplanation4" class="quiz-explanation" style="display: none;">
                    <div class="explanation-content">
                        <h4><i class="fas fa-check-circle"></i> Correct Answer: B</h4>
                        <p>Elderly patients should receive acetaminophen and NSAIDs as first-line therapy. Opioids
                            should be used cautiously due to increased risk of delirium, falls, and respiratory
                            depression.</p>
                    </div>
                </div>
                <div class="nav-buttons">
                    <button class="btn btn-secondary" data-on-click="prevSlide()"><i class="fas fa-arrow-left"></i>
                        Previous</button>
                    <button id="nextBtn4" class="btn btn-primary" data-on-click="nextSlide()" style="display: none;">Next
                        Question <i class="fas fa-arrow-right"></i></button>
                </div>
            </div>
        </div>
    </div>

    <!-- Slide 26: Quiz Question 5 -->
    <div class="slide" id="slide26">
        <div class="container">
            <div class="header">
                <h1><i class="fas fa-question-circle"></i> Question 5</h1>
                <p>Pain Pathophysiology</p>
            </div>
            <div class="content">
                <div class="question-box">
                    <p class="text-lg font-bold mb-4">Which type of pain is characterized by burning, tingling, and
                        shooting sensations and responds best to anticonvulsants?</p>
                </div>
                <div class="quiz-options">
                    <div class="quiz-option" data-on-click="selectQuizAnswer(this, 0, 5)">
                        <div class="option-letter">A</div>
                        <div class="option-text">Somatic nociceptive pain</div>
                    </div>
                    <div class="quiz-option" data-on-click="selectQuizAnswer(this, 1, 5)">
                        <div class="option-letter">B</div>
                        <div class="option-text">Visceral nociceptive pain</div>
                    </div>
                    <div class="quiz-option" data-on-click="selectQuizAnswer(this, 2, 5)">
                        <div class="option-letter">C</div>
                        <div class="option-text">Neuropathic pain</div>
                    </div>
                    <div class="quiz-option" data-on-click="selectQuizAnswer(this, 3, 5)">
                        <div class="option-letter">D</div>
                        <div class="option-text">Inflammatory pain</div>
                    </div>
                </div>
                <div id="quizExplanation5" class="quiz-explanation" style="display: none;">
                    <div class="explanation-content">
                        <h4><i class="fas fa-check-circle"></i> Correct Answer: C</h4>
                        <p>Neuropathic pain is characterized by burning, tingling, and shooting sensations and responds
                            best to anticonvulsants (gabapentin, pregabalin) and antidepressants rather than traditional
                            analgesics.</p>
                    </div>
                </div>
                <div class="nav-buttons">
                    <button class="btn btn-secondary" data-on-click="prevSlide()"><i class="fas fa-arrow-left"></i>
                        Previous</button>
                    <button id="nextBtn5" class="btn btn-primary" data-on-click="nextSlide()" style="display: none;">View
                        Results <i class="fas fa-trophy"></i></button>
                </div>
            </div>
        </div>
    </div>

    <!-- Slide 27: Course Completion -->
    <div class="slide" id="slide27">
        <div class="container">
            <div class="header">
                <h1><i class="fas fa-trophy"></i> Course Completed!</h1>
                <p>Emergency Pain Management Mastery</p>
            </div>
            <div class="content">
                <h2 class="section-title">Key Takeaways & Evidence-Based Practice</h2>
                <div class="grid-2">
                    <div class="card" style="border-left: 4px solid var(--success);">
                        <h4 class="font-bold mb-3" style="color: var(--success);"><i class="fas fa-check-circle"></i>
                            Core Principles</h4>
                        <ul class="text-sm space-y-2" style="list-style: none; padding: 0;">
                            <li>• Pain is subjective - believe and assess</li>
                            <li>• Multimodal analgesia reduces opioid needs</li>
                            <li>• Balance efficacy with opioid safety</li>
                            <li>• Individualize care for special populations</li>
                            <li>• Regional blocks provide superior analgesia</li>
                        </ul>
                    </div>
                    <div class="card" style="border-left: 4px solid var(--primary);">
                        <h4 class="font-bold mb-3" style="color: var(--primary);"><i class="fas fa-book-medical"></i>
                            Current Guidelines</h4>
                        <ul class="text-sm space-y-2" style="list-style: none; padding: 0;">
                            <li>• CDC opioid prescribing (2022)</li>
                            <li>• ED-focused multimodal analgesia principles</li>
                            <li>• Multimodal analgesia protocols</li>
                            <li>• Opioid stewardship programs</li>
                            <li>• Enhanced recovery pathways</li>
                        </ul>
                    </div>
                </div>

                <div class="text-center mt-6">
                    <div
                        class="bg-gradient-to-r from-green-50 to-emerald-50 p-8 rounded-lg mb-6 border border-green-200">
                        <i class="fas fa-award text-6xl text-green-600 mb-4"></i>
                        <h2 class="text-2xl font-bold text-green-800 mb-2">Congratulations!</h2>
                        <p class="text-lg text-green-700">You have successfully completed the Emergency Pain Management
                            course.</p>
                        <p class="text-sm text-green-600 mt-2">Evidence-based strategies for optimal acute pain control
                        </p>
                    </div>
                    <button class="btn js-complete-btn" data-on-click="handleCourseCompletion()">Complete Course</button>
                </div>
                <div class="text-center mt-8 text-sm text-gray-500">
                    <p>Based on CDC 2022 opioid guidance, ACEP emergency department opioid policy, and current
                        multimodal acute pain practice.</p>
                    <p class="mt-2"><strong>References:</strong> CDC 2022, ACEP opioid policy, and contemporary
                        emergency pain management literature.</p>
                </div>
                                <div class="card mt-4">
                    <h4 class="font-bold mb-3"><i class="fas fa-diagram-project"></i> Clinical algorithm table</h4>
                    <table style="width:100%; border-collapse: collapse;">
                        <tbody>
                            <tr>
                                <td style="padding:0.75rem; border-bottom:1px solid #e5e7eb; width:34%;"><strong>Severe pain with instability</strong></td>
                                <td style="padding:0.75rem; border-bottom:1px solid #e5e7eb;">Treat pain while simultaneously identifying the dangerous cause</td>
                            </tr>
                            <tr>
                                <td style="padding:0.75rem; border-bottom:1px solid #e5e7eb; width:34%;"><strong>Inflammatory or neuropathic pattern</strong></td>
                                <td style="padding:0.75rem; border-bottom:1px solid #e5e7eb;">Use multimodal therapy instead of opioid-only escalation</td>
                            </tr>
                            <tr>
                                <td style="padding:0.75rem; border-bottom:1px solid #e5e7eb; width:34%;"><strong>Oversedation or opioid risk</strong></td>
                                <td style="padding:0.75rem; border-bottom:1px solid #e5e7eb;">Reassess respiratory status, dosing, and safer alternatives</td>
                            </tr>
                        </tbody>
                    </table>
                    <table style="width:100%; border-collapse: collapse; margin-top: 1rem;">
                        <tbody>
                            <tr>
                                <td style="padding:0.75rem; border-bottom:1px solid #e5e7eb; width:34%;"><strong>red flag criteria</strong></td>
                                <td style="padding:0.75rem; border-bottom:1px solid #e5e7eb;">Escalate imaging, consultation, or resuscitation when the bedside picture suggests immediate risk.</td>
                            </tr>
                        </tbody>
                    </table>
                    <table style="width:100%; border-collapse: collapse; margin-top: 1rem;">
                        <tbody>
                            <tr>
                                <td style="padding:0.75rem; border-bottom:1px solid #e5e7eb; width:34%;"><strong>reassessment table</strong></td>
                                <td style="padding:0.75rem; border-bottom:1px solid #e5e7eb;">Repeat vitals, focused exam, and response to therapy before final disposition.</td>
                            </tr>
                        </tbody>
                    </table>
                </div>
<div class="nav-buttons">
                    <button class="btn btn-secondary" data-on-click="prevSlide()"><i class="fas fa-arrow-left"></i>
                        Previous</button>
                    <button class="btn btn-primary" data-on-click="showSlide(1)">Restart Course <i
                            class="fas fa-redo"></i></button>
                </div>
            </div>
        </div>
    </div>
    <?php renderLegacyCourseShellEnd(); ?>

    <script nonce="<?php echo $cspNonce; ?>">let currentSlide = 1;
        const totalSlides = 27;
        let currentQuestion = 0;

        const questions = [
            {
                question: "Which statement best reflects modern ED management of severe acute pain?",
                options: ["Follow the WHO ladder sequentially for every patient", "Avoid regional anesthesia in the emergency department", "Use syndrome-based multimodal analgesia with reassessment and opioids when indicated", "Reserve nonopioid analgesics only for discharge"],
                correct: 2,
                explanation: "Modern ED pain care is mechanism-based and multimodal. Severe pain may require opioids, low-dose ketamine, regional anesthesia, nonopioid analgesics, and rapid reassessment rather than a rigid step-ladder sequence."
            },
            {
                question: "Which medication class provides synergistic analgesia when combined with opioids?",
                options: ["Beta-blockers", "Acetaminophen", "Antihistamines", "Diuretics"],
                correct: 1,
                explanation: "Acetaminophen provides synergistic analgesia with opioids, allowing for opioid dose reduction while maintaining pain control. This is a cornerstone of multimodal analgesia."
            },
            {
                question: "Which statement best reflects current guidance for discharge opioid prescriptions for acute pain?",
                options: ["Always prescribe exactly 3-7 days", "Use extended-release opioids for convenience", "Prescribe the lowest effective dose of an immediate-release opioid for no longer than needed for severe pain", "Avoid follow-up once pain improves"],
                correct: 2,
                explanation: "Current CDC and ACEP guidance favors immediate-release opioids at the lowest effective dose for the shortest feasible duration based on the expected course of severe pain, not a rigid universal day limit."
            },
            {
                question: "In elderly patients with acute pain, what is the preferred first-line analgesic approach?",
                options: ["High-dose opioids due to tolerance", "Acetaminophen and NSAIDs as first-line", "Benzodiazepines for sedation and pain", "Avoid all analgesics due to side effects"],
                correct: 1,
                explanation: "Elderly patients should receive acetaminophen and NSAIDs as first-line therapy. Opioids should be used cautiously due to increased risk of delirium, falls, and respiratory depression."
            },
            {
                question: "Which type of pain is characterized by burning, tingling, and shooting sensations and responds best to anticonvulsants?",
                options: ["Somatic nociceptive pain", "Visceral nociceptive pain", "Neuropathic pain", "Inflammatory pain"],
                correct: 2,
                explanation: "Neuropathic pain is characterized by burning, tingling, and shooting sensations and responds best to anticonvulsants (gabapentin, pregabalin) and antidepressants rather than traditional analgesics."
            }
        ];

        function updateProgress() {
            const progressFill = document.querySelector('.progress-fill');
            const percentage = ((currentSlide - 1) / (totalSlides - 1)) * 100;
            progressFill.style.width = `${percentage}%`;
        }

        function showSlide(slideNumber) {
            if (window.EDU_SHELL_COURSE && typeof window.__EDU_SHELL_SHOW_SLIDE === 'function') {
                window.__EDU_SHELL_SHOW_SLIDE(slideNumber);
                return;
            }
            document.querySelectorAll('.slide').forEach(slide => slide.classList.remove('active'));
            const newSlide = document.getElementById(`slide${slideNumber}`);
            if (newSlide) {
                newSlide.classList.add('active');
                currentSlide = slideNumber;
                updateProgress();
                window.scrollTo({ top: 0, behavior: 'smooth' });
            }
        }

        function nextSlide() {
            if (window.EDU_SHELL_COURSE && typeof window.__EDU_SHELL_NEXT_SLIDE === 'function') {
                window.__EDU_SHELL_NEXT_SLIDE();
                return;
            }
            try {
                if (currentSlide < totalSlides) {
                    showSlide(currentSlide + 1);
                }
            } catch (error) {
                console.error('Error in nextSlide:', error);
                alert('Navigation error. Please refresh the page.');
            }
        }

        function prevSlide() {
            if (window.EDU_SHELL_COURSE && typeof window.__EDU_SHELL_PREV_SLIDE === 'function') {
                window.__EDU_SHELL_PREV_SLIDE();
                return;
            }
            if (currentSlide > 1) showSlide(currentSlide - 1);
        }

        function loadQuestion() {
            const q = questions[currentQuestion];
            document.getElementById('quizQuestionTitle').textContent = `Question ${currentQuestion + 1} of ${questions.length}`;
            document.getElementById('quizQuestion').textContent = q.question;
            const optionsDiv = document.getElementById('quizOptions');
            optionsDiv.innerHTML = '';
            q.options.forEach((opt, index) => {
                const div = document.createElement('div');
                div.className = 'quiz-option';
                div.innerHTML = `<span class="font-bold mr-3">${String.fromCharCode(65 + index)}.</span> <div>${opt}</div>`;
                div.onclick = () => selectAnswer(div, index, q.correct, q.explanation);
                optionsDiv.appendChild(div);
            });
            document.getElementById('quizExplanation').style.display = 'none';
            document.getElementById('nextBtn').style.display = 'none';
        }

        function selectAnswer(element, index, correctIndex, explanation) {
            const isCorrect = index === correctIndex;
            const options = document.querySelectorAll('.quiz-option');
            const explanationDiv = document.getElementById('quizExplanation');

            // Disable all options first
            options.forEach(opt => {
                opt.classList.add('disabled');
                opt.onclick = null;
            });

            element.classList.add('selected');

            // Create feedback message
            let feedbackHtml = '';
            if (isCorrect) {
                element.classList.add('correct');
                feedbackHtml = `<div class="mb-3 p-3 rounded-lg bg-green-100 border-l-4 border-green-500">
                    <h4 class="font-bold text-green-700 flex items-center gap-2">
                        <i class="fas fa-check-circle"></i> Correct!
                    </h4>
                    <p class="text-green-600 mt-1">Well done! You selected the right answer.</p>
                </div>`;
            } else {
                element.classList.add('incorrect');
                // Highlight the correct answer
                options[correctIndex].classList.add('correct');
                feedbackHtml = `<div class="mb-3 p-3 rounded-lg bg-red-100 border-l-4 border-red-500">
                    <h4 class="font-bold text-red-700 flex items-center gap-2">
                        <i class="fas fa-times-circle"></i> Incorrect
                    </h4>
                    <p class="text-red-600 mt-1">The correct answer is highlighted in green.</p>
                </div>`;
            }

            // Show feedback + explanation
            explanationDiv.innerHTML = feedbackHtml + `<div class="p-3 bg-blue-50 rounded-lg border-l-4 border-blue-500">
                <h4 class="font-bold text-blue-700">Explanation</h4>
                <p class="text-gray-700 mt-1">${explanation}</p>
            </div>`;
            explanationDiv.style.display = 'block';

            // Show next button
            document.getElementById('nextBtn').style.display = 'inline-flex';
            if (currentQuestion >= questions.length - 1) {
                document.getElementById('nextBtn').textContent = 'Finish Quiz';
            }
        }

        function nextQuizQuestion() {
            currentQuestion++;
            if (currentQuestion < questions.length) {
                // Go to next quiz slide (16, 17, 18, 19, 20)
                showSlide(15 + currentQuestion + 1);
            } else {
                // Quiz completed, go to completion slide (slide 21)
                showSlide(21);
            }
        }

        function startQuiz() {
            currentQuestion = 0;
            loadQuestion();
            showSlide(15);
        }

        function closeAuthorBox() {
            document.getElementById('author-box').style.display = 'none';
        }

        function showCopyrightInfo() {
            alert('© 2026 Emergency Medicine Education Platform\n\nAll content is for educational purposes only and is not intended as medical advice.\n\nCreated by AAliMD 🇸🇦\n\nReferences and guidelines cited are current as of March 30, 2026.');
        }

        function resetPresentation() {
            document.querySelectorAll('[id$="-details"]').forEach(container => container.innerHTML = '');
            const authorBox = document.getElementById('author-box');
            if (authorBox) authorBox.style.display = 'flex';
            showSlide(1);
        }

        function selectQuizAnswer(element, selectedIndex, questionNumber) {
            const correctAnswers = [2, 1, 2, 1, 2];
            const correctIndex = correctAnswers[questionNumber - 1];
            const options = element.parentElement.querySelectorAll('.quiz-option');
            const explanationDiv = document.getElementById(`quizExplanation${questionNumber}`);
            const nextBtn = document.getElementById(`nextBtn${questionNumber}`);
            const isCorrect = selectedIndex === correctIndex;

            element.classList.add('selected');
            options.forEach((opt) => {
                opt.classList.add('disabled');
                opt.onclick = null;
            });

            let feedbackHtml = '';
            if (isCorrect) {
                element.classList.add('correct');
                feedbackHtml = '<div class="mb-3 p-3 rounded-lg bg-green-100 border-l-4 border-green-500"><h4 class="font-bold text-green-700 flex items-center gap-2"><i class="fas fa-check-circle"></i> Correct!</h4><p class="text-green-600 mt-1">Well done! You selected the right answer.</p></div>';
            } else {
                element.classList.add('incorrect');
                if (options[correctIndex]) {
                    options[correctIndex].classList.add('correct');
                }
                feedbackHtml = '<div class="mb-3 p-3 rounded-lg bg-red-100 border-l-4 border-red-500"><h4 class="font-bold text-red-700 flex items-center gap-2"><i class="fas fa-times-circle"></i> Incorrect</h4><p class="text-red-600 mt-1">The correct answer is highlighted in green.</p></div>';
            }

            if (explanationDiv) {
                const originalContent = explanationDiv.dataset.originalContent || explanationDiv.innerHTML;
                explanationDiv.dataset.originalContent = originalContent;
                explanationDiv.innerHTML = feedbackHtml + originalContent;
                explanationDiv.style.display = 'block';
            }

            if (nextBtn) {
                nextBtn.style.display = 'inline-flex';
            }
        }

        function handleCourseCompletion() {
            // Get course ID from PHP variable
            let courseId = <?php echo (int) ($course_id ?? 0); ?>;
            const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') ||
                '<?php echo htmlspecialchars($_SESSION['csrf_token'] ?? '', ENT_QUOTES); ?>';

            // Validate course ID
            if (!courseId) {
                alert('Course ID not found. Please refresh the page and try again.');
                return;
            }

            // Validate CSRF token
            if (!csrfToken) {
                alert('Security token not found. Please refresh the page and try again.');
                return;
            }

            // Use the standardized completion function from script.js
            window.markCourseAsCompleted(courseId, csrfToken);
        }



        function showSuccessMessage(message) {
            alert("🎉 " + message + " \n\nYou can now view your progress in the dashboard!");
            setTimeout(() => {
                window.location.href = "../../student/courses.php";
            }, 2000);
        }

        document.addEventListener('DOMContentLoaded', () => {
            showSlide(1);
        });

        document.addEventListener('keydown', function (e) {
            if (window.EDU_SHELL_COURSE) {
                return;
            }
            // Don't interfere with input fields or textareas
            if (e.target.tagName === 'INPUT' || e.target.tagName === 'TEXTAREA' || e.target.isContentEditable) {
                return;
            }

            // Arrow keys for navigation
            if (e.key === 'ArrowRight' || e.key === 'ArrowDown') {
                e.preventDefault();
                nextSlide();
                return;
            }
            if (e.key === 'ArrowLeft' || e.key === 'ArrowUp') {
                e.preventDefault();
                prevSlide();
                return;
            }
            if (e.key === 'Home') {
                e.preventDefault();
                showSlide(1);
                return;
            }
            if (e.key === 'End') {
                e.preventDefault();
                showSlide(totalSlides);
                return;
            }

            // Copy protection
            if (e.ctrlKey || e.metaKey) {
                switch (e.key) {
                    case 'c':
                    case 'C':
                    case 's':
                    case 'S':
                    case 'u':
                    case 'U':
                        e.preventDefault();
                        alert('Copying content is disabled.');
                        break;
                }
            }
        });


    </script>
    <style>
        /* Responsive styles for mobile devices */
        @media (max-width: 768px) {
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

            .copyright-btn,
            .forum-btn,
            .home-btn {
                width: 45px !important;
                height: 45px !important;
                font-size: 1rem !important;
            }

            .copyright-btn {
                bottom: 120px !important;
            }

            .forum-btn {
                bottom: 65px !important;
            }

            .home-btn {
                bottom: 10px !important;
            }

            .complete-btn {
                width: 140px !important;
                height: 40px !important;
                font-size: 0.7rem !important;
                bottom: 10px !important;
            }
        }
    </style>

<!-- EDU_EVIDENCE_FOOTER: auto-updated clinical source trail -->
<section class="edu-evidence-footer" aria-label="Key evidence sources" style="max-width:56rem;margin:2rem auto;padding:1.25rem 1.5rem;border:1px solid #e5e7eb;border-radius:0.75rem;background:#f8fafc;">
  <h2 style="font-size:1.1rem;font-weight:700;color:#0f172a;margin:0 0 0.5rem 0;"><i class="fas fa-book-medical" aria-hidden="true"></i> Key Evidence Sources</h2>
  <p style="font-size:0.85rem;color:#475569;margin:0 0 0.75rem 0;">Primary guidelines and landmark sources for this module. Confirm local protocols and the newest society updates before practice change.</p>
  <ul style="margin:0;padding-left:1.1rem;font-size:0.9rem;color:#1e293b;">
    <li style="margin:0.35rem 0;"><a href="https://www.acep.org/patient-care/clinical-policies/" target="_blank" rel="noopener noreferrer" style="color:#1d4ed8;text-decoration:underline;">ACEP clinical policies and pain management resources</a></li>
    <li style="margin:0.35rem 0;"><a href="https://pubmed.ncbi.nlm.nih.gov/31813647/" target="_blank" rel="noopener noreferrer" style="color:#1d4ed8;text-decoration:underline;">Multimodal analgesia and opioid stewardship in the ED</a></li>
    <li style="margin:0.35rem 0;"><a href="https://www.cdc.gov/overdose-prevention/hcp/clinical-guidance/index.html" target="_blank" rel="noopener noreferrer" style="color:#1d4ed8;text-decoration:underline;">CDC clinical practice guideline for prescribing opioids (context for acute care stewardship)</a></li>
  </ul>
  <p style="font-size:0.75rem;color:#64748b;margin:0.75rem 0 0 0;">Evidence trail last reviewed: 2026-07 (portfolio quality pass). Educational content — not a substitute for clinical judgment.</p>
</section>

</body>

</html>
