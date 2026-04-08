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
$courseTitle = 'Hemoptysis in the Emergency Department';
$courseSubtitle = 'Evidence-Based Evaluation and Management';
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
            background: linear-gradient(135deg, #334155, #1e293b) !important;
            border-color: #475569 !important;
            color: #f8fafc !important;
        }

        .dark-mode .icon-card p,
        .dark-mode .icon-card h3,
        .dark-mode .icon-card span {
            color: #f8fafc !important;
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
        .dark-mode .highlight-box strong,
        .dark-mode .highlight-box div {
            color: #f8fafc !important;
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

        .dark-mode .highlight-box {
            background: #334155 !important;
            border-left-color: #f87171 !important;
            color: #f8fafc !important;
        }

        .dark-mode .highlight-box.warning {
            background: #334155 !important;
            border-left-color: #f59e0b !important;
        }

        .dark-mode .highlight-box.success {
            background: #334155 !important;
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

        .quiz-explanation {
            margin-top: 1.5rem;
            padding: 1.5rem;
            background: linear-gradient(135deg, #f9fafb, rgba(56, 189, 248, 0.03));
            border-radius: 12px;
            border-left: 5px solid var(--primary);
            box-shadow: 0 4px 12px rgba(56, 189, 248, 0.1);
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
                <h1><i class="fas fa-lungs"></i> <?php echo htmlspecialchars($courseTitle); ?></h1>
                <p><?php echo htmlspecialchars($courseSubtitle); ?> | <?php echo $courseYear; ?> Edition</p>
            </div>
            <div class="content">
                <h2 class="section-title">Clinical Challenge</h2>
                <p style="font-size: 1rem; color: var(--gray-700); line-height: 1.6; margin-bottom: 1rem;">
                    Hemoptysis ranges from blood-tinged sputum to life-threatening massive hemorrhage. The key is rapid
                    assessment of severity, identification of the source, and appropriate stabilization.
                </p>
                <div class="grid-2">
                    <div class="icon-card">
                        <i class="fas fa-exclamation-triangle"></i>
                        <h3 class="font-bold mb-2">Massive Hemoptysis</h3>
                        <p class="text-sm">Life-threatening emergency requiring immediate intervention</p>
                    </div>
                    <div class="icon-card">
                        <i class="fas fa-search"></i>
                        <h3 class="font-bold mb-2">Systematic Approach</h3>
                        <p class="text-sm">Identify source and underlying etiology</p>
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
                            <li>✓ Define and classify hemoptysis severity</li>
                            <li>✓ Identify life-threatening causes</li>
                            <li>✓ Understand pulmonary vascular anatomy</li>
                            <li>✓ Know indications for imaging and bronchoscopy</li>
                        </ul>
                    </div>
                    <div class="card">
                        <h3 class="font-bold mb-2" style="color: var(--success);"><i class="fas fa-stethoscope"></i>
                            Skills</h3>
                        <ul style="list-style: none; padding: 0;" class="space-y-2 text-sm">
                            <li>✓ Perform focused hemoptysis assessment</li>
                            <li>✓ Differentiate hemoptysis from hematemesis</li>
                            <li>✓ Manage massive hemoptysis emergently</li>
                            <li>✓ Initiate appropriate consultations</li>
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

    <!-- Slide 3: Definition -->
    <div class="slide" id="slide3">
        <div class="container">
            <div class="header">
                <h1><i class="fas fa-book-medical"></i> Definition & Classification</h1>
                <p>Understanding Hemoptysis Severity</p>
            </div>
            <div class="content">
                <h2 class="section-title">What is Hemoptysis?</h2>
                <p class="text-sm mb-4">Expectoration of blood originating from the lower respiratory tract (below the
                    glottis). Source is typically bronchial arteries (90%) or pulmonary arteries (5%).</p>
                <div class="grid-3">
                    <div class="card" style="text-align: center; border-left: 4px solid var(--success);">
                        <div style="font-size: 1.5rem; font-weight: 800; color: var(--success);">Mild</div>
                        <p class="text-sm">&lt;20 mL/24h</p>
                        <p class="text-sm">Blood-streaked sputum</p>
                    </div>
                    <div class="card" style="text-align: center; border-left: 4px solid var(--warning);">
                        <div style="font-size: 1.5rem; font-weight: 800; color: var(--warning);">Moderate</div>
                        <p class="text-sm">20-200 mL/24h</p>
                        <p class="text-sm">Frank blood</p>
                    </div>
                    <div class="card" style="text-align: center; border-left: 4px solid var(--danger);">
                        <div style="font-size: 1.5rem; font-weight: 800; color: var(--danger);">Massive</div>
                        <p class="text-sm">&gt;200-600 mL/24h</p>
                        <p class="text-sm">Life-threatening</p>
                    </div>
                </div>
                <div class="highlight-box mt-4">
                    <h4 class="font-bold"><i class="fas fa-lightbulb"></i> Key Insight</h4>
                    <p class="text-sm">Death from massive hemoptysis is usually due to asphyxiation (airway flooding),
                        not exsanguination. The anatomic dead space is only ~150 mL.</p>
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

    <!-- Slide 4: Anatomy -->
    <div class="slide" id="slide4">
        <div class="container">
            <div class="header">
                <h1><i class="fas fa-lungs"></i> Pulmonary Vascular Anatomy</h1>
                <p>Understanding the Source</p>
            </div>
            <div class="content">
                <h2 class="section-title">Dual Blood Supply</h2>
                <div class="grid-2">
                    <div class="card" style="border-left: 4px solid var(--danger);">
                        <h3 class="font-bold mb-2" style="color: var(--danger);">Bronchial Arteries (90%)</h3>
                        <ul class="text-sm space-y-2" style="list-style: none; padding: 0;">
                            <li>• Arise from thoracic aorta</li>
                            <li>• High-pressure system (systemic)</li>
                            <li>• Supply airways, pleura, lymph nodes</li>
                            <li>• Hypertrophy in chronic inflammation</li>
                            <li>• <strong>Target of embolization</strong></li>
                        </ul>
                    </div>
                    <div class="card" style="border-left: 4px solid var(--secondary);">
                        <h3 class="font-bold mb-2" style="color: var(--secondary);">Pulmonary Arteries (5%)</h3>
                        <ul class="text-sm space-y-2" style="list-style: none; padding: 0;">
                            <li>• Low-pressure system</li>
                            <li>• Supply alveoli for gas exchange</li>
                            <li>• Bleeding source in: PE, PAH, PA aneurysm</li>
                            <li>• Swan-Ganz catheter injury</li>
                            <li>• Rasmussen aneurysm (TB)</li>
                        </ul>
                    </div>
                </div>
                <div class="highlight-box warning mt-4">
                    <h4 class="font-bold"><i class="fas fa-exclamation-triangle"></i> Clinical Pearl</h4>
                    <p class="text-sm">Bronchial artery bleeding is typically more massive because these vessels are
                        under systemic (not pulmonary) pressure.</p>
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

    <!-- Slide 5: Etiology -->
    <div class="slide" id="slide5">
        <div class="container">
            <div class="header">
                <h1><i class="fas fa-search-plus"></i> Common Etiologies</h1>
                <p>What Causes Hemoptysis?</p>
            </div>
            <div class="content">
                <h2 class="section-title">Causes by Category</h2>
                <div class="grid-2">
                    <div class="card">
                        <h4 class="font-bold mb-2" style="color: var(--primary);">Infectious (Most Common)</h4>
                        <ul class="text-sm space-y-2" style="list-style: none; padding: 0;">
                            <li>• Bronchitis (acute/chronic) - #1 cause</li>
                            <li>• Pneumonia</li>
                            <li>• Tuberculosis</li>
                            <li>• Lung abscess</li>
                            <li>• Aspergilloma (mycetoma)</li>
                        </ul>
                    </div>
                    <div class="card">
                        <h4 class="font-bold mb-2" style="color: var(--danger);">Malignancy</h4>
                        <ul class="text-sm space-y-2" style="list-style: none; padding: 0;">
                            <li>• Bronchogenic carcinoma</li>
                            <li>• Bronchial carcinoid</li>
                            <li>• Metastatic disease</li>
                            <li>• <strong>Higher risk: smokers, age >40</strong></li>
                        </ul>
                    </div>
                    <div class="card">
                        <h4 class="font-bold mb-2" style="color: var(--warning);">Cardiovascular</h4>
                        <ul class="text-sm space-y-2" style="list-style: none; padding: 0;">
                            <li>• Pulmonary embolism</li>
                            <li>• Mitral stenosis</li>
                            <li>• Pulmonary edema (CHF)</li>
                            <li>• AV malformations</li>
                        </ul>
                    </div>
                    <div class="card">
                        <h4 class="font-bold mb-2" style="color: var(--secondary);">Other</h4>
                        <ul class="text-sm space-y-2" style="list-style: none; padding: 0;">
                            <li>• Bronchiectasis</li>
                            <li>• Trauma/contusion</li>
                            <li>• Coagulopathy/anticoagulation</li>
                            <li>• Vasculitis (GPA, Goodpasture)</li>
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

    <!-- Slide 6: Hemoptysis vs Hematemesis -->
    <div class="slide" id="slide6">
        <div class="container">
            <div class="header">
                <h1><i class="fas fa-not-equal"></i> Hemoptysis vs Hematemesis</h1>
                <p>Critical Differentiation</p>
            </div>
            <div class="content">
                <h2 class="section-title">Key Distinguishing Features</h2>
                <div class="grid-2">
                    <div class="card" style="border-left: 4px solid var(--primary);">
                        <h4 class="font-bold mb-2" style="color: var(--primary);">Hemoptysis (Pulmonary)</h4>
                        <ul class="text-sm space-y-2" style="list-style: none; padding: 0;">
                            <li>• Bright red, frothy blood</li>
                            <li>• Preceded by cough</li>
                            <li>• May have lung disease history</li>
                            <li>• Alkaline pH</li>
                            <li>• Mixed with sputum</li>
                            <li>• No food particles</li>
                        </ul>
                    </div>
                    <div class="card" style="border-left: 4px solid var(--warning);">
                        <h4 class="font-bold mb-2" style="color: var(--warning);">Hematemesis (GI)</h4>
                        <ul class="text-sm space-y-2" style="list-style: none; padding: 0;">
                            <li>• Dark red, "coffee ground"</li>
                            <li>• Preceded by nausea/vomiting</li>
                            <li>• History of liver/GI disease</li>
                            <li>• Acidic pH</li>
                            <li>• Mixed with food</li>
                            <li>• May have melena</li>
                        </ul>
                    </div>
                </div>
                <div class="highlight-box mt-4">
                    <h4 class="font-bold"><i class="fas fa-info-circle"></i> Remember</h4>
                    <p class="text-sm">Epistaxis with posterior drainage can mimic both conditions. Always examine the
                        nasopharynx. Aspiration of GI blood can cause apparent "hemoptysis."</p>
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

    <!-- Slide 7: History -->
    <div class="slide" id="slide7">
        <div class="container">
            <div class="header">
                <h1><i class="fas fa-clipboard-list"></i> History Taking</h1>
                <p>Key Questions to Ask</p>
            </div>
            <div class="content">
                <h2 class="section-title">Focused Hemoptysis History</h2>
                <div class="grid-2">
                    <div class="card">
                        <h4 class="font-bold mb-2"><i class="fas fa-tint"></i> Bleeding Characteristics</h4>
                        <ul class="text-sm space-y-2" style="list-style: none; padding: 0;">
                            <li>• Volume: teaspoons, tablespoons, cups?</li>
                            <li>• Duration: hours, days, weeks?</li>
                            <li>• Frequency: single episode vs recurrent?</li>
                            <li>• Color: bright red, dark, clots?</li>
                            <li>• Consistency: streaked vs pure blood?</li>
                        </ul>
                    </div>
                    <div class="card">
                        <h4 class="font-bold mb-2"><i class="fas fa-search"></i> Associated Symptoms</h4>
                        <ul class="text-sm space-y-2" style="list-style: none; padding: 0;">
                            <li>• Fever, night sweats (TB, infection)</li>
                            <li>• Weight loss (malignancy)</li>
                            <li>• Dyspnea, chest pain (PE)</li>
                            <li>• Pleuritic pain (infarction)</li>
                            <li>• Leg swelling (DVT/PE)</li>
                        </ul>
                    </div>
                </div>
                <div class="highlight-box mt-4">
                    <h4 class="font-bold"><i class="fas fa-key"></i> Critical History Points</h4>
                    <p class="text-sm">Smoking history (pack-years), anticoagulation, recent procedures, travel (TB
                        endemic areas), HIV status, occupational exposures (asbestos), prior TB or malignancy</p>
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

    <!-- Slide 8: Physical Exam -->
    <div class="slide" id="slide8">
        <div class="container">
            <div class="header">
                <h1><i class="fas fa-stethoscope"></i> Physical Examination</h1>
                <p>Systematic Assessment</p>
            </div>
            <div class="content">
                <h2 class="section-title">Key Exam Findings</h2>
                <div class="grid-2">
                    <div class="card">
                        <h4 class="font-bold mb-2" style="color: var(--primary);"><i class="fas fa-heartbeat"></i> Vital
                            Signs</h4>
                        <ul class="text-sm space-y-2" style="list-style: none; padding: 0;">
                            <li>• Tachycardia, hypotension → massive bleed</li>
                            <li>• Fever → infection</li>
                            <li>• Tachypnea, hypoxia → severity marker</li>
                            <li>• SpO2 on room air</li>
                        </ul>
                    </div>
                    <div class="card">
                        <h4 class="font-bold mb-2" style="color: var(--primary);"><i class="fas fa-lungs"></i> Pulmonary
                        </h4>
                        <ul class="text-sm space-y-2" style="list-style: none; padding: 0;">
                            <li>• Localized crackles/rhonchi → bleeding site</li>
                            <li>• Wheeze → airway involvement</li>
                            <li>• Decreased breath sounds → consolidation</li>
                            <li>• Stridor → upper airway obstruction</li>
                        </ul>
                    </div>
                    <div class="card">
                        <h4 class="font-bold mb-2" style="color: var(--primary);"><i class="fas fa-heart"></i>
                            Cardiovascular</h4>
                        <ul class="text-sm space-y-2" style="list-style: none; padding: 0;">
                            <li>• Murmurs → mitral stenosis, endocarditis</li>
                            <li>• JVD → right heart failure, PE</li>
                            <li>• Loud P2 → pulmonary hypertension</li>
                        </ul>
                    </div>
                    <div class="card">
                        <h4 class="font-bold mb-2" style="color: var(--primary);"><i class="fas fa-user"></i> General
                        </h4>
                        <ul class="text-sm space-y-2" style="list-style: none; padding: 0;">
                            <li>• Clubbing → chronic lung disease, cancer</li>
                            <li>• Telangiectasias → HHT (Osler-Weber-Rendu)</li>
                            <li>• Skin rash → vasculitis</li>
                            <li>• Lymphadenopathy → malignancy, TB</li>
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

    <!-- Slide 9: Initial Workup -->
    <div class="slide" id="slide9">
        <div class="container">
            <div class="header">
                <h1><i class="fas fa-vials"></i> Initial Workup</h1>
                <p>Laboratory and Imaging</p>
            </div>
            <div class="content">
                <h2 class="section-title">ED Investigations</h2>
                <div class="grid-2">
                    <div class="card">
                        <h4 class="font-bold mb-2"><i class="fas fa-flask"></i> Laboratory</h4>
                        <ul class="text-sm space-y-2" style="list-style: none; padding: 0;">
                            <li>• CBC: Hgb, platelets</li>
                            <li>• Coagulation: PT/INR, PTT</li>
                            <li>• BMP: Renal function (GPA, Goodpasture)</li>
                            <li>• Type and Screen/Crossmatch if massive</li>
                            <li>• ABG if hypoxic</li>
                            <li>• Sputum: AFB, cytology, culture</li>
                        </ul>
                    </div>
                    <div class="card">
                        <h4 class="font-bold mb-2"><i class="fas fa-x-ray"></i> Imaging</h4>
                        <ul class="text-sm space-y-2" style="list-style: none; padding: 0;">
                            <li>• <strong>CXR</strong>: First-line, may localize bleeding</li>
                            <li>• <strong>CT Chest with contrast</strong>: Better localization</li>
                            <li>• <strong>CT Angiography</strong>: Helpful when bronchial artery embolization is planned</li>
                            <li>• <strong>CT-PE protocol</strong>: If PE suspected</li>
                        </ul>
                    </div>
                </div>
                <div class="highlight-box mt-4">
                    <h4 class="font-bold"><i class="fas fa-info-circle"></i> CXR Findings</h4>
                    <p class="text-sm">CXR is abnormal in ~50% of hemoptysis cases. May show: infiltrates, mass, cavity,
                        bronchiectasis. Blood in alveoli appears as ground-glass opacity or consolidation.</p>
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

    <!-- Slide 10: CT and Bronchoscopy -->
    <div class="slide" id="slide10">
        <div class="container">
            <div class="header">
                <h1><i class="fas fa-microscope"></i> Advanced Diagnostics</h1>
                <p>CT and Bronchoscopy</p>
            </div>
            <div class="content">
                <h2 class="section-title">When to Pursue Further</h2>
                <div class="grid-2">
                    <div class="card" style="border-left: 4px solid var(--primary);">
                        <h4 class="font-bold mb-2">CT Chest Indications</h4>
                        <ul class="text-sm space-y-2" style="list-style: none; padding: 0;">
                            <li>• Normal CXR with recurrent hemoptysis</li>
                            <li>• Risk factors for malignancy</li>
                            <li>• Localize source before intervention</li>
                            <li>• Evaluate for bronchiectasis</li>
                            <li>• CT angiography for embolization planning</li>
                        </ul>
                    </div>
                    <div class="card" style="border-left: 4px solid var(--secondary);">
                        <h4 class="font-bold mb-2">Bronchoscopy Indications</h4>
                        <ul class="text-sm space-y-2" style="list-style: none; padding: 0;">
                            <li>• Massive hemoptysis (therapeutic)</li>
                            <li>• Localize bleeding site</li>
                            <li>• Tissue diagnosis (biopsy)</li>
                            <li>• High-risk: smokers >40, abnormal CXR</li>
                            <li>• Recurrent unexplained hemoptysis</li>
                        </ul>
                    </div>
                </div>
                <div class="highlight-box warning mt-4">
                    <h4 class="font-bold"><i class="fas fa-exclamation-triangle"></i> Timing</h4>
                    <p class="text-sm">In life-threatening hemoptysis, bronchoscopy can be therapeutic for suctioning,
                        clot removal, and airway isolation. In non-massive hemoptysis, CT is often obtained first to
                        guide bronchoscopy and intervention planning.</p>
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

    <!-- Slide 11: Massive Hemoptysis Definition -->
    <div class="slide" id="slide11">
        <div class="container">
            <div class="header">
                <h1><i class="fas fa-exclamation-circle"></i> Massive Hemoptysis</h1>
                <p>Life-Threatening Emergency</p>
            </div>
            <div class="content">
                <h2 class="section-title">Definition and Recognition</h2>
                <div class="card mb-4" style="background: #fef2f2; border: 2px solid var(--danger);">
                        <h4 class="font-bold" style="color: var(--danger);">Life-Threatening Hemoptysis Criteria</h4>
                    <p class="text-sm">Various definitions exist: >100-600 mL/24h, >100 mL/h, or any amount causing
                        hemodynamic instability or respiratory compromise.</p>
                    <p class="text-sm mt-2"><strong>Key point:</strong> Clinical instability matters more than volume.
                    </p>
                </div>
                <div class="grid-3">
                    <div class="card" style="text-align: center;">
                        <i class="fas fa-skull-crossbones" style="font-size: 2rem; color: var(--danger);"></i>
                        <p class="text-sm font-bold mt-2">Mortality can be high if bleeding is not rapidly controlled</p>
                    </div>
                    <div class="card" style="text-align: center;">
                        <i class="fas fa-lungs-virus" style="font-size: 2rem; color: var(--danger);"></i>
                        <p class="text-sm font-bold mt-2">Death = Asphyxiation</p>
                    </div>
                    <div class="card" style="text-align: center;">
                        <i class="fas fa-clock" style="font-size: 2rem; color: var(--warning);"></i>
                        <p class="text-sm font-bold mt-2">Time Critical</p>
                    </div>
                </div>
                <div class="highlight-box mt-4">
                    <h4 class="font-bold"><i class="fas fa-lightbulb"></i> Key Concept</h4>
                    <p class="text-sm">The anatomic dead space is ~150 mL. Even modest volumes can cause fatal
                        asphyxiation if bleeding is rapid or patient cannot clear airway.</p>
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

    <!-- Slide 12: Massive Hemoptysis Management -->
    <div class="slide" id="slide12">
        <div class="container">
            <div class="header">
                <h1><i class="fas fa-first-aid"></i> Massive Hemoptysis Management</h1>
                <p>Immediate Actions</p>
            </div>
            <div class="content">
                <h2 class="section-title">Resuscitation Priorities</h2>
                <div class="card mb-4" style="border-left: 4px solid var(--danger);">
                    <h4 class="font-bold" style="color: var(--danger);">ABCDE Approach</h4>
                    <ul class="text-sm space-y-2" style="list-style: none; padding: 0;">
                        <li><strong>A - Airway:</strong> Early intubation with LARGE ETT (≥8.0) for suctioning and
                            bronchoscopy access</li>
                        <li><strong>B - Breathing:</strong> High-flow O2, monitor SpO2. Consider lung isolation if
                            source known.</li>
                        <li><strong>C - Circulation:</strong> 2 large-bore IVs, T&S, transfuse PRN, correct coagulopathy
                        </li>
                        <li><strong>D - Position:</strong> Bleeding side DOWN (if known) to protect good lung</li>
                        <li><strong>E - Escalation:</strong> Call pulmonology, IR, thoracic surgery EARLY</li>
                    </ul>
                </div>
                <div class="highlight-box success">
                    <h4 class="font-bold"><i class="fas fa-check-circle"></i> Bleeding Side Down</h4>
                    <p class="text-sm">If you know which lung is bleeding, position patient with that side DOWN. Blood
                        will drain preferentially to the dependent lung, protecting the good lung from flooding.</p>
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

    <!-- Slide 13: Airway Management -->
    <div class="slide" id="slide13">
        <div class="container">
            <div class="header">
                <h1><i class="fas fa-head-side-mask"></i> Airway Management</h1>
                <p>Protecting the Airway</p>
            </div>
            <div class="content">
                <h2 class="section-title">Lung Isolation Strategies</h2>
                <div class="grid-2">
                    <div class="card">
                        <h4 class="font-bold mb-2" style="color: var(--primary);">Standard ETT + Bronchoscopy</h4>
                        <ul class="text-sm space-y-2" style="list-style: none; padding: 0;">
                            <li>• Use large ETT (≥8.0 mm)</li>
                            <li>• Allows suctioning and bronchoscopy</li>
                            <li>• Bronchoscope can wedge in bleeding bronchus</li>
                            <li>• May instill cold saline or epinephrine</li>
                        </ul>
                    </div>
                    <div class="card">
                        <h4 class="font-bold mb-2" style="color: var(--primary);">Advanced Techniques</h4>
                        <ul class="text-sm space-y-2" style="list-style: none; padding: 0;">
                            <li>• <strong>Double-lumen ETT:</strong> For lung isolation</li>
                            <li>• <strong>Bronchial blocker:</strong> Placed via single-lumen ETT</li>
                            <li>• <strong>Mainstem intubation:</strong> Possible temporizing rescue maneuver in selected
                                cases
                            </li>
                            <li>• Consider ECMO if refractory hypoxia</li>
                        </ul>
                    </div>
                </div>
                <div class="highlight-box warning mt-4">
                    <h4 class="font-bold"><i class="fas fa-exclamation-triangle"></i> Mainstem Intubation</h4>
                    <p class="text-sm">If the bleeding lung is known and the patient is crashing, an experienced operator
                        may intentionally advance the ETT into the opposite mainstem as a temporizing rescue maneuver.
                        When available, bronchial blockers or specialist-guided lung isolation are often preferred.</p>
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

    <!-- Slide 14: Bronchial Artery Embolization -->
    <div class="slide" id="slide14">
        <div class="container">
            <div class="header">
                <h1><i class="fas fa-band-aid"></i> Bronchial Artery Embolization</h1>
                <p>Definitive Intervention</p>
            </div>
            <div class="content">
                <h2 class="section-title">BAE - The Mainstay of Treatment</h2>
                <div class="card mb-4">
                    <h4 class="font-bold mb-2">Bronchial Artery Embolization (BAE)</h4>
                    <p class="text-sm">Performed by interventional radiology. Catheterization of bronchial arteries with
                        embolization of abnormal vessels.</p>
                    <ul class="text-sm space-y-2 mt-2" style="list-style: none; padding: 0;">
                        <li>• <strong>Success rate:</strong> 70-90% immediate control</li>
                        <li>• <strong>Recurrence:</strong> 10-30% over months to years</li>
                        <li>• First-line definitive therapy for life-threatening or recurrent bleeding when stable enough</li>
                    </ul>
                </div>
                <div class="grid-2">
                    <div class="card" style="border-left: 4px solid var(--success);">
                        <h4 class="font-bold mb-2">Indications</h4>
                        <ul class="text-sm space-y-2" style="list-style: none; padding: 0;">
                            <li>• Life-threatening or recurrent hemoptysis</li>
                            <li>• Bronchiectasis, mycetoma</li>
                            <li>• Poor surgical candidate</li>
                        </ul>
                    </div>
                    <div class="card" style="border-left: 4px solid var(--danger);">
                        <h4 class="font-bold mb-2">Complications</h4>
                        <ul class="text-sm space-y-2" style="list-style: none; padding: 0;">
                            <li>• Spinal cord ischemia (artery of Adamkiewicz)</li>
                            <li>• Non-target embolization</li>
                            <li>• Chest pain, dysphagia</li>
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

    <!-- Slide 15: Surgical Options -->
    <div class="slide" id="slide15">
        <div class="container">
            <div class="header">
                <h1><i class="fas fa-cut"></i> Surgical Management</h1>
                <p>When Surgery is Needed</p>
            </div>
            <div class="content">
                <h2 class="section-title">Role of Surgery</h2>
                <div class="card mb-4" style="border-left: 4px solid var(--warning);">
                    <h4 class="font-bold mb-2">Surgery is Rarely First-Line</h4>
                    <p class="text-sm">Emergency surgery for hemoptysis carries high mortality (20-40%). Reserved for
                        specific situations when other measures fail.</p>
                </div>
                <div class="grid-2">
                    <div class="card">
                        <h4 class="font-bold mb-2" style="color: var(--danger);">Indications for Surgery</h4>
                        <ul class="text-sm space-y-2" style="list-style: none; padding: 0;">
                            <li>• Failed BAE with ongoing massive bleeding</li>
                            <li>• Resectable lung cancer</li>
                            <li>• Trauma with major vessel injury</li>
                            <li>• Iatrogenic PA rupture</li>
                            <li>• Aspergilloma (elective)</li>
                        </ul>
                    </div>
                    <div class="card">
                        <h4 class="font-bold mb-2" style="color: var(--success);">Surgical Options</h4>
                        <ul class="text-sm space-y-2" style="list-style: none; padding: 0;">
                            <li>• Lobectomy</li>
                            <li>• Pneumonectomy (last resort)</li>
                            <li>• Segmentectomy</li>
                            <li>• Bronchial artery ligation</li>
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

    <!-- Slide 16: Non-Massive Management -->
    <div class="slide" id="slide16">
        <div class="container">
            <div class="header">
                <h1><i class="fas fa-notes-medical"></i> Non-Massive Hemoptysis</h1>
                <p>Outpatient vs Inpatient</p>
            </div>
            <div class="content">
                <h2 class="section-title">Management Approach</h2>
                <div class="grid-2">
                    <div class="card" style="border-left: 4px solid var(--success);">
                        <h4 class="font-bold mb-2">Outpatient Candidates</h4>
                        <ul class="text-sm space-y-2" style="list-style: none; padding: 0;">
                            <li>• Mild, self-limited bleeding</li>
                            <li>• Likely bronchitis/URI</li>
                            <li>• Stable vitals, good SpO2</li>
                            <li>• Normal or unchanged CXR</li>
                            <li>• Reliable follow-up ensured</li>
                            <li>• No anticoagulation or easy to hold</li>
                        </ul>
                    </div>
                    <div class="card" style="border-left: 4px solid var(--warning);">
                        <h4 class="font-bold mb-2">Admit for Observation</h4>
                        <ul class="text-sm space-y-2" style="list-style: none; padding: 0;">
                            <li>• Moderate bleeding (>30 mL)</li>
                            <li>• Risk factors for malignancy</li>
                            <li>• Abnormal CXR/CT</li>
                            <li>• On anticoagulation</li>
                            <li>• Concerning history (weight loss, etc.)</li>
                            <li>• Need for bronchoscopy</li>
                        </ul>
                    </div>
                </div>
                <div class="highlight-box mt-4">
                    <h4 class="font-bold"><i class="fas fa-info-circle"></i> Outpatient Workup</h4>
                    <p class="text-sm">Low-risk patients: CXR, CBC, coags. If normal and bleeding stops, can discharge
                        with pulmonology follow-up within 1-2 weeks. If high cancer risk (smoker >40), needs CT and
                        bronchoscopy as outpatient.</p>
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

    <!-- Slide 17: Special Considerations -->
    <div class="slide" id="slide17">
        <div class="container">
            <div class="header">
                <h1><i class="fas fa-star"></i> Special Considerations</h1>
                <p>High-Risk Populations</p>
            </div>
            <div class="content">
                <h2 class="section-title">Don't Miss These</h2>
                <div class="grid-2">
                    <div class="card">
                        <h4 class="font-bold mb-2" style="color: var(--danger);">Tuberculosis</h4>
                        <ul class="text-sm space-y-2" style="list-style: none; padding: 0;">
                            <li>• Leading cause worldwide</li>
                            <li>• Rasmussen aneurysm (PA erosion)</li>
                            <li>• Airborne isolation</li>
                            <li>• AFB smear and culture</li>
                            <li>• Travel, HIV, incarceration history</li>
                        </ul>
                    </div>
                    <div class="card">
                        <h4 class="font-bold mb-2" style="color: var(--danger);">Pulmonary Embolism</h4>
                        <ul class="text-sm space-y-2" style="list-style: none; padding: 0;">
                            <li>• Hemoptysis can occur in PE</li>
                            <li>• Often due to pulmonary infarction</li>
                            <li>• Usually small volume</li>
                            <li>• Pleuritic chest pain, dyspnea</li>
                            <li>• CTA-PE if suspected</li>
                        </ul>
                    </div>
                    <div class="card">
                        <h4 class="font-bold mb-2" style="color: var(--warning);">Anticoagulation</h4>
                        <ul class="text-sm space-y-2" style="list-style: none; padding: 0;">
                            <li>• Can worsen bleeding or reveal an underlying lesion</li>
                            <li>• Still evaluate the underlying cause</li>
                            <li>• Holding therapy depends on bleeding severity and thrombotic risk</li>
                            <li>• Reverse for life-threatening bleeding or urgent procedures when indicated</li>
                            <li>• Coordinate decisions with the treating team when possible</li>
                        </ul>
                    </div>
                    <div class="card">
                        <h4 class="font-bold mb-2" style="color: var(--secondary);">Vasculitis</h4>
                        <ul class="text-sm space-y-2" style="list-style: none; padding: 0;">
                            <li>• GPA (Wegener's): Upper/lower airway</li>
                            <li>• Goodpasture: DAH + renal failure</li>
                            <li>• Check ANCA, anti-GBM</li>
                            <li>• High-dose steroids</li>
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

    <!-- Slide 18: Medications -->
    <div class="slide" id="slide18">
        <div class="container">
            <div class="header">
                <h1><i class="fas fa-pills"></i> Pharmacotherapy</h1>
                <p>Medical Management</p>
            </div>
            <div class="content">
                <h2 class="section-title">Medication Options</h2>
                <div class="grid-2">
                    <div class="card">
                        <h4 class="font-bold mb-2" style="color: var(--primary);">Tranexamic Acid (TXA)</h4>
                        <ul class="text-sm space-y-2" style="list-style: none; padding: 0;">
                            <li>• Antifibrinolytic agent</li>
                            <li>• IV: 1g over 10 min, may repeat</li>
                            <li>• Nebulized: 500mg in 5mL NS</li>
                            <li>• Reduces bleeding volume</li>
                            <li>• Limited evidence; best viewed as an adjunct rather than definitive therapy</li>
                        </ul>
                    </div>
                    <div class="card">
                        <h4 class="font-bold mb-2" style="color: var(--primary);">Reversal Agents</h4>
                        <ul class="text-sm space-y-2" style="list-style: none; padding: 0;">
                            <li>• Warfarin: Vitamin K, 4F-PCC</li>
                            <li>• DOACs: Andexanet alfa or 4F-PCC</li>
                            <li>• Heparin: Protamine</li>
                            <li>• Platelets if thrombocytopenic</li>
                        </ul>
                    </div>
                </div>
                <div class="highlight-box mt-4">
                    <h4 class="font-bold"><i class="fas fa-info-circle"></i> Nebulized TXA</h4>
                    <p class="text-sm">Emerging adjunctive therapy. Delivers antifibrinolytic directly to the airways and
                        may reduce ongoing bleeding, especially in non-massive cases, but evidence remains limited and
                        it does not replace airway control or definitive source management.</p>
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
                <p>Decision Making</p>
            </div>
            <div class="content">
                <h2 class="section-title">Where Does the Patient Go?</h2>
                <div class="grid-2">
                    <div class="card" style="border-left: 4px solid var(--danger);">
                        <h4 class="font-bold mb-2">ICU Admission</h4>
                        <ul class="text-sm space-y-2" style="list-style: none; padding: 0;">
                            <li>• Massive hemoptysis (any definition)</li>
                            <li>• Hemodynamic instability</li>
                            <li>• Respiratory failure / intubated</li>
                            <li>• Pending urgent intervention</li>
                            <li>• Active bleeding requiring monitoring</li>
                        </ul>
                    </div>
                    <div class="card" style="border-left: 4px solid var(--warning);">
                        <h4 class="font-bold mb-2">Floor/Step-down</h4>
                        <ul class="text-sm space-y-2" style="list-style: none; padding: 0;">
                            <li>• Moderate bleeding, now controlled</li>
                            <li>• Needs inpatient workup</li>
                            <li>• Awaiting bronchoscopy</li>
                            <li>• Observation for recurrence</li>
                        </ul>
                    </div>
                </div>
                <div class="highlight-box success mt-4">
                    <h4 class="font-bold"><i class="fas fa-check-circle"></i> Safe Discharge Criteria</h4>
                    <p class="text-sm">• Mild self-limited bleeding • Normal vitals and SpO2 • Normal/unchanged CXR •
                        Low-risk for malignancy • No anticoagulation issues • Reliable follow-up with pulmonology within
                        1-2 weeks</p>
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
                <h2 class="section-title">Hemoptysis Pearls</h2>
                <div class="grid-2">
                    <div class="card" style="border-left: 4px solid var(--success);">
                        <h4 class="font-bold mb-2"><i class="fas fa-check-circle"></i> Core Principles</h4>
                        <ul class="text-sm space-y-2" style="list-style: none; padding: 0;">
                            <li>✓ Massive = asphyxiation risk, not exsanguination</li>
                            <li>✓ 90% bleeds from bronchial arteries</li>
                            <li>✓ Position bleeding side DOWN</li>
                            <li>✓ Large ETT for bronchoscopy access</li>
                            <li>✓ BAE is first-line definitive therapy for many life-threatening bronchial-artery bleeds</li>
                        </ul>
                    </div>
                    <div class="card" style="border-left: 4px solid var(--primary);">
                        <h4 class="font-bold mb-2"><i class="fas fa-exclamation-triangle"></i> Never Forget</h4>
                        <ul class="text-sm space-y-2" style="list-style: none; padding: 0;">
                            <li>⚠️ Differentiate from hematemesis/epistaxis</li>
                            <li>💎 Smokers >40 need malignancy workup</li>
                            <li>💎 TB: airborne isolation, AFB × 3</li>
                            <li>💎 Early involvement: Pulm, IR, Thoracic Surgery</li>
                            <li>💎 Anticoagulation may worsen bleeding and reveal underlying pathology</li>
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

    <!-- Slide 21: MCQ 1 -->
    <div class="slide" id="slide21">
        <div class="container">
            <div class="header">
                <h1><i class="fas fa-question-circle"></i> Knowledge Check</h1>
                <p>Question 1 of 5</p>
            </div>
            <div class="content">
                <div class="question-box">
                    <p class="text-lg font-bold mb-2">Which factor is most critical in defining "massive" hemoptysis
                        requiring emergent intervention?</p>
                </div>
                <div class="quiz-options" id="quiz1-options">
                    <div class="quiz-option" data-on-click="selectQuizAnswer(this, 0, 1)">
                        <div class="option-letter">A</div>
                        <div class="option-text">Total blood volume > 100 mL in 24 hours</div>
                    </div>
                    <div class="quiz-option" data-on-click="selectQuizAnswer(this, 1, 1)">
                        <div class="option-letter">B</div>
                        <div class="option-text">Presence of hemodynamic instability or respiratory compromise</div>
                    </div>
                    <div class="quiz-option" data-on-click="selectQuizAnswer(this, 2, 1)">
                        <div class="option-letter">C</div>
                        <div class="option-text">Patient reports coughing up "cup-fulls" of blood</div>
                    </div>
                    <div class="quiz-option" data-on-click="selectQuizAnswer(this, 3, 1)">
                        <div class="option-letter">D</div>
                        <div class="option-text">Need for blood transfusion</div>
                    </div>
                </div>
                <!-- Explanation Area -->
                <div id="quizExplanation1" class="quiz-explanation" style="display: none;">
                    <div class="explanation-content">
                        <h4><i class="fas fa-check-circle"></i> Correct Answer: B</h4>
                        <p>While volume thresholds vary, any amount causing airway obstruction, hypoxia, or hypotension
                            is considered massive and life-threatening due to the risk of asphyxiation.</p>
                    </div>
                </div>
                <div class="nav-buttons">
                    <button class="btn btn-secondary" data-on-click="prevSlide()"><i class="fas fa-arrow-left"></i>
                        Previous</button>
                    <button id="nextBtn1" class="btn btn-primary" data-on-click="nextSlide()" style="display: none;">Next
                        Question <i class="fas fa-arrow-right"></i></button>
                </div>
            </div>
        </div>
    </div>

    <!-- Slide 22: MCQ 2 -->
    <div class="slide" id="slide22">
        <div class="container">
            <div class="header">
                <h1><i class="fas fa-question-circle"></i> Knowledge Check</h1>
                <p>Question 2 of 5</p>
            </div>
            <div class="content">
                <div class="question-box">
                    <p class="text-lg font-bold mb-2">What is the source of bleeding in approximately 90% of massive
                        hemoptysis cases?</p>
                </div>
                <div class="quiz-options" id="quiz2-options">
                    <div class="quiz-option" data-on-click="selectQuizAnswer(this, 0, 2)">
                        <div class="option-letter">A</div>
                        <div class="option-text">Bronchial arteries</div>
                    </div>
                    <div class="quiz-option" data-on-click="selectQuizAnswer(this, 1, 2)">
                        <div class="option-letter">B</div>
                        <div class="option-text">Pulmonary arteries</div>
                    </div>
                    <div class="quiz-option" data-on-click="selectQuizAnswer(this, 2, 2)">
                        <div class="option-letter">C</div>
                        <div class="option-text">Pulmonary capillaries</div>
                    </div>
                    <div class="quiz-option" data-on-click="selectQuizAnswer(this, 3, 2)">
                        <div class="option-letter">D</div>
                        <div class="option-text">Alveolar hemorrhage</div>
                    </div>
                </div>
                <div id="quizExplanation2" class="quiz-explanation" style="display: none;">
                    <div class="explanation-content">
                        <h4><i class="fas fa-check-circle"></i> Correct Answer: A</h4>
                        <p>The bronchial arteries (systemic pressure) are the source in 90% of cases. Pulmonary arteries
                            (low pressure) account for only ~5%.</p>
                    </div>
                </div>
                <div class="nav-buttons">
                    <button class="btn btn-secondary" data-on-click="prevSlide()"><i class="fas fa-arrow-left"></i>
                        Previous</button>
                    <button id="nextBtn2" class="btn btn-primary" data-on-click="nextSlide()" style="display: none;">Next
                        Question <i class="fas fa-arrow-right"></i></button>
                </div>
            </div>
        </div>
    </div>

    <!-- Slide 23: MCQ 3 -->
    <div class="slide" id="slide23">
        <div class="container">
            <div class="header">
                <h1><i class="fas fa-question-circle"></i> Knowledge Check</h1>
                <p>Question 3 of 5</p>
            </div>
            <div class="content">
                <div class="question-box">
                    <p class="text-lg font-bold mb-2">A patient has massive hemoptysis localized to the RIGHT lung. What
                        implies the correct positioning?</p>
                </div>
                <div class="quiz-options" id="quiz3-options">
                    <div class="quiz-option" data-on-click="selectQuizAnswer(this, 0, 3)">
                        <div class="option-letter">A</div>
                        <div class="option-text">Left lateral decubitus (Right Side Up)</div>
                    </div>
                    <div class="quiz-option" data-on-click="selectQuizAnswer(this, 1, 3)">
                        <div class="option-letter">B</div>
                        <div class="option-text">Trendelenburg position</div>
                    </div>
                    <div class="quiz-option" data-on-click="selectQuizAnswer(this, 2, 3)">
                        <div class="option-letter">C</div>
                        <div class="option-text">Right lateral decubitus (Right Side Down)</div>
                    </div>
                    <div class="quiz-option" data-on-click="selectQuizAnswer(this, 3, 3)">
                        <div class="option-letter">D</div>
                        <div class="option-text">Supine with head elevated</div>
                    </div>
                </div>
                <div id="quizExplanation3" class="quiz-explanation" style="display: none;">
                    <div class="explanation-content">
                        <h4><i class="fas fa-check-circle"></i> Correct Answer: C</h4>
                        <p>Position the bleeding lung (bad lung) DOWN. This uses gravity to keep blood in the diseased
                            lung and prevents it from spilling into and flooding the healthy lung.</p>
                    </div>
                </div>
                <div class="nav-buttons">
                    <button class="btn btn-secondary" data-on-click="prevSlide()"><i class="fas fa-arrow-left"></i>
                        Previous</button>
                    <button id="nextBtn3" class="btn btn-primary" data-on-click="nextSlide()" style="display: none;">Next
                        Question <i class="fas fa-arrow-right"></i></button>
                </div>
            </div>
        </div>
    </div>

    <!-- Slide 24: MCQ 4 -->
    <div class="slide" id="slide24">
        <div class="container">
            <div class="header">
                <h1><i class="fas fa-question-circle"></i> Knowledge Check</h1>
                <p>Question 4 of 5</p>
            </div>
            <div class="content">
                <div class="question-box">
                    <p class="text-lg font-bold mb-2">A 55-year-old smoker presents with 30mL hemoptysis. CXR is normal.
                        Vitals stable. What is the most appropriate next step?</p>
                </div>
                <div class="quiz-options" id="quiz4-options">
                    <div class="quiz-option" data-on-click="selectQuizAnswer(this, 0, 4)">
                        <div class="option-letter">A</div>
                        <div class="option-text">Reassure and discharge (likely bronchitis)</div>
                    </div>
                    <div class="quiz-option" data-on-click="selectQuizAnswer(this, 1, 4)">
                        <div class="option-letter">B</div>
                        <div class="option-text">CT Chest with contrast (outpatient or inpatient)</div>
                    </div>
                    <div class="quiz-option" data-on-click="selectQuizAnswer(this, 2, 4)">
                        <div class="option-letter">C</div>
                        <div class="option-text">Emergency Bronchoscopy</div>
                    </div>
                    <div class="quiz-option" data-on-click="selectQuizAnswer(this, 3, 4)">
                        <div class="option-letter">D</div>
                        <div class="option-text">Start empirical antibiotics without imaging</div>
                    </div>
                </div>
                <div id="quizExplanation4" class="quiz-explanation" style="display: none;">
                    <div class="explanation-content">
                        <h4><i class="fas fa-check-circle"></i> Correct Answer: B</h4>
                        <p>In a high-risk patient (smoker >40), a normal CXR does NOT rule out malignancy. A CT Chest is
                            indicated to evaluate for mass, bronchiectasis, or other pathology.</p>
                    </div>
                </div>
                <div class="nav-buttons">
                    <button class="btn btn-secondary" data-on-click="prevSlide()"><i class="fas fa-arrow-left"></i>
                        Previous</button>
                    <button id="nextBtn4" class="btn btn-primary" data-on-click="nextSlide()" style="display: none;">Next
                        Question <i class="fas fa-arrow-right"></i></button>
                </div>
            </div>
        </div>
    </div>

    <!-- Slide 25: MCQ 5 -->
    <div class="slide" id="slide25">
        <div class="container">
            <div class="header">
                <h1><i class="fas fa-question-circle"></i> Knowledge Check</h1>
                <p>Question 5 of 5</p>
            </div>
            <div class="content">
                <div class="question-box">
                    <p class="text-lg font-bold mb-2">Which is a known serious complication of bronchial artery
                        embolization (BAE)?</p>
                </div>
                <div class="quiz-options" id="quiz5-options">
                    <div class="quiz-option" data-on-click="selectQuizAnswer(this, 0, 5)">
                        <div class="option-letter">A</div>
                        <div class="option-text">Acute renal failure</div>
                    </div>
                    <div class="quiz-option" data-on-click="selectQuizAnswer(this, 1, 5)">
                        <div class="option-letter">B</div>
                        <div class="option-text">Pneumothorax</div>
                    </div>
                    <div class="quiz-option" data-on-click="selectQuizAnswer(this, 2, 5)">
                        <div class="option-letter">C</div>
                        <div class="option-text">Spinal cord ischemia</div>
                    </div>
                    <div class="quiz-option" data-on-click="selectQuizAnswer(this, 3, 5)">
                        <div class="option-letter">D</div>
                        <div class="option-text">Pulmonary fibrosis</div>
                    </div>
                </div>
                <div id="quizExplanation5" class="quiz-explanation" style="display: none;">
                    <div class="explanation-content">
                        <h4><i class="fas fa-check-circle"></i> Correct Answer: C</h4>
                        <p>The artery of Adamkiewicz can arise from bronchial arteries. Inadvertent embolization can
                            cause spinal cord ischemia and paralysis.</p>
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

    <!-- Slide 26: Course Completion -->
    <div class="slide" id="slide26">
        <div class="container">
            <div class="header">
                <h1>Course Completed!</h1>
                <p>Hemoptysis Evaluation - References & Final Assessment</p>
            </div>
            <div class="content">
                <h2 class="section-title">Key Guidelines and Studies</h2>
                <div class="grid grid-cols-2 gap-6 mb-8">
                    <div class="bg-blue-50 p-4 rounded-lg">
                        <h4 class="font-bold text-blue-800">American Thoracic Society</h4>
                        <ul class="space-y-1 text-sm">
                            <li>• Massive Hemoptysis Management</li>
                            <li>• Bronchial Artery Embolization</li>
                            <li>• Computed Tomography Protocols</li>
                        </ul>
                    </div>
                    <div class="bg-green-50 p-4 rounded-lg">
                        <h4 class="font-bold text-green-800">Critical Care & Interventional Pulmonary Reviews</h4>
                        <ul class="space-y-1 text-sm">
                            <li>• Anticoagulation and coagulopathy management</li>
                            <li>• Bronchoscopy Timing</li>
                            <li>• Airway isolation and adjunctive therapies</li>
                        </ul>
                    </div>
                </div>

                <div class="text-center">
                    <div class="bg-green-50 p-8 rounded-lg mb-6">
                        <i class="fas fa-trophy text-6xl text-green-600 mb-4"></i>
                        <h2 class="text-2xl font-bold text-green-800 mb-2">Congratulations!</h2>
                        <p class="text-lg text-green-700">You have successfully completed the Evaluation of Hemoptysis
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
                                <td style="padding:0.75rem; border-bottom:1px solid #e5e7eb; width:34%;"><strong>Large-volume bleeding or airway compromise</strong></td>
                                <td style="padding:0.75rem; border-bottom:1px solid #e5e7eb;">Protect the airway and involve definitive procedural teams early</td>
                            </tr>
                            <tr>
                                <td style="padding:0.75rem; border-bottom:1px solid #e5e7eb; width:34%;"><strong>PE, infection, or cancer features</strong></td>
                                <td style="padding:0.75rem; border-bottom:1px solid #e5e7eb;">Direct imaging and labs toward the highest-risk cause</td>
                            </tr>
                            <tr>
                                <td style="padding:0.75rem; border-bottom:1px solid #e5e7eb; width:34%;"><strong>Minor stable hemoptysis</strong></td>
                                <td style="padding:0.75rem; border-bottom:1px solid #e5e7eb;">Risk stratify, arrange follow-up, and document return precautions</td>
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
            const correctAnswers = [1, 0, 2, 1, 2]; // Correct indices (0-based) for Q1-Q5: B, A, C, B, C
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
            if (!btn) return;

            btn.innerHTML = '<i class="fas fa-check-double"></i> Completed!';
            btn.style.background = 'linear-gradient(135deg, #059669, #047857)';
            btn.disabled = true;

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
