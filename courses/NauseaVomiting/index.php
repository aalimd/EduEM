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
$courseTitle = 'Nausea & Vomiting';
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
    <!-- Font Awesome 6.5.1 -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <!-- Using local production-ready Tailwind CSS -->
    <link rel="stylesheet" href="../../css/tailwind.min.css">
    <script nonce="<?php echo $cspNonce; ?>" src="../../assets/script.js?v=2.4"></script>
    <style>
        /* =====================================================
           THEME CONFIGURATION - CHANGE COLORS HERE
           ===================================================== */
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

            --course-id:
                <?php echo (int) ($course_id ?? 0); ?>
            ;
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
        }

        /* Semantic Classes */
        .nv-card {
            background: var(--card-bg);
            border-radius: 16px;
            padding: 1.5rem;
            border: 1px solid var(--card-border);
            transition: all 0.3s ease;
            box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1), 0 2px 4px -1px rgba(0, 0, 0, 0.06);
        }

        .nv-icon-card {
            background: var(--card-bg);
            border-radius: 16px;
            padding: 1.75rem;
            text-align: center;
            border: 1px solid var(--card-border);
            cursor: pointer;
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            position: relative;
            overflow: hidden;
        }

        .nv-icon-card:hover {
            transform: translateY(-6px) scale(1.02);
            box-shadow: 0 20px 40px -15px var(--primary-glow), 0 0 0 2px var(--primary-light);
            border-color: transparent;
        }

        /* Dark Mode Specific Styles */
        .dark-mode .nv-card,
        .dark-mode .nv-icon-card {
            box-shadow: 0 10px 15px -3px rgba(0, 0, 0, 0.5);
        }

        .dark-mode .header {
            background: linear-gradient(135deg, #1e3a8a 0%, #0e7490 50%, #5b21b6 100%);
        }

        .nv-section-title {
            color: var(--primary-dark);
            font-size: clamp(1.25rem, 3.5vw, 1.75rem);
            margin-bottom: 1.25rem;
            font-weight: 700;
            display: flex;
            align-items: center;
            gap: 0.75rem;
        }

        .dark-mode .nv-section-title {
            color: var(--primary);
        }

        /* Theme Toggle Button */
        .theme-toggle-btn {
            position: fixed;
            top: auto;
            bottom: 90px;
            left: 24px;
            right: auto;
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

        .dark-mode .theme-toggle-btn {
            background: rgba(30, 41, 59, 0.9);
            border-color: var(--gray-700);
            color: var(--yellow-400, #fbbf24);
        }

        .theme-toggle-btn:hover {
            transform: rotate(15deg) scale(1.1);
        }

        /* =====================================================
           BASE & TYPOGRAPHY
           ===================================================== */
        * {
            box-sizing: border-box;
        }

        html {
            scroll-behavior: smooth;
        }

        body {
            font-family: 'Inter', -apple-system, BlinkMacSystemFont, sans-serif;
            background: var(--slide-bg);
            color: var(--text-main);
            -webkit-font-smoothing: antialiased;
            -moz-osx-font-smoothing: grayscale;
            -webkit-user-select: none;
            -moz-user-select: none;
            user-select: none;
            min-height: 100vh;
            margin: 0;
            padding: 0;
            transition: background 0.3s ease, color 0.3s ease;
        }

        /* =====================================================
           SLIDE SYSTEM
           ===================================================== */
        .slide {
            min-height: 100vh;
            width: 100%;
            display: none;
            align-items: center;
            justify-content: center;
            padding: 2rem 1rem 6rem;
            animation: slideIn 0.5s ease-out;
        }

        .slide.active {
            display: flex;
        }

        @keyframes slideIn {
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
            max-width: 1100px;
            width: 100%;
            background: var(--card-bg);
            backdrop-filter: blur(20px);
            -webkit-backdrop-filter: blur(20px);
            border-radius: 24px;
            box-shadow:
                0 25px 50px -12px rgba(0, 0, 0, 0.1),
                0 0 0 1px rgba(255, 255, 255, 0.1),
                inset 0 1px 0 rgba(255, 255, 255, 0.1);
            overflow: hidden;
            border: 1px solid var(--card-border);
        }

        /* =====================================================
           HEADER - GRADIENT HERO
           ===================================================== */
        .header {
            background: linear-gradient(135deg, var(--primary) 0%, var(--secondary) 50%, var(--accent) 100%);
            background-size: 200% 200%;
            animation: gradientShift 8s ease infinite;
            color: white;
            padding: 3rem 2.5rem;
            text-align: center;
            position: relative;
            overflow: hidden;
        }

        .header::before {
            content: '';
            position: absolute;
            top: -50%;
            left: -50%;
            width: 200%;
            height: 200%;
            background: radial-gradient(circle, rgba(255, 255, 255, 0.1) 0%, transparent 50%);
            animation: shimmer 3s linear infinite;
        }

        @keyframes gradientShift {

            0%,
            100% {
                background-position: 0% 50%;
            }

            50% {
                background-position: 100% 50%;
            }
        }

        @keyframes shimmer {
            0% {
                transform: rotate(0deg);
            }

            100% {
                transform: rotate(360deg);
            }
        }

        .header h1 {
            font-size: clamp(1.75rem, 5vw, 2.5rem);
            font-weight: 800;
            margin-bottom: 0.5rem;
            position: relative;
            text-shadow: 0 2px 10px rgba(0, 0, 0, 0.2);
        }

        .header p {
            font-size: clamp(0.95rem, 2.5vw, 1.15rem);
            opacity: 0.95;
            position: relative;
        }

        /* =====================================================
           CONTENT AREA
           ===================================================== */
        .content {
            padding: clamp(1.5rem, 5vw, 2.5rem);
        }

        .section-title {
            color: var(--primary-dark);
            font-size: clamp(1.25rem, 3.5vw, 1.75rem);
            margin-bottom: 1.25rem;
            font-weight: 700;
            display: flex;
            align-items: center;
            gap: 0.75rem;
        }

        .section-title::before {
            content: '';
            width: 5px;
            height: 1.5em;
            background: linear-gradient(180deg, var(--primary), var(--secondary));
            border-radius: 3px;
        }

        /* =====================================================
           PREMIUM BUTTONS
           ===================================================== */
        .btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 0.5rem;
            padding: 0.875rem 1.75rem;
            font-size: 0.95rem;
            font-weight: 600;
            border-radius: 12px;
            border: none;
            cursor: pointer;
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            position: relative;
            overflow: hidden;
            text-decoration: none;
        }

        .btn::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.3), transparent);
            transition: left 0.5s;
        }

        .btn:hover::before {
            left: 100%;
        }

        /* Primary Button - Gradient with Glow */
        .btn-primary {
            background: linear-gradient(135deg, var(--primary) 0%, var(--primary-dark) 100%);
            color: white;
            box-shadow: 0 4px 15px var(--primary-glow), 0 1px 3px rgba(0, 0, 0, 0.1);
        }

        .btn-primary:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 25px var(--primary-glow), 0 4px 10px rgba(0, 0, 0, 0.15);
        }

        /* Secondary Button - Outlined with Fill on Hover */
        .btn-secondary {
            background: white;
            color: var(--gray-700);
            border: 2px solid var(--gray-200);
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.05);
        }

        .btn-secondary:hover {
            background: var(--gray-50);
            border-color: var(--primary-light);
            color: var(--primary-dark);
            transform: translateY(-2px);
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
        }

        /* Success Button - For Completion */
        .btn-success {
            background: linear-gradient(135deg, var(--success) 0%, var(--success-dark) 100%);
            color: white;
            box-shadow: 0 4px 15px rgba(16, 185, 129, 0.4);
        }

        .btn-success:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 25px rgba(16, 185, 129, 0.5);
        }

        .nav-buttons {
            display: flex;
            flex-wrap: wrap;
            gap: 1rem;
            justify-content: space-between;
            margin-top: 2rem;
            padding-top: 1.5rem;
            border-top: 1px solid var(--gray-200);
        }

        /* =====================================================
           PROGRESS BAR - PREMIUM
           ===================================================== */
        .progress-bar {
            height: 4px;
            background: var(--gray-200);
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            z-index: 1000;
        }

        .progress-fill {
            height: 100%;
            background: linear-gradient(90deg, var(--primary), var(--secondary), var(--accent));
            background-size: 200% 100%;
            animation: progressGlow 2s ease infinite;
            width: 0%;
            transition: width 0.4s ease;
            border-radius: 0 4px 4px 0;
            box-shadow: 0 0 10px var(--primary-glow);
        }

        @keyframes progressGlow {

            0%,
            100% {
                background-position: 0% 50%;
            }

            50% {
                background-position: 100% 50%;
            }
        }

        /* =====================================================
           CARDS & HIGHLIGHTS
           ===================================================== */
        .card {
            background: white;
            border-radius: 16px;
            padding: 1.5rem;
            border: 1px solid var(--gray-200);
            transition: all 0.3s ease;
        }

        .icon-card {
            background: linear-gradient(135deg, var(--gray-50) 0%, white 100%);
            border-radius: 16px;
            padding: 1.75rem;
            text-align: center;
            border: 1px solid var(--gray-200);
            cursor: pointer;
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        }

        .icon-card:hover {
            transform: translateY(-6px) scale(1.02);
            box-shadow: 0 20px 40px -15px var(--primary-glow), 0 0 0 2px var(--primary-light);
            border-color: transparent;
        }

        .icon-card i {
            font-size: 2.5rem;
            margin-bottom: 1rem;
            background: linear-gradient(135deg, var(--primary), var(--secondary));
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }

        .icon-card h3 {
            font-weight: 700;
            font-size: 1.1rem;
            color: var(--gray-800);
            margin-bottom: 0.5rem;
        }

        .highlight-box {
            background: linear-gradient(135deg, #eff6ff 0%, #f0f9ff 100%);
            border-left: 4px solid var(--primary);
            padding: 1.25rem 1.5rem;
            border-radius: 0 12px 12px 0;
            margin: 1.5rem 0;
        }

        .highlight-box.warning {
            background: linear-gradient(135deg, #fef3c7 0%, #fffbeb 100%);
            border-left-color: var(--warning);
        }

        /* =====================================================
           QUIZ STYLES - PREMIUM
           ===================================================== */
        .quiz-option {
            background: white;
            padding: 1rem 1.25rem;
            margin: 0.75rem 0;
            border-radius: 12px;
            cursor: pointer;
            transition: all 0.3s ease;
            border: 2px solid var(--gray-200);
            display: flex;
            align-items: center;
            gap: 0.75rem;
        }

        .quiz-option:hover:not(.disabled) {
            border-color: var(--primary);
            background: var(--gray-50);
            transform: translateX(4px);
        }

        .quiz-option.selected.correct {
            background: linear-gradient(135deg, #d1fae5 0%, #ecfdf5 100%);
            border-color: var(--success);
            color: #065f46;
        }

        .quiz-option.selected.incorrect {
            background: linear-gradient(135deg, #fee2e2 0%, #fef2f2 100%);
            border-color: var(--danger);
            color: #991b1b;
        }

        .quiz-option.disabled {
            pointer-events: none;
            opacity: 0.8;
        }

        .quiz-explanation {
            margin-top: 1.5rem;
            padding: 1.25rem;
            background: linear-gradient(135deg, #eff6ff 0%, #f0f9ff 100%);
            border-radius: 12px;
            border-left: 4px solid var(--primary);
        }

        /* Complete Button - Compact */
        .complete-btn {
            position: fixed;
            bottom: 24px;
            left: 50%;
            transform: translateX(-50%);
            background: linear-gradient(135deg, var(--success), var(--success-dark));
            color: white;
            padding: 0.6rem 1.25rem;
            border-radius: 50px;
            font-size: 0.8rem;
            font-weight: 700;
            border: none;
            cursor: pointer;
            z-index: 1002;
            display: flex;
            align-items: center;
            gap: 0.4rem;
            box-shadow: 0 6px 20px rgba(16, 185, 129, 0.4), 0 0 0 2px rgba(255, 255, 255, 0.3);
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        .complete-btn:hover {
            transform: translateX(-50%) translateY(-3px) scale(1.05);
            box-shadow: 0 15px 40px rgba(16, 185, 129, 0.5), 0 0 0 4px rgba(255, 255, 255, 0.4);
        }

        .complete-btn:disabled {
            background: linear-gradient(135deg, #9ca3af, #6b7280);
            cursor: not-allowed;
            opacity: 0.7;
        }

        .complete-btn::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.3), transparent);
            animation: completeShine 3s infinite;
        }

        @keyframes completeShine {
            0% {
                left: -100%;
            }

            50%,
            100% {
                left: 100%;
            }
        }

        /* Floating Buttons */
        .home-btn,
        .forum-btn,
        .copyright-btn {
            position: fixed;
            right: 20px;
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
            color: white;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.2);
            cursor: pointer;
        }

        .home-btn {
            bottom: 20px;
            background-color: var(--primary);
            font-size: 1.5rem;
        }

        .forum-btn {
            bottom: 80px;
            background-color: var(--secondary);
        }

        .copyright-btn {
            bottom: 140px;
            background-color: var(--primary);
        }

        .home-btn:hover,
        .forum-btn:hover,
        .copyright-btn:hover {
            transform: scale(1.1);
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.3);
        }

        .forum-btn:hover {
            background: var(--primary);
        }

        .copyright-btn:hover {
            background: var(--secondary);
        }

        .home-btn:hover {
            background: var(--secondary);
        }

        /* Author Box */
        .author-box {
            position: fixed;
            bottom: 24px;
            left: 24px;
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(10px);
            border-radius: 12px;
            padding: 0.625rem 1rem;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
            z-index: 1001;
            display: flex;
            align-items: center;
            gap: 0.5rem;
            font-size: 0.8rem;
            color: var(--gray-600);
            border: 1px solid var(--gray-200);
        }

        .author-box a {
            color: var(--primary);
            text-decoration: none;
            font-weight: 600;
        }

        .author-close-btn {
            background: none;
            border: none;
            color: var(--gray-400);
            cursor: pointer;
            padding: 0;
            font-size: 1.1rem;
            line-height: 1;
        }

        /* Animations */
        @keyframes fadeIn {
            from {
                opacity: 0;
                transform: translateY(10px);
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
                transform: scale(1);
            }

            50% {
                opacity: 0.8;
                transform: scale(1.05);
            }
        }

        .pulse {
            animation: pulse 2s infinite ease-in-out;
        }

        /* Grid System */
        .grid-2 {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
            gap: 1.5rem;
        }

        .grid-3 {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
            gap: 1.25rem;
        }

        /* Responsive */
        @media (max-width: 768px) {
            .slide {
                padding: 1rem 0.75rem 180px; /* Huge buffer to scroll past buttons */
            }

            .container {
                border-radius: 20px;
            }
            .header { padding: 2rem 1.5rem; }
            .content { padding: 1.25rem; }
            .btn { width: 100%; justify-content: center; min-height: 52px; }
            
            .nav-buttons { flex-direction: column; gap: 0.75rem; }
            .nav-buttons .btn-secondary { order: 2; }
            .nav-buttons .btn-primary { order: 1; }

            /* Standardize Floating Buttons */
            .home-btn,
            .forum-btn,
            .copyright-btn,
            .theme-toggle-btn,
            .complete-btn {
                width: 38px !important;
                height: 38px !important;
                font-size: 1rem !important;
                border-radius: 50% !important;
                display: flex !important;
                align-items: center !important;
                justify-content: center !important;
                padding: 0 !important;
                box-shadow: 0 4px 10px rgba(0,0,0,0.2) !important;
                position: fixed !important;
                z-index: 1010 !important;
            }

            /* Hide text in Complete button */
            .complete-btn span { display: none; }
            .complete-btn i { margin: 0 !important; font-size: 1.1rem; }

            /* Right Stack */
            .home-btn      { right: 15px; bottom: 15px; }
            .forum-btn     { right: 15px; bottom: 65px; }
            .copyright-btn { right: 15px; bottom: 115px; }
            .complete-btn  { right: 15px; bottom: 165px; left: auto !important; transform: none !important; background: linear-gradient(135deg, #10b981, #059669) !important; color: white !important; }

            /* Left Stack */
            .author-box {
                bottom: 15px;
                left: 15px;
                padding: 6px 10px;
                font-size: 0.7rem;
                max-width: 120px;
                white-space: nowrap;
                overflow: hidden;
                text-overflow: ellipsis;
                background: rgba(255, 255, 255, 0.9);
                backdrop-filter: blur(4px);
                border: 1px solid rgba(0,0,0,0.1);
            }
            
            .theme-toggle-btn {
                left: 15px;
                right: auto;
                bottom: 65px; /* Above Author Box */
            }

            .author-close-btn { display: none; }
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
        const CURRENT_COURSE_ID = Number(getComputedStyle(document.documentElement).getPropertyValue('--course-id')) || <?php echo (int) ($course_id ?? 0); ?>;

        // Instant theme application
        (function () {
            const savedTheme = localStorage.getItem('theme');
            if (savedTheme === 'dark') {
                document.documentElement.classList.add('dark-mode');
            }
        })();

    </script>
    <div class="progress-bar">
        <div class="progress-fill"></div>
    </div>

    <!-- Theme Toggle -->

    <!-- Slide 1: Welcome -->
    <div class="slide active" id="slide1">
        <div class="container">
            <div class="header">
                <h1><i class="fas fa-stethoscope pulse"></i> <?php echo htmlspecialchars($courseTitle); ?></h1>
                <p><?php echo htmlspecialchars($courseSubtitle); ?> | <?php echo $courseYear; ?> Edition</p>
                <p>Clinical Assessment & Management</p>
                <p>A Core Concepts Guide</p>
            </div>
            <div class="content">
                <h2 class="nv-section-title">Educational Objectives</h2>
                <p class="text-xl text-gray-600 mb-6">This comprehensive course covers the pathophysiology, evaluation,
                    and evidence-based management of nausea and vomiting. By the end, you will be able to:</p>
                <div class="grid-3">
                    <div class="nv-icon-card">
                        <i class="fas fa-brain text-blue-500"></i>
                        <h3 class="font-bold text-xl mb-2">Pathophysiology</h3>
                        <p class="text-lg">Understand the vomiting center, CTZ, and neurotransmitter pathways</p>
                    </div>
                    <div class="nv-icon-card">
                        <i class="fas fa-search-plus text-green-500"></i>
                        <h3 class="font-bold text-xl mb-2">Differential Diagnosis</h3>
                        <p class="text-lg">Distinguish between life-threatening and benign causes using red flags</p>
                    </div>
                    <div class="nv-icon-card">
                        <i class="fas fa-prescription-bottle-alt text-purple-500"></i>
                        <h3 class="font-bold text-xl mb-2">Pharmacology</h3>
                        <p class="text-lg">Select appropriate antiemetics based on the underlying mechanism</p>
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

    <!-- Slide 2: Pathophysiology -->
    <div class="slide" id="slide2">
        <div class="container">
            <div class="header">
                <h1><i class="fas fa-flask"></i> Pathophysiology</h1>
                <p>The Physiology of Emesis</p>
            </div>
            <div class="content">
                <h2 class="nv-section-title">The Vomiting Center</h2>
                <div class="grid-2">
                    <div class="nv-icon-card">
                        <i class="fas fa-bullseye text-red-500"></i>
                        <h3 class="font-bold text-xl mb-3">Central Command</h3>
                        <p class="text-lg">Located in the medulla oblongata, the "Vomiting Center" coordinates the
                            complex act of emesis involving the diaphragm, stomach, and abdominal muscles.</p>
                    </div>
                    <div class="nv-icon-card">
                        <i class="fas fa-network-wired text-blue-500"></i>
                        <h3 class="font-bold text-xl mb-3">Key Inputs</h3>
                        <ul class="text-lg space-y-2 text-left">
                            <li>• Chemoreceptor Trigger Zone (CTZ)</li>
                            <li>• Vestibular System (Motion sickness)</li>
                            <li>• GI Tract (Vagus nerve)</li>
                            <li>• Higher CNS Centers (Anxiety, sights)</li>
                        </ul>
                    </div>
                </div>
                <div class="icon-card mt-6">
                    <i class="fas fa-capsules text-purple-500"></i>
                    <h3 class="font-bold text-xl mb-3">Neurotransmitters</h3>
                    <p class="text-lg">Major receptors involved: Serotonin (5-HT3), Dopamine (D2), Histamine (H1),
                        Acetylcholine (M1), and Substance P (NK1).</p>
                </div>
                <div class="nav-buttons">
                    <button class="btn btn-secondary" data-on-click="prevSlide()"><i class="fas fa-arrow-left"></i>
                        Previous</button>
                    <button class="btn btn-primary" data-on-click="nextSlide()">Next <i
                            class="fas fa-arrow-right"></i></button>
                </div>
            </div>
        </div>
    </div>

    <!-- Slide 3: Chemoreceptor Trigger Zone -->
    <div class="slide" id="slide3">
        <div class="container">
            <div class="header">
                <h1><i class="fas fa-biohazard"></i> The CTZ</h1>
                <p>Chemoreceptor Trigger Zone</p>
            </div>
            <div class="content">
                <h2 class="nv-section-title">Area Postrema</h2>
                <div class="grid-2">
                    <div class="nv-icon-card">
                        <i class="fas fa-shield-alt text-orange-500"></i>
                        <h3 class="font-bold text-xl mb-3">Outside the BBB</h3>
                        <p class="text-lg">The CTZ is located in the area postrema at the floor of the 4th ventricle,
                            outside the Blood-Brain Barrier. This allows it to detect toxins in the blood and CSF.</p>
                    </div>
                    <div class="nv-icon-card">
                        <i class="fas fa-exclamation-triangle text-red-500"></i>
                        <h3 class="font-bold text-xl mb-3">Common Triggers</h3>
                        <ul class="text-lg space-y-2 text-left">
                            <li>• Uremia & Electrolyte imbalances</li>
                            <li>• Chemotherapy agents</li>
                            <li>• Opioids</li>
                            <li>• Bacterial toxins</li>
                            <li>• Ketoacidosis</li>
                        </ul>
                    </div>
                </div>
                <div class="nav-buttons">
                    <button class="btn btn-secondary" data-on-click="prevSlide()"><i class="fas fa-arrow-left"></i>
                        Previous</button>
                    <button class="btn btn-primary" data-on-click="nextSlide()">Next <i
                            class="fas fa-arrow-right"></i></button>
                </div>
            </div>
        </div>
    </div>

    <!-- Slide 4: Etiology -->
    <div class="slide" id="slide4">
        <div class="container">
            <div class="header">
                <h1><i class="fas fa-list-ul"></i> Etiology</h1>
                <p>Differential Diagnosis</p>
            </div>
            <div class="content">
                <h2 class="nv-section-title">Categories of Causes</h2>
                <div class="grid-3">
                    <div class="nv-icon-card">
                        <i class="fas fa-procedures text-blue-500"></i>
                        <h3 class="font-bold text-xl mb-3">Intra-abdominal</h3>
                        <ul class="text-lg space-y-2 text-left">
                            <li>• Obstruction</li>
                            <li>• Gastroparesis</li>
                            <li>• Pancreatitis</li>
                            <li>• Cholecystitis</li>
                            <li>• Appendicitis</li>
                        </ul>
                    </div>
                    <div class="nv-icon-card">
                        <i class="fas fa-brain text-purple-500"></i>
                        <h3 class="font-bold text-xl mb-3">CNS & Metabolic</h3>
                        <ul class="text-lg space-y-2 text-left">
                            <li>• Increased ICP</li>
                            <li>• Migraine</li>
                            <li>• DKA / Uremia</li>
                            <li>• Hypercalcemia</li>
                            <li>• Meningitis</li>
                        </ul>
                    </div>
                    <div class="nv-icon-card">
                        <i class="fas fa-pills text-green-500"></i>
                        <h3 class="font-bold text-xl mb-3">Drugs & Toxins</h3>
                        <ul class="text-lg space-y-2 text-left">
                            <li>• Chemotherapy</li>
                            <li>• Opioids</li>
                            <li>• Antibiotics</li>
                            <li>• Alcohol</li>
                            <li>• Digoxin toxicity</li>
                        </ul>
                    </div>
                </div>
                <div class="nav-buttons">
                    <button class="btn btn-secondary" data-on-click="prevSlide()"><i class="fas fa-arrow-left"></i>
                        Previous</button>
                    <button class="btn btn-primary" data-on-click="nextSlide()">Next <i
                            class="fas fa-arrow-right"></i></button>
                </div>
            </div>
        </div>
    </div>

    <!-- Slide 5: Evaluation - History -->
    <div class="slide" id="slide5">
        <div class="container">
            <div class="header">
                <h1><i class="fas fa-user-md"></i> Clinical Evaluation</h1>
                <p>History Taking</p>
            </div>
            <div class="content">
                <h2 class="nv-section-title">Key Historical Features</h2>
                <div class="grid-2">
                    <div class="nv-icon-card">
                        <i class="fas fa-clock text-blue-500"></i>
                        <h3 class="font-bold text-xl mb-3">Timing & Duration</h3>
                        <p class="text-lg">Acute (&lt; 1 week) vs Chronic (> 1 month). Morning vomiting suggests pregnancy,
                                uremia, or increased ICP. Post-prandial often indicates obstruction or gastroparesis.
                        </p>
                    </div>
                    <div class="nv-icon-card">
                        <i class="fas fa-tint text-red-500"></i>
                        <h3 class="font-bold text-xl mb-3">Vomitus Characteristics</h3>
                        <ul class="text-lg space-y-2 text-left">
                            <li>• <strong>Bilious:</strong> Distal obstruction (Green/Yellow)</li>
                            <li>• <strong>Undigested food:</strong> Achalasia, Zenker's, Gastric outlet obstruction</li>
                            <li>• <strong>Feculent:</strong> Distal bowel obstruction</li>
                            <li>• <strong>Hematemesis:</strong> GI bleed (Ulcer, Mallory-Weiss)</li>
                        </ul>
                    </div>
                </div>
                <div class="nav-buttons">
                    <button class="btn btn-secondary" data-on-click="prevSlide()"><i class="fas fa-arrow-left"></i>
                        Previous</button>
                    <button class="btn btn-primary" data-on-click="nextSlide()">Next <i
                            class="fas fa-arrow-right"></i></button>
                </div>
            </div>
        </div>
    </div>

    <!-- Slide 6: Red Flags -->
    <div class="slide" id="slide6">
        <div class="container">
            <div class="header">
                <h1><i class="fas fa-flag text-red-100"></i> Red Flags</h1>
                <p>Signs of Serious Pathology</p>
            </div>
            <div class="content">
                <h2 class="nv-section-title">Warning Signs Requiring Urgent Workup</h2>
                <div class="grid-2">
                    <div class="nv-icon-card">
                        <i class="fas fa-exclamation-circle text-red-600"></i>
                        <h3 class="font-bold text-xl mb-3">Abdominal & Systemic</h3>
                        <ul class="text-lg space-y-2 text-left">
                            <li>• Acute severe abdominal pain (Surgical abdomen)</li>
                            <li>• Hematemesis or melena</li>
                            <li>• Feculent vomiting</li>
                            <li>• Significant weight loss</li>
                            <li>• Signs of dehydration/shock</li>
                        </ul>
                    </div>
                    <div class="nv-icon-card">
                        <i class="fas fa-brain text-red-600"></i>
                        <h3 class="font-bold text-xl mb-3">Neurological</h3>
                        <ul class="text-lg space-y-2 text-left">
                            <li>• Headache alone with vomiting</li>
                            <li>• Focal neurological deficits</li>
                            <li>• Altered mental status</li>
                            <li>• History of head trauma</li>
                            <li>• Nuchal rigidity (Meningitis)</li>
                        </ul>
                    </div>
                </div>
                <div class="nav-buttons">
                    <button class="btn btn-secondary" data-on-click="prevSlide()"><i class="fas fa-arrow-left"></i>
                        Previous</button>
                    <button class="btn btn-primary" data-on-click="nextSlide()">Next <i
                            class="fas fa-arrow-right"></i></button>
                </div>
            </div>
        </div>
    </div>

    <!-- Slide 7: Physical Examination -->
    <div class="slide" id="slide7">
        <div class="container">
            <div class="header">
                <h1><i class="fas fa-diagnoses"></i> Physical Exam</h1>
                <p>Systematic Approach</p>
            </div>
            <div class="content">
                <h2 class="nv-section-title">Focused Examination</h2>
                <div class="grid-3">
                    <div class="nv-icon-card">
                        <i class="fas fa-tint text-blue-500"></i>
                        <h3 class="font-bold text-xl mb-3">Volume Status</h3>
                        <p class="text-lg">Assess skin turgor, mucous membranes, capillary refill, pulse rate, and
                            orthostatic vitals to determine dehydration severity.</p>
                    </div>
                    <div class="nv-icon-card">
                        <i class="fas fa-procedures text-green-500"></i>
                        <h3 class="font-bold text-xl mb-3">Abdominal Exam</h3>
                        <p class="text-lg">Check for distension, bowel sounds (high-pitched vs silent), localized
                            tenderness, organomegaly, and peritoneal signs.</p>
                    </div>
                    <div class="nv-icon-card">
                        <i class="fas fa-eye text-purple-500"></i>
                        <h3 class="font-bold text-xl mb-3">Neurological</h3>
                        <p class="text-lg">Evaluate for nystagmus (vestibular), papilledema (ICP), cranial nerve
                            deficits, and cerebellar signs.</p>
                    </div>
                </div>
                <div class="nav-buttons">
                    <button class="btn btn-secondary" data-on-click="prevSlide()"><i class="fas fa-arrow-left"></i>
                        Previous</button>
                    <button class="btn btn-primary" data-on-click="nextSlide()">Next <i
                            class="fas fa-arrow-right"></i></button>
                </div>
            </div>
        </div>
    </div>

    <!-- Slide 8: Diagnostic Workup -->
    <div class="slide" id="slide8">
        <div class="container">
            <div class="header">
                <h1><i class="fas fa-vials"></i> Diagnostic Workup</h1>
                <p>Labs & Imaging</p>
            </div>
            <div class="content">
                <h2 class="nv-section-title">Targeted Investigations</h2>
                <div class="grid-2">
                    <div class="nv-icon-card">
                        <i class="fas fa-flask text-blue-500"></i>
                        <h3 class="font-bold text-xl mb-3">Laboratory Tests</h3>
                        <ul class="text-lg space-y-2 text-left">
                            <li>• <strong>Electrolytes:</strong> Hypokalemia, metabolic alkalosis</li>
                            <li>• <strong>Glucose:</strong> DKA / Hypoglycemia</li>
                            <li>• <strong>Renal Function:</strong> Prerenal azotemia (BUN:Cr > 20)</li>
                            <li>• <strong>Lipase:</strong> Pancreatitis</li>
                            <li>• <strong>Pregnancy Test (Beta-hCG)</strong>: All women of childbearing age</li>
                        </ul>
                    </div>
                    <div class="nv-icon-card">
                        <i class="fas fa-x-ray text-gray-500"></i>
                        <h3 class="font-bold text-xl mb-3">Imaging</h3>
                        <ul class="text-lg space-y-2 text-left">
                            <li>• <strong>Abdominal X-ray:</strong> Obstruction (Air-fluid levels), Perforation (Free
                                air)</li>
                            <li>• <strong>CT Abdomen:</strong> Appendicitis, Diverticulitis, Masses</li>
                            <li>• <strong>CT Head:</strong> Suspected increased ICP or hemorrhage</li>
                            <li>• <strong>Ultrasound:</strong> Gallbladder, Ectopic pregnancy</li>
                        </ul>
                    </div>
                </div>
                <div class="nav-buttons">
                    <button class="btn btn-secondary" data-on-click="prevSlide()"><i class="fas fa-arrow-left"></i>
                        Previous</button>
                    <button class="btn btn-primary" data-on-click="nextSlide()">Next <i
                            class="fas fa-arrow-right"></i></button>
                </div>
            </div>
        </div>
    </div>

    <!-- Slide 9: Management Principles -->
    <div class="slide" id="slide9">
        <div class="container">
            <div class="header">
                <h1><i class="fas fa-heartbeat"></i> General Management</h1>
                <p>Supportive Care</p>
            </div>
            <div class="content">
                <h2 class="nv-section-title">Initial Stabilization</h2>
                <div class="grid-2">
                    <div class="nv-icon-card">
                        <i class="fas fa-tint text-blue-500"></i>
                        <h3 class="font-bold text-xl mb-3">Fluid Resuscitation</h3>
                        <p class="text-lg">IV Normal Saline or Lactated Ringer's for signficant volume depletion.
                            Consider maintenance fluids with KCl for ongoing losses (once renal function confirmed).</p>
                    </div>
                    <div class="nv-icon-card">
                        <i class="fas fa-utensils text-green-500"></i>
                        <h3 class="font-bold text-xl mb-3">Dietary Modification</h3>
                        <p class="text-lg">Bowel rest (NPO) for acute severe cases or obstruction. For mild cases: clear
                            liquids, BRAT diet (Bananas, Rice, Applesauce, Toast).</p>
                    </div>
                </div>
                <div class="icon-card mt-6">
                    <i class="fas fa-tube text-red-500"></i>
                    <h3 class="font-bold text-xl mb-3">Nasogastric Compresion</h3>
                    <p class="text-lg">Indicated for bowel obstruction or intractable vomiting to relieve gastric
                        distension and reduce aspiration risk.</p>
                </div>
                <div class="nav-buttons">
                    <button class="btn btn-secondary" data-on-click="prevSlide()"><i class="fas fa-arrow-left"></i>
                        Previous</button>
                    <button class="btn btn-primary" data-on-click="nextSlide()">Next <i
                            class="fas fa-arrow-right"></i></button>
                </div>
            </div>
        </div>
    </div>

    <!-- Slide 10: Pharmacology - 5HT3 Antagonists -->
    <div class="slide" id="slide10">
        <div class="container">
            <div class="header">
                <h1><i class="fas fa-pills"></i> 5-HT3 Antagonists</h1>
                <p>Serotonin Receptor Blockers</p>
            </div>
            <div class="content">
                <h2 class="nv-section-title">Ondansetron (Zofran)</h2>
                <div class="grid-2">
                    <div class="nv-icon-card">
                        <i class="fas fa-crosshairs text-blue-500"></i>
                        <h3 class="font-bold text-xl mb-3">Mechanism & Use</h3>
                        <p class="text-lg">Blocks 5-HT3 receptors in the CTZ and GI tract. Highly effective for
                            chemotherapy, radiation, postoperative, and general gastroenteritis.</p>
                    </div>
                    <div class="nv-icon-card">
                        <i class="fas fa-exclamation-triangle text-orange-500"></i>
                        <h3 class="font-bold text-xl mb-3">Adverse Effects</h3>
                        <ul class="text-lg space-y-2 text-left">
                            <li>• Headache (Common)</li>
                            <li>• Constipation</li>
                            <li>• <strong>QT Prolongation:</strong> Monitor ECG in high risk patients</li>
                            <li>• Serotonin syndrome (Rare, with other meds)</li>
                        </ul>
                    </div>
                </div>
                <div class="nav-buttons">
                    <button class="btn btn-secondary" data-on-click="prevSlide()"><i class="fas fa-arrow-left"></i>
                        Previous</button>
                    <button class="btn btn-primary" data-on-click="nextSlide()">Next <i
                            class="fas fa-arrow-right"></i></button>
                </div>
            </div>
        </div>
    </div>

    <!-- Slide 11: Pharmacology - Dopamine Antagonists -->
    <div class="slide" id="slide11">
        <div class="container">
            <div class="header">
                <h1><i class="fas fa-capsules"></i> Dopamine Antagonists</h1>
                <p>Phenothiazines & Benzamides</p>
            </div>
            <div class="content">
                <h2 class="nv-section-title">Metoclopramide & Prochlorperazine</h2>
                <div class="grid-2">
                    <div class="nv-icon-card">
                        <i class="fas fa-cogs text-gray-500"></i>
                        <h3 class="font-bold text-xl mb-3">Mechanism</h3>
                        <p class="text-lg">Block D2 receptors in the CTZ. Metoclopramide also acts as a prokinetic
                            (promotes gastric emptying).</p>
                    </div>
                    <div class="nv-icon-card">
                        <i class="fas fa-bolt text-red-500"></i>
                        <h3 class="font-bold text-xl mb-3">Side Effects</h3>
                        <ul class="text-lg space-y-2 text-left">
                            <li>• <strong>Extrapyramidal Symptoms (EPS):</strong> Dystonia, akathisia</li>
                            <li>• Sedation</li>
                            <li>• Hypotension</li>
                            <li>• Risk of Tardive Dyskinesia (Long term)</li>
                        </ul>
                    </div>
                </div>
                <div class="highlight-box warning mt-4 p-4 bg-yellow-50 rounded border-l-4 border-yellow-500">
                    <h4 class="font-bold text-lg"><i class="fas fa-exclamation-triangle"></i> Clinical Pearl</h4>
                    <p>Routine pretreatment is not required. Consider diphenhydramine if the patient has a history of
                        dystonia/akathisia or use it to treat EPS if symptoms develop.</p>
                </div>
                <div class="nav-buttons">
                    <button class="btn btn-secondary" data-on-click="prevSlide()"><i class="fas fa-arrow-left"></i>
                        Previous</button>
                    <button class="btn btn-primary" data-on-click="nextSlide()">Next <i
                            class="fas fa-arrow-right"></i></button>
                </div>
            </div>
        </div>
    </div>

    <!-- Slide 12: Pharmacology - Other Agents -->
    <div class="slide" id="slide12">
        <div class="container">
            <div class="header">
                <h1><i class="fas fa-mortar-pestle"></i> Other Antiemetics</h1>
                <p>Antihistamines & NK1 Antagonists</p>
            </div>
            <div class="content">
                <h2 class="nv-section-title">Alternative Classes</h2>
                <div class="grid-3">
                    <div class="nv-icon-card">
                        <i class="fas fa-allergies text-purple-500"></i>
                        <h3 class="font-bold text-xl mb-3">Antihistamines</h3>
                        <p class="text-lg"><strong>Promethazine, Meclizine.</strong> Mechanism: H1 & M1 blockade. Best
                            for motion sickness and vertigo. Side effect: Sedation.</p>
                    </div>
                    <div class="nv-icon-card">
                        <i class="fas fa-shield-virus text-green-500"></i>
                        <h3 class="font-bold text-xl mb-3">Corticosteroids</h3>
                        <p class="text-lg"><strong>Dexamethasone.</strong> Mechanism unclear (likely anti-inflammatory).
                            Used for CINV (Chemo-induced) and PONV (Post-op).</p>
                    </div>
                    <div class="nv-icon-card">
                        <i class="fas fa-atom text-blue-500"></i>
                        <h3 class="font-bold text-xl mb-3">NK1 Antagonists</h3>
                        <p class="text-lg"><strong>Aprepitant.</strong> Blocks Substance P in the brainstem. Used
                            primarily for highly emetogenic chemotherapy.</p>
                    </div>
                </div>
                <div class="nav-buttons">
                    <button class="btn btn-secondary" data-on-click="prevSlide()"><i class="fas fa-arrow-left"></i>
                        Previous</button>
                    <button class="btn btn-primary" data-on-click="nextSlide()">Next <i
                            class="fas fa-arrow-right"></i></button>
                </div>
            </div>
        </div>
    </div>

    <!-- Slide 13: Special Populations - Pregnancy -->
    <div class="slide" id="slide13">
        <div class="container">
            <div class="header">
                <h1><i class="fas fa-baby-carriage"></i> Pregnancy</h1>
                <p>Nausea & Vomiting of Pregnancy (NVP)</p>
            </div>
            <div class="content">
                <h2 class="nv-section-title">Management Steps</h2>
                <div class="grid-2">
                    <div class="nv-icon-card">
                        <i class="fas fa-leaf text-green-500"></i>
                        <h3 class="font-bold text-xl mb-3">Lifestyle & Diet</h3>
                        <ul class="text-lg space-y-2 text-left">
                            <li>• Small, frequent meals</li>
                            <li>• Ginger supplements</li>
                            <li>• Avoid triggers</li>
                            <li>• Hydration</li>
                        </ul>
                    </div>
                    <div class="nv-icon-card">
                        <i class="fas fa-pills text-blue-500"></i>
                        <h3 class="font-bold text-xl mb-3">Pharmacotherapy</h3>
                        <ul class="text-lg space-y-2 text-left">
                            <li>• <strong>First Line:</strong> Pyridoxine (Vit B6) +/- Doxylamine</li>
                            <li>• <strong>Second Line:</strong> H1 Antagonists (Dimenhydrinate), Metoclopramide</li>
                            <li>• <strong>Third Line:</strong> Ondansetron (after 1st trimester ideally)</li>
                        </ul>
                    </div>
                </div>
                <div class="text-gray-600 mt-4 text-center italic text-lg">Hyperemesis Gravidarum: Severe NVP with
                    weight loss >5% and ketonuria requires aggressive IV fluids and vitamins (Thiamine).</div>
                <div class="nav-buttons">
                    <button class="btn btn-secondary" data-on-click="prevSlide()"><i class="fas fa-arrow-left"></i>
                        Previous</button>
                    <button class="btn btn-primary" data-on-click="nextSlide()">Next <i
                            class="fas fa-arrow-right"></i></button>
                </div>
            </div>
        </div>
    </div>

    <!-- Slide 14: Special Pops - Chemotherapy -->
    <div class="slide" id="slide14">
        <div class="container">
            <div class="header">
                <h1><i class="fas fa-radiation"></i> CINV</h1>
                <p>Chemo-Induced Nausea & Vomiting</p>
            </div>
            <div class="content">
                <h2 class="nv-section-title">Types & Specific Therapy</h2>
                <div class="grid-3">
                    <div class="nv-icon-card">
                        <i class="fas fa-bolt text-red-500"></i>
                        <h3 class="font-bold text-xl mb-3">Acute</h3>
                        <p class="text-lg">
                            &lt; 24 hours. Mediated by Serotonin. <br><strong>Rx:</strong> 5-HT3 Antagonist +
                                Dexamethasone.
                        </p>
                    </div>
                    <div class="nv-icon-card">
                        <i class="fas fa-hourglass-half text-orange-500"></i>
                        <h3 class="font-bold text-xl mb-3">Delayed</h3>
                        <p class="text-lg">24h - 5 days. Mediated by Substance P. <br><strong>Rx:</strong> NK1
                            Antagonist (Aprepitant) + Dexamethasone.</p>
                    </div>
                    <div class="nv-icon-card">
                        <i class="fas fa-brain text-purple-500"></i>
                        <h3 class="font-bold text-xl mb-3">Anticipatory</h3>
                        <p class="text-lg">Conditioned response before chemo. <br><strong>Rx:</strong> Benzodiazepines
                            (Lorazepam).</p>
                    </div>
                </div>
                <div class="nav-buttons">
                    <button class="btn btn-secondary" data-on-click="prevSlide()"><i class="fas fa-arrow-left"></i>
                        Previous</button>
                    <button class="btn btn-primary" data-on-click="nextSlide()">Next <i
                            class="fas fa-arrow-right"></i></button>
                </div>
            </div>
        </div>
    </div>

    
    <!-- Slide 15: Anatomy - Chemoreceptor Trigger Zone (CTZ) -->
    <div class="slide" id="slide15">
        <div class="container">
            <div class="header">
                <h1><i class="fas fa-brain"></i> Pathophysiology</h1>
                <p>The Emetic Centers</p>
            </div>
            <div class="content">
                <h2 class="nv-section-title">Chemoreceptor Trigger Zone (CTZ)</h2>
                <div class="grid-2">
                    <div class="nv-icon-card">
                        <i class="fas fa-map-marker-alt text-blue-500"></i>
                        <h3 class="font-bold text-xl mb-3">Location</h3>
                        <p class="text-lg">Located in the <strong>Area Postrema</strong> at the floor of the 4th ventricle. Importantly, it lies <em>outside</em> the Blood-Brain Barrier (BBB).</p>
                    </div>
                    <div class="nv-icon-card">
                        <i class="fas fa-satellite-dish text-purple-500"></i>
                        <h3 class="font-bold text-xl mb-3">Function</h3>
                        <p class="text-lg">Samples systemic blood and cerebrospinal fluid for circulating toxins (drugs, uremia, ketones) and relays signals to the Vomiting Center in the medulla.</p>
                    </div>
                </div>
                <div class="highlight-box">
                    <strong>Receptor Profile:</strong> The CTZ is rich in Dopamine (D2) and Serotonin (5-HT3) receptors, making it a key primary target for antiemetics like Metoclopramide and Ondansetron.
                </div>
                <div class="nav-buttons">
                    <button class="btn btn-secondary" data-on-click="prevSlide()"><i class="fas fa-arrow-left"></i> Previous</button>
                    <button class="btn btn-primary" data-on-click="nextSlide()">Next <i class="fas fa-arrow-right"></i></button>
                </div>
            </div>
        </div>
    </div>

    <!-- Slide 16: Antiemetic Pharmacology: Receptors -->
    <div class="slide" id="slide16">
        <div class="container">
            <div class="header">
                <h1><i class="fas fa-vials"></i> Pharmacology</h1>
                <p>Receptor Targets & Mechanisms</p>
            </div>
            <div class="content">
                <h2 class="nv-section-title">Receptor Mechanisms</h2>
                <div class="grid-3">
                    <div class="nv-card">
                        <h3 class="font-bold text-xl mb-2 text-primary">5-HT3 Antagonists</h3>
                        <p class="text-lg mb-2"><strong>Drug:</strong> Ondansetron<br><strong>Site:</strong> CTZ & GI Vagal afferents.<br><strong>Use:</strong> Broad-spectrum, highly effective for CINV, PONV, and vague ED presentations.</p>
                    </div>
                    <div class="nv-card">
                        <h3 class="font-bold text-xl mb-2 text-primary">D2 Antagonists</h3>
                        <p class="text-lg mb-2"><strong>Drugs:</strong> Metoclopramide, Prochlorperazine<br><strong>Site:</strong> CTZ.<br><strong>Use:</strong> Migraine, gastroparesis. <strong>Risk:</strong> EPS / Akathisia.</p>
                    </div>
                    <div class="nv-card">
                        <h3 class="font-bold text-xl mb-2 text-primary">Antihistamines (H1)</h3>
                        <p class="text-lg mb-2"><strong>Drugs:</strong> Promethazine, Meclizine<br><strong>Site:</strong> Vestibular system.<br><strong>Use:</strong> Motion sickness, vertigo. <strong>Risk:</strong> Sedation.</p>
                    </div>
                </div>
                <div class="nav-buttons">
                    <button class="btn btn-secondary" data-on-click="prevSlide()"><i class="fas fa-arrow-left"></i> Previous</button>
                    <button class="btn btn-primary" data-on-click="nextSlide()">Next <i class="fas fa-arrow-right"></i></button>
                </div>
            </div>
        </div>
    </div>

    <!-- Slide 17: Cyclic Vomiting Syndrome -->
    <div class="slide" id="slide17">
        <div class="container">
            <div class="header">
                <h1><i class="fas fa-redo-alt"></i> Chronic Syndromes</h1>
                <p>Cyclic Vomiting Syndrome (CVS)</p>
            </div>
            <div class="content">
                <h2 class="nv-section-title">Cyclic Vomiting Syndrome</h2>
                <p class="text-lg mb-4">A chronic disorder characterized by recurrent, predictable episodes of severe nausea and vomiting mixed with symptom-free periods. Highly associated with migraines.</p>
                <div class="grid-2">
                    <div class="nv-card">
                        <h3 class="font-bold text-xl mb-3">Diagnostic Criteria</h3>
                        <ul class="list-disc pl-5 text-lg space-y-2">
                            <li>Stereotypical episodes regarding onset and duration.</li>
                            <li>&ge; 3 episodes in the past year, &ge; 2 in the past 6 months.</li>
                            <li>Complete absence of symptoms between attacks.</li>
                        </ul>
                    </div>
                    <div class="nv-card">
                        <h3 class="font-bold text-xl mb-3">ED Management</h3>
                        <ul class="list-disc pl-5 text-lg space-y-2">
                            <li>Fluid resuscitation (NS or LR).</li>
                            <li>Abortive therapy: Triptans (if taken early) or antiemetics combined with Benzodiazepines (Lorazepam) for sedation.</li>
                        </ul>
                    </div>
                </div>
                <div class="nav-buttons">
                    <button class="btn btn-secondary" data-on-click="prevSlide()"><i class="fas fa-arrow-left"></i> Previous</button>
                    <button class="btn btn-primary" data-on-click="nextSlide()">Next <i class="fas fa-arrow-right"></i></button>
                </div>
            </div>
        </div>
    </div>

    <!-- Slide 18: Cannabinoid Hyperemesis Syndrome -->
    <div class="slide" id="slide18">
        <div class="container">
            <div class="header">
                <h1><i class="fas fa-cannabis"></i> Cannabinoid Hyperemesis</h1>
                <p>CHS: The Modern Epidemic</p>
            </div>
            <div class="content">
                <h2 class="nv-section-title">Cannabinoid Hyperemesis Syndrome (CHS)</h2>
                <div class="grid-2">
                    <div class="nv-icon-card">
                        <i class="fas fa-user-md text-red-500"></i>
                        <h3 class="font-bold text-xl mb-3">Presentation</h3>
                        <p class="text-lg">Chronic, heavy cannabis use leading to cyclical bouts of profound vomiting and diffuse abdominal pain. Often unresponsive to standard antiemetics like Zofran.</p>
                    </div>
                    <div class="nv-icon-card">
                        <i class="fas fa-hot-tub text-orange-500"></i>
                        <h3 class="font-bold text-xl mb-3">Classic Behavior</h3>
                        <p class="text-lg">Patients often demonstrate compulsive, prolonged hot showers or baths, which provides temporary relief by altering cutaneous thermoreceptor signaling.</p>
                    </div>
                </div>
                <div class="highlight-box warning">
                    <strong>Treatment Approach:</strong> Standard antiemetics are often less effective. Topical
                    capsaicin is a reasonable adjunct, and haloperidol or droperidol may work better in the ED than
                    repeated ondansetron alone. Definitive cure is cannabis cessation.
                </div>
                <div class="nav-buttons">
                    <button class="btn btn-secondary" data-on-click="prevSlide()"><i class="fas fa-arrow-left"></i> Previous</button>
                    <button class="btn btn-primary" data-on-click="nextSlide()">Next <i class="fas fa-arrow-right"></i></button>
                </div>
            </div>
        </div>
    </div>

    <!-- Slide 19: Pregnancy-Related N/V -->
    <div class="slide" id="slide19">
        <div class="container">
            <div class="header">
                <h1><i class="fas fa-baby"></i> Pregnancy & NVP</h1>
                <p>Nausea and Vomiting of Pregnancy</p>
            </div>
            <div class="content">
                <h2 class="nv-section-title">Hyperemesis Gravidarum</h2>
                <p class="text-lg mb-4">Differentiating routine Morning Sickness from <strong>Hyperemesis Gravidarum</strong> is an essential ED skill.</p>
                <div class="grid-2">
                    <div class="nv-card border-l-4 border-l-blue-500">
                        <h3 class="font-bold text-xl mb-2">Hyperemesis Criteria</h3>
                        <ul class="list-disc pl-5 text-lg">
                            <li>Weight loss > 5% of pre-pregnancy weight.</li>
                            <li>Ketonuria and electrolyte abnormalities (hypokalemia).</li>
                            <li>Dehydration requiring IV fluids.</li>
                        </ul>
                    </div>
                    <div class="nv-card border-l-4 border-l-green-500">
                        <h3 class="font-bold text-xl mb-2">ED Rx Pathway</h3>
                        <ul class="list-disc pl-5 text-lg">
                            <li>1st Line: Vitamin B6 (Pyridoxine) +/- Doxylamine.</li>
                            <li>2nd Line: Diphenhydramine, Meclizine, Promethazine.</li>
                            <li>3rd Line: Ondansetron (weigh small potential cleft palate risk if &lt; 10 weeks) or Metoclopramide.</li>
                        </ul>
                    </div>
                </div>
                <div class="nav-buttons">
                    <button class="btn btn-secondary" data-on-click="prevSlide()"><i class="fas fa-arrow-left"></i> Previous</button>
                    <button class="btn btn-primary" data-on-click="nextSlide()">Next <i class="fas fa-arrow-right"></i></button>
                </div>
            </div>
        </div>
    </div>

    <!-- Slide 20: PONV -->
    <div class="slide" id="slide20">
        <div class="container">
            <div class="header">
                <h1><i class="fas fa-procedures"></i> PONV</h1>
                <p>Post-Operative Nausea and Vomiting</p>
            </div>
            <div class="content">
                <h2 class="nv-section-title">Risk Stratification (Apfel Score)</h2>
                <div class="grid-2 mb-4">
                    <div class="nv-card">
                        <h3 class="font-bold text-xl mb-3 text-secondary">4 Key Risk Factors</h3>
                        <ol class="list-decimal pl-5 text-lg space-y-1">
                            <li>Female gender.</li>
                            <li>History of PONV or motion sickness.</li>
                            <li>Non-smoker status.</li>
                            <li>Post-operative use of opioids.</li>
                        </ol>
                    </div>
                    <div class="nv-card">
                        <h3 class="font-bold text-xl mb-3 text-secondary">Prophylaxis</h3>
                        <p class="text-lg">Patients presenting with severe PONV post-discharge may need rescue therapy. If they failed prophylactic Zofran, switch entirely to a new class (e.g., Promethazine or Prochlorperazine) rather than redosing 5-HT3 antagonists.</p>
                    </div>
                </div>
                <div class="nav-buttons">
                    <button class="btn btn-secondary" data-on-click="prevSlide()"><i class="fas fa-arrow-left"></i> Previous</button>
                    <button class="btn btn-primary" data-on-click="nextSlide()">Next <i class="fas fa-arrow-right"></i></button>
                </div>
            </div>
        </div>
    </div>

    <!-- Slide 21: Metabolic Causes Workup -->
    <div class="slide" id="slide21">
        <div class="container">
            <div class="header">
                <h1><i class="fas fa-flask"></i> Metabolic Causes</h1>
                <p>Beyond the GI Tract</p>
            </div>
            <div class="content">
                <h2 class="nv-section-title">Endocrine and Toxin Workup</h2>
                <div class="grid-2">
                    <div class="nv-icon-card border-l-4 border-l-red-500">
                        <i class="fas fa-tint text-red-500"></i>
                        <h3 class="font-bold text-xl mb-2">DKA & AKA</h3>
                        <p class="text-lg">Ketosis alone directly triggers the CTZ. Nausea and vomiting may be the primary complaint in early Diabetic Ketoacidosis or Alcoholic Ketoacidosis. Always check a point-of-care glucose.</p>
                    </div>
                    <div class="nv-icon-card border-l-4 border-l-yellow-600">
                        <i class="fas fa-kidneys text-yellow-600"></i>
                        <h3 class="font-bold text-xl mb-2">Uremia</h3>
                        <p class="text-lg">Progressive renal failure leads to accumulation of urea turning into ammonia. This circulating toxin intensely stimulates vagal pathways and the CTZ, presenting as intractable vomiting.</p>
                    </div>
                </div>
                <div class="nav-buttons">
                    <button class="btn btn-secondary" data-on-click="prevSlide()"><i class="fas fa-arrow-left"></i> Previous</button>
                    <button class="btn btn-primary" data-on-click="nextSlide()">Next <i class="fas fa-arrow-right"></i></button>
                </div>
            </div>
        </div>
    </div>

    <!-- Slide 22: Fluid / Electrolyte Correction -->
    <div class="slide" id="slide22">
        <div class="container">
            <div class="header">
                <h1><i class="fas fa-hand-holding-water"></i> Fluid Correction</h1>
                <p>Volume and Electrolytes</p>
            </div>
            <div class="content">
                <h2 class="nv-section-title">The "Triple Threat" of Emesis</h2>
                <div class="highlight-box text-lg font-medium mb-4">
                    Persistent vomiting universally creates a <span class="text-red-600 font-bold">Hypokalemic, Hypochloremic, Metabolic Alkalosis.</span>
                </div>
                <div class="grid-3">
                    <div class="nv-card">
                        <h3 class="font-bold text-xl mb-2">Hypochloremia</h3>
                        <p class="text-lg">Loss of gastric HCl drives primary chloride depletion. Resuscitation requires Normal Saline (0.9% NaCl) to replete the chloride ion.</p>
                    </div>
                    <div class="nv-card">
                        <h3 class="font-bold text-xl mb-2">Hypokalemia</h3>
                        <p class="text-lg">Lost in emesis, but also massively lost via kidneys as aldosterone secretion from hypovolemia wastes potassium to save sodium.</p>
                    </div>
                    <div class="nv-card">
                        <h3 class="font-bold text-xl mb-2">Alkalosis</h3>
                        <p class="text-lg">Driven by 'contraction alkalosis' and net acid loss. Correct the volume deficit and chloride depletion, and the kidneys will correct the alkalosis.</p>
                    </div>
                </div>
                <div class="nav-buttons">
                    <button class="btn btn-secondary" data-on-click="prevSlide()"><i class="fas fa-arrow-left"></i> Previous</button>
                    <button class="btn btn-primary" data-on-click="nextSlide()">Next <i class="fas fa-arrow-right"></i></button>
                </div>
            </div>
        </div>
    </div>
<!-- Slide 23: Summary -->
    <div class="slide" id="slide23">
        <div class="container">
            <div class="header">
                <h1><i class="fas fa-clipboard-check"></i> Summary</h1>
                <p>Key Takeaways</p>
            </div>
            <div class="content">
                <h2 class="nv-section-title">Course Recap</h2>
                <div class="grid-2">
                    <div class="nv-icon-card">
                        <i class="fas fa-search text-blue-500"></i>
                        <h3 class="font-bold text-xl mb-3">Diagnosis</h3>
                        <p class="text-lg">Differentiate central vs abdominal causes. Rule out life-threatening surgical
                            abdomens, DKA, and neurological emergencies.</p>
                    </div>
                    <div class="nv-icon-card">
                        <i class="fas fa-tint text-green-500"></i>
                        <h3 class="font-bold text-xl mb-3">Resuscitation</h3>
                        <p class="text-lg">Assess volume status early. Replete fluids and electrolytes aggressively in
                            severe cases.</p>
                    </div>
                    <div class="nv-icon-card">
                        <i class="fas fa-capsules text-purple-500"></i>
                        <h3 class="font-bold text-xl mb-3">Treatment</h3>
                        <p class="text-lg">Tailor antiemetics to the mechanism. Zofran (5-HT3) is the workhorse.
                            Dopamine antagonists work but risk EPS. Antihistamines for motion sickness.</p>
                    </div>
                    <div class="nv-icon-card">
                        <i class="fas fa-baby-carriage text-pink-500"></i>
                        <h3 class="font-bold text-xl mb-3">Special Cases</h3>
                        <p class="text-lg">Pregnancy: Pyridoxine/Doxylamine. Chemo: Multi-modal therapy. Always consider
                            atypical presentations like ACS in women/elderly.</p>
                    </div>
                </div>
                <div class="nav-buttons">
                    <button class="btn btn-secondary" data-on-click="prevSlide()"><i class="fas fa-arrow-left"></i>
                        Previous</button>
                    <button class="btn btn-primary" data-on-click="nextSlide()">Next <i
                            class="fas fa-arrow-right"></i></button>
                </div>
            </div>
        </div>
    </div>

    <!-- Slide 24: References -->
    <div class="slide" id="slide24">
        <div class="container">
            <div class="header">
                <h1><i class="fas fa-book-medical"></i> References</h1>
                <p>Evidence-Based Medicine</p>
            </div>
            <div class="content">
                <h2 class="nv-section-title">Sources</h2>
                <div class="bg-gray-50 p-6 rounded-lg mb-4 text-left">
                    <ul class="space-y-3 text-lg text-gray-700">
                        <li><i class="fas fa-check text-green-500 mr-2"></i> <strong>ACOG Practice Bulletin No.
                                189:</strong> Nausea and Vomiting of Pregnancy.</li>
                        <li><i class="fas fa-check text-green-500 mr-2"></i> <strong>ASCO Guidelines:</strong>
                            Antiemetics: American Society of Clinical Oncology Clinical Practice Guideline Update.</li>
                        <li><i class="fas fa-check text-green-500 mr-2"></i> <strong>Rosen's Emergency
                                Medicine:</strong> Concepts and Clinical Practice, 9th Edition.</li>
                        <li><i class="fas fa-check text-green-500 mr-2"></i> <strong>Tintinalli's Emergency
                                Medicine:</strong> A Comprehensive Study Guide, 9th Edition.</li>
                    </ul>
                </div>
                <div class="nav-buttons">
                    <button class="btn btn-secondary" data-on-click="prevSlide()"><i class="fas fa-arrow-left"></i>
                        Previous</button>
                    <button class="btn btn-primary" data-on-click="nextSlide()">Start Quiz <i
                            class="fas fa-arrow-right"></i></button>
                </div>
            </div>
        </div>
    </div>

    <!-- Slide 25: Quiz 1 -->
    <div class="slide" id="slide25">
        <div class="container">
            <div class="header">
                <h1><i class="fas fa-question-circle"></i> Quiz Question 1</h1>
                <p>Pathophysiology</p>
            </div>
            <div class="content">
                <h2 class="nv-section-title">Where is the Chemoreceptor Trigger Zone (CTZ) located?</h2>
                <div class="quiz-options">
                    <button class="quiz-option" data-on-click="selectOption(1, 'A', this)">A. Thalamus</button>
                    <button class="quiz-option" data-on-click="selectOption(1, 'B', this)">B. Area Postrema (Floor of 4th
                        Ventricle)</button>
                    <button class="quiz-option" data-on-click="selectOption(1, 'C', this)">C. Cerebral Cortex</button>
                    <button class="quiz-option" data-on-click="selectOption(1, 'D', this)">D. Vestibular Nucleus</button>
                </div>
                <div id="feedback-1" class="feedback quiz-explanation hidden">
                    <p id="answer-text-1"></p>
                </div>
                <div class="nav-buttons">
                    <button class="btn btn-secondary" data-on-click="prevSlide()"><i class="fas fa-arrow-left"></i>
                        Previous</button>
                    <button class="btn btn-primary" data-on-click="nextSlide()">Next <i
                            class="fas fa-arrow-right"></i></button>
                </div>
            </div>
        </div>
    </div>

    <!-- Slide 26: Quiz 2 -->
    <div class="slide" id="slide26">
        <div class="container">
            <div class="header">
                <h1><i class="fas fa-question-circle"></i> Quiz Question 2</h1>
                <p>Pharmacology</p>
            </div>
            <div class="content">
                <h2 class="nv-section-title">What is the mechanism of action of Ondansetron (Zofran)?</h2>
                <div class="quiz-options">
                    <button class="quiz-option" data-on-click="selectOption(2, 'A', this)">A. Dopamine (D2)
                        antagonist</button>
                    <button class="quiz-option" data-on-click="selectOption(2, 'B', this)">B. Histamine (H1)
                        antagonist</button>
                    <button class="quiz-option" data-on-click="selectOption(2, 'C', this)">C. Serotonin (5-HT3)
                        antagonist</button>
                    <button class="quiz-option" data-on-click="selectOption(2, 'D', this)">D. Substance P antagonist</button>
                </div>
                <div id="feedback-2" class="feedback quiz-explanation hidden">
                    <p id="answer-text-2"></p>
                </div>
                <div class="nav-buttons">
                    <button class="btn btn-secondary" data-on-click="prevSlide()"><i class="fas fa-arrow-left"></i>
                        Previous</button>
                    <button class="btn btn-primary" data-on-click="nextSlide()">Next <i
                            class="fas fa-arrow-right"></i></button>
                </div>
            </div>
        </div>
    </div>

    <!-- Slide 27: Quiz 3 -->
    <div class="slide" id="slide27">
        <div class="container">
            <div class="header">
                <h1><i class="fas fa-question-circle"></i> Quiz Question 3</h1>
                <p>Clinical Signs</p>
            </div>
            <div class="content">
                <h2 class="nv-section-title">Bilious vomiting in a patient most strongly suggests:</h2>
                <div class="quiz-options">
                    <button class="quiz-option" data-on-click="selectOption(3, 'A', this)">A. Gastric outlet
                        obstruction</button>
                    <button class="quiz-option" data-on-click="selectOption(3, 'B', this)">B. GI bleeding</button>
                    <button class="quiz-option" data-on-click="selectOption(3, 'C', this)">C. Obstruction distal to the
                        Ampulla of Vater</button>
                    <button class="quiz-option" data-on-click="selectOption(3, 'D', this)">D. Esophageal stricture</button>
                </div>
                <div id="feedback-3" class="feedback quiz-explanation hidden">
                    <p id="answer-text-3"></p>
                </div>
                <div class="nav-buttons">
                    <button class="btn btn-secondary" data-on-click="prevSlide()"><i class="fas fa-arrow-left"></i>
                        Previous</button>
                    <button class="btn btn-primary" data-on-click="nextSlide()">Next <i
                            class="fas fa-arrow-right"></i></button>
                </div>
            </div>
        </div>
    </div>

    <!-- Slide 28: Quiz 4 -->
    <div class="slide" id="slide28">
        <div class="container">
            <div class="header">
                <h1><i class="fas fa-question-circle"></i> Quiz Question 4</h1>
                <p>Side Effects</p>
            </div>
            <div class="content">
                <h2 class="nv-section-title">Which antiemetic carries the highest risk of Extrapyramidal Symptoms (EPS)?
                </h2>
                <div class="quiz-options">
                    <button class="quiz-option" data-on-click="selectOption(4, 'A', this)">A. Ondansetron</button>
                    <button class="quiz-option" data-on-click="selectOption(4, 'B', this)">B. Metoclopramide</button>
                    <button class="quiz-option" data-on-click="selectOption(4, 'C', this)">C. Meclizine</button>
                    <button class="quiz-option" data-on-click="selectOption(4, 'D', this)">D. Dexamethasone</button>
                </div>
                <div id="feedback-4" class="feedback quiz-explanation hidden">
                    <p id="answer-text-4"></p>
                </div>
                <div class="nav-buttons">
                    <button class="btn btn-secondary" data-on-click="prevSlide()"><i class="fas fa-arrow-left"></i>
                        Previous</button>
                    <button class="btn btn-primary" data-on-click="nextSlide()">Next <i
                            class="fas fa-arrow-right"></i></button>
                </div>
            </div>
        </div>
    </div>

    <!-- Slide 29: Quiz 5 -->
    <div class="slide" id="slide29">
        <div class="container">
            <div class="header">
                <h1><i class="fas fa-question-circle"></i> Quiz Question 5</h1>
                <p>Management</p>
            </div>
            <div class="content">
                <h2 class="nv-section-title">What is the first-line pharmacologic treatment for Nausea and Vomiting of
                    Pregnancy?</h2>
                <div class="quiz-options">
                    <button class="quiz-option" data-on-click="selectOption(5, 'A', this)">A. Ondansetron</button>
                    <button class="quiz-option" data-on-click="selectOption(5, 'B', this)">B. Metoclopramide</button>
                    <button class="quiz-option" data-on-click="selectOption(5, 'C', this)">C. Pyridoxine (Vit B6) +/-
                        Doxylamine</button>
                    <button class="quiz-option" data-on-click="selectOption(5, 'D', this)">D. Prochlorperazine</button>
                </div>
                <div id="feedback-5" class="feedback quiz-explanation hidden">
                    <p id="answer-text-5"></p>
                </div>
                <div class="nav-buttons">
                    <button class="btn btn-secondary" data-on-click="prevSlide()"><i class="fas fa-arrow-left"></i>
                        Previous</button>
                    <button class="btn btn-primary" data-on-click="nextSlide()">Next <i
                            class="fas fa-arrow-right"></i></button>
                </div>
            </div>
        </div>
    </div>

    <!-- Slide 30: Completion -->
    <div class="slide" id="slide30">
        <div class="container">
            <div class="header">
                <h1>Course Completed!</h1>
                <p>Nausea & Vomiting Management - References & Final Assessment</p>
            </div>
            <div class="content">
                <h2 class="nv-section-title">Key Guidelines and Studies</h2>
                <div class="grid grid-cols-2 gap-6 mb-8">
                    <div class="bg-blue-50 p-4 rounded-lg">
                        <h4 class="font-bold text-blue-800">Antiemetic Guidelines</h4>
                        <ul class="space-y-1 text-sm">
                            <li>• 5-HT3 Antagonists (Ondansetron)</li>
                            <li>• Neurokinin-1 Antagonists</li>
                            <li>• Corticosteroids</li>
                        </ul>
                    </div>
                    <div class="bg-green-50 p-4 rounded-lg">
                        <h4 class="font-bold text-green-800">Hydration & Management</h4>
                        <ul class="space-y-1 text-sm">
                            <li>• Oral Rehydration Therapy</li>
                            <li>• IV Fluids (Electrolytes)</li>
                            <li>• Treat Underlying Cause</li>
                        </ul>
                    </div>
                </div>

                <div class="text-center">
                    <div class="bg-green-50 p-8 rounded-lg mb-6">
                        <i class="fas fa-trophy text-6xl text-green-600 mb-4"></i>
                        <h2 class="text-2xl font-bold text-green-800 mb-2">Congratulations!</h2>
                        <p class="text-lg text-green-700">You have successfully completed the Nausea and Vomiting
                            Management course.</p>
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

    <script nonce="<?php echo $cspNonce; ?>">
        // Initialize global variables
        let currentSlide = 1;
        let totalSlides = 0;

        // Ensure everything is loaded before initializing
        document.addEventListener('DOMContentLoaded', () => {
            totalSlides = document.querySelectorAll('.slide').length;
            // Ensure at least 1 slide exists to prevent errors
            if (totalSlides > 0) {
                showSlide(1);
            }
            console.log('Course loaded. Total slides:', totalSlides);
        });

        function updateProgress() {
            const progressFill = document.querySelector('.progress-fill');
            if (progressFill && totalSlides > 1) {
                const percentage = ((currentSlide - 1) / (totalSlides - 1)) * 100;
                progressFill.style.width = `${percentage}%`;
            }
        }

        function showSlide(slideNumber) {
            // Validate slideNumber
            if (slideNumber < 1 || slideNumber > totalSlides) return;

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
            if (currentSlide < totalSlides) {
                showSlide(currentSlide + 1);
            }
        }

        function prevSlide() {
            if (currentSlide > 1) {
                showSlide(currentSlide - 1);
            }
        }

        function selectOption(questionNumber, selectedAnswer, element) {
            const options = element.parentElement.querySelectorAll('.quiz-option');

            // Lock if already answered
            for (let opt of options) {
                if (opt.classList.contains('disabled')) return;
            }

            // Disable all options
            options.forEach(opt => opt.classList.add('disabled'));
            element.classList.add('selected');

            // Define correct answers
            const correctAnswers = {
                1: 'B', // CTZ is in Area Postrema
                2: 'C', // Zofran is 5-HT3 antagonist
                3: 'C', // Bilious = distal to Ampulla of Vater
                4: 'B', // Metoclopramide causes EPS
                5: 'C'  // Pyridoxine/Doxylamine for NVP
            };

            const isCorrect = selectedAnswer === correctAnswers[questionNumber];
            const feedbackDiv = document.getElementById(`feedback-${questionNumber}`);
            const answerText = document.getElementById(`answer-text-${questionNumber}`);

            if (isCorrect) {
                element.classList.add('correct');
                answerText.innerHTML = '<span class="text-green-600 font-bold">✓ Correct!</span> ' + getFeedbackText(questionNumber, true);
            } else {
                element.classList.add('incorrect');
                answerText.innerHTML = '<span class="text-red-600 font-bold">✗ Incorrect.</span> ' + getFeedbackText(questionNumber, false);

                // Highlight correct answer
                options.forEach(opt => {
                    const onClickAttr = opt.getAttribute('onclick');
                    if (onClickAttr && onClickAttr.indexOf(`'${correctAnswers[questionNumber]}'`) !== -1) {
                        opt.classList.add('correct');
                    }
                });
            }

            if (feedbackDiv) {
                feedbackDiv.classList.remove('hidden');
                feedbackDiv.style.display = 'block';
            }
        }

        function getFeedbackText(questionNumber, isCorrect) {
            const feedback = {
                1: { correct: "The CTZ is located in the Area Postrema at the floor of the 4th ventricle, outside the Blood-Brain Barrier.", incorrect: "The CTZ is located in the Area Postrema." },
                2: { correct: "Ondansetron (Zofran) is a selective serotonin (5-HT3) receptor antagonist.", incorrect: "Ondansetron is a serotonin (5-HT3) antagonist." },
                3: { correct: "Bilious vomiting implies the obstruction is distal to the Ampulla of Vater (where bile enters).", incorrect: "Bilious vomiting indicates obstruction distal to the Ampulla of Vater." },
                4: { correct: "Metoclopramide is a Dopamine antagonist and carries a risk of EPS (dystonia, akathisia).", incorrect: "Metoclopramide (Dopamine antagonist) has the highest EPS risk." },
                5: { correct: "Pyridoxine (Vit B6) alone or with Doxylamine is first-line for Nausea of Pregnancy.", incorrect: "First-line therapy is Pyridoxine (Vit B6) +/- Doxylamine." }
            };
            return feedback[questionNumber] ? feedback[questionNumber][isCorrect ? 'correct' : 'incorrect'] : '';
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

        function closeAuthorBox() {
            document.getElementById('author-box').style.display = 'none';
        }

        function showCopyrightInfo() {
            alert('© 2026 Emergency Medicine Education Platform\n\nAll content is for educational purposes only and is not intended as medical advice.\n\nCreated by AAliMD 🇸🇦\n\nReferences and guidelines cited are current as of 2026.');
        }

        // Keyboard navigation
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
