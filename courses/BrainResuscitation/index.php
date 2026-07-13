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
$courseTitle = 'Brain Resuscitation Strategies';
$courseSubtitle = 'Clinical Assessment & Management';
$courseId = (int) ($course_id ?? 0);
$authorName = 'AAliMD';
$courseYear = '2026';
$totalSlides = 26;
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
    error_log('BrainResuscitation bookmark init failed: ' . $e->getMessage());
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
            background: linear-gradient(90deg, var(--primary), var(--secondary), var(--accent));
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
            box-shadow: 0 4px 12px rgba(var(--primary-rgb, 139, 92, 246), 0.4);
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
            --primary: #4338ca;
            --primary-dark: #312e81;
            --primary-light: #6366f1;
            --primary-glow: rgba(99, 102, 241, 0.36);
            --secondary: #0891b2;
            --secondary-dark: #0e7490;
            --success: #22c55e;
            --warning: #f59e0b;
            --info: #06b6d4;
            --light: #fefefe;
            --dark: #0f172a;
            --accent: #ec4899;
            --course-id:
                <?php echo (int) $courseId; ?>
            ;
        }

        /* Dark Mode Colors */
        :is(html[data-theme="dark"], html.dark-mode, body.dark-mode, .dark-mode) {
            --primary: #818cf8;
            --primary-dark: #c7d2fe;
            --primary-light: #4338ca;
            --primary-glow: rgba(129, 140, 248, 0.28);
            --secondary: #38bdf8;
            --secondary-dark: #7dd3fc;
            --accent: #f472b6;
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
            background: linear-gradient(135deg, #111827 0%, #312e81 52%, #0e7490 100%);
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

        /* Specific Fix for white backgrounds */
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
            display: flex;
            align-items: center;
        }

        .quiz-option:hover {
            border-color: var(--primary);
            background: #fefefe;
        }

        .quiz-option.selected.correct {
            background-color: #dcfce7;
            border-color: #22c55e;
            color: #15803d;
            font-weight: 600;
        }

        .quiz-option.selected.incorrect {
            background-color: #fee2e2;
            border-color: #ef4444;
            color: #b91c1c;
        }

        .quiz-option.correct:not(.selected) {
            background-color: #f0fdf4;
            border-color: #22c55e;
            color: #166534;
        }

        .quiz-option.disabled {
            cursor: not-allowed;
            opacity: 0.7;
        }

        .quiz-explanation {
            margin-top: 1rem;
            padding: 1rem;
            background: #f0f9ff;
            border-radius: 8px;
            border-left: 4px solid var(--primary);
            animation: fadeIn 0.5s ease;
        }

        .quiz-explanation h4 {
            font-weight: 700;
            color: var(--primary);
            margin-bottom: 0.5rem;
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

        .mb-8 {
            margin-bottom: 2rem;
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

        .text-2xl {
            font-size: 1.5rem;
            line-height: 2rem;
        }

        .text-4xl {
            font-size: 2.25rem;
            line-height: 2.5rem;
        }

        .text-6xl {
            font-size: 3.75rem;
            line-height: 1;
        }

        .text-sm {
            font-size: 0.875rem;
            line-height: 1.25rem;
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

        .space-y-1>*+* {
            margin-top: 0.25rem;
        }

        .space-y-2>*+* {
            margin-top: 0.5rem;
        }

        .space-y-3>*+* {
            margin-top: 0.75rem;
        }

        .p-6 {
            padding: 1.5rem;
        }

        .p-4 {
            padding: 1rem;
        }

        .p-8 {
            padding: 2rem;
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

        .bg-yellow-50 {
            background-color: #fefce8;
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

        .text-green-700 {
            color: #15803d;
        }

        .text-green-600 {
            color: #16a34a;
        }

        .text-orange-800 {
            color: #9a3412;
        }

        .text-purple-800 {
            color: #5b21b6;
        }

        .text-yellow-800 {
            color: #854d0e;
        }

        .text-gray-500 {
            color: #6b7280;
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

        .content {
            visibility: visible;
            opacity: 1;
        }

        .content * {
            visibility: visible;
        }

        .container {
            visibility: visible;
            opacity: 1;
        }

        .container * {
            visibility: visible;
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
            box-shadow: 0 4px 12px rgba(var(--primary-rgb, 139, 92, 246), 0.4);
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

        body {
            font-family: Inter, sans-serif;
            margin: 0;
            padding: 0;
            background:
                radial-gradient(circle at top left, rgba(99, 102, 241, 0.14), transparent 30%),
                radial-gradient(circle at top right, rgba(14, 165, 233, 0.12), transparent 28%),
                #f8fafc;
        }

        body[data-course-shell] {
            background:
                radial-gradient(circle at top left, rgba(99, 102, 241, 0.14), transparent 30%),
                radial-gradient(circle at top right, rgba(14, 165, 233, 0.12), transparent 28%),
                linear-gradient(180deg, #eef2ff 0%, #f8fafc 56%, #ecfeff 100%);
        }

        body[data-course-shell]:is(html[data-theme="dark"], html.dark-mode, body.dark-mode, .dark-mode) {
            background:
                radial-gradient(circle at top left, rgba(129, 140, 248, 0.14), transparent 32%),
                radial-gradient(circle at top right, rgba(56, 189, 248, 0.12), transparent 30%),
                linear-gradient(180deg, #0f172a 0%, #111827 50%, #0b1120 100%);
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
                <h1><i class="fas fa-brain pulse"></i> <?php echo htmlspecialchars($courseTitle, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8'); ?></h1>
                <p><?php echo htmlspecialchars($courseSubtitle, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8'); ?> | <?php echo $courseYear; ?> Edition</p>
                <p>A Core Concepts Guide for Emergency Medicine</p>
            </div>
            <div class="content">
                <h2 class="section-title">Neuroprotection in Critical Illness</h2>
                <p class="text-lg text-gray-600 mb-6">Brain resuscitation focuses on maintaining cerebral perfusion and
                    oxygenation while minimizing secondary brain injury in critically ill patients.</p>
                <div class="icon-container">
                    <div class="icon-card"><i class="fas fa-brain text-purple-500"></i>
                        <h3 class="font-bold text-xl mb-2">Cerebral Protection</h3>
                        <p>Maintaining adequate perfusion and oxygenation.</p>
                    </div>
                    <div class="icon-card"><i class="fas fa-thermometer-half text-blue-500"></i>
                        <h3 class="font-bold text-xl mb-2">Temperature Management</h3>
                        <p>Targeted temperature management strategies.</p>
                    </div>
                </div>
                <div class="nav-buttons">
                    <div></div>
                    <button class="btn" data-on-click="nextSlide()">Begin Course <i class="fas fa-arrow-right"></i></button>
                </div>
            </div>
        </div>
    </div>

    <!-- Slide 2: Content Slide -->
    <div class="slide" id="slide2">
        <div class="container">
            <div class="header">
                <h1>Course Content</h1>
                <p>Educational Material</p>
            </div>
            <div class="content">
                <h2 class="section-title">Learning Objectives</h2>
                <p class="text-lg text-gray-600 mb-6">This course covers essential medical knowledge for brain
                    resuscitation. By the end of this course, you will be able to:</p>
                <div class="icon-container">
                    <div class="icon-card">
                        <i class="fas fa-brain text-blue-500"></i>
                        <h3 class="font-bold text-xl mb-2">Understand Key Concepts</h3>
                        <p>Master the fundamental principles of brain resuscitation</p>
                    </div>
                    <div class="icon-card">
                        <i class="fas fa-stethoscope text-green-500"></i>
                        <h3 class="font-bold text-xl mb-2">Clinical Application</h3>
                        <p>Apply knowledge to real patient scenarios</p>
                    </div>
                    <div class="icon-card">
                        <i class="fas fa-book-medical text-purple-500"></i>
                        <h3 class="font-bold text-xl mb-2">Evidence-Based Practice</h3>
                        <p>Follow current guidelines and best practices</p>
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

    <!-- Slide 3: Pathophysiology of Brain Injury -->
    <div class="slide" id="slide3">
        <div class="container">
            <div class="header">
                <h1>Pathophysiology of Brain Injury</h1>
                <p>Understanding Secondary Brain Injury</p>
            </div>
            <div class="content">
                <h2 class="section-title">Primary vs Secondary Brain Injury</h2>
                <div class="grid grid-cols-2 gap-6">
                    <div class="bg-red-50 p-6 rounded-lg border-l-4 border-red-500">
                        <h3 class="font-bold text-xl mb-3 text-red-800"><i
                                class="fas fa-exclamation-triangle mr-2"></i>Primary Brain Injury</h3>
                        <ul class="space-y-2">
                            <li><strong>• Mechanical trauma:</strong> Direct tissue damage</li>
                            <li><strong>• Ischemic insult:</strong> Initial stroke/occlusion</li>
                            <li><strong>• Irreversible damage:</strong> Occurs at moment of injury</li>
                            <li><strong>• Not preventable:</strong> Focus on prevention</li>
                            <li><strong>• Cellular death:</strong> Immediate necrosis</li>
                        </ul>
                    </div>
                    <div class="bg-blue-50 p-6 rounded-lg border-l-4 border-blue-500">
                        <h3 class="font-bold text-xl mb-3 text-blue-800"><i class="fas fa-shield-alt mr-2"></i>Secondary
                            Brain Injury</h3>
                        <ul class="space-y-2">
                            <li><strong>• Hypoperfusion:</strong> Reduced cerebral blood flow</li>
                            <li><strong>• Hypoxia:</strong> Inadequate oxygen delivery</li>
                            <li><strong>• Edema formation:</strong> Increased intracranial pressure</li>
                            <li><strong>• Preventable:</strong> Target of resuscitation</li>
                            <li><strong>• Metabolic crisis:</strong> Excitotoxicity, inflammation</li>
                        </ul>
                    </div>
                </div>
                <div class="highlight-box mt-6">
                    <h3 class="font-bold text-lg"><i class="fas fa-brain"></i> Key Concept</h3>
                    <p>Brain resuscitation focuses on preventing secondary injury through maintenance of cerebral
                        perfusion pressure (CPP), oxygenation, and metabolic homeostasis.</p>
                </div>
                <div class="nav-buttons">
                    <button class="btn btn-secondary" data-on-click="prevSlide()"><i class="fas fa-arrow-left"></i>
                        Previous</button>
                    <button class="btn" data-on-click="nextSlide()">Next <i class="fas fa-arrow-right"></i></button>
                </div>
            </div>
        </div>
    </div>

    <!-- Slide 4: Cerebral Perfusion Pressure -->
    <div class="slide" id="slide4">
        <div class="container">
            <div class="header">
                <h1>Cerebral Perfusion Pressure</h1>
                <p>Maintaining Brain Blood Flow</p>
            </div>
            <div class="content">
                <h2 class="section-title">CPP = MAP - ICP</h2>
                <div class="grid grid-cols-2 gap-6">
                    <div class="bg-blue-50 p-6 rounded-lg">
                        <h3 class="font-bold text-xl mb-3 text-blue-800"><i class="fas fa-heartbeat mr-2"></i>Components
                            of CPP</h3>
                        <ul class="space-y-2">
                            <li><strong>• MAP (Mean Arterial Pressure):</strong> Systemic blood pressure</li>
                            <li><strong>• ICP (Intracranial Pressure):</strong> Pressure within skull</li>
                            <li><strong>• Normal CPP:</strong> 60-80 mmHg</li>
                            <li><strong>• Critical threshold:</strong>
                                &lt;50 mmHg = ischemia</li>
                            <li><strong>• Optimal range:</strong> 70-90 mmHg in brain injury</li>
                        </ul>
                    </div>
                    <div class="bg-green-50 p-6 rounded-lg">
                        <h3 class="font-bold text-xl mb-3 text-green-800"><i class="fas fa-chart-line mr-2"></i>CPP
                            Management Strategies</h3>
                        <ul class="space-y-2">
                            <li><strong>• Maintain MAP:</strong> Vasopressors if needed</li>
                            <li><strong>• Control ICP:</strong> Osmotics, sedation, surgery</li>
                            <li><strong>• Avoid hypotension:</strong> SBP target >100 mmHg</li>
                            <li><strong>• Fluid resuscitation:</strong> Isotonic crystalloids</li>
                            <li><strong>• Monitor continuously:</strong> Arterial line preferred</li>
                        </ul>
                    </div>
                </div>
                <div class="highlight-box mt-6">
                    <h3 class="font-bold text-lg"><i class="fas fa-balance-scale"></i> Clinical Pearl</h3>
                    <p>CPP optimization is the cornerstone of brain resuscitation. Hypotension is the most common and
                        modifiable cause of secondary brain injury in the ED.</p>
                </div>
                <div class="nav-buttons">
                    <button class="btn btn-secondary" data-on-click="prevSlide()"><i class="fas fa-arrow-left"></i>
                        Previous</button>
                    <button class="btn" data-on-click="nextSlide()">Next <i class="fas fa-arrow-right"></i></button>
                </div>
            </div>
        </div>
    </div>

    <!-- Slide 5: Targeted Temperature Management -->
    <div class="slide" id="slide5">
        <div class="container">
            <div class="header">
                <h1>Targeted Temperature Management</h1>
                <p>Therapeutic Hypothermia</p>
            </div>
            <div class="content">
                <h2 class="section-title">Indications & Protocols</h2>
                <div class="grid grid-cols-2 gap-6">
                    <div class="bg-blue-50 p-6 rounded-lg">
                        <h3 class="font-bold text-xl mb-3 text-blue-800"><i
                                class="fas fa-thermometer-half mr-2"></i>Temperature Control After ROSC</h3>
                        <ul class="space-y-2">
                            <li><strong>• Post-cardiac arrest:</strong> Comatose survivors needing active temperature control</li>
                            <li><strong>• Severe TBI:</strong> Controversial, not standard</li>
                            <li><strong>• Refractory status epilepticus:</strong> Prolonged seizures</li>
                            <li><strong>• Target temperature:</strong> Use a deliberate protocol with active fever prevention; no single low target is clearly superior</li>
                            <li><strong>• Duration:</strong> For post-arrest patients, maintain protocolized temperature control for at least 36 hours; other indications follow subspecialty protocols</li>
                        </ul>
                    </div>
                    <div class="bg-red-50 p-6 rounded-lg border-l-4 border-red-500">
                        <h3 class="font-bold text-xl mb-3 text-red-800"><i
                                class="fas fa-exclamation-circle mr-2"></i>Temperature-Control Protocol</h3>
                        <ul class="space-y-2">
                            <li><strong>• Induction:</strong> Avoid routine cold saline loading; use device-based temperature control when needed</li>
                            <li><strong>• Maintenance:</strong> Automated feedback systems</li>
                            <li><strong>• Rewarming:</strong> Slow (0.25°C/hour)</li>
                            <li><strong>• Shivering control:</strong> Sedation ± neuromuscular blockade</li>
                            <li><strong>• Monitor complications:</strong> Infection, coagulopathy</li>
                        </ul>
                    </div>
                </div>
                <div class="highlight-box mt-6">
                    <h3 class="font-bold text-lg"><i class="fas fa-lightbulb"></i> Evidence Update (2025 ERC/ESICM)</h3>
                    <p>Recent guidelines favor strict fever prevention (maintain ≤37.5°C) and individualized temperature control over routine deep hypothermia for all comatose post-arrest patients. Aggressive fever prevention is a high-yield intervention to reduce secondary brain injury.</p>
                </div>
                <div class="nav-buttons">
                    <button class="btn btn-secondary" data-on-click="prevSlide()"><i class="fas fa-arrow-left"></i>
                        Previous</button>
                    <button class="btn" data-on-click="nextSlide()">Next <i class="fas fa-arrow-right"></i></button>
                </div>
            </div>
        </div>
    </div>

    <!-- Slide 6: Intracranial Pressure Management -->
    <div class="slide" id="slide6">
        <div class="container">
            <div class="header">
                <h1>Intracranial Pressure Management</h1>
                <p>ICP Control Strategies</p>
            </div>
            <div class="content">
                <h2 class="section-title">Monro-Kellie Doctrine & ICP Management</h2>
                <div class="grid grid-cols-2 gap-6">
                    <div class="bg-purple-50 p-6 rounded-lg">
                        <h3 class="font-bold text-xl mb-3 text-purple-800"><i class="fas fa-brain mr-2"></i>ICP
                            Thresholds & Monitoring</h3>
                        <ul class="space-y-2">
                            <li><strong>• Normal ICP:</strong>
                                &lt;15 mmHg</li>
                            <li><strong>• Elevated ICP:</strong> >20-25 mmHg</li>
                            <li><strong>• Critical ICP:</strong> >40 mmHg</li>
                            <li><strong>• Monitoring:</strong> Intraventricular catheter (gold standard)</li>
                            <li><strong>• Non-invasive:</strong> Optic nerve sheath diameter</li>
                        </ul>
                    </div>
                    <div class="bg-orange-50 p-6 rounded-lg">
                        <h3 class="font-bold text-xl mb-3 text-orange-800"><i class="fas fa-tools mr-2"></i>ICP
                            Management Strategies</h3>
                        <ul class="space-y-2">
                            <li><strong>• Head elevation:</strong> 30° head-up position</li>
                            <li><strong>• Osmotic therapy:</strong> Mannitol or hypertonic saline</li>
                            <li><strong>• Hyperventilation:</strong> Short-term only (pCO2 30-35)</li>
                            <li><strong>• Sedation:</strong> Reduce metabolic demand</li>
                            <li><strong>• Surgical intervention:</strong> Decompressive craniectomy</li>
                        </ul>
                    </div>
                </div>
                <div class="highlight-box mt-6">
                    <h3 class="font-bold text-lg"><i class="fas fa-stethoscope"></i> Clinical Application</h3>
                    <p>ICP management follows a tiered approach: optimize CPP, treat elevated ICP medically, then
                        surgically. Avoid prophylactic hyperventilation due to risk of ischemia.</p>
                </div>
                <div class="nav-buttons">
                    <button class="btn btn-secondary" data-on-click="prevSlide()"><i class="fas fa-arrow-left"></i>
                        Previous</button>
                    <button class="btn" data-on-click="nextSlide()">Next <i class="fas fa-arrow-right"></i></button>
                </div>
            </div>
        </div>
    </div>

    <!-- Slide 7: Post-Cardiac Arrest Care -->
    <div class="slide" id="slide7">
        <div class="container">
            <div class="header">
                <h1>Post-Cardiac Arrest Care</h1>
                <p>Brain-Focused Resuscitation</p>
            </div>
            <div class="content">
                <h2 class="section-title">Comprehensive Post-Arrest Management</h2>
                <div class="grid grid-cols-2 gap-6">
                    <div class="bg-green-50 p-6 rounded-lg">
                        <h3 class="font-bold text-xl mb-3 text-green-800"><i class="fas fa-heart mr-2"></i>Immediate
                            Priorities</h3>
                        <ul class="space-y-2">
                            <li><strong>• Optimize hemodynamics:</strong> Maintain MAP at least 65 mmHg and individualize higher targets if cerebral perfusion seems threatened</li>
                            <li><strong>• Temperature control:</strong> Start active fever prevention early after ROSC</li>
                            <li><strong>• Control seizures:</strong> EEG monitoring</li>
                            <li><strong>• Identify etiology:</strong> Coronary angiogram if indicated</li>
                            <li><strong>• Avoid hyperoxia:</strong> Target SpO2 94-98%</li>
                        </ul>
                    </div>
                    <div class="bg-blue-50 p-6 rounded-lg">
                        <h3 class="font-bold text-xl mb-3 text-blue-800"><i class="fas fa-chart-bar mr-2"></i>Neurologic
                            Prognostication</h3>
                        <ul class="space-y-2">
                            <li><strong>• Timing:</strong> ≥72 hours after ROSC or after rewarming/sedative clearance</li>
                            <li><strong>• Multimodal approach:</strong> Clinical exam + tests</li>
                            <li><strong>• Poor prognostic signs:</strong> Absent pupillary reflex, seizures</li>
                            <li><strong>• False positives:</strong> Sedatives, hypothermia</li>
                            <li><strong>• Family discussions:</strong> Early involvement</li>
                        </ul>
                    </div>
                </div>
                <div class="highlight-box mt-6">
                    <h3 class="font-bold text-lg"><i class="fas fa-clock"></i> Time-Sensitive Interventions</h3>
                    <p>Early post-arrest temperature control should emphasize fever prevention and a consistent protocol.
                        Early coronary angiography improves survival in appropriate patients. Comprehensive care reduces
                        secondary brain injury.</p>
                </div>
                <div class="nav-buttons">
                    <button class="btn btn-secondary" data-on-click="prevSlide()"><i class="fas fa-arrow-left"></i>
                        Previous</button>
                    <button class="btn" data-on-click="nextSlide()">Next <i class="fas fa-arrow-right"></i></button>
                </div>
            </div>
        </div>
    </div>

    <!-- Slide 8: Traumatic Brain Injury -->
    <div class="slide" id="slide8">
        <div class="container">
            <div class="header">
                <h1>Traumatic Brain Injury</h1>
                <p>ED Management Principles</p>
            </div>
            <div class="content">
                <h2 class="section-title">Initial Assessment & Management</h2>
                <div class="grid grid-cols-2 gap-6">
                    <div class="bg-red-50 p-6 rounded-lg border-l-4 border-red-500">
                        <h3 class="font-bold text-xl mb-3 text-red-800"><i class="fas fa-ambulance mr-2"></i>Primary
                            Survey</h3>
                        <ul class="space-y-2">
                            <li><strong>• Airway management:</strong> Protect C-spine</li>
                            <li><strong>• Breathing:</strong> Adequate oxygenation</li>
                            <li><strong>• Circulation:</strong> Control hemorrhage</li>
                            <li><strong>• Disability:</strong> GCS assessment</li>
                            <li><strong>• Exposure:</strong> Complete examination</li>
                        </ul>
                    </div>
                    <div class="bg-orange-50 p-6 rounded-lg">
                        <h3 class="font-bold text-xl mb-3 text-orange-800"><i
                                class="fas fa-brain mr-2"></i>Brain-Specific Interventions</h3>
                        <ul class="space-y-2">
                            <li><strong>• Maintain CPP:</strong> >60 mmHg initially</li>
                            <li><strong>• Normothermia:</strong> Avoid fever</li>
                            <li><strong>• Euvolemia:</strong> Avoid hypotension</li>
                            <li><strong>• Seizure prophylaxis:</strong> Controversial</li>
                            <li><strong>• Transfer timing:</strong> Stabilize then transfer</li>
                        </ul>
                    </div>
                </div>
                <div class="highlight-box mt-6">
                    <h3 class="font-bold text-lg"><i class="fas fa-user-md"></i> Key Principles</h3>
                    <p>Prevent secondary injury through maintenance of oxygenation, perfusion, and normothermia. Early
                        neurosurgical consultation for deteriorating patients.</p>
                </div>
                <div class="nav-buttons">
                    <button class="btn btn-secondary" data-on-click="prevSlide()"><i class="fas fa-arrow-left"></i>
                        Previous</button>
                    <button class="btn" data-on-click="nextSlide()">Next <i class="fas fa-arrow-right"></i></button>
                </div>
            </div>
        </div>
    </div>

    <!-- Slide 9: Acute Ischemic Stroke -->
    <div class="slide" id="slide9">
        <div class="container">
            <div class="header">
                <h1>Acute Ischemic Stroke</h1>
                <p>Time-Critical Brain Resuscitation</p>
            </div>
            <div class="content">
                <h2 class="section-title">Reperfusion Therapy</h2>
                <div class="grid grid-cols-2 gap-6">
                    <div class="bg-blue-50 p-6 rounded-lg">
                        <h3 class="font-bold text-xl mb-3 text-blue-800"><i class="fas fa-clock mr-2"></i>IV
                            Thrombolysis</h3>
                        <ul class="space-y-2">
                            <li><strong>• Time window:</strong> Within 4.5 hours</li>
                            <li><strong>• Inclusion criteria:</strong> NIHSS score, imaging</li>
                            <li><strong>• Exclusion criteria:</strong> Bleeding risk factors</li>
                            <li><strong>• Dose:</strong> 0.9 mg/kg (10% bolus, rest infusion)</li>
                            <li><strong>• Monitoring:</strong> Frequent neuro checks</li>
                        </ul>
                    </div>
                    <div class="bg-green-50 p-6 rounded-lg">
                        <h3 class="font-bold text-xl mb-3 text-green-800"><i
                                class="fas fa-procedures mr-2"></i>Mechanical Thrombectomy</h3>
                        <ul class="space-y-2">
                            <li><strong>• Large vessel occlusion:</strong> Anterior circulation</li>
                            <li><strong>• Time window:</strong> Up to 24 hours with imaging selection</li>
                            <li><strong>• ASPECTS score:</strong> >6 for consideration</li>
                            <li><strong>• Anesthesia:</strong> Conscious sedation preferred</li>
                            <li><strong>• Blood pressure:</strong> SBP &lt;140 mmHg initially</li>
                        </ul>
                    </div>
                </div>
                <div class="highlight-box mt-6">
                    <h3 class="font-bold text-lg"><i class="fas fa-stopwatch"></i> Time is Brain</h3>
                    <p>Every minute of delay reduces the chance of good outcome by 1.9%. Door-to-needle time &lt;60 minutes
                            remains the goal for IV thrombolysis. Comprehensive stroke centers improve outcomes.</p>
                </div>
                <div class="nav-buttons">
                    <button class="btn btn-secondary" data-on-click="prevSlide()"><i class="fas fa-arrow-left"></i>
                        Previous</button>
                    <button class="btn" data-on-click="nextSlide()">Next <i class="fas fa-arrow-right"></i></button>
                </div>
            </div>
        </div>
    </div>

    <!-- Slide 10: Status Epilepticus -->
    <div class="slide" id="slide10">
        <div class="container">
            <div class="header">
                <h1>Status Epilepticus</h1>
                <p>Refractory Seizure Management</p>
            </div>
            <div class="content">
                <h2 class="section-title">Brain Protection in Prolonged Seizures</h2>
                <div class="grid grid-cols-2 gap-6">
                    <div class="bg-red-50 p-6 rounded-lg border-l-4 border-red-500">
                        <h3 class="font-bold text-xl mb-3 text-red-800"><i class="fas fa-brain mr-2"></i>Pathophysiology
                        </h3>
                        <ul class="space-y-2">
                            <li><strong>• Neuronal injury:</strong> Excitotoxicity from glutamate</li>
                            <li><strong>• Metabolic stress:</strong> Increased energy demand</li>
                            <li><strong>• Cerebral edema:</strong> Blood-brain barrier breakdown</li>
                            <li><strong>• Systemic effects:</strong> Acidosis, rhabdomyolysis</li>
                            <li><strong>• Mortality:</strong> 20-30% in refractory cases</li>
                        </ul>
                    </div>
                    <div class="bg-orange-50 p-6 rounded-lg">
                        <h3 class="font-bold text-xl mb-3 text-orange-800"><i class="fas fa-syringe mr-2"></i>Treatment
                            Protocol</h3>
                        <ul class="space-y-2">
                            <li><strong>• Benzodiazepines:</strong> First-line (lorazepam, midazolam)</li>
                            <li><strong>• Anti-epileptics:</strong> Fosphenytoin, levetiracetam</li>
                            <li><strong>• Refractory SE:</strong> Propofol or midazolam infusion</li>
                            <li><strong>• EEG monitoring:</strong> Burst suppression</li>
                            <li><strong>• Intubation:</strong> Protect airway early</li>
                        </ul>
                    </div>
                </div>
                <div class="highlight-box mt-6">
                    <h3 class="font-bold text-lg"><i class="fas fa-exclamation-triangle"></i> Emergency Management</h3>
                    <p>Status epilepticus is a neurologic emergency requiring immediate treatment. Goal is seizure
                        cessation within 5 minutes to prevent permanent brain injury.</p>
                </div>
                <div class="nav-buttons">
                    <button class="btn btn-secondary" data-on-click="prevSlide()"><i class="fas fa-arrow-left"></i>
                        Previous</button>
                    <button class="btn" data-on-click="nextSlide()">Next <i class="fas fa-arrow-right"></i></button>
                </div>
            </div>
        </div>
    </div>

    <!-- Slide 11: Anoxic Brain Injury -->
    <div class="slide" id="slide11">
        <div class="container">
            <div class="header">
                <h1>Anoxic Brain Injury</h1>
                <p>Hypoxic-Ischemic Encephalopathy</p>
            </div>
            <div class="content">
                <h2 class="section-title">Post-Hypoxic Brain Resuscitation</h2>
                <div class="grid grid-cols-2 gap-6">
                    <div class="bg-blue-50 p-6 rounded-lg">
                        <h3 class="font-bold text-xl mb-3 text-blue-800"><i
                                class="fas fa-lungs mr-2"></i>Pathophysiology</h3>
                        <ul class="space-y-2">
                            <li><strong>• Global ischemia:</strong> Complete cessation of blood flow</li>
                            <li><strong>• Selective vulnerability:</strong> Hippocampus, neocortex</li>
                            <li><strong>• Delayed neuronal death:</strong> Hours to days</li>
                            <li><strong>• Inflammation cascade:</strong> Microglia activation</li>
                            <li><strong>• Recovery potential:</strong> Variable based on duration</li>
                        </ul>
                    </div>
                    <div class="bg-green-50 p-6 rounded-lg">
                        <h3 class="font-bold text-xl mb-3 text-green-800"><i
                                class="fas fa-thermometer-half mr-2"></i>Management Strategies</h3>
                        <ul class="space-y-2">
                            <li><strong>• Prevent secondary injury:</strong> Optimize perfusion</li>
                            <li><strong>• Temperature protocol:</strong> Prioritize fever prevention; deeper hypothermia is individualized</li>
                            <li><strong>• Seizure management:</strong> Common complication</li>
                            <li><strong>• Supportive care:</strong> Nutrition, skin care</li>
                            <li><strong>• Rehabilitation planning:</strong> Early involvement</li>
                        </ul>
                    </div>
                </div>
                <div class="highlight-box mt-6">
                    <h3 class="font-bold text-lg"><i class="fas fa-chart-line"></i> Prognostic Indicators</h3>
                    <p>Poor prognosis associated with absent brainstem reflexes, refractory status epilepticus, and
                        extensive cortical injury on MRI. Good recovery possible even after prolonged cardiac arrest.
                    </p>
                </div>
                <div class="nav-buttons">
                    <button class="btn btn-secondary" data-on-click="prevSlide()"><i class="fas fa-arrow-left"></i>
                        Previous</button>
                    <button class="btn" data-on-click="nextSlide()">Next <i class="fas fa-arrow-right"></i></button>
                </div>
            </div>
        </div>
    </div>

    <!-- Slide 12: Sedation & Analgesia -->
    <div class="slide" id="slide12">
        <div class="container">
            <div class="header">
                <h1>Sedation & Analgesia</h1>
                <p>Brain Injury Management</p>
            </div>
            <div class="content">
                <h2 class="section-title">Neuroprotective Sedation Strategies</h2>
                <div class="grid grid-cols-2 gap-6">
                    <div class="bg-purple-50 p-6 rounded-lg">
                        <h3 class="font-bold text-xl mb-3 text-purple-800"><i
                                class="fas fa-syringe mr-2"></i>Indications for Sedation</h3>
                        <ul class="space-y-2">
                            <li><strong>• ICP control:</strong> Reduce cerebral metabolic rate</li>
                            <li><strong>• Agitation:</strong> Prevent secondary injury</li>
                            <li><strong>• Shivering:</strong> During TTM</li>
                            <li><strong>• Mechanical ventilation:</strong> Patient comfort</li>
                            <li><strong>• Procedural sedation:</strong> ICP monitor placement</li>
                        </ul>
                    </div>
                    <div class="bg-indigo-50 p-6 rounded-lg">
                        <h3 class="font-bold text-xl mb-3 text-indigo-800"><i class="fas fa-pills mr-2"></i>Common
                            Agents</h3>
                        <ul class="space-y-2">
                            <li><strong>• Propofol:</strong> Rapid onset, short duration</li>
                            <li><strong>• Midazolam:</strong> Longer duration, accumulation</li>
                            <li><strong>• Dexmedetomidine:</strong> Minimal respiratory depression</li>
                            <li><strong>• Fentanyl:</strong> Analgesia without deep sedation</li>
                            <li><strong>• Ketamine:</strong> Preserves CPP, analgesic</li>
                        </ul>
                    </div>
                </div>
                <div class="highlight-box mt-6">
                    <h3 class="font-bold text-lg"><i class="fas fa-balance-scale"></i> Monitoring & Titration</h3>
                    <p>Use sedation scales (RASS, SAS) for objective assessment. Daily interruption trials reduce
                        duration and complications. Monitor for delirium and withdrawal.</p>
                </div>
                <div class="nav-buttons">
                    <button class="btn btn-secondary" data-on-click="prevSlide()"><i class="fas fa-arrow-left"></i>
                        Previous</button>
                    <button class="btn" data-on-click="nextSlide()">Next <i class="fas fa-arrow-right"></i></button>
                </div>
            </div>
        </div>
    </div>

    <!-- Slide 13: Electrolyte Management -->
    <div class="slide" id="slide13">
        <div class="container">
            <div class="header">
                <h1>Electrolyte Management</h1>
                <p>Brain Function Optimization</p>
            </div>
            <div class="content">
                <h2 class="section-title">Critical Electrolytes in Brain Injury</h2>
                <div class="grid grid-cols-2 gap-6">
                    <div class="bg-green-50 p-6 rounded-lg">
                        <h3 class="font-bold text-xl mb-3 text-green-800"><i class="fas fa-atom mr-2"></i>Sodium
                            Management</h3>
                        <ul class="space-y-2">
                            <li><strong>• Hyponatremia:</strong> Cerebral edema risk</li>
                            <li><strong>• Hypernatremia:</strong> From mannitol therapy</li>
                            <li><strong>• SIADH:</strong> Common after brain injury</li>
                            <li><strong>• Diabetes insipidus:</strong> Requires vasopressin</li>
                            <li><strong>• Monitoring:</strong> Frequent serum sodium</li>
                        </ul>
                    </div>
                    <div class="bg-blue-50 p-6 rounded-lg">
                        <h3 class="font-bold text-xl mb-3 text-blue-800"><i class="fas fa-flask mr-2"></i>Glucose
                            Control</h3>
                        <ul class="space-y-2">
                            <li><strong>• Hypoglycemia:</strong> Exacerbates injury</li>
                            <li><strong>• Hyperglycemia:</strong> Associated with poor outcomes</li>
                            <li><strong>• Target range:</strong> 140-180 mg/dL</li>
                            <li><strong>• Insulin therapy:</strong> If needed for control</li>
                            <li><strong>• Continuous monitoring:</strong> In critical cases</li>
                        </ul>
                    </div>
                </div>
                <div class="highlight-box mt-6">
                    <h3 class="font-bold text-lg"><i class="fas fa-brain"></i> Cerebral Considerations</h3>
                    <p>Electrolyte imbalances significantly affect brain function. Rapid correction of hyponatremia can
                        cause central pontine myelinolysis. Maintain euglycemia to optimize neurologic recovery.</p>
                </div>
                <div class="nav-buttons">
                    <button class="btn btn-secondary" data-on-click="prevSlide()"><i class="fas fa-arrow-left"></i>
                        Previous</button>
                    <button class="btn" data-on-click="nextSlide()">Next <i class="fas fa-arrow-right"></i></button>
                </div>
            </div>
        </div>
    </div>

    <!-- Slide 14: Multimodal Monitoring -->
    <div class="slide" id="slide14">
        <div class="container">
            <div class="header">
                <h1>Multimodal Monitoring</h1>
                <p>Advanced Brain Assessment</p>
            </div>
            <div class="content">
                <h2 class="section-title">Comprehensive Neurologic Monitoring</h2>
                <div class="grid grid-cols-2 gap-6">
                    <div class="bg-blue-50 p-6 rounded-lg">
                        <h3 class="font-bold text-xl mb-3 text-blue-800"><i class="fas fa-wave-square mr-2"></i>EEG
                            Monitoring</h3>
                        <ul class="space-y-2">
                            <li><strong>• Seizure detection:</strong> Non-convulsive seizures</li>
                            <li><strong>• Burst suppression:</strong> Therapeutic coma</li>
                            <li><strong>• Status epilepticus:</strong> Confirm cessation</li>
                            <li><strong>• Prognostication:</strong> Post-cardiac arrest</li>
                            <li><strong>• Continuous monitoring:</strong> Preferred in ICU</li>
                        </ul>
                    </div>
                    <div class="bg-green-50 p-6 rounded-lg">
                        <h3 class="font-bold text-xl mb-3 text-green-800"><i class="fas fa-eye mr-2"></i>Pupillometry
                        </h3>
                        <ul class="space-y-2">
                            <li><strong>• Quantitative assessment:</strong> Pupil size and reactivity</li>
                            <li><strong>• Neurological pupil index:</strong> Automated scoring</li>
                            <li><strong>• ICP correlation:</strong> Unilateral changes</li>
                            <li><strong>• Serial measurements:</strong> Trend monitoring</li>
                            <li><strong>• Prognostic value:</strong> Outcome prediction</li>
                        </ul>
                    </div>
                </div>
                <div class="highlight-box mt-6">
                    <h3 class="font-bold text-lg"><i class="fas fa-search"></i> Advanced Monitoring</h3>
                    <p>Multimodal monitoring provides comprehensive assessment of brain function. Integration of
                        clinical exam, imaging, and physiologic data guides management decisions.</p>
                </div>
                <div class="nav-buttons">
                    <button class="btn btn-secondary" data-on-click="prevSlide()"><i class="fas fa-arrow-left"></i>
                        Previous</button>
                    <button class="btn" data-on-click="nextSlide()">Next <i class="fas fa-arrow-right"></i></button>
                </div>
            </div>
        </div>
    </div>

    <!-- Slide 15: Neuroprotective Strategies -->
    <div class="slide" id="slide15">
        <div class="container">
            <div class="header">
                <h1>Neuroprotective Strategies</h1>
                <p>Emerging Therapies</p>
            </div>
            <div class="content">
                <h2 class="section-title">Beyond Conventional Management</h2>
                <div class="grid grid-cols-2 gap-6">
                    <div class="bg-purple-50 p-6 rounded-lg">
                        <h3 class="font-bold text-xl mb-3 text-purple-800"><i class="fas fa-dna mr-2"></i>Pharmacologic
                            Neuroprotection</h3>
                        <ul class="space-y-2">
                            <li><strong>• Antioxidants:</strong> Vitamin E, selenium</li>
                            <li><strong>• Anti-inflammatory:</strong> Steroids (controversial)</li>
                            <li><strong>• NMDA antagonists:</strong> Ketamine, magnesium</li>
                            <li><strong>• Erythropoietin:</strong> Neuroprotective effects</li>
                            <li><strong>• Citicoline:</strong> Membrane stabilization</li>
                        </ul>
                    </div>
                    <div class="bg-indigo-50 p-6 rounded-lg">
                        <h3 class="font-bold text-xl mb-3 text-indigo-800"><i class="fas fa-microchip mr-2"></i>Advanced
                            Therapies</h3>
                        <ul class="space-y-2">
                            <li><strong>• Xenon gas:</strong> NMDA receptor antagonism</li>
                            <li><strong>• Therapeutic gases:</strong> Hyperbaric oxygen</li>
                            <li><strong>• Stem cell therapy:</strong> Experimental</li>
                            <li><strong>• Neuromodulation:</strong> Vagus nerve stimulation</li>
                            <li><strong>• Precision medicine:</strong> Genetic biomarkers</li>
                        </ul>
                    </div>
                </div>
                <div class="highlight-box mt-6">
                    <h3 class="font-bold text-lg"><i class="fas fa-flask"></i> Evidence Status</h3>
                    <p>Many neuroprotective strategies show promise in animal models but lack robust human evidence.
                        Focus on proven interventions while participating in clinical trials for emerging therapies.</p>
                </div>
                <div class="nav-buttons">
                    <button class="btn btn-secondary" data-on-click="prevSlide()"><i class="fas fa-arrow-left"></i>
                        Previous</button>
                    <button class="btn" data-on-click="nextSlide()">Next <i class="fas fa-arrow-right"></i></button>
                </div>
            </div>
        </div>
    </div>

    <!-- Slide 16: Pediatric Considerations -->
    <div class="slide" id="slide16">
        <div class="container">
            <div class="header">
                <h1>Pediatric Brain Resuscitation</h1>
                <p>Age-Specific Management</p>
            </div>
            <div class="content">
                <h2 class="section-title">Special Considerations in Children</h2>
                <div class="grid grid-cols-2 gap-6">
                    <div class="bg-green-50 p-6 rounded-lg">
                        <h3 class="font-bold text-xl mb-3 text-green-800"><i class="fas fa-child mr-2"></i>Age-Related
                            Differences</h3>
                        <ul class="space-y-2">
                            <li><strong>• Cerebral autoregulation:</strong> Less developed</li>
                            <li><strong>• ICP thresholds:</strong> Age-dependent</li>
                            <li><strong>• Skull compliance:</strong> Greater plasticity</li>
                            <li><strong>• Metabolic rate:</strong> Higher than adults</li>
                            <li><strong>• Recovery potential:</strong> Better than adults</li>
                        </ul>
                    </div>
                    <div class="bg-blue-50 p-6 rounded-lg">
                        <h3 class="font-bold text-xl mb-3 text-blue-800"><i class="fas fa-thermometer-half mr-2"></i>Temperature
                            in Pediatrics</h3>
                        <ul class="space-y-2">
                            <li><strong>• Post-cardiac arrest:</strong> Use a specialist pediatric temperature-control protocol</li>
                            <li><strong>• Traumatic brain injury:</strong> Controversial</li>
                            <li><strong>• Seizures:</strong> Avoid fever and follow subspecialty guidance</li>
                            <li><strong>• Rewarming rate:</strong> 0.5°C every 2 hours</li>
                            <li><strong>• Shivering prevention:</strong> Chloral hydrate, opioids</li>
                        </ul>
                    </div>
                </div>
                <div class="highlight-box mt-6">
                    <h3 class="font-bold text-lg"><i class="fas fa-users"></i> Family-Centered Care</h3>
                    <p>Pediatric brain injury requires multidisciplinary approach including child life specialists,
                        psychologists, and family support. Age-appropriate communication and developmental
                        considerations.</p>
                </div>
                <div class="nav-buttons">
                    <button class="btn btn-secondary" data-on-click="prevSlide()"><i class="fas fa-arrow-left"></i>
                        Previous</button>
                    <button class="btn" data-on-click="nextSlide()">Next <i class="fas fa-arrow-right"></i></button>
                </div>
            </div>
        </div>
    </div>

    <!-- Slide 17: Prognostication -->
    <div class="slide" id="slide17">
        <div class="container">
            <div class="header">
                <h1>Neurologic Prognostication</h1>
                <p>Outcome Prediction</p>
            </div>
            <div class="content">
                <h2 class="section-title">Evidence-Based Prognostic Indicators</h2>
                <div class="grid grid-cols-2 gap-6">
                    <div class="bg-red-50 p-6 rounded-lg border-l-4 border-red-500">
                        <h3 class="font-bold text-xl mb-3 text-red-800"><i class="fas fa-times-circle mr-2"></i>Poor
                            Prognostic Signs</h3>
                        <ul class="space-y-2">
                            <li><strong>• Absent brainstem reflexes:</strong> At 72 hours</li>
                            <li><strong>• Status epilepticus:</strong> Refractory seizures</li>
                            <li><strong>• Extensive cortical injury:</strong> MRI findings</li>
                            <li><strong>• Bilateral absent SSEP:</strong> Somatosensory evoked potentials</li>
                            <li><strong>• Neuron-specific enolase:</strong> >33 μg/L</li>
                        </ul>
                    </div>
                    <div class="bg-green-50 p-6 rounded-lg">
                        <h3 class="font-bold text-xl mb-3 text-green-800"><i class="fas fa-check-circle mr-2"></i>False
                            Positive Risks</h3>
                        <ul class="space-y-2">
                            <li><strong>• Sedative medications:</strong> Depress brainstem reflexes</li>
                            <li><strong>• Hypothermia:</strong> Affects examination</li>
                            <li><strong>• Metabolic disturbances:</strong> Electrolyte abnormalities</li>
                            <li><strong>• Timing of assessment:</strong> Too early evaluation</li>
                            <li><strong>• Systemic illness:</strong> Sepsis, multiorgan failure</li>
                        </ul>
                    </div>
                </div>
                <div class="highlight-box mt-6">
                    <h3 class="font-bold text-lg"><i class="fas fa-gavel"></i> Ethical Considerations</h3>
                    <p>Prognostication requires multimodal assessment. False positives can lead to premature withdrawal
                        of care. Family involvement and shared decision-making are essential.</p>
                </div>
                <div class="nav-buttons">
                    <button class="btn btn-secondary" data-on-click="prevSlide()"><i class="fas fa-arrow-left"></i>
                        Previous</button>
                    <button class="btn" data-on-click="nextSlide()">Next <i class="fas fa-arrow-right"></i></button>
                </div>
            </div>
        </div>
    </div>

    <!-- Slide 18: Rehabilitation Planning -->
    <div class="slide" id="slide18">
        <div class="container">
            <div class="header">
                <h1>Rehabilitation Planning</h1>
                <p>Recovery & Long-Term Care</p>
            </div>
            <div class="content">
                <h2 class="section-title">Comprehensive Recovery Strategies</h2>
                <div class="grid grid-cols-2 gap-6">
                    <div class="bg-blue-50 p-6 rounded-lg">
                        <h3 class="font-bold text-xl mb-3 text-blue-800"><i class="fas fa-running mr-2"></i>Early
                            Rehabilitation</h3>
                        <ul class="space-y-2">
                            <li><strong>• Mobilization:</strong> As soon as hemodynamically stable</li>
                            <li><strong>• Physical therapy:</strong> Prevent contractures</li>
                            <li><strong>• Occupational therapy:</strong> ADLs training</li>
                            <li><strong>• Speech therapy:</strong> Communication assessment</li>
                            <li><strong>• Cognitive rehabilitation:</strong> Memory, executive function</li>
                        </ul>
                    </div>
                    <div class="bg-green-50 p-6 rounded-lg">
                        <h3 class="font-bold text-xl mb-3 text-green-800"><i class="fas fa-home mr-2"></i>Discharge
                            Planning</h3>
                        <ul class="space-y-2">
                            <li><strong>• Home modifications:</strong> Accessibility adaptations</li>
                            <li><strong>• Caregiver training:</strong> Family education</li>
                            <li><strong>• Community resources:</strong> Support services</li>
                            <li><strong>• Follow-up care:</strong> Primary care, specialists</li>
                            <li><strong>• Assistive devices:</strong> Mobility aids, communication tools</li>
                        </ul>
                    </div>
                </div>
                <div class="highlight-box mt-6">
                    <h3 class="font-bold text-lg"><i class="fas fa-users"></i> Interdisciplinary Approach</h3>
                    <p>Brain injury rehabilitation requires coordinated care from multiple disciplines. Early
                        involvement of rehabilitation specialists improves functional outcomes and quality of life.</p>
                </div>
                <div class="nav-buttons">
                    <button class="btn btn-secondary" data-on-click="prevSlide()"><i class="fas fa-arrow-left"></i>
                        Previous</button>
                    <button class="btn" data-on-click="nextSlide()">Next <i class="fas fa-arrow-right"></i></button>
                </div>
            </div>
        </div>
    </div>

    <!-- Slide 19: Quality Improvement -->
    <div class="slide" id="slide19">
        <div class="container">
            <div class="header">
                <h1>Quality Improvement</h1>
                <p>Systems-Based Brain Resuscitation</p>
            </div>
            <div class="content">
                <h2 class="section-title">Optimizing Brain Resuscitation Outcomes</h2>
                <div class="grid grid-cols-2 gap-6">
                    <div class="bg-purple-50 p-6 rounded-lg">
                        <h3 class="font-bold text-xl mb-3 text-purple-800"><i
                                class="fas fa-clipboard-check mr-2"></i>Performance Measures</h3>
                        <ul class="space-y-2">
                            <li><strong>• Temperature control:</strong> Early fever prevention after ROSC</li>
                            <li><strong>• CPP maintenance:</strong> >60 mmHg</li>
                            <li><strong>• Fever prevention:</strong> Temperature &lt;37.5°C</li>
                            <li><strong>• Seizure recognition:</strong> Continuous EEG</li>
                            <li><strong>• Door-to-intervention time:</strong> For stroke/TBI</li>
                        </ul>
                    </div>
                    <div class="bg-orange-50 p-6 rounded-lg">
                        <h3 class="font-bold text-xl mb-3 text-orange-800"><i class="fas fa-cogs mr-2"></i>Process
                            Improvements</h3>
                        <ul class="space-y-2">
                            <li><strong>• Protocol standardization:</strong> Order sets, checklists</li>
                            <li><strong>• Team training:</strong> Simulation-based education</li>
                            <li><strong>• Data collection:</strong> Registry participation</li>
                            <li><strong>• Peer review:</strong> Case debriefing</li>
                            <li><strong>• Equipment standardization:</strong> Reliable monitoring tools</li>
                        </ul>
                    </div>
                </div>
                <div class="highlight-box mt-6">
                    <h3 class="font-bold text-lg"><i class="fas fa-chart-line"></i> Measuring Success</h3>
                    <p>Track functional outcomes, mortality rates, and protocol adherence. Quality improvement
                        initiatives should focus on systems issues that affect brain resuscitation delivery.</p>
                </div>
                <div class="nav-buttons">
                    <button class="btn btn-secondary" data-on-click="prevSlide()"><i class="fas fa-arrow-left"></i>
                        Previous</button>
                    <button class="btn" data-on-click="nextSlide()">Begin Quiz <i class="fas fa-question-circle"></i></button>
                </div>
            </div>
        </div>
    </div>

    <!-- Slide 20: Case Study -->
    <div class="slide" id="slide20">
        <div class="container">
            <div class="header">
                <h1>Complex Case Study</h1>
                <p>Applying Brain Resuscitation Principles</p>
            </div>
            <div class="content">
                <h2 class="section-title">Integration of Knowledge</h2>
                <div class="bg-gray-50 p-6 rounded-lg mb-6">
                    <h3 class="font-bold text-lg mb-3 text-gray-800"><i class="fas fa-user-injured mr-2"></i> Case
                        Presentation</h3>
                    <p class="mb-4"><strong>Scenario:</strong> 45-year-old male presents after witnessed cardiac arrest.
                        ROSC achieved after 25 minutes of CPR. Initial rhythm was VF, now in ICU comatose with GCS 3.
                    </p>

                    <div class="grid grid-cols-2 gap-4">
                        <div class="bg-white p-4 rounded">
                            <h4 class="font-bold text-blue-800">Immediate Management:</h4>
                            <ul class="text-sm space-y-1">
                                <li>• TTM protocol initiation</li>
                                <li>• Coronary angiography</li>
                                <li>• EEG monitoring for seizures</li>
                                <li>• Hemodynamic optimization</li>
                            </ul>
                        </div>
                        <div class="bg-white p-4 rounded">
                            <h4 class="font-bold text-green-800">Ongoing Care:</h4>
                            <ul class="text-sm space-y-1">
                                <li>• Multimodal monitoring</li>
                                <li>• Family counseling</li>
                                <li>• Rehabilitation planning</li>
                                <li>• Prognostic assessment</li>
                            </ul>
                        </div>
                    </div>
                </div>

                <div class="highlight-box mt-6">
                    <h3 class="font-bold text-lg"><i class="fas fa-lightbulb"></i> Key Takeaways</h3>
                    <p>Brain resuscitation requires comprehensive, protocol-driven care. Integration of multiple
                        strategies (hemodynamics, temperature, seizure control) provides the best chance for neurologic
                        recovery.</p>
                </div>
                <div class="nav-buttons">
                    <button class="btn btn-secondary" data-on-click="prevSlide()"><i class="fas fa-arrow-left"></i>
                        Previous</button>
                    <button class="btn" data-on-click="nextSlide()">Begin Quiz <i class="fas fa-question-circle"></i></button>
                </div>
            </div>
        </div>
    </div>

    <!-- Slide 21: MCQ 1 -->
    <div class="slide" id="slide21">
        <div class="container">
            <div class="header">
                <h1>Quiz Question 1</h1>
                <p>Test Your Knowledge</p>
            </div>
            <div class="content">
                <h2 class="section-title">A patient with severe traumatic brain injury has ICP of 35 mmHg and MAP of 85
                    mmHg. What is their cerebral perfusion pressure?</h2>
                <div class="space-y-3 mt-6">
                    <div class="quiz-option" data-on-click="selectQuizAnswer(this, 0, 1)">
                        <span class="font-bold mr-3">A.</span> 35 mmHg
                    </div>
                    <div class="quiz-option" data-on-click="selectQuizAnswer(this, 1, 1)">
                        <span class="font-bold mr-3">B.</span> 50 mmHg
                    </div>
                    <div class="quiz-option" data-on-click="selectQuizAnswer(this, 2, 1)">
                        <span class="font-bold mr-3">C.</span> 85 mmHg
                    </div>
                    <div class="quiz-option" data-on-click="selectQuizAnswer(this, 3, 1)">
                        <span class="font-bold mr-3">D.</span> 120 mmHg
                    </div>
                </div>
                <div id="quizFeedback1" class="quiz-feedback mt-4 mb-4" style="display: none;"></div>
                <div id="quizExplanation1" class="quiz-explanation mt-6" style="display: none;">
                    <h4>Correct! 50 mmHg</h4>
                    <p>Correct. CPP = MAP - ICP = 85 mmHg - 35 mmHg = 50 mmHg. This is below the target range of 60-80
                        mmHg, indicating inadequate cerebral perfusion requiring intervention.</p>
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

    <!-- Slide 22: MCQ 2 -->
    <div class="slide" id="slide22">
        <div class="container">
            <div class="header">
                <h1>Quiz Question 2</h1>
                <p>Test Your Knowledge</p>
            </div>
            <div class="content">
                <h2 class="section-title">A 65-year-old patient presents with acute ischemic stroke symptoms. Last known
                    well time was 2 hours ago. NIHSS score is 18. What is the most appropriate initial management?</h2>
                <div class="space-y-3 mt-6">
                    <div class="quiz-option" data-on-click="selectQuizAnswer(this, 0, 2)">
                        <span class="font-bold mr-3">A.</span> Immediate mechanical thrombectomy
                    </div>
                    <div class="quiz-option" data-on-click="selectQuizAnswer(this, 1, 2)">
                        <span class="font-bold mr-3">B.</span> IV thrombolysis administration
                    </div>
                    <div class="quiz-option" data-on-click="selectQuizAnswer(this, 2, 2)">
                        <span class="font-bold mr-3">C.</span> Conservative management with antiplatelets
                    </div>
                    <div class="quiz-option" data-on-click="selectQuizAnswer(this, 3, 2)">
                        <span class="font-bold mr-3">D.</span> Wait for MRI results
                    </div>
                </div>
                <div id="quizFeedback2" class="quiz-feedback mt-4 mb-4" style="display: none;"></div>
                <div id="quizExplanation2" class="quiz-explanation mt-6" style="display: none;">
                    <h4>Correct! IV thrombolysis administration</h4>
                    <p>Correct. Within the 4.5-hour window and without contraindications, IV thrombolysis remains a
                        first-line reperfusion option for eligible patients with acute ischemic stroke. Time from symptom
                        onset is critical.
                    </p>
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

    <!-- Slide 23: MCQ 3 -->
    <div class="slide" id="slide23">
        <div class="container">
            <div class="header">
                <h1>Quiz Question 3</h1>
                <p>Test Your Knowledge</p>
            </div>
            <div class="content">
                <h2 class="section-title">A patient with refractory status epilepticus fails to respond to
                    benzodiazepines and fosphenytoin. What is the next best step in management?</h2>
                <div class="space-y-3 mt-6">
                    <div class="quiz-option" data-on-click="selectQuizAnswer(this, 0, 3)">
                        <span class="font-bold mr-3">A.</span> Repeat fosphenytoin at higher dose
                    </div>
                    <div class="quiz-option" data-on-click="selectQuizAnswer(this, 1, 3)">
                        <span class="font-bold mr-3">B.</span> Initiate propofol infusion
                    </div>
                    <div class="quiz-option" data-on-click="selectQuizAnswer(this, 2, 3)">
                        <span class="font-bold mr-3">C.</span> Add oral anticonvulsants
                    </div>
                    <div class="quiz-option" data-on-click="selectQuizAnswer(this, 3, 3)">
                        <span class="font-bold mr-3">D.</span> Wait for EEG results
                    </div>
                </div>
                <div id="quizFeedback3" class="quiz-feedback mt-4 mb-4" style="display: none;"></div>
                <div id="quizExplanation3" class="quiz-explanation mt-6" style="display: none;">
                    <h4>Correct! Initiate propofol infusion</h4>
                    <p>Correct. For refractory status epilepticus, anesthetic agents like propofol are indicated after
                        failure of first- and second-line therapies. Continuous EEG monitoring should accompany
                        anesthetic management.</p>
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

    <!-- Slide 24: MCQ 4 -->
    <div class="slide" id="slide24">
        <div class="container">
            <div class="header">
                <h1>Quiz Question 4</h1>
                <p>Test Your Knowledge</p>
            </div>
            <div class="content">
                <h2 class="section-title">During targeted temperature management for post-cardiac arrest care, what is
                    the most critical complication to monitor for?</h2>
                <div class="space-y-3 mt-6">
                    <div class="quiz-option" data-on-click="selectQuizAnswer(this, 0, 4)">
                        <span class="font-bold mr-3">A.</span> Hyperthermia
                    </div>
                    <div class="quiz-option" data-on-click="selectQuizAnswer(this, 1, 4)">
                        <span class="font-bold mr-3">B.</span> Shivering
                    </div>
                    <div class="quiz-option" data-on-click="selectQuizAnswer(this, 2, 4)">
                        <span class="font-bold mr-3">C.</span> Infection
                    </div>
                    <div class="quiz-option" data-on-click="selectQuizAnswer(this, 3, 4)">
                        <span class="font-bold mr-3">D.</span> Coagulopathy
                    </div>
                </div>
                <div id="quizFeedback4" class="quiz-feedback mt-4 mb-4" style="display: none;"></div>
                <div id="quizExplanation4" class="quiz-explanation mt-6" style="display: none;">
                    <h4>Correct! Shivering</h4>
                    <p>Correct. Shivering increases metabolic demand and interferes with cooling. Aggressive shivering
                        prevention with sedation, analgesia, and neuromuscular blockade is essential for effective TTM.
                    </p>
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

    <!-- Slide 25: MCQ 5 -->
    <div class="slide" id="slide25">
        <div class="container">
            <div class="header">
                <h1>Quiz Question 5</h1>
                <p>Test Your Knowledge</p>
            </div>
            <div class="content">
                <h2 class="section-title">A patient with traumatic brain injury develops hyponatremia (Na 128 mEq/L).
                    What is the most likely cause?</h2>
                <div class="space-y-3 mt-6">
                    <div class="quiz-option" data-on-click="selectQuizAnswer(this, 0, 5)">
                        <span class="font-bold mr-3">A.</span> Hypertonic saline administration
                    </div>
                    <div class="quiz-option" data-on-click="selectQuizAnswer(this, 1, 5)">
                        <span class="font-bold mr-3">B.</span> Syndrome of inappropriate antidiuretic hormone
                    </div>
                    <div class="quiz-option" data-on-click="selectQuizAnswer(this, 2, 5)">
                        <span class="font-bold mr-3">C.</span> Diabetes insipidus
                    </div>
                    <div class="quiz-option" data-on-click="selectQuizAnswer(this, 3, 5)">
                        <span class="font-bold mr-3">D.</span> Mannitol therapy
                    </div>
                </div>
                <div id="quizFeedback5" class="quiz-feedback mt-4 mb-4" style="display: none;"></div>
                <div id="quizExplanation5" class="quiz-explanation mt-6" style="display: none;">
                    <h4>Correct! Syndrome of inappropriate antidiuretic hormone</h4>
                    <p>Correct. SIADH is common after brain injury and causes hyponatremia through inappropriate ADH
                        secretion. Fluid restriction and careful sodium correction are typically required.</p>
                </div>
                <div class="flex justify-between mt-8">
                    <button class="btn btn-secondary" data-on-click="prevSlide()"><i class="fas fa-arrow-left"></i>
                        Previous</button>
                    <button class="btn" data-on-click="nextSlide()" id="nextBtn5" style="display: none;">Complete Course <i
                            class="fas fa-trophy"></i></button>
                </div>
            </div>
        </div>
    </div>

    <!-- Slide 26: Completion -->
    <div class="slide" id="slide26">
        <div class="container">
            <div class="header">
                <h1>Course Completed!</h1>
                <p>Brain Resuscitation - References & Final Assessment</p>
            </div>
            <div class="content">
                <h2 class="section-title">Key Guidelines and Studies</h2>
                <div class="grid grid-cols-2 gap-6 mb-8">
                    <div class="bg-blue-50 p-4 rounded-lg">
                        <h4 class="font-bold text-blue-800">AHA Neurocritical Updates</h4>
                        <ul class="space-y-1 text-sm">
                            <li>• 2025 post-cardiac arrest care guidance</li>
                            <li>• Temperature, oxygen, ventilation, and seizure targets</li>
                            <li>• 2026 acute ischemic stroke guidance</li>
                        </ul>
                    </div>
                    <div class="bg-green-50 p-4 rounded-lg">
                        <h4 class="font-bold text-green-800">Brain Trauma & Neurocritical Care</h4>
                        <ul class="space-y-1 text-sm">
                            <li>• Brain Trauma Foundation severe TBI guidance</li>
                            <li>• Neurocritical Care neuroprognostication after cardiac arrest</li>
                            <li>• ICP, cerebral edema, and multimodal monitoring principles</li>
                        </ul>
                    </div>
                </div>

                <div class="text-center">
                    <div class="bg-green-50 p-8 rounded-lg mb-6">
                        <i class="fas fa-trophy text-6xl text-green-600 mb-4"></i>
                        <h2 class="text-2xl font-bold text-green-800 mb-2">Congratulations!</h2>
                        <p class="text-lg text-green-700">You have successfully completed the Brain Resuscitation
                            course.</p>
                    </div>
                    <button class="btn js-complete-btn" data-on-click="handleCourseCompletion()">Complete Course</button>
                </div>
                <div class="text-center mt-8 text-sm text-gray-500">
                    <p>This course is based on current evidence-based guidelines and best practices in emergency
                        medicine.</p>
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

    <script nonce="<?php echo $cspNonce; ?>">let currentSlide = 1;
        const totalSlides = <?php echo (int) $totalSlides; ?>;
        const brainResuscitationSlideRegistry = [
            { number: 1, id: 'intro', kind: 'intro', label: 'Start Here' },
            { number: 2, id: 'objectives', kind: 'content', label: 'Objectives' },
            { number: 3, id: 'pathophysiology', kind: 'content', label: 'Pathophysiology' },
            { number: 4, id: 'cpp', kind: 'content', label: 'CPP' },
            { number: 5, id: 'temperature', kind: 'content', label: 'Temperature' },
            { number: 6, id: 'icp', kind: 'content', label: 'ICP Management' },
            { number: 7, id: 'post-arrest', kind: 'content', label: 'Post-Arrest Care' },
            { number: 8, id: 'tbi', kind: 'content', label: 'TBI' },
            { number: 9, id: 'stroke', kind: 'content', label: 'Stroke' },
            { number: 10, id: 'status-epilepticus', kind: 'content', label: 'Status Epilepticus' },
            { number: 11, id: 'anoxic-injury', kind: 'content', label: 'Anoxic Injury' },
            { number: 12, id: 'sedation', kind: 'content', label: 'Sedation' },
            { number: 13, id: 'electrolytes', kind: 'content', label: 'Electrolytes' },
            { number: 14, id: 'monitoring', kind: 'content', label: 'Monitoring' },
            { number: 15, id: 'neuroprotection', kind: 'content', label: 'Neuroprotection' },
            { number: 16, id: 'pediatrics', kind: 'content', label: 'Pediatrics' },
            { number: 17, id: 'prognostication', kind: 'content', label: 'Prognostication' },
            { number: 18, id: 'rehabilitation', kind: 'content', label: 'Rehabilitation' },
            { number: 19, id: 'quality', kind: 'content', label: 'Quality Improvement' },
            { number: 20, id: 'case-study', kind: 'content', label: 'Case Study' },
            { number: 21, id: 'quiz-1', kind: 'quiz', label: 'Quiz 1' },
            { number: 22, id: 'quiz-2', kind: 'quiz', label: 'Quiz 2' },
            { number: 23, id: 'quiz-3', kind: 'quiz', label: 'Quiz 3' },
            { number: 24, id: 'quiz-4', kind: 'quiz', label: 'Quiz 4' },
            { number: 25, id: 'quiz-5', kind: 'quiz', label: 'Quiz 5' },
            { number: 26, id: 'completion', kind: 'completion', label: 'Finish' }
        ];

        function buildBrainResuscitationShellChrome() {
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

            brainResuscitationSlideRegistry.forEach((entry) => {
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
                if (option.dataset.brainQuizKeybound === '1') {
                    return;
                }

                option.dataset.brainQuizKeybound = '1';
                option.addEventListener('keydown', (event) => {
                    if (event.key !== 'Enter' && event.key !== ' ') {
                        return;
                    }

                    event.preventDefault();
                    option.click();
                });
            });
        }

        buildBrainResuscitationShellChrome();

        function selectQuizAnswer(element, selectedIndex, questionNumber) {
            const options = element.parentNode.querySelectorAll('.quiz-option');
            const correctAnswers = [1, 0, 1, 1, 1]; // Correct answers for questions 1-5 (0-indexed: B, A, B, B, B)
            const correctIndex = correctAnswers[questionNumber - 1];
            const explanationDiv = document.getElementById(`quizExplanation${questionNumber}`);
            const nextBtn = document.getElementById(`nextBtn${questionNumber}`);
            const isCorrect = selectedIndex === correctIndex;

            // Disable all options
            options.forEach(opt => {
                opt.classList.add('disabled');
                opt.onclick = null;
            });

            // Mark selected answer
            element.classList.add('selected');

            // Create feedback message
            let feedbackHtml = '';
            if (isCorrect) {
                element.classList.add('correct');
                feedbackHtml = '<div class="mb-4 p-4 rounded-lg bg-green-100 border-l-4 border-green-500"><h4 class="font-bold text-green-700 flex items-center gap-2"><i class="fas fa-check-circle"></i> Correct!</h4><p class="text-green-600 mt-1">Well done! You selected the right answer.</p></div>';
            } else {
                element.classList.add('incorrect');
                options[correctIndex].classList.add('correct');
                feedbackHtml = '<div class="mb-4 p-4 rounded-lg bg-red-100 border-l-4 border-red-500"><h4 class="font-bold text-red-700 flex items-center gap-2"><i class="fas fa-times-circle"></i> Incorrect</h4><p class="text-red-600 mt-1">The correct answer is highlighted in green.</p></div>';
            }

            // Insert feedback before explanation and show both
            if (explanationDiv) {
                const originalContent = explanationDiv.innerHTML;
                if (!explanationDiv.dataset.originalContent) {
                    explanationDiv.dataset.originalContent = originalContent;
                }
                explanationDiv.innerHTML = feedbackHtml + explanationDiv.dataset.originalContent;
                explanationDiv.style.display = 'block';
            }

            // Show next button
            if (nextBtn) {
                nextBtn.style.display = 'inline-flex';
            }
        }

        function updateProgress() {
            const progressFill = document.querySelector('.progress-fill');
            const percentage = ((currentSlide - 1) / (totalSlides - 1)) * 100;
            if (progressFill) {
                progressFill.style.width = `${percentage}%`;
            }
        }

        function showSlide(slideNumber) {
            if (window.EDU_SHELL_COURSE && typeof window.__EDU_SHELL_SHOW_SLIDE === 'function') {
                window.__EDU_SHELL_SHOW_SLIDE(slideNumber);
                return;
            }

            // First hide all slides completely
            document.querySelectorAll('.slide').forEach(slide => {
                slide.classList.remove('active');
                slide.style.display = 'none'; // Explicit hide
            });

            // Then show the target slide
            const newSlide = document.getElementById(`slide${slideNumber}`);
            if (newSlide) {
                newSlide.classList.add('active');
                newSlide.style.display = 'flex'; // Explicit show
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

        function showCopyrightInfo() {
            alert('© 2026 Emergency Medicine Education Platform\n\nAll content is for educational purposes only and is not intended as medical advice.\n\nCreated by AAliMD 🇸🇦\n\nReferences and guidelines cited are current as of 2026.');
        }

        function closeAuthorBox() {
            const authorBox = document.getElementById('author-box');
            if (authorBox) authorBox.style.display = 'none';
        }
    </script>


<!-- EDU_EVIDENCE_FOOTER: auto-updated clinical source trail -->
<section class="edu-evidence-footer" aria-label="Key evidence sources" style="max-width:56rem;margin:2rem auto;padding:1.25rem 1.5rem;border:1px solid #e5e7eb;border-radius:0.75rem;background:#f8fafc;">
  <h2 style="font-size:1.1rem;font-weight:700;color:#0f172a;margin:0 0 0.5rem 0;"><i class="fas fa-book-medical" aria-hidden="true"></i> Key Evidence Sources</h2>
  <p style="font-size:0.85rem;color:#475569;margin:0 0 0.75rem 0;">Primary guidelines and landmark sources for this module. Confirm local protocols and the newest society updates before practice change.</p>
  <ul style="margin:0;padding-left:1.1rem;font-size:0.9rem;color:#1e293b;">
    <li style="margin:0.35rem 0;"><a href="https://cpr.heart.org/en/resuscitation-science/cpr-and-ecc-guidelines/post-cardiac-arrest-care" target="_blank" rel="noopener noreferrer" style="color:#1d4ed8;text-decoration:underline;">AHA post-cardiac arrest care guidelines</a></li>
    <li style="margin:0.35rem 0;"><a href="https://pubmed.ncbi.nlm.nih.gov/34133859/" target="_blank" rel="noopener noreferrer" style="color:#1d4ed8;text-decoration:underline;">Targeted temperature management after cardiac arrest — TTM2 context</a></li>
    <li style="margin:0.35rem 0;"><a href="https://cpr.heart.org/en/resuscitation-science/cpr-and-ecc-guidelines" target="_blank" rel="noopener noreferrer" style="color:#1d4ed8;text-decoration:underline;">2025 AHA CPR & ECC guidelines hub</a></li>
  </ul>
  <p style="font-size:0.75rem;color:#64748b;margin:0.75rem 0 0 0;">Evidence trail last reviewed: 2026-07 (portfolio quality pass). Educational content — not a substitute for clinical judgment.</p>
</section>

</body>

</html>
