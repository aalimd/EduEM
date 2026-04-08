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
$courseTitle = 'Jaundice';
$courseSubtitle = 'Clinical Assessment & Management';
$courseId = (int) ($course_id ?? 0);
$authorName = 'AAliMD';
$courseYear = '2026';

// Initialize CSRF token if needed
if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="<?php echo htmlspecialchars($_SESSION['csrf_token']); ?>">
    <title><?php echo htmlspecialchars($courseTitle); ?></title>
    <!-- Font Awesome 6 -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap"
        rel="stylesheet">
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


        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Inter', sans-serif;
            background: var(--slide-bg);
            min-height: 100vh;
        }

        .progress-bar {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 5px;
            background: var(--gray-200);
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
            background: linear-gradient(135deg, var(--primary) 0%, var(--secondary) 100%);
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
            align-items: center;
            justify-content: center;
            gap: 0.75rem;
        }

        .header p {
            font-size: clamp(1rem, 3vw, 1.3rem);
            opacity: 0.9;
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

        .card {
            background: var(--card-bg);
            border-radius: 12px;
            padding: 1.25rem;
            margin-bottom: 1rem;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.05);
            border: 1px solid var(--card-border);
        }

        .highlight-box {
            background: linear-gradient(135deg, #fef3c7 0%, #fef9c3 100%);
            border-left: 4px solid var(--primary);
            padding: 1rem;
            border-radius: 8px;
            margin: 1rem 0;
        }

        .highlight-box.success {
            background: linear-gradient(135deg, #d1fae5 0%, #ecfdf5 100%);
            border-left-color: var(--success);
        }

        .highlight-box.warning {
            background: linear-gradient(135deg, #fef3c7 0%, #fffbeb 100%);
            border-left-color: var(--warning);
        }

        .highlight-box.danger {
            background: linear-gradient(135deg, #fee2e2 0%, #fef2f2 100%);
            border-left-color: var(--danger);
        }

        .grid-2 {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
            gap: 1.5rem;
        }

        .grid-3 {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 1.5rem;
        }

        .btn {
            padding: 0.75rem 1.5rem;
            border-radius: 8px;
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
            transform: translateY(-2px);
        }

        .btn-secondary {
            background: var(--gray-600);
            color: white;
        }

        .btn-secondary:hover {
            background: var(--gray-800);
        }

        .nav-buttons {
            display: flex;
            justify-content: space-between;
            margin-top: 2rem;
            flex-wrap: wrap;
            gap: 1rem;
        }

        .quiz-options {
            margin: 1.5rem 0;
        }

        .quiz-option {
            background: white;
            padding: 1rem;
            margin: 0.75rem 0;
            border-radius: 12px;
            cursor: pointer;
            border: 2px solid var(--gray-200);
            display: flex;
            align-items: center;
            gap: 0.75rem;
            transition: all 0.3s ease;
        }

        .quiz-option:hover:not(.disabled) {
            border-color: var(--primary);
            transform: translateX(4px);
        }

        /* Extra interactivity and visual polish */
        .card,
        .icon-card,
        .highlight-box,
        .quiz-option {
            transition: transform 0.25s ease, box-shadow 0.25s ease, border-color 0.25s ease;
        }

        .card:hover,
        .icon-card:hover,
        .quiz-option:hover:not(.disabled) {
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.08);
        }

        .hover-pop:hover {
            transform: translateY(-4px) scale(1.01);
            box-shadow: 0 12px 30px rgba(0, 0, 0, 0.12);
        }

        .chip {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 6px 10px;
            border-radius: 999px;
            font-size: 0.75rem;
            font-weight: 600;
            background: rgba(0, 0, 0, 0.04);
            color: #374151;
        }

        .chip.success {
            background: #ecfdf3;
            color: #15803d;
        }

        .chip.warning {
            background: #fff7ed;
            color: #c2410c;
        }

        .chip.info {
            background: #eef2ff;
            color: #4338ca;
        }

        .chip.danger {
            background: #fef2f2;
            color: #b91c1c;
        }

        @keyframes floaty {
            0% {
                transform: translateY(0);
            }

            50% {
                transform: translateY(-4px);
            }

            100% {
                transform: translateY(0);
            }
        }

        .floaty {
            animation: floaty 3s ease-in-out infinite;
        }

        .quiz-option.correct {
            background: linear-gradient(135deg, #d1fae5 0%, #a7f3d0 100%);
            border-color: #10b981;
            transform: scale(1.02);
            box-shadow: 0 4px 12px rgba(16, 185, 129, 0.2);
        }

        .quiz-option.correct .option-letter {
            background: #10b981;
            color: white;
            transform: scale(1.1);
            box-shadow: 0 2px 8px rgba(16, 185, 129, 0.3);
        }

        .quiz-option.incorrect {
            background: linear-gradient(135deg, #fee2e2 0%, #fecaca 100%);
            border-color: #ef4444;
            opacity: 0.8;
        }

        .quiz-option.incorrect .option-letter {
            background: #ef4444;
            color: white;
        }

        .quiz-option.selected {
            animation: pulse 0.6s ease-in-out;
        }

        .quiz-option.disabled {
            pointer-events: none;
            opacity: 0.7;
        }

        .quiz-option .option-letter {
            width: 32px;
            height: 32px;
            border-radius: 8px;
            background: var(--gray-100);
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: 700;
            flex-shrink: 0;
        }

        .quiz-explanation {
            display: none;
            margin-top: 1.5rem;
            padding: 1rem;
            background: #fef3c7;
            border-radius: 12px;
            border-left: 4px solid var(--primary);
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
            box-shadow: 0 4px 12px rgba(245, 158, 11, 0.4);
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
            box-shadow: 0 4px 12px rgba(245, 158, 11, 0.4);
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
            box-shadow: 0 4px 12px rgba(245, 158, 11, 0.4);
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

        .complete-btn:hover {
            background: linear-gradient(135deg, #059669, #047857);
            box-shadow: 0 12px 35px rgba(16, 185, 129, 0.6), 0 6px 15px rgba(0, 0, 0, 0.3);
            transform: translateX(-50%) translateY(-2px);
        }

        .complete-btn:disabled {
            background: linear-gradient(135deg, #6b7280, #4b5563);
            cursor: not-allowed;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.2);
            opacity: 0.7;
            transform: translateX(-50%);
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


        .icon-card {
            background: var(--card-bg);
            border-radius: 12px;
            padding: 1.5rem;
            text-align: center;
            transition: transform 0.3s ease, box-shadow 0.3s ease, border-color 0.3s ease;
            cursor: pointer;
            border: 1px solid var(--card-border);
            margin-bottom: 1rem;
        }

        .icon-card:hover {
            box-shadow: 0 12px 24px rgba(245, 158, 11, 0.15);
            border-color: var(--primary);
            transform: translateY(-2px);
        }

        .icon-card i {
            transition: color 0.3s ease;
        }

        .icon-card:hover i {
            color: var(--secondary);
        }

        @media (max-width: 768px) {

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

            .slide {
                padding: 1rem 0.5rem;
            }

            .grid-2,
            .grid-3,
            .icon-container {
                grid-template-columns: 1fr;
            }

            .nav-buttons,
            .flex.justify-between {
                flex-direction: column;
                gap: 1rem;
            }

            .btn,
            .btn-secondary,
            .btn-primary {
                width: 100%;
                justify-content: center;
                min-height: 48px;
                padding: 12px 16px;
                touch-action: manipulation;
            }

            .icon-card {
                padding: 16px;
                min-height: 120px;
                display: flex;
                flex-direction: column;
                justify-content: center;
                align-items: center;
                touch-action: manipulation;
            }

            a {
                min-height: 44px;
                min-width: 44px;
                touch-action: manipulation;
            }

            .home-btn {
                width: 60px;
                height: 60px;
            }

            .complete-btn span {
                display: none;
            }
        }
    </style>
    <link rel="stylesheet" href="../../css/tailwind.min.css">
    <link rel="stylesheet" href="../../css/style.css">
    <link rel="stylesheet" href="../../css/course_style.css">

    <script nonce="<?php echo $cspNonce; ?>" src="../../assets/course_event_runtime.js?v=2" defer></script>
</head>

<body data-on-contextmenu="return false;" data-on-dragstart="return false;" data-on-selectstart="return false;">
    <div class="progress-bar">
        <div class="progress-fill" id="progress-fill"></div>
    </div>
    <!-- Slide 1: Title -->
    
    <!-- Theme Toggle -->

    <div class="slide active" id="slide1">
        <div class="container">
            <div class="header">
                <h1><i class="fas fa-tint"></i><?php echo htmlspecialchars($courseTitle); ?></h1>
                <p><?php echo htmlspecialchars($courseSubtitle); ?> | <?php echo $courseYear; ?> Edition</p>
            </div>
            <div class="content">
                <div class="highlight-box bg-gradient-to-r from-amber-50 to-yellow-50 border-l-amber-400">
                    <div class="flex items-center justify-center gap-4 mb-4">
                        <div class="bg-amber-100 rounded-full p-3">
                            <i class="fas fa-tint text-amber-600 text-2xl"></i>
                        </div>
                        <div class="text-center">
                            <p class="text-amber-800 font-semibold">Yellow discoloration of skin, sclera, and mucous
                                membranes</p>
                            <p class="text-amber-600 text-sm">due to elevated bilirubin (> 2.5-3 mg/dL)</p>
                        </div>
                    </div>
                    <div class="grid grid-cols-3 gap-4 text-center">
                        <div class="bg-amber-200 rounded-lg p-3">
                            <i class="fas fa-eye text-amber-700 text-xl mb-2"></i>
                            <p class="text-xs font-medium">Scleral Icterus</p>
                        </div>
                        <div class="bg-amber-200 rounded-lg p-3">
                            <i class="fas fa-hand-paper text-amber-700 text-xl mb-2"></i>
                            <p class="text-xs font-medium">Skin Changes</p>
                        </div>
                        <div class="bg-amber-200 rounded-lg p-3">
                            <i class="fas fa-tooth text-amber-700 text-xl mb-2"></i>
                            <p class="text-xs font-medium">Mucous Membranes</p>
                        </div>
                    </div>
                </div>
                <div class="grid-3">
                    <div class="icon-card hover-pop floaty" data-on-click="showSlide(3)"><i
                            class="fas fa-microscope text-amber-500 text-3xl mb-3"></i>
                        <h3 class="font-bold">Pathophysiology</h3>
                        <p class="text-sm text-gray-600">Bilirubin metabolism</p>
                    </div>
                    <div class="icon-card hover-pop floaty" data-on-click="showSlide(8)"><i
                            class="fas fa-search text-amber-500 text-3xl mb-3"></i>
                        <h3 class="font-bold">Diagnosis</h3>
                        <p class="text-sm text-gray-600">Clinical & laboratory</p>
                    </div>
                    <div class="icon-card hover-pop floaty" data-on-click="showSlide(13)"><i
                            class="fas fa-hospital text-amber-500 text-3xl mb-3"></i>
                        <h3 class="font-bold">Management</h3>
                        <p class="text-sm text-gray-600">Cause-specific treatment</p>
                    </div>
                </div>
                <div class="nav-buttons">
                    <div></div><button class="btn btn-primary" data-on-click="nextSlide()">Start Learning <i
                            class="fas fa-arrow-right"></i></button>
                </div>
            </div>
        </div>
    </div>
    <!-- Slide 2: Objectives -->
    <div class="slide" id="slide2">
        <div class="container">
            <div class="header">
                <h1><i class="fas fa-bullseye"></i>Learning Objectives</h1>
                <p>What You'll Learn</p>
            </div>
            <div class="content">
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-6">
                    <div
                        class="bg-gradient-to-br from-amber-50 to-orange-50 p-6 rounded-xl border-l-4 border-amber-400">
                        <div class="flex items-center gap-3 mb-3">
                            <div
                                class="bg-amber-500 text-white rounded-full w-10 h-10 flex items-center justify-center">
                                <i class="fas fa-brain"></i>
                            </div>
                            <h3 class="font-bold text-amber-800">Knowledge</h3>
                        </div>
                        <ul class="space-y-2 text-sm">
                            <li class="flex items-start gap-2">
                                <i class="fas fa-check text-amber-600 mt-0.5"></i>
                                <span>Bilirubin metabolism pathways</span>
                            </li>
                            <li class="flex items-start gap-2">
                                <i class="fas fa-check text-amber-600 mt-0.5"></i>
                                <span>Types of jaundice classification</span>
                            </li>
                            <li class="flex items-start gap-2">
                                <i class="fas fa-check text-amber-600 mt-0.5"></i>
                                <span>LFT interpretation patterns</span>
                            </li>
                        </ul>
                    </div>
                    <div class="bg-gradient-to-br from-blue-50 to-indigo-50 p-6 rounded-xl border-l-4 border-blue-400">
                        <div class="flex items-center gap-3 mb-3">
                            <div class="bg-blue-500 text-white rounded-full w-10 h-10 flex items-center justify-center">
                                <i class="fas fa-tools"></i>
                            </div>
                            <h3 class="font-bold text-blue-800">Skills</h3>
                        </div>
                        <ul class="space-y-2 text-sm">
                            <li class="flex items-start gap-2">
                                <i class="fas fa-check text-blue-600 mt-0.5"></i>
                                <span>Differential diagnosis</span>
                            </li>
                            <li class="flex items-start gap-2">
                                <i class="fas fa-check text-blue-600 mt-0.5"></i>
                                <span>Imaging selection</span>
                            </li>
                            <li class="flex items-start gap-2">
                                <i class="fas fa-check text-blue-600 mt-0.5"></i>
                                <span>Emergency recognition</span>
                            </li>
                        </ul>
                    </div>
                </div>
                <div class="bg-gradient-to-r from-green-50 to-emerald-50 p-6 rounded-xl border border-green-200">
                    <div class="flex items-center gap-3 mb-4">
                        <div class="bg-green-500 text-white rounded-full w-12 h-12 flex items-center justify-center">
                            <i class="fas fa-target text-xl"></i>
                        </div>
                        <div>
                            <h3 class="font-bold text-green-800 text-lg">Master Emergency Jaundice Management</h3>
                            <p class="text-green-700">From pathophysiology to life-saving interventions</p>
                        </div>
                    </div>
                </div>
                <div class="nav-buttons"><button class="btn btn-secondary" data-on-click="prevSlide()"><i
                            class="fas fa-arrow-left"></i>Previous</button><button class="btn btn-primary"
                        data-on-click="nextSlide()">Continue <i class="fas fa-arrow-right"></i></button></div>
            </div>
        </div>
    </div>
    <!-- Slide 3: Bilirubin Metabolism -->
    <div class="slide" id="slide3">
        <div class="container">
            <div class="header">
                <h1><i class="fas fa-sync-alt"></i>Bilirubin Metabolism</h1>
                <p>Understanding the Pathway</p>
            </div>
            <div class="content">
                <!-- Interactive Bilirubin Pathway -->
                <div class="bg-gradient-to-br from-amber-50 to-yellow-50 p-6 rounded-xl mb-6 border border-amber-200">
                    <div class="text-center mb-6">
                        <h3 class="font-bold text-amber-800 text-lg mb-2">Bilirubin Metabolism Pathway</h3>
                        <p class="text-amber-700">Click on each step to learn more</p>
                    </div>
                    <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
                        <div class="bg-white p-4 rounded-lg shadow-md hover:shadow-lg transition-all duration-300 cursor-pointer border-l-4 border-red-400"
                            data-on-click="showBilirubinDetail('rbc')">
                            <div class="text-center">
                                <div
                                    class="bg-red-500 text-white rounded-full w-12 h-12 flex items-center justify-center mx-auto mb-3">
                                    <i class="fas fa-tint"></i>
                                </div>
                                <h4 class="font-bold text-red-700 text-sm">1. RBC Breakdown</h4>
                                <p class="text-xs text-gray-600 mt-2">Hemoglobin → Unconjugated Bilirubin</p>
                            </div>
                        </div>
                        <div class="bg-white p-4 rounded-lg shadow-md hover:shadow-lg transition-all duration-300 cursor-pointer border-l-4 border-amber-400"
                            data-on-click="showBilirubinDetail('liver')">
                            <div class="text-center">
                                <div
                                    class="bg-amber-500 text-white rounded-full w-12 h-12 flex items-center justify-center mx-auto mb-3">
                                    <i class="fas fa-liver"></i>
                                </div>
                                <h4 class="font-bold text-amber-700 text-sm">2. Liver Conjugation</h4>
                                <p class="text-xs text-gray-600 mt-2">UGT1A1 enzyme → Conjugated Bilirubin</p>
                            </div>
                        </div>
                        <div class="bg-white p-4 rounded-lg shadow-md hover:shadow-lg transition-all duration-300 cursor-pointer border-l-4 border-green-400"
                            data-on-click="showBilirubinDetail('bile')">
                            <div class="text-center">
                                <div
                                    class="bg-green-500 text-white rounded-full w-12 h-12 flex items-center justify-center mx-auto mb-3">
                                    <i class="fas fa-route"></i>
                                </div>
                                <h4 class="font-bold text-green-700 text-sm">3. Bile Excretion</h4>
                                <p class="text-xs text-gray-600 mt-2">Gallbladder storage → Intestinal excretion</p>
                            </div>
                        </div>
                        <div class="bg-white p-4 rounded-lg shadow-md hover:shadow-lg transition-all duration-300 cursor-pointer border-l-4 border-blue-400"
                            data-on-click="showBilirubinDetail('elimination')">
                            <div class="text-center">
                                <div
                                    class="bg-blue-500 text-white rounded-full w-12 h-12 flex items-center justify-center mx-auto mb-3">
                                    <i class="fas fa-recycle"></i>
                                </div>
                                <h4 class="font-bold text-blue-700 text-sm">4. Elimination</h4>
                                <p class="text-xs text-gray-600 mt-2">Urobilinogen → Stercobilin (stool)</p>
                            </div>
                        </div>
                    </div>
                    <!-- Detail display area -->
                    <div id="bilirubin-detail" class="mt-6 p-4 bg-white rounded-lg border border-amber-200"
                        style="display: none;">
                        <h4 id="detail-title" class="font-bold text-amber-800 mb-2"></h4>
                        <p id="detail-content" class="text-sm text-gray-700"></p>
                    </div>
                </div>
                <div class="nav-buttons"><button class="btn btn-secondary" data-on-click="prevSlide()"><i
                            class="fas fa-arrow-left"></i>Previous</button><button class="btn btn-primary"
                        data-on-click="nextSlide()">Continue <i class="fas fa-arrow-right"></i></button></div>
            </div>
        </div>
    </div>
    <!-- Slide 4: Types of Jaundice -->
    <div class="slide" id="slide4">
        <div class="container">
            <div class="header">
                <h1><i class="fas fa-sitemap"></i>Classification</h1>
                <p>Three Main Categories</p>
            </div>
            <div class="content">
                <div class="grid-3">
                    <div class="card border-t-4 border-red-500 bg-gradient-to-br from-red-50 to-rose-50">
                        <h3 class="font-bold text-red-700 text-lg mb-2"><i class="fas fa-tint mr-2"></i>Pre-Hepatic</h3>
                        <p class="text-sm text-gray-600 mb-2"><strong>↑ Unconjugated (Indirect)</strong>
                        </p>
                        <ul class="text-xs space-y-1 text-gray-600">
                            <li>• Hemolysis</li>
                            <li>• Ineffective erythropoiesis</li>
                            <li>• Large hematoma resorption</li>
                        </ul>
                    </div>
                    <div class="card border-t-4 border-amber-500 bg-gradient-to-br from-amber-50 to-yellow-50">
                        <h3 class="font-bold text-amber-700 text-lg mb-2"><i class="fas fa-liver mr-2"></i>Hepatic</h3>
                        <p class="text-sm text-gray-600 mb-2"><strong>↑ Both types</strong></p>
                        <ul class="text-xs space-y-1 text-gray-600">
                            <li>• Hepatitis (viral, alcoholic, drug)</li>
                            <li>• Cirrhosis</li>
                            <li>• Gilbert/Crigler-Najjar</li>
                        </ul>
                    </div>
                    <div class="card border-t-4 border-green-500 bg-gradient-to-br from-green-50 to-emerald-50">
                        <h3 class="font-bold text-green-700 text-lg mb-2"><i class="fas fa-ban mr-2"></i>Post-Hepatic
                        </h3>
                        <p class="text-sm text-gray-600 mb-2"><strong>↑ Conjugated (Direct)</strong></p>
                        <ul class="text-xs space-y-1 text-gray-600">
                            <li>• Choledocholithiasis</li>
                            <li>• Pancreatic head mass</li>
                            <li>• Cholangiocarcinoma</li>
                        </ul>
                    </div>
                </div>
                <div class="highlight-box warning mt-4">
                    <p><strong>Clinical Pearl:</strong>Direct bilirubin &gt;
                        50% of total=Conjugated hyperbilirubinemia (hepatic or post-hepatic)</p>
                </div>
                <div class="nav-buttons"><button class="btn btn-secondary" data-on-click="prevSlide()"><i
                            class="fas fa-arrow-left"></i>Previous</button><button class="btn btn-primary"
                        data-on-click="nextSlide()">Continue <i class="fas fa-arrow-right"></i></button></div>
            </div>
        </div>
    </div>
    <!-- Slide 5: Pre-Hepatic Causes -->
    <div class="slide" id="slide5">
        <div class="container">
            <div class="header">
                <h1><i class="fas fa-tint"></i>Pre-Hepatic Jaundice</h1>
                <p>Hemolytic Causes</p>
            </div>
            <div class="content">
                <div class="highlight-box">
                    <p><strong>Key Feature:</strong>↑ Unconjugated bilirubin,
                        ↑ LDH,
                        ↓ Haptoglobin,
                        ↑ Reticulocytes,
                        Normal LFTs</p>
                </div>
                <div class="grid-2">
                    <div class="card">
                        <h3 class="font-bold text-red-600 mb-2"><i class="fas fa-dna mr-2"></i>Inherited</h3>
                        <ul class="space-y-1 text-sm">
                            <li class="flex items-center gap-2"><i class="fas fa-circle text-red-400 text-xs"></i>Sickle
                                Cell
                                Disease</li>
                            <li class="flex items-center gap-2"><i
                                    class="fas fa-circle text-red-400 text-xs"></i>Thalassemia</li>
                            <li class="flex items-center gap-2"><i class="fas fa-circle text-red-400 text-xs"></i>G6PD
                                Deficiency
                            </li>
                            <li class="flex items-center gap-2"><i
                                    class="fas fa-circle text-red-400 text-xs"></i>Hereditary
                                Spherocytosis</li>
                        </ul>
                    </div>
                    <div class="card">
                        <h3 class="font-bold text-blue-600 mb-2"><i class="fas fa-virus mr-2"></i>Acquired</h3>
                        <ul class="space-y-1 text-sm">
                            <li class="flex items-center gap-2"><i
                                    class="fas fa-circle text-blue-400 text-xs"></i>Autoimmune
                                hemolytic anemia</li>
                            <li class="flex items-center gap-2"><i
                                    class="fas fa-circle text-blue-400 text-xs"></i>Transfusion
                                reactions</li>
                            <li class="flex items-center gap-2"><i
                                    class="fas fa-circle text-blue-400 text-xs"></i>Malaria</li>
                            <li class="flex items-center gap-2"><i class="fas fa-circle text-blue-400 text-xs"></i>DIC,
                                TTP/HUS</li>
                        </ul>
                    </div>
                </div>
                <div class="nav-buttons"><button class="btn btn-secondary" data-on-click="prevSlide()"><i
                            class="fas fa-arrow-left"></i>Previous</button><button class="btn btn-primary"
                        data-on-click="nextSlide()">Continue <i class="fas fa-arrow-right"></i></button></div>
            </div>
        </div>
    </div>
    <!-- Slide 6: Hepatic Causes -->
    <div class="slide" id="slide6">
        <div class="container">
            <div class="header">
                <h1><i class="fas fa-liver"></i>Hepatic Jaundice</h1>
                <p>Hepatocellular Causes</p>
            </div>
            <div class="content">
                <div class="highlight-box">
                    <p><strong>Key Feature:</strong>↑ Both conjugated & unconjugated bilirubin,
                        ↑↑ AST/ALT (hepatocellular pattern)</p>
                </div>
                <div class="grid-2">
                    <div class="card border-l-4 border-purple-500">
                        <h3 class="font-bold text-purple-700 mb-2"><i class="fas fa-virus mr-2"></i>Infectious</h3>
                        <ul class="space-y-1 text-sm text-gray-700">
                            <li>• Viral Hepatitis (A, B, C, D, E)</li>
                            <li>• EBV,
                                CMV</li>
                            <li>• Leptospirosis</li>
                        </ul>
                    </div>
                    <div class="card border-l-4 border-red-500">
                        <h3 class="font-bold text-red-700 mb-2"><i class="fas fa-pills mr-2"></i>Toxic</h3>
                        <ul class="space-y-1 text-sm text-gray-700">
                            <li>• Alcohol</li>
                            <li>• Acetaminophen overdose</li>
                            <li>• Drug-induced (INH, statins)</li>
                        </ul>
                    </div>
                    <div class="card border-l-4 border-amber-500">
                        <h3 class="font-bold text-amber-700 mb-2"><i class="fas fa-dna mr-2"></i>Genetic</h3>
                        <ul class="space-y-1 text-sm text-gray-700">
                            <li>• Gilbert Syndrome (benign)</li>
                            <li>• Wilson's Disease</li>
                            <li>• Hemochromatosis</li>
                        </ul>
                    </div>
                    <div class="card border-l-4 border-gray-500">
                        <h3 class="font-bold text-gray-700 mb-2"><i class="fas fa-clock mr-2"></i>Other</h3>
                        <ul class="space-y-1 text-sm text-gray-700">
                            <li>• Autoimmune hepatitis</li>
                            <li>• Ischemic hepatitis</li>
                            <li>• Pregnancy-related (HELLP)</li>
                        </ul>
                    </div>
                </div>
                <div class="nav-buttons"><button class="btn btn-secondary" data-on-click="prevSlide()"><i
                            class="fas fa-arrow-left"></i>Previous</button><button class="btn btn-primary"
                        data-on-click="nextSlide()">Continue <i class="fas fa-arrow-right"></i></button></div>
            </div>
        </div>
    </div>
    <!-- Slide 7: Post-Hepatic Causes -->
    <div class="slide" id="slide7">
        <div class="container">
            <div class="header">
                <h1><i class="fas fa-ban"></i>Post-Hepatic Jaundice</h1>
                <p>Obstructive / Cholestatic</p>
            </div>
            <div class="content">
                <div class="highlight-box danger">
                    <p><strong>Key Feature:</strong>↑ Conjugated bilirubin,
                        ↑↑ ALP/GGT (cholestatic pattern),
                        Pale stools,
                        Dark urine</p>
                </div>
                <div class="grid-3">
                    <div class="card border-l-4 border-blue-600 bg-gradient-to-br from-blue-50 to-cyan-50">
                        <div class="flex items-center gap-3 mb-3">
                            <div class="bg-blue-600 text-white rounded-full w-10 h-10 flex items-center justify-center">
                                <i class="fas fa-hand-paper"></i>
                            </div>
                            <h3 class="font-bold text-blue-800">Acute Cholecystitis</h3>
                        </div>
                        <p class="text-sm text-gray-700">GB inflammation causing CBD edema/obstruction. RUQ pain, fever,
                            Murphy's sign (inspiratory arrest on palpation). Can cause jaundice if CBD compressed.</p>
                    </div>
                    <div class="card border-l-4 border-green-600 bg-gradient-to-br from-green-50 to-emerald-50">
                        <div class="flex items-center gap-3 mb-3">
                            <div
                                class="bg-green-600 text-white rounded-full w-10 h-10 flex items-center justify-center">
                                <i class="fas fa-stone"></i>
                            </div>
                            <h3 class="font-bold text-green-800">Choledocholithiasis</h3>
                        </div>
                        <p class="text-sm text-gray-700">Most common cause. CBD stone
                            causing obstruction. Pain,
                            jaundice,
                            ± fever (Charcot's triad).
                            <strong>Reynold's pentad:</strong> Charcot's triad + hypotension + altered mental status
                            (severe cholangitis).
                        </p>
                    </div>
                    <div class="card border-l-4 border-red-600 bg-gradient-to-br from-red-50 to-rose-50">
                        <div class="flex items-center gap-3 mb-3">
                            <div class="bg-red-600 text-white rounded-full w-10 h-10 flex items-center justify-center">
                                <i class="fas fa-disease"></i>
                            </div>
                            <h3 class="font-bold text-red-800">Malignancy</h3>
                        </div>
                        <p class="text-sm text-gray-700">Pancreatic head cancer (painless
                            jaundice), Cholangiocarcinoma,
                            Ampullary carcinoma.</p>
                    </div>
                </div>
                <div class="card mt-4 border-l-4 border-amber-500">
                    <h3 class="font-bold text-amber-700 mb-2"><i
                            class="fas fa-exclamation-triangle mr-2"></i>Courvoisier's Sign
                    </h3>
                    <p class="text-sm text-gray-700">Palpable, non-tender gallbladder +
                        painless jaundice=<strong class="text-red-600">Suspect
                            malignancy</strong> (NOT stones)</p>
                </div>
                <div class="nav-buttons"> <button class="btn btn-secondary" data-on-click="prevSlide()"><i
                            class="fas fa-arrow-left"></i>
                        Previous</button> <button class="btn btn-primary" data-on-click="nextSlide()">Continue <i
                            class="fas fa-arrow-right"></i></button> </div>
            </div>
        </div>
    </div>
    <!-- Slide 8: History & Physical -->
    <div class="slide" id="slide8">
        <div class="container">
            <div class="header">
                <h1><i class="fas fa-notes-medical"></i> Clinical Assessment</h1>
                <p>History & Physical Exam</p>
            </div>
            <div class="content">
                <div class="grid-2">
                    <div class="card border-t-4 border-blue-500">
                        <h3 class="font-bold text-blue-700 mb-3"><i class="fas fa-clipboard-list mr-2"></i>Key History
                        </h3>
                        <ul class="space-y-2 text-sm">
                            <li class="flex items-start gap-2"><i
                                    class="fas fa-clock text-blue-400"></i><span><strong>Onset:</strong>
                                    Acute vs gradual</span></li>
                            <li class="flex items-start gap-2"><i
                                    class="fas fa-pills text-blue-400"></i><span><strong>Medications:</strong>
                                    Acetaminophen, antibiotics</span></li>
                            <li class="flex items-start gap-2"><i
                                    class="fas fa-wine-glass text-blue-400"></i><span><strong>Alcohol:</strong>
                                    Amount,
                                    duration</span></li>
                            <li class="flex items-start gap-2"><i
                                    class="fas fa-syringe text-blue-400"></i><span><strong>Risk
                                        factors:</strong> IVDU,
                                    transfusions, travel</span></li>
                            <li class="flex items-start gap-2"><i
                                    class="fas fa-toilet text-blue-400"></i><span><strong>Stool/Urine:</strong>
                                    Pale stool? Dark urine?</span></li>
                        </ul>
                    </div>
                    <div class="card border-t-4 border-green-500">
                        <h3 class="font-bold text-green-700 mb-3"><i class="fas fa-stethoscope mr-2"></i>Physical Exam
                        </h3>
                        <ul class="space-y-2 text-sm">
                            <li class="flex items-start gap-2"><i
                                    class="fas fa-eye text-green-400"></i><span><strong>Scleral
                                        icterus:</strong> Best in natural light</span>
                            </li>
                            <li class="flex items-start gap-2"><i
                                    class="fas fa-hand-paper text-green-400"></i><span><strong>Stigmata:</strong>
                                    Spider angiomata, palmar erythema</span></li>
                            <li class="flex items-start gap-2"><i
                                    class="fas fa-user text-green-400"></i><span><strong>Liver:</strong>
                                    Hepatomegaly? Tenderness?</span></li>
                            <li class="flex items-start gap-2"><i
                                    class="fas fa-square text-green-400"></i><span><strong>Spleen:</strong>
                                    Splenomegaly (hemolysis)</span></li>
                            <li class="flex items-start gap-2"><i
                                    class="fas fa-brain text-green-400"></i><span><strong>Mental
                                        status:</strong> Encephalopathy?</span></li>
                        </ul>
                    </div>
                </div>
                <div class="nav-buttons"> <button class="btn btn-secondary" data-on-click="prevSlide()"><i
                            class="fas fa-arrow-left"></i>
                        Previous</button> <button class="btn btn-primary" data-on-click="nextSlide()">Continue <i
                            class="fas fa-arrow-right"></i></button> </div>
            </div>
        </div>
    </div>
    <!-- Slide 9: Laboratory Tests -->
    <div class="slide" id="slide9">
        <div class="container">
            <div class="header">
                <h1><i class="fas fa-vials"></i> Laboratory Workup</h1>
                <p>Initial Tests</p>
            </div>
            <div class="content">
                <div class="grid-2">
                    <div class="card border-l-4 border-amber-500">
                        <h3 class="font-bold text-amber-700 mb-2"><i class="fas fa-flask mr-2"></i>Bilirubin</h3>
                        <ul class="text-sm space-y-1">
                            <li>• <strong>Total Bilirubin:</strong> Normal &lt; 1.2
                                mg/dL</li>
                            <li>• <strong>Direct (Conjugated):</strong> Normal &lt;
                                0.3 mg/dL</li>
                            <li>• <strong>Indirect Bilirubin:</strong> Calculated (Total - Direct); elevated in
                                pre-hepatic jaundice</li>
                        </ul>
                    </div>
                    <div class="card border-l-4 border-red-500">
                        <h3 class="font-bold text-red-700 mb-2"><i class="fas fa-heartbeat mr-2"></i>Liver Enzymes</h3>
                        <ul class="text-sm space-y-1">
                            <li>• <strong>AST/ALT:</strong> Hepatocellular injury
                            </li>
                            <li>• <strong>ALP/GGT:</strong> Cholestasis pattern</li>
                            <li>• <strong>AST:ALT &gt; 2:1:</strong> Alcoholic liver
                                disease</li>
                        </ul>
                    </div>
                    <div class="card border-l-4 border-purple-500">
                        <h3 class="font-bold text-purple-700 mb-2"><i class="fas fa-tint mr-2"></i>Synthetic Function
                        </h3>
                        <ul class="text-sm space-y-1">
                            <li>• <strong>PT/INR:</strong> Coagulation factors</li>
                            <li>• <strong>Albumin:</strong> Chronic liver function
                            </li>
                        </ul>
                    </div>
                    <div class="card border-l-4 border-blue-500">
                        <h3 class="font-bold text-blue-700 mb-2"><i class="fas fa-search mr-2"></i>Additional</h3>
                        <ul class="text-sm space-y-1">
                            <li>• CBC with smear (hemolysis)</li>
                            <li>• Reticulocyte count, LDH, Haptoglobin</li>
                            <li>• Hepatitis panel if indicated</li>
                        </ul>
                    </div>
                </div>
                <div class="nav-buttons"> <button class="btn btn-secondary" data-on-click="prevSlide()"><i
                            class="fas fa-arrow-left"></i>
                        Previous</button> <button class="btn btn-primary" data-on-click="nextSlide()">Continue <i
                            class="fas fa-arrow-right"></i></button> </div>
            </div>
        </div>
    </div>
    <!-- Slide 10: LFT Patterns -->
    <div class="slide" id="slide10">
        <div class="container">
            <div class="header">
                <h1><i class="fas fa-chart-bar"></i> LFT Patterns</h1>
                <p>Interpreting Results</p>
            </div>
            <div class="content">
                <div class="grid-2">
                    <div class="card border-l-4 border-red-500 bg-gradient-to-br from-red-50 to-rose-50">
                        <h3 class="font-bold text-red-700 mb-2"><i class="fas fa-arrow-up mr-2"></i>Hepatocellular
                            Pattern</h3>
                        <p class="text-sm text-gray-700 mb-2"><strong>AST/ALT
                                &gt; &gt; ALP</strong></p>
                        <ul class="text-xs space-y-1 text-gray-600">
                            <li>• Viral hepatitis</li>
                            <li>• Drug/toxin injury</li>
                            <li>• Ischemic hepatitis</li>
                            <li>• Autoimmune hepatitis</li>
                        </ul>
                    </div>
                    <div class="card border-l-4 border-green-500 bg-gradient-to-br from-green-50 to-emerald-50">
                        <h3 class="font-bold text-green-700 mb-2"><i class="fas fa-stop mr-2"></i>Cholestatic Pattern
                        </h3>
                        <p class="text-sm text-gray-700 mb-2"><strong>ALP/GGT
                                &gt; &gt; AST/ALT</strong></p>
                        <ul class="text-xs space-y-1 text-gray-600">
                            <li>• Biliary obstruction</li>
                            <li>• Primary biliary cholangitis</li>
                            <li>• Drug-induced cholestasis</li>
                            <li>• Infiltrative disease</li>
                        </ul>
                    </div>
                </div>
                <div class="highlight-box warning mt-4">
                    <p><strong>R-Factor:</strong> (ALT/ULN) ÷ (ALP/ULN) → &gt;
                        5=hepatocellular, &lt; 2=cholestatic,
                        2-5=mixed</p>
                </div>
                <div class="nav-buttons"> <button class="btn btn-secondary" data-on-click="prevSlide()"><i
                            class="fas fa-arrow-left"></i>
                        Previous</button> <button class="btn btn-primary" data-on-click="nextSlide()">Continue <i
                            class="fas fa-arrow-right"></i></button> </div>
            </div>
        </div>
    </div>
    <!-- Slide 11: Imaging -->
    <div class="slide" id="slide11">
        <div class="container">
            <div class="header">
                <h1><i class="fas fa-x-ray"></i> Imaging Studies</h1>
                <p>When & What to Order</p>
            </div>
            <div class="content">
                <div class="grid-2">
                    <div class="card border-l-4 border-blue-500">
                        <h3 class="font-bold text-blue-700 mb-2"><i class="fas fa-broadcast-tower mr-2"></i>RUQ
                            Ultrasound</h3>
                        <p class="text-sm text-gray-700 mb-2">
                            <strong>First-line imaging for jaundice evaluation</strong>
                        </p>
                        <ul class="text-xs space-y-1 text-gray-600">
                            <li>• Gallbladder: stones, wall thickening (>3mm), pericholecystic fluid</li>
                            <li>• CBD: diameter >6mm (>8mm post-cholecystectomy)</li>
                            <li>• Liver: parenchyma, focal lesions, ductal dilation</li>
                            <li>• Murphy's sign: inspiratory arrest on probe pressure</li>
                        </ul>
                    </div>
                    <div class="card border-l-4 border-orange-500">
                        <h3 class="font-bold text-orange-700 mb-2"><i class="fas fa-radiation mr-2"></i>HIDA Scan</h3>
                        <p class="text-sm text-gray-700 mb-2"><strong>Assess GB function & biliary obstruction</strong>
                        </p>
                        <ul class="text-xs space-y-1 text-gray-600">
                            <li>• GB ejection fraction (&lt;35%=dysfunction)</li>
                            <li>• Biliary obstruction: no liver uptake</li>
                            <li>• Acute cholecystitis: GB not visualized</li>
                            <li>• Sphincter of Oddi dysfunction</li>
                        </ul>
                    </div>
                    <div class="card border-l-4 border-purple-500">
                        <h3 class="font-bold text-purple-700 mb-2"><i class="fas fa-magnet mr-2"></i>MRCP</h3>
                        <p class="text-sm text-gray-700 mb-2"><strong>Gold
                                standard for biliary anatomy</strong></p>
                        <ul class="text-xs space-y-1 text-gray-600">
                            <li>• Non-invasive, no radiation, no contrast needed</li>
                            <li>• CBD stones, strictures, anatomic variants</li>
                            <li>• Primary sclerosing cholangitis</li>
                            <li>• Pre-operative planning</li>
                        </ul>
                    </div>
                    <div class="card border-l-4 border-green-500">
                        <h3 class="font-bold text-green-700 mb-2"><i class="fas fa-procedures mr-2"></i>CT
                            Abdomen</h3>
                        <p class="text-sm text-gray-700 mb-2"><strong>When mass or inflammation suspected</strong></p>
                        <ul class="text-xs space-y-1 text-gray-600">
                            <li>• Pancreatic cancer, cholangiocarcinoma</li>
                            <li>• Liver metastases, abscesses</li>
                            <li>• Acute pancreatitis, diverticulitis</li>
                            <li>• Staging and follow-up of malignancy</li>
                        </ul>
                    </div>
                </div>
                <div class="highlight-box mt-4">
                    <p><strong>ERCP:</strong> Both diagnostic and therapeutic. Gold standard for stone extraction and
                        stent placement in biliary obstruction.</p>
                    <p><strong>Evidence-based note:</strong> According to AASLD guidelines (2023), MRCP is preferred
                        over ERCP for initial diagnosis when therapeutic intervention is not immediately planned.</p>
                </div>
                <div class="nav-buttons"> <button class="btn btn-secondary" data-on-click="prevSlide()"><i
                            class="fas fa-arrow-left"></i> Previous</button>
                    <button class="btn btn-primary" data-on-click="nextSlide()">Continue <i
                            class="fas fa-arrow-right"></i></button>
                </div>
            </div>
        </div>
    </div>
    <!-- Slide 12: Diagnostic Algorithm -->
    <div class="slide" id="slide12">
        <div class="container">
            <div class="header">
                <h1><i class="fas fa-project-diagram"></i> Diagnostic
                    Approach</h1>
                <p>Step-by-Step Algorithm</p>
            </div>
            <div class="content">
                <div class="card bg-gradient-to-r from-amber-50 to-yellow-50 text-center p-4 mb-4">
                    <p class="font-bold text-lg text-amber-800">Step 1:
                        Is bilirubin predominantly Direct or Indirect?
                    </p>
                </div>
                <div class="grid-2">
                    <div class="card border-2 border-red-400">
                        <h3 class="font-bold text-red-600 text-center mb-3">
                            ↑ Indirect (Unconjugated)</h3>
                        <div class="text-sm text-center">
                            <p class="mb-2">Check: CBC, Retic, LDH,
                                Haptoglobin</p>
                            <p class="font-bold text-red-700">→
                                Hemolysis or Gilbert's</p>
                        </div>
                    </div>
                    <div class="card border-2 border-green-400">
                        <h3 class="font-bold text-green-600 text-center mb-3">
                            ↑ Direct (Conjugated)</h3>
                        <div class="text-sm text-center">
                            <p class="mb-2">Check: ALP, AST/ALT pattern
                            </p>
                            <p class="font-bold text-green-700">→
                                Hepatic or Obstructive</p>
                        </div>
                    </div>
                </div>
                <div class="card bg-gradient-to-r from-blue-50 to-indigo-50 text-center p-4 mt-4">
                    <p class="font-bold text-blue-800">Step 2: If
                        conjugated → RUQ Ultrasound</p>
                    <p class="text-sm mt-2">Dilated ducts? → Obstruction
                        → MRCP/ERCP</p>
                </div>
                <div class="nav-buttons"> <button class="btn btn-secondary" data-on-click="prevSlide()"><i
                            class="fas fa-arrow-left"></i>
                        Previous</button> <button class="btn btn-primary" data-on-click="nextSlide()">Continue <i
                            class="fas fa-arrow-right"></i></button>
                </div>
            </div>
        </div>
    </div>
    <!-- Slide 13: Emergencies -->
    <div class="slide" id="slide13">
        <div class="container">
            <div class="header" style="background: linear-gradient(135deg, #dc2626 0%, #b91c1c 100%);">
                <h1><i class="fas fa-exclamation-triangle"></i>
                    Emergencies</h1>
                <p>Urgent Conditions in Jaundice</p>
            </div>
            <div class="content">
                <div class="grid-2">
                    <div class="card border-l-4 border-red-600 bg-gradient-to-br from-red-50 to-rose-50">
                        <h3 class="font-bold text-red-700 mb-2"><i class="fas fa-bacteria mr-2"></i>Ascending
                            Cholangitis</h3>
                        <p class="text-sm text-gray-700 mb-2">
                            <strong>Charcot's Triad:</strong> Fever,
                            RUQ pain,
                            Jaundice
                        </p>
                        <p class="text-sm text-gray-700">
                            <strong>Reynolds' Pentad:</strong> +
                            Altered mental status +
                            Shock
                        </p>
                        <p class="text-xs mt-2 text-red-600">
                            <strong>Rx:</strong> IV Abx + emergent
                            ERCP/biliary drainage
                        </p>
                    </div>
                    <div class="card border-l-4 border-purple-600 bg-gradient-to-br from-purple-50 to-fuchsia-50">
                        <h3 class="font-bold text-purple-700 mb-2">
                            <i class="fas fa-brain mr-2"></i>Acute
                            Liver Failure
                        </h3>
                        <p class="text-sm text-gray-700 mb-2">
                            <strong>Coagulopathy (INR &gt; 1.5) +
                                Encephalopathy</strong>
                        </p>
                        <p class="text-sm text-gray-700">Without
                            pre-existing liver disease</p>
                        <p class="text-xs mt-2 text-purple-600">
                            <strong>Rx:</strong> ICU, NAC if
                            acetaminophen,
                            transplant evaluation
                        </p>
                    </div>
                </div>
                <div class="highlight-box danger mt-4">
                    <p><strong>Kernicterus (Neonates):</strong>
                        Unconjugated bili crosses BBB → brain
                        damage. Treat with phototherapy ± exchange
                        transfusion.</p>
                </div>
                <div class="nav-buttons"> <button class="btn btn-secondary" data-on-click="prevSlide()"><i
                            class="fas fa-arrow-left"></i>
                        Previous</button> <button class="btn btn-primary" data-on-click="nextSlide()">Continue <i
                            class="fas fa-arrow-right"></i></button>
                </div>
            </div>
        </div>
    </div>
    <!-- Slide 14: Gilbert Syndrome -->
    <div class="slide" id="slide14">
        <div class="container">
            <div class="header" style="background: linear-gradient(135deg, #10b981 0%, #059669 100%);">
                <h1><i class="fas fa-smile"></i> Gilbert
                    Syndrome</h1>
                <p>The Benign Cause</p>
            </div>
            <div class="content">
                <div class="highlight-box success">
                    <p><strong>Most common inherited
                            hyperbilirubinemia</strong> -
                        affects 5-10% of population. Completely
                        benign !</p>
                </div>
                <div class="grid-2">
                    <div class="card">
                        <h3 class="font-bold text-green-700 mb-2">
                            <i class="fas fa-check-circle mr-2"></i>Features
                        </h3>
                        <ul class="text-sm space-y-1">
                            <li>• Mild ↑ unconjugated bilirubin
                                (1-4 mg/dL)</li>
                            <li>• Normal LFTs, CBC,
                                reticulocytes</li>
                            <li>• ↓ UGT1A1 enzyme activity</li>
                            <li>• Worsens with
                                fasting/stress/illness</li>
                        </ul>
                    </div>
                    <div class="card">
                        <h3 class="font-bold text-blue-700 mb-2">
                            <i class="fas fa-clipboard-check mr-2"></i>Diagnosis
                        </h3>
                        <ul class="text-sm space-y-1">
                            <li>• Clinical diagnosis of
                                exclusion</li>
                            <li>• Normal liver function</li>
                            <li>• No hemolysis</li>
                            <li>• Genetic testing rarely needed
                            </li>
                        </ul>
                    </div>
                </div>
                <div class="card mt-4 text-center border-2 border-green-400">
                    <p class="font-bold text-green-700"><i class="fas fa-info-circle mr-2"></i>No
                        treatment required. Reassure patient !
                    </p>
                </div>
                <div class="nav-buttons"> <button class="btn btn-secondary" data-on-click="prevSlide()"><i
                            class="fas fa-arrow-left"></i>
                        Previous</button> <button class="btn btn-primary" data-on-click="nextSlide()">Continue <i
                            class="fas fa-arrow-right"></i></button>
                </div>
            </div>
        </div>
    </div>
    <!-- Slide 15: Viral Hepatitis -->
    <div class="slide" id="slide15">
        <div class="container">
            <div class="header">
                <h1><i class="fas fa-virus"></i> Viral
                    Hepatitis</h1>
                <p>Key Differentiating Features</p>
            </div>
            <div class="content">
                <div class="grid-3">
                    <div class="card border-t-4 border-blue-500 text-center">
                        <h3 class="font-bold text-blue-700 mb-2">
                            Hep A</h3>
                        <p class="text-xs text-gray-600">
                            Fecal-oral</p>
                        <p class="text-xs mt-1">
                            <strong>Acute only</strong>
                        </p>
                        <p class="text-xs text-green-600">
                            Self-limited</p>
                    </div>
                    <div class="card border-t-4 border-red-500 text-center">
                        <h3 class="font-bold text-red-700 mb-2">
                            Hep B</h3>
                        <p class="text-xs text-gray-600">
                            Blood/Sexual</p>
                        <p class="text-xs mt-1">
                            <strong>Acute → Chronic</strong>
                        </p>
                        <p class="text-xs text-red-600">HCC
                            risk</p>
                    </div>
                    <div class="card border-t-4 border-purple-500 text-center">
                        <h3 class="font-bold text-purple-700 mb-2">
                            Hep C</h3>
                        <p class="text-xs text-gray-600">
                            Blood (IVDU)</p>
                        <p class="text-xs mt-1">
                            <strong>Usually chronic</strong>
                        </p>
                        <p class="text-xs text-purple-600">
                            Curable with DAAs</p>
                    </div>
                </div>
                <div class="card mt-4">
                    <h3 class="font-bold mb-2"><i class="fas fa-vial mr-2 text-amber-500"></i>Initial
                        Hepatitis Panel </h3>
                    <p class="text-sm">HAV IgM, HBsAg, HBc
                        IgM, HCV Ab → If HCV Ab+, check HCV
                        RNA</p>
                </div>
                <div class="nav-buttons"> <button class="btn btn-secondary" data-on-click="prevSlide()"><i
                            class="fas fa-arrow-left"></i>
                        Previous</button> <button class="btn btn-primary" data-on-click="nextSlide()">Continue <i
                            class="fas fa-arrow-right"></i></button>
                </div>
            </div>
        </div>
    </div>
    <!-- Slide 16: Alcoholic Liver Disease -->
    <div class="slide" id="slide16">
        <div class="container">
            <div class="header">
                <h1><i class="fas fa-wine-glass"></i>
                    Alcoholic Liver Disease</h1>
                <p>Spectrum of Disease</p>
            </div>
            <div class="content">
                <div class="grid-3">
                    <div class="card border-l-4 border-yellow-500">
                        <h3 class="font-bold text-yellow-700 mb-2">
                            Fatty Liver</h3>
                        <p class="text-sm text-gray-600">
                            Reversible with abstinence
                        </p>
                    </div>
                    <div class="card border-l-4 border-orange-500">
                        <h3 class="font-bold text-orange-700 mb-2">
                            Hepatitis</h3>
                        <p class="text-sm text-gray-600">
                            AST:ALT &gt; 2:1 (usually
                            &lt; 300)</p>
                    </div>
                    <div class="card border-l-4 border-red-500">
                        <h3 class="font-bold text-red-700 mb-2">
                            Cirrhosis</h3>
                        <p class="text-sm text-gray-600">
                            Irreversible scarring</p>
                    </div>
                </div>
                <div class="highlight-box warning mt-4">
                    <h4 class="font-bold text-amber-700 mb-2">
                        <i class="fas fa-calculator mr-2"></i>Maddrey
                        Discriminant Function
                    </h4>
                    <p class="text-sm">MDF=4.6 × (PT -
                        control) + Total Bilirubin</p>
                    <p class="text-sm mt-1"><strong>MDF
                            ≥32:</strong> Severe
                        alcoholic hepatitis → Consider
                        corticosteroids</p>
                </div>
                <div class="nav-buttons"> <button class="btn btn-secondary" data-on-click="prevSlide()"><i
                            class="fas fa-arrow-left"></i>
                        Previous</button> <button class="btn btn-primary" data-on-click="nextSlide()">Continue
                        <i class="fas fa-arrow-right"></i></button>
                </div>
            </div>
        </div>
    </div>
    <!-- Slide 17: Drug-Induced Liver Injury -->
    <div class="slide" id="slide17">
        <div class="container">
            <div class="header">
                <h1><i class="fas fa-pills"></i>
                    Drug-Induced Liver Injury</h1>
                <p>DILI</p>
            </div>
            <div class="content">
                <div class="grid-2">
                    <div class="card border-l-4 border-red-500">
                        <h3 class="font-bold text-red-700 mb-2">
                            <i class="fas fa-bolt mr-2"></i>Dose-Dependent
                        </h3>
                        <ul class="text-sm space-y-1">
                            <li>•
                                <strong>Acetaminophen</strong>
                                - most common
                            </li>
                            <li>• Predictable
                                toxicity</li>
                            <li>• NAC is antidote
                                (within 24h)</li>
                        </ul>
                    </div>
                    <div class="card border-l-4 border-purple-500">
                        <h3 class="font-bold text-purple-700 mb-2">
                            <i class="fas fa-random mr-2"></i>Idiosyncratic
                        </h3>
                        <ul class="text-sm space-y-1">
                            <li>• INH,
                                Amoxicillin-Clavulanate
                            </li>
                            <li>• Statins, NSAIDs
                            </li>
                            <li>• Unpredictable, any
                                dose</li>
                        </ul>
                    </div>
                </div>
                <div class="highlight-box danger mt-4">
                    <p><strong>Acetaminophen
                            Toxicity:</strong> &gt;
                        150 mg/kg or &gt; 7.5g in
                        adults. Check level at 4h,
                        use Rumack-Matthew nomogram.
                        Give NAC early !</p>
                </div>
                <div class="nav-buttons"> <button class="btn btn-secondary" data-on-click="prevSlide()"><i
                            class="fas fa-arrow-left"></i>
                        Previous</button> <button class="btn btn-primary" data-on-click="nextSlide()">Continue
                        <i class="fas fa-arrow-right"></i></button>
                </div>
            </div>
        </div>
    </div>
    <!-- Slide 18: Biliary Obstruction Management
                                                                            -->
    <div class="slide" id="slide18">
        <div class="container">
            <div class="header">
                <h1><i class="fas fa-procedures"></i>
                    Managing Obstruction</h1>
                <p>Treatment Approach</p>
            </div>
            <div class="content">
                <div class="grid-2">
                    <div class="card border-l-4 border-green-500 bg-gradient-to-br from-green-50 to-emerald-50">
                        <h3 class="font-bold text-green-700 mb-2">
                            <i class="fas fa-stone mr-2"></i>Choledocholithiasis
                        </h3>
                        <ul class="text-sm space-y-1 text-gray-700">
                            <li>1. IV fluids,
                                NPO, pain
                                control</li>
                            <li>2. Antibiotics
                                if cholangitis
                            </li>
                            <li>3.
                                <strong>ERCP</strong>
                                for stone
                                extraction
                            </li>
                            <li>4.
                                Cholecystectomy
                                (same admission
                                or elective)
                            </li>
                        </ul>
                    </div>
                    <div class="card border-l-4 border-red-500 bg-gradient-to-br from-red-50 to-rose-50">
                        <h3 class="font-bold text-red-700 mb-2">
                            <i class="fas fa-disease mr-2"></i>Malignant
                            Obstruction
                        </h3>
                        <ul class="text-sm space-y-1 text-gray-700">
                            <li>1. Staging
                                workup (CT, +/-
                                EUS)</li>
                            <li>2.
                                <strong>ERCP</strong>
                                for stent
                                (palliative)
                            </li>
                            <li>3. Surgical
                                resection (if
                                resectable)</li>
                            <li>4. Oncology
                                referral</li>
                        </ul>
                    </div>
                </div>
                <div class="highlight-box mt-4">
                    <p><strong>When to call GI
                            urgently:</strong>
                        Ascending cholangitis,
                        complete obstruction,
                        ALF with unclear
                        etiology</p>
                </div>
                <div class="nav-buttons">
                    <button class="btn btn-secondary" data-on-click="prevSlide()"><i class="fas fa-arrow-left"></i>
                        Previous</button>
                    <button class="btn btn-primary" data-on-click="nextSlide()">Continue
                        <i class="fas fa-arrow-right"></i></button>
                </div>
            </div>
        </div>
    </div>
    <!-- Slide 19: Treatment Principles -->
    <div class="slide" id="slide19">
        <div class="container">
            <div class="header">
                <h1><i class="fas fa-hospital-user"></i>
                    Treatment Principles</h1>
                <p>Management Approach</p>
            </div>
            <div class="content">
                <div class="grid-2">
                    <div class="card border-l-4 border-blue-500">
                        <h3 class="font-bold text-blue-700 mb-2"><i class="fas fa-tint mr-2"></i>Fluid Resuscitation
                        </h3>
                        <ul class="text-sm space-y-1">
                            <li>• Assess volume status (orthostatic vitals, JVP)</li>
                            <li>• IV fluids for dehydration/hypovolemia</li>
                            <li>• Monitor urine output (>0.5 mL/kg/hr)</li>
                            <li>• Avoid over-resuscitation in liver disease</li>
                        </ul>
                    </div>
                    <div class="card border-l-4 border-green-500">
                        <h3 class="font-bold text-green-700 mb-2"><i class="fas fa-pills mr-2"></i>Pain Control</h3>
                        <ul class="text-sm space-y-1">
                            <li>• Acetaminophen (avoid in severe liver disease)</li>
                            <li>• NSAIDs only if no renal dysfunction</li>
                            <li>• Opioids for severe pain (monitor sedation)</li>
                            <li>• Consider regional blocks for surgical cases</li>
                        </ul>
                    </div>
                    <div class="card border-l-4 border-purple-500">
                        <h3 class="font-bold text-purple-700 mb-2"><i class="fas fa-syringe mr-2"></i>Antibiotic Therapy
                        </h3>
                        <ul class="text-sm space-y-1">
                            <li>• Early empiric IV antibiotics for suspected cholangitis</li>
                            <li>• Empiric options: Piperacillin-tazobactam alone, or ceftriaxone plus metronidazole</li>
                            <li>• Duration: Tailor to source control, cultures, and clinical severity</li>
                            <li>• De-escalate based on cultures</li>
                        </ul>
                    </div>
                    <div class="card border-l-4 border-red-500">
                        <h3 class="font-bold text-red-700 mb-2"><i class="fas fa-user-md mr-2"></i>Surgical Intervention
                        </h3>
                        <ul class="text-sm space-y-1">
                            <li>• ERCP for stone extraction/stenting</li>
                            <li>• Cholecystectomy (urgent or elective)</li>
                            <li>• Percutaneous drainage for abscesses</li>
                            <li>• Surgical resection for malignancy</li>
                        </ul>
                    </div>
                </div>
                <div class="highlight-box success mt-4">
                    <p><strong>Key Principle:</strong> Treat the underlying cause while providing supportive care. Early
                        intervention prevents complications.</p>
                </div>
                <div class="highlight-box warning">
                    <p><strong>Clinical Pearl:</strong> In jaundiced patients with abdominal pain, always consider
                        biliary tract disease first. The differential diagnosis changes significantly once bilirubin
                        exceeds 3 mg/dL.</p>
                </div>
                <div class="nav-buttons">
                    <button class="btn btn-secondary" data-on-click="prevSlide()"><i class="fas fa-arrow-left"></i>
                        Previous</button>
                    <button class="btn btn-primary" data-on-click="nextSlide()">Continue <i
                            class="fas fa-arrow-right"></i></button>
                </div>
            </div>
        </div>
    </div>
    <!-- Slide 20: Complications -->
    <div class="slide" id="slide20">
        <div class="container">
            <div class="header">
                <h1><i class="fas fa-exclamation-triangle"></i>
                    Complications</h1>
                <p>Recognition & Management</p>
            </div>
            <div class="content">
                <div class="grid-2">
                    <div class="card border-l-4 border-red-500 bg-gradient-to-br from-red-50 to-rose-50">
                        <h3 class="font-bold text-red-700 mb-2"><i class="fas fa-thermometer-half mr-2"></i>Sepsis</h3>
                        <ul class="text-sm space-y-1 text-gray-700">
                            <li>• Fever, tachycardia, hypotension</li>
                            <li>• Early antibiotics within 1 hour</li>
                            <li>• IV fluids, vasopressors if needed</li>
                            <li>• Source control (ERCP, drainage)</li>
                        </ul>
                    </div>
                    <div class="card border-l-4 border-orange-500 bg-gradient-to-br from-orange-50 to-amber-50">
                        <h3 class="font-bold text-orange-700 mb-2"><i class="fas fa-lungs mr-2"></i>Organ Failure</h3>
                        <ul class="text-sm space-y-1 text-gray-700">
                            <li>• Renal failure: Fluid balance, avoid nephrotoxins</li>
                            <li>• Respiratory failure: Oxygen, consider ventilation</li>
                            <li>• Coagulopathy: Vitamin K, FFP if bleeding</li>
                            <li>• Encephalopathy: Lactulose, treat precipitants</li>
                        </ul>
                    </div>
                    <div class="card border-l-4 border-purple-500 bg-gradient-to-br from-purple-50 to-violet-50">
                        <h3 class="font-bold text-purple-700 mb-2"><i class="fas fa-tint mr-2"></i>Bleeding</h3>
                        <ul class="text-sm space-y-1 text-gray-700">
                            <li>• Variceal bleeding: Octreotide + endoscopy</li>
                            <li>• Coagulopathy: Vitamin K, FFP, platelets</li>
                            <li>• Monitor INR, platelets, fibrinogen</li>
                            <li>• TIPS if refractory bleeding</li>
                        </ul>
                    </div>
                    <div class="card border-l-4 border-gray-500 bg-gradient-to-br from-gray-50 to-slate-50">
                        <h3 class="font-bold text-gray-700 mb-2"><i class="fas fa-skull-crossbones mr-2"></i>Death
                            Prevention</h3>
                        <ul class="text-sm space-y-1 text-gray-700">
                            <li>• Early recognition of decompensation</li>
                            <li>• Transfer to ICU when appropriate</li>
                            <li>• Consider liver transplant evaluation</li>
                            <li>• Palliative care for terminal cases</li>
                        </ul>
                    </div>
                </div>
                <div class="highlight-box danger mt-4">
                    <p><strong>Red Flags:</strong> Worsening mental status, refractory hypotension, active bleeding, or
                        respiratory failure require immediate ICU care.</p>
                </div>
                <div class="nav-buttons">
                    <button class="btn btn-secondary" data-on-click="prevSlide()"><i class="fas fa-arrow-left"></i>
                        Previous</button>
                    <button class="btn btn-primary" data-on-click="nextSlide()">Continue <i
                            class="fas fa-arrow-right"></i></button>
                </div>
            </div>
        </div>
    </div>
    <!-- Slide 21: Neonatal Jaundice (Physiologic vs. Pathologic) -->
    <div class="slide" id="slide21">
        <div class="container">
            <div class="header">
                <h1><i class="fas fa-baby"></i> Neonatal Jaundice</h1>
                <p>Physiologic vs. Pathologic</p>
            </div>
            <div class="content">
                <div class="grid-2">
                    <div class="card border-l-4 border-green-500">
                        <h3 class="font-bold text-green-700 mb-2">Physiologic Jaundice</h3>
                        <ul class="text-sm space-y-1 text-gray-700">
                            <li>• Appears day 2-3, peaks day 4-5</li>
                            <li>• Unconjugated, &lt; 15 mg/dL</li>
                            <li>• Resolves by 1-2 weeks</li>
                            <li>• <strong>Rx:</strong> Observation, frequent feeding</li>
                        </ul>
                    </div>
                    <div class="card border-l-4 border-red-500">
                        <h3 class="font-bold text-red-700 mb-2">Pathologic Jaundice</h3>
                        <ul class="text-sm space-y-1 text-gray-700">
                            <li>• Appears &lt; 24 hours (Always pathologic!)</li>
                            <li>• Rising > 5 mg/dL/day</li>
                            <li>• > 15 mg/dL term, > 10 preterm</li>
                            <li>• <strong>Rx:</strong> Phototherapy, exchange transfusion</li>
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

    <!-- Slide 22: Biliary Atresia & Emergencies -->
    <div class="slide" id="slide22">
        <div class="container">
            <div class="header">
                <h1><i class="fas fa-exclamation-circle"></i> Neonatal Emergencies</h1>
                <p>Don't Miss These</p>
            </div>
            <div class="content">
                <div class="card border-l-4 border-purple-500 mb-4">
                    <h3 class="font-bold text-purple-700 mb-2">Biliary Atresia</h3>
                    <p class="text-gray-700 mb-2">Congenital absence/closure of bile ducts. Fatal if untreated.</p>
                    <ul class="text-sm space-y-1 text-gray-700">
                        <li>• <strong>Classic Sign:</strong> Prolonged jaundice (>2 weeks) + <strong>Pale/Clay-colored
                                stools</strong>.</li>
                        <li>• <strong>Labs:</strong> Conjugated (Direct) Hyperbilirubinemia.</li>
                        <li>• <strong>Rx:</strong> Kasai procedure (Hepatoportoenterostomy) best if &lt; 60 days.</li>
                    </ul>
                </div>
                <div class="card border-l-4 border-orange-500">
                    <h3 class="font-bold text-orange-700 mb-2">Kernicterus</h3>
                    <ul class="text-sm space-y-1 text-gray-700">
                        <li>• Unconjugated bilirubin crosses blood-brain barrier.</li>
                        <li>• Deposits in Basal Ganglia.</li>
                        <li>• <strong>Signs:</strong> Lethargy, poor feeding, high-pitched cry, arching (opisthotonus).
                        </li>
                        <li>• <strong>Sequelae:</strong> CP, Deafness. Prevent with phototherapy!</li>
                    </ul>
                </div>
                <div class="nav-buttons">
                    <button class="btn btn-secondary" data-on-click="prevSlide()"><i class="fas fa-arrow-left"></i>
                        Previous</button>
                    <button class="btn btn-primary" data-on-click="nextSlide()">Summary <i
                            class="fas fa-arrow-right"></i></button>
                </div>
            </div>
        </div>
    </div>
    <!-- Slide 23: Summary -->
    <div class="slide" id="slide23">
        <div class="container">
            <div class="header">
                <h1><i class="fas fa-clipboard-list"></i>
                    Key Takeaways</h1>
                <p>Summary</p>
            </div>
            <div class="content">
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div class="bg-gradient-to-r from-amber-50 to-yellow-50 p-6 rounded-xl border-l-4 border-amber-400">
                        <div class="flex items-center gap-4 mb-3">
                            <div
                                class="bg-amber-500 text-white rounded-full w-12 h-12 flex items-center justify-center font-bold text-lg shadow-lg">
                                1
                            </div>
                            <div>
                                <h4 class="font-bold text-amber-800">Classification</h4>
                                <p class="text-sm text-amber-700">Direct vs Indirect bilirubin determines the workup</p>
                            </div>
                        </div>
                        <div class="w-full bg-amber-200 rounded-full h-2">
                            <div class="bg-amber-500 h-2 rounded-full w-4/5"></div>
                        </div>
                    </div>
                    <div class="bg-gradient-to-r from-blue-50 to-indigo-50 p-6 rounded-xl border-l-4 border-blue-400">
                        <div class="flex items-center gap-4 mb-3">
                            <div
                                class="bg-blue-500 text-white rounded-full w-12 h-12 flex items-center justify-center font-bold text-lg shadow-lg">
                                2
                            </div>
                            <div>
                                <h4 class="font-bold text-blue-800">LFT Patterns</h4>
                                <p class="text-sm text-blue-700">Hepatocellular (↑AST/ALT) vs Cholestatic (↑ALP/GGT)</p>
                            </div>
                        </div>
                        <div class="w-full bg-blue-200 rounded-full h-2">
                            <div class="bg-blue-500 h-2 rounded-full w-4/5"></div>
                        </div>
                    </div>
                    <div
                        class="bg-gradient-to-r from-green-50 to-emerald-50 p-6 rounded-xl border-l-4 border-green-400">
                        <div class="flex items-center gap-4 mb-3">
                            <div
                                class="bg-green-500 text-white rounded-full w-12 h-12 flex items-center justify-center font-bold text-lg shadow-lg">
                                3
                            </div>
                            <div>
                                <h4 class="font-bold text-green-800">Imaging Strategy</h4>
                                <p class="text-sm text-green-700">RUQ US first, then MRCP/CT as needed</p>
                            </div>
                        </div>
                        <div class="w-full bg-green-200 rounded-full h-2">
                            <div class="bg-green-500 h-2 rounded-full w-3/4"></div>
                        </div>
                    </div>
                    <div class="bg-gradient-to-r from-red-50 to-rose-50 p-6 rounded-xl border-l-4 border-red-400">
                        <div class="flex items-center gap-4 mb-3">
                            <div
                                class="bg-red-500 text-white rounded-full w-12 h-12 flex items-center justify-center font-bold text-lg shadow-lg">
                                4
                            </div>
                            <div>
                                <h4 class="font-bold text-red-800">Emergencies</h4>
                                <p class="text-sm text-red-700">Cholangitis, ALF, Kernicterus require urgent
                                    intervention</p>
                            </div>
                        </div>
                        <div class="w-full bg-red-200 rounded-full h-2">
                            <div class="bg-red-500 h-2 rounded-full w-5/6"></div>
                        </div>
                    </div>
                    <div
                        class="bg-gradient-to-r from-purple-50 to-violet-50 p-6 rounded-xl border-l-4 border-purple-400">
                        <div class="flex items-center gap-4 mb-3">
                            <div
                                class="bg-purple-500 text-white rounded-full w-12 h-12 flex items-center justify-center font-bold text-lg shadow-lg">
                                5
                            </div>
                            <div>
                                <h4 class="font-bold text-purple-800">Common Condition</h4>
                                <p class="text-sm text-purple-700">Gilbert syndrome is benign - reassure the patient!
                                </p>
                            </div>
                        </div>
                        <div class="w-full bg-purple-200 rounded-full h-2">
                            <div class="bg-purple-500 h-2 rounded-full w-full"></div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="nav-buttons">
                <button class="btn btn-secondary" data-on-click="prevSlide()"><i class="fas fa-arrow-left"></i>
                    Previous</button>
                <button class="btn btn-primary" data-on-click="nextSlide()">Take
                    Quiz <i class="fas fa-check"></i></button>
            </div>
        </div>
    </div>
    <!-- Slide 24: MCQ 1 -->
    <div class="slide" id="slide24">
        <div class="container">
            <div class="header">
                <h1><i class="fas fa-question-circle"></i> Knowledge Check</h1>
                <p>Question 1 of 5</p>
            </div>
            <div class="content">
                <div class="question-box">
                    <p class="text-lg font-bold mb-2">A 45-year-old patient presents with jaundice, elevated LDH, low
                        haptoglobin, and elevated reticulocyte count. What type of jaundice is this?</p>
                </div>
                <div class="quiz-options" id="quiz1-options">
                    <div class="quiz-option" data-on-click="selectQuizAnswer(this, 0, 1)">
                        <div class="option-letter">A</div>
                        <div class="option-text">
                            Pre-hepatic (Hemolytic)
                            <div class="text-xs text-gray-500 mt-1">Increased RBC destruction</div>
                        </div>
                    </div>
                    <div class="quiz-option" data-on-click="selectQuizAnswer(this, 1, 1)">
                        <div class="option-letter">B</div>
                        <div class="option-text">
                            Hepatic (Hepatocellular)
                            <div class="text-xs text-gray-500 mt-1">Elevated AST/ALT pattern</div>
                        </div>
                    </div>
                    <div class="quiz-option" data-on-click="selectQuizAnswer(this, 2, 1)">
                        <div class="option-letter">C</div>
                        <div class="option-text">
                            Post-hepatic (Obstructive)
                            <div class="text-xs text-gray-500 mt-1">Cholestatic pattern, obstruction</div>
                        </div>
                    </div>
                    <div class="quiz-option" data-on-click="selectQuizAnswer(this, 3, 1)">
                        <div class="option-letter">D</div>
                        <div class="option-text">
                            Drug-induced
                            <div class="text-xs text-gray-500 mt-1">Medication-related liver injury</div>
                        </div>
                    </div>
                </div>
                <div id="quizExplanation1" class="quiz-explanation" style="display: none;">
                    <div class="explanation-content">
                        <h4><i class="fas fa-check-circle"></i> Correct Answer: A</h4>
                        <p>The triad of <strong>↑LDH, ↓Haptoglobin, ↑Reticulocytes</strong> indicates hemolysis
                            (Pre-hepatic), causing unconjugated hyperbilirubinemia.</p>
                    </div>
                </div>
                <div class="nav-buttons">
                    <button class="btn btn-secondary" data-on-click="prevSlide()"><i class="fas fa-arrow-left"></i>
                        Previous</button>
                    <button id="nextBtn1" class="btn btn-primary" data-on-click="nextSlide()" style="display: none;">Next
                        Question <i class="fas fa-arrow-right"></i></button>
                </div>
            </div>
        </div>
    </div>
    <!-- Slide 25: MCQ 2 -->
    <div class="slide" id="slide25">
        <div class="container">
            <div class="header">
                <h1><i class="fas fa-question-circle"></i> Knowledge Check</h1>
                <p>Question 2 of 5</p>
            </div>
            <div class="content">
                <div class="question-box">
                    <p class="text-lg font-bold mb-2">A patient has fever, RUQ pain, and jaundice. What is the
                        diagnosis?</p>
                </div>
                <div class="quiz-options" id="quiz2-options">
                    <div class="quiz-option" data-on-click="selectQuizAnswer(this, 0, 2)">
                        <div class="option-letter">A</div>
                        <div class="option-text">Acute cholecystitis</div>
                    </div>
                    <div class="quiz-option" data-on-click="selectQuizAnswer(this, 1, 2)">
                        <div class="option-letter">B</div>
                        <div class="option-text">Ascending cholangitis (Charcot's triad)</div>
                    </div>
                    <div class="quiz-option" data-on-click="selectQuizAnswer(this, 2, 2)">
                        <div class="option-letter">C</div>
                        <div class="option-text">Acute hepatitis</div>
                    </div>
                    <div class="quiz-option" data-on-click="selectQuizAnswer(this, 3, 2)">
                        <div class="option-letter">D</div>
                        <div class="option-text">Biliary colic</div>
                    </div>
                </div>
                <div id="quizExplanation2" class="quiz-explanation" style="display: none;">
                    <div class="explanation-content">
                        <h4><i class="fas fa-check-circle"></i> Correct Answer: B</h4>
                        <p><strong>Charcot's Triad:</strong> Fever + RUQ pain + Jaundice = Ascending cholangitis. This
                            is a medical emergency requiring broad-spectrum antibiotics and biliary decompression.</p>
                    </div>
                </div>
                <div class="nav-buttons">
                    <button class="btn btn-secondary" data-on-click="prevSlide()"><i class="fas fa-arrow-left"></i>
                        Previous</button>
                    <button id="nextBtn2" class="btn btn-primary" data-on-click="nextSlide()" style="display: none;">Next
                        Question <i class="fas fa-arrow-right"></i></button>
                </div>
            </div>
        </div>
    </div>
    <!-- Slide 26: MCQ 3 -->
    <div class="slide" id="slide26">
        <div class="container">
            <div class="header">
                <h1><i class="fas fa-question-circle"></i> Knowledge Check</h1>
                <p>Question 3 of 5</p>
            </div>
            <div class="content">
                <div class="question-box">
                    <p class="text-lg font-bold mb-2">Which LFT pattern suggests biliary obstruction?</p>
                </div>
                <div class="quiz-options" id="quiz3-options">
                    <div class="quiz-option" data-on-click="selectQuizAnswer(this, 0, 3)">
                        <div class="option-letter">A</div>
                        <div class="option-text">AST/ALT &gt;&gt; ALP</div>
                    </div>
                    <div class="quiz-option" data-on-click="selectQuizAnswer(this, 1, 3)">
                        <div class="option-letter">B</div>
                        <div class="option-text">ALP/GGT &gt;&gt; AST/ALT</div>
                    </div>
                    <div class="quiz-option" data-on-click="selectQuizAnswer(this, 2, 3)">
                        <div class="option-letter">C</div>
                        <div class="option-text">Isolated elevated bilirubin</div>
                    </div>
                    <div class="quiz-option" data-on-click="selectQuizAnswer(this, 3, 3)">
                        <div class="option-letter">D</div>
                        <div class="option-text">Low albumin only</div>
                    </div>
                </div>
                <div id="quizExplanation3" class="quiz-explanation" style="display: none;">
                    <div class="explanation-content">
                        <h4><i class="fas fa-check-circle"></i> Correct Answer: B</h4>
                        <p>The <strong>cholestatic pattern</strong> (ALP/GGT elevated more than AST/ALT) indicates
                            biliary obstruction or intrahepatic cholestasis.</p>
                    </div>
                </div>
                <div class="nav-buttons">
                    <button class="btn btn-secondary" data-on-click="prevSlide()"><i class="fas fa-arrow-left"></i>
                        Previous</button>
                    <button id="nextBtn3" class="btn btn-primary" data-on-click="nextSlide()" style="display: none;">Next
                        Question <i class="fas fa-arrow-right"></i></button>
                </div>
            </div>
        </div>
    </div>
    <!-- Slide 27: MCQ 4 -->
    <div class="slide" id="slide27">
        <div class="container">
            <div class="header">
                <h1><i class="fas fa-question-circle"></i> Knowledge Check</h1>
                <p>Question 4 of 5</p>
            </div>
            <div class="content">
                <div class="question-box">
                    <p class="text-lg font-bold mb-2">A patient with chronic alcohol use has AST 180, ALT 70. What
                        AST:ALT ratio pattern suggests alcoholic liver disease?</p>
                </div>
                <div class="quiz-options" id="quiz4-options">
                    <div class="quiz-option" data-on-click="selectQuizAnswer(this, 0, 4)">
                        <div class="option-letter">A</div>
                        <div class="option-text">AST:ALT &gt; 2:1</div>
                    </div>
                    <div class="quiz-option" data-on-click="selectQuizAnswer(this, 1, 4)">
                        <div class="option-letter">B</div>
                        <div class="option-text">AST:ALT &lt; 1:1</div>
                    </div>
                    <div class="quiz-option" data-on-click="selectQuizAnswer(this, 2, 4)">
                        <div class="option-letter">C</div>
                        <div class="option-text">AST:ALT = 1:1</div>
                    </div>
                    <div class="quiz-option" data-on-click="selectQuizAnswer(this, 3, 4)">
                        <div class="option-letter">D</div>
                        <div class="option-text">Both elevated &gt; 1000</div>
                    </div>
                </div>
                <div id="quizExplanation4" class="quiz-explanation" style="display: none;">
                    <div class="explanation-content">
                        <h4><i class="fas fa-check-circle"></i> Correct Answer: A</h4>
                        <p>In <strong>alcoholic liver disease</strong>, AST is typically higher than ALT (ratio > 2:1)
                            due to alcohol-induced depletion of pyridoxal-5-phosphate (needed for ALT synthesis).</p>
                    </div>
                </div>
                <div class="nav-buttons">
                    <button class="btn btn-secondary" data-on-click="prevSlide()"><i class="fas fa-arrow-left"></i>
                        Previous</button>
                    <button id="nextBtn4" class="btn btn-primary" data-on-click="nextSlide()" style="display: none;">Next
                        Question <i class="fas fa-arrow-right"></i></button>
                </div>
            </div>
        </div>
    </div>
    <!-- Slide 28: MCQ 5 -->
    <div class="slide" id="slide28">
        <div class="container">
            <div class="header">
                <h1><i class="fas fa-question-circle"></i> Knowledge Check</h1>
                <p>Question 5 of 5</p>
            </div>
            <div class="content">
                <div class="question-box">
                    <p class="text-lg font-bold mb-2">A 4-week-old infant has conjugated hyperbilirubinemia and pale
                        stools. What is the most important diagnosis to exclude?</p>
                </div>
                <div class="quiz-options" id="quiz5-options">
                    <div class="quiz-option" data-on-click="selectQuizAnswer(this, 0, 5)">
                        <div class="option-letter">A</div>
                        <div class="option-text">Physiologic jaundice</div>
                    </div>
                    <div class="quiz-option" data-on-click="selectQuizAnswer(this, 1, 5)">
                        <div class="option-letter">B</div>
                        <div class="option-text">Breast milk jaundice</div>
                    </div>
                    <div class="quiz-option" data-on-click="selectQuizAnswer(this, 2, 5)">
                        <div class="option-letter">C</div>
                        <div class="option-text">Biliary atresia</div>
                    </div>
                    <div class="quiz-option" data-on-click="selectQuizAnswer(this, 3, 5)">
                        <div class="option-letter">D</div>
                        <div class="option-text">Gilbert syndrome</div>
                    </div>
                </div>
                <div id="quizExplanation5" class="quiz-explanation" style="display: none;">
                    <div class="explanation-content">
                        <h4><i class="fas fa-check-circle"></i> Correct Answer: C</h4>
                        <p><strong>Biliary atresia</strong> presents with conjugated hyperbilirubinemia and pale/acholic
                            stools. It is a surgical emergency requiring Kasai portoenterostomy (best outcomes if &lt; 60
                                days).</p>
                    </div>
                </div>
                <div class="nav-buttons">
                    <button class="btn btn-secondary" data-on-click="prevSlide()"><i class="fas fa-arrow-left"></i>
                        Previous</button>
                    <button id="nextBtn5" class="btn" data-on-click="showSlide(29)" style="display: none;">View Summary <i
                            class="fas fa-arrow-right"></i></button>
                </div>
            </div>
        </div>
    </div>

    <!-- Slide 29: Course Completion -->
    <!-- Slide 29: Completion -->
    <div class="slide" id="slide29">
        <div class="container">
            <div class="header">
                <h1>Course Completed!</h1>
                <p>Jaundice & Liver Function - References & Final Assessment</p>
            </div>
            <div class="content">
                <h2 class="section-title">Key Guidelines and Studies</h2>
                <div class="grid grid-cols-2 gap-6 mb-8">
                    <div class="bg-blue-50 p-4 rounded-lg">
                        <h4 class="font-bold text-blue-800">ACG Guidelines</h4>
                        <ul class="space-y-1 text-sm">
                            <li>• Liver Function Test Interpretation</li>
                            <li>• Drug-Induced Liver Injury (DILI)</li>
                            <li>• Acute Liver Failure Management</li>
                        </ul>
                    </div>
                    <div class="bg-green-50 p-4 rounded-lg">
                        <h4 class="font-bold text-green-800">EASL Guidelines</h4>
                        <ul class="space-y-1 text-sm">
                            <li>• Cholestatic Liver Diseases</li>
                            <li>• Hepatitis B & C Management</li>
                            <li>• Non-invasive Liver Fibrosis Assessment</li>
                        </ul>
                    </div>
                </div>

                <div class="text-center">
                    <div class="bg-green-50 p-8 rounded-lg mb-6">
                        <i class="fas fa-trophy text-6xl text-green-600 mb-4"></i>
                        <h2 class="text-2xl font-bold text-green-800 mb-2">Congratulations!</h2>
                        <p class="text-lg text-green-700">You have successfully completed the Jaundice and Liver
                            Function course.</p>
                    </div>
                    <button class="btn" data-on-click="handleCourseCompletion()">Complete Course</button>
                </div>
                <div class="text-center mt-8 text-sm text-gray-500">
                    <p>This course is based on current evidence-based guidance and best practices in emergency and hepatology medicine, including AASLD-informed evaluation pathways.</p>
                </div>
                <div class="nav-buttons">
                    <button class="btn btn-secondary" data-on-click="prevSlide()"><i class="fas fa-arrow-left"></i>
                        Previous</button>
                    <button class="btn" data-on-click="showSlide(1)">Restart Course <i class="fas fa-redo"></i></button>
                </div>
            </div>
        </div>
    </div>
    <!-- Fixed
                                                                                                                Buttons
                                                                                                                -->

    <script nonce="<?php echo $cspNonce; ?>">
        const COURSE_YEAR = '<?php echo $courseYear; ?>';
        const AUTHOR_NAME = '<?php echo $authorName; ?>';
        const CURRENT_COURSE_ID = <?php echo $courseId; ?>;
        // Instant theme application
        (function() {
            const savedTheme = localStorage.getItem('theme');
            if (savedTheme === 'dark') {
                document.documentElement.classList.add('dark-mode');
            }
        })();
        const CSRF_TOKEN = '<?php echo $_SESSION['csrf_token'] ?? ''; ?>';

        let currentSlide = 1;
        const totalSlides = 29;

        function showSlide(n) {
            if (n < 1) n = 1;
            if (n > totalSlides) n = totalSlides;

            document.querySelectorAll('.slide').forEach(s => s.classList.remove('active'));
            const slide = document.getElementById('slide' + n);
            if (slide) {
                slide.classList.add('active');
                currentSlide = n;
                updateProgressBar();
                window.scrollTo({ top: 0, behavior: 'smooth' });
            }
        }

        function nextSlide() {
            showSlide(currentSlide + 1);
        }

        function prevSlide() {
            showSlide(currentSlide - 1);
        }

        function updateProgressBar() {
            const progress = ((currentSlide - 1) / (totalSlides - 1)) * 100;
            document.getElementById('progress-fill').style.width = progress + '%';
        }

        function selectQuizAnswer(element, selectedIndex, questionNumber) {
            const correctAnswers = [0, 1, 1, 0, 2]; // Correct answers (0-indexed): A, B, B, A, C
            const correctIndex = correctAnswers[questionNumber - 1];
            const options = element.parentNode.querySelectorAll('.quiz-option');
            const explanationDiv = document.getElementById(`quizExplanation${questionNumber}`);
            const nextBtn = document.getElementById(`nextBtn${questionNumber}`);
            const isCorrect = selectedIndex === correctIndex;

            // Check if already answered
            if (element.parentNode.querySelector('.quiz-option.correct') || element.parentNode.querySelector('.quiz-option.incorrect')) {
                return;
            }

            // Disable all options
            options.forEach(opt => {
                opt.style.cursor = 'default';
                opt.style.pointerEvents = 'none';
            });

            // Mark selected answer
            if (isCorrect) {
                element.classList.add('correct');
                element.innerHTML += '<i class="fas fa-check-circle float-right text-green-600"></i>';
            } else {
                element.classList.add('incorrect');
                element.innerHTML += '<i class="fas fa-times-circle float-right text-red-600"></i>';

                // Highlight correct answer
                options[correctIndex].classList.add('correct');
                options[correctIndex].innerHTML += '<i class="fas fa-check-circle float-right text-green-600"></i>';
            }

            // Show explanation and next button
            if (explanationDiv) explanationDiv.style.display = 'block';
            if (nextBtn) nextBtn.style.display = 'inline-flex';
        }

        function closeAuthorBox() {
            document.getElementById('author-box').style.display = 'none';
        }

        function showCopyrightInfo() {
            alert('© 2026 Emergency Medicine Education Platform\n\nAll content is for educational purposes only and is not intended as medical advice.\n\nCreated by AAliMD 🇸🇦\n\nReferences and guidelines cited are current as of 2026.');
        }

        function handleCourseCompletion() {
            window.markCourseAsCompleted(CURRENT_COURSE_ID, CSRF_TOKEN);
        }

        function showSuccessMessage() {
            const successDiv = document.createElement('div');
            successDiv.style.position = 'fixed';
            successDiv.style.top = '20px';
            successDiv.style.left = '50%';
            successDiv.style.transform = 'translateX(-50%)';
            successDiv.style.backgroundColor = '#4CAF50';
            successDiv.style.color = 'white';
            successDiv.style.padding = '15px 30px';
            successDiv.style.borderRadius = '50px';
            successDiv.style.boxShadow = '0 4px 15px rgba(0,0,0,0.2)';
            successDiv.style.zIndex = '9999';
            successDiv.style.display = 'flex';
            successDiv.style.alignItems = 'center';
            successDiv.style.gap = '10px';
            successDiv.innerHTML = '<i class="fas fa-check-circle"></i> Course marked as complete!';

            document.body.appendChild(successDiv);

            setTimeout(() => {
                successDiv.remove();
                window.location.href = '../../student/courses.php';
            }, 2000);
        }

        // Interactive bilirubin pathway function
        function showBilirubinDetail(step) {
            const detailDiv = document.getElementById('bilirubin-detail');
            const titleDiv = document.getElementById('detail-title');
            const contentDiv = document.getElementById('detail-content');

            const details = {
                'rbc': {
                    title: 'RBC Breakdown & Unconjugated Bilirubin',
                    content: 'Every day, 1% of RBCs are destroyed, releasing hemoglobin. The heme portion is converted to biliverdin, then to unconjugated bilirubin (indirect bilirubin). This form is fat-soluble and can cross the blood-brain barrier, causing kernicterus in newborns.'
                },
                'liver': {
                    title: 'Liver Conjugation via UGT1A1',
                    content: 'The liver enzyme UDP-glucuronosyltransferase (UGT1A1) conjugates unconjugated bilirubin with glucuronic acid, making it water-soluble (direct bilirubin). Gilbert syndrome results from reduced UGT1A1 activity. Crigler-Najjar syndrome is caused by complete absence of this enzyme.'
                },
                'bile': {
                    title: 'Bile Excretion to Intestine',
                    content: 'Conjugated bilirubin is secreted into bile canaliculi and stored in the gallbladder. After meals, bile is released into the duodenum. In obstructive jaundice, bilirubin refluxes into the bloodstream, causing dark urine and pale stools.'
                },
                'elimination': {
                    title: 'Intestinal Metabolism & Elimination',
                    content: 'Gut bacteria convert bilirubin to urobilinogen (colorless). Most is reabsorbed and excreted in urine as urobilin (yellow urine). The rest becomes stercobilin (brown stool color). In obstructive jaundice, stercobilin production decreases, causing pale stools.'
                }
            };

            if (details[step]) {
                titleDiv.textContent = details[step].title;
                contentDiv.textContent = details[step].content;
                detailDiv.style.display = 'block';
                detailDiv.scrollIntoView({ behavior: 'smooth', block: 'center' });
            }
        }

        document.addEventListener('DOMContentLoaded', () => {
            showSlide(1);
        });

        // Enhanced keyboard navigation
        document.addEventListener('keydown', function (e) {
            if (e.target.tagName === 'INPUT' || e.target.tagName === 'TEXTAREA') return;

            try {
                switch (e.key) {
                    case 'ArrowRight':
                    case 'ArrowDown':
                    case ' ':
                        e.preventDefault();
                        nextSlide();
                        break;
                    case 'ArrowLeft':
                    case 'ArrowUp':
                        e.preventDefault();
                        prevSlide();
                        break;
                    case 'Home':
                        e.preventDefault();
                        showSlide(1);
                        break;
                    case 'End':
                        e.preventDefault();
                        showSlide(totalSlides);
                        break;
                    case 'Enter':
                        if (e.target.classList.contains('quiz-option') && !e.target.classList.contains('disabled')) {
                            e.target.click();
                        }
                        break;
                }
            } catch (error) {
                console.error('Keyboard navigation error:', error);
            }
        });
    

</script>
</body>

</html>
