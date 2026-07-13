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
$courseTitle = 'Pediatric Advanced Life Support';
$courseSubtitle = 'PALS for Infants, Children & Adolescents';
$courseId = (int) ($course_id ?? 0);
$authorName = 'AAliMD';
$courseYear = '2026';
$totalSlides = 26;
$estimatedMinutes = 24;
$backToCoursesUrl = rtrim(getBasePath(), '/') . '/student/courses.php';
$backLinkLabel = 'Back to Courses';
$bookmarkConfig = buildLegacyCourseBookmarkConfig($courseId, 'PediatricResuscitation');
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

    <title>Pediatric Advanced Life Support</title>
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
            font-family: 'Inter', sans-serif;
            background-color: var(--light, #f8fafc);
            color: var(--dark);
            -webkit-font-smoothing: antialiased;
            -moz-osx-font-smoothing: grayscale;
            margin: 0;
            padding: 0;
            font-size: 1.15rem;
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

        /* Grid layouts for side-by-side content */
        .grid-2 {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 1.5rem;
        }

        .grid-3 {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 1.5rem;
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
                <h1><i class="fas fa-graduation-cap pulse"></i> <?php echo htmlspecialchars($courseTitle, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8'); ?></h1>
                <p><?php echo htmlspecialchars($courseSubtitle, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8'); ?></p>
                <p>A Core Concepts Guide for Emergency Medicine</p>
            </div>
            <div class="content">
                <h2 class="section-title">Educational Objectives</h2>
                <p class="text-xl text-gray-600 mb-6">This comprehensive course covers Pediatric Advanced Life Support
                    (PALS) for infants, children, and adolescents (1 month to 18 years). By the end of this course, you
                    will master age-specific resuscitation techniques that differ significantly from adult care.</p>
                <div class="icon-container">
                    <div class="icon-card">
                        <i class="fas fa-child text-blue-500"></i>
                        <h3 class="font-bold text-xl mb-2">Age-Specific Anatomy</h3>
                        <p>Understanding pediatric airway, cardiovascular, and physiological differences</p>
                    </div>
                    <div class="icon-card">
                        <i class="fas fa-weight text-green-500"></i>
                        <h3 class="font-bold text-xl mb-2">Weight-Based Dosing</h3>
                        <p>Mastering Broselow tape and age-appropriate medication calculations</p>
                    </div>
                    <div class="icon-card">
                        <i class="fas fa-users text-purple-500"></i>
                        <h3 class="font-bold text-xl mb-2">Family-Centered Care</h3>
                        <p>Incorporating family presence and communication in pediatric emergencies</p>
                    </div>
                </div>
                <div class="nav-buttons">
                    <div></div>
                    <button class="btn" data-on-click="nextSlide()">Begin Course <i class="fas fa-arrow-right"></i></button>
                </div>
            </div>
        </div>
    </div>

    <!-- Slide 2: Pediatric Anatomy & Physiology -->
    <div class="slide" id="slide2">
        <div class="container">
            <div class="header">
                <h1><i class="fas fa-child"></i> Pediatric Anatomy & Physiology</h1>
                <p>Age-Specific Differences from Adults</p>
            </div>
            <div class="content">
                <h2 class="section-title">Understanding Pediatric Physiology</h2>
                <div class="grid-2">
                    <div class="icon-card">
                        <i class="fas fa-wind text-blue-500"></i>
                        <h3 class="font-bold text-xl mb-3">Airway Differences</h3>
                        <ul class="text-lg space-y-1">
                            <li>• Larger tongue relative to oral cavity</li>
                            <li>• Floppy epiglottis and narrow cricoid cartilage</li>
                            <li>• Airway more anterior and cephalad</li>
                            <li>• Obligate nasal breathers (infants)</li>
                        </ul>
                    </div>
                    <div class="icon-card">
                        <i class="fas fa-heartbeat text-red-500"></i>
                        <h3 class="font-bold text-xl mb-3">Cardiovascular System</h3>
                        <ul class="text-lg space-y-1">
                            <li>• Higher resting heart rate (infants: 120-160)</li>
                            <li>• Lower blood pressure (age-dependent)</li>
                            <li>• Higher cardiac output per kg</li>
                            <li>• Limited myocardial reserve</li>
                        </ul>
                    </div>
                </div>
                <div class="icon-card">
                    <i class="fas fa-brain text-green-500"></i>
                    <h3 class="font-bold text-xl mb-3">Neurological Considerations</h3>
                    <p>Higher brain oxygen consumption, immature blood-brain barrier, and greater susceptibility to
                        hypoxia and hypoglycemia compared to adults.</p>
                </div>
                <div class="nav-buttons">
                    <button class="btn btn-secondary" data-on-click="prevSlide()"><i class="fas fa-arrow-left"></i>
                        Previous</button>
                    <button class="btn" data-on-click="nextSlide()">Next <i class="fas fa-arrow-right"></i></button>
                </div>
            </div>
        </div>
    </div>

    <!-- Slide 3: Pediatric Assessment -->
    <div class="slide" id="slide3">
        <div class="container">
            <div class="header">
                <h1><i class="fas fa-clipboard-check"></i> Pediatric Assessment</h1>
                <p>Systematic Evaluation Approach</p>
            </div>
            <div class="content">
                <h2 class="section-title">Pediatric Assessment Triangle (PAT)</h2>
                <div class="grid-3">
                    <div class="icon-card">
                        <i class="fas fa-eye text-blue-500"></i>
                        <h3 class="font-bold text-xl mb-3">Appearance</h3>
                        <ul class="text-lg space-y-1">
                            <li>• Muscle tone and body position</li>
                            <li>• Interactiveness with environment</li>
                            <li>• Consolability</li>
                            <li>• Look/gaze</li>
                        </ul>
                    </div>
                    <div class="icon-card">
                        <i class="fas fa-wind text-green-500"></i>
                        <h3 class="font-bold text-xl mb-3">Work of Breathing</h3>
                        <ul class="text-lg space-y-1">
                            <li>• Abnormal airway noises</li>
                            <li>• Increased work of breathing</li>
                            <li>• Abnormal positioning</li>
                            <li>• Nasal flaring</li>
                        </ul>
                    </div>
                    <div class="icon-card">
                        <i class="fas fa-tint text-red-500"></i>
                        <h3 class="font-bold text-xl mb-3">Circulation to Skin</h3>
                        <ul class="text-lg space-y-1">
                            <li>• Pallor</li>
                            <li>• Mottling</li>
                            <li>• Cyanosis</li>
                            <li>• Capillary refill time</li>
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

    <!-- Slide 4: Pediatric Airway Management -->
    <div class="slide" id="slide4">
        <div class="container">
            <div class="header">
                <h1><i class="fas fa-wind"></i> Pediatric Airway Management</h1>
                <p>Techniques & Challenges</p>
            </div>
            <div class="content">
                <h2 class="section-title">Basic & Advanced Airway Techniques</h2>
                <div class="grid-2">
                    <div class="icon-card">
                        <i class="fas fa-head-side text-blue-500"></i>
                        <h3 class="font-bold text-xl mb-3">Basic Airway Maneuvers</h3>
                        <ul class="text-lg space-y-1">
                            <li>• Jaw thrust (preferred over head tilt)</li>
                            <li>• Oral airway insertion</li>
                            <li>• Nasal airway (older children)</li>
                            <li>• Suctioning techniques</li>
                        </ul>
                    </div>
                    <div class="icon-card">
                        <i class="fas fa-lungs text-green-500"></i>
                        <h3 class="font-bold text-xl mb-3">Bag-Mask Ventilation</h3>
                        <ul class="text-lg space-y-1">
                            <li>• Two-person technique preferred</li>
                            <li>• Use appropriate bag size</li>
                            <li>• Gentle ventilation (6-8 mL/kg)</li>
                            <li>• Watch for gastric distension</li>
                        </ul>
                    </div>
                </div>
                <div class="icon-card">
                    <i class="fas fa-stethoscope text-purple-500"></i>
                    <h3 class="font-bold text-xl mb-3">Endotracheal Intubation</h3>
                    <p>Cuffed tubes are commonly appropriate in children when sized correctly and cuff pressure is
                        monitored. Use age/size-based selection and confirm placement with capnography plus clinical
                        exam.</p>
                </div>
                <div class="nav-buttons">
                    <button class="btn btn-secondary" data-on-click="prevSlide()"><i class="fas fa-arrow-left"></i>
                        Previous</button>
                    <button class="btn" data-on-click="nextSlide()">Next <i class="fas fa-arrow-right"></i></button>
                </div>
            </div>
        </div>
    </div>

    <!-- Slide 5: Pediatric CPR -->
    <div class="slide" id="slide5">
        <div class="container">
            <div class="header">
                <h1><i class="fas fa-compress"></i> Pediatric CPR</h1>
                <p>Age-Appropriate Techniques</p>
            </div>
            <div class="content">
                <h2 class="section-title">Compression & Ventilation Ratios</h2>
                <div class="grid-2">
                    <div class="icon-card">
                        <i class="fas fa-compress-arrows-alt text-blue-500"></i>
                        <h3 class="font-bold text-xl mb-3">Compression Parameters</h3>
                        <ul class="text-lg space-y-1">
                            <li>• Depth: 1/3 anteroposterior chest diameter</li>
                            <li>• Rate: 100-120 compressions/min</li>
                            <li>• Allow full chest recoil</li>
                            <li>• Minimize interruptions</li>
                        </ul>
                    </div>
                    <div class="icon-card">
                        <i class="fas fa-wind text-green-500"></i>
                        <h3 class="font-bold text-xl mb-3">Compression-Ventilation Ratio</h3>
                        <ul class="text-lg space-y-1">
                            <li>• 1 rescuer: 30:2 (all ages)</li>
                            <li>• 2 rescuers: 15:2 (all ages)</li>
                            <li>• Infants: 2-thumb technique</li>
                            <li>• Children: 1 or 2 hands</li>
                        </ul>
                    </div>
                </div>
                <div class="icon-card">
                    <i class="fas fa-tachometer-alt text-red-500"></i>
                    <h3 class="font-bold text-xl mb-3">AED Use in Children</h3>
                    <p>Use pediatric pads/dose attenuator if available. Adult pads acceptable if pediatric unavailable.
                        Do not delay CPR for pad application.</p>
                </div>
                <div class="nav-buttons">
                    <button class="btn btn-secondary" data-on-click="prevSlide()"><i class="fas fa-arrow-left"></i>
                        Previous</button>
                    <button class="btn" data-on-click="nextSlide()">Next <i class="fas fa-arrow-right"></i></button>
                </div>
            </div>
        </div>
    </div>

    <!-- Slide 6: Pediatric Drug Dosing -->
    <div class="slide" id="slide6">
        <div class="container">
            <div class="header">
                <h1><i class="fas fa-syringe"></i> Pediatric Drug Dosing</h1>
                <p>Weight-Based Calculations</p>
            </div>
            <div class="content">
                <h2 class="section-title">Essential Pediatric Medications</h2>
                <div class="grid-2">
                    <div class="icon-card">
                        <i class="fas fa-heartbeat text-red-500"></i>
                        <h3 class="font-bold text-xl mb-3">Resuscitation Medications</h3>
                        <ul class="text-lg space-y-1">
                            <li>• Epinephrine: 0.01 mg/kg IV/IO</li>
                            <li>• Amiodarone: 5 mg/kg IV/IO</li>
                            <li>• Lidocaine: 1 mg/kg IV/IO</li>
                            <li>• Atropine: 0.02 mg/kg IV/IO</li>
                        </ul>
                    </div>
                    <div class="icon-card">
                        <i class="fas fa-brain text-blue-500"></i>
                        <h3 class="font-bold text-xl mb-3">Sedation & Analgesia</h3>
                        <ul class="text-lg space-y-1">
                            <li>• Midazolam: titrate carefully by route and sedation depth</li>
                            <li>• Fentanyl: 1-2 mcg/kg IV or intranasal</li>
                            <li>• Ketamine: 1-2 mg/kg IV or 4-5 mg/kg IM for dissociative sedation</li>
                            <li>• Morphine: 0.05-0.1 mg/kg IV</li>
                        </ul>
                    </div>
                </div>
                <div class="icon-card">
                    <i class="fas fa-ruler text-green-500"></i>
                    <h3 class="font-bold text-xl mb-3">Broselow Tape System</h3>
                    <p>Color-coded system estimating weight from length for rapid medication dosing. Pink (6-7kg) to
                        Orange (36+kg).</p>
                </div>
                <div class="nav-buttons">
                    <button class="btn btn-secondary" data-on-click="prevSlide()"><i class="fas fa-arrow-left"></i>
                        Previous</button>
                    <button class="btn" data-on-click="nextSlide()">Next <i class="fas fa-arrow-right"></i></button>
                </div>
            </div>
        </div>
    </div>

    <!-- Slide 7: Pediatric Arrest Algorithms -->
    <div class="slide" id="slide7">
        <div class="container">
            <div class="header">
                <h1><i class="fas fa-sitemap"></i> Pediatric Arrest Algorithms</h1>
                <p>Systematic Approach to Cardiac Arrest</p>
            </div>
            <div class="content">
                <h2 class="section-title">PALS Cardiac Arrest Algorithm</h2>
                <div class="grid-2">
                    <div class="icon-card">
                        <i class="fas fa-1 text-blue-500"></i>
                        <h3 class="font-bold text-xl mb-3">Immediate Actions</h3>
                        <ul class="text-lg space-y-1">
                            <li>• Ensure scene safety</li>
                            <li>• Check responsiveness</li>
                            <li>• Activate emergency response</li>
                            <li>• Start CPR immediately</li>
                        </ul>
                    </div>
                    <div class="icon-card">
                        <i class="fas fa-2 text-green-500"></i>
                        <h3 class="font-bold text-xl mb-3">Rhythm Analysis</h3>
                        <ul class="text-lg space-y-1">
                            <li>• VF/pVT: Defibrillate immediately</li>
                            <li>• Asystole/PEA: CPR + epinephrine</li>
                            <li>• Resume CPR after shocks</li>
                            <li>• Rotate compressors q2min</li>
                        </ul>
                    </div>
                </div>
                <div class="icon-card">
                    <i class="fas fa-clock text-purple-500"></i>
                    <h3 class="font-bold text-xl mb-3">Timing & Coordination</h3>
                    <p>CPR 2 minutes, then rhythm check. Epinephrine q3-5min. Minimize interruptions. Consider H's and
                        T's for PEA.</p>
                </div>
                <div class="nav-buttons">
                    <button class="btn btn-secondary" data-on-click="prevSlide()"><i class="fas fa-arrow-left"></i>
                        Previous</button>
                    <button class="btn" data-on-click="nextSlide()">Next <i class="fas fa-arrow-right"></i></button>
                </div>
            </div>
        </div>
    </div>

    <!-- Slide 8: Bradycardia Algorithm -->
    <div class="slide" id="slide8">
        <div class="container">
            <div class="header">
                <h1><i class="fas fa-heartbeat"></i> Pediatric Bradycardia</h1>
                <p>With Poor Perfusion</p>
            </div>
            <div class="content">
                <h2 class="section-title">Bradycardia Management Algorithm</h2>
                <div class="grid-2">
                    <div class="icon-card">
                        <i class="fas fa-search text-blue-500"></i>
                        <h3 class="font-bold text-xl mb-3">Assessment</h3>
                        <ul class="text-lg space-y-1">
                            <li>• Persistent heart rate &lt;60 /min with poor perfusion despite oxygenation and ventilation</li>
                            <li>• Signs of shock, hypotension, or altered mental status</li>
                            <li>• Signs of shock or heart failure</li>
                            <li>• Hypoxemia or acidosis</li>
                        </ul>
                    </div>
                    <div class="icon-card">
                        <i class="fas fa-syringe text-red-500"></i>
                        <h3 class="font-bold text-xl mb-3">Interventions</h3>
                        <ul class="text-lg space-y-1">
                            <li>• Support ABCs and correct oxygenation/ventilation first</li>
                            <li>• Start CPR if HR remains &lt;60/min with poor perfusion</li>
                            <li>• Epinephrine 0.01 mg/kg IV/IO q3-5 min</li>
                            <li>• Atropine 0.02 mg/kg IV/IO for increased vagal tone or primary AV block</li>
                        </ul>
                    </div>
                </div>
                <div class="icon-card">
                    <i class="fas fa-tachometer-alt text-green-500"></i>
                    <h3 class="font-bold text-xl mb-3">Pacemaker Consideration</h3>
                    <p>Transcutaneous pacing may be considered for unresponsive bradycardia after oxygenation and
                        medications.</p>
                </div>
                <div class="nav-buttons">
                    <button class="btn btn-secondary" data-on-click="prevSlide()"><i class="fas fa-arrow-left"></i>
                        Previous</button>
                    <button class="btn" data-on-click="nextSlide()">Next <i class="fas fa-arrow-right"></i></button>
                </div>
            </div>
        </div>
    </div>

    <!-- Slide 9: Tachycardia Algorithm -->
    <div class="slide" id="slide9">
        <div class="container">
            <div class="header">
                <h1><i class="fas fa-tachometer-alt"></i> Pediatric Tachycardia</h1>
                <p>Stable vs Unstable</p>
            </div>
            <div class="content">
                <h2 class="section-title">Tachycardia Management Approach</h2>
                <div class="grid-2">
                    <div class="icon-card">
                        <i class="fas fa-check-circle text-green-500"></i>
                        <h3 class="font-bold text-xl mb-3">Stable Tachycardia</h3>
                        <ul class="text-lg space-y-1">
                            <li>• Assess ABCs and stabilize</li>
                            <li>• Obtain 12-lead ECG</li>
                            <li>• Consider vagal maneuvers</li>
                            <li>• Adenosine for SVT (0.1 mg/kg)</li>
                        </ul>
                    </div>
                    <div class="icon-card">
                        <i class="fas fa-exclamation-triangle text-red-500"></i>
                        <h3 class="font-bold text-xl mb-3">Unstable Tachycardia</h3>
                        <ul class="text-lg space-y-1">
                            <li>• Immediate synchronized cardioversion</li>
                            <li>• Start at 0.5-1 J/kg</li>
                            <li>• Increase energy as needed</li>
                            <li>• Sedation if possible</li>
                        </ul>
                    </div>
                </div>
                <div class="icon-card">
                    <i class="fas fa-wave-square text-blue-500"></i>
                    <h3 class="font-bold text-xl mb-3">Common Pediatric Rhythms</h3>
                    <p>SVT most common (180-280 bpm), atrial flutter, ventricular tachycardia less common.
                        Wolff-Parkinson-White may present with antidromic SVT.</p>
                </div>
                <div class="nav-buttons">
                    <button class="btn btn-secondary" data-on-click="prevSlide()"><i class="fas fa-arrow-left"></i>
                        Previous</button>
                    <button class="btn" data-on-click="nextSlide()">Next <i class="fas fa-arrow-right"></i></button>
                </div>
            </div>
        </div>
    </div>

    <!-- Slide 10: Respiratory Emergencies -->
    <div class="slide" id="slide10">
        <div class="container">
            <div class="header">
                <h1><i class="fas fa-lungs"></i> Pediatric Respiratory Emergencies</h1>
                <p>Common Causes & Management</p>
            </div>
            <div class="content">
                <h2 class="section-title">Acute Respiratory Distress in Children</h2>
                <div class="grid-2">
                    <div class="icon-card">
                        <i class="fas fa-viruses text-blue-500"></i>
                        <h3 class="font-bold text-xl mb-3">Infectious Causes</h3>
                        <ul class="text-lg space-y-1">
                            <li>• Bronchiolitis (RSV)</li>
                            <li>• Croup (parainfluenza)</li>
                            <li>• Pneumonia</li>
                            <li>• Epiglottitis (rare)</li>
                        </ul>
                    </div>
                    <div class="icon-card">
                        <i class="fas fa-exclamation-circle text-red-500"></i>
                        <h3 class="font-bold text-xl mb-3">Non-Infectious Causes</h3>
                        <ul class="text-lg space-y-1">
                            <li>• Foreign body aspiration</li>
                            <li>• Asthma exacerbation</li>
                            <li>• Anaphylaxis</li>
                            <li>• Pneumothorax</li>
                        </ul>
                    </div>
                </div>
                <div class="icon-card">
                    <i class="fas fa-stethoscope text-green-500"></i>
                    <h3 class="font-bold text-xl mb-3">Assessment & Management</h3>
                    <p>Monitor respiratory rate, oxygen saturation, and work of breathing. Provide supplemental oxygen,
                        nebulized treatments, and consider non-invasive ventilation.</p>
                </div>
                <div class="nav-buttons">
                    <button class="btn btn-secondary" data-on-click="prevSlide()"><i class="fas fa-arrow-left"></i>
                        Previous</button>
                    <button class="btn" data-on-click="nextSlide()">Next <i class="fas fa-arrow-right"></i></button>
                </div>
            </div>
        </div>
    </div>

    <!-- Slide 11: Shock Recognition -->
    <div class="slide" id="slide11">
        <div class="container">
            <div class="header">
                <h1><i class="fas fa-tint"></i> Pediatric Shock</h1>
                <p>Early Recognition & Management</p>
            </div>
            <div class="content">
                <h2 class="section-title">Types of Pediatric Shock</h2>
                <div class="grid-3">
                    <div class="icon-card">
                        <i class="fas fa-tint text-red-500"></i>
                        <h3 class="font-bold text-xl mb-3">Hypovolemic</h3>
                        <ul class="text-lg space-y-1">
                            <li>• Fluid loss (dehydration, bleeding)</li>
                            <li>• Decreased preload</li>
                            <li>• Narrow pulse pressure</li>
                            <li>• Delayed capillary refill</li>
                        </ul>
                    </div>
                    <div class="icon-card">
                        <i class="fas fa-heart text-blue-500"></i>
                        <h3 class="font-bold text-xl mb-3">Cardiogenic</h3>
                        <ul class="text-lg space-y-1">
                            <li>• Myocardial dysfunction</li>
                            <li>• Congestive heart failure</li>
                            <li>• Arrhythmias</li>
                            <li>• Cardiomyopathy</li>
                        </ul>
                    </div>
                    <div class="icon-card">
                        <i class="fas fa-viruses text-green-500"></i>
                        <h3 class="font-bold text-xl mb-3">Distributive</h3>
                        <ul class="text-lg space-y-1">
                            <li>• Sepsis, anaphylaxis</li>
                            <li>• Vasodilation</li>
                            <li>• Warm extremities</li>
                            <li>• Bounding pulses</li>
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

    <!-- Slide 12: Fluid Resuscitation -->
    <div class="slide" id="slide12">
        <div class="container">
            <div class="header">
                <h1><i class="fas fa-vial"></i> Pediatric Fluid Resuscitation</h1>
                <p>Shock & Dehydration Management</p>
            </div>
            <div class="content">
                <h2 class="section-title">Fluid Bolus Therapy</h2>
                <div class="grid-2">
                    <div class="icon-card">
                        <i class="fas fa-syringe text-blue-500"></i>
                        <h3 class="font-bold text-xl mb-3">Initial Bolus</h3>
                        <ul class="text-lg space-y-1">
                            <li>• 10-20 mL/kg isotonic crystalloid aliquots</li>
                            <li>• Reassess after every bolus rather than repeating blindly</li>
                            <li>• Assess response after each bolus</li>
                            <li>• Monitor for fluid overload</li>
                        </ul>
                    </div>
                    <div class="icon-card">
                        <i class="fas fa-heartbeat text-red-500"></i>
                        <h3 class="font-bold text-xl mb-3">Maintenance Fluids</h3>
                        <ul class="text-lg space-y-1">
                            <li>• 4-2-1 rule for calculation</li>
                            <li>• Use isotonic maintenance fluids with dextrose/KCl when indicated</li>
                            <li>• Adjust for age and conditions</li>
                            <li>• Daily monitoring of electrolytes</li>
                        </ul>
                    </div>
                </div>
                <div class="icon-card">
                    <i class="fas fa-balance-scale text-green-500"></i>
                    <h3 class="font-bold text-xl mb-3">Special Considerations</h3>
                    <p>Dextrose-containing fluids may be needed in infants, but routine hypotonic maintenance solutions
                        should be avoided in most acutely ill children. Use blood products early for hemorrhagic shock and
                        smaller/reassessed aliquots when cardiogenic or septic shock physiology is a concern.</p>
                </div>
                <div class="nav-buttons">
                    <button class="btn btn-secondary" data-on-click="prevSlide()"><i class="fas fa-arrow-left"></i>
                        Previous</button>
                    <button class="btn" data-on-click="nextSlide()">Next <i class="fas fa-arrow-right"></i></button>
                </div>
            </div>
        </div>
    </div>

    <!-- Slide 13: Pain Management -->
    <div class="slide" id="slide13">
        <div class="container">
            <div class="header">
                <h1><i class="fas fa-pills"></i> Pediatric Pain Management</h1>
                <p>Age-Appropriate Analgesia</p>
            </div>
            <div class="content">
                <h2 class="section-title">Assessment & Treatment</h2>
                <div class="grid-2">
                    <div class="icon-card">
                        <i class="fas fa-thermometer-half text-blue-500"></i>
                        <h3 class="font-bold text-xl mb-3">Pain Assessment</h3>
                        <ul class="text-lg space-y-1">
                            <li>• FLACC scale (infants/toddlers)</li>
                            <li>• FACES scale (children)</li>
                            <li>• Numeric rating (adolescents)</li>
                            <li>• Behavioral observations</li>
                        </ul>
                    </div>
                    <div class="icon-card">
                        <i class="fas fa-syringe text-green-500"></i>
                        <h3 class="font-bold text-xl mb-3">Analgesic Options</h3>
                        <ul class="text-lg space-y-1">
                            <li>• Oral: Acetaminophen, ibuprofen</li>
                            <li>• Intranasal: Fentanyl (1-2 mcg/kg)</li>
                            <li>• IV: Morphine (0.05-0.1 mg/kg)</li>
                            <li>• Topical: EMLA, lidocaine</li>
                        </ul>
                    </div>
                </div>
                <div class="icon-card">
                    <i class="fas fa-users text-purple-500"></i>
                    <h3 class="font-bold text-xl mb-3">Non-Pharmacologic Methods</h3>
                    <p>Distraction techniques, comfort positioning, parental presence, sucrose solutions for infants,
                        and procedural sedation for painful procedures.</p>
                </div>
                <div class="nav-buttons">
                    <button class="btn btn-secondary" data-on-click="prevSlide()"><i class="fas fa-arrow-left"></i>
                        Previous</button>
                    <button class="btn" data-on-click="nextSlide()">Next <i class="fas fa-arrow-right"></i></button>
                </div>
            </div>
        </div>
    </div>

    <!-- Slide 14: Family-Centered Care -->
    <div class="slide" id="slide14">
        <div class="container">
            <div class="header">
                <h1><i class="fas fa-users"></i> Family-Centered Care</h1>
                <p>Involving Parents & Caregivers</p>
            </div>
            <div class="content">
                <h2 class="section-title">Supporting Families in Crisis</h2>
                <div class="grid-2">
                    <div class="icon-card">
                        <i class="fas fa-comments text-blue-500"></i>
                        <h3 class="font-bold text-xl mb-3">Communication</h3>
                        <ul class="text-lg space-y-1">
                            <li>• Clear, honest information</li>
                            <li>• Age-appropriate explanations</li>
                            <li>• Regular updates</li>
                            <li>• Active listening</li>
                        </ul>
                    </div>
                    <div class="icon-card">
                        <i class="fas fa-hand-holding-heart text-green-500"></i>
                        <h3 class="font-bold text-xl mb-3">Family Presence</h3>
                        <ul class="text-lg space-y-1">
                            <li>• Benefits during procedures</li>
                            <li>• Improves outcomes</li>
                            <li>• Reduces anxiety</li>
                            <li>• When appropriate</li>
                        </ul>
                    </div>
                </div>
                <div class="icon-card">
                    <i class="fas fa-pray text-purple-500"></i>
                    <h3 class="font-bold text-xl mb-3">Cultural & Emotional Support</h3>
                    <p>Respect cultural beliefs, provide spiritual support when requested, and offer bereavement
                        resources when needed.</p>
                </div>
                <div class="nav-buttons">
                    <button class="btn btn-secondary" data-on-click="prevSlide()"><i class="fas fa-arrow-left"></i>
                        Previous</button>
                    <button class="btn" data-on-click="nextSlide()">Next <i class="fas fa-arrow-right"></i></button>
                </div>
            </div>
        </div>
    </div>

    <!-- Slide 15: Pediatric Post-Cardiac Arrest Care -->
    <div class="slide" id="slide15">
        <div class="container">
            <div class="header">
                <h1><i class="fas fa-heartbeat"></i> Post-Cardiac Arrest Care</h1>
                <p>Pediatric Therapeutic Hypothermia</p>
            </div>
            <div class="content">
                <h2 class="section-title">Targeted Temperature Management</h2>
                <div class="grid-2">
                    <div class="icon-card">
                        <i class="fas fa-thermometer-half text-blue-500"></i>
                        <h3 class="font-bold text-xl mb-3">Indications</h3>
                        <ul class="text-lg space-y-1">
                            <li>• Return of spontaneous circulation (ROSC)</li>
                            <li>• Comatose state post-arrest</li>
                            <li>• Age > 48 hours (infants) or any age (children)</li>
                            <li>• Within 6 hours of ROSC</li>
                        </ul>
                    </div>
                    <div class="icon-card">
                        <i class="fas fa-procedures text-green-500"></i>
                        <h3 class="font-bold text-xl mb-3">Implementation</h3>
                        <ul class="text-lg space-y-1">
                            <li>• Target: Use a protocolized strategy, either 32-34°C followed by normothermia or 36-37.5°C throughout</li>
                            <li>• Active monitoring of core temp</li>
                            <li>• Duration: 5-day temperature-control course per current pediatric post-arrest guidance</li>
                            <li>• Active cooling methods preferred</li>
                        </ul>
                    </div>
                </div>
                <div class="icon-card">
                    <i class="fas fa-brain text-purple-500"></i>
                    <h3 class="font-bold text-xl mb-3">Neurological Monitoring</h3>
                    <p>Continuous EEG monitoring, seizure management, and neuroprognostication. Avoid hyperthermia and
                        hypoglycemia during rewarming phase.</p>
                </div>
                <div class="nav-buttons">
                    <button class="btn btn-secondary" data-on-click="prevSlide()"><i class="fas fa-arrow-left"></i>
                        Previous</button>
                    <button class="btn" data-on-click="nextSlide()">Next <i class="fas fa-arrow-right"></i></button>
                </div>
            </div>
        </div>
    </div>

    <!-- Slide 16: Team Dynamics & Communication -->
    <div class="slide" id="slide16">
        <div class="container">
            <div class="header">
                <h1><i class="fas fa-users"></i> Pediatric Resuscitation Teams</h1>
                <p>Effective Team Communication</p>
            </div>
            <div class="content">
                <h2 class="section-title">Closed-Loop Communication</h2>
                <div class="grid-2">
                    <div class="icon-card">
                        <i class="fas fa-bullhorn text-blue-500"></i>
                        <h3 class="font-bold text-xl mb-3">Team Structure</h3>
                        <ul class="text-lg space-y-1">
                            <li>• Team leader coordinates actions</li>
                            <li>• Dedicated airway manager</li>
                            <li>• Compressions provider</li>
                            <li>• Medication administrator</li>
                        </ul>
                    </div>
                    <div class="icon-card">
                        <i class="fas fa-comments text-green-500"></i>
                        <h3 class="font-bold text-xl mb-3">Communication Strategies</h3>
                        <ul class="text-lg space-y-1">
                            <li>• Clear, concise language</li>
                            <li>• Closed-loop verification</li>
                            <li>• Regular time-outs and debriefs</li>
                            <li>• Minimize background noise</li>
                        </ul>
                    </div>
                </div>
                <div class="icon-card">
                    <i class="fas fa-user-clock text-orange-500"></i>
                    <h3 class="font-bold text-xl mb-3">Role of Family</h3>
                    <p>Family presence can improve outcomes when appropriate. Designate a team member for family
                        communication and support.</p>
                </div>
                <div class="nav-buttons">
                    <button class="btn btn-secondary" data-on-click="prevSlide()"><i class="fas fa-arrow-left"></i>
                        Previous</button>
                    <button class="btn" data-on-click="nextSlide()">Next <i class="fas fa-arrow-right"></i></button>
                </div>
            </div>
        </div>
    </div>

    <!-- Slide 17: Case Study -->
    <div class="slide" id="slide17">
        <div class="container">
            <div class="header">
                <h1><i class="fas fa-file-medical"></i> Case Study</h1>
                <p>Pediatric Respiratory Arrest</p>
            </div>
            <div class="content">
                <h2 class="section-title">3-Year-Old with Foreign Body Aspiration</h2>
                <div class="bg-blue-50 p-4 rounded-lg mb-6 border-l-4 border-blue-500">
                    <p class="font-semibold">Presentation: Sudden respiratory distress during play</p>
                    <ul class="text-lg space-y-1 mt-2">
                        <li>• Witnessed choking on small toy piece</li>
                        <li>• Unable to cry or speak</li>
                        <li>• Cyanotic with paradoxical breathing</li>
                        <li>• Unresponsive within 2 minutes</li>
                    </ul>
                </div>
                <div class="grid-2">
                    <div class="icon-card">
                        <i class="fas fa-stethoscope text-green-500"></i>
                        <h3 class="font-bold text-xl mb-3">Initial Assessment</h3>
                        <ul class="text-lg space-y-1">
                            <li>• PAT: Abnormal appearance, increased WOB</li>
                            <li>• Unresponsive, no breathing</li>
                            <li>• Pulse present but bradycardic</li>
                            <li>• Start CPR immediately</li>
                        </ul>
                    </div>
                    <div class="icon-card">
                        <i class="fas fa-syringe text-red-500"></i>
                        <h3 class="font-bold text-xl mb-3">Management</h3>
                        <ul class="text-lg space-y-1">
                            <li>• Foreign body removal if visualized</li>
                            <li>• Bag-mask ventilation with jaw thrust</li>
                            <li>• Epinephrine 0.01 mg/kg IV</li>
                            <li>• Advanced airway if needed</li>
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

    <!-- Slide 18: Key Takeaways -->
    <div class="slide" id="slide18">
        <div class="container">
            <div class="header">
                <h1><i class="fas fa-lightbulb"></i> Key Takeaways</h1>
                <p>Essential Pediatric Resuscitation Principles</p>
            </div>
            <div class="content">
                <h2 class="section-title">Mastering Pediatric Advanced Life Support</h2>
                <div class="grid-2">
                    <div class="icon-card">
                        <i class="fas fa-child text-blue-500"></i>
                        <h3 class="font-bold text-xl mb-3">Anatomy & Physiology</h3>
                        <ul class="text-lg space-y-1">
                            <li>• Pediatric airway is anterior and floppy</li>
                            <li>• Higher oxygen consumption per kg</li>
                            <li>• Immature immune and nervous systems</li>
                            <li>• Weight-based dosing essential</li>
                        </ul>
                    </div>
                    <div class="icon-card">
                        <i class="fas fa-heartbeat text-green-500"></i>
                        <h3 class="font-bold text-xl mb-3">Assessment & Intervention</h3>
                        <ul class="text-lg space-y-1">
                            <li>• Pediatric Assessment Triangle</li>
                            <li>• Age-appropriate vital signs</li>
                            <li>• Broselow tape for rapid dosing</li>
                            <li>• Family-centered approach</li>
                        </ul>
                    </div>
                </div>
                <div class="grid-2">
                    <div class="icon-card">
                        <i class="fas fa-syringe text-purple-500"></i>
                        <h3 class="font-bold text-xl mb-3">Pharmacology</h3>
                        <ul class="text-lg space-y-1">
                            <li>• Epinephrine 0.01 mg/kg IV/IO</li>
                            <li>• Adenosine 0.1 mg/kg IV push</li>
                            <li>• Defibrillation 2-4 J/kg</li>
                            <li>• Fluid boluses 10-20 mL/kg with reassessment after each aliquot</li>
                        </ul>
                    </div>
                    <div class="icon-card">
                        <i class="fas fa-users text-red-500"></i>
                        <h3 class="font-bold text-xl mb-3">Team Dynamics</h3>
                        <ul class="text-lg space-y-1">
                            <li>• Clear communication protocols</li>
                            <li>• Role assignments</li>
                            <li>• Family support and inclusion</li>
                            <li>• Debriefing and feedback</li>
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

    <!-- Slide 19: Summary -->
    <div class="slide" id="slide19">
        <div class="container">
            <div class="header">
                <h1><i class="fas fa-clipboard-check"></i> Course Summary</h1>
                <p>Pediatric Advanced Life Support</p>
            </div>
            <div class="content">
                <h2 class="section-title">Mastering Pediatric Resuscitation</h2>
                <div class="icon-container">
                    <div class="icon-card">
                        <i class="fas fa-child text-blue-500"></i>
                        <h3 class="font-bold text-xl mb-2">Anatomy & Assessment</h3>
                        <p>Understanding pediatric physiology, airway anatomy, and systematic assessment using the
                            Pediatric Assessment Triangle</p>
                    </div>
                    <div class="icon-card">
                        <i class="fas fa-heartbeat text-green-500"></i>
                        <h3 class="font-bold text-xl mb-2">Resuscitation Skills</h3>
                        <p>Age-appropriate CPR, airway management, and cardiac arrest algorithms with weight-based
                            pharmacology</p>
                    </div>
                    <div class="icon-card">
                        <i class="fas fa-users text-purple-500"></i>
                        <h3 class="font-bold text-xl mb-2">Family-Centered Care</h3>
                        <p>Incorporating family presence, communication, and emotional support in pediatric emergency
                            care</p>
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
    <!-- Slide 20: References Slide -->
    <div class="slide" id="slide20">
        <div class="container">
            <div class="header">
                <h1>References</h1>
                <p>Evidence-Based Practice</p>
            </div>
            <div class="content">
                <h2 class="section-title">Key Guidelines and Studies</h2>
                <div class="space-y-4">
                    <div class="bg-blue-50 p-4 rounded-lg">
                        <h4 class="font-bold text-blue-800">AHA Pediatric Resuscitation (2025)</h4>
                        <p>PALS and pediatric shock recommendations from the 2025 AHA Guidelines for CPR & ECC.</p>
                    </div>
                    <div class="bg-green-50 p-4 rounded-lg">
                        <h4 class="font-bold text-green-800">AAP Maintenance Fluids</h4>
                        <p>Use isotonic maintenance IV fluids in most acutely ill children to reduce hyponatremia risk.</p>
                    </div>
                </div>
                <div class="text-center mt-8 text-lg text-gray-500">
                    <p>This presentation is for educational purposes only.</p>
                </div>
                <div class="nav-buttons">
                    <button class="btn btn-secondary" data-on-click="prevSlide()"><i class="fas fa-arrow-left"></i>
                        Previous</button>
                    <button class="btn" data-on-click="nextSlide()">Start Quiz <i class="fas fa-arrow-right"></i></button>
                </div>
            </div>
        </div>
    </div>


    <!-- Slide 21: MCQ 1 -->
    <div class="slide" id="slide21">
        <div class="container">
            <div class="header">
                <h1><i class="fas fa-question-circle"></i> Quiz Question 1</h1>
                <p>Test Your Knowledge</p>
            </div>
            <div class="content">
                <h2 class="section-title">Why is the pediatric airway more challenging to manage?</h2>
                <div class="quiz-options">
                    <button class="quiz-option" data-on-click="selectOption(1, 'A', this)">A. It is more posterior than in
                        adults</button>
                    <button class="quiz-option" data-on-click="selectOption(1, 'B', this)">B. It is more anterior and
                        cephalad</button>
                    <button class="quiz-option" data-on-click="selectOption(1, 'C', this)">C. It has a larger tongue</button>
                    <button class="quiz-option" data-on-click="selectOption(1, 'D', this)">D. It is more rigid</button>
                </div>
                <div id="feedback-1" class="feedback hidden">
                    <p id="answer-text-1"></p>
                </div>
                <div class="nav-buttons">
                    <button class="btn btn-secondary" data-on-click="prevSlide()"><i class="fas fa-arrow-left"></i>
                        Previous</button>
                    <button class="btn" data-on-click="nextSlide()">Next <i class="fas fa-arrow-right"></i></button>
                </div>
            </div>
        </div>
    </div>

    <!-- Slide 22: MCQ 2 -->
    <div class="slide" id="slide22">
        <div class="container">
            <div class="header">
                <h1><i class="fas fa-question-circle"></i> Quiz Question 2</h1>
                <p>Test Your Knowledge</p>
            </div>
            <div class="content">
                <h2 class="section-title">What is the normal heart rate range for a 5-year-old child?</h2>
                <div class="quiz-options">
                    <button class="quiz-option" data-on-click="selectOption(2, 'A', this)">A. 60-100 bpm</button>
                    <button class="quiz-option" data-on-click="selectOption(2, 'B', this)">B. 80-120 bpm</button>
                    <button class="quiz-option" data-on-click="selectOption(2, 'C', this)">C. 100-150 bpm</button>
                    <button class="quiz-option" data-on-click="selectOption(2, 'D', this)">D. 120-180 bpm</button>
                </div>
                <div id="feedback-2" class="feedback hidden">
                    <p id="answer-text-2"></p>
                </div>
                <div class="nav-buttons">
                    <button class="btn btn-secondary" data-on-click="prevSlide()"><i class="fas fa-arrow-left"></i>
                        Previous</button>
                    <button class="btn" data-on-click="nextSlide()">Next <i class="fas fa-arrow-right"></i></button>
                </div>
            </div>
        </div>
    </div>

    <!-- Slide 23: MCQ 3 -->
    <div class="slide" id="slide23">
        <div class="container">
            <div class="header">
                <h1><i class="fas fa-question-circle"></i> Quiz Question 3</h1>
                <p>Test Your Knowledge</p>
            </div>
            <div class="content">
                <h2 class="section-title">What is the correct compression-ventilation ratio for 2-rescuer CPR in
                    children?</h2>
                <div class="quiz-options">
                    <button class="quiz-option" data-on-click="selectOption(3, 'A', this)">A. 30:2</button>
                    <button class="quiz-option" data-on-click="selectOption(3, 'B', this)">B. 15:2</button>
                    <button class="quiz-option" data-on-click="selectOption(3, 'C', this)">C. 10:2</button>
                    <button class="quiz-option" data-on-click="selectOption(3, 'D', this)">D. 5:1</button>
                </div>
                <div id="feedback-3" class="feedback hidden">
                    <p id="answer-text-3"></p>
                </div>
                <div class="nav-buttons">
                    <button class="btn btn-secondary" data-on-click="prevSlide()"><i class="fas fa-arrow-left"></i>
                        Previous</button>
                    <button class="btn" data-on-click="nextSlide()">Next <i class="fas fa-arrow-right"></i></button>
                </div>
            </div>
        </div>
    </div>

    <!-- Slide 24: MCQ 4 -->
    <div class="slide" id="slide24">
        <div class="container">
            <div class="header">
                <h1><i class="fas fa-question-circle"></i> Quiz Question 4</h1>
                <p>Test Your Knowledge</p>
            </div>
            <div class="content">
                <h2 class="section-title">What is the epinephrine dose for pediatric cardiac arrest?</h2>
                <div class="quiz-options">
                    <button class="quiz-option" data-on-click="selectOption(4, 'A', this)">A. 1 mg every 3-5 minutes</button>
                    <button class="quiz-option" data-on-click="selectOption(4, 'B', this)">B. 0.01 mg/kg every 3-5
                        minutes</button>
                    <button class="quiz-option" data-on-click="selectOption(4, 'C', this)">C. 0.1 mg/kg every 3-5
                        minutes</button>
                    <button class="quiz-option" data-on-click="selectOption(4, 'D', this)">D. 10 mcg/kg every 3-5
                        minutes</button>
                </div>
                <div id="feedback-4" class="feedback hidden">
                    <p id="answer-text-4"></p>
                </div>
                <div class="nav-buttons">
                    <button class="btn btn-secondary" data-on-click="prevSlide()"><i class="fas fa-arrow-left"></i>
                        Previous</button>
                    <button class="btn" data-on-click="nextSlide()">Next <i class="fas fa-arrow-right"></i></button>
                </div>
            </div>
        </div>
    </div>

    <!-- Slide 25: MCQ 5 -->
    <div class="slide" id="slide25">
        <div class="container">
            <div class="header">
                <h1><i class="fas fa-question-circle"></i> Quiz Question 5</h1>
                <p>Test Your Knowledge</p>
            </div>
            <div class="content">
                <h2 class="section-title">What is the primary purpose of the Broselow tape?</h2>
                <div class="quiz-options">
                    <button class="quiz-option" data-on-click="selectOption(5, 'A', this)">A. Blood pressure
                        measurement</button>
                    <button class="quiz-option" data-on-click="selectOption(5, 'B', this)">B. Weight estimation for
                        dosing</button>
                    <button class="quiz-option" data-on-click="selectOption(5, 'C', this)">C. Temperature monitoring</button>
                    <button class="quiz-option" data-on-click="selectOption(5, 'D', this)">D. Pulse oximetry</button>
                </div>
                <div id="feedback-5" class="feedback hidden">
                    <p id="answer-text-5"></p>
                </div>
                <div class="nav-buttons">
                    <button class="btn btn-secondary" data-on-click="prevSlide()"><i class="fas fa-arrow-left"></i>
                        Previous</button>
                    <button class="btn" data-on-click="nextSlide()">Next <i class="fas fa-arrow-right"></i></button>
                </div>
            </div>
        </div>
    </div>


    <!-- Slide 26: Completion -->
    <div class="slide" id="slide26">
        <div class="container">
            <div class="header">
                <h1>Course Completed!</h1>
                <p>PediatricResuscitation - References & Final Assessment</p>
            </div>
            <div class="content">
                <h2 class="section-title">Key Guidelines and Studies</h2>
                <div class="grid grid-cols-2 gap-6 mb-8">
                    <div class="bg-blue-50 p-4 rounded-lg">
                        <h4 class="font-bold text-blue-800">Current PALS Guidance (2026 review)</h4>
                        <ul class="space-y-1 text-sm">
                            <li>• American Heart Association PALS course updated to the 2025 AHA Guidelines</li>
                            <li>• ILCOR Pediatric Life Support Consensus (2025)</li>
                            <li>• High-Quality CPR, Post-Arrest Care & Targeted Temperature Management</li>
                            <li>• Team Dynamics, Communication & Family-Centered Care</li>
                        </ul>
                    </div>
                    <div class="bg-green-50 p-4 rounded-lg">
                        <h4 class="font-bold text-green-800">Pediatric Assessment</h4>
                        <ul class="space-y-1 text-sm">
                            <li>• PAT Triangle</li>
                            <li>• Primary Assessment (ABCDE)</li>
                            <li>• Secondary Assessment (SAMPLE)</li>
                        </ul>
                    </div>
                </div>

                <div class="text-center">
                    <div class="bg-green-50 p-8 rounded-lg mb-6">
                        <i class="fas fa-trophy text-6xl text-green-600 mb-4"></i>
                        <h2 class="text-2xl font-bold text-green-800 mb-2">Congratulations!</h2>
                        <p class="text-lg text-green-700">You have successfully completed the Pediatric Resuscitation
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
                                <td style="padding:0.75rem; border-bottom:1px solid #e5e7eb; width:34%;"><strong>Airway or breathing failure</strong></td>
                                <td style="padding:0.75rem; border-bottom:1px solid #e5e7eb;">Support ventilation early and use age-appropriate equipment</td>
                            </tr>
                            <tr>
                                <td style="padding:0.75rem; border-bottom:1px solid #e5e7eb; width:34%;"><strong>Shock concern</strong></td>
                                <td style="padding:0.75rem; border-bottom:1px solid #e5e7eb;">Judge perfusion, capillary refill, and mental status before waiting for hypotension</td>
                            </tr>
                            <tr>
                                <td style="padding:0.75rem; border-bottom:1px solid #e5e7eb; width:34%;"><strong>Medication or fluid dosing</strong></td>
                                <td style="padding:0.75rem; border-bottom:1px solid #e5e7eb;">Dose by weight and verify calculations before administration</td>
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

    <script nonce="<?php echo $cspNonce; ?>">let currentSlide = 1;
        let slides;
        let totalSlides = 26;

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
            if (currentSlide < totalSlides) {
                showSlide(currentSlide + 1);
            }
        }

        function prevSlide() {
            if (window.EDU_SHELL_COURSE && typeof window.__EDU_SHELL_PREV_SLIDE === 'function') {
                window.__EDU_SHELL_PREV_SLIDE();
                return;
            }
            if (currentSlide > 1) showSlide(currentSlide - 1);
        }

        function selectOption(questionNumber, selectedAnswer, element) {
            const options = element.parentElement.querySelectorAll('.quiz-option');

            // Check if any option is already disabled (meaning question answered)
            for (let opt of options) {
                if (opt.classList.contains('disabled')) return;
            }

            // Disable all options immediately
            options.forEach(opt => opt.classList.add('disabled'));
            element.classList.add('selected');

            // Define correct answers
            const correctAnswers = {
                1: 'B', // Airway (Anterior/Cephalad)
                2: 'B', // Heart Rate (80-120)
                3: 'B', // Compression Ratio (15:2)
                4: 'B', // Epinephrine (0.01 mg/kg)
                5: 'B'  // Broselow (Weight estimation)
            };

            const isCorrect = selectedAnswer === correctAnswers[questionNumber];
            const feedbackDiv = document.getElementById(`feedback-${questionNumber}`);
            const answerText = document.getElementById(`answer-text-${questionNumber}`);

            if (isCorrect) {
                element.classList.add('correct');
                answerText.innerHTML = '<span class="text-green-600 font-bold">✓ Correct!</span> ' + getFeedbackText(questionNumber, true);
            } else {
                element.classList.add('incorrect');
                answerText.innerHTML = '<span class="text-red-600 font-bold">✗ Incorrect.</span> ' + getFeedbackText(questionNumber, false);

                // Highlight correct answer
                options.forEach(opt => {
                    const optionAction = opt.getAttribute('data-on-click') || '';
                    if (optionAction.includes(`'${correctAnswers[questionNumber]}'`)) {
                        opt.classList.add('correct');
                    }
                });
            }

            if (feedbackDiv) feedbackDiv.style.display = 'block';
        }

        function getFeedbackText(questionNumber, isCorrect) {
            const feedback = {
                1: {
                    correct: "The pediatric airway is more anterior and cephalad, making intubation more challenging.",
                    incorrect: "The pediatric airway is distinguished by being more anterior and cephalad."
                },
                2: {
                    correct: "The normal heart rate for a 5-year-old is typically 80-120 bpm.",
                    incorrect: "The normal heart rate for a 5-year-old is typically 80-120 bpm."
                },
                3: {
                    correct: "For 2-rescuer pediatric CPR, the ratio is 15:2.",
                    incorrect: "The correct compression-ventilation ratio for 2-rescuer pediatric CPR is 15:2."
                },
                4: {
                    correct: "The pediatric epinephrine dose is 0.01 mg/kg.",
                    incorrect: "The correct dose for pediatric epinephrine is 0.01 mg/kg."
                },
                5: {
                    correct: " The Broselow tape is used for weight estimation to determine appropriate drug dosing.",
                    incorrect: "The Broselow tape is primarily used for weight estimation."
                }
            };
            return feedback[questionNumber] ? feedback[questionNumber][isCorrect ? 'correct' : 'incorrect'] : '';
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

        function closeAuthorBox() {
            document.getElementById('author-box').style.display = 'none';
        }

        function showCopyrightInfo() {
            alert('© 2026 Emergency Medicine Education Platform\n\nAll content is for educational purposes only and is not intended as medical advice.\n\nCreated by AAliMD 🇸🇦\n\nReferences and guidelines cited are current as of 2026.');
        }

        // Initialize
        document.addEventListener('DOMContentLoaded', () => {
            slides = document.querySelectorAll('.slide');
            showSlide(1);
        });

        // Keyboard navigation and protection
        document.addEventListener('keydown', function (e) {
            if (window.EDU_SHELL_COURSE) {
                return;
            }
            if (e.target.tagName === 'INPUT' || e.target.tagName === 'TEXTAREA' || e.target.isContentEditable) return;

            if (e.key === 'ArrowRight' || e.key === 'ArrowDown') { e.preventDefault(); nextSlide(); }
            if (e.key === 'ArrowLeft' || e.key === 'ArrowUp') { e.preventDefault(); prevSlide(); }
            if (e.key === 'Home') { e.preventDefault(); showSlide(1); }
            if (e.key === 'End') { e.preventDefault(); showSlide(totalSlides); }

            if (e.ctrlKey || e.metaKey) {
                if (['c', 'C', 'u', 'U', 's', 'S'].includes(e.key)) {
                    e.preventDefault();
                    alert('Content protected.');
                }
            }
        });

        document.addEventListener('contextmenu', e => { e.preventDefault(); alert('Content protected.'); });
    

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
    <li style="margin:0.35rem 0;"><a href="https://cpr.heart.org/en/resuscitation-science/cpr-and-ecc-guidelines" target="_blank" rel="noopener noreferrer" style="color:#1d4ed8;text-decoration:underline;">2020/2025 AHA Pediatric Basic and Advanced Life Support guidelines</a></li>
    <li style="margin:0.35rem 0;"><a href="https://cpr.heart.org/en/resuscitation-science/cpr-and-ecc-guidelines/algorithms" target="_blank" rel="noopener noreferrer" style="color:#1d4ed8;text-decoration:underline;">PALS algorithms for pediatric shockable and nonshockable arrest</a></li>
    <li style="margin:0.35rem 0;"><a href="https://www.acep.org/patient-care/clinical-policies/" target="_blank" rel="noopener noreferrer" style="color:#1d4ed8;text-decoration:underline;">ACEP clinical policies and emergency care guidance</a></li>
    <li style="margin:0.35rem 0;"><a href="https://pubmed.ncbi.nlm.nih.gov/" target="_blank" rel="noopener noreferrer" style="color:#1d4ed8;text-decoration:underline;">PubMed clinical literature search starting point</a></li>
  </ul>
  <p style="font-size:0.75rem;color:#64748b;margin:0.75rem 0 0 0;">Evidence trail last reviewed: 2026-07 (portfolio quality pass). Educational content — not a substitute for clinical judgment.</p>
</section>

</body>

</html>
