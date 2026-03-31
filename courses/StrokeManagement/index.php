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
$courseTitle = 'Acute Stroke Management';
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
    <!-- Font Awesome 6.5.1 -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="../../css/tailwind.min.css">
    <script nonce="<?php echo $cspNonce; ?>" src="../../assets/script.js?v=2.4"></script>
    <style>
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
            --course-id:
                <?php echo (int) ($course_id ?? 0); ?>
            ;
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
            --course-id:
                <?php echo (int) ($course_id ?? 0); ?>
            ;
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
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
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
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
            transition: all 0.3s ease;
            color: var(--gray-700);
        }

        .theme-toggle-btn:hover {
            transform: rotate(15deg) scale(1.1);
        }


        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        html {
            scroll-behavior: smooth;
        }

        body {
            font-family: 'Inter', sans-serif;
            background: var(--slide-bg);
            color: var(--text-main);
            -webkit-font-smoothing: antialiased;
        }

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
            background: linear-gradient(90deg, var(--primary), var(--secondary));
            width: 0%;
            transition: width 0.4s ease;
            border-radius: 0 2px 2px 0;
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
            display: flex;
            gap: 0.5rem;
            justify-content: center;
            align-items: center;
        }

        .header p {
            font-size: clamp(1rem, 3vw, 1.2rem);
            opacity: 0.92;
        }

        .content {
            padding: clamp(1.5rem, 5vw, 3rem);
            font-size: 1.15rem;
            /* Increased readability */
        }

        .content p {
            margin-bottom: 1rem;
            line-height: 1.6;
        }

        .content li {
            margin-bottom: 0.5rem;
            line-height: 1.6;
        }

        /* Override Tailwind utilities for better readability */
        .slide .text-sm {
            font-size: 1rem;
        }

        .slide .text-xs {
            font-size: 0.875rem;
        }

        .section-title {
            color: var(--primary);
            font-size: clamp(1.4rem, 4vw, 1.9rem);
            margin-bottom: 1.25rem;
            border-left: 5px solid var(--primary);
            padding-left: 1rem;
            font-weight: 700;
        }

        .icon-container {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(210px, 1fr));
            gap: 1.5rem;
            margin: 2rem 0;
        }

        .icon-card {
            background: var(--card-bg);
            border-radius: 14px;
            padding: 1.5rem;
            text-align: center;
            border: 1px solid var(--card-border);
            transition: transform 0.25s ease, box-shadow 0.25s ease, border-color 0.25s ease;
            cursor: pointer;
        }

        .icon-card:hover {
            transform: translateY(-4px);
            box-shadow: 0 12px 28px rgba(37, 99, 235, 0.18);
            border-color: rgba(37, 99, 235, 0.2);
        }

        .icon-card i {
            font-size: 2.8rem;
            margin-bottom: 1rem;
        }

        .btn {
            padding: 0.8rem 1.6rem;
            border-radius: 10px;
            font-weight: 600;
            cursor: pointer;
            border: none;
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
            transition: all 0.3s ease;
        }

        .btn-primary {
            background: var(--primary);
            color: white;
        }

        .btn-primary:hover {
            background: var(--secondary);
            box-shadow: 0 8px 18px rgba(37, 99, 235, 0.25);
            transform: translateY(-2px);
        }

        .btn-secondary {
            background: #64748b;
            color: white;
        }

        .btn-secondary:hover {
            background: #475569;
            box-shadow: 0 8px 18px rgba(71, 85, 105, 0.25);
            transform: translateY(-2px);
        }

        .nav-buttons {
            display: flex;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 1rem;
            margin-top: 1.5rem;
        }

        .card,
        .highlight-box,
        .quiz-option {
            transition: transform 0.25s ease, box-shadow 0.25s ease, border-color 0.25s ease;
        }

        .card {
            background: var(--card-bg);
            border-radius: 14px;
            padding: 1.25rem;
            border: 1px solid var(--card-border);
            box-shadow: 0 6px 18px rgba(0, 0, 0, 0.05);
        }

        .card:hover {
            box-shadow: 0 12px 28px rgba(0, 0, 0, 0.08);
        }

        .highlight-box {
            background: #eef2ff;
            border-left: 4px solid var(--primary);
            padding: 1rem;
            border-radius: 10px;
            margin: 1rem 0;
        }

        .highlight-box.danger {
            background: #fef2f2;
            border-left-color: var(--danger);
        }

        .highlight-box.success {
            background: #ecfdf3;
            border-left-color: var(--success);
        }

        .highlight-box.warning {
            background: #fff7ed;
            border-left-color: var(--warning);
        }

        .grid-2 {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
            gap: 1.25rem;
        }

        .grid-3 {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(210px, 1fr));
            gap: 1.25rem;
        }

        .quiz-options {
            margin-top: 1rem;
        }

        .quiz-option {
            background: white;
            border: 2px solid #e5e7eb;
            border-radius: 12px;
            padding: 1rem 1.25rem;
            margin-bottom: 0.75rem;
            cursor: pointer;
            display: flex;
            align-items: center;
            gap: 0.75rem;
        }

        .quiz-option:hover:not(.disabled) {
            border-color: var(--primary);
            transform: translateX(3px);
            box-shadow: 0 10px 20px rgba(37, 99, 235, 0.08);
        }

        .quiz-option.correct {
            border-color: var(--success);
            background: #f0fdf4;
        }

        .quiz-option.incorrect {
            border-color: var(--danger);
            background: #fef2f2;
        }

        .quiz-option.disabled {
            cursor: default;
            opacity: 0.65;
        }

        .quiz-option .option-letter {
            width: 38px;
            height: 38px;
            border-radius: 10px;
            background: #e0e7ff;
            color: #1e3a8a;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: 700;
        }

        .quiz-explanation {
            margin-top: 1rem;
            padding: 1rem;
            background: #f1f5f9;
            border-radius: 10px;
            border-left: 4px solid var(--primary);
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
            box-shadow: 0 4px 12px rgba(37, 99, 235, 0.4);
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
        }

        .complete-btn:hover {
            background: linear-gradient(135deg, #059669, #047857);
            transform: translateX(-50%) translateY(-2px);
            box-shadow: 0 12px 35px rgba(16, 185, 129, 0.6);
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

        @keyframes pulse {

            0%,
            100% {
                opacity: 1;
            }

            50% {
                opacity: 0.5;
            }
        }

        /* New Button Styles */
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
            cursor: pointer;
            z-index: 1002;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
            border: 2px solid rgba(255, 255, 255, 0.3);
            transition: all 0.3s ease;
        }

        .copyright-btn:hover {
            background: var(--secondary);
            transform: scale(1.1);
            box-shadow: 0 4px 12px rgba(37, 99, 235, 0.4);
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
            cursor: pointer;
            z-index: 1002;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
            border: 2px solid rgba(255, 255, 255, 0.3);
            transition: all 0.3s ease;
        }

        .forum-btn:hover {
            background: var(--secondary);
            transform: scale(1.1);
            box-shadow: 0 4px 12px rgba(37, 99, 235, 0.4);
        }

        /* Animations */
        @keyframes floaty {
            0% {
                transform: translateY(0);
            }

            50% {
                transform: translateY(-5px);
            }

            100% {
                transform: translateY(0);
            }
        }

        .floaty {
            animation: floaty 3s ease-in-out infinite;
        }

        .hover-pop:hover {
            transform: translateY(-4px) scale(1.02);
        }

        .chip {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 4px 10px;
            border-radius: 999px;
            font-size: 0.75rem;
            font-weight: 600;
            background: rgba(0, 0, 0, 0.04);
            color: #374151;
        }
    </style>

    <script nonce="<?php echo $cspNonce; ?>" src="../../assets/course_event_runtime.js?v=2" defer></script>
</head>

<body data-on-contextmenu="return false;">
    <div class="progress-bar">
        <div class="progress-fill"></div>
    </div>

    <!-- Slide 1: Title -->

    <!-- Theme Toggle -->

    <div class="slide active" id="slide1">
        <div class="container">
            <div class="header">
                <h1><i class="fas fa-brain pulse"></i> <?php echo htmlspecialchars($courseTitle); ?></h1>
                <p><?php echo htmlspecialchars($courseSubtitle); ?> | <?php echo $courseYear; ?> Edition</p>
            </div>
            <div class="content">
                <h2 class="section-title">Educational Objectives</h2>
                <div class="icon-container">
                    <div class="icon-card" data-on-click="showSlide(3)">
                        <i class="fas fa-stopwatch text-amber-500"></i>
                        <h3 class="font-bold text-lg mb-1">Rapid Recognition</h3>
                        <p class="text-sm text-gray-600">BE-FAST, NIHSS, mimics</p>
                    </div>
                    <div class="icon-card" data-on-click="showSlide(9)">
                        <i class="fas fa-syringe text-green-500"></i>
                        <h3 class="font-bold text-lg mb-1">Reperfusion</h3>
                        <p class="text-sm text-gray-600">IV alteplase/tenecteplase, EVT criteria</p>
                    </div>
                    <div class="icon-card" data-on-click="showSlide(13)">
                        <i class="fas fa-heartbeat text-red-500"></i>
                        <h3 class="font-bold text-lg mb-1">Stabilize & Prevent</h3>
                        <p class="text-sm text-gray-600">BP, antiplatelets, complications</p>
                    </div>
                </div>
                <div class="nav-buttons">
                    <div></div>
                    <button class="btn btn-primary" data-on-click="nextSlide()">Begin Course <i
                            class="fas fa-arrow-right"></i></button>
                </div>
            </div>
        </div>
    </div>

    <!-- Slide 2: Learning Objectives -->
    <div class="slide" id="slide2">
        <div class="container">
            <div class="header">
                <h1><i class="fas fa-bullseye"></i> Learning Objectives</h1>
                <p>What you'll master</p>
            </div>
            <div class="content">
                <div class="grid-2">
                    <div class="card">
                        <h3 class="font-bold text-lg mb-2"><i class="fas fa-lightbulb text-amber-500 mr-2"></i>
                            Knowledge</h3>
                        <ul class="space-y-2 text-sm text-gray-700">
                            <li>• Differentiate ischemic vs hemorrhagic stroke</li>
                            <li>• Understand reperfusion windows and criteria</li>
                            <li>• Recognize stroke mimics and red flags</li>
                        </ul>
                    </div>
                    <div class="card">
                        <h3 class="font-bold text-lg mb-2"><i class="fas fa-tools text-blue-500 mr-2"></i> Skills</h3>
                        <ul class="space-y-2 text-sm text-gray-700">
                            <li>• Perform rapid neuro exam and NIHSS</li>
                            <li>• Choose imaging (CT/CTA/CTP/MRI) wisely</li>
                            <li>• Manage BP, glucose, airway, and anticoag/antiplatelets</li>
                        </ul>
                    </div>
                </div>
                <div class="highlight-box success">
                    <p><strong>Outcome:</strong> Confident, time-critical decisions that improve functional recovery and
                        reduce mortality.</p>
                </div>
                <div class="nav-buttons">
                    <button class="btn btn-secondary" data-on-click="prevSlide()"><i class="fas fa-arrow-left"></i>
                        Previous</button>
                    <button class="btn btn-primary" data-on-click="nextSlide()">Next <i
                            class="fas fa-arrow-right"></i></button>
                </div>
            </div>
        </div>
    </div>

    <!-- Slide 3: Rapid Recognition -->
    <div class="slide" id="slide3">
        <div class="container">
            <div class="header">
                <h1><i class="fas fa-stopwatch"></i> Rapid Recognition</h1>
                <p>Minutes matter</p>
            </div>
            <div class="content">
                <div class="grid-2">
                    <div class="card">
                        <h3 class="font-bold text-blue-700 mb-2"><i class="fas fa-user-clock mr-2"></i> BE-FAST</h3>
                        <ul class="text-sm space-y-1 text-gray-700">
                            <li>• Balance, Eyes, Face, Arm, Speech, Time</li>
                            <li>• Last known well (LKW) time is critical</li>
                            <li>• EMS prenotification for stroke alert</li>
                        </ul>
                    </div>
                    <div class="card">
                        <h3 class="font-bold text-purple-700 mb-2"><i class="fas fa-diagnoses mr-2"></i> Mimics</h3>
                        <ul class="text-sm space-y-1 text-gray-700">
                            <li>• Hypoglycemia, seizure/Todd’s paralysis</li>
                            <li>• Migraine aura, Bell’s palsy, conversion</li>
                            <li>• Intoxication, metabolic encephalopathy</li>
                        </ul>
                    </div>
                </div>
                <div class="highlight-box warning">
                    <p><strong>Tip:</strong> Check glucose in every suspected stroke before thrombolysis decisions.</p>
                </div>
                <div class="nav-buttons">
                    <button class="btn btn-secondary" data-on-click="prevSlide()"><i class="fas fa-arrow-left"></i>
                        Previous</button>
                    <button class="btn btn-primary" data-on-click="nextSlide()">Next <i
                            class="fas fa-arrow-right"></i></button>
                </div>
            </div>
        </div>
    </div>

    <!-- Slide 4: TIA Management -->
    <div class="slide" id="slide4">
        <div class="container">
            <div class="header">
                <h1><i class="fas fa-exclamation-circle"></i> TIA Management</h1>
                <p>Transient Ischemic Attack</p>
            </div>
            <div class="content">
                <div class="highlight-box warning">
                    <p><strong>Definition:</strong> Neurological deficit lasting &lt; 24h (typically &lt; 1h) with <strong>
                            NO</strong> acute infarction on imaging.</p>
                </div>
                <div class="grid-2">
                    <div class="card border-l-4 border-amber-500">
                        <h3 class="font-bold text-amber-700 mb-2">ABCD² Score</h3>
                        <ul class="text-sm space-y-1 text-gray-700">
                            <li><strong>A</strong>ge ≥ 60 (1)</li>
                            <li><strong>B</strong>P ≥ 140/90 (1)</li>
                            <li><strong>C</strong>linical: Unilateral weakness (2), Speech impairment (1)</li>
                            <li><strong>D</strong>uration: ≥ 60 min (2), 10-59 min (1)</li>
                            <li><strong>D</strong>iabetes (1)</li>
                        </ul>
                    </div>
                    <div class="card border-l-4 border-blue-500">
                        <h3 class="font-bold text-blue-700 mb-2">Management</h3>
                        <ul class="text-sm space-y-1 text-gray-700">
                            <li>• <strong>Score ≥ 4:</strong> High risk of stroke (Admission rec.)</li>
                            <li>• <strong>Workup:</strong> MRI, Vessel imaging, Echo (same as stroke)</li>
                            <li>• <strong>Rx:</strong> DAPT (21 days) if high risk, then monotherapy</li>
                        </ul>
                    </div>
                </div>
                <div class="nav-buttons">
                    <button class="btn btn-secondary" data-on-click="prevSlide()"><i class="fas fa-arrow-left"></i>
                        Previous</button>
                    <button class="btn btn-primary" data-on-click="nextSlide()">Next <i
                            class="fas fa-arrow-right"></i></button>
                </div>
            </div>
        </div>
    </div>

    <!-- Slide 5: Stroke Types -->
    <div class="slide" id="slide5">
        <div class="container">
            <div class="header">
                <h1><i class="fas fa-columns"></i> Stroke Types</h1>
                <p>Ischemic vs Hemorrhagic vs Mimics</p>
            </div>
            <div class="content">
                <div class="grid-3">
                    <div class="card border-l-4 border-blue-500">
                        <h3 class="font-bold text-blue-700 mb-2"><i class="fas fa-water mr-2"></i> Ischemic (≈80%)</h3>
                        <ul class="text-xs space-y-1 text-gray-700">
                            <li>• Large vessel occlusion (LVO)</li>
                            <li>• Cardioembolic (AF), small vessel (lacunar)</li>
                            <li>• Dissection, hypercoagulable states</li>
                        </ul>
                    </div>
                    <div class="card border-l-4 border-red-500">
                        <h3 class="font-bold text-red-700 mb-2"><i class="fas fa-tint mr-2"></i> Hemorrhagic</h3>
                        <ul class="text-xs space-y-1 text-gray-700">
                            <li>• Intracerebral (ICH), Subarachnoid (SAH)</li>
                            <li>• Often hypertensive, aneurysmal, amyloid</li>
                            <li>• No thrombolytics; reverse anticoagulation</li>
                        </ul>
                    </div>
                    <div class="card border-l-4 border-amber-500">
                        <h3 class="font-bold text-amber-700 mb-2"><i class="fas fa-question-circle mr-2"></i> Mimics
                        </h3>
                        <ul class="text-xs space-y-1 text-gray-700">
                            <li>• Seizure, glucose, migraine, Bell’s palsy</li>
                            <li>• Intoxication, conversion disorder</li>
                            <li>• Treat underlying cause, avoid tPA</li>
                        </ul>
                    </div>
                </div>
                <div class="nav-buttons">
                    <button class="btn btn-secondary" data-on-click="prevSlide()"><i class="fas fa-arrow-left"></i>
                        Previous</button>
                    <button class="btn btn-primary" data-on-click="nextSlide()">Next <i
                            class="fas fa-arrow-right"></i></button>
                </div>
            </div>
        </div>
    </div>

    <!-- Slide 6: Neuro Exam & NIHSS -->
    <div class="slide" id="slide6">
        <div class="container">
            <div class="header">
                <h1><i class="fas fa-user-md"></i> Neuro Exam & NIHSS</h1>
                <p>Standardized scoring</p>
            </div>
            <div class="content">
                <div class="grid-2">
                    <div class="card">
                        <h3 class="font-bold text-blue-700 mb-2"><i class="fas fa-list-ol mr-2"></i> NIHSS Highlights
                        </h3>
                        <ul class="text-sm space-y-1 text-gray-700">
                            <li>• Level of consciousness, gaze, visual fields</li>
                            <li>• Facial palsy, motor arms/legs</li>
                            <li>• Sensory, language, neglect, ataxia</li>
                        </ul>
                    </div>
                    <div class="card">
                        <h3 class="font-bold text-purple-700 mb-2"><i class="fas fa-vial mr-2"></i> Key Labs</h3>
                        <ul class="text-sm space-y-1 text-gray-700">
                            <li>• Glucose, CBC, BMP, PT/INR, PTT</li>
                            <li>• Troponin, pregnancy test (if applicable)</li>
                            <li>• Consider tox screen if unclear</li>
                        </ul>
                    </div>
                </div>
                <div class="highlight-box warning">
                    <p><strong>Keep door-to-needle clock visible.</strong> Parallel processes: IV, labs, CT, consent.
                    </p>
                </div>
                <div class="nav-buttons">
                    <button class="btn btn-secondary" data-on-click="prevSlide()"><i class="fas fa-arrow-left"></i>
                        Previous</button>
                    <button class="btn btn-primary" data-on-click="nextSlide()">Next <i
                            class="fas fa-arrow-right"></i></button>
                </div>
            </div>
        </div>
    </div>

    <!-- Slide 7: Stroke Syndromes -->
    <div class="slide" id="slide7">
        <div class="container">
            <div class="header">
                <h1><i class="fas fa-map-signs"></i> Stroke Syndromes</h1>
                <p>Localization Clues</p>
            </div>
            <div class="content">
                <div class="grid-2">
                    <div class="card">
                        <h3 class="font-bold text-blue-800 mb-1">MCA (Middle Cerebral)</h3>
                        <p class="text-sm text-gray-600 mb-2">Most common</p>
                        <ul class="text-xs space-y-1">
                            <li>• Face/Arm > Leg weakness/sensory loss</li>
                            <li>• Gaze preference <em>towards</em> lesion</li>
                            <li>• Aphasia (Left) or Neglect (Right)</li>
                        </ul>
                    </div>
                    <div class="card">
                        <h3 class="font-bold text-green-800 mb-1">ACA (Anterior Cerebral)</h3>
                        <p class="text-sm text-gray-600 mb-2">Rare</p>
                        <ul class="text-xs space-y-1">
                            <li>• Leg > Arm weakness</li>
                            <li>• Urinary incontinence</li>
                            <li>• Personality changes (frontal lobe)</li>
                        </ul>
                    </div>
                    <div class="card">
                        <h3 class="font-bold text-purple-800 mb-1">PCA (Posterior Cerebral)</h3>
                        <ul class="text-xs space-y-1">
                            <li>• Homonymous Hemianopsia (Vision loss)</li>
                            <li>• Memory deficits</li>
                            <li>• Thalamic syndrome (Sensory only)</li>
                        </ul>
                    </div>
                    <div class="card">
                        <h3 class="font-bold text-red-800 mb-1">Posterior / Vertebrobasilar</h3>
                        <ul class="text-xs space-y-1">
                            <li>• The "D"s: Dizziness, Diplopia, Dysarthria, Dysphagia, Ataxia</li>
                            <li>• Crossed signs (Ipsi face, Contra body)</li>
                            <li>• <strong>Locked-in Syndrome</strong> (Basilar)</li>
                        </ul>
                    </div>
                </div>
                <div class="nav-buttons">
                    <button class="btn btn-secondary" data-on-click="prevSlide()"><i class="fas fa-arrow-left"></i>
                        Previous</button>
                    <button class="btn btn-primary" data-on-click="nextSlide()">Next <i
                            class="fas fa-arrow-right"></i></button>
                </div>
            </div>
        </div>
    </div>

    <!-- Slide 8: Imaging Strategy -->
    <div class="slide" id="slide8">
        <div class="container">
            <div class="header">
                <h1><i class="fas fa-x-ray"></i> Imaging Strategy</h1>
                <p>Right test, right time</p>
            </div>
            <div class="content">
                <div class="grid-2">
                    <div class="card border-l-4 border-blue-500">
                        <h3 class="font-bold text-blue-700 mb-2"><i class="fas fa-check-circle mr-2"></i> Non-contrast
                            CT</h3>
                        <ul class="text-sm space-y-1 text-gray-700">
                            <li>• Rule out hemorrhage before thrombolysis</li>
                            <li>• Early ischemia signs (ASPECTS)</li>
                        </ul>
                    </div>
                    <div class="card border-l-4 border-indigo-500">
                        <h3 class="font-bold text-indigo-700 mb-2"><i class="fas fa-tint mr-2"></i> CTA / CTP</h3>
                        <ul class="text-sm space-y-1 text-gray-700">
                            <li>• Identify LVO for EVT</li>
                            <li>• Penumbra vs core with perfusion (if available)</li>
                        </ul>
                    </div>
                    <div class="card border-l-4 border-teal-500">
                        <h3 class="font-bold text-teal-700 mb-2"><i class="fas fa-magnet mr-2"></i> MRI / MRA</h3>
                        <ul class="text-sm space-y-1 text-gray-700">
                            <li>• DWI for early ischemia; mismatch for wake-up stroke</li>
                            <li>• Use if CT/CTA unavailable or unclear</li>
                        </ul>
                    </div>
                    <div class="card border-l-4 border-amber-500">
                        <h3 class="font-bold text-amber-700 mb-2"><i class="fas fa-exclamation-triangle mr-2"></i>
                            ICH/SAH Clues</h3>
                        <ul class="text-sm space-y-1 text-gray-700">
                            <li>• Thunderclap HA, meningismus → NCCT ± CTA</li>
                            <li>• Consider LP if SAH suspected and CT negative</li>
                        </ul>
                    </div>
                </div>
                <div class="nav-buttons">
                    <button class="btn btn-secondary" data-on-click="prevSlide()"><i class="fas fa-arrow-left"></i>
                        Previous</button>
                    <button class="btn btn-primary" data-on-click="nextSlide()">Next <i
                            class="fas fa-arrow-right"></i></button>
                </div>
            </div>
        </div>
    </div>

    <!-- Slide 9: Thrombolysis -->
    <div class="slide" id="slide9">
        <div class="container">
            <div class="header">
                <h1><i class="fas fa-syringe"></i> IV Thrombolysis</h1>
                <p>Alteplase or Tenecteplase</p>
            </div>
            <div class="content">
                <div class="grid-2">
                    <div class="card border-l-4 border-green-500">
                        <h3 class="font-bold text-green-700 mb-2"><i class="fas fa-check mr-2"></i> Inclusion</h3>
                        <ul class="text-sm space-y-1 text-gray-700">
                            <li>• Disabling ischemic stroke, LKW ≤ 4.5h</li>
                            <li>• NCCT excludes hemorrhage; advanced imaging not required for standard 4.5h disabling stroke</li>
                            <li>• BP &lt; 185/110 before bolus</li>
                        </ul>
                    </div>
                    <div class="card border-l-4 border-red-500">
                        <h3 class="font-bold text-red-700 mb-2"><i class="fas fa-times mr-2"></i> Exclusion (partial)
                        </h3>
                        <ul class="text-sm space-y-1 text-gray-700">
                            <li>• ICH, SAH, recent intracranial surgery</li>
                            <li>• Platelets &lt;100k, INR &gt; 1.7, recent DOAC exposure without reassuring labs or confirmed reversal</li>
                            <li>• Glucose &lt;50 mg/dL (treat first)</li>
                            <li>• Non-disabling deficits often favor dual antiplatelet therapy instead of IV thrombolysis</li>
                        </ul>
                    </div>
                </div>
                <div class="highlight-box">
                    <p><strong>Dosing:</strong> Alteplase 0.9 mg/kg (max 90 mg, 10% bolus), Tenecteplase 0.25 mg/kg (max
                        25 mg) IV bolus. Select unknown-onset or 4.5-9h patients may still qualify with advanced imaging.</p>
                </div>
                <div class="nav-buttons">
                    <button class="btn btn-secondary" data-on-click="prevSlide()"><i class="fas fa-arrow-left"></i>
                        Previous</button>
                    <button class="btn btn-primary" data-on-click="nextSlide()">Next <i
                            class="fas fa-arrow-right"></i></button>
                </div>
            </div>
        </div>
    </div>

    <!-- Slide 10: Endovascular Therapy -->
    <div class="slide" id="slide10">
        <div class="container">
            <div class="header">
                <h1><i class="fas fa-procedures"></i> Endovascular Therapy</h1>
                <p>LVO management</p>
            </div>
            <div class="content">
                <div class="grid-2">
                    <div class="card border-l-4 border-blue-500">
                        <h3 class="font-bold text-blue-700 mb-2"><i class="fas fa-route mr-2"></i> Core Criteria</h3>
                        <ul class="text-sm space-y-1 text-gray-700">
                            <li>• Anterior-circulation LVO remains the classic CTA/MRA target</li>
                            <li>• Disabling deficit; NIHSS helps but is not the only gatekeeper</li>
                            <li>• LKW ≤ 6h standard; up to 24h with mismatch imaging</li>
                            <li>• Newer evidence also supports selected large-core and basilar-occlusion patients</li>
                        </ul>
                    </div>
                    <div class="card border-l-4 border-green-500">
                        <h3 class="font-bold text-green-700 mb-2"><i class="fas fa-hand-holding-heart mr-2"></i>
                            Workflow</h3>
                        <ul class="text-sm space-y-1 text-gray-700">
                            <li>• Offer IV thrombolysis first if eligible, but do not delay thrombectomy</li>
                            <li>• Direct or rapid transfer to an EVT-capable center based on the local stroke system</li>
                            <li>• Anesthesia: conscious sedation vs GA per team; avoid hypotension</li>
                        </ul>
                    </div>
                </div>
                <div class="nav-buttons">
                    <button class="btn btn-secondary" data-on-click="prevSlide()"><i class="fas fa-arrow-left"></i>
                        Previous</button>
                    <button class="btn btn-primary" data-on-click="nextSlide()">Next <i
                            class="fas fa-arrow-right"></i></button>
                </div>
            </div>
        </div>
    </div>

    <!-- Slide 11: Blood Pressure -->
    <div class="slide" id="slide11">
        <div class="container">
            <div class="header">
                <h1><i class="fas fa-tachometer-alt"></i> Blood Pressure</h1>
                <p>Targets by treatment path</p>
            </div>
            <div class="content">
                <div class="grid-2">
                    <div class="card border-l-4 border-blue-500">
                        <h3 class="font-bold text-blue-700 mb-2"><i class="fas fa-syringe mr-2"></i> If IV thrombolysis planned
                        </h3>
                        <ul class="text-sm space-y-1 text-gray-700">
                            <li>• Lower BP &lt; 185/110 before bolus</li>
                            <li>• Maintain BP &lt; 180/105 for 24h</li>
                            <li>• IV labetalol, nicardipine, clevidipine</li>
                        </ul>
                    </div>
                    <div class="card border-l-4 border-emerald-500">
                        <h3 class="font-bold text-emerald-700 mb-2"><i class="fas fa-arrows-alt-v mr-2"></i> No IVT / ICH
                        </h3>
                        <ul class="text-sm space-y-1 text-gray-700">
                            <li>• Ischemic without reperfusion: permissive HTN up to 220/120 if no other indication to lower</li>
                            <li>• Mild-moderate spontaneous ICH with SBP 150-220: target ~140, maintain 130-150, avoid &lt;130</li>
                        </ul>
                    </div>
                </div>
                <div class="highlight-box warning">
                    <p><strong>Monitor closely:</strong> Neuro checks and BP q15-30 min during/after thrombolysis. After EVT or complete reperfusion, intensive SBP lowering to &lt;140 has not improved outcomes and may be harmful.</p>
                </div>
                <div class="nav-buttons">
                    <button class="btn btn-secondary" data-on-click="prevSlide()"><i class="fas fa-arrow-left"></i>
                        Previous</button>
                    <button class="btn btn-primary" data-on-click="nextSlide()">Next <i
                            class="fas fa-arrow-right"></i></button>
                </div>
            </div>
        </div>
    </div>

    <!-- Slide 12: Hemorrhagic Stroke -->
    <div class="slide" id="slide12">
        <div class="container">
            <div class="header">
                <h1><i class="fas fa-skull"></i> Hemorrhagic Management</h1>
                <p>ICH & SAH Specifics</p>
            </div>
            <div class="content">
                <div class="grid-2">
                    <div class="card border-l-4 border-red-500">
                        <h3 class="font-bold text-red-700 mb-2">Key Interventions</h3>
                        <ul class="text-sm space-y-1 text-gray-700">
                            <li>• <strong>BP Control:</strong> For mild-moderate spontaneous ICH with SBP 150-220, early target ~140 and maintain 130-150.</li>
                            <li>• <strong>Head Elevate:</strong> 30 degrees to lower ICP.</li>
                            <li>• <strong>Neurosurgery:</strong> Consult early for evacuation vs EVD and neurocritical care.</li>
                            <li>• <strong>VTE Prevention:</strong> IPC early; low-dose heparin/LMWH is usually delayed until repeat imaging shows stability.</li>
                        </ul>
                    </div>
                    <div class="card border-l-4 border-orange-500">
                        <h3 class="font-bold text-orange-700 mb-2">Reversal of Anticoagulation</h3>
                        <ul class="text-sm space-y-1 text-gray-700">
                            <li>• <strong>Warfarin:</strong> 4-factor PCC + IV Vitamin K.</li>
                            <li>• <strong>Heparin:</strong> Protamine Sulfate.</li>
                            <li>• <strong>Dabigatran:</strong> Idarucizumab.</li>
                            <li>• <strong>Rivaroxaban/Apixaban:</strong> Andexanet alfa is reasonable; 4-factor PCC may also be considered per local protocol.</li>
                        </ul>
                    </div>
                </div>
                <div class="highlight-box danger">
                    <p><strong>Do NOT start antiplatelets or chemoprophylaxis reflexively</strong> in acute ICH. Reversal, repeat imaging, and specialist-guided timing come first.</p>
                </div>
                <div class="nav-buttons">
                    <button class="btn btn-secondary" data-on-click="prevSlide()"><i class="fas fa-arrow-left"></i>
                        Previous</button>
                    <button class="btn btn-primary" data-on-click="nextSlide()">Next <i
                            class="fas fa-arrow-right"></i></button>
                </div>
            </div>
        </div>
    </div>

    <!-- Slide 13: Antiplatelet & Anticoag -->
    <div class="slide" id="slide13">
        <div class="container">
            <div class="header">
                <h1><i class="fas fa-pills"></i> Antiplatelet / Anticoag</h1>
                <p>Timing matters</p>
            </div>
            <div class="content">
                <div class="grid-2">
                    <div class="card border-l-4 border-purple-500">
                        <h3 class="font-bold text-purple-700 mb-2"><i class="fas fa-tablets mr-2"></i> Antiplatelets
                        </h3>
                        <ul class="text-sm space-y-1 text-gray-700">
                            <li>• No IV thrombolysis: ASA 160-325 mg within 24-48h</li>
                            <li>• Minor stroke/TIA: dual (ASA+clopidogrel) x21 days</li>
                            <li>• After IV thrombolysis: start antiplatelets ≥24h after follow-up imaging excludes bleed</li>
                        </ul>
                    </div>
                    <div class="card border-l-4 border-indigo-500">
                        <h3 class="font-bold text-indigo-700 mb-2"><i class="fas fa-prescription-bottle-alt mr-2"></i>
                            Anticoagulation</h3>
                        <ul class="text-sm space-y-1 text-gray-700">
                            <li>• AF-related stroke: start DOAC typically 3-14 days (size-based)</li>
                            <li>• Large infarct or hemorrhagic transformation: delay</li>
                        </ul>
                    </div>
                </div>
                <div class="nav-buttons">
                    <button class="btn btn-secondary" data-on-click="prevSlide()"><i class="fas fa-arrow-left"></i>
                        Previous</button>
                    <button class="btn btn-primary" data-on-click="nextSlide()">Next <i
                            class="fas fa-arrow-right"></i></button>
                </div>
            </div>
        </div>
    </div>

    <!-- Slide 14: Supportive Care -->
    <div class="slide" id="slide14">
        <div class="container">
            <div class="header">
                <h1><i class="fas fa-heartbeat"></i> Supportive Care</h1>
                <p>Stabilize the patient</p>
            </div>
            <div class="content">
                <div class="grid-2">
                    <div class="card border-l-4 border-teal-500">
                        <h3 class="font-bold text-teal-700 mb-2"><i class="fas fa-lungs mr-2"></i> Airway/Breathing</h3>
                        <ul class="text-sm space-y-1 text-gray-700">
                            <li>• Protect airway if decreased LOC or aspiration risk</li>
                            <li>• Target O2 sat >94%</li>
                        </ul>
                    </div>
                    <div class="card border-l-4 border-amber-500">
                        <h3 class="font-bold text-amber-700 mb-2"><i class="fas fa-tint mr-2"></i> Glucose & Temp</h3>
                        <ul class="text-sm space-y-1 text-gray-700">
                            <li>• Treat hypoglycemia; avoid hyperglycemia (>180)</li>
                            <li>• Treat fever (antipyretics, search source)</li>
                        </ul>
                    </div>
                </div>
                <div class="nav-buttons">
                    <button class="btn btn-secondary" data-on-click="prevSlide()"><i class="fas fa-arrow-left"></i>
                        Previous</button>
                    <button class="btn btn-primary" data-on-click="nextSlide()">Next <i
                            class="fas fa-arrow-right"></i></button>
                </div>
            </div>
        </div>
    </div>

    <!-- Slide 15: Complications -->
    <div class="slide" id="slide15">
        <div class="container">
            <div class="header">
                <h1><i class="fas fa-exclamation-triangle"></i> Complications</h1>
                <p>Prevent and detect early</p>
            </div>
            <div class="content">
                <div class="grid-2">
                    <div class="card border-l-4 border-red-500">
                        <h3 class="font-bold text-red-700 mb-2"><i class="fas fa-skull-crossbones mr-2"></i> Hemorrhagic
                            Conversion</h3>
                        <ul class="text-sm space-y-1 text-gray-700">
                            <li>• Worsening neuro, headache, nausea</li>
                            <li>• Stop antithrombotics, repeat CT, reverse if needed</li>
                        </ul>
                    </div>
                    <div class="card border-l-4 border-orange-500">
                        <h3 class="font-bold text-orange-700 mb-2"><i class="fas fa-lungs mr-2"></i> Cerebral Edema /
                            Herniation</h3>
                        <ul class="text-sm space-y-1 text-gray-700">
                            <li>• Large MCA infarct: consider hypertonic, neurosurg</li>
                            <li>• Monitor for Cushing triad</li>
                        </ul>
                    </div>
                </div>
                <div class="highlight-box danger">
                    <p><strong>Red flags:</strong> New severe headache, vomiting, rapid neuro decline, bradycardia/HTN
                        pattern.</p>
                </div>
                <div class="nav-buttons">
                    <button class="btn btn-secondary" data-on-click="prevSlide()"><i class="fas fa-arrow-left"></i>
                        Previous</button>
                    <button class="btn btn-primary" data-on-click="nextSlide()">Next <i
                            class="fas fa-arrow-right"></i></button>
                </div>
            </div>
        </div>
    </div>

    <!-- Slide 16: Dysphagia & Nutrition -->
    <div class="slide" id="slide16">
        <div class="container">
            <div class="header">
                <h1><i class="fas fa-utensils"></i> Dysphagia & Safety</h1>
                <p>Preventing Aspiration</p>
            </div>
            <div class="content">
                <div class="highlight-box warning">
                    <h4 class="font-bold mb-1">Strict NPO</h4>
                    <p>Keep patient NPO (Nil Per Os) until a formal Swallow Screen is passed! Aspiration pneumonia is a
                        leading cause of mortality.</p>
                </div>
                <div class="grid-2">
                    <div class="card">
                        <h3 class="font-bold text-blue-700 mb-2">Screening</h3>
                        <ul class="text-sm space-y-1">
                            <li>• Bedside Water Swallow Test.</li>
                            <li>• Observe for coughing, wet voice, desaturation.</li>
                            <li>• If failed -> Speech Therapy (SLP) consult.</li>
                        </ul>
                    </div>
                    <div class="card">
                        <h3 class="font-bold text-green-700 mb-2">Nutrition</h3>
                        <ul class="text-sm space-y-1">
                            <li>• Early NGT (Nasogastric tube) if unable to swallow > 24-48h.</li>
                            <li>• PEG tube considered for long-term (> 2-3 weeks).</li>
                        </ul>
                    </div>
                </div>
                <div class="nav-buttons">
                    <button class="btn btn-secondary" data-on-click="prevSlide()"><i class="fas fa-arrow-left"></i>
                        Previous</button>
                    <button class="btn btn-primary" data-on-click="nextSlide()">Next <i
                            class="fas fa-arrow-right"></i></button>
                </div>
            </div>
        </div>
    </div>

    <!-- Slide 17: Secondary Prevention -->
    <div class="slide" id="slide17">
        <div class="container">
            <div class="header">
                <h1><i class="fas fa-shield-alt"></i> Secondary Prevention</h1>
                <p>Long-term protection</p>
            </div>
            <div class="content">
                <div class="grid-2">
                    <div class="card border-l-4 border-green-500">
                        <h3 class="font-bold text-green-700 mb-2"><i class="fas fa-heart mr-2"></i> Modifiable Risks
                        </h3>
                        <ul class="text-sm space-y-1 text-gray-700">
                            <li>• BP control, lipid lowering (high-intensity statin)</li>
                            <li>• Diabetes control, smoking cessation</li>
                            <li>• Diet, exercise, weight management</li>
                        </ul>
                    </div>
                    <div class="card border-l-4 border-blue-500">
                        <h3 class="font-bold text-blue-700 mb-2"><i class="fas fa-user-check mr-2"></i> Follow-up</h3>
                        <ul class="text-sm space-y-1 text-gray-700">
                            <li>• Neurology, rehab, speech/swallow, PT/OT</li>
                            <li>• Holter/telemetry for AF detection if cryptogenic</li>
                        </ul>
                    </div>
                </div>
                <div class="nav-buttons">
                    <button class="btn btn-secondary" data-on-click="prevSlide()"><i class="fas fa-arrow-left"></i>
                        Previous</button>
                    <button class="btn btn-primary" data-on-click="nextSlide()">Next <i
                            class="fas fa-arrow-right"></i></button>
                </div>
            </div>
        </div>
    </div>

    <!-- Slide 18: Cryptogenic Stroke -->
    <div class="slide" id="slide18">
        <div class="container">
            <div class="header">
                <h1><i class="fas fa-search"></i> Cryptogenic Stroke</h1>
                <p>When the cause is unclear</p>
            </div>
            <div class="content">
                <div class="highlight-box info">
                    <p><strong>ESUS:</strong> Embolic Stroke of Undetermined Source. 1 in 3 ischemic strokes.</p>
                </div>
                <div class="grid-2">
                    <div class="card border-l-4 border-purple-500">
                        <h3 class="font-bold text-purple-700 mb-2">PFO (Patent Foramen Ovale)</h3>
                        <ul class="text-sm space-y-1 text-gray-700">
                            <li>• "Hole" in heart allowing clots to cross.</li>
                            <li>• Diagnosis: Bubble Echo.</li>
                            <li>• Rx: Closure device if high risk (ROPE score) + Antiplatelets.</li>
                        </ul>
                    </div>
                    <div class="card border-l-4 border-indigo-500">
                        <h3 class="font-bold text-indigo-700 mb-2">Occult AFib</h3>
                        <ul class="text-sm space-y-1 text-gray-700">
                            <li>• Paroxysmal Atrial Fibrillation may be missed.</li>
                            <li>• <strong>Plan:</strong> 30-day event monitor or Implantable Loop Recorder (ILR).</li>
                            <li>• If found -> Switch to Anticoagulation.</li>
                        </ul>
                    </div>
                </div>
                <div class="nav-buttons">
                    <button class="btn btn-secondary" data-on-click="prevSlide()"><i class="fas fa-arrow-left"></i>
                        Previous</button>
                    <button class="btn btn-primary" data-on-click="nextSlide()">Next <i
                            class="fas fa-arrow-right"></i></button>
                </div>
            </div>
        </div>
    </div>

    <!-- Slide 19: Rehabilitation -->
    <div class="slide" id="slide19">
        <div class="container">
            <div class="header">
                <h1><i class="fas fa-walking"></i> Rehabilitation</h1>
                <p>Road to Recovery</p>
            </div>
            <div class="content">
                <div class="grid-2">
                    <div class="card">
                        <h3 class="font-bold text-teal-700 mb-2">Early Mobilization</h3>
                        <p class="text-sm text-gray-600">Start within 24-48h (once stable). Prevents DVT, pneumonia,
                            contractures.</p>
                    </div>
                    <div class="card">
                        <h3 class="font-bold text-teal-700 mb-2">Neuroplasticity</h3>
                        <p class="text-sm text-gray-600">Brain rewrites itself. Repetitive task training is key.</p>
                    </div>
                </div>
                <div class="card mt-4 border-l-4 border-teal-500">
                    <h3 class="font-bold text-teal-700 mb-2">The Rehab Team</h3>
                    <ul class="text-sm space-y-1 text-gray-700">
                        <li>• <strong>PT:</strong> Mobility, walking, balance.</li>
                        <li>• <strong>OT:</strong> Activities of daily living (ADLs), upper limb.</li>
                        <li>• <strong>SLP:</strong> Swallowing communication.</li>
                    </ul>
                </div>
                <div class="nav-buttons">
                    <button class="btn btn-secondary" data-on-click="prevSlide()"><i class="fas fa-arrow-left"></i>
                        Previous</button>
                    <button class="btn btn-primary" data-on-click="nextSlide()">Next <i
                            class="fas fa-arrow-right"></i></button>
                </div>
            </div>
        </div>
    </div>

    <!-- Slide 20: Discharge Planning -->
    <div class="slide" id="slide20">
        <div class="container">
            <div class="header">
                <h1><i class="fas fa-door-open"></i> Discharge Checklist</h1>
                <p>Safe Transition</p>
            </div>
            <div class="content">
                <div class="highlight-box success">
                    <ul class="space-y-2 text-sm font-semibold text-gray-800">
                        <li><i class="fas fa-check-circle text-green-500"></i> Antithrombotic Rx (Antiplatelet or
                            Anticoag)</li>
                        <li><i class="fas fa-check-circle text-green-500"></i> Statin (High intensity)</li>
                            <li><i class="fas fa-check-circle text-green-500"></i> BP Meds (Goal &lt; 130/80)</li>
                        <li><i class="fas fa-check-circle text-green-500"></i> Smoking Cessation plan</li>
                        <li><i class="fas fa-check-circle text-green-500"></i> Rehab appointment made</li>
                    </ul>
                </div>
                <div class="nav-buttons">
                    <button class="btn btn-secondary" data-on-click="prevSlide()"><i class="fas fa-arrow-left"></i>
                        Previous</button>
                    <button class="btn btn-primary" data-on-click="nextSlide()">Review Summary <i
                            class="fas fa-arrow-right"></i></button>
                </div>
            </div>
        </div>
    </div>

    <!-- Slide 22: Key Takeaways -->
    <div class="slide" id="slide21">
        <div class="container">
            <div class="header">
                <h1><i class="fas fa-clipboard-list"></i> Key Takeaways</h1>
                <p>Rapid, organized, evidence-based</p>
            </div>
            <div class="content">
                <div class="grid-2">
                    <div class="card bg-gradient-to-r from-blue-50 to-indigo-50 border-l-4 border-blue-400">
                        <h3 class="font-bold text-blue-800 mb-2">1. Time is Brain</h3>
                        <p class="text-sm text-blue-700">Track LKW, door-to-needle, door-to-groin; run parallel
                            workflows.</p>
                    </div>
                    <div class="card bg-gradient-to-r from-green-50 to-emerald-50 border-l-4 border-green-400">
                        <h3 class="font-bold text-green-800 mb-2">2. Image Early</h3>
                        <p class="text-sm text-green-700">NCCT ± CTA/CTP; identify LVO; exclude bleed.</p>
                    </div>
                    <div class="card bg-gradient-to-r from-amber-50 to-orange-50 border-l-4 border-amber-400">
                        <h3 class="font-bold text-amber-800 mb-2">3. Treat Wisely</h3>
                        <p class="text-sm text-amber-700">Alteplase/tenecteplase within window; EVT for LVO; manage BP without over-lowering.</p>
                    </div>
                    <div class="card bg-gradient-to-r from-purple-50 to-violet-50 border-l-4 border-purple-400">
                        <h3 class="font-bold text-purple-800 mb-2">4. Prevent Next</h3>
                        <p class="text-sm text-purple-700">Antiplatelet/anticoag timing; risk-factor control; rehab.</p>
                    </div>
                </div>
                <div class="nav-buttons">
                    <button class="btn btn-secondary" data-on-click="prevSlide()"><i class="fas fa-arrow-left"></i>
                        Previous</button>
                    <button class="btn btn-primary" data-on-click="showSlide(22)">Take Quiz <i
                            class="fas fa-check"></i></button>
                </div>
            </div>
        </div>
    </div>

    <!-- Slide 22: MCQ 1 -->
    <div class="slide" id="slide22">
        <div class="container">
            <div class="header">
                <h1><i class="fas fa-question-circle"></i> Clinical Scenario</h1>
                <p>Question 1 of 5</p>
            </div>
            <div class="content">
                <div class="card mb-6 border-l-4 border-blue-500">
                    <h3 class="font-bold text-lg mb-2"><i class="fas fa-user-clock mr-2"></i> Case</h3>
                    <p class="text-gray-700">A patient presents within 2 hours of Last Known Well (LKW). Non-contrast CT
                        shows no hemorrhage. What is the immediate first step for reperfusion if no contraindications
                        exist?</p>
                </div>
                <div class="quiz-option" data-on-click="selectQuizAnswer(this, 0, 1)">
                    <span class="font-bold mr-3">A.</span> Start IV alteplase/tenecteplase
                </div>
                <div class="quiz-option" data-on-click="selectQuizAnswer(this, 1, 1)">
                    <span class="font-bold mr-3">B.</span> Wait for MRI confirmation
                </div>
                <div class="quiz-option" data-on-click="selectQuizAnswer(this, 2, 1)">
                    <span class="font-bold mr-3">C.</span> Give Heparin bolus
                </div>
                <div class="quiz-option" data-on-click="selectQuizAnswer(this, 3, 1)">
                    <span class="font-bold mr-3">D.</span> Start Dual Antiplatelet Therapy
                </div>

                <div id="quizExplanation1" class="quiz-explanation" style="display: none;">
                    <h4 class="font-bold text-green-700 mb-2"><i class="fas fa-check-circle"></i> Correct!</h4>
                    <p><strong>IV Thrombolysis</strong> is the standard of care for eligible ischemic stroke patients
                        within 4.5 hours of onset. Delaying for MRI or giving heparin/antiplatelets first is incorrect
                        and may cause harm or delay.</p>
                </div>
                <div class="nav-buttons">
                    <button class="btn btn-secondary" data-on-click="prevSlide()"><i class="fas fa-arrow-left"></i>
                        Previous</button>
                    <button class="btn btn-primary" id="nextBtn1" data-on-click="nextSlide()" style="display: none;">Next
                        Question <i class="fas fa-arrow-right"></i></button>
                </div>
            </div>
        </div>
    </div>

    <!-- Slide 23: MCQ 2 -->
    <div class="slide" id="slide23">
        <div class="container">
            <div class="header">
                <h1><i class="fas fa-question-circle"></i> Blood Pressure</h1>
                <p>Question 2 of 5</p>
            </div>
            <div class="content">
                <div class="card mb-6 border-l-4 border-red-500">
                    <h3 class="font-bold text-lg mb-2"><i class="fas fa-tachometer-alt mr-2"></i> Question</h3>
                    <p class="text-gray-700">What is the absolute blood pressure target required BEFORE administering IV
                        alteplase or tenecteplase?</p>
                </div>
                <div class="quiz-option" data-on-click="selectQuizAnswer(this, 0, 2)">
                    <span class="font-bold mr-3">A.</span> &lt; 220/120 mmHg
                </div>
                <div class="quiz-option" data-on-click="selectQuizAnswer(this, 1, 2)">
                    <span class="font-bold mr-3">B.</span> &lt; 200/110 mmHg
                </div>
                <div class="quiz-option" data-on-click="selectQuizAnswer(this, 2, 2)">
                    <span class="font-bold mr-3">C.</span> &lt; 185/110 mmHg
                </div>
                <div class="quiz-option" data-on-click="selectQuizAnswer(this, 3, 2)">
                    <span class="font-bold mr-3">D.</span> &lt; 160/90 mmHg
                </div>

                <div id="quizExplanation2" class="quiz-explanation" style="display: none;">
                    <h4 class="font-bold text-green-700 mb-2"><i class="fas fa-check-circle"></i> Correct!</h4>
                    <p>BP must be <strong>&lt; 185/110 mmHg</strong> before starting the bolus to reduce the risk of
                        hemorrhagic transformation. After treatment, it should be maintained &lt; 180/105 mmHg for 24
                        hours.</p>
                </div>
                <div class="nav-buttons">
                    <button class="btn btn-secondary" data-on-click="prevSlide()"><i class="fas fa-arrow-left"></i>
                        Previous</button>
                    <button class="btn btn-primary" id="nextBtn2" data-on-click="nextSlide()" style="display: none;">Next
                        Question <i class="fas fa-arrow-right"></i></button>
                </div>
            </div>
        </div>
    </div>

    <!-- Slide 24: MCQ 3 -->
    <div class="slide" id="slide24">
        <div class="container">
            <div class="header">
                <h1><i class="fas fa-question-circle"></i> Diagnosis</h1>
                <p>Question 3 of 5</p>
            </div>
            <div class="content">
                <div class="card mb-6 border-l-4 border-purple-500">
                    <h3 class="font-bold text-lg mb-2"><i class="fas fa-x-ray mr-2"></i> Question</h3>
                    <p class="text-gray-700">Which imaging modality is the most critical FIRST step to rule out the main
                        contraindication to thrombolysis?</p>
                </div>
                <div class="quiz-option" data-on-click="selectQuizAnswer(this, 0, 3)">
                    <span class="font-bold mr-3">A.</span> Non-Con Head CT
                </div>
                <div class="quiz-option" data-on-click="selectQuizAnswer(this, 1, 3)">
                    <span class="font-bold mr-3">B.</span> CT Perfusion
                </div>
                <div class="quiz-option" data-on-click="selectQuizAnswer(this, 2, 3)">
                    <span class="font-bold mr-3">C.</span> MRI with Contrast
                </div>
                <div class="quiz-option" data-on-click="selectQuizAnswer(this, 3, 3)">
                    <span class="font-bold mr-3">D.</span> Carotid Doppler Ultrasound
                </div>

                <div id="quizExplanation3" class="quiz-explanation" style="display: none;">
                    <h4 class="font-bold text-green-700 mb-2"><i class="fas fa-check-circle"></i> Correct!</h4>
                    <p><strong>Non-Contrast CT</strong> is fast and effective at ruling out intracranial hemorrhage
                        (ICH), which is the absolute contraindication to thrombolytics. Other modalities take longer or
                        are for specific indications.</p>
                </div>
                <div class="nav-buttons">
                    <button class="btn btn-secondary" data-on-click="prevSlide()"><i class="fas fa-arrow-left"></i>
                        Previous</button>
                    <button class="btn btn-primary" id="nextBtn3" data-on-click="nextSlide()" style="display: none;">Next
                        Question <i class="fas fa-arrow-right"></i></button>
                </div>
            </div>
        </div>
    </div>

    <!-- Slide 25: MCQ 4 -->
    <div class="slide" id="slide25">
        <div class="container">
            <div class="header">
                <h1><i class="fas fa-question-circle"></i> Advanced Management</h1>
                <p>Question 4 of 5</p>
            </div>
            <div class="content">
                <div class="card mb-6 border-l-4 border-indigo-500">
                    <h3 class="font-bold text-lg mb-2"><i class="fas fa-brain mr-2"></i> Question</h3>
                    <p class="text-gray-700">Which patient is a strong candidate for Endovascular Thrombectomy (EVT)?
                    </p>
                </div>
                <div class="quiz-option" data-on-click="selectQuizAnswer(this, 0, 4)">
                    <span class="font-bold mr-3">A.</span> Small lacunar infarct on MRI
                </div>
                <div class="quiz-option" data-on-click="selectQuizAnswer(this, 1, 4)">
                    <span class="font-bold mr-3">B.</span> Large Vessel Occlusion (LVO) + disabling deficit
                </div>
                <div class="quiz-option" data-on-click="selectQuizAnswer(this, 2, 4)">
                    <span class="font-bold mr-3">C.</span> Intracerebral Hemorrhage
                </div>
                <div class="quiz-option" data-on-click="selectQuizAnswer(this, 3, 4)">
                    <span class="font-bold mr-3">D.</span> Chronic subdural hematoma
                </div>

                <div id="quizExplanation4" class="quiz-explanation" style="display: none;">
                    <h4 class="font-bold text-green-700 mb-2"><i class="fas fa-check-circle"></i> Correct!</h4>
                    <p><strong>LVO with disabling deficit</strong> is the classic indication for EVT. It mechanically
                        removes the clot from large vessels (ICA, M1) to restore flow.</p>
                </div>
                <div class="nav-buttons">
                    <button class="btn btn-secondary" data-on-click="prevSlide()"><i class="fas fa-arrow-left"></i>
                        Previous</button>
                    <button class="btn btn-primary" id="nextBtn4" data-on-click="nextSlide()" style="display: none;">Next
                        Question <i class="fas fa-arrow-right"></i></button>
                </div>
            </div>
        </div>
    </div>

    <!-- Slide 26: MCQ 5 -->
    <div class="slide" id="slide26">
        <div class="container">
            <div class="header">
                <h1><i class="fas fa-question-circle"></i> Post-Care</h1>
                <p>Question 5 of 5</p>
            </div>
            <div class="content">
                <div class="card mb-6 border-l-4 border-green-500">
                    <h3 class="font-bold text-lg mb-2"><i class="fas fa-pills mr-2"></i> Question</h3>
                    <p class="text-gray-700">When should antiplatelet or anticoagulant therapy be started after
                        administering IV thrombolysis?</p>
                </div>
                <div class="quiz-option" data-on-click="selectQuizAnswer(this, 0, 5)">
                    <span class="font-bold mr-3">A.</span> Immediately after the infusion finishes
                </div>
                <div class="quiz-option" data-on-click="selectQuizAnswer(this, 1, 5)">
                    <span class="font-bold mr-3">B.</span> At 6 hours post-infusion
                </div>
                <div class="quiz-option" data-on-click="selectQuizAnswer(this, 2, 5)">
                    <span class="font-bold mr-3">C.</span> After 24 hours AND a follow-up CT showing no bleed
                </div>
                <div class="quiz-option" data-on-click="selectQuizAnswer(this, 3, 5)">
                    <span class="font-bold mr-3">D.</span> Never start antiplatelets
                </div>

                <div id="quizExplanation5" class="quiz-explanation" style="display: none;">
                    <h4 class="font-bold text-green-700 mb-2"><i class="fas fa-check-circle"></i> Correct!</h4>
                    <p>You must wait <strong>at least 24 hours</strong> and confirm absence of intracranial hemorrhage
                        on follow-up imaging before starting aspirin, clopidogrel, or anticoagulants.</p>
                </div>
                <div class="nav-buttons">
                    <button class="btn btn-secondary" data-on-click="prevSlide()"><i class="fas fa-arrow-left"></i>
                        Previous</button>
                    <button class="btn btn-primary" id="nextBtn5" data-on-click="showSlide(27)"
                        style="display: none;">Complete
                        Course <i class="fas fa-trophy"></i></button>
                </div>
            </div>
        </div>
    </div>

    <!-- Slide 27: References & Completion -->
    <!-- Slide 27: Completion -->
    <div class="slide" id="slide27">
        <div class="container">
            <div class="header">
                <h1>Course Completed!</h1>
                <p>Stroke Management - References & Final Assessment</p>
            </div>
            <div class="content">
                <h2 class="section-title">Key Guidelines and Studies</h2>
                <div class="grid grid-cols-2 gap-6 mb-8">
                    <div class="bg-blue-50 p-4 rounded-lg">
                        <h4 class="font-bold text-blue-800">Stroke Guidelines</h4>
                        <ul class="space-y-1 text-sm">
                            <li>• AHA/ASA Acute Ischemic Stroke Guideline (2026)</li>
                            <li>• ACEP Thrombolytics for Acute Ischemic Stroke Policy (2024)</li>
                            <li>• AHA/ASA Spontaneous ICH Guideline (2022)</li>
                        </ul>
                    </div>
                    <div class="bg-green-50 p-4 rounded-lg">
                        <h4 class="font-bold text-green-800">Critical Protocols</h4>
                        <ul class="space-y-1 text-sm">
                            <li>• BE-FAST Rapid Assessment</li>
                            <li>• Alteplase/Tenecteplase Window (&lt;4.5h)</li>
                            <li>• EVT pathways, including select 24h and basilar cases</li>
                        </ul>
                    </div>
                </div>

                <div class="icon-container mb-8">
                    <div class="icon-card">
                        <i class="fas fa-book-medical text-blue-500"></i>
                        <h3 class="font-bold text-xl mb-2">AHA/ASA 2026 AIS Guideline</h3>
                        <p>Early management, reperfusion, BP, and EVT updates</p>
                    </div>
                    <div class="icon-card">
                        <i class="fas fa-stethoscope text-green-500"></i>
                        <h3 class="font-bold text-xl mb-2">ACEP 2024 Policy</h3>
                        <p>ED thrombolysis decisions and bridge-to-thrombectomy care</p>
                    </div>
                    <div class="icon-card">
                        <i class="fas fa-brain text-purple-500"></i>
                        <h3 class="font-bold text-xl mb-2">AHA/ASA 2022 ICH Guideline</h3>
                        <p>Hemorrhage BP targets, reversal, and early supportive care</p>
                    </div>
                </div>

                <div class="text-center">
                    <div class="bg-green-50 p-8 rounded-lg mb-6">
                        <i class="fas fa-trophy text-6xl text-green-600 mb-4"></i>
                        <h2 class="text-2xl font-bold text-green-800 mb-2">Congratulations!</h2>
                        <p class="text-lg text-green-700">You have successfully completed the Acute Stroke Management
                            course.</p>
                    </div>
                    <button class="btn js-complete-btn" data-on-click="handleCourseCompletion()">Complete Course</button>
                </div>
                <div class="text-center mt-8 text-sm text-gray-500">
                        <p>This course is based on current evidence-based stroke guidelines and emergency medicine best practices current as of 2026.</p>
                </div>
                <div class="nav-buttons">
                    <button class="btn btn-secondary" data-on-click="prevSlide()"><i class="fas fa-arrow-left"></i>
                        Previous</button>
                    <button class="btn" data-on-click="showSlide(1)">Restart Course <i class="fas fa-redo"></i></button>
                </div>
            </div>
        </div>
    </div>

    <!-- Fixed Buttons -->

    <script nonce="<?php echo $cspNonce; ?>">
        const COURSE_YEAR = '<?php echo date("Y"); ?>';
        const CURRENT_COURSE_ID = <?php echo $courseId; ?>;
        // Instant theme application
        (function () {
            const savedTheme = localStorage.getItem('theme');
            if (savedTheme === 'dark') {
                document.documentElement.classList.add('dark-mode');
            }
        })();
        const CSRF_TOKEN = '<?php echo $_SESSION['csrf_token'] ?? ''; ?>';

        let currentSlide = 1;
        const totalSlides = 27;

        function selectQuizAnswer(element, selectedIndex, questionNumber) {
            const options = element.parentNode.querySelectorAll('.quiz-option');
            const correctAnswers = [0, 2, 0, 1, 2]; // Correct answers (0-indexed): A, C, A, B, C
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
        });


    </script>
</body>

</html>
