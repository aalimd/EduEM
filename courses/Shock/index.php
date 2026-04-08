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
$courseTitle = 'Approach to Shock';
$courseSubtitle = 'Clinical Assessment & Management';
$courseId = (int) ($course_id ?? 0);
$authorName = 'AAliMD';
$courseYear = '2026';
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
            background: linear-gradient(135deg, var(--primary), #991b1b);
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
            background: #fef2f2;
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
            display: flex;
            align-items: center;
        }

        .quiz-option:hover {
            border-color: var(--primary);
        }

        .quiz-option.selected.correct {
            background-color: #dcfce7;
            border-color: var(--success);
            color: #15803d;
            font-weight: 600;
        }

        .quiz-option.selected.incorrect {
            background-color: #fee2e2;
            border-color: #dc2626;
            color: #b91c1c;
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
        }

        .complete-btn {
            position: fixed;
            bottom: 20px;
            left: 50%;
            transform: translateX(-50%);
            background: linear-gradient(135deg, #10b981, #059669);
            /* Keep green for standard "complete" action */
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

        /* Responsive */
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
            if (e.target.tagName === 'INPUT' || e.target.tagName === 'TEXTAREA' || e.target.isContentEditable) return;
            if (e.key === 'ArrowRight' || e.key === 'ArrowDown') { e.preventDefault(); nextSlide(); return; }
            if (e.key === 'ArrowLeft' || e.key === 'ArrowUp') { e.preventDefault(); prevSlide(); return; }
            if (e.key === 'Home') { e.preventDefault(); showSlide(1); return; }
            if (e.key === 'End') { e.preventDefault(); showSlide(totalSlides); return; }
            if (e.ctrlKey || e.metaKey) {
                if (['c', 'C', 's', 'S', 'u', 'U'].includes(e.key)) {
                    e.preventDefault();
                    alert('Copying content is disabled.');
                }
            }
        });

        function closeAuthorBox() { document.getElementById('author-box').style.display = 'none'; }
        function showCopyrightInfo() { alert('© 2026 Emergency Medicine Education Platform\n\nAll content is for educational purposes only and is not intended as medical advice.\n\nCreated by AAliMD 🇸🇦\n\nReferences and guidelines cited are current as of 2026.'); }
        function handleCourseCompletion() {
            let courseId = <?php echo (int) ($course_id ?? 0); ?>;
            const csrfToken = '<?php echo htmlspecialchars($_SESSION['csrf_token'] ?? '', ENT_QUOTES); ?>';
            if (!courseId || !csrfToken) { alert('System error. Please refresh.'); return; }
            window.markCourseAsCompleted(courseId, csrfToken);
        }
    </script>
    <div class="progress-bar">
        <div class="progress-fill"></div>
    </div>

    <!-- Slide 1: Title -->
    
    <!-- Theme Toggle -->

    <div class="slide active" id="slide1">
        <div class="container">
            <div class="header">
                <h1><i class="fas fa-bolt pulse"></i> <?php echo htmlspecialchars($courseTitle); ?></h1>
                <p><?php echo htmlspecialchars($courseSubtitle); ?> | <?php echo $courseYear; ?> Edition</p>
            </div>
            <div class="content">
                <h2 class="section-title">The Critical Patient</h2>
                <p class="text-lg text-gray-600 mb-6">Shock is a life-threatening condition of circulatory failure,
                    leading to inadequate tissue perfusion. Early recognition and aggressive management are the
                    cornerstones of survival.</p>
                <div class="icon-container">
                    <div class="icon-card">
                        <i class="fas fa-heart-broken text-red-600"></i>
                        <h3 class="font-bold text-xl mb-2">Perfusion Failure</h3>
                        <p>Shock is not defined by hypotension alone, but by cellular hypoxia.</p>
                    </div>
                    <div class="icon-card">
                        <i class="fas fa-stopwatch text-yellow-600"></i>
                        <h3 class="font-bold text-xl mb-2">Time Sensitive</h3>
                        <p>Mortality increases with every hour of delayed resuscitation.</p>
                    </div>
                </div>
                <div class="text-center mt-8">
                    <button class="btn" data-on-click="nextSlide()">Start Resuscitation <i
                            class="fas fa-arrow-right"></i></button>
                </div>
            </div>
        </div>
    </div>

    <!-- Slide 2: Definition -->
    <div class="slide" id="slide2">
        <div class="container">
            <div class="header">
                <h1>What is Shock?</h1>
                <p>Defining the Syndrome</p>
            </div>
            <div class="content">
                <h2 class="section-title">It's More Than Low Blood Pressure</h2>
                <div class="space-y-6">
                    <div class="bg-red-50 p-6 rounded-lg border-l-4 border-red-500">
                        <h3 class="font-bold text-xl text-red-800 mb-2">Official Definition</h3>
                        <p class="text-lg">Shock is a state of cellular and tissue hypoxia due to either reduced oxygen
                            delivery, increased oxygen consumption, or inadequate oxygen utilization.</p>
                    </div>
                    <div class="grid grid-cols-2 gap-6">
                        <div class="bg-gray-50 p-4 rounded-lg">
                            <h4 class="font-bold text-lg mb-2"><i class="fas fa-check-circle text-green-500"></i>
                                Hypotension</h4>
                            <p>Most common sign, but... <strong>Compensated Shock</strong> can exist with normal blood
                                pressure (especially in young healthy patients).</p>
                        </div>
                        <div class="bg-gray-50 p-4 rounded-lg">
                            <h4 class="font-bold text-lg mb-2"><i class="fas fa-microscope text-blue-500"></i> Cellular
                                Hypoxia</h4>
                            <p>The true killer. Cells switch to anaerobic metabolism, producing lactate and leading to
                                metabolic acidosis.</p>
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

    <!-- Slide 3: Pathophysiology -->
    <div class="slide" id="slide3">
        <div class="container">
            <div class="header">
                <h1>Pathophysiology</h1>
                <p>DO2 vs VO2</p>
            </div>
            <div class="content">
                <h2 class="section-title">Supply and Demand</h2>
                <div class="grid grid-cols-2 gap-6">
                    <div>
                        <h3 class="font-bold text-xl mb-3 text-blue-800">Oxygen Delivery (DO2)</h3>
                        <p class="mb-4">Depends on:</p>
                        <ul class="list-disc pl-5 space-y-2">
                            <li><strong>Cardiac Output (CO):</strong> Heart Rate x Stroke Volume</li>
                            <li><strong>Hemoglobin (Hgb):</strong> Oxygen carrying capacity</li>
                            <li><strong>Oxygen Saturation (SaO2):</strong> Oxygen loading</li>
                        </ul>
                    </div>
                    <div>
                        <h3 class="font-bold text-xl mb-3 text-red-800">Oxygen Consumption (VO2)</h3>
                        <p class="mb-4">Increased in:</p>
                        <ul class="list-disc pl-5 space-y-2">
                            <li>Fever / Infection</li>
                            <li>Agitation / Seizures</li>
                            <li>Work of Breathing</li>
                            <li>Pain / Anxiety</li>
                        </ul>
                    </div>
                </div>
                <div class="highlight-box mt-6">
                    <h3 class="font-bold text-lg"><i class="fas fa-balance-scale"></i> The Mismatch</h3>
                    <p>Shock occurs when DO2 < VO2. Treatment focuses on maximizing DO2 (IV fluids, blood, O2,
                            inotropes) and minimizing VO2 (analgesia, sedation, intubation/paralysis).</p>
                </div>
                <div class="flex justify-between mt-8">
                    <button class="btn btn-secondary" data-on-click="prevSlide()"><i class="fas fa-arrow-left"></i>
                        Previous</button>
                    <button class="btn" data-on-click="nextSlide()">Next <i class="fas fa-arrow-right"></i></button>
                </div>
            </div>
        </div>
    </div>

    <!-- Slide 4: Stages of Shock -->
    <div class="slide" id="slide4">
        <div class="container">
            <div class="header">
                <h1>Stages of Shock</h1>
                <p>The Window of Opportunity</p>
            </div>
            <div class="content">
                <div class="space-y-6">
                    <div class="bg-green-50 p-4 rounded-lg border-l-4 border-green-500">
                        <h3 class="font-bold text-lg text-green-800">1. Compensated Shock</h3>
                        <p>Body maintains BP via catecholamines (High HR, vasoconstriction). Signs: Tachycardia, cool
                            skin, normal BP, slight anxiety.</p>
                    </div>
                    <div class="bg-yellow-50 p-4 rounded-lg border-l-4 border-yellow-500">
                        <h3 class="font-bold text-lg text-yellow-800">2. Decompensated Shock</h3>
                        <p>Mechanisms fail. BP drops. Organs suffer. Signs: Hypotension, altered mental status,
                            oliguria, acidosis.</p>
                    </div>
                    <div class="bg-red-50 p-4 rounded-lg border-l-4 border-red-500">
                        <h3 class="font-bold text-lg text-red-800">3. Irreversible Shock</h3>
                        <p>Profound cell death. Multi-organ failure (MODS). Death is imminent despite resuscitation.</p>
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

    <!-- Slide 5: The 4 Types of Shock -->
    <div class="slide" id="slide5">
        <div class="container">
            <div class="header">
                <h1>The 4 Types of Shock</h1>
                <p>A Classification System</p>
            </div>
            <div class="content">
                <h2 class="section-title">Click for Details</h2>
                <div class="icon-container">
                    <div class="icon-card" data-on-click="showShockDetails('hypovolemic')">
                        <i class="fas fa-tint text-blue-500"></i>
                        <h3 class="font-bold text-xl">Hypovolemic</h3>
                        <p>Fluid Loss</p>
                    </div>
                    <div class="icon-card" data-on-click="showShockDetails('cardiogenic')">
                        <i class="fas fa-heartbeat text-red-500"></i>
                        <h3 class="font-bold text-xl">Cardiogenic</h3>
                        <p>Pump Failure</p>
                    </div>
                    <div class="icon-card" data-on-click="showShockDetails('distributive')">
                        <i class="fas fa-network-wired text-purple-500"></i>
                        <h3 class="font-bold text-xl">Distributive</h3>
                        <p>Vasodilation</p>
                    </div>
                    <div class="icon-card" data-on-click="showShockDetails('obstructive')">
                        <i class="fas fa-road-barrier text-orange-500"></i>
                        <h3 class="font-bold text-xl">Obstructive</h3>
                        <p>Blockage</p>
                    </div>
                </div>
                <div id="shock-details" class="mt-6"></div>
                <div class="flex justify-between mt-8">
                    <button class="btn btn-secondary" data-on-click="prevSlide()"><i class="fas fa-arrow-left"></i>
                        Previous</button>
                    <button class="btn" data-on-click="nextSlide()">Next <i class="fas fa-arrow-right"></i></button>
                </div>
            </div>
        </div>
    </div>

    <!-- Slide 6: Hypovolemic Shock -->
    <div class="slide" id="slide6">
        <div class="container">
            <div class="header">
                <h1>Hypovolemic Shock</h1>
                <p>The "Empty Tank"</p>
            </div>
            <div class="content">
                <h2 class="section-title">Causes & Physiology</h2>
                <div class="grid grid-cols-2 gap-6">
                    <div class="bg-blue-50 p-6 rounded-lg">
                        <h3 class="font-bold text-lg mb-2 text-blue-800">Mechanisms</h3>
                        <ul class="list-disc pl-5">
                            <li><strong>Hemorrhagic:</strong> Trauma, GI bleed, ruptured ectopic, AAA.</li>
                            <li><strong>Non-Hemorrhagic:</strong> Dehydration (vomiting/diarrhea), burns, third-spacing
                                (pancreatitis).</li>
                        </ul>
                    </div>
                    <div class="bg-gray-50 p-6 rounded-lg">
                        <h3 class="font-bold text-lg mb-2 text-gray-800">Hemodynamics</h3>
                        <ul class="list-none space-y-2">
                            <li><i class="fas fa-arrow-down text-red-500"></i> Low filling pressures / low preload</li>
                            <li><i class="fas fa-arrow-down text-red-500"></i> Cardiac Output (CO)</li>
                            <li><i class="fas fa-arrow-up text-green-500"></i> Afterload (SVR) - Compensation</li>
                        </ul>
                    </div>
                </div>
                <div class="highlight-box mt-6">
                    <h3 class="font-bold text-lg"><i class="fas fa-user-md"></i> Management Key</h3>
                    <p>Replenish what was lost. Give balanced blood products or whole blood for life-threatening
                        hemorrhage according to local protocol, use crystalloids for dehydration, and stop the bleeding
                        (compress, tourniquet, OR/IR).</p>
                </div>
                <div class="flex justify-between mt-8">
                    <button class="btn btn-secondary" data-on-click="prevSlide()"><i class="fas fa-arrow-left"></i>
                        Previous</button>
                    <button class="btn" data-on-click="nextSlide()">Next <i class="fas fa-arrow-right"></i></button>
                </div>
            </div>
        </div>
    </div>

    <!-- Slide 7: Hemorrhagic Shock Protocol -->
    <div class="slide" id="slide7">
        <div class="container">
            <div class="header">
                <h1>Hemorrhagic Shock</h1>
                <p>Stop the Bleed</p>
            </div>
            <div class="content">
                <h2 class="section-title">Classes of Hemorrhage (ATLS)</h2>
                <div class="overflow-x-auto mb-6">
                    <table class="w-full text-sm">
                        <thead class="bg-gray-100">
                            <tr>
                                <th class="p-2">Class</th>
                                <th class="p-2">Blood Loss</th>
                                <th class="p-2">HR</th>
                                <th class="p-2">BP</th>
                                <th class="p-2">Mental Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td class="p-2 font-bold">I</td>
                                <td class="p-2">
                                    &lt; 15%</td>
                                <td class="p-2">
                                    &lt; 100</td>
                                <td class="p-2">Normal</td>
                                <td class="p-2">Anxious</td>
                            </tr>
                            <tr class="bg-yellow-50">
                                <td class="p-2 font-bold">II</td>
                                <td class="p-2">15-30%</td>
                                <td class="p-2">> 100</td>
                                <td class="p-2">Normal</td>
                                <td class="p-2">Agitated</td>
                            </tr>
                            <tr class="bg-orange-50">
                                <td class="p-2 font-bold">III</td>
                                <td class="p-2">30-40%</td>
                                <td class="p-2">> 120</td>
                                <td class="p-2">Decreased</td>
                                <td class="p-2">Confused</td>
                            </tr>
                            <tr class="bg-red-50">
                                <td class="p-2 font-bold">IV</td>
                                <td class="p-2">> 40%</td>
                                <td class="p-2">> 140</td>
                                <td class="p-2">Decreased</td>
                                <td class="p-2">Lethargic</td>
                            </tr>
                        </tbody>
                    </table>
                </div>
                <div class="highlight-box bg-red-100 border-red-600">
                    <h3 class="font-bold text-lg text-red-800"><i class="fas fa-tint"></i> Massive Transfusion Protocol
                        (MTP)</h3>
                    <p>Trigger massive transfusion when life-threatening hemorrhage is suspected or large-volume blood
                        replacement is clearly likely. Use a balanced strategy such as 1:1:1 components or whole blood
                        per local protocol, and give Tranexamic Acid (TXA) early when indicated.</p>
                </div>
                <div class="flex justify-between mt-8">
                    <button class="btn btn-secondary" data-on-click="prevSlide()"><i class="fas fa-arrow-left"></i>
                        Previous</button>
                    <button class="btn" data-on-click="nextSlide()">Next <i class="fas fa-arrow-right"></i></button>
                </div>
            </div>
        </div>
    </div>

    <!-- Slide 8: Cardiogenic Shock -->
    <div class="slide" id="slide8">
        <div class="container">
            <div class="header">
                <h1>Cardiogenic Shock</h1>
                <p>The "Broken Pump"</p>
            </div>
            <div class="content">
                <h2 class="section-title">Causes & Physiology</h2>
                <div class="grid grid-cols-2 gap-6">
                    <div class="bg-red-50 p-6 rounded-lg">
                        <h3 class="font-bold text-lg mb-2 text-red-800">Mechanisms</h3>
                        <ul class="list-disc pl-5">
                            <li><strong>Myopathic:</strong> MI (especially anterior LAD), Myocarditis, Cardiomyopathy.
                            </li>
                            <li><strong>Mechanical:</strong> Valve failure (acute MR/AR), VSD rupture.</li>
                            <li><strong>Arrhythmic:</strong> VT/VF, 3rd degree block.</li>
                        </ul>
                    </div>
                    <div class="bg-gray-50 p-6 rounded-lg">
                        <h3 class="font-bold text-lg mb-2 text-gray-800">Hemodynamics</h3>
                        <ul class="list-none space-y-2">
                            <li><i class="fas fa-arrow-up text-green-500"></i> Elevated filling pressures / venous
                                congestion</li>
                            <li><i class="fas fa-arrow-down text-red-500"></i> Cardiac Output (CO)</li>
                            <li><i class="fas fa-arrow-up text-green-500"></i> Afterload (SVR)</li>
                        </ul>
                    </div>
                </div>
                <div class="highlight-box mt-6">
                    <h3 class="font-bold text-lg"><i class="fas fa-exclamation-triangle"></i> Caution</h3>
                    <p>Large indiscriminate fluid boluses can worsen pulmonary edema. These patients often need careful
                        preload assessment, vasoactive support, and rapid revascularization or mechanical support.</p>
                </div>
                <div class="flex justify-between mt-8">
                    <button class="btn btn-secondary" data-on-click="prevSlide()"><i class="fas fa-arrow-left"></i>
                        Previous</button>
                    <button class="btn" data-on-click="nextSlide()">Next <i class="fas fa-arrow-right"></i></button>
                </div>
            </div>
        </div>
    </div>

    <!-- Slide 9: Mechanical Support -->
    <div class="slide" id="slide9">
        <div class="container">
            <div class="header">
                <h1>Mechanical Support</h1>
                <p>When Drugs Aren't Enough</p>
            </div>
            <div class="content">
                <h2 class="section-title">Device Therapy for Cardiogenic Shock</h2>
                <div class="grid grid-cols-1 gap-4">
                    <div class="bg-blue-50 p-4 rounded-lg flex items-start">
                        <i class="fas fa-procedures text-2xl text-blue-600 mr-4 mt-1"></i>
                        <div>
                            <h3 class="font-bold text-lg">IABP (Intra-Aortic Balloon Pump)</h3>
                            <p>Increases coronary perfusion & decreases afterload. Modest CO increase (0.5 L/min).</p>
                        </div>
                    </div>
                    <div class="bg-purple-50 p-4 rounded-lg flex items-start">
                        <i class="fas fa-fan text-2xl text-purple-600 mr-4 mt-1"></i>
                        <div>
                            <h3 class="font-bold text-lg">Impella</h3>
                            <p>Micro-axial pump across aortic valve. Draws blood from LV -> Aorta. Significant CO
                                increase (2.5-5.0 L/min).</p>
                        </div>
                    </div>
                    <div class="bg-green-50 p-4 rounded-lg flex items-start">
                        <i class="fas fa-lungs text-2xl text-green-600 mr-4 mt-1"></i>
                        <div>
                            <h3 class="font-bold text-lg">VA-ECMO</h3>
                            <p>Veno-Arterial Extracorporeal Membrane Oxygenation. Full heart-lung bypass. The "nuclear
                                option" for refractory shock.</p>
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

    <!-- Slide 10: Distributive Shock -->
    <div class="slide" id="slide10">
        <div class="container">
            <div class="header">
                <h1>Distributive Shock</h1>
                <p>The "Leaky Pipes"</p>
            </div>
            <div class="content">
                <h2 class="section-title">Causes & Physiology</h2>
                <div class="grid grid-cols-2 gap-6">
                    <div class="bg-purple-50 p-6 rounded-lg">
                        <h3 class="font-bold text-lg mb-2 text-purple-800">Mechanisms</h3>
                        <ul class="list-disc pl-5">
                            <li><strong>Septic:</strong> Infection (Most common).</li>
                            <li><strong>Anaphylactic:</strong> Allergy (Histamine release).</li>
                            <li><strong>Neurogenic:</strong> Spinal cord injury (Loss of sympathetic tone).</li>
                        </ul>
                    </div>
                    <div class="bg-gray-50 p-6 rounded-lg">
                        <h3 class="font-bold text-lg mb-2 text-gray-800">Hemodynamics</h3>
                        <ul class="list-none space-y-2">
                            <li><i class="fas fa-arrow-down text-red-500"></i> Often low effective preload</li>
                            <li><i class="fas fa-arrow-up text-green-500"></i> Cardiac Output (CO) - Early stages</li>
                            <li><i class="fas fa-arrow-down text-red-500"></i> Afterload (SVR) - Massive vasodilation
                            </li>
                        </ul>
                    </div>
                </div>
                <div class="highlight-box mt-6">
                    <h3 class="font-bold text-lg"><i class="fas fa-syringe"></i> Management Key</h3>
                    <p>Squeeze the pipes! Use vasopressors (Norepinephrine is #1). Treat the underlying cause
                        (Antibiotics for sepsis, Epinephrine for anaphylaxis).</p>
                </div>
                <div class="flex justify-between mt-8">
                    <button class="btn btn-secondary" data-on-click="prevSlide()"><i class="fas fa-arrow-left"></i>
                        Previous</button>
                    <button class="btn" data-on-click="nextSlide()">Next <i class="fas fa-arrow-right"></i></button>
                </div>
            </div>
        </div>
    </div>

    <!-- Slide 11: Sepsis Bundle -->
    <div class="slide" id="slide11">
        <div class="container">
            <div class="header">
                <h1>Sepsis Management</h1>
                <p>The Hour-1 Bundle</p>
            </div>
            <div class="content">
                <h2 class="section-title">Surviving Sepsis Campaign Guidelines</h2>
                <div class="bg-purple-50 p-6 rounded-lg border-l-4 border-purple-500 mb-6">
                    <h3 class="font-bold text-xl text-purple-800 mb-3"><i class="fas fa-hourglass-half"></i> To Be
                        Completed Within 1 Hour</h3>
                    <ul class="space-y-3 text-lg">
                        <li class="flex items-center"><i class="fas fa-check-circle text-green-500 mr-3"></i>
                            <strong>Measure Lactate Level:</strong> Remeasure if initial lactate > 2 mmol/L.
                        </li>
                        <li class="flex items-center"><i class="fas fa-check-circle text-green-500 mr-3"></i>
                            <strong>Obtain Blood Cultures:</strong> Before administering antibiotics.
                        </li>
                        <li class="flex items-center"><i class="fas fa-check-circle text-green-500 mr-3"></i>
                            <strong>Administer Broad-Spectrum Antibiotics:</strong> Don't delay!
                        </li>
                        <li class="flex items-center"><i class="fas fa-check-circle text-green-500 mr-3"></i>
                            <strong>Begin Fluid Resuscitation:</strong> Start crystalloid early for septic shock or
                            sepsis-induced hypoperfusion, then reassess perfusion dynamically and avoid reflexively
                            forcing a fixed volume into every patient.
                        </li>
                        <li class="flex items-center"><i class="fas fa-check-circle text-green-500 mr-3"></i>
                            <strong>Apply Vasopressors:</strong> If hypotensive during or after fluid resuscitation to
                            maintain MAP ≥ 65 mmHg.
                        </li>
                    </ul>
                </div>
                <div class="flex justify-between mt-8">
                    <button class="btn btn-secondary" data-on-click="prevSlide()"><i class="fas fa-arrow-left"></i>
                        Previous</button>
                    <button class="btn" data-on-click="nextSlide()">Next <i class="fas fa-arrow-right"></i></button>
                </div>
            </div>
        </div>
    </div>

    <!-- Slide 12: Anaphylaxis -->
    <div class="slide" id="slide12">
        <div class="container">
            <div class="header">
                <h1>Anaphylactic Shock</h1>
                <p>Epinephrine is Life</p>
            </div>
            <div class="content">
                <div class="grid grid-cols-2 gap-6">
                    <div class="bg-red-50 p-6 rounded-lg">
                        <h3 class="font-bold text-xl mb-3 text-red-800"><i class="fas fa-syringe"></i> First Line:
                            Epinephrine</h3>
                        <p><strong>Dose:</strong> 0.3 - 0.5 mg IM (1:1000 concentration) into the mid-outer thigh.
                            Repeat every 5-15 minutes.</p>
                        <p class="mt-2 text-sm text-red-700"><strong>Refractory Shock:</strong> Start IV Epinephrine
                            infusion (0.1 - 1 mcg/kg/min). Caution with dosing!</p>
                    </div>
                    <div>
                        <h3 class="font-bold text-xl mb-3 text-blue-800"><i class="fas fa-pills"></i> Adjuncts</h3>
                        <ul class="list-disc pl-5 space-y-2">
                            <li><strong>Antihistamines:</strong> H1 (Diphenhydramine) + H2 (Famotidine). symptomatic
                                relief mainly.</li>
                            <li><strong>Steroids:</strong> Methylprednisolone 125mg IV. Delayed adjunct with uncertain
                                benefit for biphasic-reaction prevention.</li>
                            <li><strong>Bronchodilators:</strong> Albuterol for wheezing.</li>
                            <li><strong>Glucagon:</strong> For patients on Beta-blockers who don't respond to Epi.</li>
                        </ul>
                    </div>
                </div>
                <div class="highlight-box mt-6">
                    <h3 class="font-bold text-lg"><i class="fas fa-exclamation-circle"></i> No Absolute
                        Contraindications</h3>
                    <p>There are NO absolute contraindications to epinephrine in anaphylaxis. Do not hesitate in
                        patients with cardiac history. Hypoxia kills faster than an MI.</p>
                </div>
                <div class="flex justify-between mt-8">
                    <button class="btn btn-secondary" data-on-click="prevSlide()"><i class="fas fa-arrow-left"></i>
                        Previous</button>
                    <button class="btn" data-on-click="nextSlide()">Next <i class="fas fa-arrow-right"></i></button>
                </div>
            </div>
        </div>
    </div>

    <!-- Slide 13: Neurogenic Shock -->
    <div class="slide" id="slide13">
        <div class="container">
            <div class="header">
                <h1>Neurogenic Shock</h1>
                <p>Loss of Tone</p>
            </div>
            <div class="content">
                <h2 class="section-title">Unique Presentation</h2>
                <div class="grid grid-cols-2 gap-6">
                    <div class="bg-gray-100 p-6 rounded-lg">
                        <h3 class="font-bold text-xl mb-3"><i class="fas fa-user-injured"></i> Clinical Triad</h3>
                        <ul class="space-y-3">
                            <li class="flex items-center"><i class="fas fa-arrow-down text-red-500 mr-2"></i>
                                <strong>Hypotension:</strong> Vasodilation from loss of sympathetic tone.
                            </li>
                            <li class="flex items-center"><i class="fas fa-arrow-down text-blue-500 mr-2"></i>
                                <strong>Bradycardia:</strong> Unopposed vagal tone (distinct from other shock types!).
                            </li>
                            <li class="flex items-center"><i class="fas fa-temperature-low text-orange-500 mr-2"></i>
                                <strong>Warm Skin:</strong> Peripheral vasodilation (initially).
                            </li>
                        </ul>
                    </div>
                    <div class="bg-blue-50 p-6 rounded-lg">
                        <h3 class="font-bold text-xl mb-3 text-blue-800"><i class="fas fa-notes-medical"></i> Management
                        </h3>
                        <ul class="list-disc pl-5 space-y-2">
                            <li><strong>Fluids:</strong> Maintain euvolemia first.</li>
                            <li><strong>Pressors:</strong> Norepinephrine is commonly used; add chronotropic support or
                                another agent if bradycardia is clinically important.</li>
                            <li><strong>Target MAP:</strong> In acute traumatic spinal cord injury, many teams target a
                                lower limit around 75-80 mmHg without actively pushing above about 90-95 mmHg, often for
                                3-7 days, while individualizing to the patient and local specialist guidance.</li>
                            <li><strong>Rule Out:</strong> Always rule out hemorrhagic shock in trauma patients first!
                            </li>
                        </ul>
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

    <!-- Slide 14: Obstructive Shock -->
    <div class="slide" id="slide14">
        <div class="container">
            <div class="header">
                <h1>Obstructive Shock</h1>
                <p>The "Blocked Pipe"</p>
            </div>
            <div class="content">
                <h2 class="section-title">Causes & Physiology</h2>
                <div class="grid grid-cols-2 gap-6">
                    <div class="bg-orange-50 p-6 rounded-lg">
                        <h3 class="font-bold text-lg mb-2 text-orange-800">Mechanisms</h3>
                        <ul class="list-disc pl-5">
                            <li><strong>Cardiac Tamponade:</strong> Fluid around heart compresses RV.</li>
                            <li><strong>Tension Pneumothorax:</strong> High intrathoracic pressure kinks IVC.</li>
                            <li><strong>Massive PE:</strong> Clot blocks RV outflow tract.</li>
                        </ul>
                    </div>
                    <div class="bg-gray-50 p-6 rounded-lg">
                        <h3 class="font-bold text-lg mb-2 text-gray-800">Hemodynamics</h3>
                        <ul class="list-none space-y-2">
                            <li><i class="fas fa-arrow-up text-green-500"></i> Elevated right-sided filling pressure /
                                JVD</li>
                            <li><i class="fas fa-arrow-down text-red-500"></i> Cardiac Output (CO)</li>
                            <li><i class="fas fa-arrow-up text-green-500"></i> Afterload (SVR)</li>
                        </ul>
                    </div>
                </div>
                <div class="highlight-box mt-6">
                    <h3 class="font-bold text-lg"><i class="fas fa-tools"></i> Management Key</h3>
                    <p>Relieve the obstruction immediately! This is a mechanical problem requiring a mechanical
                        solution.</p>
                </div>
                <div class="flex justify-between mt-8">
                    <button class="btn btn-secondary" data-on-click="prevSlide()"><i class="fas fa-arrow-left"></i>
                        Previous</button>
                    <button class="btn" data-on-click="nextSlide()">Next <i class="fas fa-arrow-right"></i></button>
                </div>
            </div>
        </div>
    </div>

    <!-- Slide 15: Tamponade & PE -->
    <div class="slide" id="slide15">
        <div class="container">
            <div class="header">
                <h1>Obstructive Emergencies</h1>
                <p>Specific Management</p>
            </div>
            <div class="content">
                <div class="grid grid-cols-2 gap-6">
                    <div class="bg-red-50 p-6 rounded-lg">
                        <h3 class="font-bold text-red-800 mb-2"><i class="fas fa-heart-broken"></i> Cardiac Tamponade
                        </h3>
                        <ul class="list-disc pl-5 text-sm space-y-2">
                            <li><strong>Beck's Triad:</strong> Hypotension, JVD, Muffled Heart Sounds.</li>
                            <li><strong>ECG:</strong> Electrical Alternans, Low Voltage.</li>
                            <li><strong>Treatment:</strong> Pericardiocentesis. Start with IV fluids (fill the tank to
                                overcome pressure) while setting up.</li>
                        </ul>
                    </div>
                    <div class="bg-blue-50 p-6 rounded-lg">
                        <h3 class="font-bold text-blue-800 mb-2"><i class="fas fa-lungs"></i> Massive PE</h3>
                        <ul class="list-disc pl-5 text-sm space-y-2">
                            <li><strong>Signs:</strong> Shock + Right Heart Strain (Echo/ECG).</li>
                            <li><strong>Treatment:</strong> Systemic thrombolysis is standard for high-risk PE with shock
                                when no contraindication exists; exact alteplase regimen varies by local protocol and
                                whether the patient is in arrest.</li>
                            <li><strong>Alternates:</strong> Catheter-directed lysis or Surgical Embolectomy.</li>
                        </ul>
                    </div>
                </div>
                <div class="highlight-box bg-yellow-50 border-yellow-500 mt-6">
                    <h3 class="font-bold text-lg text-yellow-800"><i class="fas fa-wind"></i> Tension Pneumothorax</h3>
                    <p>Clinical diagnosis! Do not wait for X-ray. Immediate needle decompression (2nd ICS mid-clavicular
                        or 4th/5th ICS anterior axillary) followed by chest tube.</p>
                </div>
                <div class="flex justify-between mt-8">
                    <button class="btn btn-secondary" data-on-click="prevSlide()"><i class="fas fa-arrow-left"></i>
                        Previous</button>
                    <button class="btn" data-on-click="nextSlide()">Next <i class="fas fa-arrow-right"></i></button>
                </div>
            </div>
        </div>
    </div>

    <!-- Slide 16: Assessment -->
    <div class="slide" id="slide16">
        <div class="container">
            <div class="header">
                <h1>Assessment</h1>
                <p>The Shock Exam</p>
            </div>
            <div class="content">
                <div class="grid grid-cols-2 gap-6">
                    <div>
                        <h3 class="font-bold text-xl mb-3">Physical Signs</h3>
                        <ul class="space-y-3">
                            <li class="flex items-center"><i class="fas fa-brain text-purple-500 mr-2"></i>
                                <strong>Mental Status:</strong> Anxiety, confusion, obtundation.
                            </li>
                            <li class="flex items-center"><i class="fas fa-hand-holding-water text-blue-500 mr-2"></i>
                                <strong>Skin:</strong> Cool/clammy (Hypovolemic/Cardiogenic) vs Warm/flushed
                                (Distributive). Cap refill > 3s.
                            </li>
                            <li class="flex items-center"><i class="fas fa-tint text-yellow-500 mr-2"></i> <strong>Urine
                                    Output:</strong>
                                &lt; 0.5 mL/kg/hr (Oliguria).</li>
                            <li class="flex items-center"><i class="fas fa-heartbeat text-red-500 mr-2"></i>
                                <strong>Vitals:</strong> Tachycardia usually precedes hypotension.
                            </li>
                        </ul>
                    </div>
                    <div>
                        <h3 class="font-bold text-xl mb-3">Shock Index (SI)</h3>
                        <div class="bg-gray-100 p-4 rounded text-center">
                            <p class="text-2xl font-bold mb-2">SI = HR / SBP</p>
                            <p>Normal: 0.5 - 0.7</p>
                            <p class="text-red-600 font-bold">SI > 0.9 = Danger!</p>
                            <p class="text-sm mt-2">A patient with HR 100 and BP 100/60 has an SI of 1.0. They are in
                                occult shock despite "normal" vitals.</p>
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

    <!-- Slide 17: RUSH Exam -->
    <div class="slide" id="slide17">
        <div class="container">
            <div class="header">
                <h1>RUSH Exam</h1>
                <p>Rapid Ultrasound for Shock and Hypotension</p>
            </div>
            <div class="content">
                <h2 class="section-title">Pump, Tank, and Pipes</h2>
                <div class="grid grid-cols-3 gap-4">
                    <div class="bg-red-50 p-4 rounded-lg">
                        <h3 class="font-bold text-red-800 text-center mb-2"><i
                                class="fas fa-heart text-2xl"></i><br>Pump</h3>
                        <p class="text-sm text-center">Parasternal/Apical Views. Check contractility (squeeze) and
                            pericardial effusion.</p>
                    </div>
                    <div class="bg-blue-50 p-4 rounded-lg">
                        <h3 class="font-bold text-blue-800 text-center mb-2"><i
                                class="fas fa-tint text-2xl"></i><br>Tank</h3>
                        <p class="text-sm text-center">IVC View & FAST. A small collapsible IVC can support low preload,
                            while a plethoric IVC can suggest elevated right-sided pressures. Interpret in context;
                            free fluid supports hemorrhage.</p>
                    </div>
                    <div class="bg-purple-50 p-4 rounded-lg">
                        <h3 class="font-bold text-purple-800 text-center mb-2"><i
                                class="fas fa-project-diagram text-2xl"></i><br>Pipes</h3>
                        <p class="text-sm text-center">Aorta & Femoral/Popliteal veins. Check for AAA dissection or DVT.
                        </p>
                    </div>
                </div>
                <div class="highlight-box mt-6">
                    <h3 class="font-bold text-lg"><i class="fas fa-lightbulb"></i> Clinical Pearl</h3>
                    <p>The RUSH exam helps differentiate undifferentiated shock in minutes. A hyperdynamic heart with a
                        small collapsible IVC can support hypovolemia or distributive shock, while poor squeeze with a
                        plethoric IVC can support cardiogenic or obstructive physiology. Use these findings alongside
                        the whole clinical picture.</p>
                </div>
                <div class="flex justify-between mt-8">
                    <button class="btn btn-secondary" data-on-click="prevSlide()"><i class="fas fa-arrow-left"></i>
                        Previous</button>
                    <button class="btn" data-on-click="nextSlide()">Next <i class="fas fa-arrow-right"></i></button>
                </div>
            </div>
        </div>
    </div>

    <!-- Slide 18: Management VIP -->
    <div class="slide" id="slide18">
        <div class="container">
            <div class="header">
                <h1>Management Principles</h1>
                <p>The VIP Rule</p>
            </div>
            <div class="content">
                <div class="space-y-6">
                    <div class="bg-blue-50 p-6 rounded-lg flex items-start">
                        <div
                            class="bg-blue-500 text-white rounded-full w-10 h-10 flex items-center justify-center font-bold text-xl mr-4 flex-shrink-0">
                            V</div>
                        <div>
                            <h3 class="font-bold text-blue-800 text-xl">Ventilate</h3>
                            <p>Give oxygen. Intubate early if low GCS or respiratory fatigue. Note: Intubation drops
                                preload and can cause arrest in shock states—resuscitate before you intubate!</p>
                        </div>
                    </div>
                    <div class="bg-green-50 p-6 rounded-lg flex items-start">
                        <div
                            class="bg-green-500 text-white rounded-full w-10 h-10 flex items-center justify-center font-bold text-xl mr-4 flex-shrink-0">
                            I</div>
                        <div>
                            <h3 class="font-bold text-green-800 text-xl">Infuse</h3>
                            <p>Volume resuscitation should match the cause of shock. Septic shock often starts with
                                early crystalloids plus reassessment, while hemorrhagic shock needs blood products and
                                source control; stop blindly escalating fluids when the exam suggests harm.</p>
                        </div>
                    </div>
                    <div class="bg-purple-50 p-6 rounded-lg flex items-start">
                        <div
                            class="bg-purple-500 text-white rounded-full w-10 h-10 flex items-center justify-center font-bold text-xl mr-4 flex-shrink-0">
                            P</div>
                        <div>
                            <h3 class="font-bold text-purple-800 text-xl">Pump</h3>
                            <p>Vasoactive agents. Start norepinephrine early (peripheral line is safe for hours) to
                                restore MAP > 65 mmHg.</p>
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

    <!-- Slide 19: Fluids -->
    <div class="slide" id="slide19">
        <div class="container">
            <div class="header">
                <h1>Fluid Resuscitation</h1>
                <p>What and How Much?</p>
            </div>
            <div class="content">
                <h2 class="section-title">Crystalloids vs Colloids</h2>
                <div class="grid grid-cols-2 gap-6">
                    <div>
                        <h3 class="font-bold text-xl mb-3">Balanced Crystalloids</h3>
                        <p class="mb-2"><strong>Lactated Ringers (LR) or Plasmalyte:</strong> Preferred over Normal
                            Saline to avoid hyperchloremic metabolic acidosis.</p>
                        <ul class="list-disc pl-5">
                            <li>Initial bolus: 500cc - 1000cc rapidly.</li>
                            <li>Reassess frequently (lung sounds, perfusion).</li>
                        </ul>
                    </div>
                    <div>
                        <h3 class="font-bold text-xl mb-3">Blood Products</h3>
                        <p class="mb-2"><strong>For Hemorrhagic Shock:</strong> Crystalloids dilute clotting factors and
                            worsen bleeding.</p>
                        <ul class="list-disc pl-5">
                            <li>Use balanced component therapy such as pRBCs, plasma, and platelets, or whole blood per local protocol.</li>
                            <li>Use uncrossmatched group O blood according to local blood-bank policy, prioritizing Rh-negative units when feasible for patients with childbearing potential.</li>
                        </ul>
                    </div>
                </div>
                <div class="highlight-box mt-6 bg-red-50 border-red-500">
                    <h3 class="font-bold text-lg text-red-800"><i class="fas fa-ban"></i> Myth Busting</h3>
                    <p>Albumin has shown no mortality benefit in most shock states and is expensive. Stick to
                        crystalloids for initial volume expansion.</p>
                </div>
                <div class="flex justify-between mt-8">
                    <button class="btn btn-secondary" data-on-click="prevSlide()"><i class="fas fa-arrow-left"></i>
                        Previous</button>
                    <button class="btn" data-on-click="nextSlide()">Next <i class="fas fa-arrow-right"></i></button>
                </div>
            </div>
        </div>
    </div>

    <!-- Slide 20: Vasopressors -->
    <div class="slide" id="slide20">
        <div class="container">
            <div class="header">
                <h1>Vasopressors & Inotropes</h1>
                <p>The Pressor Choice</p>
            </div>
            <div class="content">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr class="bg-gray-100 border-b-2 border-gray-300">
                            <th class="p-3">Agent</th>
                            <th class="p-3">Receptors</th>
                            <th class="p-3">Indication</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr class="border-b">
                            <td class="p-3 font-bold text-purple-700">Norepinephrine</td>
                            <td class="p-3">Alpha > Beta</td>
                            <td class="p-3"><strong>First Line</strong> for Sepsis, Cardiogenic, Undifferentiated.</td>
                        </tr>
                        <tr class="border-b">
                            <td class="p-3 font-bold text-blue-700">Epinephrine</td>
                            <td class="p-3">Alpha + Beta</td>
                            <td class="p-3">Anaphylaxis. Second line for Sepsis. severe Cardiogenic.</td>
                        </tr>
                        <tr class="border-b">
                            <td class="p-3 font-bold text-green-700">Dobutamine</td>
                            <td class="p-3">Beta-1</td>
                            <td class="p-3">Cardiogenic Shock (adds squeeze). Can cause hypotension.</td>
                        </tr>
                        <tr class="border-b">
                            <td class="p-3 font-bold text-red-700">Phenylephrine</td>
                            <td class="p-3">Pure Alpha</td>
                            <td class="p-3">Push dose for intubation. Not great for shock (decreases CO).</td>
                        </tr>
                        <tr>
                            <td class="p-3 font-bold text-orange-700">Vasopressin</td>
                            <td class="p-3">V1</td>
                            <td class="p-3">Second line adjunct (spares norepi dose).</td>
                        </tr>
                    </tbody>
                </table>
                <div class="highlight-box mt-6">
                    <h3 class="font-bold text-lg"><i class="fas fa-syringe"></i> Peripheral Access</h3>
                    <p>Norepinephrine can be started through a well-sited proximal peripheral IV with close monitoring
                        while more durable access is arranged. Do not delay pressors in an unstable patient.</p>
                </div>
                <div class="flex justify-between mt-8">
                    <button class="btn btn-secondary" data-on-click="prevSlide()"><i class="fas fa-arrow-left"></i>
                        Previous</button>
                    <button class="btn" data-on-click="nextSlide()">Next <i class="fas fa-arrow-right"></i></button>
                </div>
            </div>
        </div>
    </div>

    <!-- Slide 21: Complications -->
    <div class="slide" id="slide21">
        <div class="container">
            <div class="header">
                <h1>Complications</h1>
                <p>The Aftermath</p>
            </div>
            <div class="content">
                <h2 class="section-title">MODS (Multi-Organ Dysfunction Syndrome)</h2>
                <div class="grid grid-cols-2 gap-6">
                    <div class="bg-red-50 p-6 rounded-lg">
                        <h3 class="font-bold text-lg mb-2 text-red-800">Organ Failure</h3>
                        <ul class="list-disc pl-5 space-y-2">
                            <li><strong>Lungs:</strong> ARDS (Acute Respiratory Distress Syndrome).</li>
                            <li><strong>Kidneys:</strong> ATN (Acute Tubular Necrosis) requiring dialysis.</li>
                            <li><strong>Liver:</strong> Shock Liver (Ischemic Hepatitis).</li>
                            <li><strong>Hematologic:</strong> DIC (Disseminated Intravascular Coagulation).</li>
                        </ul>
                    </div>
                    <div class="bg-gray-50 p-6 rounded-lg">
                        <h3 class="font-bold text-lg mb-2 text-gray-800">Prevention</h3>
                        <p class="mb-4">The only way to prevent MODS is early and aggressive resuscitation.</p>
                        <div class="bg-white p-4 rounded border border-gray-200">
                            <h4 class="font-bold text-sm text-gray-600 mb-1">Mortality Rates</h4>
                            <div class="w-full bg-gray-200 rounded-full h-4 mb-2">
                                <div class="bg-green-500 h-4 rounded-full" style="width: 20%"></div>
                            </div>
                            <p class="text-xs text-right mb-2">1 Organ: 20%</p>
                            <div class="w-full bg-gray-200 rounded-full h-4 mb-2">
                                <div class="bg-red-600 h-4 rounded-full" style="width: 70%"></div>
                            </div>
                            <p class="text-xs text-right">3+ Organs: >70%</p>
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

    <!-- Slide 22: Summary -->
    <div class="slide" id="slide22">
        <div class="container">
            <div class="header">
                <h1>Summary</h1>
                <p>Key Management Steps</p>
            </div>
            <div class="content">
                <h2 class="section-title">The Shock Checklist</h2>
                <ul class="space-y-4 text-lg">
                    <li class="flex items-start"><i class="fas fa-check-square text-green-600 mt-1 mr-3"></i>
                        <strong>Recognize early:</strong> Look for tachycardia, altered mental status, and low urine
                        output. Don't wait for hypotension.
                    </li>
                    <li class="flex items-start"><i class="fas fa-check-square text-green-600 mt-1 mr-3"></i>
                        <strong>Identify the type:</strong> Use RUSH exam (Pump, Tank, Pipes).
                    </li>
                    <li class="flex items-start"><i class="fas fa-check-square text-green-600 mt-1 mr-3"></i>
                        <strong>Optimize Perfusion:</strong> Target MAP > 65. Balance fluids with pressors.
                    </li>
                    <li class="flex items-start"><i class="fas fa-check-square text-green-600 mt-1 mr-3"></i>
                        <strong>Treat the Cause:</strong> Antibiotics, PCI, Surgery, or Epinephrine.
                    </li>
                </ul>
                <div class="text-center mt-12">
                    <button class="btn" data-on-click="startQuiz()">Take the Quiz <i
                            class="fas fa-clipboard-check"></i></button>
                </div>
                <div class="flex justify-between mt-8">
                    <button class="btn btn-secondary" data-on-click="prevSlide()"><i class="fas fa-arrow-left"></i>
                        Previous</button>
                </div>
            </div>
        </div>
    </div>

    <!-- MCQ 1 -->
    <div class="slide" id="slide23">
        <div class="container">
            <div class="header">
                <h1>Quiz Question 1</h1>
            </div>
            <div class="content">
                <h2 class="section-title">Which of the following is an early sign of shock often seen before
                    hypotension?</h2>
                <div class="space-y-3 mt-6">
                    <div class="quiz-option" data-on-click="selectQuizAnswer(this, 0, 1)">
                        <span class="font-bold mr-3">A.</span> Bradycardia
                    </div>
                    <div class="quiz-option" data-on-click="selectQuizAnswer(this, 1, 1)">
                        <span class="font-bold mr-3">B.</span> Polyuria
                    </div>
                    <div class="quiz-option" data-on-click="selectQuizAnswer(this, 2, 1)">
                        <span class="font-bold mr-3">C.</span> Tachycardia
                    </div>
                    <div class="quiz-option" data-on-click="selectQuizAnswer(this, 3, 1)">
                        <span class="font-bold mr-3">D.</span> Warm dry skin
                    </div>
                </div>
                <div id="quizExplanation1" class="quiz-explanation mt-6" style="display: none;">
                    <h4>Correct! Tachycardia</h4>
                    <p>The body compensates for reduced cardiac output by increasing heart rate to maintain perfusion.
                        Hypotension is a late finding.</p>
                </div>
                <div class="flex justify-between mt-8">
                    <button class="btn btn-secondary" data-on-click="prevSlide()"><i class="fas fa-arrow-left"></i>
                        Previous</button>
                    <button class="btn" data-on-click="nextSlide()" id="nextBtn1" style="display: none;">Next <i
                            class="fas fa-arrow-right"></i></button>
                </div>
            </div>
        </div>
    </div>

    <!-- MCQ 2 -->
    <div class="slide" id="slide24">
        <div class="container">
            <div class="header">
                <h1>Quiz Question 2</h1>
            </div>
            <div class="content">
                <h2 class="section-title">A patient has low BP, distended neck veins (JVD), and distant heart sounds.
                    What is the type of shock?</h2>
                <div class="space-y-3 mt-6">
                    <div class="quiz-option" data-on-click="selectQuizAnswer(this, 0, 2)">
                        <span class="font-bold mr-3">A.</span> Hypovolemic
                    </div>
                    <div class="quiz-option" data-on-click="selectQuizAnswer(this, 1, 2)">
                        <span class="font-bold mr-3">B.</span> Obstructive
                    </div>
                    <div class="quiz-option" data-on-click="selectQuizAnswer(this, 2, 2)">
                        <span class="font-bold mr-3">C.</span> Distributive
                    </div>
                    <div class="quiz-option" data-on-click="selectQuizAnswer(this, 3, 2)">
                        <span class="font-bold mr-3">D.</span> Neurogenic
                    </div>
                </div>
                <div id="quizExplanation2" class="quiz-explanation mt-6" style="display: none;">
                    <h4>Correct! Obstructive</h4>
                    <p>This is Beck's Triad for Cardiac Tamponade, a classic cause of obstructive shock.</p>
                </div>
                <div class="flex justify-between mt-8">
                    <button class="btn btn-secondary" data-on-click="prevSlide()"><i class="fas fa-arrow-left"></i>
                        Previous</button>
                    <button class="btn" data-on-click="nextSlide()" id="nextBtn2" style="display: none;">Next <i
                            class="fas fa-arrow-right"></i></button>
                </div>
            </div>
        </div>
    </div>

    <!-- MCQ 3 -->
    <div class="slide" id="slide25">
        <div class="container">
            <div class="header">
                <h1>Quiz Question 3</h1>
            </div>
            <div class="content">
                <h2 class="section-title">What is the first-line vasopressor for septic shock?</h2>
                <div class="space-y-3 mt-6">
                    <div class="quiz-option" data-on-click="selectQuizAnswer(this, 0, 3)">
                        <span class="font-bold mr-3">A.</span> Epinephrine
                    </div>
                    <div class="quiz-option" data-on-click="selectQuizAnswer(this, 1, 3)">
                        <span class="font-bold mr-3">B.</span> Dopamine
                    </div>
                    <div class="quiz-option" data-on-click="selectQuizAnswer(this, 2, 3)">
                        <span class="font-bold mr-3">C.</span> Norepinephrine
                    </div>
                    <div class="quiz-option" data-on-click="selectQuizAnswer(this, 3, 3)">
                        <span class="font-bold mr-3">D.</span> Phenylephrine
                    </div>
                </div>
                <div id="quizExplanation3" class="quiz-explanation mt-6" style="display: none;">
                    <h4>Correct! Norepinephrine</h4>
                    <p>Norepinephrine (Levophed) is the evidence-based first-line agent, offering both alpha (squeeze)
                        and some beta (contractility) effects with fewer arrhythmias than dopamine.</p>
                </div>
                <div class="flex justify-between mt-8">
                    <button class="btn btn-secondary" data-on-click="prevSlide()"><i class="fas fa-arrow-left"></i>
                        Previous</button>
                    <button class="btn" data-on-click="nextSlide()" id="nextBtn3" style="display: none;">Next <i
                            class="fas fa-arrow-right"></i></button>
                </div>
            </div>
        </div>
    </div>

    <!-- MCQ 4 -->
    <div class="slide" id="slide26">
        <div class="container">
            <div class="header">
                <h1>Quiz Question 4</h1>
            </div>
            <div class="content">
                <h2 class="section-title">Which patient is MOST likely in neurogenic shock?</h2>
                <div class="space-y-3 mt-6">
                    <div class="quiz-option" data-on-click="selectQuizAnswer(this, 0, 4)">
                        <span class="font-bold mr-3">A.</span> Tachycardic, hypotensive, cool skin
                    </div>
                    <div class="quiz-option" data-on-click="selectQuizAnswer(this, 1, 4)">
                        <span class="font-bold mr-3">B.</span> Bradycardic, hypotensive, warm dry skin
                    </div>
                    <div class="quiz-option" data-on-click="selectQuizAnswer(this, 2, 4)">
                        <span class="font-bold mr-3">C.</span> Tachycardic, hypotensive, fevers
                    </div>
                    <div class="quiz-option" data-on-click="selectQuizAnswer(this, 3, 4)">
                        <span class="font-bold mr-3">D.</span> Tachycardic, hypertensive, wet lungs
                    </div>
                </div>
                <div id="quizExplanation4" class="quiz-explanation mt-6" style="display: none;">
                    <h4>Correct! Bradycardic, hypotensive, warm dry skin</h4>
                    <p>Neurogenic shock involves loss of sympathetic tone. Unopposed vagal tone leads to bradycardia,
                        and vasodilation leads to warm skin and hypotension.</p>
                </div>
                <div class="flex justify-between mt-8">
                    <button class="btn btn-secondary" data-on-click="prevSlide()"><i class="fas fa-arrow-left"></i>
                        Previous</button>
                    <button class="btn" data-on-click="nextSlide()" id="nextBtn4" style="display: none;">Next <i
                            class="fas fa-arrow-right"></i></button>
                </div>
            </div>
        </div>
    </div>

    <!-- MCQ 5 -->
    <div class="slide" id="slide27">
        <div class="container">
            <div class="header">
                <h1>Quiz Question 5</h1>
            </div>
            <div class="content">
                <h2 class="section-title">In hemorrhagic shock from trauma, what is the best resuscitation fluid?</h2>
                <div class="space-y-3 mt-6">
                    <div class="quiz-option" data-on-click="selectQuizAnswer(this, 0, 5)">
                        <span class="font-bold mr-3">A.</span> 2 Liters of Normal Saline
                    </div>
                    <div class="quiz-option" data-on-click="selectQuizAnswer(this, 1, 5)">
                        <span class="font-bold mr-3">B.</span> Hetastarch (Colloid)
                    </div>
                    <div class="quiz-option" data-on-click="selectQuizAnswer(this, 2, 5)">
                        <span class="font-bold mr-3">C.</span> Blood Products (1:1:1 ratio)
                    </div>
                    <div class="quiz-option" data-on-click="selectQuizAnswer(this, 3, 5)">
                        <span class="font-bold mr-3">D.</span> D5W
                    </div>
                </div>
                <div id="quizExplanation5" class="quiz-explanation mt-6" style="display: none;">
                    <h4>Correct! Blood Products</h4>
                    <p>The patient is losing blood, so replace blood. Crystalloids cause dilutional coagulopathy and
                        acidosis. Protocol is balanced transfusion.</p>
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

    <!-- Slide 28: Completion -->
    <div class="slide" id="slide28">
        <div class="container">
            <div class="header">
                <h1>Course Completed!</h1>
                <p>Shock - References & Final Assessment</p>
            </div>
            <div class="content">
                <h2 class="section-title">Key Guidelines and Studies</h2>
                <div class="grid grid-cols-2 gap-6 mb-8">
                    <div class="bg-blue-50 p-4 rounded-lg">
                        <h4 class="font-bold text-blue-800">Current Shock Guidance (2026 review)</h4>
                        <ul class="space-y-1 text-sm">
                            <li>• Surviving Sepsis Campaign 2026</li>
                            <li>• ATLS Transfusion and Hemorrhage Control Protocols</li>
                            <li>• Vasoactive Support and Hemodynamic Monitoring Standards</li>
                            <li>• Cause-specific shock pathways: septic, hemorrhagic, obstructive, and cardiogenic</li>
                        </ul>
                    </div>
                    <div class="bg-green-50 p-4 rounded-lg">
                        <h4 class="font-bold text-green-800">Hemodynamic Monitoring</h4>
                        <ul class="space-y-1 text-sm">
                            <li>• Lactate Clearance Goals</li>
                            <li>• Dynamic Fluid Responsiveness</li>
                            <li>• Echo-Guided Resuscitation</li>
                        </ul>
                    </div>
                </div>

                <div class="icon-container mb-8">
                    <div class="icon-card">
                        <i class="fas fa-heartbeat text-red-500"></i>
                        <h3 class="font-bold text-xl mb-2">Hemodynamic Mastery</h3>
                        <p>Comprehensive approach to shock resuscitation and monitoring</p>
                    </div>
                    <div class="icon-card">
                        <i class="fas fa-search-dollar text-blue-500"></i>
                        <h3 class="font-bold text-xl mb-2">Rapid Assessment</h3>
                        <p>Enhanced ability to identify shock etiology and initiate care</p>
                    </div>
                    <div class="icon-card">
                        <i class="fas fa-user-shield text-green-500"></i>
                        <h3 class="font-bold text-xl mb-2">Patient Safety</h3>
                        <p>Evidence-based protocols for vasopressors and fluid management</p>
                    </div>
                </div>

                <div class="text-center">
                    <div class="bg-green-50 p-8 rounded-lg mb-6">
                        <i class="fas fa-trophy text-6xl text-green-600 mb-4"></i>
                        <h2 class="text-2xl font-bold text-green-800 mb-2">Congratulations!</h2>
                        <p class="text-lg text-green-700">You have successfully completed the Shock course.</p>
                    </div>
                    <button class="btn js-complete-btn" data-on-click="handleCourseCompletion()">Complete Course</button>
                </div>
                <div class="text-center mt-8 text-sm text-gray-500">
                    <p>This course is based on current evidence-based guidelines including Surviving Sepsis Campaign 2026 and best practices in emergency medicine as of 2026.</p>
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

        function nextSlide() { if (currentSlide < totalSlides) showSlide(currentSlide + 1); }
        function prevSlide() { if (currentSlide > 1) showSlide(currentSlide - 1); }

        function showShockDetails(type) {
            const container = document.getElementById('shock-details');
            let content = '';
            if (type === 'hypovolemic') content = '<div class="p-4 bg-blue-100 rounded border-l-4 border-blue-500 text-blue-800"><strong>Hypovolemic:</strong> Reduced preload due to loss of volume (blood or fluids). Tank is empty.</div>';
            if (type === 'cardiogenic') content = '<div class="p-4 bg-red-100 rounded border-l-4 border-red-500 text-red-800"><strong>Cardiogenic:</strong> Pump failure despite adequate preload. Tank is full, pump is broken.</div>';
            if (type === 'distributive') content = '<div class="p-4 bg-purple-100 rounded border-l-4 border-purple-500 text-purple-800"><strong>Distributive:</strong> Massive vasodilation. Pipes are too big. Tank is effectively relative empty.</div>';
            if (type === 'obstructive') content = '<div class="p-4 bg-orange-100 rounded border-l-4 border-orange-500 text-orange-800"><strong>Obstructive:</strong> Extra-cardiac blockage of blood flow (Tamponade, PE, PTX).</div>';
            container.innerHTML = content;
        }

        function selectQuizAnswer(element, selectedIndex, questionNumber) {
            const correctAnswers = [2, 1, 2, 1, 2]; // 0-indexed: C, B, C, B, C
            const correctIndex = correctAnswers[questionNumber - 1];
            const isCorrect = selectedIndex === correctIndex;
            const options = element.parentNode.querySelectorAll('.quiz-option');
            const explanationDiv = document.getElementById(`quizExplanation${questionNumber}`);
            const nextBtn = document.getElementById(`nextBtn${questionNumber}`);

            options.forEach(opt => { opt.classList.add('disabled'); opt.onclick = null; });
            element.classList.add('selected');
            if (isCorrect) element.classList.add('correct');
            else {
                element.classList.add('incorrect');
                options[correctIndex].classList.add('correct');
            }
            if (explanationDiv) explanationDiv.style.display = 'block';
            if (nextBtn) nextBtn.style.display = 'inline-flex';
        }

        function startQuiz() { showSlide(23); }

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
    

</script>
</body>

</html>
