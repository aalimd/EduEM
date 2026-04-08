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
$courseTitle = 'Weakness Evaluation';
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
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <!-- Using local production-ready Tailwind CSS -->
    <link rel="stylesheet" href="../../css/tailwind.min.css">
    <script nonce="<?php echo $cspNonce; ?>" src="../../assets/script.js?v=2.4"></script>
    <style>
        body {
            font-family: Inter, sans-serif;
            margin: 0;
            padding: 0;
            background: var(--slide-bg);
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
            background: #3b82f6;
            width: 0%;
            transition: width 0.3s;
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
            box-shadow: 0 4px 12px rgba(59, 130, 246, 0.4);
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

        .slide {
            min-height: 100vh;
            width: 100%;
            display: none;
            align-items: stretch;
            justify-content: center;
            padding: 1rem;
            transition: opacity 0.5s ease-in-out;
        }

        .slide.active {
            display: flex;
            animation: slideInHorizontal 0.6s ease-in-out;
        }

        .slide-content {
            display: flex;
            flex-direction: row;
            gap: 1.5rem;
            width: 100%;
            max-width: 1200px;
            align-items: flex-start;
            flex-wrap: wrap;
        }

        .content-section {
            flex: 1;
            min-width: 300px;
            max-width: 100%;
            padding: 0.5rem;
        }

        @media (max-width: 768px) {
            .slide-content {
                flex-direction: column;
                gap: 1rem;
            }

            .content-section {
                min-width: 100%;
                max-width: 100%;
            }

            .slide {
                padding: 0.5rem;
            }
        }

        .container {
            max-width: none;
            width: 100%;
            background: var(--card-bg);
            backdrop-filter: blur(20px);
            border-radius: 16px;
            box-shadow: 0 10px 30px -5px rgba(0, 0, 0, 0.1);
            overflow: hidden;
            margin: 0.5rem;
            height: fit-content;
            min-height: calc(100vh - 2rem);
            border: 1px solid var(--card-border);
}

        @keyframes slideInHorizontal {
            from {
                opacity: 0;
                transform: translateX(-20px);
            }

            to {
                opacity: 1;
                transform: translateX(0);
            }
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
            padding: 1rem;
            height: 100%;
            overflow-y: auto;
        }

        .section-title {
            color: var(--primary);
            font-size: clamp(1.25rem, 3vw, 1.75rem);
            margin-bottom: 1rem;
            border-left: 4px solid var(--primary);
            padding-left: 0.75rem;
            font-weight: 600;
        }

        .icon-container {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 1.5rem;
            margin: 2rem 0;
        }

        .icon-card {
            background: var(--card-bg);
            border-radius: 10px;
            padding: 1rem;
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
            font-size: 2.5rem;
            margin-bottom: 0.75rem;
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
            font-size: 1.2rem;
            color: #9ca3af;
            cursor: pointer;
            margin-left: 10px;
            padding: 0;
            line-height: 1;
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

    </script>
    <div class="progress-bar">
        <div class="progress-fill"></div>
    </div>

    <!-- Slide 1: Title Slide -->
    
    <!-- Theme Toggle -->

    <div class="slide active" id="slide1">
        <div class="container">
            <div class="header">
                <h1><i class="fas fa-brain"></i> <?php echo htmlspecialchars($courseTitle); ?></h1>
                <p><?php echo htmlspecialchars($courseSubtitle); ?> | <?php echo $courseYear; ?> Edition</p>
            </div>
            <div class="content">
                <div class="slide-content">
                    <div class="content-section">
                        <h2 class="section-title">Clinical Challenge</h2>
                        <p style="font-size: 1rem; color: var(--gray-700); line-height: 1.6; margin-bottom: 1rem;">
                            Acute weakness is a common emergency presentation with diverse etiologies ranging from
                            benign to life-threatening. The key is rapid assessment, localization, and targeted
                            management
                            to prevent complications and optimize outcomes.
                        </p>
                        <div class="grid-3">
                            <div class="icon-card">
                                <i class="fas fa-search"></i>
                                <h3 class="font-bold mb-2">Rapid Assessment</h3>
                                <p class="text-sm">Systematic evaluation of weakness patterns</p>
                            </div>
                            <div class="icon-card">
                                <i class="fas fa-map-marked-alt"></i>
                                <h3 class="font-bold mb-2">Localization</h3>
                                <p class="text-sm">Neurological vs systemic causes</p>
                            </div>
                            <div class="icon-card">
                                <i class="fas fa-clock"></i>
                                <h3 class="font-bold mb-2">Time-Sensitive</h3>
                                <p class="text-sm">Identify treatable emergencies</p>
                            </div>
                        </div>
                    </div>
                    <div class="content-section">
                        <h2 class="section-title">Learning Objectives</h2>
                        <div class="card">
                            <h4 class="font-bold mb-3" style="color: var(--primary);"><i
                                    class="fas fa-check-circle"></i> By the end of this course, you will be able to:
                            </h4>
                            <ul class="text-sm space-y-2" style="list-style: none; padding: 0;">
                                <li>• Differentiate upper motor neuron vs lower motor neuron weakness</li>
                                <li>• Recognize neuromuscular junction disorders</li>
                                <li>• Identify myopathic causes of weakness</li>
                                <li>• Perform targeted neurological examination</li>
                                <li>• Order appropriate diagnostic tests</li>
                                <li>• Initiate emergent treatment for life-threatening causes</li>
                            </ul>
                        </div>
                        <div class="nav-buttons" style="margin-top: 2rem;">
                            <div></div>
                            <button class="btn btn-primary" data-on-click="nextSlide()">Begin Course <i
                                    class="fas fa-arrow-right"></i></button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Slide 2: Learning Objectives -->
    <div class="slide" id="slide2">
        <div class="container">
            <div class="header">
                <h1><i class="fas fa-bullseye"></i> Learning Objectives</h1>
                <p>Course Goals & Outcomes</p>
            </div>
            <div class="content">
                <div class="slide-content">
                    <div class="content-section">
                        <h2 class="section-title">Course Overview</h2>
                        <div class="card" style="margin-bottom: 1rem;">
                            <h4 class="font-bold mb-2" style="color: var(--primary);"><i class="fas fa-book-open"></i>
                                Scope & Coverage</h4>
                            <p class="text-sm">Comprehensive coverage of neuromuscular weakness, from rapid assessment
                                to
                                definitive management in the emergency setting.</p>
                        </div>
                        <div class="card">
                            <h4 class="font-bold mb-2" style="color: var(--primary);"><i
                                    class="fas fa-graduation-cap"></i> Core Competencies</h4>
                            <p class="text-sm">Develop skills in localizing lesions, differentiating central vs
                                peripheral
                                causes, and identifying life-threatening conditions.</p>
                        </div>
                    </div>
                    <div class="content-section">
                        <h2 class="section-title">Learning Objectives</h2>
                        <div class="card">
                            <h4 class="font-bold mb-3" style="color: var(--primary);"><i
                                    class="fas fa-check-circle"></i> By the end of this course, you will be able to:
                            </h4>
                            <ul class="text-sm space-y-2" style="list-style: none; padding: 0;">
                                <li>• Differentiate upper motor neuron vs lower motor neuron weakness</li>
                                <li>• Recognize neuromuscular junction disorders</li>
                                <li>• Identify myopathic causes of weakness</li>
                                <li>• Perform targeted neurological examination</li>
                                <li>• Order appropriate diagnostic tests</li>
                                <li>• Initiate emergent treatment for life-threatening causes</li>
                            </ul>
                        </div>
                        <div class="nav-buttons" style="margin-top: 2rem;">
                            <button class="btn btn-secondary" data-on-click="prevSlide()"><i class="fas fa-arrow-left"></i>
                                Previous</button>
                            <button class="btn btn-primary" data-on-click="nextSlide()">Continue <i
                                    class="fas fa-arrow-right"></i></button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Slide 3: Epidemiology -->
    <div class="slide" id="slide3">
        <div class="container">
            <div class="header">
                <h1>Epidemiology</h1>
                <p>Understanding the Scope</p>
            </div>
            <div class="content">
                <div class="slide-content">
                    <div class="content-section">
                        <h2 class="section-title">Epidemiology</h2>
                        <div class="card">
                            <h4 class="font-bold mb-2" style="color: var(--primary);"><i class="fas fa-chart-bar"></i>
                                Prevalence in ED</h4>
                            <p class="text-sm">Weakness is one of the most frequent complaints in emergency departments,
                                accounting for 5-10% of all ED visits. It spans all age groups and can be the presenting
                                symptom of life-threatening conditions.</p>
                        </div>
                        <div class="card" style="margin-top: 1rem;">
                            <h4 class="font-bold mb-2" style="color: var(--primary);"><i
                                    class="fas fa-exclamation-triangle"></i> Clinical Importance</h4>
                            <p class="text-sm">Proper evaluation is crucial as weakness can range from benign conditions
                                like fatigue to life-threatening emergencies like Guillain-Barré syndrome or stroke.</p>
                        </div>
                    </div>
                    <div class="content-section">
                        <h2 class="section-title">Clinical Patterns</h2>
                        <div class="grid-2">
                            <div class="icon-card">
                                <i class="fas fa-clock"></i>
                                <h3 class="font-bold mb-2">Acute Onset</h3>
                                <p class="text-sm">Minutes to hours - stroke, GBS, trauma</p>
                            </div>
                            <div class="icon-card">
                                <i class="fas fa-calendar-alt"></i>
                                <h3 class="font-bold mb-2">Subacute</h3>
                                <p class="text-sm">Days to weeks - infections, toxins</p>
                            </div>
                            <div class="icon-card">
                                <i class="fas fa-infinity"></i>
                                <h3 class="font-bold mb-2">Chronic</h3>
                                <p class="text-sm">Months to years - neuromuscular diseases</p>
                            </div>
                            <div class="icon-card">
                                <i class="fas fa-wave-square"></i>
                                <h3 class="font-bold mb-2">Fluctuating</h3>
                                <p class="text-sm">Variable throughout day - MG, Eaton-Lambert</p>
                            </div>
                        </div>
                        <div class="nav-buttons" style="margin-top: 2rem;">
                            <button class="btn btn-secondary" data-on-click="prevSlide()"><i class="fas fa-arrow-left"></i>
                                Previous</button>
                            <button class="btn btn-primary" data-on-click="nextSlide()">Continue <i
                                    class="fas fa-arrow-right"></i></button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Slide 4: Pathophysiology -->
    <div class="slide" id="slide4">
        <div class="container">
            <div class="header">
                <h1>Pathophysiology</h1>
                <p>Understanding the Disease Process</p>
            </div>
            <div class="content">
                <div class="slide-content">
                    <div class="content-section">
                        <h2 class="section-title">Neurological Levels</h2>
                        <div class="card">
                            <h4 class="font-bold mb-2" style="color: var(--primary);"><i class="fas fa-brain"></i>
                                Central Nervous System</h4>
                            <ul class="text-sm space-y-2" style="list-style: none; padding: 0;">
                                <li>• Cerebral cortex and subcortical structures</li>
                                <li>• Brainstem motor pathways</li>
                                <li>• Spinal cord corticospinal tracts</li>
                                <li>• Results in upper motor neuron signs</li>
                            </ul>
                        </div>
                        <div class="card" style="margin-top: 1rem;">
                            <h4 class="font-bold mb-2" style="color: var(--primary);"><i
                                    class="fas fa-network-wired"></i> Peripheral Nervous System</h4>
                            <ul class="text-sm space-y-2" style="list-style: none; padding: 0;">
                                <li>• Spinal nerve roots</li>
                                <li>• Peripheral nerves</li>
                                <li>• Neuromuscular junction</li>
                                <li>• Skeletal muscle fibers</li>
                            </ul>
                        </div>
                    </div>
                    <div class="content-section">
                        <h2 class="section-title">Clinical Signs</h2>
                        <div class="grid-2">
                            <div class="card">
                                <h4 class="font-bold mb-2" style="color: var(--secondary);"><i
                                        class="fas fa-plus-circle"></i> Upper Motor Neuron</h4>
                                <ul class="text-sm space-y-2" style="list-style: none; padding: 0;">
                                    <li>• Spasticity & hypertonia</li>
                                    <li>• Hyperreflexia & clonus</li>
                                    <li>• Babinski sign present</li>
                                    <li>• Minimal muscle atrophy</li>
                                </ul>
                            </div>
                            <div class="card">
                                <h4 class="font-bold mb-2" style="color: var(--accent);"><i
                                        class="fas fa-minus-circle"></i> Lower Motor Neuron</h4>
                                <ul class="text-sm space-y-2" style="list-style: none; padding: 0;">
                                    <li>• Flaccidity & hypotonia</li>
                                    <li>• Hyporeflexia/areflexia</li>
                                    <li>• Fasciculations & atrophy</li>
                                    <li>• No Babinski sign</li>
                                </ul>
                            </div>
                        </div>
                        <div class="highlight-box">
                            <h4 class="font-bold"><i class="fas fa-info-circle"></i> Localization Principle</h4>
                            <p class="text-sm">Clinical signs help localize the lesion level. Upper motor neuron signs
                                suggest CNS involvement, while lower motor neuron signs indicate peripheral nervous
                                system pathology.</p>
                        </div>
                        <div class="nav-buttons" style="margin-top: 2rem;">
                            <button class="btn btn-secondary" data-on-click="prevSlide()"><i class="fas fa-arrow-left"></i>
                                Previous</button>
                            <button class="btn btn-primary" data-on-click="nextSlide()">Continue <i
                                    class="fas fa-arrow-right"></i></button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Slide 5: Clinical Presentation -->
    <div class="slide" id="slide5">
        <div class="container">
            <div class="header">
                <h1>Clinical Presentation</h1>
                <p>Signs and Symptoms</p>
            </div>
            <div class="content">
                <div class="slide-content">
                    <div class="content-section">
                        <h2 class="section-title">Symptoms & History</h2>
                        <div class="card">
                            <h4 class="font-bold mb-2" style="color: var(--primary);"><i
                                    class="fas fa-clipboard-list"></i> Key Historical Elements</h4>
                            <ul class="text-sm space-y-2" style="list-style: none; padding: 0;">
                                <li>• Onset: Sudden (seconds) vs gradual (days/weeks)</li>
                                <li>• Distribution: Generalized, proximal, distal, focal</li>
                                <li>• Progression: Static, improving, or worsening</li>
                                <li>• Triggers: Exercise, food, medications, infections</li>
                                <li>• Associated symptoms: Pain, sensory changes, fatigue</li>
                            </ul>
                        </div>
                        <div class="card" style="margin-top: 1rem;">
                            <h4 class="font-bold mb-2" style="color: var(--primary);"><i class="fas fa-clock"></i> Time
                                Course Patterns</h4>
                            <ul class="text-sm space-y-2" style="list-style: none; padding: 0;">
                                <li>• Hyperacute: Seconds to minutes (stroke, trauma)</li>
                                <li>• Acute: Hours to days (GBS, toxins)</li>
                                <li>• Subacute: Days to weeks (infections, myopathies)</li>
                                <li>• Chronic: Months to years (degenerative diseases)</li>
                            </ul>
                        </div>
                    </div>
                    <div class="content-section">
                        <h2 class="section-title">Physical Examination</h2>
                        <div class="grid-2">
                            <div class="icon-card">
                                <i class="fas fa-hand-paper"></i>
                                <h3 class="font-bold mb-2">Motor Testing</h3>
                                <p class="text-sm">Manual muscle testing (MRC scale 0-5)</p>
                            </div>
                            <div class="icon-card">
                                <i class="fas fa-brain"></i>
                                <h3 class="font-bold mb-2">Reflexes</h3>
                                <p class="text-sm">Hypo/hyperreflexia, clonus</p>
                            </div>
                            <div class="icon-card">
                                <i class="fas fa-eye"></i>
                                <h3 class="font-bold mb-2">Cranial Nerves</h3>
                                <p class="text-sm">Facial weakness, diplopia, dysphagia</p>
                            </div>
                            <div class="icon-card">
                                <i class="fas fa-walking"></i>
                                <h3 class="font-bold mb-2">Gait & Coordination</h3>
                                <p class="text-sm">Ataxia, steppage gait, tandem walking</p>
                            </div>
                        </div>
                        <div class="nav-buttons" style="margin-top: 2rem;">
                            <button class="btn btn-secondary" data-on-click="prevSlide()"><i class="fas fa-arrow-left"></i>
                                Previous</button>
                            <button class="btn btn-primary" data-on-click="nextSlide()">Continue <i
                                    class="fas fa-arrow-right"></i></button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Slide 6: Initial Assessment -->
    <div class="slide" id="slide6">
        <div class="container">
            <div class="header">
                <h1>Initial Assessment</h1>
                <p>Primary Survey</p>
            </div>
            <div class="content">
                <div class="slide-content">
                    <div class="content-section">
                        <h2 class="section-title">Emergency ABCs</h2>
                        <div class="card">
                            <h4 class="font-bold mb-2" style="color: var(--danger);"><i
                                    class="fas fa-exclamation-triangle"></i> Critical Assessment</h4>
                            <p class="text-sm">Acute weakness can rapidly progress to respiratory failure. Always
                                prioritize
                                ABCs in the initial evaluation.</p>
                        </div>
                        <div class="grid-2" style="margin-top: 1rem;">
                            <div class="card">
                                <h4 class="font-bold mb-2" style="color: var(--danger);"><i class="fas fa-lungs"></i>
                                    Airway & Breathing</h4>
                                <ul class="text-sm space-y-2" style="list-style: none; padding: 0;">
                                    <li>• Assess gag reflex (bulbar involvement)</li>
                                    <li>• Check negative inspiratory force (NIF)</li>
                                    <li>• Monitor respiratory rate and pattern</li>
                                    <li>• Early intubation if VC &lt; 15-20 mL/kg</li>
                                </ul>
                            </div>
                            <div class="card">
                                <h4 class="font-bold mb-2" style="color: var(--danger);"><i
                                        class="fas fa-heartbeat"></i> Circulation & Disability</h4>
                                <ul class="text-sm space-y-2" style="list-style: none; padding: 0;">
                                    <li>• Monitor BP and heart rate</li>
                                    <li>• Check for orthostatic changes</li>
                                    <li>• Assess level of consciousness</li>
                                    <li>• Rapid neurological assessment</li>
                                </ul>
                            </div>
                        </div>
                    </div>
                    <div class="content-section">
                        <h2 class="section-title">Immediate Interventions</h2>
                        <div class="card">
                            <h4 class="font-bold mb-2" style="color: var(--warning);"><i class="fas fa-ambulance"></i>
                                Life-Threatening Conditions</h4>
                            <ul class="text-sm space-y-2" style="list-style: none; padding: 0;">
                                <li>• Guillain-Barré syndrome (rapid progression)</li>
                                <li>• Myasthenic crisis (respiratory failure)</li>
                                <li>• Spinal cord compression (sensory level)</li>
                                <li>• Botulism (descending paralysis)</li>
                                <li>• Stroke with brainstem involvement</li>
                            </ul>
                        </div>
                        <div class="card" style="margin-top: 1rem;">
                            <h4 class="font-bold mb-2" style="color: var(--success);"><i class="fas fa-shield-alt"></i>
                                Stabilization Steps</h4>
                            <ul class="text-sm space-y-2" style="list-style: none; padding: 0;">
                                <li>• Secure airway if indicated</li>
                                <li>• Supplemental oxygen</li>
                                <li>• IV access and monitoring</li>
                                <li>• Consult neurology/neurosurgery</li>
                                <li>• Consider ICU admission</li>
                            </ul>
                        </div>
                        <div class="nav-buttons" style="margin-top: 2rem;">
                            <button class="btn btn-secondary" data-on-click="prevSlide()"><i class="fas fa-arrow-left"></i>
                                Previous</button>
                            <button class="btn btn-primary" data-on-click="nextSlide()">Continue <i
                                    class="fas fa-arrow-right"></i></button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Slide 7: History Taking -->
    <div class="slide" id="slide7">
        <div class="container">
            <div class="header">
                <h1>History Taking</h1>
                <p>Comprehensive Patient Interview</p>
            </div>
            <div class="content">
                <div class="slide-content">
                    <div class="content-section">
                        <h2 class="section-title">Temporal Characteristics</h2>
                        <div class="card">
                            <h4 class="font-bold mb-2" style="color: var(--primary);"><i class="fas fa-clock"></i> Onset
                                & Progression</h4>
                            <ul class="text-sm space-y-2" style="list-style: none; padding: 0;">
                                <li>• <strong>Sudden onset</strong>: Seconds to minutes (stroke, trauma, seizure)</li>
                                <li>• <strong>Acute onset</strong>: Hours to days (GBS, toxins, metabolic)</li>
                                <li>• <strong>Subacute onset</strong>: Days to weeks (infections, inflammatory)</li>
                                <li>• <strong>Chronic onset</strong>: Months to years (degenerative, genetic)</li>
                            </ul>
                        </div>
                        <div class="card" style="margin-top: 1rem;">
                            <h4 class="font-bold mb-2" style="color: var(--primary);"><i class="fas fa-chart-line"></i>
                                Progression Pattern</h4>
                            <ul class="text-sm space-y-2" style="list-style: none; padding: 0;">
                                <li>• <strong>Monophasic</strong>: Single episode (stroke, trauma)</li>
                                <li>• <strong>Progressive</strong>: Worsening over time (GBS, malignancy)</li>
                                <li>• <strong>Relapsing</strong>: Multiple episodes (MS, CIDP)</li>
                                <li>• <strong>Fluctuating</strong>: Variable throughout day (MG, LEMS)</li>
                            </ul>
                        </div>
                    </div>
                    <div class="content-section">
                        <h2 class="section-title">Associated Features</h2>
                        <div class="grid-2">
                            <div class="icon-card">
                                <i class="fas fa-eye"></i>
                                <h3 class="font-bold mb-2">Visual Symptoms</h3>
                                <p class="text-sm">Diplopia, ptosis, vision changes</p>
                            </div>
                            <div class="icon-card">
                                <i class="fas fa-volume-up"></i>
                                <h3 class="font-bold mb-2">Speech/Swallowing</h3>
                                <p class="text-sm">Dysarthria, dysphagia, hoarseness</p>
                            </div>
                            <div class="icon-card">
                                <i class="fas fa-brain"></i>
                                <h3 class="font-bold mb-2">Cognitive Changes</h3>
                                <p class="text-sm">Confusion, memory loss, personality changes</p>
                            </div>
                            <div class="icon-card">
                                <i class="fas fa-heartbeat"></i>
                                <h3 class="font-bold mb-2">Autonomic Symptoms</h3>
                                <p class="text-sm">Orthostatic hypotension, urinary retention</p>
                            </div>
                        </div>
                        <div class="highlight-box">
                            <h4 class="font-bold"><i class="fas fa-info-circle"></i> Red Flags</h4>
                            <p class="text-sm">Rapid progression over hours, respiratory symptoms, bulbar involvement,
                                or bowel/bladder dysfunction require urgent evaluation and admission.</p>
                        </div>
                        <div class="nav-buttons" style="margin-top: 2rem;">
                            <button class="btn btn-secondary" data-on-click="prevSlide()"><i class="fas fa-arrow-left"></i>
                                Previous</button>
                            <button class="btn btn-primary" data-on-click="nextSlide()">Continue <i
                                    class="fas fa-arrow-right"></i></button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Slide 8: Physical Examination -->
    <div class="slide" id="slide8">
        <div class="container">
            <div class="header">
                <h1>Physical Examination</h1>
                <p>Systematic Assessment</p>
            </div>
            <div class="content">
                <div class="slide-content">
                    <div class="content-section">
                        <h2 class="section-title">Motor System</h2>
                        <div class="grid-2">
                            <div class="card">
                                <h4 class="font-bold mb-2" style="color: var(--primary);"><i
                                        class="fas fa-hand-paper"></i> Strength Testing</h4>
                                <ul class="text-sm space-y-2" style="list-style: none; padding: 0;">
                                    <li>• MRC scale: 0 (no contraction) to 5 (normal)</li>
                                    <li>• Test all major muscle groups</li>
                                    <li>• Compare bilateral strength</li>
                                    <li>• Note patterns: proximal vs distal</li>
                                </ul>
                            </div>
                            <div class="card">
                                <h4 class="font-bold mb-2" style="color: var(--primary);"><i
                                        class="fas fa-wave-square"></i> Tone & Reflexes</h4>
                                <ul class="text-sm space-y-2" style="list-style: none; padding: 0;">
                                    <li>• Tone: Normal, spastic, flaccid, rigid</li>
                                    <li>• Reflexes: 0-4+ scale, clonus</li>
                                    <li>• Babinski sign (extensor plantar)</li>
                                    <li>• Hoffman sign (upper extremity)</li>
                                </ul>
                            </div>
                        </div>
                        <div class="card" style="margin-top: 1rem;">
                            <h4 class="font-bold mb-2" style="color: var(--primary);"><i class="fas fa-walking"></i>
                                Coordination & Gait</h4>
                            <ul class="text-sm space-y-2" style="list-style: none; padding: 0;">
                                <li>• Finger-nose-finger test</li>
                                <li>• Heel-shin test</li>
                                <li>• Rapid alternating movements</li>
                                <li>• Romberg test (sensory ataxia)</li>
                                <li>• Gait assessment (wide-based, tandem)</li>
                            </ul>
                        </div>
                    </div>
                    <div class="content-section">
                        <h2 class="section-title">Sensory & Special Tests</h2>
                        <div class="grid-2">
                            <div class="card">
                                <h4 class="font-bold mb-2" style="color: var(--secondary);"><i
                                        class="fas fa-hand-sparkles"></i> Primary Modalities</h4>
                                <ul class="text-sm space-y-2" style="list-style: none; padding: 0;">
                                    <li>• Light touch (cotton wisp)</li>
                                    <li>• Pain (safety pin)</li>
                                    <li>• Temperature (cold/warm)</li>
                                    <li>• Vibration (128 Hz tuning fork)</li>
                                    <li>• Position sense (proprioception)</li>
                                </ul>
                            </div>
                            <div class="card">
                                <h4 class="font-bold mb-2" style="color: var(--secondary);"><i
                                        class="fas fa-map-marked-alt"></i> Dermatomes & Patterns</h4>
                                <ul class="text-sm space-y-2" style="list-style: none; padding: 0;">
                                    <li>• C5-T1: Upper extremity</li>
                                    <li>• L2-S1: Lower extremity</li>
                                    <li>• Stocking-glove distribution</li>
                                    <li>• Saddle anesthesia</li>
                                    <li>• Midline sparing vs crossing</li>
                                </ul>
                            </div>
                        </div>
                        <div class="card" style="margin-top: 1rem;">
                            <h4 class="font-bold mb-2" style="color: var(--secondary);"><i
                                    class="fas fa-stethoscope"></i> Special Signs</h4>
                            <ul class="text-sm space-y-2" style="list-style: none; padding: 0;">
                                <li>• Romberg test (proprioceptive loss)</li>
                                <li>• Lhermitte's sign (neck flexion)</li>
                                <li>• Tinel's sign (nerve compression)</li>
                                <li>• Phalen's test (carpal tunnel)</li>
                                <li>• Straight leg raise (sciatica)</li>
                            </ul>
                        </div>
                        <div class="nav-buttons" style="margin-top: 2rem;">
                            <button class="btn btn-secondary" data-on-click="prevSlide()"><i class="fas fa-arrow-left"></i>
                                Previous</button>
                            <button class="btn btn-primary" data-on-click="nextSlide()">Continue <i
                                    class="fas fa-arrow-right"></i></button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Slide 9: Differential Diagnosis -->
    <div class="slide" id="slide9">
        <div class="container">
            <div class="header">
                <h1>Differential Diagnosis</h1>
                <p>Common Causes of Weakness</p>
            </div>
            <div class="content">
                <h2 class="section-title">Neurological Causes</h2>
                <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                    <div class="bg-red-50 p-4 rounded-lg border-l-4 border-red-500">
                        <h3 class="font-bold text-red-800 mb-2">Acute Emergencies</h3>
                        <ul class="list-disc pl-5 text-sm space-y-1">
                            <li><strong>Guillain-Barré:</strong> Ascending paralysis, areflexia</li>
                            <li><strong>Myasthenic Crisis:</strong> Fatiguable weakness, ptosis</li>
                            <li><strong>Stroke:</strong> Sudden focal deficit</li>
                            <li><strong>Periodic Paralysis:</strong> K+ shifts</li>
                        </ul>
                    </div>
                    <div class="bg-blue-50 p-4 rounded-lg border-l-4 border-blue-500">
                        <h3 class="font-bold text-blue-800 mb-2">Subacute Conditions</h3>
                        <ul class="list-disc pl-5 text-sm space-y-1">
                            <li><strong>Multiple Sclerosis:</strong> CNS plaques, vision loss</li>
                            <li><strong>Polymyositis:</strong> Proximal weakness, high CK</li>
                            <li><strong>Thyroid Disease:</strong> Metabolic myopathy</li>
                            <li><strong>Toxic/Drug:</strong> Statins, steroids</li>
                        </ul>
                    </div>
                    <div class="bg-green-50 p-4 rounded-lg border-l-4 border-green-500">
                        <h3 class="font-bold text-green-800 mb-2">Chronic Conditions</h3>
                        <ul class="list-disc pl-5 text-sm space-y-1">
                            <li><strong>ALS:</strong> Mixed UMN/LMN signs</li>
                            <li><strong>Muscular Dystrophy:</strong> Genetic, progressive</li>
                            <li><strong>Peripheral Neuropathy:</strong> Diabetes, alcohol</li>
                            <li><strong>Myopathy:</strong> Inclusion body myositis</li>
                        </ul>
                    </div>
                </div>
                <div class="slide-content">
                    <div class="content-section">
                        <h2 class="section-title">Acute Emergencies</h2>
                        <div class="card" style="border-left: 4px solid var(--danger);">
                            <h4 class="font-bold mb-2" style="color: var(--danger);"><i
                                    class="fas fa-exclamation-triangle"></i> Life-Threatening Causes</h4>
                            <ul class="text-sm space-y-2" style="list-style: none; padding: 0;">
                                <li>• <strong>Guillain-Barré syndrome:</strong> Ascending paralysis, areflexia</li>
                                <li>• <strong>Myasthenic crisis:</strong> Respiratory failure, bulbar weakness</li>
                                <li>• <strong>Acute stroke:</strong> Sudden focal deficit, NIHSS scoring</li>
                                <li>• <strong>Spinal cord compression:</strong> Back pain, bilateral weakness</li>
                                <li>• <strong>Botulism:</strong> Descending paralysis, gastrointestinal prodrome</li>
                            </ul>
                        </div>
                        <div class="card" style="margin-top: 1rem;">
                            <h4 class="font-bold mb-2" style="color: var(--warning);"><i class="fas fa-clock"></i>
                                Time-Critical Interventions</h4>
                            <ul class="text-sm space-y-2" style="list-style: none; padding: 0;">
                                <li>• Immediate ABC assessment</li>
                                <li>• IVIG/plasmapheresis for GBS</li>
                                <li>• Antitoxin for botulism</li>
                                <li>• Thrombolysis for eligible strokes</li>
                                <li>• Surgical decompression for cord compression</li>
                            </ul>
                        </div>
                    </div>
                    <div class="content-section">
                        <h2 class="section-title">Progressive & Chronic Causes</h2>
                        <div class="grid-2">
                            <div class="icon-card">
                                <i class="fas fa-brain"></i>
                                <h3 class="font-bold mb-2">Central Nervous System</h3>
                                <p class="text-sm">MS, ALS, Parkinson's, dementia</p>
                            </div>
                            <div class="icon-card">
                                <i class="fas fa-network-wired"></i>
                                <h3 class="font-bold mb-2">Peripheral Nerves</h3>
                                <p class="text-sm">Diabetic neuropathy, CIDP, toxic</p>
                            </div>
                            <div class="icon-card">
                                <i class="fas fa-plug"></i>
                                <h3 class="font-bold mb-2">Neuromuscular Junction</h3>
                                <p class="text-sm">Myasthenia gravis, LEMS</p>
                            </div>
                            <div class="icon-card">
                                <i class="fas fa-dumbbell"></i>
                                <h3 class="font-bold mb-2">Muscle Disorders</h3>
                                <p class="text-sm">Inflammatory, metabolic, genetic</p>
                            </div>
                        </div>
                        <div class="highlight-box">
                            <h4 class="font-bold"><i class="fas fa-info-circle"></i> Diagnostic Approach</h4>
                            <p class="text-sm">Start with localization (UMN vs LMN), then consider timing and associated
                                features. Laboratory testing and imaging guide definitive diagnosis.</p>
                        </div>
                        <div class="nav-buttons" style="margin-top: 2rem;">
                            <button class="btn btn-secondary" data-on-click="prevSlide()"><i class="fas fa-arrow-left"></i>
                                Previous</button>
                            <button class="btn btn-primary" data-on-click="nextSlide()">Continue <i
                                    class="fas fa-arrow-right"></i></button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Slide 10: Diagnostic Workup -->
    <div class="slide" id="slide10">
        <div class="container">
            <div class="header">
                <h1>Diagnostic Workup</h1>
                <p>Appropriate Testing</p>
            </div>
            <div class="content">
                <div class="slide-content">
                    <div class="content-section">
                        <h2 class="section-title">Laboratory Evaluation</h2>
                        <div class="card">
                            <h4 class="font-bold mb-2" style="color: var(--primary);"><i class="fas fa-vial"></i> Basic
                                Blood Tests</h4>
                            <ul class="text-sm space-y-2" style="list-style: none; padding: 0;">
                                <li>• <strong>CBC:</strong> Anemia, infection, leukemia</li>
                                <li>• <strong>CMP/BMP:</strong> Electrolytes, renal/hepatic function</li>
                                <li>• <strong>Thyroid panel:</strong> Hypothyroidism, thyrotoxicosis</li>
                                <li>• <strong>Vitamin B12/folate:</strong> Deficiency neuropathies</li>
                                <li>• <strong>Vitamin D:</strong> Proximal muscle weakness</li>
                            </ul>
                        </div>
                        <div class="card" style="margin-top: 1rem;">
                            <h4 class="font-bold mb-2" style="color: var(--secondary);"><i class="fas fa-dna"></i>
                                Muscle & Autoimmune Tests</h4>
                            <ul class="text-sm space-y-2" style="list-style: none; padding: 0;">
                                <li>• <strong>CK, aldolase:</strong> Muscle inflammation/damage</li>
                                <li>• <strong>ANA, ESR:</strong> Systemic inflammatory disorders</li>
                                <li>• <strong>Acetylcholine receptor antibodies:</strong> Myasthenia gravis</li>
                                <li>• <strong>Ganglioside antibodies:</strong> Guillain-Barré syndrome</li>
                                <li>• <strong>Paraneoplastic panel:</strong> Cancer-associated syndromes</li>
                            </ul>
                        </div>
                    </div>
                    <div class="content-section">
                        <h2 class="section-title">Advanced Testing</h2>
                        <div class="grid-2">
                            <div class="icon-card">
                                <i class="fas fa-bolt"></i>
                                <h3 class="font-bold mb-2">Electrophysiology</h3>
                                <p class="text-sm">EMG/NCS for nerve and muscle function</p>
                            </div>
                            <div class="icon-card">
                                <i class="fas fa-brain"></i>
                                <h3 class="font-bold mb-2">Neuroimaging</h3>
                                <p class="text-sm">MRI/CT for structural lesions</p>
                            </div>
                            <div class="icon-card">
                                <i class="fas fa-syringe"></i>
                                <h3 class="font-bold mb-2">CSF Analysis</h3>
                                <p class="text-sm">LP for inflammatory/infectious causes</p>
                            </div>
                            <div class="icon-card">
                                <i class="fas fa-dna"></i>
                                <h3 class="font-bold mb-2">Genetic Testing</h3>
                                <p class="text-sm">Muscular dystrophies, channelopathies</p>
                            </div>
                        </div>
                        <div class="highlight-box">
                            <h4 class="font-bold"><i class="fas fa-lightbulb"></i> Diagnostic Strategy</h4>
                            <p class="text-sm">Start with basic labs and focused history/exam. Advanced testing based on
                                clinical suspicion to avoid unnecessary costs and patient anxiety.</p>
                        </div>
                        <div class="nav-buttons" style="margin-top: 2rem;">
                            <button class="btn btn-secondary" data-on-click="prevSlide()"><i class="fas fa-arrow-left"></i>
                                Previous</button>
                            <button class="btn btn-primary" data-on-click="nextSlide()">Continue <i
                                    class="fas fa-arrow-right"></i></button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Slide 11: Treatment Principles -->
    <div class="slide" id="slide11">
        <div class="container">
            <div class="header">
                <h1>Treatment Principles</h1>
                <p>Evidence-Based Management</p>
            </div>
            <div class="content">
                <div class="slide-content">
                    <div class="content-section">
                        <h2 class="section-title">Acute Management</h2>
                        <div class="card">
                            <h4 class="font-bold mb-2" style="color: var(--danger);"><i
                                    class="fas fa-exclamation-triangle"></i> Life-Threatening Emergencies</h4>
                            <ul class="text-sm space-y-2" style="list-style: none; padding: 0;">
                                <li>• <strong>Respiratory failure:</strong> Early intubation, mechanical ventilation
                                </li>
                                <li>• <strong>Autonomic instability:</strong> Careful fluid/blood pressure management
                                </li>
                                <li>• <strong>Aspiration risk:</strong> NPO until swallowing evaluation</li>
                                <li>• <strong>DVT prophylaxis:</strong> Heparin/Lovenox in immobilized patients</li>
                                <li>• <strong>Pressure ulcers:</strong> Frequent repositioning, skin care</li>
                            </ul>
                        </div>
                        <div class="card" style="margin-top: 1rem;">
                            <h4 class="font-bold mb-2" style="color: var(--success);"><i class="fas fa-pills"></i>
                                Disease-Specific Treatments</h4>
                            <ul class="text-sm space-y-2" style="list-style: none; padding: 0;">
                                <li>• <strong>GBS:</strong> IVIG 0.4g/kg/day × 5 days OR plasma exchange</li>
                                <li>• <strong>Myasthenic crisis:</strong> ICU-level respiratory support plus IVIG or
                                    plasma exchange; adjust cholinesterase inhibitors based on airway secretions and
                                    ventilation status
                                </li>
                                <li>• <strong>Botulism:</strong> Equine antitoxin + supportive care</li>
                                <li>• <strong>Tick paralysis:</strong> Tick removal (often curative)</li>
                                <li>• <strong>Electrolyte disorders:</strong> Correct underlying abnormality</li>
                            </ul>
                        </div>
                    </div>
                    <div class="content-section">
                        <h2 class="section-title">Supportive & Preventive Care</h2>
                        <div class="grid-2">
                            <div class="icon-card">
                                <i class="fas fa-dumbbell"></i>
                                <h3 class="font-bold mb-2">Physical Therapy</h3>
                                <p class="text-sm">Early mobilization, prevent contractures</p>
                            </div>
                            <div class="icon-card">
                                <i class="fas fa-utensils"></i>
                                <h3 class="font-bold mb-2">Nutrition</h3>
                                <p class="text-sm">Swallowing evaluation, enteral feeding</p>
                            </div>
                            <div class="icon-card">
                                <i class="fas fa-user-nurse"></i>
                                <h3 class="font-bold mb-2">Nursing Care</h3>
                                <p class="text-sm">Skin integrity, positioning, hygiene</p>
                            </div>
                            <div class="icon-card">
                                <i class="fas fa-brain"></i>
                                <h3 class="font-bold mb-2">Psychological Support</h3>
                                <p class="text-sm">Anxiety, depression, coping strategies</p>
                            </div>
                        </div>
                        <div class="highlight-box success">
                            <h4 class="font-bold"><i class="fas fa-heartbeat"></i> Recovery & Rehabilitation</h4>
                            <p class="text-sm">Recovery varies by cause. Many immune-mediated, toxic, or metabolic
                                neuromuscular disorders improve with treatment and supportive care, while degenerative
                                disorders may require long-term supportive management. Early rehabilitation still helps
                                prevent secondary complications and optimize function.
                            </p>
                        </div>
                        <div class="nav-buttons" style="margin-top: 2rem;">
                            <button class="btn btn-secondary" data-on-click="prevSlide()"><i class="fas fa-arrow-left"></i>
                                Previous</button>
                            <button class="btn btn-primary" data-on-click="nextSlide()">Continue <i
                                    class="fas fa-arrow-right"></i></button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Slide 12: Medications -->
    <div class="slide" id="slide12">
        <div class="container">
            <div class="header">
                <h1>Medications</h1>
                <p>Pharmacological Management</p>
            </div>
            <div class="content">
                <div class="slide-content">
                    <div class="content-section">
                        <h2 class="section-title">Disease-Specific Treatments</h2>
                        <div class="card">
                            <h4 class="font-bold mb-2" style="color: var(--primary);"><i class="fas fa-pills"></i>
                                Autoimmune Neuromuscular Disorders</h4>
                            <ul class="text-sm space-y-2" style="list-style: none; padding: 0;">
                                <li>• <strong>Myasthenia gravis:</strong> Pyridostigmine (Mestinon) 30-60mg q4-6h</li>
                                <li>• <strong>Guillain-Barré:</strong> IVIG 0.4g/kg/day × 5 days OR plasma exchange</li>
                                <li>• <strong>CIDP:</strong> IVIG maintenance therapy every 3-4 weeks</li>
                                <li>• <strong>Polymyositis:</strong> Prednisone 1mg/kg/day with steroid-sparing agents
                                </li>
                                <li>• <strong>Dermatomyositis:</strong> Similar to polymyositis with skin involvement
                                </li>
                            </ul>
                        </div>
                        <div class="card" style="margin-top: 1rem;">
                            <h4 class="font-bold mb-2" style="color: var(--secondary);"><i class="fas fa-brain"></i>
                                Neurological Disorders</h4>
                            <ul class="text-sm space-y-2" style="list-style: none; padding: 0;">
                                <li>• <strong>Multiple sclerosis:</strong> Disease-modifying therapies (interferons,
                                    etc.)</li>
                                <li>• <strong>Parkinson's:</strong> Levodopa, dopamine agonists</li>
                                <li>• <strong>ALS:</strong> Riluzole (modest benefit), supportive care</li>
                                <li>• <strong>Stroke:</strong> Thrombolysis, antiplatelets, rehabilitation</li>
                                <li>• <strong>Spinal cord injury:</strong> Timely decompression/stabilization plus
                                    hemodynamic support; high-dose steroids are not routine
                                </li>
                            </ul>
                        </div>
                    </div>
                    <div class="content-section">
                        <h2 class="section-title">Supportive & Preventive Care</h2>
                        <div class="grid-2">
                            <div class="icon-card">
                                <i class="fas fa-balance-scale"></i>
                                <h3 class="font-bold mb-2">Electrolyte Disorders</h3>
                                <p class="text-sm">Correct K+, Ca++, Mg++ abnormalities</p>
                            </div>
                            <div class="icon-card">
                                <i class="fas fa-thyroid"></i>
                                <h3 class="font-bold mb-2">Endocrine Disorders</h3>
                                <p class="text-sm">Thyroid hormone, adrenal steroids</p>
                            </div>
                            <div class="icon-card">
                                <i class="fas fa-dna"></i>
                                <h3 class="font-bold mb-2">Vitamin Deficiencies</h3>
                                <p class="text-sm">B12, folate, vitamin D supplementation</p>
                            </div>
                            <div class="icon-card">
                                <i class="fas fa-pills"></i>
                                <h3 class="font-bold mb-2">Symptom Management</h3>
                                <p class="text-sm">Pain, spasticity, depression treatment</p>
                            </div>
                        </div>
                        <div class="highlight-box warning">
                            <h4 class="font-bold"><i class="fas fa-exclamation-triangle"></i> Medication Safety</h4>
                            <p class="text-sm">Avoid medications that worsen neuromuscular weakness (aminoglycosides,
                                neuromuscular blockers). Monitor for drug interactions and side effects.</p>
                        </div>
                        <div class="nav-buttons" style="margin-top: 2rem;">
                            <button class="btn btn-secondary" data-on-click="prevSlide()"><i class="fas fa-arrow-left"></i>
                                Previous</button>
                            <button class="btn btn-primary" data-on-click="nextSlide()">Continue <i
                                    class="fas fa-arrow-right"></i></button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Slide 13: Procedures -->
    <div class="slide" id="slide13">
        <div class="container">
            <div class="header">
                <h1>Procedures</h1>
                <p>Interventional Management</p>
            </div>
            <div class="content">
                <div class="slide-content">
                    <div class="content-section">
                        <h2 class="section-title">Diagnostic Procedures</h2>
                        <div class="card">
                            <h4 class="font-bold mb-2" style="color: var(--primary);"><i class="fas fa-syringe"></i> CSF
                                Analysis</h4>
                            <ul class="text-sm space-y-2" style="list-style: none; padding: 0;">
                                <li>• <strong>Lumbar puncture:</strong> Opening pressure, cell count, protein, glucose
                                </li>
                                <li>• <strong>GBS:</strong> Albuminocytologic dissociation (high protein, normal WBC)
                                </li>
                                <li>• <strong>Meningitis/encephalitis:</strong> Pleocytosis, low glucose</li>
                                <li>• <strong>MS:</strong> Oligoclonal bands, IgG index elevation</li>
                                <li>• <strong>Contraindications:</strong> Coagulopathy, increased ICP, infection at site
                                </li>
                            </ul>
                        </div>
                        <div class="card" style="margin-top: 1rem;">
                            <h4 class="font-bold mb-2" style="color: var(--secondary);"><i class="fas fa-bolt"></i>
                                Neurophysiology</h4>
                            <ul class="text-sm space-y-2" style="list-style: none; padding: 0;">
                                <li>• <strong>EMG:</strong> Needle electrode examination of muscle</li>
                                <li>• <strong>NCS:</strong> Nerve conduction velocity and amplitude</li>
                                <li>• <strong>Repetitive stimulation:</strong> For NMJ disorders</li>
                                <li>• <strong>Single fiber EMG:</strong> Most sensitive for MG</li>
                                <li>• <strong>F-wave studies:</strong> Assess proximal nerve segments</li>
                            </ul>
                        </div>
                    </div>
                    <div class="content-section">
                        <h2 class="section-title">Therapeutic & Monitoring</h2>
                        <div class="grid-2">
                            <div class="icon-card">
                                <i class="fas fa-tint"></i>
                                <h3 class="font-bold mb-2">Plasmapheresis</h3>
                                <p class="text-sm">Removes autoantibodies, used for GBS, MG, CIDP</p>
                            </div>
                            <div class="icon-card">
                                <i class="fas fa-lungs"></i>
                                <h3 class="font-bold mb-2">Ventilatory Support</h3>
                                <p class="text-sm">NIV, intubation when FVC &lt;15-20 mL/kg</p>
                            </div>
                            <div class="icon-card">
                                <i class="fas fa-heartbeat"></i>
                                <h3 class="font-bold mb-2">Cardiac Monitoring</h3>
                                <p class="text-sm">Telemetry for autonomic dysfunction</p>
                            </div>
                            <div class="icon-card">
                                <i class="fas fa-utensils"></i>
                                <h3 class="font-bold mb-2">Nutritional Support</h3>
                                <p class="text-sm">PEG tube for prolonged dysphagia</p>
                            </div>
                        </div>
                        <div class="highlight-box">
                            <h4 class="font-bold"><i class="fas fa-info-circle"></i> Procedure Timing</h4>
                            <p class="text-sm">Diagnostic procedures should be performed early in the disease course for
                                optimal sensitivity. Therapeutic procedures like plasmapheresis should be initiated
                                within 2 weeks of symptom onset for best outcomes.</p>
                        </div>
                        <div class="nav-buttons" style="margin-top: 2rem;">
                            <button class="btn btn-secondary" data-on-click="prevSlide()"><i class="fas fa-arrow-left"></i>
                                Previous</button>
                            <button class="btn btn-primary" data-on-click="nextSlide()">Continue <i
                                    class="fas fa-arrow-right"></i></button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Slide 14: Special Populations -->
    <div class="slide" id="slide14">
        <div class="container">
            <div class="header">
                <h1>Special Populations</h1>
                <p>Considerations for Unique Patients</p>
            </div>
            <div class="content">
                <div class="slide-content">
                    <div class="content-section">
                        <h2 class="section-title">Age-Specific Considerations</h2>
                        <div class="card">
                            <h4 class="font-bold mb-2" style="color: var(--primary);"><i class="fas fa-baby"></i>
                                Pediatric Patients</h4>
                            <ul class="text-sm space-y-2" style="list-style: none; padding: 0;">
                                <li>• <strong>Common causes:</strong> Guillain-Barré syndrome, botulism, muscular
                                    dystrophy</li>
                                <li>• <strong>Presentation:</strong> May be subtle, monitor for bulbar involvement</li>
                                <li>• <strong>IVIG dosing:</strong> 1g/kg/day × 2 days (different from adults)</li>
                                <li>• <strong>Genetic testing:</strong> Consider early for congenital myopathies</li>
                                <li>• <strong>Developmental impact:</strong> Assess motor milestones, rehabilitation
                                    needs</li>
                            </ul>
                        </div>
                        <div class="card" style="margin-top: 1rem;">
                            <h4 class="font-bold mb-2" style="color: var(--secondary);"><i class="fas fa-user-plus"></i>
                                Geriatric Patients</h4>
                            <ul class="text-sm space-y-2" style="list-style: none; padding: 0;">
                                <li>• <strong>Common causes:</strong> Electrolyte disorders, medication toxicity, stroke
                                </li>
                                <li>• <strong>Comorbidities:</strong> Higher risk of aspiration, DVT, pressure ulcers
                                </li>
                                <li>• <strong>Polypharmacy:</strong> Review all medications for neuromuscular effects
                                </li>
                                <li>• <strong>Frailty assessment:</strong> Consider comprehensive geriatric evaluation
                                </li>
                                <li>• <strong>Rehabilitation:</strong> Longer recovery time, focus on function</li>
                            </ul>
                        </div>
                    </div>
                    <div class="content-section">
                        <h2 class="section-title">Special Considerations</h2>
                        <div class="grid-2">
                            <div class="icon-card">
                                <i class="fas fa-venus"></i>
                                <h3 class="font-bold mb-2">Pregnancy</h3>
                                <p class="text-sm">MG symptoms may worsen or improve during pregnancy; careful medication
                                    selection and respiratory monitoring are important</p>
                            </div>
                            <div class="icon-card">
                                <i class="fas fa-pills"></i>
                                <h3 class="font-bold mb-2">Immunocompromised</h3>
                                <p class="text-sm">Higher infection risk, atypical presentations</p>
                            </div>
                            <div class="icon-card">
                                <i class="fas fa-heartbeat"></i>
                                <h3 class="font-bold mb-2">Cardiac Disease</h3>
                                <p class="text-sm">Autonomic involvement affects cardiac function</p>
                            </div>
                            <div class="icon-card">
                                <i class="fas fa-lungs"></i>
                                <h3 class="font-bold mb-2">Respiratory Disease</h3>
                                <p class="text-sm">Pre-existing lung disease worsens prognosis</p>
                            </div>
                        </div>
                        <div class="highlight-box">
                            <h4 class="font-bold"><i class="fas fa-info-circle"></i> Individualized Care</h4>
                            <p class="text-sm">Special populations require tailored diagnostic and therapeutic
                                approaches.
                                Consider comorbidities, medication interactions, and rehabilitation needs when managing
                                neuromuscular weakness.</p>
                        </div>
                        <div class="nav-buttons" style="margin-top: 2rem;">
                            <button class="btn btn-secondary" data-on-click="prevSlide()"><i class="fas fa-arrow-left"></i>
                                Previous</button>
                            <button class="btn btn-primary" data-on-click="nextSlide()">Continue <i
                                    class="fas fa-arrow-right"></i></button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Slide 15: Complications -->
    <div class="slide" id="slide15">
        <div class="container">
            <div class="header">
                <h1>Complications</h1>
                <p>What Can Go Wrong</p>
            </div>
            <div class="content">
                <div class="slide-content">
                    <div class="content-section">
                        <h2 class="section-title">Acute Complications</h2>
                        <div class="card" style="border-left: 4px solid var(--danger);">
                            <h4 class="font-bold mb-2" style="color: var(--danger);"><i
                                    class="fas fa-exclamation-triangle"></i> Life-Threatening</h4>
                            <ul class="text-sm space-y-2" style="list-style: none; padding: 0;">
                                <li>• <strong>Respiratory failure:</strong> Most common cause of death in neuromuscular
                                    disorders</li>
                                <li>• <strong>Aspiration pneumonia:</strong> Bulbar weakness leads to swallowing
                                    dysfunction</li>
                                <li>• <strong>Autonomic crisis:</strong> Severe hypotension, arrhythmias, ileus</li>
                                <li>• <strong>Deep vein thrombosis:</strong> Immobility increases clotting risk</li>
                                <li>• <strong>Acute kidney injury:</strong> Rhabdomyolysis, hypovolemia, medications
                                </li>
                            </ul>
                        </div>
                        <div class="card" style="margin-top: 1rem;">
                            <h4 class="font-bold mb-2" style="color: var(--warning);"><i class="fas fa-procedures"></i>
                                Hospital-Acquired</h4>
                            <ul class="text-sm space-y-2" style="list-style: none; padding: 0;">
                                <li>• <strong>Pressure ulcers:</strong> Immobility leads to skin breakdown</li>
                                <li>• <strong>Hospital-acquired pneumonia:</strong> Ventilator-associated or aspiration
                                </li>
                                <li>• <strong>Catheter-associated UTI:</strong> Indwelling catheters in weak patients
                                </li>
                                <li>• <strong>Critical illness neuropathy:</strong> Prolonged ICU stay complication</li>
                                <li>• <strong>Medication errors:</strong> Altered drug metabolism and interactions</li>
                            </ul>
                        </div>
                    </div>
                    <div class="content-section">
                        <h2 class="section-title">Long-Term Consequences</h2>
                        <div class="grid-2">
                            <div class="icon-card">
                                <i class="fas fa-wheelchair"></i>
                                <h3 class="font-bold mb-2">Physical Disability</h3>
                                <p class="text-sm">Permanent weakness, contractures, mobility limitations</p>
                            </div>
                            <div class="icon-card">
                                <i class="fas fa-brain"></i>
                                <h3 class="font-bold mb-2">Cognitive Impact</h3>
                                <p class="text-sm">Depression, anxiety, coping with chronic illness</p>
                            </div>
                            <div class="icon-card">
                                <i class="fas fa-users"></i>
                                <h3 class="font-bold mb-2">Social Consequences</h3>
                                <p class="text-sm">Loss of independence, caregiver burden, employment issues</p>
                            </div>
                            <div class="icon-card">
                                <i class="fas fa-dollar-sign"></i>
                                <h3 class="font-bold mb-2">Economic Impact</h3>
                                <p class="text-sm">Healthcare costs, lost productivity, long-term care needs</p>
                            </div>
                        </div>
                        <div class="highlight-box">
                            <h4 class="font-bold"><i class="fas fa-shield-alt"></i> Prevention Strategies</h4>
                            <p class="text-sm">Early recognition and treatment prevent many complications. Comprehensive
                                supportive care, including DVT prophylaxis, pressure ulcer prevention, and early
                                rehabilitation, improves outcomes.</p>
                        </div>
                        <div class="nav-buttons" style="margin-top: 2rem;">
                            <button class="btn btn-secondary" data-on-click="prevSlide()"><i class="fas fa-arrow-left"></i>
                                Previous</button>
                            <button class="btn btn-primary" data-on-click="nextSlide()">Continue <i
                                    class="fas fa-arrow-right"></i></button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Slide 16: Disposition -->
    <div class="slide" id="slide16">
        <div class="container">
            <div class="header">
                <h1>Disposition</h1>
                <p>Discharge Planning and Follow-up</p>
            </div>
            <div class="content">
                <h2 class="section-title">Discharge Considerations</h2>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div class="bg-green-50 p-6 rounded-lg">
                        <h3 class="font-bold text-xl mb-3 text-green-800"><i class="fas fa-home mr-2"></i>Home Discharge
                        </h3>
                        <ul class="space-y-2">
                            <li>Stable patients with supportive care</li>
                            <li>Clear follow-up instructions</li>
                            <li>Physical therapy arrangements</li>
                            <li>Home safety modifications</li>
                        </ul>
                    </div>
                    <div class="bg-yellow-50 p-6 rounded-lg">
                        <h3 class="font-bold text-xl mb-3 text-yellow-800"><i class="fas fa-hospital mr-2"></i>Hospital
                            Admission</h3>
                        <ul class="space-y-2">
                            <li>Progressive or severe weakness</li>
                            <li>Respiratory compromise</li>
                            <li>Diagnostic uncertainty</li>
                            <li>Need for specialized care</li>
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

    <!-- Slide 17: Patient Education -->
    <div class="slide" id="slide17">
        <div class="container">
            <div class="header">
                <h1>Patient Education</h1>
                <p>Empowering Patients</p>
            </div>
            <div class="content">
                <h2 class="section-title">Key Teaching Points</h2>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div class="space-y-4">
                        <div class="bg-blue-50 p-4 rounded-lg">
                            <h3 class="font-bold text-blue-800"><i class="fas fa-exclamation-circle mr-2"></i>Symptom
                                Recognition</h3>
                            <p class="text-sm">Educate patients on "Red Flags": Difficulty breathing, swallowing issues,
                                inability to lift head, or rapid progression of weakness. Call EMS immediately.</p>
                        </div>
                        <div class="bg-green-50 p-4 rounded-lg">
                            <h3 class="font-bold text-green-800"><i class="fas fa-pills mr-2"></i>Medication Safety</h3>
                            <p class="text-sm">Adherence is key. Avoid triggers (e.g., aminoglycosides in MG). Recognize
                                side effects like cholinergic crisis (excessive secretions).</p>
                        </div>
                    </div>
                    <div class="space-y-4">
                        <div class="bg-yellow-50 p-4 rounded-lg">
                            <h3 class="font-bold text-yellow-800"><i class="fas fa-home mr-2"></i>Home Safety</h3>
                            <p class="text-sm">Remove trip hazards. Install grab bars. Use assistive devices. Importance
                                of energy conservation techniques for fatigue.</p>
                        </div>
                        <div class="bg-purple-50 p-4 rounded-lg">
                            <h3 class="font-bold text-purple-800"><i class="fas fa-calendar-alt mr-2"></i>Follow-up</h3>
                            <p class="text-sm">Regular neurology visits. PT/OT plans. Pulmonary function testing if
                                respiratory involvement was present. Mental health support.</p>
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

    <!-- Slide 18: Case Studies -->
    <div class="slide" id="slide18">
        <div class="container">
            <div class="header">
                <h1>Clinical Case Studies</h1>
                <p>Application in Practice</p>
            </div>
            <div class="content">
                <h2 class="section-title">Case Study 1: Guillain-Barré Syndrome</h2>
                <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                    <div class="bg-gray-50 p-4 rounded-lg">
                        <h3 class="font-bold text-lg mb-2">Case 1: GBS</h3>
                        <p class="text-sm mb-1"><strong>Patient:</strong> 45M, leg weakness x3d.</p>
                        <p class="text-sm mb-1"><strong>Signs:</strong> Areflexia, ascending paralysis.</p>
                        <p class="text-sm mb-1"><strong>Dx:</strong> LP showing dissociation.</p>
                        <p class="text-sm font-semibold text-blue-600"><strong>Rx:</strong> IVIG initiated.</p>
                    </div>

                    <div class="bg-blue-50 p-4 rounded-lg">
                        <h3 class="font-bold text-lg mb-2">Case 2: MG Crisis</h3>
                        <p class="text-sm mb-1"><strong>Patient:</strong> 32F, known MG, dyspnea.</p>
                        <p class="text-sm mb-1"><strong>Signs:</strong> NIF -15, drooling.</p>
                        <p class="text-sm mb-1"><strong>Dx:</strong> Clinical deterioration.</p>
                        <p class="text-sm font-semibold text-green-600"><strong>Rx:</strong> Intubation & PLEX.</p>
                    </div>

                    <div class="bg-red-50 p-4 rounded-lg">
                        <h3 class="font-bold text-lg mb-2">Case 3: Hypokalemia</h3>
                        <p class="text-sm mb-1"><strong>Patient:</strong> 55M on HCTZ.</p>
                        <p class="text-sm mb-1"><strong>Signs:</strong> Flaccid quadriparesis.</p>
                        <p class="text-sm mb-1"><strong>Lab:</strong> K+ 1.8 mmol/L.</p>
                        <p class="text-sm font-semibold text-red-600"><strong>Rx:</strong> Aggressive K+ repletion.</p>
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

    <!-- Slide 19: Evidence-Based Guidelines -->
    <div class="slide" id="slide19">
        <div class="container">
            <div class="header">
                <h1>Evidence-Based Guidelines</h1>
                <p>Current Recommendations</p>
            </div>
            <div class="content">
                <h2 class="section-title">Clinical Practice Guidelines</h2>
                <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                    <div class="bg-blue-50 p-4 rounded-lg">
                        <h3 class="font-bold text-blue-800 text-lg mb-2">Neurological Emergencies</h3>
                        <p class="text-sm"><strong>AAN Guidelines:</strong> Prioritize respiratory assessment (FVC/NIF)
                            over neuro-imaging in pure motor weakness. Early involvement of neurology/ICU.</p>
                    </div>
                    <div class="bg-green-50 p-4 rounded-lg">
                        <h3 class="font-bold text-green-800 text-lg mb-2">Myasthenia Gravis</h3>
                        <p class="text-sm"><strong>International Consensus:</strong> Avoid exacerbating meds (magnesium,
                            aminoglycosides). Pyridostigmine is first line for symptoms; PLEX for crisis.</p>
                    </div>
                    <div class="bg-yellow-50 p-4 rounded-lg">
                        <h3 class="font-bold text-yellow-800 text-lg mb-2">Guillain-Barré</h3>
                        <p class="text-sm"><strong>EAN/PNS Guidelines:</strong> Start immunotherapy within 2 weeks of
                            onset. Watch for autonomic dysfunction. No role for steroids alone.</p>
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

    <!-- Slide 20: Summary -->
    <div class="slide" id="slide20">
        <div class="container">
            <div class="header">
                <h1>Course Summary</h1>
                <p>Key Takeaways</p>
            </div>
            <div class="content">
                <h2 class="section-title">Weakness Management Essentials</h2>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div class="bg-green-50 p-6 rounded-lg">
                        <h3 class="font-bold text-xl mb-3 text-green-800"><i class="fas fa-check-circle mr-2"></i>Core
                            Principles</h3>
                        <ul class="space-y-3">
                            <li class="flex items-start"><i
                                    class="fas fa-shield-alt text-green-600 mr-3 mt-1"></i><span>ABC assessment is
                                    critical</span></li>
                            <li class="flex items-start"><i
                                    class="fas fa-brain text-green-600 mr-3 mt-1"></i><span>Differential diagnosis
                                    guides workup</span></li>
                            <li class="flex items-start"><i
                                    class="fas fa-clock text-green-600 mr-3 mt-1"></i><span>Time-sensitive interventions
                                    save lives</span></li>
                            <li class="flex items-start"><i
                                    class="fas fa-users text-green-600 mr-3 mt-1"></i><span>Multidisciplinary approach
                                    essential</span></li>
                        </ul>
                    </div>
                    <div class="bg-blue-50 p-6 rounded-lg">
                        <h3 class="font-bold text-xl mb-3 text-blue-800"><i class="fas fa-lightbulb mr-2"></i>Clinical
                            Pearls</h3>
                        <ul class="space-y-3">
                            <li class="flex items-start"><i
                                    class="fas fa-exclamation-triangle text-blue-600 mr-3 mt-1"></i><span>Never dismiss
                                    acute weakness</span></li>
                            <li class="flex items-start"><i
                                    class="fas fa-search text-blue-600 mr-3 mt-1"></i><span>Pattern recognition aids
                                    diagnosis</span></li>
                            <li class="flex items-start"><i
                                    class="fas fa-hand-holding-heart text-blue-600 mr-3 mt-1"></i><span>Supportive care
                                    prevents complications</span></li>
                            <li class="flex items-start"><i
                                    class="fas fa-graduation-cap text-blue-600 mr-3 mt-1"></i><span>Early rehabilitation
                                    improves outcomes</span></li>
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

    <!-- Slide 21: Quiz Introduction -->
    <div class="slide" id="slide21">
        <div class="container">
            <div class="header">
                <h1>Knowledge Assessment</h1>
                <p>Test Your Understanding</p>
            </div>
            <div class="content">
                <h2 class="section-title">Quiz Instructions</h2>
                <div class="bg-blue-50 p-6 rounded-lg text-center">
                    <i class="fas fa-question-circle text-4xl text-blue-600 mb-4"></i>
                    <p class="text-lg mb-4">You have completed the comprehensive Weakness Evaluation and Management
                        course. Now test your knowledge with our interactive quiz.</p>
                    <p class="text-sm text-gray-600">The quiz consists of 5 multiple-choice questions covering key
                        concepts from this course.</p>
                </div>

                <div class="text-center mt-6">
                    <button class="btn" data-on-click="showSlide(22)">Start Quiz <i class="fas fa-play"></i></button>
                </div>

                <div class="nav-buttons">
                    <button class="btn btn-secondary" data-on-click="prevSlide()"><i class="fas fa-arrow-left"></i>
                        Previous</button>
                    <button class="btn" data-on-click="showSlide(22)">Start Quiz <i class="fas fa-play"></i></button>
                </div>
            </div>
        </div>
    </div>

    <!-- MCQ Slides (22-25) -->
    <!-- Slide 22: Quiz Question 1 -->
    <div class="slide" id="slide22">
        <div class="container">
            <div class="header">
                <h1>Question 1 of 5</h1>
                <p>Initial Assessment</p>
            </div>
            <div class="content">
                <h2 class="section-title">What is the most critical first step when evaluating a patient presenting with
                    weakness?</h2>
                <div class="quiz-option" data-on-click="selectQuizAnswer(this, 0, 1)">
                    <span class="font-bold mr-3">A.</span> Order comprehensive laboratory tests
                </div>
                <div class="quiz-option" data-on-click="selectQuizAnswer(this, 1, 1)">
                    <span class="font-bold mr-3">B.</span> Perform detailed neurological examination
                </div>
                <div class="quiz-option" data-on-click="selectQuizAnswer(this, 2, 1)">
                    <span class="font-bold mr-3">C.</span> Assess airway, breathing, and circulation
                </div>
                <div class="quiz-option" data-on-click="selectQuizAnswer(this, 3, 1)">
                    <span class="font-bold mr-3">D.</span> Take detailed medication history
                </div>

                <div id="quizExplanation1" class="quiz-explanation" style="display: none;">
                    <p>Ensuring ABCs (airway, breathing, circulation) are stable takes precedence before detailed
                        evaluation.</p>
                </div>

                <div class="nav-buttons">
                    <button class="btn btn-secondary" data-on-click="prevSlide()"><i class="fas fa-arrow-left"></i>
                        Previous</button>
                    <button class="btn" id="nextBtn1" data-on-click="nextSlide()" style="display: none;">Next Question <i
                            class="fas fa-arrow-right"></i></button>
                </div>
            </div>
        </div>
    </div>

    <!-- Slide 23: Quiz Question 2 -->
    <div class="slide" id="slide23">
        <div class="container">
            <div class="header">
                <h1>Question 2 of 5</h1>
                <p>Clinical Presentation</p>
            </div>
            <div class="content">
                <h2 class="section-title">Which of the following is most likely to cause acute bilateral weakness?</h2>
                <div class="quiz-option" data-on-click="selectQuizAnswer(this, 0, 2)">
                    <span class="font-bold mr-3">A.</span> Peripheral neuropathy
                </div>
                <div class="quiz-option" data-on-click="selectQuizAnswer(this, 1, 2)">
                    <span class="font-bold mr-3">B.</span> Guillain-Barré syndrome
                </div>
                <div class="quiz-option" data-on-click="selectQuizAnswer(this, 2, 2)">
                    <span class="font-bold mr-3">C.</span> Myasthenia gravis
                </div>
                <div class="quiz-option" data-on-click="selectQuizAnswer(this, 3, 2)">
                    <span class="font-bold mr-3">D.</span> Amyotrophic lateral sclerosis
                </div>

                <div id="quizExplanation2" class="quiz-explanation" style="display: none;">
                    <p>Guillain-Barré syndrome typically presents with acute bilateral ascending weakness.</p>
                </div>

                <div class="nav-buttons">
                    <button class="btn btn-secondary" data-on-click="prevSlide()"><i class="fas fa-arrow-left"></i>
                        Previous</button>
                    <button class="btn" id="nextBtn2" data-on-click="nextSlide()" style="display: none;">Next Question <i
                            class="fas fa-arrow-right"></i></button>
                </div>
            </div>
        </div>
    </div>

    <!-- Slide 24: Quiz Question 3 -->
    <div class="slide" id="slide24">
        <div class="container">
            <div class="header">
                <h1>Question 3 of 5</h1>
                <p>Management</p>
            </div>
            <div class="content">
                <h2 class="section-title">What is the most appropriate initial management for suspected myasthenia
                    gravis?</h2>
                <div class="quiz-option" data-on-click="selectQuizAnswer(this, 0, 3)">
                    <span class="font-bold mr-3">A.</span> Immediate intubation
                </div>
                <div class="quiz-option" data-on-click="selectQuizAnswer(this, 1, 3)">
                    <span class="font-bold mr-3">B.</span> IV immunoglobulin
                </div>
                <div class="quiz-option" data-on-click="selectQuizAnswer(this, 2, 3)">
                    <span class="font-bold mr-3">C.</span> Pyridostigmine challenge test
                </div>
                <div class="quiz-option" data-on-click="selectQuizAnswer(this, 3, 3)">
                    <span class="font-bold mr-3">D.</span> Supportive care and further evaluation
                </div>

                <div id="quizExplanation3" class="quiz-explanation" style="display: none;">
                    <p>Supportive care and further evaluation are appropriate initial steps while awaiting definitive
                        diagnosis.</p>
                </div>

                <div class="nav-buttons">
                    <button class="btn btn-secondary" data-on-click="prevSlide()"><i class="fas fa-arrow-left"></i>
                        Previous</button>
                    <button class="btn" id="nextBtn3" data-on-click="nextSlide()" style="display: none;">Next Question <i
                            class="fas fa-arrow-right"></i></button>
                </div>
            </div>
        </div>
    </div>

    <!-- Slide 25: Quiz Question 4 -->
    <div class="slide" id="slide25">
        <div class="container">
            <div class="header">
                <h1>Question 4 of 5</h1>
                <p>Etiology</p>
            </div>
            <div class="content">
                <h2 class="section-title">Which electrolyte abnormality most commonly causes muscle weakness?</h2>
                <div class="quiz-option" data-on-click="selectQuizAnswer(this, 0, 4)">
                    <span class="font-bold mr-3">A.</span> Hypernatremia
                </div>
                <div class="quiz-option" data-on-click="selectQuizAnswer(this, 1, 4)">
                    <span class="font-bold mr-3">B.</span> Hypokalemia
                </div>
                <div class="quiz-option" data-on-click="selectQuizAnswer(this, 2, 4)">
                    <span class="font-bold mr-3">C.</span> Hypercalcemia
                </div>
                <div class="quiz-option" data-on-click="selectQuizAnswer(this, 3, 4)">
                    <span class="font-bold mr-3">D.</span> Hypermagnesemia
                </div>

                <div id="quizExplanation4" class="quiz-explanation" style="display: none;">
                    <p>Hypokalemia is a common cause of muscle weakness and requires prompt correction.</p>
                </div>

                <div class="nav-buttons">
                    <button class="btn btn-secondary" data-on-click="prevSlide()"><i class="fas fa-arrow-left"></i>
                        Previous</button>
                    <button class="btn" id="nextBtn4" data-on-click="nextSlide()" style="display: none;">Next Question <i
                            class="fas fa-arrow-right"></i></button>
                </div>
            </div>
        </div>
    </div>

    <!-- Slide 26: Quiz Question 5 -->
    <div class="slide" id="slide26">
        <div class="container">
            <div class="header">
                <h1>Question 5 of 5</h1>
                <p>Emergency Care</p>
            </div>
            <div class="content">
                <h2 class="section-title">What is the most important consideration when managing weakness in the
                    emergency department?</h2>
                <div class="quiz-option" data-on-click="selectQuizAnswer(this, 0, 5)">
                    <span class="font-bold mr-3">A.</span> Cost-effective testing
                </div>
                <div class="quiz-option" data-on-click="selectQuizAnswer(this, 1, 5)">
                    <span class="font-bold mr-3">B.</span> Rapid identification of life-threatening causes
                </div>
                <div class="quiz-option" data-on-click="selectQuizAnswer(this, 2, 5)">
                    <span class="font-bold mr-3">C.</span> Patient comfort
                </div>
                <div class="quiz-option" data-on-click="selectQuizAnswer(this, 3, 5)">
                    <span class="font-bold mr-3">D.</span> Thorough documentation
                </div>

                <div id="quizExplanation5" class="quiz-explanation" style="display: none;">
                    <p>Identifying and treating life-threatening causes of weakness takes priority in emergency care.
                    </p>
                </div>

                <div class="nav-buttons">
                    <button class="btn btn-secondary" data-on-click="prevSlide()"><i class="fas fa-arrow-left"></i>
                        Previous</button>
                    <button class="btn" id="nextBtn5" data-on-click="showSlide(27)" style="display: none;">Complete Course <i
                            class="fas fa-trophy"></i></button>
                </div>
            </div>
        </div>
    </div>

    <!-- Slide 27: References -->
    <!-- Slide 27: Completion -->
    <div class="slide" id="slide27">
        <div class="container">
            <div class="header">
                <h1>Course Completed!</h1>
                <p>Weakness & Neuromuscular Assessment - References & Final Assessment</p>
            </div>
            <div class="content">
                <h2 class="section-title">Key Guidelines and Studies</h2>
                <div class="grid grid-cols-3 gap-6 mb-8">
                    <div class="bg-blue-50 p-4 rounded-lg">
                        <h4 class="font-bold text-blue-800">Neurological Guidelines</h4>
                        <ul class="space-y-1 text-sm">
                            <li>• AAN Practice Parameters</li>
                            <li>• Stroke vs Mimics Protocols</li>
                            <li>• Spinal Cord Compression Management</li>
                        </ul>
                    </div>
                    <div class="bg-green-50 p-4 rounded-lg">
                        <h4 class="font-bold text-green-800">Key Conditions</h4>
                        <ul class="space-y-1 text-sm">
                            <li>• Myasthenia Gravis</li>
                            <li>• Guillain-Barré Syndrome</li>
                            <li>• Hypokalemic Periodic Paralysis</li>
                        </ul>
                    </div>
                    <div class="bg-red-50 p-4 rounded-lg">
                        <h4 class="font-bold text-red-800">Critical Red Flags</h4>
                        <ul class="space-y-1 text-sm">
                            <li>• Respiratory Failure Signs</li>
                            <li>• Cauda Equina Symptoms</li>
                            <li>• Sudden Bilateral Onset</li>
                        </ul>
                    </div>
                </div>

                <div class="icon-container mb-8">
                    <div class="icon-card">
                        <i class="fas fa-brain text-purple-500"></i>
                        <h3 class="font-bold text-xl mb-2">Neurology</h3>
                        <p>Mastered localization and differential diagnosis</p>
                    </div>
                    <div class="icon-card">
                        <i class="fas fa-walking text-green-500"></i>
                        <h3 class="font-bold text-xl mb-2">Motor Exams</h3>
                        <p>Enhanced muscle strength assessment skills</p>
                    </div>
                    <div class="icon-card">
                        <i class="fas fa-bolt text-red-500"></i>
                        <h3 class="font-bold text-xl mb-2">Rapid Response</h3>
                        <p>Identify and treat life-threatening weakness</p>
                    </div>
                </div>

                <div class="text-center">
                    <div class="bg-green-50 p-8 rounded-lg mb-6">
                        <i class="fas fa-trophy text-6xl text-green-600 mb-4"></i>
                        <h2 class="text-2xl font-bold text-green-800 mb-2">Congratulations!</h2>
                        <p class="text-lg text-green-700">You have successfully completed the Weakness & Neuromuscular
                            Assessment course.</p>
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
                                <td style="padding:0.75rem; border-bottom:1px solid #e5e7eb; width:34%;"><strong>Acute unilateral or ascending weakness</strong></td>
                                <td style="padding:0.75rem; border-bottom:1px solid #e5e7eb;">Rule out stroke, cord lesion, or neuromuscular emergency first</td>
                            </tr>
                            <tr>
                                <td style="padding:0.75rem; border-bottom:1px solid #e5e7eb; width:34%;"><strong>Electrolyte, endocrine, or toxic clue</strong></td>
                                <td style="padding:0.75rem; border-bottom:1px solid #e5e7eb;">Correct the reversible systemic cause early</td>
                            </tr>
                            <tr>
                                <td style="padding:0.75rem; border-bottom:1px solid #e5e7eb; width:34%;"><strong>Chronic stable weakness without red flags</strong></td>
                                <td style="padding:0.75rem; border-bottom:1px solid #e5e7eb;">Document functional status and outpatient follow-up plan</td>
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

    <script nonce="<?php echo $cspNonce; ?>">let currentSlide = 1;
        const totalSlides = 27;

        function selectQuizAnswer(element, selectedIndex, questionNumber) {
            const options = element.parentNode.querySelectorAll('.quiz-option');
            const correctAnswers = [2, 1, 3, 1, 1]; // Correct answers (0-indexed)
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

        function prevSlide() {
            if (currentSlide > 1) showSlide(currentSlide - 1);
        }

        function closeAuthorBox() {
            document.getElementById('author-box').style.display = 'none';
        }

        function showCopyrightInfo() {
            alert('© 2026 Emergency Medicine Education Platform\n\nAll content is for educational purposes only and is not intended as medical advice.\n\nCreated by AAliMD 🇸🇦\n\nReferences and guidelines cited are current as of 2026.');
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
</body>

</html>
