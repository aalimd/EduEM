<?php
// DEMO COURSE - No authentication required
// This is a free demo version that allows users to try the course before registering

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


// Initialize session for demo purposes (optional, for tracking demo views)
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// =====================================================
// COURSE CONFIGURATION - CUSTOMIZE THESE
// =====================================================
$courseTitle = 'Essential Abdominal Pain Evaluation';
$courseSubtitle = 'Clinical Assessment & Management (DEMO)';
$courseId = (int) ($course_id ?? 0);
$authorName = 'AAliMD';
$courseYear = '2025';
?><!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=5.0, user-scalable=yes">
    <meta name="csrf-token" content="">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="format-detection" content="telephone=no">
    <title>FREE DEMO: <?php echo htmlspecialchars($courseTitle); ?> - Try Before You Buy</title>
    <!-- Font Awesome 6 -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <!-- Google Fonts: Inter -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <!-- Tailwind CSS -->
    <link rel="stylesheet" href="../../css/tailwind.min.css">
    <script nonce="<?php echo $cspNonce; ?>" src="../../assets/script.js?v=2.4"></script>
    <style>
        /* CSS Custom Properties for theming */
        :root {
            --primary: #14b8a6;
            /* Bright Teal for Abdominal Pain theme */
            --secondary: #2dd4bf;
            --success: #22c55e;
            --warning: #f59e0b;
            --info: #06b6d4;
            --light: #fefefe;
            --dark: #0f172a;
            --accent: #8b5cf6;
            --course-id: 0;
            /* Demo course - no database ID */
        }

        /* Demo course - no database ID */

        /* DARK MODE STYLES */
        html.dark-mode {
            background: linear-gradient(135deg, #0f172a 0%, #1e293b 100%);
        }

        .dark-mode body {
            background-color: var(--dark);
            color: #f8fafc;
        }

        .dark-mode .container {
            background: #1e293b;
            color: #f8fafc;
        }

        .dark-mode .header {
            background: linear-gradient(135deg, #0f766e, #155e75);
        }

        .dark-mode .section-title {
            color: #2dd4bf;
            border-left-color: #2dd4bf;
        }

        .dark-mode .icon-card {
            background: #334155;
            border-color: #475569;
        }

        .dark-mode .icon-card:hover {
            background: #1e293b;
            border-color: #2dd4bf;
            box-shadow: 0 12px 24px rgba(45, 212, 191, 0.15);
        }

        .dark-mode .icon-card h3,
        .dark-mode .icon-card p {
            color: #f8fafc;
        }

        .dark-mode .btn {
            background: #0d9488;
            color: white;
        }

        .dark-mode .btn:hover {
            background: #14b8a6;
        }

        .dark-mode .btn-secondary {
            background: #334155;
            color: #f8fafc;
        }

        .dark-mode .btn-secondary:hover {
            background: #475569;
        }

        .dark-mode .highlight-box {
            background: rgba(15, 118, 110, 0.15);
            border-left-color: #2dd4bf;
            color: #f8fafc;
        }

        .dark-mode .quiz-option {
            background: #334155;
            border-color: #475569;
            color: #f8fafc;
        }

        .dark-mode .quiz-option:hover {
            border-color: #2dd4bf;
            background: #1e293b;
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

        /* Dynamic Content Dark Mode Fixes */
        .dark-mode .bg-red-100 {
            background-color: rgba(127, 29, 29, 0.3) !important;
            border-color: #ef4444 !important;
        }

        .dark-mode .text-red-700 {
            color: #fca5a5 !important;
        }

        .dark-mode .border-red-500 {
            border-color: #ef4444 !important;
        }

        .dark-mode .quiz-explanation h4 {
            color: #67e8f9 !important;
        }

        /* --- COMPREHENSIVE DARK MODE OVERRIDES --- */

        /* 1. General Backgrounds for Cards (bg-white replacements) */
        .dark-mode .bg-white {
            background-color: #1e293b !important;
            color: #f8fafc !important;
        }

        .dark-mode .bg-white .text-gray-600,
        .dark-mode .bg-white .text-gray-700,
        .dark-mode .bg-white .text-gray-800 {
            color: #cbd5e1 !important;
            /* Slate 300 */
        }

        /* 2. Unified Card Styles for various colors (ACR, Checklists, Case Studies) */
        /* Blue-based cards */
        .dark-mode .bg-blue-50 {
            background-color: rgba(30, 58, 138, 0.3) !important;
            /* Blue 900 transparent */
            border: 1px solid #3b82f6 !important;
        }

        .dark-mode .text-blue-800,
        .dark-mode .text-blue-900 {
            color: #93c5fd !important;
        }

        /* Blue 300 */
        .dark-mode .text-blue-700 {
            color: #60a5fa !important;
        }

        /* Blue 400 */
        .dark-mode .text-blue-600 {
            color: #3b82f6 !important;
        }

        /* Blue 500 */

        /* Green-based cards */
        .dark-mode .bg-green-50 {
            background-color: rgba(20, 83, 45, 0.3) !important;
            /* Green 900 transparent */
            border: 1px solid #22c55e !important;
        }

        .dark-mode .text-green-800,
        .dark-mode .text-green-900 {
            color: #86efac !important;
        }

        /* Green 300 */
        .dark-mode .text-green-700 {
            color: #4ade80 !important;
        }

        /* Green 400 */
        .dark-mode .text-green-600 {
            color: #22c55e !important;
        }

        /* Green 500 */

        /* Red/Orange/Yellow (Warnings/Pitfalls) */
        .dark-mode .bg-red-50 {
            background-color: rgba(127, 29, 29, 0.3) !important;
            border-color: #ef4444 !important;
        }

        .dark-mode .text-red-800 {
            color: #fca5a5 !important;
        }

        /* Red 300 */
        .dark-mode .text-red-700 {
            color: #f87171 !important;
        }

        /* Red 400 */

        .dark-mode .bg-yellow-50 {
            background-color: rgba(113, 63, 18, 0.3) !important;
            border-color: #eab308 !important;
        }

        .dark-mode .text-yellow-800 {
            color: #fde047 !important;
        }

        /* Yellow 300 */
        .dark-mode .text-yellow-700 {
            color: #facc15 !important;
        }

        /* Yellow 400 */

        .dark-mode .bg-orange-50 {
            background-color: rgba(124, 45, 18, 0.3) !important;
            border-color: #f97316 !important;
        }

        .dark-mode .text-orange-800 {
            color: #fdba74 !important;
        }

        /* Orange 300 */
        .dark-mode .text-orange-700 {
            color: #fb923c !important;
        }

        /* Orange 400 */

        /* Purple/Pink/Indigo/Teal (Special Populations, etc) */
        .dark-mode .bg-purple-50 {
            background-color: rgba(88, 28, 135, 0.3) !important;
            border: 1px solid #a855f7 !important;
        }

        .dark-mode .text-purple-800 {
            color: #d8b4fe !important;
        }

        /* Purple 300 */

        .dark-mode .bg-pink-50 {
            background-color: rgba(131, 24, 67, 0.3) !important;
            border: 1px solid #ec4899 !important;
        }

        .dark-mode .text-pink-800 {
            color: #f9a8d4 !important;
        }

        /* Pink 300 */

        .dark-mode .bg-indigo-50 {
            background-color: rgba(49, 46, 129, 0.3) !important;
            border: 1px solid #6366f1 !important;
        }

        .dark-mode .text-indigo-800 {
            color: #a5b4fc !important;
        }

        /* Indigo 300 */

        .dark-mode .bg-teal-50 {
            background-color: rgba(19, 78, 74, 0.3) !important;
            border: 1px solid #14b8a6 !important;
        }

        .dark-mode .text-teal-800 {
            color: #5eead4 !important;
        }

        /* Teal 300 */

        .dark-mode .bg-gray-50 {
            background-color: #1e293b !important;
            border: 1px solid #475569 !important;
        }

        .dark-mode .text-gray-800 {
            color: #e2e8f0 !important;
        }

        .dark-mode .text-gray-700 {
            color: #cbd5e1 !important;
        }

        .dark-mode .text-gray-600 {
            color: #94a3b8 !important;
        }

        /* 3. Specific Sections Overrides */
        /* Fix Checklists/Lists text color inside colored boxes */
        .dark-mode .bg-blue-50 ul li span,
        .dark-mode .bg-green-50 ul li span,
        .dark-mode .bg-purple-50 ul li,
        .dark-mode .bg-pink-50 ul li,
        .dark-mode .bg-indigo-50 ul li,
        .dark-mode .bg-teal-50 ul li {
            color: #e2e8f0 !important;
        }

        .dark-mode strong {
            color: white !important;
        }

        /* Fix ACR Criteria Icons */
        .dark-mode .fa-x-ray.text-gray-700 {
            color: #cbd5e1 !important;
        }

        .dark-mode .fa-ultrasound.text-blue-700 {
            color: #60a5fa !important;
        }

        .dark-mode .fa-laptop-medical.text-red-700 {
            color: #f87171 !important;
        }

        .dark-mode .fa-magnet.text-purple-700 {
            color: #c084fc !important;
        }

        /* Fix Slide 3: Initial Approach History & Vitals List */
        .dark-mode .space-y-3.text-gray-700 {
            color: #cbd5e1 !important;
        }

        /* Gradient Backgrounds */
        .dark-mode .bg-gradient-to-br {
            background: linear-gradient(135deg, rgba(6, 78, 59, 0.3), rgba(17, 94, 89, 0.3)) !important;
            border-color: #059669 !important;
        }

        .dark-mode .text-emerald-700 {
            color: #6ee7b7 !important;
        }

        .dark-mode .text-emerald-900 {
            color: #a7f3d0 !important;
        }

        .icon-card:hover {
            box-shadow: 0 12px 24px rgba(13, 148, 136, 0.15);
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
            background: var(--secondary);
            box-shadow: 0 4px 15px rgba(13, 148, 136, 0.3);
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

        /* Slide counter */
        .slide-counter {
            position: fixed;
            top: 20px;
            right: 20px;
            background: rgba(255, 255, 255, 0.95);
            padding: 0.75rem 1.25rem;
            border-radius: 25px;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.15);
            z-index: 999;
            font-weight: 600;
            color: var(--primary);
            font-size: 0.9rem;
            border: 2px solid rgba(20, 184, 166, 0.2);
        }

        /* Responsive optimizations */
        @media (max-width: 1024px) {
            .container {
                max-width: 95%;
            }
        }

        @media (max-width: 768px) {
            .slide-counter {
                top: 10px;
                right: 10px;
                padding: 0.5rem 1rem;
                font-size: 0.8rem;
            }

            .demo-banner {
                background: linear-gradient(to right, #10b981, #14b8a6, #06b6d4);
                color: white;
                padding: 1.25rem;
                border-radius: 0.75rem;
                margin-bottom: 2rem;
                box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1), 0 2px 4px -1px rgba(0, 0, 0, 0.06);
                overflow: hidden;
                border: 2px solid rgba(52, 211, 153, 0.5);
                position: relative;
            }

            .demo-banner .banner-bg-1 {
                position: absolute;
                inset: 0;
                background: linear-gradient(to right, rgba(5, 150, 105, 0.2), rgba(8, 145, 178, 0.2));
            }

            .container {
                margin: 0.5rem;
                border-radius: 12px;
            }

            .header {
                padding: 2rem 1.5rem;
            }

            .content {
                padding: 1.5rem;
            }

            .icon-container {
                grid-template-columns: 1fr;
                gap: 1rem;
            }

            .btn,
            .btn-secondary {
                width: 100%;
                justify-content: center;
                min-height: 48px;
                padding: 12px 16px;
                touch-action: manipulation;
                -webkit-tap-highlight-color: transparent;
            }
        }

        @media (max-width: 480px) {
            .slide {
                padding: 1rem 0.5rem;
                padding-bottom: 80px;
            }

            .header {
                padding: 1.5rem 1rem;
            }

            .header h1 {
                font-size: 1.5rem;
            }

            .header p {
                font-size: 0.9rem;
            }

            .content {
                padding: 1rem;
            }

            .section-title {
                font-size: 1.25rem;
                margin-bottom: 1rem;
            }

            .icon-card {
                padding: 1rem;
            }

            .icon-card i {
                font-size: 2.5rem;
            }

            /* Extra small screens - further optimize button positions */
            .complete-btn {
                min-width: 100px;
                height: 36px;
                font-size: 0.7rem;
                padding: 0 12px;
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

            .slide-counter {
                font-size: 0.7rem;
                padding: 0.4rem 0.8rem;
            }
        }

        /* Cross-browser compatibility */
        @supports not (display: grid) {
            .icon-container {
                display: flex;
                flex-wrap: wrap;
            }

            .icon-card {
                flex: 1 1 200px;
                min-width: 200px;
            }
        }

        /* Safari specific fixes */
        @media not all and (min-resolution: 0.001dpcm) {
            @supports (-webkit-appearance: none) {
                .slide {
                    -webkit-transform: translateZ(0);
                    transform: translateZ(0);
                }
            }
        }

        /* Firefox specific optimizations */
        @-moz-document url-prefix() {
            .container {
                will-change: auto;
            }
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
            border-color: #dc2626;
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
                grid-template-columns: repeat(auto-fit, minmax(150px, 1fr));
            }

            .flex.justify-between {
                flex-direction: column;
                gap: 1rem;
            }

            .btn,
            .btn-secondary {
                width: 100%;
                justify-content: center;
                min-height: 48px;
                padding: 12px 16px;
                touch-action: manipulation;
                -webkit-tap-highlight-color: transparent;
            }

            /* Improve link handling for mobile */
            a {
                display: inline-block;
                padding: 8px 12px;
                min-height: 44px;
                min-width: 44px;
                touch-action: manipulation;
                -webkit-tap-highlight-color: rgba(0, 0, 0, 0);
                text-decoration: none;
                position: relative;
                z-index: 1;
            }

            /* Special handling for icon cards to make them more touch-friendly */
            .icon-card {
                padding: 16px;
                min-height: 120px;
                display: flex;
                flex-direction: column;
                justify-content: center;
                align-items: center;
                cursor: pointer;
                touch-action: manipulation;
            }

            /* Make quiz options larger for mobile */
            .quiz-option {
                padding: 16px;
                min-height: 60px;
                display: flex;
                align-items: center;
                touch-action: manipulation;
            }

            /* Reposition buttons for mobile to avoid navigation interference */
            .complete-btn {
                bottom: auto;
                top: 10px;
                left: auto;
                right: 10px;
                transform: none;
                width: auto;
                min-width: 120px;
                height: 40px;
                font-size: 0.75rem;
                padding: 0 14px;
                border-radius: 20px;
            }

            .complete-btn span {
                display: none;
            }

            .complete-btn i {
                margin: 0;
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

            .home-btn {
                bottom: auto;
                top: 60px;
                right: 10px;
                width: 45px;
                height: 45px;
                font-size: 1.2rem;
            }

            .copyright-btn {
                bottom: auto;
                top: 60px;
                right: 65px;
                width: 45px;
                height: 45px;
                font-size: 1rem;
            }

            .forum-btn {
                bottom: auto;
                top: 60px;
                right: 120px;
                width: 45px;
                height: 45px;
                font-size: 1rem;
            }

            /* Adjust slide counter position to avoid button overlap */
            .slide-counter {
                top: 10px;
                right: auto;
                left: 50%;
                transform: translateX(-50%);
                font-size: 0.75rem;
                padding: 0.5rem 1rem;
            }

            /* Theme Toggle Button Mobile */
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
        }

        /* Theme Toggle Button Desktop */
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
            background: #1e293b;
        }

        /* Ensure navigation buttons in slides are accessible */
        .flex.justify-between {
            margin-bottom: 20px;
            padding-bottom: 10px;
        }

        /* Add safe area for bottom navigation */
        .slide {
            padding-bottom: 80px;
        }

        /* Make author box links larger */
        .author-box a {
            display: inline-block;
            padding: 4px 8px;
            min-height: 32px;
            min-width: 32px;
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
            text-decoration: none;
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
    </style>

    <link rel="stylesheet" href="../../css/style.css">
    <link rel="stylesheet" href="../../css/course_style.css">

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
    <script nonce="<?php echo $cspNonce; ?>">
        const CURRENT_COURSE_ID = <?php echo $courseId; ?>; // Demo course - no database ID

        // Cache DOM elements for performance (early initialization)
        let slideCounterEl = null;
        let currentSlideNumEl = null;
        let totalSlidesNumEl = null;
        let progressFillEl = null;

        // Initialize cached elements after DOM loads
        function initCache() {
            slideCounterEl = document.getElementById('slideCounter');
            currentSlideNumEl = document.getElementById('currentSlideNum');
            totalSlidesNumEl = document.getElementById('totalSlidesNum');
            progressFillEl = document.querySelector('.progress-fill');
        }

        // Update slide counter - optimized version (early definition)
        function updateSlideCounter() {
            try {
                if (!currentSlideNumEl) {
                    currentSlideNumEl = document.getElementById('currentSlideNum');
                }
                if (!totalSlidesNumEl) {
                    totalSlidesNumEl = document.getElementById('totalSlidesNum');
                }
                if (currentSlideNumEl) {
                    currentSlideNumEl.textContent = currentSlide || 1;
                }
                if (totalSlidesNumEl) {
                    totalSlidesNumEl.textContent = totalSlides || 28;
                }
            } catch (e) {
                // Silently fail - counter is not critical
                console.warn('Slide counter update failed:', e);
            }
        }

        document.addEventListener('DOMContentLoaded', () => {
            // Initialize cached elements
            initCache();
            // Initialize first slide (will be called again in second script, but safe)
            if (typeof showSlide === 'function') {
                showSlide(1);
                updateSlideCounter();
            }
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

        // Function to close the author box
        function closeAuthorBox() {
            document.getElementById('author-box').style.display = 'none';
        }

        // Wrapper function to handle course completion
        function showCopyrightInfo() {
            alert('© 2025 Emergency Medicine Education Platform\n\nAll content is for educational purposes only and is not intended as medical advice.\n\nCreated by AAliMD 🇸🇦\n\nReferences and guidelines cited are current as of 2025.');
        }

        function handleCourseCompletion() {
            // Demo course - redirect to registration instead of marking complete
            if (confirm('This is a FREE DEMO course. To access all courses and track your progress, please register for a free account. Would you like to register now?')) {
                window.location.href = '../../auth/register.php?demo=true';
            }
        }

        function redirectToRegistration() {
            window.location.href = '../../auth/register.php?demo=true&course=AbdominalPain';
        }
    </script>
    <div class="progress-bar">
        <div class="progress-fill"></div>
    </div>

    <!-- Slide Counter -->
    <div class="slide-counter" id="slideCounter">
        <i class="fas fa-file-alt mr-2"></i><span id="currentSlideNum">1</span> / <span id="totalSlidesNum">28</span>
    </div>

    <!-- Slide 1: Title Slide -->
    <div class="slide active" id="slide1">
        <div class="container">
            <div class="header">
                <h1><i class="fas fa-diagnoses pulse"></i> FREE DEMO: <?php echo htmlspecialchars($courseTitle); ?></h1>
                <p><?php echo htmlspecialchars($courseSubtitle); ?> | <?php echo $courseYear; ?> Demo Edition</p>
                <p>A Core Concepts Guide for Emergency Medicine | 2025 Update | Try Before You Buy</p>
            </div>
            <div class="content">
                <!-- Demo Banner - Enhanced Design -->
                <!-- Demo Banner - Enhanced Design -->
                <div class="demo-banner">
                    <div class="banner-bg-1"></div>
                    <div class="absolute top-0 right-0 w-64 h-64 rounded-full -mr-32 -mt-32"
                        style="background: rgba(255,255,255,0.1)"></div>
                    <div class="absolute bottom-0 left-0 w-48 h-48 rounded-full -ml-24 -mb-24"
                        style="background: rgba(255,255,255,0.1)"></div>
                    <div class="relative z-10 flex items-center justify-between flex-wrap gap-4">
                        <div class="flex-1 min-w-[280px]">
                            <div class="flex items-center gap-3 mb-3">
                                <div class="w-12 h-12 rounded-full flex items-center justify-center"
                                    style="background: rgba(255,255,255,0.2); backdrop-filter: blur(4px);">
                                    <i class="fas fa-star text-yellow-300 text-xl animate-pulse"></i>
                                </div>
                                <h3 class="text-xl font-bold">FREE DEMO Course</h3>
                            </div>
                            <p class="text-sm md:text-base opacity-95 leading-relaxed">Experience full course content
                                without registration. <strong>Register for free</strong> to access all courses, track
                                progress, and unlock premium features!</p>
                        </div>
                        <div class="flex flex-col sm:flex-row gap-2">
                            <a href="../../auth/register.php?demo=true&course=AbdominalPain"
                                class="bg-white px-5 py-2.5 rounded-lg font-bold transition-all shadow-lg hover:shadow-xl transform hover:scale-105 text-sm whitespace-nowrap"
                                style="color: #059669">
                                <i class="fas fa-user-plus mr-2"></i>Register Free
                            </a>
                            <a href="../../auth/login"
                                class="text-white px-5 py-2.5 rounded-lg font-semibold transition-all border-2 text-sm whitespace-nowrap"
                                style="background: rgba(255,255,255,0.2); border-color: rgba(255,255,255,0.3); backdrop-filter: blur(4px);">
                                <i class="fas fa-sign-in-alt mr-2"></i>Login
                            </a>
                        </div>
                    </div>
                </div>

                <h2 class="section-title">The Undifferentiated Abdomen</h2>
                <p class="text-lg text-gray-700 mb-8 leading-relaxed">Abdominal pain is a diagnostic challenge,
                    requiring a systematic approach to distinguish benign from life-threatening causes. The history and
                    physical exam are paramount in guiding an efficient and effective workup.</p>

                <div class="grid md:grid-cols-2 gap-6 mb-8">
                    <div class="icon-card">
                        <i class="fas fa-map-marked-alt text-emerald-600"></i>
                        <h3 class="font-bold text-xl mb-3 text-gray-800">Location, Location, Location</h3>
                        <p class="text-gray-600 leading-relaxed">The location of pain is a powerful clue that narrows
                            the differential diagnosis significantly.</p>
                    </div>
                    <div class="icon-card">
                        <i class="fas fa-user-friends text-amber-500"></i>
                        <h3 class="font-bold text-xl mb-3 text-gray-800">Special Populations</h3>
                        <p class="text-gray-600 leading-relaxed">The elderly, immunocompromised, and pregnant patients
                            often present atypically. Maintain a high index of suspicion.</p>
                    </div>
                </div>

                <div class="text-center mt-10 pt-6 border-t border-gray-200">
                    <button class="btn text-lg px-8 py-4 shadow-lg hover:shadow-xl transform hover:scale-105"
                        data-on-click="nextSlide()">
                        Begin Evaluation <i class="fas fa-arrow-right ml-2"></i>
                    </button>
                    <p class="text-sm text-gray-500 mt-4">
                        <i class="fas fa-info-circle mr-1"></i>Use arrow keys or buttons to navigate
                    </p>
                </div>
            </div>
        </div>
    </div>

    <!-- Slide 2: Differential Diagnosis by Quadrant -->
    <div class="slide" id="slide2">
        <div class="container">
            <div class="header">
                <h1>Differential by Quadrant</h1>
                <p>Thinking Anatomically</p>
            </div>
            <div class="content">
                <h2 class="section-title">Click to Reveal Common Causes</h2>
                <p class="text-gray-600 mb-6 leading-relaxed">Understanding the anatomical location of pain helps narrow
                    the differential diagnosis. Click on each quadrant to explore common causes.</p>
                <div class="icon-container">
                    <div class="icon-card" data-on-click="showDetails('ruq')" role="button" tabindex="0"
                        aria-label="View details"><i class="fas fa-dot-circle text-yellow-500"></i>
                        <h3 class="font-bold text-xl">RUQ</h3>
                        <p>Gallbladder, Liver</p>
                    </div>
                    <div class="icon-card" data-on-click="showDetails('luq')" role="button" tabindex="0"
                        aria-label="View details"><i class="fas fa-dot-circle text-red-500"></i>
                        <h3 class="font-bold text-xl">LUQ</h3>
                        <p>Spleen, Stomach</p>
                    </div>
                    <div class="icon-card" data-on-click="showDetails('rlq')" role="button" tabindex="0"
                        aria-label="View details"><i class="fas fa-dot-circle text-blue-500"></i>
                        <h3 class="font-bold text-xl">RLQ</h3>
                        <p>Appendix, GYN</p>
                    </div>
                    <div class="icon-card" data-on-click="showDetails('llq')" role="button" tabindex="0"
                        aria-label="View details"><i class="fas fa-dot-circle text-green-500"></i>
                        <h3 class="font-bold text-xl">LLQ</h3>
                        <p>Diverticulitis, GYN</p>
                    </div>
                    <div class="icon-card" data-on-click="showDetails('epigastric')" role="button" tabindex="0"
                        aria-label="View details"><i class="fas fa-dot-circle text-purple-500"></i>
                        <h3 class="font-bold text-xl">Epigastric</h3>
                        <p>Pancreas, Heart, Aorta</p>
                    </div>
                    <div class="icon-card" data-on-click="showDetails('diffuse')" role="button" tabindex="0"
                        aria-label="View details"><i class="fas fa-dot-circle text-gray-500"></i>
                        <h3 class="font-bold text-xl">Diffuse</h3>
                        <p>Obstruction, Ischemia</p>
                    </div>
                </div>
                <div id="details" class="mt-6 transition-all duration-500"></div>
                <div class="flex justify-between mt-8">
                    <button class="btn btn-secondary" data-on-click="prevSlide()"><i class="fas fa-arrow-left"></i>
                        Previous</button>
                    <button class="btn" data-on-click="nextSlide()">Next <i class="fas fa-arrow-right"></i></button>
                </div>
            </div>
        </div>
    </div>

    <!-- Slide 3: Initial Approach -->
    <div class="slide" id="slide3">
        <div class="container">
            <div class="header">
                <h1>Initial Approach</h1>
                <p>The First 15 Minutes</p>
            </div>
            <div class="content">
                <div class="grid grid-cols-2 gap-6">
                    <div>
                        <h2 class="section-title"><i class="fas fa-history mr-2"></i>History & Vitals</h2>
                        <ul class="space-y-3 text-gray-700">
                            <li class="flex items-start gap-3">
                                <i class="fas fa-check-circle text-blue-500 mt-1 flex-shrink-0"></i>
                                <div><strong class="text-blue-900">Vitals & General Appearance:</strong> Are they
                                    stable? Do they look sick (pale, diaphoretic, writhing vs. still)?</div>
                            </li>
                            <li class="flex items-start gap-3">
                                <i class="fas fa-check-circle text-blue-500 mt-1 flex-shrink-0"></i>
                                <div><strong class="text-blue-900">OPQRST & Past History:</strong> Get the full story.
                                    Prior surgeries are critical.</div>
                            </li>
                            <li class="flex items-start gap-3">
                                <i class="fas fa-check-circle text-blue-500 mt-1 flex-shrink-0"></i>
                                <div><strong class="text-blue-900">Key Questions:</strong> Ask about last bowel
                                    movement, last menstrual period, and any vaginal bleeding/discharge.</div>
                            </li>
                            <li class="flex items-start gap-3">
                                <i class="fas fa-exclamation-triangle text-red-500 mt-1 flex-shrink-0"></i>
                                <div><strong class="text-red-700">Pregnancy Test:</strong> On any female of
                                    child-bearing age. Non-negotiable.</div>
                            </li>
                        </ul>
                    </div>
                    <div
                        class="bg-gradient-to-br from-emerald-50 to-teal-50 rounded-xl p-6 border-l-4 border-emerald-500">
                        <h2 class="section-title text-emerald-700"><i class="fas fa-hand-paper mr-2"></i>Physical Exam
                        </h2>
                        <ul class="space-y-3 text-gray-700">
                            <li class="flex items-start gap-3">
                                <i class="fas fa-check-circle text-emerald-500 mt-1 flex-shrink-0"></i>
                                <div><strong class="text-emerald-900">Look, then Listen, then Feel:</strong> Uncover the
                                    abdomen. Auscultate before palpating.</div>
                            </li>
                            <li class="flex items-start gap-3">
                                <i class="fas fa-check-circle text-emerald-500 mt-1 flex-shrink-0"></i>
                                <div><strong class="text-emerald-900">Palpate Smart:</strong> Start away from the pain,
                                    beginning lightly then going deeper. Have patient bend their knees to relax the
                                    abdomen.</div>
                            </li>
                            <li class="flex items-start gap-3">
                                <i class="fas fa-check-circle text-emerald-500 mt-1 flex-shrink-0"></i>
                                <div><strong class="text-emerald-900">Check for Peritoneal Signs:</strong> Assess for
                                    guarding, rebound, and pain with shaking the stretcher (or jumping in kids).</div>
                            </li>
                            <li class="flex items-start gap-3">
                                <i class="fas fa-exclamation-triangle text-red-500 mt-1 flex-shrink-0"></i>
                                <div><strong class="text-red-700">Don't Forget the Back & Below:</strong> Check for CVA
                                    tenderness (pyelonephritis) and perform a testicular exam on all males.</div>
                            </li>
                        </ul>
                    </div>
                </div>
                <div class="highlight-box mt-6">
                    <h3 class="font-bold text-lg"><i class="fas fa-lightbulb"></i> Special Exam Maneuvers</h3>
                    <div class="grid grid-cols-2 md:grid-cols-4 gap-4 mt-4 text-center">
                        <div><i class="fas fa-arrow-up text-xl text-blue-500"></i>
                            <p class="font-semibold mt-1">Murphy's Sign</p>
                            <p class="text-sm">Inspiratory arrest on RUQ palpation (Cholecystitis)</p>
                        </div>
                        <div><i class="fas fa-people-arrows text-xl text-green-500"></i>
                            <p class="font-semibold mt-1">Rovsing's Sign</p>
                            <p class="text-sm">RLQ pain with LLQ palpation (Appendicitis)</p>
                        </div>
                        <div><i class="fas fa-running text-xl text-purple-500"></i>
                            <p class="font-semibold mt-1">Psoas Sign</p>
                            <p class="text-sm">Pain with hip extension (Appendicitis)</p>
                        </div>
                        <div><i class="fas fa-male text-xl text-red-500"></i>
                            <p class="font-semibold mt-1">Obturator Sign</p>
                            <p class="text-sm">Pain on internal rotation of flexed hip (Appendicitis)</p>
                        </div>
                    </div>
                </div>

                <div class="highlight-box mt-4 bg-yellow-50 border-yellow-500">
                    <h3 class="font-bold text-lg text-yellow-800"><i class="fas fa-exclamation-circle"></i> BIG PEARL:
                        Testicular Exam</h3>
                    <p class="text-yellow-700">Always perform a testicular exam on males with abdominal pain. A missed
                        testicular torsion is a catastrophic outcome.</p>
                </div>

                <div class="flex justify-between mt-8"><button class="btn btn-secondary" data-on-click="prevSlide()"><i
                            class="fas fa-arrow-left"></i> Previous</button><button class="btn"
                        data-on-click="nextSlide()">Next <i class="fas fa-arrow-right"></i></button></div>
            </div>
        </div>
    </div>

    <!-- Slide 4: Pain & Symptom Control -->
    <div class="slide" id="slide4">
        <div class="container">
            <div class="header">
                <h1>Pain & Symptom Control</h1>
                <p>Treating the Patient</p>
            </div>
            <div class="content">
                <h2 class="section-title">Provide Relief Early</h2>
                <div class="grid grid-cols-2 gap-6">
                    <div>
                        <h3 class="font-bold text-xl mb-3 text-indigo-800"><i class="fas fa-pills mr-2"></i> Analgesia
                        </h3>
                        <ul class="list-disc pl-5 space-y-2">
                            <li><strong>Don't Withhold Pain Meds:</strong> Treating pain does not mask the diagnosis or
                                change exam findings.</li>
                            <li><strong>Opioids are First Line:</strong> Fentanyl or Morphine are excellent choices. A
                                typical starting dose is Morphine 0.1mg/kg IV.</li>
                            <li><strong>Opioid-Sparing Options:</strong> Consider Ketorolac (Toradol) 15-30mg IV for
                                renal colic or inflammatory pain (e.g., appendicitis), especially in younger patients.
                            </li>
                            <li><strong>Write for PRNs:</strong> Example: "Morphine 4mg IV, may repeat q15 min x2 doses,
                                PRN severe pain."</li>
                        </ul>
                    </div>
                    <div>
                        <h3 class="font-bold text-xl mb-3 text-teal-800"><i
                                class="fas fa-prescription-bottle-alt mr-2"></i> Antiemetics & Fluids</h3>
                        <ul class="list-disc pl-5 space-y-2">
                            <li><strong>Treat Nausea:</strong> Ondansetron (Zofran) 8mg IV is a standard and effective
                                first-line agent.</li>
                            <li><strong>Rehydrate:</strong> Provide IV fluids, especially if the patient has been
                                vomiting. Start with a 1L bolus in young, healthy patients. Use smaller boluses (e.g.,
                                500cc) in older patients or those with heart failure.</li>
                        </ul>
                    </div>
                </div>
                <div class="highlight-box mt-6 bg-red-50 border-red-500">
                    <h3 class="font-bold text-lg text-red-800"><i class="fas fa-times-circle"></i> Clinical Pitfall:
                        Meperidine</h3>
                    <p class="text-red-700">Avoid Demerol (meperidine). It has numerous side effects, including lowering
                        the seizure threshold, and offers no benefit over other opioids like Morphine or Fentanyl.</p>
                </div>
                <div class="flex justify-between mt-8"><button class="btn btn-secondary" data-on-click="prevSlide()"><i
                            class="fas fa-arrow-left"></i> Previous</button><button class="btn"
                        data-on-click="nextSlide()">Next <i class="fas fa-arrow-right"></i></button></div>
            </div>
        </div>
    </div>

    <!-- Slide 5: The Workup: Labs -->
    <div class="slide" id="slide5">
        <div class="container">
            <div class="header">
                <h1>The Workup: Labs</h1>
                <p>What to Order and Why</p>
            </div>
            <div class="content">
                <h2 class="section-title">Targeted Blood & Urine Tests</h2>
                <div class="grid grid-cols-2 gap-6">
                    <ul class="space-y-4">
                        <li class="flex items-start"><i class="fas fa-bacterium text-xl text-red-700 mr-4 mt-1"></i>
                            <div>
                                <h3 class="font-bold">CBC</h3>
                                <p>Consultants always want it, but up to 30% of appendicitis cases have a normal WBC.
                                </p>
                            </div>
                        </li>
                        <li class="flex items-start"><i class="fas fa-flask text-xl text-yellow-700 mr-4 mt-1"></i>
                            <div>
                                <h3 class="font-bold">BMP/Chem-7</h3>
                                <p>Assess for electrolyte disturbances from vomiting/diarrhea and check creatinine for
                                    CT contrast.</p>
                            </div>
                        </li>
                        <li class="flex items-start"><i class="fas fa-vial text-xl text-purple-700 mr-4 mt-1"></i>
                            <div>
                                <h3 class="font-bold">Lipase</h3>
                                <p>Essential for diagnosing pancreatitis (>3x ULN is highly specific). Amylase is not
                                    needed.</p>
                            </div>
                        </li>
                        <li class="flex items-start"><i class="fas fa-burn text-xl text-orange-500 mr-4 mt-1"></i>
                            <div>
                                <h3 class="font-bold">Lactate (VBG)</h3>
                                <p>Crucial screening tool for mesenteric ischemia. An elevated lactate is a major red
                                    flag.</p>
                            </div>
                        </li>
                    </ul>
                    <ul class="space-y-4">
                        <li class="flex items-start"><i class="fas fa-liver text-xl text-green-700 mr-4 mt-1"></i>
                            <div>
                                <h3 class="font-bold">LFTs</h3>
                                <p>Look for a cholestatic pattern (elevated Alk Phos/Bili) in biliary colic or
                                    cholangitis.</p>
                            </div>
                        </li>
                        <li class="flex items-start"><i class="fas fa-female text-xl text-pink-500 mr-4 mt-1"></i>
                            <div>
                                <h3 class="font-bold">Beta-hCG</h3>
                                <p>The most important test in a female of child-bearing age. Rules out ectopic
                                    pregnancy.</p>
                            </div>
                        </li>
                        <li class="flex items-start"><i
                                class="fas fa-toilet-paper text-xl text-indigo-700 mr-4 mt-1"></i>
                            <div>
                                <h3 class="font-bold">Urinalysis</h3>
                                <p>Look for signs of UTI or nephrolithiasis. Note: 20-30% of kidney stones have no
                                    hematuria.</p>
                            </div>
                        </li>
                        <li class="flex items-start"><i class="fas fa-tint text-xl text-red-900 mr-4 mt-1"></i>
                            <div>
                                <h3 class="font-bold">Coags (PT/INR)</h3>
                                <p>Standard pre-op lab. May be elevated in liver disease even before LFTs.</p>
                            </div>
                        </li>
                    </ul>
                </div>
                <div class="highlight-box mt-6">
                    <h3 class="font-bold text-lg"><i class="fas fa-info-circle"></i> Clinical Pearl</h3>
                    <p>A normal white blood cell count does not rule out serious pathology, especially in the elderly or
                        immunocompromised who may not mount a robust inflammatory response.</p>
                </div>
                <div class="flex justify-between mt-8"><button class="btn btn-secondary" data-on-click="prevSlide()"><i
                            class="fas fa-arrow-left"></i> Previous</button><button class="btn"
                        data-on-click="nextSlide()">Next <i class="fas fa-arrow-right"></i></button></div>
            </div>
        </div>
    </div>

    <!-- Slide 6: The Workup: Imaging -->
    <div class="slide" id="slide6">
        <div class="container">
            <div class="header">
                <h1>The Workup: Imaging</h1>
                <p>Choosing the Right Modality</p>
            </div>
            <div class="content">
                <h2 class="section-title">ACR Appropriateness Criteria</h2>
                <div class="space-y-6">
                    <div class="bg-gray-50 p-4 rounded-lg flex items-start"><i
                            class="fas fa-x-ray text-xl text-gray-700 mr-4 mt-1"></i>
                        <div>
                            <h3 class="font-bold text-gray-800">X-Ray (KUB)</h3>
                            <p>Limited utility. Primarily used to look for free air (perforation) or signs of high-grade
                                bowel obstruction.</p>
                        </div>
                    </div>
                    <div class="bg-blue-50 p-4 rounded-lg flex items-start"><i
                            class="fas fa-ultrasound text-xl text-blue-700 mr-4 mt-1"></i>
                        <div>
                            <h3 class="font-bold text-blue-800">Ultrasound (POCUS/Radiology)</h3>
                            <p><strong>Excellent for:</strong> Gallbladder disease (cholecystitis), GYN pathology
                                (ovarian torsion, ectopic pregnancy), hydronephrosis (kidney stones), AAA screening, and
                                free fluid. The best initial test for RUQ pain.</p>
                        </div>
                    </div>
                    <div class="bg-red-50 p-4 rounded-lg flex items-start"><i
                            class="fas fa-laptop-medical text-xl text-red-700 mr-4 mt-1"></i>
                        <div>
                            <h3 class="font-bold text-red-800">CT Scan</h3>
                            <p><strong>The workhorse for undifferentiated pain.</strong> Excellent for appendicitis
                                (RLQ), diverticulitis (LLQ), abscesses, bowel obstruction, and vascular causes. Use
                                contrast to evaluate infection, inflammation, and vasculature. A non-contrast CT is best
                                for kidney stones.</p>
                        </div>
                    </div>
                    <div class="bg-purple-50 p-4 rounded-lg flex items-start"><i
                            class="fas fa-magnet text-xl text-purple-700 mr-4 mt-1"></i>
                        <div>
                            <h3 class="font-bold text-purple-800">MRI</h3>
                            <p>Emerging option for pregnant patients or when CT is contraindicated (e.g., appendicitis
                                in pregnancy). High sensitivity without radiation.</p>
                        </div>
                    </div>
                </div>
                <div class="highlight-box mt-6">
                    <h3 class="font-bold text-lg"><i class="fas fa-radiation-alt"></i> Image Wisely</h3>
                    <p>Always consider the patient's age and clinical question. In young women, consider a transvaginal
                        ultrasound first. In children and pregnant patients, ultrasound and MRI are preferred to avoid
                        radiation.</p>
                </div>
                <div class="flex justify-between mt-8"><button class="btn btn-secondary" data-on-click="prevSlide()"><i
                            class="fas fa-arrow-left"></i> Previous</button><button class="btn"
                        data-on-click="nextSlide()">Next <i class="fas fa-arrow-right"></i></button></div>
            </div>
        </div>
    </div>

    <!-- Slide 7: Red Flags -->
    <div class="slide" id="slide7">
        <div class="container">
            <div class="header">
                <h1>Red Flags</h1>
                <p>"Can't Miss" Abdominal Pain Diagnoses</p>
            </div>
            <div class="content">
                <h2 class="section-title">Diagnoses with High Morbidity</h2>
                <div class="icon-container">
                    <div class="icon-card" data-on-click="showRedFlagDetails('aaa')" role="button" tabindex="0"
                        aria-label="View details"><i class="fas fa-heartbeat text-red-700 text-3xl mb-2"></i>
                        <h3 class="font-bold">AAA</h3>
                    </div>
                    <div class="icon-card" data-on-click="showRedFlagDetails('ischemia')" role="button" tabindex="0"
                        aria-label="View details"><i class="fas fa-wind text-red-700 text-3xl mb-2"></i>
                        <h3 class="font-bold">Mesenteric Ischemia</h3>
                    </div>
                    <div class="icon-card" data-on-click="showRedFlagDetails('ectopic')" role="button" tabindex="0"
                        aria-label="View details"><i class="fas fa-female text-red-700 text-3xl mb-2"></i>
                        <h3 class="font-bold">Ectopic Pregnancy</h3>
                    </div>
                    <div class="icon-card" data-on-click="showRedFlagDetails('perforation')" role="button" tabindex="0"
                        aria-label="View details"><i class="fas fa-exclamation-triangle text-red-700 text-3xl mb-2"></i>
                        <h3 class="font-bold">Bowel Perforation</h3>
                    </div>
                    <div class="icon-card" data-on-click="showRedFlagDetails('torsion')" role="button" tabindex="0"
                        aria-label="View details"><i class="fas fa-sync-alt text-red-700 text-3xl mb-2"></i>
                        <h3 class="font-bold">Torsion</h3>
                    </div>
                    <div class="icon-card" data-on-click="showRedFlagDetails('mi')" role="button" tabindex="0"
                        aria-label="View details"><i class="fas fa-heart-pulse text-red-700 text-3xl mb-2"></i>
                        <h3 class="font-bold">MI</h3>
                    </div>
                </div>
                <div id="redflag-details" class="mt-6 transition-all duration-500"></div>
                <div class="highlight-box mt-6 bg-yellow-50 border-yellow-500">
                    <h3 class="font-bold text-lg text-yellow-800"><i class="fas fa-exclamation-triangle"></i> BIG PEARL:
                        The Elderly Patient</h3>
                    <p class="text-yellow-700">Mortality in elderly patients with abdominal pain approaches 10%,
                        comparable to or exceeding that of STEMI—maintain high suspicion and low threshold for advanced
                        imaging.</p>
                </div>
                <div class="highlight-box mt-4">
                    <h3 class="font-bold text-lg"><i class="fas fa-user-md"></i> Surgical Consult</h3>
                    <p>If your imaging is negative but the patient still has a concerning abdominal exam or looks
                        unwell, get a surgical consult. Nothing is 100%, and clinical gestalt is important.</p>
                </div>
                <div class="flex justify-between mt-8"><button class="btn btn-secondary" data-on-click="prevSlide()"><i
                            class="fas fa-arrow-left"></i> Previous</button><button class="btn"
                        data-on-click="nextSlide()">Next <i class="fas fa-arrow-right"></i></button></div>
            </div>
        </div>
    </div>

    <!-- Slide 8: Summary -->
    <div class="slide" id="slide8">
        <div class="container">
            <div class="header">
                <h1>Summary & Disposition</h1>
                <p>Key Takeaways</p>
            </div>
            <div class="content">
                <h2 class="section-title">Abdominal Pain Checklist</h2>
                <div class="grid grid-cols-2 gap-6">
                    <div class="bg-green-50 p-6 rounded-lg">
                        <h3 class="font-bold text-xl mb-3 text-green-800"><i class="fas fa-check-circle mr-2"></i> Core
                            Principles</h3>
                        <ul class="space-y-3">
                            <li class="flex items-start"><i
                                    class="fas fa-history text-green-600 mr-3 mt-1"></i><span><strong>History is
                                        King:</strong> A detailed history and OPQRST will guide your entire
                                    workup.</span></li>
                            <li class="flex items-start"><i
                                    class="fas fa-map-marker-alt text-green-600 mr-3 mt-1"></i><span><strong>Think
                                        Anatomically:</strong> Use quadrants to build your differential.</span></li>
                            <li class="flex items-start"><i
                                    class="fas fa-user-shield text-green-600 mr-3 mt-1"></i><span><strong>Respect
                                        Special Populations:</strong> The elderly and immunocompromised need an
                                    aggressive workup.</span></li>
                            <li class="flex items-start"><i
                                    class="fas fa-sync-alt text-green-600 mr-3 mt-1"></i><span><strong>Don't Miss
                                        Torsion:</strong> Testicular and ovarian torsion are time-sensitive
                                    emergencies.</span></li>
                        </ul>
                    </div>
                    <div class="bg-blue-50 p-6 rounded-lg">
                        <h3 class="font-bold text-xl mb-3 text-blue-800"><i class="fas fa-bolt mr-2"></i> Immediate
                            Actions</h3>
                        <ul class="space-y-3">
                            <li class="flex items-start"><i
                                    class="fas fa-vitals text-blue-600 mr-3 mt-1"></i><span><strong>Assess for
                                        Stability:</strong> Vitals first. Address hypotension and tachycardia
                                    immediately.</span></li>
                            <li class="flex items-start"><i
                                    class="fas fa-venus text-blue-600 mr-3 mt-1"></i><span><strong>Rule out
                                        Ectopic:</strong> Get a urine pregnancy test on all eligible females.</span>
                            </li>
                            <li class="flex items-start"><i
                                    class="fas fa-heart-pulse text-blue-600 mr-3 mt-1"></i><span><strong>Get an
                                        ECG:</strong> In patients with epigastric pain or cardiac risk factors.</span>
                            </li>
                            <li class="flex items-start"><i
                                    class="fas fa-pills text-blue-600 mr-3 mt-1"></i><span><strong>Provide Pain
                                        Relief:</strong> Don't withhold analgesia.</span></li>
                        </ul>
                    </div>
                </div>
                <div class="highlight-box mt-6">
                    <h3 class="font-bold text-lg"><i class="fas fa-file-medical-alt"></i> Discharge Instructions</h3>
                    <p>Document a repeat abdominal exam before discharge. Counsel patients to return immediately for
                        worsening pain, vomiting, or if they just aren't getting better in 12-24 hours. Don't prescribe
                        excessive anti-emetics.</p>
                </div>
                <div class="flex justify-between mt-8"><button class="btn btn-secondary" data-on-click="prevSlide()"><i
                            class="fas fa-arrow-left"></i> Previous</button><button class="btn"
                        data-on-click="nextSlide()">Next <i class="fas fa-arrow-right"></i></button></div>
            </div>
        </div>
    </div>

    <!-- Slide 9: Common Pitfalls -->
    <div class="slide" id="slide9">
        <div class="container">
            <div class="header">
                <h1>Common Pitfalls</h1>
                <p>Avoid These Critical Mistakes</p>
            </div>
            <div class="content">
                <h2 class="section-title">Diagnostic Errors to Avoid</h2>
                <div class="space-y-6">
                    <div class="bg-red-50 p-6 rounded-lg border-l-4 border-red-500">
                        <h3 class="font-bold text-xl mb-3 text-red-800"><i class="fas fa-exclamation-triangle mr-2"></i>
                            Missing the Surgical Abdomen</h3>
                        <p class="text-red-700">Never discharge a patient with abdominal pain who "looks sick" or has
                            peritoneal signs, even with a negative workup. Get surgical consultation early.</p>
                    </div>
                    <div class="bg-orange-50 p-6 rounded-lg border-l-4 border-orange-500">
                        <h3 class="font-bold text-xl mb-3 text-orange-800"><i class="fas fa-brain mr-2"></i> Cognitive
                            Biases</h3>
                        <p class="text-orange-700">Avoid anchoring on the first diagnosis that comes to mind. Consider
                            atypical presentations in elderly patients and maintain a broad differential.</p>
                    </div>
                    <div class="bg-yellow-50 p-6 rounded-lg border-l-4 border-yellow-500">
                        <h3 class="font-bold text-xl mb-3 text-yellow-800"><i class="fas fa-clock mr-2"></i> Time is
                            Tissue</h3>
                        <p class="text-yellow-700">Don't delay imaging or consultation for suspected ischemic
                            conditions. Mesenteric ischemia and testicular torsion require emergent intervention.</p>
                    </div>
                </div>
                <div class="flex justify-between mt-8"><button class="btn btn-secondary" data-on-click="prevSlide()"><i
                            class="fas fa-arrow-left"></i> Previous</button><button class="btn"
                        data-on-click="nextSlide()">Next <i class="fas fa-arrow-right"></i></button></div>
            </div>
        </div>
    </div>

    <!-- Slide 10: Case Studies -->
    <div class="slide" id="slide10">
        <div class="container">
            <div class="header">
                <h1>Case Studies</h1>
                <p>Real-World Application</p>
            </div>
            <div class="content">
                <h2 class="section-title">Clinical Scenarios</h2>
                <div class="space-y-6">
                    <div class="bg-blue-50 p-6 rounded-lg">
                        <h3 class="font-bold text-xl mb-3 text-blue-800"><i class="fas fa-user-md mr-2"></i> Case 1: The
                            Missed AAA</h3>
                        <p class="mb-3"><strong>Presentation:</strong> 75-year-old male with vague abdominal pain.
                            Normal vitals, soft abdomen.</p>
                        <p class="mb-3"><strong>Mistake:</strong> Discharged without imaging because "he doesn't look
                            sick."</p>
                        <p class="text-red-700"><strong>Outcome:</strong> Returned 12 hours later in shock from a
                            ruptured 8cm AAA. Died in OR.</p>
                        <p class="text-blue-700 font-semibold">Lesson: Never discharge elderly patients with abdominal
                            pain without definitive imaging.</p>
                    </div>
                    <div class="bg-green-50 p-6 rounded-lg">
                        <h3 class="font-bold text-xl mb-3 text-green-800"><i class="fas fa-female mr-2"></i> Case 2: The
                            Ectopic Pregnancy</h3>
                        <p class="mb-3"><strong>Presentation:</strong> 22-year-old female with LLQ pain. Missed last
                            period, positive home pregnancy test.</p>
                        <p class="mb-3"><strong>Correct Action:</strong> Immediate transvaginal ultrasound revealed
                            ectopic pregnancy.</p>
                        <p class="text-green-700"><strong>Outcome:</strong> Laparoscopic salpingectomy, patient
                            recovered fully.</p>
                        <p class="text-blue-700 font-semibold">Lesson: All females of childbearing age with abdominal
                            pain need pregnancy testing.</p>
                    </div>
                </div>
                <div class="flex justify-between mt-8"><button class="btn btn-secondary" data-on-click="prevSlide()"><i
                            class="fas fa-arrow-left"></i> Previous</button><button class="btn"
                        data-on-click="nextSlide()">Next <i class="fas fa-arrow-right"></i></button></div>
            </div>
        </div>
    </div>

    <!-- Slide 11: Special Considerations -->
    <div class="slide" id="slide11">
        <div class="container">
            <div class="header">
                <h1>Special Considerations</h1>
                <p>Unique Patient Populations</p>
            </div>
            <div class="content">
                <h2 class="section-title">High-Risk Groups</h2>
                <div class="grid grid-cols-2 gap-6">
                    <div class="bg-purple-50 p-6 rounded-lg">
                        <h3 class="font-bold text-xl mb-3 text-purple-800"><i class="fas fa-user-clock mr-2"></i>
                            Elderly Patients</h3>
                        <ul class="space-y-2">
                            <li><strong>Atypical Presentations:</strong> May present with confusion, falls, or weakness
                                rather than pain</li>
                            <li><strong>Lower Pain Threshold:</strong> Severe pathology may present with minimal
                                symptoms</li>
                            <li><strong>Higher Mortality:</strong> Abdominal pain in elderly has 10% mortality rate</li>
                            <li><strong>Lower Threshold for Imaging:</strong> CT scan is often the first test</li>
                        </ul>
                    </div>
                    <div class="bg-pink-50 p-6 rounded-lg">
                        <h3 class="font-bold text-xl mb-3 text-pink-800"><i class="fas fa-baby mr-2"></i> Pediatric
                            Patients</h3>
                        <ul class="space-y-2">
                            <li><strong>Communication Challenges:</strong> Young children may not localize pain well
                            </li>
                            <li><strong>Appendicitis:</strong> Perforation rate is high due to delayed diagnosis</li>
                            <li><strong>Consider Intussusception:</strong> In toddlers with intermittent abdominal pain
                            </li>
                            <li><strong>Ultrasound First:</strong> Avoid radiation when possible</li>
                        </ul>
                    </div>
                    <div class="bg-indigo-50 p-6 rounded-lg">
                        <h3 class="font-bold text-xl mb-3 text-indigo-800"><i class="fas fa-shield-alt mr-2"></i>
                            Immunocompromised</h3>
                        <ul class="space-y-2">
                            <li><strong>Subtle Signs:</strong> May not mount typical inflammatory response</li>
                            <li><strong>Higher Risk Infections:</strong> Consider opportunistic pathogens</li>
                            <li><strong>Lower Threshold for Admission:</strong> Even with equivocal findings</li>
                            <li><strong>Broad-spectrum Antibiotics:</strong> If infection is suspected</li>
                        </ul>
                    </div>
                    <div class="bg-teal-50 p-6 rounded-lg">
                        <h3 class="font-bold text-xl mb-3 text-teal-800"><i class="fas fa-venus mr-2"></i> Pregnant
                            Patients</h3>
                        <ul class="space-y-2">
                            <li><strong>Always Test for Pregnancy:</strong> Even if they say they're not pregnant</li>
                            <li><strong>Radiation Concerns:</strong> Use ultrasound and MRI when possible</li>
                            <li><strong>Normal Physiologic Changes:</strong> May mask pathology</li>
                            <li><strong>Ectopic Pregnancy:</strong> Life-threatening emergency</li>
                        </ul>
                    </div>
                </div>
                <div class="flex justify-between mt-8"><button class="btn btn-secondary" data-on-click="prevSlide()"><i
                            class="fas fa-arrow-left"></i> Previous</button><button class="btn"
                        data-on-click="nextSlide()">Next <i class="fas fa-arrow-right"></i></button></div>
            </div>
        </div>
    </div>

    <!-- Slide 12: Diagnostic Algorithms -->
    <div class="slide" id="slide12">
        <div class="container">
            <div class="header">
                <h1>Diagnostic Algorithms</h1>
                <p>Systematic Approach</p>
            </div>
            <div class="content">
                <h2 class="section-title">Decision-Making Framework</h2>
                <div class="space-y-6">
                    <div class="bg-gray-50 p-6 rounded-lg">
                        <h3 class="font-bold text-xl mb-4 text-gray-800"><i class="fas fa-sitemap mr-2"></i> RUQ Pain
                            Algorithm</h3>
                        <div class="space-y-2 text-sm">
                            <p><strong>1. Ultrasound:</strong> Look for gallstones, gallbladder wall thickening,
                                pericholecystic fluid</p>
                            <p><strong>2. If negative:</strong> Check LFTs for cholestasis pattern</p>
                            <p><strong>3. Consider:</strong> Hepatitis, liver abscess, pneumonia, cardiac causes</p>
                            <p><strong>4. CT if needed:</strong> For complications or unclear diagnosis</p>
                        </div>
                    </div>
                    <div class="bg-gray-50 p-6 rounded-lg">
                        <h3 class="font-bold text-xl mb-4 text-gray-800"><i class="fas fa-sitemap mr-2"></i> RLQ Pain
                            Algorithm</h3>
                        <div class="space-y-2 text-sm">
                            <p><strong>1. Pregnancy test:</strong> All females of childbearing age</p>
                            <p><strong>2. Ultrasound:</strong> For GYN pathology (ectopic, ovarian torsion)</p>
                            <p><strong>3. CT if negative:</strong> For appendicitis or diverticulitis</p>
                            <p><strong>4. Consider:</strong> UTI, nephrolithiasis, hernias</p>
                        </div>
                    </div>
                    <div class="bg-gray-50 p-6 rounded-lg">
                        <h3 class="font-bold text-xl mb-4 text-gray-800"><i class="fas fa-sitemap mr-2"></i> Diffuse
                            Pain Algorithm</h3>
                        <div class="space-y-2 text-sm">
                            <p><strong>1. Assess stability:</strong> Vitals, peritoneal signs</p>
                            <p><strong>2. If unstable:</strong> Immediate surgical consultation</p>
                            <p><strong>3. If stable:</strong> CT scan for bowel obstruction, ischemia</p>
                            <p><strong>4. Labs:</strong> Lactate for ischemia, amylase/lipase</p>
                        </div>
                    </div>
                </div>
                <div class="flex justify-between mt-8"><button class="btn btn-secondary" data-on-click="prevSlide()"><i
                            class="fas fa-arrow-left"></i> Previous</button><button class="btn"
                        data-on-click="nextSlide()">Next <i class="fas fa-arrow-right"></i></button></div>
            </div>
        </div>
    </div>

    <!-- Slide 13: When to Consult -->
    <div class="slide" id="slide13">
        <div class="container">
            <div class="header">
                <h1>When to Consult</h1>
                <p>Know When to Ask for Help</p>
            </div>
            <div class="content">
                <h2 class="section-title">Consultation Triggers</h2>
                <div class="grid grid-cols-2 gap-6">
                    <div class="bg-red-50 p-6 rounded-lg border-l-4 border-red-500">
                        <h3 class="font-bold text-xl mb-3 text-red-800"><i class="fas fa-phone mr-2"></i> Immediate
                            Surgical Consultation</h3>
                        <ul class="space-y-2 text-red-700">
                            <li>Peritoneal signs (rebound, guarding)</li>
                            <li>Hemodynamically unstable</li>
                            <li>Severe pain despite analgesia</li>
                            <li>Signs of sepsis</li>
                            <li>Suspected ischemic bowel</li>
                            <li>Free air on imaging</li>
                        </ul>
                    </div>
                    <div class="bg-yellow-50 p-6 rounded-lg border-l-4 border-yellow-500">
                        <h3 class="font-bold text-xl mb-3 text-yellow-800"><i class="fas fa-clock mr-2"></i> Urgent
                            Consultation</h3>
                        <ul class="space-y-2 text-yellow-700">
                            <li>Equivocal CT findings</li>
                            <li>Elderly patient with abdominal pain</li>
                            <li>Immunocompromised host</li>
                            <li>Pregnant patient</li>
                            <li>Failed outpatient management</li>
                        </ul>
                    </div>
                    <div class="bg-blue-50 p-6 rounded-lg border-l-4 border-blue-500">
                        <h3 class="font-bold text-xl mb-3 text-blue-800"><i class="fas fa-stethoscope mr-2"></i>
                            Specialty Consultation</h3>
                        <ul class="space-y-2 text-blue-700">
                            <li>Obstetrics/Gynecology: Female reproductive issues</li>
                            <li>Urology: Renal colic, testicular pain</li>
                            <li>Gastroenterology: Chronic liver disease</li>
                            <li>Cardiology: Suspected cardiac etiology</li>
                        </ul>
                    </div>
                    <div class="bg-green-50 p-6 rounded-lg border-l-4 border-green-500">
                        <h3 class="font-bold text-xl mb-3 text-green-800"><i class="fas fa-home mr-2"></i> Safe for
                            Discharge</h3>
                        <ul class="space-y-2 text-green-700">
                            <li>Clear diagnosis with outpatient follow-up</li>
                            <li>Reliable patient with return precautions</li>
                            <li>Resolved symptoms with conservative management</li>
                            <li>Negative workup with low clinical suspicion</li>
                        </ul>
                    </div>
                </div>
                <div class="flex justify-between mt-8"><button class="btn btn-secondary" data-on-click="prevSlide()"><i
                            class="fas fa-arrow-left"></i> Previous</button><button class="btn"
                        data-on-click="nextSlide()">Next <i class="fas fa-arrow-right"></i></button></div>
            </div>
        </div>
    </div>

    <!-- Slide 14: Pain Management Revisited -->
    <div class="slide" id="slide14">
        <div class="container">
            <div class="header">
                <h1>Pain Management Revisited</h1>
                <p>Advanced Strategies</p>
            </div>
            <div class="content">
                <h2 class="section-title">Beyond the Basics</h2>
                <div class="grid grid-cols-2 gap-6">
                    <div>
                        <h3 class="font-bold text-xl mb-3 text-indigo-800"><i class="fas fa-pills mr-2"></i> Multimodal
                            Analgesia</h3>
                        <ul class="list-disc pl-5 space-y-2">
                            <li><strong>Combination Therapy:</strong> Opioids + NSAIDs + acetaminophen for synergistic
                                effect</li>
                            <li><strong>Regional Blocks:</strong> Consider TAP blocks for abdominal pain in appropriate
                                patients</li>
                            <li><strong>Ketamine:</strong> Low-dose ketamine (0.1-0.3 mg/kg) for opioid-sparing
                                analgesia</li>
                            <li><strong>Non-Pharmacologic:</strong> Heat therapy, positioning, distraction techniques
                            </li>
                        </ul>
                    </div>
                    <div>
                        <h3 class="font-bold text-xl mb-3 text-teal-800"><i class="fas fa-brain mr-2"></i> Special
                            Situations</h3>
                        <ul class="list-disc pl-5 space-y-2">
                            <li><strong>Renal Colic:</strong> NSAIDs are first-line; opioids for breakthrough pain</li>
                            <li><strong>Biliary Colic:</strong> NSAIDs + antiemetics; avoid opioids if possible</li>
                            <li><strong>Pediatric Patients:</strong> Weight-based dosing; consider non-pharmacologic
                                options</li>
                            <li><strong>Pregnancy:</strong> Acetaminophen first-line; opioids if necessary</li>
                        </ul>
                    </div>
                </div>
                <div class="highlight-box mt-6 bg-yellow-50 border-yellow-500">
                    <h3 class="font-bold text-lg text-yellow-800"><i class="fas fa-balance-scale"></i> Risk-Benefit
                        Analysis</h3>
                    <p class="text-yellow-700">Weigh the risks of analgesia (masking diagnosis) against the benefits
                        (patient comfort, improved examination). In stable patients, the benefits far outweigh the
                        minimal risks.</p>
                </div>
                <!-- Mid-course Registration CTA - Subtle Design -->
                <div
                    class="bg-gradient-to-r from-blue-50 to-indigo-50 border-l-4 border-blue-500 rounded-lg p-5 mb-6 mt-8">
                    <div class="flex items-center gap-3 mb-3">
                        <div class="w-10 h-10 bg-blue-500 rounded-full flex items-center justify-center flex-shrink-0">
                            <i class="fas fa-lightbulb text-white"></i>
                        </div>
                        <div class="flex-1">
                            <h3 class="text-lg font-bold text-blue-900 mb-1">Want to Track Your Progress?</h3>
                            <p class="text-blue-700 text-sm">Register for FREE to save your progress, access all
                                courses, and unlock premium features!</p>
                        </div>
                    </div>
                    <div class="text-center">
                        <a href="../../auth/register.php?demo=true&course=AbdominalPain"
                            class="inline-flex items-center gap-2 bg-blue-600 hover:bg-blue-700 text-white font-semibold px-6 py-2.5 rounded-lg transition-all shadow-md hover:shadow-lg transform hover:scale-105 text-sm">
                            <i class="fas fa-user-plus"></i>Register Now - It's Free!
                        </a>
                    </div>
                </div>

                <div class="flex justify-between mt-8"><button class="btn btn-secondary" data-on-click="prevSlide()"><i
                            class="fas fa-arrow-left"></i> Previous</button><button class="btn"
                        data-on-click="nextSlide()">Next <i class="fas fa-arrow-right"></i></button></div>
            </div>
        </div>
    </div>

    <!-- Slide 15: Laboratory Interpretation -->
    <div class="slide" id="slide15">
        <div class="container">
            <div class="header">
                <h1>Laboratory Interpretation</h1>
                <p>Beyond the Numbers</p>
            </div>
            <div class="content">
                <h2 class="section-title">Understanding Lab Results</h2>
                <div class="space-y-6">
                    <div class="bg-white border-2 border-gray-200 p-6 rounded-lg">
                        <h3 class="font-bold text-xl mb-4 text-gray-800"><i class="fas fa-flask mr-2"></i> Common
                            Patterns</h3>
                        <div class="grid grid-cols-2 gap-4">
                            <div class="bg-red-50 p-4 rounded">
                                <h4 class="font-bold text-red-800">Cholangitis Pattern</h4>
                                <p class="text-sm text-red-700">↑ ALP, ↑ Total bilirubin, ↑ WBC, fever</p>
                            </div>
                            <div class="bg-blue-50 p-4 rounded">
                                <h4 class="font-bold text-blue-800">Pancreatitis Pattern</h4>
                                <p class="text-sm text-blue-700">↑ Lipase (>3x ULN), ↑ Amylase, metabolic abnormalities
                                </p>
                            </div>
                            <div class="bg-green-50 p-4 rounded">
                                <h4 class="font-bold text-green-800">Bowel Obstruction Pattern</h4>
                                <p class="text-sm text-green-700">↑ WBC, metabolic acidosis, dehydration</p>
                            </div>
                            <div class="bg-purple-50 p-4 rounded">
                                <h4 class="font-bold text-purple-800">Ischemia Pattern</h4>
                                <p class="text-sm text-purple-700">↑ Lactate, ↑ WBC, metabolic acidosis</p>
                            </div>
                        </div>
                    </div>
                    <div class="bg-yellow-50 p-6 rounded-lg border-l-4 border-yellow-500">
                        <h3 class="font-bold text-xl mb-3 text-yellow-800"><i
                                class="fas fa-exclamation-triangle mr-2"></i> Pitfalls in Lab Interpretation</h3>
                        <ul class="space-y-2 text-yellow-700">
                            <li><strong>Normal WBC doesn't rule out appendicitis</strong> (especially in elderly or
                                immunocompromised)</li>
                            <li><strong>Amylase is less specific than lipase</strong> for pancreatitis</li>
                            <li><strong>LFTs may be normal early</strong> in acute hepatitis or cholecystitis</li>
                            <li><strong>Beta-hCG can be negative early</strong> in very early pregnancy</li>
                        </ul>
                    </div>
                </div>
                <div class="flex justify-between mt-8"><button class="btn btn-secondary" data-on-click="prevSlide()"><i
                            class="fas fa-arrow-left"></i> Previous</button><button class="btn"
                        data-on-click="nextSlide()">Next <i class="fas fa-arrow-right"></i></button></div>
            </div>
        </div>
    </div>

    <!-- Slide 16: Imaging Selection Guide -->
    <div class="slide" id="slide16">
        <div class="container">
            <div class="header">
                <h1>Imaging Selection Guide</h1>
                <p>ACR Guidelines in Practice</p>
            </div>
            <div class="content">
                <h2 class="section-title">Choosing the Right Test</h2>
                <div class="overflow-x-auto">
                    <table class="w-full border-collapse border border-gray-300 bg-white">
                        <thead class="bg-gray-50">
                            <tr>
                                <th class="border border-gray-300 p-3 text-left font-bold">Clinical Scenario</th>
                                <th class="border border-gray-300 p-3 text-left font-bold">First-Line Imaging</th>
                                <th class="border border-gray-300 p-3 text-left font-bold">When to Escalate</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr class="hover:bg-gray-50">
                                <td class="border border-gray-300 p-3">RUQ pain, suspected cholecystitis</td>
                                <td class="border border-gray-300 p-3">Ultrasound</td>
                                <td class="border border-gray-300 p-3">CT if complications suspected</td>
                            </tr>
                            <tr class="hover:bg-gray-50">
                                <td class="border border-gray-300 p-3">RLQ pain, suspected appendicitis</td>
                                <td class="border border-gray-300 p-3">CT (preferred) or ultrasound</td>
                                <td class="border border-gray-300 p-3">MRI in pregnancy</td>
                            </tr>
                            <tr class="hover:bg-gray-50">
                                <td class="border border-gray-300 p-3">Suspected bowel obstruction</td>
                                <td class="border border-gray-300 p-3">CT abdomen/pelvis</td>
                                <td class="border border-gray-300 p-3">Contrast CT for ischemia</td>
                            </tr>
                            <tr class="hover:bg-gray-50">
                                <td class="border border-gray-300 p-3">Flank pain, suspected stone</td>
                                <td class="border border-gray-300 p-3">Non-contrast CT</td>
                                <td class="border border-gray-300 p-3">Ultrasound if radiation concern</td>
                            </tr>
                            <tr class="hover:bg-gray-50">
                                <td class="border border-gray-300 p-3">Pregnant with abdominal pain</td>
                                <td class="border border-gray-300 p-3">Ultrasound</td>
                                <td class="border border-gray-300 p-3">MRI if ultrasound inconclusive</td>
                            </tr>
                        </tbody>
                    </table>
                </div>
                <div class="highlight-box mt-6">
                    <h3 class="font-bold text-lg"><i class="fas fa-radiation-alt"></i> Radiation Awareness</h3>
                    <p>CT scans deliver significant radiation. Use ultrasound first when appropriate, especially in
                        young patients and women of childbearing age.</p>
                </div>
                <div class="flex justify-between mt-8"><button class="btn btn-secondary" data-on-click="prevSlide()"><i
                            class="fas fa-arrow-left"></i> Previous</button><button class="btn"
                        data-on-click="nextSlide()">Next <i class="fas fa-arrow-right"></i></button></div>
            </div>
        </div>
    </div>

    <!-- Slide 17: Complications -->
    <div class="slide" id="slide17">
        <div class="container">
            <div class="header">
                <h1>Complications</h1>
                <p>What Can Go Wrong</p>
            </div>
            <div class="content">
                <h2 class="section-title">Recognizing Deterioration</h2>
                <div class="grid grid-cols-2 gap-6">
                    <div class="bg-red-50 p-6 rounded-lg">
                        <h3 class="font-bold text-xl mb-3 text-red-800"><i class="fas fa-exclamation-circle mr-2"></i>
                            Surgical Complications</h3>
                        <ul class="space-y-2 text-red-700">
                            <li><strong>Perforation:</strong> Free air, peritonitis, sepsis</li>
                            <li><strong>Abscess formation:</strong> Persistent fever, worsening pain</li>
                            <li><strong>Bowel ischemia:</strong> Metabolic acidosis, elevated lactate</li>
                            <li><strong>Hemorrhage:</strong> Hypotension, tachycardia, anemia</li>
                        </ul>
                    </div>
                    <div class="bg-orange-50 p-6 rounded-lg">
                        <h3 class="font-bold text-xl mb-3 text-orange-800"><i class="fas fa-clock mr-2"></i>
                            Time-Sensitive Issues</h3>
                        <ul class="space-y-2 text-orange-700">
                            <li><strong>Testicular torsion:</strong> >6 hours = orchiectomy risk</li>
                            <li><strong>Ovarian torsion:</strong> Tissue death within hours</li>
                            <li><strong>AAA rupture:</strong> 90% mortality if not repaired emergently</li>
                            <li><strong>Mesenteric ischemia:</strong> Hours to bowel infarction</li>
                        </ul>
                    </div>
                    <div class="bg-blue-50 p-6 rounded-lg">
                        <h3 class="font-bold text-xl mb-3 text-blue-800"><i class="fas fa-pills mr-2"></i>
                            Medication-Related</h3>
                        <ul class="space-y-2 text-blue-700">
                            <li><strong>NSAID gastritis:</strong> In patients with ulcers</li>
                            <li><strong>Opioid ileus:</strong> Especially in elderly</li>
                            <li><strong>Contrast nephropathy:</strong> In patients with renal impairment</li>
                            <li><strong>Allergic reactions:</strong> To contrast or medications</li>
                        </ul>
                    </div>
                    <div class="bg-green-50 p-6 rounded-lg">
                        <h3 class="font-bold text-xl mb-3 text-green-800"><i class="fas fa-user-md mr-2"></i> Iatrogenic
                            Complications</h3>
                        <ul class="space-y-2 text-green-700">
                            <li><strong>Missed diagnosis:</strong> Discharged with serious pathology</li>
                            <li><strong>Delayed consultation:</strong> Failure to involve specialists</li>
                            <li><strong>Inappropriate imaging:</strong> Radiation exposure or wrong test</li>
                            <li><strong>Inadequate follow-up:</strong> No return precautions</li>
                        </ul>
                    </div>
                </div>
                <div class="flex justify-between mt-8"><button class="btn btn-secondary" data-on-click="prevSlide()"><i
                            class="fas fa-arrow-left"></i> Previous</button><button class="btn"
                        data-on-click="nextSlide()">Next <i class="fas fa-arrow-right"></i></button></div>
            </div>
        </div>
    </div>

    <!-- Slide 18: Follow-up Care -->
    <div class="slide" id="slide18">
        <div class="container">
            <div class="header">
                <h1>Follow-up Care</h1>
                <p>After the ED Visit</p>
            </div>
            <div class="content">
                <h2 class="section-title">Discharge Planning</h2>
                <div class="grid grid-cols-2 gap-6">
                    <div>
                        <h3 class="font-bold text-xl mb-3 text-green-800"><i class="fas fa-file-medical mr-2"></i>
                            Return Precautions</h3>
                        <ul class="list-disc pl-5 space-y-2">
                            <li><strong>Red flags for return:</strong> Worsening pain, vomiting, fever, inability to
                                eat/drink</li>
                            <li><strong>Timeframe:</strong> Return immediately if symptoms worsen within 24 hours</li>
                            <li><strong>Follow-up:</strong> Primary care within 1-2 days for most conditions</li>
                            <li><strong>Specialist referral:</strong> Surgery, gastroenterology, or gynecology as
                                indicated</li>
                        </ul>
                    </div>
                    <div>
                        <h3 class="font-bold text-xl mb-3 text-blue-800"><i class="fas fa-prescription-bottle mr-2"></i>
                            Medication Management</h3>
                        <ul class="list-disc pl-5 space-y-2">
                            <li><strong>Pain control:</strong> Prescribe adequate analgesia for 2-3 days</li>
                            <li><strong>Antiemetics:</strong> Only if needed; avoid routine prescribing</li>
                            <li><strong>Antibiotics:</strong> Complete full courses if prescribed</li>
                            <li><strong>NSAIDs:</strong> With food and PPI protection if risk factors present</li>
                        </ul>
                    </div>
                </div>
                <div class="highlight-box mt-6 bg-yellow-50 border-yellow-500">
                    <h3 class="font-bold text-lg text-yellow-800"><i class="fas fa-phone mr-2"></i> When to Call the
                        Doctor</h3>
                    <p class="text-yellow-700">Instruct patients to call their physician or return to ED for: severe
                        pain not relieved by prescribed medications, persistent vomiting, high fever (>101.5°F), signs
                        of dehydration, or any new symptoms.</p>
                </div>
                <div class="flex justify-between mt-8"><button class="btn btn-secondary" data-on-click="prevSlide()"><i
                            class="fas fa-arrow-left"></i> Previous</button><button class="btn"
                        data-on-click="nextSlide()">Next <i class="fas fa-arrow-right"></i></button></div>
            </div>
        </div>
    </div>

    <!-- Slide 19: Quality Measures -->
    <div class="slide" id="slide19">
        <div class="container">
            <div class="header">
                <h1>Quality Measures</h1>
                <p>Measuring Excellence</p>
            </div>
            <div class="content">
                <h2 class="section-title">Performance Indicators</h2>
                <div class="space-y-6">
                    <div class="bg-blue-50 p-6 rounded-lg">
                        <h3 class="font-bold text-xl mb-4 text-blue-800"><i class="fas fa-chart-line mr-2"></i> Key
                            Metrics</h3>
                        <div class="grid grid-cols-2 gap-4">
                            <div>
                                <h4 class="font-bold text-blue-700">Time to Analgesia</h4>
                                <p class="text-sm">Door to pain medication ≤30 minutes</p>
                            </div>
                            <div>
                                <h4 class="font-bold text-blue-700">CT Utilization</h4>
                                <p class="text-sm">Appropriate imaging per ACR guidelines</p>
                            </div>
                            <div>
                                <h4 class="font-bold text-blue-700">Admission Rate</h4>
                                <p class="text-sm">Balanced admission vs. return visits</p>
                            </div>
                            <div>
                                <h4 class="font-bold text-blue-700">Patient Satisfaction</h4>
                                <p class="text-sm">Pain control and communication scores</p>
                            </div>
                        </div>
                    </div>
                    <div class="bg-green-50 p-6 rounded-lg">
                        <h3 class="font-bold text-xl mb-4 text-green-800"><i class="fas fa-check-circle mr-2"></i> Best
                            Practices</h3>
                        <ul class="space-y-2 text-green-700">
                            <li><strong>Early analgesia:</strong> Don't delay pain relief for diagnosis</li>
                            <li><strong>Appropriate imaging:</strong> Follow evidence-based guidelines</li>
                            <li><strong>Shared decision-making:</strong> Involve patients in disposition plans</li>
                            <li><strong>Clear discharge instructions:</strong> Written and verbal communication</li>
                            <li><strong>Timely consultation:</strong> Don't delay specialist involvement</li>
                        </ul>
                    </div>
                </div>
                <div class="flex justify-between mt-8"><button class="btn btn-secondary" data-on-click="prevSlide()"><i
                            class="fas fa-arrow-left"></i> Previous</button><button class="btn"
                        data-on-click="nextSlide()">Next <i class="fas fa-arrow-right"></i></button></div>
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
                <h2 class="section-title">Pediatric, Geriatric, and Pregnant Patients</h2>
                <div class="grid grid-cols-1 md:grid-cols-3 gap-4 mb-6">
                    <div class="bg-yellow-50 p-4 rounded-lg">
                        <h3 class="font-bold text-xl mb-3 text-yellow-800"><i class="fas fa-child mr-2"></i> Pediatric
                            Patients</h3>
                        <ul class="text-sm text-yellow-700 space-y-2">
                            <li><strong>Communication:</strong> Use age-appropriate language; involve parents</li>
                            <li><strong>Pain assessment:</strong> Use validated scales (FLACC, FACES)</li>
                            <li><strong>Differential:</strong> Intussusception, volvulus, appendicitis, testicular
                                torsion</li>
                            <li><strong>Imaging:</strong> Minimize radiation; prefer ultrasound first</li>
                            <li><strong>Red flags:</strong> Bilious vomiting, lethargy, inconsolable crying</li>
                        </ul>
                    </div>
                    <div class="bg-blue-50 p-4 rounded-lg">
                        <h3 class="font-bold text-xl mb-3 text-blue-800"><i class="fas fa-user-clock mr-2"></i>
                            Geriatric Patients</h3>
                        <ul class="text-sm text-blue-700 space-y-2">
                            <li><strong>Atypical presentations:</strong> May lack classic signs (fever, leukocytosis)
                            </li>
                            <li><strong>High-risk conditions:</strong> Mesenteric ischemia, AAA, diverticulitis</li>
                            <li><strong>Medications:</strong> Review anticoagulants, NSAIDs, opioids</li>
                            <li><strong>Lower threshold:</strong> For imaging and surgical consultation</li>
                            <li><strong>Comorbidities:</strong> Consider impact on management decisions</li>
                        </ul>
                    </div>
                    <div class="bg-pink-50 p-4 rounded-lg">
                        <h3 class="font-bold text-xl mb-3 text-pink-800"><i class="fas fa-baby mr-2"></i> Pregnant
                            Patients</h3>
                        <ul class="text-sm text-pink-700 space-y-2">
                            <li><strong>Always test:</strong> Pregnancy test on all reproductive-age females</li>
                            <li><strong>Ectopic risk:</strong> Rule out ectopic pregnancy first</li>
                            <li><strong>Imaging:</strong> Ultrasound preferred; minimize CT use</li>
                            <li><strong>Positioning:</strong> Left lateral tilt after 20 weeks</li>
                            <li><strong>Consultation:</strong> OB/GYN early for any concerns</li>
                        </ul>
                    </div>
                </div>
                <div class="highlight-box bg-red-50 border-red-500">
                    <h3 class="font-bold text-lg text-red-800"><i class="fas fa-exclamation-triangle mr-2"></i> Critical
                        Reminder</h3>
                    <p class="text-red-700">Special populations often present atypically. Maintain a high index of
                        suspicion and lower threshold for imaging and consultation. When in doubt, consult specialists
                        early.</p>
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
                <p>Complications & Atypical Presentations</p>
            </div>
            <div class="content">
                <h2 class="section-title">Complex Scenarios</h2>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
                    <div>
                        <h3 class="font-bold text-xl mb-3 text-purple-800"><i
                                class="fas fa-exclamation-circle mr-2"></i> Complications to Recognize</h3>
                        <div class="space-y-3">
                            <div class="bg-red-50 p-3 rounded-lg">
                                <h4 class="font-bold text-red-800 mb-1">Perforation</h4>
                                <p class="text-sm text-red-700">Free air, peritonitis, sepsis. Requires immediate
                                    surgical consultation.</p>
                            </div>
                            <div class="bg-orange-50 p-3 rounded-lg">
                                <h4 class="font-bold text-orange-800 mb-1">Obstruction</h4>
                                <p class="text-sm text-orange-700">Distension, vomiting, absent bowel sounds. May need
                                    decompression.</p>
                            </div>
                            <div class="bg-yellow-50 p-3 rounded-lg">
                                <h4 class="font-bold text-yellow-800 mb-1">Ischemia</h4>
                                <p class="text-sm text-yellow-700">Pain out of proportion, acidosis, elevated lactate.
                                    Time-sensitive.</p>
                            </div>
                            <div class="bg-pink-50 p-3 rounded-lg">
                                <h4 class="font-bold text-pink-800 mb-1">Torsion</h4>
                                <p class="text-sm text-pink-700">Sudden onset, severe pain. Testicular/ovarian torsion
                                    needs urgent intervention.</p>
                            </div>
                        </div>
                    </div>
                    <div>
                        <h3 class="font-bold text-xl mb-3 text-indigo-800"><i class="fas fa-question-circle mr-2"></i>
                            Atypical Presentations</h3>
                        <div class="space-y-3">
                            <div class="bg-blue-50 p-3 rounded-lg">
                                <h4 class="font-bold text-blue-800 mb-1">Immunocompromised</h4>
                                <p class="text-sm text-blue-700">Minimal signs despite serious pathology. Lower
                                    threshold for imaging.</p>
                            </div>
                            <div class="bg-green-50 p-3 rounded-lg">
                                <h4 class="font-bold text-green-800 mb-1">Post-operative</h4>
                                <p class="text-sm text-green-700">Consider anastomotic leak, obstruction, or infection.
                                    Review surgical history.</p>
                            </div>
                            <div class="bg-gray-50 p-3 rounded-lg">
                                <h4 class="font-bold text-gray-800 mb-1">Psychiatric Patients</h4>
                                <p class="text-sm text-gray-700">Don't dismiss complaints. Perform thorough evaluation
                                    despite psychiatric history.</p>
                            </div>
                            <div class="bg-teal-50 p-3 rounded-lg">
                                <h4 class="font-bold text-teal-800 mb-1">Substance Use</h4>
                                <p class="text-sm text-teal-700">May mask pain or have altered presentations. Maintain
                                    clinical suspicion.</p>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="info-box">
                    <h3 class="font-bold text-lg text-blue-800"><i class="fas fa-lightbulb mr-2"></i> Clinical Pearl
                    </h3>
                    <p class="text-blue-700">When a patient's presentation doesn't fit a classic pattern, consider: (1)
                        Is this a special population? (2) Are there complicating factors? (3) Could this be an atypical
                        presentation of a serious condition? When uncertain, err on the side of caution with imaging and
                        consultation.</p>
                </div>
                <div class="flex justify-between mt-8"><button class="btn btn-secondary" data-on-click="prevSlide()"><i
                            class="fas fa-arrow-left"></i> Previous</button><button class="btn"
                        data-on-click="nextSlide()">Next <i class="fas fa-arrow-right"></i></button></div>
            </div>
        </div>
    </div>

    <!-- Slide 22: Final Review -->
    <div class="slide" id="slide22">
        <div class="container">
            <div class="header">
                <h1>Final Review</h1>
                <p>Mastering Abdominal Pain</p>
            </div>
            <div class="content">
                <h2 class="section-title">Essential Takeaways</h2>
                <div class="grid grid-cols-3 gap-4 mb-6">
                    <div class="bg-red-50 p-4 rounded-lg text-center">
                        <i class="fas fa-heartbeat text-3xl text-red-600 mb-2"></i>
                        <h3 class="font-bold text-red-800">Stay Vigilant</h3>
                        <p class="text-sm text-red-700">High suspicion for surgical emergencies</p>
                    </div>
                    <div class="bg-blue-50 p-4 rounded-lg text-center">
                        <i class="fas fa-search text-3xl text-blue-600 mb-2"></i>
                        <h3 class="font-bold text-blue-800">Think Anatomically</h3>
                        <p class="text-sm text-blue-700">Location guides the differential</p>
                    </div>
                    <div class="bg-green-50 p-4 rounded-lg text-center">
                        <i class="fas fa-clock text-3xl text-green-600 mb-2"></i>
                        <h3 class="font-bold text-green-800">Act Quickly</h3>
                        <p class="text-sm text-green-700">Time-sensitive interventions save lives</p>
                    </div>
                </div>
                <div class="bg-gray-50 p-6 rounded-lg">
                    <h3 class="font-bold text-xl mb-4 text-gray-800"><i class="fas fa-graduation-cap mr-2"></i> Your
                        Abdominal Pain Mastery Checklist</h3>
                    <div class="grid grid-cols-2 gap-4 text-sm">
                        <ul class="space-y-1">
                            <li><i class="fas fa-check text-green-600 mr-2"></i>Systematic history and physical exam
                            </li>
                            <li><i class="fas fa-check text-green-600 mr-2"></i>Early pain control and stabilization
                            </li>
                            <li><i class="fas fa-check text-green-600 mr-2"></i>Appropriate diagnostic workup</li>
                            <li><i class="fas fa-check text-green-600 mr-2"></i>Recognition of red flags</li>
                        </ul>
                        <ul class="space-y-1">
                            <li><i class="fas fa-check text-green-600 mr-2"></i>Timely consultation when indicated</li>
                            <li><i class="fas fa-check text-green-600 mr-2"></i>Consideration of special populations
                            </li>
                            <li><i class="fas fa-check text-green-600 mr-2"></i>Clear discharge instructions</li>
                            <li><i class="fas fa-check text-green-600 mr-2"></i>Quality follow-up care</li>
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
                <h2 class="section-title">An elderly patient with atrial fibrillation presents with severe abdominal
                    pain, but their physical exam is relatively benign. What diagnosis must be considered?</h2>
                <div class="space-y-3 mt-6">
                    <div class="quiz-option" data-on-click="selectQuizAnswer(this, 0, 1)">
                        <span class="font-bold mr-3">A.</span>
                        <div>Diverticulitis</div>
                    </div>
                    <div class="quiz-option" data-on-click="selectQuizAnswer(this, 1, 1)">
                        <span class="font-bold mr-3">B.</span>
                        <div>Mesenteric Ischemia</div>
                    </div>
                    <div class="quiz-option" data-on-click="selectQuizAnswer(this, 2, 1)">
                        <span class="font-bold mr-3">C.</span>
                        <div>Appendicitis</div>
                    </div>
                    <div class="quiz-option" data-on-click="selectQuizAnswer(this, 3, 1)">
                        <span class="font-bold mr-3">D.</span>
                        <div>Gastritis</div>
                    </div>
                </div>
                <div id="quizExplanation1" class="quiz-explanation mt-6" style="display: none;">
                    <h4>Mesenteric Ischemia</h4>
                    <p>'Pain out of proportion to the exam' is the classic presentation for acute mesenteric
                        ischemia. Atrial fibrillation is a major risk factor due to the potential for emboli to the
                        mesenteric arteries.</p>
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
                <h2 class="section-title">What is the most appropriate initial imaging modality for a 28-year-old female
                    with RLQ pain and a positive pregnancy test?</h2>
                <div class="space-y-3 mt-6">
                    <div class="quiz-option" data-on-click="selectQuizAnswer(this, 0, 2)">
                        <span class="font-bold mr-3">A.</span>
                        <div>CT Abdomen/Pelvis with contrast</div>
                    </div>
                    <div class="quiz-option" data-on-click="selectQuizAnswer(this, 1, 2)">
                        <span class="font-bold mr-3">B.</span>
                        <div>Abdominal X-ray</div>
                    </div>
                    <div class="quiz-option" data-on-click="selectQuizAnswer(this, 2, 2)">
                        <span class="font-bold mr-3">C.</span>
                        <div>Transvaginal Ultrasound</div>
                    </div>
                    <div class="quiz-option" data-on-click="selectQuizAnswer(this, 3, 2)">
                        <span class="font-bold mr-3">D.</span>
                        <div>MRI Abdomen</div>
                    </div>
                </div>
                <div id="quizExplanation2" class="quiz-explanation mt-6" style="display: none;">
                    <h4>Transvaginal Ultrasound</h4>
                    <p>In a pregnant patient with abdominal pain, the primary goal is to rule out a
                        life-threatening ectopic pregnancy. A transvaginal ultrasound is the test of choice as it can
                        visualize an intrauterine pregnancy and identify potential adnexal masses or free fluid, without
                        using ionizing radiation.</p>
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
                <h2 class="section-title">A patient presents with RUQ pain, fever, and jaundice. Which lab finding would
                    be most expected?</h2>
                <div class="space-y-3 mt-6">
                    <div class="quiz-option" data-on-click="selectQuizAnswer(this, 0, 3)">
                        <span class="font-bold mr-3">A.</span>
                        <div>Lipase > 3x ULN</div>
                    </div>
                    <div class="quiz-option" data-on-click="selectQuizAnswer(this, 1, 3)">
                        <span class="font-bold mr-3">B.</span>
                        <div>Elevated Alk Phos & Bilirubin</div>
                    </div>
                    <div class="quiz-option" data-on-click="selectQuizAnswer(this, 2, 3)">
                        <span class="font-bold mr-3">C.</span>
                        <div>Large blood on urinalysis</div>
                    </div>
                    <div class="quiz-option" data-on-click="selectQuizAnswer(this, 3, 3)">
                        <span class="font-bold mr-3">D.</span>
                        <div>Normal WBC count</div>
                    </div>
                </div>
                <div id="quizExplanation3" class="quiz-explanation mt-6" style="display: none;">
                    <h4>Elevated Alk Phos & Bilirubin</h4>
                    <p>This presentation (Charcot's triad) is classic for acute cholangitis, an infection of
                        the biliary tree. This causes a cholestatic pattern of liver injury, leading to a significant
                        elevation in alkaline phosphatase and total bilirubin.</p>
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
                <h2 class="section-title">Which of the following is the primary role of a plain abdominal X-ray in the
                    workup of abdominal pain?</h2>
                <div class="space-y-3 mt-6">
                    <div class="quiz-option" data-on-click="selectQuizAnswer(this, 0, 4)">
                        <span class="font-bold mr-3">A.</span>
                        <div>Diagnosing appendicitis</div>
                    </div>
                    <div class="quiz-option" data-on-click="selectQuizAnswer(this, 1, 4)">
                        <span class="font-bold mr-3">B.</span>
                        <div>Diagnosing cholecystitis</div>
                    </div>
                    <div class="quiz-option" data-on-click="selectQuizAnswer(this, 2, 4)">
                        <span class="font-bold mr-3">C.</span>
                        <div>Detecting free air or bowel obstruction</div>
                    </div>
                    <div class="quiz-option" data-on-click="selectQuizAnswer(this, 3, 4)">
                        <span class="font-bold mr-3">D.</span>
                        <div>Detecting kidney stones</div>
                    </div>
                </div>
                <div id="quizExplanation4" class="quiz-explanation mt-6" style="display: none;">
                    <h4>Detecting free air or bowel obstruction</h4>
                    <p>Plain films have very limited utility in the modern ED. Their main roles are to look for
                        signs of a perforated viscus (free intraperitoneal air) or significant bowel dilation concerning
                        for a high-grade obstruction.</p>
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
                <h2 class="section-title">In a stable patient with suspected renal colic, which analgesic is a good
                    opioid-sparing option?</h2>
                <div class="space-y-3 mt-6">
                    <div class="quiz-option" data-on-click="selectQuizAnswer(this, 0, 5)">
                        <span class="font-bold mr-3">A.</span>
                        <div>Meperidine</div>
                    </div>
                    <div class="quiz-option" data-on-click="selectQuizAnswer(this, 1, 5)">
                        <span class="font-bold mr-3">B.</span>
                        <div>Ketorolac</div>
                    </div>
                    <div class="quiz-option" data-on-click="selectQuizAnswer(this, 2, 5)">
                        <span class="font-bold mr-3">C.</span>
                        <div>Acetaminophen</div>
                    </div>
                    <div class="quiz-option" data-on-click="selectQuizAnswer(this, 3, 5)">
                        <span class="font-bold mr-3">D.</span>
                        <div>Ondansetron</div>
                    </div>
                </div>
                <div id="quizExplanation5" class="quiz-explanation mt-6" style="display: none;">
                    <h4>Ketorolac</h4>
                    <p>Ketorolac (Toradol) is an effective NSAID for renal colic, providing pain relief
                        comparable to opioids while reducing the need for narcotics. It's supported by multiple studies
                        as a first-line agent in appropriate patients without contraindications.</p>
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

    <!-- Slide 28: References -->
    <div class="slide" id="slide28">
        <div class="container">
            <div class="header">
                <h1>References</h1>
                <p>Evidence-Based Practice</p>
            </div>
            <div class="content">
                <h2 class="section-title">Key Guidelines and Studies</h2>
                <div class="space-y-4">
                    <div class="bg-red-50 p-4 rounded-lg">
                        <h4 class="font-bold text-red-800">Rosen's Emergency Medicine (10th Ed.)</h4>
                        <p>Chapter 77: Abdominal Pain. The foundational text for the evidence-based approach presented.
                        </p>
                    </div>
                    <div class="bg-blue-50 p-4 rounded-lg">
                        <h4 class="font-bold text-blue-800">ACEP Clinical Policy: Acute Abdominal Pain (2017)</h4>
                        <p>Provides key recommendations on the evaluation and management of adult patients presenting
                            with acute, non-traumatic abdominal pain.</p>
                    </div>
                    <div class="bg-green-50 p-4 rounded-lg">
                        <h4 class="font-bold text-green-800">ACR Appropriateness Criteria®</h4>
                        <p>The American College of Radiology provides evidence-based guidelines for choosing the correct
                            imaging modality for various presentations of abdominal pain.</p>
                    </div>
                </div>
                <div class="text-center mt-8 text-sm text-gray-500">
                    <p>This presentation is for educational purposes only.</p>
                </div>
                <!-- Final Registration CTA - Enhanced Design -->
                <div
                    class="relative bg-gradient-to-br from-yellow-50 via-amber-50 to-orange-50 border-2 border-yellow-400 rounded-xl p-8 mb-8 text-center overflow-hidden shadow-lg">
                    <div class="absolute top-0 right-0 w-32 h-32 bg-yellow-200/30 rounded-full -mr-16 -mt-16"></div>
                    <div class="absolute bottom-0 left-0 w-24 h-24 bg-orange-200/30 rounded-full -ml-12 -mb-12"></div>
                    <div class="relative z-10">
                        <div
                            class="w-16 h-16 bg-gradient-to-br from-yellow-400 to-orange-500 rounded-full flex items-center justify-center mx-auto mb-4 shadow-lg">
                            <i class="fas fa-gift text-white text-2xl"></i>
                        </div>
                        <h3 class="text-2xl font-bold text-yellow-900 mb-3">Enjoying This Demo?</h3>
                        <p class="text-yellow-800 mb-6 text-lg max-w-2xl mx-auto leading-relaxed">Register for FREE to
                            access all courses, track your progress, save your learning, and unlock premium features!
                        </p>
                        <a href="../../auth/register.php?demo=true&course=AbdominalPain"
                            class="inline-flex items-center gap-3 bg-gradient-to-r from-blue-600 to-indigo-600 hover:from-blue-700 hover:to-indigo-700 text-white font-bold px-8 py-4 rounded-xl transition-all shadow-xl hover:shadow-2xl transform hover:scale-105 text-lg">
                            <i class="fas fa-user-plus text-xl"></i>Register Now - It's Free!
                            <i class="fas fa-arrow-right"></i>
                        </a>
                        <p class="text-sm text-yellow-700 mt-4 opacity-80">
                            <i class="fas fa-shield-alt mr-1"></i>No credit card required • Instant access
                        </p>
                    </div>
                </div>

                <div class="flex justify-between mt-8">
                    <button class="btn btn-secondary" data-on-click="prevSlide()"><i class="fas fa-arrow-left"></i>
                        Previous</button>
                    <button class="btn" data-on-click="redirectToRegistration()">
                        <i class="fas fa-user-plus mr-2"></i>Register for Full Access
                    </button>
                    <button class="btn" data-on-click="resetPresentation()">Restart <i class="fas fa-redo"></i></button>
                </div>
            </div>
        </div>
    </div>

    <script nonce="<?php echo $cspNonce; ?>">
        let currentSlide = 1;
        const totalSlides = 28;
        let currentQuestion = 0;

        // Ensure cache is initialized if not already done
        if (typeof initCache === 'function') {
            initCache();
        } else {
            // Fallback initialization
            slideCounterEl = document.getElementById('slideCounter');
            currentSlideNumEl = document.getElementById('currentSlideNum');
            totalSlidesNumEl = document.getElementById('totalSlidesNum');
            progressFillEl = document.querySelector('.progress-fill');
        }

        // Re-initialize on DOM ready (in case elements weren't ready before)
        document.addEventListener('DOMContentLoaded', () => {
            if (typeof initCache === 'function') {
                initCache();
            }
            // Initialize first slide
            showSlide(1);
            updateSlideCounter();
        });

        const questions = [
            {
                question: "An elderly patient with atrial fibrillation presents with severe abdominal pain, but their physical exam is relatively benign. What diagnosis must be considered?",
                options: ["Diverticulitis", "Mesenteric Ischemia", "Appendicitis", "Gastritis"],
                correct: 1,
                explanation: "Correct. 'Pain out of proportion to the exam' is the classic presentation for acute mesenteric ischemia. Atrial fibrillation is a major risk factor due to the potential for emboli to the mesenteric arteries."
            },
            {
                question: "What is the most appropriate initial imaging modality for a 28-year-old female with RLQ pain and a positive pregnancy test?",
                options: ["CT Abdomen/Pelvis with contrast", "Abdominal X-ray", "Transvaginal Ultrasound", "MRI Abdomen"],
                correct: 2,
                explanation: "Correct. In a pregnant patient with abdominal pain, the primary goal is to rule out a life-threatening ectopic pregnancy. A transvaginal ultrasound is the test of choice as it can visualize an intrauterine pregnancy and identify potential adnexal masses or free fluid, without using ionizing radiation."
            },
            {
                question: "A patient presents with RUQ pain, fever, and jaundice. Which lab finding would be most expected?",
                options: ["Lipase > 3x ULN", "Elevated Alk Phos & Bilirubin", "Large blood on urinalysis", "Normal WBC count"],
                correct: 1,
                explanation: "Correct. This presentation (Charcot's triad) is classic for acute cholangitis, an infection of the biliary tree. This causes a cholestatic pattern of liver injury, leading to a significant elevation in alkaline phosphatase and total bilirubin."
            },
            {
                question: "Which of the following is the primary role of a plain abdominal X-ray in the workup of abdominal pain?",
                options: ["Diagnosing appendicitis", "Diagnosing cholecystitis", "Detecting free air or bowel obstruction", "Detecting kidney stones"],
                correct: 2,
                explanation: "Correct. Plain films have very limited utility in the modern ED. Their main roles are to look for signs of a perforated viscus (free intraperitoneal air) or significant bowel dilation concerning for a high-grade obstruction."
            },
            {
                question: "In a stable patient with suspected renal colic, which analgesic is a good opioid-sparing option?",
                options: ["Meperidine", "Ketorolac", "Acetaminophen", "Ondansetron"],
                correct: 1,
                explanation: "Correct. Ketorolac (Toradol) is an effective NSAID for renal colic, providing pain relief comparable to opioids while reducing the need for narcotics. It's supported by multiple studies as a first-line agent in appropriate patients without contraindications."
            }
        ];

        function updateProgress() {
            try {
                if (!progressFillEl) {
                    progressFillEl = document.querySelector('.progress-fill');
                }
                if (progressFillEl) {
                    const percentage = ((currentSlide - 1) / (totalSlides - 1)) * 100;
                    progressFillEl.style.width = `${percentage}%`;
                }
            } catch (e) {
                console.warn('Progress update failed:', e);
            }
        }

        function showSlide(slideNumber) {
            try {
                // Validate slide number
                if (slideNumber < 1 || slideNumber > totalSlides) {
                    console.warn(`Invalid slide number: ${slideNumber}`);
                    return;
                }

                // Hide all slides efficiently
                const slides = document.querySelectorAll('.slide');
                for (let i = 0; i < slides.length; i++) {
                    slides[i].classList.remove('active');
                }

                // Show target slide
                const newSlide = document.getElementById(`slide${slideNumber}`);
                if (newSlide) {
                    newSlide.classList.add('active');
                    currentSlide = slideNumber;
                    updateProgress();
                    updateSlideCounter();
                    // Use requestAnimationFrame for smoother scrolling
                    requestAnimationFrame(() => {
                        window.scrollTo({ top: 0, behavior: 'smooth' });
                    });
                } else {
                    console.error(`Slide ${slideNumber} not found`);
                }
            } catch (error) {
                console.error('Error in showSlide:', error);
                // Fallback: try to show slide 1
                if (slideNumber !== 1) {
                    showSlide(1);
                }
            }
        }
        function nextSlide() {
            try {
                if (currentSlide < totalSlides) {
                    showSlide(currentSlide + 1);
                } else {
                    // Already at last slide
                    console.log('Already at last slide');
                }
            } catch (error) {
                console.error('Error in nextSlide:', error);
                // Try to recover by going to slide 1
                try {
                    showSlide(1);
                } catch (e) {
                    console.error('Recovery failed:', e);
                }
            }
        }

        function prevSlide() {
            try {
                if (currentSlide > 1) {
                    showSlide(currentSlide - 1);
                } else {
                    // Already at first slide
                    console.log('Already at first slide');
                }
            } catch (error) {
                console.error('Error in prevSlide:', error);
                // Try to recover by going to slide 1
                try {
                    showSlide(1);
                } catch (e) {
                    console.error('Recovery failed:', e);
                }
            }
        }

        function showDetails(type) {
            const detailsContainer = document.getElementById('details');
            let content = '';
            switch (type) {
                case 'ruq':
                    content = `<div class="p-4 bg-yellow-50 rounded-lg border-l-4 border-yellow-500">
                                <h3 class="font-bold text-xl text-yellow-700 mb-2">Right Upper Quadrant (RUQ)</h3>
                                <p><strong>Key Diagnoses:</strong> Cholecystitis, Biliary Colic, Cholangitis, Hepatitis, Fitz-Hugh-Curtis Syndrome.</p>
                                <p><strong>Workup Focus:</strong> Ultrasound is the primary imaging modality. Check LFTs.</p></div>`;
                    break;
                case 'luq':
                    content = `<div class="p-4 bg-red-50 rounded-lg border-l-4 border-red-500">
                                <h3 class="font-bold text-xl text-red-700 mb-2">Left Upper Quadrant (LUQ)</h3>
                                <p><strong>Key Diagnoses:</strong> Splenic infarct or rupture, Gastritis, Peptic Ulcer Disease.</p>
                                <p><strong>Workup Focus:</strong> Consider CT scan, especially after trauma. An EKG is crucial to rule out cardiac causes.</p></div>`;
                    break;
                case 'rlq':
                    content = `<div class="p-4 bg-blue-50 rounded-lg border-l-4 border-blue-500">
                                <h3 class="font-bold text-xl text-blue-700 mb-2">Right Lower Quadrant (RLQ)</h3>
                                <p><strong>Key Diagnoses:</strong> Appendicitis, Ovarian Torsion, Ectopic Pregnancy, Pelvic Inflammatory Disease (PID), Hernia, Nephrolithiasis.</p>
                                <p><strong>Workup Focus:</strong> CT for appendicitis. Ultrasound for GYN pathology. Always get a pregnancy test.</p></div>`;
                    break;
                case 'llq':
                    content = `<div class="p-4 bg-green-50 rounded-lg border-l-4 border-green-500">
                                <h3 class="font-bold text-xl text-green-700 mb-2">Left Lower Quadrant (LLQ)</h3>
                                <p><strong>Key Diagnoses:</strong> Diverticulitis, Ovarian Torsion, Ectopic Pregnancy, PID, Hernia, Nephrolithiasis.</p>
                                <p><strong>Workup Focus:</strong> CT is the test of choice for suspected diverticulitis. Ultrasound for GYN causes.</p></div>`;
                    break;
                case 'epigastric':
                    content = `<div class="p-4 bg-purple-50 rounded-lg border-l-4 border-purple-500">
                                <h3 class="font-bold text-xl text-purple-700 mb-2">Epigastric</h3>
                                <p><strong>Key Diagnoses:</strong> Pancreatitis, Peptic Ulcer Disease, Gastritis, GERD, MI, AAA.</p>
                                <p><strong>Workup Focus:</strong> Check a lipase. Get an ECG to rule out an inferior MI.</p></div>`;
                    break;
                case 'diffuse':
                    content = `<div class="p-4 bg-gray-50 rounded-lg border-l-4 border-gray-500">
                                <h3 class="font-bold text-xl text-gray-700 mb-2">Diffuse / Generalized</h3>
                                <p><strong>Key Diagnoses:</strong> Bowel Obstruction, Mesenteric Ischemia, DKA, Peritonitis.</p>
                                <p><strong>Workup Focus:</strong> Look for surgical causes. A lactate can be a clue for ischemia.</p></div>`;
                    break;
            }
            detailsContainer.innerHTML = content;
            detailsContainer.scrollIntoView({ behavior: 'smooth', block: 'center' });
        }

        function selectQuizAnswer(element, selectedIndex, questionNumber) {
            const options = element.parentNode.querySelectorAll('.quiz-option');
            const correctAnswers = [1, 2, 1, 2, 1]; // Correct answers for questions 1-5 (0-indexed: B, C, B, C, B)
            const explanationDiv = document.getElementById(`quizExplanation${questionNumber}`);
            const explanationHeader = explanationDiv.querySelector('h4');
            const isCorrect = selectedIndex === correctAnswers[questionNumber - 1];

            // Store original title if not already stored
            if (!explanationHeader.getAttribute('data-original-text')) {
                explanationHeader.setAttribute('data-original-text', explanationHeader.textContent);
            }
            const originalText = explanationHeader.getAttribute('data-original-text');

            // Disable all options
            options.forEach(opt => {
                opt.classList.add('disabled');
                opt.onclick = null;
            });

            // Show result
            if (isCorrect) {
                element.classList.add('selected', 'correct');
                explanationHeader.textContent = "Correct! " + originalText;
                explanationHeader.className = "text-green-600 font-bold text-xl mb-2";
                if (document.body.classList.contains('dark-mode')) {
                    explanationHeader.classList.add('text-green-400');
                }
            } else {
                element.classList.add('selected', 'incorrect');
                // Also show the correct answer
                options[correctAnswers[questionNumber - 1]].classList.add('correct');
                explanationHeader.textContent = "Incorrect. " + originalText;
                explanationHeader.className = "text-red-600 font-bold text-xl mb-2";
                if (document.body.classList.contains('dark-mode')) {
                    explanationHeader.classList.add('text-red-400');
                }
            }

            explanationDiv.style.display = 'block';

            // Show next button
            const nextBtn = document.getElementById(`nextBtn${questionNumber}`);
            if (nextBtn) nextBtn.style.display = 'inline-flex';
        }


        function startQuiz() {
            // Navigate to first quiz slide (slide 23)
            showSlide(23);
        }

        function resetPresentation() {
            try {
                const detailsEl = document.getElementById('details');
                if (detailsEl) detailsEl.innerHTML = '';
                const authorBox = document.getElementById('author-box');
                if (authorBox) authorBox.style.display = 'flex';
                showSlide(1);
            } catch (error) {
                console.error('Error resetting presentation:', error);
            }
        }

        function showRedFlagDetails(type) {
            const detailsContainer = document.getElementById('redflag-details');
            let content = '';
            switch (type) {
                case 'aaa':
                    content = `<div class="p-4 bg-red-100 rounded-lg border-l-4 border-red-500"><h3 class="font-bold text-xl text-red-700 mb-2">Abdominal Aortic Aneurysm (AAA)</h3><p>Sudden pain, hypotension, pulsatile mass. Diagnose with bedside US; >5cm needs emergent surgery.</p></div>`;
                    break;
                case 'ischemia':
                    content = `<div class="p-4 bg-red-100 rounded-lg border-l-4 border-red-500"><h3 class="font-bold text-xl text-red-700 mb-2">Mesenteric Ischemia</h3><p>"Pain out of proportion to exam," often with history of afib or vascular disease. Check lactate; CTA for diagnosis.</p></div>`;
                    break;
                case 'ectopic':
                    content = `<div class="p-4 bg-red-100 rounded-lg border-l-4 border-red-500"><h3 class="font-bold text-xl text-red-700 mb-2">Ectopic Pregnancy</h3><p>Any pregnant female with abdominal pain or bleeding. US to confirm; rupture is life-threatening.</p></div>`;
                    break;
                case 'perforation':
                    content = `<div class="p-4 bg-red-100 rounded-lg border-l-4 border-red-500"><h3 class="font-bold text-xl text-red-700 mb-2">Bowel Perforation</h3><p>Rigid abdomen, signs of peritonitis, free air on imaging. Needs emergent surgical intervention.</p></div>`;
                    break;
                case 'torsion':
                    content = `<div class="p-4 bg-red-100 rounded-lg border-l-4 border-red-500"><h3 class="font-bold text-xl text-red-700 mb-2">Testicular/Ovarian Torsion</h3><p>Sudden, severe, unilateral pain. Doppler US for diagnosis; time-sensitive to prevent tissue loss.</p></div>`;
                    break;
                case 'mi':
                    content = `<div class="p-4 bg-red-100 rounded-lg border-l-4 border-red-500"><h3 class="font-bold text-xl text-red-700 mb-2">Myocardial Infarction</h3><p>Epigastric pain can be the only symptom of an inferior MI. Always get an ECG.</p></div>`;
                    break;
            }
            detailsContainer.innerHTML = content;
            detailsContainer.scrollIntoView({ behavior: 'smooth', block: 'center' });
        }
    </script>
    <a href="../../auth/register.php?demo=true&course=AbdominalPain" class="complete-btn"
        style="background: linear-gradient(135deg, #10b981, #059669);" title="Register for Full Access">
        <i class="fas fa-user-plus"></i>
        <span>Register Free</span>
    </a>

    <script nonce="<?php echo $cspNonce; ?>">
        // Theme Restoration
        if (localStorage.getItem('theme') === 'dark') {
            document.body.classList.add('dark-mode');
            const icon = document.querySelector('.theme-toggle-btn i');
            if (icon) {
                icon.classList.remove('fa-moon');
                icon.classList.add('fa-sun');
            }
        }


    </script>
</body>

</html>
