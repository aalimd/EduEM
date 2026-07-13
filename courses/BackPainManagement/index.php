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
$courseTitle = 'Back Pain Management Strategies';
$courseSubtitle = 'Clinical Assessment & Management';
$courseId = (int) ($course_id ?? 0);
$authorName = 'AAliMD';
$courseYear = '2026';
$totalSlides = 28;
$estimatedMinutes = 24;
$backToCoursesUrl = rtrim(getBasePath(), '/') . '/student/courses.php';
$backLinkLabel = 'Back to Courses';
$bookmarkConfig = buildLegacyCourseBookmarkConfig($courseId, 'BackPainManagement');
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
            background: #10b981;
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
            box-shadow: 0 4px 12px rgba(var(--primary-rgb, 59, 130, 246), 0.4);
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
            --primary: #10b981;
            --secondary: #059669;
            --success: #22c55e;
            --warning: #f59e0b;
            --info: #06b6d4;
            --light: #fefefe;
            --dark: #0f172a;
            --accent: #6ee7b7;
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
            background: linear-gradient(135deg, #0f172a, #10b981);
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
        :is(html[data-theme="dark"], html.dark-mode, body.dark-mode, .dark-mode) .topic-card,
        :is(html[data-theme="dark"], html.dark-mode, body.dark-mode, .dark-mode) .quiz-option,
        :is(html[data-theme="dark"], html.dark-mode, body.dark-mode, .dark-mode) .card {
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
            visibility: visible;
            opacity: 1;
        }

        .content * {
            visibility: visible;
        }

        .section-title {
            color: var(--primary);
            font-size: clamp(1.5rem, 4vw, 2rem);
            margin-bottom: 1.5rem;
            border-left: 5px solid var(--primary);
            padding-left: 1rem;
            font-weight: 600;
        }

        .container {
            visibility: visible;
            opacity: 1;
        }

        .container * {
            visibility: visible;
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
            box-shadow: 0 4px 12px rgba(var(--primary-rgb, 59, 130, 246), 0.4);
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
    <div class="slide active" id="slide1">
        <div class="container">
            <div class="header">
                <h1><i class="fas fa-user-injured pulse"></i> <?php echo htmlspecialchars($courseTitle, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8'); ?></h1>
                <p><?php echo htmlspecialchars($courseSubtitle, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8'); ?> | <?php echo $courseYear; ?> Edition</p>
                <p>A Core Concepts Guide for Emergency Medicine</p>
            </div>
            <div class="content">
                <h2 class="section-title">Evidence-Based Pain Management</h2>
                <p class="text-lg text-gray-600 mb-6">Effective management of acute back pain requires a multimodal
                    approach combining pharmacological and non-pharmacological strategies.</p>
                <div class="icon-container">
                    <div class="icon-card"><i class="fas fa-pills text-green-500"></i>
                        <h3 class="font-bold text-xl mb-2">Pharmacological Options</h3>
                        <p>NSAIDs, muscle relaxants, and opioids when indicated.</p>
                    </div>
                    <div class="icon-card"><i class="fas fa-running text-blue-500"></i>
                        <h3 class="font-bold text-xl mb-2">Non-Pharmacological</h3>
                        <p>Physical therapy, heat/cold therapy, and patient education.</p>
                    </div>
                </div>
                <div class="nav-buttons">
                    <div></div>
                    <button class="btn" data-on-click="nextSlide()">Begin Course <i class="fas fa-arrow-right"></i></button>
                </div>
            </div>
        </div>
    </div>

    <!-- Slide 18: Differential Diagnosis -->
    <div class="slide" id="slide18">
        <div class="container">
            <div class="header">
                <h1>Differential Diagnosis</h1>
                <p>Identifying Causes of Back Pain</p>
            </div>
            <div class="content">
                <h2 class="section-title">Mechanical vs Non-Mechanical Etiologies</h2>
                <div class="grid grid-cols-2 gap-6">
                    <div class="bg-blue-50 p-6 rounded-lg">
                        <h3 class="font-bold text-xl mb-3 text-blue-800"><i class="fas fa-cogs mr-2"></i>Mechanical</h3>
                        <ul class="space-y-2">
                            <li><strong>• Strain/sprain:</strong> Paraspinal muscles, ligaments</li>
                            <li><strong>• Disc herniation:</strong> Radiculopathy patterns</li>
                            <li><strong>• Facet arthropathy:</strong> Extension pain</li>
                            <li><strong>• Spondylolisthesis:</strong> Step-off, instability</li>
                            <li><strong>• Compression fracture:</strong> Osteoporosis risk</li>
                        </ul>
                    </div>
                    <div class="bg-red-50 p-6 rounded-lg border-l-4 border-red-500">
                        <h3 class="font-bold text-xl mb-3 text-red-800"><i
                                class="fas fa-radiation mr-2"></i>Non-Mechanical</h3>
                        <ul class="space-y-2">
                            <li><strong>• Infection:</strong> Osteomyelitis, epidural abscess</li>
                            <li><strong>• Malignancy:</strong> Metastatic disease</li>
                            <li><strong>• Inflammatory:</strong> Axial spondyloarthritis</li>
                            <li><strong>• Visceral:</strong> AAA, pancreatitis</li>
                            <li><strong>• Referred pain:</strong> Renal colic, pelvic sources</li>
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

    <!-- Slide 19: Emergency Department Algorithms -->
    <div class="slide" id="slide19">
        <div class="container">
            <div class="header">
                <h1>Emergency Department Algorithms</h1>
                <p>Evidence-Guided Pathways</p>
            </div>
            <div class="content">
                <h2 class="section-title">Workflow Without Red Flags</h2>
                <div class="grid grid-cols-2 gap-6">
                    <div class="bg-green-50 p-6 rounded-lg">
                        <h3 class="font-bold text-xl mb-3 text-green-800"><i class="fas fa-route mr-2"></i>Initial Steps
                        </h3>
                        <ul class="space-y-2">
                            <li><strong>• Triage:</strong> Vitals, pain score</li>
                            <li><strong>• Focused exam:</strong> Neuro, gait</li>
                            <li><strong>• Analgesia:</strong> NSAIDs ± acetaminophen</li>
                            <li><strong>• Education:</strong> Activity advice</li>
                            <li><strong>• Disposition:</strong> Outpatient follow-up</li>
                        </ul>
                    </div>
                    <div class="bg-orange-50 p-6 rounded-lg border-l-4 border-orange-500">
                        <h3 class="font-bold text-xl mb-3 text-orange-800"><i
                                class="fas fa-exclamation-triangle mr-2"></i>With Red Flags</h3>
                        <ul class="space-y-2">
                            <li><strong>• Labs:</strong> CBC, CRP if infection suspected</li>
                            <li><strong>• Imaging:</strong> MRI for neuro deficits</li>
                            <li><strong>• Consults:</strong> Neurosurgery, orthopedics</li>
                            <li><strong>• Admission:</strong> If unstable or severe</li>
                            <li><strong>• Early treatment:</strong> Antibiotics if infection</li>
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

    <div class="slide" id="slide20">
        <div class="container">
            <div class="header">
                <h1>Return to Activity</h1>
                <p>Safe Functional Recovery</p>
            </div>
            <div class="content">
                <h2 class="section-title">Graded Progression Plans</h2>
                <div class="grid grid-cols-2 gap-6">
                    <div class="bg-blue-50 p-6 rounded-lg">
                        <h3 class="font-bold text-xl mb-3 text-blue-800"><i class="fas fa-walking mr-2"></i>Early Phase
                        </h3>
                        <ul class="space-y-2">
                            <li><strong>• Day 1–3:</strong> Relative rest, walking</li>
                            <li><strong>• Pain control:</strong> NSAIDs as needed</li>
                            <li><strong>• Posture:</strong> Neutral spine education</li>
                            <li><strong>• Sleep:</strong> Positions that reduce strain</li>
                            <li><strong>• Work:</strong> Modified duties</li>
                        </ul>
                    </div>
                    <div class="bg-green-50 p-6 rounded-lg">
                        <h3 class="font-bold text-xl mb-3 text-green-800"><i
                                class="fas fa-dumbbell mr-2"></i>Progression</h3>
                        <ul class="space-y-2">
                            <li><strong>• Week 1–2:</strong> Core activation, flexibility</li>
                            <li><strong>• Week 3–4:</strong> Strengthening, balance</li>
                            <li><strong>• Return to sport:</strong> If pain &lt;3 /10</li>
                            <li><strong>• Reassess:</strong> If persistent pain</li>
                            <li><strong>• Follow-up:</strong> Primary care or PT</li>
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

    <div class="slide" id="slide21">
        <div class="container">
            <div class="header">
                <h1>Prevention & Ergonomics</h1>
                <p>Reducing Recurrence Risk</p>
            </div>
            <div class="content">
                <h2 class="section-title">Practical Strategies</h2>
                <div class="grid grid-cols-2 gap-6">
                    <div class="bg-blue-50 p-6 rounded-lg">
                        <h3 class="font-bold text-xl mb-3 text-blue-800"><i class="fas fa-chair mr-2"></i>Workplace</h3>
                        <ul class="space-y-2">
                            <li><strong>• Ergonomics:</strong> Adjustable chairs, lumbar support</li>
                            <li><strong>• Lifting:</strong> Proper technique training</li>
                            <li><strong>• Breaks:</strong> Microbreaks every 30–60 min</li>
                            <li><strong>• Standing desks:</strong> Alternating positions</li>
                            <li><strong>• Environment:</strong> Floor mats, safe footwear</li>
                        </ul>
                    </div>
                    <div class="bg-green-50 p-6 rounded-lg">
                        <h3 class="font-bold text-xl mb-3 text-green-800"><i class="fas fa-heartbeat mr-2"></i>Lifestyle
                        </h3>
                        <ul class="space-y-2">
                            <li><strong>• Activity:</strong> Regular exercise</li>
                            <li><strong>• Weight:</strong> Healthy BMI</li>
                            <li><strong>• Smoking:</strong> Cessation support</li>
                            <li><strong>• Sleep:</strong> Mattress and position</li>
                            <li><strong>• Stress:</strong> Mindfulness, relaxation</li>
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
    <!-- Slide 2: Content Slide -->
    <div class="slide" id="slide2">
        <div class="container">
            <div class="header">
                <h1>Course Content</h1>
                <p>Educational Material</p>
            </div>
            <div class="content">
                <h2 class="section-title">Learning Objectives</h2>
                <p class="text-lg text-gray-600 mb-6">This course covers essential medical knowledge for back pain
                    management. By the end of this course, you will be able to:</p>
                <div class="icon-container">
                    <div class="icon-card">
                        <i class="fas fa-brain text-blue-500"></i>
                        <h3 class="font-bold text-xl mb-2">Understand Key Concepts</h3>
                        <p>Master the fundamental principles of back pain management</p>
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

    <!-- Slide 3: Acute vs Chronic Back Pain -->
    <div class="slide" id="slide3">
        <div class="container">
            <div class="header">
                <h1>Acute vs Chronic Back Pain</h1>
                <p>Understanding the Timeline</p>
            </div>
            <div class="content">
                <h2 class="section-title">Definitions & Classifications</h2>
                <div class="grid grid-cols-2 gap-6">
                    <div class="bg-red-50 p-6 rounded-lg">
                        <h3 class="font-bold text-xl mb-3 text-red-800"><i
                                class="fas fa-exclamation-triangle mr-2"></i>Acute Back Pain</h3>
                        <ul class="space-y-2">
                            <li><strong>• Duration:</strong>
                                &lt;6 weeks</li>
                            <li><strong>• Most common:</strong> 90% of cases</li>
                            <li><strong>• Usually mechanical:</strong> Muscle strain, ligament sprain</li>
                            <li><strong>• Self-limiting:</strong> Resolves with conservative care</li>
                            <li><strong>• Red flags:</strong> Require urgent evaluation</li>
                        </ul>
                    </div>
                    <div class="bg-blue-50 p-6 rounded-lg">
                        <h3 class="font-bold text-xl mb-3 text-blue-800"><i class="fas fa-clock mr-2"></i>Chronic Back
                            Pain</h3>
                        <ul class="space-y-2">
                            <li><strong>• Duration:</strong> >12 weeks</li>
                            <li><strong>• Complex etiology:</strong> Multifactorial causes</li>
                            <li><strong>• Often refractory:</strong> Requires multidisciplinary approach</li>
                            <li><strong>• Associated conditions:</strong> Depression, disability</li>
                            <li><strong>• Management:</strong> Long-term strategies needed</li>
                        </ul>
                    </div>
                </div>
                <div class="highlight-box mt-6">
                    <h3 class="font-bold text-lg"><i class="fas fa-lightbulb"></i> Key Point</h3>
                    <p>Most acute back pain is benign and mechanical. Chronic pain requires comprehensive evaluation for
                        underlying causes.</p>
                </div>
                <div class="nav-buttons">
                    <button class="btn btn-secondary" data-on-click="prevSlide()"><i class="fas fa-arrow-left"></i>
                        Previous</button>
                    <button class="btn" data-on-click="nextSlide()">Next <i class="fas fa-arrow-right"></i></button>
                </div>
            </div>
        </div>
    </div>

    <!-- Slide 4: Red Flags in Back Pain -->
    <div class="slide" id="slide4">
        <div class="container">
            <div class="header">
                <h1>Red Flags in Back Pain</h1>
                <p>Signs of Serious Pathology</p>
            </div>
            <div class="content">
                <h2 class="section-title">Warning Signs Requiring Urgent Evaluation</h2>
                <div class="grid grid-cols-2 gap-6">
                    <div class="bg-red-50 p-6 rounded-lg border-l-4 border-red-500">
                        <h3 class="font-bold text-xl mb-3 text-red-800"><i
                                class="fas fa-exclamation-circle mr-2"></i>Neurological Red Flags</h3>
                        <ul class="space-y-2">
                            <li><strong>• Progressive weakness:</strong> Motor deficits</li>
                            <li><strong>• Saddle anesthesia:</strong> Loss of perineal sensation</li>
                            <li><strong>• Bowel/bladder dysfunction:</strong> Urinary retention, incontinence</li>
                            <li><strong>• Cauda equina syndrome:</strong> Bilateral leg pain/weakness</li>
                            <li><strong>• Acute onset foot drop:</strong> L5 nerve root compression</li>
                        </ul>
                    </div>
                    <div class="bg-orange-50 p-6 rounded-lg border-l-4 border-orange-500">
                        <h3 class="font-bold text-xl mb-3 text-orange-800"><i class="fas fa-radiation mr-2"></i>Systemic
                            Red Flags</h3>
                        <ul class="space-y-2">
                            <li><strong>• Unexplained weight loss:</strong> >10% in 6 months</li>
                            <li><strong>• Fever/chills:</strong> Infectious etiology</li>
                            <li><strong>• Night sweats:</strong> Malignancy or infection</li>
                            <li><strong>• Age >50:</strong> Higher risk of serious pathology</li>
                            <li><strong>• History of cancer:</strong> Metastatic disease</li>
                        </ul>
                    </div>
                </div>
                <div class="highlight-box mt-6">
                    <h3 class="font-bold text-lg"><i class="fas fa-ambulance"></i> Emergency Department Evaluation</h3>
                    <p>Any red flag warrants immediate imaging and specialist consultation. Do not delay evaluation for
                        potentially life-threatening conditions.</p>
                </div>
                <div class="nav-buttons">
                    <button class="btn btn-secondary" data-on-click="prevSlide()"><i class="fas fa-arrow-left"></i>
                        Previous</button>
                    <button class="btn" data-on-click="nextSlide()">Next <i class="fas fa-arrow-right"></i></button>
                </div>
            </div>
        </div>
    </div>

    <!-- Slide 5: Initial Assessment -->
    <div class="slide" id="slide5">
        <div class="container">
            <div class="header">
                <h1>Initial Assessment</h1>
                <p>ED Evaluation of Back Pain</p>
            </div>
            <div class="content">
                <h2 class="section-title">Emergency Department Approach</h2>
                <div class="grid grid-cols-2 gap-6">
                    <div class="bg-blue-50 p-6 rounded-lg">
                        <h3 class="font-bold text-xl mb-3 text-blue-800"><i
                                class="fas fa-clipboard-list mr-2"></i>History Taking</h3>
                        <ul class="space-y-2">
                            <li><strong>• Onset & timing:</strong> Sudden vs gradual</li>
                            <li><strong>• Character:</strong> Sharp, dull, burning, radiating</li>
                            <li><strong>• Location:</strong> Midline vs paraspinal vs radicular</li>
                            <strong>• Aggravating factors:</strong> Movement, coughing, Valsalva</li>
                            <li><strong>• Associated symptoms:</strong> Fever, weight loss, incontinence</li>
                        </ul>
                    </div>
                    <div class="bg-green-50 p-6 rounded-lg">
                        <h3 class="font-bold text-xl mb-3 text-green-800"><i
                                class="fas fa-stethoscope mr-2"></i>Physical Examination</h3>
                        <ul class="space-y-2">
                            <li><strong>• Vital signs:</strong> Fever, tachycardia</li>
                            <li><strong>• Neurological exam:</strong> Strength, sensation, reflexes</li>
                            <li><strong>• Straight leg raise:</strong> Radiculopathy testing</li>
                            <li><strong>• Gait assessment:</strong> Balance and coordination</li>
                            <li><strong>• Rectal exam:</strong> If cauda equina suspected</li>
                        </ul>
                    </div>
                </div>
                <div class="highlight-box mt-6">
                    <h3 class="font-bold text-lg"><i class="fas fa-search"></i> Key Diagnostic Points</h3>
                    <p>Complete neurological examination is essential. Document baseline function before interventions.
                        Pain alone rarely requires imaging without red flags.</p>
                </div>
                <div class="nav-buttons">
                    <button class="btn btn-secondary" data-on-click="prevSlide()"><i class="fas fa-arrow-left"></i>
                        Previous</button>
                    <button class="btn" data-on-click="nextSlide()">Next <i class="fas fa-arrow-right"></i></button>
                </div>
            </div>
        </div>
    </div>

    <!-- Slide 6: Diagnostic Imaging -->
    <div class="slide" id="slide6">
        <div class="container">
            <div class="header">
                <h1>Diagnostic Imaging</h1>
                <p>When & What to Order</p>
            </div>
            <div class="content">
                <h2 class="section-title">Evidence-Based Imaging Guidelines</h2>
                <div class="grid grid-cols-2 gap-6">
                    <div class="bg-red-50 p-6 rounded-lg border-l-4 border-red-500">
                        <h3 class="font-bold text-xl mb-3 text-red-800"><i
                                class="fas fa-exclamation-triangle mr-2"></i>Immediate Imaging Required</h3>
                        <ul class="space-y-2">
                            <li><strong>• Red flags present:</strong> MRI spine</li>
                            <li><strong>• Progressive neurological deficits:</strong> Urgent MRI</li>
                            <li><strong>• Cauda equina syndrome:</strong> Immediate MRI and spine consultation</li>
                            <li><strong>• Trauma with back pain:</strong> CT spine if unstable</li>
                            <li><strong>• Suspected infection:</strong> MRI spine</li>
                        </ul>
                    </div>
                    <div class="bg-green-50 p-6 rounded-lg border-l-4 border-green-500">
                        <h3 class="font-bold text-xl mb-3 text-green-800"><i
                                class="fas fa-clock mr-2"></i>Delayed/Optional Imaging</h3>
                        <ul class="space-y-2">
                            <li><strong>• No red flags:</strong> No imaging needed initially</li>
                            <li><strong>• Persistent pain >6 weeks:</strong> Consider MRI</li>
                            <li><strong>• Radiculopathy:</strong> MRI if symptoms persist</li>
                            <li><strong>• Pre-operative planning:</strong> CT/MRI as indicated</li>
                            <li><strong>• Follow-up:</strong> Based on clinical course</li>
                        </ul>
                    </div>
                </div>
                <div class="highlight-box mt-6">
                    <h3 class="font-bold text-lg"><i class="fas fa-lightbulb"></i> ACP Guidelines (2017)</h3>
                    <p>Avoid routine imaging for acute back pain without red flags. Most cases resolve spontaneously.
                        Imaging does not improve outcomes and increases costs.</p>
                </div>
                <div class="nav-buttons">
                    <button class="btn btn-secondary" data-on-click="prevSlide()"><i class="fas fa-arrow-left"></i>
                        Previous</button>
                    <button class="btn" data-on-click="nextSlide()">Next <i class="fas fa-arrow-right"></i></button>
                </div>
            </div>
        </div>
    </div>

    <!-- Slide 7: Pharmacological Management -->
    <div class="slide" id="slide7">
        <div class="container">
            <div class="header">
                <h1>Pharmacological Management</h1>
                <p>Evidence-Based Pain Control</p>
            </div>
            <div class="content">
                <h2 class="section-title">First-Line Therapies</h2>
                <div class="grid grid-cols-2 gap-6">
                    <div class="bg-blue-50 p-6 rounded-lg">
                        <h3 class="font-bold text-xl mb-3 text-blue-800"><i class="fas fa-pills mr-2"></i>NSAIDs - First
                            Line</h3>
                        <ul class="space-y-2">
                            <li><strong>• Ibuprofen:</strong> 600-800mg TID (max 2400mg/day)</li>
                            <li><strong>• Naproxen:</strong> 500mg BID</li>
                            <li><strong>• Diclofenac:</strong> 50-75mg BID</li>
                            <li><strong>• Duration:</strong> 7-14 days</li>
                            <li><strong>• GI protection:</strong> PPI if risk factors</li>
                        </ul>
                    </div>
                    <div class="bg-green-50 p-6 rounded-lg">
                        <h3 class="font-bold text-xl mb-3 text-green-800"><i
                                class="fas fa-prescription-bottle mr-2"></i>Acetaminophen</h3>
                        <ul class="space-y-2">
                            <li><strong>• Dose:</strong> 500-1000mg QID (max 4000mg/day)</li>
                            <li><strong>• Combination:</strong> With NSAIDs for synergy</li>
                            <li><strong>• Liver function:</strong> Monitor in alcoholics</li>
                            <li><strong>• Duration:</strong> Short-term use</li>
                            <li><strong>• Pregnancy:</strong> Category B</li>
                        </ul>
                    </div>
                </div>
                <div class="highlight-box mt-6">
                    <h3 class="font-bold text-lg"><i class="fas fa-balance-scale"></i> Risk-Benefit Assessment</h3>
                    <p>NSAIDs provide superior pain relief but have more side effects. Start with NSAIDs for acute pain,
                        add acetaminophen if needed. Avoid opioids as first-line therapy.</p>
                </div>
                <div class="nav-buttons">
                    <button class="btn btn-secondary" data-on-click="prevSlide()"><i class="fas fa-arrow-left"></i>
                        Previous</button>
                    <button class="btn" data-on-click="nextSlide()">Next <i class="fas fa-arrow-right"></i></button>
                </div>
            </div>
        </div>
    </div>

    <!-- Slide 8: Opioid Management -->
    <div class="slide" id="slide8">
        <div class="container">
            <div class="header">
                <h1>Opioid Management</h1>
                <p>Appropriate Use in Back Pain</p>
            </div>
            <div class="content">
                <h2 class="section-title">When & How to Use Opioids</h2>
                <div class="grid grid-cols-2 gap-6">
                    <div class="bg-red-50 p-6 rounded-lg border-l-4 border-red-500">
                        <h3 class="font-bold text-xl mb-3 text-red-800"><i
                                class="fas fa-exclamation-circle mr-2"></i>Appropriate Indications</h3>
                        <ul class="space-y-2">
                            <li><strong>• Severe acute pain:</strong> After NSAIDs fail</li>
                            <li><strong>• Short duration:</strong> Brief, individualized course only when unavoidable</li>
                            <li><strong>• Clear endpoints:</strong> Functional improvement</li>
                            <li><strong>• Opioid-naive patients:</strong> Lowest dose first</li>
                            <li><strong>• Written agreement:</strong> Treatment plan</li>
                        </ul>
                    </div>
                    <div class="bg-orange-50 p-6 rounded-lg border-l-4 border-orange-500">
                        <h3 class="font-bold text-xl mb-3 text-orange-800"><i
                                class="fas fa-times-circle mr-2"></i>Contraindications & Risks</h3>
                        <ul class="space-y-2">
                            <li><strong>• Chronic pain:</strong> Avoid long-term use</li>
                            <li><strong>• History of addiction:</strong> High risk</li>
                            <li><strong>• Respiratory depression:</strong> Monitor closely</li>
                            <li><strong>• Constipation:</strong> Prophylaxis required</li>
                            <li><strong>• Dependence potential:</strong> Taper appropriately</li>
                        </ul>
                    </div>
                </div>
                <div class="highlight-box mt-6">
                    <h3 class="font-bold text-lg"><i class="fas fa-prescription"></i> Opioid Stewardship</h3>
                    <p>Avoid opioids for acute back pain when possible. If they are used, keep the course brief and
                        individualized, use the lowest effective dose, and consider naloxone for high-risk patients.</p>
                </div>
                <div class="nav-buttons">
                    <button class="btn btn-secondary" data-on-click="prevSlide()"><i class="fas fa-arrow-left"></i>
                        Previous</button>
                    <button class="btn" data-on-click="nextSlide()">Next <i class="fas fa-arrow-right"></i></button>
                </div>
            </div>
        </div>
    </div>

    <!-- Slide 9: Non-Pharmacological Therapies -->
    <div class="slide" id="slide9">
        <div class="container">
            <div class="header">
                <h1>Non-Pharmacological Therapies</h1>
                <p>Physical & Alternative Treatments</p>
            </div>
            <div class="content">
                <h2 class="section-title">Conservative Management Strategies</h2>
                <div class="grid grid-cols-2 gap-6">
                    <div class="bg-blue-50 p-6 rounded-lg">
                        <h3 class="font-bold text-xl mb-3 text-blue-800"><i class="fas fa-walking mr-2"></i>Activity &
                            Exercise</h3>
                        <ul class="space-y-2">
                            <li><strong>• Stay active:</strong> Avoid bed rest >2 days</li>
                            <li><strong>• Walking:</strong> Gradual increase in activity</li>
                            <li><strong>• Core strengthening:</strong> When acute pain subsides</li>
                            <li><strong>• Posture education:</strong> Ergonomics</li>
                            <li><strong>• Return to work:</strong> Modified duty if needed</li>
                        </ul>
                    </div>
                    <div class="bg-green-50 p-6 rounded-lg">
                        <h3 class="font-bold text-xl mb-3 text-green-800"><i
                                class="fas fa-thermometer-half mr-2"></i>Physical Modalities</h3>
                        <ul class="space-y-2">
                            <li><strong>• Heat therapy:</strong> Chronic pain relief</li>
                            <li><strong>• Cold therapy:</strong> Acute inflammation</li>
                            <li><strong>• Massage:</strong> Muscle relaxation</li>
                            <li><strong>• TENS:</strong> Limited evidence</li>
                            <li><strong>• Acupuncture:</strong> Alternative option</li>
                        </ul>
                    </div>
                </div>
                <div class="highlight-box mt-6">
                    <h3 class="font-bold text-lg"><i class="fas fa-users"></i> Patient Education</h3>
                    <p>Educate patients that staying active is better than bed rest. Most back pain resolves within 2-4
                        weeks. Fear of movement (kinesiophobia) worsens outcomes.</p>
                </div>
                <div class="nav-buttons">
                    <button class="btn btn-secondary" data-on-click="prevSlide()"><i class="fas fa-arrow-left"></i>
                        Previous</button>
                    <button class="btn" data-on-click="nextSlide()">Next <i class="fas fa-arrow-right"></i></button>
                </div>
            </div>
        </div>
    </div>

    <!-- Slide 10: Muscle Relaxants -->
    <div class="slide" id="slide10">
        <div class="container">
            <div class="header">
                <h1>Muscle Relaxants</h1>
                <p>Role in Acute Back Pain</p>
            </div>
            <div class="content">
                <h2 class="section-title">Evidence-Based Use</h2>
                <div class="grid grid-cols-2 gap-6">
                    <div class="bg-blue-50 p-6 rounded-lg">
                        <h3 class="font-bold text-xl mb-3 text-blue-800"><i class="fas fa-pills mr-2"></i>Common Agents
                        </h3>
                        <ul class="space-y-2">
                            <li><strong>• Cyclobenzaprine:</strong> 5-10mg TID, 2-3 weeks</li>
                            <li><strong>• Methocarbamol:</strong> 500-1000mg QID</li>
                            <li><strong>• Tizanidine:</strong> 2-4mg TID</li>
                            <li><strong>• Baclofen:</strong> 5-10mg TID</li>
                            <li><strong>• Carisoprodol:</strong> 250-350mg TID (controlled)</li>
                        </ul>
                    </div>
                    <div class="bg-orange-50 p-6 rounded-lg border-l-4 border-orange-500">
                        <h3 class="font-bold text-xl mb-3 text-orange-800"><i
                                class="fas fa-balance-scale mr-2"></i>Benefits vs Risks</h3>
                        <ul class="space-y-2">
                            <li><strong>• Modest benefit:</strong> 1-2 weeks only</li>
                            <li><strong>• Sedation:</strong> Common side effect</li>
                            <li><strong>• Anticholinergic:</strong> Dry mouth, constipation</li>
                            <li><strong>• Dependency:</strong> Carisoprodol risk</li>
                            <li><strong>• Limited evidence:</strong> Better than placebo but not NSAIDs</li>
                        </ul>
                    </div>
                </div>
                <div class="highlight-box mt-6">
                    <h3 class="font-bold text-lg"><i class="fas fa-lightbulb"></i> Clinical Guidelines</h3>
                    <p>Use muscle relaxants as adjunct therapy for short-term use only. Not first-line. Avoid in elderly
                        due to falls risk. Cyclobenzaprine most commonly prescribed despite limited evidence.</p>
                </div>
                <div class="nav-buttons">
                    <button class="btn btn-secondary" data-on-click="prevSlide()"><i class="fas fa-arrow-left"></i>
                        Previous</button>
                    <button class="btn" data-on-click="nextSlide()">Next <i class="fas fa-arrow-right"></i></button>
                </div>
            </div>
        </div>
    </div>

    <!-- Slide 11: Epidural Steroid Injections -->
    <div class="slide" id="slide11">
        <div class="container">
            <div class="header">
                <h1>Epidural Steroid Injections</h1>
                <p>Interventional Pain Management</p>
            </div>
            <div class="content">
                <h2 class="section-title">Evidence-Based Indications</h2>
                <div class="grid grid-cols-2 gap-6">
                    <div class="bg-blue-50 p-6 rounded-lg">
                        <h3 class="font-bold text-xl mb-3 text-blue-800"><i class="fas fa-syringe mr-2"></i>Indications
                        </h3>
                        <ul class="space-y-2">
                            <li><strong>• Radiculopathy:</strong> 6-12 weeks duration</li>
                            <li><strong>• Failed conservative therapy:</strong> NSAIDs, PT</li>
                            <li><strong>• Significant functional impairment:</strong> Work/sports</li>
                            <li><strong>• MRI correlation:</strong> Nerve root compression</li>
                            <li><strong>• Diagnostic and therapeutic:</strong> Both purposes</li>
                        </ul>
                    </div>
                    <div class="bg-green-50 p-6 rounded-lg">
                        <h3 class="font-bold text-xl mb-3 text-green-800"><i class="fas fa-chart-line mr-2"></i>Expected
                            Outcomes</h3>
                        <ul class="space-y-2">
                            <li><strong>• Pain relief:</strong> 50-80% success rate</li>
                            <li><strong>• Duration:</strong> 3-6 months typically</li>
                            <li><strong>• Functional improvement:</strong> Return to activity</li>
                            <li><strong>• Avoid surgery:</strong> In select cases</li>
                            <li><strong>• Repeat injections:</strong> If initial success</li>
                        </ul>
                    </div>
                </div>
                <div class="highlight-box mt-6">
                    <h3 class="font-bold text-lg"><i class="fas fa-exclamation-triangle"></i> Important Considerations
                    </h3>
                    <p>ESI provides short-to-medium term relief. Not a cure. Risk of complications including infection,
                        bleeding, nerve damage. Consider after 6 weeks of failed conservative therapy.</p>
                </div>
                <div class="nav-buttons">
                    <button class="btn btn-secondary" data-on-click="prevSlide()"><i class="fas fa-arrow-left"></i>
                        Previous</button>
                    <button class="btn" data-on-click="nextSlide()">Next <i class="fas fa-arrow-right"></i></button>
                </div>
            </div>
        </div>
    </div>

    <!-- Slide 12: Surgical Indications -->
    <div class="slide" id="slide12">
        <div class="container">
            <div class="header">
                <h1>Surgical Indications</h1>
                <p>When Surgery is Considered</p>
            </div>
            <div class="content">
                <h2 class="section-title">Surgical vs Conservative Management</h2>
                <div class="grid grid-cols-2 gap-6">
                    <div class="bg-red-50 p-6 rounded-lg border-l-4 border-red-500">
                        <h3 class="font-bold text-xl mb-3 text-red-800"><i class="fas fa-user-md mr-2"></i>Absolute
                            Indications</h3>
                        <ul class="space-y-2">
                            <li><strong>• Cauda equina syndrome:</strong> Emergency surgery</li>
                            <li><strong>• Progressive neurological deficit:</strong> Weakness progression</li>
                            <li><strong>• Spinal instability:</strong> Trauma, tumor</li>
                            <li><strong>• Infection:</strong> Epidural abscess</li>
                            <li><strong>• Malignancy:</strong> Cord compression</li>
                        </ul>
                    </div>
                    <div class="bg-orange-50 p-6 rounded-lg border-l-4 border-orange-500">
                        <h3 class="font-bold text-xl mb-3 text-orange-800"><i class="fas fa-clock mr-2"></i>Relative
                            Indications</h3>
                        <ul class="space-y-2">
                            <li><strong>• Persistent radiculopathy:</strong> >12 weeks, failed ESI</li>
                            <li><strong>• Severe pain:</strong> Refractory to all treatments</li>
                            <li><strong>• Functional disability:</strong> Unable to work</li>
                            <li><strong>• MRI findings:</strong> Correlate with symptoms</li>
                            <li><strong>• Patient preference:</strong> After informed discussion</li>
                        </ul>
                    </div>
                </div>
                <div class="highlight-box mt-6">
                    <h3 class="font-bold text-lg"><i class="fas fa-balance-scale"></i> Surgical Decision-Making</h3>
                    <p>Surgery is not first-line for most back pain. Consider after comprehensive conservative
                        management fails. Microdiscectomy success rate ~90% for appropriate candidates.</p>
                </div>
                <div class="nav-buttons">
                    <button class="btn btn-secondary" data-on-click="prevSlide()"><i class="fas fa-arrow-left"></i>
                        Previous</button>
                    <button class="btn" data-on-click="nextSlide()">Next <i class="fas fa-arrow-right"></i></button>
                </div>
            </div>
        </div>
    </div>

    <!-- Slide 13: Chronic Back Pain Management -->
    <div class="slide" id="slide13">
        <div class="container">
            <div class="header">
                <h1>Chronic Back Pain Management</h1>
                <p>Multidisciplinary Approach</p>
            </div>
            <div class="content">
                <h2 class="section-title">Long-Term Strategies</h2>
                <div class="grid grid-cols-2 gap-6">
                    <div class="bg-blue-50 p-6 rounded-lg">
                        <h3 class="font-bold text-xl mb-3 text-blue-800"><i
                                class="fas fa-users mr-2"></i>Multidisciplinary Care</h3>
                        <ul class="space-y-2">
                            <li><strong>• Physical therapy:</strong> Core strengthening, flexibility</li>
                            <li><strong>• Pain management:</strong> Interventional procedures</li>
                            <li><strong>• Psychology:</strong> Cognitive behavioral therapy</li>
                            <li><strong>• Occupational therapy:</strong> Ergonomics, adaptive equipment</li>
                            <li><strong>• Case management:</strong> Coordination of care</li>
                        </ul>
                    </div>
                    <div class="bg-green-50 p-6 rounded-lg">
                        <h3 class="font-bold text-xl mb-3 text-green-800"><i class="fas fa-brain mr-2"></i>Behavioral
                            Strategies</h3>
                        <ul class="space-y-2">
                            <li><strong>• Pain education:</strong> Understanding chronic pain</li>
                            <li><strong>• Activity pacing:</strong> Balance activity/rest</li>
                            <li><strong>• Stress management:</strong> Mindfulness, relaxation</li>
                            <li><strong>• Sleep hygiene:</strong> Essential for pain control</li>
                            <li><strong>• Social support:</strong> Family, community resources</li>
                        </ul>
                    </div>
                </div>
                <div class="highlight-box mt-6">
                    <h3 class="font-bold text-lg"><i class="fas fa-lightbulb"></i> Key Principle</h3>
                    <p>Chronic pain is a biopsychosocial condition requiring comprehensive management. Focus on function
                        rather than pain elimination. Early multidisciplinary intervention improves outcomes.</p>
                </div>
                <div class="nav-buttons">
                    <button class="btn btn-secondary" data-on-click="prevSlide()"><i class="fas fa-arrow-left"></i>
                        Previous</button>
                    <button class="btn" data-on-click="nextSlide()">Next <i class="fas fa-arrow-right"></i></button>
                </div>
            </div>
        </div>
    </div>

    <!-- Slide 14: Special Populations -->
    <div class="slide" id="slide14">
        <div class="container">
            <div class="header">
                <h1>Special Populations</h1>
                <p>Considerations in Unique Patients</p>
            </div>
            <div class="content">
                <h2 class="section-title">Tailored Management Approaches</h2>
                <div class="grid grid-cols-2 gap-6">
                    <div class="bg-purple-50 p-6 rounded-lg">
                        <h3 class="font-bold text-xl mb-3 text-purple-800"><i class="fas fa-female mr-2"></i>Pregnancy
                        </h3>
                        <ul class="space-y-2">
                            <li><strong>• Acetaminophen:</strong> First-line, safe in pregnancy</li>
                            <li><strong>• Physical therapy:</strong> Pelvic floor, posture</li>
                            <li><strong>• Avoid NSAIDs:</strong> After 30 weeks gestation</li>
                            <li><strong>• Support belts:</strong> For SI joint pain</li>
                            <li><strong>• Imaging:</strong> MRI preferred over CT</li>
                        </ul>
                    </div>
                    <div class="bg-indigo-50 p-6 rounded-lg">
                        <h3 class="font-bold text-xl mb-3 text-indigo-800"><i class="fas fa-user-plus mr-2"></i>Elderly
                            Patients</h3>
                        <ul class="space-y-2">
                            <li><strong>• Age-related changes:</strong> Degenerative disease common</li>
                            <li><strong>• Falls risk:</strong> Avoid sedating medications</li>
                            <li><strong>• Osteoporosis:</strong> Compression fractures</li>
                            <li><strong>• Polypharmacy:</strong> Drug interactions</li>
                            <li><strong>• Functional assessment:</strong> ADLs, mobility</li>
                        </ul>
                    </div>
                </div>
                <div class="highlight-box mt-6">
                    <h3 class="font-bold text-lg"><i class="fas fa-users"></i> Additional Considerations</h3>
                    <p>Consider underlying conditions: sickle cell disease, HIV, IV drug use. Cultural factors affect
                        pain expression and treatment preferences. Language barriers require interpreter services.</p>
                </div>
                <div class="nav-buttons">
                    <button class="btn btn-secondary" data-on-click="prevSlide()"><i class="fas fa-arrow-left"></i>
                        Previous</button>
                    <button class="btn" data-on-click="nextSlide()">Next <i class="fas fa-arrow-right"></i></button>
                </div>
            </div>
        </div>
    </div>

    <!-- Slide 15: Opioid Crisis & Alternatives -->
    <div class="slide" id="slide15">
        <div class="container">
            <div class="header">
                <h1>Opioid Crisis & Alternatives</h1>
                <p>Safe Pain Management Strategies</p>
            </div>
            <div class="content">
                <h2 class="section-title">Addressing the Epidemic</h2>
                <div class="grid grid-cols-2 gap-6">
                    <div class="bg-red-50 p-6 rounded-lg border-l-4 border-red-500">
                        <h3 class="font-bold text-xl mb-3 text-red-800"><i
                                class="fas fa-exclamation-triangle mr-2"></i>Opioid Risks</h3>
                        <ul class="space-y-2">
                            <li><strong>• Addiction potential:</strong> 1 in 4 chronic users</li>
                            <li><strong>• Overdose deaths:</strong> 100,000+ annually (US)</li>
                            <li><strong>• Tolerance & dependence:</strong> Develops quickly</li>
                            <li><strong>• Respiratory depression:</strong> Fatal complication</li>
                            <li><strong>• Iatrogenic epidemic:</strong> Medical prescriptions</li>
                        </ul>
                    </div>
                    <div class="bg-green-50 p-6 rounded-lg">
                        <h3 class="font-bold text-xl mb-3 text-green-800"><i
                                class="fas fa-plus-circle mr-2"></i>Non-Opioid Alternatives</h3>
                        <ul class="space-y-2">
                            <li><strong>• NSAIDs + acetaminophen:</strong> First-line combination</li>
                            <li><strong>• Topical agents:</strong> Lidocaine, capsaicin patches</li>
                            <li><strong>• Antidepressants:</strong> SNRIs for neuropathic pain</li>
                            <li><strong>• Anticonvulsants:</strong> Not routine; consider only selected neuropathic cases
                                after weighing modest benefit and side effects</li>
                            <li><strong>• Physical therapy:</strong> Most effective long-term</li>
                        </ul>
                    </div>
                </div>
                <div class="highlight-box mt-6">
                    <h3 class="font-bold text-lg"><i class="fas fa-hand-holding-heart"></i> Patient-Centered Care</h3>
                    <p>Discuss opioid risks upfront. Use shared decision-making. Consider Prescription Drug Monitoring
                        Programs. Naloxone co-prescription for high-risk patients.</p>
                </div>
                <div class="nav-buttons">
                    <button class="btn btn-secondary" data-on-click="prevSlide()"><i class="fas fa-arrow-left"></i>
                        Previous</button>
                    <button class="btn" data-on-click="nextSlide()">Next <i class="fas fa-arrow-right"></i></button>
                </div>
            </div>
        </div>
    </div>

    <!-- Slide 16: Patient Education -->
    <div class="slide" id="slide16">
        <div class="container">
            <div class="header">
                <h1>Patient Education</h1>
                <p>Empowering Patients in Recovery</p>
            </div>
            <div class="content">
                <h2 class="section-title">Essential Teaching Points</h2>
                <div class="grid grid-cols-2 gap-6">
                    <div class="bg-blue-50 p-6 rounded-lg">
                        <h3 class="font-bold text-xl mb-3 text-blue-800"><i class="fas fa-info-circle mr-2"></i>Key
                            Messages</h3>
                        <ul class="space-y-2">
                            <li><strong>• Most back pain resolves:</strong> 80-90% in 6 weeks</li>
                            <li><strong>• Stay active:</strong> Bed rest worsens outcomes</li>
                            <li><strong>• Pain ≠ damage:</strong> Acute pain is protective</li>
                            <li><strong>• Fear avoidance:</strong> Kinesiophobia prolongs pain</li>
                            <li><strong>• Gradual return:</strong> To normal activities</li>
                        </ul>
                    </div>
                    <div class="bg-green-50 p-6 rounded-lg">
                        <h3 class="font-bold text-xl mb-3 text-green-800"><i
                                class="fas fa-clipboard-check mr-2"></i>Discharge Instructions</h3>
                        <ul class="space-y-2">
                            <li><strong>• Follow-up:</strong> Primary care in 1-2 weeks</li>
                            <li><strong>• Red flag awareness:</strong> When to return immediately</li>
                            <li><strong>• Medication adherence:</strong> As prescribed</li>
                            <li><strong>• Activity progression:</strong> Gradual increase</li>
                            <li><strong>• Emergency contact:</strong> If symptoms worsen</li>
                        </ul>
                    </div>
                </div>
                <div class="highlight-box mt-6">
                    <h3 class="font-bold text-lg"><i class="fas fa-comments"></i> Communication is Key</h3>
                    <p>Use plain language. Provide written instructions. Address concerns about serious disease. Set
                        realistic expectations. Encourage questions and follow-up.</p>
                </div>
                <div class="nav-buttons">
                    <button class="btn btn-secondary" data-on-click="prevSlide()"><i class="fas fa-arrow-left"></i>
                        Previous</button>
                    <button class="btn" data-on-click="nextSlide()">Next <i class="fas fa-arrow-right"></i></button>
                </div>
            </div>
        </div>
    </div>

    <!-- Slide 17: Case Studies -->
    <div class="slide" id="slide17">
        <div class="container">
            <div class="header">
                <h1>Case Studies</h1>
                <p>Applying Knowledge to Clinical Scenarios</p>
            </div>
            <div class="content">
                <h2 class="section-title">Real-World Application</h2>
                <div class="space-y-6">
                    <div class="bg-blue-50 p-6 rounded-lg">
                        <h3 class="font-bold text-lg mb-3 text-blue-800"><i class="fas fa-user-injured mr-2"></i> Case
                            1: Acute Mechanical Back Pain</h3>
                        <p><strong>Scenario:</strong> 35-year-old male, sudden onset low back pain lifting boxes. No red
                            flags, normal exam.</p>
                        <p><strong>Management:</strong> NSAIDs + acetaminophen, stay active, PT referral, follow-up in 2
                            weeks.</p>
                    </div>
                    <div class="bg-red-50 p-6 rounded-lg border-l-4 border-red-500">
                        <h3 class="font-bold text-lg mb-3 text-red-800"><i class="fas fa-ambulance mr-2"></i> Case 2:
                            Cauda Equina Syndrome</h3>
                        <p><strong>Scenario:</strong> 65-year-old female, back pain + bilateral leg weakness + urinary
                            retention.</p>
                        <p><strong>Management:</strong> Immediate MRI, emergent neurosurgery consultation, bladder
                            assessment if retention is present, and decompression without delay when confirmed.</p>
                    </div>
                    <div class="bg-green-50 p-6 rounded-lg">
                        <h3 class="font-bold text-lg mb-3 text-green-800"><i class="fas fa-procedures mr-2"></i> Case 3:
                            Chronic Radiculopathy</h3>
                        <p><strong>Scenario:</strong> 50-year-old male, 3 months leg pain despite conservative
                            treatment, MRI shows herniated disc.</p>
                        <p><strong>Management:</strong> Epidural steroid injection, consider surgery if no improvement.
                        </p>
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

    <!-- Slide 22: Quiz Introduction -->
    <div class="slide" id="slide22">
        <div class="container">
            <div class="header">
                <h1>Knowledge Assessment</h1>
                <p>Time to Test Your Understanding</p>
            </div>
            <div class="content">
                <h2 class="section-title">Quiz Instructions</h2>
                <div class="bg-blue-50 p-6 rounded-lg text-center">
                    <i class="fas fa-question-circle text-4xl text-blue-600 mb-4"></i>
                    <p class="text-lg mb-4">You've covered comprehensive back pain management. Now test your knowledge
                        with our interactive quiz.</p>
                    <p class="text-sm text-gray-600">The quiz consists of 5 questions covering key concepts from this
                        course.</p>
                </div>

                <div class="text-center mt-6">
                    <button class="btn" data-on-click="nextSlide()">Begin Quiz <i class="fas fa-question-circle"></i></button>
                </div>

                <div class="nav-buttons">
                    <button class="btn btn-secondary" data-on-click="prevSlide()"><i class="fas fa-arrow-left"></i>
                        Previous</button>
                    <button class="btn" data-on-click="nextSlide()">Begin Quiz <i class="fas fa-question-circle"></i></button>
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
                <h2 class="section-title">A 42-year-old construction worker presents to the ED with acute low back pain
                    after lifting heavy equipment. He reports no radiation to legs, no weakness, and no bowel/bladder
                    symptoms. Vital signs are normal. What is the most appropriate initial management?</h2>
                <div class="space-y-3 mt-6">
                    <div class="quiz-option" data-on-click="selectQuizAnswer(this, 0, 1)">
                        <span class="font-bold mr-3">A.</span> Order immediate lumbar MRI to rule out herniated disc
                    </div>
                    <div class="quiz-option" data-on-click="selectQuizAnswer(this, 1, 1)">
                        <span class="font-bold mr-3">B.</span> Prescribe hydrocodone 5mg every 6 hours for breakthrough
                        pain
                    </div>
                    <div class="quiz-option" data-on-click="selectQuizAnswer(this, 2, 1)">
                        <span class="font-bold mr-3">C.</span> Provide ibuprofen 600mg TID, acetaminophen 1000mg QID,
                        and encourage staying active
                    </div>
                    <div class="quiz-option" data-on-click="selectQuizAnswer(this, 3, 1)">
                        <span class="font-bold mr-3">D.</span> Order lumbosacral X-rays and refer for epidural steroid
                        injection
                    </div>
                </div>
                <div id="quizExplanation1" class="quiz-explanation mt-6" style="display: none;">
                    <h4>Correct! Provide ibuprofen 600mg TID, acetaminophen 1000mg QID, and encourage staying active
                    </h4>
                    <p>Correct. This patient has acute mechanical low back pain without red flags. NSAIDs and
                        acetaminophen are first-line therapy. Avoid opioids for acute pain when possible. No imaging is
                        needed initially unless red flags or progressive neurologic findings develop. Activity is
                        encouraged over bed rest.</p>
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
                <h2 class="section-title">A 68-year-old female with osteoporosis presents with severe back pain after a
                    ground-level fall. She reports bilateral leg weakness and difficulty urinating. What is the most
                    concerning diagnosis?</h2>
                <div class="space-y-3 mt-6">
                    <div class="quiz-option" data-on-click="selectQuizAnswer(this, 0, 2)">
                        <span class="font-bold mr-3">A.</span> Muscle strain requiring NSAIDs and physical therapy
                    </div>
                    <div class="quiz-option" data-on-click="selectQuizAnswer(this, 1, 2)">
                        <span class="font-bold mr-3">B.</span> Vertebral compression fracture needing pain control and
                        calcium supplementation
                    </div>
                    <div class="quiz-option" data-on-click="selectQuizAnswer(this, 2, 2)">
                        <span class="font-bold mr-3">C.</span> Cauda equina syndrome requiring immediate MRI and
                        surgical consultation
                    </div>
                    <div class="quiz-option" data-on-click="selectQuizAnswer(this, 3, 2)">
                        <span class="font-bold mr-3">D.</span> Sciatica that can be managed with oral steroids and bed
                        rest
                    </div>
                </div>
                <div id="quizExplanation2" class="quiz-explanation mt-6" style="display: none;">
                    <h4>Correct! Cauda equina syndrome requiring immediate MRI and surgical consultation</h4>
                    <p>Correct. This patient has multiple red flags: age >65, osteoporosis, fall mechanism, bilateral
                        leg weakness, and urinary retention. These strongly suggest cauda equina syndrome requiring
                        emergent MRI and urgent neurosurgical evaluation. Decompression should not be delayed when CES is
                        suspected.</p>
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
                <h2 class="section-title">A 35-year-old male presents with acute low back pain radiating down his right
                    leg. He has no weakness, numbness, or bowel/bladder symptoms. Pain is 8/10 and worse with movement.
                    What is the most appropriate ED management plan?</h2>
                <div class="space-y-3 mt-6">
                    <div class="quiz-option" data-on-click="selectQuizAnswer(this, 0, 3)">
                        <span class="font-bold mr-3">A.</span> Oral opioids (oxycodone 5mg q4-6h) and strict bed rest
                        for 48 hours
                    </div>
                    <div class="quiz-option" data-on-click="selectQuizAnswer(this, 1, 3)">
                        <span class="font-bold mr-3">B.</span> Muscle relaxants (cyclobenzaprine 10mg TID) and immediate
                        lumbar MRI
                    </div>
                    <div class="quiz-option" data-on-click="selectQuizAnswer(this, 2, 3)">
                        <span class="font-bold mr-3">C.</span> NSAIDs (ibuprofen 600mg TID), acetaminophen, and
                        education about staying active
                    </div>
                    <div class="quiz-option" data-on-click="selectQuizAnswer(this, 3, 3)">
                        <span class="font-bold mr-3">D.</span> Immediate epidural steroid injection and referral to
                        spine surgeon
                    </div>
                </div>
                <div id="quizExplanation3" class="quiz-explanation mt-6" style="display: none;">
                    <h4>Correct! NSAIDs (ibuprofen 600mg TID), acetaminophen, and education about staying active</h4>
                    <p>Correct. This patient has acute radiculopathy without red flags. NSAIDs are first-line (ibuprofen
                        600-800mg TID). Acetaminophen can be added. Educate patients to stay active rather than bed
                        rest. No imaging is needed initially unless red flags or progressive neurologic findings develop.
                        Avoid opioids as first-line due to dependency risk.</p>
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
                <h2 class="section-title">A 55-year-old female has had chronic low back pain for 3 months despite
                    NSAIDs, physical therapy, and activity modification. She now has right leg pain with numbness. MRI
                    shows L4-L5 disc herniation with nerve root compression. What is the most appropriate next step?
                </h2>
                <div class="space-y-3 mt-6">
                    <div class="quiz-option" data-on-click="selectQuizAnswer(this, 0, 4)">
                        <span class="font-bold mr-3">A.</span> Immediate lumbar laminectomy and discectomy
                    </div>
                    <div class="quiz-option" data-on-click="selectQuizAnswer(this, 1, 4)">
                        <span class="font-bold mr-3">B.</span> Transforaminal epidural steroid injection
                    </div>
                    <div class="quiz-option" data-on-click="selectQuizAnswer(this, 2, 4)">
                        <span class="font-bold mr-3">C.</span> Long-term opioid therapy (morphine ER)
                    </div>
                    <div class="quiz-option" data-on-click="selectQuizAnswer(this, 3, 4)">
                        <span class="font-bold mr-3">D.</span> Radiofrequency ablation of the nerve root
                    </div>
                </div>
                <div id="quizExplanation4" class="quiz-explanation mt-6" style="display: none;">
                    <h4>Correct! Transforaminal epidural steroid injection</h4>
                    <p>Correct. For subacute/chronic radiculopathy (6-12 weeks) after failed conservative therapy,
                        epidural steroid injections are appropriate before considering surgery. They provide short-term
                        relief and can be diagnostic. Surgery is reserved for progressive neurological deficits, cauda
                        equina syndrome, or refractory pain.</p>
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
                <h2 class="section-title">You are working in a busy ED when a 28-year-old male presents with acute low
                    back pain after playing basketball. He has no red flags, normal exam except for paraspinal
                    tenderness, and normal vital signs. He demands "strong pain medication" and mentions he has chronic
                    pain from a previous injury. What is your best approach?</h2>
                <div class="space-y-3 mt-6">
                    <div class="quiz-option" data-on-click="selectQuizAnswer(this, 0, 5)">
                        <span class="font-bold mr-3">A.</span> Prescribe hydrocodone/acetaminophen and schedule
                        follow-up with pain management
                    </div>
                    <div class="quiz-option" data-on-click="selectQuizAnswer(this, 1, 5)">
                        <span class="font-bold mr-3">B.</span> Order lumbar MRI to evaluate for disc herniation given
                        his chronic pain history
                    </div>
                    <div class="quiz-option" data-on-click="selectQuizAnswer(this, 2, 5)">
                        <span class="font-bold mr-3">C.</span> Provide NSAIDs, discuss opioid risks, arrange primary
                        care follow-up, and educate about staying active
                    </div>
                    <div class="quiz-option" data-on-click="selectQuizAnswer(this, 3, 5)">
                        <span class="font-bold mr-3">D.</span> Admit for pain control and consult physical medicine for
                        immediate therapy
                    </div>
                </div>
                <div id="quizExplanation5" class="quiz-explanation mt-6" style="display: none;">
                    <h4>Correct! Provide NSAIDs, discuss opioid risks, arrange primary care follow-up, and educate about
                        staying active</h4>
                    <p>Correct. This is opioid-naive acute pain - avoid starting opioids despite patient request. NSAIDs
                        are first-line. Discuss opioid risks and alternatives. Chronic pain history doesn't change acute
                        management. No admission needed for mechanical back pain. Primary care follow-up in 1-2 weeks is
                        appropriate.</p>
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

    <!-- Slide 28: References -->
    <div class="slide" id="slide28">
        <div class="container">
            <div class="header">
                <h1>References</h1>
                <p>Evidence-Based Practice</p>
            </div>
            <div class="content">
                <h2 class="section-title">Key Guidelines and Studies</h2>
                <div class="grid grid-cols-2 gap-4 mb-6">
                    <div class="bg-blue-50 p-4 rounded-lg">
                        <h4 class="font-bold text-blue-800">American College of Physicians (ACP) Guidelines</h4>
                        <ul class="space-y-1 text-sm">
                            <li>• Qaseem A, et al. Noninvasive Treatments for Acute, Subacute, and Chronic Low Back
                                Pain. Ann Intern Med. 2017</li>
                            <li>• Chou R, et al. Diagnosis and Treatment of Low Back Pain. AHRQ 2016</li>
                        </ul>
                    </div>
                    <div class="bg-green-50 p-4 rounded-lg">
                        <h4 class="font-bold text-green-800">American Pain Society (APS)</h4>
                        <ul class="space-y-1 text-sm">
                            <li>• Chou R, et al. Clinical Guidelines for Chronic Opioid Therapy. J Pain. 2009</li>
                            <li>• Pain management in the emergency department position statement</li>
                        </ul>
                    </div>
                    <div class="bg-purple-50 p-4 rounded-lg">
                        <h4 class="font-bold text-purple-800">CDC Guidelines</h4>
                        <ul class="space-y-1 text-sm">
                            <li>• CDC Guideline for Prescribing Opioids. MMWR 2016</li>
                            <li>• Updated CDC Clinical Practice Guideline. 2022</li>
                        </ul>
                    </div>
                    <div class="bg-orange-50 p-4 rounded-lg">
                        <h4 class="font-bold text-orange-800">Additional References</h4>
                        <ul class="space-y-1 text-sm">
                            <li>• Rosen's Emergency Medicine (9th ed.)</li>
                            <li>• Tintinalli's Emergency Medicine (9th ed.)</li>
                        </ul>
                    </div>
                </div>
                <div class="grid grid-cols-2 gap-6">
                    <div class="bg-teal-50 p-4 rounded-lg">
                        <h3 class="font-bold text-lg mb-2 text-teal-800"><i class="fas fa-book-medical mr-2"></i>Patient
                            Education</h3>
                        <ul class="text-sm space-y-1">
                            <li>• Low Back Pain Fact Sheet (NIH/NIAMS)</li>
                            <li>• McKenzie method exercise guides</li>
                            <li>• Ergonomics and workplace modifications</li>
                            <li>• Pain management apps</li>
                        </ul>
                    </div>
                    <div class="bg-indigo-50 p-4 rounded-lg">
                        <h3 class="font-bold text-lg mb-2 text-indigo-800"><i class="fas fa-users mr-2"></i>Support
                            Resources</h3>
                        <ul class="text-sm space-y-1">
                            <li>• Physical therapy referral</li>
                            <li>• Pain management clinics</li>
                            <li>• Chronic pain support groups</li>
                            <li>• Occupational therapy programs</li>
                        </ul>
                    </div>
                </div>
                <div class="text-center mt-6 text-sm text-gray-500">
                    <p>This course is based on current evidence-based guidelines and best practices in emergency
                        medicine.</p>
                </div>
                <div class="flex justify-between mt-6">
                    <button class="btn btn-secondary" data-on-click="prevSlide()"><i class="fas fa-arrow-left"></i>
                        Previous</button>
                    <button class="btn js-complete-btn" data-on-click="handleCourseCompletion()">Mark as Complete <i
                            class="fas fa-check-circle"></i></button>
                    <button class="btn" data-on-click="resetPresentation()">Restart <i class="fas fa-redo"></i></button>
                </div>
            </div>
        </div>
    </div>
    <?php renderLegacyCourseShellEnd(); ?>

    <script nonce="<?php echo $cspNonce; ?>">let currentSlide = 1;
        const totalSlides = 28;

        function selectQuizAnswer(element, selectedIndex, questionNumber) {
            const options = element.parentNode.querySelectorAll('.quiz-option');
            const correctAnswers = [2, 2, 2, 1, 2]; // Correct answers for questions 1-5 (0-indexed: C, C, C, B, C)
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



        function showCopyrightInfo() {
            alert('© 2026 Emergency Medicine Education Platform\n\nAll content is for educational purposes only and is not intended as medical advice.\n\nCreated by AAliMD 🇸🇦\n\nReferences and guidelines cited are current as of 2026.');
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
    <li style="margin:0.35rem 0;"><a href="https://pubmed.ncbi.nlm.nih.gov/33353648/" target="_blank" rel="noopener noreferrer" style="color:#1d4ed8;text-decoration:underline;">ACEP clinical policy: adult ED nontraumatic back pain</a></li>
    <li style="margin:0.35rem 0;"><a href="https://pubmed.ncbi.nlm.nih.gov/33353648/" target="_blank" rel="noopener noreferrer" style="color:#1d4ed8;text-decoration:underline;">Imaging stewardship for low-risk mechanical back pain</a></li>
    <li style="margin:0.35rem 0;"><a href="https://www.nice.org.uk/guidance/ng59" target="_blank" rel="noopener noreferrer" style="color:#1d4ed8;text-decoration:underline;">NICE low back pain and sciatica guidance context</a></li>
    <li style="margin:0.35rem 0;"><a href="https://www.acep.org/patient-care/clinical-policies/" target="_blank" rel="noopener noreferrer" style="color:#1d4ed8;text-decoration:underline;">ACEP clinical policies and emergency care guidance</a></li>
    <li style="margin:0.35rem 0;"><a href="https://cpr.heart.org/en/resuscitation-science/cpr-and-ecc-guidelines" target="_blank" rel="noopener noreferrer" style="color:#1d4ed8;text-decoration:underline;">AHA CPR & ECC guidelines hub</a></li>
  </ul>
  <p style="font-size:0.75rem;color:#64748b;margin:0.75rem 0 0 0;">Evidence trail last reviewed: 2026-07 (portfolio quality pass). Educational content — not a substitute for clinical judgment.</p>
</section>

</body>

</html>
