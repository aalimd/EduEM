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
$courseTitle = 'Back Pain Evaluation and Management';
$courseSubtitle = 'Clinical Assessment & Management';
$courseId = (int) ($course_id ?? 0);
$authorName = 'AAliMD';
$courseYear = '2026';
$totalSlides = 28;
$estimatedMinutes = 24;
$backToCoursesUrl = rtrim(getBasePath(), '/') . '/student/courses.php';
$backLinkLabel = 'Back to Courses';
$bookmarkConfig = buildLegacyCourseBookmarkConfig($courseId, 'BackPain');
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
            --primary: #0d9488;
            --secondary: #0f766e;
            --success: #22c55e;
            --warning: #f59e0b;
            --info: #06b6d4;
            --light: #fefefe;
            --dark: #0f172a;
            --accent: #14b8a6;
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
            background: linear-gradient(135deg, #0f172a, #0d9488);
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

        :is(html[data-theme="dark"], html.dark-mode, body.dark-mode, .dark-mode) .bg-white {
            background-color: #1e293b !important;
            color: #f8fafc !important;
            border: 1px solid #475569;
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
                <h1><i class="fas fa-backbone pulse"></i> <?php echo htmlspecialchars($courseTitle, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8'); ?></h1>
                <p><?php echo htmlspecialchars($courseSubtitle, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8'); ?> | <?php echo $courseYear; ?> Edition</p>
                <p>A Core Concepts Guide for Emergency Medicine</p>
            </div>
            <div class="content">
                <h2 class="section-title">A Common and Challenging Presentation</h2>
                <p class="text-lg text-gray-600 mb-6">Back pain is one of the most common complaints in the Emergency
                    Department. While most cases are benign, serious pathology must be identified and treated promptly.
                </p>
                <div class="icon-container">
                    <div class="icon-card"><i class="fas fa-exclamation-triangle text-red-500"></i>
                        <h3 class="font-bold text-xl mb-2">Red Flags</h3>
                        <p>Symptoms requiring urgent evaluation and imaging.</p>
                    </div>
                    <div class="icon-card"><i class="fas fa-search text-blue-500"></i>
                        <h3 class="font-bold text-xl mb-2">Systematic Approach</h3>
                        <p>History, physical exam, and appropriate testing.</p>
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
                <p class="text-lg text-gray-600 mb-6">This course covers essential medical knowledge for back pain. By
                    the end of this course, you will be able to:</p>
                <div class="icon-container">
                    <div class="icon-card">
                        <i class="fas fa-brain text-blue-500"></i>
                        <h3 class="font-bold text-xl mb-2">Understand Key Concepts</h3>
                        <p>Master the fundamental principles of back pain</p>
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

    <!-- Slide 3: Anatomy of the Spine -->
    <div class="slide" id="slide3">
        <div class="container">
            <div class="header">
                <h1>Anatomy of the Spine</h1>
                <p>Understanding Spinal Structure</p>
            </div>
            <div class="content">
                <h2 class="section-title">Spinal Components</h2>
                <div class="grid grid-cols-2 gap-6">
                    <div>
                        <h3 class="font-bold text-xl mb-3 text-blue-800"><i
                                class="fas fa-circle text-blue-500 mr-2"></i>Vertebrae</h3>
                        <ul class="list-disc pl-5 space-y-2">
                            <li><strong>Cervical (C1-C7):</strong> Neck region, most flexible</li>
                            <li><strong>Thoracic (T1-T12):</strong> Mid-back, attached to ribs</li>
                            <li><strong>Lumbar (L1-L5):</strong> Lower back, bears most weight</li>
                            <li><strong>Sacrum & Coccyx:</strong> Base of spine, fused bones</li>
                        </ul>
                    </div>
                    <div>
                        <h3 class="font-bold text-xl mb-3 text-green-800"><i
                                class="fas fa-circle text-green-500 mr-2"></i>Intervertebral Discs</h3>
                        <ul class="list-disc pl-5 space-y-2">
                            <li><strong>Nucleus Pulposus:</strong> Gel-like center, absorbs shock</li>
                            <li><strong>Annulus Fibrosus:</strong> Tough outer ring, provides stability</li>
                            <li><strong>Degeneration:</strong> Loss of water content with age</li>
                            <li><strong>Herniation:</strong> Nucleus protrudes through annulus</li>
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

    <!-- Slide 4: Common Causes of Back Pain -->
    <div class="slide" id="slide4">
        <div class="container">
            <div class="header">
                <h1>Common Causes of Back Pain</h1>
                <p>Identifying the Source</p>
            </div>
            <div class="content">
                <h2 class="section-title">Mechanical vs Systemic Causes</h2>
                <div class="grid grid-cols-2 gap-6">
                    <div class="bg-blue-50 p-6 rounded-lg">
                        <h3 class="font-bold text-xl mb-3 text-blue-800"><i
                                class="fas fa-cogs text-blue-600 mr-2"></i>Mechanical Causes (80%)</h3>
                        <ul class="space-y-2">
                            <li><strong>Muscle Strain:</strong> Most common, usually self-limiting</li>
                            <li><strong>Herniated Disc:</strong> Nerve compression causing radiculopathy</li>
                            <li><strong>Spinal Stenosis:</strong> Narrowing of spinal canal</li>
                            <li><strong>Degenerative Disc Disease:</strong> Age-related disc wear</li>
                            <li><strong>Spondylolisthesis:</strong> Vertebral slippage</li>
                        </ul>
                    </div>
                    <div class="bg-red-50 p-6 rounded-lg">
                        <h3 class="font-bold text-xl mb-3 text-red-800"><i
                                class="fas fa-exclamation-triangle text-red-600 mr-2"></i>Systemic Causes (20%)</h3>
                        <ul class="space-y-2">
                            <li><strong>Infection:</strong> Osteomyelitis, discitis</li>
                            <li><strong>Neoplasia:</strong> Primary or metastatic tumors</li>
                            <li><strong>Inflammatory:</strong> Ankylosing spondylitis, RA</li>
                            <li><strong>Visceral Referred:</strong> AAA, renal colic, pancreatitis</li>
                            <li><strong>Fractures:</strong> Osteoporotic, traumatic</li>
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

    <!-- Slide 5: Red Flags in Back Pain -->
    <div class="slide" id="slide5">
        <div class="container">
            <div class="header">
                <h1>Red Flags in Back Pain</h1>
                <p>When to Worry</p>
            </div>
            <div class="content">
                <h2 class="section-title">Danger Signs Requiring Urgent Evaluation</h2>
                <div class="grid grid-cols-3 gap-4">
                    <div class="bg-red-100 p-4 rounded-lg border-l-4 border-red-500">
                        <h3 class="font-bold text-red-800"><i class="fas fa-thermometer-half mr-2"></i>Fever</h3>
                        <p>Suggests infection - osteomyelitis, epidural abscess</p>
                    </div>
                    <div class="bg-red-100 p-4 rounded-lg border-l-4 border-red-500">
                        <h3 class="font-bold text-red-800"><i class="fas fa-weight mr-2"></i>Unexplained Weight Loss
                        </h3>
                        <p>Cancer, chronic infection, or systemic illness</p>
                    </div>
                    <div class="bg-red-100 p-4 rounded-lg border-l-4 border-red-500">
                        <h3 class="font-bold text-red-800"><i class="fas fa-bolt mr-2"></i>Neurological Deficits</h3>
                        <p>Motor weakness, sensory loss, bowel/bladder dysfunction</p>
                    </div>
                </div>
                <div class="mt-6">
                    <h3 class="font-bold text-xl mb-3">Additional Red Flags</h3>
                    <div class="grid grid-cols-2 md:grid-cols-4 gap-3">
                        <div class="text-center p-3 bg-gray-100 rounded">Age >50 onset</div>
                        <div class="text-center p-3 bg-gray-100 rounded">IV drug use</div>
                        <div class="text-center p-3 bg-gray-100 rounded">Recent infection</div>
                        <div class="text-center p-3 bg-gray-100 rounded">Trauma history</div>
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

    <!-- Slide 6: Patient History -->
    <div class="slide" id="slide6">
        <div class="container">
            <div class="header">
                <h1>Patient History</h1>
                <p>Essential Assessment Questions</p>
            </div>
            <div class="content">
                <h2 class="section-title">OPQRST Assessment</h2>
                <div class="space-y-4">
                    <div class="bg-blue-50 p-4 rounded-lg">
                        <h3 class="font-bold text-blue-800"><strong>O</strong> - Onset</h3>
                        <p>Sudden vs gradual? Associated with trauma, heavy lifting, or repetitive motion?</p>
                    </div>
                    <div class="bg-green-50 p-4 rounded-lg">
                        <h3 class="font-bold text-green-800"><strong>P</strong> - Provoking/Palliative</h3>
                        <p>What makes it worse/better? Position changes, activity, rest?</p>
                    </div>
                    <div class="bg-yellow-50 p-4 rounded-lg">
                        <h3 class="font-bold text-yellow-800"><strong>Q</strong> - Quality</h3>
                        <p>Sharp, dull, burning, aching? Radiating pain?</p>
                    </div>
                    <div class="bg-purple-50 p-4 rounded-lg">
                        <h3 class="font-bold text-purple-800"><strong>R</strong> - Radiation</h3>
                        <p>Does it radiate to legs, buttocks, or other areas?</p>
                    </div>
                    <div class="bg-pink-50 p-4 rounded-lg">
                        <h3 class="font-bold text-pink-800"><strong>S</strong> - Severity</h3>
                        <p>Pain scale 1-10? Functional impairment?</p>
                    </div>
                    <div class="bg-indigo-50 p-4 rounded-lg">
                        <h3 class="font-bold text-indigo-800"><strong>T</strong> - Timing</h3>
                        <p>Constant, intermittent? Worse at night or with certain activities?</p>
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

    <!-- Slide 7: Physical Examination -->
    <div class="slide" id="slide7">
        <div class="container">
            <div class="header">
                <h1>Physical Examination</h1>
                <p>Systematic Assessment</p>
            </div>
            <div class="content">
                <h2 class="section-title">Key Examination Components</h2>
                <div class="grid grid-cols-2 gap-6">
                    <div>
                        <h3 class="font-bold text-xl mb-3 text-blue-800"><i class="fas fa-walking mr-2"></i>Gait &
                            Posture</h3>
                        <ul class="list-disc pl-5 space-y-1">
                            <li>Observe for antalgic gait</li>
                            <li>Note spinal alignment</li>
                            <li>Check for scoliosis or kyphosis</li>
                            <li>Assess range of motion</li>
                        </ul>
                    </div>
                    <div>
                        <h3 class="font-bold text-xl mb-3 text-green-800"><i
                                class="fas fa-hand-paper mr-2"></i>Palpation</h3>
                        <ul class="list-disc pl-5 space-y-1">
                            <li>Identify tender points</li>
                            <li>Check for muscle spasms</li>
                            <li>Assess for trigger points</li>
                            <li>Note skin temperature changes</li>
                        </ul>
                    </div>
                </div>

                <h3 class="font-bold text-xl mb-3 mt-6 text-purple-800"><i
                        class="fas fa-stethoscope mr-2"></i>Neurological Assessment</h3>
                <div class="grid grid-cols-3 gap-4">
                    <div class="bg-gray-100 p-3 rounded">
                        <strong>Motor:</strong> Strength testing of major muscle groups
                    </div>
                    <div class="bg-gray-100 p-3 rounded">
                        <strong>Sensory:</strong> Light touch, pinprick in dermatomes
                    </div>
                    <div class="bg-gray-100 p-3 rounded">
                        <strong>Reflexes:</strong> Knee jerk, ankle jerk assessment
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

    <!-- Slide 8: Special Tests -->
    <div class="slide" id="slide8">
        <div class="container">
            <div class="header">
                <h1>Special Tests for Back Pain</h1>
                <p>Diagnostic Maneuvers</p>
            </div>
            <div class="content">
                <h2 class="section-title">Provocative Tests</h2>
                <div class="space-y-4">
                    <div class="bg-blue-50 p-4 rounded-lg">
                        <h3 class="font-bold text-blue-800">Straight Leg Raise (SLR)</h3>
                        <p>Positive if pain radiates below knee at &lt;30°. Indicates nerve root compression.</p>
                    </div>
                    <div class="bg-green-50 p-4 rounded-lg">
                        <h3 class="font-bold text-green-800">Crossed Straight Leg Raise</h3>
                        <p>Pain elicited when raising contralateral leg. Highly specific for disc herniation.</p>
                    </div>
                    <div class="bg-yellow-50 p-4 rounded-lg">
                        <h3 class="font-bold text-yellow-800">Femoral Stretch Test</h3>
                        <p>Patient prone, knee flexed. Tests L2-L4 nerve roots.</p>
                    </div>
                    <div class="bg-red-50 p-4 rounded-lg">
                        <h3 class="font-bold text-red-800">Patrick's Test (FABER)</h3>
                        <p>Figure-4 position test for sacroiliac joint pathology.</p>
                    </div>
                </div>

                <div class="mt-6 bg-gray-100 p-4 rounded-lg">
                    <h3 class="font-bold text-gray-800 mb-2">Important Note</h3>
                    <p>These tests should be performed systematically and compared bilaterally. Always correlate with
                        patient history and imaging findings.</p>
                </div>

                <div class="nav-buttons">
                    <button class="btn btn-secondary" data-on-click="prevSlide()"><i class="fas fa-arrow-left"></i>
                        Previous</button>
                    <button class="btn" data-on-click="nextSlide()">Next <i class="fas fa-arrow-right"></i></button>
                </div>
            </div>
        </div>
    </div>

    <!-- Slide 9: Imaging Studies -->
    <div class="slide" id="slide9">
        <div class="container">
            <div class="header">
                <h1>Imaging Studies</h1>
                <p>When and What to Order</p>
            </div>
            <div class="content">
                <h2 class="section-title">Appropriate Imaging Guidelines</h2>
                <div class="grid grid-cols-2 gap-6">
                    <div class="bg-blue-50 p-6 rounded-lg">
                        <h3 class="font-bold text-xl mb-3 text-blue-800"><i class="fas fa-x-ray mr-2"></i>X-Ray</h3>
                        <ul class="space-y-2">
                            <li><strong>First Line:</strong> Suspected fracture or deformity</li>
                            <li><strong>Red Flags:</strong> Trauma, age >50, osteoporosis</li>
                            <li><strong>Limited Value:</strong> For soft tissue or disc issues</li>
                        </ul>
                    </div>
                    <div class="bg-green-50 p-6 rounded-lg">
                        <h3 class="font-bold text-xl mb-3 text-green-800"><i class="fas fa-magnet mr-2"></i>MRI</h3>
                        <ul class="space-y-2">
                            <li><strong>Gold Standard:</strong> For neurological symptoms</li>
                            <li><strong>Red Flags:</strong> Cauda equina, progressive weakness</li>
                            <li><strong>Contraindications:</strong> Pacemakers, claustrophobia</li>
                        </ul>
                    </div>
                </div>

                <div class="mt-6 bg-yellow-50 p-4 rounded-lg border-l-4 border-yellow-500">
                    <h3 class="font-bold text-yellow-800 mb-2"><i class="fas fa-clock mr-2"></i>Timing Guidelines</h3>
                    <p><strong>Acute Back Pain (&lt;6 weeks):</strong> No imaging unless red flags present<br>
                                <strong>Chronic Back Pain (>6 weeks):</strong> Consider imaging if symptoms persist
                                despite conservative treatment</p>
                </div>

                <div class="nav-buttons">
                    <button class="btn btn-secondary" data-on-click="prevSlide()"><i class="fas fa-arrow-left"></i>
                        Previous</button>
                    <button class="btn" data-on-click="nextSlide()">Next <i class="fas fa-arrow-right"></i></button>
                </div>
            </div>
        </div>
    </div>

    <!-- Slide 10: Treatment Options -->
    <div class="slide" id="slide10">
        <div class="container">
            <div class="header">
                <h1>Treatment Options</h1>
                <p>Evidence-Based Management</p>
            </div>
            <div class="content">
                <h2 class="section-title">Conservative Management First</h2>
                <div class="grid grid-cols-2 gap-6">
                    <div>
                        <h3 class="font-bold text-xl mb-3 text-green-800"><i class="fas fa-pills mr-2"></i>Medications
                        </h3>
                        <ul class="list-disc pl-5 space-y-2">
                            <li><strong>NSAIDs:</strong> First line for acute pain (ibuprofen, naproxen)</li>
                            <li><strong>Acetaminophen:</strong> Alternative for NSAID contraindications</li>
                            <li><strong>Muscle Relaxants:</strong> Short-term use only (cyclobenzaprine)</li>
                            <li><strong>Opioids:</strong> Reserved for severe pain, limited duration</li>
                        </ul>
                    </div>
                    <div>
                        <h3 class="font-bold text-xl mb-3 text-blue-800"><i class="fas fa-running mr-2"></i>Physical
                            Therapy</h3>
                        <ul class="list-disc pl-5 space-y-2">
                            <li><strong>Core Strengthening:</strong> Improves stability and support</li>
                            <li><strong>Postural Training:</strong> Corrects alignment issues</li>
                            <li><strong>Modalities:</strong> Heat, ice, electrical stimulation</li>
                            <li><strong>Manual Therapy:</strong> Skilled hands-on techniques</li>
                        </ul>
                    </div>
                </div>

                <div class="mt-6">
                    <h3 class="font-bold text-xl mb-3 text-purple-800"><i
                            class="fas fa-calendar-check mr-2"></i>Activity Modification</h3>
                    <div class="bg-purple-50 p-4 rounded-lg">
                        <ul class="list-disc pl-5 space-y-1">
                            <li>Avoid activities that increase pain</li>
                            <li>Maintain gentle movement to prevent stiffness</li>
                            <li>Use proper body mechanics for lifting</li>
                            <li>Ergonomic workstation setup</li>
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

    <!-- Slide 11: Interventional Procedures -->
    <div class="slide" id="slide11">
        <div class="container">
            <div class="header">
                <h1>Interventional Procedures</h1>
                <p>When Conservative Treatment Fails</p>
            </div>
            <div class="content">
                <h2 class="section-title">Minimally Invasive Options</h2>
                <div class="space-y-4">
                    <div class="bg-blue-50 p-4 rounded-lg">
                        <h3 class="font-bold text-blue-800">Epidural Steroid Injection</h3>
                        <p>Anti-inflammatory medication delivered to spinal nerve roots. Effective for radiculopathy
                            from herniated discs.</p>
                    </div>
                    <div class="bg-green-50 p-4 rounded-lg">
                        <h3 class="font-bold text-green-800">Facet Joint Injection</h3>
                        <p>Diagnostic and therapeutic for facet joint-mediated pain. Can confirm source of pain.</p>
                    </div>
                    <div class="bg-yellow-50 p-4 rounded-lg">
                        <h3 class="font-bold text-yellow-800">Medial Branch Block</h3>
                        <p>Temporary nerve block to diagnose facet joint pain. Often precedes radiofrequency ablation.
                        </p>
                    </div>
                    <div class="bg-red-50 p-4 rounded-lg">
                        <h3 class="font-bold text-red-800">Radiofrequency Ablation</h3>
                        <p>Thermal destruction of sensory nerves. Provides longer-term relief for facet joint pain.</p>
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

    <!-- Slide 12: Surgical Considerations -->
    <div class="slide" id="slide12">
        <div class="container">
            <div class="header">
                <h1>Surgical Considerations</h1>
                <p>When Surgery is Indicated</p>
            </div>
            <div class="content">
                <h2 class="section-title">Surgical Indications</h2>
                <div class="grid grid-cols-2 gap-6">
                    <div class="bg-red-50 p-6 rounded-lg">
                        <h3 class="font-bold text-xl mb-3 text-red-800"><i
                                class="fas fa-exclamation-triangle mr-2"></i>Emergent Surgery</h3>
                        <ul class="space-y-2">
                            <li><strong>Cauda Equina Syndrome:</strong> Saddle anesthesia, bladder/bowel dysfunction
                            </li>
                            <li><strong>Progressive Neurological Deficit:</strong> Worsening weakness or numbness</li>
                            <li><strong>Spinal Instability:</strong> Risk of cord injury</li>
                        </ul>
                    </div>
                    <div class="bg-yellow-50 p-6 rounded-lg">
                        <h3 class="font-bold text-xl mb-3 text-yellow-800"><i class="fas fa-clock mr-2"></i>Elective
                            Surgery</h3>
                        <ul class="space-y-2">
                            <li><strong>Failed Conservative Treatment:</strong> 6-12 weeks without improvement</li>
                            <li><strong>Disabling Pain:</strong> Significant functional impairment</li>
                            <li><strong>Structural Abnormalities:</strong> Confirmed on imaging</li>
                        </ul>
                    </div>
                </div>

                <div class="mt-6 bg-blue-50 p-4 rounded-lg">
                    <h3 class="font-bold text-blue-800 mb-2">Surgical Options</h3>
                    <div class="grid grid-cols-2 md:grid-cols-4 gap-2 text-sm">
                        <div class="text-center p-2 bg-white rounded">Microdiscectomy</div>
                        <div class="text-center p-2 bg-white rounded">Laminectomy</div>
                        <div class="text-center p-2 bg-white rounded">Fusion</div>
                        <div class="text-center p-2 bg-white rounded">Artificial Disc</div>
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

    <!-- Slide 13: Chronic Back Pain Management -->
    <div class="slide" id="slide13">
        <div class="container">
            <div class="header">
                <h1>Chronic Back Pain Management</h1>
                <p>Long-Term Strategies</p>
            </div>
            <div class="content">
                <h2 class="section-title">Multidisciplinary Approach</h2>
                <div class="grid grid-cols-3 gap-4">
                    <div class="bg-green-50 p-4 rounded-lg text-center">
                        <i class="fas fa-dumbbell text-3xl text-green-600 mb-2"></i>
                        <h3 class="font-bold text-green-800">Exercise Therapy</h3>
                        <p>Regular low-impact aerobic exercise and core strengthening</p>
                    </div>
                    <div class="bg-blue-50 p-4 rounded-lg text-center">
                        <i class="fas fa-brain text-3xl text-blue-600 mb-2"></i>
                        <h3 class="font-bold text-blue-800">Cognitive Therapy</h3>
                        <p>Coping strategies and behavioral modification</p>
                    </div>
                    <div class="bg-purple-50 p-4 rounded-lg text-center">
                        <i class="fas fa-users text-3xl text-purple-600 mb-2"></i>
                        <h3 class="font-bold text-purple-800">Support Groups</h3>
                        <p>Peer support and shared experiences</p>
                    </div>
                </div>

                <div class="mt-6 bg-yellow-50 p-4 rounded-lg">
                    <h3 class="font-bold text-yellow-800 mb-2">Key Principles</h3>
                    <ul class="list-disc pl-5 space-y-1">
                        <li>Focus on function rather than pain elimination</li>
                        <li>Gradual return to activities</li>
                        <li>Address psychosocial factors</li>
                        <li>Regular follow-up and reassessment</li>
                    </ul>
                </div>

                <div class="nav-buttons">
                    <button class="btn btn-secondary" data-on-click="prevSlide()"><i class="fas fa-arrow-left"></i>
                        Previous</button>
                    <button class="btn" data-on-click="nextSlide()">Next <i class="fas fa-arrow-right"></i></button>
                </div>
            </div>
        </div>
    </div>

    <!-- Slide 14: Prevention Strategies -->
    <div class="slide" id="slide14">
        <div class="container">
            <div class="header">
                <h1>Prevention Strategies</h1>
                <p>Reducing Future Risk</p>
            </div>
            <div class="content">
                <h2 class="section-title">Lifestyle Modifications</h2>
                <div class="grid grid-cols-2 gap-6">
                    <div>
                        <h3 class="font-bold text-xl mb-3 text-blue-800"><i class="fas fa-weight mr-2"></i>Weight
                            Management</h3>
                        <ul class="list-disc pl-5 space-y-2">
                            <li>Maintain healthy BMI</li>
                            <li>Reduce abdominal obesity</li>
                            <li>Balanced nutrition</li>
                            <li>Regular exercise routine</li>
                        </ul>
                    </div>
                    <div>
                        <h3 class="font-bold text-xl mb-3 text-green-800"><i class="fas fa-chair mr-2"></i>Ergonomics
                        </h3>
                        <ul class="list-disc pl-5 space-y-2">
                            <li>Proper sitting posture</li>
                            <li>Adjustable chair height</li>
                            <li>Monitor at eye level</li>
                            <li>Frequent position changes</li>
                        </ul>
                    </div>
                </div>

                <div class="mt-6">
                    <h3 class="font-bold text-xl mb-3 text-purple-800"><i class="fas fa-shoe-prints mr-2"></i>Proper
                        Body Mechanics</h3>
                    <div class="bg-purple-50 p-4 rounded-lg">
                        <div class="grid grid-cols-2 gap-4">
                            <div>
                                <h4 class="font-bold mb-2">Lifting Technique:</h4>
                                <ul class="list-disc pl-5 text-sm">
                                    <li>Bend at knees, not waist</li>
                                    <li>Keep load close to body</li>
                                    <li>Use leg muscles</li>
                                    <li>Avoid twisting</li>
                                </ul>
                            </div>
                            <div>
                                <h4 class="font-bold mb-2">Daily Activities:</h4>
                                <ul class="list-disc pl-5 text-sm">
                                    <li>Sleep on supportive mattress</li>
                                    <li>Use proper pillow support</li>
                                    <li>Take regular breaks</li>
                                    <li>Stay hydrated</li>
                                </ul>
                            </div>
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

    <!-- Slide 15: Case Studies -->
    <div class="slide" id="slide15">
        <div class="container">
            <div class="header">
                <h1>Clinical Case Studies</h1>
                <p>Applying Knowledge to Practice</p>
            </div>
            <div class="content">
                <h2 class="section-title">Case Study 1: Acute Mechanical Back Pain</h2>
                <div class="bg-gray-50 p-4 rounded-lg mb-4">
                    <p><strong>Patient:</strong> 35-year-old male, heavy lifting at work yesterday</p>
                    <p><strong>Presentation:</strong> Sudden onset lower back pain, worse with movement</p>
                    <p><strong>Exam:</strong> Tenderness over lumbar paraspinals, normal neurological exam</p>
                    <p><strong>Management:</strong> NSAIDs, activity modification, early mobilization</p>
                </div>

                <h2 class="section-title">Case Study 2: Radiculopathy</h2>
                <div class="bg-blue-50 p-4 rounded-lg mb-4">
                    <p><strong>Patient:</strong> 45-year-old female, pain radiating down right leg</p>
                    <p><strong>Presentation:</strong> Back pain + leg numbness, positive SLR test</p>
                    <p><strong>Imaging:</strong> MRI shows L4-5 herniated disc</p>
                    <p><strong>Management:</strong> Physical therapy, epidural injection consideration</p>
                </div>

                <h2 class="section-title">Case Study 3: Red Flag Presentation</h2>
                <div class="bg-red-50 p-4 rounded-lg">
                    <p><strong>Patient:</strong> 65-year-old male, new back pain + weight loss</p>
                    <p><strong>Red Flags:</strong> Age >50, unexplained weight loss</p>
                    <p><strong>Workup:</strong> Urgent imaging, consider malignancy</p>
                    <p><strong>Outcome:</strong> CT revealed metastatic prostate cancer</p>
                </div>

                <div class="nav-buttons">
                    <button class="btn btn-secondary" data-on-click="prevSlide()"><i class="fas fa-arrow-left"></i>
                        Previous</button>
                    <button class="btn" data-on-click="nextSlide()">Next <i class="fas fa-arrow-right"></i></button>
                </div>
            </div>
        </div>
    </div>

    <!-- Slide 16: Evidence-Based Guidelines -->
    <div class="slide" id="slide16">
        <div class="container">
            <div class="header">
                <h1>Evidence-Based Guidelines</h1>
                <p>Current Recommendations</p>
            </div>
            <div class="content">
                <h2 class="section-title">Key Guidelines Summary</h2>
                <div class="space-y-4">
                    <div class="bg-blue-50 p-4 rounded-lg">
                        <h3 class="font-bold text-blue-800">Current Conservative-Care Principles</h3>
                        <p>Favor education, activity as tolerated, non-pharmacologic therapy, and NSAIDs or other
                            nonopioid options first. Reserve opioids for carefully selected severe pain after other
                            options have been weighed.</p>
                    </div>
                    <div class="bg-green-50 p-4 rounded-lg">
                        <h3 class="font-bold text-green-800">Multimodal Management</h3>
                        <p>Use a multimodal approach that can include physical therapy, medications, return-to-function
                            planning, and selected interventional options when appropriate.</p>
                    </div>
                    <div class="bg-yellow-50 p-4 rounded-lg">
                        <h3 class="font-bold text-yellow-800">Imaging Guidance</h3>
                        <p>Imaging is not routinely recommended for uncomplicated acute low back pain. Obtain MRI when
                            red flags or progressive neurologic deficits are present, or after persistent symptoms despite
                            appropriate conservative care.</p>
                    </div>
                </div>

                <div class="flex justify-between mt-8"><button class="btn btn-secondary" data-on-click="prevSlide()"><i
                            class="fas fa-arrow-left"></i> Previous</button><button class="btn"
                        data-on-click="nextSlide()">Next <i class="fas fa-arrow-right"></i></button></div>
            </div>
        </div>
    </div>

    <!-- Slide 17: Special Populations -->
    <div class="slide" id="slide17">
        <div class="container">
            <div class="header">
                <h1>Special Populations</h1>
                <p>Unique Considerations</p>
            </div>
            <div class="content">
                <h2 class="section-title">Special Patient Groups</h2>
                <div class="grid grid-cols-2 gap-6">
                    <div class="bg-indigo-50 p-6 rounded-lg">
                        <h3 class="font-bold text-xl mb-3 text-indigo-800"><i class="fas fa-baby mr-2"></i>Pregnant
                            Patients</h3>
                        <ul class="space-y-2">
                            <li><strong>Common cause:</strong> Hormonal changes, weight gain, postural changes</li>
                            <li><strong>Imaging:</strong> Avoid X-rays/CT; use MRI if needed</li>
                            <li><strong>Treatment:</strong> Acetaminophen, physical therapy, support belts</li>
                            <li><strong>Key:</strong> Avoid NSAIDs in third trimester</li>
                        </ul>
                    </div>
                    <div class="bg-teal-50 p-6 rounded-lg">
                        <h3 class="font-bold text-xl mb-3 text-teal-800"><i class="fas fa-user-md mr-2"></i>Elderly
                            Patients</h3>
                        <ul class="space-y-2">
                            <li><strong>Common causes:</strong> Osteoporosis, compression fractures, spinal stenosis
                            </li>
                            <li><strong>Red flags:</strong> Higher risk of malignancy, infection</li>
                            <li><strong>Treatment:</strong> Lower NSAID doses, consider GI protection</li>
                            <li><strong>Key:</strong> Higher suspicion for serious pathology</li>
                        </ul>
                    </div>
                </div>
                <div class="flex justify-between mt-8"><button class="btn btn-secondary" data-on-click="prevSlide()"><i
                            class="fas fa-arrow-left"></i> Previous</button><button class="btn"
                        data-on-click="nextSlide()">Next <i class="fas fa-arrow-right"></i></button></div>
            </div>
        </div>
    </div>

    <!-- Slide 18: Advanced Considerations -->
    <div class="slide" id="slide18">
        <div class="container">
            <div class="header">
                <h1>Advanced Considerations</h1>
                <p>Complex Scenarios</p>
            </div>
            <div class="content">
                <h2 class="section-title">Advanced Management</h2>
                <div class="grid grid-cols-2 gap-6">
                    <div class="bg-purple-50 p-6 rounded-lg">
                        <h3 class="font-bold text-xl mb-3 text-purple-800"><i
                                class="fas fa-exclamation-triangle mr-2"></i>Failed Conservative Therapy</h3>
                        <ul class="space-y-2">
                            <li><strong>Timeline:</strong> 6-12 weeks of conservative care</li>
                            <li><strong>Next steps:</strong> Consider interventional procedures</li>
                            <li><strong>Options:</strong> Epidural injections, nerve blocks</li>
                            <li><strong>Key:</strong> Reassess red flags before proceeding</li>
                        </ul>
                    </div>
                    <div class="bg-orange-50 p-6 rounded-lg">
                        <h3 class="font-bold text-xl mb-3 text-orange-800"><i
                                class="fas fa-user-injured mr-2"></i>Work-Related Injuries</h3>
                        <ul class="space-y-2">
                            <li><strong>Considerations:</strong> Workers' compensation, return-to-work</li>
                            <li><strong>Documentation:</strong> Detailed injury description</li>
                            <li><strong>Treatment:</strong> Early mobilization, activity modification</li>
                            <li><strong>Key:</strong> Avoid prolonged disability</li>
                        </ul>
                    </div>
                </div>
                <div class="flex justify-between mt-8"><button class="btn btn-secondary" data-on-click="prevSlide()"><i
                            class="fas fa-arrow-left"></i> Previous</button><button class="btn"
                        data-on-click="nextSlide()">Next <i class="fas fa-arrow-right"></i></button></div>
            </div>
        </div>
    </div>

    <!-- Slide 19: Quality Metrics -->
    <div class="slide" id="slide19">
        <div class="container">
            <div class="header">
                <h1>Quality Metrics</h1>
                <p>Performance Indicators</p>
            </div>
            <div class="content">
                <h2 class="section-title">Key Performance Indicators</h2>
                <div class="grid grid-cols-3 gap-4">
                    <div class="bg-blue-50 p-4 rounded-lg text-center">
                        <i class="fas fa-chart-line text-3xl text-blue-600 mb-2"></i>
                        <h3 class="font-bold text-blue-800">Imaging Rate</h3>
                        <p class="text-sm text-blue-700">Target: &lt; 20% in first 6 weeks</p>
                    </div>
                    <div class="bg-green-50 p-4 rounded-lg text-center">
                        <i class="fas fa-pills text-3xl text-green-600 mb-2"></i>
                        <h3 class="font-bold text-green-800">Opioid Prescribing</h3>
                        <p class="text-sm text-green-700">Target: &lt; 10% for acute pain</p>
                    </div>
                    <div class="bg-purple-50 p-4 rounded-lg text-center">
                        <i class="fas fa-user-check text-3xl text-purple-600 mb-2"></i>
                        <h3 class="font-bold text-purple-800">Patient Satisfaction</h3>
                        <p class="text-sm text-purple-700">Target: > 80% satisfaction</p>
                    </div>
                </div>
                <div class="flex justify-between mt-8"><button class="btn btn-secondary" data-on-click="prevSlide()"><i
                            class="fas fa-arrow-left"></i> Previous</button><button class="btn"
                        data-on-click="nextSlide()">Next <i class="fas fa-arrow-right"></i></button></div>
            </div>
        </div>
    </div>

    <!-- Slide 20: Future Directions -->
    <div class="slide" id="slide20">
        <div class="container">
            <div class="header">
                <h1>Future Directions</h1>
                <p>Emerging Trends</p>
            </div>
            <div class="content">
                <h2 class="section-title">Innovations in Back Pain Management</h2>
                <div class="grid grid-cols-2 gap-6">
                    <div class="bg-blue-50 p-6 rounded-lg">
                        <h3 class="font-bold text-xl mb-3 text-blue-800"><i class="fas fa-dna mr-2"></i>Precision
                            Medicine</h3>
                        <ul class="space-y-2">
                            <li><strong>Genetic markers:</strong> Identifying risk factors</li>
                            <li><strong>Biomarkers:</strong> Predicting treatment response</li>
                            <li><strong>Personalized therapy:</strong> Tailored interventions</li>
                        </ul>
                    </div>
                    <div class="bg-green-50 p-6 rounded-lg">
                        <h3 class="font-bold text-xl mb-3 text-green-800"><i
                                class="fas fa-microchip mr-2"></i>Technology</h3>
                        <ul class="space-y-2">
                            <li><strong>Telemedicine:</strong> Remote consultations</li>
                            <li><strong>Wearables:</strong> Activity monitoring</li>
                            <li><strong>AI:</strong> Diagnostic assistance</li>
                        </ul>
                    </div>
                </div>
                <div class="flex justify-between mt-8"><button class="btn btn-secondary" data-on-click="prevSlide()"><i
                            class="fas fa-arrow-left"></i> Previous</button><button class="btn"
                        data-on-click="nextSlide()">Next <i class="fas fa-arrow-right"></i></button></div>
            </div>
        </div>
    </div>

    <!-- Slide 21: Summary -->
    <div class="slide" id="slide21">
        <div class="container">
            <div class="header">
                <h1>Summary</h1>
                <p>Mastering Back Pain Management</p>
            </div>
            <div class="content">
                <h2 class="section-title">Key Takeaways</h2>
                <div class="grid grid-cols-3 gap-4 mb-6">
                    <div class="bg-teal-50 p-4 rounded-lg text-center">
                        <i class="fas fa-exclamation-triangle text-3xl text-teal-600 mb-2"></i>
                        <h3 class="font-bold text-teal-800">Red Flags First</h3>
                        <p class="text-sm text-teal-700">Always assess for serious pathology</p>
                    </div>
                    <div class="bg-blue-50 p-4 rounded-lg text-center">
                        <i class="fas fa-pills text-3xl text-blue-600 mb-2"></i>
                        <h3 class="font-bold text-blue-800">NSAIDs First</h3>
                        <p class="text-sm text-blue-700">Avoid opioids for acute pain</p>
                    </div>
                    <div class="bg-green-50 p-4 rounded-lg text-center">
                        <i class="fas fa-x-ray text-3xl text-green-600 mb-2"></i>
                        <h3 class="font-bold text-green-800">No Early Imaging</h3>
                        <p class="text-sm text-green-700">Wait 6 weeks unless red flags</p>
                    </div>
                </div>
                <div class="bg-gray-50 p-6 rounded-lg">
                    <h3 class="font-bold text-xl mb-4 text-gray-800"><i class="fas fa-graduation-cap mr-2"></i>Your Back
                        Pain Mastery Checklist</h3>
                    <div class="grid grid-cols-2 gap-4 text-sm">
                        <ul class="space-y-1">
                            <li><i class="fas fa-check text-green-600 mr-2"></i>Assess for red flags systematically</li>
                            <li><i class="fas fa-check text-green-600 mr-2"></i>Start with NSAIDs and education</li>
                            <li><i class="fas fa-check text-green-600 mr-2"></i>Avoid early imaging without indication
                            </li>
                            <li><i class="fas fa-check text-green-600 mr-2"></i>Encourage activity, not bed rest</li>
                        </ul>
                        <ul class="space-y-1">
                            <li><i class="fas fa-check text-green-600 mr-2"></i>Consider interventional procedures when
                                appropriate</li>
                            <li><i class="fas fa-check text-green-600 mr-2"></i>Document thoroughly for work-related
                                injuries</li>
                            <li><i class="fas fa-check text-green-600 mr-2"></i>Follow evidence-based guidelines</li>
                            <li><i class="fas fa-check text-green-600 mr-2"></i>Arrange appropriate follow-up</li>
                        </ul>
                    </div>
                </div>
                <div class="text-center mt-8">
                    <button class="btn" data-on-click="startQuiz()">Begin Quiz <i class="fas fa-question-circle"></i></button>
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
                    <p class="text-lg mb-4">You've covered comprehensive back pain evaluation and management. Now test
                        your knowledge with our interactive quiz.</p>
                    <p class="text-sm text-gray-600">The quiz consists of 5 questions covering key concepts from this
                        course.</p>
                </div>

                <div class="flex justify-between mt-8">
                    <button class="btn btn-secondary" data-on-click="prevSlide()"><i class="fas fa-arrow-left"></i>
                        Previous</button>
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
                <h2 class="section-title">A 42-year-old construction worker presents to the ED with acute low back pain
                    after lifting heavy equipment. He has no red flags on history and physical exam. Vital signs are
                    normal. What is the most appropriate next step in management?</h2>
                <div class="space-y-3 mt-6">
                    <div class="quiz-option" data-on-click="selectQuizAnswer(this, 0, 1)">
                        <span class="font-bold mr-3">A.</span>
                        <div>Order immediate lumbar MRI to rule out herniated disc</div>
                    </div>
                    <div class="quiz-option" data-on-click="selectQuizAnswer(this, 1, 1)">
                        <span class="font-bold mr-3">B.</span>
                        <div>Prescribe oxycodone 5mg every 6 hours for pain control</div>
                    </div>
                    <div class="quiz-option" data-on-click="selectQuizAnswer(this, 2, 1)">
                        <span class="font-bold mr-3">C.</span>
                        <div>Provide education, recommend NSAIDs, and arrange follow-up in 2 weeks</div>
                    </div>
                    <div class="quiz-option" data-on-click="selectQuizAnswer(this, 3, 1)">
                        <span class="font-bold mr-3">D.</span>
                        <div>Refer for immediate epidural steroid injection</div>
                    </div>
                </div>
                <div id="quizExplanation1" class="quiz-explanation mt-6" style="display: none;">
                    <h4>Correct! Provide education, recommend NSAIDs, and arrange follow-up in 2 weeks</h4>
                    <p>Correct. This patient has mechanical low back pain without red flags. First-line treatment is
                        NSAIDs (ibuprofen 600-800mg TID) with acetaminophen as adjunct. Avoid opioids for acute pain.
                        Education about staying active and gradual return to work is essential. No imaging is needed in
                        the first 6 weeks unless red flags or progressive neurologic findings are present.</p>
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
                    concerning diagnosis and immediate action needed?</h2>
                <div class="space-y-3 mt-6">
                    <div class="quiz-option" data-on-click="selectQuizAnswer(this, 0, 2)">
                        <span class="font-bold mr-3">A.</span>
                        <div>Muscle strain - prescribe NSAIDs and rest</div>
                    </div>
                    <div class="quiz-option" data-on-click="selectQuizAnswer(this, 1, 2)">
                        <span class="font-bold mr-3">B.</span>
                        <div>Vertebral compression fracture - order DEXA scan</div>
                    </div>
                    <div class="quiz-option" data-on-click="selectQuizAnswer(this, 2, 2)">
                        <span class="font-bold mr-3">C.</span>
                        <div>Cauda equina syndrome - immediate MRI and surgical consult</div>
                    </div>
                    <div class="quiz-option" data-on-click="selectQuizAnswer(this, 3, 2)">
                        <span class="font-bold mr-3">D.</span>
                        <div>Sciatica - refer to physical therapy</div>
                    </div>
                </div>
                <div id="quizExplanation2" class="quiz-explanation mt-6" style="display: none;">
                    <h4>Correct! Cauda equina syndrome - immediate MRI and surgical consult</h4>
                    <p>Correct. This patient has multiple red flags: age >65, osteoporosis, fall mechanism, bilateral
                        leg weakness, and urinary retention. These strongly suggest cauda equina syndrome requiring
                        emergent MRI and urgent neurosurgical evaluation. Decompression should not be delayed when CES is suspected. Saddle
                        anesthesia, bowel/bladder dysfunction, and progressive neurology are classic CES findings.</p>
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
                        <span class="font-bold mr-3">A.</span>
                        <div>Oral opioids (oxycodone 5mg q4-6h) and bed rest for 48 hours</div>
                    </div>
                    <div class="quiz-option" data-on-click="selectQuizAnswer(this, 1, 3)">
                        <span class="font-bold mr-3">B.</span>
                        <div>Muscle relaxants (cyclobenzaprine 10mg TID) and immediate MRI</div>
                    </div>
                    <div class="quiz-option" data-on-click="selectQuizAnswer(this, 2, 3)">
                        <span class="font-bold mr-3">C.</span>
                        <div>NSAIDs (ibuprofen 600mg TID), acetaminophen, education about staying active</div>
                    </div>
                    <div class="quiz-option" data-on-click="selectQuizAnswer(this, 3, 3)">
                        <span class="font-bold mr-3">D.</span>
                        <div>Immediate epidural steroid injection and referral to spine surgeon</div>
                    </div>
                </div>
                <div id="quizExplanation3" class="quiz-explanation mt-6" style="display: none;">
                    <h4>Correct! NSAIDs (ibuprofen 600mg TID), acetaminophen, education about staying active</h4>
                    <p>Correct. This patient has acute radiculopathy without red flags. NSAIDs are first-line (ibuprofen
                        600-800mg TID). Acetaminophen can be added. Educate patients to stay active rather than bed
                        rest. No imaging is needed in the first 6 weeks unless red flags or progressive neurologic
                        findings develop. Avoid opioids as first-line due to dependency risk. Muscle relaxants have
                        limited benefit and more side effects than NSAIDs.</p>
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
                        <span class="font-bold mr-3">A.</span>
                        <div>Immediate lumbar laminectomy and discectomy</div>
                    </div>
                    <div class="quiz-option" data-on-click="selectQuizAnswer(this, 1, 4)">
                        <span class="font-bold mr-3">B.</span>
                        <div>Transforaminal epidural steroid injection</div>
                    </div>
                    <div class="quiz-option" data-on-click="selectQuizAnswer(this, 2, 4)">
                        <span class="font-bold mr-3">C.</span>
                        <div>Long-term opioid therapy (morphine ER)</div>
                    </div>
                    <div class="quiz-option" data-on-click="selectQuizAnswer(this, 3, 4)">
                        <span class="font-bold mr-3">D.</span>
                        <div>Radiofrequency ablation of the nerve root</div>
                    </div>
                </div>
                <div id="quizExplanation4" class="quiz-explanation mt-6" style="display: none;">
                    <h4>Correct! Transforaminal epidural steroid injection</h4>
                    <p>Correct. For subacute/chronic radiculopathy (6-12 weeks) after failed conservative therapy,
                        epidural steroid injections are appropriate before considering surgery. They provide short-term
                        relief and can be diagnostic. Surgery is reserved for progressive neurological deficits, cauda
                        equina syndrome, or refractory pain. Avoid long-term opioids for non-cancer pain. Radiofrequency
                        ablation is for facet-mediated pain, not disc herniation.</p>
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
                        <span class="font-bold mr-3">A.</span>
                        <div>Prescribe hydrocodone/acetaminophen and schedule follow-up with pain management</div>
                    </div>
                    <div class="quiz-option" data-on-click="selectQuizAnswer(this, 1, 5)">
                        <span class="font-bold mr-3">B.</span>
                        <div>Order lumbar MRI to evaluate for disc herniation given his chronic pain history</div>
                    </div>
                    <div class="quiz-option" data-on-click="selectQuizAnswer(this, 2, 5)">
                        <span class="font-bold mr-3">C.</span>
                        <div>Provide NSAIDs, discuss opioid risks, arrange primary care follow-up, and educate about
                            staying active</div>
                    </div>
                    <div class="quiz-option" data-on-click="selectQuizAnswer(this, 3, 5)">
                        <span class="font-bold mr-3">D.</span>
                        <div>Admit for pain control and consult physical medicine for immediate therapy</div>
                    </div>
                </div>
                <div id="quizExplanation5" class="quiz-explanation mt-6" style="display: none;">
                    <h4>Correct! Provide NSAIDs, discuss opioid risks, arrange primary care follow-up, and educate about
                        staying active</h4>
                    <p>Correct. This is opioid-naive acute pain - avoid starting opioids despite patient request. NSAIDs
                        are first-line. Discuss opioid risks and alternatives. Chronic pain history doesn't change acute
                        management. No admission needed for mechanical back pain. Primary care follow-up in 1-2 weeks is
                        appropriate. Education about activity modification and gradual return to function is crucial to
                        prevent chronic disability.</p>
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
                <p>Evaluation of Acute Back Pain - References & Final Assessment</p>
            </div>
            <div class="content">
                <h2 class="section-title">Key Guidelines and Studies</h2>
                <div class="grid grid-cols-2 gap-6 mb-8">
                    <div class="bg-blue-50 p-4 rounded-lg">
                        <h4 class="font-bold text-blue-800">NASS & ACP Guidelines</h4>
                        <ul class="space-y-1 text-sm">
                            <li>• Non-specific Low Back Pain Guidelines</li>
                            <li>• Imaging indications (Red flags only)</li>
                            <li>• Pharmacologic management steps</li>
                        </ul>
                    </div>
                    <div class="bg-green-50 p-4 rounded-lg">
                        <h4 class="font-bold text-green-800">ACEP Clinical Policy</h4>
                        <ul class="space-y-1 text-sm">
                            <li>• Emergency Epidural Abscess MRI</li>
                            <li>• Cauda Equina Syndrome identification</li>
                            <li>• Pyelonephritis & dissection rule-out</li>
                        </ul>
                    </div>
                </div>

                <div class="text-center">
                    <div class="bg-green-50 p-8 rounded-lg mb-6">
                        <i class="fas fa-trophy text-6xl text-green-600 mb-4"></i>
                        <h2 class="text-2xl font-bold text-green-800 mb-2">Congratulations!</h2>
                        <p class="text-lg text-green-700">You have successfully completed the Evaluation of Acute Back
                            Pain
                            course.</p>
                    </div>
                    <button class="btn js-complete-btn" data-on-click="handleCourseCompletion()">Complete Course</button>
                </div>
                <div class="text-center mt-8 text-sm text-gray-500">
                    <p>This course is based on current evidence-based guidelines and best practices in emergency
                        medicine.</p>
                </div>
                                <div class="card mt-4">
                    <h4 class="font-bold mb-3"><i class="fas fa-diagram-project"></i> Clinical algorithm table</h4>
                    <table style="width:100%; border-collapse: collapse;">
                        <tbody>
                            <tr>
                                <td style="padding:0.75rem; border-bottom:1px solid #e5e7eb; width:34%;"><strong>Cord compression or cauda equina features</strong></td>
                                <td style="padding:0.75rem; border-bottom:1px solid #e5e7eb;">Obtain urgent MRI and spine consultation</td>
                            </tr>
                            <tr>
                                <td style="padding:0.75rem; border-bottom:1px solid #e5e7eb; width:34%;"><strong>AAA, infection, cancer red flags</strong></td>
                                <td style="padding:0.75rem; border-bottom:1px solid #e5e7eb;">Escalate imaging and specialist involvement rather than routine discharge</td>
                            </tr>
                            <tr>
                                <td style="padding:0.75rem; border-bottom:1px solid #e5e7eb; width:34%;"><strong>Mechanical low-risk pain</strong></td>
                                <td style="padding:0.75rem; border-bottom:1px solid #e5e7eb;">Use analgesia, mobility advice, and return precautions</td>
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
    <?php renderLegacyCourseShellEnd(); ?>

    <script nonce="<?php echo $cspNonce; ?>">
        let currentSlide = 1;
        const totalSlides = 28;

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

        function startQuiz() {
            // Navigate to first quiz slide (slide 23)
            showSlide(23);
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



        function closeAuthorBox() {
            const authorBox = document.getElementById('author-box');
            if (authorBox) authorBox.style.display = 'none';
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
            showSlide(1);
        });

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
    </script>

<!-- EDU_EVIDENCE_FOOTER: auto-updated clinical source trail -->
<section class="edu-evidence-footer" aria-label="Key evidence sources" style="max-width:56rem;margin:2rem auto;padding:1.25rem 1.5rem;border:1px solid #e5e7eb;border-radius:0.75rem;background:#f8fafc;">
  <h2 style="font-size:1.1rem;font-weight:700;color:#0f172a;margin:0 0 0.5rem 0;"><i class="fas fa-book-medical" aria-hidden="true"></i> Key Evidence Sources</h2>
  <p style="font-size:0.85rem;color:#475569;margin:0 0 0.75rem 0;">Primary guidelines and landmark sources for this module. Confirm local protocols and the newest society updates before practice change.</p>
  <ul style="margin:0;padding-left:1.1rem;font-size:0.9rem;color:#1e293b;">
    <li style="margin:0.35rem 0;"><a href="https://pubmed.ncbi.nlm.nih.gov/33353648/" target="_blank" rel="noopener noreferrer" style="color:#1d4ed8;text-decoration:underline;">ACEP clinical policy: critical issues in evaluation of adult ED patients with nontraumatic back pain</a></li>
    <li style="margin:0.35rem 0;"><a href="https://pubmed.ncbi.nlm.nih.gov/33353648/" target="_blank" rel="noopener noreferrer" style="color:#1d4ed8;text-decoration:underline;">Red-flag approach to cauda equina, infection, malignancy, and vascular catastrophe</a></li>
    <li style="margin:0.35rem 0;"><a href="https://www.nice.org.uk/guidance/ng59" target="_blank" rel="noopener noreferrer" style="color:#1d4ed8;text-decoration:underline;">NICE low back pain and sciatica guidance context</a></li>
    <li style="margin:0.35rem 0;"><a href="https://www.acep.org/patient-care/clinical-policies/" target="_blank" rel="noopener noreferrer" style="color:#1d4ed8;text-decoration:underline;">ACEP clinical policies and emergency care guidance</a></li>
    <li style="margin:0.35rem 0;"><a href="https://cpr.heart.org/en/resuscitation-science/cpr-and-ecc-guidelines" target="_blank" rel="noopener noreferrer" style="color:#1d4ed8;text-decoration:underline;">AHA CPR & ECC guidelines hub</a></li>
  </ul>
  <p style="font-size:0.75rem;color:#64748b;margin:0.75rem 0 0 0;">Evidence trail last reviewed: 2026-07 (portfolio quality pass). Educational content — not a substitute for clinical judgment.</p>
</section>

</body>

</html>
