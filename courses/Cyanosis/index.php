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
$courseTitle = 'Emergency Cyanosis Management';
$courseSubtitle = 'Clinical Assessment & Management';
$courseId = (int) ($course_id ?? 0);
$authorName = 'AAliMD';
$courseYear = '2025';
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
            --primary: #0ea5e9;
            --secondary: #0284c7;
            --success: #22c55e;
            --warning: #f59e0b;
            --info: #06b6d4;
            --light: #fefefe;
            --dark: #0f172a;
            --accent: #38bdf8;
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
            box-shadow: 0 12px 24px rgba(14, 165, 233, 0.2);
            border-color: var(--primary);
            transform: translateY(-3px);
        }

        .icon-card i {
            font-size: 3rem;
            margin-bottom: 1rem;
            transition: color 0.3s ease, transform 0.3s ease;
        }

        .icon-card:hover i {
            color: var(--accent);
            transform: scale(1.1);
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

        .quiz-option.correct {
            border-color: #22c55e;
            background: #f0fdf4;
        }

        .quiz-option.incorrect {
            border-color: #ef4444;
            background: #fef2f2;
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
            box-shadow: 0 4px 12px rgba(14, 165, 233, 0.4);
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
            box-shadow: 0 4px 12px rgba(14, 165, 233, 0.4);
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
            box-shadow: 0 4px 12px rgba(14, 165, 233, 0.4);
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


        @keyframes pulse {

            0%,
            100% {
                transform: scale(1);
            }

            50% {
                transform: scale(1.1);
            }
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
                <h1><i class="fas fa-lungs pulse"></i> <?php echo htmlspecialchars($courseTitle); ?></h1>
                <p><?php echo htmlspecialchars($courseSubtitle); ?> | <?php echo $courseYear; ?> Edition</p>
                <p>A Critical Finding in Emergency Medicine | 2025 Update</p>
            </div>
            <div class="content">
                <h2 class="section-title">Blue is Never Normal: The Cyanotic Patient</h2>
                <p class="text-lg text-gray-600 mb-6">Cyanosis is a medical emergency representing severe hypoxemia or
                    poor tissue perfusion. In the ED, it demands immediate assessment and intervention. Time is tissue -
                    act fast, think critically, save lives.</p>
                <div class="icon-container">
                    <div class="icon-card">
                        <i class="fas fa-brain text-red-500"></i>
                        <h3 class="font-bold text-xl mb-2">Central Cyanosis</h3>
                        <p>Pulmonary/cardiac origin</p>
                        <ul class="text-sm text-gray-600 mt-2">
                            <li>• Respiratory failure</li>
                            <li>• Cardiac emergencies</li>
                            <li>• Vascular obstruction</li>
                            <li>• Severe anemia</li>
                            <li>• Methemoglobinemia</li>
                        </ul>
                    </div>
                    <div class="icon-card">
                        <i class="fas fa-hand-paper text-blue-500"></i>
                        <h3 class="font-bold text-xl mb-2">Peripheral Cyanosis</h3>
                        <p>Circulatory compromise</p>
                        <ul class="text-sm text-gray-600 mt-2">
                            <li>• Cold exposure</li>
                            <li>• Hypovolemic shock</li>
                            <li>• Vascular disease</li>
                            <li>• Raynaud's phenomenon</li>
                        </ul>
                    </div>
                    <div class="icon-card">
                        <i class="fas fa-exclamation-triangle text-purple-500"></i>
                        <h3 class="font-bold text-xl mb-2">ABCDE Approach</h3>
                        <p>Immediate stabilization</p>
                        <ul class="text-sm text-gray-600 mt-2">
                            <li>• Airway & Oxygen</li>
                            <li>• Breathing & Ventilation</li>
                            <li>• Circulation & Perfusion</li>
                            <li>• Disability & GCS</li>
                            <li>• Exposure & Exam</li>
                        </ul>
                    </div>
                </div>
                <div class="text-center mt-8">
                    <button class="btn" data-on-click="nextSlide()">Start Emergency Assessment <i
                            class="fas fa-arrow-right"></i></button>
                </div>
            </div>
        </div>
    </div>

    <!-- Slide 2: Pathophysiology -->
    <div class="slide" id="slide2">
        <div class="container">
            <div class="header">
                <h1>Pathophysiology of Cyanosis</h1>
                <p>Understanding the Blue Patient</p>
            </div>
            <div class="content">
                <h2 class="section-title">Why Patients Turn Blue</h2>
                <div class="grid grid-cols-2 gap-6">
                    <div class="bg-blue-50 p-6 rounded-lg">
                        <h3 class="font-bold text-xl mb-3 text-blue-800"><i class="fas fa-lungs mr-2"></i>Hypoxemia (Low
                            Blood Oxygen)</h3>
                        <div class="space-y-3">
                            <div class="text-center">
                                <div class="inline-block bg-white p-4 rounded-lg shadow-sm mb-2">
                                    <i class="fas fa-wind text-blue-500 text-2xl"></i>
                                    <p class="text-sm font-medium">Respiratory Failure</p>
                                    <p class="text-xs text-gray-600">↓</p>
                                </div>
                                <div class="inline-block bg-white p-4 rounded-lg shadow-sm mb-2">
                                    <i class="fas fa-heart text-red-500 text-2xl"></i>
                                    <p class="text-sm font-medium">Cardiac Output</p>
                                    <p class="text-xs text-gray-600">↓</p>
                                </div>
                                <div class="inline-block bg-white p-4 rounded-lg shadow-sm">
                                    <i class="fas fa-tint text-green-500 text-2xl"></i>
                                    <p class="text-sm font-medium">Tissue Perfusion</p>
                                </div>
                            </div>
                            <p class="text-sm text-gray-700 mt-4">Hypoxemia leads to reduced oxygen delivery through the
                                respiratory-cardiac-perfusion pathway.</p>
                        </div>
                    </div>
                    <div class="bg-red-50 p-6 rounded-lg border-l-4 border-red-500">
                        <h3 class="font-bold text-xl mb-3 text-red-800"><i class="fas fa-microscope mr-2"></i>Hemoglobin
                            & Oxygen Delivery</h3>
                        <ul class="space-y-2">
                            <li><strong>• Normal SaO2:</strong> 97% arterial oxygen saturation</li>
                            <li><strong>• Cyanosis threshold:</strong> 5g/dL deoxygenated hemoglobin</li>
                            <li><strong>• Critical anemia:</strong> Hb <5-6 g/dL overwhelms compensation</li>
                            <li><strong>• Clinical pearl:</strong> Anemic patients may not show cyanosis despite severe
                                hypoxemia</li>
                        </ul>
                    </div>
                </div>
                <div class="highlight-box mt-6">
                    <h3 class="font-bold text-lg"><i class="fas fa-lightbulb"></i> Clinical Pearl</h3>
                    <p>Cyanosis becomes clinically apparent when 4-5g/dL of hemoglobin is deoxygenated. Anemic patients
                        may not show cyanosis despite severe hypoxemia, while polycythemic patients show it with minimal
                        desaturation.</p>
                </div>
                <div class="nav-buttons">
                    <button class="btn btn-secondary" data-on-click="prevSlide()"><i class="fas fa-arrow-left"></i>
                        Previous</button>
                    <button class="btn" data-on-click="nextSlide()">Next <i class="fas fa-arrow-right"></i></button>
                </div>
            </div>
        </div>
    </div>

    <!-- Slide 3: Physical Examination -->
    <div class="slide" id="slide3">
        <div class="container">
            <div class="header">
                <h1>Physical Examination</h1>
                <p>Systematic Cyanosis Assessment</p>
            </div>
            <div class="content">
                <h2 class="section-title">Finding the Source of Cyanosis</h2>
                <div class="grid grid-cols-2 gap-6">
                    <div class="bg-red-50 p-6 rounded-lg border-l-4 border-red-500">
                        <h3 class="font-bold text-xl mb-3 text-red-800"><i class="fas fa-lungs mr-2"></i>Respiratory
                            Assessment</h3>
                        <ul class="space-y-2">
                            <li><strong>• Respiratory rate:</strong> Tachypnea (>20/min) suggests hypoxia</li>
                            <li><strong>• Work of breathing:</strong> Accessory muscle use, nasal flaring</li>
                            <li><strong>• Breath sounds:</strong> Crackles (pulmonary edema), wheezes (asthma),
                                diminished (PTX)</li>
                            <li><strong>• Chest expansion:</strong> Asymmetrical in pneumothorax</li>
                            <li><strong>• Oxygen saturation:</strong> Pulse oximetry (limitations in shock)</li>
                        </ul>
                    </div>
                    <div class="bg-blue-50 p-6 rounded-lg">
                        <h3 class="font-bold text-xl mb-3 text-blue-800"><i class="fas fa-heart mr-2"></i>Cardiovascular
                            Assessment</h3>
                        <ul class="space-y-2">
                            <li><strong>• Heart rate & rhythm:</strong> Tachycardia, arrhythmias</li>
                            <li><strong>• Blood pressure:</strong> Hypotension suggests shock</li>
                            <li><strong>• JVP:</strong> Elevated in cardiac tamponade, RV failure</li>
                            <li><strong>• Heart sounds:</strong> Muffled (tamponade), murmurs</li>
                            <li><strong>• Peripheral pulses:</strong> Weak/absent in shock</li>
                        </ul>
                    </div>
                </div>
                <div class="highlight-box mt-6">
                    <h3 class="font-bold text-lg"><i class="fas fa-stethoscope"></i> Key Physical Findings</h3>
                    <p>Look for tracheal deviation (PTX), JVD (tamponade/cardiac failure), asymmetric chest expansion,
                        and skin temperature. Central cyanosis affects tongue/mucosa, peripheral affects extremities.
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

    <!-- Slide 4: Diagnostic Workup -->
    <div class="slide" id="slide4">
        <div class="container">
            <div class="header">
                <h1>Diagnostic Workup</h1>
                <p>Targeted Testing in Cyanosis</p>
            </div>
            <div class="content">
                <h2 class="section-title">Emergency Department Investigations</h2>
                <div class="grid grid-cols-2 gap-6">
                    <div class="bg-blue-50 p-6 rounded-lg">
                        <h3 class="font-bold text-xl mb-3 text-blue-800"><i class="fas fa-vial mr-2"></i>Immediate Labs
                        </h3>
                        <ul class="space-y-2">
                            <li><strong>• ABG:</strong> pO2, pCO2, acid-base status, lactate</li>
                            <li><strong>• CBC:</strong> Anemia, infection</li>
                            <li><strong>• Troponin:</strong> Cardiac ischemia</li>
                            <li><strong>• BNP:</strong> Heart failure</li>
                            <li><strong>• Co-oximetry:</strong> Methemoglobinemia, carboxyhemoglobin</li>
                        </ul>
                    </div>
                    <div class="bg-green-50 p-6 rounded-lg">
                        <h3 class="font-bold text-xl mb-3 text-green-800"><i class="fas fa-x-ray mr-2"></i>Imaging
                            Priority</h3>
                        <ul class="space-y-2">
                            <li><strong>• CXR:</strong> Pneumonia, PTX, pulmonary edema</li>
                            <li><strong>• ECG:</strong> Arrhythmias, ischemia, tamponade</li>
                            <li><strong>• Bedside ultrasound:</strong> Cardiac tamponade, DVT</li>
                            <li><strong>• CT pulmonary angiogram:</strong> If PE suspected</li>
                            <li><strong>• Echocardiogram:</strong> Cardiac function assessment</li>
                        </ul>
                    </div>
                </div>
                <div class="highlight-box mt-6">
                    <h3 class="font-bold text-lg"><i class="fas fa-clock"></i> Timing is Critical</h3>
                    <p>Don't delay treatment for extensive testing. Start with ABCs, oxygen, and immediate diagnostics.
                        Advanced imaging should not delay life-saving interventions.</p>
                </div>
                <div class="nav-buttons">
                    <button class="btn btn-secondary" data-on-click="prevSlide()"><i class="fas fa-arrow-left"></i>
                        Previous</button>
                    <button class="btn" data-on-click="nextSlide()">Next <i class="fas fa-arrow-right"></i></button>
                </div>
            </div>
        </div>
    </div>

    <!-- Slide 5: Emergency Management -->
    <div class="slide" id="slide5">
        <div class="container">
            <div class="header">
                <h1>Emergency Management</h1>
                <p>ABCDE + Specific Interventions</p>
            </div>
            <div class="content">
                <h2 class="section-title">Stabilization Priorities</h2>
                <div class="grid grid-cols-2 gap-6">
                    <div class="bg-red-50 p-6 rounded-lg border-l-4 border-red-500">
                        <h3 class="font-bold text-xl mb-3 text-red-800"><i class="fas fa-ambulance mr-2"></i>Immediate
                            Actions</h3>
                        <ul class="space-y-2">
                            <li><strong>• High-flow oxygen:</strong> Non-rebreather mask (15 L/min)</li>
                            <li><strong>• Airway management:</strong> If unable to protect airway</li>
                            <li><strong>• IV access:</strong> Large bore for fluid/medications</li>
                            <li><strong>• Cardiac monitor:</strong> Continuous ECG monitoring</li>
                            <li><strong>• Vital signs:</strong> Frequent reassessment</li>
                        </ul>
                    </div>
                    <div class="bg-blue-50 p-6 rounded-lg">
                        <h3 class="font-bold text-xl mb-3 text-blue-800"><i class="fas fa-pills mr-2"></i>Specific
                            Treatments</h3>
                        <ul class="space-y-2">
                            <li><strong>• Oxygen therapy:</strong> High-flow oxygen, titrate to SpO2 >94%</li>
                            <li><strong>• Ventilation support:</strong> NIPPV for COPD/asthma, intubation if needed</li>
                            <li><strong>• Circulatory support:</strong> IV fluids, vasopressors, pericardiocentesis</li>
                            <li><strong>• Anticoagulation:</strong> Heparin for suspected PE</li>
                            <li><strong>• Methylene blue:</strong> For methemoglobinemia</li>
                        </ul>
                    </div>
                </div>
                <div class="highlight-box mt-6">
                    <h3 class="font-bold text-lg"><i class="fas fa-brain"></i> Remember</h3>
                    <p>Cyanosis is a sign of severe underlying pathology. Treat the cause while supporting oxygenation
                        and perfusion. Don't assume "it's just cyanosis" - investigate aggressively.</p>
                </div>
                <div class="nav-buttons">
                    <button class="btn btn-secondary" data-on-click="prevSlide()"><i class="fas fa-arrow-left"></i>
                        Previous</button>
                    <button class="btn" data-on-click="nextSlide()">Next <i class="fas fa-arrow-right"></i></button>
                </div>
            </div>
        </div>
    </div>

    <!-- Slide 6: Respiratory Failure -->
    <div class="slide" id="slide6">
        <div class="container">
            <div class="header">
                <h1>Respiratory Failure</h1>
                <p>Leading Cause of Central Cyanosis</p>
            </div>
            <div class="content">
                <h2 class="section-title">Acute Respiratory Emergencies</h2>
                <div class="grid grid-cols-2 gap-6">
                    <div class="bg-red-50 p-6 rounded-lg border-l-4 border-red-500">
                        <h3 class="font-bold text-xl mb-3 text-red-800"><i class="fas fa-lungs-virus mr-2"></i>Pneumonia
                            & ARDS</h3>
                        <ul class="space-y-2">
                            <li><strong>• Presentation:</strong> Fever, cough, dyspnea, cyanosis</li>
                            <li><strong>• CXR:</strong> Infiltrates, consolidation</li>
                            <li><strong>• ABG:</strong> Hypoxemia, respiratory alkalosis</li>
                            <li><strong>• Treatment:</strong> Antibiotics, oxygen, ventilation</li>
                            <li><strong>• Complications:</strong> Sepsis, respiratory failure</li>
                        </ul>
                    </div>
                    <div class="bg-blue-50 p-6 rounded-lg">
                        <h3 class="font-bold text-xl mb-3 text-blue-800"><i class="fas fa-wind mr-2"></i>COPD
                            Exacerbation</h3>
                        <ul class="space-y-2">
                            <li><strong>• Presentation:</strong> Increased dyspnea, cyanosis, accessory muscle use</li>
                            <li><strong>• PEF/Spirometry:</strong> Reduced FEV1</li>
                            <li><strong>• ABG:</strong> CO2 retention, hypoxemia</li>
                            <li><strong>• Treatment:</strong> Bronchodilators, steroids, NIPPV</li>
                            <li><strong>• Avoid:</strong> Excessive oxygen in CO2 retainers</li>
                        </ul>
                    </div>
                </div>
                <div class="highlight-box mt-6">
                    <h3 class="font-bold text-lg"><i class="fas fa-exclamation-triangle"></i> Emergency Airway</h3>
                    <p>In severe respiratory failure with cyanosis, intubation may be required. Use RSI with appropriate
                        sedation and paralysis. Have difficult airway equipment available.</p>
                </div>
                <div class="nav-buttons">
                    <button class="btn btn-secondary" data-on-click="prevSlide()"><i class="fas fa-arrow-left"></i>
                        Previous</button>
                    <button class="btn" data-on-click="nextSlide()">Next <i class="fas fa-arrow-right"></i></button>
                </div>
            </div>
        </div>
    </div>

    <!-- Slide 7: Cardiac Emergencies -->
    <div class="slide" id="slide7">
        <div class="container">
            <div class="header">
                <h1>Cardiac Emergencies</h1>
                <p>Cyanosis in Cardiac Failure</p>
            </div>
            <div class="content">
                <h2 class="section-title">Cardiogenic Shock & Cardiac Tamponade</h2>
                <div class="grid grid-cols-2 gap-6">
                    <div class="bg-red-50 p-6 rounded-lg border-l-4 border-red-500">
                        <h3 class="font-bold text-xl mb-3 text-red-800"><i
                                class="fas fa-heart-broken mr-2"></i>Cardiogenic Shock</h3>
                        <ul class="space-y-2">
                            <li><strong>• Presentation:</strong> Hypotension, tachycardia, cyanosis, altered mental
                                status</li>
                            <li><strong>• ECG:</strong> STEMI, arrhythmias, conduction abnormalities</li>
                            <li><strong>• Echo:</strong> Reduced ejection fraction, wall motion abnormalities</li>
                            <li><strong>• Treatment:</strong> Inotropes, vasopressors, mechanical support</li>
                            <li><strong>• Prognosis:</strong> Mortality 40-50% despite treatment</li>
                        </ul>
                    </div>
                    <div class="bg-blue-50 p-6 rounded-lg">
                        <h3 class="font-bold text-xl mb-3 text-blue-800"><i class="fas fa-compress-alt mr-2"></i>Cardiac
                            Tamponade</h3>
                        <ul class="space-y-2">
                            <li><strong>• Presentation:</strong> Hypotension, JVD, cyanosis, pulsus paradoxus</li>
                            <li><strong>• ECG:</strong> Low voltage, electrical alternans</li>
                            <li><strong>• Echo:</strong> Pericardial effusion with RV collapse</li>
                            <li><strong>• Treatment:</strong> Emergency pericardiocentesis</li>
                            <li><strong>• Causes:</strong> Malignancy, infection, trauma, idiopathic</li>
                        </ul>
                    </div>
                </div>
                <div class="highlight-box mt-6">
                    <h3 class="font-bold text-lg"><i class="fas fa-stethoscope"></i> Beck's Triad</h3>
                    <p>Classic triad of cardiac tamponade: Hypotension, JVD, and muffled heart sounds. Cyanosis may be
                        present in severe cases. Don't wait for all three signs - suspect and confirm with echo.</p>
                </div>
                <div class="nav-buttons">
                    <button class="btn btn-secondary" data-on-click="prevSlide()"><i class="fas fa-arrow-left"></i>
                        Previous</button>
                    <button class="btn" data-on-click="nextSlide()">Next <i class="fas fa-arrow-right"></i></button>
                </div>
            </div>
        </div>
    </div>

    <!-- Slide 8: Pulmonary Embolism -->
    <div class="slide" id="slide8">
        <div class="container">
            <div class="header">
                <h1>Pulmonary Embolism</h1>
                <p>Massive PE & Cyanosis</p>
            </div>
            <div class="content">
                <h2 class="section-title">The Great Masquerader</h2>
                <div class="grid grid-cols-2 gap-6">
                    <div class="bg-red-50 p-6 rounded-lg border-l-4 border-red-500">
                        <h3 class="font-bold text-xl mb-3 text-red-800"><i class="fas fa-lungs mr-2"></i>Massive PE
                            Presentation</h3>
                        <ul class="space-y-2">
                            <li><strong>• Sudden onset dyspnea:</strong> Severe respiratory distress</li>
                            <li><strong>• Cyanosis:</strong> Central cyanosis from V/Q mismatch</li>
                            <li><strong>• Hypotension:</strong> Systolic BP <90 mmHg</li>
                            <li><strong>• Tachycardia:</strong> Compensatory response</li>
                            <li><strong>• RV strain:</strong> JVD, P pulmonale on ECG</li>
                        </ul>
                    </div>
                    <div class="bg-blue-50 p-6 rounded-lg">
                        <h3 class="font-bold text-xl mb-3 text-blue-800"><i class="fas fa-syringe mr-2"></i>Management
                        </h3>
                        <ul class="space-y-2">
                            <li><strong>• Oxygen:</strong> High-flow supplementation</li>
                            <li><strong>• Anticoagulation:</strong> Heparin bolus + infusion</li>
                            <li><strong>• Thrombolytics:</strong> Alteplase if massive PE with shock</li>
                            <li><strong>• Vasopressors:</strong> Norepinephrine for hypotension</li>
                            <li><strong>• Thrombectomy:</strong> Surgical or catheter-based if available</li>
                        </ul>
                    </div>
                </div>
                <div class="highlight-box mt-6">
                    <h3 class="font-bold text-lg"><i class="fas fa-exclamation-triangle"></i> Submassive vs Massive</h3>
                    <p>Massive PE presents with shock and cyanosis. Submassive PE has RV strain but normal BP. Both
                        require anticoagulation, but massive PE may need thrombolytics or embolectomy.</p>
                </div>
                <div class="nav-buttons">
                    <button class="btn btn-secondary" data-on-click="prevSlide()"><i class="fas fa-arrow-left"></i>
                        Previous</button>
                    <button class="btn" data-on-click="nextSlide()">Next <i class="fas fa-arrow-right"></i></button>
                </div>
            </div>
        </div>
    </div>

    <!-- Slide 9: Case Study 1 -->
    <div class="slide" id="slide9">
        <div class="container">
            <div class="header">
                <h1>Case Study 1</h1>
                <p>75-year-old with COPD Exacerbation</p>
            </div>
            <div class="content">
                <h2 class="section-title">Respiratory Failure & Cyanosis</h2>
                <div class="bg-gray-50 p-6 rounded-lg mb-6">
                    <h4 class="font-bold text-gray-800 mb-3"><i class="fas fa-user mr-2"></i>Patient Presentation</h4>
                    <p class="text-gray-700">75-year-old male with severe COPD presents with increased shortness of
                        breath. He is cyanotic, using accessory muscles, and has a respiratory rate of 32/min. SpO2 is
                        78% on room air.</p>
                </div>

                <div class="grid grid-cols-2 gap-6">
                    <div class="bg-red-50 p-6 rounded-lg border-l-4 border-red-500">
                        <h3 class="font-bold text-xl mb-3 text-red-800"><i
                                class="fas fa-stethoscope mr-2"></i>Assessment</h3>
                        <ul class="space-y-2">
                            <li><strong>• Vital signs:</strong> RR 32, HR 110, BP 160/90, T 98.6°F</li>
                            <li><strong>• Cyanosis:</strong> Central (tongue, lips) and peripheral</li>
                            <li><strong>• Breath sounds:</strong> Diffuse wheezes, poor air movement</li>
                            <li><strong>• ABG:</strong> pH 7.25, pCO2 65, pO2 45</li>
                            <li><strong>• CXR:</strong> Hyperinflation, no acute infiltrates</li>
                        </ul>
                    </div>
                    <div class="bg-blue-50 p-6 rounded-lg">
                        <h3 class="font-bold text-xl mb-3 text-blue-800"><i class="fas fa-pills mr-2"></i>Treatment</h3>
                        <ul class="space-y-2">
                            <li><strong>• Oxygen:</strong> Start at 2 L/min, titrate carefully</li>
                            <li><strong>• Bronchodilators:</strong> Albuterol + ipratropium nebulizers</li>
                            <li><strong>• Steroids:</strong> Methylprednisolone 125mg IV</li>
                            <li><strong>• Antibiotics:</strong> Azithromycin + ceftriaxone (suspected infection)</li>
                            <li><strong>• NIPPV:</strong> BiPAP for respiratory support</li>
                        </ul>
                    </div>
                </div>

                <div class="highlight-box mt-6">
                    <h3 class="font-bold text-lg"><i class="fas fa-lightbulb"></i> Key Learning</h3>
                    <p>In COPD patients with CO2 retention, avoid excessive oxygen supplementation. Use controlled
                        oxygen therapy and consider NIPPV early. Cyanosis indicates severe hypoxemia requiring
                        aggressive intervention.</p>
                </div>
                <div class="nav-buttons">
                    <button class="btn btn-secondary" data-on-click="prevSlide()"><i class="fas fa-arrow-left"></i>
                        Previous</button>
                    <button class="btn" data-on-click="nextSlide()">Next <i class="fas fa-arrow-right"></i></button>
                </div>
            </div>
        </div>
    </div>

    <!-- Slide 10: Case Study 2 -->
    <div class="slide" id="slide10">
        <div class="container">
            <div class="header">
                <h1>Case Study 2</h1>
                <p>45-year-old with Cardiac Tamponade</p>
            </div>
            <div class="content">
                <h2 class="section-title">Malignant Pericardial Effusion</h2>
                <div class="bg-gray-50 p-6 rounded-lg mb-6">
                    <h4 class="font-bold text-gray-800 mb-3"><i class="fas fa-user mr-2"></i>Patient Presentation</h4>
                    <p class="text-gray-700">45-year-old female with metastatic breast cancer presents with dyspnea and
                        cyanosis. She has orthopnea and is unable to lie flat. Vital signs show tachycardia and
                        hypotension.</p>
                </div>

                <div class="grid grid-cols-2 gap-6">
                    <div class="bg-red-50 p-6 rounded-lg border-l-4 border-red-500">
                        <h3 class="font-bold text-xl mb-3 text-red-800"><i class="fas fa-heartbeat mr-2"></i>Findings
                        </h3>
                        <ul class="space-y-2">
                            <li><strong>• Vital signs:</strong> BP 80/60, HR 120, RR 28, SpO2 85%</li>
                            <li><strong>• Cyanosis:</strong> Central cyanosis, cool extremities</li>
                            <li><strong>• JVP:</strong> Markedly elevated (18 cm H2O)</li>
                            <li><strong>• Heart sounds:</strong> Muffled, pulsus paradoxus present</li>
                            <li><strong>• ECG:</strong> Low voltage, electrical alternans</li>
                        </ul>
                    </div>
                    <div class="bg-blue-50 p-6 rounded-lg">
                        <h3 class="font-bold text-xl mb-3 text-blue-800"><i class="fas fa-syringe mr-2"></i>Management
                        </h3>
                        <ul class="space-y-2">
                            <li><strong>• Bedside echo:</strong> Large pericardial effusion with RV collapse</li>
                            <li><strong>• Pericardiocentesis:</strong> Emergency drainage under echo guidance</li>
                            <li><strong>• IV fluids:</strong> Bolus for hypotension</li>
                            <li><strong>• Vasopressors:</strong> Norepinephrine if refractory hypotension</li>
                            <li><strong>• Oxygen:</strong> High-flow supplementation</li>
                        </ul>
                    </div>
                </div>

                <div class="highlight-box mt-6">
                    <h3 class="font-bold text-lg"><i class="fas fa-brain"></i> Tamponade Physiology</h3>
                    <p>Pericardial fluid accumulation compresses cardiac chambers, reducing preload and cardiac output.
                        Cyanosis occurs from poor tissue perfusion despite adequate oxygenation. Immediate
                        pericardiocentesis can be lifesaving.</p>
                </div>
                <div class="nav-buttons">
                    <button class="btn btn-secondary" data-on-click="prevSlide()"><i class="fas fa-arrow-left"></i>
                        Previous</button>
                    <button class="btn" data-on-click="nextSlide()">Next <i class="fas fa-arrow-right"></i></button>
                </div>
            </div>
        </div>
    </div>

    <!-- Slide 11: Methemoglobinemia -->
    <div class="slide" id="slide11">
        <div class="container">
            <div class="header">
                <h1>Methemoglobinemia</h1>
                <p>Acquired Cyanosis</p>
            </div>
            <div class="content">
                <h2 class="section-title">Chocolate Blood & Cyanosis</h2>
                <div class="grid grid-cols-2 gap-6">
                    <div class="bg-purple-50 p-6 rounded-lg border-l-4 border-purple-500">
                        <h3 class="font-bold text-xl mb-3 text-purple-800"><i
                                class="fas fa-tint mr-2"></i>Pathophysiology</h3>
                        <ul class="space-y-2">
                            <li><strong>• Hemoglobin oxidation:</strong> Fe2+ → Fe3+ (ferric state)</li>
                            <li><strong>• Impaired oxygen delivery:</strong> Can't bind or release O2</li>
                            <li><strong>• Cyanosis threshold:</strong> MetHb >15% shows cyanosis</li>
                            <li><strong>• Pulse oximetry:</strong> Inaccurate (reads ~85%)</li>
                            <li><strong>• Blood color:</strong> Dark brown/chocolate appearance</li>
                        </ul>
                    </div>
                    <div class="bg-red-50 p-6 rounded-lg">
                        <h3 class="font-bold text-xl mb-3 text-red-800"><i class="fas fa-pills mr-2"></i>Treatment</h3>
                        <ul class="space-y-2">
                            <li><strong>• Methylene blue:</strong> 1-2 mg/kg IV (first-line)</li>
                            <li><strong>• Stop offending agent:</strong> Dapsone, benzocaine, etc.</li>
                            <li><strong>• Supportive care:</strong> Oxygen, monitor for complications</li>
                            <li><strong>• Exchange transfusion:</strong> Severe cases (MetHb >40%)</li>
                            <li><strong>• Ascorbic acid:</strong> Alternative therapy</li>
                        </ul>
                    </div>
                </div>
                <div class="highlight-box mt-6">
                    <h3 class="font-bold text-lg"><i class="fas fa-exclamation-triangle"></i> Common Causes</h3>
                    <p>Dapsone, benzocaine (cetacaine spray), nitrates, sulfonamides, and aniline dyes. Pulse oximetry
                        is unreliable - use co-oximetry for definitive diagnosis.</p>
                </div>
                <div class="nav-buttons">
                    <button class="btn btn-secondary" data-on-click="prevSlide()"><i class="fas fa-arrow-left"></i>
                        Previous</button>
                    <button class="btn" data-on-click="nextSlide()">Next <i class="fas fa-arrow-right"></i></button>
                </div>
            </div>
        </div>
    </div>

    <!-- Slide 12: Shock States -->
    <div class="slide" id="slide12">
        <div class="container">
            <div class="header">
                <h1>Shock States & Cyanosis</h1>
                <p>Hypoperfusion Syndromes</p>
            </div>
            <div class="content">
                <h2 class="section-title">Peripheral Cyanosis in Shock</h2>
                <div class="grid grid-cols-2 gap-6">
                    <div class="bg-red-50 p-6 rounded-lg border-l-4 border-red-500">
                        <h3 class="font-bold text-xl mb-3 text-red-800"><i
                                class="fas fa-tint-slash mr-2"></i>Hypovolemic Shock</h3>
                        <ul class="space-y-2">
                            <li><strong>• Causes:</strong> Hemorrhage, dehydration, third-spacing</li>
                            <li><strong>• Cyanosis:</strong> Peripheral due to vasoconstriction</li>
                            <li><strong>• Treatment:</strong> IV fluids, control bleeding</li>
                            <li><strong>• Monitoring:</strong> Urine output, mental status</li>
                            <li><strong>• Progression:</strong> Cool, clammy skin, tachycardia</li>
                        </ul>
                    </div>
                    <div class="bg-blue-50 p-6 rounded-lg">
                        <h3 class="font-bold text-xl mb-3 text-blue-800"><i class="fas fa-viruses mr-2"></i>Septic Shock
                        </h3>
                        <ul class="space-y-2">
                            <li><strong>• Causes:</strong> Bacterial infection, overwhelming immune response</li>
                            <li><strong>• Cyanosis:</strong> Both central (ARDS) and peripheral</li>
                            <li><strong>• Treatment:</strong> Antibiotics, fluids, vasopressors</li>
                            <li><strong>• Monitoring:</strong> Lactate, ScvO2, urine output</li>
                            <li><strong>• Complications:</strong> DIC, ARDS, AKI</li>
                        </ul>
                    </div>
                </div>
                <div class="highlight-box mt-6">
                    <h3 class="font-bold text-lg"><i class="fas fa-heartbeat"></i> Distributive Shock</h3>
                    <p>In septic or anaphylactic shock, cyanosis may be less prominent initially due to vasodilation.
                        Look for other signs of shock: tachycardia, hypotension, altered mental status, oliguria.</p>
                </div>
                <div class="nav-buttons">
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
                <h1>Pediatric Cyanosis</h1>
                <p>Infant & Child Considerations</p>
            </div>
            <div class="content">
                <h2 class="section-title">Age-Specific Cyanosis Assessment</h2>
                <div class="grid grid-cols-2 gap-6">
                    <div class="bg-blue-50 p-6 rounded-lg">
                        <h3 class="font-bold text-xl mb-3 text-blue-800"><i class="fas fa-baby mr-2"></i>Infant Cyanosis
                        </h3>
                        <ul class="space-y-2">
                            <li><strong>• Normal transition:</strong> Acrocyanosis in first 24 hours</li>
                            <li><strong>• Central cyanosis:</strong> Requires immediate evaluation</li>
                            <li><strong>• "Blue baby":</strong> Congenital heart disease, respiratory distress</li>
                            <li><strong>• Apneic spells:</strong> ALTE, bradycardia, cyanosis</li>
                            <li><strong>• Hypothermia:</strong> Common cause in newborns</li>
                        </ul>
                    </div>
                    <div class="bg-green-50 p-6 rounded-lg">
                        <h3 class="font-bold text-xl mb-3 text-green-800"><i class="fas fa-child mr-2"></i>Childhood
                            Cyanosis</h3>
                        <ul class="space-y-2">
                            <li><strong>• Respiratory infections:</strong> Croup, epiglottitis, pneumonia</li>
                            <li><strong>• Foreign body aspiration:</strong> Sudden onset cyanosis</li>
                            <li><strong>• Status asthmaticus:</strong> Severe wheezing, cyanosis</li>
                            <li><strong>• Drowning/near-drowning:</strong> Submersion injury</li>
                            <li><strong>• Poisoning:</strong> Methemoglobinemia, CO poisoning</li>
                        </ul>
                    </div>
                </div>
                <div class="highlight-box mt-6">
                    <h3 class="font-bold text-lg"><i class="fas fa-stethoscope"></i> Pediatric Assessment</h3>
                    <p>Children compensate well initially but decompensate rapidly. Cyanosis in children is always
                        concerning and requires aggressive evaluation and management.</p>
                </div>
                <div class="nav-buttons">
                    <button class="btn btn-secondary" data-on-click="prevSlide()"><i class="fas fa-arrow-left"></i>
                        Previous</button>
                    <button class="btn" data-on-click="nextSlide()">Next <i class="fas fa-arrow-right"></i></button>
                </div>
            </div>
        </div>
    </div>

    <!-- Slide 14: Quality Measures -->
    <div class="slide" id="slide14">
        <div class="container">
            <div class="header">
                <h1>Quality Measures</h1>
                <p>Cyanosis Management Metrics</p>
            </div>
            <div class="content">
                <h2 class="section-title">Measuring Cyanosis Care Quality</h2>
                <div class="grid grid-cols-2 gap-6">
                    <div class="bg-blue-50 p-6 rounded-lg">
                        <h3 class="font-bold text-xl mb-3 text-blue-800"><i class="fas fa-chart-line mr-2"></i>Process
                            Measures</h3>
                        <ul class="space-y-2">
                            <li><strong>• Time to oxygen:</strong>
                                <3 minutes from triage</li>
                            <li><strong>• ABG timing:</strong> Within 15 minutes of cyanosis recognition</li>
                            <li><strong>• Imaging completion:</strong> CXR within 30 minutes</li>
                            <li><strong>• Specialist consultation:</strong> Cardiology/pulmonology within 1 hour</li>
                            <li><strong>• Reassessment:</strong> Vital signs q15min initially</li>
                        </ul>
                    </div>
                    <div class="bg-green-50 p-6 rounded-lg">
                        <h3 class="font-bold text-xl mb-3 text-green-800"><i class="fas fa-trophy mr-2"></i>Outcome
                            Measures</h3>
                        <ul class="space-y-2">
                            <li><strong>• Oxygenation improvement:</strong> SpO2 >94% within 30 minutes</li>
                            <li><strong>• Intubation rate:</strong> Appropriate for severity</li>
                            <li><strong>• ICU admission rate:</strong> Based on clinical criteria</li>
                            <li><strong>• Length of stay:</strong> Appropriate for diagnosis</li>
                            <li><strong>• Mortality:</strong> Condition-specific benchmarks</li>
                        </ul>
                    </div>
                </div>
                <div class="highlight-box mt-6">
                    <h3 class="font-bold text-lg"><i class="fas fa-balance-scale"></i> Performance Standards</h3>
                    <p>Emergency departments should have protocols for cyanosis recognition and management. Regular
                        quality reviews ensure timely intervention and optimal outcomes.</p>
                </div>
                <div class="nav-buttons">
                    <button class="btn btn-secondary" data-on-click="prevSlide()"><i class="fas fa-arrow-left"></i>
                        Previous</button>
                    <button class="btn" data-on-click="nextSlide()">Next <i class="fas fa-arrow-right"></i></button>
                </div>
            </div>
        </div>
    </div>

    <!-- Slide 15: Key Takeaways -->
    <div class="slide" id="slide15">
        <div class="container">
            <div class="header">
                <h1>Key Takeaways</h1>
                <p>Cyanosis Management Summary</p>
            </div>
            <div class="content">
                <h2 class="section-title">Emergency Cyanosis Principles</h2>
                <div class="grid grid-cols-2 gap-6">
                    <div class="bg-red-50 p-6 rounded-lg border-l-4 border-red-500">
                        <h3 class="font-bold text-xl mb-3 text-red-800"><i
                                class="fas fa-exclamation-triangle mr-2"></i>Immediate Actions</h3>
                        <ul class="space-y-2">
                            <li><strong>• ABCDE assessment:</strong> Don't delay for extensive history</li>
                            <li><strong>• Oxygen first:</strong> High-flow supplementation</li>
                            <li><strong>• Identify type:</strong> Central vs peripheral cyanosis</li>
                            <li><strong>• Treat underlying cause:</strong> While supporting oxygenation</li>
                            <li><strong>• Reassess frequently:</strong> Cyanosis can change rapidly</li>
                        </ul>
                    </div>
                    <div class="bg-blue-50 p-6 rounded-lg">
                        <h3 class="font-bold text-xl mb-3 text-blue-800"><i class="fas fa-brain mr-2"></i>Clinical
                            Pearls</h3>
                        <ul class="space-y-2">
                            <li><strong>• Blue ≠ normal:</strong> Always investigate cyanosis</li>
                            <li><strong>• Central > peripheral:</strong> More concerning etiology</li>
                            <li><strong>• Pulse ox limitations:</strong> Use ABG for definitive diagnosis</li>
                            <li><strong>• Time is tissue:</strong> Act quickly, think critically</li>
                            <li><strong>• Team approach:</strong> Multidisciplinary management</li>
                        </ul>
                    </div>
                </div>
                <div class="highlight-box mt-6">
                    <h3 class="font-bold text-lg"><i class="fas fa-graduation-cap"></i> Remember</h3>
                    <p>Cyanosis is a visible sign of severe hypoxemia or hypoperfusion. In the ED, it demands immediate
                        attention and aggressive intervention. Don't dismiss it as "normal" - investigate thoroughly and
                        treat aggressively.</p>
                </div>
                <div class="nav-buttons">
                    <button class="btn btn-secondary" data-on-click="prevSlide()"><i class="fas fa-arrow-left"></i>
                        Previous</button>
                    <button class="btn" data-on-click="nextSlide()">Next <i class="fas fa-question-circle"></i></button>
                </div>
            </div>
        </div>
    </div>

        <!-- Slide 16: Neonatal Cyanosis Deeper Dive -->
    <div class="slide" id="slide16">
        <div class="container">
            <div class="header">
                <h1>Congenital Causes</h1>
                <p>Neonatal Cyanosis</p>
            </div>
            <div class="content">
                <h2 class="section-title">The 5 T's of Cyanotic Heart Disease</h2>
                <div class="grid grid-cols-2 gap-6">
                    <div class="bg-blue-50 p-6 rounded-lg shadow-sm border-l-4 border-blue-500">
                        <ul class="space-y-3 font-medium text-blue-900">
                            <li><strong>1. Truncus Arteriosus:</strong> Single great vessel</li>
                            <li><strong>2. Transposition of Great Arteries (TGA):</strong> Most common cyanotic lesion in newborns</li>
                            <li><strong>3. Tricuspid Atresia:</strong> Absence of tricuspid valve</li>
                            <li><strong>4. Tetralogy of Fallot (TOF):</strong> Most common beyond infancy</li>
                            <li><strong>5. Total Anomalous Pulmonary Venous Return (TAPVR):</strong> Pulmonary veins fail to connect to left atrium</li>
                        </ul>
                    </div>
                    <div class="bg-red-50 p-6 rounded-lg shadow-sm">
                        <h3 class="font-bold text-red-800 mb-2">Hyperoxia Test</h3>
                        <p class="text-sm text-gray-700">Administer 100% O2 for 10 minutes.</p>
                        <ul class="mt-2 text-sm text-gray-700 space-y-1">
                            <li>• <strong>PaO2 > 150 mmHg:</strong> Likely pulmonary cause</li>
                            <li>• <strong>PaO2 < 150 mmHg:</strong> Highly suggestive of cyanotic heart disease (fixed intracardiac right-to-left shunt)</li>
                        </ul>
                    </div>
                </div>
                <div class="nav-buttons mt-8">
                    <button class="btn btn-secondary" data-on-click="prevSlide()"><i class="fas fa-arrow-left"></i> Previous</button>
                    <button class="btn" data-on-click="nextSlide()">Next <i class="fas fa-arrow-right"></i></button>
                </div>
            </div>
        </div>
    </div>

    <!-- Slide 17: Tet Spells -->
    <div class="slide" id="slide17">
        <div class="container">
            <div class="header">
                <h1>"Tet Spells"</h1>
                <p>Hypercyanotic Episodes</p>
            </div>
            <div class="content">
                <h2 class="section-title">Acute Management of Tetralogy of Fallot</h2>
                <div class="bg-gray-50 p-6 rounded-lg shadow-sm border border-gray-200 mb-6">
                    <p class="text-gray-700">Caused by transient increase in right-to-left shunting (e.g., from crying or feeding), leading to profound hypoxemia.</p>
                </div>
                <div class="grid grid-cols-2 gap-4">
                    <div class="bg-blue-50 p-4 rounded-lg">
                        <h4 class="font-bold text-blue-800 mb-2">Immediate Interventions</h4>
                        <ol class="list-decimal pl-5 space-y-2 text-sm text-gray-700">
                            <li><strong>Knee-to-chest position:</strong> Increases systemic vascular resistance (SVR), forcing blood into pulmonary circulation.</li>
                            <li><strong>100% Oxygen:</strong> Decreases pulmonary vascular resistance.</li>
                            <li><strong>Morphine/Fentanyl:</strong> Reduces distress, decreasing catecholamine-induced right ventricular outflow tract spasm.</li>
                        </ol>
                    </div>
                    <div class="bg-red-50 p-4 rounded-lg">
                        <h4 class="font-bold text-red-800 mb-2">Refractory Interventions</h4>
                        <ul class="list-disc pl-5 space-y-2 text-sm text-gray-700">
                            <li><strong>IV Fluids:</strong> Volume expansion to increase RV preload.</li>
                            <li><strong>Phenylephrine/Ketamine:</strong> Medically increases SVR.</li>
                            <li><strong>Beta-blockers (Propranolol/Esmolol):</strong> Relieves RV outflow tract obstruction.</li>
                        </ul>
                    </div>
                </div>
                <div class="nav-buttons mt-8">
                    <button class="btn btn-secondary" data-on-click="prevSlide()"><i class="fas fa-arrow-left"></i> Previous</button>
                    <button class="btn" data-on-click="nextSlide()">Next <i class="fas fa-arrow-right"></i></button>
                </div>
            </div>
        </div>
    </div>

    <!-- Slide 18: Cyanosis in Toxicology -->
    <div class="slide" id="slide18">
        <div class="container">
            <div class="header">
                <h1>Cyanosis in Tox</h1>
                <p>Poisonings Causing Discoloration</p>
            </div>
            <div class="content">
                <h2 class="section-title">Beyond Methemoglobinemia</h2>
                <p class="text-gray-700 mb-4">Several toxins can cause cyanosis or pseudo-cyanosis.</p>
                <div class="space-y-4">
                    <div class="card border-l-4 border-yellow-500">
                        <h3 class="font-bold text-yellow-700">Sulfhemoglobinemia</h3>
                        <p class="text-sm text-gray-700">Rare condition similar to methemoglobinemia but caused by hydrogen sulfide or prolonged sulfonamide/SUMATRIPTAN abuse. Blood turns greenish-black. <strong>Crucial Difference:</strong> Does NOT respond to methylene blue.</p>
                    </div>
                    <div class="card border-l-4 border-gray-500">
                        <h3 class="font-bold text-gray-700">Amiodarone Toxicity</h3>
                        <p class="text-sm text-gray-700">Prolonged amiodarone use can cause a blue-gray discoloration of sun-exposed skin due to deposition of lipofuscin. This is a cosmetic "pseudo-cyanosis" without actual hypoxemia.</p>
                    </div>
                    <div class="card border-l-4 border-red-500">
                        <h3 class="font-bold text-red-700">Carbon Monoxide (CO) Poisoning</h3>
                        <p class="text-sm text-gray-700">Classically described as causing "cherry-red" skin, but this is often a late or post-mortem finding. Patients are typically pale or mildly cyanotic in early/moderate poisoning due to tissue hypoxia.</p>
                    </div>
                </div>
                <div class="nav-buttons mt-6">
                    <button class="btn btn-secondary" data-on-click="prevSlide()"><i class="fas fa-arrow-left"></i> Previous</button>
                    <button class="btn" data-on-click="nextSlide()">Next <i class="fas fa-arrow-right"></i></button>
                </div>
            </div>
        </div>
    </div>

    <!-- Slide 19: Altitude and Environmental Context -->
    <div class="slide" id="slide19">
        <div class="container">
            <div class="header">
                <h1>Environmental Context</h1>
                <p>Altitude and Extreme Environments</p>
            </div>
            <div class="content">
                <h2 class="section-title">High Altitude Pulmonary Edema (HAPE)</h2>
                <div class="grid grid-cols-2 gap-6">
                    <div class="bg-blue-50 p-6 rounded-lg">
                        <h3 class="font-bold text-blue-800 mb-2">Presentation</h3>
                        <ul class="space-y-2 text-sm text-gray-700">
                            <li>• Occurs typically 2-4 days after rapid ascent >2,500m (8,000 ft).</li>
                            <li>• Non-cardiogenic pulmonary edema secondary to exaggerated hypoxic pulmonary vasoconstriction.</li>
                            <li>• Severe dyspnea at rest, cough (pink frothy sputum), marked central cyanosis.</li>
                        </ul>
                    </div>
                    <div class="bg-green-50 p-6 rounded-lg">
                        <h3 class="font-bold text-green-800 mb-2">Management</h3>
                        <ul class="space-y-2 text-sm text-gray-700">
                            <li>• <strong>Immediate Descent:</strong> The most critical intervention.</li>
                            <li>• <strong>Supplemental Oxygen:</strong> If available.</li>
                            <li>• <strong>Medications:</strong> Nifedipine (calcium channel blocker) or Sildenafil to lower pulmonary artery pressure.</li>
                            <li>• <strong>Hyperbaric Therapy:</strong> Portable Gamow bag if descent is delayed.</li>
                        </ul>
                    </div>
                </div>
                <div class="nav-buttons mt-8">
                    <button class="btn btn-secondary" data-on-click="prevSlide()"><i class="fas fa-arrow-left"></i> Previous</button>
                    <button class="btn" data-on-click="nextSlide()">Next <i class="fas fa-arrow-right"></i></button>
                </div>
            </div>
        </div>
    </div>

    <!-- Slide 20: Putting it all together: The Algorithm -->
    <div class="slide" id="slide20">
        <div class="container">
            <div class="header">
                <h1>Cyanosis Algorithm</h1>
                <p>A Structured Approach</p>
            </div>
            <div class="content">
                <h2 class="section-title">Emergency Flowchart</h2>
                <div class="bg-gray-100 p-6 rounded-lg border-2 border-gray-300">
                    <ol class="list-decimal pl-5 space-y-4 text-gray-800 font-medium">
                        <li><strong>Step 1: ABCs & Oxygen.</strong> Apply 100% O2 via NRB. Assess airway and breathing.</li>
                        <li><strong>Step 2: Check ABG / Co-oximetry.</strong>
                            <ul class="list-disc pl-5 font-normal text-sm mt-1 space-y-1">
                                <li>If PaO2 is low (<60 mmHg) -> True Hypoxemia (Respiratory/Cardiac)</li>
                                <li>If PaO2 is normal, but patient is cyanotic -> Think Methemoglobinemia or severe peripheral stasis</li>
                            </ul>
                        </li>
                        <li><strong>Step 3: Central vs. Peripheral?</strong>
                            <ul class="list-disc pl-5 font-normal text-sm mt-1 space-y-1">
                                <li><strong>Central (lips to tongue):</strong> Intracardiac shunt, severe pulmonary disease (PE, ARDS).</li>
                                <li><strong>Peripheral (extremities only):</strong> Shock, cold exposure, arterial occlusion.</li>
                            </ul>
                        </li>
                        <li><strong>Step 4: Treat the Reversible Causes immediately:</strong>
                            <ul class="list-disc pl-5 font-normal text-sm mt-1 space-y-1">
                                <li>Tension PTX -> Needle decompression</li>
                                <li>Cardiac Tamponade -> Pericardiocentesis</li>
                                <li>Methemoglobinemia -> Methylene Blue</li>
                            </ul>
                        </li>
                    </ol>
                </div>
                <div class="nav-buttons mt-6">
                    <button class="btn btn-secondary" data-on-click="prevSlide()"><i class="fas fa-arrow-left"></i> Previous</button>
                    <!-- This button leads to the Quiz which is now Slide 21 -->
                    <button class="btn btn-primary" data-on-click="showSlide(21)">Begin Quiz <i class="fas fa-question-circle"></i></button>
                </div>
            </div>
        </div>
    </div>

        <!-- Slide 16: Neonatal Cyanosis Deeper Dive -->
    <div class="slide" id="slide16">
        <div class="container">
            <div class="header">
                <h1>Congenital Causes</h1>
                <p>Neonatal Cyanosis</p>
            </div>
            <div class="content">
                <h2 class="section-title">The 5 T's of Cyanotic Heart Disease</h2>
                <div class="grid grid-cols-2 gap-6">
                    <div class="bg-blue-50 p-6 rounded-lg shadow-sm border-l-4 border-blue-500">
                        <ul class="space-y-3 font-medium text-blue-900">
                            <li><strong>1. Truncus Arteriosus:</strong> Single great vessel</li>
                            <li><strong>2. Transposition of Great Arteries (TGA):</strong> Most common cyanotic lesion in newborns</li>
                            <li><strong>3. Tricuspid Atresia:</strong> Absence of tricuspid valve</li>
                            <li><strong>4. Tetralogy of Fallot (TOF):</strong> Most common beyond infancy</li>
                            <li><strong>5. Total Anomalous Pulmonary Venous Return (TAPVR):</strong> Pulmonary veins fail to connect to left atrium</li>
                        </ul>
                    </div>
                    <div class="bg-red-50 p-6 rounded-lg shadow-sm">
                        <h3 class="font-bold text-red-800 mb-2">Hyperoxia Test</h3>
                        <p class="text-sm text-gray-700">Administer 100% O2 for 10 minutes.</p>
                        <ul class="mt-2 text-sm text-gray-700 space-y-1">
                            <li>• <strong>PaO2 > 150 mmHg:</strong> Likely pulmonary cause</li>
                            <li>• <strong>PaO2 < 150 mmHg:</strong> Highly suggestive of cyanotic heart disease</li>
                        </ul>
                    </div>
                </div>
                <div class="nav-buttons mt-8">
                    <button class="btn btn-secondary" data-on-click="prevSlide()"><i class="fas fa-arrow-left"></i> Previous</button>
                    <button class="btn" data-on-click="nextSlide()">Next <i class="fas fa-arrow-right"></i></button>
                </div>
            </div>
        </div>
    </div>

    <!-- Slide 17: Tet Spells -->
    <div class="slide" id="slide17">
        <div class="container">
            <div class="header">
                <h1>"Tet Spells"</h1>
                <p>Hypercyanotic Episodes</p>
            </div>
            <div class="content">
                <h2 class="section-title">Acute Management of Tetralogy of Fallot</h2>
                <div class="bg-gray-50 p-6 rounded-lg shadow-sm border border-gray-200 mb-6">
                    <p class="text-gray-700">Caused by transient increase in right-to-left shunting (e.g., from crying or feeding), leading to profound hypoxemia.</p>
                </div>
                <div class="grid grid-cols-2 gap-4">
                    <div class="bg-blue-50 p-4 rounded-lg">
                        <h4 class="font-bold text-blue-800 mb-2">Immediate Interventions</h4>
                        <ol class="list-decimal pl-5 space-y-2 text-sm text-gray-700">
                            <li><strong>Knee-to-chest position:</strong> Increases systemic vascular resistance.</li>
                            <li><strong>100% Oxygen:</strong> Decreases pulmonary vascular resistance.</li>
                            <li><strong>Morphine:</strong> Reduces distress and hyperpnea.</li>
                        </ol>
                    </div>
                    <div class="bg-red-50 p-4 rounded-lg">
                        <h4 class="font-bold text-red-800 mb-2">Refractory Interventions</h4>
                        <ul class="list-disc pl-5 space-y-2 text-sm text-gray-700">
                            <li><strong>IV Fluids:</strong> Volume expansion.</li>
                            <li><strong>Phenylephrine:</strong> Medically increases SVR.</li>
                            <li><strong>Beta-blockers:</strong> Relieves RV outflow tract obstruction.</li>
                        </ul>
                    </div>
                </div>
                <div class="nav-buttons mt-8">
                    <button class="btn btn-secondary" data-on-click="prevSlide()"><i class="fas fa-arrow-left"></i> Previous</button>
                    <button class="btn" data-on-click="nextSlide()">Next <i class="fas fa-arrow-right"></i></button>
                </div>
            </div>
        </div>
    </div>

    <!-- Slide 18: Cyanosis in Toxicology -->
    <div class="slide" id="slide18">
        <div class="container">
            <div class="header">
                <h1>Cyanosis in Tox</h1>
                <p>Poisonings Causing Discoloration</p>
            </div>
            <div class="content">
                <h2 class="section-title">Beyond Methemoglobinemia</h2>
                <p class="text-gray-700 mb-4">Several toxins can cause cyanosis or pseudo-cyanosis.</p>
                <div class="space-y-4">
                    <div class="card border-l-4 border-yellow-500">
                        <h3 class="font-bold text-yellow-700">Sulfhemoglobinemia</h3>
                        <p class="text-sm text-gray-700">Similar to methemoglobinemia. Caused by hydrogen sulfide or prolonged sulfonamide abuse. Blood turns greenish-black. <strong>Crucial Difference:</strong> Does NOT respond to methylene blue.</p>
                    </div>
                    <div class="card border-l-4 border-gray-500">
                        <h3 class="font-bold text-gray-700">Amiodarone Toxicity</h3>
                        <p class="text-sm text-gray-700">Prolonged amiodarone use can cause a blue-gray discoloration of sun-exposed skin. This is a cosmetic "pseudo-cyanosis" without actual hypoxemia.</p>
                    </div>
                </div>
                <div class="nav-buttons mt-6">
                    <button class="btn btn-secondary" data-on-click="prevSlide()"><i class="fas fa-arrow-left"></i> Previous</button>
                    <button class="btn" data-on-click="nextSlide()">Next <i class="fas fa-arrow-right"></i></button>
                </div>
            </div>
        </div>
    </div>

    <!-- Slide 19: Altitude and Environmental Context -->
    <div class="slide" id="slide19">
        <div class="container">
            <div class="header">
                <h1>Environmental Context</h1>
                <p>Altitude and Extreme Environments</p>
            </div>
            <div class="content">
                <h2 class="section-title">High Altitude Pulmonary Edema (HAPE)</h2>
                <div class="grid grid-cols-2 gap-6">
                    <div class="bg-blue-50 p-6 rounded-lg">
                        <h3 class="font-bold text-blue-800 mb-2">Presentation</h3>
                        <ul class="space-y-2 text-sm text-gray-700">
                            <li>• Occurs 2-4 days after rapid ascent >2,500m.</li>
                            <li>• Non-cardiogenic pulmonary edema.</li>
                            <li>• Severe dyspnea at rest, cough, marked central cyanosis.</li>
                        </ul>
                    </div>
                    <div class="bg-green-50 p-6 rounded-lg">
                        <h3 class="font-bold text-green-800 mb-2">Management</h3>
                        <ul class="space-y-2 text-sm text-gray-700">
                            <li>• <strong>Immediate Descent:</strong> The most critical intervention.</li>
                            <li>• <strong>Supplemental Oxygen:</strong> If available.</li>
                            <li>• <strong>Medications:</strong> Nifedipine or Sildenafil.</li>
                            <li>• <strong>Hyperbaric Therapy:</strong> Portable Gamow bag.</li>
                        </ul>
                    </div>
                </div>
                <div class="nav-buttons mt-8">
                    <button class="btn btn-secondary" data-on-click="prevSlide()"><i class="fas fa-arrow-left"></i> Previous</button>
                    <button class="btn" data-on-click="nextSlide()">Next <i class="fas fa-arrow-right"></i></button>
                </div>
            </div>
        </div>
    </div>

    <!-- Slide 20: Putting it all together: The Algorithm -->
    <div class="slide" id="slide20">
        <div class="container">
            <div class="header">
                <h1>Cyanosis Algorithm</h1>
                <p>A Structured Approach</p>
            </div>
            <div class="content">
                <h2 class="section-title">Emergency Flowchart</h2>
                <div class="bg-gray-100 p-6 rounded-lg border-2 border-gray-300">
                    <ol class="list-decimal pl-5 space-y-4 text-gray-800 font-medium">
                        <li><strong>Step 1: ABCs & Oxygen.</strong> Apply 100% O2 via NRB.</li>
                        <li><strong>Step 2: Check ABG / Co-oximetry.</strong>
                            <ul class="list-disc pl-5 font-normal text-sm mt-1 space-y-1">
                                <li>Low PaO2 -> True Hypoxemia</li>
                                <li>Normal PaO2 + Cyanosis -> Suspect Methemoglobinemia</li>
                            </ul>
                        </li>
                        <li><strong>Step 3: Central vs. Peripheral?</strong>
                            <ul class="list-disc pl-5 font-normal text-sm mt-1 space-y-1">
                                <li><strong>Central:</strong> Intracardiac shunt, severe pulmonary disease.</li>
                                <li><strong>Peripheral:</strong> Shock, cold exposure.</li>
                            </ul>
                        </li>
                        <li><strong>Step 4: Treat Reversible Causes:</strong>
                            <ul class="list-disc pl-5 font-normal text-sm mt-1 space-y-1">
                                <li>Tension PTX -> Decompression</li>
                                <li>Tamponade -> Pericardiocentesis</li>
                                <li>Methemoglobinemia -> Methylene Blue</li>
                            </ul>
                        </li>
                    </ol>
                </div>
                <div class="nav-buttons mt-6">
                    <button class="btn btn-secondary" data-on-click="prevSlide()"><i class="fas fa-arrow-left"></i> Previous</button>
                    <!-- This button leads to the Quiz which is now Slide 21 -->
                    <button class="btn" data-on-click="nextSlide()">Next <i class="fas fa-arrow-right"></i></button>
                </div>
            </div>
        </div>
    </div>

    <!-- Slide 21: MCQ 1 -->
    <div class="slide" id="slide21">
        <div class="container">
            <div class="header">
                <h1>Quiz Question 1</h1>
                <p>Test Your Knowledge</p>
            </div>
            <div class="content">
                <h2 class="section-title">A patient presents with acute onset dyspnea and central cyanosis. What is the
                    most likely cause?</h2>
                <div class="space-y-3 mt-6">
                    <div class="quiz-option" data-on-click="selectQuizAnswer(this, 0, 1)">
                        <span class="font-bold mr-3">A.</span> Peripheral vascular disease
                    </div>
                    <div class="quiz-option" data-on-click="selectQuizAnswer(this, 1, 1)">
                        <span class="font-bold mr-3">B.</span> Hypovolemic shock
                    </div>
                    <div class="quiz-option" data-on-click="selectQuizAnswer(this, 2, 1)">
                        <span class="font-bold mr-3">C.</span> Pulmonary embolism
                    </div>
                    <div class="quiz-option" data-on-click="selectQuizAnswer(this, 3, 1)">
                        <span class="font-bold mr-3">D.</span> Cold exposure
                    </div>
                </div>
                <div id="quizExplanation1" class="quiz-explanation mt-6" style="display: none;">
                    <h4>Correct! Pulmonary embolism</h4>
                    <p>Correct. Central cyanosis with acute dyspnea is concerning for pulmonary embolism, especially if
                        associated with tachycardia, hypotension, or pleuritic chest pain. This requires immediate
                        evaluation and anticoagulation.</p>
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

    <!-- Slide 22: MCQ 2 -->
    <div class="slide" id="slide22">
        <div class="container">
            <div class="header">
                <h1>Quiz Question 2</h1>
                <p>Test Your Knowledge</p>
            </div>
            <div class="content">
                <h2 class="section-title">Which finding is most specific for cardiac tamponade in a cyanotic patient?
                </h2>
                <div class="space-y-3 mt-6">
                    <div class="quiz-option" data-on-click="selectQuizAnswer(this, 0, 2)">
                        <span class="font-bold mr-3">A.</span> Hypotension
                    </div>
                    <div class="quiz-option" data-on-click="selectQuizAnswer(this, 1, 2)">
                        <span class="font-bold mr-3">B.</span> Elevated JVP
                    </div>
                    <div class="quiz-option" data-on-click="selectQuizAnswer(this, 2, 2)">
                        <span class="font-bold mr-3">C.</span> Muffled heart sounds
                    </div>
                    <div class="quiz-option" data-on-click="selectQuizAnswer(this, 3, 2)">
                        <span class="font-bold mr-3">D.</span> Pulsus paradoxus >10 mmHg
                    </div>
                </div>
                <div id="quizExplanation2" class="quiz-explanation mt-6" style="display: none;">
                    <h4>Correct! Pulsus paradoxus >10 mmHg</h4>
                    <p>Correct. Pulsus paradoxus (inspiratory drop in systolic BP >10 mmHg) is highly specific for
                        cardiac tamponade. While Beck's triad (hypotension, JVD, muffled heart sounds) is classic,
                        pulsus paradoxus is the most reliable physical finding.</p>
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

    <!-- Slide 23: MCQ 3 -->
    <div class="slide" id="slide23">
        <div class="container">
            <div class="header">
                <h1>Quiz Question 3</h1>
                <p>Test Your Knowledge</p>
            </div>
            <div class="content">
                <h2 class="section-title">A cyanotic patient has chocolate-brown blood on ABG. What is the most likely
                    diagnosis?</h2>
                <div class="space-y-3 mt-6">
                    <div class="quiz-option" data-on-click="selectQuizAnswer(this, 0, 3)">
                        <span class="font-bold mr-3">A.</span> Carbon monoxide poisoning
                    </div>
                    <div class="quiz-option" data-on-click="selectQuizAnswer(this, 1, 3)">
                        <span class="font-bold mr-3">B.</span> Methemoglobinemia
                    </div>
                    <div class="quiz-option" data-on-click="selectQuizAnswer(this, 2, 3)">
                        <span class="font-bold mr-3">C.</span> Severe anemia
                    </div>
                    <div class="quiz-option" data-on-click="selectQuizAnswer(this, 3, 3)">
                        <span class="font-bold mr-3">D.</span> Polycythemia vera
                    </div>
                </div>
                <div id="quizExplanation3" class="quiz-explanation mt-6" style="display: none;">
                    <h4>Correct! Methemoglobinemia</h4>
                    <p>Correct. Chocolate-brown or burgundy-colored blood is characteristic of methemoglobinemia, where
                        hemoglobin is oxidized to the ferric (Fe3+) state. This impairs oxygen delivery and causes
                        cyanosis despite adequate oxygenation.</p>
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

    <!-- Slide 24: MCQ 4 -->
    <div class="slide" id="slide24">
        <div class="container">
            <div class="header">
                <h1>Quiz Question 4</h1>
                <p>Test Your Knowledge</p>
            </div>
            <div class="content">
                <h2 class="section-title">What is the most appropriate initial oxygen delivery for a cyanotic patient?
                </h2>
                <div class="space-y-3 mt-6">
                    <div class="quiz-option" data-on-click="selectQuizAnswer(this, 0, 4)">
                        <span class="font-bold mr-3">A.</span> Nasal cannula at 2 L/min
                    </div>
                    <div class="quiz-option" data-on-click="selectQuizAnswer(this, 1, 4)">
                        <span class="font-bold mr-3">B.</span> Non-rebreather mask at 15 L/min
                    </div>
                    <div class="quiz-option" data-on-click="selectQuizAnswer(this, 2, 4)">
                        <span class="font-bold mr-3">C.</span> Venturi mask at 50% FiO2
                    </div>
                    <div class="quiz-option" data-on-click="selectQuizAnswer(this, 3, 4)">
                        <span class="font-bold mr-3">D.</span> Room air only
                    </div>
                </div>
                <div id="quizExplanation4" class="quiz-explanation mt-6" style="display: none;">
                    <h4>Correct! Non-rebreather mask at 15 L/min</h4>
                    <p>Correct. For cyanotic patients with suspected severe hypoxemia, start with high-flow oxygen via
                        non-rebreather mask (up to 15 L/min) to deliver near 100% FiO2. Titrate based on response and
                        ABG results.</p>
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

    <!-- Slide 25: MCQ 5 -->
    <div class="slide" id="slide25">
        <div class="container">
            <div class="header">
                <h1>Quiz Question 5</h1>
                <p>Test Your Knowledge</p>
            </div>
            <div class="content">
                <h2 class="section-title">Central cyanosis affects which body parts?</h2>
                <div class="space-y-3 mt-6">
                    <div class="quiz-option" data-on-click="selectQuizAnswer(this, 0, 5)">
                        <span class="font-bold mr-3">A.</span> Only the extremities
                    </div>
                    <div class="quiz-option" data-on-click="selectQuizAnswer(this, 1, 5)">
                        <span class="font-bold mr-3">B.</span> Tongue, lips, and mucous membranes
                    </div>
                    <div class="quiz-option" data-on-click="selectQuizAnswer(this, 2, 5)">
                        <span class="font-bold mr-3">C.</span> Only the nail beds
                    </div>
                    <div class="quiz-option" data-on-click="selectQuizAnswer(this, 3, 5)">
                        <span class="font-bold mr-3">D.</span> Only the trunk
                    </div>
                </div>
                <div id="quizExplanation5" class="quiz-explanation mt-6" style="display: none;">
                    <h4>Correct! Tongue, lips, and mucous membranes</h4>
                    <p>Correct. Central cyanosis affects well-perfused areas like the tongue, lips, and mucous
                        membranes, indicating severe hypoxemia or pulmonary/cardiac disease. Peripheral cyanosis affects
                        poorly perfused areas like the extremities.</p>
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

    <!-- Slide 26: References & Completion -->
    <!-- Slide 26: Completion -->
    <div class="slide" id="slide26">
        <div class="container">
            <div class="header">
                <h1>Course Completed!</h1>
                <p>Evaluation of Cyanosis - References & Final Assessment</p>
            </div>
            <div class="content">
                <h2 class="section-title">Key Guidelines and Studies</h2>
                <div class="grid grid-cols-2 gap-6 mb-8">
                    <div class="bg-blue-50 p-4 rounded-lg">
                        <h4 class="font-bold text-blue-800">AHA & ACC Guidelines</h4>
                        <ul class="space-y-1 text-sm">
                            <li>• Congenital Heart Disease Screening</li>
                            <li>• Pulse Oximetry Screening (CCHD)</li>
                            <li>• Management of Tetralogy of Fallot</li>
                        </ul>
                    </div>
                    <div class="bg-green-50 p-4 rounded-lg">
                        <h4 class="font-bold text-green-800">BTS/ATS Guidelines</h4>
                        <ul class="space-y-1 text-sm">
                            <li>• Oxygen therapy in acute illness</li>
                            <li>• Evaluation of Hypoxemia</li>
                            <li>• Methemoglobinemia Management</li>
                        </ul>
                    </div>
                </div>

                <div class="text-center">
                    <div class="bg-green-50 p-8 rounded-lg mb-6">
                        <i class="fas fa-trophy text-6xl text-green-600 mb-4"></i>
                        <h2 class="text-2xl font-bold text-green-800 mb-2">Congratulations!</h2>
                        <p class="text-lg text-green-700">You have successfully completed the Evaluation of Cyanosis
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
        const totalSlides = 25;
        let currentQuestion = 0;

        const questions = [
            {
                question: "What is the primary goal of this cyanosis course?",
                options: ["To provide comprehensive medical education", "To test your knowledge", "To complete the curriculum", "To earn certification"],
                correct: 0,
                explanation: "Correct. This course is designed to provide comprehensive education on cyanosis for medical professionals."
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

        function selectQuizAnswer(element, selectedIndex, questionNumber) {
            // Correct answers for questions 1-5 (0-indexed: C, D, B, B, B)
            const correctAnswers = [2, 3, 1, 1, 1];
            const correctIndex = correctAnswers[questionNumber - 1];

            console.log('MCQ clicked:', { selectedIndex, correctIndex, questionNumber });

            const options = element.parentElement.querySelectorAll('.quiz-option');
            const explanationDiv = document.getElementById(`quizExplanation${questionNumber}`);
            const nextBtn = document.getElementById(`nextBtn${questionNumber}`);
            const isCorrect = selectedIndex === correctIndex;

            // Add selected class and disable all options
            element.classList.add('selected');
            options.forEach(opt => {
                opt.classList.add('disabled');
                opt.onclick = null;
            });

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


        function showCopyrightInfo() {
            alert('© 2025 Emergency Medicine Education Platform\n\nAll content is for educational purposes only and is not intended as medical advice.\n\nCreated by AAliMD 🇸🇦\n\nReferences and guidelines cited are current as of 2025.');
        }

        // Initialize course on page load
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