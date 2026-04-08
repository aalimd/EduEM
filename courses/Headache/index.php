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
$courseTitle = 'Headache in the Emergency Department';
$courseSubtitle = 'Evidence-Based Approach to Primary and Secondary Headaches';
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

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap"
        rel="stylesheet">
    <link rel="stylesheet" href="../../css/tailwind.min.css">
    <script nonce="<?php echo $cspNonce; ?>" src="../../assets/script.js?v=2.4"></script>

    <!-- Instant theme application to prevent flash of light content -->
    <script nonce="<?php echo $cspNonce; ?>">
        (function () {
            if (localStorage.getItem('theme') === 'dark') {
                document.documentElement.classList.add('dark-mode');
                document.body && document.body.classList.add('dark-mode');
            }
        })();
    </script>

    <style>
        /* Apply dark mode to html element for instant effect */
        html.dark-mode {
            background: linear-gradient(135deg, #0f172a 0%, #1e293b 100%);
        }

        body {
            font-family: Inter, sans-serif;
            margin: 0;
            padding: 0;
            background: #f8fafc;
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
            box-shadow: 0 4px 12px rgba(236, 72, 153, 0.4);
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
            box-shadow: 0 4px 12px rgba(236, 72, 153, 0.4);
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
            box-shadow: 0 4px 12px rgba(236, 72, 153, 0.4);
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

        /* Responsive adjustments */
        @media (max-width: 768px) {
            .home-btn {
                width: 60px;
                height: 60px;
                min-width: 60px;
                min-height: 60px;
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
        }

        :root {
            --primary: #dc2626;
            --primary-dark: #b91c1c;
            --primary-light: #f87171;
            --primary-glow: rgba(220, 38, 38, 0.5);
            --secondary: #ea580c;
            --secondary-dark: #c2410c;
            --accent: #f59e0b;
            --success: #10b981;
            --success-dark: #059669;
            --warning: #f59e0b;
            --danger: #ef4444;
            --light: #f8fafc;
            --dark: #0f172a;
            --gray-50: #f9fafb;
            --gray-100: #f3f4f6;
            --gray-200: #e5e7eb;
            --gray-600: #4b5563;
            --gray-700: #374151;
            --gray-800: #1f2937;
            --course-id:
                <?php echo $courseId; ?>
            ;
        }

        /* Dark Mode Colors */
        .dark-mode {
            --light: #1e293b;
            --dark: #f8fafc;
            --gray-50: #1e293b;
            --gray-100: #334155;
            --gray-200: #475569;
            --gray-600: #cbd5e1;
            --gray-700: #f1f5f9;
            --gray-800: #f8fafc;
        }

        .dark-mode body {
            background: linear-gradient(135deg, #0f172a 0%, #1e293b 100%);
            color: #f8fafc;
        }

        .dark-mode .container {
            background: linear-gradient(135deg, #1e293b 0%, #0f172a 100%);
            color: #f8fafc;
        }

        .dark-mode .slide {
            background-color: #0f172a;
        }

        .dark-mode .card,
        .dark-mode .icon-card,
        .dark-mode .quiz-option {
            background: #1e293b;
            border-color: #475569;
            color: #f8fafc;
        }

        .dark-mode .header {
            background: linear-gradient(135deg, #0f172a, #7f1d1d);
        }

        .dark-mode h1,
        .dark-mode h2,
        .dark-mode h3,
        .dark-mode h4,
        .dark-mode h5,
        .dark-mode h6,
        .dark-mode p {
            color: #f8fafc !important;
        }

        .dark-mode .text-sm {
            color: #cbd5e1 !important;
        }

        .dark-mode .section-title {
            color: #f87171 !important;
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



        .dark-mode .highlight-box,
        .dark-mode .highlight-box[style] {
            background: linear-gradient(135deg, #334155, #1e293b) !important;
            border-left-color: #f87171 !important;
            color: #f8fafc !important;
        }

        .dark-mode .highlight-box h4,
        .dark-mode .highlight-box h4[style],
        .dark-mode .highlight-box p,
        .dark-mode .highlight-box p[style],
        .dark-mode .highlight-box span,
        .dark-mode .highlight-box span[style],
        .dark-mode .highlight-box strong,
        .dark-mode .highlight-box div {
            color: #f8fafc !important;
        }

        .dark-mode .highlight-box.warning,
        .dark-mode .highlight-box.warning[style] {
            background: linear-gradient(135deg, #334155, #1e293b) !important;
            border-left-color: #f59e0b !important;
        }

        .dark-mode .highlight-box.success,
        .dark-mode .highlight-box.success[style] {
            background: linear-gradient(135deg, #334155, #1e293b) !important;
            border-left-color: #10b981 !important;
        }

        .dark-mode .quiz-option:hover:not(.disabled) {
            background: linear-gradient(135deg, #475569, #334155) !important;
            border-color: #f87171;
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

        .dark-mode .quiz-option span,
        .dark-mode .quiz-option .option-text,
        .dark-mode .quiz-option .option-letter {
            color: inherit !important;
        }

        .quiz-explanation {
            margin-top: 1.5rem;
            padding: 1.5rem;
            background: linear-gradient(135deg, #f9fafb, rgba(220, 38, 38, 0.03));
            border-radius: 12px;
            border-left: 5px solid var(--primary);
            box-shadow: 0 4px 12px rgba(220, 38, 38, 0.1);
        }

        /* Quiz option gap fix */
        .quiz-option {
            gap: 0.75rem;
        }

        .option-letter {
            min-width: 32px;
            height: 32px;
            border-radius: 8px;
            background: var(--gray-100, #f3f4f6);
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: 700;
            font-size: 0.875rem;
            color: var(--gray-600, #4b5563);
            flex-shrink: 0;
        }

        .dark-mode .quiz-explanation {
            background: #334155;
            color: #f8fafc;
        }

        /* Dark mode for Tailwind color classes */
        .dark-mode .bg-blue-50,
        .dark-mode .bg-green-50,
        .dark-mode .bg-yellow-50,
        .dark-mode .bg-red-50 {
            background: linear-gradient(135deg, #334155, #1e293b) !important;
        }

        .dark-mode .text-blue-800,
        .dark-mode .text-green-800,
        .dark-mode .text-blue-600,
        .dark-mode .text-green-600,
        .dark-mode .text-green-700 {
            color: #f8fafc !important;
        }

        .dark-mode .text-gray-500,
        .dark-mode .text-gray-600 {
            color: #cbd5e1 !important;
        }

        .dark-mode .option-letter {
            background: #475569;
            color: #f8fafc;
        }

        .dark-mode .author-box {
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

        .dark-mode .author-box a {
            color: #38bdf8;
        }

        .dark-mode .author-close-btn {
            color: #94a3b8;
        }

        .dark-mode .author-close-btn:hover {
            color: #f8fafc;
        }

        /* === ESSENTIAL LAYOUT CSS === */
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
            background: linear-gradient(135deg, white 0%, rgba(220, 38, 38, 0.02) 100%);
            border-radius: 20px;
            box-shadow: 0 20px 60px rgba(220, 38, 38, 0.1), 0 8px 20px rgba(0, 0, 0, 0.08);
            overflow: hidden;
            border: 1px solid rgba(220, 38, 38, 0.1);
            position: relative;
        }

        .header {
            background: linear-gradient(135deg, var(--primary), var(--primary-dark));
            color: white;
            padding: 2.5rem;
            text-align: center;
            position: relative;
            box-shadow: inset 0 4px 20px rgba(0, 0, 0, 0.1);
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
            position: relative;
        }

        .section-title {
            color: var(--primary);
            font-size: clamp(1.5rem, 4vw, 2rem);
            margin-bottom: 1.5rem;
            border-left: 5px solid var(--primary);
            padding-left: 1rem;
            font-weight: 600;
        }

        .icon-card {
            background: linear-gradient(135deg, var(--light), rgba(220, 38, 38, 0.03));
            border-radius: 16px;
            padding: 2rem 1.5rem;
            text-align: center;
            transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
            cursor: pointer;
            border: 2px solid rgba(220, 38, 38, 0.1);
            position: relative;
            overflow: hidden;
        }

        .icon-card:hover {
            transform: translateY(-8px) scale(1.02);
            box-shadow: 0 20px 40px rgba(220, 38, 38, 0.25), 0 8px 16px rgba(0, 0, 0, 0.1);
            border-color: var(--primary);
        }

        .icon-card i {
            font-size: 3.5rem;
            margin-bottom: 1.25rem;
            color: var(--primary);
        }

        .card {
            background: var(--light);
            border-radius: 12px;
            padding: 1.5rem;
            margin-bottom: 1rem;
            border: 1px solid rgba(220, 38, 38, 0.1);
            transition: all 0.3s ease;
        }

        .card:hover {
            box-shadow: 0 8px 24px rgba(0, 0, 0, 0.1);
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
            background: var(--primary-dark);
            box-shadow: 0 4px 15px rgba(220, 38, 38, 0.3);
        }

        .btn-secondary {
            background: #64748b;
        }

        .btn-secondary:hover {
            background: #475569;
            box-shadow: 0 4px 15px rgba(100, 116, 139, 0.3);
        }

        .btn-primary {
            background: var(--primary);
        }

        .nav-buttons {
            display: flex;
            justify-content: space-between;
            margin-top: 2rem;
        }

        .grid-2 {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
            gap: 1.5rem;
            margin: 1.5rem 0;
        }

        .grid-3 {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 1.5rem;
            margin: 1.5rem 0;
        }

        .highlight-box {
            background: linear-gradient(135deg, rgba(220, 38, 38, 0.05), rgba(220, 38, 38, 0.1));
            border-left: 4px solid var(--primary);
            padding: 1.25rem;
            border-radius: 0 12px 12px 0;
            margin: 1.5rem 0;
        }

        .highlight-box.warning {
            background: linear-gradient(135deg, rgba(245, 158, 11, 0.05), rgba(245, 158, 11, 0.1));
            border-left-color: var(--warning);
        }

        .highlight-box.success {
            background: linear-gradient(135deg, rgba(16, 185, 129, 0.05), rgba(16, 185, 129, 0.1));
            border-left-color: var(--success);
        }

        .question-box {
            background: linear-gradient(135deg, rgba(220, 38, 38, 0.05), rgba(220, 38, 38, 0.1));
            padding: 1.5rem;
            border-radius: 12px;
            margin-bottom: 1.5rem;
            border: 2px solid rgba(220, 38, 38, 0.2);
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
    </style>
    <link rel="stylesheet" href="../../css/style.css">
    <link rel="stylesheet" href="../../css/course_style.css">

    <script nonce="<?php echo $cspNonce; ?>" src="../../assets/course_event_runtime.js?v=2" defer></script>
</head>

<body data-on-contextmenu="return false;">
    <script nonce="<?php echo $cspNonce; ?>">
        const CURRENT_COURSE_ID = <?php echo $courseId; ?>;
        const CSRF_TOKEN = '<?php echo htmlspecialchars($_SESSION['csrf_token'] ?? '', ENT_QUOTES); ?>';
        const AUTHOR_NAME = '<?php echo $authorName; ?>';
        const COURSE_YEAR = '<?php echo $courseYear; ?>';
    </script>

    <div class="progress-bar">
        <div class="progress-fill" id="progress-fill"></div>
    </div>

    <!-- Slide 1: Title -->
    <div class="slide active" id="slide1">
        <div class="container">
            <div class="header">
                <h1><i class="fas fa-head-side-virus"></i> <?php echo htmlspecialchars($courseTitle); ?></h1>
                <p><?php echo htmlspecialchars($courseSubtitle); ?> | <?php echo $courseYear; ?> Edition</p>
            </div>
            <div class="content">
                <h2 class="section-title">Clinical Challenge</h2>
                <p style="font-size: 1rem; color: var(--gray-700); line-height: 1.6; margin-bottom: 1rem;">
                    Headache accounts for 2-4% of all ED visits. While most are benign primary headaches, the critical
                    task is identifying the 5-10% with life-threatening secondary causes requiring urgent intervention.
                </p>
                <div class="grid-2">
                    <div class="icon-card">
                        <i class="fas fa-exclamation-triangle"></i>
                        <h3 class="font-bold mb-2">Red Flags</h3>
                        <p class="text-sm">SNOOP criteria for dangerous headaches</p>
                    </div>
                    <div class="icon-card">
                        <i class="fas fa-brain"></i>
                        <h3 class="font-bold mb-2">Evidence-Based</h3>
                        <p class="text-sm">AHS, AAN, ACEP, and ICHD-3 guidance reviewed in 2026</p>
                    </div>
                </div>
                <div class="nav-buttons">
                    <div></div>
                    <button class="btn btn-primary" data-on-click="nextSlide()">Begin Course <i
                            class="fas fa-arrow-right"></i></button>
                </div>
            </div>
        </div>
    </div>

    <!-- Slide 2: Learning Objectives -->
    <div class="slide" id="slide2">
        <div class="container">
            <div class="header">
                <h1><i class="fas fa-bullseye"></i> Learning Objectives</h1>
                <p>What You Will Master</p>
            </div>
            <div class="content">
                <div class="grid-2">
                    <div class="card">
                        <h3 class="font-bold mb-2" style="color: var(--primary);"><i class="fas fa-brain"></i> Knowledge
                        </h3>
                        <ul style="list-style: none; padding: 0;" class="space-y-2 text-sm">
                            <li>✓ Apply SNOOP mnemonic for red flags</li>
                            <li>✓ Classify primary vs secondary headaches</li>
                            <li>✓ Identify indications for imaging and LP</li>
                            <li>✓ Recognize life-threatening causes</li>
                        </ul>
                    </div>
                    <div class="card">
                        <h3 class="font-bold mb-2" style="color: var(--success);"><i class="fas fa-stethoscope"></i>
                            Skills</h3>
                        <ul style="list-style: none; padding: 0;" class="space-y-2 text-sm">
                            <li>✓ Take focused headache history</li>
                            <li>✓ Perform targeted neurological exam</li>
                            <li>✓ Select appropriate investigations</li>
                            <li>✓ Manage migraines effectively</li>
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

    <!-- Slide 3: Epidemiology -->
    <div class="slide" id="slide3">
        <div class="container">
            <div class="header">
                <h1><i class="fas fa-chart-pie"></i> Epidemiology</h1>
                <p>The Scope of the Problem</p>
            </div>
            <div class="content">
                <h2 class="section-title">Headache by the Numbers</h2>
                <div class="grid-3">
                    <div class="card" style="text-align: center;">
                        <div style="font-size: 2rem; font-weight: 800; color: var(--primary);">2-4%</div>
                        <p class="text-sm">of all ED visits</p>
                    </div>
                    <div class="card" style="text-align: center;">
                        <div style="font-size: 2rem; font-weight: 800; color: var(--secondary);">90%</div>
                        <p class="text-sm">are primary headaches</p>
                    </div>
                    <div class="card" style="text-align: center;">
                        <div style="font-size: 2rem; font-weight: 800; color: var(--danger);">5-10%</div>
                        <p class="text-sm">have secondary cause</p>
                    </div>
                </div>
                <div class="highlight-box mt-4">
                    <h4 class="font-bold"><i class="fas fa-lightbulb"></i> Key Insight</h4>
                    <p class="text-sm">The challenge is not treating the 90% with benign headaches—it's identifying the
                        5-10% with potentially life-threatening secondary causes before they decompensate.</p>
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

    <!-- Slide 4: Classification -->
    <div class="slide" id="slide4">
        <div class="container">
            <div class="header">
                <h1><i class="fas fa-sitemap"></i> Headache Classification</h1>
                <p>ICHD-3 Framework</p>
            </div>
            <div class="content">
                <h2 class="section-title">Primary vs Secondary</h2>
                <div class="grid-2">
                    <div class="card" style="border-left: 4px solid var(--success);">
                        <h3 class="font-bold mb-2" style="color: var(--success);">Primary Headaches</h3>
                        <p class="text-sm mb-2">Headache IS the disease</p>
                        <ul class="text-sm space-y-2" style="list-style: none; padding: 0;">
                            <li>• <strong>Migraine</strong> (with/without aura)</li>
                            <li>• <strong>Tension-type</strong> headache</li>
                            <li>• <strong>Cluster</strong> headache & TACs</li>
                            <li>• Other primary headaches</li>
                        </ul>
                    </div>
                    <div class="card" style="border-left: 4px solid var(--danger);">
                        <h3 class="font-bold mb-2" style="color: var(--danger);">Secondary Headaches</h3>
                        <p class="text-sm mb-2">Headache is a SYMPTOM</p>
                        <ul class="text-sm space-y-2" style="list-style: none; padding: 0;">
                            <li>• <strong>SAH</strong> - Subarachnoid hemorrhage</li>
                            <li>• <strong>Meningitis</strong> / Encephalitis</li>
                            <li>• <strong>CVT</strong> - Cerebral venous thrombosis</li>
                            <li>• Mass lesion, IIH, temporal arteritis</li>
                        </ul>
                    </div>
                </div>
                <div class="highlight-box warning mt-4">
                    <h4 class="font-bold"><i class="fas fa-exclamation-triangle"></i> Clinical Pearl</h4>
                    <p class="text-sm">New-onset headache after age 50 should always raise suspicion for secondary
                        causes, especially giant cell arteritis.</p>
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

    <!-- Slide 5: SNOOP Red Flags -->
    <div class="slide" id="slide5">
        <div class="container">
            <div class="header">
                <h1><i class="fas fa-exclamation-circle"></i> SNOOP4 Red Flags</h1>
                <p>Never Miss These Warning Signs</p>
            </div>
            <div class="content">
                <h2 class="section-title">The SNOOP4 Mnemonic</h2>
                <div class="grid-2">
                    <div class="card">
                        <div style="color: var(--danger); font-weight: 800; font-size: 1.5rem;">S</div>
                        <h4 class="font-bold">Systemic symptoms/illness</h4>
                        <p class="text-sm">Fever, weight loss, cancer, HIV, immunocompromised</p>
                    </div>
                    <div class="card">
                        <div style="color: var(--danger); font-weight: 800; font-size: 1.5rem;">N</div>
                        <h4 class="font-bold">Neurologic symptoms</h4>
                        <p class="text-sm">Confusion, weakness, vision changes, seizures</p>
                    </div>
                    <div class="card">
                        <div style="color: var(--danger); font-weight: 800; font-size: 1.5rem;">O</div>
                        <h4 class="font-bold">Onset sudden (thunderclap)</h4>
                        <p class="text-sm">Peak intensity in seconds to &lt;1 minute = SAH until proven otherwise</p>
                    </div>
                    <div class="card">
                        <div style="color: var(--danger); font-weight: 800; font-size: 1.5rem;">O</div>
                        <h4 class="font-bold">Older age (>50 years)</h4>
                        <p class="text-sm">New headache after 50 = GCA, mass, subdural</p>
                    </div>
                    <div class="card">
                        <div style="color: var(--danger); font-weight: 800; font-size: 1.5rem;">P</div>
                        <h4 class="font-bold">Pattern change / Progressive</h4>
                        <p class="text-sm">Different from usual headaches, worsening over time</p>
                    </div>
                    <div class="card">
                        <div style="color: var(--danger); font-weight: 800; font-size: 1.5rem;">P</div>
                        <h4 class="font-bold">Positional / Precipitated</h4>
                        <p class="text-sm">Worse lying down (IIH), standing (CSF leak), Valsalva (Chiari)</p>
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

    <!-- Slide 6: SNOOP Continued -->
    <div class="slide" id="slide6">
        <div class="container">
            <div class="header">
                <h1><i class="fas fa-exclamation-circle"></i> SNOOP4 Red Flags (Continued)</h1>
                <p>Additional Warning Signs</p>
            </div>
            <div class="content">
                <div class="grid-2">
                    <div class="card">
                        <div style="color: var(--danger); font-weight: 800; font-size: 1.5rem;">P</div>
                        <h4 class="font-bold">Papilledema</h4>
                        <p class="text-sm">Signs of increased ICP - fundoscopy is essential</p>
                    </div>
                    <div class="card">
                        <div style="color: var(--danger); font-weight: 800; font-size: 1.5rem;">P</div>
                        <h4 class="font-bold">Pregnancy / Postpartum</h4>
                        <p class="text-sm">Pre-eclampsia, CVT, pituitary apoplexy, RCVS</p>
                    </div>
                </div>
                <div class="highlight-box mt-4" style="background: #fef2f2; border-left-color: var(--danger);">
                    <h4 class="font-bold" style="color: var(--danger);"><i class="fas fa-bolt"></i> Thunderclap Headache
                    </h4>
                    <p class="text-sm"><strong>Definition:</strong> Severe headache reaching maximum intensity in &lt;60
                            seconds</p>
                            <p class="text-sm mt-2"><strong>Action:</strong> Assume SAH until proven otherwise. Start
                                with non-contrast CT, then use LP or CTA when CT is negative but risk remains, guided by
                                timing, scanner quality, and shared decision-making.</p>
                </div>
                <div class="highlight-box warning">
                    <h4 class="font-bold"><i class="fas fa-user-clock"></i> "Worst Headache of My Life"</h4>
                    <p class="text-sm">This phrase alone is NOT specific for SAH. Ask about ONSET - was it truly
                        thunderclap? The SPEED of onset is what matters.</p>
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

    <!-- Slide 7: History Taking -->
    <div class="slide" id="slide7">
        <div class="container">
            <div class="header">
                <h1><i class="fas fa-clipboard-list"></i> History Taking</h1>
                <p>The OPQRST Approach</p>
            </div>
            <div class="content">
                <h2 class="section-title">Focused Headache History</h2>
                <div class="grid-2">
                    <div>
                        <div class="card mb-2">
                            <strong style="color: var(--primary);">O - Onset:</strong>
                            <span class="text-sm"> Sudden (seconds) vs gradual (hours)? What were you doing?</span>
                        </div>
                        <div class="card mb-2">
                            <strong style="color: var(--primary);">P - Provoking/Palliating:</strong>
                            <span class="text-sm"> Worse with position, cough, exertion? Better with meds?</span>
                        </div>
                        <div class="card mb-2">
                            <strong style="color: var(--primary);">Q - Quality:</strong>
                            <span class="text-sm"> Throbbing (migraine), pressure (tension), stabbing (cluster)?</span>
                        </div>
                    </div>
                    <div>
                        <div class="card mb-2">
                            <strong style="color: var(--primary);">R - Radiation:</strong>
                            <span class="text-sm"> Unilateral vs bilateral? Facial involvement?</span>
                        </div>
                        <div class="card mb-2">
                            <strong style="color: var(--primary);">S - Severity:</strong>
                            <span class="text-sm"> 0-10 scale. Compare to previous headaches.</span>
                        </div>
                        <div class="card mb-2">
                            <strong style="color: var(--primary);">T - Time:</strong>
                            <span class="text-sm"> Duration? Constant or episodic? Frequency?</span>
                        </div>
                    </div>
                </div>
                <div class="highlight-box mt-4">
                    <h4 class="font-bold"><i class="fas fa-key"></i> Key Questions</h4>
                    <p class="text-sm">• "Is this headache different from your usual headaches?" • "How quickly did it
                        reach maximum intensity?" • "Any recent trauma, fever, or illness?"</p>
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

    <!-- Slide 8: Physical Examination -->
    <div class="slide" id="slide8">
        <div class="container">
            <div class="header">
                <h1><i class="fas fa-stethoscope"></i> Physical Examination</h1>
                <p>Targeted Neurological Assessment</p>
            </div>
            <div class="content">
                <h2 class="section-title">Essential Exam Components</h2>
                <div class="grid-2">
                    <div class="card">
                        <h4 class="font-bold mb-2" style="color: var(--primary);"><i class="fas fa-heartbeat"></i>
                            Vitals</h4>
                        <ul class="text-sm space-y-2" style="list-style: none; padding: 0;">
                            <li>• BP: Hypertensive emergency? Pre-eclampsia?</li>
                            <li>• Fever: Meningitis, abscess, sinusitis</li>
                            <li>• HR: Bradycardia with HTN = Cushing's triad</li>
                        </ul>
                    </div>
                    <div class="card">
                        <h4 class="font-bold mb-2" style="color: var(--primary);"><i class="fas fa-eye"></i> Fundoscopy
                        </h4>
                        <ul class="text-sm space-y-2" style="list-style: none; padding: 0;">
                            <li>• Papilledema: Increased ICP</li>
                            <li>• Subhyaloid hemorrhage: SAH</li>
                            <li>• Venous pulsations absent: ↑ ICP</li>
                        </ul>
                    </div>
                    <div class="card">
                        <h4 class="font-bold mb-2" style="color: var(--primary);"><i class="fas fa-brain"></i> Neuro
                            Exam</h4>
                        <ul class="text-sm space-y-2" style="list-style: none; padding: 0;">
                            <li>• Mental status: Confusion, lethargy</li>
                            <li>• Cranial nerves: III, IV, VI (eye movements)</li>
                            <li>• Motor/sensory: Focal deficits</li>
                        </ul>
                    </div>
                    <div class="card">
                        <h4 class="font-bold mb-2" style="color: var(--primary);"><i class="fas fa-head-side-mask"></i>
                            Special Tests</h4>
                        <ul class="text-sm space-y-2" style="list-style: none; padding: 0;">
                            <li>• Meningeal signs: Nuchal rigidity, Kernig, Brudzinski</li>
                            <li>• Temporal arteries: Tenderness, pulselessness (GCA)</li>
                            <li>• Jaw claudication in elderly</li>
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

    <!-- Slide 9: Neuroimaging -->
    <div class="slide" id="slide9">
        <div class="container">
            <div class="header">
                <h1><i class="fas fa-x-ray"></i> Neuroimaging</h1>
                <p>When and What to Order</p>
            </div>
            <div class="content">
                <h2 class="section-title">ACR/ACEP Guidelines for Imaging</h2>
                <div class="card mb-4">
                    <h4 class="font-bold mb-2" style="color: var(--danger);"><i class="fas fa-check-circle"></i> Imaging
                        Indicated</h4>
                    <ul class="text-sm space-y-2" style="list-style: none; padding: 0;">
                        <li>✓ Thunderclap headache (sudden severe onset)</li>
                        <li>✓ New focal neurologic deficits</li>
                        <li>✓ New headache in patient >50 years</li>
                        <li>✓ Altered mental status</li>
                        <li>✓ Signs of increased ICP (papilledema, vomiting)</li>
                        <li>✓ Immunocompromised patient with new headache</li>
                        <li>✓ History of malignancy</li>
                        <li>✓ Headache awakening patient from sleep</li>
                    </ul>
                </div>
                <div class="grid-2">
                    <div class="card" style="border-left: 4px solid var(--primary);">
                        <h4 class="font-bold text-sm">Non-Contrast CT</h4>
                        <p class="text-sm">First-line for SAH, trauma, and acute hemorrhage. A modern CT done within 6
                            hours in the right clinical setting is highly sensitive, but interpretation still depends on
                            timing and context.</p>
                    </div>
                    <div class="card" style="border-left: 4px solid var(--secondary);">
                        <h4 class="font-bold text-sm">CT Angiography (CTA)</h4>
                        <p class="text-sm">Aneurysm, dissection, CVT (CT venography)</p>
                    </div>
                </div>
                <div class="highlight-box mt-4">
                    <h4 class="font-bold"><i class="fas fa-clock"></i> Timing Matters</h4>
                    <p class="text-sm">CT is most sensitive early after thunderclap headache. Sensitivity falls as time
                        passes, so a negative later CT may still require LP or CTA if suspicion remains.</p>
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

    <!-- Slide 10: Lumbar Puncture -->
    <div class="slide" id="slide10">
        <div class="container">
            <div class="header">
                <h1><i class="fas fa-syringe"></i> Lumbar Puncture</h1>
                <p>Indications and Interpretation</p>
            </div>
            <div class="content">
                <h2 class="section-title">When LP is Needed</h2>
                <div class="grid-2">
                    <div class="card" style="border-left: 4px solid var(--danger);">
                        <h4 class="font-bold mb-2">LP Indications</h4>
                        <ul class="text-sm space-y-2" style="list-style: none; padding: 0;">
                            <li>• Suspected SAH with negative CT</li>
                            <li>• Suspected meningitis/encephalitis</li>
                            <li>• Suspected IIH (elevated opening pressure)</li>
                            <li>• Carcinomatous meningitis</li>
                        </ul>
                    </div>
                    <div class="card" style="border-left: 4px solid var(--success);">
                        <h4 class="font-bold mb-2">SAH on LP</h4>
                        <ul class="text-sm space-y-2" style="list-style: none; padding: 0;">
                            <li>• Xanthochromia (yellow CSF) - classic</li>
                            <li>• RBCs that don't clear in serial tubes</li>
                            <li>• Opening pressure often elevated</li>
                            <li>• Wait 6-12h post-ictus for xanthochromia</li>
                        </ul>
                    </div>
                </div>
                <div class="highlight-box warning mt-4">
                        <h4 class="font-bold"><i class="fas fa-exclamation-triangle"></i> ACEP Clinical Policy Pearls</h4>
                        <p class="text-sm">For a neurologically intact patient with thunderclap headache, a normal
                            non-contrast CT performed early on a modern scanner can be highly reassuring. If concern
                            remains after a negative CT, LP or CTA are both reasonable next steps depending on timing,
                            local expertise, and shared decision-making.</p>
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

    <!-- Slide 11: Subarachnoid Hemorrhage -->
    <div class="slide" id="slide11">
        <div class="container">
            <div class="header">
                <h1><i class="fas fa-brain"></i> Subarachnoid Hemorrhage</h1>
                <p>The Can't-Miss Diagnosis</p>
            </div>
            <div class="content">
                <h2 class="section-title">SAH: Key Points</h2>
                <div class="card mb-4" style="background: #fef2f2; border: 2px solid var(--danger);">
                    <h4 class="font-bold" style="color: var(--danger);">Classic Presentation</h4>
                    <p class="text-sm">Sudden, severe "thunderclap" headache reaching maximum intensity in &lt;1 minute.
                            Often described as "worst headache of my life" - but ask about SPEED of onset, not just
                            severity.</p>
                </div>
                <div class="grid-2">
                    <div class="card">
                        <h4 class="font-bold mb-2"><i class="fas fa-notes-medical"></i> Associated Symptoms</h4>
                        <ul class="text-sm space-y-2" style="list-style: none; padding: 0;">
                            <li>• Nausea/vomiting (77%)</li>
                            <li>• Neck stiffness (35%)</li>
                            <li>• Loss of consciousness (50%)</li>
                            <li>• Photophobia</li>
                            <li>• Focal neurologic deficits (15%)</li>
                        </ul>
                    </div>
                    <div class="card">
                        <h4 class="font-bold mb-2"><i class="fas fa-procedures"></i> Workup</h4>
                        <ul class="text-sm space-y-2" style="list-style: none; padding: 0;">
                            <li>• Non-contrast CT head STAT</li>
                            <li>• If CT negative but suspicion remains: LP or CTA</li>
                            <li>• If SAH confirmed: CTA or angiogram</li>
                            <li>• Neurosurgery consult immediately</li>
                        </ul>
                    </div>
                </div>
                <div class="highlight-box mt-4">
                    <h4 class="font-bold"><i class="fas fa-percent"></i> Statistics</h4>
                    <p class="text-sm">Mortality: 25-50% | Misdiagnosis rate: 12-50% on first visit | Most missed SAH
                        patients have normal neuro exam</p>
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

    <!-- Slide 12: Meningitis -->
    <div class="slide" id="slide12">
        <div class="container">
            <div class="header">
                <h1><i class="fas fa-virus"></i> Meningitis & Encephalitis</h1>
                <p>Infectious Emergencies</p>
            </div>
            <div class="content">
                <h2 class="section-title">Recognition and Management</h2>
                <div class="grid-2">
                    <div class="card" style="border-left: 4px solid var(--danger);">
                        <h4 class="font-bold mb-2">Classic Triad (44%)</h4>
                        <ul class="text-sm space-y-2" style="list-style: none; padding: 0;">
                            <li>• Headache (87%)</li>
                            <li>• Fever (77%)</li>
                            <li>• Neck stiffness (83%)</li>
                            <li>• +/- Altered mental status</li>
                        </ul>
                    </div>
                    <div class="card" style="border-left: 4px solid var(--success);">
                        <h4 class="font-bold mb-2">Empiric Treatment</h4>
                        <ul class="text-sm space-y-2" style="list-style: none; padding: 0;">
                            <li>• Ceftriaxone 2g IV + Vancomycin</li>
                            <li>• Add Ampicillin if >50y or immunocompromised</li>
                            <li>• Dexamethasone 0.15mg/kg before or with antibiotics</li>
                            <li>• Add Acyclovir if encephalitis suspected</li>
                        </ul>
                    </div>
                </div>
                <div class="highlight-box mt-4" style="background: #fef2f2; border-left-color: var(--danger);">
                    <h4 class="font-bold"><i class="fas fa-clock"></i> Time is Brain</h4>
                    <p class="text-sm"><strong>Do NOT delay antibiotics for LP or imaging.</strong> Give empiric
                        antibiotics within 1 hour of arrival. LP and CT can be done after treatment is started.</p>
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

    <!-- Slide 13: Other Secondary Causes -->
    <div class="slide" id="slide13">
        <div class="container">
            <div class="header">
                <h1><i class="fas fa-exclamation-triangle"></i> Other Secondary Causes</h1>
                <p>Don't Miss These</p>
            </div>
            <div class="content">
                <h2 class="section-title">Life-Threatening Secondary Headaches</h2>
                <div class="grid-2">
                    <div class="card">
                        <h4 class="font-bold mb-2" style="color: var(--danger);">Cerebral Venous Thrombosis</h4>
                        <p class="text-sm">Risk: OCP, pregnancy, hypercoagulable states</p>
                        <p class="text-sm">Dx: CT/MR venography | Tx: Anticoagulation</p>
                    </div>
                    <div class="card">
                        <h4 class="font-bold mb-2" style="color: var(--danger);">Giant Cell Arteritis</h4>
                        <p class="text-sm">Age >50, jaw claudication, vision changes, tender temporal artery</p>
                        <p class="text-sm">Dx: ESR/CRP, temporal artery biopsy | Tx: High-dose steroids STAT</p>
                    </div>
                    <div class="card">
                        <h4 class="font-bold mb-2" style="color: var(--danger);">Idiopathic Intracranial HTN</h4>
                        <p class="text-sm">Young obese women, papilledema, visual symptoms</p>
                        <p class="text-sm">Dx: LP with OP >25 cmH2O | Tx: Acetazolamide, weight loss</p>
                    </div>
                    <div class="card">
                        <h4 class="font-bold mb-2" style="color: var(--danger);">Cervical Artery Dissection</h4>
                        <p class="text-sm">Unilateral head/neck pain + Horner syndrome or stroke symptoms</p>
                        <p class="text-sm">Dx: CTA neck | Tx: Anticoagulation or antiplatelet</p>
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

    <!-- Slide 14: Migraine Diagnosis -->
    <div class="slide" id="slide14">
        <div class="container">
            <div class="header">
                <h1><i class="fas fa-head-side-cough"></i> Migraine</h1>
                <p>Diagnosis Criteria (ICHD-3)</p>
            </div>
            <div class="content">
                <h2 class="section-title">Migraine Without Aura Criteria</h2>
                <div class="card mb-4">
                    <p class="text-sm mb-2"><strong>A.</strong> At least 5 attacks fulfilling criteria B-D</p>
                    <p class="text-sm mb-2"><strong>B.</strong> Headache lasting 4-72 hours (untreated)</p>
                    <p class="text-sm mb-2"><strong>C.</strong> At least 2 of the following:</p>
                    <ul class="text-sm" style="margin-left: 1.5rem;">
                        <li>• Unilateral location</li>
                        <li>• Pulsating quality</li>
                        <li>• Moderate to severe intensity</li>
                        <li>• Aggravated by routine physical activity</li>
                    </ul>
                    <p class="text-sm mt-2"><strong>D.</strong> At least 1 of the following during headache:</p>
                    <ul class="text-sm" style="margin-left: 1.5rem;">
                        <li>• Nausea and/or vomiting</li>
                        <li>• Photophobia AND phonophobia</li>
                    </ul>
                </div>
                <div class="highlight-box">
                    <h4 class="font-bold"><i class="fas fa-lightbulb"></i> POUNDing Mnemonic</h4>
                    <p class="text-sm">P-Pulsating | O-One day (4-72h) | U-Unilateral | N-Nausea | D-Disabling. 4/5 =
                        92% likely migraine</p>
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

    <!-- Slide 15: Migraine Treatment -->
    <div class="slide" id="slide15">
        <div class="container">
            <div class="header">
                <h1><i class="fas fa-pills"></i> Migraine Treatment</h1>
                <p>Evidence-Based ED Management</p>
            </div>
            <div class="content">
                <h2 class="section-title">Acute Migraine Therapy</h2>
                <div class="grid-2">
                    <div class="card" style="border-left: 4px solid var(--success);">
                        <h4 class="font-bold mb-2">First-Line: "Migraine Cocktail"</h4>
                        <ul class="text-sm space-y-2" style="list-style: none; padding: 0;">
                            <li>• <strong>Prochlorperazine 10mg IV</strong> (or Metoclopramide)</li>
                            <li>• <strong>Diphenhydramine 25-50mg IV</strong> (prevents akathisia)</li>
                            <li>• <strong>Ketorolac 15-30mg IV</strong></li>
                            <li>• IV Fluids (1L NS) - most patients dehydrated</li>
                        </ul>
                    </div>
                    <div class="card" style="border-left: 4px solid var(--primary);">
                        <h4 class="font-bold mb-2">Second-Line Options</h4>
                        <ul class="text-sm space-y-2" style="list-style: none; padding: 0;">
                            <li>• <strong>Sumatriptan 6mg SC</strong> (if no vascular contraindications)</li>
                            <li>• <strong>Dexamethasone 10mg IV</strong> (reduces recurrence)</li>
                            <li>• <strong>Magnesium 2g IV</strong> (especially with aura)</li>
                            <li>• Valproate 500-1000mg IV</li>
                        </ul>
                    </div>
                </div>
                <div class="highlight-box warning mt-4">
                    <h4 class="font-bold"><i class="fas fa-ban"></i> Avoid in ED</h4>
                    <p class="text-sm">• Opioids - not first-line for migraine, increase recurrence • Butalbital
                        combinations • Triptans if cardiovascular disease, uncontrolled HTN, hemiplegic migraine</p>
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

    <!-- Slide 16: Tension-Type Headache -->
    <div class="slide" id="slide16">
        <div class="container">
            <div class="header">
                <h1><i class="fas fa-head-side-mask"></i> Tension-Type Headache</h1>
                <p>Most Common Primary Headache</p>
            </div>
            <div class="content">
                <h2 class="section-title">Recognition and Management</h2>
                <div class="grid-2">
                    <div class="card">
                        <h4 class="font-bold mb-2">Characteristics</h4>
                        <ul class="text-sm space-y-2" style="list-style: none; padding: 0;">
                            <li>• Bilateral, band-like pressure</li>
                            <li>• Mild to moderate intensity</li>
                            <li>• NOT aggravated by physical activity</li>
                            <li>• NO nausea/vomiting</li>
                            <li>• Duration: 30 min to 7 days</li>
                        </ul>
                    </div>
                    <div class="card">
                        <h4 class="font-bold mb-2">Treatment</h4>
                        <ul class="text-sm space-y-2" style="list-style: none; padding: 0;">
                            <li>• Simple analgesics: NSAIDs, acetaminophen</li>
                            <li>• Reassurance and education</li>
                            <li>• Stress management referral</li>
                            <li>• Avoid medication overuse (>15 days/month)</li>
                        </ul>
                    </div>
                </div>
                <div class="highlight-box mt-4">
                    <h4 class="font-bold"><i class="fas fa-info-circle"></i> Key Differentiator</h4>
                    <p class="text-sm">Unlike migraine, tension headache is typically bilateral, non-pulsating, and NOT
                        worsened by routine activities. No nausea/vomiting or significant photophobia/phonophobia.</p>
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

    <!-- Slide 17: Cluster Headache -->
    <div class="slide" id="slide17">
        <div class="container">
            <div class="header">
                <h1><i class="fas fa-bolt"></i> Cluster Headache</h1>
                <p>The "Suicide Headache"</p>
            </div>
            <div class="content">
                <h2 class="section-title">Trigeminal Autonomic Cephalalgias</h2>
                <div class="grid-2">
                    <div class="card" style="border-left: 4px solid var(--danger);">
                        <h4 class="font-bold mb-2">Classic Features</h4>
                        <ul class="text-sm space-y-2" style="list-style: none; padding: 0;">
                            <li>• Severe unilateral orbital/periorbital pain</li>
                            <li>• Duration: 15-180 minutes</li>
                            <li>• Frequency: Up to 8 attacks/day</li>
                            <li>• Circadian pattern (often at night)</li>
                            <li>• Patient is restless, pacing (not still like migraine)</li>
                        </ul>
                    </div>
                    <div class="card" style="border-left: 4px solid var(--success);">
                        <h4 class="font-bold mb-2">Autonomic Features (ipsilateral)</h4>
                        <ul class="text-sm space-y-2" style="list-style: none; padding: 0;">
                            <li>• Lacrimation (tearing)</li>
                            <li>• Conjunctival injection</li>
                            <li>• Nasal congestion or rhinorrhea</li>
                            <li>• Ptosis or miosis</li>
                            <li>• Forehead/facial sweating</li>
                        </ul>
                    </div>
                </div>
                <div class="highlight-box success mt-4">
                    <h4 class="font-bold"><i class="fas fa-check-circle"></i> Treatment</h4>
                    <p class="text-sm"><strong>Abortive:</strong> High-flow O2 (12-15 L/min via non-rebreather x 15 min)
                        = first-line (70% response) | Sumatriptan 6mg SC</p>
                    <p class="text-sm mt-2"><strong>Preventive:</strong> Verapamil (most common), Prednisone bridge,
                        refer to neurology</p>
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

    <!-- Slide 18: Special Populations -->
    <div class="slide" id="slide18">
        <div class="container">
            <div class="header">
                <h1><i class="fas fa-users"></i> Special Populations</h1>
                <p>High-Risk Groups</p>
            </div>
            <div class="content">
                <h2 class="section-title">Modified Approach Required</h2>
                <div class="grid-2">
                    <div class="card">
                        <h4 class="font-bold mb-2" style="color: var(--primary);"><i class="fas fa-baby"></i>
                            Pregnant/Postpartum</h4>
                        <ul class="text-sm space-y-2" style="list-style: none; padding: 0;">
                            <li>• Pre-eclampsia/eclampsia if >20 weeks</li>
                            <li>• Cerebral venous thrombosis (hypercoagulable)</li>
                            <li>• Pituitary apoplexy</li>
                            <li>• RCVS (Reversible cerebral vasoconstriction)</li>
                            <li>• <strong>Rx:</strong> Acetaminophen safe; avoid NSAIDs 3rd trimester</li>
                        </ul>
                    </div>
                    <div class="card">
                        <h4 class="font-bold mb-2" style="color: var(--primary);"><i class="fas fa-user-clock"></i>
                            Elderly (>50)</h4>
                        <ul class="text-sm space-y-2" style="list-style: none; padding: 0;">
                            <li>• Giant cell arteritis (check ESR/CRP)</li>
                            <li>• Subdural hematoma (even minor trauma)</li>
                            <li>• Mass lesion more common</li>
                            <li>• Medication side effects</li>
                            <li>• <strong>Lower threshold for imaging</strong></li>
                        </ul>
                    </div>
                    <div class="card">
                        <h4 class="font-bold mb-2" style="color: var(--primary);"><i class="fas fa-shield-virus"></i>
                            Immunocompromised</h4>
                        <ul class="text-sm space-y-2" style="list-style: none; padding: 0;">
                            <li>• Opportunistic CNS infections</li>
                            <li>• Cryptococcal meningitis</li>
                            <li>• CNS lymphoma, toxoplasmosis</li>
                            <li>• Lower threshold for LP and imaging</li>
                        </ul>
                    </div>
                    <div class="card">
                        <h4 class="font-bold mb-2" style="color: var(--primary);"><i class="fas fa-child"></i> Pediatric
                        </h4>
                        <ul class="text-sm space-y-2" style="list-style: none; padding: 0;">
                            <li>• Migraines often bilateral in children</li>
                            <li>• VP shunt malfunction</li>
                            <li>• Brain tumors more common in posterior fossa</li>
                            <li>• Consider abuse (subdural hematoma)</li>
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

    <!-- Slide 19: Disposition -->
    <div class="slide" id="slide19">
        <div class="container">
            <div class="header">
                <h1><i class="fas fa-door-open"></i> Disposition</h1>
                <p>Admit vs Discharge</p>
            </div>
            <div class="content">
                <h2 class="section-title">Decision Making</h2>
                <div class="grid-2">
                    <div class="card" style="border-left: 4px solid var(--danger);">
                        <h4 class="font-bold mb-2">Admit / Consult</h4>
                        <ul class="text-sm space-y-2" style="list-style: none; padding: 0;">
                            <li>• Any secondary headache identified</li>
                            <li>• Abnormal neuroimaging</li>
                            <li>• Intractable pain despite treatment</li>
                            <li>• Unable to tolerate PO</li>
                            <li>• Status migrainosus (>72 hours)</li>
                            <li>• Unreliable patient/follow-up</li>
                        </ul>
                    </div>
                    <div class="card" style="border-left: 4px solid var(--success);">
                        <h4 class="font-bold mb-2">Safe for Discharge</h4>
                        <ul class="text-sm space-y-2" style="list-style: none; padding: 0;">
                            <li>• Known primary headache pattern</li>
                            <li>• Pain adequately controlled</li>
                            <li>• Normal neurological exam</li>
                            <li>• No red flags present</li>
                            <li>• Reliable follow-up ensured</li>
                        </ul>
                    </div>
                </div>
                <div class="highlight-box mt-4">
                    <h4 class="font-bold"><i class="fas fa-file-medical"></i> Discharge Instructions</h4>
                    <p class="text-sm">Return precautions: Fever, worst headache, confusion, weakness, vision changes,
                        stiff neck. Provide rescue medications. Ensure neurology f/u for new diagnosis or frequent
                        migraines.</p>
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

    <!-- Slide 20: Summary -->
    <div class="slide" id="slide20">
        <div class="container">
            <div class="header">
                <h1><i class="fas fa-clipboard-check"></i> Summary</h1>
                <p>Key Takeaways</p>
            </div>
            <div class="content">
                <h2 class="section-title">Headache Pearls</h2>
                <div class="grid-2">
                    <div class="card" style="border-left: 4px solid var(--success);">
                        <h4 class="font-bold mb-2"><i class="fas fa-check-circle"></i> Core Principles</h4>
                        <ul class="text-sm space-y-2" style="list-style: none; padding: 0;">
                            <li>✓ Use SNOOP4 to identify red flags</li>
                            <li>✓ Thunderclap = SAH until proven otherwise</li>
                            <li>✓ Early CT is highly sensitive for SAH, but later presentations may still need LP or CTA</li>
                            <li>✓ Don't delay abx for meningitis workup</li>
                            <li>✓ Migraine cocktail is first-line treatment</li>
                        </ul>
                    </div>
                    <div class="card" style="border-left: 4px solid var(--primary);">
                        <h4 class="font-bold mb-2"><i class="fas fa-exclamation-triangle"></i> Never Forget</h4>
                        <ul class="text-sm space-y-2" style="list-style: none; padding: 0;">
                            <li>💎 Speed of onset matters more than severity</li>
                            <li>💎 New headache >50 = low threshold imaging</li>
                            <li>💎 GCA: Start steroids before biopsy</li>
                            <li>💎 Cluster: High-flow O2 is first-line</li>
                            <li>💎 Add dexamethasone to reduce migraine recurrence</li>
                        </ul>
                    </div>
                </div>
                <div class="highlight-box success mt-4">
                    <h4 class="font-bold"><i class="fas fa-trophy"></i> Ready for Quiz!</h4>
                    <p class="text-sm">You've completed the learning content. Now test your knowledge with 5 clinical
                        MCQs.</p>
                </div>
                <div class="nav-buttons">
                    <button class="btn btn-secondary" data-on-click="prevSlide()"><i class="fas fa-arrow-left"></i>
                        Previous</button>
                    <button class="btn btn-primary" data-on-click="nextSlide()"><i class="fas fa-question-circle"></i> Start
                        Quiz</button>
                </div>
            </div>
        </div>
    </div>

    <!-- Slide 21: MCQ Question 1 -->
    <div class="slide" id="slide21">
        <div class="container">
            <div class="header">
                <h1>Knowledge Assessment</h1>
                <p>Test Your Understanding - Question 1</p>
            </div>
            <div class="content">
                <h2 class="section-title">Question 1: Thunderclap Headache</h2>
                <div class="quiz-container">
                    <div class="question-box">
                        <div class="quiz-icon">
                            <i class="fas fa-bolt"></i>
                        </div>
                        <h3>A 45-year-old woman presents with sudden onset severe headache that reached maximum
                            intensity within 30 seconds. She describes it as the "worst headache of my life." Vital
                            signs are normal and neurological exam is unremarkable. What is the most appropriate next
                            step?</h3>
                    </div>
                    <div class="quiz-options">
                        <div class="quiz-option" data-on-click="selectQuizAnswer(this, 0, 1)">
                            <div class="option-letter">A</div>
                            <div class="option-text">Administer migraine cocktail and reassess</div>
                        </div>
                        <div class="quiz-option" data-on-click="selectQuizAnswer(this, 1, 1)">
                            <div class="option-letter">B</div>
                            <div class="option-text">Non-contrast CT head</div>
                        </div>
                        <div class="quiz-option" data-on-click="selectQuizAnswer(this, 2, 1)">
                            <div class="option-letter">C</div>
                            <div class="option-text">MRI brain with contrast</div>
                        </div>
                        <div class="quiz-option" data-on-click="selectQuizAnswer(this, 3, 1)">
                            <div class="option-letter">D</div>
                            <div class="option-text">Lumbar puncture</div>
                        </div>
                    </div>
                    <div id="quizExplanation1" class="quiz-explanation" style="display: none;">
                        <div class="explanation-content">
                            <h4><i class="fas fa-check-circle"></i> Correct Answer: B</h4>
                            <p>Thunderclap headache requires immediate non-contrast CT to assess for SAH. The sudden
                                onset is the key feature, not just the severity. If CT is negative but suspicion
                                remains, LP or CTA should be considered based on timing and clinical context.</p>
                        </div>
                    </div>
                    <div class="nav-buttons">
                        <button class="btn btn-secondary" data-on-click="prevSlide()"><i class="fas fa-arrow-left"></i>
                            Previous</button>
                        <button id="nextBtn1" class="btn" data-on-click="showSlide(22)" style="display: none;">Next Question
                            <i class="fas fa-arrow-right"></i></button>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Slide 22: MCQ Question 2 -->
    <div class="slide" id="slide22">
        <div class="container">
            <div class="header">
                <h1>Knowledge Assessment</h1>
                <p>Test Your Understanding - Question 2</p>
            </div>
            <div class="content">
                <h2 class="section-title">Question 2: Migraine Treatment</h2>
                <div class="quiz-container">
                    <div class="question-box">
                        <div class="quiz-icon">
                            <i class="fas fa-pills"></i>
                        </div>
                        <h3>A 28-year-old woman with known migraines presents with a typical attack: unilateral
                            throbbing headache with nausea and photophobia. She has no cardiac history. What is the most
                            appropriate first-line ED treatment?</h3>
                    </div>
                    <div class="quiz-options">
                        <div class="quiz-option" data-on-click="selectQuizAnswer(this, 0, 2)">
                            <div class="option-letter">A</div>
                            <div class="option-text">Morphine 4mg IV</div>
                        </div>
                        <div class="quiz-option" data-on-click="selectQuizAnswer(this, 1, 2)">
                            <div class="option-letter">B</div>
                            <div class="option-text">Prochlorperazine 10mg IV + Diphenhydramine + Ketorolac</div>
                        </div>
                        <div class="quiz-option" data-on-click="selectQuizAnswer(this, 2, 2)">
                            <div class="option-letter">C</div>
                            <div class="option-text">Sumatriptan 6mg SC only</div>
                        </div>
                        <div class="quiz-option" data-on-click="selectQuizAnswer(this, 3, 2)">
                            <div class="option-letter">D</div>
                            <div class="option-text">Acetaminophen 1g PO</div>
                        </div>
                    </div>
                    <div id="quizExplanation2" class="quiz-explanation" style="display: none;">
                        <div class="explanation-content">
                            <h4><i class="fas fa-check-circle"></i> Correct Answer: B</h4>
                            <p>The "migraine cocktail" (antiemetic + antihistamine + NSAID) is first-line ED treatment.
                                Prochlorperazine is highly effective; diphenhydramine prevents akathisia; ketorolac
                                provides analgesia. Opioids are NOT first-line for migraine and increase recurrence.</p>
                        </div>
                    </div>
                    <div class="nav-buttons">
                        <button class="btn btn-secondary" data-on-click="prevSlide()"><i class="fas fa-arrow-left"></i>
                            Previous</button>
                        <button id="nextBtn2" class="btn" data-on-click="showSlide(23)" style="display: none;">Next Question
                            <i class="fas fa-arrow-right"></i></button>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Slide 23: MCQ Question 3 -->
    <div class="slide" id="slide23">
        <div class="container">
            <div class="header">
                <h1>Knowledge Assessment</h1>
                <p>Test Your Understanding - Question 3</p>
            </div>
            <div class="content">
                <h2 class="section-title">Question 3: Red Flags</h2>
                <div class="quiz-container">
                    <div class="question-box">
                        <div class="quiz-icon">
                            <i class="fas fa-exclamation-triangle"></i>
                        </div>
                        <h3>A 68-year-old woman presents with new-onset headache over the past 2 weeks. She also reports
                            jaw pain when chewing and fatigue. Which test should be ordered immediately?</h3>
                    </div>
                    <div class="quiz-options">
                        <div class="quiz-option" data-on-click="selectQuizAnswer(this, 0, 3)">
                            <div class="option-letter">A</div>
                            <div class="option-text">CT head without contrast</div>
                        </div>
                        <div class="quiz-option" data-on-click="selectQuizAnswer(this, 1, 3)">
                            <div class="option-letter">B</div>
                            <div class="option-text">Lumbar puncture</div>
                        </div>
                        <div class="quiz-option" data-on-click="selectQuizAnswer(this, 2, 3)">
                            <div class="option-letter">C</div>
                            <div class="option-text">ESR and CRP</div>
                        </div>
                        <div class="quiz-option" data-on-click="selectQuizAnswer(this, 3, 3)">
                            <div class="option-letter">D</div>
                            <div class="option-text">MRI brain</div>
                        </div>
                    </div>
                    <div id="quizExplanation3" class="quiz-explanation" style="display: none;">
                        <div class="explanation-content">
                            <h4><i class="fas fa-check-circle"></i> Correct Answer: C</h4>
                            <p>This presentation (new headache >50, jaw claudication, fatigue) is classic for Giant Cell
                                Arteritis (GCA). ESR/CRP should be ordered immediately. If clinical suspicion is high,
                                start high-dose steroids BEFORE temporal artery biopsy to prevent irreversible vision
                                loss.</p>
                        </div>
                    </div>
                    <div class="nav-buttons">
                        <button class="btn btn-secondary" data-on-click="prevSlide()"><i class="fas fa-arrow-left"></i>
                            Previous</button>
                        <button id="nextBtn3" class="btn" data-on-click="showSlide(24)" style="display: none;">Next Question
                            <i class="fas fa-arrow-right"></i></button>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Slide 24: MCQ Question 4 -->
    <div class="slide" id="slide24">
        <div class="container">
            <div class="header">
                <h1>Knowledge Assessment</h1>
                <p>Test Your Understanding - Question 4</p>
            </div>
            <div class="content">
                <h2 class="section-title">Question 4: Cluster Headache</h2>
                <div class="quiz-container">
                    <div class="question-box">
                        <div class="quiz-icon">
                            <i class="fas fa-stopwatch"></i>
                        </div>
                        <h3>A 35-year-old man presents with severe right-sided orbital pain that started 45 minutes ago.
                            He is pacing the room and has right-sided tearing and nasal congestion. He reports similar
                            episodes occurring nightly for the past week. What is the best first-line abortive
                            treatment?</h3>
                    </div>
                    <div class="quiz-options">
                        <div class="quiz-option" data-on-click="selectQuizAnswer(this, 0, 4)">
                            <div class="option-letter">A</div>
                            <div class="option-text">Prochlorperazine 10mg IV</div>
                        </div>
                        <div class="quiz-option" data-on-click="selectQuizAnswer(this, 1, 4)">
                            <div class="option-letter">B</div>
                            <div class="option-text">High-flow oxygen 12-15 L/min via non-rebreather</div>
                        </div>
                        <div class="quiz-option" data-on-click="selectQuizAnswer(this, 2, 4)">
                            <div class="option-letter">C</div>
                            <div class="option-text">Verapamil 240mg PO</div>
                        </div>
                        <div class="quiz-option" data-on-click="selectQuizAnswer(this, 3, 4)">
                            <div class="option-letter">D</div>
                            <div class="option-text">Morphine 4mg IV</div>
                        </div>
                    </div>
                    <div id="quizExplanation4" class="quiz-explanation" style="display: none;">
                        <div class="explanation-content">
                            <h4><i class="fas fa-check-circle"></i> Correct Answer: B</h4>
                            <p>High-flow oxygen (12-15 L/min via non-rebreather for 15 minutes) is first-line abortive
                                treatment for cluster headache with ~70% response rate. Sumatriptan 6mg SC is
                                second-line (if no contraindications). Verapamil is for prevention. Note the autonomic
                                features and restlessness - classic for cluster.</p>
                        </div>
                    </div>
                    <div class="nav-buttons">
                        <button class="btn btn-secondary" data-on-click="prevSlide()"><i class="fas fa-arrow-left"></i>
                            Previous</button>
                        <button id="nextBtn4" class="btn" data-on-click="showSlide(25)" style="display: none;">Next Question
                            <i class="fas fa-arrow-right"></i></button>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Slide 25: MCQ Question 5 -->
    <div class="slide" id="slide25">
        <div class="container">
            <div class="header">
                <h1>Knowledge Assessment</h1>
                <p>Test Your Understanding - Question 5</p>
            </div>
            <div class="content">
                <h2 class="section-title">Question 5: Meningitis</h2>
                <div class="quiz-container">
                    <div class="question-box">
                        <div class="quiz-icon">
                            <i class="fas fa-virus"></i>
                        </div>
                        <h3>A 55-year-old man presents with fever, severe headache, and confusion. His CT head is
                            normal. You suspect bacterial meningitis. What is the most appropriate next step?</h3>
                    </div>
                    <div class="quiz-options">
                        <div class="quiz-option" data-on-click="selectQuizAnswer(this, 0, 5)">
                            <div class="option-letter">A</div>
                            <div class="option-text">Perform LP immediately, then start antibiotics after results</div>
                        </div>
                        <div class="quiz-option" data-on-click="selectQuizAnswer(this, 1, 5)">
                            <div class="option-letter">B</div>
                            <div class="option-text">Start empiric antibiotics and dexamethasone, then perform LP</div>
                        </div>
                        <div class="quiz-option" data-on-click="selectQuizAnswer(this, 2, 5)">
                            <div class="option-letter">C</div>
                            <div class="option-text">Order MRI brain before proceeding</div>
                        </div>
                        <div class="quiz-option" data-on-click="selectQuizAnswer(this, 3, 5)">
                            <div class="option-letter">D</div>
                            <div class="option-text">Admit for observation and start antibiotics in 2 hours</div>
                        </div>
                    </div>
                    <div id="quizExplanation5" class="quiz-explanation" style="display: none;">
                        <div class="explanation-content">
                            <h4><i class="fas fa-check-circle"></i> Correct Answer: B</h4>
                            <p>Do NOT delay antibiotics for LP or imaging in suspected meningitis. Start empiric
                                antibiotics (Ceftriaxone + Vancomycin + Ampicillin if >50) AND dexamethasone
                                immediately. LP can be done after treatment is initiated - antibiotics don't
                                significantly affect CSF findings for several hours.</p>
                        </div>
                    </div>
                    <div class="nav-buttons">
                        <button class="btn btn-secondary" data-on-click="prevSlide()"><i class="fas fa-arrow-left"></i>
                            Previous</button>
                        <button id="nextBtn5" class="btn" data-on-click="showSlide(26)" style="display: none;">View Summary <i
                                class="fas fa-arrow-right"></i></button>
                    </div>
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
                <p>Headache Management - References & Final Assessment</p>
            </div>
            <div class="content">
                <h2 class="section-title">Key Guidelines and Studies</h2>
                <div class="grid grid-cols-2 gap-6 mb-8">
                    <div class="bg-blue-50 p-4 rounded-lg">
                        <h4 class="font-bold text-blue-800">IHS Classification (ICHD-3)</h4>
                        <ul class="space-y-1 text-sm">
                            <li>• Primary vs Secondary Headaches</li>
                            <li>• Diagnostic Criteria</li>
                            <li>• Red Flag Screening (SNOOP10)</li>
                        </ul>
                    </div>
                    <div class="bg-green-50 p-4 rounded-lg">
                        <h4 class="font-bold text-green-800">ACEP Clinical Policy</h4>
                        <ul class="space-y-1 text-sm">
                            <li>• Neuroimaging Guidelines</li>
                            <li>• "Cocktail" Management</li>
                            <li>• LOBF (Loss of Brain Function) Rules</li>
                        </ul>
                    </div>
                </div>

                <div class="text-center">
                    <div class="bg-green-50 p-8 rounded-lg mb-6">
                        <i class="fas fa-trophy text-6xl text-green-600 mb-4"></i>
                        <h2 class="text-2xl font-bold text-green-800 mb-2">Congratulations!</h2>
                        <p class="text-lg text-green-700">You have successfully completed the Headache Management in the
                            ED course.</p>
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
                                <td style="padding:0.75rem; border-bottom:1px solid #e5e7eb; width:34%;"><strong>Thunderclap onset</strong></td>
                                <td style="padding:0.75rem; border-bottom:1px solid #e5e7eb;">Treat as subarachnoid hemorrhage until ruled out</td>
                            </tr>
                            <tr>
                                <td style="padding:0.75rem; border-bottom:1px solid #e5e7eb; width:34%;"><strong>Fever, neck stiffness, or immunocompromise</strong></td>
                                <td style="padding:0.75rem; border-bottom:1px solid #e5e7eb;">Cover meningitis/encephalitis early while workup continues</td>
                            </tr>
                            <tr>
                                <td style="padding:0.75rem; border-bottom:1px solid #e5e7eb; width:34%;"><strong>Primary headache pattern with no red flags</strong></td>
                                <td style="padding:0.75rem; border-bottom:1px solid #e5e7eb;">Treat symptomatically and discharge with clear precautions</td>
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

    <!-- FAB Navigation -->



    <script nonce="<?php echo $cspNonce; ?>">
        let currentSlide = 1;
        const totalSlides = 26;

        function showSlide(n) {
            const slides = document.querySelectorAll('.slide');
            if (n < 1) n = 1;
            if (n > slides.length) n = slides.length;

            slides.forEach(slide => {
                slide.classList.remove('active');
            });

            slides[n - 1].classList.add('active');

            currentSlide = n;

            // Update progress bar
            const progress = ((n - 1) / (slides.length - 1)) * 100;
            document.getElementById('progress-fill').style.width = `${progress}%`;

            // Scroll to top
            window.scrollTo({ top: 0, behavior: 'smooth' });
        }

        function nextSlide() {
            showSlide(currentSlide + 1);
        }

        function prevSlide() {
            showSlide(currentSlide - 1);
        }

        function selectQuizAnswer(element, selectedIndex, questionNumber) {
            const correctAnswers = [1, 1, 2, 1, 1]; // Correct indices (0-based) for Q1-Q5: B, B, C, B, B
            const correctIndex = correctAnswers[questionNumber - 1];
            const options = element.parentNode.querySelectorAll('.quiz-option');
            const explanationDiv = document.getElementById(`quizExplanation${questionNumber}`);
            const nextBtn = document.getElementById(`nextBtn${questionNumber}`);
            const isCorrect = selectedIndex === correctIndex;

            // Check if already answered
            if (element.parentNode.querySelector('.correct') || element.parentNode.querySelector('.incorrect')) {
                return;
            }

            // Disable all options
            options.forEach(opt => {
                opt.style.cursor = 'default';
                opt.style.pointerEvents = 'none';
                opt.classList.add('disabled');
            });

            // Mark selected answer
            if (isCorrect) {
                element.classList.add('correct');
                element.innerHTML += '<i class="fas fa-check-circle float-right text-green-600 mt-1"></i>';
            } else {
                element.classList.add('incorrect');
                element.innerHTML += '<i class="fas fa-times-circle float-right text-red-600 mt-1"></i>';
                // Highlight correct answer
                const correctOption = options[correctIndex];
                correctOption.classList.add('correct');
                correctOption.innerHTML += '<i class="fas fa-check-circle float-right text-green-600 mt-1"></i>';
            }

            // Show explanation
            if (explanationDiv) {
                explanationDiv.style.display = 'block';
                // Scroll to explanation
                explanationDiv.scrollIntoView({ behavior: 'smooth', block: 'nearest' });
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
            alert('© 2026 Emergency Medicine Education Platform\n\nAll content is for educational purposes only and is not intended as medical advice.\n\nCreated by AAliMD 🇸🇦\n\nReferences and guidelines cited are current as of 2026.');
        }

        function handleCourseCompletion() {
            window.markCourseAsCompleted(CURRENT_COURSE_ID, CSRF_TOKEN);
        }

        function showSuccessMessage() {
            const btn = document.querySelector('.complete-btn');
            const originalText = btn.innerHTML;

            btn.innerHTML = '<i class="fas fa-check-double"></i> Completed!';
            btn.style.background = 'linear-gradient(135deg, #059669, #047857)';
            btn.disabled = true;

            // Confetti effect (optional simplified version)
            const duration = 3000;
            const end = Date.now() + duration;

            // Redirect to courses page after delay
            setTimeout(() => {
                window.location.href = '../../student/courses.php';
            }, 2000);
        }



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

            // Keyboard navigation
            document.addEventListener('keydown', function (e) {
                if (['INPUT', 'TEXTAREA'].includes(e.target.tagName)) return;

                switch (e.key) {
                    case 'ArrowRight':
                    case 'ArrowDown':
                        e.preventDefault();
                        if (currentSlide < totalSlides) nextSlide();
                        break;
                    case 'ArrowLeft':
                    case 'ArrowUp':
                        e.preventDefault();
                        if (currentSlide > 1) prevSlide();
                        break;
                    case 'Home':
                        e.preventDefault();
                        showSlide(1);
                        break;
                    case 'End':
                        e.preventDefault();
                        showSlide(totalSlides);
                        break;
                }
            });
        });
    </script>
</body>

</html>
