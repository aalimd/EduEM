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
$courseTitle = 'Syncope';
$courseSubtitle = 'Evaluation & Management in Emergency Medicine';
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
                <p class="text-lg text-gray-600 mb-6">This course covers essential medical knowledge for syncope. By the
                    end of this course, you will be able to:</p>
                <div class="icon-container">
                    <div class="icon-card">
                        <i class="fas fa-brain text-blue-500"></i>
                        <h3 class="font-bold text-xl mb-2">Understand Key Concepts</h3>
                        <p>Master the fundamental principles of syncope</p>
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
                <h2 class="section-title">Syncope: Definition & Epidemiology</h2>
                <p class="text-lg text-gray-600 mb-6">Syncope is a transient loss of consciousness due to cerebral
                    hypoperfusion, with spontaneous recovery. It accounts for 1-3% of ED visits and 6% of hospital
                    admissions.</p>

                <div class="grid-2">
                    <div class="card">
                        <h3 style="font-weight: 700; color: var(--primary-dark); margin-bottom: 1rem;">
                            <i class="fas fa-brain" style="color: var(--primary);"></i> Definition & Characteristics
                        </h3>
                        <ul class="space-y-3" style="list-style: none; padding: 0;">
                            <li>• <strong>Sudden onset</strong> and brief duration</li>
                            <li>• <strong>Spontaneous recovery</strong> without intervention</li>
                            <li>• <strong>Loss of postural tone</strong> with falling</li>
                            <li>• <strong>Amnesia</strong> for the event</li>
                        </ul>
                    </div>
                    <div class="card">
                        <h3 style="font-weight: 700; color: var(--secondary-dark); margin-bottom: 1rem;">
                            <i class="fas fa-chart-bar" style="color: var(--secondary);"></i> Epidemiology
                        </h3>
                        <ul class="space-y-3" style="list-style: none; padding: 0;">
                            <li>• <strong>Lifetime prevalence:</strong> 35-50%</li>
                            <li>• <strong>Peak incidence:</strong> 10-30 years old</li>
                            <li>• <strong>Recurrence rate:</strong> 20-35%</li>
                            <li>• <strong>Mortality:</strong> 1-year: 5-10%</li>
                        </ul>
                    </div>
                </div>

                <div class="highlight-box">
                    <h4 style="font-weight: 700; margin-bottom: 0.5rem;">
                        <i class="fas fa-star" style="color: var(--warning);"></i> Key Distinction
                    </h4>
                    <p style="margin: 0;">Syncope must be distinguished from seizures, hypoglycemia, and other causes of
                        altered mental status. The key is spontaneous recovery without neurologic sequelae.</p>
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
         SLIDE 3: ETIOLOGY & CLASSIFICATION
         ===================================================== -->
    <div class="slide" id="slide3">
        <div class="container">
            <div class="header">
                <h1><i class="fas fa-sitemap"></i> Etiology & Classification</h1>
                <p>Causes of Syncope</p>
            </div>
            <div class="content">
                <h2 class="section-title">Syncope Classification</h2>

                <div class="grid-3">
                    <div class="card">
                        <h3 style="font-weight: 700; color: var(--primary-dark); margin-bottom: 1rem;">
                            <i class="fas fa-heart" style="color: var(--primary);"></i> Cardiac (10-20%)
                        </h3>
                        <ul class="space-y-2" style="list-style: none; padding: 0;">
                            <li>• <strong>Arrhythmias</strong></li>
                            <li>• <strong>Structural heart disease</strong></li>
                            <li>• <strong>Valvular disease</strong></li>
                            <li>• <strong>Cardiomyopathy</strong></li>
                        </ul>
                    </div>
                    <div class="card">
                        <h3 style="font-weight: 700; color: var(--secondary-dark); margin-bottom: 1rem;">
                            <i class="fas fa-tint" style="color: var(--secondary);"></i> Orthostatic (10%)
                        </h3>
                        <ul class="space-y-2" style="list-style: none; padding: 0;">
                            <li>• <strong>Volume depletion</strong></li>
                            <li>• <strong>Autonomic dysfunction</strong></li>
                            <li>• <strong>Medications</strong></li>
                            <li>• <strong>Postprandial</strong></li>
                        </ul>
                    </div>
                    <div class="card">
                        <h3 style="font-weight: 700; color: var(--accent); margin-bottom: 1rem;">
                            <i class="fas fa-brain" style="color: var(--accent);"></i> Neurologic (5-10%)
                        </h3>
                        <ul class="space-y-2" style="list-style: none; padding: 0;">
                            <li>• <strong>Vasovagal</strong></li>
                            <li>• <strong>Carotid sinus</strong></li>
                            <li>• <strong>Situational</strong></li>
                            <li>• <strong>Neural reflexes</strong></li>
                        </ul>
                    </div>
                </div>

                <div class="highlight-box">
                    <h4 style="font-weight: 700; margin-bottom: 0.5rem;">
                        <i class="fas fa-star" style="color: var(--warning);"></i> Red Flags
                    </h4>
                    <p style="margin: 0;">Cardiac syncope has the highest mortality. Red flags include exertional
                        syncope, structural heart disease, abnormal ECG, and family history of sudden death.</p>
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
         SLIDE 4: CLINICAL ASSESSMENT
         ===================================================== -->
    <div class="slide" id="slide4">
        <div class="container">
            <div class="header">
                <h1><i class="fas fa-stethoscope"></i> Clinical Assessment</h1>
                <p>Evaluation of Syncope</p>
            </div>
            <div class="content">
                <h2 class="section-title">Diagnostic Approach</h2>

                <div class="grid-2">
                    <div class="card">
                        <h3 style="font-weight: 700; color: var(--primary-dark); margin-bottom: 1rem;">
                            <i class="fas fa-clipboard-list" style="color: var(--primary);"></i> History Taking
                        </h3>
                        <ul class="space-y-3" style="list-style: none; padding: 0;">
                            <li>• <strong>Precipitating factors</strong></li>
                            <li>• <strong>Position (standing/sitting)</strong></li>
                            <li>• <strong>Associated symptoms</strong></li>
                            <li>• <strong>Duration and recovery</strong></li>
                            <li>• <strong>Witness account</strong></li>
                        </ul>
                    </div>
                    <div class="card">
                        <h3 style="font-weight: 700; color: var(--secondary-dark); margin-bottom: 1rem;">
                            <i class="fas fa-search-plus" style="color: var(--secondary);"></i> Physical Examination
                        </h3>
                        <ul class="space-y-3" style="list-style: none; padding: 0;">
                            <li>• <strong>Orthostatic vital signs</strong></li>
                            <li>• <strong>Cardiac auscultation</strong></li>
                            <li>• <strong>Neurological assessment</strong></li>
                            <li>• <strong>Carotid sinus massage</strong></li>
                            <li>• <strong>ECG monitoring</strong></li>
                        </ul>
                    </div>
                </div>

                <div class="highlight-box">
                    <h4 style="font-weight: 700; margin-bottom: 0.5rem;">
                        <i class="fas fa-star" style="color: var(--warning);"></i> Essential Elements
                    </h4>
                    <p style="margin: 0;">A detailed history from witnesses is crucial since patients are unconscious
                        during the event. Ask about prodromal symptoms, duration, and recovery characteristics.</p>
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
         SLIDE 5: DIAGNOSTIC TESTING
         ===================================================== -->
    <div class="slide" id="slide5">
        <div class="container">
            <div class="header">
                <h1><i class="fas fa-flask"></i> Diagnostic Testing</h1>
                <p>Workup for Syncope</p>
            </div>
            <div class="content">
                <h2 class="section-title">Essential Investigations</h2>

                <div class="grid-2">
                    <div class="card">
                        <h3 style="font-weight: 700; color: var(--primary-dark); margin-bottom: 1rem;">
                            <i class="fas fa-heartbeat" style="color: var(--primary);"></i> Cardiac Evaluation
                        </h3>
                        <ul class="space-y-3" style="list-style: none; padding: 0;">
                            <li>• <strong>ECG:</strong> All patients</li>
                            <li>• <strong>Echocardiogram:</strong> If cardiac disease suspected</li>
                            <li>• <strong>Holter monitoring:</strong> Recurrent syncope</li>
                            <li>• <strong>Event recorder:</strong> Infrequent episodes</li>
                        </ul>
                    </div>
                    <div class="card">
                        <h3 style="font-weight: 700; color: var(--secondary-dark); margin-bottom: 1rem;">
                            <i class="fas fa-vial" style="color: var(--secondary);"></i> Laboratory Studies
                        </h3>
                        <ul class="space-y-3" style="list-style: none; padding: 0;">
                            <li>• <strong>Electrolytes</strong> (hypokalemia)</li>
                            <li>• <strong>Glucose</strong> (hypoglycemia)</li>
                            <li>• <strong>CBC</strong> (anemia)</li>
                            <li>• <strong>Troponin</strong> (if cardiac suspected)</li>
                            <li>• <strong>Blood cultures</strong> (if infection)</li>
                        </ul>
                    </div>
                </div>

                <div class="highlight-box">
                    <h4 style="font-weight: 700; margin-bottom: 0.5rem;">
                        <i class="fas fa-star" style="color: var(--warning);"></i> ECG Findings
                    </h4>
                    <p style="margin: 0;">ECG abnormalities in syncope include arrhythmias, conduction disturbances,
                        ischemia, and QT prolongation. A normal ECG does not rule out cardiac syncope.</p>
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
         SLIDE 6: RISK STRATIFICATION
         ===================================================== -->
    <div class="slide" id="slide6">
        <div class="container">
            <div class="header">
                <h1><i class="fas fa-exclamation-triangle"></i> Risk Stratification</h1>
                <p>Identifying High-Risk Patients</p>
            </div>
            <div class="content">
                <h2 class="section-title">High-Risk Features</h2>

                <div class="grid-2">
                    <div class="card">
                        <h3 style="font-weight: 700; color: var(--danger); margin-bottom: 1rem;">
                            <i class="fas fa-times-circle" style="color: var(--danger);"></i> High-Risk Criteria
                        </h3>
                        <ul class="space-y-3" style="list-style: none; padding: 0;">
                            <li>• <strong>Abnormal ECG</strong></li>
                            <li>• <strong>Structural heart disease</strong></li>
                            <li>• <strong>Exertional syncope</strong></li>
                            <li>• <strong>Syncope while supine</strong></li>
                            <li>• <strong>Family history of sudden death</strong></li>
                            <li>• <strong>Pallor or diaphoresis</strong></li>
                        </ul>
                    </div>
                    <div class="card">
                        <h3 style="font-weight: 700; color: var(--primary-dark); margin-bottom: 1rem;">
                            <i class="fas fa-check-circle" style="color: var(--primary);"></i> Low-Risk Features
                        </h3>
                        <ul class="space-y-3" style="list-style: none; padding: 0;">
                            <li>• <strong>Young age</strong></li>
                            <li>• <strong>No cardiac history</strong></li>
                            <li>• <strong>Classic vasovagal prodrome</strong></li>
                            <li>• <strong>Normal ECG</strong></li>
                            <li>• <strong>Normal physical exam</strong></li>
                            <li>• <strong>Normal electrolytes</strong></li>
                        </ul>
                    </div>
                </div>

                <div class="highlight-box">
                    <h4 style="font-weight: 700; margin-bottom: 0.5rem;">
                        <i class="fas fa-star" style="color: var(--warning);"></i> Clinical Decision Rules
                    </h4>
                    <p style="margin: 0;">San Francisco Syncope Rule (SFSR) identifies patients at risk for serious
                        outcomes. Risk factors include abnormal ECG, shortness of breath, hematocrit <30%, and systolic
                            BP <90 mmHg.</p>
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
         SLIDE 7: MANAGEMENT & DISPOSITION
         ===================================================== -->
    <div class="slide" id="slide7">
        <div class="container">
            <div class="header">
                <h1><i class="fas fa-user-md"></i> Management & Disposition</h1>
                <p>Treatment and Follow-up</p>
            </div>
            <div class="content">
                <h2 class="section-title">Clinical Management</h2>

                <div class="grid-2">
                    <div class="card">
                        <h3 style="font-weight: 700; color: var(--primary-dark); margin-bottom: 1rem;">
                            <i class="fas fa-hospital" style="color: var(--primary);"></i> Hospital Admission
                        </h3>
                        <ul class="space-y-3" style="list-style: none; padding: 0;">
                            <li>• <strong>High-risk features</strong></li>
                            <li>• <strong>Diagnostic uncertainty</strong></li>
                            <li>• <strong>Social issues</strong></li>
                            <li>• <strong>Recurrent syncope</strong></li>
                            <li>• <strong>Age >60 years</strong></li>
                        </ul>
                    </div>
                    <div class="card">
                        <h3 style="font-weight: 700; color: var(--secondary-dark); margin-bottom: 1rem;">
                            <i class="fas fa-home" style="color: var(--secondary);"></i> Outpatient Management
                        </h3>
                        <ul class="space-y-3" style="list-style: none; padding: 0;">
                            <li>• <strong>Low-risk patients</strong></li>
                            <li>• <strong>Clear vasovagal etiology</strong></li>
                            <li>• <strong>Normal evaluation</strong></li>
                            <li>• <strong>Follow-up within 1-2 weeks</strong></li>
                            <li>• <strong>Driving restrictions</strong></li>
                        </ul>
                    </div>
                </div>

                <div class="highlight-box">
                    <h4 style="font-weight: 700; margin-bottom: 0.5rem;">
                        <i class="fas fa-star" style="color: var(--warning);"></i> Driving Restrictions
                    </h4>
                    <p style="margin: 0;">Patients should refrain from driving for 1-3 months after syncope, depending
                        on local regulations. Commercial drivers and pilots have stricter restrictions.</p>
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
         SLIDE 8: VASOVAGAL SYNCOPE
         ===================================================== -->
    <div class="slide" id="slide8">
        <div class="container">
            <div class="header">
                <h1><i class="fas fa-heart"></i> Vasovagal Syncope</h1>
                <p>Most Common Type of Syncope</p>
            </div>
            <div class="content">
                <h2 class="section-title">Neurocardiogenic Syncope</h2>

                <div class="grid-2">
                    <div class="card">
                        <h3 style="font-weight: 700; color: var(--primary-dark); margin-bottom: 1rem;">
                            <i class="fas fa-brain" style="color: var(--primary);"></i> Pathophysiology
                        </h3>
                        <ul class="space-y-3" style="list-style: none; padding: 0;">
                            <li>• <strong>Venous pooling</strong> in lower extremities</li>
                            <li>• <strong>Reduced venous return</strong> to heart</li>
                            <li>• <strong>Baroreceptor activation</strong></li>
                            <li>• <strong>Parasympathetic surge</strong></li>
                            <li>• <strong>Bradycardia & hypotension</strong></li>
                        </ul>
                    </div>
                    <div class="card">
                        <h3 style="font-weight: 700; color: var(--secondary-dark); margin-bottom: 1rem;">
                            <i class="fas fa-clock" style="color: var(--secondary);"></i> Triggers
                        </h3>
                        <ul class="space-y-3" style="list-style: none; padding: 0;">
                            <li>• <strong>Prolonged standing</strong></li>
                            <li>• <strong>Emotional stress</strong></li>
                            <li>• <strong>Pain</strong></li>
                            <li>• <strong>Heat exposure</strong></li>
                            <li>• <strong>Dehydration</strong></li>
                        </ul>
                    </div>
                </div>

                <div class="highlight-box">
                    <h4 style="font-weight: 700; margin-bottom: 0.5rem;">
                        <i class="fas fa-star" style="color: var(--warning);"></i> Prodromal Symptoms
                    </h4>
                    <p style="margin: 0;">Classic vasovagal syncope is preceded by nausea, sweating, pallor, and blurred
                        vision. Patients usually have time to lie down, preventing injury.</p>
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
         SLIDE 9: CARDIAC SYNCOPE
         ===================================================== -->
    <div class="slide" id="slide9">
        <div class="container">
            <div class="header">
                <h1><i class="fas fa-heartbeat"></i> Cardiac Syncope</h1>
                <p>High-Risk Causes</p>
            </div>
            <div class="content">
                <h2 class="section-title">Arrhythmias & Structural Heart Disease</h2>

                <div class="grid-3">
                    <div class="card">
                        <h3 style="font-weight: 700; color: var(--danger); margin-bottom: 1rem;">
                            <i class="fas fa-exclamation-triangle" style="color: var(--danger);"></i> Bradyarrhythmias
                        </h3>
                        <ul class="space-y-2" style="list-style: none; padding: 0;">
                            <li>• <strong>Sick sinus syndrome</strong></li>
                            <li>• <strong>AV block</strong></li>
                            <li>• <strong>Pacemaker malfunction</strong></li>
                            <li>• <strong>Drug-induced</strong></li>
                        </ul>
                    </div>
                    <div class="card">
                        <h3 style="font-weight: 700; color: var(--danger); margin-bottom: 1rem;">
                            <i class="fas fa-bolt" style="color: var(--danger);"></i> Tachyarrhythmias
                        </h3>
                        <ul class="space-y-2" style="list-style: none; padding: 0;">
                            <li>• <strong>VT/VF</strong></li>
                            <li>• <strong>SVT with Wolff-Parkinson-White</strong></li>
                            <li>• <strong>Torsades de pointes</strong></li>
                            <li>• <strong>Atrial fibrillation</strong></li>
                        </ul>
                    </div>
                    <div class="card">
                        <h3 style="font-weight: 700; color: var(--primary-dark); margin-bottom: 1rem;">
                            <i class="fas fa-heart-broken" style="color: var(--primary);"></i> Structural Disease
                        </h3>
                        <ul class="space-y-2" style="list-style: none; padding: 0;">
                            <li>• <strong>Aortic stenosis</strong></li>
                            <li>• <strong>HOCM</strong></li>
                            <li>• <strong>Acute MI</strong></li>
                            <li>• <strong>Pulmonary embolism</strong></li>
                        </ul>
                    </div>
                </div>

                <div class="highlight-box">
                    <h4 style="font-weight: 700; margin-bottom: 0.5rem;">
                        <i class="fas fa-star" style="color: var(--warning);"></i> Red Flags for Cardiac Syncope
                    </h4>
                    <p style="margin: 0;">Sudden onset without prodrome, exertional syncope, family history of sudden
                        death, abnormal ECG, or syncope during supine position strongly suggest cardiac etiology.</p>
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
         SLIDE 10: ORTHOSTATIC HYPOTENSION
         ===================================================== -->
    <div class="slide" id="slide10">
        <div class="container">
            <div class="header">
                <h1><i class="fas fa-arrows-alt-v"></i> Orthostatic Hypotension</h1>
                <p>Postural Syncope</p>
            </div>
            <div class="content">
                <h2 class="section-title">Blood Pressure Regulation Disorders</h2>

                <div class="grid-2">
                    <div class="card">
                        <h3 style="font-weight: 700; color: var(--primary-dark); margin-bottom: 1rem;">
                            <i class="fas fa-pills" style="color: var(--primary);"></i> Causes
                        </h3>
                        <ul class="space-y-3" style="list-style: none; padding: 0;">
                            <li>• <strong>Antihypertensives</strong></li>
                            <li>• <strong>Diuretics</strong></li>
                            <li>• <strong>α-blockers</strong></li>
                            <li>• <strong>Tricyclic antidepressants</strong></li>
                            <li>• <strong>Volume depletion</strong></li>
                        </ul>
                    </div>
                    <div class="card">
                        <h3 style="font-weight: 700; color: var(--secondary-dark); margin-bottom: 1rem;">
                            <i class="fas fa-stethoscope" style="color: var(--secondary);"></i> Diagnosis
                        </h3>
                        <ul class="space-y-3" style="list-style: none; padding: 0;">
                            <li>• <strong>BP measurement:</strong> Lying & standing</li>
                            <li>• <strong>Drop ≥20 mmHg systolic</strong></li>
                            <li>• <strong>Drop ≥10 mmHg diastolic</strong></li>
                            <li>• <strong>Within 3 minutes of standing</strong></li>
                            <li>• <strong>Tilt table testing</strong></li>
                        </ul>
                    </div>
                </div>

                <div class="highlight-box">
                    <h4 style="font-weight: 700; margin-bottom: 0.5rem;">
                        <i class="fas fa-star" style="color: var(--warning);"></i> Delayed Orthostatic Hypotension
                    </h4>
                    <p style="margin: 0;">Some patients develop hypotension after prolonged standing (5-10 minutes).
                        This is common in Parkinson's disease and multiple system atrophy.</p>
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
         SLIDE 11: NEUROLOGIC CAUSES
         ===================================================== -->
    <div class="slide" id="slide11">
        <div class="container">
            <div class="header">
                <h1><i class="fas fa-brain"></i> Neurologic Syncope</h1>
                <p>CNS-Related Causes</p>
            </div>
            <div class="content">
                <h2 class="section-title">Neurological Disorders Causing Syncope</h2>

                <div class="grid-2">
                    <div class="card">
                        <h3 style="font-weight: 700; color: var(--primary-dark); margin-bottom: 1rem;">
                            <i class="fas fa-brain" style="color: var(--primary);"></i> Seizure Disorders
                        </h3>
                        <ul class="space-y-3" style="list-style: none; padding: 0;">
                            <li>• <strong>Convulsive syncope</strong></li>
                            <li>• <strong>Post-ictal confusion</strong></li>
                            <li>• <strong>Tongue biting</strong></li>
                            <li>• <strong>Incontinence</strong></li>
                            <li>• <strong>EEG abnormalities</strong></li>
                        </ul>
                    </div>
                    <div class="card">
                        <h3 style="font-weight: 700; color: var(--secondary-dark); margin-bottom: 1rem;">
                            <i class="fas fa-exclamation-triangle" style="color: var(--danger);"></i> Transient Ischemic
                            Attack
                        </h3>
                        <ul class="space-y-3" style="list-style: none; padding: 0;">
                            <li>• <strong>Vertebrobasilar insufficiency</strong></li>
                            <li>• <strong>Subclavian steal syndrome</strong></li>
                            <li>• <strong>Carotid sinus hypersensitivity</strong></li>
                            <li>• <strong>Drop attacks</strong></li>
                            <li>• <strong>Neurological deficits</strong></li>
                        </ul>
                    </div>
                </div>

                <div class="highlight-box">
                    <h4 style="font-weight: 700; margin-bottom: 0.5rem;">
                        <i class="fas fa-star" style="color: var(--warning);"></i> Distinguishing Features
                    </h4>
                    <p style="margin: 0;">Syncope from seizures often has post-ictal confusion and myoclonic jerks.
                        TIA-related syncope may have focal neurological symptoms and requires urgent vascular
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
         SLIDE 12: AUTONOMIC DISORDERS
         ===================================================== -->
    <div class="slide" id="slide12">
        <div class="container">
            <div class="header">
                <h1><i class="fas fa-cogs"></i> Autonomic Disorders</h1>
                <p>Dysautonomia</p>
            </div>
            <div class="content">
                <h2 class="section-title">Autonomic Nervous System Disorders</h2>

                <div class="grid-3">
                    <div class="card">
                        <h3 style="font-weight: 700; color: var(--primary-dark); margin-bottom: 1rem;">
                            <i class="fas fa-brain" style="color: var(--primary);"></i> Parkinson's Disease
                        </h3>
                        <ul class="space-y-2" style="list-style: none; padding: 0;">
                            <li>• <strong>Neurogenic orthostatic hypotension</strong></li>
                            <li>• <strong>Postprandial hypotension</strong></li>
                            <li>• <strong>Tremor & rigidity</strong></li>
                            <li>• <strong>Delayed gastric emptying</strong></li>
                        </ul>
                    </div>
                    <div class="card">
                        <h3 style="font-weight: 700; color: var(--secondary-dark); margin-bottom: 1rem;">
                            <i class="fas fa-dizzy" style="color: var(--secondary);"></i> Pure Autonomic Failure
                        </h3>
                        <ul class="space-y-2" style="list-style: none; padding: 0;">
                            <li>• <strong>Progressive autonomic failure</strong></li>
                            <li>• <strong>Anhidrosis</strong></li>
                            <li>• <strong>Impotence</strong></li>
                            <li>• <strong>Constipation</strong></li>
                        </ul>
                    </div>
                    <div class="card">
                        <h3 style="font-weight: 700; color: var(--accent); margin-bottom: 1rem;">
                            <i class="fas fa-vial" style="color: var(--accent);"></i> Multiple System Atrophy
                        </h3>
                        <ul class="space-y-2" style="list-style: none; padding: 0;">
                            <li>• <strong>Parkinsonian features</strong></li>
                            <li>• <strong>Cerebellar signs</strong></li>
                            <li>• <strong>Autonomic failure</strong></li>
                            <li>• <strong>Rapid progression</strong></li>
                        </ul>
                    </div>
                </div>

                <div class="highlight-box">
                    <h4 style="font-weight: 700; margin-bottom: 0.5rem;">
                        <i class="fas fa-star" style="color: var(--warning);"></i> Autonomic Testing
                    </h4>
                    <p style="margin: 0;">Autonomic reflex screening includes heart rate variability, Valsalva maneuver,
                        and tilt table testing to confirm autonomic dysfunction.</p>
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
         SLIDE 13: SITUATIONAL SYNCOPE
         ===================================================== -->
    <div class="slide" id="slide13">
        <div class="container">
            <div class="header">
                <h1><i class="fas fa-utensils"></i> Situational Syncope</h1>
                <p>Reflex Syncope Triggers</p>
            </div>
            <div class="content">
                <h2 class="section-title">Specific Situational Triggers</h2>

                <div class="grid-2">
                    <div class="card">
                        <h3 style="font-weight: 700; color: var(--primary-dark); margin-bottom: 1rem;">
                            <i class="fas fa-utensils" style="color: var(--primary);"></i> Gastrointestinal
                        </h3>
                        <ul class="space-y-3" style="list-style: none; padding: 0;">
                            <li>• <strong>Swallowing syncope</strong></li>
                            <li>• <strong>Defecation syncope</strong></li>
                            <li>• <strong>Visceral pain</strong></li>
                            <li>• <strong>Gastrointestinal bleeding</strong></li>
                        </ul>
                    </div>
                    <div class="card">
                        <h3 style="font-weight: 700; color: var(--secondary-dark); margin-bottom: 1rem;">
                            <i class="fas fa-tint" style="color: var(--secondary);"></i> Other Situations
                        </h3>
                        <ul class="space-y-3" style="list-style: none; padding: 0;">
                            <li>• <strong>Micturition syncope</strong></li>
                            <li>• <strong>Cough syncope</strong></li>
                            <li>• <strong>Post-exercise syncope</strong></li>
                            <li>• <strong>Weightlifting</strong></li>
                        </ul>
                    </div>
                </div>

                <div class="highlight-box">
                    <h4 style="font-weight: 700; margin-bottom: 0.5rem;">
                        <i class="fas fa-star" style="color: var(--warning);"></i> Postprandial Syncope
                    </h4>
                    <p style="margin: 0;">Syncope occurring after meals is common in elderly patients and those with
                        autonomic disorders. It results from splanchnic blood pooling after eating.</p>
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
         SLIDE 14: PEDIATRIC CONSIDERATIONS
         ===================================================== -->
    <div class="slide" id="slide14">
        <div class="container">
            <div class="header">
                <h1><i class="fas fa-child"></i> Pediatric Syncope</h1>
                <p>Age-Specific Considerations</p>
            </div>
            <div class="content">
                <h2 class="section-title">Syncope in Children & Adolescents</h2>

                <div class="grid-2">
                    <div class="card">
                        <h3 style="font-weight: 700; color: var(--primary-dark); margin-bottom: 1rem;">
                            <i class="fas fa-heart" style="color: var(--primary);"></i> Common Causes
                        </h3>
                        <ul class="space-y-3" style="list-style: none; padding: 0;">
                            <li>• <strong>Vasovagal syncope</strong> (most common)</li>
                            <li>• <strong>Breath-holding spells</strong></li>
                            <li>• <strong>Hyperventilation</strong></li>
                            <li>• <strong>Anxiety-related</strong></li>
                            <li>• <strong>Postural orthostatic tachycardia</strong></li>
                        </ul>
                    </div>
                    <div class="card">
                        <h3 style="font-weight: 700; color: var(--danger); margin-bottom: 1rem;">
                            <i class="fas fa-exclamation-triangle" style="color: var(--danger);"></i> Concerning
                            Features
                        </h3>
                        <ul class="space-y-3" style="list-style: none; padding: 0;">
                            <li>• <strong>Chest pain</strong></li>
                            <li>• <strong>Palpitations</strong></li>
                            <li>• <strong>Family history of sudden death</strong></li>
                            <li>• <strong>Exertional syncope</strong></li>
                            <li>• <strong>Structural heart disease</strong></li>
                        </ul>
                    </div>
                </div>

                <div class="highlight-box">
                    <h4 style="font-weight: 700; margin-bottom: 0.5rem;">
                        <i class="fas fa-star" style="color: var(--warning);"></i> Breath-Holding Spells
                    </h4>
                    <p style="margin: 0;">Common in toddlers (6 months-5 years). Cyanotic spells involve prolonged
                        expiration leading to unconsciousness. Usually benign but can be confused with seizures.</p>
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
         SLIDE 15: GERIATRIC SYNCOPE
         ===================================================== -->
    <div class="slide" id="slide15">
        <div class="container">
            <div class="header">
                <h1><i class="fas fa-user-plus"></i> Geriatric Syncope</h1>
                <p>Syncope in the Elderly</p>
            </div>
            <div class="content">
                <h2 class="section-title">Age-Related Considerations</h2>

                <div class="grid-2">
                    <div class="card">
                        <h3 style="font-weight: 700; color: var(--primary-dark); margin-bottom: 1rem;">
                            <i class="fas fa-pills" style="color: var(--primary);"></i> Polypharmacy
                        </h3>
                        <ul class="space-y-3" style="list-style: none; padding: 0;">
                            <li>• <strong>Multiple medications</strong></li>
                            <li>• <strong>Drug interactions</strong></li>
                            <li>• <strong>Age-related changes</strong></li>
                            <li>• <strong>Compliance issues</strong></li>
                        </ul>
                    </div>
                    <div class="card">
                        <h3 style="font-weight: 700; color: var(--secondary-dark); margin-bottom: 1rem;">
                            <i class="fas fa-heartbeat" style="color: var(--secondary);"></i> Cardiovascular Changes
                        </h3>
                        <ul class="space-y-3" style="list-style: none; padding: 0;">
                            <li>• <strong>Stiff arteries</strong></li>
                            <li>• <strong>Baroreflex impairment</strong></li>
                            <li>• <strong>Cardiac conduction disease</strong></li>
                            <li>• <strong>Valvular heart disease</strong></li>
                        </ul>
                    </div>
                </div>

                <div class="highlight-box">
                    <h4 style="font-weight: 700; margin-bottom: 0.5rem;">
                        <i class="fas fa-star" style="color: var(--warning);"></i> High Fall Risk
                    </h4>
                    <p style="margin: 0;">Syncope in elderly patients significantly increases fall risk and hip fracture
                        potential. Comprehensive fall prevention strategies are essential.</p>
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
         SLIDE 16: CAROTID SINUS SYNDROME
         ===================================================== -->
    <div class="slide" id="slide16">
        <div class="container">
            <div class="header">
                <h1><i class="fas fa-stethoscope"></i> Carotid Sinus Syndrome</h1>
                <p>Neck Manipulation & Syncope</p>
            </div>
            <div class="content">
                <h2 class="section-title">Hypersensitive Carotid Sinus</h2>

                <div class="grid-2">
                    <div class="card">
                        <h3 style="font-weight: 700; color: var(--primary-dark); margin-bottom: 1rem;">
                            <i class="fas fa-search" style="color: var(--primary);"></i> Diagnosis
                        </h3>
                        <ul class="space-y-3" style="list-style: none; padding: 0;">
                            <li>• <strong>Carotid sinus massage</strong></li>
                            <li>• <strong>Right side first</strong></li>
                            <li>• <strong>Continuous ECG monitoring</strong></li>
                            <li>• <strong>BP monitoring</strong></li>
                            <li>• <strong>Resuscitation equipment ready</strong></li>
                        </ul>
                    </div>
                    <div class="card">
                        <h3 style="font-weight: 700; color: var(--secondary-dark); margin-bottom: 1rem;">
                            <i class="fas fa-heartbeat" style="color: var(--secondary);"></i> Response Types
                        </h3>
                        <ul class="space-y-3" style="list-style: none; padding: 0;">
                            <li>• <strong>Cardioinhibitory:</strong> Asystole >3s</li>
                            <li>• <strong>Vasodepressor:</strong> BP drop >50mmHg</li>
                            <li>• <strong>Mixed:</strong> Both responses</li>
                            <li>• <strong>Positive test:</strong> Symptoms reproduction</li>
                        </ul>
                    </div>
                </div>

                <div class="highlight-box">
                    <h4 style="font-weight: 700; margin-bottom: 0.5rem;">
                        <i class="fas fa-star" style="color: var(--warning);"></i> Contraindications
                    </h4>
                    <p style="margin: 0;">Avoid carotid massage in patients with carotid bruits, recent TIA/CVA, or
                        known carotid artery disease. Perform under continuous monitoring.</p>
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
         SLIDE 17: TREATMENT STRATEGIES
         ===================================================== -->
    <div class="slide" id="slide17">
        <div class="container">
            <div class="header">
                <h1><i class="fas fa-medkit"></i> Treatment Strategies</h1>
                <p>Evidence-Based Management</p>
            </div>
            <div class="content">
                <h2 class="section-title">Targeted Therapies</h2>

                <div class="grid-3">
                    <div class="card">
                        <h3 style="font-weight: 700; color: var(--primary-dark); margin-bottom: 1rem;">
                            <i class="fas fa-heart" style="color: var(--primary);"></i> Cardiac Syncope
                        </h3>
                        <ul class="space-y-2" style="list-style: none; padding: 0;">
                            <li>• <strong>Pacemaker</strong> for bradycardia</li>
                            <li>• <strong>ICD</strong> for VT/VF</li>
                            <li>• <strong>Catheter ablation</strong></li>
                            <li>• <strong>Antiarrhythmic drugs</strong></li>
                        </ul>
                    </div>
                    <div class="card">
                        <h3 style="font-weight: 700; color: var(--secondary-dark); margin-bottom: 1rem;">
                            <i class="fas fa-pills" style="color: var(--secondary);"></i> Vasovagal Syncope
                        </h3>
                        <ul class="space-y-2" style="list-style: none; padding: 0;">
                            <li>• <strong>Tilt training</strong></li>
                            <li>• <strong>β-blockers</strong></li>
                            <li>• <strong>Fludrocortisone</strong></li>
                            <li>• <strong>Midodrine</strong></li>
                        </ul>
                    </div>
                    <div class="card">
                        <h3 style="font-weight: 700; color: var(--accent); margin-bottom: 1rem;">
                            <i class="fas fa-arrows-alt-v" style="color: var(--accent);"></i> Orthostatic Hypotension
                        </h3>
                        <ul class="space-y-2" style="list-style: none; padding: 0;">
                            <li>• <strong>Compression stockings</strong></li>
                            <li>• <strong>Head-up tilt sleeping</strong></li>
                            <li>• <strong>Volume expansion</strong></li>
                            <li>• <strong>Midodrine</strong></li>
                        </ul>
                    </div>
                </div>

                <div class="highlight-box">
                    <h4 style="font-weight: 700; margin-bottom: 0.5rem;">
                        <i class="fas fa-star" style="color: var(--warning);"></i> Lifestyle Modifications
                    </h4>
                    <p style="margin: 0;">All patients benefit from adequate hydration, salt intake (if appropriate),
                        regular exercise, and avoiding triggers. Education about prodromal symptoms is crucial.</p>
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
         SLIDE 18: PREVENTION & EDUCATION
         ===================================================== -->
    <div class="slide" id="slide18">
        <div class="container">
            <div class="header">
                <h1><i class="fas fa-shield-alt"></i> Prevention & Education</h1>
                <p>Patient Safety Strategies</p>
            </div>
            <div class="content">
                <h2 class="section-title">Risk Reduction Measures</h2>

                <div class="grid-2">
                    <div class="card">
                        <h3 style="font-weight: 700; color: var(--primary-dark); margin-bottom: 1rem;">
                            <i class="fas fa-home" style="color: var(--primary);"></i> Home Safety
                        </h3>
                        <ul class="space-y-3" style="list-style: none; padding: 0;">
                            <li>• <strong>Remove hazards</strong></li>
                            <li>• <strong>Install grab bars</strong></li>
                            <li>• <strong>Use hip protectors</strong></li>
                            <li>• <strong>Night lights</strong></li>
                            <li>• <strong>Medical alert system</strong></li>
                        </ul>
                    </div>
                    <div class="card">
                        <h3 style="font-weight: 700; color: var(--secondary-dark); margin-bottom: 1rem;">
                            <i class="fas fa-user-md" style="color: var(--secondary);"></i> Patient Education
                        </h3>
                        <ul class="space-y-3" style="list-style: none; padding: 0;">
                            <li>• <strong>Recognize prodromal symptoms</strong></li>
                            <li>• <strong>Physical counterpressure maneuvers</strong></li>
                            <li>• <strong>Avoid dehydration</strong></li>
                            <li>• <strong>Medication compliance</strong></li>
                            <li>• <strong>Regular follow-up</strong></li>
                        </ul>
                    </div>
                </div>

                <div class="highlight-box">
                    <h4 style="font-weight: 700; margin-bottom: 0.5rem;">
                        <i class="fas fa-star" style="color: var(--warning);"></i> Counterpressure Maneuvers
                    </h4>
                    <p style="margin: 0;">Teach patients to cross legs, squeeze buttocks, and contract abdominal muscles
                        when feeling faint. These maneuvers increase venous return and prevent syncope.</p>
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
         SLIDE 19: DRIVING RESTRICTIONS
         ===================================================== -->
    <div class="slide" id="slide19">
        <div class="container">
            <div class="header">
                <h1><i class="fas fa-car"></i> Driving Restrictions</h1>
                <p>Medical-Legal Considerations</p>
            </div>
            <div class="content">
                <h2 class="section-title">Driving Safety Guidelines</h2>

                <div class="grid-2">
                    <div class="card">
                        <h3 style="font-weight: 700; color: var(--danger); margin-bottom: 1rem;">
                            <i class="fas fa-times-circle" style="color: var(--danger);"></i> Restrictions Required
                        </h3>
                        <ul class="space-y-3" style="list-style: none; padding: 0;">
                            <li>• <strong>Cardiac syncope</strong> until treated</li>
                            <li>• <strong>Seizure-related syncope</strong></li>
                            <li>• <strong>Frequent vasovagal syncope</strong></li>
                            <li>• <strong>Commercial drivers</strong></li>
                            <li>• <strong>Until asymptomatic</strong></li>
                        </ul>
                    </div>
                    <div class="card">
                        <h3 style="font-weight: 700; color: var(--success); margin-bottom: 1rem;">
                            <i class="fas fa-check-circle" style="color: var(--success);"></i> May Resume Driving
                        </h3>
                        <ul class="space-y-3" style="list-style: none; padding: 0;">
                            <li>• <strong>Single vasovagal episode</strong></li>
                            <li>• <strong>After pacemaker placement</strong></li>
                            <li>• <strong>Treated orthostatic hypotension</strong></li>
                            <li>• <strong>3-6 months seizure-free</strong></li>
                            <li>• <strong>Medical clearance obtained</strong></li>
                        </ul>
                    </div>
                </div>

                <div class="highlight-box">
                    <h4 style="font-weight: 700; margin-bottom: 0.5rem;">
                        <i class="fas fa-star" style="color: var(--warning);"></i> Reporting Requirements
                    </h4>
                    <p style="margin: 0;">Physicians may need to report patients with syncope to DMV in some
                        jurisdictions. Document driving discussions and recommendations clearly in medical records.</p>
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
         SLIDE 20: PROGNOSIS & FOLLOW-UP
         ===================================================== -->
    <div class="slide" id="slide20">
        <div class="container">
            <div class="header">
                <h1><i class="fas fa-calendar-check"></i> Prognosis & Follow-up</h1>
                <p>Long-Term Management</p>
            </div>
            <div class="content">
                <h2 class="section-title">Clinical Outcomes</h2>

                <div class="grid-2">
                    <div class="card">
                        <h3 style="font-weight: 700; color: var(--success); margin-bottom: 1rem;">
                            <i class="fas fa-thumbs-up" style="color: var(--success);"></i> Good Prognosis
                        </h3>
                        <ul class="space-y-3" style="list-style: none; padding: 0;">
                            <li>• <strong>Vasovagal syncope</strong></li>
                            <li>• <strong>Situational syncope</strong></li>
                            <li>• <strong>Single episode</strong></li>
                            <li>• <strong>Young age</strong></li>
                            <li>• <strong>No structural heart disease</strong></li>
                        </ul>
                    </div>
                    <div class="card">
                        <h3 style="font-weight: 700; color: var(--danger); margin-bottom: 1rem;">
                            <i class="fas fa-exclamation-triangle" style="color: var(--danger);"></i> Poor Prognosis
                        </h3>
                        <ul class="space-y-3" style="list-style: none; padding: 0;">
                            <li>• <strong>Cardiac syncope</strong></li>
                            <li>• <strong>Structural heart disease</strong></li>
                            <li>• <strong>Abnormal ECG</strong></li>
                            <li>• <strong>Elderly patients</strong></li>
                            <li>• <strong>Frequent recurrences</strong></li>
                        </ul>
                    </div>
                </div>

                <div class="highlight-box">
                    <h4 style="font-weight: 700; margin-bottom: 0.5rem;">
                        <i class="fas fa-star" style="color: var(--warning);"></i> Follow-up Schedule
                    </h4>
                    <p style="margin: 0;">High-risk patients require close follow-up. Low-risk patients can be followed
                        annually. Monitor for medication side effects and recurrence of symptoms.</p>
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
         SLIDE 21: CASE STUDIES
         ===================================================== -->
    <div class="slide" id="slide21">
        <div class="container">
            <div class="header">
                <h1><i class="fas fa-book-medical"></i> Case Studies</h1>
                <p>Clinical Scenarios</p>
            </div>
            <div class="content">
                <h2 class="section-title">Real-World Applications</h2>

                <div class="card" style="margin-bottom: 2rem;">
                    <h3 style="font-weight: 700; color: var(--primary-dark); margin-bottom: 1rem;">
                        <i class="fas fa-user" style="color: var(--primary);"></i> Case 1: 25-year-old Female
                    </h3>
                    <p style="margin-bottom: 1rem;"><strong>Presentation:</strong> Recurrent syncope during blood draws.
                        Normal ECG and echocardiogram.</p>
                    <p style="margin-bottom: 1rem;"><strong>Diagnosis:</strong> Vasovagal syncope</p>
                    <p style="font-weight: 600; color: var(--success);"><strong>Management:</strong> Patient education,
                        hydration, counterpressure maneuvers</p>
                </div>

                <div class="card" style="margin-bottom: 2rem;">
                    <h3 style="font-weight: 700; color: var(--secondary-dark); margin-bottom: 1rem;">
                        <i class="fas fa-user" style="color: var(--secondary);"></i> Case 2: 65-year-old Male
                    </h3>
                    <p style="margin-bottom: 1rem;"><strong>Presentation:</strong> Syncope with chest pain. ECG shows
                        anterior ST elevations.</p>
                    <p style="margin-bottom: 1rem;"><strong>Diagnosis:</strong> Cardiac syncope due to acute MI</p>
                    <p style="font-weight: 600; color: var(--danger);"><strong>Management:</strong> Immediate cardiac
                        catheterization, ICD consideration</p>
                </div>

                <div class="card">
                    <h3 style="font-weight: 700; color: var(--accent); margin-bottom: 1rem;">
                        <i class="fas fa-user" style="color: var(--accent);"></i> Case 3: 75-year-old Female
                    </h3>
                    <p style="margin-bottom: 1rem;"><strong>Presentation:</strong> Postprandial syncope. Multiple
                        medications including diuretics.</p>
                    <p style="margin-bottom: 1rem;"><strong>Diagnosis:</strong> Orthostatic hypotension</p>
                    <p style="font-weight: 600; color: var(--primary);"><strong>Management:</strong> Medication
                        adjustment, compression stockings, small frequent meals</p>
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
                <p class="text-xl mb-4">What is the most common cause of syncope in adults?</p>
                <div id="quiz1-options">
                    <div class="quiz-option" data-on-click="selectOption(1, 'A', this)" data-answer="A">
                        <span class="option-letter">A</span>
                        <span>Cardiac arrhythmias</span>
                    </div>
                    <div class="quiz-option" data-on-click="selectOption(1, 'B', this)" data-answer="B">
                        <span class="option-letter">B</span>
                        <span>Vasovagal syncope</span>
                    </div>
                    <div class="quiz-option" data-on-click="selectOption(1, 'C', this)" data-answer="C">
                        <span class="option-letter">C</span>
                        <span>Orthostatic hypotension</span>
                    </div>
                    <div class="quiz-option" data-on-click="selectOption(1, 'D', this)" data-answer="D">
                        <span class="option-letter">D</span>
                        <span>Seizures</span>
                    </div>
                </div>
                <div id="quizFeedback1" class="quiz-feedback mt-4 mb-4" style="display: none;"></div>
                <div id="quiz1-explanation" class="quiz-explanation" style="display: none;">
                    <h4><i class="fas fa-info-circle"></i> Explanation</h4>
                    <p>Vasovagal syncope accounts for approximately 50% of all syncope cases and is the most common
                        etiology across all age groups.</p>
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
                <p class="text-xl mb-4">Which finding suggests cardiac syncope?</p>
                <div id="quiz2-options">
                    <div class="quiz-option" data-on-click="selectOption(2, 'A', this)" data-answer="A">
                        <span class="option-letter">A</span>
                        <span>Syncope during prolonged standing</span>
                    </div>
                    <div class="quiz-option" data-on-click="selectOption(2, 'B', this)" data-answer="B">
                        <span class="option-letter">B</span>
                        <span>Syncope during exercise</span>
                    </div>
                    <div class="quiz-option" data-on-click="selectOption(2, 'C', this)" data-answer="C">
                        <span class="option-letter">C</span>
                        <span>Syncope after eating</span>
                    </div>
                    <div class="quiz-option" data-on-click="selectOption(2, 'D', this)" data-answer="D">
                        <span class="option-letter">D</span>
                        <span>Syncope during defecation</span>
                    </div>
                </div>
                <div id="quizFeedback2" class="quiz-feedback mt-4 mb-4" style="display: none;"></div>
                <div id="quiz2-explanation" class="quiz-explanation" style="display: none;">
                    <h4><i class="fas fa-info-circle"></i> Explanation</h4>
                    <p>Exertional syncope strongly suggests cardiac etiology, particularly arrhythmias or structural
                        heart disease. This requires urgent evaluation.</p>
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
                <p class="text-xl mb-4">What is the first diagnostic test in syncope evaluation?</p>
                <div id="quiz3-options">
                    <div class="quiz-option" data-on-click="selectOption(3, 'A', this)" data-answer="A">
                        <span class="option-letter">A</span>
                        <span>Echocardiogram</span>
                    </div>
                    <div class="quiz-option" data-on-click="selectOption(3, 'B', this)" data-answer="B">
                        <span class="option-letter">B</span>
                        <span>Tilt table testing</span>
                    </div>
                    <div class="quiz-option" data-on-click="selectOption(3, 'C', this)" data-answer="C">
                        <span class="option-letter">C</span>
                        <span>Electrocardiogram</span>
                    </div>
                    <div class="quiz-option" data-on-click="selectOption(3, 'D', this)" data-answer="D">
                        <span class="option-letter">D</span>
                        <span>Holter monitoring</span>
                    </div>
                </div>
                <div id="quizFeedback3" class="quiz-feedback mt-4 mb-4" style="display: none;"></div>
                <div id="quiz3-explanation" class="quiz-explanation" style="display: none;">
                    <h4><i class="fas fa-info-circle"></i> Explanation</h4>
                    <p>The ECG is the single most important initial diagnostic test in syncope evaluation and should be
                        performed in all patients.</p>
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
                <p class="text-xl mb-4">Which medication commonly causes orthostatic hypotension?</p>
                <div id="quiz4-options">
                    <div class="quiz-option" data-on-click="selectOption(4, 'A', this)" data-answer="A">
                        <span class="option-letter">A</span>
                        <span>Aspirin</span>
                    </div>
                    <div class="quiz-option" data-on-click="selectOption(4, 'B', this)" data-answer="B">
                        <span class="option-letter">B</span>
                        <span>β-blockers</span>
                    </div>
                    <div class="quiz-option" data-on-click="selectOption(4, 'C', this)" data-answer="C">
                        <span class="option-letter">C</span>
                        <span>Diuretics</span>
                    </div>
                    <div class="quiz-option" data-on-click="selectOption(4, 'D', this)" data-answer="D">
                        <span class="option-letter">D</span>
                        <span>Statins</span>
                    </div>
                </div>
                <div id="quizFeedback4" class="quiz-feedback mt-4 mb-4" style="display: none;"></div>
                <div id="quiz4-explanation" class="quiz-explanation" style="display: none;">
                    <h4><i class="fas fa-info-circle"></i> Explanation</h4>
                    <p>Diuretics are a common cause of orthostatic hypotension by causing volume depletion. Other
                        antihypertensives like α-blockers also contribute.</p>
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
                <p class="text-xl mb-4">What is a physical counterpressure maneuver for vasovagal syncope?</p>
                <div id="quiz5-options">
                    <div class="quiz-option" data-on-click="selectOption(5, 'A', this)" data-answer="A">
                        <span class="option-letter">A</span>
                        <span>Deep breathing exercises</span>
                    </div>
                    <div class="quiz-option" data-on-click="selectOption(5, 'B', this)" data-answer="B">
                        <span class="option-letter">B</span>
                        <span>Leg crossing and muscle tensing</span>
                    </div>
                    <div class="quiz-option" data-on-click="selectOption(5, 'C', this)" data-answer="C">
                        <span class="option-letter">C</span>
                        <span>Lying flat immediately</span>
                    </div>
                    <div class="quiz-option" data-on-click="selectOption(5, 'D', this)" data-answer="D">
                        <span class="option-letter">D</span>
                        <span>Cold water application</span>
                    </div>
                </div>
                <div id="quizFeedback5" class="quiz-feedback mt-4 mb-4" style="display: none;"></div>
                <div id="quiz5-explanation" class="quiz-explanation" style="display: none;">
                    <h4><i class="fas fa-info-circle"></i> Explanation</h4>
                    <p>Physical counterpressure maneuvers include leg crossing, tensing thigh muscles, and contracting
                        abdominal muscles to increase venous return and prevent syncope.</p>
                </div>

                <div class="nav-buttons">
                    <button class="btn btn-secondary" data-on-click="prevSlide()"><i class="fas fa-arrow-left"></i>
                        Previous</button>
                    <button class="btn" data-on-click="nextSlide()">Finish Quiz <i class="fas fa-arrow-right"></i></button>
                </div>
            </div>
        </div>
    </div>

    <!-- =====================================================
         SLIDE 27: SUMMARY & REFERENCES
         ===================================================== -->
    <div class="slide" id="slide27">
        <div class="container">
            <div class="header">
                <h1><i class="fas fa-clipboard-list"></i> Summary & References</h1>
                <p>Evidence-Based Practice</p>
            </div>
            <div class="content">
                <h2 class="section-title">Key Takeaways</h2>

                <div class="grid-2">
                    <div class="card">
                        <h3 style="font-weight: 700; color: var(--primary-dark); margin-bottom: 1rem;">
                            <i class="fas fa-brain" style="color: var(--primary);"></i> Clinical Pearls
                        </h3>
                        <ul class="space-y-3" style="list-style: none; padding: 0;">
                            <li>• <strong>Vasovagal syncope:</strong> Most common cause</li>
                            <li>• <strong>ECG first:</strong> Essential initial test</li>
                            <li>• <strong>Cardiac syncope:</strong> Highest mortality risk</li>
                            <li>• <strong>Counterpressure maneuvers:</strong> Effective prevention</li>
                            <li>• <strong>Driving restrictions:</strong> Important consideration</li>
                        </ul>
                    </div>
                    <div class="card">
                        <h3 style="font-weight: 700; color: var(--secondary-dark); margin-bottom: 1rem;">
                            <i class="fas fa-book" style="color: var(--secondary);"></i> Evidence-Based Guidelines
                        </h3>
                        <ul class="space-y-3" style="list-style: none; padding: 0;">
                            <li>• <strong>ESC Guidelines 2018:</strong> European Society of Cardiology</li>
                            <li>• <strong>ACC/AHA 2017:</strong> Syncope evaluation</li>
                            <li>• <strong>SAN FRANCISCO Syncope Rule:</strong> Risk stratification</li>
                            <li>• <strong>CHADS2 Score:</strong> For atrial fibrillation</li>
                            <li>• <strong>Canadian Syncope Risk Score:</strong> Emergency department use</li>
                        </ul>
                    </div>
                </div>

                <div class="highlight-box">
                    <h4 style="font-weight: 700; margin-bottom: 0.5rem;">
                        <i class="fas fa-star" style="color: var(--warning);"></i> References
                    </h4>
                    <p style="margin: 0; font-size: 0.9rem; line-height: 1.6;">
                        1. Brignole M, et al. 2018 ESC Guidelines for the diagnosis and management of syncope. Eur Heart
                        J. 2018<br>
                        2. Shen WK, et al. 2017 ACC/AHA/HRS Guideline for the Evaluation and Management of Patients With
                        Syncope. Circulation. 2017<br>
                        3. Quinn JV, et al. Derivation of the San Francisco Syncope Rule to predict patients with
                        short-term serious outcomes. Ann Emerg Med. 2004<br>
                        4. Thiruganasambandamoorthy V, et al. Development of the Canadian Syncope Risk Score to predict
                        serious adverse events after emergency department assessment of syncope. CMAJ. 2016
                    </p>
                </div>

                <div class="nav-buttons">
                    <button class="btn btn-secondary" data-on-click="prevSlide()"><i class="fas fa-arrow-left"></i>
                        Previous</button>
                    <button class="btn" data-on-click="nextSlide()">Complete Course <i class="fas fa-check"></i></button>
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
                <p class="text-xl mb-4">What is the most common cause of syncope in adults?</p>
                <div class="quiz-options">
                    <div class="quiz-option" data-on-click="selectOption(1, 'A', this)" data-answer="A">
                        <span class="option-letter">A</span>
                        <span>Cardiac arrhythmias</span>
                    </div>
                    <div class="quiz-option" data-on-click="selectOption(1, 'B', this)" data-answer="B">
                        <span class="option-letter">B</span>
                        <span>Vasovagal syncope</span>
                    </div>
                    <div class="quiz-option" data-on-click="selectOption(1, 'C', this)" data-answer="C">
                        <span class="option-letter">C</span>
                        <span>Orthostatic hypotension</span>
                    </div>
                    <div class="quiz-option" data-on-click="selectOption(1, 'D', this)" data-answer="D">
                        <span class="option-letter">D</span>
                        <span>Seizures</span>
                    </div>
                </div>
                <div id="quizFeedback1" class="quiz-feedback mt-4 mb-4" style="display: none;"></div>
                <div id="quiz1-explanation" class="quiz-explanation" style="display: none;">
                    <h4><i class="fas fa-info-circle"></i> Explanation</h4>
                    <p>Vasovagal syncope accounts for approximately 50% of all syncope cases and is the most common
                        etiology across all age groups.</p>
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
                <p class="text-xl mb-4">Which finding suggests cardiac syncope?</p>
                <div class="quiz-options">
                    <div class="quiz-option" data-on-click="selectOption(2, 'A', this)" data-answer="A">
                        <span class="option-letter">A</span>
                        <span>Syncope during prolonged standing</span>
                    </div>
                    <div class="quiz-option" data-on-click="selectOption(2, 'B', this)" data-answer="B">
                        <span class="option-letter">B</span>
                        <span>Syncope during exercise</span>
                    </div>
                    <div class="quiz-option" data-on-click="selectOption(2, 'C', this)" data-answer="C">
                        <span class="option-letter">C</span>
                        <span>Syncope after eating</span>
                    </div>
                    <div class="quiz-option" data-on-click="selectOption(2, 'D', this)" data-answer="D">
                        <span class="option-letter">D</span>
                        <span>Syncope during defecation</span>
                    </div>
                </div>
                <div id="quizFeedback2" class="quiz-feedback mt-4 mb-4" style="display: none;"></div>
                <div id="quiz2-explanation" class="quiz-explanation" style="display: none;">
                    <h4><i class="fas fa-info-circle"></i> Explanation</h4>
                    <p>Exertional syncope strongly suggests cardiac etiology, particularly arrhythmias or structural
                        heart disease. This requires urgent evaluation.</p>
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
                <p class="text-xl mb-4">What is the first diagnostic test in syncope evaluation?</p>
                <div class="quiz-options">
                    <div class="quiz-option" data-on-click="selectOption(3, 'A', this)" data-answer="A">
                        <span class="option-letter">A</span>
                        <span>Echocardiogram</span>
                    </div>
                    <div class="quiz-option" data-on-click="selectOption(3, 'B', this)" data-answer="B">
                        <span class="option-letter">B</span>
                        <span>Tilt table testing</span>
                    </div>
                    <div class="quiz-option" data-on-click="selectOption(3, 'C', this)" data-answer="C">
                        <span class="option-letter">C</span>
                        <span>Electrocardiogram</span>
                    </div>
                    <div class="quiz-option" data-on-click="selectOption(3, 'D', this)" data-answer="D">
                        <span class="option-letter">D</span>
                        <span>Holter monitoring</span>
                    </div>
                </div>
                <div id="quizFeedback3" class="quiz-feedback mt-4 mb-4" style="display: none;"></div>
                <div id="quiz3-explanation" class="quiz-explanation" style="display: none;">
                    <h4><i class="fas fa-info-circle"></i> Explanation</h4>
                    <p>The ECG is the single most important initial diagnostic test in syncope evaluation and should be
                        performed in all patients.</p>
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
                <p class="text-xl mb-4">Which medication commonly causes orthostatic hypotension?</p>
                <div class="quiz-options">
                    <div class="quiz-option" data-on-click="selectOption(4, 'A', this)" data-answer="A">
                        <span class="option-letter">A</span>
                        <span>Aspirin</span>
                    </div>
                    <div class="quiz-option" data-on-click="selectOption(4, 'B', this)" data-answer="B">
                        <span class="option-letter">B</span>
                        <span>β-blockers</span>
                    </div>
                    <div class="quiz-option" data-on-click="selectOption(4, 'C', this)" data-answer="C">
                        <span class="option-letter">C</span>
                        <span>Diuretics</span>
                    </div>
                    <div class="quiz-option" data-on-click="selectOption(4, 'D', this)" data-answer="D">
                        <span class="option-letter">D</span>
                        <span>Statins</span>
                    </div>
                </div>
                <div id="quizFeedback4" class="quiz-feedback mt-4 mb-4" style="display: none;"></div>
                <div id="quiz4-explanation" class="quiz-explanation" style="display: none;">
                    <h4><i class="fas fa-info-circle"></i> Explanation</h4>
                    <p>Diuretics are a common cause of orthostatic hypotension by causing volume depletion. Other
                        antihypertensives like α-blockers also contribute.</p>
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
                <p class="text-xl mb-4">What is a physical counterpressure maneuver for vasovagal syncope?</p>
                <div class="quiz-options">
                    <div class="quiz-option" data-on-click="selectOption(5, 'A', this)" data-answer="A">
                        <span class="option-letter">A</span>
                        <span>Deep breathing exercises</span>
                    </div>
                    <div class="quiz-option" data-on-click="selectOption(5, 'B', this)" data-answer="B">
                        <span class="option-letter">B</span>
                        <span>Leg crossing and muscle tensing</span>
                    </div>
                    <div class="quiz-option" data-on-click="selectOption(5, 'C', this)" data-answer="C">
                        <span class="option-letter">C</span>
                        <span>Lying flat immediately</span>
                    </div>
                    <div class="quiz-option" data-on-click="selectOption(5, 'D', this)" data-answer="D">
                        <span class="option-letter">D</span>
                        <span>Cold water application</span>
                    </div>
                </div>
                <div id="quizFeedback5" class="quiz-feedback mt-4 mb-4" style="display: none;"></div>
                <div id="quiz5-explanation" class="quiz-explanation" style="display: none;">
                    <h4><i class="fas fa-info-circle"></i> Explanation</h4>
                    <p>Physical counterpressure maneuvers include leg crossing, tensing thigh muscles, and contracting
                        abdominal muscles to increase venous return and prevent syncope.</p>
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
                <p>Syncope Management - References & Final Assessment</p>
            </div>
            <div class="content">
                <h2 class="section-title">Key Guidelines and Studies</h2>
                <div class="grid grid-cols-2 gap-6 mb-8">
                    <div class="bg-blue-50 p-4 rounded-lg">
                        <h4 class="font-bold text-blue-800">Syncope Guidelines</h4>
                        <ul class="space-y-1 text-sm">
                            <li>• ESC Guidelines (2018)</li>
                            <li>• ACC/AHA/HRS Guidelines</li>
                            <li>• ACEP Clinical Policy</li>
                        </ul>
                    </div>
                    <div class="bg-green-50 p-4 rounded-lg">
                        <h4 class="font-bold text-green-800">Risk Stratification</h4>
                        <ul class="space-y-1 text-sm">
                            <li>• San Francisco Syncope Rule</li>
                            <li>• High-risk ECG Criteria</li>
                            <li>• Canadian Syncope Risk Score</li>
                        </ul>
                    </div>
                </div>

                <div class="icon-container mb-8">
                    <div class="icon-card">
                        <i class="fas fa-book-medical text-blue-500"></i>
                        <h3 class="font-bold text-xl mb-2">ESC Guidelines</h3>
                        <p>2018 Guidelines for the Diagnosis and Management of Syncope</p>
                    </div>
                    <div class="icon-card">
                        <i class="fas fa-stethoscope text-green-500"></i>
                        <h3 class="font-bold text-xl mb-2">ACEP Policy</h3>
                        <p>Clinical Policy: Critical Issues in the Evaluation of Adult Patients</p>
                    </div>
                    <div class="icon-card">
                        <i class="fas fa-microscope text-purple-500"></i>
                        <h3 class="font-bold text-xl mb-2">UpToDate</h3>
                        <p>Evaluation of syncope in adults</p>
                    </div>
                </div>

                <div class="text-center">
                    <div class="bg-green-50 p-8 rounded-lg mb-6">
                        <i class="fas fa-trophy text-6xl text-green-600 mb-4"></i>
                        <h2 class="text-2xl font-bold text-green-800 mb-2">Congratulations!</h2>
                        <p class="text-lg text-green-700">You have successfully completed the Syncope Management course.
                        </p>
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
        const quizAnswers = { 1: 'B', 2: 'B', 3: 'C', 4: 'C', 5: 'B' };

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
            alert('© <?php echo date("Y"); ?> <?php echo htmlspecialchars($authorName ?? "Emergency Medicine Education"); ?>\n\nAll content is for educational purposes only and is not intended as medical advice.\n\nReferences and guidelines cited are current as of <?php echo date("Y"); ?>.');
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