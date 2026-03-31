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
$courseTitle = 'Vaginal Bleeding';
$courseSubtitle = 'Assessment & Management in Emergency Medicine';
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
                <p class="text-lg text-gray-600 mb-6">This course covers essential medical knowledge for
                    vaginalbleeding. By the end of this course, you will be able to:</p>
                <div class="icon-container">
                    <div class="icon-card">
                        <i class="fas fa-brain text-blue-500"></i>
                        <h3 class="font-bold text-xl mb-2">Understand Key Concepts</h3>
                        <p>Master the fundamental principles of vaginalbleeding</p>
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
                <h2 class="section-title">Clinical Assessment of Vaginal Bleeding</h2>
                <p class="text-lg text-gray-600 mb-6">Vaginal bleeding is a common emergency department presentation
                    that requires systematic evaluation to identify potentially life-threatening causes.</p>

                <div class="grid-2">
                    <div class="card">
                        <h3 style="font-weight: 700; color: var(--primary-dark); margin-bottom: 1rem;">
                            <i class="fas fa-clock" style="color: var(--primary);"></i> Initial Assessment
                        </h3>
                        <ul class="space-y-3" style="list-style: none; padding: 0;">
                            <li>• <strong>ABCDE approach:</strong> Airway, Breathing, Circulation, Disability, Exposure
                            </li>
                            <li>• <strong>Hemodynamic stability:</strong> Vital signs, orthostatic changes</li>
                            <li>• <strong>Blood loss estimation:</strong> Visible blood, shock signs</li>
                            <li>• <strong>Pain assessment:</strong> Severity and characteristics</li>
                        </ul>
                    </div>
                    <div class="card">
                        <h3 style="font-weight: 700; color: var(--secondary-dark); margin-bottom: 1rem;">
                            <i class="fas fa-search" style="color: var(--secondary);"></i> Physical Examination
                        </h3>
                        <ul class="space-y-3" style="list-style: none; padding: 0;">
                            <li>• <strong>Speculum examination:</strong> Identify bleeding source</li>
                            <li>• <strong>Bimanual exam:</strong> Uterine size, tenderness, adnexal masses</li>
                            <li>• <strong>Rectal exam:</strong> If indicated for complete assessment</li>
                            <li>• <strong>Orthostatic vital signs:</strong> Assess blood loss severity</li>
                        </ul>
                    </div>
                </div>

                <div class="highlight-box">
                    <h4 style="font-weight: 700; margin-bottom: 0.5rem;">
                        <i class="fas fa-star" style="color: var(--warning);"></i> Key Point
                    </h4>
                    <p style="margin: 0;">Always consider ectopic pregnancy in women of childbearing age with vaginal
                        bleeding, even if pregnancy is not suspected. This is a true medical emergency.</p>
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
         SLIDE 3: DIFFERENTIAL DIAGNOSIS
         ===================================================== -->
    <div class="slide" id="slide3">
        <div class="container">
            <div class="header">
                <h1><i class="fas fa-search"></i> Differential Diagnosis</h1>
                <p>Identifying the Cause of Vaginal Bleeding</p>
            </div>
            <div class="content">
                <h2 class="section-title">Causes by Age Group</h2>

                <div class="grid-3">
                    <div class="card">
                        <h3 style="font-weight: 700; color: var(--primary-dark); margin-bottom: 1rem;">
                            <i class="fas fa-baby" style="color: var(--primary);"></i> Reproductive Age
                        </h3>
                        <ul class="space-y-2" style="list-style: none; padding: 0;">
                            <li>• <strong>Ectopic pregnancy</strong></li>
                            <li>• <strong>Miscarriage/Incomplete abortion</strong></li>
                            <li>• <strong>Placental issues</strong></li>
                            <li>• <strong>Ovarian cyst rupture</strong></li>
                            <li>• <strong>Dysfunctional uterine bleeding</strong></li>
                        </ul>
                    </div>
                    <div class="card">
                        <h3 style="font-weight: 700; color: var(--secondary-dark); margin-bottom: 1rem;">
                            <i class="fas fa-user" style="color: var(--secondary);"></i> Perimenopausal
                        </h3>
                        <ul class="space-y-2" style="list-style: none; padding: 0;">
                            <li>• <strong>Hormonal imbalance</strong></li>
                            <li>• <strong>Endometrial hyperplasia</strong></li>
                            <li>• <strong>Polyps/Fibroids</strong></li>
                            <li>• <strong>Infection</strong></li>
                            <li>• <strong>Iatrogenic (medications)</strong></li>
                        </ul>
                    </div>
                    <div class="card">
                        <h3 style="font-weight: 700; color: var(--accent); margin-bottom: 1rem;">
                            <i class="fas fa-user-plus" style="color: var(--accent);"></i> Postmenopausal
                        </h3>
                        <ul class="space-y-2" style="list-style: none; padding: 0;">
                            <li>• <strong>Atrophic vaginitis</strong></li>
                            <li>• <strong>Endometrial cancer</strong></li>
                            <li>• <strong>Cervical cancer</strong></li>
                            <li>• <strong>Polyps</strong></li>
                            <li>• <strong>Trauma/Infection</strong></li>
                        </ul>
                    </div>
                </div>

                <div class="highlight-box">
                    <h4 style="font-weight: 700; margin-bottom: 0.5rem;">
                        <i class="fas fa-star" style="color: var(--warning);"></i> Red Flags
                    </h4>
                    <p style="margin: 0;">Heavy bleeding, hemodynamic instability, pregnancy-related bleeding,
                        postmenopausal bleeding, and bleeding with pelvic pain require urgent evaluation and possible
                        admission.</p>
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
         SLIDE 4: EMERGENCY MANAGEMENT
         ===================================================== -->
    <div class="slide" id="slide4">
        <div class="container">
            <div class="header">
                <h1><i class="fas fa-ambulance"></i> Emergency Management</h1>
                <p>Stabilization & Initial Treatment</p>
            </div>
            <div class="content">
                <h2 class="section-title">Acute Stabilization</h2>

                <div class="grid-2">
                    <div class="card">
                        <h3 style="font-weight: 700; color: var(--primary-dark); margin-bottom: 1rem;">
                            <i class="fas fa-heartbeat" style="color: var(--primary);"></i> Hemodynamic Support
                        </h3>
                        <ul class="space-y-3" style="list-style: none; padding: 0;">
                            <li>• <strong>ABCDE assessment</strong></li>
                            <li>• <strong>IV access (large bore)</strong></li>
                            <li>• <strong>Fluid resuscitation</strong> (crystalloids)</li>
                            <li>• <strong>Blood products if indicated</strong></li>
                            <li>• <strong>Monitor urine output</strong></li>
                        </ul>
                    </div>
                    <div class="card">
                        <h3 style="font-weight: 700; color: var(--secondary-dark); margin-bottom: 1rem;">
                            <i class="fas fa-pills" style="color: var(--secondary);"></i> Pharmacologic Management
                        </h3>
                        <ul class="space-y-3" style="list-style: none; padding: 0;">
                            <li>• <strong>Tranexamic acid</strong> (anti-fibrinolytic)</li>
                            <li>• <strong>Rh immune globulin</strong> (Rh-negative patients)</li>
                            <li>• <strong>Pain management</strong> (opioids if needed)</li>
                            <li>• <strong>Anti-emetics</strong> (for nausea)</li>
                            <li>• <strong>Tetanus prophylaxis</strong> (if trauma suspected)</li>
                        </ul>
                    </div>
                </div>

                <div class="highlight-box">
                    <h4 style="font-weight: 700; margin-bottom: 0.5rem;">
                        <i class="fas fa-star" style="color: var(--warning);"></i> Critical Actions
                    </h4>
                    <p style="margin: 0;">For unstable patients: Establish IV access, begin fluid resuscitation, and
                        prepare for possible surgical intervention. Consider massive transfusion protocol if signs of
                        shock are present.</p>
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
         SLIDE 5: DIAGNOSTIC WORKUP
         ===================================================== -->
    <div class="slide" id="slide5">
        <div class="container">
            <div class="header">
                <h1><i class="fas fa-microscope"></i> Diagnostic Workup</h1>
                <p>Laboratory & Imaging Studies</p>
            </div>
            <div class="content">
                <h2 class="section-title">Essential Investigations</h2>

                <div class="grid-2">
                    <div class="card">
                        <h3 style="font-weight: 700; color: var(--primary-dark); margin-bottom: 1rem;">
                            <i class="fas fa-vial" style="color: var(--primary);"></i> Laboratory Tests
                        </h3>
                        <ul class="space-y-3" style="list-style: none; padding: 0;">
                            <li>• <strong>CBC with differential</strong></li>
                            <li>• <strong>Coagulation studies</strong> (PT/INR, PTT)</li>
                            <li>• <strong>Blood type & screen</strong></li>
                            <li>• <strong>β-hCG</strong> (pregnancy test)</li>
                            <li>• <strong>Rh typing</strong> (if Rh-negative)</li>
                        </ul>
                    </div>
                    <div class="card">
                        <h3 style="font-weight: 700; color: var(--secondary-dark); margin-bottom: 1rem;">
                            <i class="fas fa-ultrasound" style="color: var(--secondary);"></i> Imaging Studies
                        </h3>
                        <ul class="space-y-3" style="list-style: none; padding: 0;">
                            <li>• <strong>Pelvic ultrasound</strong> (transabdominal/TV)</li>
                            <li>• <strong>Endometrial biopsy</strong> (postmenopausal)</li>
                            <li>• <strong>Hysteroscopy</strong> (if indicated)</li>
                            <li>• <strong>CT/MRI</strong> (complex cases)</li>
                            <li>• <strong>Doppler studies</strong> (vascular issues)</li>
                        </ul>
                    </div>
                </div>

                <div class="highlight-box">
                    <h4 style="font-weight: 700; margin-bottom: 0.5rem;">
                        <i class="fas fa-star" style="color: var(--warning);"></i> Key Diagnostic Points
                    </h4>
                    <p style="margin: 0;">Quantitative β-hCG is essential in women of childbearing age. Serial
                        measurements may be needed. Ultrasound is the imaging modality of choice for initial pelvic
                        evaluation.</p>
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
         SLIDE 6: SPECIFIC CONDITIONS - PREGNANCY
         ===================================================== -->
    <div class="slide" id="slide6">
        <div class="container">
            <div class="header">
                <h1><i class="fas fa-baby-carriage"></i> Pregnancy-Related Bleeding</h1>
                <p>First Trimester Emergencies</p>
            </div>
            <div class="content">
                <h2 class="section-title">Common Pregnancy Complications</h2>

                <div class="grid-2">
                    <div class="card">
                        <h3 style="font-weight: 700; color: var(--primary-dark); margin-bottom: 1rem;">
                            <i class="fas fa-exclamation-triangle" style="color: var(--danger);"></i> Ectopic Pregnancy
                        </h3>
                        <ul class="space-y-3" style="list-style: none; padding: 0;">
                            <li>• <strong>Risk factors:</strong> Previous ectopic, PID, smoking</li>
                            <li>• <strong>Symptoms:</strong> Unilateral pain, vaginal bleeding</li>
                            <li>• <strong>β-hCG discriminatory zone:</strong> 1500-2000 mIU/mL</li>
                            <li>• <strong>Management:</strong> Methotrexate vs surgery</li>
                        </ul>
                    </div>
                    <div class="card">
                        <h3 style="font-weight: 700; color: var(--secondary-dark); margin-bottom: 1rem;">
                            <i class="fas fa-heart" style="color: var(--secondary);"></i> Miscarriage
                        </h3>
                        <ul class="space-y-3" style="list-style: none; padding: 0;">
                            <li>• <strong>Threatened:</strong> Bleeding, closed cervix</li>
                            <li>• <strong>Inevitable:</strong> Bleeding, open cervix</li>
                            <li>• <strong>Incomplete:</strong> Retained products</li>
                            <li>• <strong>Complete:</strong> All products expelled</li>
                        </ul>
                    </div>
                </div>

                <div class="highlight-box">
                    <h4 style="font-weight: 700; margin-bottom: 0.5rem;">
                        <i class="fas fa-star" style="color: var(--warning);"></i> Emergency Recognition
                    </h4>
                    <p style="margin: 0;">Any pregnant patient with vaginal bleeding and pelvic pain should be evaluated
                        for ectopic pregnancy until proven otherwise. This is a true surgical emergency.</p>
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
         SLIDE 7: ECTOPIC PREGNANCY
         ===================================================== -->
    <div class="slide" id="slide7">
        <div class="container">
            <div class="header">
                <h1><i class="fas fa-exclamation-triangle"></i> Ectopic Pregnancy</h1>
                <p>Medical Emergency in Early Pregnancy</p>
            </div>
            <div class="content">
                <h2 class="section-title">Recognition & Management</h2>

                <div class="grid-2">
                    <div class="card">
                        <h3 style="font-weight: 700; color: var(--danger); margin-bottom: 1rem;">
                            <i class="fas fa-ambulance" style="color: var(--danger);"></i> Clinical Presentation
                        </h3>
                        <ul class="space-y-3" style="list-style: none; padding: 0;">
                            <li>• <strong>Abdominal pain:</strong> Unilateral, severe</li>
                            <li>• <strong>Vaginal bleeding:</strong> Often light</li>
                            <li>• <strong>Shoulder pain:</strong> Diaphragmatic irritation</li>
                            <li>• <strong>Hemodynamic instability:</strong> Ruptured ectopic</li>
                            <li>• <strong>Adnexal tenderness:</strong> Physical exam finding</li>
                        </ul>
                    </div>
                    <div class="card">
                        <h3 style="font-weight: 700; color: var(--primary-dark); margin-bottom: 1rem;">
                            <i class="fas fa-syringe" style="color: var(--primary);"></i> Treatment Options
                        </h3>
                        <ul class="space-y-3" style="list-style: none; padding: 0;">
                            <li>• <strong>Methotrexate:</strong> Stable, unruptured cases</li>
                            <li>• <strong>Surgical intervention:</strong> Laparoscopy/laparotomy</li>
                            <li>• <strong>Salpingectomy:</strong> For ruptured cases</li>
                            <li>• <strong>Salpingostomy:</strong> Fertility preservation</li>
                            <li>• <strong>Rh immune globulin:</strong> Rh-negative patients</li>
                        </ul>
                    </div>
                </div>

                <div class="highlight-box">
                    <h4 style="font-weight: 700; margin-bottom: 0.5rem;">
                        <i class="fas fa-star" style="color: var(--warning);"></i> Critical Diagnosis
                    </h4>
                    <p style="margin: 0;">Ectopic pregnancy should be suspected in any pregnant patient with pain or
                        bleeding. Absence of an intrauterine pregnancy above the discriminatory zone is concerning but
                        not diagnostic by itself; combine the ultrasound, serial β-hCG, symptoms, and stability. Rupture
                        is a true surgical emergency.</p>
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
         SLIDE 8: SPONTANEOUS ABORTION
         ===================================================== -->
    <div class="slide" id="slide8">
        <div class="container">
            <div class="header">
                <h1><i class="fas fa-heart-broken"></i> Spontaneous Abortion</h1>
                <p>Miscarriage: Types & Management</p>
            </div>
            <div class="content">
                <h2 class="section-title">Classification & Clinical Features</h2>

                <div class="grid-3">
                    <div class="card">
                        <h3 style="font-weight: 700; color: var(--primary-dark); margin-bottom: 1rem;">
                            <i class="fas fa-clock" style="color: var(--primary);"></i> Threatened
                        </h3>
                        <ul class="space-y-2" style="list-style: none; padding: 0;">
                            <li>• <strong>Bleeding</strong></li>
                            <li>• <strong>Closed cervix</strong></li>
                            <li>• <strong>Pregnancy continues</strong></li>
                            <li>• <strong>Bed rest advised</strong></li>
                        </ul>
                    </div>
                    <div class="card">
                        <h3 style="font-weight: 700; color: var(--secondary-dark); margin-bottom: 1rem;">
                            <i class="fas fa-exclamation-circle" style="color: var(--secondary);"></i> Inevitable
                        </h3>
                        <ul class="space-y-2" style="list-style: none; padding: 0;">
                            <li>• <strong>Bleeding</strong></li>
                            <li>• <strong>Open cervix</strong></li>
                            <li>• <strong>Cannot be stopped</strong></li>
                            <li>• <strong>Dilatation & curettage</strong></li>
                        </ul>
                    </div>
                    <div class="card">
                        <h3 style="font-weight: 700; color: var(--accent); margin-bottom: 1rem;">
                            <i class="fas fa-check-circle" style="color: var(--accent);"></i> Incomplete
                        </h3>
                        <ul class="space-y-2" style="list-style: none; padding: 0;">
                            <li>• <strong>Retained products</strong></li>
                            <li>• <strong>Ongoing bleeding</strong></li>
                            <li>• <strong>Uterine evacuation</strong></li>
                            <li>• <strong>Antibiotics if infected</strong></li>
                        </ul>
                    </div>
                </div>

                <div class="highlight-box">
                    <h4 style="font-weight: 700; margin-bottom: 0.5rem;">
                        <i class="fas fa-star" style="color: var(--warning);"></i> Management Principles
                    </h4>
                    <p style="margin: 0;">Expectant management is appropriate for threatened abortion. Surgical
                        intervention (D&E) is needed for inevitable or incomplete abortion. RhoGAM for Rh-negative
                        patients. Psychological support is crucial.</p>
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
         SLIDE 9: GESTATIONAL TROPHOBLASTIC DISEASE
         ===================================================== -->
    <div class="slide" id="slide9">
        <div class="container">
            <div class="header">
                <h1><i class="fas fa-disease"></i> Gestational Trophoblastic Disease</h1>
                <p>Molar Pregnancy & Malignancies</p>
            </div>
            <div class="content">
                <h2 class="section-title">Hydatidiform Mole & Choriocarcinoma</h2>

                <div class="grid-2">
                    <div class="card">
                        <h3 style="font-weight: 700; color: var(--primary-dark); margin-bottom: 1rem;">
                            <i class="fas fa-circle" style="color: var(--primary);"></i> Complete Hydatidiform Mole
                        </h3>
                        <ul class="space-y-3" style="list-style: none; padding: 0;">
                            <li>• <strong>46XX (all paternal)</strong></li>
                            <li>• <strong>Grape-like vesicles</strong></li>
                            <li>• <strong>Excessive bleeding</strong></li>
                            <li>• <strong>β-hCG very elevated</strong></li>
                            <li>• <strong>Risk of choriocarcinoma</strong></li>
                        </ul>
                    </div>
                    <div class="card">
                        <h3 style="font-weight: 700; color: var(--secondary-dark); margin-bottom: 1rem;">
                            <i class="fas fa-exclamation-triangle" style="color: var(--danger);"></i> Management
                        </h3>
                        <ul class="space-y-3" style="list-style: none; padding: 0;">
                            <li>• <strong>Suction curettage</strong></li>
                            <li>• <strong>Rh immune globulin</strong></li>
                            <li>• <strong>β-hCG monitoring</strong></li>
                            <li>• <strong>Contraception for 1 year</strong></li>
                            <li>• <strong>Chemotherapy if malignant</strong></li>
                        </ul>
                    </div>
                </div>

                <div class="highlight-box">
                    <h4 style="font-weight: 700; margin-bottom: 0.5rem;">
                        <i class="fas fa-star" style="color: var(--warning);"></i> Key Features
                    </h4>
                    <p style="margin: 0;">GTD presents with vaginal bleeding, enlarged uterus, and extremely elevated
                        β-hCG. Theca-lutein cysts may be seen on ultrasound. Complete moles have no fetal tissue, while
                        partial moles have fetal parts.</p>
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
         SLIDE 10: CERVICAL PATHOLOGY
         ===================================================== -->
    <div class="slide" id="slide10">
        <div class="container">
            <div class="header">
                <h1><i class="fas fa-female"></i> Cervical Pathology</h1>
                <p>Cervical Causes of Vaginal Bleeding</p>
            </div>
            <div class="content">
                <h2 class="section-title">Common Cervical Conditions</h2>

                <div class="grid-3">
                    <div class="card">
                        <h3 style="font-weight: 700; color: var(--primary-dark); margin-bottom: 1rem;">
                            <i class="fas fa-search" style="color: var(--primary);"></i> Cervical Ectropion
                        </h3>
                        <ul class="space-y-2" style="list-style: none; padding: 0;">
                            <li>• <strong>Contact bleeding</strong></li>
                            <li>• <strong>Post-coital bleeding</strong></li>
                            <li>• <strong>Young women</strong></li>
                            <li>• <strong>Benign condition</strong></li>
                        </ul>
                    </div>
                    <div class="card">
                        <h3 style="font-weight: 700; color: var(--secondary-dark); margin-bottom: 1rem;">
                            <i class="fas fa-microscope" style="color: var(--secondary);"></i> Cervical Polyps
                        </h3>
                        <ul class="space-y-2" style="list-style: none; padding: 0;">
                            <li>• <strong>Pedunculated lesions</strong></li>
                            <li>• <strong>Asymptomatic usually</strong></li>
                            <li>• <strong>Intermittent bleeding</strong></li>
                            <li>• <strong>Simple excision</strong></li>
                        </ul>
                    </div>
                    <div class="card">
                        <h3 style="font-weight: 700; color: var(--danger); margin-bottom: 1rem;">
                            <i class="fas fa-exclamation-triangle" style="color: var(--danger);"></i> Cervical Cancer
                        </h3>
                        <ul class="space-y-2" style="list-style: none; padding: 0;">
                            <li>• <strong>Postmenopausal bleeding</strong></li>
                            <li>• <strong>Irregular bleeding</strong></li>
                            <li>• <strong>Contact bleeding</strong></li>
                            <li>• <strong>Requires biopsy</strong></li>
                        </ul>
                    </div>
                </div>

                <div class="highlight-box">
                    <h4 style="font-weight: 700; margin-bottom: 0.5rem;">
                        <i class="fas fa-star" style="color: var(--warning);"></i> Diagnostic Approach
                    </h4>
                    <p style="margin: 0;">Speculum examination is essential for visualizing the cervix. Any abnormal
                        lesions require biopsy. Cervical cancer screening should be up-to-date in women with abnormal
                        bleeding.</p>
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
         SLIDE 11: ENDOMETRIAL PATHOLOGY
         ===================================================== -->
    <div class="slide" id="slide11">
        <div class="container">
            <div class="header">
                <h1><i class="fas fa-womb"></i> Endometrial Pathology</h1>
                <p>Abnormal Uterine Bleeding</p>
            </div>
            <div class="content">
                <h2 class="section-title">Endometrial Disorders</h2>

                <div class="grid-2">
                    <div class="card">
                        <h3 style="font-weight: 700; color: var(--primary-dark); margin-bottom: 1rem;">
                            <i class="fas fa-balance-scale" style="color: var(--primary);"></i> Dysfunctional Uterine
                            Bleeding
                        </h3>
                        <ul class="space-y-3" style="list-style: none; padding: 0;">
                            <li>• <strong>Anovulatory cycles</strong></li>
                            <li>• <strong>Irregular shedding</strong></li>
                            <li>• <strong>Heavy/prolonged bleeding</strong></li>
                            <li>• <strong>Hormonal imbalance</strong></li>
                            <li>• <strong>Ovarian dysfunction</strong></li>
                        </ul>
                    </div>
                    <div class="card">
                        <h3 style="font-weight: 700; color: var(--secondary-dark); margin-bottom: 1rem;">
                            <i class="fas fa-microscope" style="color: var(--secondary);"></i> Endometrial Hyperplasia
                        </h3>
                        <ul class="space-y-3" style="list-style: none; padding: 0;">
                            <li>• <strong>Unopposed estrogen</strong></li>
                            <li>• <strong>Irregular bleeding</strong></li>
                            <li>• <strong>Endometrial biopsy</strong></li>
                            <li>• <strong>Progesterone therapy</strong></li>
                            <li>• <strong>Risk of malignancy</strong></li>
                        </ul>
                    </div>
                </div>

                <div class="highlight-box">
                    <h4 style="font-weight: 700; margin-bottom: 0.5rem;">
                        <i class="fas fa-star" style="color: var(--warning);"></i> Postmenopausal Bleeding
                    </h4>
                    <p style="margin: 0;">Any vaginal bleeding after menopause requires investigation. Endometrial
                        cancer is the most common gynecologic malignancy and often presents with bleeding.</p>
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
         SLIDE 12: OVARIAN PATHOLOGY
         ===================================================== -->
    <div class="slide" id="slide12">
        <div class="container">
            <div class="header">
                <h1><i class="fas fa-egg"></i> Ovarian Pathology</h1>
                <p>Ovarian Causes of Vaginal Bleeding</p>
            </div>
            <div class="content">
                <h2 class="section-title">Ovarian Disorders & Bleeding</h2>

                <div class="grid-2">
                    <div class="card">
                        <h3 style="font-weight: 700; color: var(--primary-dark); margin-bottom: 1rem;">
                            <i class="fas fa-circle" style="color: var(--primary);"></i> Ovarian Cysts
                        </h3>
                        <ul class="space-y-3" style="list-style: none; padding: 0;">
                            <li>• <strong>Functional cysts</strong></li>
                            <li>• <strong>Hemorrhagic cysts</strong></li>
                            <li>• <strong>Mid-cycle bleeding</strong></li>
                            <li>• <strong>Rupture risk</strong></li>
                            <li>• <strong>Usually benign</strong></li>
                        </ul>
                    </div>
                    <div class="card">
                        <h3 style="font-weight: 700; color: var(--secondary-dark); margin-bottom: 1rem;">
                            <i class="fas fa-exclamation-triangle" style="color: var(--danger);"></i> Ovarian Torsion
                        </h3>
                        <ul class="space-y-3" style="list-style: none; padding: 0;">
                            <li>• <strong>Sudden severe pain</strong></li>
                            <li>• <strong>Nausea/vomiting</strong></li>
                            <li>• <strong>Adnexal tenderness</strong></li>
                            <li>• <strong>Doppler flow absent</strong></li>
                            <li>• <strong>Surgical emergency</strong></li>
                        </ul>
                    </div>
                </div>

                <div class="highlight-box">
                    <h4 style="font-weight: 700; margin-bottom: 0.5rem;">
                        <i class="fas fa-star" style="color: var(--warning);"></i> Polycystic Ovary Syndrome
                    </h4>
                    <p style="margin: 0;">PCOS can cause irregular bleeding due to anovulatory cycles. Diagnosis
                        requires Rotterdam criteria: oligo/anovulation, hyperandrogenism, and polycystic ovaries on
                        ultrasound.</p>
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
         SLIDE 13: COAGULATION DISORDERS
         ===================================================== -->
    <div class="slide" id="slide13">
        <div class="container">
            <div class="header">
                <h1><i class="fas fa-tint"></i> Coagulation Disorders</h1>
                <p>Bleeding Diatheses & Vaginal Bleeding</p>
            </div>
            <div class="content">
                <h2 class="section-title">Hematologic Causes of Bleeding</h2>

                <div class="grid-3">
                    <div class="card">
                        <h3 style="font-weight: 700; color: var(--primary-dark); margin-bottom: 1rem;">
                            <i class="fas fa-pills" style="color: var(--primary);"></i> Thrombocytopenia
                        </h3>
                        <ul class="space-y-2" style="list-style: none; padding: 0;">
                            <li>• <strong>Platelets &lt;100K</strong>
                            </li>
                            <li>• <strong>Mucosal bleeding</strong></li>
                            <li>• <strong>Easy bruising</strong></li>
                            <li>• <strong>Blood dyscrasias</strong></li>
                        </ul>
                    </div>
                    <div class="card">
                        <h3 style="font-weight: 700; color: var(--secondary-dark); margin-bottom: 1rem;">
                            <i class="fas fa-dna" style="color: var(--secondary);"></i> Von Willebrand Disease
                        </h3>
                        <ul class="space-y-2" style="list-style: none; padding: 0;">
                            <li>• <strong>Most common bleeding disorder</strong></li>
                            <li>• <strong>Menorrhagia common</strong></li>
                            <li>• <strong>Mild mucocutaneous bleeding</strong></li>
                            <li>• <strong>DDAVP therapy</strong></li>
                        </ul>
                    </div>
                    <div class="card">
                        <h3 style="font-weight: 700; color: var(--accent); margin-bottom: 1rem;">
                            <i class="fas fa-syringe" style="color: var(--accent);"></i> Anticoagulant Therapy
                        </h3>
                        <ul class="space-y-2" style="list-style: none; padding: 0;">
                            <li>• <strong>Warfarin overdose</strong></li>
                            <li>• <strong>INR > therapeutic range</strong></li>
                            <li>• <strong>Recent initiation</strong></li>
                            <li>• <strong>Drug interactions</strong></li>
                        </ul>
                    </div>
                </div>

                <div class="highlight-box">
                    <h4 style="font-weight: 700; margin-bottom: 0.5rem;">
                        <i class="fas fa-star" style="color: var(--warning);"></i> Acquired Coagulopathy
                    </h4>
                    <p style="margin: 0;">Liver disease, DIC, and vitamin K deficiency can cause abnormal vaginal
                        bleeding. Always consider underlying systemic disorders in patients with unexplained bleeding.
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
         SLIDE 14: IATROGENIC CAUSES
         ===================================================== -->
    <div class="slide" id="slide14">
        <div class="container">
            <div class="header">
                <h1><i class="fas fa-user-md"></i> Iatrogenic Causes</h1>
                <p>Medical Interventions & Vaginal Bleeding</p>
            </div>
            <div class="content">
                <h2 class="section-title">Medication & Procedure-Related Bleeding</h2>

                <div class="grid-2">
                    <div class="card">
                        <h3 style="font-weight: 700; color: var(--primary-dark); margin-bottom: 1rem;">
                            <i class="fas fa-pills" style="color: var(--primary);"></i> Hormonal Medications
                        </h3>
                        <ul class="space-y-3" style="list-style: none; padding: 0;">
                            <li>• <strong>OCP breakthrough bleeding</strong></li>
                            <li>• <strong>IUD insertion/removal</strong></li>
                            <li>• <strong>Hormone replacement therapy</strong></li>
                            <li>• <strong>Emergency contraception</strong></li>
                            <li>• <strong>Tamoxifen therapy</strong></li>
                        </ul>
                    </div>
                    <div class="card">
                        <h3 style="font-weight: 700; color: var(--secondary-dark); margin-bottom: 1rem;">
                            <i class="fas fa-procedures" style="color: var(--secondary);"></i> Procedural Complications
                        </h3>
                        <ul class="space-y-3" style="list-style: none; padding: 0;">
                            <li>• <strong>Post-biopsy bleeding</strong></li>
                            <li>• <strong>D&C complications</strong></li>
                            <li>• <strong>IUD perforation</strong></li>
                            <li>• <strong>Cervical procedures</strong></li>
                            <li>• <strong>Postpartum bleeding</strong></li>
                        </ul>
                    </div>
                </div>

                <div class="highlight-box">
                    <h4 style="font-weight: 700; margin-bottom: 0.5rem;">
                        <i class="fas fa-star" style="color: var(--warning);"></i> Emergency Contraception
                    </h4>
                    <p style="margin: 0;">Emergency contraception can cause irregular bleeding patterns. Patients should
                        be counseled about expected bleeding and when to seek medical attention for concerning symptoms.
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
         SLIDE 15: TRAUMATIC CAUSES
         ===================================================== -->
    <div class="slide" id="slide15">
        <div class="container">
            <div class="header">
                <h1><i class="fas fa-user-injured"></i> Traumatic Causes</h1>
                <p>Physical Trauma & Vaginal Bleeding</p>
            </div>
            <div class="content">
                <h2 class="section-title">Injury-Related Bleeding</h2>

                <div class="grid-2">
                    <div class="card">
                        <h3 style="font-weight: 700; color: var(--primary-dark); margin-bottom: 1rem;">
                            <i class="fas fa-fist-raised" style="color: var(--primary);"></i> Sexual Assault
                        </h3>
                        <ul class="space-y-3" style="list-style: none; padding: 0;">
                            <li>• <strong>Lacerations & tears</strong></li>
                            <li>• <strong>Forensic examination</strong></li>
                            <li>• <strong>STI prophylaxis</strong></li>
                            <li>• <strong>Pregnancy prevention</strong></li>
                            <li>• <strong>Psychological support</strong></li>
                        </ul>
                    </div>
                    <div class="card">
                        <h3 style="font-weight: 700; color: var(--secondary-dark); margin-bottom: 1rem;">
                            <i class="fas fa-car-crash" style="color: var(--secondary);"></i> Accidental Trauma
                        </h3>
                        <ul class="space-y-3" style="list-style: none; padding: 0;">
                            <li>• <strong>Straddle injuries</strong></li>
                            <li>• <strong>Foreign body insertion</strong></li>
                            <li>• <strong>Chemical burns</strong></li>
                            <li>• <strong>Coital injuries</strong></li>
                            <li>• <strong>Inspection & repair</strong></li>
                        </ul>
                    </div>
                </div>

                <div class="highlight-box">
                    <h4 style="font-weight: 700; margin-bottom: 0.5rem;">
                        <i class="fas fa-star" style="color: var(--warning);"></i> Sexual Assault Evaluation
                    </h4>
                    <p style="margin: 0;">Victims of sexual assault require sensitive, non-judgmental care. Forensic
                        evidence collection, STI testing, and emergency contraception should be offered. Bleeding may
                        indicate significant trauma requiring surgical repair.</p>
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
         SLIDE 16: SYSTEMIC DISEASES
         ===================================================== -->
    <div class="slide" id="slide16">
        <div class="container">
            <div class="header">
                <h1><i class="fas fa-heartbeat"></i> Systemic Diseases</h1>
                <p>Medical Conditions Causing Vaginal Bleeding</p>
            </div>
            <div class="content">
                <h2 class="section-title">Systemic Disorders with Bleeding</h2>

                <div class="grid-3">
                    <div class="card">
                        <h3 style="font-weight: 700; color: var(--primary-dark); margin-bottom: 1rem;">
                            <i class="fas fa-shield-virus" style="color: var(--primary);"></i> Endocrine Disorders
                        </h3>
                        <ul class="space-y-2" style="list-style: none; padding: 0;">
                            <li>• <strong>Thyroid dysfunction</strong></li>
                            <li>• <strong>Diabetes mellitus</strong></li>
                            <li>• <strong>Adrenal insufficiency</strong></li>
                            <li>• <strong>Hypothalamic amenorrhea</strong></li>
                        </ul>
                    </div>
                    <div class="card">
                        <h3 style="font-weight: 700; color: var(--secondary-dark); margin-bottom: 1rem;">
                            <i class="fas fa-lungs" style="color: var(--secondary);"></i> Cardiopulmonary
                        </h3>
                        <ul class="space-y-2" style="list-style: none; padding: 0;">
                            <li>• <strong>Congestive heart failure</strong></li>
                            <li>• <strong>Liver cirrhosis</strong></li>
                            <li>• <strong>Chronic kidney disease</strong></li>
                            <li>• <strong>Coagulopathies</strong></li>
                        </ul>
                    </div>
                    <div class="card">
                        <h3 style="font-weight: 700; color: var(--accent); margin-bottom: 1rem;">
                            <i class="fas fa-brain" style="color: var(--accent);"></i> Neurological
                        </h3>
                        <ul class="space-y-2" style="list-style: none; padding: 0;">
                            <li>• <strong>Pituitary tumors</strong></li>
                            <li>• <strong>Anorexia nervosa</strong></li>
                            <li>• <strong>Stress-related amenorrhea</strong></li>
                            <li>• <strong>Central nervous system lesions</strong></li>
                        </ul>
                    </div>
                </div>

                <div class="highlight-box">
                    <h4 style="font-weight: 700; margin-bottom: 0.5rem;">
                        <i class="fas fa-star" style="color: var(--warning);"></i> Diagnostic Considerations
                    </h4>
                    <p style="margin: 0;">Vaginal bleeding can be the first manifestation of systemic disease. Consider
                        endocrine disorders, liver disease, and coagulation abnormalities in patients with unexplained
                        bleeding patterns.</p>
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
         SLIDE 17: ADOLESCENT CONSIDERATIONS
         ===================================================== -->
    <div class="slide" id="slide17">
        <div class="container">
            <div class="header">
                <h1><i class="fas fa-child"></i> Adolescent Considerations</h1>
                <p>Special Issues in Young Patients</p>
            </div>
            <div class="content">
                <h2 class="section-title">Teenage Vaginal Bleeding</h2>

                <div class="grid-2">
                    <div class="card">
                        <h3 style="font-weight: 700; color: var(--primary-dark); margin-bottom: 1rem;">
                            <i class="fas fa-calendar-alt" style="color: var(--primary);"></i> Normal Variants
                        </h3>
                        <ul class="space-y-3" style="list-style: none; padding: 0;">
                            <li>• <strong>Anovulatory cycles</strong></li>
                            <li>• <strong>Irregular menses</strong></li>
                            <li>• <strong>Heavy first periods</strong></li>
                            <li>• <strong>2-5 years post-menarche</strong></li>
                            <li>• <strong>Usually benign</strong></li>
                        </ul>
                    </div>
                    <div class="card">
                        <h3 style="font-weight: 700; color: var(--secondary-dark); margin-bottom: 1rem;">
                            <i class="fas fa-exclamation-triangle" style="color: var(--danger);"></i> Concerning Causes
                        </h3>
                        <ul class="space-y-3" style="list-style: none; padding: 0;">
                            <li>• <strong>Pregnancy complications</strong></li>
                            <li>• <strong>Sexual assault</strong></li>
                            <li>• <strong>Blood dyscrasias</strong></li>
                            <li>• <strong>Malignancies</strong></li>
                            <li>• <strong>Endocrine disorders</strong></li>
                        </ul>
                    </div>
                </div>

                <div class="highlight-box">
                    <h4 style="font-weight: 700; margin-bottom: 0.5rem;">
                        <i class="fas fa-star" style="color: var(--warning);"></i> Age-Appropriate Care
                    </h4>
                    <p style="margin: 0;">Adolescents require sensitive, confidential care. Consider social factors,
                        abuse, and developmental stage. Family involvement may be appropriate but privacy should be
                        maintained.</p>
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
         SLIDE 18: GERIATRIC CONSIDERATIONS
         ===================================================== -->
    <div class="slide" id="slide18">
        <div class="container">
            <div class="header">
                <h1><i class="fas fa-user-plus"></i> Geriatric Considerations</h1>
                <p>Vaginal Bleeding in Elderly Patients</p>
            </div>
            <div class="content">
                <h2 class="section-title">Postmenopausal Bleeding Evaluation</h2>

                <div class="grid-2">
                    <div class="card">
                        <h3 style="font-weight: 700; color: var(--primary-dark); margin-bottom: 1rem;">
                            <i class="fas fa-search" style="color: var(--primary);"></i> Diagnostic Workup
                        </h3>
                        <ul class="space-y-3" style="list-style: none; padding: 0;">
                            <li>• <strong>Endometrial biopsy</strong></li>
                            <li>• <strong>Transvaginal ultrasound</strong></li>
                            <li>• <strong>Hysteroscopy if needed</strong></li>
                            <li>• <strong>Cervical cytology</strong></li>
                            <li>• <strong>Pelvic examination</strong></li>
                        </ul>
                    </div>
                    <div class="card">
                        <h3 style="font-weight: 700; color: var(--danger); margin-bottom: 1rem;">
                            <i class="fas fa-exclamation-triangle" style="color: var(--danger);"></i> High-Risk
                            Conditions
                        </h3>
                        <ul class="space-y-3" style="list-style: none; padding: 0;">
                            <li>• <strong>Endometrial cancer</strong></li>
                            <li>• <strong>Cervical cancer</strong></li>
                            <li>• <strong>Atrophic vaginitis</strong></li>
                            <li>• <strong>Cervical polyps</strong></li>
                            <li>• <strong>Hormone therapy effects</strong></li>
                        </ul>
                    </div>
                </div>

                <div class="highlight-box">
                    <h4 style="font-weight: 700; margin-bottom: 0.5rem;">
                        <i class="fas fa-star" style="color: var(--warning);"></i> Cancer Risk
                    </h4>
                    <p style="margin: 0;">Any postmenopausal bleeding requires prompt evaluation for malignancy.
                        Endometrial cancer is the most common gynecologic malignancy and often presents with bleeding.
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
         SLIDE 19: MANAGEMENT PRINCIPLES
         ===================================================== -->
    <div class="slide" id="slide19">
        <div class="container">
            <div class="header">
                <h1><i class="fas fa-clipboard-list"></i> Management Principles</h1>
                <p>Comprehensive Care Approach</p>
            </div>
            <div class="content">
                <h2 class="section-title">Treatment Strategies</h2>

                <div class="grid-3">
                    <div class="card">
                        <h3 style="font-weight: 700; color: var(--primary-dark); margin-bottom: 1rem;">
                            <i class="fas fa-pills" style="color: var(--primary);"></i> Medical Management
                        </h3>
                        <ul class="space-y-2" style="list-style: none; padding: 0;">
                            <li>• <strong>Hormonal therapy</strong></li>
                            <li>• <strong>NSAIDs</strong></li>
                            <li>• <strong>Tranexamic acid</strong></li>
                            <li>• <strong>Antibiotics</strong></li>
                            <li>• <strong>Pain control</strong></li>
                        </ul>
                    </div>
                    <div class="card">
                        <h3 style="font-weight: 700; color: var(--secondary-dark); margin-bottom: 1rem;">
                            <i class="fas fa-procedures" style="color: var(--secondary);"></i> Procedural Interventions
                        </h3>
                        <ul class="space-y-2" style="list-style: none; padding: 0;">
                            <li>• <strong>Dilatation & curettage</strong></li>
                            <li>• <strong>Hysteroscopy</strong></li>
                            <li>• <strong>Endometrial ablation</strong></li>
                            <li>• <strong>Polypectomy</strong></li>
                            <li>• <strong>Surgical repair</strong></li>
                        </ul>
                    </div>
                    <div class="card">
                        <h3 style="font-weight: 700; color: var(--accent); margin-bottom: 1rem;">
                            <i class="fas fa-heart" style="color: var(--accent);"></i> Supportive Care
                        </h3>
                        <ul class="space-y-2" style="list-style: none; padding: 0;">
                            <li>• <strong>Iron supplementation</strong></li>
                            <li>• <strong>Blood transfusion</strong></li>
                            <li>• <strong>Counseling</strong></li>
                            <li>• <strong>Follow-up care</strong></li>
                            <li>• <strong>Prevention strategies</strong></li>
                        </ul>
                    </div>
                </div>

                <div class="highlight-box">
                    <h4 style="font-weight: 700; margin-bottom: 0.5rem;">
                        <i class="fas fa-star" style="color: var(--warning);"></i> Patient-Centered Care
                    </h4>
                    <p style="margin: 0;">Management should address both the physical and emotional aspects of vaginal
                        bleeding. Patient education, psychological support, and appropriate follow-up are essential
                        components of care.</p>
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
         SLIDE 20: CASE STUDIES
         ===================================================== -->
    <div class="slide" id="slide20">
        <div class="container">
            <div class="header">
                <h1><i class="fas fa-book-medical"></i> Case Studies</h1>
                <p>Clinical Scenarios</p>
            </div>
            <div class="content">
                <h2 class="section-title">Real-World Applications</h2>

                <div class="card" style="margin-bottom: 2rem;">
                    <h3 style="font-weight: 700; color: var(--primary-dark); margin-bottom: 1rem;">
                        <i class="fas fa-user" style="color: var(--primary);"></i> Case 1: 28-year-old Female
                    </h3>
                    <p style="margin-bottom: 1rem;"><strong>Presentation:</strong> First-trimester bleeding, positive
                        pregnancy test, mild cramping.</p>
                    <p style="margin-bottom: 1rem;"><strong>Diagnosis:</strong> Threatened abortion</p>
                    <p style="font-weight: 600; color: var(--success);"><strong>Management:</strong> Bed rest, pelvic
                        rest, progesterone supplementation, close follow-up</p>
                </div>

                <div class="card" style="margin-bottom: 2rem;">
                    <h3 style="font-weight: 700; color: var(--secondary-dark); margin-bottom: 1rem;">
                        <i class="fas fa-user" style="color: var(--secondary);"></i> Case 2: 35-year-old Female
                    </h3>
                    <p style="margin-bottom: 1rem;"><strong>Presentation:</strong> Postmenopausal bleeding, endometrial
                        thickness 12mm on ultrasound.</p>
                    <p style="margin-bottom: 1rem;"><strong>Diagnosis:</strong> Endometrial hyperplasia</p>
                    <p style="font-weight: 600; color: var(--primary);"><strong>Management:</strong> Endometrial biopsy,
                        progesterone therapy, close monitoring</p>
                </div>

                <div class="card">
                    <h3 style="font-weight: 700; color: var(--accent); margin-bottom: 1rem;">
                        <i class="fas fa-user" style="color: var(--accent);"></i> Case 3: 16-year-old Female
                    </h3>
                    <p style="margin-bottom: 1rem;"><strong>Presentation:</strong> Heavy menstrual bleeding, known von
                        Willebrand disease.</p>
                    <p style="margin-bottom: 1rem;"><strong>Diagnosis:</strong> Menorrhagia due to bleeding disorder</p>
                    <p style="font-weight: 600; color: var(--primary);"><strong>Management:</strong> DDAVP therapy,
                        hormonal contraception, hematology consultation</p>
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
         SLIDE 21: PREVENTION & SCREENING
         ===================================================== -->
    <div class="slide" id="slide21">
        <div class="container">
            <div class="header">
                <h1><i class="fas fa-shield-alt"></i> Prevention & Screening</h1>
                <p>Health Maintenance Strategies</p>
            </div>
            <div class="content">
                <h2 class="section-title">Preventive Care Measures</h2>

                <div class="grid-2">
                    <div class="card">
                        <h3 style="font-weight: 700; color: var(--primary-dark); margin-bottom: 1rem;">
                            <i class="fas fa-female" style="color: var(--primary);"></i> Cancer Screening
                        </h3>
                        <ul class="space-y-3" style="list-style: none; padding: 0;">
                            <li>• <strong>Annual Pap smears</strong></li>
                            <li>• <strong>HPV vaccination</strong></li>
                            <li>• <strong>Regular pelvic exams</strong></li>
                            <li>• <strong>Mammography guidelines</strong></li>
                            <li>• <strong>Genetic counseling</strong></li>
                        </ul>
                    </div>
                    <div class="card">
                        <h3 style="font-weight: 700; color: var(--secondary-dark); margin-bottom: 1rem;">
                            <i class="fas fa-heartbeat" style="color: var(--secondary);"></i> Preventive Measures
                        </h3>
                        <ul class="space-y-3" style="list-style: none; padding: 0;">
                            <li>• <strong>Contraceptive counseling</strong></li>
                            <li>• <strong>STI prevention</strong></li>
                            <li>• <strong>Healthy lifestyle</strong></li>
                            <li>• <strong>Regular check-ups</strong></li>
                            <li>• <strong>Patient education</strong></li>
                        </ul>
                    </div>
                </div>

                <div class="highlight-box">
                    <h4 style="font-weight: 700; margin-bottom: 0.5rem;">
                        <i class="fas fa-star" style="color: var(--warning);"></i> Early Detection
                    </h4>
                    <p style="margin: 0;">Regular screening and early detection significantly improve outcomes for
                        gynecologic malignancies. Abnormal bleeding is often the first sign of underlying pathology.</p>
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
                <p class="text-xl mb-4">What is the most concerning cause of vaginal bleeding in a pregnant woman?</p>
                <div class="quiz-options">
                    <div class="quiz-option" data-on-click="selectOption(1, 'A', this)" data-answer="A">
                        <span class="option-letter">A</span>
                        <span>Placental abruption</span>
                    </div>
                    <div class="quiz-option" data-on-click="selectOption(1, 'B', this)" data-answer="B">
                        <span class="option-letter">B</span>
                        <span>Ectopic pregnancy</span>
                    </div>
                    <div class="quiz-option" data-on-click="selectOption(1, 'C', this)" data-answer="C">
                        <span class="option-letter">C</span>
                        <span>Miscarriage</span>
                    </div>
                    <div class="quiz-option" data-on-click="selectOption(1, 'D', this)" data-answer="D">
                        <span class="option-letter">D</span>
                        <span>All are concerning</span>
                    </div>
                </div>
                <div id="quizFeedback1" class="quiz-feedback mt-4 mb-4" style="display: none;"></div>
                <div id="quiz1-explanation" class="quiz-explanation" style="display: none;">
                    <h4><i class="fas fa-info-circle"></i> Explanation</h4>
                    <p>All causes of vaginal bleeding in pregnancy are concerning and require immediate evaluation.
                        Ectopic pregnancy is particularly dangerous and can be life-threatening.</p>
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
                <p class="text-xl mb-4">What is the first step in assessing vaginal bleeding?</p>
                <div class="quiz-options">
                    <div class="quiz-option" data-on-click="selectOption(2, 'A', this)" data-answer="A">
                        <span class="option-letter">A</span>
                        <span>Detailed history</span>
                    </div>
                    <div class="quiz-option" data-on-click="selectOption(2, 'B', this)" data-answer="B">
                        <span class="option-letter">B</span>
                        <span>Pelvic examination</span>
                    </div>
                    <div class="quiz-option" data-on-click="selectOption(2, 'C', this)" data-answer="C">
                        <span class="option-letter">C</span>
                        <span>Ultrasound</span>
                    </div>
                    <div class="quiz-option" data-on-click="selectOption(2, 'D', this)" data-answer="D">
                        <span class="option-letter">D</span>
                        <span>ABCDE assessment</span>
                    </div>
                </div>
                <div id="quizFeedback2" class="quiz-feedback mt-4 mb-4" style="display: none;"></div>
                <div id="quiz2-explanation" class="quiz-explanation" style="display: none;">
                    <h4><i class="fas fa-info-circle"></i> Explanation</h4>
                    <p>ABCDE (Airway, Breathing, Circulation, Disability, Exposure) assessment takes priority to ensure
                        hemodynamic stability before proceeding with detailed evaluation.</p>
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
                <p class="text-xl mb-4">Which vital sign change indicates significant blood loss?</p>
                <div class="quiz-options">
                    <div class="quiz-option" data-on-click="selectOption(3, 'A', this)" data-answer="A">
                        <span class="option-letter">A</span>
                        <span>Heart rate increase of 10 bpm</span>
                    </div>
                    <div class="quiz-option" data-on-click="selectOption(3, 'B', this)" data-answer="B">
                        <span class="option-letter">B</span>
                        <span>Blood pressure drop of 10 mmHg</span>
                    </div>
                    <div class="quiz-option" data-on-click="selectOption(3, 'C', this)" data-answer="C">
                        <span class="option-letter">C</span>
                        <span>Orthostatic hypotension</span>
                    </div>
                    <div class="quiz-option" data-on-click="selectOption(3, 'D', this)" data-answer="D">
                        <span class="option-letter">D</span>
                        <span>Mild tachycardia</span>
                    </div>
                </div>
                <div id="quizFeedback3" class="quiz-feedback mt-4 mb-4" style="display: none;"></div>
                <div id="quiz3-explanation" class="quiz-explanation" style="display: none;">
                    <h4><i class="fas fa-info-circle"></i> Explanation</h4>
                    <p>Orthostatic hypotension (drop in blood pressure when standing) indicates significant blood loss
                        and intravascular volume depletion.</p>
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
                <p class="text-xl mb-4">When should Rh immune globulin be given to an Rh-negative patient?</p>
                <div class="quiz-options">
                    <div class="quiz-option" data-on-click="selectOption(4, 'A', this)" data-answer="A">
                        <span class="option-letter">A</span>
                        <span>After confirmed bleeding</span>
                    </div>
                    <div class="quiz-option" data-on-click="selectOption(4, 'B', this)" data-answer="B">
                        <span class="option-letter">B</span>
                        <span>Immediately upon presentation</span>
                    </div>
                    <div class="quiz-option" data-on-click="selectOption(4, 'C', this)" data-answer="C">
                        <span class="option-letter">C</span>
                        <span>Only if pregnancy confirmed</span>
                    </div>
                    <div class="quiz-option" data-on-click="selectOption(4, 'D', this)" data-answer="D">
                        <span class="option-letter">D</span>
                        <span>After ultrasound</span>
                    </div>
                </div>
                <div id="quizFeedback4" class="quiz-feedback mt-4 mb-4" style="display: none;"></div>
                <div id="quiz4-explanation" class="quiz-explanation" style="display: none;">
                    <h4><i class="fas fa-info-circle"></i> Explanation</h4>
                    <p>Rh immune globulin should be given immediately to Rh-negative patients with vaginal bleeding to
                        prevent alloimmunization, regardless of pregnancy status.</p>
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
                <p class="text-xl mb-4">What is the most common cause of vaginal bleeding in postmenopausal women?</p>
                <div class="quiz-options">
                    <div class="quiz-option" data-on-click="selectOption(5, 'A', this)" data-answer="A">
                        <span class="option-letter">A</span>
                        <span>Endometrial cancer</span>
                    </div>
                    <div class="quiz-option" data-on-click="selectOption(5, 'B', this)" data-answer="B">
                        <span class="option-letter">B</span>
                        <span>Atrophic vaginitis</span>
                    </div>
                    <div class="quiz-option" data-on-click="selectOption(5, 'C', this)" data-answer="C">
                        <span class="option-letter">C</span>
                        <span>Cervical polyps</span>
                    </div>
                    <div class="quiz-option" data-on-click="selectOption(5, 'D', this)" data-answer="D">
                        <span class="option-letter">D</span>
                        <span>Hormonal therapy</span>
                    </div>
                </div>
                <div id="quizFeedback5" class="quiz-feedback mt-4 mb-4" style="display: none;"></div>
                <div id="quiz5-explanation" class="quiz-explanation" style="display: none;">
                    <h4><i class="fas fa-info-circle"></i> Explanation</h4>
                    <p>Atrophic vaginitis is the most common cause of vaginal bleeding in postmenopausal women due to
                        estrogen deficiency causing vaginal mucosal thinning.</p>
                </div>

                <div class="nav-buttons">
                    <button class="btn btn-secondary" data-on-click="prevSlide()"><i class="fas fa-arrow-left"></i>
                        Previous</button>
                    <button class="btn" data-on-click="nextSlide()">Finish Quiz <i class="fas fa-arrow-right"></i></button>
                </div>
            </div>
        </div>
    </div>

    <!-- Slide 27: References Slide -->
    <!-- Slide 27: Completion -->
    <div class="slide" id="slide27">
        <div class="container">
            <div class="header">
                <h1>Course Completed!</h1>
                <p>Vaginal Bleeding Management - References & Final Assessment</p>
            </div>
            <div class="content">
                <h2 class="section-title">Key Guidelines and Studies</h2>
                <div class="grid grid-cols-2 gap-6 mb-8">
                    <div class="bg-blue-50 p-4 rounded-lg">
                        <h4 class="font-bold text-blue-800">Clinical Guidelines</h4>
                        <ul class="space-y-1 text-sm">
                            <li>• ACOG Practice Bulletins</li>
                            <li>• ACEP Clinical Policy</li>
                            <li>• RCOG Guidelines</li>
                        </ul>
                    </div>
                    <div class="bg-green-50 p-4 rounded-lg">
                        <h4 class="font-bold text-green-800">Key Protocols</h4>
                        <ul class="space-y-1 text-sm">
                            <li>• Hemodynamic Stabilization</li>
                            <li>• Transvaginal Ultrasound</li>
                            <li>• β-hCG Discriminatory Zone</li>
                        </ul>
                    </div>
                </div>

                <div class="icon-container mb-8">
                    <div class="icon-card">
                        <i class="fas fa-venus text-pink-500"></i>
                        <h3 class="font-bold text-xl mb-2">Women's Health</h3>
                        <p>Comprehensive approach to gynecologic emergencies</p>
                    </div>
                    <div class="icon-card">
                        <i class="fas fa-book-medical text-green-500"></i>
                        <h3 class="font-bold text-xl mb-2">Evidence-Based</h3>
                        <p>Aligned with ACOG and ACEP protocols</p>
                    </div>
                    <div class="icon-card">
                        <i class="fas fa-user-md text-blue-500"></i>
                        <h3 class="font-bold text-xl mb-2">Clinical Pearls</h3>
                        <p>Mastered acute management and diagnosis</p>
                    </div>
                </div>

                <div class="text-center">
                    <div class="bg-green-50 p-8 rounded-lg mb-6">
                        <i class="fas fa-trophy text-6xl text-green-600 mb-4"></i>
                        <h2 class="text-2xl font-bold text-green-800 mb-2">Congratulations!</h2>
                        <p class="text-lg text-green-700">You have successfully completed the Vaginal Bleeding
                            Management course.</p>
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
        let currentSlide = 1;
        let slides; // Will be populated when DOM loads
        let totalSlides = 27; // Will be populated when DOM loads

        // Quiz Answers - CUSTOMIZE THESE
        const quizAnswers = { 1: 'D', 2: 'D', 3: 'C', 4: 'B', 5: 'B' };

        function showSlide(n) {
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
            showSlide(currentSlide + 1);
        }

        function prevSlide() {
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

        // Disable right-click context menu
        document.addEventListener('contextmenu', function (e) {
            e.preventDefault();
            alert('Right-click context menu is disabled for content protection.');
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

            // Enhanced copy protection
            if (e.ctrlKey || e.metaKey) {
                switch (e.key) {
                    case 'c':
                    case 'C':
                    case 'x':
                    case 'X':
                    case 'v':
                    case 'V':
                    case 'a':
                    case 'A':
                    case 's':
                    case 'S':
                    case 'p':
                    case 'P':
                    case 'u':
                    case 'U':
                    case 'i':
                    case 'I':
                    case 'j':
                    case 'J':
                    case 'k':
                    case 'K':
                        e.preventDefault();
                        alert('Content protection: Copying, pasting, and other operations are disabled.');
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

            // Disable right-click context menu
            if (e.button === 2) {
                e.preventDefault();
                alert('Right-click context menu is disabled.');
            }
        });
    

</script>
</body>

</html>
