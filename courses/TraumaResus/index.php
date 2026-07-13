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
$courseTitle = 'Trauma Resuscitation';
$courseSubtitle = 'Advanced Trauma Life Support & Critical Care';
$courseId = (int) ($course_id ?? 0);
$authorName = 'AAliMD';
$courseYear = '2026';
$totalSlides = 28;
$estimatedMinutes = 24;
$backToCoursesUrl = rtrim(getBasePath(), '/') . '/student/courses.php';
$backLinkLabel = 'Back to Courses';
$bookmarkConfig = buildLegacyCourseBookmarkConfig($courseId, 'TraumaResus');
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
            --course-id: <?php echo (int) ($course_id ?? 0); ?>;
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
            --course-id: <?php echo (int) ($course_id ?? 0); ?>;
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
            box-shadow: 0 4px 6px rgba(0,0,0,0.1);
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
            box-shadow: 0 4px 6px rgba(0,0,0,0.1);
            transition: all 0.3s ease;
            color: var(--gray-700);
        }

        .theme-toggle-btn:hover {
            transform: rotate(15deg) scale(1.1);
        }


        /* Base styles */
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
            background: var(--card-bg);
            border-radius: 16px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
            overflow: hidden;
            border: 1px solid var(--card-border);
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
            background: var(--card-bg);
            border-radius: 12px;
            padding: 1.5rem;
            text-align: center;
            transition: transform 0.3s ease, box-shadow 0.3s ease, border-color 0.3s ease;
            cursor: pointer;
            border: 1px solid var(--card-border);
        }

        .icon-card:hover {
            box-shadow: 0 12px 24px rgba(220, 38, 38, 0.15);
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
            background: var(--secondary);
            box-shadow: 0 4px 15px rgba(220, 38, 38, 0.3);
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
            background: #fef3c7;
            border-left: 5px solid var(--warning);
            padding: 1.5rem;
            margin: 1.5rem 0;
            border-radius: 8px;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.05);
        }

        .info-box {
            background: #dbeafe;
            border-left: 5px solid var(--secondary);
            padding: 1.5rem;
            margin: 1.5rem 0;
            border-radius: 8px;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.05);
        }

        .warning-box {
            background: #fee2e2;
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
            font-size: 1.2rem;
            color: #9ca3af;
            cursor: pointer;
            margin-left: 10px;
            padding: 0;
            line-height: 1;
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
            box-shadow: 0 4px 12px rgba(220, 38, 38, 0.4);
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
            box-shadow: 0 4px 12px rgba(220, 38, 38, 0.4);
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
            box-shadow: 0 4px 12px rgba(220, 38, 38, 0.4);
        }

        /* Responsive adjustments */
        @media (max-width: 768px) {
            .icon-container {
                grid-template-columns: repeat(auto-fit, minmax(150px, 1fr));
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
            background: linear-gradient(135deg, var(--success), var(--success-dark));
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
            box-shadow: 0 6px 20px rgba(34, 197, 94, 0.35), 0 3px 8px rgba(0, 0, 0, 0.15);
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
            background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.2), transparent);
            transition: left 0.5s;
        }

        .complete-btn:hover {
            background: linear-gradient(135deg, #059669, #047857);
            box-shadow: 0 12px 35px rgba(16, 185, 129, 0.6), 0 6px 15px rgba(0, 0, 0, 0.3);
        }

        .complete-btn:hover::before {
            left: 100%;
        }

        .complete-btn:disabled {
            background: linear-gradient(135deg, #6b7280, #4b5563);
            cursor: not-allowed;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.2);
            opacity: 0.7;
        }

        .complete-btn:active {
            transition: all 0.1s ease;
        }

        .nav-buttons {
            display: flex;
            justify-content: space-between;
            margin-top: 2rem;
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
                <h1><i class="fas fa-ambulance"></i> Trauma Resuscitation</h1>
                <p>Essential Emergency Medicine Course | 2026 Update</p>
            </div>
            <div class="content">
                <h2 class="section-title">Course Overview</h2>
                <p class="text-lg text-gray-600 mb-6">This comprehensive course covers the fundamental principles and
                    advanced techniques of trauma resuscitation in emergency medicine. Master the systematic approach to
                    managing critically injured patients.</p>
                <div class="icon-container">
                    <div class="icon-card">
                        <i class="fas fa-heartbeat text-red-500"></i>
                        <h3 class="font-bold text-xl mb-2">Primary Survey</h3>
                        <p>ABCDE approach to immediate life threats</p>
                    </div>
                    <div class="icon-card">
                        <i class="fas fa-tint text-blue-500"></i>
                        <h3 class="font-bold text-xl mb-2">Hemorrhage Control</h3>
                        <p>Rapid identification and management</p>
                    </div>
                    <div class="icon-card">
                        <i class="fas fa-syringe text-green-500"></i>
                        <h3 class="font-bold text-xl mb-2">Resuscitation</h3>
                        <p>Fluid management and blood products</p>
                    </div>
                </div>
                <div class="nav-buttons">
                    <div></div>
                    <button class="btn" data-on-click="nextSlide()">Begin Course <i class="fas fa-arrow-right"></i></button>
                </div>
            </div>
        </div>
    </div>

    <!-- Slide 2: Introduction to Trauma -->
    <div class="slide" id="slide2">
        <div class="container">
            <div class="header">
                <h1>Introduction to Trauma</h1>
                <p>Understanding the Scope</p>
            </div>
            <div class="content">
                <h2 class="section-title">Trauma: A Leading Cause of Death</h2>
                <p class="text-lg text-gray-700 mb-4">Trauma is the leading cause of death in individuals under 45 years
                    of age worldwide. Effective trauma resuscitation requires:</p>
                <ul class="space-y-3 text-gray-700 mb-6">
                    <li class="flex items-start"><i
                            class="fas fa-check-circle text-green-500 mr-3 mt-1"></i><span><strong>Rapid
                                Assessment:</strong> Identify life-threatening injuries within seconds</span></li>
                    <li class="flex items-start"><i
                            class="fas fa-check-circle text-green-500 mr-3 mt-1"></i><span><strong>Systematic
                                Approach:</strong> Follow established protocols (ATLS, PHTLS)</span></li>
                    <li class="flex items-start"><i
                            class="fas fa-check-circle text-green-500 mr-3 mt-1"></i><span><strong>Team
                                Coordination:</strong> Effective communication and role assignment</span></li>
                    <li class="flex items-start"><i
                            class="fas fa-check-circle text-green-500 mr-3 mt-1"></i><span><strong>Time
                                Sensitivity:</strong> The "golden hour" concept - first 60 minutes are critical</span>
                    </li>
                </ul>
                <div class="warning-box">
                    <h3 class="font-bold text-red-800 mb-2"><i class="fas fa-exclamation-triangle"></i> Golden Hour</h3>
                    <p class="text-red-700">The first hour after injury is critical. Rapid assessment and intervention
                        significantly improve outcomes.</p>
                </div>
                <div class="nav-buttons">
                    <button class="btn btn-secondary" data-on-click="prevSlide()"><i class="fas fa-arrow-left"></i>
                        Previous</button>
                    <button class="btn" data-on-click="nextSlide()">Next <i class="fas fa-arrow-right"></i></button>
                </div>
            </div>
        </div>
    </div>

    <!-- Slide 3: Primary Survey - Airway -->
    <div class="slide" id="slide3">
        <div class="container">
            <div class="header">
                <h1>Primary Survey: Airway</h1>
                <p>ABCDE Approach - A is for Airway</p>
            </div>
            <div class="content">
                <h2 class="section-title">Airway Assessment and Management</h2>
                <p class="text-lg text-gray-700 mb-4">The airway is the first priority. Without a patent airway, all
                    other interventions are futile.</p>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-6">
                    <div class="bg-red-50 p-4 rounded-lg">
                        <h3 class="font-bold text-red-800 mb-2"><i class="fas fa-exclamation-circle"></i> Signs of
                            Airway Compromise</h3>
                        <ul class="text-sm text-red-700 space-y-1">
                            <li>• Stridor or hoarseness</li>
                            <li>• Facial or neck trauma</li>
                            <li>• Altered mental status</li>
                            <li>• Inability to speak</li>
                            <li>• Blood or vomitus in airway</li>
                        </ul>
                    </div>
                    <div class="bg-blue-50 p-4 rounded-lg">
                        <h3 class="font-bold text-blue-800 mb-2"><i class="fas fa-tools"></i> Airway Interventions</h3>
                        <ul class="text-sm text-blue-700 space-y-1">
                            <li>• Jaw thrust or chin lift</li>
                            <li>• Oropharyngeal airway (OPA)</li>
                            <li>• Nasopharyngeal airway (NPA)</li>
                            <li>• Endotracheal intubation</li>
                            <li>• Surgical airway if needed</li>
                        </ul>
                    </div>
                </div>
                <div class="info-box">
                    <p class="text-blue-800"><strong>Key Point:</strong> Always assume cervical spine injury in trauma
                        patients. Maintain inline stabilization during airway maneuvers.</p>
                </div>
                <div class="nav-buttons">
                    <button class="btn btn-secondary" data-on-click="prevSlide()"><i class="fas fa-arrow-left"></i>
                        Previous</button>
                    <button class="btn" data-on-click="nextSlide()">Next <i class="fas fa-arrow-right"></i></button>
                </div>
            </div>
        </div>
    </div>

    <!-- Slide 4: Primary Survey - Breathing -->
    <div class="slide" id="slide4">
        <div class="container">
            <div class="header">
                <h1>Primary Survey: Breathing</h1>
                <p>ABCDE Approach - B is for Breathing</p>
            </div>
            <div class="content">
                <h2 class="section-title">Breathing Assessment</h2>
                <p class="text-lg text-gray-700 mb-4">Assess breathing immediately after securing the airway. Look,
                    listen, and feel for adequate ventilation.</p>
                <div class="space-y-4 mb-6">
                    <div class="bg-gray-50 p-4 rounded-lg">
                        <h3 class="font-bold text-gray-800 mb-2">Assessment Components</h3>
                        <ul class="text-gray-700 space-y-2">
                            <li><strong>Look:</strong> Chest rise, symmetry, use of accessory muscles, tracheal
                                deviation</li>
                            <li><strong>Listen:</strong> Breath sounds bilaterally, stridor, wheezing</li>
                            <li><strong>Feel:</strong> Chest wall integrity, subcutaneous emphysema, crepitus</li>
                        </ul>
                    </div>
                    <div class="warning-box">
                        <h3 class="font-bold text-red-800 mb-2">Life-Threatening Conditions</h3>
                        <ul class="text-red-700 space-y-1">
                            <li>• Tension pneumothorax</li>
                            <li>• Massive hemothorax</li>
                            <li>• Flail chest</li>
                            <li>• Open pneumothorax</li>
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

    <!-- Slide 5: Tension Pneumothorax -->
    <div class="slide" id="slide5">
        <div class="container">
            <div class="header">
                <h1>Tension Pneumothorax</h1>
                <p>Immediate Life Threat</p>
            </div>
            <div class="content">
                <h2 class="section-title">Recognition and Management</h2>
                <p class="text-lg text-gray-700 mb-4">Tension pneumothorax is a clinical diagnosis requiring immediate
                    intervention. Do not wait for imaging.</p>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-6">
                    <div class="bg-red-50 p-4 rounded-lg">
                        <h3 class="font-bold text-red-800 mb-2">Clinical Signs</h3>
                        <ul class="text-red-700 space-y-1 text-sm">
                            <li>• Severe respiratory distress</li>
                            <li>• Hypotension</li>
                            <li>• Tracheal deviation (away from affected side)</li>
                            <li>• Decreased breath sounds</li>
                            <li>• Distended neck veins</li>
                            <li>• Hyperresonance to percussion</li>
                        </ul>
                    </div>
                    <div class="bg-green-50 p-4 rounded-lg">
                        <h3 class="font-bold text-green-800 mb-2">Treatment</h3>
                        <ol class="text-green-700 space-y-1 text-sm">
                            <li>1. <strong>Needle Decompression:</strong> 14-16G needle, often at the 4th-5th
                                intercostal space in the anterior or mid-axillary line; some systems still use the 2nd
                                intercostal space midclavicular site</li>
                            <li>2. <strong>Chest Tube:</strong> 4th-5th intercostal space, anterior axillary line</li>
                            <li>3. <strong>Monitor:</strong> Continuous reassessment</li>
                        </ol>
                    </div>
                </div>
                <div class="highlight-box">
                    <p class="text-yellow-800"><strong>Remember:</strong> Tension pneumothorax is a clinical diagnosis.
                        If suspected, treat immediately with needle decompression.</p>
                </div>
                <div class="nav-buttons">
                    <button class="btn btn-secondary" data-on-click="prevSlide()"><i class="fas fa-arrow-left"></i>
                        Previous</button>
                    <button class="btn" data-on-click="nextSlide()">Next <i class="fas fa-arrow-right"></i></button>
                </div>
            </div>
        </div>
    </div>

    <!-- Slide 6: Primary Survey - Circulation -->
    <div class="slide" id="slide6">
        <div class="container">
            <div class="header">
                <h1>Primary Survey: Circulation</h1>
                <p>ABCDE Approach - C is for Circulation</p>
            </div>
            <div class="content">
                <h2 class="section-title">Hemorrhage Control</h2>
                <p class="text-lg text-gray-700 mb-4">Hemorrhage is the leading cause of preventable death in trauma.
                    Control bleeding immediately.</p>
                <div class="space-y-4 mb-6">
                    <div class="bg-red-50 p-4 rounded-lg">
                        <h3 class="font-bold text-red-800 mb-2">External Hemorrhage Control</h3>
                        <ul class="text-red-700 space-y-1">
                            <li>• Direct pressure (first line)</li>
                            <li>• Tourniquet for extremity bleeding</li>
                            <li>• Hemostatic dressings</li>
                            <li>• Wound packing</li>
                        </ul>
                    </div>
                    <div class="bg-blue-50 p-4 rounded-lg">
                        <h3 class="font-bold text-blue-800 mb-2">Signs of Shock</h3>
                        <ul class="text-blue-700 space-y-1">
                            <li>• Tachycardia (early sign)</li>
                            <li>• Hypotension (late sign)</li>
                            <li>• Altered mental status</li>
                            <li>• Pale, cool, clammy skin</li>
                            <li>• Weak or absent pulses</li>
                        </ul>
                    </div>
                </div>
                <div class="warning-box">
                    <p class="text-red-800"><strong>Critical:</strong> In trauma, assume hypotension is due to
                        hemorrhage until proven otherwise. Do not delay hemorrhage control.</p>
                </div>
                <div class="nav-buttons">
                    <button class="btn btn-secondary" data-on-click="prevSlide()"><i class="fas fa-arrow-left"></i>
                        Previous</button>
                    <button class="btn" data-on-click="nextSlide()">Next <i class="fas fa-arrow-right"></i></button>
                </div>
            </div>
        </div>
    </div>

    <!-- Slide 7: Hemorrhagic Shock -->
    <div class="slide" id="slide7">
        <div class="container">
            <div class="header">
                <h1>Hemorrhagic Shock</h1>
                <p>Classification and Management</p>
            </div>
            <div class="content">
                <h2 class="section-title">Shock Classification (ATLS)</h2>
                <div class="overflow-x-auto mb-6">
                    <table class="min-w-full border-collapse border border-gray-300">
                        <thead>
                            <tr class="bg-red-100">
                                <th class="border border-gray-300 px-4 py-2 text-left">Class</th>
                                <th class="border border-gray-300 px-4 py-2 text-left">Blood Loss</th>
                                <th class="border border-gray-300 px-4 py-2 text-left">HR</th>
                                <th class="border border-gray-300 px-4 py-2 text-left">BP</th>
                                <th class="border border-gray-300 px-4 py-2 text-left">Mental Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td class="border border-gray-300 px-4 py-2">I</td>
                                <td class="border border-gray-300 px-4 py-2">&lt;15%</td>
                                <td class="border border-gray-300 px-4 py-2">Normal</td>
                                <td class="border border-gray-300 px-4 py-2">Normal</td>
                                <td class="border border-gray-300 px-4 py-2">Normal</td>
                            </tr>
                            <tr class="bg-gray-50">
                                <td class="border border-gray-300 px-4 py-2">II</td>
                                <td class="border border-gray-300 px-4 py-2">15-30%</td>
                                <td class="border border-gray-300 px-4 py-2">100-120</td>
                                <td class="border border-gray-300 px-4 py-2">Normal</td>
                                <td class="border border-gray-300 px-4 py-2">Anxious</td>
                            </tr>
                            <tr>
                                <td class="border border-gray-300 px-4 py-2">III</td>
                                <td class="border border-gray-300 px-4 py-2">30-40%</td>
                                <td class="border border-gray-300 px-4 py-2">120-140</td>
                                <td class="border border-gray-300 px-4 py-2">Decreased</td>
                                <td class="border border-gray-300 px-4 py-2">Confused</td>
                            </tr>
                            <tr class="bg-red-50">
                                <td class="border border-gray-300 px-4 py-2">IV</td>
                                <td class="border border-gray-300 px-4 py-2">&gt;40%</td>
                                <td class="border border-gray-300 px-4 py-2">&gt;140</td>
                                <td class="border border-gray-300 px-4 py-2">Markedly decreased</td>
                                <td class="border border-gray-300 px-4 py-2">Lethargic</td>
                            </tr>
                        </tbody>
                    </table>
                </div>
                <div class="info-box">
                    <p class="text-blue-800"><strong>Management:</strong> Class III and IV hemorrhagic shock require
                        early blood product resuscitation. Use uncrossmatched group O or type-specific blood according to
                        local trauma and blood-bank protocol.</p>
                </div>
                <div class="nav-buttons">
                    <button class="btn btn-secondary" data-on-click="prevSlide()"><i class="fas fa-arrow-left"></i>
                        Previous</button>
                    <button class="btn" data-on-click="nextSlide()">Next <i class="fas fa-arrow-right"></i></button>
                </div>
            </div>
        </div>
    </div>

    <!-- Slide 8: Fluid Resuscitation -->
    <div class="slide" id="slide8">
        <div class="container">
            <div class="header">
                <h1>Fluid Resuscitation</h1>
                <p>Balanced Approach</p>
            </div>
            <div class="content">
                <h2 class="section-title">Resuscitation Strategy</h2>
                <p class="text-lg text-gray-700 mb-4">Modern trauma resuscitation emphasizes permissive hypotension and
                    early blood products.</p>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-6">
                    <div class="bg-blue-50 p-4 rounded-lg">
                        <h3 class="font-bold text-blue-800 mb-2">Permissive Hypotension</h3>
                        <p class="text-blue-700 text-sm mb-2">Target systolic BP 80-90 mmHg until hemorrhage control
                            is achieved in hemorrhagic shock without traumatic brain injury.</p>
                        <p class="text-blue-700 text-sm"><strong>Rationale:</strong> Prevents dislodging clots and
                            diluting clotting factors.</p>
                    </div>
                    <div class="bg-green-50 p-4 rounded-lg">
                        <h3 class="font-bold text-green-800 mb-2">Blood Products</h3>
                        <ul class="text-green-700 text-sm space-y-1">
                            <li>• Packed red blood cells (PRBC)</li>
                            <li>• Fresh frozen plasma (FFP)</li>
                            <li>• Platelets</li>
                            <li>• Activate balanced massive transfusion early, commonly using a 1:1:1 strategy</li>
                        </ul>
                    </div>
                </div>
                <div class="highlight-box">
                    <h3 class="font-bold text-yellow-800 mb-2">Massive Transfusion Protocol</h3>
                    <p class="text-yellow-700 text-sm">Activate when major ongoing hemorrhage is present or the patient is
                        likely to need large-volume blood replacement, not only after a fixed number of units has already
                        been given.</p>
                </div>
                <div class="nav-buttons">
                    <button class="btn btn-secondary" data-on-click="prevSlide()"><i class="fas fa-arrow-left"></i>
                        Previous</button>
                    <button class="btn" data-on-click="nextSlide()">Next <i class="fas fa-arrow-right"></i></button>
                </div>
            </div>
        </div>
    </div>

    <!-- Slide 9: Primary Survey - Disability -->
    <div class="slide" id="slide9">
        <div class="container">
            <div class="header">
                <h1>Primary Survey: Disability</h1>
                <p>ABCDE Approach - D is for Disability</p>
            </div>
            <div class="content">
                <h2 class="section-title">Neurological Assessment</h2>
                <p class="text-lg text-gray-700 mb-4">Rapid neurological assessment using GCS (Glasgow Coma Scale) and
                    pupillary response.</p>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-6">
                    <div class="bg-purple-50 p-4 rounded-lg">
                        <h3 class="font-bold text-purple-800 mb-2">Glasgow Coma Scale</h3>
                        <ul class="text-purple-700 text-sm space-y-1">
                            <li><strong>Eye Opening:</strong> 4 (spontaneous) to 1 (none)</li>
                            <li><strong>Verbal:</strong> 5 (oriented) to 1 (none)</li>
                            <li><strong>Motor:</strong> 6 (obeys) to 1 (none)</li>
                            <li><strong>Total:</strong> 15 (normal) to 3 (deep coma)</li>
                        </ul>
                    </div>
                    <div class="bg-red-50 p-4 rounded-lg">
                        <h3 class="font-bold text-red-800 mb-2">Pupillary Assessment</h3>
                        <ul class="text-red-700 text-sm space-y-1">
                            <li>• Size (mm)</li>
                            <li>• Shape</li>
                            <li>• Reactivity to light</li>
                            <li>• Asymmetry</li>
                        </ul>
                        <p class="text-red-700 text-sm mt-2"><strong>Warning:</strong> Fixed, dilated pupils indicate
                            severe brain injury or herniation.</p>
                    </div>
                </div>
                <div class="warning-box">
                    <p class="text-red-800"><strong>Critical:</strong> GCS &lt;8 requires immediate intubation for
                        airway protection.</p>
                </div>
                <div class="nav-buttons">
                    <button class="btn btn-secondary" data-on-click="prevSlide()"><i class="fas fa-arrow-left"></i>
                        Previous</button>
                    <button class="btn" data-on-click="nextSlide()">Next <i class="fas fa-arrow-right"></i></button>
                </div>
            </div>
        </div>
    </div>

    <!-- Slide 10: Primary Survey - Exposure -->
    <div class="slide" id="slide10">
        <div class="container">
            <div class="header">
                <h1>Primary Survey: Exposure</h1>
                <p>ABCDE Approach - E is for Exposure</p>
            </div>
            <div class="content">
                <h2 class="section-title">Complete Examination</h2>
                <p class="text-lg text-gray-700 mb-4">Fully expose the patient to identify all injuries. Maintain
                    dignity and prevent hypothermia.</p>
                <div class="space-y-4 mb-6">
                    <div class="bg-blue-50 p-4 rounded-lg">
                        <h3 class="font-bold text-blue-800 mb-2">Exposure Protocol</h3>
                        <ul class="text-blue-700 space-y-1">
                            <li>• Remove all clothing</li>
                            <li>• Log roll to examine posterior</li>
                            <li>• Check for hidden injuries</li>
                            <li>• Look for entrance/exit wounds</li>
                            <li>• Assess for fractures and deformities</li>
                        </ul>
                    </div>
                    <div class="bg-yellow-50 p-4 rounded-lg">
                        <h3 class="font-bold text-yellow-800 mb-2"><i class="fas fa-snowflake"></i> Hypothermia
                            Prevention</h3>
                        <ul class="text-yellow-700 space-y-1">
                            <li>• Warm the room</li>
                            <li>• Use warm blankets</li>
                            <li>• Warm IV fluids</li>
                            <li>• Cover exposed areas when not examining</li>
                        </ul>
                        <p class="text-yellow-700 text-sm mt-2"><strong>Note:</strong> Hypothermia worsens coagulopathy
                            and increases mortality.</p>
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

    <!-- Slide 11: Secondary Survey -->
    <div class="slide" id="slide11">
        <div class="container">
            <div class="header">
                <h1>Secondary Survey</h1>
                <p>Comprehensive Assessment</p>
            </div>
            <div class="content">
                <h2 class="section-title">Head-to-Toe Examination</h2>
                <p class="text-lg text-gray-700 mb-4">After completing the primary survey and addressing life threats,
                    perform a systematic secondary survey.</p>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-6">
                    <div class="space-y-3">
                        <div class="bg-gray-50 p-3 rounded-lg">
                            <h4 class="font-bold text-gray-800">Head & Neck</h4>
                            <p class="text-sm text-gray-700">Inspect for lacerations, hematomas, facial fractures,
                                cervical spine tenderness</p>
                        </div>
                        <div class="bg-gray-50 p-3 rounded-lg">
                            <h4 class="font-bold text-gray-800">Chest</h4>
                            <p class="text-sm text-gray-700">Auscultate heart and lungs, palpate for rib fractures,
                                assess for flail chest</p>
                        </div>
                        <div class="bg-gray-50 p-3 rounded-lg">
                            <h4 class="font-bold text-gray-800">Abdomen</h4>
                            <p class="text-sm text-gray-700">Inspect, auscultate, palpate, percuss. Look for distension,
                                tenderness, guarding</p>
                        </div>
                    </div>
                    <div class="space-y-3">
                        <div class="bg-gray-50 p-3 rounded-lg">
                            <h4 class="font-bold text-gray-800">Pelvis</h4>
                            <p class="text-sm text-gray-700">Assess stability, check for blood at urethral meatus,
                                perineal ecchymosis</p>
                        </div>
                        <div class="bg-gray-50 p-3 rounded-lg">
                            <h4 class="font-bold text-gray-800">Extremities</h4>
                            <p class="text-sm text-gray-700">Check pulses, assess for deformities, open fractures,
                                compartment syndrome</p>
                        </div>
                        <div class="bg-gray-50 p-3 rounded-lg">
                            <h4 class="font-bold text-gray-800">Back</h4>
                            <p class="text-sm text-gray-700">Log roll to examine posterior thorax, spine, and perineum
                            </p>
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

    <!-- Slide 12: Head Trauma -->
    <div class="slide" id="slide12">
        <div class="container">
            <div class="header">
                <h1>Head Trauma</h1>
                <p>Traumatic Brain Injury</p>
            </div>
            <div class="content">
                <h2 class="section-title">Assessment and Management</h2>
                <p class="text-lg text-gray-700 mb-4">Head trauma requires careful assessment and monitoring for
                    deterioration.</p>
                <div class="space-y-4 mb-6">
                    <div class="bg-red-50 p-4 rounded-lg">
                        <h3 class="font-bold text-red-800 mb-2">Indicators for CT Head</h3>
                        <ul class="text-red-700 space-y-1 text-sm">
                            <li>• GCS &lt;15 at any time</li>
                            <li>• Focal neurological deficit</li>
                            <li>• Suspected skull fracture</li>
                            <li>• Post-traumatic seizure</li>
                            <li>• Vomiting (especially in children)</li>
                            <li>• Age &gt;65 with any head injury</li>
                        </ul>
                    </div>
                    <div class="bg-blue-50 p-4 rounded-lg">
                        <h3 class="font-bold text-blue-800 mb-2">Management Principles</h3>
                        <ul class="text-blue-700 space-y-1 text-sm">
                            <li>• Maintain adequate oxygenation (SpO2 &ge;94%)</li>
                            <li>• Avoid hypotension; in significant TBI aim for SBP &ge;110 mmHg</li>
                            <li>• Prevent hypercapnia</li>
                            <li>• Control seizures</li>
                            <li>• Consider ICP monitoring in severe cases</li>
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

    <!-- Slide 13: Chest Trauma -->
    <div class="slide" id="slide13">
        <div class="container">
            <div class="header">
                <h1>Chest Trauma</h1>
                <p>Thoracic Injuries</p>
            </div>
            <div class="content">
                <h2 class="section-title">Common Thoracic Injuries</h2>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-6">
                    <div class="bg-red-50 p-4 rounded-lg">
                        <h3 class="font-bold text-red-800 mb-2">Immediate Life Threats</h3>
                        <ul class="text-red-700 text-sm space-y-1">
                            <li>• Tension pneumothorax</li>
                            <li>• Massive hemothorax</li>
                            <li>• Open pneumothorax</li>
                            <li>• Flail chest</li>
                            <li>• Cardiac tamponade</li>
                        </ul>
                    </div>
                    <div class="bg-blue-50 p-4 rounded-lg">
                        <h3 class="font-bold text-blue-800 mb-2">Potentially Life-Threatening</h3>
                        <ul class="text-blue-700 text-sm space-y-1">
                            <li>• Simple pneumothorax</li>
                            <li>• Hemothorax</li>
                            <li>• Pulmonary contusion</li>
                            <li>• Rib fractures</li>
                            <li>• Aortic injury</li>
                        </ul>
                    </div>
                </div>
                <div class="info-box">
                    <p class="text-blue-800"><strong>Key Point:</strong> Many thoracic injuries can be temporized with
                        decompression or tube thoracostomy, but do not delay operative or endovascular control when
                        ongoing hemorrhage, major airway injury, or cardiac injury is suspected.</p>
                </div>
                <div class="nav-buttons">
                    <button class="btn btn-secondary" data-on-click="prevSlide()"><i class="fas fa-arrow-left"></i>
                        Previous</button>
                    <button class="btn" data-on-click="nextSlide()">Next <i class="fas fa-arrow-right"></i></button>
                </div>
            </div>
        </div>
    </div>

    <!-- Slide 14: Abdominal Trauma -->
    <div class="slide" id="slide14">
        <div class="container">
            <div class="header">
                <h1>Abdominal Trauma</h1>
                <p>Blunt and Penetrating</p>
            </div>
            <div class="content">
                <h2 class="section-title">Assessment Challenges</h2>
                <p class="text-lg text-gray-700 mb-4">Abdominal examination in trauma can be unreliable. Use adjuncts
                    liberally.</p>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-6">
                    <div class="bg-yellow-50 p-4 rounded-lg">
                        <h3 class="font-bold text-yellow-800 mb-2">Blunt Trauma</h3>
                        <ul class="text-yellow-700 text-sm space-y-1">
                            <li>• FAST exam (Focused Assessment with Sonography)</li>
                            <li>• CT abdomen/pelvis if stable</li>
                            <li>• Serial examinations</li>
                            <li>• Watch for delayed presentations</li>
                        </ul>
                    </div>
                    <div class="bg-red-50 p-4 rounded-lg">
                        <h3 class="font-bold text-red-800 mb-2">Penetrating Trauma</h3>
                        <ul class="text-red-700 text-sm space-y-1">
                            <li>• Stab wounds: Local exploration vs. CT</li>
                            <li>• Gunshot wounds: Usually require exploration</li>
                            <li>• Consider laparoscopy in selected cases</li>
                            <li>• Low threshold for surgical consultation</li>
                        </ul>
                    </div>
                </div>
                <div class="warning-box">
                    <p class="text-red-800"><strong>Remember:</strong> In unstable patients with suspected abdominal
                        hemorrhage, proceed directly to OR. Do not delay for imaging.</p>
                </div>
                <div class="nav-buttons">
                    <button class="btn btn-secondary" data-on-click="prevSlide()"><i class="fas fa-arrow-left"></i>
                        Previous</button>
                    <button class="btn" data-on-click="nextSlide()">Next <i class="fas fa-arrow-right"></i></button>
                </div>
            </div>
        </div>
    </div>

    <!-- Slide 15: Pelvic Trauma -->
    <div class="slide" id="slide15">
        <div class="container">
            <div class="header">
                <h1>Pelvic Trauma</h1>
                <p>Fracture Management</p>
            </div>
            <div class="content">
                <h2 class="section-title">Pelvic Fracture Assessment</h2>
                <p class="text-lg text-gray-700 mb-4">Pelvic fractures can cause massive hemorrhage. Early recognition
                    and stabilization are critical.</p>
                <div class="space-y-4 mb-6">
                    <div class="bg-red-50 p-4 rounded-lg">
                        <h3 class="font-bold text-red-800 mb-2">Signs of Pelvic Fracture</h3>
                        <ul class="text-red-700 space-y-1">
                            <li>• Pelvic instability on compression</li>
                            <li>• Leg length discrepancy</li>
                            <li>• Perineal ecchymosis</li>
                            <li>• Blood at urethral meatus</li>
                            <li>• High-riding prostate (on rectal exam)</li>
                        </ul>
                    </div>
                    <div class="bg-blue-50 p-4 rounded-lg">
                        <h3 class="font-bold text-blue-800 mb-2">Initial Management</h3>
                        <ul class="text-blue-700 space-y-1">
                            <li>• Pelvic binder or sheet wrap</li>
                            <li>• Avoid repeated examinations</li>
                            <li>• Early orthopedic consultation</li>
                            <li>• Consider angiography for embolization</li>
                            <li>• Massive transfusion protocol if unstable</li>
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

    <!-- Slide 16: Spinal Cord Injury -->
    <div class="slide" id="slide16">
        <div class="container">
            <div class="header">
                <h1>Spinal Cord Injury</h1>
                <p>Cervical Spine Protection</p>
            </div>
            <div class="content">
                <h2 class="section-title">Spine Immobilization</h2>
                <p class="text-lg text-gray-700 mb-4">Assume cervical spine injury in all trauma patients until cleared
                    clinically or radiographically.</p>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-6">
                    <div class="bg-blue-50 p-4 rounded-lg">
                        <h3 class="font-bold text-blue-800 mb-2">Immobilization</h3>
                        <ul class="text-blue-700 text-sm space-y-1">
                            <li>• Rigid cervical collar</li>
                            <li>• Backboard (short-term)</li>
                            <li>• Head blocks and straps</li>
                            <li>• Log roll technique</li>
                        </ul>
                    </div>
                    <div class="bg-green-50 p-4 rounded-lg">
                        <h3 class="font-bold text-green-800 mb-2">Clinical Clearance (NEXUS Criteria)</h3>
                        <ul class="text-green-700 text-sm space-y-1">
                            <li>• No midline cervical tenderness</li>
                            <li>• Normal alertness</li>
                            <li>• No intoxication</li>
                            <li>• No focal neurological deficit</li>
                            <li>• No distracting injury</li>
                        </ul>
                    </div>
                </div>
                <div class="info-box">
                    <p class="text-blue-800"><strong>Note:</strong> If all NEXUS criteria met, cervical spine imaging
                        may not be needed. However, maintain immobilization until fully assessed.</p>
                </div>
                <div class="nav-buttons">
                    <button class="btn btn-secondary" data-on-click="prevSlide()"><i class="fas fa-arrow-left"></i>
                        Previous</button>
                    <button class="btn" data-on-click="nextSlide()">Next <i class="fas fa-arrow-right"></i></button>
                </div>
            </div>
        </div>
    </div>

    <!-- Slide 17: Pediatric Trauma -->
    <div class="slide" id="slide17">
        <div class="container">
            <div class="header">
                <h1>Pediatric Trauma</h1>
                <p>Special Considerations</p>
            </div>
            <div class="content">
                <h2 class="section-title">Unique Aspects</h2>
                <p class="text-lg text-gray-700 mb-4">Children have unique anatomical and physiological characteristics
                    that affect trauma management.</p>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-6">
                    <div class="bg-yellow-50 p-4 rounded-lg">
                        <h3 class="font-bold text-yellow-800 mb-2">Physiological Differences</h3>
                        <ul class="text-yellow-700 text-sm space-y-1">
                            <li>• Higher metabolic rate</li>
                            <li>• Larger body surface area</li>
                            <li>• Compensate longer before decompensation</li>
                            <li>• Rapid fluid loss</li>
                            <li>• Higher risk of hypothermia</li>
                        </ul>
                    </div>
                    <div class="bg-blue-50 p-4 rounded-lg">
                        <h3 class="font-bold text-blue-800 mb-2">Management Adjustments</h3>
                        <ul class="text-blue-700 text-sm space-y-1">
                            <li>• Use Broselow tape for sizing</li>
                            <li>• Weight-based fluid resuscitation</li>
                            <li>• Smaller equipment sizes</li>
                            <li>• Family presence considerations</li>
                            <li>• Child abuse screening</li>
                        </ul>
                    </div>
                </div>
                <div class="highlight-box">
                    <p class="text-yellow-800"><strong>Key Point:</strong> Children can maintain normal vital signs
                        despite significant blood loss. Tachycardia may be the only early sign.</p>
                </div>
                <div class="nav-buttons">
                    <button class="btn btn-secondary" data-on-click="prevSlide()"><i class="fas fa-arrow-left"></i>
                        Previous</button>
                    <button class="btn" data-on-click="nextSlide()">Next <i class="fas fa-arrow-right"></i></button>
                </div>
            </div>
        </div>
    </div>

    <!-- Slide 18: Geriatric Trauma -->
    <div class="slide" id="slide18">
        <div class="container">
            <div class="header">
                <h1>Geriatric Trauma</h1>
                <p>Elderly Patient Considerations</p>
            </div>
            <div class="content">
                <h2 class="section-title">Increased Risk</h2>
                <p class="text-lg text-gray-700 mb-4">Elderly patients have higher mortality from trauma due to
                    comorbidities and decreased physiological reserve.</p>
                <div class="space-y-4 mb-6">
                    <div class="bg-red-50 p-4 rounded-lg">
                        <h3 class="font-bold text-red-800 mb-2">Risk Factors</h3>
                        <ul class="text-red-700 space-y-1 text-sm">
                            <li>• Pre-existing medical conditions</li>
                            <li>• Medications (anticoagulants, beta-blockers)</li>
                            <li>• Decreased physiological reserve</li>
                            <li>• Osteoporosis (higher fracture risk)</li>
                            <li>• Altered pain perception</li>
                        </ul>
                    </div>
                    <div class="bg-blue-50 p-4 rounded-lg">
                        <h3 class="font-bold text-blue-800 mb-2">Management Approach</h3>
                        <ul class="text-blue-700 space-y-1 text-sm">
                            <li>• Lower threshold for imaging</li>
                            <li>• Consider early ICU admission</li>
                            <li>• Review medications</li>
                            <li>• Assess for anticoagulation reversal</li>
                            <li>• Lower threshold for surgical consultation</li>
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

    <!-- Slide 19: Trauma Team -->
    <div class="slide" id="slide19">
        <div class="container">
            <div class="header">
                <h1>Trauma Team</h1>
                <p>Multidisciplinary Approach</p>
            </div>
            <div class="content">
                <h2 class="section-title">Team Structure</h2>
                <p class="text-lg text-gray-700 mb-4">Effective trauma resuscitation requires a well-organized team with
                    clear roles.</p>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-6">
                    <div class="space-y-3">
                        <div class="bg-blue-50 p-3 rounded-lg">
                            <h4 class="font-bold text-blue-800">Team Leader</h4>
                            <p class="text-sm text-blue-700">Coordinates care, makes decisions, communicates with
                                consultants</p>
                        </div>
                        <div class="bg-green-50 p-3 rounded-lg">
                            <h4 class="font-bold text-green-800">Airway Provider</h4>
                            <p class="text-sm text-green-700">Manages airway, intubation, ventilation</p>
                        </div>
                        <div class="bg-purple-50 p-3 rounded-lg">
                            <h4 class="font-bold text-purple-800">Primary Survey Provider</h4>
                            <p class="text-sm text-purple-700">Performs ABCDE assessment</p>
                        </div>
                    </div>
                    <div class="space-y-3">
                        <div class="bg-yellow-50 p-3 rounded-lg">
                            <h4 class="font-bold text-yellow-800">Nurse/IV Access</h4>
                            <p class="text-sm text-yellow-700">Establishes IV access, administers medications</p>
                        </div>
                        <div class="bg-red-50 p-3 rounded-lg">
                            <h4 class="font-bold text-red-800">Recorder</h4>
                            <p class="text-sm text-red-700">Documents all interventions, times, vital signs</p>
                        </div>
                        <div class="bg-gray-50 p-3 rounded-lg">
                            <h4 class="font-bold text-gray-800">Runners/Support</h4>
                            <p class="text-sm text-gray-700">Retrieve supplies, assist as needed</p>
                        </div>
                    </div>
                </div>
                <div class="info-box">
                    <p class="text-blue-800"><strong>Communication:</strong> Use closed-loop communication. Team leader
                        should be clearly identified and heard by all.</p>
                </div>
                <div class="nav-buttons">
                    <button class="btn btn-secondary" data-on-click="prevSlide()"><i class="fas fa-arrow-left"></i>
                        Previous</button>
                    <button class="btn" data-on-click="nextSlide()">Next <i class="fas fa-arrow-right"></i></button>
                </div>
            </div>
        </div>
    </div>

    <!-- Slide 20: Monitoring and Reassessment -->
    <div class="slide" id="slide20">
        <div class="container">
            <div class="header">
                <h1>Monitoring and Reassessment</h1>
                <p>Continuous Evaluation</p>
            </div>
            <div class="content">
                <h2 class="section-title">Ongoing Assessment</h2>
                <p class="text-lg text-gray-700 mb-4">Trauma patients require continuous monitoring and frequent
                    reassessment.</p>
                <div class="space-y-4 mb-6">
                    <div class="bg-blue-50 p-4 rounded-lg">
                        <h3 class="font-bold text-blue-800 mb-2">Vital Signs Monitoring</h3>
                        <ul class="text-blue-700 space-y-1 text-sm">
                            <li>• Continuous cardiac monitoring</li>
                            <li>• Pulse oximetry</li>
                            <li>• Blood pressure (arterial line if unstable)</li>
                            <li>• Temperature (prevent hypothermia)</li>
                            <li>• Urine output (Foley catheter)</li>
                        </ul>
                    </div>
                    <div class="bg-green-50 p-4 rounded-lg">
                        <h3 class="font-bold text-green-800 mb-2">Reassessment Protocol</h3>
                        <ul class="text-green-700 space-y-1 text-sm">
                            <li>• Repeat primary survey every 5 minutes if unstable</li>
                            <li>• Reassess after every intervention</li>
                            <li>• Monitor response to fluid resuscitation</li>
                            <li>• Watch for deterioration</li>
                            <li>• Document all changes</li>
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

    <!-- Slide 21: Special Situations -->
    <div class="slide" id="slide21">
        <div class="container">
            <div class="header">
                <h1>Special Situations</h1>
                <p>Unique Scenarios</p>
            </div>
            <div class="content">
                <h2 class="section-title">Complex Cases</h2>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-6">
                    <div class="bg-red-50 p-4 rounded-lg">
                        <h3 class="font-bold text-red-800 mb-2">Pregnancy</h3>
                        <ul class="text-red-700 text-sm space-y-1">
                            <li>• Left lateral tilt (after 20 weeks)</li>
                            <li>• Fetal monitoring if viable</li>
                            <li>• Consider perimortem C-section</li>
                            <li>• Two patients to consider</li>
                        </ul>
                    </div>
                    <div class="bg-blue-50 p-4 rounded-lg">
                        <h3 class="font-bold text-blue-800 mb-2">Burns</h3>
                        <ul class="text-blue-700 text-sm space-y-1">
                            <li>• Calculate TBSA (Total Body Surface Area)</li>
                            <li>• Parkland formula for fluids</li>
                            <li>• Escharotomy if circumferential</li>
                            <li>• Consider transfer to burn center</li>
                        </ul>
                    </div>
                    <div class="bg-yellow-50 p-4 rounded-lg">
                        <h3 class="font-bold text-yellow-800 mb-2">Hypothermia</h3>
                        <ul class="text-yellow-700 text-sm space-y-1">
                            <li>• Active rewarming</li>
                            <li>• Warm IV fluids</li>
                            <li>• Consider ECMO in severe cases</li>
                            <li>• Prevents effective resuscitation</li>
                        </ul>
                    </div>
                    <div class="bg-purple-50 p-4 rounded-lg">
                        <h3 class="font-bold text-purple-800 mb-2">Mass Casualty</h3>
                        <ul class="text-purple-700 text-sm space-y-1">
                            <li>• Triage system (START/JumpSTART)</li>
                            <li>• Resource allocation</li>
                            <li>• Modified protocols</li>
                            <li>• Documentation challenges</li>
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

    <!-- Slide 22: Summary -->
    <div class="slide" id="slide22">
        <div class="container">
            <div class="header">
                <h1>Course Summary</h1>
                <p>Key Takeaways</p>
            </div>
            <div class="content">
                <h2 class="section-title">Essential Points</h2>
                <div class="space-y-4 mb-6">
                    <div class="bg-green-50 p-4 rounded-lg">
                        <h3 class="font-bold text-green-800 mb-2"><i class="fas fa-check-circle"></i> Primary Survey
                            (ABCDE)</h3>
                        <p class="text-green-700">Always follow the systematic ABCDE approach. Address life threats
                            immediately before moving to the next step.</p>
                    </div>
                    <div class="bg-blue-50 p-4 rounded-lg">
                        <h3 class="font-bold text-blue-800 mb-2"><i class="fas fa-tint"></i> Hemorrhage Control</h3>
                        <p class="text-blue-700">Control bleeding immediately. Hemorrhage is the leading cause of
                            preventable death. Use tourniquets, direct pressure, and hemostatic agents.</p>
                    </div>
                    <div class="bg-yellow-50 p-4 rounded-lg">
                        <h3 class="font-bold text-yellow-800 mb-2"><i class="fas fa-syringe"></i> Resuscitation</h3>
                        <p class="text-yellow-700">Use permissive hypotension only when there is hemorrhagic shock
                            without TBI. Start blood products early and activate massive transfusion protocol when
                            indicated.</p>
                    </div>
                    <div class="bg-purple-50 p-4 rounded-lg">
                        <h3 class="font-bold text-purple-800 mb-2"><i class="fas fa-users"></i> Team Approach</h3>
                        <p class="text-purple-700">Effective trauma care requires coordination. Clear communication,
                            defined roles, and systematic approach improve outcomes.</p>
                    </div>
                </div>
                <div class="text-center mt-8">
                    <button class="btn" data-on-click="startQuiz()">Begin Quiz <i class="fas fa-question-circle"></i></button>
                </div>
                <div class="nav-buttons">
                    <button class="btn btn-secondary" data-on-click="prevSlide()"><i class="fas fa-arrow-left"></i>
                        Previous</button>
                    <div></div>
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
                <h2 class="section-title">What is the first priority in the primary survey of a trauma patient?</h2>
                <div class="space-y-3 mt-6">
                    <div class="quiz-option" data-on-click="selectQuizAnswer(this, 0, 1)">
                        <span class="font-bold mr-3">A.</span>
                        <div>Breathing</div>
                    </div>
                    <div class="quiz-option" data-on-click="selectQuizAnswer(this, 1, 1)">
                        <span class="font-bold mr-3">B.</span>
                        <div>Airway</div>
                    </div>
                    <div class="quiz-option" data-on-click="selectQuizAnswer(this, 2, 1)">
                        <span class="font-bold mr-3">C.</span>
                        <div>Circulation</div>
                    </div>
                    <div class="quiz-option" data-on-click="selectQuizAnswer(this, 3, 1)">
                        <span class="font-bold mr-3">D.</span>
                        <div>Disability</div>
                    </div>
                </div>
                <div id="quizExplanation1" class="quiz-explanation mt-6" style="display: none;">
                    <h4>Correct! Airway</h4>
                    <p>The airway is always the first priority in the ABCDE approach. Without a patent airway, all other
                        interventions are futile. Airway must be assessed and secured before moving to breathing
                        assessment.</p>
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
                <h2 class="section-title">What is the most appropriate initial management for a patient with suspected
                    tension pneumothorax?</h2>
                <div class="space-y-3 mt-6">
                    <div class="quiz-option" data-on-click="selectQuizAnswer(this, 0, 2)">
                        <span class="font-bold mr-3">A.</span>
                        <div>Wait for chest X-ray confirmation</div>
                    </div>
                    <div class="quiz-option" data-on-click="selectQuizAnswer(this, 1, 2)">
                        <span class="font-bold mr-3">B.</span>
                        <div>Immediate needle decompression</div>
                    </div>
                    <div class="quiz-option" data-on-click="selectQuizAnswer(this, 2, 2)">
                        <span class="font-bold mr-3">C.</span>
                        <div>Administer high-flow oxygen</div>
                    </div>
                    <div class="quiz-option" data-on-click="selectQuizAnswer(this, 3, 2)">
                        <span class="font-bold mr-3">D.</span>
                        <div>Place patient in Trendelenburg position</div>
                    </div>
                </div>
                <div id="quizExplanation2" class="quiz-explanation mt-6" style="display: none;">
                    <h4>Correct! Immediate needle decompression</h4>
                    <p>Tension pneumothorax is a clinical diagnosis. If suspected based on signs (respiratory distress,
                        hypotension, tracheal deviation, decreased breath sounds), decompress immediately. Many current
                        trauma protocols favor the 4th or 5th intercostal space at the anterior or mid-axillary line,
                        though the 2nd intercostal space midclavicular site is still used in some settings. Do not wait
                        for imaging.</p>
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
                <h2 class="section-title">In a patient with Class III hemorrhagic shock, what is the most appropriate
                    resuscitation strategy?</h2>
                <div class="space-y-3 mt-6">
                    <div class="quiz-option" data-on-click="selectQuizAnswer(this, 0, 3)">
                        <span class="font-bold mr-3">A.</span>
                        <div>Crystalloid fluids only</div>
                    </div>
                    <div class="quiz-option" data-on-click="selectQuizAnswer(this, 1, 3)">
                        <span class="font-bold mr-3">B.</span>
                        <div>Permissive hypotension with early blood products</div>
                    </div>
                    <div class="quiz-option" data-on-click="selectQuizAnswer(this, 2, 3)">
                        <span class="font-bold mr-3">C.</span>
                        <div>Aggressive fluid resuscitation to normal BP</div>
                    </div>
                    <div class="quiz-option" data-on-click="selectQuizAnswer(this, 3, 3)">
                        <span class="font-bold mr-3">D.</span>
                        <div>Wait for surgical control before resuscitation</div>
                    </div>
                </div>
                <div id="quizExplanation3" class="quiz-explanation mt-6" style="display: none;">
                    <h4>Correct! Permissive hypotension with early blood products</h4>
                    <p>Class III shock (30-40% blood loss) requires blood transfusion. Modern approach emphasizes
                        permissive hypotension (target SBP 80-90 mmHg) until hemorrhage control, combined with early
                        administration of blood products. Aggressive crystalloid resuscitation can worsen outcomes by
                        diluting clotting factors and dislodging clots.</p>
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
                <h2 class="section-title">A trauma patient with GCS of 6 requires which immediate intervention?</h2>
                <div class="space-y-3 mt-6">
                    <div class="quiz-option" data-on-click="selectQuizAnswer(this, 0, 4)">
                        <span class="font-bold mr-3">A.</span>
                        <div>CT head</div>
                    </div>
                    <div class="quiz-option" data-on-click="selectQuizAnswer(this, 1, 4)">
                        <span class="font-bold mr-3">B.</span>
                        <div>Immediate intubation for airway protection</div>
                    </div>
                    <div class="quiz-option" data-on-click="selectQuizAnswer(this, 2, 4)">
                        <span class="font-bold mr-3">C.</span>
                        <div>Neurological consultation</div>
                    </div>
                    <div class="quiz-option" data-on-click="selectQuizAnswer(this, 3, 4)">
                        <span class="font-bold mr-3">D.</span>
                        <div>Mannitol administration</div>
                    </div>
                </div>
                <div id="quizExplanation4" class="quiz-explanation mt-6" style="display: none;">
                    <h4>Correct! Immediate intubation for airway protection</h4>
                    <p>A GCS of 6 indicates severe brain injury with inability to protect the airway. Patients with GCS
                        &lt;8 require immediate intubation to prevent aspiration and ensure adequate oxygenation. This
                        takes priority over imaging or other interventions.</p>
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
                <h2 class="section-title">What is the target systolic blood pressure during permissive hypotension in
                    trauma resuscitation?</h2>
                <div class="space-y-3 mt-6">
                    <div class="quiz-option" data-on-click="selectQuizAnswer(this, 0, 5)">
                        <span class="font-bold mr-3">A.</span>
                        <div>100-120 mmHg</div>
                    </div>
                    <div class="quiz-option" data-on-click="selectQuizAnswer(this, 1, 5)">
                        <span class="font-bold mr-3">B.</span>
                        <div>80-90 mmHg</div>
                    </div>
                    <div class="quiz-option" data-on-click="selectQuizAnswer(this, 2, 5)">
                        <span class="font-bold mr-3">C.</span>
                        <div>120-140 mmHg</div>
                    </div>
                    <div class="quiz-option" data-on-click="selectQuizAnswer(this, 3, 5)">
                        <span class="font-bold mr-3">D.</span>
                        <div>60-70 mmHg</div>
                    </div>
                </div>
                <div id="quizExplanation5" class="quiz-explanation mt-6" style="display: none;">
                    <h4>Correct! 80-90 mmHg</h4>
                    <p>Permissive hypotension targets a systolic blood pressure of 80-90 mmHg in selected hemorrhagic
                        shock patients without traumatic brain injury until hemorrhage control is achieved. This approach
                        helps avoid dislodging clots and worsening dilutional coagulopathy. Once bleeding is controlled,
                        resuscitation goals should be individualized.</p>
                </div>
                <div class="flex justify-between mt-8">
                    <button class="btn btn-secondary" data-on-click="prevSlide()"><i class="fas fa-arrow-left"></i>
                        Previous</button>
                    <button class="btn" data-on-click="nextSlide()" id="nextBtn5" style="display: none;">Finish <i
                            class="fas fa-check"></i></button>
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
                <p>Trauma Resuscitation - References & Final Assessment</p>
            </div>
            <div class="content">
                <h2 class="section-title">Key Guidelines and Studies</h2>
                <div class="grid grid-cols-2 gap-6 mb-8">
                    <div class="bg-blue-50 p-4 rounded-lg">
                        <h4 class="font-bold text-blue-800">Current Trauma Guidance (2026 review)</h4>
                        <ul class="space-y-1 text-sm">
                            <li>• ATLS 11th Edition & Updates</li>
                            <li>• ACS Trauma Quality Programs</li>
                            <li>• Latest Hemorrhage Control and Massive Transfusion Protocols</li>
                            <li>• TCCC and PHTLS Guidelines</li>
                        </ul>
                    </div>
                    <div class="bg-green-50 p-4 rounded-lg">
                        <h4 class="font-bold text-green-800">Key Protocols</h4>
                        <ul class="space-y-1 text-sm">
                            <li>• Balanced massive transfusion protocol</li>
                            <li>• Permissive hypotension without TBI</li>
                            <li>• Early TXA when indicated</li>
                        </ul>
                    </div>
                </div>

                <div class="icon-container mb-8">
                    <div class="icon-card">
                        <i class="fas fa-heartbeat text-red-500"></i>
                        <h3 class="font-bold text-xl mb-2">Resuscitation</h3>
                        <p>Mastered shock management and fluid therapy</p>
                    </div>
                    <div class="icon-card">
                        <i class="fas fa-book text-green-500"></i>
                        <h3 class="font-bold text-xl mb-2">Evidence-Based</h3>
                        <p>Aligned with ATLS and ACS guidelines</p>
                    </div>
                    <div class="icon-card">
                        <i class="fas fa-procedures text-blue-500"></i>
                        <h3 class="font-bold text-xl mb-2">Critical Care</h3>
                        <p>Advanced management for trauma patients</p>
                    </div>
                </div>

                <div class="text-center">
                    <div class="bg-green-50 p-8 rounded-lg mb-6">
                        <i class="fas fa-trophy text-6xl text-green-600 mb-4"></i>
                        <h2 class="text-2xl font-bold text-green-800 mb-2">Congratulations!</h2>
                        <p class="text-lg text-green-700">You have successfully completed the Trauma Resuscitation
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
    <?php renderLegacyCourseShellEnd(); ?>

    <script nonce="<?php echo $cspNonce; ?>">let currentSlide = 1;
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
            showSlide(23);
        }

        function selectQuizAnswer(element, selectedIndex, questionNumber) {
            const correctAnswers = [1, 1, 1, 1, 1];
            const correctIndex = correctAnswers[questionNumber - 1];
            const isCorrect = selectedIndex === correctIndex;
            const slideId = `slide${22 + questionNumber}`;
            const options = document.querySelectorAll(`#${slideId} .quiz-option`);
            const explanationId = `quizExplanation${questionNumber}`;
            const nextBtnId = `nextBtn${questionNumber}`;

            // Disable all options
            options.forEach(opt => {
                opt.classList.add('disabled');
                opt.onclick = null;
            });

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
            const explanationDiv = document.getElementById(explanationId);
            if (explanationDiv) {
                if (!explanationDiv.dataset.originalContent) {
                    explanationDiv.dataset.originalContent = explanationDiv.innerHTML;
                }
                explanationDiv.innerHTML = feedbackHtml + explanationDiv.dataset.originalContent;
                explanationDiv.style.display = 'block';
            }

            // Show next button
            const nextBtn = document.getElementById(nextBtnId);
            if (nextBtn) {
                nextBtn.style.display = 'inline-flex';
            }
        }

        function closeAuthorBox() {
            document.getElementById('author-box').style.display = 'none';
        }

        function showCopyrightInfo() {
            alert('© 2026 Emergency Medicine Education Platform\n\nAll content is for educational purposes only and is not intended as medical advice.\n\nCreated by AAliMD 🇸🇦\n\nReferences and guidelines cited are current as of 2026.');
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
            if (e.target.tagName === 'INPUT' || e.target.tagName === 'TEXTAREA' || e.target.isContentEditable) {
                return;
            }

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

        });

        // Disable right-click context menu
        document.addEventListener('contextmenu', function (e) {
            e.preventDefault();
            alert('Right-click context menu is disabled.');
        });
    

