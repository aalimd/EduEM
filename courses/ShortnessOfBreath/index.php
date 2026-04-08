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
$courseTitle = 'Shortness of Breath Management';
$courseSubtitle = 'Evaluation & Treatment of Dyspnea in Emergency Medicine';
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
        /* =====================================================
           THEME CONFIGURATION - CHANGE COLORS HERE
           ===================================================== */
        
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
            box-shadow: 0 4px 12px rgba(59, 130, 246, 0.4);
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
            --primary: #3b82f6;
            --secondary: #4b5563;
            --success: #22c55e;
            --warning: #f59e0b;
            --info: #06b6d4;
            --light: #fefefe;
            --dark: #0f172a;
            --accent: #9ca3af;
            --course-id:
                <?php echo (int) ($course_id ?? 0); ?>
            ;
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
                <h1><i class="fas fa-graduation-cap pulse"></i> <?php echo htmlspecialchars($courseTitle); ?></h1>
                <p><?php echo htmlspecialchars($courseSubtitle); ?></p>
            </div>
            <div class="content">
                <h2 class="section-title">Educational Objectives</h2>
                <p class="text-lg text-gray-600 mb-6">This comprehensive course covers dyspnea evaluation and management
                    in emergency medicine. By the end of this course, you will be able to:</p>
                <div class="icon-container">
                    <div class="icon-card">
                        <i class="fas fa-brain text-blue-500"></i>
                        <h3 class="font-bold text-xl mb-2">Master Differential Diagnosis</h3>
                        <p>Systematically evaluate causes of shortness of breath</p>
                    </div>
                    <div class="icon-card">
                        <i class="fas fa-stethoscope text-green-500"></i>
                        <h3 class="font-bold text-xl mb-2">Perform Accurate Assessment</h3>
                        <p>Conduct thorough history, physical exam, and diagnostics</p>
                    </div>
                    <div class="icon-card">
                        <i class="fas fa-book-medical text-purple-500"></i>
                        <h3 class="font-bold text-xl mb-2">Apply Evidence-Based Treatment</h3>
                        <p>Implement appropriate interventions and disposition</p>
                    </div>
                </div>
                <div class="nav-buttons">
                    <div></div>
                    <button class="btn" data-on-click="nextSlide()">Begin Course <i class="fas fa-arrow-right"></i></button>
                </div>
            </div>
        </div>
    </div>

    <!-- Slide 2: Epidemiology & Pathophysiology -->
    <div class="slide" id="slide2">
        <div class="container">
            <div class="header">
                <h1><i class="fas fa-chart-bar"></i> Epidemiology & Pathophysiology</h1>
                <p>Understanding Shortness of Breath</p>
            </div>
            <div class="content">
                <h2 class="section-title">Why Dyspnea Matters in Emergency Medicine</h2>
                <div class="grid-2">
                    <div class="icon-card">
                        <i class="fas fa-users text-blue-500"></i>
                        <h3 class="font-bold text-lg mb-3">Clinical Impact</h3>
                        <ul class="text-sm space-y-1">
                            <li>• 3.5 million ED visits annually in US</li>
                            <li>• Leading symptom for hospital admission</li>
                            <li>• High mortality in severe cases</li>
                            <li>• Requires rapid assessment</li>
                        </ul>
                    </div>
                    <div class="icon-card">
                        <i class="fas fa-lungs text-red-500"></i>
                        <h3 class="font-bold text-lg mb-3">Pathophysiologic Mechanisms</h3>
                        <ul class="text-sm space-y-1">
                            <li>• Increased work of breathing</li>
                            <li>• Impaired gas exchange</li>
                            <li>• Acid-base disturbances</li>
                            <li>• Respiratory muscle fatigue</li>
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

    <!-- Slide 3: Initial Assessment -->
    <div class="slide" id="slide3">
        <div class="container">
            <div class="header">
                <h1><i class="fas fa-tachometer-alt"></i> Initial Assessment</h1>
                <p>ABCDE Approach to Dyspnea</p>
            </div>
            <div class="content">
                <h2 class="section-title">Rapid Evaluation in &lt; 60 Seconds</h2>
                        <div class="grid-2">
                            <div class="icon-card">
                                <i class="fas fa-exclamation-triangle text-red-500"></i>
                                <h3 class="font-bold text-lg mb-3">Immediate Threats</h3>
                                <ul class="text-sm space-y-1">
                                    <li>• Airway obstruction</li>
                                    <li>• Tension pneumothorax</li>
                                    <li>• Massive pulmonary embolism</li>
                                    <li>• Cardiac tamponade</li>
                                </ul>
                            </div>
                            <div class="icon-card">
                                <i class="fas fa-heartbeat text-blue-500"></i>
                                <h3 class="font-bold text-lg mb-3">Vital Signs Assessment</h3>
                                <ul class="text-sm space-y-1">
                                    <li>• Respiratory rate > 25/min</li>
                                    <li>• Oxygen saturation &lt; 94%</li>
                                    <li>• Heart rate abnormalities</li>
                                    <li>• Blood pressure instability</li>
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

    <!-- Slide 4: History Taking -->
    <div class="slide" id="slide4">
        <div class="container">
            <div class="header">
                <h1><i class="fas fa-clipboard-list"></i> Focused History</h1>
                <p>Key Questions for Dyspnea</p>
            </div>
            <div class="content">
                <h2 class="section-title">OPQRST + Associated Symptoms</h2>
                <div class="grid-2">
                    <div class="icon-card">
                        <i class="fas fa-clock text-blue-500"></i>
                        <h3 class="font-bold text-lg mb-3">Onset & Timing</h3>
                        <ul class="text-sm space-y-1">
                            <li>• Sudden vs gradual onset</li>
                            <li>• Positional changes</li>
                            <li>• Time of day patterns</li>
                            <li>• Triggers (exercise, allergens)</li>
                        </ul>
                    </div>
                    <div class="icon-card">
                        <i class="fas fa-plus text-red-500"></i>
                        <h3 class="font-bold text-lg mb-3">Associated Symptoms</h3>
                        <ul class="text-sm space-y-1">
                            <li>• Chest pain characteristics</li>
                            <li>• Cough (productive/non-productive)</li>
                            <li>• Fever, chills, night sweats</li>
                            <li>• Leg swelling, orthopnea</li>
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

    <!-- Slide 5: Physical Examination -->
    <div class="slide" id="slide5">
        <div class="container">
            <div class="header">
                <h1><i class="fas fa-search"></i> Physical Examination</h1>
                <p>Systematic Assessment</p>
            </div>
            <div class="content">
                <h2 class="section-title">Key Physical Findings</h2>
                <div class="grid-2">
                    <div class="icon-card">
                        <i class="fas fa-lungs text-blue-500"></i>
                        <h3 class="font-bold text-lg mb-3">Respiratory Assessment</h3>
                        <ul class="text-sm space-y-1">
                            <li>• Work of breathing</li>
                            <li>• Breath sounds (crackles, wheezes, rhonchi)</li>
                            <li>• Chest wall movement</li>
                            <li>• Accessory muscle use</li>
                        </ul>
                    </div>
                    <div class="icon-card">
                        <i class="fas fa-heart text-red-500"></i>
                        <h3 class="font-bold text-lg mb-3">Cardiovascular Assessment</h3>
                        <ul class="text-sm space-y-1">
                            <li>• Jugular venous distension</li>
                            <li>• Peripheral edema</li>
                            <li>• Heart sounds (gallops, murmurs)</li>
                            <li>• Pulse quality</li>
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

    <!-- Slide 6: Diagnostic Testing -->
    <div class="slide" id="slide6">
        <div class="container">
            <div class="header">
                <h1><i class="fas fa-microscope"></i> Diagnostic Testing</h1>
                <p>Appropriate Use of Laboratory & Imaging</p>
            </div>
            <div class="content">
                <h2 class="section-title">Initial Diagnostic Workup</h2>
                <div class="grid-2">
                    <div class="icon-card">
                        <i class="fas fa-flask text-blue-500"></i>
                        <h3 class="font-bold text-lg mb-3">Laboratory Tests</h3>
                        <ul class="text-sm space-y-1">
                            <li>• Arterial blood gas (severe cases)</li>
                            <li>• CBC, electrolytes, renal function</li>
                            <li>• Cardiac enzymes (troponin)</li>
                            <li>• D-dimer after structured low/intermediate-risk PE assessment</li>
                        </ul>
                    </div>
                    <div class="icon-card">
                        <i class="fas fa-x-ray text-green-500"></i>
                        <h3 class="font-bold text-lg mb-3">Imaging Studies</h3>
                        <ul class="text-sm space-y-1">
                            <li>• Chest X-ray (all patients)</li>
                            <li>• ECG (cardiac concerns)</li>
                            <li>• CT pulmonary angiogram when PE probability is moderate/high or D-dimer is positive</li>
                            <li>• Echocardiogram (cardiac function)</li>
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

    <!-- Slide 7: Cardiac Causes -->
    <div class="slide" id="slide7">
        <div class="container">
            <div class="header">
                <h1><i class="fas fa-heart"></i> Cardiac Causes of Dyspnea</h1>
                <p>Acute Heart Failure & Ischemia</p>
            </div>
            <div class="content">
                <h2 class="section-title">Cardiac Dyspnea Presentation</h2>
                <div class="grid-2">
                    <div class="icon-card">
                        <i class="fas fa-heartbeat text-red-500"></i>
                        <h3 class="font-bold text-lg mb-3">Acute Heart Failure</h3>
                        <ul class="text-sm space-y-1">
                            <li>• Orthopnea, PND</li>
                            <li>• Bilateral pulmonary edema</li>
                            <li>• S3 gallop, JVD</li>
                            <li>• Peripheral edema</li>
                        </ul>
                    </div>
                    <div class="icon-card">
                        <i class="fas fa-stethoscope text-blue-500"></i>
                        <h3 class="font-bold text-lg mb-3">Acute Coronary Syndrome</h3>
                        <ul class="text-sm space-y-1">
                            <li>• Chest pain with dyspnea</li>
                            <li>• Diaphoresis, nausea</li>
                            <li>• ECG changes</li>
                            <li>• Elevated troponins</li>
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

    <!-- Slide 8: Pulmonary Causes -->
    <div class="slide" id="slide8">
        <div class="container">
            <div class="header">
                <h1><i class="fas fa-lungs"></i> Pulmonary Causes</h1>
                <p>Respiratory Disorders</p>
            </div>
            <div class="content">
                <h2 class="section-title">Common Pulmonary Emergencies</h2>
                <div class="grid-2">
                    <div class="icon-card">
                        <i class="fas fa-wind text-blue-500"></i>
                        <h3 class="font-bold text-lg mb-3">Acute Asthma/COPD</h3>
                        <ul class="text-sm space-y-1">
                            <li>• Wheezing, prolonged expiration</li>
                            <li>• History of reactive airway disease</li>
                            <li>• Poor air movement</li>
                            <li>• Response to bronchodilators</li>
                        </ul>
                    </div>
                    <div class="icon-card">
                        <i class="fas fa-virus text-green-500"></i>
                        <h3 class="font-bold text-lg mb-3">Pneumonia</h3>
                        <ul class="text-sm space-y-1">
                            <li>• Fever, productive cough</li>
                            <li>• Focal infiltrates on CXR</li>
                            <li>• Leukocytosis</li>
                            <li>• Hypoxia</li>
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

    <!-- Slide 9: Pulmonary Embolism -->
    <div class="slide" id="slide9">
        <div class="container">
            <div class="header">
                <h1><i class="fas fa-exclamation-circle"></i> Pulmonary Embolism</h1>
                <p>Life-Threatening Emergency</p>
            </div>
            <div class="content">
                <h2 class="section-title">Recognition & Management</h2>
                <div class="grid-2">
                    <div class="icon-card">
                        <i class="fas fa-search text-red-500"></i>
                        <h3 class="font-bold text-lg mb-3">Clinical Presentation</h3>
                        <ul class="text-sm space-y-1">
                            <li>• Sudden onset dyspnea</li>
                            <li>• Pleuritic chest pain</li>
                            <li>• Tachycardia, hypotension</li>
                            <li>• Risk factors (immobility, malignancy)</li>
                        </ul>
                    </div>
                    <div class="icon-card">
                        <i class="fas fa-syringe text-blue-500"></i>
                        <h3 class="font-bold text-lg mb-3">Management</h3>
                        <ul class="text-sm space-y-1">
                            <li>• Anticoagulation (heparin)</li>
                            <li>• Risk stratification</li>
                            <li>• Thrombolytics (massive PE)</li>
                            <li>• Surgical embolectomy (rare)</li>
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

    <!-- Slide 10: Pneumothorax -->
    <div class="slide" id="slide10">
        <div class="container">
            <div class="header">
                <h1><i class="fas fa-compress"></i> Pneumothorax</h1>
                <p>Air in the Pleural Space</p>
            </div>
            <div class="content">
                <h2 class="section-title">Spontaneous vs Traumatic</h2>
                <div class="grid-2">
                    <div class="icon-card">
                        <i class="fas fa-lungs text-blue-500"></i>
                        <h3 class="font-bold text-lg mb-3">Primary Spontaneous</h3>
                        <ul class="text-sm space-y-1">
                            <li>• Young, tall, thin males</li>
                            <li>• Sudden pleuritic chest pain</li>
                            <li>• Decreased breath sounds</li>
                            <li>• Normal CXR initially</li>
                        </ul>
                    </div>
                    <div class="icon-card">
                        <i class="fas fa-procedures text-red-500"></i>
                        <h3 class="font-bold text-lg mb-3">Tension Pneumothorax</h3>
                        <ul class="text-sm space-y-1">
                            <li>• Respiratory distress</li>
                            <li>• Hypotension, JVD</li>
                            <li>• Tracheal deviation</li>
                            <li>• Needle decompression first!</li>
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

    <!-- Slide 11: Metabolic Causes -->
    <div class="slide" id="slide11">
        <div class="container">
            <div class="header">
                <h1><i class="fas fa-flask"></i> Metabolic & Other Causes</h1>
                <p>Non-Cardiopulmonary Dyspnea</p>
            </div>
            <div class="content">
                <h2 class="section-title">Systemic Causes of Dyspnea</h2>
                <div class="grid-2">
                    <div class="icon-card">
                        <i class="fas fa-tint text-red-500"></i>
                        <h3 class="font-bold text-lg mb-3">Metabolic Acidosis</h3>
                        <ul class="text-sm space-y-1">
                            <li>• Kussmaul respirations</li>
                            <li>• Acetone breath (DKA)</li>
                            <li>• Altered mental status</li>
                            <li>• ABG shows acidosis</li>
                        </ul>
                    </div>
                    <div class="icon-card">
                        <i class="fas fa-brain text-blue-500"></i>
                        <h3 class="font-bold text-lg mb-3">Neurologic Causes</h3>
                        <ul class="text-sm space-y-1">
                            <li>• Guillain-Barré syndrome</li>
                            <li>• Myasthenia gravis crisis</li>
                            <li>• Spinal cord injury</li>
                            <li>• Central hypoventilation</li>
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

    <!-- Slide 12: Oxygen Therapy -->
    <div class="slide" id="slide12">
        <div class="container">
            <div class="header">
                <h1><i class="fas fa-wind"></i> Oxygen Therapy</h1>
                <p>Indications & Delivery Methods</p>
            </div>
            <div class="content">
                <h2 class="section-title">Supplemental Oxygen in Dyspnea</h2>
                <div class="grid-2">
                    <div class="icon-card">
                        <i class="fas fa-check-circle text-green-500"></i>
                        <h3 class="font-bold text-lg mb-3">Indications</h3>
                        <ul class="text-sm space-y-1">
                            <li>• SpO2 &lt; 94% on room air</li>
                            <li>• Respiratory distress</li>
                            <li>• Cardiac ischemia</li>
                            <li>• Shock states</li>
                        </ul>
                    </div>
                    <div class="icon-card">
                        <i class="fas fa-cogs text-blue-500"></i>
                        <h3 class="font-bold text-lg mb-3">Delivery Methods</h3>
                        <ul class="text-sm space-y-1">
                            <li>• Nasal cannula (1-6 L/min)</li>
                            <li>• Simple face mask (6-10 L/min)</li>
                            <li>• Non-rebreather mask (10-15 L/min)</li>
                            <li>• High-flow nasal cannula</li>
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

    <!-- Slide 13: Asthma Management -->
    <div class="slide" id="slide13">
        <div class="container">
            <div class="header">
                <h1><i class="fas fa-wind"></i> Asthma Exacerbation</h1>
                <p>Acute Management Protocol</p>
            </div>
            <div class="content">
                <h2 class="section-title">Severe Asthma Management</h2>
                <div class="grid-2">
                    <div class="icon-card">
                        <i class="fas fa-pills text-blue-500"></i>
                        <h3 class="font-bold text-lg mb-3">Initial Therapy</h3>
                        <ul class="text-sm space-y-1">
                            <li>• Albuterol nebulizer q20min ×3</li>
                            <li>• Ipratropium nebulizer</li>
                            <li>• Systemic corticosteroids</li>
                            <li>• Supplemental oxygen</li>
                        </ul>
                    </div>
                    <div class="icon-card">
                        <i class="fas fa-exclamation-triangle text-red-500"></i>
                        <h3 class="font-bold text-lg mb-3">Severe Exacerbation</h3>
                        <ul class="text-sm space-y-1">
                            <li>• Magnesium sulfate 2g IV</li>
                            <li>• IV beta-agonist infusion</li>
                            <li>• Intubation if refractory</li>
                            <li>• Consider heliox</li>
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

    <!-- Slide 14: COPD Management -->
    <div class="slide" id="slide14">
        <div class="container">
            <div class="header">
                <h1><i class="fas fa-lungs"></i> COPD Exacerbation</h1>
                <p>Acute Management</p>
            </div>
            <div class="content">
                <h2 class="section-title">COPD Exacerbation Treatment</h2>
                <div class="grid-2">
                    <div class="icon-card">
                        <i class="fas fa-syringe text-blue-500"></i>
                        <h3 class="font-bold text-lg mb-3">Bronchodilators</h3>
                        <ul class="text-sm space-y-1">
                            <li>• Albuterol/ipratropium nebulizers</li>
                            <li>• Continuous beta-agonist if severe</li>
                            <li>• IV methylxanthines (controversial)</li>
                            <li>• Assess response to therapy</li>
                        </ul>
                    </div>
                    <div class="icon-card">
                        <i class="fas fa-pills text-green-500"></i>
                        <h3 class="font-bold text-lg mb-3">Adjunctive Therapy</h3>
                        <ul class="text-sm space-y-1">
                            <li>• Systemic corticosteroids</li>
                            <li>• Antibiotics if infection suspected</li>
                            <li>• NIV if respiratory acidosis</li>
                            <li>• Intubation if NIV fails</li>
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

    <!-- Slide 15: Disposition Decisions -->
    <div class="slide" id="slide15">
        <div class="container">
            <div class="header">
                <h1><i class="fas fa-hospital"></i> Disposition Decisions</h1>
                <p>Admission vs Discharge Criteria</p>
            </div>
            <div class="content">
                <h2 class="section-title">Risk Stratification for Dyspnea</h2>
                <div class="grid-2">
                    <div class="icon-card">
                        <i class="fas fa-check text-green-500"></i>
                        <h3 class="font-bold text-lg mb-3">Safe for Discharge</h3>
                        <ul class="text-sm space-y-1">
                            <li>• Stable vital signs</li>
                            <li>• Adequate oxygenation on RA</li>
                            <li>• Reliable follow-up</li>
                            <li>• Clear diagnosis and treatment</li>
                        </ul>
                    </div>
                    <div class="icon-card">
                        <i class="fas fa-hospital text-red-500"></i>
                        <h3 class="font-bold text-lg mb-3">Admission Criteria</h3>
                        <ul class="text-sm space-y-1">
                            <li>• Respiratory failure</li>
                            <li>• Hemodynamic instability</li>
                            <li>• High-risk diagnosis</li>
                            <li>• Social barriers to care</li>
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

    <!-- Slide 16: Case Study 1 -->
    <div class="slide" id="slide16">
        <div class="container">
            <div class="header">
                <h1><i class="fas fa-file-medical"></i> Case Study 1</h1>
                <p>Acute Asthma Exacerbation</p>
            </div>
            <div class="content">
                <h2 class="section-title">Patient Presentation</h2>
                <div class="bg-gray-50 p-4 rounded-lg mb-6">
                    <p class="font-semibold">28-year-old female presents with:</p>
                    <ul class="text-sm space-y-1 mt-2">
                        <li>• Acute shortness of breath</li>
                        <li>• Wheezing, cough ×2 days</li>
                        <li>• Peak flow 150 L/min (personal best 450)</li>
                        <li>• SpO2 92% on room air</li>
                    </ul>
                </div>
                <div class="grid-2">
                    <div class="icon-card">
                        <i class="fas fa-check text-green-500"></i>
                        <h3 class="font-bold text-lg mb-3">Correct Management</h3>
                        <ul class="text-sm space-y-1">
                            <li>• Supplemental oxygen</li>
                            <li>• Albuterol/ipratropium nebulizers</li>
                            <li>• Systemic corticosteroids</li>
                            <li>• Peak flow monitoring</li>
                        </ul>
                    </div>
                    <div class="icon-card">
                        <i class="fas fa-info-circle text-blue-500"></i>
                        <h3 class="font-bold text-lg mb-3">Key Points</h3>
                        <ul class="text-sm space-y-1">
                            <li>• Assess severity with peak flow</li>
                            <li>• Combination therapy for severe</li>
                            <li>• Systemic steroids essential</li>
                            <li>• Discharge with action plan</li>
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

    <!-- Slide 17: Case Study 2 -->
    <div class="slide" id="slide17">
        <div class="container">
            <div class="header">
                <h1><i class="fas fa-file-medical"></i> Case Study 2</h1>
                <p>Acute Heart Failure</p>
            </div>
            <div class="content">
                <h2 class="section-title">Patient Presentation</h2>
                <div class="bg-red-50 p-4 rounded-lg mb-6 border-l-4 border-red-500">
                    <p class="font-semibold">72-year-old male presents with:</p>
                    <ul class="text-sm space-y-1 mt-2">
                        <li>• Progressive shortness of breath ×3 days</li>
                        <li>• Orthopnea, paroxysmal nocturnal dyspnea</li>
                        <li>• Bilateral pulmonary edema on CXR</li>
                        <li>• BNP markedly elevated</li>
                    </ul>
                </div>
                <div class="grid-2">
                    <div class="icon-card">
                        <i class="fas fa-stethoscope text-blue-500"></i>
                        <h3 class="font-bold text-lg mb-3">Emergency Management</h3>
                        <ul class="text-sm space-y-1">
                            <li>• Supplemental oxygen</li>
                            <li>• IV nitroglycerin</li>
                            <li>• IV furosemide</li>
                            <li>• Monitor cardiac enzymes</li>
                        </ul>
                    </div>
                    <div class="icon-card">
                        <i class="fas fa-hospital text-red-500"></i>
                        <h3 class="font-bold text-lg mb-3">Disposition</h3>
                        <ul class="text-sm space-y-1">
                            <li>• Admission to cardiology</li>
                            <li>• Echocardiogram</li>
                            <li>• Optimize heart failure regimen</li>
                            <li>• Smoking cessation counseling</li>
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

    <!-- Slide 18: Case Study 3 -->
    <div class="slide" id="slide18">
        <div class="container">
            <div class="header">
                <h1><i class="fas fa-file-medical"></i> Case Study 3</h1>
                <p>Pulmonary Embolism</p>
            </div>
            <div class="content">
                <h2 class="section-title">Patient Presentation</h2>
                <div class="bg-red-50 p-4 rounded-lg mb-6 border-l-4 border-red-500">
                    <p class="font-semibold">45-year-old female presents with:</p>
                    <ul class="text-sm space-y-1 mt-2">
                        <li>• Sudden onset shortness of breath</li>
                        <li>• Pleuritic chest pain</li>
                        <li>• Recent long airplane flight</li>
                        <li>• tachycardia, tachypnea</li>
                    </ul>
                </div>
                <div class="grid-2">
                    <div class="icon-card">
                        <i class="fas fa-ambulance text-red-500"></i>
                        <h3 class="font-bold text-lg mb-3">Immediate Actions</h3>
                        <ul class="text-sm space-y-1">
                            <li>• Supplemental oxygen</li>
                            <li>• IV access, cardiac monitoring</li>
                            <li>• CTA pulmonary angiogram</li>
                            <li>• Anticoagulation if confirmed</li>
                        </ul>
                    </div>
                    <div class="icon-card">
                        <i class="fas fa-pills text-blue-500"></i>
                        <h3 class="font-bold text-lg mb-3">Risk Stratification</h3>
                        <ul class="text-sm space-y-1">
                            <li>• Wells criteria assessment</li>
                            <li>• PERC only in very-low-risk patients before ordering D-dimer</li>
                            <li>• Massive vs submassive PE</li>
                            <li>• Thrombolytic consideration</li>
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

    <!-- Slide 19: Key Takeaways -->
    <div class="slide" id="slide19">
        <div class="container">
            <div class="header">
                <h1><i class="fas fa-lightbulb"></i> Key Takeaways</h1>
                <p>Essential Points for Practice</p>
            </div>
            <div class="content">
                <h2 class="section-title">Mastering Dyspnea Management</h2>
                <div class="grid-2">
                    <div class="icon-card">
                        <i class="fas fa-brain text-blue-500"></i>
                        <h3 class="font-bold text-lg mb-3">Assessment</h3>
                        <ul class="text-sm space-y-1">
                            <li>• ABCDE approach critical</li>
                            <li>• Focused history essential</li>
                            <li>• Vital signs guide urgency</li>
                            <li>• Physical exam guides diagnosis</li>
                        </ul>
                    </div>
                    <div class="icon-card">
                        <i class="fas fa-pills text-green-500"></i>
                        <h3 class="font-bold text-lg mb-3">Management</h3>
                        <ul class="text-sm space-y-1">
                            <li>• Oxygen therapy when indicated</li>
                            <li>• Disease-specific treatments</li>
                            <li>• Risk stratification for disposition</li>
                            <li>• Appropriate follow-up</li>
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

    <!-- Slide 20: Summary -->
    <div class="slide" id="slide20">
        <div class="container">
            <div class="header">
                <h1><i class="fas fa-clipboard-check"></i> Course Summary</h1>
                <p>Shortness of Breath Management in Emergency Medicine</p>
            </div>
            <div class="content">
                <h2 class="section-title">Mastering Dyspnea Evaluation</h2>
                <div class="icon-container">
                    <div class="icon-card">
                        <i class="fas fa-stethoscope text-blue-500"></i>
                        <h3 class="font-bold text-xl mb-2">Assessment Skills</h3>
                        <p>Rapid ABCDE evaluation, focused history, systematic physical exam</p>
                    </div>
                    <div class="icon-card">
                        <i class="fas fa-syringe text-green-500"></i>
                        <h3 class="font-bold text-xl mb-2">Treatment Principles</h3>
                        <p>Disease-specific interventions, oxygen therapy, disposition decisions</p>
                    </div>
                    <div class="icon-card">
                        <i class="fas fa-user-md text-red-500"></i>
                        <h3 class="font-bold text-xl mb-2">Patient Care</h3>
                        <p>Risk stratification, communication, appropriate follow-up</p>
                    </div>
                </div>
                <div class="nav-buttons">
                    <button class="btn btn-secondary" data-on-click="prevSlide()"><i class="fas fa-arrow-left"></i>
                        Previous</button>
                    <button class="btn" data-on-click="nextSlide()">Start Quiz <i class="fas fa-question-circle"></i></button>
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
                <h2 class="section-title">What is the most immediate life-threatening cause of acute dyspnea?</h2>
                <div class="quiz-options">
                    <button class="quiz-option" data-on-click="selectOption(1, 'A', this)">A. Asthma exacerbation</button>
                    <button class="quiz-option" data-on-click="selectOption(1, 'B', this)">B. Tension pneumothorax</button>
                    <button class="quiz-option" data-on-click="selectOption(1, 'C', this)">C. Acute bronchitis</button>
                    <button class="quiz-option" data-on-click="selectOption(1, 'D', this)">D. Allergic rhinitis</button>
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
                <h2 class="section-title">A patient presents with sudden onset dyspnea and pleuritic chest pain. What is
                    the most likely diagnosis?</h2>
                <div class="quiz-options">
                    <button class="quiz-option" data-on-click="selectOption(2, 'A', this)">A. Myocardial infarction</button>
                    <button class="quiz-option" data-on-click="selectOption(2, 'B', this)">B. Pulmonary embolism</button>
                    <button class="quiz-option" data-on-click="selectOption(2, 'C', this)">C. Pneumonia</button>
                    <button class="quiz-option" data-on-click="selectOption(2, 'D', this)">D. Acute bronchitis</button>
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
                <h2 class="section-title">What is the first-line treatment for severe asthma exacerbation?</h2>
                <div class="quiz-options">
                    <button class="quiz-option" data-on-click="selectOption(3, 'A', this)">A. Systemic
                        corticosteroids</button>
                    <button class="quiz-option" data-on-click="selectOption(3, 'B', this)">B. Inhaled beta-agonists</button>
                    <button class="quiz-option" data-on-click="selectOption(3, 'C', this)">C. Magnesium sulfate</button>
                    <button class="quiz-option" data-on-click="selectOption(3, 'D', this)">D. Antibiotics</button>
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
                <h2 class="section-title">Which of the following is NOT a typical finding in acute heart failure?</h2>
                <div class="quiz-options">
                    <button class="quiz-option" data-on-click="selectOption(4, 'A', this)">A. Orthopnea</button>
                    <button class="quiz-option" data-on-click="selectOption(4, 'B', this)">B. Bilateral pulmonary
                        edema</button>
                    <button class="quiz-option" data-on-click="selectOption(4, 'C', this)">C. Unilateral wheezing</button>
                    <button class="quiz-option" data-on-click="selectOption(4, 'D', this)">D. Peripheral edema</button>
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
                <h2 class="section-title">When should supplemental oxygen be initiated for a patient with dyspnea?</h2>
                <div class="quiz-options">
                    <button class="quiz-option" data-on-click="selectOption(5, 'A', this)">A. SpO2 &lt; 94% on room air</button>
                            <button class="quiz-option" data-on-click="selectOption(5, 'B', this)">B. Patient reports feeling
                                short of breath</button>
                            <button class="quiz-option" data-on-click="selectOption(5, 'C', this)">C. Respiratory rate >
                                20/min</button>
                            <button class="quiz-option" data-on-click="selectOption(5, 'D', this)">D. Blood pressure <
                                    90/60</button>
                </div>
                <div id="feedback-5" class="feedback hidden">
                    <p id="answer-text-5"></p>
                </div>
                <div class="nav-buttons">
                    <button class="btn btn-secondary" data-on-click="prevSlide()"><i class="fas fa-arrow-left"></i>
                        Previous</button>
                    <button class="btn" data-on-click="nextSlide()">Complete Course <i class="fas fa-trophy"></i></button>
                </div>
            </div>
        </div>
    </div>

    <!-- Slide 26: Course Completion -->
    <!-- Slide 26: Completion -->
    <div class="slide" id="slide26">
        <div class="container">
            <div class="header">
                <h1>Course Completed!</h1>
                <p>Shortness of Breath - References & Final Assessment</p>
            </div>
            <div class="content">
                <h2 class="section-title">Key Guidelines and Studies</h2>
                <div class="grid grid-cols-2 gap-6 mb-8">
                    <div class="bg-blue-50 p-4 rounded-lg">
                        <h4 class="font-bold text-blue-800">Current Dyspnea Guidance (2026 review)</h4>
                        <ul class="space-y-1 text-sm">
                            <li>• GINA 2025 Global Strategy for Asthma Management and Prevention</li>
                            <li>• GOLD COPD Strategy Report 2026</li>
                            <li>• 2022 AHA/ACC/HFSA heart failure guideline</li>
                            <li>• 2026 AHA/ACC acute pulmonary embolism guideline</li>
                            <li>• ATS/IDSA adult community-acquired pneumonia guideline (2019; still current)</li>
                        </ul>
                    </div>
                    <div class="bg-green-50 p-4 rounded-lg">
                        <h4 class="font-bold text-green-800">Diagnostic Standards</h4>
                        <ul class="space-y-1 text-sm">
                            <li>• PERC Rule & Wells Criteria</li>
                            <li>• POCUS Lung Ultrasound Protocols</li>
                            <li>• Age-Adjusted D-Dimer</li>
                        </ul>
                    </div>
                </div>

                <div class="icon-container mb-8">
                    <div class="icon-card">
                        <i class="fas fa-brain text-red-500"></i>
                        <h3 class="font-bold text-xl mb-2">Knowledge Acquired</h3>
                        <p>Mastered differential diagnosis and emergency management of dyspnea</p>
                    </div>
                    <div class="icon-card">
                        <i class="fas fa-user-md text-green-500"></i>
                        <h3 class="font-bold text-xl mb-2">Clinical Skills</h3>
                        <p>Enhanced assessment and treatment capabilities for respiratory emergencies</p>
                    </div>
                    <div class="icon-card">
                        <i class="fas fa-award text-blue-500"></i>
                        <h3 class="font-bold text-xl mb-2">Professional Development</h3>
                        <p>Contributed to improved patient outcomes in respiratory distress</p>
                    </div>
                </div>

                <div class="text-center">
                    <div class="bg-green-50 p-8 rounded-lg mb-6">
                        <i class="fas fa-trophy text-6xl text-green-600 mb-4"></i>
                        <h2 class="text-2xl font-bold text-green-800 mb-2">Congratulations!</h2>
                        <p class="text-lg text-green-700">You have successfully completed the Shortness of Breath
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
                                <td style="padding:0.75rem; border-bottom:1px solid #e5e7eb; width:34%;"><strong>Wheeze or obstructive physiology</strong></td>
                                <td style="padding:0.75rem; border-bottom:1px solid #e5e7eb;">Bronchodilate early and watch for fatigue</td>
                            </tr>
                            <tr>
                                <td style="padding:0.75rem; border-bottom:1px solid #e5e7eb; width:34%;"><strong>CHF or silent ACS features</strong></td>
                                <td style="padding:0.75rem; border-bottom:1px solid #e5e7eb;">Use ECG, ultrasound, and targeted preload/afterload therapy</td>
                            </tr>
                            <tr>
                                <td style="padding:0.75rem; border-bottom:1px solid #e5e7eb; width:34%;"><strong>PE, pneumonia, or pneumothorax concern</strong></td>
                                <td style="padding:0.75rem; border-bottom:1px solid #e5e7eb;">Escalate imaging and treat the reversible threat quickly</td>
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

    <script nonce="<?php echo $cspNonce; ?>">
        let currentSlide = 1;
        let slides;
        let totalSlides = 26;

        // Quiz answers for individual MCQ slides
        function selectOption(questionNumber, selectedAnswer, element) {
            // Remove previous selections
            const options = element.parentElement.querySelectorAll('.quiz-option');
            options.forEach(opt => opt.classList.remove('selected', 'correct', 'incorrect'));

            // Mark selected option
            element.classList.add('selected');

            // Define correct answers
            const correctAnswers = {
                1: 'B', // Tension pneumothorax is most immediate life-threatening
                2: 'B', // Pulmonary embolism
                3: 'B', // Inhaled beta-agonists
                4: 'C', // Unilateral wheezing is NOT typical in heart failure
                5: 'A'  // SpO2 < 94% on room air
            };

            const isCorrect = selectedAnswer === correctAnswers[questionNumber];

            // Show feedback
            const feedbackDiv = document.getElementById(`feedback-${questionNumber}`);
            const answerText = document.getElementById(`answer-text-${questionNumber}`);

            if (isCorrect) {
                element.classList.add('correct');
                answerText.innerHTML = '<span style="color: #22c55e; font-weight: bold;">✓ Correct!</span> ' +
                    getFeedbackText(questionNumber, true);
            } else {
                element.classList.add('incorrect');
                answerText.innerHTML = '<span style="color: #ef4444; font-weight: bold;">✗ Incorrect.</span> ' +
                    getFeedbackText(questionNumber, false);

                // Highlight correct answer
                options.forEach(opt => {
                    if (opt.onclick.toString().includes(`'${correctAnswers[questionNumber]}'`)) {
                        opt.classList.add('correct');
                    }
                });
            }

            if (feedbackDiv) feedbackDiv.style.display = 'block';
        }

        function getFeedbackText(questionNumber, isCorrect) {
            const feedback = {
                1: {
                    correct: "Tension pneumothorax is an immediate life-threatening emergency requiring emergent needle decompression before CXR confirmation.",
                    incorrect: "Tension pneumothorax is the most immediately life-threatening cause of acute dyspnea due to rapid cardiopulmonary collapse."
                },
                2: {
                    correct: "Sudden onset dyspnea with pleuritic chest pain is classic for pulmonary embolism, especially with risk factors like recent travel.",
                    incorrect: "The combination of sudden onset dyspnea and pleuritic chest pain strongly suggests pulmonary embolism."
                },
                3: {
                    correct: "Inhaled beta-agonists (albuterol) are the first-line treatment for asthma exacerbations, providing rapid bronchodilation.",
                    incorrect: "Inhaled beta-agonists are the cornerstone of acute asthma treatment, with systemic steroids as essential adjunctive therapy."
                },
                4: {
                    correct: "Heart failure typically presents with bilateral pulmonary findings. Unilateral wheezing suggests asthma, COPD, or foreign body.",
                    incorrect: "Acute heart failure is characterized by bilateral pulmonary edema and crackles. Unilateral wheezing is not typical."
                },
                5: {
                    correct: "Supplemental oxygen should be initiated when SpO2 < 94% on room air, regardless of reported dyspnea severity.",
                    incorrect: "Oxygen therapy is indicated based on hypoxemia (SpO2 < 94%), not just patient-reported shortness of breath."
                }
            };
            return feedback[questionNumber][isCorrect ? 'correct' : 'incorrect'];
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

        // Enhanced content protection
        document.addEventListener('keydown', function (e) {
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

        function closeAuthorBox() {
            document.getElementById('author-box').style.display = 'none';
        }

        function showCopyrightInfo() {
            alert('© 2026 Emergency Medicine Education Platform\n\nAll content is for educational purposes only and is not intended as medical advice.\n\nCreated by AAliMD 🇸🇦\n\nReferences and guidelines cited are current as of 2026.');
        }

        // Initialize on load
        document.addEventListener('DOMContentLoaded', () => {
            slides = document.querySelectorAll('.slide');
            totalSlides = slides.length;

            showSlide(1);
        });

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
    

</script>
</body>

</html>
