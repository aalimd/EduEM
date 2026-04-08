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
$courseTitle = 'Emergency Altered Mental Status';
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
            background: var(--slide-bg);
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
            box-shadow: 0 4px 15px rgba(99, 102, 241, 0.4);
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
        }

        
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
            --course-id: <?php echo (int) ($course_id ?? 0); ?>;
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
            --course-id: <?php echo (int) ($course_id ?? 0); ?>;
        }
        
        /* Dark Mode Specific Styles */
        .dark-mode .card, 
        .dark-mode .icon-card {
            box-shadow: 0 10px 15px -3px rgba(0, 0, 0, 0.5);
            border-color: var(--card-border);
        }

        .dark-mode .header {
            background: linear-gradient(135deg, #1e3a8a 0%, #0e7490 50%, #5b21b6 100%);
        }

        .dark-mode .section-title {
            color: var(--primary);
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

        .theme-toggle-btn:hover {
            transform: rotate(15deg) scale(1.1);
        }


        html {
            scroll-behavior: smooth;
        }

        body {
            font-family: 'Inter', sans-serif;
            background-color: var(--text-main);
            color: var(--dark);
            -webkit-font-smoothing: antialiased;
            -moz-osx-font-smoothing: grayscale;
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
            background: var(--card-bg);
            border-radius: 16px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
            overflow: hidden;
            border: 1px solid var(--card-border);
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
            background: var(--card-bg);
            border-radius: 12px;
            padding: 1.5rem;
            text-align: center;
            transition: transform 0.3s ease, box-shadow 0.3s ease, border-color 0.3s ease;
            cursor: pointer;
            border: 1px solid var(--card-border);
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
            cursor: pointer;
            z-index: 1002;
            border: 2px solid rgba(255, 255, 255, 0.3);
            transition: all 0.3s ease;
        }

        .copyright-btn:hover {
            background: var(--secondary);
            transform: scale(1.1);
            box-shadow: 0 4px 12px rgba(99, 102, 241, 0.4);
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
            cursor: pointer;
            z-index: 1002;
            border: 2px solid rgba(255, 255, 255, 0.3);
            transition: all 0.3s ease;
        }

        .forum-btn:hover {
            background: var(--secondary);
            transform: scale(1.1);
            box-shadow: 0 4px 12px rgba(99, 102, 241, 0.4);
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
    </style>
    <link rel="stylesheet" href="../../css/style.css">
    <link rel="stylesheet" href="../../css/course_style.css">

    <script nonce="<?php echo $cspNonce; ?>" src="../../assets/course_event_runtime.js?v=2" defer></script>
</head>

<body data-on-contextmenu="return false;">
    <script nonce="<?php echo $cspNonce; ?>">
        const CURRENT_COURSE_ID = <?php echo $courseId; ?>;
        // Instant theme application
        (function() {
            const savedTheme = localStorage.getItem('theme');
            if (savedTheme === 'dark') {
                document.documentElement.classList.add('dark-mode');
            }
        })();
    </script>
    <div class="progress-bar">
        <div class="progress-fill"></div>
    </div>

    <!-- Slide 1: Title Slide -->
    
    <!-- Theme Toggle -->

    <div class="slide active" id="slide1">
        <div class="container">
            <div class="header">
                <h1><i class="fas fa-brain pulse"></i> <?php echo htmlspecialchars($courseTitle); ?></h1>
                <p><?php echo htmlspecialchars($courseSubtitle); ?> | <?php echo $courseYear; ?> Edition</p>
                <p>Depressed Consciousness & Coma | 2026 Update</p>
            </div>
            <div class="content">
                <h2 class="section-title">Mind Over Matter: The Unresponsive Patient</h2>
                <p class="text-lg text-gray-600 mb-6">Altered mental status affects 10-20% of ED patients and represents
                    a medical emergency requiring rapid, systematic evaluation. "ABCDE" assessment is critical - altered
                    mental status can kill quickly if life-threatening causes are missed.</p>
                <div class="icon-container">
                    <div class="icon-card">
                        <i class="fas fa-brain text-red-500"></i>
                        <h3 class="font-bold text-xl mb-2">AEIOU TIPS</h3>
                        <p>Life-threatening causes</p>
                        <ul class="text-sm text-gray-600 mt-2">
                            <li>• Alcohol, Epilepsy</li>
                            <li>• Insulin, Intoxication</li>
                            <li>• Oxygen, Overdose</li>
                            <li>• Uremia, Underdose</li>
                            <li>• Trauma, Temperature</li>
                            <li>• Infection, Insulin</li>
                            <li>• Psychiatric, Poisoning</li>
                            <li>• Stroke, Shock</li>
                        </ul>
                    </div>
                    <div class="icon-card">
                        <i class="fas fa-stethoscope text-blue-500"></i>
                        <h3 class="font-bold text-xl mb-2">GCS Assessment</h3>
                        <p>15 = alert, &lt;8=coma</p>
                                <ul class="text-sm text-gray-600 mt-2">
                                    <li>• Eyes (1-4 points)</li>
                                    <li>• Verbal (1-5 points)</li>
                                    <li>• Motor (1-6 points)</li>
                                    <li>• Total score 3-15</li>
                                </ul>
                    </div>
                    <div class="icon-card">
                        <i class="fas fa-clock text-purple-500"></i>
                        <h3 class="font-bold text-xl mb-2">Time Critical</h3>
                        <p>Minutes matter</p>
                        <ul class="text-sm text-gray-600 mt-2">
                            <li>• ABCs first (5 min)</li>
                            <li>• Glucose check (5 min)</li>
                            <li>• Naloxone trial (2 min)</li>
                            <li>• CT brain if indicated</li>
                        </ul>
                    </div>
                </div>
                <div class="text-center mt-8">
                    <button class="btn" data-on-click="nextSlide()">Start AMS Assessment <i
                            class="fas fa-arrow-right"></i></button>
                </div>
            </div>
        </div>
    </div>

    <!-- Slide 2: Pathophysiology -->
    <div class="slide" id="slide2">
        <div class="container">
            <div class="header">
                <h1>Pathophysiology of AMS</h1>
                <p>Why Patients Lose Consciousness</p>
            </div>
            <div class="content">
                <h2 class="section-title">Brain Function & Consciousness</h2>
                <div class="grid grid-cols-2 gap-6">
                    <div class="bg-blue-50 p-6 rounded-lg">
                        <h3 class="font-bold text-xl mb-3 text-blue-800"><i class="fas fa-brain mr-2"></i>Cerebral
                            Function</h3>
                        <ul class="space-y-2">
                            <li><strong>• Consciousness:</strong> Arousal + awareness of self/environment</li>
                            <li><strong>• Arousal (RAS):</strong> Reticular activating system in brainstem</li>
                            <li><strong>• Awareness (cortex):</strong> Cerebral hemispheres processing information</li>
                            <li><strong>• Disruption:</strong> Can occur at any level of the neuraxis</li>
                            <li><strong>• Coma:</strong> Eyes closed, no response to pain (GCS &lt;8)</li>
                        </ul>
                    </div>
                    <div class="bg-red-50 p-6 rounded-lg border-l-4 border-red-500">
                        <h3 class="font-bold text-xl mb-3 text-red-800"><i class="fas fa-cogs mr-2"></i>Mechanisms of
                            AMS</h3>
                        <div class="text-center mb-4">
                            <div class="inline-block bg-white p-3 rounded-lg shadow-sm mb-2">
                                <i class="fas fa-brain text-red-500 text-xl"></i>
                                <p class="text-xs font-medium">Structural</p>
                                <p class="text-xs text-gray-600">Brain injury</p>
                            </div>
                            <div class="inline-block bg-white p-3 rounded-lg shadow-sm mb-2 mx-2">
                                <i class="fas fa-flask text-blue-500 text-xl"></i>
                                <p class="text-xs font-medium">Metabolic</p>
                                <p class="text-xs text-gray-600">Toxin/electrolyte</p>
                            </div>
                            <div class="inline-block bg-white p-3 rounded-lg shadow-sm">
                                <i class="fas fa-lungs text-green-500 text-xl"></i>
                                <p class="text-xs font-medium">Hypoxia</p>
                                <p class="text-xs text-gray-600">Respiratory failure</p>
                            </div>
                        </div>
                        <p class="text-sm text-gray-700">AMS results from disruption of normal brain function through
                            structural, metabolic, or hypoxic mechanisms.</p>
                    </div>
                </div>
                <div class="highlight-box mt-6">
                    <h3 class="font-bold text-lg"><i class="fas fa-lightbulb"></i> Clinical Pearl</h3>
                    <p>The key to AMS is systematic evaluation. Don't assume "it's just alcohol" - always rule out
                        life-threatening causes first. The brain consumes 20% of total body oxygen despite being only 2%
                        of body weight.</p>
                </div>
                <div class="nav-buttons">
                    <button class="btn btn-secondary" data-on-click="prevSlide()"><i class="fas fa-arrow-left"></i>
                        Previous</button>
                    <button class="btn" data-on-click="nextSlide()">Next <i class="fas fa-arrow-right"></i></button>
                </div>
            </div>
        </div>
    </div>

    <!-- Slide 3: Emergency Assessment -->
    <div class="slide" id="slide3">
        <div class="container">
            <div class="header">
                <h1>Emergency Assessment</h1>
                <p>ABCDE + Vital Signs + GCS</p>
            </div>
            <div class="content">
                <h2 class="section-title">Initial Evaluation: Minutes Matter</h2>
                <div class="grid grid-cols-2 gap-6">
                    <div class="bg-red-50 p-6 rounded-lg border-l-4 border-red-500">
                        <h3 class="font-bold text-xl mb-3 text-red-800"><i class="fas fa-ambulance mr-2"></i>ABCDE
                            Assessment</h3>
                        <ul class="space-y-2">
                            <li><strong>• Airway:</strong> Patent? Protect if needed</li>
                            <li><strong>• Breathing:</strong> Rate, pattern, oxygen saturation</li>
                            <li><strong>• Circulation:</strong> Pulse, BP, perfusion</li>
                            <li><strong>• Disability:</strong> GCS, pupil response, focal signs</li>
                            <li><strong>• Exposure:</strong> Full exam, temperature, skin</li>
                        </ul>
                    </div>
                    <div class="bg-blue-50 p-6 rounded-lg">
                        <h3 class="font-bold text-xl mb-3 text-blue-800"><i
                                class="fas fa-stethoscope mr-2"></i>Immediate Diagnostics</h3>
                        <ul class="space-y-2">
                            <li><strong>• Fingerstick glucose:</strong>
                                &lt;60 seconds from arrival</li>
                            <li><strong>• Pulse oximetry:</strong> Hypoxia common cause</li>
                            <li><strong>• ECG:</strong> Arrhythmias, ischemia</li>
                            <li><strong>• Temperature:</strong> Hypothermia/hyperthermia</li>
                            <li><strong>• Pupil exam:</strong> Asymmetry suggests structural lesion</li>
                        </ul>
                    </div>
                </div>
                <div class="highlight-box mt-6">
                    <h3 class="font-bold text-lg"><i class="fas fa-clock"></i> Golden Hour Actions</h3>
                    <p>Complete ABCDE assessment within 5 minutes. Check glucose within 60 seconds. Naloxone trial
                        (0.4mg IV) if opioid overdose suspected. Don't delay CT brain if focal signs present.</p>
                </div>
                <div class="nav-buttons">
                    <button class="btn btn-secondary" data-on-click="prevSlide()"><i class="fas fa-arrow-left"></i>
                        Previous</button>
                    <button class="btn" data-on-click="nextSlide()">Next <i class="fas fa-arrow-right"></i></button>
                </div>
            </div>
        </div>
    </div>

    <!-- Slide 4: AEIOU TIPS Mnemonic -->
    <div class="slide" id="slide4">
        <div class="container">
            <div class="header">
                <h1>AEIOU TIPS Mnemonic</h1>
                <p>Life-Threatening Causes of AMS</p>
            </div>
            <div class="content">
                <h2 class="section-title">Don't Miss These: Always Rule Out First</h2>
                <div class="grid grid-cols-2 gap-6">
                    <div class="bg-red-50 p-6 rounded-lg border-l-4 border-red-500">
                        <h3 class="font-bold text-xl mb-3 text-red-800"><i
                                class="fas fa-exclamation-triangle mr-2"></i>AEIOU TIPS</h3>
                        <div class="grid grid-cols-2 gap-3">
                            <div class="bg-white p-3 rounded-lg text-center">
                                <div class="text-red-500 font-bold text-lg">A</div>
                                <div class="text-sm font-medium">Alcohol</div>
                                <div class="text-xs text-gray-600 mt-1">Withdrawal/severe intoxication</div>
                            </div>
                            <div class="bg-white p-3 rounded-lg text-center">
                                <div class="text-red-500 font-bold text-lg">E</div>
                                <div class="text-sm font-medium">Epilepsy</div>
                                <div class="text-xs text-gray-600 mt-1">Post-ictal state</div>
                            </div>
                            <div class="bg-white p-3 rounded-lg text-center">
                                <div class="text-red-500 font-bold text-lg">I</div>
                                <div class="text-sm font-medium">Insulin</div>
                                <div class="text-xs text-gray-600 mt-1">Hypoglycemia</div>
                            </div>
                            <div class="bg-white p-3 rounded-lg text-center">
                                <div class="text-red-500 font-bold text-lg">O</div>
                                <div class="text-sm font-medium">Oxygen</div>
                                <div class="text-xs text-gray-600 mt-1">Hypoxia/hypercarbia</div>
                            </div>
                            <div class="bg-white p-3 rounded-lg text-center">
                                <div class="text-red-500 font-bold text-lg">U</div>
                                <div class="text-sm font-medium">Uremia</div>
                                <div class="text-xs text-gray-600 mt-1">Renal failure</div>
                            </div>
                            <div class="bg-white p-3 rounded-lg text-center">
                                <div class="text-red-500 font-bold text-lg">T</div>
                                <div class="text-sm font-medium">Trauma</div>
                                <div class="text-xs text-gray-600 mt-1">TBI, epidural hematoma</div>
                            </div>
                            <div class="bg-white p-3 rounded-lg text-center">
                                <div class="text-red-500 font-bold text-lg">I</div>
                                <div class="text-sm font-medium">Infection</div>
                                <div class="text-xs text-gray-600 mt-1">Meningitis, sepsis</div>
                            </div>
                            <div class="bg-white p-3 rounded-lg text-center">
                                <div class="text-red-500 font-bold text-lg">P</div>
                                <div class="text-sm font-medium">Poisoning</div>
                                <div class="text-xs text-gray-600 mt-1">Overdose, toxins</div>
                            </div>
                            <div class="bg-white p-3 rounded-lg text-center">
                                <div class="text-red-500 font-bold text-lg">S</div>
                                <div class="text-sm font-medium">Shock</div>
                                <div class="text-xs text-gray-600 mt-1">Cardiogenic, hypovolemic</div>
                            </div>
                        </div>
                    </div>
                    <div class="bg-blue-50 p-6 rounded-lg">
                        <h3 class="font-bold text-xl mb-3 text-blue-800"><i class="fas fa-brain mr-2"></i>Clinical
                            Application</h3>
                        <ul class="space-y-2">
                            <li><strong>• Hypoglycemia:</strong> Most common & easily reversible</li>
                            <li><strong>• Hypoxia:</strong> Check pulse ox, consider ABG</li>
                            <li><strong>• Opioid overdose:</strong> Titrate naloxone to restore adequate ventilation</li>
                            <li><strong>• Meningitis:</strong> Fever + AMS = think CNS infection, give empiric therapy
                                early, and obtain LP when safe</li>
                            <li><strong>• Stroke:</strong> Focal deficits + AMS</li>
                        </ul>
                        <div class="mt-4 p-3 bg-white rounded-lg">
                            <p class="text-sm text-gray-700"><strong>Remember:</strong> AEIOU TIPS covers the "can't
                                miss" diagnoses. Always rule these out before considering less urgent causes.</p>
                        </div>
                    </div>
                </div>
                <div class="nav-buttons">
                    <button class="btn btn-secondary" data-on-click="prevSlide()"><i class="fas fa-arrow-left"></i>
                        Previous</button>
                    <button class="btn" data-on-click="nextSlide()">Next <i class="fas fa-arrow-right"></i></button>
                </div>
            </div>
        </div>
    </div>

    <!-- Slide 5: Toxicological Causes -->
    <div class="slide" id="slide5">
        <div class="container">
            <div class="header">
                <h1>Toxicological Emergencies</h1>
                <p>Common Drug-Induced AMS</p>
            </div>
            <div class="content">
                <h2 class="section-title">Medications & Toxins Causing AMS</h2>
                <div class="grid grid-cols-2 gap-6">
                    <div class="bg-purple-50 p-6 rounded-lg border-l-4 border-purple-500">
                        <h3 class="font-bold text-xl mb-3 text-purple-800"><i class="fas fa-pills mr-2"></i>Opioids &
                            Sedatives</h3>
                        <ul class="space-y-2">
                            <li><strong>• Opioids:</strong> Heroin, fentanyl, oxycodone - pinpoint pupils</li>
                            <li><strong>• Benzodiazepines:</strong> Xanax, Ativan - flumazenil rarely used</li>
                            <li><strong>• Anticholinergics:</strong> Atropine, TCAs, antihistamines</li>
                            <li><strong>• Treatment:</strong> Titrated naloxone plus supportive ventilation and monitoring</li>
                            <li><strong>• Complication:</strong> Pulmonary edema post-naloxone</li>
                        </ul>
                    </div>
                    <div class="bg-red-50 p-6 rounded-lg">
                        <h3 class="font-bold text-xl mb-3 text-red-800"><i
                                class="fas fa-flask mr-2"></i>Sympathomimetics</h3>
                        <ul class="space-y-2">
                            <li><strong>• Cocaine:</strong> Agitation, seizures, hyperthermia</li>
                            <li><strong>• Amphetamines:</strong> Methamphetamine, MDMA</li>
                            <li><strong>• Bath salts:</strong> Synthetic cathinones</li>
                            <li><strong>• Treatment:</strong> Benzodiazepines, cooling, supportive</li>
                            <li><strong>• Complication:</strong> Rhabdomyolysis, DIC</li>
                        </ul>
                    </div>
                </div>
                <div class="highlight-box mt-6">
                    <h3 class="font-bold text-lg"><i class="fas fa-syringe"></i> Antidote Administration</h3>
                    <p>Naloxone 0.4-2mg IV for suspected opioid overdose. Flumazenil is rarely used due to risk of
                        seizures in benzodiazepine-dependent patients. Consider tox screen but don't delay treatment.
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

    <!-- Slide 6: Metabolic Disorders -->
    <div class="slide" id="slide6">
        <div class="container">
            <div class="header">
                <h1>Metabolic Disorders</h1>
                <p>Endocrine & Electrolyte Emergencies</p>
            </div>
            <div class="content">
                <h2 class="section-title">Metabolic Causes of AMS</h2>
                <div class="grid grid-cols-2 gap-6">
                    <div class="bg-blue-50 p-6 rounded-lg">
                        <h3 class="font-bold text-xl mb-3 text-blue-800"><i
                                class="fas fa-balance-scale mr-2"></i>Electrolyte Abnormalities</h3>
                        <ul class="space-y-2">
                            <li><strong>• Hyponatremia:</strong>
                                &lt;125 mEq/L - seizures, coma</li>
                            <li><strong>• Hypernatremia:</strong> >150 mEq/L - confusion, coma</li>
                            <li><strong>• Hypocalcemia:</strong>
                                &lt;7.5 mg/dL - tetany, seizures</li>
                            <li><strong>• Hypercalcemia:</strong> >12 mg/dL - lethargy, coma</li>
                            <li><strong>• Treatment:</strong> Correct underlying cause slowly</li>
                        </ul>
                    </div>
                    <div class="bg-green-50 p-6 rounded-lg">
                        <h3 class="font-bold text-xl mb-3 text-green-800"><i
                                class="fas fa-thermometer-half mr-2"></i>Endocrine Emergencies</h3>
                        <ul class="space-y-2">
                            <li><strong>• Hypoglycemia:</strong>
                                &lt;50 mg/dL - immediate D50W</li>
                            <li><strong>• DKA:</strong> Blood glucose >250, ketones present</li>
                            <li><strong>• Thyroid storm:</strong> Fever, tachycardia, AMS</li>
                            <li><strong>• Addisonian crisis:</strong> Hypotension, hyperkalemia</li>
                            <li><strong>• Myxedema coma:</strong> Hypothermia, bradycardia</li>
                        </ul>
                    </div>
                </div>
                <div class="highlight-box mt-6">
                    <h3 class="font-bold text-lg"><i class="fas fa-vial"></i> Laboratory Evaluation</h3>
                    <p>Basic metabolic panel, glucose, ABG, lactate, toxicology screen. TSH/T4 for thyroid dysfunction.
                        Cortisol/ACTH for adrenal insufficiency. Don't forget pregnancy test in women of childbearing
                        age.</p>
                </div>
                <div class="nav-buttons">
                    <button class="btn btn-secondary" data-on-click="prevSlide()"><i class="fas fa-arrow-left"></i>
                        Previous</button>
                    <button class="btn" data-on-click="nextSlide()">Next <i class="fas fa-arrow-right"></i></button>
                </div>
            </div>
        </div>
    </div>

    <!-- Slide 7: Neurological Causes -->
    <div class="slide" id="slide7">
        <div class="container">
            <div class="header">
                <h1>Neurological Causes</h1>
                <p>Structural Brain Lesions</p>
            </div>
            <div class="content">
                <h2 class="section-title">Intracranial Pathology</h2>
                <div class="grid grid-cols-2 gap-6">
                    <div class="bg-red-50 p-6 rounded-lg border-l-4 border-red-500">
                        <h3 class="font-bold text-xl mb-3 text-red-800"><i class="fas fa-brain mr-2"></i>Acute Stroke
                        </h3>
                        <ul class="space-y-2">
                            <li><strong>• Ischemic stroke:</strong> 80% of cases, focal deficits</li>
                            <li><strong>• Hemorrhagic stroke:</strong> Headache, vomiting, focal signs</li>
                            <li><strong>• Presentation:</strong> Sudden onset, focal weakness</li>
                            <li><strong>• Management:</strong> CT brain, BP control, and stroke-team evaluation for
                                thrombolysis or thrombectomy when eligible</li>
                            <li><strong>• Time window:</strong> IV thrombolysis typically within 4.5 hours; thrombectomy
                                may extend to 24 hours in selected patients</li>
                        </ul>
                    </div>
                    <div class="bg-blue-50 p-6 rounded-lg">
                        <h3 class="font-bold text-xl mb-3 text-blue-800"><i
                                class="fas fa-compress-arrows-alt mr-2"></i>Increased ICP</h3>
                        <ul class="space-y-2">
                            <li><strong>• Epidural hematoma:</strong> Trauma + lucid interval</li>
                            <li><strong>• Subdural hematoma:</strong> Chronic alcoholism, anticoagulation</li>
                            <li><strong>• Subarachnoid hemorrhage:</strong> Thunderclap headache</li>
                            <li><strong>• Brain tumor:</strong> Gradual onset, focal signs</li>
                            <li><strong>• Management:</strong> Osmotherapy, urgent imaging/neurosurgery, and brief
                                hyperventilation only as a temporizing measure for impending herniation</li>
                        </ul>
                    </div>
                </div>
                <div class="highlight-box mt-6">
                    <h3 class="font-bold text-lg"><i class="fas fa-x-ray"></i> Neuroimaging</h3>
                    <p>CT brain without contrast is initial study of choice for AMS with focal signs or trauma. MRI for
                        suspected posterior fossa lesions. If CNS infection is suspected, obtain LP after CT only when CT
                        is indicated; do not delay empiric therapy for imaging or LP.</p>
                </div>
                <div class="nav-buttons">
                    <button class="btn btn-secondary" data-on-click="prevSlide()"><i class="fas fa-arrow-left"></i>
                        Previous</button>
                    <button class="btn" data-on-click="nextSlide()">Next <i class="fas fa-arrow-right"></i></button>
                </div>
            </div>
        </div>
    </div>

    <!-- Slide 8: Infectious Causes -->
    <div class="slide" id="slide8">
        <div class="container">
            <div class="header">
                <h1>Infectious Causes</h1>
                <p>Meningitis & Encephalitis</p>
            </div>
            <div class="content">
                <h2 class="section-title">CNS Infections</h2>
                <div class="grid grid-cols-2 gap-6">
                    <div class="bg-red-50 p-6 rounded-lg border-l-4 border-red-500">
                        <h3 class="font-bold text-xl mb-3 text-red-800"><i class="fas fa-viruses mr-2"></i>Bacterial
                            Meningitis</h3>
                        <ul class="space-y-2">
                            <li><strong>• Presentation:</strong> Fever, headache, neck stiffness, AMS</li>
                            <li><strong>• Common pathogens:</strong> S. pneumoniae, N. meningitidis, H. influenzae</li>
                            <li><strong>• CSF findings:</strong> High WBC, low glucose, high protein</li>
                            <li><strong>• Management:</strong> Ceftriaxone + vancomycin + dexamethasone</li>
                            <li><strong>• Complications:</strong> Seizures, hydrocephalus, death</li>
                        </ul>
                    </div>
                    <div class="bg-blue-50 p-6 rounded-lg">
                        <h3 class="font-bold text-xl mb-3 text-blue-800"><i
                                class="fas fa-biohazard mr-2"></i>Encephalitis</h3>
                        <ul class="space-y-2">
                            <li><strong>• Viral causes:</strong> HSV, West Nile, Eastern equine</li>
                            <li><strong>• Presentation:</strong> Fever, headache, focal deficits, seizures</li>
                            <li><strong>• Diagnosis:</strong> CSF PCR, MRI brain</li>
                            <li><strong>• Treatment:</strong> Acyclovir for HSV, supportive care</li>
                            <li><strong>• Prognosis:</strong> 10-20% mortality, neurologic sequelae</li>
                        </ul>
                    </div>
                </div>
                <div class="highlight-box mt-6">
                    <h3 class="font-bold text-lg"><i class="fas fa-stethoscope"></i> Clinical Decision Making</h3>
                    <p>Fever + AMS should raise concern for meningitis or encephalitis. Perform LP after CT brain only if
                        CT is indicated; otherwise proceed directly when safe. Do not delay empiric antimicrobials for
                        imaging in suspected meningitis.</p>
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
                <p>52-year-old with Opioid Overdose</p>
            </div>
            <div class="content">
                <h2 class="section-title">Naloxone-Responsive AMS</h2>
                <div class="bg-gray-50 p-6 rounded-lg mb-6">
                    <h4 class="font-bold text-gray-800 mb-3"><i class="fas fa-user mr-2"></i>Patient Presentation</h4>
                    <p class="text-gray-700">52-year-old male found unresponsive in his car. He has a history of heroin
                        use. EMS reports pinpoint pupils and respiratory rate of 6/min.</p>
                </div>

                <div class="grid grid-cols-2 gap-6">
                    <div class="bg-red-50 p-6 rounded-lg border-l-4 border-red-500">
                        <h3 class="font-bold text-xl mb-3 text-red-800"><i
                                class="fas fa-stethoscope mr-2"></i>Assessment</h3>
                        <ul class="space-y-2">
                            <li><strong>• Vital signs:</strong> RR 6, HR 60, BP 100/60, SpO2 78%</li>
                            <li><strong>• Pupils:</strong> Pinpoint bilaterally</li>
                            <li><strong>• GCS:</strong> 6 (E1V2M3)</li>
                            <li><strong>• Breath sounds:</strong> Shallow respirations</li>
                            <li><strong>• Fingerstick glucose:</strong> 120 mg/dL</li>
                        </ul>
                    </div>
                    <div class="bg-blue-50 p-6 rounded-lg">
                        <h3 class="font-bold text-xl mb-3 text-blue-800"><i class="fas fa-syringe mr-2"></i>Treatment
                        </h3>
                        <ul class="space-y-2">
                            <li><strong>• Naloxone:</strong> Titrated, repeated doses to restore ventilation</li>
                            <li><strong>• Oxygen/Ventilation:</strong> Supplemental oxygen plus bag-mask ventilation as
                                needed</li>
                            <li><strong>• Airway:</strong> Endotracheal intubation only if ventilation remains inadequate
                                or airway protection fails</li>
                            <li><strong>• Monitoring:</strong> Continuous pulse oximetry</li>
                            <li><strong>• Observation:</strong> Longer monitoring for recurrent sedation or long-acting
                                opioid exposure</li>
                        </ul>
                    </div>
                </div>

                <div class="highlight-box mt-6">
                    <h3 class="font-bold text-lg"><i class="fas fa-lightbulb"></i> Key Learning</h3>
                    <p>Opioid overdose often presents with depressed consciousness, respiratory depression, and miosis,
                        but not every patient has the full triad. Naloxone is life-saving, yet recurrent sedation can
                        occur, especially with potent or long-acting opioids.</p>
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
                <p>78-year-old with Bacterial Meningitis</p>
            </div>
            <div class="content">
                <h2 class="section-title">Fever + AMS = Meningitis</h2>
                <div class="bg-gray-50 p-6 rounded-lg mb-6">
                    <h4 class="font-bold text-gray-800 mb-3"><i class="fas fa-user mr-2"></i>Patient Presentation</h4>
                    <p class="text-gray-700">78-year-old female presents with 2 days of headache and fever. Today she
                        became confused and unresponsive. No recent trauma or sick contacts.</p>
                </div>

                <div class="grid grid-cols-2 gap-6">
                    <div class="bg-red-50 p-6 rounded-lg border-l-4 border-red-500">
                        <h3 class="font-bold text-xl mb-3 text-red-800"><i class="fas fa-heartbeat mr-2"></i>Findings
                        </h3>
                        <ul class="space-y-2">
                            <li><strong>• Vital signs:</strong> T 102.3°F, HR 110, BP 140/80, RR 20</li>
                            <li><strong>• Mental status:</strong> GCS 10 (E3V3M4)</li>
                            <li><strong>• Neck stiffness:</strong> Present with resistance</li>
                            <li><strong>• Kernig's sign:</strong> Positive</li>
                            <li><strong>• CT brain:</strong> No mass effect or bleed</li>
                        </ul>
                    </div>
                    <div class="bg-blue-50 p-6 rounded-lg">
                        <h3 class="font-bold text-xl mb-3 text-blue-800"><i class="fas fa-pills mr-2"></i>Management
                        </h3>
                        <ul class="space-y-2">
                            <li><strong>• Antibiotics:</strong> Ceftriaxone 2g IV + vancomycin 15-20mg/kg</li>
                            <li><strong>• Dexamethasone:</strong> 0.15mg/kg IV before antibiotics</li>
                            <li><strong>• LP:</strong> CSF: WBC 2400, glucose 35, protein 180</li>
                            <li><strong>• Isolation:</strong> Droplet precautions</li>
                            <li><strong>• ICU admission:</strong> Close monitoring required</li>
                        </ul>
                    </div>
                </div>

                <div class="highlight-box mt-6">
                    <h3 class="font-bold text-lg"><i class="fas fa-brain"></i> Meningitis Workup</h3>
                    <p>Fever + AMS requires rapid evaluation for CNS infection. Obtain LP after CT only if CT is
                        indicated; otherwise proceed directly when safe. CSF often shows pleocytosis, low glucose, and
                        elevated protein. Don't delay empiric antibiotics for imaging.</p>
                </div>
                <div class="nav-buttons">
                    <button class="btn btn-secondary" data-on-click="prevSlide()"><i class="fas fa-arrow-left"></i>
                        Previous</button>
                    <button class="btn" data-on-click="nextSlide()">Next <i class="fas fa-arrow-right"></i></button>
                </div>
            </div>
        </div>
    </div>

    <!-- Slide 11: Management Algorithm -->
    <div class="slide" id="slide11">
        <div class="container">
            <div class="header">
                <h1>Management Algorithm</h1>
                <p>Systematic Approach to AMS</p>
            </div>
            <div class="content">
                <h2 class="section-title">ED Protocol for Altered Mental Status</h2>
                <div class="bg-white p-6 rounded-lg shadow-lg">
                    <div class="text-center mb-6">
                        <div class="inline-block bg-blue-100 p-4 rounded-full mb-4">
                            <i class="fas fa-brain text-blue-600 text-3xl"></i>
                        </div>
                        <h3 class="text-xl font-bold text-blue-800">AMS Algorithm</h3>
                    </div>

                    <div class="grid grid-cols-3 gap-4 text-center">
                        <div class="bg-red-50 p-3 rounded-lg">
                            <div class="text-red-600 font-bold text-lg">1</div>
                            <div class="text-sm">ABCDE Assessment</div>
                            <div class="text-xs text-gray-600 mt-1">Airway, Breathing, Circulation, Disability, Exposure
                            </div>
                        </div>
                        <div class="bg-orange-50 p-3 rounded-lg">
                            <div class="text-orange-600 font-bold text-lg">2</div>
                            <div class="text-sm">Vital Signs + GCS</div>
                            <div class="text-xs text-gray-600 mt-1">Glucose, O2 sat, temperature</div>
                        </div>
                        <div class="bg-yellow-50 p-3 rounded-lg">
                            <div class="text-yellow-600 font-bold text-lg">3</div>
                            <div class="text-sm">AEIOU TIPS</div>
                            <div class="text-xs text-gray-600 mt-1">Rule out life-threatening causes</div>
                        </div>
                        <div class="bg-green-50 p-3 rounded-lg">
                            <div class="text-green-600 font-bold text-lg">4</div>
                            <div class="text-sm">Targeted Testing</div>
                            <div class="text-xs text-gray-600 mt-1">Labs, imaging based on suspicion</div>
                        </div>
                        <div class="bg-blue-50 p-3 rounded-lg">
                            <div class="text-blue-600 font-bold text-lg">5</div>
                            <div class="text-sm">Specific Treatment</div>
                            <div class="text-xs text-gray-600 mt-1">Antidotes, antibiotics, etc.</div>
                        </div>
                        <div class="bg-purple-50 p-3 rounded-lg">
                            <div class="text-purple-600 font-bold text-lg">6</div>
                            <div class="text-sm">Admission/Discharge</div>
                            <div class="text-xs text-gray-600 mt-1">Based on diagnosis and stability</div>
                        </div>
                    </div>
                </div>
                <div class="highlight-box mt-6">
                    <h3 class="font-bold text-lg"><i class="fas fa-clock"></i> Time Goals</h3>
                    <p>Complete ABCDE in 5 minutes. Check glucose in 60 seconds. Obtain urgent CT when focal signs or
                        trauma are present. Start empiric antimicrobials for suspected meningitis as soon as possible
                        rather than waiting on CT or LP.</p>
                </div>
                <div class="nav-buttons">
                    <button class="btn btn-secondary" data-on-click="prevSlide()"><i class="fas fa-arrow-left"></i>
                        Previous</button>
                    <button class="btn" data-on-click="nextSlide()">Next <i class="fas fa-arrow-right"></i></button>
                </div>
            </div>
        </div>
    </div>

    <!-- Slide 12: Pediatric Considerations -->
    <div class="slide" id="slide12">
        <div class="container">
            <div class="header">
                <h1>Pediatric AMS</h1>
                <p>Age-Specific Considerations</p>
            </div>
            <div class="content">
                <h2 class="section-title">Children Are Not Small Adults</h2>
                <div class="grid grid-cols-2 gap-6">
                    <div class="bg-blue-50 p-6 rounded-lg">
                        <h3 class="font-bold text-xl mb-3 text-blue-800"><i class="fas fa-baby mr-2"></i>Infant
                            Considerations</h3>
                        <ul class="space-y-2">
                            <li><strong>• Hypoglycemia:</strong> More common, lower threshold</li>
                            <li><strong>• Inborn errors:</strong> Metabolic disorders, aminoacidopathies</li>
                            <li><strong>• Infection:</strong> Sepsis, meningitis, UTI</li>
                            <li><strong>• Trauma:</strong> Non-accidental injury, subdural hematoma</li>
                            <li><strong>• Toxicology:</strong> Accidental ingestions</li>
                        </ul>
                    </div>
                    <div class="bg-green-50 p-6 rounded-lg">
                        <h3 class="font-bold text-xl mb-3 text-green-800"><i
                                class="fas fa-user-graduate mr-2"></i>School-Age Children</h3>
                        <ul class="space-y-2">
                            <li><strong>• Diabetic ketoacidosis:</strong> Most common cause of coma</li>
                            <li><strong>• Meningitis/encephalitis:</strong> Fever + AMS</li>
                            <li><strong>• Poisoning:</strong> Acetaminophen, iron, hydrocarbons</li>
                            <li><strong>• Head trauma:</strong> Epidural hematoma</li>
                            <li><strong>• Psychiatric:</strong> Conversion reactions, factitious</li>
                        </ul>
                    </div>
                </div>
                <div class="highlight-box mt-6">
                    <h3 class="font-bold text-lg"><i class="fas fa-stethoscope"></i> Pediatric Assessment</h3>
                    <p>Children compensate well initially but decompensate rapidly. Always consider child abuse in
                        infants with AMS. Use age-appropriate GCS scoring. Family history crucial for inborn errors.</p>
                </div>
                <div class="nav-buttons">
                    <button class="btn btn-secondary" data-on-click="prevSlide()"><i class="fas fa-arrow-left"></i>
                        Previous</button>
                    <button class="btn" data-on-click="nextSlide()">Next <i class="fas fa-arrow-right"></i></button>
                </div>
            </div>
        </div>
    </div>

    <!-- Slide 13: Quality Measures -->
    <div class="slide" id="slide13">
        <div class="container">
            <div class="header">
                <h1>Quality Measures</h1>
                <p>AMS Management Metrics</p>
            </div>
            <div class="content">
                <h2 class="section-title">Measuring AMS Care Quality</h2>
                <div class="grid grid-cols-2 gap-6">
                    <div class="bg-blue-50 p-6 rounded-lg">
                        <h3 class="font-bold text-xl mb-3 text-blue-800"><i class="fas fa-chart-line mr-2"></i>Process
                            Measures</h3>
                        <ul class="space-y-2">
                            <li><strong>• Glucose check:</strong> Within 60 seconds of arrival</li>
                            <li><strong>• ABCDE assessment:</strong> Complete within 5 minutes</li>
                            <li><strong>• CT brain timing:</strong> Within 30 minutes if indicated</li>
                            <li><strong>• Antibiotic timing:</strong> Within 30 minutes for meningitis</li>
                            <li><strong>• Toxicology screening:</strong> When indicated</li>
                        </ul>
                    </div>
                    <div class="bg-green-50 p-6 rounded-lg">
                        <h3 class="font-bold text-xl mb-3 text-green-800"><i class="fas fa-trophy mr-2"></i>Outcome
                            Measures</h3>
                        <ul class="space-y-2">
                            <li><strong>• Time to diagnosis:</strong>
                                &lt;30 minutes for common causes</li>
                            <li><strong>• Reversal success:</strong> Naloxone, glucose, antidotes</li>
                            <li><strong>• Appropriate admission:</strong> Based on diagnosis</li>
                            <li><strong>• Mortality reduction:</strong> Early intervention</li>
                            <li><strong>• Patient satisfaction:</strong> Clear communication</li>
                        </ul>
                    </div>
                </div>
                <div class="highlight-box mt-6">
                    <h3 class="font-bold text-lg"><i class="fas fa-balance-scale"></i> Performance Standards</h3>
                    <p>EDs should have protocols for AMS evaluation. Door-to-glucose time &lt;60 seconds. Door-to-CT &lt;30
                            minutes for suspected stroke. Regular quality reviews ensure optimal patient outcomes.</p>
                </div>
                <div class="nav-buttons">
                    <button class="btn btn-secondary" data-on-click="prevSlide()"><i class="fas fa-arrow-left"></i>
                        Previous</button>
                    <button class="btn" data-on-click="nextSlide()">Next <i class="fas fa-arrow-right"></i></button>
                </div>
            </div>
        </div>
    </div>

    <!-- Slide 14: Key Takeaways -->
    <div class="slide" id="slide14">
        <div class="container">
            <div class="header">
                <h1>Key Takeaways</h1>
                <p>AMS Management Summary</p>
            </div>
            <div class="content">
                <h2 class="section-title">Emergency AMS Principles</h2>
                <div class="grid grid-cols-2 gap-6">
                    <div class="bg-red-50 p-6 rounded-lg border-l-4 border-red-500">
                        <h3 class="font-bold text-xl mb-3 text-red-800"><i
                                class="fas fa-exclamation-triangle mr-2"></i>Immediate Actions</h3>
                        <ul class="space-y-2">
                            <li><strong>• ABCDE assessment:</strong> Don't delay for extensive history</li>
                            <li><strong>• Glucose check:</strong>
                                &lt;60 seconds from arrival</li>
                            <li><strong>• AEIOU TIPS:</strong> Rule out life-threatening causes</li>
                            <li><strong>• Naloxone trial:</strong> If opioid overdose suspected</li>
                            <li><strong>• CT brain:</strong> If focal signs or trauma</li>
                        </ul>
                    </div>
                    <div class="bg-blue-50 p-6 rounded-lg">
                        <h3 class="font-bold text-xl mb-3 text-blue-800"><i class="fas fa-brain mr-2"></i>Clinical
                            Pearls</h3>
                        <ul class="space-y-2">
                            <li><strong>• AMS ≠ dementia:</strong> Acute change is emergency</li>
                            <li><strong>• Pinpoint pupils:</strong> Opioids until proven otherwise</li>
                            <li><strong>• Fever + AMS:</strong> Meningitis until proven otherwise</li>
                            <li><strong>• Focal signs:</strong> Structural lesion likely</li>
                            <li><strong>• Toxicology screen:</strong> Doesn't delay treatment</li>
                        </ul>
                    </div>
                </div>
                <div class="highlight-box mt-6">
                    <h3 class="font-bold text-lg"><i class="fas fa-graduation-cap"></i> Remember</h3>
                    <p>AMS is a medical emergency requiring systematic evaluation. Start with ABCDE, check glucose
                        immediately, and use AEIOU TIPS to avoid missing life-threatening causes. Early recognition
                        saves lives.</p>
                </div>
                <div class="nav-buttons">
                    <button class="btn btn-secondary" data-on-click="prevSlide()"><i class="fas fa-arrow-left"></i>
                        Previous</button>
                    <button class="btn" data-on-click="nextSlide()">Begin Quiz <i class="fas fa-question-circle"></i></button>
                </div>
            </div>
        </div>
    </div>
    <!-- Slide 15: Brainstem Reflexes -->
    <div class="slide" id="slide15">
        <div class="container">
            <div class="header">
                <h1>Neurological Exam Pearls</h1>
                <p>Testing Brainstem Reflexes in the Comatose Patient</p>
            </div>
            <div class="content">
                <h2 class="section-title">Localizing the Lesion</h2>
                <div class="grid grid-cols-2 gap-6">
                    <div class="bg-blue-50 p-6 rounded-lg">
                        <h3 class="font-bold text-xl mb-3 text-blue-800"><i class="fas fa-eye mr-2"></i>Pupillary Response</h3>
                        <ul class="space-y-2 text-sm text-gray-700">
                            <li><strong>• Pinpoint:</strong> Opiates, pontine lesion</li>
                            <li><strong>• Dilated & Fixed:</strong> Severe anoxia, anticholinergics</li>
                            <li><strong>• Unilateral Fixed Dilated:</strong> Uncal herniation (CN III compression)</li>
                            <li><strong>• Mid-position Fixed:</strong> Midbrain lesion</li>
                        </ul>
                    </div>
                    <div class="bg-green-50 p-6 rounded-lg">
                        <h3 class="font-bold text-xl mb-3 text-green-800"><i class="fas fa-sync mr-2"></i>Oculocephalic Reflex</h3>
                        <p class="text-sm mb-2 text-gray-700">The "Doll's Eyes" maneuver. Only perform after clearing C-spine!</p>
                        <ul class="space-y-2 text-sm text-gray-700">
                            <li><strong>• Intact (Normal):</strong> Eyes move opposite to head turn. Brainstem is intact.</li>
                            <li><strong>• Absent:</strong> Eyes move with the head (fixed). Brainstem injury or deep metabolic coma.</li>
                        </ul>
                    </div>
                </div>
                <div class="nav-buttons">
                    <button class="btn btn-secondary" data-on-click="prevSlide()"><i class="fas fa-arrow-left"></i> Previous</button>
                    <button class="btn" data-on-click="nextSlide()">Next <i class="fas fa-arrow-right"></i></button>
                </div>
            </div>
        </div>
    </div>

    <!-- Slide 16: Herniation Syndromes -->
    <div class="slide" id="slide16">
        <div class="container">
            <div class="header">
                <h1>Herniation Syndromes</h1>
                <p>Recognizing Impending Collapse</p>
            </div>
            <div class="content">
                <h2 class="section-title">Signs of Increased ICP</h2>
                <p class="mb-4 text-gray-700">Herniation is a life-threatening emergency caused by increased intracranial pressure forcing brain tissue through rigid intracranial compartments.</p>
                <div class="grid grid-cols-2 gap-6 mb-6">
                    <div class="bg-red-50 p-5 rounded-lg border border-red-200">
                        <h3 class="font-bold text-red-800 mb-2">Uncal Herniation</h3>
                        <p class="text-sm text-gray-700 mb-2">Medial temporal lobe pushes against tentorium.</p>
                        <ul class="text-sm text-red-900 list-disc pl-4">
                            <li>Ipsilateral "blown" pupil (CN III)</li>
                            <li>Contralateral hemiparesis</li>
                            <li>Progressive coma</li>
                        </ul>
                    </div>
                    <div class="bg-purple-50 p-5 rounded-lg border border-purple-200">
                        <h3 class="font-bold text-purple-800 mb-2">Central Herniation</h3>
                        <p class="text-sm text-gray-700 mb-2">Downward displacement of diencephalon.</p>
                        <ul class="text-sm text-purple-900 list-disc pl-4">
                            <li>Progressive altered state (drowsy to coma)</li>
                            <li>Small, reactive pupils initially</li>
                            <li>Decorticate to decerebrate posturing</li>
                        </ul>
                    </div>
                </div>
                <div class="bg-yellow-50 p-4 rounded-lg border-l-4 border-yellow-500">
                    <h4 class="font-bold text-yellow-800">Cushing's Triad</h4>
                    <p class="text-sm text-yellow-900">Hypertension, Bradycardia, Irregular Respirations. A late and concerning sign of impending death from herniation.</p>
                </div>
                <div class="nav-buttons">
                    <button class="btn btn-secondary" data-on-click="prevSlide()"><i class="fas fa-arrow-left"></i> Previous</button>
                    <button class="btn" data-on-click="nextSlide()">Next <i class="fas fa-arrow-right"></i></button>
                </div>
            </div>
        </div>
    </div>

    <!-- Slide 17: Toxicological Causes -->
    <div class="slide" id="slide17">
        <div class="container">
            <div class="header">
                <h1>Toxicological Causes of Coma</h1>
                <p>Common Toxidromes</p>
            </div>
            <div class="content">
                <h2 class="section-title">The Poisoned Patient</h2>
                <div class="grid grid-cols-3 gap-4 mb-6">
                    <div class="bg-white p-4 shadow rounded-lg border-t-4 border-blue-500">
                        <h3 class="font-bold text-blue-800"><i class="fas fa-pills mr-2"></i>Opioids</h3>
                        <ul class="text-sm mt-2 text-gray-600">
                            <li>Pinpoint pupils</li>
                            <li>Respiratory depression</li>
                            <li>Decreased bowel sounds</li>
                            <li><strong>Antidote:</strong> Naloxone</li>
                        </ul>
                    </div>
                    <div class="bg-white p-4 shadow rounded-lg border-t-4 border-green-500">
                        <h3 class="font-bold text-green-800"><i class="fas fa-wine-bottle mr-2"></i>Sedative-Hypnotics</h3>
                        <ul class="text-sm mt-2 text-gray-600">
                            <li>Normal pupils/sluggish</li>
                            <li>Respiratory depression</li>
                            <li>Hypotension</li>
                            <li>Benozos/Barbiturates</li>
                        </ul>
                    </div>
                    <div class="bg-white p-4 shadow rounded-lg border-t-4 border-red-500">
                        <h3 class="font-bold text-red-800"><i class="fas fa-skull-crossbones mr-2"></i>Cholinergics</h3>
                        <ul class="text-sm mt-2 text-gray-600">
                            <li>Seizures/Coma</li>
                            <li>SLUDGE syndrome</li>
                            <li>Organophosphates</li>
                            <li><strong>Antidote:</strong> Atropine</li>
                        </ul>
                    </div>
                </div>
                <div class="nav-buttons">
                    <button class="btn btn-secondary" data-on-click="prevSlide()"><i class="fas fa-arrow-left"></i> Previous</button>
                    <button class="btn" data-on-click="nextSlide()">Next <i class="fas fa-arrow-right"></i></button>
                </div>
            </div>
        </div>
    </div>

    <!-- Slide 18: Environmental Causes -->
    <div class="slide" id="slide18">
        <div class="container">
            <div class="header">
                <h1>Environmental Causes</h1>
                <p>Temperature Extremes & Hypoxia</p>
            </div>
            <div class="content">
                <h2 class="section-title">Thermal & Asphyxial Coma</h2>
                <div class="grid grid-cols-2 gap-6">
                    <div class="bg-blue-50 border-l-4 border-blue-500 p-5 rounded-lg">
                        <h3 class="font-bold text-blue-800 mb-2"><i class="fas fa-snowflake mr-2"></i>Severe Hypothermia</h3>
                        <p class="text-sm text-gray-700">Core temp &lt; 28°C.</p>
                        <ul class="list-disc pl-5 mt-2 text-sm text-gray-700">
                            <li>Loss of pupillary, corneal, and gag reflexes</li>
                            <li>Patient appears clinically dead</li>
                            <li>"No one is dead until they are warm and dead"</li>
                            <li>Active internal core rewarming required</li>
                        </ul>
                    </div>
                    <div class="bg-red-50 border-l-4 border-red-500 p-5 rounded-lg">
                        <h3 class="font-bold text-red-800 mb-2"><i class="fas fa-fire mr-2"></i>Heat Stroke</h3>
                        <p class="text-sm text-gray-700">Core temp &gt; 40°C with CNS dysfunction.</p>
                        <ul class="list-disc pl-5 mt-2 text-sm text-gray-700">
                            <li>Delirium, seizures, or coma</li>
                            <li>Stop cooling once temp reaches 39°C to prevent overshoot</li>
                        </ul>
                    </div>
                </div>
                <div class="nav-buttons">
                    <button class="btn btn-secondary" data-on-click="prevSlide()"><i class="fas fa-arrow-left"></i> Previous</button>
                    <button class="btn" data-on-click="nextSlide()">Next <i class="fas fa-arrow-right"></i></button>
                </div>
            </div>
        </div>
    </div>

    <!-- Slide 19: Structural vs Non-Structural -->
    <div class="slide" id="slide19">
        <div class="container">
            <div class="header">
                <h1>Structural vs Non-Structural</h1>
                <p>Differentiating the Cause of Coma</p>
            </div>
            <div class="content">
                <h2 class="section-title">Clinical Differentiation</h2>
                <div class="overflow-x-auto mb-6">
                    <table class="w-full text-left border-collapse">
                        <thead>
                            <tr class="bg-gray-100">
                                <th class="p-3 border">Feature</th>
                                <th class="p-3 border">Structural (Toxic/Metabolic)</th>
                                <th class="p-3 border">Non-Structural</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td class="p-3 border font-bold">Onset</td>
                                <td class="p-3 border">Gradual (usually)</td>
                                <td class="p-3 border">Sudden</td>
                            </tr>
                            <tr class="bg-gray-50">
                                <td class="p-3 border font-bold">Motor Signs</td>
                                <td class="p-3 border">Symmetric</td>
                                <td class="p-3 border">Asymmetric (Focal)</td>
                            </tr>
                            <tr>
                                <td class="p-3 border font-bold">Pupils</td>
                                <td class="p-3 border">Reactive, Symmetric</td>
                                <td class="p-3 border">Assymetric, Unreactive</td>
                            </tr>
                            <tr class="bg-gray-50">
                                <td class="p-3 border font-bold">Respiration</td>
                                <td class="p-3 border">Hypo/Hyperventilation</td>
                                <td class="p-3 border">Cheyne-Stokes or Ataxic</td>
                            </tr>
                        </tbody>
                    </table>
                </div>
                <div class="nav-buttons">
                    <button class="btn btn-secondary" data-on-click="prevSlide()"><i class="fas fa-arrow-left"></i> Previous</button>
                    <button class="btn" data-on-click="nextSlide()">Next <i class="fas fa-arrow-right"></i></button>
                </div>
            </div>
        </div>
    </div>

    <!-- Slide 20: Post-Resuscitation Coma -->
    <div class="slide" id="slide20">
        <div class="container">
            <div class="header">
                <h1>Post-Resuscitation Coma</h1>
                <p>Targeted Temperature Management</p>
            </div>
            <div class="content">
                <h2 class="section-title">After Cardiac Arrest</h2>
                <div class="bg-blue-50 p-6 rounded-lg mb-6">
                    <h3 class="font-bold text-blue-800 mb-2"><i class="fas fa-heartbeat mr-2"></i>Return of Spontaneous Circulation (ROSC)</h3>
                    <p class="mb-4">Most patients who achieve ROSC after out-of-hospital cardiac arrest remain comatose due to global cerebral ischemia.</p>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div class="bg-white p-4 rounded border border-blue-200">
                            <h4 class="font-bold text-blue-600">Targeted Temperature Management</h4>
                            <p class="text-sm mt-1">Maintain core temp between 32°C and 36°C for 24 hours to reduce ischemic brain injury.</p>
                        </div>
                        <div class="bg-white p-4 rounded border border-blue-200">
                            <h4 class="font-bold text-blue-600">Prognostication</h4>
                            <p class="text-sm mt-1">Delayed until at least 72 hours post-arrest and after rewarming from TTM. Do not act prematurely!</p>
                        </div>
                    </div>
                </div>
                <div class="nav-buttons">
                    <button class="btn btn-secondary" data-on-click="prevSlide()"><i class="fas fa-arrow-left"></i> Previous</button>
                    <button class="btn" data-on-click="nextSlide()">Take the Quiz <i class="fas fa-question-circle"></i></button>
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
                <h2 class="section-title">A 45-year-old male is brought in unresponsive. Fingerstick glucose is 45
                    mg/dL. What is the most appropriate immediate treatment?</h2>
                <div class="space-y-3 mt-6">
                    <div class="quiz-option" data-on-click="selectQuizAnswer(this, 0, 1)">
                        <span class="font-bold mr-3">A.</span> Oral glucose gel
                    </div>
                    <div class="quiz-option" data-on-click="selectQuizAnswer(this, 1, 1)">
                        <span class="font-bold mr-3">B.</span> Subcutaneous glucagon
                    </div>
                    <div class="quiz-option" data-on-click="selectQuizAnswer(this, 2, 1)">
                        <span class="font-bold mr-3">C.</span> IV dextrose 50%
                    </div>
                    <div class="quiz-option" data-on-click="selectQuizAnswer(this, 3, 1)">
                        <span class="font-bold mr-3">D.</span> IV normal saline bolus
                    </div>
                </div>
                <div id="quizExplanation1" class="quiz-explanation mt-6" style="display: none;">
                    <h4>Correct! IV dextrose 50%</h4>
                    <p>Correct. Severe hypoglycemia (&lt;50 mg/dL) requires immediate IV dextrose 50% (D50W). This is a
                            medical emergency that can cause permanent brain damage if not treated quickly.</p>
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
                <h2 class="section-title">Which AEIOU TIPS diagnosis should you rule out FIRST in a patient with AMS?
                </h2>
                <div class="space-y-3 mt-6">
                    <div class="quiz-option" data-on-click="selectQuizAnswer(this, 0, 2)">
                        <span class="font-bold mr-3">A.</span> Alcohol intoxication
                    </div>
                    <div class="quiz-option" data-on-click="selectQuizAnswer(this, 1, 2)">
                        <span class="font-bold mr-3">B.</span> Hypoglycemia
                    </div>
                    <div class="quiz-option" data-on-click="selectQuizAnswer(this, 2, 2)">
                        <span class="font-bold mr-3">C.</span> Pulmonary embolism
                    </div>
                    <div class="quiz-option" data-on-click="selectQuizAnswer(this, 3, 2)">
                        <span class="font-bold mr-3">D.</span> Bacterial meningitis
                    </div>
                </div>
                <div id="quizExplanation2" class="quiz-explanation mt-6" style="display: none;">
                    <h4>Correct! Hypoglycemia</h4>
                    <p>Correct. Hypoglycemia is the most common and easily reversible cause of AMS. It should be ruled
                        out immediately (within 60 seconds) because it's life-threatening and completely treatable.</p>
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
                <h2 class="section-title">A patient presents with fever, headache, and AMS. Neck stiffness is present.
                    What is the most appropriate next step if focal neurologic signs are also present?</h2>
                <div class="space-y-3 mt-6">
                    <div class="quiz-option" data-on-click="selectQuizAnswer(this, 0, 3)">
                        <span class="font-bold mr-3">A.</span> Start oral antibiotics
                    </div>
                    <div class="quiz-option" data-on-click="selectQuizAnswer(this, 1, 3)">
                        <span class="font-bold mr-3">B.</span> Perform lumbar puncture immediately
                    </div>
                    <div class="quiz-option" data-on-click="selectQuizAnswer(this, 2, 3)">
                        <span class="font-bold mr-3">C.</span> CT brain first
                    </div>
                    <div class="quiz-option" data-on-click="selectQuizAnswer(this, 3, 3)">
                        <span class="font-bold mr-3">D.</span> Discharge home with analgesics
                    </div>
                </div>
                <div id="quizExplanation3" class="quiz-explanation mt-6" style="display: none;">
                    <h4>Correct! CT brain first</h4>
                    <p>Correct. If meningitis is suspected and focal neurologic signs are present, CT brain is obtained
                        before LP to assess for mass effect or other contraindications. Empiric antibiotics should not be
                        delayed while arranging imaging.</p>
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
                <h2 class="section-title">What GCS score indicates coma?</h2>
                <div class="space-y-3 mt-6">
                    <div class="quiz-option" data-on-click="selectQuizAnswer(this, 0, 4)">
                        <span class="font-bold mr-3">A.</span> GCS &lt; 12 </div>
                            <div class="quiz-option" data-on-click="selectQuizAnswer(this, 1, 4)">
                                <span class="font-bold mr-3">B.</span> GCS &lt; 8 </div>
                                    <div class="quiz-option" data-on-click="selectQuizAnswer(this, 2, 4)">
                                        <span class="font-bold mr-3">C.</span> GCS &lt; 5 </div>
                                            <div class="quiz-option" data-on-click="selectQuizAnswer(this, 3, 4)">
                                                <span class="font-bold mr-3">D.</span> GCS = 3
                                            </div>
                                    </div>
                                    <div id="quizExplanation4" class="quiz-explanation mt-6" style="display: none;">
                                        <h4>Correct! GCS &lt; 8</h4>
                                                <p>Correct. A GCS score of 8 or less indicates coma. Patients with GCS
                                                    &lt;8 typically require airway protection with endotracheal
                                                        intubation.</p>
                                    </div>
                                    <div class="flex justify-between mt-8">
                                        <button class="btn btn-secondary" data-on-click="prevSlide()"><i
                                                class="fas fa-arrow-left"></i> Previous</button>
                                        <button class="btn" data-on-click="nextSlide()" id="nextBtn4"
                                            style="display: none;">Next Question <i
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
                            <h2 class="section-title">A patient with opioid overdose awakens after naloxone. What is a
                                reasonable minimum observation period for recurrent sedation?</h2>
                            <div class="space-y-3 mt-6">
                                <div class="quiz-option" data-on-click="selectQuizAnswer(this, 0, 5)">
                                    <span class="font-bold mr-3">A.</span> 30 minutes
                                </div>
                                <div class="quiz-option" data-on-click="selectQuizAnswer(this, 1, 5)">
                                    <span class="font-bold mr-3">B.</span> 2 hours
                                </div>
                                <div class="quiz-option" data-on-click="selectQuizAnswer(this, 2, 5)">
                                    <span class="font-bold mr-3">C.</span> 4-6 hours
                                </div>
                                <div class="quiz-option" data-on-click="selectQuizAnswer(this, 3, 5)">
                                    <span class="font-bold mr-3">D.</span> 24 hours
                                </div>
                            </div>
                            <div id="quizExplanation5" class="quiz-explanation mt-6" style="display: none;">
                                <h4>Correct! 4-6 hours</h4>
                                <p>Correct. A 4-6 hour minimum is a common ED observation target after reversal, but
                                    longer monitoring or infusion may be needed for long-acting opioids, recurrent
                                    sedation, or persistent respiratory risk.</p>
                            </div>
                            <div class="flex justify-between mt-8">
                                <button class="btn btn-secondary" data-on-click="prevSlide()"><i
                                        class="fas fa-arrow-left"></i> Previous</button>
                                <button class="btn" data-on-click="nextSlide()" id="nextBtn5" style="display: none;">Complete
                                    Course <i class="fas fa-trophy"></i></button>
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
                            <p>Evaluation of Depressed Consciousness - References & Final Assessment</p>
                        </div>
                        <div class="content">
                            <h2 class="section-title">Key Guidelines and Studies</h2>
                            <div class="grid grid-cols-2 gap-6 mb-8">
                                <div class="bg-blue-50 p-4 rounded-lg">
                                    <h4 class="font-bold text-blue-800">Neurocritical Care Society</h4>
                                    <ul class="space-y-1 text-sm">
                                        <li>• Curing Coma Campaign</li>
                                        <li>• Emergency Neurological Life Support</li>
                                        <li>• Coma Scale Standards</li>
                                    </ul>
                                </div>
                                <div class="bg-green-50 p-4 rounded-lg">
                                    <h4 class="font-bold text-green-800">ESICM Guidelines (2024)</h4>
                                    <ul class="space-y-1 text-sm">
                                        <li>• Disorders of Consciousness</li>
                                        <li>• Multimodal Monitoring</li>
                                        <li>• Prognostication Ethics</li>
                                    </ul>
                                </div>
                            </div>

                            <div class="text-center">
                                <div class="bg-green-50 p-8 rounded-lg mb-6">
                                    <i class="fas fa-trophy text-6xl text-green-600 mb-4"></i>
                                    <h2 class="text-2xl font-bold text-green-800 mb-2">Congratulations!</h2>
                                    <p class="text-lg text-green-700">You have successfully completed the Evaluation of
                                        Depressed Consciousness course.</p>
                                </div>
                                <button class="btn" data-on-click="handleCourseCompletion()">Complete Course</button>
                            </div>
                            <div class="text-center mt-8 text-sm text-gray-500">
                                <p>This course is based on current evidence-based guidelines and best practices in
                                    emergency
                                    medicine.</p>
                            </div>
                                            <div class="card mt-4">
                    <h4 class="font-bold mb-3"><i class="fas fa-diagram-project"></i> Clinical algorithm table</h4>
                    <table style="width:100%; border-collapse: collapse;">
                        <tbody>
                            <tr>
                                <td style="padding:0.75rem; border-bottom:1px solid #e5e7eb; width:34%;"><strong>Airway threatened</strong></td>
                                <td style="padding:0.75rem; border-bottom:1px solid #e5e7eb;">Protect the airway and support oxygenation immediately</td>
                            </tr>
                            <tr>
                                <td style="padding:0.75rem; border-bottom:1px solid #e5e7eb; width:34%;"><strong>Pinpoint pupils, seizure, or glucose problem</strong></td>
                                <td style="padding:0.75rem; border-bottom:1px solid #e5e7eb;">Treat the reversible emergency before advanced diagnostics</td>
                            </tr>
                            <tr>
                                <td style="padding:0.75rem; border-bottom:1px solid #e5e7eb; width:34%;"><strong>Persisting unexplained coma</strong></td>
                                <td style="padding:0.75rem; border-bottom:1px solid #e5e7eb;">Escalate imaging, labs, tox review, and neurologic consultation</td>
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
                                <button class="btn btn-secondary" data-on-click="prevSlide()"><i
                                        class="fas fa-arrow-left"></i>
                                    Previous</button>
                                <button class="btn" data-on-click="showSlide(1)">Restart Course <i
                                        class="fas fa-redo"></i></button>
                            </div>
                        </div>
                    </div>
                </div>

                <script nonce="<?php echo $cspNonce; ?>">let currentSlide = 1;
                    const totalSlides = 26;
                    // Individual MCQ Answer Function
                    function selectQuizAnswer(element, selectedIndex, questionNumber) {
                        // Correct answers for questions 1-5 (0-indexed: C, B, C, B, C)
                        const correctAnswers = [2, 1, 2, 1, 2];
                        const correctIndex = correctAnswers[questionNumber - 1];

                        const options = element.parentNode.querySelectorAll('.quiz-option');
                        const explanation = document.getElementById(`quizExplanation${questionNumber}`);
                        const nextBtn = document.getElementById(`nextBtn${questionNumber}`);
                        const isCorrect = selectedIndex === correctIndex;

                        // Null checks
                        if (!explanation || !nextBtn) {
                            console.error('Quiz explanation or next button not found');
                            return;
                        }

                        // Disable all options
                        options.forEach(option => {
                            option.classList.add('disabled');
                            option.onclick = null;
                        });

                        // Mark the selected option
                        element.classList.add('selected');

                        // Get original explanation text
                        const explanationP = explanation.querySelector('p');
                        const originalText = explanationP ? explanationP.textContent : '';

                        // Create feedback message and show correct/incorrect
                        let feedbackHtml = '';
                        if (isCorrect) {
                            element.classList.add('correct');
                            feedbackHtml = '<div class="mb-4 p-4 rounded-lg bg-green-100 border-l-4 border-green-500"><h4 class="font-bold text-green-700 flex items-center gap-2"><i class="fas fa-check-circle"></i> Correct!</h4><p class="text-green-600 mt-1">Well done! You selected the right answer.</p></div>';
                        } else {
                            element.classList.add('incorrect');
                            if (options[correctIndex]) {
                                options[correctIndex].classList.add('correct');
                            }
                            feedbackHtml = '<div class="mb-4 p-4 rounded-lg bg-red-100 border-l-4 border-red-500"><h4 class="font-bold text-red-700 flex items-center gap-2"><i class="fas fa-times-circle"></i> Incorrect</h4><p class="text-red-600 mt-1">The correct answer is highlighted in green.</p></div>';
                        }

                        // Insert feedback before explanation
                        explanation.innerHTML = feedbackHtml + '<p>' + originalText + '</p>';

                        // Show explanation and next button
                        explanation.style.display = 'block';
                        nextBtn.style.display = 'inline-block';
                    }

                    function updateProgress() {
                        const progressFill = document.querySelector('.progress-fill');
                        const percentage = ((currentSlide - 1) / (totalSlides - 1)) * 100;
                        progressFill.style.width = `${percentage}%`;
                    }

                    function showSlide(slideNumber) {
                        // Hide all slides first
                        document.querySelectorAll('.slide').forEach(slide => {
                            slide.classList.remove('active');
                            slide.style.display = 'none';
                        });

                        const newSlide = document.getElementById(`slide${slideNumber}`);
                        if (newSlide) {
                            newSlide.style.display = 'flex';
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


                    function closeAuthorBox() {
                        const authorBox = document.getElementById('author-box');
                        if (authorBox) {
                            authorBox.style.display = 'none';
                        }
                    }

                    function showCopyrightInfo() {
                        alert('© 2026 Emergency Medicine Education Platform\n\nAll content is for educational purposes only and is not intended as medical advice.\n\nCreated by AAliMD 🇸🇦\n\nReferences and guidelines cited are current as of 2026.');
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

                    document.addEventListener('DOMContentLoaded', () => {
                        // Hide all slides first
                        document.querySelectorAll('.slide').forEach(slide => {
                            slide.classList.remove('active');
                            slide.style.display = 'none';
                        });

                        // Show first slide
                        const firstSlide = document.getElementById('slide1');
                        if (firstSlide) {
                            firstSlide.style.display = 'flex';
                            firstSlide.classList.add('active');
                            currentSlide = 1;
                            updateProgress();
                        }

                        // Ensure content is visible
                        const containers = document.querySelectorAll('.container, .content');
                        containers.forEach(container => {
                            container.style.visibility = 'visible';
                            container.style.opacity = '1';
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
