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
$courseTitle = 'Cardiac Resuscitation Essentials';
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
    <!-- Font Awesome 6 -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <!-- Using local production-ready Tailwind CSS -->
    <link rel="stylesheet" href="../../css/tailwind.min.css">
    <script nonce="<?php echo $cspNonce; ?>" src="../../assets/script.js?v=2.4"></script>
    <style>
        /* CSS Custom Properties for theming */
        :root {
            --primary: #ef4444;
            /* Bright Red for Cardiac Resuscitation theme */
            --secondary: #f87171;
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
            background: linear-gradient(135deg, #0f172a, #ef4444);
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
        .dark-mode .text-gray-800 {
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
        .dark-mode .text-indigo-500 {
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
            box-shadow: 0 4px 6px rgba(0,0,0,0.1);
            transition: all 0.3s ease;
            color: var(--gray-700);
        }

        .theme-toggle-btn:hover {
            transform: scale(1.1);
        }

        /* Pass the current course ID to JavaScript */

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
            box-shadow: 0 12px 24px rgba(220, 38, 38, 0.15);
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
            box-shadow: 0 4px 15px rgba(220, 38, 38, 0.3);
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

        .quiz-option.correct:not(.selected) {
            background-color: #f0fdf4;
            border-color: #22c55e;
            color: #166534;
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
                opacity: 1;
            }

            50% {
                opacity: 0.5;
            }
        }

        .pulse {
            animation: pulse 2s infinite cubic-bezier(0.4, 0, 0.6, 1);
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
            box-shadow: 0 4px 12px rgba(var(--primary-rgb, 239, 68, 68), 0.4);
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
            box-shadow: 0 4px 12px rgba(var(--primary-rgb, 239, 68, 68), 0.4);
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

            /* Improve link handling for mobile */
            a {
                display: inline-block;
                padding: 8px 12px;
                min-height: 44px;
                min-width: 44px;
                touch-action: manipulation;
                -webkit-tap-highlight-color: rgba(0, 0, 0, 0);
                text-decoration: none;
                position: relative;
                z-index: 1;
            }

            /* Special handling for icon cards to make them more touch-friendly */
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

            /* Make quiz options larger for mobile */
            .quiz-option {
                padding: 16px;
                min-height: 60px;
                display: flex;
                align-items: center;
                touch-action: manipulation;
            }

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
            box-shadow: 0 4px 12px rgba(var(--primary-rgb, 239, 68, 68), 0.4);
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
    <div class="progress-bar">
        <div class="progress-fill"></div>
    </div>

    <!-- Slide 1: Title Slide -->
    <div class="slide active" id="slide1">
        <div class="container">
            <div class="header">
                <h1><i class="fas fa-heartbeat pulse"></i> <?php echo htmlspecialchars($courseTitle); ?></h1>
                <p><?php echo htmlspecialchars($courseSubtitle); ?> | <?php echo $courseYear; ?> Edition</p>
                <p>Evidence-Based Practice in Emergency Medicine</p>
            </div>
            <div class="content">
                <h2 class="section-title">Advanced Cardiac Life Support (ACLS)</h2>
                <p class="text-lg text-gray-600 mb-6">Cardiac resuscitation represents one of medicine's most
                    time-critical interventions. This course provides evidence-based guidelines for systematic cardiac
                    arrest management, from recognition through post-resuscitation care.</p>
                <div class="highlight-box">
                    <h3>Course Objectives</h3>
                    <p>Master the scientific principles and clinical applications of cardiac resuscitation through
                        evidence-based guidelines and systematic progression from basic concepts to advanced clinical
                        scenarios.</p>
                </div>
                <div class="nav-buttons">
                    <div></div>
                    <button class="btn" data-on-click="nextSlide()">Begin Evidence-Based Learning <i
                            class="fas fa-arrow-right"></i></button>
                </div>
            </div>
        </div>
    </div>

    <!-- Slide 2: Evidence-Based Foundation -->
    <div class="slide" id="slide2">
        <div class="container">
            <div class="header">
                <h1>Evidence-Based Foundation</h1>
                <p>Scientific Basis for Cardiac Resuscitation</p>
            </div>
            <div class="content">
                <h2 class="section-title">Why Evidence Matters in Cardiac Resuscitation</h2>
                <p class="text-lg text-gray-600 mb-6">Cardiac arrest outcomes depend on rapid, evidence-based
                    interventions. Systematic review of clinical trials and guideline development ensures optimal
                    patient survival and neurological outcomes.</p>
                <div class="grid grid-cols-2 gap-6">
                    <div class="bg-blue-50 p-6 rounded-lg">
                        <h3 class="font-bold text-xl mb-3 text-blue-800"><i
                                class="fas fa-microscope mr-2"></i>Scientific Evidence</h3>
                        <ul class="space-y-2">
                            <li><strong>RCTs & Meta-analyses:</strong> High-level evidence for CPR quality</li>
                            <li><strong>Cohort Studies:</strong> Real-world survival outcomes</li>
                            <li><strong>Systematic Reviews:</strong> Comprehensive guideline development</li>
                            <li><strong>Observational Data:</strong> Long-term neurological outcomes</li>
                        </ul>
                    </div>
                    <div class="bg-green-50 p-6 rounded-lg">
                        <h3 class="font-bold text-xl mb-3 text-green-800"><i
                                class="fas fa-balance-scale mr-2"></i>Clinical Guidelines</h3>
                        <ul class="space-y-2">
                            <li><strong>2025 AHA Guidelines for CPR & ECC</strong></li>
                            <li><strong>2025 ERC/ESICM Post-Resuscitation Care Guidelines</strong></li>
                            <li><strong>2025 ILCOR Consensus on Science</strong></li>
                            <li><strong>Surviving Sepsis Campaign 2026</strong></li>
                        </ul>
                    </div>
                </div>
                <div class="highlight-box mt-6">
                    <h3>Learning Progression</h3>
                    <p>This course follows a systematic approach: from cardiac arrest recognition → high-quality CPR →
                        rhythm identification → defibrillation → pharmacology → post-arrest care. Each concept builds
                        upon previous knowledge with supporting evidence.</p>
                </div>
                <div class="nav-buttons">
                    <button class="btn btn-secondary" data-on-click="prevSlide()"><i class="fas fa-arrow-left"></i>
                        Previous</button>
                    <button class="btn" data-on-click="nextSlide()">Next: BLS vs ACLS <i
                            class="fas fa-arrow-right"></i></button>
                </div>
            </div>
        </div>
    </div>

    <!-- Slide 3: BLS vs ACLS -->
    <div class="slide" id="slide3">
        <div class="container">
            <div class="header">
                <h1>BLS vs ACLS</h1>
                <p>Foundations of Cardiac Resuscitation</p>
            </div>
            <div class="content">
                <h2 class="section-title">Basic Life Support vs Advanced Cardiac Life Support</h2>
                <div class="grid grid-cols-2 gap-6">
                    <div class="bg-blue-50 p-6 rounded-lg">
                        <h3 class="font-bold text-xl mb-3 text-blue-800"><i class="fas fa-user-md mr-2"></i>Basic Life
                            Support (BLS)</h3>
                        <ul class="space-y-2">
                            <li><strong>• Recognition:</strong> Unresponsive, no breathing</li>
                            <li><strong>• CPR:</strong> 30:2 compression-ventilation ratio</li>
                            <li><strong>• Defibrillation:</strong> AED for VF/VT</li>
                            <li><strong>• Provider:</strong> Healthcare professionals</li>
                            <li><strong>• Focus:</strong> Immediate stabilization</li>
                        </ul>
                    </div>
                    <div class="bg-red-50 p-6 rounded-lg border-l-4 border-red-500">
                        <h3 class="font-bold text-xl mb-3 text-red-800"><i class="fas fa-heartbeat mr-2"></i>Advanced
                            Cardiac Life Support (ACLS)</h3>
                        <ul class="space-y-2">
                            <li><strong>• Advanced airway:</strong> Endotracheal intubation</li>
                            <li><strong>• Rhythm monitoring:</strong> ECG interpretation</li>
                            <li><strong>• Pharmacology:</strong> Antiarrhythmics, vasopressors</li>
                            <li><strong>• Team coordination:</strong> Multiple providers</li>
                            <li><strong>• Post-arrest care:</strong> Comprehensive management</li>
                        </ul>
                    </div>
                </div>
                <div class="highlight-box mt-6">
                    <h3 class="font-bold text-lg"><i class="fas fa-balance-scale"></i> Key Principle</h3>
                    <p>BLS provides the foundation for ACLS. High-quality CPR with minimal interruptions is the
                        cornerstone of successful resuscitation.</p>
                </div>
                <div class="nav-buttons">
                    <button class="btn btn-secondary" data-on-click="prevSlide()"><i class="fas fa-arrow-left"></i>
                        Previous</button>
                    <button class="btn" data-on-click="nextSlide()">Next <i class="fas fa-arrow-right"></i></button>
                </div>
            </div>
        </div>
    </div>

    <!-- Slide 4: Cardiac Arrest Recognition -->
    <div class="slide" id="slide4">
        <div class="container">
            <div class="header">
                <h1>Cardiac Arrest Recognition</h1>
                <p>Immediate Assessment</p>
            </div>
            <div class="content">
                <h2 class="section-title">Signs of Cardiac Arrest</h2>
                <div class="grid grid-cols-2 gap-6">
                    <div class="bg-red-50 p-6 rounded-lg border-l-4 border-red-500">
                        <h3 class="font-bold text-xl mb-3 text-red-800"><i
                                class="fas fa-exclamation-triangle mr-2"></i>Immediate Recognition</h3>
                        <ul class="space-y-2">
                            <li><strong>• Unresponsive:</strong> No response to verbal/tactile stimuli</li>
                            <li><strong>• No breathing:</strong> Gasping may be present (agonal respirations)</li>
                            <li><strong>• No pulse:</strong> Check carotid/radial pulse for 10 seconds</li>
                            <li><strong>• Skin color:</strong> Pale, cyanotic, or ashen</li>
                            <li><strong>• Pupils:</strong> May be dilated and fixed</li>
                        </ul>
                    </div>
                    <div class="bg-blue-50 p-6 rounded-lg">
                        <h3 class="font-bold text-xl mb-3 text-blue-800"><i class="fas fa-clock mr-2"></i>Response
                            Sequence</h3>
                        <ul class="space-y-2">
                            <li><strong>• Activate emergency response:</strong> Call for help immediately</li>
                            <li><strong>• Start CPR:</strong> 30:2 ratio if no advanced airway</li>
                            <li><strong>• Get AED:</strong> If available, attach immediately</li>
                            <li><strong>• Advanced care:</strong> Defibrillation, medications, airway</li>
                            <li><strong>• Reassess frequently:</strong> Check for ROSC every 2 minutes</li>
                        </ul>
                    </div>
                </div>
                <div class="highlight-box mt-6">
                    <h3 class="font-bold text-lg"><i class="fas fa-brain"></i> Critical Point</h3>
                    <p>Agonal respirations (gasping) are common in cardiac arrest and should not be mistaken for normal
                        breathing. Always check pulse when patient is unresponsive.</p>
                </div>
                <div class="nav-buttons">
                    <button class="btn btn-secondary" data-on-click="prevSlide()"><i class="fas fa-arrow-left"></i>
                        Previous</button>
                    <button class="btn" data-on-click="nextSlide()">Next <i class="fas fa-arrow-right"></i></button>
                </div>
            </div>
        </div>
    </div>

    <!-- Slide 5: High-Quality CPR -->
    <div class="slide" id="slide5">
        <div class="container">
            <div class="header">
                <h1>High-Quality CPR</h1>
                <p>The Foundation of Resuscitation</p>
            </div>
            <div class="content">
                <h2 class="section-title">Evidence-Based CPR Guidelines</h2>
                <div class="grid grid-cols-2 gap-6">
                    <div class="bg-green-50 p-6 rounded-lg">
                        <h3 class="font-bold text-xl mb-3 text-green-800"><i
                                class="fas fa-hand-paper mr-2"></i>Compression Technique</h3>
                        <ul class="space-y-2">
                            <li><strong>• Rate:</strong> 100-120 compressions/minute</li>
                            <li><strong>• Depth:</strong> 2-2.4 inches (5-6 cm) in adults</li>
                            <li><strong>• Chest recoil:</strong> Complete chest wall recoil</li>
                            <li><strong>• Minimize interruptions:</strong>
                                &lt;10 seconds total per cycle</li>
                            <li><strong>• Compression fraction:</strong> >80% of resuscitation time</li>
                        </ul>
                    </div>
                    <div class="bg-blue-50 p-6 rounded-lg">
                        <h3 class="font-bold text-xl mb-3 text-blue-800"><i class="fas fa-lungs mr-2"></i>Ventilation
                            Strategy</h3>
                        <ul class="space-y-2">
                            <li><strong>• Tidal volume:</strong> 500-600 mL (6-7 mL/kg)</li>
                            <li><strong>• Ventilation rate:</strong> 8-10 breaths/minute</li>
                            <li><strong>• Advanced airway:</strong> 10 breaths/minute (asynchronous)</li>
                            <li><strong>• Avoid hyperventilation:</strong> Increases intrathoracic pressure</li>
                            <li><strong>• Waveform capnography:</strong> Target ETCO2 35-45 mmHg</li>
                        </ul>
                    </div>
                </div>
                <div class="highlight-box mt-6">
                    <h3 class="font-bold text-lg"><i class="fas fa-tachometer-alt"></i> Quality Metrics</h3>
                    <p>Monitor CPR quality with feedback devices. High-quality CPR doubles survival rates. Focus on
                        adequate depth and rate rather than speed of compressions.</p>
                </div>
                <div class="nav-buttons">
                    <button class="btn btn-secondary" data-on-click="prevSlide()"><i class="fas fa-arrow-left"></i>
                        Previous</button>
                    <button class="btn" data-on-click="nextSlide()">Next <i class="fas fa-arrow-right"></i></button>
                </div>
            </div>
        </div>
    </div>

    <!-- Slide 6: VF/VT Management -->
    <div class="slide" id="slide6">
        <div class="container">
            <div class="header">
                <h1>VF/VT Management</h1>
                <p>Shockable Rhythms</p>
            </div>
            <div class="content">
                <h2 class="section-title">Ventricular Fibrillation & Pulseless VT</h2>
                <div class="grid grid-cols-2 gap-6">
                    <div class="bg-yellow-50 p-6 rounded-lg border-l-4 border-yellow-500">
                        <h3 class="font-bold text-xl mb-3 text-yellow-800"><i class="fas fa-bolt mr-2"></i>Immediate
                            Actions</h3>
                        <ul class="space-y-2">
                            <li><strong>• Confirm arrest:</strong> Unresponsive, no pulse</li>
                            <li><strong>• Start CPR:</strong> While charging defibrillator</li>
                            <li><strong>• Defibrillate:</strong> 120-200J biphasic (360J monophasic)</li>
                            <li><strong>• Resume CPR:</strong> Immediately after shock</li>
                            <li><strong>• Epinephrine:</strong> 1 mg IV/IO every 3-5 minutes</li>
                        </ul>
                    </div>
                    <div class="bg-red-50 p-6 rounded-lg">
                        <h3 class="font-bold text-xl mb-3 text-red-800"><i class="fas fa-pills mr-2"></i>Antiarrhythmic
                            Therapy</h3>
                        <ul class="space-y-2">
                            <li><strong>• Amiodarone:</strong> 300 mg IV first dose, 150 mg subsequent</li>
                            <li><strong>• Lidocaine:</strong> 1-1.5 mg/kg IV (alternative to amiodarone)</li>
                            <li><strong>• Magnesium:</strong> 1-2 g IV for torsades de pointes</li>
                            <li><strong>• Timing:</strong> After 2nd shock if VF/VT persists</li>
                            <li><strong>• Continue CPR:</strong> During medication administration</li>
                        </ul>
                    </div>
                </div>
                <div class="highlight-box mt-6">
                    <h3 class="font-bold text-lg"><i class="fas fa-stopwatch"></i> Time Critical</h3>
                    <p>Defibrillation within 3-5 minutes of arrest onset significantly improves survival. Minimize pre-
                        and post-shock pauses in CPR.</p>
                </div>
                <div class="nav-buttons">
                    <button class="btn btn-secondary" data-on-click="prevSlide()"><i class="fas fa-arrow-left"></i>
                        Previous</button>
                    <button class="btn" data-on-click="nextSlide()">Next <i class="fas fa-arrow-right"></i></button>
                </div>
            </div>
        </div>
    </div>

    <!-- Slide 7: Asystole & PEA -->
    <div class="slide" id="slide7">
        <div class="container">
            <div class="header">
                <h1>Asystole & PEA</h1>
                <p>Non-Shockable Rhythms</p>
            </div>
            <div class="content">
                <h2 class="section-title">Pulseless Electrical Activity & Asystole</h2>
                <div class="grid grid-cols-2 gap-6">
                    <div class="bg-gray-50 p-6 rounded-lg border-l-4 border-gray-500">
                        <h3 class="font-bold text-xl mb-3 text-gray-800"><i class="fas fa-wave-square mr-2"></i>Asystole
                            Management</h3>
                        <ul class="space-y-2">
                            <li><strong>• Confirm rhythm:</strong> Flat line in all leads</li>
                            <li><strong>• Check leads:</strong> Ensure proper electrode placement</li>
                            <li><strong>• No defibrillation:</strong> Electrical activity absent</li>
                            <li><strong>• Epinephrine:</strong> 1 mg IV/IO every 3-5 minutes</li>
                            <li><strong>• Consider causes:</strong> Hypoxia, acidosis, hypovolemia</li>
                        </ul>
                    </div>
                    <div class="bg-purple-50 p-6 rounded-lg">
                        <h3 class="font-bold text-xl mb-3 text-purple-800"><i class="fas fa-heart mr-2"></i>PEA
                            Management</h3>
                        <ul class="space-y-2">
                            <li><strong>• Organized rhythm:</strong> But no pulse/mechanical activity</li>
                            <li><strong>• Identify cause:</strong> H's and T's mnemonic</li>
                            <li><strong>• Epinephrine:</strong> 1 mg IV/IO every 3-5 minutes</li>
                            <li><strong>• Treat underlying cause:</strong> Reversible etiologies</li>
                            <li><strong>• Consider pacing:</strong> In select cases of slow PEA</li>
                        </ul>
                    </div>
                </div>
                <div class="highlight-box mt-6">
                    <h3 class="font-bold text-lg"><i class="fas fa-search"></i> H's and T's</h3>
                    <p>PEA requires identification and treatment of underlying cause: Hypovolemia, Hypoxia, Hydrogen ion
                        (acidosis), Hyper/hypokalemia, Hypothermia, Toxins, Tamponade, Tension pneumothorax, Thrombosis
                        (coronary/pulmonary), Trauma.</p>
                </div>
                <div class="nav-buttons">
                    <button class="btn btn-secondary" data-on-click="prevSlide()"><i class="fas fa-arrow-left"></i>
                        Previous</button>
                    <button class="btn" data-on-click="nextSlide()">Next <i class="fas fa-arrow-right"></i></button>
                </div>
            </div>
        </div>
    </div>

    <!-- Slide 8: Bradycardia Management -->
    <div class="slide" id="slide8">
        <div class="container">
            <div class="header">
                <h1>Bradycardia Management</h1>
                <p>Symptomatic Bradycardia</p>
            </div>
            <div class="content">
                <h2 class="section-title">ACLS Bradycardia Algorithm</h2>
                <div class="grid grid-cols-2 gap-6">
                    <div class="bg-red-50 p-6 rounded-lg border-l-4 border-red-500">
                        <h3 class="font-bold text-xl mb-3 text-red-800"><i
                                class="fas fa-exclamation-circle mr-2"></i>Indications for Intervention</h3>
                        <ul class="space-y-2">
                            <li><strong>• Heart rate &lt;60 /min:</strong> With symptoms or unstable</li>
                            <li><strong>• Hypotension:</strong> SBP &lt;90 mmHg</li>
                            <li><strong>• Altered mental status:</strong> Confusion, lethargy</li>
                            <li><strong>• Signs of shock:</strong> Chest pain, dyspnea</li>
                            <li><strong>• Escape rhythms:</strong> Ventricular rhythms</li>
                        </ul>
                    </div>
                    <div class="bg-green-50 p-6 rounded-lg">
                        <h3 class="font-bold text-xl mb-3 text-green-800"><i class="fas fa-syringe mr-2"></i>Treatment
                            Protocol</h3>
                        <ul class="space-y-2">
                            <li><strong>• Atropine:</strong> 0.5 mg IV every 3-5 min, max 3 mg</li>
                            <li><strong>• Epinephrine:</strong> 2-10 mcg/min infusion</li>
                            <li><strong>• Dopamine:</strong> 5-20 mcg/kg/min infusion</li>
                            <li><strong>• Transcutaneous pacing:</strong> If atropine fails</li>
                            <li><strong>• TCP settings:</strong> Rate 80-100, output to capture</li>
                        </ul>
                    </div>
                </div>
                <div class="highlight-box mt-6">
                    <h3 class="font-bold text-lg"><i class="fas fa-brain"></i> Clinical Pearl</h3>
                    <p>Atropine is less effective in transplanted hearts. Consider underlying causes: ischemia,
                        conduction disease, medications, electrolyte abnormalities.</p>
                </div>
                <div class="nav-buttons">
                    <button class="btn btn-secondary" data-on-click="prevSlide()"><i class="fas fa-arrow-left"></i>
                        Previous</button>
                    <button class="btn" data-on-click="nextSlide()">Next <i class="fas fa-arrow-right"></i></button>
                </div>
            </div>
        </div>
    </div>

    <!-- Slide 9: Tachycardia Management -->
    <div class="slide" id="slide9">
        <div class="container">
            <div class="header">
                <h1>Tachycardia Management</h1>
                <p>Stable vs Unstable</p>
            </div>
            <div class="content">
                <h2 class="section-title">ACLS Tachycardia Algorithm</h2>
                <div class="grid grid-cols-2 gap-6">
                    <div class="bg-blue-50 p-6 rounded-lg">
                        <h3 class="font-bold text-xl mb-3 text-blue-800"><i class="fas fa-heart mr-2"></i>Stable
                            Tachycardia</h3>
                        <ul class="space-y-2">
                            <li><strong>• Narrow complex:</strong> Regular vs irregular</li>
                            <li><strong>• Adenosine:</strong> 6 mg IV push for SVT</li>
                            <li><strong>• Second dose:</strong> 12 mg if needed</li>
                            <li><strong>• Wide complex:</strong> Consider amiodarone</li>
                            <li><strong>• Expert consultation:</strong> Cardiology input</li>
                        </ul>
                    </div>
                    <div class="bg-red-50 p-6 rounded-lg border-l-4 border-red-500">
                        <h3 class="font-bold text-xl mb-3 text-red-800"><i
                                class="fas fa-exclamation-triangle mr-2"></i>Unstable Tachycardia</h3>
                        <ul class="space-y-2">
                            <li><strong>• Immediate cardioversion:</strong> Synchronized</li>
                            <li><strong>• Energy:</strong> 100J for narrow, 200J for wide</li>
                            <li><strong>• Sedation/analgesia:</strong> If patient awake</li>
                            <li><strong>• VF/VT:</strong> Defibrillate immediately</li>
                            <li><strong>• Post-conversion:</strong> Antiarrhythmic therapy</li>
                        </ul>
                    </div>
                </div>
                <div class="highlight-box mt-6">
                    <h3 class="font-bold text-lg"><i class="fas fa-stethoscope"></i> Assessment Priority</h3>
                    <p>Always assess ABCs first: Airway, Breathing, Circulation. If unstable (hypotension, altered
                        mental status, chest pain), immediate cardioversion is indicated.</p>
                </div>
                <div class="nav-buttons">
                    <button class="btn btn-secondary" data-on-click="prevSlide()"><i class="fas fa-arrow-left"></i>
                        Previous</button>
                    <button class="btn" data-on-click="nextSlide()">Next <i class="fas fa-arrow-right"></i></button>
                </div>
            </div>
        </div>
    </div>

    <!-- Slide 10: Airway Management -->
    <div class="slide" id="slide10">
        <div class="container">
            <div class="header">
                <h1>Advanced Airway Management</h1>
                <p>Resuscitation Airway</p>
            </div>
            <div class="content">
                <h2 class="section-title">Endotracheal Intubation in Cardiac Arrest</h2>
                <div class="grid grid-cols-2 gap-6">
                    <div class="bg-blue-50 p-6 rounded-lg">
                        <h3 class="font-bold text-xl mb-3 text-blue-800"><i class="fas fa-lungs mr-2"></i>Indications
                        </h3>
                        <ul class="space-y-2">
                            <li><strong>• Unable to ventilate:</strong> Bag-mask ineffective</li>
                            <li><strong>• Prolonged arrest:</strong> >10-15 minutes expected</li>
                            <li><strong>• Risk of aspiration:</strong> Full stomach</li>
                            <li><strong>• Transport needed:</strong> Inter-facility transfer</li>
                            <li><strong>• Special procedures:</strong> Bronchoscopy, TEE</li>
                        </ul>
                    </div>
                    <div class="bg-green-50 p-6 rounded-lg">
                        <h3 class="font-bold text-xl mb-3 text-green-800"><i
                                class="fas fa-check-circle mr-2"></i>Technique</h3>
                        <ul class="space-y-2">
                            <li><strong>• Minimize interruptions:</strong>
                                &lt;10 seconds for intubation</li>
                            <li><strong>• Confirm placement:</strong> Waveform capnography</li>
                            <li><strong>• Secure tube:</strong> Immediately after confirmation</li>
                            <li><strong>• Ventilation rate:</strong> 8-10 breaths/minute</li>
                            <li><strong>• ETCO2 target:</strong> 35-45 mmHg</li>
                        </ul>
                    </div>
                </div>
                <div class="highlight-box mt-6">
                    <h3 class="font-bold text-lg"><i class="fas fa-stopwatch"></i> Timing Considerations</h3>
                    <p>Advanced airway placement should not delay defibrillation in shockable rhythms. Continue CPR
                        during intubation attempts. Waveform capnography is the gold standard for confirmation.</p>
                </div>
                <div class="nav-buttons">
                    <button class="btn btn-secondary" data-on-click="prevSlide()"><i class="fas fa-arrow-left"></i>
                        Previous</button>
                    <button class="btn" data-on-click="nextSlide()">Next <i class="fas fa-arrow-right"></i></button>
                </div>
            </div>
        </div>
    </div>

    <!-- Slide 11: Pharmacology -->
    <div class="slide" id="slide11">
        <div class="container">
            <div class="header">
                <h1>ACLS Pharmacology</h1>
                <p>Critical Medications in Cardiac Arrest</p>
            </div>
            <div class="content">
                <h2 class="section-title">Essential Drugs & Dosing</h2>
                <div class="grid grid-cols-2 gap-6">
                    <div class="bg-red-50 p-6 rounded-lg border-l-4 border-red-500">
                        <h3 class="font-bold text-xl mb-3 text-red-800"><i class="fas fa-syringe mr-2"></i>Epinephrine
                        </h3>
                        <ul class="space-y-2">
                            <li><strong>• Dose:</strong> 1 mg IV/IO every 3-5 minutes</li>
                            <li><strong>• Mechanism:</strong> Alpha-1, Beta-1, Beta-2 agonist</li>
                            <li><strong>• Effects:</strong> Vasoconstriction, increased coronary perfusion</li>
                            <li><strong>• All rhythms:</strong> VF/VT, Asystole, PEA</li>
                            <li><strong>• Timing:</strong> After 2nd shock or immediately in non-shockable</li>
                        </ul>
                    </div>
                    <div class="bg-blue-50 p-6 rounded-lg">
                        <h3 class="font-bold text-xl mb-3 text-blue-800"><i class="fas fa-pills mr-2"></i>Amiodarone
                        </h3>
                        <ul class="space-y-2">
                            <li><strong>• Dose:</strong> 300 mg IV first, 150 mg subsequent</li>
                            <li><strong>• Indication:</strong> VF/VT refractory to defibrillation</li>
                            <li><strong>• Alternative:</strong> Lidocaine 1-1.5 mg/kg</li>
                            <li><strong>• Side effects:</strong> Hypotension, bradycardia</li>
                            <li><strong>• Timing:</strong> After epinephrine in VF/VT</li>
                        </ul>
                    </div>
                </div>
                <div class="highlight-box mt-6">
                    <h3 class="font-bold text-lg"><i class="fas fa-clock"></i> Administration Timing</h3>
                    <p>Medications should be administered during CPR, ideally through central venous access. Push hard
                        and fast, followed immediately by flush and resumption of chest compressions.</p>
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
                <h1>Post-Cardiac Arrest Care</h1>
                <p>Return of Spontaneous Circulation</p>
            </div>
            <div class="content">
                <h2 class="section-title">ROSC Management</h2>
                <div class="grid grid-cols-2 gap-6">
                    <div class="bg-green-50 p-6 rounded-lg">
                        <h3 class="font-bold text-xl mb-3 text-green-800"><i class="fas fa-heart mr-2"></i>Immediate
                            Priorities</h3>
                        <ul class="space-y-2">
                            <li><strong>• Confirm ROSC:</strong> Pulse, BP, organized rhythm, and a sudden sustained rise in ETCO2</li>
                            <li><strong>• Maintain perfusion:</strong> MAP 65-100 mmHg</li>
                            <li><strong>• Optimize oxygenation:</strong> SpO2 94-98%</li>
                            <li><strong>• Temperature management:</strong> Use active temperature control and prevent fever in comatose survivors</li>
                            <li><strong>• Identify etiology:</strong> ECG, echocardiography</li>
                        </ul>
                    </div>
                    <div class="bg-blue-50 p-6 rounded-lg">
                        <h3 class="font-bold text-xl mb-3 text-blue-800"><i class="fas fa-brain mr-2"></i>Neurologic
                            Protection</h3>
                        <ul class="space-y-2">
                            <li><strong>• Sedation:</strong> If agitated from awakening</li>
                            <li><strong>• Seizure monitoring:</strong> EEG if indicated</li>
                            <li><strong>• Glucose control:</strong> Target 140-180 mg/dL</li>
                            <li><strong>• Avoid hyperthermia:</strong> Fever worsens outcome</li>
                            <li><strong>• Family support:</strong> Early communication</li>
                        </ul>
                    </div>
                </div>
                <div class="highlight-box mt-6">
                    <h3 class="font-bold text-lg"><i class="fas fa-thermometer-half"></i> Post-Arrest Temperature Control (2025 ERC/ESICM)</h3>
                    <p>Comatose survivors after ROSC should have active temperature control. Favor strict fever prevention and protocolized temperature management rather than routine deep hypothermia for every patient. Maintain active temperature control for at least 36 hours, with continued fever prevention afterward per local protocol.</p>
                </div>
                <div class="nav-buttons">
                    <button class="btn btn-secondary" data-on-click="prevSlide()"><i class="fas fa-arrow-left"></i>
                        Previous</button>
                    <button class="btn" data-on-click="nextSlide()">Next <i class="fas fa-arrow-right"></i></button>
                </div>
            </div>
        </div>
    </div>

    <!-- Slide 13: Special Populations -->
    <div class="slide" id="slide13">
        <div class="container">
            <div class="header">
                <h1>Special Populations</h1>
                <p>Pediatric & Obstetric Considerations</p>
            </div>
            <div class="content">
                <h2 class="section-title">Population-Specific Management</h2>
                <div class="grid grid-cols-2 gap-6">
                    <div class="bg-pink-50 p-6 rounded-lg">
                        <h3 class="font-bold text-xl mb-3 text-pink-800"><i class="fas fa-baby mr-2"></i>Pediatric
                            Cardiac Arrest</h3>
                        <ul class="space-y-2">
                            <li><strong>• CPR ratio:</strong> 15:2 for 2-person (single: 30:2)</li>
                            <li><strong>• Defibrillation:</strong> 2 J/kg initial, 4 J/kg subsequent</li>
                            <li><strong>• Epinephrine:</strong> 0.01 mg/kg (0.1 mL/kg of 1:10,000)</li>
                            <li><strong>• Amiodarone:</strong> 5 mg/kg IV/IO</li>
                            <li><strong>• Vascular access:</strong> IO preferred if IV difficult</li>
                        </ul>
                    </div>
                    <div class="bg-purple-50 p-6 rounded-lg">
                        <h3 class="font-bold text-xl mb-3 text-purple-800"><i class="fas fa-female mr-2"></i>Obstetric
                            Cardiac Arrest</h3>
                        <ul class="space-y-2">
                            <li><strong>• Manual displacement:</strong> Uterus off inferior vena cava</li>
                            <li><strong>• CPR position:</strong> Patient slightly tilted to left</li>
                            <li><strong>• Delivery timing:</strong> If >20 weeks gestation</li>
                            <li><strong>• Fetal monitoring:</strong> If time permits</li>
                            <li><strong>• Team coordination:</strong> OB and cardiac arrest teams</li>
                        </ul>
                    </div>
                </div>
                <div class="highlight-box mt-6">
                    <h3 class="font-bold text-lg"><i class="fas fa-users"></i> Team Coordination</h3>
                    <p>Special populations require additional expertise. Call for appropriate specialty consultation
                        early. Pediatric arrest is often respiratory in origin rather than cardiac.</p>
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
                <h1>Team Dynamics</h1>
                <p>Effective Resuscitation Teams</p>
            </div>
            <div class="content">
                <h2 class="section-title">ACLS Team Roles & Communication</h2>
                <div class="grid grid-cols-2 gap-6">
                    <div class="bg-blue-50 p-6 rounded-lg">
                        <h3 class="font-bold text-xl mb-3 text-blue-800"><i class="fas fa-user-md mr-2"></i>Team Leader
                        </h3>
                        <ul class="space-y-2">
                            <li><strong>• Overall coordination:</strong> Assign roles and tasks</li>
                            <li><strong>• Decision making:</strong> Based on algorithms</li>
                            <li><strong>• Time management:</strong> 2-minute cycles</li>
                            <li><strong>• Communication:</strong> Clear, concise instructions</li>
                            <li><strong>• Performance assessment:</strong> Continuous evaluation</li>
                        </ul>
                    </div>
                    <div class="bg-green-50 p-6 rounded-lg">
                        <h3 class="font-bold text-xl mb-3 text-green-800"><i class="fas fa-users mr-2"></i>Team Members
                        </h3>
                        <ul class="space-y-2">
                            <li><strong>• Chest compressions:</strong> High-quality, minimal interruptions</li>
                            <li><strong>• Airway management:</strong> Advanced airway if indicated</li>
                            <li><strong>• Rhythm monitoring:</strong> ECG interpretation</li>
                            <li><strong>• Medication administration:</strong> Accurate dosing and timing</li>
                            <li><strong>• Documentation:</strong> Real-time event recording</li>
                        </ul>
                    </div>
                </div>
                <div class="highlight-box mt-6">
                    <h3 class="font-bold text-lg"><i class="fas fa-bullhorn"></i> Closed-Loop Communication</h3>
                    <p>Use clear, concise communication: "I'm starting compressions," "Shock advised," "Resume
                        compressions." Avoid ambiguous language. Debrief after events to improve performance.</p>
                </div>
                <div class="nav-buttons">
                    <button class="btn btn-secondary" data-on-click="prevSlide()"><i class="fas fa-arrow-left"></i>
                        Previous</button>
                    <button class="btn" data-on-click="nextSlide()">Next <i class="fas fa-arrow-right"></i></button>
                </div>
            </div>
        </div>
    </div>

    <!-- Slide 15: Cardiac Arrest Prevention -->
    <div class="slide" id="slide15">
        <div class="container">
            <div class="header">
                <h1>Prevention Strategies</h1>
                <p>Avoiding Cardiac Arrest</p>
            </div>
            <div class="content">
                <h2 class="section-title">Risk Reduction & Early Intervention</h2>
                <div class="grid grid-cols-2 gap-6">
                    <div class="bg-red-50 p-6 rounded-lg border-l-4 border-red-500">
                        <h3 class="font-bold text-xl mb-3 text-red-800"><i
                                class="fas fa-exclamation-triangle mr-2"></i>High-Risk Patients</h3>
                        <ul class="space-y-2">
                            <li><strong>• Acute coronary syndrome:</strong> Early intervention</li>
                            <li><strong>• Heart failure exacerbation:</strong> Optimize therapy</li>
                            <li><strong>• Arrhythmia management:</strong> Rate/rhythm control</li>
                            <li><strong>• Electrolyte abnormalities:</strong> Correct promptly</li>
                            <li><strong>• Sepsis recognition:</strong> Early antibiotics/fluids</li>
                        </ul>
                    </div>
                    <div class="bg-blue-50 p-6 rounded-lg">
                        <h3 class="font-bold text-xl mb-3 text-blue-800"><i
                                class="fas fa-shield-alt mr-2"></i>Prevention Measures</h3>
                        <ul class="space-y-2">
                            <li><strong>• Rapid response teams:</strong> Early warning systems</li>
                            <li><strong>• Deterioration protocols:</strong> Standardized responses</li>
                            <li><strong>• Staff education:</strong> Recognition and response</li>
                            <li><strong>• Equipment readiness:</strong> AEDs, crash carts</li>
                            <li><strong>• Quality improvement:</strong> Code blue debriefing</li>
                        </ul>
                    </div>
                </div>
                <div class="highlight-box mt-6">
                    <h3 class="font-bold text-lg"><i class="fas fa-chart-line"></i> Impact on Outcomes</h3>
                    <p>Prevention and early intervention significantly improve survival rates. Many cardiac arrests are
                        preceded by warning signs that can be identified and treated promptly.</p>
                </div>
                <div class="nav-buttons">
                    <button class="btn btn-secondary" data-on-click="prevSlide()"><i class="fas fa-arrow-left"></i>
                        Previous</button>
                    <button class="btn" data-on-click="nextSlide()">Next <i class="fas fa-arrow-right"></i></button>
                </div>
            </div>
        </div>
    </div>

    <!-- Slide 16: Ethical Considerations -->
    <div class="slide" id="slide16">
        <div class="container">
            <div class="header">
                <h1>Ethical Considerations</h1>
                <p>Decision Making in Cardiac Arrest</p>
            </div>
            <div class="content">
                <h2 class="section-title">Termination of Resuscitation & Family Support</h2>
                <div class="grid grid-cols-2 gap-6">
                    <div class="bg-gray-50 p-6 rounded-lg border-l-4 border-gray-500">
                        <h3 class="font-bold text-xl mb-3 text-gray-800"><i
                                class="fas fa-stop-circle mr-2"></i>When to Consider Termination</h3>
                        <ul class="space-y-2">
                            <li><strong>• Prolonged arrest without ROSC:</strong> Despite high-quality ACLS and correction of reversible causes</li>
                            <li><strong>• Patient preferences:</strong> Known DNI/DNR orders or clearly non-survivable conditions</li>
                            <li><strong>• Context matters:</strong> Local TOR protocols, witnessed status, downtime, and setting all affect the decision</li>
                            <li><strong>• Poor prognostic signs:</strong> Persistent asystole and very low ETCO2 support the discussion but are not sole criteria</li>
                            <li><strong>• Team process:</strong> Document reasoning clearly and communicate with family compassionately</li>
                        </ul>
                    </div>
                    <div class="bg-green-50 p-6 rounded-lg">
                        <h3 class="font-bold text-xl mb-3 text-green-800"><i class="fas fa-users mr-2"></i>Family
                            Support</h3>
                        <ul class="space-y-2">
                            <li><strong>• Designated support person:</strong> Family facilitator</li>
                            <li><strong>• Clear communication:</strong> Honest, compassionate</li>
                            <li><strong>• Private space:</strong> Away from resuscitation area</li>
                            <li><strong>• Cultural considerations:</strong> Respect beliefs and practices</li>
                            <li><strong>• Follow-up support:</strong> Bereavement resources</li>
                        </ul>
                    </div>
                </div>
                <div class="highlight-box mt-6">
                    <h3 class="font-bold text-lg"><i class="fas fa-gavel"></i> Decision Making</h3>
                    <p>Termination decisions should be made by the treating physician based on futility assessment.
                        Family presence during resuscitation may be appropriate with proper support.</p>
                </div>
                <div class="nav-buttons">
                    <button class="btn btn-secondary" data-on-click="prevSlide()"><i class="fas fa-arrow-left"></i>
                        Previous</button>
                    <button class="btn" data-on-click="nextSlide()">Next <i class="fas fa-arrow-right"></i></button>
                </div>
            </div>
        </div>
    </div>

    <!-- Slide 17: Quality Improvement -->
    <div class="slide" id="slide17">
        <div class="container">
            <div class="header">
                <h1>Quality Improvement</h1>
                <p>Measuring & Improving Performance</p>
            </div>
            <div class="content">
                <h2 class="section-title">ACLS Quality Metrics & Debriefing</h2>
                <div class="grid grid-cols-2 gap-6">
                    <div class="bg-blue-50 p-6 rounded-lg">
                        <h3 class="font-bold text-xl mb-3 text-blue-800"><i
                                class="fas fa-chart-bar mr-2"></i>Performance Metrics</h3>
                        <ul class="space-y-2">
                            <li><strong>• CPR quality:</strong> Depth, rate, recoil, interruptions</li>
                            <li><strong>• Response time:</strong>
                                &lt;3 minutes for defibrillation</li>
                            <li><strong>• ROSC rate:</strong> Sustained return of circulation</li>
                            <li><strong>• Survival to discharge:</strong> With good neurologic outcome</li>
                            <li><strong>• Process compliance:</strong> Algorithm adherence</li>
                        </ul>
                    </div>
                    <div class="bg-green-50 p-6 rounded-lg">
                        <h3 class="font-bold text-xl mb-3 text-green-800"><i class="fas fa-comments mr-2"></i>Debriefing
                            Process</h3>
                        <ul class="space-y-2">
                            <li><strong>• Immediate debrief:</strong> Within 24 hours</li>
                            <li><strong>• Non-judgmental:</strong> Focus on improvement</li>
                            <li><strong>• Identify successes:</strong> What went well</li>
                            <li><strong>• Address issues:</strong> What could be improved</li>
                            <li><strong>• Action items:</strong> Specific improvement plans</li>
                        </ul>
                    </div>
                </div>
                <div class="highlight-box mt-6">
                    <h3 class="font-bold text-lg"><i class="fas fa-lightbulb"></i> Continuous Improvement</h3>
                    <p>Regular simulation training, equipment checks, and performance review are essential for
                        maintaining high-quality cardiac arrest response.</p>
                </div>
                <div class="nav-buttons">
                    <button class="btn btn-secondary" data-on-click="prevSlide()"><i class="fas fa-arrow-left"></i>
                        Previous</button>
                    <button class="btn" data-on-click="nextSlide()">Next <i class="fas fa-arrow-right"></i></button>
                </div>
            </div>
        </div>
    </div>

    <!-- Slide 18: Case Study 1 -->
    <div class="slide" id="slide18">
        <div class="container">
            <div class="header">
                <h1>Case Study: VF Arrest</h1>
                <p>Applying ACLS Principles</p>
            </div>
            <div class="content">
                <h2 class="section-title">Ventricular Fibrillation Management</h2>
                <div class="bg-gray-50 p-6 rounded-lg mb-6">
                    <h3 class="font-bold text-lg mb-3 text-gray-800"><i class="fas fa-user-injured mr-2"></i> Scenario
                    </h3>
                    <p class="mb-4"><strong>Patient:</strong> 65-year-old male collapses in waiting room. No pulse, no
                        breathing. Rhythm shows VF.</p>

                    <div class="grid grid-cols-2 gap-4">
                        <div class="bg-white p-4 rounded">
                            <h4 class="font-bold text-red-800">Initial Response:</h4>
                            <ul class="text-sm space-y-1">
                                <li>• Start CPR immediately</li>
                                <li>• Activate emergency response</li>
                                <li>• Get AED/defibrillator</li>
                                <li>• First shock: 200J biphasic</li>
                            </ul>
                        </div>
                        <div class="bg-white p-4 rounded">
                            <h4 class="font-bold text-blue-800">Ongoing Management:</h4>
                            <ul class="text-sm space-y-1">
                                <li>• Continue CPR between shocks</li>
                                <li>• Epinephrine 1mg every 3-5 min</li>
                                <li>• Amiodarone 300mg after 2nd shock</li>
                                <li>• Consider advanced airway</li>
                            </ul>
                        </div>
                    </div>
                </div>

                <div class="highlight-box mt-6">
                    <h3 class="font-bold text-lg"><i class="fas fa-key"></i> Key Points</h3>
                    <p>Minimize interruptions in CPR. Deliver shocks as quickly as possible. Antiarrhythmic drugs after
                        epinephrine in refractory VF. Continue algorithm until ROSC or termination criteria met.</p>
                </div>
                <div class="nav-buttons">
                    <button class="btn btn-secondary" data-on-click="prevSlide()"><i class="fas fa-arrow-left"></i>
                        Previous</button>
                    <button class="btn" data-on-click="nextSlide()">Next <i class="fas fa-arrow-right"></i></button>
                </div>
            </div>
        </div>
    </div>

    <!-- Slide 19: Case Study 2 -->
    <div class="slide" id="slide19">
        <div class="container">
            <div class="header">
                <h1>Case Study: PEA Arrest</h1>
                <p>Pulseless Electrical Activity</p>
            </div>
            <div class="content">
                <h2 class="section-title">PEA Management & H's and T's</h2>
                <div class="bg-gray-50 p-6 rounded-lg mb-6">
                    <h3 class="font-bold text-lg mb-3 text-gray-800"><i class="fas fa-user-injured mr-2"></i> Scenario
                    </h3>
                    <p class="mb-4"><strong>Patient:</strong> 55-year-old female with hypotension and tachycardia.
                        Suddenly becomes unresponsive. Monitor shows sinus tachycardia but no pulse.</p>

                    <div class="grid grid-cols-2 gap-4">
                        <div class="bg-white p-4 rounded">
                            <h4 class="font-bold text-red-800">Initial Assessment:</h4>
                            <ul class="text-sm space-y-1">
                                <li>• Confirm pulselessness</li>
                                <li>• Start CPR immediately</li>
                                <li>• Check for organized rhythm</li>
                                <li>• Epinephrine 1mg IV/IO</li>
                            </ul>
                        </div>
                        <div class="bg-white p-4 rounded">
                            <h4 class="font-bold text-blue-800">Identify & Treat Cause:</h4>
                            <ul class="text-sm space-y-1">
                                <li>• H's: Hypovolemia, hypoxia, acidosis</li>
                                <li>• T's: Tamponade, tension pneumo, thrombosis</li>
                                <li>• Patient had pulmonary embolism</li>
                                <li>• Start anticoagulation/lysis</li>
                            </ul>
                        </div>
                    </div>
                </div>

                <div class="highlight-box mt-6">
                    <h3 class="font-bold text-lg"><i class="fas fa-search"></i> Systematic Approach</h3>
                    <p>PEA requires rapid identification of underlying cause. Use H's and T's mnemonic systematically.
                        Treat reversible causes aggressively while maintaining high-quality CPR.</p>
                </div>
                <div class="nav-buttons">
                    <button class="btn btn-secondary" data-on-click="prevSlide()"><i class="fas fa-arrow-left"></i>
                        Previous</button>
                    <button class="btn" data-on-click="nextSlide()">Next <i class="fas fa-arrow-right"></i></button>
                </div>
            </div>
        </div>
    </div>

    <!-- Slide 20: Review & Integration -->
    <div class="slide" id="slide20">
        <div class="container">
            <div class="header">
                <h1>Course Integration</h1>
                <p>Putting It All Together</p>
            </div>
            <div class="content">
                <h2 class="section-title">ACLS Core Concepts Review</h2>
                <div class="grid grid-cols-2 gap-6">
                    <div class="bg-red-50 p-6 rounded-lg border-l-4 border-red-500">
                        <h3 class="font-bold text-xl mb-3 text-red-800"><i class="fas fa-brain mr-2"></i>Critical
                            Thinking</h3>
                        <ul class="space-y-2">
                            <li><strong>• Rhythm recognition:</strong> Shockable vs non-shockable</li>
                            <li><strong>• Systematic approach:</strong> ABCs, algorithms</li>
                            <li><strong>• Team coordination:</strong> Roles and communication</li>
                            <li><strong>• Quality CPR:</strong> Foundation of success</li>
                            <li><strong>• Pharmacology timing:</strong> During compressions</li>
                        </ul>
                    </div>
                    <div class="bg-blue-50 p-6 rounded-lg">
                        <h3 class="font-bold text-xl mb-3 text-blue-800"><i
                                class="fas fa-graduation-cap mr-2"></i>Mastery Elements</h3>
                        <ul class="space-y-2">
                            <li><strong>• BLS proficiency:</strong> High-quality CPR foundation</li>
                            <li><strong>• Algorithm mastery:</strong> VF/VT, Asystole/PEA</li>
                            <li><strong>• Drug knowledge:</strong> Dosing, indications, timing</li>
                            <li><strong>• Airway skills:</strong> Advanced management</li>
                            <li><strong>• Team leadership:</strong> Effective coordination</li>
                        </ul>
                    </div>
                </div>
                <div class="highlight-box mt-6">
                    <h3 class="font-bold text-lg"><i class="fas fa-trophy"></i> ACLS Success Factors</h3>
                    <p>ACLS success depends on rapid recognition, systematic application of algorithms, high-quality
                        CPR, appropriate pharmacology, and effective team coordination. Regular practice and debriefing
                        improve outcomes.</p>
                </div>
                <div class="nav-buttons">
                    <button class="btn btn-secondary" data-on-click="prevSlide()"><i class="fas fa-arrow-left"></i>
                        Previous</button>
                    <button class="btn" data-on-click="nextSlide()">Begin Quiz <i class="fas fa-question-circle"></i></button>
                </div>
            </div>
        </div>
    </div>

    <!-- Slide 21: MCQ 1 -->
    <div class="slide" id="slide21">
        <div class="container">
            <div class="header">
                <h1>Quiz Question 1</h1>
                <p>Test Your Knowledge</p>
            </div>
            <div class="content">
                <h2 class="section-title">A patient presents with ventricular fibrillation cardiac arrest. What is the
                    most appropriate initial treatment?</h2>
                <div class="space-y-3 mt-6">
                    <div class="quiz-option" data-on-click="selectQuizAnswer(this, 0, 1)">
                        <span class="font-bold mr-3">A.</span> Immediate epinephrine administration
                    </div>
                    <div class="quiz-option" data-on-click="selectQuizAnswer(this, 1, 1)">
                        <span class="font-bold mr-3">B.</span> Defibrillation followed by CPR
                    </div>
                    <div class="quiz-option" data-on-click="selectQuizAnswer(this, 2, 1)">
                        <span class="font-bold mr-3">C.</span> CPR only for 2 minutes before defibrillation
                    </div>
                    <div class="quiz-option" data-on-click="selectQuizAnswer(this, 3, 1)">
                        <span class="font-bold mr-3">D.</span> Advanced airway placement first
                    </div>
                </div>
                <div id="quizFeedback1" class="quiz-feedback mt-4 mb-4" style="display: none;"></div>
                <div id="quizExplanation1" class="quiz-explanation mt-6" style="display: none;">
                    <h4>Correct! Defibrillation followed by CPR</h4>
                    <p>Correct. VF is a shockable rhythm requiring immediate defibrillation. Start CPR while charging
                        defibrillator, deliver shock, then resume CPR immediately. Minimize pre- and post-shock pauses.
                    </p>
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

    <!-- Slide 22: MCQ 2 -->
    <div class="slide" id="slide22">
        <div class="container">
            <div class="header">
                <h1>Quiz Question 2</h1>
                <p>Test Your Knowledge</p>
            </div>
            <div class="content">
                <h2 class="section-title">A patient with pulseless electrical activity (PEA) has been receiving CPR for
                    10 minutes. What is the most important next step?</h2>
                <div class="space-y-3 mt-6">
                    <div class="quiz-option" data-on-click="selectQuizAnswer(this, 0, 2)">
                        <span class="font-bold mr-3">A.</span> Increase epinephrine dose to 2mg
                    </div>
                    <div class="quiz-option" data-on-click="selectQuizAnswer(this, 1, 2)">
                        <span class="font-bold mr-3">B.</span> Check for pneumothorax
                    </div>
                    <div class="quiz-option" data-on-click="selectQuizAnswer(this, 2, 2)">
                        <span class="font-bold mr-3">C.</span> Attempt defibrillation
                    </div>
                    <div class="quiz-option" data-on-click="selectQuizAnswer(this, 3, 2)">
                        <span class="font-bold mr-3">D.</span> Systematically search for reversible causes using H's and
                        T's
                    </div>
                </div>
                <div id="quizFeedback2" class="quiz-feedback mt-4 mb-4" style="display: none;"></div>
                <div id="quizExplanation2" class="quiz-explanation mt-6" style="display: none;">
                    <h4>Correct! Systematically search for reversible causes using H's and T's</h4>
                    <p>Correct. PEA requires identification and treatment of underlying causes. Use the H's and T's
                        mnemonic to systematically evaluate for hypovolemia, hypoxia, hydrogen ion (acidosis),
                        hyper/hypokalemia, hypothermia, toxins, tamponade, tension pneumothorax, thrombosis, and trauma.
                    </p>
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

    <!-- Slide 23: MCQ 3 -->
    <div class="slide" id="slide23">
        <div class="container">
            <div class="header">
                <h1>Quiz Question 3</h1>
                <p>Test Your Knowledge</p>
            </div>
            <div class="content">
                <h2 class="section-title">During cardiac arrest, when should advanced airway management be considered?
                </h2>
                <div class="space-y-3 mt-6">
                    <div class="quiz-option" data-on-click="selectQuizAnswer(this, 0, 3)">
                        <span class="font-bold mr-3">A.</span> Immediately upon recognition of arrest
                    </div>
                    <div class="quiz-option" data-on-click="selectQuizAnswer(this, 1, 3)">
                        <span class="font-bold mr-3">B.</span> After failed bag-mask ventilation or prolonged arrest
                        expected (>10-15 minutes)
                    </div>
                    <div class="quiz-option" data-on-click="selectQuizAnswer(this, 2, 3)">
                        <span class="font-bold mr-3">C.</span> Only after ROSC is achieved
                    </div>
                    <div class="quiz-option" data-on-click="selectQuizAnswer(this, 3, 3)">
                        <span class="font-bold mr-3">D.</span> Before starting chest compressions
                    </div>
                </div>
                <div id="quizFeedback3" class="quiz-feedback mt-4 mb-4" style="display: none;"></div>
                <div id="quizExplanation3" class="quiz-explanation mt-6" style="display: none;">
                    <h4>Correct! After failed bag-mask ventilation or prolonged arrest expected (>10-15 minutes)</h4>
                    <p>Correct. Advanced airway placement should not delay defibrillation in shockable rhythms. Consider
                        it when bag-mask ventilation is ineffective or arrest is expected to exceed 10-15 minutes.
                        Continue asynchronous compressions at 100/min once advanced airway is confirmed.</p>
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

    <!-- Slide 24: MCQ 4 -->
    <div class="slide" id="slide24">
        <div class="container">
            <div class="header">
                <h1>Quiz Question 4</h1>
                <p>Test Your Knowledge</p>
            </div>
            <div class="content">
                <h2 class="section-title">A patient achieves ROSC after 20 minutes of cardiac arrest. What is the most
                    appropriate immediate post-arrest care?</h2>
                <div class="space-y-3 mt-6">
                    <div class="quiz-option" data-on-click="selectQuizAnswer(this, 0, 4)">
                        <span class="font-bold mr-3">A.</span> Initiate active temperature control and fever prevention
                    </div>
                    <div class="quiz-option" data-on-click="selectQuizAnswer(this, 1, 4)">
                        <span class="font-bold mr-3">B.</span> Perform immediate coronary angiography
                    </div>
                    <div class="quiz-option" data-on-click="selectQuizAnswer(this, 2, 4)">
                        <span class="font-bold mr-3">C.</span> Discharge home if neurologically intact
                    </div>
                    <div class="quiz-option" data-on-click="selectQuizAnswer(this, 3, 4)">
                        <span class="font-bold mr-3">D.</span> Start high-dose vasopressors for BP support
                    </div>
                </div>
                <div id="quizFeedback4" class="quiz-feedback mt-4 mb-4" style="display: none;"></div>
                <div id="quizExplanation4" class="quiz-explanation mt-6" style="display: none;">
                    <h4>Correct! Initiate active temperature control and fever prevention</h4>
                    <p>Correct. Comatose survivors of cardiac arrest need structured post-arrest temperature control with
                        aggressive fever prevention, along with hemodynamic support, oxygenation control, and evaluation
                        of the arrest etiology. Coronary
                        angiography should be considered based on clinical presentation.</p>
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

    <!-- Slide 25: MCQ 5 -->
    <div class="slide" id="slide25">
        <div class="container">
            <div class="header">
                <h1>Quiz Question 5</h1>
                <p>Test Your Knowledge</p>
            </div>
            <div class="content">
                <h2 class="section-title">What is the recommended chest compression depth for adult cardiac arrest?</h2>
                <div class="space-y-3 mt-6">
                    <div class="quiz-option" data-on-click="selectQuizAnswer(this, 0, 5)">
                        <span class="font-bold mr-3">A.</span> 1-1.5 inches (2.5-4 cm)
                    </div>
                    <div class="quiz-option" data-on-click="selectQuizAnswer(this, 1, 5)">
                        <span class="font-bold mr-3">B.</span> 2-2.4 inches (5-6 cm)
                    </div>
                    <div class="quiz-option" data-on-click="selectQuizAnswer(this, 2, 5)">
                        <span class="font-bold mr-3">C.</span> 3-4 inches (7.5-10 cm)
                    </div>
                    <div class="quiz-option" data-on-click="selectQuizAnswer(this, 3, 5)">
                        <span class="font-bold mr-3">D.</span> Depth varies based on patient size
                    </div>
                </div>
                <div id="quizFeedback5" class="quiz-feedback mt-4 mb-4" style="display: none;"></div>
                <div id="quizExplanation5" class="quiz-explanation mt-6" style="display: none;">
                    <h4>Correct! 2-2.4 inches (5-6 cm)</h4>
                    <p>Correct. High-quality CPR requires compression depth of at least 2 inches (5 cm) but no more than
                        2.4 inches (6 cm) in adults. Rate should be 100-120 compressions per minute with complete chest
                        recoil between compressions.</p>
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

    <!-- Slide 26: References & Completion -->
    <!-- Slide 26: Completion -->
    <div class="slide" id="slide26">
        <div class="container">
            <div class="header">
                <h1>Course Completed!</h1>
                <p>Cardiac Resuscitation Essentials - References & Final Assessment</p>
            </div>
            <div class="content">
                <h2 class="section-title">Key Guidelines and Studies</h2>
                <div class="grid grid-cols-2 gap-6 mb-8">
                    <div class="bg-blue-50 p-4 rounded-lg">
                        <h4 class="font-bold text-blue-800">AHA ACLS Guidelines (2020)</h4>
                        <ul class="space-y-1 text-sm">
                            <li>• High-quality CPR metrics</li>
                            <li>• Defibrillation strategies</li>
                            <li>• Drug therapy algorithms</li>
                        </ul>
                    </div>
                    <div class="bg-green-50 p-4 rounded-lg">
                        <h4 class="font-bold text-green-800">ILCOR Consensus</h4>
                        <ul class="space-y-1 text-sm">
                            <li>• Post-cardiac arrest care</li>
                            <li>• Targeted temperature management</li>
                            <li>• Prognostication standards</li>
                        </ul>
                    </div>
                </div>

                <div class="text-center">
                    <div class="bg-green-50 p-8 rounded-lg mb-6">
                        <i class="fas fa-trophy text-6xl text-green-600 mb-4"></i>
                        <h2 class="text-2xl font-bold text-green-800 mb-2">Congratulations!</h2>
                        <p class="text-lg text-green-700">You have successfully completed the Cardiac Resuscitation
                            Essentials course.</p>
                    </div>
                    <button class="btn" data-on-click="handleCourseCompletion()">Complete Course</button>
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

    <script nonce="<?php echo $cspNonce; ?>">let currentSlide = 1;
        const totalSlides = 26;

        function selectQuizAnswer(element, selectedIndex, questionNumber) {
            const options = element.parentNode.querySelectorAll('.quiz-option');
            const correctAnswers = [1, 3, 1, 0, 1]; // Correct answers for questions 1-5 (0-indexed: B, D, B, A, B)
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

        function updateProgress() {
            const progressFill = document.querySelector('.progress-fill');
            const percentage = ((currentSlide - 1) / (totalSlides - 1)) * 100;
            progressFill.style.width = `${percentage}%`;
        }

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

        function prevSlide() {
            if (currentSlide > 1) showSlide(currentSlide - 1);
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

            // Validate CSRF token
            if (!csrfToken) {
                alert('Security token not found. Please refresh the page and try again.');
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
             // Theme Restoration
             if (localStorage.getItem('theme') === 'dark') {
                document.body.classList.add('dark-mode');
                const icon = document.querySelector('.theme-toggle-btn i');
                if (icon) {
                    icon.classList.remove('fa-moon');
                    icon.classList.add('fa-sun');
                }
            }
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
