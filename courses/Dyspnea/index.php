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
$courseTitle = 'Emergency Dyspnea Management';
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
            box-shadow: 0 4px 12px rgba(132, 204, 22, 0.4);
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
            box-shadow: 0 4px 12px rgba(132, 204, 22, 0.4);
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
            box-shadow: 0 4px 12px rgba(132, 204, 22, 0.4);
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
            transform: translateX(-50%);
        }

        /* Responsive adjustments */
        @media (max-width: 768px) {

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

        :root {
            --primary: #84cc16;
            --secondary: #65a30d;
            --success: #22c55e;
            --warning: #f59e0b;
            --info: #06b6d4;
            --light: #fefefe;
            --dark: #0f172a;
            --accent: #a3e635;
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
            background: linear-gradient(135deg, #0f172a, #0369a1);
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

        .dark-mode .icon-card,
        .dark-mode .quiz-option,
        .dark-mode .interactive-card,
        .dark-mode .team-member,
        .dark-mode .stat-item,
        .dark-mode .flow-step,
        .dark-mode .timeline-content,
        .dark-mode .card-detail-panel {
            background-color: #334155 !important;
            border-color: #475569 !important;
            color: #f8fafc !important;
        }

        .dark-mode .stat-description,
        .dark-mode .team-member span {
            color: #cbd5e1 !important;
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
        .dark-mode .bg-red-100,
        .dark-mode .detail-content,
        .dark-mode .timeline-content {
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
        .dark-mode .quiz-option:hover,
        .dark-mode .interactive-card:hover {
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
            background: var(--light);
            border-radius: 16px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
            overflow: hidden;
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
            background: var(--light);
            border-radius: 12px;
            padding: 1.5rem;
            text-align: center;
            transition: transform 0.3s ease, box-shadow 0.3s ease, border-color 0.3s ease;
            cursor: pointer;
            border: 2px solid transparent;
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

        .quiz-option {
            background: var(--light);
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

        /* Semantic Card Classes for Dyspnea */
        .dys-card-info {
            background: linear-gradient(135deg, rgba(14, 165, 233, 0.1), rgba(2, 132, 199, 0.1));
            padding: 1.5rem;
            border-radius: 1rem;
            border: 2px solid #0ea5e9;
            transition: all 0.3s ease;
        }

        .dys-card-danger {
            background: linear-gradient(135deg, rgba(239, 68, 68, 0.1), rgba(220, 38, 38, 0.1));
            padding: 1.5rem;
            border-radius: 1rem;
            border: 2px solid #ef4444;
            transition: all 0.3s ease;
        }

        .dys-card-warning {
            background: linear-gradient(135deg, rgba(245, 158, 11, 0.1), rgba(217, 119, 6, 0.1));
            padding: 1.5rem;
            border-radius: 1rem;
            border: 2px solid #f59e0b;
            transition: all 0.3s ease;
        }

        .dys-card-success {
            background: linear-gradient(135deg, rgba(34, 197, 94, 0.1), rgba(22, 163, 74, 0.1));
            padding: 1.5rem;
            border-radius: 1rem;
            border: 2px solid #22c55e;
            transition: all 0.3s ease;
        }

        .dys-card-purple {
            background: linear-gradient(135deg, rgba(139, 92, 246, 0.1), rgba(124, 58, 237, 0.1));
            padding: 1.5rem;
            border-radius: 1rem;
            border: 2px solid #8b5cf6;
            transition: all 0.3s ease;
        }

        .dys-card-light {
            background: var(--light);
            padding: 1rem;
            border-radius: 0.5rem;
            border: 1px solid #bbf7d0;
            /* Default border, can be overridden */
            transition: all 0.3s ease;
        }

        /* Dark Mode Overrides for Semantic Cards */
        .dark-mode .dys-card-info {
            background: rgba(14, 165, 233, 0.15);
            border-color: #0284c7;
        }

        .dark-mode .dys-card-danger {
            background: rgba(239, 68, 68, 0.15);
            border-color: #b91c1c;
        }

        .dark-mode .dys-card-warning {
            background: rgba(245, 158, 11, 0.15);
            border-color: #d97706;
        }

        .dark-mode .dys-card-success {
            background: rgba(34, 197, 94, 0.15);
            border-color: #15803d;
        }

        .dark-mode .dys-card-purple {
            background: rgba(139, 92, 246, 0.15);
            border-color: #7c3aed;
        }

        .dark-mode .dys-card-light {
            background: #1e293b;
            border-color: #334155;
        }

        /* Dark Mode Text Color Overrides for Dyspnea */
        .dark-mode .text-sky-700,
        .dark-mode .text-blue-700,
        .dark-mode h3[style*="color: #0284c7"],
        .dark-mode h4[style*="color: #0284c7"],
        .dark-mode p[style*="color: #0284c7"],
        .dark-mode h4[style*="color: #0ea5e9"],
        .dark-mode ul[style*="color: #0284c7"] {
            color: #38bdf8 !important;
            /* sky-400 */
        }

        .dark-mode .text-red-700,
        .dark-mode h3[style*="color: #dc2626"],
        .dark-mode h4[style*="color: #991b1b"],
        .dark-mode p[style*="color: #dc2626"],
        .dark-mode ul[style*="color: #dc2626"] {
            color: #f87171 !important;
            /* red-400 */
        }

        .dark-mode .text-orange-700,
        .dark-mode h3[style*="color: #d97706"],
        .dark-mode h4[style*="color: #9a3412"],
        .dark-mode p[style*="color: #d97706"],
        .dark-mode ul[style*="color: #ea580c"],
        .dark-mode p[style*="color: #ea580c"] {
            color: #fbbf24 !important;
            /* amber-400 */
        }

        .dark-mode .text-green-700,
        .dark-mode h3[style*="color: #16a34a"],
        .dark-mode h4[style*="color: #166534"],
        .dark-mode p[style*="color: #16a34a"],
        .dark-mode ul[style*="color: #16a34a"] {
            color: #4ade80 !important;
            /* green-400 */
        }

        .dark-mode .text-purple-700,
        .dark-mode h3[style*="color: #7c3aed"],
        .dark-mode h4[style*="color: #581c87"],
        .dark-mode p[style*="color: #7c3aed"],
        .dark-mode ul[style*="color: #7c3aed"] {
            color: #a78bfa !important;
            /* violet-400 */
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

    <!-- Slide 1: Emergency Dyspnea Management -->
    <div class="slide active" id="slide1">
        <div class="container">
            <div class="header">
                <h1><i class="fas fa-wind" style="animation: pulse 2s infinite;"></i>
                    <?php echo htmlspecialchars($courseTitle); ?></h1>
                <p><?php echo htmlspecialchars($courseSubtitle); ?> | <?php echo $courseYear; ?> Edition</p>
                <p>Critical Respiratory Assessment & Intervention</p>
            </div>
            <div class="content">
                <h2 class="section-title">The Breathless Emergency: Dyspnea Crisis</h2>
                <div
                    style="display: grid; grid-template-columns: repeat(auto-fit, minmax(250px, 1fr)); gap: 1.5rem; margin-bottom: 2rem;">
                    <div class="dys-card-info text-center">
                        <div
                            style="width: 4rem; height: 4rem; background: linear-gradient(135deg, #0ea5e9, #0284c7); border-radius: 50%; display: flex; align-items: center; justify-content: center; margin: 0 auto 1rem; box-shadow: 0 8px 16px rgba(14, 165, 233, 0.3);">
                            <i class="fas fa-lungs" style="color: white; font-size: 1.5rem;"></i>
                        </div>
                        <h3 class="font-bold text-lg text-sky-700 mb-2">Respiratory Failure</h3>
                        <p class="text-sky-700 text-sm">Airway obstruction, pneumonia, COPD exacerbation</p>
                    </div>
                    <div class="dys-card-danger text-center">
                        <div
                            style="width: 4rem; height: 4rem; background: linear-gradient(135deg, #ef4444, #dc2626); border-radius: 50%; display: flex; align-items: center; justify-content: center; margin: 0 auto 1rem; box-shadow: 0 8px 16px rgba(239, 68, 68, 0.3);">
                            <i class="fas fa-heartbeat" style="color: white; font-size: 1.5rem;"></i>
                        </div>
                        <h3 class="font-bold text-lg text-red-700 mb-2">Cardiac Emergency</h3>
                        <p class="text-red-700 text-sm">Acute heart failure, ACS, arrhythmias</p>
                    </div>
                    <div class="dys-card-warning text-center">
                        <div
                            style="width: 4rem; height: 4rem; background: linear-gradient(135deg, #f59e0b, #d97706); border-radius: 50%; display: flex; align-items: center; justify-content: center; margin: 0 auto 1rem; box-shadow: 0 8px 16px rgba(245, 158, 11, 0.3);">
                            <i class="fas fa-exclamation-triangle" style="color: white; font-size: 1.5rem;"></i>
                        </div>
                        <h3 class="font-bold text-lg text-orange-700 mb-2">Time Critical</h3>
                        <p class="text-orange-700 text-sm">Minutes matter in respiratory distress</p>
                    </div>
                </div>

                <div class="dys-card-info">
                    <h3 class="font-bold text-sky-700 mb-3 flex items-center">
                        <i class="fas fa-brain mr-2"></i>
                        Why Dyspnea Matters in Emergency Medicine
                    </h3>
                    <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 1rem;">
                        <div class="dys-card-light">
                            <h4 class="font-bold text-sky-500 text-sm">High Mortality</h4>
                            <p class="text-sky-700 text-xs m-0">Respiratory failure: 30-50% mortality if untreated</p>
                        </div>
                        <div class="dys-card-light">
                            <h4 class="font-bold text-sky-500 text-sm">Common Presentation</h4>
                            <p class="text-sky-700 text-xs m-0">25% of ED visits involve dyspnea</p>
                        </div>
                        <div class="dys-card-light">
                            <h4 class="font-bold text-sky-500 text-sm">Rapid Assessment</h4>
                            <p class="text-sky-700 text-xs m-0">ABCDE approach within 5 minutes</p>
                        </div>
                    </div>
                </div>

                <div style="text-align: center; margin-top: 2rem;">
                    <button data-on-click="nextSlide()"
                        style="background: linear-gradient(135deg, #0ea5e9, #0284c7); color: white; padding: 1rem 2rem; border-radius: 0.75rem; border: none; font-weight: 600; cursor: pointer; transition: all 0.3s ease; box-shadow: 0 4px 12px rgba(14, 165, 233, 0.3);"
                        data-on-mouseover="this.style.transform='translateY(-2px)'; this.style.boxShadow='0 8px 20px rgba(14, 165, 233, 0.4)';"
                        data-on-mouseout="this.style.transform='translateY(0)'; this.style.boxShadow='0 4px 12px rgba(14, 165, 233, 0.3);'">Start
                        Dyspnea Assessment <i class="fas fa-arrow-right ml-2"></i></button>
                </div>
            </div>
        </div>
    </div>

    <!-- Slide 2: ABCDE Assessment -->
    <div class="slide" id="slide2">
        <div class="container">
            <div class="header">
                <h1>ABCDE Assessment</h1>
                <p>Systematic Emergency Approach to Dyspnea</p>
            </div>
            <div class="content">
                <h2 class="section-title">The ABCDE Algorithm: Don't Miss Life Threats</h2>

                <div class="dys-card-danger mb-8">
                    <div style="text-align: center; margin-bottom: 2rem;">
                        <div
                            style="width: 6rem; height: 6rem; background: linear-gradient(135deg, #ef4444, #dc2626); border-radius: 50%; display: flex; align-items: center; justify-content: center; margin: 0 auto; box-shadow: 0 10px 25px rgba(239, 68, 68, 0.3); border: 4px solid white;">
                            <i class="fas fa-heartbeat" style="color: white; font-size: 2.5rem;"></i>
                        </div>
                        <h3 class="font-bold text-2xl text-red-700 mb-2">Complete Assessment in &lt; 5 Minutes</h3>
                                <p class="text-red-700 text-lg">Systematic approach prevents missed diagnoses</p>
                    </div>

                    <div
                        style="display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 1.5rem;">
                        <!-- A - Airway -->
                        <div class="dys-card-light relative border-red-300">
                            <div
                                class="absolute -top-3 left-3 bg-red-500 text-white px-3 py-1 rounded-full text-xs font-bold">
                                A - Airway</div>
                            <div class="mt-4">
                                <h4 class="font-bold text-red-800 mb-2">Patent? Obstructed?</h4>
                                <ul class="text-red-600 text-sm list-none p-0">
                                    <li class="mb-1">• Assess for foreign body, angioedema, anaphylaxis</li>
                                    <li class="mb-1">• Check for stridor, accessory muscle use</li>
                                    <li>• Prepare for immediate intubation if needed</li>
                                </ul>
                            </div>
                        </div>

                        <!-- B - Breathing -->
                        <div class="dys-card-light relative border-orange-200" style="border-color: #fed7aa;">
                            <div
                                class="absolute -top-3 left-3 bg-orange-500 text-white px-3 py-1 rounded-full text-xs font-bold">
                                B - Breathing</div>
                            <div class="mt-4">
                                <h4 class="font-bold text-orange-800 mb-2">Work of breathing, oxygen saturation</h4>
                                <ul class="text-orange-600 text-sm list-none p-0">
                                    <li class="mb-1">• Respiratory rate, pattern, depth</li>
                                    <li class="mb-1">• Auscultation: crackles, wheezes, rhonchi</li>
                                    <li>• Chest X-ray immediately if suspected pneumothorax</li>
                                </ul>
                            </div>
                        </div>

                        <!-- C - Circulation -->
                        <div class="dys-card-light relative border-blue-200" style="border-color: #bfdbfe;">
                            <div
                                class="absolute -top-3 left-3 bg-blue-500 text-white px-3 py-1 rounded-full text-xs font-bold">
                                C - Circulation</div>
                            <div class="mt-4">
                                <h4 class="font-bold text-blue-800 mb-2">Perfusion, cardiac status</h4>
                                <ul class="text-blue-600 text-sm list-none p-0">
                                    <li class="mb-1">• Heart rate, blood pressure, pulses</li>
                                    <li class="mb-1">• ECG for arrhythmias, ischemia</li>
                                    <li>• IV access, cardiac monitoring</li>
                                </ul>
                            </div>
                        </div>

                        <!-- D - Disability -->
                        <div class="dys-card-light relative border-green-200" style="border-color: #bbf7d0;">
                            <div
                                class="absolute -top-3 left-3 bg-green-500 text-white px-3 py-1 rounded-full text-xs font-bold">
                                D - Disability</div>
                            <div class="mt-4">
                                <h4 class="font-bold text-green-800 mb-2">Neurological status</h4>
                                <ul class="text-green-600 text-sm list-none p-0">
                                    <li class="mb-1">• AVPU or Glasgow Coma Scale</li>
                                    <li class="mb-1">• Pupil response, focal deficits</li>
                                    <li>• Consider opioids, sedatives, hypoglycemia</li>
                                </ul>
                            </div>
                        </div>

                        <!-- E - Exposure -->
                        <div class="dys-card-light relative border-purple-200" style="border-color: #e9d5ff;">
                            <div
                                class="absolute -top-3 left-3 bg-purple-500 text-white px-3 py-1 rounded-full text-xs font-bold">
                                E - Exposure</div>
                            <div class="mt-4">
                                <h4 class="font-bold text-purple-900 mb-2">Complete examination</h4>
                                <ul class="text-purple-700 text-sm list-none p-0">
                                    <li class="mb-1">• Full exposure for rashes, trauma</li>
                                    <li class="mb-1">• Rectal exam if indicated</li>
                                    <li>• Maintain patient dignity and warmth</li>
                                </ul>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="dys-card-info">
                    <h3 class="font-bold text-sky-700 mb-3 flex items-center">
                        <i class="fas fa-lightbulb mr-2"></i>
                        Clinical Pearl: Initial Oxygen Therapy
                    </h3>
                    <p class="text-sky-700 text-sm m-0">Start supplemental oxygen to maintain SpO2
                        >94% (or 88-92% in COPD). Don't delay definitive treatment for oximetry alone - assess the
                        patient's overall clinical status.</p>
                </div>

                <div class="nav-buttons">
                    <button class="btn btn-secondary" data-on-click="prevSlide()"><i class="fas fa-arrow-left"></i>
                        Previous</button>
                    <button class="btn" data-on-click="nextSlide()">Next: History Taking <i
                            class="fas fa-arrow-right"></i></button>
                </div>
            </div>
        </div>
    </div>

    <!-- Slide 3: History Taking -->
    <div class="slide" id="slide3">
        <div class="container">
            <div class="header">
                <h1>Focused History Taking</h1>
                <p>Key Questions in Dyspnea Assessment</p>
            </div>
            <div class="content">
                <h2 class="section-title">OPQRST + Associated Symptoms</h2>

                <div
                    style="display: grid; grid-template-columns: repeat(auto-fit, minmax(300px, 1fr)); gap: 1.5rem; margin-bottom: 2rem;">
                    <div
                        style="background: linear-gradient(135deg, rgba(14, 165, 233, 0.1), rgba(14, 165, 233, 0.2)); padding: 1.5rem; border-radius: 1rem; border: 2px solid #0ea5e9;">
                        <h3
                            style="font-weight: bold; color: #0284c7; margin-bottom: 0.75rem; display: flex; align-items: center;">
                            <span
                                style="background: #0ea5e9; color: white; width: 2rem; height: 2rem; border-radius: 50%; display: flex; align-items: center; justify-content: center; margin-right: 0.5rem; font-size: 0.875rem; font-weight: bold;">O</span>
                            Onset
                        </h3>
                        <ul style="color: #0284c7; list-style: none; padding: 0; font-size: 0.9rem;">
                            <li style="margin-bottom: 0.25rem;">• Sudden vs gradual onset</li>
                            <li style="margin-bottom: 0.25rem;">• Associated with activity, position, or triggers</li>
                            <li>• Previous episodes? Similar symptoms before?</li>
                        </ul>
                    </div>

                    <div
                        style="background: linear-gradient(135deg, rgba(245, 158, 11, 0.1), rgba(217, 119, 6, 0.2)); padding: 1.5rem; border-radius: 1rem; border: 2px solid #f59e0b;">
                        <h3
                            style="font-weight: bold; color: #d97706; margin-bottom: 0.75rem; display: flex; align-items: center;">
                            <span
                                style="background: #f59e0b; color: white; width: 2rem; height: 2rem; border-radius: 50%; display: flex; align-items: center; justify-content: center; margin-right: 0.5rem; font-size: 0.875rem; font-weight: bold;">P</span>
                            Provocative/Palliative
                        </h3>
                        <ul style="color: #d97706; list-style: none; padding: 0; font-size: 0.9rem;">
                            <li style="margin-bottom: 0.25rem;">• What makes it worse/better?</li>
                            <li style="margin-bottom: 0.25rem;">• Position changes, medications, rest</li>
                            <li>• Environmental factors (cold air, allergens)</li>
                        </ul>
                    </div>

                    <div
                        style="background: linear-gradient(135deg, rgba(239, 68, 68, 0.1), rgba(220, 38, 38, 0.2)); padding: 1.5rem; border-radius: 1rem; border: 2px solid #ef4444;">
                        <h3
                            style="font-weight: bold; color: #dc2626; margin-bottom: 0.75rem; display: flex; align-items: center;">
                            <span
                                style="background: #ef4444; color: white; width: 2rem; height: 2rem; border-radius: 50%; display: flex; align-items: center; justify-content: center; margin-right: 0.5rem; font-size: 0.875rem; font-weight: bold;">Q</span>
                            Quality & Quantity
                        </h3>
                        <ul style="color: #dc2626; list-style: none; padding: 0; font-size: 0.9rem;">
                            <li style="margin-bottom: 0.25rem;">• "Air hunger" vs "chest tightness" vs "cough"</li>
                            <li style="margin-bottom: 0.25rem;">• Severity on scale of 1-10</li>
                            <li>• Work of breathing (nasal flaring, accessory muscles)</li>
                        </ul>
                    </div>

                    <div
                        style="background: linear-gradient(135deg, rgba(139, 92, 246, 0.1), rgba(124, 58, 237, 0.2)); padding: 1.5rem; border-radius: 1rem; border: 2px solid #8b5cf6;">
                        <h3
                            style="font-weight: bold; color: #7c3aed; margin-bottom: 0.75rem; display: flex; align-items: center;">
                            <span
                                style="background: #8b5cf6; color: white; width: 2rem; height: 2rem; border-radius: 50%; display: flex; align-items: center; justify-content: center; margin-right: 0.5rem; font-size: 0.875rem; font-weight: bold;">R</span>
                            Radiation & Region
                        </h3>
                        <ul style="color: #7c3aed; list-style: none; padding: 0; font-size: 0.9rem;">
                            <li style="margin-bottom: 0.25rem;">• Does it radiate to neck, jaw, arms?</li>
                            <li style="margin-bottom: 0.25rem;">• Associated chest pain, palpitations</li>
                            <li>• Unilateral vs bilateral symptoms</li>
                        </ul>
                    </div>

                    <div
                        style="background: linear-gradient(135deg, rgba(34, 197, 94, 0.1), rgba(22, 163, 74, 0.2)); padding: 1.5rem; border-radius: 1rem; border: 2px solid #22c55e;">
                        <h3
                            style="font-weight: bold; color: #16a34a; margin-bottom: 0.75rem; display: flex; align-items: center;">
                            <span
                                style="background: #22c55e; color: white; width: 2rem; height: 2rem; border-radius: 50%; display: flex; align-items: center; justify-content: center; margin-right: 0.5rem; font-size: 0.875rem; font-weight: bold;">S</span>
                            Severity & Timing
                        </h3>
                        <ul style="color: #16a34a; list-style: none; padding: 0; font-size: 0.9rem;">
                            <li style="margin-bottom: 0.25rem;">• Worst episode ever? Current severity?</li>
                            <li style="margin-bottom: 0.25rem;">• Constant vs intermittent</li>
                            <li>• Duration of current episode</li>
                        </ul>
                    </div>

                    <div
                        style="background: linear-gradient(135deg, rgba(59, 130, 246, 0.1), rgba(29, 78, 216, 0.2)); padding: 1.5rem; border-radius: 1rem; border: 2px solid #3b82f6;">
                        <h3
                            style="font-weight: bold; color: #1d4ed8; margin-bottom: 0.75rem; display: flex; align-items: center;">
                            <span
                                style="background: #3b82f6; color: white; width: 2rem; height: 2rem; border-radius: 50%; display: flex; align-items: center; justify-content: center; margin-right: 0.5rem; font-size: 0.875rem; font-weight: bold;">T</span>
                            Timing & Triggers
                        </h3>
                        <ul style="color: #1d4ed8; list-style: none; padding: 0; font-size: 0.9rem;">
                            <li style="margin-bottom: 0.25rem;">• Time of day, seasonal variation</li>
                            <li style="margin-bottom: 0.25rem;">• Exercise, allergens, infections</li>
                            <li>• Recent medications or exposures</li>
                        </ul>
                    </div>
                </div>

                <div
                    style="background: linear-gradient(135deg, rgba(239, 68, 68, 0.1), rgba(220, 38, 38, 0.2)); padding: 1.5rem; border-radius: 1rem; border: 2px solid #ef4444;">
                    <h3
                        style="font-weight: bold; color: #dc2626; margin-bottom: 0.75rem; display: flex; align-items: center;">
                        <i class="fas fa-exclamation-triangle" style="margin-right: 0.5rem;"></i>
                        Red Flag Symptoms
                    </h3>
                    <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 1rem;">
                        <div
                            style="background: var(--light); padding: 1rem; border-radius: 0.5rem; border: 2px solid #fecaca;">
                            <h4 style="font-weight: bold; color: #dc2626; font-size: 0.875rem;">Cardiac</h4>
                            <p style="color: #dc2626; font-size: 0.75rem; margin: 0;">Chest pain, diaphoresis, nausea,
                                syncope</p>
                        </div>
                        <div
                            style="background: var(--light); padding: 1rem; border-radius: 0.5rem; border: 2px solid #fecaca;">
                            <h4 style="font-weight: bold; color: #dc2626; font-size: 0.875rem;">Pulmonary</h4>
                            <p style="color: #dc2626; font-size: 0.75rem; margin: 0;">Hemoptysis, unilateral leg
                                swelling, recent travel</p>
                        </div>
                        <div
                            style="background: var(--light); padding: 1rem; border-radius: 0.5rem; border: 2px solid #fecaca;">
                            <h4 style="font-weight: bold; color: #dc2626; font-size: 0.875rem;">Infectious</h4>
                            <p style="color: #dc2626; font-size: 0.75rem; margin: 0;">Fever, productive cough, night
                                sweats</p>
                        </div>
                        <div
                            style="background: var(--light); padding: 1rem; border-radius: 0.5rem; border: 2px solid #fecaca;">
                            <h4 style="font-weight: bold; color: #dc2626; font-size: 0.875rem;">Other</h4>
                            <p style="color: #dc2626; font-size: 0.75rem; margin: 0;">Recent surgery, anticoagulation,
                                family history</p>
                        </div>
                    </div>
                </div>

                <div class="nav-buttons">
                    <button class="btn btn-secondary" data-on-click="prevSlide()"><i class="fas fa-arrow-left"></i>
                        Previous</button>
                    <button class="btn" data-on-click="nextSlide()">Next: Physical Exam <i
                            class="fas fa-arrow-right"></i></button>
                </div>
            </div>
        </div>
    </div>

    <!-- Slide 4: Physical Examination -->
    <div class="slide" id="slide4">
        <div class="container">
            <div class="header">
                <h1>Physical Examination</h1>
                <p>Systematic Assessment in Dyspnea</p>
            </div>
            <div class="content">
                <h2 class="section-title">Comprehensive Respiratory & Cardiac Exam</h2>

                <div
                    style="display: grid; grid-template-columns: repeat(auto-fit, minmax(300px, 1fr)); gap: 1.5rem; margin-bottom: 2rem;">
                    <div
                        style="background: linear-gradient(135deg, rgba(14, 165, 233, 0.1), rgba(14, 165, 233, 0.2)); padding: 1.5rem; border-radius: 1rem; border: 2px solid #0ea5e9;">
                        <h3
                            style="font-weight: bold; color: #0284c7; margin-bottom: 0.75rem; display: flex; align-items: center;">
                            <i class="fas fa-lungs" style="margin-right: 0.5rem;"></i>
                            Respiratory Assessment
                        </h3>
                        <div
                            style="display: grid; grid-template-columns: repeat(auto-fit, minmax(140px, 1fr)); gap: 0.75rem;">
                            <div
                                style="background: var(--light); padding: 0.75rem; border-radius: 0.5rem; text-align: center;">
                                <div style="color: #0ea5e9; font-size: 1.25rem; margin-bottom: 0.25rem;">RR</div>
                                <div style="color: #0284c7; font-size: 0.75rem; font-weight: bold;">Respiratory Rate
                                </div>
                                <div style="color: #0284c7; font-size: 0.625rem;">Normal: 12-20/min</div>
                            </div>
                            <div
                                style="background: var(--light); padding: 0.75rem; border-radius: 0.5rem; text-align: center;">
                                <div style="color: #0ea5e9; font-size: 1.25rem; margin-bottom: 0.25rem;">O₂</div>
                                <div style="color: #0284c7; font-size: 0.75rem; font-weight: bold;">Oxygen Sat</div>
                                <div style="color: #0284c7; font-size: 0.625rem;">Goal: >94%</div>
                            </div>
                        </div>
                        <ul
                            style="color: #0284c7; list-style: none; padding: 0; font-size: 0.85rem; margin-top: 0.75rem;">
                            <li style="margin-bottom: 0.25rem;">• Accessory muscle use</li>
                            <li style="margin-bottom: 0.25rem;">• Chest wall expansion</li>
                            <li>• Nasal flaring, pursed lips</li>
                        </ul>
                    </div>

                    <div
                        style="background: linear-gradient(135deg, rgba(239, 68, 68, 0.1), rgba(220, 38, 38, 0.2)); padding: 1.5rem; border-radius: 1rem; border: 2px solid #ef4444;">
                        <h3
                            style="font-weight: bold; color: #dc2626; margin-bottom: 0.75rem; display: flex; align-items: center;">
                            <i class="fas fa-heartbeat" style="margin-right: 0.5rem;"></i>
                            Cardiac Assessment
                        </h3>
                        <div
                            style="display: grid; grid-template-columns: repeat(auto-fit, minmax(140px, 1fr)); gap: 0.75rem;">
                            <div
                                style="background: var(--light); padding: 0.75rem; border-radius: 0.5rem; text-align: center;">
                                <div style="color: #ef4444; font-size: 1.25rem; margin-bottom: 0.25rem;">HR</div>
                                <div style="color: #dc2626; font-size: 0.75rem; font-weight: bold;">Heart Rate</div>
                                <div style="color: #dc2626; font-size: 0.625rem;">Regular rhythm?</div>
                            </div>
                            <div
                                style="background: var(--light); padding: 0.75rem; border-radius: 0.5rem; text-align: center;">
                                <div style="color: #ef4444; font-size: 1.25rem; margin-bottom: 0.25rem;">BP</div>
                                <div style="color: #dc2626; font-size: 0.75rem; font-weight: bold;">Blood Pressure</div>
                                <div style="color: #dc2626; font-size: 0.625rem;">Hypotension?</div>
                            </div>
                        </div>
                        <ul
                            style="color: #dc2626; list-style: none; padding: 0; font-size: 0.85rem; margin-top: 0.75rem;">
                            <li style="margin-bottom: 0.25rem;">• Jugular venous distension</li>
                            <li style="margin-bottom: 0.25rem;">• Peripheral edema</li>
                            <li>• Cardiac murmurs, gallops</li>
                        </ul>
                    </div>
                </div>

                <div
                    style="background: linear-gradient(135deg, rgba(34, 197, 94, 0.1), rgba(22, 163, 74, 0.2)); padding: 1.5rem; border-radius: 1rem; border: 2px solid #22c55e;">
                    <h3
                        style="font-weight: bold; color: #16a34a; margin-bottom: 0.75rem; display: flex; align-items: center;">
                        <i class="fas fa-stethoscope" style="margin-right: 0.5rem;"></i>
                        Auscultation Findings
                    </h3>
                    <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(180px, 1fr)); gap: 1rem;">
                        <div
                            style="background: var(--light); padding: 1rem; border-radius: 0.5rem; border: 2px solid #dcfce7;">
                            <h4 style="font-weight: bold; color: #16a34a; font-size: 0.875rem;">Crackles (Rales)</h4>
                            <p style="color: #16a34a; font-size: 0.75rem; margin: 0;">Pulmonary edema, pneumonia,
                                fibrosis</p>
                        </div>
                        <div
                            style="background: var(--light); padding: 1rem; border-radius: 0.5rem; border: 2px solid #dcfce7;">
                            <h4 style="font-weight: bold; color: #16a34a; font-size: 0.875rem;">Wheezes</h4>
                            <p style="color: #16a34a; font-size: 0.75rem; margin: 0;">Bronchospasm, airway obstruction
                            </p>
                        </div>
                        <div
                            style="background: var(--light); padding: 1rem; border-radius: 0.5rem; border: 2px solid #dcfce7;">
                            <h4 style="font-weight: bold; color: #16a34a; font-size: 0.875rem;">Rhonchi</h4>
                            <p style="color: #16a34a; font-size: 0.75rem; margin: 0;">Secretions, airway narrowing</p>
                        </div>
                        <div
                            style="background: var(--light); padding: 1rem; border-radius: 0.5rem; border: 2px solid #dcfce7;">
                            <h4 style="font-weight: bold; color: #16a34a; font-size: 0.875rem;">Pleural Rub</h4>
                            <p style="color: #16a34a; font-size: 0.75rem; margin: 0;">Pleuritis, pleural effusion</p>
                        </div>
                    </div>
                </div>

                <div
                    style="background: linear-gradient(135deg, rgba(245, 158, 11, 0.1), rgba(217, 119, 6, 0.2)); padding: 1.5rem; border-radius: 1rem; border: 2px solid #f59e0b;">
                    <h3
                        style="font-weight: bold; color: #d97706; margin-bottom: 0.75rem; display: flex; align-items: center;">
                        <i class="fas fa-eye" style="margin-right: 0.5rem;"></i>
                        Additional Physical Findings
                    </h3>
                    <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 1rem;">
                        <div
                            style="background: var(--light); padding: 1rem; border-radius: 0.5rem; border: 2px solid #fed7aa;">
                            <h4 style="font-weight: bold; color: #d97706; font-size: 0.875rem;">Extremities</h4>
                            <p style="color: #d97706; font-size: 0.75rem; margin: 0;">Clubbing, cyanosis, edema</p>
                        </div>
                        <div
                            style="background: var(--light); padding: 1rem; border-radius: 0.5rem; border: 2px solid #fed7aa;">
                            <h4 style="font-weight: bold; color: #d97706; font-size: 0.875rem;">Abdomen</h4>
                            <p style="color: #d97706; font-size: 0.75rem; margin: 0;">Hepatojugular reflux, ascites</p>
                        </div>
                        <div
                            style="background: var(--light); padding: 1rem; border-radius: 0.5rem; border: 2px solid #fed7aa;">
                            <h4 style="font-weight: bold; color: #d97706; font-size: 0.875rem;">Neurological</h4>
                            <p style="color: #d97706; font-size: 0.75rem; margin: 0;">Mental status, focal deficits</p>
                        </div>
                    </div>
                </div>

                <div class="nav-buttons">
                    <button class="btn btn-secondary" data-on-click="prevSlide()"><i class="fas fa-arrow-left"></i>
                        Previous</button>
                    <button class="btn" data-on-click="nextSlide()">Next: Differential Diagnosis <i
                            class="fas fa-arrow-right"></i></button>
                </div>
            </div>
        </div>
    </div>

    <!-- Slide 5: Differential Diagnosis -->
    <div class="slide" id="slide5">
        <div class="container">
            <div class="header">
                <h1>Differential Diagnosis</h1>
                <p>Systematic Approach to Causes of Dyspnea</p>
            </div>
            <div class="content">
                <h2 class="section-title">Cardiopulmonary Differential Diagnosis</h2>

                <div
                    style="display: grid; grid-template-columns: repeat(auto-fit, minmax(300px, 1fr)); gap: 1.5rem; margin-bottom: 2rem;">
                    <div
                        style="background: linear-gradient(135deg, rgba(239, 68, 68, 0.1), rgba(220, 38, 38, 0.2)); padding: 1.5rem; border-radius: 1rem; border: 2px solid #ef4444;">
                        <h3
                            style="font-weight: bold; color: #dc2626; margin-bottom: 0.75rem; display: flex; align-items: center;">
                            <i class="fas fa-heartbeat" style="margin-right: 0.5rem;"></i>
                            Cardiac Causes
                        </h3>
                        <div
                            style="display: grid; grid-template-columns: repeat(auto-fit, minmax(130px, 1fr)); gap: 0.75rem;">
                            <div
                                style="background: var(--light); padding: 0.75rem; border-radius: 0.5rem; border: 2px solid #fecaca;">
                                <h4 style="font-weight: bold; color: #dc2626; font-size: 0.75rem;">Acute HF</h4>
                                <p style="color: #dc2626; font-size: 0.625rem; margin: 0;">Orthopnea, edema</p>
                            </div>
                            <div
                                style="background: var(--light); padding: 0.75rem; border-radius: 0.5rem; border: 2px solid #fecaca;">
                                <h4 style="font-weight: bold; color: #dc2626; font-size: 0.75rem;">ACS</h4>
                                <p style="color: #dc2626; font-size: 0.625rem; margin: 0;">Chest pain, ST changes</p>
                            </div>
                            <div
                                style="background: var(--light); padding: 0.75rem; border-radius: 0.5rem; border: 2px solid #fecaca;">
                                <h4 style="font-weight: bold; color: #dc2626; font-size: 0.75rem;">Arrhythmia</h4>
                                <p style="color: #dc2626; font-size: 0.625rem; margin: 0;">Tachycardia, palpitations</p>
                            </div>
                            <div
                                style="background: var(--light); padding: 0.75rem; border-radius: 0.5rem; border: 2px solid #fecaca;">
                                <h4 style="font-weight: bold; color: #dc2626; font-size: 0.75rem;">Tamponade</h4>
                                <p style="color: #dc2626; font-size: 0.625rem; margin: 0;">Beck's triad</p>
                            </div>
                        </div>
                    </div>

                    <div
                        style="background: linear-gradient(135deg, rgba(14, 165, 233, 0.1), rgba(2, 132, 199, 0.2)); padding: 1.5rem; border-radius: 1rem; border: 2px solid #0ea5e9;">
                        <h3
                            style="font-weight: bold; color: #0284c7; margin-bottom: 0.75rem; display: flex; align-items: center;">
                            <i class="fas fa-lungs" style="margin-right: 0.5rem;"></i>
                            Pulmonary Causes
                        </h3>
                        <div
                            style="display: grid; grid-template-columns: repeat(auto-fit, minmax(130px, 1fr)); gap: 0.75rem;">
                            <div
                                style="background: var(--light); padding: 0.75rem; border-radius: 0.5rem; border: 2px solid #bae6fd;">
                                <h4 style="font-weight: bold; color: #0284c7; font-size: 0.75rem;">Pneumonia</h4>
                                <p style="color: #0284c7; font-size: 0.625rem; margin: 0;">Fever, cough, consolidation
                                </p>
                            </div>
                            <div
                                style="background: var(--light); padding: 0.75rem; border-radius: 0.5rem; border: 2px solid #bae6fd;">
                                <h4 style="font-weight: bold; color: #0284c7; font-size: 0.75rem;">COPD</h4>
                                <p style="color: #0284c7; font-size: 0.625rem; margin: 0;">Chronic smoker, wheezing</p>
                            </div>
                            <div
                                style="background: var(--light); padding: 0.75rem; border-radius: 0.5rem; border: 2px solid #bae6fd;">
                                <h4 style="font-weight: bold; color: #0284c7; font-size: 0.75rem;">Asthma</h4>
                                <p style="color: #0284c7; font-size: 0.625rem; margin: 0;">Reversible bronchospasm</p>
                            </div>
                            <div
                                style="background: var(--light); padding: 0.75rem; border-radius: 0.5rem; border: 2px solid #bae6fd;">
                                <h4 style="font-weight: bold; color: #0284c7; font-size: 0.75rem;">PE</h4>
                                <p style="color: #0284c7; font-size: 0.625rem; margin: 0;">Risk factors, tachycardia</p>
                            </div>
                        </div>
                    </div>
                </div>

                <div
                    style="background: linear-gradient(135deg, rgba(245, 158, 11, 0.1), rgba(217, 119, 6, 0.2)); padding: 1.5rem; border-radius: 1rem; border: 2px solid #f59e0b;">
                    <h3
                        style="font-weight: bold; color: #d97706; margin-bottom: 0.75rem; display: flex; align-items: center;">
                        <i class="fas fa-brain" style="margin-right: 0.5rem;"></i>
                        Other Important Causes
                    </h3>
                    <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(180px, 1fr)); gap: 1rem;">
                        <div
                            style="background: var(--light); padding: 1rem; border-radius: 0.5rem; border: 2px solid #fed7aa;">
                            <h4 style="font-weight: bold; color: #d97706; font-size: 0.875rem;">Metabolic Acidosis</h4>
                            <p style="color: #d97706; font-size: 0.75rem; margin: 0;">Kussmaul breathing, DKA</p>
                        </div>
                        <div
                            style="background: var(--light); padding: 1rem; border-radius: 0.5rem; border: 2px solid #fed7aa;">
                            <h4 style="font-weight: bold; color: #d97706; font-size: 0.875rem;">Anxiety/Panic</h4>
                            <p style="color: #d97706; font-size: 0.75rem; margin: 0;">Hyperventilation, no organic
                                disease</p>
                        </div>
                        <div
                            style="background: var(--light); padding: 1rem; border-radius: 0.5rem; border: 2px solid #fed7aa;">
                            <h4 style="font-weight: bold; color: #d97706; font-size: 0.875rem;">Anemia</h4>
                            <p style="color: #d97706; font-size: 0.75rem; margin: 0;">Fatigue, tachycardia</p>
                        </div>
                        <div
                            style="background: var(--light); padding: 1rem; border-radius: 0.5rem; border: 2px solid #fed7aa;">
                            <h4 style="font-weight: bold; color: #d97706; font-size: 0.875rem;">Pneumothorax</h4>
                            <p style="color: #d97706; font-size: 0.75rem; margin: 0;">Sudden onset, decreased breath
                                sounds</p>
                        </div>
                    </div>
                </div>

                <div class="nav-buttons">
                    <button class="btn btn-secondary" data-on-click="prevSlide()"><i class="fas fa-arrow-left"></i>
                        Previous</button>
                    <button class="btn" data-on-click="nextSlide()">Next: Diagnostic Workup <i
                            class="fas fa-arrow-right"></i></button>
                </div>
            </div>
        </div>
    </div>

    <!-- Slide 6: Diagnostic Workup -->
    <div class="slide" id="slide6">
        <div class="container">
            <div class="header">
                <h1>Diagnostic Workup</h1>
                <p>Evidence-Based Testing Strategy</p>
            </div>
            <div class="content">
                <h2 class="section-title">Initial Diagnostic Algorithm</h2>

                <div
                    style="background: linear-gradient(135deg, rgba(14, 165, 233, 0.1), rgba(14, 165, 233, 0.2)); padding: 2rem; border-radius: 1rem; border: 2px solid #0ea5e9; margin-bottom: 2rem;">
                    <div style="text-align: center; margin-bottom: 2rem;">
                        <div
                            style="width: 6rem; height: 6rem; background: linear-gradient(135deg, #0ea5e9, #0284c7); border-radius: 50%; display: flex; align-items: center; justify-content: center; margin: 0 auto; box-shadow: 0 10px 25px rgba(14, 165, 233, 0.3); border: 4px solid white;">
                            <i class="fas fa-stethoscope" style="color: white; font-size: 2.5rem;"></i>
                        </div>
                        <h3 style="font-weight: bold; font-size: 1.5rem; color: #0284c7; margin-bottom: 0.5rem;">
                            Evidence-Based Approach</h3>
                        <p style="color: #0284c7; font-size: 1rem;">Targeted testing based on clinical suspicion</p>
                    </div>

                    <div
                        style="display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 1.5rem;">
                        <div
                            style="background: var(--light); padding: 1.5rem; border-radius: 0.75rem; border: 2px solid #bae6fd; position: relative;">
                            <div
                                style="position: absolute; top: -10px; left: 10px; background: #0ea5e9; color: white; padding: 0.25rem 0.75rem; border-radius: 9999px; font-size: 0.75rem; font-weight: bold;">
                                1 - ECG</div>
                            <div style="margin-top: 1rem;">
                                <h4 style="font-weight: bold; color: #0284c7; margin-bottom: 0.5rem;">Immediate ECG</h4>
                                <ul style="color: #0284c7; font-size: 0.875rem; list-style: none; padding: 0;">
                                    <li style="margin-bottom: 0.25rem;">• All patients with acute dyspnea</li>
                                    <li style="margin-bottom: 0.25rem;">• Rule out ACS, arrhythmias</li>
                                    <li>• ST changes, tachycardia, ischemia</li>
                                </ul>
                            </div>
                        </div>

                        <div
                            style="background: var(--light); padding: 1.5rem; border-radius: 0.75rem; border: 2px solid #fed7aa; position: relative;">
                            <div
                                style="position: absolute; top: -10px; left: 10px; background: #f97316; color: white; padding: 0.25rem 0.75rem; border-radius: 9999px; font-size: 0.75rem; font-weight: bold;">
                                2 - Chest X-ray</div>
                            <div style="margin-top: 1rem;">
                                <h4 style="font-weight: bold; color: #ea580c; margin-bottom: 0.5rem;">PA & Lateral Views
                                </h4>
                                <ul style="color: #ea580c; font-size: 0.875rem; list-style: none; padding: 0;">
                                    <li style="margin-bottom: 0.25rem;">• Pneumonia, effusion, pneumothorax</li>
                                    <li style="margin-bottom: 0.25rem;">• Cardiomegaly, pulmonary edema</li>
                                    <li>• Foreign bodies, masses</li>
                                </ul>
                            </div>
                        </div>

                        <div
                            style="background: var(--light); padding: 1.5rem; border-radius: 0.75rem; border: 2px solid #fef3c7; position: relative;">
                            <div
                                style="position: absolute; top: -10px; left: 10px; background: #eab308; color: white; padding: 0.25rem 0.75rem; border-radius: 9999px; font-size: 0.75rem; font-weight: bold;">
                                3 - Labs</div>
                            <div style="margin-top: 1rem;">
                                <h4 style="font-weight: bold; color: #ca8a04; margin-bottom: 0.5rem;">Basic Metabolic
                                    Panel</h4>
                                <ul style="color: #ca8a04; font-size: 0.875rem; list-style: none; padding: 0;">
                                    <li style="margin-bottom: 0.25rem;">• Electrolytes, renal function</li>
                                    <li style="margin-bottom: 0.25rem;">• Glucose, ABG if indicated</li>
                                    <li>• CBC, troponin if cardiac concern</li>
                                </ul>
                            </div>
                        </div>

                        <div
                            style="background: var(--light); padding: 1.5rem; border-radius: 0.75rem; border: 2px solid #dcfce7; position: relative;">
                            <div
                                style="position: absolute; top: -10px; left: 10px; background: #22c55e; color: white; padding: 0.25rem 0.75rem; border-radius: 9999px; font-size: 0.75rem; font-weight: bold;">
                                4 - Advanced</div>
                            <div style="margin-top: 1rem;">
                                <h4 style="font-weight: bold; color: #16a34a; margin-bottom: 0.5rem;">Based on Suspicion
                                </h4>
                                <ul style="color: #16a34a; font-size: 0.875rem; list-style: none; padding: 0;">
                                    <li style="margin-bottom: 0.25rem;">• CT pulmonary angiogram when PE probability is
                                        moderate/high or D-dimer is positive</li>
                                    <li style="margin-bottom: 0.25rem;">• Echocardiogram for cardiac causes</li>
                                    <li>• Bronchoscopy if indicated</li>
                                </ul>
                            </div>
                        </div>
                    </div>
                </div>

                <div
                    style="background: linear-gradient(135deg, rgba(239, 68, 68, 0.1), rgba(220, 38, 38, 0.2)); padding: 1.5rem; border-radius: 1rem; border: 2px solid #ef4444;">
                    <h3
                        style="font-weight: bold; color: #dc2626; margin-bottom: 0.75rem; display: flex; align-items: center;">
                        <i class="fas fa-exclamation-triangle" style="margin-right: 0.5rem;"></i>
                        Critical Don't Miss Diagnoses
                    </h3>
                    <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 1rem;">
                        <div
                            style="background: var(--light); padding: 1rem; border-radius: 0.5rem; border: 2px solid #fecaca;">
                            <h4 style="font-weight: bold; color: #dc2626; font-size: 0.875rem;">Tension Pneumothorax
                            </h4>
                            <p style="color: #dc2626; font-size: 0.75rem; margin: 0;">Needle decompression immediately
                            </p>
                        </div>
                        <div
                            style="background: var(--light); padding: 1rem; border-radius: 0.5rem; border: 2px solid #fecaca;">
                            <h4 style="font-weight: bold; color: #dc2626; font-size: 0.875rem;">Massive PE</h4>
                            <p style="color: #dc2626; font-size: 0.75rem; margin: 0;">Thrombolytics, ECMO consideration
                            </p>
                        </div>
                        <div
                            style="background: var(--light); padding: 1rem; border-radius: 0.5rem; border: 2px solid #fecaca;">
                            <h4 style="font-weight: bold; color: #dc2626; font-size: 0.875rem;">Cardiac Tamponade</h4>
                            <p style="color: #dc2626; font-size: 0.75rem; margin: 0;">Pericardiocentesis urgent</p>
                        </div>
                    </div>
                </div>

                <div class="nav-buttons">
                    <button class="btn btn-secondary" data-on-click="prevSlide()"><i class="fas fa-arrow-left"></i>
                        Previous</button>
                    <button class="btn" data-on-click="nextSlide()">Next: Acute Heart Failure <i
                            class="fas fa-arrow-right"></i></button>
                </div>
            </div>
        </div>
    </div>

    <!-- Slide 7: Acute Heart Failure -->
    <div class="slide" id="slide7">
        <div class="container">
            <div class="header">
                <h1>Acute Heart Failure</h1>
                <p>Emergency Management of Cardiac Dyspnea</p>
            </div>
            <div class="content">
                <h2 class="section-title">HFrEF vs HFpEF: Different Approaches</h2>

                <div
                    style="display: grid; grid-template-columns: repeat(auto-fit, minmax(300px, 1fr)); gap: 1.5rem; margin-bottom: 2rem;">
                    <div
                        style="background: linear-gradient(135deg, rgba(239, 68, 68, 0.1), rgba(220, 38, 38, 0.2)); padding: 1.5rem; border-radius: 1rem; border: 2px solid #ef4444;">
                        <h3
                            style="font-weight: bold; color: #dc2626; margin-bottom: 0.75rem; display: flex; align-items: center;">
                            <i class="fas fa-heartbeat" style="margin-right: 0.5rem;"></i>
                            HFrEF (Systolic HF)
                        </h3>
                        <div
                            style="background: var(--light); padding: 1rem; border-radius: 0.5rem; margin-bottom: 1rem;">
                            <h4 style="font-weight: bold; color: #dc2626; font-size: 0.875rem;">EF &lt; 40%</h4>
                                    <p style="color: #dc2626; font-size: 0.75rem; margin: 0;">Dilated ventricle,
                                        contractile dysfunction</p>
                        </div>
                        <ul style="color: #dc2626; list-style: none; padding: 0; font-size: 0.85rem;">
                            <li style="margin-bottom: 0.25rem;">• Vasodilators: Nitroglycerin, nitroprusside</li>
                            <li style="margin-bottom: 0.25rem;">• Inotropes: Dobutamine, milrinone</li>
                            <li>• ACEI/ARB, beta-blockers (chronic)</li>
                        </ul>
                    </div>

                    <div
                        style="background: linear-gradient(135deg, rgba(59, 130, 246, 0.1), rgba(29, 78, 216, 0.2)); padding: 1.5rem; border-radius: 1rem; border: 2px solid #3b82f6;">
                        <h3
                            style="font-weight: bold; color: #1d4ed8; margin-bottom: 0.75rem; display: flex; align-items: center;">
                            <i class="fas fa-heart" style="margin-right: 0.5rem;"></i>
                            HFpEF (Diastolic HF)
                        </h3>
                        <div
                            style="background: var(--light); padding: 1rem; border-radius: 0.5rem; margin-bottom: 1rem;">
                            <h4 style="font-weight: bold; color: #1d4ed8; font-size: 0.875rem;">EF ≥ 50%</h4>
                            <p style="color: #1d4ed8; font-size: 0.75rem; margin: 0;">Stiff ventricle, filling problem
                            </p>
                        </div>
                        <ul style="color: #1d4ed8; list-style: none; padding: 0; font-size: 0.85rem;">
                            <li style="margin-bottom: 0.25rem;">• Control hypertension aggressively</li>
                            <li style="margin-bottom: 0.25rem;">• Rate control for atrial fibrillation</li>
                            <li>• Diuretics for volume overload</li>
                        </ul>
                    </div>
                </div>

                <div
                    style="background: linear-gradient(135deg, rgba(14, 165, 233, 0.1), rgba(14, 165, 233, 0.2)); padding: 1.5rem; border-radius: 1rem; border: 2px solid #0ea5e9;">
                    <h3
                        style="font-weight: bold; color: #0284c7; margin-bottom: 0.75rem; display: flex; align-items: center;">
                        <i class="fas fa-pills" style="margin-right: 0.5rem;"></i>
                        Acute HF Management Algorithm
                    </h3>
                    <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(180px, 1fr)); gap: 1rem;">
                        <div
                            style="background: var(--light); padding: 1rem; border-radius: 0.5rem; border: 2px solid #bae6fd;">
                            <h4 style="font-weight: bold; color: #0284c7; font-size: 0.875rem;">Step 1: Oxygen</h4>
                            <p style="color: #0284c7; font-size: 0.75rem; margin: 0;">Titrate oxygen only if hypoxemic or in distress; avoid unnecessary hyperoxia</p>
                        </div>
                        <div
                            style="background: var(--light); padding: 1rem; border-radius: 0.5rem; border: 2px solid #bae6fd;">
                            <h4 style="font-weight: bold; color: #0284c7; font-size: 0.875rem;">Step 2: Diuretics</h4>
                            <p style="color: #0284c7; font-size: 0.75rem; margin: 0;">IV furosemide 40-80mg</p>
                        </div>
                        <div
                            style="background: var(--light); padding: 1rem; border-radius: 0.5rem; border: 2px solid #bae6fd;">
                            <h4 style="font-weight: bold; color: #0284c7; font-size: 0.875rem;">Step 3: Vasodilators
                            </h4>
                            <p style="color: #0284c7; font-size: 0.75rem; margin: 0;">NTG if SBP >110mmHg</p>
                        </div>
                        <div
                            style="background: var(--light); padding: 1rem; border-radius: 0.5rem; border: 2px solid #bae6fd;">
                            <h4 style="font-weight: bold; color: #0284c7; font-size: 0.875rem;">Step 4: Inotropes</h4>
                            <p style="color: #0284c7; font-size: 0.75rem; margin: 0;">If refractory hypotension</p>
                        </div>
                    </div>
                </div>

                <div
                    style="background: linear-gradient(135deg, rgba(245, 158, 11, 0.1), rgba(217, 119, 6, 0.2)); padding: 1.5rem; border-radius: 1rem; border: 2px solid #f59e0b;">
                    <h3
                        style="font-weight: bold; color: #d97706; margin-bottom: 0.75rem; display: flex; align-items: center;">
                        <i class="fas fa-brain" style="margin-right: 0.5rem;"></i>
                        Clinical Pearls for Acute HF
                    </h3>
                    <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(250px, 1fr)); gap: 1rem;">
                        <div
                            style="background: var(--light); padding: 1rem; border-radius: 0.5rem; border: 2px solid #fed7aa;">
                            <h4 style="font-weight: bold; color: #d97706; font-size: 0.875rem;">BNP / NT-proBNP</h4>
                            <p style="color: #d97706; font-size: 0.75rem; margin: 0;">Can support acute heart failure,
                                but interpret in clinical context with age, renal function, obesity, and imaging</p>
                        </div>
                        <div
                            style="background: var(--light); padding: 1rem; border-radius: 0.5rem; border: 2px solid #fed7aa;">
                            <h4 style="font-weight: bold; color: #d97706; font-size: 0.875rem;">Flash Pulmonary Edema
                            </h4>
                            <p style="color: #d97706; font-size: 0.75rem; margin: 0;">Acute severe dyspnea, pink frothy
                                sputum</p>
                        </div>
                        <div
                            style="background: var(--light); padding: 1rem; border-radius: 0.5rem; border: 2px solid #fed7aa;">
                            <h4 style="font-weight: bold; color: #d97706; font-size: 0.875rem;">Cardiorenal Syndrome
                            </h4>
                            <p style="color: #d97706; font-size: 0.75rem; margin: 0;">Worsening renal function with
                                aggressive diuresis</p>
                        </div>
                    </div>
                </div>

                <div class="nav-buttons">
                    <button class="btn btn-secondary" data-on-click="prevSlide()"><i class="fas fa-arrow-left"></i>
                        Previous</button>
                    <button class="btn" data-on-click="nextSlide()">Next: COPD Exacerbation <i
                            class="fas fa-arrow-right"></i></button>
                </div>
            </div>
        </div>
    </div>

    <!-- Slide 8: COPD Exacerbation -->
    <div class="slide" id="slide8">
        <div class="container">
            <div class="header">
                <h1>COPD Exacerbation</h1>
                <p>Management of Acute Respiratory Failure</p>
            </div>
            <div class="content">
                <h2 class="section-title">GOLD Criteria and Treatment Algorithm</h2>

                <div
                    style="background: linear-gradient(135deg, rgba(14, 165, 233, 0.1), rgba(14, 165, 233, 0.2)); padding: 2rem; border-radius: 1rem; border: 2px solid #0ea5e9; margin-bottom: 2rem;">
                    <div style="text-align: center; margin-bottom: 2rem;">
                        <div
                            style="width: 6rem; height: 6rem; background: linear-gradient(135deg, #0ea5e9, #0284c7); border-radius: 50%; display: flex; align-items: center; justify-content: center; margin: 0 auto; box-shadow: 0 10px 25px rgba(14, 165, 233, 0.3); border: 4px solid white;">
                            <i class="fas fa-lungs" style="color: white; font-size: 2.5rem;"></i>
                        </div>
                        <h3 style="font-weight: bold; font-size: 1.5rem; color: #0284c7; margin-bottom: 0.5rem;">COPD
                            Exacerbation Severity</h3>
                        <p style="color: #0284c7; font-size: 1rem;">Based on symptoms and respiratory status</p>
                    </div>

                    <div
                        style="display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 1.5rem;">
                        <div
                            style="background: var(--light); padding: 1.5rem; border-radius: 0.75rem; border: 2px solid #dcfce7; position: relative;">
                            <div
                                style="position: absolute; top: -10px; left: 10px; background: #22c55e; color: white; padding: 0.25rem 0.75rem; border-radius: 9999px; font-size: 0.75rem; font-weight: bold;">
                                Mild</div>
                            <div style="margin-top: 1rem;">
                                <h4 style="font-weight: bold; color: #16a34a; margin-bottom: 0.5rem;">Increased dyspnea,
                                    sputum</h4>
                                <ul style="color: #16a34a; font-size: 0.875rem; list-style: none; padding: 0;">
                                    <li style="margin-bottom: 0.25rem;">• Outpatient management</li>
                                    <li style="margin-bottom: 0.25rem;">• Short-acting bronchodilators</li>
                                    <li>• Oral steroids, antibiotics if indicated</li>
                                </ul>
                            </div>
                        </div>

                        <div
                            style="background: var(--light); padding: 1.5rem; border-radius: 0.75rem; border: 2px solid #fed7aa; position: relative;">
                            <div
                                style="position: absolute; top: -10px; left: 10px; background: #f97316; color: white; padding: 0.25rem 0.75rem; border-radius: 9999px; font-size: 0.75rem; font-weight: bold;">
                                Moderate</div>
                            <div style="margin-top: 1rem;">
                                <h4 style="font-weight: bold; color: #ea580c; margin-bottom: 0.5rem;">Worsening
                                    symptoms, ED visit</h4>
                                <ul style="color: #ea580c; font-size: 0.875rem; list-style: none; padding: 0;">
                                    <li style="margin-bottom: 0.25rem;">• Controlled oxygen targeting SpO2 88-92%</li>
                                    <li style="margin-bottom: 0.25rem;">• Systemic corticosteroids</li>
                                    <li>• Antibiotics if infection suspected</li>
                                </ul>
                            </div>
                        </div>

                        <div
                            style="background: var(--light); padding: 1.5rem; border-radius: 0.75rem; border: 2px solid #fecaca; position: relative;">
                            <div
                                style="position: absolute; top: -10px; left: 10px; background: #ef4444; color: white; padding: 0.25rem 0.75rem; border-radius: 9999px; font-size: 0.75rem; font-weight: bold;">
                                Severe</div>
                            <div style="margin-top: 1rem;">
                                <h4 style="font-weight: bold; color: #dc2626; margin-bottom: 0.5rem;">Respiratory
                                    failure, ICU admission</h4>
                                <ul style="color: #dc2626; font-size: 0.875rem; list-style: none; padding: 0;">
                                    <li style="margin-bottom: 0.25rem;">• Non-invasive ventilation</li>
                                    <li style="margin-bottom: 0.25rem;">• Intubation if NIV fails</li>
                                    <li>• Vasopressors if shock</li>
                                </ul>
                            </div>
                        </div>
                    </div>
                </div>

                <div
                    style="background: linear-gradient(135deg, rgba(34, 197, 94, 0.1), rgba(22, 163, 74, 0.2)); padding: 1.5rem; border-radius: 1rem; border: 2px solid #22c55e;">
                    <h3
                        style="font-weight: bold; color: #16a34a; margin-bottom: 0.75rem; display: flex; align-items: center;">
                        <i class="fas fa-pills" style="margin-right: 0.5rem;"></i>
                        Pharmacologic Management
                    </h3>
                    <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(180px, 1fr)); gap: 1rem;">
                        <div
                            style="background: var(--light); padding: 1rem; border-radius: 0.5rem; border: 2px solid #dcfce7;">
                            <h4 style="font-weight: bold; color: #16a34a; font-size: 0.875rem;">Bronchodilators</h4>
                            <p style="color: #16a34a; font-size: 0.75rem; margin: 0;">Albuterol/ipratropium nebulizers
                            </p>
                        </div>
                        <div
                            style="background: var(--light); padding: 1rem; border-radius: 0.5rem; border: 2px solid #dcfce7;">
                            <h4 style="font-weight: bold; color: #16a34a; font-size: 0.875rem;">Steroids</h4>
                            <p style="color: #16a34a; font-size: 0.75rem; margin: 0;">Prednisone 40mg PO x5 days</p>
                        </div>
                        <div
                            style="background: var(--light); padding: 1rem; border-radius: 0.5rem; border: 2px solid #dcfce7;">
                            <h4 style="font-weight: bold; color: #16a34a; font-size: 0.875rem;">Antibiotics</h4>
                            <p style="color: #16a34a; font-size: 0.75rem; margin: 0;">Azithromycin or augmentin</p>
                        </div>
                        <div
                            style="background: var(--light); padding: 1rem; border-radius: 0.5rem; border: 2px solid #dcfce7;">
                            <h4 style="font-weight: bold; color: #16a34a; font-size: 0.875rem;">Ventilatory Support</h4>
                            <p style="color: #16a34a; font-size: 0.75rem; margin: 0;">Use NIV early for hypercapnic respiratory failure</p>
                        </div>
                    </div>
                </div>

                <div
                    style="background: linear-gradient(135deg, rgba(239, 68, 68, 0.1), rgba(220, 38, 38, 0.2)); padding: 1.5rem; border-radius: 1rem; border: 2px solid #ef4444;">
                    <h3
                        style="font-weight: bold; color: #dc2626; margin-bottom: 0.75rem; display: flex; align-items: center;">
                        <i class="fas fa-exclamation-triangle" style="margin-right: 0.5rem;"></i>
                        Respiratory Failure Criteria
                    </h3>
                    <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 1rem;">
                        <div
                            style="background: var(--light); padding: 1rem; border-radius: 0.5rem; border: 2px solid #fecaca;">
                            <h4 style="font-weight: bold; color: #dc2626; font-size: 0.875rem;">pH &lt; 7.35</h4>
                                    <p style="color: #dc2626; font-size: 0.75rem; margin: 0;">Acute respiratory acidosis
                                    </p>
                        </div>
                        <div
                            style="background: var(--light); padding: 1rem; border-radius: 0.5rem; border: 2px solid #fecaca;">
                            <h4 style="font-weight: bold; color: #dc2626; font-size: 0.875rem;">PaCO2 > 45 mmHg</h4>
                            <p style="color: #dc2626; font-size: 0.75rem; margin: 0;">Hypercapnia with acidosis</p>
                        </div>
                        <div
                            style="background: var(--light); padding: 1rem; border-radius: 0.5rem; border: 2px solid #fecaca;">
                            <h4 style="font-weight: bold; color: #dc2626; font-size: 0.875rem;">RR > 30/min</h4>
                            <p style="color: #dc2626; font-size: 0.75rem; margin: 0;">Severe respiratory distress</p>
                        </div>
                    </div>
                </div>

                <div class="nav-buttons">
                    <button class="btn btn-secondary" data-on-click="prevSlide()"><i class="fas fa-arrow-left"></i>
                        Previous</button>
                    <button class="btn" data-on-click="nextSlide()">Next: Asthma Exacerbation <i
                            class="fas fa-arrow-right"></i></button>
                </div>
            </div>
        </div>
    </div>

    <!-- Slides 9-20: More Content Slides -->
    <!-- Slide 9: Asthma Exacerbation -->
    <div class="slide" id="slide9">
        <div class="container">
            <div class="header">
                <h1>Asthma Exacerbation</h1>
                <p>Acute Severe Asthma Management</p>
            </div>
            <div class="content">
                <h2 class="section-title">GINA-Based Asthma Severity Assessment</h2>
                <p style="text-align: center; color: #0284c7; font-size: 1.1rem; margin-bottom: 2rem;">Life-threatening
                    features require immediate intervention</p>

                <div
                    style="display: grid; grid-template-columns: repeat(auto-fit, minmax(250px, 1fr)); gap: 1.5rem; margin-bottom: 2rem;">
                    <div
                        style="background: linear-gradient(135deg, rgba(245, 158, 11, 0.1), rgba(217, 119, 6, 0.2)); padding: 1.5rem; border-radius: 1rem; border: 2px solid #f59e0b;">
                        <h3
                            style="font-weight: bold; color: #d97706; margin-bottom: 0.75rem; display: flex; align-items: center;">
                            <i class="fas fa-exclamation-triangle" style="margin-right: 0.5rem;"></i>
                            Moderate Exacerbation
                        </h3>
                        <ul style="color: #d97706; list-style: none; padding: 0; font-size: 0.9rem;">
                            <li style="margin-bottom: 0.25rem;">• PEF 50-75% of best</li>
                            <li style="margin-bottom: 0.25rem;">• Increasing symptoms</li>
                            <li>• No immediate danger features</li>
                        </ul>
                    </div>

                    <div
                        style="background: linear-gradient(135deg, rgba(239, 68, 68, 0.1), rgba(220, 38, 38, 0.2)); padding: 1.5rem; border-radius: 1rem; border: 2px solid #ef4444;">
                        <h3
                            style="font-weight: bold; color: #dc2626; margin-bottom: 0.75rem; display: flex; align-items: center;">
                            <i class="fas fa-skull-crossbones" style="margin-right: 0.5rem;"></i>
                            Life-Threatening
                        </h3>
                        <ul style="color: #dc2626; list-style: none; padding: 0; font-size: 0.9rem;">
                            <li style="margin-bottom: 0.25rem;">• Silent chest, cyanosis</li>
                            <li style="margin-bottom: 0.25rem;">• PEF &lt; 33% predicted</li>
                            <li>• Exhaustion, confusion</li>
                        </ul>
                    </div>
                </div>

                <div
                    style="background: linear-gradient(135deg, rgba(14, 165, 233, 0.1), rgba(14, 165, 233, 0.2)); padding: 1.5rem; border-radius: 1rem; border: 2px solid #0ea5e9;">
                    <h3
                        style="font-weight: bold; color: #0284c7; margin-bottom: 0.75rem; display: flex; align-items: center;">
                        <i class="fas fa-pills" style="margin-right: 0.5rem;"></i>
                        Stepwise Emergency Management
                    </h3>
                    <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(180px, 1fr)); gap: 1rem;">
                        <div
                            style="background: var(--light); padding: 1rem; border-radius: 0.5rem; border: 2px solid #bae6fd;">
                            <h4 style="font-weight: bold; color: #0284c7; font-size: 0.875rem;">High-Flow Oxygen</h4>
                            <p style="color: #0284c7; font-size: 0.75rem; margin: 0;">Maintain SpO2 >94%</p>
                        </div>
                        <div
                            style="background: var(--light); padding: 1rem; border-radius: 0.5rem; border: 2px solid #bae6fd;">
                            <h4 style="font-weight: bold; color: #0284c7; font-size: 0.875rem;">Nebulized Albuterol</h4>
                            <p style="color: #0284c7; font-size: 0.75rem; margin: 0;">Continuous or frequent dosing</p>
                        </div>
                        <div
                            style="background: var(--light); padding: 1rem; border-radius: 0.5rem; border: 2px solid #bae6fd;">
                            <h4 style="font-weight: bold; color: #0284c7; font-size: 0.875rem;">Systemic Steroids</h4>
                            <p style="color: #0284c7; font-size: 0.75rem; margin: 0;">Prednisone 40-60mg PO</p>
                        </div>
                        <div
                            style="background: var(--light); padding: 1rem; border-radius: 0.5rem; border: 2px solid #bae6fd;">
                            <h4 style="font-weight: bold; color: #0284c7; font-size: 0.875rem;">Magnesium Sulfate</h4>
                            <p style="color: #0284c7; font-size: 0.75rem; margin: 0;">IV 2g over 20 minutes</p>
                        </div>
                    </div>
                </div>

                <div class="nav-buttons">
                    <button class="btn btn-secondary" data-on-click="prevSlide()"><i class="fas fa-arrow-left"></i>
                        Previous</button>
                    <button class="btn" data-on-click="nextSlide()">Next: Pneumonia <i
                            class="fas fa-arrow-right"></i></button>
                </div>
            </div>
        </div>
    </div>

    <!-- Slides 10-20: Focused diagnostic and management scenarios -->

    <!-- Slide 10: Pneumonia -->
    <div class="slide" id="slide10">
        <div class="container">
            <div class="header">
                <h1>Community-Acquired Pneumonia</h1>
                <p>Diagnosis and CURB-65 Assessment</p>
            </div>
            <div class="content">
                <h2 class="section-title">CAP Management: ATS/IDSA Guideline-Based Approach</h2>
                <div
                    style="background: linear-gradient(135deg, rgba(34, 197, 94, 0.1), rgba(22, 163, 74, 0.2)); padding: 1.5rem; border-radius: 1rem; border: 2px solid #22c55e; margin-bottom: 1.5rem;">
                    <h3 style="font-weight: bold; color: #16a34a; margin-bottom: 0.75rem;">CURB-65 Score for Severity
                    </h3>
                    <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(150px, 1fr)); gap: 1rem;">
                        <div
                            style="background: var(--light); padding: 0.75rem; border-radius: 0.5rem; text-align: center;">
                            <div style="font-weight: bold; color: #16a34a;">C</div>
                            <div style="font-size: 0.75rem; color: #16a34a;">Confusion (1 point)</div>
                        </div>
                        <div
                            style="background: var(--light); padding: 0.75rem; border-radius: 0.5rem; text-align: center;">
                            <div style="font-weight: bold; color: #16a34a;">U</div>
                            <div style="font-size: 0.75rem; color: #16a34a;">Urea >7 mmol/L (1)</div>
                        </div>
                        <div
                            style="background: var(--light); padding: 0.75rem; border-radius: 0.5rem; text-align: center;">
                            <div style="font-weight: bold; color: #16a34a;">R</div>
                            <div style="font-size: 0.75rem; color: #16a34a;">RR ≥30/min (1)</div>
                        </div>
                        <div
                            style="background: var(--light); padding: 0.75rem; border-radius: 0.5rem; text-align: center;">
                            <div style="font-weight: bold; color: #16a34a;">B</div>
                            <div style="font-size: 0.75rem; color: #16a34a;">BP &lt;90 /60 (1)</div>
                            </div>
                            <div
                                style="background: var(--light); padding: 0.75rem; border-radius: 0.5rem; text-align: center;">
                                <div style="font-weight: bold; color: #16a34a;">65</div>
                                <div style="font-size: 0.75rem; color: #16a34a;">Age ≥65 (1)</div>
                            </div>
                        </div>
                    </div>
                    <div
                        style="display: grid; grid-template-columns: repeat(auto-fit, minmax(250px, 1fr)); gap: 1.5rem;">
                        <div
                            style="background: var(--light); padding: 1.5rem; border-radius: 0.75rem; border: 2px solid #22c55e;">
                            <h4 style="font-weight: bold; color: #16a34a; margin-bottom: 0.5rem;">Score 0-1: Outpatient
                            </h4>
                            <p style="color: #16a34a; font-size: 0.875rem;">Amoxicillin 500mg TID or doxycycline 100mg
                                BID</p>
                        </div>
                        <div
                            style="background: var(--light); padding: 1.5rem; border-radius: 0.75rem; border: 2px solid #f59e0b;">
                            <h4 style="font-weight: bold; color: #d97706; margin-bottom: 0.5rem;">Score 2: Short
                                Admission</h4>
                            <p style="color: #d97706; font-size: 0.875rem;">Augmentin or respiratory fluoroquinolone</p>
                        </div>
                        <div
                            style="background: var(--light); padding: 1.5rem; border-radius: 0.75rem; border: 2px solid #ef4444;">
                            <h4 style="font-weight: bold; color: #dc2626; margin-bottom: 0.5rem;">Score 3-5: ICU
                                Admission</h4>
                            <p style="color: #dc2626; font-size: 0.875rem;">Combination therapy, consider Pseudomonas
                                coverage</p>
                        </div>
                    </div>
                    <div class="nav-buttons">
                        <button class="btn btn-secondary" data-on-click="prevSlide()"><i class="fas fa-arrow-left"></i>
                            Previous</button>
                        <button class="btn" data-on-click="nextSlide()">Next: Pulmonary Embolism <i
                                class="fas fa-arrow-right"></i></button>
                    </div>
                </div>
            </div>
        </div>

        <!-- Slide 11: Pulmonary Embolism -->
        <div class="slide" id="slide11">
            <div class="container">
                <div class="header">
                    <h1>Pulmonary Embolism</h1>
                    <p>Diagnosis and Risk Stratification</p>
                </div>
                <div class="content">
                    <h2 class="section-title">PE Wells Score and Management</h2>
                    <div
                        style="background: linear-gradient(135deg, rgba(239, 68, 68, 0.1), rgba(220, 38, 38, 0.2)); padding: 2rem; border-radius: 1rem; border: 2px solid #ef4444; margin-bottom: 2rem;">
                        <div style="text-align: center; margin-bottom: 2rem;">
                            <div
                                style="width: 6rem; height: 6rem; background: linear-gradient(135deg, #ef4444, #dc2626); border-radius: 50%; display: flex; align-items: center; justify-content: center; margin: 0 auto; box-shadow: 0 10px 25px rgba(239, 68, 68, 0.3); border: 4px solid white;">
                                <i class="fas fa-lungs" style="color: white; font-size: 2.5rem;"></i>
                            </div>
                            <h3 style="font-weight: bold; font-size: 1.5rem; color: #dc2626; margin-bottom: 0.5rem;">PE
                                Risk Stratification</h3>
                            <p style="color: #dc2626; font-size: 1rem;">Wells Score + Clinical Assessment</p>
                        </div>
                        <div
                            style="display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 1.5rem;">
                            <div
                                style="background: var(--light); padding: 1.5rem; border-radius: 0.75rem; border: 2px solid #fecaca;">
                                <h4 style="font-weight: bold; color: #dc2626; margin-bottom: 0.5rem;">Wells Score &gt;4:
                                    PE Likely</h4>
                                <ul style="color: #dc2626; font-size: 0.875rem; list-style: none; padding: 0;">
                                    <li>• CTA pulmonary angiogram</li>
                                    <li>• Anticoagulation while awaiting</li>
                                    <li>• Consider thrombolysis if shock</li>
                                </ul>
                            </div>
                            <div
                                style="background: var(--light); padding: 1.5rem; border-radius: 0.75rem; border: 2px solid #fed7aa;">
                                <h4 style="font-weight: bold; color: #ea580c; margin-bottom: 0.5rem;">Wells Score 2-4:
                                    Low/Intermediate Probability</h4>
                                <ul style="color: #ea580c; font-size: 0.875rem; list-style: none; padding: 0;">
                                    <li>• Use D-dimer in low/intermediate probability patients</li>
                                    <li>• CTA if D-dimer is positive or suspicion remains high</li>
                                    <li>• Consider V/Q scan if contraindications</li>
                                </ul>
                            </div>
                            <div
                                style="background: var(--light); padding: 1.5rem; border-radius: 0.75rem; border: 2px solid #dcfce7;">
                                <h4 style="font-weight: bold; color: #16a34a; margin-bottom: 0.5rem;">Wells Score &lt;2:
                                        Low Probability</h4>
                                        <ul style="color: #16a34a; font-size: 0.875rem; list-style: none; padding: 0;">
                                            <li>• PERC first if truly very low risk</li>
                                            <li>• Age-adjusted D-dimer if testing is still indicated</li>
                                            <li>• Negative D-dimer: supports ruling out PE</li>
                                            <li>• Consider other diagnoses</li>
                                        </ul>
                            </div>
                        </div>
                    </div>
                    <div
                        style="background: linear-gradient(135deg, rgba(14, 165, 233, 0.1), rgba(14, 165, 233, 0.2)); padding: 1.5rem; border-radius: 1rem; border: 2px solid #0ea5e9;">
                        <h3 style="font-weight: bold; color: #0284c7; margin-bottom: 0.75rem;">Wells Criteria Components
                        </h3>
                        <div
                            style="display: grid; grid-template-columns: repeat(auto-fit, minmax(180px, 1fr)); gap: 1rem;">
                            <div style="background: var(--light); padding: 1rem; border-radius: 0.5rem;">
                                <h5 style="font-weight: bold; color: #0284c7; font-size: 0.875rem;">Clinical Signs (3
                                    points)</h5>
                                <p style="color: #0284c7; font-size: 0.75rem; margin: 0;">Heart rate >100,
                                    immobilization, surgery</p>
                            </div>
                            <div style="background: var(--light); padding: 1rem; border-radius: 0.5rem;">
                                <h5 style="font-weight: bold; color: #0284c7; font-size: 0.875rem;">Symptoms (3 points)
                                </h5>
                                <p style="color: #0284c7; font-size: 0.75rem; margin: 0;">Hemoptysis, unilateral leg
                                    swelling</p>
                            </div>
                            <div style="background: var(--light); padding: 1rem; border-radius: 0.5rem;">
                                <h5 style="font-weight: bold; color: #0284c7; font-size: 0.875rem;">Risk Factors (1.5
                                    points)</h5>
                                <p style="color: #0284c7; font-size: 0.75rem; margin: 0;">Previous DVT/PE, malignancy
                                </p>
                            </div>
                            <div style="background: var(--light); padding: 1rem; border-radius: 0.5rem;">
                                <h5 style="font-weight: bold; color: #0284c7; font-size: 0.875rem;">Alternative
                                    Diagnosis (3 points)</h5>
                                <p style="color: #0284c7; font-size: 0.75rem; margin: 0;">Less likely than PE</p>
                            </div>
                        </div>
                    </div>
                    <div class="nav-buttons">
                        <button class="btn btn-secondary" data-on-click="prevSlide()"><i class="fas fa-arrow-left"></i>
                            Previous</button>
                        <button class="btn" data-on-click="nextSlide()">Next: Pneumothorax <i
                                class="fas fa-arrow-right"></i></button>
                    </div>
                </div>
            </div>
        </div>


        <!-- Slide 12: Pneumothorax -->
        <div class="slide" id="slide12">
            <div class="container">
                <div class="header">
                    <h1>Pneumothorax</h1>
                    <p>Spontaneous and Traumatic</p>
                </div>
                <div class="content">
                    <h2 class="section-title">Tension vs Simple Pneumothorax</h2>
                    <div
                        style="display: grid; grid-template-columns: repeat(auto-fit, minmax(250px, 1fr)); gap: 1.5rem; margin-bottom: 2rem;">
                        <div
                            style="background: linear-gradient(135deg, rgba(239, 68, 68, 0.1), rgba(220, 38, 38, 0.2)); padding: 1.5rem; border-radius: 1rem; border: 2px solid #ef4444;">
                            <h3 style="font-weight: bold; color: #dc2626; margin-bottom: 0.75rem;">Tension Pneumothorax
                            </h3>
                            <ul style="color: #dc2626; list-style: none; padding: 0;">
                                <li style="margin-bottom: 0.25rem;">• Hypotension, JVD, tracheal deviation</li>
                                <li style="margin-bottom: 0.25rem;">• Needle decompression 2nd ICS MCL</li>
                                <li>• Follow with chest tube</li>
                            </ul>
                        </div>
                        <div
                            style="background: linear-gradient(135deg, rgba(245, 158, 11, 0.1), rgba(217, 119, 6, 0.2)); padding: 1.5rem; border-radius: 1rem; border: 2px solid #f59e0b;">
                            <h3 style="font-weight: bold; color: #d97706; margin-bottom: 0.75rem;">Simple Pneumothorax
                            </h3>
                            <ul style="color: #d97706; list-style: none; padding: 0;">
                                <li style="margin-bottom: 0.25rem;">• &lt;2cm rim: observation</li>
                                <li style="margin-bottom: 0.25rem;">• >2cm rim: aspiration vs tube</li>
                                <li>• Spontaneous: higher recurrence risk</li>
                            </ul>
                        </div>
                    </div>
                    <div class="nav-buttons">
                        <button class="btn btn-secondary" data-on-click="prevSlide()"><i class="fas fa-arrow-left"></i>
                            Previous</button>
                        <button class="btn" data-on-click="nextSlide()">Next: Anaphylaxis <i
                                class="fas fa-arrow-right"></i></button>
                    </div>
                </div>
            </div>
        </div>

        <!-- Slide 13: Anaphylaxis -->
        <div class="slide" id="slide13">
            <div class="container">
                <div class="header">
                    <h1>Anaphylaxis</h1>
                    <p>Severe Allergic Reaction</p>
                </div>
                <div class="content">
                    <h2 class="section-title">ABCDE Management Protocol</h2>
                    <div class="dys-card-danger mb-6">
                        <h3 class="font-bold text-red-700 mb-3">Immediate Actions (0-5 minutes)</h3>
                        <div
                            style="display: grid; grid-template-columns: repeat(auto-fit, minmax(150px, 1fr)); gap: 1rem;">
                            <div class="dys-card-light text-center">
                                <div class="text-2xl mb-2">💉</div>
                                <div class="font-bold text-red-700">IM Epinephrine</div>
                                <div class="text-xs text-red-700">0.3-0.5mg</div>
                            </div>
                            <div class="dys-card-light text-center">
                                <div class="text-2xl mb-2">🫁</div>
                                <div class="font-bold text-red-700">Airway Support</div>
                                <div class="text-xs text-red-700">Position patient</div>
                            </div>
                            <div class="dys-card-light text-center">
                                <div class="text-2xl mb-2">💧</div>
                                <div class="font-bold text-red-700">IV Fluids</div>
                                <div class="text-xs text-red-700">Bolus 500-1000mL</div>
                            </div>
                        </div>
                    </div>
                    <div class="nav-buttons">
                        <button class="btn btn-secondary" data-on-click="prevSlide()"><i class="fas fa-arrow-left"></i>
                            Previous</button>
                        <button class="btn" data-on-click="nextSlide()">Next: Metabolic Acidosis <i
                                class="fas fa-arrow-right"></i></button>
                    </div>
                </div>
            </div>
        </div>

        <!-- Slide 14: Metabolic Acidosis -->
        <div class="slide" id="slide14">
            <div class="container">
                <div class="header">
                    <h1>Metabolic Acidosis</h1>
                    <p>Kussmaul Breathing & DKA</p>
                </div>
                <div class="content">
                    <h2 class="section-title">Anion Gap vs Non-Anion Gap</h2>
                    <div
                        style="display: grid; grid-template-columns: repeat(auto-fit, minmax(250px, 1fr)); gap: 1.5rem; margin-bottom: 2rem;">
                        <div class="dys-card-danger">
                            <h3 class="font-bold text-red-700 mb-3">High Anion Gap (>12)</h3>
                            <ul class="text-red-700 list-none p-0 text-sm">
                                <li class="mb-1">• DKA, lactic acidosis, toxins</li>
                                <li class="mb-1">• Kussmaul breathing</li>
                                <li>• Treat underlying cause</li>
                            </ul>
                        </div>
                        <div class="dys-card-info">
                            <h3 class="font-bold text-sky-700 mb-3">Normal Anion Gap</h3>
                            <ul class="text-sky-700 list-none p-0 text-sm">
                                <li class="mb-1">• Diarrhea, renal failure</li>
                                <li class="mb-1">• Hyperchloremic acidosis</li>
                                <li>• Calculate urine anion gap</li>
                            </ul>
                        </div>
                    </div>
                    <div class="nav-buttons">
                        <button class="btn btn-secondary" data-on-click="prevSlide()"><i class="fas fa-arrow-left"></i>
                            Previous</button>
                        <button class="btn" data-on-click="nextSlide()">Next: Anxiety/Panic <i
                                class="fas fa-arrow-right"></i></button>
                    </div>
                </div>
            </div>
        </div>

        <!-- Slide 15: Anxiety/Panic -->
        <div class="slide" id="slide15">
            <div class="container">
                <div class="header">
                    <h1>Anxiety & Panic Attacks</h1>
                    <p>Hyperventilation Syndrome</p>
                </div>
                <div class="content">
                    <h2 class="section-title">Distinguishing Features</h2>
                    <div class="dys-card-purple">
                        <h3 class="font-bold text-purple-900 mb-3">Organic vs Psychogenic Dyspnea</h3>
                        <div
                            style="display: grid; grid-template-columns: repeat(auto-fit, minmax(180px, 1fr)); gap: 1rem;">
                            <div class="dys-card-light">
                                <h4 class="font-bold text-purple-700 text-sm">Panic Attack</h4>
                                <p class="text-purple-700 text-xs m-0">Acute onset, chest pain, paresthesias, normal
                                    exam</p>
                            </div>
                            <div class="dys-card-light">
                                <h4 class="font-bold text-purple-700 text-sm">Hyperventilation</h4>
                                <p class="text-purple-700 text-xs m-0">Alkalosis, carpopedal spasm, normal O2 sat</p>
                            </div>
                            <div class="dys-card-light">
                                <h4 class="font-bold text-purple-700 text-sm">Management</h4>
                                <p class="text-purple-700 text-xs m-0">Reassurance, paper bag if tetany, benzodiazepines
                                </p>
                            </div>
                        </div>
                    </div>
                    <div class="nav-buttons">
                        <button class="btn btn-secondary" data-on-click="prevSlide()"><i class="fas fa-arrow-left"></i>
                            Previous</button>
                        <button class="btn" data-on-click="nextSlide()">Next: Case Studies <i
                                class="fas fa-arrow-right"></i></button>
                    </div>
                </div>
            </div>
        </div>

        <!-- Slide 16-17: Case Studies -->
        <div class="slide" id="slide16">
            <div class="container">
                <div class="header">
                    <h1>Case Study 1</h1>
                    <p>Acute Heart Failure</p>
                </div>
                <div class="content">
                    <h2 class="section-title">65-year-old male with sudden dyspnea</h2>
                    <div class="dys-card-danger mb-6">
                        <h3 class="font-bold text-red-700 mb-3">Presentation</h3>
                        <p class="text-red-700 m-0">Sudden onset dyspnea at rest, orthopnea, bilateral crackles, S3
                            gallop, BNP 1200 pg/mL</p>
                    </div>
                    <div class="dys-card-success">
                        <h3 class="font-bold text-green-700 mb-3">Management</h3>
                        <p class="text-green-700 m-0">Supplemental oxygen or NIV if hypoxemic/distressed, IV furosemide 80mg, nitroglycerin if BP allows, consider inotropes only if refractory shock is present</p>
                    </div>
                    <div class="nav-buttons">
                        <button class="btn btn-secondary" data-on-click="prevSlide()"><i class="fas fa-arrow-left"></i>
                            Previous</button>
                        <button class="btn" data-on-click="nextSlide()">Next: Case Study 2 <i
                                class="fas fa-arrow-right"></i></button>
                    </div>
                </div>
            </div>
        </div>

        <div class="slide" id="slide17">
            <div class="container">
                <div class="header">
                    <h1>Case Study 2</h1>
                    <p>COPD Exacerbation</p>
                </div>
                <div class="content">
                    <h2 class="section-title">72-year-old female with COPD history</h2>
                    <div class="dys-card-info mb-6">
                        <h3 class="font-bold text-sky-700 mb-3">Presentation</h3>
                        <p class="text-sky-700 m-0">Increased cough, green sputum, RR 28/min, SpO2 88%, ABG: pH 7.28,
                            PaCO2 55</p>
                    </div>
                    <div class="dys-card-success">
                        <h3 class="font-bold text-green-700 mb-3">Management</h3>
                        <p class="text-green-700 m-0">Nebulized albuterol/ipratropium, prednisone 40mg PO, azithromycin,
                            consider NIV if pH remains low</p>
                    </div>
                    <div class="nav-buttons">
                        <button class="btn btn-secondary" data-on-click="prevSlide()"><i class="fas fa-arrow-left"></i>
                            Previous</button>
                        <button class="btn" data-on-click="nextSlide()">Next: Key Takeaways <i
                                class="fas fa-arrow-right"></i></button>
                    </div>
                </div>
            </div>
        </div>

        <!-- Slide 18: Key Takeaways -->
        <div class="slide" id="slide18">
            <div class="container">
                <div class="header">
                    <h1>Key Takeaways</h1>
                    <p>Emergency Dyspnea Management</p>
                </div>
                <div class="content">
                    <h2 class="section-title">Critical Concepts</h2>
                    <div
                        style="display: grid; grid-template-columns: repeat(auto-fit, minmax(300px, 1fr)); gap: 1.5rem; margin-bottom: 2rem;">
                        <div class="dys-card-info">
                            <h3 class="font-bold text-sky-700 mb-3">Assessment</h3>
                            <ul class="text-sky-700 list-none p-0 text-sm">
                                <li class="mb-1">• ABCDE approach within 5 minutes</li>
                                <li class="mb-1">• OPQRST for symptom analysis</li>
                                <li>• Vital signs + oxygen saturation</li>
                            </ul>
                        </div>
                        <div class="dys-card-success">
                            <h3 class="font-bold text-green-700 mb-3">Diagnostics</h3>
                            <ul class="text-green-700 list-none p-0 text-sm">
                                <li class="mb-1">• ECG for all acute dyspnea</li>
                                <li class="mb-1">• Chest X-ray + labs</li>
                                <li>• Advanced imaging as indicated</li>
                            </ul>
                        </div>
                    </div>
                    <div class="dys-card-danger">
                        <h3 class="font-bold text-red-700 mb-3">Don't Miss</h3>
                        <div
                            style="display: grid; grid-template-columns: repeat(auto-fit, minmax(180px, 1fr)); gap: 1rem;">
                            <div class="dys-card-light border-red-300">
                                <h4 class="font-bold text-red-700 text-sm">Tension Pneumothorax</h4>
                                <p class="text-red-700 text-xs m-0">Needle decompression</p>
                            </div>
                            <div class="dys-card-light border-red-300">
                                <h4 class="font-bold text-red-700 text-sm">Massive PE</h4>
                                <p class="text-red-700 text-xs m-0">Thrombolytics</p>
                            </div>
                            <div class="dys-card-light border-red-300">
                                <h4 class="font-bold text-red-700 text-sm">Cardiac Tamponade</h4>
                                <p class="text-red-700 text-xs m-0">Pericardiocentesis</p>
                            </div>
                            <div class="dys-card-light border-red-300">
                                <h4 class="font-bold text-red-700 text-sm">Severe Acidosis</h4>
                                <p class="text-red-700 text-xs m-0">Treat underlying cause</p>
                            </div>
                        </div>
                    </div>
                    <div class="nav-buttons">
                        <button class="btn btn-secondary" data-on-click="prevSlide()"><i class="fas fa-arrow-left"></i>
                            Previous</button>
                        <button class="btn" data-on-click="nextSlide()">Next: MCQ Assessment <i
                                class="fas fa-arrow-right"></i></button>
                    </div>
                </div>
            </div>
        </div>

        <!-- Slide 19: MCQ 1 -->
        <div class="slide" id="slide19">
            <div class="container">
                <div class="header">
                    <h1>Question 1</h1>
                    <p>MCQ Assessment</p>
                </div>
                <div class="content">
                    <h2 class="section-title">Clinical Scenario</h2>
                    <p class="text-lg mb-6">A 68-year-old male presents with acute dyspnea. He has orthopnea, bilateral
                        crackles, and a BNP of 1,200 pg/mL. ECG shows sinus tachycardia but no ischemia. What is the
                        most likely diagnosis?</p>
                    <div class="quiz-options opacity-100 transition-opacity duration-300">
                        <div class="quiz-option" data-on-click="selectQuizAnswer(this, 0, 1)">A) COPD exacerbation</div>
                        <div class="quiz-option" data-on-click="selectQuizAnswer(this, 1, 1)">B) Acute heart failure
                        </div>
                        <div class="quiz-option" data-on-click="selectQuizAnswer(this, 2, 1)">C) Pulmonary embolism
                        </div>
                        <div class="quiz-option" data-on-click="selectQuizAnswer(this, 3, 1)">D) Pneumonia</div>
                    </div>
                    <div id="quizExplanation1" class="quiz-explanation mt-6" style="display: none;">
                        <h4>Correct! Acute heart failure</h4>
                        <p>The combination of orthopnea, bilateral crackles, S3 gallop, and elevated BNP strongly
                            suggests acute heart failure.</p>
                    </div>
                    <div class="nav-buttons">
                        <button class="btn btn-secondary" data-on-click="prevSlide()"><i class="fas fa-arrow-left"></i>
                            Previous</button>
                        <button class="btn" data-on-click="nextSlide()" id="nextBtn1" style="display: none;">Next
                            Question <i class="fas fa-arrow-right"></i></button>
                    </div>
                </div>
            </div>
        </div>

        <!-- Slide 20: MCQ 2 -->
        <div class="slide" id="slide20">
            <div class="container">
                <div class="header">
                    <h1>Question 2</h1>
                    <p>MCQ Assessment</p>
                </div>
                <div class="content">
                    <h2 class="section-title">Clinical Scenario</h2>
                    <p class="text-lg mb-6">A 45-year-old female presents with sudden onset pleuritic chest pain and
                        dyspnea. She has tachycardia and hypoxemia. Wells score is 6. What is the most appropriate next
                        step?</p>
                    <div class="quiz-options opacity-100 transition-opacity duration-300">
                        <div class="quiz-option" data-on-click="selectQuizAnswer(this, 0, 2)">A) CT pulmonary angiogram
                        </div>
                        <div class="quiz-option" data-on-click="selectQuizAnswer(this, 1, 2)">B) D-dimer testing</div>
                        <div class="quiz-option" data-on-click="selectQuizAnswer(this, 2, 2)">C) Echocardiogram</div>
                        <div class="quiz-option" data-on-click="selectQuizAnswer(this, 3, 2)">D) Bronchoscopy</div>
                    </div>
                    <div id="quizExplanation2" class="quiz-explanation mt-6" style="display: none;">
                        <h4>Correct! CT pulmonary angiogram</h4>
                        <p>With a Wells score &gt; 4 (High Probability), CTPA is the diagnostic test of choice. D-dimer
                            is better for ruling out low-probability cases.</p>
                    </div>
                    <div class="nav-buttons">
                        <button class="btn btn-secondary" data-on-click="prevSlide()"><i class="fas fa-arrow-left"></i>
                            Previous</button>
                        <button class="btn" data-on-click="nextSlide()" id="nextBtn2" style="display: none;">Next
                            Question <i class="fas fa-arrow-right"></i></button>
                    </div>
                </div>
            </div>
        </div>

        <!-- Slide 21: MCQ 3 -->
        <div class="slide" id="slide21">
            <div class="container">
                <div class="header">
                    <h1>Question 3</h1>
                    <p>MCQ Assessment</p>
                </div>
                <div class="content">
                    <h2 class="section-title">Clinical Scenario</h2>
                    <p class="text-lg mb-6">A 72-year-old male with known COPD presents with increased dyspnea, cough,
                        and green sputum. ABG shows pH 7.28, PaCO2 55 mmHg. What is the most appropriate management?</p>
                    <div class="quiz-options opacity-100 transition-opacity duration-300">
                        <div class="quiz-option" data-on-click="selectQuizAnswer(this, 0, 3)">A) Oral antibiotics only
                        </div>
                        <div class="quiz-option" data-on-click="selectQuizAnswer(this, 1, 3)">B) Inhaled bronchodilators
                            only
                        </div>
                        <div class="quiz-option" data-on-click="selectQuizAnswer(this, 2, 3)">C) Systemic steroids +
                            antibiotics + bronchodilators</div>
                        <div class="quiz-option" data-on-click="selectQuizAnswer(this, 3, 3)">D) Immediate intubation
                        </div>
                    </div>
                    <div id="quizExplanation3" class="quiz-explanation mt-6" style="display: none;">
                        <h4>Correct! Systemic steroids + antibiotics + bronchodilators</h4>
                        <p>COPD exacerbations with respiratory acidosis (pH &lt; 7.35, CO2 &gt; 45) require
                            comprehensive treatment including bronchodilators, systemic steroids, antibiotics, and often
                            NIV (BiPAP) if pH remains low.</p>
                    </div>
                    <div class="nav-buttons">
                        <button class="btn btn-secondary" data-on-click="prevSlide()"><i class="fas fa-arrow-left"></i>
                            Previous</button>
                        <button class="btn" data-on-click="nextSlide()" id="nextBtn3" style="display: none;">Next
                            Question <i class="fas fa-arrow-right"></i></button>
                    </div>
                </div>
            </div>
        </div>

        <!-- Slide 22: MCQ 4 -->
        <div class="slide" id="slide22">
            <div class="container">
                <div class="header">
                    <h1>Question 4</h1>
                    <p>MCQ Assessment</p>
                </div>
                <div class="content">
                    <h2 class="section-title">Clinical Scenario</h2>
                    <p class="text-lg mb-6">A 35-year-old female presents with acute dyspnea after a long airplane
                        flight. She has unilateral leg swelling and tachycardia. What is the most likely diagnosis?</p>
                    <div class="quiz-options opacity-100 transition-opacity duration-300">
                        <div class="quiz-option" data-on-click="selectQuizAnswer(this, 0, 4)">A) Acute heart failure
                        </div>
                        <div class="quiz-option" data-on-click="selectQuizAnswer(this, 1, 4)">B) Pulmonary embolism
                        </div>
                        <div class="quiz-option" data-on-click="selectQuizAnswer(this, 2, 4)">C) Pneumonia</div>
                        <div class="quiz-option" data-on-click="selectQuizAnswer(this, 3, 4)">D) Asthma exacerbation
                        </div>
                    </div>
                    <div id="quizExplanation4" class="quiz-explanation mt-6" style="display: none;">
                        <h4>Correct! Pulmonary embolism</h4>
                        <p>Unilateral leg swelling (DVT signs) combined with acute dyspnea after prolonged travel is a
                            classic presentation for Pulmonary Embolism.</p>
                    </div>
                    <div class="nav-buttons">
                        <button class="btn btn-secondary" data-on-click="prevSlide()"><i class="fas fa-arrow-left"></i>
                            Previous</button>
                        <button class="btn" data-on-click="nextSlide()" id="nextBtn4" style="display: none;">Next
                            Question <i class="fas fa-arrow-right"></i></button>
                    </div>
                </div>
            </div>
        </div>

        <!-- Slide 23: MCQ 5 -->
        <div class="slide" id="slide23">
            <div class="container">
                <div class="header">
                    <h1>Question 5</h1>
                    <p>MCQ Assessment</p>
                </div>
                <div class="content">
                    <h2 class="section-title">Clinical Scenario</h2>
                    <p class="text-lg mb-6">A 25-year-old male presents with sudden chest pain and dyspnea after SCUBA
                        diving. He has decreased breath sounds on the right. What is the most likely diagnosis?</p>
                    <div class="quiz-options opacity-100 transition-opacity duration-300">
                        <div class="quiz-option" data-on-click="selectQuizAnswer(this, 0, 5)">A) Myocardial infarction
                        </div>
                        <div class="quiz-option" data-on-click="selectQuizAnswer(this, 1, 5)">B) Pneumothorax</div>
                        <div class="quiz-option" data-on-click="selectQuizAnswer(this, 2, 5)">C) Pulmonary embolism
                        </div>
                        <div class="quiz-option" data-on-click="selectQuizAnswer(this, 3, 5)">D) Aortic dissection</div>
                    </div>
                    <div id="quizExplanation5" class="quiz-explanation mt-6" style="display: none;">
                        <h4>Correct! Pneumothorax (Barotrauma)</h4>
                        <p>Sudden onset pleuritic pain and dyspnea after SCUBA diving (rapid ascent causing barotrauma)
                            coupled with decreased breath sounds strongly indicates a Pneumothorax.</p>
                    </div>
                    <div class="nav-buttons">
                        <button class="btn btn-secondary" data-on-click="prevSlide()"><i class="fas fa-arrow-left"></i>
                            Previous</button>
                        <button class="btn" data-on-click="nextSlide()" id="nextBtn5" style="display: none;">Complete
                            Course
                            <i class="fas fa-trophy"></i></button>
                    </div>
                </div>
            </div>
        </div>
    </div>
    </div>

    <!-- Slide 24: Additional Resources -->
    <div class="slide" id="slide24">
        <div class="container">
            <div class="header">
                <h1>Additional Resources</h1>
                <p>Further Reading & Guidelines</p>
            </div>
            <div class="content">
                <h2 class="section-title">Evidence-Based Practice Resources</h2>
                <div
                    style="display: grid; grid-template-columns: repeat(auto-fit, minmax(250px, 1fr)); gap: 1.5rem; margin-bottom: 2rem;">
                    <div
                        style="background: linear-gradient(135deg, rgba(14, 165, 233, 0.1), rgba(14, 165, 233, 0.2)); padding: 1.5rem; border-radius: 1rem; border: 2px solid #0ea5e9;">
                        <h3 style="font-weight: bold; color: #0284c7; margin-bottom: 0.75rem;">Major Guidance (2026 review)</h3>
                        <ul style="color: #0284c7; list-style: none; padding: 0; font-size: 0.9rem;">
                            <li style="margin-bottom: 0.25rem;">• 2022 AHA/ACC/HFSA heart failure guideline</li>
                            <li style="margin-bottom: 0.25rem;">• GOLD COPD Strategy Report 2026</li>
                            <li style="margin-bottom: 0.25rem;">• GINA 2025 Global Strategy for Asthma Management and Prevention</li>
                            <li>• ATS/IDSA adult community-acquired pneumonia guideline (2019; still current)</li>
                            <li>• 2026 AHA/ACC acute pulmonary embolism guideline</li>
                        </ul>
                    </div>
                    <div
                        style="background: linear-gradient(135deg, rgba(34, 197, 94, 0.1), rgba(22, 163, 74, 0.2)); padding: 1.5rem; border-radius: 1rem; border: 2px solid #22c55e;">
                        <h3 style="font-weight: bold; color: #16a34a; margin-bottom: 0.75rem;">Clinical Tools</h3>
                        <ul style="color: #16a34a; list-style: none; padding: 0; font-size: 0.9rem;">
                            <li style="margin-bottom: 0.25rem;">• Wells Score for PE</li>
                            <li style="margin-bottom: 0.25rem;">• CURB-65 for Pneumonia</li>
                            <li style="margin-bottom: 0.25rem;">• ABCD2 for Stroke Risk</li>
                            <li>• TIMI/HEART Scores</li>
                        </ul>
                    </div>
                </div>
                <div
                    style="background: linear-gradient(135deg, rgba(139, 92, 246, 0.1), rgba(124, 58, 237, 0.2)); padding: 1.5rem; border-radius: 1rem; border: 2px solid #8b5cf6;">
                    <h3 style="font-weight: bold; color: #7c3aed; margin-bottom: 0.75rem;">Patient Education</h3>
                    <ul style="color: #7c3aed; list-style: none; padding: 0; font-size: 0.9rem;">
                        <li style="margin-bottom: 0.25rem;">• Teach inhaler technique for COPD/asthma patients</li>
                        <li style="margin-bottom: 0.25rem;">• Educate on heart failure daily weights</li>
                        <li style="margin-bottom: 0.25rem;">• Smoking cessation counseling</li>
                        <li>• Importance of medication adherence</li>
                    </ul>
                </div>
                <div class="nav-buttons">
                    <button class="btn btn-secondary" data-on-click="prevSlide()"><i class="fas fa-arrow-left"></i>
                        Previous</button>
                    <button class="btn" data-on-click="nextSlide()">Final Assessment <i
                            class="fas fa-arrow-right"></i></button>
                </div>
            </div>
        </div>
    </div>

    <!-- Slide 25: Completion -->
    <div class="slide" id="slide25">
        <div class="container">
            <div class="header">
                <h1>Course Completed!</h1>
                <p>Dyspnea Evaluation - References & Final Assessment</p>
            </div>
            <div class="content">
                <h2 class="section-title">Key Guidelines and Studies</h2>
                <div class="grid grid-cols-2 gap-6 mb-8">
                    <div class="bg-blue-50 p-4 rounded-lg">
                        <h4 class="font-bold text-blue-800">American Thoracic Society</h4>
                        <ul class="space-y-1 text-sm">
                            <li>• Dyspnea Mechanisms</li>
                            <li>• Acute Care Guidelines</li>
                            <li>• Evidence-Based Evaluation</li>
                        </ul>
                    </div>
                    <div class="bg-green-50 p-4 rounded-lg">
                        <h4 class="font-bold text-green-800">European Respiratory Society</h4>
                        <ul class="space-y-1 text-sm">
                            <li>• Acute Breathlessness Management</li>
                            <li>• Non-invasive Ventilation</li>
                            <li>• Ultrasound in Dyspnea</li>
                        </ul>
                    </div>
                </div>

                <div class="text-center">
                    <div class="bg-green-50 p-8 rounded-lg mb-6">
                        <i class="fas fa-trophy text-6xl text-green-600 mb-4"></i>
                        <h2 class="text-2xl font-bold text-green-800 mb-2">Congratulations!</h2>
                        <p class="text-lg text-green-700">You have successfully completed the Evaluation of Dyspnea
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
                                <td style="padding:0.75rem; border-bottom:1px solid #e5e7eb; width:34%;"><strong>Severe distress or hypoxemia</strong></td>
                                <td style="padding:0.75rem; border-bottom:1px solid #e5e7eb;">Stabilize oxygenation and ventilation before narrowing the diagnosis</td>
                            </tr>
                            <tr>
                                <td style="padding:0.75rem; border-bottom:1px solid #e5e7eb; width:34%;"><strong>Obstructive vs cardiogenic pattern</strong></td>
                                <td style="padding:0.75rem; border-bottom:1px solid #e5e7eb;">Use exam, ultrasound, and response to therapy to separate causes</td>
                            </tr>
                            <tr>
                                <td style="padding:0.75rem; border-bottom:1px solid #e5e7eb; width:34%;"><strong>Undifferentiated worsening dyspnea</strong></td>
                                <td style="padding:0.75rem; border-bottom:1px solid #e5e7eb;">Reassess for PE, sepsis, pneumothorax, or silent ACS</td>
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
        const totalSlides = 25;
        let currentQuestion = 0;

        function selectQuizAnswer(element, selectedIndex, questionNumber) {
            const options = element.parentNode.querySelectorAll('.quiz-option');
            const correctAnswers = [1, 0, 2, 1, 1]; // Correct answers for questions 1-5 (0-indexed: B, A, C, B, B)
            const correctIndex = correctAnswers[questionNumber - 1];
            const explanationDiv = document.getElementById('explanation-' + questionNumber) || document.getElementById(`quizExplanation${questionNumber}`);
            const nextBtn = document.getElementById('nextBtn' + questionNumber) || document.getElementById(`nextBtn${questionNumber}`);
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
            if (nextBtn) nextBtn.style.display = 'inline-flex';
        }

        function showCopyrightInfo() {
            alert('© 2026 Emergency Medicine Education Platform\n\nAll content is for educational purposes only and is not intended as medical advice.\n\nCreated by AAliMD 🇸🇦\n\nReferences and guidelines cited are current as of 2026.');
        }

        async function trackProgress(courseName, lessonId) {
            try {
                const response = await fetch('../../student/track_progress.php', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                    },
                    body: JSON.stringify({
                        course_name: courseName,
                        lesson_id: lessonId
                    })
                });
                const data = await response.json();
                console.log('Progress tracked:', data);
            } catch (error) {
                console.error('Error tracking progress:', error);
            }
        }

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

                // Track progress
                trackProgress('Dyspnea', `slide${slideNumber}`);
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

        function loadQuestion() {
            const q = questions[currentQuestion];
            document.getElementById('quizQuestionTitle').textContent = `Question ${currentQuestion + 1} of ${questions.length}`;
            document.getElementById('quizQuestion').textContent = q.question;
            const optionsDiv = document.getElementById('quizOptions');
            optionsDiv.innerHTML = '';
            q.options.forEach((opt, index) => {
                const div = document.createElement('div');
                div.className = 'quiz-option';
                div.innerHTML = `<span class="font-bold mr-3">${String.fromCharCode(65 + index)}.</span> <div>${opt}</div>`;
                div.onclick = () => selectAnswer(div, index, q.correct, q.explanation);
                optionsDiv.appendChild(div);
            });
            document.getElementById('quizExplanation').style.display = 'none';
            document.getElementById('nextBtn').style.display = 'none';
        }

        function selectAnswer(element, index, correctIndex, explanation) {
            const isCorrect = index === correctIndex;
            const options = document.querySelectorAll('.quiz-option');
            element.classList.add('selected');

            if (isCorrect) {
                element.classList.add('correct');
                const explanationDiv = document.getElementById('quizExplanation');
                explanationDiv.innerHTML = `<h4>Explanation</h4><p>${explanation}</p>`;
                explanationDiv.style.display = 'block';
                options.forEach(opt => {
                    opt.classList.add('disabled');
                    opt.onclick = null;
                });
                document.getElementById('nextBtn').style.display = 'inline-flex';
                if (currentQuestion >= questions.length - 1) {
                    document.getElementById('nextBtn').textContent = 'Finish Quiz';
                }
            } else {
                element.classList.add('incorrect');
                element.classList.add('disabled');
                element.onclick = null;
            }
        }

        function nextQuizQuestion() {
            currentQuestion++;
            if (currentQuestion < questions.length) {
                loadQuestion();
            } else {
                // Quiz completed, go to references slide (slide 4)
                showSlide(4);
            }
        }

        function startQuiz() {
            currentQuestion = 0;
            loadQuestion();
            showSlide(3);
        }

        function closeAuthorBox() {
            document.getElementById('author-box').style.display = 'none';
        }

        function resetPresentation() {
            document.querySelectorAll('[id$="-details"]').forEach(container => container.innerHTML = '');
            const authorBox = document.getElementById('author-box');
            if (authorBox) authorBox.style.display = 'flex';
            showSlide(1);
        }

        // Note: Course completion is handled by handleCourseCompletion() which calls window.markCourseAsCompleted()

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
            // Track initial progress
            trackProgress('Dyspnea', 'slide1');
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
