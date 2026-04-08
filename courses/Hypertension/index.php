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
// COURSE CONFIGURATION
// =====================================================
$courseTitle = 'Hypertension';
$courseSubtitle = 'The Silent Killer: Diagnosis & Management';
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
           THEME CONFIGURATION
           ===================================================== */
        :root {
            --primary: #dc2626;
            /* Red for BP */
            --primary-dark: #b91c1c;
            --primary-light: #f87171;
            --primary-glow: rgba(220, 38, 38, 0.5);
            --secondary: #3b82f6;
            /* Blue contrast */
            --secondary-dark: #2563eb;
            --accent: #7c3aed;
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
            background: linear-gradient(135deg, #fef2f2 0%, #fff1f2 50%, #f0fdf4 100%);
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
            background: linear-gradient(120deg, #dc2626 0%, #2563eb 50%, #7c3aed 100%);
            background-size: 300% 300%;
            animation: gradientShift 6s ease infinite;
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
            font-size: 1.15rem;
            /* Increased readability */
        }

        .content p {
            margin-bottom: 1rem;
            line-height: 1.6;
        }

        .content li {
            margin-bottom: 0.5rem;
            line-height: 1.6;
        }

        /* Override Tailwind utilities for better readability */
        .slide .text-sm {
            font-size: 1rem;
        }

        .slide .text-xs {
            font-size: 0.875rem;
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

        /* Primary Button */
        .btn-primary {
            background: linear-gradient(135deg, var(--primary) 0%, var(--primary-dark) 100%);
            color: white;
            box-shadow: 0 4px 15px var(--primary-glow), 0 1px 3px rgba(0, 0, 0, 0.1);
        }

        .btn-primary:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 25px var(--primary-glow), 0 4px 10px rgba(0, 0, 0, 0.15);
        }

        /* Secondary Button */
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
           PROGRESS BAR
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
            background: linear-gradient(90deg, #ef4444, #3b82f6, #8b5cf6, #ef4444);
            background-size: 300% 100%;
            animation: progressGlow 3s linear infinite;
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
            background: rgba(255, 255, 255, 0.8);
            backdrop-filter: blur(10px);
            -webkit-backdrop-filter: blur(10px);
            border-radius: 20px;
            padding: 1.75rem;
            border: 1px solid rgba(255, 255, 255, 0.6);
            box-shadow: 0 10px 30px -10px rgba(0, 0, 0, 0.05);
            transition: all 0.3s ease;
        }

        .card:hover {
            transform: translateY(-4px);
            box-shadow: 0 20px 40px -15px rgba(0, 0, 0, 0.1);
            border-color: var(--primary-light);
        }

        .icon-card {
            background: rgba(255, 255, 255, 0.9);
            backdrop-filter: blur(10px);
            border-radius: 20px;
            padding: 2rem;
            text-align: center;
            border: 1px solid rgba(255, 255, 255, 0.6);
            cursor: pointer;
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            box-shadow: 0 10px 25px -5px rgba(0, 0, 0, 0.05);
        }

        .icon-card:hover {
            transform: translateY(-8px) scale(1.02);
            box-shadow: 0 20px 40px -10px var(--primary-glow), 0 0 0 1px var(--primary-light);
            background: white;
            border-color: transparent;
        }

        .icon-card i {
            font-size: 2.5rem;
            margin-bottom: 1rem;
            background: linear-gradient(135deg, var(--primary), var(--secondary));
            -webkit-background-clip: text;
            background-clip: text;
            -webkit-text-fill-color: transparent;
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
           QUIZ STYLES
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

        .quiz-option.correct {
            background: linear-gradient(135deg, #d1fae5 0%, #a7f3d0 100%);
            border-color: #10b981;
            color: #065f46;
        }

        .quiz-option.correct .option-letter {
            background: #10b981;
            color: white;
        }

        .quiz-option.incorrect {
            background: linear-gradient(135deg, #fee2e2 0%, #fecaca 100%);
            border-color: #ef4444;
            color: #991b1b;
        }

        .quiz-option.incorrect .option-letter {
            background: #ef4444;
            color: white;
        }

        .quiz-option.disabled {
            pointer-events: none;
            opacity: 0.7;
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

        .quiz-explanation {
            display: none;
            margin-top: 1.5rem;
            padding: 1.25rem;
            background: linear-gradient(135deg, #eff6ff 0%, #f0f9ff 100%);
            border-radius: 12px;
            border-left: 4px solid var(--primary);
            animation: fadeIn 0.5s ease;
        }

        /* =====================================================
           FIXED NAVIGATION BUTTONS (ABDOMINAL PAIN STYLE)
           ===================================================== */
        /* FIXED NAVIGATION BUTTONS (STANDARDIZED) */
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

        .complete-btn i {
            font-size: 0.9rem;
            transition: transform 0.3s ease;
        }

        .complete-btn:hover i {
            transform: scale(1.2) rotate(5deg);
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
                transform: scale(1);
            }

            50% {
                transform: scale(1.05);
            }
        }

        .pulse {
            animation: pulse 2s infinite ease-in-out;
        }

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

            .slide {
                padding: 1rem 0.75rem 5rem;
            }

            .header h1 {
                font-size: 1.75rem;
            }

            .grid-2,
            .grid-3 {
                grid-template-columns: 1fr;
            }

            /* No navigation position override needed as we use standard fixed positions */
        }

        .grid-2 {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
            gap: 1.5rem;
        }

        .grid-3 {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 1.5rem;
        }

        /* =====================================================
           DARK MODE STYLES
           ===================================================== */
        /* Apply dark mode to html element for instant effect */
        html.dark-mode {
            background: linear-gradient(135deg, #0f172a 0%, #1e293b 100%);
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
        .dark-mode .icon-card {
            background: linear-gradient(135deg, #334155, #1e293b) !important;
            border-color: #475569 !important;
            color: #f8fafc !important;
        }

        .dark-mode .header {
            background: linear-gradient(120deg, #991b1b 0%, #1e40af 50%, #5b21b6 100%);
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

        .dark-mode .section-title {
            color: #f87171 !important;
        }

        .dark-mode .highlight-box {
            background: linear-gradient(135deg, #334155, #1e293b) !important;
            border-left-color: #f87171 !important;
            color: #f8fafc !important;
        }

        .dark-mode .highlight-box.warning {
            background: linear-gradient(135deg, #334155, #1e293b) !important;
            border-left-color: #f59e0b !important;
        }

        .dark-mode .highlight-box.success {
            background: linear-gradient(135deg, #334155, #1e293b) !important;
            border-left-color: #10b981 !important;
        }

        .dark-mode .highlight-box.danger {
            background: linear-gradient(135deg, #334155, #1e293b) !important;
            border-left-color: #ef4444 !important;
        }

        .dark-mode .quiz-option {
            background: linear-gradient(135deg, #334155, #1e293b) !important;
            border-color: #475569 !important;
            color: #f8fafc !important;
        }

        .dark-mode .quiz-option:hover:not(.disabled) {
            background: linear-gradient(135deg, #475569, #334155) !important;
            border-color: #f87171;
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

        .dark-mode .quiz-option .option-letter {
            background: #475569;
            color: #f8fafc;
        }

        .dark-mode .quiz-explanation {
            background: #334155 !important;
            color: #f8fafc !important;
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

        .dark-mode .btn-secondary {
            background: #334155;
            color: #f8fafc;
            border-color: #475569;
        }

        .dark-mode .btn-secondary:hover {
            background: #475569;
            color: #f8fafc;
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

        .theme-toggle-btn:hover {
            transform: scale(1.1);
        }
    </style>

    <!-- Instant theme application to prevent flash of light content -->
    <script nonce="<?php echo $cspNonce; ?>">
        (function () {
            if (localStorage.getItem('theme') === 'dark') {
                document.documentElement.classList.add('dark-mode');
            }
        })();
    </script>

    <link rel="stylesheet" href="../../css/style.css">
    <link rel="stylesheet" href="../../css/course_style.css">

    <script nonce="<?php echo $cspNonce; ?>" src="../../assets/course_event_runtime.js?v=2" defer></script>
</head>

<body data-on-contextmenu="return false;">
    <!-- Progress Bar -->
    <div class="progress-bar">
        <div class="progress-fill" id="progress-fill"></div>
    </div>

    <!-- Slide 1: Hero -->
    <div class="slide active" id="slide1">
        <div class="container">
            <div class="header">
                <h1><i class="fas fa-heartbeat pulse"></i> Hypertension</h1>
                <p>The "Silent Killer": A Comprehensive Guide</p>
            </div>
            <div class="content">
                <h2 class="section-title">Course Overview</h2>
                <div class="highlight-box">
                    <p class="mb-4"><strong>Did you know?</strong> Hypertension affects over 1 billion people worldwide
                        and is the leading preventable cause of premature death.</p>
                </div>
                <div class="grid-2 mt-6">
                    <div class="icon-card">
                        <i class="fas fa-search-dollar"></i>
                        <h3>Diagnosis</h3>
                        <p>Proper measurement & criteria</p>
                    </div>
                    <div class="icon-card">
                        <i class="fas fa-pills"></i>
                        <h3>Management</h3>
                        <p>Lifestyle & Pharmacotherapy</p>
                    </div>
                </div>
                <div class="nav-buttons">
                    <div></div>
                    <button class="btn btn-primary" data-on-click="nextSlide()">Start Learning <i
                            class="fas fa-arrow-right"></i></button>
                </div>
            </div>
        </div>
    </div>

    <!-- Slide 2: Objectives -->
    <div class="slide" id="slide2">
        <div class="container">
            <div class="header">
                <h1><i class="fas fa-bullseye"></i> Learning Objectives</h1>
                <p>By the end of this course, you will be able to:</p>
            </div>
            <div class="content">
                <div class="grid-2">
                    <div class="card">
                        <h3 class="font-bold text-blue-600 mb-2">Diagnosis & Evaluation</h3>
                        <ul class="space-y-3">
                            <li class="flex items-center gap-3"><i
                                    class="fas fa-book-medical text-blue-500"></i><span>Define hypertension stages
                                    according to ACC/AHA guidelines.</span></li>
                            <li class="flex items-center gap-3"><i
                                    class="fas fa-stethoscope text-blue-500"></i><span>Perform correct blood pressure
                                    measurement.</span></li>
                            <li class="flex items-center gap-3"><i
                                    class="fas fa-search text-blue-500"></i><span>Identify secondary causes of
                                    hypertension ("REASON").</span></li>
                        </ul>
                    </div>
                    <div class="card">
                        <h3 class="font-bold text-green-600 mb-2">Management</h3>
                        <ul class="space-y-3">
                            <li class="flex items-center gap-3"><i
                                    class="fas fa-check-circle text-green-500"></i><span>Select appropriate first-line
                                    pharmacotherapy.</span></li>
                            <li class="flex items-center gap-3"><i
                                    class="fas fa-exclamation-triangle text-green-500"></i><span>Differentiate
                                    asymptomatic markedly elevated BP from hypertensive emergency.</span></li>
                            <li class="flex items-center gap-3"><i
                                    class="fas fa-hospital text-green-500"></i><span>Manage hypertensive emergencies and
                                    acute target-organ injury.</span></li>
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

    <!-- Slide 3: Definition (ACC/AHA 2017 office categories) -->
    <div class="slide" id="slide3">
        <div class="container">
            <div class="header">
                <h1><i class="fas fa-ruler"></i> Definition & Staging</h1>
                <p>Office BP Categories: ACC/AHA 2017 Framework</p>
            </div>
            <div class="content">
                <div class="card mb-6">
                    <table style="width: 100%; border-collapse: collapse;">
                        <thead>
                            <tr style="background: var(--gray-100); border-bottom: 2px solid var(--gray-200);">
                                <th style="padding: 12px; text-align: left;">Category</th>
                                <th style="padding: 12px; text-align: left;">Systolic (mmHg)</th>
                                <th style="padding: 12px; text-align: left;">Diastolic (mmHg)</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr style="border-bottom: 1px solid var(--gray-200);">
                                <td style="padding: 12px; color: var(--success);"><strong>Normal</strong></td>
                                <td style="padding: 12px;">
                                    &lt; 120</td>
                                <td style="padding: 12px;">and &lt; 80</td>
                            </tr>
                            <tr style="border-bottom: 1px solid var(--gray-200);">
                                <td style="padding: 12px; color: var(--warning);"><strong>Elevated</strong></td>
                                <td style="padding: 12px;">120 - 129</td>
                                <td style="padding: 12px;">and &lt; 80</td>
                            </tr>
                            <tr style="border-bottom: 1px solid var(--gray-200);">
                                <td style="padding: 12px; color: var(--primary);"><strong>Stage 1 HTN</strong></td>
                                <td style="padding: 12px;">130 - 139</td>
                                <td style="padding: 12px;">or 80 - 89</td>
                            </tr>
                            <tr>
                                <td style="padding: 12px; color: var(--danger);"><strong>Stage 2 HTN</strong></td>
                                <td style="padding: 12px;">≥ 140</td>
                                <td style="padding: 12px;">or ≥ 90</td>
                            </tr>
                        </tbody>
                    </table>
                </div>
                <div class="highlight-box warning">
                    <p><strong>Note:</strong> Diagnosis should be based on the average of ≥2 proper readings obtained on
                        ≥2 separate occasions.</p>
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

    <!-- Slide 4: Epidemiology -->
    <div class="slide" id="slide4">
        <div class="container">
            <div class="header">
                <h1><i class="fas fa-chart-pie"></i> Epidemiology</h1>
                <p>The Scope of the Problem</p>
            </div>
            <div class="content">
                <div class="grid-2">
                    <div class="card bg-blue-50 border-blue-100">
                        <div class="flex items-center gap-4 mb-2">
                            <div class="p-3 bg-blue-100 rounded-full text-blue-600"><i class="fas fa-users text-xl"></i>
                            </div>
                            <h3 class="font-bold text-gray-800">Prevalence</h3>
                        </div>
                        <p class="text-blue-900">Approximately <strong>46% of US adults</strong> have hypertension.</p>
                        <p class="mt-2 text-sm text-blue-700">Prevalence increases with age, affecting >75% of those
                            aged 75+.</p>
                    </div>
                    <div class="card bg-green-50 border-green-100">
                        <div class="flex items-center gap-4 mb-2">
                            <div class="p-3 bg-green-100 rounded-full text-green-600"><i
                                    class="fas fa-check-double text-xl"></i></div>
                            <h3 class="font-bold text-gray-800">Control Rates</h3>
                        </div>
                        <p class="text-green-900">Only about <strong>1 in 4 adults</strong> (24%) with hypertension have
                            their condition under control.</p>
                    </div>
                </div>
                <h3 class="font-bold mt-6 mb-2">Risk Factors</h3>
                <div class="grid-3">
                    <div class="icon-card" style="padding: 1rem;">
                        <i class="fas fa-weight" style="font-size: 1.5rem;"></i>
                        <p>Obesity</p>
                    </div>
                    <div class="icon-card" style="padding: 1rem;">
                        <i class="fas fa-utensils" style="font-size: 1.5rem;"></i>
                        <p>High Sodium Diet</p>
                    </div>
                    <div class="icon-card" style="padding: 1rem;">
                        <i class="fas fa-running" style="font-size: 1.5rem;"></i>
                        <p>Physical Inactivity</p>
                    </div>
                    <div class="icon-card" style="padding: 1rem;">
                        <i class="fas fa-wine-bottle" style="font-size: 1.5rem;"></i>
                        <p>Alcohol</p>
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

    <!-- Slide 5: Etiology -->
    <div class="slide" id="slide5">
        <div class="container">
            <div class="header">
                <h1><i class="fas fa-dna"></i> Etiology</h1>
                <p>Primary vs. Secondary Hypertension</p>
            </div>
            <div class="content">
                <div class="grid-2">
                    <div class="card" style="border-top: 4px solid var(--primary);">
                        <h3 class="font-bold mb-2">Primary (Essential) HTN</h3>
                        <p class="text-3xl font-bold text-gray-400 mb-2">90-95%</p>
                        <ul class="space-y-3">
                            <li class="flex items-start gap-3"><i
                                    class="fas fa-question-circle mt-1 text-gray-400"></i><span>No identifiable single
                                    cause.</span></li>
                            <li class="flex items-start gap-3"><i
                                    class="fas fa-network-wired mt-1 text-blue-500"></i><span>Complex interaction of
                                    genetics and environment.</span></li>
                            <li class="flex items-start gap-3"><i
                                    class="fas fa-calendar-alt mt-1 text-green-500"></i><span>Onset typically age
                                    30-50.</span></li>
                        </ul>
                    </div>
                    <div class="card" style="border-top: 4px solid var(--secondary);">
                        <h3 class="font-bold mb-2">Secondary HTN</h3>
                        <p class="text-3xl font-bold text-gray-400 mb-2">5-10%</p>
                        <ul class="space-y-3">
                            <li class="flex items-start gap-3"><i
                                    class="fas fa-notes-medical mt-1 text-red-500"></i><span>Due to an underlying
                                    medical condition.</span></li>
                            <li class="flex items-start gap-3"><i class="fas fa-search mt-1 text-yellow-500"></i>
                                <div>
                                    <span class="font-semibold block mb-1">Suspect if:</span>
                                    <ul class="space-y-1 ml-1 text-sm text-gray-600">
                                        <li><i class="fas fa-clock text-xs text-gray-400 mr-1"></i> Onset &lt; 30 or> 50
                                                years.</li>
                                        <li><i class="fas fa-capsules text-xs text-gray-400 mr-1"></i> Resistant HTN (3+
                                            drugs).</li>
                                        <li><i class="fas fa-bolt text-xs text-gray-400 mr-1"></i> Abrupt onset or
                                            severity.</li>
                                    </ul>
                                </div>
                            </li>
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

    <!-- Slide 6: Secondary Causes -->
    <div class="slide" id="slide6">
        <div class="container">
            <div class="header">
                <h1><i class="fas fa-search-plus"></i> Secondary Causes</h1>
                <p>Mnemonic: <strong>REASON</strong></p>
            </div>
            <div class="content">
                <div class="grid-2">
                    <div class="card bg-gradient-to-br from-purple-50 to-pink-50 border-l-4 border-purple-500">
                        <h3 class="text-2xl font-bold text-center mb-4 text-purple-700">REASON Mnemonic</h3>
                        <ul class="space-y-3">
                            <li class="flex items-start gap-3"><span
                                    class="bg-red-500 text-white rounded-full w-8 h-8 flex items-center justify-center font-bold flex-shrink-0">R</span><span
                                    class="text-gray-700"><strong class="text-red-600">Renal</strong> - Renal Artery
                                    Stenosis, CKD, PKD</span></li>
                            <li class="flex items-start gap-3"><span
                                    class="bg-orange-500 text-white rounded-full w-8 h-8 flex items-center justify-center font-bold flex-shrink-0">E</span><span
                                    class="text-gray-700"><strong class="text-orange-600">Endocrine</strong> -
                                    Hyperaldosteronism, Cushing, Pheochromocytoma</span></li>
                            <li class="flex items-start gap-3"><span
                                    class="bg-yellow-500 text-white rounded-full w-8 h-8 flex items-center justify-center font-bold flex-shrink-0">A</span><span
                                    class="text-gray-700"><strong class="text-yellow-600">Aortic</strong>
                                    Coarctation</span></li>
                            <li class="flex items-start gap-3"><span
                                    class="bg-green-500 text-white rounded-full w-8 h-8 flex items-center justify-center font-bold flex-shrink-0">S</span><span
                                    class="text-gray-700"><strong class="text-green-600">Sleep</strong> Apnea (OSA) /
                                    Stress</span></li>
                            <li class="flex items-start gap-3"><span
                                    class="bg-blue-500 text-white rounded-full w-8 h-8 flex items-center justify-center font-bold flex-shrink-0">O</span><span
                                    class="text-gray-700"><strong class="text-blue-600">Obesity</strong> / OCPs</span>
                            </li>
                            <li class="flex items-start gap-3"><span
                                    class="bg-purple-500 text-white rounded-full w-8 h-8 flex items-center justify-center font-bold flex-shrink-0">N</span><span
                                    class="text-gray-700"><strong class="text-purple-600">NSAIDs</strong> / Neuro (ICP)
                                    / Nicotine</span></li>
                        </ul>
                    </div>
                    <div class="highlight-box">
                        <h4 class="font-bold mb-2"><i class="fas fa-exclamation-circle text-red-500"></i> Clinical
                            Pearls</h4>
                        <p class="text-sm"><strong>Primary Aldosteronism:</strong> Most common endocrine cause. Screen
                            with Aldosterone/Renin Ratio.</p>
                        <p class="text-sm mt-2"><strong>Renal Artery Stenosis:</strong> Flash pulmonary edema or
                            worsening renal function after ACEi.</p>
                        <p class="text-sm mt-2"><strong>OSA:</strong> Snoring, daytime sleepiness. Treatment (CPAP) can
                            lower BP.</p>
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

    <!-- Slide 7: Pathophysiology -->
    <div class="slide" id="slide7">
        <div class="container">
            <div class="header">
                <h1><i class="fas fa-cogs"></i> Pathophysiology</h1>
                <p>Mechanisms of Elevated Pressure</p>
            </div>
            <div class="content">
                <p class="mb-4 text-center text-lg"><strong>BP = Cardiac Output × Systemic Vascular Resistance</strong>
                </p>
                <div class="grid-3">
                    <div class="card hover:shadow-lg transition-transform transform hover:-translate-y-1">
                        <div class="bg-blue-100 p-3 rounded-full w-12 h-12 flex items-center justify-center mb-4">
                            <i class="fas fa-tint text-blue-600 text-xl"></i>
                        </div>
                        <h3 class="font-bold text-gray-800 mb-2">RAAS Activation</h3>
                        <p class="text-sm text-gray-600">Renin-Angiotensin-Aldosterone System. Angiotensin II causes
                            vasoconstriction. Aldosterone causes Na+/H2O retention.</p>
                    </div>
                    <div class="card hover:shadow-lg transition-transform transform hover:-translate-y-1">
                        <div class="bg-yellow-100 p-3 rounded-full w-12 h-12 flex items-center justify-center mb-4">
                            <i class="fas fa-bolt text-yellow-600 text-xl"></i>
                        </div>
                        <h3 class="font-bold text-gray-800 mb-2">Sympathetic NS</h3>
                        <p class="text-sm text-gray-600">Overactivity increases heart rate and contractility, and causes
                            vasoconstriction.</p>
                    </div>
                    <div class="card hover:shadow-lg transition-transform transform hover:-translate-y-1">
                        <div class="bg-gray-100 p-3 rounded-full w-12 h-12 flex items-center justify-center mb-4">
                            <i class="fas fa-road text-gray-600 text-xl"></i>
                        </div>
                        <h3 class="font-bold text-gray-800 mb-2">Endothelial Dysfunction</h3>
                        <p class="text-sm text-gray-600">Reduced Nitric Oxide (vasodilator) and increased Endothelin
                            (vasoconstrictor).</p>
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

    <!-- Slide 8: Complications (Heart) -->
    <div class="slide" id="slide8">
        <div class="container">
            <div class="header">
                <h1><i class="fas fa-heart-broken"></i> Complications: Heart</h1>
                <p>Target Organ Damage</p>
            </div>
            <div class="content">
                <div class="grid-2">
                    <div class="card border-l-4 border-indigo-500">
                        <h3 class="font-bold mb-2 text-indigo-700">Left Ventricular Hypertrophy (LVH)</h3>
                        <p class="text-sm text-gray-600">The heart muscle thickens to pump against high resistance.
                            Increases risk of arrhythmias and heart failure.</p>
                    </div>
                    <div class="card border-l-4 border-pink-500">
                        <h3 class="font-bold mb-2 text-pink-700">Heart Failure</h3>
                        <p class="text-sm text-gray-600"><strong class="text-pink-600">HFpEF:</strong> Diastolic
                            dysfunction due to stiff LV.</p>
                        <p class="text-sm text-gray-600 mt-1"><strong class="text-pink-600">HFrEF:</strong> Systolic
                            failure after long-standing strain.</p>
                    </div>
                    <div class="card border-l-4 border-red-500">
                        <h3 class="font-bold mb-2 text-red-700">Coronary Artery Disease</h3>
                        <p class="text-sm text-gray-600">Accelerated atherosclerosis leading to Angina and MI.</p>
                    </div>
                    <div class="card border-l-4 border-red-700 bg-red-50">
                        <h3 class="font-bold mb-2 text-red-800"><i class="fas fa-exclamation-circle"></i> Aortic
                            Dissection</h3>
                        <p class="text-sm text-red-900"><strong>Emergency!</strong> Tearing chest pain caused by
                            shearing force on aortic wall.</p>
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

    <!-- Slide 9: Complications (Brain) -->
    <div class="slide" id="slide9">
        <div class="container">
            <div class="header">
                <h1><i class="fas fa-brain"></i> Complications: Brain</h1>
                <p>Neurological Consequences</p>
            </div>
            <div class="content">
                <div class="grid-2">
                    <div class="card border-l-4 border-red-500">
                        <h3 class="font-bold mb-2 text-red-700">Stroke (CVA)</h3>
                        <ul class="space-y-2">
                            <li class="flex items-start gap-2"><i
                                    class="fas fa-times-circle text-red-500 mt-1"></i><span
                                    class="text-sm"><strong>Ischemic:</strong> Thrombosis/Embolism due to
                                    atherosclerosis.</span></li>
                            <li class="flex items-start gap-2"><i class="fas fa-tint text-red-500 mt-1"></i><span
                                    class="text-sm"><strong>Hemorrhagic:</strong> Rupture of small vessels
                                    (Charcot-Bouchard aneurysms) often in basal ganglia.</span></li>
                        </ul>
                    </div>
                    <div class="card border-l-4 border-gray-500">
                        <h3 class="font-bold mb-2 text-gray-800">Other Effects</h3>
                        <ul class="space-y-2">
                            <li class="flex items-start gap-2"><i class="fas fa-clock text-gray-400 mt-1"></i><span
                                    class="text-sm"><strong>TIA:</strong> Transient Ischemic Attack
                                    (Mini-stroke).</span></li>
                            <li class="flex items-start gap-2"><i class="fas fa-user-clock text-gray-400 mt-1"></i><span
                                    class="text-sm"><strong>Vascular Dementia:</strong> Cognitive decline due to chronic
                                    small vessel disease.</span></li>
                            <li class="flex items-start gap-2"><i class="fas fa-brain text-gray-400 mt-1"></i><span
                                    class="text-sm"><strong>Hypertensive Encephalopathy:</strong> Acute confusion,
                                    headache, seizures due to cerebral edema.</span></li>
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

    <!-- Slide 10: Complications (Kidney & Eye) -->
    <div class="slide" id="slide10">
        <div class="container">
            <div class="header">
                <h1><i class="fas fa-kidneys"></i> Other Target Organs</h1>
                <p>Renal and Retinal Damage</p>
            </div>
            <div class="content">
                <div class="grid-2">
                    <div class="card border-l-4 border-yellow-500">
                        <div class="flex items-center gap-3 mb-2">
                            <div class="p-2 bg-yellow-100 rounded-lg"><i class="fas fa-tint text-yellow-600"></i></div>
                            <h3 class="font-bold text-gray-800">Kidney (Nephropathy)</h3>
                        </div>
                        <p class="mb-2 text-sm font-semibold text-gray-700">Hypertensive Nephrosclerosis:</p>
                        <ul class="space-y-2 text-sm text-gray-600">
                            <li class="flex items-center gap-2"><i class="fas fa-arrow-right text-yellow-400"></i>
                                Glomerular scarring.</li>
                            <li class="flex items-center gap-2"><i class="fas fa-arrow-right text-yellow-400"></i>
                                Leading cause of ESRD (after Diabetes).</li>
                            <li class="flex items-center gap-2"><i class="fas fa-flask text-yellow-400"></i> Signs:
                                Proteinuria, elevated Creatinine.</li>
                        </ul>
                    </div>
                    <div class="card border-l-4 border-blue-500">
                        <div class="flex items-center gap-3 mb-2">
                            <div class="p-2 bg-blue-100 rounded-lg"><i class="fas fa-eye text-blue-600"></i></div>
                            <h3 class="font-bold text-gray-800">Eye (Retinopathy)</h3>
                        </div>
                        <p class="mb-2 text-sm font-semibold text-gray-700">Keith-Wagener-Barker Grading:</p>
                        <ul class="space-y-2 text-sm text-gray-600">
                            <li class="flex items-center gap-2"><span
                                    class="bg-blue-100 text-blue-600 rounded px-2 py-0.5 text-xs font-bold">1</span>
                                Arteriolar narrowing.</li>
                            <li class="flex items-center gap-2"><span
                                    class="bg-blue-100 text-blue-600 rounded px-2 py-0.5 text-xs font-bold">2</span> AV
                                nicking.</li>
                            <li class="flex items-center gap-2"><span
                                    class="bg-blue-100 text-blue-600 rounded px-2 py-0.5 text-xs font-bold">3</span>
                                Hemorrhages & Exudates.</li>
                            <li class="flex items-center gap-2"><span
                                    class="bg-red-100 text-red-600 rounded px-2 py-0.5 text-xs font-bold">4</span>
                                <strong class="text-red-600">Papilledema (Malignant HTN).</strong>
                            </li>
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

    <!-- Slide 11: Diagnosis Technique -->
    <div class="slide" id="slide11">
        <div class="container">
            <div class="header">
                <h1><i class="fas fa-stethoscope"></i> Accurate Measurement</h1>
                <p>Steps for Proper BP Reading</p>
            </div>
            <div class="content">
                <div class="highlight-box">
                    <p>Inaccurate measurement is the most common cause of errors in diagnosis!</p>
                </div>
                <div class="grid-2 gap-4">
                    <div class="card border-l-4 border-green-500 bg-green-50">
                        <div class="flex items-center gap-3 mb-3">
                            <div
                                class="bg-green-500 text-white rounded-full w-10 h-10 flex items-center justify-center">
                                <i class="fas fa-user-clock text-xl"></i>
                            </div>
                            <h3 class="font-bold text-green-800">Preparation</h3>
                        </div>
                        <p class="text-sm text-gray-700">Rest for 5 mins, no caffeine/smoking for 30 mins, empty
                            bladder.</p>
                    </div>
                    <div class="card border-l-4 border-blue-500 bg-blue-50">
                        <div class="flex items-center gap-3 mb-3">
                            <div class="bg-blue-500 text-white rounded-full w-10 h-10 flex items-center justify-center">
                                <i class="fas fa-chair text-xl"></i>
                            </div>
                            <h3 class="font-bold text-blue-800">Position</h3>
                        </div>
                        <p class="text-sm text-gray-700">Seated, back supported, feet flat, legs uncrossed. Arm at heart
                            level.</p>
                    </div>
                    <div class="card border-l-4 border-purple-500 bg-purple-50">
                        <div class="flex items-center gap-3 mb-3">
                            <div
                                class="bg-purple-500 text-white rounded-full w-10 h-10 flex items-center justify-center">
                                <i class="fas fa-ruler text-xl"></i>
                            </div>
                            <h3 class="font-bold text-purple-800">Cuff Size</h3>
                        </div>
                        <p class="text-sm text-gray-700">Bladder length 80% of arm circumference. (Too small = falsely
                            high BP).</p>
                    </div>
                    <div class="card border-l-4 border-orange-500 bg-orange-50">
                        <div class="flex items-center gap-3 mb-3">
                            <div
                                class="bg-orange-500 text-white rounded-full w-10 h-10 flex items-center justify-center">
                                <i class="fas fa-hand-holding-medical text-xl"></i>
                            </div>
                            <h3 class="font-bold text-orange-800">Technique</h3>
                        </div>
                        <p class="text-sm text-gray-700">Measure both arms initially (use higher). Average 2 readings.
                        </p>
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

    <!-- Slide 12: Diagnostic Workup -->
    <div class="slide" id="slide12">
        <div class="container">
            <div class="header">
                <h1><i class="fas fa-clipboard-list"></i> Basic Workup</h1>
                <p>Initial evaluation of newly diagnosed HTN</p>
            </div>
            <div class="content">
                <p class="mb-4">Goal: Identify modifiable risk factors, screen for secondary causes, and assess target
                    organ damage.</p>
                <div class="grid-2">
                    <div class="card border-t-4 border-teal-500">
                        <div class="flex items-center gap-3 mb-3">
                            <div class="bg-teal-100 p-3 rounded-lg"><i class="fas fa-flask text-teal-600 text-2xl"></i>
                            </div>
                            <h3 class="font-bold text-teal-700 text-lg">Laboratory</h3>
                        </div>
                        <ul class="space-y-2 text-sm">
                            <li class="flex items-start gap-2"><i
                                    class="fas fa-vial text-teal-400 mt-1"></i><span><strong
                                        class="text-teal-600">BMP:</strong> Electrolytes (K+), Creatinine,
                                    Glucose</span></li>
                            <li class="flex items-start gap-2"><i
                                    class="fas fa-droplet text-teal-400 mt-1"></i><span><strong
                                        class="text-teal-600">Urinalysis:</strong> Proteinuria, hematuria</span></li>
                            <li class="flex items-start gap-2"><i
                                    class="fas fa-thermometer text-teal-400 mt-1"></i><span><strong
                                        class="text-teal-600">TSH:</strong> Thyroid disease</span></li>
                            <li class="flex items-start gap-2"><i
                                    class="fas fa-chart-line text-teal-400 mt-1"></i><span><strong
                                        class="text-teal-600">Lipid Panel:</strong> CV risk</span></li>
                            <li class="flex items-start gap-2"><i
                                    class="fas fa-microscope text-teal-400 mt-1"></i><span><strong
                                        class="text-teal-600">CBC:</strong> Anemia (CKD)</span></li>
                        </ul>
                    </div>
                    <div class="card border-t-4 border-rose-500">
                        <div class="flex items-center gap-3 mb-3">
                            <div class="bg-rose-100 p-3 rounded-lg"><i
                                    class="fas fa-heartbeat text-rose-600 text-2xl"></i></div>
                            <h3 class="font-bold text-rose-700 text-lg">Cardiac</h3>
                        </div>
                        <ul class="space-y-2 text-sm">
                            <li class="flex items-start gap-2"><i
                                    class="fas fa-wave-square text-rose-400 mt-1"></i><span><strong
                                        class="text-rose-600">ECG:</strong> Screen for LVH, prior MI, arrhythmias</span>
                            </li>
                            <li class="flex items-start gap-2"><i
                                    class="fas fa-calculator text-rose-400 mt-1"></i><span><strong
                                        class="text-rose-600">ASCVD Risk:</strong> Guides statin therapy and BP
                                    goals</span></li>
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

    <!-- Slide 13: Management Principles -->
    <div class="slide" id="slide13">
        <div class="container">
            <div class="header">
                <h1><i class="fas fa-hand-holding-medical"></i> Management Principles</h1>
                <p>When to Treat?</p>
            </div>
            <div class="content">
                <div class="grid-2">
                    <div class="card border-l-4 border-yellow-500 bg-gradient-to-br from-yellow-50 to-amber-50">
                        <div class="flex items-center gap-3 mb-3">
                            <div
                                class="bg-yellow-500 text-white rounded-full w-10 h-10 flex items-center justify-center">
                                <i class="fas fa-arrow-up text-lg"></i>
                            </div>
                            <h3 class="font-bold text-yellow-800">Elevated BP (120-129/&lt;80)</h3>
                        </div>
                        <p class="text-gray-700">Non-pharmacologic therapy (Lifestyle Modification).</p>
                        <p class="text-sm mt-2 text-yellow-600"><i class="fas fa-clock mr-1"></i> Reassess in 3-6
                            months.</p>
                    </div>
                    <div class="card border-l-4 border-orange-500 bg-gradient-to-br from-orange-50 to-red-50">
                        <div class="flex items-center gap-3 mb-3">
                            <div
                                class="bg-orange-500 text-white rounded-full w-10 h-10 flex items-center justify-center">
                                <span class="font-bold">1</span>
                            </div>
                            <h3 class="font-bold text-orange-800">Stage 1 HTN (130-139/80-89)</h3>
                        </div>
                        <p class="text-gray-700 font-semibold">Clinical ASCVD or Risk ≥ 10%?</p>
                        <ul class="mt-2 space-y-1 text-sm">
                            <li class="flex items-center gap-2"><i
                                    class="fas fa-check-circle text-green-500"></i><strong>Yes:</strong> Lifestyle +
                                Medication.</li>
                            <li class="flex items-center gap-2"><i
                                    class="fas fa-times-circle text-red-500"></i><strong>No:</strong> Lifestyle only.
                                Reassess 3-6 mo.</li>
                        </ul>
                    </div>
                    <div class="card border-l-4 border-red-600 bg-gradient-to-br from-red-50 to-rose-50">
                        <div class="flex items-center gap-3 mb-3">
                            <div class="bg-red-600 text-white rounded-full w-10 h-10 flex items-center justify-center">
                                <span class="font-bold">2</span>
                            </div>
                            <h3 class="font-bold text-red-800">Stage 2 HTN (≥140/90)</h3>
                        </div>
                        <p class="text-gray-700">Lifestyle + Medication (Consider 2 drugs of different classes).</p>
                        <p class="text-sm mt-2 text-red-600"><i class="fas fa-clock mr-1"></i> Reassess in 1 month.</p>
                    </div>
                    <div class="card border-l-4 border-green-500 bg-gradient-to-br from-green-50 to-emerald-50">
                        <div class="flex items-center gap-3 mb-3">
                            <div
                                class="bg-green-500 text-white rounded-full w-10 h-10 flex items-center justify-center">
                                <i class="fas fa-bullseye text-lg"></i>
                            </div>
                            <h3 class="font-bold text-green-800">BP Goal</h3>
                        </div>
                        <p class="text-gray-700">Generally <strong class="text-green-600">&lt;130/80 mmHg</strong> for
                            most adults, including those with Diabetes and CKD.</p>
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

    <!-- Slide 14: Lifestyle Modifications -->
    <div class="slide" id="slide14">
        <div class="container">
            <div class="header">
                <h1><i class="fas fa-apple-alt"></i> Lifestyle Modifications</h1>
                <p>First-Line Intervention</p>
            </div>
            <div class="content">
                <div class="grid-2 gap-4">
                    <div class="card border-l-4 border-pink-500 bg-gradient-to-br from-pink-50 to-rose-50">
                        <div class="flex items-center gap-3 mb-3">
                            <div class="bg-pink-500 text-white rounded-full w-12 h-12 flex items-center justify-center">
                                <i class="fas fa-weight text-xl"></i>
                            </div>
                            <div>
                                <h3 class="font-bold text-pink-700">Weight Loss</h3>
                                <p class="text-xs text-pink-600">↓ <strong>5-20 mmHg</strong> / 10kg</p>
                            </div>
                        </div>
                        <p class="text-sm text-gray-700">Achieve ideal body weight</p>
                    </div>
                    <div class="card border-l-4 border-green-500 bg-gradient-to-br from-green-50 to-emerald-50">
                        <div class="flex items-center gap-3 mb-3">
                            <div
                                class="bg-green-500 text-white rounded-full w-12 h-12 flex items-center justify-center">
                                <i class="fas fa-apple-alt text-xl"></i>
                            </div>
                            <div>
                                <h3 class="font-bold text-green-700">DASH Diet</h3>
                                <p class="text-xs text-green-600">↓ <strong>8-14 mmHg</strong></p>
                            </div>
                        </div>
                        <p class="text-sm text-gray-700">Fruits, vegetables, low saturated fat</p>
                    </div>
                    <div class="card border-l-4 border-blue-500 bg-gradient-to-br from-blue-50 to-cyan-50">
                        <div class="flex items-center gap-3 mb-3">
                            <div class="bg-blue-500 text-white rounded-full w-12 h-12 flex items-center justify-center">
                                <i class="fas fa-ban text-xl"></i>
                            </div>
                            <div>
                                <h3 class="font-bold text-blue-700">Sodium Reduction</h3>
                                <p class="text-xs text-blue-600">↓ <strong>2-8 mmHg</strong></p>
                            </div>
                        </div>
                        <p class="text-sm text-gray-700">
                            &lt; 2.4g Sodium/day (Ideal &lt; 1.5g)</p>
                    </div>
                    <div class="card border-l-4 border-orange-500 bg-gradient-to-br from-orange-50 to-amber-50">
                        <div class="flex items-center gap-3 mb-3">
                            <div
                                class="bg-orange-500 text-white rounded-full w-12 h-12 flex items-center justify-center">
                                <i class="fas fa-running text-xl"></i>
                            </div>
                            <div>
                                <h3 class="font-bold text-orange-700">Physical Activity</h3>
                                <p class="text-xs text-orange-600">↓ <strong>4-9 mmHg</strong></p>
                            </div>
                        </div>
                        <p class="text-sm text-gray-700">Aerobic (30min/day most days)</p>
                    </div>
                    <div class="card border-l-4 border-purple-500 bg-gradient-to-br from-purple-50 to-violet-50">
                        <div class="flex items-center gap-3 mb-3">
                            <div
                                class="bg-purple-500 text-white rounded-full w-12 h-12 flex items-center justify-center">
                                <i class="fas fa-wine-bottle text-xl"></i>
                            </div>
                            <div>
                                <h3 class="font-bold text-purple-700">Limit Alcohol</h3>
                                <p class="text-xs text-purple-600">↓ <strong>2-4 mmHg</strong></p>
                            </div>
                        </div>
                        <p class="text-sm text-gray-700">≤ 2 drinks/day (men), ≤ 1 (women)</p>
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

    <!-- Slide 15: Pharmacotherapy Overview -->
    <div class="slide" id="slide15">
        <div class="container">
            <div class="header">
                <h1><i class="fas fa-pills"></i> Pharmacotherapy</h1>
                <p>First-Line Agents</p>
            </div>
            <div class="content">
                <p class="mb-4">Four main classes are recommended as initial therapy for most patients.</p>
                <div class="grid-3">
                    <div class="card hover:shadow-lg transition-shadow border-l-4 border-l-red-500">
                        <div class="flex items-center gap-3 mb-2">
                            <i class="fas fa-tint text-red-500 text-2xl"></i>
                            <h3 class="font-bold text-gray-800">Thiazide Diuretics</h3>
                        </div>
                        <p class="text-sm font-medium text-gray-700">Chlorthalidone, Hydrochlorothiazide</p>
                        <p class="text-xs text-gray-500 mt-2 bg-gray-50 p-2 rounded"><i
                                class="fas fa-microscope mr-1 text-gray-400"></i> Inhibit Na+/Cl- reabsorption in distal
                            tubule.</p>
                    </div>
                    <div class="card hover:shadow-lg transition-shadow border-l-4 border-l-blue-500">
                        <div class="flex items-center gap-3 mb-2">
                            <i class="fas fa-capsules text-blue-500 text-2xl"></i>
                            <h3 class="font-bold text-gray-800">ACE Inhibitors</h3>
                        </div>
                        <p class="text-sm font-medium text-gray-700">Lisinopril, Enalapril ("-prils")</p>
                        <p class="text-xs text-gray-500 mt-2 bg-gray-50 p-2 rounded"><i
                                class="fas fa-ban mr-1 text-gray-400"></i> Block conversion of Ang I to Ang II.</p>
                    </div>
                    <div class="card hover:shadow-lg transition-shadow border-l-4 border-l-purple-500">
                        <div class="flex items-center gap-3 mb-2">
                            <i class="fas fa-tablets text-purple-500 text-2xl"></i>
                            <h3 class="font-bold text-gray-800">ARBs</h3>
                        </div>
                        <p class="text-sm font-medium text-gray-700">Losartan, Valsartan ("-sartans")</p>
                        <p class="text-xs text-gray-500 mt-2 bg-gray-50 p-2 rounded"><i
                                class="fas fa-shield-alt mr-1 text-gray-400"></i> Block Ang II receptors.</p>
                    </div>
                    <div class="card hover:shadow-lg transition-shadow border-l-4 border-l-yellow-500">
                        <div class="flex items-center gap-3 mb-2">
                            <i class="fas fa-bolt text-yellow-500 text-2xl"></i>
                            <h3 class="font-bold text-gray-800">CCBs</h3>
                        </div>
                        <p class="text-sm font-medium text-gray-700">Amlodipine (Dihydropyridine)</p>
                        <p class="text-xs text-gray-500 mt-2 bg-gray-50 p-2 rounded"><i
                                class="fas fa-expand-arrows-alt mr-1 text-gray-400"></i> Vasodilation.</p>
                    </div>
                </div>
                <div class="highlight-box warning">
                    <p><strong>Note:</strong> Beta-blockers are NOT first-line for uncomplicated hypertension anymore,
                        unless there is a compelling indication (e.g., Heart Failure, post-MI).</p>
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

    <!-- Slide 16: Choice of Initial Drug -->
    <div class="slide" id="slide16">
        <div class="container">
            <div class="header">
                <h1><i class="fas fa-user-md"></i> Choosing the Right Drug</h1>
                <p>Patient-Specific Considerations</p>
            </div>
            <div class="content">
                <div class="grid-2">
                    <div class="card border-t-4 border-blue-500">
                        <div class="flex items-center gap-3 mb-3">
                            <div class="bg-blue-100 p-2 rounded-lg"><i class="fas fa-users text-blue-600 text-xl"></i>
                            </div>
                            <h3 class="font-bold text-blue-700">General Population</h3>
                        </div>
                        <p class="text-gray-700">Thiazide, CCB, ACEi, or ARB.</p>
                    </div>
                    <div class="card border-t-4 border-purple-500">
                        <div class="flex items-center gap-3 mb-3">
                            <div class="bg-purple-100 p-2 rounded-lg"><i
                                    class="fas fa-user text-purple-600 text-xl"></i></div>
                            <h3 class="font-bold text-purple-700">Black Population</h3>
                        </div>
                        <p class="text-gray-700"><strong class="text-purple-600">Thiazide or CCB</strong> are more
                            effective initially.</p>
                        <p class="text-sm text-gray-500 mt-1">(Unless CKD is present).</p>
                    </div>
                    <div class="card border-t-4 border-yellow-500">
                        <div class="flex items-center gap-3 mb-3">
                            <div class="bg-yellow-100 p-2 rounded-lg"><i
                                    class="fas fa-kidneys text-yellow-600 text-xl"></i></div>
                            <h3 class="font-bold text-yellow-700">CKD (with Albuminuria)</h3>
                        </div>
                        <p class="text-gray-700"><strong class="text-yellow-600">ACEi or ARB</strong> (Renoprotective).
                        </p>
                        <p class="text-sm text-gray-500 mt-1">Regardless of race or diabetes status.</p>
                    </div>
                    <div class="card border-t-4 border-teal-500">
                        <div class="flex items-center gap-3 mb-3">
                            <div class="bg-teal-100 p-2 rounded-lg"><i class="fas fa-syringe text-teal-600 text-xl"></i>
                            </div>
                            <h3 class="font-bold text-teal-700">Diabetes</h3>
                        </div>
                        <p class="text-gray-700">ACEi/ARB often preferred, especially if albuminuria. Thiazides/CCBs
                            also options.</p>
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

    <!-- Slide 17: Side Effects -->
    <div class="slide" id="slide17">
        <div class="container">
            <div class="header">
                <h1><i class="fas fa-exclamation-triangle"></i> Common Side Effects</h1>
                <p>What to Watch For</p>
            </div>
            <div class="content">
                <div class="grid-2">
                    <div class="card border-l-4 border-blue-500 bg-gradient-to-br from-blue-50 to-indigo-50">
                        <div class="flex items-center gap-3 mb-3">
                            <div class="bg-blue-500 text-white rounded-full w-10 h-10 flex items-center justify-center">
                                <i class="fas fa-capsules"></i>
                            </div>
                            <h3 class="font-bold text-blue-700">ACE Inhibitors</h3>
                        </div>
                        <ul class="space-y-2 text-sm">
                            <li class="flex items-start gap-2"><i
                                    class="fas fa-lungs text-blue-400 mt-1"></i><span><strong>Cough:</strong> Dry,
                                    non-productive. Switch to ARB.</span></li>
                            <li class="flex items-start gap-2"><i
                                    class="fas fa-head-side-virus text-red-500 mt-1"></i><span><strong>Angioedema:</strong>
                                    Life-threatening swelling.</span></li>
                            <li class="flex items-start gap-2"><i
                                    class="fas fa-tint text-purple-400 mt-1"></i><span><strong>Hyperkalemia:</strong>
                                    Monitor K+.</span></li>
                            <li class="flex items-start gap-2"><i
                                    class="fas fa-ban text-red-500 mt-1"></i><span><strong>Contraindicated:</strong>
                                    Pregnancy.</span></li>
                        </ul>
                    </div>
                    <div class="card border-l-4 border-yellow-500 bg-gradient-to-br from-yellow-50 to-amber-50">
                        <div class="flex items-center gap-3 mb-3">
                            <div
                                class="bg-yellow-500 text-white rounded-full w-10 h-10 flex items-center justify-center">
                                <i class="fas fa-bolt"></i>
                            </div>
                            <h3 class="font-bold text-yellow-700">CCBs (Amlodipine)</h3>
                        </div>
                        <ul class="space-y-2 text-sm">
                            <li class="flex items-start gap-2"><i
                                    class="fas fa-shoe-prints text-yellow-500 mt-1"></i><span><strong>Peripheral
                                        Edema:</strong> Dose-related ankle swelling.</span></li>
                            <li class="flex items-start gap-2"><i
                                    class="fas fa-head-side-cough text-yellow-500 mt-1"></i><span>Headache,
                                    flushing.</span></li>
                        </ul>
                    </div>
                    <div class="card border-l-4 border-red-500 bg-gradient-to-br from-red-50 to-rose-50">
                        <div class="flex items-center gap-3 mb-3">
                            <div class="bg-red-500 text-white rounded-full w-10 h-10 flex items-center justify-center">
                                <i class="fas fa-tint"></i>
                            </div>
                            <h3 class="font-bold text-red-700">Thiazides</h3>
                        </div>
                        <ul class="space-y-2 text-sm">
                            <li class="flex items-start gap-2"><i
                                    class="fas fa-arrow-down text-red-400 mt-1"></i><span><strong>Hyponatremia,
                                        Hypokalemia.</strong></span></li>
                            <li class="flex items-start gap-2"><i
                                    class="fas fa-arrow-up text-red-400 mt-1"></i><span>Hyperglycemia, Hyperuricemia
                                    (Gout).</span></li>
                            <li class="flex items-start gap-2"><i
                                    class="fas fa-bone text-red-400 mt-1"></i><span>Hypercalcemia.</span></li>
                        </ul>
                    </div>
                    <div class="card border-l-4 border-gray-500 bg-gradient-to-br from-gray-50 to-slate-100">
                        <div class="flex items-center gap-3 mb-3">
                            <div class="bg-gray-600 text-white rounded-full w-10 h-10 flex items-center justify-center">
                                <i class="fas fa-heartbeat"></i>
                            </div>
                            <h3 class="font-bold text-gray-700">Beta Blockers</h3>
                        </div>
                        <ul class="space-y-2 text-sm">
                            <li class="flex items-start gap-2"><i
                                    class="fas fa-heart text-gray-400 mt-1"></i><span>Bradycardia, Fatigue.</span></li>
                            <li class="flex items-start gap-2"><i
                                    class="fas fa-wind text-gray-400 mt-1"></i><span>Bronchospasm (asthma/COPD).</span>
                            </li>
                            <li class="flex items-start gap-2"><i
                                    class="fas fa-eye-slash text-gray-400 mt-1"></i><span>Masking hypoglycemia
                                    symptoms.</span></li>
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

    <!-- Slide 18: Resistant Hypertension -->
    <div class="slide" id="slide18">
        <div class="container">
            <div class="header">
                <h1><i class="fas fa-shield-alt"></i> Resistant Hypertension</h1>
                <p>Definition & Approach</p>
            </div>
            <div class="content">
                <div class="highlight-box warning">
                    <h4 class="font-bold mb-1">Definition</h4>
                    <p>BP undefined goal despite use of <strong>3 antihypertensive agents</strong> (of different
                        classes, including a diuretic) at optimal doses.</p>
                    <p class="mt-2 text-sm italic">OR: BP controlled but requires ≥4 medications.</p>
                </div>
                <h3 class="font-bold mt-4 mb-2">Approach to Management</h3>
                <ul class="space-y-3">
                    <li class="flex items-center gap-3"><i
                            class="fas fa-pills text-green-500 text-xl"></i><span><strong>Confirm Adherence:</strong> Is
                            patient taking meds?</span></li>
                    <li class="flex items-center gap-3"><i
                            class="fas fa-home text-blue-500 text-xl"></i><span><strong>Rule out White Coat
                                HTN:</strong> Home BP monitoring.</span></li>
                    <li class="flex items-center gap-3"><i
                            class="fas fa-hamburger text-yellow-500 text-xl"></i><span><strong>Lifestyle:</strong> Check
                            salt intake and alcohol.</span></li>
                    <li class="flex items-center gap-3"><i
                            class="fas fa-search-plus text-purple-500 text-xl"></i><span><strong>Screen for Secondary
                                Causes:</strong> "REASON" mnemonic.</span></li>
                    <li class="flex items-center gap-3"><i
                            class="fas fa-ban text-red-500 text-xl"></i><span><strong>Medication Review:</strong>
                            NSAIDs, Steroids, Decongestants?</span></li>
                    <li class="flex items-center gap-3"><i
                            class="fas fa-plus-circle text-indigo-500 text-xl"></i><span><strong>Add
                                Spironolactone:</strong> Often effective as 4th line (Aldosterone antagonist).</span>
                    </li>
                </ul>
                <div class="nav-buttons">
                    <button class="btn btn-secondary" data-on-click="prevSlide()"><i class="fas fa-arrow-left"></i>
                        Previous</button>
                    <button class="btn btn-primary" data-on-click="nextSlide()">Continue <i
                            class="fas fa-arrow-right"></i></button>
                </div>
            </div>
        </div>
    </div>

    <!-- Slide 19: Acute Severe BP Elevation -->
    <div class="slide" id="slide19">
        <div class="container">
            <div class="header">
                <h1><i class="fas fa-ambulance"></i> Acute Severe BP Elevation</h1>
                <p>Assess injury, not just the number</p>
            </div>
            <div class="content">
                <div class="grid-2">
                    <div class="card border-l-4 border-yellow-500 bg-yellow-50">
                        <div class="flex items-center gap-3 mb-2">
                            <i class="fas fa-exclamation-circle text-yellow-600 text-2xl"></i>
                            <h3 class="font-bold text-gray-900">Asymptomatic Markedly Elevated BP</h3>
                        </div>
                        <p class="mb-2 text-yellow-900">Severely elevated BP <strong>WITHOUT</strong> new or worsening
                            acute target-organ injury. The older term <strong>"hypertensive urgency"</strong> is still
                            seen, but the key issue is the absence of acute injury.</p>
                        <p class="text-sm font-bold text-gray-800 mt-3">Management:</p>
                        <ul class="space-y-1 text-sm mt-1 text-gray-700">
                            <li><i class="fas fa-repeat mr-1 text-yellow-600"></i> Recheck BP with proper technique and
                                appropriate cuff size.</li>
                            <li><i class="fas fa-search mr-1 text-yellow-600"></i> Look for pain, anxiety, withdrawal,
                                medication nonadherence, or secondary causes.</li>
                            <li><i class="fas fa-pills mr-1 text-yellow-600"></i> Resume or adjust oral therapy when
                                appropriate.</li>
                            <li><i class="fas fa-home mr-1 text-yellow-600"></i> Arrange close outpatient follow-up and
                                home BP monitoring.</li>
                            <li><i class="fas fa-ban mr-1 text-red-500"></i> <strong>Avoid rapid IV lowering</strong>
                                when there is no acute target-organ injury.</li>
                        </ul>
                    </div>
                    <div class="card border-l-4 border-red-500 bg-red-50">
                        <div class="flex items-center gap-3 mb-2">
                            <i class="fas fa-ambulance text-red-600 text-2xl"></i>
                            <h3 class="font-bold text-gray-900">Hypertensive Emergency</h3>
                        </div>
                        <p class="mb-2 text-red-900">Severe BP elevation <strong>WITH</strong> new or worsening acute
                            target-organ injury (for example stroke, acute coronary syndrome, acute heart failure,
                            encephalopathy, AKI, retinal injury, or aortic syndromes).</p>
                        <p class="text-sm font-bold text-gray-800 mt-3">Management:</p>
                        <ul class="space-y-1 text-sm mt-1 text-gray-700">
                            <li><i class="fas fa-hospital-alt mr-1 text-red-600"></i> Treat in a closely monitored
                                setting, often ICU-level.</li>
                            <li><i class="fas fa-syringe mr-1 text-red-600"></i> Use IV titratable agents such as
                                labetalol or nicardipine when appropriate.</li>
                            <li><i class="fas fa-bullseye mr-1 text-red-600"></i> For most emergencies, lower MAP by no
                                more than about 20-25% in the first hour, then toward ~160/100-110 over the next 2-6
                                hours.</li>
                            <li><i class="fas fa-star-of-life mr-1 text-red-600"></i> Some syndromes have different
                                targets and timelines.</li>
                        </ul>
                    </div>
                </div>
                <div class="highlight-box warning mt-6">
                    <p><strong>Acute-care principle:</strong> Elevated BP alone does not define an emergency. Symptoms,
                        exam, repeat measurements, and evidence of acute target-organ injury determine the disposition
                        and treatment intensity.</p>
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

    <!-- Slide 20: Special Situations -->
    <div class="slide" id="slide20">
        <div class="container">
            <div class="header">
                <h1><i class="fas fa-star-of-life"></i> Special Emergencies</h1>
                <p>Exceptions to the "Gradual Lowering" Rule</p>
            </div>
            <div class="content">
                <div class="grid-2">
                    <div class="card border-red-200">
                        <div class="flex items-center gap-2 mb-2">
                            <i class="fas fa-heart-broken text-red-600 text-xl"></i>
                            <h3 class="font-bold text-red-700">Aortic Dissection</h3>
                        </div>
                        <p class="text-sm mb-2 text-gray-700">Requires <strong>rapid and aggressive</strong> lowering to
                            prevent
                            rupture.</p>
                        <ul class="space-y-1 text-sm text-gray-600">
                            <li><i class="fas fa-bullseye text-red-500"></i> <strong>Goal:</strong> SBP &lt; 120 mmHg
                                    within 20 mins.</li>
                            <li><i class="fas fa-syringe text-red-500"></i> <strong>Meds:</strong> IV beta-blocker
                                first (esmolol or labetalol), then add vasodilator if needed.</li>
                        </ul>
                    </div>
                    <div class="card border-gray-200">
                        <div class="flex items-center gap-2 mb-2">
                            <i class="fas fa-brain text-gray-700 text-xl"></i>
                            <h3 class="font-bold text-gray-800">Ischemic Stroke</h3>
                        </div>
                        <p class="text-sm mb-2 text-gray-700">Permissive Hypertension allowed to maintain perfusion.</p>
                        <ul class="space-y-1 text-sm text-gray-600">
                            <li><i class="fas fa-check text-green-500"></i> <strong>If thrombolysis candidate:</strong>
                                Treat if &gt; 185/110.</li>
                            <li><i class="fas fa-times text-red-500"></i> <strong>If no reperfusion therapy:</strong>
                                Treat only if &gt; 220/120 in most cases.</li>
                        </ul>
                    </div>
                </div>
                <div class="highlight-box success">
                    <p><strong>Summary:</strong> Treat the patient, not just the number. Confirm acute target-organ
                        injury first, then choose syndrome-specific BP goals.</p>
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

    <!-- Slide 21: MCQ 1 -->
    <!-- Slide 21: Hypertension in Pregnancy -->
    <div class="slide" id="slide21">
        <div class="container">
            <div class="header">
                <h1><i class="fas fa-baby-carriage"></i> Hypertension in Pregnancy</h1>
                <p>Preeclampsia / Eclampsia</p>
            </div>
            <div class="content">
                <div class="highlight-box danger">
                    <h4 class="font-bold mb-1">Warning Signs</h4>
                    <p>New onset HTN (>140/90) after 20 weeks gestation should prompt investigation for
                        <strong>Preeclampsia</strong>.
                    </p>
                </div>
                <div class="grid-2">
                    <div class="card border-l-4 border-purple-500">
                        <h3 class="font-bold text-purple-700 mb-2">Severe Features</h3>
                        <ul class="space-y-2 text-sm">
                            <li class="flex items-start gap-2"><i
                                    class="fas fa-exclamation-circle text-red-500 mt-1"></i> BP ≥ 160/110</li>
                            <li class="flex items-start gap-2"><i class="fas fa-brain text-red-500 mt-1"></i> New onset
                                severe headache / Visual disturbances</li>
                            <li class="flex items-start gap-2"><i class="fas fa-tint text-red-500 mt-1"></i> Pulmonary
                                Edema</li>
                            <li class="flex items-start gap-2"><i class="fas fa-vial text-red-500 mt-1"></i> Low
                                Platelets (&lt;100k) or Elevated LFTs</li>
                        </ul>
                    </div>
                    <div class="card border-l-4 border-green-500">
                        <h3 class="font-bold text-green-700 mb-2">Management</h3>
                        <ul class="space-y-2 text-sm">
                            <li class="flex items-start gap-2"><i class="fas fa-pills text-green-600 mt-1"></i>
                                <strong>BP Control:</strong> Labetalol, Hydralazine, Nifedipine.
                            </li>
                            <li class="flex items-start gap-2"><i class="fas fa-ban text-red-500 mt-1"></i>
                                <strong>AVOID:</strong> ACEi, ARBs, Renin Inhibitors (Teratogenic).
                            </li>
                            <li class="flex items-start gap-2"><i class="fas fa-syringe text-purple-600 mt-1"></i>
                                <strong>Seizure Prophylaxis:</strong> Magnesium Sulfate.
                            </li>
                            <li class="flex items-start gap-2"><i class="fas fa-baby text-pink-500 mt-1"></i>
                                <strong>Definitive Rx:</strong> Delivery.
                            </li>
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

    <!-- Slide 22: Course Summary -->
    <div class="slide" id="slide22">
        <div class="container">
            <div class="header">
                <h1><i class="fas fa-clipboard-list"></i> Key Takeaways</h1>
                <p>Summary of Management</p>
            </div>
            <div class="content">
                <div class="grid-2">
                    <div class="card bg-blue-50 border-blue-200">
                        <h3 class="font-bold text-blue-800 mb-2">Diagnosis</h3>
                        <p class="text-sm">Two readings ≥ 130/80 on different occasions. Accurate measurement is key.
                        </p>
                    </div>
                    <div class="card bg-green-50 border-green-200">
                        <h3 class="font-bold text-green-800 mb-2">First-Line Meds</h3>
                        <p class="text-sm">Thiazides, ACEi/ARBs, CCBs.</p>
                        <p class="text-sm italic mt-1">Black pts: Thiazide or CCB first.</p>
                        <p class="text-sm italic">CKD pts: ACEi or ARB first.</p>
                    </div>
                    <div class="card bg-yellow-50 border-yellow-200">
                        <h3 class="font-bold text-yellow-800 mb-2">Acute Severe BP</h3>
                        <p class="text-sm"><strong>No acute injury:</strong> Recheck, treat contributors, adjust oral
                            therapy, and arrange close follow-up.</p>
                        <p class="text-sm"><strong>Emergency:</strong> Acute target-organ injury present. IV titratable
                            therapy and syndrome-specific BP reduction.</p>
                    </div>
                    <div class="card bg-purple-50 border-purple-200">
                        <h3 class="font-bold text-purple-800 mb-2">Lifestyle</h3>
                        <p class="text-sm">DASH diet, salt restriction, weight loss, and exercise are foundational.</p>
                    </div>
                </div>
                <div class="highlight-box success mt-4">
                    <h4 class="font-bold"><i class="fas fa-check-circle"></i> Ready for the Quiz?</h4>
                    <p>Test your knowledge with 5 clinical scenarios.</p>
                </div>
                <div class="nav-buttons">
                    <button class="btn btn-secondary" data-on-click="prevSlide()"><i class="fas fa-arrow-left"></i>
                        Previous</button>
                    <button class="btn btn-primary" data-on-click="nextSlide()">Start Quiz <i
                            class="fas fa-flag-checkered"></i></button>
                </div>
            </div>
        </div>
    </div>

    <!-- Slide 23: MCQ 1 -->
    <div class="slide" id="slide23">
        <div class="container">
            <div class="header">
                <h1><i class="fas fa-question-circle"></i> Knowledge Check</h1>
                <p>Question 1 of 5</p>
            </div>
            <div class="content">
                <div class="question-box">
                    <p class="text-lg font-bold mb-2">A patient has a BP of 134/84 mmHg on multiple readings. How is
                        this classified?</p>
                </div>
                <div class="quiz-options" id="quiz1-options">
                    <div class="quiz-option" data-on-click="selectQuizAnswer(this, 0, 1)">
                        <div class="option-letter">A</div>
                        <div class="option-text">Elevated BP</div>
                    </div>
                    <div class="quiz-option" data-on-click="selectQuizAnswer(this, 1, 1)">
                        <div class="option-letter">B</div>
                        <div class="option-text">Stage 1 Hypertension</div>
                    </div>
                    <div class="quiz-option" data-on-click="selectQuizAnswer(this, 2, 1)">
                        <div class="option-letter">C</div>
                        <div class="option-text">Stage 2 Hypertension</div>
                    </div>
                    <div class="quiz-option" data-on-click="selectQuizAnswer(this, 3, 1)">
                        <div class="option-letter">D</div>
                        <div class="option-text">Normal BP</div>
                    </div>
                </div>
                <!-- Explanation Area -->
                <div id="quizExplanation1" class="quiz-explanation" style="display: none;">
                    <div class="explanation-content">
                        <h4><i class="fas fa-check-circle"></i> Correct Answer: B</h4>
                        <p>According to ACC/AHA 2017 guidelines, 134/84 falls into Stage 1 HTN (130-139 OR 80-89 mmHg).
                        </p>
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

    <!-- Slide 24: MCQ 2 -->
    <div class="slide" id="slide24">
        <div class="container">
            <div class="header">
                <h1><i class="fas fa-question-circle"></i> Knowledge Check</h1>
                <p>Question 2 of 5</p>
            </div>
            <div class="content">
                <div class="question-box">
                    <p class="text-lg font-bold mb-2">Which is the most common cause of SECONDARY hypertension?</p>
                </div>
                <div class="quiz-options" id="quiz2-options">
                    <div class="quiz-option" data-on-click="selectQuizAnswer(this, 0, 2)">
                        <div class="option-letter">A</div>
                        <div class="option-text">Renal disease (Parenchymal/Vascular)</div>
                    </div>
                    <div class="quiz-option" data-on-click="selectQuizAnswer(this, 1, 2)">
                        <div class="option-letter">B</div>
                        <div class="option-text">Pheochromocytoma</div>
                    </div>
                    <div class="quiz-option" data-on-click="selectQuizAnswer(this, 2, 2)">
                        <div class="option-letter">C</div>
                        <div class="option-text">Cushing Syndrome</div>
                    </div>
                    <div class="quiz-option" data-on-click="selectQuizAnswer(this, 3, 2)">
                        <div class="option-letter">D</div>
                        <div class="option-text">Coarctation of the Aorta</div>
                    </div>
                </div>
                <div id="quizExplanation2" class="quiz-explanation" style="display: none;">
                    <div class="explanation-content">
                        <h4><i class="fas fa-check-circle"></i> Correct Answer: A</h4>
                        <p>Renal parenchymal disease (CKD, PKD) is the most common cause of secondary HTN, followed by
                            Renovascular causes and Primary Aldosteronism.</p>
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

    <!-- Slide 25: MCQ 3 -->
    <div class="slide" id="slide25">
        <div class="container">
            <div class="header">
                <h1><i class="fas fa-question-circle"></i> Knowledge Check</h1>
                <p>Question 3 of 5</p>
            </div>
            <div class="content">
                <div class="question-box">
                    <p class="text-lg font-bold mb-2">For a 50-year-old African American patient with newly diagnosed
                        HTN (no CKD or Diabetes), what is the best initial therapy?</p>
                </div>
                <div class="quiz-options" id="quiz3-options">
                    <div class="quiz-option" data-on-click="selectQuizAnswer(this, 0, 3)">
                        <div class="option-letter">A</div>
                        <div class="option-text">Lisinopril (ACEi)</div>
                    </div>
                    <div class="quiz-option" data-on-click="selectQuizAnswer(this, 1, 3)">
                        <div class="option-letter">B</div>
                        <div class="option-text">Metoprolol (Beta Blocker)</div>
                    </div>
                    <div class="quiz-option" data-on-click="selectQuizAnswer(this, 2, 3)">
                        <div class="option-letter">C</div>
                        <div class="option-text">Amlodipine (CCB) or Chlorthalidone (Thiazide)</div>
                    </div>
                    <div class="quiz-option" data-on-click="selectQuizAnswer(this, 3, 3)">
                        <div class="option-letter">D</div>
                        <div class="option-text">Losartan (ARB)</div>
                    </div>
                </div>
                <div id="quizExplanation3" class="quiz-explanation" style="display: none;">
                    <div class="explanation-content">
                        <h4><i class="fas fa-check-circle"></i> Correct Answer: C</h4>
                        <p>Thiazides or CCBs are more effective initially in the Black population (without
                            CKD/Diabetes). ACEi/ARBs are less effective as monotherapy.</p>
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


    <!-- Slide 26: MCQ 4 -->
    <div class="slide" id="slide26">
        <div class="container">
            <div class="header">
                <h1><i class="fas fa-question-circle"></i> Knowledge Check</h1>
                <p>Question 4 of 5</p>
            </div>
            <div class="content">
                <div class="question-box">
                    <p class="text-lg font-bold mb-2">In a hypertensive emergency, what is the recommended BP reduction
                        goal in the first hour for most syndromes?</p>
                </div>
                <div class="quiz-options" id="quiz4-options">
                    <div class="quiz-option" data-on-click="selectQuizAnswer(this, 0, 4)">
                        <div class="option-letter">A</div>
                        <div class="option-text">Normalize BP (&lt;120/80) immediately</div>
                    </div>
                    <div class="quiz-option" data-on-click="selectQuizAnswer(this, 1, 4)">
                        <div class="option-letter">B</div>
                        <div class="option-text">Reduce Mean Arterial Pressure (MAP) by max 25%</div>
                    </div>
                    <div class="quiz-option" data-on-click="selectQuizAnswer(this, 2, 4)">
                        <div class="option-letter">C</div>
                        <div class="option-text">Reduce SBP to &lt;140 within 30 minutes</div>
                    </div>
                    <div class="quiz-option" data-on-click="selectQuizAnswer(this, 3, 4)">
                        <div class="option-letter">D</div>
                        <div class="option-text">Do not lower BP for the first 24 hours</div>
                    </div>
                </div>
                <div id="quizExplanation4" class="quiz-explanation" style="display: none;">
                    <div class="explanation-content">
                        <h4><i class="fas fa-check-circle"></i> Correct Answer: B</h4>
                        <p>For most hypertensive emergencies, the goal is gradual reduction: lower MAP by no more than
                            about 20-25% in the first hour to reduce injury while avoiding hypoperfusion. Important
                            exceptions include aortic dissection and selected neurologic emergencies.</p>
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

    <!-- Slide 27: MCQ 5 -->
    <div class="slide" id="slide27">
        <div class="container">
            <div class="header">
                <h1><i class="fas fa-question-circle"></i> Knowledge Check</h1>
                <p>Question 5 of 5</p>
            </div>
            <div class="content">
                <div class="question-box">
                    <p class="text-lg font-bold mb-2">What is the mechanism of the dry cough associated with ACE
                        inhibitors?</p>
                </div>
                <div class="quiz-options" id="quiz5-options">
                    <div class="quiz-option" data-on-click="selectQuizAnswer(this, 0, 5)">
                        <div class="option-letter">A</div>
                        <div class="option-text">Accumulation of Bradykinin</div>
                    </div>
                    <div class="quiz-option" data-on-click="selectQuizAnswer(this, 1, 5)">
                        <div class="option-letter">B</div>
                        <div class="option-text">Direct bronchial irritation</div>
                    </div>
                    <div class="quiz-option" data-on-click="selectQuizAnswer(this, 2, 5)">
                        <div class="option-letter">C</div>
                        <div class="option-text">Fluid overload (Pulmonary edema)</div>
                    </div>
                    <div class="quiz-option" data-on-click="selectQuizAnswer(this, 3, 5)">
                        <div class="option-letter">D</div>
                        <div class="option-text">Allergic reaction</div>
                    </div>
                </div>
                <div id="quizExplanation5" class="quiz-explanation" style="display: none;">
                    <div class="explanation-content">
                        <h4><i class="fas fa-check-circle"></i> Correct Answer: A</h4>
                        <p>ACE breaks down Bradykinin. When inhibited, Bradykinin accumulates, irritating the airways
                            and causing a dry cough. ARBs do not affect Bradykinin.</p>
                    </div>
                </div>
                                <div class="card mt-4">
                    <h4 class="font-bold mb-3"><i class="fas fa-diagram-project"></i> Clinical algorithm table</h4>
                    <table style="width:100%; border-collapse: collapse;">
                        <tbody>
                            <tr>
                                <td style="padding:0.75rem; border-bottom:1px solid #e5e7eb; width:34%;"><strong>End-organ injury present</strong></td>
                                <td style="padding:0.75rem; border-bottom:1px solid #e5e7eb;">Treat as hypertensive emergency with monitored IV therapy</td>
                            </tr>
                            <tr>
                                <td style="padding:0.75rem; border-bottom:1px solid #e5e7eb; width:34%;"><strong>Very high BP without symptoms</strong></td>
                                <td style="padding:0.75rem; border-bottom:1px solid #e5e7eb;">Avoid rapid lowering and plan outpatient optimization</td>
                            </tr>
                            <tr>
                                <td style="padding:0.75rem; border-bottom:1px solid #e5e7eb; width:34%;"><strong>Dissection, pulmonary edema, or preeclampsia</strong></td>
                                <td style="padding:0.75rem; border-bottom:1px solid #e5e7eb;">Use disease-specific blood pressure targets and escalation</td>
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
                    <button id="nextBtn5" class="btn" data-on-click="showSlide(28)" style="display: none;">View Summary <i
                            class="fas fa-arrow-right"></i></button>
                </div>
            </div>
        </div>
    </div>

    <!-- Slide 28: Completion -->
    <div class="slide" id="slide28">
        <div class="container">
            <div class="header">
                <h1>Course Completed!</h1>
                <p>Hypertension Management - References & Final Assessment</p>
            </div>
            <div class="content">
                <h2 class="section-title">Key Guidelines and Studies</h2>
                <div class="grid grid-cols-2 gap-6 mb-8">
                    <div class="bg-blue-50 p-4 rounded-lg">
                        <h4 class="font-bold text-blue-800">Current Hypertension Guidance (2026 review)</h4>
                        <ul class="space-y-1 text-sm">
                            <li>• 2025 AHA/ACC guideline for high blood pressure in adults</li>
                            <li>• 2024 AHA scientific statement on elevated blood pressure in the acute care setting</li>
                            <li>• ACEP clinical policy on asymptomatic elevated blood pressure</li>
                            <li>• Syndrome-specific BP targets and medication choices in ED</li>
                        </ul>
                    </div>
                    <div class="bg-green-50 p-4 rounded-lg">
                        <h4 class="font-bold text-green-800">Additional Resources</h4>
                        <ul class="space-y-1 text-sm">
                            <li>• Preeclampsia Criteria</li>
                            <li>• Aortic Dissection Management</li>
                            <li>• Acute ischemic stroke BP thresholds</li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script nonce="<?php echo $cspNonce; ?>">
        // Course Variables
        const COURSE_YEAR = '<?php echo $courseYear; ?>';
        const AUTHOR_NAME = '<?php echo $authorName; ?>';
        const CURRENT_COURSE_ID = <?php echo $courseId; ?>;
        const CSRF_TOKEN = '<?php echo $_SESSION['csrf_token'] ?? ''; ?>';

        let currentSlide = 1;
        const totalSlides = 28;

        function showSlide(n) {
            const slides = document.querySelectorAll('.slide');
            if (n < 1) n = 1;
            if (n > totalSlides) n = totalSlides;

            slides.forEach(slide => slide.classList.remove('active'));
            document.getElementById('slide' + n).classList.add('active');

            currentSlide = n;
            updateProgressBar();
            window.scrollTo(0, 0);
        }

        function nextSlide() { showSlide(currentSlide + 1); }
        function prevSlide() { showSlide(currentSlide - 1); }

        function updateProgressBar() {
            const progress = ((currentSlide - 1) / (totalSlides - 1)) * 100;
            document.getElementById('progress-fill').style.width = progress + '%';
        }

        function handleCourseCompletion() {
            if (confirm('Mark this course as completed? This action cannot be undone.')) {
                fetch('../../api/progress.php', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/x-www-form-urlencoded',
                        'X-CSRF-Token': CSRF_TOKEN
                    },
                    body: new URLSearchParams({
                        'course_id': CURRENT_COURSE_ID,
                        'action': 'complete'
                    })
                })
                    .then(response => response.json())
                    .then(data => {
                        if (data.success) {
                            alert('Course marked as completed! 🎉');
                            // Optional: redirect or update UI
                        } else {
                            alert('Error: ' + (data.message || 'Failed to complete course'));
                        }
                    })
                    .catch(error => {
                        console.error('Error:', error);
                        alert('Network error. Please try again.');
                    });
            }
        }

        function showCopyrightInfo() {
            alert('© ' + COURSE_YEAR + ' ' + AUTHOR_NAME + '. All rights reserved.\n\nThis educational content is for medical professionals only and should not be used for direct patient care decisions.');
        }

        function closeAuthorBox() {
            const authorBox = document.getElementById('author-box');
            if (authorBox) {
                authorBox.style.opacity = '0';
                authorBox.style.transform = 'translateY(100px)';
                setTimeout(() => authorBox.style.display = 'none', 300);
            }
        }

        function selectQuizAnswer(element, selectedIndex, questionNumber) {
            const correctAnswers = [1, 0, 2, 1, 0]; // Correct indices: B, A, C, B, A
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

        function closeAuthorBox() { document.getElementById('author-box').style.display = 'none'; }

        function showCopyrightInfo() {
            alert('© 2026 Emergency Medicine Education Platform\n\nAll content is for educational purposes only and is not intended as medical advice.\n\nCreated by AAliMD 🇸🇦\n\nReferences and guidelines cited are current as of 2026.');
        }

        function handleCourseCompletion() {
            window.markCourseAsCompleted(CURRENT_COURSE_ID, CSRF_TOKEN);
        }

        function showSuccessMessage() {
            const successOverlay = document.createElement('div');
            successOverlay.style.cssText = `
                position: fixed;
                top: 0;
                left: 0;
                width: 100%;
                height: 100%;
                background: rgba(0,0,0,0.8);
                display: flex;
                align-items: center;
                justify-content: center;
                z-index: 2000;
                animation: fadeIn 0.5s;
            `;

            successOverlay.innerHTML = `
                <div style="background: white; padding: 3rem; border-radius: 20px; text-align: center; max-width: 500px; width: 90%;">
                    <div style="width: 80px; height: 80px; background: #dcfce7; border-radius: 50%; display: flex; align-items: center; justify-content: center; margin: 0 auto 1.5rem;">
                        <i class="fas fa-check text-4xl text-green-600"></i>
                    </div>
                    <h2 class="text-2xl font-bold mb-4">Course Completed!</h2>
                    <p class="text-gray-600 mb-8">Your progress has been saved successfully. You can now access your certificate.</p>
                    <button data-on-click="window.location.href='../../student/dashboard.php'" 
                        class="px-6 py-3 bg-blue-600 text-white rounded-xl font-bold hover:bg-blue-700 transition-colors w-full">
                        Return to Dashboard
                    </button>
                </div>
            `;

            document.body.appendChild(successOverlay);
        }

        // Initialize Keyboard Navigation
        document.addEventListener('DOMContentLoaded', () => {
            showSlide(1);

            document.addEventListener('keydown', function (e) {
                if (['INPUT', 'TEXTAREA'].includes(e.target.tagName)) return;
                switch (e.key) {
                    case 'ArrowRight':
                    case 'ArrowDown':
                        e.preventDefault();
                        nextSlide();
                        break;
                    case 'ArrowLeft':
                    case 'ArrowUp':
                        e.preventDefault();
                        prevSlide();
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

            // Theme Restoration
            if (localStorage.getItem('theme') === 'dark') {
                document.body.classList.add('dark-mode');
                const icon = document.querySelector('.theme-toggle-btn i');
                if (icon) {
                    icon.classList.remove('fa-moon');
                    icon.classList.add('fa-sun');
                }
            }
        });


    </script>
</body>

</html>
