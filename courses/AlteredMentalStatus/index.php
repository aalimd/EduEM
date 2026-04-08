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
$courseTitle = 'Approach to Altered Mental Status';
$courseSubtitle = 'Clinical Assessment & Management';
$courseId = (int) ($course_id ?? 0);
$authorName = 'AAliMD';
$courseYear = '2026';
?><!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token"
        content="<?php echo isset($_SESSION['csrf_token']) ? htmlspecialchars($_SESSION['csrf_token']) : ''; ?>">
    <title><?php echo htmlspecialchars($courseTitle); ?></title>
    <!-- Font Awesome 6 -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <!-- Google Fonts: Inter -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <!-- Tailwind CSS -->
    <!-- Tailwind CSS --> <!-- Using local production-ready Tailwind CSS -->
    <link rel="stylesheet" href="../../css/tailwind.min.css">
    <script nonce="<?php echo $cspNonce; ?>" src="../../assets/script.js?v=2.4"></script>
    <style>
        /* CSS Custom Properties for theming */
        :root {
            --primary: #7c3aed;
            /* Purple for Altered Mental Status theme */
            --secondary: #8b5cf6;
            --success: #22c55e;
            --warning: #f59e0b;
            --info: #06b6d4;
            --light: #fefefe;
            --dark: #0f172a;
            --accent: #ec4899;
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
            background: linear-gradient(135deg, #0f172a, #7c3aed);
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
            background: linear-gradient(135deg, var(--primary), var(--dark));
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
            box-shadow: 0 12px 24px rgba(51, 65, 85, 0.15);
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
            background: #1e293b;
            /* Slate-800 */
            box-shadow: 0 4px 15px rgba(51, 65, 85, 0.3);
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
            background: #ecfdf5;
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
            border-color: var(--secondary);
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

        .pulse {
            animation: pulse 2s infinite cubic-bezier(0.4, 0, 0.6, 1);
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
            box-shadow: 0 4px 12px rgba(var(--primary-rgb, 59, 130, 246), 0.4);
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

        /* Responsive adjustments */
        @media (max-width: 768px) {
            .icon-container {
                grid-template-columns: 1fr;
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

        .icon-list {
            list-style: none;
            padding-left: 0;
        }

        .icon-list li {
            display: flex;
            align-items: flex-start;
            margin-bottom: 0.75rem;
            font-size: 0.95rem;
        }

        .icon-list i {
            margin-right: 0.75rem;
            margin-top: 4px;
            width: 20px;
            text-align: center;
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
            box-shadow: 0 4px 12px rgba(var(--primary-rgb, 59, 130, 246), 0.4);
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
    </script>
    <div class="progress-bar">
        <div class="progress-fill"></div>
    </div>

    <!-- Slide 1: Title Slide -->
    <div class="slide active" id="slide1">
        <div class="container">
            <div class="header">
                <h1><i class="fas fa-brain pulse"></i> <?php echo htmlspecialchars($courseTitle); ?></h1>
                <p><?php echo htmlspecialchars($courseSubtitle); ?> | <?php echo $courseYear; ?> Edition</p>
                <p>A Core Concepts Guide for Emergency Medicine | 2026 Update</p>
            </div>
            <div class="content">
                <h2 class="section-title">The Ultimate Diagnostic Challenge</h2>
                <p class="text-lg text-gray-600 mb-6">Altered Mental Status (AMS) is not a diagnosis, but a symptom of
                    underlying pathology that can range from benign to life-threatening. A systematic and broad approach
                    is crucial.</p>
                <div class="icon-container">
                    <div class="icon-card">
                        <i class="fas fa-sitemap text-blue-500"></i>
                        <h3 class="font-bold text-xl mb-2">Broad Differential</h3>
                        <p>The causes span multiple organ systems, from metabolic and infectious to neurologic and
                            toxicologic.</p>
                    </div>
                    <div class="icon-card">
                        <i class="fas fa-search text-red-500"></i>
                        <h3 class="font-bold text-xl mb-2">Subtle Presentations</h3>
                        <p>Especially in the elderly, AMS may be the only sign of a serious underlying condition like MI
                            or sepsis.</p>
                    </div>
                </div>
                <div class="text-center mt-8">
                    <button class="btn" data-on-click="nextSlide()">Begin The Approach <i
                            class="fas fa-arrow-right"></i></button>
                </div>
            </div>
        </div>
    </div>

    <!-- Slide 2: Initial Approach -->
    <div class="slide" id="slide2">
        <div class="container">
            <div class="header">
                <h1>Initial Approach: The First 60 Seconds</h1>
                <p>Don't Miss, Don't Delay</p>
            </div>
            <div class="content">
                <h2 class="section-title">Immediate Bedside Priorities</h2>
                <div class="grid grid-cols-2 lg:grid-cols-3 gap-4">
                    <div class="bg-red-50 p-4 rounded-lg flex items-start"><i
                            class="fas fa-book-medical text-2xl text-red-600 mr-4"></i>
                        <div>
                            <h3 class="font-bold text-red-800">1. ABCs & Vitals</h3>
                            <p>Assess airway, breathing, circulation. Get a full set of vitals including temperature.
                            </p>
                        </div>
                    </div>
                    <div class="bg-yellow-50 p-4 rounded-lg flex items-start"><i
                            class="fas fa-tint text-2xl text-yellow-600 mr-4"></i>
                        <div>
                            <h3 class="font-bold text-yellow-800">2. Fingerstick Glucose</h3>
                            <p>Check a point-of-care glucose on every single AMS patient immediately.</p>
                        </div>
                    </div>
                    <div class="bg-blue-50 p-4 rounded-lg flex items-start"><i
                            class="fas fa-cocktail text-2xl text-blue-600 mr-4"></i>
                        <div>
                            <h3 class="font-bold text-blue-800">3. Consider "Coma Cocktail"</h3>
                            <p>If indicated, give Naloxone for suspected opioid overdose and Thiamine for Wernicke's.
                            </p>
                        </div>
                    </div>
                </div>
                <div class="highlight-box mt-6 bg-yellow-100 border-l-4 border-yellow-500">
                    <h3 class="font-bold text-lg text-yellow-800"><i class="fas fa-exclamation-triangle"></i> BIG PEARL
                    </h3>
                    <p class="text-yellow-700"><strong>ALL PATIENTS WITH AMS ARE HYPOGLYCEMIC UNTIL PROVEN
                            OTHERWISE.</strong> If you cannot get a glucose reading quickly, just give D50. The benefits
                        massively outweigh the risks.</p>
                </div>
                <div class="flex justify-between mt-8">
                    <button class="btn btn-secondary" data-on-click="prevSlide()"><i class="fas fa-arrow-left"></i>
                        Previous</button>
                    <button class="btn" data-on-click="nextSlide()">Next Step <i class="fas fa-arrow-right"></i></button>
                </div>
            </div>
        </div>
    </div>

    <!-- Slide 3: History & Physical Exam -->
    <div class="slide" id="slide3">
        <div class="container">
            <div class="header">
                <h1>Step 2: History & Physical Exam</h1>
                <p>Searching for Clues</p>
            </div>
            <div class="content">
                <div class="grid grid-cols-2 gap-8">
                    <div>
                        <h2 class="section-title"><i class="fas fa-history mr-2"></i>Focused History</h2>
                        <ul class="icon-list space-y-2">
                            <li><i class="fas fa-clock text-blue-500"></i> Onset, duration, and fluctuation.</li>
                            <li><i class="fas fa-pills text-green-500"></i> New medications or ingestions.</li>
                            <li><i class="fas fa-procedures text-red-500"></i> Recent trauma or illness (fever, cough).
                            </li>
                            <li><i class="fas fa-user-friends text-purple-500"></i> Baseline mental status from
                                family/EMS.</li>
                            <li><i class="fas fa-book-medical text-gray-500"></i> Psychiatric and medical history.</li>
                        </ul>
                    </div>
                    <div>
                        <h2 class="section-title"><i class="fas fa-stethoscope mr-2"></i>Physical Exam Pearls</h2>
                        <ul class="icon-list space-y-2">
                            <li><i class="fas fa-thermometer-half text-red-500"></i> Vitals: Don't miss fever or
                                hypothermia.</li>
                            <li><i class="fas fa-eye text-yellow-500"></i> Pupils: Pinpoint (opiates) vs. dilated
                                (sympathomimetic).</li>
                            <li><i class="fas fa-hand-paper text-orange-500"></i> Skin: Rashes, track marks, signs of
                                trauma.</li>
                            <li><i class="fas fa-shield-alt text-blue-500"></i> Neuro: Check for focal deficits
                                (stroke), asterixis (hepatic).</li>
                            <li><i class="fas fa-lungs text-green-500"></i> Lungs/Abd: Signs of pneumonia or
                                peritonitis.</li>
                        </ul>
                    </div>
                </div>
                <div class="flex justify-between mt-8"><button class="btn btn-secondary" data-on-click="prevSlide()"><i
                            class="fas fa-arrow-left"></i> Previous</button><button class="btn"
                        data-on-click="nextSlide()">Next Step <i class="fas fa-arrow-right"></i></button></div>
            </div>
        </div>
    </div>

    <!-- Slide 4: Differential Diagnosis -->
    <div class="slide" id="slide4">
        <div class="container">
            <div class="header">
                <h1>Step 3: Differential Diagnosis</h1>
                <p>Using the AEIOU TIPS Mnemonic</p>
            </div>
            <div class="content">
                <h2 class="section-title">A Structured Approach to a Broad Differential</h2>
                <div class="text-center mb-6 text-gray-600 italic bg-gray-100 p-3 rounded-lg">
                    <i class="fas fa-hand-pointer mr-2"></i>Click on each letter for a detailed breakdown.
                </div>
                <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-5 gap-4">
                    <div class="icon-card" data-on-click="showDetails('a')" role="button" tabindex="0"
                        aria-label="View details"><i class="fas fa-wine-glass-alt"></i>A</div>
                    <div class="icon-card" data-on-click="showDetails('e')" role="button" tabindex="0"
                        aria-label="View details"><i class="fas fa-bolt"></i>E</div>
                    <div class="icon-card" data-on-click="showDetails('i')" role="button" tabindex="0"
                        aria-label="View details"><i class="fas fa-syringe"></i>I</div>
                    <div class="icon-card" data-on-click="showDetails('o')" role="button" tabindex="0"
                        aria-label="View details"><i class="fas fa-lungs"></i>O</div>
                    <div class="icon-card" data-on-click="showDetails('u')" role="button" tabindex="0"
                        aria-label="View details"><i class="fas fa-toilet"></i>U</div>
                    <div class="icon-card" data-on-click="showDetails('t')" role="button" tabindex="0"
                        aria-label="View details"><i class="fas fa-user-injured"></i>T</div>
                    <div class="icon-card" data-on-click="showDetails('i2')" role="button" tabindex="0"
                        aria-label="View details"><i class="fas fa-bacterium"></i>I</div>
                    <div class="icon-card" data-on-click="showDetails('p')" role="button" tabindex="0"
                        aria-label="View details"><i class="fas fa-pills"></i>P</div>
                    <div class="icon-card" data-on-click="showDetails('s')" role="button" tabindex="0"
                        aria-label="View details"><i class="fas fa-brain"></i>S</div>
                </div>
                <div id="details" class="mt-6 transition-all duration-500"></div>
                <div class="flex justify-between mt-8"><button class="btn btn-secondary" data-on-click="prevSlide()"><i
                            class="fas fa-arrow-left"></i> Previous</button><button class="btn"
                        data-on-click="nextSlide()">Next Step <i class="fas fa-arrow-right"></i></button></div>
            </div>
        </div>
    </div>

    <!-- Slide 5: Essential Workup -->
    <div class="slide" id="slide5">
        <div class="container">
            <div class="header">
                <h1>Step 4: Essential Workup</h1>
                <p>Casting a Wide Net</p>
            </div>
            <div class="content">
                <h2 class="section-title">Standardized Labs & Imaging</h2>
                <div class="grid grid-cols-2 gap-6">
                    <div class="p-6 rounded-lg bg-gray-50">
                        <h3 class="font-bold text-xl mb-3 text-gray-800"><i class="fas fa-flask mr-2"></i> Core Labs
                            (For Everyone)</h3>
                        <ul class="icon-list space-y-1">
                            <li><i class="fas fa-tint text-purple-500"></i> Glucose (Bedside)</li>
                            <li><i class="fas fa-file-medical-alt text-purple-500"></i> CBC, CMP, VBG w/ Lactate</li>
                            <li><i class="fas fa-bacterium text-purple-500"></i> Blood Cultures x2, UA</li>
                            <li><i class="fas fa-vial text-purple-500"></i> EtOH, Salicylate, Acetaminophen levels</li>
                        </ul>
                    </div>
                    <div class="p-6 rounded-lg bg-gray-50">
                        <h3 class="font-bold text-xl mb-3 text-gray-800"><i class="fas fa-x-ray mr-2"></i> Core Imaging
                            & Procedures</h3>
                        <ul class="icon-list space-y-1">
                            <li><i class="fas fa-brain text-indigo-500"></i> Non-Contrast Head CT</li>
                            <li><i class="fas fa-heartbeat text-indigo-500"></i> EKG</li>
                            <li><i class="fas fa-lungs text-indigo-500"></i> Chest X-ray</li>
                        </ul>
                    </div>
                </div>
                <h2 class="section-title mt-8">Consider-If-Suspected Labs</h2>
                <div class="grid grid-cols-2 lg:grid-cols-3 gap-4">
                    <div class="bg-blue-50 p-4 rounded-lg">
                        <h3 class="font-bold text-blue-800">LP</h3>
                        <p>If meningitis/SAH suspected after negative CT.</p>
                    </div>
                    <div class="bg-green-50 p-4 rounded-lg">
                        <h3 class="font-bold text-green-800">Ammonia</h3>
                        <p>If signs of liver failure (jaundice, ascites).</p>
                    </div>
                    <div class="bg-yellow-50 p-4 rounded-lg">
                        <h3 class="font-bold text-yellow-800">TSH</h3>
                        <p>For myxedema coma or thyroid storm.</p>
                    </div>
                </div>
                <div class="flex justify-between mt-8"><button class="btn btn-secondary" data-on-click="prevSlide()"><i
                            class="fas fa-arrow-left"></i> Previous</button><button class="btn"
                        data-on-click="nextSlide()">Next Step <i class="fas fa-arrow-right"></i></button></div>
            </div>
        </div>
    </div>

    <!-- Slide 6: Key Neurologic Causes -->
    <div class="slide" id="slide6">
        <div class="container">
            <div class="header">
                <h1>Key Neurologic Causes</h1>
                <p>Time is Brain</p>
            </div>
            <div class="content">
                <h2 class="section-title">Recognizing Stroke & Seizure</h2>
                <div class="icon-container">
                    <div class="icon-card" data-on-click="showNeuroDetails('stroke')" role="button" tabindex="0"
                        aria-label="View details">
                        <i class="fas fa-bolt text-yellow-500"></i>
                        <h3 class="font-bold text-xl">Stroke</h3>
                        <p>Focal Deficits</p>
                    </div>
                    <div class="icon-card" data-on-click="showNeuroDetails('seizure')" role="button" tabindex="0"
                        aria-label="View details">
                        <i class="fas fa-brain text-purple-500"></i>
                        <h3 class="font-bold text-xl">Seizure</h3>
                        <p>Post-Ictal State</p>
                    </div>
                </div>
                <div id="details-neuro" class="mt-6 transition-all duration-500"></div>
                <div class="flex justify-between mt-8"><button class="btn btn-secondary" data-on-click="prevSlide()"><i
                            class="fas fa-arrow-left"></i> Previous</button><button class="btn"
                        data-on-click="nextSlide()">Next Step <i class="fas fa-arrow-right"></i></button></div>
            </div>
        </div>
    </div>

    <!-- Slide 7: Infection & Sepsis -->
    <div class="slide" id="slide7">
        <div class="container">
            <div class="header">
                <h1>Infection & Sepsis</h1>
                <p>A Common and Deadly Cause</p>
            </div>
            <div class="content">
                <h2 class="section-title">Look For The Source</h2>
                <p class="mb-4">Infection is one of the most common causes of AMS, especially in the elderly. Maintain a
                    high index of suspicion for sepsis.</p>
                <div class="grid grid-cols-2 lg:grid-cols-3 gap-4">
                    <div class="bg-blue-50 p-4 rounded-lg flex items-start"><i
                            class="fas fa-lungs-virus text-2xl text-blue-600 mr-4"></i>
                        <div>
                            <h3 class="font-bold text-blue-800">Pneumonia</h3>
                            <p>Listen for focal lung sounds, check a CXR.</p>
                        </div>
                    </div>
                    <div class="bg-green-50 p-4 rounded-lg flex items-start"><i
                            class="fas fa-bacterium text-2xl text-green-600 mr-4"></i>
                        <div>
                            <h3 class="font-bold text-green-800">UTI</h3>
                            <p>Very common in the elderly. Always check a urinalysis.</p>
                        </div>
                    </div>
                    <div class="bg-yellow-50 p-4 rounded-lg flex items-start"><i
                            class="fas fa-brain text-2xl text-yellow-600 mr-4"></i>
                        <div>
                            <h3 class="font-bold text-yellow-800">Meningitis</h3>
                            <p>Look for fever, neck stiffness, and photophobia. Consider LP.</p>
                        </div>
                    </div>
                </div>
                <div class="highlight-box mt-6">
                    <h3 class="font-bold text-lg"><i class="fas fa-exclamation-triangle"></i> Time Zero is Triage</h3>
                    <p>For suspected sepsis, aim to administer broad-spectrum antibiotics within 1 hour of recognition.
                        Draw blood cultures before giving antibiotics, but do not delay antibiotics to obtain cultures.
                    </p>
                </div>
                <div class="flex justify-between mt-8"><button class="btn btn-secondary" data-on-click="prevSlide()"><i
                            class="fas fa-arrow-left"></i> Previous</button><button class="btn"
                        data-on-click="nextSlide()">Next Step <i class="fas fa-arrow-right"></i></button></div>
            </div>
        </div>
    </div>

    <!-- Slide 8: Toxicology -->
    <div class="slide" id="slide8">
        <div class="container">
            <div class="header">
                <h1>Toxicology Essentials</h1>
                <p>Recognizing Toxidromes</p>
            </div>
            <div class="content">
                <h2 class="section-title">Common Overdoses Causing AMS</h2>
                <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
                    <!-- Opioids Card -->
                    <div class="bg-blue-50 p-4 rounded-lg border-l-4 border-blue-500">
                        <h3 class="font-bold text-xl text-blue-700 mb-2"><i class="fas fa-pills mr-2"></i>Opioids</h3>
                        <p class="font-semibold">Key Signs:</p>
                        <ul class="icon-list ml-4">
                            <li><i class="fas fa-eye-slash text-blue-500"></i> Pinpoint Pupils (Miosis)</li>
                            <li><i class="fas fa-lungs-virus text-blue-500"></i> Respiratory Depression</li>
                            <li><i class="fas fa-bed text-blue-500"></i> CNS Depression / Coma</li>
                        </ul>
                        <p class="font-semibold mt-3">Treatment:</p>
                        <p class="ml-4"><i class="fas fa-syringe text-blue-500 mr-2"></i>Naloxone (Narcan)</p>
                    </div>
                    <!-- Anticholinergic Card -->
                    <div class="bg-orange-50 p-4 rounded-lg border-l-4 border-orange-500">
                        <h3 class="font-bold text-xl text-orange-700 mb-2"><i
                                class="fas fa-ban mr-2"></i>Anticholinergic</h3>
                        <p class="font-semibold">Key Signs ("The Poem"):</p>
                        <ul class="icon-list ml-4">
                            <li><i class="fas fa-thermometer-full text-orange-500"></i> Hot as a Hare (Hyperthermia)
                            </li>
                            <li><i class="fas fa-eye text-orange-500"></i> Blind as a Bat (Mydriasis)</li>
                            <li><i class="fas fa-tint-slash text-orange-500"></i> Dry as a Bone (Dry Skin/Mucosa)</li>
                            <li><i class="fas fa-heartbeat text-orange-500"></i> Mad as a Hatter (Altered Mental Status)
                            </li>
                        </ul>
                        <p class="font-semibold mt-3">Treatment:</p>
                        <p class="ml-4"><i class="fas fa-pills text-orange-500 mr-2"></i>Supportive, Physostigmine</p>
                    </div>
                    <!-- Cholinergic Card -->
                    <div class="bg-teal-50 p-4 rounded-lg border-l-4 border-teal-500">
                        <h3 class="font-bold text-xl text-teal-700 mb-2"><i class="fas fa-tint mr-2"></i>Cholinergic
                        </h3>
                        <p class="font-semibold">Key Signs (DUMBBELS):</p>
                        <ul class="icon-list ml-4">
                            <li><i class="fas fa-poo text-teal-500"></i> Diarrhea / Diaphoresis</li>
                            <li><i class="fas fa-toilet-paper text-teal-500"></i> Urination</li>
                            <li><i class="fas fa-eye-slash text-teal-500"></i> Miosis</li>
                            <li><i class="fas fa-heart-broken text-teal-500"></i> Bradycardia</li>
                        </ul>
                        <p class="font-semibold mt-3">Treatment:</p>
                        <p class="ml-4"><i class="fas fa-syringe text-teal-500 mr-2"></i>Atropine, 2-PAM</p>
                    </div>
                    <!-- Sympathomimetics Card -->
                    <div class="bg-red-50 p-4 rounded-lg border-l-4 border-red-500">
                        <h3 class="font-bold text-xl text-red-700 mb-2"><i class="fas fa-bolt mr-2"></i>Sympathomimetics
                        </h3>
                        <p class="font-semibold">Key Signs:</p>
                        <ul class="icon-list ml-4">
                            <li><i class="fas fa-tachometer-alt text-red-500"></i> Tachycardia / Hypertension</li>
                            <li><i class="fas fa-eye text-red-500"></i> Dilated Pupils (Mydriasis)</li>
                            <li><i class="fas fa-fire-alt text-red-500"></i> Diaphoresis, Agitation</li>
                        </ul>
                        <p class="font-semibold mt-3">Treatment:</p>
                        <p class="ml-4"><i class="fas fa-capsules text-red-500 mr-2"></i>Benzodiazepines</p>
                    </div>
                </div>
                <div class="flex justify-between mt-8"><button class="btn btn-secondary" data-on-click="prevSlide()"><i
                            class="fas fa-arrow-left"></i> Previous</button><button class="btn"
                        data-on-click="nextSlide()">Next Step <i class="fas fa-arrow-right"></i></button></div>
            </div>
        </div>
    </div>

    <!-- Slide 9: Special Populations -->
    <div class="slide" id="slide9">
        <div class="container">
            <div class="header">
                <h1>Special Populations</h1>
                <p>Atypical Presentations & Pitfalls</p>
            </div>
            <div class="content">
                <div class="grid grid-cols-2 gap-8">
                    <div>
                        <h2 class="section-title"><i class="fas fa-user-friends mr-2"></i>The Elderly Patient</h2>
                        <ul class="icon-list space-y-2">
                            <li><i class="fas fa-bacterium text-red-500"></i> AMS may be the ONLY sign of sepsis (UTI,
                                PNA). They may not mount a fever.</li>
                            <li><i class="fas fa-pills text-green-500"></i> Polypharmacy is a major contributor. Review
                                the medication list carefully for sedating or anticholinergic drugs.</li>
                            <li><i class="fas fa-user-injured text-blue-500"></i> Low mechanism falls can cause
                                significant intracranial injury like subdural hematomas.</li>
                            <li><i class="fas fa-heartbeat text-purple-500"></i> Consider "silent" MIs or other cardiac
                                events presenting as delirium.</li>
                        </ul>
                    </div>
                    <div>
                        <h2 class="section-title"><i class="fas fa-wine-glass-alt mr-2"></i>The Alcoholic Patient</h2>
                        <ul class="icon-list space-y-2">
                            <li><i class="fas fa-eye text-yellow-500"></i> Wernicke's Encephalopathy (Ataxia,
                                Ophthalmoplegia, Confusion). Give Thiamine BEFORE glucose.</li>
                            <li><i class="fas fa-user-clock text-orange-500"></i> Delirium Tremens (DTs) from withdrawal
                                can cause severe agitation, hallucinations, and autonomic instability.</li>
                            <li><i class="fas fa-brain text-red-500"></i> Increased risk of subdural hematomas from
                                frequent falls.</li>
                            <li><i class="fas fa-procedures text-blue-500"></i> Often have co-existing metabolic
                                derangements or hepatic encephalopathy.</li>
                        </ul>
                    </div>
                </div>
                <div class="flex justify-between mt-8"><button class="btn btn-secondary" data-on-click="prevSlide()"><i
                            class="fas fa-arrow-left"></i> Previous</button><button class="btn"
                        data-on-click="nextSlide()">Next Step <i class="fas fa-arrow-right"></i></button></div>
            </div>
        </div>
    </div>

    <!-- Slide 10: Summary -->
    <div class="slide" id="slide10">
        <div class="container">
            <div class="header">
                <h1>Summary</h1>
                <p>Key Takeaways</p>
            </div>
            <div class="content">
                <h2 class="section-title">AMS Management Checklist</h2>
                <div class="grid grid-cols-2 gap-6">
                    <div class="bg-green-50 p-6 rounded-lg">
                        <h3 class="font-bold text-xl mb-3 text-green-800"><i class="fas fa-check-circle mr-2"></i> Core
                            Principles</h3>
                        <ul class="list-disc pl-5 space-y-2">
                            <li><strong>Hypoglycemia First:</strong> All AMS is hypoglycemia until proven otherwise.
                            </li>
                            <li><strong>Broad Differential:</strong> Use a mnemonic like AEIOU TIPS.</li>
                            <li><strong>Look Everywhere:</strong> AMS can be the only sign of serious systemic illness.
                            </li>
                            <li><strong>History is Key:</strong> Collateral information from EMS/family is vital.</li>
                        </ul>
                    </div>
                    <div class="bg-blue-50 p-6 rounded-lg">
                        <h3 class="font-bold text-xl mb-3 text-blue-800"><i class="fas fa-bolt mr-2"></i> Immediate
                            Actions</h3>
                        <ul class="list-disc pl-5 space-y-2">
                            <li><strong>ABCs & Vitals:</strong> Don't forget temperature.</li>
                            <li><strong>Fingerstick Glucose:</strong> The most important initial test.</li>
                            <li><strong>Head CT:</strong> Have a low threshold for imaging.</li>
                            <li><strong>Early Antibiotics:</strong> If sepsis is suspected, treat early.</li>
                        </ul>
                    </div>
                </div>
                <div class="flex justify-between mt-8"><button class="btn btn-secondary" data-on-click="prevSlide()"><i
                            class="fas fa-arrow-left"></i> Previous</button><button class="btn"
                        data-on-click="nextSlide()">Next <i class="fas fa-arrow-right"></i></button></div>
            </div>
        </div>
    </div>

    <!-- Slide 11: Neurologic Assessment -->
    <div class="slide" id="slide11">
        <div class="container">
            <div class="header">
                <h1>Neurologic Assessment</h1>
                <p>Focal Findings & Localization</p>
            </div>
            <div class="content">
                <h2 class="section-title">Critical Neurologic Signs</h2>
                <div class="grid grid-cols-2 gap-6">
                    <div class="bg-red-50 p-6 rounded-lg">
                        <h3 class="font-bold text-xl mb-3 text-red-800"><i class="fas fa-brain mr-2"></i>Red Flags for
                            Immediate Action</h3>
                        <ul class="space-y-2 text-red-700">
                            <li><strong>• Asymmetric pupil:</strong> Possible herniation, urgent CT</li>
                            <li><strong>• Hemiparesis:</strong> Acute stroke, activate stroke protocol</li>
                            <li><strong>• Meningismus:</strong> Bacterial meningitis until proven otherwise</li>
                            <li><strong>• Papilledema:</strong> Increased ICP, emergent neurosurgery</li>
                            <li><strong>• Seizure activity:</strong> Status epilepticus, rapid benzodiazepines</li>
                        </ul>
                    </div>
                    <div class="bg-blue-50 p-6 rounded-lg">
                        <h3 class="font-bold text-xl mb-3 text-blue-800"><i class="fas fa-search mr-2"></i>Localizing
                            Signs</h3>
                        <ul class="space-y-2">
                            <li><strong>• Frontal lobe:</strong> Disinhibition, personality change</li>
                            <li><strong>• Temporal lobe:</strong> Complex partial seizures, déjà vu</li>
                            <li><strong>• Parietal lobe:</strong> Neglect, sensory changes</li>
                            <li><strong>• Occipital lobe:</strong> Visual field deficits, hallucinations</li>
                            <li><strong>• Cerebellum:</strong> Ataxia, nystagmus</li>
                        </ul>
                    </div>
                </div>
                <div class="highlight-box mt-6 bg-yellow-50 border-yellow-500">
                    <h3 class="font-bold text-lg text-yellow-800"><i class="fas fa-clock"></i> Time is Brain</h3>
                    <p class="text-yellow-700">In patients with focal neurologic findings, assume stroke until proven
                        otherwise. Door-to-CT time should be under 25 minutes for suspected acute stroke (AHA/ASA 2019).
                    </p>
                </div>
                <div class="flex justify-between mt-8"><button class="btn btn-secondary" data-on-click="prevSlide()"><i
                            class="fas fa-arrow-left"></i> Previous</button><button class="btn"
                        data-on-click="nextSlide()">Next <i class="fas fa-arrow-right"></i></button></div>
            </div>
        </div>
    </div>

    <!-- Slide 12: Metabolic Causes -->
    <div class="slide" id="slide12">
        <div class="container">
            <div class="header">
                <h1>Metabolic Causes</h1>
                <p>Endocrine & Electrolyte Disorders</p>
            </div>
            <div class="content">
                <h2 class="section-title">Common Metabolic AMS</h2>
                <div class="grid grid-cols-2 gap-6">
                    <div>
                        <h3 class="font-bold text-xl mb-3 text-purple-800"><i
                                class="fas fa-balance-scale mr-2"></i>Electrolyte Abnormalities</h3>
                        <div class="space-y-4">
                            <div class="bg-gray-50 p-4 rounded">
                                <h4 class="font-bold text-purple-700">Hyponatremia (&lt;135 mEq/L)</h4>
                                        <p class="text-sm">Confusion, lethargy, seizures. Correct slowly (&lt;10 mEq/L/day)
                                                to prevent central pontine myelinolysis.</p>
                            </div>
                            <div class="bg-gray-50 p-4 rounded">
                                <h4 class="font-bold text-purple-700">Hypernatremia (>145 mEq/L)</h4>
                                <p class="text-sm">Agitation, confusion, coma. Correct slowly with D5W or free water.
                                    Avoid rapid correction.</p>
                            </div>
                            <div class="bg-gray-50 p-4 rounded">
                                <h4 class="font-bold text-purple-700">Hypercalcemia (>10.5 mg/dL)</h4>
                                <p class="text-sm">"Stones, bones, groans, psychiatric overtones." Confusion, lethargy,
                                    coma.</p>
                            </div>
                        </div>
                    </div>
                    <div>
                        <h3 class="font-bold text-xl mb-3 text-green-800"><i
                                class="fas fa-stethoscope mr-2"></i>Endocrine Emergencies</h3>
                        <div class="space-y-4">
                            <div class="bg-gray-50 p-4 rounded">
                                <h4 class="font-bold text-green-700">Diabetic Ketoacidosis (DKA)</h4>
                                <p class="text-sm">Sweet breath odor, dehydration, AMS. pH &lt;7.3, glucose>250, ketones
                                        present.</p>
                            </div>
                            <div class="bg-gray-50 p-4 rounded">
                                <h4 class="font-bold text-green-700">Hyperglycemic Hyperosmolar State (HHS)</h4>
                                <p class="text-sm">Extreme hyperglycemia (>600), severe dehydration, coma. No ketones,
                                    very high osmolality.</p>
                            </div>
                            <div class="bg-gray-50 p-4 rounded">
                                <h4 class="font-bold text-green-700">Thyroid Storm</h4>
                                <p class="text-sm">Fever, tachycardia, AMS, diarrhea. Precipitated by stress, infection,
                                    or surgery.</p>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="flex justify-between mt-8"><button class="btn btn-secondary" data-on-click="prevSlide()"><i
                            class="fas fa-arrow-left"></i> Previous</button><button class="btn"
                        data-on-click="nextSlide()">Next <i class="fas fa-arrow-right"></i></button></div>
            </div>
        </div>
    </div>

    <!-- Slide 13: Infectious Causes -->
    <div class="slide" id="slide13">
        <div class="container">
            <div class="header">
                <h1>Infectious Causes</h1>
                <p>CNS & Systemic Infections</p>
            </div>
            <div class="content">
                <h2 class="section-title">Life-Threatening Infections</h2>
                <div class="grid grid-cols-3 gap-4">
                    <div class="bg-red-50 p-6 rounded-lg">
                        <h3 class="font-bold text-xl mb-3 text-red-800"><i class="fas fa-bacteria mr-2"></i>Bacterial
                            Meningitis</h3>
                        <ul class="space-y-2 text-red-700 text-sm">
                            <li><strong>Classic triad:</strong> Fever, headache, meningismus</li>
                            <li><strong>LP findings:</strong> High WBC, low glucose, high protein</li>
                            <li><strong>Empiric Rx:</strong> Ceftriaxone + vancomycin + dexamethasone</li>
                            <li><strong>Prophylaxis:</strong> Rifampin for close contacts</li>
                        </ul>
                    </div>
                    <div class="bg-orange-50 p-6 rounded-lg">
                        <h3 class="font-bold text-xl mb-3 text-orange-800"><i class="fas fa-virus mr-2"></i>Viral
                            Encephalitis</h3>
                        <ul class="space-y-2 text-orange-700 text-sm">
                            <li><strong>HSV most common:</strong> Fever, behavioral changes, seizures</li>
                            <li><strong>Diagnosis:</strong> PCR on CSF, MRI brain</li>
                            <li><strong>Treatment:</strong> Acyclovir 10mg/kg q8h</li>
                            <li><strong>Prophylaxis:</strong> None routinely</li>
                        </ul>
                    </div>
                    <div class="bg-blue-50 p-6 rounded-lg">
                        <h3 class="font-bold text-xl mb-3 text-blue-800"><i class="fas fa-lungs mr-2"></i>Pneumonia &
                            Sepsis</h3>
                        <ul class="space-y-2 text-blue-700 text-sm">
                            <li><strong>qSOFA criteria:</strong> AMS + tachycardia + tachypnea</li>
                            <li><strong>Diagnosis:</strong> CXR, blood cultures, lactate</li>
                            <li><strong>Treatment:</strong> Early antibiotics, IV fluids</li>
                            <li><strong>Monitoring:</strong> Serial lactates, vasopressors</li>
                        </ul>
                    </div>
                </div>
                <div class="highlight-box mt-6 bg-red-50 border-red-500">
                    <h3 class="font-bold text-lg text-red-800"><i class="fas fa-exclamation-triangle"></i> Sepsis
                        Recognition</h3>
                    <p class="text-red-700">AMS is often the first sign of sepsis. qSOFA score ≥2 predicts poor
                        outcomes. Start antibiotics within 1 hour of recognition (Surviving Sepsis Campaign 2021).</p>
                </div>
                <div class="flex justify-between mt-8"><button class="btn btn-secondary" data-on-click="prevSlide()"><i
                            class="fas fa-arrow-left"></i> Previous</button><button class="btn"
                        data-on-click="nextSlide()">Next <i class="fas fa-arrow-right"></i></button></div>
            </div>
        </div>
    </div>

    <!-- Slide 14: Toxicology -->
    <div class="slide" id="slide14">
        <div class="container">
            <div class="header">
                <h1>Toxicology</h1>
                <p>Overdose & Poisoning</p>
            </div>
            <div class="content">
                <h2 class="section-title">Common Toxicologic AMS</h2>
                <div class="grid grid-cols-2 gap-6">
                    <div>
                        <h3 class="font-bold text-xl mb-3 text-red-800"><i class="fas fa-pills mr-2"></i>Depressants
                        </h3>
                        <div class="space-y-4">
                            <div class="bg-gray-50 p-4 rounded">
                                <h4 class="font-bold text-red-700">Opioids</h4>
                                <p class="text-sm">Pinpoint pupils, respiratory depression. Naloxone 0.4mg IV q2-3min.
                                    Risk of precipitated withdrawal.</p>
                            </div>
                            <div class="bg-gray-50 p-4 rounded">
                                <h4 class="font-bold text-red-700">Benzodiazepines</h4>
                                <p class="text-sm">Slurred speech, ataxia, coma. Flumazenil 0.2mg IV (contraindicated in
                                    seizures, chronic use).</p>
                            </div>
                            <div class="bg-gray-50 p-4 rounded">
                                <h4 class="font-bold text-red-700">Alcohol</h4>
                                <p class="text-sm">Disinhibition, ataxia, coma. Supportive care. Thiamine 100mg IV
                                    before glucose.</p>
                            </div>
                        </div>
                    </div>
                    <div>
                        <h3 class="font-bold text-xl mb-3 text-green-800"><i
                                class="fas fa-exclamation-triangle mr-2"></i>Stimulants & Others</h3>
                        <div class="space-y-4">
                            <div class="bg-gray-50 p-4 rounded">
                                <h4 class="font-bold text-green-700">Anticholinergics</h4>
                                <p class="text-sm">"Hot as a hare, blind as a bat, dry as a bone, mad as a hatter."
                                    Physostigmine 1-2mg IV.</p>
                            </div>
                            <div class="bg-gray-50 p-4 rounded">
                                <h4 class="font-bold text-green-700">Serotonin Syndrome</h4>
                                <p class="text-sm">Agitation, hyperthermia, rigidity. Cyproheptadine 12mg PO,
                                    benzodiazepines.</p>
                            </div>
                            <div class="bg-gray-50 p-4 rounded">
                                <h4 class="font-bold text-green-700">Carbon Monoxide</h4>
                                <p class="text-sm">Cherry red skin, headache, coma. 100% FiO₂, hyperbaric oxygen if
                                    severe.</p>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="highlight-box mt-6">
                    <h3 class="font-bold text-lg"><i class="fas fa-flask"></i> Toxicology Workup</h3>
                    <p>Urine toxicology screen, acetaminophen/salicylate levels, and ethanol level. Consider
                        co-ingestions. Always treat the patient, not the tox screen.</p>
                </div>
                <div class="flex justify-between mt-8"><button class="btn btn-secondary" data-on-click="prevSlide()"><i
                            class="fas fa-arrow-left"></i> Previous</button><button class="btn"
                        data-on-click="nextSlide()">Next <i class="fas fa-arrow-right"></i></button></div>
            </div>
        </div>
    </div>

    <!-- Slide 15: Trauma -->
    <div class="slide" id="slide15">
        <div class="container">
            <div class="header">
                <h1>Trauma</h1>
                <p>Head Injury & AMS</p>
            </div>
            <div class="content">
                <h2 class="section-title">Traumatic Brain Injury</h2>
                <div class="grid grid-cols-2 gap-6">
                    <div class="bg-red-50 p-6 rounded-lg">
                        <h3 class="font-bold text-xl mb-3 text-red-800"><i class="fas fa-user-injured mr-2"></i>Mild TBI
                            (Concussion)</h3>
                        <ul class="space-y-2 text-red-700">
                            <li><strong>GCS 13-15:</strong> Brief LOC or amnesia</li>
                            <li><strong>CT not always needed:</strong> Canadian CT Head Rule</li>
                            <li><strong>Management:</strong> Rest, analgesia, antiemetics</li>
                            <li><strong>Follow-up:</strong> Monitor for deterioration</li>
                        </ul>
                    </div>
                    <div class="bg-orange-50 p-6 rounded-lg">
                        <h3 class="font-bold text-xl mb-3 text-orange-800"><i
                                class="fas fa-brain mr-2"></i>Moderate/Severe TBI</h3>
                        <ul class="space-y-2 text-orange-700">
                            <li><strong>GCS &lt;13:</strong> Urgent CT, neurosurgery consult</li>
                            <li><strong>ICP management:</strong> Head of bed 30°, normotension</li>
                            <li><strong>Hypoxia/hypercarbia:</strong> Intubate if needed</li>
                            <li><strong>Seizure prophylaxis:</strong> Phenytoin if indicated</li>
                        </ul>
                    </div>
                </div>
                <div class="highlight-box mt-6 bg-yellow-50 border-yellow-500">
                    <h3 class="font-bold text-lg text-yellow-800"><i class="fas fa-exclamation-triangle"></i> Pediatric
                        Considerations</h3>
                    <p class="text-yellow-700">Children have more brain water content and less skull protection. Same
                        GCS scoring, but different CT thresholds. Consider non-accidental trauma.</p>
                </div>
                <div class="flex justify-between mt-8"><button class="btn btn-secondary" data-on-click="prevSlide()"><i
                            class="fas fa-arrow-left"></i> Previous</button><button class="btn"
                        data-on-click="nextSlide()">Next <i class="fas fa-arrow-right"></i></button></div>
            </div>
        </div>
    </div>

    <!-- Slide 16: Stroke & Vascular -->
    <div class="slide" id="slide16">
        <div class="container">
            <div class="header">
                <h1>Stroke & Vascular</h1>
                <p>Cerebrovascular Emergencies</p>
            </div>
            <div class="content">
                <h2 class="section-title">Acute Stroke Management</h2>
                <div class="grid grid-cols-2 gap-6">
                    <div class="bg-blue-50 p-6 rounded-lg">
                        <h3 class="font-bold text-xl mb-3 text-blue-800"><i class="fas fa-clock mr-2"></i>Ischemic
                            Stroke</h3>
                        <ul class="space-y-2">
                            <li><strong>Time window:</strong>
                                IV thrombolysis typically within 4.5 hours; thrombectomy can extend to 24 hours in
                                selected large-vessel occlusions with imaging support</li>
                            <li><strong>Imaging:</strong> Non-contrast CT, CTA, CTP if available</li>
                            <li><strong>Thrombolytics:</strong> Alteplase or tenecteplase may be used in eligible
                                patients, depending on protocol</li>
                            <li><strong>Blood pressure:</strong>
                                &lt;185 /110 before IV thrombolysis</li>
                        </ul>
                    </div>
                    <div class="bg-red-50 p-6 rounded-lg">
                        <h3 class="font-bold text-xl mb-3 text-red-800"><i class="fas fa-tint mr-2"></i>Hemorrhagic
                            Stroke</h3>
                        <ul class="space-y-2 text-red-700">
                            <li><strong>Risk factors:</strong> Hypertension, anticoagulation, AVMs</li>
                            <li><strong>Imaging:</strong> CT shows hyperdense blood</li>
                            <li><strong>Blood pressure:</strong>
                                &lt;140 /90 (INTERACT-2 trial)</li>
                            <li><strong>Reversal:</strong> PCC for warfarin, andexanet for DOACs</li>
                        </ul>
                    </div>
                </div>
                <div class="highlight-box mt-6">
                    <h3 class="font-bold text-lg"><i class="fas fa-stethoscope"></i> Stroke Mimics</h3>
                    <p>AMS can mimic stroke. Consider hypoglycemia, seizures, migraine, and toxic-metabolic causes.
                        Always rule out hypoglycemia first!</p>
                </div>
                <div class="flex justify-between mt-8"><button class="btn btn-secondary" data-on-click="prevSlide()"><i
                            class="fas fa-arrow-left"></i> Previous</button><button class="btn"
                        data-on-click="nextSlide()">Next <i class="fas fa-arrow-right"></i></button></div>
            </div>
        </div>
    </div>

    <!-- Slide 17: Seizures -->
    <div class="slide" id="slide17">
        <div class="container">
            <div class="header">
                <h1>Seizures</h1>
                <p>Status Epilepticus & Post-Ictal</p>
            </div>
            <div class="content">
                <h2 class="section-title">Seizure-Related AMS</h2>
                <div class="grid grid-cols-2 gap-6">
                    <div>
                        <h3 class="font-bold text-xl mb-3 text-orange-800"><i class="fas fa-bolt mr-2"></i>Status
                            Epilepticus</h3>
                        <div class="space-y-4">
                            <div class="bg-gray-50 p-4 rounded">
                                <h4 class="font-bold text-orange-700">Definition</h4>
                                <p class="text-sm">Seizure >5 minutes or recurrent seizures without return to baseline
                                    consciousness.</p>
                            </div>
                            <div class="bg-gray-50 p-4 rounded">
                                <h4 class="font-bold text-orange-700">First-line: Benzodiazepines</h4>
                                <p class="text-sm">Lorazepam 0.1mg/kg IV or diazepam 0.15mg/kg IV. IM midazolam 10mg if
                                    no IV.</p>
                            </div>
                            <div class="bg-gray-50 p-4 rounded">
                                <h4 class="font-bold text-orange-700">Second-line: Antiepileptics</h4>
                                <p class="text-sm">Fosphenytoin 20mg/kg IV or levetiracetam 40-60mg/kg IV.</p>
                            </div>
                        </div>
                    </div>
                    <div>
                        <h3 class="font-bold text-xl mb-3 text-blue-800"><i class="fas fa-brain mr-2"></i>Post-Ictal
                            State</h3>
                        <div class="space-y-4">
                            <div class="bg-gray-50 p-4 rounded">
                                <h4 class="font-bold text-blue-700">Todd's Paralysis</h4>
                                <p class="text-sm">Transient weakness after seizure. Resolves over hours. Do not
                                    misdiagnose as stroke!</p>
                            </div>
                            <div class="bg-gray-50 p-4 rounded">
                                <h4 class="font-bold text-blue-700">Post-Ictal Confusion</h4>
                                <p class="text-sm">AMS after seizure. Usually resolves within 30-60 minutes. Protect
                                    airway.</p>
                            </div>
                            <div class="bg-gray-50 p-4 rounded">
                                <h4 class="font-bold text-blue-700">Workup</h4>
                                <p class="text-sm">Check glucose, electrolytes, tox screen. CT if first seizure or focal
                                    findings.</p>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="flex justify-between mt-8"><button class="btn btn-secondary" data-on-click="prevSlide()"><i
                            class="fas fa-arrow-left"></i> Previous</button><button class="btn"
                        data-on-click="nextSlide()">Next <i class="fas fa-arrow-right"></i></button></div>
            </div>
        </div>
    </div>

    <!-- Slide 18: Psychiatric -->
    <div class="slide" id="slide18">
        <div class="container">
            <div class="header">
                <h1>Psychiatric Causes</h1>
                <p>Organic vs Functional AMS</p>
            </div>
            <div class="content">
                <h2 class="section-title">Differentiating Psychiatric AMS</h2>
                <div class="grid grid-cols-2 gap-6">
                    <div class="bg-purple-50 p-6 rounded-lg">
                        <h3 class="font-bold text-xl mb-3 text-purple-800"><i class="fas fa-user-md mr-2"></i>Organic
                            AMS</h3>
                        <ul class="space-y-2">
                            <li><strong>• Acute onset:</strong> Hours to days</li>
                            <li><strong>• Fluctuating level:</strong> Waxes and wanes</li>
                            <li><strong>• Disorganized thinking:</strong> Incoherent speech</li>
                            <li><strong>• Autonomic instability:</strong> Vitals abnormal</li>
                            <li><strong>• Abnormal exam:</strong> Focal findings, meningeal signs</li>
                        </ul>
                    </div>
                    <div class="bg-blue-50 p-6 rounded-lg">
                        <h3 class="font-bold text-xl mb-3 text-blue-800"><i class="fas fa-brain mr-2"></i>Functional
                            Psychiatric</h3>
                        <ul class="space-y-2">
                            <li><strong>• Subacute onset:</strong> Days to weeks</li>
                            <li><strong>• Stable level:</strong> Consistent presentation</li>
                            <li><strong>• Organized thinking:</strong> Paranoid delusions, hallucinations</li>
                            <li><strong>• Normal vitals:</strong> No autonomic instability</li>
                            <li><strong>• Normal exam:</strong> No focal neurological findings</li>
                        </ul>
                    </div>
                </div>
                <div class="highlight-box mt-6 bg-yellow-50 border-yellow-500">
                    <h3 class="font-bold text-lg text-yellow-800"><i class="fas fa-balance-scale"></i> Rule Out Organic
                        First</h3>
                    <p class="text-yellow-700">Never diagnose "psychiatric" AMS without ruling out organic causes. Up to
                        50% of "psychiatric" presentations have organic etiology. Always check glucose first!</p>
                </div>
                <div class="flex justify-between mt-8"><button class="btn btn-secondary" data-on-click="prevSlide()"><i
                            class="fas fa-arrow-left"></i> Previous</button><button class="btn"
                        data-on-click="nextSlide()">Next <i class="fas fa-arrow-right"></i></button></div>
            </div>
        </div>
    </div>

    <!-- Slide 19: Special Populations -->
    <div class="slide" id="slide19">
        <div class="container">
            <div class="header">
                <h1>Special Populations</h1>
                <p>Elderly, Pediatrics, Pregnancy</p>
            </div>
            <div class="content">
                <h2 class="section-title">Age-Specific Considerations</h2>
                <div class="grid grid-cols-3 gap-4">
                    <div class="bg-green-50 p-6 rounded-lg">
                        <h3 class="font-bold text-xl mb-3 text-green-800"><i
                                class="fas fa-user-friends mr-2"></i>Elderly (>65)</h3>
                        <ul class="space-y-2 text-green-700 text-sm">
                            <li><strong>Infection:</strong> UTI, pneumonia common causes</li>
                            <li><strong>Medications:</strong> Polypharmacy increases risk</li>
                            <li><strong>Atrial fibrillation:</strong> Cardioembolic stroke</li>
                            <li><strong>Delirium:</strong> Often multifactorial</li>
                        </ul>
                    </div>
                    <div class="bg-blue-50 p-6 rounded-lg">
                        <h3 class="font-bold text-xl mb-3 text-blue-800"><i class="fas fa-child mr-2"></i>Pediatric</h3>
                        <ul class="space-y-2 text-blue-700 text-sm">
                            <li><strong>Febrile seizures:</strong> Common in 6mo-5yr</li>
                            <li><strong>Meningitis:</strong> High mortality, low threshold for LP</li>
                            <li><strong>Ingestion:</strong> Accidental poisonings</li>
                            <li><strong>Non-accidental trauma:</strong> Always consider</li>
                        </ul>
                    </div>
                    <div class="bg-pink-50 p-6 rounded-lg">
                        <h3 class="font-bold text-xl mb-3 text-pink-800"><i class="fas fa-baby mr-2"></i>Pregnancy</h3>
                        <ul class="space-y-2 text-pink-700 text-sm">
                            <li><strong>Eclampsia:</strong> Seizures, hypertension</li>
                            <li><strong>Wernicke encephalopathy:</strong> Thiamine deficiency</li>
                            <li><strong>Amniotic fluid embolism:</strong> Sudden onset</li>
                            <li><strong>Medications:</strong> Teratogenic considerations</li>
                        </ul>
                    </div>
                </div>
                <div class="flex justify-between mt-8"><button class="btn btn-secondary" data-on-click="prevSlide()"><i
                            class="fas fa-arrow-left"></i> Previous</button><button class="btn"
                        data-on-click="nextSlide()">Next <i class="fas fa-arrow-right"></i></button></div>
            </div>
        </div>
    </div>

    <!-- Slide 20: Disposition -->
    <div class="slide" id="slide20">
        <div class="container">
            <div class="header">
                <h1>Disposition</h1>
                <p>Admission vs Discharge</p>
            </div>
            <div class="content">
                <h2 class="section-title">Risk Stratification</h2>
                <div class="grid grid-cols-2 gap-6">
                    <div class="bg-green-50 p-6 rounded-lg">
                        <h3 class="font-bold text-xl mb-3 text-green-800"><i class="fas fa-home mr-2"></i>Safe for
                            Discharge</h3>
                        <ul class="space-y-2">
                            <li><strong>• Resolved AMS:</strong> Back to baseline mental status</li>
                            <li><strong>• No focal findings:</strong> Normal neurological exam</li>
                            <li><strong>• Social support:</strong> Reliable caregiver available</li>
                            <li><strong>• Follow-up arranged:</strong> Primary care or neurology</li>
                            <li><strong>• No high-risk features:</strong> Age &lt;65, no comorbidities</li>
                        </ul>
                    </div>
                    <div class="bg-red-50 p-6 rounded-lg">
                        <h3 class="font-bold text-xl mb-3 text-red-800"><i class="fas fa-hospital mr-2"></i>Requires
                            Admission</h3>
                        <ul class="space-y-2 text-red-700">
                            <li><strong>• Persistent AMS:</strong> Ongoing altered mental status</li>
                            <li><strong>• Abnormal imaging:</strong> CT/MRI abnormalities</li>
                            <li><strong>• Systemic illness:</strong> Sepsis, metabolic derangements</li>
                            <li><strong>• Toxicology:</strong> Overdose requiring monitoring</li>
                            <li><strong>• No social support:</strong> Unable to care for self</li>
                        </ul>
                    </div>
                </div>
                <div class="highlight-box mt-6">
                    <h3 class="font-bold text-lg"><i class="fas fa-users"></i> Observation Units</h3>
                    <p>Consider observation admission for patients with resolved AMS but unclear etiology. 23-hour
                        observation may be appropriate for ruling out serious causes.</p>
                </div>
                <div class="flex justify-between mt-8"><button class="btn btn-secondary" data-on-click="prevSlide()"><i
                            class="fas fa-arrow-left"></i> Previous</button><button class="btn"
                        data-on-click="nextSlide()">Next <i class="fas fa-arrow-right"></i></button></div>
            </div>
        </div>
    </div>

    <!-- Slide 21: Advanced Considerations -->
    <div class="slide" id="slide21">
        <div class="container">
            <div class="header">
                <h1>Advanced Considerations</h1>
                <p>Specialized Scenarios</p>
            </div>
            <div class="content">
                <h2 class="section-title">Complex AMS Presentations</h2>
                <div class="grid grid-cols-2 gap-6">
                    <div class="bg-indigo-50 p-6 rounded-lg">
                        <h3 class="font-bold text-xl mb-3 text-indigo-800"><i
                                class="fas fa-brain mr-2"></i>Non-Convulsive Status Epilepticus</h3>
                        <ul class="space-y-2">
                            <li><strong>Presentation:</strong> Subtle AMS without obvious seizures</li>
                            <li><strong>Diagnosis:</strong> EEG required for confirmation</li>
                            <li><strong>Treatment:</strong> Benzodiazepines, then antiepileptics</li>
                            <li><strong>Key:</strong> Consider in unexplained AMS with twitching</li>
                        </ul>
                    </div>
                    <div class="bg-teal-50 p-6 rounded-lg">
                        <h3 class="font-bold text-xl mb-3 text-teal-800"><i class="fas fa-user-md mr-2"></i>Autoimmune
                            Encephalitis</h3>
                        <ul class="space-y-2">
                            <li><strong>Presentation:</strong> Subacute AMS with psychiatric symptoms</li>
                            <li><strong>Diagnosis:</strong> Autoantibody panel, MRI changes</li>
                            <li><strong>Treatment:</strong> Immunotherapy (steroids, IVIG)</li>
                            <li><strong>Key:</strong> Consider in young patients with AMS</li>
                        </ul>
                    </div>
                </div>
                <div class="flex justify-between mt-8"><button class="btn btn-secondary" data-on-click="prevSlide()"><i
                            class="fas fa-arrow-left"></i> Previous</button><button class="btn"
                        data-on-click="nextSlide()">Next <i class="fas fa-arrow-right"></i></button></div>
            </div>
        </div>
    </div>

    <!-- Slide 22: Summary -->
    <div class="slide" id="slide22">
        <div class="container">
            <div class="header">
                <h1>Summary</h1>
                <p>Mastering AMS Assessment</p>
            </div>
            <div class="content">
                <h2 class="section-title">Key Takeaways</h2>
                <div class="grid grid-cols-3 gap-4 mb-6">
                    <div class="bg-purple-50 p-4 rounded-lg text-center">
                        <i class="fas fa-flask text-3xl text-purple-600 mb-2"></i>
                        <h3 class="font-bold text-purple-800">Glucose First</h3>
                        <p class="text-sm text-purple-700">Always check fingerstick glucose immediately</p>
                    </div>
                    <div class="bg-blue-50 p-4 rounded-lg text-center">
                        <i class="fas fa-list text-3xl text-blue-600 mb-2"></i>
                        <h3 class="font-bold text-blue-800">AEIOU TIPS</h3>
                        <p class="text-sm text-blue-700">Systematic mnemonic for differential diagnosis</p>
                    </div>
                    <div class="bg-green-50 p-4 rounded-lg text-center">
                        <i class="fas fa-stethoscope text-3xl text-green-600 mb-2"></i>
                        <h3 class="font-bold text-green-800">Broad Workup</h3>
                        <p class="text-sm text-green-700">AMS can be sign of serious systemic illness</p>
                    </div>
                </div>
                <div class="bg-gray-50 p-6 rounded-lg">
                    <h3 class="font-bold text-xl mb-4 text-gray-800"><i class="fas fa-graduation-cap mr-2"></i>Your AMS
                        Mastery Checklist</h3>
                    <div class="grid grid-cols-2 gap-4 text-sm">
                        <ul class="space-y-1">
                            <li><i class="fas fa-check text-green-600 mr-2"></i>Check glucose immediately</li>
                            <li><i class="fas fa-check text-green-600 mr-2"></i>Assess ABCs and vital signs</li>
                            <li><i class="fas fa-check text-green-600 mr-2"></i>Obtain collateral history</li>
                            <li><i class="fas fa-check text-green-600 mr-2"></i>Consider head CT when indicated</li>
                        </ul>
                        <ul class="space-y-1">
                            <li><i class="fas fa-check text-green-600 mr-2"></i>Use AEIOU TIPS mnemonic</li>
                            <li><i class="fas fa-check text-green-600 mr-2"></i>Treat reversible causes early</li>
                            <li><i class="fas fa-check text-green-600 mr-2"></i>Consider special populations</li>
                            <li><i class="fas fa-check text-green-600 mr-2"></i>Appropriate disposition planning</li>
                        </ul>
                    </div>
                </div>
                <div class="text-center mt-8">
                    <button class="btn" data-on-click="startQuiz()">Begin Quiz <i class="fas fa-question-circle"></i></button>
                </div>
            </div>
        </div>
    </div>

    <!-- Slide 23: MCQ 1 -->
    <div class="slide" id="slide23">
        <div class="container">
            <div class="header">
                <h1>Quiz Question 1</h1>
                <p>Test Your Knowledge</p>
            </div>
            <div class="content">
                <h2 class="section-title">What is the single most important bedside test to perform immediately on any
                    patient with AMS?</h2>
                <div class="space-y-3 mt-6">
                    <div class="quiz-option" data-on-click="selectQuizAnswer(this, 0, 1)">
                        <span class="font-bold mr-3">A.</span>
                        <div>Complete neurological examination</div>
                    </div>
                    <div class="quiz-option" data-on-click="selectQuizAnswer(this, 1, 1)">
                        <span class="font-bold mr-3">B.</span>
                        <div>Fingerstick glucose measurement</div>
                    </div>
                    <div class="quiz-option" data-on-click="selectQuizAnswer(this, 2, 1)">
                        <span class="font-bold mr-3">C.</span>
                        <div>Urine toxicology screen</div>
                    </div>
                    <div class="quiz-option" data-on-click="selectQuizAnswer(this, 3, 1)">
                        <span class="font-bold mr-3">D.</span>
                        <div>CT scan of the head</div>
                    </div>
                </div>
                <div id="quizExplanation1" class="quiz-explanation mt-6" style="display: none;">
                    <h4>Correct! Fingerstick glucose measurement</h4>
                    <p>Correct. All AMS is hypoglycemia until proven otherwise. Glucose is the most important and easily
                        reversible cause of AMS. Always check glucose first!</p>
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

    <!-- Slide 24: MCQ 2 -->
    <div class="slide" id="slide24">
        <div class="container">
            <div class="header">
                <h1>Quiz Question 2</h1>
                <p>Test Your Knowledge</p>
            </div>
            <div class="content">
                <h2 class="section-title">Which of the following is NOT a component of the AEIOU TIPS mnemonic for AMS
                    causes?</h2>
                <div class="space-y-3 mt-6">
                    <div class="quiz-option" data-on-click="selectQuizAnswer(this, 0, 2)">
                        <span class="font-bold mr-3">A.</span>
                        <div>Alcohol</div>
                    </div>
                    <div class="quiz-option" data-on-click="selectQuizAnswer(this, 1, 2)">
                        <span class="font-bold mr-3">B.</span>
                        <div>Epilepsy</div>
                    </div>
                    <div class="quiz-option" data-on-click="selectQuizAnswer(this, 2, 2)">
                        <span class="font-bold mr-3">C.</span>
                        <div>Infection</div>
                    </div>
                    <div class="quiz-option" data-on-click="selectQuizAnswer(this, 3, 2)">
                        <span class="font-bold mr-3">D.</span>
                        <div>Under-dosing</div>
                    </div>
                </div>
                <div id="quizExplanation2" class="quiz-explanation mt-6" style="display: none;">
                    <h4>Correct! Under-dosing</h4>
                    <p>Correct. AEIOU TIPS stands for: Alcohol, Epilepsy, Insulin, Overdose, Uremia, Trauma, Infection,
                        Psychiatric, Stroke. "Under-dosing" is not part of this mnemonic.</p>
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

    <!-- Slide 25: MCQ 3 -->
    <div class="slide" id="slide25">
        <div class="container">
            <div class="header">
                <h1>Quiz Question 3</h1>
                <p>Test Your Knowledge</p>
            </div>
            <div class="content">
                <h2 class="section-title">In suspected bacterial meningitis, what is the most appropriate empiric
                    antibiotic regimen?</h2>
                <div class="space-y-3 mt-6">
                    <div class="quiz-option" data-on-click="selectQuizAnswer(this, 0, 3)">
                        <span class="font-bold mr-3">A.</span>
                        <div>Ciprofloxacin alone</div>
                    </div>
                    <div class="quiz-option" data-on-click="selectQuizAnswer(this, 1, 3)">
                        <span class="font-bold mr-3">B.</span>
                        <div>Ceftriaxone + vancomycin + dexamethasone</div>
                    </div>
                    <div class="quiz-option" data-on-click="selectQuizAnswer(this, 2, 3)">
                        <span class="font-bold mr-3">C.</span>
                        <div>Penicillin G alone</div>
                    </div>
                    <div class="quiz-option" data-on-click="selectQuizAnswer(this, 3, 3)">
                        <span class="font-bold mr-3">D.</span>
                        <div>Azithromycin + metronidazole</div>
                    </div>
                </div>
                <div id="quizExplanation3" class="quiz-explanation mt-6" style="display: none;">
                    <h4>Correct! Ceftriaxone + vancomycin + dexamethasone</h4>
                    <p>Correct. Empiric therapy for bacterial meningitis includes ceftriaxone (for most organisms) +
                        vancomycin (for resistant pneumococcus) + dexamethasone (for pneumococcal meningitis).</p>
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

    <!-- Slide 26: MCQ 4 -->
    <div class="slide" id="slide26">
        <div class="container">
            <div class="header">
                <h1>Quiz Question 4</h1>
                <p>Test Your Knowledge</p>
            </div>
            <div class="content">
                <h2 class="section-title">What is the standard time window for routine IV alteplase administration in acute
                    ischemic stroke?</h2>
                <div class="space-y-3 mt-6">
                    <div class="quiz-option" data-on-click="selectQuizAnswer(this, 0, 4)">
                        <span class="font-bold mr-3">A.</span>
                        <div>3 hours</div>
                    </div>
                    <div class="quiz-option" data-on-click="selectQuizAnswer(this, 1, 4)">
                        <span class="font-bold mr-3">B.</span>
                        <div>4.5 hours</div>
                    </div>
                    <div class="quiz-option" data-on-click="selectQuizAnswer(this, 2, 4)">
                        <span class="font-bold mr-3">C.</span>
                        <div>6 hours</div>
                    </div>
                    <div class="quiz-option" data-on-click="selectQuizAnswer(this, 3, 4)">
                        <span class="font-bold mr-3">D.</span>
                        <div>12 hours</div>
                    </div>
                </div>
                <div id="quizExplanation4" class="quiz-explanation mt-6" style="display: none;">
                    <h4>Correct! 4.5 hours</h4>
                    <p>Correct. The standard IV alteplase window is 4.5 hours from last known well in eligible
                        patients. Selected patients may still qualify for imaging-guided extended thrombolysis or
                        thrombectomy up to 24 hours.</p>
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

    <!-- Slide 27: MCQ 5 -->
    <div class="slide" id="slide27">
        <div class="container">
            <div class="header">
                <h1>Quiz Question 5</h1>
                <p>Test Your Knowledge</p>
            </div>
            <div class="content">
                <h2 class="section-title">What is the definition of status epilepticus?</h2>
                <div class="space-y-3 mt-6">
                    <div class="quiz-option" data-on-click="selectQuizAnswer(this, 0, 5)">
                        <span class="font-bold mr-3">A.</span>
                        <div>Any seizure lasting more than 30 seconds</div>
                    </div>
                    <div class="quiz-option" data-on-click="selectQuizAnswer(this, 1, 5)">
                        <span class="font-bold mr-3">B.</span>
                        <div>Seizure lasting more than 5 minutes or recurrent seizures without return to consciousness
                        </div>
                    </div>
                    <div class="quiz-option" data-on-click="selectQuizAnswer(this, 2, 5)">
                        <span class="font-bold mr-3">C.</span>
                        <div>Multiple seizures in a 24-hour period</div>
                    </div>
                    <div class="quiz-option" data-on-click="selectQuizAnswer(this, 3, 5)">
                        <span class="font-bold mr-3">D.</span>
                        <div>Seizure requiring endotracheal intubation</div>
                    </div>
                </div>
                <div id="quizExplanation5" class="quiz-explanation mt-6" style="display: none;">
                    <h4>Correct! Seizure lasting more than 5 minutes or recurrent seizures without return to
                        consciousness</h4>
                    <p>Correct. Status epilepticus is defined as a seizure lasting >5 minutes or recurrent seizures
                        without return to baseline mental status. It requires immediate benzodiazepine therapy.</p>
                </div>
                <div class="flex justify-between mt-8">
                    <button class="btn btn-secondary" data-on-click="prevSlide()"><i class="fas fa-arrow-left"></i>
                        Previous</button>
                    <button class="btn" data-on-click="nextSlide()" id="nextBtn5" style="display: none;">Finish Quiz <i
                            class="fas fa-trophy"></i></button>
                </div>
            </div>
        </div>
    </div>

    <!-- Slide 28: Completion -->
    <div class="slide" id="slide28">
        <div class="container">
            <div class="header">
                <h1>Course Completed!</h1>
                <p>Altered Mental Status - References & Final Assessment</p>
            </div>
            <div class="content">
                <h2 class="section-title">Key Guidelines and Studies</h2>
                <div class="grid grid-cols-2 gap-6 mb-8">
                    <div class="bg-blue-50 p-4 rounded-lg">
                        <h4 class="font-bold text-blue-800">Current AMS Guidance (2026 review)</h4>
                        <ul class="space-y-1 text-sm">
                            <li>• AHA/ASA stroke and post-arrest neurologic care guidance</li>
                            <li>• IDSA meningitis and encephalitis guidance</li>
                            <li>• Toxic-metabolic, delirium, and toxidrome evaluation frameworks for the ED</li>
                        </ul>
                    </div>
                    <div class="bg-green-50 p-4 rounded-lg">
                        <h4 class="font-bold text-green-800">IDSA & Epilepsy Society</h4>
                        <ul class="space-y-1 text-sm">
                            <li>• Bacterial Meningitis Management</li>
                            <li>• Status Epilepticus Protocols</li>
                            <li>• Benzodiazepine-first approach</li>
                        </ul>
                    </div>
                </div>

                <div class="text-center">
                    <div class="bg-green-50 p-8 rounded-lg mb-6">
                        <i class="fas fa-trophy text-6xl text-green-600 mb-4"></i>
                        <h2 class="text-2xl font-bold text-green-800 mb-2">Congratulations!</h2>
                        <p class="text-lg text-green-700">You have successfully completed the Altered Mental Status
                            Evaluation course.</p>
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
                                <td style="padding:0.75rem; border-bottom:1px solid #e5e7eb; width:34%;"><strong>Immediate reversible causes</strong></td>
                                <td style="padding:0.75rem; border-bottom:1px solid #e5e7eb;">Check airway, glucose, oxygenation, temperature, and naloxone need first</td>
                            </tr>
                            <tr>
                                <td style="padding:0.75rem; border-bottom:1px solid #e5e7eb; width:34%;"><strong>Focal deficit or seizure concern</strong></td>
                                <td style="padding:0.75rem; border-bottom:1px solid #e5e7eb;">Escalate to neuroimaging, seizure therapy, and stroke-style reassessment</td>
                            </tr>
                            <tr>
                                <td style="padding:0.75rem; border-bottom:1px solid #e5e7eb; width:34%;"><strong>Persistent unclear AMS</strong></td>
                                <td style="padding:0.75rem; border-bottom:1px solid #e5e7eb;">Broaden to toxin, infection, metabolic, and CNS workup</td>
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
        const totalSlides = 28;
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
        function prevSlide() { if (currentSlide > 1) showSlide(currentSlide - 1); }

        function showDetails(type) {
            const detailsContainer = document.getElementById('details');
            if (!detailsContainer) return;
            let content = '';
            switch (type) {
                case 'a':
                    content = `<div class="p-4 bg-blue-50 rounded-lg border-l-4 border-blue-500"><h3 class="font-bold text-xl text-blue-700 mb-2">A: Alcohol, Acidosis, Ammonia</h3><p class="mt-2 text-sm"><strong>Pearl:</strong> Don't forget alcohol withdrawal (delirium tremens) can present with agitation and hallucinations, not just somnolence.</p></div>`;
                    break;
                case 'e':
                    content = `<div class="p-4 bg-green-50 rounded-lg border-l-4 border-green-500"><h3 class="font-bold text-xl text-green-700 mb-2">E: Electrolytes, Endocrine, Encephalopathy</h3><p class="mt-2 text-sm"><strong>Pearl:</strong> Extreme sodium (hyponatremia or hypernatremia) and calcium abnormalities are common culprits. Think myxedema coma (hypothyroid) or thyroid storm.</p></div>`;
                    break;
                case 'i':
                    content = `<div class="p-4 bg-yellow-50 rounded-lg border-l-4 border-yellow-500"><h3 class="font-bold text-xl text-yellow-700 mb-2">I: Insulin (Hypo/Hyperglycemia)</h3><p class="mt-2 text-sm"><strong>Pearl:</strong> Hypoglycemia can perfectly mimic a stroke. Hyperglycemia in the form of DKA or HHS is a common cause of AMS.</p></div>`;
                    break;
                case 'o':
                    content = `<div class="p-4 bg-red-50 rounded-lg border-l-4 border-red-500"><h3 class="font-bold text-xl text-red-700 mb-2">O: Oxygen (Hypoxia) & Opiates/Overdose</h3><p class="mt-2 text-sm"><strong>Pearl:</strong> Hypoxia is a direct brain poison. Also consider hypercarbia (CO₂ narcosis) in COPD patients.</p></div>`;
                    break;
                case 'u':
                    content = `<div class="p-4 bg-purple-50 rounded-lg border-l-4 border-purple-500"><h3 class="font-bold text-xl text-purple-700 mb-2">U: Uremia</h3><p class="mt-2 text-sm"><strong>Pearl:</strong> Seen in end-stage renal disease. Patients often present with asterixis ("flapping" tremor of the hands).</p></div>`;
                    break;
                case 't':
                    content = `<div class="p-4 bg-orange-50 rounded-lg border-l-4 border-orange-500"><h3 class="font-bold text-xl text-orange-700 mb-2">T: Trauma, Temperature, Toxins</h3><p class="mt-2 text-sm"><strong>Pearl:</strong> Suspect intracranial bleeding in any elderly or anticoagulated patient with a fall, even a minor one. Check core temperature.</p></div>`;
                    break;
                case 'i2':
                    content = `<div class="p-4 bg-teal-50 rounded-lg border-l-4 border-teal-500"><h3 class="font-bold text-xl text-teal-700 mb-2">I: Infection</h3><p class="mt-2 text-sm"><strong>Pearl:</strong> UTI and pneumonia are the most common causes of delirium in the elderly. Suspect meningitis in patients with fever, headache, and neck stiffness.</p></div>`;
                    break;
                case 'p':
                    content = `<div class="p-4 bg-pink-50 rounded-lg border-l-4 border-pink-500"><h3 class="font-bold text-xl text-pink-700 mb-2">P: Psychiatric & Polypharmacy</h3><p class="mt-2 text-sm"><strong>Pearl:</strong> Psychiatric is a diagnosis of exclusion. Always rule out organic causes first. Polypharmacy is a huge contributor in the elderly.</p></div>`;
                    break;
                case 's':
                    content = `<div class="p-4 bg-gray-100 rounded-lg border-l-4 border-gray-500"><h3 class="font-bold text-xl text-gray-700 mb-2">S: Stroke, Seizure, SAH, Shock</h3><p class="mt-2 text-sm"><strong>Pearl:</strong> A post-ictal state after a seizure is a very common cause of AMS. Subarachnoid hemorrhage often presents with the "worst headache of life" before AMS develops.</p></div>`;
                    break;
            }
            detailsContainer.innerHTML = content;
            detailsContainer.scrollIntoView({ behavior: 'smooth', block: 'center' });
        }

        function showNeuroDetails(type) {
            const detailsContainer = document.getElementById('details-neuro');
            if (!detailsContainer) return;
            let content = '';
            switch (type) {
                case 'stroke':
                    content = `<div class="p-4 bg-yellow-50 rounded-lg border-l-4 border-yellow-500">
                                 <h3 class="font-bold text-xl text-yellow-700 mb-2">Stroke Mimics & Management</h3>
                                 <p><strong>Top Mimic:</strong> Hypoglycemia! Always check a glucose first.</p>
                                 <p><strong>Key Exam:</strong> Use the Cincinnati Prehospital Stroke Scale (Face, Arms, Speech).</p>
                                 <p><strong>Action:</strong> If suspected, activate stroke protocol and get a non-contrast head CT immediately. Do not delay.</p>
                               </div>`;
                    break;
                case 'seizure':
                    content = `<div class="p-4 bg-purple-50 rounded-lg border-l-4 border-purple-500">
                                 <h3 class="font-bold text-xl text-purple-700 mb-2">The Post-Ictal State</h3>
                                 <p><strong>Hallmark:</strong> A period of confusion, agitation, or somnolence that follows a seizure and gradually improves.</p>
                                 <p><strong>Workup:</strong> Check for causes like hypoglycemia or hyponatremia. In a patient with a known seizure disorder, check anti-epileptic drug levels.</p>
                                 <p><strong>Action:</strong> Protect the patient, support ABCs, and allow them to recover unless they have repeated seizures (status epilepticus).</p>
                               </div>`;
                    break;
            }
            detailsContainer.innerHTML = content;
            detailsContainer.scrollIntoView({ behavior: 'smooth', block: 'center' });
        }


        function closeAuthorBox() {
            document.getElementById('author-box').style.display = 'none';
        }

        function showCopyrightInfo() {
            alert('© 2026 Emergency Medicine Education Platform\n\nAll content is for educational purposes only and is not intended as medical advice.\n\nCreated by AAliMD 🇸🇦\n\nReferences and guidelines cited are current as of 2026.');
        }

        function selectQuizAnswer(element, selectedIndex, questionNumber) {
            const options = element.parentNode.querySelectorAll('.quiz-option');
            const correctAnswers = [1, 3, 1, 1, 1]; // Correct answers for questions 1-5 (0-indexed: B, D, B, B, B)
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

        function resetPresentation() {
            document.getElementById('details').innerHTML = '';
            document.getElementById('details-neuro').innerHTML = '';
            document.getElementById('author-box').style.display = 'flex';
            showSlide(1);
        }

        function handleCourseCompletion() {
            // Get course ID from PHP variable
            let courseId = <?php echo (int) ($course_id ?? 0); ?>;
            const csrfToken = '<?php echo htmlspecialchars($_SESSION['csrf_token'] ?? '', ENT_QUOTES); ?>';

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



        function startQuiz() {
            // Navigate to first quiz slide (slide 23)
            showSlide(23);
        }

        // Initialize course on page load and restore theme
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
