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
$courseTitle = 'Emergency Diplopia Evaluation';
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
        body {
            font-family: Inter, sans-serif;
            margin: 0;
            padding: 0;
            background: var(--slide-bg);
        }

        .progress-bar {
            height: 4px;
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
            transition: width 0.3s;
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
            box-shadow: 0 4px 15px rgba(13, 148, 136, 0.4);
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

        .complete-btn:hover {
            background: linear-gradient(135deg, #059669, #047857);
            box-shadow: 0 12px 35px rgba(16, 185, 129, 0.6), 0 6px 15px rgba(0, 0, 0, 0.3);
            transform: translateX(-50%) translateY(-2px);
        }

        .complete-btn:disabled {
            background: linear-gradient(135deg, #6b7280, #4b5563);
            cursor: not-allowed;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.2);
            opacity: 0.7;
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
            display: flex;
            align-items: center;
        }

        .quiz-option:hover {
            border-color: var(--primary);
            background: #fefefe;
        }

        .quiz-option.selected.correct {
            background-color: #dcfce7;
            border-color: #22c55e;
            color: #15803d;
            font-weight: 600;
        }

        .quiz-option.selected.incorrect {
            background-color: #fee2e2;
            border-color: #ef4444;
            color: #b91c1c;
        }

        .quiz-option.correct:not(.selected) {
            background-color: #f0fdf4;
            border-color: #22c55e;
            color: #166534;
        }

        .quiz-option.disabled {
            cursor: not-allowed;
            opacity: 0.7;
        }

        .quiz-explanation {
            margin-top: 1rem;
            padding: 1rem;
            background: #f0f9ff;
            border-radius: 8px;
            border-left: 4px solid var(--primary);
            animation: fadeIn 0.5s ease;
        }

        .quiz-explanation h4 {
            font-weight: 700;
            color: var(--primary);
            margin-bottom: 0.5rem;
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
            cursor: pointer;
            z-index: 1002;
            border: 2px solid rgba(255, 255, 255, 0.3);
            transition: all 0.3s ease;
        }

        .copyright-btn:hover {
            background: var(--secondary);
            transform: scale(1.1);
            box-shadow: 0 4px 12px rgba(13, 148, 136, 0.4);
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
            cursor: pointer;
            z-index: 1002;
            border: 2px solid rgba(255, 255, 255, 0.3);
            transition: all 0.3s ease;
        }

        .forum-btn:hover {
            background: var(--secondary);
            transform: scale(1.1);
            box-shadow: 0 4px 12px rgba(13, 148, 136, 0.4);
        }

        .algorithm-step:hover {
            transform: translateY(-2px);
            border-color: var(--primary);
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

        @keyframes pulse {

            0%,
            100% {
                opacity: 1;
            }

            50% {
                opacity: 0.5;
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
                <h1><i class="fas fa-eye pulse"></i> <?php echo htmlspecialchars($courseTitle); ?></h1>
                <p><?php echo htmlspecialchars($courseSubtitle); ?> | <?php echo $courseYear; ?> Edition</p>
                <p>Double Vision in the ED | 2026 Update</p>
            </div>
            <div class="content">
                <h2 class="section-title">Seeing Double: The Diplopic Patient</h2>
                <p class="text-lg text-gray-600 mb-6">Diplopia is a neurological emergency that demands systematic
                    evaluation. "Double vision" can signal life-threatening conditions like stroke, aneurysm, or
                    increased ICP. In the ED, time is vision - rapid assessment prevents permanent deficits.</p>
                <div class="icon-container">
                    <div class="icon-card">
                        <i class="fas fa-brain text-red-500"></i>
                        <h3 class="font-bold text-xl mb-2">Neurological Emergency</h3>
                        <p>Cranial nerve palsies, stroke, aneurysm</p>
                        <ul class="text-sm text-gray-600 mt-2">
                            <li>• CN III: Pupil involvement = aneurysm</li>
                            <li>• CN IV: Vertical diplopia</li>
                            <li>• CN VI: Lateral gaze weakness</li>
                        </ul>
                    </div>
                    <div class="icon-card">
                        <i class="fas fa-stethoscope text-blue-500"></i>
                        <h3 class="font-bold text-xl mb-2">Systematic Assessment</h3>
                        <p>Monocular vs binocular, direction, pattern</p>
                        <ul class="text-sm text-gray-600 mt-2">
                            <li>• Cover-uncover test</li>
                            <li>• Red lens test</li>
                            <li>• Ocular motility exam</li>
                        </ul>
                    </div>
                    <div class="icon-card">
                        <i class="fas fa-clock text-purple-500"></i>
                        <h3 class="font-bold text-xl mb-2">Time-Sensitive</h3>
                        <p>Rapid imaging for red flags</p>
                        <ul class="text-sm text-gray-600 mt-2">
                            <li>• Headache + diplopia = CT/MRA</li>
                            <li>• Pupil asymmetry = urgent workup</li>
                            <li>• Trauma = orbital imaging</li>
                        </ul>
                    </div>
                </div>
                <div class="text-center mt-8">
                    <button class="btn" data-on-click="nextSlide()">Start Diplopia Assessment <i
                            class="fas fa-arrow-right"></i></button>
                </div>
            </div>
        </div>
    </div>

    <!-- Slide 2: Pathophysiology -->
    <div class="slide" id="slide2">
        <div class="container">
            <div class="header">
                <h1>Pathophysiology of Diplopia</h1>
                <p>How Double Vision Occurs</p>
            </div>
            <div class="content">
                <h2 class="section-title">The Science of Seeing Double</h2>
                <div class="grid grid-cols-2 gap-6">
                    <div class="bg-blue-50 p-6 rounded-lg">
                        <h3 class="font-bold text-xl mb-3 text-blue-800"><i class="fas fa-eye mr-2"></i>Normal Vision
                        </h3>
                        <ul class="space-y-2">
                            <li><strong>• Binocular fusion:</strong> Brain combines two images into one</li>
                            <li><strong>• Corresponding points:</strong> Identical images from both eyes</li>
                            <li><strong>• Extraocular muscles:</strong> 6 muscles control each eye movement</li>
                            <li><strong>• Cranial nerves:</strong> III, IV, VI coordinate eye movements</li>
                            <li><strong>• Diplopia:</strong> Disruption of normal fusion process</li>
                        </ul>
                    </div>
                    <div class="bg-red-50 p-6 rounded-lg border-l-4 border-red-500">
                        <h3 class="font-bold text-xl mb-3 text-red-800"><i
                                class="fas fa-exclamation-triangle mr-2"></i>Causes of Diplopia</h3>
                        <div class="text-center mb-4">
                            <div class="inline-block bg-white p-4 rounded-lg shadow-sm mb-2">
                                <i class="fas fa-brain text-red-500 text-2xl"></i>
                                <p class="text-sm font-medium">Neurological</p>
                                <p class="text-xs text-gray-600">CN palsies, stroke</p>
                            </div>
                            <div class="inline-block bg-white p-4 rounded-lg shadow-sm mb-2 mx-2">
                                <i class="fas fa-search text-blue-500 text-2xl"></i>
                                <p class="text-sm font-medium">Orbital</p>
                                <p class="text-xs text-gray-600">Thyroid eye disease</p>
                            </div>
                            <div class="inline-block bg-white p-4 rounded-lg shadow-sm">
                                <i class="fas fa-cogs text-green-500 text-2xl"></i>
                                <p class="text-sm font-medium">Mechanical</p>
                                <p class="text-xs text-gray-600">Trauma, restriction</p>
                            </div>
                        </div>
                        <p class="text-sm text-gray-700">Diplopia occurs when images can't be properly fused due to
                            misalignment, neurological dysfunction, or orbital pathology.</p>
                    </div>
                </div>
                <div class="highlight-box mt-6">
                    <h3 class="font-bold text-lg"><i class="fas fa-lightbulb"></i> Clinical Pearl</h3>
                    <p>Monocular diplopia suggests refractive error or corneal pathology, not neurological emergency.
                        Binocular diplopia indicates extraocular muscle dysfunction - always investigate for serious
                        causes.</p>
                </div>
                <div class="nav-buttons">
                    <button class="btn btn-secondary" data-on-click="prevSlide()"><i class="fas fa-arrow-left"></i>
                        Previous</button>
                    <button class="btn" data-on-click="nextSlide()">Next <i class="fas fa-arrow-right"></i></button>
                </div>
            </div>
        </div>
    </div>

    <!-- Slide 3: Emergency Assessment -->
    <div class="slide" id="slide3">
        <div class="container">
            <div class="header">
                <h1>Emergency Assessment</h1>
                <p>Monocular vs Binocular, Direction, Pattern</p>
            </div>
            <div class="content">
                <h2 class="section-title">Diplopia Evaluation: Step by Step</h2>
                <div class="grid grid-cols-2 gap-6">
                    <div class="bg-red-50 p-6 rounded-lg border-l-4 border-red-500">
                        <h3 class="font-bold text-xl mb-3 text-red-800"><i class="fas fa-ambulance mr-2"></i>Initial
                            Evaluation</h3>
                        <ul class="space-y-2">
                            <li><strong>• Monocular vs binocular:</strong> Cover one eye - resolves with monocular</li>
                            <li><strong>• Direction of diplopia:</strong> Horizontal, vertical, oblique</li>
                            <li><strong>• Worse in gaze direction:</strong> Indicates affected muscle</li>
                            <li><strong>• Associated symptoms:</strong> Headache, pain, nausea</li>
                            <li><strong>• Vital signs & GCS:</strong> ABCDE assessment first</li>
                        </ul>
                    </div>
                    <div class="bg-blue-50 p-6 rounded-lg">
                        <h3 class="font-bold text-xl mb-3 text-blue-800"><i class="fas fa-stethoscope mr-2"></i>Physical
                            Exam</h3>
                        <ul class="space-y-2">
                            <li><strong>• Pupil exam:</strong> Anisocoria suggests CN III palsy</li>
                            <li><strong>• Extraocular movements:</strong> Test all 6 cardinal positions</li>
                            <li><strong>• Ptosis:</strong> CN III involvement</li>
                            <li><strong>• Proptosis:</strong> Orbital pathology</li>
                            <li><strong>• Visual acuity:</strong> Both eyes individually</li>
                        </ul>
                    </div>
                </div>
                <div class="highlight-box mt-6">
                    <h3 class="font-bold text-lg"><i class="fas fa-clock"></i> Red Flags</h3>
                    <p>In older patients, new diplopia plus headache, jaw claudication, or visual symptoms should raise
                        concern for giant cell arteritis. Sudden severe headache or other neurologic deficits with
                        diplopia warrants urgent evaluation for hemorrhage or aneurysm. Pupil-involving CN III palsy
                        requires urgent aneurysm workup.</p>
                </div>
                <div class="nav-buttons">
                    <button class="btn btn-secondary" data-on-click="prevSlide()"><i class="fas fa-arrow-left"></i>
                        Previous</button>
                    <button class="btn" data-on-click="nextSlide()">Next <i class="fas fa-arrow-right"></i></button>
                </div>
            </div>
        </div>
    </div>

    <!-- Slide 4: Cranial Nerve Assessment -->
    <div class="slide" id="slide4">
        <div class="container">
            <div class="header">
                <h1>Cranial Nerve Evaluation</h1>
                <p>CN III, IV, VI Function & Testing</p>
            </div>
            <div class="content">
                <h2 class="section-title">The Diplopia Exam: Cranial Nerves</h2>
                <div class="grid grid-cols-1 gap-6">
                    <div class="bg-white p-6 rounded-lg shadow-lg">
                        <div class="grid grid-cols-3 gap-4">
                            <div class="bg-red-50 p-4 rounded-lg border-l-4 border-red-500">
                                <h4 class="font-bold text-red-800 mb-2"><i class="fas fa-eye mr-2"></i>CN III
                                    (Oculomotor)</h4>
                                <ul class="text-sm space-y-1">
                                    <li><strong>• Muscles:</strong> Medial rectus, superior rectus, inferior rectus,
                                        inferior oblique</li>
                                    <li><strong>• Diplopia:</strong> Worse on upward/lateral/medial gaze</li>
                                    <li><strong>• Signs:</strong> Ptosis, mydriasis, eye "down and out"</li>
                                    <li><strong>• Emergency:</strong> Pupil involvement = aneurysm</li>
                                </ul>
                            </div>
                            <div class="bg-blue-50 p-4 rounded-lg">
                                <h4 class="font-bold text-blue-800 mb-2"><i class="fas fa-arrows-alt mr-2"></i>CN IV
                                    (Trochlear)</h4>
                                <ul class="text-sm space-y-1">
                                    <li><strong>• Muscle:</strong> Superior oblique</li>
                                    <li><strong>• Diplopia:</strong> Vertical, worse on downward/lateral gaze</li>
                                    <li><strong>• Signs:</strong> Head tilt to opposite side</li>
                                    <li><strong>• Common cause:</strong> Trauma (longest intracranial CN)</li>
                                </ul>
                            </div>
                            <div class="bg-green-50 p-4 rounded-lg">
                                <h4 class="font-bold text-green-800 mb-2"><i class="fas fa-arrow-right mr-2"></i>CN VI
                                    (Abducens)</h4>
                                <ul class="text-sm space-y-1">
                                    <li><strong>• Muscle:</strong> Lateral rectus</li>
                                    <li><strong>• Diplopia:</strong> Horizontal, worse on lateral gaze</li>
                                    <li><strong>• Signs:</strong> Esotropia (eye turns inward)</li>
                                    <li><strong>• Common cause:</strong> Increased ICP</li>
                                </ul>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="highlight-box mt-6">
                    <h3 class="font-bold text-lg"><i class="fas fa-brain"></i> Localizing Lesions</h3>
                    <p>CN III palsy with pupil sparing = microvascular ischemia. Pupil-involving CN III palsy =
                        compressive lesion (aneurysm). Bilateral CN VI palsy = increased ICP.</p>
                </div>
                <div class="nav-buttons">
                    <button class="btn btn-secondary" data-on-click="prevSlide()"><i class="fas fa-arrow-left"></i>
                        Previous</button>
                    <button class="btn" data-on-click="nextSlide()">Next <i class="fas fa-arrow-right"></i></button>
                </div>
            </div>
        </div>
    </div>

    <!-- Slide 5: Neurological Causes -->
    <div class="slide" id="slide5">
        <div class="container">
            <div class="header">
                <h1>Neurological Emergencies</h1>
                <p>Stroke, Aneurysm, Increased ICP</p>
            </div>
            <div class="content">
                <h2 class="section-title">Life-Threatening Neurological Causes</h2>
                <div class="grid grid-cols-2 gap-6">
                    <div class="bg-red-50 p-6 rounded-lg border-l-4 border-red-500">
                        <h3 class="font-bold text-xl mb-3 text-red-800"><i class="fas fa-brain mr-2"></i>Vascular Causes
                        </h3>
                        <ul class="space-y-2">
                            <li><strong>• Ischemic stroke:</strong> Sudden onset, focal deficits</li>
                            <li><strong>• Posterior communicating artery aneurysm:</strong> CN III palsy + pupil</li>
                            <li><strong>• Basilar artery aneurysm:</strong> Bilateral CN palsies</li>
                            <li><strong>• Cavernous sinus thrombosis:</strong> Multiple CN involvement</li>
                            <li><strong>• Management:</strong> Immediate neuroimaging, neurosurgery</li>
                        </ul>
                    </div>
                    <div class="bg-blue-50 p-6 rounded-lg">
                        <h3 class="font-bold text-xl mb-3 text-blue-800"><i
                                class="fas fa-compress-arrows-alt mr-2"></i>Increased ICP</h3>
                        <ul class="space-y-2">
                            <li><strong>• CN VI palsy:</strong> False localizing sign</li>
                            <li><strong>• Bilateral CN VI:</strong> Highly specific for ↑ICP</li>
                            <li><strong>• Causes:</strong> Tumor, hemorrhage, hydrocephalus</li>
                            <li><strong>• Management:</strong> CT/MRI, urgent specialty evaluation, osmotherapy when
                                indicated, and brief hyperventilation only for impending herniation</li>
                            <li><strong>• Emergency:</strong> Papilledema suggests impending herniation</li>
                        </ul>
                    </div>
                </div>
                <div class="highlight-box mt-6">
                    <h3 class="font-bold text-lg"><i class="fas fa-exclamation-triangle"></i> Emergency Imaging</h3>
                    <p>CT brain + CT angiogram for suspected vascular lesions. MRI brain for demyelinating disease. LP
                        only after neuroimaging rules out mass lesions.</p>
                </div>
                <div class="nav-buttons">
                    <button class="btn btn-secondary" data-on-click="prevSlide()"><i class="fas fa-arrow-left"></i>
                        Previous</button>
                    <button class="btn" data-on-click="nextSlide()">Next <i class="fas fa-arrow-right"></i></button>
                </div>
            </div>
        </div>
    </div>

    <!-- Slide 6: Orbital Pathology -->
    <div class="slide" id="slide6">
        <div class="container">
            <div class="header">
                <h1>Orbital & Mechanical Causes</h1>
                <p>Thyroid Eye Disease, Trauma, Tumor</p>
            </div>
            <div class="content">
                <h2 class="section-title">Orbital Pathology & Diplopia</h2>
                <div class="grid grid-cols-2 gap-6">
                    <div class="bg-purple-50 p-6 rounded-lg border-l-4 border-purple-500">
                        <h3 class="font-bold text-xl mb-3 text-purple-800"><i class="fas fa-search mr-2"></i>Thyroid Eye
                            Disease</h3>
                        <ul class="space-y-2">
                            <li><strong>• Restrictive diplopia:</strong> Inferior rectus most affected</li>
                            <li><strong>• Presentation:</strong> Proptosis, lid retraction, conjunctival injection</li>
                            <li><strong>• Diplopia pattern:</strong> Worse on upward gaze</li>
                            <li><strong>• Management:</strong> Steroids, orbital decompression</li>
                            <li><strong>• Emergency:</strong> Corneal exposure, optic nerve compression</li>
                        </ul>
                    </div>
                    <div class="bg-orange-50 p-6 rounded-lg">
                        <h3 class="font-bold text-xl mb-3 text-orange-800"><i class="fas fa-car-crash mr-2"></i>Orbital
                            Trauma</h3>
                        <ul class="space-y-2">
                            <li><strong>• Orbital floor fracture:</strong> Diplopia on upward gaze</li>
                            <li><strong>• Medial wall fracture:</strong> Enophthalmos, diplopia</li>
                            <li><strong>• Retrobulbar hemorrhage:</strong> Proptosis + vision loss</li>
                            <li><strong>• Imaging:</strong> CT orbits with fine cuts</li>
                            <li><strong>• Management:</strong> Surgical repair, canthotomy if needed</li>
                        </ul>
                    </div>
                </div>
                <div class="highlight-box mt-6">
                    <h3 class="font-bold text-lg"><i class="fas fa-eye"></i> Orbital Compartment Syndrome</h3>
                    <p>Retrobulbar hemorrhage causes proptosis, pain, diplopia, and vision loss. Requires emergent
                        lateral canthotomy and cantholysis within 2 hours to prevent permanent blindness.</p>
                </div>
                <div class="nav-buttons">
                    <button class="btn btn-secondary" data-on-click="prevSlide()"><i class="fas fa-arrow-left"></i>
                        Previous</button>
                    <button class="btn" data-on-click="nextSlide()">Next <i class="fas fa-arrow-right"></i></button>
                </div>
            </div>
        </div>
    </div>

    <!-- Slide 7: Neuromuscular Disorders -->
    <div class="slide" id="slide7">
        <div class="container">
            <div class="header">
                <h1>Neuromuscular Disorders</h1>
                <p>Myasthenia Gravis, Miller Fisher, Guillain-Barré</p>
            </div>
            <div class="content">
                <h2 class="section-title">Autoimmune & Neuromuscular Causes</h2>
                <div class="grid grid-cols-2 gap-6">
                    <div class="bg-blue-50 p-6 rounded-lg">
                        <h3 class="font-bold text-xl mb-3 text-blue-800"><i class="fas fa-dna mr-2"></i>Myasthenia
                            Gravis</h3>
                        <ul class="space-y-2">
                            <li><strong>• Presentation:</strong> Variable diplopia, ptosis, weakness</li>
                            <li><strong>• Pattern:</strong> Worse with fatigue, improves with rest</li>
                            <li><strong>• Testing:</strong> Ice-pack test, fatigability exam, antibodies, or EMG as
                                available</li>
                            <li><strong>• Antibodies:</strong> Anti-AChR antibodies</li>
                            <li><strong>• Emergency:</strong> Myasthenic crisis requires intubation</li>
                        </ul>
                    </div>
                    <div class="bg-green-50 p-6 rounded-lg">
                        <h3 class="font-bold text-xl mb-3 text-green-800"><i
                                class="fas fa-viruses mr-2"></i>Guillain-Barré Syndrome</h3>
                        <ul class="space-y-2">
                            <li><strong>• Miller Fisher variant:</strong> Ophthalmoplegia + ataxia</li>
                            <li><strong>• Diplopia:</strong> Bilateral CN involvement</li>
                            <li><strong>• Progression:</strong> Ascending paralysis</li>
                            <li><strong>• Diagnosis:</strong> CSF with albuminocytologic dissociation</li>
                            <li><strong>• Management:</strong> IVIG or plasmapheresis</li>
                        </ul>
                    </div>
                </div>
                <div class="highlight-box mt-6">
                    <h3 class="font-bold text-lg"><i class="fas fa-syringe"></i> Diagnostic Testing</h3>
                    <p>Acetylcholine receptor antibodies for MG. Anti-GQ1b antibodies for Miller Fisher. Ice pack test
                        (ptosis improvement) for MG. Consider lumbar puncture for GBS.</p>
                </div>
                <div class="nav-buttons">
                    <button class="btn btn-secondary" data-on-click="prevSlide()"><i class="fas fa-arrow-left"></i>
                        Previous</button>
                    <button class="btn" data-on-click="nextSlide()">Next <i class="fas fa-arrow-right"></i></button>
                </div>
            </div>
        </div>
    </div>

    <!-- Slide 8: Case Study 1 - Aneurysm -->
    <div class="slide" id="slide8">
        <div class="container">
            <div class="header">
                <h1>Case Study 1</h1>
                <p>Posterior Communicating Artery Aneurysm</p>
            </div>
            <div class="content">
                <h2 class="section-title">The Worst Headache of My Life</h2>
                <div class="bg-gray-50 p-6 rounded-lg mb-6">
                    <h4 class="font-bold text-gray-800 mb-3"><i class="fas fa-user mr-2"></i>Patient Presentation</h4>
                    <p class="text-gray-700">58-year-old woman presents with sudden severe headache and diplopia. She
                        reports seeing double and her right eyelid is drooping. No trauma or recent illness.</p>
                </div>

                <div class="grid grid-cols-2 gap-6">
                    <div class="bg-red-50 p-6 rounded-lg border-l-4 border-red-500">
                        <h3 class="font-bold text-xl mb-3 text-red-800"><i
                                class="fas fa-stethoscope mr-2"></i>Examination Findings</h3>
                        <ul class="space-y-2">
                            <li><strong>• Vital signs:</strong> BP 180/95, HR 85, RR 16</li>
                            <li><strong>• Mental status:</strong> Alert, oriented, severe headache</li>
                            <li><strong>• Right eye:</strong> Ptosis, dilated pupil, eye deviated down/lateral</li>
                            <li><strong>• Diplopia:</strong> Worse on right upward gaze</li>
                            <li><strong>• No other focal deficits</strong></li>
                        </ul>
                    </div>
                    <div class="bg-blue-50 p-6 rounded-lg">
                        <h3 class="font-bold text-xl mb-3 text-blue-800"><i class="fas fa-brain mr-2"></i>Diagnosis &
                            Management</h3>
                        <ul class="space-y-2">
                            <li><strong>• Diagnosis:</strong> Right CN III palsy with pupil involvement</li>
                            <li><strong>• CT angiogram:</strong> 8mm posterior communicating artery aneurysm</li>
                            <li><strong>• Management:</strong> Immediate neurosurgery consultation</li>
                            <li><strong>• Blood pressure:</strong> Controlled to prevent rupture</li>
                            <li><strong>• Outcome:</strong> Successful endovascular coiling</li>
                        </ul>
                    </div>
                </div>

                <div class="highlight-box mt-6">
                    <h3 class="font-bold text-lg"><i class="fas fa-lightbulb"></i> Key Learning</h3>
                    <p>Pupil-involving CN III palsy = aneurysm until proven otherwise. "The worst headache of my life" +
                        diplopia = subarachnoid hemorrhage until CT angiogram is negative.</p>
                </div>
                <div class="nav-buttons">
                    <button class="btn btn-secondary" data-on-click="prevSlide()"><i class="fas fa-arrow-left"></i>
                        Previous</button>
                    <button class="btn" data-on-click="nextSlide()">Next <i class="fas fa-arrow-right"></i></button>
                </div>
            </div>
        </div>
    </div>

    <!-- Slide 9: Case Study 2 - Thyroid Eye Disease -->
    <div class="slide" id="slide9">
        <div class="container">
            <div class="header">
                <h1>Case Study 2</h1>
                <p>Thyroid Eye Disease Emergency</p>
            </div>
            <div class="content">
                <h2 class="section-title">Thyroid Eye Disease with Diplopia</h2>
                <div class="bg-gray-50 p-6 rounded-lg mb-6">
                    <h4 class="font-bold text-gray-800 mb-3"><i class="fas fa-user mr-2"></i>Patient Presentation</h4>
                    <p class="text-gray-700">45-year-old woman with known Graves' disease presents with progressive
                        diplopia and eye pain. She reports double vision worse when looking up and puffy eyes.</p>
                </div>

                <div class="grid grid-cols-2 gap-6">
                    <div class="bg-red-50 p-6 rounded-lg border-l-4 border-red-500">
                        <h3 class="font-bold text-xl mb-3 text-red-800"><i
                                class="fas fa-stethoscope mr-2"></i>Examination Findings</h3>
                        <ul class="space-y-2">
                            <li><strong>• Vital signs:</strong> BP 140/85, HR 95, afebrile</li>
                            <li><strong>• Eyes:</strong> Bilateral proptosis, conjunctival injection</li>
                            <li><strong>• Diplopia:</strong> Restrictive, worse on upward gaze</li>
                            <li><strong>• Visual acuity:</strong> 20/40 OD, 20/30 OS</li>
                            <li><strong>• Thyroid function:</strong> TSH low, T4 high</li>
                        </ul>
                    </div>
                    <div class="bg-blue-50 p-6 rounded-lg">
                        <h3 class="font-bold text-xl mb-3 text-blue-800"><i class="fas fa-pills mr-2"></i>Diagnosis &
                            Management</h3>
                        <ul class="space-y-2">
                            <li><strong>• Diagnosis:</strong> Thyroid eye disease with restrictive diplopia</li>
                            <li><strong>• CT orbits:</strong> Enlarged extraocular muscles</li>
                            <li><strong>• Management:</strong> IV steroids, orbital decompression</li>
                            <li><strong>• Endocrinology:</strong> Thyroid control optimization</li>
                            <li><strong>• Ophthalmology:</strong> Close follow-up for vision</li>
                        </ul>
                    </div>
                </div>

                <div class="highlight-box mt-6">
                    <h3 class="font-bold text-lg"><i class="fas fa-eye"></i> Thyroid Eye Disease</h3>
                    <p>Diplopia in TED is restrictive due to enlarged muscles. Pain suggests active inflammation. Vision
                        loss requires urgent orbital decompression. Always check thyroid function.</p>
                </div>
                <div class="nav-buttons">
                    <button class="btn btn-secondary" data-on-click="prevSlide()"><i class="fas fa-arrow-left"></i>
                        Previous</button>
                    <button class="btn" data-on-click="nextSlide()">Next <i class="fas fa-arrow-right"></i></button>
                </div>
            </div>
        </div>
    </div>

    <!-- Slide 10: Diagnostic Workup -->
    <div class="slide" id="slide10">
        <div class="container">
            <div class="header">
                <h1>Diagnostic Workup</h1>
                <p>Imaging & Laboratory Evaluation</p>
            </div>
            <div class="content">
                <h2 class="section-title">Diplopia Investigation Algorithm</h2>

                <!-- Enhanced Emergency Alert Banner -->
                <div
                    style="background: linear-gradient(135deg, #dc2626, #b91c1c); color: white; padding: 1.5rem; border-radius: 1rem; margin-bottom: 2rem; box-shadow: 0 20px 25px -5px rgba(0, 0, 0, 0.1), 0 10px 10px -5px rgba(0, 0, 0, 0.04); position: relative; overflow: hidden;">
                    <div style="display: flex; align-items: center;">
                        <div
                            style="width: 4rem; height: 4rem; background: rgba(255,255,255,0.2); border-radius: 50%; display: flex; align-items: center; justify-content: center; margin-right: 1rem; box-shadow: 0 4px 6px rgba(0,0,0,0.1);">
                            <i class="fas fa-exclamation-triangle"
                                style="font-size: 2rem; animation: pulse 2s infinite;"></i>
                        </div>
                        <div>
                            <h3 style="font-weight: bold; font-size: 1.5rem; margin-bottom: 0.25rem;">⏰ TIME IS VISION
                            </h3>
                            <p style="font-size: 1rem; opacity: 0.9; margin: 0;">Complete workup within <strong>60
                                    minutes</strong> for suspected vascular emergencies</p>
                        </div>
                    </div>
                </div>

                <!-- Enhanced Algorithm Container -->
                <div
                    style="background: linear-gradient(145deg, #ffffff, #f8fafc); padding: 3rem; border-radius: 1.5rem; box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.15), 0 0 0 1px rgba(14, 165, 233, 0.1); position: relative; border: 3px solid #0ea5e9;">
                    <!-- Progress Bar -->
                    <div
                        style="position: absolute; top: 0; left: 0; right: 0; height: 6px; background: linear-gradient(90deg, #0ea5e9, #0284c7); border-radius: 1.5rem 1.5rem 0 0;">
                    </div>

                    <!-- Algorithm Header -->
                    <div style="text-align: center; margin-bottom: 3rem;">
                        <div style="position: relative; display: inline-block;">
                            <div
                                style="width: 6rem; height: 6rem; background: linear-gradient(135deg, #0ea5e9, #0284c7); border-radius: 50%; display: flex; align-items: center; justify-content: center; margin: 0 auto 1rem; box-shadow: 0 10px 25px rgba(14, 165, 233, 0.3); border: 4px solid white;">
                                <i class="fas fa-eye" style="font-size: 2.5rem; color: white;"></i>
                            </div>
                            <div
                                style="position: absolute; top: -5px; right: -5px; width: 2rem; height: 2rem; background: #ef4444; border-radius: 50%; display: flex; align-items: center; justify-content: center; color: white; font-size: 0.75rem; font-weight: bold; border: 2px solid white;">
                                ⚡</div>
                        </div>
                        <h3
                            style="font-size: 2.5rem; font-weight: bold; color: #0f766e; margin-bottom: 0.5rem; text-shadow: 0 2px 4px rgba(0,0,0,0.1);">
                            Diplopia Emergency Algorithm</h3>
                        <p style="font-size: 1.125rem; color: #0ea5e9; font-weight: 500;">Systematic Approach to Double
                            Vision</p>
                        <div
                            style="width: 4rem; height: 0.25rem; background: linear-gradient(90deg, #0ea5e9, #0284c7); border-radius: 9999px; margin: 1rem auto;">
                        </div>
                    </div>

                    <!-- Enhanced Flowchart -->
                    <div style="position: relative;">

                        <!-- Phase 1: Initial Assessment -->
                        <div
                            style="background: linear-gradient(135deg, rgba(239, 68, 68, 0.05), rgba(220, 38, 38, 0.1)); border: 2px solid #ef4444; border-radius: 1rem; padding: 2rem; margin-bottom: 2rem; position: relative;">
                            <div
                                style="position: absolute; top: -12px; left: 50%; transform: translateX(-50%); background: #ef4444; color: white; padding: 0.25rem 1rem; border-radius: 9999px; font-size: 0.875rem; font-weight: bold;">
                                PHASE 1: INITIAL ASSESSMENT</div>

                            <div
                                style="display: grid; grid-template-columns: repeat(auto-fit, minmax(300px, 1fr)); gap: 2rem; margin-top: 1rem;">
                                <!-- Step 1 -->
                                <div style="background: white; border-radius: 1rem; padding: 1.5rem; box-shadow: 0 4px 6px rgba(239, 68, 68, 0.1); border: 2px solid #fecaca; transition: all 0.3s ease; cursor: pointer;"
                                    data-on-mouseover="this.style.transform='translateY(-4px)'; this.style.boxShadow='0 10px 25px rgba(239, 68, 68, 0.2)';"
                                    data-on-mouseout="this.style.transform='translateY(0)'; this.style.boxShadow='0 4px 6px rgba(239, 68, 68, 0.1)';">
                                    <div style="display: flex; align-items: center; margin-bottom: 1rem;">
                                        <div
                                            style="width: 3rem; height: 3rem; background: linear-gradient(135deg, #ef4444, #dc2626); border-radius: 50%; display: flex; align-items: center; justify-content: center; margin-right: 1rem; box-shadow: 0 4px 8px rgba(239, 68, 68, 0.3);">
                                            <i class="fas fa-eye-slash" style="color: white; font-size: 1.125rem;"></i>
                                        </div>
                                        <div
                                            style="width: 2rem; height: 2rem; background: #ef4444; border-radius: 50%; display: flex; align-items: center; justify-content: center; color: white; font-weight: bold; font-size: 1.125rem;">
                                            1</div>
                                    </div>
                                    <h4
                                        style="font-weight: bold; color: #991b1b; margin-bottom: 0.5rem; font-size: 1.125rem;">
                                        Monocular vs Binocular</h4>
                                    <p style="color: #dc2626; margin-bottom: 0.75rem; font-size: 0.875rem;">
                                        Cover-uncover test</p>
                                    <div
                                        style="background: #fef2f2; color: #dc2626; padding: 0.25rem 0.75rem; border-radius: 9999px; display: inline-flex; align-items: center; font-size: 0.75rem; border: 1px solid #fecaca;">
                                        <i class="fas fa-clock" style="margin-right: 0.25rem;"></i>Immediate (60 sec)
                                    </div>
                                </div>

                                <!-- Step 2 -->
                                <div style="background: white; border-radius: 1rem; padding: 1.5rem; box-shadow: 0 4px 6px rgba(249, 115, 22, 0.1); border: 2px solid #fed7aa; transition: all 0.3s ease; cursor: pointer;"
                                    data-on-mouseover="this.style.transform='translateY(-4px)'; this.style.boxShadow='0 10px 25px rgba(249, 115, 22, 0.2)';"
                                    data-on-mouseout="this.style.transform='translateY(0)'; this.style.boxShadow='0 4px 6px rgba(249, 115, 22, 0.1)';">
                                    <div style="display: flex; align-items: center; margin-bottom: 1rem;">
                                        <div
                                            style="width: 3rem; height: 3rem; background: linear-gradient(135deg, #f97316, #ea580c); border-radius: 50%; display: flex; align-items: center; justify-content: center; margin-right: 1rem; box-shadow: 0 4px 8px rgba(249, 115, 22, 0.3);">
                                            <i class="fas fa-pupil" style="color: white; font-size: 1.125rem;"></i>
                                        </div>
                                        <div
                                            style="width: 2rem; height: 2rem; background: #f97316; border-radius: 50%; display: flex; align-items: center; justify-content: center; color: white; font-weight: bold; font-size: 1.125rem;">
                                            2</div>
                                    </div>
                                    <h4
                                        style="font-weight: bold; color: #9a3412; margin-bottom: 0.5rem; font-size: 1.125rem;">
                                        Pupil Examination</h4>
                                    <p style="color: #ea580c; margin-bottom: 0.75rem; font-size: 0.875rem;">Check for
                                        anisocoria</p>
                                    <div
                                        style="background: #fff7ed; color: #ea580c; padding: 0.25rem 0.75rem; border-radius: 9999px; display: inline-flex; align-items: center; font-size: 0.75rem; border: 1px solid #fed7aa;">
                                        <i class="fas fa-exclamation-triangle" style="margin-right: 0.25rem;"></i>CN III
                                        palsy = aneurysm
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Flow Arrow -->
                        <div style="text-align: center; margin: 2rem 0;">
                            <div style="display: inline-flex; align-items: center;">
                                <div
                                    style="width: 3rem; height: 0.25rem; background: linear-gradient(90deg, #ef4444, #f97316); border-radius: 9999px;">
                                </div>
                                <div
                                    style="width: 3rem; height: 3rem; background: #0ea5e9; border-radius: 50%; display: flex; align-items: center; justify-content: center; margin: 0 1rem; box-shadow: 0 4px 8px rgba(14, 165, 233, 0.3);">
                                    <i class="fas fa-arrow-down" style="color: white; font-size: 1.25rem;"></i>
                                </div>
                                <div
                                    style="width: 3rem; height: 0.25rem; background: linear-gradient(90deg, #ef4444, #f97316); border-radius: 9999px;">
                                </div>
                            </div>
                        </div>

                        <!-- Phase 2: Urgent Imaging -->
                        <div
                            style="background: linear-gradient(135deg, rgba(234, 179, 8, 0.05), rgba(202, 138, 4, 0.1)); border: 2px solid #eab308; border-radius: 1rem; padding: 2rem; margin-bottom: 2rem; position: relative;">
                            <div
                                style="position: absolute; top: -12px; left: 50%; transform: translateX(-50%); background: #eab308; color: white; padding: 0.25rem 1rem; border-radius: 9999px; font-size: 0.875rem; font-weight: bold;">
                                PHASE 2: URGENT IMAGING</div>

                            <div style="text-align: center; margin-top: 1rem;">
                                <div
                                    style="width: 5rem; height: 5rem; background: linear-gradient(135deg, #eab308, #ca8a04); border-radius: 50%; display: flex; align-items: center; justify-content: center; margin: 0 auto 1rem; box-shadow: 0 8px 16px rgba(234, 179, 8, 0.3); border: 3px solid white;">
                                    <i class="fas fa-brain" style="color: white; font-size: 2rem;"></i>
                                </div>
                                <div
                                    style="width: 3rem; height: 3rem; background: #eab308; border-radius: 50%; display: flex; align-items: center; justify-content: center; color: white; font-weight: bold; font-size: 1.5rem; margin: 0 auto 1rem;">
                                    3</div>
                                <h4
                                    style="font-weight: bold; color: #92400e; margin-bottom: 1.5rem; font-size: 1.25rem;">
                                    URGENT NEUROIMAGING</h4>

                                <div
                                    style="display: grid; grid-template-columns: repeat(auto-fit, minmax(250px, 1fr)); gap: 1rem;">
                                    <div style="background: white; padding: 1rem; border-radius: 0.75rem; border: 2px solid #fef3c7; transition: all 0.3s ease; cursor: pointer;"
                                        data-on-mouseover="this.style.transform='scale(1.02)'; this.style.boxShadow='0 8px 16px rgba(234, 179, 8, 0.2)';"
                                        data-on-mouseout="this.style.transform='scale(1)'; this.style.boxShadow='none';">
                                        <div style="display: flex; align-items: center;">
                                            <div
                                                style="width: 2.5rem; height: 2.5rem; background: #eab308; border-radius: 50%; display: flex; align-items: center; justify-content: center; margin-right: 0.75rem;">
                                                <i class="fas fa-x-ray" style="color: white;"></i>
                                            </div>
                                            <div>
                                                <div style="font-weight: bold; color: #92400e; font-size: 0.875rem;">CT
                                                    Brain</div>
                                                <div style="color: #a16207; font-size: 0.75rem;">Rule out hemorrhage,
                                                    mass lesions</div>
                                            </div>
                                        </div>
                                    </div>

                                    <div style="background: white; padding: 1rem; border-radius: 0.75rem; border: 2px solid #fef3c7; transition: all 0.3s ease; cursor: pointer;"
                                        data-on-mouseover="this.style.transform='scale(1.02)'; this.style.boxShadow='0 8px 16px rgba(234, 179, 8, 0.2)';"
                                        data-on-mouseout="this.style.transform='scale(1)'; this.style.boxShadow='none';">
                                        <div style="display: flex; align-items: center;">
                                            <div
                                                style="width: 2.5rem; height: 2.5rem; background: #eab308; border-radius: 50%; display: flex; align-items: center; justify-content: center; margin-right: 0.75rem;">
                                                <i class="fas fa-heartbeat" style="color: white;"></i>
                                            </div>
                                            <div>
                                                <div style="font-weight: bold; color: #92400e; font-size: 0.875rem;">CT
                                                    Angiogram</div>
                                                <div style="color: #a16207; font-size: 0.75rem;">If vascular lesion
                                                    suspected</div>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <div
                                    style="background: #fef3c7; color: #92400e; padding: 0.5rem 1rem; border-radius: 9999px; display: inline-flex; align-items: center; margin-top: 1rem; font-size: 0.75rem; border: 1px solid #fde68a;">
                                    <i class="fas fa-clock" style="margin-right: 0.5rem;"></i><strong>Complete within 60
                                        minutes</strong>
                                </div>
                            </div>
                        </div>

                        <!-- Phase 3: Laboratory & Advanced Studies -->
                        <div
                            style="background: linear-gradient(135deg, rgba(34, 197, 94, 0.05), rgba(22, 163, 74, 0.1)); border: 2px solid #22c55e; border-radius: 1rem; padding: 2rem; margin-bottom: 2rem; position: relative;">
                            <div
                                style="position: absolute; top: -12px; left: 50%; transform: translateX(-50%); background: #22c55e; color: white; padding: 0.25rem 1rem; border-radius: 9999px; font-size: 0.875rem; font-weight: bold;">
                                PHASE 3: LABORATORY & ADVANCED</div>

                            <div
                                style="display: grid; grid-template-columns: repeat(auto-fit, minmax(300px, 1fr)); gap: 2rem; margin-top: 1rem;">
                                <!-- Step 4 -->
                                <div style="background: white; border-radius: 1rem; padding: 1.5rem; box-shadow: 0 4px 6px rgba(34, 197, 94, 0.1); border: 2px solid #bbf7d0; transition: all 0.3s ease; cursor: pointer;"
                                    data-on-mouseover="this.style.transform='translateY(-4px)'; this.style.boxShadow='0 10px 25px rgba(34, 197, 94, 0.2)';"
                                    data-on-mouseout="this.style.transform='translateY(0)'; this.style.boxShadow='0 4px 6px rgba(34, 197, 94, 0.1)';">
                                    <div style="display: flex; align-items: center; margin-bottom: 1rem;">
                                        <div
                                            style="width: 3rem; height: 3rem; background: linear-gradient(135deg, #22c55e, #16a34a); border-radius: 50%; display: flex; align-items: center; justify-content: center; margin-right: 1rem; box-shadow: 0 4px 8px rgba(34, 197, 94, 0.3);">
                                            <i class="fas fa-vial" style="color: white; font-size: 1.125rem;"></i>
                                        </div>
                                        <div
                                            style="width: 2rem; height: 2rem; background: #22c55e; border-radius: 50%; display: flex; align-items: center; justify-content: center; color: white; font-weight: bold; font-size: 1.125rem;">
                                            4</div>
                                    </div>
                                    <h4
                                        style="font-weight: bold; color: #166534; margin-bottom: 0.5rem; font-size: 1.125rem;">
                                        Targeted Laboratory</h4>
                                    <ul style="color: #166534; font-size: 0.875rem; list-style: none; padding: 0;">
                                        <li style="margin-bottom: 0.25rem;">• TSH, T3, T4 (Thyroid)</li>
                                        <li style="margin-bottom: 0.25rem;">• AChR antibodies (MG)</li>
                                        <li style="margin-bottom: 0.25rem;">• Blood glucose</li>
                                        <li>• CBC, electrolytes</li>
                                    </ul>
                                </div>

                                <!-- Step 5 -->
                                <div style="background: white; border-radius: 1rem; padding: 1.5rem; box-shadow: 0 4px 6px rgba(59, 130, 246, 0.1); border: 2px solid #bfdbfe; transition: all 0.3s ease; cursor: pointer;"
                                    data-on-mouseover="this.style.transform='translateY(-4px)'; this.style.boxShadow='0 10px 25px rgba(59, 130, 246, 0.2)';"
                                    data-on-mouseout="this.style.transform='translateY(0)'; this.style.boxShadow='0 4px 6px rgba(59, 130, 246, 0.1)';">
                                    <div style="display: flex; align-items: center; margin-bottom: 1rem;">
                                        <div
                                            style="width: 3rem; height: 3rem; background: linear-gradient(135deg, #3b82f6, #2563eb); border-radius: 50%; display: flex; align-items: center; justify-content: center; margin-right: 1rem; box-shadow: 0 4px 8px rgba(59, 130, 246, 0.3);">
                                            <i class="fas fa-magnet" style="color: white; font-size: 1.125rem;"></i>
                                        </div>
                                        <div
                                            style="width: 2rem; height: 2rem; background: #3b82f6; border-radius: 50%; display: flex; align-items: center; justify-content: center; color: white; font-weight: bold; font-size: 1.125rem;">
                                            5</div>
                                    </div>
                                    <h4
                                        style="font-weight: bold; color: #1e40af; margin-bottom: 0.5rem; font-size: 1.125rem;">
                                        Advanced Imaging</h4>
                                    <p style="color: #2563eb; margin-bottom: 0.75rem; font-size: 0.875rem;">If CT
                                        negative</p>
                                    <ul style="color: #1e40af; font-size: 0.875rem; list-style: none; padding: 0;">
                                        <li style="margin-bottom: 0.25rem;">• MRI brain/orbits</li>
                                        <li style="margin-bottom: 0.25rem;">• MRA if vascular</li>
                                        <li>• Orbital ultrasound</li>
                                    </ul>
                                </div>
                            </div>
                        </div>

                        <!-- Phase 4: Specialty Consultation -->
                        <div
                            style="background: linear-gradient(135deg, rgba(147, 51, 234, 0.05), rgba(124, 58, 237, 0.1)); border: 2px solid #9333ea; border-radius: 1rem; padding: 2rem; position: relative;">
                            <div
                                style="position: absolute; top: -12px; left: 50%; transform: translateX(-50%); background: #9333ea; color: white; padding: 0.25rem 1rem; border-radius: 9999px; font-size: 0.875rem; font-weight: bold;">
                                PHASE 4: CONSULTATION</div>

                            <div style="text-align: center; margin-top: 1rem;">
                                <div
                                    style="width: 5rem; height: 5rem; background: linear-gradient(135deg, #9333ea, #7c3aed); border-radius: 50%; display: flex; align-items: center; justify-content: center; margin: 0 auto 1rem; box-shadow: 0 8px 16px rgba(147, 51, 234, 0.3); border: 3px solid white;">
                                    <i class="fas fa-user-md" style="color: white; font-size: 2rem;"></i>
                                </div>
                                <div
                                    style="width: 3rem; height: 3rem; background: #9333ea; border-radius: 50%; display: flex; align-items: center; justify-content: center; color: white; font-weight: bold; font-size: 1.5rem; margin: 0 auto 1rem;">
                                    6</div>
                                <h4
                                    style="font-weight: bold; color: #581c87; margin-bottom: 1.5rem; font-size: 1.25rem;">
                                    SPECIALTY CONSULTATION</h4>

                                <div
                                    style="display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 1rem;">
                                    <div style="background: white; padding: 1rem; border-radius: 0.75rem; border: 2px solid #e9d5ff; text-align: center; transition: all 0.3s ease; cursor: pointer;"
                                        data-on-mouseover="this.style.transform='scale(1.05)'; this.style.boxShadow='0 8px 16px rgba(147, 51, 234, 0.2)';"
                                        data-on-mouseout="this.style.transform='scale(1)'; this.style.boxShadow='none';">
                                        <div
                                            style="width: 3rem; height: 3rem; background: #9333ea; border-radius: 50%; display: flex; align-items: center; justify-content: center; margin: 0 auto 0.5rem;">
                                            <i class="fas fa-brain" style="color: white;"></i>
                                        </div>
                                        <div style="font-weight: 500; color: #581c87; font-size: 0.875rem;">Neurology
                                        </div>
                                        <div style="color: #7c3aed; font-size: 0.75rem;">CN palsies, MS</div>
                                    </div>

                                    <div style="background: white; padding: 1rem; border-radius: 0.75rem; border: 2px solid #e9d5ff; text-align: center; transition: all 0.3s ease; cursor: pointer;"
                                        data-on-mouseover="this.style.transform='scale(1.05)'; this.style.boxShadow='0 8px 16px rgba(147, 51, 234, 0.2)';"
                                        data-on-mouseout="this.style.transform='scale(1)'; this.style.boxShadow='none';">
                                        <div
                                            style="width: 3rem; height: 3rem; background: #9333ea; border-radius: 50%; display: flex; align-items: center; justify-content: center; margin: 0 auto 0.5rem;">
                                            <i class="fas fa-eye" style="color: white;"></i>
                                        </div>
                                        <div style="font-weight: 500; color: #581c87; font-size: 0.875rem;">
                                            Ophthalmology</div>
                                        <div style="color: #7c3aed; font-size: 0.75rem;">TED, orbital trauma</div>
                                    </div>
                                </div>

                                <div
                                    style="background: #faf5ff; color: #581c87; padding: 0.5rem 1rem; border-radius: 9999px; display: inline-flex; align-items: center; margin-top: 1rem; font-size: 0.75rem; border: 1px solid #e9d5ff;">
                                    <i class="fas fa-calendar-check" style="margin-right: 0.5rem;"></i>Within 24 hours
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="highlight-box mt-6">
                    <h3 class="font-bold text-lg"><i class="fas fa-clock"></i> Timing is Critical</h3>
                    <p>Obtain urgent same-encounter neuroimaging for suspected vascular lesions. Don't delay CT angiogram
                        in patients with pupil-involving CN III palsy. If meningitis or SAH remains suspected, lumbar
                        puncture may follow neuroimaging when indicated and safe.</p>
                </div>
                <div class="nav-buttons">
                    <button class="btn btn-secondary" data-on-click="prevSlide()"><i class="fas fa-arrow-left"></i>
                        Previous</button>
                    <button class="btn" data-on-click="nextSlide()">Next <i class="fas fa-arrow-right"></i></button>
                </div>
            </div>
        </div>
    </div>

    <!-- Slide 11: Management Principles -->
    <div class="slide" id="slide11">
        <div class="container">
            <div class="header">
                <h1>Management Principles</h1>
                <p>Treatment Based on Etiology</p>
            </div>
            <div class="content">
                <h2 class="section-title">Diplopia Treatment Strategies</h2>
                <div class="grid grid-cols-2 gap-6">
                    <div class="bg-blue-50 p-6 rounded-lg">
                        <h3 class="font-bold text-xl mb-3 text-blue-800"><i class="fas fa-brain mr-2"></i>Neurological
                            Emergencies</h3>
                        <ul class="space-y-2">
                            <li><strong>• Vascular lesions:</strong> Immediate neurology/neurosurgery or neurovascular
                                consultation</li>
                            <li><strong>• Increased ICP:</strong> Osmotherapy plus definitive management; use
                                hyperventilation only briefly as a temporizing measure for impending herniation</li>
                            <li><strong>• Stroke:</strong> Stroke-team activation, thrombolysis if eligible, and blood
                                pressure management</li>
                            <li><strong>• Inflammation:</strong> Selected causes may require high-dose steroids after
                                appropriate evaluation</li>
                            <li><strong>• Autoimmune:</strong> IVIG or plasmapheresis</li>
                        </ul>
                    </div>
                    <div class="bg-green-50 p-6 rounded-lg">
                        <h3 class="font-bold text-xl mb-3 text-green-800"><i class="fas fa-eye mr-2"></i>Ophthalmic
                            Management</h3>
                        <ul class="space-y-2">
                            <li><strong>• Orbital decompression:</strong> For TED with vision loss</li>
                            <li><strong>• Surgical repair:</strong> Orbital fractures</li>
                            <li><strong>• Ptosis repair:</strong> If persistent and vision-obstructing</li>
                            <li><strong>• Prism glasses:</strong> For stable diplopia</li>
                            <li><strong>• Eye patching:</strong> Temporary measure</li>
                        </ul>
                    </div>
                </div>
                <div class="highlight-box mt-6">
                    <h3 class="font-bold text-lg"><i class="fas fa-exclamation-triangle"></i> Emergency Interventions
                    </h3>
                    <p>Lateral canthotomy for orbital compartment syndrome. Urgent LP when CNS infection is suspected and
                        it is safe to proceed, without delaying empiric treatment. Immediate anticoagulation reversal for
                        warfarin-associated ICH.</p>
                </div>
                <div class="nav-buttons">
                    <button class="btn btn-secondary" data-on-click="prevSlide()"><i class="fas fa-arrow-left"></i>
                        Previous</button>
                    <button class="btn" data-on-click="nextSlide()">Next <i class="fas fa-arrow-right"></i></button>
                </div>
            </div>
        </div>
    </div>

    <!-- Slide 12: Key Takeaways -->
    <div class="slide" id="slide12">
        <div class="container">
            <div class="header">
                <h1>Key Takeaways</h1>
                <p>Diplopia Management Summary</p>
            </div>
            <div class="content">
                <h2 class="section-title">Emergency Diplopia Principles</h2>
                <div class="grid grid-cols-2 gap-6">
                    <div class="bg-red-50 p-6 rounded-lg border-l-4 border-red-500">
                        <h3 class="font-bold text-xl mb-3 text-red-800"><i
                                class="fas fa-exclamation-triangle mr-2"></i>Red Flags</h3>
                        <ul class="space-y-2">
                            <li><strong>• Pupil involvement:</strong> CN III palsy = aneurysm</li>
                            <li><strong>• Headache + diplopia:</strong> Subarachnoid hemorrhage</li>
                            <li><strong>• Bilateral CN VI:</strong> Increased ICP</li>
                            <li><strong>• Proptosis + vision loss:</strong> Orbital compartment syndrome</li>
                            <li><strong>• Painless in elderly:</strong> Giant cell arteritis</li>
                        </ul>
                    </div>
                    <div class="bg-blue-50 p-6 rounded-lg">
                        <h3 class="font-bold text-xl mb-3 text-blue-800"><i class="fas fa-brain mr-2"></i>Clinical
                            Pearls</h3>
                        <ul class="space-y-2">
                            <li><strong>• Monocular diplopia:</strong> Refractive error, not neurological</li>
                            <li><strong>• Vertical diplopia:</strong> CN IV or orbital pathology</li>
                            <li><strong>• Horizontal diplopia:</strong> CN VI or thyroid eye disease</li>
                            <li><strong>• CT angiogram:</strong> For suspected vascular lesions</li>
                            <li><strong>• Time matters:</strong> Rapid workup prevents vision loss</li>
                        </ul>
                    </div>
                </div>
                <div class="highlight-box mt-6">
                    <h3 class="font-bold text-lg"><i class="fas fa-graduation-cap"></i> Remember</h3>
                    <p>Diplopia is a neurological emergency requiring systematic evaluation. Always rule out
                        life-threatening causes first. Pupil-involving CN III palsy = aneurysm until proven otherwise.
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

    <!-- Slide 13: Pediatric Diplopia -->
    <div class="slide" id="slide13">
        <div class="container">
            <div class="header">
                <h1>Pediatric Diplopia</h1>
                <p>Age-Specific Considerations</p>
            </div>
            <div class="content">
                <h2 class="section-title">Diplopia in Children: Unique Challenges</h2>
                <div class="grid grid-cols-2 gap-6">
                    <div class="bg-blue-50 p-6 rounded-lg">
                        <h3 class="font-bold text-xl mb-3 text-blue-800"><i class="fas fa-child mr-2"></i>Common Causes
                        </h3>
                        <ul class="space-y-2">
                            <li><strong>• Congenital CN palsies:</strong> Birth trauma, developmental</li>
                            <li><strong>• Accommodative esotropia:</strong> Most common under age 5</li>
                            <li><strong>• Duane syndrome:</strong> Congenital eye movement disorder</li>
                            <li><strong>• Craniosynostosis:</strong> Premature suture fusion</li>
                            <li><strong>• Hydrocephalus:</strong> Increased ICP signs</li>
                        </ul>
                    </div>
                    <div class="bg-red-50 p-6 rounded-lg border-l-4 border-red-500">
                        <h3 class="font-bold text-xl mb-3 text-red-800"><i
                                class="fas fa-exclamation-triangle mr-2"></i>Red Flags in Pediatrics</h3>
                        <ul class="space-y-2">
                            <li><strong>• Acute onset:</strong> Rule out trauma, infection, tumor</li>
                            <li><strong>• Headache:</strong> Increased ICP, meningitis</li>
                            <li><strong>• Papilledema:</strong> Urgent neuroimaging required</li>
                            <li><strong>• Proptosis:</strong> Orbital cellulitis, rhabdomyosarcoma</li>
                            <li><strong>• Systemic symptoms:</strong> Fever, weight loss, fatigue</li>
                        </ul>
                    </div>
                </div>
                <div class="highlight-box mt-6">
                    <h3 class="font-bold text-lg"><i class="fas fa-stethoscope"></i> Pediatric Assessment</h3>
                    <p>Children may not verbalize diplopia clearly. Look for head tilting, eye crossing, or parental
                        reports of "eye turning." Use age-appropriate examination techniques and consider sedation for
                        uncooperative children.</p>
                </div>
                <div class="nav-buttons">
                    <button class="btn btn-secondary" data-on-click="prevSlide()"><i class="fas fa-arrow-left"></i>
                        Previous</button>
                    <button class="btn" data-on-click="nextSlide()">Next <i class="fas fa-arrow-right"></i></button>
                </div>
            </div>
        </div>
    </div>

    <!-- Slide 14: Complications & Prognosis -->
    <div class="slide" id="slide14">
        <div class="container">
            <div class="header">
                <h1>Complications & Prognosis</h1>
                <p>What Can Go Wrong</p>
            </div>
            <div class="content">
                <h2 class="section-title">Diplopia Complications: Prevention & Management</h2>
                <div class="grid grid-cols-2 gap-6">
                    <div class="bg-red-50 p-6 rounded-lg border-l-4 border-red-500">
                        <h3 class="font-bold text-xl mb-3 text-red-800"><i
                                class="fas fa-exclamation-triangle mr-2"></i>Acute Complications</h3>
                        <ul class="space-y-2">
                            <li><strong>• Permanent vision loss:</strong> Delayed treatment of TED, orbital tumor</li>
                            <li><strong>• Diplopia persistence:</strong> Incomplete recovery from CN palsy</li>
                            <li><strong>• Amblyopia:</strong> Pediatric cases with prolonged misalignment</li>
                            <li><strong>• Psychosocial impact:</strong> Anxiety, depression, driving restrictions</li>
                            <li><strong>• Falls & injuries:</strong> Impaired depth perception</li>
                        </ul>
                    </div>
                    <div class="bg-blue-50 p-6 rounded-lg">
                        <h3 class="font-bold text-xl mb-3 text-blue-800"><i class="fas fa-chart-line mr-2"></i>Prognosis
                            by Etiology</h3>
                        <ul class="space-y-2">
                            <li><strong>• Ischemic CN palsy:</strong> 70-80% recover within 3-6 months</li>
                            <li><strong>• TED diplopia:</strong> Often improves with treatment</li>
                            <li><strong>• Trauma:</strong> Variable, depends on injury severity</li>
                            <li><strong>• Inflammatory:</strong> Usually responds to steroids</li>
                            <li><strong>• Neoplastic:</strong> Depends on tumor type and treatment</li>
                        </ul>
                    </div>
                </div>
                <div class="highlight-box mt-6">
                    <h3 class="font-bold text-lg"><i class="fas fa-shield-alt"></i> Prevention Strategies</h3>
                    <p>Early intervention prevents permanent complications. Prism glasses can provide immediate relief
                        while awaiting recovery. Surgical correction may be needed for persistent diplopia. Regular
                        ophthalmology follow-up is crucial.</p>
                </div>
                <div class="nav-buttons">
                    <button class="btn btn-secondary" data-on-click="prevSlide()"><i class="fas fa-arrow-left"></i>
                        Previous</button>
                    <button class="btn" data-on-click="nextSlide()">Next <i class="fas fa-arrow-right"></i></button>
                </div>
            </div>
        </div>
    </div>

    <!-- Slide 15: Follow-up Care -->
    <div class="slide" id="slide15">
        <div class="container">
            <div class="header">
                <h1>Follow-up Care</h1>
                <p>Post-Emergency Management</p>
            </div>
            <div class="content">
                <h2 class="section-title">Diplopia Follow-up: What to Expect</h2>
                <div class="grid grid-cols-2 gap-6">
                    <div class="bg-blue-50 p-6 rounded-lg">
                        <h3 class="font-bold text-xl mb-3 text-blue-800"><i
                                class="fas fa-calendar-check mr-2"></i>Short-term Follow-up</h3>
                        <ul class="space-y-2">
                            <li><strong>• 24-48 hours:</strong> Reassess for worsening symptoms</li>
                            <li><strong>• 1 week:</strong> Ophthalmology evaluation</li>
                            <li><strong>• 2 weeks:</strong> Neurology consultation if indicated</li>
                            <li><strong>• Symptom monitoring:</strong> Diplopia severity, pain, vision</li>
                            <li><strong>• Prism adaptation:</strong> Temporary optical correction</li>
                        </ul>
                    </div>
                    <div class="bg-green-50 p-6 rounded-lg">
                        <h3 class="font-bold text-xl mb-3 text-green-800"><i class="fas fa-user-md mr-2"></i>Specialty
                            Care Coordination</h3>
                        <ul class="space-y-2">
                            <li><strong>• Neuro-ophthalmology:</strong> Complex cases, persistent symptoms</li>
                            <li><strong>• Endocrinology:</strong> Thyroid eye disease management</li>
                            <li><strong>• Neurosurgery:</strong> Vascular lesions, ICP issues</li>
                            <li><strong>• Plastic surgery:</strong> Orbital trauma reconstruction</li>
                            <li><strong>• Occupational therapy:</strong> Visual rehabilitation</li>
                        </ul>
                    </div>
                </div>
                <div class="highlight-box mt-6">
                    <h3 class="font-bold text-lg"><i class="fas fa-home"></i> Patient Education</h3>
                    <p>Advise patients to avoid driving until diplopia resolves. Provide written instructions for red
                        flag symptoms requiring immediate return. Coordinate care between specialties for comprehensive
                        management.</p>
                </div>
                <div class="nav-buttons">
                    <button class="btn btn-secondary" data-on-click="prevSlide()"><i class="fas fa-arrow-left"></i>
                        Previous</button>
                    <button class="btn" data-on-click="nextSlide()">Next <i class="fas fa-arrow-right"></i></button>
                </div>
            </div>
        </div>
    </div>

    <!-- Slide 16: Red Flags Summary -->
    <div class="slide" id="slide16">
        <div class="container">
            <div class="header">
                <h1>Red Flags Summary</h1>
                <p>When to Worry Immediately</p>
            </div>
            <div class="content">
                <h2 class="section-title">Diplopia Red Flags: Don't Miss These</h2>

                <!-- Emergency Red Flags -->
                <div
                    style="background: linear-gradient(135deg, #ef4444, #dc2626); color: white; padding: 1.5rem; border-radius: 0.5rem; margin-bottom: 1.5rem; box-shadow: 0 10px 15px -3px rgba(0, 0, 0, 0.1), 0 4px 6px -2px rgba(0, 0, 0, 0.05);">
                    <h3
                        style="font-weight: bold; font-size: 1.25rem; margin-bottom: 1rem; display: flex; align-items: center;">
                        <i class="fas fa-exclamation-triangle" style="font-size: 1.5rem; margin-right: 0.75rem;"></i>
                        IMMEDIATE EMERGENCY FLAGS
                    </h3>
                    <div style="display: grid; grid-template-columns: repeat(2, minmax(0, 1fr)); gap: 1rem;">
                        <div style="background: rgba(255, 255, 255, 0.2); padding: 1rem; border-radius: 0.5rem;">
                            <h4 style="font-weight: bold; margin-bottom: 0.5rem;">Pupil Involvement</h4>
                            <p style="font-size: 0.875rem;">CN III palsy with dilated pupil = posterior communicating
                                artery aneurysm</p>
                        </div>
                        <div style="background: rgba(255, 255, 255, 0.2); padding: 1rem; border-radius: 0.5rem;">
                            <h4 style="font-weight: bold; margin-bottom: 0.5rem;">Severe Headache</h4>
                            <p style="font-size: 0.875rem;">Thunderclap headache + diplopia = subarachnoid hemorrhage
                            </p>
                        </div>
                        <div style="background: rgba(255, 255, 255, 0.2); padding: 1rem; border-radius: 0.5rem;">
                            <h4 style="font-weight: bold; margin-bottom: 0.5rem;">Proptosis + Pain</h4>
                            <p style="font-size: 0.875rem;">Orbital compartment syndrome - lateral canthotomy within 2
                                hours</p>
                        </div>
                        <div style="background: rgba(255, 255, 255, 0.2); padding: 1rem; border-radius: 0.5rem;">
                            <h4 style="font-weight: bold; margin-bottom: 0.5rem;">Vision Loss</h4>
                            <p style="font-size: 0.875rem;">Acute vision loss with diplopia = immediate ophthalmology
                                consultation</p>
                        </div>
                    </div>
                </div>

                <!-- Urgent Red Flags -->
                <div
                    style="background: linear-gradient(135deg, #f97316, #ea580c); color: white; padding: 1.5rem; border-radius: 0.5rem; margin-bottom: 1.5rem; box-shadow: 0 10px 15px -3px rgba(0, 0, 0, 0.1), 0 4px 6px -2px rgba(0, 0, 0, 0.05);">
                    <h3
                        style="font-weight: bold; font-size: 1.25rem; margin-bottom: 1rem; display: flex; align-items: center;">
                        <i class="fas fa-clock" style="font-size: 1.5rem; margin-right: 0.75rem;"></i>
                        URGENT FLAGS (&lt; 24 hours) </h3>
                            <div style="display: grid; grid-template-columns: repeat(2, minmax(0, 1fr)); gap: 1rem;">
                                <div
                                    style="background: rgba(255, 255, 255, 0.2); padding: 1rem; border-radius: 0.5rem;">
                                    <h4 style="font-weight: bold; margin-bottom: 0.5rem;">Bilateral CN VI</h4>
                                    <p style="font-size: 0.875rem;">Increased intracranial pressure - neuroimaging
                                        within hours</p>
                                </div>
                                <div
                                    style="background: rgba(255, 255, 255, 0.2); padding: 1rem; border-radius: 0.5rem;">
                                    <h4 style="font-weight: bold; margin-bottom: 0.5rem;">Painless in Elderly</h4>
                                    <p style="font-size: 0.875rem;">Giant cell arteritis - ESR, temporal artery biopsy
                                    </p>
                                </div>
                                <div
                                    style="background: rgba(255, 255, 255, 0.2); padding: 1rem; border-radius: 0.5rem;">
                                    <h4 style="font-weight: bold; margin-bottom: 0.5rem;">Progressive TED</h4>
                                    <p style="font-size: 0.875rem;">Thyroid eye disease with worsening symptoms</p>
                                </div>
                                <div
                                    style="background: rgba(255, 255, 255, 0.2); padding: 1rem; border-radius: 0.5rem;">
                                    <h4 style="font-weight: bold; margin-bottom: 0.5rem;">Recent Trauma</h4>
                                    <p style="font-size: 0.875rem;">Orbital blowout fracture - CT orbits required</p>
                                </div>
                            </div>
                </div>

                <div class="highlight-box mt-6">
                    <h3 class="font-bold text-lg"><i class="fas fa-brain"></i> Clinical Decision Rule</h3>
                    <p>Any acute diplopia requires immediate evaluation. Pupil involvement or headache makes it a
                        neurological emergency. When in doubt, obtain urgent neuroimaging and ophthalmology
                        consultation.</p>
                </div>
                <div class="nav-buttons">
                    <button class="btn btn-secondary" data-on-click="prevSlide()"><i class="fas fa-arrow-left"></i>
                        Previous</button>
                    <button class="btn" data-on-click="nextSlide()">Next <i class="fas fa-arrow-right"></i></button>
                </div>
            </div>
        </div>
    </div>

    <!-- Slide 17: Clinical Decision Making -->
    <div class="slide" id="slide17">
        <div class="container">
            <div class="header">
                <h1>Clinical Decision Making</h1>
                <p>When to Admit, Discharge, or Consult</p>
            </div>
            <div class="content">
                <h2 class="section-title">Diplopia Disposition: ED Decision Guide</h2>
                <div class="bg-white p-8 rounded-xl shadow-2xl border-2 border-teal-100">
                    <div class="text-center mb-8">
                        <div
                            class="inline-flex items-center justify-center w-20 h-20 bg-gradient-to-br from-teal-400 to-teal-600 rounded-full mb-4 shadow-lg">
                            <i class="fas fa-road text-white text-3xl"></i>
                        </div>
                        <h3 class="text-2xl font-bold text-teal-800 mb-2">Disposition Algorithm</h3>
                        <p class="text-teal-600 font-medium">Based on Etiology & Stability</p>
                    </div>

                    <!-- Admission Criteria -->
                    <div class="bg-red-50 p-6 rounded-xl mb-6 border-2 border-red-200">
                        <h4 class="font-bold text-red-800 mb-4 flex items-center">
                            <i class="fas fa-hospital text-red-600 text-2xl mr-3"></i>
                            ADMIT: High-Risk Patients
                        </h4>
                        <div class="grid grid-cols-2 gap-4">
                            <ul class="text-red-700 space-y-1">
                                <li>• Vascular lesions (aneurysm, stroke)</li>
                                <li>• Increased ICP with neurological deficits</li>
                                <li>• Orbital compartment syndrome</li>
                                <li>• Severe thyroid eye disease</li>
                                <li>• Guillain-Barré syndrome</li>
                            </ul>
                            <ul class="text-red-700 space-y-1">
                                <li>• Myasthenic crisis</li>
                                <li>• Bacterial meningitis/encephalitis</li>
                                <li>• Cavernous sinus thrombosis</li>
                                <li>• Severe orbital trauma</li>
                                <li>• Unstable vital signs</li>
                            </ul>
                        </div>
                    </div>

                    <!-- Observation Criteria -->
                    <div class="bg-yellow-50 p-6 rounded-xl mb-6 border-2 border-yellow-200">
                        <h4 class="font-bold text-yellow-800 mb-4 flex items-center">
                            <i class="fas fa-eye text-yellow-600 text-2xl mr-3"></i>
                            OBSERVE: Monitor Closely
                        </h4>
                        <div class="grid grid-cols-2 gap-4">
                            <ul class="text-yellow-700 space-y-1">
                                <li>• Ischemic CN palsy (elderly)</li>
                                <li>• Mild-moderate TED</li>
                                <li>• Post-traumatic diplopia</li>
                                <li>• Viral meningitis/encephalitis</li>
                            </ul>
                            <ul class="text-yellow-700 space-y-1">
                                <li>• Inflammatory conditions</li>
                                <li>• Medication-induced</li>
                                <li>• Metabolic disorders</li>
                                <li>• Requires frequent reassessment</li>
                            </ul>
                        </div>
                    </div>

                    <!-- Discharge Criteria -->
                    <div class="bg-green-50 p-6 rounded-xl border-2 border-green-200">
                        <h4 class="font-bold text-green-800 mb-4 flex items-center">
                            <i class="fas fa-home text-green-600 text-2xl mr-3"></i>
                            DISCHARGE: Low-Risk Patients
                        </h4>
                        <div class="grid grid-cols-2 gap-4">
                            <ul class="text-green-700 space-y-1">
                                <li>• Monocular diplopia (refractive)</li>
                                <li>• Stable congenital CN palsy</li>
                                <li>• Mild accommodative esotropia</li>
                                <li>• Duane syndrome</li>
                            </ul>
                            <ul class="text-cols-2 gap-4">
                                <li>• Presbyopia-related</li>
                                <li>• Stable TED on treatment</li>
                                <li>• Reliable follow-up arranged</li>
                                <li>• No red flags present</li>
                            </ul>
                        </div>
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

    <!-- Slide 18: Advanced Diagnostics -->
    <div class="slide" id="slide18">
        <div class="container">
            <div class="header">
                <h1>Advanced Diagnostics</h1>
                <p>Beyond Basic Imaging</p>
            </div>
            <div class="content">
                <h2 class="section-title">Specialized Testing in Diplopia</h2>
                <div class="grid grid-cols-2 gap-6">
                    <div class="bg-blue-50 p-6 rounded-lg">
                        <h3 class="font-bold text-xl mb-3 text-blue-800"><i
                                class="fas fa-microscope mr-2"></i>Laboratory Studies</h3>
                        <ul class="space-y-2">
                            <li><strong>• Thyroid function:</strong> TSH, T3, T4, TPO antibodies (TED)</li>
                            <li><strong>• Autoimmune panel:</strong> ANA, ANCA, ACE (vasculitis)</li>
                            <li><strong>• Myasthenia gravis:</strong> AChR antibodies, MuSK antibodies</li>
                            <li><strong>• Infection:</strong> Lyme, HIV, syphilis serology</li>
                            <li><strong>• Inflammation:</strong> ESR, CRP (temporal arteritis)</li>
                        </ul>
                    </div>
                    <div class="bg-purple-50 p-6 rounded-lg">
                        <h3 class="font-bold text-xl mb-3 text-purple-800"><i class="fas fa-brain mr-2"></i>Advanced
                            Neuroimaging</h3>
                        <ul class="space-y-2">
                            <li><strong>• MRI brain/orbits:</strong> Superior soft tissue resolution</li>
                            <li><strong>• MRA/MRV:</strong> Vascular anatomy, thrombosis</li>
                            <li><strong>• CT angiogram:</strong> Aneurysm, dissection</li>
                            <li><strong>• Orbital ultrasound:</strong> TED activity assessment</li>
                            <li><strong>• Visual evoked potentials:</strong> Optic nerve function</li>
                        </ul>
                    </div>
                </div>
                <div class="highlight-box mt-6">
                    <h3 class="font-bold text-lg"><i class="fas fa-flask"></i> Specialized Testing</h3>
                    <p>Consider lumbar puncture in suspected meningitis or inflammatory conditions when safe. For
                        suspected myasthenia gravis, use antibody testing, bedside fatigability/ice-pack testing, and
                        electrodiagnostics rather than relying on edrophonium. Temporal artery biopsy for giant cell
                        arteritis. Genetic testing for congenital syndromes.</p>
                </div>
                <div class="nav-buttons">
                    <button class="btn btn-secondary" data-on-click="prevSlide()"><i class="fas fa-arrow-left"></i>
                        Previous</button>
                    <button class="btn" data-on-click="nextSlide()">Next <i class="fas fa-arrow-right"></i></button>
                </div>
            </div>
        </div>
    </div>

    <!-- Slide 19: Treatment Algorithms -->
    <div class="slide" id="slide19">
        <div class="container">
            <div class="header">
                <h1>Treatment Algorithms</h1>
                <p>Etiology-Based Management</p>
            </div>
            <div class="content">
                <h2 class="section-title">Diplopia Treatment by Cause</h2>

                <!-- Treatment Flowchart -->
                <div class="bg-white p-8 rounded-xl shadow-2xl border-2 border-teal-100">
                    <div class="text-center mb-8">
                        <div
                            class="inline-flex items-center justify-center w-20 h-20 bg-gradient-to-br from-teal-400 to-teal-600 rounded-full mb-4 shadow-lg">
                            <i class="fas fa-pills text-white text-3xl"></i>
                        </div>
                        <h3 class="text-2xl font-bold text-teal-800 mb-2">Treatment Decision Tree</h3>
                        <p class="text-teal-600 font-medium">Based on Underlying Etiology</p>
                    </div>

                    <!-- Treatment Categories -->
                    <div class="grid grid-cols-2 gap-6">
                        <!-- Neurological -->
                        <div class="bg-red-50 p-6 rounded-xl border-2 border-red-200">
                            <h4 class="font-bold text-red-800 mb-4 flex items-center">
                                <i class="fas fa-brain text-red-600 text-xl mr-2"></i>
                                Neurological Causes
                            </h4>
                            <div class="space-y-3">
                                <div class="bg-white p-3 rounded-lg">
                                    <strong class="text-red-800">Vascular:</strong>
                                    <p class="text-sm text-red-700">Neurosurgery consultation, BP control,
                                        anticoagulation as indicated</p>
                                </div>
                                <div class="bg-white p-3 rounded-lg">
                                    <strong class="text-red-800">ICP:</strong>
                                    <p class="text-sm text-red-700">Osmotherapy, urgent neurosurgical management, and
                                        brief hyperventilation only if herniation is impending
                                    </p>
                                </div>
                                <div class="bg-white p-3 rounded-lg">
                                    <strong class="text-red-800">Infectious:</strong>
                                    <p class="text-sm text-red-700">Antibiotics/antivirals, corticosteroids for
                                        inflammation</p>
                                </div>
                            </div>
                        </div>

                        <!-- Orbital/Mechanical -->
                        <div class="bg-blue-50 p-6 rounded-xl border-2 border-blue-200">
                            <h4 class="font-bold text-blue-800 mb-4 flex items-center">
                                <i class="fas fa-eye text-blue-600 text-xl mr-2"></i>
                                Orbital/Mechanical
                            </h4>
                            <div class="space-y-3">
                                <div class="bg-white p-3 rounded-lg">
                                    <strong class="text-blue-800">TED:</strong>
                                    <p class="text-sm text-blue-700">IV steroids, orbital radiation, surgical
                                        decompression</p>
                                </div>
                                <div class="bg-white p-3 rounded-lg">
                                    <strong class="text-blue-800">Trauma:</strong>
                                    <p class="text-sm text-blue-700">Surgical repair, canthotomy if compartment syndrome
                                    </p>
                                </div>
                                <div class="bg-white p-3 rounded-lg">
                                    <strong class="text-blue-800">Tumor:</strong>
                                    <p class="text-sm text-blue-700">Oncology consultation, surgical resection,
                                        radiation</p>
                                </div>
                            </div>
                        </div>

                        <!-- Neuromuscular -->
                        <div class="bg-green-50 p-6 rounded-xl border-2 border-green-200">
                            <h4 class="font-bold text-green-800 mb-4 flex items-center">
                                <i class="fas fa-dna text-green-600 text-xl mr-2"></i>
                                Neuromuscular
                            </h4>
                            <div class="space-y-3">
                                <div class="bg-white p-3 rounded-lg">
                                    <strong class="text-green-800">MG:</strong>
                                    <p class="text-sm text-green-700">Pyridostigmine, thymectomy, IVIG or plasmapheresis
                                    </p>
                                </div>
                                <div class="bg-white p-3 rounded-lg">
                                    <strong class="text-green-800">GBS:</strong>
                                    <p class="text-sm text-green-700">IVIG or plasmapheresis, supportive care,
                                        ventilation</p>
                                </div>
                                <div class="bg-white p-3 rounded-lg">
                                    <strong class="text-green-800">Other:</strong>
                                    <p class="text-sm text-green-700">Treat underlying cause, symptomatic management</p>
                                </div>
                            </div>
                        </div>

                        <!-- Supportive Care -->
                        <div class="bg-purple-50 p-6 rounded-xl border-2 border-purple-200">
                            <h4 class="font-bold text-purple-800 mb-4 flex items-center">
                                <i class="fas fa-hand-holding-heart text-purple-600 text-xl mr-2"></i>
                                Supportive Measures
                            </h4>
                            <div class="space-y-3">
                                <div class="bg-white p-3 rounded-lg">
                                    <strong class="text-purple-800">Optical:</strong>
                                    <p class="text-sm text-purple-700">Prism glasses, eye patch, occlusion therapy</p>
                                </div>
                                <div class="bg-white p-3 rounded-lg">
                                    <strong class="text-purple-800">Rehabilitation:</strong>
                                    <p class="text-sm text-purple-700">Vision therapy, occupational therapy</p>
                                </div>
                                <div class="bg-white p-3 rounded-lg">
                                    <strong class="text-purple-800">Monitoring:</strong>
                                    <p class="text-sm text-purple-700">Regular ophthalmology/neurology follow-up</p>
                                </div>
                            </div>
                        </div>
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

    <!-- Slide 20: Prevention Strategies -->
    <div class="slide" id="slide20">
        <div class="container">
            <div class="header">
                <h1>Prevention Strategies</h1>
                <p>Risk Reduction & Health Maintenance</p>
            </div>
            <div class="content">
                <h2 class="section-title">Diplopia Prevention: Primary & Secondary</h2>
                <div class="grid grid-cols-2 gap-6">
                    <div class="bg-blue-50 p-6 rounded-lg">
                        <h3 class="font-bold text-xl mb-3 text-blue-800"><i class="fas fa-shield-alt mr-2"></i>Primary
                            Prevention</h3>
                        <ul class="space-y-2">
                            <li><strong>• Hypertension control:</strong> Reduces stroke/aneurysm risk</li>
                            <li><strong>• Thyroid disease management:</strong> Prevents TED progression</li>
                            <li><strong>• Trauma prevention:</strong> Seatbelts, helmets, eye protection</li>
                            <li><strong>• Immunizations:</strong> Reduces infection-related diplopia</li>
                            <li><strong>• Regular eye exams:</strong> Early detection of TED, tumors</li>
                        </ul>
                    </div>
                    <div class="bg-green-50 p-6 rounded-lg">
                        <h3 class="font-bold text-xl mb-3 text-green-800"><i class="fas fa-heartbeat mr-2"></i>Secondary
                            Prevention</h3>
                        <ul class="space-y-2">
                            <li><strong>• Early intervention:</strong> Prevents permanent complications</li>
                            <li><strong>• Smoking cessation:</strong> Improves TED outcomes</li>
                            <li><strong>• Medication compliance:</strong> For underlying conditions</li>
                            <li><strong>• Follow-up adherence:</strong> Regular specialty care</li>
                            <li><strong>• Lifestyle modifications:</strong> Diet, exercise for vascular health</li>
                        </ul>
                    </div>
                </div>
                <div class="highlight-box mt-6">
                    <h3 class="font-bold text-lg"><i class="fas fa-users"></i> Patient Education</h3>
                    <p>Educate patients about warning signs requiring immediate medical attention. Provide driving
                        restrictions when diplopia is present. Encourage regular follow-up to prevent recurrence and
                        complications.</p>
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
                <h2 class="section-title">A patient presents with sudden onset diplopia and a dilated right pupil. What
                    is the most likely diagnosis?</h2>
                <div class="space-y-3 mt-6">
                    <div class="quiz-option" data-on-click="selectQuizAnswer(this, 0, 1)">
                        <span class="font-bold mr-3">A.</span> Thyroid eye disease
                    </div>
                    <div class="quiz-option" data-on-click="selectQuizAnswer(this, 1, 1)">
                        <span class="font-bold mr-3">B.</span> Posterior communicating artery aneurysm
                    </div>
                    <div class="quiz-option" data-on-click="selectQuizAnswer(this, 2, 1)">
                        <span class="font-bold mr-3">C.</span> Guillain-Barré syndrome
                    </div>
                    <div class="quiz-option" data-on-click="selectQuizAnswer(this, 3, 1)">
                        <span class="font-bold mr-3">D.</span> Myasthenia gravis
                    </div>
                </div>
                <div id="quizExplanation1" class="quiz-explanation mt-6" style="display: none;">
                    <h4>Correct! Posterior communicating artery aneurysm</h4>
                    <p>Correct. Pupil-involving CN III palsy is highly suggestive of a posterior communicating artery
                        aneurysm compressing the nerve. This requires immediate neuroimaging and neurosurgical
                        consultation.</p>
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
                <h2 class="section-title">What test differentiates monocular from binocular diplopia?</h2>
                <div class="space-y-3 mt-6">
                    <div class="quiz-option" data-on-click="selectQuizAnswer(this, 0, 2)">
                        <span class="font-bold mr-3">A.</span> Cover-uncover test
                    </div>
                    <div class="quiz-option" data-on-click="selectQuizAnswer(this, 1, 2)">
                        <span class="font-bold mr-3">B.</span> Pupil light reflex
                    </div>
                    <div class="quiz-option" data-on-click="selectQuizAnswer(this, 2, 2)">
                        <span class="font-bold mr-3">C.</span> Visual acuity testing
                    </div>
                    <div class="quiz-option" data-on-click="selectQuizAnswer(this, 3, 2)">
                        <span class="font-bold mr-3">D.</span> Fundoscopic exam
                    </div>
                </div>
                <div id="quizExplanation2" class="quiz-explanation mt-6" style="display: none;">
                    <h4>Correct! Cover-uncover test</h4>
                    <p>Correct. The cover-uncover test differentiates monocular (refractive) from binocular
                        (neurological/orbital) diplopia. Monocular diplopia resolves when the affected eye is covered.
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
                <h2 class="section-title">Bilateral CN VI palsy is most commonly associated with which condition?</h2>
                <div class="space-y-3 mt-6">
                    <div class="quiz-option" data-on-click="selectQuizAnswer(this, 0, 3)">
                        <span class="font-bold mr-3">A.</span> Thyroid eye disease
                    </div>
                    <div class="quiz-option" data-on-click="selectQuizAnswer(this, 1, 3)">
                        <span class="font-bold mr-3">B.</span> Myasthenia gravis
                    </div>
                    <div class="quiz-option" data-on-click="selectQuizAnswer(this, 2, 3)">
                        <span class="font-bold mr-3">C.</span> Increased intracranial pressure
                    </div>
                    <div class="quiz-option" data-on-click="selectQuizAnswer(this, 3, 3)">
                        <span class="font-bold mr-3">D.</span> Guillain-Barré syndrome
                    </div>
                </div>
                <div id="quizExplanation3" class="quiz-explanation mt-6" style="display: none;">
                    <h4>Correct! Increased intracranial pressure</h4>
                    <p>Correct. Bilateral CN VI palsy is highly specific for increased intracranial pressure. CN VI is
                        the most susceptible cranial nerve to elevated ICP due to its long intracranial course.</p>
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
                <h2 class="section-title">A patient with diplopia and proptosis after facial trauma likely has which
                    injury?</h2>
                <div class="space-y-3 mt-6">
                    <div class="quiz-option" data-on-click="selectQuizAnswer(this, 0, 4)">
                        <span class="font-bold mr-3">A.</span> Orbital floor fracture
                    </div>
                    <div class="quiz-option" data-on-click="selectQuizAnswer(this, 1, 4)">
                        <span class="font-bold mr-3">B.</span> CN III palsy
                    </div>
                    <div class="quiz-option" data-on-click="selectQuizAnswer(this, 2, 4)">
                        <span class="font-bold mr-3">C.</span> Thyroid eye disease
                    </div>
                    <div class="quiz-option" data-on-click="selectQuizAnswer(this, 3, 4)">
                        <span class="font-bold mr-3">D.</span> Brainstem stroke
                    </div>
                </div>
                <div id="quizExplanation4" class="quiz-explanation mt-6" style="display: none;">
                    <h4>Correct! Orbital floor fracture</h4>
                    <p>Correct. Orbital floor fractures ("blowout fractures") cause diplopia and proptosis due to
                        entrapment of orbital contents. This requires CT imaging and possible surgical repair.</p>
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
                <h2 class="section-title">What is the most appropriate immediate management for suspected orbital
                    compartment syndrome?</h2>
                <div class="space-y-3 mt-6">
                    <div class="quiz-option" data-on-click="selectQuizAnswer(this, 0, 5)">
                        <span class="font-bold mr-3">A.</span> Ice packs and elevation
                    </div>
                    <div class="quiz-option" data-on-click="selectQuizAnswer(this, 1, 5)">
                        <span class="font-bold mr-3">B.</span> Oral antibiotics
                    </div>
                    <div class="quiz-option" data-on-click="selectQuizAnswer(this, 2, 5)">
                        <span class="font-bold mr-3">C.</span> Lateral canthotomy and cantholysis
                    </div>
                    <div class="quiz-option" data-on-click="selectQuizAnswer(this, 3, 5)">
                        <span class="font-bold mr-3">D.</span> Steroid eye drops
                    </div>
                </div>
                <div id="quizExplanation5" class="quiz-explanation mt-6" style="display: none;">
                    <h4>Correct! Lateral canthotomy and cantholysis</h4>
                    <p>Correct. Orbital compartment syndrome requires emergent lateral canthotomy and inferior
                        cantholysis within 2 hours to prevent permanent vision loss. This is a true ophthalmologic
                        emergency.</p>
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

    <!-- Slide 26: Course Completed -->
    <!-- Slide 26: Completion -->
    <div class="slide" id="slide26">
        <div class="container">
            <div class="header">
                <h1>Course Completed!</h1>
                <p>Diplopia Evaluation - References & Final Assessment</p>
            </div>
            <div class="content">
                <h2 class="section-title">Key Guidelines and Studies</h2>
                <div class="grid grid-cols-2 gap-6 mb-8">
                    <div class="bg-blue-50 p-4 rounded-lg">
                        <h4 class="font-bold text-blue-800">American Academy of Ophthalmology</h4>
                        <ul class="space-y-1 text-sm">
                            <li>• Diplopia Evaluation Guidelines</li>
                            <li>• Cranial Nerve Palsy Management</li>
                            <li>• Red Flag Symptoms</li>
                        </ul>
                    </div>
                    <div class="bg-green-50 p-4 rounded-lg">
                        <h4 class="font-bold text-green-800">Neurology Clinical Practice</h4>
                        <ul class="space-y-1 text-sm">
                            <li>• Neuroimaging Indications</li>
                            <li>• Ocular Myasthenia Gravis</li>
                            <li>• Stroke-related Diplopia</li>
                        </ul>
                    </div>
                </div>

                <div class="text-center">
                    <div class="bg-green-50 p-8 rounded-lg mb-6">
                        <i class="fas fa-trophy text-6xl text-green-600 mb-4"></i>
                        <h2 class="text-2xl font-bold text-green-800 mb-2">Congratulations!</h2>
                        <p class="text-lg text-green-700">You have successfully completed the Evaluation of Diplopia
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
                                <td style="padding:0.75rem; border-bottom:1px solid #e5e7eb; width:34%;"><strong>Monocular diplopia</strong></td>
                                <td style="padding:0.75rem; border-bottom:1px solid #e5e7eb;">Think ocular surface or lens pathology first</td>
                            </tr>
                            <tr>
                                <td style="padding:0.75rem; border-bottom:1px solid #e5e7eb; width:34%;"><strong>Binocular diplopia with deficits</strong></td>
                                <td style="padding:0.75rem; border-bottom:1px solid #e5e7eb;">Localize cranial nerve, brainstem, or orbital disease urgently</td>
                            </tr>
                            <tr>
                                <td style="padding:0.75rem; border-bottom:1px solid #e5e7eb; width:34%;"><strong>Painful ophthalmoplegia or pupil involvement</strong></td>
                                <td style="padding:0.75rem; border-bottom:1px solid #e5e7eb;">Escalate for aneurysm, cavernous sinus, or orbital apex pathology</td>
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
        const totalSlides = 26;

        function updateProgress() {
            const progressFill = document.querySelector('.progress-fill');
            const percentage = ((currentSlide - 1) / (totalSlides - 1)) * 100;
            progressFill.style.width = `${percentage}%`;
        }

        function showSlide(slideNumber) {
            // Hide all slides first
            document.querySelectorAll('.slide').forEach(slide => {
                slide.classList.remove('active');
                slide.style.display = 'none';
            });

            const newSlide = document.getElementById(`slide${slideNumber}`);
            if (newSlide) {
                newSlide.style.display = 'flex';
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

        // MCQ Answer Function
        function selectQuizAnswer(element, selectedIndex, questionNumber) {
            const options = element.parentNode.querySelectorAll('.quiz-option');
            const correctAnswers = [1, 0, 2, 0, 2]; // Correct answers for questions 1-5 (0-indexed: B, A, C, A, C)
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
            const authorBox = document.getElementById('author-box');
            if (authorBox) {
                authorBox.style.display = 'none';
            }
        }

        // Copyright Info Function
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
            // Hide all slides first
            document.querySelectorAll('.slide').forEach(slide => {
                slide.classList.remove('active');
                slide.style.display = 'none';
            });

            // Show first slide
            const firstSlide = document.getElementById('slide1');
            if (firstSlide) {
                firstSlide.style.display = 'flex';
                firstSlide.classList.add('active');
                currentSlide = 1;
                updateProgress();
            }

            // Ensure content is visible
            const containers = document.querySelectorAll('.container, .content');
            containers.forEach(container => {
                container.style.visibility = 'visible';
                container.style.opacity = '1';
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
