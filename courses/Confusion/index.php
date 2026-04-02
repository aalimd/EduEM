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
$courseTitle = 'Emergency Management of Delirium & Confusion';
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
            background-color: var(--secondary);
            box-shadow: 0 4px 12px rgba(59, 130, 246, 0.4);
            transform: scale(1.1);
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
            box-shadow: 0 4px 12px rgba(59, 130, 246, 0.4);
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
            box-shadow: 0 4px 12px rgba(59, 130, 246, 0.4);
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
            --primary: #3b82f6;
            --secondary: #1d4ed8;
            --success: #22c55e;
            --warning: #f59e0b;
            --info: #06b6d4;
            --light: #fefefe;
            --dark: #0f172a;
            --accent: #60a5fa;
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
            background: linear-gradient(135deg, #0f172a, #1d4ed8);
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
            background: white;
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

        .quiz-option {
            background: white;
            border: 2px solid #e5e7eb;
            border-radius: 8px;
            padding: 1rem;
            margin: 0.5rem 0;
            cursor: pointer;
            transition: all 0.3s ease;
        }

        .quiz-option:hover {
            border-color: var(--primary);
            background: #fefefe;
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
            cursor: default;
            opacity: 0.6;
        }

        .quiz-explanation {
            margin-top: 1rem;
            padding: 1rem;
            background: #f9fafb;
            border-radius: 8px;
            border-left: 4px solid var(--primary);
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

        /* Interactive Elements */
        .interactive-card {
            cursor: pointer;
            transition: all 0.3s ease;
            position: relative;
            overflow: hidden;
        }

        .interactive-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 25px rgba(59, 130, 246, 0.2);
        }

        .interactive-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.2), transparent);
            transition: left 0.5s;
        }

        .interactive-card:hover::before {
            left: 100%;
        }

        .card-arrow {
            position: absolute;
            bottom: 10px;
            right: 10px;
            color: var(--primary);
            opacity: 0.7;
            transition: all 0.3s ease;
        }

        .interactive-card:hover .card-arrow {
            opacity: 1;
            transform: translateY(2px);
        }

        /* Pulse animations */
        .pulse-icon {
            animation: pulse-glow 2s infinite;
        }

        .clock-icon {
            animation: clock-tick 3s infinite;
        }

        .team-icon {
            animation: team-pulse 2.5s infinite;
        }

        @keyframes pulse-glow {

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

        @keyframes clock-tick {

            0%,
            100% {
                transform: rotate(0deg);
            }

            25% {
                transform: rotate(5deg);
            }

            75% {
                transform: rotate(-5deg);
            }
        }

        @keyframes team-pulse {

            0%,
            100% {
                opacity: 1;
            }

            50% {
                opacity: 0.7;
            }
        }

        /* Card Details Panel */
        .card-details-container {
            margin-top: 2rem;
            animation: slideDown 0.5s ease-out;
        }

        .card-detail-panel {
            background: linear-gradient(135deg, #f8fafc 0%, #e2e8f0 100%);
            border-radius: 16px;
            padding: 2rem;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
            border: 2px solid var(--primary);
        }

        .detail-content {
            display: none;
            animation: fadeInUp 0.4s ease-out;
        }

        .detail-content.active {
            display: block;
        }

        .detail-list {
            list-style: none;
            padding: 0;
        }

        .detail-list li {
            padding: 0.75rem 0;
            border-bottom: 1px solid rgba(0, 0, 0, 0.1);
            position: relative;
            padding-left: 1.5rem;
        }

        .detail-list li::before {
            content: '•';
            color: var(--primary);
            font-weight: bold;
            position: absolute;
            left: 0;
        }

        .detail-list li:last-child {
            border-bottom: none;
        }

        /* Timeline */
        .timeline-container {
            position: relative;
            padding-left: 2rem;
        }

        .timeline-item {
            position: relative;
            margin-bottom: 1.5rem;
            opacity: 0.6;
            transition: all 0.3s ease;
        }

        .timeline-item.active {
            opacity: 1;
        }

        .timeline-item.active .timeline-dot {
            background: var(--primary);
            box-shadow: 0 0 15px rgba(59, 130, 246, 0.5);
        }

        .timeline-dot {
            position: absolute;
            left: -2.5rem;
            top: 0.25rem;
            width: 12px;
            height: 12px;
            border-radius: 50%;
            background: #cbd5e1;
            border: 2px solid white;
            box-shadow: 0 0 0 3px #e2e8f0;
            transition: all 0.3s ease;
        }

        .timeline-content {
            background: white;
            padding: 1rem;
            border-radius: 8px;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.1);
            border-left: 4px solid var(--primary);
        }

        /* Team Grid */
        .team-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(120px, 1fr));
            gap: 1rem;
            margin-top: 1rem;
        }

        .team-member {
            display: flex;
            flex-direction: column;
            align-items: center;
            padding: 1rem;
            background: white;
            border-radius: 12px;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
            transition: all 0.3s ease;
        }

        .team-member:hover {
            transform: translateY(-3px);
            box-shadow: 0 8px 20px rgba(0, 0, 0, 0.15);
        }

        .team-member i {
            font-size: 2rem;
            margin-bottom: 0.5rem;
        }

        .team-member span {
            font-size: 0.875rem;
            font-weight: 500;
            color: var(--dark);
        }

        .close-details-btn {
            background: var(--primary);
            color: white;
            border: none;
            padding: 0.75rem 1.5rem;
            border-radius: 8px;
            cursor: pointer;
            font-weight: 600;
            transition: all 0.3s ease;
            margin-top: 1.5rem;
        }

        .close-details-btn:hover {
            background: var(--secondary);
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(59, 130, 246, 0.3);
        }

        @keyframes slideDown {
            from {
                opacity: 0;
                transform: translateY(-20px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        @keyframes fadeInUp {
            from {
                opacity: 0;
                transform: translateY(20px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        /* Statistics Grid */
        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(140px, 1fr));
            gap: 1rem;
            margin-top: 1rem;
        }

        .stat-item {
            text-align: center;
            padding: 1rem;
            background: white;
            border-radius: 12px;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.1);
            transition: all 0.3s ease;
        }

        .stat-item:hover {
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.15);
        }

        .stat-number {
            font-size: 2.5rem;
            font-weight: 700;
            color: var(--primary);
            line-height: 1;
            margin-bottom: 0.5rem;
            transition: all 0.5s ease;
        }

        .stat-label {
            font-size: 1rem;
            font-weight: 600;
            color: var(--dark);
            margin-bottom: 0.25rem;
        }

        .stat-description {
            font-size: 0.875rem;
            color: #6b7280;
        }

        .animate-stats-btn {
            background: var(--primary);
            color: white;
            border: none;
            padding: 0.5rem 1rem;
            border-radius: 6px;
            cursor: pointer;
            font-size: 0.875rem;
            font-weight: 500;
            transition: all 0.3s ease;
        }

        .animate-stats-btn:hover {
            background: var(--secondary);
            transform: translateY(-1px);
        }

        /* Flowchart */
        .flowchart-container {
            display: flex;
            align-items: center;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 0.5rem;
            margin: 1rem 0;
        }

        .flow-step {
            display: flex;
            flex-direction: column;
            align-items: center;
            padding: 0.75rem;
            background: white;
            border-radius: 12px;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.1);
            cursor: pointer;
            transition: all 0.3s ease;
            border: 2px solid transparent;
            min-width: 80px;
        }

        .flow-step.active {
            border-color: var(--primary);
            background: rgba(59, 130, 246, 0.05);
        }

        .flow-step:hover {
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.15);
        }

        .flow-step i {
            font-size: 1.5rem;
            color: var(--primary);
            margin-bottom: 0.25rem;
        }

        .flow-step span {
            font-size: 0.75rem;
            font-weight: 500;
            text-align: center;
            color: var(--dark);
        }

        .flow-arrow {
            color: var(--primary);
            font-size: 1.2rem;
            font-weight: bold;
            opacity: 0.7;
        }

        .flow-details {
            margin-top: 1rem;
            padding: 1rem;
            background: white;
            border-radius: 8px;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.1);
            border-left: 4px solid var(--primary);
            animation: slideDown 0.4s ease-out;
        }

        .flow-detail-content {
            display: none;
            font-size: 0.875rem;
            line-height: 1.5;
            color: var(--dark);
        }

        .flow-detail-content.active {
            display: block;
            animation: fadeInUp 0.3s ease-out;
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
                <h1><i class="fas fa-brain pulse"></i> <?php echo htmlspecialchars($courseTitle); ?></h1>
                <p><?php echo htmlspecialchars($courseSubtitle); ?> | <?php echo $courseYear; ?> Edition</p>
                <p>A Comprehensive Guide for Emergency Medicine | 2026 Update</p>
            </div>
            <div class="content">
                <h2 class="section-title">The Confused Patient: A Diagnostic Challenge</h2>
                <p class="text-lg text-gray-600 mb-6">Delirium affects up to 20% of hospitalized patients and is
                    associated with increased mortality, longer hospital stays, and higher healthcare costs. In the ED,
                    it often presents as the chief complaint or complicates other presentations.</p>
                <div class="icon-container">
                    <div class="icon-card interactive-card" data-on-click="showCardDetail('life-threatening')"
                        data-tooltip="Click to see life-threatening causes">
                        <i class="fas fa-exclamation-triangle text-red-500 pulse-icon"></i>
                        <h3 class="font-bold text-xl mb-2">Life-Threatening Causes</h3>
                        <p>Don't miss sepsis, hypoxia, hypoglycemia, or stroke</p>
                        <div class="card-arrow"><i class="fas fa-chevron-down"></i></div>
                    </div>
                    <div class="icon-card interactive-card" data-on-click="showCardDetail('time-sensitive')"
                        data-tooltip="Click to see time-critical actions">
                        <i class="fas fa-clock text-blue-500 clock-icon"></i>
                        <h3 class="font-bold text-xl mb-2">Time-Sensitive</h3>
                        <p>Rapid assessment and treatment can be lifesaving</p>
                        <div class="card-arrow"><i class="fas fa-chevron-down"></i></div>
                    </div>
                    <div class="icon-card interactive-card" data-on-click="showCardDetail('multidisciplinary')"
                        data-tooltip="Click to see team approach">
                        <i class="fas fa-user-friends text-green-500 team-icon"></i>
                        <h3 class="font-bold text-xl mb-2">Multidisciplinary</h3>
                        <p>Requires systematic approach across all specialties</p>
                        <div class="card-arrow"><i class="fas fa-chevron-down"></i></div>
                    </div>
                </div>
                <div id="card-details" class="card-details-container" style="display: none;">
                    <div class="card-detail-panel">
                        <div id="detail-life-threatening" class="detail-content">
                            <h4><i class="fas fa-exclamation-triangle text-red-500"></i> Life-Threatening Causes</h4>
                            <ul class="detail-list">
                                <li><strong>Sepsis:</strong> Most common cause of delirium in hospitalized patients</li>
                                <li><strong>Hypoxia:</strong> Respiratory failure, PE, pneumonia</li>
                                <li><strong>Hypoglycemia:</strong> Blood glucose &lt;50 mg/dL</li>
                                <li><strong>Stroke:</strong> Acute ischemic or hemorrhagic</li>
                                <li><strong>Myocardial infarction:</strong> Especially right-sided</li>
                                <li><strong>Status epilepticus:</strong> Non-convulsive seizures</li>
                            </ul>
                        </div>
                        <div id="detail-time-sensitive" class="detail-content">
                            <h4><i class="fas fa-clock text-blue-500"></i> Time-Sensitive Actions</h4>
                            <div class="timeline-container">
                                <div class="timeline-item active">
                                    <div class="timeline-dot"></div>
                                    <div class="timeline-content">
                                        <strong>0-5 min:</strong> ABCs, vital signs, mental status
                                    </div>
                                </div>
                                <div class="timeline-item">
                                    <div class="timeline-dot"></div>
                                    <div class="timeline-content">
                                        <strong>5-15 min:</strong> Fingerstick glucose, ECG, oxygen
                                    </div>
                                </div>
                                <div class="timeline-item">
                                    <div class="timeline-dot"></div>
                                    <div class="timeline-content">
                                        <strong>15-30 min:</strong> Labs, imaging based on suspicion
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div id="detail-multidisciplinary" class="detail-content">
                            <h4><i class="fas fa-user-friends text-green-500"></i> Team Approach</h4>
                            <div class="team-grid">
                                <div class="team-member">
                                    <i class="fas fa-user-md text-blue-500"></i>
                                    <span>ED Physician</span>
                                </div>
                                <div class="team-member">
                                    <i class="fas fa-user-nurse text-green-500"></i>
                                    <span>Nursing</span>
                                </div>
                                <div class="team-member">
                                    <i class="fas fa-brain text-purple-500"></i>
                                    <span>Neurology</span>
                                </div>
                                <div class="team-member">
                                    <i class="fas fa-pills text-red-500"></i>
                                    <span>Pharmacy</span>
                                </div>
                                <div class="team-member">
                                    <i class="fas fa-wheelchair text-orange-500"></i>
                                    <span>PT/OT</span>
                                </div>
                                <div class="team-member">
                                    <i class="fas fa-home text-teal-500"></i>
                                    <span>Social Work</span>
                                </div>
                            </div>
                        </div>
                        <button class="close-details-btn" data-on-click="hideCardDetails()">
                            <i class="fas fa-times"></i> Close Details
                        </button>
                    </div>
                </div>
                <div class="text-center mt-8">
                    <button class="btn" data-on-click="nextSlide()">Start Assessment <i
                            class="fas fa-arrow-right"></i></button>
                </div>
            </div>
        </div>
    </div>

    <!-- Slide 2: Definition & Epidemiology -->
    <div class="slide" id="slide2">
        <div class="container">
            <div class="header">
                <h1>Definition & Epidemiology</h1>
                <p>What is Delirium?</p>
            </div>
            <div class="content">
                <h2 class="section-title">Delirium: Acute Brain Dysfunction</h2>
                <div class="grid grid-cols-2 gap-6">
                    <div class="bg-blue-50 p-6 rounded-lg">
                        <h3 class="font-bold text-xl mb-3 text-blue-800"><i class="fas fa-brain mr-2"></i>DSM-5 Criteria
                        </h3>
                        <ul class="space-y-2">
                            <li><strong>• Disturbance in attention:</strong> Reduced ability to focus/sustain/shift
                                attention</li>
                            <li><strong>• Acute onset:</strong> Hours to days, represents change from baseline</li>
                            <li><strong>• Additional cognition:</strong> Memory deficit, disorientation, language
                                disturbance</li>
                            <li><strong>• Not better explained by:</strong> Pre-existing neurocognitive disorder</li>
                            <li><strong>• Evidence of medical condition:</strong> History, exam, labs suggest etiology
                            </li>
                        </ul>
                    </div>
                    <div class="bg-red-50 p-6 rounded-lg border-l-4 border-red-500">
                        <h3 class="font-bold text-xl mb-3 text-red-800"><i
                                class="fas fa-chart-bar mr-2"></i>Epidemiology</h3>
                        <div class="stats-grid">
                            <div class="stat-item">
                                <div class="stat-number" data-target="15">0</div>
                                <div class="stat-label">Prevalence (%)</div>
                                <div class="stat-description">Hospitalized patients</div>
                            </div>
                            <div class="stat-item">
                                <div class="stat-number" data-target="20">0</div>
                                <div class="stat-label">ED Incidence (%)</div>
                                <div class="stat-description">Elderly ED visits</div>
                            </div>
                            <div class="stat-item">
                                <div class="stat-number" data-target="3">0</div>
                                <div class="stat-label">Mortality Risk</div>
                                <div class="stat-description">Times higher</div>
                            </div>
                            <div class="stat-item">
                                <div class="stat-number" data-target="152">0</div>
                                <div class="stat-label">Annual Cost</div>
                                <div class="stat-description">Billions USD</div>
                            </div>
                        </div>
                        <div class="mt-4">
                            <button class="animate-stats-btn" data-on-click="animateStats()">
                                <i class="fas fa-play mr-2"></i>Show Statistics
                            </button>
                        </div>
                    </div>
                </div>
                <div class="highlight-box mt-6">
                    <h3 class="font-bold text-lg"><i class="fas fa-exclamation-triangle"></i> Emergency Recognition</h3>
                    <p>Delirium is often missed in the ED. Look for fluctuating mental status, inattention, and acute
                        change from baseline. Don't dismiss as "normal aging" or "confusion from hospitalization."</p>
                </div>
                <div class="nav-buttons">
                    <button class="btn btn-secondary" data-on-click="prevSlide()"><i class="fas fa-arrow-left"></i>
                        Previous</button>
                    <button class="btn" data-on-click="nextSlide()">Next <i class="fas fa-arrow-right"></i></button>
                </div>
            </div>
        </div>
    </div>

    <!-- Slide 3: Subtypes of Delirium -->
    <div class="slide" id="slide3">
        <div class="container">
            <div class="header">
                <h1>Delirium Subtypes</h1>
                <p>Hyperactive, Hypoactive, & Mixed</p>
            </div>
            <div class="content">
                <h2 class="section-title">Three Clinical Presentations</h2>
                <div class="grid grid-cols-3 gap-6">
                    <div class="bg-red-50 p-6 rounded-lg border-l-4 border-red-500">
                        <h3 class="font-bold text-xl mb-3 text-red-800"><i class="fas fa-bolt mr-2"></i>Hyperactive
                            Delirium</h3>
                        <ul class="space-y-2">
                            <li><strong>• Agitation:</strong> Restlessness, aggression</li>
                            <li><strong>• Hallucinations:</strong> Visual, tactile</li>
                            <li><strong>• Hypervigilance:</strong> Paranoid ideation</li>
                            <li><strong>• Sleep-wake cycle:</strong> Disrupted, reduced sleep</li>
                            <li><strong>• Recognition:</strong> Most obvious, but least common (25%)</li>
                        </ul>
                    </div>
                    <div class="bg-blue-50 p-6 rounded-lg">
                        <h3 class="font-bold text-xl mb-3 text-blue-800"><i class="fas fa-tired mr-2"></i>Hypoactive
                            Delirium</h3>
                        <ul class="space-y-2">
                            <li><strong>• Lethargy:</strong> Reduced responsiveness</li>
                            <li><strong>• Apathy:</strong> Lack of interest, withdrawal</li>
                            <li><strong>• Reduced psychomotor:</strong> Slow movements, decreased speech</li>
                            <li><strong>• Sedated appearance:</strong> May appear depressed</li>
                            <li><strong>• Recognition:</strong> Most common (50%), but often missed</li>
                        </ul>
                    </div>
                    <div class="bg-green-50 p-6 rounded-lg">
                        <h3 class="font-bold text-xl mb-3 text-green-800"><i class="fas fa-random mr-2"></i>Mixed
                            Delirium</h3>
                        <ul class="space-y-2">
                            <li><strong>• Fluctuating:</strong> Between hyper/hypoactive</li>
                            <li><strong>• Variable presentation:</strong> Hour-to-hour changes</li>
                            <li><strong>• Most common overall:</strong> 25% of cases</li>
                            <li><strong>• Diagnostic challenge:</strong> Requires observation</li>
                            <li><strong>• Worst prognosis:</strong> Associated with higher mortality</li>
                        </ul>
                    </div>
                </div>
                <div class="highlight-box mt-6">
                    <h3 class="font-bold text-lg"><i class="fas fa-eye"></i> Clinical Pearl</h3>
                    <p>Hypoactive delirium is the most common subtype but is often missed because patients appear calm
                        and cooperative. Always assess for acute mental status changes, even in quiet patients.</p>
                </div>
                <div class="nav-buttons">
                    <button class="btn btn-secondary" data-on-click="prevSlide()"><i class="fas fa-arrow-left"></i>
                        Previous</button>
                    <button class="btn" data-on-click="nextSlide()">Next <i class="fas fa-arrow-right"></i></button>
                </div>
            </div>
        </div>
    </div>

    <!-- Slide 4: Initial Assessment -->
    <div class="slide" id="slide4">
        <div class="container">
            <div class="header">
                <h1>Initial Assessment</h1>
                <p>ABCs + Mental Status</p>
            </div>
            <div class="content">
                <h2 class="section-title">Emergency Department Approach</h2>
                <div class="grid grid-cols-2 gap-6">
                    <div class="bg-red-50 p-6 rounded-lg border-l-4 border-red-500">
                        <h3 class="font-bold text-xl mb-3 text-red-800"><i
                                class="fas fa-exclamation-triangle mr-2"></i>Immediate Stabilization</h3>
                        <ul class="space-y-2">
                            <li><strong>• Airway:</strong> Patent, protect if agitated</li>
                            <li><strong>• Breathing:</strong> Hypoxia is common trigger</li>
                            <li><strong>• Circulation:</strong> Hypotension from dehydration/sepsis</li>
                            <li><strong>• Disability:</strong> Assess mental status with a validated delirium screen
                                such as 4AT, bCAM, or CAM-ICU when appropriate</li>
                            <li><strong>• Exposure:</strong> Check for trauma, infection, drugs</li>
                        </ul>
                    </div>
                    <div class="bg-blue-50 p-6 rounded-lg">
                        <h3 class="font-bold text-xl mb-3 text-blue-800"><i class="fas fa-brain mr-2"></i>Mental Status
                            Assessment</h3>
                        <ul class="space-y-2">
                            <li><strong>• Level of consciousness:</strong> Alert, lethargic, stuporous, comatose</li>
                            <li><strong>• Orientation:</strong> Person, place, time</li>
                            <li><strong>• Attention:</strong> Digit span, months backward</li>
                            <li><strong>• Memory:</strong> Recent and remote recall</li>
                            <li><strong>• Behavior:</strong> Agitated, withdrawn, combative</li>
                        </ul>
                    </div>
                </div>
                <div class="highlight-box mt-6">
                    <h3 class="font-bold text-lg"><i class="fas fa-clock"></i> Time is Brain</h3>
                    <p>Delirium is a medical emergency. Rapid identification and treatment of underlying causes can
                        prevent permanent cognitive impairment and reduce mortality.</p>
                </div>
                <div class="nav-buttons">
                    <button class="btn btn-secondary" data-on-click="prevSlide()"><i class="fas fa-arrow-left"></i>
                        Previous</button>
                    <button class="btn" data-on-click="nextSlide()">Next <i class="fas fa-arrow-right"></i></button>
                </div>
            </div>
        </div>
    </div>

    <!-- Slide 5: History Taking -->
    <div class="slide" id="slide5">
        <div class="container">
            <div class="header">
                <h1>History Taking</h1>
                <p>Collateral Information is Key</p>
            </div>
            <div class="content">
                <h2 class="section-title">Comprehensive Assessment</h2>
                <div class="grid grid-cols-2 gap-6">
                    <div class="bg-green-50 p-6 rounded-lg">
                        <h3 class="font-bold text-xl mb-3 text-green-800"><i class="fas fa-user-friends mr-2"></i>From
                            Family/Friends</h3>
                        <ul class="space-y-2">
                            <li><strong>• Baseline function:</strong> Cognitive status, ADLs</li>
                            <li><strong>• Timeline:</strong> When did confusion start?</li>
                            <li><strong>• Progression:</strong> Sudden vs gradual onset</li>
                            <li><strong>• Associated symptoms:</strong> Fever, headache, weakness</li>
                            <li><strong>• Medications:</strong> Recent changes, compliance</li>
                        </ul>
                    </div>
                    <div class="bg-orange-50 p-6 rounded-lg">
                        <h3 class="font-bold text-xl mb-3 text-orange-800"><i
                                class="fas fa-file-medical mr-2"></i>Medical History</h3>
                        <ul class="space-y-2">
                            <li><strong>• Dementia/Alzheimer's:</strong> Pre-existing cognitive impairment</li>
                            <li><strong>• Psychiatric history:</strong> Depression, anxiety, schizophrenia</li>
                            <li><strong>• Substance use:</strong> Alcohol, benzodiazepines, opioids</li>
                            <li><strong>• Medical conditions:</strong> Diabetes, thyroid, liver disease</li>
                            <li><strong>• Recent hospitalization:</strong> Surgery, ICU admission</li>
                        </ul>
                    </div>
                </div>
                <div class="highlight-box mt-6">
                    <h3 class="font-bold text-lg"><i class="fas fa-stethoscope"></i> Physical Exam Findings</h3>
                    <p>Fever suggests infection, tachycardia/hypotension suggests shock, focal deficits suggest stroke,
                        needle tracks suggest IV drug use. Always perform thorough physical exam.</p>
                </div>
                <div class="nav-buttons">
                    <button class="btn btn-secondary" data-on-click="prevSlide()"><i class="fas fa-arrow-left"></i>
                        Previous</button>
                    <button class="btn" data-on-click="nextSlide()">Next <i class="fas fa-arrow-right"></i></button>
                </div>
            </div>
        </div>
    </div>

    <!-- Slide 6: Diagnostic Workup -->
    <div class="slide" id="slide6">
        <div class="container">
            <div class="header">
                <h1>Diagnostic Workup</h1>
                <p>Labs, Imaging, & Special Tests</p>
            </div>
            <div class="content">
                <h2 class="section-title">Targeted Testing for Delirium</h2>
                <div class="grid grid-cols-2 gap-6">
                    <div class="bg-blue-50 p-6 rounded-lg">
                        <h3 class="font-bold text-xl mb-3 text-blue-800"><i class="fas fa-vial mr-2"></i>Essential Labs
                        </h3>
                        <ul class="space-y-2">
                            <li><strong>• CBC:</strong> Infection, anemia</li>
                            <li><strong>• BMP:</strong> Electrolytes, renal function, glucose</li>
                            <li><strong>• Liver function:</strong> Hepatic encephalopathy</li>
                            <li><strong>• TSH:</strong> Thyroid dysfunction</li>
                            <li><strong>• Urinalysis:</strong> If urinary symptoms, fever, or no better source is found;
                                do not assume delirium is from asymptomatic bacteriuria</li>
                            <li><strong>• Blood cultures:</strong> If febrile</li>
                            <li><strong>• Toxicology screen:</strong> Substance-induced</li>
                        </ul>
                    </div>
                    <div class="bg-green-50 p-6 rounded-lg">
                        <h3 class="font-bold text-xl mb-3 text-green-800"><i class="fas fa-x-ray mr-2"></i>Imaging &
                            Special Tests</h3>
                        <ul class="space-y-2">
                            <li><strong>• CXR:</strong> Pneumonia, aspiration</li>
                            <li><strong>• CT head:</strong> If focal deficits or trauma</li>
                            <li><strong>• ECG:</strong> Arrhythmias, ischemia</li>
                            <li><strong>• Arterial blood gas:</strong> Hypoxia, acidosis</li>
                            <li><strong>• Lumbar puncture:</strong> If meningitis suspected</li>
                            <li><strong>• EEG:</strong> Seizure activity</li>
                        </ul>
                    </div>
                </div>
                <div class="highlight-box mt-6">
                    <h3 class="font-bold text-lg"><i class="fas fa-brain"></i> Neurocognitive Testing</h3>
                    <p>Use a delirium-specific tool such as 4AT, bCAM, CAM, or CAM-ICU depending on the setting.
                        MMSE and MoCA can help with baseline cognition, but they are not primary delirium screens.
                        Serial assessments are more valuable than single measurements.</p>
                </div>
                <div class="nav-buttons">
                    <button class="btn btn-secondary" data-on-click="prevSlide()"><i class="fas fa-arrow-left"></i>
                        Previous</button>
                    <button class="btn" data-on-click="nextSlide()">Next <i class="fas fa-arrow-right"></i></button>
                </div>
            </div>
        </div>
    </div>

    <!-- Slide 7: I WATCH DEATH -->
    <div class="slide" id="slide7">
        <div class="container">
            <div class="header">
                <h1>Delirium Etiologies</h1>
                <p>I WATCH DEATH Mnemonic</p>
            </div>
            <div class="content">
                <h2 class="section-title">Common Causes of Delirium</h2>
                <div class="grid grid-cols-2 md:grid-cols-3 gap-6">
                    <div class="space-y-4">
                        <div class="bg-red-50 p-4 rounded-lg border-l-4 border-red-500">
                            <h4 class="font-bold text-red-800"><strong>I</strong> - Infection</h4>
                            <p>Common infectious causes include pneumonia, sepsis, cellulitis, and urinary infection when
                                urinary or systemic features are present.</p>
                        </div>
                        <div class="bg-blue-50 p-4 rounded-lg">
                            <h4 class="font-bold text-blue-800"><strong>W</strong> - Withdrawal</h4>
                            <p>Alcohol, benzodiazepines, opioids - treat with symptom-triggered therapy</p>
                        </div>
                        <div class="bg-green-50 p-4 rounded-lg">
                            <h4 class="font-bold text-green-800"><strong>A</strong> - Acute Metabolic</h4>
                            <p>Hypoglycemia, hyperglycemia, hyponatremia, hypercalcemia, hepatic/renal failure</p>
                        </div>
                        <div class="bg-orange-50 p-4 rounded-lg">
                            <h4 class="font-bold text-orange-800"><strong>T</strong> - Trauma</h4>
                            <p>Head injury, subdural hematoma, hip fracture pain</p>
                        </div>
                        <div class="bg-purple-50 p-4 rounded-lg">
                            <h4 class="font-bold text-purple-800"><strong>C</strong> - CNS Pathology</h4>
                            <p>Stroke, seizure, meningitis, encephalitis, tumor</p>
                        </div>
                    </div>
                    <div class="space-y-4">
                        <div class="bg-pink-50 p-4 rounded-lg">
                            <h4 class="font-bold text-pink-800"><strong>H</strong> - Hypoxia</h4>
                            <p>Pneumonia, PE, anemia, heart failure, COPD exacerbation</p>
                        </div>
                        <div class="bg-indigo-50 p-4 rounded-lg">
                            <h4 class="font-bold text-indigo-800"><strong>D</strong> - Deficiencies</h4>
                            <p>Vitamin B12, thiamine, niacin, folate deficiencies</p>
                        </div>
                        <div class="bg-yellow-50 p-4 rounded-lg">
                            <h4 class="font-bold text-yellow-800"><strong>E</strong> - Endocrine</h4>
                            <p>Thyroid storm, myxedema coma, adrenal insufficiency</p>
                        </div>
                        <div class="bg-gray-50 p-4 rounded-lg">
                            <h4 class="font-bold text-gray-800"><strong>A</strong> - Acute Vascular</h4>
                            <p>Hypertensive emergency, shock, vasculitis</p>
                        </div>
                        <div class="bg-teal-50 p-4 rounded-lg">
                            <h4 class="font-bold text-teal-800"><strong>T</strong> - Toxins/Drugs</h4>
                            <p>Medications (anticholinergics, opioids), illicit drugs, CO poisoning</p>
                        </div>
                        <div class="bg-cyan-50 p-4 rounded-lg">
                            <h4 class="font-bold text-cyan-800"><strong>H</strong> - Heavy Metals</h4>
                            <p>Lead, arsenic, mercury poisoning (rare)</p>
                        </div>
                    </div>
                </div>
                <div class="highlight-box mt-6">
                    <h3 class="font-bold text-lg"><i class="fas fa-search"></i> Systematic Search</h3>
                    <p>Always investigate multiple potential causes. Delirium often has multifactorial etiology,
                        especially in elderly patients with multiple comorbidities.</p>
                </div>
                <div class="nav-buttons">
                    <button class="btn btn-secondary" data-on-click="prevSlide()"><i class="fas fa-arrow-left"></i>
                        Previous</button>
                    <button class="btn" data-on-click="nextSlide()">Next <i class="fas fa-arrow-right"></i></button>
                </div>
            </div>
        </div>
    </div>

    <!-- Slide 8: Management Principles -->
    <div class="slide" id="slide8">
        <div class="container">
            <div class="header">
                <h1>Management Principles</h1>
                <p>ABCDE + Non-Pharmacologic</p>
            </div>
            <div class="content">
                <h2 class="section-title">Comprehensive Treatment Approach</h2>
                <div class="grid grid-cols-2 gap-6">
                    <div class="bg-red-50 p-6 rounded-lg border-l-4 border-red-500">
                        <h3 class="font-bold text-xl mb-3 text-red-800"><i
                                class="fas fa-exclamation-triangle mr-2"></i>ABCDE Approach</h3>
                        <ul class="space-y-2">
                            <li><strong>• Assess:</strong> Identify and treat underlying cause</li>
                            <li><strong>• Prevent:</strong> Complications and further decline</li>
                            <li><strong>• Treat:</strong> Symptoms while addressing etiology</li>
                            <li><strong>• Care:</strong> Holistic, patient-centered approach</li>
                            <li><strong>• Educate:</strong> Family and caregivers</li>
                        </ul>
                    </div>
                    <div class="bg-blue-50 p-6 rounded-lg">
                        <h3 class="font-bold text-xl mb-3 text-blue-800"><i
                                class="fas fa-hand-holding-heart mr-2"></i>Non-Pharmacologic First Line</h3>
                        <div class="flowchart-container">
                            <div class="flow-step active" data-on-click="showFlowStep('reorient')">
                                <i class="fas fa-compass"></i>
                                <span>Reorientation</span>
                            </div>
                            <div class="flow-arrow">→</div>
                            <div class="flow-step" data-on-click="showFlowStep('environment')">
                                <i class="fas fa-volume-off"></i>
                                <span>Quiet Environment</span>
                            </div>
                            <div class="flow-arrow">→</div>
                            <div class="flow-step" data-on-click="showFlowStep('sleep')">
                                <i class="fas fa-moon"></i>
                                <span>Sleep Hygiene</span>
                            </div>
                            <div class="flow-arrow">→</div>
                            <div class="flow-step" data-on-click="showFlowStep('mobilize')">
                                <i class="fas fa-walking"></i>
                                <span>Early Mobilization</span>
                            </div>
                        </div>
                        <div id="flow-details" class="flow-details" style="display: none;">
                            <div id="flow-reorient" class="flow-detail-content">
                                <strong>Reorientation Techniques:</strong> Use clocks, calendars, family photos,
                                consistent caregivers, verbal cues
                            </div>
                            <div id="flow-environment" class="flow-detail-content">
                                <strong>Environmental Modifications:</strong> Reduce noise, dim lights at night,
                                minimize interruptions, single room if possible
                            </div>
                            <div id="flow-sleep" class="flow-detail-content">
                                <strong>Sleep Promotion:</strong> Avoid daytime naps, consistent bedtime routine, warm
                                drinks, relaxation techniques
                            </div>
                            <div id="flow-mobilize" class="flow-detail-content">
                                <strong>Mobilization Benefits:</strong> Reduces complications, improves cognition,
                                prevents deconditioning, enhances sleep
                            </div>
                        </div>
                    </div>
                </div>
                <div class="highlight-box mt-6">
                    <h3 class="font-bold text-lg"><i class="fas fa-pills"></i> Pharmacologic Caution</h3>
                    <p>Antipsychotics (haloperidol) and benzodiazepines should be used sparingly and only after
                        non-pharmacologic measures fail. Always treat underlying cause first.</p>
                </div>
                <div class="nav-buttons">
                    <button class="btn btn-secondary" data-on-click="prevSlide()"><i class="fas fa-arrow-left"></i>
                        Previous</button>
                    <button class="btn" data-on-click="nextSlide()">Next <i class="fas fa-arrow-right"></i></button>
                </div>
            </div>
        </div>
    </div>

    <!-- Slide 9: Pharmacologic Management -->
    <div class="slide" id="slide9">
        <div class="container">
            <div class="header">
                <h1>Pharmacologic Management</h1>
                <p>When Non-Pharmacologic Fails</p>
            </div>
            <div class="content">
                <h2 class="section-title">Medication Guidelines for Delirium</h2>
                <div class="grid grid-cols-2 gap-6">
                    <div class="bg-red-50 p-6 rounded-lg border-l-4 border-red-500">
                        <h3 class="font-bold text-xl mb-3 text-red-800"><i class="fas fa-syringe mr-2"></i>Hyperactive
                            Delirium</h3>
                        <ul class="space-y-2">
                            <li><strong>• Haloperidol:</strong> 0.5-1mg IV/IM q30min prn</li>
                            <li><strong>• Lorazepam:</strong> 0.5-1mg IV only if substance withdrawal</li>
                            <li><strong>• Avoid benzodiazepines:</strong> In elderly, increase delirium risk</li>
                            <li><strong>• Monitor QTc:</strong> Haloperidol can prolong QT interval</li>
                        </ul>
                    </div>
                    <div class="bg-blue-50 p-6 rounded-lg">
                        <h3 class="font-bold text-xl mb-3 text-blue-800"><i class="fas fa-pills mr-2"></i>Special
                            Considerations</h3>
                        <ul class="space-y-2">
                            <li><strong>• Parkinson's disease:</strong> Avoid antipsychotics (worsen symptoms)</li>
                            <li><strong>• QT prolongation:</strong> Use alternative agents</li>
                            <li><strong>• Liver disease:</strong> Reduce haloperidol dose</li>
                            <li><strong>• Alcohol withdrawal:</strong> Benzodiazepines are primary therapy; reserve
                                haloperidol only as an adjunct for severe refractory agitation</li>
                            <li><strong>• Pain control:</strong> Opioids may worsen delirium</li>
                        </ul>
                    </div>
                </div>
                <div class="highlight-box mt-6">
                    <h3 class="font-bold text-lg"><i class="fas fa-brain"></i> Evidence-Based Approach</h3>
                    <p>Start low, go slow. Use the lowest effective dose for shortest duration. Dexmedetomidine may be
                        useful in ICU for sedation without increasing delirium risk.</p>
                </div>
                <div class="nav-buttons">
                    <button class="btn btn-secondary" data-on-click="prevSlide()"><i class="fas fa-arrow-left"></i>
                        Previous</button>
                    <button class="btn" data-on-click="nextSlide()">Next <i class="fas fa-arrow-right"></i></button>
                </div>
            </div>
        </div>
    </div>

    <!-- Slide 10: Special Populations -->
    <div class="slide" id="slide10">
        <div class="container">
            <div class="header">
                <h1>Special Populations</h1>
                <p>Elderly, ICU, Pediatrics</p>
            </div>
            <div class="content">
                <h2 class="section-title">High-Risk Patient Groups</h2>
                <div class="grid grid-cols-3 gap-6">
                    <div class="bg-blue-50 p-6 rounded-lg">
                        <h3 class="font-bold text-xl mb-3 text-blue-800"><i class="fas fa-user-clock mr-2"></i>Geriatric
                            Patients</h3>
                        <ul class="space-y-2">
                            <li><strong>• Higher incidence:</strong> 20% of elderly ED visits</li>
                            <li><strong>• Atypical presentation:</strong> Hypoactive delirium common</li>
                            <li><strong>• Polypharmacy:</strong> Multiple medications increase risk</li>
                            <li><strong>• Sensory deficits:</strong> Hearing/vision loss worsen confusion</li>
                            <li><strong>• Functional decline:</strong> May need rehab placement</li>
                        </ul>
                    </div>
                    <div class="bg-green-50 p-6 rounded-lg">
                        <h3 class="font-bold text-xl mb-3 text-green-800"><i class="fas fa-procedures mr-2"></i>ICU
                            Patients</h3>
                        <ul class="space-y-2">
                            <li><strong>• Incidence:</strong> 60-80% develop delirium</li>
                            <li><strong>• Risk factors:</strong> Mechanical ventilation, sedation</li>
                            <li><strong>• ABCDEF bundle:</strong> Awakening, Breathing, Coordination, Delirium
                                monitoring, Early mobility, Family engagement</li>
                            <li><strong>• CAM-ICU / validated screen:</strong> Daily delirium assessment tool</li>
                            <li><strong>• Prevention:</strong> Minimize sedation, early mobilization</li>
                        </ul>
                    </div>
                    <div class="bg-orange-50 p-6 rounded-lg">
                        <h3 class="font-bold text-xl mb-3 text-orange-800"><i class="fas fa-child mr-2"></i>Pediatric
                            Patients</h3>
                        <ul class="space-y-2">
                            <li><strong>• Rare but serious:</strong> Usually indicates severe illness</li>
                            <li><strong>• Common causes:</strong> Meningitis, sepsis, toxic ingestion</li>
                            <li><strong>• Assessment:</strong> Age-appropriate cognitive testing</li>
                            <li><strong>• Management:</strong> Family presence, distraction techniques</li>
                            <li><strong>• Avoid restraints:</strong> Use safety measures instead</li>
                        </ul>
                    </div>
                </div>
                <div class="highlight-box mt-6">
                    <h3 class="font-bold text-lg"><i class="fas fa-users"></i> Family Involvement</h3>
                    <p>Family members can help with reorientation, provide collateral history, and assist with
                        non-pharmacologic management strategies.</p>
                </div>
                <div class="nav-buttons">
                    <button class="btn btn-secondary" data-on-click="prevSlide()"><i class="fas fa-arrow-left"></i>
                        Previous</button>
                    <button class="btn" data-on-click="nextSlide()">Next <i class="fas fa-arrow-right"></i></button>
                </div>
            </div>
        </div>
    </div>

    <!-- Slide 11: Prevention Strategies -->
    <div class="slide" id="slide11">
        <div class="container">
            <div class="header">
                <h1>Prevention Strategies</h1>
                <p>Hospital Elder Life Program (HELP)</p>
            </div>
            <div class="content">
                <h2 class="section-title">Reducing Delirium Incidence</h2>
                <div class="grid grid-cols-2 gap-6">
                    <div class="bg-green-50 p-6 rounded-lg">
                        <h3 class="font-bold text-xl mb-3 text-green-800"><i class="fas fa-shield-alt mr-2"></i>HELP
                            Program Components</h3>
                        <ul class="space-y-3">
                            <li class="flex items-start"><i
                                    class="fas fa-glasses text-green-600 mr-3 mt-1"></i><span><strong>Orientation:</strong>
                                    Clocks, calendars, family photos</span></li>
                            <li class="flex items-start"><i
                                    class="fas fa-volume-up text-green-600 mr-3 mt-1"></i><span><strong>Hearing/Vision:</strong>
                                    Adaptive equipment</span></li>
                            <li class="flex items-start"><i
                                    class="fas fa-utensils text-green-600 mr-3 mt-1"></i><span><strong>Nutrition:</strong>
                                    Oral supplements, feeding assistance</span></li>
                            <li class="flex items-start"><i
                                    class="fas fa-bed text-green-600 mr-3 mt-1"></i><span><strong>Mobility:</strong>
                                    Early ambulation, range of motion</span></li>
                        </ul>
                    </div>
                    <div class="bg-blue-50 p-6 rounded-lg">
                        <h3 class="font-bold text-xl mb-3 text-blue-800"><i class="fas fa-moon mr-2"></i>Sleep Promotion
                        </h3>
                        <ul class="space-y-3">
                            <li class="flex items-start"><i
                                    class="fas fa-lightbulb text-blue-600 mr-3 mt-1"></i><span><strong>Minimize
                                        interruptions:</strong> Reduce nighttime procedures</span></li>
                            <li class="flex items-start"><i
                                    class="fas fa-volume-off text-blue-600 mr-3 mt-1"></i><span><strong>Quiet
                                        environment:</strong> Dim lights, reduce noise</span></li>
                            <li class="flex items-start"><i
                                    class="fas fa-music text-blue-600 mr-3 mt-1"></i><span><strong>Relaxation:</strong>
                                    Massage, warm drinks, music</span></li>
                            <li class="flex items-start"><i
                                    class="fas fa-clock text-blue-600 mr-3 mt-1"></i><span><strong>Circadian
                                        rhythm:</strong> Maintain normal sleep schedule</span></li>
                        </ul>
                    </div>
                </div>
                <div class="highlight-box mt-6">
                    <h3 class="font-bold text-lg"><i class="fas fa-chart-line"></i> Evidence of Success</h3>
                    <p>HELP program reduces delirium incidence by 40% and duration by 2 days. Similar programs show
                        consistent benefit across multiple studies.</p>
                </div>
                <div class="nav-buttons">
                    <button class="btn btn-secondary" data-on-click="prevSlide()"><i class="fas fa-arrow-left"></i>
                        Previous</button>
                    <button class="btn" data-on-click="nextSlide()">Next <i class="fas fa-arrow-right"></i></button>
                </div>
            </div>
        </div>
    </div>

    <!-- Slide 12: Case Study 1 -->
    <div class="slide" id="slide12">
        <div class="container">
            <div class="header">
                <h1>Case Study 1</h1>
                <p>82-year-old Female with UTI</p>
            </div>
            <div class="content">
                <h2 class="section-title">Common Presentation: Infection-Induced Delirium</h2>
                <div class="bg-gray-50 p-6 rounded-lg mb-6">
                    <h4 class="font-bold text-gray-800 mb-3"><i class="fas fa-user mr-2"></i>Patient Presentation</h4>
                    <p class="text-gray-700">82-year-old female brought by family for "acting strange." Normally
                        independent, suddenly confused and unable to perform ADLs. Family reports urinary frequency and
                        burning over past 2 days.</p>
                </div>

                <div class="grid grid-cols-2 gap-6">
                    <div class="bg-red-50 p-6 rounded-lg border-l-4 border-red-500">
                        <h3 class="font-bold text-xl mb-3 text-red-800"><i class="fas fa-stethoscope mr-2"></i>Key
                            Findings</h3>
                        <ul class="space-y-2">
                            <li><strong>• Vital signs:</strong> T 101.2°F, HR 110, RR 18</li>
                            <li><strong>• Mental status:</strong> Disoriented, inattentive, agitated</li>
                            <li><strong>• Physical exam:</strong> Suprapubic tenderness</li>
                            <li><strong>• Labs:</strong> WBC 15K, UA positive for nitrites/leukocyte esterase</li>
                        </ul>
                    </div>
                    <div class="bg-green-50 p-6 rounded-lg">
                        <h3 class="font-bold text-xl mb-3 text-green-800"><i
                                class="fas fa-check-circle mr-2"></i>Management</h3>
                        <ul class="space-y-2">
                            <li><strong>• Antibiotics:</strong> Ceftriaxone + azithromycin for empiric coverage</li>
                            <li><strong>• Hydration:</strong> IV fluids for volume repletion</li>
                            <li><strong>• Analgesia:</strong> Acetaminophen for discomfort</li>
                            <li><strong>• Environment:</strong> Quiet room, family present</li>
                            <li><strong>• Monitoring:</strong> Serial mental status assessments</li>
                        </ul>
                    </div>
                </div>

                <div class="highlight-box mt-6">
                    <h3 class="font-bold text-lg"><i class="fas fa-brain"></i> Outcome</h3>
                    <p>Patient's mental status improved within 24 hours of antibiotic initiation. Discharged home with
                        oral antibiotics and outpatient follow-up. Family educated on UTI prevention.</p>
                </div>
                <div class="nav-buttons">
                    <button class="btn btn-secondary" data-on-click="prevSlide()"><i class="fas fa-arrow-left"></i>
                        Previous</button>
                    <button class="btn" data-on-click="nextSlide()">Next <i class="fas fa-arrow-right"></i></button>
                </div>
            </div>
        </div>
    </div>

    <!-- Slide 13: Case Study 2 -->
    <div class="slide" id="slide13">
        <div class="container">
            <div class="header">
                <h1>Case Study 2</h1>
                <p>65-year-old Male Post-Op Delirium</p>
            </div>
            <div class="content">
                <h2 class="section-title">Post-Operative Delirium with Multiple Risk Factors</h2>
                <div class="bg-gray-50 p-6 rounded-lg mb-6">
                    <h4 class="font-bold text-gray-800 mb-3"><i class="fas fa-procedures mr-2"></i>Patient Presentation
                    </h4>
                    <p class="text-gray-700">65-year-old male POD #1 after hip replacement. Initially doing well, now
                        agitated, pulling out IVs, and trying to get out of bed. History of mild cognitive impairment
                        and chronic opioid use.</p>
                </div>

                <div class="grid grid-cols-2 gap-6">
                    <div class="bg-red-50 p-6 rounded-lg border-l-4 border-red-500">
                        <h3 class="font-bold text-xl mb-3 text-red-800"><i
                                class="fas fa-exclamation-triangle mr-2"></i>Risk Factors</h3>
                        <ul class="space-y-2">
                            <li><strong>• Age >65:</strong> Major risk factor</li>
                            <li><strong>• Surgery:</strong> Hip replacement, anesthesia</li>
                            <li><strong>• Opioids:</strong> Chronic use, post-op pain control</li>
                            <li><strong>• Cognitive impairment:</strong> Pre-existing vulnerability</li>
                            <li><strong>• Sleep deprivation:</strong> Hospital environment</li>
                        </ul>
                    </div>
                    <div class="bg-blue-50 p-6 rounded-lg">
                        <h3 class="font-bold text-xl mb-3 text-blue-800"><i class="fas fa-pills mr-2"></i>Management
                            Approach</h3>
                        <ul class="space-y-2">
                            <li><strong>• Non-pharmacologic:</strong> Reorientation, family presence, quiet environment
                            </li>
                            <li><strong>• Pain control:</strong> Multimodal analgesia to reduce opioids</li>
                            <li><strong>• Sleep promotion:</strong> Minimize nighttime interruptions</li>
                            <li><strong>• Physical therapy:</strong> Early mobilization</li>
                            <li><strong>• Low-dose haloperidol:</strong> Only if severe agitation persists</li>
                        </ul>
                    </div>
                </div>

                <div class="highlight-box mt-6">
                    <h3 class="font-bold text-lg"><i class="fas fa-chart-line"></i> Outcome</h3>
                    <p>Mental status normalized by POD #3. Transferred to rehab facility for continued recovery.
                        Emphasized delirium prevention strategies for future hospitalizations.</p>
                </div>
                <div class="nav-buttons">
                    <button class="btn btn-secondary" data-on-click="prevSlide()"><i class="fas fa-arrow-left"></i>
                        Previous</button>
                    <button class="btn" data-on-click="nextSlide()">Next <i class="fas fa-arrow-right"></i></button>
                </div>
            </div>
        </div>
    </div>

    <!-- Slide 14: Case Study 3 -->
    <div class="slide" id="slide14">
        <div class="container">
            <div class="header">
                <h1>Case Study 3</h1>
                <p>45-year-old Male with Alcohol Withdrawal</p>
            </div>
            <div class="content">
                <h2 class="section-title">Substance Withdrawal Delirium</h2>
                <div class="bg-gray-50 p-6 rounded-lg mb-6">
                    <h4 class="font-bold text-gray-800 mb-3"><i class="fas fa-wine-bottle mr-2"></i>Patient Presentation
                    </h4>
                    <p class="text-gray-700">45-year-old male brought by ambulance for severe agitation. Last drank 2
                        days ago. Hallucinating, diaphoretic, tachycardic. History of chronic alcohol use and multiple
                        prior detox admissions.</p>
                </div>

                <div class="grid grid-cols-2 gap-6">
                    <div class="bg-red-50 p-6 rounded-lg border-l-4 border-red-500">
                        <h3 class="font-bold text-xl mb-3 text-red-800"><i class="fas fa-heartbeat mr-2"></i>Vital Signs
                            & Exam</h3>
                        <ul class="space-y-2">
                            <li><strong>• HR:</strong> 120 bpm, BP 160/90</li>
                            <li><strong>• Temp:</strong> 100.8°F, RR 24</li>
                            <li><strong>• Mental status:</strong> Agitated, visual hallucinations</li>
                            <li><strong>• Physical exam:</strong> Tremor, diaphoresis, hyperreflexia</li>
                            <li><strong>• Labs:</strong> Mild hyponatremia, elevated liver enzymes</li>
                        </ul>
                    </div>
                    <div class="bg-green-50 p-6 rounded-lg">
                        <h3 class="font-bold text-xl mb-3 text-green-800"><i class="fas fa-pills mr-2"></i>Treatment
                            Protocol</h3>
                        <ul class="space-y-2">
                            <li><strong>• CIWA-Ar assessment:</strong> Score 28 (severe withdrawal)</li>
                            <li><strong>• Benzodiazepines:</strong> Lorazepam 2mg IV q15min prn</li>
                            <li><strong>• Thiamine:</strong> 500mg IV before glucose</li>
                            <li><strong>• Multivitamins:</strong> IV daily</li>
                            <li><strong>• Haldol:</strong> For severe hallucinations if needed</li>
                            <li><strong>• Monitoring:</strong> Continuous cardiac monitoring</li>
                        </ul>
                    </div>
                </div>

                <div class="highlight-box mt-6">
                    <h3 class="font-bold text-lg"><i class="fas fa-hospital mr-2"></i> Disposition</h3>
                    <p>Admitted to ICU for close monitoring. Successfully detoxified over 5 days. Referred to addiction
                        medicine clinic and AA. Emphasized importance of medical detox over abrupt cessation.</p>
                </div>
                <div class="nav-buttons">
                    <button class="btn btn-secondary" data-on-click="prevSlide()"><i class="fas fa-arrow-left"></i>
                        Previous</button>
                    <button class="btn" data-on-click="nextSlide()">Next <i class="fas fa-arrow-right"></i></button>
                </div>
            </div>
        </div>
    </div>

    <!-- Slide 15: Common Pitfalls -->
    <div class="slide" id="slide15">
        <div class="container">
            <div class="header">
                <h1>Common Pitfalls</h1>
                <p>Avoid These Mistakes</p>
            </div>
            <div class="content">
                <h2 class="section-title">Diagnostic & Management Errors</h2>
                <div class="grid grid-cols-2 gap-6">
                    <div class="bg-red-50 p-6 rounded-lg border-l-4 border-red-500">
                        <h3 class="font-bold text-xl mb-3 text-red-800"><i class="fas fa-times-circle mr-2"></i>Don't
                            Miss These</h3>
                        <ul class="space-y-3">
                            <li class="flex items-start"><i
                                    class="fas fa-exclamation-triangle text-red-600 mr-3 mt-1"></i><span><strong>Underlying
                                        cause:</strong> Delirium is always a symptom, not a diagnosis</span></li>
                            <li class="flex items-start"><i
                                    class="fas fa-brain text-red-600 mr-3 mt-1"></i><span><strong>Hypoactive
                                        delirium:</strong> Most common type, often overlooked</span></li>
                            <li class="flex items-start"><i
                                    class="fas fa-stethoscope text-red-600 mr-3 mt-1"></i><span><strong>Physical
                                        exam:</strong> Complete assessment including neurologic exam</span></li>
                            <li class="flex items-start"><i
                                    class="fas fa-clock text-red-600 mr-3 mt-1"></i><span><strong>Serial
                                        assessments:</strong> Mental status fluctuates throughout day</span></li>
                        </ul>
                    </div>
                    <div class="bg-orange-50 p-6 rounded-lg">
                        <h3 class="font-bold text-xl mb-3 text-orange-800"><i class="fas fa-pills mr-2"></i>Avoid These
                            Treatments</h3>
                        <ul class="space-y-3">
                            <li class="flex items-start"><i
                                    class="fas fa-syringe text-orange-600 mr-3 mt-1"></i><span><strong>Benzodiazepines
                                        first-line:</strong> Increases falls and prolongs delirium</span></li>
                            <li class="flex items-start"><i
                                    class="fas fa-bed text-orange-600 mr-3 mt-1"></i><span><strong>Physical
                                        restraints:</strong> Increases agitation and injury risk</span></li>
                            <li class="flex items-start"><i
                                    class="fas fa-volume-up text-orange-600 mr-3 mt-1"></i><span><strong>Sensory
                                        deprivation:</strong> Hearing aids, glasses essential</span></li>
                            <li class="flex items-start"><i
                                    class="fas fa-moon text-orange-600 mr-3 mt-1"></i><span><strong>Sleep
                                        deprivation:</strong> Critical for delirium prevention</span></li>
                        </ul>
                    </div>
                </div>
                <div class="highlight-box mt-6">
                    <h3 class="font-bold text-lg"><i class="fas fa-graduation-cap"></i> Learning Points</h3>
                    <p>Delirium is preventable in many cases. Early recognition and treatment of underlying causes,
                        combined with non-pharmacologic interventions, can significantly reduce incidence and duration.
                    </p>
                </div>
                <div class="nav-buttons">
                    <button class="btn btn-secondary" data-on-click="prevSlide()"><i class="fas fa-arrow-left"></i>
                        Previous</button>
                    <button class="btn" data-on-click="nextSlide()">Next <i class="fas fa-arrow-right"></i></button>
                </div>
            </div>
        </div>
    </div>

    <!-- Slide 16: Quality Measures -->
    <div class="slide" id="slide16">
        <div class="container">
            <div class="header">
                <h1>Quality Measures</h1>
                <p>Measuring & Improving Care</p>
            </div>
            <div class="content">
                <h2 class="section-title">Delirium Care Metrics</h2>
                <div class="grid grid-cols-2 gap-6">
                    <div class="bg-blue-50 p-6 rounded-lg">
                        <h3 class="font-bold text-xl mb-3 text-blue-800"><i class="fas fa-chart-bar mr-2"></i>Process
                            Measures</h3>
                        <ul class="space-y-2">
                            <li><strong>• Screening:</strong> Daily delirium assessment for high-risk patients</li>
                            <li><strong>• Documentation:</strong> 4AT, bCAM, CAM, or CAM-ICU scores depending on setting</li>
                            <li><strong>• Prevention protocols:</strong> HELP program implementation</li>
                            <li><strong>• Family education:</strong> Involvement in care plan</li>
                            <li><strong>• Restraint minimization:</strong> Alternative safety measures</li>
                        </ul>
                    </div>
                    <div class="bg-green-50 p-6 rounded-lg">
                        <h3 class="font-bold text-xl mb-3 text-green-800"><i class="fas fa-trophy mr-2"></i>Outcome
                            Measures</h3>
                        <ul class="space-y-2">
                            <li><strong>• Incidence reduction:</strong>
                                &lt;20% in hospitalized patients</li>
                            <li><strong>• Duration:</strong> Average length of delirium episode</li>
                            <li><strong>• Complications:</strong> Falls, aspiration, self-extubation</li>
                            <li><strong>• Length of stay:</strong> Hospital and ICU days</li>
                            <li><strong>• Mortality:</strong> 30-day post-discharge survival</li>
                        </ul>
                    </div>
                </div>
                <div class="highlight-box mt-6">
                    <h3 class="font-bold text-lg"><i class="fas fa-balance-scale"></i> CMS Measures</h3>
                    <p>Many hospitals now track delirium screening and prevention as quality measures. Structured
                        improvement programs can reduce missed delirium and shorten delirium duration.</p>
                </div>
                <div class="nav-buttons">
                    <button class="btn btn-secondary" data-on-click="prevSlide()"><i class="fas fa-arrow-left"></i>
                        Previous</button>
                    <button class="btn" data-on-click="nextSlide()">Next <i class="fas fa-arrow-right"></i></button>
                </div>
            </div>
        </div>
    </div>

    <!-- Slide 17: Research Updates -->
    <div class="slide" id="slide17">
        <div class="container">
            <div class="header">
                <h1>Research Updates</h1>
                <p>Latest Evidence & Guidelines</p>
            </div>
            <div class="content">
                <h2 class="section-title">Current Evidence Base</h2>
                <div class="grid grid-cols-2 gap-6">
                    <div class="bg-blue-50 p-6 rounded-lg">
                        <h3 class="font-bold text-xl mb-3 text-blue-800"><i class="fas fa-microscope mr-2"></i>Recent
                            Studies</h3>
                        <ul class="space-y-2">
                            <li><strong>• ABCDEF bundle:</strong> Reduces ICU delirium by 25%</li>
                            <li><strong>• Dexmedetomidine:</strong> Better than benzodiazepines for sedation</li>
                            <li><strong>• Melatonin agonists:</strong> Mixed evidence for prevention</li>
                            <li><strong>• Vitamin D:</strong> Deficiency associated with increased risk</li>
                            <li><strong>• Early mobilization:</strong> Reduces duration and severity</li>
                        </ul>
                    </div>
                    <div class="bg-green-50 p-6 rounded-lg">
                        <h3 class="font-bold text-xl mb-3 text-green-800"><i
                                class="fas fa-book-medical mr-2"></i>Guidelines</h3>
                        <ul class="space-y-2">
                            <li><strong>• APA 2023:</strong> Updated delirium practice guidelines</li>
                            <li><strong>• NICE 2021:</strong> Delirium prevention in hospitals</li>
                            <li><strong>• SCCM PADIS:</strong> ICU delirium guidelines</li>
                            <li><strong>• AGS 2021:</strong> Beers criteria for geriatric care</li>
                            <li><strong>• WHO 2023:</strong> Global burden of delirium</li>
                        </ul>
                    </div>
                </div>
                <div class="highlight-box mt-6">
                    <h3 class="font-bold text-lg"><i class="fas fa-lightbulb"></i> Future Directions</h3>
                    <p>Ongoing research focuses on biomarkers for early detection, novel pharmacologic agents, and
                        machine learning algorithms for predicting delirium risk.</p>
                </div>
                <div class="nav-buttons">
                    <button class="btn btn-secondary" data-on-click="prevSlide()"><i class="fas fa-arrow-left"></i>
                        Previous</button>
                    <button class="btn" data-on-click="nextSlide()">Next <i class="fas fa-arrow-right"></i></button>
                </div>
            </div>
        </div>
    </div>

    <!-- Slide 18: Summary -->
    <div class="slide" id="slide18">
        <div class="container">
            <div class="header">
                <h1>Course Summary</h1>
                <p>Key Takeaways</p>
            </div>
            <div class="content">
                <h2 class="section-title">Emergency Management of Delirium</h2>
                <div class="grid grid-cols-2 gap-6">
                    <div class="bg-green-50 p-6 rounded-lg">
                        <h3 class="font-bold text-xl mb-3 text-green-800"><i class="fas fa-check-circle mr-2"></i>Core
                            Principles</h3>
                        <ul class="space-y-2">
                            <li><strong>• Early recognition:</strong> Look for acute mental status changes</li>
                            <li><strong>• ABCDE approach:</strong> Assess, prevent, treat, care, educate</li>
                            <li><strong>• Multifactorial etiology:</strong> Use I WATCH DEATH mnemonic</li>
                            <li><strong>• Non-pharmacologic first:</strong> Reorientation, sleep, mobilization</li>
                            <li><strong>• Treat underlying cause:</strong> Delirium is always a symptom</li>
                        </ul>
                    </div>
                    <div class="bg-blue-50 p-6 rounded-lg">
                        <h3 class="font-bold text-xl mb-3 text-blue-800"><i
                                class="fas fa-graduation-cap mr-2"></i>Clinical Application</h3>
                        <ul class="space-y-2">
                            <li><strong>• High-risk populations:</strong> Elderly, ICU, post-operative</li>
                            <li><strong>• Prevention strategies:</strong> HELP program components</li>
                            <li><strong>• Pharmacologic caution:</strong> Use lowest effective dose</li>
                            <li><strong>• Family involvement:</strong> Essential for reorientation</li>
                            <li><strong>• Quality measures:</strong> Screen, prevent, document</li>
                        </ul>
                    </div>
                </div>
                <div class="highlight-box mt-6">
                    <h3 class="font-bold text-lg"><i class="fas fa-brain"></i> Remember</h3>
                    <p>Delirium is preventable, treatable, and reversible. Early intervention can save lives and prevent
                        long-term cognitive impairment. Always investigate the underlying cause while managing symptoms.
                    </p>
                </div>
                <div class="nav-buttons">
                    <button class="btn btn-secondary" data-on-click="prevSlide()"><i class="fas fa-arrow-left"></i>
                        Previous</button>
                    <button class="btn" data-on-click="nextSlide()">Begin Quiz <i class="fas fa-question-circle"></i></button>
                </div>
            </div>
        </div>
    </div>

    <!-- Slide 19: MCQ 1 -->
    <div class="slide" id="slide19">
        <div class="container">
            <div class="header">
                <h1>Quiz Question 1</h1>
                <p>Test Your Knowledge</p>
            </div>
            <div class="content">
                <h2 class="section-title">Which of the following is NOT a core feature of delirium according to DSM-5
                    criteria?</h2>
                <div class="space-y-3 mt-6">
                    <div class="quiz-option" data-on-click="selectQuizAnswer(this, 0, 1)">
                        <span class="font-bold mr-3">A.</span> Disturbance in attention and awareness
                    </div>
                    <div class="quiz-option" data-on-click="selectQuizAnswer(this, 1, 1)">
                        <span class="font-bold mr-3">B.</span> Acute onset and fluctuating course
                    </div>
                    <div class="quiz-option" data-on-click="selectQuizAnswer(this, 2, 1)">
                        <span class="font-bold mr-3">C.</span> Additional disturbance in cognition
                    </div>
                    <div class="quiz-option" data-on-click="selectQuizAnswer(this, 3, 1)">
                        <span class="font-bold mr-3">D.</span> Pre-existing neurocognitive disorder
                    </div>
                </div>
                <div id="quizFeedback1" class="quiz-feedback mt-4 mb-4" style="display: none;"></div>
                <div id="quizExplanation1" class="quiz-explanation mt-6" style="display: none;">
                    <h4>Correct! Pre-existing neurocognitive disorder</h4>
                    <p>Correct. Delirium cannot be diagnosed if the symptoms occur exclusively during a severe
                        neurocognitive disorder. The disturbance must represent an acute change from baseline mental
                        status.</p>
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

    <!-- Slide 20: MCQ 2 -->
    <div class="slide" id="slide20">
        <div class="container">
            <div class="header">
                <h1>Quiz Question 2</h1>
                <p>Test Your Knowledge</p>
            </div>
            <div class="content">
                <h2 class="section-title">What is the most common subtype of delirium that is often missed in clinical
                    practice?</h2>
                <div class="space-y-3 mt-6">
                    <div class="quiz-option" data-on-click="selectQuizAnswer(this, 0, 2)">
                        <span class="font-bold mr-3">A.</span> Hyperactive delirium
                    </div>
                    <div class="quiz-option" data-on-click="selectQuizAnswer(this, 1, 2)">
                        <span class="font-bold mr-3">B.</span> Hypoactive delirium
                    </div>
                    <div class="quiz-option" data-on-click="selectQuizAnswer(this, 2, 2)">
                        <span class="font-bold mr-3">C.</span> Mixed delirium
                    </div>
                    <div class="quiz-option" data-on-click="selectQuizAnswer(this, 3, 2)">
                        <span class="font-bold mr-3">D.</span> Pediatric delirium
                    </div>
                </div>
                <div id="quizFeedback2" class="quiz-feedback mt-4 mb-4" style="display: none;"></div>
                <div id="quizExplanation2" class="quiz-explanation mt-6" style="display: none;">
                    <h4>Correct! Hypoactive delirium</h4>
                    <p>Correct. Hypoactive delirium accounts for about 50% of cases and is characterized by lethargy,
                        apathy, and reduced psychomotor activity. It is often mistaken for depression or "normal aging"
                        and is underdiagnosed.</p>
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

    <!-- Slide 21: MCQ 3 -->
    <div class="slide" id="slide21">
        <div class="container">
            <div class="header">
                <h1>Quiz Question 3</h1>
                <p>Test Your Knowledge</p>
            </div>
            <div class="content">
                <h2 class="section-title">A 75-year-old patient develops delirium after hip surgery. What is the most
                    appropriate first-line management?</h2>
                <div class="space-y-3 mt-6">
                    <div class="quiz-option" data-on-click="selectQuizAnswer(this, 0, 3)">
                        <span class="font-bold mr-3">A.</span> Haloperidol 5mg IM immediately
                    </div>
                    <div class="quiz-option" data-on-click="selectQuizAnswer(this, 1, 3)">
                        <span class="font-bold mr-3">B.</span> Lorazepam 2mg IV for sedation
                    </div>
                    <div class="quiz-option" data-on-click="selectQuizAnswer(this, 2, 3)">
                        <span class="font-bold mr-3">C.</span> Assess for and treat underlying causes while providing
                        reorientation
                    </div>
                    <div class="quiz-option" data-on-click="selectQuizAnswer(this, 3, 3)">
                        <span class="font-bold mr-3">D.</span> Transfer to psychiatric unit
                    </div>
                </div>
                <div id="quizFeedback3" class="quiz-feedback mt-4 mb-4" style="display: none;"></div>
                <div id="quizExplanation3" class="quiz-explanation mt-6" style="display: none;">
                    <h4>Correct! Assess for and treat underlying causes while providing reorientation</h4>
                    <p>Correct. The ABCDE approach emphasizes treating underlying causes first (pain, infection,
                        dehydration, etc.) while providing non-pharmacologic interventions. Pharmacologic agents should
                        be used only when non-pharmacologic measures fail.</p>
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

    <!-- Slide 22: MCQ 4 -->
    <div class="slide" id="slide22">
        <div class="container">
            <div class="header">
                <h1>Quiz Question 4</h1>
                <p>Test Your Knowledge</p>
            </div>
            <div class="content">
                <h2 class="section-title">Which condition is associated with the highest risk of developing ICU
                    delirium?</h2>
                <div class="space-y-3 mt-6">
                    <div class="quiz-option" data-on-click="selectQuizAnswer(this, 0, 4)">
                        <span class="font-bold mr-3">A.</span> Mechanical ventilation for 24 hours
                    </div>
                    <div class="quiz-option" data-on-click="selectQuizAnswer(this, 1, 4)">
                        <span class="font-bold mr-3">B.</span> Benzodiazepine sedation for 48 hours
                    </div>
                    <div class="quiz-option" data-on-click="selectQuizAnswer(this, 2, 4)">
                        <span class="font-bold mr-3">C.</span> Prolonged immobility and sleep deprivation
                    </div>
                    <div class="quiz-option" data-on-click="selectQuizAnswer(this, 3, 4)">
                        <span class="font-bold mr-3">D.</span> Age over 65 years
                    </div>
                </div>
                <div id="quizFeedback4" class="quiz-feedback mt-4 mb-4" style="display: none;"></div>
                <div id="quizExplanation4" class="quiz-explanation mt-6" style="display: none;">
                    <h4>Correct! Prolonged immobility and sleep deprivation</h4>
                    <p>Correct. While all listed factors increase delirium risk, prolonged immobility and sleep
                        deprivation are among the most modifiable risk factors. The ABCDEF bundle specifically addresses
                        these through early mobilization and sleep promotion protocols.</p>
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

    <!-- Slide 23: MCQ 5 -->
    <div class="slide" id="slide23">
        <div class="container">
            <div class="header">
                <h1>Quiz Question 5</h1>
                <p>Test Your Knowledge</p>
            </div>
            <div class="content">
                <h2 class="section-title">Which mnemonic is used to remember common causes of delirium?</h2>
                <div class="space-y-3 mt-6">
                    <div class="quiz-option" data-on-click="selectQuizAnswer(this, 0, 5)">
                        <span class="font-bold mr-3">A.</span> FAST-ED
                    </div>
                    <div class="quiz-option" data-on-click="selectQuizAnswer(this, 1, 5)">
                        <span class="font-bold mr-3">B.</span> I WATCH DEATH
                    </div>
                    <div class="quiz-option" data-on-click="selectQuizAnswer(this, 2, 5)">
                        <span class="font-bold mr-3">C.</span> AEIOU-TIPS
                    </div>
                    <div class="quiz-option" data-on-click="selectQuizAnswer(this, 3, 5)">
                        <span class="font-bold mr-3">D.</span> CHADS2
                    </div>
                </div>
                <div id="quizFeedback5" class="quiz-feedback mt-4 mb-4" style="display: none;"></div>
                <div id="quizExplanation5" class="quiz-explanation mt-6" style="display: none;">
                    <h4>Correct! I WATCH DEATH</h4>
                    <p>Correct. I WATCH DEATH covers the major categories of delirium causes: Infection, Withdrawal,
                        Acute metabolic, Trauma, CNS pathology, Hypoxia, Deficiencies, Endocrine, Acute vascular,
                        Toxins/Drugs, and Heavy metals.</p>
                </div>
                <div class="flex justify-between mt-8">
                    <button class="btn btn-secondary" data-on-click="prevSlide()"><i class="fas fa-arrow-left"></i>
                        Previous</button>
                    <button class="btn" data-on-click="nextSlide()" id="nextBtn5" style="display: none;">Complete Course <i
                            class="fas fa-trophy"></i></button>
                </div>
            </div>
        </div>
    </div>

    <!-- Slide 24: References & Completion -->
    <!-- Slide 24: Completion -->
    <div class="slide" id="slide24">
        <div class="container">
            <div class="header">
                <h1>Course Completed!</h1>
                <p>Evaluation of Acute Confusion - References & Final Assessment</p>
            </div>
            <div class="content">
                <h2 class="section-title">Key Guidelines and Studies</h2>
                <div class="grid grid-cols-2 gap-6 mb-8">
                    <div class="bg-blue-50 p-4 rounded-lg">
                        <h4 class="font-bold text-blue-800">ACEP & AGS Guidelines</h4>
                        <ul class="space-y-1 text-sm">
                            <li>• Delirium in Older ED Patients</li>
                            <li>• Beers Criteria for Medication Safety</li>
                            <li>• 4AT Diagnostic Tool</li>
                        </ul>
                    </div>
                    <div class="bg-green-50 p-4 rounded-lg">
                        <h4 class="font-bold text-green-800">NICE Guidelines (CG103)</h4>
                        <ul class="space-y-1 text-sm">
                            <li>• Risk factor identification</li>
                            <li>• Multicomponent interventions</li>
                            <li>• Distinguishing delirium vs. dementia</li>
                        </ul>
                    </div>
                </div>

                <div class="text-center">
                    <div class="bg-green-50 p-8 rounded-lg mb-6">
                        <i class="fas fa-trophy text-6xl text-green-600 mb-4"></i>
                        <h2 class="text-2xl font-bold text-green-800 mb-2">Congratulations!</h2>
                        <p class="text-lg text-green-700">You have successfully completed the Evaluation of Acute
                            Confusion course.</p>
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
                                <td style="padding:0.75rem; border-bottom:1px solid #e5e7eb; width:34%;"><strong>Delirium with abnormal vitals</strong></td>
                                <td style="padding:0.75rem; border-bottom:1px solid #e5e7eb;">Treat as medical instability until proven otherwise</td>
                            </tr>
                            <tr>
                                <td style="padding:0.75rem; border-bottom:1px solid #e5e7eb; width:34%;"><strong>New focal deficit or meningismus</strong></td>
                                <td style="padding:0.75rem; border-bottom:1px solid #e5e7eb;">Prioritize neuroimaging and CNS infection evaluation</td>
                            </tr>
                            <tr>
                                <td style="padding:0.75rem; border-bottom:1px solid #e5e7eb; width:34%;"><strong>Medication, toxin, or metabolic concern</strong></td>
                                <td style="padding:0.75rem; border-bottom:1px solid #e5e7eb;">Review exposures, glucose, electrolytes, and renal/hepatic status</td>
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
        const totalSlides = 24;

        function selectQuizAnswer(element, selectedIndex, questionNumber) {
            const options = element.parentNode.querySelectorAll('.quiz-option');
            const correctAnswers = [3, 1, 2, 2, 1]; // Correct answers for questions 1-5 (0-indexed: D, B, C, C, B)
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

        function showCopyrightInfo() {
            alert('© 2026 Emergency Medicine Education Platform\n\nAll content is for educational purposes only and is not intended as medical advice.\n\nCreated by AAliMD 🇸🇦\n\nReferences and guidelines cited are current as of 2026.');
        }


        function updateProgress() {
            const progressFill = document.querySelector('.progress-fill');
            const percentage = ((currentSlide - 1) / (totalSlides - 1)) * 100;
            progressFill.style.width = `${percentage}%`;
        }

        function showSlide(slideNumber) {
            // First hide all slides completely
            document.querySelectorAll('.slide').forEach(slide => {
                slide.classList.remove('active');
                slide.style.display = 'none';
            });

            // Then show the target slide
            const newSlide = document.getElementById(`slide${slideNumber}`);
            if (newSlide) {
                newSlide.classList.add('active');
                newSlide.style.display = 'flex';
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

        function closeAuthorBox() {
            const authorBox = document.getElementById('author-box');
            if (authorBox) authorBox.style.display = 'none';
        }

        function resetPresentation() {
            document.querySelectorAll('[id$="-details"]').forEach(container => container.innerHTML = '');
            const authorBox = document.getElementById('author-box');
            if (authorBox) authorBox.style.display = 'flex';
            showSlide(1);
        }

        function handleCourseCompletion() {
            // Get course ID from PHP variable
            let courseId = <?php echo (int) ($course_id ?? 0); ?>;
            const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content');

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



        function showSuccessMessage(message) {
            alert("🎉 " + message + " \n\nYou can now view your progress in the dashboard!");
            setTimeout(() => {
                window.location.href = "../../student/courses.php";
            }, 2000);
        }

        // Interactive Card Functions
        function showCardDetail(cardType) {
            const detailsContainer = document.getElementById('card-details');
            const allDetails = document.querySelectorAll('.detail-content');

            // Hide all detail contents
            allDetails.forEach(detail => detail.classList.remove('active'));

            // Show the clicked detail
            const targetDetail = document.getElementById(`detail-${cardType}`);
            if (targetDetail) {
                targetDetail.classList.add('active');
            }

            // Show the details container with animation
            detailsContainer.style.display = 'block';
            detailsContainer.scrollIntoView({ behavior: 'smooth', block: 'nearest' });
        }

        function hideCardDetails() {
            const detailsContainer = document.getElementById('card-details');
            detailsContainer.style.display = 'none';
        }

        // Flowchart Functions
        function showFlowStep(stepType) {
            const flowDetails = document.getElementById('flow-details');
            const allDetails = document.querySelectorAll('.flow-detail-content');
            const allSteps = document.querySelectorAll('.flow-step');

            // Remove active class from all steps
            allSteps.forEach(step => step.classList.remove('active'));

            // Hide all detail contents
            allDetails.forEach(detail => detail.classList.remove('active'));

            // Show the clicked step and its details
            const clickedStep = document.querySelector(`[onclick="showFlowStep('${stepType}')"]`);
            if (clickedStep) {
                clickedStep.classList.add('active');
            }

            const targetDetail = document.getElementById(`flow-${stepType}`);
            if (targetDetail) {
                targetDetail.classList.add('active');
            }

            // Show the details container
            flowDetails.style.display = 'block';
            flowDetails.scrollIntoView({ behavior: 'smooth', block: 'nearest' });
        }

        // Statistics Animation Function
        function animateStats() {
            const statNumbers = document.querySelectorAll('.stat-number');
            const button = document.querySelector('.animate-stats-btn');

            // Disable button during animation
            button.disabled = true;
            button.innerHTML = '<i class="fas fa-spinner fa-spin mr-2"></i>Animating...';

            statNumbers.forEach(stat => {
                const target = parseInt(stat.getAttribute('data-target'));
                const duration = 2000; // 2 seconds
                const startValue = 0;
                const startTime = performance.now();

                function updateNumber(currentTime) {
                    const elapsed = currentTime - startTime;
                    const progress = Math.min(elapsed / duration, 1);

                    // Easing function for smooth animation
                    const easeOutQuart = 1 - Math.pow(1 - progress, 4);
                    const currentValue = Math.floor(startValue + (target - startValue) * easeOutQuart);

                    stat.textContent = currentValue;

                    if (progress < 1) {
                        requestAnimationFrame(updateNumber);
                    }
                }

                requestAnimationFrame(updateNumber);
            });

            // Re-enable button after animation
            setTimeout(() => {
                button.disabled = false;
                button.innerHTML = '<i class="fas fa-redo mr-2"></i>Animate Again';
            }, 2500);
        }

        // Initialize course on page load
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
            // Hide all slides first
            document.querySelectorAll('.slide').forEach(slide => {
                slide.style.display = 'none';
                slide.classList.remove('active');
            });

            // Ensure first slide is visible
            const firstSlide = document.getElementById('slide1');
            if (firstSlide) {
                firstSlide.classList.add('active');
                firstSlide.style.display = 'flex';
            }

            // Initialize current slide
            currentSlide = 1;
            updateProgress();

            // Show author box
            const authorBox = document.getElementById('author-box');
            if (authorBox) authorBox.style.display = 'flex';

            // Ensure all content is visible
            const containers = document.querySelectorAll('.container, .content');
            containers.forEach(el => {
                el.style.visibility = 'visible';
                el.style.opacity = '1';
            });

            // Add tooltip functionality
            const interactiveCards = document.querySelectorAll('.interactive-card');
            interactiveCards.forEach(card => {
                const tooltip = card.getAttribute('data-tooltip');
                if (tooltip) {
                    card.setAttribute('title', tooltip);
                }
            });
        });
    </script>
</body>

</html>
