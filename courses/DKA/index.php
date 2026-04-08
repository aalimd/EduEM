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
$courseTitle = 'Emergency DKA Management';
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
    <!-- Google Fonts: Inter -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <!-- Tailwind CSS -->
    <!-- Tailwind CSS --> <!-- Using local production-ready Tailwind CSS -->
    <link rel="stylesheet" href="../../css/tailwind.min.css">
    <script nonce="<?php echo $cspNonce; ?>" src="../../assets/script.js?v=2.4"></script>
    <script nonce="<?php echo $cspNonce; ?>">
        // Instant theme application preventing flash of unstyled content
        if (localStorage.getItem('theme') === 'dark' || (!('theme' in localStorage) && window.matchMedia('(prefers-color-scheme: dark)').matches)) {
            document.documentElement.classList.add('dark-mode');
        }
    </script>
    <style>
        /* CSS Custom Properties for theming */
        :root {
            --primary: #0d9488;
            /* Teal-600 */
            --secondary: #0f766e;
            /* Teal-700 */
            --accent: #14b8a6;
            /* Teal-500 */
            --success: #16a34a;
            --warning: #facc15;
            /* Yellow-400 */
            --info: #0891b2;
            --light: #f8fafc;
            --dark: #1e293b;
            --bg-card-light: white;
            --bg-card-dark: #1e293b;
            --text-main-light: #1e293b;
            --text-main-dark: #f8fafc;
            --course-id:
                <?php echo (int) ($course_id ?? 0); ?>
            ;
        }

        /* Dark Mode Global Styles */
        html.dark-mode {
            background: linear-gradient(135deg, #0f172a 0%, #1e293b 100%);
        }

        .dark-mode body {
            background-color: transparent;
            color: #f8fafc;
        }

        .dark-mode .container {
            background: linear-gradient(145deg, #1e293b, #0f172a);
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.5);
            border: 1px solid #334155;
        }

        .dark-mode .header {
            background: linear-gradient(135deg, #115e59, #0f766e);
        }

        .dark-mode .section-title {
            color: #2dd4bf;
            border-left-color: #2dd4bf;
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



        /* Dark Mode Button Styles handled by course_style.css */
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

        /* Card Classes (Replacing Inline Styles) */
        .dka-card-teal {
            background: linear-gradient(135deg, rgba(13, 148, 136, 0.1), rgba(15, 118, 110, 0.2));
            padding: 1.5rem;
            border-radius: 1rem;
            text-align: center;
            border: 2px solid #0d9488;
        }

        .dka-card-green {
            background: linear-gradient(135deg, rgba(34, 197, 94, 0.1), rgba(22, 163, 74, 0.2));
            padding: 1.5rem;
            border-radius: 1rem;
            text-align: center;
            border: 2px solid #22c55e;
        }

        .dka-card-orange {
            background: linear-gradient(135deg, rgba(245, 158, 11, 0.1), rgba(217, 119, 6, 0.2));
            padding: 1.5rem;
            border-radius: 1rem;
            text-align: center;
            border: 2px solid #f59e0b;
        }

        .dka-card-dka {
            background: linear-gradient(135deg, rgba(239, 68, 68, 0.05), rgba(220, 38, 38, 0.1));
            padding: 2rem;
            border-radius: 1rem;
            border: 2px solid #ef4444;
        }

        .dka-card-hhs {
            background: linear-gradient(135deg, rgba(245, 158, 11, 0.05), rgba(217, 119, 6, 0.1));
            padding: 2rem;
            border-radius: 1rem;
            border: 2px solid #f59e0b;
        }

        /* Generic White Card for DKA */
        .dka-card-white {
            background: white;
            color: #1e293b;
            padding: 1.5rem;
            border-radius: 0.75rem;
            border: 1px solid #e2e8f0;
            transition: all 0.3s ease;
        }

        .dark-mode .dka-card-white {
            background: #1e293b;
            color: #f8fafc;
            border-color: #334155;
        }

        /* Icon Circles */
        .dka-icon-teal {
            width: 4rem;
            height: 4rem;
            background: linear-gradient(135deg, #0d9488, #0f766e);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 1rem;
            box-shadow: 0 8px 16px rgba(13, 148, 136, 0.3);
        }

        .dka-icon-green {
            width: 4rem;
            height: 4rem;
            background: linear-gradient(135deg, #22c55e, #16a34a);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 1rem;
            box-shadow: 0 8px 16px rgba(34, 197, 94, 0.3);
        }

        .dka-icon-orange {
            width: 4rem;
            height: 4rem;
            background: linear-gradient(135deg, #f59e0b, #d97706);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 1rem;
            box-shadow: 0 8px 16px rgba(245, 158, 11, 0.3);
        }

        .dka-icon-red-lg {
            width: 5rem;
            height: 5rem;
            background: linear-gradient(135deg, #ef4444, #dc2626);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto;
            box-shadow: 0 8px 16px rgba(239, 68, 68, 0.3);
        }

        .dka-icon-orange-lg {
            width: 5rem;
            height: 5rem;
            background: linear-gradient(135deg, #f59e0b, #d97706);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto;
            box-shadow: 0 8px 16px rgba(245, 158, 11, 0.3);
        }

        /* Dark Mode Overrides for DKA styles */
        .dark-mode .dka-card-teal {
            background: rgba(13, 148, 136, 0.2);
            border-color: #0d9488;
        }

        .dark-mode .dka-card-green {
            background: rgba(34, 197, 94, 0.2);
            border-color: #22c55e;
        }

        .dark-mode .dka-card-orange {
            background: rgba(245, 158, 11, 0.2);
            border-color: #f59e0b;
        }

        .dark-mode .dka-card-dka {
            background: rgba(239, 68, 68, 0.15);
            border-color: #ef4444;
        }

        .dark-mode .dka-card-hhs {
            background: rgba(245, 158, 11, 0.15);
            border-color: #f59e0b;
        }

        /* Dark Mode Text Overrides */
        .dark-mode h3 {
            color: #f8fafc !important;
        }

        .dark-mode h3[style*="color: #0f766e"] {
            color: #5eead4 !important;
        }

        /* Teal */
        .dark-mode p[style*="color: #0f766e"] {
            color: #99f6e4 !important;
        }

        .dark-mode h3[style*="color: #166534"] {
            color: #86efac !important;
        }

        /* Green */
        .dark-mode p[style*="color: #16a34a"] {
            color: #bbf7d0 !important;
        }

        .dark-mode h3[style*="color: #92400e"] {
            color: #fde047 !important;
        }

        /* Orange/Yellow */
        .dark-mode p[style*="color: #d97706"] {
            color: #fcd34d !important;
        }

        .dark-mode h3[style*="color: #991b1b"] {
            color: #fca5a5 !important;
        }

        /* Red */
        .dark-mode p[style*="color: #dc2626"] {
            color: #f87171 !important;
        }

        /* Generic Utility Overrides for Dark Mode */
        .dark-mode .bg-white {
            background-color: #1e293b !important;
            color: #f8fafc !important;
            border-color: #334155 !important;
        }

        .dark-mode .text-gray-600,
        .dark-mode .text-gray-700,
        .dark-mode .bg-gray-100 {
            background: #334155 !important;
        }

        .dark-mode .text-blue-800,
        .dark-mode .text-blue-700 {
            color: #93c5fd !important;
        }

        .dark-mode .bg-green-50 {
            background-color: rgba(20, 83, 45, 0.3) !important;
            border: 1px solid #22c55e;
        }

        .dark-mode .text-green-800,
        .dark-mode .text-green-700 {
            color: #86efac !important;
        }

        .dark-mode .bg-yellow-50 {
            background-color: rgba(113, 63, 18, 0.3) !important;
            border: 1px solid #eab308;
        }

        .dark-mode .text-yellow-800,
        .dark-mode .text-yellow-700 {
            color: #fde047 !important;
        }

        .dark-mode .bg-red-50 {
            background-color: rgba(127, 29, 29, 0.3) !important;
            border: 1px solid #ef4444;
        }

        .dark-mode .text-red-800,
        .dark-mode .text-red-700 {
            color: #fca5a5 !important;
        }

        .dark-mode .bg-purple-50 {
            background-color: rgba(88, 28, 135, 0.3) !important;
            border: 1px solid #a855f7;
        }

        .dark-mode .text-purple-800,
        .dark-mode .text-purple-700 {
            color: #d8b4fe !important;
        }

        /* Quiz Overrides */
        .dark-mode .quiz-option {
            background-color: #1e293b;
            border-color: #475569;
            color: #e2e8f0;
        }

        .dark-mode .quiz-option:hover {
            border-color: var(--primary);
        }

        .dark-mode .quiz-option.selected.correct {
            background-color: rgba(22, 163, 74, 0.2);
            color: #86efac;
            border-color: #22c55e;
        }

        .dark-mode .quiz-option.selected.incorrect {
            background-color: rgba(220, 38, 38, 0.2);
            color: #fca5a5;
            border-color: #ef4444;
        }

        .dark-mode .quiz-explanation {
            background-color: #0f172a;
            border-left-color: #22d3ee;
            color: #e2e8f0;
        }

        .dark-mode .quiz-explanation h4 {
            color: #67e8f9;
        }

        .dark-mode .nav-buttons button.btn-secondary {
            background-color: #334155;
            color: #e2e8f0;
        }

        .dark-mode .nav-buttons button.btn-secondary:hover {
            background-color: #475569;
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
            box-shadow: 0 12px 24px rgba(194, 65, 12, 0.15);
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
            background: #9a3412;
            /* Orange-800 */
            box-shadow: 0 4px 15px rgba(194, 65, 12, 0.3);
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

        .author-box:hover {
            background: var(--primary);
            color: white;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.15);
            border-color: transparent;
        }

        .author-box a {
            padding: 0.5rem 0.75rem;
            text-decoration: none;
            color: inherit;
            display: block;
        }

        .author-close-btn {
            background: none;
            border: none;
            color: #9ca3af;
            cursor: pointer;
            font-size: 1.2rem;
            padding: 0.5rem;
            line-height: 1;
            font-weight: bold;
            transition: color 0.2s ease;
            border-left: 1px solid #e5e7eb;
        }

        .author-box:hover .author-close-btn {
            color: white;
            border-left-color: rgba(255, 255, 255, 0.3);
        }

        .author-close-btn:hover {
            color: #fee2e2 !important;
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
            box-shadow: 0 4px 12px rgba(13, 148, 136, 0.4);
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
            text-decoration: none;
            z-index: 1002;
            border: 2px solid rgba(255, 255, 255, 0.3);
            transition: all 0.3s ease;
        }

        .forum-btn:hover {
            background: var(--secondary);
            transform: scale(1.1);
            box-shadow: 0 4px 12px rgba(13, 148, 136, 0.4);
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

        .complete-btn:active {
            transform: translateX(-50%) translateY(0);
            transition: all 0.1s ease;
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

    <!-- Slide 1: Emergency DKA Management -->
    <div class="slide active" id="slide1">
        <div class="container">
            <div class="header">
                <h1><i class="fas fa-procedures" style="animation: pulse 2s infinite;"></i>
                    <?php echo htmlspecialchars($courseTitle); ?>
                </h1>
                <p><?php echo htmlspecialchars($courseSubtitle); ?> | <?php echo $courseYear; ?> Edition</p>
            </div>
            <div class="content">
                <h2 class="section-title">The Deadly Duo: DKA & HHS</h2>
                <div
                    style="display: grid; grid-template-columns: repeat(auto-fit, minmax(250px, 1fr)); gap: 1.5rem; margin-bottom: 2rem;">
                    <div class="dka-card-teal">
                        <div class="dka-icon-teal">
                            <i class="fas fa-skull-crossbones" style="color: white; font-size: 1.5rem;"></i>
                        </div>
                        <h3 style="font-weight: bold; font-size: 1.125rem; color: #0f766e; margin-bottom: 0.5rem;">High
                            Mortality</h3>
                        <p style="color: #0f766e; font-size: 0.875rem;">5-10% mortality if untreated - hours matter</p>
                    </div>
                    <div class="dka-card-green">
                        <div class="dka-icon-green">
                            <i class="fas fa-syringe" style="color: white; font-size: 1.5rem;"></i>
                        </div>
                        <h3 style="font-weight: bold; font-size: 1.125rem; color: #166534; margin-bottom: 0.5rem;">
                            Treatable Emergency</h3>
                        <p style="color: #16a34a; font-size: 0.875rem;">90%+ survival with aggressive intervention</p>
                    </div>
                    <div class="dka-card-orange">
                        <div class="dka-icon-orange">
                            <i class="fas fa-clock" style="color: white; font-size: 1.5rem;"></i>
                        </div>
                        <h3 style="font-weight: bold; font-size: 1.125rem; color: #92400e; margin-bottom: 0.5rem;">Time
                            Critical</h3>
                        <p style="color: #d97706; font-size: 0.875rem;">Fluids, insulin, monitoring - the ABCs of DKA
                        </p>
                    </div>
                </div>
                <div style="text-align: center;">
                    <button data-on-click="nextSlide()"
                        style="background: linear-gradient(135deg, #0d9488, #0f766e); color: white; padding: 1rem 2rem; border-radius: 0.75rem; border: none; font-weight: 600; cursor: pointer; transition: all 0.3s ease; box-shadow: 0 4px 12px rgba(13, 148, 136, 0.3);"
                        data-on-mouseover="this.style.transform='translateY(-2px)'; this.style.boxShadow='0 8px 20px rgba(13, 148, 136, 0.4)';"
                        data-on-mouseout="this.style.transform='translateY(0)'; this.style.boxShadow='0 4px 12px rgba(13, 148, 136, 0.3);'">Start
                        DKA Management <i class="fas fa-arrow-right ml-2"></i></button>
                </div>
            </div>
        </div>
    </div>

    <!-- Slide 2: DKA vs HHS Comparison -->
    <div class="slide" id="slide2">
        <div class="container">
            <div class="header">
                <h1>DKA vs HHS: Critical Distinctions</h1>
                <p>Don't Miss the Differences - They Guide Treatment</p>
            </div>
            <div class="content">
                <h2 class="section-title">The Metabolic Emergency Spectrum</h2>

                <div
                    style="display: grid; grid-template-columns: repeat(auto-fit, minmax(350px, 1fr)); gap: 2rem; margin-bottom: 2rem;">
                    <!-- DKA Card -->
                    <div class="dka-card-dka">
                        <div style="text-align: center; margin-bottom: 1.5rem;">
                            <div class="dka-icon-red-lg">
                                <i class="fas fa-fire-alt" style="color: white; font-size: 2rem;"></i>
                            </div>
                            <h3 style="font-weight: bold; font-size: 1.5rem; color: #991b1b; margin-bottom: 0.5rem;">
                                DIABETIC KETOACIDOSIS</h3>
                            <p style="color: #dc2626; font-weight: 500;">"The Acidotic Crisis"</p>
                        </div>

                        <div class="dka-card-white">
                            <h4 class="font-bold text-red-800 mb-3 flex items-center">
                                <i class="fas fa-user-tag text-red-500 mr-2"></i>
                                Patient Profile
                            </h4>
                            <ul class="text-red-600 text-sm list-none p-0">
                                <li class="mb-1">• Younger patients (Type 1 DM)</li>
                                <li class="mb-1">• Acute onset (hours to days)</li>
                                <li class="mb-1">• Precipitated by infection, insulin omission</li>
                                <li>• Often previously undiagnosed DM</li>
                            </ul>
                        </div>

                        <div class="dka-card-white">
                            <h4 class="font-bold text-red-800 mb-3 flex items-center">
                                <i class="fas fa-flask text-red-500 mr-2"></i>
                                Laboratory Findings
                            </h4>
                            <ul class="text-red-600 text-sm list-none p-0">
                                <li class="mb-1">• Glucose: ≥200 mg/dL (often 300-800)</li>
                                <li class="mb-1">• Ketones: Elevated β-hydroxybutyrate preferred; serum/urine ketones if needed</li>
                                <li class="mb-1">• Anion Gap: Often >12 (supports high-gap acidosis; not the sole criterion)</li>
                                <li class="mb-1">• Bicarbonate: &lt;18 mEq/L</li>
                                <li>• pH: &lt;7.3 (severe &lt;7.0)</li>
                            </ul>
                        </div>
                    </div>

                    <!-- HHS Card -->
                    <div class="dka-card-hhs">
                        <div style="text-align: center; margin-bottom: 1.5rem;">
                            <div class="dka-icon-orange-lg">
                                <i class="fas fa-tint" style="color: white; font-size: 2rem;"></i>
                            </div>
                            <h3 style="font-weight: bold; font-size: 1.5rem; color: #92400e; margin-bottom: 0.5rem;">
                                HYPERGLYCEMIC HYPEROSMOLAR STATE</h3>
                            <p style="color: #d97706; font-weight: 500;">"The Dehydration Crisis"</p>
                        </div>

                        <div class="dka-card-white">
                            <h4 class="font-bold text-orange-900 mb-3 flex items-center">
                                <i class="fas fa-user-plus text-yellow-500 mr-2"></i>
                                Patient Profile
                            </h4>
                            <ul class="text-orange-600 text-sm list-none p-0">
                                <li class="mb-1">• Older patients (Type 2 DM)</li>
                                <li class="mb-1">• Insidious onset (days to weeks)</li>
                                <li class="mb-1">• Precipitated by infection, medications</li>
                                <li>• Often has comorbidities</li>
                            </ul>
                        </div>

                        <div class="dka-card-white">
                            <h4 class="font-bold text-orange-900 mb-3 flex items-center">
                                <i class="fas fa-vial text-yellow-500 mr-2"></i>
                                Laboratory Findings
                            </h4>
                            <ul class="text-orange-600 text-sm list-none p-0">
                                <li class="mb-1">• Glucose: >600 mg/dL (often >1000)</li>
                                <li class="mb-1">• Ketones: Small or absent</li>
                                <li class="mb-1">• Anion Gap: Normal (no acidosis)</li>
                                <li class="mb-1">• Serum Osmolarity: >320 mOsm/L</li>
                                <li>• pH: Usually >7.3</li>
                            </ul>
                        </div>
                    </div>
                </div>

                <div class="dka-card-teal">
                    <h4
                        style="font-weight: bold; color: #0f766e; margin-bottom: 0.75rem; display: flex; align-items: center;">
                        <i class="fas fa-brain" style="color: #0d9488; margin-right: 0.75rem;"></i>
                        Why the Difference Matters
                    </h4>
                    <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 1rem;">
                        <div class="dka-card-white">
                            <h5 class="font-bold text-teal-800 text-sm">DKA Treatment</h5>
                            <p class="text-teal-700 text-xs m-0">Insulin + aggressive fluids +
                                potassium</p>
                        </div>
                        <div class="dka-card-white">
                            <h5 class="font-bold text-teal-800 text-sm">HHS Treatment</h5>
                            <p class="text-teal-700 text-xs m-0">Fluids first, insulin second,
                                careful potassium</p>
                        </div>
                        <div class="dka-card-white">
                            <h5 class="font-bold text-teal-800 text-sm">Overlapping Features
                            </h5>
                            <p class="text-teal-700 text-xs m-0">Both require ICU admission, close
                                monitoring</p>
                        </div>
                    </div>
                </div>

                <div class="nav-buttons">
                    <button class="btn btn-secondary" data-on-click="prevSlide()"><i class="fas fa-arrow-left"></i>
                        Previous</button>
                    <button class="btn" data-on-click="nextSlide()">Next: Pathophysiology <i
                            class="fas fa-arrow-right"></i></button>
                </div>
            </div>
        </div>
    </div>
    <!-- Slide 3: Euglycemic DKA -->
    <div class="slide" id="slide3">
        <div class="container">
            <div class="header">
                <h1>Special Consideration: Euglycemic DKA</h1>
                <p>A Dangerous Mimic</p>
            </div>
            <div class="content">
                <h2 class="section-title">Don't Be Fooled By a Normal Glucose!</h2>
                <p class="text-lg text-gray-600 mb-4">Euglycemic DKA (euDKA) is a life-threatening diagnosis
                    characterized by significant metabolic acidosis and ketosis, but with a blood glucose &lt; 200 mg/dL.
                        It's a classic can't-miss diagnosis.</p>
                        <div class="grid grid-cols-2 gap-6">
                            <div class="bg-yellow-50 p-6 rounded-lg">
                                <h3 class="font-bold text-xl mb-3 text-yellow-800"><i class="fas fa-pills mr-2"></i>
                                    Common Triggers</h3>
                                <ul class="icon-list space-y-2">
                                    <li><i class="fas fa-capsules text-yellow-500"></i><strong>SGLT2
                                            Inhibitors:</strong> The most common cause ("-flozin" drugs).</li>
                                    <li><i class="fas fa-wine-bottle text-yellow-500"></i><strong>Alcoholism /
                                            Starvation:</strong> Can lead to alcoholic or starvation ketoacidosis.</li>
                                    <li><i class="fas fa-baby text-yellow-500"></i><strong>Pregnancy:</strong> A state
                                        of relative insulin resistance.</li>
                                </ul>
                            </div>
                            <div class="bg-red-50 p-6 rounded-lg">
                                <h3 class="font-bold text-xl mb-3 text-red-800"><i
                                        class="fas fa-exclamation-triangle mr-2"></i> Clinical Pearl</h3>
                                <p>If a patient on an SGLT2 inhibitor (e.g., Jardiance, Farxiga) presents with nausea,
                                    vomiting, or any signs of illness, you <strong>MUST</strong> check a VBG and
                                    ketones, regardless of their blood sugar. The treatment is the same: fluids and an
                                    insulin drip.</p>
                            </div>
                        </div>
                        <div class="nav-buttons">
                            <button class="btn btn-secondary" data-on-click="prevSlide()"><i class="fas fa-arrow-left"></i>
                                Previous</button>
                            <button class="btn" data-on-click="nextSlide()">Next Step <i
                                    class="fas fa-arrow-right"></i></button>
                        </div>
            </div>
        </div>
    </div>

    <!-- Slide 4: Precipitating Factors -->
    <div class="slide" id="slide4">
        <div class="container">
            <div class="header">
                <h1>Step 1: Find the Trigger</h1>
                <p>Using the "7 I's" Mnemonic</p>
            </div>
            <div class="content">
                <div class="text-center mb-6 text-gray-600 italic bg-gray-100 p-3 rounded-lg">
                    <i class="fas fa-hand-pointer mr-2"></i>Any physiologic stressor can trigger DKA/HHS. Click each
                    card for examples.
                </div>
                <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-4">
                    <div class="icon-card" data-on-click="showDetails('infection')" role="button" tabindex="0"
                        aria-label="View details"><i class="fas fa-bacterium"></i> Infection</div>
                    <div class="icon-card" data-on-click="showDetails('infarction')" role="button" tabindex="0"
                        aria-label="View details"><i class="fas fa-heartbeat"></i> Infarction</div>
                    <div class="icon-card" data-on-click="showDetails('iatrogenic')" role="button" tabindex="0"
                        aria-label="View details"><i class="fas fa-pills"></i> Iatrogenic</div>
                    <div class="icon-card" data-on-click="showDetails('incision')" role="button" tabindex="0"
                        aria-label="View details"><i class="fas fa-procedures"></i> Incision</div>
                    <div class="icon-card" data-on-click="showDetails('intoxication')" role="button" tabindex="0"
                        aria-label="View details"><i class="fas fa-wine-glass-alt"></i> Intoxication</div>
                    <div class="icon-card" data-on-click="showDetails('initial')" role="button" tabindex="0"
                        aria-label="View details"><i class="fas fa-diagnoses"></i> Initial</div>
                    <div class="icon-card" data-on-click="showDetails('insulin')" role="button" tabindex="0"
                        aria-label="View details"><i class="fas fa-syringe"></i> Insulin</div>
                </div>
                <div id="details" class="mt-6 transition-all duration-500"></div>
                <div class="nav-buttons">
                    <button class="btn btn-secondary" data-on-click="prevSlide()"><i class="fas fa-arrow-left"></i>
                        Previous</button>
                    <button class="btn" data-on-click="nextSlide()">Next Step <i class="fas fa-arrow-right"></i></button>
                </div>
            </div>
        </div>
    </div>

    <!-- Slide 5: Initial Management -->
    <div class="slide" id="slide5">
        <div class="container">
            <div class="header">
                <h1>Step 2: Initial Management</h1>
                <p>First Actions & Diagnostics</p>
            </div>
            <div class="content">
                <div class="grid grid-cols-2 gap-8">
                    <div>
                        <h2 class="section-title"><i class="fas fa-first-aid mr-2"></i>Immediate Actions</h2>
                        <ul class="icon-list space-y-2">
                            <li><i class="fas fa-tint text-blue-500"></i> Establish 2 large-bore IVs.</li>
                            <li><i class="fas fa-vial text-green-500"></i> Draw labs (see right).</li>
                            <li><i class="fas fa-heartbeat text-red-500"></i> Place patient on cardiac monitor.</li>
                            <li><i class="fas fa-sticky-note text-yellow-500"></i> Get a fingerstick glucose STAT.</li>
                        </ul>
                    </div>
                    <div>
                        <h2 class="section-title"><i class="fas fa-flask mr-2"></i>Essential Labs</h2>
                        <ul class="icon-list space-y-2">
                            <li><i class="fas fa-file-medical-alt text-gray-500"></i> CBC, CMP, VBG (for pH/Bicarb)</li>
                            <li><i class="fas fa-bacterium text-purple-500"></i> Blood Cultures, UA, Urine Ketones</li>
                            <li><i class="fas fa-venus-mars text-pink-500"></i> HCG in female patients</li>
                            <li><i class="fas fa-chart-line text-orange-500"></i> Consider Serum Ketones, Lactate</li>
                        </ul>
                    </div>
                </div>
                <div class="highlight-box mt-6">
                    <h3 class="font-bold text-lg"><i class="fas fa-exclamation-triangle"></i> DKA & Abdominal Pain</h3>
                    <p>Many DKA patients have abdominal pain due to acidosis and ileus. However, if the pain persists
                        after initial treatment or the exam is concerning, you must work up intra-abdominal pathology as
                        a potential trigger.</p>
                </div>
                <div class="nav-buttons">
                    <button class="btn btn-secondary" data-on-click="prevSlide()"><i class="fas fa-arrow-left"></i>
                        Previous</button>
                    <button class="btn" data-on-click="nextSlide()">Next Step <i class="fas fa-arrow-right"></i></button>
                </div>
            </div>
        </div>
    </div>

    <!-- Slide 6: Fluid Resuscitation -->
    <div class="slide" id="slide6">
        <div class="container">
            <div class="header">
                <h1>Step 3: Fluid Resuscitation</h1>
                <p>Volume First, Volume Foremost</p>
            </div>
            <div class="content">
                <h2 class="section-title">Aggressive Hydration is Key</h2>
                <div class="grid grid-cols-2 gap-6">
                    <div class="bg-blue-50 p-6 rounded-lg">
                        <h3 class="font-bold text-xl mb-3 text-blue-800"><i class="fas fa-shipping-fast mr-2"></i>
                            Initial Bolus</h3>
                        <p>Start with <strong>1-2 Liters of Isotonic Crystalloids</strong> (e.g., LR or Plasmalyte) over
                            the first hour. Be more aggressive in shock.</p>
                    </div>
                    <div class="bg-green-50 p-6 rounded-lg">
                        <h3 class="font-bold text-xl mb-3 text-green-800"><i class="fas fa-calculator mr-2"></i>
                            Calculate Corrected Sodium</h3>
                        <p>After the bolus, calculate corrected sodium to guide further fluid choice. Formula: Measured
                            Na + [1.6 * (Glucose-100)/100]</p>
                    </div>
                </div>
                <div class="highlight-box mt-6 bg-green-50 border-l-4 border-green-600">
                    <h3 class="font-bold text-lg text-green-800"><i class="fas fa-balance-scale"></i> Evidence Pearl:
                        Balanced vs. Unbalanced Fluids</h3>
                    <p class="text-green-700">Balanced crystalloids (like LR) are often preferred over Normal Saline
                        (0.9% NaCl). Large volumes of NS can cause a non-anion gap hyperchloremic metabolic acidosis,
                        which can confuse the clinical picture and potentially delay closure of the "true" anion gap.
                    </p>
                </div>
                <div class="nav-buttons">
                    <button class="btn btn-secondary" data-on-click="prevSlide()"><i class="fas fa-arrow-left"></i>
                        Previous</button>
                    <button class="btn" data-on-click="nextSlide()">Next Step <i class="fas fa-arrow-right"></i></button>
                </div>
            </div>
        </div>
    </div>

    <!-- Slide 7: Potassium Management -->
    <div class="slide" id="slide7">
        <div class="container">
            <div class="header">
                <h1>Step 4: Potassium Management</h1>
                <p>The Most Critical Electrolyte</p>
            </div>
            <div class="content">
                <h2 class="section-title">Replace Potassium BEFORE Starting Insulin</h2>
                <p class="mb-4">Patients in DKA are total-body potassium depleted, even if their serum K+ is normal or
                    high. Insulin will shift potassium into the cells, causing a dangerous drop in serum levels.</p>
                <div class="grid grid-cols-3 gap-4">
                    <div class="bg-red-50 p-4 rounded-lg border-l-4 border-red-500">
                        <h3 class="font-bold text-xl text-red-700">If K+ is &lt; 3.3</h3>
                                <p>HOLD INSULIN. Aggressively replete K+ first (20-40 mEq/hr). Do not start insulin
                                    until K+ is >3.3.</p>
                    </div>
                    <div class="bg-yellow-50 p-4 rounded-lg border-l-4 border-yellow-500">
                        <h3 class="font-bold text-xl text-yellow-700">If K+ is 3.3 - 5.2</h3>
                        <p>This is the goal range. Add 20-30 mEq of K+ to each liter of IV fluid. You can safely start
                            insulin.</p>
                    </div>
                    <div class="bg-green-50 p-4 rounded-lg border-l-4 border-green-500">
                        <h3 class="font-bold text-xl text-green-700">If K+ is > 5.2</h3>
                        <p>Do NOT add K+ to fluids. Start insulin and recheck K+ in 1-2 hours.</p>
                    </div>
                </div>
                <div class="nav-buttons">
                    <button class="btn btn-secondary" data-on-click="prevSlide()"><i class="fas fa-arrow-left"></i>
                        Previous</button>
                    <button class="btn" data-on-click="nextSlide()">Next Step <i class="fas fa-arrow-right"></i></button>
                </div>
            </div>
        </div>
    </div>

    <!-- Slide 8: Insulin Therapy -->
    <div class="slide" id="slide8">
        <div class="container">
            <div class="header">
                <h1>Step 5: Insulin Therapy</h1>
                <p>Closing the Anion Gap</p>
            </div>
            <div class="content">
                <h2 class="section-title">Start After Fluids & Potassium are Addressed</h2>
                <div class="icon-container">
                    <div class="icon-card"><i class="fas fa-syringe text-purple-500"></i>
                        <h3 class="font-bold text-xl">Dosing</h3>
                        <p>Start a regular insulin drip at <strong>0.1 units/kg/hr</strong>. An initial bolus is
                            generally not necessary.</p>
                    </div>
                    <div class="icon-card"><i class="fas fa-bullseye text-green-500"></i>
                        <h3 class="font-bold text-xl">Glucose Goal</h3>
                        <p>Once serum glucose falls below <strong>250 mg/dL</strong>, add dextrose (D5) to the IV fluids
                            and decrease the insulin drip to 0.05 units/kg/hr.</p>
                    </div>
                </div>
                <div class="highlight-box mt-6 bg-red-100 border-l-4 border-red-500">
                    <h3 class="font-bold text-lg text-red-800"><i class="fas fa-exclamation-triangle"></i> CRITICAL
                        PEARL: Don't Stop The Drip!</h3>
                    <p class="text-red-700">The goal of insulin therapy is to stop ketogenesis and resolve the acidosis,
                        NOT just to normalize the blood sugar. <strong>DO NOT STOP THE INSULIN DRIP UNTIL THE
                            KETOACIDOSIS HAS RESOLVED</strong> (ideally β-hydroxybutyrate &lt;0.6 mmol/L with venous pH
                        ≥7.3 or bicarbonate ≥18), even if the patient becomes hypoglycemic. Treat hypoglycemia with
                        more dextrose, not by stopping the insulin.</p>
                </div>
                <div class="nav-buttons">
                    <button class="btn btn-secondary" data-on-click="prevSlide()"><i class="fas fa-arrow-left"></i>
                        Previous</button>
                    <button class="btn" data-on-click="nextSlide()">Next Step <i class="fas fa-arrow-right"></i></button>
                </div>
            </div>
        </div>
    </div>

    <!-- Slide 9: Adjunctive Therapies -->
    <div class="slide" id="slide9">
        <div class="container">
            <div class="header">
                <h1>Adjunctive Therapies: Bicarb & Phosphate</h1>
                <p>Contentious and Conditional Treatments</p>
            </div>
            <div class="content">
                <div class="grid grid-cols-2 gap-8">
                    <!-- Bicarbonate Card -->
                    <div class="bg-red-50 p-6 rounded-lg border-l-4 border-red-500">
                        <h2 class="text-2xl font-bold text-red-700 mb-4 flex items-center"><i
                                class="fas fa-exclamation-triangle mr-3"></i>Bicarbonate: Use With Caution</h2>
                        <p class="mb-4">Routine use is <strong>NOT recommended</strong> as it does not improve outcomes
                            and carries risks (paradoxical acidosis, hypokalemia).</p>
                        <div class="bg-white p-4 rounded-lg border border-red-200">
                            <h3 class="font-bold text-red-800">Reserve for:</h3>
                            <ul class="icon-list mt-2">
                                <li><i class="fas fa-heart-broken text-red-500"></i> Hemodynamic instability refractory
                                    to fluids.</li>
                                <li><i class="fas fa-biohazard text-red-500"></i> Life-threatening hyperkalemia.</li>
                                <li><i class="fas fa-water text-red-500"></i> Profound Acidosis (pH &lt; 6.9).</li>
                            </ul>
                        </div>
                    </div>
                    <!-- Phosphate Card -->
                    <div class="bg-blue-50 p-6 rounded-lg border-l-4 border-blue-500">
                        <h2 class="text-2xl font-bold text-blue-700 mb-4 flex items-center"><i
                                class="fas fa-atom mr-3"></i>Phosphate: Rarely Needed</h2>
                        <p class="mb-4">Like potassium, total body phosphate is depleted, but routine repletion is not
                            supported by evidence.</p>
                        <div class="bg-white p-4 rounded-lg border border-blue-200">
                            <h3 class="font-bold text-blue-800">Consider if severe (&lt; 1.0 mg/dL) AND:</h3>
                                    <ul class="icon-list mt-2">
                                        <li><i class="fas fa-lungs-virus text-blue-500"></i> Respiratory muscle
                                            weakness.</li>
                                        <li><i class="fas fa-pager text-blue-500"></i> Hemolysis or rhabdomyolysis.</li>
                                        <li><i class="fas fa-heartbeat text-blue-500"></i> Cardiac dysfunction.</li>
                                    </ul>
                        </div>
                    </div>
                </div>
                <div class="nav-buttons">
                    <button class="btn btn-secondary" data-on-click="prevSlide()"><i class="fas fa-arrow-left"></i>
                        Previous</button>
                    <button class="btn" data-on-click="nextSlide()">Next Step <i class="fas fa-arrow-right"></i></button>
                </div>
            </div>
        </div>
    </div>

    <!-- Slide 10: Resolution & Transition -->
    <div class="slide" id="slide10">
        <div class="container">
            <div class="header">
                <h1>Resolution & Transition to SubQ Insulin</h1>
                <p>The Final, Critical Step</p>
            </div>
            <div class="content">
                <h2 class="section-title">Safely Discontinuing the Insulin Drip</h2>
                <div class="grid grid-cols-2 gap-8">
                    <!-- Criteria Card -->
                    <div class="bg-green-50 p-6 rounded-lg border-l-4 border-green-500">
                        <h2 class="text-2xl font-bold text-green-700 mb-4 flex items-center"><i
                                class="fas fa-check-double mr-3"></i>Resolution Criteria</h2>
                        <ul class="icon-list space-y-3">
                            <li><i class="fas fa-vial text-green-600"></i> β-hydroxybutyrate &lt;0.6 mmol/L if available</li>
                            <li><i class="fas fa-tint text-green-600"></i> Glucose ideally &lt;200 mg/dL</li>
                            <li><i class="fas fa-sort-amount-up text-green-600"></i> Venous pH ≥7.3 or serum bicarb ≥18 mEq/L</li>
                            <li><i class="fas fa-utensils text-green-600"></i> Patient is able to tolerate eating.</li>
                        </ul>
                    </div>
                    <!-- Transition Card -->
                    <div class="bg-red-50 p-6 rounded-lg border-l-4 border-red-500">
                        <h2 class="text-2xl font-bold text-red-700 mb-4 flex items-center"><i
                                class="fas fa-stopwatch mr-3"></i>The Transition Protocol</h2>
                        <p class="mb-4 text-red-800"><strong>This is a high-risk step.</strong> Failure to overlap
                            insulin will cause a rapid return to DKA.</p>
                        <ul class="space-y-4">
                            <li class="flex items-start"><span
                                    class="bg-red-600 text-white rounded-full w-8 h-8 flex items-center justify-center font-bold text-lg mr-4">1</span>
                                <div>
                                    <h3 class="font-bold">Give Basal Insulin</h3>
                                    <p>Administer the patient's long-acting subcutaneous insulin.</p>
                                </div>
                            </li>
                            <li class="flex items-start"><span
                                    class="bg-red-600 text-white rounded-full w-8 h-8 flex items-center justify-center font-bold text-lg mr-4">2</span>
                                <div>
                                    <h3 class="font-bold">Wait 1-2 Hours</h3>
                                    <p>Continue the insulin drip to allow the subcutaneous insulin to take effect.</p>
                                </div>
                            </li>
                            <li class="flex items-start"><span
                                    class="bg-red-600 text-white rounded-full w-8 h-8 flex items-center justify-center font-bold text-lg mr-4">3</span>
                                <div>
                                    <h3 class="font-bold">Stop The Drip</h3>
                                    <p>Only after the 1-2 hour overlap period can you safely discontinue the IV insulin.
                                    </p>
                                </div>
                            </li>
                        </ul>
                    </div>
                </div>
                <div class="nav-buttons">
                    <button class="btn btn-secondary" data-on-click="prevSlide()"><i class="fas fa-arrow-left"></i>
                        Previous</button>
                    <button class="btn" data-on-click="nextSlide()">Next Step <i class="fas fa-arrow-right"></i></button>
                </div>
            </div>
        </div>
    </div>

    <!-- Slide 11: Ongoing Management -->
    <div class="slide" id="slide11">
        <div class="container">
            <div class="header">
                <h1>Step 6: Ongoing Management</h1>
                <p>Monitoring & Titration</p>
            </div>
            <div class="content">
                <h2 class="section-title">Frequent Reassessment is Mandatory</h2>
                <div class="grid grid-cols-2 lg:grid-cols-3 gap-4">
                    <div class="bg-blue-50 p-4 rounded-lg flex items-start"><i
                            class="fas fa-vial text-2xl text-blue-600 mr-4"></i>
                        <div>
                            <h3 class="font-bold text-blue-800">Frequent Labs</h3>
                            <p>Check bedside glucose every 1-2 hours; repeat electrolytes, ketones/anion gap, and acid-base
                                status about every 2-4 hours depending on severity.</p>
                        </div>
                    </div>
                    <div class="bg-green-50 p-4 rounded-lg flex items-start"><i
                            class="fas fa-calculator text-2xl text-green-600 mr-4"></i>
                        <div>
                            <h3 class="font-bold text-green-800">Ketosis & Gap Trends</h3>
                            <p>Trend β-hydroxybutyrate when available. The anion gap is useful for following high-gap
                                acidosis, but it should not be used alone to define resolution.</p>
                        </div>
                    </div>
                    <div class="bg-yellow-50 p-4 rounded-lg flex items-start"><i
                            class="fas fa-tint text-2xl text-yellow-600 mr-4"></i>
                        <div>
                            <h3 class="font-bold text-yellow-800">Fluid Status</h3>
                            <p>Monitor urine output and overall volume status to prevent fluid overload.</p>
                        </div>
                    </div>
                </div>
                <div class="nav-buttons">
                    <button class="btn btn-secondary" data-on-click="prevSlide()"><i class="fas fa-arrow-left"></i>
                        Previous</button>
                    <button class="btn" data-on-click="nextSlide()">Next Step <i class="fas fa-arrow-right"></i></button>
                </div>
            </div>
        </div>
    </div>

    <!-- Slide 12: Special Populations -->
    <div class="slide" id="slide12">
        <div class="container">
            <div class="header">
                <h1>Special Population: Pediatrics</h1>
                <p>Handle With Care</p>
            </div>
            <div class="content">
                <h2 class="section-title">Key Differences in Pediatric DKA</h2>
                <div class="icon-container">
                    <div class="icon-card"><i class="fas fa-tint-slash text-red-500"></i>
                        <h3 class="font-bold text-xl">Cautious Fluids</h3>
                        <p>Limit the initial bolus to 10-20 mL/kg. Overly aggressive hydration increases the risk of
                            cerebral edema.</p>
                    </div>
                    <div class="icon-card"><i class="fas fa-brain text-orange-500"></i>
                        <h3 class="font-bold text-xl">Cerebral Edema</h3>
                        <p>This is the most feared complication. Watch for headache, altered mental status, and
                            bradycardia.</p>
                    </div>
                    <div class="icon-card"><i class="fas fa-phone-alt text-green-500"></i>
                        <h3 class="font-bold text-xl">Consult Early</h3>
                        <p>Always consult with a pediatric endocrinologist or critical care specialist early in the
                            course.</p>
                    </div>
                </div>
                <div class="nav-buttons">
                    <button class="btn btn-secondary" data-on-click="prevSlide()"><i class="fas fa-arrow-left"></i>
                        Previous</button>
                    <button class="btn" data-on-click="nextSlide()">Next Step <i class="fas fa-arrow-right"></i></button>
                </div>
            </div>
        </div>
    </div>

    <!-- Slide 13: Summary -->
    <div class="slide" id="slide13">
        <div class="container">
            <div class="header">
                <h1>Summary</h1>
                <p>Key Takeaways</p>
            </div>
            <div class="content">
                <h2 class="section-title">DKA/HHS Management Checklist</h2>
                <div class="grid grid-cols-2 gap-6">
                    <div class="bg-green-50 p-6 rounded-lg">
                        <h3 class="font-bold text-xl mb-3 text-green-800"><i class="fas fa-check-circle mr-2"></i> Core
                            Principles</h3>
                        <ul class="list-disc pl-5 space-y-2">
                            <li><strong>Fluids First:</strong> Aggressive hydration is the initial priority.</li>
                            <li><strong>Check K+ Before Insulin:</strong> Do not start insulin if K+ is &lt;3.3.</li>
                            <li><strong>Resolve Ketoacidosis:</strong> Don't stop IV insulin until ketones and acidosis
                                resolve.</li>
                            <li><strong>Find the Trigger:</strong> Treat the underlying cause (e.g., infection).</li>
                        </ul>
                    </div>
                    <div class="bg-blue-50 p-6 rounded-lg">
                        <h3 class="font-bold text-xl mb-3 text-blue-800"><i class="fas fa-bolt mr-2"></i> Immediate
                            Actions</h3>
                        <ul class="list-disc pl-5 space-y-2">
                            <li><strong>IV Access:</strong> 2 large-bore IVs.</li>
                            <li><strong>Initial Fluids:</strong> 1-2L Isotonic Crystalloid over the first hour.</li>
                            <li><strong>Insulin Drip:</strong> 0.1 units/kg/hr (after checking K+).</li>
                            <li><strong>Monitoring:</strong> Hourly labs are essential.</li>
                        </ul>
                    </div>
                </div>
                <div class="nav-buttons">
                    <button class="btn btn-secondary" data-on-click="prevSlide()"><i class="fas fa-arrow-left"></i>
                        Previous</button>
                    <button class="btn" data-on-click="nextSlide()">Next: Complications & Monitoring <i class="fas fa-arrow-right"></i></button>
                </div>
            </div>
        </div>
    </div>


    <!-- Slide 14: Complications & Monitoring -->
    <div class="slide" id="slide14">
        <div class="container">
            <div class="header">
                <h1>Complications & Monitoring</h1>
                <p>Recognizing and Preventing Adverse Outcomes</p>
            </div>
            <div class="content">
                <h2 class="section-title">DKA Treatment Complications</h2>

                <div
                    style="display: grid; grid-template-columns: repeat(auto-fit, minmax(300px, 1fr)); gap: 2rem; margin-bottom: 2rem;">
                    <div
                        style="background: linear-gradient(135deg, rgba(239, 68, 68, 0.05), rgba(220, 38, 38, 0.1)); padding: 1.5rem; border-radius: 1rem; border: 2px solid #ef4444;">
                        <h4
                            style="font-weight: bold; color: #991b1b; margin-bottom: 0.75rem; display: flex; align-items: center;">
                            <i class="fas fa-exclamation-triangle" style="color: #ef4444; margin-right: 0.5rem;"></i>
                            Cerebral Edema
                        </h4>
                        <ul style="color: #dc2626; font-size: 0.875rem; list-style: none; padding: 0;">
                            <li style="margin-bottom: 0.25rem;">• Most common cause of death in pediatric DKA</li>
                            <li style="margin-bottom: 0.25rem;">• Occurs during treatment (bicarb use, rapid fluid
                                shifts)</li>
                            <li style="margin-bottom: 0.25rem;">• Symptoms: Headache, confusion, bradycardia</li>
                            <li>• Treatment: Mannitol, urgent ICU care, airway support if deteriorating</li>
                        </ul>
                    </div>

                    <div
                        style="background: linear-gradient(135deg, rgba(245, 158, 11, 0.05), rgba(217, 119, 6, 0.1)); padding: 1.5rem; border-radius: 1rem; border: 2px solid #f59e0b;">
                        <h4
                            style="font-weight: bold; color: #92400e; margin-bottom: 0.75rem; display: flex; align-items: center;">
                            <i class="fas fa-heartbeat" style="color: #f59e0b; margin-right: 0.5rem;"></i>
                            Cardiac Arrhythmias
                        </h4>
                        <ul style="color: #d97706; font-size: 0.875rem; list-style: none; padding: 0;">
                            <li style="margin-bottom: 0.25rem;">• Hypokalemia during treatment</li>
                            <li style="margin-bottom: 0.25rem;">• Acidosis affecting cardiac conduction</li>
                            <li style="margin-bottom: 0.25rem;">• Monitor ECG continuously</li>
                            <li>• Replace potassium before insulin</li>
                        </ul>
                    </div>
                </div>

                <div
                    style="background: linear-gradient(135deg, rgba(13, 148, 136, 0.05), rgba(15, 118, 110, 0.1)); padding: 2rem; border-radius: 1rem; border: 2px solid #0d9488; margin-bottom: 2rem;">
                    <h4
                        style="font-weight: bold; color: #0f766e; margin-bottom: 1rem; display: flex; align-items: center;">
                        <i class="fas fa-chart-line" style="color: #0d9488; margin-right: 0.5rem;"></i>
                        Critical Monitoring Parameters
                    </h4>

                    <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 1rem;">
                        <div class="dka-card-white">
                            <h5 class="font-bold text-teal-700 text-sm">Glucose q1-2h</h5>
                            <p class="text-teal-600 text-xs m-0">Bedside glucose with frequent chemistry/acid-base reassessment</p>
                        </div>
                        <div class="dka-card-white">
                            <h5 class="font-bold text-teal-700 text-sm">Continuous</h5>
                            <p class="text-teal-600 text-xs m-0">ECG, mental status, urine output</p>
                        </div>
                        <div class="dka-card-white">
                            <h5 class="font-bold text-teal-700 text-sm">Resolution</h5>
                            <p class="text-teal-600 text-xs m-0">β-hydroxybutyrate &lt;0.6 or pH/bicarb normalized; glucose ideally &lt;200</p>
                        </div>
                        <div class="dka-card-white">
                            <h5 class="font-bold text-teal-700 text-sm">Transition</h5>
                            <p class="text-teal-600 text-xs m-0">Glucose 200-300 for 24h subcutaneous insulin</p>
                        </div>
                    </div>
                </div>

                <div class="nav-buttons">
                    <button class="btn btn-secondary" data-on-click="prevSlide()"><i class="fas fa-arrow-left"></i>
                        Previous</button>
                    <button class="btn" data-on-click="nextSlide()">Next: Special Populations <i
                            class="fas fa-arrow-right"></i></button>
                </div>
            </div>
        </div>
    </div>

    <!-- Slide 15: Pediatric DKA -->
    <div class="slide" id="slide15">
        <div class="container">
            <div class="header">
                <h1>Pediatric DKA</h1>
                <p>Unique Considerations in Children</p>
            </div>
            <div class="content">
                <h2 class="section-title">Children Are Not Little Adults</h2>

                <div
                    style="background: linear-gradient(135deg, rgba(59, 130, 246, 0.05), rgba(59, 130, 246, 0.1)); padding: 2rem; border-radius: 1rem; border: 2px solid #3b82f6; margin-bottom: 2rem;">
                    <div style="text-align: center; margin-bottom: 2rem;">
                        <div
                            style="width: 5rem; height: 5rem; background: linear-gradient(135deg, #3b82f6, #2563eb); border-radius: 50%; display: flex; align-items: center; justify-content: center; margin: 0 auto; box-shadow: 0 8px 16px rgba(59, 130, 246, 0.3);">
                            <i class="fas fa-child" style="color: white; font-size: 2rem;"></i>
                        </div>
                        <h3 style="font-weight: bold; font-size: 1.5rem; color: #1e40af; margin-bottom: 0.5rem;">
                            Pediatric DKA Features</h3>
                        <p style="color: #2563eb; font-size: 1rem;">Higher risk, different presentation, unique
                            complications</p>
                    </div>

                    <div
                        style="display: grid; grid-template-columns: repeat(auto-fit, minmax(250px, 1fr)); gap: 1.5rem;">
                        <div class="dka-card-white">
                            <h4 style="color: #ef4444; font-weight: bold; margin-bottom: 0.5rem;"><i
                                    class="fas fa-exclamation-triangle mr-2"></i> Higher Risk Factors</h4>
                            <ul style="list-style: none; padding: 0; opacity: 0.9;">
                                <li>• Cerebral edema (0.5-1% incidence)</li>
                                <li>• Younger age (&lt;5 years)</li>
                                <li>• New onset diabetes</li>
                                <li>• Severe acidosis (pH &lt;7.1)</li>
                            </ul>
                        </div>
                        <div class="dka-card-white">
                            <h4 style="color: #2563eb; font-weight: bold; margin-bottom: 0.5rem;"><i
                                    class="fas fa-syringe mr-2"></i> Treatment Differences</h4>
                            <ul style="list-style: none; padding: 0; opacity: 0.9;">
                                <li>• Slower fluid resuscitation (over 48h)</li>
                                <li>• No bicarbonate (risk of cerebral edema)</li>
                                <li>• Continuous insulin infusion</li>
                                <li>• PICU admission mandatory</li>
                            </ul>
                        </div>
                    </div>
                </div>

                <div
                    style="background: linear-gradient(135deg, rgba(13, 148, 136, 0.1), rgba(13, 148, 136, 0.2)); padding: 1.5rem; border-radius: 1rem; border: 2px solid #0d9488;">
                    <h4
                        style="font-weight: bold; color: #0f766e; margin-bottom: 0.75rem; display: flex; align-items: center;">
                        <i class="fas fa-lightbulb" style="color: #0d9488; margin-right: 0.75rem;"></i>
                        Clinical Pearl: Cerebral Edema Prevention
                    </h4>
                    <p style="color: #0f766e; margin: 0;">Avoid rapid fluid boluses (>10-20 mL/kg), avoid bicarbonate,
                        monitor mental status closely. Early signs include headache, irritability, bradycardia. If
                        suspected, give mannitol 0.5-1 g/kg IV and consult neurosurgery immediately.</p>
                </div>

                <div class="nav-buttons">
                    <button class="btn btn-secondary" data-on-click="prevSlide()"><i class="fas fa-arrow-left"></i>
                        Previous</button>
                    <button class="btn" data-on-click="nextSlide()">Next: Pregnancy & DKA <i
                            class="fas fa-arrow-right"></i></button>
                </div>
            </div>
        </div>
    </div>

    <!-- Slide 16: Pregnancy & DKA -->
    <div class="slide" id="slide16">
        <div class="container">
            <div class="header">
                <h1>Pregnancy & DKA</h1>
                <p>Special Considerations in Pregnant Patients</p>
            </div>
            <div class="content">
                <h2 class="section-title">DKA in Pregnancy: Increased Maternal-Fetal Risk</h2>

                <div
                    style="background: linear-gradient(135deg, rgba(236, 72, 153, 0.05), rgba(219, 39, 119, 0.1)); padding: 2rem; border-radius: 1rem; border: 2px solid #ec4899; margin-bottom: 2rem;">
                    <div style="text-align: center; margin-bottom: 2rem;">
                        <div
                            style="width: 5rem; height: 5rem; background: linear-gradient(135deg, #ec4899, #db2777); border-radius: 50%; display: flex; align-items: center; justify-content: center; margin: 0 auto; box-shadow: 0 8px 16px rgba(236, 72, 153, 0.3);">
                            <i class="fas fa-baby" style="color: white; font-size: 2rem;"></i>
                        </div>
                        <h3 style="font-weight: bold; font-size: 1.5rem; color: #be185d; margin-bottom: 0.5rem;">
                            Pregnancy-Associated DKA</h3>
                        <p style="color: #db2777; font-size: 1rem;">Higher incidence, worse outcomes, unique management
                        </p>
                    </div>

                    <div
                        style="display: grid; grid-template-columns: repeat(auto-fit, minmax(300px, 1fr)); gap: 1.5rem;">
                        <div class="dka-card-white">
                            <h4 style="color: #db2777; font-weight: bold; margin-bottom: 0.5rem;"><i
                                    class="fas fa-exclamation-triangle mr-2"></i> Increased Risk Factors</h4>
                            <ul style="list-style: none; padding: 0; opacity: 0.9;">
                                <li>• Gestational diabetes (50% of cases)</li>
                                <li>• Type 1 DM with morning sickness</li>
                                <li>• Insulin requirements increase 2-3x</li>
                                <li>• Beta-2 agonists (tocolytics) can trigger</li>
                            </ul>
                        </div>
                        <div class="dka-card-white">
                            <h4 style="color: #db2777; font-weight: bold; margin-bottom: 0.5rem;"><i
                                    class="fas fa-heartbeat mr-2"></i> Fetal Considerations</h4>
                            <ul style="list-style: none; padding: 0; opacity: 0.9;">
                                <li>• Fetal hypoxia from maternal acidosis</li>
                                <li>• Continuous fetal monitoring</li>
                                <li>• Risk of preterm labor</li>
                                <li>• Consult OB/MFM immediately</li>
                            </ul>
                        </div>
                    </div>
                </div>

                <div
                    style="display: grid; grid-template-columns: repeat(auto-fit, minmax(250px, 1fr)); gap: 1.5rem; margin-bottom: 2rem;">
                    <div
                        style="background: linear-gradient(135deg, rgba(34, 197, 94, 0.05), rgba(22, 163, 74, 0.1)); padding: 1.5rem; border-radius: 1rem; border: 2px solid #22c55e;">
                        <h4
                            style="font-weight: bold; color: #166534; margin-bottom: 0.75rem; display: flex; align-items: center;">
                            <i class="fas fa-syringe" style="color: #22c55e; margin-right: 0.5rem;"></i>
                            Treatment Modifications
                        </h4>
                        <ul style="color: #16a34a; font-size: 0.875rem; list-style: none; padding: 0;">
                            <li style="margin-bottom: 0.25rem;">• Aggressive fluid resuscitation</li>
                            <li style="margin-bottom: 0.25rem;">• Higher insulin requirements</li>
                            <li style="margin-bottom: 0.25rem;">• Monitor for eclampsia</li>
                            <li>• Magnesium supplementation</li>
                        </ul>
                    </div>

                    <div
                        style="background: linear-gradient(135deg, rgba(13, 148, 136, 0.05), rgba(15, 118, 110, 0.1)); padding: 1.5rem; border-radius: 1rem; border: 2px solid #0d9488;">
                        <h4
                            style="font-weight: bold; color: #0f766e; margin-bottom: 0.75rem; display: flex; align-items: center;">
                            <i class="fas fa-stethoscope" style="color: #0d9488; margin-right: 0.5rem;"></i>
                            Euglycemic DKA
                        </h4>
                        <ul style="color: #0f766e; font-size: 0.875rem; list-style: none; padding: 0;">
                            <li style="margin-bottom: 0.25rem;">• Normal glucose (&lt;200 mg/dL)</li>
                            <li style="margin-bottom: 0.25rem;">• SGLT2 inhibitor use</li>
                            <li style="margin-bottom: 0.25rem;">• Pregnancy or starvation</li>
                            <li>• High suspicion required</li>
                        </ul>
                    </div>
                </div>

                <div class="nav-buttons">
                    <button class="btn btn-secondary" data-on-click="prevSlide()"><i class="fas fa-arrow-left"></i>
                        Previous</button>
                    <button class="btn" data-on-click="nextSlide()">Next: Case Study <i
                            class="fas fa-arrow-right"></i></button>
                </div>
            </div>
        </div>
    </div>

    <!-- Slide 17: Case Study -->
    <div class="slide" id="slide17">
        <div class="container">
            <div class="header">
                <h1>Case Study: Severe DKA</h1>
                <p>Diagnostic Reasoning & Management</p>
            </div>
            <div class="content">
                <h2 class="section-title">A 32-Year-Old Woman with Severe DKA</h2>

                <div
                    style="background: linear-gradient(135deg, rgba(13, 148, 136, 0.05), rgba(15, 118, 110, 0.1)); padding: 2rem; border-radius: 1rem; border: 2px solid #0d9488; margin-bottom: 2rem;">
                    <div style="text-align: center; margin-bottom: 2rem;">
                        <div
                            style="width: 5rem; height: 5rem; background: linear-gradient(135deg, #0d9488, #0f766e); border-radius: 50%; display: flex; align-items: center; justify-content: center; margin: 0 auto; box-shadow: 0 8px 16px rgba(13, 148, 136, 0.3);">
                            <i class="fas fa-user-md" style="color: white; font-size: 2rem;"></i>
                        </div>
                        <h3 style="font-weight: bold; font-size: 1.5rem; color: #0f766e; margin-bottom: 0.5rem;">ED
                            Presentation</h3>
                    </div>

                    <div
                        style="display: grid; grid-template-columns: repeat(auto-fit, minmax(300px, 1fr)); gap: 1.5rem;">
                        <div class="dka-card-white">
                            <h4 style="color: #0f766e; font-weight: bold; margin-bottom: 0.5rem;"><i
                                    class="fas fa-stethoscope mr-2"></i> History</h4>
                            <ul style="list-style: none; padding: 0; opacity: 0.9;">
                                <li>• 32-year-old woman with Type 1 DM</li>
                                <li>• 3 days of nausea, vomiting, abdominal pain</li>
                                <li>• Stopped insulin due to "feeling sick"</li>
                                <li>• Recent viral upper respiratory infection</li>
                                <li>• No recent medication changes</li>
                            </ul>
                        </div>
                        <div class="dka-card-white">
                            <h4 style="color: #0f766e; font-weight: bold; margin-bottom: 0.5rem;"><i
                                    class="fas fa-search mr-2"></i> Physical Exam</h4>
                            <ul style="list-style: none; padding: 0; opacity: 0.9;">
                                <li>• Altered mental status (confused)</li>
                                <li>• Tachycardia (120/min), tachypnea (28/min)</li>
                                <li>• Dry mucous membranes, poor skin turgor</li>
                                <li>• Diffuse abdominal tenderness</li>
                                <li>• Kussmaul respirations present</li>
                            </ul>
                        </div>
                    </div>
                </div>

                <div
                    style="background: linear-gradient(135deg, rgba(59, 130, 246, 0.05), rgba(59, 130, 246, 0.1)); padding: 2rem; border-radius: 1rem; border: 2px solid #3b82f6; margin-bottom: 2rem;">
                    <h4
                        style="font-weight: bold; color: #1e40af; margin-bottom: 1rem; display: flex; align-items: center;">
                        <i class="fas fa-flask" style="color: #3b82f6; margin-right: 0.75rem;"></i>
                        Initial Laboratory Results
                    </h4>

                    <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(150px, 1fr)); gap: 1rem;">
                        <div class="dka-card-white text-center">
                            <div class="font-bold text-blue-800 text-sm">Glucose</div>
                            <div class="text-red-500 text-xl font-bold">780 mg/dL</div>
                        </div>
                        <div class="dka-card-white text-center">
                            <div class="font-bold text-blue-800 text-sm">pH</div>
                            <div class="text-red-500 text-xl font-bold">7.08</div>
                        </div>
                        <div class="dka-card-white text-center">
                            <div class="font-bold text-blue-800 text-sm">HCO3</div>
                            <div class="text-red-500 text-xl font-bold">8 mEq/L</div>
                        </div>
                        <div class="dka-card-white text-center">
                            <div class="font-bold text-blue-800 text-sm">Anion Gap</div>
                            <div class="text-red-500 text-xl font-bold">28</div>
                        </div>
                        <div class="dka-card-white text-center">
                            <div class="font-bold text-blue-800 text-sm">Potassium</div>
                            <div class="text-yellow-500 text-xl font-bold">5.8 mEq/L</div>
                        </div>
                        <div class="dka-card-white text-center">
                            <div class="font-bold text-blue-800 text-sm">Lactate</div>
                            <div class="text-red-500 text-xl font-bold">4.2 mmol/L</div>
                        </div>
                    </div>
                </div>

                <div
                    style="background: linear-gradient(135deg, rgba(34, 197, 94, 0.1), rgba(34, 197, 94, 0.2)); padding: 1.5rem; border-radius: 1rem; border: 2px solid #22c55e;">
                    <h4
                        style="font-weight: bold; color: #166534; margin-bottom: 0.75rem; display: flex; align-items: center;">
                        <i class="fas fa-brain" style="color: #22c55e; margin-right: 0.75rem;"></i>
                        Management Decisions
                    </h4>
                    <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 1rem;">
                        <div class="dka-card-white">
                            <h5 class="font-bold text-sm text-green-800">Immediate Actions</h5>
                            <p class="text-xs m-0 text-green-600">IV fluids, insulin, monitor ABCs</p>
                        </div>
                        <div class="dka-card-white">
                            <h5 class="font-bold text-sm text-green-800">Labs q1-2h</h5>
                            <p class="text-xs m-0 text-green-600">Glucose, electrolytes, ABG</p>
                        </div>
                        <div class="dka-card-white">
                            <h5 class="font-bold text-sm text-green-800">Admission</h5>
                            <p class="text-xs m-0 text-green-600">ICU for severe acidosis</p>
                        </div>
                        <div class="dka-card-white">
                            <h5 class="font-bold text-sm text-green-800">Antibiotics</h5>
                            <p class="text-xs m-0 text-green-600">Empiric for possible infection</p>
                        </div>
                    </div>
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
                <h1>DKA Management Summary</h1>
                <p>Critical Concepts for Emergency Providers</p>
            </div>
            <div class="content">
                <h2 class="section-title">DKA: Master the Fundamentals</h2>

                <div
                    style="background: linear-gradient(135deg, rgba(13, 148, 136, 0.05), rgba(15, 118, 110, 0.1)); padding: 2rem; border-radius: 1rem; border: 2px solid #0d9488; margin-bottom: 2rem;">
                    <h3
                        style="font-weight: bold; font-size: 1.25rem; color: #0f766e; margin-bottom: 1.5rem; display: flex; align-items: center;">
                        <i class="fas fa-brain" style="margin-right: 0.75rem;"></i>
                        Core Management Principles
                    </h3>

                    <div
                        style="display: grid; grid-template-columns: repeat(auto-fit, minmax(250px, 1fr)); gap: 1.5rem;">
                        <div class="dka-card-white">
                            <h4 style="font-weight: bold; margin-bottom: 0.75rem; display: flex; align-items: center;"
                                class="text-teal-800">
                                <i class="fas fa-tint mr-2 text-teal-600"></i>
                                Volume First
                            </h4>
                            <p class="text-sm m-0 text-teal-700">Start isotonic IV fluids before insulin, with frequent reassessment. In adults this is often about 1-1.5 L in the first hour, and balanced crystalloids are reasonable when available.</p>
                        </div>

                        <div class="dka-card-white">
                            <h4 style="font-weight: bold; margin-bottom: 0.75rem; display: flex; align-items: center;"
                                class="text-teal-800">
                                <i class="fas fa-plus mr-2 text-green-500"></i>
                                Potassium Next
                            </h4>
                            <p class="text-sm m-0 text-teal-700">Replace K+ BEFORE insulin. Total
                                body deficit is 3-5 mEq/kg despite apparent hyperkalemia.</p>
                        </div>

                        <div class="dka-card-white">
                            <h4 style="font-weight: bold; margin-bottom: 0.75rem; display: flex; align-items: center;"
                                class="text-teal-800">
                                <i class="fas fa-syringe mr-2 text-yellow-500"></i>
                                Insulin Last
                            </h4>
                            <p class="text-sm m-0 text-teal-700">Start 0.1 U/kg/hr after
                                fluids/potassium. Continue until ketoacidosis resolves.</p>
                        </div>

                        <div class="dka-card-white">
                            <h4 style="font-weight: bold; margin-bottom: 0.75rem; display: flex; align-items: center;"
                                class="text-teal-800">
                                <i class="fas fa-chart-line mr-2 text-blue-500"></i>
                                Monitor Closely
                            </h4>
                            <p class="text-sm m-0 text-teal-700">Glucose every 1-2 hours; electrolytes, ketones/anion gap,
                                and acid-base status at frequent intervals. Watch for complications.</p>
                        </div>
                    </div>
                </div>

                <div
                    style="background: linear-gradient(135deg, rgba(245, 158, 11, 0.1), rgba(245, 158, 11, 0.2)); padding: 1.5rem; border-radius: 1rem; border: 2px solid #f59e0b;">
                    <h4
                        style="font-weight: bold; color: #92400e; margin-bottom: 0.75rem; display: flex; align-items: center;">
                        <i class="fas fa-exclamation-triangle" style="color: #f59e0b; margin-right: 0.75rem;"></i>
                        Never Forget: The Deadly Triad
                    </h4>
                    <p style="color: #d97706; margin: 0; font-size: 1rem;"><strong>DKA Killers:</strong> Cerebral edema
                        (pediatric), hypokalemia (arrhythmias), infection (precipitant). Monitor mental status, ECG, and
                        vital signs continuously.</p>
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
    <!-- Slide 19: DKA in Insulin Pump Users -->
    <div class="slide" id="slide19">
        <div class="container">
            <div class="header">
                <h1>DKA in Insulin Pump Users</h1>
                <p>Continuous Subcutaneous Insulin Infusion (CSII) Failures</p>
            </div>
            <div class="content">
                <h2 class="section-title">Rapid Onset DKA</h2>
                <div class="bg-red-50 p-6 rounded-lg mb-6 border-l-4 border-red-500">
                    <h3 class="font-bold text-xl text-red-800 mb-2"><i class="fas fa-exclamation-circle mr-2"></i>Pump Failure = No Background Insulin</h3>
                    <p class="text-red-700">Pump users only use rapid-acting insulin. If the pump fails (kinked cannula, empty reservoir, site issue), they lose all insulin delivery. DKA can develop in just a few hours because there is no long-acting basal insulin depot.</p>
                </div>
                <div class="grid grid-cols-2 gap-4 mb-6">
                    <div class="bg-white p-4 rounded-lg shadow-sm border border-gray-200">
                        <h4 class="font-bold text-teal-800 mb-2"><i class="fas fa-cog mr-2"></i>Common Causes</h4>
                        <ul class="text-sm list-disc pl-5">
                            <li>Cannula occlusion or dislodgement</li>
                            <li>Pump battery failure or system error</li>
                            <li>Infusion site infection</li>
                            <li>User programming error</li>
                        </ul>
                    </div>
                    <div class="bg-white p-4 rounded-lg shadow-sm border border-gray-200">
                        <h4 class="font-bold text-teal-800 mb-2"><i class="fas fa-user-md mr-2"></i>Management Shift</h4>
                        <ul class="text-sm list-disc pl-5">
                            <li><strong>Disconnect the pump</strong> upon ED arrival.</li>
                            <li>Treat with standard IV fluid and insulin drip.</li>
                            <li>When resolving, restart the pump safely.</li>
                        </ul>
                    </div>
                </div>
                <div class="nav-buttons">
                    <button class="btn btn-secondary" data-on-click="prevSlide()"><i class="fas fa-arrow-left"></i> Previous</button>
                    <button class="btn" data-on-click="nextSlide()">Next: Mixed Presentations <i class="fas fa-arrow-right"></i></button>
                </div>
            </div>
        </div>
    </div>

    <!-- Slide 20: Mixed DKA and HHS -->
    <div class="slide" id="slide20">
        <div class="container">
            <div class="header">
                <h1>Mixed Presentation</h1>
                <p>When DKA and HHS Overlap</p>
            </div>
            <div class="content">
                <h2 class="section-title">The Overlap Syndrome</h2>
                <p class="mb-4 text-lg text-gray-700">Approximately 30% of patients present with features of both DKA and HHS. These patients exhibit severe acidosis alongside profound hyperosmolarity and dehydration.</p>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
                    <div class="bg-purple-50 p-6 rounded-lg border border-purple-200">
                        <h3 class="font-bold text-purple-800 mb-3"><i class="fas fa-chart-pie mr-2"></i>Diagnostic Criteria</h3>
                        <ul class="icon-list space-y-2 text-purple-900">
                            <li><i class="fas fa-vial text-purple-500"></i> Glucose > 600 mg/dL</li>
                            <li><i class="fas fa-flask text-purple-500"></i> pH &lt; 7.3 & Anion Gap > 12</li>
                            <li><i class="fas fa-water text-purple-500"></i> Osmolality > 320 mOsm/kg</li>
                            <li><i class="fas fa-plus-circle text-purple-500"></i> Significant ketonemia</li>
                        </ul>
                    </div>
                    <div class="bg-blue-50 p-6 rounded-lg border border-blue-200">
                        <h3 class="font-bold text-blue-800 mb-3"><i class="fas fa-hospital mr-2"></i>Management Approach</h3>
                        <ul class="icon-list space-y-2 text-sm text-blue-900">
                            <li><i class="fas fa-tint text-blue-500"></i> <strong>Fluids:</strong> Use aggressive but frequently reassessed isotonic resuscitation.</li>
                            <li><i class="fas fa-syringe text-blue-500"></i> <strong>Insulin:</strong> Continue until ketoacidosis resolves; in mixed DKA/HHS also follow osmolality and mental status.</li>
                            <li><i class="fas fa-heartbeat text-blue-500"></i> <strong>Thrombosis:</strong> Higher risk. Consider DVT prophylaxis.</li>
                        </ul>
                    </div>
                </div>
                <div class="nav-buttons">
                    <button class="btn btn-secondary" data-on-click="prevSlide()"><i class="fas fa-arrow-left"></i> Previous</button>
                    <button class="btn" data-on-click="nextSlide()">Next: Discharge Planning <i class="fas fa-arrow-right"></i></button>
                </div>
            </div>
        </div>
    </div>

    <!-- Slide 21: Discharge Planning -->
    <div class="slide" id="slide21">
        <div class="container">
            <div class="header">
                <h1>Discharge Planning & Education</h1>
                <p>Preventing Recurrence</p>
            </div>
            <div class="content">
                <h2 class="section-title">Setting the Patient Up for Success</h2>
                <p class="mb-6 text-lg text-gray-700">DKA is largely preventable with proper education and resources. Discharge planning should focus on identifying the precipitating factor and empowering the patient.</p>
                
                <div class="grid grid-cols-3 gap-6 mb-8">
                    <div class="bg-white p-5 rounded-lg shadow-md border-t-4 border-green-500">
                        <h4 class="font-bold text-green-800 mb-3"><i class="fas fa-book-medical mr-2"></i>Sick Day Rules</h4>
                        <p class="text-sm text-gray-600">Never stop insulin completely when sick. Check glucose every 4 hours. Check ketones if glucose > 250. Drink fluids constantly.</p>
                    </div>
                    <div class="bg-white p-5 rounded-lg shadow-md border-t-4 border-blue-500">
                        <h4 class="font-bold text-blue-800 mb-3"><i class="fas fa-prescription mr-2"></i>Insulin Supply</h4>
                        <p class="text-sm text-gray-600">Ensure the patient has affordable access to insulin and testing supplies. Insulin rationing is a leading cause of DKA.</p>
                    </div>
                    <div class="bg-white p-5 rounded-lg shadow-md border-t-4 border-purple-500">
                        <h4 class="font-bold text-purple-800 mb-3"><i class="fas fa-calendar-check mr-2"></i>Follow-up</h4>
                        <p class="text-sm text-gray-600">Arrange a follow-up appointment with primary care or endocrinology within 1-2 weeks. Provide educator contact info.</p>
                    </div>
                </div>
                
                <div class="nav-buttons">
                    <button class="btn btn-secondary" data-on-click="prevSlide()"><i class="fas fa-arrow-left"></i> Previous</button>
                    <button class="btn" data-on-click="nextSlide()">Next: Assessment <i class="fas fa-arrow-right"></i></button>
                </div>
            </div>
        </div>
    </div>



    
    <!-- Slide 22: Euglycemic DKA -->
    <div class="slide" id="slide22">
        <div class="p-8 max-w-4xl mx-auto bg-white rounded-xl shadow-lg border border-gray-200">
            <h1 class="text-3xl font-bold text-gray-800 mb-6 border-b pb-4 text-center"><i class="fas fa-pills text-blue-600 mr-3"></i> Advanced Concept: Euglycemic DKA</h1>
            
            <div class="mb-6 bg-red-50 border-l-4 border-red-500 p-4">
                <p class="text-xl font-semibold text-red-800"><i class="fas fa-exclamation-circle"></i> SGLT2 Inhibitors (-flozins)</p>
                <p class="text-gray-700 mt-2 text-lg">Sodium-Glucose Cotransporter-2 inhibitors increase renal glucose excretion. In stressed states, they cause profound ketosis and metabolic acidosis while blood glucose may remain &lt; 200 mg/dL (11.1 mmol/L).</p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mt-6">
                <div class="bg-gray-50 p-5 rounded-lg border border-gray-200">
                    <h3 class="font-bold text-xl text-gray-800 mb-3"><i class="fas fa-search"></i> Diagnosis Pitfalls</h3>
                    <ul class="list-disc pl-5 text-gray-700 space-y-2 text-lg">
                        <li>Easily missed if only screening with blood glucose!</li>
                        <li>High anion gap metabolic acidosis is present.</li>
                        <li>Serum beta-hydroxybutyrate is elevated.</li>
                    </ul>
                </div>
                <div class="bg-blue-50 p-5 rounded-lg border border-blue-200">
                    <h3 class="font-bold text-xl text-blue-800 mb-3"><i class="fas fa-syringe"></i> Management Alteration</h3>
                    <ul class="list-disc pl-5 text-blue-900 space-y-2 text-lg">
                        <li>Dextrose (D5 or D10) must be started IMMEDIATELY alongside the insulin infusion.</li>
                        <li>Do NOT delay insulin just because glucose is normal.</li>
                    </ul>
                </div>
            </div>

            <div class="mt-8 flex justify-between items-center border-t pt-4">
                <button class="px-6 py-2 bg-gray-200 text-gray-700 font-semibold rounded hover:bg-gray-300 transition-colors" data-prev-slide><i class="fas fa-arrow-left mr-2"></i> Previous</button>
                <button class="px-6 py-2 bg-blue-600 text-white font-semibold rounded hover:bg-blue-700 transition-colors shadow-md" data-next-slide>Next <i class="fas fa-arrow-right ml-2"></i></button>
            </div>
        </div>
    </div>

    <!-- Slide 23: Two-Bag System -->
    <div class="slide" id="slide23">
        <div class="p-8 max-w-4xl mx-auto bg-white rounded-xl shadow-lg border border-gray-200">
            <h1 class="text-3xl font-bold text-gray-800 mb-6 border-b pb-4 text-center"><i class="fas fa-balance-scale text-blue-600 mr-3"></i> Advanced Technique: The Two-Bag System</h1>
            
            <p class="text-lg text-gray-700 mb-6">A method to rapidly titrate dextrose delivery while maintaining a constant fluid and electrolyte rate, primarily used in pediatric or complex adult DKA.</p>

            <div class="bg-gray-50 p-6 rounded-lg mb-6 border border-gray-200">
                <h3 class="font-bold text-xl text-gray-800 mb-4 text-center">Setup</h3>
                <div class="flex flex-col md:flex-row gap-4 items-center justify-center">
                    <div class="flex-1 bg-white p-4 rounded border-2 border-blue-300 text-center shadow-sm">
                        <div class="font-bold text-lg text-blue-800 mb-2">Bag 1</div>
                        <p class="text-gray-700">0.45% or 0.9% NaCl + Potassium</p>
                    </div>
                    <div class="text-2xl font-bold text-gray-400">+</div>
                    <div class="flex-1 bg-white p-4 rounded border-2 border-green-300 text-center shadow-sm">
                        <div class="font-bold text-lg text-green-800 mb-2">Bag 2</div>
                        <p class="text-gray-700">D10W + 0.45% NaCl + Potassium</p>
                    </div>
                </div>
            </div>

            <div class="bg-blue-50 border-l-4 border-blue-500 p-4 text-lg">
                <h3 class="font-bold text-blue-800 mb-2">How it works:</h3>
                <ul class="list-disc pl-5 text-gray-700 space-y-2">
                    <li>The two bags reflect identical Base Solutions (aside from Dextrose).</li>
                    <li>Always run them simultaneously. Total rate = 100% of required fluid.</li>
                    <li>If BGL > 250: Run Bag 1 at 100%, Bag 2 at 0%.</li>
                    <li>If BGL &lt; 250: Run Bag 1 at 50%, Bag 2 at 50% (yields D5).</li>
                    <li>If BGL dropping fast: Run Bag 1 at 0%, Bag 2 at 100% (yields D10).</li>
                </ul>
            </div>

            <div class="mt-8 flex justify-between items-center border-t pt-4">
                <button class="px-6 py-2 bg-gray-200 text-gray-700 font-semibold rounded hover:bg-gray-300 transition-colors" data-prev-slide><i class="fas fa-arrow-left mr-2"></i> Previous</button>
                <button class="px-6 py-2 bg-blue-600 text-white font-semibold rounded hover:bg-blue-700 transition-colors shadow-md" data-next-slide>Next <i class="fas fa-arrow-right ml-2"></i></button>
            </div>
        </div>
    </div>

    <!-- Slide 24: Cerebral Edema deep dive -->
    <div class="slide" id="slide24">
        <div class="p-8 max-w-4xl mx-auto bg-white rounded-xl shadow-lg border border-gray-200">
            <h1 class="text-3xl font-bold text-gray-800 mb-6 border-b pb-4 text-center"><i class="fas fa-brain text-purple-600 mr-3"></i> Deep Dive: Cerebral Edema</h1>
            
            <p class="text-lg text-gray-700 mb-6">The most feared complication of DKA, occurring primarily in children/adolescents. Usually happens 4-12 hours into treatment, rarely before.</p>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
                <div class="bg-red-50 p-5 rounded-lg border border-red-200">
                    <h3 class="font-bold text-xl text-red-800 mb-3"><i class="fas fa-eye"></i> Warning Signs</h3>
                    <ul class="list-disc pl-5 text-gray-800 space-y-2">
                        <li>Headache (severe/worsening).</li>
                        <li>Inappropriate bradycardia for the degree of volume depletion.</li>
                        <li>Vomiting re-emerging after initial cessation.</li>
                        <li>Neurologic: incontinence, lethargy, pupillary changes.</li>
                        <li>Cushing's Triad (late sign).</li>
                    </ul>
                </div>
                <div class="bg-green-50 p-5 rounded-lg border border-green-200">
                    <h3 class="font-bold text-xl text-green-800 mb-3"><i class="fas fa-ambulance"></i> Emergency Action</h3>
                    <ul class="list-disc pl-5 text-gray-800 space-y-2">
                        <li><strong>Mannitol:</strong> 0.5 - 1.0 g/kg IV over 20 mins.</li>
                        <li><strong>OR 3% Hypertonic Saline:</strong> 5-10 mL/kg over 30 mins.</li>
                        <li>Elevate Head of Bed (HOB).</li>
                        <li>Reduce fluid rates aggressively (often by 1/3 to 1/2).</li>
                        <li>CT Head AFTER treatment initiates; do not delay treatment for imaging.</li>
                    </ul>
                </div>
            </div>

            <div class="mt-8 flex justify-between items-center border-t pt-4">
                <button class="px-6 py-2 bg-gray-200 text-gray-700 font-semibold rounded hover:bg-gray-300 transition-colors" data-prev-slide><i class="fas fa-arrow-left mr-2"></i> Previous</button>
                <button class="px-6 py-2 bg-blue-600 text-white font-semibold rounded hover:bg-blue-700 transition-colors shadow-md" data-next-slide>Next <i class="fas fa-arrow-right ml-2"></i></button>
            </div>
        </div>
    </div>

    <!-- Slide 25: Hyperchloremic Acidosis -->
    <div class="slide" id="slide25">
        <div class="p-8 max-w-4xl mx-auto bg-white rounded-xl shadow-lg border border-gray-200">
            <h1 class="text-3xl font-bold text-gray-800 mb-6 border-b pb-4 text-center"><i class="fas fa-chart-line text-blue-600 mr-3"></i> Hyperchloremic Metabolic Acidosis</h1>
            
            <div class="bg-yellow-50 p-6 rounded-lg mb-6 border border-yellow-200">
                <p class="text-lg text-gray-800">During successful DKA therapy, the ketosis resolves and the anion gap often closes, but patients may develop a <strong>non-anion gap metabolic acidosis (NAGMA)</strong>.</p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div>
                    <h3 class="font-bold text-xl text-gray-800 mb-3">Why does this happen?</h3>
                    <ul class="list-disc pl-5 text-gray-700 space-y-3 text-lg">
                        <li><strong>Chloride Load:</strong> Massive volume resuscitation with 0.9% Normal Saline delivers a huge unphysiological chloride load.</li>
                        <li><strong>Ketone Loss:</strong> Beta-hydroxybutyrate is lost in the urine. When lost, it takes a potential bicarbonate equivalent with it.</li>
                    </ul>
                </div>
                <div>
                    <h3 class="font-bold text-xl text-gray-800 mb-3">Clinical Implication</h3>
                    <ul class="list-disc pl-5 text-gray-700 space-y-3 text-lg">
                        <li>Do NOT confuse this with treatment failure.</li>
                        <li>Verify that the <strong>Anion Gap is closed</strong> (&lt; 12).</li>
                        <li>If the gap is closed, the remaining acidosis is hyperchloremic. You can transition to SubQ insulin; the NAGMA will resolve over 24-48 hours via renal chloride excretion.</li>
                        <li>Consider using Balanced Crystalloids (Lactated Ringer's or Plasmalyte) earlier in resuscitation to minimize this effect.</li>
                    </ul>
                </div>
            </div>

            <div class="mt-8 flex justify-between items-center border-t pt-4">
                <button class="px-6 py-2 bg-gray-200 text-gray-700 font-semibold rounded hover:bg-gray-300 transition-colors" data-prev-slide><i class="fas fa-arrow-left mr-2"></i> Previous</button>
                <button class="px-6 py-2 bg-blue-600 text-white font-semibold rounded hover:bg-blue-700 transition-colors shadow-md" data-next-slide>Next <i class="fas fa-arrow-right ml-2"></i></button>
            </div>
        </div>
    </div>
<!-- Slide 26: MCQ Question 1 -->
    <div class="slide" id="slide26">
        <div class="container">
            <div class="header">
                <h1>Knowledge Assessment</h1>
                <p>Test Your Understanding - Question 1</p>
            </div>
            <div class="content">
                <h2 class="section-title">Question 1: DKA Diagnosis</h2>
                <div class="quiz-container">
                    <div class="question-box">
                        <div class="quiz-icon">
                            <i class="fas fa-brain"></i>
                        </div>
                        <h3>Which laboratory finding best confirms DKA when direct ketone testing is available?</h3>
                    </div>
                    <div class="quiz-options">
                        <div class="quiz-option" data-on-click="selectQuizAnswer(this, 0, 1)">
                            <div class="option-letter">A</div>
                            <div class="option-text">Serum glucose > 300 mg/dL</div>
                        </div>
                        <div class="quiz-option" data-on-click="selectQuizAnswer(this, 1, 1)">
                            <div class="option-letter">B</div>
                            <div class="option-text">Urine ketones alone</div>
                        </div>
                        <div class="quiz-option" data-on-click="selectQuizAnswer(this, 2, 1)">
                            <div class="option-letter">C</div>
                            <div class="option-text">Elevated β-hydroxybutyrate with metabolic acidosis</div>
                        </div>
                        <div class="quiz-option" data-on-click="selectQuizAnswer(this, 3, 1)">
                            <div class="option-letter">D</div>
                            <div class="option-text">Serum osmolality > 320 mOsm/L</div>
                        </div>
                    </div>
                    <div id="quizExplanation1" class="quiz-explanation" style="display: none;">
                        <div class="explanation-content">
                            <h4><i class="fas fa-check-circle"></i> Correct Answer: C</h4>
                            <p>Direct β-hydroxybutyrate is the preferred ketone measurement. DKA is confirmed by
                                clinically significant ketosis plus metabolic acidosis; hyperglycemia alone is not enough,
                                urine ketones lag behind serum ketones, and marked hyperosmolality is more typical of
                                HHS.</p>
                        </div>
                    </div>
                    <div class="nav-buttons">
                        <button class="btn btn-secondary" data-on-click="prevSlide()"><i class="fas fa-arrow-left"></i>
                            Previous</button>
                        <button id="nextBtn1" class="btn" data-on-click="showSlide(23)" style="display: none;">Next Question
                            <i class="fas fa-arrow-right"></i></button>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Slide 27: MCQ Question 2 -->
    <div class="slide" id="slide27">
        <div class="container">
            <div class="header">
                <h1>Knowledge Assessment</h1>
                <p>Test Your Understanding - Question 2</p>
            </div>
            <div class="content">
                <h2 class="section-title">Question 2: Treatment Priority</h2>
                <div class="quiz-container">
                    <div class="question-box">
                        <div class="quiz-icon">
                            <i class="fas fa-syringe"></i>
                        </div>
                        <h3>In DKA management, what is the FIRST priority after ABCs?</h3>
                    </div>
                    <div class="quiz-options">
                        <div class="quiz-option" data-on-click="selectQuizAnswer(this, 0, 2)">
                            <div class="option-letter">A</div>
                            <div class="option-text">Start insulin infusion</div>
                        </div>
                        <div class="quiz-option" data-on-click="selectQuizAnswer(this, 1, 2)">
                            <div class="option-letter">B</div>
                            <div class="option-text">Administer bicarbonate</div>
                        </div>
                        <div class="quiz-option" data-on-click="selectQuizAnswer(this, 2, 2)">
                            <div class="option-letter">C</div>
                            <div class="option-text">Aggressive IV fluid resuscitation</div>
                        </div>
                        <div class="quiz-option" data-on-click="selectQuizAnswer(this, 3, 2)">
                            <div class="option-letter">D</div>
                            <div class="option-text">Broad-spectrum antibiotics</div>
                        </div>
                    </div>
                    <div id="quizExplanation2" class="quiz-explanation" style="display: none;">
                        <div class="explanation-content">
                            <h4><i class="fas fa-check-circle"></i> Correct Answer: C</h4>
                            <p>Fluid resuscitation is the cornerstone of DKA treatment. Insulin without adequate fluids
                                can worsen dehydration and hypotension. Bicarbonate is generally not recommended.
                                Antibiotics are only indicated if infection is suspected.</p>
                        </div>
                    </div>
                    <div class="nav-buttons">
                        <button class="btn btn-secondary" data-on-click="prevSlide()"><i class="fas fa-arrow-left"></i>
                            Previous</button>
                        <button id="nextBtn2" class="btn" data-on-click="showSlide(24)" style="display: none;">Next Question
                            <i class="fas fa-arrow-right"></i></button>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Slide 28: MCQ Question 3 -->
    <div class="slide" id="slide28">
        <div class="container">
            <div class="header">
                <h1>Knowledge Assessment</h1>
                <p>Test Your Understanding - Question 3</p>
            </div>
            <div class="content">
                <h2 class="section-title">Question 3: Potassium Management</h2>
                <div class="quiz-container">
                    <div class="question-box">
                        <div class="quiz-icon">
                            <i class="fas fa-heartbeat"></i>
                        </div>
                        <h3>When should IV insulin be held during DKA treatment?</h3>
                    </div>
                    <div class="quiz-options">
                        <div class="quiz-option" data-on-click="selectQuizAnswer(this, 0, 3)">
                            <div class="option-letter">A</div>
                            <div class="option-text">If potassium is &lt;3.3 mmol/L, until potassium is corrected</div>
                        </div>
                        <div class="quiz-option" data-on-click="selectQuizAnswer(this, 1, 3)">
                            <div class="option-letter">B</div>
                            <div class="option-text">Whenever potassium is below 5.0 mmol/L</div>
                        </div>
                        <div class="quiz-option" data-on-click="selectQuizAnswer(this, 2, 3)">
                            <div class="option-letter">C</div>
                            <div class="option-text">Only if serum potassium is low and the ECG is abnormal</div>
                        </div>
                        <div class="quiz-option" data-on-click="selectQuizAnswer(this, 3, 3)">
                            <div class="option-letter">D</div>
                            <div class="option-text">After the anion gap has closed</div>
                        </div>
                    </div>
                    <div id="quizExplanation3" class="quiz-explanation" style="display: none;">
                        <div class="explanation-content">
                            <h4><i class="fas fa-check-circle"></i> Correct Answer: A</h4>
                            <p>Insulin should be held if potassium is &lt;3.3 mmol/L because insulin will push potassium
                                intracellularly and can precipitate life-threatening hypokalemia. If potassium is
                                3.3-5.0 mmol/L, replace potassium while insulin continues.</p>
                        </div>
                    </div>
                    <div class="nav-buttons">
                        <button class="btn btn-secondary" data-on-click="prevSlide()"><i class="fas fa-arrow-left"></i>
                            Previous</button>
                        <button id="nextBtn3" class="btn" data-on-click="showSlide(25)" style="display: none;">Next Question
                            <i class="fas fa-arrow-right"></i></button>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Slide 29: MCQ Question 4 -->
    <div class="slide" id="slide29">
        <div class="container">
            <div class="header">
                <h1>Knowledge Assessment</h1>
                <p>Test Your Understanding - Question 4</p>
            </div>
            <div class="content">
                <h2 class="section-title">Question 4: Cerebral Edema</h2>
                <div class="quiz-container">
                    <div class="question-box">
                        <div class="quiz-icon">
                            <i class="fas fa-brain"></i>
                        </div>
                        <h3>Which patient is at HIGHEST risk for cerebral edema in DKA?</h3>
                    </div>
                    <div class="quiz-options">
                        <div class="quiz-option" data-on-click="selectQuizAnswer(this, 0, 4)">
                            <div class="option-letter">A</div>
                            <div class="option-text">45-year-old Type 2 diabetic</div>
                        </div>
                        <div class="quiz-option" data-on-click="selectQuizAnswer(this, 1, 4)">
                            <div class="option-letter">B</div>
                            <div class="option-text">12-year-old with new-onset Type 1 DM</div>
                        </div>
                        <div class="quiz-option" data-on-click="selectQuizAnswer(this, 2, 4)">
                            <div class="option-letter">C</div>
                            <div class="option-text">65-year-old with HHS</div>
                        </div>
                        <div class="quiz-option" data-on-click="selectQuizAnswer(this, 3, 4)">
                            <div class="option-letter">D</div>
                            <div class="option-text">30-year-old pregnant woman</div>
                        </div>
                    </div>
                    <div id="quizExplanation4" class="quiz-explanation" style="display: none;">
                        <div class="explanation-content">
                            <h4><i class="fas fa-check-circle"></i> Correct Answer: B</h4>
                            <p>Pediatric patients with new-onset Type 1 DM are at highest risk for cerebral edema. Risk
                                factors include young age, new-onset diabetes, severe acidosis (pH &lt;7.1), and
                                    bicarbonate administration. Cerebral edema is rare in adults and HHS.</p>
                        </div>
                    </div>
                    <div class="nav-buttons">
                        <button class="btn btn-secondary" data-on-click="prevSlide()"><i class="fas fa-arrow-left"></i>
                            Previous</button>
                        <button id="nextBtn4" class="btn" data-on-click="showSlide(26)" style="display: none;">Next Question
                            <i class="fas fa-arrow-right"></i></button>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Slide 30: MCQ Question 5 -->
    <div class="slide" id="slide30">
        <div class="container">
            <div class="header">
                <h1>Knowledge Assessment</h1>
                <p>Test Your Understanding - Question 5</p>
            </div>
            <div class="content">
                <h2 class="section-title">Question 5: DKA vs HHS</h2>
                <div class="quiz-container">
                    <div class="question-box">
                        <div class="quiz-icon">
                            <i class="fas fa-balance-scale"></i>
                        </div>
                        <h3>What differentiates DKA from HHS?</h3>
                    </div>
                    <div class="quiz-options">
                        <div class="quiz-option" data-on-click="selectQuizAnswer(this, 0, 5)">
                            <div class="option-letter">A</div>
                            <div class="option-text">Presence of ketosis</div>
                        </div>
                        <div class="quiz-option" data-on-click="selectQuizAnswer(this, 1, 5)">
                            <div class="option-letter">B</div>
                            <div class="option-text">Degree of hyperglycemia</div>
                        </div>
                        <div class="quiz-option" data-on-click="selectQuizAnswer(this, 2, 5)">
                            <div class="option-letter">C</div>
                            <div class="option-text">Presence of metabolic acidosis</div>
                        </div>
                        <div class="quiz-option" data-on-click="selectQuizAnswer(this, 3, 5)">
                            <div class="option-letter">D</div>
                            <div class="option-text">Patient age</div>
                        </div>
                    </div>
                    <div id="quizExplanation5" class="quiz-explanation" style="display: none;">
                        <div class="explanation-content">
                            <h4><i class="fas fa-check-circle"></i> Correct Answer: C</h4>
                            <p>DKA is defined by clinically significant ketosis with metabolic acidosis, whereas HHS is
                                dominated by severe hyperosmolality with little or no acidosis. The anion gap may support
                                the diagnosis, but it is not the defining criterion.</p>
                        </div>
                    </div>
                    <div class="nav-buttons">
                        <button class="btn btn-secondary" data-on-click="prevSlide()"><i class="fas fa-arrow-left"></i>
                            Previous</button>
                        <button id="nextBtn5" class="btn" data-on-click="showSlide(27)" style="display: none;">Complete
                            Assessment <i class="fas fa-arrow-right"></i></button>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Slide 31: Course Completion -->
    <!-- Slide 31: Completion -->
    <div class="slide" id="slide31">
        <div class="container">
            <div class="header">
                <h1>Course Completed!</h1>
                <p>Diabetic Ketoacidosis Management - References & Final Assessment</p>
            </div>
            <div class="content">
                <h2 class="section-title">Key Guidelines and Studies</h2>
                <div class="grid grid-cols-2 gap-6 mb-8">
                    <div class="bg-blue-50 p-4 rounded-lg">
                        <h4 class="font-bold text-blue-800">2024-2026 Hyperglycemic Crises Guidelines</h4>
                        <ul class="space-y-1 text-sm">
                            <li>• ADA & Multisociety Consensus on Hyperglycemic Crises (2024)</li>
                            <li>• Updated fluid and insulin protocols for DKA</li>
                            <li>• Potassium replacement and cerebral edema prevention</li>
                        </ul>
                    </div>
                    <div class="bg-green-50 p-4 rounded-lg">
                        <h4 class="font-bold text-green-800">Joint British Diabetes Societies</h4>
                        <ul class="space-y-1 text-sm">
                            <li>• Management of DKA in Adults</li>
                            <li>• Prevention of Hypokalemia</li>
                            <li>• Resolution Criteria</li>
                        </ul>
                    </div>
                </div>

                <div class="text-center">
                    <div class="bg-green-50 p-8 rounded-lg mb-6">
                        <i class="fas fa-trophy text-6xl text-green-600 mb-4"></i>
                        <h2 class="text-2xl font-bold text-green-800 mb-2">Congratulations!</h2>
                        <p class="text-lg text-green-700">You have successfully completed the Diabetic Ketoacidosis
                            (DKA) Management course.</p>
                    </div>
                    <button class="btn" data-on-click="handleCourseCompletion()">Complete Course</button>
                </div>
                <div class="text-center mt-8 text-sm text-gray-500">
                    <p>This course is based on current evidence-based guidelines including the 2024 ADA/Multisociety Hyperglycemic Crises Consensus and best practices in emergency medicine as of 2026.</p>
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
        const totalSlides = 27;

        function selectQuizAnswer(element, selectedIndex, questionNumber) {
            const correctAnswers = [2, 2, 0, 1, 2]; // Correct answers (0-indexed): C, C, A, B, C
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
            let content = '';
            switch (type) {
                case 'infection':
                    content = `<div class="p-4 bg-blue-50 rounded-lg border-l-4 border-blue-500"><h3 class="font-bold text-xl text-blue-700 mb-2">Infection</h3><p>Pneumonia, UTI, and skin/soft tissue infections are the most common triggers.</p></div>`;
                    break;
                case 'infarction':
                    content = `<div class="p-4 bg-red-50 rounded-lg border-l-4 border-red-500"><h3 class="font-bold text-xl text-red-700 mb-2">Infarction</h3><p>Myocardial infarction, stroke, or other ischemic events (e.g., mesenteric ischemia).</p></div>`;
                    break;
                case 'iatrogenic':
                    content = `<div class="p-4 bg-yellow-50 rounded-lg border-l-4 border-yellow-500"><h3 class="font-bold text-xl text-yellow-700 mb-2">Iatrogenic</h3><p>Medication-induced, such as from steroids, thiazides, or SGLT2 inhibitors.</p></div>`;
                    break;
                case 'incision':
                    content = `<div class="p-4 bg-green-50 rounded-lg border-l-4 border-green-500"><h3 class="font-bold text-xl text-green-700 mb-2">Incision (Surgery/Trauma)</h3><p>The stress of recent surgery or significant trauma.</p></div>`;
                    break;
                case 'intoxication':
                    content = `<div class="p-4 bg-purple-50 rounded-lg border-l-4 border-purple-500"><h3 class="font-bold text-xl text-purple-700 mb-2">Intoxication</h3><p>Alcohol abuse or other substance use.</p></div>`;
                    break;
                case 'initial':
                    content = `<div class="p-4 bg-orange-50 rounded-lg border-l-4 border-orange-500"><h3 class="font-bold text-xl text-orange-700 mb-2">Initial Presentation</h3><p>The first time a patient presents with new-onset Type 1 Diabetes.</p></div>`;
                    break;
                case 'insulin':
                    content = `<div class="p-4 bg-gray-100 rounded-lg border-l-4 border-gray-500"><h3 class="font-bold text-xl text-gray-700 mb-2">Insulin Non-compliance</h3><p>The most common cause: missed or inadequate insulin doses.</p></div>`;
                    break;
            }
            detailsContainer.innerHTML = content;
            detailsContainer.scrollIntoView({ behavior: 'smooth', block: 'center' });
        }


        // Legacy function removed



        function closeAuthorBox() {
            document.getElementById('author-box').style.display = 'none';
        }

        function resetPresentation() {
            document.getElementById('details').innerHTML = '';
            document.getElementById('author-box').style.display = 'flex';
            showSlide(1);
        }

        function showCopyrightInfo() {
            alert('© 2026 Emergency Medicine Education Platform\n\nAll content is for educational purposes only and is not intended as medical advice.\n\nCreated by AAliMD 🇸🇦\n\nReferences and guidelines cited are current as of 2026.');
        }

        function handleCourseCompletion() {
            window.markCourseAsCompleted(CURRENT_COURSE_ID, '<?php echo htmlspecialchars($_SESSION['csrf_token'] ?? '', ENT_QUOTES); ?>');
        }

        // Function to show success message
        // Simple success message function
        function showSuccessMessage(message) {
            alert("🎉 " + message + " \n\nYou can now view your progress in the dashboard!");
            // Redirect to courses page after a short delay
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

        // Function to close the author box
        function closeAuthorBox() {
            document.getElementById('author-box').style.display = 'none';
        }

        // Function to show copyright info


        document.addEventListener('DOMContentLoaded', () => {
            showSlide(1);
        });
    </script>

    <script nonce="<?php echo $cspNonce; ?>">
        // Theme Restoration
        if (localStorage.getItem('theme') === 'dark') {
            document.body.classList.add('dark-mode');
            document.documentElement.classList.add('dark-mode');
            const icon = document.querySelector('.theme-toggle-btn i');
            if (icon) {
                icon.classList.remove('fa-moon');
                icon.classList.add('fa-sun');
            }
        }


    </script>
</body>

</html>
