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
$courseTitle = 'Acute Sepsis Management';
$courseSubtitle = 'Emergency Medicine Critical Care';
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

        .progress-bar {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 5px;
            background: #e5e7eb;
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
        }

        .section-title {
            color: var(--primary);
            font-size: clamp(1.5rem, 4vw, 2rem);
            margin-bottom: 1.5rem;
            border-left: 5px solid var(--primary);
            padding-left: 1rem;
            font-weight: 600;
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
            border-left-color: #ef4444;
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

        .icon-container {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(150px, 1fr));
            gap: 2rem;
            margin: 2rem 0;
            justify-content: center;
        }

        .icon-card {
            background: var(--card-bg);
            border-radius: 12px;
            padding: 1.5rem;
            text-align: center;
            transition: all 0.3s ease;
            cursor: pointer;
            border: 1px solid var(--card-border);
        }

        .icon-card:hover {
            box-shadow: 0 12px 24px rgba(239, 68, 68, 0.15);
            border-color: var(--primary);
            transform: translateY(-2px);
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
            box-shadow: 0 4px 15px rgba(220, 38, 38, 0.3);
        }

        .btn-secondary {
            background: #64748b;
            color: white;
        }

        .btn-secondary:hover {
            background: #475569;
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
            margin: 0.5rem 0;
            border-radius: 12px;
            cursor: pointer;
            border: 2px solid #e5e7eb;
            display: flex;
            align-items: center;
            gap: 1rem;
            transition: all 0.3s ease;
        }

        .quiz-option:hover:not(.disabled) {
            border-color: var(--primary);
            transform: translateX(4px);
            box-shadow: 0 4px 12px rgba(220, 38, 38, 0.1);
        }

        .quiz-option.correct {
            background: linear-gradient(135deg, #d1fae5 0%, #a7f3d0 100%);
            border-color: #10b981;
            transform: scale(1.02);
            box-shadow: 0 4px 12px rgba(16, 185, 129, 0.2);
        }

        .quiz-option.incorrect {
            background: linear-gradient(135deg, #fee2e2 0%, #fecaca 100%);
            border-color: #ef4444;
            opacity: 0.8;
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
            border: 2px solid rgba(255, 255, 255, 0.3);
            transition: all 0.3s ease;
        }

        .copyright-btn:hover {
            background: var(--secondary);
            transform: scale(1.1);
            box-shadow: 0 4px 12px rgba(var(--primary-rgb, 59, 130, 246), 0.4);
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
            text-decoration: none;
            z-index: 1002;
            transition: all 0.3s ease;
        }

        .home-btn:hover {
            background-color: var(--secondary);
            transform: scale(1.1);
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
            box-shadow: 0 4px 12px rgba(var(--primary-rgb, 59, 130, 246), 0.4);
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
    </style>
    <link rel="stylesheet" href="../../css/style.css">
    <link rel="stylesheet" href="../../css/course_style.css">

    <script nonce="<?php echo $cspNonce; ?>" src="../../assets/course_event_runtime.js?v=2" defer></script>
</head>

<body data-on-contextmenu="return false;" data-on-dragstart="return false;" data-on-selectstart="return false;">


    <div class="progress-bar">
        <div class="progress-fill" id="progress-fill"></div>
    </div>

    <!-- Slide 1: Title Slide -->
    
    <!-- Theme Toggle -->

    <div class="slide active" id="slide1">
        <div class="container">
            <div class="header">
                <h1><i class="fas fa-exclamation-triangle"></i> <?php echo htmlspecialchars($courseTitle); ?></h1>
                <p><?php echo htmlspecialchars($courseSubtitle); ?> | <?php echo $courseYear; ?> Edition</p>
                <p>A Critical Guide for Emergency Medicine | 2026 Review</p>
            </div>
            <div class="content">
                <div class="highlight-box danger mb-6">
                    <h3 class="font-bold text-red-800 mb-2"><i class="fas fa-clock"></i> TIME IS LIFE</h3>
                    <p class="text-red-700">Delay in recognition, antimicrobials, hemodynamic support, and source
                        control worsens outcomes. Early decisive care saves lives.</p>
                </div>
                <h2 class="section-title">Learning Objectives</h2>

                <div class="icon-container">
                    <div class="icon-card">
                        <i class="fas fa-brain text-red-500"></i>
                        <h3 class="font-bold text-xl mb-2">Rapid Recognition</h3>
                        <p>Recognize sepsis rapidly using clinical suspicion, lactate, and bedside tools without
                            relying on qSOFA alone</p>
                    </div>
                    <div class="icon-card">
                        <i class="fas fa-syringe text-blue-500"></i>
                        <h3 class="font-bold text-xl mb-2">Hour-1 Bundle</h3>
                        <p>Master the Surviving Sepsis Campaign guidelines</p>
                    </div>
                    <div class="icon-card">
                        <i class="fas fa-heartbeat text-green-500"></i>
                        <h3 class="font-bold text-xl mb-2">Critical Care</h3>
                        <p>Manage septic shock and organ dysfunction</p>
                    </div>
                </div>
                <div class="nav-buttons">
                    <div></div>
                    <button class="btn btn-primary" data-on-click="nextSlide()">Start Life-Saving Protocol <i
                            class="fas fa-arrow-right"></i></button>
                </div>
            </div>
        </div>
    </div>

    <!-- Slide 2: What is Sepsis -->
    <div class="slide" id="slide2">
        <div class="container">
            <div class="header">
                <h1><i class="fas fa-search"></i> What is Sepsis?</h1>
                <p>Understanding the Syndrome</p>
            </div>
            <div class="content">
                <div class="card mb-6 border-l-4 border-red-500">
                    <h3 class="font-bold text-red-700 mb-3"><i class="fas fa-definition"></i> Definition (Sepsis-3,
                        2016)</h3>
                    <p class="text-gray-700 text-lg font-medium mb-3">"Life-threatening organ dysfunction caused by a
                        dysregulated host response to infection."</p>
                    <div class="bg-red-50 p-4 rounded-lg">
                        <p class="text-red-800"><strong>SOFA Score ≥2 points</strong> with suspected infection</p>
                    </div>
                </div>

                <div class="grid-2">
                    <div class="card border-l-4 border-blue-500">
                        <h3 class="font-bold text-blue-700 mb-2"><i class="fas fa-thermometer-half"></i> Sepsis</h3>
                        <ul class="space-y-2 text-gray-700">
                            <li>• Infection + SOFA ≥2</li>
                            <li>• Organ dysfunction present</li>
                            <li>• Mortality: 10-20%</li>
                            <li>• Requires immediate intervention</li>
                        </ul>
                    </div>
                    <div class="card border-l-4 border-red-500">
                        <h3 class="font-bold text-red-700 mb-2"><i class="fas fa-heartbeat"></i> Septic Shock</h3>
                        <ul class="space-y-2 text-gray-700">
                            <li>• Sepsis + hypotension</li>
                            <li>• Lactate >2 mmol/L despite fluids</li>
                            <li>• Mortality: 40-60%</li>
                            <li>• Requires vasopressors + fluids</li>
                        </ul>
                    </div>
                </div>

                <div class="highlight-box warning mt-6">
                    <p><strong>Key Point:</strong> Sepsis is a medical emergency requiring immediate recognition and
                        treatment. Delay increases mortality exponentially.</p>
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

    <!-- Slide 3: Recognition - qSOFA -->
    <div class="slide" id="slide3">
        <div class="container">
            <div class="header">
                <h1><i class="fas fa-eye"></i> Rapid Recognition</h1>
                <p>qSOFA and NEWS2 at the Bedside</p>
            </div>
            <div class="content">
                <div class="card mb-6 border-l-4 border-blue-500">
                    <h3 class="font-bold text-blue-700 mb-3"><i class="fas fa-calculator"></i> Quick SOFA (qSOFA) Score
                    </h3>
                    <p class="text-gray-700 mb-4">qSOFA helps flag higher-risk patients with suspected infection, but
                        it should not be used alone to diagnose, screen for, or exclude sepsis.</p>

                    <div class="space-y-3">
                        <div class="flex items-center justify-between p-3 bg-blue-50 rounded-lg">
                            <span class="font-medium">Respiratory Rate ≥22/min</span>
                            <span class="bg-blue-500 text-white px-3 py-1 rounded-full font-bold">+1</span>
                        </div>
                        <div class="flex items-center justify-between p-3 bg-blue-50 rounded-lg">
                            <span class="font-medium">Altered Mental Status</span>
                            <span class="bg-blue-500 text-white px-3 py-1 rounded-full font-bold">+1</span>
                        </div>
                        <div class="flex items-center justify-between p-3 bg-blue-50 rounded-lg">
                            <span class="font-medium">Systolic BP ≤100 mmHg</span>
                            <span class="bg-blue-500 text-white px-3 py-1 rounded-full font-bold">+1</span>
                        </div>
                    </div>
                </div>

                <div class="grid-2">
                    <div class="highlight-box success">
                        <h4 class="font-bold text-green-800 mb-2">qSOFA ≥2</h4>
                        <ul class="text-green-700 space-y-1">
                            <li>• High risk for poor outcomes</li>
                            <li>• Escalate evaluation and monitoring</li>
                            <li>• Check lactate and organ dysfunction</li>
                            <li>• Start sepsis treatment when suspicion is high</li>
                        </ul>
                    </div>
                    <div class="highlight-box warning">
                        <h4 class="font-bold text-amber-800 mb-2">qSOFA &lt;2</h4>
                                <ul class="text-amber-700 space-y-1">
                                    <li>• Continue monitoring</li>
                                    <li>• May still have sepsis</li>
                                    <li>• Use SIRS/NEWS, lactate, and clinical judgment</li>
                                    <li>• Repeat bedside assessment</li>
                                </ul>
                    </div>
                </div>

                <div class="highlight-box warning mt-6">
                    <p><strong>Current SSC message:</strong> Do not rely on qSOFA alone as the sole screening tool.
                        Use it alongside clinical suspicion, lactate, and serial reassessment.</p>
                </div>

                <div class="card mt-6 border-l-4 border-purple-500">
                    <h3 class="font-bold text-purple-700 mb-3"><i class="fas fa-notes-medical"></i> NEWS2 Screening Aid
                    </h3>
                    <p class="text-gray-700 mb-4">NEWS2 is a validated early-warning score for acute deterioration and
                        can support sepsis screening workflows. It complements, but does not replace, clinical judgment
                        and sepsis-specific evaluation.</p>
                    <div class="grid grid-cols-2 md:grid-cols-3 gap-3">
                        <div class="bg-purple-50 p-3 rounded-lg text-center">
                            <div class="font-bold text-purple-800">Respiratory Rate</div>
                        </div>
                        <div class="bg-purple-50 p-3 rounded-lg text-center">
                            <div class="font-bold text-purple-800">Oxygen Saturation</div>
                        </div>
                        <div class="bg-purple-50 p-3 rounded-lg text-center">
                            <div class="font-bold text-purple-800">Supplemental Oxygen</div>
                        </div>
                        <div class="bg-purple-50 p-3 rounded-lg text-center">
                            <div class="font-bold text-purple-800">Systolic BP</div>
                        </div>
                        <div class="bg-purple-50 p-3 rounded-lg text-center">
                            <div class="font-bold text-purple-800">Pulse Rate</div>
                        </div>
                        <div class="bg-purple-50 p-3 rounded-lg text-center">
                            <div class="font-bold text-purple-800">Temperature</div>
                        </div>
                        <div class="bg-purple-50 p-3 rounded-lg text-center md:col-span-3">
                            <div class="font-bold text-purple-800">Alertness / New Confusion</div>
                        </div>
                    </div>
                    <div class="highlight-box success mt-4">
                        <p><strong>Practical use:</strong> Higher NEWS2 scores indicate greater risk of deterioration.
                            Use NEWS2 to trigger escalation, then confirm sepsis severity with clinical assessment,
                            lactate, organ dysfunction, and response to treatment.</p>
                    </div>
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

    <!-- Slide 4: Initial Assessment -->
    <div class="slide" id="slide4">
        <div class="container">
            <div class="header">
                <h1><i class="fas fa-stethoscope"></i> Initial Assessment</h1>
                <p>ABCDE Approach</p>
            </div>
            <div class="content">
                <h2 class="section-title">Primary Survey</h2>

                <div class="grid-2">
                    <div class="card border-l-4 border-green-500">
                        <h3 class="font-bold text-green-700 mb-3"><i class="fas fa-lungs"></i> Airway & Breathing</h3>
                        <ul class="space-y-2 text-gray-700">
                            <li>• Assess respiratory rate and effort</li>
                            <li>• Oxygen saturation monitoring</li>
                            <li>• Consider early intubation if needed</li>
                            <li>• Check for signs of respiratory distress</li>
                        </ul>
                    </div>
                    <div class="card border-l-4 border-blue-500">
                        <h3 class="font-bold text-blue-700 mb-3"><i class="fas fa-heartbeat"></i> Circulation</h3>
                        <ul class="space-y-2 text-gray-700">
                            <li>• Blood pressure assessment</li>
                            <li>• Heart rate and rhythm</li>
                            <li>• Peripheral perfusion (capillary refill)</li>
                            <li>• Urine output monitoring</li>
                        </ul>
                    </div>
                </div>

                <div class="card mt-6 border-l-4 border-purple-500">
                    <h3 class="font-bold text-purple-700 mb-3"><i class="fas fa-vial"></i> Immediate Labs</h3>
                    <div class="grid grid-cols-2 md:grid-cols-4 gap-3">
                        <div class="bg-purple-50 p-3 rounded-lg text-center">
                            <div class="font-bold text-purple-800">CBC</div>
                            <div class="text-xs text-purple-600">WBC, Hgb, Plts</div>
                        </div>
                        <div class="bg-purple-50 p-3 rounded-lg text-center">
                            <div class="font-bold text-purple-800">Lactate</div>
                            <div class="text-xs text-purple-600">Septic shock marker</div>
                        </div>
                        <div class="bg-purple-50 p-3 rounded-lg text-center">
                            <div class="font-bold text-purple-800">Blood Cx</div>
                            <div class="text-xs text-purple-600">Before antibiotics</div>
                        </div>
                        <div class="bg-purple-50 p-3 rounded-lg text-center">
                            <div class="font-bold text-purple-800">ABG</div>
                            <div class="text-xs text-purple-600">Acid-base status</div>
                        </div>
                    </div>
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

    <!-- Slide 5: Hour-1 Bundle -->
    <div class="slide" id="slide5">
        <div class="container">
            <div class="header">
                <h1><i class="fas fa-clock"></i> Hour-1 Bundle</h1>
                <p>Surviving Sepsis Campaign Guidelines</p>
            </div>
            <div class="content">
                <div class="highlight-box danger mb-6">
                    <h3 class="font-bold text-red-800 mb-2"><i class="fas fa-exclamation-triangle"></i> CRITICAL:
                        Act immediately in shock or definite sepsis</h3>
                    <p class="text-red-700">For septic shock or probable/definite sepsis, begin treatment immediately,
                        ideally within 1 hour. If sepsis is only possible and shock is absent, perform a rapid focused
                        evaluation and give antimicrobials within 3 hours if concern persists.</p>
                </div>

                <div class="space-y-4">
                    <div class="card border-l-4 border-blue-500">
                        <div class="flex items-center gap-3 mb-3">
                            <div
                                class="bg-blue-500 text-white rounded-full w-8 h-8 flex items-center justify-center font-bold">
                                1</div>
                            <h3 class="font-bold text-blue-700">Measure Lactate</h3>
                        </div>
                        <p class="text-gray-700">Obtain lactate level within 1 hour of sepsis recognition.</p>
                    </div>

                    <div class="card border-l-4 border-green-500">
                        <div class="flex items-center gap-3 mb-3">
                            <div
                                class="bg-green-500 text-white rounded-full w-8 h-8 flex items-center justify-center font-bold">
                                2</div>
                            <h3 class="font-bold text-green-700">Obtain Blood Cultures</h3>
                        </div>
                        <p class="text-gray-700">Before administering antibiotics when this does not meaningfully delay
                            treatment (at least 2 sets if feasible).</p>
                    </div>

                    <div class="card border-l-4 border-purple-500">
                        <div class="flex items-center gap-3 mb-3">
                            <div
                                class="bg-purple-500 text-white rounded-full w-8 h-8 flex items-center justify-center font-bold">
                                3</div>
                            <h3 class="font-bold text-purple-700">Administer Broad-Spectrum Antibiotics</h3>
                        </div>
                        <p class="text-gray-700">Immediately for septic shock or probable/definite sepsis. In possible
                            sepsis without shock, complete rapid evaluation and treat within 3 hours if concern
                            remains.</p>
                    </div>

                    <div class="card border-l-4 border-red-500">
                        <div class="flex items-center gap-3 mb-3">
                            <div
                                class="bg-red-500 text-white rounded-full w-8 h-8 flex items-center justify-center font-bold">
                                4</div>
                            <h3 class="font-bold text-red-700">Start IV Fluids</h3>
                        </div>
                        <p class="text-gray-700">Give at least 30 mL/kg IV crystalloid in the first 3 hours for septic
                            shock or sepsis-induced hypoperfusion, then reassess frequently and individualize further
                            fluids.</p>
                    </div>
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

    <!-- Slide 6: Antibiotic Selection -->
    <div class="slide" id="slide6">
        <div class="container">
            <div class="header">
                <h1><i class="fas fa-pills"></i> Antibiotic Selection</h1>
                <p>Source-Directed Therapy</p>
            </div>
            <div class="content">
                <h2 class="section-title">Empiric Coverage by Source</h2>

                <div class="grid-2">
                    <div class="card border-l-4 border-blue-500">
                        <h3 class="font-bold text-blue-700 mb-3"><i class="fas fa-lungs"></i> Pneumonia</h3>
                        <ul class="space-y-2 text-gray-700">
                            <li><strong>Ceftriaxone</strong> 2g IV + <strong>Azithromycin</strong> 500mg IV</li>
                            <li>OR <strong>Respiratory Fluoroquinolone</strong> (Levofloxacin/Moxifloxacin)</li>
                            <li>Add Vancomycin if MRSA risk</li>
                            <li>Coverage for atypicals</li>
                        </ul>
                    </div>
                    <div class="card border-l-4 border-green-500">
                        <h3 class="font-bold text-green-700 mb-3"><i class="fas fa-flask"></i> UTI</h3>
                        <ul class="space-y-2 text-gray-700">
                            <li><strong>Ceftriaxone</strong> 2g IV</li>
                            <li>OR <strong>Piperacillin-tazobactam</strong> 4.5g IV</li>
                            <li>Add Vancomycin if suspected Enterococcus</li>
                            <li>Consider Aminoglycoside if ESBL risk</li>
                        </ul>
                    </div>
                </div>

                <div class="card mt-6 border-l-4 border-purple-500">
                    <h3 class="font-bold text-purple-700 mb-3"><i class="fas fa-user-injured"></i> Abdominal Infection
                    </h3>
                    <ul class="space-y-2 text-gray-700">
                        <li><strong>Piperacillin-tazobactam</strong> 4.5g IV (preferred)</li>
                        <li>OR <strong>Meropenem</strong> 2g IV (for severe cases)</li>
                        <li>OR Ceftriaxone + Metronidazole</li>
                        <li>Coverage for anaerobes and gram-negatives</li>
                    </ul>
                </div>

                <div class="highlight-box warning mt-6">
                    <p><strong>Key Principle:</strong> Start broad, narrow based on cultures. De-escalate antibiotics
                        within 48-72 hours when possible.</p>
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

    <!-- Slide 7: Fluid Resuscitation -->
    <div class="slide" id="slide7">
        <div class="container">
            <div class="header">
                <h1><i class="fas fa-tint"></i> Fluid Resuscitation</h1>
                <p>Evidence-Based Approach</p>
            </div>
            <div class="content">
                <div class="card mb-6 border-l-4 border-blue-500">
                    <h3 class="font-bold text-blue-700 mb-3"><i class="fas fa-balance-scale"></i> Fluid Challenge
                        Protocol</h3>
                    <div class="grid grid-cols-2 gap-4">
                        <div class="bg-blue-50 p-4 rounded-lg">
                            <h4 class="font-bold text-blue-800 mb-2">Initial Bolus</h4>
                            <ul class="text-sm text-blue-700 space-y-1">
                                <li>• At least 30 mL/kg IV crystalloid initially</li>
                                <li>• Balanced crystalloids preferred when available</li>
                                <li>• Normal saline acceptable if needed</li>
                                <li>• Avoid starches/colloids initially</li>
                            </ul>
                        </div>
                        <div class="bg-blue-50 p-4 rounded-lg">
                            <h4 class="font-bold text-blue-800 mb-2">Assessment</h4>
                            <ul class="text-sm text-blue-700 space-y-1">
                                <li>• Repeat lactate if initially elevated</li>
                                <li>• Monitor MAP, HR, and urine output</li>
                                <li>• Assess capillary refill and skin perfusion</li>
                                <li>• Use dynamic reassessment when possible</li>
                            </ul>
                        </div>
                    </div>
                </div>

                <div class="grid-2">
                    <div class="card border-l-4 border-green-500">
                        <h3 class="font-bold text-green-700 mb-2"><i class="fas fa-check-circle"></i> Response to Fluids
                        </h3>
                        <ul class="space-y-1 text-gray-700 text-sm">
                            <li>• BP improves</li>
                            <li>• Lactate decreases</li>
                            <li>• Urine output >0.5 mL/kg/hr</li>
                            <li>• Mental status improves</li>
                        </ul>
                    </div>
                    <div class="card border-l-4 border-red-500">
                        <h3 class="font-bold text-red-700 mb-2"><i class="fas fa-exclamation-triangle"></i> No Response
                        </h3>
                        <ul class="space-y-1 text-gray-700 text-sm">
                            <li>• Start vasopressors promptly</li>
                            <li>• Peripheral norepinephrine is acceptable initially</li>
                            <li>• Reassess with PLR, bedside echo, or other dynamic measures</li>
                            <li>• Consider inotropes if cardiac dysfunction is suspected</li>
                        </ul>
                    </div>
                </div>

                <div class="highlight-box danger mt-6">
                    <p><strong>Caution:</strong> Avoid fluid overload. Monitor for pulmonary edema, especially in
                        patients with cardiac history.</p>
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

    <!-- Slide 8: Vasopressors -->
    <div class="slide" id="slide8">
        <div class="container">
            <div class="header">
                <h1><i class="fas fa-syringe"></i> Vasopressor Support</h1>
                <p>Managing Septic Shock</p>
            </div>
            <div class="content">
                <div class="highlight-box danger mb-6">
                    <h3 class="font-bold text-red-800 mb-2"><i class="fas fa-heartbeat"></i> Septic Shock Criteria</h3>
                    <p class="text-red-700">Persistent hypotension requiring vasopressors to maintain MAP ≥65 mmHg and
                        lactate &gt;2 mmol/L despite adequate fluid resuscitation</p>
                </div>

                <div class="space-y-4">
                    <div class="card border-l-4 border-blue-500">
                        <div class="flex items-center gap-3 mb-3">
                            <div
                                class="bg-blue-500 text-white rounded-full w-10 h-10 flex items-center justify-center font-bold">
                                1st</div>
                            <h3 class="font-bold text-blue-700">Norepinephrine</h3>
                        </div>
                        <ul class="space-y-1 text-gray-700">
                            <li>• First-line vasopressor</li>
                            <li>• Start at 0.05 mcg/kg/min</li>
                            <li>• Titrate to MAP ≥65 mmHg</li>
                            <li>• Chronotropic effects</li>
                        </ul>
                    </div>

                    <div class="card border-l-4 border-green-500">
                        <div class="flex items-center gap-3 mb-3">
                            <div
                                class="bg-green-500 text-white rounded-full w-10 h-10 flex items-center justify-center font-bold">
                                2nd</div>
                            <h3 class="font-bold text-green-700">Vasopressin</h3>
                        </div>
                        <ul class="space-y-1 text-gray-700">
                            <li>• Add when norepinephrine ≥0.3 mcg/kg/min</li>
                            <li>• Dose: 0.03 units/min</li>
                            <li>• Spares catecholamines</li>
                            <li>• No chronotropic effects</li>
                        </ul>
                    </div>

                    <div class="card border-l-4 border-purple-500">
                        <div class="flex items-center gap-3 mb-3">
                            <div
                                class="bg-purple-500 text-white rounded-full w-10 h-10 flex items-center justify-center font-bold">
                                3rd</div>
                            <h3 class="font-bold text-purple-700">Epinephrine</h3>
                        </div>
                        <ul class="space-y-1 text-gray-700">
                            <li>• For refractory shock</li>
                            <li>• Start at 0.05 mcg/kg/min</li>
                            <li>• Strong inotrope/chronotrope</li>
                            <li>• Monitor for arrhythmias</li>
                        </ul>
                    </div>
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

    <!-- Slide 9: Source Control -->
    <div class="slide" id="slide9">
        <div class="container">
            <div class="header">
                <h1><i class="fas fa-tools"></i> Source Control</h1>
                <p>Eliminate the Focus of Infection</p>
            </div>
            <div class="content">
                <h2 class="section-title">Surgical and Interventional Management</h2>

                <div class="grid-2">
                    <div class="card border-l-4 border-blue-500">
                        <h3 class="font-bold text-blue-700 mb-3"><i class="fas fa-scalpel"></i> Surgical Intervention
                        </h3>
                        <ul class="space-y-2 text-gray-700">
                            <li>• Abscess drainage</li>
                            <li>• Debridement of necrotic tissue</li>
                            <li>• Appendectomy/Cholecystectomy</li>
                            <li>• Exploratory laparotomy</li>
                        </ul>
                    </div>
                    <div class="card border-l-4 border-green-500">
                        <h3 class="font-bold text-green-700 mb-3"><i class="fas fa-procedures"></i> Interventional
                            Radiology</h3>
                        <ul class="space-y-2 text-gray-700">
                            <li>• Percutaneous drainage</li>
                            <li>• Angioembolization</li>
                            <li>• Biliary drainage</li>
                            <li>• Nephrostomy placement</li>
                        </ul>
                    </div>
                </div>

                <div class="card mt-6 border-l-4 border-purple-500">
                    <h3 class="font-bold text-purple-700 mb-3"><i class="fas fa-clock"></i> Timing is Critical</h3>
                    <div class="grid grid-cols-3 gap-4 text-center">
                        <div class="bg-purple-50 p-3 rounded-lg">
                            <div class="text-2xl font-bold text-purple-600">ASAP</div>
                            <div class="text-sm text-purple-700">Do not delay drainable or removable sources</div>
                        </div>
                        <div class="bg-purple-50 p-3 rounded-lg">
                            <div class="text-2xl font-bold text-purple-600">Practical</div>
                            <div class="text-sm text-purple-700">As soon as medically and logistically feasible</div>
                        </div>
                        <div class="bg-purple-50 p-3 rounded-lg">
                            <div class="text-2xl font-bold text-purple-600">Early</div>
                            <div class="text-sm text-purple-700">Prioritize abdominal, device, and obstructive sources</div>
                        </div>
                    </div>
                </div>

                <div class="highlight-box success mt-6">
                    <p><strong>Remember:</strong> Source control is as important as antibiotics. Inadequate source
                        control leads to persistent sepsis.</p>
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

    <!-- Slide 10: Monitoring -->
    <div class="slide" id="slide10">
        <div class="container">
            <div class="header">
                <h1><i class="fas fa-chart-line"></i> Monitoring</h1>
                <p>Track Response to Therapy</p>
            </div>
            <div class="content">
                <h2 class="section-title">Clinical Parameters</h2>

                <div class="grid-2">
                    <div class="card border-l-4 border-blue-500">
                        <h3 class="font-bold text-blue-700 mb-2"><i class="fas fa-heartbeat"></i> Vital Signs</h3>
                        <ul class="space-y-1 text-gray-700 text-sm">
                            <li>• MAP ≥65 mmHg</li>
                            <li>• Heart rate &lt;100 bpm</li>
                            <li>• Respiratory rate &lt;22 /min</li>
                            <li>• Temperature normalization</li>
                        </ul>
                    </div>
                    <div class="card border-l-4 border-green-500">
                        <h3 class="font-bold text-green-700 mb-2"><i class="fas fa-flask"></i> Labs</h3>
                        <ul class="space-y-1 text-gray-700 text-sm">
                            <li>• Lactate clearance</li>
                            <li>• WBC normalization</li>
                            <li>• Platelet count</li>
                            <li>• Creatinine improvement</li>
                        </ul>
                    </div>
                </div>

                <div class="card mt-6 border-l-4 border-purple-500">
                    <h3 class="font-bold text-purple-700 mb-3"><i class="fas fa-stopwatch"></i> Reassessment Timeline
                    </h3>
                    <div class="space-y-3">
                        <div class="flex justify-between items-center p-3 bg-purple-50 rounded-lg">
                            <span class="font-medium">Every 15-30 minutes</span>
                            <span class="text-purple-700">Vital signs, mental status</span>
                        </div>
                        <div class="flex justify-between items-center p-3 bg-purple-50 rounded-lg">
                            <span class="font-medium">Every 1 hour</span>
                            <span class="text-purple-700">Lactate, urine output</span>
                        </div>
                        <div class="flex justify-between items-center p-3 bg-purple-50 rounded-lg">
                            <span class="font-medium">Every 6 hours</span>
                            <span class="text-purple-700">Full SOFA score</span>
                        </div>
                        <div class="flex justify-between items-center p-3 bg-purple-50 rounded-lg">
                            <span class="font-medium">Daily</span>
                            <span class="text-purple-700">Antibiotic review, cultures</span>
                        </div>
                    </div>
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

    <!-- Slide 11: Special Populations -->
    <div class="slide" id="slide11">
        <div class="container">
            <div class="header">
                <h1><i class="fas fa-users"></i> Special Populations</h1>
                <p>Age-Specific Considerations</p>
            </div>
            <div class="content">
                <div class="grid-2">
                    <div class="card border-l-4 border-blue-500">
                        <h3 class="font-bold text-blue-700 mb-3"><i class="fas fa-baby"></i> Pediatric Sepsis</h3>
                        <ul class="space-y-2 text-gray-700">
                            <li>• Age-adjusted vital signs</li>
                            <li>• Repeated 10-20 mL/kg isotonic boluses with reassessment after each aliquot</li>
                            <li>• Earlier vasoactive support if shock persists or fluid overload is a concern</li>
                            <li>• Consider congenital heart disease</li>
                        </ul>
                    </div>
                    <div class="card border-l-4 border-green-500">
                        <h3 class="font-bold text-green-700 mb-3"><i class="fas fa-user-plus"></i> Elderly Patients</h3>
                        <ul class="space-y-2 text-gray-700">
                            <li>• Atypical presentations</li>
                            <li>• Multiple comorbidities</li>
                            <li>• Polypharmacy considerations</li>
                            <li>• Frailty assessment</li>
                        </ul>
                    </div>
                </div>

                <div class="card mt-6 border-l-4 border-purple-500">
                    <h3 class="font-bold text-purple-700 mb-3"><i class="fas fa-shield-alt"></i> Immunocompromised</h3>
                    <div class="grid grid-cols-2 gap-4">
                        <div class="bg-purple-50 p-3 rounded-lg">
                            <h4 class="font-bold text-purple-800 mb-1">Cancer Patients</h4>
                            <ul class="text-sm text-purple-700 space-y-1">
                                <li>• Neutropenic precautions</li>
                                <li>• Fungal coverage</li>
                                <li>• Viral infections</li>
                            </ul>
                        </div>
                        <div class="bg-purple-50 p-3 rounded-lg">
                            <h4 class="font-bold text-purple-800 mb-1">HIV Patients</h4>
                            <ul class="text-sm text-purple-700 space-y-1">
                                <li>• CD4 count consideration</li>
                                <li>• Opportunistic infections</li>
                                <li>• Drug interactions</li>
                            </ul>
                        </div>
                    </div>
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

    <!-- Slide 12: Complications -->
    <div class="slide" id="slide12">
        <div class="container">
            <div class="header">
                <h1><i class="fas fa-exclamation-triangle"></i> Complications</h1>
                <p>Recognition and Management</p>
            </div>
            <div class="content">
                <h2 class="section-title">Organ Dysfunction</h2>

                <div class="grid-2">
                    <div class="card border-l-4 border-red-500">
                        <h3 class="font-bold text-red-700 mb-2"><i class="fas fa-lungs"></i> ARDS</h3>
                        <ul class="space-y-1 text-gray-700 text-sm">
                            <li>• PaO2/FiO2 &lt;300</li>
                            <li>• Bilateral infiltrates</li>
                            <li>• Low tidal volume ventilation</li>
                            <li>• Conservative fluids</li>
                        </ul>
                    </div>
                    <div class="card border-l-4 border-blue-500">
                        <h3 class="font-bold text-blue-700 mb-2"><i class="fas fa-kidneys"></i> AKI</h3>
                        <ul class="space-y-1 text-gray-700 text-sm">
                            <li>• Creatinine rise</li>
                            <li>• Oliguria &lt;0.5 mL/kg/hr</li>
                            <li>• Avoid nephrotoxins</li>
                            <li>• Consider RRT early</li>
                        </ul>
                    </div>
                </div>

                <div class="card mt-6 border-l-4 border-purple-500">
                    <h3 class="font-bold text-purple-700 mb-3"><i class="fas fa-brain"></i> Neurological</h3>
                    <div class="grid grid-cols-2 gap-4">
                        <div class="bg-purple-50 p-3 rounded-lg">
                            <h4 class="font-bold text-purple-800 mb-1">Delirium</h4>
                            <ul class="text-sm text-purple-700 space-y-1">
                                <li>• CAM-ICU assessment</li>
                                <li>• Minimize sedation</li>
                                <li>• Reorient frequently</li>
                            </ul>
                        </div>
                        <div class="bg-purple-50 p-3 rounded-lg">
                            <h4 class="font-bold text-purple-800 mb-1">Critical Illness Neuropathy</h4>
                            <ul class="text-sm text-purple-700 space-y-1">
                                <li>• Prolonged weakness</li>
                                <li>• EMG/NCS testing</li>
                                <li>• Physical therapy</li>
                            </ul>
                        </div>
                    </div>
                </div>

                <div class="highlight-box danger mt-6">
                    <p><strong>Prognosis:</strong> Multiple organ failure significantly increases mortality. Early
                        recognition and aggressive management improve outcomes.</p>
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

    <!-- Slide 13: Prognosis & Outcomes -->
    <div class="slide" id="slide13">
        <div class="container">
            <div class="header">
                <h1><i class="fas fa-chart-line"></i> Prognosis & Outcomes</h1>
                <p>Understanding Sepsis Survival</p>
            </div>
            <div class="content">
                <h2 class="section-title">Mortality & Survival Factors</h2>

                <div class="grid-2">
                    <div class="card border-l-4 border-red-500">
                        <h3 class="font-bold text-red-700 mb-3"><i class="fas fa-skull-crossbones"></i> Mortality Rates
                        </h3>
                        <ul class="space-y-2 text-gray-700">
                            <li>• <strong>Sepsis with organ dysfunction:</strong> meaningful in-hospital mortality</li>
                            <li>• <strong>Septic shock:</strong> highest mortality burden</li>
                            <li>• More organ failures correlate with worse outcomes</li>
                            <li>• Delays in recognition, antimicrobials, and source control worsen survival</li>
                        </ul>
                    </div>
                    <div class="card border-l-4 border-green-500">
                        <h3 class="font-bold text-green-700 mb-3"><i class="fas fa-heartbeat"></i> Favorable Prognostic
                            Factors</h3>
                        <ul class="space-y-2 text-gray-700">
                            <li>• Early recognition and treatment</li>
                            <li>• Lactate clearance >10% in 6 hours</li>
                            <li>• Single organ dysfunction</li>
                            <li>• Younger age, fewer comorbidities</li>
                        </ul>
                    </div>
                </div>

                <div class="card mt-6 border-l-4 border-blue-500">
                    <h3 class="font-bold text-blue-700 mb-3"><i class="fas fa-hospital-user"></i> Post-Sepsis Syndrome
                    </h3>
                    <div class="grid grid-cols-3 gap-4">
                        <div class="bg-blue-50 p-3 rounded-lg">
                            <h4 class="font-bold text-blue-800 mb-1">Physical</h4>
                            <ul class="text-sm text-blue-700 space-y-1">
                                <li>• Muscle weakness</li>
                                <li>• Fatigue</li>
                                <li>• Breathlessness</li>
                            </ul>
                        </div>
                        <div class="bg-blue-50 p-3 rounded-lg">
                            <h4 class="font-bold text-blue-800 mb-1">Cognitive</h4>
                            <ul class="text-sm text-blue-700 space-y-1">
                                <li>• Memory problems</li>
                                <li>• Poor concentration</li>
                                <li>• Difficulty processing</li>
                            </ul>
                        </div>
                        <div class="bg-blue-50 p-3 rounded-lg">
                            <h4 class="font-bold text-blue-800 mb-1">Psychological</h4>
                            <ul class="text-sm text-blue-700 space-y-1">
                                <li>• PTSD symptoms</li>
                                <li>• Anxiety/Depression</li>
                                <li>• Sleep disturbances</li>
                            </ul>
                        </div>
                    </div>
                </div>

                <div class="highlight-box success mt-6">
                    <p><strong>Key Point:</strong> 30-day readmission rates for sepsis survivors are 20-25%. Long-term
                        follow-up and rehabilitation are essential for optimal recovery.</p>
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

    <!-- Slide 14: Summary -->
    <div class="slide" id="slide14">
        <div class="container">
            <div class="header">
                <h1><i class="fas fa-clipboard-list"></i> Summary</h1>
                <p>Key Takeaways</p>
            </div>
            <div class="content">
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div class="bg-gradient-to-r from-red-50 to-pink-50 p-6 rounded-xl border-l-4 border-red-400">
                        <div class="flex items-center gap-4 mb-3">
                            <div
                                class="bg-red-500 text-white rounded-full w-12 h-12 flex items-center justify-center font-bold text-lg shadow-lg">
                                1
                            </div>
                            <div>
                                <h4 class="font-bold text-red-800">Rapid Recognition</h4>
                                <p class="text-sm text-red-700">Use NEWS2 or similar screening workflows, and do not
                                    rely on qSOFA alone; combine bedside scores with clinical suspicion, lactate, and
                                    serial reassessment.</p>
                            </div>
                        </div>
                        <div class="w-full bg-red-200 rounded-full h-2">
                            <div class="bg-red-500 h-2 rounded-full w-5/6"></div>
                        </div>
                    </div>

                    <div class="bg-gradient-to-r from-blue-50 to-indigo-50 p-6 rounded-xl border-l-4 border-blue-400">
                        <div class="flex items-center gap-4 mb-3">
                            <div
                                class="bg-blue-500 text-white rounded-full w-12 h-12 flex items-center justify-center font-bold text-lg shadow-lg">
                                2
                            </div>
                            <div>
                                <h4 class="font-bold text-blue-800">Hour-1 Bundle</h4>
                                <p class="text-sm text-blue-700">Treat shock or definite sepsis immediately; possible
                                    sepsis without shock gets rapid evaluation and treatment within 3 hours if concern
                                    persists.</p>
                            </div>
                        </div>
                        <div class="w-full bg-blue-200 rounded-full h-2">
                            <div class="bg-blue-500 h-2 rounded-full w-5/6"></div>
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
                                <h4 class="font-bold text-green-800">Fluids & Vasopressors</h4>
                                <p class="text-sm text-green-700">30 mL/kg fluids, norepinephrine first-line for shock.
                                </p>
                            </div>
                        </div>
                        <div class="w-full bg-green-200 rounded-full h-2">
                            <div class="bg-green-500 h-2 rounded-full w-4/5"></div>
                        </div>
                    </div>

                    <div
                        class="bg-gradient-to-r from-purple-50 to-violet-50 p-6 rounded-xl border-l-4 border-purple-400">
                        <div class="flex items-center gap-4 mb-3">
                            <div
                                class="bg-purple-500 text-white rounded-full w-12 h-12 flex items-center justify-center font-bold text-lg shadow-lg">
                                4
                            </div>
                            <div>
                                <h4 class="font-bold text-purple-800">Source Control</h4>
                                <p class="text-sm text-purple-700">Eliminate infection source surgically/IR as needed.
                                </p>
                            </div>
                        </div>
                        <div class="w-full bg-purple-200 rounded-full h-2">
                            <div class="bg-purple-500 h-2 rounded-full w-4/5"></div>
                        </div>
                    </div>
                </div>

                <div class="nav-buttons">
                    <button class="btn btn-secondary" data-on-click="prevSlide()"><i class="fas fa-arrow-left"></i>
                        Previous</button>
                    <button class="btn btn-primary" data-on-click="nextSlide()">Continue <i class="fas fa-arrow-right"></i></button>
                </div>
            </div>
        </div>
    </div>

        <!-- Slide 14.1: SOFA Score Deep Dive -->
    <div class="slide" id="slide15">
        <div class="container">
            <div class="header">
                <h1><i class="fas fa-list-ol"></i> SOFA Score</h1>
                <p>Sequential Organ Failure Assessment</p>
            </div>
            <div class="content">
                <h2 class="section-title">Comprehensive Organ Assessment</h2>
                <div class="card mb-6 border-l-4 border-blue-500">
                    <p class="text-gray-700">The SOFA score evaluates 6 organ systems. An acute change of ≥2 points indicates organ dysfunction.</p>
                </div>
                <div class="grid-3">
                    <div class="card bg-gray-50">
                        <h4 class="font-bold text-blue-700">Respiration</h4>
                        <p class="text-sm text-gray-600">PaO2/FiO2 ratio<br>(with or without respiratory support)</p>
                    </div>
                    <div class="card bg-gray-50">
                        <h4 class="font-bold text-red-700">Coagulation</h4>
                        <p class="text-sm text-gray-600">Platelet count decline</p>
                    </div>
                    <div class="card bg-gray-50">
                        <h4 class="font-bold text-yellow-700">Liver</h4>
                        <p class="text-sm text-gray-600">Bilirubin elevation</p>
                    </div>
                    <div class="card bg-gray-50">
                        <h4 class="font-bold text-purple-700">Cardiovascular</h4>
                        <p class="text-sm text-gray-600">Hypotension / Vasopressor requirement</p>
                    </div>
                    <div class="card bg-gray-50">
                        <h4 class="font-bold text-green-700">CNS</h4>
                        <p class="text-sm text-gray-600">Glasgow Coma Scale (GCS) deterioration</p>
                    </div>
                    <div class="card bg-gray-50">
                        <h4 class="font-bold text-indigo-700">Renal</h4>
                        <p class="text-sm text-gray-600">Creatinine level & Urine output</p>
                    </div>
                </div>
                <div class="nav-buttons">
                    <button class="btn btn-secondary" data-on-click="prevSlide()"><i class="fas fa-arrow-left"></i> Previous</button>
                    <button class="btn btn-primary" data-on-click="nextSlide()">Continue <i class="fas fa-arrow-right"></i></button>
                </div>
            </div>
        </div>
    </div>

    <!-- Slide 14.2: Resuscitation Goals -->
    <div class="slide" id="slide16">
        <div class="container">
            <div class="header">
                <h1><i class="fas fa-bullseye"></i> Resuscitation Goals</h1>
                <p>Targets for Therapy</p>
            </div>
            <div class="content">
                <h2 class="section-title">Hemodynamic Optimization</h2>
                <div class="highlight-box success mb-6">
                    <p><strong>Primary Goal:</strong> Restore tissue perfusion and normalize cellular metabolism.</p>
                </div>
                <div class="grid-2">
                    <div class="card border-l-4 border-green-500">
                        <h3 class="font-bold text-green-700 mb-2">Macro-hemodynamics</h3>
                        <ul class="space-y-2 text-gray-700 text-sm">
                            <li>• MAP ≥ 65 mmHg</li>
                            <li>• Urine Output ≥ 0.5 mL/kg/hr</li>
                            <li>• Improving mental status and perfusion</li>
                            <li>• Vasopressor needs stabilizing or decreasing</li>
                        </ul>
                    </div>
                    <div class="card border-l-4 border-blue-500">
                        <h3 class="font-bold text-blue-700 mb-2">Micro-hemodynamics & Perfusion</h3>
                        <ul class="space-y-2 text-gray-700 text-sm">
                            <li>• Down-trending lactate</li>
                            <li>• Improving capillary refill and skin perfusion</li>
                            <li>• Dynamic fluid responsiveness when reassessing volume</li>
                            <li>• Capillary refill time ≤ 3 seconds</li>
                            <li>• Improving base deficit and acid-base status</li>
                        </ul>
                    </div>
                </div>
                <div class="nav-buttons">
                    <button class="btn btn-secondary" data-on-click="prevSlide()"><i class="fas fa-arrow-left"></i> Previous</button>
                    <button class="btn btn-primary" data-on-click="nextSlide()">Continue <i class="fas fa-arrow-right"></i></button>
                </div>
            </div>
        </div>
    </div>

    <!-- Slide 14.3: Adjunctive Therapies: Corticosteroids -->
    <div class="slide" id="slide17">
        <div class="container">
            <div class="header">
                <h1><i class="fas fa-capsules"></i> Corticosteroids</h1>
                <p>Role in Septic Shock</p>
            </div>
            <div class="content">
                <h2 class="section-title">Hydrocortisone in Sepsis</h2>
                <div class="highlight-box warning mb-6">
                    <p><strong>Indication:</strong> Consider hydrocortisone in adult septic shock with persistent
                        vasopressor dependence despite adequate fluids and ongoing vasopressor support.</p>
                </div>
                <div class="card">
                    <h3 class="font-bold text-gray-800 mb-2">Dosing & Administration</h3>
                    <ul class="space-y-2 text-gray-700 text-sm">
                        <li>• <strong>Drug:</strong> Hydrocortisone (Provides both glucocorticoid and mineralocorticoid effects)</li>
                        <li>• <strong>Dose:</strong> 200 mg per day</li>
                        <li>• <strong>Regimen:</strong> 50 mg IV every 6 hours OR as a continuous infusion</li>
                        <li>• <strong>Duration:</strong> Taper when vasopressors are discontinued</li>
                    </ul>
                </div>
                <div class="card bg-gray-50 border-l-4 border-purple-500 mt-4">
                    <p class="text-sm text-gray-700"><strong>Clinical Note:</strong> Steroids do not consistently
                        improve overall mortality, but they can shorten time to shock reversal in patients with
                        vasopressor-dependent septic shock.</p>
                </div>
                <div class="nav-buttons">
                    <button class="btn btn-secondary" data-on-click="prevSlide()"><i class="fas fa-arrow-left"></i> Previous</button>
                    <button class="btn btn-primary" data-on-click="nextSlide()">Continue <i class="fas fa-arrow-right"></i></button>
                </div>
            </div>
        </div>
    </div>

    <!-- Slide 14.4: Blood Products and Glycemic Control -->
    <div class="slide" id="slide18">
        <div class="container">
            <div class="header">
                <h1><i class="fas fa-tint"></i> Blood & Glucose</h1>
                <p>Systemic Support Interventions</p>
            </div>
            <div class="content">
                <div class="grid-2">
                    <div class="card border-l-4 border-red-500">
                        <h3 class="font-bold text-red-700 mb-2"><i class="fas fa-vial"></i> Blood Product Transfusion</h3>
                        <ul class="space-y-2 text-gray-700 text-sm">
                            <li>• <strong>PRBCs:</strong> Transfuse when Hemoglobin &lt; 7.0 g/dL</li>
                            <li>• Target Hb 7-9 g/dL in absence of myocardial ischemia or acute hemorrhage</li>
                            <li>• <strong>Platelets:</strong> Transfuse prophylactic if PLT &lt; 10,000/mm³</li>
                            <li>• Transfuse if PLT &lt; 20,000/mm³ with bleeding risk</li>
                            <li>• FFP: Only for concurrent bleeding or planned procedures</li>
                        </ul>
                    </div>
                    <div class="card border-l-4 border-yellow-500">
                        <h3 class="font-bold text-yellow-700 mb-2"><i class="fas fa-cubes"></i> Glycemic Control</h3>
                        <ul class="space-y-2 text-gray-700 text-sm">
                            <li>• Target Glucose: <strong>144 - 180 mg/dL</strong> (8-10 mmol/L)</li>
                            <li>• Avoid strict control (target 80-110 mg/dL) as it increases risk of severe hypoglycemia and mortality</li>
                            <li>• Initiate insulin protocol when 2 consecutive readings are > 180 mg/dL</li>
                            <li>• Monitor glucose every 1-2 hours initially</li>
                        </ul>
                    </div>
                </div>
                <div class="nav-buttons">
                    <button class="btn btn-secondary" data-on-click="prevSlide()"><i class="fas fa-arrow-left"></i> Previous</button>
                    <button class="btn btn-primary" data-on-click="nextSlide()">Continue <i class="fas fa-arrow-right"></i></button>
                </div>
            </div>
        </div>
    </div>

    <!-- Slide 14.5: Antibiotic Stewardship -->
    <div class="slide" id="slide19">
        <div class="container">
            <div class="header">
                <h1><i class="fas fa-shield-virus"></i> Stewardship</h1>
                <p>Antibiotic Optimization</p>
            </div>
            <div class="content">
                <h2 class="section-title">De-escalation Strategies</h2>
                <div class="card mb-6 border-l-4 border-green-500">
                    <p class="text-gray-700">Broad-spectrum antibiotics save lives initially, but prolonged use leads to resistance, C. difficile, and toxicity.</p>
                </div>
                <div class="grid-2">
                    <div class="card">
                        <h4 class="font-bold text-gray-800 mb-2">Daily Review</h4>
                        <ul class="space-y-1 text-sm text-gray-600">
                            <li>• Review cultures daily</li>
                            <li>• Narrow spectrum once pathogen & sensitivities are known</li>
                            <li>• Discontinue double gram-negative coverage once sensitivities allow</li>
                        </ul>
                    </div>
                    <div class="card">
                        <h4 class="font-bold text-gray-800 mb-2">Procalcitonin (PCT)</h4>
                        <ul class="space-y-1 text-sm text-gray-600">
                            <li>• Use PCT to guide <strong>duration</strong> (not initiation)</li>
                            <li>• Use alongside clinical evaluation and source control status</li>
                            <li>• Can help support earlier discontinuation when recovery is clear</li>
                        </ul>
                    </div>
                </div>
                <div class="nav-buttons">
                    <button class="btn btn-secondary" data-on-click="prevSlide()"><i class="fas fa-arrow-left"></i> Previous</button>
                    <button class="btn btn-primary" data-on-click="nextSlide()">Continue <i class="fas fa-arrow-right"></i></button>
                </div>
            </div>
        </div>
    </div>

    <!-- Slide 14.6: Review of Special Populations: Pregnancy -->
    <div class="slide" id="slide20">
        <div class="container">
            <div class="header">
                <h1><i class="fas fa-baby"></i> Maternal Sepsis</h1>
                <p>Sepsis in Pregnancy</p>
            </div>
            <div class="content">
                <h2 class="section-title">Obstetric Considerations</h2>
                <div class="highlight-box danger mb-6">
                    <p><strong>Warning:</strong> Normal physiologic changes of pregnancy (elevated HR, lower BP, increased WBC) can mask early signs of sepsis.</p>
                </div>
                <div class="grid-2">
                    <div class="card border-l-4 border-pink-500">
                        <h3 class="font-bold text-pink-700 mb-2">Maternal Factors</h3>
                        <ul class="space-y-2 text-gray-700 text-sm">
                            <li>• Increased fluid requirements (monitor for pulmonary edema)</li>
                            <li>• Left lateral decubitus positioning to avoid IVC compression</li>
                            <li>• Consider unique sources: Chorioamnionitis, Endometritis, Pyelonephritis</li>
                        </ul>
                    </div>
                    <div class="card border-l-4 border-teal-500">
                        <h3 class="font-bold text-teal-700 mb-2">Fetal Monitoring</h3>
                        <ul class="space-y-2 text-gray-700 text-sm">
                            <li>• Continuous CTG monitoring if viable</li>
                            <li>• Fetal tachycardia often precedes maternal clinical signs</li>
                            <li>• Optimize maternal oxygenation (aim SpO2 > 94%) to ensure placental perfusion</li>
                            <li>• Prompt delivery may be required for definitive source control</li>
                        </ul>
                    </div>
                </div>
                <div class="nav-buttons">
                    <button class="btn btn-secondary" data-on-click="prevSlide()"><i class="fas fa-arrow-left"></i> Previous</button>
                    <!-- NEXT button points to Quiz (was Slide 15, will be Slide 21) -->
                    <button class="btn btn-primary" data-on-click="showSlide(21)">Take Quiz <i class="fas fa-question-circle"></i></button>
                </div>
            </div>
        </div>
    </div>

    <!-- Slide 21: Quiz Question 1 -->
    <div class="slide" id="slide21">
        <div class="container">
            <div class="header">
                <h1>Question 1 of 5</h1>
                <p>Rapid Recognition</p>
            </div>
            <div class="content">
                <h2 class="section-title">Which of the following is a component of the qSOFA score?</h2>
                <div class="quiz-option" data-on-click="selectQuizAnswer(this, 0, 1)">
                    <span class="font-bold mr-3">A.</span> Temperature > 38°C
                </div>
                <div class="quiz-option" data-on-click="selectQuizAnswer(this, 1, 1)">
                    <span class="font-bold mr-3">B.</span> WBC > 12,000/mm³
                </div>
                <div class="quiz-option" data-on-click="selectQuizAnswer(this, 2, 1)">
                    <span class="font-bold mr-3">C.</span> Respiratory Rate ≥ 22/min
                </div>
                <div class="quiz-option" data-on-click="selectQuizAnswer(this, 3, 1)">
                    <span class="font-bold mr-3">D.</span> Heart Rate > 90/min
                </div>

                <div id="quizExplanation1" class="quiz-explanation" style="display: none;">
                    <h4>Correct! Respiratory Rate ≥ 22/min</h4>
                    <p>Correct. The qSOFA criteria are: Respiratory Rate ≥ 22/min, Altered Mental Status, and Systolic
                        BP ≤ 100 mmHg.</p>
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

    <!-- Slide 22: Quiz Question 2 -->
    <div class="slide" id="slide22">
        <div class="container">
            <div class="header">
                <h1>Question 2 of 5</h1>
                <p>Fluid Resuscitation</p>
            </div>
            <div class="content">
                <h2 class="section-title">What is the recommended initial fluid resuscitation volume for sepsis-induced
                    hypoperfusion?</h2>
                <div class="quiz-option" data-on-click="selectQuizAnswer(this, 0, 2)">
                    <span class="font-bold mr-3">A.</span> 10 mL/kg
                </div>
                <div class="quiz-option" data-on-click="selectQuizAnswer(this, 1, 2)">
                    <span class="font-bold mr-3">B.</span> 20 mL/kg
                </div>
                <div class="quiz-option" data-on-click="selectQuizAnswer(this, 2, 2)">
                    <span class="font-bold mr-3">C.</span> 30 mL/kg
                </div>
                <div class="quiz-option" data-on-click="selectQuizAnswer(this, 3, 2)">
                    <span class="font-bold mr-3">D.</span> 50 mL/kg
                </div>

                <div id="quizExplanation2" class="quiz-explanation" style="display: none;">
                    <h4>Correct! 30 mL/kg</h4>
                    <p>Correct. The Surviving Sepsis Campaign guidelines recommend an initial fluid bolus of 30 mL/kg of
                        IV crystalloid within the first 3 hours for septic shock or sepsis-induced hypoperfusion.
                        Balanced crystalloids are preferred when available.</p>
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

    <!-- Slide 23: Quiz Question 3 -->
    <div class="slide" id="slide23">
        <div class="container">
            <div class="header">
                <h1>Question 3 of 5</h1>
                <p>Diagnosis</p>
            </div>
            <div class="content">
                <h2 class="section-title">A 65-year-old patient arrives with confusion, tachycardia, and hypotension.
                    Lactate is 4.2 mmol/L. What is the most likely diagnosis?</h2>
                <div class="quiz-option" data-on-click="selectQuizAnswer(this, 0, 3)">
                    <span class="font-bold mr-3">A.</span> Sepsis
                </div>
                <div class="quiz-option" data-on-click="selectQuizAnswer(this, 1, 3)">
                    <span class="font-bold mr-3">B.</span> Acute Coronary Syndrome
                </div>
                <div class="quiz-option" data-on-click="selectQuizAnswer(this, 2, 3)">
                    <span class="font-bold mr-3">C.</span> Hypovolemic Shock
                </div>
                <div class="quiz-option" data-on-click="selectQuizAnswer(this, 3, 3)">
                    <span class="font-bold mr-3">D.</span> Diabetic Ketoacidosis
                </div>

                <div id="quizExplanation3" class="quiz-explanation" style="display: none;">
                    <h4>Correct! Sepsis</h4>
                    <p>Correct. Sepsis is characterized by infection with organ dysfunction. Confusion, tachycardia,
                        hypotension, and elevated lactate are classic signs.</p>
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

    <!-- Slide 24: Quiz Question 4 -->
    <div class="slide" id="slide24">
        <div class="container">
            <div class="header">
                <h1>Question 4 of 5</h1>
                <p>Management Timing</p>
            </div>
            <div class="content">
                <h2 class="section-title">For a patient with probable or definite sepsis or septic shock, broad-spectrum
                    antimicrobials should ideally be administered within how many minutes of recognition?</h2>
                <div class="quiz-option" data-on-click="selectQuizAnswer(this, 0, 4)">
                    <span class="font-bold mr-3">A.</span> 15 minutes
                </div>
                <div class="quiz-option" data-on-click="selectQuizAnswer(this, 1, 4)">
                    <span class="font-bold mr-3">B.</span> 60 minutes
                </div>
                <div class="quiz-option" data-on-click="selectQuizAnswer(this, 2, 4)">
                    <span class="font-bold mr-3">C.</span> 120 minutes
                </div>
                <div class="quiz-option" data-on-click="selectQuizAnswer(this, 3, 4)">
                    <span class="font-bold mr-3">D.</span> 240 minutes
                </div>

                <div id="quizExplanation4" class="quiz-explanation" style="display: none;">
                    <h4>Correct! 60 minutes</h4>
                    <p>Correct. For septic shock and probable or definite sepsis, antimicrobials should be started
                        immediately, ideally within 1 hour. The 3-hour window applies to selected patients with only
                        possible sepsis and no shock after rapid evaluation.</p>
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

    <!-- Slide 25: Quiz Question 5 -->
    <div class="slide" id="slide25">
        <div class="container">
            <div class="header">
                <h1>Question 5 of 5</h1>
                <p>Septic Shock</p>
            </div>
            <div class="content">
                <h2 class="section-title">A patient in septic shock has MAP of 50 mmHg despite 2L crystalloid. What is
                    the first-line vasopressor?</h2>
                <div class="quiz-option" data-on-click="selectQuizAnswer(this, 0, 5)">
                    <span class="font-bold mr-3">A.</span> Dopamine
                </div>
                <div class="quiz-option" data-on-click="selectQuizAnswer(this, 1, 5)">
                    <span class="font-bold mr-3">B.</span> Epinephrine
                </div>
                <div class="quiz-option" data-on-click="selectQuizAnswer(this, 2, 5)">
                    <span class="font-bold mr-3">C.</span> Norepinephrine
                </div>
                <div class="quiz-option" data-on-click="selectQuizAnswer(this, 3, 5)">
                    <span class="font-bold mr-3">D.</span> Phenylephrine
                </div>

                <div id="quizExplanation5" class="quiz-explanation" style="display: none;">
                    <h4>Correct! Norepinephrine</h4>
                    <p>Correct. Norepinephrine is the first-line vasopressor for septic shock to maintain MAP ≥65 mmHg.
                    </p>
                </div>

                <div class="nav-buttons">
                    <button class="btn btn-secondary" data-on-click="prevSlide()"><i class="fas fa-arrow-left"></i>
                        Previous</button>
                    <button class="btn" id="nextBtn5" data-on-click="showSlide(26)" style="display: none;">Complete Course <i
                            class="fas fa-trophy"></i></button>
                </div>
            </div>
        </div>
    </div>

    <!-- Slide 26: Completion -->
    <div class="slide" id="slide26">
        <div class="container">
            <div class="header">
                <h1>Course Completed!</h1>
                <p>Acute Sepsis Management - References & Final Assessment</p>
            </div>
            <div class="content">
                <h2 class="section-title">Key Guidelines and Studies</h2>
                <div class="grid grid-cols-2 gap-6 mb-8">
                    <div class="bg-blue-50 p-4 rounded-lg">
                        <h4 class="font-bold text-blue-800">Surviving Sepsis Campaign 2026</h4>
                        <ul class="space-y-1 text-sm">
                            <li>• Surviving Sepsis Campaign: International Guidelines for Management of Sepsis and Septic Shock 2026</li>
                            <li>• Early recognition, antimicrobials within 1 hour, 30 mL/kg fluids</li>
                            <li>• Norepinephrine as first-line vasopressor, dynamic reassessment</li>
                        </ul>
                    </div>
                    <div class="bg-green-50 p-4 rounded-lg">
                        <h4 class="font-bold text-green-800">Sepsis-3 / SOFA Framework</h4>
                        <ul class="space-y-1 text-sm">
                            <li>• Organ dysfunction assessment</li>
                            <li>• qSOFA as risk stratification, not a sole screening tool</li>
                            <li>• NEWS2 as an early-warning screening aid</li>
                            <li>• 2021 guideline paper remains the current full adult reference text</li>
                        </ul>
                    </div>
                </div>

                <div class="text-center">
                    <div class="bg-green-50 p-8 rounded-lg mb-6">
                        <i class="fas fa-trophy text-6xl text-green-600 mb-4"></i>
                        <h2 class="text-2xl font-bold text-green-800 mb-2">Congratulations!</h2>
                        <p class="text-lg text-green-700">You have successfully completed the Acute Sepsis Management
                            course.</p>
                    </div>
                    <button class="btn" data-on-click="handleCourseCompletion()">Complete Course</button>
                </div>
                <div class="text-center mt-8 text-sm text-gray-500">
                    <p>This course reflects the Surviving Sepsis Campaign 2026 International Guidelines and current emergency medicine best practices as of 2026.</p>
                </div>
                                <div class="card mt-4">
                    <h4 class="font-bold mb-3"><i class="fas fa-diagram-project"></i> Clinical algorithm table</h4>
                    <table style="width:100%; border-collapse: collapse;">
                        <tbody>
                            <tr>
                                <td style="padding:0.75rem; border-bottom:1px solid #e5e7eb; width:34%;"><strong>Suspected sepsis with organ dysfunction</strong></td>
                                <td style="padding:0.75rem; border-bottom:1px solid #e5e7eb;">Obtain cultures promptly but do not delay antibiotics</td>
                            </tr>
                            <tr>
                                <td style="padding:0.75rem; border-bottom:1px solid #e5e7eb; width:34%;"><strong>Hypotension or lactate elevation</strong></td>
                                <td style="padding:0.75rem; border-bottom:1px solid #e5e7eb;">Start fluids and reassess for vasopressors early</td>
                            </tr>
                            <tr>
                                <td style="padding:0.75rem; border-bottom:1px solid #e5e7eb; width:34%;"><strong>Persistent instability</strong></td>
                                <td style="padding:0.75rem; border-bottom:1px solid #e5e7eb;">Search aggressively for source control and perfusion failure</td>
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

    <!-- Fixed Buttons -->

    <script nonce="<?php echo $cspNonce; ?>">
        let currentSlide = 1;
        const totalSlides = 26;

        function selectQuizAnswer(element, selectedIndex, questionNumber) {
            const options = element.parentNode.querySelectorAll('.quiz-option');
            const correctAnswers = [2, 2, 0, 1, 2]; // Correct answers (0-indexed): C, C, A, B, C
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
            alert('© 2026 Emergency Medicine Education Platform\n\nAll content is for educational purposes only and is not intended as medical advice.\n\nCreated by AAliMD 🇸🇦\n\nReferences and guidelines cited are current as of 2026 (Surviving Sepsis Campaign 2026).');
        }

        function handleCourseCompletion() {
            // Get course ID from PHP variable
            let courseId = <?php echo (int) ($course_id ?? 0); ?>;
            const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content');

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

            // Use the standardized completion function
            if (typeof window.markCourseAsCompleted === 'function') {
                window.markCourseAsCompleted(courseId, csrfToken);
            } else {
                alert('Course completion system unavailable. Please contact support.');
            }
        }

        // Navigation functions
        function showSlide(slideNumber) {
            // First hide all slides completely
            document.querySelectorAll('.slide').forEach(slide => {
                slide.classList.remove('active');
                slide.style.display = 'none';
            });

            // Then show the target slide
            const newSlide = document.getElementById(`slide${slideNumber}`);
            if (newSlide) {
                newSlide.classList.add('active');
                newSlide.style.display = 'flex';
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

        function updateProgress() {
            const progressFill = document.querySelector('.progress-fill');
            if (progressFill) {
                const percentage = ((currentSlide - 1) / (totalSlides - 1)) * 100;
                progressFill.style.width = `${percentage}%`;
            }
        }

        document.addEventListener('DOMContentLoaded', () => {
            showSlide(1);
        });

        document.addEventListener('keydown', function (e) {
            if (e.target.tagName === 'INPUT' || e.target.tagName === 'TEXTAREA' || e.target.isContentEditable) {
                return;
            }
            if (e.key === 'ArrowRight' || e.key === 'ArrowDown') {
                e.preventDefault();
                nextSlide();
            } else if (e.key === 'ArrowLeft' || e.key === 'ArrowUp') {
                e.preventDefault();
                prevSlide();
            } else if (e.key === 'Home') {
                e.preventDefault();
                showSlide(1);
            } else if (e.key === 'End') {
                e.preventDefault();
                showSlide(totalSlides);
            }
        });
    

</script>
</body>

</html>
