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
$courseTitle = 'Female Pelvic Pain';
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

        .quiz-option {
            background: linear-gradient(135deg, white, rgba(236, 72, 153, 0.02));
            border: 2px solid rgba(236, 72, 153, 0.2);
            border-radius: 12px;
            padding: 1.25rem;
            margin: 0.75rem 0;
            cursor: pointer;
            transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
            position: relative;
            overflow: hidden;
        }

        .quiz-option::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(236, 72, 153, 0.1), transparent);
            transition: left 0.5s ease;
        }

        .quiz-option:hover::before {
            left: 100%;
        }

        .quiz-option:hover {
            border-color: var(--primary);
            background: linear-gradient(135deg, rgba(236, 72, 153, 0.03), white);
            transform: translateX(8px);
            box-shadow: 0 8px 20px rgba(236, 72, 153, 0.15);
        }

        .quiz-option.selected.correct {
            background-color: #dcfce7;
            /* Green-100 */
            border-color: var(--success);
            color: #15803d;
            /* Green-700 */
            font-weight: 600;
            box-shadow: 0 8px 20px rgba(34, 197, 94, 0.3);
        }

        .quiz-option.selected.incorrect {
            background-color: #fee2e2;
            /* Red-100 */
            border-color: #dc2626;
            color: #b91c1c;
            /* Red-700 */
            box-shadow: 0 8px 20px rgba(239, 68, 68, 0.3);
        }

        .quiz-option.correct:not(.selected) {
            border-color: #22c55e;
            background: linear-gradient(135deg, #f0fdf4, rgba(34, 197, 94, 0.05));
            box-shadow: 0 8px 20px rgba(34, 197, 94, 0.2);
        }

        .quiz-option.disabled {
            cursor: default;
            opacity: 0.7;
            transform: none;
        }

        .quiz-explanation {
            margin-top: 1.5rem;
            padding: 1.5rem;
            background: linear-gradient(135deg, #f9fafb, rgba(236, 72, 153, 0.03));
            border-radius: 12px;
            border-left: 5px solid var(--primary);
            box-shadow: 0 4px 12px rgba(236, 72, 153, 0.1);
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

        :root {
            --primary: #ec4899;
            --secondary: #be185d;
            --success: #22c55e;
            --warning: #f59e0b;
            --info: #06b6d4;
            --light: #fefefe;
            --dark: #0f172a;
            --accent: #f472b6;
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
            background: linear-gradient(135deg, #1e293b 0%, #0f172a 100%);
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
            background: linear-gradient(135deg, #334155, #1e293b) !important;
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
            background: linear-gradient(135deg, #334155, #1e293b) !important;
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
            background: linear-gradient(135deg, #fefefe 0%, rgba(236, 72, 153, 0.02) 100%);
            color: var(--dark);
            -webkit-font-smoothing: antialiased;
            -moz-osx-font-smoothing: grayscale;
            position: relative;
            transition: background 0.3s ease, color 0.3s ease;
        }

        body::before {
            content: '';
            position: fixed;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: radial-gradient(circle at 20% 80%, rgba(236, 72, 153, 0.03) 0%, transparent 50%), radial-gradient(circle at 80% 20%, rgba(190, 24, 93, 0.02) 0%, transparent 50%);
            pointer-events: none;
            z-index: -1;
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
            background: linear-gradient(135deg, white 0%, rgba(236, 72, 153, 0.02) 100%);
            border-radius: 20px;
            box-shadow: 0 20px 60px rgba(236, 72, 153, 0.1), 0 8px 20px rgba(0, 0, 0, 0.08);
            overflow: hidden;
            border: 1px solid rgba(236, 72, 153, 0.1);
            position: relative;
        }

        .container::before {
            content: '';
            position: absolute;
            top: -2px;
            left: -2px;
            right: -2px;
            bottom: -2px;
            background: linear-gradient(135deg, var(--primary), var(--secondary), var(--accent));
            border-radius: 22px;
            z-index: -1;
            opacity: 0.05;
        }

        .content {
            padding: clamp(1.5rem, 5vw, 3rem);
            position: relative;
        }

        .content::before {
            content: '';
            position: absolute;
            top: 0;
            left: 50%;
            transform: translateX(-50%);
            width: 60px;
            height: 4px;
            background: linear-gradient(90deg, var(--primary), var(--accent));
            border-radius: 2px;
            opacity: 0.6;
        }

        .section-title {
            color: var(--primary);
            font-size: clamp(1.5rem, 4vw, 2rem);
            margin-bottom: 1.5rem;
            border-left: 5px solid var(--primary);
            padding-left: 1rem;
            font-weight: 600;
            position: relative;
        }

        .section-title::before {
            content: '';
            position: absolute;
            left: -5px;
            top: 0;
            bottom: 0;
            width: 5px;
            background: linear-gradient(180deg, var(--primary), var(--accent));
            border-radius: 0 2px 2px 0;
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

        .header {
            background: linear-gradient(135deg, var(--primary), var(--secondary), var(--accent));
            color: white;
            padding: 2.5rem;
            text-align: center;
            position: relative;
            box-shadow: inset 0 4px 20px rgba(0, 0, 0, 0.1);
        }

        .header::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: url('data:image/svg+xml,<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 100 20"><defs><pattern id="grain" width="100" height="20" patternUnits="userSpaceOnUse"><circle cx="10" cy="10" r="1" fill="rgba(255,255,255,0.1)"/><circle cx="30" cy="5" r="0.5" fill="rgba(255,255,255,0.15)"/><circle cx="70" cy="15" r="0.8" fill="rgba(255,255,255,0.1)"/><circle cx="90" cy="8" r="0.6" fill="rgba(255,255,255,0.12)"/></pattern></defs><rect width="100" height="20" fill="url(%23grain)"/></svg>') repeat;
            opacity: 0.3;
            pointer-events: none;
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

        .icon-container {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 1.5rem;
            margin: 2rem 0;
        }

        .icon-card {
            background: linear-gradient(135deg, var(--light), rgba(236, 72, 153, 0.03));
            border-radius: 16px;
            padding: 2rem 1.5rem;
            text-align: center;
            transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
            cursor: pointer;
            border: 2px solid rgba(236, 72, 153, 0.1);
            position: relative;
            overflow: hidden;
        }

        .icon-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(236, 72, 153, 0.1), transparent);
            transition: left 0.6s ease;
        }

        .icon-card:hover::before {
            left: 100%;
        }

        .icon-card:hover {
            transform: translateY(-8px) scale(1.02);
            box-shadow: 0 20px 40px rgba(236, 72, 153, 0.25), 0 8px 16px rgba(0, 0, 0, 0.1);
            border-color: var(--primary);
            background: linear-gradient(135deg, rgba(236, 72, 153, 0.05), var(--light));
        }

        .icon-card i {
            font-size: 3.5rem;
            margin-bottom: 1.25rem;
            transition: all 0.3s ease;
            color: var(--primary);
            position: relative;
            z-index: 2;
        }

        .icon-card:hover i {
            color: var(--secondary);
            transform: scale(1.1) rotate(5deg);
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
            background: linear-gradient(135deg, white, rgba(236, 72, 153, 0.02));
            border: 2px solid rgba(236, 72, 153, 0.2);
            border-radius: 12px;
            padding: 1.25rem;
            margin: 0.75rem 0;
            cursor: pointer;
            transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
            position: relative;
            overflow: hidden;
        }

        .quiz-option::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(236, 72, 153, 0.1), transparent);
            transition: left 0.5s ease;
        }

        .quiz-option:hover::before {
            left: 100%;
        }

        .quiz-option:hover {
            border-color: var(--primary);
            background: linear-gradient(135deg, rgba(236, 72, 153, 0.03), white);
            transform: translateX(8px);
            box-shadow: 0 8px 20px rgba(236, 72, 153, 0.15);
        }

        .quiz-option.correct {
            border-color: #22c55e;
            background: linear-gradient(135deg, #f0fdf4, rgba(34, 197, 94, 0.05));
            box-shadow: 0 8px 20px rgba(34, 197, 94, 0.2);
        }

        .quiz-option.incorrect {
            border-color: #ef4444;
            background: linear-gradient(135deg, #fef2f2, rgba(239, 68, 68, 0.05));
            box-shadow: 0 8px 20px rgba(239, 68, 68, 0.2);
        }

        .quiz-option.disabled {
            cursor: default;
            opacity: 0.7;
            transform: none;
        }

        .quiz-explanation {
            margin-top: 1.5rem;
            padding: 1.5rem;
            background: linear-gradient(135deg, #f9fafb, rgba(236, 72, 153, 0.03));
            border-radius: 12px;
            border-left: 5px solid var(--primary);
            box-shadow: 0 4px 12px rgba(236, 72, 153, 0.1);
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
    </script>
    <div class="progress-bar">
        <div class="progress-fill"></div>
    </div>

    <!-- Slide 1: Title Slide -->
    <div class="slide active" id="slide1">
        <div class="container">
            <div class="header">
                <h1><?php echo htmlspecialchars($courseTitle); ?></h1>
                <p><?php echo htmlspecialchars($courseSubtitle); ?> | <?php echo $courseYear; ?> Edition</p>
            </div>
            <div class="content">
                <div class="section-title">Course Overview</div>
                <p>This comprehensive course covers the emergency assessment and management of female pelvic pain, with
                    a focus on rapid identification of life-threatening conditions and evidence-based treatment
                    following current guideline-based emergency practice.</p>

                <div class="icon-container">
                    <div class="icon-card">
                        <i class="fas fa-clock"></i>
                        <h3>Rapid Assessment</h3>
                        <p>Time-critical evaluation within minutes</p>
                    </div>
                    <div class="icon-card">
                        <i class="fas fa-exclamation-triangle"></i>
                        <h3>Life-Threatening Conditions</h3>
                        <p>Don't miss ectopic pregnancy, torsion, rupture</p>
                    </div>
                    <div class="icon-card">
                        <i class="fas fa-stethoscope"></i>
                        <h3>Evidence-Based Care</h3>
                        <p>Current ACEP and ACOG guidelines</p>
                    </div>
                </div>

                <div class="nav-buttons">
                    <button class="btn" data-on-click="nextSlide()">Begin Course <i class="fas fa-arrow-right"></i></button>
                </div>
            </div>
        </div>
    </div>

    <!-- Slide 2: Epidemiology and Scope -->
    <div class="slide" id="slide2">
        <div class="container">
            <div class="header">
                <h1>Epidemiology & Clinical Impact</h1>
                <p>Understanding the Scope of Female Pelvic Pain</p>
            </div>
            <div class="content">
                <div class="section-title">Key Statistics (2024 Data)</div>
                <div class="icon-container">
                    <div class="icon-card">
                        <i class="fas fa-chart-line"></i>
                        <h3>Prevalence</h3>
                        <p>1 in 7 women experience pelvic pain annually</p>
                    </div>
                    <div class="icon-card">
                        <i class="fas fa-ambulance"></i>
                        <h3>ED Visits</h3>
                        <p>2.8 million annual ED visits for pelvic pain</p>
                    </div>
                    <div class="icon-card">
                        <i class="fas fa-exclamation-circle"></i>
                        <h3>Missed Diagnoses</h3>
                        <p>20-40% of serious conditions initially missed</p>
                    </div>
                </div>

                <div class="section-title">Age Distribution</div>
                <p><strong>15-25 years:</strong> PID, ectopic pregnancy, ovarian cysts<br>
                    <strong>25-40 years:</strong> Ectopic pregnancy, ovarian torsion, endometriosis<br>
                    <strong>>40 years:</strong> Ovarian cancer, uterine pathology, diverticulitis
                </p>
                <div class="nav-buttons">
                    <button class="btn btn-secondary" data-on-click="prevSlide()"><i class="fas fa-arrow-left"></i>
                        Previous</button>
                    <button class="btn" data-on-click="nextSlide()">Next <i class="fas fa-arrow-right"></i></button>
                </div>
            </div>
        </div>
    </div>

    <!-- Slide 3: Initial Assessment -->
    <div class="slide" id="slide3">
        <div class="container">
            <div class="header">
                <h1>Initial Assessment</h1>
                <p>Critical First Minutes in the ED</p>
            </div>
            <div class="content">
                <div class="section-title">ABCs + Rapid Assessment</div>
                <div class="icon-container">
                    <div class="icon-card">
                        <i class="fas fa-heartbeat"></i>
                        <h3>Vital Signs</h3>
                        <p>BP, HR, RR, temp, orthostatics</p>
                    </div>
                    <div class="icon-card">
                        <i class="fas fa-user-md"></i>
                        <h3>Physical Exam</h3>
                        <p>Abdominal tenderness, rebound, guarding</p>
                    </div>
                    <div class="icon-card">
                        <i class="fas fa-vial"></i>
                        <h3>Labs</h3>
                        <p>B-hCG, CBC, UA, lactate if indicated</p>
                    </div>
                </div>

                <div class="section-title">Red Flags Requiring Immediate Action</div>
                <ul>
                    <li><strong>Hemodynamic instability</strong> - Hypotension, tachycardia</li>
                    <li><strong>Peritonitis signs</strong> - Rebound tenderness, rigidity</li>
                    <li><strong>Severe pain</strong> - Inability to ambulate or speak</li>
                    <li><strong>Pregnancy concerns</strong> - Known or possible pregnancy</li>
                </ul>

                <div class="nav-buttons">
                    <button class="btn btn-secondary" data-on-click="prevSlide()"><i class="fas fa-arrow-left"></i>
                        Previous</button>
                    <button class="btn" data-on-click="nextSlide()">Next <i class="fas fa-arrow-right"></i></button>
                </div>
            </div>
        </div>
    </div>

    <!-- Slide 4: Pain Characteristics -->
    <div class="slide" id="slide4">
        <div class="container">
            <div class="header">
                <h1>Pain Characteristics</h1>
                <p>Diagnostic Clues in Pelvic Pain</p>
            </div>
            <div class="content">
                <div class="section-title">Acute vs Chronic Pain Patterns</div>
                <div class="icon-container">
                    <div class="icon-card">
                        <i class="fas fa-bolt"></i>
                        <h3>Sudden Onset</h3>
                        <p>Acute: Ovarian torsion, rupture, ectopic</p>
                    </div>
                    <div class="icon-card">
                        <i class="fas fa-clock"></i>
                        <h3>Gradual Onset</h3>
                        <p>PID, endometriosis, fibroids</p>
                    </div>
                    <div class="icon-card">
                        <i class="fas fa-sync-alt"></i>
                        <h3>Cyclic Pain</h3>
                        <p>Menstrual-related: Dysmenorrhea, mittelschmerz</p>
                    </div>
                </div>

                <div class="section-title">Radiation Patterns</div>
                <p><strong>Shoulder pain:</strong> Diaphragmatic irritation (ectopic, PID)<br>
                    <strong>Rectal pain:</strong> Cul-de-sac involvement<br>
                    <strong>Flank pain:</strong> Ureteral obstruction<br>
                    <strong>Back pain:</strong> Retroperitoneal processes
                </p>

                <div class="nav-buttons">
                    <button class="btn btn-secondary" data-on-click="prevSlide()"><i class="fas fa-arrow-left"></i>
                        Previous</button>
                    <button class="btn" data-on-click="nextSlide()">Next <i class="fas fa-arrow-right"></i></button>
                </div>
            </div>
        </div>
    </div>

    <!-- Slide 5: Ectopic Pregnancy -->
    <div class="slide" id="slide5">
        <div class="container">
            <div class="header">
                <h1>Ectopic Pregnancy</h1>
                <p>Cannot Be Missed in ED</p>
            </div>
            <div class="content">
                <div class="section-title">Epidemiology & Risk Factors</div>
                <p><strong>Incidence:</strong> 1-2% of pregnancies<br>
                    <strong>Mortality:</strong> 9% if ruptured<br>
                    <strong>Risk factors:</strong> PID, smoking, IUD, IVF, previous ectopic
                </p>

                <div class="section-title">Clinical Presentation</div>
                <ul>
                    <li>Lower abdominal pain (70-80%)</li>
                    <li>Vaginal bleeding (50-60%)</li>
                    <li>Shoulder pain (ruptured cases)</li>
                    <li>Adnexal tenderness</li>
                </ul>

                <div class="section-title">Diagnostic Workup</div>
                <p><strong>Quantitative B-hCG:</strong> Absence of an IUP above the discriminatory zone raises concern
                    but is not diagnostic by itself<br>
                    <strong>Transvaginal ultrasound:</strong> First-line imaging test<br>
                    <strong>Culdocentesis:</strong> Largely replaced by sonography; if used, hemoperitoneum raises concern
                    for rupture
                </p>

                <div class="nav-buttons">
                    <button class="btn btn-secondary" data-on-click="prevSlide()"><i class="fas fa-arrow-left"></i>
                        Previous</button>
                    <button class="btn" data-on-click="nextSlide()">Next <i class="fas fa-arrow-right"></i></button>
                </div>
            </div>
        </div>
    </div>

    <!-- Slide 6: Ectopic Management -->
    <div class="slide" id="slide6">
        <div class="container">
            <div class="header">
                <h1>Ectopic Pregnancy Management</h1>
                <p>2024 ACOG Guidelines</p>
            </div>
            <div class="content">
                <div class="section-title">Stable Patients: Medical Management</div>
                <p><strong>Methotrexate protocol:</strong><br>
                    - B-hCG &lt;5000 mIU/mL<br>
                        - Hemodynamically stable<br>
                        - No fetal cardiac activity<br>
                        - Patient compliance ensured</p>

                <div class="section-title">Surgical Management</div>
                <p><strong>Laparoscopic salpingectomy:</strong> Preferred for ruptured ectopics<br>
                    <strong>Salpingostomy:</strong> Fertility preservation when possible
                </p>

                <div class="section-title">Ruptured Ectopic: ED Management</div>
                <ul>
                    <li>IV fluids and blood products as needed</li>
                    <li>Immediate surgical consultation</li>
                    <li>Rh-negative: RhoGAM administration</li>
                    <li>Pain control and antiemetics</li>
                </ul>

                <div class="nav-buttons">
                    <button class="btn btn-secondary" data-on-click="prevSlide()"><i class="fas fa-arrow-left"></i>
                        Previous</button>
                    <button class="btn" data-on-click="nextSlide()">Next <i class="fas fa-arrow-right"></i></button>
                </div>
            </div>
        </div>
    </div>

    <!-- Slide 7: Ovarian Torsion -->
    <div class="slide" id="slide7">
        <div class="container">
            <div class="header">
                <h1>Ovarian Torsion</h1>
                <p>Time-Sensitive Gynecologic Emergency</p>
            </div>
            <div class="content">
                <div class="section-title">Pathophysiology</div>
                <p>Complete or partial rotation of ovary around vascular pedicle<br>
                    <strong>Venous occlusion → arterial occlusion → infarction</strong><br>
                    <strong>Time window:</strong> 6-8 hours for ovarian salvage
                </p>

                <div class="section-title">Clinical Features</div>
                <ul>
                    <li>Sudden severe unilateral pelvic pain</li>
                    <li>Nausea and vomiting (70%)</li>
                    <li>Low-grade fever</li>
                    <li>Adnexal tenderness and mass</li>
                </ul>

                <div class="section-title">Imaging</div>
                <p><strong>Transvaginal ultrasound:</strong> Enlarged ovary, multiple follicles, absent Doppler flow<br>
                    <strong>CT/MRI:</strong> Useful when ultrasound inconclusive
                </p>

                <div class="section-title">Management</div>
                <p><strong>Immediate surgery:</strong> Laparoscopic detorsion ± oophorectomy<br>
                    <strong>Conservative approach:</strong> Detorsion alone in young patients
                </p>

                <div class="nav-buttons">
                    <button class="btn btn-secondary" data-on-click="prevSlide()"><i class="fas fa-arrow-left"></i>
                        Previous</button>
                    <button class="btn" data-on-click="nextSlide()">Next <i class="fas fa-arrow-right"></i></button>
                </div>
            </div>
        </div>
    </div>

    <!-- Slide 8: PID and TOA -->
    <div class="slide" id="slide8">
        <div class="container">
            <div class="header">
                <h1>Pelvic Inflammatory Disease</h1>
                <p>PID and Tubo-Ovarian Abscess</p>
            </div>
            <div class="content">
                <div class="section-title">CDC Diagnostic Criteria (2021)</div>
                <ul>
                    <li>Lower abdominal tenderness</li>
                    <li>Adnexal tenderness</li>
                    <li>Cervical motion tenderness</li>
                    <li>PLUS one of: fever, leukocytosis, purulent cervical discharge, elevated ESR/CRP</li>
                </ul>

                <div class="section-title">Antibiotic Regimen (CDC 2021)</div>
                <p><strong>Outpatient:</strong> Ceftriaxone 500mg IM + Doxycycline 100mg BID x14 days<br>
                    <strong>Inpatient:</strong> IV Cefoxitin + Doxycycline, or IV Gentamicin + Clindamycin
                </p>

                <div class="section-title">Tubo-Ovarian Abscess</div>
                <p><strong>Size &lt;7cm:</strong> IV antibiotics alone<br>
                            <strong>Size 7-9cm:</strong> Percutaneous drainage + antibiotics<br>
                            <strong>Size >9cm or rupture:</strong> Surgical intervention</p>

                <div class="nav-buttons">
                    <button class="btn btn-secondary" data-on-click="prevSlide()"><i class="fas fa-arrow-left"></i>
                        Previous</button>
                    <button class="btn" data-on-click="nextSlide()">Next <i class="fas fa-arrow-right"></i></button>
                </div>
            </div>
        </div>
    </div>

    <!-- Slide 9: Ovarian Cyst Complications -->
    <div class="slide" id="slide9">
        <div class="container">
            <div class="header">
                <h1>Ovarian Cyst Complications</h1>
                <p>Rupture, Hemorrhage, Torsion</p>
            </div>
            <div class="content">
                <div class="section-title">Functional Cyst Rupture</div>
                <p><strong>Most common:</strong> Corpus luteum cysts<br>
                    <strong>Presentation:</strong> Sudden pain, mild bleeding<br>
                    <strong>Management:</strong> Analgesia, observation, OCP for prevention
                </p>

                <div class="section-title">Hemorrhagic Cyst</div>
                <ul>
                    <li>Blood accumulation within cyst</li>
                    <li>Severe pain, peritoneal signs</li>
                    <li>US: Complex cyst with internal echoes</li>
                    <li>Management: Analgesia, follow-up imaging</li>
                </ul>

                <div class="section-title">Dermoid Cyst Complications</div>
                <p><strong>Torsion:</strong> Most common complication<br>
                    <strong>Rupture:</strong> Chemical peritonitis<br>
                    <strong>Malignancy:</strong> Rare but possible
                </p>

                <div class="nav-buttons">
                    <button class="btn btn-secondary" data-on-click="prevSlide()"><i class="fas fa-arrow-left"></i>
                        Previous</button>
                    <button class="btn" data-on-click="nextSlide()">Next <i class="fas fa-arrow-right"></i></button>
                </div>
            </div>
        </div>
    </div>

    <!-- Slide 10: Endometriosis & Adenomyosis -->
    <div class="slide" id="slide10">
        <div class="container">
            <div class="header">
                <h1>Endometriosis & Adenomyosis</h1>
                <p>Chronic Pelvic Pain Conditions</p>
            </div>
            <div class="content">
                <div class="section-title">Endometriosis</div>
                <p><strong>Prevalence:</strong> 10-15% of women<br>
                    <strong>ED presentation:</strong> Acute exacerbation of chronic pain<br>
                    <strong>Management:</strong> NSAIDs, hormonal suppression, surgical consultation
                </p>

                <div class="section-title">Adenomyosis</div>
                <ul>
                    <li>Endometrial tissue within myometrium</li>
                    <li>Heavy menstrual bleeding + dysmenorrhea</li>
                    <li>Enlarged uterus on exam/US</li>
                    <li>Management: NSAIDs, tranexamic acid, LNG-IUD</li>
                </ul>

                <div class="section-title">Red Flags in Chronic Pelvic Pain</div>
                <p>New onset pain, postmenopausal bleeding, unexplained weight loss, acute worsening of chronic pain</p>

                <div class="nav-buttons">
                    <button class="btn btn-secondary" data-on-click="prevSlide()"><i class="fas fa-arrow-left"></i>
                        Previous</button>
                    <button class="btn" data-on-click="nextSlide()">Next <i class="fas fa-arrow-right"></i></button>
                </div>
            </div>
        </div>
    </div>

    <!-- Slide 11: Uterine Pathology -->
    <div class="slide" id="slide11">
        <div class="container">
            <div class="header">
                <h1>Uterine Pathology</h1>
                <p>Fibroids, Polyps, Cancer</p>
            </div>
            <div class="content">
                <div class="section-title">Leiomyomas (Fibroids)</div>
                <p><strong>Prevalence:</strong> 20-40% of women >35<br>
                    <strong>Symptoms:</strong> Heavy bleeding, pelvic pressure, pain<br>
                    <strong>Acute complications:</strong> Torsion, infarction, degeneration
                </p>

                <div class="section-title">Endometrial Polyps</div>
                <ul>
                    <li>Hyperplastic endometrial tissue</li>
                    <li>Abnormal uterine bleeding</li>
                    <li>Diagnosis: Hysteroscopy or US</li>
                    <li>Management: Polypectomy</li>
                </ul>

                <div class="section-title">Endometrial Cancer</div>
                <p><strong>Postmenopausal bleeding:</strong> Must rule out malignancy<br>
                    <strong>Risk factors:</strong> Obesity, tamoxifen, unopposed estrogen<br>
                    <strong>Workup:</strong> Endometrial biopsy, hysteroscopy
                </p>

                <div class="nav-buttons">
                    <button class="btn btn-secondary" data-on-click="prevSlide()"><i class="fas fa-arrow-left"></i>
                        Previous</button>
                    <button class="btn" data-on-click="nextSlide()">Next <i class="fas fa-arrow-right"></i></button>
                </div>
            </div>
        </div>
    </div>

    <!-- Slide 12: Pregnancy-Related Pain -->
    <div class="slide" id="slide12">
        <div class="container">
            <div class="header">
                <h1>Pregnancy-Related Causes</h1>
                <p>First Trimester Complications</p>
            </div>
            <div class="content">
                <div class="section-title">Early Pregnancy Loss</div>
                <p><strong>Complete miscarriage:</strong> Closed cervix, no bleeding<br>
                    <strong>Incomplete miscarriage:</strong> Open cervix, heavy bleeding<br>
                    <strong>Missed miscarriage:</strong> No bleeding, closed cervix
                </p>

                <div class="section-title">Gestational Trophoblastic Disease</div>
                <ul>
                    <li>Hydatidiform mole: Complete vs partial</li>
                    <li>B-hCG levels markedly elevated</li>
                    <li>Theca lutein cysts on ultrasound</li>
                    <li>Management: Suction curettage, B-hCG monitoring</li>
                </ul>

                <div class="section-title">Hyperemesis Gravidarum</div>
                <p>Severe nausea/vomiting, weight loss >5%, electrolyte abnormalities<br>
                    <strong>Management:</strong> IV fluids, antiemetics, thiamine supplementation
                </p>

                <div class="nav-buttons">
                    <button class="btn btn-secondary" data-on-click="prevSlide()"><i class="fas fa-arrow-left"></i>
                        Previous</button>
                    <button class="btn" data-on-click="nextSlide()">Next <i class="fas fa-arrow-right"></i></button>
                </div>
            </div>
        </div>
    </div>

    <!-- Slide 13: Non-Gynecologic Causes -->
    <div class="slide" id="slide13">
        <div class="container">
            <div class="header">
                <h1>Non-Gynecologic Causes</h1>
                <p>Differential Diagnosis</p>
            </div>
            <div class="content">
                <div class="section-title">Gastrointestinal Causes</div>
                <div class="icon-container">
                    <div class="icon-card">
                        <i class="fas fa-plus"></i>
                        <h3>Appendicitis</h3>
                        <p>RUQ pain migrating to RLQ</p>
                    </div>
                    <div class="icon-card">
                        <i class="fas fa-utensils"></i>
                        <h3>Diverticulitis</h3>
                        <p>LLQ pain, fever, leukocytosis</p>
                    </div>
                    <div class="icon-card">
                        <i class="fas fa-burn"></i>
                        <h3>IBD Flare</h3>
                        <p>Chronic diarrhea, weight loss</p>
                    </div>
                </div>

                <div class="section-title">Urinary Tract Causes</div>
                <p><strong>Urinary retention:</strong> Suprapubic pain, inability to void<br>
                    <strong>Ureteral stone:</strong> Severe flank pain radiating to groin<br>
                    <strong>UTI/pyelonephritis:</strong> Dysuria, frequency, fever
                </p>

                <div class="nav-buttons">
                    <button class="btn btn-secondary" data-on-click="prevSlide()"><i class="fas fa-arrow-left"></i>
                        Previous</button>
                    <button class="btn" data-on-click="nextSlide()">Next <i class="fas fa-arrow-right"></i></button>
                </div>
            </div>
        </div>
    </div>

    <!-- Slide 14: Musculoskeletal Causes -->
    <div class="slide" id="slide14">
        <div class="container">
            <div class="header">
                <h1>Musculoskeletal Causes</h1>
                <p>Pelvic Girdle & Abdominal Wall</p>
            </div>
            <div class="content">
                <div class="section-title">Abdominal Wall Pain</div>
                <p><strong>Trigger points:</strong> Pain reproducible with palpation<br>
                    <strong>Carnett's sign:</strong> Pain increases with abdominal wall contraction<br>
                    <strong>Management:</strong> Local anesthetic injection, physical therapy
                </p>

                <div class="section-title">Pelvic Floor Dysfunction</div>
                <ul>
                    <li>Chronic pelvic pain syndrome</li>
                    <li>Dyspareunia, urinary frequency</li>
                    <li>Physical therapy, biofeedback</li>
                    <li>Consider pudendal nerve blocks</li>
                </ul>

                <div class="section-title">Hernias</div>
                <p><strong>Inguinal hernia:</strong> Bulge with Valsalva, reducible<br>
                    <strong>Spigelian hernia:</strong> Lateral abdominal wall<br>
                    <strong>Obturator hernia:</strong> Rare, medial thigh pain
                </p>

                <div class="nav-buttons">
                    <button class="btn btn-secondary" data-on-click="prevSlide()"><i class="fas fa-arrow-left"></i>
                        Previous</button>
                    <button class="btn" data-on-click="nextSlide()">Next <i class="fas fa-arrow-right"></i></button>
                </div>
            </div>
        </div>
    </div>

    <!-- Slide 15: Laboratory Evaluation -->
    <div class="slide" id="slide15">
        <div class="container">
            <div class="header">
                <h1>Laboratory Evaluation</h1>
                <p>Targeted Testing Strategy</p>
            </div>
            <div class="content">
                <div class="section-title">Universal Labs</div>
                <div class="icon-container">
                    <div class="icon-card">
                        <i class="fas fa-vial"></i>
                        <h3>Pregnancy Test</h3>
                        <p>Quantitative B-hCG for all reproductive age</p>
                    </div>
                    <div class="icon-card">
                        <i class="fas fa-microscope"></i>
                        <h3>Urinalysis</h3>
                        <p>Rule out UTI, microscopic hematuria</p>
                    </div>
                    <div class="icon-card">
                        <i class="fas fa-tint"></i>
                        <h3>CBC</h3>
                        <p>Anemia, infection, leukemoid reaction</p>
                    </div>
                </div>

                <div class="section-title">Selective Testing</div>
                <p><strong>Suspected infection:</strong> GC/Chlamydia PCR, ESR, CRP<br>
                    <strong>Severe pain:</strong> Lactate, blood cultures<br>
                    <strong>Renal colic:</strong> Serum creatinine, urinalysis<br>
                    <strong>Postmenopausal:</strong> CA-125 (limited utility)
                </p>

                <div class="nav-buttons">
                    <button class="btn btn-secondary" data-on-click="prevSlide()"><i class="fas fa-arrow-left"></i>
                        Previous</button>
                    <button class="btn" data-on-click="nextSlide()">Next <i class="fas fa-arrow-right"></i></button>
                </div>
            </div>
        </div>
    </div>

    <!-- Slide 16: Imaging Studies -->
    <div class="slide" id="slide16">
        <div class="container">
            <div class="header">
                <h1>Imaging Studies</h1>
                <p>Ultrasound, CT, MRI Selection</p>
            </div>
            <div class="content">
                <div class="section-title">Pelvic Ultrasound</div>
                <p><strong>First-line imaging:</strong> Transvaginal preferred<br>
                    <strong>Findings:</strong> Free fluid, masses, ectopic, torsion<br>
                    <strong>Limitations:</strong> Poor for bowel pathology, retroperitoneum
                </p>

                <div class="section-title">CT Abdomen/Pelvis</div>
                <ul>
                    <li>Appendicitis, diverticulitis, abscess</li>
                    <li>Ureteral stones, renal pathology</li>
                    <li>IV contrast for vascular assessment</li>
                    <li>Consider pregnancy status</li>
                </ul>

                <div class="section-title">MRI</div>
                <p><strong>Indications:</strong> Indeterminate ultrasound, endometriosis evaluation<br>
                    <strong>Advantages:</strong> No radiation, excellent soft tissue detail<br>
                    <strong>Limitations:</strong> Time-consuming, claustrophobia
                </p>

                <div class="nav-buttons">
                    <button class="btn btn-secondary" data-on-click="prevSlide()"><i class="fas fa-arrow-left"></i>
                        Previous</button>
                    <button class="btn" data-on-click="nextSlide()">Next <i class="fas fa-arrow-right"></i></button>
                </div>
            </div>
        </div>
    </div>

    <!-- Slide 17: Pain Management -->
    <div class="slide" id="slide17">
        <div class="container">
            <div class="header">
                <h1>Pain Management</h1>
                <p>Multimodal Approach</p>
            </div>
            <div class="content">
                <div class="section-title">Acute Pain Management</div>
                <div class="icon-container">
                    <div class="icon-card">
                        <i class="fas fa-pills"></i>
                        <h3>NSAIDs</h3>
                        <p>Ketorolac 30mg IV, ibuprofen PO</p>
                    </div>
                    <div class="icon-card">
                        <i class="fas fa-syringe"></i>
                        <h3>Opiates</h3>
                        <p>Hydromorphone 1-2mg IV, fentanyl 50-100mcg</p>
                    </div>
                    <div class="icon-card">
                        <i class="fas fa-brain"></i>
                        <h3>Adjuncts</h3>
                        <p>Ketorolac + opioids for synergistic effect</p>
                    </div>
                </div>

                <div class="section-title">Pregnancy Considerations</div>
                <p><strong>NSAIDs:</strong> Avoid after 30 weeks gestation<br>
                    <strong>Opiates:</strong> Safe in pregnancy, morphine preferred<br>
                    <strong>Acetaminophen:</strong> First-line, 500-1000mg PO/IV
                </p>

                <div class="section-title">Opioid-Sparing Strategies</div>
                <ul>
                    <li>Regional blocks (TAP block, pudendal)</li>
                    <li>Ketorolac + acetaminophen</li>
                    <li>Non-pharmacologic: Heat, positioning</li>
                    <li>Consider underlying pathology treatment</li>
                </ul>

                <div class="nav-buttons">
                    <button class="btn btn-secondary" data-on-click="prevSlide()"><i class="fas fa-arrow-left"></i>
                        Previous</button>
                    <button class="btn" data-on-click="nextSlide()">Next <i class="fas fa-arrow-right"></i></button>
                </div>
            </div>
        </div>
    </div>

    <!-- Slide 18: Special Populations -->
    <div class="slide" id="slide18">
        <div class="container">
            <div class="header">
                <h1>Special Populations</h1>
                <p>Pediatric, Geriatric, Pregnancy</p>
            </div>
            <div class="content">
                <div class="section-title">Pediatric Considerations</div>
                <p><strong>Prepubertal:</strong> Consider ovarian torsion, appendicitis<br>
                    <strong>Adolescent:</strong> Ectopic pregnancy, PID, functional cysts<br>
                    <strong>Communication:</strong> Age-appropriate, parental involvement
                </p>

                <div class="section-title">Geriatric Patients</div>
                <ul>
                    <li>Consider malignancy, diverticulitis</li>
                    <li>Atypical presentations common</li>
                    <li>Polypharmacy considerations</li>
                    <li>Falls risk with opioid analgesics</li>
                </ul>

                <div class="section-title">Pregnancy</div>
                <p><strong>Radiation avoidance:</strong> US preferred over CT<br>
                    <strong>Medications:</strong> Category B/C drugs when possible<br>
                    <strong>Consultation:</strong> Early OB/GYN involvement
                </p>

                <div class="nav-buttons">
                    <button class="btn btn-secondary" data-on-click="prevSlide()"><i class="fas fa-arrow-left"></i>
                        Previous</button>
                    <button class="btn" data-on-click="nextSlide()">Next <i class="fas fa-arrow-right"></i></button>
                </div>
            </div>
        </div>
    </div>

    <!-- Slide 19: Complications & Pitfalls -->
    <div class="slide" id="slide19">
        <div class="container">
            <div class="header">
                <h1>Complications & Pitfalls</h1>
                <p>Avoiding Diagnostic Errors</p>
            </div>
            <div class="content">
                <div class="section-title">Common Diagnostic Errors</div>
                <div class="icon-container">
                    <div class="icon-card">
                        <i class="fas fa-eye-slash"></i>
                        <h3>Missed Ectopic</h3>
                        <p>Always rule out in reproductive age women</p>
                    </div>
                    <div class="icon-card">
                        <i class="fas fa-clock"></i>
                        <h3>Delayed Torsion</h3>
                        <p>Time-sensitive: 6-8 hour window</p>
                    </div>
                    <div class="icon-card">
                        <i class="fas fa-stethoscope"></i>
                        <h3>Inadequate Exam</h3>
                        <p>Complete pelvic exam essential</p>
                    </div>
                </div>

                <div class="section-title">Legal Considerations</div>
                <ul>
                    <li>Document complete history and exam</li>
                    <li>Consultation notes for referrals</li>
                    <li>Patient education on return precautions</li>
                    <li>Clear discharge instructions</li>
                </ul>

                <div class="section-title">Follow-up Planning</div>
                <p>Primary care or specialty follow-up within 1-2 weeks<br>
                    Clear return instructions for worsening symptoms</p>

                <div class="nav-buttons">
                    <button class="btn btn-secondary" data-on-click="prevSlide()"><i class="fas fa-arrow-left"></i>
                        Previous</button>
                    <button class="btn" data-on-click="nextSlide()">Next <i class="fas fa-arrow-right"></i></button>
                </div>
            </div>
        </div>
    </div>

    <!-- Slide 20: Case Studies -->
    <div class="slide" id="slide20">
        <div class="container">
            <div class="header">
                <h1>Case Studies</h1>
                <p>Clinical Decision Making</p>
            </div>
            <div class="content">
                <div class="section-title">Case 1: 28-year-old female, sudden severe RLQ pain</div>
                <p><strong>Presentation:</strong> Acute onset pain, nausea, tachycardia<br>
                    <strong>B-hCG:</strong> Positive, 1800 mIU/mL<br>
                    <strong>US:</strong> No IUP, complex adnexal mass<br>
                    <strong>Diagnosis:</strong> Ectopic pregnancy with rupture
                </p>

                <div class="section-title">Case 2: 35-year-old female, gradual LLQ pain</div>
                <p><strong>Presentation:</strong> Fever, cervical discharge, bilateral adnexal tenderness<br>
                    <strong>Labs:</strong> Leukocytosis, elevated ESR<br>
                    <strong>Diagnosis:</strong> Pelvic inflammatory disease
                </p>

                <div class="section-title">Key Learning Points</div>
                <ul>
                    <li>Pregnancy must be ruled out in reproductive age women</li>
                    <li>Gradual onset with systemic symptoms suggests infection</li>
                    <li>Imaging guides management decisions</li>
                    <li>Early consultation prevents complications</li>
                </ul>

                <div class="nav-buttons">
                    <button class="btn btn-secondary" data-on-click="prevSlide()"><i class="fas fa-arrow-left"></i>
                        Previous</button>
                    <button class="btn" data-on-click="nextSlide()">Start Quiz <i class="fas fa-arrow-right"></i></button>
                </div>
            </div>
        </div>
    </div>

    <!-- Slide 21: Quiz Start -->
    <div class="slide" id="slide21">
        <div class="container">
            <div class="header">
                <h1>Knowledge Assessment</h1>
                <p>Test Your Understanding</p>
            </div>
            <div class="content">
                <div class="section-title">Emergency Medicine Quiz</div>
                <p>You will now be tested on key concepts in female pelvic pain management. This quiz consists of 5
                    multiple-choice questions designed to reinforce critical decision-making skills.</p>

                <div class="icon-container">
                    <div class="icon-card">
                        <i class="fas fa-brain"></i>
                        <h3>Clinical Reasoning</h3>
                        <p>Apply evidence-based knowledge to patient scenarios</p>
                    </div>
                    <div class="icon-card">
                        <i class="fas fa-clock"></i>
                        <h3>Time Pressure</h3>
                        <p>Practice rapid assessment skills</p>
                    </div>
                    <div class="icon-card">
                        <i class="fas fa-check-circle"></i>
                        <h3>Immediate Feedback</h3>
                        <p>Learn from detailed explanations</p>
                    </div>
                </div>

                <div class="nav-buttons">
                    <button class="btn btn-secondary" data-on-click="prevSlide()"><i class="fas fa-arrow-left"></i>
                        Previous</button>
                    <button class="btn" data-on-click="showSlide(22)">Start Quiz <i class="fas fa-play"></i></button>
                </div>
            </div>
        </div>
    </div>

    <!-- Slide 22: Quiz Question 1 -->
    <div class="slide" id="slide22">
        <div class="container">
            <div class="header">
                <h1>Quiz Question 1</h1>
                <p>Female Pelvic Pain Assessment</p>
            </div>
            <div class="content">
                <div class="section-title">Clinical Scenario</div>
                <p>A 32-year-old female presents with acute onset severe right lower quadrant pain. She reports nausea
                    but no vomiting. Vital signs: BP 110/70, HR 95, RR 18, Temp 98.6°F. Pelvic exam reveals right
                    adnexal tenderness. B-hCG is positive at 2400 mIU/mL. Transvaginal ultrasound shows no intrauterine
                    pregnancy but a complex right adnexal mass.</p>

                <div class="section-title">What is the most likely diagnosis?</div>
                <div class="quiz-option" data-on-click="selectQuizAnswer(this, 0, 1)">
                    <span class="font-bold mr-3">A.</span> Ovarian torsion
                </div>
                <div class="quiz-option" data-on-click="selectQuizAnswer(this, 1, 1)">
                    <span class="font-bold mr-3">B.</span> Ruptured ectopic pregnancy
                </div>
                <div class="quiz-option" data-on-click="selectQuizAnswer(this, 2, 1)">
                    <span class="font-bold mr-3">C.</span> Pelvic inflammatory disease
                </div>
                <div class="quiz-option" data-on-click="selectQuizAnswer(this, 3, 1)">
                    <span class="font-bold mr-3">D.</span> Hemorrhagic ovarian cyst
                </div>

                <div id="quizExplanation1" class="quiz-explanation" style="display: none;">
                    <h4>Correct! Ruptured ectopic pregnancy</h4>
                    <p>Correct. The combination of positive B-hCG, no IUP on ultrasound, and complex adnexal mass
                        strongly suggests ectopic pregnancy with rupture. This is a surgical emergency requiring
                        immediate intervention.</p>
                </div>

                <div class="nav-buttons">
                    <button class="btn" id="nextBtn1" data-on-click="nextSlide()" style="display: none;">Next Question <i
                            class="fas fa-arrow-right"></i></button>
                </div>
            </div>
        </div>
    </div>

    <!-- Slide 23: Quiz Question 2 -->
    <div class="slide" id="slide23">
        <div class="container">
            <div class="header">
                <h1>Quiz Question 2</h1>
                <p>Management Priorities</p>
            </div>
            <div class="content">
                <div class="section-title">Clinical Scenario</div>
                <p>A 28-year-old female presents with sudden onset severe left lower quadrant pain radiating to her left
                    shoulder. She is hypotensive (BP 85/50) and tachycardic (HR 120). B-hCG is 3200 mIU/mL. Bedside
                    ultrasound shows free fluid in the pelvis. What is the most appropriate immediate management?</p>

                <div class="section-title">What is the most appropriate immediate management?</div>
                <div class="quiz-option" data-on-click="selectQuizAnswer(this, 0, 2)">
                    <span class="font-bold mr-3">A.</span> Methotrexate therapy
                </div>
                <div class="quiz-option" data-on-click="selectQuizAnswer(this, 1, 2)">
                    <span class="font-bold mr-3">B.</span> IV fluids and emergent surgical consultation
                </div>
                <div class="quiz-option" data-on-click="selectQuizAnswer(this, 2, 2)">
                    <span class="font-bold mr-3">C.</span> Oral contraceptives
                </div>
                <div class="quiz-option" data-on-click="selectQuizAnswer(this, 3, 2)">
                    <span class="font-bold mr-3">D.</span> Observation for 24 hours
                </div>

                <div id="quizExplanation2" class="quiz-explanation" style="display: none;">
                    <h4>Correct! IV fluids and emergent surgical consultation</h4>
                    <p>Correct. This patient shows signs of a ruptured ectopic pregnancy with hemodynamic instability
                        and free fluid in the pelvis. Immediate surgical consultation and IV fluid resuscitation are
                        required.</p>
                </div>

                <div class="nav-buttons">
                    <button class="btn" id="nextBtn2" data-on-click="nextSlide()" style="display: none;">Next Question <i
                            class="fas fa-arrow-right"></i></button>
                </div>
            </div>
        </div>
    </div>

    <!-- Slide 24: Quiz Question 3 -->
    <div class="slide" id="slide24">
        <div class="container">
            <div class="header">
                <h1>Quiz Question 3</h1>
                <p>Diagnostic Imaging</p>
            </div>
            <div class="content">
                <div class="section-title">Clinical Scenario</div>
                <p>A 25-year-old female presents with acute onset right-sided pelvic pain. She is sexually active and
                    reports regular menses. Vital signs are normal. Pelvic exam shows right adnexal tenderness but no
                    cervical motion tenderness. B-hCG is negative. What is the most appropriate initial imaging study?
                </p>

                <div class="section-title">What is the most appropriate initial imaging study?</div>
                <div class="quiz-option" data-on-click="selectQuizAnswer(this, 0, 3)">
                    <span class="font-bold mr-3">A.</span> CT abdomen/pelvis with IV contrast
                </div>
                <div class="quiz-option" data-on-click="selectQuizAnswer(this, 1, 3)">
                    <span class="font-bold mr-3">B.</span> Transvaginal ultrasound
                </div>
                <div class="quiz-option" data-on-click="selectQuizAnswer(this, 2, 3)">
                    <span class="font-bold mr-3">C.</span> MRI pelvis
                </div>
                <div class="quiz-option" data-on-click="selectQuizAnswer(this, 3, 3)">
                    <span class="font-bold mr-3">D.</span> Hysteroscopy
                </div>

                <div id="quizExplanation3" class="quiz-explanation" style="display: none;">
                    <h4>Correct! Transvaginal ultrasound</h4>
                    <p>Correct. Transvaginal ultrasound is the first-line imaging study for pelvic pain in
                        reproductive-age women. It provides excellent visualization of pelvic structures without
                        radiation exposure.</p>
                </div>

                <div class="nav-buttons">
                    <button class="btn" id="nextBtn3" data-on-click="nextSlide()" style="display: none;">Next Question <i
                            class="fas fa-arrow-right"></i></button>
                </div>
            </div>
        </div>
    </div>

    <!-- Slide 25: Quiz Question 4 -->
    <div class="slide" id="slide25">
        <div class="container">
            <div class="header">
                <h1>Quiz Question 4</h1>
                <p>Antibiotic Management</p>
            </div>
            <div class="content">
                <div class="section-title">Clinical Scenario</div>
                <p>A 22-year-old female presents with lower abdominal pain, fever (101.2°F), and purulent cervical
                    discharge. Pelvic exam reveals cervical motion tenderness and bilateral adnexal tenderness. Labs
                    show leukocytosis (WBC 15,000). What is the most appropriate antibiotic regimen per CDC 2021
                    guidelines?</p>

                <div class="section-title">What is the most appropriate antibiotic regimen?</div>
                <div class="quiz-option" data-on-click="selectQuizAnswer(this, 0, 4)">
                    <span class="font-bold mr-3">A.</span> Oral doxycycline monotherapy
                </div>
                <div class="quiz-option" data-on-click="selectQuizAnswer(this, 1, 4)">
                    <span class="font-bold mr-3">B.</span> IV ceftriaxone plus oral doxycycline
                </div>
                <div class="quiz-option" data-on-click="selectQuizAnswer(this, 2, 4)">
                    <span class="font-bold mr-3">C.</span> Oral amoxicillin-clavulanate
                </div>
                <div class="quiz-option" data-on-click="selectQuizAnswer(this, 3, 4)">
                    <span class="font-bold mr-3">D.</span> IV vancomycin plus gentamicin
                </div>

                <div id="quizExplanation4" class="quiz-explanation" style="display: none;">
                    <h4>Correct! IV ceftriaxone plus oral doxycycline</h4>
                    <p>Correct. This is the closest option. Current inpatient PID therapy uses ceftriaxone 1 g IV every
                        24 hours plus doxycycline, with metronidazole commonly added for broader anaerobic coverage.</p>
                </div>

                <div class="nav-buttons">
                    <button class="btn" id="nextBtn4" data-on-click="nextSlide()" style="display: none;">Final Question <i
                            class="fas fa-arrow-right"></i></button>
                </div>
            </div>
        </div>
    </div>

    <!-- Slide 26: Quiz Question 5 -->
    <div class="slide" id="slide26">
        <div class="container">
            <div class="header">
                <h1>Quiz Question 5</h1>
                <p>Time-Sensitive Conditions</p>
            </div>
            <div class="content">
                <div class="section-title">Clinical Scenario</div>
                <p>A 35-year-old female presents with sudden onset severe right-sided pelvic pain and vomiting. She
                    reports a history of ovarian cyst. Vital signs: BP 120/80, HR 85, Temp 98.9°F. Transvaginal
                    ultrasound shows an enlarged right ovary with multiple follicles and absent Doppler flow. What is
                    the most appropriate management?</p>

                <div class="section-title">What is the most appropriate management?</div>
                <div class="quiz-option" data-on-click="selectQuizAnswer(this, 0, 5)">
                    <span class="font-bold mr-3">A.</span> Oral analgesics and outpatient follow-up
                </div>
                <div class="quiz-option" data-on-click="selectQuizAnswer(this, 1, 5)">
                    <span class="font-bold mr-3">B.</span> Immediate surgical consultation
                </div>
                <div class="quiz-option" data-on-click="selectQuizAnswer(this, 2, 5)">
                    <span class="font-bold mr-3">C.</span> IV antibiotics and observation
                </div>
                <div class="quiz-option" data-on-click="selectQuizAnswer(this, 3, 5)">
                    <span class="font-bold mr-3">D.</span> Methotrexate therapy
                </div>

                <div id="quizExplanation5" class="quiz-explanation" style="display: none;">
                    <h4>Correct! Immediate surgical consultation</h4>
                    <p>Correct. The ultrasound findings of an enlarged ovary with multiple follicles and absent Doppler
                        flow indicate ovarian torsion, which is a surgical emergency.</p>
                </div>

                <div class="nav-buttons">
                    <button class="btn" id="nextBtn5" data-on-click="showSlide(27)" style="display: none;">Complete Course <i
                            class="fas fa-trophy"></i></button>
                </div>
            </div>
        </div>
    </div>

    <!-- Slide 27: References & Completion -->
    <!-- Slide 27: Completion -->
    <div class="slide" id="slide27">
        <div class="container">
            <div class="header">
                <h1>Course Completed!</h1>
                <p>Female Pelvic Pain - References & Final Assessment</p>
            </div>
            <div class="content">
                <h2 class="section-title">Key Guidelines and Studies</h2>
                <div class="grid grid-cols-2 gap-6 mb-8">
                    <div class="bg-blue-50 p-4 rounded-lg">
                        <h4 class="font-bold text-blue-800">ACOG Guidelines</h4>
                        <ul class="space-y-1 text-sm">
                            <li>• Ectopic Pregnancy Evaluation</li>
                            <li>• Pelvic Inflammatory Disease</li>
                            <li>• Ovarian Torsion Management</li>
                        </ul>
                    </div>
                    <div class="bg-green-50 p-4 rounded-lg">
                        <h4 class="font-bold text-green-800">Additional Resources</h4>
                        <ul class="space-y-1 text-sm">
                            <li>• Emergency Ultrasound</li>
                            <li>• STI Treatment Guidelines</li>
                            <li>• Acute Abdominal Pain in Females</li>
                        </ul>
                    </div>
                </div>

                <div class="text-center">
                    <div class="bg-green-50 p-8 rounded-lg mb-6">
                        <i class="fas fa-trophy text-6xl text-green-600 mb-4"></i>
                        <h2 class="text-2xl font-bold text-green-800 mb-2">Congratulations!</h2>
                        <p class="text-lg text-green-700">You have successfully completed the Acute Pelvic Pain in Women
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



    <script nonce="<?php echo $cspNonce; ?>">let currentSlide = 1;
        const totalSlides = 27;
        let currentQuestion = 0;

        function selectQuizAnswer(element, selectedIndex, questionNumber) {
            const options = element.parentNode.querySelectorAll('.quiz-option');
            const correctAnswers = [1, 1, 1, 1, 1]; // Correct answers for questions 1-5 (All B)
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
            document.getElementById('author-box').style.display = 'none';
        }

        function resetPresentation() {
            document.querySelectorAll('[id$="-details"]').forEach(container => container.innerHTML = '');
            const authorBox = document.getElementById('author-box');
            if (authorBox) authorBox.style.display = 'flex';
            showSlide(1);
        }

        // Note: Course completion is handled by handleCourseCompletion() which calls window.markCourseAsCompleted()

        function showCopyrightInfo() {
            alert('© 2026 Emergency Medicine Education Platform\n\nAll content is for educational purposes only and is not intended as medical advice.\n\nCreated by AAliMD 🇸🇦\n\nReferences and guidelines cited are current as of 2026.');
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

            // Show author box
            const authorBox = document.getElementById('author-box');
            if (authorBox) authorBox.style.display = 'flex';

            showSlide(1);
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