</script>

<!-- EDU_EVIDENCE_FOOTER: auto-updated clinical source trail -->
<section class="edu-evidence-footer" aria-label="Key evidence sources" style="max-width:56rem;margin:2rem auto;padding:1.25rem 1.5rem;border:1px solid #e5e7eb;border-radius:0.75rem;background:#f8fafc;">
  <h2 style="font-size:1.1rem;font-weight:700;color:#0f172a;margin:0 0 0.5rem 0;"><i class="fas fa-book-medical" aria-hidden="true"></i> Key Evidence Sources</h2>
  <p style="font-size:0.85rem;color:#475569;margin:0 0 0.75rem 0;">Primary guidelines and landmark sources for this module. Confirm local protocols and the newest society updates before practice change.</p>
  <ul style="margin:0;padding-left:1.1rem;font-size:0.9rem;color:#1e293b;">
    <li style="margin:0.35rem 0;"><a href="https://www.facs.org/quality-programs/trauma/education/advanced-trauma-life-support/" target="_blank" rel="noopener noreferrer" style="color:#1d4ed8;text-decoration:underline;">ATLS / ACS trauma resuscitation priorities</a></li>
    <li style="margin:0.35rem 0;"><a href="https://pubmed.ncbi.nlm.nih.gov/25647203/" target="_blank" rel="noopener noreferrer" style="color:#1d4ed8;text-decoration:underline;">PROPPR balanced transfusion and damage-control resuscitation concepts</a></li>
    <li style="margin:0.35rem 0;"><a href="https://pubmed.ncbi.nlm.nih.gov/20554319/" target="_blank" rel="noopener noreferrer" style="color:#1d4ed8;text-decoration:underline;">TXA in trauma (CRASH-2)</a></li>
  </ul>
  <p style="font-size:0.75rem;color:#64748b;margin:0.75rem 0 0 0;">Evidence trail last reviewed: 2026-07 (portfolio quality pass). Educational content — not a substitute for clinical judgment.</p>
</section>

</body>

</html>
