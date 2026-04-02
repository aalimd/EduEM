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
$courseTitle = 'Patient Monitoring';
$courseSubtitle = 'Essential Parameters & Clinical Applications';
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
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap"
        rel="stylesheet">
    <!-- Tailwind CSS -->
    <link rel="stylesheet" href="../../css/tailwind.min.css">
    <script nonce="<?php echo $cspNonce; ?>" src="../../assets/script.js?v=2.4"></script>
    <style>
        /* =====================================================
           THEME CONFIGURATION - CHANGE COLORS HERE
           ===================================================== */
        :root {
            --primary: #2563eb;
            /* Blue for monitoring theme */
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
        .dark-mode .mon-card,
        .dark-mode .quiz-option,
        .dark-mode .icon-card,
        .dark-mode .mon-icon-card {
            background: linear-gradient(135deg, #334155, #1e293b) !important;
            border-color: #475569 !important;
            color: #f8fafc !important;
        }

        .dark-mode .icon-card p,
        .dark-mode .mon-icon-card p,
        .dark-mode .icon-card h3,
        .dark-mode .mon-icon-card h3,
        .dark-mode .icon-card span,
        .dark-mode .mon-icon-card span {
            color: #f8fafc !important;
        }

        .dark-mode .highlight-box,
        .dark-mode .mon-highlight {
            background: linear-gradient(135deg, #334155, #1e293b) !important;
            border-left-color: #f87171 !important;
            color: #f8fafc !important;
        }

        .dark-mode .highlight-box h4,
        .dark-mode .mon-highlight h4,
        .dark-mode .highlight-box p,
        .dark-mode .mon-highlight p {
            color: #f8fafc !important;
        }

        .dark-mode .header {
            background: linear-gradient(120deg, #1e3a8a 0%, #1e40af 50%, #4338ca 100%);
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

        .dark-mode .text-sm,
        .dark-mode .text-gray-600,
        .dark-mode .text-gray-700 {
            color: #cbd5e1 !important;
        }

        .dark-mode .section-title,
        .dark-mode .mon-section-title {
            color: #f87171 !important;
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

        .dark-mode .quiz-explanation {
            background: #334155;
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
            background: linear-gradient(135deg, #f0f9ff 0%, #e0f2fe 50%, #f0fdf4 100%);
            color: var(--dark);
            -webkit-font-smoothing: antialiased;
            -moz-osx-font-smoothing: grayscale;
            -webkit-user-select: none;
            -moz-user-select: none;
            user-select: none;
            min-height: 100vh;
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
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(20px);
            -webkit-backdrop-filter: blur(20px);
            border-radius: 24px;
            box-shadow:
                0 25px 50px -12px rgba(0, 0, 0, 0.1),
                0 0 0 1px rgba(255, 255, 255, 0.5),
                inset 0 1px 0 rgba(255, 255, 255, 0.8);
            overflow: hidden;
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
            box-shadow:
                0 4px 15px var(--primary-glow),
                0 1px 3px rgba(0, 0, 0, 0.1);
        }

        .btn-primary:hover {
            transform: translateY(-2px);
            box-shadow:
                0 8px 25px var(--primary-glow),
                0 4px 10px rgba(0, 0, 0, 0.15);
        }

        .btn-primary:active {
            transform: translateY(0);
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

        /* Navigation Row */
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

        .card:hover {
            transform: translateY(-4px);
            box-shadow: 0 20px 40px -15px rgba(0, 0, 0, 0.1);
            border-color: var(--primary-light);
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
            box-shadow:
                0 20px 40px -15px var(--primary-glow),
                0 0 0 2px var(--primary-light);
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

        .icon-card p {
            font-size: 0.875rem;
            color: var(--gray-600);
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

        .highlight-box.success {
            background: linear-gradient(135deg, #d1fae5 0%, #ecfdf5 100%);
            border-left-color: var(--success);
        }

        .highlight-box.danger {
            background: linear-gradient(135deg, #fee2e2 0%, #fef2f2 100%);
            border-left-color: var(--danger);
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

        .quiz-option .option-letter {
            width: 32px;
            height: 32px;
            border-radius: 8px;
            background: var(--gray-100);
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: 700;
            font-size: 0.875rem;
            color: var(--gray-600);
            flex-shrink: 0;
        }

        .quiz-option:hover .option-letter {
            background: var(--primary);
            color: white;
        }

        .quiz-option.selected.correct .option-letter {
            background: var(--success);
            color: white;
        }

        .quiz-option.selected.incorrect .option-letter {
            background: var(--danger);
            color: white;
        }

        .quiz-explanation {
            display: none;
            margin-top: 1.5rem;
            padding: 1.25rem;
            background: linear-gradient(135deg, #eff6ff 0%, #f0f9ff 100%);
            border-radius: 12px;
            border-left: 4px solid var(--primary);
            animation: fadeIn 0.5s ease;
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
            box-shadow:
                0 6px 20px rgba(16, 185, 129, 0.4),
                0 0 0 2px rgba(255, 255, 255, 0.3);
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            text-transform: uppercase;
            letter-spacing: 0.5px;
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

        .complete-btn:hover {
            transform: translateX(-50%) translateY(-3px) scale(1.05);
            box-shadow:
                0 15px 40px rgba(16, 185, 129, 0.5),
                0 0 0 4px rgba(255, 255, 255, 0.4);
        }

        .complete-btn:disabled {
            background: linear-gradient(135deg, #9ca3af, #6b7280);
            cursor: not-allowed;
            opacity: 0.7;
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
            box-shadow: 0 4px 12px rgba(37, 99, 235, 0.4);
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
            box-shadow: 0 4px 12px rgba(37, 99, 235, 0.4);
        }

        .forum-btn {
            position: fixed;
            bottom: 80px;
            right: 20px;
            background: var(--secondary);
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
            background: var(--primary);
            transform: scale(1.1);
            box-shadow: 0 4px 12px rgba(6, 182, 212, 0.4);
        }

        /* Author Box - Minimal & Elegant */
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

        .author-box button {
            background: none;
            border: none;
            color: var(--gray-400);
            cursor: pointer;
            padding: 0;
            font-size: 1.1rem;
            line-height: 1;
            transition: color 0.2s;
        }

        .author-box button:hover {
            color: var(--gray-600);
        }

        /* =====================================================
           ANIMATIONS
           ===================================================== */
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

        /* =====================================================
           RESPONSIVE
           ===================================================== */
        @media (max-width: 768px) {
            .slide {
                padding: 1rem 0.75rem 5rem;
            }

            .container {
                border-radius: 20px;
            }

            .header {
                padding: 2rem 1.5rem;
            }

            .content {
                padding: 1.25rem;
            }

            .btn {
                width: 100%;
                justify-content: center;
                min-height: 52px;
                padding: 1rem;
            }

            .nav-buttons {
                flex-direction: column;
                gap: 0.75rem;
            }

            .nav-buttons .btn-secondary {
                order: 2;
            }

            .nav-buttons .btn-primary {
                order: 1;
            }


            .complete-btn {
                bottom: 16px;
                padding: 0.75rem 1.5rem;
                font-size: 0.8rem;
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

            .icon-card {
                padding: 1.25rem;
                min-height: 120px;
            }

            .quiz-option {
                padding: 1rem;
                min-height: 56px;
            }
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

        .grid-4 {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(180px, 1fr));
            gap: 1rem;
        }

        /* Utility Classes */
        .text-center {
            text-align: center;
        }

        .mt-4 {
            margin-top: 1rem;
        }

        .mt-6 {
            margin-top: 1.5rem;
        }

        .mt-8 {
            margin-top: 2rem;
        }

        .mb-4 {
            margin-bottom: 1rem;
        }

        .mb-6 {
            margin-bottom: 1.5rem;
        }

        .space-y-3>*+* {
            margin-top: 0.75rem;
        }

        .space-y-4>*+* {
            margin-top: 1rem;
        }

        .mon-card {
            background: white;
            border-radius: 16px;
            padding: 1.5rem;
            border: 1px solid var(--gray-200);
            transition: all 0.3s ease;
        }

        .mon-card-title-secondary {
            font-weight: 700;
            color: var(--secondary-dark);
            margin-bottom: 1rem;
        }

        .mon-card-title-accent {
            font-weight: 700;
            color: var(--accent);
            margin-bottom: 1rem;
        }

        .mon-card-title-success {
            font-weight: 700;
            color: var(--success-dark);
            margin-bottom: 1rem;
        }

        .dark-mode .mon-card-title,
        .dark-mode .mon-card-title-secondary,
        .dark-mode .mon-card-title-accent,
        .dark-mode .mon-card-title-success {
            color: #f87171 !important;
        }

        .mon-card-title {
            font-weight: 700;
            color: var(--primary-dark);
            margin-bottom: 1rem;
        }

        .dark-mode .mon-card-title {
            color: #f87171 !important;
        }

        .mon-card:hover {
            transform: translateY(-4px);
            box-shadow: 0 20px 40px -15px rgba(0, 0, 0, 0.1);
            border-color: var(--primary-light);
        }

        .mon-icon-card {
            background: linear-gradient(135deg, var(--gray-50) 0%, white 100%);
            border-radius: 16px;
            padding: 1.75rem;
            text-align: center;
            border: 1px solid var(--gray-200);
            cursor: pointer;
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        }

        .mon-icon-card:hover {
            transform: translateY(-6px) scale(1.02);
            box-shadow: 0 20px 40px -15px var(--primary-glow), 0 0 0 2px var(--primary-light);
            border-color: transparent;
        }

        .mon-highlight {
            background: linear-gradient(135deg, #eff6ff 0%, #f0f9ff 100%);
            border-left: 4px solid var(--primary);
            padding: 1.25rem 1.5rem;
            border-radius: 0 12px 12px 0;
            margin: 1.5rem 0;
        }

        .mon-section-title {
            color: var(--primary-dark);
            font-size: clamp(1.25rem, 3.5vw, 1.75rem);
            margin-bottom: 1.25rem;
            font-weight: 700;
            display: flex;
            align-items: center;
            gap: 0.75rem;
        }

        .mon-section-title::before {
            content: '';
            width: 5px;
            height: 1.5em;
            background: linear-gradient(180deg, var(--primary), var(--secondary));
            border-radius: 3px;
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
        let totalSlides = 29; // Will be updated when DOM loads
        let slides = []; // Will be populated when DOM loads

        const quizData = [
            { q: 1, answer: 'B' },
            { q: 2, answer: 'C' },
            { q: 3, answer: 'B' },
            { q: 4, answer: 'A' },
            { q: 5, answer: 'D' }
        ];

        const quizAnswers = {
            1: 'B', 2: 'C', 3: 'B', 4: 'A', 5: 'D'
        }

            ;

        function showSlide(n) {

            // Initialize slides if not done yet
            if (!slides || slides.length === 0) {
                slides = document.querySelectorAll('.slide');
                totalSlides = slides.length;
            }

            if (totalSlides === 0) {
                console.warn('No slides found');
                return;
            }

            if (n < 1) n = 1;
            if (n > totalSlides) n = totalSlides;

            slides.forEach((slide, i) => {
                slide.classList.toggle('active', i === n - 1);
            });

            currentSlide = n;
            updateProgress();

            window.scrollTo({
                top: 0, behavior: 'smooth'
            });
        }

        function nextSlide() {
            showSlide(currentSlide + 1);
        }

        function prevSlide() {
            showSlide(currentSlide - 1);
        }

        function updateProgress() {
            if (totalSlides <= 1) return;
            const progress = ((currentSlide - 1) / (totalSlides - 1)) * 100;
            const progressFill = document.getElementById('progress-fill');

            if (progressFill) {
                progressFill.style.width = Math.max(0, Math.min(100, progress)) + '%';
            }
        }

        function selectOption(qNum, answer, el) {
            const container = document.getElementById('quiz' + qNum + '-options');
            const options = container.querySelectorAll('.quiz-option');

            const feedbackDiv = document.getElementById('quizFeedback' + qNum);

            const explanationDiv = document.getElementById('quiz' + qNum + '-explanation');

            options.forEach(opt => {
                opt.classList.add('disabled');
            });

            el.classList.add('selected');

            const isCorrect = answer === quizAnswers[qNum];

            // Show feedback message first
            if (feedbackDiv) {
                if (isCorrect) {
                    feedbackDiv.innerHTML = '<div class="highlight-box success"><h4><i class="fas fa-check-circle"></i> Correct!</h4><p>Well done! Your answer is correct.</p></div>';
                }

                else {
                    feedbackDiv.innerHTML = '<div class="highlight-box" style="background-color: #fee; border-left: 4px solid var(--danger);"><h4><i class="fas fa-times-circle"></i> Incorrect</h4><p>That\'s not the correct answer. The correct answer is highlighted below.</p></div>';
                }

                feedbackDiv.style.display = 'block';
            }

            if (isCorrect) {
                el.classList.add('correct');
            }

            else {
                el.classList.add('incorrect');

                options.forEach(opt => {
                    if (opt.dataset.answer === quizAnswers[qNum]) {
                        opt.classList.add('correct');
                    }
                });
            }

            if (explanationDiv) explanationDiv.style.display = 'block';

            // Show completion message on last question
            if (qNum === 5) {
                const msg = document.getElementById('completion-message');
                if (msg) msg.style.display = 'block';
            }
        }

        // Initialize on load
        document.addEventListener('DOMContentLoaded', () => {
            // Update slides and count now that DOM is ready
            slides = document.querySelectorAll('.slide');
            totalSlides = slides.length;

            showSlide(1);

            if (localStorage.getItem('theme') === 'dark') {
                const btn = document.querySelector('.theme-toggle-btn i');
                if (btn) {
                    btn.classList.remove('fa-moon');
                    btn.classList.add('fa-sun');
                }
            }
        });

        // Keyboard Navigation
        document.addEventListener('keydown', function (e) {
            if (['INPUT', 'TEXTAREA'].includes(e.target.tagName) || e.target.isContentEditable) return;

            switch (e.key) {
                case 'ArrowRight': case 'ArrowDown': e.preventDefault(); nextSlide(); break;
                case 'ArrowLeft': case 'ArrowUp': e.preventDefault(); prevSlide(); break;
                case 'Home': e.preventDefault(); showSlide(1); break;
                case 'End': e.preventDefault(); showSlide(totalSlides); break;
            }

            if ((e.ctrlKey || e.metaKey) && ['c', 's', 'u'].includes(e.key.toLowerCase())) {
                e.preventDefault();
            }
        });

        function closeAuthorBox() {
            document.getElementById('author-box').style.display = 'none';
        }



        function handleCourseCompletion() {
            const courseId = <?php echo $courseId; ?>
                ;
            let csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content');

            // Fallback: try to get from PHP session if meta tag not found
            if (!csrfToken) {
                csrfToken = '<?php echo isset($_SESSION['csrf_token']) ? htmlspecialchars($_SESSION['csrf_token'], ENT_QUOTES) : ''; ?>';
            }

            if (!courseId || !csrfToken) {
                alert('Missing course info. Please refresh the page.');
                return;
            }

            window.markCourseAsCompleted(courseId, csrfToken);
        }


    </script>
    <!-- Progress Bar -->
    <div class="progress-bar">
        <div class="progress-fill" id="progress-fill"></div>
    </div>
    </div>
    <!-- Theme Toggle -->
    <!--=====================================================SLIDE 1:
                INTRODUCTION=====================================================-->
    <div class="slide active" id="slide1">
        <div class="container">
            <div class="header">
                <h1><i class="fas fa-monitor-heart pulse"></i><?php echo htmlspecialchars($courseTitle); ?>
                </h1>
                <p><?php echo htmlspecialchars($courseSubtitle); ?>| <?php echo $courseYear; ?>Edition</p>
            </div>
            <div class="content">
                <h2 class="section-title">Welcome to Patient Monitoring</h2>
                <p class="mb-6" style="font-size: 1.1rem; color: var(--gray-600); line-height: 1.7;">Patient
                    monitoring is essential for early detection of clinical deterioration and guiding
                    therapeutic interventions. This course covers vital signs,
                    cardiac monitoring,
                    and advanced monitoring techniques used in critical care. </p>
                <div class="grid-2 mt-6">
                    <div class="icon-card"><i class="fas fa-heartbeat"></i>
                        <h3>Vital Signs</h3>
                        <p>Core monitoring parameters</p>
                    </div>
                    <div class="icon-card"><i class="fas fa-brain"></i>
                        <h3>Advanced Monitoring</h3>
                        <p>Neurological and cardiac assessment</p>
                    </div>
                </div>
                <div class="nav-buttons">
                    <div></div><button class="btn btn-primary" data-on-click="nextSlide()">Start Learning <i
                            class="fas fa-arrow-right"></i></button>
                </div>
            </div>
        </div>
    </div>
    <!--=====================================================SLIDE 2: LEARNING
                    OBJECTIVES=====================================================-->
    <div class="slide" id="slide2">
        <div class="container">
            <div class="header">
                <h1><i class="fas fa-bullseye"></i>Learning Objectives</h1>
                <p>What You'll Master</p>
            </div>
            <div class="content">
                <div class="grid-2">
                    <div class="card">
                        <h3 class="mon-card-title">
                            <i class="fas fa-lightbulb" style="color: var(--warning);"></i>Knowledge
                            Goals
                        </h3>
                        <ul class="space-y-3" style="list-style: none; padding: 0;">
                            <li>✓ Understand vital sign monitoring and interpretation</li>
                            <li>✓ Recognize normal vs abnormal cardiac rhythms</li>
                            <li>✓ Comprehend invasive monitoring techniques</li>
                            <li>✓ Identify early signs of clinical deterioration</li>
                        </ul>
                    </div>
                    <div class="card">
                        <h3 class="mon-card-title-success">
                            <i class="fas fa-hand-holding-medical" style="color: var(--success);"></i>Skill Goals
                        </h3>
                        <ul class="space-y-3" style="list-style: none; padding: 0;">
                            <li>✓ Perform accurate vital sign assessment</li>
                            <li>✓ Interpret cardiac monitor waveforms</li>
                            <li>✓ Interpret invasive hemodynamics and alarm burden safely</li>
                            <li>✓ Apply capnography in clinical decision-making</li>
                        </ul>
                    </div>
                </div>
                <div class="nav-buttons"><button class="btn btn-secondary" data-on-click="prevSlide()"><i
                            class="fas fa-arrow-left"></i>Previous </button><button class="btn btn-primary"
                        data-on-click="nextSlide()">Continue <i class="fas fa-arrow-right"></i></button></div>
            </div>
        </div>
    </div>
    <!--=====================================================SLIDE 3: VITAL SIGNS
                        BASICS=====================================================-->
    <div class="slide" id="slide3">
        <div class="container">
            <div class="header">
                <h1><i class="fas fa-heartbeat"></i>Vital Signs Monitoring</h1>
                <p>Essential Parameters</p>
            </div>
            <div class="content">
                <h2 class="section-title">Core Vital Signs</h2>
                <div class="grid-2">
                    <div class="card">
                        <h3 class="mon-card-title">
                            <i class="fas fa-thermometer-half" style="color: var(--danger);"></i>Temperature
                        </h3>
                        <ul class="space-y-3" style="list-style: none; padding: 0;">
                            <li>• <strong>Normal:</strong>36.5-37.5°C (97.7-99.5°F)</li>
                            <li>• <strong>Hypothermia:</strong>
                                &lt; 36°C</li>
                            <li>• <strong>Fever:</strong>>38°C</li>
                            <li>• <strong>Monitoring:</strong>Continuous in critical patients</li>
                        </ul>
                    </div>
                    <div class="card">
                        <h3 class="mon-card-title-secondary">
                            <i class="fas fa-tachometer-alt" style="color: var(--secondary);"></i>Blood Pressure
                        </h3>
                        <ul class="space-y-3" style="list-style: none; padding: 0;">
                            <li>• <strong>Normal:</strong>
                                &lt; 120/80 mmHg</li>
                            <li>• <strong>Hypertension:</strong>>140/90 mmHg</li>
                            <li>• <strong>Hypotension:</strong>
                                &lt; 90/60 mmHg</li>
                            <li>• <strong>Mean Arterial Pressure:</strong>>65 mmHg</li>
                        </ul>
                    </div>
                </div>
                <div class="highlight-box">
                    <h4 style="font-weight: 700; margin-bottom: 0.5rem;"><i class="fas fa-star"
                            style="color: var(--warning);"></i>Clinical Pearl </h4>
                    <p style="margin: 0;">Monitor trends rather than single values. A patient with
                        BP dropping from 120/80 to 100/70 may be more concerning than stable
                        hypotension at 90/60.</p>
                </div>
                <div class="nav-buttons"><button class="btn btn-secondary" data-on-click="prevSlide()"><i
                            class="fas fa-arrow-left"></i>Previous </button><button class="btn btn-primary"
                        data-on-click="nextSlide()">Next <i class="fas fa-arrow-right"></i></button></div>
            </div>
        </div>
    </div>
    <!--=====================================================SLIDE 4: HEART RATE
                            MONITORING=====================================================-->
    <div class="slide" id="slide4">
        <div class="container">
            <div class="header">
                <h1><i class="fas fa-heartbeat"></i>Heart Rate Monitoring</h1>
                <p>Rhythm Recognition & Analysis</p>
            </div>
            <div class="content">
                <h2 class="section-title">Cardiac Rhythm Basics</h2>
                <div class="grid-2">
                    <div class="card">
                        <h3 class="mon-card-title">
                            <i class="fas fa-wave-square" style="color: var(--primary);"></i>Normal Sinus Rhythm
                        </h3>
                        <ul class="space-y-3" style="list-style: none; padding: 0;">
                            <li>• <strong>Rate:</strong>60-100 bpm</li>
                            <li>• <strong>Rhythm:</strong>Regular</li>
                            <li>• <strong>P waves:</strong>Present,
                                normal morphology</li>
                            <li>• <strong>PR interval:</strong>0.12-0.20 seconds</li>
                        </ul>
                    </div>
                    <div class="card">
                        <h3 class="mon-card-title-secondary">
                            <i class="fas fa-exclamation-triangle" style="color: var(--secondary);"></i>Common
                            Arrhythmias
                        </h3>
                        <ul class="space-y-3" style="list-style: none; padding: 0;">
                            <li>• <strong>Atrial fibrillation:</strong>Irregularly irregular
                            </li>
                            <li>• <strong>Ventricular tachycardia:</strong>Wide complex,
                                fast</li>
                            <li>• <strong>Heart blocks:</strong>Prolonged PR intervals</li>
                            <li>• <strong>PACs/PVCs:</strong>Premature beats</li>
                        </ul>
                    </div>
                </div>
                <div class="highlight-box">
                    <h4 style="font-weight: 700; margin-bottom: 0.5rem;"><i class="fas fa-star"
                            style="color: var(--warning);"></i>Clinical Pearl </h4>
                    <p style="margin: 0;">Always correlate the cardiac rhythm with the patient's
                        clinical status. A
                        "stable" rhythm doesn't mean the patient is stable.</p>
                </div>
                <div class="nav-buttons"><button class="btn btn-secondary" data-on-click="prevSlide()"><i
                            class="fas fa-arrow-left"></i>Previous
                    </button><button class="btn btn-primary" data-on-click="nextSlide()">Next <i
                            class="fas fa-arrow-right"></i></button></div>
            </div>
        </div>
    </div>
    <!--=====================================================SLIDE 5: BLOOD PRESSURE
        MONITORING=====================================================-->
    <div class="slide" id="slide5">
        <div class="container">
            <div class="header">
                <h1><i class="fas fa-tachometer-alt"></i>Blood Pressure Monitoring</h1>
                <p>Non-Invasive & Invasive Techniques</p>
            </div>
            <div class="content">
                <h2 class="section-title">BP Measurement Methods</h2>
                <div class="grid-2">
                    <div class="card">
                        <h3 class="mon-card-title">
                            <i class="fas fa-stethoscope" style="color: var(--primary);"></i>Non-Invasive (NIBP)
                        </h3>
                        <ul class="space-y-3" style="list-style: none; padding: 0;">
                            <li>• <strong>Automatic cuffs:</strong>Oscillometric method</li>
                            <li>• <strong>Manual cuffs:</strong>Auscultatory method</li>
                            <li>• <strong>Frequency:</strong>Every 15-30 minutes for
                                unstable patients</li>
                            <li>• <strong>Accuracy:</strong>±5-10 mmHg variation</li>
                        </ul>
                    </div>
                    <div class="card">
                        <h3 class="mon-card-title-secondary">
                            <i class="fas fa-syringe" style="color: var(--secondary);"></i>Invasive (Arterial
                            Line)
                        </h3>
                        <ul class="space-y-3" style="list-style: none; padding: 0;">
                            <li>• <strong>Gold standard:</strong>Most accurate measurement
                            </li>
                            <li>• <strong>Waveform:</strong>Continuous beat-to-beat
                                monitoring</li>
                            <li>• <strong>Complications:</strong>Bleeding,
                                infection,
                                thrombosis</li>
                            <li>• <strong>Zeroing:</strong>Must be zeroed to atmosphere</li>
                        </ul>
                    </div>
                </div>
                <div class="highlight-box">
                    <h4 style="font-weight: 700; margin-bottom: 0.5rem;"><i class="fas fa-star"
                            style="color: var(--warning);"></i>Key Point
                    </h4>
                    <p style="margin: 0;">Arterial line waveforms provide immediate feedback
                        on cardiac function. A dampened waveform may indicate resonance or
                        catheter issues.</p>
                </div>
                <div class="nav-buttons"><button class="btn btn-secondary" data-on-click="prevSlide()"><i
                            class="fas fa-arrow-left"></i>Previous
                    </button><button class="btn btn-primary" data-on-click="nextSlide()">Next <i
                            class="fas fa-arrow-right"></i></button></div>
            </div>
        </div>
    </div>
    <!--=====================================================SLIDES 6-19: ADDITIONAL CONTENT
            SLIDES=====================================================-->
    <!--=====================================================SLIDE 6: NEUROLOGICAL
                MONITORING=====================================================-->
    <div class="slide" id="slide6">
        <div class="container">
            <div class="header">
                <h1><i class="fas fa-brain"></i>Neurological Monitoring</h1>
                <p>Level of Consciousness & Pupil Assessment</p>
            </div>
            <div class="content">
                <h2 class="section-title">Glasgow Coma Scale (GCS)</h2>
                <div class="grid-3">
                    <div class="card">
                        <h3 class="mon-card-title">
                            <i class="fas fa-eye" style="color: var(--primary);"></i>Eye Opening
                        </h3>
                        <ul class="space-y-3" style="list-style: none; padding: 0;">
                            <li>• <strong>4:</strong>Spontaneous</li>
                            <li>• <strong>3:</strong>To voice</li>
                            <li>• <strong>2:</strong>To pain</li>
                            <li>• <strong>1:</strong>None</li>
                        </ul>
                    </div>
                    <div class="card">
                        <h3 class="mon-card-title-secondary">
                            <i class="fas fa-comments" style="color: var(--secondary);"></i>Verbal Response
                        </h3>
                        <ul class="space-y-3" style="list-style: none; padding: 0;">
                            <li>• <strong>5:</strong>Oriented</li>
                            <li>• <strong>4:</strong>Confused</li>
                            <li>• <strong>3:</strong>Inappropriate words</li>
                            <li>• <strong>2:</strong>Incomprehensible</li>
                            <li>• <strong>1:</strong>None</li>
                        </ul>
                    </div>
                    <div class="card">
                        <h3 class="mon-card-title-accent">
                            <i class="fas fa-hand-paper" style="color: var(--accent);"></i>Motor Response
                        </h3>
                        <ul class="space-y-3" style="list-style: none; padding: 0;">
                            <li>• <strong>6:</strong>Obeys commands</li>
                            <li>• <strong>5:</strong>Localizes pain</li>
                            <li>• <strong>4:</strong>Withdraws</li>
                            <li>• <strong>3:</strong>Abnormal flexion</li>
                            <li>• <strong>2:</strong>Extension</li>
                            <li>• <strong>1:</strong>None</li>
                        </ul>
                    </div>
                </div>
                <div class="highlight-box">
                    <h4 style="font-weight: 700; margin-bottom: 0.5rem;"><i class="fas fa-star"
                            style="color: var(--warning);"></i>Clinical Pearl </h4>
                    <p style="margin: 0;">Pupil assessment is crucial: size,
                        reactivity,
                        and symmetry. Anisocoria (>1mm difference) requires
                        immediate investigation. Fixed and dilated pupils indicate
                        severe brainstem injury.</p>
                </div>
                <div class="nav-buttons"><button class="btn btn-secondary" data-on-click="prevSlide()"><i
                            class="fas fa-arrow-left"></i>Previous </button><button class="btn btn-primary"
                        data-on-click="nextSlide()">Next <i class="fas fa-arrow-right"></i></button></div>
            </div>
        </div>
    </div>
    <!--=====================================================SLIDE 7: URINE OUTPUT
                    MONITORING=====================================================-->
    <div class="slide" id="slide7">
        <div class="container">
            <div class="header">
                <h1><i class="fas fa-tint"></i>Urine Output Monitoring</h1>
                <p>Renal Function & Fluid Balance</p>
            </div>
            <div class="content">
                <h2 class="section-title">Urine Output Assessment</h2>
                <div class="grid-2">
                    <div class="card">
                        <h3 class="mon-card-title">
                            <i class="fas fa-clock" style="color: var(--primary);"></i>Normal Values
                        </h3>
                        <ul class="space-y-3" style="list-style: none; padding: 0;">
                            <li>• <strong>Adult:</strong>0.5-1.0 mL/kg/hour</li>
                            <li>• <strong>Minimum:</strong>30 mL/hour</li>
                            <li>• <strong>Oliguria:</strong>
                                &lt; 0.5 mL/kg/hour</li>
                            <li>• <strong>Anuria:</strong>
                                &lt; 100 mL/24 hours</li>
                        </ul>
                    </div>
                    <div class="card">
                        <h3 class="mon-card-title-secondary">
                            <i class="fas fa-flask" style="color: var(--secondary);"></i>Interpretation
                        </h3>
                        <ul class="space-y-3" style="list-style: none; padding: 0;">
                            <li>• <strong>Prerenal:</strong>Concentrated urine
                            </li>
                            <li>• <strong>Renal:</strong>Isosthenuric urine</li>
                            <li>• <strong>Postrenal:</strong>Dilute urine</li>
                            <li>• <strong>SIADH:</strong>Concentrated urine</li>
                        </ul>
                    </div>
                </div>
                <div class="highlight-box">
                    <h4 style="font-weight: 700; margin-bottom: 0.5rem;"><i class="fas fa-star"
                            style="color: var(--warning);"></i>Key Point </h4>
                    <p style="margin: 0;">Urine output is a vital sign. Low
                        urine output may indicate hypovolemia,
                        acute kidney injury,
                        or obstruction. Always correlate with other parameters.
                    </p>
                </div>
                <div class="nav-buttons"><button class="btn btn-secondary" data-on-click="prevSlide()"><i
                            class="fas fa-arrow-left"></i>Previous
                    </button><button class="btn btn-primary" data-on-click="nextSlide()">Next <i
                            class="fas fa-arrow-right"></i></button></div>
            </div>
        </div>
    </div>
    <!--=====================================================SLIDES 8-19: ADDITIONAL MONITORING
                        TOPICS=====================================================-->
    <!--=====================================================SLIDE 8: CENTRAL VENOUS PRESSURE
                            MONITORING=====================================================-->
    <div class="slide" id="slide8">
        <div class="container">
            <div class="header">
                <h1><i class="fas fa-heartbeat"></i>Central Venous
                    Pressure Monitoring</h1>
                <p>CVP in Context</p>
            </div>
            <div class="content">
                <h2 class="section-title">CVP Measurement & Clinical Use
                </h2>
                <div class="grid-2">
                    <div class="card">
                        <h3 class="mon-card-title">
                            <i class="fas fa-chart-line" style="color: var(--primary);"></i>Normal
                            Values & Ranges
                        </h3>
                        <ul class="space-y-3" style="list-style: none; padding: 0;">
                            <li>• <strong>Typical CVP:</strong> 2-6 mmHg in a spontaneously breathing adult</li>
                            <li>• <strong>Low or high values are nonspecific:</strong> Ventilation, PEEP, RV function, intra-abdominal pressure, and catheter leveling all matter</li>
                            <li>• <strong>Waveforms:</strong> A, C, and V waves plus respiratory variation</li>
                            <li>• <strong>Trend quality:</strong> Check waveform fidelity before trusting the number</li>
                        </ul>
                    </div>
                    <div class="card">
                        <h3 class="mon-card-title-secondary">
                            <i class="fas fa-stethoscope" style="color: var(--secondary);"></i>Clinical
                            Applications
                        </h3>
                        <ul class="space-y-3" style="list-style: none; padding: 0;">
                            <li>• <strong>Trend monitoring:</strong> Follow right-sided filling pressure over time, not as a single snapshot</li>
                            <li>• <strong>Shock assessment:</strong> One data point only; not a stand-alone fluid responsiveness test</li>
                            <li>• <strong>RV/tamponade clues:</strong> Integrate with exam, echo, and ventilator settings</li>
                            <li>• <strong>Multimodal monitoring:</strong> Pair with urine output, lactate, capillary refill, and bedside ultrasound</li>
                        </ul>
                    </div>
                </div>
                <div class="highlight-box">
                    <h4 style="font-weight: 700; margin-bottom: 0.5rem;">
                        <i class="fas fa-star" style="color: var(--warning);"></i>Clinical
                        Pearl
                    </h4>
                    <p style="margin: 0;">CVP estimates right atrial pressure, but static numbers alone do not predict
                        fluid responsiveness well. Avoid giving or withholding fluid based on a single CVP value; dynamic
                        measures and overall clinical context are safer.</p>
                </div>
                <div class="nav-buttons"><button class="btn btn-secondary" data-on-click="prevSlide()"><i
                            class="fas fa-arrow-left"></i>Previous
                    </button><button class="btn btn-primary" data-on-click="nextSlide()">Next <i
                            class="fas fa-arrow-right"></i></button>
                </div>
            </div>
        </div>
    </div>
    <!--=====================================================SLIDE 9: PULSE OXIMETRY
                                MONITORING=====================================================-->
    <div class="slide" id="slide9">
        <div class="container">
            <div class="header">
                <h1><i class="fas fa-lungs"></i>Pulse Oximetry
                    Monitoring</h1>
                <p>Non-Invasive Oxygen Saturation Assessment</p>
            </div>
            <div class="content">
                <h2 class="section-title">SpO2 Monitoring Principles
                </h2>
                <div class="grid-2">
                    <div class="card">
                        <h3 class="mon-card-title">
                            <i class="fas fa-wave-square" style="color: var(--primary);"></i>Technical
                            Aspects
                        </h3>
                        <ul class="space-y-3" style="list-style: none; padding: 0;">
                            <li>• <strong>Normal
                                    range:</strong>95-100% on room
                                air</li>
                            <li>• <strong>Accuracy:</strong>±2-3%
                                compared to SaO2</li>
                            <li>•
                                <strong>Limitations:</strong>Motion,
                                poor perfusion,
                                nail polish
                            </li>
                            <li>• <strong>Wavelengths:</strong>660nm
                                (red) and 940nm (infrared)</li>
                        </ul>
                    </div>
                    <div class="card">
                        <h3 class="mon-card-title-secondary">
                            <i class="fas fa-exclamation-triangle" style="color: var(--secondary);"></i>Clinical
                            Considerations
                        </h3>
                        <ul class="space-y-3" style="list-style: none; padding: 0;">
                            <li>• <strong>Hypoxemia:</strong>
                                &lt; 94% requires intervention</li>
                            <li>• <strong>Supplemental
                                    oxygen:</strong>Titrate to
                                maintain>94%</li>
                            <li>• <strong>Carbon
                                    monoxide:</strong>False high
                                readings</li>
                            <li>•
                                <strong>Methemoglobinemia:</strong>SpO2
                                stuck at 85%
                            </li>
                        </ul>
                    </div>
                </div>
                <div class="highlight-box">
                    <h4 style="font-weight: 700; margin-bottom: 0.5rem;">
                        <i class="fas fa-star" style="color: var(--warning);"></i>Key
                        Point
                    </h4>
                    <p style="margin: 0;">Pulse oximetry measures
                        oxygen saturation of hemoglobin,
                        not oxygen delivery to tissues. Patients can
                        have normal SpO2 but still be in shock if
                        cardiac output is inadequate. </p>
                </div>
                <div class="nav-buttons"><button class="btn btn-secondary" data-on-click="prevSlide()"><i
                            class="fas fa-arrow-left"></i>Previous
                    </button><button class="btn btn-primary" data-on-click="nextSlide()">Next <i
                            class="fas fa-arrow-right"></i></button>
                </div>
            </div>
        </div>
    </div>
    <!--=====================================================SLIDE 10: END-TIDAL CO2
                                    MONITORING=====================================================-->
    <div class="slide" id="slide10">
        <div class="container">
            <div class="header">
                <h1><i class="fas fa-wind"></i>End-Tidal CO2
                    Monitoring</h1>
                <p>Capnography in Patient Assessment</p>
            </div>
            <div class="content">
                <h2 class="section-title">Capnography
                    Fundamentals</h2>
                <div class="grid-2">
                    <div class="card">
                        <h3 class="mon-card-title">
                            <i class="fas fa-chart-area" style="color: var(--primary);"></i>Waveform
                            Analysis
                        </h3>
                        <ul class="space-y-3" style="list-style: none; padding: 0;">
                            <li>• <strong>Normal
                                    EtCO2:</strong>35-45 mmHg
                            </li>
                            <li>•
                                <strong>Phases:</strong>A-B-C-D-E
                                waveform
                            </li>
                            <li>• <strong>Respiratory
                                    rate:</strong>From waveform
                                frequency</li>
                            <li>• <strong>Dead
                                    space:</strong>A-a gradient
                                assessment</li>
                        </ul>
                    </div>
                    <div class="card">
                        <h3 class="mon-card-title-secondary">
                            <i class="fas fa-diagnoses" style="color: var(--secondary);"></i>Clinical
                            Applications
                        </h3>
                        <ul class="space-y-3" style="list-style: none; padding: 0;">
                            <li>• <strong>Intubation
                                    confirmation:</strong>Sudden
                                EtCO2 increase</li>
                            <li>• <strong>Cardiac
                                    arrest:</strong>CPR quality
                                assessment</li>
                            <li>•
                                <strong>Asthma/COPD:</strong>Bronchodilator
                                response
                            </li>
                            <li>•
                                <strong>Hypoventilation:</strong>Rising
                                EtCO2 levels
                            </li>
                        </ul>
                    </div>
                </div>
                <div class="highlight-box">
                    <h4 style="font-weight: 700; margin-bottom: 0.5rem;">
                        <i class="fas fa-star" style="color: var(--warning);"></i>Clinical
                        Pearl
                    </h4>
                    <p style="margin: 0;">EtCO2 is always lower
                        than PaCO2 due to alveolar dead space. A
                        sudden drop in EtCO2 during CPR suggests
                        ROSC (return of spontaneous
                        circulation),
                        while gradual changes indicate CPR
                        quality issues.</p>
                </div>
                <div class="nav-buttons"><button class="btn btn-secondary" data-on-click="prevSlide()"><i
                            class="fas fa-arrow-left"></i>Previous
                    </button><button class="btn btn-primary" data-on-click="nextSlide()">Next
                        <i class="fas fa-arrow-right"></i></button>
                </div>
            </div>
        </div>
    </div>
    <!--=====================================================SLIDE 11: INTRACRANIAL
                                        PRESSURE MONITORING=====================================================-->
    <div class="slide" id="slide11">
        <div class="container">
            <div class="header">
                <h1><i class="fas fa-brain"></i>Intracranial
                    Pressure Monitoring</h1>
                <p>ICP Assessment in Neurocritical Care</p>
            </div>
            <div class="content">
                <h2 class="section-title">ICP Monitoring
                    Techniques</h2>
                <div class="grid-2">
                    <div class="card">
                        <h3 class="mon-card-title">
                            <i class="fas fa-gauge" style="color: var(--primary);"></i>Normal
                            Values & Thresholds
                        </h3>
                        <ul class="space-y-3" style="list-style: none; padding: 0;">
                            <li>• <strong>Normal
                                    ICP:</strong>
                                &lt; 15 mmHg</li>
                            <li>• <strong>Elevated
                                    ICP:</strong>20-30 mmHg
                            </li>
                            <li>• <strong>Critical
                                    ICP:</strong>>30 mmHg
                            </li>
                            <li>• <strong>CPP
                                    target:</strong>60-70
                                mmHg</li>
                        </ul>
                    </div>
                    <div class="card">
                        <h3 class="mon-card-title-secondary">
                            <i class="fas fa-microchip" style="color: var(--secondary);"></i>Monitoring
                            Methods
                        </h3>
                        <ul class="space-y-3" style="list-style: none; padding: 0;">
                            <li>• <strong>External
                                    ventricular
                                    drain:</strong>Gold
                                standard</li>
                            <li>• <strong>Fiberoptic
                                    catheter:</strong>Parenchymal
                                monitoring</li>
                            <li>• <strong>Subarachnoid
                                    bolt:</strong>Non-invasive
                                option</li>
                            <li>• <strong>Waveform
                                    analysis:</strong>ICP
                                waveform morphology</li>
                        </ul>
                    </div>
                </div>
                <div class="highlight-box">
                    <h4 style="font-weight: 700; margin-bottom: 0.5rem;">
                        <i class="fas fa-star" style="color: var(--warning);"></i>Key
                        Point
                    </h4>
                    <p style="margin: 0;">ICP monitoring is
                        indicated in severe TBI with
                        abnormal CT scans. The goal is to
                        maintain ICP &lt; 20-25 mmHg and CPP>60
                            mmHg. Always treat the cause
                            while managing ICP.</p>
                </div>
                <div class="nav-buttons"><button class="btn btn-secondary" data-on-click="prevSlide()"><i
                            class="fas fa-arrow-left"></i>Previous
                    </button><button class="btn btn-primary" data-on-click="nextSlide()">Next <i
                            class="fas fa-arrow-right"></i></button>
                </div>
            </div>
        </div>
    </div>
    <!--=====================================================SLIDE 12: BISPECTRAL
                                            INDEX MONITORING=====================================================-->
    <div class="slide" id="slide12">
        <div class="container">
            <div class="header">
                <h1><i class="fas fa-brain"></i>Bispectral
                    Index Monitoring</h1>
                <p>Depth of Anesthesia Assessment</p>
            </div>
            <div class="content">
                <h2 class="section-title">BIS Monitoring
                    in Anesthesia</h2>
                <div class="grid-2">
                    <div class="card">
                        <h3 class="mon-card-title">
                            <i class="fas fa-eye" style="color: var(--primary);"></i>BIS
                            Scale Interpretation
                        </h3>
                        <ul class="space-y-3" style="list-style: none; padding: 0;">
                            <li>•
                                <strong>100-90:</strong>Awake
                                state
                            </li>
                            <li>•
                                <strong>80-60:</strong>Sedation/light
                                anesthesia
                            </li>
                            <li>•
                                <strong>60-40:</strong>General
                                anesthesia
                            </li>
                            <li>• <strong>
                                    &lt; 40:</strong>Deep
                                        hypnosis/burst
                                        suppression</li>
                        </ul>
                    </div>
                    <div class="card">
                        <h3 class="mon-card-title-secondary">
                            <i class="fas fa-cogs" style="color: var(--secondary);"></i>Clinical
                            Applications
                        </h3>
                        <ul class="space-y-3" style="list-style: none; padding: 0;">
                            <li>• <strong>Anesthetic
                                    titration:</strong>Prevent
                                awareness</li>
                            <li>• <strong>Over-sedation
                                    prevention:</strong>Reduce
                                complications</li>
                            <li>• <strong>Recovery
                                    prediction:</strong>Emergence
                                timing</li>
                            <li>• <strong>EEG artifact
                                    detection:</strong>Signal
                                quality assessment</li>
                        </ul>
                    </div>
                </div>
                <div class="highlight-box">
                    <h4 style="font-weight: 700; margin-bottom: 0.5rem;">
                        <i class="fas fa-star" style="color: var(--warning);"></i>Clinical
                        Pearl
                    </h4>
                    <p style="margin: 0;">BIS monitoring
                        helps prevent intraoperative
                        awareness and reduces anesthetic
                        overdose. Target BIS 40-60 for
                        general anesthesia,
                        but always correlate with
                        clinical signs and patient
                        movement.</p>
                </div>
                <div class="nav-buttons"><button class="btn btn-secondary" data-on-click="prevSlide()"><i
                            class="fas fa-arrow-left"></i>Previous
                    </button><button class="btn btn-primary" data-on-click="nextSlide()">Next <i
                            class="fas fa-arrow-right"></i></button>
                </div>
            </div>
        </div>
    </div>
    <!--=====================================================SLIDE 13: CARDIAC
                                                OUTPUT
                                                MONITORING=====================================================-->
    <div class="slide" id="slide13">
        <div class="container">
            <div class="header">
                <h1><i class="fas fa-heart"></i>Cardiac
                    Output Monitoring</h1>
                <p>Hemodynamic Assessment Techniques
                </p>
            </div>
            <div class="content">
                <h2 class="section-title">CO
                    Measurement Methods</h2>
                <div class="grid-3">
                    <div class="card">
                        <h3 class="mon-card-title">
                            <i class="fas fa-thermometer" style="color: var(--primary);"></i>Thermodilution
                        </h3>
                        <ul class="space-y-3" style="list-style: none; padding: 0;">
                            <li>• <strong>Pulmonary
                                    artery
                                    catheter</strong>
                            </li>
                            <li>• <strong>Cold
                                    saline
                                    injection</strong>
                            </li>
                            <li>• <strong>CO
                                    calculation</strong>
                            </li>
                            <li>• <strong>Gold
                                    standard
                                    method</strong>
                            </li>
                        </ul>
                    </div>
                    <div class="card">
                        <h3 class="mon-card-title-secondary">
                            <i class="fas fa-wave-square" style="color: var(--secondary);"></i>Pulse
                            Contour Analysis
                        </h3>
                        <ul class="space-y-3" style="list-style: none; padding: 0;">
                            <li>• <strong>Arterial
                                    waveform
                                    analysis</strong>
                            </li>
                            <li>• <strong>Beat-to-beat
                                    monitoring</strong>
                            </li>
                            <li>• <strong>Less
                                    invasive</strong>
                            </li>
                            <li>• <strong>Calibration
                                    required</strong>
                            </li>
                        </ul>
                    </div>
                    <div class="card">
                        <h3 class="mon-card-title-accent">
                            <i class="fas fa-dna" style="color: var(--accent);"></i>Echocardiography
                        </h3>
                        <ul class="space-y-3" style="list-style: none; padding: 0;">
                            <li>• <strong>Non-invasive
                                    assessment</strong>
                            </li>
                            <li>• <strong>Real-time
                                    imaging</strong>
                            </li>
                            <li>• <strong>Valve
                                    function
                                    evaluation</strong>
                            </li>
                            <li>• <strong>Operator
                                    dependent</strong>
                            </li>
                        </ul>
                    </div>
                </div>
                <div class="highlight-box">
                    <h4 style="font-weight: 700; margin-bottom: 0.5rem;">
                        <i class="fas fa-star" style="color: var(--warning);"></i>Key
                        Point
                    </h4>
                    <p style="margin: 0;">Normal
                        cardiac output is 4-8 L/min
                        (indexed 2.5-4 L/min/m²).
                        CO=HR × SV. Monitor trends
                        rather than absolute values,
                        and always consider the
                        patient's clinical context.
                    </p>
                </div>
                <div class="nav-buttons"><button class="btn btn-secondary" data-on-click="prevSlide()"><i
                            class="fas fa-arrow-left"></i>Previous
                    </button><button class="btn btn-primary" data-on-click="nextSlide()">Next
                        <i class="fas fa-arrow-right"></i></button>
                </div>
            </div>
        </div>
    </div>
    <!--=====================================================SLIDE 14:
                                                    TRANSCUTANEOUS
                                                    MONITORING=====================================================-->
    <div class="slide" id="slide14">
        <div class="container">
            <div class="header">
                <h1><i class="fas fa-temperature-high"></i>Transcutaneous
                    Monitoring</h1>
                <p>Non-Invasive Tissue
                    Oxygenation</p>
            </div>
            <div class="content">
                <h2 class="section-title">TcPO2
                    & TcPCO2 Monitoring</h2>
                <div class="grid-2">
                    <div class="card">
                        <h3 class="mon-card-title">
                            <i class="fas fa-lungs" style="color: var(--primary);"></i>Transcutaneous
                            Oxygen (TcPO2)
                        </h3>
                        <ul class="space-y-3" style="list-style: none; padding: 0;">
                            <li>• <strong>Normal
                                    range:</strong>50-70
                                mmHg</li>
                            <li>• <strong>Low
                                    values:</strong>
                                &lt; 40 mmHg concerning</li>
                            <li>•
                                <strong>Applications:</strong>Neonatal
                                care,
                                wound healing
                            </li>
                            <li>•
                                <strong>Limitations:</strong>Skin
                                thickness,
                                perfusion
                            </li>
                        </ul>
                    </div>
                    <div class="card">
                        <h3 class="mon-card-title-secondary">
                            <i class="fas fa-wind" style="color: var(--secondary);"></i>Transcutaneous
                            CO2 (TcPCO2)
                        </h3>
                        <ul class="space-y-3" style="list-style: none; padding: 0;">
                            <li>• <strong>Normal
                                    range:</strong>35-45
                                mmHg</li>
                            <li>• <strong>Elevated
                                    values:</strong>>50
                                mmHg concerning
                            </li>
                            <li>• <strong>Non-invasive
                                    PaCO2
                                    estimate</strong>
                            </li>
                            <li>• <strong>Continuous
                                    monitoring
                                    capability</strong>
                            </li>
                        </ul>
                    </div>
                </div>
                <div class="highlight-box">
                    <h4 style="font-weight: 700; margin-bottom: 0.5rem;">
                        <i class="fas fa-star" style="color: var(--warning);"></i>Clinical
                        Application
                    </h4>
                    <p style="margin: 0;">
                        Transcutaneous
                        monitoring provides
                        continuous,
                        non-invasive assessment
                        of tissue oxygenation
                        and ventilation.
                        Particularly valuable in
                        neonatal care and for
                        monitoring peripheral
                        perfusion in critically
                        ill patients.</p>
                </div>
                <div class="nav-buttons"><button class="btn btn-secondary" data-on-click="prevSlide()"><i
                            class="fas fa-arrow-left"></i>Previous
                    </button><button class="btn btn-primary" data-on-click="nextSlide()">Next
                        <i class="fas fa-arrow-right"></i></button>
                </div>
            </div>
        </div>
    </div>
    <!--=====================================================SLIDE 15:
                                                        MONITORING IN SPECIAL
                                                        POPULATIONS=====================================================-->
    <div class="slide" id="slide15">
        <div class="container">
            <div class="header">
                <h1><i class="fas fa-users"></i>Special
                    Populations Monitoring
                </h1>
                <p>Pediatric & Geriatric
                    Considerations</p>
            </div>
            <div class="content">
                <h2 class="section-title">
                    Age-Specific Monitoring
                </h2>
                <div class="grid-2">
                    <div class="card">
                        <h3 class="mon-card-title">
                            <i class="fas fa-baby" style="color: var(--primary);"></i>Pediatric
                            Patients
                        </h3>
                        <ul class="space-y-3" style="list-style: none; padding: 0;">
                            <li>• <strong>Higher
                                    metabolic
                                    rate</strong>
                            </li>
                            <li>• <strong>Rapid
                                    changes
                                    possible</strong>
                            </li>
                            <li>• <strong>Age-specific
                                    normal
                                    values</strong>
                            </li>
                            <li>• <strong>Non-invasive
                                    preferred</strong>
                            </li>
                        </ul>
                    </div>
                    <div class="card">
                        <h3 class="mon-card-title-secondary">
                            <i class="fas fa-user-plus" style="color: var(--secondary);"></i>Geriatric
                            Patients
                        </h3>
                        <ul class="space-y-3" style="list-style: none; padding: 0;">
                            <li>• <strong>Reduced
                                    physiological
                                    reserve</strong>
                            </li>
                            <li>• <strong>Multiple
                                    comorbidities</strong>
                            </li>
                            <li>• <strong>Altered
                                    drug
                                    responses</strong>
                            </li>
                            <li>• <strong>Frailty
                                    assessment
                                    important</strong>
                            </li>
                        </ul>
                    </div>
                </div>
                <div class="highlight-box">
                    <h4 style="font-weight: 700; margin-bottom: 0.5rem;">
                        <i class="fas fa-star" style="color: var(--warning);"></i>Key
                        Consideration
                    </h4>
                    <p style="margin: 0;">
                        Normal vital sign
                        ranges vary
                        significantly by
                        age. Always use
                        age-appropriate
                        reference ranges and
                        consider
                        developmental stage
                        in pediatric
                        patients and
                        comorbidities in
                        geriatric patients.
                    </p>
                </div>
                <div class="nav-buttons">
                    <button class="btn btn-secondary" data-on-click="prevSlide()"><i class="fas fa-arrow-left"></i>Previous
                    </button><button class="btn btn-primary" data-on-click="nextSlide()">Next
                        <i class="fas fa-arrow-right"></i></button>
                </div>
            </div>
        </div>
    </div>
    <!--=====================================================SLIDE
                                                            16: MONITORING DURING
                                                            PROCEDURES=====================================================-->
    <div class="slide" id="slide16">
        <div class="container">
            <div class="header">
                <h1><i class="fas fa-procedures"></i>Procedural
                    Monitoring</h1>
                <p>Intraoperative &
                    Interventional Care
                </p>
            </div>
            <div class="content">
                <h2 class="section-title">
                    Monitoring Standards
                </h2>
                <div class="grid-2">
                    <div class="card">
                        <h3 class="mon-card-title">
                            <i class="fas fa-heartbeat" style="color: var(--primary);"></i>Basic
                            Monitoring
                        </h3>
                        <ul class="space-y-3" style="list-style: none; padding: 0;">
                            <li>•
                                <strong>ECG
                                    monitoring</strong>
                            </li>
                            <li>•
                                <strong>Non-invasive
                                    blood
                                    pressure</strong>
                            </li>
                            <li>•
                                <strong>Pulse
                                    oximetry</strong>
                            </li>
                            <li>•
                                <strong>Capnography
                                    (if
                                    intubated)</strong>
                            </li>
                        </ul>
                    </div>
                    <div class="card">
                        <h3 class="mon-card-title-secondary">
                            <i class="fas fa-syringe" style="color: var(--secondary);"></i>Advanced
                            Monitoring
                        </h3>
                        <ul class="space-y-3" style="list-style: none; padding: 0;">
                            <li>•
                                <strong>Arterial
                                    line</strong>
                            </li>
                            <li>•
                                <strong>Central
                                    venous
                                    pressure</strong>
                            </li>
                            <li>•
                                <strong>TEE/transesophageal
                                    echo</strong>
                            </li>
                            <li>•
                                <strong>Neuromuscular
                                    monitoring</strong>
                            </li>
                        </ul>
                    </div>
                </div>
                <div class="highlight-box">
                    <h4 style="font-weight: 700; margin-bottom: 0.5rem;">
                        <i class="fas fa-star" style="color: var(--warning);"></i>ASA
                        Standards
                    </h4>
                    <p style="margin: 0;">
                        Follow ASA
                        monitoring
                        standards: ECG,
                        blood pressure,
                        oxygen
                        saturation,
                        and temperature
                        monitoring are
                        required for all
                        anesthetics.
                        Additional
                        monitoring based
                        on patient
                        condition and
                        procedure
                        complexity.</p>
                </div>
                <div class="nav-buttons">
                    <button class="btn btn-secondary" data-on-click="prevSlide()"><i class="fas fa-arrow-left"></i>Previous
                    </button><button class="btn btn-primary" data-on-click="nextSlide()">Next
                        <i class="fas fa-arrow-right"></i></button>
                </div>
            </div>
        </div>
    </div>
    <!--=====================================================SLIDE
                                                                17: MONITORING ALARMS &
                                                                ALERTS=====================================================-->
    <div class="slide" id="slide17">
        <div class="container">
            <div class="header">
                <h1><i class="fas fa-bell"></i>Monitoring
                    Alarms & Safety
                </h1>
                <p>Alarm Management
                    & False Alarms
                </p>
            </div>
            <div class="content">
                <h2 class="section-title">
                    Alarm Fatigue
                    Prevention</h2>
                <div class="grid-2">
                    <div class="card">
                        <h3 class="mon-card-title">
                            <i class="fas fa-volume-up" style="color: var(--primary);"></i>Alarm
                            Types &
                            Settings
                        </h3>
                        <ul class="space-y-3" style="list-style: none; padding: 0;">
                            <li>•
                                <strong>Critical
                                    alarms:</strong>Immediate
                                attention
                                required
                            </li>
                            <li>•
                                <strong>Warning
                                    alarms:</strong>Requires
                                timely
                                response
                            </li>
                            <li>•
                                <strong>Advisory
                                    alarms:</strong>Monitor
                                and
                                assess
                            </li>
                            <li>•
                                <strong>Silence
                                    time
                                    limits:</strong>
                                &lt; 2 minutes for critical</li>
                        </ul>
                    </div>
                    <div class="card">
                        <h3 class="mon-card-title-secondary">
                            <i class="fas fa-shield-alt" style="color: var(--secondary);"></i>Reducing
                            False
                            Alarms
                        </h3>
                        <ul class="space-y-3" style="list-style: none; padding: 0;">
                            <li>•
                                <strong>Appropriate
                                    alarm
                                    limits</strong>
                            </li>
                            <li>•
                                <strong>Regular
                                    equipment
                                    checks</strong>
                            </li>
                            <li>•
                                <strong>Patient-specific
                                    settings</strong>
                            </li>
                            <li>•
                                <strong>Staff
                                    education
                                    on
                                    alarms</strong>
                            </li>
                        </ul>
                    </div>
                </div>
                <div class="highlight-box">
                    <h4 style="font-weight: 700; margin-bottom: 0.5rem;">
                        <i class="fas fa-star" style="color: var(--warning);"></i>Safety
                        First
                    </h4>
                    <p style="margin: 0;">
                        Alarm
                        fatigue is a
                        major
                        patient
                        safety
                        concern.
                        Customize
                        alarm
                        settings to
                        patient
                        condition,
                        regularly
                        review alarm
                        data,
                        and ensure
                        all staff
                        understand
                        alarm
                        meanings and
                        response
                        protocols.
                    </p>
                </div>
                <div class="nav-buttons">
                    <button class="btn btn-secondary" data-on-click="prevSlide()"><i class="fas fa-arrow-left"></i>Previous
                    </button><button class="btn btn-primary" data-on-click="nextSlide()">Next
                        <i class="fas fa-arrow-right"></i></button>
                </div>
            </div>
        </div>
    </div>
    <!--=====================================================SLIDE
                                                                    18: MONITORING
                                                                    DOCUMENTATION=====================================================-->
    <div class="slide" id="slide18">
        <div class="container">
            <div class="header">
                <h1><i class="fas fa-clipboard-list"></i>Monitoring
                    Documentation
                </h1>
                <p>Accurate
                    Record
                    Keeping</p>
            </div>
            <div class="content">
                <h2 class="section-title">
                    Documentation
                    Standards
                </h2>
                <div class="grid-2">
                    <div class="card">
                        <h3 class="mon-card-title">
                            <i class="fas fa-file-alt" style="color: var(--primary);"></i>What
                            to
                            Document
                        </h3>
                        <ul class="space-y-3" style="list-style: none; padding: 0;">
                            <li>•
                                <strong>Baseline
                                    values</strong>
                            </li>
                            <li>•
                                <strong>Changes
                                    and
                                    trends</strong>
                            </li>
                            <li>•
                                <strong>Interventions
                                    performed</strong>
                            </li>
                            <li>•
                                <strong>Patient
                                    responses</strong>
                            </li>
                        </ul>
                    </div>
                    <div class="card">
                        <h3 class="mon-card-title-secondary">
                            <i class="fas fa-clock" style="color: var(--secondary);"></i>Documentation
                            Frequency
                        </h3>
                        <ul class="space-y-3" style="list-style: none; padding: 0;">
                            <li>•
                                <strong>Vitals:</strong>Every
                                15
                                minutes
                                to
                                hourly
                            </li>
                            <li>•
                                <strong>Critical
                                    values:</strong>Immediately
                            </li>
                            <li>•
                                <strong>Shift
                                    handoffs:</strong>Complete
                                assessment
                            </li>
                            <li>•
                                <strong>Changes
                                    in
                                    condition:</strong>As
                                they
                                occur
                            </li>
                        </ul>
                    </div>
                </div>
                <div class="highlight-box">
                    <h4 style="font-weight: 700; margin-bottom: 0.5rem;">
                        <i class="fas fa-star" style="color: var(--warning);"></i>Legal
                        Importance
                    </h4>
                    <p style="margin: 0;">
                        Accurate
                        documentation
                        is
                        crucial
                        for
                        patient
                        safety,
                        continuity
                        of care,
                        and
                        legal
                        protection.
                        Document
                        not just
                        the
                        numbers,
                        but also
                        your
                        assessment,
                        interventions,
                        and
                        patient
                        responses.
                    </p>
                </div>
                <div class="nav-buttons">
                    <button class="btn btn-secondary" data-on-click="prevSlide()"><i class="fas fa-arrow-left"></i>Previous
                    </button><button class="btn btn-primary" data-on-click="nextSlide()">Next
                        <i class="fas fa-arrow-right"></i></button>
                </div>
            </div>
        </div>
    </div>
    <!--=====================================================SLIDE
                                                                        19: FUTURE MONITORING
                                                                        TECHNOLOGIES=====================================================-->
    <div class="slide" id="slide19">
        <div class="container">
            <div class="header">
                <h1><i class="fas fa-rocket"></i>Future
                    Monitoring
                    Technologies
                </h1>
                <p>Innovations
                    in
                    Patient
                    Monitoring
                </p>
            </div>
            <div class="content">
                <h2 class="section-title">
                    Emerging
                    Technologies
                </h2>
                <div class="grid-3">
                    <div class="card">
                        <h3 class="mon-card-title">
                            <i class="fas fa-mobile-alt" style="color: var(--primary);"></i>Wearable
                            Monitors
                        </h3>
                        <ul class="space-y-3" style="list-style: none; padding: 0;">
                            <li>•
                                <strong>Continuous
                                    vital
                                    signs</strong>
                            </li>
                            <li>•
                                <strong>Remote
                                    monitoring</strong>
                            </li>
                            <li>•
                                <strong>Early
                                    warning
                                    systems</strong>
                            </li>
                            <li>•
                                <strong>Patient
                                    mobility</strong>
                            </li>
                        </ul>
                    </div>
                    <div class="card">
                        <h3 class="mon-card-title-secondary">
                            <i class="fas fa-brain" style="color: var(--secondary);"></i>AI
                            &
                            Machine
                            Learning
                        </h3>
                        <ul class="space-y-3" style="list-style: none; padding: 0;">
                            <li>•
                                <strong>Predictive
                                    analytics</strong>
                            </li>
                            <li>•
                                <strong>Risk
                                    stratification</strong>
                            </li>
                            <li>•
                                <strong>Automated
                                    alerts</strong>
                            </li>
                            <li>•
                                <strong>Pattern
                                    recognition</strong>
                            </li>
                        </ul>
                    </div>
                    <div class="card">
                        <h3 class="mon-card-title-accent">
                            <i class="fas fa-dna" style="color: var(--accent);"></i>Biosensors
                        </h3>
                        <ul class="space-y-3" style="list-style: none; padding: 0;">
                            <li>•
                                <strong>Non-invasive
                                    labs</strong>
                            </li>
                            <li>•
                                <strong>Continuous
                                    glucose</strong>
                            </li>
                            <li>•
                                <strong>Electrolyte
                                    monitoring</strong>
                            </li>
                            <li>•
                                <strong>Drug
                                    level
                                    monitoring</strong>
                            </li>
                        </ul>
                    </div>
                </div>
                <div class="highlight-box">
                    <h4 style="font-weight: 700; margin-bottom: 0.5rem;">
                        <i class="fas fa-star" style="color: var(--warning);"></i>The
                        Future
                    </h4>
                    <p style="margin: 0;">
                        The
                        future
                        of
                        patient
                        monitoring
                        lies
                        in
                        continuous,
                        non-invasive
                        technologies
                        that
                        provide
                        real-time
                        data
                        and
                        predictive
                        analytics.
                        These
                        innovations
                        will
                        enable
                        earlier
                        interventions
                        and
                        improved
                        patient
                        outcomes.
                    </p>
                </div>
                <div class="nav-buttons">
                    <button class="btn btn-secondary" data-on-click="prevSlide()"><i class="fas fa-arrow-left"></i>Previous
                    </button><button class="btn btn-primary" data-on-click="nextSlide()">Next
                        <i class="fas fa-arrow-right"></i></button>
                </div>
            </div>
        </div>
    </div>
    <div class="slide" id="slide20">
        <div class="container">
            <div class="header">
                <h1><i class="fas fa-wave-square"></i>Hemodynamic Trends</h1>
                <p>Recognizing Early Shock Patterns</p>
            </div>
            <div class="content">
                <h2 class="section-title">Trend Data Beats Isolated Numbers</h2>
                <p class="mb-6" style="font-size: 1.05rem; color: var(--gray-700); line-height: 1.8;">
                    A single "normal" blood pressure can hide early compensated shock. Monitor the direction of travel:
                    rising heart rate, narrowing pulse pressure, falling urine output, worsening capillary refill, and
                    climbing lactate all matter even before severe hypotension develops. Good monitoring practice turns
                    scattered numbers into a resuscitation algorithm.
                </p>
                <div class="grid-2">
                    <div class="card">
                        <h3 class="mon-card-title">
                            <i class="fas fa-chart-line" style="color: var(--primary);"></i>Trend Markers
                        </h3>
                        <ul class="space-y-3" style="list-style: none; padding: 0;">
                            <li>• Heart rate trend and rhythm stability</li>
                            <li>• MAP below target or drifting downward</li>
                            <li>• Urine output below 0.5 mL/kg/hour</li>
                            <li>• SpO2 and EtCO2 changes after interventions</li>
                        </ul>
                    </div>
                    <div class="card">
                        <h3 class="mon-card-title-secondary">
                            <i class="fas fa-table" style="color: var(--secondary);"></i>Shock Table
                        </h3>
                        <table style="width: 100%; border-collapse: collapse;">
                            <tbody>
                                <tr>
                                    <td style="padding: 0.75rem; border-bottom: 1px solid #e5e7eb;"><strong>Early</strong></td>
                                    <td style="padding: 0.75rem; border-bottom: 1px solid #e5e7eb;">Tachycardia, cool skin, anxiety</td>
                                </tr>
                                <tr>
                                    <td style="padding: 0.75rem; border-bottom: 1px solid #e5e7eb;"><strong>Progressive</strong></td>
                                    <td style="padding: 0.75rem; border-bottom: 1px solid #e5e7eb;">MAP fall, oliguria, altered mentation</td>
                                </tr>
                                <tr>
                                    <td style="padding: 0.75rem;"><strong>Late</strong></td>
                                    <td style="padding: 0.75rem;">Severe hypotension, rising lactate, multiorgan failure</td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
                <div class="highlight-box success mt-6">
                    <h4 style="font-weight: 700; margin-bottom: 0.5rem;">
                        <i class="fas fa-gem"></i>Clinical Pearl
                    </h4>
                    <p style="margin: 0;">A monitor should trigger bedside reassessment, not replace it. If the trend looks
                        worse, touch the patient and reassess perfusion immediately.</p>
                </div>
                <div class="nav-buttons">
                    <button class="btn btn-secondary" data-on-click="prevSlide()"><i class="fas fa-arrow-left"></i>Previous
                    </button><button class="btn btn-primary" data-on-click="nextSlide()">Next
                        <i class="fas fa-arrow-right"></i></button>
                </div>
            </div>
        </div>
    </div>
    <div class="slide" id="slide21">
        <div class="container">
            <div class="header">
                <h1><i class="fas fa-sliders-h"></i>Artifact Recognition</h1>
                <p>Troubleshooting Before You Overtreat</p>
            </div>
            <div class="content">
                <h2 class="section-title">Fix the Signal Before Acting on It</h2>
                <p class="mb-6" style="font-size: 1.05rem; color: var(--gray-700); line-height: 1.8;">
                    Motion artifact, poor perfusion, loose leads, damped arterial lines, and obstructed capnography
                    sampling can create alarming numbers that are not true physiology. The safest monitoring workflow is a
                    verification checklist: assess the patient, inspect the waveform, inspect the hardware, then repeat the
                    value before escalating treatment.
                </p>
                <div class="grid-3">
                    <div class="card">
                        <h3 class="mon-card-title"><i class="fas fa-heartbeat" style="color: var(--primary);"></i>ECG</h3>
                        <p>Loose leads and tremor can mimic tachyarrhythmia.</p>
                    </div>
                    <div class="card">
                        <h3 class="mon-card-title-secondary"><i class="fas fa-lungs" style="color: var(--secondary);"></i>SpO2</h3>
                        <p>Poor perfusion or motion can falsely lower saturation.</p>
                    </div>
                    <div class="card">
                        <h3 class="mon-card-title-accent"><i class="fas fa-wind" style="color: var(--accent);"></i>EtCO2</h3>
                        <p>Disconnections, secretions, and low flow distort the waveform.</p>
                    </div>
                </div>
                <div class="highlight-box mt-6">
                    <h4 style="font-weight: 700; margin-bottom: 0.5rem;">
                        <i class="fas fa-diagram-project" style="color: var(--warning);"></i>Troubleshooting Algorithm
                    </h4>
                    <p style="margin: 0;">Unexpected value -> check patient -> inspect waveform quality -> inspect device and
                        tubing/leads -> repeat measurement -> compare with another modality if uncertainty remains.</p>
                </div>
                <div class="nav-buttons">
                    <button class="btn btn-secondary" data-on-click="prevSlide()"><i class="fas fa-arrow-left"></i>Previous
                    </button><button class="btn btn-primary" data-on-click="nextSlide()">Next
                        <i class="fas fa-arrow-right"></i></button>
                </div>
            </div>
        </div>
    </div>
    <div class="slide" id="slide22">
        <div class="container">
            <div class="header">
                <h1><i class="fas fa-triangle-exclamation"></i>Escalation Triggers</h1>
                <p>When Monitoring Changes Need Immediate Action</p>
            </div>
            <div class="content">
                <h2 class="section-title">Rapid Response Decision Points</h2>
                <div class="grid-2">
                    <div class="card">
                        <h3 class="mon-card-title">
                            <i class="fas fa-bell" style="color: var(--primary);"></i>Call for Help When
                        </h3>
                        <ul class="space-y-3" style="list-style: none; padding: 0;">
                            <li>• SpO2 falls despite oxygen escalation</li>
                            <li>• MAP remains low after initial resuscitation</li>
                            <li>• New dysrhythmia causes symptoms or poor perfusion</li>
                            <li>• EtCO2 suddenly drops in an intubated patient</li>
                        </ul>
                    </div>
                    <div class="card">
                        <h3 class="mon-card-title-secondary">
                            <i class="fas fa-clipboard-check" style="color: var(--secondary);"></i>Immediate Actions
                        </h3>
                        <ul class="space-y-3" style="list-style: none; padding: 0;">
                            <li>• Go to bedside and reassess ABCs</li>
                            <li>• Verify equipment and waveform quality</li>
                            <li>• Repeat vitals and glucose if relevant</li>
                            <li>• Communicate the change using a concise update</li>
                        </ul>
                    </div>
                </div>
                <div class="highlight-box success mt-6">
                    <h4 style="font-weight: 700; margin-bottom: 0.5rem;">
                        <i class="fas fa-star"></i>Key Point
                    </h4>
                    <p style="margin: 0;">Good monitoring is not passive observation. The best clinicians link numbers to
                        actions, actions to reassessment, and reassessment to escalation when the patient is deteriorating.</p>
                </div>
                <div class="nav-buttons">
                    <button class="btn btn-secondary" data-on-click="prevSlide()"><i class="fas fa-arrow-left"></i>Previous
                    </button><button class="btn btn-primary" data-on-click="nextSlide()">Next
                        <i class="fas fa-arrow-right"></i></button>
                </div>
            </div>
        </div>
    </div>
    <!--=====================================================SLIDE
                                                                            23:
                                                                            SUMMARY=====================================================-->
    <div class="slide" id="slide23">
        <div class="container">
            <div class="header">
                <h1><i class="fas fa-clipboard-list"></i>Course
                    Summary
                </h1>
                <p>Key
                    Takeaways
                </p>
            </div>
            <div class="content">
                <div class="grid-2">
                    <div class="card" style="border-left: 4px solid var(--success);">
                        <h3 class="mon-card-title-success">
                            <i class="fas fa-check-double"></i>Core
                            Concepts
                        </h3>
                        <ul class="space-y-3" style="list-style: none; padding: 0;">
                            <li>•
                                Vital
                                signs
                                monitoring
                                and
                                interpretation
                            </li>
                            <li>•
                                Cardiac
                                rhythm
                                recognition
                            </li>
                            <li>•
                                Invasive
                                pressure
                                monitoring
                            </li>
                            <li>•
                                Neurological
                                assessment
                            </li>
                        </ul>
                    </div>
                    <div class="card" style="border-left: 4px solid var(--primary);">
                        <h3 class="mon-card-title">
                            <i class="fas fa-gem"></i>Clinical
                            Pearls
                        </h3>
                        <ul class="space-y-3" style="list-style: none; padding: 0;">
                            <li>💎
                                "Monitor
                                the
                                monitor"
                                -
                                verify
                                equipment
                                function
                            </li>
                            <li>💎
                                Early
                                detection
                                prevents
                                deterioration
                            </li>
                            <li>💎
                                Trends
                                are
                                more
                                important
                                than
                                single
                                values
                            </li>
                            <li>💎
                                Always
                                correlate
                                with
                                clinical
                                picture
                            </li>
                        </ul>
                    </div>
                </div>
                <div class="highlight-box success mt-6">
                    <h4 style="font-weight: 700; margin-bottom: 0.5rem;">
                        <i class="fas fa-trophy"></i>Ready
                        for
                        the
                        Quiz
                        !
                    </h4>
                    <p style="margin: 0;">
                        You've
                        completed
                        the
                        learning
                        content.
                        Test
                        your
                        knowledge
                        with
                        5
                        quick
                        questions.
                    </p>
                </div>
                <div class="nav-buttons">
                    <button class="btn btn-secondary" data-on-click="prevSlide()"><i class="fas fa-arrow-left"></i>Previous
                    </button><button class="btn btn-success" data-on-click="nextSlide()"><i
                            class="fas fa-question-circle"></i>Start
                        Quiz
                    </button>
                </div>
            </div>
        </div>
    </div>
    <!--=====================================================SLIDES
                                                                                21-25: QUIZ
                                                                                QUESTIONS=====================================================--><?php
                                                                                $quizTitles = ['Question 1 of 5', 'Question 2 of 5', 'Question 3 of 5', 'Question 4 of 5', 'Final Question'];
                                                                                for ($q = 1; $q <= 5; $q++):
                                                                                    $slideNum = 23 + $q;
                                                                                    ?>
        <div class="slide" id="slide<?php echo $slideNum; ?>">
            <div class="container">
                <div class="header">
                    <h1><i class="fas fa-question-circle"></i><?php echo $quizTitles[$q - 1]; ?>
                    </h1>
                    <p>Test
                        Your
                        Knowledge
                    </p>
                </div>
                <div class="content">
                    <h2 class="section-title">
                        Question
                        <?php echo $q; ?>
                    </h2>
                    <?php if ($q === 1): ?>
                        <p class="mb-6" style="font-size: 1.1rem; color: var(--gray-800); font-weight: 500;">
                            What
                            is
                            the
                            normal
                            range
                            for
                            mean
                            arterial
                            pressure
                            (MAP)
                            in
                            most
                            adult
                            patients?
                        </p>
                        <div id="quiz<?php echo $q; ?>-options">
                            <div class="quiz-option" data-on-click="selectOption(<?php echo $q; ?>, 'A', this)" data-answer="A">
                                <span class="option-letter">A</span><span>50-70
                                    mmHg</span>
                            </div>
                            <div class="quiz-option" data-on-click="selectOption(<?php echo $q; ?>, 'B', this)" data-answer="B">
                                <span class="option-letter">B</span><span>65-110
                                    mmHg</span>
                            </div>
                            <div class="quiz-option" data-on-click="selectOption(<?php echo $q; ?>, 'C', this)" data-answer="C">
                                <span class="option-letter">C</span><span>80-120
                                    mmHg</span>
                            </div>
                            <div class="quiz-option" data-on-click="selectOption(<?php echo $q; ?>, 'D', this)" data-answer="D">
                                <span class="option-letter">D</span><span>90-140
                                    mmHg</span>
                            </div>
                        </div>
                        <div id="quizFeedback<?php echo $q; ?>" class="quiz-feedback mt-4 mb-4" style="display: none;">
                        </div>
                        <div id="quiz<?php echo $q; ?>-explanation" class="quiz-explanation" style="display: none;">
                            <h4><i class="fas fa-info-circle"></i>Explanation
                            </h4>
                            <p>The
                                normal
                                range
                                for
                                MAP
                                is
                                65-110
                                mmHg.
                                MAP
                                below
                                65
                                mmHg
                                indicates
                                inadequate
                                tissue
                                perfusion
                                and
                                requires
                                intervention.
                            </p>
                        </div>
                    <?php elseif ($q === 2): ?>
                        <p class="mb-6" style="font-size: 1.1rem; color: var(--gray-800); font-weight: 500;">
                            Which
                            vital
                            sign
                            change
                            is
                            most
                            concerning
                            in
                            a
                            postoperative
                            patient?
                        </p>
                        <div id="quiz<?php echo $q; ?>-options">
                            <div class="quiz-option" data-on-click="selectOption(<?php echo $q; ?>, 'A', this)" data-answer="A">
                                <span class="option-letter">A</span><span>Increase
                                    in
                                    respiratory
                                    rate
                                    from
                                    12
                                    to
                                    16
                                    breaths/min</span>
                            </div>
                            <div class="quiz-option" data-on-click="selectOption(<?php echo $q; ?>, 'B', this)" data-answer="B">
                                <span class="option-letter">B</span><span>Decrease
                                    in
                                    urine
                                    output
                                    from
                                    80
                                    to
                                    60
                                    mL/hour</span>
                            </div>
                            <div class="quiz-option" data-on-click="selectOption(<?php echo $q; ?>, 'C', this)" data-answer="C">
                                <span class="option-letter">C</span><span>Sudden
                                    drop
                                    in
                                    oxygen
                                    saturation
                                    from
                                    98%
                                    to
                                    95%</span>
                            </div>
                            <div class="quiz-option" data-on-click="selectOption(<?php echo $q; ?>, 'D', this)" data-answer="D">
                                <span class="option-letter">D</span><span>Increase
                                    in
                                    heart
                                    rate
                                    from
                                    70
                                    to
                                    85
                                    bpm</span>
                            </div>
                        </div>
                        <div id="quizFeedback<?php echo $q; ?>" class="quiz-feedback mt-4 mb-4" style="display: none;">
                        </div>
                        <div id="quiz<?php echo $q; ?>-explanation" class="quiz-explanation" style="display: none;">
                            <h4><i class="fas fa-info-circle"></i>Explanation
                            </h4>
                            <p>Sudden
                                oxygen
                                desaturation
                                is
                                concerning
                                as
                                it
                                may
                                indicate
                                respiratory
                                compromise,
                                airway
                                issues,
                                or
                                other
                                serious
                                problems
                                requiring
                                immediate
                                attention.
                            </p>
                        </div>
                    <?php elseif ($q === 3): ?>
                        <p class="mb-6" style="font-size: 1.1rem; color: var(--gray-800); font-weight: 500;">
                            What
                            does
                            pulsus
                            paradoxus
                            indicate
                            on
                            an
                            arterial
                            line
                            waveform?
                        </p>
                        <div id="quiz<?php echo $q; ?>-options">
                            <div class="quiz-option" data-on-click="selectOption(<?php echo $q; ?>, 'A', this)" data-answer="A">
                                <span class="option-letter">A</span><span>Aortic
                                    regurgitation</span>
                            </div>
                            <div class="quiz-option" data-on-click="selectOption(<?php echo $q; ?>, 'B', this)" data-answer="B">
                                <span class="option-letter">B</span><span>Cardiac
                                    tamponade</span>
                            </div>
                            <div class="quiz-option" data-on-click="selectOption(<?php echo $q; ?>, 'C', this)" data-answer="C">
                                <span class="option-letter">C</span><span>Hypovolemic
                                    shock</span>
                            </div>
                            <div class="quiz-option" data-on-click="selectOption(<?php echo $q; ?>, 'D', this)" data-answer="D">
                                <span class="option-letter">D</span><span>Myocardial
                                    infarction</span>
                            </div>
                        </div>
                        <div id="quizFeedback<?php echo $q; ?>" class="quiz-feedback mt-4 mb-4" style="display: none;">
                        </div>
                        <div id="quiz<?php echo $q; ?>-explanation" class="quiz-explanation" style="display: none;">
                            <h4><i class="fas fa-info-circle"></i>Explanation
                            </h4>
                            <p>Pulsus
                                paradoxus
                                (inspiratory
                                drop
                                in
                                systolic
                                BP
                                >
                                10
                                mmHg)
                                is
                                classically
                                associated
                                with
                                cardiac
                                tamponade
                                but
                                can
                                also
                                be
                                seen
                                in
                                severe
                                asthma,
                                COPD
                                exacerbation,
                                or
                                pericardial
                                effusion.
                            </p>
                        </div>
                    <?php elseif ($q === 4): ?>
                        <p class="mb-6" style="font-size: 1.1rem; color: var(--gray-800); font-weight: 500;">
                            What
                            is
                            the
                            most
                            common
                            cause
                            of
                            inaccurate
                            non-invasive
                            blood
                            pressure
                            readings?
                        </p>
                        <div id="quiz<?php echo $q; ?>-options">
                            <div class="quiz-option" data-on-click="selectOption(<?php echo $q; ?>, 'A', this)" data-answer="A">
                                <span class="option-letter">A</span><span>Cuff
                                    too
                                    small
                                    for
                                    arm
                                    circumference</span>
                            </div>
                            <div class="quiz-option" data-on-click="selectOption(<?php echo $q; ?>, 'B', this)" data-answer="B">
                                <span class="option-letter">B</span><span>Patient
                                    movement
                                    during
                                    measurement</span>
                            </div>
                            <div class="quiz-option" data-on-click="selectOption(<?php echo $q; ?>, 'C', this)" data-answer="C">
                                <span class="option-letter">C</span><span>Irregular
                                    heart
                                    rhythm</span>
                            </div>
                            <div class="quiz-option" data-on-click="selectOption(<?php echo $q; ?>, 'D', this)" data-answer="D">
                                <span class="option-letter">D</span><span>All
                                    of
                                    the
                                    above</span>
                            </div>
                        </div>
                        <div id="quizFeedback<?php echo $q; ?>" class="quiz-feedback mt-4 mb-4" style="display: none;">
                        </div>
                        <div id="quiz<?php echo $q; ?>-explanation" class="quiz-explanation" style="display: none;">
                            <h4><i class="fas fa-info-circle"></i>Explanation
                            </h4>
                            <p>All
                                of
                                these
                                factors
                                can
                                cause
                                inaccurate
                                NIBP
                                readings.
                                Proper
                                cuff
                                size
                                is
                                critical
                                (bladder
                                should
                                encircle
                                80%
                                of
                                arm),
                                patient
                                should
                                be
                                still,
                                and
                                irregular
                                rhythms
                                can
                                affect
                                oscillometric
                                measurements.
                            </p>
                        </div>
                    <?php else: ?>
                        <p class="mb-6" style="font-size: 1.1rem; color: var(--gray-800); font-weight: 500;">
                            Which
                            monitoring
                            parameter
                            is
                            most
                            useful
                            for
                            detecting
                            early
                            sepsis?
                        </p>
                        <div id="quiz<?php echo $q; ?>-options">
                            <div class="quiz-option" data-on-click="selectOption(<?php echo $q; ?>, 'A', this)" data-answer="A">
                                <span class="option-letter">A</span><span>Heart
                                    rate
                                    variability</span>
                            </div>
                            <div class="quiz-option" data-on-click="selectOption(<?php echo $q; ?>, 'B', this)" data-answer="B">
                                <span class="option-letter">B</span><span>Lactate
                                    level</span>
                            </div>
                            <div class="quiz-option" data-on-click="selectOption(<?php echo $q; ?>, 'C', this)" data-answer="C">
                                <span class="option-letter">C</span><span>Temperature
                                    trend</span>
                            </div>
                            <div class="quiz-option" data-on-click="selectOption(<?php echo $q; ?>, 'D', this)" data-answer="D">
                                <span class="option-letter">D</span><span>All
                                    vital
                                    sign
                                    trends
                                    together</span>
                            </div>
                        </div>
                        <div id="quizFeedback<?php echo $q; ?>" class="quiz-feedback mt-4 mb-4" style="display: none;">
                        </div>
                        <div id="quiz<?php echo $q; ?>-explanation" class="quiz-explanation" style="display: none;">
                            <h4><i class="fas fa-info-circle"></i>Explanation
                            </h4>
                            <p>While
                                lactate
                                is
                                a
                                good
                                marker
                                for
                                tissue
                                hypoperfusion
                                in
                                sepsis,
                                the
                                combination
                                of
                                all
                                vital
                                sign
                                trends
                                provides
                                the
                                most
                                comprehensive
                                early
                                warning.
                                Subtle
                                changes
                                in
                                multiple
                                parameters
                                often
                                precede
                                obvious
                                deterioration.
                            </p>
                        </div>
                    <?php endif; ?>
                    <div class="nav-buttons">
                        <button class="btn btn-secondary" data-on-click="prevSlide()"><i class="fas fa-arrow-left"></i>Previous
                        </button><?php if ($q < 5): ?><button class="btn btn-primary" data-on-click="nextSlide()">Next
                                Question
                                <i class="fas fa-arrow-right"></i></button><?php else: ?><button class="btn btn-primary"
                                data-on-click="nextSlide()">View
                                Summary
                                <i class="fas fa-arrow-right"></i></button><?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
    <?php endfor; ?>
    <!-- Complete Button -->
    <!-- Slide 29: Completion -->
    <div class="slide" id="slide29">
        <div class="container">
            <div class="header">
                <h1>Course
                    Completed
                    !
                </h1>
                <p>Patient
                    Monitoring
                    &
                    Assessment
                    -
                    References
                    &
                    Final
                    Assessment
                </p>
            </div>
            <div class="content">
                <h2 class="section-title">
                    Key
                    Guidelines
                    and
                    Studies
                </h2>
                <div class="grid grid-cols-2 gap-6 mb-8">
                    <div class="bg-blue-50 p-4 rounded-lg">
                        <h4 class="font-bold text-blue-800">
                            Monitoring
                            Standards
                        </h4>
                        <ul class="space-y-1 text-sm">
                            <li>•
                                Continuous
                                ECG
                                Standards
                                (AHA)
                            </li>
                            <li>•
                                Capnography
                                indications
                                (ASA)
                            </li>
                            <li>•
                                Invasive
                                BP
                                management
                            </li>
                        </ul>
                    </div>
                    <div class="bg-green-50 p-4 rounded-lg">
                        <h4 class="font-bold text-green-800">
                            Alarm
                            Management
                            (SCCM)
                        </h4>
                        <ul class="space-y-1 text-sm">
                            <li>•
                                Individualize
                                alarm
                                limits
                            </li>
                            <li>•
                                Skin
                                preparation
                                &
                                electrode
                                care
                            </li>
                            <li>•
                                Strategies
                                to
                                reduce
                                alarm
                                fatigue
                            </li>
                        </ul>
                    </div>
                </div>
                <div class="text-center">
                    <div class="bg-green-50 p-8 rounded-lg mb-6">
                        <i class="fas fa-trophy text-6xl text-green-600 mb-4"></i>
                        <h2 class="text-2xl font-bold text-green-800 mb-2">
                            Congratulations
                            !
                        </h2>
                        <p class="text-lg text-green-700">
                            You
                            have
                            successfully
                            completed
                            the
                            Patient
                            Monitoring
                            &
                            Assessment
                            course.
                        </p>
                    </div>
                    <button class="btn" data-on-click="handleCourseCompletion()">Complete
                        Course</button>
                </div>
                <div class="text-center mt-8 text-sm text-gray-500">
                    <p>This
                        course
                        is
                        based
                        on
                        current
                        evidence-based
                        guidelines
                        and
                        best
                        practices
                        in
                        emergency
                        medicine.
                    </p>
                </div>
                <div class="nav-buttons">
                    <button class="btn btn-secondary" data-on-click="prevSlide()"><i
                            class="fas fa-arrow-left"></i>Previous</button><button class="btn"
                        data-on-click="showSlide(1)">Restart
                        Course
                        <i class="fas fa-redo"></i></button>
                </div>
            </div>
        </div>
    </div>
    <!-- Author Box -->
</body>

</html>
