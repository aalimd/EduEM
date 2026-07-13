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
$courseTitle = 'Trauma Assessment';
$courseSubtitle = 'Primary & Secondary Survey in Emergency Medicine';
$courseId = (int) ($course_id ?? 0);
$authorName = 'AAliMD';
$courseYear = '2026';
$totalSlides = 27;
$estimatedMinutes = 24;
$backToCoursesUrl = rtrim(getBasePath(), '/') . '/student/courses.php';
$backLinkLabel = 'Back to Courses';
$bookmarkConfig = buildLegacyCourseBookmarkConfig($courseId, 'TraumaAssessment');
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
            background: var(--primary);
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
            box-shadow: 0 6px 20px rgba(59, 130, 246, 0.4);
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
            background: linear-gradient(135deg, var(--success-dark), #047857);
            box-shadow: 0 12px 35px rgba(34, 197, 94, 0.6), 0 6px 15px rgba(0, 0, 0, 0.3);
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
        }

        .forum-btn:hover {
            background: var(--secondary);
            transform: scale(1.1);
            box-shadow: 0 4px 12px rgba(59, 130, 246, 0.4);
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

        .author-close-btn:hover {
            color: #374151;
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
            </div>
            <div class="content">
                <h2 class="section-title">Educational Objectives</h2>
                <p class="text-lg text-gray-600 mb-6">This course covers essential medical knowledge for trauma
                    assessment. By the end of this course, you will be able to:</p>
                <div class="icon-container">
                    <div class="icon-card">
                        <i class="fas fa-brain text-blue-500"></i>
                        <h3 class="font-bold text-xl mb-2">Understand Key Concepts</h3>
                        <p>Master the fundamental principles of trauma assessment</p>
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
                <h2 class="section-title">ATLS Principles & Initial Assessment</h2>
                <p class="text-lg text-gray-600 mb-6">Trauma assessment follows modern ATLS principles with hemorrhage
                    control prioritized up front and a systematic xABCDE evaluation to identify life-threatening injuries.</p>

                <div class="grid-2">
                    <div class="card">
                        <h3 style="font-weight: 700; color: var(--primary-dark); margin-bottom: 1rem;">
                            <i class="fas fa-clock" style="color: var(--primary);"></i> Primary Survey (xABCDE)
                        </h3>
                        <ul class="space-y-3" style="list-style: none; padding: 0;">
                            <li>• <strong>x:</strong> Exsanguinating external hemorrhage first</li>
                            <li>• <strong>Airway:</strong> Maintain patency, C-spine control</li>
                            <li>• <strong>Breathing:</strong> Assess ventilation, treat pneumothorax</li>
                            <li>• <strong>Circulation:</strong> Control hemorrhage, IV access</li>
                            <li>• <strong>Disability:</strong> Neurological assessment (GCS)</li>
                            <li>• <strong>Exposure:</strong> Complete examination, prevent hypothermia</li>
                        </ul>
                    </div>
                    <div class="card">
                        <h3 style="font-weight: 700; color: var(--secondary-dark); margin-bottom: 1rem;">
                            <i class="fas fa-search-plus" style="color: var(--secondary);"></i> Secondary Survey
                        </h3>
                        <ul class="space-y-3" style="list-style: none; padding: 0;">
                            <li>• <strong>Head-to-toe examination</strong></li>
                            <li>• <strong>Detailed history</strong> (AMPLE)</li>
                            <li>• <strong>Diagnostic studies</strong> (X-rays, CT, ultrasound)</li>
                            <li>• <strong>Re-evaluation</strong> of ABCDEs</li>
                            <li>• <strong>Definitive care</strong> planning</li>
                        </ul>
                    </div>
                </div>

                <div class="highlight-box">
                    <h4 style="font-weight: 700; margin-bottom: 0.5rem;">
                        <i class="fas fa-star" style="color: var(--warning);"></i> Golden Hour
                    </h4>
                    <p style="margin: 0;">The "golden hour" emphasizes rapid assessment and intervention within the
                        first hour after trauma. Timely identification and treatment of life-threatening injuries
                        improves outcomes.</p>
                </div>
                <div class="nav-buttons">
                    <button class="btn btn-secondary" data-on-click="prevSlide()"><i class="fas fa-arrow-left"></i>
                        Previous</button>
                    <button class="btn" data-on-click="nextSlide()">Next <i class="fas fa-arrow-right"></i></button>
                </div>
            </div>
        </div>
    </div>

    <!-- =====================================================
         SLIDE 3: AIRWAY MANAGEMENT
         ===================================================== -->
    <div class="slide" id="slide3">
        <div class="container">
            <div class="header">
                <h1><i class="fas fa-lungs"></i> Airway Management</h1>
                <p>Securing the Airway in Trauma</p>
            </div>
            <div class="content">
                <h2 class="section-title">Airway Assessment & Control</h2>

                <div class="grid-2">
                    <div class="card">
                        <h3 style="font-weight: 700; color: var(--primary-dark); margin-bottom: 1rem;">
                            <i class="fas fa-exclamation-triangle" style="color: var(--danger);"></i> Airway Threats
                        </h3>
                        <ul class="space-y-3" style="list-style: none; padding: 0;">
                            <li>• <strong>Facial trauma:</strong> Maxillofacial injuries</li>
                            <li>• <strong>Blood/clots:</strong> Oropharyngeal bleeding</li>
                            <li>• <strong>Swelling:</strong> Angioedema, burns</li>
                            <li>• <strong>Foreign bodies:</strong> Teeth, dentures</li>
                            <li>• <strong>C-spine injury:</strong> Maintain alignment</li>
                        </ul>
                    </div>
                    <div class="card">
                        <h3 style="font-weight: 700; color: var(--secondary-dark); margin-bottom: 1rem;">
                            <i class="fas fa-tools" style="color: var(--secondary);"></i> Airway Techniques
                        </h3>
                        <ul class="space-y-3" style="list-style: none; padding: 0;">
                            <li>• <strong>Basic maneuvers:</strong> Jaw thrust preferred if C-spine injury suspected;
                                use chin lift only if needed to oxygenate/ventilate</li>
                            <li>• <strong>Supraglottic devices:</strong> LMA, iGel</li>
                            <li>• <strong>Endotracheal intubation:</strong> Definitive airway</li>
                            <li>• <strong>Cricothyrotomy:</strong> Surgical airway</li>
                            <li>• <strong>Rapid sequence intubation:</strong> RSI</li>
                        </ul>
                    </div>
                </div>

                <div class="highlight-box">
                    <h4 style="font-weight: 700; margin-bottom: 0.5rem;">
                        <i class="fas fa-star" style="color: var(--warning);"></i> Difficult Airway
                    </h4>
                    <p style="margin: 0;">Anticipate difficult airways in trauma patients. Always prepare for "can't
                        intubate, can't oxygenate" scenario. Surgical cricothyrotomy is the definitive rescue technique.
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

    <!-- =====================================================
         SLIDE 4: SHOCK & HEMORRHAGE CONTROL
         ===================================================== -->
    <div class="slide" id="slide4">
        <div class="container">
            <div class="header">
                <h1><i class="fas fa-tint"></i> Shock & Hemorrhage Control</h1>
                <p>Circulatory Management in Trauma</p>
            </div>
            <div class="content">
                <h2 class="section-title">Hemorrhagic Shock Recognition</h2>

                <div class="grid-2">
                    <div class="card">
                        <h3 style="font-weight: 700; color: var(--primary-dark); margin-bottom: 1rem;">
                            <i class="fas fa-heartbeat" style="color: var(--primary);"></i> Shock Classification
                        </h3>
                        <ul class="space-y-3" style="list-style: none; padding: 0;">
                            <li>• <strong>Class I:</strong>
                                &lt;15% blood loss, minimal symptoms</li>
                            <li>• <strong>Class II:</strong> 15-30% loss, tachycardia, anxiety</li>
                            <li>• <strong>Class III:</strong> 30-40% loss, hypotension, confusion</li>
                            <li>• <strong>Class IV:</strong> >40% loss, profound shock, near arrest</li>
                        </ul>
                    </div>
                    <div class="card">
                        <h3 style="font-weight: 700; color: var(--secondary-dark); margin-bottom: 1rem;">
                            <i class="fas fa-band-aid" style="color: var(--secondary);"></i> Hemorrhage Control
                        </h3>
                        <ul class="space-y-3" style="list-style: none; padding: 0;">
                            <li>• <strong>Direct pressure:</strong> Primary method</li>
                            <li>• <strong>Tourniquets:</strong> Extremity bleeding</li>
                            <li>• <strong>Hemostatic agents:</strong> Combat gauze, QuikClot</li>
                            <li>• <strong>Packing:</strong> Junctional wounds</li>
                            <li>• <strong>REBOA:</strong> Aortic occlusion</li>
                        </ul>
                    </div>
                </div>

                <div class="highlight-box">
                    <h4 style="font-weight: 700; margin-bottom: 0.5rem;">
                        <i class="fas fa-star" style="color: var(--warning);"></i> Massive Transfusion
                    </h4>
                    <p style="margin: 0;">Activate massive transfusion early for predicted major hemorrhage, ongoing
                        uncontrolled bleeding, or roughly >4 units PRBCs in 1 hour with continued need. Use balanced
                        blood products or whole blood according to the local trauma protocol.</p>
                </div>

                <div class="nav-buttons">
                    <button class="btn btn-secondary" data-on-click="prevSlide()"><i class="fas fa-arrow-left"></i>
                        Previous</button>
                    <button class="btn" data-on-click="nextSlide()">Next <i class="fas fa-arrow-right"></i></button>
                </div>
            </div>
        </div>
    </div>

    <!-- =====================================================
         SLIDE 5: HEAD & NECK TRAUMA
         ===================================================== -->
    <div class="slide" id="slide5">
        <div class="container">
            <div class="header">
                <h1><i class="fas fa-brain"></i> Head & Neck Trauma</h1>
                <p>Assessment of Cranial & Cervical Injuries</p>
            </div>
            <div class="content">
                <h2 class="section-title">Neurological Assessment</h2>

                <div class="grid-2">
                    <div class="card">
                        <h3 style="font-weight: 700; color: var(--primary-dark); margin-bottom: 1rem;">
                            <i class="fas fa-eye" style="color: var(--primary);"></i> Glasgow Coma Scale
                        </h3>
                        <ul class="space-y-3" style="list-style: none; padding: 0;">
                            <li>• <strong>Eye opening:</strong> 1-4 points</li>
                            <li>• <strong>Verbal response:</strong> 1-5 points</li>
                            <li>• <strong>Motor response:</strong> 1-6 points</li>
                            <li>• <strong>Total score:</strong> 3-15</li>
                            <li>• <strong>Severe TBI:</strong> GCS ≤8</li>
                        </ul>
                    </div>
                    <div class="card">
                        <h3 style="font-weight: 700; color: var(--secondary-dark); margin-bottom: 1rem;">
                            <i class="fas fa-spine" style="color: var(--secondary);"></i> C-Spine Assessment
                        </h3>
                        <ul class="space-y-3" style="list-style: none; padding: 0;">
                            <li>• <strong>NEXUS criteria</strong> for clearance</li>
                            <li>• <strong>Canadian C-spine rule</strong></li>
                            <li>• <strong>Imaging:</strong> CT vs plain films</li>
                            <li>• <strong>Collar maintenance</strong> until cleared</li>
                            <li>• <strong>Log-roll technique</strong></li>
                        </ul>
                    </div>
                </div>

                <div class="highlight-box">
                    <h4 style="font-weight: 700; margin-bottom: 0.5rem;">
                        <i class="fas fa-star" style="color: var(--warning);"></i> Traumatic Brain Injury
                    </h4>
                    <p style="margin: 0;">TBI is a major cause of trauma mortality. Hyperventilation should be avoided
                        in the absence of herniation signs. Maintain CPP 60-70 mmHg and ICP &lt;20-25 mmHg.</p>
                </div>

                <div class="nav-buttons">
                    <button class="btn btn-secondary" data-on-click="prevSlide()"><i class="fas fa-arrow-left"></i>
                        Previous</button>
                    <button class="btn" data-on-click="nextSlide()">Next <i class="fas fa-arrow-right"></i></button>
                </div>
            </div>
        </div>
    </div>

    <!-- =====================================================
         SLIDE 6: CHEST TRAUMA
         ===================================================== -->
    <div class="slide" id="slide6">
        <div class="container">
            <div class="header">
                <h1><i class="fas fa-heart"></i> Chest Trauma</h1>
                <p>Thoracic Injuries & Management</p>
            </div>
            <div class="content">
                <h2 class="section-title">Chest Wall & Pulmonary Injuries</h2>

                <div class="grid-3">
                    <div class="card">
                        <h3 style="font-weight: 700; color: var(--primary-dark); margin-bottom: 1rem;">
                            <i class="fas fa-bone" style="color: var(--primary);"></i> Chest Wall
                        </h3>
                        <ul class="space-y-2" style="list-style: none; padding: 0;">
                            <li>• <strong>Rib fractures</strong></li>
                            <li>• <strong>Flail chest</strong></li>
                            <li>• <strong>Sternal fracture</strong></li>
                            <li>• <strong>Clavicle fracture</strong></li>
                        </ul>
                    </div>
                    <div class="card">
                        <h3 style="font-weight: 700; color: var(--secondary-dark); margin-bottom: 1rem;">
                            <i class="fas fa-lungs" style="color: var(--secondary);"></i> Pulmonary
                        </h3>
                        <ul class="space-y-2" style="list-style: none; padding: 0;">
                            <li>• <strong>Pneumothorax</strong></li>
                            <li>• <strong>Hemothorax</strong></li>
                            <li>• <strong>Pulmonary contusion</strong></li>
                            <li>• <strong>Tracheobronchial injury</strong></li>
                        </ul>
                    </div>
                    <div class="card">
                        <h3 style="font-weight: 700; color: var(--accent); margin-bottom: 1rem;">
                            <i class="fas fa-heart" style="color: var(--accent);"></i> Cardiac
                        </h3>
                        <ul class="space-y-2" style="list-style: none; padding: 0;">
                            <li>• <strong>Cardiac tamponade</strong></li>
                            <li>• <strong>Cardiac contusion</strong></li>
                            <li>• <strong>Myocardial rupture</strong></li>
                            <li>• <strong>Great vessel injury</strong></li>
                        </ul>
                    </div>
                </div>

                <div class="highlight-box">
                    <h4 style="font-weight: 700; margin-bottom: 0.5rem;">
                        <i class="fas fa-star" style="color: var(--warning);"></i> Tension Pneumothorax
                    </h4>
                    <p style="margin: 0;">Classic signs: Hypotension, absent breath sounds, severe respiratory distress,
                        and obstructive shock. Immediate decompression is lifesaving; definitive chest drainage should
                        follow without delay.</p>
                </div>

                <div class="nav-buttons">
                    <button class="btn btn-secondary" data-on-click="prevSlide()"><i class="fas fa-arrow-left"></i>
                        Previous</button>
                    <button class="btn" data-on-click="nextSlide()">Next <i class="fas fa-arrow-right"></i></button>
                </div>
            </div>
        </div>
    </div>

    <!-- =====================================================
         SLIDE 7: ABDOMINAL TRAUMA
         ===================================================== -->
    <div class="slide" id="slide7">
        <div class="container">
            <div class="header">
                <h1><i class="fas fa-user-injured"></i> Abdominal Trauma</h1>
                <p>Intra-abdominal Injuries</p>
            </div>
            <div class="content">
                <h2 class="section-title">Assessment & Diagnosis</h2>

                <div class="grid-2">
                    <div class="card">
                        <h3 style="font-weight: 700; color: var(--primary-dark); margin-bottom: 1rem;">
                            <i class="fas fa-search" style="color: var(--primary);"></i> Physical Examination
                        </h3>
                        <ul class="space-y-3" style="list-style: none; padding: 0;">
                            <li>• <strong>Seatbelt sign:</strong> High suspicion for injury</li>
                            <li>• <strong>Abdominal tenderness</strong></li>
                            <li>• <strong>Guarding/rigidity</strong></li>
                            <li>• <strong>Pelvic instability</strong></li>
                            <li>• <strong>Rectal/genital exam</strong></li>
                        </ul>
                    </div>
                    <div class="card">
                        <h3 style="font-weight: 700; color: var(--secondary-dark); margin-bottom: 1rem;">
                            <i class="fas fa-ultrasound" style="color: var(--secondary);"></i> Diagnostic Imaging
                        </h3>
                        <ul class="space-y-3" style="list-style: none; padding: 0;">
                            <li>• <strong>FAST/eFAST:</strong> Rapid free-fluid and thoracic screening</li>
                            <li>• <strong>CT abdomen/pelvis:</strong> Definitive imaging in stable patients</li>
                            <li>• <strong>DPL:</strong> Rare fallback when ultrasound/CT are unavailable or equivocal</li>
                            <li>• <strong>Serial exams:</strong> For equivocal cases</li>
                            <li>• <strong>Laboratory studies:</strong> Amylase, lactate</li>
                        </ul>
                    </div>
                </div>

                <div class="highlight-box">
                    <h4 style="font-weight: 700; margin-bottom: 0.5rem;">
                        <i class="fas fa-star" style="color: var(--warning);"></i> Damage Control Surgery
                    </h4>
                    <p style="margin: 0;">For unstable patients with abdominal trauma, damage control laparotomy
                        prioritizes hemorrhage control over definitive repair. Temporary closure allows for
                        resuscitation in ICU.</p>
                </div>

                <div class="nav-buttons">
                    <button class="btn btn-secondary" data-on-click="prevSlide()"><i class="fas fa-arrow-left"></i>
                        Previous</button>
                    <button class="btn" data-on-click="nextSlide()">Next <i class="fas fa-arrow-right"></i></button>
                </div>
            </div>
        </div>
    </div>

    <!-- =====================================================
         SLIDE 8: EXTREMITY & MUSCULOSKELETAL TRAUMA
         ===================================================== -->
    <div class="slide" id="slide8">
        <div class="container">
            <div class="header">
                <h1><i class="fas fa-bone"></i> Extremity Trauma</h1>
                <p>Musculoskeletal Injuries</p>
            </div>
            <div class="content">
                <h2 class="section-title">Assessment & Management</h2>

                <div class="grid-2">
                    <div class="card">
                        <h3 style="font-weight: 700; color: var(--primary-dark); margin-bottom: 1rem;">
                            <i class="fas fa-stethoscope" style="color: var(--primary);"></i> Initial Assessment
                        </h3>
                        <ul class="space-y-3" style="list-style: none; padding: 0;">
                            <li>• <strong>Neurovascular status:</strong> Sensation, motor, pulses</li>
                            <li>• <strong>Deformity/crepitus</strong></li>
                            <li>• <strong>Open fractures:</strong> High infection risk</li>
                            <li>• <strong>Compartment syndrome:</strong> 5 P's</li>
                            <li>• <strong>Joint stability</strong></li>
                        </ul>
                    </div>
                    <div class="card">
                        <h3 style="font-weight: 700; color: var(--secondary-dark); margin-bottom: 1rem;">
                            <i class="fas fa-tools" style="color: var(--secondary);"></i> Initial Management
                        </h3>
                        <ul class="space-y-3" style="list-style: none; padding: 0;">
                            <li>• <strong>Immobilization:</strong> Splints, traction</li>
                            <li>• <strong>Traction splints:</strong> Femoral fractures</li>
                            <li>• <strong>Reduction:</strong> Dislocated joints</li>
                            <li>• <strong>Antibiotics:</strong> Open fractures</li>
                            <li>• <strong>Pain control</strong></li>
                        </ul>
                    </div>
                </div>

                <div class="highlight-box">
                    <h4 style="font-weight: 700; margin-bottom: 0.5rem;">
                        <i class="fas fa-star" style="color: var(--warning);"></i> Compartment Syndrome
                    </h4>
                    <p style="margin: 0;">Compartment syndrome is a surgical emergency. Signs include pain out of
                        proportion, pallor, paresthesia, paralysis, and pulselessness. Requires immediate fasciotomy.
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

    <!-- =====================================================
         SLIDE 9: PEDIATRIC TRAUMA
         ===================================================== -->
    <div class="slide" id="slide9">
        <div class="container">
            <div class="header">
                <h1><i class="fas fa-child"></i> Pediatric Trauma</h1>
                <p>Special Considerations in Children</p>
            </div>
            <div class="content">
                <h2 class="section-title">Age-Specific Assessment</h2>

                <div class="grid-2">
                    <div class="card">
                        <h3 style="font-weight: 700; color: var(--primary-dark); margin-bottom: 1rem;">
                            <i class="fas fa-baby" style="color: var(--primary);"></i> Anatomical Differences
                        </h3>
                        <ul class="space-y-3" style="list-style: none; padding: 0;">
                            <li>• <strong>Larger head:</strong> Higher TBI risk</li>
                            <li>• <strong>Flexible skeleton:</strong> Internal injuries</li>
                            <li>• <strong>Higher metabolic rate</strong></li>
                            <li>• <strong>Immature immune system</strong></li>
                            <li>• <strong>Different vital signs</strong></li>
                        </ul>
                    </div>
                    <div class="card">
                        <h3 style="font-weight: 700; color: var(--secondary-dark); margin-bottom: 1rem;">
                            <i class="fas fa-thermometer-half" style="color: var(--secondary);"></i> Assessment
                            Challenges
                        </h3>
                        <ul class="space-y-3" style="list-style: none; padding: 0;">
                            <li>• <strong>Communication barriers</strong></li>
                            <li>• <strong>Fear and anxiety</strong></li>
                            <li>• <strong>Family presence</strong></li>
                            <li>• <strong>Age-appropriate explanations</strong></li>
                            <li>• <strong>Pain assessment scales</strong></li>
                        </ul>
                    </div>
                </div>

                <div class="highlight-box">
                    <h4 style="font-weight: 700; margin-bottom: 0.5rem;">
                        <i class="fas fa-star" style="color: var(--warning);"></i> Pediatric Trauma Score
                    </h4>
                    <p style="margin: 0;">Pediatric trauma requires specialized care. Children have better outcomes than
                        adults with similar injuries but deteriorate rapidly when decompensated.</p>
                </div>

                <div class="nav-buttons">
                    <button class="btn btn-secondary" data-on-click="prevSlide()"><i class="fas fa-arrow-left"></i>
                        Previous</button>
                    <button class="btn" data-on-click="nextSlide()">Next <i class="fas fa-arrow-right"></i></button>
                </div>
            </div>
        </div>
    </div>

    <!-- =====================================================
         SLIDE 10: AIRWAY MANAGEMENT
         ===================================================== -->
    <div class="slide" id="slide10">
        <div class="container">
            <div class="header">
                <h1><i class="fas fa-lungs"></i> Airway Management</h1>
                <p>Priority One in Trauma</p>
            </div>
            <div class="content">
                <h2 class="section-title">Securing the Airway</h2>

                <div class="grid-2">
                    <div class="card">
                        <h3 style="font-weight: 700; color: var(--primary-dark); margin-bottom: 1rem;">
                            <i class="fas fa-stethoscope" style="color: var(--primary);"></i> Initial Assessment
                        </h3>
                        <ul class="space-y-3" style="list-style: none; padding: 0;">
                            <li>• <strong>Patent airway?</strong> Look, listen, feel</li>
                            <li>• <strong>Breathing adequate?</strong> Rate, depth, symmetry</li>
                            <li>• <strong>Cervical spine protection</strong></li>
                            <li>• <strong>Airway obstruction signs</strong></li>
                            <li>• <strong>Gag reflex present?</strong></li>
                        </ul>
                    </div>
                    <div class="card">
                        <h3 style="font-weight: 700; color: var(--secondary-dark); margin-bottom: 1rem;">
                            <i class="fas fa-procedures" style="color: var(--secondary);"></i> Basic Maneuvers
                        </h3>
                        <ul class="space-y-3" style="list-style: none; padding: 0;">
                            <li>• <strong>Jaw thrust</strong> (preferred with C-spine concern)</li>
                            <li>• <strong>Head tilt-chin lift</strong> (no C-spine injury)</li>
                            <li>• <strong>Oropharyngeal airway</strong></li>
                            <li>• <strong>Nasopharyngeal airway</strong></li>
                            <li>• <strong>Suction</strong> as needed</li>
                        </ul>
                    </div>
                </div>

                <div class="highlight-box">
                    <h4 style="font-weight: 700; margin-bottom: 0.5rem;">
                        <i class="fas fa-star" style="color: var(--warning);"></i> Definitive Airway
                    </h4>
                    <p style="margin: 0;">Indications for definitive airway: Inability to maintain airway, inadequate
                        ventilation, severe head injury (GCS &lt;8), shock, or anticipated deterioration.</p>
                </div>

                <div class="nav-buttons">
                    <button class="btn btn-secondary" data-on-click="prevSlide()"><i class="fas fa-arrow-left"></i>
                        Previous</button>
                    <button class="btn" data-on-click="nextSlide()">Next <i class="fas fa-arrow-right"></i></button>
                </div>
            </div>
        </div>
    </div>

    <!-- =====================================================
         SLIDE 11: BREATHING ASSESSMENT
         ===================================================== -->
    <div class="slide" id="slide11">
        <div class="container">
            <div class="header">
                <h1><i class="fas fa-wind"></i> Breathing Assessment</h1>
                <p>Life-Threatening Thoracic Injuries</p>
            </div>
            <div class="content">
                <h2 class="section-title">Thoracic Trauma Evaluation</h2>

                <div class="grid-3">
                    <div class="card">
                        <h3 style="font-weight: 700; color: var(--danger); margin-bottom: 1rem;">
                            <i class="fas fa-exclamation-triangle" style="color: var(--danger);"></i> Tension
                            Pneumothorax
                        </h3>
                        <ul class="space-y-2" style="list-style: none; padding: 0;">
                            <li>• <strong>Absent breath sounds</strong></li>
                            <li>• <strong>Tracheal deviation</strong></li>
                            <li>• <strong>Distended neck veins</strong></li>
                            <li>• <strong>Hypotension</strong></li>
                            <li>• <strong>Needle decompression</strong></li>
                        </ul>
                    </div>
                    <div class="card">
                        <h3 style="font-weight: 700; color: var(--danger); margin-bottom: 1rem;">
                            <i class="fas fa-lungs" style="color: var(--danger);"></i> Open Pneumothorax
                        </h3>
                        <ul class="space-y-2" style="list-style: none; padding: 0;">
                            <li>• <strong>Sucking chest wound</strong></li>
                            <li>• <strong>Occlusive dressing</strong></li>
                            <li>• <strong>Three-sided seal</strong></li>
                            <li>• <strong>Chest tube placement</strong></li>
                            <li>• <strong>Monitor for tension</strong></li>
                        </ul>
                    </div>
                    <div class="card">
                        <h3 style="font-weight: 700; color: var(--primary-dark); margin-bottom: 1rem;">
                            <i class="fas fa-heartbeat" style="color: var(--primary);"></i> Hemothorax
                        </h3>
                        <ul class="space-y-2" style="list-style: none; padding: 0;">
                            <li>• <strong>Dull percussion</strong></li>
                            <li>• <strong>Absent breath sounds</strong></li>
                            <li>• <strong>Hypovolemic shock</strong></li>
                            <li>• <strong>Chest tube drainage</strong></li>
                            <li>• <strong>Autotransfusion</strong></li>
                        </ul>
                    </div>
                </div>

                <div class="highlight-box">
                    <h4 style="font-weight: 700; margin-bottom: 0.5rem;">
                        <i class="fas fa-star" style="color: var(--warning);"></i> Flail Chest
                    </h4>
                    <p style="margin: 0;">Multiple rib fractures causing paradoxical chest wall movement. Associated
                        with pulmonary contusion and hypoxia. Requires pain control and ventilatory support.</p>
                </div>

                <div class="nav-buttons">
                    <button class="btn btn-secondary" data-on-click="prevSlide()"><i class="fas fa-arrow-left"></i>
                        Previous</button>
                    <button class="btn" data-on-click="nextSlide()">Next <i class="fas fa-arrow-right"></i></button>
                </div>
            </div>
        </div>
    </div>

    <!-- =====================================================
         SLIDE 12: CIRCULATION & HEMORRHAGE CONTROL
         ===================================================== -->
    <div class="slide" id="slide12">
        <div class="container">
            <div class="header">
                <h1><i class="fas fa-tint"></i> Circulation & Hemorrhage</h1>
                <p>Hemorrhagic Shock Management</p>
            </div>
            <div class="content">
                <h2 class="section-title">Bleeding Control Priorities</h2>

                <div class="grid-2">
                    <div class="card">
                        <h3 style="font-weight: 700; color: var(--danger); margin-bottom: 1rem;">
                            <i class="fas fa-ambulance" style="color: var(--danger);"></i> Direct Pressure
                        </h3>
                        <ul class="space-y-3" style="list-style: none; padding: 0;">
                            <li>• <strong>Apply firm pressure</strong></li>
                            <li>• <strong>Elevate injured area</strong></li>
                            <li>• <strong>Use pressure points</strong></li>
                            <li>• <strong>Tourniquet if needed</strong></li>
                            <li>• <strong>Hemostatic agents</strong></li>
                        </ul>
                    </div>
                    <div class="card">
                        <h3 style="font-weight: 700; color: var(--primary-dark); margin-bottom: 1rem;">
                            <i class="fas fa-syringe" style="color: var(--primary);"></i> Fluid Resuscitation
                        </h3>
                        <ul class="space-y-3" style="list-style: none; padding: 0;">
                            <li>• <strong>Two large bore IVs</strong></li>
                            <li>• <strong>Activate MTP early</strong> when ongoing hemorrhage is suspected</li>
                            <li>• <strong>Limit crystalloids</strong> and transition rapidly to blood products</li>
                            <li>• <strong>Permissive hypotension</strong> unless TBI or another contraindication exists</li>
                            <li>• <strong>Pelvic binder / tourniquet / hemostatic control</strong> as indicated</li>
                            <li>• <strong>Monitor response</strong></li>
                        </ul>
                    </div>
                </div>

                <div class="highlight-box">
                    <h4 style="font-weight: 700; margin-bottom: 0.5rem;">
                        <i class="fas fa-star" style="color: var(--warning);"></i> Tourniquet Use
                    </h4>
                    <p style="margin: 0;">Apply proximal to wound on extremities. Tighten until bleeding stops. Mark
                        time of application on patient's forehead. Do not remove until definitive care available.</p>
                </div>

                <div class="nav-buttons">
                    <button class="btn btn-secondary" data-on-click="prevSlide()"><i class="fas fa-arrow-left"></i>
                        Previous</button>
                    <button class="btn" data-on-click="nextSlide()">Next <i class="fas fa-arrow-right"></i></button>
                </div>
            </div>
        </div>
    </div>

    <!-- =====================================================
         SLIDE 13: HEAD INJURIES
         ===================================================== -->
    <div class="slide" id="slide13">
        <div class="container">
            <div class="header">
                <h1><i class="fas fa-brain"></i> Head Injuries</h1>
                <p>Traumatic Brain Injury Management</p>
            </div>
            <div class="content">
                <h2 class="section-title">TBI Assessment & Management</h2>

                <div class="grid-3">
                    <div class="card">
                        <h3 style="font-weight: 700; color: var(--primary-dark); margin-bottom: 1rem;">
                            <i class="fas fa-eye" style="color: var(--primary);"></i> GCS Assessment
                        </h3>
                        <ul class="space-y-2" style="list-style: none; padding: 0;">
                            <li>• <strong>Eye opening (1-4)</strong></li>
                            <li>• <strong>Verbal response (1-5)</strong></li>
                            <li>• <strong>Motor response (1-6)</strong></li>
                            <li>• <strong>Total score (3-15)</strong></li>
                            <li>• <strong>Serial assessments</strong></li>
                        </ul>
                    </div>
                    <div class="card">
                        <h3 style="font-weight: 700; color: var(--secondary-dark); margin-bottom: 1rem;">
                            <i class="fas fa-skull-crossbones" style="color: var(--secondary);"></i> Severe TBI (GCS
                            3-8)
                        </h3>
                        <ul class="space-y-2" style="list-style: none; padding: 0;">
                            <li>• <strong>Airway protection</strong></li>
                            <li>• <strong>Hypoxia prevention</strong></li>
                            <li>• <strong>ICP management</strong></li>
                            <li>• <strong>Sedation/analgesia</strong></li>
                            <li>• <strong>Neuro checks q15-30min</strong></li>
                        </ul>
                    </div>
                    <div class="card">
                        <h3 style="font-weight: 700; color: var(--accent); margin-bottom: 1rem;">
                            <i class="fas fa-user-md" style="color: var(--accent);"></i> Mild TBI (GCS 13-15)
                        </h3>
                        <ul class="space-y-2" style="list-style: none; padding: 0;">
                            <li>• <strong>Observation period</strong></li>
                            <li>• <strong>CT if indicated</strong></li>
                            <li>• <strong>Concussion protocol</strong></li>
                            <li>• <strong>Discharge instructions</strong></li>
                            <li>• <strong>Follow-up care</strong></li>
                        </ul>
                    </div>
                </div>

                <div class="highlight-box">
                    <h4 style="font-weight: 700; margin-bottom: 0.5rem;">
                        <i class="fas fa-star" style="color: var(--warning);"></i> Skull Fractures
                    </h4>
                    <p style="margin: 0;">Basilar skull fractures may present with Battle's sign (mastoid bruising),
                        raccoon eyes, CSF otorrhea/rhinorrhea, or hemotympanum. Always suspect cervical spine injury.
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

    <!-- =====================================================
         SLIDE 14: SPINAL INJURIES
         ===================================================== -->
    <div class="slide" id="slide14">
        <div class="container">
            <div class="header">
                <h1><i class="fas fa-spine"></i> Spinal Injuries</h1>
                <p>Cervical Spine & Spinal Cord Trauma</p>
            </div>
            <div class="content">
                <h2 class="section-title">Spinal Trauma Management</h2>

                <div class="grid-2">
                    <div class="card">
                        <h3 style="font-weight: 700; color: var(--danger); margin-bottom: 1rem;">
                            <i class="fas fa-exclamation-triangle" style="color: var(--danger);"></i> Spinal Motion
                            Restriction
                        </h3>
                        <ul class="space-y-3" style="list-style: none; padding: 0;">
                            <li>• <strong>Manual stabilization</strong></li>
                            <li>• <strong>Hard collar application</strong></li>
                            <li>• <strong>Spine board with padding</strong></li>
                            <li>• <strong>Log roll technique</strong></li>
                            <li>• <strong>Jaw thrust for airway</strong></li>
                        </ul>
                    </div>
                    <div class="card">
                        <h3 style="font-weight: 700; color: var(--primary-dark); margin-bottom: 1rem;">
                            <i class="fas fa-search" style="color: var(--primary);"></i> Neurological Assessment
                        </h3>
                        <ul class="space-y-3" style="list-style: none; padding: 0;">
                            <li>• <strong>Motor function testing</strong></li>
                            <li>• <strong>Sensory level determination</strong></li>
                            <li>• <strong>Rectal tone assessment</strong></li>
                            <li>• <strong>ASIA impairment scale</strong></li>
                            <li>• <strong>Serial examinations</strong></li>
                        </ul>
                    </div>
                </div>

                <div class="highlight-box">
                    <h4 style="font-weight: 700; margin-bottom: 0.5rem;">
                        <i class="fas fa-star" style="color: var(--warning);"></i> SCIWORA
                    </h4>
                    <p style="margin: 0;">Spinal Cord Injury Without Radiographic Abnormality. Common in children due to
                        ligamentous laxity and spinal cord stretching. Requires MRI evaluation.</p>
                </div>

                <div class="nav-buttons">
                    <button class="btn btn-secondary" data-on-click="prevSlide()"><i class="fas fa-arrow-left"></i>
                        Previous</button>
                    <button class="btn" data-on-click="nextSlide()">Next <i class="fas fa-arrow-right"></i></button>
                </div>
            </div>
        </div>
    </div>

    <!-- =====================================================
         SLIDE 15: ABDOMINAL TRAUMA
         ===================================================== -->
    <div class="slide" id="slide15">
        <div class="container">
            <div class="header">
                <h1><i class="fas fa-stomach"></i> Abdominal Trauma</h1>
                <p>Blunt & Penetrating Injuries</p>
            </div>
            <div class="content">
                <h2 class="section-title">Intra-Abdominal Injuries</h2>

                <div class="grid-3">
                    <div class="card">
                        <h3 style="font-weight: 700; color: var(--primary-dark); margin-bottom: 1rem;">
                            <i class="fas fa-car" style="color: var(--primary);"></i> Blunt Trauma
                        </h3>
                        <ul class="space-y-2" style="list-style: none; padding: 0;">
                            <li>• <strong>Liver laceration</strong></li>
                            <li>• <strong>Spleen rupture</strong></li>
                            <li>• <strong>Bowel perforation</strong></li>
                            <li>• <strong>Pancreatic injury</strong></li>
                            <li>• <strong>Seat belt sign</strong></li>
                        </ul>
                    </div>
                    <div class="card">
                        <h3 style="font-weight: 700; color: var(--secondary-dark); margin-bottom: 1rem;">
                            <i class="fas fa-crosshairs" style="color: var(--secondary);"></i> Penetrating Trauma
                        </h3>
                        <ul class="space-y-2" style="list-style: none; padding: 0;">
                            <li>• <strong>Gunshot wounds</strong></li>
                            <li>• <strong>Stab wounds</strong></li>
                            <li>• <strong>Trajectory assessment</strong></li>
                            <li>• <strong>Hollow viscus injury</strong></li>
                            <li>• <strong>Vascular injury</strong></li>
                        </ul>
                    </div>
                    <div class="card">
                        <h3 style="font-weight: 700; color: var(--accent); margin-bottom: 1rem;">
                            <i class="fas fa-vial" style="color: var(--accent);"></i> Diagnostic Tools
                        </h3>
                        <ul class="space-y-2" style="list-style: none; padding: 0;">
                            <li>• <strong>FAST/eFAST examination</strong></li>
                            <li>• <strong>CT abdomen/pelvis</strong></li>
                            <li>• <strong>DPL only as a rare fallback</strong></li>
                            <li>• <strong>Serial abdominal exams</strong></li>
                            <li>• <strong>Laboratory studies</strong></li>
                        </ul>
                    </div>
                </div>

                <div class="highlight-box">
                    <h4 style="font-weight: 700; margin-bottom: 0.5rem;">
                        <i class="fas fa-star" style="color: var(--warning);"></i> Kehr's Sign
                    </h4>
                    <p style="margin: 0;">Left shoulder pain due to diaphragmatic irritation from splenic injury. Always
                        perform thorough abdominal assessment in trauma patients.</p>
                </div>

                <div class="nav-buttons">
                    <button class="btn btn-secondary" data-on-click="prevSlide()"><i class="fas fa-arrow-left"></i>
                        Previous</button>
                    <button class="btn" data-on-click="nextSlide()">Next <i class="fas fa-arrow-right"></i></button>
                </div>
            </div>
        </div>
    </div>

    <!-- =====================================================
         SLIDE 16: PELVIC & EXTREMITY TRAUMA
         ===================================================== -->
    <div class="slide" id="slide16">
        <div class="container">
            <div class="header">
                <h1><i class="fas fa-bone"></i> Pelvic & Extremity Trauma</h1>
                <p>Orthopedic Injuries in Trauma</p>
            </div>
            <div class="content">
                <h2 class="section-title">Musculoskeletal Trauma</h2>

                <div class="grid-2">
                    <div class="card">
                        <h3 style="font-weight: 700; color: var(--danger); margin-bottom: 1rem;">
                            <i class="fas fa-exclamation-triangle" style="color: var(--danger);"></i> Pelvic Fractures
                        </h3>
                        <ul class="space-y-3" style="list-style: none; padding: 0;">
                            <li>• <strong>Hemodynamic instability</strong></li>
                            <li>• <strong>Pelvic binder application</strong></li>
                            <li>• <strong>Retroperitoneal bleeding</strong></li>
                            <li>• <strong>Associated injuries</strong></li>
                            <li>• <strong>Orthopedic consultation</strong></li>
                        </ul>
                    </div>
                    <div class="card">
                        <h3 style="font-weight: 700; color: var(--primary-dark); margin-bottom: 1rem;">
                            <i class="fas fa-broken-bone" style="color: var(--primary);"></i> Long Bone Fractures
                        </h3>
                        <ul class="space-y-3" style="list-style: none; padding: 0;">
                            <li>• <strong>Immobilization</strong></li>
                            <li>• <strong>Pain control</strong></li>
                            <li>• <strong>Neurovascular assessment</strong></li>
                            <li>• <strong>Open fracture care</strong></li>
                            <li>• <strong>Antibiotic prophylaxis</strong></li>
                        </ul>
                    </div>
                </div>

                <div class="highlight-box">
                    <h4 style="font-weight: 700; margin-bottom: 0.5rem;">
                        <i class="fas fa-star" style="color: var(--warning);"></i> Crush Syndrome
                    </h4>
                    <p style="margin: 0;">Reperfusion injury after prolonged extremity compression. Monitor for
                        hyperkalemia, metabolic acidosis, and acute renal failure. Requires aggressive fluid
                        resuscitation.</p>
                </div>

                <div class="nav-buttons">
                    <button class="btn btn-secondary" data-on-click="prevSlide()"><i class="fas fa-arrow-left"></i>
                        Previous</button>
                    <button class="btn" data-on-click="nextSlide()">Next <i class="fas fa-arrow-right"></i></button>
                </div>
            </div>
        </div>
    </div>

    <!-- =====================================================
         SLIDE 17: BURN INJURIES
         ===================================================== -->
    <div class="slide" id="slide17">
        <div class="container">
            <div class="header">
                <h1><i class="fas fa-fire"></i> Burn Injuries</h1>
                <p>Thermal Trauma Management</p>
            </div>
            <div class="content">
                <h2 class="section-title">Burn Assessment & Treatment</h2>

                <div class="grid-3">
                    <div class="card">
                        <h3 style="font-weight: 700; color: var(--primary-dark); margin-bottom: 1rem;">
                            <i class="fas fa-calculator" style="color: var(--primary);"></i> Burn Size Estimation
                        </h3>
                        <ul class="space-y-2" style="list-style: none; padding: 0;">
                            <li>• <strong>Rule of 9s</strong></li>
                            <li>• <strong>Palmar method</strong></li>
                            <li>• <strong>Lund-Browder chart</strong></li>
                            <li>• <strong>TBSA calculation</strong></li>
                            <li>• <strong>Accurate documentation</strong></li>
                        </ul>
                    </div>
                    <div class="card">
                        <h3 style="font-weight: 700; color: var(--secondary-dark); margin-bottom: 1rem;">
                            <i class="fas fa-depth" style="color: var(--secondary);"></i> Burn Depth
                        </h3>
                        <ul class="space-y-2" style="list-style: none; padding: 0;">
                            <li>• <strong>Superficial (1st degree)</strong></li>
                            <li>• <strong>Partial thickness (2nd)</strong></li>
                            <li>• <strong>Full thickness (3rd)</strong></li>
                            <li>• <strong>4th degree burns</strong></li>
                            <li>• <strong>Eschar formation</strong></li>
                        </ul>
                    </div>
                    <div class="card">
                        <h3 style="font-weight: 700; color: var(--accent); margin-bottom: 1rem;">
                            <i class="fas fa-hand-holding-water" style="color: var(--accent);"></i> Fluid Resuscitation
                        </h3>
                        <ul class="space-y-2" style="list-style: none; padding: 0;">
                            <li>• <strong>Parkland formula</strong></li>
                            <li>• <strong>Lactated Ringer's</strong></li>
                            <li>• <strong>Urine output goal</strong></li>
                            <li>• <strong>Monitor for complications</strong></li>
                            <li>• <strong>Burn center transfer</strong></li>
                        </ul>
                    </div>
                </div>

                <div class="highlight-box">
                    <h4 style="font-weight: 700; margin-bottom: 0.5rem;">
                        <i class="fas fa-star" style="color: var(--warning);"></i> Inhalation Injury
                    </h4>
                    <p style="margin: 0;">Suspect in closed-space fires, facial burns, singed nasal hairs, carbonaceous
                        sputum, or hoarseness. Requires early intubation and 100% oxygen.</p>
                </div>

                <div class="nav-buttons">
                    <button class="btn btn-secondary" data-on-click="prevSlide()"><i class="fas fa-arrow-left"></i>
                        Previous</button>
                    <button class="btn" data-on-click="nextSlide()">Next <i class="fas fa-arrow-right"></i></button>
                </div>
            </div>
        </div>
    </div>

    <!-- =====================================================
         SLIDE 18: ENVIRONMENTAL TRAUMA
         ===================================================== -->
    <div class="slide" id="slide18">
        <div class="container">
            <div class="header">
                <h1><i class="fas fa-thermometer-half"></i> Environmental Trauma</h1>
                <p>Hypothermia & Environmental Injuries</p>
            </div>
            <div class="content">
                <h2 class="section-title">Temperature-Related Injuries</h2>

                <div class="grid-2">
                    <div class="card">
                        <h3 style="font-weight: 700; color: var(--primary-dark); margin-bottom: 1rem;">
                            <i class="fas fa-snowflake" style="color: var(--primary);"></i> Hypothermia
                        </h3>
                        <ul class="space-y-3" style="list-style: none; padding: 0;">
                            <li>• <strong>Core temperature &lt;35°C</strong>
                            </li>
                            <li>• <strong>Rewarming protocols</strong></li>
                            <li>• <strong>ECG monitoring</strong></li>
                            <li>• <strong>Cardiac arrhythmias</strong></li>
                            <li>• <strong>Coagulopathy</strong></li>
                        </ul>
                    </div>
                    <div class="card">
                        <h3 style="font-weight: 700; color: var(--secondary-dark); margin-bottom: 1rem;">
                            <i class="fas fa-sun" style="color: var(--secondary);"></i> Heat-Related Illness
                        </h3>
                        <ul class="space-y-3" style="list-style: none; padding: 0;">
                            <li>• <strong>Heat exhaustion</strong></li>
                            <li>• <strong>Heat stroke</strong></li>
                            <li>• <strong>Fluid resuscitation</strong></li>
                            <li>• <strong>Cooling measures</strong></li>
                            <li>• <strong>Electrolyte monitoring</strong></li>
                        </ul>
                    </div>
                </div>

                <div class="highlight-box">
                    <h4 style="font-weight: 700; margin-bottom: 0.5rem;">
                        <i class="fas fa-star" style="color: var(--warning);"></i> Drowning
                    </h4>
                    <p style="margin: 0;">Submersion injury requires immediate airway management and oxygenation.
                        Consider cervical spine injury. Hypothermia protocols may be needed in cold water drowning.</p>
                </div>

                <div class="nav-buttons">
                    <button class="btn btn-secondary" data-on-click="prevSlide()"><i class="fas fa-arrow-left"></i>
                        Previous</button>
                    <button class="btn" data-on-click="nextSlide()">Next <i class="fas fa-arrow-right"></i></button>
                </div>
            </div>
        </div>
    </div>

    <!-- =====================================================
         SLIDE 19: MASS CASUALTY INCIDENTS
         ===================================================== -->
    <div class="slide" id="slide19">
        <div class="container">
            <div class="header">
                <h1><i class="fas fa-users"></i> Mass Casualty Incidents</h1>
                <p>MCI Management Principles</p>
            </div>
            <div class="content">
                <h2 class="section-title">Disaster Response</h2>

                <div class="grid-3">
                    <div class="card">
                        <h3 style="font-weight: 700; color: var(--primary-dark); margin-bottom: 1rem;">
                            <i class="fas fa-sitemap" style="color: var(--primary);"></i> Triage System
                        </h3>
                        <ul class="space-y-2" style="list-style: none; padding: 0;">
                            <li>• <strong>Immediate (Red)</strong></li>
                            <li>• <strong>Delayed (Yellow)</strong></li>
                            <li>• <strong>Minimal (Green)</strong></li>
                            <li>• <strong>Expectant (Black)</strong></li>
                            <li>• <strong>START/JUMPSTART</strong></li>
                        </ul>
                    </div>
                    <div class="card">
                        <h3 style="font-weight: 700; color: var(--secondary-dark); margin-bottom: 1rem;">
                            <i class="fas fa-ambulance" style="color: var(--secondary);"></i> Resource Allocation
                        </h3>
                        <ul class="space-y-2" style="list-style: none; padding: 0;">
                            <li>• <strong>Incident command</strong></li>
                            <li>• <strong>Mutual aid activation</strong></li>
                            <li>• <strong>Resource management</strong></li>
                            <li>• <strong>Communication systems</strong></li>
                            <li>• <strong>Patient tracking</strong></li>
                        </ul>
                    </div>
                    <div class="card">
                        <h3 style="font-weight: 700; color: var(--accent); margin-bottom: 1rem;">
                            <i class="fas fa-shield-alt" style="color: var(--accent);"></i> Scene Safety
                        </h3>
                        <ul class="space-y-2" style="list-style: none; padding: 0;">
                            <li>• <strong>Personal protective equipment</strong></li>
                            <li>• <strong>Hazard identification</strong></li>
                            <li>• <strong>Rescuer safety first</strong></li>
                            <li>• <strong>Decontamination</strong></li>
                            <li>• <strong>Structural assessment</strong></li>
                        </ul>
                    </div>
                </div>

                <div class="highlight-box">
                    <h4 style="font-weight: 700; margin-bottom: 0.5rem;">
                        <i class="fas fa-star" style="color: var(--warning);"></i> START Triage
                    </h4>
                    <p style="margin: 0;">Simple Triage And Rapid Treatment: Assess respirations, perfusion, mental
                        status. Red tags get immediate care, black tags are expectant when resources are limited.</p>
                </div>

                <div class="nav-buttons">
                    <button class="btn btn-secondary" data-on-click="prevSlide()"><i class="fas fa-arrow-left"></i>
                        Previous</button>
                    <button class="btn" data-on-click="nextSlide()">Next <i class="fas fa-arrow-right"></i></button>
                </div>
            </div>
        </div>
    </div>

    <!-- =====================================================
         SLIDE 20: TRAUMA IN SPECIAL POPULATIONS
         ===================================================== -->
    <div class="slide" id="slide20">
        <div class="container">
            <div class="header">
                <h1><i class="fas fa-users-cog"></i> Special Populations</h1>
                <p>Unique Trauma Considerations</p>
            </div>
            <div class="content">
                <h2 class="section-title">High-Risk Patient Groups</h2>

                <div class="grid-2">
                    <div class="card">
                        <h3 style="font-weight: 700; color: var(--primary-dark); margin-bottom: 1rem;">
                            <i class="fas fa-baby-carriage" style="color: var(--primary);"></i> Pregnant Patients
                        </h3>
                        <ul class="space-y-3" style="list-style: none; padding: 0;">
                            <li>• <strong>Fetal monitoring</strong></li>
                            <li>• <strong>Left lateral positioning</strong></li>
                            <li>• <strong>Rh immune globulin</strong></li>
                            <li>• <strong>Perimortem C-section</strong></li>
                            <li>• <strong>Obstetric consultation</strong></li>
                        </ul>
                    </div>
                    <div class="card">
                        <h3 style="font-weight: 700; color: var(--secondary-dark); margin-bottom: 1rem;">
                            <i class="fas fa-user-friends" style="color: var(--secondary);"></i> Elderly Patients
                        </h3>
                        <ul class="space-y-3" style="list-style: none; padding: 0;">
                            <li>• <strong>Multiple comorbidities</strong></li>
                            <li>• <strong>Polypharmacy effects</strong></li>
                            <li>• <strong>Frailty assessment</strong></li>
                            <li>• <strong>Age-related changes</strong></li>
                            <li>• <strong>Social support needs</strong></li>
                        </ul>
                    </div>
                </div>

                <div class="highlight-box">
                    <h4 style="font-weight: 700; margin-bottom: 0.5rem;">
                        <i class="fas fa-star" style="color: var(--warning);"></i> Pediatric Trauma
                    </h4>
                    <p style="margin: 0;">Children have different physiology: larger head-to-body ratio, flexible
                        skeleton, higher metabolic rate. Use pediatric assessment tools and weight-based dosing.</p>
                </div>

                <div class="nav-buttons">
                    <button class="btn btn-secondary" data-on-click="prevSlide()"><i class="fas fa-arrow-left"></i>
                        Previous</button>
                    <button class="btn" data-on-click="nextSlide()">Next <i class="fas fa-arrow-right"></i></button>
                </div>
            </div>
        </div>
    </div>

    <!-- =====================================================
         SLIDE 21: TRAUMA SYSTEMS & QUALITY IMPROVEMENT
         ===================================================== -->
    <div class="slide" id="slide21">
        <div class="container">
            <div class="header">
                <h1><i class="fas fa-cogs"></i> Trauma Systems</h1>
                <p>Quality Improvement & Prevention</p>
            </div>
            <div class="content">
                <h2 class="section-title">Trauma Care Systems</h2>

                <div class="grid-2">
                    <div class="card">
                        <h3 style="font-weight: 700; color: var(--primary-dark); margin-bottom: 1rem;">
                            <i class="fas fa-hospital" style="color: var(--primary);"></i> Trauma Centers
                        </h3>
                        <ul class="space-y-3" style="list-style: none; padding: 0;">
                            <li>• <strong>Level I-V designation</strong></li>
                            <li>• <strong>24/7 trauma team</strong></li>
                            <li>• <strong>Specialized resources</strong></li>
                            <li>• <strong>Transfer protocols</strong></li>
                            <li>• <strong>Performance improvement</strong></li>
                        </ul>
                    </div>
                    <div class="card">
                        <h3 style="font-weight: 700; color: var(--secondary-dark); margin-bottom: 1rem;">
                            <i class="fas fa-chart-line" style="color: var(--secondary);"></i> Quality Metrics
                        </h3>
                        <ul class="space-y-3" style="list-style: none; padding: 0;">
                            <li>• <strong>Mortality reviews</strong></li>
                            <li>• <strong>Time to definitive care</strong></li>
                            <li>• <strong>Preventable deaths</strong></li>
                            <li>• <strong>Process improvement</strong></li>
                            <li>• <strong>Outcome measures</strong></li>
                        </ul>
                    </div>
                </div>

                <div class="highlight-box">
                    <h4 style="font-weight: 700; margin-bottom: 0.5rem;">
                        <i class="fas fa-star" style="color: var(--warning);"></i> Golden Hour
                    </h4>
                    <p style="margin: 0;">The first hour after injury is critical. Rapid transport to definitive care,
                        early hemorrhage control, and timely interventions significantly improve outcomes.</p>
                </div>

                <div class="nav-buttons">
                    <button class="btn btn-secondary" data-on-click="prevSlide()"><i class="fas fa-arrow-left"></i>
                        Previous</button>
                    <button class="btn" data-on-click="nextSlide()">Next <i class="fas fa-arrow-right"></i></button>
                </div>
            </div>
        </div>
    </div>

    <!-- =====================================================
         SLIDE 22: QUIZ QUESTION 1
         ===================================================== -->
    <div class="slide" id="slide22">
        <div class="container">
            <div class="header">
                <h1><i class="fas fa-question-circle"></i> Quiz Question 1</h1>
                <p>Test Your Knowledge</p>
            </div>
            <div class="content">
                <h2 class="section-title">Question 1 of 5</h2>
                <p class="text-xl mb-4">What is the first priority in trauma assessment?</p>
                <div id="quiz1-options">
                    <div class="quiz-option" data-on-click="selectOption(1, 'A', this)" data-answer="A">
                        <span class="option-letter">A</span>
                        <span>Airway management</span>
                    </div>
                    <div class="quiz-option" data-on-click="selectOption(1, 'B', this)" data-answer="B">
                        <span class="option-letter">B</span>
                        <span>Complete physical exam</span>
                    </div>
                    <div class="quiz-option" data-on-click="selectOption(1, 'C', this)" data-answer="C">
                        <span class="option-letter">C</span>
                        <span>IV access</span>
                    </div>
                    <div class="quiz-option" data-on-click="selectOption(1, 'D', this)" data-answer="D">
                        <span class="option-letter">D</span>
                        <span>Diagnostic imaging</span>
                    </div>
                </div>
                <div id="quizFeedback1" class="quiz-feedback mt-4 mb-4" style="display: none;"></div>
                <div id="quiz1-explanation" class="quiz-explanation" style="display: none;">
                    <h4><i class="fas fa-info-circle"></i> Explanation</h4>
                    <p>Airway management is always the first priority in trauma assessment (ABCDE: Airway, Breathing,
                        Circulation, Disability, Exposure).</p>
                </div>

                <div class="nav-buttons">
                    <button class="btn btn-secondary" data-on-click="prevSlide()"><i class="fas fa-arrow-left"></i>
                        Previous</button>
                    <button class="btn" data-on-click="nextSlide()">Next Question <i class="fas fa-arrow-right"></i></button>
                </div>
            </div>
        </div>
    </div>

    <!-- =====================================================
         SLIDE 23: QUIZ QUESTION 2
         ===================================================== -->
    <div class="slide" id="slide23">
        <div class="container">
            <div class="header">
                <h1><i class="fas fa-question-circle"></i> Quiz Question 2</h1>
                <p>Test Your Knowledge</p>
            </div>
            <div class="content">
                <h2 class="section-title">Question 2 of 5</h2>
                <p class="text-xl mb-4">What is the primary cause of preventable death in trauma?</p>
                <div id="quiz2-options">
                    <div class="quiz-option" data-on-click="selectOption(2, 'A', this)" data-answer="A">
                        <span class="option-letter">A</span>
                        <span>Uncontrolled hemorrhage</span>
                    </div>
                    <div class="quiz-option" data-on-click="selectOption(2, 'B', this)" data-answer="B">
                        <span class="option-letter">B</span>
                        <span>Airway obstruction</span>
                    </div>
                    <div class="quiz-option" data-on-click="selectOption(2, 'C', this)" data-answer="C">
                        <span class="option-letter">C</span>
                        <span>Tension pneumothorax</span>
                    </div>
                    <div class="quiz-option" data-on-click="selectOption(2, 'D', this)" data-answer="D">
                        <span class="option-letter">D</span>
                        <span>Head injury</span>
                    </div>
                </div>
                <div id="quizFeedback2" class="quiz-feedback mt-4 mb-4" style="display: none;"></div>
                <div id="quiz2-explanation" class="quiz-explanation" style="display: none;">
                    <h4><i class="fas fa-info-circle"></i> Explanation</h4>
                    <p>Uncontrolled hemorrhage is the leading cause of preventable death in trauma patients. Rapid
                        identification and control is critical.</p>
                </div>

                <div class="nav-buttons">
                    <button class="btn btn-secondary" data-on-click="prevSlide()"><i class="fas fa-arrow-left"></i>
                        Previous</button>
                    <button class="btn" data-on-click="nextSlide()">Next Question <i class="fas fa-arrow-right"></i></button>
                </div>
            </div>
        </div>
    </div>

    <!-- =====================================================
         SLIDE 24: QUIZ QUESTION 3
         ===================================================== -->
    <div class="slide" id="slide24">
        <div class="container">
            <div class="header">
                <h1><i class="fas fa-question-circle"></i> Quiz Question 3</h1>
                <p>Test Your Knowledge</p>
            </div>
            <div class="content">
                <h2 class="section-title">Question 3 of 5</h2>
                <p class="text-xl mb-4">What GCS score indicates severe traumatic brain injury?</p>
                <div id="quiz3-options">
                    <div class="quiz-option" data-on-click="selectOption(3, 'A', this)" data-answer="A">
                        <span class="option-letter">A</span>
                        <span>13-15</span>
                    </div>
                    <div class="quiz-option" data-on-click="selectOption(3, 'B', this)" data-answer="B">
                        <span class="option-letter">B</span>
                        <span>9-12</span>
                    </div>
                    <div class="quiz-option" data-on-click="selectOption(3, 'C', this)" data-answer="C">
                        <span class="option-letter">C</span>
                        <span>3-8</span>
                    </div>
                    <div class="quiz-option" data-on-click="selectOption(3, 'D', this)" data-answer="D">
                        <span class="option-letter">D</span>
                        <span>0-2</span>
                    </div>
                </div>
                <div id="quizFeedback3" class="quiz-feedback mt-4 mb-4" style="display: none;"></div>
                <div id="quiz3-explanation" class="quiz-explanation" style="display: none;">
                    <h4><i class="fas fa-info-circle"></i> Explanation</h4>
                    <p>GCS 3-8 indicates severe TBI requiring airway protection, oxygenation, and intracranial pressure
                        management.</p>
                </div>

                <div class="nav-buttons">
                    <button class="btn btn-secondary" data-on-click="prevSlide()"><i class="fas fa-arrow-left"></i>
                        Previous</button>
                    <button class="btn" data-on-click="nextSlide()">Next Question <i class="fas fa-arrow-right"></i></button>
                </div>
            </div>
        </div>
    </div>

    <!-- =====================================================
         SLIDE 25: QUIZ QUESTION 4
         ===================================================== -->
    <div class="slide" id="slide25">
        <div class="container">
            <div class="header">
                <h1><i class="fas fa-question-circle"></i> Quiz Question 4</h1>
                <p>Test Your Knowledge</p>
            </div>
            <div class="content">
                <h2 class="section-title">Question 4 of 5</h2>
                <p class="text-xl mb-4">What is the preferred method for pelvic fracture stabilization?</p>
                <div id="quiz4-options">
                    <div class="quiz-option" data-on-click="selectOption(4, 'A', this)" data-answer="A">
                        <span class="option-letter">A</span>
                        <span>Sheet wrapping</span>
                    </div>
                    <div class="quiz-option" data-on-click="selectOption(4, 'B', this)" data-answer="B">
                        <span class="option-letter">B</span>
                        <span>Pelvic binder</span>
                    </div>
                    <div class="quiz-option" data-on-click="selectOption(4, 'C', this)" data-answer="C">
                        <span class="option-letter">C</span>
                        <span>External fixation</span>
                    </div>
                    <div class="quiz-option" data-on-click="selectOption(4, 'D', this)" data-answer="D">
                        <span class="option-letter">D</span>
                        <span>Surgical stabilization</span>
                    </div>
                </div>
                <div id="quizFeedback4" class="quiz-feedback mt-4 mb-4" style="display: none;"></div>
                <div id="quiz4-explanation" class="quiz-explanation" style="display: none;">
                    <h4><i class="fas fa-info-circle"></i> Explanation</h4>
                    <p>A commercial pelvic binder is the preferred prehospital method for pelvic fracture stabilization
                        as it provides circumferential compression.</p>
                </div>

                <div class="nav-buttons">
                    <button class="btn btn-secondary" data-on-click="prevSlide()"><i class="fas fa-arrow-left"></i>
                        Previous</button>
                    <button class="btn" data-on-click="nextSlide()">Next Question <i class="fas fa-arrow-right"></i></button>
                </div>
            </div>
        </div>
    </div>

    <!-- =====================================================
         SLIDE 26: QUIZ QUESTION 5
         ===================================================== -->
    <div class="slide" id="slide26">
        <div class="container">
            <div class="header">
                <h1><i class="fas fa-question-circle"></i> Final Question</h1>
                <p>Test Your Knowledge</p>
            </div>
            <div class="content">
                <h2 class="section-title">Question 5 of 5</h2>
                <p class="text-xl mb-4">What burn size requires transfer to a burn center?</p>
                <div id="quiz5-options">
                    <div class="quiz-option" data-on-click="selectOption(5, 'A', this)" data-answer="A">
                        <span class="option-letter">A</span>
                        <span>Any full-thickness burn</span>
                    </div>
                    <div class="quiz-option" data-on-click="selectOption(5, 'B', this)" data-answer="B">
                        <span class="option-letter">B</span>
                        <span>Partial thickness >20% TBSA</span>
                    </div>
                    <div class="quiz-option" data-on-click="selectOption(5, 'C', this)" data-answer="C">
                        <span class="option-letter">C</span>
                        <span>Any burn in special populations</span>
                    </div>
                    <div class="quiz-option" data-on-click="selectOption(5, 'D', this)" data-answer="D">
                        <span class="option-letter">D</span>
                        <span>All of the above</span>
                    </div>
                </div>
                <div id="quizFeedback5" class="quiz-feedback mt-4 mb-4" style="display: none;"></div>
                <div id="quiz5-explanation" class="quiz-explanation" style="display: none;">
                    <h4><i class="fas fa-info-circle"></i> Explanation</h4>
                    <p>All burn injuries meeting these criteria should be transferred to a specialized burn center for
                        optimal care and improved outcomes.</p>
                </div>

                <div class="nav-buttons">
                    <button class="btn btn-secondary" data-on-click="prevSlide()"><i class="fas fa-arrow-left"></i>
                        Previous</button>
                    <button class="btn" data-on-click="nextSlide()">Finish Quiz <i class="fas fa-check"></i></button>
                </div>
            </div>
        </div>
    </div>

    <!-- =====================================================
         SLIDE 27: SUMMARY & REFERENCES
         ===================================================== -->
    <!-- Slide 27: Completion -->
    <div class="slide" id="slide27">
        <div class="container">
            <div class="header">
                <h1>Course Completed!</h1>
                <p>Trauma Assessment - References & Final Assessment</p>
            </div>
            <div class="content">
                <h2 class="section-title">Key Guidelines and Studies</h2>
                <div class="grid grid-cols-2 gap-6 mb-8">
                    <div class="bg-blue-50 p-4 rounded-lg">
                        <h4 class="font-bold text-blue-800">Trauma Guidelines</h4>
                        <ul class="space-y-1 text-sm">
                            <li>• ATLS 11th Edition</li>
                            <li>• ACS trauma standards and best-practice resources</li>
                            <li>• ACS TQIP massive transfusion guidance</li>
                        </ul>
                    </div>
                    <div class="bg-green-50 p-4 rounded-lg">
                        <h4 class="font-bold text-green-800">Key Protocols</h4>
                        <ul class="space-y-1 text-sm">
                            <li>• Primary Survey (xABCDE)</li>
                            <li>• Hemorrhage Control</li>
                            <li>• Balanced Blood Resuscitation</li>
                        </ul>
                    </div>
                </div>

                <div class="icon-container mb-8">
                    <div class="icon-card">
                        <i class="fas fa-brain text-purple-500"></i>
                        <h3 class="font-bold text-xl mb-2">Trauma Principles</h3>
                        <p>Mastered systematic approach and damage control</p>
                    </div>
                    <div class="icon-card">
                        <i class="fas fa-book text-green-500"></i>
                        <h3 class="font-bold text-xl mb-2">Evidence-Based</h3>
                        <p>Aligned with ATLS and ACS guidelines</p>
                    </div>
                    <div class="icon-card">
                        <i class="fas fa-star text-blue-500"></i>
                        <h3 class="font-bold text-xl mb-2">Clinical Pearls</h3>
                        <p>Critical care for optimal patient outcomes</p>
                    </div>
                </div>

                <div class="text-center">
                    <div class="bg-green-50 p-8 rounded-lg mb-6">
                        <i class="fas fa-trophy text-6xl text-green-600 mb-4"></i>
                        <h2 class="text-2xl font-bold text-green-800 mb-2">Congratulations!</h2>
                        <p class="text-lg text-green-700">You have successfully completed the Trauma Assessment course.
                        </p>
                    </div>
                    <button class="btn js-complete-btn" data-on-click="handleCourseCompletion()">Complete Course</button>
                </div>
                <div class="text-center mt-8 text-sm text-gray-500">
                    <p>This course is based on current evidence-based trauma guidelines and best practices in emergency
                        medicine current as of 2026.</p>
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
        let slides; // Will be populated when DOM loads
        let totalSlides = 27; // Will be populated when DOM loads

        // Quiz Answers - CUSTOMIZE THESE
        const quizAnswers = { 1: 'A', 2: 'A', 3: 'C', 4: 'B', 5: 'D' };

        function showSlide(n) {
            if (window.EDU_SHELL_COURSE && typeof window.__EDU_SHELL_SHOW_SLIDE === 'function') {
                window.__EDU_SHELL_SHOW_SLIDE(n);
                return;
            }
            if (!slides || slides.length === 0) {
                console.warn('Slides not yet loaded or no slides found.');
                return;
            }
            if (n < 1) n = 1;
            if (n > totalSlides) n = totalSlides;

            slides.forEach((slide, i) => {
                slide.classList.toggle('active', i === n - 1);
            });

            currentSlide = n;
            updateProgress();
            window.scrollTo({ top: 0, behavior: 'smooth' });
        }

        function nextSlide() {
            if (window.EDU_SHELL_COURSE && typeof window.__EDU_SHELL_NEXT_SLIDE === 'function') {
                window.__EDU_SHELL_NEXT_SLIDE();
                return;
            }
            showSlide(currentSlide + 1);
        }

        function prevSlide() {
            if (window.EDU_SHELL_COURSE && typeof window.__EDU_SHELL_PREV_SLIDE === 'function') {
                window.__EDU_SHELL_PREV_SLIDE();
                return;
            }
            showSlide(currentSlide - 1);
        }

        function updateProgress() {
            if (totalSlides <= 1) return;
            const progress = ((currentSlide - 1) / (totalSlides - 1)) * 100;
            const progressFill = document.getElementById('progress-fill');
            if (progressFill) {
                progressFill.style.width = Math.max(0, Math.min(100, progress)) + '%';
            }
        }

        // Initialize on load
        document.addEventListener('DOMContentLoaded', () => {
            slides = document.querySelectorAll('.slide');
            totalSlides = slides.length;
            showSlide(1);
        });

        function selectOption(quizNumber, answer, element) {
            // Remove selected class from all options in this quiz
            const quizOptions = element.parentElement.querySelectorAll('.quiz-option');
            quizOptions.forEach(opt => opt.classList.remove('selected', 'correct', 'incorrect'));

            // Mark this option as selected
            element.classList.add('selected');

            // Check if answer is correct
            const correctAnswer = quizAnswers[quizNumber];
            const isCorrect = answer === correctAnswer;

            if (isCorrect) {
                element.classList.add('correct');
            } else {
                element.classList.add('incorrect');
                // Highlight correct answer
                quizOptions.forEach(opt => {
                    if (opt.getAttribute('data-answer') === correctAnswer) {
                        opt.classList.add('correct');
                    }
                });
            }

            // Show explanation
            const explanationDiv = document.getElementById(`quizFeedback${quizNumber}`);
            const explanation = document.getElementById(`quiz${quizNumber}-explanation`).innerHTML;

            if (isCorrect) {
                explanationDiv.innerHTML = '<div class="text-green-600 font-bold mb-2"><i class="fas fa-check-circle"></i> Correct!</div>' + explanation;
            } else {
                explanationDiv.innerHTML = '<div class="text-red-600 font-bold mb-2"><i class="fas fa-times-circle"></i> Incorrect</div>' + explanation;
            }
            explanationDiv.style.display = 'block';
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

        // Content protection
        document.addEventListener('keydown', function (e) {
            if (window.EDU_SHELL_COURSE) {
                return;
            }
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

            if (e.key === 'F12' || (e.ctrlKey && e.shiftKey && (e.key === 'I' || e.key === 'J' || e.key === 'C'))) {
                e.preventDefault();
                alert('Developer tools access is disabled.');
            }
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
        });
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
    <li style="margin:0.35rem 0;"><a href="https://www.facs.org/quality-programs/trauma/education/advanced-trauma-life-support/" target="_blank" rel="noopener noreferrer" style="color:#1d4ed8;text-decoration:underline;">ATLS primary and secondary survey standards (ACS COT)</a></li>
    <li style="margin:0.35rem 0;"><a href="https://www.east.org/education-career-development/practice-management-guidelines" target="_blank" rel="noopener noreferrer" style="color:#1d4ed8;text-decoration:underline;">EAST trauma practice management guidelines</a></li>
    <li style="margin:0.35rem 0;"><a href="https://www.acep.org/patient-care/clinical-policies/" target="_blank" rel="noopener noreferrer" style="color:#1d4ed8;text-decoration:underline;">ACEP clinical policies and emergency care guidance</a></li>
    <li style="margin:0.35rem 0;"><a href="https://cpr.heart.org/en/resuscitation-science/cpr-and-ecc-guidelines" target="_blank" rel="noopener noreferrer" style="color:#1d4ed8;text-decoration:underline;">AHA CPR & ECC guidelines hub</a></li>
  </ul>
  <p style="font-size:0.75rem;color:#64748b;margin:0.75rem 0 0 0;">Evidence trail last reviewed: 2026-07 (portfolio quality pass). Educational content — not a substitute for clinical judgment.</p>
</section>

</body>

</html>
