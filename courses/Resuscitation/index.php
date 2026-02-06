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
$courseTitle = 'Comprehensive Resuscitation';
$courseSubtitle = 'Multi-System Approach to Critical Care';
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
    <!-- Font Awesome 6.5.1 -->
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
                <p class="text-lg text-gray-600 mb-6">This comprehensive course covers resuscitation across all critical
                    care systems and scenarios. By the end of this course, you will master multi-system resuscitation
                    principles and adapt them to diverse clinical contexts.</p>
                <div class="icon-container">
                    <div class="icon-card">
                        <i class="fas fa-heartbeat text-blue-500"></i>
                        <h3 class="font-bold text-xl mb-2">Multi-System Approach</h3>
                        <p>Integrated resuscitation across cardiovascular, respiratory, neurological, and trauma systems
                        </p>
                    </div>
                    <div class="icon-card">
                        <i class="fas fa-stethoscope text-green-500"></i>
                        <h3 class="font-bold text-xl mb-2">Context-Specific Strategies</h3>
                        <p>Adapt resuscitation principles to trauma, sepsis, anaphylaxis, and other critical scenarios
                        </p>
                    </div>
                    <div class="icon-card">
                        <i class="fas fa-syringe text-purple-500"></i>
                        <h3 class="font-bold text-xl mb-2">Advanced Critical Care</h3>
                        <p>Comprehensive management of multi-organ dysfunction and complex resuscitation cases</p>
                    </div>
                </div>
                <div class="nav-buttons">
                    <div></div>
                    <button class="btn" data-on-click="nextSlide()">Begin Course <i class="fas fa-arrow-right"></i></button>
                </div>
            </div>
        </div>
    </div>

    <!-- Slide 2: Resuscitation Framework -->
    <div class="slide" id="slide2">
        <div class="container">
            <div class="header">
                <h1><i class="fas fa-sitemap"></i> Resuscitation Framework</h1>
                <p>Systematic Multi-System Approach</p>
            </div>
            <div class="content">
                <h2 class="section-title">ABCDE + Systems Integration</h2>
                <div class="grid-2">
                    <div class="icon-card">
                        <i class="fas fa-a text-blue-500"></i>
                        <h3 class="font-bold text-lg mb-3">Airway & Environment</h3>
                        <ul class="text-sm space-y-1">
                            <li>• Secure airway in all contexts</li>
                            <li>• Environmental safety assessment</li>
                            <li>• Team coordination setup</li>
                        </ul>
                    </div>
                    <div class="icon-card">
                        <i class="fas fa-b text-red-500"></i>
                        <h3 class="font-bold text-lg mb-3">Breathing & Circulation</h3>
                        <ul class="text-sm space-y-1">
                            <li>• Respiratory support strategies</li>
                            <li>• Hemodynamic stabilization</li>
                            <li>• Multi-system perfusion</li>
                        </ul>
                    </div>
                </div>
                <div class="grid-3">
                    <div class="icon-card">
                        <i class="fas fa-brain text-green-500"></i>
                        <h3 class="font-bold text-lg mb-3">Neurological</h3>
                        <ul class="text-sm space-y-1">
                            <li>• GCS assessment</li>
                            <li>• Pain management</li>
                            <li>• Sedation needs</li>
                        </ul>
                    </div>
                    <div class="icon-card">
                        <i class="fas fa-user-injured text-orange-500"></i>
                        <h3 class="font-bold text-lg mb-3">Trauma</h3>
                        <ul class="text-sm space-y-1">
                            <li>• Bleeding control</li>
                            <li>• Fracture stabilization</li>
                            <li>• Triage priorities</li>
                        </ul>
                    </div>
                    <div class="icon-card">
                        <i class="fas fa-thermometer-half text-purple-500"></i>
                        <h3 class="font-bold text-lg mb-3">Metabolic</h3>
                        <ul class="text-sm space-y-1">
                            <li>• Temperature regulation</li>
                            <li>• Electrolyte balance</li>
                            <li>• Acid-base status</li>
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

    <!-- Slide 3: Trauma Resuscitation -->
    <div class="slide" id="slide3">
        <div class="container">
            <div class="header">
                <h1><i class="fas fa-user-injured"></i> Trauma Resuscitation</h1>
                <p>Advanced Trauma Life Support (ATLS)</p>
            </div>
            <div class="content">
                <h2 class="section-title">Primary Survey & Resuscitation</h2>
                <div class="grid-2">
                    <div class="icon-card">
                        <i class="fas fa-search text-red-500"></i>
                        <h3 class="font-bold text-lg mb-3">Immediate Threats to Life</h3>
                        <ul class="text-sm space-y-1">
                            <li>• Airway with cervical spine control</li>
                            <li>• Breathing: Tension pneumothorax</li>
                            <li>• Circulation: Uncontrolled hemorrhage</li>
                            <li>• Disability: Expanding intracranial hematoma</li>
                        </ul>
                    </div>
                    <div class="icon-card">
                        <i class="fas fa-stethoscope text-blue-500"></i>
                        <h3 class="font-bold text-lg mb-3">ATLS Sequence</h3>
                        <ul class="text-sm space-y-1">
                            <li>• Preparation: Pre-arrival notification</li>
                            <li>• Triage: Rapid assessment</li>
                            <li>• Primary Survey: ABCDE</li>
                            <li>• Resuscitation: Simultaneous interventions</li>
                        </ul>
                    </div>
                </div>
                <div class="icon-card">
                    <i class="fas fa-clock text-orange-500"></i>
                    <h3 class="font-bold text-lg mb-3">The "Golden Hour" Concept</h3>
                    <p>Time-sensitive interventions within the first 60 minutes post-injury that significantly impact
                        mortality and morbidity.</p>
                </div>
                <div class="nav-buttons">
                    <button class="btn btn-secondary" data-on-click="prevSlide()"><i class="fas fa-arrow-left"></i>
                        Previous</button>
                    <button class="btn" data-on-click="nextSlide()">Next <i class="fas fa-arrow-right"></i></button>
                </div>
            </div>
        </div>
    </div>

    <!-- Slide 4: Sepsis Resuscitation -->
    <div class="slide" id="slide4">
        <div class="container">
            <div class="header">
                <h1><i class="fas fa-bacteria"></i> Sepsis Resuscitation</h1>
                <p>Early Goal-Directed Therapy</p>
            </div>
            <div class="content">
                <h2 class="section-title">Surviving Sepsis Campaign Guidelines</h2>
                <div class="grid-2">
                    <div class="icon-card">
                        <i class="fas fa-clock text-red-500"></i>
                        <h3 class="font-bold text-lg mb-3">Hour-1 Bundle</h3>
                        <ul class="text-sm space-y-1">
                            <li>• Measure lactate level</li>
                            <li>• Obtain blood cultures</li>
                            <li>• Administer broad-spectrum antibiotics</li>
                            <li>• Start IV fluid resuscitation</li>
                        </ul>
                    </div>
                    <div class="icon-card">
                        <i class="fas fa-syringe text-blue-500"></i>
                        <h3 class="font-bold text-lg mb-3">Fluid Resuscitation</h3>
                        <ul class="text-sm space-y-1">
                            <li>• 30mL/kg crystalloid for hypotension</li>
                            <li>• Assess fluid responsiveness</li>
                            <li>• Monitor for fluid overload</li>
                            <li>• Consider vasopressors if needed</li>
                        </ul>
                    </div>
                </div>
                <div class="icon-card">
                    <i class="fas fa-heartbeat text-green-500"></i>
                    <h3 class="font-bold text-lg mb-3">Septic Shock Criteria</h3>
                    <p>Persistent hypotension requiring vasopressors to maintain MAP ≥65 mmHg despite adequate fluid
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

    <!-- Slide 5: Anaphylaxis Resuscitation -->
    <div class="slide" id="slide5">
        <div class="container">
            <div class="header">
                <h1><i class="fas fa-exclamation-triangle"></i> Anaphylaxis Resuscitation</h1>
                <p>Immediate Allergic Emergency Response</p>
            </div>
            <div class="content">
                <h2 class="section-title">ABCDE Approach to Anaphylactic Shock</h2>
                <div class="grid-2">
                    <div class="icon-card">
                        <i class="fas fa-syringe text-red-500"></i>
                        <h3 class="font-bold text-lg mb-3">Immediate Management</h3>
                        <ul class="text-sm space-y-1">
                            <li>• Epinephrine IM (1:1000) 0.3-0.5mg</li>
                            <li>• Repeat every 5-15 minutes as needed</li>
                            <li>• IV epinephrine for severe cases</li>
                            <li>• Remove allergen if possible</li>
                        </ul>
                    </div>
                    <div class="icon-card">
                        <i class="fas fa-wind text-blue-500"></i>
                        <h3 class="font-bold text-lg mb-3">Supportive Care</h3>
                        <ul class="text-sm space-y-1">
                            <li>• Supplemental oxygen</li>
                            <li>• Airway management if needed</li>
                            <li>• IV fluids for hypotension</li>
                            <li>• Antihistamines (H1 ± H2)</li>
                        </ul>
                    </div>
                </div>
                <div class="icon-card">
                    <i class="fas fa-list text-orange-500"></i>
                    <h3 class="font-bold text-lg mb-3">Severity Grading</h3>
                    <ul class="text-sm space-y-1">
                        <li><strong>Grade 1:</strong> Skin symptoms only</li>
                        <li><strong>Grade 2:</strong> Moderate multisystem involvement</li>
                        <li><strong>Grade 3:</strong> Hypotension, airway involvement</li>
                        <li><strong>Grade 4:</strong> Cardiac arrest</li>
                    </ul>
                </div>
                <div class="nav-buttons">
                    <button class="btn btn-secondary" data-on-click="prevSlide()"><i class="fas fa-arrow-left"></i>
                        Previous</button>
                    <button class="btn" data-on-click="nextSlide()">Next <i class="fas fa-arrow-right"></i></button>
                </div>
            </div>
        </div>
    </div>

    <!-- Slide 6: Respiratory Failure -->
    <div class="slide" id="slide6">
        <div class="container">
            <div class="header">
                <h1><i class="fas fa-lungs"></i> Respiratory Failure Resuscitation</h1>
                <p>Acute Respiratory Distress Management</p>
            </div>
            <div class="content">
                <h2 class="section-title">Hypoxemic vs Hypercapnic Respiratory Failure</h2>
                <div class="grid-2">
                    <div class="icon-card">
                        <i class="fas fa-wind text-blue-500"></i>
                        <h3 class="font-bold text-lg mb-3">Hypoxemic Failure (Type 1)</h3>
                        <ul class="text-sm space-y-1">
                            <li>• PaO2 < 60 mmHg on room air</li>
                            <li>• Causes: Pneumonia, ARDS, PE</li>
                            <li>• Treatment: Oxygen, ventilation</li>
                            <li>• Monitor for respiratory fatigue</li>
                        </ul>
                    </div>
                    <div class="icon-card">
                        <i class="fas fa-cloud text-green-500"></i>
                        <h3 class="font-bold text-lg mb-3">Hypercapnic Failure (Type 2)</h3>
                        <ul class="text-sm space-y-1">
                            <li>• PaCO2 > 45 mmHg with acidosis</li>
                            <li>• Causes: COPD, neuromuscular disease</li>
                            <li>• Treatment: Non-invasive ventilation</li>
                            <li>• Avoid over-oxygenation</li>
                        </ul>
                    </div>
                </div>
                <div class="icon-card">
                    <i class="fas fa-procedures text-red-500"></i>
                    <h3 class="font-bold text-lg mb-3">Intubation Criteria</h3>
                    <p>Airway protection, inability to maintain oxygenation/ventilation, altered mental status,
                        hemodynamic instability.</p>
                </div>
                <div class="nav-buttons">
                    <button class="btn btn-secondary" data-on-click="prevSlide()"><i class="fas fa-arrow-left"></i>
                        Previous</button>
                    <button class="btn" data-on-click="nextSlide()">Next <i class="fas fa-arrow-right"></i></button>
                </div>
            </div>
        </div>
    </div>

    <!-- Slide 7: Neurological Resuscitation -->
    <div class="slide" id="slide7">
        <div class="container">
            <div class="header">
                <h1><i class="fas fa-brain"></i> Neurological Resuscitation</h1>
                <p>Acute Brain Injury Management</p>
            </div>
            <div class="content">
                <h2 class="section-title">Neuroprotection Strategies</h2>
                <div class="grid-2">
                    <div class="icon-card">
                        <i class="fas fa-thermometer-half text-blue-500"></i>
                        <h3 class="font-bold text-lg mb-3">Temperature Management</h3>
                        <ul class="text-sm space-y-1">
                            <li>• Target temperature 35-37°C</li>
                            <li>• Prevent hyperthermia</li>
                            <li>• Monitor for shivering</li>
                            <li>• Consider therapeutic hypothermia</li>
                        </ul>
                    </div>
                    <div class="icon-card">
                        <i class="fas fa-tachometer-alt text-red-500"></i>
                        <h3 class="font-bold text-lg mb-3">Blood Pressure Control</h3>
                        <ul class="text-sm space-y-1">
                            <li>• Maintain CPP >60 mmHg</li>
                            <li>• Avoid hypotension</li>
                            <li>• Treat hypertension carefully</li>
                            <li>• Individualized targets</li>
                        </ul>
                    </div>
                </div>
                <div class="icon-card">
                    <i class="fas fa-pills text-green-500"></i>
                    <h3 class="font-bold text-lg mb-3">Neuroprotective Medications</h3>
                    <p>Hypertonic saline, mannitol for ICP control; prophylactic anticonvulsants; avoid corticosteroids
                        in TBI.</p>
                </div>
                <div class="nav-buttons">
                    <button class="btn btn-secondary" data-on-click="prevSlide()"><i class="fas fa-arrow-left"></i>
                        Previous</button>
                    <button class="btn" data-on-click="nextSlide()">Next <i class="fas fa-arrow-right"></i></button>
                </div>
            </div>
        </div>
    </div>

    <!-- Slide 8: Metabolic Resuscitation -->
    <div class="slide" id="slide8">
        <div class="container">
            <div class="header">
                <h1><i class="fas fa-flask"></i> Metabolic Resuscitation</h1>
                <p>Acid-Base & Electrolyte Emergencies</p>
            </div>
            <div class="content">
                <h2 class="section-title">Critical Metabolic Derangements</h2>
                <div class="grid-2">
                    <div class="icon-card">
                        <i class="fas fa-arrow-down text-blue-500"></i>
                        <h3 class="font-bold text-lg mb-3">Acidosis Management</h3>
                        <ul class="text-sm space-y-1">
                            <li>• pH <7.2 requires intervention</li>
                            <li>• Treat underlying cause first</li>
                            <li>• Sodium bicarbonate for severe acidosis</li>
                            <li>• Mechanical ventilation support</li>
                        </ul>
                    </div>
                    <div class="icon-card">
                        <i class="fas fa-arrow-up text-red-500"></i>
                        <h3 class="font-bold text-lg mb-3">Electrolyte Emergencies</h3>
                        <ul class="text-sm space-y-1">
                            <li>• Hyperkalemia: Calcium, insulin/glucose</li>
                            <li>• Hypokalemia: Replace cautiously</li>
                            <li>• Hypermagnesemia: Calcium gluconate</li>
                            <li>• Hypocalcemia: Calcium replacement</li>
                        </ul>
                    </div>
                </div>
                <div class="icon-card">
                    <i class="fas fa-balance-scale text-green-500"></i>
                    <h3 class="font-bold text-lg mb-3">Fluid & Buffer Therapy</h3>
                    <p>Normal saline vs lactated Ringer's; D5W vs D10W; consider TRIS-hydroxymethyl aminomethane for
                        metabolic acidosis.</p>
                </div>
                <div class="nav-buttons">
                    <button class="btn btn-secondary" data-on-click="prevSlide()"><i class="fas fa-arrow-left"></i>
                        Previous</button>
                    <button class="btn" data-on-click="nextSlide()">Next <i class="fas fa-arrow-right"></i></button>
                </div>
            </div>
        </div>
    </div>

    <!-- Slide 9: Pediatric Resuscitation -->
    <div class="slide" id="slide9">
        <div class="container">
            <div class="header">
                <h1><i class="fas fa-child"></i> Pediatric Resuscitation</h1>
                <p>Age-Specific Considerations</p>
            </div>
            <div class="content">
                <h2 class="section-title">PALS Guidelines & Modifications</h2>
                <div class="grid-2">
                    <div class="icon-card">
                        <i class="fas fa-compress text-blue-500"></i>
                        <h3 class="font-bold text-lg mb-3">CPR Modifications</h3>
                        <ul class="text-sm space-y-1">
                            <li>• Compression depth: 1/3 chest AP diameter</li>
                            <li>• 2 rescuer: 15:2 compression:ventilation</li>
                            <li>• 1 rescuer: 30:2 ratio</li>
                            <li>• Use Broselow tape for medications</li>
                        </ul>
                    </div>
                    <div class="icon-card">
                        <i class="fas fa-thermometer-half text-red-500"></i>
                        <h3 class="font-bold text-lg mb-3">Common Pediatric Arrest Causes</h3>
                        <ul class="text-sm space-y-1">
                            <li>• Respiratory failure (primary)</li>
                            <li>• Sepsis/shock</li>
                            <li>• Trauma</li>
                            <li>• Congenital heart disease</li>
                        </ul>
                    </div>
                </div>
                <div class="icon-card">
                    <i class="fas fa-syringe text-green-500"></i>
                    <h3 class="font-bold text-lg mb-3">Medication Dosing</h3>
                    <p>Epinephrine 0.01mg/kg IV/IO; defibrillation 2-4J/kg; adenosine 0.1-0.2mg/kg rapid IV push.</p>
                </div>
                <div class="nav-buttons">
                    <button class="btn btn-secondary" data-on-click="prevSlide()"><i class="fas fa-arrow-left"></i>
                        Previous</button>
                    <button class="btn" data-on-click="nextSlide()">Next <i class="fas fa-arrow-right"></i></button>
                </div>
            </div>
        </div>
    </div>

    <!-- Slide 10: Mass Casualty Resuscitation -->
    <div class="slide" id="slide10">
        <div class="container">
            <div class="header">
                <h1><i class="fas fa-users"></i> Mass Casualty Resuscitation</h1>
                <p>Disaster & Multi-Victim Scenarios</p>
            </div>
            <div class="content">
                <h2 class="section-title">START Triage & Resource Allocation</h2>
                <div class="grid-2">
                    <div class="icon-card">
                        <i class="fas fa-sort-amount-down text-red-500"></i>
                        <h3 class="font-bold text-lg mb-3">START Triage System</h3>
                        <ul class="text-sm space-y-1">
                            <li>• Red: Immediate (life-threatening)</li>
                            <li>• Yellow: Delayed (serious but stable)</li>
                            <li>• Green: Walking wounded</li>
                            <li>• Black: Deceased/expectant</li>
                        </ul>
                    </div>
                    <div class="icon-card">
                        <i class="fas fa-clock text-blue-500"></i>
                        <h3 class="font-bold text-lg mb-3">Resource Allocation</h3>
                        <ul class="text-sm space-y-1">
                            <li>• Greatest good for greatest number</li>
                            <li>• Triage based on likelihood of survival</li>
                            <li>• Limited resources consideration</li>
                            <li>• Ethical decision-making</li>
                        </ul>
                    </div>
                </div>
                <div class="icon-card">
                    <i class="fas fa-handshake text-green-500"></i>
                    <h3 class="font-bold text-lg mb-3">Interfacility Coordination</h3>
                    <p>Regional trauma systems, hospital diversion, mutual aid agreements, and communication protocols.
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

    <!-- Slide 11: Advanced Airway Management -->
    <div class="slide" id="slide11">
        <div class="container">
            <div class="header">
                <h1><i class="fas fa-lungs"></i> Advanced Airway Management</h1>
                <p>Endotracheal Intubation & Alternatives</p>
            </div>
            <div class="content">
                <h2 class="section-title">ACLS Airway Techniques</h2>
                <div class="grid-2">
                    <div class="icon-card">
                        <i class="fas fa-microphone text-blue-500"></i>
                        <h3 class="font-bold text-lg mb-3">Endotracheal Intubation</h3>
                        <ul class="text-sm space-y-1">
                            <li>• Confirm tube placement (5 methods)</li>
                            <li>• Secure tube and monitor position</li>
                            <li>• Ventilate at 8-10 breaths/min</li>
                            <li>• Minimize interruptions in CPR</li>
                        </ul>
                    </div>
                    <div class="icon-card">
                        <i class="fas fa-mask-ventilator text-green-500"></i>
                        <h3 class="font-bold text-lg mb-3">Supraglottic Airways</h3>
                        <ul class="text-sm space-y-1">
                            <li>• LMA, iGel, Combitube</li>
                            <li>• Easier to place than ETT</li>
                            <li>• Better than bag-mask for providers</li>
                            <li>• Confirm placement and ventilation</li>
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

    <!-- Slide 12: Post-Cardiac Arrest Care -->
    <div class="slide" id="slide12">
        <div class="container">
            <div class="header">
                <h1><i class="fas fa-hospital"></i> Post-Cardiac Arrest Care</h1>
                <p>Targeted Temperature Management</p>
            </div>
            <div class="content">
                <h2 class="section-title">Comprehensive Critical Care</h2>
                <div class="grid-2">
                    <div class="icon-card">
                        <i class="fas fa-thermometer-half text-blue-500"></i>
                        <h3 class="font-bold text-lg mb-3">Therapeutic Hypothermia</h3>
                        <ul class="text-sm space-y-1">
                            <li>• Target temperature 32-36°C</li>
                            <li>• Duration 12-24 hours</li>
                            <li>• Passive or active cooling</li>
                            <li>• Prevent shivering</li>
                        </ul>
                    </div>
                    <div class="icon-card">
                        <i class="fas fa-brain text-red-500"></i>
                        <h3 class="font-bold text-lg mb-3">Neurological Management</h3>
                        <ul class="text-sm space-y-1">
                            <li>• Sedation and analgesia</li>
                            <li>• EEG monitoring for seizures</li>
                            <li>• Optimize cerebral perfusion</li>
                            <li>• Avoid hyperthermia</li>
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

    <!-- Slide 13: Special Situations -->
    <div class="slide" id="slide13">
        <div class="container">
            <div class="header">
                <h1><i class="fas fa-exclamation-circle"></i> Special Resuscitation Situations</h1>
                <p>Unique Challenges</p>
            </div>
            <div class="content">
                <h2 class="section-title">Pregnancy & Other Special Cases</h2>
                <div class="grid-2">
                    <div class="icon-card">
                        <i class="fas fa-baby text-blue-500"></i>
                        <h3 class="font-bold text-lg mb-3">Pregnancy</h3>
                        <ul class="text-sm space-y-1">
                            <li>• Manual left uterine displacement</li>
                            <li>• Early intubation to protect airway</li>
                            <li>• Emergency cesarean if >20 weeks</li>
                            <li>• Standard ACLS algorithms apply</li>
                        </ul>
                    </div>
                    <div class="icon-card">
                        <i class="fas fa-pills text-red-500"></i>
                        <h3 class="font-bold text-lg mb-3">Toxicology</h3>
                        <ul class="text-sm space-y-1">
                            <li>• Specific antidotes when available</li>
                            <li>• Enhanced elimination techniques</li>
                            <li>• Modified ACLS for specific toxins</li>
                            <li>• Consult poison control</li>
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

    <!-- Slide 14: Team Dynamics -->
    <div class="slide" id="slide14">
        <div class="container">
            <div class="header">
                <h1><i class="fas fa-users"></i> Team Dynamics & Communication</h1>
                <p>Effective Resuscitation Teams</p>
            </div>
            <div class="content">
                <h2 class="section-title">Closed-Loop Communication</h2>
                <div class="grid-2">
                    <div class="icon-card">
                        <i class="fas fa-bullhorn text-blue-500"></i>
                        <h3 class="font-bold text-lg mb-3">Clear Communication</h3>
                        <ul class="text-sm space-y-1">
                            <li>• Use clear, concise language</li>
                            <li>• Confirm understanding</li>
                            <li>• Avoid ambiguous terms</li>
                            <li>• Use team member names</li>
                        </ul>
                    </div>
                    <div class="icon-card">
                        <i class="fas fa-user-cog text-green-500"></i>
                        <h3 class="font-bold text-lg mb-3">Role Assignment</h3>
                        <ul class="text-sm space-y-1">
                            <li>• Team leader coordinates</li>
                            <li>• Dedicated roles for each task</li>
                            <li>• Clear handoff of responsibilities</li>
                            <li>• Regular team debriefing</li>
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

    <!-- Slide 15: Case Study 1 -->
    <div class="slide" id="slide15">
        <div class="container">
            <div class="header">
                <h1><i class="fas fa-file-medical"></i> Case Study 1</h1>
                <p>VF Cardiac Arrest</p>
            </div>
            <div class="content">
                <h2 class="section-title">Patient Presentation</h2>
                <div class="bg-red-50 p-4 rounded-lg mb-6 border-l-4 border-red-500">
                    <p class="font-semibold">55-year-old male collapses in ED waiting room:</p>
                    <ul class="text-sm space-y-1 mt-2">
                        <li>• Witnessed collapse, initially responsive</li>
                        <li>• No pulse, agonal respirations</li>
                        <li>• VF rhythm on monitor</li>
                        <li>• CPR initiated immediately</li>
                    </ul>
                </div>
                <div class="grid-2">
                    <div class="icon-card">
                        <i class="fas fa-check text-green-500"></i>
                        <h3 class="font-bold text-lg mb-3">Correct Management</h3>
                        <ul class="text-sm space-y-1">
                            <li>• Defibrillate immediately (200J)</li>
                            <li>• Resume CPR for 2 minutes</li>
                            <li>• Epinephrine 1mg IV</li>
                            <li>• Amiodarone 300mg IV for refractory VF</li>
                        </ul>
                    </div>
                    <div class="icon-card">
                        <i class="fas fa-info-circle text-blue-500"></i>
                        <h3 class="font-bold text-lg mb-3">Key Points</h3>
                        <ul class="text-sm space-y-1">
                            <li>• VF is shockable rhythm</li>
                            <li>• Minimize CPR interruptions</li>
                            <li>• Antiarrhythmics after 3 shocks</li>
                            <li>• Consider H's and T's</li>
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

    <!-- Slide 16: Case Study 2 -->
    <div class="slide" id="slide16">
        <div class="container">
            <div class="header">
                <h1><i class="fas fa-file-medical"></i> Case Study 2</h1>
                <p>Asystolic Arrest</p>
            </div>
            <div class="content">
                <h2 class="section-title">Patient Presentation</h2>
                <div class="bg-gray-50 p-4 rounded-lg mb-6 border-l-4 border-gray-500">
                    <p class="font-semibold">78-year-old female found unresponsive:</p>
                    <ul class="text-sm space-y-1 mt-2">
                        <li>• No pulse, no respirations</li>
                        <li>• Asystole on monitor</li>
                        <li>• CPR in progress for 10 minutes</li>
                        <li>• No response to initial treatments</li>
                    </ul>
                </div>
                <div class="grid-2">
                    <div class="icon-card">
                        <i class="fas fa-syringe text-blue-500"></i>
                        <h3 class="font-bold text-lg mb-3">Management Approach</h3>
                        <ul class="text-sm space-y-1">
                            <li>• Continue high-quality CPR</li>
                            <li>• Epinephrine 1mg IV q3-5min</li>
                            <li>• Search for reversible causes</li>
                            <li>• Consider termination if no response</li>
                        </ul>
                    </div>
                    <div class="icon-card">
                        <i class="fas fa-search text-red-500"></i>
                        <h3 class="font-bold text-lg mb-3">H's and T's Assessment</h3>
                        <ul class="text-sm space-y-1">
                            <li>• Hypovolemia, hypoxia, hydrogen ion</li>
                            <li>• Hyper/hypokalemia, hypothermia</li>
                            <li>• Toxins, tamponade, thrombosis</li>
                            <li>• Tension pneumothorax</li>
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

    <!-- Slide 17: Key Takeaways -->
    <div class="slide" id="slide17">
        <div class="container">
            <div class="header">
                <h1><i class="fas fa-lightbulb"></i> Key Takeaways</h1>
                <p>Essential Resuscitation Principles</p>
            </div>
            <div class="content">
                <h2 class="section-title">Mastering ACLS & Resuscitation</h2>
                <div class="grid-2">
                    <div class="icon-card">
                        <i class="fas fa-brain text-blue-500"></i>
                        <h3 class="font-bold text-lg mb-3">Systematic Approach</h3>
                        <ul class="text-sm space-y-1">
                            <li>• ABCDE assessment framework</li>
                            <li>• Algorithm-based decision making</li>
                            <li>• High-quality CPR fundamentals</li>
                            <li>• Minimize interruptions</li>
                        </ul>
                    </div>
                    <div class="icon-card">
                        <i class="fas fa-users text-green-500"></i>
                        <h3 class="font-bold text-lg mb-3">Team Coordination</h3>
                        <ul class="text-sm space-y-1">
                            <li>• Clear communication protocols</li>
                            <li>• Role assignment and delegation</li>
                            <li>• Closed-loop communication</li>
                            <li>• Regular team debriefing</li>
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

    <!-- Slide 18: Summary -->
    <div class="slide" id="slide18">
        <div class="container">
            <div class="header">
                <h1><i class="fas fa-clipboard-check"></i> Course Summary</h1>
                <p>Comprehensive Multi-System Resuscitation</p>
            </div>
            <div class="content">
                <h2 class="section-title">Mastering Comprehensive Resuscitation</h2>
                <div class="icon-container">
                    <div class="icon-card">
                        <i class="fas fa-sitemap text-blue-500"></i>
                        <h3 class="font-bold text-xl mb-2">Multi-System Approach</h3>
                        <p>Integrated resuscitation across trauma, sepsis, anaphylaxis, and respiratory failure</p>
                    </div>
                    <div class="icon-card">
                        <i class="fas fa-users text-green-500"></i>
                        <h3 class="font-bold text-xl mb-2">Context-Specific Care</h3>
                        <p>Adaptation of principles to pediatric, neurological, and mass casualty scenarios</p>
                    </div>
                    <div class="icon-card">
                        <i class="fas fa-brain text-red-500"></i>
                        <h3 class="font-bold text-xl mb-2">Advanced Critical Care</h3>
                        <p>Complex resuscitation strategies and resource allocation in disaster settings</p>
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

    <!-- Slide 19: MCQ 1 -->
    <div class="slide" id="slide19">
        <div class="container">
            <div class="header">
                <h1><i class="fas fa-question-circle"></i> Quiz Question 1</h1>
                <p>Test Your Knowledge</p>
            </div>
            <div class="content">
                <h2 class="section-title">What is the first priority in the ABCDE systematic assessment framework?</h2>
                <div class="quiz-options">
                    <button class="quiz-option" data-on-click="selectOption(1, 'A', this)">A. Airway management</button>
                    <button class="quiz-option" data-on-click="selectOption(1, 'B', this)">B. Breathing assessment</button>
                    <button class="quiz-option" data-on-click="selectOption(1, 'C', this)">C. Circulation check</button>
                    <button class="quiz-option" data-on-click="selectOption(1, 'D', this)">D. Environment control</button>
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

    <!-- Slide 20: MCQ 2 -->
    <div class="slide" id="slide20">
        <div class="container">
            <div class="header">
                <h1><i class="fas fa-question-circle"></i> Quiz Question 2</h1>
                <p>Test Your Knowledge</p>
            </div>
            <div class="content">
                <h2 class="section-title">What is the immediate treatment for anaphylactic shock?</h2>
                <div class="quiz-options">
                    <button class="quiz-option" data-on-click="selectOption(2, 'A', this)">A. Intravenous
                        corticosteroids</button>
                    <button class="quiz-option" data-on-click="selectOption(2, 'B', this)">B. Intramuscular
                        epinephrine</button>
                    <button class="quiz-option" data-on-click="selectOption(2, 'C', this)">C. Oral antihistamines</button>
                    <button class="quiz-option" data-on-click="selectOption(2, 'D', this)">D. Subcutaneous fluids</button>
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

    <!-- Slide 21: MCQ 3 -->
    <div class="slide" id="slide21">
        <div class="container">
            <div class="header">
                <h1><i class="fas fa-question-circle"></i> Quiz Question 3</h1>
                <p>Test Your Knowledge</p>
            </div>
            <div class="content">
                <h2 class="section-title">What is included in the sepsis Hour-1 Bundle?</h2>
                <div class="quiz-options">
                    <button class="quiz-option" data-on-click="selectOption(3, 'A', this)">A. Lactate measurement and
                        antibiotics</button>
                    <button class="quiz-option" data-on-click="selectOption(3, 'B', this)">B. Blood cultures and
                        imaging</button>
                    <button class="quiz-option" data-on-click="selectOption(3, 'C', this)">C. Vasopressors and mechanical
                        ventilation</button>
                    <button class="quiz-option" data-on-click="selectOption(3, 'D', this)">D. Central line placement</button>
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

    <!-- Slide 22: MCQ 4 -->
    <div class="slide" id="slide22">
        <div class="container">
            <div class="header">
                <h1><i class="fas fa-question-circle"></i> Quiz Question 4</h1>
                <p>Test Your Knowledge</p>
            </div>
            <div class="content">
                <h2 class="section-title">What distinguishes Type 1 from Type 2 respiratory failure?</h2>
                <div class="quiz-options">
                    <button class="quiz-option" data-on-click="selectOption(4, 'A', this)">A. Type 1 has high PaO2, Type 2 has
                        low PaO2</button>
                    <button class="quiz-option" data-on-click="selectOption(4, 'B', this)">B. Type 1 has low PaO2, Type 2 has
                        high PaCO2</button>
                    <button class="quiz-option" data-on-click="selectOption(4, 'C', this)">C. Type 1 affects adults, Type 2
                        affects children</button>
                    <button class="quiz-option" data-on-click="selectOption(4, 'D', this)">D. Type 1 is acute, Type 2 is
                        chronic</button>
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

    <!-- Slide 23: MCQ 5 -->
    <div class="slide" id="slide23">
        <div class="container">
            <div class="header">
                <h1><i class="fas fa-question-circle"></i> Quiz Question 5</h1>
                <p>Test Your Knowledge</p>
            </div>
            <div class="content">
                <h2 class="section-title">What does the START triage system categorize patients by?</h2>
                <div class="quiz-options">
                    <button class="quiz-option" data-on-click="selectOption(5, 'A', this)">A. Age and gender</button>
                    <button class="quiz-option" data-on-click="selectOption(5, 'B', this)">B. Color-coded priority
                        levels</button>
                    <button class="quiz-option" data-on-click="selectOption(5, 'C', this)">C. Time of arrival</button>
                    <button class="quiz-option" data-on-click="selectOption(5, 'D', this)">D. Chief complaint</button>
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

    <!-- Slide 24: Completion -->
    <div class="slide" id="slide24">
        <div class="container">
            <div class="header">
                <h1>Course Completed!</h1>
                <p>Resuscitation - References & Final Assessment</p>
            </div>
            <div class="content">
                <h2 class="section-title">Key Guidelines and Studies</h2>
                <div class="grid grid-cols-2 gap-6 mb-8">
                    <div class="bg-blue-50 p-4 rounded-lg">
                        <h4 class="font-bold text-blue-800">Resuscitation Guidelines (AHA/ERC)</h4>
                        <ul class="space-y-1 text-sm">
                            <li>• ACLS Algorithms (2025)</li>
                            <li>• Post-Arrest Care Bundle</li>
                            <li>• High-Quality CPR Metrics</li>
                        </ul>
                    </div>
                    <div class="bg-green-50 p-4 rounded-lg">
                        <h4 class="font-bold text-green-800">Critical Care Updates</h4>
                        <ul class="space-y-1 text-sm">
                            <li>• ECPR Considerations</li>
                            <li>• Neuroprognostication</li>
                            <li>• Targeted Temperature Management</li>
                        </ul>
                    </div>
                </div>

                <div class="icon-container mb-8">
                    <div class="icon-card">
                        <i class="fas fa-sitemap text-red-500"></i>
                        <h3 class="font-bold text-xl mb-2">Multi-System Mastery</h3>
                        <p>Comprehensive approach to trauma, sepsis, anaphylaxis, and respiratory resuscitation</p>
                    </div>
                    <div class="icon-card">
                        <i class="fas fa-users text-green-500"></i>
                        <h3 class="font-bold text-xl mb-2">Adaptive Leadership</h3>
                        <p>Enhanced ability to coordinate teams across diverse critical care scenarios</p>
                    </div>
                    <div class="icon-card">
                        <i class="fas fa-award text-blue-500"></i>
                        <h3 class="font-bold text-xl mb-2">Professional Excellence</h3>
                        <p>Contributed to improved patient outcomes in multi-system critical care</p>
                    </div>
                </div>

                <div class="text-center">
                    <div class="bg-green-50 p-8 rounded-lg mb-6">
                        <i class="fas fa-trophy text-6xl text-green-600 mb-4"></i>
                        <h2 class="text-2xl font-bold text-green-800 mb-2">Congratulations!</h2>
                        <p class="text-lg text-green-700">You have successfully completed the Resuscitation course.</p>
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



    <script nonce="<?php echo $cspNonce; ?>">
        function closeAuthorBox() {
            document.getElementById('author-box').style.display = 'none';
        }

        function showCopyrightInfo() {
            alert('© 2025 Emergency Medicine Education Platform\n\nAll content is for educational purposes only and is not intended as medical advice.\n\nCreated by AAliMD 🇸🇦\n\nReferences and guidelines cited are current as of 2025.');
        }
    </script>

    <script nonce="<?php echo $cspNonce; ?>">
        let currentSlide = 1;
        let slides;
        let totalSlides = 24;

        // Quiz answers for individual MCQ slides
        function selectOption(questionNumber, selectedAnswer, element) {
            // Remove previous selections
            const options = element.parentElement.querySelectorAll('.quiz-option');
            options.forEach(opt => opt.classList.remove('selected', 'correct', 'incorrect'));

            // Mark selected option
            element.classList.add('selected');

            // Define correct answers
            const correctAnswers = {
                1: 'A', // Airway management first in ABCDE
                2: 'B', // Intramuscular epinephrine for anaphylaxis
                3: 'A', // Lactate measurement and antibiotics in sepsis bundle
                4: 'B', // Type 1 has low PaO2, Type 2 has high PaCO2
                5: 'B'  // Color-coded priority levels in START triage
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
                    correct: "ABCDE prioritizes Airway first, then Breathing, Circulation, Disability, and Exposure in systematic assessment.",
                    incorrect: "Airway management is always the first priority in the ABCDE approach to ensure oxygenation."
                },
                2: {
                    correct: "Epinephrine IM 0.3-0.5mg is the immediate treatment for anaphylaxis, followed by supportive care.",
                    incorrect: "Epinephrine is the first-line treatment for anaphylaxis. IM administration is preferred over IV."
                },
                3: {
                    correct: "The Surviving Sepsis Campaign recommends the Hour-1 Bundle including fluids, antibiotics, and lactate measurement.",
                    incorrect: "Early goal-directed therapy in sepsis includes rapid fluid resuscitation and antibiotic administration."
                },
                4: {
                    correct: "Hypoxemic respiratory failure (Type 1) has low PaO2, while Type 2 involves CO2 retention and acidosis.",
                    incorrect: "Type 1 (hypoxemic) has low PaO2, Type 2 (hypercapnic) has high PaCO2 with respiratory acidosis."
                },
                5: {
                    correct: "START triage categorizes patients as Immediate (red), Delayed (yellow), Walking (green), or Expectant (black).",
                    incorrect: "In mass casualty incidents, START triage prioritizes patients based on immediate life threats."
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

        // Quiz functions (assuming 'questions' array is defined elsewhere or dynamically loaded)
        function loadQuestion() {
            // Placeholder for quiz questions array
            const questions = [
                {
                    question: "Which of the following is the first priority in the ABCDE approach to a critically ill patient?",
                    options: ["Airway management", "Breathing assessment", "Circulation support", "Disability evaluation"],
                    correct: 0,
                    explanation: "Airway management is always the first priority to ensure patency and protect against aspiration."
                },
                {
                    question: "What is the primary treatment for anaphylaxis?",
                    options: ["Antihistamines", "Intramuscular epinephrine", "Corticosteroids", "IV fluids"],
                    correct: 1,
                    explanation: "Intramuscular epinephrine is the first-line treatment for anaphylaxis, administered without delay."
                },
                {
                    question: "Which component is part of the 'Hour-1 Bundle' for sepsis management?",
                    options: ["Lactate measurement and antibiotics", "Vasopressors for hypotension", "Blood cultures after antibiotics", "CT scan of the abdomen"],
                    correct: 0,
                    explanation: "The Hour-1 Bundle includes measuring lactate, obtaining blood cultures, administering broad-spectrum antibiotics, and rapid administration of IV fluids for hypotension or lactate ≥4 mmol/L."
                },
                {
                    question: "How is Type 1 (hypoxemic) respiratory failure primarily characterized?",
                    options: ["High PaCO2 and normal PaO2", "Low PaO2 and normal or low PaCO2", "Normal PaO2 and normal PaCO2", "High PaCO2 and low pH"],
                    correct: 1,
                    explanation: "Type 1 respiratory failure is characterized by low PaO2 (hypoxemia) with normal or low PaCO2."
                },
                {
                    question: "In START triage, what color tag is assigned to a patient who is breathing, has a radial pulse, and can follow commands?",
                    options: ["Red (Immediate)", "Yellow (Delayed)", "Green (Minor)", "Black (Expectant)"],
                    correct: 1,
                    explanation: "A patient who is breathing, has a radial pulse, and can follow commands is classified as Yellow (Delayed) in START triage."
                }
            ];

            const q = questions[currentQuestion];
            document.getElementById('quizQuestionTitle').textContent = `Question ${currentQuestion + 1} of ${questions.length}`;
            document.getElementById('quizQuestion').textContent = q.question;
            const optionsDiv = document.getElementById('quizOptions');
            optionsDiv.innerHTML = '';
            q.options.forEach((opt, index) => {
                const div = document.createElement('div');
                div.className = 'quiz-option';
                div.innerHTML = `<span class="font-bold mr-3">${String.fromCharCode(65 + index)}.</span> <div>${opt}</div>`;
                div.onclick = () => selectAnswer(div, index, q.correct, q.explanation, questions);
                optionsDiv.appendChild(div);
            });
            document.getElementById('quizExplanation').style.display = 'none';
            document.getElementById('nextBtn').style.display = 'none';
        }

        function selectAnswer(element, index, correctIndex, explanation, questions) {
            const isCorrect = index === correctIndex;
            const options = document.querySelectorAll('.quiz-option');
            const explanationDiv = document.getElementById('quizExplanation');

            // Disable all options first
            options.forEach(opt => {
                opt.classList.add('disabled');
                opt.onclick = null;
            });

            element.classList.add('selected');

            // Create feedback message
            let feedbackHtml = '';
            if (isCorrect) {
                element.classList.add('correct');
                feedbackHtml = `<div class="mb-3 p-3 rounded-lg bg-green-100 border-l-4 border-green-500">
                    <h4 class="font-bold text-green-700 flex items-center gap-2">
                        <i class="fas fa-check-circle"></i> Correct!
                    </h4>
                    <p class="text-green-600 mt-1">Well done! You selected the right answer.</p>
                </div>`;
            } else {
                element.classList.add('incorrect');
                // Highlight the correct answer
                options[correctIndex].classList.add('correct');
                feedbackHtml = `<div class="mb-3 p-3 rounded-lg bg-red-100 border-l-4 border-red-500">
                    <h4 class="font-bold text-red-700 flex items-center gap-2">
                        <i class="fas fa-times-circle"></i> Incorrect
                    </h4>
                    <p class="text-red-600 mt-1">The correct answer is highlighted in green.</p>
                </div>`;
            }

            // Show feedback + explanation
            explanationDiv.innerHTML = feedbackHtml + `<div class="p-3 bg-blue-50 rounded-lg border-l-4 border-blue-500">
                <h4 class="font-bold text-blue-700">Explanation</h4>
                <p class="text-gray-700 mt-1">${explanation}</p>
            </div>`;
            explanationDiv.style.display = 'block';

            // Show next button
            document.getElementById('nextBtn').style.display = 'inline-flex';
            if (currentQuestion >= questions.length - 1) {
                document.getElementById('nextBtn').textContent = 'Finish Quiz';
            }
        }

        function nextQuizQuestion() {
            // Placeholder for quiz questions array
            const questions = [
                {
                    question: "Which of the following is the first priority in the ABCDE approach to a critically ill patient?",
                    options: ["Airway management", "Breathing assessment", "Circulation support", "Disability evaluation"],
                    correct: 0,
                    explanation: "Airway management is always the first priority to ensure patency and protect against aspiration."
                },
                {
                    question: "What is the primary treatment for anaphylaxis?",
                    options: ["Antihistamines", "Intramuscular epinephrine", "Corticosteroids", "IV fluids"],
                    correct: 1,
                    explanation: "Intramuscular epinephrine is the first-line treatment for anaphylaxis, administered without delay."
                },
                {
                    question: "Which component is part of the 'Hour-1 Bundle' for sepsis management?",
                    options: ["Lactate measurement and antibiotics", "Vasopressors for hypotension", "Blood cultures after antibiotics", "CT scan of the abdomen"],
                    correct: 0,
                    explanation: "The Hour-1 Bundle includes measuring lactate, obtaining blood cultures, administering broad-spectrum antibiotics, and rapid administration of IV fluids for hypotension or lactate ≥4 mmol/L."
                },
                {
                    question: "How is Type 1 (hypoxemic) respiratory failure primarily characterized?",
                    options: ["High PaCO2 and normal PaO2", "Low PaO2 and normal or low PaCO2", "Normal PaO2 and normal PaCO2", "High PaCO2 and low pH"],
                    correct: 1,
                    explanation: "Type 1 respiratory failure is characterized by low PaO2 (hypoxemia) with normal or low PaCO2."
                },
                {
                    question: "In START triage, what color tag is assigned to a patient who is breathing, has a radial pulse, and can follow commands?",
                    options: ["Red (Immediate)", "Yellow (Delayed)", "Green (Minor)", "Black (Expectant)"],
                    correct: 1,
                    explanation: "A patient who is breathing, has a radial pulse, and can follow commands is classified as Yellow (Delayed) in START triage."
                }
            ];

            currentQuestion++;
            if (currentQuestion < questions.length) {
                loadQuestion();
            } else {
                // Quiz completed, go to references slide (slide 4)
                showSlide(4);
            }
        }

        function startQuiz() {
            currentQuestion = 0;
            loadQuestion();
            showSlide(3);
        }

        function closeAuthorBox() {
            document.getElementById('author-box').style.display = 'none';
        }

        function showCopyrightInfo() {
            alert('© 2025 Emergency Medicine Education Platform\n\nAll content is for educational purposes only and is not intended as medical advice.\n\nCreated by AAliMD 🇸🇦\n\nReferences and guidelines cited are current as of 2025.');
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
            slides = document.querySelectorAll('.slide');
            totalSlides = slides.length;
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