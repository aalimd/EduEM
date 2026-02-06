<?php
// Protect this course content
require_once '../../includes/course_auth.php';

// Set the content type to HTML
header('Content-Type: text/html; charset=utf-8');

// Add security headers
header('X-Frame-Options: DENY');
header('X-Content-Type-Options: nosniff');
header('X-XSS-Protection: 1; mode=block');
header('Referrer-Policy: no-referrer');

$cspNonce = base64_encode(random_bytes(16));
$cspHeader = "default-src 'self'; base-uri 'self'; form-action 'self'; frame-ancestors 'none'; script-src 'self' 'nonce-{$cspNonce}'; object-src 'none'; img-src 'self' data: https:; style-src 'self' 'unsafe-inline' https://fonts.googleapis.com https://cdnjs.cloudflare.com; font-src 'self' https://fonts.gstatic.com https://cdnjs.cloudflare.com; connect-src 'self'";
header('Content-Security-Policy: ' . $cspHeader);


// =====================================================
// COURSE CONFIGURATION - CUSTOMIZE THESE
// =====================================================
$courseTitle = 'Emergency Dizziness & Vertigo Evaluation';
$courseSubtitle = 'Clinical Assessment & Management';
$courseId = (int) ($course_id ?? 0);
$authorName = 'AAliMD';
$courseYear = '2025';
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token"
        content="<?php echo isset($_SESSION['csrf_token']) ? htmlspecialchars($_SESSION['csrf_token']) : ''; ?>">
    <title><?php echo htmlspecialchars($courseTitle); ?></title>
    <!-- Font Awesome 6 -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <!-- Google Fonts: Inter -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <!-- Tailwind CSS --> <!-- Using local production-ready Tailwind CSS -->
    <link rel="stylesheet" href="../../css/tailwind.min.css">
    <script nonce="<?php echo $cspNonce; ?>" src="../../assets/script.js?v=2.4"></script>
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
        .dark-mode {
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
        .dark-mode .card, 
        .dark-mode .icon-card {
            box-shadow: 0 10px 15px -3px rgba(0, 0, 0, 0.5);
            border-color: var(--card-border);
        }

        .dark-mode .header {
            background: linear-gradient(135deg, #1e3a8a 0%, #0e7490 50%, #5b21b6 100%);
        }

        .dark-mode .section-title {
            color: var(--primary);
        }
        /* Dark Mode: Highlight Box Overrides */
        .dark-mode .highlight-box {
            background: rgba(30, 58, 138, 0.3);
            color: var(--text-main);
        }
        
        .dark-mode .highlight-box.success {
            background: rgba(16, 185, 129, 0.2);
        }
        
        .dark-mode .highlight-box.danger {
            background: rgba(239, 68, 68, 0.2);
        }
        
        .dark-mode .highlight-box.warning {
            background: rgba(245, 158, 11, 0.2);
        }
        
        /* Dark Mode: Text Color Overrides */
        .dark-mode .text-gray-600,
        .dark-mode .text-gray-700 {
            color: var(--text-muted) !important;
        }
        
        .dark-mode .text-gray-800,
        .dark-mode .text-gray-900 {
            color: var(--text-main) !important;
        }
        
        .dark-mode .card h3,
        .dark-mode .card h4,
        .dark-mode .icon-card h3 {
            color: var(--text-main);
        }
        
        .dark-mode .quiz-option {
            background: var(--card-bg);
            border-color: var(--card-border);
            color: var(--text-main);
        }
        
        .dark-mode .quiz-option .option-letter {
            background: rgba(96, 165, 250, 0.2);
            color: var(--primary);
        }
        
        .dark-mode .quiz-explanation {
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

        .dark-mode .theme-toggle-btn {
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


        /* Pass the current course ID to JavaScript */

        /* Base styles */
        html {
            scroll-behavior: smooth;
        }

        body {
            font-family: 'Inter', sans-serif;
            background-color: var(--text-main);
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
    </style>

    <link rel="stylesheet" href="../../css/style.css">
    <link rel="stylesheet" href="../../css/course_style.css">

    <script nonce="<?php echo $cspNonce; ?>" src="../../assets/course_event_runtime.js?v=2" defer></script>
</head>

<body data-on-contextmenu="return false;">
    <script nonce="<?php echo $cspNonce; ?>">
        const CURRENT_COURSE_ID = <?php echo $courseId; ?>;
        // Instant theme application
        (function() {
            const savedTheme = localStorage.getItem('theme');
            if (savedTheme === 'dark') {
                document.documentElement.classList.add('dark-mode');
            }
        })();

        document.addEventListener('DOMContentLoaded', () => {
            showSlide(1);
        });

        document.addEventListener('keydown', function (e) {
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

        // Function to close the author box
        function closeAuthorBox() {
            document.getElementById('author-box').style.display = 'none';
        }

        // Wrapper function to handle course completion
        function showCopyrightInfo() {
            alert('© 2025 Emergency Medicine Education Platform\n\nAll content is for educational purposes only and is not intended as medical advice.\n\nCreated by AAliMD 🇸🇦\n\nReferences and guidelines cited are current as of 2025.');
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
            window.markCourseAsCompleted(courseId, csrfToken);
        }
    </script>
    <div class="progress-bar">
        <div class="progress-fill"></div>
    </div>

    <!-- Slide 1: Title Slide -->
    
    <!-- Theme Toggle -->

    <div class="slide active" id="slide1">
        <div class="container">
            <div class="header">
                <h1><i class="fas fa-brain pulse"></i> <?php echo htmlspecialchars($courseTitle); ?></h1>
                <p><?php echo htmlspecialchars($courseSubtitle); ?> | <?php echo $courseYear; ?> Edition</p>
                <p>A Core Concepts Guide for Emergency Medicine | 2025 Update</p>
            </div>
            <div class="content">
                <h2 class="section-title">The Dizzy Patient: A Diagnostic Challenge</h2>
                <p class="text-lg text-gray-600 mb-6">Dizziness is one of the most common ED presentations, but
                    "dizziness" means different things to different patients. The key is distinguishing benign
                    peripheral causes from life-threatening central pathology.</p>
                <div class="icon-container">
                    <div class="icon-card">
                        <i class="fas fa-sync-alt text-purple-600"></i>
                        <h3 class="font-bold text-xl mb-2">True Vertigo</h3>
                        <p>Illusion of movement - the room spinning or the patient spinning. Always vestibular.</p>
                    </div>
                    <div class="icon-card">
                        <i class="fas fa-exclamation-triangle text-red-500"></i>
                        <h3 class="font-bold text-xl mb-2">Central vs Peripheral</h3>
                        <p>The critical distinction. Central causes (stroke) require immediate intervention.</p>
                    </div>
                </div>
                <div class="text-center mt-8">
                    <button class="btn" data-on-click="nextSlide()">Begin Evaluation <i
                            class="fas fa-arrow-right"></i></button>
                </div>
            </div>
        </div>
    </div>

    <!-- Slide 2: Definitions & Terminology -->
    <div class="slide" id="slide2">
        <div class="container">
            <div class="header">
                <h1>Definitions & Terminology</h1>
                <p>Understanding Dizziness vs Vertigo</p>
            </div>
            <div class="content">
                <h2 class="section-title">Click to Reveal Key Differences</h2>
                <div class="icon-container">
                    <div class="icon-card" data-on-click="showDetails('vertigo')" role="button" tabindex="0"
                        aria-label="View details"><i class="fas fa-sync-alt text-purple-600"></i>
                        <h3 class="font-bold text-xl">TRUE VERTIGO</h3>
                        <p>Illusion of Movement</p>
                    </div>
                    <div class="icon-card" data-on-click="showDetails('presyncope')" role="button" tabindex="0"
                        aria-label="View details"><i class="fas fa-heartbeat text-red-500"></i>
                        <h3 class="font-bold text-xl">PRESYNCOPE</h3>
                        <p>Near-Fainting</p>
                    </div>
                    <div class="icon-card" data-on-click="showDetails('disequilibrium')" role="button" tabindex="0"
                        aria-label="View details"><i class="fas fa-walking text-blue-500"></i>
                        <h3 class="font-bold text-xl">DISEQUILIBRIUM</h3>
                        <p>Off-Balance</p>
                    </div>
                    <div class="icon-card" data-on-click="showDetails('lightheaded')" role="button" tabindex="0"
                        aria-label="View details"><i class="fas fa-head-side-virus text-gray-500"></i>
                        <h3 class="font-bold text-xl">LIGHTHEADEDNESS</h3>
                        <p>Vague, Non-specific</p>
                    </div>
                </div>
                <div id="details" class="mt-6 transition-all duration-500"></div>
                <div class="flex justify-between mt-8">
                    <button class="btn btn-secondary" data-on-click="prevSlide()"><i class="fas fa-arrow-left"></i>
                        Previous</button>
                    <button class="btn" data-on-click="nextSlide()">Next <i class="fas fa-arrow-right"></i></button>
                </div>
            </div>
        </div>
    </div>

    <!-- Slide 3: Central vs Peripheral -->
    <div class="slide" id="slide3">
        <div class="container">
            <div class="header">
                <h1>Central vs Peripheral</h1>
                <p>The Critical Distinction</p>
            </div>
            <div class="content">
                <div class="grid grid-cols-2 gap-6">
                    <div>
                        <h2 class="section-title"><i class="fas fa-check-circle mr-2 text-green-500"></i>Peripheral
                            (Benign)</h2>
                        <ul class="list-disc pl-5 space-y-2">
                            <li><strong>BPPV:</strong> Brief episodes with position changes, positive Dix-Hallpike</li>
                            <li><strong>Vestibular Neuritis:</strong> Sudden onset, constant vertigo, unidirectional
                                nystagmus</li>
                            <li><strong>Meniere's Disease:</strong> Vertigo + hearing loss + tinnitus + ear fullness
                            </li>
                            <li><strong>Labyrinthitis:</strong> Similar to neuritis but with hearing loss</li>
                        </ul>
                    </div>
                    <div>
                        <h2 class="section-title"><i class="fas fa-exclamation-circle mr-2 text-red-500"></i>Central
                            (Dangerous)</h2>
                        <ul class="list-disc pl-5 space-y-2">
                            <li><strong>Posterior Stroke:</strong> The "can't miss" diagnosis. Often presents with
                                vertigo alone!</li>
                            <li><strong>Cerebellar Hemorrhage:</strong> Severe vertigo, headache, ataxia</li>
                            <li><strong>Vertebral Dissection:</strong> Young patient, neck pain, trauma history</li>
                            <li><strong>MS/Tumors:</strong> Progressive symptoms, other neuro findings</li>
                        </ul>
                    </div>
                </div>
                <div class="highlight-box mt-6 bg-red-50 border-red-500">
                    <h3 class="font-bold text-lg text-red-800"><i class="fas fa-exclamation-triangle"></i> RED FLAG:
                        Posterior Stroke</h3>
                    <p class="text-red-700">Up to 25% of posterior circulation strokes present with isolated vertigo and
                        no other neurological symptoms. A normal CT does NOT rule out posterior stroke!</p>
                </div>
                <div class="flex justify-between mt-8"><button class="btn btn-secondary" data-on-click="prevSlide()"><i
                            class="fas fa-arrow-left"></i> Previous</button><button class="btn"
                        data-on-click="nextSlide()">Next <i class="fas fa-arrow-right"></i></button></div>
            </div>
        </div>
    </div>

    <!-- Slide 4: The HINTS Exam -->
    <div class="slide" id="slide4">
        <div class="container">
            <div class="header">
                <h1>The HINTS Exam</h1>
                <p>More Sensitive Than MRI for Stroke</p>
            </div>
            <div class="content">
                <h2 class="section-title">Head Impulse - Nystagmus - Test of Skew</h2>
                <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                    <div class="bg-purple-50 p-4 rounded-lg text-center">
                        <i class="fas fa-sync text-3xl text-purple-600 mb-2"></i>
                        <h3 class="font-bold text-xl mb-2">Head Impulse (HI)</h3>
                        <p class="text-sm"><strong>NORMAL = DANGEROUS</strong></p>
                        <p class="text-sm">Patient fixes on your nose during rapid head turn. Normal test suggests
                            CENTRAL cause.</p>
                    </div>
                    <div class="bg-blue-50 p-4 rounded-lg text-center">
                        <i class="fas fa-eye text-3xl text-blue-600 mb-2"></i>
                        <h3 class="font-bold text-xl mb-2">Nystagmus (N)</h3>
                        <p class="text-sm"><strong>Direction-Changing = DANGEROUS</strong></p>
                        <p class="text-sm">Peripheral = unidirectional, fast phase away from lesion. Central =
                            bidirectional/vertical.</p>
                    </div>
                    <div class="bg-green-50 p-4 rounded-lg text-center">
                        <i class="fas fa-arrows-alt-v text-3xl text-green-600 mb-2"></i>
                        <h3 class="font-bold text-xl mb-2">Test of Skew (TS)</h3>
                        <p class="text-sm"><strong>Vertical Skew = DANGEROUS</strong></p>
                        <p class="text-sm">Cover-uncover test - vertical correction suggests brainstem lesion.</p>
                    </div>
                </div>
                <div class="highlight-box mt-6">
                    <h3 class="font-bold text-lg"><i class="fas fa-lightbulb"></i> HINTS "Plus" - Add Hearing Test</h3>
                    <p>New unilateral hearing loss with vertigo = AICA stroke until proven otherwise. Check finger rub
                        at each ear.</p>
                </div>
                <div class="highlight-box mt-4 bg-yellow-50 border-yellow-500">
                    <h3 class="font-bold text-lg text-yellow-800"><i class="fas fa-exclamation-circle"></i> BIG PEARL
                    </h3>
                    <p class="text-yellow-700">HINTS exam is 98% sensitive for stroke in acute vestibular syndrome -
                        more sensitive than early MRI/DWI!</p>
                </div>
                <div class="flex justify-between mt-8"><button class="btn btn-secondary" data-on-click="prevSlide()"><i
                            class="fas fa-arrow-left"></i> Previous</button><button class="btn"
                        data-on-click="nextSlide()">Next <i class="fas fa-arrow-right"></i></button></div>
            </div>
        </div>
    </div>

    <!-- Slide 5: BPPV - Benign Paroxysmal Positional Vertigo -->
    <div class="slide" id="slide5">
        <div class="container">
            <div class="header">
                <h1>BPPV: The Most Common Cause</h1>
                <p>Benign Paroxysmal Positional Vertigo</p>
            </div>
            <div class="content">
                <h2 class="section-title">Recognizing & Treating BPPV</h2>
                <div class="grid grid-cols-2 gap-6">
                    <div>
                        <h3 class="font-bold text-xl mb-3 text-purple-800"><i
                                class="fas fa-stethoscope mr-2"></i>Clinical Features</h3>
                        <ul class="list-disc pl-5 space-y-2">
                            <li><strong>Brief episodes:</strong> Vertigo lasts <60 seconds, typically 10-30 seconds</li>
                            <li><strong>Position-triggered:</strong> Rolling over in bed, looking up, bending forward
                            </li>
                            <li><strong>No hearing loss:</strong> Unlike Meniere's or labyrinthitis</li>
                            <li><strong>Recurrent:</strong> Often happens repeatedly with same movements</li>
                        </ul>
                    </div>
                    <div>
                        <h3 class="font-bold text-xl mb-3 text-blue-800"><i
                                class="fas fa-microscope mr-2"></i>Pathophysiology</h3>
                        <ul class="list-disc pl-5 space-y-2">
                            <li><strong>Otoconia (ear crystals):</strong> Dislodged from utricle into semicircular canal
                            </li>
                            <li><strong>Posterior canal:</strong> Most common location (90%)</li>
                            <li><strong>Causes:</strong> Head trauma, viral illness, age-related degeneration</li>
                            <li><strong>Prognosis:</strong> Self-limited but can recur in 15% within 1 year</li>
                        </ul>
                    </div>
                </div>
                <div class="highlight-box mt-6 bg-purple-50 border-purple-500">
                    <h3 class="font-bold text-lg text-purple-800"><i class="fas fa-check-circle"></i> Dix-Hallpike Test
                    </h3>
                    <p>Patient sits on bed. Turn head 45° to one side. Rapidly lay patient back with head hanging 20°
                        off bed edge. Positive = delayed (2-5 sec) torsional nystagmus lasting <60 sec that fatigues
                            with repetition.</p>
                </div>
                <div class="highlight-box mt-4 bg-yellow-50 border-yellow-500">
                    <h3 class="font-bold text-lg text-yellow-800"><i class="fas fa-exclamation-circle"></i> Key
                        Distinction</h3>
                    <p class="text-yellow-700">BPPV nystagmus: Delayed onset, fatigable, torsional. Central nystagmus:
                        Immediate, doesn't fatigue, may be purely vertical.</p>
                </div>
                <div class="flex justify-between mt-8"><button class="btn btn-secondary" data-on-click="prevSlide()"><i
                            class="fas fa-arrow-left"></i> Previous</button><button class="btn"
                        data-on-click="nextSlide()">Next <i class="fas fa-arrow-right"></i></button></div>
            </div>
        </div>
    </div>

    <!-- Slide 6: The Epley Maneuver -->
    <div class="slide" id="slide6">
        <div class="container">
            <div class="header">
                <h1>The Epley Maneuver</h1>
                <p>Treating BPPV in the ED</p>
            </div>
            <div class="content">
                <h2 class="section-title">Canalith Repositioning Procedure</h2>
                <div class="grid grid-cols-1 md:grid-cols-5 gap-4 text-center mb-6">
                    <div class="bg-purple-50 p-4 rounded-lg">
                        <div class="text-3xl font-bold text-purple-600 mb-2">1</div>
                        <p class="text-sm"><strong>Dix-Hallpike Position</strong><br>Head turned 45° to affected side,
                            lay back with head hanging</p>
                    </div>
                    <div class="bg-blue-50 p-4 rounded-lg">
                        <div class="text-3xl font-bold text-blue-600 mb-2">2</div>
                        <p class="text-sm"><strong>Wait 30-60 seconds</strong><br>Until nystagmus and vertigo resolve
                        </p>
                    </div>
                    <div class="bg-green-50 p-4 rounded-lg">
                        <div class="text-3xl font-bold text-green-600 mb-2">3</div>
                        <p class="text-sm"><strong>Turn head 90°</strong><br>To the opposite side (still hanging)</p>
                    </div>
                    <div class="bg-yellow-50 p-4 rounded-lg">
                        <div class="text-3xl font-bold text-yellow-600 mb-2">4</div>
                        <p class="text-sm"><strong>Roll onto side</strong><br>Looking down at floor, wait 30-60 sec</p>
                    </div>
                    <div class="bg-red-50 p-4 rounded-lg">
                        <div class="text-3xl font-bold text-red-600 mb-2">5</div>
                        <p class="text-sm"><strong>Sit up slowly</strong><br>Keep head tilted down 45°</p>
                    </div>
                </div>
                <div class="highlight-box mt-6 bg-green-50 border-green-500">
                    <h3 class="font-bold text-lg text-green-800"><i class="fas fa-check-circle"></i> Success Rates</h3>
                    <p>Single Epley maneuver: 70-80% effective. Repeat up to 3 times if symptoms persist. 90%+ cure rate
                        with multiple attempts.</p>
                </div>
                <div class="highlight-box mt-4 bg-yellow-50 border-yellow-500">
                    <h3 class="font-bold text-lg text-yellow-800"><i class="fas fa-exclamation-circle"></i>
                        Post-Procedure Instructions</h3>
                    <p class="text-yellow-700">Old teaching: sleep upright for 48 hours. New evidence: No restrictions
                        needed. May have mild residual unsteadiness for 1-2 days.</p>
                </div>
                <div class="flex justify-between mt-8"><button class="btn btn-secondary" data-on-click="prevSlide()"><i
                            class="fas fa-arrow-left"></i> Previous</button><button class="btn"
                        data-on-click="nextSlide()">Next <i class="fas fa-arrow-right"></i></button></div>
            </div>
        </div>
    </div>

    <!-- Slide 7: Vertigo Red Flags -->
    <div class="slide" id="slide7">
        <div class="container">
            <div class="header">
                <h1>Vertigo Red Flags</h1>
                <p>When to Worry About Stroke</p>
            </div>
            <div class="content">
                <h2 class="section-title">"Can't Miss" Central Causes</h2>
                <div class="icon-container">
                    <div class="icon-card" data-on-click="showRedFlagDetails('stroke')" role="button" tabindex="0"><i
                            class="fas fa-brain text-red-700 text-3xl mb-2"></i>
                        <h3 class="font-bold">Posterior Stroke</h3>
                    </div>
                    <div class="icon-card" data-on-click="showRedFlagDetails('hemorrhage')" role="button" tabindex="0"><i
                            class="fas fa-tint text-red-700 text-3xl mb-2"></i>
                        <h3 class="font-bold">Cerebellar Bleed</h3>
                    </div>
                    <div class="icon-card" data-on-click="showRedFlagDetails('dissection')" role="button" tabindex="0"><i
                            class="fas fa-bolt text-red-700 text-3xl mb-2"></i>
                        <h3 class="font-bold">Vertebral Dissection</h3>
                    </div>
                    <div class="icon-card" data-on-click="showRedFlagDetails('cardiac')" role="button" tabindex="0"><i
                            class="fas fa-heartbeat text-red-700 text-3xl mb-2"></i>
                        <h3 class="font-bold">Cardiac Cause</h3>
                    </div>
                </div>
                <div id="redflag-details" class="mt-6 transition-all duration-500"></div>
                <div class="highlight-box mt-6 bg-red-50 border-red-500">
                    <h3 class="font-bold text-lg text-red-800"><i class="fas fa-exclamation-triangle"></i> The 5 D's +
                        Ataxia</h3>
                    <p class="text-red-700"><strong>Dizziness, Diplopia, Dysarthria, Dysphagia, Dysmetria +
                            Ataxia</strong> = Posterior circulation ischemia until proven otherwise</p>
                </div>
                <div class="highlight-box mt-4 bg-yellow-50 border-yellow-500">
                    <h3 class="font-bold text-lg text-yellow-800"><i class="fas fa-user-md"></i> High-Risk Features</h3>
                    <p class="text-yellow-700">Age >60, HTN, DM, Afib, recent neck trauma or manipulation, new headache,
                        can't walk unassisted, acute-onset continuous vertigo (not episodic)</p>
                </div>
                <div class="flex justify-between mt-8"><button class="btn btn-secondary" data-on-click="prevSlide()"><i
                            class="fas fa-arrow-left"></i> Previous</button><button class="btn"
                        data-on-click="nextSlide()">Next <i class="fas fa-arrow-right"></i></button></div>
            </div>
        </div>
    </div>

    <!-- Slide 8: Treatment Approach -->
    <div class="slide" id="slide8">
        <div class="container">
            <div class="header">
                <h1>Treatment Approach</h1>
                <p>Managing Vertigo in the ED</p>
            </div>
            <div class="content">
                <h2 class="section-title">Symptomatic Treatment</h2>
                <div class="grid grid-cols-2 gap-6">
                    <div class="bg-purple-50 p-6 rounded-lg">
                        <h3 class="font-bold text-xl mb-3 text-purple-800"><i class="fas fa-pills mr-2"></i>Vestibular
                            Suppressants</h3>
                        <ul class="space-y-2">
                            <li><strong>Meclizine (Antivert):</strong> 25mg PO - first-line, mild sedation</li>
                            <li><strong>Dimenhydrinate (Dramamine):</strong> 50mg PO/IV</li>
                            <li><strong>Promethazine (Phenergan):</strong> 12.5-25mg IV - watch for akathisia</li>
                            <li><strong>Ondansetron (Zofran):</strong> 4-8mg IV for nausea</li>
                        </ul>
                    </div>
                    <div class="bg-blue-50 p-6 rounded-lg">
                        <h3 class="font-bold text-xl mb-3 text-blue-800"><i class="fas fa-clock mr-2"></i>Duration
                            Guidelines</h3>
                        <ul class="space-y-2">
                            <li><strong>BPPV:</strong> No meds needed long-term if Epley works</li>
                            <li><strong>Vestibular Neuritis:</strong> 2-3 days only, then taper</li>
                            <li><strong>Avoid prolonged use:</strong> Delays vestibular compensation</li>
                            <li><strong>Consider steroids:</strong> Prednisone for vestibular neuritis</li>
                        </ul>
                    </div>
                </div>
                <div class="highlight-box mt-6 bg-yellow-50 border-yellow-500">
                    <h3 class="font-bold text-lg text-yellow-800"><i class="fas fa-exclamation-circle"></i> Key Pearl
                    </h3>
                    <p class="text-yellow-700">Vestibular suppressants delay recovery! Use minimally and for shortest
                        duration possible. Encourage early mobilization for vestibular rehabilitation.</p>
                </div>
                <div class="highlight-box mt-4">
                    <h3 class="font-bold text-lg"><i class="fas fa-file-medical-alt"></i> Discharge Instructions</h3>
                    <p>Fall precautions, avoid driving until symptoms resolve, return for new headache, weakness,
                        numbness, slurred speech, or if not improving in 1-2 days.</p>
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
                <h2 class="section-title">Diagnostic Errors in Dizziness</h2>
                <div class="space-y-6">
                    <div class="bg-red-50 p-6 rounded-lg border-l-4 border-red-500">
                        <h3 class="font-bold text-xl mb-3 text-red-800"><i
                                class="fas fa-exclamation-triangle mr-2"></i>Trusting a Negative CT</h3>
                        <p class="text-red-700">CT misses 80% of posterior strokes in the first 24 hours. A negative CT
                            does NOT rule out cerebellar or brainstem stroke. Order MRI/DWI if clinical suspicion is
                            high.</p>
                    </div>
                    <div class="bg-orange-50 p-6 rounded-lg border-l-4 border-orange-500">
                        <h3 class="font-bold text-xl mb-3 text-orange-800"><i class="fas fa-brain mr-2"></i>Labeling
                            Everything as BPPV</h3>
                        <p class="text-orange-700">BPPV causes brief episodes (seconds) triggered by position changes.
                            Constant vertigo lasting hours is NOT BPPV - consider vestibular neuritis or central causes.
                        </p>
                    </div>
                    <div class="bg-yellow-50 p-6 rounded-lg border-l-4 border-yellow-500">
                        <h3 class="font-bold text-xl mb-3 text-yellow-800"><i class="fas fa-eye mr-2"></i>Not Performing
                            HINTS</h3>
                        <p class="text-yellow-700">The HINTS exam is more accurate than MRI in the first 24-48 hours for
                            detecting posterior stroke. It takes 5 minutes and could save a life.</p>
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
                    <div class="bg-red-50 p-6 rounded-lg">
                        <h3 class="font-bold text-xl mb-3 text-red-800"><i class="fas fa-brain mr-2"></i>Case 1: The
                            Missed Stroke</h3>
                        <p class="mb-3"><strong>Presentation:</strong> 62-year-old with HTN, sudden onset vertigo,
                            nausea. CT head negative.</p>
                        <p class="mb-3"><strong>Mistake:</strong> Discharged as "viral labyrinthitis" without HINTS exam
                            or MRI.</p>
                        <p class="text-red-700"><strong>Outcome:</strong> Returned next day with new ataxia. MRI showed
                            lateral medullary (Wallenberg) stroke.</p>
                        <p class="text-blue-700 font-semibold">Lesson: Perform HINTS on all acute vestibular syndrome.
                            CT doesn't rule out posterior stroke.</p>
                    </div>
                    <div class="bg-green-50 p-6 rounded-lg">
                        <h3 class="font-bold text-xl mb-3 text-green-800"><i class="fas fa-check-circle mr-2"></i>Case
                            2: The BPPV Success</h3>
                        <p class="mb-3"><strong>Presentation:</strong> 45-year-old with 10-second episodes of vertigo
                            when rolling in bed. Positive Dix-Hallpike.</p>
                        <p class="mb-3"><strong>Correct Action:</strong> Performed Epley maneuver in ED. Symptoms
                            resolved immediately.</p>
                        <p class="text-green-700"><strong>Outcome:</strong> Discharged home, fully recovered. No
                            medications needed.</p>
                        <p class="text-blue-700 font-semibold">Lesson: BPPV can be diagnosed and cured in one ED visit
                            with proper exam and treatment.</p>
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
                <h2 class="section-title">High-Risk Groups for Dizziness</h2>
                <div class="grid grid-cols-2 gap-6">
                    <div class="bg-purple-50 p-6 rounded-lg">
                        <h3 class="font-bold text-xl mb-3 text-purple-800"><i class="fas fa-user-clock mr-2"></i>Elderly
                            Patients</h3>
                        <ul class="space-y-2">
                            <li><strong>Higher Stroke Risk:</strong> Age >60 with vertigo needs HINTS exam</li>
                            <li><strong>Multifactorial:</strong> Often medications, orthostasis, neuropathy combined
                            </li>
                            <li><strong>Fall Risk:</strong> Dizziness is major cause of falls and hip fractures</li>
                            <li><strong>Polypharmacy:</strong> Review all medications for vestibulotoxic agents</li>
                        </ul>
                    </div>
                    <div class="bg-pink-50 p-6 rounded-lg">
                        <h3 class="font-bold text-xl mb-3 text-pink-800"><i class="fas fa-heart mr-2"></i>Cardiac
                            Patients</h3>
                        <ul class="space-y-2">
                            <li><strong>Atrial Fibrillation:</strong> High risk for cardioembolic posterior stroke</li>
                            <li><strong>Presyncope vs Vertigo:</strong> Critical distinction - ECG on all!</li>
                            <li><strong>Orthostatic Hypotension:</strong> Common in patients on antihypertensives</li>
                            <li><strong>Pacemaker Issues:</strong> Can cause presyncope</li>
                        </ul>
                    </div>
                    <div class="bg-indigo-50 p-6 rounded-lg">
                        <h3 class="font-bold text-xl mb-3 text-indigo-800"><i class="fas fa-headache mr-2"></i>Migraine
                            History</h3>
                        <ul class="space-y-2">
                            <li><strong>Vestibular Migraine:</strong> Common cause of recurrent vertigo</li>
                            <li><strong>May Lack Headache:</strong> Can present as isolated vertigo</li>
                            <li><strong>Diagnosis of Exclusion:</strong> Rule out central causes first</li>
                            <li><strong>Treatment:</strong> Migraine prophylaxis often helps</li>
                        </ul>
                    </div>
                    <div class="bg-teal-50 p-6 rounded-lg">
                        <h3 class="font-bold text-xl mb-3 text-teal-800"><i class="fas fa-procedures mr-2"></i>Recent
                            Neck Manipulation</h3>
                        <ul class="space-y-2">
                            <li><strong>Vertebral Dissection:</strong> Can occur after chiropractic manipulation</li>
                            <li><strong>Young Patients:</strong> Higher risk with connective tissue disorders</li>
                            <li><strong>Neck Pain + Vertigo:</strong> Red flag combination</li>
                            <li><strong>Imaging:</strong> CTA neck for diagnosis</li>
                        </ul>
                    </div>
                </div>
                <div class="flex justify-between mt-8"><button class="btn btn-secondary" data-on-click="prevSlide()"><i
                            class="fas fa-arrow-left"></i> Previous</button><button class="btn"
                        data-on-click="nextSlide()">Next <i class="fas fa-arrow-right"></i></button></div>
            </div>
        </div>
    </div>

    <!-- Slide 12: Diagnostic Algorithm -->
    <div class="slide" id="slide12">
        <div class="container">
            <div class="header">
                <h1>Diagnostic Algorithm</h1>
                <p>Systematic Approach to Dizziness</p>
            </div>
            <div class="content">
                <h2 class="section-title">Decision-Making Framework</h2>
                <div class="space-y-6">
                    <div class="bg-purple-50 p-6 rounded-lg">
                        <h3 class="font-bold text-xl mb-4 text-purple-800"><i class="fas fa-sitemap mr-2"></i>Step 1:
                            Classify the Dizziness</h3>
                        <div class="space-y-2 text-sm">
                            <p><strong>Ask:</strong> "Do you feel like the room is spinning, or like you're about to
                                pass out?"</p>
                            <p><strong>If spinning:</strong> → True Vertigo (vestibular) → Go to Step 2</p>
                            <p><strong>If passing out:</strong> → Presyncope (cardiac workup) → ECG, orthostatics, echo
                            </p>
                            <p><strong>If off-balance:</strong> → Disequilibrium → Neuro exam, med review, gait eval</p>
                        </div>
                    </div>
                    <div class="bg-blue-50 p-6 rounded-lg">
                        <h3 class="font-bold text-xl mb-4 text-blue-800"><i class="fas fa-sitemap mr-2"></i>Step 2:
                            Episodic vs Continuous?</h3>
                        <div class="space-y-2 text-sm">
                            <p><strong>Episodic (seconds):</strong> → BPPV → Dix-Hallpike → If positive, Epley maneuver
                            </p>
                            <p><strong>Episodic (hours):</strong> → Meniere's (with hearing loss) or Vestibular Migraine
                            </p>
                            <p><strong>Continuous (days):</strong> → Acute Vestibular Syndrome → Go to Step 3</p>
                        </div>
                    </div>
                    <div class="bg-red-50 p-6 rounded-lg">
                        <h3 class="font-bold text-xl mb-4 text-red-800"><i class="fas fa-sitemap mr-2"></i>Step 3: HINTS
                            Exam for AVS</h3>
                        <div class="space-y-2 text-sm">
                            <p><strong>All 3 PERIPHERAL:</strong> → Vestibular Neuritis → Symptomatic treatment,
                                follow-up</p>
                            <p><strong>ANY 1 CENTRAL:</strong> → Stroke until proven otherwise → MRI, Neuro consult,
                                admit</p>
                            <p><strong>Remember:</strong> CT misses 80% of posterior strokes in first 24 hours!</p>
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
                <h2 class="section-title">Consultation Triggers for Dizziness</h2>
                <div class="grid grid-cols-2 gap-6">
                    <div class="bg-red-50 p-6 rounded-lg border-l-4 border-red-500">
                        <h3 class="font-bold text-xl mb-3 text-red-800"><i class="fas fa-phone mr-2"></i>Immediate
                            Neurology/Stroke</h3>
                        <ul class="space-y-2 text-red-700">
                            <li>Central HINTS findings</li>
                            <li>New focal neurologic deficits</li>
                            <li>Severe headache with vertigo</li>
                            <li>Ataxia - cannot walk unassisted</li>
                            <li>Vertebral/basilar artery dissection</li>
                            <li>Cerebellar hemorrhage on CT</li>
                        </ul>
                    </div>
                    <div class="bg-yellow-50 p-6 rounded-lg border-l-4 border-yellow-500">
                        <h3 class="font-bold text-xl mb-3 text-yellow-800"><i class="fas fa-clock mr-2"></i>Urgent
                            Consultation</h3>
                        <ul class="space-y-2 text-yellow-700">
                            <li>HINTS inconclusive - MRI needed</li>
                            <li>Elderly + new vertigo + stroke risk</li>
                            <li>Vertigo + new hearing loss</li>
                            <li>Failed Epley maneuver (multiple attempts)</li>
                            <li>Prolonged vertigo >1 week</li>
                        </ul>
                    </div>
                    <div class="bg-blue-50 p-6 rounded-lg border-l-4 border-blue-500">
                        <h3 class="font-bold text-xl mb-3 text-blue-800"><i
                                class="fas fa-stethoscope mr-2"></i>Specialty Consultation</h3>
                        <ul class="space-y-2 text-blue-700">
                            <li>ENT/Otology: Meniere's, hearing loss</li>
                            <li>Cardiology: Presyncope, arrhythmia</li>
                            <li>Neurology: Vestibular migraine, MS</li>
                            <li>PT/Vestibular Rehab: Persistent disequilibrium</li>
                        </ul>
                    </div>
                    <div class="bg-green-50 p-6 rounded-lg border-l-4 border-green-500">
                        <h3 class="font-bold text-xl mb-3 text-green-800"><i class="fas fa-home mr-2"></i>Safe for
                            Discharge</h3>
                        <ul class="space-y-2 text-green-700">
                            <li>BPPV resolved with Epley</li>
                            <li>Vestibular neuritis with improving symptoms</li>
                            <li>Benign HINTS with peripheral pattern</li>
                            <li>Reliable follow-up within 48-72 hours</li>
                        </ul>
                    </div>
                </div>
                <div class="flex justify-between mt-8"><button class="btn btn-secondary" data-on-click="prevSlide()"><i
                            class="fas fa-arrow-left"></i> Previous</button><button class="btn"
                        data-on-click="nextSlide()">Next <i class="fas fa-arrow-right"></i></button></div>
            </div>
        </div>
    </div>

    <!-- Slide 14: Vestibular Neuritis -->
    <div class="slide" id="slide14">
        <div class="container">
            <div class="header">
                <h1>Vestibular Neuritis</h1>
                <p>The Most Common Acute Vestibular Syndrome</p>
            </div>
            <div class="content">
                <h2 class="section-title">Diagnosis and Management</h2>
                <div class="grid grid-cols-2 gap-6">
                    <div>
                        <h3 class="font-bold text-xl mb-3 text-purple-800"><i
                                class="fas fa-virus mr-2"></i>Pathophysiology</h3>
                        <ul class="list-disc pl-5 space-y-2">
                            <li><strong>Cause:</strong> Viral inflammation of vestibular nerve (HSV reactivation)</li>
                            <li><strong>Onset:</strong> Sudden severe vertigo, often upon waking</li>
                            <li><strong>Duration:</strong> Days to weeks (improves gradually)</li>
                            <li><strong>Key Feature:</strong> NO hearing loss (distinguishes from labyrinthitis)</li>
                        </ul>
                    </div>
                    <div>
                        <h3 class="font-bold text-xl mb-3 text-teal-800"><i class="fas fa-stethoscope mr-2"></i>Clinical
                            Findings</h3>
                        <ul class="list-disc pl-5 space-y-2">
                            <li><strong>HINTS:</strong> All 3 peripheral (abnormal HI, uni-directional nystagmus, no
                                skew)</li>
                            <li><strong>Nystagmus:</strong> Horizontal, fast phase away from lesion</li>
                            <li><strong>Gait:</strong> Falls toward affected side</li>
                            <li><strong>Hearing:</strong> NORMAL (check with finger rub test)</li>
                        </ul>
                    </div>
                </div>
                <div class="highlight-box mt-6 bg-purple-50 border-purple-500">
                    <h3 class="font-bold text-lg text-purple-800"><i class="fas fa-prescription"></i> Treatment Protocol
                    </h3>
                    <p class="text-purple-700"><strong>Acute Phase (Days 1-3):</strong> Vestibular suppressants
                        (meclizine, dimenhydrinate). <strong>Early Mobilization:</strong> Begin vestibular exercises as
                        soon as tolerated. <strong>Consider:</strong> Prednisone 1mg/kg x 7 days (controversial but may
                        help if within 72 hours). <strong>Stop suppressants after 2-3 days</strong> to allow
                        compensation.</p>
                </div>
                <div class="flex justify-between mt-8"><button class="btn btn-secondary" data-on-click="prevSlide()"><i
                            class="fas fa-arrow-left"></i> Previous</button><button class="btn"
                        data-on-click="nextSlide()">Next <i class="fas fa-arrow-right"></i></button></div>
            </div>
        </div>
    </div>

    <!-- Slide 15: Meniere's Disease -->
    <div class="slide" id="slide15">
        <div class="container">
            <div class="header">
                <h1>Meniere's Disease</h1>
                <p>The Triad of Episodic Vertigo</p>
            </div>
            <div class="content">
                <h2 class="section-title">Diagnosis and ED Management</h2>
                <div class="grid grid-cols-3 gap-4 mb-6">
                    <div class="bg-purple-50 p-4 rounded-lg text-center">
                        <i class="fas fa-sync-alt text-3xl text-purple-600 mb-2"></i>
                        <h3 class="font-bold text-purple-800">Episodic Vertigo</h3>
                        <p class="text-sm text-purple-700">20 min to 12 hours</p>
                    </div>
                    <div class="bg-blue-50 p-4 rounded-lg text-center">
                        <i class="fas fa-deaf text-3xl text-blue-600 mb-2"></i>
                        <h3 class="font-bold text-blue-800">Hearing Loss</h3>
                        <p class="text-sm text-blue-700">Low frequency, fluctuating</p>
                    </div>
                    <div class="bg-green-50 p-4 rounded-lg text-center">
                        <i class="fas fa-volume-up text-3xl text-green-600 mb-2"></i>
                        <h3 class="font-bold text-green-800">Tinnitus + Fullness</h3>
                        <p class="text-sm text-green-700">Roaring, ear pressure</p>
                    </div>
                </div>
                <div class="bg-gray-50 p-6 rounded-lg">
                    <h3 class="font-bold text-xl mb-4 text-gray-800"><i class="fas fa-stethoscope mr-2"></i>ED Role</h3>
                    <ul class="space-y-2">
                        <li><strong>Acute Episode:</strong> Treat with vestibular suppressants + antiemetics</li>
                        <li><strong>Key Distinction:</strong> Unlike BPPV, episodes last hours (not seconds)</li>
                        <li><strong>Hearing Test:</strong> Check for unilateral hearing loss (finger rub)</li>
                        <li><strong>Refer:</strong> ENT/Otology for formal audiogram and long-term management</li>
                    </ul>
                </div>
                <div class="flex justify-between mt-8"><button class="btn btn-secondary" data-on-click="prevSlide()"><i
                            class="fas fa-arrow-left"></i> Previous</button><button class="btn"
                        data-on-click="nextSlide()">Next <i class="fas fa-arrow-right"></i></button></div>
            </div>
        </div>
    </div>

    <!-- Slide 16: Vestibular Migraine -->
    <div class="slide" id="slide16">
        <div class="container">
            <div class="header">
                <h1>Vestibular Migraine</h1>
                <p>The Hidden Cause of Recurrent Vertigo</p>
            </div>
            <div class="content">
                <h2 class="section-title">Diagnosis of Exclusion</h2>
                <div class="grid grid-cols-2 gap-6">
                    <div class="bg-indigo-50 p-6 rounded-lg">
                        <h3 class="font-bold text-xl mb-3 text-indigo-800"><i
                                class="fas fa-head-side-virus mr-2"></i>Diagnostic Criteria</h3>
                        <ul class="space-y-2">
                            <li>≥5 episodes of vestibular symptoms (5 min to 72 hours)</li>
                            <li>History of migraine (with or without aura)</li>
                            <li>≥50% of episodes have migrainous features</li>
                            <li>No better explanation for symptoms</li>
                        </ul>
                    </div>
                    <div class="bg-pink-50 p-6 rounded-lg">
                        <h3 class="font-bold text-xl mb-3 text-pink-800"><i
                                class="fas fa-exclamation-circle mr-2"></i>Key Points</h3>
                        <ul class="space-y-2">
                            <li><strong>May NOT have headache!</strong> 30% present with isolated vertigo</li>
                            <li>Look for photo/phonophobia, visual aura</li>
                            <li>More common in women</li>
                            <li>Triggers: stress, sleep deprivation, certain foods</li>
                        </ul>
                    </div>
                </div>
                <div class="highlight-box mt-6 bg-yellow-50 border-yellow-500">
                    <h3 class="font-bold text-lg text-yellow-800"><i class="fas fa-exclamation-triangle"></i> ED
                        Approach</h3>
                    <p class="text-yellow-700">This is a diagnosis of EXCLUSION in the ED. First rule out central causes
                        with HINTS exam if acute. Treat acutely with antiemetics + migraine abortives (triptans if no
                        contraindications). Refer for outpatient migraine prophylaxis.</p>
                </div>
                <div class="flex justify-between mt-8"><button class="btn btn-secondary" data-on-click="prevSlide()"><i
                            class="fas fa-arrow-left"></i> Previous</button><button class="btn"
                        data-on-click="nextSlide()">Next <i class="fas fa-arrow-right"></i></button></div>
            </div>
        </div>
    </div>

    <!-- Slide 17: Medication-Induced Dizziness -->
    <div class="slide" id="slide17">
        <div class="container">
            <div class="header">
                <h1>Medication-Induced Dizziness</h1>
                <p>Iatrogenic Causes to Consider</p>
            </div>
            <div class="content">
                <h2 class="section-title">Common Offending Medications</h2>
                <div class="grid grid-cols-2 gap-6">
                    <div class="bg-red-50 p-6 rounded-lg">
                        <h3 class="font-bold text-xl mb-3 text-red-800"><i class="fas fa-pills mr-2"></i>Vestibulotoxic
                            Agents</h3>
                        <ul class="space-y-2 text-red-700">
                            <li><strong>Aminoglycosides:</strong> Gentamicin, streptomycin (permanent)</li>
                            <li><strong>Loop Diuretics:</strong> Furosemide (especially IV, high dose)</li>
                            <li><strong>Chemotherapy:</strong> Cisplatin, carboplatin</li>
                            <li><strong>Aspirin:</strong> High doses (tinnitus is warning sign)</li>
                        </ul>
                    </div>
                    <div class="bg-orange-50 p-6 rounded-lg">
                        <h3 class="font-bold text-xl mb-3 text-orange-800"><i class="fas fa-brain mr-2"></i>CNS Effects
                        </h3>
                        <ul class="space-y-2 text-orange-700">
                            <li><strong>Antihypertensives:</strong> Orthostatic hypotension</li>
                            <li><strong>Sedatives/Benzos:</strong> Central dizziness, ataxia</li>
                            <li><strong>Anticonvulsants:</strong> Phenytoin, carbamazepine</li>
                            <li><strong>Antipsychotics:</strong> Extrapyramidal effects</li>
                        </ul>
                    </div>
                </div>
                <div class="highlight-box mt-6 bg-purple-50 border-purple-500">
                    <h3 class="font-bold text-lg text-purple-800"><i class="fas fa-stethoscope"></i> Clinical Approach
                    </h3>
                    <p class="text-purple-700"><strong>Always review medication list!</strong> Ask about recent
                        medication changes, new prescriptions, or dosage adjustments. Many cases of "unexplained
                        dizziness" in elderly are polypharmacy-related.</p>
                </div>
                <div class="flex justify-between mt-8"><button class="btn btn-secondary" data-on-click="prevSlide()"><i
                            class="fas fa-arrow-left"></i> Previous</button><button class="btn"
                        data-on-click="nextSlide()">Next <i class="fas fa-arrow-right"></i></button></div>
            </div>
        </div>
    </div>

    <!-- Slide 18: Discharge Instructions -->
    <div class="slide" id="slide18">
        <div class="container">
            <div class="header">
                <h1>Discharge Instructions</h1>
                <p>Setting Up for Success</p>
            </div>
            <div class="content">
                <h2 class="section-title">Safe Discharge Planning for Vertigo</h2>
                <div class="grid grid-cols-2 gap-6">
                    <div>
                        <h3 class="font-bold text-xl mb-3 text-green-800"><i class="fas fa-file-medical mr-2"></i>Return
                            Precautions</h3>
                        <ul class="list-disc pl-5 space-y-2">
                            <li><strong>Immediate return:</strong> New weakness, slurred speech, vision changes</li>
                            <li><strong>Same-day return:</strong> Worsening headache, neck pain, ataxia</li>
                            <li><strong>24-48 hours:</strong> Symptoms not improving or getting worse</li>
                            <li><strong>Specify:</strong> Do NOT drive until vertigo resolves</li>
                        </ul>
                    </div>
                    <div>
                        <h3 class="font-bold text-xl mb-3 text-blue-800"><i
                                class="fas fa-prescription-bottle mr-2"></i>Medication Guidelines</h3>
                        <ul class="list-disc pl-5 space-y-2">
                            <li><strong>Meclizine:</strong> 12.5-25mg TID PRN for 2-3 days ONLY</li>
                            <li><strong>Ondansetron:</strong> For nausea if needed</li>
                            <li><strong>Avoid:</strong> Benzodiazepines (delay compensation)</li>
                            <li><strong>Encourage:</strong> Early mobilization and vestibular exercises</li>
                        </ul>
                    </div>
                </div>
                <div class="highlight-box mt-6 bg-yellow-50 border-yellow-500">
                    <h3 class="font-bold text-lg text-yellow-800"><i class="fas fa-notes-medical"></i> Follow-Up
                        Recommendations</h3>
                    <p class="text-yellow-700"><strong>BPPV:</strong> ENT or vestibular PT if Epley unsuccessful.
                        <strong>Vestibular Neuritis:</strong> PCP in 1 week, consider PT referral. <strong>Recurrent
                            Vertigo:</strong> Neurology for possible vestibular migraine. <strong>Hearing Loss:</strong>
                        Urgent ENT referral (r/o sudden SNHL).
                    </p>
                </div>
                <div class="flex justify-between mt-8"><button class="btn btn-secondary" data-on-click="prevSlide()"><i
                            class="fas fa-arrow-left"></i> Previous</button><button class="btn"
                        data-on-click="nextSlide()">Next <i class="fas fa-arrow-right"></i></button></div>
            </div>
        </div>
    </div>

    <!-- Slide 19: Vestibular Rehabilitation -->
    <div class="slide" id="slide19">
        <div class="container">
            <div class="header">
                <h1>Vestibular Rehabilitation</h1>
                <p>Recovery and Compensation</p>
            </div>
            <div class="content">
                <h2 class="section-title">Promoting Recovery from Vestibular Disorders</h2>
                <div class="grid grid-cols-2 gap-6">
                    <div class="bg-purple-50 p-6 rounded-lg">
                        <h3 class="font-bold text-xl mb-4 text-purple-800"><i class="fas fa-running mr-2"></i>Vestibular
                            Exercises</h3>
                        <ul class="space-y-2">
                            <li><strong>Gaze Stabilization:</strong> Focus on target while moving head</li>
                            <li><strong>Balance Training:</strong> Standing on foam, tandem walking</li>
                            <li><strong>Habituation:</strong> Repeated movements to reduce sensitivity</li>
                            <li><strong>General Conditioning:</strong> Walking, safe mobility</li>
                        </ul>
                    </div>
                    <div class="bg-blue-50 p-6 rounded-lg">
                        <h3 class="font-bold text-xl mb-4 text-blue-800"><i class="fas fa-check-circle mr-2"></i>Key
                            Principles</h3>
                        <ul class="space-y-2">
                            <li><strong>Early Mobilization:</strong> Begin as soon as acute symptoms subside</li>
                            <li><strong>Consistent Practice:</strong> 10-20 minutes, 2-3x daily</li>
                            <li><strong>Symptom Provocation:</strong> Exercises should provoke mild dizziness</li>
                            <li><strong>Stop Suppressants:</strong> Meclizine delays compensation</li>
                        </ul>
                    </div>
                </div>
                <div class="highlight-box mt-6 bg-green-50 border-green-500">
                    <h3 class="font-bold text-lg text-green-800"><i class="fas fa-user-md"></i> Referral for Vestibular
                        PT</h3>
                    <p class="text-green-700">Consider vestibular physical therapy referral for: persistent symptoms >2
                        weeks, failed Epley maneuver, recurrent BPPV, or chronic disequilibrium. PT is evidence-based
                        and effective!</p>
                </div>
                <div class="flex justify-between mt-8"><button class="btn btn-secondary" data-on-click="prevSlide()"><i
                            class="fas fa-arrow-left"></i> Previous</button><button class="btn"
                        data-on-click="nextSlide()">Next <i class="fas fa-arrow-right"></i></button></div>
            </div>
        </div>
    </div>

    <!-- Slide 20: Differential Diagnosis Summary -->
    <div class="slide" id="slide20">
        <div class="container">
            <div class="header">
                <h1>Differential Diagnosis</h1>
                <p>Quick Reference Table</p>
            </div>
            <div class="content">
                <h2 class="section-title">Comparing Common Causes of Vertigo</h2>
                <div class="overflow-x-auto">
                    <table class="w-full border-collapse border border-gray-300 bg-white text-sm">
                        <thead class="bg-purple-100">
                            <tr>
                                <th class="border border-gray-300 p-2 text-left font-bold">Condition</th>
                                <th class="border border-gray-300 p-2 text-left font-bold">Duration</th>
                                <th class="border border-gray-300 p-2 text-left font-bold">Trigger</th>
                                <th class="border border-gray-300 p-2 text-left font-bold">Key Features</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr class="hover:bg-gray-50">
                                <td class="border border-gray-300 p-2 font-bold text-blue-700">BPPV</td>
                                <td class="border border-gray-300 p-2">Seconds</td>
                                <td class="border border-gray-300 p-2">Head position</td>
                                <td class="border border-gray-300 p-2">+ Dix-Hallpike, treatable with Epley</td>
                            </tr>
                            <tr class="hover:bg-gray-50">
                                <td class="border border-gray-300 p-2 font-bold text-green-700">Vestibular Neuritis</td>
                                <td class="border border-gray-300 p-2">Days to weeks</td>
                                <td class="border border-gray-300 p-2">Continuous</td>
                                <td class="border border-gray-300 p-2">Peripheral HINTS, no hearing loss</td>
                            </tr>
                            <tr class="hover:bg-gray-50">
                                <td class="border border-gray-300 p-2 font-bold text-purple-700">Meniere's</td>
                                <td class="border border-gray-300 p-2">20 min - 12 hr</td>
                                <td class="border border-gray-300 p-2">Spontaneous</td>
                                <td class="border border-gray-300 p-2">Hearing loss, tinnitus, fullness</td>
                            </tr>
                            <tr class="hover:bg-gray-50">
                                <td class="border border-gray-300 p-2 font-bold text-indigo-700">Vestibular Migraine
                                </td>
                                <td class="border border-gray-300 p-2">5 min - 72 hr</td>
                                <td class="border border-gray-300 p-2">Variable</td>
                                <td class="border border-gray-300 p-2">Migraine history, photo/phonophobia</td>
                            </tr>
                            <tr class="bg-red-50">
                                <td class="border border-gray-300 p-2 font-bold text-red-700">Posterior Stroke</td>
                                <td class="border border-gray-300 p-2">Continuous</td>
                                <td class="border border-gray-300 p-2">Sudden onset</td>
                                <td class="border border-gray-300 p-2">CENTRAL HINTS, ataxia, 5 D's</td>
                            </tr>
                        </tbody>
                    </table>
                </div>
                <div class="flex justify-between mt-8"><button class="btn btn-secondary" data-on-click="prevSlide()"><i
                            class="fas fa-arrow-left"></i> Previous</button><button class="btn"
                        data-on-click="nextSlide()">Next <i class="fas fa-arrow-right"></i></button></div>
            </div>
        </div>
    </div>

    <!-- Slide 21: HINTS Summary -->
    <div class="slide" id="slide21">
        <div class="container">
            <div class="header">
                <h1>HINTS Exam: Quick Reference</h1>
                <p>The Critical Bedside Tool</p>
            </div>
            <div class="content">
                <h2 class="section-title">Central vs Peripheral at a Glance</h2>
                <div class="overflow-x-auto mb-6">
                    <table class="w-full border-collapse border border-gray-300 bg-white">
                        <thead class="bg-purple-100">
                            <tr>
                                <th class="border border-gray-300 p-3 text-left font-bold">Component</th>
                                <th class="border border-gray-300 p-3 text-left font-bold text-green-700">PERIPHERAL
                                    (Safe)</th>
                                <th class="border border-gray-300 p-3 text-left font-bold text-red-700">CENTRAL
                                    (Dangerous)</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td class="border border-gray-300 p-3 font-bold">Head Impulse</td>
                                <td class="border border-gray-300 p-3 bg-green-50">ABNORMAL (corrective saccade)</td>
                                <td class="border border-gray-300 p-3 bg-red-50">NORMAL (no saccade) ⚠️</td>
                            </tr>
                            <tr>
                                <td class="border border-gray-300 p-3 font-bold">Nystagmus</td>
                                <td class="border border-gray-300 p-3 bg-green-50">Unidirectional, horizontal</td>
                                <td class="border border-gray-300 p-3 bg-red-50">Direction-changing, vertical ⚠️</td>
                            </tr>
                            <tr>
                                <td class="border border-gray-300 p-3 font-bold">Test of Skew</td>
                                <td class="border border-gray-300 p-3 bg-green-50">ABSENT (no vertical misalignment)
                                </td>
                                <td class="border border-gray-300 p-3 bg-red-50">PRESENT (skew deviation) ⚠️</td>
                            </tr>
                        </tbody>
                    </table>
                </div>
                <div class="highlight-box bg-red-50 border-red-500">
                    <h3 class="font-bold text-lg text-red-800"><i class="fas fa-exclamation-triangle mr-2"></i>Remember:
                        Any ONE Central Finding = Stroke Until Proven Otherwise</h3>
                    <p class="text-red-700">HINTS is 98% sensitive for stroke in AVS - more sensitive than early CT or
                        even early MRI! Trust your exam, get emergent MRI, and consult neurology if any central
                        findings.</p>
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
                <p>Mastering Dizziness & Vertigo</p>
            </div>
            <div class="content">
                <h2 class="section-title">Essential Takeaways</h2>
                <div class="grid grid-cols-3 gap-4 mb-6">
                    <div class="bg-purple-50 p-4 rounded-lg text-center">
                        <i class="fas fa-brain text-3xl text-purple-600 mb-2"></i>
                        <h3 class="font-bold text-purple-800">Central vs Peripheral</h3>
                        <p class="text-sm text-purple-700">The critical first question</p>
                    </div>
                    <div class="bg-blue-50 p-4 rounded-lg text-center">
                        <i class="fas fa-eye text-3xl text-blue-600 mb-2"></i>
                        <h3 class="font-bold text-blue-800">Master the HINTS</h3>
                        <p class="text-sm text-blue-700">98% sensitive for stroke</p>
                    </div>
                    <div class="bg-green-50 p-4 rounded-lg text-center">
                        <i class="fas fa-sync-alt text-3xl text-green-600 mb-2"></i>
                        <h3 class="font-bold text-green-800">Treat BPPV</h3>
                        <p class="text-sm text-green-700">Epley is 80%+ effective</p>
                    </div>
                </div>
                <div class="bg-gray-50 p-6 rounded-lg">
                    <h3 class="font-bold text-xl mb-4 text-gray-800"><i class="fas fa-graduation-cap mr-2"></i>Dizziness
                        Mastery Checklist</h3>
                    <div class="grid grid-cols-2 gap-4 text-sm">
                        <ul class="space-y-1">
                            <li><i class="fas fa-check text-green-600 mr-2"></i>Classify dizziness type</li>
                            <li><i class="fas fa-check text-green-600 mr-2"></i>Perform HINTS on AVS</li>
                            <li><i class="fas fa-check text-green-600 mr-2"></i>Recognize central red flags</li>
                            <li><i class="fas fa-check text-green-600 mr-2"></i>Diagnose and treat BPPV</li>
                        </ul>
                        <ul class="space-y-1">
                            <li><i class="fas fa-check text-green-600 mr-2"></i>Know when MRI is needed</li>
                            <li><i class="fas fa-check text-green-600 mr-2"></i>Use suppressants sparingly</li>
                            <li><i class="fas fa-check text-green-600 mr-2"></i>Clear discharge instructions</li>
                            <li><i class="fas fa-check text-green-600 mr-2"></i>Refer for vestibular rehab</li>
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
                <h2 class="section-title">A 65-year-old with atrial fibrillation presents with acute onset continuous
                    vertigo. CT head is negative. Which finding on HINTS exam suggests stroke?</h2>
                <div class="space-y-3 mt-6">
                    <div class="quiz-option" data-on-click="selectQuizAnswer(this, 0, 1)">
                        <span class="font-bold mr-3">A.</span>
                        <div>Abnormal head impulse test (corrective saccade)</div>
                    </div>
                    <div class="quiz-option" data-on-click="selectQuizAnswer(this, 1, 1)">
                        <span class="font-bold mr-3">B.</span>
                        <div>Normal head impulse test</div>
                    </div>
                    <div class="quiz-option" data-on-click="selectQuizAnswer(this, 2, 1)">
                        <span class="font-bold mr-3">C.</span>
                        <div>Unidirectional nystagmus</div>
                    </div>
                    <div class="quiz-option" data-on-click="selectQuizAnswer(this, 3, 1)">
                        <span class="font-bold mr-3">D.</span>
                        <div>Nystagmus that suppresses with fixation</div>
                    </div>
                </div>
                <div id="quizExplanation1" class="quiz-explanation mt-6" style="display: none;">
                    <h4>Correct! Normal Head Impulse Test</h4>
                    <p>A NORMAL head impulse test (no corrective saccade) is DANGEROUS and suggests a central cause. In
                        peripheral lesions (like vestibular neuritis), the VOR is disrupted and you see a corrective
                        saccade. A normal test means the brainstem pathways are intact but the problem is central.</p>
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
                <h2 class="section-title">A 50-year-old reports 20-second episodes of vertigo when rolling over in bed.
                    The Dix-Hallpike test is positive. What is the first-line treatment?</h2>
                <div class="space-y-3 mt-6">
                    <div class="quiz-option" data-on-click="selectQuizAnswer(this, 0, 2)">
                        <span class="font-bold mr-3">A.</span>
                        <div>Meclizine 25mg TID for 1 week</div>
                    </div>
                    <div class="quiz-option" data-on-click="selectQuizAnswer(this, 1, 2)">
                        <span class="font-bold mr-3">B.</span>
                        <div>MRI brain with contrast</div>
                    </div>
                    <div class="quiz-option" data-on-click="selectQuizAnswer(this, 2, 2)">
                        <span class="font-bold mr-3">C.</span>
                        <div>Epley maneuver (canalith repositioning)</div>
                    </div>
                    <div class="quiz-option" data-on-click="selectQuizAnswer(this, 3, 2)">
                        <span class="font-bold mr-3">D.</span>
                        <div>Prednisone taper</div>
                    </div>
                </div>
                <div id="quizExplanation2" class="quiz-explanation mt-6" style="display: none;">
                    <h4>Correct! Epley Maneuver</h4>
                    <p>The Epley maneuver is the first-line treatment for posterior canal BPPV and is 70-80% effective
                        with a single attempt. Vestibular suppressants like meclizine are not needed if the Epley works,
                        and they can delay vestibular compensation if used long-term.</p>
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
                <h2 class="section-title">What percentage of posterior circulation strokes are missed by CT scan in the
                    first 24 hours?</h2>
                <div class="space-y-3 mt-6">
                    <div class="quiz-option" data-on-click="selectQuizAnswer(this, 0, 3)">
                        <span class="font-bold mr-3">A.</span>
                        <div>10%</div>
                    </div>
                    <div class="quiz-option" data-on-click="selectQuizAnswer(this, 1, 3)">
                        <span class="font-bold mr-3">B.</span>
                        <div>80%</div>
                    </div>
                    <div class="quiz-option" data-on-click="selectQuizAnswer(this, 2, 3)">
                        <span class="font-bold mr-3">C.</span>
                        <div>25%</div>
                    </div>
                    <div class="quiz-option" data-on-click="selectQuizAnswer(this, 3, 3)">
                        <span class="font-bold mr-3">D.</span>
                        <div>50%</div>
                    </div>
                </div>
                <div id="quizExplanation3" class="quiz-explanation mt-6" style="display: none;">
                    <h4>Correct! 80%</h4>
                    <p>CT scan misses approximately 80% of posterior circulation strokes in the first 24 hours. This is
                        why the HINTS exam is so critical - it is more sensitive than early CT for detecting posterior
                        stroke. MRI with DWI is the gold standard if central cause is suspected.</p>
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
                <h2 class="section-title">A patient presents with vertigo, horizontal nystagmus that changes direction
                    when looking left vs right, and no corrective saccade on head impulse. What is the most likely
                    diagnosis?</h2>
                <div class="space-y-3 mt-6">
                    <div class="quiz-option" data-on-click="selectQuizAnswer(this, 0, 4)">
                        <span class="font-bold mr-3">A.</span>
                        <div>BPPV</div>
                    </div>
                    <div class="quiz-option" data-on-click="selectQuizAnswer(this, 1, 4)">
                        <span class="font-bold mr-3">B.</span>
                        <div>Vestibular Neuritis</div>
                    </div>
                    <div class="quiz-option" data-on-click="selectQuizAnswer(this, 2, 4)">
                        <span class="font-bold mr-3">C.</span>
                        <div>Posterior Circulation Stroke</div>
                    </div>
                    <div class="quiz-option" data-on-click="selectQuizAnswer(this, 3, 4)">
                        <span class="font-bold mr-3">D.</span>
                        <div>Meniere's Disease</div>
                    </div>
                </div>
                <div id="quizExplanation4" class="quiz-explanation mt-6" style="display: none;">
                    <h4>Correct! Posterior Circulation Stroke</h4>
                    <p>Direction-changing nystagmus (bidirectional) is a central sign. Combined with a normal head
                        impulse test (no saccade), this is highly concerning for a central cause like posterior stroke.
                        In peripheral lesions, nystagmus is unidirectional and the head impulse test is abnormal.</p>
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
                <h2 class="section-title">How long should vestibular suppressants (like meclizine) typically be used for
                    peripheral vertigo?</h2>
                <div class="space-y-3 mt-6">
                    <div class="quiz-option" data-on-click="selectQuizAnswer(this, 0, 5)">
                        <span class="font-bold mr-3">A.</span>
                        <div>2-3 days only</div>
                    </div>
                    <div class="quiz-option" data-on-click="selectQuizAnswer(this, 1, 5)">
                        <span class="font-bold mr-3">B.</span>
                        <div>1-2 weeks</div>
                    </div>
                    <div class="quiz-option" data-on-click="selectQuizAnswer(this, 2, 5)">
                        <span class="font-bold mr-3">C.</span>
                        <div>1 month</div>
                    </div>
                    <div class="quiz-option" data-on-click="selectQuizAnswer(this, 3, 5)">
                        <span class="font-bold mr-3">D.</span>
                        <div>Indefinitely until symptoms resolve</div>
                    </div>
                </div>
                <div id="quizExplanation5" class="quiz-explanation mt-6" style="display: none;">
                    <h4>Correct! 2-3 days only</h4>
                    <p>Vestibular suppressants should only be used for 2-3 days maximum. Prolonged use delays vestibular
                        compensation and can actually prolong recovery. Encourage early mobilization and vestibular
                        rehabilitation exercises instead.</p>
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
                <p>Dizziness Evaluation - References & Final Assessment</p>
            </div>
            <div class="content">
                <h2 class="section-title">Key Guidelines and Studies</h2>
                <div class="grid grid-cols-2 gap-6 mb-8">
                    <div class="bg-blue-50 p-4 rounded-lg">
                        <h4 class="font-bold text-blue-800">Bárány Society Classification</h4>
                        <ul class="space-y-1 text-sm">
                            <li>• Acute Vestibular Syndrome (AVS)</li>
                            <li>• Episodic Vestibular Syndrome (EVS)</li>
                            <li>• HINTS Exam implementation</li>
                        </ul>
                    </div>
                    <div class="bg-green-50 p-4 rounded-lg">
                        <h4 class="font-bold text-green-800">GRACE-3 Guidelines (2023)</h4>
                        <ul class="space-y-1 text-sm">
                            <li>• Acute Dizziness Management</li>
                            <li>• Stroke vs. Peripheral Causes</li>
                            <li>• Dix-Hallpike & Epley Maneuvers</li>
                        </ul>
                    </div>
                </div>

                <div class="text-center">
                    <div class="bg-green-50 p-8 rounded-lg mb-6">
                        <i class="fas fa-trophy text-6xl text-green-600 mb-4"></i>
                        <h2 class="text-2xl font-bold text-green-800 mb-2">Congratulations!</h2>
                        <p class="text-lg text-green-700">You have successfully completed the Dizziness & Vertigo
                            Evaluation course.</p>
                    </div>
                    <button class="btn" data-on-click="handleCourseCompletion()">Complete Course</button>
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

        function showSlide(slideNumber) {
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
            try {
                if (currentSlide < totalSlides) {
                    showSlide(currentSlide + 1);
                }
            } catch (error) {
                console.error('Error in nextSlide:', error);
                alert('Navigation error. Please refresh the page.');
            }
        }
        function prevSlide() { if (currentSlide > 1) showSlide(currentSlide - 1); }

        function showDetails(type) {
            const detailsContainer = document.getElementById('details');
            let content = '';
            switch (type) {
                case 'vertigo':
                    content = `<div class="p-4 bg-purple-50 rounded-lg border-l-4 border-purple-500">
                                <h3 class="font-bold text-xl text-purple-700 mb-2">True Vertigo</h3>
                                <p><strong>Definition:</strong> Illusion of movement - the room is spinning or the patient feels like they are spinning.</p>
                                <p><strong>Key Point:</strong> Always vestibular in origin (either peripheral or central). Focus your exam on distinguishing BPPV, vestibular neuritis, or posterior stroke.</p>
                                <p class="mt-2"><strong>Clinical Pearl:</strong> If the patient can't walk, it's more likely peripheral (vestibular neuritis). Central lesions often have milder symptoms but more worrisome signs.</p></div>`;
                    break;
                case 'presyncope':
                    content = `<div class="p-4 bg-red-50 rounded-lg border-l-4 border-red-500">
                                <h3 class="font-bold text-xl text-red-700 mb-2">Presyncope</h3>
                                <p><strong>Definition:</strong> The feeling of almost passing out or fainting. "Like I'm about to black out."</p>
                                <p><strong>Key Point:</strong> Think CARDIOVASCULAR causes - arrhythmia, orthostatic hypotension, aortic stenosis, hypovolemia.</p>
                                <p class="mt-2"><strong>Workup:</strong> ECG, orthostatic vitals, consider echo. This is NOT vestibular!</p></div>`;
                    break;
                case 'disequilibrium':
                    content = `<div class="p-4 bg-blue-50 rounded-lg border-l-4 border-blue-500">
                                <h3 class="font-bold text-xl text-blue-700 mb-2">Disequilibrium</h3>
                                <p><strong>Definition:</strong> Sense of imbalance or unsteadiness, particularly when walking. "I feel off-balance."</p>
                                <p><strong>Key Point:</strong> Often multifactorial in elderly - peripheral neuropathy, Parkinsonism, medications, visual impairment.</p>
                                <p class="mt-2"><strong>Approach:</strong> Review medications, check gait, assess for neuropathy. Consider PT referral.</p></div>`;
                    break;
                case 'lightheaded':
                    content = `<div class="p-4 bg-gray-50 rounded-lg border-l-4 border-gray-500">
                                <h3 class="font-bold text-xl text-gray-700 mb-2">Non-Specific Lightheadedness</h3>
                                <p><strong>Definition:</strong> Vague, hard to describe sensation. Patient may struggle to explain what they feel.</p>
                                <p><strong>Key Point:</strong> Consider anxiety, hyperventilation, medication side effects, metabolic causes (hypoglycemia, anemia).</p>
                                <p class="mt-2"><strong>Tip:</strong> Ask "Do you feel like the room is spinning?" to help differentiate from true vertigo.</p></div>`;
                    break;
            }
            detailsContainer.innerHTML = content;
            detailsContainer.scrollIntoView({ behavior: 'smooth', block: 'center' });
        }

        function selectQuizAnswer(element, selectedIndex, questionNumber) {
            const options = element.parentNode.querySelectorAll('.quiz-option');
            const correctAnswers = [1, 2, 1, 2, 0]; // Correct answers for questions 1-5 (0-indexed: B, C, B, C, A)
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
            document.getElementById('details').innerHTML = '';
            const authorBox = document.getElementById('author-box');
            if (authorBox) authorBox.style.display = 'flex';
            showSlide(1);
        }

        function showRedFlagDetails(type) {
            const detailsContainer = document.getElementById('redflag-details');
            let content = '';
            switch (type) {
                case 'stroke':
                    content = `<div class="p-4 bg-red-100 rounded-lg border-l-4 border-red-500"><h3 class="font-bold text-xl text-red-700 mb-2">Posterior Circulation Stroke</h3><p>Up to 25% present with isolated vertigo. HINTS exam is 98% sensitive. If any HINTS component is "central," get urgent MRI (CT misses 80% of posterior strokes in first 24 hours).</p></div>`;
                    break;
                case 'hemorrhage':
                    content = `<div class="p-4 bg-red-100 rounded-lg border-l-4 border-red-500"><h3 class="font-bold text-xl text-red-700 mb-2">Cerebellar Hemorrhage</h3><p>Severe vertigo, headache, vomiting, ataxia. Can deteriorate rapidly due to brainstem compression. CT head will show hemorrhage. May need emergent neurosurgery.</p></div>`;
                    break;
                case 'dissection':
                    content = `<div class="p-4 bg-red-100 rounded-lg border-l-4 border-red-500"><h3 class="font-bold text-xl text-red-700 mb-2">Vertebral Artery Dissection</h3><p>Young patient, neck pain, recent trauma or chiropractic manipulation. May have Horner's syndrome. CTA neck for diagnosis. Anticoagulation or antiplatelet therapy required.</p></div>`;
                    break;
                case 'cardiac':
                    content = `<div class="p-4 bg-red-100 rounded-lg border-l-4 border-red-500"><h3 class="font-bold text-xl text-red-700 mb-2">Cardiac Causes (Presyncope)</h3><p>Arrhythmia (Afib, VT, heart block), orthostatic hypotension, PE, aortic stenosis. Get ECG on all "dizzy" patients. Check orthostatic vitals. Remember: this is NOT vestibular!</p></div>`;
                    break;
            }
            detailsContainer.innerHTML = content;
            detailsContainer.scrollIntoView({ behavior: 'smooth', block: 'center' });
        }
    

</script>
</body>

</html>