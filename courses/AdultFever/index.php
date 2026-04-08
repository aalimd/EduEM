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
$courseTitle = 'Adult Fever Evaluation';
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
            transition: width 0.4s ease-in-out;
            border-radius: 0 2px 2px 0;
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

        :root {
            --primary: #f59e0b;
            --secondary: #d97706;
            --success: #22c55e;
            --warning: #f59e0b;
            --info: #06b6d4;
            --light: #fefefe;
            --dark: #0f172a;
            --accent: #dc2626;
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
            background: linear-gradient(135deg, #0f172a, #334155);
        }

        .dark-mode h1,
        .dark-mode h2,
        .dark-mode h3,
        .dark-mode h4,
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
        .dark-mode .text-gray-700 {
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
        .dark-mode .text-red-600 {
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
            background: linear-gradient(135deg, #0f172a, #334155);
        }

        .dark-mode h1,
        .dark-mode h2,
        .dark-mode h3,
        .dark-mode h4,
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
            background: linear-gradient(135deg, #334155, #1e293b) !important;
            border-color: #475569 !important;
            color: #f8fafc !important;
        }

        .dark-mode .quiz-option:hover {
            background: linear-gradient(135deg, #475569, #334155) !important;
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

        .dark-mode .text-gray-600,
        .dark-mode .text-gray-700 {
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
        .dark-mode .text-red-600 {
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
            transform: translateY(-2px);
        }

        .icon-card i {
            font-size: 3rem;
            margin-bottom: 1rem;
            transition: color 0.3s ease;
        }

        .icon-card:hover i {
            color: var(--accent);
        }

        /* Progress bar styles */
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

        /* Highlight box for key info */
        .highlight-box {
            background: #f0fdfa;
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
            display: flex;
            align-items: center;
        }

        .quiz-option:hover {
            border-color: var(--primary);
        }

        .quiz-option.selected.correct {
            background-color: #dcfce7;
            border-color: var(--success);
            color: #15803d;
            font-weight: 600;
        }

        .quiz-option.selected.incorrect {
            background-color: #fee2e2;
            border-color: #dc2626;
            color: #b91c1c;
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
            box-shadow: 0 4px 12px rgba(245, 158, 11, 0.4);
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
            box-shadow: 0 4px 12px rgba(245, 158, 11, 0.4);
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
            background: var(--light);
            padding: 1rem;
            margin: 0.75rem 0;
            border-radius: 8px;
            cursor: pointer;
            transition: all 0.3s ease;
            border: 2px solid #e2e8f0;
            display: flex;
            align-items: center;
        }

        .quiz-option:hover {
            border-color: var(--primary);
        }

        .quiz-option.selected.correct {
            background-color: #dcfce7;
            border-color: var(--success);
            color: #15803d;
            font-weight: 600;
        }

        .quiz-option.selected.incorrect {
            background-color: #fee2e2;
            border-color: #dc2626;
            color: #b91c1c;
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
    <div class="progress-bar">
        <div class="progress-fill"></div>
    </div>

    <!-- Slide 1: Title Slide -->
    <div class="slide active" id="slide1">
        <div class="container">
            <div class="header">
                <h1><i class="fas fa-thermometer-half pulse"></i> <?php echo htmlspecialchars($courseTitle); ?></h1>
                <p><?php echo htmlspecialchars($courseSubtitle); ?> | <?php echo $courseYear; ?> Edition</p>
                <p>Essential Assessment and Management | Emergency Medicine Guide</p>
            </div>
            <div class="content">
                <h2 class="section-title">Emergency Medicine Fever Evaluation</h2>
                <p class="text-lg text-gray-600 mb-6">Fever represents 5-10% of ED visits and requires rapid assessment
                    to identify life-threatening conditions like sepsis, meningitis, and pneumonia. This course follows
                    current IDSA guidance, Surviving Sepsis Campaign recommendations, and evidence-based emergency care best practices.</p>
                <div class="icon-container">
                    <div class="icon-card">
                        <i class="fas fa-clock text-orange-500"></i>
                        <h3 class="font-bold text-xl mb-2">Time-Critical Assessment</h3>
                        <p>Complete a structured ED evaluation without delaying resuscitation</p>
                    </div>
                    <div class="icon-card">
                        <i class="fas fa-exclamation-triangle text-red-500"></i>
                        <h3 class="font-bold text-xl mb-2">Sepsis Recognition</h3>
                        <p>Sepsis risk stratification and early treatment priorities</p>
                    </div>
                    <div class="icon-card">
                        <i class="fas fa-stethoscope text-blue-500"></i>
                        <h3 class="font-bold text-xl mb-2">Source Identification</h3>
                        <p>Targeted diagnostics by clinical syndrome</p>
                    </div>
                </div>
                <div class="text-center mt-8">
                    <button class="btn" data-on-click="nextSlide()">Begin Evaluation <i
                            class="fas fa-arrow-right"></i></button>
                </div>
            </div>
        </div>
    </div>

    <!-- Slide 2: Initial Assessment -->
    <div class="slide" id="slide2">
        <div class="container">
            <div class="header">
                <h1>Initial Assessment</h1>
                <p>The First 5 Minutes</p>
            </div>
            <div class="content">
                <h2 class="section-title">ABCs and Vital Signs</h2>
                <div class="grid grid-cols-2 gap-6">
                    <div>
                        <h3 class="font-bold text-xl mb-3 text-red-800"><i class="fas fa-heartbeat mr-2"></i>Immediate
                            Priorities</h3>
                        <ul class="list-disc pl-5 space-y-2">
                            <li><strong>Airway:</strong> Assess for respiratory distress or altered mental status</li>
                            <li><strong>Breathing:</strong> Respiratory rate, work of breathing, oxygen saturation</li>
                            <li><strong>Circulation:</strong> Heart rate, blood pressure, perfusion</li>
                            <li><strong>Disability:</strong> Level of consciousness, focal deficits</li>
                        </ul>
                    </div>
                    <div>
                        <h3 class="font-bold text-xl mb-3 text-orange-800"><i class="fas fa-thermometer mr-2"></i>Vital
                            Signs Assessment</h3>
                        <ul class="list-disc pl-5 space-y-2">
                            <li><strong>Temperature:</strong> Method (oral, tympanic, axillary, rectal)</li>
                            <li><strong>Heart Rate:</strong> Tachycardia may indicate infection or dehydration</li>
                            <li><strong>Blood Pressure:</strong> Hypotension is a red flag for sepsis</li>
                            <li><strong>Respiratory Rate:</strong> >20/min suggests serious illness</li>
                        </ul>
                    </div>
                </div>
                <div class="highlight-box mt-6">
                    <h3 class="font-bold text-lg"><i class="fas fa-lightbulb"></i> Temperature Measurement</h3>
                    <p>No peripheral thermometer is perfect. Oral and tympanic measurements are commonly used in adults
                        when technique is good, while rectal or other core measurements are more accurate when precision
                        matters. Axillary readings are generally the least reliable.</p>
                </div>
                <div class="flex justify-between mt-8">
                    <button class="btn btn-secondary" data-on-click="prevSlide()"><i class="fas fa-arrow-left"></i>
                        Previous</button>
                    <button class="btn" data-on-click="nextSlide()">Next <i class="fas fa-arrow-right"></i></button>
                </div>
            </div>
        </div>
    </div>

    <!-- Slide 3: History Taking -->
    <div class="slide" id="slide3">
        <div class="container">
            <div class="header">
                <h1>History Taking</h1>
                <p>OPQRST + Fever-Specific Questions</p>
            </div>
            <div class="content">
                <h2 class="section-title">Systematic History</h2>
                <div class="grid grid-cols-2 gap-6">
                    <div>
                        <h3 class="font-bold text-xl mb-3 text-blue-800"><i
                                class="fas fa-clipboard-list mr-2"></i>Standard OPQRST</h3>
                        <ul class="list-disc pl-5 space-y-2">
                            <li><strong>Onset:</strong> When did symptoms start? Sudden vs gradual?</li>
                            <li><strong>Provocation/Palliation:</strong> What makes it better/worse?</li>
                            <li><strong>Quality:</strong> Describe the fever/chills/sweats</li>
                            <li><strong>Radiation:</strong> Does pain radiate anywhere?</li>
                            <li><strong>Severity:</strong> Rate pain/fever on scale of 1-10</li>
                            <li><strong>Timing:</strong> Constant? Intermittent? Pattern?</li>
                        </ul>
                    </div>
                    <div>
                        <h3 class="font-bold text-xl mb-3 text-orange-800"><i
                                class="fas fa-thermometer mr-2"></i>Fever-Specific Questions</h3>
                        <ul class="list-disc pl-5 space-y-2">
                            <li><strong>Pattern:</strong> Continuous, intermittent, or remittent?</li>
                            <li><strong>Associated Symptoms:</strong> Chills, night sweats, cough, dysuria?</li>
                            <li><strong>Travel History:</strong> Recent travel or animal exposures?</li>
                            <li><strong>Medications:</strong> Antibiotics, immunosuppressants?</li>
                            <li><strong>Medical History:</strong> Diabetes, HIV, cancer, asplenia?</li>
                        </ul>
                    </div>
                </div>
                <div class="highlight-box mt-6 bg-red-50 border-red-500">
                    <h3 class="font-bold text-lg text-red-800"><i class="fas fa-exclamation-triangle"></i> Don't Miss
                        These!</h3>
                    <p class="text-red-700">Always ask about HIV status, intravenous drug use, recent surgeries, and
                        indwelling medical devices in febrile patients.</p>
                </div>
                <div class="flex justify-between mt-8">
                    <button class="btn btn-secondary" data-on-click="prevSlide()"><i class="fas fa-arrow-left"></i>
                        Previous</button>
                    <button class="btn" data-on-click="nextSlide()">Next <i class="fas fa-arrow-right"></i></button>
                </div>
            </div>
        </div>
    </div>

    <!-- Slide 4: Physical Exam -->
    <div class="slide" id="slide4">
        <div class="container">
            <div class="header">
                <h1>Physical Examination</h1>
                <p>Head-to-Toe Assessment</p>
            </div>
            <div class="content">
                <h2 class="section-title">Complete Physical Exam</h2>
                <div class="grid grid-cols-2 gap-6">
                    <div>
                        <h3 class="font-bold text-xl mb-3 text-green-800"><i class="fas fa-stethoscope mr-2"></i>Vitals
                            & General</h3>
                        <ul class="list-disc pl-5 space-y-2">
                            <li><strong>General Appearance:</strong> Toxic? In distress? Well-appearing?</li>
                            <li><strong>Mental Status:</strong> Alert, oriented? Confused? Lethargic?</li>
                            <li><strong>Skin:</strong> Rash? Petechiae? Jaundice? Diaphoresis?</li>
                            <li><strong>Lymph Nodes:</strong> Cervical, axillary, inguinal adenopathy?</li>
                        </ul>
                    </div>
                    <div>
                        <h3 class="font-bold text-xl mb-3 text-blue-800"><i class="fas fa-heart mr-2"></i>Cardiovascular
                            & Respiratory</h3>
                        <ul class="list-disc pl-5 space-y-2">
                            <li><strong>Heart:</strong> Murmurs? Irregular rhythm? Signs of endocarditis?</li>
                            <li><strong>Lungs:</strong> Crackles? Rhonchi? Consolidation?</li>
                            <li><strong>Neck:</strong> Meningismus? Jugular venous distension?</li>
                            <li><strong>Extremities:</strong> Clubbing? Edema? Track marks?</li>
                        </ul>
                    </div>
                </div>
                <div class="highlight-box mt-6">
                    <h3 class="font-bold text-lg"><i class="fas fa-search-plus"></i> Focused Exams by Source</h3>
                    <div class="grid grid-cols-2 md:grid-cols-4 gap-4 mt-4">
                        <div class="text-center p-3 bg-gray-50 rounded">
                            <i class="fas fa-ear text-orange-500 text-2xl mb-2"></i>
                            <p class="font-semibold text-sm">ENT Exam</p>
                            <p class="text-xs">Sinus tenderness, pharyngitis</p>
                        </div>
                        <div class="text-center p-3 bg-gray-50 rounded">
                            <i class="fas fa-tooth text-red-500 text-2xl mb-2"></i>
                            <p class="font-semibold text-sm">Dental Exam</p>
                            <p class="text-xs">Abscess, gingivitis</p>
                        </div>
                        <div class="text-center p-3 bg-gray-50 rounded">
                            <i class="fas fa-lungs text-blue-500 text-2xl mb-2"></i>
                            <p class="font-semibold text-sm">Pulmonary Exam</p>
                            <p class="text-xs">Pneumonia, bronchitis</p>
                        </div>
                        <div class="text-center p-3 bg-gray-50 rounded">
                            <i class="fas fa-utensils text-green-500 text-2xl mb-2"></i>
                            <p class="font-semibold text-sm">Abdominal Exam</p>
                            <p class="text-xs">Hepatitis, cholecystitis</p>
                        </div>
                    </div>
                </div>
                <div class="flex justify-between mt-8">
                    <button class="btn btn-secondary" data-on-click="prevSlide()"><i class="fas fa-arrow-left"></i>
                        Previous</button>
                    <button class="btn" data-on-click="nextSlide()">Next <i class="fas fa-arrow-right"></i></button>
                </div>
            </div>
        </div>
    </div>

    <!-- Slide 5: Diagnostic Workup -->
    <div class="slide" id="slide5">
        <div class="container">
            <div class="header">
                <h1>Diagnostic Workup</h1>
                <p>Labs, Imaging, and Cultures</p>
            </div>
            <div class="content">
                <h2 class="section-title">Targeted Testing Strategy</h2>
                <div class="grid grid-cols-2 gap-6">
                    <div>
                        <h3 class="font-bold text-xl mb-3 text-red-800"><i class="fas fa-vial mr-2"></i>Essential Labs
                        </h3>
                        <ul class="list-disc pl-5 space-y-2">
                            <li><strong>CBC with Differential:</strong> Leukocytosis/leukopenia, left shift</li>
                            <li><strong>Blood Cultures:</strong> When bacteremia or sepsis is suspected, ideally before
                                antibiotics if this does not cause a meaningful delay</li>
                            <li><strong>Urinalysis & Culture:</strong> If urinary symptoms, unclear source, high-risk
                                patient, or concern for urinary infection</li>
                            <li><strong>Chest X-ray:</strong> If respiratory symptoms or risk factors</li>
                            <li><strong>Lactate:</strong> Sepsis screening</li>
                        </ul>
                    </div>
                    <div>
                        <h3 class="font-bold text-xl mb-3 text-orange-800"><i
                                class="fas fa-microscope mr-2"></i>Selective Testing</h3>
                        <ul class="list-disc pl-5 space-y-2">
                            <li><strong>Procalcitonin:</strong> Bacterial vs viral infection</li>
                            <li><strong>C-Reactive Protein:</strong> Inflammation marker</li>
                            <li><strong>Stool Studies:</strong> If diarrhea present</li>
                            <li><strong>CSF Analysis:</strong> If meningitis suspected</li>
                            <li><strong>CT/MRI:</strong> Based on clinical suspicion</li>
                        </ul>
                    </div>
                </div>
                <div class="highlight-box mt-6 bg-blue-50 border-blue-500">
                    <h3 class="font-bold text-lg text-blue-800"><i class="fas fa-clock"></i> Timing is Critical</h3>
                    <p class="text-blue-700">Draw blood cultures before antibiotics when feasible, but do not delay
                        timely treatment in a patient with likely sepsis or septic shock.</p>
                </div>
                <div class="flex justify-between mt-8">
                    <button class="btn btn-secondary" data-on-click="prevSlide()"><i class="fas fa-arrow-left"></i>
                        Previous</button>
                    <button class="btn" data-on-click="nextSlide()">Next <i class="fas fa-arrow-right"></i></button>
                </div>
            </div>
        </div>
    </div>

    <!-- Slide 6: Common Causes -->
    <div class="slide" id="slide6">
        <div class="container">
            <div class="header">
                <h1>Common Causes</h1>
                <p>Infectious and Non-Infectious Etiologies</p>
            </div>
            <div class="content">
                <h2 class="section-title">Differential Diagnosis</h2>
                <div class="space-y-6">
                    <div class="bg-blue-50 p-6 rounded-lg">
                        <h3 class="font-bold text-xl mb-4 text-blue-800"><i class="fas fa-bacteria mr-2"></i>Most Common
                            Infectious Causes</h3>
                        <div class="grid grid-cols-2 gap-4">
                            <ul class="space-y-2">
                                <li><strong>Urinary Tract Infection</strong> - Most common in women</li>
                                <li><strong>Community-Acquired Pneumonia</strong> - Cough, dyspnea</li>
                                <li><strong>Skin & Soft Tissue Infection</strong> - Cellulitis, abscess</li>
                                <li><strong>Gastroenteritis</strong> - Nausea, diarrhea</li>
                            </ul>
                            <ul class="space-y-2">
                                <li><strong>Acute Viral Syndrome</strong> - Influenza, COVID-19</li>
                                <li><strong>Acute Pharyngitis</strong> - Strep throat</li>
                                <li><strong>Acute Sinusitis</strong> - Facial pain, purulent drainage</li>
                                <li><strong>Acute Otitis Media</strong> - Ear pain, hearing loss</li>
                            </ul>
                        </div>
                    </div>
                    <div class="bg-red-50 p-6 rounded-lg">
                        <h3 class="font-bold text-xl mb-4 text-red-800"><i
                                class="fas fa-exclamation-triangle mr-2"></i>Serious Causes</h3>
                        <div class="grid grid-cols-2 gap-4">
                            <ul class="space-y-2 text-red-700">
                                <li><strong>Sepsis</strong> - Systemic inflammatory response</li>
                                <li><strong>Meningitis</strong> - Headache, neck stiffness</li>
                                <li><strong>Endocarditis</strong> - Murmur, petechiae</li>
                                <li><strong>Pyelonephritis</strong> - Flank pain, dysuria</li>
                            </ul>
                            <ul class="space-y-2 text-red-700">
                                <li><strong>Pneumonia</strong> - Severe respiratory symptoms</li>
                                <li><strong>Septic Arthritis</strong> - Joint pain/swelling</li>
                                <li><strong>Peritonitis</strong> - Abdominal rigidity</li>
                                <li><strong>Necrotizing Fasciitis</strong> - Severe pain, crepitus</li>
                            </ul>
                        </div>
                    </div>
                </div>
                <div class="flex justify-between mt-8">
                    <button class="btn btn-secondary" data-on-click="prevSlide()"><i class="fas fa-arrow-left"></i>
                        Previous</button>
                    <button class="btn" data-on-click="nextSlide()">Next <i class="fas fa-arrow-right"></i></button>
                </div>
            </div>
        </div>
    </div>

    <!-- Slide 7: Sepsis Recognition -->
    <div class="slide" id="slide7">
        <div class="container">
            <div class="header">
                <h1>Sepsis Recognition</h1>
                <p>Early Identification Saves Lives</p>
            </div>
            <div class="content">
                <h2 class="section-title">qSOFA and SIRS at Bedside</h2>
                <div class="grid grid-cols-2 gap-6">
                    <div class="bg-red-50 p-6 rounded-lg border-l-4 border-red-500">
                        <h3 class="font-bold text-xl mb-3 text-red-800"><i class="fas fa-heartbeat mr-2"></i>qSOFA Score
                            ≥2</h3>
                        <ul class="space-y-3 text-red-700">
                            <li class="flex items-center"><span class="font-bold mr-3">•</span>Respiratory rate ≥22/min
                            </li>
                            <li class="flex items-center"><span class="font-bold mr-3">•</span>Altered mental status
                            </li>
                            <li class="flex items-center"><span class="font-bold mr-3">•</span>Systolic BP ≤100 mmHg
                            </li>
                        </ul>
                    </div>
                    <div class="bg-orange-50 p-6 rounded-lg">
                        <h3 class="font-bold text-xl mb-3 text-orange-800"><i class="fas fa-thermometer mr-2"></i>SIRS
                            Criteria (Traditional)</h3>
                        <ul class="space-y-3 text-orange-700">
                            <li class="flex items-center"><span class="font-bold mr-3">•</span>Temperature >38°C or
                                &lt;36°C</li>
                            <li class="flex items-center"><span class="font-bold mr-3">•</span>Heart rate >90/min</li>
                            <li class="flex items-center"><span class="font-bold mr-3">•</span>Respiratory rate >20/min
                            </li>
                            <li class="flex items-center"><span class="font-bold mr-3">•</span>WBC >12K or &lt;4K or
                                    >10% bands</li>
                        </ul>
                    </div>
                </div>
                <div class="highlight-box mt-6 bg-red-50 border-red-500">
                    <h3 class="font-bold text-lg text-red-800"><i class="fas fa-bolt"></i> Early Sepsis Care Priorities
                    </h3>
                    <p class="text-red-700"><strong>Key point:</strong> qSOFA is a risk tool, not a stand-alone
                        screening test. In likely sepsis, obtain key labs and cultures, give prompt antibiotics,
                        provide crystalloid for sepsis-induced hypoperfusion, and start vasopressors if MAP remains
                        &lt;65 mmHg despite resuscitation.</p>
                </div>
                <div class="flex justify-between mt-8">
                    <button class="btn btn-secondary" data-on-click="prevSlide()"><i class="fas fa-arrow-left"></i>
                        Previous</button>
                    <button class="btn" data-on-click="nextSlide()">Next <i class="fas fa-arrow-right"></i></button>
                </div>
            </div>
        </div>
    </div>

    <!-- Slide 8: Antibiotic Selection -->
    <div class="slide" id="slide8">
        <div class="container">
            <div class="header">
                <h1>Antibiotic Selection</h1>
                <p>Empiric Therapy Guidelines</p>
            </div>
            <div class="content">
                <h2 class="section-title">Common Syndromes</h2>
                <div class="overflow-x-auto">
                    <table class="w-full border-collapse border border-gray-300 bg-white">
                        <thead class="bg-gray-50">
                            <tr>
                                <th class="border border-gray-300 p-3 text-left font-bold">Syndrome</th>
                                <th class="border border-gray-300 p-3 text-left font-bold">First-Line Therapy</th>
                                <th class="border border-gray-300 p-3 text-left font-bold">Duration</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr class="hover:bg-gray-50">
                                <td class="border border-gray-300 p-3">Community-Acquired Pneumonia<br><small
                                        class="text-gray-600">(ATS/IDSA 2019 Guidelines)</small></td>
                                <td class="border border-gray-300 p-3">Ceftriaxone + Azithromycin<br><small
                                        class="text-gray-600">(or respiratory fluoroquinolone)</small></td>
                                <td class="border border-gray-300 p-3">5-7 days</td>
                            </tr>
                            <tr class="hover:bg-gray-50">
                                <td class="border border-gray-300 p-3">Uncomplicated UTI<br><small
                                        class="text-gray-600">(IDSA 2010, Updated 2021)</small></td>
                                <td class="border border-gray-300 p-3">Nitrofurantoin or TMP-SMX<br><small
                                        class="text-gray-600">(fosfomycin if resistance concerns)</small></td>
                                <td class="border border-gray-300 p-3">5 days</td>
                            </tr>
                            <tr class="hover:bg-gray-50">
                                <td class="border border-gray-300 p-3">Acute Bacterial Skin Infection<br><small
                                        class="text-gray-600">(IDSA 2014 Guidelines)</small></td>
                                <td class="border border-gray-300 p-3">Cephalexin or TMP-SMX<br><small
                                        class="text-gray-600">(clindamycin if MRSA suspected)</small></td>
                                <td class="border border-gray-300 p-3">5-10 days</td>
                            </tr>
                            <tr class="hover:bg-gray-50">
                                <td class="border border-gray-300 p-3">Sepsis - Unknown Source<br><small
                                        class="text-gray-600">(Surviving Sepsis, current review)</small></td>
                                <td class="border border-gray-300 p-3">Piperacillin-tazobactam<br><small
                                        class="text-gray-600">(or meropenem if ESBL risk)</small></td>
                                <td class="border border-gray-300 p-3">Individualized after source control and clinical response</td>
                            </tr>
                        </tbody>
                    </table>
                </div>
                <div class="highlight-box mt-6">
                    <h3 class="font-bold text-lg"><i class="fas fa-balance-scale"></i> De-escalation</h3>
                    <p>Narrow antibiotic therapy once culture results are available. Avoid unnecessary broad-spectrum
                        antibiotics to prevent resistance and C. difficile infection.</p>
                </div>
                <div class="flex justify-between mt-8">
                    <button class="btn btn-secondary" data-on-click="prevSlide()"><i class="fas fa-arrow-left"></i>
                        Previous</button>
                    <button class="btn" data-on-click="nextSlide()">Next <i class="fas fa-arrow-right"></i></button>
                </div>
            </div>
        </div>
    </div>

    <!-- Slide 9: Special Populations -->
    <div class="slide" id="slide9">
        <div class="container">
            <div class="header">
                <h1>Special Populations</h1>
                <p>Unique Considerations</p>
            </div>
            <div class="content">
                <h2 class="section-title">High-Risk Groups</h2>
                <div class="grid grid-cols-2 gap-6">
                    <div class="bg-purple-50 p-6 rounded-lg">
                        <h3 class="font-bold text-xl mb-3 text-purple-800"><i class="fas fa-user-clock mr-2"></i>Elderly
                            Patients</h3>
                        <ul class="space-y-2">
                            <li><strong>Atypical Presentation:</strong> Confusion, falls, weakness</li>
                            <li><strong>Blunted Fever Response:</strong> May not mount high temperatures</li>
                            <li><strong>Higher Mortality:</strong> Sepsis mortality 2-3x higher</li>
                            <li><strong>Lower Threshold for Admission:</strong> Even mild symptoms</li>
                        </ul>
                    </div>
                    <div class="bg-indigo-50 p-6 rounded-lg">
                        <h3 class="font-bold text-xl mb-3 text-indigo-800"><i
                                class="fas fa-shield-alt mr-2"></i>Immunocompromised</h3>
                        <ul class="space-y-2">
                            <li><strong>Opportunistic Pathogens:</strong> PCP, CMV, fungal infections</li>
                            <li><strong>Atypical Infections:</strong> TB, MAC, toxoplasmosis</li>
                            <li><strong>Prolonged Symptoms:</strong> May need longer treatment</li>
                            <li><strong>Broad Initial Coverage:</strong> Until pathogen identified</li>
                        </ul>
                    </div>
                    <div class="bg-pink-50 p-6 rounded-lg">
                        <h3 class="font-bold text-xl mb-3 text-pink-800"><i class="fas fa-baby mr-2"></i>IV Drug Users
                        </h3>
                        <ul class="space-y-2">
                            <li><strong>Endocarditis:</strong> Right-sided more common</li>
                            <li><strong>Septic Pulmonary Emboli:</strong> PEA, hemoptysis</li>
                            <li><strong>Abscesses:</strong> Spinal, psoas, hepatic</li>
                            <li><strong>Mixed Infections:</strong> Staph + Strep + anaerobes</li>
                        </ul>
                    </div>
                    <div class="bg-green-50 p-6 rounded-lg">
                        <h3 class="font-bold text-xl mb-3 text-green-800"><i class="fas fa-home mr-2"></i>Recent
                            Hospitalization</h3>
                        <ul class="space-y-2">
                            <li><strong>Healthcare-Associated:</strong> MRSA, Pseudomonas, C. difficile</li>
                            <li><strong>Multidrug-Resistant:</strong> ESBL, VRE, CRE</li>
                            <li><strong>Catheter-Related:</strong> Bloodstream infections</li>
                            <li><strong>VAP/HAP:</strong> Ventilator-associated pneumonia</li>
                        </ul>
                    </div>
                </div>
                <div class="flex justify-between mt-8">
                    <button class="btn btn-secondary" data-on-click="prevSlide()"><i class="fas fa-arrow-left"></i>
                        Previous</button>
                    <button class="btn" data-on-click="nextSlide()">Next <i class="fas fa-arrow-right"></i></button>
                </div>
            </div>
        </div>
    </div>

    <!-- Slide 10: Viral Infections -->
    <div class="slide" id="slide10">
        <div class="container">
            <div class="header">
                <h1>Viral Infections</h1>
                <p>Most Common Febrile Illnesses</p>
            </div>
            <div class="content">
                <h2 class="section-title">Viral Syndromes</h2>
                <div class="grid grid-cols-2 gap-6">
                    <div>
                        <h3 class="font-bold text-xl mb-3 text-blue-800"><i class="fas fa-virus mr-2"></i>Respiratory
                            Viruses</h3>
                        <ul class="list-disc pl-5 space-y-2">
                            <li><strong>Influenza:</strong> High fever, myalgias, cough. Oseltamivir if early</li>
                            <li><strong>RSV:</strong> Wheezing, bronchiolitis. Supportive care</li>
                            <li><strong>COVID-19:</strong> Fever, cough, dyspnea. Variable severity</li>
                            <li><strong>Rhinovirus:</strong> Common cold. Self-limiting</li>
                        </ul>
                    </div>
                    <div>
                        <h3 class="font-bold text-xl mb-3 text-green-800"><i
                                class="fas fa-handshake mr-2"></i>Gastrointestinal Viruses</h3>
                        <ul class="list-disc pl-5 space-y-2">
                            <li><strong>Norovirus:</strong> Vomiting, diarrhea. Highly contagious</li>
                            <li><strong>Rotavirus:</strong> Severe diarrhea in children</li>
                            <li><strong>Adenovirus:</strong> Pharyngitis, conjunctivitis</li>
                            <li><strong>Astrovirus:</strong> Mild gastroenteritis</li>
                        </ul>
                    </div>
                </div>
                <div class="highlight-box mt-6 bg-yellow-50 border-yellow-500">
                    <h3 class="font-bold text-lg text-yellow-800"><i class="fas fa-info-circle"></i> Viral vs Bacterial
                    </h3>
                    <p class="text-yellow-700">Most febrile illnesses are viral. Antibiotics are not indicated unless
                        bacterial infection is confirmed or strongly suspected.</p>
                </div>
                <div class="flex justify-between mt-8">
                    <button class="btn btn-secondary" data-on-click="prevSlide()"><i class="fas fa-arrow-left"></i>
                        Previous</button>
                    <button class="btn" data-on-click="nextSlide()">Next <i class="fas fa-arrow-right"></i></button>
                </div>
            </div>
        </div>
    </div>

    <!-- Slide 11: Tropical & Travel -->
    <div class="slide" id="slide11">
        <div class="container">
            <div class="header">
                <h1>Tropical & Travel Medicine</h1>
                <p>Imported Infections</p>
            </div>
            <div class="content">
                <h2 class="section-title">Travel-Related Fever</h2>
                <div class="space-y-6">
                    <div class="bg-orange-50 p-6 rounded-lg">
                        <h3 class="font-bold text-xl mb-4 text-orange-800"><i class="fas fa-plane mr-2"></i>Common
                            Travel-Related Infections</h3>
                        <div class="grid grid-cols-2 gap-4">
                            <div>
                                <h4 class="font-bold text-orange-700">Africa & Middle East</h4>
                                <ul class="text-sm space-y-1">
                                    <li>• Malaria (Plasmodium falciparum)</li>
                                    <li>• Dengue fever</li>
                                    <li>• Typhoid fever</li>
                                    <li>• Schistosomiasis</li>
                                </ul>
                            </div>
                            <div>
                                <h4 class="font-bold text-orange-700">Asia & Pacific</h4>
                                <ul class="text-sm space-y-1">
                                    <li>• Chikungunya</li>
                                    <li>• Japanese encephalitis</li>
                                    <li>• Leptospirosis</li>
                                    <li>• Melioidosis</li>
                                </ul>
                            </div>
                            <div>
                                <h4 class="font-bold text-orange-700">Latin America</h4>
                                <ul class="text-sm space-y-1">
                                    <li>• Yellow fever</li>
                                    <li>• Zika virus</li>
                                    <li>• Chagas disease</li>
                                    <li>• Bartonellosis</li>
                                </ul>
                            </div>
                            <div>
                                <h4 class="font-bold text-orange-700">General</h4>
                                <ul class="text-sm space-y-1">
                                    <li>• Hepatitis A</li>
                                    <li>• Traveler's diarrhea</li>
                                    <li>• Tuberculosis</li>
                                    <li>• HIV</li>
                                </ul>
                            </div>
                        </div>
                    </div>
                    <div class="highlight-box bg-red-50 border-red-500">
                        <h3 class="font-bold text-lg text-red-800"><i class="fas fa-exclamation-triangle"></i> Malaria
                            Emergency</h3>
                        <p class="text-red-700">Consider malaria in any febrile patient with travel history to endemic
                            areas. Start treatment immediately while awaiting lab confirmation.</p>
                    </div>
                </div>
                <div class="flex justify-between mt-8">
                    <button class="btn btn-secondary" data-on-click="prevSlide()"><i class="fas fa-arrow-left"></i>
                        Previous</button>
                    <button class="btn" data-on-click="nextSlide()">Next <i class="fas fa-arrow-right"></i></button>
                </div>
            </div>
        </div>
    </div>

    <!-- Slide 12: Fever of Unknown Origin -->
    <div class="slide" id="slide12">
        <div class="container">
            <div class="header">
                <h1>Fever of Unknown Origin</h1>
                <p>FUO: Diagnostic Challenge</p>
            </div>
            <div class="content">
                <h2 class="section-title">Definition & Causes</h2>
                <div class="grid grid-cols-2 gap-6">
                    <div class="bg-blue-50 p-6 rounded-lg">
                        <h3 class="font-bold text-xl mb-3 text-blue-800"><i class="fas fa-search mr-2"></i>Classic FUO
                            Criteria</h3>
                        <ul class="space-y-2">
                            <li><strong>Temperature >38.3°C (101°F)</strong></li>
                            <li><strong>Duration >3 weeks</strong></li>
                            <li><strong>No diagnosis after 1 week of investigation</strong></li>
                            <li><strong>≥3 outpatient visits OR ≥3 days hospitalization</strong></li>
                        </ul>
                    </div>
                    <div class="bg-red-50 p-6 rounded-lg">
                        <h3 class="font-bold text-xl mb-3 text-red-800"><i class="fas fa-list mr-2"></i>Causes of FUO
                        </h3>
                        <ul class="space-y-2 text-red-700">
                            <li><strong>Infections (30-40%):</strong> TB, endocarditis, abscesses</li>
                            <li><strong>Neoplasms (20-30%):</strong> Lymphoma, renal cell CA</li>
                            <li><strong>Autoimmune (10-20%):</strong> SLE, vasculitis</li>
                            <li><strong>Miscellaneous (10-20%):</strong> Drug fever, factitious</li>
                        </ul>
                    </div>
                </div>
                <div class="highlight-box mt-6">
                    <h3 class="font-bold text-lg"><i class="fas fa-stethoscope"></i> Diagnostic Approach</h3>
                    <p>Repeat history and physical exam, consider CT imaging, echocardiography, and specialist
                        consultation. ESR and CRP are useful screening tests.</p>
                </div>
                <div class="flex justify-between mt-8">
                    <button class="btn btn-secondary" data-on-click="prevSlide()"><i class="fas fa-arrow-left"></i>
                        Previous</button>
                    <button class="btn" data-on-click="nextSlide()">Next <i class="fas fa-arrow-right"></i></button>
                </div>
            </div>
        </div>
    </div>

    <!-- Slide 13: Pediatric Considerations -->
    <div class="slide" id="slide13">
        <div class="container">
            <div class="header">
                <h1>Pediatric Fever</h1>
                <p>Age-Specific Evaluation</p>
            </div>
            <div class="content">
                <h2 class="section-title">Children vs Adults</h2>
                <div class="grid grid-cols-2 gap-6">
                    <div class="bg-green-50 p-6 rounded-lg">
                        <h3 class="font-bold text-xl mb-3 text-green-800"><i class="fas fa-child mr-2"></i>Infants (&lt;3
                                months)</h3>
                                <ul class="space-y-2">
                                    <li><strong>Highest Risk:</strong> Serious bacterial infection</li>
                                    <li><strong>Full Sepsis Workup:</strong> Blood, urine, and CSF evaluation as clinically indicated</li>
                                    <li><strong>Hospital Admission:</strong> Usually required</li>
                                    <li><strong>Empiric Antibiotics:</strong> Ampicillin + gentamicin</li>
                                </ul>
                    </div>
                    <div class="bg-blue-50 p-6 rounded-lg">
                        <h3 class="font-bold text-xl mb-3 text-blue-800"><i class="fas fa-school mr-2"></i>Children (3
                            months - 3 years)</h3>
                        <ul class="space-y-2">
                            <li><strong>Common Causes:</strong> Viral infections, otitis media</li>
                            <li><strong>Serious Causes:</strong> Pneumonia, meningitis, UTI</li>
                            <li><strong>Risk stratification:</strong> Use age, appearance, source clues, and local pediatric pathways</li>
                            <li><strong>Selective Testing:</strong> Based on clinical appearance</li>
                        </ul>
                    </div>
                </div>
                <div class="highlight-box mt-6 bg-yellow-50 border-yellow-500">
                    <h3 class="font-bold text-lg text-yellow-800"><i class="fas fa-thermometer-half"></i> Febrile
                        Seizures</h3>
                    <p class="text-yellow-700">Simple febrile seizures are common from 6 months to 5 years and are often
                        benign. Complex febrile seizures warrant a broader evaluation for CNS infection, focal pathology,
                        or recurrent seizures; EEG or neurology consultation is guided by the clinical picture.</p>
                </div>
                <div class="flex justify-between mt-8">
                    <button class="btn btn-secondary" data-on-click="prevSlide()"><i class="fas fa-arrow-left"></i>
                        Previous</button>
                    <button class="btn" data-on-click="nextSlide()">Next <i class="fas fa-arrow-right"></i></button>
                </div>
            </div>
        </div>
    </div>

    <!-- Slide 14: Complications -->
    <div class="slide" id="slide14">
        <div class="container">
            <div class="header">
                <h1>Complications</h1>
                <p>What Can Go Wrong</p>
            </div>
            <div class="content">
                <h2 class="section-title">Prevention and Management</h2>
                <div class="grid grid-cols-2 gap-6">
                    <div class="bg-red-50 p-6 rounded-lg">
                        <h3 class="font-bold text-xl mb-3 text-red-800"><i
                                class="fas fa-exclamation-circle mr-2"></i>Acute Complications</h3>
                        <ul class="space-y-2 text-red-700">
                            <li><strong>Septic Shock:</strong> Hypotension, organ dysfunction</li>
                            <li><strong>ARDS:</strong> Acute respiratory distress syndrome</li>
                            <li><strong>AKI:</strong> Acute kidney injury from hypoperfusion</li>
                            <li><strong>DIC:</strong> Disseminated intravascular coagulation</li>
                        </ul>
                    </div>
                    <div class="bg-orange-50 p-6 rounded-lg">
                        <h3 class="font-bold text-xl mb-3 text-orange-800"><i class="fas fa-clock mr-2"></i>Delayed
                            Complications</h3>
                        <ul class="space-y-2 text-orange-700">
                            <li><strong>Antibiotic Resistance:</strong> From inappropriate use</li>
                            <li><strong>C. difficile Infection:</strong> From broad-spectrum antibiotics</li>
                            <li><strong>Organ Damage:</strong> From uncontrolled infection</li>
                            <li><strong>Chronic Fatigue:</strong> Post-viral syndrome</li>
                        </ul>
                    </div>
                </div>
                <div class="highlight-box mt-6">
                    <h3 class="font-bold text-lg"><i class="fas fa-shield-alt"></i> Prevention Strategies</h3>
                    <p>Early recognition, appropriate antibiotic stewardship, infection control measures, and
                        vaccination programs all help prevent complications.</p>
                </div>
                <div class="flex justify-between mt-8">
                    <button class="btn btn-secondary" data-on-click="prevSlide()"><i class="fas fa-arrow-left"></i>
                        Previous</button>
                    <button class="btn" data-on-click="nextSlide()">Next <i class="fas fa-arrow-right"></i></button>
                </div>
            </div>
        </div>
    </div>

    <!-- Slide 15: Disposition -->
    <div class="slide" id="slide15">
        <div class="container">
            <div class="header">
                <h1>Disposition Decisions</h1>
                <p>Who Goes Home vs Hospital</p>
            </div>
            <div class="content">
                <h2 class="section-title">Admission Criteria</h2>
                <div class="grid grid-cols-2 gap-6">
                    <div class="bg-red-50 p-6 rounded-lg border-l-4 border-red-500">
                        <h3 class="font-bold text-xl mb-3 text-red-800"><i class="fas fa-hospital mr-2"></i>Admission
                            Required</h3>
                        <ul class="space-y-2 text-red-700">
                            <li><strong>Sepsis or Septic Shock</strong></li>
                            <li><strong>Hemodynamically unstable</strong></li>
                            <li><strong>Altered mental status</strong></li>
                            <li><strong>Immunocompromised patients</strong></li>
                            <li><strong>Serious bacterial infection</strong></li>
                            <li><strong>Inability to tolerate oral intake</strong></li>
                        </ul>
                    </div>
                    <div class="bg-green-50 p-6 rounded-lg border-l-4 border-green-500">
                        <h3 class="font-bold text-xl mb-3 text-green-800"><i class="fas fa-home mr-2"></i>Safe for
                            Discharge</h3>
                        <ul class="space-y-2 text-green-700">
                            <li><strong>Viral infection likely</strong></li>
                            <li><strong>Clinically stable</strong></li>
                            <li><strong>Reliable follow-up</strong></li>
                            <li><strong>Oral intake adequate</strong></li>
                            <li><strong>Simple UTI or cellulitis</strong></li>
                            <li><strong>Return precautions given</strong></li>
                        </ul>
                    </div>
                </div>
                <div class="highlight-box mt-6 bg-blue-50 border-blue-500">
                    <h3 class="font-bold text-lg text-blue-800"><i class="fas fa-file-medical"></i> Discharge
                        Instructions</h3>
                    <p class="text-blue-700">Return immediately for worsening symptoms, persistent fever >3 days,
                        shortness of breath, chest pain, or inability to keep fluids down.</p>
                </div>
                <div class="flex justify-between mt-8">
                    <button class="btn btn-secondary" data-on-click="prevSlide()"><i class="fas fa-arrow-left"></i>
                        Previous</button>
                    <button class="btn" data-on-click="nextSlide()">Next <i class="fas fa-arrow-right"></i></button>
                </div>
            </div>
        </div>
    </div>

    <!-- Slide 16: Antimicrobial Stewardship -->
    <div class="slide" id="slide16">
        <div class="container">
            <div class="header">
                <h1>Antimicrobial Stewardship</h1>
                <p>Responsible Antibiotic Use</p>
            </div>
            <div class="content">
                <h2 class="section-title">Principles of Stewardship</h2>
                <div class="space-y-6">
                    <div class="bg-blue-50 p-6 rounded-lg">
                        <h3 class="font-bold text-xl mb-4 text-blue-800"><i class="fas fa-balance-scale mr-2"></i>Core
                            Principles</h3>
                        <div class="grid grid-cols-2 gap-4">
                            <ul class="space-y-2">
                                <li><strong>Right Drug:</strong> Narrowest spectrum effective</li>
                                <li><strong>Right Dose:</strong> Appropriate dosing</li>
                                <li><strong>Right Duration:</strong> Shortest effective course</li>
                                <li><strong>Right Indication:</strong> Antibiotics only when needed</li>
                            </ul>
                            <ul class="space-y-2">
                                <li><strong>De-escalation:</strong> Narrow when cultures available</li>
                                <li><strong>IV to PO:</strong> Switch when clinically appropriate</li>
                                <li><strong>Combination Therapy:</strong> Only when indicated</li>
                                <li><strong>Monitoring:</strong> Therapeutic drug monitoring</li>
                            </ul>
                        </div>
                    </div>
                    <div class="highlight-box bg-green-50 border-green-500">
                        <h3 class="font-bold text-lg text-green-800"><i class="fas fa-leaf"></i> Environmental Impact
                        </h3>
                        <p class="text-green-700">Antibiotic resistance affects the entire ecosystem. Responsible
                            prescribing protects both individual patients and public health.</p>
                    </div>
                </div>
                <div class="flex justify-between mt-8">
                    <button class="btn btn-secondary" data-on-click="prevSlide()"><i class="fas fa-arrow-left"></i>
                        Previous</button>
                    <button class="btn" data-on-click="nextSlide()">Next <i class="fas fa-arrow-right"></i></button>
                </div>
            </div>
        </div>
    </div>

    <!-- Slide 17: Prevention -->
    <div class="slide" id="slide17">
        <div class="container">
            <div class="header">
                <h1>Prevention</h1>
                <p>Vaccines and Hygiene</p>
            </div>
            <div class="content">
                <h2 class="section-title">Primary Prevention</h2>
                <div class="grid grid-cols-2 gap-6">
                    <div>
                        <h3 class="font-bold text-xl mb-3 text-blue-800"><i class="fas fa-syringe mr-2"></i>Vaccines
                        </h3>
                        <ul class="list-disc pl-5 space-y-2">
                            <li><strong>Influenza:</strong> Annual vaccination</li>
                            <li><strong>Pneumococcal:</strong> Follow the current adult CDC schedule, which often uses
                                PCV20 or PCV21, or PCV15 followed by PPSV23 in selected patients</li>
                            <li><strong>HPV:</strong> Prevents genital warts</li>
                            <li><strong>Hepatitis A/B:</strong> Travel and risk-based</li>
                            <li><strong>Typhoid:</strong> For travelers to endemic areas</li>
                        </ul>
                    </div>
                    <div>
                        <h3 class="font-bold text-xl mb-3 text-green-800"><i class="fas fa-hands mr-2"></i>Infection
                            Control</h3>
                        <ul class="list-disc pl-5 space-y-2">
                            <li><strong>Hand Hygiene:</strong> Most effective prevention</li>
                            <li><strong>Cough Etiquette:</strong> Cover mouth and nose</li>
                            <li><strong>Surface Cleaning:</strong> Disinfect high-touch areas</li>
                            <li><strong>Food Safety:</strong> Proper cooking and storage</li>
                            <li><strong>Safe Sex:</strong> Barrier protection</li>
                        </ul>
                    </div>
                </div>
                <div class="highlight-box mt-6">
                    <h3 class="font-bold text-lg"><i class="fas fa-users"></i> Herd Immunity</h3>
                    <p>Vaccination protects not only the individual but also vulnerable populations who cannot be
                        vaccinated, such as immunocompromised patients and infants.</p>
                </div>
                <div class="flex justify-between mt-8">
                    <button class="btn btn-secondary" data-on-click="prevSlide()"><i class="fas fa-arrow-left"></i>
                        Previous</button>
                    <button class="btn" data-on-click="nextSlide()">Next <i class="fas fa-arrow-right"></i></button>
                </div>
            </div>
        </div>
    </div>

    <!-- Slide 18: Quality Measures -->
    <div class="slide" id="slide18">
        <div class="container">
            <div class="header">
                <h1>Quality Measures</h1>
                <p>Measuring Excellence in Fever Management</p>
            </div>
            <div class="content">
                <h2 class="section-title">Performance Indicators</h2>
                <div class="space-y-6">
                    <div class="bg-blue-50 p-6 rounded-lg">
                        <h3 class="font-bold text-xl mb-4 text-blue-800"><i class="fas fa-chart-line mr-2"></i>Early
                            Sepsis Care Measures</h3>
                        <ul class="space-y-3 text-blue-700">
                            <li><strong>• Cultures and lactate:</strong> Obtain when sepsis is a real concern</li>
                            <li><strong>• Early antimicrobials:</strong> Prioritize prompt therapy for likely sepsis or septic shock</li>
                            <li><strong>• Repeat lactate:</strong> If initial lactate elevated</li>
                            <li><strong>• Resuscitation:</strong> Use fluids, perfusion reassessment, and vasopressors when indicated</li>
                        </ul>
                    </div>
                    <div class="bg-green-50 p-6 rounded-lg">
                        <h3 class="font-bold text-xl mb-4 text-green-800"><i class="fas fa-check-circle mr-2"></i>Other
                            Quality Metrics</h3>
                        <ul class="space-y-3 text-green-700">
                            <li><strong>• Time to antibiotics:</strong> Immediate for septic shock and without avoidable delay in likely sepsis</li>
                            <li><strong>• Blood culture contamination:</strong>
                                &lt;3%</li>
                            <li><strong>• Antibiotic de-escalation:</strong> Within 48-72 hours</li>
                            <li><strong>• Appropriate discharge:</strong> Return visit rate &lt;5%</li>
                        </ul>
                    </div>
                </div>
                <div class="flex justify-between mt-8">
                    <button class="btn btn-secondary" data-on-click="prevSlide()"><i class="fas fa-arrow-left"></i>
                        Previous</button>
                    <button class="btn" data-on-click="nextSlide()">Next <i class="fas fa-arrow-right"></i></button>
                </div>
            </div>
        </div>
    </div>

    <!-- Slide 19: Case Studies -->
    <div class="slide" id="slide19">
        <div class="container">
            <div class="header">
                <h1>Case Studies</h1>
                <p>Real-World Applications</p>
            </div>
            <div class="content">
                <h2 class="section-title">Clinical Scenarios</h2>
                <div class="space-y-6">
                    <div class="bg-red-50 p-6 rounded-lg">
                        <h3 class="font-bold text-xl mb-3 text-red-800"><i class="fas fa-user-md mr-2"></i>Case 1:
                            Sepsis Recognition</h3>
                        <p class="mb-3"><strong>Scenario:</strong> 65-year-old with fever, confusion, tachycardia, and
                            systolic blood pressure of 92 mmHg. No localizing symptoms.</p>
                        <p class="mb-3"><strong>Key Finding:</strong> qSOFA score of 2 (altered mental status +
                            systolic blood pressure ≤100 mmHg).</p>
                        <p class="text-red-700"><strong>Action:</strong> Immediate antibiotics, fluids, ICU admission.
                            Blood cultures positive for E. coli UTI.</p>
                        <p class="text-blue-700 font-semibold">Lesson: Early sepsis recognition saves lives.</p>
                    </div>
                    <div class="bg-green-50 p-6 rounded-lg">
                        <h3 class="font-bold text-xl mb-3 text-green-800"><i class="fas fa-female mr-2"></i>Case 2:
                            Viral Illness</h3>
                        <p class="mb-3"><strong>Scenario:</strong> 28-year-old with fever, cough, myalgias. Recent flu
                            exposure.</p>
                        <p class="mb-3"><strong>Key Finding:</strong> Normal exam, no respiratory distress.</p>
                        <p class="text-green-700"><strong>Action:</strong> Supportive care, influenza testing positive,
                            oseltamivir prescribed.</p>
                        <p class="text-blue-700 font-semibold">Lesson: Viral infections are common - avoid unnecessary
                            antibiotics.</p>
                    </div>
                </div>
                <div class="flex justify-between mt-8">
                    <button class="btn btn-secondary" data-on-click="prevSlide()"><i class="fas fa-arrow-left"></i>
                        Previous</button>
                    <button class="btn" data-on-click="nextSlide()">Next <i class="fas fa-arrow-right"></i></button>
                </div>
            </div>
        </div>
    </div>

    <!-- Slide 20: Special Populations -->
    <div class="slide" id="slide20">
        <div class="container">
            <div class="header">
                <h1>Special Populations</h1>
                <p>Unique Considerations</p>
            </div>
            <div class="content">
                <h2 class="section-title">High-Risk Groups</h2>
                <div class="grid grid-cols-2 gap-6">
                    <div class="bg-red-50 p-6 rounded-lg border-l-4 border-red-500">
                        <h3 class="font-bold text-xl mb-3 text-red-800"><i
                                class="fas fa-user-shield mr-2"></i>Immunocompromised Patients</h3>
                        <ul class="space-y-2 text-red-700">
                            <li><strong>Neutropenic fever:</strong> Immediate antibiotics required</li>
                            <li><strong>Broad-spectrum coverage:</strong> Consider Pseudomonas, MRSA</li>
                            <li><strong>Fungal infections:</strong> High suspicion in prolonged neutropenia</li>
                            <li><strong>CMV, EBV:</strong> Consider in transplant patients</li>
                            <li><strong>PCP prophylaxis:</strong> Check in HIV/AIDS patients</li>
                        </ul>
                    </div>
                    <div class="bg-orange-50 p-6 rounded-lg border-l-4 border-orange-500">
                        <h3 class="font-bold text-xl mb-3 text-orange-800"><i class="fas fa-baby mr-2"></i>Elderly
                            Patients</h3>
                        <ul class="space-y-2 text-orange-700">
                            <li><strong>Atypical presentations:</strong> May lack classic fever</li>
                            <li><strong>Delirium:</strong> Common first sign of infection</li>
                            <li><strong>UTI:</strong> Most common source in elderly</li>
                            <li><strong>Pneumonia:</strong> High mortality, early antibiotics</li>
                            <li><strong>Medication effects:</strong> Review for fever-causing drugs</li>
                        </ul>
                    </div>
                </div>
                <div class="highlight-box mt-6 bg-blue-50 border-blue-500">
                    <h3 class="font-bold text-lg text-blue-800"><i class="fas fa-exclamation-circle"></i> Critical Alert
                    </h3>
                    <p class="text-blue-700">Immunocompromised and elderly patients require aggressive evaluation. Do
                        not delay antibiotics in neutropenic fever or sepsis.</p>
                </div>
                <div class="flex justify-between mt-8">
                    <button class="btn btn-secondary" data-on-click="prevSlide()"><i class="fas fa-arrow-left"></i>
                        Previous</button>
                    <button class="btn" data-on-click="nextSlide()">Next <i class="fas fa-arrow-right"></i></button>
                </div>
            </div>
        </div>
    </div>

    <!-- Slide 21: Advanced Considerations -->
    <div class="slide" id="slide21">
        <div class="container">
            <div class="header">
                <h1>Advanced Considerations</h1>
                <p>Complex Scenarios</p>
            </div>
            <div class="content">
                <h2 class="section-title">Challenging Cases</h2>
                <div class="space-y-6">
                    <div class="bg-purple-50 p-6 rounded-lg">
                        <h3 class="font-bold text-xl mb-3 text-purple-800"><i class="fas fa-vial mr-2"></i>Drug Fever
                        </h3>
                        <ul class="space-y-2 text-purple-700">
                            <li><strong>Common culprits:</strong> Beta-lactams, sulfonamides, anticonvulsants</li>
                            <li><strong>Timing:</strong> Usually 7-10 days after starting medication</li>
                            <li><strong>Features:</strong> Eosinophilia, rash, resolution after stopping drug</li>
                            <li><strong>Management:</strong> Discontinue suspected agent, monitor resolution</li>
                        </ul>
                    </div>
                    <div class="bg-indigo-50 p-6 rounded-lg">
                        <h3 class="font-bold text-xl mb-3 text-indigo-800"><i
                                class="fas fa-syringe mr-2"></i>Post-Procedural Fever</h3>
                        <ul class="space-y-2 text-indigo-700">
                            <li><strong>Early (&lt;48h):</strong> Usually inflammatory response</li>
                            <li><strong>Late (>48h):</strong> Consider infection</li>
                            <li><strong>Sources:</strong> Surgical site, line infection, UTI</li>
                            <li><strong>Workup:</strong> Blood cultures, imaging, wound inspection</li>
                        </ul>
                    </div>
                    <div class="bg-teal-50 p-6 rounded-lg">
                        <h3 class="font-bold text-xl mb-3 text-teal-800"><i
                                class="fas fa-heartbeat mr-2"></i>Hyperthermia vs Fever</h3>
                        <ul class="space-y-2 text-teal-700">
                            <li><strong>Fever:</strong> Set point elevation, responds to antipyretics</li>
                            <li><strong>Hyperthermia:</strong> Set point normal, no response to antipyretics</li>
                            <li><strong>Causes:</strong> Heat stroke, malignant hyperthermia, serotonin syndrome</li>
                            <li><strong>Treatment:</strong> Active cooling, not antipyretics</li>
                        </ul>
                    </div>
                </div>
                <div class="flex justify-between mt-8">
                    <button class="btn btn-secondary" data-on-click="prevSlide()"><i class="fas fa-arrow-left"></i>
                        Previous</button>
                    <button class="btn" data-on-click="nextSlide()">Next <i class="fas fa-arrow-right"></i></button>
                </div>
            </div>
        </div>
    </div>

    <!-- Slide 22: Summary -->
    <div class="slide" id="slide22">
        <div class="container">
            <div class="header">
                <h1>Summary</h1>
                <p>Mastering Adult Fever Evaluation</p>
            </div>
            <div class="content">
                <h2 class="section-title">Key Takeaways</h2>
                <div class="grid grid-cols-3 gap-4 mb-6">
                    <div class="bg-orange-50 p-4 rounded-lg text-center">
                        <i class="fas fa-search text-3xl text-orange-600 mb-2"></i>
                        <h3 class="font-bold text-orange-800">Systematic Approach</h3>
                        <p class="text-sm text-orange-700">ABC's, vital signs, focused history</p>
                    </div>
                    <div class="bg-red-50 p-4 rounded-lg text-center">
                        <i class="fas fa-exclamation-triangle text-3xl text-red-600 mb-2"></i>
                        <h3 class="font-bold text-red-800">Red Flags</h3>
                        <p class="text-sm text-red-700">Sepsis, immunocompromised, elderly</p>
                    </div>
                    <div class="bg-blue-50 p-4 rounded-lg text-center">
                        <i class="fas fa-pills text-3xl text-blue-600 mb-2"></i>
                        <h3 class="font-bold text-blue-800">Targeted Treatment</h3>
                        <p class="text-sm text-blue-700">Antibiotics only when indicated</p>
                    </div>
                </div>
                <div class="bg-gray-50 p-6 rounded-lg">
                    <h3 class="font-bold text-xl mb-4 text-gray-800"><i class="fas fa-graduation-cap mr-2"></i>Your
                        Fever Mastery Checklist</h3>
                    <div class="grid grid-cols-2 gap-4 text-sm">
                        <ul class="space-y-1">
                            <li><i class="fas fa-check text-green-600 mr-2"></i>Complete assessment (ABC's, vitals)</li>
                            <li><i class="fas fa-check text-green-600 mr-2"></i>Focused history taking</li>
                            <li><i class="fas fa-check text-green-600 mr-2"></i>Appropriate diagnostic workup</li>
                            <li><i class="fas fa-check text-green-600 mr-2"></i>Sepsis recognition</li>
                        </ul>
                        <ul class="space-y-1">
                            <li><i class="fas fa-check text-green-600 mr-2"></i>Targeted antibiotic therapy</li>
                            <li><i class="fas fa-check text-green-600 mr-2"></i>Special population considerations</li>
                            <li><i class="fas fa-check text-green-600 mr-2"></i>Appropriate disposition</li>
                            <li><i class="fas fa-check text-green-600 mr-2"></i>Antimicrobial stewardship</li>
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
                <h2 class="section-title">What is the most appropriate initial action for a febrile patient with altered
                    mental status and tachycardia?</h2>
                <div class="space-y-3 mt-6">
                    <div class="quiz-option" data-on-click="selectQuizAnswer(this, 0, 1)">
                        <span class="font-bold mr-3">A.</span>
                        <div>Obtain chest X-ray</div>
                    </div>
                    <div class="quiz-option" data-on-click="selectQuizAnswer(this, 1, 1)">
                        <span class="font-bold mr-3">B.</span>
                        <div>Start IV fluids and antibiotics immediately</div>
                    </div>
                    <div class="quiz-option" data-on-click="selectQuizAnswer(this, 2, 1)">
                        <span class="font-bold mr-3">C.</span>
                        <div>Wait for complete blood count results</div>
                    </div>
                    <div class="quiz-option" data-on-click="selectQuizAnswer(this, 3, 1)">
                        <span class="font-bold mr-3">D.</span>
                        <div>Obtain urinalysis only</div>
                    </div>
                </div>
                <div id="quizExplanation1" class="quiz-explanation mt-6" style="display: none;">
                    <h4>Correct! Start IV fluids and antibiotics immediately</h4>
                    <p>Correct. A febrile patient with altered mental status and hemodynamic concern should be treated as
                        a possible serious infection or sepsis while the source is evaluated. Tachycardia alone is not a
                        qSOFA criterion, but this presentation still warrants prompt IV fluids, labs, cultures as
                        appropriate, and early antibiotics when infection is likely.</p>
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
                <h2 class="section-title">A 75-year-old nursing home resident presents with fever and confusion. What is
                    the most likely source?</h2>
                <div class="space-y-3 mt-6">
                    <div class="quiz-option" data-on-click="selectQuizAnswer(this, 0, 2)">
                        <span class="font-bold mr-3">A.</span>
                        <div>Influenza</div>
                    </div>
                    <div class="quiz-option" data-on-click="selectQuizAnswer(this, 1, 2)">
                        <span class="font-bold mr-3">B.</span>
                        <div>Urinary tract infection</div>
                    </div>
                    <div class="quiz-option" data-on-click="selectQuizAnswer(this, 2, 2)">
                        <span class="font-bold mr-3">C.</span>
                        <div>Pneumonia</div>
                    </div>
                    <div class="quiz-option" data-on-click="selectQuizAnswer(this, 3, 2)">
                        <span class="font-bold mr-3">D.</span>
                        <div>Any of the above</div>
                    </div>
                </div>
                <div id="quizExplanation2" class="quiz-explanation mt-6" style="display: none;">
                    <h4>Correct! Any of the above</h4>
                    <p>Correct. Elderly patients with fever often present with atypical symptoms like confusion. UTI,
                        pneumonia, and influenza are all common causes in this population.</p>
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
                <h2 class="section-title">Which antibiotic should be avoided in patients with recent Clostridioides
                    difficile infection?</h2>
                <div class="space-y-3 mt-6">
                    <div class="quiz-option" data-on-click="selectQuizAnswer(this, 0, 3)">
                        <span class="font-bold mr-3">A.</span>
                        <div>Amoxicillin</div>
                    </div>
                    <div class="quiz-option" data-on-click="selectQuizAnswer(this, 1, 3)">
                        <span class="font-bold mr-3">B.</span>
                        <div>Ciprofloxacin</div>
                    </div>
                    <div class="quiz-option" data-on-click="selectQuizAnswer(this, 2, 3)">
                        <span class="font-bold mr-3">C.</span>
                        <div>Azithromycin</div>
                    </div>
                    <div class="quiz-option" data-on-click="selectQuizAnswer(this, 3, 3)">
                        <span class="font-bold mr-3">D.</span>
                        <div>All fluoroquinolones</div>
                    </div>
                </div>
                <div id="quizExplanation3" class="quiz-explanation mt-6" style="display: none;">
                    <h4>Correct! All fluoroquinolones</h4>
                    <p>Correct. Fluoroquinolones like ciprofloxacin are a major risk factor for C. difficile infection.
                        They should be avoided in patients with recent C. difficile infection.</p>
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
                <h2 class="section-title">What is the most common cause of community-acquired pneumonia requiring
                    hospitalization?</h2>
                <div class="space-y-3 mt-6">
                    <div class="quiz-option" data-on-click="selectQuizAnswer(this, 0, 4)">
                        <span class="font-bold mr-3">A.</span>
                        <div>Streptococcus pneumoniae</div>
                    </div>
                    <div class="quiz-option" data-on-click="selectQuizAnswer(this, 1, 4)">
                        <span class="font-bold mr-3">B.</span>
                        <div>Mycoplasma pneumoniae</div>
                    </div>
                    <div class="quiz-option" data-on-click="selectQuizAnswer(this, 2, 4)">
                        <span class="font-bold mr-3">C.</span>
                        <div>Chlamydophila pneumoniae</div>
                    </div>
                    <div class="quiz-option" data-on-click="selectQuizAnswer(this, 3, 4)">
                        <span class="font-bold mr-3">D.</span>
                        <div>Legionella pneumophila</div>
                    </div>
                </div>
                <div id="quizExplanation4" class="quiz-explanation mt-6" style="display: none;">
                    <h4>Correct! Streptococcus pneumoniae</h4>
                    <p>Correct. Streptococcus pneumoniae remains the most common bacterial cause of community-acquired
                        pneumonia requiring hospitalization, especially in elderly patients.</p>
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
                <h2 class="section-title">A patient returns 48 hours after discharge with persistent fever. What should
                    you suspect?</h2>
                <div class="space-y-3 mt-6">
                    <div class="quiz-option" data-on-click="selectQuizAnswer(this, 0, 5)">
                        <span class="font-bold mr-3">A.</span>
                        <div>Treatment failure</div>
                    </div>
                    <div class="quiz-option" data-on-click="selectQuizAnswer(this, 1, 5)">
                        <span class="font-bold mr-3">B.</span>
                        <div>Antibiotic resistance</div>
                    </div>
                    <div class="quiz-option" data-on-click="selectQuizAnswer(this, 2, 5)">
                        <span class="font-bold mr-3">C.</span>
                        <div>Complication of original infection</div>
                    </div>
                    <div class="quiz-option" data-on-click="selectQuizAnswer(this, 3, 5)">
                        <span class="font-bold mr-3">D.</span>
                        <div>All of the above</div>
                    </div>
                </div>
                <div id="quizExplanation5" class="quiz-explanation mt-6" style="display: none;">
                    <h4>Correct! All of the above</h4>
                    <p>Correct. Persistent fever after discharge could indicate treatment failure, antibiotic
                        resistance, or complications like abscess formation. Re-evaluation is essential.</p>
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
                <p>Adult Fever Evaluation - References & Final Assessment</p>
            </div>
            <div class="content">
                <h2 class="section-title">Key Guidelines and Studies</h2>
                <div class="grid grid-cols-2 gap-6 mb-8">
                    <div class="bg-blue-50 p-4 rounded-lg">
                        <h4 class="font-bold text-blue-800">Source-Specific Adult Infection Guidance</h4>
                        <ul class="space-y-1 text-sm">
                            <li>• Adult CAP and common-source treatment guidance</li>
                            <li>• Antimicrobial stewardship principles</li>
                            <li>• Drug fever and noninfectious fever evaluation</li>
                        </ul>
                    </div>
                    <div class="bg-green-50 p-4 rounded-lg">
                        <h4 class="font-bold text-green-800">Sepsis and Prevention Updates</h4>
                        <ul class="space-y-1 text-sm">
                            <li>• Hour-1 sepsis priorities with reassessment</li>
                            <li>• Antibiotic resistance and vaccination prevention</li>
                            <li>• Source control and stewardship over rigid legacy bundles</li>
                        </ul>
                    </div>
                </div>

                <div class="text-center">
                    <div class="bg-green-50 p-8 rounded-lg mb-6">
                        <i class="fas fa-trophy text-6xl text-green-600 mb-4"></i>
                        <h2 class="text-2xl font-bold text-green-800 mb-2">Congratulations!</h2>
                        <p class="text-lg text-green-700">You have successfully completed the Evaluation of Adult Fever
                            course.</p>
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
        let currentSlide = 1;
        const totalSlides = 28;
        let currentQuestion = 0;

        const questions = [
            {
                question: "What is the primary goal of this AdultFever course?",
                options: ["To provide comprehensive medical education", "To test your knowledge", "To complete the curriculum", "To earn certification"],
                correct: 0,
                explanation: "Correct. This course is designed to provide comprehensive education on adultfever for medical professionals."
            },
            {
                question: "Which of the following is essential for patient care?",
                options: ["Evidence-based practice", "Following guidelines", "Both A and B", "Neither"],
                correct: 2,
                explanation: "Correct. Both evidence-based practice and following current guidelines are essential for quality patient care."
            }
        ];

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

        function prevSlide() {
            if (currentSlide > 1) showSlide(currentSlide - 1);
        }

        function selectQuizAnswer(element, selectedIndex, questionNumber) {
            const options = element.parentNode.querySelectorAll('.quiz-option');
            const correctAnswers = [1, 3, 3, 0, 3]; // Correct answers for questions 1-5 (0-indexed: B, D, D, A, D)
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

        function closeAuthorBox() {
            document.getElementById('author-box').style.display = 'none';
        }

        function showCopyrightInfo() {
            alert('© 2026 Emergency Medicine Education Platform\n\nAll content is for educational purposes only and is not intended as medical advice.\n\nCreated by AAliMD 🇸🇦\n\nReferences and guidelines cited are current as of 2026.');
        }

        function resetPresentation() {
            const authorBox = document.getElementById('author-box');
            if (authorBox) authorBox.style.display = 'flex';
            showSlide(1);
        }



        // Ensure DOM is fully loaded and restore theme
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
        });
    </script>
</body>

</html>
