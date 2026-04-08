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
$courseTitle = 'Essential Chest Pain Evaluation';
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
    <!-- Font Awesome for icons -->
    <!-- Font Awesome 6.5.1 -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <!-- Google Fonts: Inter -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <!-- Using local production-ready Tailwind CSS -->
    <link rel="stylesheet" href="../../css/tailwind.min.css">
    <script nonce="<?php echo $cspNonce; ?>" src="../../assets/script.js?v=2.4"></script>
    <style>
        /* CSS Custom Properties for theming */
        :root {
            --primary: #e11d48;
            /* Bright Rose/Pink for Chest Pain theme */
            --secondary: #f43f5e;
            --success: #22c55e;
            --warning: #f59e0b;
            --info: #06b6d4;
            --light: #fefefe;
            --dark: #0f172a;
            --accent: #a855f7;
            --course-id:
                <?php echo (int) ($course_id ?? 0); ?>
            ;
        }

        /* Dark Mode Colors */
        .dark-mode {
            --light: #1e293b;
            --dark: #f8fafc;
        }

        .dark-mode .container {
            background-color: #1e293b;
            color: #f8fafc;
        }

        .dark-mode .slide {
            background-color: #0f172a;
        }

        .dark-mode .header {
            background: linear-gradient(135deg, #0f172a, #881337);
        }

        .dark-mode h1,
        .dark-mode h2,
        .dark-mode h3,
        .dark-mode h4,
        .dark-mode h5,
        .dark-mode p {
            color: #f8fafc !important;
        }

        .dark-mode .icon-card,
        .dark-mode .quiz-option {
            background-color: #334155;
            border-color: #475569;
            color: #f8fafc;
        }

        .dark-mode .text-gray-600,
        .dark-mode .text-gray-700,
        .dark-mode .text-gray-800,
        .dark-mode .text-gray-500 {
            color: #cbd5e1 !important;
        }

        .dark-mode .bg-blue-50,
        .dark-mode .bg-green-50,
        .dark-mode .bg-yellow-50,
        .dark-mode .bg-red-50,
        .dark-mode .bg-orange-50,
        .dark-mode .bg-purple-50,
        .dark-mode .bg-pink-50,
        .dark-mode .bg-teal-50,
        .dark-mode .bg-gray-50,
        .dark-mode .bg-indigo-50,
        .dark-mode .bg-gray-100,
        .dark-mode .highlight-box,
        .dark-mode .quiz-explanation,
        .dark-mode .bg-green-100,
        .dark-mode .bg-red-100 {
            background-color: #334155 !important;
            border-color: #475569 !important;
            color: #f8fafc !important;
        }

        /* Specific Fix for white backgrounds */
        .dark-mode .bg-white {
            background-color: #1e293b !important;
            color: #f8fafc !important;
            border: 1px solid #475569;
        }

        /* Quiz Option States in Dark Mode */
        .dark-mode .quiz-option:hover {
            background-color: #475569 !important;
        }

        .dark-mode .quiz-option.selected {
            background-color: #3b82f6 !important;
            border-color: #60a5fa !important;
            color: #ffffff !important;
        }

        .dark-mode .quiz-option.correct {
            background-color: #166534 !important;
            border-color: #22c55e !important;
            color: #ffffff !important;
        }

        .dark-mode .quiz-option.incorrect {
            background-color: #991b1b !important;
            border-color: #ef4444 !important;
            color: #ffffff !important;
        }

        /* Ensure text visibility inside options */
        .dark-mode .quiz-option span {
            color: inherit !important;
        }

        .dark-mode .text-blue-800,
        .dark-mode .text-green-800,
        .dark-mode .text-yellow-800,
        .dark-mode .text-red-800,
        .dark-mode .text-orange-800,
        .dark-mode .text-purple-800,
        .dark-mode .text-pink-800,
        .dark-mode .text-teal-800,
        .dark-mode .text-gray-800,
        .dark-mode .text-blue-700,
        .dark-mode .text-green-700,
        .dark-mode .text-yellow-700,
        .dark-mode .text-red-700,
        .dark-mode .text-orange-700,
        .dark-mode .text-purple-700,
        .dark-mode .text-pink-700,
        .dark-mode .text-teal-700,
        .dark-mode .text-gray-700,
        .dark-mode .text-green-600,
        .dark-mode .text-red-600,
        .dark-mode .text-indigo-700,
        .dark-mode .text-indigo-500,
        .dark-mode .text-blue-600,
        .dark-mode .text-green-600,
        .dark-mode .text-red-500,
        .dark-mode .text-blue-500,
        .dark-mode .text-green-500,
        .dark-mode .text-purple-500 {
            color: #e2e8f0 !important;
        }

        /* Table Fixes */
        .dark-mode table,
        .dark-mode th,
        .dark-mode td {
            border-color: #475569 !important;
            color: #f8fafc !important;
            background-color: #1e293b !important;
        }

        .dark-mode tr.hover\:bg-gray-50:hover {
            background-color: #334155 !important;
        }

        /* Toggle Button */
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

        .theme-toggle-btn:hover {
            transform: scale(1.1);
        }

        /* Base styles */
        html {
            scroll-behavior: smooth;
        }

        body {
            font-family: 'Inter', sans-serif;
            background-color: var(--light);
            color: var(--dark);
            -webkit-font-smoothing: antialiased;
            -moz-osx-font-smoothing: grayscale;
            transition: background-color 0.3s ease, color 0.3s ease;
        }

        /* Slide container styles */
        .slide {
            min-height: 100vh;
            width: 100%;
            display: none;
            /* Hidden by default */
            align-items: center;
            justify-content: center;
            padding: 2rem 1rem;
            transition: opacity 0.5s ease-in-out;
        }

        .slide.active {
            display: flex;
            /* Active slide is shown */
            animation: fadeIn 0.6s ease-in-out;
        }

        /* Main content container */
        .container {
            max-width: 1200px;
            width: 100%;
            background: white;
            border-radius: 16px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
            overflow: hidden;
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
            background: var(--light);
            border-radius: 12px;
            padding: 1.5rem;
            text-align: center;
            transition: transform 0.3s ease, box-shadow 0.3s ease, border-color 0.3s ease;
            cursor: pointer;
            border: 2px solid transparent;
        }

        .icon-card:hover {
            box-shadow: 0 12px 24px rgba(190, 18, 60, 0.15);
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
            background: #9f1239;
            box-shadow: 0 4px 15px rgba(190, 18, 60, 0.3);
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
            box-shadow: 0 4px 12px rgba(var(--primary-rgb, 225, 29, 72), 0.4);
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
            box-shadow: 0 4px 12px rgba(var(--primary-rgb, 225, 29, 72), 0.4);
        }

        /* Highlight box for key info */
        .highlight-box {
            background: #fef2f2;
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
            /* Default border */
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
            /* Blue-50 */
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

        /* Animations */
        @keyframes fadeIn {
            from {
                opacity: 0;
            }

            to {
                opacity: 1;
            }
        }

        @keyframes pulse {

            0%,
            100% {
                transform: scale(1);
            }

            50% {
                transform: scale(1.05);
            }
        }

        .pulse {
            animation: pulse 2s infinite cubic-bezier(0.4, 0, 0.6, 1);
        }

        /* Author Credit Box */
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
            box-shadow: 0 4px 12px rgba(var(--primary-rgb, 225, 29, 72), 0.4);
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
            }
        }

        /* Copy Protection */
        body {
            -webkit-user-select: none;
            /* Safari */
            -moz-user-select: none;
            /* Firefox */
            -ms-user-select: none;
            /* IE10+/Edge */
            user-select: none;
            /* Standard */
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

</style>

    <link rel="stylesheet" href="../../css/style.css">
    <link rel="stylesheet" href="../../css/course_style.css">

    <script nonce="<?php echo $cspNonce; ?>" src="../../assets/course_event_runtime.js?v=2" defer></script>
</head>

<body data-on-contextmenu="return false;">
    <script nonce="<?php echo $cspNonce; ?>">
        const CURRENT_COURSE_ID = <?php echo $courseId; ?>;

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
    <div class="progress-bar">
        <div class="progress-fill"></div>
    </div>

    <!-- Slide 1: Title Slide -->
    <div class="slide active" id="slide1">
        <div class="container">
            <div class="header">
                <h1><i class="fas fa-heart-pulse pulse"></i> <?php echo htmlspecialchars($courseTitle); ?></h1>
                <p><?php echo htmlspecialchars($courseSubtitle); ?> | <?php echo $courseYear; ?> Edition</p>
                <p>A Core Concepts Guide for Emergency Medicine | 2026 Update</p>
            </div>
            <div class="content">
                <h2 class="section-title">The Highest Stakes Presentation</h2>
                <p class="text-lg text-gray-600 mb-6">Chest pain is one of the most common chief complaints in the
                    Emergency Department. The challenge is to rapidly and accurately identify the minority of patients
                    with life-threatening conditions among the majority with benign etiologies.</p>
                <div class="icon-container">
                    <div class="icon-card">
                        <i class="fas fa-skull-crossbones text-gray-700"></i>
                        <h3 class="font-bold text-xl mb-2">"Can't Miss" Diagnoses</h3>
                        <p>Our primary goal is to rule out the six immediately life-threatening causes of chest pain.
                        </p>
                    </div>
                    <div class="icon-card">
                        <i class="fas fa-balance-scale-right text-yellow-500"></i>
                        <h3 class="font-bold text-xl mb-2">Risk Stratification</h3>
                        <p>Evidence-based tools are essential to safely disposition the majority of low-risk patients.
                        </p>
                    </div>
                </div>
                <div class="text-center mt-8">
                    <button class="btn" data-on-click="nextSlide()">Start the Workup <i
                            class="fas fa-arrow-right"></i></button>
                </div>
            </div>
        </div>
    </div>

    <!-- Slide 2: Differential Diagnosis -->
    <div class="slide" id="slide2">
        <div class="container">
            <div class="header">
                <h1>The "Big Six" Differential</h1>
                <p>Immediately Life-Threatening Causes of Chest Pain</p>
            </div>
            <div class="content">
                <h2 class="section-title">Click to Reveal Key Features</h2>
                <div class="text-center mb-6 text-gray-600 italic bg-gray-100 p-3 rounded-lg">
                    <i class="fas fa-hand-pointer mr-2"></i>"The 4-2-1 Rule": 4 Cardiac, 2 Vascular, 1 Pulmonary
                </div>
                <div class="icon-container">
                    <div class="icon-card" data-on-click="showDetails('acs')" role="button" tabindex="0"
                        aria-label="View details"><i class="fas fa-heartbeat text-red-500"></i>
                        <h3 class="font-bold text-xl">ACS</h3>
                        <p>Coronary Occlusion</p>
                    </div>
                    <div class="icon-card" data-on-click="showDetails('tamponade')" role="button" tabindex="0"
                        aria-label="View details"><i class="fas fa-compress-alt text-blue-500"></i>
                        <h3 class="font-bold text-xl">Tamponade</h3>
                        <p>Pericardial Effusion</p>
                    </div>
                    <div class="icon-card" data-on-click="showDetails('dissection')" role="button" tabindex="0"
                        aria-label="View details"><i class="fas fa-arrows-alt-v text-gray-800"></i>
                        <h3 class="font-bold text-xl">Aortic Dissection</h3>
                        <p>Intimal Tear</p>
                    </div>
                    <div class="icon-card" data-on-click="showDetails('pe')" role="button" tabindex="0"
                        aria-label="View details"><i class="fas fa-lungs-virus text-green-500"></i>
                        <h3 class="font-bold text-xl">Pulmonary Embolism</h3>
                        <p>Vascular Obstruction</p>
                    </div>
                    <div class="icon-card" data-on-click="showDetails('ptx')" role="button" tabindex="0"
                        aria-label="View details"><i class="fas fa-wind text-gray-500"></i>
                        <h3 class="font-bold text-xl">Tension PTX</h3>
                        <p>Air Leak</p>
                    </div>
                    <div class="icon-card" data-on-click="showDetails('esophageal')" role="button" tabindex="0"
                        aria-label="View details"><i class="fas fa-wine-bottle text-purple-500"></i>
                        <h3 class="font-bold text-xl">Esophageal Rupture</h3>
                        <p>Mediastinitis</p>
                    </div>
                </div>
                <div id="details" class="mt-6 transition-all duration-500"></div>
                <div class="flex justify-between mt-8">
                    <button class="btn btn-secondary" data-on-click="prevSlide()"><i class="fas fa-arrow-left"></i>
                        Previous</button>
                    <button class="btn" data-on-click="nextSlide()">Next <i class="fas fa-arrow-right"></i></button>
                </div>
            </div>
        </div>
    </div>

    <!-- Slide 3: Initial Approach -->
    <div class="slide" id="slide3">
        <div class="container">
            <div class="header">
                <h1>Initial Approach</h1>
                <p>The First 10 Minutes</p>
            </div>
            <div class="content">
                <h2 class="section-title">Stabilize, Assess, Diagnose</h2>
                <div class="grid grid-cols-2 gap-6">
                    <div>
                        <h3 class="font-bold text-xl mb-3 text-blue-800"><i class="fas fa-vitals mr-2"></i> Immediate
                            Actions</h3>
                        <ul class="space-y-3">
                            <li class="flex items-start"><i
                                    class="fas fa-shield-alt text-blue-600 mr-3 mt-1"></i><span><strong>ABC's & Vital
                                        Signs:</strong> Assess for and address any instability immediately.</span></li>
                            <li class="flex items-start"><i
                                    class="fas fa-tint text-blue-600 mr-3 mt-1"></i><span><strong>IV, Oxygen,
                                        Monitor:</strong> Standard for any potentially unstable patient.</span></li>
                            <li class="flex items-start"><i
                                    class="fas fa-file-medical-alt text-blue-600 mr-3 mt-1"></i><span><strong>ECG within
                                        10 minutes:</strong> This is a critical, evidence-based quality metric.</span>
                            </li>
                            <li class="flex items-start"><i
                                    class="fas fa-pills text-blue-600 mr-3 mt-1"></i><span><strong>Aspirin 324mg
                                        chewed:</strong> If suspicion for ACS is moderate to high.</span></li>
                        </ul>
                    </div>
                    <div>
                        <h3 class="font-bold text-xl mb-3 text-green-800"><i class="fas fa-history mr-2"></i> Focused
                            History</h3>
                        <ul class="space-y-3">
                            <li class="flex items-start"><i
                                    class="fas fa-question-circle text-green-600 mr-3 mt-1"></i><span><strong>Pain
                                        Characteristics:</strong> Onset, quality, radiation, duration,
                                    exacerbating/alleviating factors.</span></li>
                            <li class="flex items-start"><i
                                    class="fas fa-head-side-cough text-green-600 mr-3 mt-1"></i><span><strong>Associated
                                        Symptoms:</strong> Diaphoresis, dyspnea, syncope, nausea/vomiting.</span></li>
                            <li class="flex items-start"><i
                                    class="fas fa-heartbeat text-green-600 mr-3 mt-1"></i><span><strong>Risk
                                        Factors:</strong> Use a structured approach (e.g., HEART score
                                    components).</span></li>
                        </ul>
                    </div>
                </div>
                <div class="highlight-box mt-6">
                    <h3 class="font-bold text-lg"><i class="fas fa-exclamation-triangle"></i> Rosen's Insight</h3>
                    <p>Classic "book" presentations are uncommon. Nonclassic symptom clusters (e.g., epigastric pain,
                        dyspnea without chest pain) are common, especially in women, older adults, and patients with
                        diabetes. Maintain a high index of suspicion.</p>
                </div>
                <div class="flex justify-between mt-8"><button class="btn btn-secondary" data-on-click="prevSlide()"><i
                            class="fas fa-arrow-left"></i> Previous</button><button class="btn"
                        data-on-click="nextSlide()">Next <i class="fas fa-arrow-right"></i></button></div>
            </div>
        </div>
    </div>

    <!-- Slide 4: The ECG -->
    <div class="slide" id="slide4">
        <div class="container">
            <div class="header">
                <h1>The ECG: Core of the Workup</h1>
                <p>Looking for Ischemia and Mimics</p>
            </div>
            <div class="content">
                <h2 class="section-title">Key Patterns to Recognize</h2>
                <div class="grid grid-cols-2 gap-4">
                    <div class="bg-red-50 p-4 rounded-lg flex items-start"><i
                            class="fas fa-bolt text-xl text-red-700 mr-4 mt-1"></i>
                        <div>
                            <h3 class="font-bold text-red-800">STEMI & Equivalents</h3>
                            <p>Look for ST-elevation, De Winter's T-waves, Wellens' syndrome, or posterior MI changes.
                            </p>
                        </div>
                    </div>
                    <div class="bg-yellow-50 p-4 rounded-lg flex items-start"><i
                            class="fas fa-arrow-down text-xl text-yellow-700 mr-4 mt-1"></i>
                        <div>
                            <h3 class="font-bold text-yellow-800">NSTEMI / Ischemia</h3>
                            <p>Look for ST depressions or dynamic T-wave inversions.</p>
                        </div>
                    </div>
                    <div class="bg-green-50 p-4 rounded-lg flex items-start"><i
                            class="fas fa-lungs text-xl text-green-700 mr-4 mt-1"></i>
                        <div>
                            <h3 class="font-bold text-green-800">Pulmonary Embolism</h3>
                            <p>Sinus tachy is most common. Look for signs of right heart strain (new RBBB, anterior
                                TWI).</p>
                        </div>
                    </div>
                    <div class="bg-blue-50 p-4 rounded-lg flex items-start"><i
                            class="fas fa-shield-alt text-xl text-blue-700 mr-4 mt-1"></i>
                        <div>
                            <h3 class="font-bold text-blue-800">Pericarditis</h3>
                            <p>Look for diffuse ST elevation and PR depression.</p>
                        </div>
                    </div>
                </div>
                <div class="highlight-box mt-6">
                    <h3 class="font-bold text-lg"><i class="fas fa-redo-alt"></i> Repeat, Repeat, Repeat</h3>
                    <p>A single ECG does not rule out ACS. Per the AHA/ACC guidelines, serial ECGs (e.g., every 15-30
                        minutes) are crucial if your initial suspicion is high, as ischemic changes can be dynamic.</p>
                </div>
                <div class="flex justify-between mt-8"><button class="btn btn-secondary" data-on-click="prevSlide()"><i
                            class="fas fa-arrow-left"></i> Previous</button><button class="btn"
                        data-on-click="nextSlide()">Next <i class="fas fa-arrow-right"></i></button></div>
            </div>
        </div>
    </div>

    <!-- Slide 5: Biomarkers & Imaging -->
    <div class="slide" id="slide5">
        <div class="container">
            <div class="header">
                <h1>Biomarkers & Imaging</h1>
                <p>Beyond the ECG</p>
            </div>
            <div class="content">
                <div class="grid grid-cols-2 gap-8">
                    <div>
                        <h2 class="section-title">Key Biomarkers</h2>
                        <ul class="space-y-4">
                            <li class="flex items-start"><i class="fas fa-tint text-red-500 text-xl mr-3"></i>
                                <div><strong>High-Sensitivity Troponin:</strong> The cornerstone of ACS diagnosis. Use
                                    an accelerated 0/1h or 0/2h delta protocol. A single negative test does NOT rule out
                                    ACS.</div>
                            </li>
                            <li class="flex items-start"><i class="fas fa-not-equal text-green-500 text-xl mr-3"></i>
                                <div><strong>D-dimer:</strong> Used after structured pretest assessment in low- or
                                    intermediate-risk patients. PERC helps identify very-low-risk patients who may not
                                    need D-dimer testing.</div>
                            </li>
                            <li class="flex items-start"><i class="fas fa-water text-blue-500 text-xl mr-3"></i>
                                <div><strong>BNP & Pro-BNP:</strong> Can be elevated in ACS, PE, and heart failure.
                                    Lacks specificity.</div>
                            </li>
                        </ul>
                    </div>
                    <div>
                        <h2 class="section-title">Key Imaging</h2>
                        <ul class="space-y-4">
                            <li class="flex items-start"><i class="fas fa-x-ray text-gray-600 text-xl mr-3 mt-1"></i>
                                <div><strong>Chest X-Ray:</strong> Rapid screening for widened mediastinum,
                                    pneumothorax, pneumonia, or signs of heart failure. A normal CXR does not exclude
                                    aortic dissection.</div>
                            </li>
                            <li class="flex items-start"><i
                                    class="fas fa-stethoscope text-blue-600 text-xl mr-3 mt-1"></i>
                                <div><strong>POCUS:</strong> Look for pericardial effusion, RV strain (PE), or wall
                                    motion abnormalities (ACS).</div>
                            </li>
                            <li class="flex items-start"><i
                                    class="fas fa-desktop text-purple-600 text-xl mr-3 mt-1"></i>
                                <div><strong>CTA Chest:</strong> The definitive test for PE and Aortic Dissection.</div>
                            </li>
                        </ul>
                    </div>
                </div>
                <div class="flex justify-between mt-8"><button class="btn btn-secondary" data-on-click="prevSlide()"><i
                            class="fas fa-arrow-left"></i> Previous</button><button class="btn"
                        data-on-click="nextSlide()">Next <i class="fas fa-arrow-right"></i></button></div>
            </div>
        </div>
    </div>

    <!-- Slide 6: Risk Stratification -->
    <div class="slide" id="slide6">
        <div class="container">
            <div class="header">
                <h1>Risk Stratification</h1>
                <p>Who Can Go Home?</p>
            </div>
            <div class="content">
                <h2 class="section-title">Using the HEART Score</h2>
                <p class="mb-4">For patients where ACS is a concern but the ECG is non-ischemic, the HEART score is a
                    validated tool to guide disposition. Click each component for scoring details.</p>
                <div class="icon-container">
                    <div class="icon-card" data-on-click="showHeartDetails('history')" role="button" tabindex="0"
                        aria-label="View details"><i class="fas fa-history text-blue-500"></i>
                        <h3 class="font-bold">History</h3>
                    </div>
                    <div class="icon-card" data-on-click="showHeartDetails('ecg')" role="button" tabindex="0"
                        aria-label="View details"><i class="fas fa-file-medical-alt text-green-500"></i>
                        <h3 class="font-bold">ECG</h3>
                    </div>
                    <div class="icon-card" data-on-click="showHeartDetails('age')" role="button" tabindex="0"
                        aria-label="View details"><i class="fas fa-birthday-cake text-yellow-500"></i>
                        <h3 class="font-bold">Age</h3>
                    </div>
                    <div class="icon-card" data-on-click="showHeartDetails('risk')" role="button" tabindex="0"
                        aria-label="View details"><i class="fas fa-smoking text-purple-500"></i>
                        <h3 class="font-bold">Risk Factors</h3>
                    </div>
                    <div class="icon-card" data-on-click="showHeartDetails('troponin')" role="button" tabindex="0"
                        aria-label="View details"><i class="fas fa-tint text-red-500"></i>
                        <h3 class="font-bold">Troponin</h3>
                    </div>
                </div>
                <div id="details-heart" class="mt-6 transition-all duration-500"></div>
                <div class="highlight-box mt-6">
                    <h3 class="font-bold text-lg"><i class="fas fa-check-circle"></i> Disposition Based on Score</h3>
                    <ul class="list-disc pl-5 mt-2">
                        <li><strong>Score 0-3 (Low Risk):</strong> Risk of Major Adverse Cardiac Event (MACE) is &lt;2%.
                                The HEART pathway meta-analysis supports safe discharge for these patients with
                                follow-up.</li>
                        <li><strong>Score 4-6 (Moderate Risk):</strong> Risk of MACE is 12-17%. These patients require
                            admission for observation and further testing.</li>
                        <li><strong>Score ≥7 (High Risk):</strong> Risk of MACE is 50-65%. These patients warrant
                            aggressive treatment and early invasive strategy.</li>
                    </ul>
                </div>
                <div class="flex justify-between mt-8"><button class="btn btn-secondary" data-on-click="prevSlide()"><i
                            class="fas fa-arrow-left"></i> Previous</button><button class="btn"
                        data-on-click="nextSlide()">Next <i class="fas fa-arrow-right"></i></button></div>
            </div>
        </div>
    </div>

    <!-- Slide 7: Chest Pain Checklist -->
    <div class="slide" id="slide7">
        <div class="container">
            <div class="header">
                <h1>Chest Pain Checklist</h1>
                <p>Systematic Approach</p>
            </div>
            <div class="content">
                <h2 class="section-title">Emergency Department Evaluation</h2>
                <div class="grid grid-cols-2 gap-6">
                    <div class="bg-green-50 p-6 rounded-lg">
                        <h3 class="font-bold text-xl mb-3 text-green-800"><i class="fas fa-check-circle mr-2"></i>
                            Initial Assessment</h3>
                        <ul class="space-y-3">
                            <li class="flex items-start"><i
                                    class="fas fa-user-md text-green-600 mr-3 mt-1"></i><span><strong>ABCs:</strong>
                                    Airway, Breathing, Circulation</span></li>
                            <li class="flex items-start"><i
                                    class="fas fa-heartbeat text-green-600 mr-3 mt-1"></i><span><strong>Cardiac
                                        Monitor:</strong> Continuous ECG</span></li>
                            <li class="flex items-start"><i
                                    class="fas fa-syringe text-green-600 mr-3 mt-1"></i><span><strong>IV
                                        Access:</strong> Large bore if unstable</span></li>
                            <li class="flex items-start"><i
                                    class="fas fa-pills text-green-600 mr-3 mt-1"></i><span><strong>Aspirin
                                        325mg:</strong> Chew if ACS suspected</span></li>
                        </ul>
                    </div>
                    <div class="bg-blue-50 p-6 rounded-lg">
                        <h3 class="font-bold text-xl mb-3 text-blue-800"><i class="fas fa-search mr-2"></i> Diagnostic
                            Workup</h3>
                        <ul class="space-y-3">
                            <li class="flex items-start"><i
                                    class="fas fa-file-waveform text-blue-600 mr-3 mt-1"></i><span><strong>ECG within 10
                                        min:</strong> Compare to prior if available</span></li>
                            <li class="flex items-start"><i
                                    class="fas fa-vial text-blue-600 mr-3 mt-1"></i><span><strong>Troponin:</strong>
                                    High-sensitivity at 0 and 1-3 hours</span></li>
                            <li class="flex items-start"><i
                                    class="fas fa-lungs text-blue-600 mr-3 mt-1"></i><span><strong>CXR:</strong> Screen
                                    for pneumothorax, pneumonia, edema, or mediastinal widening; a normal film does not
                                    exclude dissection</span></li>
                            <li class="flex items-start"><i
                                    class="fas fa-calculator text-blue-600 mr-3 mt-1"></i><span><strong>Risk
                                        Score:</strong> HEART or EDACS with serial hs-troponin; TIMI is adjunctive</span></li>
                        </ul>
                    </div>
                </div>
                <div class="highlight-box mt-6">
                    <h3 class="font-bold text-lg"><i class="fas fa-brain"></i> Critical Thinking</h3>
                    <p>Consider the "Big Six" life-threatening causes first: ACS, Aortic Dissection, Pulmonary Embolism,
                        Tension Pneumothorax, Cardiac Tamponade, and Boerhaave's Syndrome. Use a systematic approach to
                        avoid missing these diagnoses.</p>
                </div>
                <div class="nav-buttons">
                    <button class="btn btn-secondary" data-on-click="prevSlide()"><i class="fas fa-arrow-left"></i>
                        Previous</button>
                    <button class="btn" data-on-click="nextSlide()">Next <i class="fas fa-arrow-right"></i></button>
                </div>
            </div>
        </div>
    </div>

    <!-- Slide 8: Initial Assessment -->
    <div class="slide" id="slide8">
        <div class="container">
            <div class="header">
                <h1>Initial Assessment</h1>
                <p>ABCs in Chest Pain</p>
            </div>
            <div class="content">
                <h2 class="section-title">Immediate Stabilization</h2>
                <div class="grid grid-cols-2 gap-6">
                    <div class="bg-red-50 p-6 rounded-lg border-l-4 border-red-500">
                        <h3 class="font-bold text-xl mb-3 text-red-800"><i
                                class="fas fa-exclamation-triangle mr-2"></i>Critical First Steps</h3>
                        <ul class="space-y-2">
                            <li><strong>• Airway:</strong> Patent, protected (consider intubation if unstable)</li>
                            <li><strong>• Breathing:</strong> Oxygen saturation, respiratory rate, work of breathing
                            </li>
                            <li><strong>• Circulation:</strong> Pulse, blood pressure, cardiac monitor, IV access</li>
                            <li><strong>• Disability:</strong> Mental status, pain assessment</li>
                            <li><strong>• Exposure:</strong> Remove clothing, examine skin</li>
                        </ul>
                    </div>
                    <div class="bg-blue-50 p-6 rounded-lg">
                        <h3 class="font-bold text-xl mb-3 text-blue-800"><i
                                class="fas fa-stethoscope mr-2"></i>Immediate Interventions</h3>
                        <ul class="space-y-2">
                            <li><strong>• Supplemental oxygen:</strong> If hypoxemic or in respiratory distress</li>
                            <li><strong>• Cardiac monitor:</strong> Continuous ECG monitoring</li>
                            <li><strong>• IV access:</strong> Large bore if unstable</li>
                            <li><strong>• Pain control:</strong> Nitroglycerin when appropriate; use opioid analgesia
                                selectively rather than routinely</li>
                            <li><strong>• Antiplatelets:</strong> Chewed aspirin 162-325 mg if ACS is suspected and no contraindication exists</li>
                        </ul>
                    </div>
                </div>
                <div class="highlight-box mt-6">
                    <h3 class="font-bold text-lg"><i class="fas fa-clock"></i> Time is Myocardium</h3>
                    <p>Door-to-balloon time &lt;90 minutes for STEMI and door-to-needle &lt;30 minutes for fibrinolytic therapy remain key system goals. Reperfusion delays worsen outcomes, so activation should be immediate.</p>
                </div>
                <div class="nav-buttons">
                    <button class="btn btn-secondary" data-on-click="prevSlide()"><i class="fas fa-arrow-left"></i>
                        Previous</button>
                    <button class="btn" data-on-click="nextSlide()">Next <i class="fas fa-arrow-right"></i></button>
                </div>
            </div>
        </div>
    </div>

    <!-- Slide 9: History Taking -->
    <div class="slide" id="slide9">
        <div class="container">
            <div class="header">
                <h1>History Taking</h1>
                <p>Characterizing Chest Pain</p>
            </div>
            <div class="content">
                <h2 class="section-title">OPQRST + Risk Factors</h2>
                <div class="grid grid-cols-2 gap-6">
                    <div class="bg-green-50 p-6 rounded-lg">
                        <h3 class="font-bold text-xl mb-3 text-green-800"><i class="fas fa-search mr-2"></i>OPQRST
                            Assessment</h3>
                        <ul class="space-y-2">
                            <li><strong>• Onset:</strong> Sudden vs gradual, exertional vs rest</li>
                            <li><strong>• Provocative:</strong> What makes it better/worse</li>
                            <li><strong>• Quality:</strong> Sharp, dull, pressure, burning, tearing</li>
                            <li><strong>• Radiation:</strong> To arm, jaw, back, epigastrium</li>
                            <li><strong>• Severity:</strong> 1-10 scale, compare to prior episodes</li>
                            <li><strong>• Timing:</strong> Duration, frequency, associated symptoms</li>
                        </ul>
                    </div>
                    <div class="bg-orange-50 p-6 rounded-lg">
                        <h3 class="font-bold text-xl mb-3 text-orange-800"><i class="fas fa-user-md mr-2"></i>Cardiac
                            Risk Factors</h3>
                        <ul class="space-y-2">
                            <li><strong>• Age >50:</strong> Male, >60 female</li>
                            <li><strong>• Family history:</strong> Premature CAD</li>
                            <li><strong>• Smoking:</strong> Current or recent</li>
                            <li><strong>• Hypertension:</strong> Known or untreated</li>
                            <li><strong>• Diabetes mellitus:</strong> Type 1 or 2</li>
                            <li><strong>• Dyslipidemia:</strong> Known hypercholesterolemia</li>
                        </ul>
                    </div>
                </div>
                <div class="highlight-box mt-6">
                    <h3 class="font-bold text-lg"><i class="fas fa-brain"></i> Clinical Pearl</h3>
                    <p>Women may present with nausea, shortness of breath, fatigue, or other accompanying ischemic
                        symptoms rather than classic crushing chest pain. Older adults may have less dramatic pain yet
                        still have serious ischemia.</p>
                </div>
                <div class="nav-buttons">
                    <button class="btn btn-secondary" data-on-click="prevSlide()"><i class="fas fa-arrow-left"></i>
                        Previous</button>
                    <button class="btn" data-on-click="nextSlide()">Next <i class="fas fa-arrow-right"></i></button>
                </div>
            </div>
        </div>
    </div>

    <!-- Slide 10: Physical Examination -->
    <div class="slide" id="slide10">
        <div class="container">
            <div class="header">
                <h1>Physical Examination</h1>
                <p>Finding the Cause</p>
            </div>
            <div class="content">
                <h2 class="section-title">Focused Chest Pain Exam</h2>
                <div class="grid grid-cols-2 gap-6">
                    <div class="bg-blue-50 p-6 rounded-lg">
                        <h3 class="font-bold text-xl mb-3 text-blue-800"><i class="fas fa-heart mr-2"></i>Cardiac
                            Assessment</h3>
                        <ul class="space-y-2">
                            <li><strong>• Vital signs:</strong> BP in both arms, orthostatic</li>
                            <li><strong>• Heart sounds:</strong> Murmurs, gallops, rubs</li>
                            <li><strong>• Jugular veins:</strong> JVD, Kussmaul's sign</li>
                            <li><strong>• Peripheral pulses:</strong> Quality, equality</li>
                            <li><strong>• Skin:</strong> Diaphoresis, pallor</li>
                        </ul>
                    </div>
                    <div class="bg-red-50 p-6 rounded-lg border-l-4 border-red-500">
                        <h3 class="font-bold text-xl mb-3 text-red-800"><i class="fas fa-lungs mr-2"></i>Respiratory
                            Assessment</h3>
                        <ul class="space-y-2">
                            <li><strong>• Respiratory rate:</strong> Tachypnea (>20/min)</li>
                            <li><strong>• Work of breathing:</strong> Accessory muscle use</li>
                            <li><strong>• Breath sounds:</strong> Crackles, wheezes, diminished</li>
                            <li><strong>• Chest expansion:</strong> Asymmetrical</li>
                            <li><strong>• Percussion:</strong> Dullness, hyperresonance</li>
                        </ul>
                    </div>
                </div>
                <div class="highlight-box mt-6">
                    <h3 class="font-bold text-lg"><i class="fas fa-stethoscope"></i> Key Findings</h3>
                    <p>Pulsus paradoxus in tamponade, unequal pulses in dissection, asymmetric breath sounds in
                        pneumothorax, cardiac murmurs in valvular emergencies.</p>
                </div>
                <div class="nav-buttons">
                    <button class="btn btn-secondary" data-on-click="prevSlide()"><i class="fas fa-arrow-left"></i>
                        Previous</button>
                    <button class="btn" data-on-click="nextSlide()">Next <i class="fas fa-arrow-right"></i></button>
                </div>
            </div>
        </div>
    </div>

    <!-- Slide 11: ECG Interpretation -->
    <div class="slide" id="slide11">
        <div class="container">
            <div class="header">
                <h1>ECG Interpretation</h1>
                <p>The Most Important Test</p>
            </div>
            <div class="content">
                <h2 class="section-title">STEMI vs NSTEMI vs Normal</h2>
                <div class="grid grid-cols-2 gap-6">
                    <div class="bg-red-50 p-6 rounded-lg border-l-4 border-red-500">
                        <h3 class="font-bold text-xl mb-3 text-red-800"><i class="fas fa-heartbeat mr-2"></i>STEMI
                            Criteria</h3>
                        <ul class="space-y-2">
                            <li><strong>• ST elevation:</strong> ≥1mm in two contiguous leads</li>
                            <li><strong>• LBBB:</strong> New LBBB alone is not diagnostic; look for concordant ischemic
                                changes and the overall clinical picture</li>
                            <li><strong>• Posterior STEMI:</strong> ST depression V1-V4</li>
                            <li><strong>• Right ventricular:</strong> ST elevation V4R</li>
                            <li><strong>• Reciprocal changes:</strong> ST depression opposite elevation</li>
                        </ul>
                    </div>
                    <div class="bg-orange-50 p-6 rounded-lg">
                        <h3 class="font-bold text-xl mb-3 text-orange-800"><i
                                class="fas fa-chart-line mr-2"></i>Ischemic Changes</h3>
                        <ul class="space-y-2">
                            <li><strong>• T-wave inversion:</strong> Wellens' syndrome if deep</li>
                            <li><strong>• ST depression:</strong> Subendocardial ischemia</li>
                            <li><strong>• Hyperacute T-waves:</strong> Early ischemia</li>
                            <li><strong>• Q-waves:</strong> Evolved infarction</li>
                            <li><strong>• Serial ECGs:</strong> Compare to prior if available</li>
                        </ul>
                    </div>
                </div>
                <div class="highlight-box mt-6">
                    <h3 class="font-bold text-lg"><i class="fas fa-brain"></i> Computer Interpretation</h3>
                    <p>Never rely solely on computer interpretation. Always perform manual ECG reading. "Normal"
                        computer read does not rule out ischemia in symptomatic patients.</p>
                </div>
                <div class="nav-buttons">
                    <button class="btn btn-secondary" data-on-click="prevSlide()"><i class="fas fa-arrow-left"></i>
                        Previous</button>
                    <button class="btn" data-on-click="nextSlide()">Next <i class="fas fa-arrow-right"></i></button>
                </div>
            </div>
        </div>
    </div>

    <!-- Slide 12: Cardiac Biomarkers -->
    <div class="slide" id="slide12">
        <div class="container">
            <div class="header">
                <h1>Cardiac Biomarkers</h1>
                <p>Troponin & Beyond</p>
            </div>
            <div class="content">
                <h2 class="section-title">High-Sensitivity Troponin Era</h2>
                <div class="grid grid-cols-2 gap-6">
                    <div class="bg-blue-50 p-6 rounded-lg">
                        <h3 class="font-bold text-xl mb-3 text-blue-800"><i class="fas fa-vial mr-2"></i>Troponin
                            Interpretation</h3>
                        <ul class="space-y-2">
                            <li><strong>• Normal range:</strong>
                                &lt;99th percentile URL</li>
                            <li><strong>• Rise and fall:</strong> Pattern more important than absolute value</li>
                            <li><strong>• High-sensitivity:</strong> Detects very low levels</li>
                            <li><strong>• Timing:</strong> Draw at presentation, repeat in 1-3 hours</li>
                            <li><strong>• Serial testing:</strong> Use assay-specific 0/1h, 0/2h, or 0/3h pathways
                                rather than routine 6-hour sets</li>
                        </ul>
                    </div>
                    <div class="bg-green-50 p-6 rounded-lg">
                        <h3 class="font-bold text-xl mb-3 text-green-800"><i class="fas fa-clock mr-2"></i>Testing
                            Strategy</h3>
                        <ul class="space-y-2">
                            <li><strong>• 0-hour strategy:</strong> A single hs-troponin can support rule-out only in
                                selected low-risk patients with adequate time from symptom onset</li>
                            <li><strong>• 1-hour protocol:</strong> Baseline + 1-hour repeat</li>
                            <li><strong>• 3-hour protocol:</strong> Traditional approach</li>
                            <li><strong>• Rapid rule-out:</strong> If low pretest probability</li>
                            <li><strong>• Rapid rule-in:</strong> If significantly elevated</li>
                        </ul>
                    </div>
                </div>
                <div class="highlight-box mt-6">
                    <h3 class="font-bold text-lg"><i class="fas fa-microscope"></i> Clinical Application</h3>
                    <p>High-sensitivity troponin allows for rapid rule-out protocols, reducing ED length of stay.
                        However, troponin elevation occurs in many non-ACS conditions (renal failure, sepsis, PE).</p>
                </div>
                <div class="nav-buttons">
                    <button class="btn btn-secondary" data-on-click="prevSlide()"><i class="fas fa-arrow-left"></i>
                        Previous</button>
                    <button class="btn" data-on-click="nextSlide()">Next <i class="fas fa-arrow-right"></i></button>
                </div>
            </div>
        </div>
    </div>

    <!-- Slide 13: Risk Stratification -->
    <div class="slide" id="slide13">
        <div class="container">
            <div class="header">
                <h1>Risk Stratification</h1>
                <p>HEART / EDACS with hs-Troponin</p>
            </div>
            <div class="content">
                <h2 class="section-title">Evidence-Based Decision Tools</h2>
                <div class="grid grid-cols-2 gap-6">
                    <div class="bg-blue-50 p-6 rounded-lg">
                        <h3 class="font-bold text-xl mb-3 text-blue-800"><i class="fas fa-calculator mr-2"></i>HEART
                            Score (0-10)</h3>
                        <ul class="space-y-2">
                            <li><strong>• History:</strong> Highly suspicious (2), moderately (1), low (0)</li>
                            <li><strong>• ECG:</strong> Significant ST changes (2), nonspecific (1), normal (0)</li>
                            <li><strong>• Age:</strong> ≥65 years (2), 45-64 (1), &lt;45 (0)</li>
                            <li><strong>• Risk factors:</strong> ≥3 risk factors (2), 1-2 (1), none (0)</li>
                            <li><strong>• Troponin:</strong> ≥3x normal (2), 1-3x (1), normal (0)</li>
                        </ul>
                    </div>
                    <div class="bg-green-50 p-6 rounded-lg">
                        <h3 class="font-bold text-xl mb-3 text-green-800"><i
                                class="fas fa-chart-bar mr-2"></i>Interpretation</h3>
                        <ul class="space-y-2">
                            <li><strong>• 0-3:</strong> Low risk (1.7% MACE), early discharge</li>
                            <li><strong>• 4-6:</strong> Moderate risk (16.6% MACE), observation</li>
                            <li><strong>• 7-10:</strong> High risk (65.2% MACE), admit/cath</li>
                            <li><strong>• TIMI score:</strong> Useful as an adjunct, but less practical than HEART or
                                EDACS for ED disposition</li>
                            <li><strong>• Clinical judgment:</strong> Always supersedes scores</li>
                        </ul>
                    </div>
                </div>
                <div class="highlight-box mt-6">
                    <h3 class="font-bold text-lg"><i class="fas fa-balance-scale"></i> Validation</h3>
                    <p>HEART and EDACS are the most practical ED tools when paired with serial hs-troponin and repeat
                        ECG assessment. TIMI can add context, but it should not replace bedside judgment.</p>
                </div>
                <div class="nav-buttons">
                    <button class="btn btn-secondary" data-on-click="prevSlide()"><i class="fas fa-arrow-left"></i>
                        Previous</button>
                    <button class="btn" data-on-click="nextSlide()">Next <i class="fas fa-arrow-right"></i></button>
                </div>
            </div>
        </div>
    </div>

    <!-- Slide 14: ACS Management -->
    <div class="slide" id="slide14">
        <div class="container">
            <div class="header">
                <h1>ACS Management</h1>
                <p>STEMI vs NSTEMI</p>
            </div>
            <div class="content">
                <h2 class="section-title">Reperfusion Strategies</h2>
                <div class="grid grid-cols-2 gap-6">
                    <div class="bg-red-50 p-6 rounded-lg border-l-4 border-red-500">
                        <h3 class="font-bold text-xl mb-3 text-red-800"><i class="fas fa-ambulance mr-2"></i>STEMI
                            Management</h3>
                        <ul class="space-y-2">
                            <li><strong>• Door-to-balloon:</strong>
                                &lt;90 minutes (ideal &lt;60)</li>
                            <li><strong>• PCI preferred:</strong> Over fibrinolysis if available</li>
                            <li><strong>• Fibrinolysis:</strong> If PCI unavailable within 120 min</li>
                            <li><strong>• Antiplatelets:</strong> Aspirin + P2Y12 inhibitor</li>
                            <li><strong>• Anticoagulation:</strong> Heparin or LMWH</li>
                        </ul>
                    </div>
                    <div class="bg-orange-50 p-6 rounded-lg">
                        <h3 class="font-bold text-xl mb-3 text-orange-800"><i class="fas fa-pills mr-2"></i>NSTEMI/UA
                            Management</h3>
                        <ul class="space-y-2">
                            <li><strong>• Risk stratification:</strong> HEART or EDACS with serial hs-troponin and repeat
                                ECG review</li>
                            <li><strong>• Anti-ischemic:</strong> Beta-blockers and nitrates when appropriate; reserve
                                opioid analgesia for selected patients</li>
                            <li><strong>• Antiplatelets:</strong> Dual therapy (aspirin + P2Y12)</li>
                            <li><strong>• Anticoagulation:</strong> Based on invasive strategy</li>
                            <li><strong>• Early invasive:</strong> If high-risk features</li>
                        </ul>
                    </div>
                </div>
                <div class="highlight-box mt-6">
                    <h3 class="font-bold text-lg"><i class="fas fa-stopwatch"></i> Time Critical</h3>
                    <p>STEMI systems of care have reduced mortality significantly. Rapid reperfusion remains critical, and unnecessary delays should be avoided at every handoff.</p>
                </div>
                <div class="nav-buttons">
                    <button class="btn btn-secondary" data-on-click="prevSlide()"><i class="fas fa-arrow-left"></i>
                        Previous</button>
                    <button class="btn" data-on-click="nextSlide()">Next <i class="fas fa-arrow-right"></i></button>
                </div>
            </div>
        </div>
    </div>

    <!-- Slide 15: Aortic Dissection -->
    <div class="slide" id="slide15">
        <div class="container">
            <div class="header">
                <h1>Aortic Dissection</h1>
                <p>A Surgical Emergency</p>
            </div>
            <div class="content">
                <h2 class="section-title">Stanford Classification & Management</h2>
                <div class="grid grid-cols-2 gap-6">
                    <div class="bg-red-50 p-6 rounded-lg border-l-4 border-red-500">
                        <h3 class="font-bold text-xl mb-3 text-red-800"><i
                                class="fas fa-exclamation-triangle mr-2"></i>Type A (Ascending)</h3>
                        <ul class="space-y-2">
                            <li><strong>• Involves ascending aorta:</strong> Most common, highest mortality</li>
                            <li><strong>• Surgical emergency:</strong> Immediate cardiothoracic surgery</li>
                            <li><strong>• Blood pressure control:</strong> Beta-blockers first, then vasodilators</li>
                            <li><strong>• Analgesia:</strong> Opioids for pain control</li>
                            <li><strong>• Mortality:</strong> 1-2% per hour without treatment</li>
                        </ul>
                    </div>
                    <div class="bg-orange-50 p-6 rounded-lg">
                        <h3 class="font-bold text-xl mb-3 text-orange-800"><i class="fas fa-procedures mr-2"></i>Type B
                            (Descending)</h3>
                        <ul class="space-y-2">
                            <li><strong>• Distal to left subclavian:</strong> Medical management first</li>
                            <li><strong>• BP control:</strong> Target SBP &lt;120 mmHg</li>
                            <li><strong>• Beta-blockers:</strong> First-line therapy</li>
                            <li><strong>• Surgery:</strong> If complications (rupture, ischemia)</li>
                            <li><strong>• Endovascular:</strong> Stent grafts for select cases</li>
                        </ul>
                    </div>
                </div>
                <div class="highlight-box mt-6">
                    <h3 class="font-bold text-lg"><i class="fas fa-stethoscope"></i> Diagnosis</h3>
                    <p>CT angiogram is gold standard. D-dimer often elevated. Pulse deficits in 15-30%. Widened
                        mediastinum on CXR present in only 60-70% of cases.</p>
                </div>
                <div class="nav-buttons">
                    <button class="btn btn-secondary" data-on-click="prevSlide()"><i class="fas fa-arrow-left"></i>
                        Previous</button>
                    <button class="btn" data-on-click="nextSlide()">Next <i class="fas fa-arrow-right"></i></button>
                </div>
            </div>
        </div>
    </div>

    <!-- Slide 16: Pulmonary Embolism -->
    <div class="slide" id="slide16">
        <div class="container">
            <div class="header">
                <h1>Pulmonary Embolism</h1>
                <p>The Great Masquerader</p>
            </div>
            <div class="content">
                <h2 class="section-title">Risk Stratification & Management</h2>
                <div class="grid grid-cols-2 gap-6">
                    <div class="bg-blue-50 p-6 rounded-lg">
                        <h3 class="font-bold text-xl mb-3 text-blue-800"><i class="fas fa-lungs mr-2"></i>Clinical
                            Presentation</h3>
                        <ul class="space-y-2">
                            <li><strong>• Dyspnea:</strong> Most common symptom (73%)</li>
                            <li><strong>• Pleuritic chest pain:</strong> 66% of cases</li>
                            <li><strong>• Tachycardia:</strong> >100 bpm</li>
                            <li><strong>• Tachypnea:</strong> >16 breaths/min</li>
                            <li><strong>• Hemoptysis:</strong> Less common (13%)</li>
                        </ul>
                    </div>
                    <div class="bg-green-50 p-6 rounded-lg">
                        <h3 class="font-bold text-xl mb-3 text-green-800"><i class="fas fa-calculator mr-2"></i>PESI
                            Score</h3>
                        <ul class="space-y-2">
                            <li><strong>• Age >80:</strong> 1 point</li>
                            <li><strong>• Cancer history:</strong> 1 point</li>
                            <li><strong>• Heart failure:</strong> 1 point</li>
                            <li><strong>• Chronic lung disease:</strong> 1 point</li>
                            <li><strong>• Pulse >110:</strong> 1 point</li>
                            <li><strong>• SBP &lt;100:</strong> 1 point</li>
                            <li><strong>• Respiratory rate >30:</strong> 2 points</li>
                            <li><strong>• Temperature &lt;36°C:</strong> 1 point</li>
                            <li><strong>• Altered mental status:</strong> 1 point</li>
                            <li><strong>• Arterial oxygen saturation &lt;90%:</strong> 2 points</li>
                        </ul>
                    </div>
                </div>
                <div class="highlight-box mt-6">
                    <h3 class="font-bold text-lg"><i class="fas fa-pills"></i> Treatment</h3>
                    <p>Anticoagulation (heparin/LMWH) for all. Thrombolytics for massive PE with shock. Surgical
                        embolectomy or catheter-directed therapy for high-risk cases.</p>
                </div>
                <div class="nav-buttons">
                    <button class="btn btn-secondary" data-on-click="prevSlide()"><i class="fas fa-arrow-left"></i>
                        Previous</button>
                    <button class="btn" data-on-click="nextSlide()">Next <i class="fas fa-arrow-right"></i></button>
                </div>
            </div>
        </div>
    </div>

    <!-- Slide 17: Pericardial Disease -->
    <div class="slide" id="slide17">
        <div class="container">
            <div class="header">
                <h1>Pericardial Disease</h1>
                <p>Tamponade & Pericarditis</p>
            </div>
            <div class="content">
                <h2 class="section-title">Cardiac Tamponade Diagnosis</h2>
                <div class="grid grid-cols-2 gap-6">
                    <div class="bg-red-50 p-6 rounded-lg border-l-4 border-red-500">
                        <h3 class="font-bold text-xl mb-3 text-red-800"><i class="fas fa-compress-alt mr-2"></i>Beck's
                            Triad</h3>
                        <ul class="space-y-2">
                            <li><strong>• Hypotension:</strong> Low blood pressure</li>
                            <li><strong>• JVD:</strong> Elevated jugular venous pressure</li>
                            <li><strong>• Muffled heart sounds:</strong> Distant or absent</li>
                            <li><strong>• Pulsus paradoxus:</strong> >10 mmHg drop on inspiration</li>
                            <li><strong>• Tachycardia:</strong> Compensatory response</li>
                        </ul>
                    </div>
                    <div class="bg-orange-50 p-6 rounded-lg">
                        <h3 class="font-bold text-xl mb-3 text-orange-800"><i
                                class="fas fa-stethoscope mr-2"></i>Pericarditis</h3>
                        <ul class="space-y-2">
                            <li><strong>• Pleuritic chest pain:</strong> Worse with inspiration</li>
                            <li><strong>• Friction rub:</strong> Classic finding</li>
                            <li><strong>• Diffuse ST elevation:</strong> ECG changes</li>
                            <li><strong>• PR depression:</strong> Reciprocal to ST elevation</li>
                            <li><strong>• Treatment:</strong> NSAIDs, colchicine</li>
                        </ul>
                    </div>
                </div>
                <div class="highlight-box mt-6">
                    <h3 class="font-bold text-lg"><i class="fas fa-procedures"></i> Management</h3>
                    <p>Cardiac tamponade requires emergent pericardiocentesis. Echocardiography guides needle placement.
                        Pericarditis is usually viral and self-limited.</p>
                </div>
                <div class="nav-buttons">
                    <button class="btn btn-secondary" data-on-click="prevSlide()"><i class="fas fa-arrow-left"></i>
                        Previous</button>
                    <button class="btn" data-on-click="nextSlide()">Next <i class="fas fa-arrow-right"></i></button>
                </div>
            </div>
        </div>
    </div>

    <!-- Slide 18: Non-Cardiac Causes -->
    <div class="slide" id="slide18">
        <div class="container">
            <div class="header">
                <h1>Non-Cardiac Causes</h1>
                <p>Mimics of Cardiac Pain</p>
            </div>
            <div class="content">
                <h2 class="section-title">Common Chest Pain Mimics</h2>
                <div class="grid grid-cols-2 gap-6">
                    <div class="bg-blue-50 p-6 rounded-lg">
                        <h3 class="font-bold text-xl mb-3 text-blue-800"><i class="fas fa-lungs mr-2"></i>Pulmonary
                            Causes</h3>
                        <ul class="space-y-2">
                            <li><strong>• Pneumonia:</strong> Pleuritic pain, fever, cough</li>
                            <li><strong>• Pneumothorax:</strong> Sudden onset, dyspnea</li>
                            <li><strong>• Pleuritis:</strong> Worse with deep inspiration</li>
                            <li><strong>• Pulmonary hypertension:</strong> Exertional chest pain</li>
                        </ul>
                    </div>
                    <div class="bg-green-50 p-6 rounded-lg">
                        <h3 class="font-bold text-xl mb-3 text-green-800"><i
                                class="fas fa-utensils mr-2"></i>Gastrointestinal</h3>
                        <ul class="space-y-2">
                            <li><strong>• GERD:</strong> Burning pain, worse supine</li>
                            <li><strong>• Esophageal spasm:</strong> Severe, crushing pain</li>
                            <li><strong>• Boerhaave syndrome:</strong> Vomiting + chest pain</li>
                            <li><strong>• Cholecystitis:</strong> Right upper quadrant radiation</li>
                        </ul>
                    </div>
                </div>
                <div class="highlight-box mt-6">
                    <h3 class="font-bold text-lg"><i class="fas fa-brain"></i> Musculoskeletal & Other</h3>
                    <p>Costochondritis, herpes zoster, anxiety/panic attacks, and rib fractures can all mimic cardiac
                        chest pain. Always rule out life-threats first.</p>
                </div>
                <div class="nav-buttons">
                    <button class="btn btn-secondary" data-on-click="prevSlide()"><i class="fas fa-arrow-left"></i>
                        Previous</button>
                    <button class="btn" data-on-click="nextSlide()">View Summary <i class="fas fa-arrow-right"></i></button>
                </div>
            </div>
        </div>
    </div>

    <!-- Slide 19: Summary -->
    <div class="slide" id="slide19">
        <div class="container">
            <div class="header">
                <h1><i class="fas fa-clipboard-check"></i> Summary</h1>
                <p>Key Takeaways</p>
            </div>
            <div class="content">
                <h2 class="section-title">Essential Points to Remember</h2>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-8">
                    <div class="bg-red-50 p-6 rounded-lg border-l-4 border-red-500">
                        <h3 class="font-bold text-lg text-red-800 mb-2">The "Big Six" Killers</h3>
                        <ul class="space-y-2 text-gray-700">
                            <li><i class="fas fa-check-circle text-red-500 mr-2"></i>ACS (STEMI/NSTEMI)</li>
                            <li><i class="fas fa-check-circle text-red-500 mr-2"></i>Aortic Dissection</li>
                            <li><i class="fas fa-check-circle text-red-500 mr-2"></i>Pulmonary Embolism</li>
                            <li><i class="fas fa-check-circle text-red-500 mr-2"></i>Tension Pneumothorax</li>
                            <li><i class="fas fa-check-circle text-red-500 mr-2"></i>Cardiac Tamponade</li>
                            <li><i class="fas fa-check-circle text-red-500 mr-2"></i>Esophageal Rupture</li>
                        </ul>
                    </div>
                    <div>
                        <div class="bg-blue-50 p-6 rounded-lg border-l-4 border-blue-500 mb-4">
                            <h3 class="font-bold text-lg text-blue-800 mb-2">Diagnostic Strategy</h3>
                            <p class="text-gray-700">ECG within 10 mins is critical. Use HEART score for risk
                                stratification. Don't rely solely on a single troponin.</p>
                        </div>
                        <div class="bg-green-50 p-6 rounded-lg border-l-4 border-green-500">
                            <h3 class="font-bold text-lg text-green-800 mb-2">Management</h3>
                            <p class="text-gray-700">Stabilize ABCs. Give early aspirin for suspected ACS. Use anticoagulation for PE when the diagnosis is likely and bleeding risk is acceptable. Get urgent surgical or specialty escalation for dissection or tamponade.</p>
                        </div>
                    </div>
                </div>

                <div class="text-center">
                    <button class="btn btn-primary text-xl px-8 py-4 pulse" data-on-click="showSlide(20)">
                        Take the Quiz <i class="fas fa-clipboard-question ml-2"></i>
                    </button>
                </div>

                <div class="nav-buttons mt-8">
                    <button class="btn btn-secondary" data-on-click="prevSlide()"><i class="fas fa-arrow-left"></i>
                        Previous</button>
                </div>
            </div>
        </div>
    </div>

    <!-- Slide 20: MCQ 1 -->
    <div class="slide" id="slide20">
        <div class="container">
            <div class="header">
                <h1>Quiz Question 1</h1>
                <p>Test Your Knowledge</p>
            </div>
            <div class="content">
                <h2 class="section-title">A 55-year-old male presents with sudden onset tearing chest pain radiating to
                    the back. Blood pressure is 180/90 in right arm and 140/80 in left arm. What is the most likely
                    diagnosis?</h2>
                <div class="space-y-3 mt-6">
                    <div class="quiz-option" data-on-click="selectQuizAnswer(this, 0, 1)">
                        <span class="font-bold mr-3">A.</span>
                        <div>Aortic Dissection</div>
                    </div>
                    <div class="quiz-option" data-on-click="selectQuizAnswer(this, 1, 1)">
                        <span class="font-bold mr-3">B.</span>
                        <div>Acute Coronary Syndrome (ACS)</div>
                    </div>
                    <div class="quiz-option" data-on-click="selectQuizAnswer(this, 2, 1)">
                        <span class="font-bold mr-3">C.</span>
                        <div>Pulmonary Embolism</div>
                    </div>
                    <div class="quiz-option" data-on-click="selectQuizAnswer(this, 3, 1)">
                        <span class="font-bold mr-3">D.</span>
                        <div>Stable Angina</div>
                    </div>
                </div>
                <div id="quizFeedback1" class="quiz-feedback mt-4 mb-4" style="display: none;"></div>
                <div id="quizExplanation1" class="quiz-explanation mt-6" style="display: none;">
                    <h4>Correct! Aortic dissection</h4>
                    <p>Correct. Classic presentation of aortic dissection includes sudden tearing chest pain radiating
                        to the back, pulse/blood pressure differentials between extremities, and potential neurological
                        deficits. This is a surgical emergency requiring immediate cardiothoracic consultation.</p>
                </div>
                <div class="flex justify-between mt-8">
                    <button class="btn btn-secondary" data-on-click="prevSlide()"><i class="fas fa-arrow-left"></i>
                        Previous</button>
                    <button class="btn" data-on-click="nextSlide()" id="nextBtn1" style="display: none;">Next Question <i
                            class="fas fa-arrow-right"></i></button>
                </div>
            </div>
        </div>
    </div>

    <!-- Slide 21: MCQ 2 -->
    <div class="slide" id="slide21">
        <div class="container">
            <div class="header">
                <h1>Quiz Question 2</h1>
                <p>Test Your Knowledge</p>
            </div>
            <div class="content">
                <h2 class="section-title">A 45-year-old female presents with acute onset dyspnea and pleuritic chest
                    pain. ECG shows sinus tachycardia. D-dimer is elevated. What diagnostic test should be performed
                    next?</h2>
                <div class="space-y-3 mt-6">
                    <div class="quiz-option" data-on-click="selectQuizAnswer(this, 0, 2)">
                        <span class="font-bold mr-3">A.</span>
                        <div>Repeat ECG immediately</div>
                    </div>
                    <div class="quiz-option" data-on-click="selectQuizAnswer(this, 1, 2)">
                        <span class="font-bold mr-3">B.</span>
                        <div>Obtain posterior ECG leads</div>
                    </div>
                    <div class="quiz-option" data-on-click="selectQuizAnswer(this, 2, 2)">
                        <span class="font-bold mr-3">C.</span>
                        <div>Discharge home</div>
                    </div>
                    <div class="quiz-option" data-on-click="selectQuizAnswer(this, 3, 2)">
                        <span class="font-bold mr-3">D.</span>
                        <div>Consult Psychiatry</div>
                    </div>
                </div>
                <div id="quizFeedback2" class="quiz-feedback mt-4 mb-4" style="display: none;"></div>
                <div id="quizExplanation2" class="quiz-explanation mt-6" style="display: none;">
                    <h4>Correct! CT pulmonary angiogram</h4>
                    <p>Correct. This presentation is highly concerning for pulmonary embolism. CTA is the diagnostic
                        test of choice for PE when clinical suspicion is moderate-high. D-dimer is sensitive but not
                        specific, and further imaging is required for diagnosis.</p>
                </div>
                <div class="flex justify-between mt-8">
                    <button class="btn btn-secondary" data-on-click="prevSlide()"><i class="fas fa-arrow-left"></i>
                        Previous</button>
                    <button class="btn" data-on-click="nextSlide()" id="nextBtn2" style="display: none;">Next Question <i
                            class="fas fa-arrow-right"></i></button>
                </div>
            </div>
        </div>
    </div>

    <!-- Slide 22: MCQ 3 -->
    <div class="slide" id="slide22">
        <div class="container">
            <div class="header">
                <h1>Quiz Question 3</h1>
                <p>Test Your Knowledge</p>
            </div>
            <div class="content">
                <h2 class="section-title">A patient presents with low-risk chest pain. ECG is normal, troponins are
                    negative. HEART score is calculated as 2. What is the most appropriate disposition?</h2>
                <div class="space-y-3 mt-6">
                    <div class="quiz-option" data-on-click="selectQuizAnswer(this, 0, 3)">
                        <span class="font-bold mr-3">A.</span>
                        <div>Immediate cardiac catheterization</div>
                    </div>
                    <div class="quiz-option" data-on-click="selectQuizAnswer(this, 1, 3)">
                        <span class="font-bold mr-3">B.</span>
                        <div>Admission to telemetry unit</div>
                    </div>
                    <div class="quiz-option" data-on-click="selectQuizAnswer(this, 2, 3)">
                        <span class="font-bold mr-3">C.</span>
                        <div>Discharge home with follow-up</div>
                    </div>
                    <div class="quiz-option" data-on-click="selectQuizAnswer(this, 3, 3)">
                        <span class="font-bold mr-3">D.</span>
                        <div>Stress testing in the ED</div>
                    </div>
                </div>
                <div id="quizFeedback3" class="quiz-feedback mt-4 mb-4" style="display: none;"></div>
                <div id="quizExplanation3" class="quiz-explanation mt-6" style="display: none;">
                    <h4>Correct! Discharge home with follow-up</h4>
                    <p>Correct. For patients with low-risk chest pain, normal ECG, and negative troponins, a HEART
                        score of 0-3 supports low short-term risk when paired with clinical reassessment and follow-up.
                        Patients with confirmed NSTEMI still require admission regardless of score.</p>
                </div>
                <div class="flex justify-between mt-8">
                    <button class="btn btn-secondary" data-on-click="prevSlide()"><i class="fas fa-arrow-left"></i>
                        Previous</button>
                    <button class="btn" data-on-click="nextSlide()" id="nextBtn3" style="display: none;">Next Question <i
                            class="fas fa-arrow-right"></i></button>
                </div>
            </div>
        </div>
    </div>

    <!-- Slide 23: MCQ 4 -->
    <div class="slide" id="slide23">
        <div class="container">
            <div class="header">
                <h1>Quiz Question 4</h1>
                <p>Test Your Knowledge</p>
            </div>
            <div class="content">
                <h2 class="section-title">Which finding is most concerning for cardiac tamponade?</h2>
                <div class="space-y-3 mt-6">
                    <div class="quiz-option" data-on-click="selectQuizAnswer(this, 0, 4)">
                        <span class="font-bold mr-3">A.</span>
                        <div>ST segment elevation on ECG</div>
                    </div>
                    <div class="quiz-option" data-on-click="selectQuizAnswer(this, 1, 4)">
                        <span class="font-bold mr-3">B.</span>
                        <div>Elevated troponin levels</div>
                    </div>
                    <div class="quiz-option" data-on-click="selectQuizAnswer(this, 2, 4)">
                        <span class="font-bold mr-3">C.</span>
                        <div>Hypotension with clear lung sounds</div>
                    </div>
                    <div class="quiz-option" data-on-click="selectQuizAnswer(this, 3, 4)">
                        <span class="font-bold mr-3">D.</span>
                        <div>Pulsus paradoxus >15 mmHg</div>
                    </div>
                </div>
                <div id="quizFeedback4" class="quiz-feedback mt-4 mb-4" style="display: none;"></div>
                <div id="quizExplanation4" class="quiz-explanation mt-6" style="display: none;">
                    <h4>Correct! Pulsus paradoxus >15 mmHg</h4>
                    <p>Correct. Pulsus paradoxus (inspiratory drop in systolic BP >10-12 mmHg) is highly specific for
                        cardiac tamponade. Beck's triad includes hypotension, JVD, and muffled heart sounds. Tamponade
                        requires emergent pericardiocentesis.</p>
                </div>
                <div class="flex justify-between mt-8">
                    <button class="btn btn-secondary" data-on-click="prevSlide()"><i class="fas fa-arrow-left"></i>
                        Previous</button>
                    <button class="btn" data-on-click="nextSlide()" id="nextBtn4" style="display: none;">Next Question <i
                            class="fas fa-arrow-right"></i></button>
                </div>
            </div>
        </div>
    </div>

    <!-- Slide 24: MCQ 5 -->
    <div class="slide" id="slide24">
        <div class="container">
            <div class="header">
                <h1>Quiz Question 5</h1>
                <p>Test Your Knowledge</p>
            </div>
            <div class="content">
                <h2 class="section-title">A patient presents with STEMI. The nearest PCI-capable hospital is 2 hours
                    away by ground transport. What is the most appropriate initial management?</h2>
                <div class="space-y-3 mt-6">
                    <div class="quiz-option" data-on-click="selectQuizAnswer(this, 0, 5)">
                        <span class="font-bold mr-3">A.</span>
                        <div>Transfer for PCI without fibrinolytics</div>
                    </div>
                    <div class="quiz-option" data-on-click="selectQuizAnswer(this, 1, 5)">
                        <span class="font-bold mr-3">B.</span>
                        <div>Administer fibrinolytics immediately</div>
                    </div>
                    <div class="quiz-option" data-on-click="selectQuizAnswer(this, 2, 5)">
                        <span class="font-bold mr-3">C.</span>
                        <div>Conservative management with antiplatelets only</div>
                    </div>
                    <div class="quiz-option" data-on-click="selectQuizAnswer(this, 3, 5)">
                        <span class="font-bold mr-3">D.</span>
                        <div>Wait for helicopter transport</div>
                    </div>
                </div>
                <div id="quizFeedback5" class="quiz-feedback mt-4 mb-4" style="display: none;"></div>
                <div id="quizExplanation5" class="quiz-explanation mt-6" style="display: none;">
                    <h4>Correct! Administer fibrinolytics immediately</h4>
                    <p>Correct. For STEMI when PCI is not available within 120 minutes, fibrinolytics should be
                        administered immediately. Door-to-needle time should be &lt;30 minutes. PCI is preferred when
                            available within 90-120 minutes.</p>
                </div>
                <div class="flex justify-between mt-8">
                    <button class="btn btn-secondary" data-on-click="prevSlide()"><i class="fas fa-arrow-left"></i>
                        Previous</button>
                    <button class="btn" data-on-click="nextSlide()" id="nextBtn5" style="display: none;">Complete Course <i
                            class="fas fa-trophy"></i></button>
                </div>
            </div>
        </div>
    </div>

    <!-- Slide 25: References & Completion -->
    <div class="slide" id="slide25">
        <div class="container">
            <div class="header">
                <h1>Course Completed!</h1>
                <p>Chest Pain Evaluation - References & Final Assessment</p>
            </div>
            <div class="content">
                <h2 class="section-title">Key Guidelines and Studies</h2>
                <div class="grid grid-cols-2 gap-6 mb-8">
                    <div class="bg-blue-50 p-4 rounded-lg">
                        <h4 class="font-bold text-blue-800">AHA/ACC Chest Pain & ACS Guidance</h4>
                        <ul class="space-y-1 text-sm">
                            <li>• Risk stratification algorithms</li>
                            <li>• hs-troponin testing pathways</li>
                            <li>• Reperfusion and invasive strategy timing</li>
                        </ul>
                    </div>
                    <div class="bg-green-50 p-4 rounded-lg">
                        <h4 class="font-bold text-green-800">HEART / EDACS / PE Pretest Tools</h4>
                        <ul class="space-y-1 text-sm">
                            <li>• HEART Pathway validation</li>
                            <li>• Safe discharge with serial hs-troponin</li>
                            <li>• Wells/PERC-guided PE evaluation</li>
                        </ul>
                    </div>
                </div>

                <div class="text-center">
                    <div class="bg-green-50 p-8 rounded-lg mb-6">
                        <i class="fas fa-trophy text-6xl text-green-600 mb-4"></i>
                        <h2 class="text-2xl font-bold text-green-800 mb-2">Congratulations!</h2>
                        <p class="text-lg text-green-700">You have successfully completed the Chest Pain Evaluation
                            course.</p>
                    </div>
                    <button class="btn" data-on-click="handleCourseCompletion()">Complete Course</button>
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
                                <td style="padding:0.75rem; border-bottom:1px solid #e5e7eb; width:34%;"><strong>Ischemic ECG or unstable vitals</strong></td>
                                <td style="padding:0.75rem; border-bottom:1px solid #e5e7eb;">Activate ACS pathway and escalate immediately</td>
                            </tr>
                            <tr>
                                <td style="padding:0.75rem; border-bottom:1px solid #e5e7eb; width:34%;"><strong>Dissection, PE, or alternate killer suspected</strong></td>
                                <td style="padding:0.75rem; border-bottom:1px solid #e5e7eb;">Pause reflex anticoagulation and redirect the workup</td>
                            </tr>
                            <tr>
                                <td style="padding:0.75rem; border-bottom:1px solid #e5e7eb; width:34%;"><strong>Low-risk serial negative testing</strong></td>
                                <td style="padding:0.75rem; border-bottom:1px solid #e5e7eb;">Use structured observation or documented follow-up plan</td>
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
                    <button class="btn" data-on-click="resetPresentation()">Restart Course <i
                            class="fas fa-redo"></i></button>
                </div>
            </div>
        </div>
    </div>

    <script nonce="<?php echo $cspNonce; ?>">let currentSlide = 1;
        const totalSlides = 25;

        function selectQuizAnswer(element, selectedIndex, questionNumber) {
            const options = element.parentNode.querySelectorAll('.quiz-option');
            const correctAnswers = [1, 1, 2, 3, 1]; // Correct answers for questions 1-5 (0-indexed: B, B, C, D, B)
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

        function showCopyrightInfo() {
            alert('© 2026 Emergency Medicine Education Platform\n\nAll content is for educational purposes only and is not intended as medical advice.\n\nCreated by AAliMD 🇸🇦\n\nReferences and guidelines cited are current as of 2026.');
        }

        // Function to update the progress bar
        function updateProgress() {
            const progressFill = document.querySelector('.progress-fill');
            const percentage = ((currentSlide - 1) / (totalSlides - 1)) * 100;
            progressFill.style.width = `${percentage}%`;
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

        // Function to show detailed information for each differential
        function showDetails(type) {
            const detailsContainer = document.getElementById('details');
            let content = '';
            switch (type) {
                case 'acs':
                    content = `<div class="p-4 bg-red-50 rounded-lg border-l-4 border-red-500">
                                <h3 class="font-bold text-xl text-red-700 mb-2">Acute Coronary Syndrome (ACS)</h3>
                                <p><strong>Key Features:</strong> Substernal pressure, radiating to arm/jaw, dyspnea, diaphoresis. Worsened by exertion. Relieved by nitroglycerin (though this is non-specific).</p>
                                <p><strong>ECG:</strong> ST elevation/depression, dynamic T-wave inversion, or other concordant ischemic changes. New LBBB alone is not diagnostic.</p>
                                <p><strong>Diagnosis:</strong> ECG changes and/or positive troponin delta.</p></div>`;
                    break;
                case 'tamponade':
                    content = `<div class="p-4 bg-blue-50 rounded-lg border-l-4 border-blue-500">
                                <h3 class="font-bold text-xl text-blue-700 mb-2">Pericardial Tamponade</h3>
                                <p><strong>Key Features:</strong> Beck's Triad (Hypotension, JVD, Muffled Heart Sounds), pulsus paradoxus, dyspnea.</p>
                                <p><strong>ECG:</strong> Low voltage, electrical alternans.</p>
                                <p><strong>Diagnosis:</strong> POCUS showing pericardial effusion with signs of RV collapse.</p></div>`;
                    break;
                case 'dissection':
                    content = `<div class="p-4 bg-gray-50 rounded-lg border-l-4 border-gray-800">
                                <h3 class="font-bold text-xl text-gray-700 mb-2">Aortic Dissection</h3>
                                <p><strong>Key Features:</strong> Sudden, severe "tearing" or "ripping" pain radiating to the back. Pulse or BP differential between arms. Neurological deficits.</p>
                                <p><strong>CXR:</strong> May show widened mediastinum, but a normal film does not exclude dissection.</p>
                                <p><strong>Diagnosis:</strong> CTA Chest is the gold standard.</p></div>`;
                    break;
                case 'pe':
                    content = `<div class="p-4 bg-green-50 rounded-lg border-l-4 border-green-500">
                                <h3 class="font-bold text-xl text-green-700 mb-2">Pulmonary Embolism (PE)</h3>
                                <p><strong>Key Features:</strong> Pleuritic chest pain, dyspnea, hypoxia, tachycardia. Risk factors (e.g., recent surgery, immobility, cancer).</p>
                                <p><strong>ECG:</strong> Sinus tachycardia is most common. S1Q3T3 is classic but rare.</p>
                                <p><strong>Diagnosis:</strong> CTA Chest is the gold standard.</p></div>`;
                    break;
                case 'ptx':
                    content = `<div class="p-4 bg-gray-50 rounded-lg border-l-4 border-gray-500">
                                <h3 class="font-bold text-xl text-gray-700 mb-2">Tension Pneumothorax</h3>
                                <p><strong>Key Features:</strong> Sudden onset pleuritic pain, severe dyspnea, tracheal deviation (late sign), hypotension, unilateral absent breath sounds.</p>
                                <p><strong>Diagnosis:</strong> Primarily clinical. POCUS or CXR can confirm. Do not delay treatment for imaging.</p></div>`;
                    break;
                case 'esophageal':
                    content = `<div class="p-4 bg-purple-50 rounded-lg border-l-4 border-purple-500">
                                <h3 class="font-bold text-xl text-purple-700 mb-2">Esophageal Rupture (Boerhaave's)</h3>
                                <p><strong>Key Features:</strong> Mackler's Triad (Vomiting, Chest Pain, Subcutaneous Emphysema). Often after forceful retching. Hamman's Crunch on auscultation.</p>
                                <p><strong>CXR:</strong> Pneumomediastinum, pleural effusion.</p>
                                <p><strong>Diagnosis:</strong> CT scan or contrast esophagram.</p></div>`;
                    break;
            }
            detailsContainer.innerHTML = content;
            detailsContainer.scrollIntoView({ behavior: 'smooth', block: 'center' });
        }

        // Function to show HEART score details
        function showHeartDetails(type) {
            const detailsContainer = document.getElementById('details-heart');
            let content = '';
            switch (type) {
                case 'history':
                    content = `<div class="p-4 bg-blue-50 rounded-lg border-l-4 border-blue-500">
                                <h3 class="font-bold text-xl text-blue-700 mb-2">History Scoring</h3>
                                <p><strong>+2:</strong> Highly suspicious (e.g., classic substernal pressure radiating to arm).</p>
                                <p><strong>+1:</strong> Moderately suspicious (e.g., chest pain with some classic features).</p>
                                <p><strong>+0:</strong> Slightly or non-suspicious.</p></div>`;
                    break;
                case 'ecg':
                    content = `<div class="p-4 bg-green-50 rounded-lg border-l-4 border-green-500">
                                <h3 class="font-bold text-xl text-green-700 mb-2">ECG Scoring</h3>
                                <p><strong>+2:</strong> Significant ST-depression.</p>
                                <p><strong>+1:</strong> Non-specific repolarization disturbance (e.g., minor ST depression, TWI).</p>
                                <p><strong>+0:</strong> Normal ECG.</p></div>`;
                    break;
                case 'age':
                    content = `<div class="p-4 bg-yellow-50 rounded-lg border-l-4 border-yellow-500">
                                <h3 class="font-bold text-xl text-yellow-700 mb-2">Age Scoring</h3>
                                <p><strong>+2:</strong> ≥ 65 years.</p>
                                <p><strong>+1:</strong> 45 - 64 years.</p>
                                <p><strong>+0:</strong> < 45 years.</p></div>`;
                    break;
                case 'risk':
                    content = `<div class="p-4 bg-purple-50 rounded-lg border-l-4 border-purple-500">
                                <h3 class="font-bold text-xl text-purple-700 mb-2">Risk Factor Scoring</h3>
                                <p>Atherosclerotic risk factors: Diabetes, smoking, hypertension, hyperlipidemia, family history, obesity.</p>
                                <p><strong>+2:</strong> Known atherosclerotic disease OR ≥3 risk factors.</p>
                                <p><strong>+1:</strong> 1 or 2 risk factors.</p>
                                <p><strong>+0:</strong> No known risk factors.</p></div>`;
                    break;
                case 'troponin':
                    content = `<div class="p-4 bg-red-50 rounded-lg border-l-4 border-red-500">
                                <h3 class="font-bold text-xl text-red-700 mb-2">Troponin Scoring</h3>
                                <p><strong>+2:</strong> > 3x upper limit of normal.</p>
                                <p><strong>+1:</strong> 1 - 3x upper limit of normal.</p>
                                <p><strong>+0:</strong> < upper limit of normal.</p></div>`;
                    break;
            }
            detailsContainer.innerHTML = content;
            detailsContainer.scrollIntoView({ behavior: 'smooth', block: 'center' });
        }


        function closeAuthorBox() {
            const authorBox = document.getElementById('author-box');
            if (authorBox) authorBox.style.display = 'none';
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
            const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content');

            // Validate course ID
            if (!courseId) {
                alert('Course ID not found. Please refresh the page and try again.');
                return;
            }

            // Use the standardized completion function
            if (typeof window.markCourseAsCompleted === 'function') {
                window.markCourseAsCompleted(courseId, csrfToken);
            } else {
                console.error('markCourseAsCompleted not defined');
                alert('Error: Completion function missing.');
            }
        }



        function showSuccessMessage(message) {
            alert("🎉 " + message + " \n\nYou can now view your progress in the dashboard!");
            setTimeout(() => {
                window.location.href = "../../student/courses.php";
            }, 2000);
        }

        // Initialize course on page load
        document.addEventListener('DOMContentLoaded', () => {

            // Hide all slides first
            document.querySelectorAll('.slide').forEach(slide => {
                slide.style.display = 'none';
                slide.classList.remove('active');
            });

            // Ensure first slide is visible
            const firstSlide = document.getElementById('slide1');
            if (firstSlide) {
                firstSlide.classList.add('active');
                firstSlide.style.display = 'flex';
            }

            // Initialize current slide
            currentSlide = 1;
            updateProgress();

            // Show author box
            const authorBox = document.getElementById('author-box');
            if (authorBox) authorBox.style.display = 'flex';

            // Ensure all content is visible
            const containers = document.querySelectorAll('.container, .content');
            containers.forEach(el => {
                el.style.visibility = 'visible';
                el.style.opacity = '1';
            });
        });
    </script>

</body>

</html>
