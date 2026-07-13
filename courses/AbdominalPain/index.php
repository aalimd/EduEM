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
// COURSE CONFIGURATION - HYBRID PRESERVE-FIRST
// =====================================================
$courseTitle = 'Essential Abdominal Pain Evaluation';
$courseSubtitle = 'Clinical Assessment & Management';
$courseId = (int) ($course_id ?? 0);
$authorName = 'AAliMD';
$courseYear = '2026';
$totalSlides = 28;
$estimatedMinutes = 24;
$backToCoursesUrl = rtrim(getBasePath(), '/') . '/student/courses.php';
$backLinkLabel = 'Back to Courses';
$bookmarkConfig = buildLegacyCourseBookmarkConfig($courseId, 'AbdominalPain');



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
        // Keep the full legacy slide order for this course. Auto-generated review mode
        // skips the quadrant differential slide when the dashboard appends ?review=1.
        window.EDU_SHELL_REVIEW = { enabled: false };
    </script>
    <script nonce="<?php echo $cspNonce; ?>" src="<?php echo htmlspecialchars(asset_relative_url('assets/script.js', '../../'), ENT_QUOTES); ?>"></script>
    <script nonce="<?php echo $cspNonce; ?>" src="<?php echo htmlspecialchars(asset_relative_url('assets/js/course_shell.js', '../../'), ENT_QUOTES); ?>"></script>
    <style>
        /* CSS Custom Properties for theming */
        :root {
            --primary: #14b8a6;
            /* Bright Teal for Abdominal Pain theme */
            --secondary: #0f766e;
            --success: #22c55e;
            --warning: #f59e0b;
            --info: #06b6d4;
            --light: #fefefe;
            --dark: #0f172a;
            --accent: #f97316;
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
            background: linear-gradient(135deg, #0f172a, #334155);
        }

        :is(html[data-theme="dark"], html.dark-mode, body.dark-mode, .dark-mode) h1,
        :is(html[data-theme="dark"], html.dark-mode, body.dark-mode, .dark-mode) h2,
        :is(html[data-theme="dark"], html.dark-mode, body.dark-mode, .dark-mode) h3,
        :is(html[data-theme="dark"], html.dark-mode, body.dark-mode, .dark-mode) h4,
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
        :is(html[data-theme="dark"], html.dark-mode, body.dark-mode, .dark-mode) .text-gray-700 {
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
        :is(html[data-theme="dark"], html.dark-mode, body.dark-mode, .dark-mode) .text-red-600 {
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

        /* Pass the current course ID to JavaScript */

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
            background: linear-gradient(135deg, #0f766e 0%, #14b8a6 55%, #f59e0b 100%);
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
            box-shadow: 0 12px 24px rgba(13, 148, 136, 0.15);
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

        .abdomen-map-intro {
            display: grid;
            gap: 1rem;
            margin-bottom: 1.5rem;
            padding: 1.15rem 1.25rem;
            border-radius: 20px;
            background: linear-gradient(135deg, rgba(20, 184, 166, 0.12), rgba(249, 115, 22, 0.1));
            border: 1px solid rgba(20, 184, 166, 0.18);
        }

        .abdomen-map-intro strong {
            display: block;
            font-size: 0.9rem;
            text-transform: uppercase;
            letter-spacing: 0.08em;
            color: var(--secondary);
            margin-bottom: 0.35rem;
        }

        .abdomen-map-intro p {
            margin: 0;
            color: #334155;
            line-height: 1.6;
        }

        .abdomen-region-grid {
            display: grid;
            grid-template-columns: repeat(3, minmax(0, 1fr));
            grid-template-areas:
                "ruq epigastric luq"
                "rlq diffuse llq";
            gap: 1rem;
            margin: 1.75rem 0;
        }

        .abdomen-region-card[data-region="ruq"] {
            grid-area: ruq;
        }

        .abdomen-region-card[data-region="luq"] {
            grid-area: luq;
        }

        .abdomen-region-card[data-region="epigastric"] {
            grid-area: epigastric;
        }

        .abdomen-region-card[data-region="rlq"] {
            grid-area: rlq;
        }

        .abdomen-region-card[data-region="diffuse"] {
            grid-area: diffuse;
        }

        .abdomen-region-card[data-region="llq"] {
            grid-area: llq;
        }

        .abdomen-region-card {
            position: relative;
            overflow: hidden;
            min-height: 180px;
            padding: 1.25rem;
            text-align: left;
            border-radius: 22px;
            background: linear-gradient(180deg, rgba(255, 255, 255, 0.98), rgba(240, 253, 250, 0.94));
            border: 1px solid rgba(148, 163, 184, 0.18);
            box-shadow: 0 18px 45px rgba(15, 23, 42, 0.08);
        }

        .abdomen-region-card::before {
            content: "";
            position: absolute;
            inset: auto -10% -48% auto;
            width: 130px;
            height: 130px;
            border-radius: 999px;
            background: radial-gradient(circle, rgba(255, 255, 255, 0.8), rgba(255, 255, 255, 0));
            pointer-events: none;
        }

        .abdomen-region-card:hover,
        .abdomen-region-card:focus,
        .abdomen-region-card.is-active {
            transform: translateY(-4px);
            border-color: rgba(20, 184, 166, 0.5);
            box-shadow: 0 20px 44px rgba(20, 184, 166, 0.18);
        }

        .abdomen-region-card.is-active {
            background: linear-gradient(180deg, rgba(240, 253, 250, 1), rgba(220, 252, 231, 0.92));
        }

        .abdomen-region-card i {
            font-size: 1.65rem;
            margin-bottom: 0.85rem;
        }

        .abdomen-region-badge {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            margin-bottom: 0.65rem;
            padding: 0.3rem 0.7rem;
            border-radius: 999px;
            font-size: 0.78rem;
            font-weight: 700;
            letter-spacing: 0.06em;
            text-transform: uppercase;
            color: #0f172a;
            background: rgba(255, 255, 255, 0.75);
            border: 1px solid rgba(148, 163, 184, 0.22);
        }

        .abdomen-region-card h3 {
            margin-bottom: 0.35rem;
            font-size: 1.15rem;
            font-weight: 700;
            color: #0f172a;
        }

        .abdomen-region-card p {
            margin: 0;
            color: #475569;
            line-height: 1.55;
        }

        .abdomen-detail-panel {
            border-radius: 24px;
            border: 1px solid rgba(148, 163, 184, 0.18);
            background: linear-gradient(180deg, rgba(255, 255, 255, 0.98), rgba(248, 250, 252, 0.96));
            box-shadow: 0 22px 56px rgba(15, 23, 42, 0.1);
            padding: 1.4rem;
        }

        .abdomen-detail-panel--ruq {
            border-left: 6px solid #eab308;
        }

        .abdomen-detail-panel--luq {
            border-left: 6px solid #ef4444;
        }

        .abdomen-detail-panel--rlq {
            border-left: 6px solid #3b82f6;
        }

        .abdomen-detail-panel--llq {
            border-left: 6px solid #22c55e;
        }

        .abdomen-detail-panel--epigastric {
            border-left: 6px solid #a855f7;
        }

        .abdomen-detail-panel--diffuse {
            border-left: 6px solid #64748b;
        }

        .abdomen-detail-placeholder {
            display: grid;
            grid-template-columns: auto 1fr;
            gap: 1rem;
            align-items: center;
        }

        .abdomen-detail-placeholder i {
            width: 52px;
            height: 52px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            border-radius: 16px;
            background: rgba(20, 184, 166, 0.12);
            color: var(--primary);
            font-size: 1.3rem;
        }

        .abdomen-detail-placeholder h3,
        .abdomen-detail-header h3 {
            margin: 0 0 0.35rem;
            font-size: 1.35rem;
            color: #0f172a;
        }

        .abdomen-detail-placeholder p,
        .abdomen-detail-header p {
            margin: 0;
            color: #475569;
            line-height: 1.6;
        }

        .abdomen-detail-header {
            margin-bottom: 1rem;
        }

        .abdomen-detail-eyebrow {
            display: inline-block;
            margin-bottom: 0.5rem;
            font-size: 0.78rem;
            font-weight: 700;
            letter-spacing: 0.08em;
            text-transform: uppercase;
            color: var(--secondary);
        }

        .abdomen-detail-tags {
            display: flex;
            flex-wrap: wrap;
            gap: 0.55rem;
            margin-top: 0.9rem;
        }

        .abdomen-detail-tag {
            display: inline-flex;
            align-items: center;
            padding: 0.45rem 0.75rem;
            border-radius: 999px;
            font-size: 0.82rem;
            font-weight: 600;
            color: #0f172a;
            background: rgba(20, 184, 166, 0.12);
            border: 1px solid rgba(20, 184, 166, 0.18);
        }

        .abdomen-detail-columns {
            display: grid;
            grid-template-columns: repeat(3, minmax(0, 1fr));
            gap: 0.9rem;
            margin-top: 1rem;
        }

        .abdomen-detail-section {
            height: 100%;
            padding: 1rem;
            border-radius: 18px;
            background: rgba(248, 250, 252, 0.92);
            border: 1px solid rgba(148, 163, 184, 0.18);
        }

        .abdomen-detail-section h4 {
            margin: 0 0 0.65rem;
            font-size: 0.95rem;
            font-weight: 700;
            color: #0f172a;
        }

        .abdomen-detail-section ul {
            margin: 0;
            padding-left: 1.1rem;
            color: #334155;
            line-height: 1.65;
        }

        .abdomen-detail-pearl {
            margin-top: 1rem;
            padding: 0.95rem 1rem;
            border-radius: 18px;
            background: rgba(249, 115, 22, 0.08);
            border: 1px solid rgba(249, 115, 22, 0.15);
            color: #7c2d12;
            line-height: 1.6;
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
            background: var(--secondary);
            box-shadow: 0 4px 15px rgba(13, 148, 136, 0.3);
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
            background: #f0fdfa;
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
            border-color: #dc2626;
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

        @keyframes pulse {

            0%,
            100% {
                opacity: 1;
            }

            50% {
                opacity: 0.5;
            }
        }

        .pulse {
            animation: pulse 2s infinite cubic-bezier(0.4, 0, 0.6, 1);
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
                grid-template-columns: repeat(auto-fit, minmax(150px, 1fr));
            }

            .abdomen-region-grid {
                grid-template-columns: repeat(2, minmax(0, 1fr));
                grid-template-areas:
                    "ruq luq"
                    "epigastric diffuse"
                    "rlq llq";
            }

            .abdomen-detail-columns {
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
                min-height: 48px;
                padding: 12px 16px;
                touch-action: manipulation;
                -webkit-tap-highlight-color: transparent;
            }

            /* Improve link handling for mobile */
            a {
                display: inline-block;
                padding: 8px 12px;
                min-height: 44px;
                min-width: 44px;
                touch-action: manipulation;
                -webkit-tap-highlight-color: rgba(0, 0, 0, 0);
                text-decoration: none;
                position: relative;
                z-index: 1;
            }

            /* Special handling for icon cards to make them more touch-friendly */
            .icon-card {
                padding: 16px;
                min-height: 120px;
                display: flex;
                flex-direction: column;
                justify-content: center;
                align-items: center;
                cursor: pointer;
                touch-action: manipulation;
            }

            .abdomen-region-card {
                min-height: 156px;
                align-items: flex-start;
            }

            /* Make quiz options larger for mobile */
            .quiz-option {
                padding: 16px;
                min-height: 60px;
                display: flex;
                align-items: center;
                touch-action: manipulation;
            }

            /* Make home button larger for mobile */
            .home-btn {
                width: 60px;
                height: 60px;
                min-width: 60px;
                min-height: 60px;
            }

            /* Make author box links larger */
            .author-box a {
                display: inline-block;
                padding: 8px 12px;
                min-height: 44px;
                min-width: 44px;
            }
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

        :is(html[data-theme="dark"], html.dark-mode, body.dark-mode, .dark-mode) .abdomen-map-intro {
            background: linear-gradient(135deg, rgba(20, 184, 166, 0.16), rgba(249, 115, 22, 0.12));
            border-color: rgba(94, 234, 212, 0.18);
        }

        :is(html[data-theme="dark"], html.dark-mode, body.dark-mode, .dark-mode) .abdomen-map-intro strong {
            color: #5eead4;
        }

        :is(html[data-theme="dark"], html.dark-mode, body.dark-mode, .dark-mode) .abdomen-map-intro p,
        :is(html[data-theme="dark"], html.dark-mode, body.dark-mode, .dark-mode) .abdomen-region-card p,
        :is(html[data-theme="dark"], html.dark-mode, body.dark-mode, .dark-mode) .abdomen-detail-placeholder p,
        :is(html[data-theme="dark"], html.dark-mode, body.dark-mode, .dark-mode) .abdomen-detail-header p,
        :is(html[data-theme="dark"], html.dark-mode, body.dark-mode, .dark-mode) .abdomen-detail-section ul {
            color: #cbd5e1 !important;
        }

        :is(html[data-theme="dark"], html.dark-mode, body.dark-mode, .dark-mode) .abdomen-region-card {
            background: linear-gradient(180deg, rgba(15, 23, 42, 0.94), rgba(30, 41, 59, 0.94));
            border-color: rgba(148, 163, 184, 0.2);
            box-shadow: 0 22px 44px rgba(2, 6, 23, 0.35);
        }

        :is(html[data-theme="dark"], html.dark-mode, body.dark-mode, .dark-mode) .abdomen-region-card.is-active {
            background: linear-gradient(180deg, rgba(15, 118, 110, 0.28), rgba(30, 41, 59, 0.96));
        }

        :is(html[data-theme="dark"], html.dark-mode, body.dark-mode, .dark-mode) .abdomen-region-badge,
        :is(html[data-theme="dark"], html.dark-mode, body.dark-mode, .dark-mode) .abdomen-detail-tag {
            color: #f8fafc;
            background: rgba(15, 23, 42, 0.4);
            border-color: rgba(148, 163, 184, 0.22);
        }

        :is(html[data-theme="dark"], html.dark-mode, body.dark-mode, .dark-mode) .abdomen-detail-panel,
        :is(html[data-theme="dark"], html.dark-mode, body.dark-mode, .dark-mode) .abdomen-detail-section {
            background: rgba(15, 23, 42, 0.92);
            border-color: rgba(148, 163, 184, 0.18);
        }

        :is(html[data-theme="dark"], html.dark-mode, body.dark-mode, .dark-mode) .abdomen-detail-placeholder i {
            background: rgba(20, 184, 166, 0.2);
            color: #5eead4;
        }

        :is(html[data-theme="dark"], html.dark-mode, body.dark-mode, .dark-mode) .abdomen-detail-placeholder h3,
        :is(html[data-theme="dark"], html.dark-mode, body.dark-mode, .dark-mode) .abdomen-detail-header h3,
        :is(html[data-theme="dark"], html.dark-mode, body.dark-mode, .dark-mode) .abdomen-detail-section h4 {
            color: #f8fafc !important;
        }

        :is(html[data-theme="dark"], html.dark-mode, body.dark-mode, .dark-mode) .abdomen-detail-eyebrow {
            color: #5eead4;
        }

        :is(html[data-theme="dark"], html.dark-mode, body.dark-mode, .dark-mode) .abdomen-detail-pearl {
            background: rgba(249, 115, 22, 0.14);
            border-color: rgba(249, 115, 22, 0.22);
            color: #fed7aa;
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

        document.addEventListener('DOMContentLoaded', () => {
            showSlide(1);
        });

        document.addEventListener('keydown', function (e) {
            // Don't interfere with input fields or textareas
            if (e.target.tagName === 'INPUT' || e.target.tagName === 'TEXTAREA' || e.target.isContentEditable) {
                return;
            }

            // Keyboard navigation is handled by course_shell.js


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

        // Function to close the author box
        function closeAuthorBox() {
            document.getElementById('author-box').style.display = 'none';
        }

        // Wrapper function to handle course completion
        function showCopyrightInfo() {
            alert('© 2026 Emergency Medicine Education Platform\n\nAll content is for educational purposes only and is not intended as medical advice.\n\nCreated by AAliMD 🇸🇦\n\nReferences and guidelines cited are current as of 2026.');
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
                console.error('markCourseAsCompleted is not defined');
                alert('Error: Completion function missing. Please refresh.');
            }
        }



        // Ensure DOM is fully loaded and restore theme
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

            // Ensure first slide is active if none
            if (!document.querySelector('.slide.active')) {
                showSlide(1);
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
                <h1><i class="fas fa-diagnoses pulse"></i> <?php echo htmlspecialchars($courseTitle, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8'); ?></h1>
                <p><?php echo htmlspecialchars($courseSubtitle, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8'); ?> | <?php echo $courseYear; ?> Edition</p>
                <p>A Core Concepts Guide for Emergency Medicine | 2026 Update</p>
            </div>
            <div class="content">
                <h2 class="section-title">The Undifferentiated Abdomen</h2>
                <p class="text-lg text-gray-600 mb-6">Abdominal pain is a diagnostic challenge, requiring a systematic
                    approach to distinguish benign from life-threatening causes. The history and physical exam are
                    paramount in guiding an efficient and effective workup.</p>
                <div class="icon-container">
                    <div class="icon-card">
                        <i class="fas fa-map-marked-alt text-gray-700"></i>
                        <h3 class="font-bold text-xl mb-2">Location, Location, Location</h3>
                        <p>The location of pain is a powerful clue that narrows the differential diagnosis
                            significantly.</p>
                    </div>
                    <div class="icon-card">
                        <i class="fas fa-user-friends text-yellow-500"></i>
                        <h3 class="font-bold text-xl mb-2">Special Populations</h3>
                        <p>The elderly, immunocompromised, and pregnant patients often present atypically. Maintain a
                            high index of suspicion.</p>
                    </div>
                </div>
                <div class="text-center mt-8">
                    <button class="btn" data-on-click="nextSlide()">Begin Evaluation <i
                            class="fas fa-arrow-right"></i></button>
                </div>
            </div>
        </div>
    </div>

    <!-- Slide 2: Differential Diagnosis by Quadrant -->
    <div class="slide" id="slide2">
        <div class="container">
            <div class="header">
                <h1>Differential Diagnosis by Quadrant</h1>
                <p>Thinking Anatomically</p>
            </div>
            <div class="content">
                <h2 class="section-title">Tap an Abdominal Area to Open the DDx</h2>
                <div class="abdomen-map-intro">
                    <div>
                        <strong>Rapid bedside differential</strong>
                        <p>Choose a region to reveal the highest-yield diagnoses, the do-not-miss conditions, and the
                            best first test or workup move for that abdominal area.</p>
                    </div>
                </div>
                <div class="abdomen-region-grid">
                    <div class="icon-card abdomen-region-card" data-region="ruq" data-on-click="showDetails('ruq')"
                        role="button" tabindex="0" aria-label="Show right upper quadrant differential"
                        aria-pressed="false">
                        <span class="abdomen-region-badge">RUQ</span>
                        <i class="fas fa-location-dot text-yellow-500"></i>
                        <h3>Right Upper Quadrant</h3>
                        <p>Gallbladder, liver, diaphragm, and referred cardiopulmonary causes.</p>
                    </div>
                    <div class="icon-card abdomen-region-card" data-region="luq" data-on-click="showDetails('luq')"
                        role="button" tabindex="0" aria-label="Show left upper quadrant differential"
                        aria-pressed="false">
                        <span class="abdomen-region-badge">LUQ</span>
                        <i class="fas fa-location-dot text-red-500"></i>
                        <h3>Left Upper Quadrant</h3>
                        <p>Spleen, stomach, pancreas tail, and thoracoabdominal overlap.</p>
                    </div>
                    <div class="icon-card abdomen-region-card" data-region="rlq" data-on-click="showDetails('rlq')"
                        role="button" tabindex="0" aria-label="Show right lower quadrant differential"
                        aria-pressed="false">
                        <span class="abdomen-region-badge">RLQ</span>
                        <i class="fas fa-location-dot text-blue-500"></i>
                        <h3>Right Lower Quadrant</h3>
                        <p>Appendix, terminal ileum, ureter, and urgent gynecologic pathology.</p>
                    </div>
                    <div class="icon-card abdomen-region-card" data-region="llq" data-on-click="showDetails('llq')"
                        role="button" tabindex="0" aria-label="Show left lower quadrant differential"
                        aria-pressed="false">
                        <span class="abdomen-region-badge">LLQ</span>
                        <i class="fas fa-location-dot text-green-500"></i>
                        <h3>Left Lower Quadrant</h3>
                        <p>Colon, ureter, and gynecologic disease with a diverticular bias.</p>
                    </div>
                    <div class="icon-card abdomen-region-card" data-region="epigastric"
                        data-on-click="showDetails('epigastric')" role="button" tabindex="0"
                        aria-label="Show epigastric differential" aria-pressed="false">
                        <span class="abdomen-region-badge">Epigastric</span>
                        <i class="fas fa-location-dot text-purple-500"></i>
                        <h3>Epigastric</h3>
                        <p>Pancreas, foregut, inferior wall ACS, and aortic catastrophe territory.</p>
                    </div>
                    <div class="icon-card abdomen-region-card" data-region="diffuse"
                        data-on-click="showDetails('diffuse')" role="button" tabindex="0"
                        aria-label="Show diffuse abdominal differential" aria-pressed="false">
                        <span class="abdomen-region-badge">Diffuse</span>
                        <i class="fas fa-location-dot text-gray-500"></i>
                        <h3>Diffuse / Generalized</h3>
                        <p>Think obstruction, ischemia, metabolic causes, and peritonitis early.</p>
                    </div>
                </div>
                <div id="details" class="abdomen-detail-panel mt-6 transition-all duration-500" aria-live="polite">
                    <div class="abdomen-detail-placeholder">
                        <i class="fas fa-location-crosshairs"></i>
                        <div>
                            <h3>Select an abdominal region</h3>
                            <p>Start with the pain location. Then widen the net with red flags, age, pregnancy status,
                                and vital-sign instability.</p>
                        </div>
                    </div>
                </div>
                <div class="flex justify-between mt-8">
                    <button class="btn btn-secondary" data-on-click="prevSlide()"><i class="fas fa-arrow-left"></i>
                        Previous</button>
                    <button class="btn" data-on-click="nextSlide()">Next <i class="fas fa-arrow-right"></i></button>
                </div>
            </div>
        </div>
    </div>

    <!-- Slide 3: Initial Approach -->
    <div class="slide" id="slide3">
        <div class="container">
            <div class="header">
                <h1>Initial Approach</h1>
                <p>The First 15 Minutes</p>
            </div>
            <div class="content">
                <div class="grid grid-cols-2 gap-6">
                    <div>
                        <h2 class="section-title"><i class="fas fa-history mr-2"></i>History & Vitals</h2>
                        <ul class="list-disc pl-5 space-y-2">
                            <li><strong>Vitals & General Appearance:</strong> Are they stable? Do they look sick (pale,
                                diaphoretic, writhing vs. still)?</li>
                            <li><strong>OPQRST & Past History:</strong> Get the full story. Prior surgeries are
                                critical.</li>
                            <li><strong>Key Questions:</strong> Ask about last bowel movement, last menstrual period,
                                and any vaginal bleeding/discharge.</li>
                            <li><strong>Pregnancy Test:</strong> On any female of child-bearing age. Non-negotiable.
                            </li>
                        </ul>
                    </div>
                    <div>
                        <h2 class="section-title"><i class="fas fa-hand-paper mr-2"></i>Physical Exam</h2>
                        <ul class="list-disc pl-5 space-y-2">
                            <li><strong>Look, then Listen, then Feel:</strong> Uncover the abdomen. Auscultate before
                                palpating.</li>
                            <li><strong>Palpate Smart:</strong> Start away from the pain, beginning lightly then going
                                deeper. Have patient bend their knees to relax the abdomen.</li>
                            <li><strong>Check for Peritoneal Signs:</strong> Assess for guarding, rebound, and pain with
                                shaking the stretcher (or jumping in kids).</li>
                            <li><strong>Don't Forget the Back & Below:</strong> Check for CVA tenderness
                                (pyelonephritis) and perform a testicular exam on all males.</li>
                        </ul>
                    </div>
                </div>
                <div class="highlight-box mt-6">
                    <h3 class="font-bold text-lg"><i class="fas fa-lightbulb"></i> Special Exam Maneuvers</h3>
                    <div class="grid grid-cols-2 md:grid-cols-4 gap-4 mt-4 text-center">
                        <div><i class="fas fa-arrow-up text-xl text-blue-500"></i>
                            <p class="font-semibold mt-1">Murphy's Sign</p>
                            <p class="text-sm">Inspiratory arrest on RUQ palpation (Cholecystitis)</p>
                        </div>
                        <div><i class="fas fa-people-arrows text-xl text-green-500"></i>
                            <p class="font-semibold mt-1">Rovsing's Sign</p>
                            <p class="text-sm">RLQ pain with LLQ palpation (Appendicitis)</p>
                        </div>
                        <div><i class="fas fa-running text-xl text-purple-500"></i>
                            <p class="font-semibold mt-1">Psoas Sign</p>
                            <p class="text-sm">Pain with hip extension (Appendicitis)</p>
                        </div>
                        <div><i class="fas fa-male text-xl text-red-500"></i>
                            <p class="font-semibold mt-1">Obturator Sign</p>
                            <p class="text-sm">Pain on internal rotation of flexed hip (Appendicitis)</p>
                        </div>
                    </div>
                </div>

                <div class="highlight-box mt-4 bg-yellow-50 border-yellow-500">
                    <h3 class="font-bold text-lg text-yellow-800"><i class="fas fa-exclamation-circle"></i> BIG PEARL:
                        Testicular Exam</h3>
                    <p class="text-yellow-700">Always perform a testicular exam on males with abdominal pain. A missed
                        testicular torsion is a catastrophic outcome.</p>
                </div>

                <div class="flex justify-between mt-8"><button class="btn btn-secondary" data-on-click="prevSlide()"><i
                            class="fas fa-arrow-left"></i> Previous</button><button class="btn"
                        data-on-click="nextSlide()">Next <i class="fas fa-arrow-right"></i></button></div>
            </div>
        </div>
    </div>

    <!-- Slide 4: Pain & Symptom Control -->
    <div class="slide" id="slide4">
        <div class="container">
            <div class="header">
                <h1>Pain & Symptom Control</h1>
                <p>Treating the Patient</p>
            </div>
            <div class="content">
                <h2 class="section-title">Provide Relief Early</h2>
                <div class="grid grid-cols-2 gap-6">
                    <div>
                        <h3 class="font-bold text-xl mb-3 text-indigo-800"><i class="fas fa-pills mr-2"></i> Analgesia
                        </h3>
                        <ul class="list-disc pl-5 space-y-2">
                            <li><strong>Don't Withhold Pain Meds:</strong> Treating pain does not mask the diagnosis or
                                change exam findings.</li>
                            <li><strong>Treat Severe Pain Early:</strong> Fentanyl or morphine are reasonable when pain is severe or the diagnosis is still evolving, while reassessment continues in parallel.</li>
                            <li><strong>Opioid-Sparing Options:</strong> Consider ketorolac 15-30 mg IV for renal colic or inflammatory pain when renal function, bleeding risk, and volume status allow.
                            </li>
                            <li><strong>Write for PRNs:</strong> Example: "Morphine 4mg IV, may repeat q15 min x2 doses,
                                PRN severe pain."</li>
                        </ul>
                    </div>
                    <div>
                        <h3 class="font-bold text-xl mb-3 text-teal-800"><i
                                class="fas fa-prescription-bottle-alt mr-2"></i> Antiemetics & Fluids</h3>
                        <ul class="list-disc pl-5 space-y-2">
                            <li><strong>Treat Nausea:</strong> Ondansetron (Zofran) 8mg IV is a standard and effective
                                first-line agent.</li>
                            <li><strong>Rehydrate:</strong> Provide IV fluids, especially if the patient has been
                                vomiting. Start with a 1L bolus in young, healthy patients. Use smaller boluses (e.g.,
                                500cc) in older patients or those with heart failure.</li>
                        </ul>
                    </div>
                </div>
                <div class="highlight-box mt-6 bg-red-50 border-red-500">
                    <h3 class="font-bold text-lg text-red-800"><i class="fas fa-times-circle"></i> Clinical Pitfall:
                        Meperidine</h3>
                    <p class="text-red-700">Avoid Demerol (meperidine). It has numerous side effects, including lowering
                        the seizure threshold, and offers no benefit over other opioids like Morphine or Fentanyl.</p>
                </div>
                <div class="flex justify-between mt-8"><button class="btn btn-secondary" data-on-click="prevSlide()"><i
                            class="fas fa-arrow-left"></i> Previous</button><button class="btn"
                        data-on-click="nextSlide()">Next <i class="fas fa-arrow-right"></i></button></div>
            </div>
        </div>
    </div>

    <!-- Slide 5: The Workup: Labs -->
    <div class="slide" id="slide5">
        <div class="container">
            <div class="header">
                <h1>The Workup: Labs</h1>
                <p>What to Order and Why</p>
            </div>
            <div class="content">
                <h2 class="section-title">Targeted Blood & Urine Tests</h2>
                <div class="grid grid-cols-2 gap-6">
                    <ul class="space-y-4">
                        <li class="flex items-start"><i class="fas fa-bacterium text-xl text-red-700 mr-4 mt-1"></i>
                            <div>
                                <h3 class="font-bold">CBC</h3>
                                <p>Consultants always want it, but up to 30% of appendicitis cases have a normal WBC.
                                </p>
                            </div>
                        </li>
                        <li class="flex items-start"><i class="fas fa-flask text-xl text-yellow-700 mr-4 mt-1"></i>
                            <div>
                                <h3 class="font-bold">BMP/Chem-7</h3>
                                <p>Assess for electrolyte disturbances from vomiting/diarrhea and check creatinine for
                                    CT contrast.</p>
                            </div>
                        </li>
                        <li class="flex items-start"><i class="fas fa-vial text-xl text-purple-700 mr-4 mt-1"></i>
                            <div>
                                <h3 class="font-bold">Lipase</h3>
                                <p>Essential for diagnosing pancreatitis (>3x ULN is highly specific). Amylase is not
                                    needed.</p>
                            </div>
                        </li>
                        <li class="flex items-start"><i class="fas fa-burn text-xl text-orange-500 mr-4 mt-1"></i>
                            <div>
                                <h3 class="font-bold">Lactate (VBG)</h3>
                                <p>Helpful when elevated, but not reliable enough to exclude early mesenteric ischemia.
                                    An elevated lactate is a major red flag, while a normal value does not rule it out.</p>
                            </div>
                        </li>
                    </ul>
                    <ul class="space-y-4">
                        <li class="flex items-start"><i class="fas fa-liver text-xl text-green-700 mr-4 mt-1"></i>
                            <div>
                                <h3 class="font-bold">LFTs</h3>
                                <p>Look for a cholestatic pattern (elevated Alk Phos/Bili) in biliary colic or
                                    cholangitis.</p>
                            </div>
                        </li>
                        <li class="flex items-start"><i class="fas fa-female text-xl text-pink-500 mr-4 mt-1"></i>
                            <div>
                                <h3 class="font-bold">Beta-hCG</h3>
                                <p>The most important test in a female of child-bearing age. Rules out ectopic
                                    pregnancy.</p>
                            </div>
                        </li>
                        <li class="flex items-start"><i
                                class="fas fa-toilet-paper text-xl text-indigo-700 mr-4 mt-1"></i>
                            <div>
                                <h3 class="font-bold">Urinalysis</h3>
                                <p>Look for signs of UTI or nephrolithiasis. Note: 20-30% of kidney stones have no
                                    hematuria.</p>
                            </div>
                        </li>
                        <li class="flex items-start"><i class="fas fa-tint text-xl text-red-900 mr-4 mt-1"></i>
                            <div>
                                <h3 class="font-bold">Coags (PT/INR)</h3>
                                <p>Standard pre-op lab. May be elevated in liver disease even before LFTs.</p>
                            </div>
                        </li>
                    </ul>
                </div>
                <div class="highlight-box mt-6">
                    <h3 class="font-bold text-lg"><i class="fas fa-info-circle"></i> Clinical Pearl</h3>
                    <p>A normal white blood cell count does not rule out serious pathology, especially in the elderly or
                        immunocompromised who may not mount a robust inflammatory response.</p>
                </div>
                <div class="flex justify-between mt-8"><button class="btn btn-secondary" data-on-click="prevSlide()"><i
                            class="fas fa-arrow-left"></i> Previous</button><button class="btn"
                        data-on-click="nextSlide()">Next <i class="fas fa-arrow-right"></i></button></div>
            </div>
        </div>
    </div>

    <!-- Slide 6: The Workup: Imaging -->
    <div class="slide" id="slide6">
        <div class="container">
            <div class="header">
                <h1>The Workup: Imaging</h1>
                <p>Choosing the Right Modality</p>
            </div>
            <div class="content">
                <h2 class="section-title">ACR Appropriateness Criteria</h2>
                <div class="space-y-6">
                    <div class="bg-gray-50 p-4 rounded-lg flex items-start"><i
                            class="fas fa-x-ray text-xl text-gray-700 mr-4 mt-1"></i>
                        <div>
                            <h3 class="font-bold text-gray-800">X-Ray (KUB)</h3>
                            <p>Limited utility. Primarily used to look for free air (perforation) or signs of high-grade
                                bowel obstruction.</p>
                        </div>
                    </div>
                    <div class="bg-blue-50 p-4 rounded-lg flex items-start"><i
                            class="fas fa-ultrasound text-xl text-blue-700 mr-4 mt-1"></i>
                        <div>
                            <h3 class="font-bold text-blue-800">Ultrasound (POCUS/Radiology)</h3>
                            <p><strong>Excellent for:</strong> Gallbladder disease (cholecystitis), GYN pathology
                                (ovarian torsion, ectopic pregnancy), hydronephrosis (kidney stones), AAA screening, and
                                free fluid. The best initial test for RUQ pain.</p>
                        </div>
                    </div>
                    <div class="bg-red-50 p-4 rounded-lg flex items-start"><i
                            class="fas fa-laptop-medical text-xl text-red-700 mr-4 mt-1"></i>
                        <div>
                            <h3 class="font-bold text-red-800">CT Scan</h3>
                            <p><strong>The workhorse for undifferentiated pain.</strong> Excellent for appendicitis
                                (RLQ), diverticulitis (LLQ), abscesses, and bowel obstruction. Use IV contrast when
                                evaluating infection or inflammation, and use CTA when mesenteric ischemia or another
                                vascular cause is suspected. A non-contrast CT is best for kidney stones.</p>
                        </div>
                    </div>
                    <div class="bg-purple-50 p-4 rounded-lg flex items-start"><i
                            class="fas fa-magnet text-xl text-purple-700 mr-4 mt-1"></i>
                        <div>
                            <h3 class="font-bold text-purple-800">MRI</h3>
                            <p>Emerging option for pregnant patients or when CT is contraindicated (e.g., appendicitis
                                in pregnancy). High sensitivity without radiation.</p>
                        </div>
                    </div>
                </div>
                <div class="highlight-box mt-6">
                    <h3 class="font-bold text-lg"><i class="fas fa-radiation-alt"></i> Image Wisely</h3>
                    <p>Always consider the patient's age and clinical question. In young women, consider a transvaginal
                        ultrasound first. In children and pregnant patients, ultrasound and MRI are preferred to avoid
                        radiation.</p>
                </div>
                <div class="flex justify-between mt-8"><button class="btn btn-secondary" data-on-click="prevSlide()"><i
                            class="fas fa-arrow-left"></i> Previous</button><button class="btn"
                        data-on-click="nextSlide()">Next <i class="fas fa-arrow-right"></i></button></div>
            </div>
        </div>
    </div>

    <!-- Slide 7: Red Flags -->
    <div class="slide" id="slide7">
        <div class="container">
            <div class="header">
                <h1>Red Flags</h1>
                <p>"Can't Miss" Abdominal Pain Diagnoses</p>
            </div>
            <div class="content">
                <h2 class="section-title">Diagnoses with High Morbidity</h2>
                <div class="icon-container">
                    <div class="icon-card" data-on-click="showRedFlagDetails('aaa')" role="button" tabindex="0"
                        aria-label="View details"><i class="fas fa-heartbeat text-red-700 text-3xl mb-2"></i>
                        <h3 class="font-bold">AAA</h3>
                    </div>
                    <div class="icon-card" data-on-click="showRedFlagDetails('ischemia')" role="button" tabindex="0"
                        aria-label="View details"><i class="fas fa-wind text-red-700 text-3xl mb-2"></i>
                        <h3 class="font-bold">Mesenteric Ischemia</h3>
                    </div>
                    <div class="icon-card" data-on-click="showRedFlagDetails('ectopic')" role="button" tabindex="0"
                        aria-label="View details"><i class="fas fa-female text-red-700 text-3xl mb-2"></i>
                        <h3 class="font-bold">Ectopic Pregnancy</h3>
                    </div>
                    <div class="icon-card" data-on-click="showRedFlagDetails('perforation')" role="button" tabindex="0"
                        aria-label="View details"><i class="fas fa-exclamation-triangle text-red-700 text-3xl mb-2"></i>
                        <h3 class="font-bold">Bowel Perforation</h3>
                    </div>
                    <div class="icon-card" data-on-click="showRedFlagDetails('torsion')" role="button" tabindex="0"
                        aria-label="View details"><i class="fas fa-sync-alt text-red-700 text-3xl mb-2"></i>
                        <h3 class="font-bold">Torsion</h3>
                    </div>
                    <div class="icon-card" data-on-click="showRedFlagDetails('mi')" role="button" tabindex="0"
                        aria-label="View details"><i class="fas fa-heart-pulse text-red-700 text-3xl mb-2"></i>
                        <h3 class="font-bold">MI</h3>
                    </div>
                </div>
                <div id="redflag-details" class="mt-6 transition-all duration-500"></div>
                <div class="highlight-box mt-6 bg-yellow-50 border-yellow-500">
                    <h3 class="font-bold text-lg text-yellow-800"><i class="fas fa-exclamation-triangle"></i> BIG PEARL:
                        The Elderly Patient</h3>
                    <p class="text-yellow-700">Mortality in elderly patients with abdominal pain approaches 10%,
                        comparable to or exceeding that of STEMI—maintain high suspicion and low threshold for advanced
                        imaging.</p>
                </div>
                <div class="highlight-box mt-4">
                    <h3 class="font-bold text-lg"><i class="fas fa-user-md"></i> Surgical Consult</h3>
                    <p>If your imaging is negative but the patient still has a concerning abdominal exam or looks
                        unwell, get a surgical consult. Nothing is 100%, and clinical gestalt is important.</p>
                </div>
                <div class="flex justify-between mt-8"><button class="btn btn-secondary" data-on-click="prevSlide()"><i
                            class="fas fa-arrow-left"></i> Previous</button><button class="btn"
                        data-on-click="nextSlide()">Next <i class="fas fa-arrow-right"></i></button></div>
            </div>
        </div>
    </div>

    <!-- Slide 8: Summary -->
    <div class="slide" id="slide8">
        <div class="container">
            <div class="header">
                <h1>Summary & Disposition</h1>
                <p>Key Takeaways</p>
            </div>
            <div class="content">
                <h2 class="section-title">Abdominal Pain Checklist</h2>
                <div class="grid grid-cols-2 gap-6">
                    <div class="bg-green-50 p-6 rounded-lg">
                        <h3 class="font-bold text-xl mb-3 text-green-800"><i class="fas fa-check-circle mr-2"></i> Core
                            Principles</h3>
                        <ul class="space-y-3">
                            <li class="flex items-start"><i
                                    class="fas fa-history text-green-600 mr-3 mt-1"></i><span><strong>History is
                                        King:</strong> A detailed history and OPQRST will guide your entire
                                    workup.</span></li>
                            <li class="flex items-start"><i
                                    class="fas fa-map-marker-alt text-green-600 mr-3 mt-1"></i><span><strong>Think
                                        Anatomically:</strong> Use quadrants to build your differential.</span></li>
                            <li class="flex items-start"><i
                                    class="fas fa-user-shield text-green-600 mr-3 mt-1"></i><span><strong>Respect
                                        Special Populations:</strong> The elderly and immunocompromised need an
                                    aggressive workup.</span></li>
                            <li class="flex items-start"><i
                                    class="fas fa-sync-alt text-green-600 mr-3 mt-1"></i><span><strong>Don't Miss
                                        Torsion:</strong> Testicular and ovarian torsion are time-sensitive
                                    emergencies.</span></li>
                        </ul>
                    </div>
                    <div class="bg-blue-50 p-6 rounded-lg">
                        <h3 class="font-bold text-xl mb-3 text-blue-800"><i class="fas fa-bolt mr-2"></i> Immediate
                            Actions</h3>
                        <ul class="space-y-3">
                            <li class="flex items-start"><i
                                    class="fas fa-vitals text-blue-600 mr-3 mt-1"></i><span><strong>Assess for
                                        Stability:</strong> Vitals first. Address hypotension and tachycardia
                                    immediately.</span></li>
                            <li class="flex items-start"><i
                                    class="fas fa-venus text-blue-600 mr-3 mt-1"></i><span><strong>Rule out
                                        Ectopic:</strong> Get a urine pregnancy test on all eligible females.</span>
                            </li>
                            <li class="flex items-start"><i
                                    class="fas fa-heart-pulse text-blue-600 mr-3 mt-1"></i><span><strong>Get an
                                        ECG:</strong> In patients with epigastric pain or cardiac risk factors.</span>
                            </li>
                            <li class="flex items-start"><i
                                    class="fas fa-pills text-blue-600 mr-3 mt-1"></i><span><strong>Provide Pain
                                        Relief:</strong> Don't withhold analgesia.</span></li>
                        </ul>
                    </div>
                </div>
                <div class="highlight-box mt-6">
                    <h3 class="font-bold text-lg"><i class="fas fa-file-medical-alt"></i> Discharge Instructions</h3>
                    <p>Document a repeat abdominal exam before discharge. Counsel patients to return immediately for
                        worsening pain, vomiting, or if they just aren't getting better in 12-24 hours. Don't prescribe
                        excessive anti-emetics.</p>
                </div>
                <div class="flex justify-between mt-8"><button class="btn btn-secondary" data-on-click="prevSlide()"><i
                            class="fas fa-arrow-left"></i> Previous</button><button class="btn"
                        data-on-click="nextSlide()">Next <i class="fas fa-arrow-right"></i></button></div>
            </div>
        </div>
    </div>

    <!-- Slide 9: Common Pitfalls -->
    <div class="slide" id="slide9">
        <div class="container">
            <div class="header">
                <h1>Common Pitfalls</h1>
                <p>Avoid These Critical Mistakes</p>
            </div>
            <div class="content">
                <h2 class="section-title">Diagnostic Errors to Avoid</h2>
                <div class="space-y-6">
                    <div class="bg-red-50 p-6 rounded-lg border-l-4 border-red-500">
                        <h3 class="font-bold text-xl mb-3 text-red-800"><i class="fas fa-exclamation-triangle mr-2"></i>
                            Missing the Surgical Abdomen</h3>
                        <p class="text-red-700">Never discharge a patient with abdominal pain who "looks sick" or has
                            peritoneal signs, even with a negative workup. Get surgical consultation early.</p>
                    </div>
                    <div class="bg-orange-50 p-6 rounded-lg border-l-4 border-orange-500">
                        <h3 class="font-bold text-xl mb-3 text-orange-800"><i class="fas fa-brain mr-2"></i> Cognitive
                            Biases</h3>
                        <p class="text-orange-700">Avoid anchoring on the first diagnosis that comes to mind. Consider
                            atypical presentations in elderly patients and maintain a broad differential.</p>
                    </div>
                    <div class="bg-yellow-50 p-6 rounded-lg border-l-4 border-yellow-500">
                        <h3 class="font-bold text-xl mb-3 text-yellow-800"><i class="fas fa-clock mr-2"></i> Time is
                            Tissue</h3>
                        <p class="text-yellow-700">Don't delay imaging or consultation for suspected ischemic
                            conditions. Mesenteric ischemia and testicular torsion require emergent intervention.</p>
                    </div>
                </div>
                <div class="flex justify-between mt-8"><button class="btn btn-secondary" data-on-click="prevSlide()"><i
                            class="fas fa-arrow-left"></i> Previous</button><button class="btn"
                        data-on-click="nextSlide()">Next <i class="fas fa-arrow-right"></i></button></div>
            </div>
        </div>
    </div>

    <!-- Slide 10: Case Studies -->
    <div class="slide" id="slide10">
        <div class="container">
            <div class="header">
                <h1>Case Studies</h1>
                <p>Real-World Application</p>
            </div>
            <div class="content">
                <h2 class="section-title">Clinical Scenarios</h2>
                <div class="space-y-6">
                    <div class="bg-blue-50 p-6 rounded-lg">
                        <h3 class="font-bold text-xl mb-3 text-blue-800"><i class="fas fa-user-md mr-2"></i> Case 1: The
                            Missed AAA</h3>
                        <p class="mb-3"><strong>Presentation:</strong> 75-year-old male with vague abdominal pain.
                            Normal vitals, soft abdomen.</p>
                        <p class="mb-3"><strong>Mistake:</strong> Discharged without imaging because "he doesn't look
                            sick."</p>
                        <p class="text-red-700"><strong>Outcome:</strong> Returned 12 hours later in shock from a
                            ruptured 8cm AAA. Died in OR.</p>
                        <p class="text-blue-700 font-semibold">Lesson: Never discharge elderly patients with abdominal
                            pain without definitive imaging.</p>
                    </div>
                    <div class="bg-green-50 p-6 rounded-lg">
                        <h3 class="font-bold text-xl mb-3 text-green-800"><i class="fas fa-female mr-2"></i> Case 2: The
                            Ectopic Pregnancy</h3>
                        <p class="mb-3"><strong>Presentation:</strong> 22-year-old female with LLQ pain. Missed last
                            period, positive home pregnancy test.</p>
                        <p class="mb-3"><strong>Correct Action:</strong> Immediate transvaginal ultrasound revealed
                            ectopic pregnancy.</p>
                        <p class="text-green-700"><strong>Outcome:</strong> Laparoscopic salpingectomy, patient
                            recovered fully.</p>
                        <p class="text-blue-700 font-semibold">Lesson: All females of childbearing age with abdominal
                            pain need pregnancy testing.</p>
                    </div>
                </div>
                <div class="flex justify-between mt-8"><button class="btn btn-secondary" data-on-click="prevSlide()"><i
                            class="fas fa-arrow-left"></i> Previous</button><button class="btn"
                        data-on-click="nextSlide()">Next <i class="fas fa-arrow-right"></i></button></div>
            </div>
        </div>
    </div>

    <!-- Slide 11: Special Considerations -->
    <div class="slide" id="slide11">
        <div class="container">
            <div class="header">
                <h1>Special Considerations</h1>
                <p>Unique Patient Populations</p>
            </div>
            <div class="content">
                <h2 class="section-title">High-Risk Groups</h2>
                <div class="grid grid-cols-2 gap-6">
                    <div class="bg-purple-50 p-6 rounded-lg">
                        <h3 class="font-bold text-xl mb-3 text-purple-800"><i class="fas fa-user-clock mr-2"></i>
                            Elderly Patients</h3>
                        <ul class="space-y-2">
                            <li><strong>Atypical Presentations:</strong> May present with confusion, falls, or weakness
                                rather than pain</li>
                            <li><strong>Lower Pain Threshold:</strong> Severe pathology may present with minimal
                                symptoms</li>
                            <li><strong>Higher Risk:</strong> Older adults have higher admission, surgery, and mortality risk even when the initial exam looks less dramatic.</li>
                            <li><strong>Lower Threshold for Imaging:</strong> CT scan is often the first test</li>
                        </ul>
                    </div>
                    <div class="bg-pink-50 p-6 rounded-lg">
                        <h3 class="font-bold text-xl mb-3 text-pink-800"><i class="fas fa-baby mr-2"></i> Pediatric
                            Patients</h3>
                        <ul class="space-y-2">
                            <li><strong>Communication Challenges:</strong> Young children may not localize pain well
                            </li>
                            <li><strong>Appendicitis:</strong> Perforation rate is high due to delayed diagnosis</li>
                            <li><strong>Consider Intussusception:</strong> In toddlers with intermittent abdominal pain
                            </li>
                            <li><strong>Ultrasound First:</strong> Avoid radiation when possible</li>
                        </ul>
                    </div>
                    <div class="bg-indigo-50 p-6 rounded-lg">
                        <h3 class="font-bold text-xl mb-3 text-indigo-800"><i class="fas fa-shield-alt mr-2"></i>
                            Immunocompromised</h3>
                        <ul class="space-y-2">
                            <li><strong>Subtle Signs:</strong> May not mount typical inflammatory response</li>
                            <li><strong>Higher Risk Infections:</strong> Consider opportunistic pathogens</li>
                            <li><strong>Lower Threshold for Admission:</strong> Even with equivocal findings</li>
                            <li><strong>Broad-spectrum Antibiotics:</strong> If infection is suspected</li>
                        </ul>
                    </div>
                    <div class="bg-teal-50 p-6 rounded-lg">
                        <h3 class="font-bold text-xl mb-3 text-teal-800"><i class="fas fa-venus mr-2"></i> Pregnant
                            Patients</h3>
                        <ul class="space-y-2">
                            <li><strong>Always Test for Pregnancy:</strong> Even if they say they're not pregnant</li>
                            <li><strong>Radiation Concerns:</strong> Use ultrasound and MRI when possible</li>
                            <li><strong>Normal Physiologic Changes:</strong> May mask pathology</li>
                            <li><strong>Ectopic Pregnancy:</strong> Life-threatening emergency</li>
                        </ul>
                    </div>
                </div>
                <div class="flex justify-between mt-8"><button class="btn btn-secondary" data-on-click="prevSlide()"><i
                            class="fas fa-arrow-left"></i> Previous</button><button class="btn"
                        data-on-click="nextSlide()">Next <i class="fas fa-arrow-right"></i></button></div>
            </div>
        </div>
    </div>

    <!-- Slide 12: Diagnostic Algorithms -->
    <div class="slide" id="slide12">
        <div class="container">
            <div class="header">
                <h1>Diagnostic Algorithms</h1>
                <p>Systematic Approach</p>
            </div>
            <div class="content">
                <h2 class="section-title">Decision-Making Framework</h2>
                <div class="space-y-6">
                    <div class="bg-gray-50 p-6 rounded-lg">
                        <h3 class="font-bold text-xl mb-4 text-gray-800"><i class="fas fa-sitemap mr-2"></i> RUQ Pain
                            Algorithm</h3>
                        <div class="space-y-2 text-sm">
                            <p><strong>1. Ultrasound:</strong> Look for gallstones, gallbladder wall thickening,
                                pericholecystic fluid</p>
                            <p><strong>2. If negative:</strong> Check LFTs for cholestasis pattern</p>
                            <p><strong>3. Consider:</strong> Hepatitis, liver abscess, pneumonia, cardiac causes</p>
                            <p><strong>4. CT if needed:</strong> For complications or unclear diagnosis</p>
                        </div>
                    </div>
                    <div class="bg-gray-50 p-6 rounded-lg">
                        <h3 class="font-bold text-xl mb-4 text-gray-800"><i class="fas fa-sitemap mr-2"></i> RLQ Pain
                            Algorithm</h3>
                        <div class="space-y-2 text-sm">
                            <p><strong>1. Pregnancy test:</strong> All females of childbearing age</p>
                            <p><strong>2. Ultrasound:</strong> For GYN pathology (ectopic, ovarian torsion)</p>
                            <p><strong>3. CT if negative:</strong> For appendicitis or diverticulitis</p>
                            <p><strong>4. Consider:</strong> UTI, nephrolithiasis, hernias</p>
                        </div>
                    </div>
                    <div class="bg-gray-50 p-6 rounded-lg">
                        <h3 class="font-bold text-xl mb-4 text-gray-800"><i class="fas fa-sitemap mr-2"></i> Diffuse
                            Pain Algorithm</h3>
                        <div class="space-y-2 text-sm">
                            <p><strong>1. Assess stability:</strong> Vitals, peritoneal signs</p>
                            <p><strong>2. If unstable:</strong> Immediate surgical consultation</p>
                            <p><strong>3. If stable:</strong> CT scan for bowel obstruction, ischemia</p>
                            <p><strong>4. Labs:</strong> Lactate for ischemia, amylase/lipase</p>
                        </div>
                    </div>
                </div>
                <div class="flex justify-between mt-8"><button class="btn btn-secondary" data-on-click="prevSlide()"><i
                            class="fas fa-arrow-left"></i> Previous</button><button class="btn"
                        data-on-click="nextSlide()">Next <i class="fas fa-arrow-right"></i></button></div>
            </div>
        </div>
    </div>

    <!-- Slide 13: When to Consult -->
    <div class="slide" id="slide13">
        <div class="container">
            <div class="header">
                <h1>When to Consult</h1>
                <p>Know When to Ask for Help</p>
            </div>
            <div class="content">
                <h2 class="section-title">Consultation Triggers</h2>
                <div class="grid grid-cols-2 gap-6">
                    <div class="bg-red-50 p-6 rounded-lg border-l-4 border-red-500">
                        <h3 class="font-bold text-xl mb-3 text-red-800"><i class="fas fa-phone mr-2"></i> Immediate
                            Surgical Consultation</h3>
                        <ul class="space-y-2 text-red-700">
                            <li>Peritoneal signs (rebound, guarding)</li>
                            <li>Hemodynamically unstable</li>
                            <li>Severe pain despite analgesia</li>
                            <li>Signs of sepsis</li>
                            <li>Suspected ischemic bowel</li>
                            <li>Free air on imaging</li>
                        </ul>
                    </div>
                    <div class="bg-yellow-50 p-6 rounded-lg border-l-4 border-yellow-500">
                        <h3 class="font-bold text-xl mb-3 text-yellow-800"><i class="fas fa-clock mr-2"></i> Urgent
                            Consultation</h3>
                        <ul class="space-y-2 text-yellow-700">
                            <li>Equivocal CT findings</li>
                            <li>Elderly patient with abdominal pain</li>
                            <li>Immunocompromised host</li>
                            <li>Pregnant patient</li>
                            <li>Failed outpatient management</li>
                        </ul>
                    </div>
                    <div class="bg-blue-50 p-6 rounded-lg border-l-4 border-blue-500">
                        <h3 class="font-bold text-xl mb-3 text-blue-800"><i class="fas fa-stethoscope mr-2"></i>
                            Specialty Consultation</h3>
                        <ul class="space-y-2 text-blue-700">
                            <li>Obstetrics/Gynecology: Female reproductive issues</li>
                            <li>Urology: Renal colic, testicular pain</li>
                            <li>Gastroenterology: Chronic liver disease</li>
                            <li>Cardiology: Suspected cardiac etiology</li>
                        </ul>
                    </div>
                    <div class="bg-green-50 p-6 rounded-lg border-l-4 border-green-500">
                        <h3 class="font-bold text-xl mb-3 text-green-800"><i class="fas fa-home mr-2"></i> Safe for
                            Discharge</h3>
                        <ul class="space-y-2 text-green-700">
                            <li>Clear diagnosis with outpatient follow-up</li>
                            <li>Reliable patient with return precautions</li>
                            <li>Resolved symptoms with conservative management</li>
                            <li>Negative workup with low clinical suspicion</li>
                        </ul>
                    </div>
                </div>
                <div class="flex justify-between mt-8"><button class="btn btn-secondary" data-on-click="prevSlide()"><i
                            class="fas fa-arrow-left"></i> Previous</button><button class="btn"
                        data-on-click="nextSlide()">Next <i class="fas fa-arrow-right"></i></button></div>
            </div>
        </div>
    </div>

    <!-- Slide 14: Pain Management Revisited -->
    <div class="slide" id="slide14">
        <div class="container">
            <div class="header">
                <h1>Pain Management Revisited</h1>
                <p>Advanced Strategies</p>
            </div>
            <div class="content">
                <h2 class="section-title">Beyond the Basics</h2>
                <div class="grid grid-cols-2 gap-6">
                    <div>
                        <h3 class="font-bold text-xl mb-3 text-indigo-800"><i class="fas fa-pills mr-2"></i> Multimodal
                            Analgesia</h3>
                        <ul class="list-disc pl-5 space-y-2">
                            <li><strong>Combination Therapy:</strong> Opioids + NSAIDs + acetaminophen for synergistic
                                effect</li>
                            <li><strong>Regional Blocks:</strong> Consider TAP blocks for abdominal pain in appropriate
                                patients</li>
                            <li><strong>Ketamine:</strong> Low-dose ketamine (0.1-0.3 mg/kg) for opioid-sparing
                                analgesia</li>
                            <li><strong>Non-Pharmacologic:</strong> Heat therapy, positioning, distraction techniques
                            </li>
                        </ul>
                    </div>
                    <div>
                        <h3 class="font-bold text-xl mb-3 text-teal-800"><i class="fas fa-brain mr-2"></i> Special
                            Situations</h3>
                        <ul class="list-disc pl-5 space-y-2">
                            <li><strong>Renal Colic:</strong> NSAIDs are first-line; opioids for breakthrough pain</li>
                            <li><strong>Biliary Colic:</strong> NSAIDs and antiemetics are often useful first; opioids can still be added when pain remains severe.</li>
                            <li><strong>Pediatric Patients:</strong> Weight-based dosing; consider non-pharmacologic
                                options</li>
                            <li><strong>Pregnancy:</strong> Acetaminophen first-line; opioids if necessary</li>
                        </ul>
                    </div>
                </div>
                <div class="highlight-box mt-6 bg-yellow-50 border-yellow-500">
                    <h3 class="font-bold text-lg text-yellow-800"><i class="fas fa-balance-scale"></i> Risk-Benefit
                        Analysis</h3>
                    <p class="text-yellow-700">Weigh the risks of analgesia (masking diagnosis) against the benefits
                        (patient comfort, improved examination). In stable patients, the benefits far outweigh the
                        minimal risks.</p>
                </div>
                <div class="flex justify-between mt-8"><button class="btn btn-secondary" data-on-click="prevSlide()"><i
                            class="fas fa-arrow-left"></i> Previous</button><button class="btn"
                        data-on-click="nextSlide()">Next <i class="fas fa-arrow-right"></i></button></div>
            </div>
        </div>
    </div>

    <!-- Slide 15: Laboratory Interpretation -->
    <div class="slide" id="slide15">
        <div class="container">
            <div class="header">
                <h1>Laboratory Interpretation</h1>
                <p>Beyond the Numbers</p>
            </div>
            <div class="content">
                <h2 class="section-title">Understanding Lab Results</h2>
                <div class="space-y-6">
                    <div class="bg-white border-2 border-gray-200 p-6 rounded-lg">
                        <h3 class="font-bold text-xl mb-4 text-gray-800"><i class="fas fa-flask mr-2"></i> Common
                            Patterns</h3>
                        <div class="grid grid-cols-2 gap-4">
                            <div class="bg-red-50 p-4 rounded">
                                <h4 class="font-bold text-red-800">Cholangitis Pattern</h4>
                                <p class="text-sm text-red-700">↑ ALP, ↑ Total bilirubin, ↑ WBC, fever</p>
                            </div>
                            <div class="bg-blue-50 p-4 rounded">
                                <h4 class="font-bold text-blue-800">Pancreatitis Pattern</h4>
                                <p class="text-sm text-blue-700">↑ Lipase (>3x ULN), ↑ Amylase, metabolic abnormalities
                                </p>
                            </div>
                            <div class="bg-green-50 p-4 rounded">
                                <h4 class="font-bold text-green-800">Bowel Obstruction Pattern</h4>
                                <p class="text-sm text-green-700">↑ WBC, metabolic acidosis, dehydration</p>
                            </div>
                            <div class="bg-purple-50 p-4 rounded">
                                <h4 class="font-bold text-purple-800">Ischemia Pattern</h4>
                                <p class="text-sm text-purple-700">↑ Lactate, ↑ WBC, metabolic acidosis</p>
                            </div>
                        </div>
                    </div>
                    <div class="bg-yellow-50 p-6 rounded-lg border-l-4 border-yellow-500">
                        <h3 class="font-bold text-xl mb-3 text-yellow-800"><i
                                class="fas fa-exclamation-triangle mr-2"></i> Pitfalls in Lab Interpretation</h3>
                        <ul class="space-y-2 text-yellow-700">
                            <li><strong>Normal WBC doesn't rule out appendicitis</strong> (especially in elderly or
                                immunocompromised)</li>
                            <li><strong>Amylase is less specific than lipase</strong> for pancreatitis</li>
                            <li><strong>LFTs may be normal early</strong> in acute hepatitis or cholecystitis</li>
                            <li><strong>Beta-hCG can be negative early</strong> in very early pregnancy</li>
                        </ul>
                    </div>
                </div>
                <div class="flex justify-between mt-8"><button class="btn btn-secondary" data-on-click="prevSlide()"><i
                            class="fas fa-arrow-left"></i> Previous</button><button class="btn"
                        data-on-click="nextSlide()">Next <i class="fas fa-arrow-right"></i></button></div>
            </div>
        </div>
    </div>

    <!-- Slide 16: Imaging Selection Guide -->
    <div class="slide" id="slide16">
        <div class="container">
            <div class="header">
                <h1>Imaging Selection Guide</h1>
                <p>ACR Guidelines in Practice</p>
            </div>
            <div class="content">
                <h2 class="section-title">Choosing the Right Test</h2>
                <div class="overflow-x-auto">
                    <table class="w-full border-collapse border border-gray-300 bg-white">
                        <thead class="bg-gray-50">
                            <tr>
                                <th class="border border-gray-300 p-3 text-left font-bold">Clinical Scenario</th>
                                <th class="border border-gray-300 p-3 text-left font-bold">First-Line Imaging</th>
                                <th class="border border-gray-300 p-3 text-left font-bold">When to Escalate</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr class="hover:bg-gray-50">
                                <td class="border border-gray-300 p-3">RUQ pain, suspected cholecystitis</td>
                                <td class="border border-gray-300 p-3">Ultrasound</td>
                                <td class="border border-gray-300 p-3">CT if complications suspected</td>
                            </tr>
                            <tr class="hover:bg-gray-50">
                                <td class="border border-gray-300 p-3">RLQ pain, suspected appendicitis</td>
                                <td class="border border-gray-300 p-3">CT (preferred) or ultrasound</td>
                                <td class="border border-gray-300 p-3">MRI in pregnancy</td>
                            </tr>
                            <tr class="hover:bg-gray-50">
                                <td class="border border-gray-300 p-3">Suspected bowel obstruction</td>
                                <td class="border border-gray-300 p-3">CT abdomen/pelvis</td>
                                <td class="border border-gray-300 p-3">Contrast CT for ischemia</td>
                            </tr>
                            <tr class="hover:bg-gray-50">
                                <td class="border border-gray-300 p-3">Flank pain, suspected stone</td>
                                <td class="border border-gray-300 p-3">Non-contrast CT</td>
                                <td class="border border-gray-300 p-3">Ultrasound if radiation concern</td>
                            </tr>
                            <tr class="hover:bg-gray-50">
                                <td class="border border-gray-300 p-3">Pregnant with abdominal pain</td>
                                <td class="border border-gray-300 p-3">Ultrasound</td>
                                <td class="border border-gray-300 p-3">MRI if ultrasound inconclusive</td>
                            </tr>
                        </tbody>
                    </table>
                </div>
                <div class="highlight-box mt-6">
                    <h3 class="font-bold text-lg"><i class="fas fa-radiation-alt"></i> Radiation Awareness</h3>
                    <p>CT scans deliver significant radiation. Use ultrasound first when appropriate, especially in
                        young patients and women of childbearing age.</p>
                </div>
                <div class="flex justify-between mt-8"><button class="btn btn-secondary" data-on-click="prevSlide()"><i
                            class="fas fa-arrow-left"></i> Previous</button><button class="btn"
                        data-on-click="nextSlide()">Next <i class="fas fa-arrow-right"></i></button></div>
            </div>
        </div>
    </div>

    <!-- Slide 17: Complications -->
    <div class="slide" id="slide17">
        <div class="container">
            <div class="header">
                <h1>Complications</h1>
                <p>What Can Go Wrong</p>
            </div>
            <div class="content">
                <h2 class="section-title">Recognizing Deterioration</h2>
                <div class="grid grid-cols-2 gap-6">
                    <div class="bg-red-50 p-6 rounded-lg">
                        <h3 class="font-bold text-xl mb-3 text-red-800"><i class="fas fa-exclamation-circle mr-2"></i>
                            Surgical Complications</h3>
                        <ul class="space-y-2 text-red-700">
                            <li><strong>Perforation:</strong> Free air, peritonitis, sepsis</li>
                            <li><strong>Abscess formation:</strong> Persistent fever, worsening pain</li>
                            <li><strong>Bowel ischemia:</strong> Metabolic acidosis, elevated lactate</li>
                            <li><strong>Hemorrhage:</strong> Hypotension, tachycardia, anemia</li>
                        </ul>
                    </div>
                    <div class="bg-orange-50 p-6 rounded-lg">
                        <h3 class="font-bold text-xl mb-3 text-orange-800"><i class="fas fa-clock mr-2"></i>
                            Time-Sensitive Issues</h3>
                        <ul class="space-y-2 text-orange-700">
                            <li><strong>Testicular torsion:</strong> >6 hours = orchiectomy risk</li>
                            <li><strong>Ovarian torsion:</strong> Tissue death within hours</li>
                            <li><strong>AAA rupture:</strong> 90% mortality if not repaired emergently</li>
                            <li><strong>Mesenteric ischemia:</strong> Hours to bowel infarction</li>
                        </ul>
                    </div>
                    <div class="bg-blue-50 p-6 rounded-lg">
                        <h3 class="font-bold text-xl mb-3 text-blue-800"><i class="fas fa-pills mr-2"></i>
                            Medication-Related</h3>
                        <ul class="space-y-2 text-blue-700">
                            <li><strong>NSAID gastritis:</strong> In patients with ulcers</li>
                            <li><strong>Opioid ileus:</strong> Especially in elderly</li>
                            <li><strong>Contrast nephropathy:</strong> In patients with renal impairment</li>
                            <li><strong>Allergic reactions:</strong> To contrast or medications</li>
                        </ul>
                    </div>
                    <div class="bg-green-50 p-6 rounded-lg">
                        <h3 class="font-bold text-xl mb-3 text-green-800"><i class="fas fa-user-md mr-2"></i> Iatrogenic
                            Complications</h3>
                        <ul class="space-y-2 text-green-700">
                            <li><strong>Missed diagnosis:</strong> Discharged with serious pathology</li>
                            <li><strong>Delayed consultation:</strong> Failure to involve specialists</li>
                            <li><strong>Inappropriate imaging:</strong> Radiation exposure or wrong test</li>
                            <li><strong>Inadequate follow-up:</strong> No return precautions</li>
                        </ul>
                    </div>
                </div>
                <div class="flex justify-between mt-8"><button class="btn btn-secondary" data-on-click="prevSlide()"><i
                            class="fas fa-arrow-left"></i> Previous</button><button class="btn"
                        data-on-click="nextSlide()">Next <i class="fas fa-arrow-right"></i></button></div>
            </div>
        </div>
    </div>

    <!-- Slide 18: Follow-up Care -->
    <div class="slide" id="slide18">
        <div class="container">
            <div class="header">
                <h1>Follow-up Care</h1>
                <p>After the ED Visit</p>
            </div>
            <div class="content">
                <h2 class="section-title">Discharge Planning</h2>
                <div class="grid grid-cols-2 gap-6">
                    <div>
                        <h3 class="font-bold text-xl mb-3 text-green-800"><i class="fas fa-file-medical mr-2"></i>
                            Return Precautions</h3>
                        <ul class="list-disc pl-5 space-y-2">
                            <li><strong>Red flags for return:</strong> Worsening pain, vomiting, fever, inability to
                                eat/drink</li>
                            <li><strong>Timeframe:</strong> Return immediately if symptoms worsen within 24 hours</li>
                            <li><strong>Follow-up:</strong> Primary care within 1-2 days for most conditions</li>
                            <li><strong>Specialist referral:</strong> Surgery, gastroenterology, or gynecology as
                                indicated</li>
                        </ul>
                    </div>
                    <div>
                        <h3 class="font-bold text-xl mb-3 text-blue-800"><i class="fas fa-prescription-bottle mr-2"></i>
                            Medication Management</h3>
                        <ul class="list-disc pl-5 space-y-2">
                            <li><strong>Pain control:</strong> Prescribe adequate analgesia for 2-3 days</li>
                            <li><strong>Antiemetics:</strong> Only if needed; avoid routine prescribing</li>
                            <li><strong>Antibiotics:</strong> Complete full courses if prescribed</li>
                            <li><strong>NSAIDs:</strong> With food and PPI protection if risk factors present</li>
                        </ul>
                    </div>
                </div>
                <div class="highlight-box mt-6 bg-yellow-50 border-yellow-500">
                    <h3 class="font-bold text-lg text-yellow-800"><i class="fas fa-phone mr-2"></i> When to Call the
                        Doctor</h3>
                    <p class="text-yellow-700">Instruct patients to call their physician or return to ED for: severe
                        pain not relieved by prescribed medications, persistent vomiting, high fever (>101.5°F), signs
                        of dehydration, or any new symptoms.</p>
                </div>
                <div class="flex justify-between mt-8"><button class="btn btn-secondary" data-on-click="prevSlide()"><i
                            class="fas fa-arrow-left"></i> Previous</button><button class="btn"
                        data-on-click="nextSlide()">Next <i class="fas fa-arrow-right"></i></button></div>
            </div>
        </div>
    </div>

    <!-- Slide 19: Quality Measures -->
    <div class="slide" id="slide19">
        <div class="container">
            <div class="header">
                <h1>Quality Measures</h1>
                <p>Measuring Excellence</p>
            </div>
            <div class="content">
                <h2 class="section-title">Performance Indicators</h2>
                <div class="space-y-6">
                    <div class="bg-blue-50 p-6 rounded-lg">
                        <h3 class="font-bold text-xl mb-4 text-blue-800"><i class="fas fa-chart-line mr-2"></i> Key
                            Metrics</h3>
                        <div class="grid grid-cols-2 gap-4">
                            <div>
                                <h4 class="font-bold text-blue-700">Time to Analgesia</h4>
                                <p class="text-sm">Door to pain medication ≤30 minutes</p>
                            </div>
                            <div>
                                <h4 class="font-bold text-blue-700">CT Utilization</h4>
                                <p class="text-sm">Appropriate imaging per ACR guidelines</p>
                            </div>
                            <div>
                                <h4 class="font-bold text-blue-700">Admission Rate</h4>
                                <p class="text-sm">Balanced admission vs. return visits</p>
                            </div>
                            <div>
                                <h4 class="font-bold text-blue-700">Patient Satisfaction</h4>
                                <p class="text-sm">Pain control and communication scores</p>
                            </div>
                        </div>
                    </div>
                    <div class="bg-green-50 p-6 rounded-lg">
                        <h3 class="font-bold text-xl mb-4 text-green-800"><i class="fas fa-check-circle mr-2"></i> Best
                            Practices</h3>
                        <ul class="space-y-2 text-green-700">
                            <li><strong>Early analgesia:</strong> Don't delay pain relief for diagnosis</li>
                            <li><strong>Appropriate imaging:</strong> Follow evidence-based guidelines</li>
                            <li><strong>Shared decision-making:</strong> Involve patients in disposition plans</li>
                            <li><strong>Clear discharge instructions:</strong> Written and verbal communication</li>
                            <li><strong>Timely consultation:</strong> Don't delay specialist involvement</li>
                        </ul>
                    </div>
                </div>
                <div class="flex justify-between mt-8"><button class="btn btn-secondary" data-on-click="prevSlide()"><i
                            class="fas fa-arrow-left"></i> Previous</button><button class="btn"
                        data-on-click="nextSlide()">Next <i class="fas fa-arrow-right"></i></button></div>
            </div>
        </div>
    </div>

    <!-- Slide 20: Special Populations -->
    <div class="slide" id="slide20">
        <div class="container">
            <div class="header">
                <h1>Special Populations</h1>
                <p>Unique Considerations</p>
            </div>
            <div class="content">
                <h2 class="section-title">Pediatric, Geriatric, and Pregnant Patients</h2>
                <div class="grid grid-cols-1 md:grid-cols-3 gap-4 mb-6">
                    <div class="bg-yellow-50 p-4 rounded-lg">
                        <h3 class="font-bold text-xl mb-3 text-yellow-800"><i class="fas fa-child mr-2"></i> Pediatric
                            Patients</h3>
                        <ul class="text-sm text-yellow-700 space-y-2">
                            <li><strong>Communication:</strong> Use age-appropriate language; involve parents</li>
                            <li><strong>Pain assessment:</strong> Use validated scales (FLACC, FACES)</li>
                            <li><strong>Differential:</strong> Intussusception, volvulus, appendicitis, testicular
                                torsion</li>
                            <li><strong>Imaging:</strong> Minimize radiation; prefer ultrasound first</li>
                            <li><strong>Red flags:</strong> Bilious vomiting, lethargy, inconsolable crying</li>
                        </ul>
                    </div>
                    <div class="bg-blue-50 p-4 rounded-lg">
                        <h3 class="font-bold text-xl mb-3 text-blue-800"><i class="fas fa-user-clock mr-2"></i>
                            Geriatric Patients</h3>
                        <ul class="text-sm text-blue-700 space-y-2">
                            <li><strong>Atypical presentations:</strong> May lack classic signs (fever, leukocytosis)
                            </li>
                            <li><strong>High-risk conditions:</strong> Mesenteric ischemia, AAA, diverticulitis</li>
                            <li><strong>Medications:</strong> Review anticoagulants, NSAIDs, opioids</li>
                            <li><strong>Lower threshold:</strong> For imaging and surgical consultation</li>
                            <li><strong>Comorbidities:</strong> Consider impact on management decisions</li>
                        </ul>
                    </div>
                    <div class="bg-pink-50 p-4 rounded-lg">
                        <h3 class="font-bold text-xl mb-3 text-pink-800"><i class="fas fa-baby mr-2"></i> Pregnant
                            Patients</h3>
                        <ul class="text-sm text-pink-700 space-y-2">
                            <li><strong>Always test:</strong> Pregnancy test on all reproductive-age females</li>
                            <li><strong>Ectopic risk:</strong> Rule out ectopic pregnancy first</li>
                            <li><strong>Imaging:</strong> Ultrasound preferred; minimize CT use</li>
                            <li><strong>Positioning:</strong> Left lateral tilt after 20 weeks</li>
                            <li><strong>Consultation:</strong> OB/GYN early for any concerns</li>
                        </ul>
                    </div>
                </div>
                <div class="highlight-box bg-red-50 border-red-500">
                    <h3 class="font-bold text-lg text-red-800"><i class="fas fa-exclamation-triangle mr-2"></i> Critical
                        Reminder</h3>
                    <p class="text-red-700">Special populations often present atypically. Maintain a high index of
                        suspicion and lower threshold for imaging and consultation. When in doubt, consult specialists
                        early.</p>
                </div>
                <div class="flex justify-between mt-8"><button class="btn btn-secondary" data-on-click="prevSlide()"><i
                            class="fas fa-arrow-left"></i> Previous</button><button class="btn"
                        data-on-click="nextSlide()">Next <i class="fas fa-arrow-right"></i></button></div>
            </div>
        </div>
    </div>

    <!-- Slide 21: Advanced Considerations -->
    <div class="slide" id="slide21">
        <div class="container">
            <div class="header">
                <h1>Advanced Considerations</h1>
                <p>Complications & Atypical Presentations</p>
            </div>
            <div class="content">
                <h2 class="section-title">Complex Scenarios</h2>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
                    <div>
                        <h3 class="font-bold text-xl mb-3 text-purple-800"><i
                                class="fas fa-exclamation-circle mr-2"></i> Complications to Recognize</h3>
                        <div class="space-y-3">
                            <div class="bg-red-50 p-3 rounded-lg">
                                <h4 class="font-bold text-red-800 mb-1">Perforation</h4>
                                <p class="text-sm text-red-700">Free air, peritonitis, sepsis. Requires immediate
                                    surgical consultation.</p>
                            </div>
                            <div class="bg-orange-50 p-3 rounded-lg">
                                <h4 class="font-bold text-orange-800 mb-1">Obstruction</h4>
                                <p class="text-sm text-orange-700">Distension, vomiting, absent bowel sounds. May need
                                    decompression.</p>
                            </div>
                            <div class="bg-yellow-50 p-3 rounded-lg">
                                <h4 class="font-bold text-yellow-800 mb-1">Ischemia</h4>
                                <p class="text-sm text-yellow-700">Pain out of proportion, acidosis, elevated lactate.
                                    Time-sensitive.</p>
                            </div>
                            <div class="bg-pink-50 p-3 rounded-lg">
                                <h4 class="font-bold text-pink-800 mb-1">Torsion</h4>
                                <p class="text-sm text-pink-700">Sudden onset, severe pain. Testicular/ovarian torsion
                                    needs urgent intervention.</p>
                            </div>
                        </div>
                    </div>
                    <div>
                        <h3 class="font-bold text-xl mb-3 text-indigo-800"><i class="fas fa-question-circle mr-2"></i>
                            Atypical Presentations</h3>
                        <div class="space-y-3">
                            <div class="bg-blue-50 p-3 rounded-lg">
                                <h4 class="font-bold text-blue-800 mb-1">Immunocompromised</h4>
                                <p class="text-sm text-blue-700">Minimal signs despite serious pathology. Lower
                                    threshold for imaging.</p>
                            </div>
                            <div class="bg-green-50 p-3 rounded-lg">
                                <h4 class="font-bold text-green-800 mb-1">Post-operative</h4>
                                <p class="text-sm text-green-700">Consider anastomotic leak, obstruction, or infection.
                                    Review surgical history.</p>
                            </div>
                            <div class="bg-gray-50 p-3 rounded-lg">
                                <h4 class="font-bold text-gray-800 mb-1">Psychiatric Patients</h4>
                                <p class="text-sm text-gray-700">Don't dismiss complaints. Perform thorough evaluation
                                    despite psychiatric history.</p>
                            </div>
                            <div class="bg-teal-50 p-3 rounded-lg">
                                <h4 class="font-bold text-teal-800 mb-1">Substance Use</h4>
                                <p class="text-sm text-teal-700">May mask pain or have altered presentations. Maintain
                                    clinical suspicion.</p>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="info-box">
                    <h3 class="font-bold text-lg text-blue-800"><i class="fas fa-lightbulb mr-2"></i> Clinical Pearl
                    </h3>
                    <p class="text-blue-700">When a patient's presentation doesn't fit a classic pattern, consider: (1)
                        Is this a special population? (2) Are there complicating factors? (3) Could this be an atypical
                        presentation of a serious condition? When uncertain, err on the side of caution with imaging and
                        consultation.</p>
                </div>
                <div class="flex justify-between mt-8"><button class="btn btn-secondary" data-on-click="prevSlide()"><i
                            class="fas fa-arrow-left"></i> Previous</button><button class="btn"
                        data-on-click="nextSlide()">Next <i class="fas fa-arrow-right"></i></button></div>
            </div>
        </div>
    </div>

    <!-- Slide 22: Final Review -->
    <div class="slide" id="slide22">
        <div class="container">
            <div class="header">
                <h1>Final Review</h1>
                <p>Mastering Abdominal Pain</p>
            </div>
            <div class="content">
                <h2 class="section-title">Essential Takeaways</h2>
                <div class="grid grid-cols-3 gap-4 mb-6">
                    <div class="bg-red-50 p-4 rounded-lg text-center">
                        <i class="fas fa-heartbeat text-3xl text-red-600 mb-2"></i>
                        <h3 class="font-bold text-red-800">Stay Vigilant</h3>
                        <p class="text-sm text-red-700">High suspicion for surgical emergencies</p>
                    </div>
                    <div class="bg-blue-50 p-4 rounded-lg text-center">
                        <i class="fas fa-search text-3xl text-blue-600 mb-2"></i>
                        <h3 class="font-bold text-blue-800">Think Anatomically</h3>
                        <p class="text-sm text-blue-700">Location guides the differential</p>
                    </div>
                    <div class="bg-green-50 p-4 rounded-lg text-center">
                        <i class="fas fa-clock text-3xl text-green-600 mb-2"></i>
                        <h3 class="font-bold text-green-800">Act Quickly</h3>
                        <p class="text-sm text-green-700">Time-sensitive interventions save lives</p>
                    </div>
                </div>
                <div class="bg-gray-50 p-6 rounded-lg">
                    <h3 class="font-bold text-xl mb-4 text-gray-800"><i class="fas fa-graduation-cap mr-2"></i> Your
                        Abdominal Pain Mastery Checklist</h3>
                    <div class="grid grid-cols-2 gap-4 text-sm">
                        <ul class="space-y-1">
                            <li><i class="fas fa-check text-green-600 mr-2"></i>Systematic history and physical exam
                            </li>
                            <li><i class="fas fa-check text-green-600 mr-2"></i>Early pain control and stabilization
                            </li>
                            <li><i class="fas fa-check text-green-600 mr-2"></i>Appropriate diagnostic workup</li>
                            <li><i class="fas fa-check text-green-600 mr-2"></i>Recognition of red flags</li>
                        </ul>
                        <ul class="space-y-1">
                            <li><i class="fas fa-check text-green-600 mr-2"></i>Timely consultation when indicated</li>
                            <li><i class="fas fa-check text-green-600 mr-2"></i>Consideration of special populations
                            </li>
                            <li><i class="fas fa-check text-green-600 mr-2"></i>Clear discharge instructions</li>
                            <li><i class="fas fa-check text-green-600 mr-2"></i>Quality follow-up care</li>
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
                <h2 class="section-title">An elderly patient with atrial fibrillation presents with severe abdominal
                    pain, but their physical exam is relatively benign. What diagnosis must be considered?</h2>
                <div class="space-y-3 mt-6">
                    <div class="quiz-option" data-on-click="selectQuizAnswer(this, 0, 1)">
                        <span class="font-bold mr-3">A.</span>
                        <div>Diverticulitis</div>
                    </div>
                    <div class="quiz-option" data-on-click="selectQuizAnswer(this, 1, 1)">
                        <span class="font-bold mr-3">B.</span>
                        <div>Mesenteric Ischemia</div>
                    </div>
                    <div class="quiz-option" data-on-click="selectQuizAnswer(this, 2, 1)">
                        <span class="font-bold mr-3">C.</span>
                        <div>Appendicitis</div>
                    </div>
                    <div class="quiz-option" data-on-click="selectQuizAnswer(this, 3, 1)">
                        <span class="font-bold mr-3">D.</span>
                        <div>Gastritis</div>
                    </div>
                </div>
                <div id="quizExplanation1" class="quiz-explanation mt-6" style="display: none;">
                    <h4>Correct! Mesenteric Ischemia</h4>
                    <p>Correct. 'Pain out of proportion to the exam' is the classic presentation for acute mesenteric
                        ischemia. Atrial fibrillation is a major risk factor due to the potential for emboli to the
                        mesenteric arteries.</p>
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
                <h2 class="section-title">What is the most appropriate initial imaging modality for a 28-year-old female
                    with RLQ pain and a positive pregnancy test?</h2>
                <div class="space-y-3 mt-6">
                    <div class="quiz-option" data-on-click="selectQuizAnswer(this, 0, 2)">
                        <span class="font-bold mr-3">A.</span>
                        <div>CT Abdomen/Pelvis with contrast</div>
                    </div>
                    <div class="quiz-option" data-on-click="selectQuizAnswer(this, 1, 2)">
                        <span class="font-bold mr-3">B.</span>
                        <div>Abdominal X-ray</div>
                    </div>
                    <div class="quiz-option" data-on-click="selectQuizAnswer(this, 2, 2)">
                        <span class="font-bold mr-3">C.</span>
                        <div>Transvaginal Ultrasound</div>
                    </div>
                    <div class="quiz-option" data-on-click="selectQuizAnswer(this, 3, 2)">
                        <span class="font-bold mr-3">D.</span>
                        <div>MRI Abdomen</div>
                    </div>
                </div>
                <div id="quizExplanation2" class="quiz-explanation mt-6" style="display: none;">
                    <h4>Correct! Transvaginal Ultrasound</h4>
                    <p>Correct. In a pregnant patient with abdominal pain, the primary goal is to rule out a
                        life-threatening ectopic pregnancy. A transvaginal ultrasound is the test of choice as it can
                        visualize an intrauterine pregnancy and identify potential adnexal masses or free fluid, without
                        using ionizing radiation.</p>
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
                <h2 class="section-title">A patient presents with RUQ pain, fever, and jaundice. Which lab finding would
                    be most expected?</h2>
                <div class="space-y-3 mt-6">
                    <div class="quiz-option" data-on-click="selectQuizAnswer(this, 0, 3)">
                        <span class="font-bold mr-3">A.</span>
                        <div>Lipase > 3x ULN</div>
                    </div>
                    <div class="quiz-option" data-on-click="selectQuizAnswer(this, 1, 3)">
                        <span class="font-bold mr-3">B.</span>
                        <div>Elevated Alk Phos & Bilirubin</div>
                    </div>
                    <div class="quiz-option" data-on-click="selectQuizAnswer(this, 2, 3)">
                        <span class="font-bold mr-3">C.</span>
                        <div>Large blood on urinalysis</div>
                    </div>
                    <div class="quiz-option" data-on-click="selectQuizAnswer(this, 3, 3)">
                        <span class="font-bold mr-3">D.</span>
                        <div>Normal WBC count</div>
                    </div>
                </div>
                <div id="quizExplanation3" class="quiz-explanation mt-6" style="display: none;">
                    <h4>Correct! Elevated Alk Phos & Bilirubin</h4>
                    <p>Correct. This presentation (Charcot's triad) is classic for acute cholangitis, an infection of
                        the biliary tree. This causes a cholestatic pattern of liver injury, leading to a significant
                        elevation in alkaline phosphatase and total bilirubin.</p>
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
                <h2 class="section-title">Which of the following is the primary role of a plain abdominal X-ray in the
                    workup of abdominal pain?</h2>
                <div class="space-y-3 mt-6">
                    <div class="quiz-option" data-on-click="selectQuizAnswer(this, 0, 4)">
                        <span class="font-bold mr-3">A.</span>
                        <div>Diagnosing appendicitis</div>
                    </div>
                    <div class="quiz-option" data-on-click="selectQuizAnswer(this, 1, 4)">
                        <span class="font-bold mr-3">B.</span>
                        <div>Diagnosing cholecystitis</div>
                    </div>
                    <div class="quiz-option" data-on-click="selectQuizAnswer(this, 2, 4)">
                        <span class="font-bold mr-3">C.</span>
                        <div>Detecting free air or bowel obstruction</div>
                    </div>
                    <div class="quiz-option" data-on-click="selectQuizAnswer(this, 3, 4)">
                        <span class="font-bold mr-3">D.</span>
                        <div>Detecting kidney stones</div>
                    </div>
                </div>
                <div id="quizExplanation4" class="quiz-explanation mt-6" style="display: none;">
                    <h4>Correct! Detecting free air or bowel obstruction</h4>
                    <p>Correct. Plain films have very limited utility in the modern ED. Their main roles are to look for
                        signs of a perforated viscus (free intraperitoneal air) or significant bowel dilation concerning
                        for a high-grade obstruction.</p>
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
                <h2 class="section-title">In a stable patient with suspected renal colic, which analgesic is a good
                    opioid-sparing option?</h2>
                <div class="space-y-3 mt-6">
                    <div class="quiz-option" data-on-click="selectQuizAnswer(this, 0, 5)">
                        <span class="font-bold mr-3">A.</span>
                        <div>Meperidine</div>
                    </div>
                    <div class="quiz-option" data-on-click="selectQuizAnswer(this, 1, 5)">
                        <span class="font-bold mr-3">B.</span>
                        <div>Ketorolac</div>
                    </div>
                    <div class="quiz-option" data-on-click="selectQuizAnswer(this, 2, 5)">
                        <span class="font-bold mr-3">C.</span>
                        <div>Acetaminophen</div>
                    </div>
                    <div class="quiz-option" data-on-click="selectQuizAnswer(this, 3, 5)">
                        <span class="font-bold mr-3">D.</span>
                        <div>Ondansetron</div>
                    </div>
                </div>
                <div id="quizExplanation5" class="quiz-explanation mt-6" style="display: none;">
                    <h4>Correct! Ketorolac</h4>
                    <p>Correct. Ketorolac (Toradol) is an effective NSAID for renal colic, providing pain relief
                        comparable to opioids while reducing the need for narcotics. It's supported by multiple studies
                        as a first-line agent in appropriate patients without contraindications.</p>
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
    <!-- Slide 28: Completion -->
    <div class="slide" id="slide28">
        <div class="container">
            <div class="header">
                <h1>Course Completed!</h1>
                <p>Abdominal Pain Evaluation - References & Final Assessment</p>
            </div>
            <div class="content">
                <h2 class="section-title">Key Guidelines and Studies</h2>
                <div class="grid grid-cols-2 gap-6 mb-8">
                    <div class="bg-blue-50 p-4 rounded-lg">
                        <h4 class="font-bold text-blue-800">Rosen's Emergency Medicine (10th Ed.)</h4>
                        <ul class="space-y-1 text-sm">
                            <li>• Foundational evidence-based approach</li>
                            <li>• Red flag identification</li>
                            <li>• Differential diagnosis frameworks</li>
                        </ul>
                    </div>
                    <div class="bg-green-50 p-4 rounded-lg">
                        <h4 class="font-bold text-green-800">Current Guidance (2026 review)</h4>
                        <ul class="space-y-1 text-sm">
                            <li>• ACR Appropriateness Criteria for Acute Nonlocalized Abdominal Pain</li>
                            <li>• ACR imaging guidance for mesenteric ischemia and location-based abdominal pain</li>
                            <li>• ACOG ectopic pregnancy guidance and ultrasound-first pregnancy pathways</li>
                            <li>• Special population considerations (pregnancy, elderly, pediatrics)</li>
                        </ul>
                    </div>
                </div>

                <div class="text-center">
                    <div class="bg-green-50 p-8 rounded-lg mb-6">
                        <i class="fas fa-trophy text-6xl text-green-600 mb-4"></i>
                        <h2 class="text-2xl font-bold text-green-800 mb-2">Congratulations!</h2>
                        <p class="text-lg text-green-700">You have successfully completed the Evaluation of Acute
                            Abdominal Pain course.</p>
                    </div>
                    <button class="btn js-complete-btn" data-on-click="handleCourseCompletion()">Complete Course</button>
                </div>
                <div class="text-center mt-8 text-sm text-gray-500">
                    <p>This course is based on current evidence-based guidance, including ACR imaging criteria, mesenteric ischemia imaging guidance, and pregnancy-sensitive abdominal pain pathways.</p>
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
        let currentQuestion = 0;

        const questions = [
            {
                question: "An elderly patient with atrial fibrillation presents with severe abdominal pain, but their physical exam is relatively benign. What diagnosis must be considered?",
                options: ["Diverticulitis", "Mesenteric Ischemia", "Appendicitis", "Gastritis"],
                correct: 1,
                explanation: "Correct. 'Pain out of proportion to the exam' is the classic presentation for acute mesenteric ischemia. Atrial fibrillation is a major risk factor due to the potential for emboli to the mesenteric arteries."
            },
            {
                question: "What is the most appropriate initial imaging modality for a 28-year-old female with RLQ pain and a positive pregnancy test?",
                options: ["CT Abdomen/Pelvis with contrast", "Abdominal X-ray", "Transvaginal Ultrasound", "MRI Abdomen"],
                correct: 2,
                explanation: "Correct. In a pregnant patient with abdominal pain, the primary goal is to rule out a life-threatening ectopic pregnancy. A transvaginal ultrasound is the test of choice as it can visualize an intrauterine pregnancy and identify potential adnexal masses or free fluid, without using ionizing radiation."
            },
            {
                question: "A patient presents with RUQ pain, fever, and jaundice. Which lab finding would be most expected?",
                options: ["Lipase > 3x ULN", "Elevated Alk Phos & Bilirubin", "Large blood on urinalysis", "Normal WBC count"],
                correct: 1,
                explanation: "Correct. This presentation (Charcot's triad) is classic for acute cholangitis, an infection of the biliary tree. This causes a cholestatic pattern of liver injury, leading to a significant elevation in alkaline phosphatase and total bilirubin."
            },
            {
                question: "Which of the following is the primary role of a plain abdominal X-ray in the workup of abdominal pain?",
                options: ["Diagnosing appendicitis", "Diagnosing cholecystitis", "Detecting free air or bowel obstruction", "Detecting kidney stones"],
                correct: 2,
                explanation: "Correct. Plain films have very limited utility in the modern ED. Their main roles are to look for signs of a perforated viscus (free intraperitoneal air) or significant bowel dilation concerning for a high-grade obstruction."
            },
            {
                question: "In a stable patient with suspected renal colic, which analgesic is a good opioid-sparing option?",
                options: ["Meperidine", "Ketorolac", "Acetaminophen", "Ondansetron"],
                correct: 1,
                explanation: "Correct. Ketorolac (Toradol) is an effective NSAID for renal colic, providing pain relief comparable to opioids while reducing the need for narcotics. It's supported by multiple studies as a first-line agent in appropriate patients without contraindications."
            }
        ];

        function updateProgress() {
            const progressFill = document.querySelector('.progress-fill');
            const percentage = ((currentSlide - 1) / (totalSlides - 1)) * 100;
            progressFill.style.width = `${percentage}%`;
        }

        function syncCurrentSlideFromDom() {
            const activeSlide = document.querySelector('.slide.active');
            if (!activeSlide) {
                return;
            }
            const activeId = activeSlide.id || '';
            const match = activeId.match(/slide(\d+)/);
            if (match) {
                currentSlide = parseInt(match[1], 10);
            }
        }

        function showSlide(slideNumber) {
            if (window.EDU_SHELL_COURSE && typeof window.__EDU_SHELL_SHOW_SLIDE === 'function') {
                currentSlide = slideNumber;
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
            syncCurrentSlideFromDom();
            try {
                if (window.EDU_SHELL_COURSE && typeof window.__EDU_SHELL_NEXT_SLIDE === 'function') {
                    window.__EDU_SHELL_NEXT_SLIDE();
                    return;
                }
                if (currentSlide < totalSlides) {
                    showSlide(currentSlide + 1);
                }
            } catch (error) {
                console.error('Error in nextSlide:', error);
                alert('Navigation error. Please refresh the page.');
            }
        }
        function prevSlide() {
            syncCurrentSlideFromDom();
            if (window.EDU_SHELL_COURSE && typeof window.__EDU_SHELL_PREV_SLIDE === 'function') {
                window.__EDU_SHELL_PREV_SLIDE();
                return;
            }
            if (currentSlide > 1) showSlide(currentSlide - 1);
        }

        const abdominalRegionDetails = {
            ruq: {
                accent: 'ruq',
                eyebrow: 'Biliary-first territory',
                title: 'Right Upper Quadrant (RUQ)',
                summary: 'Start with gallbladder and liver disease, but keep cholangitis, diaphragmatic irritation, and atypical ACS in the frame.',
                tags: ['Ultrasound first', 'Check LFTs', 'Sepsis risk'],
                ddx: ['Acute cholecystitis or biliary colic', 'Ascending cholangitis', 'Hepatitis or hepatic congestion', 'Fitz-Hugh-Curtis syndrome'],
                doNotMiss: ['Cholangitis with evolving sepsis', 'Perforated duodenal ulcer', 'Inferior STEMI presenting as upper abdominal pain'],
                firstMove: ['RUQ ultrasound is the first-line imaging test.', 'Send CBC, CMP/LFTs, bilirubin, and lipase.', 'Add ECG and troponin when the story is atypical, exertional, or the patient looks unwell.'],
                pearl: 'RUQ pain plus fever and jaundice is an escalation pattern, not a wait-and-see pattern.'
            },
            luq: {
                accent: 'luq',
                eyebrow: 'Splenic and gastric overlap',
                title: 'Left Upper Quadrant (LUQ)',
                summary: 'Think spleen, stomach, and pancreas tail, while remembering that thoracic and cardiac disease can refer here.',
                tags: ['Consider CT', 'Think spleen', 'ECG if unclear'],
                ddx: ['Splenic infarct or splenic injury', 'Gastritis or peptic ulcer disease', 'Pancreatitis', 'Left lower lobe pneumonia or pleurisy'],
                doNotMiss: ['Splenic rupture after even minor trauma', 'Atypical ACS', 'Perforated peptic ulcer'],
                firstMove: ['Match imaging to the story: CT if trauma, rupture, or infarct is on the table.', 'Get an ECG if the patient is older, sweaty, or the pain is vague.', 'Check hemoglobin and lipase when bleeding or pancreatitis is possible.'],
                pearl: 'LUQ pain after trauma or anticoagulation deserves a low threshold for imaging and blood-loss assessment.'
            },
            rlq: {
                accent: 'rlq',
                eyebrow: 'Appendix plus gynecology',
                title: 'Right Lower Quadrant (RLQ)',
                summary: 'Appendicitis is the classic answer, but urgent gynecologic and urinary causes can look nearly identical early on.',
                tags: ['Pregnancy test', 'Appendicitis pathway', 'Pelvic US when needed'],
                ddx: ['Appendicitis', 'Ectopic pregnancy', 'Ovarian torsion', 'Pelvic inflammatory disease', 'Ureteric stone or incarcerated hernia'],
                doNotMiss: ['Ectopic pregnancy', 'Ovarian torsion', 'Perforated appendicitis'],
                firstMove: ['Pregnancy test on any patient with pregnancy potential.', 'CT is strong for appendicitis in many adults; pelvic ultrasound leads when gynecologic disease is higher on the list.', 'Reassess pain migration, fever, and peritoneal signs over time.'],
                pearl: 'A negative initial exam does not clear RLQ pain; repeat assessment can make the diagnosis declare itself.'
            },
            llq: {
                accent: 'llq',
                eyebrow: 'Colon plus pelvic overlap',
                title: 'Left Lower Quadrant (LLQ)',
                summary: 'Diverticulitis is common, but pelvic pathology, urinary disease, and obstruction still matter here.',
                tags: ['CT for diverticulitis', 'Pelvic overlap', 'Think obstruction'],
                ddx: ['Diverticulitis', 'Ovarian torsion or ectopic pregnancy', 'Pelvic inflammatory disease', 'Ureteric stone', 'Bowel obstruction'],
                doNotMiss: ['Complicated diverticulitis with abscess or perforation', 'Gynecologic emergency', 'Large bowel obstruction'],
                firstMove: ['CT is usually the best first test when diverticulitis or obstruction is suspected.', 'Use pelvic ultrasound when the story fits ovarian or uterine pathology.', 'Look for fever, immunosuppression, and inability to tolerate oral intake.'],
                pearl: 'LLQ pain is not automatically “simple diverticulitis,” especially in younger patients or anyone with peritoneal signs.'
            },
            epigastric: {
                accent: 'epigastric',
                eyebrow: 'Foregut, heart, and aorta',
                title: 'Epigastric Pain',
                summary: 'Pancreatic and foregut disease are common here, but epigastric pain is also a classic trap for ACS and aortic catastrophe.',
                tags: ['Lipase + ECG', 'Aortic trap', 'Pain-control + reassess'],
                ddx: ['Pancreatitis', 'Peptic ulcer disease or gastritis', 'Biliary pancreatobiliary disease', 'Inferior wall MI', 'Aortic syndrome or symptomatic aneurysm'],
                doNotMiss: ['Inferior STEMI', 'Perforated ulcer', 'Aortic catastrophe'],
                firstMove: ['Get an ECG early even if the complaint sounds “GI.”', 'Check lipase, CBC, CMP/LFTs, and consider lactate when the patient looks sick.', 'Escalate quickly if pain is severe, radiating to the back, or paired with shock.'],
                pearl: 'Epigastric pain plus diaphoresis, back pain, or hypotension is a danger signal until proved otherwise.'
            },
            diffuse: {
                accent: 'diffuse',
                eyebrow: 'When the whole abdomen is the clue',
                title: 'Diffuse / Generalized Pain',
                summary: 'This is the zone for obstruction, mesenteric ischemia, metabolic disease, and peritonitis until you can safely narrow it.',
                tags: ['Think surgical', 'Lactate helps but does not rule out', 'Repeat exams matter'],
                ddx: ['Bowel obstruction', 'Mesenteric ischemia', 'DKA or other metabolic crisis', 'Peritonitis', 'Severe gastroenteritis with dehydration'],
                doNotMiss: ['Mesenteric ischemia', 'Perforated viscus', 'Toxic metabolic emergency'],
                firstMove: ['Resuscitate and reassess early: IV access, analgesia, fluids, and vitals trend.', 'Use CT when a surgical abdomen is plausible; CTA when ischemia is on the table.', 'Do not let a normal early lactate falsely reassure you.'],
                pearl: 'Pain out of proportion to the exam should keep mesenteric ischemia alive even when early labs look bland.'
            }
        };

        function renderAbdominalDetailsPlaceholder() {
            return `<div class="abdomen-detail-placeholder">
                        <i class="fas fa-location-crosshairs"></i>
                        <div>
                            <h3>Select an abdominal region</h3>
                            <p>Use location to narrow the differential fast, then widen again with red flags, vitals, age, pregnancy status, and repeat exams.</p>
                        </div>
                    </div>`;
        }

        function setActiveAbdominalRegion(type) {
            document.querySelectorAll('.abdomen-region-card').forEach(card => {
                const isActive = type !== null && card.dataset.region === type;
                card.classList.toggle('is-active', isActive);
                card.setAttribute('aria-pressed', isActive ? 'true' : 'false');
            });
        }

        function showDetails(type) {
            const detailsContainer = document.getElementById('details');
            const region = abdominalRegionDetails[type];
            if (!detailsContainer || !region) {
                return;
            }

            const renderList = items => items.map(item => `<li>${item}</li>`).join('');
            const renderTags = tags => tags.map(tag => `<span class="abdomen-detail-tag">${tag}</span>`).join('');

            setActiveAbdominalRegion(type);
            detailsContainer.className = `abdomen-detail-panel abdomen-detail-panel--${region.accent} mt-6 transition-all duration-500`;
            detailsContainer.innerHTML = `
                <div class="abdomen-detail-header">
                    <span class="abdomen-detail-eyebrow">${region.eyebrow}</span>
                    <h3>${region.title}</h3>
                    <p>${region.summary}</p>
                    <div class="abdomen-detail-tags">${renderTags(region.tags)}</div>
                </div>
                <div class="abdomen-detail-columns">
                    <div class="abdomen-detail-section">
                        <h4>High-yield DDx</h4>
                        <ul>${renderList(region.ddx)}</ul>
                    </div>
                    <div class="abdomen-detail-section">
                        <h4>Do not miss</h4>
                        <ul>${renderList(region.doNotMiss)}</ul>
                    </div>
                    <div class="abdomen-detail-section">
                        <h4>Best first move</h4>
                        <ul>${renderList(region.firstMove)}</ul>
                    </div>
                </div>
                <div class="abdomen-detail-pearl"><strong>Clinical pearl:</strong> ${region.pearl}</div>
            `;
            detailsContainer.scrollIntoView({ behavior: 'smooth', block: 'nearest' });
        }

        function selectQuizAnswer(element, selectedIndex, questionNumber) {
            const options = element.parentNode.querySelectorAll('.quiz-option');
            const correctAnswers = [1, 2, 1, 2, 1]; // Correct answers for questions 1-5 (0-indexed: B, C, B, C, B)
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


        function startQuiz() {
            // Navigate to first quiz slide (slide 23)
            showSlide(23);
        }

        function resetPresentation() {
            const details = document.getElementById('details');
            if (details) {
                details.className = 'abdomen-detail-panel mt-6 transition-all duration-500';
                details.innerHTML = renderAbdominalDetailsPlaceholder();
            }
            setActiveAbdominalRegion(null);
            const authorBox = document.getElementById('author-box');
            if (authorBox) authorBox.style.display = 'flex';
            showSlide(1);
        }

        function showRedFlagDetails(type) {
            const detailsContainer = document.getElementById('redflag-details');
            let content = '';
            switch (type) {
                case 'aaa':
                    content = `<div class="p-4 bg-red-100 rounded-lg border-l-4 border-red-500"><h3 class="font-bold text-xl text-red-700 mb-2">Abdominal Aortic Aneurysm (AAA)</h3><p>Sudden pain, hypotension, pulsatile mass. Diagnose rapidly with bedside US; symptomatic or unstable AAA requires emergent vascular surgery evaluation.</p></div>`;
                    break;
                case 'ischemia':
                    content = `<div class="p-4 bg-red-100 rounded-lg border-l-4 border-red-500"><h3 class="font-bold text-xl text-red-700 mb-2">Mesenteric Ischemia</h3><p>"Pain out of proportion to exam," often with history of afib or vascular disease. A normal lactate does not exclude it; CTA is the diagnostic test of choice.</p></div>`;
                    break;
                case 'ectopic':
                    content = `<div class="p-4 bg-red-100 rounded-lg border-l-4 border-red-500"><h3 class="font-bold text-xl text-red-700 mb-2">Ectopic Pregnancy</h3><p>Any pregnant female with abdominal pain or bleeding. US to confirm; rupture is life-threatening.</p></div>`;
                    break;
                case 'perforation':
                    content = `<div class="p-4 bg-red-100 rounded-lg border-l-4 border-red-500"><h3 class="font-bold text-xl text-red-700 mb-2">Bowel Perforation</h3><p>Rigid abdomen, signs of peritonitis, free air on imaging. Needs emergent surgical intervention.</p></div>`;
                    break;
                case 'torsion':
                    content = `<div class="p-4 bg-red-100 rounded-lg border-l-4 border-red-500"><h3 class="font-bold text-xl text-red-700 mb-2">Testicular/Ovarian Torsion</h3><p>Sudden, severe, unilateral pain. Doppler US for diagnosis; time-sensitive to prevent tissue loss.</p></div>`;
                    break;
                case 'mi':
                    content = `<div class="p-4 bg-red-100 rounded-lg border-l-4 border-red-500"><h3 class="font-bold text-xl text-red-700 mb-2">Myocardial Infarction</h3><p>Epigastric pain can be the only symptom of an inferior MI. Always get an ECG.</p></div>`;
                    break;
            }
            detailsContainer.innerHTML = content;
            detailsContainer.scrollIntoView({ behavior: 'smooth', block: 'center' });
        }
    </script>

<!-- EDU_EVIDENCE_FOOTER: auto-updated clinical source trail -->
<section class="edu-evidence-footer" aria-label="Key evidence sources" style="max-width:56rem;margin:2rem auto;padding:1.25rem 1.5rem;border:1px solid #e5e7eb;border-radius:0.75rem;background:#f8fafc;">
  <h2 style="font-size:1.1rem;font-weight:700;color:#0f172a;margin:0 0 0.5rem 0;"><i class="fas fa-book-medical" aria-hidden="true"></i> Key Evidence Sources</h2>
  <p style="font-size:0.85rem;color:#475569;margin:0 0 0.75rem 0;">Primary guidelines and landmark sources for this module. Confirm local protocols and the newest society updates before practice change.</p>
  <ul style="margin:0;padding-left:1.1rem;font-size:0.9rem;color:#1e293b;">
    <li style="margin:0.35rem 0;"><a href="https://www.acep.org/patient-care/clinical-policies/" target="_blank" rel="noopener noreferrer" style="color:#1d4ed8;text-decoration:underline;">ACEP clinical policy resources for emergency evaluation of abdominal pain presentations</a></li>
    <li style="margin:0.35rem 0;"><a href="https://wses.org.uk/guidelines/" target="_blank" rel="noopener noreferrer" style="color:#1d4ed8;text-decoration:underline;">WSES guidelines for emergency abdominal surgical conditions (topic-specific updates)</a></li>
    <li style="margin:0.35rem 0;"><a href="https://www.acep.org/patient-care/clinical-policies/" target="_blank" rel="noopener noreferrer" style="color:#1d4ed8;text-decoration:underline;">Imaging stewardship: ultrasound first when appropriate; CT when red flags or undifferentiated severe pain</a></li>
    <li style="margin:0.35rem 0;"><a href="https://www.acr.org/Clinical-Resources/ACR-Appropriateness-Criteria" target="_blank" rel="noopener noreferrer" style="color:#1d4ed8;text-decoration:underline;">ACR appropriateness criteria for acute abdominal pain imaging (context)</a></li>
  </ul>
  <p style="font-size:0.75rem;color:#64748b;margin:0.75rem 0 0 0;">Evidence trail last reviewed: 2026-07 (portfolio quality pass). Educational content — not a substitute for clinical judgment.</p>
</section>

</body>

</html>
