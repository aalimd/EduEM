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
$courseTitle = 'Emergency Cyanosis Management';
$courseSubtitle = 'Clinical Assessment & Management';
$courseId = (int) ($course_id ?? 0);
$authorName = 'AAliMD';
$courseYear = '2026';
$totalSlides = 26;
$estimatedMinutes = 22;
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
    error_log('Cyanosis bookmark init failed: ' . $e->getMessage());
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
            background: var(--primary);
            width: 0%;
            transition: width 0.3s;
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
            --primary: #2563eb;
            --secondary: #4338ca;
            --success: #22c55e;
            --warning: #f59e0b;
            --info: #06b6d4;
            --light: #fefefe;
            --dark: #0f172a;
            --accent: #7c3aed;
            --danger: #ef4444;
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
            background: linear-gradient(135deg, #0f172a, #0369a1);
        }

        :is(html[data-theme="dark"], html.dark-mode, body.dark-mode, .dark-mode) h1,
        :is(html[data-theme="dark"], html.dark-mode, body.dark-mode, .dark-mode) h2,
        :is(html[data-theme="dark"], html.dark-mode, body.dark-mode, .dark-mode) h3,
        :is(html[data-theme="dark"], html.dark-mode, body.dark-mode, .dark-mode) h4,
        :is(html[data-theme="dark"], html.dark-mode, body.dark-mode, .dark-mode) h5,
        :is(html[data-theme="dark"], html.dark-mode, body.dark-mode, .dark-mode) h6,
        :is(html[data-theme="dark"], html.dark-mode, body.dark-mode, .dark-mode) p {
            color: #f8fafc !important;
        }

        :is(html[data-theme="dark"], html.dark-mode, body.dark-mode, .dark-mode) .icon-card,
        :is(html[data-theme="dark"], html.dark-mode, body.dark-mode, .dark-mode) .quiz-option,
        :is(html[data-theme="dark"], html.dark-mode, body.dark-mode, .dark-mode) .interactive-card,
        :is(html[data-theme="dark"], html.dark-mode, body.dark-mode, .dark-mode) .team-member,
        :is(html[data-theme="dark"], html.dark-mode, body.dark-mode, .dark-mode) .stat-item,
        :is(html[data-theme="dark"], html.dark-mode, body.dark-mode, .dark-mode) .flow-step,
        :is(html[data-theme="dark"], html.dark-mode, body.dark-mode, .dark-mode) .timeline-content,
        :is(html[data-theme="dark"], html.dark-mode, body.dark-mode, .dark-mode) .card-detail-panel {
            background-color: #334155 !important;
            border-color: #475569 !important;
            color: #f8fafc !important;
        }

        :is(html[data-theme="dark"], html.dark-mode, body.dark-mode, .dark-mode) .stat-description,
        :is(html[data-theme="dark"], html.dark-mode, body.dark-mode, .dark-mode) .team-member span {
            color: #cbd5e1 !important;
        }

        :is(html[data-theme="dark"], html.dark-mode, body.dark-mode, .dark-mode) .text-gray-600,
        :is(html[data-theme="dark"], html.dark-mode, body.dark-mode, .dark-mode) .text-gray-700,
        :is(html[data-theme="dark"], html.dark-mode, body.dark-mode, .dark-mode) .text-gray-800,
        :is(html[data-theme="dark"], html.dark-mode, body.dark-mode, .dark-mode) .text-gray-500 {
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
        :is(html[data-theme="dark"], html.dark-mode, body.dark-mode, .dark-mode) .bg-red-100,
        :is(html[data-theme="dark"], html.dark-mode, body.dark-mode, .dark-mode) .detail-content,
        :is(html[data-theme="dark"], html.dark-mode, body.dark-mode, .dark-mode) .timeline-content {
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
        :is(html[data-theme="dark"], html.dark-mode, body.dark-mode, .dark-mode) .quiz-option:hover,
        :is(html[data-theme="dark"], html.dark-mode, body.dark-mode, .dark-mode) .interactive-card:hover {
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

        body[data-course-shell] {
            background:
                radial-gradient(circle at top left, rgba(37, 99, 235, 0.14), transparent 30%),
                radial-gradient(circle at top right, rgba(124, 58, 237, 0.12), transparent 28%),
                linear-gradient(180deg, #eaf2ff 0%, #f8fbff 24%, #f7f9fc 100%);
        }

        body[data-course-shell]:is(html[data-theme="dark"], html.dark-mode, body.dark-mode, .dark-mode) {
            background:
                radial-gradient(circle at top left, rgba(37, 99, 235, 0.2), transparent 30%),
                radial-gradient(circle at top right, rgba(124, 58, 237, 0.18), transparent 26%),
                linear-gradient(180deg, #0b1220 0%, #111827 100%);
        }

        body[data-course-shell] .course-shell-drawer__title,
        body[data-course-shell] .course-shell-topbar__title {
            letter-spacing: -0.02em;
        }

        body[data-course-shell] .course-shell-chip i,
        body[data-course-shell] .course-shell-drawer__item-kind {
            color: var(--primary);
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
            background: rgba(255, 255, 255, 0.96);
            border-radius: 22px;
            box-shadow: 0 22px 48px rgba(37, 99, 235, 0.08), 0 16px 32px rgba(15, 23, 42, 0.08);
            border: 1px solid rgba(191, 219, 254, 0.6);
            overflow: hidden;
        }

        .header {
            background:
                linear-gradient(140deg, rgba(15, 23, 42, 0.18), rgba(15, 23, 42, 0.04)),
                linear-gradient(135deg, var(--primary), var(--secondary));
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
            background: linear-gradient(180deg, rgba(255, 255, 255, 0.98), rgba(239, 246, 255, 0.95));
            border-radius: 18px;
            padding: 1.5rem;
            text-align: center;
            transition: transform 0.3s ease, box-shadow 0.3s ease, border-color 0.3s ease, background 0.3s ease;
            cursor: pointer;
            border: 1px solid rgba(147, 197, 253, 0.7);
        }

        .icon-card:hover {
            box-shadow: 0 18px 28px rgba(37, 99, 235, 0.16);
            border-color: rgba(37, 99, 235, 0.6);
            transform: translateY(-4px);
            background: linear-gradient(180deg, rgba(255, 255, 255, 1), rgba(224, 231, 255, 0.96));
        }

        .icon-card i {
            font-size: 3rem;
            margin-bottom: 1rem;
            transition: color 0.3s ease, transform 0.3s ease;
        }

        .icon-card:hover i {
            color: var(--accent);
            transform: scale(1.1);
        }

        .icon-card.is-active {
            border-color: rgba(124, 58, 237, 0.75);
            box-shadow: 0 20px 36px rgba(124, 58, 237, 0.16);
            background: linear-gradient(180deg, rgba(255, 255, 255, 1), rgba(238, 242, 255, 0.98));
        }

        .overview-detail-panel {
            margin-top: 1.75rem;
        }

        .overview-detail-card {
            background: linear-gradient(140deg, rgba(15, 23, 42, 0.96), rgba(30, 41, 59, 0.94));
            color: #e5eefb;
            border-radius: 18px;
            border: 1px solid rgba(96, 165, 250, 0.3);
            padding: 1.4rem 1.5rem;
            box-shadow: 0 22px 44px rgba(15, 23, 42, 0.22);
        }

        .overview-detail-card h3 {
            color: #ffffff;
            font-size: 1.1rem;
            font-weight: 700;
            margin-bottom: 0.65rem;
        }

        .overview-detail-card p {
            color: #cbd5e1;
            margin-bottom: 0.85rem;
        }

        .overview-detail-card ul {
            margin: 0;
            padding-left: 1rem;
            color: #dbeafe;
        }

        .overview-detail-card li + li {
            margin-top: 0.35rem;
        }

        .clinical-flag-list {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(190px, 1fr));
            gap: 0.9rem;
            margin-top: 1rem;
        }

        .clinical-flag {
            border-radius: 16px;
            border: 1px solid rgba(148, 163, 184, 0.28);
            padding: 1rem 1.1rem;
            background: linear-gradient(180deg, rgba(255, 255, 255, 0.96), rgba(248, 250, 252, 0.96));
            box-shadow: 0 12px 24px rgba(15, 23, 42, 0.06);
        }

        .clinical-flag strong {
            display: block;
            margin-bottom: 0.35rem;
            color: var(--dark);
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
            box-shadow: 0 4px 12px rgba(14, 165, 233, 0.4);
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
            box-shadow: 0 4px 12px rgba(14, 165, 233, 0.4);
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
            box-shadow: 0 4px 12px rgba(14, 165, 233, 0.4);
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


        @keyframes pulse {

            0%,
            100% {
                transform: scale(1);
            }

            50% {
                transform: scale(1.1);
            }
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

        :is(html[data-theme="dark"], html.dark-mode, body.dark-mode, .dark-mode) .overview-detail-card {
            background: linear-gradient(140deg, rgba(2, 6, 23, 0.96), rgba(15, 23, 42, 0.94));
            border-color: rgba(96, 165, 250, 0.24);
        }

        :is(html[data-theme="dark"], html.dark-mode, body.dark-mode, .dark-mode) .clinical-flag {
            background: rgba(15, 23, 42, 0.9);
            border-color: rgba(71, 85, 105, 0.8);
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
                <p>A Critical Finding in Emergency Medicine | 2026 Update</p>
            </div>
            <div class="content">
                <h2 class="section-title">Blue is Never Normal: The Cyanotic Patient</h2>
                <p class="text-lg text-gray-600 mb-6">Cyanosis is a medical emergency representing severe hypoxemia or
                    poor tissue perfusion. In the ED, it demands immediate assessment and intervention. Time is tissue -
                    act fast, think critically, save lives.</p>
                <div class="icon-container">
                    <div class="icon-card" data-overview-trigger="central" data-on-click="showCyanosisOverview('central', this)">
                        <i class="fas fa-brain text-red-500"></i>
                        <h3 class="font-bold text-xl mb-2">Central Cyanosis</h3>
                        <p>Pulmonary/cardiac origin</p>
                        <ul class="text-sm text-gray-600 mt-2">
                            <li>• Respiratory failure</li>
                            <li>• Cardiac emergencies</li>
                            <li>• Vascular obstruction</li>
                            <li>• Dyshemoglobinemia</li>
                            <li>• Methemoglobinemia</li>
                        </ul>
                    </div>
                    <div class="icon-card" data-overview-trigger="peripheral" data-on-click="showCyanosisOverview('peripheral', this)">
                        <i class="fas fa-hand-paper text-blue-500"></i>
                        <h3 class="font-bold text-xl mb-2">Peripheral Cyanosis</h3>
                        <p>Circulatory compromise</p>
                        <ul class="text-sm text-gray-600 mt-2">
                            <li>• Cold exposure</li>
                            <li>• Hypovolemic shock</li>
                            <li>• Vascular disease</li>
                            <li>• Raynaud's phenomenon</li>
                        </ul>
                    </div>
                    <div class="icon-card" data-overview-trigger="approach" data-on-click="showCyanosisOverview('approach', this)">
                        <i class="fas fa-exclamation-triangle text-purple-500"></i>
                        <h3 class="font-bold text-xl mb-2">ABCDE Approach</h3>
                        <p>Immediate stabilization</p>
                        <ul class="text-sm text-gray-600 mt-2">
                            <li>• Airway & Oxygen</li>
                            <li>• Breathing & Ventilation</li>
                            <li>• Circulation & Perfusion</li>
                            <li>• Disability & GCS</li>
                            <li>• Exposure & Exam</li>
                        </ul>
                    </div>
                </div>
                <div class="overview-detail-panel" id="cyanosis-overview-details" aria-live="polite">
                    <div class="overview-detail-card">
                        <h3>Tap a triage lens before you move on</h3>
                        <p>Use the cards above as a quick bedside sorter. The goal is to decide whether the patient is failing oxygenation, circulation, or both.</p>
                        <div class="clinical-flag-list">
                            <div class="clinical-flag">
                                <strong>Start with the mouth</strong>
                                Tongue and lips help separate central from peripheral cyanosis fast.
                            </div>
                            <div class="clinical-flag">
                                <strong>Check the saturation story</strong>
                                A low pulse ox with a normal PaO2 should push dyshemoglobinemia higher on the list.
                            </div>
                            <div class="clinical-flag">
                                <strong>Reassess after first therapy</strong>
                                Cyanosis that does not improve after oxygen needs a deeper search for shock, shunt, or hemoglobin trouble.
                            </div>
                        </div>
                    </div>
                </div>
                <div class="text-center mt-8">
                    <button class="btn" data-on-click="nextSlide()">Start Emergency Assessment <i
                            class="fas fa-arrow-right"></i></button>
                </div>
            </div>
        </div>
    </div>

    <!-- Slide 2: Pathophysiology -->
    <div class="slide" id="slide2">
        <div class="container">
            <div class="header">
                <h1>Pathophysiology of Cyanosis</h1>
                <p>Understanding the Blue Patient</p>
            </div>
            <div class="content">
                <h2 class="section-title">Why Patients Turn Blue</h2>
                <div class="grid grid-cols-2 gap-6">
                    <div class="bg-blue-50 p-6 rounded-lg">
                        <h3 class="font-bold text-xl mb-3 text-blue-800"><i class="fas fa-lungs mr-2"></i>Hypoxemia (Low
                            Blood Oxygen)</h3>
                        <div class="space-y-3">
                            <div class="text-center">
                                <div class="inline-block bg-white p-4 rounded-lg shadow-sm mb-2">
                                    <i class="fas fa-wind text-blue-500 text-2xl"></i>
                                    <p class="text-sm font-medium">Respiratory Failure</p>
                                    <p class="text-xs text-gray-600">↓</p>
                                </div>
                                <div class="inline-block bg-white p-4 rounded-lg shadow-sm mb-2">
                                    <i class="fas fa-heart text-red-500 text-2xl"></i>
                                    <p class="text-sm font-medium">Cardiac Output</p>
                                    <p class="text-xs text-gray-600">↓</p>
                                </div>
                                <div class="inline-block bg-white p-4 rounded-lg shadow-sm">
                                    <i class="fas fa-tint text-green-500 text-2xl"></i>
                                    <p class="text-sm font-medium">Tissue Perfusion</p>
                                </div>
                            </div>
                            <p class="text-sm text-gray-700 mt-4">Hypoxemia leads to reduced oxygen delivery through the
                                respiratory-cardiac-perfusion pathway.</p>
                        </div>
                    </div>
                    <div class="bg-red-50 p-6 rounded-lg border-l-4 border-red-500">
                        <h3 class="font-bold text-xl mb-3 text-red-800"><i class="fas fa-microscope mr-2"></i>Hemoglobin
                            & Oxygen Delivery</h3>
                        <ul class="space-y-2">
                            <li><strong>• Normal SaO2:</strong> 97% arterial oxygen saturation</li>
                            <li><strong>• Cyanosis threshold:</strong> 5g/dL deoxygenated hemoglobin</li>
                            <li><strong>• Critical anemia:</strong> Hb &lt;5-6 g/dL overwhelms compensation</li>
                            <li><strong>• Clinical pearl:</strong> Anemic patients may not show cyanosis despite severe
                                hypoxemia</li>
                        </ul>
                    </div>
                </div>
                <div class="highlight-box mt-6">
                    <h3 class="font-bold text-lg"><i class="fas fa-lightbulb"></i> Clinical Pearl</h3>
                    <p>Cyanosis becomes clinically apparent when 4-5g/dL of hemoglobin is deoxygenated. Anemic patients
                        may not show cyanosis despite severe hypoxemia, while polycythemic patients show it with minimal
                        desaturation.</p>
                </div>
                <div class="nav-buttons">
                    <button class="btn btn-secondary" data-on-click="prevSlide()"><i class="fas fa-arrow-left"></i>
                        Previous</button>
                    <button class="btn" data-on-click="nextSlide()">Next <i class="fas fa-arrow-right"></i></button>
                </div>
            </div>
        </div>
    </div>

    <!-- Slide 3: Physical Examination -->
    <div class="slide" id="slide3">
        <div class="container">
            <div class="header">
                <h1>Physical Examination</h1>
                <p>Systematic Cyanosis Assessment</p>
            </div>
            <div class="content">
                <h2 class="section-title">Finding the Source of Cyanosis</h2>
                <div class="grid grid-cols-2 gap-6">
                    <div class="bg-red-50 p-6 rounded-lg border-l-4 border-red-500">
                        <h3 class="font-bold text-xl mb-3 text-red-800"><i class="fas fa-lungs mr-2"></i>Respiratory
                            Assessment</h3>
                        <ul class="space-y-2">
                            <li><strong>• Respiratory rate:</strong> Tachypnea (>20/min) suggests hypoxia</li>
                            <li><strong>• Work of breathing:</strong> Accessory muscle use, nasal flaring</li>
                            <li><strong>• Breath sounds:</strong> Crackles (pulmonary edema), wheezes (asthma),
                                diminished (PTX)</li>
                            <li><strong>• Chest expansion:</strong> Asymmetrical in pneumothorax</li>
                            <li><strong>• Oxygen saturation:</strong> Pulse oximetry (limitations in shock)</li>
                        </ul>
                    </div>
                    <div class="bg-blue-50 p-6 rounded-lg">
                        <h3 class="font-bold text-xl mb-3 text-blue-800"><i class="fas fa-heart mr-2"></i>Cardiovascular
                            Assessment</h3>
                        <ul class="space-y-2">
                            <li><strong>• Heart rate & rhythm:</strong> Tachycardia, arrhythmias</li>
                            <li><strong>• Blood pressure:</strong> Hypotension suggests shock</li>
                            <li><strong>• JVP:</strong> Elevated in cardiac tamponade, RV failure</li>
                            <li><strong>• Heart sounds:</strong> Muffled (tamponade), murmurs</li>
                            <li><strong>• Peripheral pulses:</strong> Weak/absent in shock</li>
                        </ul>
                    </div>
                </div>
                <div class="highlight-box mt-6">
                    <h3 class="font-bold text-lg"><i class="fas fa-stethoscope"></i> Key Physical Findings</h3>
                    <p>Look for tracheal deviation (PTX), JVD (tamponade/cardiac failure), asymmetric chest expansion,
                        and skin temperature. Central cyanosis affects tongue/mucosa, peripheral affects extremities.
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

    <!-- Slide 4: Diagnostic Workup -->
    <div class="slide" id="slide4">
        <div class="container">
            <div class="header">
                <h1>Diagnostic Workup</h1>
                <p>Targeted Testing in Cyanosis</p>
            </div>
            <div class="content">
                <h2 class="section-title">Emergency Department Investigations</h2>
                <div class="grid grid-cols-2 gap-6">
                    <div class="bg-blue-50 p-6 rounded-lg">
                        <h3 class="font-bold text-xl mb-3 text-blue-800"><i class="fas fa-vial mr-2"></i>Immediate Labs
                        </h3>
                        <ul class="space-y-2">
                            <li><strong>• ABG:</strong> pO2, pCO2, acid-base status, lactate</li>
                            <li><strong>• CBC:</strong> Anemia, infection</li>
                            <li><strong>• Troponin:</strong> Cardiac ischemia</li>
                            <li><strong>• BNP:</strong> Heart failure</li>
                            <li><strong>• Co-oximetry:</strong> Methemoglobinemia, carboxyhemoglobin</li>
                        </ul>
                    </div>
                    <div class="bg-green-50 p-6 rounded-lg">
                        <h3 class="font-bold text-xl mb-3 text-green-800"><i class="fas fa-x-ray mr-2"></i>Imaging
                            Priority</h3>
                        <ul class="space-y-2">
                            <li><strong>• CXR:</strong> Pneumonia, PTX, pulmonary edema</li>
                            <li><strong>• ECG:</strong> Arrhythmias, ischemia, tamponade</li>
                            <li><strong>• Bedside ultrasound:</strong> Cardiac tamponade, DVT</li>
                            <li><strong>• CT pulmonary angiogram:</strong> If PE suspected</li>
                            <li><strong>• Echocardiogram:</strong> Cardiac function assessment</li>
                        </ul>
                    </div>
                </div>
                <div class="highlight-box mt-6">
                    <h3 class="font-bold text-lg"><i class="fas fa-clock"></i> Timing is Critical</h3>
                    <p>Don't delay treatment for extensive testing. Start with ABCs, oxygen, and immediate diagnostics.
                        Advanced imaging should not delay life-saving interventions.</p>
                </div>
                <div class="nav-buttons">
                    <button class="btn btn-secondary" data-on-click="prevSlide()"><i class="fas fa-arrow-left"></i>
                        Previous</button>
                    <button class="btn" data-on-click="nextSlide()">Next <i class="fas fa-arrow-right"></i></button>
                </div>
            </div>
        </div>
    </div>

    <!-- Slide 5: Emergency Management -->
    <div class="slide" id="slide5">
        <div class="container">
            <div class="header">
                <h1>Emergency Management</h1>
                <p>ABCDE + Specific Interventions</p>
            </div>
            <div class="content">
                <h2 class="section-title">Stabilization Priorities</h2>
                <div class="grid grid-cols-2 gap-6">
                    <div class="bg-red-50 p-6 rounded-lg border-l-4 border-red-500">
                        <h3 class="font-bold text-xl mb-3 text-red-800"><i class="fas fa-ambulance mr-2"></i>Immediate
                            Actions</h3>
                        <ul class="space-y-2">
                            <li><strong>• High-flow oxygen:</strong> Non-rebreather mask (15 L/min)</li>
                            <li><strong>• Airway management:</strong> If unable to protect airway</li>
                            <li><strong>• IV access:</strong> Large bore for fluid/medications</li>
                            <li><strong>• Cardiac monitor:</strong> Continuous ECG monitoring</li>
                            <li><strong>• Vital signs:</strong> Frequent reassessment</li>
                        </ul>
                    </div>
                    <div class="bg-blue-50 p-6 rounded-lg">
                        <h3 class="font-bold text-xl mb-3 text-blue-800"><i class="fas fa-pills mr-2"></i>Specific
                            Treatments</h3>
                        <ul class="space-y-2">
                            <li><strong>• Oxygen therapy:</strong> Start high if critically ill, then titrate to the safest clinical target rather than one universal number</li>
                            <li><strong>• Ventilation support:</strong> NIPPV for COPD/asthma, intubation if needed</li>
                            <li><strong>• Circulatory support:</strong> IV fluids, vasopressors, pericardiocentesis</li>
                            <li><strong>• PE therapy:</strong> Anticoagulation after risk assessment unless unstable PE prompts reperfusion discussion immediately</li>
                            <li><strong>• Methylene blue:</strong> For significant methemoglobinemia, with caution or alternatives in G6PD deficiency</li>
                        </ul>
                    </div>
                </div>
                <div class="highlight-box mt-6">
                    <h3 class="font-bold text-lg"><i class="fas fa-brain"></i> Remember</h3>
                    <p>Cyanosis is a sign of severe underlying pathology. Treat the cause while supporting oxygenation
                        and perfusion. Most adults can be titrated once stabilized, while patients with chronic hypercapnia often need a lower saturation target such as 88-92%.</p>
                </div>
                <div class="nav-buttons">
                    <button class="btn btn-secondary" data-on-click="prevSlide()"><i class="fas fa-arrow-left"></i>
                        Previous</button>
                    <button class="btn" data-on-click="nextSlide()">Next <i class="fas fa-arrow-right"></i></button>
                </div>
            </div>
        </div>
    </div>

    <!-- Slide 6: Respiratory Failure -->
    <div class="slide" id="slide6">
        <div class="container">
            <div class="header">
                <h1>Respiratory Failure</h1>
                <p>Leading Cause of Central Cyanosis</p>
            </div>
            <div class="content">
                <h2 class="section-title">Acute Respiratory Emergencies</h2>
                <div class="grid grid-cols-2 gap-6">
                    <div class="bg-red-50 p-6 rounded-lg border-l-4 border-red-500">
                        <h3 class="font-bold text-xl mb-3 text-red-800"><i class="fas fa-lungs-virus mr-2"></i>Pneumonia
                            & ARDS</h3>
                        <ul class="space-y-2">
                            <li><strong>• Presentation:</strong> Fever, cough, dyspnea, cyanosis</li>
                            <li><strong>• CXR:</strong> Infiltrates, consolidation</li>
                            <li><strong>• ABG:</strong> Hypoxemia, respiratory alkalosis</li>
                            <li><strong>• Treatment:</strong> Antibiotics, oxygen, ventilation</li>
                            <li><strong>• Complications:</strong> Sepsis, respiratory failure</li>
                        </ul>
                    </div>
                    <div class="bg-blue-50 p-6 rounded-lg">
                        <h3 class="font-bold text-xl mb-3 text-blue-800"><i class="fas fa-wind mr-2"></i>COPD
                            Exacerbation</h3>
                        <ul class="space-y-2">
                            <li><strong>• Presentation:</strong> Increased dyspnea, cyanosis, accessory muscle use</li>
                            <li><strong>• PEF/Spirometry:</strong> Reduced FEV1</li>
                            <li><strong>• ABG:</strong> CO2 retention, hypoxemia</li>
                            <li><strong>• Treatment:</strong> Bronchodilators, steroids, NIPPV</li>
                            <li><strong>• Avoid:</strong> Excessive oxygen in CO2 retainers</li>
                        </ul>
                    </div>
                </div>
                <div class="highlight-box mt-6">
                    <h3 class="font-bold text-lg"><i class="fas fa-exclamation-triangle"></i> Emergency Airway</h3>
                    <p>In severe respiratory failure with cyanosis, intubation may be required. Use RSI with appropriate
                        sedation and paralysis. Have difficult airway equipment available.</p>
                </div>
                <div class="nav-buttons">
                    <button class="btn btn-secondary" data-on-click="prevSlide()"><i class="fas fa-arrow-left"></i>
                        Previous</button>
                    <button class="btn" data-on-click="nextSlide()">Next <i class="fas fa-arrow-right"></i></button>
                </div>
            </div>
        </div>
    </div>

    <!-- Slide 7: Cardiac Emergencies -->
    <div class="slide" id="slide7">
        <div class="container">
            <div class="header">
                <h1>Cardiac Emergencies</h1>
                <p>Cyanosis in Cardiac Failure</p>
            </div>
            <div class="content">
                <h2 class="section-title">Cardiogenic Shock & Cardiac Tamponade</h2>
                <div class="grid grid-cols-2 gap-6">
                    <div class="bg-red-50 p-6 rounded-lg border-l-4 border-red-500">
                        <h3 class="font-bold text-xl mb-3 text-red-800"><i
                                class="fas fa-heart-broken mr-2"></i>Cardiogenic Shock</h3>
                        <ul class="space-y-2">
                            <li><strong>• Presentation:</strong> Hypotension, tachycardia, cyanosis, altered mental
                                status</li>
                            <li><strong>• ECG:</strong> STEMI, arrhythmias, conduction abnormalities</li>
                            <li><strong>• Echo:</strong> Reduced ejection fraction, wall motion abnormalities</li>
                            <li><strong>• Treatment:</strong> Inotropes, vasopressors, mechanical support</li>
                            <li><strong>• Prognosis:</strong> Mortality 40-50% despite treatment</li>
                        </ul>
                    </div>
                    <div class="bg-blue-50 p-6 rounded-lg">
                        <h3 class="font-bold text-xl mb-3 text-blue-800"><i class="fas fa-compress-alt mr-2"></i>Cardiac
                            Tamponade</h3>
                        <ul class="space-y-2">
                            <li><strong>• Presentation:</strong> Hypotension, JVD, cyanosis, pulsus paradoxus</li>
                            <li><strong>• ECG:</strong> Low voltage, electrical alternans</li>
                            <li><strong>• Echo:</strong> Pericardial effusion with RV collapse</li>
                            <li><strong>• Treatment:</strong> Emergency pericardiocentesis</li>
                            <li><strong>• Causes:</strong> Malignancy, infection, trauma, idiopathic</li>
                        </ul>
                    </div>
                </div>
                <div class="highlight-box mt-6">
                    <h3 class="font-bold text-lg"><i class="fas fa-stethoscope"></i> Beck's Triad</h3>
                    <p>Classic triad of cardiac tamponade: Hypotension, JVD, and muffled heart sounds. Cyanosis may be
                        present in severe cases. Don't wait for all three signs - suspect and confirm with echo.</p>
                </div>
                <div class="nav-buttons">
                    <button class="btn btn-secondary" data-on-click="prevSlide()"><i class="fas fa-arrow-left"></i>
                        Previous</button>
                    <button class="btn" data-on-click="nextSlide()">Next <i class="fas fa-arrow-right"></i></button>
                </div>
            </div>
        </div>
    </div>

    <!-- Slide 8: Pulmonary Embolism -->
    <div class="slide" id="slide8">
        <div class="container">
            <div class="header">
                <h1>Pulmonary Embolism</h1>
                <p>Massive PE & Cyanosis</p>
            </div>
            <div class="content">
                <h2 class="section-title">The Great Masquerader</h2>
                <div class="grid grid-cols-2 gap-6">
                    <div class="bg-red-50 p-6 rounded-lg border-l-4 border-red-500">
                        <h3 class="font-bold text-xl mb-3 text-red-800"><i class="fas fa-lungs mr-2"></i>Massive PE
                            Presentation</h3>
                        <ul class="space-y-2">
                            <li><strong>• Sudden onset dyspnea:</strong> Severe respiratory distress</li>
                            <li><strong>• Cyanosis:</strong> Central cyanosis from V/Q mismatch</li>
                            <li><strong>• Hypotension:</strong> Systolic BP &lt;90 mmHg</li>
                            <li><strong>• Tachycardia:</strong> Compensatory response</li>
                            <li><strong>• RV strain:</strong> JVD, P pulmonale on ECG</li>
                        </ul>
                    </div>
                    <div class="bg-blue-50 p-6 rounded-lg">
                        <h3 class="font-bold text-xl mb-3 text-blue-800"><i class="fas fa-syringe mr-2"></i>Management
                        </h3>
                        <ul class="space-y-2">
                            <li><strong>• Oxygen:</strong> High-flow supplementation</li>
                            <li><strong>• Anticoagulation:</strong> Begin when PE probability is high and bleeding risk is acceptable; do not delay reperfusion planning in shock</li>
                            <li><strong>• Thrombolytics:</strong> Alteplase if massive PE with shock</li>
                            <li><strong>• Vasopressors:</strong> Norepinephrine for hypotension</li>
                            <li><strong>• Thrombectomy:</strong> Surgical or catheter-based if available</li>
                        </ul>
                    </div>
                </div>
                <div class="highlight-box mt-6">
                    <h3 class="font-bold text-lg"><i class="fas fa-exclamation-triangle"></i> Submassive vs Massive</h3>
                    <p>Massive PE presents with shock and cyanosis. Submassive PE has RV strain but normal BP. Both
                        require anticoagulation, but massive PE may need thrombolytics or embolectomy.</p>
                </div>
                <div class="nav-buttons">
                    <button class="btn btn-secondary" data-on-click="prevSlide()"><i class="fas fa-arrow-left"></i>
                        Previous</button>
                    <button class="btn" data-on-click="nextSlide()">Next <i class="fas fa-arrow-right"></i></button>
                </div>
            </div>
        </div>
    </div>

    <!-- Slide 9: Case Study 1 -->
    <div class="slide" id="slide9">
        <div class="container">
            <div class="header">
                <h1>Case Study 1</h1>
                <p>75-year-old with COPD Exacerbation</p>
            </div>
            <div class="content">
                <h2 class="section-title">Respiratory Failure & Cyanosis</h2>
                <div class="bg-gray-50 p-6 rounded-lg mb-6">
                    <h4 class="font-bold text-gray-800 mb-3"><i class="fas fa-user mr-2"></i>Patient Presentation</h4>
                    <p class="text-gray-700">75-year-old male with severe COPD presents with increased shortness of
                        breath. He is cyanotic, using accessory muscles, and has a respiratory rate of 32/min. SpO2 is
                        78% on room air.</p>
                </div>

                <div class="grid grid-cols-2 gap-6">
                    <div class="bg-red-50 p-6 rounded-lg border-l-4 border-red-500">
                        <h3 class="font-bold text-xl mb-3 text-red-800"><i
                                class="fas fa-stethoscope mr-2"></i>Assessment</h3>
                        <ul class="space-y-2">
                            <li><strong>• Vital signs:</strong> RR 32, HR 110, BP 160/90, T 98.6°F</li>
                            <li><strong>• Cyanosis:</strong> Central (tongue, lips) and peripheral</li>
                            <li><strong>• Breath sounds:</strong> Diffuse wheezes, poor air movement</li>
                            <li><strong>• ABG:</strong> pH 7.25, pCO2 65, pO2 45</li>
                            <li><strong>• CXR:</strong> Hyperinflation, no acute infiltrates</li>
                        </ul>
                    </div>
                    <div class="bg-blue-50 p-6 rounded-lg">
                        <h3 class="font-bold text-xl mb-3 text-blue-800"><i class="fas fa-pills mr-2"></i>Treatment</h3>
                        <ul class="space-y-2">
                            <li><strong>• Oxygen:</strong> Start at 2 L/min, titrate carefully</li>
                            <li><strong>• Bronchodilators:</strong> Albuterol + ipratropium nebulizers</li>
                            <li><strong>• Steroids:</strong> Methylprednisolone 125mg IV</li>
                            <li><strong>• Antibiotics:</strong> Azithromycin + ceftriaxone (suspected infection)</li>
                            <li><strong>• NIPPV:</strong> BiPAP for respiratory support</li>
                        </ul>
                    </div>
                </div>

                <div class="highlight-box mt-6">
                    <h3 class="font-bold text-lg"><i class="fas fa-lightbulb"></i> Key Learning</h3>
                    <p>In COPD patients with CO2 retention, avoid excessive oxygen supplementation. Use controlled
                        oxygen therapy and consider NIPPV early. Cyanosis indicates severe hypoxemia requiring
                        aggressive intervention.</p>
                </div>
                <div class="nav-buttons">
                    <button class="btn btn-secondary" data-on-click="prevSlide()"><i class="fas fa-arrow-left"></i>
                        Previous</button>
                    <button class="btn" data-on-click="nextSlide()">Next <i class="fas fa-arrow-right"></i></button>
                </div>
            </div>
        </div>
    </div>

    <!-- Slide 10: Case Study 2 -->
    <div class="slide" id="slide10">
        <div class="container">
            <div class="header">
                <h1>Case Study 2</h1>
                <p>45-year-old with Cardiac Tamponade</p>
            </div>
            <div class="content">
                <h2 class="section-title">Malignant Pericardial Effusion</h2>
                <div class="bg-gray-50 p-6 rounded-lg mb-6">
                    <h4 class="font-bold text-gray-800 mb-3"><i class="fas fa-user mr-2"></i>Patient Presentation</h4>
                    <p class="text-gray-700">45-year-old female with metastatic breast cancer presents with dyspnea and
                        cyanosis. She has orthopnea and is unable to lie flat. Vital signs show tachycardia and
                        hypotension.</p>
                </div>

                <div class="grid grid-cols-2 gap-6">
                    <div class="bg-red-50 p-6 rounded-lg border-l-4 border-red-500">
                        <h3 class="font-bold text-xl mb-3 text-red-800"><i class="fas fa-heartbeat mr-2"></i>Findings
                        </h3>
                        <ul class="space-y-2">
                            <li><strong>• Vital signs:</strong> BP 80/60, HR 120, RR 28, SpO2 85%</li>
                            <li><strong>• Cyanosis:</strong> Central cyanosis, cool extremities</li>
                            <li><strong>• JVP:</strong> Markedly elevated (18 cm H2O)</li>
                            <li><strong>• Heart sounds:</strong> Muffled, pulsus paradoxus present</li>
                            <li><strong>• ECG:</strong> Low voltage, electrical alternans</li>
                        </ul>
                    </div>
                    <div class="bg-blue-50 p-6 rounded-lg">
                        <h3 class="font-bold text-xl mb-3 text-blue-800"><i class="fas fa-syringe mr-2"></i>Management
                        </h3>
                        <ul class="space-y-2">
                            <li><strong>• Bedside echo:</strong> Large pericardial effusion with RV collapse</li>
                            <li><strong>• Pericardiocentesis:</strong> Emergency drainage under echo guidance</li>
                            <li><strong>• IV fluids:</strong> Bolus for hypotension</li>
                            <li><strong>• Vasopressors:</strong> Norepinephrine if refractory hypotension</li>
                            <li><strong>• Oxygen:</strong> High-flow supplementation</li>
                        </ul>
                    </div>
                </div>

                <div class="highlight-box mt-6">
                    <h3 class="font-bold text-lg"><i class="fas fa-brain"></i> Tamponade Physiology</h3>
                    <p>Pericardial fluid accumulation compresses cardiac chambers, reducing preload and cardiac output.
                        Cyanosis occurs from poor tissue perfusion despite adequate oxygenation. Immediate
                        pericardiocentesis can be lifesaving.</p>
                </div>
                <div class="nav-buttons">
                    <button class="btn btn-secondary" data-on-click="prevSlide()"><i class="fas fa-arrow-left"></i>
                        Previous</button>
                    <button class="btn" data-on-click="nextSlide()">Next <i class="fas fa-arrow-right"></i></button>
                </div>
            </div>
        </div>
    </div>

    <!-- Slide 11: Methemoglobinemia -->
    <div class="slide" id="slide11">
        <div class="container">
            <div class="header">
                <h1>Methemoglobinemia</h1>
                <p>Acquired Cyanosis</p>
            </div>
            <div class="content">
                <h2 class="section-title">Chocolate Blood & Cyanosis</h2>
                <div class="grid grid-cols-2 gap-6">
                    <div class="bg-purple-50 p-6 rounded-lg border-l-4 border-purple-500">
                        <h3 class="font-bold text-xl mb-3 text-purple-800"><i
                                class="fas fa-tint mr-2"></i>Pathophysiology</h3>
                        <ul class="space-y-2">
                            <li><strong>• Hemoglobin oxidation:</strong> Fe2+ → Fe3+ (ferric state)</li>
                            <li><strong>• Impaired oxygen delivery:</strong> Can't bind or release O2</li>
                            <li><strong>• Cyanosis threshold:</strong> MetHb >15% shows cyanosis</li>
                            <li><strong>• Pulse oximetry:</strong> Inaccurate (reads ~85%)</li>
                            <li><strong>• Blood color:</strong> Dark brown/chocolate appearance</li>
                        </ul>
                    </div>
                    <div class="bg-red-50 p-6 rounded-lg">
                        <h3 class="font-bold text-xl mb-3 text-red-800"><i class="fas fa-pills mr-2"></i>Treatment</h3>
                        <ul class="space-y-2">
                            <li><strong>• Methylene blue:</strong> 1-2 mg/kg IV over 5 minutes for symptomatic or significant cases</li>
                            <li><strong>• Stop offending agent:</strong> Dapsone, benzocaine, etc.</li>
                            <li><strong>• Supportive care:</strong> Oxygen, monitor for complications</li>
                            <li><strong>• Exchange transfusion / hyperbaric oxygen:</strong> Consider for refractory or life-threatening cases</li>
                            <li><strong>• Ascorbic acid:</strong> Consider when methylene blue is unsuitable, especially if G6PD deficiency is a concern</li>
                        </ul>
                    </div>
                </div>
                <div class="highlight-box mt-6">
                    <h3 class="font-bold text-lg"><i class="fas fa-exclamation-triangle"></i> Common Causes</h3>
                    <p>Dapsone, benzocaine spray, nitrates, nitrites, and aniline dyes are common triggers. Pulse oximetry
                        is unreliable and may hover near 85%; use co-oximetry for definitive diagnosis, and think twice before methylene blue in G6PD deficiency.</p>
                </div>
                <section class="course-shell-flashcards mt-6" aria-label="Methemoglobinemia quick recall">
                    <button
                        type="button"
                        class="course-shell-flashcard course-shell-flashcard--warning"
                        data-flashcard
                        data-flashcard-front-label="Reveal flashcard: saturation gap clue"
                        data-flashcard-back-label="Hide flashcard: saturation gap clue"
                        aria-pressed="false"
                        aria-expanded="false"
                        aria-label="Reveal flashcard: saturation gap clue"
                    >
                        <span class="course-shell-flashcard__inner">
                            <span class="course-shell-flashcard__face course-shell-flashcard__face--front">
                                <span class="course-shell-flashcard__eyebrow">Clue</span>
                                <span class="course-shell-flashcard__title">SpO2 stuck near 85%</span>
                                <span class="course-shell-flashcard__body">The patient looks blue, the pulse ox is low, and the PaO2 is less alarming than expected.</span>
                                <span class="course-shell-flashcard__action"><i class="fas fa-rotate"></i> Tap to reveal</span>
                            </span>
                            <span class="course-shell-flashcard__face course-shell-flashcard__face--back">
                                <span class="course-shell-flashcard__eyebrow">Meaning</span>
                                <span class="course-shell-flashcard__title">Think dyshemoglobinemia</span>
                                <span class="course-shell-flashcard__body">A saturation gap plus chocolate-colored blood is a strong reason to order co-oximetry and review exposures.</span>
                                <span class="course-shell-flashcard__action"><i class="fas fa-rotate-left"></i> Tap to hide</span>
                            </span>
                        </span>
                    </button>
                    <button
                        type="button"
                        class="course-shell-flashcard course-shell-flashcard--danger"
                        data-flashcard
                        data-flashcard-front-label="Reveal flashcard: methylene blue caution"
                        data-flashcard-back-label="Hide flashcard: methylene blue caution"
                        aria-pressed="false"
                        aria-expanded="false"
                        aria-label="Reveal flashcard: methylene blue caution"
                    >
                        <span class="course-shell-flashcard__inner">
                            <span class="course-shell-flashcard__face course-shell-flashcard__face--front">
                                <span class="course-shell-flashcard__eyebrow">Caution</span>
                                <span class="course-shell-flashcard__title">Before you push methylene blue</span>
                                <span class="course-shell-flashcard__body">The medication is first-line, but it is not harmless in every patient.</span>
                                <span class="course-shell-flashcard__action"><i class="fas fa-rotate"></i> Tap to reveal</span>
                            </span>
                            <span class="course-shell-flashcard__face course-shell-flashcard__face--back">
                                <span class="course-shell-flashcard__eyebrow">Why</span>
                                <span class="course-shell-flashcard__title">Check for G6PD risk</span>
                                <span class="course-shell-flashcard__body">G6PD deficiency can worsen hemolysis or make the response unreliable. Severe cases may need expert-guided alternatives.</span>
                                <span class="course-shell-flashcard__action"><i class="fas fa-rotate-left"></i> Tap to hide</span>
                            </span>
                        </span>
                    </button>
                </section>
                <div class="nav-buttons">
                    <button class="btn btn-secondary" data-on-click="prevSlide()"><i class="fas fa-arrow-left"></i>
                        Previous</button>
                    <button class="btn" data-on-click="nextSlide()">Next <i class="fas fa-arrow-right"></i></button>
                </div>
            </div>
        </div>
    </div>

    <!-- Slide 12: Shock States -->
    <div class="slide" id="slide12">
        <div class="container">
            <div class="header">
                <h1>Shock States & Cyanosis</h1>
                <p>Hypoperfusion Syndromes</p>
            </div>
            <div class="content">
                <h2 class="section-title">Peripheral Cyanosis in Shock</h2>
                <div class="grid grid-cols-2 gap-6">
                    <div class="bg-red-50 p-6 rounded-lg border-l-4 border-red-500">
                        <h3 class="font-bold text-xl mb-3 text-red-800"><i
                                class="fas fa-tint-slash mr-2"></i>Hypovolemic Shock</h3>
                        <ul class="space-y-2">
                            <li><strong>• Causes:</strong> Hemorrhage, dehydration, third-spacing</li>
                            <li><strong>• Cyanosis:</strong> Peripheral due to vasoconstriction</li>
                            <li><strong>• Treatment:</strong> IV fluids, control bleeding</li>
                            <li><strong>• Monitoring:</strong> Urine output, mental status</li>
                            <li><strong>• Progression:</strong> Cool, clammy skin, tachycardia</li>
                        </ul>
                    </div>
                    <div class="bg-blue-50 p-6 rounded-lg">
                        <h3 class="font-bold text-xl mb-3 text-blue-800"><i class="fas fa-viruses mr-2"></i>Septic Shock
                        </h3>
                        <ul class="space-y-2">
                            <li><strong>• Causes:</strong> Bacterial infection, overwhelming immune response</li>
                            <li><strong>• Cyanosis:</strong> Both central (ARDS) and peripheral</li>
                            <li><strong>• Treatment:</strong> Antibiotics, fluids, vasopressors</li>
                            <li><strong>• Monitoring:</strong> Lactate, perfusion, urine output, bedside reassessment</li>
                            <li><strong>• Complications:</strong> DIC, ARDS, AKI</li>
                        </ul>
                    </div>
                </div>
                <div class="highlight-box mt-6">
                    <h3 class="font-bold text-lg"><i class="fas fa-heartbeat"></i> Distributive Shock</h3>
                    <p>In septic or anaphylactic shock, cyanosis may be less prominent initially due to vasodilation.
                        Look for other signs of shock: tachycardia, hypotension, altered mental status, oliguria.</p>
                </div>
                <div class="nav-buttons">
                    <button class="btn btn-secondary" data-on-click="prevSlide()"><i class="fas fa-arrow-left"></i>
                        Previous</button>
                    <button class="btn" data-on-click="nextSlide()">Next <i class="fas fa-arrow-right"></i></button>
                </div>
            </div>
        </div>
    </div>

    <!-- Slide 13: Pediatric Considerations -->
    <div class="slide" id="slide13">
        <div class="container">
            <div class="header">
                <h1>Pediatric Cyanosis</h1>
                <p>Infant & Child Considerations</p>
            </div>
            <div class="content">
                <h2 class="section-title">Age-Specific Cyanosis Assessment</h2>
                <div class="grid grid-cols-2 gap-6">
                    <div class="bg-blue-50 p-6 rounded-lg">
                        <h3 class="font-bold text-xl mb-3 text-blue-800"><i class="fas fa-baby mr-2"></i>Infant Cyanosis
                        </h3>
                        <ul class="space-y-2">
                            <li><strong>• Normal transition:</strong> Acrocyanosis in first 24 hours</li>
                            <li><strong>• Central cyanosis:</strong> Requires immediate evaluation</li>
                            <li><strong>• "Blue baby":</strong> Congenital heart disease, respiratory distress</li>
                            <li><strong>• Apneic/cyanotic spells:</strong> Use the BRUE framework when appropriate, but persistent cyanosis or bradycardia needs urgent evaluation</li>
                            <li><strong>• Hypothermia:</strong> Common cause in newborns</li>
                        </ul>
                    </div>
                    <div class="bg-green-50 p-6 rounded-lg">
                        <h3 class="font-bold text-xl mb-3 text-green-800"><i class="fas fa-child mr-2"></i>Childhood
                            Cyanosis</h3>
                        <ul class="space-y-2">
                            <li><strong>• Respiratory infections:</strong> Croup, epiglottitis, pneumonia</li>
                            <li><strong>• Foreign body aspiration:</strong> Sudden onset cyanosis</li>
                            <li><strong>• Status asthmaticus:</strong> Severe wheezing, cyanosis</li>
                            <li><strong>• Drowning/near-drowning:</strong> Submersion injury</li>
                            <li><strong>• Poisoning:</strong> Methemoglobinemia, CO poisoning</li>
                        </ul>
                    </div>
                </div>
                <div class="highlight-box mt-6">
                    <h3 class="font-bold text-lg"><i class="fas fa-stethoscope"></i> Pediatric Assessment</h3>
                    <p>Children compensate well initially but decompensate rapidly. Cyanosis in children is always
                        concerning and requires aggressive evaluation and management.</p>
                </div>
                <div class="nav-buttons">
                    <button class="btn btn-secondary" data-on-click="prevSlide()"><i class="fas fa-arrow-left"></i>
                        Previous</button>
                    <button class="btn" data-on-click="nextSlide()">Next <i class="fas fa-arrow-right"></i></button>
                </div>
            </div>
        </div>
    </div>

    <!-- Slide 14: Quality Measures -->
    <div class="slide" id="slide14">
        <div class="container">
            <div class="header">
                <h1>Quality Measures</h1>
                <p>Cyanosis Management Metrics</p>
            </div>
            <div class="content">
                <h2 class="section-title">Measuring Cyanosis Care Quality</h2>
                <div class="grid grid-cols-2 gap-6">
                    <div class="bg-blue-50 p-6 rounded-lg">
                        <h3 class="font-bold text-xl mb-3 text-blue-800"><i class="fas fa-chart-line mr-2"></i>Process
                            Measures</h3>
                        <ul class="space-y-2">
                            <li><strong>• Oxygen delivery:</strong> Prompt oxygen for hypoxemia, titrated to the appropriate target saturation</li>
                            <li><strong>• Blood gas testing:</strong> ABG/VBG when clinically indicated, especially if ventilation or dyshemoglobinemia is a concern</li>
                            <li><strong>• Imaging completion:</strong> CXR and targeted imaging based on the suspected cause</li>
                            <li><strong>• Specialist consultation:</strong> Early escalation for congenital heart disease, toxicologic causes, or refractory hypoxemia</li>
                            <li><strong>• Reassessment:</strong> Frequent vitals, work of breathing, perfusion, and response to therapy</li>
                        </ul>
                    </div>
                    <div class="bg-green-50 p-6 rounded-lg">
                        <h3 class="font-bold text-xl mb-3 text-green-800"><i class="fas fa-trophy mr-2"></i>Outcome
                            Measures</h3>
                        <ul class="space-y-2">
                            <li><strong>• Oxygenation improvement:</strong> Progress toward the patient's clinical target saturation rather than a one-size-fits-all number</li>
                            <li><strong>• Escalation of support:</strong> Appropriate airway and ventilatory support for severity</li>
                            <li><strong>• ICU admission rate:</strong> Based on physiology and underlying diagnosis</li>
                            <li><strong>• Diagnostic accuracy:</strong> Timely identification of the underlying cause of cyanosis</li>
                            <li><strong>• Mortality and complications:</strong> Tracked by diagnosis and severity</li>
                        </ul>
                    </div>
                </div>
                <div class="highlight-box mt-6">
                    <h3 class="font-bold text-lg"><i class="fas fa-balance-scale"></i> Performance Standards</h3>
                    <p>Emergency departments should have protocols for cyanosis recognition and management. Regular
                        quality reviews ensure timely intervention and optimal outcomes.</p>
                </div>
                <div class="nav-buttons">
                    <button class="btn btn-secondary" data-on-click="prevSlide()"><i class="fas fa-arrow-left"></i>
                        Previous</button>
                    <button class="btn" data-on-click="nextSlide()">Next <i class="fas fa-arrow-right"></i></button>
                </div>
            </div>
        </div>
    </div>

    <!-- Slide 15: Key Takeaways -->
    <div class="slide" id="slide15">
        <div class="container">
            <div class="header">
                <h1>Key Takeaways</h1>
                <p>Cyanosis Management Summary</p>
            </div>
            <div class="content">
                <h2 class="section-title">Emergency Cyanosis Principles</h2>
                <div class="grid grid-cols-2 gap-6">
                    <div class="bg-red-50 p-6 rounded-lg border-l-4 border-red-500">
                        <h3 class="font-bold text-xl mb-3 text-red-800"><i
                                class="fas fa-exclamation-triangle mr-2"></i>Immediate Actions</h3>
                        <ul class="space-y-2">
                            <li><strong>• ABCDE assessment:</strong> Don't delay for extensive history</li>
                            <li><strong>• Oxygen first:</strong> High-flow supplementation</li>
                            <li><strong>• Identify type:</strong> Central vs peripheral cyanosis</li>
                            <li><strong>• Treat underlying cause:</strong> While supporting oxygenation</li>
                            <li><strong>• Reassess frequently:</strong> Cyanosis can change rapidly</li>
                        </ul>
                    </div>
                    <div class="bg-blue-50 p-6 rounded-lg">
                        <h3 class="font-bold text-xl mb-3 text-blue-800"><i class="fas fa-brain mr-2"></i>Clinical
                            Pearls</h3>
                        <ul class="space-y-2">
                            <li><strong>• Blue ≠ normal:</strong> Always investigate cyanosis</li>
                            <li><strong>• Central > peripheral:</strong> More concerning etiology</li>
                            <li><strong>• Pulse ox limitations:</strong> Use ABG for definitive diagnosis</li>
                            <li><strong>• Time is tissue:</strong> Act quickly, think critically</li>
                            <li><strong>• Team approach:</strong> Multidisciplinary management</li>
                        </ul>
                    </div>
                </div>
                <div class="highlight-box mt-6">
                    <h3 class="font-bold text-lg"><i class="fas fa-graduation-cap"></i> Remember</h3>
                    <p>Cyanosis is a visible sign of severe hypoxemia or hypoperfusion. In the ED, it demands immediate
                        attention and aggressive intervention. Don't dismiss it as "normal" - investigate thoroughly and
                        treat aggressively.</p>
                </div>
                <div class="nav-buttons">
                    <button class="btn btn-secondary" data-on-click="prevSlide()"><i class="fas fa-arrow-left"></i>
                        Previous</button>
                    <button class="btn" data-on-click="nextSlide()">Next <i class="fas fa-question-circle"></i></button>
                </div>
            </div>
        </div>
    </div>

        <!-- Slide 16: Neonatal Cyanosis Deeper Dive -->
    <div class="slide" id="slide16">
        <div class="container">
            <div class="header">
                <h1>Congenital Causes</h1>
                <p>Neonatal Cyanosis</p>
            </div>
            <div class="content">
                <h2 class="section-title">The 5 T's of Cyanotic Heart Disease</h2>
                <div class="grid grid-cols-2 gap-6">
                    <div class="bg-blue-50 p-6 rounded-lg shadow-sm border-l-4 border-blue-500">
                        <ul class="space-y-3 font-medium text-blue-900">
                            <li><strong>1. Truncus Arteriosus:</strong> Single great vessel</li>
                            <li><strong>2. Transposition of Great Arteries (TGA):</strong> Most common cyanotic lesion in newborns</li>
                            <li><strong>3. Tricuspid Atresia:</strong> Absence of tricuspid valve</li>
                            <li><strong>4. Tetralogy of Fallot (TOF):</strong> Most common beyond infancy</li>
                            <li><strong>5. Total Anomalous Pulmonary Venous Return (TAPVR):</strong> Pulmonary veins fail to connect to left atrium</li>
                        </ul>
                    </div>
                    <div class="bg-red-50 p-6 rounded-lg shadow-sm">
                        <h3 class="font-bold text-red-800 mb-2">Modern ED framing</h3>
                        <p class="text-sm text-gray-700">A structured pulse-ox screening exam, pre/post-ductal comparison, bedside echo access, and urgent neonatal input are more useful than relying on an old hyperoxia test alone.</p>
                        <ul class="mt-2 text-sm text-gray-700 space-y-1">
                            <li>• <strong>Pre/post-ductal difference:</strong> Supports ductal or pulmonary vascular pathology</li>
                            <li>• <strong>Pulse-ox screen:</strong> Helps detect CCHD but does not replace echo or clinician concern</li>
                            <li>• <strong>Hyperoxia test:</strong> Historical adjunct only when echo is not immediately available</li>
                        </ul>
                    </div>
                </div>
                <div class="highlight-box mt-6">
                    <h3 class="font-bold text-lg"><i class="fas fa-baby"></i> Neonatal safety pearl</h3>
                    <p>If a newborn is centrally cyanotic and a duct-dependent lesion is possible, involve neonatal and pediatric cardiology teams early and think about prostaglandin E1 support while definitive imaging is arranged.</p>
                </div>
                <div class="nav-buttons mt-8">
                    <button class="btn btn-secondary" data-on-click="prevSlide()"><i class="fas fa-arrow-left"></i> Previous</button>
                    <button class="btn" data-on-click="nextSlide()">Next <i class="fas fa-arrow-right"></i></button>
                </div>
            </div>
        </div>
    </div>

    <!-- Slide 17: Tet Spells -->
    <div class="slide" id="slide17">
        <div class="container">
            <div class="header">
                <h1>"Tet Spells"</h1>
                <p>Hypercyanotic Episodes</p>
            </div>
            <div class="content">
                <h2 class="section-title">Acute Management of Tetralogy of Fallot</h2>
                <div class="bg-gray-50 p-6 rounded-lg shadow-sm border border-gray-200 mb-6">
                    <p class="text-gray-700">Caused by transient increase in right-to-left shunting (e.g., from crying or feeding), leading to profound hypoxemia.</p>
                </div>
                <div class="grid grid-cols-2 gap-4">
                    <div class="bg-blue-50 p-4 rounded-lg">
                        <h4 class="font-bold text-blue-800 mb-2">Immediate Interventions</h4>
                        <ol class="list-decimal pl-5 space-y-2 text-sm text-gray-700">
                            <li><strong>Knee-to-chest position:</strong> Increases systemic vascular resistance (SVR), forcing blood into pulmonary circulation.</li>
                            <li><strong>100% Oxygen:</strong> Decreases pulmonary vascular resistance.</li>
                            <li><strong>Morphine/Fentanyl:</strong> Reduces distress, decreasing catecholamine-induced right ventricular outflow tract spasm.</li>
                        </ol>
                    </div>
                    <div class="bg-red-50 p-4 rounded-lg">
                        <h4 class="font-bold text-red-800 mb-2">Refractory Interventions</h4>
                        <ul class="list-disc pl-5 space-y-2 text-sm text-gray-700">
                            <li><strong>IV Fluids:</strong> Volume expansion to increase RV preload.</li>
                            <li><strong>Phenylephrine/Ketamine:</strong> Medically increases SVR.</li>
                            <li><strong>Beta-blockers (Propranolol/Esmolol):</strong> Relieves RV outflow tract obstruction.</li>
                        </ul>
                    </div>
                </div>
                <div class="nav-buttons mt-8">
                    <button class="btn btn-secondary" data-on-click="prevSlide()"><i class="fas fa-arrow-left"></i> Previous</button>
                    <button class="btn" data-on-click="nextSlide()">Next <i class="fas fa-arrow-right"></i></button>
                </div>
            </div>
        </div>
    </div>

    <!-- Slide 18: Cyanosis in Toxicology -->
    <div class="slide" id="slide18">
        <div class="container">
            <div class="header">
                <h1>Cyanosis in Tox</h1>
                <p>Poisonings Causing Discoloration</p>
            </div>
            <div class="content">
                <h2 class="section-title">Beyond Methemoglobinemia</h2>
                <p class="text-gray-700 mb-4">Several toxins can cause cyanosis or pseudo-cyanosis.</p>
                <div class="space-y-4">
                    <div class="card border-l-4 border-yellow-500">
                        <h3 class="font-bold text-yellow-700">Sulfhemoglobinemia</h3>
                        <p class="text-sm text-gray-700">Rare condition similar to methemoglobinemia, usually linked to sulfur-containing drugs or hydrogen sulfide exposure. Blood may look greenish-black. <strong>Crucial difference:</strong> it does not respond to methylene blue.</p>
                    </div>
                    <div class="card border-l-4 border-gray-500">
                        <h3 class="font-bold text-gray-700">Amiodarone Toxicity</h3>
                        <p class="text-sm text-gray-700">Prolonged amiodarone use can cause a blue-gray discoloration of sun-exposed skin due to deposition of lipofuscin. This is a cosmetic "pseudo-cyanosis" without actual hypoxemia.</p>
                    </div>
                    <div class="card border-l-4 border-red-500">
                        <h3 class="font-bold text-red-700">Carbon Monoxide (CO) Poisoning</h3>
                        <p class="text-sm text-gray-700">Classically described as causing "cherry-red" skin, but this is often a late or post-mortem finding. Patients are typically pale or mildly cyanotic in early/moderate poisoning due to tissue hypoxia.</p>
                    </div>
                </div>
                <div class="nav-buttons mt-6">
                    <button class="btn btn-secondary" data-on-click="prevSlide()"><i class="fas fa-arrow-left"></i> Previous</button>
                    <button class="btn" data-on-click="nextSlide()">Next <i class="fas fa-arrow-right"></i></button>
                </div>
            </div>
        </div>
    </div>

    <!-- Slide 19: Altitude and Environmental Context -->
    <div class="slide" id="slide19">
        <div class="container">
            <div class="header">
                <h1>Environmental Context</h1>
                <p>Altitude and Extreme Environments</p>
            </div>
            <div class="content">
                <h2 class="section-title">High Altitude Pulmonary Edema (HAPE)</h2>
                <div class="grid grid-cols-2 gap-6">
                    <div class="bg-blue-50 p-6 rounded-lg">
                        <h3 class="font-bold text-blue-800 mb-2">Presentation</h3>
                        <ul class="space-y-2 text-sm text-gray-700">
                            <li>• Occurs typically 2-4 days after rapid ascent >2,500m (8,000 ft).</li>
                            <li>• Non-cardiogenic pulmonary edema secondary to exaggerated hypoxic pulmonary vasoconstriction.</li>
                            <li>• Severe dyspnea at rest, cough (pink frothy sputum), marked central cyanosis.</li>
                        </ul>
                    </div>
                    <div class="bg-green-50 p-6 rounded-lg">
                        <h3 class="font-bold text-green-800 mb-2">Management</h3>
                        <ul class="space-y-2 text-sm text-gray-700">
                            <li>• <strong>Immediate Descent:</strong> The most critical intervention.</li>
                            <li>• <strong>Supplemental Oxygen:</strong> If available.</li>
                            <li>• <strong>Medications:</strong> Nifedipine (calcium channel blocker) or Sildenafil to lower pulmonary artery pressure.</li>
                            <li>• <strong>Hyperbaric Therapy:</strong> Portable Gamow bag if descent is delayed.</li>
                        </ul>
                    </div>
                </div>
                <div class="nav-buttons mt-8">
                    <button class="btn btn-secondary" data-on-click="prevSlide()"><i class="fas fa-arrow-left"></i> Previous</button>
                    <button class="btn" data-on-click="nextSlide()">Next <i class="fas fa-arrow-right"></i></button>
                </div>
            </div>
        </div>
    </div>

    <!-- Slide 20: Putting it all together: The Algorithm -->
    <div class="slide" id="slide20">
        <div class="container">
            <div class="header">
                <h1>Cyanosis Algorithm</h1>
                <p>A Structured Approach</p>
            </div>
            <div class="content">
                <h2 class="section-title">Emergency Flowchart</h2>
                <div class="bg-gray-100 p-6 rounded-lg border-2 border-gray-300">
                    <ol class="list-decimal pl-5 space-y-4 text-gray-800 font-medium">
                        <li><strong>Step 1: ABCs & oxygen.</strong> Start high if critically ill, then titrate once you understand the physiology.</li>
                        <li><strong>Step 2: Check ABG / Co-oximetry.</strong>
                            <ul class="list-disc pl-5 font-normal text-sm mt-1 space-y-1">
                                <li>If PaO2 is low (&lt;60 mmHg) -> true hypoxemia from respiratory, cardiac, or shunt physiology</li>
                                <li>If PaO2 is normal but the patient remains blue -> think dyshemoglobinemia or severe peripheral stasis</li>
                            </ul>
                        </li>
                        <li><strong>Step 3: Central vs. Peripheral?</strong>
                            <ul class="list-disc pl-5 font-normal text-sm mt-1 space-y-1">
                                <li><strong>Central (lips to tongue):</strong> Intracardiac shunt, severe pulmonary disease (PE, ARDS).</li>
                                <li><strong>Peripheral (extremities only):</strong> Shock, cold exposure, arterial occlusion.</li>
                            </ul>
                        </li>
                        <li><strong>Step 4: Treat the Reversible Causes immediately:</strong>
                            <ul class="list-disc pl-5 font-normal text-sm mt-1 space-y-1">
                                <li>Tension PTX -> Needle decompression</li>
                                <li>Cardiac Tamponade -> Pericardiocentesis</li>
                                <li>Methemoglobinemia -> Methylene Blue</li>
                            </ul>
                        </li>
                    </ol>
                </div>
                <section
                    class="course-shell-microcheck course-shell-microcheck--primary mt-6"
                    data-microcheck
                    data-correct-answer="B"
                    data-success-message="Correct. The normal PaO2 plus persistent cyanosis pattern should move co-oximetry up the list immediately."
                    data-failure-message="Not yet. In a cyanotic patient with a normal PaO2, dyshemoglobinemia becomes a much more important possibility."
                    aria-label="Quick cyanosis algorithm check"
                >
                    <div class="course-shell-microcheck__header">
                        <span class="course-shell-microcheck__eyebrow">Knowledge Check</span>
                        <h3 class="course-shell-microcheck__title">Quick cyanosis algorithm check</h3>
                    </div>
                    <p class="course-shell-microcheck__prompt">A patient remains visibly cyanotic, the pulse ox is stuck near 85%, and the PaO2 is not severely low. What should move up your next-step list?</p>
                    <div class="course-shell-microcheck__options" role="group" aria-label="Quick cyanosis algorithm check options">
                        <button type="button" class="course-shell-microcheck__option" data-microcheck-option="A" aria-pressed="false">
                            <span class="course-shell-microcheck__option-key">A</span>
                            <span class="course-shell-microcheck__option-text">Assume the monitor is broken and repeat only the pulse ox</span>
                        </button>
                        <button type="button" class="course-shell-microcheck__option" data-microcheck-option="B" aria-pressed="false">
                            <span class="course-shell-microcheck__option-key">B</span>
                            <span class="course-shell-microcheck__option-text">Order co-oximetry and review for dyshemoglobinemia exposures</span>
                        </button>
                        <button type="button" class="course-shell-microcheck__option" data-microcheck-option="C" aria-pressed="false">
                            <span class="course-shell-microcheck__option-key">C</span>
                            <span class="course-shell-microcheck__option-text">Delay further testing and observe for spontaneous improvement</span>
                        </button>
                    </div>
                    <div class="course-shell-microcheck__feedback" data-microcheck-feedback hidden></div>
                    <div class="course-shell-microcheck__explanation" data-microcheck-explanation hidden>
                        <h4><i class="fas fa-info-circle"></i> Why</h4>
                        <p>A normal or near-normal PaO2 with persistent cyanosis is a classic setup for thinking beyond ordinary hypoxemia. Co-oximetry is the quickest bedside-confirming test when methemoglobinemia or another dyshemoglobinemia is on the table.</p>
                    </div>
                </section>
                <div class="nav-buttons mt-6">
                    <button class="btn btn-secondary" data-on-click="prevSlide()"><i class="fas fa-arrow-left"></i> Previous</button>
                    <!-- This button leads to the Quiz which is now Slide 21 -->
                    <button class="btn btn-primary" data-on-click="showSlide(21)">Begin Quiz <i class="fas fa-question-circle"></i></button>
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
                <h2 class="section-title">A patient presents with acute onset dyspnea and central cyanosis. What is the
                    most likely cause?</h2>
                <div class="space-y-3 mt-6">
                    <div class="quiz-option" data-on-click="selectQuizAnswer(this, 0, 1)">
                        <span class="font-bold mr-3">A.</span> Peripheral vascular disease
                    </div>
                    <div class="quiz-option" data-on-click="selectQuizAnswer(this, 1, 1)">
                        <span class="font-bold mr-3">B.</span> Hypovolemic shock
                    </div>
                    <div class="quiz-option" data-on-click="selectQuizAnswer(this, 2, 1)">
                        <span class="font-bold mr-3">C.</span> Pulmonary embolism
                    </div>
                    <div class="quiz-option" data-on-click="selectQuizAnswer(this, 3, 1)">
                        <span class="font-bold mr-3">D.</span> Cold exposure
                    </div>
                </div>
                <div id="quizExplanation1" class="quiz-explanation mt-6" style="display: none;">
                    <h4>Correct! Pulmonary embolism</h4>
                    <p>Correct. Central cyanosis with acute dyspnea is concerning for pulmonary embolism, especially if
                        associated with tachycardia, hypotension, or pleuritic chest pain. This requires immediate
                        evaluation and anticoagulation.</p>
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
                <h2 class="section-title">Which finding is most specific for cardiac tamponade in a cyanotic patient?
                </h2>
                <div class="space-y-3 mt-6">
                    <div class="quiz-option" data-on-click="selectQuizAnswer(this, 0, 2)">
                        <span class="font-bold mr-3">A.</span> Hypotension
                    </div>
                    <div class="quiz-option" data-on-click="selectQuizAnswer(this, 1, 2)">
                        <span class="font-bold mr-3">B.</span> Elevated JVP
                    </div>
                    <div class="quiz-option" data-on-click="selectQuizAnswer(this, 2, 2)">
                        <span class="font-bold mr-3">C.</span> Muffled heart sounds
                    </div>
                    <div class="quiz-option" data-on-click="selectQuizAnswer(this, 3, 2)">
                        <span class="font-bold mr-3">D.</span> Pulsus paradoxus >10 mmHg
                    </div>
                </div>
                <div id="quizExplanation2" class="quiz-explanation mt-6" style="display: none;">
                    <h4>Correct! Pulsus paradoxus >10 mmHg</h4>
                    <p>Correct. Pulsus paradoxus (inspiratory drop in systolic BP >10 mmHg) is highly specific for
                        cardiac tamponade. While Beck's triad (hypotension, JVD, muffled heart sounds) is classic,
                        pulsus paradoxus is the most reliable physical finding.</p>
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
                <h2 class="section-title">A cyanotic patient has chocolate-brown blood on ABG. What is the most likely
                    diagnosis?</h2>
                <div class="space-y-3 mt-6">
                    <div class="quiz-option" data-on-click="selectQuizAnswer(this, 0, 3)">
                        <span class="font-bold mr-3">A.</span> Carbon monoxide poisoning
                    </div>
                    <div class="quiz-option" data-on-click="selectQuizAnswer(this, 1, 3)">
                        <span class="font-bold mr-3">B.</span> Methemoglobinemia
                    </div>
                    <div class="quiz-option" data-on-click="selectQuizAnswer(this, 2, 3)">
                        <span class="font-bold mr-3">C.</span> Severe anemia
                    </div>
                    <div class="quiz-option" data-on-click="selectQuizAnswer(this, 3, 3)">
                        <span class="font-bold mr-3">D.</span> Polycythemia vera
                    </div>
                </div>
                <div id="quizExplanation3" class="quiz-explanation mt-6" style="display: none;">
                    <h4>Correct! Methemoglobinemia</h4>
                    <p>Correct. Chocolate-brown or burgundy-colored blood is characteristic of methemoglobinemia, where
                        hemoglobin is oxidized to the ferric (Fe3+) state. This impairs oxygen delivery and causes
                        cyanosis despite adequate oxygenation.</p>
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
                <h2 class="section-title">What is the most appropriate initial oxygen delivery for a cyanotic patient?
                </h2>
                <div class="space-y-3 mt-6">
                    <div class="quiz-option" data-on-click="selectQuizAnswer(this, 0, 4)">
                        <span class="font-bold mr-3">A.</span> Nasal cannula at 2 L/min
                    </div>
                    <div class="quiz-option" data-on-click="selectQuizAnswer(this, 1, 4)">
                        <span class="font-bold mr-3">B.</span> Non-rebreather mask at 15 L/min
                    </div>
                    <div class="quiz-option" data-on-click="selectQuizAnswer(this, 2, 4)">
                        <span class="font-bold mr-3">C.</span> Venturi mask at 50% FiO2
                    </div>
                    <div class="quiz-option" data-on-click="selectQuizAnswer(this, 3, 4)">
                        <span class="font-bold mr-3">D.</span> Room air only
                    </div>
                </div>
                <div id="quizExplanation4" class="quiz-explanation mt-6" style="display: none;">
                    <h4>Correct! Non-rebreather mask at 15 L/min</h4>
                    <p>Correct. For cyanotic patients with suspected severe hypoxemia, start with high-flow oxygen via
                        non-rebreather mask (up to 15 L/min) to deliver near 100% FiO2. Titrate based on response and
                        ABG results.</p>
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
                <h2 class="section-title">Central cyanosis affects which body parts?</h2>
                <div class="space-y-3 mt-6">
                    <div class="quiz-option" data-on-click="selectQuizAnswer(this, 0, 5)">
                        <span class="font-bold mr-3">A.</span> Only the extremities
                    </div>
                    <div class="quiz-option" data-on-click="selectQuizAnswer(this, 1, 5)">
                        <span class="font-bold mr-3">B.</span> Tongue, lips, and mucous membranes
                    </div>
                    <div class="quiz-option" data-on-click="selectQuizAnswer(this, 2, 5)">
                        <span class="font-bold mr-3">C.</span> Only the nail beds
                    </div>
                    <div class="quiz-option" data-on-click="selectQuizAnswer(this, 3, 5)">
                        <span class="font-bold mr-3">D.</span> Only the trunk
                    </div>
                </div>
                <div id="quizExplanation5" class="quiz-explanation mt-6" style="display: none;">
                    <h4>Correct! Tongue, lips, and mucous membranes</h4>
                    <p>Correct. Central cyanosis affects well-perfused areas like the tongue, lips, and mucous
                        membranes, indicating severe hypoxemia or pulmonary/cardiac disease. Peripheral cyanosis affects
                        poorly perfused areas like the extremities.</p>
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

    <!-- Slide 26: References & Completion -->
    <!-- Slide 26: Completion -->
    <div class="slide" id="slide26">
        <div class="container">
            <div class="header">
                <h1>Course Completed!</h1>
                <p>Evaluation of Cyanosis - References & Final Assessment</p>
            </div>
            <div class="content">
                <h2 class="section-title">Key Guidelines and Studies</h2>
                <div class="grid grid-cols-2 gap-6 mb-8">
                    <div class="bg-blue-50 p-4 rounded-lg">
                        <h4 class="font-bold text-blue-800">Cardiac & neonatal references</h4>
                        <ul class="space-y-1 text-sm">
                            <li>• AAP 2024 clinical report on critical congenital heart disease screening</li>
                            <li>• Updated newborn CCHD screening endorsement literature (2025 commentary)</li>
                            <li>• Contemporary congenital heart disease bedside recognition principles</li>
                        </ul>
                    </div>
                    <div class="bg-green-50 p-4 rounded-lg">
                        <h4 class="font-bold text-green-800">Oxygen, dyshemoglobinemia, and environment</h4>
                        <ul class="space-y-1 text-sm">
                            <li>• BTS oxygen-use guidance and current acute hypoxemic oxygen recommendations</li>
                            <li>• Current methemoglobinemia review literature including G6PD cautions</li>
                            <li>• Wilderness medicine altitude-illness guidance for HAPE</li>
                        </ul>
                    </div>
                </div>

                <div class="text-center">
                    <div class="bg-green-50 p-8 rounded-lg mb-6">
                        <i class="fas fa-trophy text-6xl text-green-600 mb-4"></i>
                        <h2 class="text-2xl font-bold text-green-800 mb-2">Congratulations!</h2>
                        <p class="text-lg text-green-700">You have successfully completed the Evaluation of Cyanosis
                            course.</p>
                    </div>
                    <button class="btn js-complete-btn" data-on-click="handleCourseCompletion()">Complete Course</button>
                </div>
                <div class="text-center mt-8 text-sm text-gray-500">
                    <p>This course is based on current evidence-based guidelines and best practices in emergency
                        medicine, updated in 2026 for oxygen targets, dyshemoglobinemia, and neonatal screening practice.</p>
                </div>
                                <div class="card mt-4">
                    <h4 class="font-bold mb-3"><i class="fas fa-diagram-project"></i> Clinical algorithm table</h4>
                    <table style="width:100%; border-collapse: collapse;">
                        <tbody>
                            <tr>
                                <td style="padding:0.75rem; border-bottom:1px solid #e5e7eb; width:34%;"><strong>Central cyanosis with low saturation</strong></td>
                                <td style="padding:0.75rem; border-bottom:1px solid #e5e7eb;">Treat hypoxemia and search for pulmonary or cardiac failure</td>
                            </tr>
                            <tr>
                                <td style="padding:0.75rem; border-bottom:1px solid #e5e7eb; width:34%;"><strong>Saturation gap or normal PaO2 concern</strong></td>
                                <td style="padding:0.75rem; border-bottom:1px solid #e5e7eb;">Consider methemoglobinemia or abnormal hemoglobin states</td>
                            </tr>
                            <tr>
                                <td style="padding:0.75rem; border-bottom:1px solid #e5e7eb; width:34%;"><strong>Peripheral cyanosis with stable oxygenation</strong></td>
                                <td style="padding:0.75rem; border-bottom:1px solid #e5e7eb;">Assess perfusion, temperature, and shock state</td>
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
                    <button class="btn" data-on-click="showSlide(1)">Restart Course <i class="fas fa-redo"></i></button>
                </div>
            </div>
        </div>
    </div>

            </main>
        </div>
    </div>

    <script nonce="<?php echo $cspNonce; ?>">
        const cyanosisSlideRegistry = [
            { number: 1, id: 'intro', kind: 'intro', label: 'Start Here' },
            { number: 2, id: 'pathophysiology', kind: 'content', label: 'Why Blue Happens' },
            { number: 3, id: 'physical-exam', kind: 'content', label: 'Physical Exam' },
            { number: 4, id: 'diagnostic-workup', kind: 'content', label: 'Diagnostics' },
            { number: 5, id: 'stabilization', kind: 'content', label: 'Stabilization' },
            { number: 6, id: 'respiratory-failure', kind: 'content', label: 'Respiratory Failure' },
            { number: 7, id: 'cardiac-emergencies', kind: 'content', label: 'Cardiac Emergencies' },
            { number: 8, id: 'pulmonary-embolism', kind: 'content', label: 'Pulmonary Embolism' },
            { number: 9, id: 'case-copd', kind: 'content', label: 'Case: COPD' },
            { number: 10, id: 'case-tamponade', kind: 'content', label: 'Case: Tamponade' },
            { number: 11, id: 'methemoglobinemia', kind: 'content', label: 'Methemoglobinemia' },
            { number: 12, id: 'shock-states', kind: 'content', label: 'Shock States' },
            { number: 13, id: 'pediatric-cyanosis', kind: 'content', label: 'Pediatrics' },
            { number: 14, id: 'quality-measures', kind: 'content', label: 'Quality Measures' },
            { number: 15, id: 'key-takeaways', kind: 'summary', label: 'Core Takeaways' },
            { number: 16, id: 'congenital-causes', kind: 'content', label: 'Congenital Causes' },
            { number: 17, id: 'tet-spells', kind: 'content', label: 'Tet Spells' },
            { number: 18, id: 'toxicology', kind: 'content', label: 'Toxicology' },
            { number: 19, id: 'environmental-context', kind: 'content', label: 'Environmental' },
            { number: 20, id: 'cyanosis-algorithm', kind: 'summary', label: 'Algorithm' },
            { number: 21, id: 'quiz-1', kind: 'quiz', label: 'Quiz 1' },
            { number: 22, id: 'quiz-2', kind: 'quiz', label: 'Quiz 2' },
            { number: 23, id: 'quiz-3', kind: 'quiz', label: 'Quiz 3' },
            { number: 24, id: 'quiz-4', kind: 'quiz', label: 'Quiz 4' },
            { number: 25, id: 'quiz-5', kind: 'quiz', label: 'Quiz 5' },
            { number: 26, id: 'completion', kind: 'completion', label: 'Finish' }
        ];

        function buildCyanosisShellChrome() {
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

            cyanosisSlideRegistry.forEach((entry) => {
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

        buildCyanosisShellChrome();

        let currentSlide = 1;
        const totalSlides = <?php echo (int) $totalSlides; ?>;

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

        function showCyanosisOverview(type, sourceElement) {
            const detailContainer = document.getElementById('cyanosis-overview-details');
            if (!detailContainer) {
                return;
            }

            document.querySelectorAll('[data-overview-trigger]').forEach((card) => {
                card.classList.remove('is-active');
            });

            if (sourceElement instanceof HTMLElement) {
                sourceElement.classList.add('is-active');
            }

            const contentMap = {
                central: `
                    <div class="overview-detail-card">
                        <h3>Central cyanosis means oxygenation or shunt physiology first</h3>
                        <p>Look at the tongue, lips, and mucosa. Central cyanosis should push pulmonary failure, intracardiac shunt, PE, or dyshemoglobinemia high on your list.</p>
                        <ul>
                            <li>Low saturation plus respiratory distress: think lung or shunt pathology.</li>
                            <li>Normal PaO2 with the patient still blue: think co-oximetry and exposure review.</li>
                            <li>Anemia can hide cyanosis, not explain it away.</li>
                        </ul>
                    </div>
                `,
                peripheral: `
                    <div class="overview-detail-card">
                        <h3>Peripheral cyanosis is usually a perfusion problem</h3>
                        <p>Cold, slow-flow, vasoconstricted extremities can look blue even when arterial oxygenation is not the main failure.</p>
                        <ul>
                            <li>Check capillary refill, pulse quality, skin temperature, and shock markers.</li>
                            <li>Compare oral mucosa with fingers and toes before assuming central hypoxemia.</li>
                            <li>If the patient is cool, mottled, or hypotensive, resuscitation takes priority.</li>
                        </ul>
                    </div>
                `,
                approach: `
                    <div class="overview-detail-card">
                        <h3>Use cyanosis as an ABCDE forcing function</h3>
                        <p>Blue is a visible alarm bell. Stabilize first, then narrow the diagnosis with saturation pattern, gas results, ultrasound, and response to therapy.</p>
                        <ul>
                            <li>Airway and breathing: oxygen, ventilation, and waveform confirmation when escalating.</li>
                            <li>Circulation: shock, tamponade, PE, and severe heart failure can all look blue.</li>
                            <li>Exposure and reassessment: the cause often reveals itself after the first intervention.</li>
                        </ul>
                    </div>
                `
            };

            detailContainer.innerHTML = contentMap[type] || contentMap.approach;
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

        function selectQuizAnswer(element, selectedIndex, questionNumber) {
            // Correct answers for questions 1-5 (0-indexed: C, D, B, B, B)
            const correctAnswers = [2, 3, 1, 1, 1];
            const correctIndex = correctAnswers[questionNumber - 1];

            console.log('MCQ clicked:', { selectedIndex, correctIndex, questionNumber });

            const options = element.parentElement.querySelectorAll('.quiz-option');
            const explanationDiv = document.getElementById(`quizExplanation${questionNumber}`);
            const nextBtn = document.getElementById(`nextBtn${questionNumber}`);
            const isCorrect = selectedIndex === correctIndex;

            // Add selected class and disable all options
            element.classList.add('selected');
            options.forEach(opt => {
                opt.classList.add('disabled');
                opt.onclick = null;
            });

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


        function showCopyrightInfo() {
            alert('© 2026 Emergency Medicine Education Platform\n\nAll content is for educational purposes only and is not intended as medical advice.\n\nCreated by AAliMD 🇸🇦\n\nReferences and guidelines cited are current as of 2026.');
        }

        // Initialize course on page load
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
            showCyanosisOverview('approach');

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
    <li style="margin:0.35rem 0;"><a href="https://pubmed.ncbi.nlm.nih.gov/31791557/" target="_blank" rel="noopener noreferrer" style="color:#1d4ed8;text-decoration:underline;">Clinical approach to cyanosis and hypoxemia in emergency care</a></li>
    <li style="margin:0.35rem 0;"><a href="https://cpr.heart.org/en/resuscitation-science/cpr-and-ecc-guidelines" target="_blank" rel="noopener noreferrer" style="color:#1d4ed8;text-decoration:underline;">AHA CPR & ECC guidelines hub (cardiopulmonary causes of hypoxemia/arrest)</a></li>
    <li style="margin:0.35rem 0;"><a href="https://pubmed.ncbi.nlm.nih.gov/28934525/" target="_blank" rel="noopener noreferrer" style="color:#1d4ed8;text-decoration:underline;">ARDS and gas-exchange physiology relevant to severe hypoxemia</a></li>
  </ul>
  <p style="font-size:0.75rem;color:#64748b;margin:0.75rem 0 0 0;">Evidence trail last reviewed: 2026-07 (portfolio quality pass). Educational content — not a substitute for clinical judgment.</p>
</section>

</body>

</html>
