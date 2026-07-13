<?php
/** @note PHP 8.4+ runtime target (EduBasic modernization) */
// Protect this course content
require_once __DIR__ . '/../../includes/course_auth.php';
require_once __DIR__ . '/../../includes/course_bookmarks.php';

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
$courseTitle = 'Mechanical Ventilation';
$courseSubtitle = 'Principles & Clinical Applications';
$courseId = (int) ($course_id ?? 0);
$authorName = 'AAliMD';
$courseYear = '2026';
$totalSlides = 29;
$estimatedMinutes = 24;
$backToCoursesUrl = rtrim(getBasePath(), '/') . '/student/courses.php';
$bookmarkConfig = [
    'enabled' => false,
    'toggleUrl' => '../../api/toggle_slide_bookmark.php',
    'listUrl' => '../../api/list_slide_bookmarks.php',
    'initialSlideIds' => [],
];

try {
    $currentUser = class_exists('SessionManager') ? SessionManager::getCurrentUser() : null;
    if ($currentUser && strtolower((string) ($currentUser['role'] ?? '')) === 'student') {
        $db = function_exists('getDB') ? getDB() : null;
        if ($db instanceof PDO && courseBookmarksTableExists($db) && $courseId > 0) {
            $bookmarkConfig['enabled'] = true;
            $bookmarkConfig['initialSlideIds'] = getCourseBookmarkIdsForCourse($db, (int) $currentUser['id'], $courseId);
        }
    }
} catch (Exception $e) {
    error_log('MV bookmark init failed: ' . $e->getMessage());
}
?><!DOCTYPE html>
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


    <!-- Font Awesome 6 -->
    <link rel="stylesheet" href="../../assets/vendor/fontawesome/css/all.min.css">
    <!-- Google Fonts -->
    <link rel="stylesheet" href="../../assets/css/site-fonts.css">
    <!-- Tailwind CSS -->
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
            --primary: #0f766e;
            --primary-dark: #115e59;
            --primary-light: #14b8a6;
            --primary-glow: rgba(20, 184, 166, 0.38);
            --secondary: #2563eb;
            --secondary-dark: #1d4ed8;
            --accent: #f97316;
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
            --slide-bg: linear-gradient(135deg, #eff6ff 0%, #ecfeff 50%, #fff7ed 100%);
            --course-id: <?php echo (int) $courseId; ?>;
        }

        /* Dark Mode Overrides */
        :is(html[data-theme="dark"], html.dark-mode, body.dark-mode, .dark-mode) {
            --primary: #2dd4bf;
            --primary-dark: #99f6e4;
            --primary-light: #0f766e;
            --primary-glow: rgba(45, 212, 191, 0.32);
            --secondary: #60a5fa;
            --secondary-dark: #93c5fd;
            --accent: #fb923c;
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
            --slide-bg: linear-gradient(135deg, #0f172a 0%, #111827 46%, #0f2d3a 100%);
            --course-id: <?php echo (int) $courseId; ?>;
        }
        
        /* Dark Mode Specific Styles */
        :is(html[data-theme="dark"], html.dark-mode, body.dark-mode, .dark-mode) .card, 
        :is(html[data-theme="dark"], html.dark-mode, body.dark-mode, .dark-mode) .icon-card {
            box-shadow: 0 10px 15px -3px rgba(0, 0, 0, 0.5);
            border-color: var(--card-border);
        }

        :is(html[data-theme="dark"], html.dark-mode, body.dark-mode, .dark-mode) .header {
            background: linear-gradient(135deg, #0f172a 0%, #115e59 52%, #1d4ed8 100%);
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

        body[data-course-shell] {
            background:
                radial-gradient(circle at top left, rgba(20, 184, 166, 0.14), transparent 30%),
                radial-gradient(circle at top right, rgba(37, 99, 235, 0.12), transparent 28%),
                var(--slide-bg);
        }

        body[data-course-shell]:is(html[data-theme="dark"], html.dark-mode, body.dark-mode, .dark-mode) {
            background:
                radial-gradient(circle at top left, rgba(45, 212, 191, 0.12), transparent 32%),
                radial-gradient(circle at top right, rgba(96, 165, 250, 0.12), transparent 30%),
                var(--slide-bg);
        }

        body[data-course-shell] .course-shell-drawer__title,
        body[data-course-shell] .course-shell-topbar__title {
            color: var(--primary-dark);
        }

        body[data-course-shell] .course-shell-chip i,
        body[data-course-shell] .course-shell-drawer__item-kind {
            color: var(--secondary);
        }



        /* Theme Toggle Button */
        /* Floating only — shell topbar uses .course-shell-theme-btn */
        .theme-toggle-btn:not(.course-shell-theme-btn) {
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
            box-shadow: 0 4px 6px rgba(0,0,0,0.1);
            transition: all 0.3s ease;
            color: var(--gray-700);
        }

        :is(html[data-theme="dark"], html.dark-mode, body.dark-mode, .dark-mode) /* Floating only — shell topbar uses .course-shell-theme-btn */
        .theme-toggle-btn:not(.course-shell-theme-btn) {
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
            box-shadow: 0 4px 6px rgba(0,0,0,0.1);
            transition: all 0.3s ease;
            color: var(--gray-700);
        }

        .theme-toggle-btn:hover {
            transform: rotate(15deg) scale(1.1);
        }


        /* =====================================================
           BASE & TYPOGRAPHY
           ===================================================== */
        * {
            box-sizing: border-box;
        }

        html {
            scroll-behavior: smooth;
        }

        body {
            font-family: 'Inter', -apple-system, BlinkMacSystemFont, sans-serif;
            background: var(--slide-bg);
            color: var(--text-main);
            -webkit-font-smoothing: antialiased;
            -moz-osx-font-smoothing: grayscale;
            -webkit-user-select: none;
            -moz-user-select: none;
            user-select: none;
            min-height: 100vh;
        }

        /* =====================================================
           SLIDE SYSTEM
           ===================================================== */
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
            -webkit-backdrop-filter: blur(20px);
            border-radius: 24px;
            box-shadow:
                0 25px 50px -12px rgba(0, 0, 0, 0.1),
                0 0 0 1px rgba(255, 255, 255, 0.5),
                inset 0 1px 0 rgba(255, 255, 255, 0.8);
            overflow: hidden;
            border: 1px solid var(--card-border);
}

        /* =====================================================
           HEADER - GRADIENT HERO
           ===================================================== */
        .header {
            background: linear-gradient(135deg, var(--primary) 0%, var(--secondary) 50%, var(--accent) 100%);
            background-size: 200% 200%;
            animation: gradientShift 8s ease infinite;
            color: white;
            padding: 3rem 2.5rem;
            text-align: center;
            position: relative;
            overflow: hidden;
        }

        .header::before {
            content: '';
            position: absolute;
            top: -50%;
            left: -50%;
            width: 200%;
            height: 200%;
            background: radial-gradient(circle, rgba(255, 255, 255, 0.1) 0%, transparent 50%);
            animation: shimmer 3s linear infinite;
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

        @keyframes shimmer {
            0% {
                transform: rotate(0deg);
            }

            100% {
                transform: rotate(360deg);
            }
        }

        .header h1 {
            font-size: clamp(1.75rem, 5vw, 2.5rem);
            font-weight: 800;
            margin-bottom: 0.5rem;
            position: relative;
            text-shadow: 0 2px 10px rgba(0, 0, 0, 0.2);
        }

        .header p {
            font-size: clamp(0.95rem, 2.5vw, 1.15rem);
            opacity: 0.95;
            position: relative;
        }

        /* =====================================================
           CONTENT AREA
           ===================================================== */
        .content {
            padding: clamp(1.5rem, 5vw, 2.5rem);
        }

        .section-title {
            color: var(--primary-dark);
            font-size: clamp(1.25rem, 3.5vw, 1.75rem);
            margin-bottom: 1.25rem;
            font-weight: 700;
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

        /* =====================================================
           PREMIUM BUTTONS
           ===================================================== */
        .btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 0.5rem;
            padding: 0.875rem 1.75rem;
            font-size: 0.95rem;
            font-weight: 600;
            border-radius: 12px;
            border: none;
            cursor: pointer;
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            position: relative;
            overflow: hidden;
        }

        .btn::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.3), transparent);
            transition: left 0.5s;
        }

        .btn:hover::before {
            left: 100%;
        }

        /* Primary Button - Gradient with Glow */
        .btn-primary {
            background: linear-gradient(135deg, var(--primary) 0%, var(--primary-dark) 100%);
            color: white;
            box-shadow:
                0 4px 15px var(--primary-glow),
                0 1px 3px rgba(0, 0, 0, 0.1);
        }

        .btn-primary:hover {
            transform: translateY(-2px);
            box-shadow:
                0 8px 25px var(--primary-glow),
                0 4px 10px rgba(0, 0, 0, 0.15);
        }

        .btn-primary:active {
            transform: translateY(0);
        }

        /* Secondary Button - Outlined with Fill on Hover */
        .btn-secondary {
            background: white;
            color: var(--gray-700);
            border: 2px solid var(--gray-200);
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.05);
        }

        .btn-secondary:hover {
            background: var(--gray-50);
            border-color: var(--primary-light);
            color: var(--primary-dark);
            transform: translateY(-2px);
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
        }

        /* Success Button - For Completion */
        .btn-success {
            background: linear-gradient(135deg, var(--success) 0%, var(--success-dark) 100%);
            color: white;
            box-shadow: 0 4px 15px rgba(16, 185, 129, 0.4);
        }

        .btn-success:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 25px rgba(16, 185, 129, 0.5);
        }

        /* Navigation Row */
        .nav-buttons {
            display: flex;
            flex-wrap: wrap;
            gap: 1rem;
            justify-content: space-between;
            margin-top: 2rem;
            padding-top: 1.5rem;
            border-top: 1px solid var(--gray-200);
        }

        /* =====================================================
           PROGRESS BAR - PREMIUM
           ===================================================== */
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
            background-size: 200% 100%;
            animation: progressGlow 2s ease infinite;
            width: 0%;
            transition: width 0.4s ease;
            border-radius: 0 4px 4px 0;
            box-shadow: 0 0 10px var(--primary-glow);
        }

        @keyframes progressGlow {

            0%,
            100% {
                background-position: 0% 50%;
            }

            50% {
                background-position: 100% 50%;
            }
        }

        /* =====================================================
           CARDS & HIGHLIGHTS
           ===================================================== */
        .card {
            background: var(--card-bg);
            border-radius: 16px;
            padding: 1.5rem;
            border: 1px solid var(--card-border);
            transition: all 0.3s ease;
        }

        .card:hover {
            transform: translateY(-4px);
            box-shadow: 0 20px 40px -15px rgba(0, 0, 0, 0.1);
            border-color: var(--primary-light);
        }

        .icon-card {
            background: var(--card-bg);
            border-radius: 16px;
            padding: 1.75rem;
            text-align: center;
            border: 1px solid var(--card-border);
            cursor: pointer;
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        }

        .icon-card:hover {
            transform: translateY(-6px) scale(1.02);
            box-shadow:
                0 20px 40px -15px var(--primary-glow),
                0 0 0 2px var(--primary-light);
            border-color: transparent;
        }

        .icon-card i {
            font-size: 2.5rem;
            margin-bottom: 1rem;
            background: linear-gradient(135deg, var(--primary), var(--secondary));
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }

        .icon-card h3 {
            font-weight: 700;
            font-size: 1.1rem;
            color: var(--gray-800);
            margin-bottom: 0.5rem;
        }

        .icon-card p {
            font-size: 0.875rem;
            color: var(--gray-600);
        }

        .highlight-box {
            background: linear-gradient(135deg, #eff6ff 0%, #f0f9ff 100%);
            border-left: 4px solid var(--primary);
            padding: 1.25rem 1.5rem;
            border-radius: 0 12px 12px 0;
            margin: 1.5rem 0;
        }

        .highlight-box.warning {
            background: linear-gradient(135deg, #fef3c7 0%, #fffbeb 100%);
            border-left-color: var(--warning);
        }

        .highlight-box.success {
            background: linear-gradient(135deg, #d1fae5 0%, #ecfdf5 100%);
            border-left-color: var(--success);
        }

        .highlight-box.danger {
            background: linear-gradient(135deg, #fee2e2 0%, #fef2f2 100%);
            border-left-color: var(--danger);
        }

        /* =====================================================
           QUIZ STYLES - PREMIUM
           ===================================================== */
        .quiz-option {
            background: white;
            padding: 1rem 1.25rem;
            margin: 0.75rem 0;
            border-radius: 12px;
            cursor: pointer;
            transition: all 0.3s ease;
            border: 2px solid var(--gray-200);
            display: flex;
            align-items: center;
            gap: 0.75rem;
        }

        .quiz-option:hover:not(.disabled) {
            border-color: var(--primary);
            background: var(--gray-50);
            transform: translateX(4px);
        }

        .quiz-option.selected.correct {
            background: linear-gradient(135deg, #d1fae5 0%, #ecfdf5 100%);
            border-color: var(--success);
            color: #065f46;
        }

        .quiz-option.selected.incorrect {
            background: linear-gradient(135deg, #fee2e2 0%, #fef2f2 100%);
            border-color: var(--danger);
            color: #991b1b;
        }

        .quiz-option.disabled {
            pointer-events: none;
            opacity: 0.8;
        }

        .quiz-option .option-letter {
            width: 32px;
            height: 32px;
            border-radius: 8px;
            background: var(--gray-100);
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: 700;
            font-size: 0.875rem;
            color: var(--gray-600);
            flex-shrink: 0;
        }

        .quiz-option:hover .option-letter {
            background: var(--primary);
            color: white;
        }

        .quiz-option.selected.correct .option-letter {
            background: var(--success);
            color: white;
        }

        .quiz-option.selected.incorrect .option-letter {
            background: var(--danger);
            color: white;
        }

        .quiz-explanation {
            display: none;
            margin-top: 1.5rem;
            padding: 1.25rem;
            background: linear-gradient(135deg, #eff6ff 0%, #f0f9ff 100%);
            border-radius: 12px;
            border-left: 4px solid var(--primary);
            animation: fadeIn 0.5s ease;
        }

        /* Complete Button - Compact */
        .complete-btn {
            position: fixed;
            bottom: 24px;
            left: 50%;
            transform: translateX(-50%);
            background: linear-gradient(135deg, var(--success), var(--success-dark));
            color: white;
            padding: 0.6rem 1.25rem;
            border-radius: 50px;
            font-size: 0.8rem;
            font-weight: 700;
            border: none;
            cursor: pointer;
            z-index: 1002;
            display: flex;
            align-items: center;
            gap: 0.4rem;
            box-shadow:
                0 6px 20px rgba(16, 185, 129, 0.4),
                0 0 0 2px rgba(255, 255, 255, 0.3);
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        .complete-btn::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.3), transparent);
            animation: completeShine 3s infinite;
        }

        @keyframes completeShine {
            0% {
                left: -100%;
            }

            50%,
            100% {
                left: 100%;
            }
        }

        .complete-btn:hover {
            transform: translateX(-50%) translateY(-3px) scale(1.05);
            box-shadow:
                0 15px 40px rgba(16, 185, 129, 0.5),
                0 0 0 4px rgba(255, 255, 255, 0.4);
        }

        .complete-btn:disabled {
            background: linear-gradient(135deg, #9ca3af, #6b7280);
            cursor: not-allowed;
            opacity: 0.7;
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
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.2);
            transition: all 0.3s ease;
            z-index: 1002;
            text-decoration: none;
        }

        .home-btn:hover {
            background: var(--secondary);
            transform: scale(1.1);
            box-shadow: 0 4px 12px rgba(59, 130, 246, 0.4);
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
        }

        .forum-btn:hover {
            background: var(--secondary);
            transform: scale(1.1);
            box-shadow: 0 4px 12px rgba(59, 130, 246, 0.4);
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
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.2);
            transition: all 0.3s ease;
            z-index: 1002;
            text-decoration: none;
        }

        .home-btn:hover {
            background: var(--secondary);
            transform: scale(1.1);
            box-shadow: 0 4px 12px rgba(59, 130, 246, 0.4);
        }

        /* Author Box - Minimal & Elegant */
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

        .author-box button {
            background: none;
            border: none;
            color: var(--gray-400);
            cursor: pointer;
            padding: 0;
            font-size: 1.1rem;
            line-height: 1;
            transition: color 0.2s;
        }

        .author-box button:hover {
            color: var(--gray-600);
        }

        /* =====================================================
           ANIMATIONS
           ===================================================== */
        @keyframes fadeIn {
            from {
                opacity: 0;
                transform: translateY(10px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        @keyframes pulse {

            0%,
            100% {
                opacity: 1;
                transform: scale(1);
            }

            50% {
                opacity: 0.8;
                transform: scale(1.05);
            }
        }

        .pulse {
            animation: pulse 2s infinite ease-in-out;
        }

        /* =====================================================
           RESPONSIVE
           ===================================================== */
        @media (max-width: 768px) {
            .slide {
                padding: 1rem 0.75rem 5rem;
            }

            .container {
                border-radius: 20px;
                border: 1px solid var(--card-border);
}

            .header {
                padding: 2rem 1.5rem;
            }

            .content {
                padding: 1.25rem;
            }

            .btn {
                width: 100%;
                justify-content: center;
                min-height: 52px;
                padding: 1rem;
            }

            .nav-buttons {
                flex-direction: column;
                gap: 0.75rem;
            }

            .nav-buttons .btn-secondary {
                order: 2;
            }

            .nav-buttons .btn-primary {
                order: 1;
            }


            .complete-btn {
                bottom: 16px;
                padding: 0.75rem 1.5rem;
                font-size: 0.8rem;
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

            .icon-card {
                padding: 1.25rem;
                min-height: 120px;
            }

            .quiz-option {
                padding: 1rem;
                min-height: 56px;
            }
        }

        /* Grid System */
        .grid-2 {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
            gap: 1.5rem;
        }

        .grid-3 {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
            gap: 1.25rem;
        }

        .grid-4 {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(180px, 1fr));
            gap: 1rem;
        }

        /* Utility Classes */
        .text-center {
            text-align: center;
        }

        .mt-4 {
            margin-top: 1rem;
        }

        .mt-6 {
            margin-top: 1.5rem;
        }

        .mt-8 {
            margin-top: 2rem;
        }

        .mb-4 {
            margin-bottom: 1rem;
        }

        .mb-6 {
            margin-bottom: 1.5rem;
        }

        .space-y-3>*+* {
            margin-top: 0.75rem;
        }

        .space-y-4>*+* {
            margin-top: 1rem;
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
        (function() {
            const savedTheme = localStorage.getItem('theme');
            if (savedTheme === 'dark') {
                document.documentElement.classList.add('dark-mode');
            }
        })();
        let totalSlides = <?php echo (int) $totalSlides; ?>;
        let slides; // Will be populated when DOM loads

        // Keyboard Navigation
        document.addEventListener('keydown', function (e) {
            if (window.EDU_SHELL_COURSE) {
                return;
            }

            if (['INPUT', 'TEXTAREA'].includes(e.target.tagName) || e.target.isContentEditable) return;

            switch (e.key) {
                case 'ArrowRight': case 'ArrowDown': e.preventDefault(); nextSlide(); break;
                case 'ArrowLeft': case 'ArrowUp': e.preventDefault(); prevSlide(); break;
                case 'Home': e.preventDefault(); showSlide(1); break;
                case 'End': e.preventDefault(); showSlide(totalSlides); break;
            }

            // Enhanced copy protection
            if (e.ctrlKey || e.metaKey) {
                switch (e.key) {
                    case 'c': case 'C':
                    case 'x': case 'X':
                    case 'v': case 'V':
                    case 'a': case 'A':
                    case 's': case 'S':
                    case 'p': case 'P':
                    case 'u': case 'U':
                    case 'i': case 'I':
                    case 'j': case 'J':
                    case 'k': case 'K':
                        e.preventDefault();
                        alert('Copying content is disabled.');
                        break;
                }
            }

            // Additional protections
            if (e.key === 'F12' || (e.ctrlKey && e.shiftKey && e.key === 'I') ||
                (e.ctrlKey && e.shiftKey && e.key === 'J') ||
                (e.ctrlKey && e.shiftKey && e.key === 'C')) {
                e.preventDefault();
                alert('Developer tools access is disabled.');
            }

            // Disable right-click context menu
            if (e.button === 2) {
                e.preventDefault();
                alert('Right-click context menu is disabled.');
            }
        });

        // Disable right-click context menu
        document.addEventListener('contextmenu', function (e) {
            e.preventDefault();
            if (window.EDU_SHELL_COURSE) {
                return;
            }
            alert('Right-click context menu is disabled.');
        });

        function closeAuthorBox() {
            document.getElementById('author-box').style.display = 'none';
        }

        function showCopyrightInfo() {
            alert('© 2026 Emergency Medicine Education Platform\n\nAll content is for educational purposes only and is not intended as medical advice.\n\nCreated by AAliMD 🇸🇦\n\nReferences and guidelines cited are current as of 2026.');
        }

        function handleCourseCompletion() {

            const courseId = <?php echo $courseId; ?>;
            const csrfToken = '<?php echo htmlspecialchars($_SESSION['csrf_token'] ?? '', ENT_QUOTES); ?>';
            if (!courseId || !csrfToken) {
                alert('Missing course info. Please refresh the page.');
                return;
            }
            window.markCourseAsCompleted(courseId, csrfToken);
        }
    </script>

    <div class="course-shell-app" data-course-shell-app data-total-slides="<?php echo (int) $totalSlides; ?>">
        <aside class="course-shell-drawer" id="course-shell-drawer" aria-label="Course map" aria-hidden="true">
            <div class="course-shell-drawer__header">
                <p class="course-shell-drawer__eyebrow">Course Map</p>
                <h2 class="course-shell-drawer__title"><?php echo htmlspecialchars($courseTitle, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8'); ?></h2>
                <p class="course-shell-drawer__subtitle"><?php echo htmlspecialchars($courseSubtitle, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8'); ?></p>
                <div class="course-shell-drawer__meta">
                    <span class="course-shell-chip" data-shell-meta="time">
                        <i class="far fa-clock"></i>
                        <span>Estimated <?php echo (int) $estimatedMinutes; ?> min</span>
                    </span>
                    <span class="course-shell-chip course-shell-chip--accent" data-shell-meta="progress">
                        <i class="fas fa-route"></i>
                        <span><?php echo (int) $totalSlides; ?> stops</span>
                    </span>
                </div>
            </div>
            <nav class="course-shell-drawer__nav" id="course-shell-drawer-nav" aria-label="Course sections"></nav>
        </aside>

        <button type="button" class="course-shell-backdrop" id="course-shell-backdrop" aria-hidden="true" hidden tabindex="-1"></button>

        <div class="course-shell-main">
            <header class="course-shell-topbar" id="course-shell-topbar">
                <div class="course-shell-topbar__cluster">
                    <button
                        type="button"
                        class="course-shell-icon-btn"
                        id="course-shell-drawer-toggle"
                        aria-label="Open course map"
                        aria-controls="course-shell-drawer"
                        aria-expanded="false"
                    >
                        <i class="fas fa-bars"></i>
                    </button>
                    <a href="<?php echo htmlspecialchars($backToCoursesUrl, ENT_QUOTES); ?>" class="course-shell-back-link">
                        <i class="fas fa-arrow-left"></i>
                        <span>Back to Courses</span>
                    </a>
                </div>

                <div class="course-shell-topbar__center">
                    <p class="course-shell-topbar__eyebrow"><?php echo htmlspecialchars(function_exists('getAppLearningName') ? getAppLearningName() : 'EM Edu Learning', ENT_QUOTES); ?></p>
                    <h1 class="course-shell-topbar__title"><?php echo htmlspecialchars($courseTitle, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8'); ?></h1>
                    <p class="course-shell-topbar__section" id="course-shell-current-label" aria-live="polite" aria-atomic="true">Start Here</p>
                </div>

                <div class="course-shell-topbar__cluster course-shell-topbar__cluster--meta">
                    <span class="course-shell-chip" data-shell-meta="time">
                        <i class="far fa-clock"></i>
                        <span id="course-shell-time-label">Estimated <?php echo (int) $estimatedMinutes; ?> min</span>
                    </span>
                    <span class="course-shell-chip course-shell-chip--accent" data-shell-meta="progress">
                        <i class="fas fa-signal"></i>
                        <span id="course-shell-progress-label">1 / <?php echo (int) $totalSlides; ?></span>
                    </span>
                    <?php if ($bookmarkConfig['enabled']): ?>
                        <button
                            type="button"
                            class="course-shell-bookmark-btn"
                            id="course-shell-bookmark-toggle"
                            aria-pressed="false"
                            aria-label="Save current slide"
                        >
                            <i class="far fa-bookmark"></i>
                            <span>Save Slide</span>
                        </button>
                    <?php endif; ?>
                    <button type="button" class="course-shell-focus-btn" id="course-shell-focus-toggle" aria-pressed="false">
                        <i class="fas fa-expand"></i>
                        <span>Focus</span>
                    </button>
                                    <button
                        type="button"
                        class="theme-toggle-btn course-shell-theme-btn course-shell-icon-btn"
                        id="course-shell-theme-toggle"
                        aria-label="Switch to dark mode"
                        title="Switch to dark mode"
                    >
                        <i class="fas fa-moon" aria-hidden="true"></i>
                    </button>
</div>
            </header>

            <p class="course-shell-sr-only" id="course-shell-announcer" aria-live="polite" aria-atomic="true"></p>

            <main class="course-shell-stage" id="course-shell-stage">
                <!-- Progress Bar -->
                <div class="progress-bar">
                    <div class="progress-fill" id="progress-fill"></div>
                </div>

    <!-- =====================================================
         SLIDE 1: HERO / INTRODUCTION
         ===================================================== -->
    
    <!-- Theme Toggle -->

    <div class="slide active" id="slide1">
        <div class="container">
            <div class="header">
                <h1><i class="fas fa-lungs pulse"></i> <?php echo htmlspecialchars($courseTitle, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8'); ?></h1>
                <p><?php echo htmlspecialchars($courseSubtitle, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8'); ?> | <?php echo $courseYear; ?> Edition</p>
            </div>
            <div class="content">
                <h2 class="section-title">Welcome to Mechanical Ventilation</h2>
                <p class="mb-6" style="font-size: 1.1rem; color: var(--gray-600); line-height: 1.7;">
                    Mechanical ventilation is a cornerstone of critical care medicine. This course will equip you with
                    the essential knowledge and skills needed to understand, initiate, and manage mechanical ventilation
                    in critically ill patients.
                </p>

                <div class="grid-2 mt-6">
                    <div class="icon-card">
                        <i class="fas fa-lungs"></i>
                        <h3><?php echo (int) ($totalSlides - 6); ?> Learning Slides</h3>
                        <p>Bedside-focused coverage from setup to liberation</p>
                    </div>
                    <div class="icon-card">
                        <i class="fas fa-brain"></i>
                        <h3>5 Quiz Questions</h3>
                        <p>Test your understanding of key concepts</p>
                    </div>
                </div>

                <div class="nav-buttons">
                    <div></div>
                    <button class="btn btn-primary" data-on-click="nextSlide()">
                        Start Learning <i class="fas fa-arrow-right"></i>
                    </button>
                </div>
            </div>
        </div>
    </div>

    <!-- =====================================================
         SLIDE 2: LEARNING OBJECTIVES
         ===================================================== -->
    <div class="slide" id="slide2">
        <div class="container">
            <div class="header">
                <h1><i class="fas fa-bullseye"></i> Learning Objectives</h1>
                <p>What You'll Master</p>
            </div>
            <div class="content">
                <div class="grid-2">
                    <div class="card">
                        <h3 style="font-weight: 700; color: var(--primary-dark); margin-bottom: 1rem;">
                            <i class="fas fa-lightbulb" style="color: var(--warning);"></i> Knowledge Goals
                        </h3>
                        <ul class="space-y-3" style="list-style: none; padding: 0;">
                            <li>✓ Understand basic principles of mechanical ventilation</li>
                            <li>✓ Recognize indications for mechanical ventilation</li>
                            <li>✓ Identify different ventilation modes and their applications</li>
                            <li>✓ Comprehend ventilator settings and their physiological effects</li>
                        </ul>
                    </div>
                    <div class="card">
                        <h3 style="font-weight: 700; color: var(--success-dark); margin-bottom: 1rem;">
                            <i class="fas fa-hand-holding-medical" style="color: var(--success);"></i> Skill Goals
                        </h3>
                        <ul class="space-y-3" style="list-style: none; padding: 0;">
                            <li>✓ Initial ventilator setup and patient assessment</li>
                            <li>✓ Interpretation of ventilator parameters and waveforms</li>
                            <li>✓ Management of ventilator complications</li>
                            <li>✓ Weaning strategies and extubation criteria</li>
                        </ul>
                    </div>
                </div>

                <div class="nav-buttons">
                    <button class="btn btn-secondary" data-on-click="prevSlide()">
                        <i class="fas fa-arrow-left"></i> Previous
                    </button>
                    <button class="btn btn-primary" data-on-click="nextSlide()">
                        Continue <i class="fas fa-arrow-right"></i>
                    </button>
                </div>
            </div>
        </div>
    </div>

    <!-- =====================================================
         SLIDE 3: BASIC PHYSIOLOGY
         ===================================================== -->
    <div class="slide" id="slide3">
        <div class="container">
            <div class="header">
                <h1><i class="fas fa-heartbeat"></i> Respiratory Physiology</h1>
                <p>Understanding the Basics</p>
            </div>
            <div class="content">
                <h2 class="section-title">The Respiratory System</h2>

                <p class="mb-6" style="font-size: 1.05rem; color: var(--gray-700); line-height: 1.7;">
                    Normal respiration involves the coordinated function of the respiratory center in the brainstem,
                    peripheral nerves, respiratory muscles, and lungs. Mechanical ventilation supports or replaces these
                    functions when they fail.
                </p>

                <div class="grid-2">
                    <div class="card">
                        <h3 style="font-weight: 700; color: var(--primary-dark); margin-bottom: 1rem;">
                            <i class="fas fa-lungs" style="color: var(--primary);"></i> Key Components
                        </h3>
                        <ul class="space-y-3" style="list-style: none; padding: 0;">
                            <li>• <strong>Respiratory Center:</strong> Medulla oblongata controls breathing</li>
                            <li>• <strong>Peripheral Nerves:</strong> Phrenic nerve to diaphragm</li>
                            <li>• <strong>Respiratory Muscles:</strong> Diaphragm, intercostals</li>
                            <li>• <strong>Lung Tissue:</strong> Alveoli for gas exchange</li>
                        </ul>
                    </div>
                    <div class="card">
                        <h3 style="font-weight: 700; color: var(--secondary-dark); margin-bottom: 1rem;">
                            <i class="fas fa-wind" style="color: var(--secondary);"></i> Gas Exchange
                        </h3>
                        <ul class="space-y-3" style="list-style: none; padding: 0;">
                            <li>• <strong>Oxygenation:</strong> O2 from alveoli to blood</li>
                            <li>• <strong>Ventilation:</strong> CO2 removal from blood</li>
                            <li>• <strong>Diffusion:</strong> Across alveolar-capillary membrane</li>
                            <li>• <strong>Perfusion:</strong> Blood flow through pulmonary capillaries</li>
                        </ul>
                    </div>
                </div>

                <div class="highlight-box">
                    <h4 style="font-weight: 700; margin-bottom: 0.5rem;">
                        <i class="fas fa-star" style="color: var(--warning);"></i> Key Concept: V/Q Ratio
                    </h4>
                    <p style="margin: 0;">Ventilation (V) to perfusion (Q) ratio is crucial for optimal gas exchange.
                        Normal V/Q ratio is approximately 1.0. Abnormal ratios lead to hypoxia or hypercapnia.</p>
                </div>

                <div class="nav-buttons">
                    <button class="btn btn-secondary" data-on-click="prevSlide()">
                        <i class="fas fa-arrow-left"></i> Previous
                    </button>
                    <button class="btn btn-primary" data-on-click="nextSlide()">
                        Next <i class="fas fa-arrow-right"></i>
                    </button>
                </div>
            </div>
        </div>
    </div>

    <!-- =====================================================
         SLIDE 4: INDICATIONS FOR MV
         ===================================================== -->
    <div class="slide" id="slide4">
        <div class="container">
            <div class="header">
                <h1><i class="fas fa-stethoscope"></i> Indications for Ventilation</h1>
                <p>When to Initiate Mechanical Support</p>
            </div>
            <div class="content">
                <h2 class="section-title">Clinical Indications</h2>

                <p class="mb-6" style="font-size: 1.05rem; color: var(--gray-700); line-height: 1.7;">
                    Mechanical ventilation is indicated when a patient's respiratory system can no longer maintain
                    adequate gas exchange or when respiratory muscles are unable to provide sufficient ventilation.
                </p>

                <div class="grid-2">
                    <div class="card">
                        <h3 style="font-weight: 700; color: var(--danger); margin-bottom: 1rem;">
                            <i class="fas fa-exclamation-triangle" style="color: var(--danger);"></i> Acute Respiratory
                            Failure
                        </h3>
                        <ul class="space-y-3" style="list-style: none; padding: 0;">
                            <li>• <strong>Hypoxemic Respiratory Failure:</strong> PaO2 &lt; 60 mmHg on high FiO2</li>
                            <li>• <strong>Hypercapnic Respiratory Failure:</strong> PaCO2 > 45 mmHg with acidosis</li>
                            <li>• <strong>Acute Respiratory Distress Syndrome (ARDS)</strong></li>
                            <li>• <strong>Pneumonia with respiratory failure</strong></li>
                        </ul>
                    </div>
                    <div class="card">
                        <h3 style="font-weight: 700; color: var(--warning); margin-bottom: 1rem;">
                            <i class="fas fa-brain" style="color: var(--warning);"></i> Neurological Indications
                        </h3>
                        <ul class="space-y-3" style="list-style: none; padding: 0;">
                            <li>• <strong>Coma or altered mental status</strong> with airway compromise</li>
                            <li>• <strong>Status epilepticus</strong> requiring sedation</li>
                            <li>• <strong>Traumatic brain injury</strong> with decreased consciousness</li>
                            <li>• <strong>Drug overdose</strong> with respiratory depression</li>
                        </ul>
                    </div>
                </div>

                <div class="highlight-box warning">
                    <h4 style="font-weight: 700; margin-bottom: 0.5rem;">
                        <i class="fas fa-clock" style="color: var(--warning);"></i> Timing is Critical
                    </h4>
                    <p style="margin: 0;">Early intubation in the operating room is safer than emergent intubation in
                        the ICU. Don't wait for complete decompensation.</p>
                </div>

                <div class="nav-buttons">
                    <button class="btn btn-secondary" data-on-click="prevSlide()">
                        <i class="fas fa-arrow-left"></i> Previous
                    </button>
                    <button class="btn btn-primary" data-on-click="nextSlide()">
                        Next <i class="fas fa-arrow-right"></i>
                    </button>
                </div>
            </div>
        </div>
    </div>

    <!-- =====================================================
         SLIDE 5: VENTILATOR MODES
         ===================================================== -->
    <div class="slide" id="slide5">
        <div class="container">
            <div class="header">
                <h1><i class="fas fa-cogs"></i> Ventilator Modes</h1>
                <p>Understanding Different Approaches</p>
            </div>
            <div class="content">
                <h2 class="section-title">Common Ventilation Modes</h2>

                <div class="grid-2">
                    <div class="card">
                        <h3 style="font-weight: 700; color: var(--primary-dark); margin-bottom: 1rem;">
                            <i class="fas fa-volume-up" style="color: var(--primary);"></i> Volume-Controlled
                            Ventilation
                        </h3>
                        <ul class="space-y-3" style="list-style: none; padding: 0;">
                            <li>• <strong>VCV:</strong> Delivers preset tidal volume</li>
                            <li>• <strong>Pressure varies</strong> based on lung compliance</li>
                            <li>• <strong>Guaranteed tidal volume delivery</strong></li>
                            <li>• <strong>Used for:</strong> ARDS, stable patients</li>
                        </ul>
                    </div>
                    <div class="card">
                        <h3 style="font-weight: 700; color: var(--secondary-dark); margin-bottom: 1rem;">
                            <i class="fas fa-tachometer-alt" style="color: var(--secondary);"></i> Pressure-Controlled
                            Ventilation
                        </h3>
                        <ul class="space-y-3" style="list-style: none; padding: 0;">
                            <li>• <strong>PCV:</strong> Delivers preset pressure</li>
                            <li>• <strong>Volume varies</strong> based on compliance</li>
                            <li>• <strong>Better distribution</strong> in heterogeneous lungs</li>
                            <li>• <strong>Used for:</strong> ARDS, protective ventilation</li>
                        </ul>
                    </div>
                </div>

                <div class="mt-6">
                    <h3 style="font-weight: 700; color: var(--accent); margin-bottom: 1rem;">
                        <i class="fas fa-adjust" style="color: var(--accent);"></i> Advanced Modes
                    </h3>
                    <div class="grid-3">
                        <div class="card" style="font-size: 0.9rem;">
                            <strong>Assist-Control (A/C)</strong><br>
                            Every breath assisted or controlled
                        </div>
                        <div class="card" style="font-size: 0.9rem;">
                            <strong>SIMV</strong><br>
                            Synchronized mandatory + spontaneous breaths
                        </div>
                        <div class="card" style="font-size: 0.9rem;">
                            <strong>CPAP/PSV</strong><br>
                            Continuous positive pressure + pressure support
                        </div>
                    </div>
                </div>

                <div class="highlight-box">
                    <h4 style="font-weight: 700; margin-bottom: 0.5rem;">
                        <i class="fas fa-star" style="color: var(--warning);"></i> Key Concept: Trigger Variables
                    </h4>
                    <p style="margin: 0;">Modern ventilators trigger based on flow, pressure, or volume. Patient effort
                        must exceed trigger threshold to initiate a breath.</p>
                </div>

                <div class="nav-buttons">
                    <button class="btn btn-secondary" data-on-click="prevSlide()">
                        <i class="fas fa-arrow-left"></i> Previous
                    </button>
                    <button class="btn btn-primary" data-on-click="nextSlide()">
                        Next <i class="fas fa-arrow-right"></i>
                    </button>
                </div>
            </div>
        </div>
    </div>

    <!-- =====================================================
         SLIDE 6: INITIAL VENTILATOR SETTINGS
         ===================================================== -->
    <div class="slide" id="slide6">
        <div class="container">
            <div class="header">
                <h1><i class="fas fa-sliders-h"></i> Initial Settings</h1>
                <p>Starting Parameters</p>
            </div>
            <div class="content">
                <h2 class="section-title">Basic Ventilator Parameters</h2>

                <div class="grid-2">
                    <div class="card">
                        <h3 style="font-weight: 700; color: var(--primary-dark); margin-bottom: 1rem;">
                            <i class="fas fa-wind" style="color: var(--primary);"></i> Essential Settings
                        </h3>
                        <ul class="space-y-3" style="list-style: none; padding: 0;">
                            <li>• <strong>FiO2:</strong> Start at 100%, titrate down</li>
                            <li>• <strong>Tidal Volume:</strong> 6-8 mL/kg predicted body weight</li>
                            <li>• <strong>Respiratory Rate:</strong> 12-16 breaths/min</li>
                            <li>• <strong>PEEP:</strong> 5 cmH2O baseline</li>
                        </ul>
                    </div>
                    <div class="card">
                        <h3 style="font-weight: 700; color: var(--secondary-dark); margin-bottom: 1rem;">
                            <i class="fas fa-chart-line" style="color: var(--secondary);"></i> Advanced Parameters
                        </h3>
                        <ul class="space-y-3" style="list-style: none; padding: 0;">
                            <li>• <strong>Flow Rate:</strong> 60-80 L/min for volume control</li>
                            <li>• <strong>I:E Ratio:</strong> 1:2 for most patients</li>
                            <li>• <strong>Pressure Support:</strong> 5-10 cmH2O for weaning</li>
                            <li>• <strong>Sensitivity:</strong> -2 cmH2O or 2 L/min</li>
                        </ul>
                    </div>
                </div>

                <div class="highlight-box success">
                    <h4 style="font-weight: 700; margin-bottom: 0.5rem;">
                        <i class="fas fa-lightbulb" style="color: var(--success);"></i> "Start Low, Go Slow"
                    </h4>
                    <p style="margin: 0;">Begin with conservative settings and adjust based on patient response, ABG
                        results, and clinical status. Avoid over-ventilation.</p>
                </div>

                <div class="nav-buttons">
                    <button class="btn btn-secondary" data-on-click="prevSlide()">
                        <i class="fas fa-arrow-left"></i> Previous
                    </button>
                    <button class="btn btn-primary" data-on-click="nextSlide()">
                        Next <i class="fas fa-arrow-right"></i>
                    </button>
                </div>
            </div>
        </div>
    </div>

    <!-- =====================================================
         SLIDE 7: MONITORING THE VENTILATED PATIENT
         ===================================================== -->
    <div class="slide" id="slide7">
        <div class="container">
            <div class="header">
                <h1><i class="fas fa-monitor"></i> Patient Monitoring</h1>
                <p>Essential Parameters to Track</p>
            </div>
            <div class="content">
                <h2 class="section-title">Clinical Assessment</h2>

                <div class="grid-3">
                    <div class="card text-center">
                        <i class="fas fa-heartbeat"
                            style="font-size: 2rem; color: var(--danger); margin-bottom: 1rem;"></i>
                        <h4 style="font-weight: 700; margin-bottom: 0.5rem;">Vital Signs</h4>
                        <ul style="text-align: left; font-size: 0.9rem; list-style: none; padding: 0;">
                            <li>• Heart rate & rhythm</li>
                            <li>• Blood pressure</li>
                            <li>• Respiratory rate</li>
                            <li>• Temperature</li>
                        </ul>
                    </div>
                    <div class="card text-center">
                        <i class="fas fa-lungs"
                            style="font-size: 2rem; color: var(--primary); margin-bottom: 1rem;"></i>
                        <h4 style="font-weight: 700; margin-bottom: 0.5rem;">Ventilator Parameters</h4>
                        <ul style="text-align: left; font-size: 0.9rem; list-style: none; padding: 0;">
                            <li>• Peak/plateau pressures</li>
                            <li>• Tidal volume delivered</li>
                            <li>• Minute ventilation</li>
                            <li>• Auto-PEEP</li>
                        </ul>
                    </div>
                    <div class="card text-center">
                        <i class="fas fa-flask"
                            style="font-size: 2rem; color: var(--secondary); margin-bottom: 1rem;"></i>
                        <h4 style="font-weight: 700; margin-bottom: 0.5rem;">Laboratory Values</h4>
                        <ul style="text-align: left; font-size: 0.9rem; list-style: none; padding: 0;">
                            <li>• Arterial blood gases</li>
                            <li>• Chest X-ray</li>
                            <li>• CBC, electrolytes</li>
                            <li>• Cultures as indicated</li>
                        </ul>
                    </div>
                </div>

                <div class="highlight-box warning mt-6">
                    <h4 style="font-weight: 700; margin-bottom: 0.5rem;">
                        <i class="fas fa-exclamation-triangle" style="color: var(--warning);"></i> Red Flags
                    </h4>
                    <p style="margin: 0;">Sudden increase in peak pressure, decreased tidal volume, patient-ventilator
                        dyssynchrony, or worsening oxygenation require immediate attention.</p>
                </div>

                <div class="nav-buttons">
                    <button class="btn btn-secondary" data-on-click="prevSlide()">
                        <i class="fas fa-arrow-left"></i> Previous
                    </button>
                    <button class="btn btn-primary" data-on-click="nextSlide()">
                        Next <i class="fas fa-arrow-right"></i>
                    </button>
                </div>
            </div>
        </div>
    </div>

    <!-- =====================================================
         SLIDE 8: ARTERIAL BLOOD GASES
         ===================================================== -->
    <div class="slide" id="slide8">
        <div class="container">
            <div class="header">
                <h1><i class="fas fa-vial"></i> Arterial Blood Gases</h1>
                <p>Interpreting Results</p>
            </div>
            <div class="content">
                <h2 class="section-title">ABG Interpretation</h2>

                <div class="grid-2">
                    <div class="card">
                        <h3 style="font-weight: 700; color: var(--primary-dark); margin-bottom: 1rem;">
                            <i class="fas fa-table" style="color: var(--primary);"></i> Normal Values
                        </h3>
                        <ul class="space-y-3" style="list-style: none; padding: 0;">
                            <li>• <strong>pH:</strong> 7.35 - 7.45</li>
                            <li>• <strong>PaCO2:</strong> 35 - 45 mmHg</li>
                            <li>• <strong>PaO2:</strong> 80 - 100 mmHg</li>
                            <li>• <strong>HCO3:</strong> 22 - 26 mEq/L</li>
                            <li>• <strong>SaO2:</strong> > 95%</li>
                        </ul>
                    </div>
                    <div class="card">
                        <h3 style="font-weight: 700; color: var(--secondary-dark); margin-bottom: 1rem;">
                            <i class="fas fa-search" style="color: var(--secondary);"></i> Acid-Base Disorders
                        </h3>
                        <ul class="space-y-3" style="list-style: none; padding: 0;">
                            <li>• <strong>Acidosis:</strong> pH &lt; 7.35</li>
                            <li>• <strong>Alkalosis:</strong> pH > 7.45</li>
                            <li>• <strong>Respiratory:</strong> PaCO2 abnormal</li>
                            <li>• <strong>Metabolic:</strong> HCO3 abnormal</li>
                        </ul>
                    </div>
                </div>

                <div class="highlight-box">
                    <h4 style="font-weight: 700; margin-bottom: 0.5rem;">
                        <i class="fas fa-star" style="color: var(--warning);"></i> Clinical Pearl
                    </h4>
                    <p style="margin: 0;">In mechanically ventilated patients, target PaCO2 35-45 mmHg and pH 7.35-7.45.
                        Permissive hypercapnia (PaCO2 up to 60 mmHg) may be acceptable in some cases to minimize
                        ventilator-induced lung injury.</p>
                </div>

                <div class="nav-buttons">
                    <button class="btn btn-secondary" data-on-click="prevSlide()">
                        <i class="fas fa-arrow-left"></i> Previous
                    </button>
                    <button class="btn btn-primary" data-on-click="nextSlide()">
                        Next <i class="fas fa-arrow-right"></i>
                    </button>
                </div>
            </div>
        </div>
    </div>

    <!-- =====================================================
         SLIDE 9: COMPLICATIONS OF MV
         ===================================================== -->
    <div class="slide" id="slide9">
        <div class="container">
            <div class="header">
                <h1><i class="fas fa-exclamation-circle"></i> Complications</h1>
                <p>Recognizing and Preventing Problems</p>
            </div>
            <div class="content">
                <h2 class="section-title">Common Complications</h2>

                <div class="grid-2">
                    <div class="card">
                        <h3 style="font-weight: 700; color: var(--danger); margin-bottom: 1rem;">
                            <i class="fas fa-lungs" style="color: var(--danger);"></i> Pulmonary Complications
                        </h3>
                        <ul class="space-y-3" style="list-style: none; padding: 0;">
                            <li>• <strong>Ventilator-Associated Pneumonia (VAP)</strong></li>
                            <li>• <strong>Acute Respiratory Distress Syndrome (ARDS)</strong></li>
                            <li>• <strong>Pneumothorax</strong> from barotrauma</li>
                            <li>• <strong>Atelectasis</strong> from alveolar collapse</li>
                            <li>• <strong>Pulmonary embolism</strong></li>
                        </ul>
                    </div>
                    <div class="card">
                        <h3 style="font-weight: 700; color: var(--warning); margin-bottom: 1rem;">
                            <i class="fas fa-heart" style="color: var(--warning);"></i> Cardiovascular Complications
                        </h3>
                        <ul class="space-y-3" style="list-style: none; padding: 0;">
                            <li>• <strong>Hypotension</strong> from positive pressure</li>
                            <li>• <strong>Reduced cardiac output</strong></li>
                            <li>• <strong>Coronary ischemia</strong></li>
                            <li>• <strong>Arrhythmias</strong></li>
                            <li>• <strong>Deep vein thrombosis</strong></li>
                        </ul>
                    </div>
                </div>

                <div class="mt-6">
                    <h3 style="font-weight: 700; color: var(--accent); margin-bottom: 1rem;">
                        <i class="fas fa-brain" style="color: var(--accent);"></i> Other Complications
                    </h3>
                    <div class="grid-3">
                        <div class="card" style="font-size: 0.9rem;">
                            <strong>Gastrointestinal</strong><br>
                            Stress ulcers, ileus, diarrhea
                        </div>
                        <div class="card" style="font-size: 0.9rem;">
                            <strong>Neurological</strong><br>
                            Delirium, neuropathy, myopathy
                        </div>
                        <div class="card" style="font-size: 0.9rem;">
                            <strong>Infectious</strong><br>
                            Catheter-related infections, sepsis
                        </div>
                    </div>
                </div>

                <div class="highlight-box warning">
                    <h4 style="font-weight: 700; margin-bottom: 0.5rem;">
                        <i class="fas fa-shield-alt" style="color: var(--warning);"></i> Prevention Strategies
                    </h4>
                    <p style="margin: 0;">Daily sedation breaks, head-of-bed elevation, oral care, DVT prophylaxis,
                        early mobilization, and lung-protective ventilation strategies reduce complications.</p>
                </div>

                <div class="nav-buttons">
                    <button class="btn btn-secondary" data-on-click="prevSlide()">
                        <i class="fas fa-arrow-left"></i> Previous
                    </button>
                    <button class="btn btn-primary" data-on-click="nextSlide()">
                        Next <i class="fas fa-arrow-right"></i>
                    </button>
                </div>
            </div>
        </div>
    </div>

    <!-- =====================================================
         SLIDE 10: SEDATION AND ANALGESIA
         ===================================================== -->
    <div class="slide" id="slide10">
        <div class="container">
            <div class="header">
                <h1><i class="fas fa-moon"></i> Sedation Management</h1>
                <p>Balancing Comfort and Safety</p>
            </div>
            <div class="content">
                <h2 class="section-title">Sedation Strategies</h2>

                <div class="grid-2">
                    <div class="card">
                        <h3 style="font-weight: 700; color: var(--primary-dark); margin-bottom: 1rem;">
                            <i class="fas fa-syringe" style="color: var(--primary);"></i> Common Sedatives
                        </h3>
                        <ul class="space-y-3" style="list-style: none; padding: 0;">
                            <li>• <strong>Propofol:</strong> Short-acting, no accumulation</li>
                            <li>• <strong>Midazolam:</strong> Benzodiazepine, anxiolytic</li>
                            <li>• <strong>Dexmedetomidine:</strong> Minimal respiratory depression</li>
                            <li>• <strong>Ketamine:</strong> Analgesic with sedation</li>
                        </ul>
                    </div>
                    <div class="card">
                        <h3 style="font-weight: 700; color: var(--secondary-dark); margin-bottom: 1rem;">
                            <i class="fas fa-chart-bar" style="color: var(--secondary);"></i> Monitoring Sedation
                        </h3>
                        <ul class="space-y-3" style="list-style: none; padding: 0;">
                            <li>• <strong>RASS Scale:</strong> -5 (unarousable) to +4 (combative)</li>
                            <li>• <strong>SAS Scale:</strong> 1 (unarousable) to 7 (dangerous agitation)</li>
                            <li>• <strong>CPOT:</strong> Pain assessment for non-verbal patients</li>
                            <li>• <strong>BIS Monitor:</strong> Processed EEG for sedation depth</li>
                        </ul>
                    </div>
                </div>

                <div class="highlight-box success">
                    <h4 style="font-weight: 700; margin-bottom: 0.5rem;">
                        <i class="fas fa-calendar-check" style="color: var(--success);"></i> Daily Sedation Breaks
                    </h4>
                    <p style="margin: 0;">Interrupt sedation daily to assess neurological status, reduce ventilator
                        days, and improve outcomes. Use protocolized sedation with targeted light sedation goals.</p>
                </div>

                <div class="nav-buttons">
                    <button class="btn btn-secondary" data-on-click="prevSlide()">
                        <i class="fas fa-arrow-left"></i> Previous
                    </button>
                    <button class="btn btn-primary" data-on-click="nextSlide()">
                        Next <i class="fas fa-arrow-right"></i>
                    </button>
                </div>
            </div>
        </div>
    </div>

    <!-- =====================================================
         SLIDE 11: WEANING FROM MV
         ===================================================== -->
    <div class="slide" id="slide11">
        <div class="container">
            <div class="header">
                <h1><i class="fas fa-walking"></i> Liberation from Ventilation</h1>
                <p>Weaning Strategies</p>
            </div>
            <div class="content">
                <h2 class="section-title">Weaning Assessment</h2>

                <div class="grid-2">
                    <div class="card">
                        <h3 style="font-weight: 700; color: var(--primary-dark); margin-bottom: 1rem;">
                            <i class="fas fa-clipboard-check" style="color: var(--primary);"></i> Readiness Criteria
                        </h3>
                        <ul class="space-y-3" style="list-style: none; padding: 0;">
                            <li>• <strong>Reversible cause</strong> of respiratory failure resolved</li>
                            <li>• <strong>Hemodynamic stability</strong> with no or only low-dose vasopressor support</li>
                            <li>• <strong>Oxygenation:</strong> PaO2/FiO2 > 200, PEEP ≤ 8</li>
                            <li>• <strong>No sedation</strong> or minimal requirements</li>
                        </ul>
                    </div>
                    <div class="card">
                        <h3 style="font-weight: 700; color: var(--secondary-dark); margin-bottom: 1rem;">
                            <i class="fas fa-stethoscope" style="color: var(--secondary);"></i> Weaning Parameters
                        </h3>
                        <ul class="space-y-3" style="list-style: none; padding: 0;">
                            <li>• <strong>RSBI:</strong> f/Vt &lt; 105 breaths/min/L</li>
                            <li>• <strong>Negative inspiratory force:</strong> > -20 cmH2O</li>
                            <li>• <strong>Vital capacity:</strong> > 10-15 mL/kg</li>
                            <li>• <strong>Maximal inspiratory pressure:</strong> > -30 cmH2O</li>
                        </ul>
                    </div>
                </div>

                <div class="highlight-box">
                    <h4 style="font-weight: 700; margin-bottom: 0.5rem;">
                        <i class="fas fa-star" style="color: var(--warning);"></i> Spontaneous Breathing Trial (SBT)
                    </h4>
                    <p style="margin: 0;">30-120 minute trial of unassisted breathing. Extubation if patient tolerates
                        SBT without meeting failure criteria: respiratory rate > 35, SpO2 &lt; 90%, heart rate> 140, BP
                            changes > 20%, or signs of distress.</p>
                </div>

                <div class="nav-buttons">
                    <button class="btn btn-secondary" data-on-click="prevSlide()">
                        <i class="fas fa-arrow-left"></i> Previous
                    </button>
                    <button class="btn btn-primary" data-on-click="nextSlide()">
                        Next <i class="fas fa-arrow-right"></i>
                    </button>
                </div>
            </div>
        </div>
    </div>

    <!-- =====================================================
         SLIDE 12: NON-INVASIVE VENTILATION
         ===================================================== -->
    <div class="slide" id="slide12">
        <div class="container">
            <div class="header">
                <h1><i class="fas fa-mask"></i> Non-Invasive Ventilation</h1>
                <p>Alternatives to Intubation</p>
            </div>
            <div class="content">
                <h2 class="section-title">NIV Indications</h2>

                <div class="grid-2">
                    <div class="card">
                        <h3 style="font-weight: 700; color: var(--primary-dark); margin-bottom: 1rem;">
                            <i class="fas fa-check-circle" style="color: var(--primary);"></i> Appropriate Candidates
                        </h3>
                        <ul class="space-y-3" style="list-style: none; padding: 0;">
                            <li>• <strong>COPD exacerbation</strong> with respiratory acidosis</li>
                            <li>• <strong>Cardiogenic pulmonary edema</strong></li>
                            <li>• <strong>Immunocompromised</strong> with pneumonia</li>
                            <li>• <strong>Post-extubation</strong> respiratory failure</li>
                            <li>• <strong>Obesity hypoventilation</strong></li>
                        </ul>
                    </div>
                    <div class="card">
                        <h3 style="font-weight: 700; color: var(--danger); margin-bottom: 1rem;">
                            <i class="fas fa-times-circle" style="color: var(--danger);"></i> Contraindications
                        </h3>
                        <ul class="space-y-3" style="list-style: none; padding: 0;">
                            <li>• <strong>Cardiac arrest</strong></li>
                            <li>• <strong>Respiratory arrest</strong></li>
                            <li>• <strong>Severe hemodynamic instability</strong></li>
                            <li>• <strong>Unable to protect airway</strong></li>
                            <li>• <strong>Facial trauma/surgery</strong></li>
                        </ul>
                    </div>
                </div>

                <div class="highlight-box warning">
                    <h4 style="font-weight: 700; margin-bottom: 0.5rem;">
                        <i class="fas fa-exclamation-triangle" style="color: var(--warning);"></i> NIV Failure Criteria
                    </h4>
                    <p style="margin: 0;">Intubate if: pH remains &lt; 7.25 after 1-2 hours, PaCO2 increases> 20 mmHg,
                            respiratory rate > 35, or patient becomes obtunded. Don't delay intubation when indicated.
                    </p>
                </div>

                <div class="nav-buttons">
                    <button class="btn btn-secondary" data-on-click="prevSlide()">
                        <i class="fas fa-arrow-left"></i> Previous
                    </button>
                    <button class="btn btn-primary" data-on-click="nextSlide()">
                        Next <i class="fas fa-arrow-right"></i>
                    </button>
                </div>
            </div>
        </div>
    </div>

    <!-- =====================================================
         SLIDE 13: ARDS MANAGEMENT
         ===================================================== -->
    <div class="slide" id="slide13">
        <div class="container">
            <div class="header">
                <h1><i class="fas fa-lungs"></i> ARDS Management</h1>
                <p>Lung-Protective Ventilation</p>
            </div>
            <div class="content">
                <h2 class="section-title">Berlin Definition Criteria</h2>

                <div class="grid-2">
                    <div class="card">
                        <h3 style="font-weight: 700; color: var(--primary-dark); margin-bottom: 1rem;">
                            <i class="fas fa-list-check" style="color: var(--primary);"></i> ARDS Criteria
                        </h3>
                        <ul class="space-y-3" style="list-style: none; padding: 0;">
                            <li>• <strong>Timing:</strong> Within 1 week of known insult</li>
                            <li>• <strong>Chest imaging:</strong> Bilateral opacities</li>
                            <li>• <strong>Origin:</strong> Not fully explained by cardiac failure</li>
                            <li>• <strong>Oxygenation:</strong> PaO2/FiO2 ratio</li>
                        </ul>
                    </div>
                    <div class="card">
                        <h3 style="font-weight: 700; color: var(--secondary-dark); margin-bottom: 1rem;">
                            <i class="fas fa-chart-line" style="color: var(--secondary);"></i> Severity Classification
                        </h3>
                        <ul class="space-y-3" style="list-style: none; padding: 0;">
                            <li>• <strong>Mild:</strong> 200 < PaO2/FiO2 ≤ 300</li>
                            <li>• <strong>Moderate:</strong> 100 < PaO2/FiO2 ≤ 200</li>
                            <li>• <strong>Severe:</strong> PaO2/FiO2 ≤ 100</li>
                        </ul>
                    </div>
                </div>

                <div class="highlight-box">
                    <h4 style="font-weight: 700; margin-bottom: 0.5rem;">
                        <i class="fas fa-shield-alt" style="color: var(--warning);"></i> Lung-Protective Strategy
                    </h4>
                    <p style="margin: 0;">Low tidal volume (4-6 mL/kg predicted body weight), plateau pressure ≤ 30
                        cmH2O, PEEP 8-15 cmH2O, permissive hypercapnia, and prone positioning for severe cases.</p>
                </div>

                <div class="nav-buttons">
                    <button class="btn btn-secondary" data-on-click="prevSlide()">
                        <i class="fas fa-arrow-left"></i> Previous
                    </button>
                    <button class="btn btn-primary" data-on-click="nextSlide()">
                        Next <i class="fas fa-arrow-right"></i>
                    </button>
                </div>
            </div>
        </div>
    </div>

    <!-- =====================================================
         SLIDE 14: TROUBLESHOOTING
         ===================================================== -->
    <div class="slide" id="slide14">
        <div class="container">
            <div class="header">
                <h1><i class="fas fa-tools"></i> Troubleshooting</h1>
                <p>Common Problems and Solutions</p>
            </div>
            <div class="content">
                <h2 class="section-title">Ventilator Alarms</h2>

                <div class="grid-2">
                    <div class="card">
                        <h3 style="font-weight: 700; color: var(--danger); margin-bottom: 1rem;">
                            <i class="fas fa-exclamation-triangle" style="color: var(--danger);"></i> High Pressure
                            Alarms
                        </h3>
                        <ul class="space-y-3" style="list-style: none; padding: 0;">
                            <li>• <strong>Cause:</strong> Secretions, bronchospasm, pneumothorax</li>
                            <li>• <strong>Check:</strong> Auscultate for breath sounds</li>
                            <li>• <strong>Solution:</strong> Suction, bronchodilators, chest X-ray</li>
                            <li>• <strong>Emergency:</strong> Needle decompression if tension pneumothorax</li>
                        </ul>
                    </div>
                    <div class="card">
                        <h3 style="font-weight: 700; color: var(--warning); margin-bottom: 1rem;">
                            <i class="fas fa-tachometer-alt" style="color: var(--warning);"></i> Low Volume Alarms
                        </h3>
                        <ul class="space-y-3" style="list-style: none; padding: 0;">
                            <li>• <strong>Cause:</strong> Airway leak, disconnection, low pressure</li>
                            <li>• <strong>Check:</strong> Circuit integrity, cuff pressure</li>
                            <li>• <strong>Solution:</strong> Reconnect, adjust settings, add PEEP</li>
                            <li>• <strong>Emergency:</strong> Manual ventilation if needed</li>
                        </ul>
                    </div>
                </div>

                <div class="highlight-box success">
                    <h4 style="font-weight: 700; margin-bottom: 0.5rem;">
                        <i class="fas fa-user-md" style="color: var(--success);"></i> Patient-Ventilator Dyssynchrony
                    </h4>
                    <p style="margin: 0;">Signs include patient discomfort, irregular breathing patterns, or
                        auto-triggering. Adjust sensitivity, sedation, or mode. Consider neuromuscular blockade in
                        severe cases.</p>
                </div>

                <div class="nav-buttons">
                    <button class="btn btn-secondary" data-on-click="prevSlide()">
                        <i class="fas fa-arrow-left"></i> Previous
                    </button>
                    <button class="btn btn-primary" data-on-click="nextSlide()">
                        Next <i class="fas fa-arrow-right"></i>
                    </button>
                </div>
            </div>
        </div>
    </div>

    <!-- =====================================================
         SLIDE 15: SPECIAL POPULATIONS
         ===================================================== -->
    <div class="slide" id="slide15">
        <div class="container">
            <div class="header">
                <h1><i class="fas fa-users"></i> Special Considerations</h1>
                <p>Pediatric and Obstetric Ventilation</p>
            </div>
            <div class="content">
                <h2 class="section-title">Pediatric Ventilation</h2>

                <div class="grid-2">
                    <div class="card">
                        <h3 style="font-weight: 700; color: var(--primary-dark); margin-bottom: 1rem;">
                            <i class="fas fa-child" style="color: var(--primary);"></i> Pediatric Differences
                        </h3>
                        <ul class="space-y-3" style="list-style: none; padding: 0;">
                            <li>• <strong>Tidal volume:</strong> 5-8 mL/kg, using age/size-appropriate lung-protective targets</li>
                            <li>• <strong>Rate:</strong> Higher (20-30/min for infants)</li>
                            <li>• <strong>ET tube:</strong> Cuffed tubes are commonly appropriate when correctly sized and cuff pressures are monitored</li>
                            <li>• <strong>PEEP:</strong> Start at 3-5 cmH2O</li>
                        </ul>
                    </div>
                    <div class="card">
                        <h3 style="font-weight: 700; color: var(--secondary-dark); margin-bottom: 1rem;">
                            <i class="fas fa-baby" style="color: var(--secondary);"></i> Neonatal Considerations
                        </h3>
                        <ul class="space-y-3" style="list-style: none; padding: 0;">
                            <li>• <strong>Surfactant deficiency</strong> in preterm infants</li>
                            <li>• <strong>Higher closing pressures</strong> in newborns</li>
                            <li>• <strong>Permissive hypercapnia</strong> more tolerated</li>
                            <li>• <strong>Gentle ventilation</strong> to prevent BPD</li>
                        </ul>
                    </div>
                </div>

                <div class="highlight-box">
                    <h4 style="font-weight: 700; margin-bottom: 0.5rem;">
                        <i class="fas fa-female" style="color: var(--warning);"></i> Obstetric Ventilation
                    </h4>
                    <p style="margin: 0;">Pregnant patients have reduced FRC and increased oxygen consumption. Use left
                        lateral decubitus position. Fetal monitoring required. Avoid hyperventilation (can cause fetal
                        alkalosis).</p>
                </div>

                <div class="nav-buttons">
                    <button class="btn btn-secondary" data-on-click="prevSlide()">
                        <i class="fas fa-arrow-left"></i> Previous
                    </button>
                    <button class="btn btn-primary" data-on-click="nextSlide()">
                        Next <i class="fas fa-arrow-right"></i>
                    </button>
                </div>
            </div>
        </div>
    </div>

    <!-- =====================================================
         SLIDE 16: VENTILATOR GRAPHICS
         ===================================================== -->
    <div class="slide" id="slide16">
        <div class="container">
            <div class="header">
                <h1><i class="fas fa-chart-area"></i> Waveform Analysis</h1>
                <p>Understanding Ventilator Graphics</p>
            </div>
            <div class="content">
                <h2 class="section-title">Pressure-Time Curves</h2>

                <div class="grid-2">
                    <div class="card">
                        <h3 style="font-weight: 700; color: var(--primary-dark); margin-bottom: 1rem;">
                            <i class="fas fa-wave-square" style="color: var(--primary);"></i> Flow Waveforms
                        </h3>
                        <ul class="space-y-3" style="list-style: none; padding: 0;">
                            <li>• <strong>Square wave:</strong> Constant flow (volume control)</li>
                            <li>• <strong>Descending ramp:</strong> Decelerating flow (pressure control)</li>
                            <li>• <strong>Sine wave:</strong> Natural breathing pattern</li>
                            <li>• <strong>Irregular:</strong> May indicate dyssynchrony</li>
                        </ul>
                    </div>
                    <div class="card">
                        <h3 style="font-weight: 700; color: var(--secondary-dark); margin-bottom: 1rem;">
                            <i class="fas fa-chart-line" style="color: var(--secondary);"></i> Pressure Waveforms
                        </h3>
                        <ul class="space-y-3" style="list-style: none; padding: 0;">
                            <li>• <strong>Peak pressure:</strong> Total resistance + compliance</li>
                            <li>• <strong>Plateau pressure:</strong> Alveolar pressure (compliance)</li>
                            <li>• <strong>PEEP:</strong> End-expiratory pressure</li>
                            <li>• <strong>Auto-PEEP:</strong> Air trapping (COPD)</li>
                        </ul>
                    </div>
                </div>

                <div class="highlight-box">
                    <h4 style="font-weight: 700; margin-bottom: 0.5rem;">
                        <i class="fas fa-star" style="color: var(--warning);"></i> Clinical Application
                    </h4>
                    <p style="margin: 0;">Waveform analysis helps identify problems like air leaks (sudden pressure
                        drops), secretions (sawtooth pattern), or bronchospasm (shark-fin appearance). Mastering
                        waveforms improves ventilator management.</p>
                </div>

                <div class="nav-buttons">
                    <button class="btn btn-secondary" data-on-click="prevSlide()">
                        <i class="fas fa-arrow-left"></i> Previous
                    </button>
                    <button class="btn btn-primary" data-on-click="nextSlide()">
                        Next <i class="fas fa-arrow-right"></i>
                    </button>
                </div>
            </div>
        </div>
    </div>

    <!-- =====================================================
         SLIDE 17: ETHICAL CONSIDERATIONS
         ===================================================== -->
    <div class="slide" id="slide17">
        <div class="container">
            <div class="header">
                <h1><i class="fas fa-balance-scale"></i> Ethical Issues</h1>
                <p>Withholding and Withdrawing Ventilation</p>
            </div>
            <div class="content">
                <h2 class="section-title">End-of-Life Decisions</h2>

                <div class="grid-2">
                    <div class="card">
                        <h3 style="font-weight: 700; color: var(--primary-dark); margin-bottom: 1rem;">
                            <i class="fas fa-hand-paper" style="color: var(--primary);"></i> Withholding Ventilation
                        </h3>
                        <ul class="space-y-3" style="list-style: none; padding: 0;">
                            <li>• <strong>Patient wishes:</strong> Advance directives, DNR orders</li>
                            <li>• <strong>Futility:</strong> When treatment won't benefit patient</li>
                            <li>• <strong>Family discussion:</strong> Shared decision-making</li>
                            <li>• <strong>Palliative care:</strong> Comfort-focused approach</li>
                        </ul>
                    </div>
                    <div class="card">
                        <h3 style="font-weight: 700; color: var(--secondary-dark); margin-bottom: 1rem;">
                            <i class="fas fa-times" style="color: var(--secondary);"></i> Withdrawing Ventilation
                        </h3>
                        <ul class="space-y-3" style="list-style: none; padding: 0;">
                            <li>• <strong>Terminal weaning:</strong> Gradual reduction of support</li>
                            <li>• <strong>Terminal extubation:</strong> Removal of endotracheal tube</li>
                            <li>• <strong>Sedation:</strong> Adequate analgesia and anxiolysis</li>
                            <li>• <strong>Family presence:</strong> Support during the process</li>
                        </ul>
                    </div>
                </div>

                <div class="highlight-box warning">
                    <h4 style="font-weight: 700; margin-bottom: 0.5rem;">
                        <i class="fas fa-gavel" style="color: var(--warning);"></i> Legal Considerations
                    </h4>
                    <p style="margin: 0;">Withdrawing life-sustaining therapy is legally and ethically equivalent to
                        withholding it. Document discussions thoroughly and ensure all team members agree on the plan.
                    </p>
                </div>

                <div class="nav-buttons">
                    <button class="btn btn-secondary" data-on-click="prevSlide()">
                        <i class="fas fa-arrow-left"></i> Previous
                    </button>
                    <button class="btn btn-primary" data-on-click="nextSlide()">
                        Next <i class="fas fa-arrow-right"></i>
                    </button>
                </div>
            </div>
        </div>
    </div>

    <!-- =====================================================
         SLIDE 18: INFECTION CONTROL
         ===================================================== -->
    <div class="slide" id="slide18">
        <div class="container">
            <div class="header">
                <h1><i class="fas fa-shield-virus"></i> Infection Prevention</h1>
                <p>VAP and Other Complications</p>
            </div>
            <div class="content">
                <h2 class="section-title">Ventilator-Associated Pneumonia</h2>

                <div class="grid-3">
                    <div class="card text-center">
                        <i class="fas fa-head-side-mask"
                            style="font-size: 2rem; color: var(--primary); margin-bottom: 1rem;"></i>
                        <h4 style="font-weight: 700; margin-bottom: 0.5rem;">Head Positioning</h4>
                        <p style="font-size: 0.9rem;">Elevate head of bed 30-45° to prevent aspiration</p>
                    </div>
                    <div class="card text-center">
                        <i class="fas fa-tooth"
                            style="font-size: 2rem; color: var(--secondary); margin-bottom: 1rem;"></i>
                        <h4 style="font-weight: 700; margin-bottom: 0.5rem;">Oral Care</h4>
                        <p style="font-size: 0.9rem;">Chlorhexidine oral care every 12 hours</p>
                    </div>
                    <div class="card text-center">
                        <i class="fas fa-clock" style="font-size: 2rem; color: var(--accent); margin-bottom: 1rem;"></i>
                        <h4 style="font-weight: 700; margin-bottom: 0.5rem;">Sedation Breaks</h4>
                        <p style="font-size: 0.9rem;">Daily interruption to assess readiness for extubation</p>
                    </div>
                </div>

                <div class="highlight-box success">
                    <h4 style="font-weight: 700; margin-bottom: 0.5rem;">
                        <i class="fas fa-check-double" style="color: var(--success);"></i> VAP Prevention Bundle
                    </h4>
                    <p style="margin: 0;">Head elevation, sedation breaks, oral care, DVT prophylaxis, stress ulcer
                        prevention, and early mobilization form the core of VAP prevention strategies.</p>
                </div>

                <div class="nav-buttons">
                    <button class="btn btn-secondary" data-on-click="prevSlide()">
                        <i class="fas fa-arrow-left"></i> Previous
                    </button>
                    <button class="btn btn-primary" data-on-click="nextSlide()">
                        Next <i class="fas fa-arrow-right"></i>
                    </button>
                </div>
            </div>
        </div>
    </div>

    <!-- =====================================================
         SLIDE 19: EMERGING TECHNOLOGIES
         ===================================================== -->
    <div class="slide" id="slide19">
        <div class="container">
            <div class="header">
                <h1><i class="fas fa-robot"></i> Advanced Ventilation</h1>
                <p>Future Directions</p>
            </div>
            <div class="content">
                <h2 class="section-title">Innovative Approaches</h2>

                <div class="grid-2">
                    <div class="card">
                        <h3 style="font-weight: 700; color: var(--primary-dark); margin-bottom: 1rem;">
                            <i class="fas fa-brain" style="color: var(--primary);"></i> Smart Ventilation
                        </h3>
                        <ul class="space-y-3" style="list-style: none; padding: 0;">
                            <li>• <strong>Adaptive support:</strong> Automatically adjusts to patient needs</li>
                            <li>• <strong>Neurally adjusted ventilatory assist (NAVA):</strong> Diaphragm-triggered</li>
                            <li>• <strong>Closed-loop systems:</strong> Automated weaning</li>
                            <li>• <strong>AI-assisted monitoring:</strong> Predictive analytics</li>
                        </ul>
                    </div>
                    <div class="card">
                        <h3 style="font-weight: 700; color: var(--secondary-dark); margin-bottom: 1rem;">
                            <i class="fas fa-dna" style="color: var(--secondary);"></i> Personalized Medicine
                        </h3>
                        <ul class="space-y-3" style="list-style: none; padding: 0;">
                            <li>• <strong>Genetic factors:</strong> Individual response to ventilation</li>
                            <li>• <strong>Biomarkers:</strong> Guide therapy decisions</li>
                            <li>• <strong>Precision PEEP:</strong> Titrate based on physiology</li>
                            <li>• <strong>Personalized sedation:</strong> Pharmacogenomics</li>
                        </ul>
                    </div>
                </div>

                <div class="highlight-box">
                    <h4 style="font-weight: 700; margin-bottom: 0.5rem;">
                        <i class="fas fa-microscope" style="color: var(--warning);"></i> Research Directions
                    </h4>
                    <p style="margin: 0;">Emerging research focuses on ultra-protective ventilation, extracorporeal
                        support, and novel monitoring technologies. Understanding ventilator-induced lung injury
                        mechanisms guides new treatment approaches.</p>
                </div>

                <div class="nav-buttons">
                    <button class="btn btn-secondary" data-on-click="prevSlide()">
                        <i class="fas fa-arrow-left"></i> Previous
                    </button>
                    <button class="btn btn-primary" data-on-click="nextSlide()">
                        Next <i class="fas fa-arrow-right"></i>
                    </button>
                </div>
            </div>
        </div>
    </div>

    <!-- =====================================================
         SLIDE 20: DYSSYNCHRONY
         ===================================================== -->
    <div class="slide" id="slide20">
        <div class="container">
            <div class="header">
                <h1><i class="fas fa-link-slash"></i> Patient-Ventilator Dyssynchrony</h1>
                <p>Recognizing the Mismatch Early</p>
            </div>
            <div class="content">
                <h2 class="section-title">When the Machine and Patient Are Fighting</h2>

                <p class="mb-6" style="font-size: 1.05rem; color: var(--gray-700); line-height: 1.8;">
                    Dyssynchrony increases work of breathing, worsens agitation, and can impair oxygenation or ventilation.
                    Common patterns include trigger delay, double triggering, flow starvation, and ineffective efforts.
                    The bedside algorithm is simple: look at the patient, inspect the waveform, identify the pattern, then
                    adjust trigger, inspiratory flow, tidal volume, or sedation based on the actual mechanism.
                </p>

                <div class="grid-2">
                    <div class="card">
                        <h3 style="font-weight: 700; color: var(--primary-dark); margin-bottom: 1rem;">
                            <i class="fas fa-chart-line" style="color: var(--primary);"></i> Common Patterns
                        </h3>
                        <ul class="space-y-3" style="list-style: none; padding: 0;">
                            <li>• Delayed triggering from weak effort or insensitive trigger</li>
                            <li>• Double triggering from high drive and low delivered support</li>
                            <li>• Flow starvation from inadequate inspiratory flow</li>
                            <li>• Auto-PEEP causing ineffective efforts</li>
                        </ul>
                    </div>
                    <div class="card">
                        <h3 style="font-weight: 700; color: var(--secondary-dark); margin-bottom: 1rem;">
                            <i class="fas fa-diagram-project" style="color: var(--secondary);"></i> Response Algorithm
                        </h3>
                        <p style="margin-bottom: 0.75rem;">Patient distress -> inspect pressure/flow waveform -> identify
                            mismatch -> adjust ventilator setting -> reassess comfort, gas exchange, and waveforms.</p>
                        <p style="margin: 0;">The answer is not always "more sedation." Fix the ventilator problem when the
                            ventilator is the problem.</p>
                    </div>
                </div>

                <div class="highlight-box">
                    <h4 style="font-weight: 700; margin-bottom: 0.5rem;">
                        <i class="fas fa-gem" style="color: var(--warning);"></i> Clinical Pearl
                    </h4>
                    <p style="margin: 0;">If the waveform and the patient look uncomfortable, believe both. Visual mismatch
                        often appears before the blood gas worsens.</p>
                </div>

                <div class="nav-buttons">
                    <button class="btn btn-secondary" data-on-click="prevSlide()">
                        <i class="fas fa-arrow-left"></i> Previous
                    </button>
                    <button class="btn btn-primary" data-on-click="nextSlide()">
                        Next <i class="fas fa-arrow-right"></i>
                    </button>
                </div>
            </div>
        </div>
    </div>

    <!-- =====================================================
         SLIDE 21: RESCUE OXYGENATION
         ===================================================== -->
    <div class="slide" id="slide21">
        <div class="container">
            <div class="header">
                <h1><i class="fas fa-life-ring"></i> Rescue Oxygenation Strategies</h1>
                <p>What to Do When Hypoxemia Persists</p>
            </div>
            <div class="content">
                <h2 class="section-title">Escalation Beyond Basic Settings</h2>

                <div class="grid-2">
                    <div class="card">
                        <h3 style="font-weight: 700; color: var(--primary-dark); margin-bottom: 1rem;">
                            <i class="fas fa-lungs" style="color: var(--primary);"></i> Rescue Options
                        </h3>
                        <ul class="space-y-3" style="list-style: none; padding: 0;">
                            <li>• Recruit carefully with appropriate PEEP strategy</li>
                            <li>• Prone positioning in moderate to severe ARDS</li>
                            <li>• Neuromuscular blockade in selected severe dyssynchrony</li>
                            <li>• Consider inhaled pulmonary vasodilators or ECMO consultation when needed</li>
                        </ul>
                    </div>
                    <div class="card">
                        <h3 style="font-weight: 700; color: var(--secondary-dark); margin-bottom: 1rem;">
                            <i class="fas fa-table" style="color: var(--secondary);"></i> Rescue Table
                        </h3>
                        <table style="width:100%; border-collapse: collapse;">
                            <tbody>
                                <tr>
                                    <td style="padding:0.75rem; border-bottom:1px solid #e5e7eb;"><strong>Step 1</strong></td>
                                    <td style="padding:0.75rem; border-bottom:1px solid #e5e7eb;">Check tube, circuit, secretions, pneumothorax</td>
                                </tr>
                                <tr>
                                    <td style="padding:0.75rem; border-bottom:1px solid #e5e7eb;"><strong>Step 2</strong></td>
                                    <td style="padding:0.75rem; border-bottom:1px solid #e5e7eb;">Optimize FiO2, PEEP, and lung-protective settings</td>
                                </tr>
                                <tr>
                                    <td style="padding:0.75rem;"><strong>Step 3</strong></td>
                                    <td style="padding:0.75rem;">Escalate to prone or rescue therapy if oxygenation remains critical</td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>

                <div class="highlight-box success mt-6">
                    <h4 style="font-weight: 700; margin-bottom: 0.5rem;">
                        <i class="fas fa-check-double" style="color: var(--success);"></i> Key Principle
                    </h4>
                    <p style="margin: 0;">Rescue oxygenation should be structured, not panicked. Diagnose the reason for
                        hypoxemia before stacking interventions blindly.</p>
                </div>

                <div class="nav-buttons">
                    <button class="btn btn-secondary" data-on-click="prevSlide()">
                        <i class="fas fa-arrow-left"></i> Previous
                    </button>
                    <button class="btn btn-primary" data-on-click="nextSlide()">
                        Next <i class="fas fa-arrow-right"></i>
                    </button>
                </div>
            </div>
        </div>
    </div>

    <!-- =====================================================
         SLIDE 22: EXTUBATION FAILURE
         ===================================================== -->
    <div class="slide" id="slide22">
        <div class="container">
            <div class="header">
                <h1><i class="fas fa-door-open"></i> Extubation Failure Prevention</h1>
                <p>Planning Beyond the Breathing Trial</p>
            </div>
            <div class="content">
                <h2 class="section-title">A Successful SBT Is Not the Whole Story</h2>

                <p class="mb-6" style="font-size: 1.05rem; color: var(--gray-700); line-height: 1.8;">
                    Extubation readiness includes more than passing an SBT. The patient needs manageable secretions,
                    adequate cough, stable hemodynamics, appropriate mental status, and a realistic plan for post-extubation
                    support. High-risk patients may benefit from prophylactic NIV or high-flow nasal oxygen after tube
                    removal.
                </p>

                <div class="grid-2">
                    <div class="card">
                        <h3 style="font-weight: 700; color: var(--primary-dark); margin-bottom: 1rem;">
                            <i class="fas fa-clipboard-list" style="color: var(--primary);"></i> Readiness Checklist
                        </h3>
                        <ul class="space-y-3" style="list-style: none; padding: 0;">
                            <li>• Awake enough to protect the airway</li>
                            <li>• Effective cough and secretion clearance</li>
                            <li>• Acceptable oxygenation on modest support</li>
                            <li>• No major plan for immediate procedure or transport instability</li>
                        </ul>
                    </div>
                    <div class="card">
                        <h3 style="font-weight: 700; color: var(--secondary-dark); margin-bottom: 1rem;">
                            <i class="fas fa-triangle-exclamation" style="color: var(--secondary);"></i> Failure Risks
                        </h3>
                        <ul class="space-y-3" style="list-style: none; padding: 0;">
                            <li>• Weak cough or copious secretions</li>
                            <li>• Delirium or reduced airway protection</li>
                            <li>• Cardiac failure or high work of breathing</li>
                            <li>• No post-extubation support strategy</li>
                        </ul>
                    </div>
                </div>

                <div class="highlight-box">
                    <h4 style="font-weight: 700; margin-bottom: 0.5rem;">
                        <i class="fas fa-star" style="color: var(--warning);"></i> Clinical Pearl
                    </h4>
                    <p style="margin: 0;">Extubation is a planned transition, not merely tube removal. Think about the next
                        six hours, not just the next six breaths.</p>
                </div>

                <div class="nav-buttons">
                    <button class="btn btn-secondary" data-on-click="prevSlide()">
                        <i class="fas fa-arrow-left"></i> Previous
                    </button>
                    <button class="btn btn-primary" data-on-click="nextSlide()">
                        Next <i class="fas fa-arrow-right"></i>
                    </button>
                </div>
            </div>
        </div>
    </div>

    <!-- =====================================================
         SLIDE 23: SUMMARY
         ===================================================== -->
    <div class="slide" id="slide23">
        <div class="container">
            <div class="header">
                <h1><i class="fas fa-clipboard-list"></i> Course Summary</h1>
                <p>Key Takeaways</p>
            </div>
            <div class="content">
                <div class="grid-2">
                    <div class="card" style="border-left: 4px solid var(--success);">
                        <h3 style="font-weight: 700; color: var(--success-dark); margin-bottom: 1rem;">
                            <i class="fas fa-check-double"></i> Core Concepts
                        </h3>
                        <ul class="space-y-3" style="list-style: none; padding: 0;">
                            <li>• Principles of mechanical ventilation</li>
                            <li>• Ventilator modes and settings</li>
                            <li>• Patient-ventilator interaction</li>
                            <li>• Complications and management</li>
                        </ul>
                    </div>
                    <div class="card" style="border-left: 4px solid var(--primary);">
                        <h3 style="font-weight: 700; color: var(--primary-dark); margin-bottom: 1rem;">
                            <i class="fas fa-gem"></i> Clinical Pearls
                        </h3>
                        <ul class="space-y-3" style="list-style: none; padding: 0;">
                            <li>💎 "Start low, go slow" - Initial ventilator settings</li>
                            <li>💎 Monitor for patient-ventilator dyssynchrony</li>
                            <li>💎 Daily sedation breaks improve outcomes</li>
                            <li>💎 Early mobilization prevents complications</li>
                        </ul>
                    </div>
                </div>

                <div class="highlight-box success mt-6">
                    <h4 style="font-weight: 700; margin-bottom: 0.5rem;">
                        <i class="fas fa-trophy"></i> Ready for the Quiz!
                    </h4>
                    <p style="margin: 0;">You've completed the learning content. Test your knowledge with 5 quick
                        questions.</p>
                </div>

                <div class="nav-buttons">
                    <button class="btn btn-secondary" data-on-click="prevSlide()">
                        <i class="fas fa-arrow-left"></i> Previous
                    </button>
                    <button class="btn btn-success" data-on-click="nextSlide()">
                        <i class="fas fa-question-circle"></i> Start Quiz
                    </button>
                </div>
            </div>
        </div>
    </div>

    <!-- =====================================================
         SLIDES 21-25: QUIZ QUESTIONS
         ===================================================== -->
    <?php
    $quizTitles = ['Question 1 of 5', 'Question 2 of 5', 'Question 3 of 5', 'Question 4 of 5', 'Final Question'];
    for ($q = 1; $q <= 5; $q++):
        $slideNum = 23 + $q;
        ?>
        <div class="slide" id="slide<?php echo $slideNum; ?>">
            <div class="container">
                <div class="header">
                    <h1><i class="fas fa-question-circle"></i> <?php echo $quizTitles[$q - 1]; ?></h1>
                    <p>Test Your Knowledge</p>
                </div>
                <div class="content">
                    <h2 class="section-title">Question <?php echo $q; ?></h2>
                    <?php if ($q === 1): ?>
                        <p class="mb-6" style="font-size: 1.1rem; color: var(--gray-800); font-weight: 500;">
                            Which of the following is the most common indication for initiating mechanical ventilation?
                        </p>

                        <div id="quiz<?php echo $q; ?>-options">
                            <div class="quiz-option" data-on-click="selectOption(<?php echo $q; ?>, 'A', this)" data-answer="A">
                                <span class="option-letter">A</span>
                                <span>Cardiac arrest requiring CPR</span>
                            </div>
                            <div class="quiz-option" data-on-click="selectOption(<?php echo $q; ?>, 'B', this)" data-answer="B">
                                <span class="option-letter">B</span>
                                <span>Acute hypoxemic respiratory failure</span>
                            </div>
                            <div class="quiz-option" data-on-click="selectOption(<?php echo $q; ?>, 'C', this)" data-answer="C">
                                <span class="option-letter">C</span>
                                <span>Chronic obstructive pulmonary disease</span>
                            </div>
                            <div class="quiz-option" data-on-click="selectOption(<?php echo $q; ?>, 'D', this)" data-answer="D">
                                <span class="option-letter">D</span>
                                <span>Postoperative pain management</span>
                            </div>
                        </div>

                        <div id="quizFeedback<?php echo $q; ?>" class="quiz-feedback mt-4 mb-4" style="display: none;"></div>
                        <div id="quiz<?php echo $q; ?>-explanation" class="quiz-explanation" style="display: none;">
                            <h4><i class="fas fa-info-circle"></i> Explanation</h4>
                            <p>Acute hypoxemic respiratory failure is the most common indication for mechanical ventilation.
                                This occurs when the patient's oxygenation cannot be maintained despite supplemental oxygen,
                                typically due to conditions like ARDS, pneumonia, or pulmonary edema.</p>
                        </div>
                    <?php elseif ($q === 2): ?>
                        <p class="mb-6" style="font-size: 1.1rem; color: var(--gray-800); font-weight: 500;">
                            What is the recommended initial tidal volume for lung-protective ventilation in ARDS patients?
                        </p>

                        <div id="quiz<?php echo $q; ?>-options">
                            <div class="quiz-option" data-on-click="selectOption(<?php echo $q; ?>, 'A', this)" data-answer="A">
                                <span class="option-letter">A</span>
                                <span>4-6 mL/kg predicted body weight</span>
                            </div>
                            <div class="quiz-option" data-on-click="selectOption(<?php echo $q; ?>, 'B', this)" data-answer="B">
                                <span class="option-letter">B</span>
                                <span>10-12 mL/kg ideal body weight</span>
                            </div>
                            <div class="quiz-option" data-on-click="selectOption(<?php echo $q; ?>, 'C', this)" data-answer="C">
                                <span class="option-letter">C</span>
                                <span>15-20 mL/kg actual body weight</span>
                            </div>
                            <div class="quiz-option" data-on-click="selectOption(<?php echo $q; ?>, 'D', this)" data-answer="D">
                                <span class="option-letter">D</span>
                                <span>8-10 mL/kg predicted body weight</span>
                            </div>
                        </div>

                        <div id="quizFeedback<?php echo $q; ?>" class="quiz-feedback mt-4 mb-4" style="display: none;"></div>
                        <div id="quiz<?php echo $q; ?>-explanation" class="quiz-explanation" style="display: none;">
                            <h4><i class="fas fa-info-circle"></i> Explanation</h4>
                            <p>Lung-protective ventilation uses 4-6 mL/kg predicted body weight rather than actual body weight to
                                minimize ventilator-induced lung injury. This lower tidal volume strategy has been shown to
                                reduce mortality in ARDS patients.</p>
                        </div>
                    <?php elseif ($q === 3): ?>
                        <p class="mb-6" style="font-size: 1.1rem; color: var(--gray-800); font-weight: 500;">
                            Which parameter is most important to monitor for detecting patient-ventilator dyssynchrony?
                        </p>

                        <div id="quiz<?php echo $q; ?>-options">
                            <div class="quiz-option" data-on-click="selectOption(<?php echo $q; ?>, 'A', this)" data-answer="A">
                                <span class="option-letter">A</span>
                                <span>Blood pressure</span>
                            </div>
                            <div class="quiz-option" data-on-click="selectOption(<?php echo $q; ?>, 'B', this)" data-answer="B">
                                <span class="option-letter">B</span>
                                <span>Heart rate</span>
                            </div>
                            <div class="quiz-option" data-on-click="selectOption(<?php echo $q; ?>, 'C', this)" data-answer="C">
                                <span class="option-letter">C</span>
                                <span>Patient's facial expression and breathing pattern</span>
                            </div>
                            <div class="quiz-option" data-on-click="selectOption(<?php echo $q; ?>, 'D', this)" data-answer="D">
                                <span class="option-letter">D</span>
                                <span>Urine output</span>
                            </div>
                        </div>

                        <div id="quizFeedback<?php echo $q; ?>" class="quiz-feedback mt-4 mb-4" style="display: none;"></div>
                        <div id="quiz<?php echo $q; ?>-explanation" class="quiz-explanation" style="display: none;">
                            <h4><i class="fas fa-info-circle"></i> Explanation</h4>
                            <p>Patient discomfort, facial expressions, and irregular breathing patterns are key indicators of
                                dyssynchrony. While vital signs can change, the patient's appearance and breathing effort
                                provide the most immediate clues that the ventilator settings need adjustment.</p>
                        </div>
                    <?php elseif ($q === 4): ?>
                        <p class="mb-6" style="font-size: 1.1rem; color: var(--gray-800); font-weight: 500;">
                            What is the primary advantage of pressure-controlled ventilation over volume-controlled ventilation?
                        </p>

                        <div id="quiz<?php echo $q; ?>-options">
                            <div class="quiz-option" data-on-click="selectOption(<?php echo $q; ?>, 'A', this)" data-answer="A">
                                <span class="option-letter">A</span>
                                <span>Guaranteed tidal volume delivery</span>
                            </div>
                            <div class="quiz-option" data-on-click="selectOption(<?php echo $q; ?>, 'B', this)" data-answer="B">
                                <span class="option-letter">B</span>
                                <span>Better distribution of ventilation in heterogeneous lung disease</span>
                            </div>
                            <div class="quiz-option" data-on-click="selectOption(<?php echo $q; ?>, 'C', this)" data-answer="C">
                                <span class="option-letter">C</span>
                                <span>Lower peak airway pressures</span>
                            </div>
                            <div class="quiz-option" data-on-click="selectOption(<?php echo $q; ?>, 'D', this)" data-answer="D">
                                <span class="option-letter">D</span>
                                <span>Easier to monitor minute ventilation</span>
                            </div>
                        </div>

                        <div id="quizFeedback<?php echo $q; ?>" class="quiz-feedback mt-4 mb-4" style="display: none;"></div>
                        <div id="quiz<?php echo $q; ?>-explanation" class="quiz-explanation" style="display: none;">
                            <h4><i class="fas fa-info-circle"></i> Explanation</h4>
                            <p>Pressure-controlled ventilation provides better distribution of ventilation in lungs with
                                heterogeneous disease (like ARDS) because it delivers a constant pressure, allowing flow to vary
                                based on regional compliance. This leads to more even ventilation distribution.</p>
                        </div>
                    <?php else: ?>
                        <p class="mb-6" style="font-size: 1.1rem; color: var(--gray-800); font-weight: 500;">
                            Which of the following is a contraindication for non-invasive ventilation (NIV)?
                        </p>

                        <div id="quiz<?php echo $q; ?>-options">
                            <div class="quiz-option" data-on-click="selectOption(<?php echo $q; ?>, 'A', this)" data-answer="A">
                                <span class="option-letter">A</span>
                                <span>COPD exacerbation with respiratory acidosis</span>
                            </div>
                            <div class="quiz-option" data-on-click="selectOption(<?php echo $q; ?>, 'B', this)" data-answer="B">
                                <span class="option-letter">B</span>
                                <span>Cardiac arrest</span>
                            </div>
                            <div class="quiz-option" data-on-click="selectOption(<?php echo $q; ?>, 'C', this)" data-answer="C">
                                <span class="option-letter">C</span>
                                <span>Congestive heart failure with pulmonary edema</span>
                            </div>
                            <div class="quiz-option" data-on-click="selectOption(<?php echo $q; ?>, 'D', this)" data-answer="D">
                                <span class="option-letter">D</span>
                                <span>Postoperative atelectasis</span>
                            </div>
                        </div>

                        <div id="quizFeedback<?php echo $q; ?>" class="quiz-feedback mt-4 mb-4" style="display: none;"></div>
                        <div id="quiz<?php echo $q; ?>-explanation" class="quiz-explanation" style="display: none;">
                            <h4><i class="fas fa-info-circle"></i> Explanation</h4>
                            <p>Cardiac arrest is an absolute contraindication for NIV. Patients in cardiac arrest require
                                immediate intubation and mechanical ventilation. NIV is appropriate for COPD exacerbations,
                                cardiogenic pulmonary edema, and postoperative atelectasis in appropriate candidates.</p>
                        </div>
                    <?php endif; ?>



                    <div class="nav-buttons">
                        <button class="btn btn-secondary" data-on-click="prevSlide()">
                            <i class="fas fa-arrow-left"></i> Previous
                        </button>
                        <?php if ($q < 5): ?>
                            <button class="btn btn-primary" data-on-click="nextSlide()">
                                Next Question <i class="fas fa-arrow-right"></i>
                            </button>
                        <?php else: ?>
                            <button class="btn btn-primary" data-on-click="nextSlide()">
                                View Summary <i class="fas fa-arrow-right"></i>
                            </button>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
    <?php endfor; ?>

    <!-- Complete Button -->
    <!-- Slide 29: Completion -->
    <div class="slide" id="slide29">
        <div class="container">
            <div class="header">
                <h1>Course Completed!</h1>
                <p>Mechanical Ventilation - References & Final Assessment</p>
            </div>
            <div class="content">
                <h2 class="section-title">Key Guidelines and Studies</h2>
                <div class="grid grid-cols-2 gap-6 mb-8">
                    <div class="bg-blue-50 p-4 rounded-lg">
                        <h4 class="font-bold text-blue-800">ARDSNet Protocol</h4>
                        <ul class="space-y-1 text-sm">
                            <li>• Low Tidal Volume (6mL/kg PBW)</li>
                            <li>• Plateau Pressure &lt; 30 cmH2O</li>
                            <li>• Permissive Hypercapnia</li>
                        </ul>
                    </div>
                    <div class="bg-green-50 p-4 rounded-lg">
                        <h4 class="font-bold text-green-800">Weaning Guidelines</h4>
                        <ul class="space-y-1 text-sm">
                            <li>• Spontaneous Breathing Trial (SBT)</li>
                            <li>• RSBI &lt; 105</li>
                            <li>• Cough Strength & Secretions</li>
                        </ul>
                    </div>
                </div>

                <div class="text-center">
                    <div class="bg-green-50 p-8 rounded-lg mb-6">
                        <i class="fas fa-trophy text-6xl text-green-600 mb-4"></i>
                        <h2 class="text-2xl font-bold text-green-800 mb-2">Congratulations!</h2>
                        <p class="text-lg text-green-700">You have successfully completed the Mechanical Ventilation
                            course.</p>
                    </div>
                    <button class="btn js-complete-btn" data-on-click="handleCourseCompletion()">Complete Course</button>
                </div>
                <div class="text-center mt-8 text-sm text-gray-500">
                    <p>This course is based on current evidence-based guidance for mechanical ventilation, ARDS management, and critical care best practices.</p>
                </div>
                <div class="nav-buttons">
                    <button class="btn btn-secondary" data-on-click="prevSlide()"><i class="fas fa-arrow-left"></i>
                        Previous</button>
                    <button class="btn" data-on-click="showSlide(1)">Restart Course <i class="fas fa-redo"></i></button>
                </div>
            </div>
        </div>
    </div>

            </main>
        </div>
    </div>

    <!-- =====================================================
         NAVIGATION & QUIZ JAVASCRIPT
         ===================================================== -->
    <script nonce="<?php echo $cspNonce; ?>">
        const mvSlideRegistry = [
            { number: 1, id: 'intro', kind: 'intro', label: 'Start Here' },
            { number: 2, id: 'objectives', kind: 'content', label: 'Objectives' },
            { number: 3, id: 'basic-physiology', kind: 'content', label: 'Physiology' },
            { number: 4, id: 'indications', kind: 'content', label: 'Indications' },
            { number: 5, id: 'ventilator-modes', kind: 'content', label: 'Modes' },
            { number: 6, id: 'initial-settings', kind: 'content', label: 'Initial Settings' },
            { number: 7, id: 'monitoring', kind: 'content', label: 'Monitoring' },
            { number: 8, id: 'abgs', kind: 'content', label: 'ABGs' },
            { number: 9, id: 'complications', kind: 'content', label: 'Complications' },
            { number: 10, id: 'sedation-analgesia', kind: 'content', label: 'Sedation' },
            { number: 11, id: 'weaning', kind: 'content', label: 'Weaning' },
            { number: 12, id: 'non-invasive-ventilation', kind: 'content', label: 'NIV' },
            { number: 13, id: 'ards-management', kind: 'content', label: 'ARDS' },
            { number: 14, id: 'troubleshooting', kind: 'content', label: 'Troubleshooting' },
            { number: 15, id: 'special-populations', kind: 'content', label: 'Special Populations' },
            { number: 16, id: 'ventilator-graphics', kind: 'content', label: 'Waveforms' },
            { number: 17, id: 'ethical-considerations', kind: 'content', label: 'Ethics' },
            { number: 18, id: 'infection-control', kind: 'content', label: 'Infection Control' },
            { number: 19, id: 'emerging-technologies', kind: 'content', label: 'Emerging Tech' },
            { number: 20, id: 'dyssynchrony', kind: 'content', label: 'Dyssynchrony' },
            { number: 21, id: 'rescue-oxygenation', kind: 'content', label: 'Rescue Oxygenation' },
            { number: 22, id: 'extubation-failure', kind: 'content', label: 'Extubation Failure' },
            { number: 23, id: 'summary', kind: 'summary', label: 'Summary' },
            { number: 24, id: 'quiz-1', kind: 'quiz', label: 'Quiz 1' },
            { number: 25, id: 'quiz-2', kind: 'quiz', label: 'Quiz 2' },
            { number: 26, id: 'quiz-3', kind: 'quiz', label: 'Quiz 3' },
            { number: 27, id: 'quiz-4', kind: 'quiz', label: 'Quiz 4' },
            { number: 28, id: 'quiz-5', kind: 'quiz', label: 'Quiz 5' },
            { number: 29, id: 'completion', kind: 'completion', label: 'Finish' }
        ];

        function buildMVShellChrome() {
            const navContainer = document.getElementById('course-shell-drawer-nav');
            if (!navContainer) {
                return;
            }

            const kindLabels = {
                intro: 'Start',
                content: 'Module',
                summary: 'Summary',
                quiz: 'Quiz',
                completion: 'Finish'
            };

            mvSlideRegistry.forEach((entry) => {
                const slide = document.getElementById(`slide${entry.number}`);
                if (slide) {
                    slide.setAttribute('data-slide-id', entry.id);
                    slide.setAttribute('data-slide-kind', entry.kind);
                    slide.setAttribute('data-nav-label', entry.label);
                    slide.setAttribute('data-slide-index', String(entry.number));
                    slide.setAttribute('aria-hidden', slide.classList.contains('active') ? 'false' : 'true');
                }

                const button = document.createElement('button');
                button.type = 'button';
                button.className = 'course-shell-drawer__item';
                button.setAttribute('data-slide-target', String(entry.number));
                button.setAttribute('data-shell-nav-item', entry.id);
                button.innerHTML = `
                    <span class="course-shell-drawer__item-index">${String(entry.number).padStart(2, '0')}</span>
                    <span class="course-shell-drawer__item-copy">
                        <span class="course-shell-drawer__item-kind">${kindLabels[entry.kind] || 'Module'}</span>
                        <span class="course-shell-drawer__item-label">${entry.label}</span>
                    </span>
                `;
                navContainer.appendChild(button);
            });

            const quizAnswerMap = { 1: 'B', 2: 'A', 3: 'C', 4: 'B', 5: 'B' };
            Object.entries(quizAnswerMap).forEach(([qNum, answer]) => {
                const optionsContainer = document.getElementById(`quiz${qNum}-options`);
                if (!(optionsContainer instanceof HTMLElement)) {
                    return;
                }

                optionsContainer.setAttribute('data-correct-answer', answer);
                optionsContainer.querySelectorAll('.quiz-option[data-answer]').forEach((option) => {
                    option.setAttribute('data-q', qNum);
                    option.setAttribute('tabindex', '0');
                    option.setAttribute('role', 'button');
                });
            });
        }

        buildMVShellChrome();

        // currentSlide is initialized here, accessing global slides and totalSlides defined in the head
        let currentSlide = 1;

        const quizData = [
            { q: 1, answer: 'B' },
            { q: 2, answer: 'A' },
            { q: 3, answer: 'C' },
            { q: 4, answer: 'B' },
            { q: 5, answer: 'B' }
        ];

        const quizAnswers = { 1: 'B', 2: 'A', 3: 'C', 4: 'B', 5: 'B' };

        function showSlide(n) {
            if (window.EDU_SHELL_COURSE && typeof window.__EDU_SHELL_SHOW_SLIDE === 'function') {
                window.__EDU_SHELL_SHOW_SLIDE(n);
                return;
            }

            // Initialize slides if not done yet
            if (!slides || slides.length === 0) {
                slides = document.querySelectorAll('.slide');
                totalSlides = slides.length;
            }

            if (totalSlides === 0) {
                console.warn('No slides found');
                return;
            }

            if (n < 1) n = 1;
            if (n > totalSlides) n = totalSlides;

            slides.forEach((slide, i) => {
                const isActive = i === n - 1;
                slide.classList.toggle('active', isActive);
                slide.setAttribute('aria-hidden', isActive ? 'false' : 'true');
            });

            currentSlide = n;
            updateProgress();
            window.scrollTo({ top: 0, behavior: 'smooth' });
        }

        function nextSlide() {
            if (window.EDU_SHELL_COURSE && typeof window.__EDU_SHELL_NEXT_SLIDE === 'function') {
                window.__EDU_SHELL_NEXT_SLIDE();
                return;
            }
            showSlide(currentSlide + 1);
        }

        function prevSlide() {
            if (window.EDU_SHELL_COURSE && typeof window.__EDU_SHELL_PREV_SLIDE === 'function') {
                window.__EDU_SHELL_PREV_SLIDE();
                return;
            }
            showSlide(currentSlide - 1);
        }

        function updateProgress() {
            if (totalSlides <= 1) return;
            const progress = ((currentSlide - 1) / (totalSlides - 1)) * 100;
            const progressFill = document.getElementById('progress-fill');
            if (progressFill) {
                progressFill.style.width = Math.max(0, Math.min(100, progress)) + '%';
            }
        }

        function selectOption(qNum, answer, el) {
            const container = document.getElementById(`quiz${qNum}-options`);
            const options = container.querySelectorAll('.quiz-option');
            const feedbackDiv = document.getElementById(`quizFeedback${qNum}`);
            const explanationDiv = document.getElementById(`quiz${qNum}-explanation`);

            options.forEach(opt => {
                opt.classList.add('disabled');
            });

            el.classList.add('selected');

            const isCorrect = answer === quizAnswers[qNum];

            // Show feedback message first
            if (feedbackDiv) {
                if (isCorrect) {
                    feedbackDiv.innerHTML = '<div class="highlight-box success"><h4><i class="fas fa-check-circle"></i> Correct!</h4><p>Well done! Your answer is correct.</p></div>';
                } else {
                    feedbackDiv.innerHTML = '<div class="highlight-box" style="background-color: #fee; border-left: 4px solid var(--danger);"><h4><i class="fas fa-times-circle"></i> Incorrect</h4><p>That\'s not the correct answer. The correct answer is highlighted below.</p></div>';
                }
                feedbackDiv.style.display = 'block';
            }

            if (isCorrect) {
                el.classList.add('correct');
            } else {
                el.classList.add('incorrect');
                options.forEach(opt => {
                    if (opt.dataset.answer === quizAnswers[qNum]) {
                        opt.classList.add('correct');
                    }
                });
            }

            if (explanationDiv) explanationDiv.style.display = 'block';

            // Show completion message on last question
            if (qNum === 5) {
                const msg = document.getElementById('completion-message');
                if (msg) msg.style.display = 'block';
            }

        }

        // Check slides immediately when script loads

        // Initialize on load
        document.addEventListener('DOMContentLoaded', () => {
            if (localStorage.getItem('theme') === 'dark') {
                document.body.classList.add('dark-mode');
            }

            if (!window.EDU_SHELL_COURSE) {
                slides = document.querySelectorAll('.slide');
                totalSlides = slides.length;
                showSlide(1);
            }
        });
    

</script>

<!-- EDU_EVIDENCE_FOOTER: auto-updated clinical source trail -->
<section class="edu-evidence-footer" aria-label="Key evidence sources" style="max-width:56rem;margin:2rem auto;padding:1.25rem 1.5rem;border:1px solid #e5e7eb;border-radius:0.75rem;background:#f8fafc;">
  <h2 style="font-size:1.1rem;font-weight:700;color:#0f172a;margin:0 0 0.5rem 0;"><i class="fas fa-book-medical" aria-hidden="true"></i> Key Evidence Sources</h2>
  <p style="font-size:0.85rem;color:#475569;margin:0 0 0.75rem 0;">Primary guidelines and landmark sources for this module. Confirm local protocols and the newest society updates before practice change.</p>
  <ul style="margin:0;padding-left:1.1rem;font-size:0.9rem;color:#1e293b;">
    <li style="margin:0.35rem 0;"><a href="https://pubmed.ncbi.nlm.nih.gov/10793162/" target="_blank" rel="noopener noreferrer" style="color:#1d4ed8;text-decoration:underline;">ARDS Network low-tidal-volume ventilation (6 mL/kg PBW) evidence base</a></li>
    <li style="margin:0.35rem 0;"><a href="https://pubmed.ncbi.nlm.nih.gov/28934525/" target="_blank" rel="noopener noreferrer" style="color:#1d4ed8;text-decoration:underline;">ATS/ESICM/SCCM mechanical ventilation in ARDS guidance</a></li>
    <li style="margin:0.35rem 0;"><a href="https://pubmed.ncbi.nlm.nih.gov/28934525/" target="_blank" rel="noopener noreferrer" style="color:#1d4ed8;text-decoration:underline;">Lung-protective ventilation principles for emergency and critical care</a></li>
    <li style="margin:0.35rem 0;"><a href="https://pubmed.ncbi.nlm.nih.gov/27818331/" target="_blank" rel="noopener noreferrer" style="color:#1d4ed8;text-decoration:underline;">Liberation from mechanical ventilation clinical practice guidelines context</a></li>
  </ul>
  <p style="font-size:0.75rem;color:#64748b;margin:0.75rem 0 0 0;">Evidence trail last reviewed: 2026-07 (portfolio quality pass). Educational content — not a substitute for clinical judgment.</p>
</section>

</body>

</html>
