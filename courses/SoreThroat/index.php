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
$courseTitle = 'Sore Throat Management';
$courseSubtitle = 'Evaluation & Treatment in Emergency Medicine';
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
                <p class="text-lg text-gray-600 mb-6">This comprehensive course covers sore throat evaluation and
                    management in emergency medicine. By the end of this course, you will be able to:</p>
                <div class="icon-container">
                    <div class="icon-card">
                        <i class="fas fa-brain text-blue-500"></i>
                        <h3 class="font-bold text-xl mb-2">Master Differential Diagnosis</h3>
                        <p>Differentiate between viral, bacterial, and serious causes of sore throat</p>
                    </div>
                    <div class="icon-card">
                        <i class="fas fa-stethoscope text-green-500"></i>
                        <h3 class="font-bold text-xl mb-2">Perform Accurate Assessment</h3>
                        <p>Conduct thorough history, physical exam, and appropriate testing</p>
                    </div>
                    <div class="icon-card">
                        <i class="fas fa-book-medical text-purple-500"></i>
                        <h3 class="font-bold text-xl mb-2">Apply Evidence-Based Treatment</h3>
                        <p>Implement appropriate antibiotic stewardship and symptom management</p>
                    </div>
                </div>
                <div class="nav-buttons">
                    <div></div>
                    <button class="btn" data-on-click="nextSlide()">Begin Course <i class="fas fa-arrow-right"></i></button>
                </div>
            </div>
        </div>
    </div>

    <!-- Slide 2: Epidemiology & Impact -->
    <div class="slide" id="slide2">
        <div class="container">
            <div class="header">
                <h1><i class="fas fa-chart-bar"></i> Epidemiology & Clinical Impact</h1>
                <p>Understanding the Scope of Sore Throat</p>
            </div>
            <div class="content">
                <h2 class="section-title">Why Sore Throat Matters in Emergency Medicine</h2>
                <div class="grid-2">
                    <div class="icon-card">
                        <i class="fas fa-users text-blue-500"></i>
                        <h3 class="font-bold text-lg mb-3">Prevalence</h3>
                        <ul class="text-sm space-y-1">
                            <li>• 2-3% of all ED visits annually</li>
                            <li>• Peak incidence: Winter months</li>
                            <li>• Children: 6-8 episodes/year</li>
                            <li>• Adults: 2-4 episodes/year</li>
                        </ul>
                    </div>
                    <div class="icon-card">
                        <i class="fas fa-exclamation-triangle text-red-500"></i>
                        <h3 class="font-bold text-lg mb-3">Clinical Significance</h3>
                        <ul class="text-sm space-y-1">
                            <li>• Most cases are viral (70-90%)</li>
                            <li>• Bacterial causes: 10-30%</li>
                            <li>• Serious complications possible</li>
                            <li>• Healthcare cost impact: $1.8B/year</li>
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

    <!-- Slide 3: Anatomy & Physiology -->
    <div class="slide" id="slide3">
        <div class="container">
            <div class="header">
                <h1><i class="fas fa-user"></i> Anatomy & Pathophysiology</h1>
                <p>The Pharyngeal Region</p>
            </div>
            <div class="content">
                <h2 class="section-title">Understanding Pharyngeal Anatomy</h2>
                <div class="grid-2">
                    <div class="icon-card">
                        <i class="fas fa-search text-blue-500"></i>
                        <h3 class="font-bold text-lg mb-3">Pharyngeal Structures</h3>
                        <ul class="text-sm space-y-1">
                            <li>• Oropharynx: Behind oral cavity</li>
                            <li>• Nasopharynx: Behind nasal cavity</li>
                            <li>• Hypopharynx: Above larynx</li>
                            <li>• Tonsils & adenoids</li>
                        </ul>
                    </div>
                    <div class="icon-card">
                        <i class="fas fa-virus text-red-500"></i>
                        <h3 class="font-bold text-lg mb-3">Pathophysiologic Mechanisms</h3>
                        <ul class="text-sm space-y-1">
                            <li>• Mucosal inflammation</li>
                            <li>• Viral epithelial invasion</li>
                            <li>• Bacterial toxin production</li>
                            <li>• Immunologic response</li>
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

    <!-- Slide 4: Differential Diagnosis -->
    <div class="slide" id="slide4">
        <div class="container">
            <div class="header">
                <h1><i class="fas fa-list-ul"></i> Differential Diagnosis</h1>
                <p>Common & Serious Causes</p>
            </div>
            <div class="content">
                <h2 class="section-title">Viral vs Bacterial vs Serious Causes</h2>
                <div class="grid-3">
                    <div class="icon-card">
                        <i class="fas fa-virus text-blue-500"></i>
                        <h3 class="font-bold text-lg mb-3">Viral (70-90%)</h3>
                        <ul class="text-sm space-y-1">
                            <li>• Rhinovirus</li>
                            <li>• Coronavirus</li>
                            <li>• Adenovirus</li>
                            <li>• Influenza</li>
                        </ul>
                    </div>
                    <div class="icon-card">
                        <i class="fas fa-bacteria text-red-500"></i>
                        <h3 class="font-bold text-lg mb-3">Bacterial (10-30%)</h3>
                        <ul class="text-sm space-y-1">
                            <li>• Group A Strep (15-30%)</li>
                            <li>• Mycoplasma</li>
                            <li>• Chlamydia</li>
                            <li>• Gonorrhea</li>
                        </ul>
                    </div>
                    <div class="icon-card">
                        <i class="fas fa-exclamation-circle text-orange-500"></i>
                        <h3 class="font-bold text-lg mb-3">Serious Causes</h3>
                        <ul class="text-sm space-y-1">
                            <li>• Epiglottitis</li>
                            <li>• Retropharyngeal abscess</li>
                            <li>• Lemierre's syndrome</li>
                            <li>• Ludwig's angina</li>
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

    <!-- Slide 5: Clinical Presentation -->
    <div class="slide" id="slide5">
        <div class="container">
            <div class="header">
                <h1><i class="fas fa-stethoscope"></i> Clinical Presentation</h1>
                <p>History & Physical Examination</p>
            </div>
            <div class="content">
                <h2 class="section-title">Key History Elements</h2>
                <div class="grid-2">
                    <div class="icon-card">
                        <i class="fas fa-clock text-blue-500"></i>
                        <h3 class="font-bold text-lg mb-3">Onset & Duration</h3>
                        <ul class="text-sm space-y-1">
                            <li>• Acute (&lt; 1 week) vs chronic</li>
                            <li>• Associated URI symptoms</li>
                            <li>• Fever pattern</li>
                            <li>• Voice changes</li>
                        </ul>
                    </div>
                    <div class="icon-card">
                        <i class="fas fa-exclamation-triangle text-red-500"></i>
                        <h3 class="font-bold text-lg mb-3">Red Flags</h3>
                        <ul class="text-sm space-y-1">
                            <li>• Dysphagia/drooling</li>
                            <li>• Stridor/respiratory distress</li>
                            <li>• High fever (>101.5°F)</li>
                            <li>• Toxic appearance</li>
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

    <!-- Slide 6: Physical Examination -->
    <div class="slide" id="slide6">
        <div class="container">
            <div class="header">
                <h1><i class="fas fa-search"></i> Physical Examination</h1>
                <p>Systematic Assessment</p>
            </div>
            <div class="content">
                <h2 class="section-title">Key Physical Findings</h2>
                <div class="grid-2">
                    <div class="icon-card">
                        <i class="fas fa-eye text-blue-500"></i>
                        <h3 class="font-bold text-lg mb-3">Visual Inspection</h3>
                        <ul class="text-sm space-y-1">
                            <li>• Tonsillar erythema/exudate</li>
                            <li>• Palatal petechiae</li>
                            <li>• Uvular deviation</li>
                            <li>• Peritonsillar swelling</li>
                        </ul>
                    </div>
                    <div class="icon-card">
                        <i class="fas fa-hand-paper text-green-500"></i>
                        <h3 class="font-bold text-lg mb-3">Palpation & Maneuvers</h3>
                        <ul class="text-sm space-y-1">
                            <li>• Anterior cervical adenopathy</li>
                            <li>• Trismus (limited mouth opening)</li>
                            <li>• Cricothyroid membrane</li>
                            <li>• Airway assessment</li>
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

    <!-- Slide 7: Diagnostic Testing -->
    <div class="slide" id="slide7">
        <div class="container">
            <div class="header">
                <h1><i class="fas fa-microscope"></i> Diagnostic Testing</h1>
                <p>Appropriate Use of Laboratory Tests</p>
            </div>
            <div class="content">
                <h2 class="section-title">Modified Centor/McIsaac for Strep Testing</h2>
                <div class="grid-2">
                    <div class="icon-card">
                        <i class="fas fa-check-circle text-green-500"></i>
                        <h3 class="font-bold text-lg mb-3">Use Score to Guide Testing</h3>
                        <ul class="text-sm space-y-1">
                            <li>• Tonsillar exudate</li>
                            <li>• Tender anterior cervical nodes</li>
                            <li>• Fever >100.4°F (38°C)</li>
                            <li>• Absence of cough</li>
                        </ul>
                    </div>
                    <div class="icon-card">
                        <i class="fas fa-flask text-blue-500"></i>
                        <h3 class="font-bold text-lg mb-3">Testing Options</h3>
                        <ul class="text-sm space-y-1">
                            <li>• Rapid antigen test (primary)</li>
                            <li>• Throat culture (backup)</li>
                            <li>• PCR testing (research)</li>
                            <li>• Blood cultures if sepsis suspected</li>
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

    <!-- Slide 8: Viral Pharyngitis -->
    <div class="slide" id="slide8">
        <div class="container">
            <div class="header">
                <h1><i class="fas fa-virus"></i> Viral Pharyngitis</h1>
                <p>Most Common Cause of Sore Throat</p>
            </div>
            <div class="content">
                <h2 class="section-title">Clinical Features & Management</h2>
                <div class="grid-2">
                    <div class="icon-card">
                        <i class="fas fa-thermometer-half text-red-500"></i>
                        <h3 class="font-bold text-lg mb-3">Presentation</h3>
                        <ul class="text-sm space-y-1">
                            <li>• Gradual onset</li>
                            <li>• Low-grade fever</li>
                            <li>• Cough, rhinorrhea, conjunctivitis</li>
                            <li>• Mild tonsillar erythema</li>
                        </ul>
                    </div>
                    <div class="icon-card">
                        <i class="fas fa-pills text-green-500"></i>
                        <h3 class="font-bold text-lg mb-3">Management</h3>
                        <ul class="text-sm space-y-1">
                            <li>• Supportive care only</li>
                            <li>• Acetaminophen/NSAIDs for pain</li>
                            <li>• Throat lozenges/humidification</li>
                            <li>• No antibiotics needed</li>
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

    <!-- Slide 9: Streptococcal Pharyngitis -->
    <div class="slide" id="slide9">
        <div class="container">
            <div class="header">
                <h1><i class="fas fa-bacteria"></i> Streptococcal Pharyngitis</h1>
                <p>Group A Streptococcus</p>
            </div>
            <div class="content">
                <h2 class="section-title">Diagnosis & Treatment</h2>
                <div class="grid-2">
                    <div class="icon-card">
                        <i class="fas fa-search text-blue-500"></i>
                        <h3 class="font-bold text-lg mb-3">Clinical Features Raising Suspicion</h3>
                        <ul class="text-sm space-y-1">
                            <li>• Sudden onset sore throat</li>
                            <li>• Fever >101°F</li>
                            <li>• Tender anterior cervical nodes</li>
                            <li>• Tonsillar exudate/petechiae</li>
                            <li>• Confirm with RADT/culture unless clear viral features predominate</li>
                        </ul>
                    </div>
                    <div class="icon-card">
                        <i class="fas fa-syringe text-green-500"></i>
                        <h3 class="font-bold text-lg mb-3">Treatment</h3>
                        <ul class="text-sm space-y-1">
                            <li>• Penicillin V 500mg PO BID-TID ×10 days</li>
                            <li>• Amoxicillin 500mg PO BID ×10 days (or 1000mg once daily)</li>
                            <li>• Azithromycin if penicillin allergic</li>
                            <li>• Complete full course</li>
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

    <!-- Slide 10: Complications -->
    <div class="slide" id="slide10">
        <div class="container">
            <div class="header">
                <h1><i class="fas fa-exclamation-triangle"></i> Complications & Suppurative Disease</h1>
                <p>Recognizing Serious Complications</p>
            </div>
            <div class="content">
                <h2 class="section-title">Local & Systemic Complications</h2>
                <div class="grid-2">
                    <div class="icon-card">
                        <i class="fas fa-plus-circle text-red-500"></i>
                        <h3 class="font-bold text-lg mb-3">Suppurative Complications</h3>
                        <ul class="text-sm space-y-1">
                            <li>• Peritonsillar abscess</li>
                            <li>• Retropharyngeal abscess</li>
                            <li>• Ludwig's angina</li>
                            <li>• Lemierre's syndrome</li>
                        </ul>
                    </div>
                    <div class="icon-card">
                        <i class="fas fa-heart text-orange-500"></i>
                        <h3 class="font-bold text-lg mb-3">Non-Suppurative Complications</h3>
                        <ul class="text-sm space-y-1">
                            <li>• Acute rheumatic fever</li>
                            <li>• Post-streptococcal GN</li>
                            <li>• Pediatric autoimmune neuropsychiatric disorders</li>
                            <li>• Scarlet fever</li>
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

    <!-- Slide 11: Peritonsillar Abscess -->
    <div class="slide" id="slide11">
        <div class="container">
            <div class="header">
                <h1><i class="fas fa-circle"></i> Peritonsillar Abscess</h1>
                <p>Most Common Deep Neck Infection</p>
            </div>
            <div class="content">
                <h2 class="section-title">Clinical Presentation & Management</h2>
                <div class="grid-2">
                    <div class="icon-card">
                        <i class="fas fa-stethoscope text-red-500"></i>
                        <h3 class="font-bold text-lg mb-3">Signs & Symptoms</h3>
                        <ul class="text-sm space-y-1">
                            <li>• Severe sore throat (unilateral)</li>
                            <li>• Trismus (can't open mouth)</li>
                            <li>• "Hot potato" voice</li>
                            <li>• Uvular deviation</li>
                        </ul>
                    </div>
                    <div class="icon-card">
                        <i class="fas fa-procedures text-blue-500"></i>
                        <h3 class="font-bold text-lg mb-3">Management</h3>
                        <ul class="text-sm space-y-1">
                            <li>• Needle aspiration or I&D</li>
                            <li>• IV antibiotics (ampicillin/sulbactam)</li>
                            <li>• Pain control & rehydration</li>
                            <li>• ENT consultation</li>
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

    <!-- Slide 12: Epiglottitis -->
    <div class="slide" id="slide12">
        <div class="container">
            <div class="header">
                <h1><i class="fas fa-lungs"></i> Epiglottitis</h1>
                <p>Airway Emergency</p>
            </div>
            <div class="content">
                <h2 class="section-title">Rapid Recognition & Management</h2>
                <div class="grid-2">
                    <div class="icon-card">
                        <i class="fas fa-exclamation-circle text-red-500"></i>
                        <h3 class="font-bold text-lg mb-3">Classic Presentation</h3>
                        <ul class="text-sm space-y-1">
                            <li>• Sudden onset sore throat</li>
                            <li>• Muffled "hot potato" voice</li>
                            <li>• Dysphagia & drooling</li>
                            <li>• Tripod position</li>
                        </ul>
                    </div>
                    <div class="icon-card">
                        <i class="fas fa-ambulance text-blue-500"></i>
                        <h3 class="font-bold text-lg mb-3">Emergency Management</h3>
                        <ul class="text-sm space-y-1">
                            <li>• Avoid agitation/examination</li>
                            <li>• Call anesthesia/ENT immediately</li>
                            <li>• Racemic epinephrine if stridor</li>
                            <li>• Intubation preparation</li>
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

    <!-- Slide 13: Antibiotic Stewardship -->
    <div class="slide" id="slide13">
        <div class="container">
            <div class="header">
                <h1><i class="fas fa-shield-alt"></i> Antibiotic Stewardship</h1>
                <p>Appropriate Antibiotic Use</p>
            </div>
            <div class="content">
                <h2 class="section-title">Reducing Antibiotic Resistance</h2>
                <div class="grid-2">
                    <div class="icon-card">
                        <i class="fas fa-times-circle text-red-500"></i>
                        <h3 class="font-bold text-lg mb-3">Avoid Antibiotics For:</h3>
                        <ul class="text-sm space-y-1">
                            <li>• Viral pharyngitis</li>
                            <li>• Recent antibiotic use</li>
                            <li>• Low suspicion of strep</li>
                            <li>• Penicillin allergy (if alternatives exist)</li>
                        </ul>
                    </div>
                    <div class="icon-card">
                        <i class="fas fa-check-circle text-green-500"></i>
                        <h3 class="font-bold text-lg mb-3">Appropriate Antibiotic Use</h3>
                        <ul class="text-sm space-y-1">
                            <li>• Confirmed strep pharyngitis</li>
                            <li>• High-risk patients</li>
                            <li>• Suppurative complications</li>
                            <li>• Complete prescribed course</li>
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

    <!-- Slide 14: Symptomatic Treatment -->
    <div class="slide" id="slide14">
        <div class="container">
            <div class="header">
                <h1><i class="fas fa-pills"></i> Symptomatic Treatment</h1>
                <p>Pain Control & Supportive Care</p>
            </div>
            <div class="content">
                <h2 class="section-title">Evidence-Based Symptom Management</h2>
                <div class="grid-2">
                    <div class="icon-card">
                        <i class="fas fa-thermometer-half text-blue-500"></i>
                        <h3 class="font-bold text-lg mb-3">Pain & Fever Control</h3>
                        <ul class="text-sm space-y-1">
                            <li>• Acetaminophen 500-1000mg q4-6h</li>
                            <li>• Ibuprofen 400-600mg q6-8h</li>
                            <li>• Avoid aspirin in children</li>
                            <li>• Combination therapy if needed</li>
                        </ul>
                    </div>
                    <div class="icon-card">
                        <i class="fas fa-wind text-green-500"></i>
                        <h3 class="font-bold text-lg mb-3">Adjunctive Therapies</h3>
                        <ul class="text-sm space-y-1">
                            <li>• Throat lozenges/sprays</li>
                            <li>• Warm salt water gargles</li>
                            <li>• Adequate hydration</li>
                            <li>• Humidified air</li>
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

    <!-- Slide 15: Special Populations -->
    <div class="slide" id="slide15">
        <div class="container">
            <div class="header">
                <h1><i class="fas fa-users"></i> Special Populations</h1>
                <p>Pediatric & Immunocompromised Patients</p>
            </div>
            <div class="content">
                <h2 class="section-title">Age-Specific Considerations</h2>
                <div class="grid-2">
                    <div class="icon-card">
                        <i class="fas fa-child text-blue-500"></i>
                        <h3 class="font-bold text-lg mb-3">Pediatric Considerations</h3>
                        <ul class="text-sm space-y-1">
                            <li>• Higher bacterial infection rate</li>
                            <li>• Kawasaki disease risk</li>
                            <li>• Viral infections more common</li>
                            <li>• Careful antibiotic stewardship</li>
                        </ul>
                    </div>
                    <div class="icon-card">
                        <i class="fas fa-user-shield text-red-500"></i>
                        <h3 class="font-bold text-lg mb-3">Immunocompromised</h3>
                        <ul class="text-sm space-y-1">
                            <li>• Higher fungal infection risk</li>
                            <li>• Viral reactivation possible</li>
                            <li>• Sepsis risk increased</li>
                            <li>• Lower threshold for admission</li>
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

    <!-- Slide 16: Return Precautions -->
    <div class="slide" id="slide16">
        <div class="container">
            <div class="header">
                <h1><i class="fas fa-calendar-check"></i> Return Precautions</h1>
                <p>When to Return to Care</p>
            </div>
            <div class="content">
                <h2 class="section-title">Warning Signs for Re-evaluation</h2>
                <div class="grid-2">
                    <div class="icon-card">
                        <i class="fas fa-exclamation-triangle text-red-500"></i>
                        <h3 class="font-bold text-lg mb-3">Immediate Return</h3>
                        <ul class="text-sm space-y-1">
                            <li>• Difficulty breathing/swallowing</li>
                            <li>• High fever (>103°F) persists</li>
                            <li>• Severe pain unrelieved by meds</li>
                            <li>• Signs of dehydration</li>
                        </ul>
                    </div>
                    <div class="icon-card">
                        <i class="fas fa-clock text-orange-500"></i>
                        <h3 class="font-bold text-lg mb-3">Return Within 24-48 Hours</h3>
                        <ul class="text-sm space-y-1">
                            <li>• Worsening symptoms</li>
                            <li>• Rash development</li>
                            <li>• Persistent fever</li>
                            <li>• Inadequate pain control</li>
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

    <!-- Slide 17: Case Study 1 -->
    <div class="slide" id="slide17">
        <div class="container">
            <div class="header">
                <h1><i class="fas fa-file-medical"></i> Case Study 1</h1>
                <p>Viral Pharyngitis</p>
            </div>
            <div class="content">
                <h2 class="section-title">Patient Presentation</h2>
                <div class="bg-gray-50 p-4 rounded-lg mb-6">
                    <p class="font-semibold">25-year-old female presents with:</p>
                    <ul class="text-sm space-y-1 mt-2">
                        <li>• 2-day history of sore throat</li>
                        <li>• Rhinorrhea and cough</li>
                        <li>• Low-grade fever (100.2°F)</li>
                        <li>• No tonsillar exudate</li>
                        <li>• Centor score: 1</li>
                    </ul>
                </div>
                <div class="grid-2">
                    <div class="icon-card">
                        <i class="fas fa-check text-green-500"></i>
                        <h3 class="font-bold text-lg mb-3">Correct Management</h3>
                        <ul class="text-sm space-y-1">
                            <li>• Supportive care only</li>
                            <li>• Acetaminophen for pain</li>
                            <li>• Throat lozenges</li>
                            <li>• No antibiotics</li>
                        </ul>
                    </div>
                    <div class="icon-card">
                        <i class="fas fa-times text-red-500"></i>
                        <h3 class="font-bold text-lg mb-3">Avoid This</h3>
                        <ul class="text-sm space-y-1">
                            <li>• Unnecessary antibiotics</li>
                            <li>• Strep testing (low suspicion)</li>
                            <li>• Over-treatment</li>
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

    <!-- Slide 18: Case Study 2 -->
    <div class="slide" id="slide18">
        <div class="container">
            <div class="header">
                <h1><i class="fas fa-file-medical"></i> Case Study 2</h1>
                <p>Streptococcal Pharyngitis</p>
            </div>
            <div class="content">
                <h2 class="section-title">Patient Presentation</h2>
                <div class="bg-gray-50 p-4 rounded-lg mb-6">
                    <p class="font-semibold">15-year-old male presents with:</p>
                    <ul class="text-sm space-y-1 mt-2">
                        <li>• Sudden onset sore throat</li>
                        <li>• Fever 102°F, headache</li>
                        <li>• Tender anterior cervical nodes</li>
                        <li>• Tonsillar exudate present</li>
                        <li>• Centor score: 4</li>
                    </ul>
                </div>
                <div class="grid-2">
                    <div class="icon-card">
                        <i class="fas fa-check text-green-500"></i>
                        <h3 class="font-bold text-lg mb-3">Correct Management</h3>
                        <ul class="text-sm space-y-1">
                            <li>• Rapid strep test positive</li>
                            <li>• Penicillin V prescribed</li>
                            <li>• Fever/pain control</li>
                            <li>• Return precautions given</li>
                        </ul>
                    </div>
                    <div class="icon-card">
                        <i class="fas fa-info-circle text-blue-500"></i>
                        <h3 class="font-bold text-lg mb-3">Key Points</h3>
                        <ul class="text-sm space-y-1">
                            <li>• High Centor score = test</li>
                            <li>• Positive test = antibiotics</li>
                            <li>• Complete 10-day course</li>
                            <li>• Household contacts?</li>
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

    <!-- Slide 19: Case Study 3 -->
    <div class="slide" id="slide19">
        <div class="container">
            <div class="header">
                <h1><i class="fas fa-file-medical"></i> Case Study 3</h1>
                <p>Peritonsillar Abscess</p>
            </div>
            <div class="content">
                <h2 class="section-title">Patient Presentation</h2>
                <div class="bg-red-50 p-4 rounded-lg mb-6 border-l-4 border-red-500">
                    <p class="font-semibold">35-year-old male presents with:</p>
                    <ul class="text-sm space-y-1 mt-2">
                        <li>• Severe unilateral sore throat</li>
                        <li>• Trismus (mouth opening 2cm)</li>
                        <li>• Fever 103°F, toxic appearance</li>
                        <li>• "Hot potato" voice quality</li>
                        <li>• Uvular deviation visible</li>
                    </ul>
                </div>
                <div class="grid-2">
                    <div class="icon-card">
                        <i class="fas fa-ambulance text-red-500"></i>
                        <h3 class="font-bold text-lg mb-3">Emergency Management</h3>
                        <ul class="text-sm space-y-1">
                            <li>• ENT consultation immediately</li>
                            <li>• IV antibiotics started</li>
                            <li>• Needle aspiration performed</li>
                            <li>• Pain control & hydration</li>
                        </ul>
                    </div>
                    <div class="icon-card">
                        <i class="fas fa-hospital text-orange-500"></i>
                        <h3 class="font-bold text-lg mb-3">Disposition</h3>
                        <ul class="text-sm space-y-1">
                            <li>• Admission for IV antibiotics</li>
                            <li>• Pain management</li>
                            <li>• ENT follow-up</li>
                            <li>• Airway monitoring</li>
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

    <!-- Slide 20: Key Takeaways -->
    <div class="slide" id="slide20">
        <div class="container">
            <div class="header">
                <h1><i class="fas fa-lightbulb"></i> Key Takeaways</h1>
                <p>Essential Points for Practice</p>
            </div>
            <div class="content">
                <h2 class="section-title">Clinical Decision-Making</h2>
                <div class="grid-2">
                    <div class="icon-card">
                        <i class="fas fa-brain text-blue-500"></i>
                        <h3 class="font-bold text-lg mb-3">Assessment</h3>
                        <ul class="text-sm space-y-1">
                            <li>• Use Centor criteria for testing</li>
                            <li>• Recognize red flags</li>
                            <li>• Consider age & immune status</li>
                            <li>• Complete physical exam</li>
                        </ul>
                    </div>
                    <div class="icon-card">
                        <i class="fas fa-pills text-green-500"></i>
                        <h3 class="font-bold text-lg mb-3">Treatment</h3>
                        <ul class="text-sm space-y-1">
                            <li>• Antibiotics only for confirmed strep</li>
                            <li>• Supportive care for viral cases</li>
                            <li>• Pain control essential</li>
                            <li>• Return precautions critical</li>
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

    <!-- Slide 21: Summary -->
    <div class="slide" id="slide21">
        <div class="container">
            <div class="header">
                <h1><i class="fas fa-clipboard-check"></i> Course Summary</h1>
                <p>Sore Throat Management in Emergency Medicine</p>
            </div>
            <div class="content">
                <h2 class="section-title">Mastering Sore Throat Evaluation</h2>
                <div class="icon-container">
                    <div class="icon-card">
                        <i class="fas fa-stethoscope text-blue-500"></i>
                        <h3 class="font-bold text-xl mb-2">Assessment Skills</h3>
                        <p>Differential diagnosis, Centor criteria, red flags</p>
                    </div>
                    <div class="icon-card">
                        <i class="fas fa-syringe text-green-500"></i>
                        <h3 class="font-bold text-xl mb-2">Treatment Principles</h3>
                        <p>Antibiotic stewardship, supportive care, complications</p>
                    </div>
                    <div class="icon-card">
                        <i class="fas fa-user-md text-purple-500"></i>
                        <h3 class="font-bold text-xl mb-2">Patient Care</h3>
                        <p>Communication, follow-up, special populations</p>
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

    <!-- Slide 22: MCQ 1 -->
    <div class="slide" id="slide22">
        <div class="container">
            <div class="header">
                <h1><i class="fas fa-question-circle"></i> Quiz Question 1</h1>
                <p>Test Your Knowledge</p>
            </div>
            <div class="content">
                <h2 class="section-title">Which of the following is NOT a Centor criterion for strep testing?</h2>
                <div class="quiz-options">
                    <button class="quiz-option" data-on-click="selectOption(1, 'A', this)">A. Tonsillar exudate</button>
                    <button class="quiz-option" data-on-click="selectOption(1, 'B', this)">B. Tender anterior cervical
                        nodes</button>
                    <button class="quiz-option" data-on-click="selectOption(1, 'C', this)">C. Fever >100.4°F</button>
                    <button class="quiz-option" data-on-click="selectOption(1, 'D', this)">D. Cough present</button>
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

    <!-- Slide 23: MCQ 2 -->
    <div class="slide" id="slide23">
        <div class="container">
            <div class="header">
                <h1><i class="fas fa-question-circle"></i> Quiz Question 2</h1>
                <p>Test Your Knowledge</p>
            </div>
            <div class="content">
                <h2 class="section-title">A 25-year-old presents with sore throat, fever, and cough. Centor score is 1.
                    What is the most appropriate management?</h2>
                <div class="quiz-options">
                    <button class="quiz-option" data-on-click="selectOption(2, 'A', this)">A. Prescribe amoxicillin</button>
                    <button class="quiz-option" data-on-click="selectOption(2, 'B', this)">B. Perform rapid strep
                        test</button>
                    <button class="quiz-option" data-on-click="selectOption(2, 'C', this)">C. Supportive care only</button>
                    <button class="quiz-option" data-on-click="selectOption(2, 'D', this)">D. Admit for observation</button>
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

    <!-- Slide 24: MCQ 3 -->
    <div class="slide" id="slide24">
        <div class="container">
            <div class="header">
                <h1><i class="fas fa-question-circle"></i> Quiz Question 3</h1>
                <p>Test Your Knowledge</p>
            </div>
            <div class="content">
                <h2 class="section-title">Which complication requires immediate airway management?</h2>
                <div class="quiz-options">
                    <button class="quiz-option" data-on-click="selectOption(3, 'A', this)">A. Peritonsillar abscess</button>
                    <button class="quiz-option" data-on-click="selectOption(3, 'B', this)">B. Epiglottitis</button>
                    <button class="quiz-option" data-on-click="selectOption(3, 'C', this)">C. Retropharyngeal abscess</button>
                    <button class="quiz-option" data-on-click="selectOption(3, 'D', this)">D. Acute rheumatic fever</button>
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

    <!-- Slide 25: MCQ 4 -->
    <div class="slide" id="slide25">
        <div class="container">
            <div class="header">
                <h1><i class="fas fa-question-circle"></i> Quiz Question 4</h1>
                <p>Test Your Knowledge</p>
            </div>
            <div class="content">
                <h2 class="section-title">What is the first-line antibiotic treatment for confirmed streptococcal
                    pharyngitis?</h2>
                <div class="quiz-options">
                    <button class="quiz-option" data-on-click="selectOption(4, 'A', this)">A. Azithromycin</button>
                    <button class="quiz-option" data-on-click="selectOption(4, 'B', this)">B. Amoxicillin</button>
                    <button class="quiz-option" data-on-click="selectOption(4, 'C', this)">C. Cephalexin</button>
                    <button class="quiz-option" data-on-click="selectOption(4, 'D', this)">D. Clindamycin</button>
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

    <!-- Slide 26: MCQ 5 -->
    <div class="slide" id="slide26">
        <div class="container">
            <div class="header">
                <h1><i class="fas fa-question-circle"></i> Quiz Question 5</h1>
                <p>Test Your Knowledge</p>
            </div>
            <div class="content">
                <h2 class="section-title">A patient returns 2 days after starting antibiotics for strep throat with
                    worsening symptoms. What is the most likely explanation?</h2>
                <div class="quiz-options">
                    <button class="quiz-option" data-on-click="selectOption(5, 'A', this)">A. Antibiotic resistance</button>
                    <button class="quiz-option" data-on-click="selectOption(5, 'B', this)">B. Viral co-infection</button>
                    <button class="quiz-option" data-on-click="selectOption(5, 'C', this)">C. Peritonsillar abscess</button>
                    <button class="quiz-option" data-on-click="selectOption(5, 'D', this)">D. Non-compliance</button>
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

    <!-- Slide 27: Course Completion -->
    <!-- Slide 27: Completion -->
    <div class="slide" id="slide27">
        <div class="container">
            <div class="header">
                <h1>Course Completed!</h1>
                <p>Sore Throat - References & Final Assessment</p>
            </div>
            <div class="content">
                <h2 class="section-title">Key Guidelines and Studies</h2>
                <div class="grid grid-cols-2 gap-6 mb-8">
                    <div class="bg-blue-50 p-4 rounded-lg">
                        <h4 class="font-bold text-blue-800">Current Guidelines (2026)</h4>
                        <ul class="space-y-1 text-sm">
                            <li>• IDSA Group A Strep Pharyngitis Guidelines</li>
                            <li>• Modified Centor/McIsaac Score for Testing</li>
                            <li>• CDC & ACEP Antibiotic Stewardship Principles</li>
                        </ul>
                    </div>
                    <div class="bg-green-50 p-4 rounded-lg">
                        <h4 class="font-bold text-green-800">Differential Diagnosis</h4>
                        <ul class="space-y-1 text-sm">
                            <li>• Peritonsillar Abscess Recognition</li>
                            <li>• Epiglottitis "Thumb Sign"</li>
                            <li>• Lemierre's Syndrome</li>
                        </ul>
                    </div>
                </div>

                <div class="icon-container mb-8">
                    <div class="icon-card">
                        <i class="fas fa-brain text-purple-500"></i>
                        <h3 class="font-bold text-xl mb-2">Knowledge Acquired</h3>
                        <p>Mastered differential diagnosis and evidence-based treatment</p>
                    </div>
                    <div class="icon-card">
                        <i class="fas fa-user-md text-green-500"></i>
                        <h3 class="font-bold text-xl mb-2">Clinical Skills</h3>
                        <p>Enhanced assessment and management capabilities</p>
                    </div>
                    <div class="icon-card">
                        <i class="fas fa-award text-blue-500"></i>
                        <h3 class="font-bold text-xl mb-2">Professional Development</h3>
                        <p>Contributed to better patient outcomes</p>
                    </div>
                </div>

                <div class="text-center">
                    <div class="bg-green-50 p-8 rounded-lg mb-6">
                        <i class="fas fa-trophy text-6xl text-green-600 mb-4"></i>
                        <h2 class="text-2xl font-bold text-green-800 mb-2">Congratulations!</h2>
                        <p class="text-lg text-green-700">You have successfully completed the Sore Throat course.</p>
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
                                <td style="padding:0.75rem; border-bottom:1px solid #e5e7eb; width:34%;"><strong>Stridor, drooling, or toxic appearance</strong></td>
                                <td style="padding:0.75rem; border-bottom:1px solid #e5e7eb;">Treat as airway emergency and minimize agitation</td>
                            </tr>
                            <tr>
                                <td style="padding:0.75rem; border-bottom:1px solid #e5e7eb; width:34%;"><strong>Peritonsillar or deep neck infection signs</strong></td>
                                <td style="padding:0.75rem; border-bottom:1px solid #e5e7eb;">Arrange imaging or drainage pathway early</td>
                            </tr>
                            <tr>
                                <td style="padding:0.75rem; border-bottom:1px solid #e5e7eb; width:34%;"><strong>Simple pharyngitis without red flags</strong></td>
                                <td style="padding:0.75rem; border-bottom:1px solid #e5e7eb;">Treat symptomatically and avoid unnecessary antibiotics</td>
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
        const totalSlides = 27;

        // Quiz answers for individual MCQ slides
        function selectOption(questionNumber, selectedAnswer, element) {
            // Remove previous selections
            const options = element.parentElement.querySelectorAll('.quiz-option');
            options.forEach(opt => opt.classList.remove('selected', 'correct', 'incorrect'));

            // Mark selected option
            element.classList.add('selected');

            // Define correct answers
            const correctAnswers = {
                1: 'D', // Cough present is NOT a Centor criterion
                2: 'C', // Supportive care only for Centor score 1
                3: 'B', // Epiglottitis requires immediate airway management
                4: 'B', // Amoxicillin is first-line for strep
                5: 'C'  // Peritonsillar abscess is likely complication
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
                    correct: "Cough present is NOT a Centor criterion. The Centor criteria include: tonsillar exudate, tender anterior cervical nodes, fever >100.4°F, and absence of cough.",
                    incorrect: "The Centor criteria do NOT include cough. Cough actually makes strep less likely (lowers suspicion)."
                },
                2: {
                    correct: "With a Centor score of 1, viral pharyngitis is most likely. No testing or antibiotics needed - supportive care only.",
                    incorrect: "A Centor score of 1 suggests viral etiology. Testing and antibiotics are not indicated."
                },
                3: {
                    correct: "Epiglottitis is an airway emergency requiring immediate ENT/anesthesia consultation and potential intubation.",
                    incorrect: "Epiglottitis requires immediate airway management. The other conditions are serious but don't typically require immediate intubation."
                },
                4: {
                    correct: "Amoxicillin or penicillin V are first-line antibiotics for confirmed strep pharyngitis (10-day course).",
                    incorrect: "Penicillin-based antibiotics (amoxicillin/penicillin V) are the first-line treatment for strep pharyngitis."
                },
                5: {
                    correct: "Peritonsillar abscess is a common complication of untreated or partially treated strep pharyngitis, causing worsening unilateral throat pain.",
                    incorrect: "Peritonsillar abscess commonly develops as a complication of strep pharyngitis, especially when antibiotics are started but not completed."
                }
            };
            return feedback[questionNumber][isCorrect ? 'correct' : 'incorrect'];
        }
        let currentQuestion = 0;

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
