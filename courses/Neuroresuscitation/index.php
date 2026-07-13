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
$courseTitle = 'Neuroresuscitation in Critical Care';
$courseSubtitle = 'Evidence-Based Management of Post-Cardiac Arrest Brain Injury';
$courseId = (int) ($course_id ?? 0);
$authorName = 'AAliMD';
$courseYear = '2026';
$totalSlides = 25;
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
    error_log('Neuroresuscitation bookmark init failed: ' . $e->getMessage());
}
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

        body[data-course-shell] {
            margin: 0;
            padding: 0;
            background:
                radial-gradient(circle at top left, rgba(99, 102, 241, 0.16), transparent 30%),
                radial-gradient(circle at top right, rgba(20, 184, 166, 0.12), transparent 28%),
                linear-gradient(180deg, #eef2ff 0%, #f8fafc 55%, #ecfeff 100%);
        }

        body[data-course-shell]:is(html[data-theme="dark"], html.dark-mode, body.dark-mode, .dark-mode) {
            background:
                radial-gradient(circle at top left, rgba(129, 140, 248, 0.15), transparent 32%),
                radial-gradient(circle at top right, rgba(94, 234, 212, 0.10), transparent 30%),
                linear-gradient(180deg, #0f172a 0%, #111827 48%, #0b1120 100%);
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
            /* Light Mode (Default) */
            --primary: #4338ca;
            --primary-dark: #312e81;
            --primary-light: #6366f1;
            --primary-glow: rgba(99, 102, 241, 0.34);
            --secondary: #0f766e;
            --secondary-dark: #115e59;
            --accent: #ec4899;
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
            --slide-bg: linear-gradient(135deg, #eef2ff 0%, #eff6ff 48%, #ecfeff 100%);
            --course-id:
                <?php echo (int) $courseId; ?>
            ;
        }

        /* Dark Mode Overrides */
        :is(html[data-theme="dark"], html.dark-mode, body.dark-mode, .dark-mode) {
            --primary: #818cf8;
            --primary-dark: #c7d2fe;
            --primary-light: #4338ca;
            --primary-glow: rgba(129, 140, 248, 0.25);
            --secondary: #5eead4;
            --secondary-dark: #99f6e4;
            --accent: #f472b6;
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
            --slide-bg: linear-gradient(135deg, #0f172a 0%, #111827 52%, #0b1120 100%);
            --course-id:
                <?php echo (int) $courseId; ?>
            ;
        }

        /* Dark Mode Specific Styles */
        :is(html[data-theme="dark"], html.dark-mode, body.dark-mode, .dark-mode) .card,
        :is(html[data-theme="dark"], html.dark-mode, body.dark-mode, .dark-mode) .icon-card {
            box-shadow: 0 10px 15px -3px rgba(0, 0, 0, 0.5);
            border-color: var(--card-border);
        }

        :is(html[data-theme="dark"], html.dark-mode, body.dark-mode, .dark-mode) .header {
            background: linear-gradient(135deg, #1f2a6b 0%, #134e4a 48%, #831843 100%);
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

        body[data-course-shell] .course-shell-drawer__title,
        body[data-course-shell] .course-shell-topbar__title {
            color: var(--primary-dark);
        }

        body[data-course-shell] .course-shell-chip i,
        body[data-course-shell] .course-shell-drawer__item-kind {
            color: var(--secondary);
        }



        /* Theme Toggle Button */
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
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
            transition: all 0.3s ease;
            color: var(--gray-700);
        }

        :is(html[data-theme="dark"], html.dark-mode, body.dark-mode, .dark-mode) .theme-toggle-btn:not(.course-shell-theme-btn) {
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
            background: linear-gradient(135deg, #fef3f2 0%, #fff1f2 100%);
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
            background: linear-gradient(135deg, #fef3f2 0%, #fff1f2 100%);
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
                <div class="progress-bar">
                    <div class="progress-fill" id="progress-fill"></div>
                </div>

    <!-- Slide 1: Title Slide -->

    <!-- Theme Toggle -->

    <div class="slide active" id="slide1">
        <div class="container">
            <div class="header">
                <h1><i class="fas fa-brain"></i> <?php echo htmlspecialchars($courseTitle, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8'); ?></h1>
                <p><?php echo htmlspecialchars($courseSubtitle, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8'); ?> | <?php echo $courseYear; ?> Edition</p>
            </div>
            <div class="content">
                <h2 class="section-title">Clinical Challenge</h2>
                <p style="font-size: 1rem; color: var(--gray-700); line-height: 1.6; margin-bottom: 1rem;">
                    Post-cardiac arrest brain injury affects up to 60% of survivors. The goal of neuroresuscitation is
                    to
                    optimize cerebral recovery through evidence-based interventions targeting oxygenation, temperature,
                    perfusion, and seizure control.
                </p>
                <div class="grid-3">
                    <div class="icon-card">
                        <i class="fas fa-heartbeat"></i>
                        <h3 class="font-bold mb-2">Optimize Perfusion</h3>
                        <p class="text-sm">Maintain adequate cerebral blood flow</p>
                    </div>
                    <div class="icon-card">
                        <i class="fas fa-thermometer-half"></i>
                        <h3 class="font-bold mb-2">Control Temperature</h3>
                        <p class="text-sm">Targeted temperature management</p>
                    </div>
                    <div class="icon-card">
                        <i class="fas fa-brain"></i>
                        <h3 class="font-bold mb-2">Prevent Injury</h3>
                        <p class="text-sm">Seizure prophylaxis and monitoring</p>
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
                        <h4 class="font-bold mb-3" style="color: var(--primary);"><i class="fas fa-stethoscope"></i>
                            Assess & Monitor</h4>
                        <ul class="text-sm space-y-2" style="list-style: none; padding: 0;">
                            <li>• Evaluate neurological status post-cardiac arrest</li>
                            <li>• Interpret multimodal neuromonitoring data</li>
                            <li>• Recognize seizures and status epilepticus</li>
                            <li>• Monitor cerebral perfusion pressure</li>
                        </ul>
                    </div>
                    <div class="card">
                        <h4 class="font-bold mb-3" style="color: var(--primary);"><i class="fas fa-pills"></i> Manage &
                            Treat</h4>
                        <ul class="text-sm space-y-2" style="list-style: none; padding: 0;">
                            <li>• Implement targeted temperature management</li>
                            <li>• Provide seizure prophylaxis and treatment</li>
                            <li>• Optimize sedation and analgesia</li>
                            <li>• Apply evidence-based neuroresuscitation protocols</li>
                        </ul>
                    </div>
                    <div class="card">
                        <h4 class="font-bold mb-3" style="color: var(--primary);"><i class="fas fa-chart-line"></i>
                            Prognosticate</h4>
                        <ul class="text-sm space-y-2" style="list-style: none; padding: 0;">
                            <li>• Use validated prognostic tools</li>
                            <li>• Understand withdrawal of life-sustaining therapy</li>
                            <li>• Communicate prognosis with families</li>
                            <li>• Follow ethical guidelines for brain death</li>
                        </ul>
                    </div>
                    <div class="card">
                        <h4 class="font-bold mb-3" style="color: var(--primary);"><i class="fas fa-book-medical"></i>
                            Apply Guidelines</h4>
                        <ul class="text-sm space-y-2" style="list-style: none; padding: 0;">
                            <li>• Follow current AHA/ILCOR post-arrest updates and specialty guidance</li>
                            <li>• Implement TTM protocols</li>
                            <li>• Use seizure management algorithms</li>
                            <li>• Apply multimodal monitoring standards</li>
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

    <!-- Slide 3: Pathophysiology -->
    <div class="slide" id="slide3">
        <div class="container">
            <div class="header">
                <h1><i class="fas fa-dna"></i> Pathophysiology</h1>
                <p>Brain Injury After Cardiac Arrest</p>
            </div>
            <div class="content">
                <h2 class="section-title">Mechanisms of Post-Cardiac Arrest Brain Injury</h2>
                <div class="grid-2">
                    <div class="card" style="border-left: 4px solid var(--danger);">
                        <h4 class="font-bold mb-2" style="color: var(--danger);">Primary Injury</h4>
                        <ul class="text-sm space-y-2" style="list-style: none; padding: 0;">
                            <li>• Global cerebral ischemia during arrest</li>
                            <li>• Duration-dependent neuronal damage</li>
                            <li>• Selective vulnerability of hippocampus, neocortex</li>
                            <li>• Blood-brain barrier disruption</li>
                        </ul>
                    </div>
                    <div class="card" style="border-left: 4px solid var(--warning);">
                        <h4 class="font-bold mb-2" style="color: var(--warning);">Secondary Injury</h4>
                        <ul class="text-sm space-y-2" style="list-style: none; padding: 0;">
                            <li>• Reperfusion injury and oxidative stress</li>
                            <li>• Mitochondrial dysfunction</li>
                            <li>• Neuroinflammation and apoptosis</li>
                            <li>• Cerebral edema and increased ICP</li>
                        </ul>
                    </div>
                </div>
                <div class="highlight-box mt-4">
                    <h4 class="font-bold"><i class="fas fa-info-circle"></i> Key Concept</h4>
                    <p class="text-sm">The post-cardiac arrest syndrome represents a unique form of critical illness
                        where
                        secondary brain injury can be prevented or mitigated through targeted interventions.</p>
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

    <!-- Slide 4: Initial Assessment -->
    <div class="slide" id="slide4">
        <div class="container">
            <div class="header">
                <h1><i class="fas fa-stethoscope"></i> Initial Assessment</h1>
                <p>Neurological Evaluation Post-ROSC</p>
            </div>
            <div class="content">
                <h2 class="section-title">Structured Neurological Assessment</h2>
                <div class="grid-2">
                    <div class="card">
                        <h4 class="font-bold mb-2"><i class="fas fa-eye"></i> Coma Assessment</h4>
                        <ul class="text-sm space-y-2" style="list-style: none; padding: 0;">
                            <li>• Glasgow Coma Scale (GCS) scoring</li>
                            <li>• Pupil reactivity and size</li>
                            <li>• Corneal and gag reflexes</li>
                            <li>• Motor responses to pain</li>
                        </ul>
                    </div>
                    <div class="card">
                        <h4 class="font-bold mb-2"><i class="fas fa-brain"></i> Seizure Evaluation</h4>
                        <ul class="text-sm space-y-2" style="list-style: none; padding: 0;">
                            <li>• Clinical seizure activity</li>
                            <li>• Myoclonic jerks vs. seizures</li>
                            <li>• Subtle status epilepticus</li>
                            <li>• EEG monitoring indications</li>
                        </ul>
                    </div>
                </div>
                <div class="highlight-box">
                    <h4 class="font-bold"><i class="fas fa-clock"></i> Timing is Critical</h4>
                    <p class="text-sm">Early assessment (within 6-12 hours) is essential for determining candidacy for
                        aggressive neuroresuscitation measures and establishing baseline neurological status.</p>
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

    <!-- Slide 5: Targeted Temperature Management -->
    <div class="slide" id="slide5">
        <div class="container">
            <div class="header">
                <h1><i class="fas fa-thermometer-half"></i> Targeted Temperature Management</h1>
                <p>Temperature Control After Cardiac Arrest</p>
            </div>
            <div class="content">
                <h2 class="section-title">Current Temperature-Control Guidance</h2>
                <div class="grid-2">
                    <div class="card" style="border-left: 4px solid var(--primary);">
                        <h4 class="font-bold mb-2" style="color: var(--primary);">Indications</h4>
                        <ul class="text-sm space-y-2" style="list-style: none; padding: 0;">
                            <li>• Comatose adult survivors of cardiac arrest</li>
                            <li>• Shockable or nonshockable arrest with persistent coma</li>
                            <li>• Post-ROSC patients needing active fever prevention</li>
                            <li>• No meaningful response to verbal commands</li>
                        </ul>
                    </div>
                    <div class="card" style="border-left: 4px solid var(--secondary);">
                        <h4 class="font-bold mb-2" style="color: var(--secondary);">Implementation</h4>
                        <ul class="text-sm space-y-2" style="list-style: none; padding: 0;">
                            <li>• Target temperature: Use a deliberate protocol; no single low target is clearly superior</li>
                            <li>• Duration: Maintain active temperature control for at least 36 hours if a protocol is selected</li>
                            <li>• Controlled rewarming: ≤0.5°C/hour</li>
                            <li>• Continue structured fever prevention during the early post-arrest period</li>
                        </ul>
                    </div>
                </div>
                <div class="highlight-box success">
                    <h4 class="font-bold"><i class="fas fa-check-circle"></i> Key Evidence</h4>
                    <p class="text-sm">Recent trials support deliberate temperature control with aggressive fever
                        prevention rather than routine deep hypothermia for every patient.</p>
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

    <!-- Slide 6: Seizure Management -->
    <div class="slide" id="slide6">
        <div class="container">
            <div class="header">
                <h1><i class="fas fa-bolt"></i> Seizure Management</h1>
                <p>Prevention, Detection & Treatment</p>
            </div>
            <div class="content">
                <h2 class="section-title">Seizures in Post-Cardiac Arrest Care</h2>
                <div class="grid-2">
                    <div class="card">
                        <h4 class="font-bold mb-2"><i class="fas fa-shield-alt"></i> Prophylaxis</h4>
                        <ul class="text-sm space-y-2" style="list-style: none; padding: 0;">
                            <li>• No routine antiseizure prophylaxis for every post-arrest patient</li>
                            <li>• Treat electrographic seizures or status epilepticus when detected</li>
                            <li>• A therapeutic trial of a nonsedating antiseizure medicine may be reasonable on the ictal-interictal continuum</li>
                            <li>• Choose agents that fit hemodynamics, sedation goals, and organ function</li>
                        </ul>
                    </div>
                    <div class="card">
                        <h4 class="font-bold mb-2"><i class="fas fa-exclamation-triangle"></i> Treatment</h4>
                        <ul class="text-sm space-y-2" style="list-style: none; padding: 0;">
                            <li>• Benzodiazepines first-line (midazolam/lorazepam)</li>
                            <li>• Refractory: Propofol or ketamine infusion</li>
                            <li>• Status epilepticus protocol activation</li>
                            <li>• EEG monitoring for subclinical seizures</li>
                        </ul>
                    </div>
                </div>
                <div class="highlight-box warning">
                    <h4 class="font-bold"><i class="fas fa-brain"></i> EEG Monitoring</h4>
                    <p class="text-sm">Continuous EEG recommended for comatose patients. 10-30% have electrographic
                        seizures without clinical signs. Use EEG to detect true seizures, myoclonus with EEG correlate,
                        and ictal-interictal patterns rather than treating every abnormal movement empirically.</p>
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

    <!-- Slide 7: Sedation & Analgesia -->
    <div class="slide" id="slide7">
        <div class="container">
            <div class="header">
                <h1><i class="fas fa-syringe"></i> Sedation & Analgesia</h1>
                <p>Optimizing Neurological Recovery</p>
            </div>
            <div class="content">
                <h2 class="section-title">Sedation Strategies in Neuroresuscitation</h2>
                <div class="grid-2">
                    <div class="card">
                        <h4 class="font-bold mb-2" style="color: var(--success);"><i class="fas fa-balance-scale"></i>
                            Analgesia First</h4>
                        <ul class="text-sm space-y-2" style="list-style: none; padding: 0;">
                            <li>• Opioids: Fentanyl infusion (50-200 mcg/h)</li>
                            <li>• NSAIDs if renal function allows</li>
                            <li>• Acetaminophen for multimodal analgesia</li>
                            <li>• Assess pain regularly using scales</li>
                        </ul>
                    </div>
                    <div class="card">
                        <h4 class="font-bold mb-2" style="color: var(--warning);"><i class="fas fa-moon"></i> Sedation
                        </h4>
                        <ul class="text-sm space-y-2" style="list-style: none; padding: 0;">
                            <li>• Propofol: 20-50 mcg/kg/min infusion</li>
                            <li>• Dexmedetomidine: 0.2-1.5 mcg/kg/h</li>
                            <li>• Reassess sedation daily when clinically safe</li>
                            <li>• Monitor for delirium and withdrawal</li>
                        </ul>
                    </div>
                </div>
                <div class="highlight-box">
                    <h4 class="font-bold"><i class="fas fa-lightbulb"></i> Key Principle</h4>
                    <p class="text-sm">Minimize sedation depth while ensuring patient comfort. Use validated sedation
                        scales (RASS/SAS) and perform wake-up trials only when they will not compromise active
                        temperature control, seizure treatment, or intracranial pressure goals.</p>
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

    <!-- Slide 8: Neuromuscular Blockade -->
    <div class="slide" id="slide8">
        <div class="container">
            <div class="header">
                <h1><i class="fas fa-dumbbell"></i> Neuromuscular Blockade</h1>
                <p>NMB in Post-Cardiac Arrest Care</p>
            </div>
            <div class="content">
                <h2 class="section-title">Role of Paralytics in Neuroresuscitation</h2>
                <div class="grid-2">
                    <div class="card" style="border-left: 4px solid var(--success);">
                        <h4 class="font-bold mb-2" style="color: var(--success);">Indications</h4>
                        <ul class="text-sm space-y-2" style="list-style: none; padding: 0;">
                            <li>• Shivering during TTM (prevents rewarming)</li>
                            <li>• Ventilation dyssynchrony</li>
                            <li>• Refractory seizures (adjunctive)</li>
                            <li>• Therapeutic hypothermia induction</li>
                        </ul>
                    </div>
                    <div class="card" style="border-left: 4px solid var(--warning);">
                        <h4 class="font-bold mb-2" style="color: var(--warning);">Monitoring</h4>
                        <ul class="text-sm space-y-2" style="list-style: none; padding: 0;">
                            <li>• Ensure adequate analgesia and sedation before paralysis</li>
                            <li>• Use train-of-four monitoring when paralytics continue</li>
                            <li>• BIS can be an adjunct, not a substitute for clinical judgment</li>
                            <li>• Reassess the need for blockade as soon as the trigger improves</li>
                            <li>• Avoid prolonged blockade (>48 hours)</li>
                        </ul>
                    </div>
                </div>
                <div class="highlight-box warning">
                    <h4 class="font-bold"><i class="fas fa-exclamation-triangle"></i> Critical Care</h4>
                    <p class="text-sm">Neuromuscular blockade masks seizures and prevents neurological assessment.
                        Use only when absolutely necessary, pair it with continuous sedation/analgesia, and monitor
                        closely for complications.</p>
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

    <!-- Slide 9: Cerebral Perfusion Pressure -->
    <div class="slide" id="slide9">
        <div class="container">
            <div class="header">
                <h1><i class="fas fa-heart"></i> Cerebral Perfusion Pressure</h1>
                <p>CPP Management & Optimization</p>
            </div>
            <div class="content">
                <h2 class="section-title">Maintaining Adequate Cerebral Blood Flow</h2>
                <div class="grid-2">
                    <div class="card">
                        <h4 class="font-bold mb-2"><i class="fas fa-calculator"></i> Calculation</h4>
                        <ul class="text-sm space-y-2" style="list-style: none; padding: 0;">
                            <li>• CPP = MAP - ICP</li>
                            <li>• Target CPP: 60-70 mmHg</li>
                            <li>• Individualize based on autoregulation</li>
                            <li>• Monitor continuously when ICP elevated</li>
                        </ul>
                    </div>
                    <div class="card">
                        <h4 class="font-bold mb-2"><i class="fas fa-cogs"></i> Optimization</h4>
                        <ul class="text-sm space-y-2" style="list-style: none; padding: 0;">
                            <li>• Maintain MAP at least 65 mmHg and individualize higher goals when needed</li>
                            <li>• Vasopressors: choose the agent that restores pressure without worsening ischemia</li>
                            <li>• Fluid resuscitation as needed</li>
                            <li>• Avoid hypotension at all costs</li>
                        </ul>
                    </div>
                </div>
                <div class="highlight-box">
                    <h4 class="font-bold"><i class="fas fa-lightbulb"></i> Evidence</h4>
                    <p class="text-sm">Current AHA guidance emphasizes avoiding hypotension and maintaining a MAP of at
                        least 65 mmHg after ROSC. Higher targets can be individualized, but no single vasopressor or
                        universal high-MAP strategy is clearly superior for every patient.</p>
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

    <!-- Slide 10: Multimodal Monitoring -->
    <div class="slide" id="slide10">
        <div class="container">
            <div class="header">
                <h1><i class="fas fa-chart-line"></i> Multimodal Monitoring</h1>
                <p>Advanced Neurological Assessment</p>
            </div>
            <div class="content">
                <h2 class="section-title">Comprehensive Neuromonitoring Strategies</h2>
                <div class="grid-3">
                    <div class="icon-card">
                        <i class="fas fa-wave-square"></i>
                        <h3 class="font-bold mb-2">EEG</h3>
                        <p class="text-sm">Seizure detection, burst suppression</p>
                    </div>
                    <div class="icon-card">
                        <i class="fas fa-brain"></i>
                        <h3 class="font-bold mb-2">ICP</h3>
                        <p class="text-sm">Intracranial pressure monitoring</p>
                    </div>
                    <div class="icon-card">
                        <i class="fas fa-tachometer-alt"></i>
                        <h3 class="font-bold mb-2">PbtO2</h3>
                        <p class="text-sm">Brain tissue oxygenation</p>
                    </div>
                    <div class="icon-card">
                        <i class="fas fa-microscope"></i>
                        <h3 class="font-bold mb-2">SjvO2</h3>
                        <p class="text-sm">Jugular venous saturation</p>
                    </div>
                    <div class="icon-card">
                        <i class="fas fa-dna"></i>
                        <h3 class="font-bold mb-2">Microdialysis</h3>
                        <p class="text-sm">Metabolic monitoring</p>
                    </div>
                    <div class="icon-card">
                        <i class="fas fa-eye"></i>
                        <h3 class="font-bold mb-2">Pupillometry</h3>
                        <p class="text-sm">Quantitative pupil assessment</p>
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

    <!-- Slide 11: Prognostication -->
    <div class="slide" id="slide11">
        <div class="container">
            <div class="header">
                <h1><i class="fas fa-chart-bar"></i> Neurological Prognostication</h1>
                <p>Evidence-Based Assessment Tools</p>
            </div>
            <div class="content">
                <h2 class="section-title">Predicting Outcome After Cardiac Arrest</h2>
                <div class="grid-2">
                    <div class="card" style="border-left: 4px solid var(--success);">
                        <h4 class="font-bold mb-2" style="color: var(--success);">Good Prognosis Indicators</h4>
                        <ul class="text-sm space-y-2" style="list-style: none; padding: 0;">
                            <li>• Early pupillary light reflex (within 24h)</li>
                            <li>• Motor response to pain within 72h</li>
                            <li>• Short-latency SSEPs present</li>
                            <li>• EEG reactivity and continuity</li>
                        </ul>
                    </div>
                    <div class="card" style="border-left: 4px solid var(--danger);">
                        <h4 class="font-bold mb-2" style="color: var(--danger);">Poor Prognosis Indicators</h4>
                        <ul class="text-sm space-y-2" style="list-style: none; padding: 0;">
                            <li>• Bilateral absent pupillary reflexes at 72h</li>
                            <li>• Bilateral absent corneal reflexes</li>
                            <li>• Absent N20 SSEP waveforms</li>
                            <li>• Burst suppression or status epilepticus</li>
                        </ul>
                    </div>
                </div>
                <div class="highlight-box warning">
                    <h4 class="font-bold"><i class="fas fa-exclamation-triangle"></i> Timing Matters</h4>
                    <p class="text-sm">Avoid early prognostication. In most patients, prognostic decisions should wait
                            until at least 72 hours after ROSC or after rewarming and clearance of confounders such as
                            sedation, paralysis, and major metabolic derangement.</p>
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

    <!-- Slide 12: Biomarkers -->
    <div class="slide" id="slide12">
        <div class="container">
            <div class="header">
                <h1><i class="fas fa-vial"></i> Biomarkers in Prognostication</h1>
                <p>NSE, S100B & Other Laboratory Tests</p>
            </div>
            <div class="content">
                <h2 class="section-title">Laboratory Assessment of Brain Injury</h2>
                <div class="grid-2">
                    <div class="card">
                        <h4 class="font-bold mb-2"><i class="fas fa-brain"></i> Neuron-Specific Enolase (NSE)</h4>
                        <ul class="text-sm space-y-2" style="list-style: none; padding: 0;">
                            <li>• Peak at 48-72 hours post-arrest</li>
                            <li>• Rising or very high values can support poor-outcome prediction</li>
                            <li>• >60 ng/mL is often used as a high-specificity signal</li>
                            <li>• False positives with hemolysis</li>
                        </ul>
                    </div>
                    <div class="card">
                        <h4 class="font-bold mb-2"><i class="fas fa-dna"></i> S100B Protein</h4>
                        <ul class="text-sm space-y-2" style="list-style: none; padding: 0;">
                            <li>• Glial cell marker</li>
                            <li>• Elevated in brain injury</li>
                            <li>• Less specific than NSE</li>
                            <li>• Affected by extracranial sources</li>
                        </ul>
                    </div>
                </div>
                <div class="highlight-box">
                    <h4 class="font-bold"><i class="fas fa-info-circle"></i> Clinical Application</h4>
                    <p class="text-sm">Biomarkers should be used as adjuncts to clinical and electrophysiological
                        assessment. No single biomarker has sufficient sensitivity/specificity to guide decisions alone.
                    </p>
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

    <!-- Slide 13: Early Mobility -->
    <div class="slide" id="slide13">
        <div class="container">
            <div class="header">
                <h1><i class="fas fa-walking"></i> Early Mobility</h1>
                <p>Rehabilitation in Neuro-ICU</p>
            </div>
            <div class="content">
                <h2 class="section-title">Mobility Protocols Post-Cardiac Arrest</h2>
                <div class="grid-2">
                    <div class="card">
                        <h4 class="font-bold mb-2" style="color: var(--success);"><i class="fas fa-check-circle"></i>
                            Benefits</h4>
                        <ul class="text-sm space-y-2" style="list-style: none; padding: 0;">
                            <li>• Improved functional outcomes</li>
                            <li>• Reduced ICU-acquired weakness</li>
                            <li>• Shorter duration of mechanical ventilation</li>
                            <li>• Decreased delirium incidence</li>
                        </ul>
                    </div>
                    <div class="card">
                        <h4 class="font-bold mb-2" style="color: var(--primary);"><i class="fas fa-clock"></i>
                            Implementation</h4>
                        <ul class="text-sm space-y-2" style="list-style: none; padding: 0;">
                            <li>• Start within 24-48 hours if stable</li>
                            <li>• Passive range of motion initially</li>
                            <li>• Progress to sitting, standing, walking</li>
                            <li>• Involve physical therapy early</li>
                        </ul>
                    </div>
                </div>
                <div class="highlight-box success">
                    <h4 class="font-bold"><i class="fas fa-trophy"></i> Evidence</h4>
                    <p class="text-sm">Early mobility protocols reduce complications and improve long-term neurological
                        outcomes. Start with passive exercises and progress based on patient tolerance and stability.
                    </p>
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

    <!-- Slide 14: Family Communication -->
    <div class="slide" id="slide14">
        <div class="container">
            <div class="header">
                <h1><i class="fas fa-users"></i> Family Communication</h1>
                <p>Prognosis Discussion & Support</p>
            </div>
            <div class="content">
                <h2 class="section-title">Communicating with Families</h2>
                <div class="grid-2">
                    <div class="card">
                        <h4 class="font-bold mb-2"><i class="fas fa-hand-holding-heart"></i> Initial Discussion</h4>
                        <ul class="text-sm space-y-2" style="list-style: none; padding: 0;">
                            <li>• Provide clear, honest information</li>
                            <li>• Avoid false hope but remain supportive</li>
                            <li>• Use family meetings for complex discussions</li>
                            <li>• Include palliative care consultation early</li>
                        </ul>
                    </div>
                    <div class="card">
                        <h4 class="font-bold mb-2"><i class="fas fa-clock"></i> Timing</h4>
                        <ul class="text-sm space-y-2" style="list-style: none; padding: 0;">
                            <li>• Initial prognosis: 48-72 hours</li>
                            <li>• Updated assessments: Days 3-5</li>
                            <li>• Final recommendations: Day 7</li>
                            <li>• Ongoing communication throughout</li>
                        </ul>
                    </div>
                </div>
                <div class="highlight-box">
                    <h4 class="font-bold"><i class="fas fa-balance-scale"></i> Ethical Considerations</h4>
                    <p class="text-sm">Balance hope with realistic expectations. Involve ethics consultation for complex
                        cases. Focus on patient dignity and family support throughout the process.</p>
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

    <!-- Slide 15: Withdrawal of Life Support -->
    <div class="slide" id="slide15">
        <div class="container">
            <div class="header">
                <h1><i class="fas fa-heart-broken"></i> Withdrawal of Life Support</h1>
                <p>Ethical Decision-Making</p>
            </div>
            <div class="content">
                <h2 class="section-title">Guidelines for WLST in Post-Cardiac Arrest</h2>
                <div class="grid-2">
                    <div class="card" style="border-left: 4px solid var(--danger);">
                        <h4 class="font-bold mb-2" style="color: var(--danger);">Criteria for Consideration</h4>
                        <ul class="text-sm space-y-2" style="list-style: none; padding: 0;">
                            <li>• Persistent coma after confounders such as sedation, paralysis, and metabolic derangement are addressed</li>
                            <li>• Multimodal poor prognostic indicators rather than any single sign</li>
                            <li>• Timing delayed until recommended post-arrest prognostication windows are reached</li>
                            <li>• Patient/family wishes documented</li>
                        </ul>
                    </div>
                    <div class="card" style="border-left: 4px solid var(--warning);">
                        <h4 class="font-bold mb-2" style="color: var(--warning);">Process</h4>
                        <ul class="text-sm space-y-2" style="list-style: none; padding: 0;">
                            <li>• Multidisciplinary team discussion</li>
                            <li>• Family meeting with all providers</li>
                            <li>• Ethics consultation if conflict</li>
                            <li>• Comfort care planning</li>
                        </ul>
                    </div>
                </div>
                <div class="highlight-box warning">
                    <h4 class="font-bold"><i class="fas fa-gavel"></i> Legal Considerations</h4>
                    <p class="text-sm">Follow institutional policies and local laws. Document all discussions and
                        decisions. Involve palliative care and spiritual care services for comprehensive support.</p>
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

    <!-- Slide 16: Brain Death -->
    <div class="slide" id="slide16">
        <div class="container">
            <div class="header">
                <h1><i class="fas fa-skull-crossbones"></i> Brain Death Determination</h1>
                <p>Medical and Legal Criteria</p>
            </div>
            <div class="content">
                <h2 class="section-title">Clinical Diagnosis of Brain Death</h2>
                <div class="grid-2">
                    <div class="card">
                        <h4 class="font-bold mb-2"><i class="fas fa-stethoscope"></i> Prerequisites</h4>
                        <ul class="text-sm space-y-2" style="list-style: none; padding: 0;">
                            <li>• Known irreversible cause of coma</li>
                            <li>• Exclusion of confounding factors</li>
                            <li>• Normothermia (core temp ≥36°C)</li>
                            <li>• No residual sedation/neuromuscular blockade</li>
                        </ul>
                    </div>
                    <div class="card">
                        <h4 class="font-bold mb-2"><i class="fas fa-brain"></i> Clinical Examination</h4>
                        <ul class="text-sm space-y-2" style="list-style: none; padding: 0;">
                            <li>• Coma (GCS 3, no motor response)</li>
                            <li>• Absent brainstem reflexes</li>
                            <li>• Apnea testing to the required PaCO2 threshold per current policy</li>
                            <li>• Number of examinations and interval vary by jurisdiction and institutional policy</li>
                        </ul>
                    </div>
                </div>
                <div class="highlight-box">
                    <h4 class="font-bold"><i class="fas fa-file-contract"></i> Legal Requirements</h4>
                    <p class="text-sm">Brain death determination requires specific training and credentialing.
                        Ancillary testing (EEG, cerebral angiography) may be required in some jurisdictions or when
                        clinical exam is inconclusive.</p>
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

    <!-- Slide 17: Quality Improvement -->
    <div class="slide" id="slide17">
        <div class="container">
            <div class="header">
                <h1><i class="fas fa-chart-pie"></i> Quality Improvement</h1>
                <p>Measuring & Improving Outcomes</p>
            </div>
            <div class="content">
                <h2 class="section-title">Performance Metrics in Neuroresuscitation</h2>
                <div class="grid-3">
                    <div class="icon-card">
                        <i class="fas fa-percentage"></i>
                        <h3 class="font-bold mb-2">Survival Rates</h3>
                        <p class="text-sm">ROSC, 24h survival, discharge survival</p>
                    </div>
                    <div class="icon-card">
                        <i class="fas fa-brain"></i>
                        <h3 class="font-bold mb-2">Neurological Outcomes</h3>
                        <p class="text-sm">CPC scores 1-2 at discharge</p>
                    </div>
                    <div class="icon-card">
                        <i class="fas fa-clock"></i>
                        <h3 class="font-bold mb-2">Process Metrics</h3>
                        <p class="text-sm">TTM initiation, EEG monitoring</p>
                    </div>
                    <div class="icon-card">
                        <i class="fas fa-users"></i>
                        <h3 class="font-bold mb-2">Family Experience</h3>
                        <p class="text-sm">Communication quality, support services</p>
                    </div>
                    <div class="icon-card">
                        <i class="fas fa-dollar-sign"></i>
                        <h3 class="font-bold mb-2">Cost Effectiveness</h3>
                        <p class="text-sm">Resource utilization, length of stay</p>
                    </div>
                    <div class="icon-card">
                        <i class="fas fa-graduation-cap"></i>
                        <h3 class="font-bold mb-2">Education</h3>
                        <p class="text-sm">Staff training, protocol compliance</p>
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

    <!-- Slide 18: Current Guidelines -->
    <div class="slide" id="slide18">
        <div class="container">
            <div class="header">
                <h1><i class="fas fa-book-medical"></i> Current Guidelines</h1>
                <p>AHA/ILCOR 2025 and Current Specialty Guidance</p>
            </div>
            <div class="content">
                <h2 class="section-title">Evidence-Based Recommendations</h2>
                <div class="grid-2">
                    <div class="card" style="border-left: 4px solid var(--primary);">
                        <h4 class="font-bold mb-2" style="color: var(--primary);">TTM Updates</h4>
                        <ul class="text-sm space-y-2" style="list-style: none; padding: 0;">
                            <li>• No single target such as 33°C or 36°C is clearly superior for all patients</li>
                            <li>• Maintain active temperature control for at least 36 hours, then continue fever prevention</li>
                            <li>• Individualize based on patient factors</li>
                            <li>• Avoid routine rapid cold-fluid prehospital cooling</li>
                        </ul>
                    </div>
                    <div class="card" style="border-left: 4px solid var(--secondary);">
                        <h4 class="font-bold mb-2" style="color: var(--secondary);">Monitoring Advances</h4>
                        <ul class="text-sm space-y-2" style="list-style: none; padding: 0;">
                            <li>• Continuous EEG for seizure detection</li>
                            <li>• ICP monitoring in select patients</li>
                            <li>• Advanced pupillometry</li>
                            <li>• Cerebral oximetry (investigational)</li>
                        </ul>
                    </div>
                </div>
                <div class="highlight-box success">
                    <h4 class="font-bold"><i class="fas fa-star"></i> Key Changes</h4>
                    <p class="text-sm">Current guidance emphasizes deliberate temperature control, aggressive fever
                        prevention, delayed multimodal prognostication, and avoidance of self-fulfilling early WLST decisions.</p>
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

    <!-- Slide 19: Quiz Start -->
    <div class="slide" id="slide19">
        <div class="container">
            <div class="header">
                <h1><i class="fas fa-question-circle"></i> Knowledge Assessment</h1>
                <p>Test Your Understanding</p>
            </div>
            <div class="content">
                <h2 class="section-title">Neuroresuscitation Quiz</h2>
                <div class="question-box">
                    <p class="text-lg font-bold mb-4">Test your knowledge of neuroresuscitation principles with 5
                        interactive questions.</p>
                    <div class="text-center">
                        <i class="fas fa-brain text-6xl text-purple-500 mb-4"></i>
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

    <!-- Slide 20: Quiz Question 1 -->
    <div class="slide" id="slide20">
        <div class="container">
            <div class="header">
                <h1><i class="fas fa-question-circle"></i> Question 1</h1>
                <p>Targeted Temperature Management</p>
            </div>
            <div class="content">
                <div class="question-box">
                    <p class="text-lg font-bold mb-4">According to current post-cardiac arrest temperature-control guidance,
                        what is the minimum duration commonly used when a protocol is selected?</p>
                </div>
                <div class="quiz-options">
                    <div class="quiz-option" data-on-click="selectQuizAnswer(this, 0, 1)">
                        <div class="option-letter">A</div>
                        <div class="option-text">12 hours minimum</div>
                    </div>
                    <div class="quiz-option" data-on-click="selectQuizAnswer(this, 1, 1)">
                        <div class="option-letter">B</div>
                        <div class="option-text">36 hours minimum</div>
                    </div>
                    <div class="quiz-option" data-on-click="selectQuizAnswer(this, 2, 1)">
                        <div class="option-letter">C</div>
                        <div class="option-text">48 hours minimum</div>
                    </div>
                    <div class="quiz-option" data-on-click="selectQuizAnswer(this, 3, 1)">
                        <div class="option-letter">D</div>
                        <div class="option-text">72 hours minimum</div>
                    </div>
                </div>
                <div id="quizExplanation1" class="quiz-explanation" style="display: none;">
                    <div class="explanation-content">
                        <h4><i class="fas fa-check-circle"></i> Correct Answer: B</h4>
                    <p>Current guidance supports at least 36 hours of active temperature control when a protocol is used,
                            followed by continued fever prevention during the early post-arrest period.</p>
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

    <!-- Slide 21: Quiz Question 2 -->
    <div class="slide" id="slide21">
        <div class="container">
            <div class="header">
                <h1><i class="fas fa-question-circle"></i> Question 2</h1>
                <p>Seizure Management</p>
            </div>
            <div class="content">
                <div class="question-box">
                    <p class="text-lg font-bold mb-4">What percentage of comatose post-cardiac arrest patients have
                        electrographic seizures detectable only by EEG?</p>
                </div>
                <div class="quiz-options">
                    <div class="quiz-option" data-on-click="selectQuizAnswer(this, 0, 2)">
                        <div class="option-letter">A</div>
                        <div class="option-text">5-10%</div>
                    </div>
                    <div class="quiz-option" data-on-click="selectQuizAnswer(this, 1, 2)">
                        <div class="option-letter">B</div>
                        <div class="option-text">10-20%</div>
                    </div>
                    <div class="quiz-option" data-on-click="selectQuizAnswer(this, 2, 2)">
                        <div class="option-letter">C</div>
                        <div class="option-text">20-30%</div>
                    </div>
                    <div class="quiz-option" data-on-click="selectQuizAnswer(this, 3, 2)">
                        <div class="option-letter">D</div>
                        <div class="option-text">30-40%</div>
                    </div>
                </div>
                <div id="quizExplanation2" class="quiz-explanation" style="display: none;">
                    <div class="explanation-content">
                        <h4><i class="fas fa-check-circle"></i> Correct Answer: C</h4>
                        <p>20-30% of comatose post-cardiac arrest patients have electrographic seizures without clinical
                            manifestations. Continuous EEG monitoring is essential for detection and treatment.</p>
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

    <!-- Slide 22: Quiz Question 3 -->
    <div class="slide" id="slide22">
        <div class="container">
            <div class="header">
                <h1><i class="fas fa-question-circle"></i> Question 3</h1>
                <p>Prognostication</p>
            </div>
            <div class="content">
                <div class="question-box">
                    <p class="text-lg font-bold mb-4">Which prognostic indicator has the highest specificity for poor
                        neurological outcome when present 72 hours after cardiac arrest?</p>
                </div>
                <div class="quiz-options">
                    <div class="quiz-option" data-on-click="selectQuizAnswer(this, 0, 3)">
                        <div class="option-letter">A</div>
                        <div class="option-text">Absent pupillary light reflexes</div>
                    </div>
                    <div class="quiz-option" data-on-click="selectQuizAnswer(this, 1, 3)">
                        <div class="option-letter">B</div>
                        <div class="option-text">Absent corneal reflexes</div>
                    </div>
                    <div class="quiz-option" data-on-click="selectQuizAnswer(this, 2, 3)">
                        <div class="option-letter">C</div>
                        <div class="option-text">Absent N20 SSEP waveforms</div>
                    </div>
                    <div class="quiz-option" data-on-click="selectQuizAnswer(this, 3, 3)">
                        <div class="option-letter">D</div>
                        <div class="option-text">Burst suppression on EEG</div>
                    </div>
                </div>
                <div id="quizExplanation3" class="quiz-explanation" style="display: none;">
                    <div class="explanation-content">
                        <h4><i class="fas fa-check-circle"></i> Correct Answer: C</h4>
                        <p>Bilateral absent N20 SSEP waveforms at 72 hours have extremely high specificity for poor
                            neurological outcome, but they should still be interpreted within a multimodal prognostication strategy.</p>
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

    <!-- Slide 23: Quiz Question 4 -->
    <div class="slide" id="slide23">
        <div class="container">
            <div class="header">
                <h1><i class="fas fa-question-circle"></i> Question 4</h1>
                <p>Cerebral Perfusion Pressure</p>
            </div>
            <div class="content">
                <div class="question-box">
                    <p class="text-lg font-bold mb-4">What is the target cerebral perfusion pressure (CPP) range for
                        most post-cardiac arrest patients with intracranial hypertension?</p>
                </div>
                <div class="quiz-options">
                    <div class="quiz-option" data-on-click="selectQuizAnswer(this, 0, 4)">
                        <div class="option-letter">A</div>
                        <div class="option-text">40-50 mmHg</div>
                    </div>
                    <div class="quiz-option" data-on-click="selectQuizAnswer(this, 1, 4)">
                        <div class="option-letter">B</div>
                        <div class="option-text">50-60 mmHg</div>
                    </div>
                    <div class="quiz-option" data-on-click="selectQuizAnswer(this, 2, 4)">
                        <div class="option-letter">C</div>
                        <div class="option-text">60-70 mmHg</div>
                    </div>
                    <div class="quiz-option" data-on-click="selectQuizAnswer(this, 3, 4)">
                        <div class="option-letter">D</div>
                        <div class="option-text">70-80 mmHg</div>
                    </div>
                </div>
                <div id="quizExplanation4" class="quiz-explanation" style="display: none;">
                    <div class="explanation-content">
                        <h4><i class="fas fa-check-circle"></i> Correct Answer: C</h4>
                        <p>The target CPP is generally 60-70 mmHg for most patients. Higher targets (70-80 mmHg) may be
                            needed during the early post-arrest period when autoregulation is impaired.</p>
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

    <!-- Slide 24: Quiz Question 5 -->
    <div class="slide" id="slide24">
        <div class="container">
            <div class="header">
                <h1><i class="fas fa-question-circle"></i> Question 5</h1>
                <p>Biomarkers</p>
            </div>
            <div class="content">
                <div class="question-box">
                    <p class="text-lg font-bold mb-4">At what NSE level does the test have high specificity (>90%) for
                        predicting poor neurological outcome?</p>
                </div>
                <div class="quiz-options">
                    <div class="quiz-option" data-on-click="selectQuizAnswer(this, 0, 5)">
                        <div class="option-letter">A</div>
                        <div class="option-text">> 20 ng/mL</div>
                    </div>
                    <div class="quiz-option" data-on-click="selectQuizAnswer(this, 1, 5)">
                        <div class="option-letter">B</div>
                        <div class="option-text">> 33 ng/mL</div>
                    </div>
                    <div class="quiz-option" data-on-click="selectQuizAnswer(this, 2, 5)">
                        <div class="option-letter">C</div>
                        <div class="option-text">> 60 ng/mL</div>
                    </div>
                    <div class="quiz-option" data-on-click="selectQuizAnswer(this, 3, 5)">
                        <div class="option-letter">D</div>
                        <div class="option-text">> 100 ng/mL</div>
                    </div>
                </div>
                <div id="quizExplanation5" class="quiz-explanation" style="display: none;">
                    <div class="explanation-content">
                        <h4><i class="fas fa-check-circle"></i> Correct Answer: C</h4>
                        <p>NSE >60 ng/mL measured 48-72 hours post-arrest has high specificity (>90%) for poor
                            neurological outcome, but it should support a multimodal prognostic discussion rather than
                            drive withdrawal decisions by itself.</p>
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

    <!-- Slide 25: Course Completion -->
    <div class="slide" id="slide25">
        <div class="container">
            <div class="header">
                <h1><i class="fas fa-trophy"></i> Course Completed!</h1>
                <p>Neuroresuscitation Mastery - Evidence-Based Practice</p>
            </div>
            <div class="content">
                <h2 class="section-title">Key Takeaways & Guidelines</h2>
                <div class="grid-2">
                    <div class="card" style="border-left: 4px solid var(--success);">
                        <h4 class="font-bold mb-3" style="color: var(--success);"><i class="fas fa-check-circle"></i>
                            Core Principles</h4>
                        <ul class="text-sm space-y-2" style="list-style: none; padding: 0;">
                            <li>• Prevent secondary brain injury</li>
                            <li>• Optimize cerebral perfusion</li>
                            <li>• Control temperature and seizures</li>
                            <li>• Monitor neurological status</li>
                            <li>• Use multimodal prognostication</li>
                        </ul>
                    </div>
                    <div class="card" style="border-left: 4px solid var(--primary);">
                        <h4 class="font-bold mb-3" style="color: var(--primary);"><i class="fas fa-book-medical"></i>
                            Current Guidelines</h4>
                        <ul class="text-sm space-y-2" style="list-style: none; padding: 0;">
                            <li>• AHA 2025 adult post-cardiac-arrest care update</li>
                            <li>• Continuous EEG and seizure-pattern interpretation</li>
                            <li>• Delayed multimodal neuroprognostication</li>
                            <li>• MAP ≥65 mmHg with individualized hemodynamic goals</li>
                            <li>• Structured survivorship and rehabilitation planning</li>
                        </ul>
                    </div>
                </div>

                <div class="text-center mt-6">
                    <div
                        class="bg-gradient-to-r from-purple-50 to-blue-50 p-8 rounded-lg mb-6 border border-purple-200">
                        <i class="fas fa-graduation-cap text-6xl text-purple-600 mb-4"></i>
                        <h2 class="text-2xl font-bold text-purple-800 mb-2">Congratulations!</h2>
                        <p class="text-lg text-purple-700">You have successfully completed the comprehensive
                            Neuroresuscitation course.</p>
                        <p class="text-sm text-purple-600 mt-2">Evidence-based practice for optimal neurological
                            recovery</p>
                    </div>
                    <button class="btn js-complete-btn" data-on-click="handleCourseCompletion()">Complete Course</button>
                </div>
                <div class="text-center mt-8 text-sm text-gray-500">
                    <p>Based on current AHA/ILCOR post-cardiac-arrest updates, neurocritical care recommendations, and current evidence in neurocritical
                        care.</p>
                    <p class="mt-2"><strong>References:</strong> AHA 2025 post-cardiac-arrest care, ILCOR evidence reviews, and current neurocritical care literature</p>
                </div>
                                <div class="card mt-4">
                    <h4 class="font-bold mb-3"><i class="fas fa-diagram-project"></i> Clinical algorithm table</h4>
                    <table style="width:100%; border-collapse: collapse;">
                        <tbody>
                            <tr>
                                <td style="padding:0.75rem; border-bottom:1px solid #e5e7eb; width:34%;"><strong>Airway or oxygenation instability</strong></td>
                                <td style="padding:0.75rem; border-bottom:1px solid #e5e7eb;">Secure ABCs before advanced neuro goals</td>
                            </tr>
                            <tr>
                                <td style="padding:0.75rem; border-bottom:1px solid #e5e7eb; width:34%;"><strong>ICP, seizure, or herniation concern</strong></td>
                                <td style="padding:0.75rem; border-bottom:1px solid #e5e7eb;">Start targeted neuroprotective measures immediately</td>
                            </tr>
                            <tr>
                                <td style="padding:0.75rem; border-bottom:1px solid #e5e7eb; width:34%;"><strong>Worsening exam or CPP concern</strong></td>
                                <td style="padding:0.75rem; border-bottom:1px solid #e5e7eb;">Repeat imaging, optimize perfusion, and escalate specialist support</td>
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

            </main>
        </div>
    </div>

    <script nonce="<?php echo $cspNonce; ?>">
        let currentSlide = 1;
        const totalSlides = <?php echo (int) $totalSlides; ?>;
        let currentQuestion = 0;
        const neuroresuscitationSlideRegistry = [
            { number: 1, id: 'intro', kind: 'intro', label: 'Start Here' },
            { number: 2, id: 'objectives', kind: 'content', label: 'Learning Objectives' },
            { number: 3, id: 'pathophysiology', kind: 'content', label: 'Pathophysiology' },
            { number: 4, id: 'assessment', kind: 'content', label: 'Initial Assessment' },
            { number: 5, id: 'temperature-control', kind: 'content', label: 'Temperature Control' },
            { number: 6, id: 'seizure-management', kind: 'content', label: 'Seizure Management' },
            { number: 7, id: 'sedation-analgesia', kind: 'content', label: 'Sedation & Analgesia' },
            { number: 8, id: 'neuromuscular-blockade', kind: 'content', label: 'Neuromuscular Blockade' },
            { number: 9, id: 'cpp', kind: 'content', label: 'CPP & MAP Targets' },
            { number: 10, id: 'monitoring', kind: 'content', label: 'Multimodal Monitoring' },
            { number: 11, id: 'prognostication', kind: 'content', label: 'Prognostication' },
            { number: 12, id: 'biomarkers', kind: 'content', label: 'Biomarkers' },
            { number: 13, id: 'early-mobility', kind: 'content', label: 'Early Mobility' },
            { number: 14, id: 'family-communication', kind: 'content', label: 'Family Communication' },
            { number: 15, id: 'wlst', kind: 'content', label: 'Withdrawal of Support' },
            { number: 16, id: 'brain-death', kind: 'content', label: 'Brain Death' },
            { number: 17, id: 'quality-improvement', kind: 'content', label: 'Quality Improvement' },
            { number: 18, id: 'guidelines', kind: 'content', label: 'Current Guidelines' },
            { number: 19, id: 'quiz-start', kind: 'quiz', label: 'Quiz Start' },
            { number: 20, id: 'quiz-1', kind: 'quiz', label: 'Quiz 1' },
            { number: 21, id: 'quiz-2', kind: 'quiz', label: 'Quiz 2' },
            { number: 22, id: 'quiz-3', kind: 'quiz', label: 'Quiz 3' },
            { number: 23, id: 'quiz-4', kind: 'quiz', label: 'Quiz 4' },
            { number: 24, id: 'quiz-5', kind: 'quiz', label: 'Quiz 5' },
            { number: 25, id: 'completion', kind: 'completion', label: 'Finish' }
        ];

        const questions = [
            {
                question: "According to current post-cardiac arrest temperature-control guidance, what is the minimum duration commonly used when a protocol is selected?",
                options: ["12 hours minimum", "36 hours minimum", "48 hours minimum", "72 hours minimum"],
                correct: 1,
                explanation: "Current guidance commonly uses at least 36 hours of active temperature control when a protocol is selected, followed by ongoing fever prevention during the early post-arrest period."
            },
            {
                question: "What percentage of comatose post-cardiac arrest patients have electrographic seizures detectable only by EEG?",
                options: ["5-10%", "10-20%", "20-30%", "30-40%"],
                correct: 2,
                explanation: "20-30% of comatose post-cardiac arrest patients have electrographic seizures without clinical manifestations. Continuous EEG monitoring is essential for detection and treatment."
            },
            {
                question: "Which prognostic indicator has the highest specificity for poor neurological outcome when present 72 hours after cardiac arrest?",
                options: ["Absent pupillary light reflexes", "Absent corneal reflexes", "Absent N20 SSEP waveforms", "Burst suppression on EEG"],
                correct: 2,
                explanation: "Bilateral absent N20 SSEP waveforms at 72 hours have extremely high specificity for poor neurological outcome, but they should still be interpreted within a multimodal prognostication strategy."
            },
            {
                question: "What is the target cerebral perfusion pressure (CPP) range for most post-cardiac arrest patients with intracranial hypertension?",
                options: ["40-50 mmHg", "50-60 mmHg", "60-70 mmHg", "70-80 mmHg"],
                correct: 2,
                explanation: "The target CPP is generally 60-70 mmHg for most patients. Higher targets (70-80 mmHg) may be needed during the early post-arrest period when autoregulation is impaired."
            },
            {
                question: "At what NSE level does the test have high specificity (>90%) for predicting poor neurological outcome?",
                options: ["> 20 ng/mL", "> 33 ng/mL", "> 60 ng/mL", "> 100 ng/mL"],
                correct: 2,
                explanation: "NSE >60 ng/mL measured 48-72 hours post-arrest has high specificity (>90%) for poor neurological outcome, but it should support a multimodal prognostic discussion rather than drive withdrawal decisions by itself."
            }
        ];

        function buildNeuroresuscitationShellChrome() {
            const navContainer = document.getElementById('course-shell-drawer-nav');
            if (!navContainer) {
                return;
            }

            const kindLabels = {
                intro: 'Start',
                content: 'Module',
                quiz: 'Quiz',
                completion: 'Finish'
            };

            neuroresuscitationSlideRegistry.forEach((entry) => {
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

            document.querySelectorAll('.quiz-option').forEach((option) => {
                if (!(option instanceof HTMLElement)) {
                    return;
                }

                option.setAttribute('role', 'button');
                option.setAttribute('tabindex', '0');
                if (option.dataset.neuroQuizKeybound === '1') {
                    return;
                }

                option.dataset.neuroQuizKeybound = '1';
                option.addEventListener('keydown', (event) => {
                    if (event.key !== 'Enter' && event.key !== ' ') {
                        return;
                    }

                    event.preventDefault();
                    option.click();
                });
            });
        }

        buildNeuroresuscitationShellChrome();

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
                opt.setAttribute('aria-disabled', 'true');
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
                // Go to next quiz slide (20, 21, 22, 23, 24)
                showSlide(19 + currentQuestion + 1);
            } else {
                // Quiz completed, go to completion slide (slide 25)
                showSlide(25);
            }
        }

        function startQuiz() {
            currentQuestion = 0;
            loadQuestion();
            showSlide(20);
        }

        function closeAuthorBox() {
            document.getElementById('author-box').style.display = 'none';
        }

        function showCopyrightInfo() {
            alert('© 2026 Emergency Medicine Education Platform\n\nAll content is for educational purposes only and is not intended as medical advice.\n\nCreated by AAliMD 🇸🇦\n\nReferences and guidelines cited are current as of 2026.');
        }

        function resetPresentation() {
            document.querySelectorAll('[id$="-details"]').forEach(container => container.innerHTML = '');
            const authorBox = document.getElementById('author-box');
            if (authorBox) authorBox.style.display = 'flex';
            showSlide(1);
        }

        function selectQuizAnswer(element, selectedIndex, questionNumber) {
            const correctAnswers = [1, 2, 2, 2, 2];
            const correctIndex = correctAnswers[questionNumber - 1];
            const options = element.parentElement.querySelectorAll('.quiz-option');
            const explanationDiv = document.getElementById(`quizExplanation${questionNumber}`);
            const nextBtn = document.getElementById(`nextBtn${questionNumber}`);
            const isCorrect = selectedIndex === correctIndex;

            element.classList.add('selected');
            options.forEach((opt) => {
                opt.classList.add('disabled');
                opt.setAttribute('aria-disabled', 'true');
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
            if (window.EDU_SHELL_COURSE) {
                return;
            }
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
    <li style="margin:0.35rem 0;"><a href="https://pubmed.ncbi.nlm.nih.gov/31662037/" target="_blank" rel="noopener noreferrer" style="color:#1d4ed8;text-decoration:underline;">AHA/ASA acute stroke and neuroresuscitation frameworks</a></li>
    <li style="margin:0.35rem 0;"><a href="https://cpr.heart.org/en/resuscitation-science/cpr-and-ecc-guidelines" target="_blank" rel="noopener noreferrer" style="color:#1d4ed8;text-decoration:underline;">ILCOR / AHA CPR & ECC neuroprotective post-arrest care</a></li>
  </ul>
  <p style="font-size:0.75rem;color:#64748b;margin:0.75rem 0 0 0;">Evidence trail last reviewed: 2026-07 (portfolio quality pass). Educational content — not a substitute for clinical judgment.</p>
</section>

</body>

</html>
