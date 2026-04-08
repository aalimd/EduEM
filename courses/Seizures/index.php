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
$courseTitle = 'Seizures';
$courseSubtitle = 'Emergency Medicine Evaluation';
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
    <title><?php echo htmlspecialchars($courseTitle); ?> | <?php echo htmlspecialchars($courseSubtitle); ?></title>
    <!-- Font Awesome 6.5.1 -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <!-- Tailwind CSS --> <!-- Using local production-ready Tailwind CSS -->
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
            align-items: center;
            justify-content: center;
            padding: 2rem 1rem;
            transition: opacity 0.5s ease-in-out;
        }

        .slide.active {
            display: flex;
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
            box-shadow: 0 12px 24px rgba(124, 45, 18, 0.15);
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
            box-shadow: 0 4px 15px rgba(124, 45, 18, 0.3);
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

        /* Seizure classification table */
        .seizure-table {
            border-collapse: collapse;
            width: 100%;
            margin: 1rem 0;
        }

        .seizure-table th,
        .seizure-table td {
            border: 1px solid #e5e7eb;
            padding: 0.5rem;
            text-align: left;
        }

        .seizure-table th {
            background: var(--primary);
            color: white;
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

        /* Navigation and buttons */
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
            box-shadow: 0 4px 12px rgba(234, 88, 12, 0.4);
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
            box-shadow: 0 4px 12px rgba(234, 88, 12, 0.4);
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

        /* Copy protection */
        body {
            -webkit-user-select: none;
            -moz-user-select: none;
            -ms-user-select: none;
            user-select: none;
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

            .quiz-option {
                padding: 16px;
                min-height: 60px;
                display: flex;
                align-items: center;
                touch-action: manipulation;
            }

            .home-btn {
                width: 60px;
                height: 60px;
                min-width: 60px;
                min-height: 60px;
            }

            .author-box a {
                display: inline-block;
                padding: 8px 12px;
                min-height: 44px;
                min-width: 44px;
            }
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
            box-shadow: 0 4px 12px rgba(234, 88, 12, 0.4);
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
                    case 'c': case 'C': case 's': case 'S': case 'u': case 'U':
                    case 'a': case 'A': case 'p': case 'P': case 'x': case 'X':
                        e.preventDefault();
                        alert('Copying content is disabled.');
                        break;
                }
            }
        });
    </script>
    <div class="progress-bar">
        <div class="progress-fill"></div>
    </div>

    <!-- Slide 1: Title Slide -->
    
    <!-- Theme Toggle -->

    <div class="slide active" id="slide1">
        <div class="container">
            <div class="header">
                <h1><i class="fas fa-bolt pulse"></i> <?php echo htmlspecialchars($courseTitle); ?></h1>
                <p><?php echo htmlspecialchars($courseSubtitle); ?> | <?php echo $courseYear; ?> Edition</p>
            </div>
            <div class="content">
                <h2 class="section-title">Seizures: A Neurological Emergency</h2>
                <p class="text-lg text-gray-600 mb-6">Seizures are a common neurological emergency affecting
                    approximately 1% of the population. They can be caused by epilepsy, acute brain injury, metabolic
                    derangements, or toxins. Prompt recognition and appropriate management are essential to minimize
                    complications and identify treatable causes.</p>
                <div class="icon-container">
                    <div class="icon-card">
                        <i class="fas fa-clock text-red-500"></i>
                        <h3 class="font-bold text-xl mb-2">Status Epilepticus</h3>
                        <p>Seizure lasting >5 minutes or recurrent seizures</p>
                    </div>
                    <div class="icon-card">
                        <i class="fas fa-brain text-blue-500"></i>
                        <h3 class="font-bold text-xl mb-2">First-Time Seizure</h3>
                        <p>Evaluation and workup</p>
                    </div>
                    <div class="icon-card">
                        <i class="fas fa-pills text-purple-500"></i>
                        <h3 class="font-bold text-xl mb-2">Antiepileptic Drugs</h3>
                        <p>Acute management and chronic therapy</p>
                    </div>
                </div>
                <div class="text-center mt-8">
                    <button class="btn" data-on-click="nextSlide()">Begin Seizure Evaluation <i
                            class="fas fa-arrow-right"></i></button>
                </div>
            </div>
        </div>
    </div>

    <!-- Slide 2: Seizure Classification -->
    <div class="slide" id="slide2">
        <div class="container">
            <div class="header">
                <h1>Seizure Classification</h1>
                <p>Understanding the Different Types</p>
            </div>
            <div class="content">
                <h2 class="section-title">ILAE Classification System (2017)</h2>

                <div class="highlight-box mb-6">
                    <h3 class="font-bold text-lg"><i class="fas fa-brain"></i> Seizure Types</h3>
                    <table class="seizure-table">
                        <thead>
                            <tr>
                                <th>Type</th>
                                <th>Description</th>
                                <th>Features</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td><strong>Focal Onset</strong></td>
                                <td>Originates in one brain region</td>
                                <td>Aura, motor/sensory symptoms, altered awareness</td>
                            </tr>
                            <tr>
                                <td><strong>Generalized Onset</strong></td>
                                <td>Both hemispheres from beginning</td>
                                <td>Tonic-clonic, absence, myoclonic, atonic</td>
                            </tr>
                            <tr>
                                <td><strong>Unknown Onset</strong></td>
                                <td>Cannot determine origin</td>
                                <td>Based on description and EEG</td>
                            </tr>
                        </tbody>
                    </table>
                </div>

                <div class="icon-container">
                    <div class="icon-card" data-on-click="showClassDetails('focal')" role="button" tabindex="0"
                        aria-label="View details">
                        <i class="fas fa-crosshairs text-red-500"></i>
                        <h3 class="font-bold text-xl">Focal Seizures</h3>
                        <p>Localized onset</p>
                    </div>
                    <div class="icon-card" data-on-click="showClassDetails('generalized')" role="button" tabindex="0"
                        aria-label="View details">
                        <i class="fas fa-expand text-blue-500"></i>
                        <h3 class="font-bold text-xl">Generalized Seizures</h3>
                        <p>Bilateral involvement</p>
                    </div>
                    <div class="icon-card" data-on-click="showClassDetails('status')" role="button" tabindex="0"
                        aria-label="View details">
                        <i class="fas fa-exclamation-triangle text-orange-500"></i>
                        <h3 class="font-bold text-xl">Status Epilepticus</h3>
                        <p>Prolonged seizures</p>
                    </div>
                </div>
                <div id="class-details" class="mt-6 transition-all duration-500"></div>
                <div class="flex justify-between mt-8">
                    <button class="btn btn-secondary" data-on-click="prevSlide()"><i class="fas fa-arrow-left"></i>
                        Previous</button>
                    <button class="btn" data-on-click="nextSlide()">Next <i class="fas fa-arrow-right"></i></button>
                </div>
            </div>
        </div>
    </div>

    <!-- Slide 3: Initial Assessment -->
    <div class="slide" id="slide3">
        <div class="container">
            <div class="header">
                <h1>Initial Assessment</h1>
                <p>ABCs and Rapid Evaluation</p>
            </div>
            <div class="content">
                <h2 class="section-title">Emergency Management Protocol</h2>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <h3 class="font-bold text-xl mb-3 text-red-800"><i class="fas fa-wind mr-2"></i>Airway &
                            Breathing</h3>
                        <ul class="list-disc pl-5 space-y-2">
                            <li><strong>Airway protection:</strong> Suction secretions, maintain patency</li>
                            <li><strong>Oxygen supplementation:</strong> Nasal cannula or non-rebreather</li>
                            <li><strong>Endotracheal intubation:</strong> If unable to protect airway</li>
                            <li><strong>Pulse oximetry:</strong> Monitor oxygenation continuously</li>
                        </ul>
                    </div>
                    <div>
                        <h3 class="font-bold text-xl mb-3 text-blue-800"><i
                                class="fas fa-heartbeat mr-2"></i>Circulation & Disability</h3>
                        <ul class="list-disc pl-5 space-y-2">
                            <li><strong>IV access:</strong> Large-bore for medication administration</li>
                            <li><strong>Cardiac monitoring:</strong> ECG for arrhythmias</li>
                            <li><strong>Blood pressure:</strong> Monitor for hypotension</li>
                            <li><strong>Neurologic assessment:</strong> GCS, focal deficits</li>
                        </ul>
                    </div>
                </div>

                <div class="icon-container">
                    <div class="icon-card" data-on-click="showAssessmentDetails('post_ictal')" role="button" tabindex="0"
                        aria-label="View assessment details">
                        <i class="fas fa-clock text-green-500"></i>
                        <h3 class="font-bold text-xl">Post-Ictal State</h3>
                        <p>Recovery phase</p>
                    </div>
                    <div class="icon-card" data-on-click="showAssessmentDetails('witness')" role="button" tabindex="0"
                        aria-label="View assessment details">
                        <i class="fas fa-eye text-blue-500"></i>
                        <h3 class="font-bold text-xl">Witness History</h3>
                        <p>Description of event</p>
                    </div>
                    <div class="icon-card" data-on-click="showAssessmentDetails('differential')" role="button" tabindex="0"
                        aria-label="View assessment details">
                        <i class="fas fa-search text-purple-500"></i>
                        <h3 class="font-bold text-xl">Seizure Mimics</h3>
                        <p>Non-epileptic events</p>
                    </div>
                </div>
                <div id="assessment-details" class="mt-6 transition-all duration-500"></div>
                <div class="flex justify-between mt-8">
                    <button class="btn btn-secondary" data-on-click="prevSlide()"><i class="fas fa-arrow-left"></i>
                        Previous</button>
                    <button class="btn" data-on-click="nextSlide()">Next <i class="fas fa-arrow-right"></i></button>
                </div>
            </div>
        </div>
    </div>

    <!-- Slide 4: Acute Management -->
    <div class="slide" id="slide4">
        <div class="container">
            <div class="header">
                <h1>Acute Management</h1>
                <p>Termination of Seizure Activity</p>
            </div>
            <div class="content">
                <h2 class="section-title">Benzodiazepines First, Then Antiepileptics</h2>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <h3 class="font-bold text-xl mb-3 text-blue-800"><i class="fas fa-syringe mr-2"></i>First-Line
                            Treatment</h3>
                        <ul class="list-disc pl-5 space-y-2">
                            <li><strong>Lorazepam:</strong> 0.1 mg/kg IV (max 4 mg), onset 1-2 min</li>
                            <li><strong>Diazepam:</strong> 0.15-0.2 mg/kg IV, onset immediate</li>
                            <li><strong>Midazolam:</strong> 0.2 mg/kg IM/IN, for pre-hospital or when IV access is delayed</li>
                            <li><strong>Clinical pearl:</strong> Lorazepam generally provides longer seizure protection than diazepam</li>
                        </ul>
                    </div>
                    <div>
                        <h3 class="font-bold text-xl mb-3 text-green-800"><i class="fas fa-pills mr-2"></i>Second-Line
                            Treatment</h3>
                        <ul class="list-disc pl-5 space-y-2">
                            <li><strong>Fosphenytoin:</strong> 20 mg PE/kg IV</li>
                            <li><strong>Levetiracetam:</strong> 60 mg/kg IV (commonly used max 4500 mg)</li>
                            <li><strong>Valproic acid:</strong> 40 mg/kg IV (commonly used max 3000 mg)</li>
                            <li><strong>Lacosamide:</strong> 400 mg IV</li>
                        </ul>
                    </div>
                </div>

                <div class="icon-container">
                    <div class="icon-card" data-on-click="showMgmtDetails('status')" role="button" tabindex="0"
                        aria-label="View management details">
                        <i class="fas fa-stopwatch text-red-500"></i>
                        <h3 class="font-bold text-xl">Status Epilepticus</h3>
                        <p>Algorithm for prolonged seizures</p>
                    </div>
                    <div class="icon-card" data-on-click="showMgmtDetails('pediatric')" role="button" tabindex="0"
                        aria-label="View management details">
                        <i class="fas fa-child text-blue-500"></i>
                        <h3 class="font-bold text-xl">Pediatric Seizures</h3>
                        <p>Age-specific dosing</p>
                    </div>
                    <div class="icon-card" data-on-click="showMgmtDetails('special')" role="button" tabindex="0"
                        aria-label="View management details">
                        <i class="fas fa-female text-purple-500"></i>
                        <h3 class="font-bold text-xl">Special Populations</h3>
                        <p>Pregnancy, elderly</p>
                    </div>
                </div>
                <div id="mgmt-details" class="mt-6 transition-all duration-500"></div>

                <div class="highlight-box mt-6">
                    <h3 class="font-bold text-lg"><i class="fas fa-exclamation-triangle"></i> Treatment Algorithm</h3>
                    <ul class="list-disc pl-5 mt-2">
                        <li><strong>Step 1:</strong> ABCs and benzodiazepines (within 5 minutes)</li>
                            <li><strong>Step 2:</strong> If no response, add second-line therapy promptly; levetiracetam,
                                fosphenytoin, and valproate are all reasonable options</li>
                        <li><strong>Step 3:</strong> Refractory status requires ICU admission</li>
                        <li><strong>Step 4:</strong> Identify and treat underlying cause</li>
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

    <!-- Slide 5: Diagnostic Evaluation -->
    <div class="slide" id="slide5">
        <div class="container">
            <div class="header">
                <h1>Diagnostic Evaluation</h1>
                <p>Identifying the Underlying Cause</p>
            </div>
            <div class="content">
                <h2 class="section-title">Comprehensive Workup for First-Time Seizure</h2>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <h3 class="font-bold text-xl mb-3 text-blue-800"><i class="fas fa-vial mr-2"></i>Essential
                            Laboratory Tests</h3>
                        <ul class="list-disc pl-5 space-y-2">
                            <li><strong>Glucose:</strong> Hypoglycemia is immediately treatable</li>
                            <li><strong>Electrolytes:</strong> Na, K, Ca, Mg abnormalities</li>
                            <li><strong>Tox screen:</strong> Drugs of abuse, medications</li>
                            <li><strong>CBC:</strong> Infection, anemia</li>
                            <li><strong>LFTs/RFTs:</strong> Liver/renal dysfunction</li>
                        </ul>
                    </div>
                    <div>
                        <h3 class="font-bold text-xl mb-3 text-green-800"><i class="fas fa-brain mr-2"></i>Imaging
                            Studies</h3>
                        <ul class="list-disc pl-5 space-y-2">
                            <li><strong>CT brain:</strong> First-line for acute changes, trauma</li>
                            <li><strong>MRI brain:</strong> Preferred for epilepsy evaluation</li>
                            <li><strong>EEG:</strong> Confirms seizure activity, guides therapy</li>
                            <li><strong>LP:</strong> If meningitis/encephalitis suspected</li>
                        </ul>
                    </div>
                </div>

                <div class="icon-container">
                    <div class="icon-card" data-on-click="showDiagnosticDetails('provoked')" role="button" tabindex="0"
                        aria-label="View details">
                        <i class="fas fa-flask text-red-500"></i>
                        <h3 class="font-bold text-xl">Provoked Seizures</h3>
                        <p>Acute causes</p>
                    </div>
                    <div class="icon-card" data-on-click="showDiagnosticDetails('epilepsy')" role="button" tabindex="0"
                        aria-label="View details">
                        <i class="fas fa-brain text-blue-500"></i>
                        <h3 class="font-bold text-xl">Epilepsy Evaluation</h3>
                        <p>Chronic seizure disorder</p>
                    </div>
                    <div class="icon-card" data-on-click="showDiagnosticDetails('driving')" role="button" tabindex="0"
                        aria-label="View details">
                        <i class="fas fa-car text-green-500"></i>
                        <h3 class="font-bold text-xl">Driving Restrictions</h3>
                        <p>Legal considerations</p>
                    </div>
                </div>
                <div id="diagnostic-details" class="mt-6 transition-all duration-500"></div>
                <div class="flex justify-between mt-8">
                    <button class="btn btn-secondary" data-on-click="prevSlide()"><i class="fas fa-arrow-left"></i>
                        Previous</button>
                    <button class="btn" data-on-click="nextSlide()">Next <i class="fas fa-arrow-right"></i></button>
                </div>
            </div>
        </div>
    </div>

    <!-- Slide 6: Special Considerations -->
    <div class="slide" id="slide6">
        <div class="container">
            <div class="header">
                <h1>Special Considerations</h1>
                <p>Unique Patient Populations and Situations</p>
            </div>
            <div class="content">
                <h2 class="section-title">Tailored Management Approaches</h2>

                <div class="icon-container">
                    <div class="icon-card" data-on-click="showSpecialDetails('pregnancy')" role="button" tabindex="0"
                        aria-label="View details">
                        <i class="fas fa-baby-carriage text-pink-500"></i>
                        <h3 class="font-bold text-xl">Pregnancy</h3>
                        <p>Fetal considerations</p>
                    </div>
                    <div class="icon-card" data-on-click="showSpecialDetails('elderly')" role="button" tabindex="0"
                        aria-label="View details">
                        <i class="fas fa-user-clock text-purple-500"></i>
                        <h3 class="font-bold text-xl">Elderly</h3>
                        <p>Comorbidities and trauma</p>
                    </div>
                    <div class="icon-card" data-on-click="showSpecialDetails('alcohol')" role="button" tabindex="0"
                        aria-label="View details">
                        <i class="fas fa-wine-glass text-orange-500"></i>
                        <h3 class="font-bold text-xl">Alcohol Withdrawal</h3>
                        <p>Seizures and delirium tremens</p>
                    </div>
                    <div class="icon-card" data-on-click="showSpecialDetails('pseudoseizures')" role="button" tabindex="0"
                        aria-label="View details">
                        <i class="fas fa-theater-masks text-red-500"></i>
                        <h3 class="font-bold text-xl">Pseudoseizures</h3>
                        <p>Psychogenic nonepileptic seizures</p>
                    </div>
                </div>
                <div id="special-details" class="mt-6 transition-all duration-500"></div>

                <div class="highlight-box mt-6">
                    <h3 class="font-bold text-lg"><i class="fas fa-balance-scale"></i> Risk Stratification</h3>
                    <p><strong>High-risk features for seizure recurrence:</strong> Abnormal EEG, focal neurological
                        findings, significant brain imaging abnormalities, or family history of epilepsy. These features
                        support urgent neurology follow-up and shared decision-making about starting maintenance
                        antiseizure medication.</p>
                </div>
                <div class="flex justify-between mt-8">
                    <button class="btn btn-secondary" data-on-click="prevSlide()"><i class="fas fa-arrow-left"></i>
                        Previous</button>
                    <button class="btn" data-on-click="startQuiz()">Take the Quiz <i
                            class="fas fa-question-circle"></i></button>
                </div>
            </div>
        </div>
    </div>

    <!-- Slide 7: Status Epilepticus Protocol -->
    <div class="slide" id="slide7">
        <div class="container">
            <div class="header">
                <h1><i class="fas fa-exclamation-circle"></i> Status Epilepticus</h1>
                <p>Time-Critical Emergency Management</p>
            </div>
            <div class="content">
                <h2 class="section-title">Definition & Timeline</h2>
                <div class="highlight-box danger mb-6">
                    <p><strong>Status Epilepticus:</strong> Continuous seizure activity >5 minutes OR two or more
                        seizures without full recovery between them.</p>
                </div>
                <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                    <div class="bg-red-50 p-4 rounded-lg border-l-4 border-red-500">
                        <h3 class="font-bold text-red-800">0-5 Minutes</h3>
                        <p class="text-sm">Stabilization phase: ABCs, IV access, glucose, vitals</p>
                    </div>
                    <div class="bg-orange-50 p-4 rounded-lg border-l-4 border-orange-500">
                        <h3 class="font-bold text-orange-800">5-20 Minutes</h3>
                        <p class="text-sm">First-line therapy: Benzodiazepines</p>
                    </div>
                    <div class="bg-purple-50 p-4 rounded-lg border-l-4 border-purple-500">
                        <h3 class="font-bold text-purple-800">20-40 Minutes</h3>
                        <p class="text-sm">Second-line therapy: IV antiepileptics</p>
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

    <!-- Slide 8: First-Line Treatment -->
    <div class="slide" id="slide8">
        <div class="container">
            <div class="header">
                <h1><i class="fas fa-syringe"></i> First-Line Treatment</h1>
                <p>Benzodiazepines for Seizure Termination</p>
            </div>
            <div class="content">
                <h2 class="section-title">Benzodiazepine Options</h2>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div class="card border-l-4 border-green-500">
                        <h3 class="font-bold text-green-700 mb-3"><i class="fas fa-check-circle"></i> Lorazepam
                            (Preferred IV)</h3>
                        <ul class="space-y-2 text-gray-700">
                            <li>• <strong>Dose:</strong> 0.1 mg/kg IV (max 4 mg)</li>
                            <li>• <strong>Onset:</strong> 2-3 minutes</li>
                            <li>• <strong>Duration:</strong> Longer anticonvulsant effect than diazepam</li>
                            <li>• May repeat once in 5-10 minutes</li>
                        </ul>
                    </div>
                    <div class="card border-l-4 border-blue-500">
                        <h3 class="font-bold text-blue-700 mb-3"><i class="fas fa-notes-medical"></i> Midazolam (IM
                            Option)</h3>
                        <ul class="space-y-2 text-gray-700">
                            <li>• <strong>Dose:</strong> 10 mg IM (>40kg) or 0.2 mg/kg</li>
                            <li>• <strong>Onset:</strong> 5 minutes</li>
                            <li>• Preferred when no IV access</li>
                            <li>• Also: intranasal, buccal routes available</li>
                        </ul>
                    </div>
                </div>
                <div class="highlight-box warning mt-6">
                    <p><strong>Key Point:</strong> Respiratory depression risk increases with repeat dosing. Have airway
                        management equipment ready.</p>
                </div>
                <div class="flex justify-between mt-8">
                    <button class="btn btn-secondary" data-on-click="prevSlide()"><i class="fas fa-arrow-left"></i>
                        Previous</button>
                    <button class="btn" data-on-click="nextSlide()">Next <i class="fas fa-arrow-right"></i></button>
                </div>
            </div>
        </div>
    </div>

    <!-- Slide 9: Second-Line Treatment -->
    <div class="slide" id="slide9">
        <div class="container">
            <div class="header">
                <h1><i class="fas fa-pills"></i> Second-Line Treatment</h1>
                <p>IV Antiepileptic Medications</p>
            </div>
            <div class="content">
                <h2 class="section-title">After Benzodiazepine Failure</h2>
                <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                    <div class="card border-l-4 border-purple-500">
                        <h3 class="font-bold text-purple-700 mb-2">Levetiracetam</h3>
                        <p class="text-sm text-gray-600 mb-2">60 mg/kg IV (max 4500 mg)</p>
                        <ul class="text-xs text-gray-600">
                            <li>• Fewest drug interactions</li>
                            <li>• No cardiac monitoring needed</li>
                            <li>• Safe in liver disease</li>
                        </ul>
                    </div>
                    <div class="card border-l-4 border-blue-500">
                        <h3 class="font-bold text-blue-700 mb-2">Fosphenytoin</h3>
                        <p class="text-sm text-gray-600 mb-2">20 mg PE/kg IV (max 150 mg PE/min)</p>
                        <ul class="text-xs text-gray-600">
                            <li>• Longstanding second-line option</li>
                            <li>• Requires cardiac monitoring</li>
                            <li>• Avoid in heart block</li>
                        </ul>
                    </div>
                    <div class="card border-l-4 border-green-500">
                        <h3 class="font-bold text-green-700 mb-2">Valproate</h3>
                        <p class="text-sm text-gray-600 mb-2">40 mg/kg IV (max 3000 mg)</p>
                        <ul class="text-xs text-gray-600">
                            <li>• Broad spectrum</li>
                            <li>• Avoid in pregnancy</li>
                            <li>• Caution in liver disease</li>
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

    <!-- Slide 10: Refractory Status Epilepticus -->
    <div class="slide" id="slide10">
        <div class="container">
            <div class="header">
                <h1><i class="fas fa-exclamation-triangle"></i> Refractory Status Epilepticus</h1>
                <p>When Standard Treatment Fails</p>
            </div>
            <div class="content">
                <h2 class="section-title">Anesthetic Agents for RSE</h2>
                <div class="highlight-box danger mb-6">
                    <p><strong>Definition:</strong> Seizures continuing after adequate doses of first and second-line
                        agents (usually >60 minutes). Requires ICU admission and continuous EEG monitoring.</p>
                </div>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div class="card border-l-4 border-red-500">
                        <h3 class="font-bold text-red-700 mb-3"><i class="fas fa-pump-medical"></i> Propofol</h3>
                        <ul class="space-y-2 text-gray-700 text-sm">
                            <li>• Loading: 1-2 mg/kg bolus</li>
                            <li>• Infusion: 20-65 mcg/kg/min</li>
                            <li>• Risk: Propofol infusion syndrome</li>
                        </ul>
                    </div>
                    <div class="card border-l-4 border-purple-500">
                        <h3 class="font-bold text-purple-700 mb-3"><i class="fas fa-vial"></i> Midazolam Infusion</h3>
                        <ul class="space-y-2 text-gray-700 text-sm">
                            <li>• Loading: 0.2 mg/kg bolus</li>
                            <li>• Infusion: 0.05-2 mg/kg/hr</li>
                            <li>• Risk: Tachyphylaxis</li>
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

    <!-- Slide 11: EEG and Monitoring -->
    <div class="slide" id="slide11">
        <div class="container">
            <div class="header">
                <h1><i class="fas fa-wave-square"></i> EEG & Monitoring</h1>
                <p>Electroencephalography in Seizure Management</p>
            </div>
            <div class="content">
                <h2 class="section-title">When to Order EEG</h2>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div class="card border-l-4 border-blue-500">
                        <h3 class="font-bold text-blue-700 mb-3">Urgent EEG Indications</h3>
                        <ul class="space-y-2 text-gray-700">
                            <li>• Suspected nonconvulsive status epilepticus</li>
                            <li>• Prolonged post-ictal state (>30 min)</li>
                            <li>• Unexplained altered mental status</li>
                            <li>• Post-cardiac arrest patients</li>
                        </ul>
                    </div>
                    <div class="card border-l-4 border-green-500">
                        <h3 class="font-bold text-green-700 mb-3">EEG Findings</h3>
                        <ul class="space-y-2 text-gray-700">
                            <li>• Epileptiform discharges</li>
                            <li>• Periodic lateralized patterns (PLEDs)</li>
                            <li>• Continuous seizure activity</li>
                            <li>• Burst suppression in RSE</li>
                        </ul>
                    </div>
                </div>
                <div class="highlight-box info mt-6">
                    <p><strong>NCSE:</strong> Consider nonconvulsive status in any ICU patient with unexplained altered
                        consciousness. May represent 20-30% of status epilepticus cases.</p>
                </div>
                <div class="flex justify-between mt-8">
                    <button class="btn btn-secondary" data-on-click="prevSlide()"><i class="fas fa-arrow-left"></i>
                        Previous</button>
                    <button class="btn" data-on-click="nextSlide()">Next <i class="fas fa-arrow-right"></i></button>
                </div>
            </div>
        </div>
    </div>

    <!-- Slide 12: Antiepileptic Drug Selection -->
    <div class="slide" id="slide12">
        <div class="container">
            <div class="header">
                <h1><i class="fas fa-prescription-bottle-alt"></i> AED Selection</h1>
                <p>Choosing the Right Maintenance Therapy</p>
            </div>
            <div class="content">
                <h2 class="section-title">Common Antiepileptic Drugs</h2>
                <table class="w-full border-collapse mb-6">
                    <thead class="bg-gray-100">
                        <tr>
                            <th class="p-2 text-left border">Drug</th>
                            <th class="p-2 text-left border">Seizure Type</th>
                            <th class="p-2 text-left border">Key Considerations</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td class="p-2 border font-bold">Levetiracetam</td>
                            <td class="p-2 border">Focal, generalized</td>
                            <td class="p-2 border">First-line, minimal interactions</td>
                        </tr>
                        <tr>
                            <td class="p-2 border font-bold">Lamotrigine</td>
                            <td class="p-2 border">Focal, generalized</td>
                            <td class="p-2 border">Safe in pregnancy, rash risk</td>
                        </tr>
                        <tr>
                            <td class="p-2 border font-bold">Valproate</td>
                            <td class="p-2 border">Generalized</td>
                            <td class="p-2 border">Avoid in pregnancy, weight gain</td>
                        </tr>
                        <tr>
                            <td class="p-2 border font-bold">Carbamazepine</td>
                            <td class="p-2 border">Focal seizures</td>
                            <td class="p-2 border">Many drug interactions</td>
                        </tr>
                    </tbody>
                </table>
                <div class="flex justify-between mt-8">
                    <button class="btn btn-secondary" data-on-click="prevSlide()"><i class="fas fa-arrow-left"></i>
                        Previous</button>
                    <button class="btn" data-on-click="nextSlide()">Next <i class="fas fa-arrow-right"></i></button>
                </div>
            </div>
        </div>
    </div>

    <!-- Slide 13: Pediatric Seizures -->
    <div class="slide" id="slide13">
        <div class="container">
            <div class="header">
                <h1><i class="fas fa-child"></i> Pediatric Seizures</h1>
                <p>Special Considerations in Children</p>
            </div>
            <div class="content">
                <h2 class="section-title">Age-Specific Considerations</h2>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div class="card border-l-4 border-red-500">
                        <h3 class="font-bold text-red-700 mb-3"><i class="fas fa-thermometer-full"></i> Febrile Seizures
                        </h3>
                        <ul class="space-y-2 text-gray-700 text-sm">
                            <li>• Age 6 months to 5 years</li>
                            <li>• Temperature >38°C</li>
                            <li>• Simple: &lt;15 min, generalized, single</li>
                            <li>• Complex: >15 min, focal, or multiple</li>
                            <li>• Usually benign prognosis</li>
                        </ul>
                    </div>
                    <div class="card border-l-4 border-blue-500">
                        <h3 class="font-bold text-blue-700 mb-3"><i class="fas fa-syringe"></i> Pediatric Dosing</h3>
                        <ul class="space-y-2 text-gray-700 text-sm">
                            <li>• Lorazepam: 0.1 mg/kg IV</li>
                            <li>• Midazolam: 0.2 mg/kg IM/IN</li>
                            <li>• Diazepam PR: 0.5 mg/kg</li>
                            <li>• Levetiracetam: 40-60 mg/kg IV</li>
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

    <!-- Slide 14: Pregnancy & Seizures -->
    <div class="slide" id="slide14">
        <div class="container">
            <div class="header">
                <h1><i class="fas fa-baby"></i> Pregnancy & Seizures</h1>
                <p>Managing Epilepsy in Pregnant Women</p>
            </div>
            <div class="content">
                <h2 class="section-title">Pregnancy Considerations</h2>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div class="card border-l-4 border-pink-500">
                        <h3 class="font-bold text-pink-700 mb-3">Eclampsia vs Epilepsy</h3>
                        <ul class="space-y-2 text-gray-700 text-sm">
                            <li>• Eclampsia: >20 weeks gestation</li>
                            <li>• Check BP, proteinuria, edema</li>
                            <li>• Treat with IV magnesium sulfate</li>
                            <li>• Consider delivery if near term</li>
                        </ul>
                    </div>
                    <div class="card border-l-4 border-purple-500">
                        <h3 class="font-bold text-purple-700 mb-3">Safe AEDs in Pregnancy</h3>
                        <ul class="space-y-2 text-gray-700 text-sm">
                            <li>• <strong>Safer:</strong> Lamotrigine, levetiracetam</li>
                            <li>• <strong>Avoid:</strong> Valproate (NTD risk)</li>
                            <li>• Folic acid supplementation before conception when possible (at least 0.4 mg/day is commonly recommended)</li>
                            <li>• Avoid blanket medication changes without neurology and obstetric input</li>
                        </ul>
                    </div>
                </div>
                <div class="highlight-box danger mt-6">
                    <p><strong>Eclampsia:</strong> Magnesium sulfate 4-6g IV loading dose, then 1-2g/hr infusion.
                        Monitor for magnesium toxicity.</p>
                </div>
                <div class="flex justify-between mt-8">
                    <button class="btn btn-secondary" data-on-click="prevSlide()"><i class="fas fa-arrow-left"></i>
                        Previous</button>
                    <button class="btn" data-on-click="nextSlide()">Next <i class="fas fa-arrow-right"></i></button>
                </div>
            </div>
        </div>
    </div>

    <!-- Slide 15: Disposition & Discharge -->
    <div class="slide" id="slide15">
        <div class="container">
            <div class="header">
                <h1><i class="fas fa-door-open"></i> Disposition</h1>
                <p>When to Admit vs Discharge</p>
            </div>
            <div class="content">
                <h2 class="section-title">Decision Making</h2>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div class="card border-l-4 border-red-500">
                        <h3 class="font-bold text-red-700 mb-3"><i class="fas fa-hospital"></i> Admit</h3>
                        <ul class="space-y-2 text-gray-700 text-sm">
                            <li>• Status epilepticus</li>
                            <li>• First seizure with abnormal workup</li>
                            <li>• Persistent altered mental status</li>
                            <li>• Need for AED titration</li>
                            <li>• Acute intracranial pathology</li>
                        </ul>
                    </div>
                    <div class="card border-l-4 border-green-500">
                        <h3 class="font-bold text-green-700 mb-3"><i class="fas fa-home"></i> Discharge</h3>
                        <ul class="space-y-2 text-gray-700 text-sm">
                            <li>• Known epilepsy, back to baseline</li>
                            <li>• Simple febrile seizure</li>
                            <li>• Therapeutic AED levels</li>
                            <li>• Normal workup (if done)</li>
                            <li>• Reliable follow-up arranged</li>
                        </ul>
                    </div>
                </div>
                <div class="highlight-box warning mt-6">
                    <p><strong>Driving Restrictions:</strong> Advise patients not to drive, swim alone, or operate heavy
                        machinery until cleared by neurology. Laws vary by state/country.</p>
                </div>
                <div class="flex justify-between mt-8">
                    <button class="btn btn-secondary" data-on-click="prevSlide()"><i class="fas fa-arrow-left"></i>
                        Previous</button>
                    <button class="btn" data-on-click="nextSlide()">Next <i class="fas fa-arrow-right"></i></button>
                </div>
            </div>
        </div>
    </div>

    <!-- Slide 16: Prognosis & SUDEP -->
    <div class="slide" id="slide16">
        <div class="container">
            <div class="header">
                <h1><i class="fas fa-chart-line"></i> Prognosis & SUDEP</h1>
                <p>Long-Term Outcomes</p>
            </div>
            <div class="content">
                <h2 class="section-title">Outcomes & Risk Factors</h2>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div class="card border-l-4 border-blue-500">
                        <h3 class="font-bold text-blue-700 mb-3">Seizure Recurrence Risk</h3>
                        <ul class="space-y-2 text-gray-700 text-sm">
                            <li>• First unprovoked seizure: 40-50% recurrence</li>
                            <li>• Higher if abnormal EEG or imaging</li>
                            <li>• 70% controlled with first AED</li>
                            <li>• 20% become drug-resistant</li>
                        </ul>
                    </div>
                    <div class="card border-l-4 border-red-500">
                        <h3 class="font-bold text-red-700 mb-3"><i class="fas fa-exclamation-circle"></i> SUDEP</h3>
                        <ul class="space-y-2 text-gray-700 text-sm">
                            <li>• Sudden Unexpected Death in Epilepsy</li>
                            <li>• Risk: 1:1000 patient-years</li>
                            <li>• Higher with uncontrolled seizures</li>
                            <li>• Medication adherence crucial</li>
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

    <!-- Slide 17: Key Pearls -->
    <div class="slide" id="slide17">
        <div class="container">
            <div class="header">
                <h1><i class="fas fa-gem"></i> Clinical Pearls</h1>
                <p>High-Yield Points</p>
            </div>
            <div class="content">
                <h2 class="section-title">Don't Forget!</h2>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div class="bg-red-50 p-4 rounded-lg border-l-4 border-red-500">
                        <p><strong>1.</strong> Check glucose immediately - hypoglycemia is treatable</p>
                    </div>
                    <div class="bg-orange-50 p-4 rounded-lg border-l-4 border-orange-500">
                        <p><strong>2.</strong> Status epilepticus is defined at 5 minutes - don't wait</p>
                    </div>
                    <div class="bg-blue-50 p-4 rounded-lg border-l-4 border-blue-500">
                        <p><strong>3.</strong> Consider non-convulsive status in altered patients</p>
                    </div>
                    <div class="bg-green-50 p-4 rounded-lg border-l-4 border-green-500">
                        <p><strong>4.</strong> Benzodiazepines work better when given early</p>
                    </div>
                    <div class="bg-purple-50 p-4 rounded-lg border-l-4 border-purple-500">
                        <p><strong>5.</strong> Alcohol withdrawal is a common cause - consider thiamine</p>
                    </div>
                    <div class="bg-pink-50 p-4 rounded-lg border-l-4 border-pink-500">
                        <p><strong>6.</strong> In pregnancy, think eclampsia first if >20 weeks</p>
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

    <!-- Slide 18: Summary -->
    <div class="slide" id="slide18">
        <div class="container">
            <div class="header">
                <h1><i class="fas fa-clipboard-list"></i> Summary</h1>
                <p>Key Takeaways</p>
            </div>
            <div class="content">
                <h2 class="section-title">Seizure Management Algorithm</h2>
                <div class="grid grid-cols-1 md:grid-cols-4 gap-4">
                    <div class="bg-gradient-to-r from-red-100 to-red-50 p-4 rounded-lg text-center">
                        <div
                            class="bg-red-500 text-white rounded-full w-10 h-10 mx-auto mb-2 flex items-center justify-center font-bold">
                            1</div>
                        <h4 class="font-bold text-red-800">Stabilize</h4>
                        <p class="text-sm">ABCs, vitals, glucose, IV access</p>
                    </div>
                    <div class="bg-gradient-to-r from-orange-100 to-orange-50 p-4 rounded-lg text-center">
                        <div
                            class="bg-orange-500 text-white rounded-full w-10 h-10 mx-auto mb-2 flex items-center justify-center font-bold">
                            2</div>
                        <h4 class="font-bold text-orange-800">Benzodiazepines</h4>
                        <p class="text-sm">Lorazepam 0.1 mg/kg IV or midazolam IM</p>
                    </div>
                    <div class="bg-gradient-to-r from-purple-100 to-purple-50 p-4 rounded-lg text-center">
                        <div
                            class="bg-purple-500 text-white rounded-full w-10 h-10 mx-auto mb-2 flex items-center justify-center font-bold">
                            3</div>
                        <h4 class="font-bold text-purple-800">Second-Line</h4>
                        <p class="text-sm">Levetiracetam, fosphenytoin, or valproate</p>
                    </div>
                    <div class="bg-gradient-to-r from-blue-100 to-blue-50 p-4 rounded-lg text-center">
                        <div
                            class="bg-blue-500 text-white rounded-full w-10 h-10 mx-auto mb-2 flex items-center justify-center font-bold">
                            4</div>
                        <h4 class="font-bold text-blue-800">Refractory SE</h4>
                        <p class="text-sm">Anesthetic agents + ICU + continuous EEG</p>
                    </div>
                </div>
                <div class="flex justify-between mt-8">
                    <button class="btn btn-secondary" data-on-click="prevSlide()"><i class="fas fa-arrow-left"></i>
                        Previous</button>
                    <button class="btn" data-on-click="showSlide(19)">Take the Quiz <i
                            class="fas fa-question-circle"></i></button>
                </div>
            </div>
        </div>
    </div>

    <!-- Slide 19: Quiz Question 1 -->
    <div class="slide" id="slide19">
        <div class="container">
            <div class="header">
                <h1>Quiz Question 1</h1>
                <p>Status Epilepticus Management</p>
            </div>
            <div class="content">
                <h2 class="section-title">What is the most appropriate first-line treatment for a patient in status
                    epilepticus?</h2>
                <div class="quiz-option" data-on-click="selectQuizAnswer(this, 0, 1)">
                    <span class="font-bold mr-3">A.</span> Phenytoin 20 mg/kg IV
                </div>
                <div class="quiz-option" data-on-click="selectQuizAnswer(this, 1, 1)">
                    <span class="font-bold mr-3">B.</span> Lorazepam 0.1 mg/kg IV
                </div>
                <div class="quiz-option" data-on-click="selectQuizAnswer(this, 2, 1)">
                    <span class="font-bold mr-3">C.</span> Levetiracetam 40 mg/kg IV
                </div>
                <div class="quiz-option" data-on-click="selectQuizAnswer(this, 3, 1)">
                    <span class="font-bold mr-3">D.</span> Propofol infusion
                </div>

                <div id="quizExplanation1" class="quiz-explanation" style="display: none;">
                    <h4>Correct! Lorazepam 0.1 mg/kg IV</h4>
                    <p>Correct. A benzodiazepine is first-line treatment for convulsive status epilepticus. Lorazepam is
                        a common IV choice, while diazepam or IM/IN midazolam are also acceptable depending on access
                        and setting.</p>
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

    <!-- Slide 20: Quiz Question 2 -->
    <div class="slide" id="slide20">
        <div class="container">
            <div class="header">
                <h1>Quiz Question 2</h1>
                <p>Definitions</p>
            </div>
            <div class="content">
                <h2 class="section-title">Which of the following is considered status epilepticus?</h2>
                <div class="quiz-option" data-on-click="selectQuizAnswer(this, 0, 2)">
                    <span class="font-bold mr-3">A.</span> Seizure lasting 6 minutes
                </div>
                <div class="quiz-option" data-on-click="selectQuizAnswer(this, 1, 2)">
                    <span class="font-bold mr-3">B.</span> Two seizures without recovery between them
                </div>
                <div class="quiz-option" data-on-click="selectQuizAnswer(this, 2, 2)">
                    <span class="font-bold mr-3">C.</span> Seizure lasting 5 minutes
                </div>
                <div class="quiz-option" data-on-click="selectQuizAnswer(this, 3, 2)">
                    <span class="font-bold mr-3">D.</span> All of the above
                </div>

                <div id="quizExplanation2" class="quiz-explanation" style="display: none;">
                    <h4>Correct! All of the above</h4>
                    <p>Correct. Status epilepticus is defined as a seizure lasting longer than 5 minutes, or two or more
                        seizures without full recovery of consciousness between them.</p>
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

    <!-- Slide 21: Quiz Question 3 -->
    <div class="slide" id="slide21">
        <div class="container">
            <div class="header">
                <h1>Quiz Question 3</h1>
                <p>Etiology</p>
            </div>
            <div class="content">
                <h2 class="section-title">Which of the following is a common provoked cause of seizures in adults?</h2>
                <div class="quiz-option" data-on-click="selectQuizAnswer(this, 0, 3)">
                    <span class="font-bold mr-3">A.</span> Epilepsy
                </div>
                <div class="quiz-option" data-on-click="selectQuizAnswer(this, 1, 3)">
                    <span class="font-bold mr-3">B.</span> Alcohol withdrawal
                </div>
                <div class="quiz-option" data-on-click="selectQuizAnswer(this, 2, 3)">
                    <span class="font-bold mr-3">C.</span> Traumatic brain injury
                </div>
                <div class="quiz-option" data-on-click="selectQuizAnswer(this, 3, 3)">
                    <span class="font-bold mr-3">D.</span> Electrolyte abnormalities
                </div>

                <div id="quizExplanation3" class="quiz-explanation" style="display: none;">
                    <h4>Correct! Alcohol withdrawal</h4>
                    <p>Correct. Alcohol withdrawal is a common provoked cause of adult seizures and should be considered
                        alongside metabolic derangements, toxins, infection, and structural brain disease.</p>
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

    <!-- Slide 22: Quiz Question 4 -->
    <div class="slide" id="slide22">
        <div class="container">
            <div class="header">
                <h1>Quiz Question 4</h1>
                <p>Special Populations</p>
            </div>
            <div class="content">
                <h2 class="section-title">Which antiepileptic medication can be safely used in pregnant women with
                    seizures?</h2>
                <div class="quiz-option" data-on-click="selectQuizAnswer(this, 0, 4)">
                    <span class="font-bold mr-3">A.</span> Valproic acid
                </div>
                <div class="quiz-option" data-on-click="selectQuizAnswer(this, 1, 4)">
                    <span class="font-bold mr-3">B.</span> Carbamazepine
                </div>
                <div class="quiz-option" data-on-click="selectQuizAnswer(this, 2, 4)">
                    <span class="font-bold mr-3">C.</span> Lamotrigine
                </div>
                <div class="quiz-option" data-on-click="selectQuizAnswer(this, 3, 4)">
                    <span class="font-bold mr-3">D.</span> Topiramate
                </div>

                <div id="quizExplanation4" class="quiz-explanation" style="display: none;">
                    <h4>Correct! Lamotrigine</h4>
                    <p>Correct. Lamotrigine is considered relatively safe in pregnancy and is often preferred for women
                        of childbearing age with epilepsy.</p>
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

    <!-- Slide 23: Quiz Question 5 -->
    <div class="slide" id="slide23">
        <div class="container">
            <div class="header">
                <h1>Quiz Question 5</h1>
                <p>Diagnostics</p>
            </div>
            <div class="content">
                <h2 class="section-title">Which study is most important when non-convulsive status epilepticus is
                    suspected?</h2>
                <div class="quiz-option" data-on-click="selectQuizAnswer(this, 0, 5)">
                    <span class="font-bold mr-3">A.</span> Head CT alone
                </div>
                <div class="quiz-option" data-on-click="selectQuizAnswer(this, 1, 5)">
                    <span class="font-bold mr-3">B.</span> Routine ECG
                </div>
                <div class="quiz-option" data-on-click="selectQuizAnswer(this, 2, 5)">
                    <span class="font-bold mr-3">C.</span> Urgent EEG or continuous EEG monitoring
                </div>
                <div class="quiz-option" data-on-click="selectQuizAnswer(this, 3, 5)">
                    <span class="font-bold mr-3">D.</span> Lumbar puncture before EEG
                </div>

                <div id="quizExplanation5" class="quiz-explanation" style="display: none;">
                    <h4>Correct! Urgent EEG or continuous EEG monitoring</h4>
                    <p>Correct. Suspected non-convulsive status epilepticus requires urgent EEG evaluation, often with
                        continuous monitoring in higher-risk or critically ill patients, because clinical examination
                        alone can miss ongoing electrographic seizures.</p>
                </div>

                <div class="nav-buttons">
                    <button class="btn btn-secondary" data-on-click="prevSlide()"><i class="fas fa-arrow-left"></i>
                        Previous</button>
                    <button class="btn" id="nextBtn5" data-on-click="showSlide(24)" style="display: none;">Complete Course <i
                            class="fas fa-trophy"></i></button>
                </div>
            </div>
        </div>
    </div>

    <!-- Slide 24: Completion -->
    <div class="slide" id="slide24">
        <div class="container">
            <div class="header">
                <h1>Course Completed!</h1>
                <p>Seizures - References & Final Assessment</p>
            </div>
            <div class="content">
                <h2 class="section-title">Key Guidelines and Studies</h2>
                <div class="grid grid-cols-2 gap-6 mb-8">
                    <div class="bg-blue-50 p-4 rounded-lg">
                        <h4 class="font-bold text-blue-800">Seizure Guidelines (AES/NCS)</h4>
                        <ul class="space-y-1 text-sm">
                            <li>• Status Epilepticus Algorithm</li>
                            <li>• EEG Monitoring Standards</li>
                            <li>• Refractory Seizure Mgmt</li>
                        </ul>
                    </div>
                    <div class="bg-green-50 p-4 rounded-lg">
                        <h4 class="font-bold text-green-800">Pharmacology Updates</h4>
                        <ul class="space-y-1 text-sm">
                            <li>• Benzodiazepine Dosing</li>
                            <li>• Second-Line Agents (Levetiracetam)</li>
                            <li>• Propofol/Midazolam Infusions</li>
                        </ul>
                    </div>
                </div>

                <div class="icon-container mb-8">
                    <div class="icon-card">
                        <i class="fas fa-brain text-purple-500"></i>
                        <h3 class="font-bold text-xl mb-2">Neurological Mastery</h3>
                        <p>Comprehensive approach to status epilepticus and seizure management</p>
                    </div>
                    <div class="icon-card">
                        <i class="fas fa-bolt text-yellow-500"></i>
                        <h3 class="font-bold text-xl mb-2">Rapid Response</h3>
                        <p>Enhanced ability to stabilize and treat acute seizures effectively</p>
                    </div>
                    <div class="icon-card">
                        <i class="fas fa-user-md text-blue-500"></i>
                        <h3 class="font-bold text-xl mb-2">Patient Safety</h3>
                        <p>Critical care monitoring and airway protection during seizures</p>
                    </div>
                </div>

                <div class="text-center">
                    <div class="bg-green-50 p-8 rounded-lg mb-6">
                        <i class="fas fa-trophy text-6xl text-green-600 mb-4"></i>
                        <h2 class="text-2xl font-bold text-green-800 mb-2">Congratulations!</h2>
                        <p class="text-lg text-green-700">You have successfully completed the Seizures course.</p>
                    </div>
                    <button class="btn js-complete-btn" data-on-click="handleCourseCompletion()">Complete Course</button>
                </div>
                <div class="text-center mt-8 text-sm text-gray-500">
                    <p>This course is based on current evidence-based guidelines (AAN, AES, ILAE, ACEP) and best practices in emergency medicine as of 2026.</p>
                </div>
                                <div class="card mt-4">
                    <h4 class="font-bold mb-3"><i class="fas fa-diagram-project"></i> Clinical algorithm table</h4>
                    <table style="width:100%; border-collapse: collapse;">
                        <tbody>
                            <tr>
                                <td style="padding:0.75rem; border-bottom:1px solid #e5e7eb; width:34%;"><strong>Convulsion lasting 5 minutes or more</strong></td>
                                <td style="padding:0.75rem; border-bottom:1px solid #e5e7eb;">Treat as status epilepticus with benzodiazepine first</td>
                            </tr>
                            <tr>
                                <td style="padding:0.75rem; border-bottom:1px solid #e5e7eb; width:34%;"><strong>Still seizing after first-line therapy</strong></td>
                                <td style="padding:0.75rem; border-bottom:1px solid #e5e7eb;">Move quickly to second-line antiseizure medication</td>
                            </tr>
                            <tr>
                                <td style="padding:0.75rem; border-bottom:1px solid #e5e7eb; width:34%;"><strong>Airway compromise or refractory seizure</strong></td>
                                <td style="padding:0.75rem; border-bottom:1px solid #e5e7eb;">Prepare for intubation and ICU-level management</td>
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
        const totalSlides = 24;

        function updateProgress() {
            const progressFill = document.querySelector('.progress-fill');
            if (progressFill) {
                const percentage = ((currentSlide - 1) / (totalSlides - 1)) * 100;
                progressFill.style.width = `${percentage}%`;
            }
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
            if (currentSlide < totalSlides) {
                showSlide(currentSlide + 1);
            }
        }

        function prevSlide() {
            if (currentSlide > 1) {
                showSlide(currentSlide - 1);
            }
        }

        function selectQuizAnswer(element, selectedIndex, questionNumber) {
            const options = element.parentNode.querySelectorAll('.quiz-option');
            const correctAnswers = [1, 3, 1, 2, 2]; // Correct answers (0-indexed)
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

        function resetPresentation() {
            document.getElementById('class-details').innerHTML = '';
            document.getElementById('assessment-details').innerHTML = '';
            document.getElementById('mgmt-details').innerHTML = '';
            document.getElementById('diagnostic-details').innerHTML = '';
            document.getElementById('special-details').innerHTML = '';
            document.getElementById('author-box').style.display = 'flex';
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

        function showCopyrightInfo() {
            alert('© 2026 Emergency Medicine Education Platform\n\nAll content is for educational purposes only and is not intended as medical advice.\n\nCreated by AAliMD 🇸🇦\n\nReferences and guidelines cited are current as of 2026.');
        }

        document.addEventListener('DOMContentLoaded', () => {
            showSlide(1);
        });
    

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
</body>

</html>
