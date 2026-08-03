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
$courseTitle = 'Essential Airway Management';
$courseSubtitle = 'Clinical Assessment & Management';
$courseId = (int) ($course_id ?? 0);
$authorName = 'AAliMD';
$courseYear = '2026';
$totalSlides = 28;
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
    error_log('Airway bookmark init failed: ' . $e->getMessage());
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

    <!-- Local fonts and icons -->
    <link rel="stylesheet" href="../../assets/vendor/fontawesome/css/all.min.css">
    <link rel="stylesheet" href="../../assets/css/site-fonts.css">
    <!-- Tailwind CSS -->
    <!-- Tailwind CSS --> <!-- Using local production-ready Tailwind CSS -->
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
        /* CSS Custom Properties for theming */
        :root {
            --primary: #0891b2;
            /* Cyan for Airway theme */
            --secondary: #0e7490;
            --success: #10b981;
            --warning: #f59e0b;
            --info: #06b6d4;
            --light: #fefefe;
            --dark: #0f172a;
            --accent: #ec4899;
            --course-id:
                <?php echo (int) ($course_id ?? 0); ?>
            ;
        }

        /* Dark Mode Colors */
        :is(html[data-theme="dark"], html.dark-mode, body.dark-mode, .dark-mode) {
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
            background: linear-gradient(135deg, #0f172a, #0e7490);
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

        /* Base styles */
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

        body[data-course-shell] {
            background:
                radial-gradient(circle at top left, rgba(8, 145, 178, 0.12), transparent 32%),
                radial-gradient(circle at top right, rgba(14, 116, 144, 0.12), transparent 28%),
                linear-gradient(180deg, #e0f7fa 0%, #f8fafc 22%, #f9fafb 100%);
        }

        body[data-course-shell]:is(html[data-theme="dark"], html.dark-mode, body.dark-mode, .dark-mode) {
            background:
                radial-gradient(circle at top left, rgba(8, 145, 178, 0.18), transparent 30%),
                radial-gradient(circle at top right, rgba(14, 116, 144, 0.16), transparent 26%),
                linear-gradient(180deg, #0f172a 0%, #111827 100%);
        }

        body[data-course-shell] .course-shell-drawer__title,
        body[data-course-shell] .course-shell-topbar__title {
            letter-spacing: -0.02em;
        }

        body[data-course-shell] .course-shell-chip i,
        body[data-course-shell] .course-shell-drawer__item-kind {
            color: var(--primary);
        }

        /* Slide container styles */
        .slide {
            min-height: 100vh;
            width: 100%;
            display: none;
            /* Hidden by default */
            align-items: center;
            justify-content: center;
            padding: 2rem 1rem;
            transition: opacity 0.5s ease-in-out;
        }

        .slide.active {
            display: flex;
            /* Active slide is shown */
            animation: fadeIn 0.6s ease-in-out;
        }

        /* Main content container */
        .container {
            max-width: 1200px;
            width: 100%;
            background: white;
            border-radius: 16px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
            overflow: hidden;
        }

        /* Header styles */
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

        /* Content area styles */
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

        /* Interactive icon cards */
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
            box-shadow: 0 12px 24px rgba(5, 150, 105, 0.15);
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

        /* General button styles */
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
            background: #047857;
            box-shadow: 0 4px 15px rgba(5, 150, 105, 0.3);
        }

        .btn-secondary {
            background: #64748b;
        }

        .btn-secondary:hover {
            background: #475569;
            box-shadow: 0 4px 15px rgba(100, 116, 139, 0.3);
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

        /* Highlight box for key info */
        .highlight-box {
            background: #ecfdf5;
            border-left: 5px solid var(--primary);
            padding: 1.5rem;
            margin: 1.5rem 0;
            border-radius: 8px;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.05);
        }

        /* Quiz styles */
        .quiz-option {
            background: var(--light);
            padding: 1rem;
            margin: 0.75rem 0;
            border-radius: 8px;
            cursor: pointer;
            transition: all 0.3s ease;
            border: 2px solid #e2e8f0;
            /* Default border */
            display: flex;
            align-items: center;
        }

        .quiz-option:hover {
            border-color: var(--primary);
        }

        .quiz-option.selected.correct {
            background-color: #dcfce7;
            /* Green-100 */
            border-color: var(--success);
            color: #15803d;
            /* Green-700 */
            font-weight: 600;
        }

        .quiz-option.selected.incorrect {
            background-color: #fee2e2;
            /* Red-100 */
            border-color: var(--secondary);
            color: #b91c1c;
            /* Red-700 */
        }

        .quiz-option.disabled {
            cursor: not-allowed;
            opacity: 0.7;
        }

        .quiz-explanation {
            display: none;
            margin-top: 1.5rem;
            padding: 1.25rem;
            background: #f0f9ff;
            /* Blue-50 */
            border-left: 5px solid var(--secondary);
            border-radius: 8px;
            animation: fadeIn 0.5s ease;
        }

        .quiz-explanation h4 {
            font-weight: 700;
            color: var(--secondary);
            margin-bottom: 0.5rem;
            font-size: 1.1rem;
        }

        /* Animations */
        @keyframes fadeIn {
            from {
                opacity: 0;
            }

            to {
                opacity: 1;
            }
        }

        .pulse {
            animation: pulse 2s infinite cubic-bezier(0.4, 0, 0.6, 1);
        }

        @keyframes pulse {

            0%,
            100% {
                opacity: 1;
            }

            50% {
                opacity: 0.5;
            }
        }

        /* Author Credit Box */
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
            box-shadow: 0 4px 12px rgba(var(--primary-rgb, 59, 130, 246), 0.4);
        }

        /* Responsive adjustments */
        @media (max-width: 768px) {
            .icon-container {
                grid-template-columns: 1fr;
            }

            .flex.justify-between {
                flex-direction: column;
                gap: 1rem;
            }

            .btn,
            .btn-secondary {
                width: 100%;
                justify-content: center;
            }
        }

        /* Copy Protection */
        body {
            -webkit-user-select: none;
            /* Safari */
            -moz-user-select: none;
            /* Firefox */
            -ms-user-select: none;
            /* IE10+/Edge */
            user-select: none;
            /* Standard */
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
            box-shadow: 0 4px 12px rgba(var(--primary-rgb, 59, 130, 246), 0.4);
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
                <h1><i class="fas fa-lungs pulse"></i> <?php echo htmlspecialchars($courseTitle, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8'); ?></h1>
                <p><?php echo htmlspecialchars($courseSubtitle, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8'); ?> | <?php echo $courseYear; ?> Edition</p>
                <p>A Core Concepts Guide for Emergency Medicine | 2026 Update</p>
            </div>
            <div class="content">
                <h2 class="section-title">The Critical Skill</h2>
                <p class="text-lg text-gray-600 mb-6">Securing a definitive airway is one of the most critical,
                    high-stakes procedures in emergency medicine. A structured, well-prepared approach is the key to
                    success and patient safety.</p>
                <div class="icon-container">
                    <div class="icon-card">
                        <i class="fas fa-brain text-blue-500"></i>
                        <h3 class="font-bold text-xl mb-2">Hypoxic Brain Injury</h3>
                        <p>Failure to oxygenate can lead to irreversible neurologic damage within minutes.</p>
                    </div>
                    <div class="icon-card">
                        <i class="fas fa-stopwatch text-red-500"></i>
                        <h3 class="font-bold text-xl mb-2">Seconds Matter</h3>
                        <p>The apneic period during RSI is a race against desaturation. Preparation is everything.</p>
                    </div>
                </div>
                <div class="text-center mt-8">
                    <button class="btn" data-on-click="nextSlide()">Begin The Approach <i
                            class="fas fa-arrow-right"></i></button>
                </div>
            </div>
        </div>
    </div>

    <!-- Slide 2: Airway Assessment -->
    <div class="slide" id="slide2">
        <div class="container">
            <div class="header">
                <h1>Step 1: Airway Assessment</h1>
                <p>Predicting Difficulty Before You Start</p>
            </div>
            <div class="content">
                <h2 class="section-title">Will this be a difficult airway?</h2>
                <div class="text-center mb-6 text-gray-600 italic bg-gray-100 p-3 rounded-lg">
                    <i class="fas fa-hand-pointer mr-2"></i>Click on each mnemonic for a detailed breakdown.
                </div>
                <div class="icon-container">
                    <div class="icon-card" data-on-click="showDetails('lemon')" role="button" tabindex="0"
                        aria-label="View details">
                        <i class="fas fa-lemon text-yellow-500"></i>
                        <h3 class="font-bold text-xl">LEMON</h3>
                        <p>Difficult Laryngoscopy</p>
                    </div>
                    <div class="icon-card" data-on-click="showDetails('moans')" role="button" tabindex="0"
                        aria-label="View details">
                        <i class="fas fa-head-side-cough text-red-500"></i>
                        <h3 class="font-bold text-xl">MOANS</h3>
                        <p>Difficult BVM Ventilation</p>
                    </div>
                    <div class="icon-card" data-on-click="showDetails('rods')" role="button" tabindex="0"
                        aria-label="View details">
                        <i class="fas fa-tools text-gray-500"></i>
                        <h3 class="font-bold text-xl">RODS</h3>
                        <p>Difficult Extraglottic Device</p>
                    </div>
                    <div class="icon-card" data-on-click="showDetails('short')" role="button" tabindex="0"
                        aria-label="View details">
                        <i class="fas fa-ruler-vertical text-blue-500"></i>
                        <h3 class="font-bold text-xl">SHORT</h3>
                        <p>Difficult Cricothyrotomy</p>
                    </div>
                </div>
                <div id="details" class="mt-6 transition-all duration-500"></div>
                <div class="flex justify-between mt-8">
                    <button class="btn btn-secondary" data-on-click="prevSlide()"><i class="fas fa-arrow-left"></i>
                        Previous</button>
                    <button class="btn" data-on-click="nextSlide()">Next Step <i class="fas fa-arrow-right"></i></button>
                </div>
            </div>
        </div>
    </div>

    <!-- Slide 3: Preparation -->
    <div class="slide" id="slide3">
        <div class="container">
            <div class="header">
                <h1>Step 2: Preparation</h1>
                <p>The SOAP ME Mnemonic</p>
            </div>
            <div class="content">
                <h2 class="section-title">Failing to Prepare is Preparing to Fail</h2>
                <div class="grid grid-cols-2 lg:grid-cols-3 gap-4">
                    <div class="bg-blue-50 p-4 rounded-lg flex items-start"><i
                            class="fas fa-suction text-2xl text-blue-600 mr-4"></i>
                        <div>
                            <h3 class="font-bold text-blue-800">S - Suction</h3>
                            <p>Have a working suction (e.g., Yankauer) ready and within reach. Test it.</p>
                        </div>
                    </div>
                    <div class="bg-green-50 p-4 rounded-lg flex items-start"><i
                            class="fas fa-lungs text-2xl text-green-600 mr-4"></i>
                        <div>
                            <h3 class="font-bold text-green-800">O - Oxygen</h3>
                            <p>Ensure high-flow oxygen source is available for preoxygenation and rescue.</p>
                        </div>
                    </div>
                    <div class="bg-yellow-50 p-4 rounded-lg flex items-start"><i
                            class="fas fa-tools text-2xl text-yellow-600 mr-4"></i>
                        <div>
                            <h3 class="font-bold text-yellow-800">A - Airway Equipment</h3>
                            <p>Blades, handles, ETTs (multiple sizes), stylet, backup airway (LMA), surgical airway kit.
                            </p>
                        </div>
                    </div>
                    <div class="bg-purple-50 p-4 rounded-lg flex items-start"><i
                            class="fas fa-syringe text-2xl text-purple-600 mr-4"></i>
                        <div>
                            <h3 class="font-bold text-purple-800">P - Pharmacology</h3>
                            <p>Induction agent, paralytic, and post-intubation sedation/analgesia drawn up and labeled.
                            </p>
                        </div>
                    </div>
                    <div class="bg-red-50 p-4 rounded-lg flex items-start"><i
                            class="fas fa-vitals text-2xl text-red-600 mr-4"></i>
                        <div>
                            <h3 class="font-bold text-red-800">M - Monitoring</h3>
                            <p>Continuous cardiac monitor, pulse oximetry, BP cuff cycling, and waveform capnography
                                (ETCO₂).</p>
                        </div>
                    </div>
                    <div class="bg-gray-100 p-4 rounded-lg flex items-start"><i
                            class="fas fa-bed text-2xl text-gray-600 mr-4"></i>
                        <div>
                            <h3 class="font-bold text-gray-800">E - Environment</h3>
                            <p>Patient positioned optimally, bed at correct height, team roles assigned.</p>
                        </div>
                    </div>
                </div>
                <div class="highlight-box mt-6">
                    <h3 class="font-bold text-lg"><i class="fas fa-users"></i> The Airway Checklist</h3>
                    <p>Using a pre-procedural checklist is a high-reliability practice that has been shown to reduce
                        complications. Verbally confirm each step with your team before proceeding.</p>
                </div>
                <div class="flex justify-between mt-8"><button class="btn btn-secondary" data-on-click="prevSlide()"><i
                            class="fas fa-arrow-left"></i> Previous</button><button class="btn"
                        data-on-click="nextSlide()">Next Step <i class="fas fa-arrow-right"></i></button></div>
            </div>
        </div>
    </div>

    <!-- Slide 4: Preoxygenation & Positioning -->
    <div class="slide" id="slide4">
        <div class="container">
            <div class="header">
                <h1>Step 3: Preoxygenation & Positioning</h1>
                <p>Buying Time and Optimizing the View</p>
            </div>
            <div class="content">
                <div class="grid grid-cols-2 gap-8">
                    <div>
                        <h2 class="section-title"><i class="fas fa-lungs-virus mr-2"></i>Preoxygenation</h2>
                        <p class="mb-4">The goal is to "wash out" nitrogen from the lungs and replace it with oxygen,
                            creating a vital O₂ reservoir. This extends the safe apnea time.</p>
                        <ul class="list-disc pl-5 space-y-3">
                            <li class="flex items-start"><i
                                    class="fas fa-stopwatch text-green-600 mr-3 mt-1"></i><span><strong>Method:</strong>
                                    3-5 minutes of tidal volume breathing with a non-rebreather mask at flush rate (>15
                                    L/min) OR 8 vital capacity breaths.</span></li>
                            <li class="flex items-start"><i
                                    class="fas fa-bullseye text-green-600 mr-3 mt-1"></i><span><strong>Target:</strong>
                                    End-tidal O₂ (EtO₂) > 90% if available. SpO₂ of 100% is a surrogate but less
                                    reliable.</span></li>
                            <li class="flex items-start"><i
                                    class="fas fa-stream text-green-600 mr-3 mt-1"></i><span><strong>Apneic
                                        Oxygenation:</strong> During the procedure, nasal cannula oxygen can be used as
                                    an adjunct. For hypoxemic patients, optimized preoxygenation with NIV/CPAP is better
                                    supported than apneic oxygenation alone.</span></li>
                        </ul>
                    </div>
                    <div>
                        <h2 class="section-title"><i class="fas fa-bed mr-2"></i>Positioning</h2>
                        <p class="mb-4">Proper positioning aligns the oral, pharyngeal, and laryngeal axes, creating the
                            most direct path to the vocal cords.</p>
                        <ul class="list-disc pl-5 space-y-3">
                            <li class="flex items-start"><i
                                    class="fas fa-ruler-horizontal text-green-600 mr-3 mt-1"></i><span><strong>Goal:</strong>
                                    Achieve the "ear-to-sternal-notch" position. The external auditory meatus should be
                                    level with the sternal notch.</span></li>
                            <li class="flex items-start"><i
                                    class="fas fa-layer-group text-green-600 mr-3 mt-1"></i><span><strong>Technique:</strong>
                                    Use blankets or pillows under the shoulders and head. In obese patients, this often
                                    requires significant "ramping".</span></li>
                            <li class="flex items-start"><i
                                    class="fas fa-star text-green-600 mr-3 mt-1"></i><span><strong>Benefit:</strong>
                                    This is arguably the single most important maneuver to make intubation
                                    easier.</span></li>
                        </ul>
                    </div>
                </div>
                <div class="flex justify-between mt-8"><button class="btn btn-secondary" data-on-click="prevSlide()"><i
                            class="fas fa-arrow-left"></i> Previous</button><button class="btn"
                        data-on-click="nextSlide()">Next Step <i class="fas fa-arrow-right"></i></button></div>
            </div>
        </div>
    </div>

    <!-- Slide 5: Rapid Sequence Intubation (RSI) -->
    <div class="slide" id="slide5">
        <div class="container">
            <div class="header">
                <h1>Step 4: RSI Pharmacology</h1>
                <p>Choosing the Right Tools for the Job</p>
            </div>
            <div class="content">
                <h2 class="section-title">Click Each Drug to See Key Info</h2>
                <div class="grid grid-cols-2 gap-6">
                    <div>
                        <h3 class="text-xl font-bold mb-3 text-center text-indigo-700">Induction Agents (Sedatives)</h3>
                        <div class="space-y-4">
                            <div class="icon-card" data-on-click="showDrugDetails('etomidate')" role="button" tabindex="0"
                                aria-label="View drug details"><i class="fas fa-pills text-indigo-500"></i>
                                <h3 class="font-semibold">Etomidate</h3>
                            </div>
                            <div class="icon-card" data-on-click="showDrugDetails('ketamine')" role="button" tabindex="0"
                                aria-label="View drug details"><i class="fas fa-pills text-indigo-500"></i>
                                <h3 class="font-semibold">Ketamine</h3>
                            </div>
                            <div class="icon-card" data-on-click="showDrugDetails('propofol')" role="button" tabindex="0"
                                aria-label="View drug details"><i class="fas fa-pills text-indigo-500"></i>
                                <h3 class="font-semibold">Propofol</h3>
                            </div>
                        </div>
                    </div>
                    <div>
                        <h3 class="text-xl font-bold mb-3 text-center text-red-700">Paralytic Agents</h3>
                        <div class="space-y-4">
                            <div class="icon-card" data-on-click="showDrugDetails('succinylcholine')" role="button"
                                tabindex="0" aria-label="View drug details"><i class="fas fa-syringe text-red-500"></i>
                                <h3 class="font-semibold">Succinylcholine</h3>
                            </div>
                            <div class="icon-card" data-on-click="showDrugDetails('rocuronium')" role="button" tabindex="0"
                                aria-label="View drug details"><i class="fas fa-syringe text-red-500"></i>
                                <h3 class="font-semibold">Rocuronium</h3>
                            </div>
                        </div>
                    </div>
                </div>
                <div id="drug-details" class="mt-6 transition-all duration-500"></div>
                <div class="card mt-6">
                    <h3 class="font-bold text-lg mb-1"><i class="fas fa-syringe text-indigo-600"></i> Quick Self-Check:
                        Induction & Paralysis Doses</h3>
                    <p class="text-sm text-gray-600 mb-3">Recall each dose before revealing. Click a card to check
                        yourself.</p>
                    <div class="grid grid-cols-2 lg:grid-cols-3 gap-3" id="dose-selfcheck">
                        <div class="icon-card" data-on-click="revealDose('etomidate')" role="button" tabindex="0"
                            aria-label="Reveal etomidate dose">
                            <h3 class="font-semibold">Etomidate</h3>
                            <p class="text-sm" id="dose-reveal-etomidate" hidden>0.3 mg/kg IV · onset 30-45 s</p>
                        </div>
                        <div class="icon-card" data-on-click="revealDose('ketamine')" role="button" tabindex="0"
                            aria-label="Reveal ketamine dose">
                            <h3 class="font-semibold">Ketamine</h3>
                            <p class="text-sm" id="dose-reveal-ketamine" hidden>1-2 mg/kg IV · onset 45-60 s</p>
                        </div>
                        <div class="icon-card" data-on-click="revealDose('propofol')" role="button" tabindex="0"
                            aria-label="Reveal propofol dose">
                            <h3 class="font-semibold">Propofol</h3>
                            <p class="text-sm" id="dose-reveal-propofol" hidden>1-1.5 mg/kg IV · onset 15-30 s</p>
                        </div>
                        <div class="icon-card" data-on-click="revealDose('succinylcholine')" role="button" tabindex="0"
                            aria-label="Reveal succinylcholine dose">
                            <h3 class="font-semibold">Succinylcholine</h3>
                            <p class="text-sm" id="dose-reveal-succinylcholine" hidden>1.5-2 mg/kg IV · onset 45-60 s
                            </p>
                        </div>
                        <div class="icon-card" data-on-click="revealDose('rocuronium')" role="button" tabindex="0"
                            aria-label="Reveal rocuronium dose">
                            <h3 class="font-semibold">Rocuronium</h3>
                            <p class="text-sm" id="dose-reveal-rocuronium" hidden>1.2 mg/kg IV · onset 60-75 s</p>
                        </div>
                    </div>
                </div>
                <div class="flex justify-between mt-8"><button class="btn btn-secondary" data-on-click="prevSlide()"><i
                            class="fas fa-arrow-left"></i> Previous</button><button class="btn"
                        data-on-click="nextSlide()">Next Step <i class="fas fa-arrow-right"></i></button></div>
            </div>
        </div>
    </div>

    <!-- Slide 6: The 7 Ps of RSI -->
    <div class="slide" id="slide6">
        <div class="container">
            <div class="header">
                <h1>Step 5: The RSI Procedure</h1>
                <p>A Step-by-Step Guide</p>
            </div>
            <div class="content">
                <h2 class="section-title">The 7 Ps of a Safe and Controlled Intubation</h2>
                <div class="icon-container">
                    <div class="icon-card" data-on-click="showRsiDetails('preparation')" role="button" tabindex="0"
                        aria-label="View details"><i class="fas fa-clipboard-check text-gray-500"></i>
                        <h3>Preparation</h3>
                        <p>(0 min)</p>
                    </div>
                    <div class="icon-card" data-on-click="showRsiDetails('preoxygenation')" role="button" tabindex="0"
                        aria-label="View details"><i class="fas fa-lungs-virus text-green-500"></i>
                        <h3>Preoxygenation</h3>
                        <p>(-5 min)</p>
                    </div>
                    <div class="icon-card" data-on-click="showRsiDetails('pretreatment')" role="button" tabindex="0"
                        aria-label="View details"><i class="fas fa-shield-alt text-yellow-500"></i>
                        <h3>Pre-treatment</h3>
                        <p>(-3 min)</p>
                    </div>
                    <div class="icon-card" data-on-click="showRsiDetails('paralysis')" role="button" tabindex="0"
                        aria-label="View details"><i class="fas fa-syringe text-purple-500"></i>
                        <h3>Paralysis w/ Induction</h3>
                        <p>(0 sec)</p>
                    </div>
                    <div class="icon-card" data-on-click="showRsiDetails('placement')" role="button" tabindex="0"
                        aria-label="View details"><i class="fas fa-crosshairs text-blue-500"></i>
                        <h3>Placement & Proof</h3>
                        <p>(+45 sec)</p>
                    </div>
                    <div class="icon-card" data-on-click="showRsiDetails('post-intubation')" role="button" tabindex="0"
                        aria-label="View details"><i class="fas fa-cog text-indigo-500"></i>
                        <h3>Post-intubation</h3>
                        <p>(+60 sec)</p>
                    </div>
                </div>
                <div id="details-rsi" class="mt-6 transition-all duration-500"></div>
                <div class="card mt-6">
                    <h3 class="font-bold text-lg mb-1"><i class="fas fa-sort-amount-up-alt text-indigo-600"></i>
                        Practice Drill: Sequence the RSI Steps</h3>
                    <p class="text-sm text-gray-600 mb-3">Click each step <strong>in the correct clinical order</strong>
                        to build the RSI sequence, then check your answer.</p>
                    <div id="rsi-order-sequence"
                        class="min-h-14 p-3 rounded-lg bg-gray-50 border-2 border-dashed border-gray-300 mb-3"
                        aria-live="polite">
                        <span class="text-gray-400 text-sm">Your sequence appears here — click a step below to add it in
                            order.</span>
                    </div>
                    <div id="rsi-order-pool" class="flex flex-wrap gap-2"></div>
                    <div class="flex gap-3 mt-4">
                        <button type="button" class="btn btn-secondary" data-on-click="rsiOrderReset()">Reset <i
                                class="fas fa-undo"></i></button>
                        <button type="button" class="btn" data-on-click="rsiOrderCheck()">Check Sequence <i
                                class="fas fa-check"></i></button>
                    </div>
                    <div id="rsi-order-feedback" class="mt-3" aria-live="polite"></div>
                </div>
                <div class="highlight-box mt-6">
                    <h3 class="font-bold text-lg"><i class="fas fa-exclamation-triangle"></i> Critical Point: Waveform
                        Capnography</h3>
                    <p>A persistent waveform on the ETCO₂ monitor is the <strong>gold standard</strong> for confirming
                        tracheal tube placement. Colorimetric devices are helpful but can be misleading in cardiac
                        arrest. Auscultation and chest rise are secondary confirmation methods.</p>
                </div>
                <div class="flex justify-between mt-8"><button class="btn btn-secondary" data-on-click="prevSlide()"><i
                            class="fas fa-arrow-left"></i> Previous</button><button class="btn"
                        data-on-click="nextSlide()">Next Step <i class="fas fa-arrow-right"></i></button></div>
            </div>
        </div>
    </div>

    <!-- Slide 7: The Difficult Airway -->
    <div class="slide" id="slide7">
        <div class="container">
            <div class="header">
                <h1>Step 6: The Difficult & Failed Airway</h1>
                <p>Plan B, C, and D</p>
            </div>
            <div class="content">
                <h2 class="section-title">What to do when Plan A fails.</h2>
                <p class="mb-4">The key is to move to the next step deliberately, without repeated, fruitless attempts
                    at the same failed plan. The primary goal shifts from intubation to <strong>oxygenation</strong>.
                </p>
                <div class="space-y-4">
                    <div class="p-4 bg-yellow-50 border-l-4 border-yellow-500 rounded-lg flex items-start">
                        <i class="fas fa-mask text-3xl text-yellow-600 mr-4"></i>
                        <div>
                            <h3 class="font-bold text-xl text-yellow-800">Plan B: The Supraglottic Airway (SGA)</h3>
                            <p>If the first intubation attempt fails, immediately attempt to oxygenate with a BVM. If
                                that is difficult or failing, place an LMA or other extraglottic device. This is a
                                highly effective rescue oxygenation strategy.</p>
                        </div>
                    </div>
                    <div class="p-4 bg-red-50 border-l-4 border-red-500 rounded-lg flex items-start">
                        <i class="fas fa-exclamation-triangle text-3xl text-red-600 mr-4"></i>
                        <div>
                            <h3 class="font-bold text-xl text-red-800">Plan C: The CICO Emergency</h3>
                            <p>If you <strong>C</strong>an't <strong>I</strong>ntubate and <strong>C</strong>an't
                                <strong>O</strong>xygenate (CICO), you must declare this to the team and proceed
                                immediately to a surgical airway.
                            </p>
                        </div>
                    </div>
                    <div class="p-4 bg-gray-800 text-white border-l-4 border-gray-500 rounded-lg flex items-start">
                        <i class="fas fa-scalpel-path text-3xl text-gray-400 mr-4"></i>
                        <div>
                            <h3 class="font-bold text-xl">Plan D: Front of Neck Access (FONA)</h3>
                            <p>Perform a surgical cricothyrotomy. This is the final, life-saving step in the failed
                                airway algorithm. Use a scalpel-bougie-tube technique. Hesitation is fatal.</p>
                        </div>
                    </div>
                </div>
                <div class="card mt-6">
                    <h3 class="font-bold text-lg mb-1"><i class="fas fa-user-doctor text-red-600"></i> Practice Drill:
                        Failed Airway Decision</h3>
                    <p class="text-sm text-gray-600 mb-3"><strong>Scenario:</strong> The first intubation attempt
                        failed and the laryngoscopic view was poor. SpO₂ is 88% and falling while BVM ventilation is
                        difficult. An i-gel and a cricothyrotomy kit are both ready in the room. What is the next
                        move?</p>
                    <div class="space-y-2">
                        <div class="quiz-option" data-on-click="failedAirwayAnswer(0)" role="button" tabindex="0">
                            <span class="option-letter">A</span><span class="option-text">Attempt direct laryngoscopy
                                again immediately with a smaller blade</span>
                        </div>
                        <div class="quiz-option" data-on-click="failedAirwayAnswer(1)" role="button" tabindex="0">
                            <span class="option-letter">B</span><span class="option-text">Place a supraglottic airway
                                (i-gel) and oxygenate</span>
                        </div>
                        <div class="quiz-option" data-on-click="failedAirwayAnswer(2)" role="button" tabindex="0">
                            <span class="option-letter">C</span><span class="option-text">Go straight to surgical
                                cricothyrotomy</span>
                        </div>
                        <div class="quiz-option" data-on-click="failedAirwayAnswer(3)" role="button" tabindex="0">
                            <span class="option-letter">D</span><span class="option-text">Wake the patient and abort the
                                intubation</span>
                        </div>
                    </div>
                    <div id="failed-airway-feedback" class="mt-3" aria-live="polite"></div>
                </div>
                <div class="highlight-box mt-4">
                    <h3 class="font-bold text-lg"><i class="fas fa-video"></i> Video Laryngoscopy (VL) Pearl</h3>
                    <p>For many practitioners, VL is now the primary approach for the first attempt at intubation.
                        Studies show it increases first-pass success rates compared to direct laryngoscopy, especially
                        in patients with predicted difficult airway features.</p>
                </div>
                <div class="flex justify-between mt-8"><button class="btn btn-secondary" data-on-click="prevSlide()"><i
                            class="fas fa-arrow-left"></i> Previous</button><button class="btn"
                        data-on-click="nextSlide()">Next Step <i class="fas fa-arrow-right"></i></button></div>
            </div>
        </div>
    </div>

    <!-- Slide 8: Post-Intubation Management -->
    <div class="slide" id="slide8">
        <div class="container">
            <div class="header">
                <h1>Step 7: Post-Intubation Management</h1>
                <p>The Job Isn't Over Yet</p>
            </div>
            <div class="content">
                <h2 class="section-title">The "DOPES" Mnemonic for Crashing Vent Patients</h2>
                <div class="grid grid-cols-2 lg:grid-cols-3 gap-4">
                    <div class="bg-red-50 p-4 rounded-lg flex items-start"><i
                            class="fas fa-route text-2xl text-red-600 mr-4"></i>
                        <div>
                            <h3 class="font-bold text-red-800">D - Dislodgement</h3>
                            <p>Is the tube still in the trachea? Re-verify with ETCO₂ and laryngoscopy.</p>
                        </div>
                    </div>
                    <div class="bg-yellow-50 p-4 rounded-lg flex items-start"><i
                            class="fas fa-ban text-2xl text-yellow-600 mr-4"></i>
                        <div>
                            <h3 class="font-bold text-yellow-800">O - Obstruction</h3>
                            <p>Is the tube blocked? Pass a suction catheter. Patient may be biting the tube or it may be
                                kinked.</p>
                        </div>
                    </div>
                    <div class="bg-blue-50 p-4 rounded-lg flex items-start"><i
                            class="fas fa-wind text-2xl text-blue-600 mr-4"></i>
                        <div>
                            <h3 class="font-bold text-blue-800">P - Pneumothorax</h3>
                            <p>Especially after a difficult intubation. Use POCUS to look for lung slide. Needle or
                                finger decompress if needed.</p>
                        </div>
                    </div>
                    <div class="bg-green-50 p-4 rounded-lg flex items-start"><i
                            class="fas fa-power-off text-2xl text-green-600 mr-4"></i>
                        <div>
                            <h3 class="font-bold text-green-800">E - Equipment Failure</h3>
                            <p>Is the ventilator disconnected? Is it working? Is the oxygen supply out?</p>
                        </div>
                    </div>
                    <div class="bg-purple-50 p-4 rounded-lg flex items-start"><i
                            class="fas fa-layer-group text-2xl text-purple-600 mr-4"></i>
                        <div>
                            <h3 class="font-bold text-purple-800">S - Stacked Breaths</h3>
                            <p>In asthmatics/COPD, they may not have time to fully exhale (auto-PEEP). Disconnect from
                                vent and allow full exhalation.</p>
                        </div>
                    </div>
                </div>
                <div class="highlight-box mt-6">
                    <h3 class="font-bold text-lg"><i class="fas fa-pills"></i> Analgesia and Sedation First!</h3>
                    <p>Do not forget to start continuous infusions of pain control (e.g., Fentanyl) and sedation (e.g.,
                        Propofol) immediately. An awake, paralyzed patient is a nightmare scenario. Always treat pain
                        first.</p>
                </div>
                <div class="flex justify-between mt-8"><button class="btn btn-secondary" data-on-click="prevSlide()"><i
                            class="fas fa-arrow-left"></i> Previous</button><button class="btn"
                        data-on-click="nextSlide()">Next <i class="fas fa-arrow-right"></i></button></div>
            </div>
        </div>
    </div>

    <!-- Slide 9: Summary -->
    <div class="slide" id="slide9">
        <div class="container">
            <div class="header">
                <h1>Summary</h1>
                <p>Key Takeaways</p>
            </div>
            <div class="content">
                <h2 class="section-title">Airway Management Checklist</h2>
                <div class="grid grid-cols-2 gap-6">
                    <div class="bg-green-50 p-6 rounded-lg">
                        <h3 class="font-bold text-xl mb-3 text-green-800"><i class="fas fa-check-circle mr-2"></i> Core
                            Principles</h3>
                        <ul class="space-y-3">
                            <li class="flex items-start"><i
                                    class="fas fa-search text-green-600 mr-3 mt-1"></i><span><strong>Assess
                                        First:</strong> Always predict difficulty (LEMON, MOANS).</span></li>
                            <li class="flex items-start"><i
                                    class="fas fa-clipboard-list text-green-600 mr-3 mt-1"></i><span><strong>Prepare
                                        Meticulously:</strong> Use a checklist (SOAP ME).</span></li>
                            <li class="flex items-start"><i
                                    class="fas fa-bed text-green-600 mr-3 mt-1"></i><span><strong>Position for
                                        Success:</strong> Ear-to-sternal-notch is paramount.</span></li>
                            <li class="flex items-start"><i
                                    class="fas fa-lungs text-green-600 mr-3 mt-1"></i><span><strong>Oxygenate,
                                        Oxygenate, Oxygenate:</strong> Preoxygenate well and consider apneic oxygenation
                                        as an adjunct.</span>
                            </li>
                        </ul>
                    </div>
                    <div class="bg-blue-50 p-6 rounded-lg">
                        <h3 class="font-bold text-xl mb-3 text-blue-800"><i class="fas fa-bolt mr-2"></i> Critical
                            Actions</h3>
                        <ul class="space-y-3">
                            <li class="flex items-start"><i
                                    class="fas fa-wave-square text-blue-600 mr-3 mt-1"></i><span><strong>Confirm with
                                        ETCO₂:</strong> Waveform capnography is mandatory.</span></li>
                            <li class="flex items-start"><i
                                    class="fas fa-sitemap text-blue-600 mr-3 mt-1"></i><span><strong>Have a Failed
                                        Airway Plan:</strong> Know your next step (BVM -> SGA -> FONA).</span></li>
                            <li class="flex items-start"><i
                                    class="fas fa-cog text-blue-600 mr-3 mt-1"></i><span><strong>Manage
                                        Post-Intubation:</strong> Don't forget sedation and lung-protective
                                    ventilation.</span></li>
                            <li class="flex items-start"><i
                                    class="fas fa-phone-alt text-blue-600 mr-3 mt-1"></i><span><strong>Call for Help
                                        Early:</strong> If you anticipate difficulty, get another expert.</span></li>
                        </ul>
                    </div>
                </div>
                <div class="flex justify-between mt-8"><button class="btn btn-secondary" data-on-click="prevSlide()"><i
                            class="fas fa-arrow-left"></i> Previous</button><button class="btn"
                        data-on-click="nextSlide()">Next <i class="fas fa-arrow-right"></i></button></div>
            </div>
        </div>
    </div>

    <!-- Slide 10: Failed Airway Algorithm -->
    <div class="slide" id="slide10">
        <div class="container">
            <div class="header">
                <h1>Failed Airway Algorithm</h1>
                <p>Oxygenation First, eFONA Without Delay</p>
            </div>
            <div class="content">
                <h2 class="section-title">The Vortex Approach</h2>
                <div class="grid grid-cols-2 gap-6">
                    <div class="bg-red-50 p-6 rounded-lg border-l-4 border-red-500">
                        <h3 class="font-bold text-xl mb-3 text-red-800"><i
                                class="fas fa-exclamation-triangle mr-2"></i>CICO Declaration</h3>
                        <ul class="space-y-2 text-red-700">
                            <li><strong>Recognition:</strong> No sustainable oxygenation despite best efforts with face mask, supraglottic airway, and intubation</li>
                            <li><strong>Time Critical:</strong> Declare early when saturation is falling and rescue attempts are failing</li>
                            <li><strong>Immediate Action:</strong> Call for help, suction, optimize position, and move to the next oxygenation technique</li>
                            <li><strong>End Point:</strong> If none of the upper-airway lifelines oxygenate, move to emergency front-of-neck access</li>
                        </ul>
                    </div>
                    <div class="bg-blue-50 p-6 rounded-lg">
                        <h3 class="font-bold text-xl mb-3 text-blue-800"><i class="fas fa-route mr-2"></i>Three
                            Lifelines Before eFONA</h3>
                        <ul class="space-y-2 text-blue-700">
                            <li><strong>Face mask:</strong> Two-person seal, jaw thrust, adjuncts, PEEP, and aggressive suction</li>
                            <li><strong>Supraglottic airway:</strong> Often the fastest rescue oxygenation option when BVM is inadequate</li>
                            <li><strong>Tracheal tube:</strong> One optimized attempt only if a meaningful change improves the chance of success</li>
                            <li><strong>If all fail:</strong> Declare CICO and proceed to scalpel-bougie front-of-neck access</li>
                        </ul>
                    </div>
                </div>
                <div class="highlight-box mt-6 bg-red-50 border-red-500">
                    <h3 class="font-bold text-lg text-red-800"><i class="fas fa-clock"></i> Time is Critical</h3>
                    <p class="text-red-700">Do not keep repeating low-yield attempts. The moment none of the three
                        upper-airway lifelines can oxygenate the patient, the job becomes emergency front-of-neck
                        access.</p>
                </div>
                <div class="flex justify-between mt-8"><button class="btn btn-secondary" data-on-click="prevSlide()"><i
                            class="fas fa-arrow-left"></i> Previous</button><button class="btn"
                        data-on-click="nextSlide()">Next <i class="fas fa-arrow-right"></i></button></div>
            </div>
        </div>
    </div>

    <!-- Slide 11: Surgical Airway -->
    <div class="slide" id="slide11">
        <div class="container">
            <div class="header">
                <h1>Surgical Airway</h1>
                <p>Emergency Cricothyrotomy</p>
            </div>
            <div class="content">
                <h2 class="section-title">Emergency Surgical Airway</h2>
                <div class="grid grid-cols-2 gap-6">
                    <div>
                        <h3 class="font-bold text-xl mb-3 text-red-800"><i class="fas fa-cut mr-2"></i>Cricothyrotomy
                            Technique</h3>
                        <ul class="list-disc pl-5 space-y-2">
                            <li><strong>Identify landmarks:</strong> Thyroid cartilage, cricoid cartilage</li>
                            <li><strong>Incision:</strong> Vertical 2-3cm midline incision</li>
                            <li><strong>Stabilize larynx:</strong> With non-dominant hand</li>
                            <li><strong>Incise membrane:</strong> Horizontal stab through cricothyroid membrane</li>
                            <li><strong>Insert tube:</strong> 6.0 cuffed ET tube or bougie first</li>
                            <li><strong>Confirm placement:</strong> Bilateral breath sounds, ETCO₂</li>
                        </ul>
                    </div>
                    <div>
                        <h3 class="font-bold text-xl mb-3 text-orange-800"><i class="fas fa-tools mr-2"></i>Equipment
                            Needed</h3>
                        <ul class="list-disc pl-5 space-y-2">
                            <li><strong>Scalpel:</strong> #10 or #15 blade</li>
                            <li><strong>Tube:</strong> 6.0 cuffed ET tube</li>
                            <li><strong>Bougie:</strong> To facilitate tube placement</li>
                            <li><strong>Hemostat:</strong> For tissue spreading</li>
                            <li><strong>Trousseau dilator:</strong> Alternative spreading tool</li>
                            <li><strong>Securement:</strong> Tube ties or sutures</li>
                        </ul>
                    </div>
                </div>
                <div class="highlight-box mt-6">
                    <h3 class="font-bold text-lg"><i class="fas fa-brain"></i> Key Points</h3>
                    <p>Surgical airway has high success rate when performed by trained providers. Practice on mannequins
                        regularly. Consider video laryngoscopy for better visualization if available.</p>
                </div>
                <div class="flex justify-between mt-8"><button class="btn btn-secondary" data-on-click="prevSlide()"><i
                            class="fas fa-arrow-left"></i> Previous</button><button class="btn"
                        data-on-click="nextSlide()">Next <i class="fas fa-arrow-right"></i></button></div>
            </div>
        </div>
    </div>

    <!-- Slide 12: Pediatric Airway -->
    <div class="slide" id="slide12">
        <div class="container">
            <div class="header">
                <h1>Pediatric Airway</h1>
                <p>Age-Specific Considerations</p>
            </div>
            <div class="content">
                <h2 class="section-title">Anatomical Differences</h2>
                <div class="grid grid-cols-2 gap-6">
                    <div class="bg-green-50 p-6 rounded-lg">
                        <h3 class="font-bold text-xl mb-3 text-green-800"><i class="fas fa-child mr-2"></i>Key
                            Anatomical Features</h3>
                        <ul class="space-y-2">
                            <li><strong>Larger tongue:</strong> Relative to oral cavity</li>
                            <li><strong>Higher larynx:</strong> C3-4 level (vs C4-5 in adults)</li>
                            <li><strong>Longer epiglottis:</strong> Omega-shaped, floppy</li>
                            <li><strong>Subglottic region is relatively narrow:</strong> Cuffed tubes are appropriate when properly sized and cuff pressure is monitored</li>
                            <li><strong>Larger occiput:</strong> Flexes neck in supine position</li>
                        </ul>
                    </div>
                    <div class="bg-blue-50 p-6 rounded-lg">
                        <h3 class="font-bold text-xl mb-3 text-blue-800"><i class="fas fa-weight mr-2"></i>Equipment
                            Selection</h3>
                        <div class="overflow-x-auto">
                            <table class="w-full border-collapse border border-gray-300 bg-white text-sm">
                                <thead class="bg-gray-50">
                                    <tr>
                                        <th class="border border-gray-300 p-2">Age/Weight</th>
                                        <th class="border border-gray-300 p-2">ET Tube</th>
                                        <th class="border border-gray-300 p-2">LMA Size</th>
                                        <th class="border border-gray-300 p-2">Blade</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr>
                                        <td class="border border-gray-300 p-2">Infant (3-5kg)</td>
                                        <td class="border border-gray-300 p-2">3.5-4.0</td>
                                        <td class="border border-gray-300 p-2">1</td>
                                        <td class="border border-gray-300 p-2">1</td>
                                    </tr>
                                    <tr>
                                        <td class="border border-gray-300 p-2">Toddler (10kg)</td>
                                        <td class="border border-gray-300 p-2">4.5-5.0</td>
                                        <td class="border border-gray-300 p-2">1.5-2</td>
                                        <td class="border border-gray-300 p-2">2</td>
                                    </tr>
                                    <tr>
                                        <td class="border border-gray-300 p-2">Child (20kg)</td>
                                        <td class="border border-gray-300 p-2">5.5-6.0</td>
                                        <td class="border border-gray-300 p-2">2-2.5</td>
                                        <td class="border border-gray-300 p-2">2</td>
                                    </tr>
                                    <tr>
                                        <td class="border border-gray-300 p-2">Adult (70kg)</td>
                                        <td class="border border-gray-300 p-2">7.5-8.0</td>
                                        <td class="border border-gray-300 p-2">4-5</td>
                                        <td class="border border-gray-300 p-2">3-4</td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
                <div class="highlight-box mt-6 bg-yellow-50 border-yellow-500">
                    <h3 class="font-bold text-lg text-yellow-800"><i class="fas fa-exclamation-triangle"></i> Pediatric
                        Emergency</h3>
                    <p class="text-yellow-700">In pediatric arrests, prioritize oxygenation and ventilation first.
                        Cuffed ET tubes are commonly appropriate when correctly sized and cuff pressure is monitored.
                        Avoid hyperventilation and target age-appropriate ventilation.</p>
                </div>
                <div class="flex justify-between mt-8"><button class="btn btn-secondary" data-on-click="prevSlide()"><i
                            class="fas fa-arrow-left"></i> Previous</button><button class="btn"
                        data-on-click="nextSlide()">Next <i class="fas fa-arrow-right"></i></button></div>
            </div>
        </div>
    </div>

    <!-- Slide 13: RSI Pharmacology -->
    <div class="slide" id="slide13">
        <div class="container">
            <div class="header">
                <h1>RSI Pharmacology</h1>
                <p>Medications for Rapid Sequence Intubation</p>
            </div>
            <div class="content">
                <h2 class="section-title">Induction Agents</h2>
                <div class="grid grid-cols-2 gap-6">
                    <div>
                        <h3 class="font-bold text-xl mb-3 text-blue-800"><i class="fas fa-syringe mr-2"></i>Common
                            Induction Agents</h3>
                        <div class="space-y-4">
                            <div class="bg-gray-50 p-4 rounded">
                                <h4 class="font-bold text-blue-700">Etomidate (0.3 mg/kg)</h4>
                                <p class="text-sm">Hemodynamically stable, minimal histamine release. Adrenal
                                    suppression with prolonged use.</p>
                            </div>
                            <div class="bg-gray-50 p-4 rounded">
                                <h4 class="font-bold text-blue-700">Ketamine (1-2 mg/kg)</h4>
                                <p class="text-sm">Increases BP and HR, bronchodilator. Often useful in bronchospasm or
                                    peri-intubation hypotension when chosen for the right physiology.</p>
                            </div>
                            <div class="bg-gray-50 p-4 rounded">
                                <h4 class="font-bold text-blue-700">Propofol (1-2.5 mg/kg)</h4>
                                <p class="text-sm">Rapid onset, short duration. Hypotension in hypovolemic patients.</p>
                            </div>
                        </div>
                    </div>
                    <div>
                        <h3 class="font-bold text-xl mb-3 text-green-800"><i class="fas fa-pills mr-2"></i>Neuromuscular
                            Blockers</h3>
                        <div class="space-y-4">
                            <div class="bg-gray-50 p-4 rounded">
                                <h4 class="font-bold text-green-700">Succinylcholine (1.5 mg/kg)</h4>
                                <p class="text-sm">Rapid onset (45s), short duration (5-10 min). Contraindicated in
                                    hyperkalemia, burns.</p>
                            </div>
                            <div class="bg-gray-50 p-4 rounded">
                                <h4 class="font-bold text-green-700">Rocuronium (1.2 mg/kg)</h4>
                                <p class="text-sm">Near-succinylcholine onset at RSI dose, but much longer duration.
                                    Have analgesia, sedation, and a ventilator plan ready before or immediately after
                                    tube placement.</p>
                            </div>
                            <div class="bg-gray-50 p-4 rounded">
                                <h4 class="font-bold text-green-700">Vecuronium (0.1 mg/kg)</h4>
                                <p class="text-sm">Less favored for ED RSI because onset is slower than high-dose
                                    rocuronium. More relevant as a maintenance paralytic than a first-pass RSI choice.</p>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="highlight-box mt-6">
                    <h3 class="font-bold text-lg"><i class="fas fa-balance-scale"></i> Drug Selection</h3>
                    <p>Choose agents based on patient physiology. Etomidate, ketamine, succinylcholine, and
                        high-dose rocuronium are all common ED RSI choices depending on hemodynamics, contraindications,
                        and the post-intubation plan.</p>
                </div>
                <div class="flex justify-between mt-8"><button class="btn btn-secondary" data-on-click="prevSlide()"><i
                            class="fas fa-arrow-left"></i> Previous</button><button class="btn"
                        data-on-click="nextSlide()">Next <i class="fas fa-arrow-right"></i></button></div>
            </div>
        </div>
    </div>

    <!-- Slide 14: Complications -->
    <div class="slide" id="slide14">
        <div class="container">
            <div class="header">
                <h1>Airway Complications</h1>
                <p>Recognition & Management</p>
            </div>
            <div class="content">
                <h2 class="section-title">Common Complications</h2>
                <div class="grid grid-cols-2 gap-6">
                    <div class="bg-red-50 p-6 rounded-lg">
                        <h3 class="font-bold text-xl mb-3 text-red-800"><i
                                class="fas fa-exclamation-circle mr-2"></i>Immediate Complications</h3>
                        <ul class="space-y-2 text-red-700">
                            <li><strong>Esophageal intubation:</strong> Absent persistent ETCO2 waveform, poor chest rise, gastric inflation
                            </li>
                            <li><strong>Mainstem bronchus intubation:</strong> Asymmetric chest rise, decreased breath
                                sounds</li>
                            <li><strong>Hypotension:</strong> From induction agents or positive pressure ventilation
                            </li>
                            <li><strong>Vomiting/aspiration:</strong> Can still occur despite RSI; suction, positioning, and first-pass planning matter</li>
                        </ul>
                    </div>
                    <div class="bg-orange-50 p-6 rounded-lg">
                        <h3 class="font-bold text-xl mb-3 text-orange-800"><i class="fas fa-clock mr-2"></i>Delayed
                            Complications</h3>
                        <ul class="space-y-2 text-orange-700">
                            <li><strong>VAP:</strong> Ventilator-associated pneumonia</li>
                            <li><strong>Barotrauma:</strong> Pneumothorax from high pressures</li>
                            <li><strong>Post-extubation stridor:</strong> Airway edema</li>
                            <li><strong>Hoarseness:</strong> Vocal cord trauma</li>
                        </ul>
                    </div>
                </div>
                <div class="highlight-box mt-6 bg-blue-50 border-blue-500">
                    <h3 class="font-bold text-lg text-blue-800"><i class="fas fa-stethoscope"></i> Prevention</h3>
                    <p class="text-blue-700">Use waveform capnography for confirmation, auscultate for symmetric breath
                        sounds, secure tube properly, and monitor for complications throughout transport.</p>
                </div>
                <div class="flex justify-between mt-8"><button class="btn btn-secondary" data-on-click="prevSlide()"><i
                            class="fas fa-arrow-left"></i> Previous</button><button class="btn"
                        data-on-click="nextSlide()">Next <i class="fas fa-arrow-right"></i></button></div>
            </div>
        </div>
    </div>

    <!-- Slide 15: Extubation -->
    <div class="slide" id="slide15">
        <div class="container">
            <div class="header">
                <h1>Extubation</h1>
                <p>Safe Removal of Endotracheal Tube</p>
            </div>
            <div class="content">
                <h2 class="section-title">Extubation Criteria</h2>
                <div class="grid grid-cols-2 gap-6">
                    <div>
                        <h3 class="font-bold text-xl mb-3 text-green-800"><i
                                class="fas fa-check-circle mr-2"></i>Readiness Assessment</h3>
                        <ul class="list-disc pl-5 space-y-2">
                            <li><strong>Airway reflexes intact:</strong> Gag, cough reflexes present</li>
                            <li><strong>Respiratory status:</strong> Adequate spontaneous ventilation</li>
                            <li><strong>Neurological status:</strong> Following commands, no ongoing sedation</li>
                            <li><strong>Gas exchange:</strong> Adequate oxygenation without high FiO₂</li>
                            <li><strong>Cardiovascular stability:</strong> No significant hypotension</li>
                        </ul>
                    </div>
                    <div>
                        <h3 class="font-bold text-xl mb-3 text-blue-800"><i
                                class="fas fa-procedures mr-2"></i>Extubation Procedure</h3>
                        <ul class="list-disc pl-5 space-y-2">
                            <li><strong>Preparation:</strong> Suction oropharynx, have airway equipment ready</li>
                            <li><strong>Positioning:</strong> Head of bed elevated, patient in sniffing position</li>
                            <li><strong>Deflate cuff:</strong> Ensure complete deflation before removal</li>
                            <li><strong>Timing:</strong> Remove on exhalation to minimize coughing</li>
                            <li><strong>Monitoring:</strong> Observe for stridor, respiratory distress</li>
                        </ul>
                    </div>
                </div>
                <div class="highlight-box mt-6 bg-yellow-50 border-yellow-500">
                    <h3 class="font-bold text-lg text-yellow-800"><i class="fas fa-exclamation-triangle"></i> High-Risk
                        Extubation</h3>
                    <p class="text-yellow-700">Difficult airway patients should be extubated awake when possible. Have
                        re-intubation equipment ready. Consider dexamethasone prophylaxis for anticipated edema.</p>
                </div>
                <div class="flex justify-between mt-8"><button class="btn btn-secondary" data-on-click="prevSlide()"><i
                            class="fas fa-arrow-left"></i> Previous</button><button class="btn"
                        data-on-click="nextSlide()">Next <i class="fas fa-arrow-right"></i></button></div>
            </div>
        </div>
    </div>

    <!-- Slide 16: Pre-Hospital Airway -->
    <div class="slide" id="slide16">
        <div class="container">
            <div class="header">
                <h1>Pre-Hospital Airway</h1>
                <p>EMS Considerations</p>
            </div>
            <div class="content">
                <h2 class="section-title">Field Airway Management</h2>
                <div class="grid grid-cols-2 gap-6">
                    <div class="bg-blue-50 p-6 rounded-lg">
                        <h3 class="font-bold text-xl mb-3 text-blue-800"><i
                                class="fas fa-ambulance mr-2"></i>Indications for Field Intubation</h3>
                        <ul class="space-y-2">
                            <li><strong>Cardiac arrest:</strong> Continued compressions during intubation</li>
                            <li><strong>Airway obstruction:</strong> Inability to maintain airway</li>
                            <li><strong>Severe respiratory failure:</strong> Hypoxia despite oxygen</li>
                            <li><strong>Altered mental status:</strong> GCS &lt;8 with respiratory compromise</li>
                            <li><strong>Shock requiring sedation:</strong> For painful procedures</li>
                        </ul>
                    </div>
                    <div class="bg-green-50 p-6 rounded-lg">
                        <h3 class="font-bold text-xl mb-3 text-green-800"><i class="fas fa-tools mr-2"></i>EMS Airway
                            Algorithm</h3>
                        <ul class="space-y-2">
                            <li><strong>Basic airway:</strong> Jaw thrust, oral/nasal airways</li>
                            <li><strong>Supraglottic:</strong> LMA, Combitube as first-line</li>
                            <li><strong>Intubation:</strong> RSI for trained providers</li>
                            <li><strong>Surgical:</strong> Cricothyrotomy as last resort</li>
                            <li><strong>Monitoring:</strong> Waveform capnography confirmation</li>
                        </ul>
                    </div>
                </div>
                <div class="highlight-box mt-6">
                    <h3 class="font-bold text-lg"><i class="fas fa-road"></i> Field Challenges</h3>
                    <p>Pre-hospital intubations have lower success rates than hospital. Consider supraglottic airways
                        first in many cases. Scene safety and provider safety come first.</p>
                </div>
                <div class="flex justify-between mt-8"><button class="btn btn-secondary" data-on-click="prevSlide()"><i
                            class="fas fa-arrow-left"></i> Previous</button><button class="btn"
                        data-on-click="nextSlide()">Next <i class="fas fa-arrow-right"></i></button></div>
            </div>
        </div>
    </div>

    <!-- Slide 17: Quality Improvement -->
    <div class="slide" id="slide17">
        <div class="container">
            <div class="header">
                <h1>Quality Improvement</h1>
                <p>Airway Management Metrics</p>
            </div>
            <div class="content">
                <h2 class="section-title">Performance Measures</h2>
                <div class="space-y-6">
                    <div class="bg-blue-50 p-6 rounded-lg">
                        <h3 class="font-bold text-xl mb-4 text-blue-800"><i class="fas fa-chart-line mr-2"></i>Key
                            Quality Indicators</h3>
                        <div class="grid grid-cols-2 gap-4">
                            <ul class="space-y-2">
                                <li><strong>• First-pass success rate:</strong> >85% target</li>
                                <li><strong>• Esophageal intubation rate:</strong>
                                    &lt;1%</li>
                                <li><strong>• Desaturation during RSI:</strong>
                                    &lt;5%</li>
                                <li><strong>• Surgical airway rate:</strong>
                                    &lt;1% of intubations</li>
                            </ul>
                            <ul class="space-y-2">
                                <li><strong>• Apneic time and attempt duration:</strong>
                                    Keep attempts short and review every hypoxemic event</li>
                                <li><strong>• Hypoxemia during procedure:</strong>
                                    &lt;10%</li>
                                <li><strong>• Post-intubation VAP:</strong>
                                    &lt;5%</li>
                                <li><strong>• Unplanned extubation:</strong>
                                    &lt;1%</li>
                            </ul>
                        </div>
                    </div>
                    <div class="bg-green-50 p-6 rounded-lg">
                        <h3 class="font-bold text-xl mb-4 text-green-800"><i
                                class="fas fa-graduation-cap mr-2"></i>Training & Competency</h3>
                        <ul class="space-y-3 text-green-700">
                            <li><strong>• Annual airway skills assessment</strong></li>
                            <li><strong>• Simulation-based training</strong></li>
                            <li><strong>• Video laryngoscopy proficiency</strong></li>
                            <li><strong>• Difficult airway predictors recognition</strong></li>
                            <li><strong>• Cricothyrotomy skills maintenance</strong></li>
                        </ul>
                    </div>
                </div>
                <div class="flex justify-between mt-8"><button class="btn btn-secondary" data-on-click="prevSlide()"><i
                            class="fas fa-arrow-left"></i> Previous</button><button class="btn"
                        data-on-click="nextSlide()">Next <i class="fas fa-arrow-right"></i></button></div>
            </div>
        </div>
    </div>

    <!-- Slide 18: Special Situations -->
    <div class="slide" id="slide18">
        <div class="container">
            <div class="header">
                <h1>Special Situations</h1>
                <p>Unique Airway Challenges</p>
            </div>
            <div class="content">
                <h2 class="section-title">Complex Airway Scenarios</h2>
                <div class="grid grid-cols-2 gap-6">
                    <div class="bg-purple-50 p-6 rounded-lg">
                        <h3 class="font-bold text-xl mb-3 text-purple-800"><i
                                class="fas fa-user-injured mr-2"></i>Trauma Airway</h3>
                        <ul class="space-y-2">
                            <li><strong>C-spine protection:</strong> Manual inline stabilization</li>
                            <li><strong>Blood/mucus:</strong> Suction aggressively before intubation</li>
                            <li><strong>Maxillofacial trauma:</strong> Consider surgical airway first</li>
                            <li><strong>Pneumothorax:</strong> Needle decompression before positive pressure</li>
                            <li><strong>Hypovolemia:</strong> Smaller induction doses</li>
                        </ul>
                    </div>
                    <div class="bg-orange-50 p-6 rounded-lg">
                        <h3 class="font-bold text-xl mb-3 text-orange-800"><i class="fas fa-burn mr-2"></i>Burns &
                            Inhalational Injury</h3>
                        <ul class="space-y-2">
                            <li><strong>Airway edema:</strong> Intubate early if facial burns</li>
                            <li><strong>Carbon monoxide:</strong> 100% FiO₂, consider HBO</li>
                            <li><strong>Cyanide poisoning:</strong> Hydroxocobalamin if suspected</li>
                            <li><strong>Eschar:</strong> May limit chest expansion</li>
                            <li><strong>Fluid resuscitation:</strong> Parkland formula</li>
                        </ul>
                    </div>
                    <div class="bg-red-50 p-6 rounded-lg">
                        <h3 class="font-bold text-xl mb-3 text-red-800"><i class="fas fa-heartbeat mr-2"></i>Cardiac
                            Arrest</h3>
                        <ul class="space-y-2 text-red-700">
                            <li><strong>Minimize interruptions:</strong> Prioritize compressions and defibrillation over advanced airway placement</li>
                            <li><strong>Airway choice:</strong> BVM or SGA is acceptable if it is faster and effective; intubate only if pauses will remain minimal</li>
                            <li><strong>Waveform capnography:</strong> Confirm placement and use the trend to judge compression quality and ROSC</li>
                            <li><strong>Post-ROSC:</strong> Reassess tube depth, oxygenation, and ventilation immediately</li>
                            <li><strong>Transport:</strong> Secure the tube and avoid accidental dislodgement during movement</li>
                        </ul>
                    </div>
                    <div class="bg-blue-50 p-6 rounded-lg">
                        <h3 class="font-bold text-xl mb-3 text-blue-800"><i class="fas fa-pills mr-2"></i>Overdose &
                            Altered Mental Status</h3>
                        <ul class="space-y-2">
                            <li><strong>Naloxone:</strong> Give before intubation if opioid OD</li>
                            <li><strong>Protective reflexes:</strong> May be intact despite unresponsiveness</li>
                            <li><strong>Aspiration risk:</strong> Empty stomach if possible</li>
                            <li><strong>Seizure precautions:</strong> Benzodiazepines ready</li>
                            <li><strong>Reversal agents:</strong> Based on suspected ingestion</li>
                        </ul>
                    </div>
                </div>
                <div class="flex justify-between mt-8"><button class="btn btn-secondary" data-on-click="prevSlide()"><i
                            class="fas fa-arrow-left"></i> Previous</button><button class="btn"
                        data-on-click="nextSlide()">Next <i class="fas fa-arrow-right"></i></button></div>
            </div>
        </div>
    </div>

    <!-- Slide 19: Documentation -->
    <div class="slide" id="slide19">
        <div class="container">
            <div class="header">
                <h1>Documentation</h1>
                <p>Legal & Quality Requirements</p>
            </div>
            <div class="content">
                <h2 class="section-title">Essential Documentation</h2>
                <div class="grid grid-cols-2 gap-6">
                    <div>
                        <h3 class="font-bold text-xl mb-3 text-blue-800"><i
                                class="fas fa-file-medical mr-2"></i>Pre-Intubation</h3>
                        <ul class="list-disc pl-5 space-y-2">
                            <li><strong>Indications:</strong> Clear medical necessity</li>
                            <li><strong>Consent:</strong> Documented or emergency exception</li>
                            <li><strong>Time-out:</strong> Confirm patient identity</li>
                            <li><strong>Difficult airway assessment:</strong> LEMON criteria</li>
                            <li><strong>Medications given:</strong> Doses and timing</li>
                        </ul>
                    </div>
                    <div>
                        <h3 class="font-bold text-xl mb-3 text-green-800"><i
                                class="fas fa-check-circle mr-2"></i>Post-Intubation</h3>
                        <ul class="list-disc pl-5 space-y-2">
                            <li><strong>Confirmation method:</strong> Waveform capnography</li>
                            <li><strong>Tube position:</strong> At lip/teeth</li>
                            <li><strong>Breath sounds:</strong> Bilateral and equal</li>
                            <li><strong>Chest X-ray:</strong> To confirm position</li>
                            <li><strong>Vital signs:</strong> Post-intubation stability</li>
                        </ul>
                    </div>
                </div>
                <div class="highlight-box mt-6 bg-yellow-50 border-yellow-500">
                    <h3 class="font-bold text-lg text-yellow-800"><i class="fas fa-gavel"></i> Legal Protection</h3>
                    <p class="text-yellow-700">Detailed documentation protects both patient and provider. Include all
                        attempts, complications, and interventions. Document patient/family discussions about code
                        status and goals of care.</p>
                </div>
                <div class="flex justify-between mt-8"><button class="btn btn-secondary" data-on-click="prevSlide()"><i
                            class="fas fa-arrow-left"></i> Previous</button><button class="btn"
                        data-on-click="nextSlide()">Next <i class="fas fa-arrow-right"></i></button></div>
            </div>
        </div>
    </div>

    <!-- Slide 20: Advanced Techniques -->
    <div class="slide" id="slide20">
        <div class="container">
            <div class="header">
                <h1>Advanced Techniques</h1>
                <p>Specialized Approaches</p>
            </div>
            <div class="content">
                <h2 class="section-title">Advanced Airway Management</h2>
                <div class="grid grid-cols-2 gap-6">
                    <div class="bg-indigo-50 p-6 rounded-lg">
                        <h3 class="font-bold text-xl mb-3 text-indigo-800"><i class="fas fa-eye mr-2"></i>Awake
                            Intubation</h3>
                        <ul class="space-y-2">
                            <li><strong>Indications:</strong> Anticipated difficult airway</li>
                            <li><strong>Technique:</strong> Topical anesthesia + sedation</li>
                            <li><strong>Advantages:</strong> Preserves spontaneous breathing</li>
                            <li><strong>Equipment:</strong> Fiberoptic scope or video laryngoscope</li>
                        </ul>
                    </div>
                    <div class="bg-teal-50 p-6 rounded-lg">
                        <h3 class="font-bold text-xl mb-3 text-teal-800"><i class="fas fa-wind mr-2"></i>Delayed
                            Sequence Intubation (DSI)</h3>
                        <ul class="space-y-2">
                            <li><strong>Indications:</strong> Agitated, hypoxic patients</li>
                            <li><strong>Technique:</strong> Ketamine → preoxygenation → RSI</li>
                            <li><strong>Benefits:</strong> Better preoxygenation achieved</li>
                            <li><strong>Key:</strong> Allows patient to cooperate with preoxygenation</li>
                        </ul>
                    </div>
                </div>
                <div class="flex justify-between mt-8"><button class="btn btn-secondary" data-on-click="prevSlide()"><i
                            class="fas fa-arrow-left"></i> Previous</button><button class="btn"
                        data-on-click="nextSlide()">Next <i class="fas fa-arrow-right"></i></button></div>
            </div>
        </div>
    </div>

    <!-- Slide 21: Future Directions -->
    <div class="slide" id="slide21">
        <div class="container">
            <div class="header">
                <h1>Future Directions</h1>
                <p>Innovations in Airway Management</p>
            </div>
            <div class="content">
                <h2 class="section-title">Emerging Technologies</h2>
                <div class="grid grid-cols-2 gap-6">
                    <div class="bg-blue-50 p-6 rounded-lg">
                        <h3 class="font-bold text-xl mb-3 text-blue-800"><i class="fas fa-robot mr-2"></i>Artificial
                            Intelligence</h3>
                        <ul class="space-y-2">
                            <li><strong>Prediction algorithms:</strong> Difficult airway identification</li>
                            <li><strong>Image recognition:</strong> Real-time anatomy assessment</li>
                            <li><strong>Decision support:</strong> Optimal technique selection</li>
                            <li><strong>Quality monitoring:</strong> Automated performance tracking</li>
                        </ul>
                    </div>
                    <div class="bg-green-50 p-6 rounded-lg">
                        <h3 class="font-bold text-xl mb-3 text-green-800"><i class="fas fa-microchip mr-2"></i>Advanced
                            Technology</h3>
                        <ul class="space-y-2">
                            <li><strong>Flexible endoscopy:</strong> Single-use disposable scopes</li>
                            <li><strong>Augmented reality:</strong> Anatomy overlay guidance</li>
                            <li><strong>3D printing:</strong> Custom airway devices</li>
                            <li><strong>Smart tubes:</strong> Integrated monitoring capabilities</li>
                        </ul>
                    </div>
                </div>
                <div class="highlight-box mt-6">
                    <h3 class="font-bold text-lg"><i class="fas fa-users"></i> Team-Based Care</h3>
                    <p>The future of airway management emphasizes multidisciplinary teams, standardized protocols, and
                        continuous quality improvement through simulation and debriefing.</p>
                </div>
                <div class="flex justify-between mt-8"><button class="btn btn-secondary" data-on-click="prevSlide()"><i
                            class="fas fa-arrow-left"></i> Previous</button><button class="btn"
                        data-on-click="nextSlide()">Next <i class="fas fa-arrow-right"></i></button></div>
            </div>
        </div>
    </div>

    <!-- Slide 22: Summary -->
    <div class="slide" id="slide22">
        <div class="container">
            <div class="header">
                <h1>Summary</h1>
                <p>Mastering Airway Management</p>
            </div>
            <div class="content">
                <h2 class="section-title">Key Takeaways</h2>
                <div class="grid grid-cols-3 gap-4 mb-6">
                    <div class="bg-cyan-50 p-4 rounded-lg text-center">
                        <i class="fas fa-search text-3xl text-cyan-600 mb-2"></i>
                        <h3 class="font-bold text-cyan-800">Systematic Approach</h3>
                        <p class="text-sm text-cyan-700">LEMON, MOANS, RODS, SHORT assessments</p>
                    </div>
                    <div class="bg-red-50 p-4 rounded-lg text-center">
                        <i class="fas fa-exclamation-triangle text-3xl text-red-600 mb-2"></i>
                        <h3 class="font-bold text-red-800">RSI Protocol</h3>
                        <p class="text-sm text-red-700">SOAP ME preparation, proper drug selection</p>
                    </div>
                    <div class="bg-blue-50 p-4 rounded-lg text-center">
                        <i class="fas fa-check-circle text-3xl text-blue-600 mb-2"></i>
                        <h3 class="font-bold text-blue-800">Confirmation</h3>
                        <p class="text-sm text-blue-700">Waveform capnography is gold standard</p>
                    </div>
                </div>
                <div class="bg-gray-50 p-6 rounded-lg">
                    <h3 class="font-bold text-xl mb-4 text-gray-800"><i class="fas fa-graduation-cap mr-2"></i>Your
                        Airway Mastery Checklist</h3>
                    <div class="grid grid-cols-2 gap-4 text-sm">
                        <ul class="space-y-1">
                            <li><i class="fas fa-check text-green-600 mr-2"></i>Complete difficult airway assessment
                            </li>
                            <li><i class="fas fa-check text-green-600 mr-2"></i>Proper RSI preparation (SOAP ME)</li>
                            <li><i class="fas fa-check text-green-600 mr-2"></i>Correct drug selection and dosing</li>
                            <li><i class="fas fa-check text-green-600 mr-2"></i>Confirm tube placement with capnography
                            </li>
                        </ul>
                        <ul class="space-y-1">
                            <li><i class="fas fa-check text-green-600 mr-2"></i>Post-intubation management</li>
                            <li><i class="fas fa-check text-green-600 mr-2"></i>Failed airway algorithm knowledge</li>
                            <li><i class="fas fa-check text-green-600 mr-2"></i>Surgical airway competency</li>
                            <li><i class="fas fa-check text-green-600 mr-2"></i>Proper documentation</li>
                        </ul>
                    </div>
                </div>
                <div class="text-center mt-8">
                    <button class="btn" data-on-click="startQuiz()">Begin Quiz <i class="fas fa-question-circle"></i></button>
                </div>
            </div>
        </div>
    </div>

    <!-- Slide 23: MCQ 1 -->
    <div class="slide" id="slide23">
        <div class="container">
            <div class="header">
                <h1>Quiz Question 1</h1>
                <p>Test Your Knowledge</p>
            </div>
            <div class="content">
                <h2 class="section-title">What is the gold standard method for confirming endotracheal tube placement?
                </h2>
                <div class="space-y-3 mt-6">
                    <div class="quiz-option" data-on-click="selectQuizAnswer(this, 0, 1)">
                        <span class="font-bold mr-3">A.</span>
                        <div>Chest X-ray</div>
                    </div>
                    <div class="quiz-option" data-on-click="selectQuizAnswer(this, 1, 1)">
                        <span class="font-bold mr-3">B.</span>
                        <div>Bilateral breath sounds</div>
                    </div>
                    <div class="quiz-option" data-on-click="selectQuizAnswer(this, 2, 1)">
                        <span class="font-bold mr-3">C.</span>
                        <div>Waveform Capnography (ETCO₂)</div>
                    </div>
                    <div class="quiz-option" data-on-click="selectQuizAnswer(this, 3, 1)">
                        <span class="font-bold mr-3">D.</span>
                        <div>Tube misting</div>
                    </div>
                </div>
                <div id="quizExplanation1" class="quiz-explanation mt-6" style="display: none;">
                    <h4>Correct! Waveform Capnography (ETCO₂)</h4>
                    <p>Correct. Waveform capnography is the gold standard for confirming endotracheal tube placement. It
                        provides continuous monitoring and detects esophageal intubation immediately.</p>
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

    <!-- Slide 24: MCQ 2 -->
    <div class="slide" id="slide24">
        <div class="container">
            <div class="header">
                <h1>Quiz Question 2</h1>
                <p>Test Your Knowledge</p>
            </div>
            <div class="content">
                <h2 class="section-title">Which mnemonic is used to assess for difficult bag-mask ventilation?</h2>
                <div class="space-y-3 mt-6">
                    <div class="quiz-option" data-on-click="selectQuizAnswer(this, 0, 2)">
                        <span class="font-bold mr-3">A.</span>
                        <div>LEMON</div>
                    </div>
                    <div class="quiz-option" data-on-click="selectQuizAnswer(this, 1, 2)">
                        <span class="font-bold mr-3">B.</span>
                        <div>RODS</div>
                    </div>
                    <div class="quiz-option" data-on-click="selectQuizAnswer(this, 2, 2)">
                        <span class="font-bold mr-3">C.</span>
                        <div>MOANS</div>
                    </div>
                    <div class="quiz-option" data-on-click="selectQuizAnswer(this, 3, 2)">
                        <span class="font-bold mr-3">D.</span>
                        <div>SHORT</div>
                    </div>
                </div>
                <div id="quizExplanation2" class="quiz-explanation mt-6" style="display: none;">
                    <h4>Correct! MOANS</h4>
                    <p>Correct. MOANS (Mask seal, Obstruction/Obesity, Age >55, No teeth, Stiff lungs) is the mnemonic
                        used to predict difficult bag-mask ventilation. This assessment helps identify patients who may
                        be difficult to ventilate with a bag-mask device.</p>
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

    <!-- Slide 25: MCQ 3 -->
    <div class="slide" id="slide25">
        <div class="container">
            <div class="header">
                <h1>Quiz Question 3</h1>
                <p>Test Your Knowledge</p>
            </div>
            <div class="content">
                <h2 class="section-title">In a patient with suspected difficult airway, what is the most important
                    initial step?</h2>
                <div class="space-y-3 mt-6">
                    <div class="quiz-option" data-on-click="selectQuizAnswer(this, 0, 3)">
                        <span class="font-bold mr-3">A.</span>
                        <div>Prepare for surgical airway</div>
                    </div>
                    <div class="quiz-option" data-on-click="selectQuizAnswer(this, 1, 3)">
                        <span class="font-bold mr-3">B.</span>
                        <div>Call for additional help</div>
                    </div>
                    <div class="quiz-option" data-on-click="selectQuizAnswer(this, 2, 3)">
                        <span class="font-bold mr-3">C.</span>
                        <div>Attempt awake intubation</div>
                    </div>
                    <div class="quiz-option" data-on-click="selectQuizAnswer(this, 3, 3)">
                        <span class="font-bold mr-3">D.</span>
                        <div>Proceed with RSI immediately</div>
                    </div>
                </div>
                <div id="quizExplanation3" class="quiz-explanation mt-6" style="display: none;">
                    <h4>Correct! Call for additional help</h4>
                    <p>Correct. In anticipated difficult airways, the most important initial step is to call for
                        additional experienced help before attempting intubation.</p>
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

    <!-- Slide 26: MCQ 4 -->
    <div class="slide" id="slide26">
        <div class="container">
            <div class="header">
                <h1>Quiz Question 4</h1>
                <p>Test Your Knowledge</p>
            </div>
            <div class="content">
                <h2 class="section-title">Which neuromuscular blocker is preferred when succinylcholine is
                    contraindicated?</h2>
                <div class="space-y-3 mt-6">
                    <div class="quiz-option" data-on-click="selectQuizAnswer(this, 0, 4)">
                        <span class="font-bold mr-3">A.</span>
                        <div>Succinylcholine</div>
                    </div>
                    <div class="quiz-option" data-on-click="selectQuizAnswer(this, 1, 4)">
                        <span class="font-bold mr-3">B.</span>
                        <div>Rocuronium</div>
                    </div>
                    <div class="quiz-option" data-on-click="selectQuizAnswer(this, 2, 4)">
                        <span class="font-bold mr-3">C.</span>
                        <div>Vecuronium</div>
                    </div>
                    <div class="quiz-option" data-on-click="selectQuizAnswer(this, 3, 4)">
                        <span class="font-bold mr-3">D.</span>
                        <div>No neuromuscular blocker needed</div>
                    </div>
                </div>
                <div id="quizExplanation4" class="quiz-explanation mt-6" style="display: none;">
                    <h4>Correct! Rocuronium</h4>
                    <p>Correct. Rocuronium is the preferred alternative when succinylcholine is contraindicated. At RSI
                        dosing it provides near-comparable onset, but its longer duration means a strong sedation and
                        ventilator plan must already be in place.</p>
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

    <!-- Slide 27: MCQ 5 -->
    <div class="slide" id="slide27">
        <div class="container">
            <div class="header">
                <h1>Quiz Question 5</h1>
                <p>Test Your Knowledge</p>
            </div>
            <div class="content">
                <h2 class="section-title">After failed laryngoscopy and inadequate bag-mask oxygenation, what is the
                    next best rescue option before front-of-neck access?</h2>
                <div class="space-y-3 mt-6">
                    <div class="quiz-option" data-on-click="selectQuizAnswer(this, 0, 5)">
                        <span class="font-bold mr-3">A.</span>
                        <div>Surgical airway</div>
                    </div>
                    <div class="quiz-option" data-on-click="selectQuizAnswer(this, 1, 5)">
                        <span class="font-bold mr-3">B.</span>
                        <div>Supraglottic airway device</div>
                    </div>
                    <div class="quiz-option" data-on-click="selectQuizAnswer(this, 2, 5)">
                        <span class="font-bold mr-3">C.</span>
                        <div>Bag-mask ventilation</div>
                    </div>
                    <div class="quiz-option" data-on-click="selectQuizAnswer(this, 3, 5)">
                        <span class="font-bold mr-3">D.</span>
                        <div>Video laryngoscopy</div>
                    </div>
                </div>
                <div id="quizExplanation5" class="quiz-explanation mt-6" style="display: none;">
                    <h4>Correct! Supraglottic airway device</h4>
                    <p>Correct. If laryngoscopy fails and bag-mask oxygenation is not reliably working, a supraglottic
                        airway is often the next fastest rescue option. The core principle is oxygenation first, then
                        front-of-neck access if none of the upper-airway lifelines can oxygenate.</p>
                </div>
                <div class="flex justify-between mt-8">
                    <button class="btn btn-secondary" data-on-click="prevSlide()"><i class="fas fa-arrow-left"></i>
                        Previous</button>
                    <button class="btn" data-on-click="nextSlide()" id="nextBtn5" style="display: none;">Finish Quiz <i
                            class="fas fa-trophy"></i></button>
                </div>
            </div>
        </div>
    </div>

    <!-- Slide 28: Completion -->
    <div class="slide" id="slide28">
        <div class="container">
            <div class="header">
                <h1>Course Completed!</h1>
                <p>Essential Airway Management - References & Final Assessment</p>
            </div>
            <div class="content">
                <h2 class="section-title">Key Guidelines and Studies</h2>
                <div class="grid grid-cols-2 gap-6 mb-8">
                    <div class="bg-blue-50 p-4 rounded-lg">
                        <h4 class="font-bold text-blue-800">Emergency & Resuscitation Guidance</h4>
                        <ul class="space-y-1 text-sm">
                            <li>• AHA Adult BLS/ALS airway guidance and capnography standards</li>
                            <li>• ACEP emergency endotracheal intubation policy and first-pass safety principles</li>
                            <li>• Waveform capnography and peri-intubation physiologic optimization guidance</li>
                        </ul>
                    </div>
                    <div class="bg-green-50 p-4 rounded-lg">
                        <h4 class="font-bold text-green-800">Difficult Airway References</h4>
                        <ul class="space-y-1 text-sm">
                            <li>• ASA Practice Guidelines for Management of the Difficult Airway (2022)</li>
                            <li>• Difficult Airway Society rescue principles and extubation strategy</li>
                            <li>• Pediatric cuffed-tube and post-intubation safety recommendations</li>
                        </ul>
                    </div>
                </div>

                <div class="text-center">
                    <div class="bg-green-50 p-8 rounded-lg mb-6">
                        <i class="fas fa-trophy text-6xl text-green-600 mb-4"></i>
                        <h2 class="text-2xl font-bold text-green-800 mb-2">Congratulations!</h2>
                        <p class="text-lg text-green-700">You have successfully completed the Advanced Airway Management
                            course.</p>
                    </div>
                    <button class="btn js-complete-btn" data-on-click="handleCourseCompletion()">Complete Course</button>
                </div>
                <div class="text-center mt-8 text-sm text-gray-500">
                    <p>This course is based on current evidence-based guidelines and best practices in emergency
                        medicine.</p>
                </div>
                <div class="card mt-4">
                    <h4 class="font-bold mb-3"><i class="fas fa-diagram-project"></i> Clinical decision table</h4>
                    <table style="width:100%; border-collapse: collapse;">
                        <tbody>
                            <tr>
                                <td style="padding:0.75rem; border-bottom:1px solid #e5e7eb; width:34%;"><strong>Predicted difficult airway</strong></td>
                                <td style="padding:0.75rem; border-bottom:1px solid #e5e7eb;">Call for senior help, optimize positioning, and choose awake or RSI strategy deliberately</td>
                            </tr>
                            <tr>
                                <td style="padding:0.75rem; border-bottom:1px solid #e5e7eb; width:34%;"><strong>Failed first attempt</strong></td>
                                <td style="padding:0.75rem; border-bottom:1px solid #e5e7eb;">Reoxygenate, change the operator or device, and correct the reason the first pass failed</td>
                            </tr>
                            <tr>
                                <td style="padding:0.75rem; border-bottom:1px solid #e5e7eb; width:34%;"><strong>Cannot intubate, cannot oxygenate</strong></td>
                                <td style="padding:0.75rem; border-bottom:1px solid #e5e7eb;">Move to front-of-neck access without repeated low-yield attempts</td>
                            </tr>
                        </tbody>
                    </table>
                    <table style="width:100%; border-collapse: collapse; margin-top: 1rem;">
                        <tbody>
                            <tr>
                                <td style="padding:0.75rem; border-bottom:1px solid #e5e7eb; width:34%;"><strong>Immediate airway escalation triggers</strong></td>
                                <td style="padding:0.75rem; border-bottom:1px solid #e5e7eb;">Falling saturation, poor mask seal, heavy airway soiling, expanding edema or trauma, and rapid physiologic exhaustion all justify earlier rescue planning or eFONA preparation.</td>
                            </tr>
                        </tbody>
                    </table>
                    <table style="width:100%; border-collapse: collapse; margin-top: 1rem;">
                        <tbody>
                            <tr>
                                <td style="padding:0.75rem; border-bottom:1px solid #e5e7eb; width:34%;"><strong>Post-intubation reassessment</strong></td>
                                <td style="padding:0.75rem; border-bottom:1px solid #e5e7eb;">Recheck ETCO2 waveform, tube depth, hemodynamics, sedation, ventilator synchrony, and confirmatory imaging or ultrasound before handoff.</td>
                            </tr>
                        </tbody>
                    </table>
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

    <script nonce="<?php echo $cspNonce; ?>">
        const airwaySlideRegistry = [
            { number: 1, id: 'intro', kind: 'intro', label: 'Start Here' },
            { number: 2, id: 'airway-assessment', kind: 'content', label: 'Assessment' },
            { number: 3, id: 'preparation', kind: 'content', label: 'Preparation' },
            { number: 4, id: 'preoxygenation-positioning', kind: 'content', label: 'Preoxygenation' },
            { number: 5, id: 'rsi-drugs-interactive', kind: 'content', label: 'RSI Drugs' },
            { number: 6, id: 'rsi-sequence', kind: 'content', label: '7 Ps' },
            { number: 7, id: 'difficult-failed-airway', kind: 'content', label: 'Failed Airway' },
            { number: 8, id: 'post-intubation', kind: 'content', label: 'Post-Intubation' },
            { number: 9, id: 'summary-core', kind: 'summary', label: 'Core Takeaways' },
            { number: 10, id: 'vortex-approach', kind: 'content', label: 'Vortex / CICO' },
            { number: 11, id: 'surgical-airway', kind: 'content', label: 'Cricothyrotomy' },
            { number: 12, id: 'pediatric-airway', kind: 'content', label: 'Pediatric Airway' },
            { number: 13, id: 'rsi-pharmacology-deep-dive', kind: 'content', label: 'Drug Deep Dive' },
            { number: 14, id: 'airway-complications', kind: 'content', label: 'Complications' },
            { number: 15, id: 'extubation', kind: 'content', label: 'Extubation' },
            { number: 16, id: 'prehospital-airway', kind: 'content', label: 'Prehospital' },
            { number: 17, id: 'quality-improvement', kind: 'content', label: 'Quality Metrics' },
            { number: 18, id: 'special-situations', kind: 'content', label: 'Special Situations' },
            { number: 19, id: 'documentation', kind: 'content', label: 'Documentation' },
            { number: 20, id: 'advanced-techniques', kind: 'content', label: 'Advanced Techniques' },
            { number: 21, id: 'future-directions', kind: 'content', label: 'Future Directions' },
            { number: 22, id: 'summary-mastery', kind: 'summary', label: 'Mastery Review' },
            { number: 23, id: 'quiz-1', kind: 'quiz', label: 'Quiz 1' },
            { number: 24, id: 'quiz-2', kind: 'quiz', label: 'Quiz 2' },
            { number: 25, id: 'quiz-3', kind: 'quiz', label: 'Quiz 3' },
            { number: 26, id: 'quiz-4', kind: 'quiz', label: 'Quiz 4' },
            { number: 27, id: 'quiz-5', kind: 'quiz', label: 'Quiz 5' },
            { number: 28, id: 'completion', kind: 'completion', label: 'Finish' }
        ];

        function buildAirwayShellChrome() {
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

            airwaySlideRegistry.forEach((entry) => {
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
        }

        buildAirwayShellChrome();

        let currentSlide = 1;
        const totalSlides = <?php echo (int) $totalSlides; ?>;
        let currentQuestion = 0;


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

        function showDetails(type) {
            const detailsContainer = document.getElementById('details');
            if (!detailsContainer) return;
            let content = '';
            switch (type) {
                case 'lemon':
                    content = `<div class="p-4 bg-yellow-50 rounded-lg border-l-4 border-yellow-500">
                                <h3 class="font-bold text-xl text-yellow-700 mb-2">LEMON - Difficult Laryngoscopy</h3>
                                <p><strong>L:</strong> Look externally (small chin, large tongue, facial trauma).</p>
                                <p><strong>E:</strong> Evaluate 3-3-2 (3 fingers mouth opening, 3 fingers hyoid-chin, 2 fingers hyoid-thyroid).</p>
                                <p><strong>M:</strong> Mallampati score (≥3 is problematic).</p>
                                <p><strong>O:</strong> Obstruction/Obesity (epiglottitis, tumor, fat tissue).</p>
                                <p><strong>N:</strong> Neck mobility (limited C-spine movement).</p>
                               </div>`;
                    break;
                case 'moans':
                    content = `<div class="p-4 bg-red-50 rounded-lg border-l-4 border-red-500">
                                <h3 class="font-bold text-xl text-red-700 mb-2">MOANS - Difficult BVM Ventilation</h3>
                                <p><strong>M:</strong> Mask Seal (beards, facial trauma, blood).</p>
                                <p><strong>O:</strong> Obstruction/Obesity (BMI > 26).</p>
                                <p><strong>A:</strong> Age (>55 years).</p>
                                <p><strong>N:</strong> No Teeth (edentulous).</p>
                                <p><strong>S:</strong> Stiff Lungs (asthma, COPD, ARDS).</p>
                               </div>`;
                    break;
                case 'rods':
                    content = `<div class="p-4 bg-gray-100 rounded-lg border-l-4 border-gray-500">
                                <h3 class="font-bold text-xl text-gray-700 mb-2">RODS - Difficult Extraglottic Device</h3>
                                <p><strong>R:</strong> Restricted mouth opening.</p>
                                <p><strong>O:</strong> Obstruction (upper airway).</p>
                                <p><strong>D:</strong> Disrupted or distorted airway.</p>
                                <p><strong>S:</strong> Stiff lungs or cervical spine.</p>
                               </div>`;
                    break;
                case 'short':
                    content = `<div class="p-4 bg-blue-50 rounded-lg border-l-4 border-blue-500">
                                <h3 class="font-bold text-xl text-blue-700 mb-2">SHORT - Difficult Cricothyrotomy</h3>
                                <p><strong>S:</strong> Surgery or disrupted airway.</p>
                                <p><strong>H:</strong> Hematoma or infection.</p>
                                <p><strong>O:</strong> Obesity or short neck.</p>
                                <p><strong>R:</strong> Radiation distortion.</p>
                                <p><strong>T:</strong> Tumor.</p>
                               </div>`;
                    break;
            }
            detailsContainer.innerHTML = content;
            detailsContainer.scrollIntoView({ behavior: 'smooth', block: 'center' });
        }

        function showRsiDetails(step) {
            const detailsContainer = document.getElementById('details-rsi');
            if (!detailsContainer) return;
            let content = '';
            switch (step) {
                case 'preparation':
                    content = `<div class="p-4 bg-blue-50 rounded-lg border-l-4 border-blue-500"><h3 class="font-bold text-xl text-blue-700 mb-2">Preparation</h3><p>Use the SOAP ME mnemonic. Ensure all equipment (including backup airways and suction), monitors, and drugs are ready before you start.</p></div>`;
                    break;
                case 'preoxygenation':
                    content = `<div class="p-4 bg-green-50 rounded-lg border-l-4 border-green-500"><h3 class="font-bold text-xl text-green-700 mb-2">Preoxygenation</h3><p>The goal is to denitrogenate the lungs, extending safe apnea time. Use a non-rebreather at flush rate for 3-5 minutes. For hypoxemic patients, NIV/CPAP-supported preoxygenation is especially useful; apneic oxygenation by nasal cannula can be added as an adjunct during the attempt.</p></div>`;
                    break;
                case 'pretreatment':
                    content = `<div class="p-4 bg-yellow-50 rounded-lg border-l-4 border-yellow-500"><h3 class="font-bold text-xl text-yellow-700 mb-2">Pre-treatment</h3><p>Selective rather than routine. Consider targeted pretreatment only when a specific physiologic issue matters, such as blunting a marked sympathetic surge in carefully chosen patients.</p></div>`;
                    break;
                case 'paralysis':
                    content = `<div class="p-4 bg-purple-50 rounded-lg border-l-4 border-purple-500"><h3 class="font-bold text-xl text-purple-700 mb-2">Paralysis with Induction</h3><p>The core of RSI. Push the induction agent (e.g., Etomidate) followed immediately by the paralytic (e.g., Rocuronium). This provides rapid unconsciousness and optimal intubating conditions.</p></div>`;
                    break;
                case 'placement':
                    content = `<div class="p-4 bg-orange-50 rounded-lg border-l-4 border-orange-500"><h3 class="font-bold text-xl text-orange-700 mb-2">Placement & Proof</h3><p>Perform laryngoscopy (direct or video) and place the tube. Confirm placement with persistent waveform capnography (the gold standard), bilateral breath sounds, and chest rise. Note the depth at the lip.</p></div>`;
                    break;
                case 'post-intubation':
                    content = `<div class="p-4 bg-gray-100 rounded-lg border-l-4 border-gray-500"><h3 class="font-bold text-xl text-gray-700 mb-2">Post-intubation Management</h3><p>Secure the tube, start sedation and analgesia IMMEDIATELY, set up the ventilator with lung-protective settings, and get a confirmatory chest X-ray.</p></div>`;
                    break;
            }
            detailsContainer.innerHTML = content;
            detailsContainer.scrollIntoView({ behavior: 'smooth', block: 'center' });
        }

        function showDrugDetails(drug) {
            const detailsContainer = document.getElementById('drug-details');
            if (!detailsContainer) return;
            let content = '';
            switch (drug) {
                case 'etomidate':
                    content = `<div class="p-4 bg-indigo-50 rounded-lg border-l-4 border-indigo-500">
                                <h3 class="font-bold text-xl text-indigo-700 mb-2">Etomidate</h3>
                                <p><strong>Dose:</strong> 0.3 mg/kg IV</p>
                                <p><strong>Onset:</strong> 30-45 seconds</p>
                                <p><strong>Duration:</strong> ~10 minutes</p>
                                <p class="mt-2"><strong>Pearl:</strong> The most hemodynamically stable ("cardio-stable") induction agent, making it a safe choice for most ED intubations, especially in trauma or sepsis. Causes transient adrenal suppression, but this is not clinically significant from a single dose.</p>
                               </div>`;
                    break;
                case 'ketamine':
                    content = `<div class="p-4 bg-indigo-50 rounded-lg border-l-4 border-indigo-500">
                                <h3 class="font-bold text-xl text-indigo-700 mb-2">Ketamine</h3>
                                <p><strong>Dose:</strong> 1-2 mg/kg IV</p>
                                <p><strong>Onset:</strong> 45-60 seconds</p>
                                <p><strong>Duration:</strong> 10-20 minutes</p>
                                <p class="mt-2"><strong>Pearl:</strong> A dissociative anesthetic that provides analgesia and amnesia. It is a bronchodilator (great for asthmatics) and supports hemodynamics by releasing catecholamines. The agent of choice for Delayed Sequence Intubation (DSI).</p>
                               </div>`;
                    break;
                case 'propofol':
                    content = `<div class="p-4 bg-indigo-50 rounded-lg border-l-4 border-indigo-500">
                                <h3 class="font-bold text-xl text-indigo-700 mb-2">Propofol</h3>
                                <p><strong>Dose:</strong> 1-1.5 mg/kg IV</p>
                                <p><strong>Onset:</strong> 15-30 seconds</p>
                                <p><strong>Duration:</strong> 5-10 minutes</p>
                                <p class="mt-2"><strong>Pearl:</strong> Very rapid onset, but can cause significant hypotension. Use caution in hemodynamically fragile trauma or septic patients. Excellent choice for post-intubation sedation due to its short half-life.</p>
                               </div>`;
                    break;
                case 'succinylcholine':
                    content = `<div class="p-4 bg-red-50 rounded-lg border-l-4 border-red-500">
                                <h3 class="font-bold text-xl text-red-700 mb-2">Succinylcholine</h3>
                                <p><strong>Dose:</strong> 1.5-2 mg/kg IV</p>
                                <p><strong>Onset:</strong> 45-60 seconds</p>
                                <p><strong>Duration:</strong> 5-10 minutes</p>
                                <p class="mt-2"><strong>Pearl:</strong> The fastest onset and shortest duration paralytic. Causes fasciculations. Contraindicated in conditions that upregulate acetylcholine receptors (crush/burn injuries >48h old, neuromuscular diseases) and hyperkalemia, as it can raise K+ by ~0.5 mEq/L.</p>
                               </div>`;
                    break;
                case 'rocuronium':
                    content = `<div class="p-4 bg-red-50 rounded-lg border-l-4 border-red-500">
                                <h3 class="font-bold text-xl text-red-700 mb-2">Rocuronium</h3>
                                <p><strong>Dose:</strong> 1.2 mg/kg IV</p>
                                <p><strong>Onset:</strong> 60-75 seconds</p>
                                <p><strong>Duration:</strong> 45-60 minutes</p>
                                <p class="mt-2"><strong>Pearl:</strong> The "go-to" paralytic when succinylcholine is contraindicated. Its onset is nearly as fast as succinylcholine at this dose, but its long duration means you must have a solid post-intubation sedation plan ready.</p>
                               </div>`;
                    break;
            }
            detailsContainer.innerHTML = content;
            detailsContainer.scrollIntoView({ behavior: 'smooth', block: 'center' });
        }

        // ============================================================
        // Keyboard accessibility for drill elements (click handling is
        // delegated to assets/course_event_runtime.js via data-on-click)
        // ============================================================
        function bindDrillKeys() {
            document.querySelectorAll('#dose-selfcheck .icon-card').forEach(function (element) {
                if (element.dataset.drillKeyBound === '1') {
                    return;
                }
                element.dataset.drillKeyBound = '1';
                element.addEventListener('keydown', function (event) {
                    if (event.key === 'Enter' || event.key === ' ') {
                        event.preventDefault();
                        element.click();
                    }
                });
            });
        }

        // ============================================================
        // Quick self-check: drug doses (Slide 5)
        // ============================================================
        function revealDose(drug) {
            const node = document.getElementById('dose-reveal-' + drug);
            if (!node) {
                return;
            }
            node.hidden = !node.hidden;
            const card = node.closest('.icon-card');
            if (card) {
                card.classList.toggle('is-revealed', !node.hidden);
                card.style.borderColor = node.hidden ? '' : '#818cf8';
            }
            if (!node.hidden) {
                node.scrollIntoView({ behavior: 'smooth', block: 'nearest' });
            }
        }

        // ============================================================
        // RSI sequence ordering drill (Slide 6)
        // ============================================================
        const RSI_CORRECT_ORDER = ['preparation', 'preoxygenation', 'pretreatment', 'paralysis', 'placement', 'post-intubation'];
        const RSI_STEP_LABELS = {
            preparation: { label: 'Preparation', detail: 'equipment + drugs ready (0 min)' },
            preoxygenation: { label: 'Preoxygenation', detail: 'NRB flush rate 3-5 min (-5 min)' },
            pretreatment: { label: 'Pre-treatment', detail: 'selective physiologic blunting (-3 min)' },
            paralysis: { label: 'Paralysis with Induction', detail: 'induction agent + paralytic (0 sec)' },
            placement: { label: 'Placement & Proof', detail: 'laryngoscopy + waveform capnography (+45 sec)' },
            'post-intubation': { label: 'Post-intubation', detail: 'sedation, analgesia, CXR (+60 sec)' }
        };
        let rsiOrderChosen = [];
        let rsiOrderPool = [];

        function rsiOrderInit() {
            const pool = document.getElementById('rsi-order-pool');
            const sequence = document.getElementById('rsi-order-sequence');
            if (!pool || !sequence) {
                return;
            }
            rsiOrderPool = RSI_CORRECT_ORDER.slice().sort(function () { return Math.random() - 0.5; });
            rsiOrderChosen = [];
            sequence.innerHTML = '<span class="text-gray-400 text-sm">Your sequence appears here — click a step below to add it in order.</span>';
            const feedback = document.getElementById('rsi-order-feedback');
            if (feedback) {
                feedback.innerHTML = '';
            }
            pool.innerHTML = '';
            rsiOrderPool.forEach(function (stepId) {
                const button = document.createElement('button');
                button.type = 'button';
                button.className = 'btn btn-secondary';
                button.textContent = RSI_STEP_LABELS[stepId].label;
                button.addEventListener('click', function () {
                    rsiOrderPick(stepId);
                });
                pool.appendChild(button);
            });
        }

        function rsiOrderPick(stepId) {
            const poolIndex = rsiOrderPool.indexOf(stepId);
            if (poolIndex === -1) {
                return;
            }
            rsiOrderPool.splice(poolIndex, 1);
            rsiOrderChosen.push(stepId);
            rsiOrderRender();
        }

        function rsiOrderUnpick(stepId) {
            const seqIndex = rsiOrderChosen.indexOf(stepId);
            if (seqIndex === -1) {
                return;
            }
            rsiOrderChosen.splice(seqIndex, 1);
            rsiOrderPool.push(stepId);
            rsiOrderRender();
        }

        function rsiOrderRender() {
            const pool = document.getElementById('rsi-order-pool');
            const sequence = document.getElementById('rsi-order-sequence');
            const feedback = document.getElementById('rsi-order-feedback');
            if (pool) {
                pool.innerHTML = '';
                rsiOrderPool.forEach(function (stepId) {
                    const button = document.createElement('button');
                    button.type = 'button';
                    button.className = 'btn btn-secondary';
                    button.textContent = RSI_STEP_LABELS[stepId].label;
                    button.addEventListener('click', function () {
                        rsiOrderPick(stepId);
                    });
                    pool.appendChild(button);
                });
            }
            if (sequence) {
                if (rsiOrderChosen.length === 0) {
                    sequence.innerHTML = '<span class="text-gray-400 text-sm">Your sequence appears here — click a step below to add it in order.</span>';
                } else {
                    sequence.innerHTML = '';
                    rsiOrderChosen.forEach(function (stepId, index) {
                        const chip = document.createElement('button');
                        chip.type = 'button';
                        chip.className = 'inline-flex items-center gap-2 px-3 py-1.5 m-1 rounded-lg bg-indigo-100 border border-indigo-300 text-indigo-800 text-sm font-semibold hover:bg-indigo-200';
                        chip.innerHTML = '<span class="inline-flex items-center justify-center w-5 h-5 rounded-full bg-indigo-600 text-white text-xs">' + (index + 1) + '</span> ' +
                            RSI_STEP_LABELS[stepId].label + ' <small class="text-indigo-500">(' + RSI_STEP_LABELS[stepId].detail + ')</small>';
                        chip.title = 'Click to remove';
                        chip.addEventListener('click', function () {
                            rsiOrderUnpick(stepId);
                        });
                        sequence.appendChild(chip);
                    });
                }
            }
            if (feedback) {
                feedback.innerHTML = '';
            }
        }

        function rsiOrderCheck() {
            const feedback = document.getElementById('rsi-order-feedback');
            if (!feedback) {
                return;
            }
            if (rsiOrderChosen.length < RSI_CORRECT_ORDER.length) {
                feedback.innerHTML = '<div class="p-4 rounded-lg bg-yellow-100 border-l-4 border-yellow-500"><h4 class="font-bold text-yellow-700"><i class="fas fa-circle-info"></i> Incomplete</h4><p class="text-yellow-700 mt-1">Add all six steps before checking.</p></div>';
                feedback.scrollIntoView({ behavior: 'smooth', block: 'nearest' });
                return;
            }
            let wrongIndex = -1;
            for (let i = 0; i < RSI_CORRECT_ORDER.length; i++) {
                if (rsiOrderChosen[i] !== RSI_CORRECT_ORDER[i]) {
                    wrongIndex = i;
                    break;
                }
            }
            if (wrongIndex === -1) {
                feedback.innerHTML = '<div class="p-4 rounded-lg bg-green-100 border-l-4 border-green-500"><h4 class="font-bold text-green-700 flex items-center gap-2"><i class="fas fa-check-circle"></i> Correct Sequence!</h4><p class="text-green-700 mt-1">You built the RSI sequence in the right clinical order. Preparation and preoxygenation always come before drugs.</p></div>';
            } else {
                const expected = RSI_STEP_LABELS[RSI_CORRECT_ORDER[wrongIndex]].label;
                const got = RSI_STEP_LABELS[rsiOrderChosen[wrongIndex]].label;
                feedback.innerHTML = '<div class="p-4 rounded-lg bg-red-100 border-l-4 border-red-500"><h4 class="font-bold text-red-700"><i class="fas fa-times-circle"></i> Not Quite</h4><p class="text-red-700 mt-1">Step ' + (wrongIndex + 1) + ' should be <strong>' + expected + '</strong>, not <strong>' + got + '</strong>. Click chips in the sequence to remove them and try again.</p></div>';
            }
            feedback.scrollIntoView({ behavior: 'smooth', block: 'nearest' });
        }

        function rsiOrderReset() {
            rsiOrderInit();
        }

        // ============================================================
        // Failed airway decision drill (Slide 7)
        // ============================================================
        const FAILED_AIRWAY_ANSWERS = [
            {
                correct: false,
                title: 'Repeated laryngoscopy with a different blade',
                detail: 'Repeated attempts with the same failed plan waste the oxygen reserve. Optimize oxygen delivery first; if the view was poor, only one further attempt with a changed operator or device is acceptable.'
            },
            {
                correct: true,
                title: 'Supraglottic rescue oxygenation',
                detail: 'Correct — this is Plan B. Once intubation has failed, the goal shifts from intubation to oxygenation. Place the i-gel and ventilate immediately; it is a highly effective rescue strategy and buys time to plan the next step.'
            },
            {
                correct: false,
                title: 'Immediate surgical cricothyrotomy',
                detail: 'Surgical cricothyrotomy (Plan D) is for CICO — cannot intubate AND cannot oxygenate after supraglottic rescue. It is premature while a supraglottic airway is available and ventilation may still be rescued.'
            },
            {
                correct: false,
                title: 'Wake the patient and abort',
                detail: 'Aborting is only reasonable if the patient can be safely woken. With falling SpO₂ and a difficult BVM, delayed oxygenation is the danger — rescue oxygenation and escalation are the priority.'
            }
        ];

        function failedAirwayAnswer(selectedIndex) {
            const allOptions = Array.from(document.querySelectorAll('#slide7 .quiz-option, .slide.active .quiz-option'));
            const feedback = document.getElementById('failed-airway-feedback');
            if (!feedback) {
                return;
            }
            const activeOptions = allOptions.length > 0 ? allOptions : Array.from(document.querySelectorAll('.quiz-option'));
            activeOptions.forEach(function (option) {
                option.classList.add('disabled');
                option.removeAttribute('tabindex');
            });
            const answer = FAILED_AIRWAY_ANSWERS[selectedIndex];
            const chosen = activeOptions[selectedIndex];
            if (chosen) {
                chosen.classList.add('selected');
                chosen.classList.add(answer.correct ? 'correct' : 'incorrect');
            }
            activeOptions.forEach(function (option, index) {
                if (index !== selectedIndex && FAILED_AIRWAY_ANSWERS[index] && FAILED_AIRWAY_ANSWERS[index].correct) {
                    option.classList.add('selected', 'correct');
                }
            });
            const icon = answer.correct ? 'fa-check-circle' : 'fa-times-circle';
            const color = answer.correct ? 'green' : 'red';
            feedback.innerHTML = '<div class="p-4 rounded-lg bg-' + color + '-100 border-l-4 border-' + color + '-500"><h4 class="font-bold text-' + color + '-700 flex items-center gap-2"><i class="fas ' + icon + '"></i> ' +
                (answer.correct ? 'Correct' : 'Not the best move') + ': ' + answer.title + '</h4><p class="text-' + color + '-700 mt-1">' + answer.detail + '</p></div>';
            feedback.scrollIntoView({ behavior: 'smooth', block: 'nearest' });
        }

        function selectQuizAnswer(element, selectedIndex, questionNumber) {
            const options = element.parentNode.querySelectorAll('.quiz-option');
            const correctAnswers = [2, 2, 1, 1, 1]; // Correct answers for questions 1-5 (0-indexed: C, C, B, B, B)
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

        function handleCourseCompletion() {
            // Get course ID from PHP variable
            let courseId = <?php echo (int) ($course_id ?? 0); ?>;
            const csrfToken = '<?php echo htmlspecialchars($_SESSION['csrf_token'] ?? '', ENT_QUOTES); ?>';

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



        function startQuiz() {
            // Navigate to first quiz slide (slide 23)
            showSlide(23);
        }

        function closeAuthorBox() {
            document.getElementById('author-box').style.display = 'none';
        }

        function showCopyrightInfo() {
            alert('© 2026 Emergency Medicine Education Platform\n\nAll content is for educational purposes only and is not intended as medical advice.\n\nCreated by AAliMD 🇸🇦\n\nReferences and guidelines cited are current as of 2026.');
        }

        function resetPresentation() {
            const detailsContainer = document.getElementById('details');
            if (detailsContainer) detailsContainer.innerHTML = '';
            const detailsRsiContainer = document.getElementById('details-rsi');
            if (detailsRsiContainer) detailsRsiContainer.innerHTML = '';
            const drugDetailsContainer = document.getElementById('drug-details');
            if (drugDetailsContainer) drugDetailsContainer.innerHTML = '';
            const authorBox = document.getElementById('author-box');
            if (authorBox) authorBox.style.display = 'flex';
            document.querySelectorAll('#dose-selfcheck [hidden]').forEach(function (node) { node.hidden = true; });
            const doseCards = document.querySelectorAll('#dose-selfcheck .icon-card');
            doseCards.forEach(function (card) { card.classList.remove('is-revealed'); });
            document.querySelectorAll('#slide7 .quiz-option').forEach(function (option) {
                option.classList.remove('selected', 'correct', 'incorrect', 'disabled');
                option.setAttribute('tabindex', '0');
            });
            const failedFeedback = document.getElementById('failed-airway-feedback');
            if (failedFeedback) failedFeedback.innerHTML = '';
            rsiOrderInit();
            showSlide(1);
        }

        // Initialize course on page load and restore theme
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

            // Bind drill keyboard support (data-on-click itself is handled
            // by assets/course_event_runtime.js)
            bindDrillKeys();
            // Seed the RSI sequence drill
            rsiOrderInit();

            if (!window.EDU_SHELL_COURSE) {
                showSlide(1);
            }
        });

        // Copy protection - single event listener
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
    <li style="margin:0.35rem 0;"><a href="https://pubmed.ncbi.nlm.nih.gov/25979680/" target="_blank" rel="noopener noreferrer" style="color:#1d4ed8;text-decoration:underline;">Difficult Airway Society 2015 guidelines for management of unanticipated difficult intubation in adults</a></li>
    <li style="margin:0.35rem 0;"><a href="https://cpr.heart.org/en/resuscitation-science/cpr-and-ecc-guidelines" target="_blank" rel="noopener noreferrer" style="color:#1d4ed8;text-decoration:underline;">AHA / ACLS airway support principles within cardiac arrest algorithms (2025 CPR & ECC hub)</a></li>
    <li style="margin:0.35rem 0;"><a href="https://pubmed.ncbi.nlm.nih.gov/25979680/" target="_blank" rel="noopener noreferrer" style="color:#1d4ed8;text-decoration:underline;">Emergency RSI pharmacology (etomidate ~0.3 mg/kg; ketamine ~1–2 mg/kg) — standard EM dosing ranges; confirm local protocol</a></li>
    <li style="margin:0.35rem 0;"><a href="https://pubmed.ncbi.nlm.nih.gov/28435671/" target="_blank" rel="noopener noreferrer" style="color:#1d4ed8;text-decoration:underline;">Vortex approach / emergency front-of-neck access concepts</a></li>
  </ul>
  <p style="font-size:0.75rem;color:#64748b;margin:0.75rem 0 0 0;">Evidence trail last reviewed: 2026-07 (portfolio quality pass). Educational content — not a substitute for clinical judgment.</p>
</section>

</body>

</html>
