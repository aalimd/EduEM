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
$courseTitle = 'Blood Component Therapy';
$courseSubtitle = 'Clinical Assessment & Management';
$courseId = (int) ($course_id ?? 0);
$authorName = 'AAliMD';
$courseYear = '2026';
$totalSlides = 24;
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
    error_log('BloodComponents bookmark init failed: ' . $e->getMessage());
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

    <!-- Font Awesome 6 -->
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
        body {
            font-family: Inter, sans-serif;
            margin: 0;
            padding: 0;
            background: #f8fafc;
        }

        .progress-bar {
            height: 4px;
            background: #e5e7eb;
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            z-index: 1000;
        }

        .progress-fill {
            height: 100%;
            background: #ef4444;
            width: 0%;
            transition: width 0.3s;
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
            box-shadow: 0 4px 12px rgba(var(--primary-rgb, 59, 130, 246), 0.4);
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
            box-shadow: 0 4px 12px rgba(var(--primary-rgb, 239, 68, 68), 0.4);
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
            padding: 0 18px;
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
            --primary: #b91c1c;
            --primary-dark: #7f1d1d;
            --primary-light: #ef4444;
            --primary-glow: rgba(239, 68, 68, 0.32);
            --secondary: #d97706;
            --secondary-dark: #b45309;
            --success: #22c55e;
            --warning: #f59e0b;
            --info: #06b6d4;
            --light: #fefefe;
            --dark: #0f172a;
            --accent: #0f766e;
            --course-id:
                <?php echo (int) $courseId; ?>
            ;
        }

        /* Dark Mode Colors */
        :is(html[data-theme="dark"], html.dark-mode, body.dark-mode, .dark-mode) {
            --primary: #f87171;
            --primary-dark: #fecaca;
            --primary-light: #b91c1c;
            --primary-glow: rgba(248, 113, 113, 0.22);
            --secondary: #fbbf24;
            --secondary-dark: #fde68a;
            --accent: #5eead4;
            --light: #1e293b;
            --dark: #f8fafc;
        }

        :is(html[data-theme="dark"], html.dark-mode, body.dark-mode, .dark-mode) .container {
            background-color: #1e293b;
            color: #f8fafc;
        }

        :is(html[data-theme="dark"], html.dark-mode, body.dark-mode, .dark-mode) .slide {
            background-color: #0f172a;
        }

        :is(html[data-theme="dark"], html.dark-mode, body.dark-mode, .dark-mode) .header {
            background: linear-gradient(135deg, #0f172a, #ef4444);
        }

        :is(html[data-theme="dark"], html.dark-mode, body.dark-mode, .dark-mode) h1,
        :is(html[data-theme="dark"], html.dark-mode, body.dark-mode, .dark-mode) h2,
        :is(html[data-theme="dark"], html.dark-mode, body.dark-mode, .dark-mode) h3,
        :is(html[data-theme="dark"], html.dark-mode, body.dark-mode, .dark-mode) h4,
        :is(html[data-theme="dark"], html.dark-mode, body.dark-mode, .dark-mode) h5,
        :is(html[data-theme="dark"], html.dark-mode, body.dark-mode, .dark-mode) p {
            color: #f8fafc !important;
        }

        :is(html[data-theme="dark"], html.dark-mode, body.dark-mode, .dark-mode) .icon-card,
        :is(html[data-theme="dark"], html.dark-mode, body.dark-mode, .dark-mode) .quiz-option {
            background-color: #334155;
            border-color: #475569;
            color: #f8fafc;
        }

        :is(html[data-theme="dark"], html.dark-mode, body.dark-mode, .dark-mode) .text-gray-600,
        :is(html[data-theme="dark"], html.dark-mode, body.dark-mode, .dark-mode) .text-gray-700,
        :is(html[data-theme="dark"], html.dark-mode, body.dark-mode, .dark-mode) .text-gray-800 {
            color: #cbd5e1 !important;
        }

        :is(html[data-theme="dark"], html.dark-mode, body.dark-mode, .dark-mode) .bg-blue-50,
        :is(html[data-theme="dark"], html.dark-mode, body.dark-mode, .dark-mode) .bg-green-50,
        :is(html[data-theme="dark"], html.dark-mode, body.dark-mode, .dark-mode) .bg-yellow-50,
        :is(html[data-theme="dark"], html.dark-mode, body.dark-mode, .dark-mode) .bg-red-50,
        :is(html[data-theme="dark"], html.dark-mode, body.dark-mode, .dark-mode) .bg-orange-50,
        :is(html[data-theme="dark"], html.dark-mode, body.dark-mode, .dark-mode) .bg-purple-50,
        :is(html[data-theme="dark"], html.dark-mode, body.dark-mode, .dark-mode) .bg-pink-50,
        :is(html[data-theme="dark"], html.dark-mode, body.dark-mode, .dark-mode) .bg-teal-50,
        :is(html[data-theme="dark"], html.dark-mode, body.dark-mode, .dark-mode) .bg-gray-50,
        :is(html[data-theme="dark"], html.dark-mode, body.dark-mode, .dark-mode) .bg-indigo-50,
        :is(html[data-theme="dark"], html.dark-mode, body.dark-mode, .dark-mode) .bg-gray-100,
        :is(html[data-theme="dark"], html.dark-mode, body.dark-mode, .dark-mode) .highlight-box,
        :is(html[data-theme="dark"], html.dark-mode, body.dark-mode, .dark-mode) .quiz-explanation,
        :is(html[data-theme="dark"], html.dark-mode, body.dark-mode, .dark-mode) .bg-green-100,
        :is(html[data-theme="dark"], html.dark-mode, body.dark-mode, .dark-mode) .bg-red-100 {
            background-color: #334155 !important;
            border-color: #475569 !important;
            color: #f8fafc !important;
        }

        /* Specific Fix for white backgrounds if any */
        :is(html[data-theme="dark"], html.dark-mode, body.dark-mode, .dark-mode) .bg-white {
            background-color: #1e293b !important;
            color: #f8fafc !important;
            border: 1px solid #475569;
        }

        /* Quiz Option States in Dark Mode */
        :is(html[data-theme="dark"], html.dark-mode, body.dark-mode, .dark-mode) .quiz-option:hover {
            background-color: #475569 !important;
        }

        :is(html[data-theme="dark"], html.dark-mode, body.dark-mode, .dark-mode) .quiz-option.selected {
            background-color: #3b82f6 !important;
            border-color: #60a5fa !important;
            color: #ffffff !important;
        }

        :is(html[data-theme="dark"], html.dark-mode, body.dark-mode, .dark-mode) .quiz-option.correct {
            background-color: #166534 !important;
            border-color: #22c55e !important;
            color: #ffffff !important;
        }

        :is(html[data-theme="dark"], html.dark-mode, body.dark-mode, .dark-mode) .quiz-option.incorrect {
            background-color: #991b1b !important;
            border-color: #ef4444 !important;
            color: #ffffff !important;
        }

        /* Ensure text visibility inside options */
        :is(html[data-theme="dark"], html.dark-mode, body.dark-mode, .dark-mode) .quiz-option span {
            color: inherit !important;
        }

        :is(html[data-theme="dark"], html.dark-mode, body.dark-mode, .dark-mode) .text-blue-800,
        :is(html[data-theme="dark"], html.dark-mode, body.dark-mode, .dark-mode) .text-green-800,
        :is(html[data-theme="dark"], html.dark-mode, body.dark-mode, .dark-mode) .text-yellow-800,
        :is(html[data-theme="dark"], html.dark-mode, body.dark-mode, .dark-mode) .text-red-800,
        :is(html[data-theme="dark"], html.dark-mode, body.dark-mode, .dark-mode) .text-orange-800,
        :is(html[data-theme="dark"], html.dark-mode, body.dark-mode, .dark-mode) .text-purple-800,
        :is(html[data-theme="dark"], html.dark-mode, body.dark-mode, .dark-mode) .text-pink-800,
        :is(html[data-theme="dark"], html.dark-mode, body.dark-mode, .dark-mode) .text-teal-800,
        :is(html[data-theme="dark"], html.dark-mode, body.dark-mode, .dark-mode) .text-gray-800,
        :is(html[data-theme="dark"], html.dark-mode, body.dark-mode, .dark-mode) .text-blue-700,
        :is(html[data-theme="dark"], html.dark-mode, body.dark-mode, .dark-mode) .text-green-700,
        :is(html[data-theme="dark"], html.dark-mode, body.dark-mode, .dark-mode) .text-yellow-700,
        :is(html[data-theme="dark"], html.dark-mode, body.dark-mode, .dark-mode) .text-red-700,
        :is(html[data-theme="dark"], html.dark-mode, body.dark-mode, .dark-mode) .text-orange-700,
        :is(html[data-theme="dark"], html.dark-mode, body.dark-mode, .dark-mode) .text-purple-700,
        :is(html[data-theme="dark"], html.dark-mode, body.dark-mode, .dark-mode) .text-pink-700,
        :is(html[data-theme="dark"], html.dark-mode, body.dark-mode, .dark-mode) .text-teal-700,
        :is(html[data-theme="dark"], html.dark-mode, body.dark-mode, .dark-mode) .text-gray-700,
        :is(html[data-theme="dark"], html.dark-mode, body.dark-mode, .dark-mode) .text-green-600,
        :is(html[data-theme="dark"], html.dark-mode, body.dark-mode, .dark-mode) .text-red-600,
        :is(html[data-theme="dark"], html.dark-mode, body.dark-mode, .dark-mode) .text-indigo-700,
        :is(html[data-theme="dark"], html.dark-mode, body.dark-mode, .dark-mode) .text-indigo-500 {
            color: #e2e8f0 !important;
        }

        /* Table Fixes */
        :is(html[data-theme="dark"], html.dark-mode, body.dark-mode, .dark-mode) table,
        :is(html[data-theme="dark"], html.dark-mode, body.dark-mode, .dark-mode) th,
        :is(html[data-theme="dark"], html.dark-mode, body.dark-mode, .dark-mode) td {
            border-color: #475569 !important;
            color: #f8fafc !important;
            background-color: #1e293b !important;
        }

        :is(html[data-theme="dark"], html.dark-mode, body.dark-mode, .dark-mode) tr.hover\:bg-gray-50:hover {
            background-color: #334155 !important;
        }

        /* Toggle Button */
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

        .theme-toggle-btn:hover {
            transform: scale(1.1);
        }

        html {
            scroll-behavior: smooth;
        }

        body {
            font-family: 'Inter', sans-serif;
            background-color: var(--light);
            color: var(--dark);
            -webkit-font-smoothing: antialiased;
            -moz-osx-font-smoothing: grayscale;
            transition: background-color 0.3s ease, color 0.3s ease;
            background:
                radial-gradient(circle at top left, rgba(239, 68, 68, 0.14), transparent 28%),
                radial-gradient(circle at top right, rgba(217, 119, 6, 0.12), transparent 26%),
                #f8fafc;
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
            background: white;
            border-radius: 16px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
            overflow: hidden;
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
            background: var(--light);
            border-radius: 12px;
            padding: 1.5rem;
            text-align: center;
            transition: transform 0.3s ease, box-shadow 0.3s ease, border-color 0.3s ease;
            cursor: pointer;
            border: 2px solid transparent;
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

        .highlight-box {
            background: #f0fdfa;
            border-left: 5px solid var(--primary);
            padding: 1.5rem;
            margin: 1.5rem 0;
            border-radius: 8px;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.1);
        }

        .highlight-box h3 {
            margin-bottom: 0.75rem;
            color: var(--primary);
        }

        .highlight-box p {
            margin: 0;
            color: var(--dark);
        }

        /* Fallback styles for Tailwind classes */
        .text-lg {
            font-size: 1.125rem;
            line-height: 1.75rem;
        }

        .text-gray-600 {
            color: #4b5563;
        }

        .mb-6 {
            margin-bottom: 1.5rem;
        }

        .mb-2 {
            margin-bottom: 0.5rem;
        }

        .mb-3 {
            margin-bottom: 0.75rem;
        }

        .mb-4 {
            margin-bottom: 1rem;
        }

        .mt-6 {
            margin-top: 1.5rem;
        }

        .mt-8 {
            margin-top: 2rem;
        }

        .font-bold {
            font-weight: 700;
        }

        .text-xl {
            font-size: 1.25rem;
            line-height: 1.75rem;
        }

        .text-4xl {
            font-size: 2.25rem;
            line-height: 2.5rem;
        }

        .grid {
            display: grid;
        }

        .grid-cols-2 {
            grid-template-columns: repeat(2, minmax(0, 1fr));
        }

        .gap-6 {
            gap: 1.5rem;
        }

        .space-y-2>*+* {
            margin-top: 0.5rem;
        }

        .p-6 {
            padding: 1.5rem;
        }

        .rounded-lg {
            border-radius: 0.5rem;
        }

        .bg-red-50 {
            background-color: #fef2f2;
        }

        .bg-blue-50 {
            background-color: #eff6ff;
        }

        .bg-green-50 {
            background-color: #f0fdf4;
        }

        .bg-orange-50 {
            background-color: #fff7ed;
        }

        .bg-purple-50 {
            background-color: #faf5ff;
        }

        .text-red-800 {
            color: #991b1b;
        }

        .text-blue-800 {
            color: #1e40af;
        }

        .text-green-800 {
            color: #166534;
        }

        .text-orange-800 {
            color: #9a3412;
        }

        .text-purple-800 {
            color: #5b21b6;
        }

        .border-l-4 {
            border-left-width: 4px;
        }

        .border-red-500 {
            border-color: #ef4444;
        }

        .border-orange-500 {
            border-color: #f97316;
        }

        .border-green-500 {
            border-color: #22c55e;
        }

        .text-center {
            text-align: center;
        }

        .mr-2 {
            margin-right: 0.5rem;
        }

        .mr-3 {
            margin-right: 0.75rem;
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
        }

        .copyright-btn:hover {
            background: var(--secondary);
            transform: scale(1.1);
            box-shadow: 0 4px 12px rgba(var(--primary-rgb, 239, 68, 68), 0.4);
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
            margin: 0;
            padding: 0;
            background:
                radial-gradient(circle at top left, rgba(239, 68, 68, 0.16), transparent 28%),
                radial-gradient(circle at top right, rgba(245, 158, 11, 0.12), transparent 26%),
                linear-gradient(180deg, #fff7ed 0%, #fff8f5 35%, #f8fafc 100%);
        }

        body[data-course-shell]:is(html[data-theme="dark"], html.dark-mode, body.dark-mode, .dark-mode) {
            background:
                radial-gradient(circle at top left, rgba(248, 113, 113, 0.15), transparent 30%),
                radial-gradient(circle at top right, rgba(251, 191, 36, 0.10), transparent 28%),
                linear-gradient(180deg, #111827 0%, #0f172a 48%, #0b1120 100%);
        }

        body[data-course-shell] .course-shell-drawer__title,
        body[data-course-shell] .course-shell-topbar__title {
            color: var(--primary-dark);
        }

        body[data-course-shell] .course-shell-chip i,
        body[data-course-shell] .course-shell-drawer__item-kind {
            color: var(--secondary);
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
    <div class="slide active" id="slide1">
        <div class="container">
            <div class="header">
                <h1><i class="fas fa-tint pulse"></i> <?php echo htmlspecialchars($courseTitle, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8'); ?></h1>
                <p><?php echo htmlspecialchars($courseSubtitle, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8'); ?> | <?php echo $courseYear; ?> Edition</p>
                <p>Evidence-Based Practice in Emergency Medicine</p>
            </div>
            <div class="content">
                <h2 class="section-title">Understanding Blood Transfusion Science</h2>
                <p class="text-lg text-gray-600 mb-6">Blood component therapy represents one of medicine's most
                    sophisticated interventions, requiring precise understanding of hematology, immunology, and clinical
                    decision-making. This course provides current evidence-based guidelines for safe and effective blood component therapy in emergency and critical care settings as of 2026.</p>
                <div class="highlight-box">
                    <h3>Course Objectives</h3>
                    <p>Master the scientific principles and clinical applications of blood component therapy through
                        evidence-based guidelines and systematic progression from basic concepts to advanced clinical
                        scenarios.</p>
                </div>
                <div class="nav-buttons">
                    <div></div>
                    <button class="btn" data-on-click="nextSlide()">Begin Evidence-Based Learning <i
                            class="fas fa-arrow-right"></i></button>
                </div>
            </div>
        </div>
    </div>

    <!-- Slide 2: Evidence-Based Foundation -->
    <div class="slide" id="slide2">
        <div class="container">
            <div class="header">
                <h1>Evidence-Based Foundation</h1>
                <p>Scientific Basis for Transfusion Practice</p>
            </div>
            <div class="content">
                <h2 class="section-title">Why Evidence Matters in Transfusion Medicine</h2>
                <p class="text-lg text-gray-600 mb-6">Blood transfusion carries both life-saving potential and
                    significant risks. Evidence-based practice ensures optimal patient outcomes through systematic
                    review of clinical trials, meta-analyses, and guideline development.</p>
                <div class="grid grid-cols-2 gap-6">
                    <div class="bg-blue-50 p-6 rounded-lg">
                        <h3 class="font-bold text-xl mb-3 text-blue-800"><i
                                class="fas fa-microscope mr-2"></i>Scientific Evidence</h3>
                        <ul class="space-y-2">
                            <li><strong>RCTs & Meta-analyses:</strong> High-level evidence for transfusion thresholds
                            </li>
                            <li><strong>Cohort Studies:</strong> Real-world outcomes and complications</li>
                            <li><strong>Systematic Reviews:</strong> Comprehensive guideline development</li>
                            <li><strong>Observational Data:</strong> Long-term safety monitoring</li>
                        </ul>
                    </div>
                    <div class="bg-green-50 p-6 rounded-lg">
                        <h3 class="font-bold text-xl mb-3 text-green-800"><i
                                class="fas fa-balance-scale mr-2"></i>Clinical Guidelines</h3>
                        <ul class="space-y-2">
                            <li><strong>AABB:</strong> Standards for Blood Banks and Transfusion Services</li>
                            <li><strong>WHO:</strong> Transfusion safety and hemovigilance guidance</li>
                            <li><strong>ISTH:</strong> Hemostasis and thrombosis guidance relevant to transfusion practice</li>
                            <li><strong>ACS/trauma programs:</strong> Massive transfusion and trauma resuscitation protocols</li>
                        </ul>
                    </div>
                </div>
                <div class="highlight-box mt-6">
                    <h3>Learning Progression</h3>
                    <p>This course follows a systematic approach: from cellular hematology → clinical indications →
                        transfusion practice → complications → quality assurance. Each concept builds upon previous
                        knowledge with supporting evidence.</p>
                </div>
                <div class="nav-buttons">
                    <button class="btn btn-secondary" data-on-click="prevSlide()"><i class="fas fa-arrow-left"></i>
                        Previous</button>
                    <button class="btn" data-on-click="nextSlide()">Next: Cellular Foundations <i
                            class="fas fa-arrow-right"></i></button>
                </div>
            </div>
        </div>
    </div>

    <!-- Slide 3: Cellular Foundations -->
    <div class="slide" id="slide3">
        <div class="container">
            <div class="header">
                <h1>Cellular Foundations</h1>
                <p>Hematopoietic Cells and Their Functions</p>
            </div>
            <div class="content">
                <h2 class="section-title">Understanding Blood Cell Physiology</h2>
                <p class="text-lg text-gray-600 mb-6">Blood components are specialized cells and proteins derived from
                    whole blood through centrifugation and separation. Each component serves specific physiological
                    functions that must be understood before clinical application.</p>
                <div class="grid grid-cols-2 gap-6">
                    <div class="bg-red-50 p-6 rounded-lg">
                        <h3 class="font-bold text-xl mb-3 text-red-800"><i class="fas fa-tint mr-2"></i>Erythrocytes
                            (Red Blood Cells)</h3>
                        <ul class="space-y-2">
                            <li><strong>Function:</strong> Oxygen transport via hemoglobin</li>
                            <li><strong>Lifespan:</strong> 120 days in circulation</li>
                            <li><strong>Production:</strong> Erythropoietin-driven erythropoiesis</li>
                            <li><strong>Storage:</strong> CPD-A1 preservative, 42-day shelf life</li>
                        </ul>
                    </div>
                    <div class="bg-blue-50 p-6 rounded-lg">
                        <h3 class="font-bold text-xl mb-3 text-blue-800"><i class="fas fa-th-large mr-2"></i>Platelets
                        </h3>
                        <ul class="space-y-2">
                            <li><strong>Function:</strong> Primary hemostasis and clot formation</li>
                            <li><strong>Lifespan:</strong> 7-10 days in circulation</li>
                            <li><strong>Production:</strong> Thrombopoietin-regulated megakaryopoiesis</li>
                            <li><strong>Storage:</strong> Room temperature, 5-day shelf life</li>
                        </ul>
                    </div>
                </div>
                <div class="highlight-box mt-6">
                    <h3>Key Evidence: Component Separation</h3>
                    <p>Apheresis technology allows selective harvesting of specific blood components while returning
                        non-targeted cells to the donor. This maximizes utilization of each donation and improves
                        component purity (AABB Standards 5.1.5).</p>
                </div>
                <div class="nav-buttons">
                    <button class="btn btn-secondary" data-on-click="prevSlide()"><i class="fas fa-arrow-left"></i>
                        Previous</button>
                    <button class="btn" data-on-click="nextSlide()">Next: Plasma Proteins <i
                            class="fas fa-arrow-right"></i></button>
                </div>
            </div>
        </div>
    </div>

    <!-- Slide 4: Plasma Proteins -->
    <div class="slide" id="slide4">
        <div class="container">
            <div class="header">
                <h1>Plasma Proteins</h1>
                <p>Coagulation Factors and Plasma Components</p>
            </div>
            <div class="content">
                <h2 class="section-title">Understanding Plasma-Derived Products</h2>
                <p class="text-lg text-gray-600 mb-6">Plasma contains over 300 proteins essential for hemostasis.
                    Component therapy allows targeted replacement of specific clotting factors while minimizing
                    unnecessary protein exposure.</p>
                <div class="grid grid-cols-2 gap-6">
                    <div class="bg-yellow-50 p-6 rounded-lg">
                        <h3 class="font-bold text-xl mb-3 text-yellow-800"><i class="fas fa-snowflake mr-2"></i>Fresh
                            Frozen Plasma (FFP)</h3>
                        <ul class="space-y-2">
                            <li><strong>Composition:</strong> All coagulation factors (I-XIII) at normal levels</li>
                            <li><strong>Volume:</strong> 200-250 mL per unit</li>
                            <li><strong>Storage:</strong> -18°C or colder, 1-year shelf life</li>
                            <li><strong>Thawing:</strong> 30-45 minutes at 37°C</li>
                        </ul>
                    </div>
                    <div class="bg-green-50 p-6 rounded-lg">
                        <h3 class="font-bold text-xl mb-3 text-green-800"><i
                                class="fas fa-cubes mr-2"></i>Cryoprecipitate</h3>
                        <ul class="space-y-2">
                            <li><strong>Composition:</strong> Fibrinogen, Factor VIII, vWF, Factor XIII</li>
                            <li><strong>Volume:</strong> 10-15 mL per unit (pooled)</li>
                            <li><strong>Storage:</strong> -18°C or colder, 1-year shelf life</li>
                            <li><strong>Indications:</strong> Hypofibrinogenemia; selective factor replacement mainly when
                                specific concentrates are unavailable</li>
                        </ul>
                    </div>
                </div>
                <div class="highlight-box mt-6">
                    <h3>Key Evidence: Factor Concentrations</h3>
                    <p>FFP provides approximately 200-250 IU of each coagulation factor per unit, while cryoprecipitate
                        concentrates fibrinogen (150-250 mg/unit) and Factor VIII (80-120 IU/unit). This targeted
                        approach reduces transfusion volume while maintaining efficacy (ISTH Guidelines 2022).</p>
                </div>
                <div class="nav-buttons">
                    <button class="btn btn-secondary" data-on-click="prevSlide()"><i class="fas fa-arrow-left"></i>
                        Previous</button>
                    <button class="btn" data-on-click="nextSlide()">Next: Storage & Preservation <i
                            class="fas fa-arrow-right"></i></button>
                </div>
            </div>
        </div>
    </div>

    <!-- Slide 5: Storage & Preservation -->
    <div class="slide" id="slide5">
        <div class="container">
            <div class="header">
                <h1>Storage & Preservation</h1>
                <p>Science of Blood Component Stability</p>
            </div>
            <div class="content">
                <h2 class="section-title">Preservation Solutions and Storage Conditions</h2>
                <p class="text-lg text-gray-600 mb-6">Blood components require specific storage conditions to maintain
                    cellular integrity and protein function. Understanding preservation science ensures component
                    efficacy and patient safety.</p>
                <div class="grid grid-cols-2 gap-6">
                    <div class="bg-red-50 p-6 rounded-lg">
                        <h3 class="font-bold text-xl mb-3 text-red-800"><i
                                class="fas fa-thermometer-half mr-2"></i>Erythrocyte Storage</h3>
                        <ul class="space-y-2">
                            <li><strong>Preservative:</strong> CPD-A1 (citrate, phosphate, dextrose, adenine)</li>
                            <li><strong>Temperature:</strong> 1-6°C (refrigerated)</li>
                            <li><strong>Shelf Life:</strong> 42 days with 85% post-transfusion viability</li>
                            <li><strong>Changes:</strong> Progressive reduction in 2,3-DPG levels</li>
                        </ul>
                    </div>
                    <div class="bg-blue-50 p-6 rounded-lg">
                        <h3 class="font-bold text-xl mb-3 text-blue-800"><i class="fas fa-home mr-2"></i>Platelet
                            Storage</h3>
                        <ul class="space-y-2">
                            <li><strong>Preservative:</strong> Platelet additive solution (PAS)</li>
                            <li><strong>Temperature:</strong> 20-24°C with continuous agitation</li>
                            <li><strong>Shelf Life:</strong> 5 days due to bacterial contamination risk</li>
                            <li><strong>Monitoring:</strong> pH >6.2 for optimal function</li>
                        </ul>
                    </div>
                </div>
                <div class="highlight-box mt-6">
                    <h3>Key Evidence: Storage Lesion</h3>
                    <p>Prolonged storage causes measurable cellular changes ("storage lesion"), but randomized trials
                        have not shown routine outcome benefit from using only fresher RBC units. Standard-issue blood is
                        appropriate for most patients.</p>
                </div>
                <div class="nav-buttons">
                    <button class="btn btn-secondary" data-on-click="prevSlide()"><i class="fas fa-arrow-left"></i>
                        Previous</button>
                    <button class="btn" data-on-click="nextSlide()">Next: Evidence-Based Thresholds <i
                            class="fas fa-arrow-right"></i></button>
                </div>
            </div>
        </div>
    </div>

    <!-- Slide 6: Evidence-Based Thresholds -->
    <div class="slide" id="slide6">
        <div class="container">
            <div class="header">
                <h1>Evidence-Based Thresholds</h1>
                <p>When to Transfuse: RBC Guidelines</p>
            </div>
            <div class="content">
                <h2 class="section-title">Red Blood Cell Transfusion Thresholds</h2>
                <p class="text-lg text-gray-600 mb-6">Clinical trials have established evidence-based hemoglobin
                    thresholds for transfusion. These guidelines balance oxygen delivery needs with transfusion risks.
                </p>
                <div class="grid grid-cols-2 gap-6">
                    <div class="bg-red-50 p-6 rounded-lg">
                        <h3 class="font-bold text-xl mb-3 text-red-800"><i
                                class="fas fa-heartbeat mr-2"></i>Hospitalized Patients</h3>
                        <ul class="space-y-2">
                            <li><strong>Stable hospitalized adults:</strong> Restrictive threshold around Hgb &lt;7 g/dL</li>
                            <li><strong>Preexisting cardiovascular disease:</strong> Clinicians may choose a threshold around 8 g/dL</li>
                            <li><strong>Acute coronary syndrome:</strong> Use individualized transfusion decisions; no
                                single hemoglobin threshold is firmly established</li>
                            <li><strong>Upper GI bleeding:</strong> Restrictive strategy around 7 g/dL remains standard in most patients</li>
                        </ul>
                    </div>
                    <div class="bg-blue-50 p-6 rounded-lg">
                        <h3 class="font-bold text-xl mb-3 text-blue-800"><i class="fas fa-procedures mr-2"></i>Surgical
                            Patients</h3>
                        <ul class="space-y-2">
                            <li><strong>Cardiac surgery:</strong> Many teams use a restrictive threshold around 7.5 g/dL</li>
                            <li><strong>Orthopedic surgery:</strong> Clinicians may choose a threshold around 8 g/dL</li>
                            <li><strong>Active operative bleeding:</strong> Decisions must follow the whole clinical picture, not hemoglobin alone</li>
                            <li><strong>Postoperative patients:</strong> Reassess symptoms, perfusion, and ongoing losses rather than transfusing reflexively</li>
                        </ul>
                    </div>
                </div>
                <div class="highlight-box mt-6">
                    <h3>Key Evidence: TRICS III Trial (NEJM 2019)</h3>
                    <p>Among cardiac surgery patients, a restrictive transfusion strategy (Hgb &lt;7.5 g/dL) was
                            noninferior to a liberal strategy for major postoperative outcomes. This supports
                            restrictive transfusion practice across many hospitalized adult populations when the patient
                            is hemodynamically stable.</p>
                </div>
                <div class="nav-buttons">
                    <button class="btn btn-secondary" data-on-click="prevSlide()"><i class="fas fa-arrow-left"></i>
                        Previous</button>
                    <button class="btn" data-on-click="nextSlide()">Next: Platelet Thresholds <i
                            class="fas fa-arrow-right"></i></button>
                </div>
            </div>
        </div>
    </div>

    <!-- Slide 7: Platelet Thresholds -->
    <div class="slide" id="slide7">
        <div class="container">
            <div class="header">
                <h1>Platelet Thresholds</h1>
                <p>Evidence-Based Platelet Transfusion Guidelines</p>
            </div>
            <div class="content">
                <h2 class="section-title">When to Transfuse Platelets</h2>
                <p class="text-lg text-gray-600 mb-6">Platelet transfusion decisions require balancing bleeding risk
                    with alloimmunization potential. Evidence-based thresholds guide clinical practice.</p>
                <div class="grid grid-cols-2 gap-6">
                    <div class="bg-blue-50 p-6 rounded-lg">
                        <h3 class="font-bold text-xl mb-3 text-blue-800"><i
                                class="fas fa-shield-alt mr-2"></i>Prophylactic Transfusion</h3>
                        <ul class="space-y-2">
                            <li><strong>Stable hypoproliferative thrombocytopenia:</strong> &lt;10,000 /μL</li>
                            <li><strong>Hematologic malignancy without major bleeding:</strong> &lt;10,000 /μL</li>
                            <li><strong>Compressible central venous catheter placement:</strong> Often &lt;10,000 /μL</li>
                            <li><strong>Low-risk interventional procedures:</strong> Follow local policy; many use about 20,000 /μL</li>
                        </ul>
                    </div>
                    <div class="bg-green-50 p-6 rounded-lg">
                        <h3 class="font-bold text-xl mb-3 text-green-800"><i
                                class="fas fa-exclamation-triangle mr-2"></i>Therapeutic Transfusion</h3>
                        <ul class="space-y-2">
                            <li><strong>Major non-neuraxial surgery:</strong> &lt;50,000 /μL</li>
                            <li><strong>Active bleeding:</strong> Use the platelet count, bleeding severity, and cause together</li>
                            <li><strong>Critical-site surgery:</strong> Neurosurgical and ocular procedures often require higher local specialist targets</li>
                            <li><strong>Platelet dysfunction without thrombocytopenia:</strong> Transfuse selectively, not reflexively</li>
                        </ul>
                    </div>
                </div>
                <div class="highlight-box mt-6">
                    <h3>Key Evidence: AABB/ICTMG Platelet Guidance</h3>
                    <p>Current platelet guidance supports a prophylactic threshold around 10,000/μL in stable adults
                        with consumptive or therapy-related thrombocytopenia, while procedural thresholds vary by the
                        bleeding risk of the intervention.</p>
                </div>
                <div class="nav-buttons">
                    <button class="btn btn-secondary" data-on-click="prevSlide()"><i class="fas fa-arrow-left"></i>
                        Previous</button>
                    <button class="btn" data-on-click="nextSlide()">Next: Plasma Thresholds <i
                            class="fas fa-arrow-right"></i></button>
                </div>
            </div>
        </div>
    </div>

    <!-- Slide 8: Plasma Thresholds -->
    <div class="slide" id="slide8">
        <div class="container">
            <div class="header">
                <h1>Plasma Thresholds</h1>
                <p>Evidence-Based Plasma and Cryoprecipitate Guidelines</p>
            </div>
            <div class="content">
                <h2 class="section-title">When to Transfuse Plasma Components</h2>
                <p class="text-lg text-gray-600 mb-6">Plasma transfusion is indicated for specific coagulopathies.
                    Evidence supports targeted rather than prophylactic use to avoid complications.</p>
                <div class="grid grid-cols-2 gap-6">
                    <div class="bg-yellow-50 p-6 rounded-lg">
                        <h3 class="font-bold text-xl mb-3 text-yellow-800"><i class="fas fa-flask mr-2"></i>Fresh Frozen
                            Plasma</h3>
                        <ul class="space-y-2">
                            <li><strong>Active bleeding with coagulation factor deficiency:</strong> Use when factor replacement is needed and no better targeted option is available</li>
                            <li><strong>Massive transfusion:</strong> Use as part of balanced hemorrhage resuscitation</li>
                            <li><strong>TTP:</strong> Plasma exchange</li>
                            <li><strong>Do not use for isolated INR correction alone:</strong> Especially without bleeding or a high-risk procedure</li>
                        </ul>
                    </div>
                    <div class="bg-green-50 p-6 rounded-lg">
                        <h3 class="font-bold text-xl mb-3 text-green-800"><i
                                class="fas fa-snowflake mr-2"></i>Cryoprecipitate</h3>
                        <ul class="space-y-2">
                            <li><strong>Hypofibrinogenemia:</strong> Replace fibrinogen when it is clearly low and bleeding risk is present</li>
                            <li><strong>DIC, trauma, or obstetric hemorrhage:</strong> Cryoprecipitate is used when fibrinogen is depleted</li>
                            <li><strong>Specific factor disorders:</strong> Prefer factor concentrates when available</li>
                            <li><strong>Not first-line for uremic bleeding:</strong> Address the underlying platelet dysfunction directly</li>
                        </ul>
                    </div>
                </div>
                <div class="highlight-box mt-6">
                    <h3>Key Evidence: Targeted vs Prophylactic Plasma</h3>
                    <p>Plasma should be used for specific bleeding indications or as part of major hemorrhage
                        resuscitation, not to normalize mildly abnormal coagulation tests in otherwise stable patients.</p>
                </div>
                <div class="nav-buttons">
                    <button class="btn btn-secondary" data-on-click="prevSlide()"><i class="fas fa-arrow-left"></i>
                        Previous</button>
                    <button class="btn" data-on-click="nextSlide()">Next: Pre-transfusion Testing <i
                            class="fas fa-arrow-right"></i></button>
                </div>
            </div>
        </div>
    </div>

    <!-- Slide 9: Pre-transfusion Testing -->
    <div class="slide" id="slide9">
        <div class="container">
            <div class="header">
                <h1>Pre-transfusion Testing</h1>
                <p>Immunohematology and Compatibility</p>
            </div>
            <div class="content">
                <h2 class="section-title">Ensuring Transfusion Safety</h2>
                <p class="text-lg text-gray-600 mb-6">Pre-transfusion testing identifies compatible blood components and
                    prevents hemolytic reactions. Understanding the immunohematologic principles ensures appropriate
                    testing strategies.</p>
                <div class="grid grid-cols-2 gap-6">
                    <div class="bg-blue-50 p-6 rounded-lg">
                        <h3 class="font-bold text-xl mb-3 text-blue-800"><i class="fas fa-dna mr-2"></i>ABO/Rh Typing
                        </h3>
                        <ul class="space-y-2">
                            <li><strong>ABO system:</strong> Anti-A, anti-B antibodies identify blood type</li>
                            <li><strong>Rh system:</strong> D antigen determines Rh status</li>
                            <li><strong>Forward typing:</strong> Patient RBCs tested with known antisera</li>
                            <li><strong>Reverse typing:</strong> Patient plasma tested with known RBCs</li>
                        </ul>
                    </div>
                    <div class="bg-green-50 p-6 rounded-lg">
                        <h3 class="font-bold text-xl mb-3 text-green-800"><i class="fas fa-search mr-2"></i>Antibody
                            Screen</h3>
                        <ul class="space-y-2">
                            <li><strong>Purpose:</strong> Detect clinically significant alloantibodies</li>
                            <li><strong>Panel:</strong> 2-3 reagent RBCs with multiple antigens</li>
                            <li><strong>Common antibodies:</strong> Anti-K, anti-E, anti-Jk^a</li>
                            <li><strong>Valid for:</strong> 3 days for RBC transfusions</li>
                        </ul>
                    </div>
                </div>
                <div class="highlight-box mt-6">
                    <h3>Key Evidence: Type and Screen vs Crossmatch</h3>
                    <p>Type and screen provides adequate safety for most patients (>99.9% compatibility). Full
                        crossmatch is required only for patients with complex antibody histories or multiple
                        transfusions (AABB Standards 5.14).</p>
                </div>
                <div class="nav-buttons">
                    <button class="btn btn-secondary" data-on-click="prevSlide()"><i class="fas fa-arrow-left"></i>
                        Previous</button>
                    <button class="btn" data-on-click="nextSlide()">Next: Transfusion Administration <i
                            class="fas fa-arrow-right"></i></button>
                </div>
            </div>
        </div>
    </div>

    <!-- Slide 10: Transfusion Administration -->
    <div class="slide" id="slide10">
        <div class="container">
            <div class="header">
                <h1>Transfusion Administration</h1>
                <p>Safe Administration and Monitoring</p>
            </div>
            <div class="content">
                <h2 class="section-title">Best Practices for Safe Transfusion</h2>
                <p class="text-lg text-gray-600 mb-6">Proper administration technique minimizes complications and
                    ensures therapeutic benefit. Evidence-based protocols guide every step of the transfusion process.
                </p>
                <div class="grid grid-cols-2 gap-6">
                    <div class="bg-blue-50 p-6 rounded-lg">
                        <h3 class="font-bold text-xl mb-3 text-blue-800"><i class="fas fa-user-check mr-2"></i>Patient
                            Verification</h3>
                        <ul class="space-y-2">
                            <li><strong>Two identifiers:</strong> Name and date of birth</li>
                            <li><strong>Armband check:</strong> Compare with blood bag label</li>
                            <li><strong>Unit verification:</strong> ABO/Rh compatibility</li>
                            <li><strong>Bedside testing:</strong> Final ABO check</li>
                        </ul>
                    </div>
                    <div class="bg-green-50 p-6 rounded-lg">
                        <h3 class="font-bold text-xl mb-3 text-green-800"><i
                                class="fas fa-clock mr-2"></i>Administration Protocol</h3>
                        <ul class="space-y-2">
                            <li><strong>Start-of-transfusion safety:</strong> Begin with close bedside observation during the first 15 minutes</li>
                            <li><strong>Monitoring:</strong> Record baseline status, reassess at 15 minutes, and monitor whenever symptoms or policy require</li>
                            <li><strong>Duration:</strong> Complete within 4 hours</li>
                            <li><strong>Compatibility basics:</strong> Use a standard blood filter and only approved compatible fluids through the line</li>
                        </ul>
                    </div>
                </div>
                <div class="highlight-box mt-6">
                    <h3>Key Evidence: Administration Safety</h3>
                    <p>Positive patient identification, bedside verification, and electronic/barcode safeguards are
                        core defenses against wrong-component events. Any suspected transfusion reaction should trigger
                        immediate bedside reassessment, stoppage of the transfusion, and blood bank notification.</p>
                </div>
                <div class="nav-buttons">
                    <button class="btn btn-secondary" data-on-click="prevSlide()"><i class="fas fa-arrow-left"></i>
                        Previous</button>
                    <button class="btn" data-on-click="nextSlide()">Next: Complications & Reactions <i
                            class="fas fa-arrow-right"></i></button>
                </div>
            </div>
        </div>
    </div>

    <!-- Slide 11: Complications & Reactions -->
    <div class="slide" id="slide11">
        <div class="container">
            <div class="header">
                <h1>Complications & Reactions</h1>
                <p>Recognition and Management</p>
            </div>
            <div class="content">
                <h2 class="section-title">Transfusion Reactions: Evidence-Based Management</h2>
                <p class="text-lg text-gray-600 mb-6">Transfusion reactions range from mild to life-threatening. Prompt
                    recognition and management improve outcomes and prevent progression.</p>
                <div class="space-y-4">
                    <div class="bg-red-50 p-4 rounded-lg border-l-4 border-red-500">
                        <h3 class="font-bold text-red-800"><i class="fas fa-exclamation-circle mr-2"></i>Acute Hemolytic
                            Reaction</h3>
                        <p><strong>Signs:</strong> Fever, chills, flank pain, hemoglobinuria,
                            hypotension<br><strong>Mechanism:</strong> ABO incompatibility causing RBC
                            destruction<br><strong>Management:</strong> Stop transfusion immediately, supportive care,
                            notify blood bank<br><strong>Incidence:</strong> 1:76,000 units (fatal: 1:1.8 million)</p>
                    </div>
                    <div class="bg-blue-50 p-4 rounded-lg border-l-4 border-blue-500">
                        <h3 class="font-bold text-blue-800"><i class="fas fa-thermometer mr-2"></i>Febrile Non-Hemolytic
                            Reaction</h3>
                        <p><strong>Signs:</strong> Fever (>38°C), chills, rigors during
                            transfusion<br><strong>Mechanism:</strong> Cytokines from stored blood or HLA
                            antibodies<br><strong>Management:</strong> Antipyretics, usually
                            self-limiting<br><strong>Incidence:</strong> 1:200-500 transfusions</p>
                    </div>
                    <div class="bg-purple-50 p-4 rounded-lg border-l-4 border-purple-500">
                        <h3 class="font-bold text-purple-800"><i class="fas fa-lungs mr-2"></i>Transfusion-Related Acute
                            Lung Injury (TRALI)</h3>
                        <p><strong>Signs:</strong> Acute respiratory distress within 6
                            hours<br><strong>Mechanism:</strong> Donor antibodies activating recipient
                            neutrophils<br><strong>Management:</strong> Supportive care, mechanical ventilation if
                            needed<br><strong>Incidence:</strong> 1:5,000-10,000 transfusions</p>
                    </div>
                </div>
                <div class="highlight-box mt-6">
                    <h3>Key Evidence: Reaction Prevention</h3>
                    <p>Universal leukoreduction lowers febrile nonhemolytic reactions, and modern plasma risk-mitigation
                        strategies have reduced TRALI risk. Premedication never replaces prompt reaction recognition,
                        transfusion stoppage, and formal evaluation.</p>
                </div>
                <div class="nav-buttons">
                    <button class="btn btn-secondary" data-on-click="prevSlide()"><i class="fas fa-arrow-left"></i>
                        Previous</button>
                    <button class="btn" data-on-click="nextSlide()">Next: Massive Transfusion <i
                            class="fas fa-arrow-right"></i></button>
                </div>
            </div>
        </div>
    </div>

    <!-- Slide 12: Massive Transfusion -->
    <div class="slide" id="slide12">
        <div class="container">
            <div class="header">
                <h1>Massive Transfusion</h1>
                <p>Evidence-Based Massive Transfusion Protocol</p>
            </div>
            <div class="content">
                <h2 class="section-title">Massive Transfusion Protocol (MTP)</h2>
                <p class="text-lg text-gray-600 mb-6">Massive transfusion requires coordinated multidisciplinary
                    response. Evidence from military and civilian trauma supports specific component ratios and
                    monitoring protocols.</p>
                <div class="grid grid-cols-2 gap-6">
                    <div class="bg-red-50 p-6 rounded-lg">
                        <h3 class="font-bold text-xl mb-3 text-red-800"><i class="fas fa-tachometer-alt mr-2"></i>MTP
                            Activation Criteria</h3>
                        <ul class="space-y-2">
                            <li><strong>Clinical picture:</strong> Life-threatening hemorrhage or predicted need for large-volume transfusion</li>
                            <li><strong>Transfusion trajectory:</strong> &gt;4 PRBC units in 1 hour with ongoing need, or &gt;10 units in 24 hours</li>
                            <li><strong>Hemodynamics:</strong> Ongoing bleeding despite resuscitation</li>
                            <li><strong>Mechanism or injury pattern:</strong> Trauma teams may activate early before fixed numeric thresholds are reached</li>
                        </ul>
                    </div>
                    <div class="bg-blue-50 p-6 rounded-lg">
                        <h3 class="font-bold text-xl mb-3 text-blue-800"><i
                                class="fas fa-balance-scale mr-2"></i>Component Ratios</h3>
                        <ul class="space-y-2">
                            <li><strong>Initial ratio:</strong> 1:1:1 (PRBC:FFP:Platelets)</li>
                            <li><strong>Evidence:</strong> PROPPR Trial (JAMA 2015)</li>
                            <li><strong>Outcome signal:</strong> Better hemostasis and fewer deaths from exsanguination</li>
                            <li><strong>Monitoring:</strong> Point-of-care coagulation testing</li>
                        </ul>
                    </div>
                </div>
                <div class="highlight-box mt-6">
                    <h3>Key Evidence: PROPPR Trial (JAMA 2015)</h3>
                    <p>Among trauma patients requiring massive transfusion, 1:1:1 ratio versus 1:1:2 ratio showed no
                        difference in 24-hour mortality but improved hemostasis and reduced death from exsanguination.
                        This supports balanced resuscitation strategies.</p>
                </div>
                <div class="nav-buttons">
                    <button class="btn btn-secondary" data-on-click="prevSlide()"><i class="fas fa-arrow-left"></i>
                        Previous</button>
                    <button class="btn" data-on-click="nextSlide()">Next: Patient Blood Management <i
                            class="fas fa-arrow-right"></i></button>
                </div>
            </div>
        </div>
    </div>

    <!-- Slide 13: Patient Blood Management -->
    <div class="slide" id="slide13">
        <div class="container">
            <div class="header">
                <h1>Patient Blood Management</h1>
                <p>Evidence-Based Alternatives to Transfusion</p>
            </div>
            <div class="content">
                <h2 class="section-title">Optimizing Patient's Own Blood</h2>
                <p class="text-lg text-gray-600 mb-6">Patient blood management (PBM) focuses on optimizing
                    erythropoiesis, minimizing blood loss, and treating anemia without transfusion. Evidence supports
                    PBM as first-line therapy.</p>
                <div class="grid grid-cols-2 gap-6">
                    <div class="bg-green-50 p-6 rounded-lg">
                        <h3 class="font-bold text-xl mb-3 text-green-800"><i class="fas fa-pills mr-2"></i>Anemia
                            Management</h3>
                        <ul class="space-y-2">
                            <li><strong>Iron supplementation:</strong> Oral/intravenous iron (GRADE 1A)</li>
                            <li><strong>EPO + iron:</strong> For chemotherapy-induced anemia (GRADE 1B)</li>
                            <li><strong>B12/folate:</strong> For deficiency anemias (GRADE 1A)</li>
                            <li><strong>Preoperative optimization:</strong> 4-6 weeks before surgery (GRADE 1B)</li>
                        </ul>
                    </div>
                    <div class="bg-blue-50 p-6 rounded-lg">
                        <h3 class="font-bold text-xl mb-3 text-blue-800"><i class="fas fa-syringe mr-2"></i>Blood
                            Conservation</h3>
                        <ul class="space-y-2">
                            <li><strong>Tranexamic acid:</strong> Trauma/bleeding (CRASH-2 Trial)</li>
                            <li><strong>Cell salvage:</strong> Intraoperative blood recovery (GRADE 1A)</li>
                            <li><strong>Acute normovolemic hemodilution:</strong> Surgical blood conservation</li>
                            <li><strong>Minimally invasive surgery:</strong> Reduced blood loss</li>
                        </ul>
                    </div>
                </div>
                <div class="highlight-box mt-6">
                    <h3>Key Evidence: Patient Blood Management</h3>
                    <p>Patient blood management combines anemia treatment, minimization of blood loss, and evidence-based
                        transfusion thresholds. AABB and WHO PBM frameworks support this approach because it reduces
                        unnecessary transfusion while preserving safety.</p>
                </div>
                <div class="nav-buttons">
                    <button class="btn btn-secondary" data-on-click="prevSlide()"><i class="fas fa-arrow-left"></i>
                        Previous</button>
                    <button class="btn" data-on-click="nextSlide()">Next: Quality & Safety <i
                            class="fas fa-arrow-right"></i></button>
                </div>
            </div>
        </div>
    </div>

    <!-- Slide 14: Quality & Safety -->
    <div class="slide" id="slide14">
        <div class="container">
            <div class="header">
                <h1>Quality & Safety</h1>
                <p>Regulatory Compliance and Best Practices</p>
            </div>
            <div class="content">
                <h2 class="section-title">Ensuring Transfusion Safety</h2>
                <p class="text-lg text-gray-600 mb-6">Quality assurance systems and regulatory compliance ensure
                    transfusion safety. Evidence-based practices minimize errors and optimize outcomes.</p>
                <div class="grid grid-cols-2 gap-6">
                    <div class="bg-blue-50 p-6 rounded-lg">
                        <h3 class="font-bold text-xl mb-3 text-blue-800"><i
                                class="fas fa-clipboard-check mr-2"></i>Regulatory Standards</h3>
                        <ul class="space-y-2">
                            <li><strong>AABB Standards:</strong> Comprehensive quality management</li>
                            <li><strong>FDA Regulations:</strong> cGMP and adverse event reporting</li>
                            <li><strong>CAP Accreditation:</strong> Laboratory quality assurance</li>
                            <li><strong>Joint Commission:</strong> Hospital transfusion safety</li>
                        </ul>
                    </div>
                    <div class="bg-green-50 p-6 rounded-lg">
                        <h3 class="font-bold text-xl mb-3 text-green-800"><i class="fas fa-chart-line mr-2"></i>Quality
                            Metrics</h3>
                        <ul class="space-y-2">
                            <li><strong>Error rates:</strong>
                                &lt;1:10,000 for wrong blood errors</li>
                            <li><strong>Reaction reporting:</strong> Mandatory hemovigilance</li>
                            <li><strong>Audit compliance:</strong> >95% documentation accuracy</li>
                            <li><strong>Staff competency:</strong> Annual assessments</li>
                        </ul>
                    </div>
                </div>
                <div class="highlight-box mt-6">
                    <h3>Key Evidence: Safety Interventions</h3>
                    <p>Barcode scanning reduces transfusion errors by 80%. Electronic crossmatching improves efficiency
                        while maintaining safety. Computerized provider order entry prevents wrong component errors (CDC
                        Blood Safety Guidelines 2022).</p>
                </div>
                <div class="nav-buttons">
                    <button class="btn btn-secondary" data-on-click="prevSlide()"><i class="fas fa-arrow-left"></i>
                        Previous</button>
                    <button class="btn" data-on-click="nextSlide()">Next: Special Populations <i
                            class="fas fa-arrow-right"></i></button>
                </div>
            </div>
        </div>
    </div>

    <!-- Slide 15: Special Populations -->
    <div class="slide" id="slide15">
        <div class="container">
            <div class="header">
                <h1>Special Populations</h1>
                <p>Pediatric, Obstetric, and Geriatric Considerations</p>
            </div>
            <div class="content">
                <h2 class="section-title">Population-Specific Transfusion Practice</h2>
                <p class="text-lg text-gray-600 mb-6">Special patient populations require modified transfusion
                    approaches. Evidence-based guidelines account for unique physiological considerations and risk
                    profiles.</p>
                <div class="grid grid-cols-3 gap-4">
                    <div class="bg-blue-50 p-4 rounded-lg">
                        <h3 class="font-bold text-blue-800 mb-2"><i class="fas fa-baby mr-2"></i>Pediatric Patients</h3>
                        <p><strong>Volume calculation:</strong> 10-15 mL/kg for RBCs<br><strong>Special
                                products:</strong> CMV-negative, irradiated<br><strong>Monitoring:</strong>
                            Pediatric-specific vital signs<br><strong>Evidence:</strong> PINTS Trial supports
                            restrictive thresholds</p>
                    </div>
                    <div class="bg-green-50 p-4 rounded-lg">
                        <h3 class="font-bold text-green-800 mb-2"><i class="fas fa-female mr-2"></i>Obstetric Patients
                        </h3>
                        <p><strong>Rh-negative:</strong> RhIG prophylaxis<br><strong>Postpartum:</strong> Higher
                            platelet thresholds<br><strong>Massive PPH:</strong> Early MTP
                            activation<br><strong>Evidence:</strong> WOMAN Trial supports TXA in PPH</p>
                    </div>
                    <div class="bg-yellow-50 p-4 rounded-lg">
                        <h3 class="font-bold text-yellow-800 mb-2"><i class="fas fa-user-plus mr-2"></i>Geriatric
                            Patients</h3>
                        <p><strong>Thresholds:</strong> Use symptoms, ischemia risk, and comorbidity rather than age
                            alone<br><strong>Cardiovascular disease:</strong> Many teams consider a threshold near
                            8 g/dL in selected patients<br><strong>Storage:</strong> Standard-issue RBCs are appropriate
                            for most patients<br><strong>Evidence:</strong> Restrictive strategies remain reasonable in
                            older adults</p>
                    </div>
                </div>
                <div class="highlight-box mt-6">
                    <h3>Key Evidence: Age-Specific Thresholds</h3>
                    <p>Special populations still need individualized transfusion decisions, but age alone should not
                        override restrictive practice. Clinical context, active bleeding, organ ischemia, and response
                        to treatment matter more than a single isolated laboratory value.</p>
                </div>
                <div class="nav-buttons">
                    <button class="btn btn-secondary" data-on-click="prevSlide()"><i class="fas fa-arrow-left"></i>
                        Previous</button>
                    <button class="btn" data-on-click="nextSlide()">Next: Documentation & Monitoring <i
                            class="fas fa-arrow-right"></i></button>
                </div>
            </div>
        </div>
    </div>

    <!-- Slide 16: Documentation & Monitoring -->
    <div class="slide" id="slide16">
        <div class="container">
            <div class="header">
                <h1>Documentation & Monitoring</h1>
                <p>Post-Transfusion Assessment and Record-Keeping</p>
            </div>
            <div class="content">
                <h2 class="section-title">Complete Transfusion Documentation</h2>
                <p class="text-lg text-gray-600 mb-6">Comprehensive documentation ensures continuity of care, quality
                    improvement, and regulatory compliance. Evidence-based monitoring protocols guide post-transfusion
                    care.</p>
                <div class="grid grid-cols-2 gap-6">
                    <div class="bg-blue-50 p-6 rounded-lg">
                        <h3 class="font-bold text-xl mb-3 text-blue-800"><i
                                class="fas fa-clipboard mr-2"></i>Pre-Transfusion Documentation</h3>
                        <ul class="space-y-2">
                            <li><strong>Indications:</strong> Specific clinical rationale</li>
                            <li><strong>Consent:</strong> Informed consent obtained</li>
                            <li><strong>Baseline vitals:</strong> Pre-transfusion assessment</li>
                            <li><strong>Allergies:</strong> Documented and reviewed</li>
                        </ul>
                    </div>
                    <div class="bg-green-50 p-6 rounded-lg">
                        <h3 class="font-bold text-xl mb-3 text-green-800"><i class="fas fa-chart-line mr-2"></i>During
                            Transfusion</h3>
                        <ul class="space-y-2">
                            <li><strong>Vital signs:</strong> Every 15-30 minutes</li>
                            <li><strong>Rate monitoring:</strong> Actual vs prescribed rate</li>
                            <li><strong>Reactions:</strong> Immediate documentation</li>
                            <li><strong>Interventions:</strong> Medications administered</li>
                        </ul>
                    </div>
                </div>
                <div class="highlight-box mt-6">
                    <h3>Key Evidence: Monitoring Guidelines</h3>
                    <p>Post-transfusion hemoglobin checks should occur 15-60 minutes after RBC transfusion. Platelet
                        counts require 1-hour delay for accurate measurement. Complete documentation reduces errors and
                        improves patient safety (AABB Standards 5.15).</p>
                </div>
                <div class="nav-buttons">
                    <button class="btn btn-secondary" data-on-click="prevSlide()"><i class="fas fa-arrow-left"></i>
                        Previous</button>
                    <button class="btn" data-on-click="nextSlide()">Next: Clinical Cases <i
                            class="fas fa-arrow-right"></i></button>
                </div>
            </div>
        </div>
    </div>

    <!-- Slide 17: Clinical Cases -->
    <div class="slide" id="slide17">
        <div class="container">
            <div class="header">
                <h1>Clinical Cases</h1>
                <p>Evidence-Based Decision Making</p>
            </div>
            <div class="content">
                <h2 class="section-title">Case Study 1: Restrictive vs Liberal Transfusion</h2>
                <div class="bg-gray-50 p-6 rounded-lg mb-6">
                    <p><strong>Patient:</strong> 68-year-old male post-cardiac surgery, Hgb 7.8 g/dL</p>
                    <p><strong>Evidence:</strong> TRICS III Trial (NEJM 2019) showed no mortality difference between
                        restrictive (7.5 g/dL) and liberal (9.5 g/dL) thresholds</p>
                    <p><strong>Decision:</strong> Observe without transfusion, optimize PBM</p>
                    <p><strong>Outcome:</strong> Stable hemodynamics, avoided transfusion complications</p>
                </div>

                <h2 class="section-title">Case Study 2: Platelet Refractoriness</h2>
                <div class="bg-blue-50 p-6 rounded-lg mb-6">
                    <p><strong>Patient:</strong> 72-year-old female with AML, post-transplant</p>
                    <p><strong>Issue:</strong> Poor platelet increment despite multiple transfusions</p>
                    <p><strong>Evidence:</strong> HLA-matched platelets for alloimmunized patients (GRADE 1A)</p>
                    <p><strong>Management:</strong> HLA-matched single-donor platelets</p>
                    <p><strong>Outcome:</strong> Improved platelet counts, reduced bleeding</p>
                </div>

                <h2 class="section-title">Case Study 3: Massive Transfusion</h2>
                <div class="bg-red-50 p-6 rounded-lg">
                    <p><strong>Patient:</strong> 35-year-old male with ruptured AAA</p>
                    <p><strong>Presentation:</strong> Hypotensive, coagulopathic, Hgb 6.2 g/dL</p>
                    <p><strong>Evidence:</strong> PROPPR Trial supports 1:1:1 ratio in trauma</p>
                    <p><strong>Protocol:</strong> MTP activation, balanced component resuscitation</p>
                    <p><strong>Outcome:</strong> Hemostasis achieved, survived to discharge</p>
                </div>

                <div class="nav-buttons">
                    <button class="btn btn-secondary" data-on-click="prevSlide()"><i class="fas fa-arrow-left"></i>
                        Previous</button>
                    <button class="btn" data-on-click="nextSlide()">Next: Course Summary <i
                            class="fas fa-arrow-right"></i></button>
                </div>
            </div>
        </div>
    </div>

    <!-- Slide 18: Course Summary -->
    <div class="slide" id="slide18">
        <div class="container">
            <div class="header">
                <h1>Course Summary</h1>
                <p>Evidence-Based Transfusion Medicine Principles</p>
            </div>
            <div class="content">
                <h2 class="section-title">Key Evidence-Based Principles</h2>
                <div class="grid grid-cols-2 gap-6">
                    <div class="bg-green-50 p-6 rounded-lg">
                        <h3 class="font-bold text-xl mb-3 text-green-800"><i
                                class="fas fa-check-circle mr-2"></i>Restrictive Thresholds</h3>
                        <ul class="space-y-3">
                            <li class="flex items-start"><i
                                    class="fas fa-shield-alt text-green-600 mr-3 mt-1"></i><span>RBC transfusion at Hgb
                                    &lt;7 g/dL for most patients</span>
                            </li>
                            <li class="flex items-start"><i
                                    class="fas fa-balance-scale text-green-600 mr-3 mt-1"></i><span>Platelet transfusion
                                    at &lt;10,000 /μL prophylactically</span>
                            </li>
                            <li class="flex items-start"><i class="fas fa-clock text-green-600 mr-3 mt-1"></i><span>FFP
                                    only for documented coagulopathy</span></li>
                            <li class="flex items-start"><i
                                    class="fas fa-users text-green-600 mr-3 mt-1"></i><span>Individualized decisions
                                    based on evidence</span></li>
                        </ul>
                    </div>
                    <div class="bg-blue-50 p-6 rounded-lg">
                        <h3 class="font-bold text-xl mb-3 text-blue-800"><i class="fas fa-lightbulb mr-2"></i>Patient
                            Safety First</h3>
                        <ul class="space-y-3">
                            <li class="flex items-start"><i
                                    class="fas fa-exclamation-triangle text-blue-600 mr-3 mt-1"></i><span>Two-person
                                    verification prevents errors</span></li>
                            <li class="flex items-start"><i
                                    class="fas fa-search text-blue-600 mr-3 mt-1"></i><span>Monitor for transfusion
                                    reactions</span></li>
                            <li class="flex items-start"><i
                                    class="fas fa-hand-holding-heart text-blue-600 mr-3 mt-1"></i><span>Patient blood
                                    management preferred</span></li>
                            <li class="flex items-start"><i
                                    class="fas fa-graduation-cap text-blue-600 mr-3 mt-1"></i><span>Continuous quality
                                    improvement</span></li>
                        </ul>
                    </div>
                </div>
                <div class="highlight-box mt-6">
                    <h3>Clinical Decision Framework</h3>
                    <p>Always ask: "Is transfusion indicated?" → "Is there an alternative?" → "Have I optimized the
                        patient's own blood?" → "What is the evidence for my threshold?" This systematic approach
                        ensures appropriate, evidence-based transfusion practice.</p>
                </div>
                <div class="nav-buttons">
                    <button class="btn btn-secondary" data-on-click="prevSlide()"><i class="fas fa-arrow-left"></i>
                        Previous</button>
                    <button class="btn" data-on-click="nextSlide()">Begin Assessment <i
                            class="fas fa-question-circle"></i></button>
                </div>
            </div>
        </div>
    </div>

    <!-- Slide 19: MCQ 1 -->
    <div class="slide" id="slide19">
        <div class="container">
            <div class="header">
                <h1>Assessment Question 1</h1>
                <p>Test Your Knowledge</p>
            </div>
            <div class="content">
                <h2 class="section-title">A 65-year-old postoperative patient has a hemoglobin of 7.2 g/dL and is
                    hemodynamically stable with no active bleeding. What is the most appropriate management according to
                    current evidence-based guidelines?</h2>
                <div class="space-y-3 mt-6">
                    <div class="quiz-option" data-on-click="selectQuizAnswer(this, 0, 1)">
                        <span class="font-bold mr-3">A.</span> Immediate transfusion of 2 units packed red blood cells
                    </div>
                    <div class="quiz-option" data-on-click="selectQuizAnswer(this, 1, 1)">
                        <span class="font-bold mr-3">B.</span> Transfusion only if symptoms develop
                    </div>
                    <div class="quiz-option" data-on-click="selectQuizAnswer(this, 2, 1)">
                        <span class="font-bold mr-3">C.</span> Transfusion of 1 unit packed red blood cells
                    </div>
                    <div class="quiz-option" data-on-click="selectQuizAnswer(this, 3, 1)">
                        <span class="font-bold mr-3">D.</span> Start erythropoietin and iron supplementation first
                    </div>
                </div>
                <div id="quizFeedback1" class="quiz-feedback mt-4 mb-4" style="display: none;"></div>
                <div id="quizExplanation1" class="quiz-explanation mt-6" style="display: none;">
                    <h4>Correct! Transfusion only if symptoms develop</h4>
                    <p>Correct. According to AABB guidelines and the TRICS III trial, asymptomatic postoperative
                        patients can be safely managed with a restrictive transfusion strategy (Hgb &lt;7-8 g/dL). Patient
                            blood management with iron supplementation is preferred over immediate transfusion unless
                            symptomatic.</p>
                </div>
                <div class="flex justify-between mt-8">
                    <button class="btn btn-secondary" data-on-click="prevSlide()"><i class="fas fa-arrow-left"></i>
                        Previous</button>
                    <button class="btn" data-on-click="nextSlide()" id="nextBtn1" style="display: none;">Next Question <i
                            class="fas fa-arrow-right"></i></button>
                </div>
            </div>
        </div>
    </div>

    <!-- Slide 20: MCQ 2 -->
    <div class="slide" id="slide20">
        <div class="container">
            <div class="header">
                <h1>Assessment Question 2</h1>
                <p>Test Your Knowledge</p>
            </div>
            <div class="content">
                <h2 class="section-title">A stable hospitalized adult with therapy-related thrombocytopenia has a
                    platelet count of 12,000/μL and no active bleeding. According to current guidance, what platelet
                    threshold should trigger prophylactic transfusion?</h2>
                <div class="space-y-3 mt-6">
                    <div class="quiz-option" data-on-click="selectQuizAnswer(this, 0, 2)">
                        <span class="font-bold mr-3">A.</span> 20,000/μL
                    </div>
                    <div class="quiz-option" data-on-click="selectQuizAnswer(this, 1, 2)">
                        <span class="font-bold mr-3">B.</span> 10,000/μL
                    </div>
                    <div class="quiz-option" data-on-click="selectQuizAnswer(this, 2, 2)">
                        <span class="font-bold mr-3">C.</span> 50,000/μL
                    </div>
                    <div class="quiz-option" data-on-click="selectQuizAnswer(this, 3, 2)">
                        <span class="font-bold mr-3">D.</span> 5,000/μL
                    </div>
                </div>
                <div id="quizFeedback2" class="quiz-feedback mt-4 mb-4" style="display: none;"></div>
                <div id="quizExplanation2" class="quiz-explanation mt-6" style="display: none;">
                    <h4>Correct! 10,000/μL</h4>
                    <p>Correct. In stable adults with hypoproliferative thrombocytopenia and no active bleeding,
                        prophylactic platelet transfusion is generally reserved for counts below about 10,000/μL.</p>
                </div>
                <div class="flex justify-between mt-8">
                    <button class="btn btn-secondary" data-on-click="prevSlide()"><i class="fas fa-arrow-left"></i>
                        Previous</button>
                    <button class="btn" data-on-click="nextSlide()" id="nextBtn2" style="display: none;">Next Question <i
                            class="fas fa-arrow-right"></i></button>
                </div>
            </div>
        </div>
    </div>

    <!-- Slide 21: MCQ 3 -->
    <div class="slide" id="slide21">
        <div class="container">
            <div class="header">
                <h1>Assessment Question 3</h1>
                <p>Test Your Knowledge</p>
            </div>
            <div class="content">
                <h2 class="section-title">During massive transfusion for trauma, you notice the patient's core
                    temperature has dropped to 34°C. What is the most appropriate intervention according to
                    evidence-based guidelines?</h2>
                <div class="space-y-3 mt-6">
                    <div class="quiz-option" data-on-click="selectQuizAnswer(this, 0, 3)">
                        <span class="font-bold mr-3">A.</span> Slow the transfusion rate to prevent further cooling
                    </div>
                    <div class="quiz-option" data-on-click="selectQuizAnswer(this, 1, 3)">
                        <span class="font-bold mr-3">B.</span> Use blood and fluid warmers immediately
                    </div>
                    <div class="quiz-option" data-on-click="selectQuizAnswer(this, 2, 3)">
                        <span class="font-bold mr-3">C.</span> Stop transfusion and rewarm patient first
                    </div>
                    <div class="quiz-option" data-on-click="selectQuizAnswer(this, 3, 3)">
                        <span class="font-bold mr-3">D.</span> Administer warmed crystalloids only
                    </div>
                </div>
                <div id="quizFeedback3" class="quiz-feedback mt-4 mb-4" style="display: none;"></div>
                <div id="quizExplanation3" class="quiz-explanation mt-6" style="display: none;">
                    <h4>Correct! Use blood and fluid warmers immediately</h4>
                    <p>Correct. Hypothermia in massive transfusion impairs coagulation and increases mortality. Blood
                        and fluid warmers are essential to maintain normothermia. The PROPPR trial emphasized the
                        importance of preventing hypothermia during massive transfusion protocols.</p>
                </div>
                <div class="flex justify-between mt-8">
                    <button class="btn btn-secondary" data-on-click="prevSlide()"><i class="fas fa-arrow-left"></i>
                        Previous</button>
                    <button class="btn" data-on-click="nextSlide()" id="nextBtn3" style="display: none;">Next Question <i
                            class="fas fa-arrow-right"></i></button>
                </div>
            </div>
        </div>
    </div>

    <!-- Slide 22: MCQ 4 -->
    <div class="slide" id="slide22">
        <div class="container">
            <div class="header">
                <h1>Assessment Question 4</h1>
                <p>Test Your Knowledge</p>
            </div>
            <div class="content">
                <h2 class="section-title">A patient on warfarin presents with major bleeding and requires rapid reversal.
                    According to current practice, what is the most appropriate initial reversal strategy?</h2>
                <div class="space-y-3 mt-6">
                    <div class="quiz-option" data-on-click="selectQuizAnswer(this, 0, 4)">
                        <span class="font-bold mr-3">A.</span> Prophylactic fresh frozen plasma transfusion alone
                    </div>
                    <div class="quiz-option" data-on-click="selectQuizAnswer(this, 1, 4)">
                        <span class="font-bold mr-3">B.</span> Vitamin K alone and wait 24 hours
                    </div>
                    <div class="quiz-option" data-on-click="selectQuizAnswer(this, 2, 4)">
                        <span class="font-bold mr-3">C.</span> No intervention needed if INR is below 3.0
                    </div>
                    <div class="quiz-option" data-on-click="selectQuizAnswer(this, 3, 4)">
                        <span class="font-bold mr-3">D.</span> Four-factor prothrombin complex concentrate
                    </div>
                    <div id="quizFeedback4" class="quiz-feedback mt-4 mb-4" style="display: none;"></div>
                    <div id="quizExplanation4" class="quiz-explanation mt-6" style="display: none;">
                        <h4>Correct! Four-factor prothrombin complex concentrate</h4>
                        <p>Correct. For warfarin-associated major bleeding, rapid reversal is achieved with four-factor
                            prothrombin complex concentrate, usually alongside intravenous vitamin K. Plasma is slower and more
                            volume-intensive.</p>
                    </div>
                    <div class="flex justify-between mt-8">
                        <button class="btn btn-secondary" data-on-click="prevSlide()"><i class="fas fa-arrow-left"></i>
                            Previous</button>
                        <button class="btn" data-on-click="nextSlide()" id="nextBtn4" style="display: none;">Next Question <i
                                class="fas fa-arrow-right"></i></button>
                    </div>
                </div>
            </div>
        </div>

        <!-- Slide 23: MCQ 5 -->
        <div class="slide" id="slide23">
            <div class="container">
                <div class="header">
                    <h1>Assessment Question 5</h1>
                    <p>Test Your Knowledge</p>
                </div>
                <div class="content">
                    <h2 class="section-title">A 35-year-old trauma patient has received 8 units of packed red blood
                        cells in the last 2 hours and is still actively bleeding. According to the PROPPR trial, what is
                        the most appropriate next step in component therapy?</h2>
                    <div class="space-y-3 mt-6">
                        <div class="quiz-option" data-on-click="selectQuizAnswer(this, 0, 5)">
                            <span class="font-bold mr-3">A.</span> Continue with packed red blood cells only
                        </div>
                        <div class="quiz-option" data-on-click="selectQuizAnswer(this, 1, 5)">
                            <span class="font-bold mr-3">B.</span> Switch to whole blood transfusion
                        </div>
                        <div class="quiz-option" data-on-click="selectQuizAnswer(this, 2, 5)">
                            <span class="font-bold mr-3">C.</span> Add fresh frozen plasma and platelets
                        </div>
                        <div class="quiz-option" data-on-click="selectQuizAnswer(this, 3, 5)">
                            <span class="font-bold mr-3">D.</span> Stop transfusion and reassess
                        </div>
                    </div>
                    <div id="quizFeedback5" class="quiz-feedback mt-4 mb-4" style="display: none;"></div>
                    <div id="quizExplanation5" class="quiz-explanation mt-6" style="display: none;">
                        <h4>Correct! Add fresh frozen plasma and platelets</h4>
                        <p>Correct. Ongoing massive hemorrhage requires balanced component resuscitation rather than
                            RBC-only therapy. A 1:1:1-style approach improves hemostatic resuscitation, although some
                            centers may also use whole blood or other balanced local protocols.</p>
                    </div>
                    <div class="flex justify-between mt-8">
                        <button class="btn btn-secondary" data-on-click="prevSlide()"><i class="fas fa-arrow-left"></i>
                            Previous</button>
                        <button class="btn" data-on-click="nextSlide()" id="nextBtn5" style="display: none;">Complete Course
                            <i class="fas fa-trophy"></i></button>
                    </div>
                </div>
            </div>
        </div>

        <!-- Slide 24: References & Completion -->
        <div class="slide" id="slide24">
            <div class="container">
                <div class="header">
                    <h1>Course Completed!</h1>
                    <p>Blood Component Therapy - References & Final Assessment</p>
                </div>
                <div class="content">
                    <h2 class="section-title">Key Guidelines and Studies</h2>
                    <div class="grid grid-cols-2 gap-6 mb-8">
                        <div class="bg-blue-50 p-4 rounded-lg">
                            <h4 class="font-bold text-blue-800">Current Thresholds & Component Use</h4>
                            <ul class="space-y-1 text-sm">
                                <li>• AABB International Guidelines for Red Blood Cell Transfusion (2023)</li>
                                <li>• AABB/ICTMG Platelet Transfusion Guidelines (2025)</li>
                                <li>• AABB Standards for Blood Banks and Transfusion Services</li>
                            </ul>
                        </div>
                        <div class="bg-green-50 p-4 rounded-lg">
                            <h4 class="font-bold text-green-800">Hemorrhage, Reversal & PBM</h4>
                            <ul class="space-y-1 text-sm">
                                <li>• ACS TQIP Best Practices: Massive Transfusion in Trauma</li>
                                <li>• Warfarin major bleeding: 4-factor PCC plus IV vitamin K when available</li>
                                <li>• AABB / WHO Patient Blood Management resources</li>
                            </ul>
                        </div>
                    </div>

                    <div class="text-center">
                        <div class="bg-green-50 p-8 rounded-lg mb-6">
                            <i class="fas fa-trophy text-6xl text-green-600 mb-4"></i>
                            <h2 class="text-2xl font-bold text-green-800 mb-2">Congratulations!</h2>
                            <p class="text-lg text-green-700">You have successfully completed the Blood Component
                                Therapy course.</p>
                        </div>
                        <button class="btn js-complete-btn" data-on-click="handleCourseCompletion()">Complete Course</button>
                    </div>
                    <div class="text-center mt-8 text-sm text-gray-500">
                        <p>This course is based on current evidence-based guidance and best practices in emergency and transfusion medicine (AABB, WHO, ISTH, and trauma transfusion protocols).</p>
                    </div>
                                    <div class="card mt-4">
                    <h4 class="font-bold mb-3"><i class="fas fa-diagram-project"></i> Clinical algorithm table</h4>
                    <table style="width:100%; border-collapse: collapse;">
                        <tbody>
                            <tr>
                                <td style="padding:0.75rem; border-bottom:1px solid #e5e7eb; width:34%;"><strong>Hemorrhagic shock</strong></td>
                                <td style="padding:0.75rem; border-bottom:1px solid #e5e7eb;">Use balanced blood product resuscitation rather than isolated packed cells</td>
                            </tr>
                            <tr>
                                <td style="padding:0.75rem; border-bottom:1px solid #e5e7eb; width:34%;"><strong>Low platelets or platelet dysfunction</strong></td>
                                <td style="padding:0.75rem; border-bottom:1px solid #e5e7eb;">Give platelets when bleeding or procedure risk justifies it</td>
                            </tr>
                            <tr>
                                <td style="padding:0.75rem; border-bottom:1px solid #e5e7eb; width:34%;"><strong>Hypofibrinogen or warfarin-related bleeding</strong></td>
                                <td style="padding:0.75rem; border-bottom:1px solid #e5e7eb;">Replace fibrinogen or use targeted anticoagulant reversal rather than defaulting to plasma alone</td>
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
                        <button class="btn" data-on-click="resetPresentation()">Restart Course <i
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
            const bloodComponentsSlideRegistry = [
                { number: 1, id: 'intro', kind: 'intro', label: 'Start Here' },
                { number: 2, id: 'evidence-foundation', kind: 'content', label: 'Evidence Foundation' },
                { number: 3, id: 'cellular-foundations', kind: 'content', label: 'Cellular Foundations' },
                { number: 4, id: 'plasma-proteins', kind: 'content', label: 'Plasma Proteins' },
                { number: 5, id: 'storage-preservation', kind: 'content', label: 'Storage & Preservation' },
                { number: 6, id: 'rbc-thresholds', kind: 'content', label: 'RBC Thresholds' },
                { number: 7, id: 'platelet-thresholds', kind: 'content', label: 'Platelet Thresholds' },
                { number: 8, id: 'plasma-thresholds', kind: 'content', label: 'Plasma & Cryo Thresholds' },
                { number: 9, id: 'pretransfusion-testing', kind: 'content', label: 'Pre-transfusion Testing' },
                { number: 10, id: 'administration', kind: 'content', label: 'Administration' },
                { number: 11, id: 'complications', kind: 'content', label: 'Complications & Reactions' },
                { number: 12, id: 'massive-transfusion', kind: 'content', label: 'Massive Transfusion' },
                { number: 13, id: 'patient-blood-management', kind: 'content', label: 'Patient Blood Management' },
                { number: 14, id: 'quality-safety', kind: 'content', label: 'Quality & Safety' },
                { number: 15, id: 'special-populations', kind: 'content', label: 'Special Populations' },
                { number: 16, id: 'documentation-monitoring', kind: 'content', label: 'Documentation & Monitoring' },
                { number: 17, id: 'clinical-cases', kind: 'content', label: 'Clinical Cases' },
                { number: 18, id: 'summary', kind: 'content', label: 'Course Summary' },
                { number: 19, id: 'quiz-1', kind: 'quiz', label: 'Quiz 1' },
                { number: 20, id: 'quiz-2', kind: 'quiz', label: 'Quiz 2' },
                { number: 21, id: 'quiz-3', kind: 'quiz', label: 'Quiz 3' },
                { number: 22, id: 'quiz-4', kind: 'quiz', label: 'Quiz 4' },
                { number: 23, id: 'quiz-5', kind: 'quiz', label: 'Quiz 5' },
                { number: 24, id: 'completion', kind: 'completion', label: 'Finish' }
            ];

            function buildBloodComponentsShellChrome() {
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

                bloodComponentsSlideRegistry.forEach((entry) => {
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
                    if (option.dataset.bloodQuizKeybound === '1') {
                        return;
                    }

                    option.dataset.bloodQuizKeybound = '1';
                    option.addEventListener('keydown', (event) => {
                        if (event.key !== 'Enter' && event.key !== ' ') {
                            return;
                        }

                        event.preventDefault();
                        option.click();
                    });
                });
            }

            buildBloodComponentsShellChrome();

            function selectQuizAnswer(element, selectedIndex, questionNumber) {
                // Correct answers for questions 1-5 (0-indexed: B, B, B, D, C)
                const correctAnswers = [1, 1, 1, 3, 2];
                const correctIndex = correctAnswers[questionNumber - 1];

                const options = element.parentElement.querySelectorAll('.quiz-option');
                const explanationDiv = document.getElementById(`quizExplanation${questionNumber}`);
                const feedbackDiv = document.getElementById(`quizFeedback${questionNumber}`);
                const nextBtn = document.getElementById(`nextBtn${questionNumber}`);

                // Add selected class and disable all options
                element.classList.add('selected');
                options.forEach(opt => {
                    opt.classList.add('disabled');
                    opt.setAttribute('aria-disabled', 'true');
                    opt.onclick = null;
                });

                // Check if correct
                const isCorrect = selectedIndex === correctIndex;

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
                    element.classList.add('correct');
                    if (explanationDiv) explanationDiv.style.display = 'block';
                } else {
                    element.classList.add('incorrect');
                    // Show correct answer
                    options[correctIndex].classList.add('correct');
                    if (explanationDiv) explanationDiv.style.display = 'block';
                }

                // Show next button
                if (nextBtn) {
                    nextBtn.style.display = 'inline-flex';
                }
            }

            function showCopyrightInfo() {
                alert('© 2026 Emergency Medicine Education Platform\n\nAll content is for educational purposes only and is not intended as medical advice.\n\nCreated by AAliMD 🇸🇦\n\nReferences and guidelines cited are current as of 2026.');
            }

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

                // First hide all slides completely
                document.querySelectorAll('.slide').forEach(slide => {
                    slide.classList.remove('active');
                    slide.style.display = 'none';
                });

                // Then show the target slide
                const newSlide = document.getElementById(`slide${slideNumber}`);
                if (newSlide) {
                    newSlide.classList.add('active');
                    newSlide.style.display = 'flex';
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


            function closeAuthorBox() {
                const authorBox = document.getElementById('author-box');
                if (authorBox) authorBox.style.display = 'none';
            }

            function resetPresentation() {
                document.querySelectorAll('[id$="-details"]').forEach(container => container.innerHTML = '');
                const authorBox = document.getElementById('author-box');
                if (authorBox) authorBox.style.display = 'flex';
                showSlide(1);
            }

            function handleCourseCompletion() {
                // Get course ID from PHP variable
                let courseId = <?php echo (int) ($course_id ?? 0); ?>;
                const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content');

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

                // Use the standardized completion function
                if (typeof window.markCourseAsCompleted === 'function') {
                    window.markCourseAsCompleted(courseId, csrfToken);
                } else {
                    console.error('markCourseAsCompleted not defined');
                    alert('Error: Completion function missing.');
                }
            }



            function showSuccessMessage(message) {
                alert("🎉 " + message + " \n\nYou can now view your progress in the dashboard!");
                setTimeout(() => {
                    window.location.href = "../../student/courses.php";
                }, 2000);
            }

            // Initialize course on page load
            document.addEventListener('DOMContentLoaded', () => {
                // Theme Restoration
                if (localStorage.getItem('theme') === 'dark') {
                    document.body.classList.add('dark-mode');
                    const icon = document.querySelector('.theme-toggle-btn i');
                    if (icon) {
                        icon.classList.remove('fa-moon');
                        icon.classList.add('fa-sun');
                    }
                }
                if (window.EDU_SHELL_COURSE) {
                    return;
                }
                // Hide all slides first
                document.querySelectorAll('.slide').forEach(slide => {
                    slide.style.display = 'none';
                    slide.classList.remove('active');
                });

                // Ensure first slide is visible
                const firstSlide = document.getElementById('slide1');
                if (firstSlide) {
                    firstSlide.classList.add('active');
                    firstSlide.style.display = 'flex';
                }

                // Initialize current slide
                currentSlide = 1;
                updateProgress();

                // Show author box
                const authorBox = document.getElementById('author-box');
                if (authorBox) authorBox.style.display = 'flex';

                // Ensure all content is visible
                const containers = document.querySelectorAll('.container, .content');
                containers.forEach(el => {
                    el.style.visibility = 'visible';
                    el.style.opacity = '1';
                });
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

<!-- EDU_EVIDENCE_FOOTER: auto-updated clinical source trail -->
<section class="edu-evidence-footer" aria-label="Key evidence sources" style="max-width:56rem;margin:2rem auto;padding:1.25rem 1.5rem;border:1px solid #e5e7eb;border-radius:0.75rem;background:#f8fafc;">
  <h2 style="font-size:1.1rem;font-weight:700;color:#0f172a;margin:0 0 0.5rem 0;"><i class="fas fa-book-medical" aria-hidden="true"></i> Key Evidence Sources</h2>
  <p style="font-size:0.85rem;color:#475569;margin:0 0 0.75rem 0;">Primary guidelines and landmark sources for this module. Confirm local protocols and the newest society updates before practice change.</p>
  <ul style="margin:0;padding-left:1.1rem;font-size:0.9rem;color:#1e293b;">
    <li style="margin:0.35rem 0;"><a href="https://www.aabb.org/" target="_blank" rel="noopener noreferrer" style="color:#1d4ed8;text-decoration:underline;">AABB standards and massive transfusion principles for hemorrhage resuscitation</a></li>
    <li style="margin:0.35rem 0;"><a href="https://pubmed.ncbi.nlm.nih.gov/25647203/" target="_blank" rel="noopener noreferrer" style="color:#1d4ed8;text-decoration:underline;">PROPPR trial: balanced blood product ratios in severe trauma hemorrhage</a></li>
    <li style="margin:0.35rem 0;"><a href="https://pubmed.ncbi.nlm.nih.gov/20554319/" target="_blank" rel="noopener noreferrer" style="color:#1d4ed8;text-decoration:underline;">Tranexamic acid in trauma (CRASH-2) evidence context</a></li>
  </ul>
  <p style="font-size:0.75rem;color:#64748b;margin:0.75rem 0 0 0;">Evidence trail last reviewed: 2026-07 (portfolio quality pass). Educational content — not a substitute for clinical judgment.</p>
</section>

</body>

</html>
