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


// Course Info
$courseTitle = 'Neonatal Resuscitation Program';
$courseSubtitle = 'NRP 8th Edition - Premium Curriculum';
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

    <!-- External Dependencies -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap"
        rel="stylesheet">
    <link rel="stylesheet" href="../../css/tailwind.min.css">

    <!-- Theme Engine & Core Script -->
    <script nonce="<?php echo $cspNonce; ?>" src="../../assets/script.js?v=2.4"></script>

    <style>
        :root {
            --primary: #2563eb;
            --primary-light: #60a5fa;
            --primary-dark: #1e40af;
            --secondary: #4f46e5;
            --accent: #8b5cf6;
            --success: #10b981;
            --warning: #f59e0b;
            --danger: #ef4444;
            --light: #f8fafc;
            --dark: #0f172a;
            --glass: rgba(255, 255, 255, 0.9);
            --course-id:
                <?php echo $courseId; ?>
            ;
        }

        .dark-mode {
            --light: #0f172a;
            --dark: #f8fafc;
            --glass: rgba(30, 41, 59, 0.9);
        }

        body {
            font-family: 'Inter', sans-serif;
            background-color: var(--light);
            color: var(--dark);
            margin: 0;
            padding: 0;
            overflow-x: hidden;
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        }

        /* Slide System */
        .slide {
            min-height: 100vh;
            width: 100%;
            display: none;
            align-items: center;
            justify-content: center;
            padding: 2.5rem 1rem;
            position: relative;
        }

        .slide.active {
            display: flex;
            animation: slideIn 0.8s cubic-bezier(0.16, 1, 0.3, 1);
        }

        @keyframes slideIn {
            from {
                opacity: 0;
                transform: translateY(30px) scale(0.98);
            }

            to {
                opacity: 1;
                transform: translateY(0) scale(1);
            }
        }

        .container {
            max-width: 1150px;
            width: 100%;
            background: var(--glass);
            backdrop-filter: blur(12px);
            border-radius: 24px;
            box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.25);
            overflow: hidden;
            border: 1px solid rgba(255, 255, 255, 0.2);
        }

        .dark-mode .container {
            border-color: rgba(255, 255, 255, 0.05);
            box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.5);
        }

        .header {
            background: linear-gradient(135deg, var(--primary), var(--secondary));
            color: white;
            padding: 4rem 2rem;
            text-align: center;
            position: relative;
        }

        .header h1 {
            font-size: clamp(2rem, 5vw, 3.2rem);
            font-weight: 800;
            letter-spacing: -0.025em;
            margin-bottom: 0.75rem;
        }

        .header p {
            font-size: 1.25rem;
            opacity: 0.9;
            font-weight: 500;
            font-style: italic;
        }

        .content {
            padding: 4rem;
        }

        .section-title {
            color: var(--primary);
            font-size: 2rem;
            font-weight: 700;
            margin-bottom: 2rem;
            display: flex;
            align-items: center;
            gap: 1rem;
        }

        .section-title::after {
            content: '';
            flex: 1;
            height: 2px;
            background: linear-gradient(to right, var(--primary-light), transparent);
        }

        /* Image Modules */
        .media-module {
            border-radius: 20px;
            overflow: hidden;
            margin: 2rem 0;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
            border: 1px solid rgba(0, 0, 0, 0.05);
            background: white;
            max-width: 100%;
            display: block;
        }

        .media-module img {
            width: 100%;
            height: auto;
            max-height: 450px;
            object-fit: contain;
            background: #f8fafc;
        }

        /* Icon Cards */
        .icon-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
            gap: 2rem;
            margin: 3rem 0;
        }

        .icon-card {
            background: white;
            padding: 2.5rem;
            border-radius: 20px;
            border: 1px solid #e2e8f0;
            transition: all 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275);
            cursor: pointer;
            position: relative;
            overflow: hidden;
        }

        .dark-mode .icon-card {
            background: #1e293b;
            border-color: #334155;
        }

        .icon-card:hover {
            transform: translateY(-10px);
            border-color: var(--primary);
            box-shadow: 0 20px 40px -10px rgba(37, 99, 235, 0.2);
        }

        .icon-card i {
            font-size: 3rem;
            background: linear-gradient(135deg, var(--primary), var(--accent));
            -webkit-background-clip: text;
            background-clip: text;
            -webkit-text-fill-color: transparent;
            margin-bottom: 1.5rem;
        }

        /* Interaction Panel (Slide-in) */
        .detail-panel {
            position: fixed;
            top: 0;
            right: -100%;
            width: 500px;
            height: 100%;
            background: white;
            z-index: 5000;
            transition: right 0.5s cubic-bezier(0.8, 0, 0.2, 1);
            box-shadow: -20px 0 50px rgba(0, 0, 0, 0.2);
            padding: 5rem 3rem;
        }

        .dark-mode .detail-panel {
            background: #0f172a;
            border-left: 1px solid #334155;
        }

        .detail-panel.active {
            right: 0;
        }

        .panel-close {
            position: absolute;
            top: 2rem;
            left: 2rem;
            font-size: 2rem;
            cursor: pointer;
            color: var(--danger);
        }

        /* Buttons & Progress */
        .btn {
            background: var(--primary);
            color: white;
            padding: 1rem 2.5rem;
            border-radius: 14px;
            font-weight: 700;
            font-size: 1.1rem;
            transition: all 0.3s ease;
            display: inline-flex;
            align-items: center;
            gap: 0.75rem;
            border: none;
            cursor: pointer;
        }

        .btn:hover {
            background: var(--primary-dark);
            transform: scale(1.05);
            box-shadow: 0 10px 20px rgba(37, 99, 235, 0.3);
        }

        .btn-secondary {
            background: #64748b;
        }

        .progress-bar {
            height: 8px;
            background: rgba(0, 0, 0, 0.05);
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            z-index: 6000;
        }

        .progress-fill {
            height: 100%;
            background: linear-gradient(to right, var(--primary), var(--accent));
            width: 0%;
            transition: width 0.5s ease;
        }

        /* Quiz */
        .quiz-option {
            background: #f1f5f9;
            border: 2px solid transparent;
            padding: 1.5rem;
            margin: 1rem 0;
            border-radius: 16px;
            font-weight: 600;
            transition: all 0.2s ease;
            cursor: pointer;
            display: flex;
            align-items: center;
        }

        .dark-mode .quiz-option {
            background: #334155;
            border-color: #475569;
        }

        .quiz-option:hover {
            border-color: var(--primary);
            background: #e2e8f0;
        }

        .quiz-option.correct {
            background: #10b981 !important;
            color: white !important;
        }

        .quiz-option.incorrect {
            background: #ef4444 !important;
            color: white !important;
        }

        .info-box {
            background: #eff6ff;
            border-left: 5px solid var(--primary);
            padding: 2rem;
            border-radius: 12px;
            margin: 2rem 0;
        }

        .dark-mode .info-box {
            background: #1e293b;
            border-color: var(--primary-light);
        }

        .timeline-table {
            width: 100%;
            border-collapse: collapse;
            margin: 2rem 0;
        }

        .timeline-table th,
        .timeline-table td {
            padding: 1.25rem;
            border: 1px solid #e2e8f0;
            text-align: center;
        }

        .dark-mode .timeline-table th,
        .dark-mode .timeline-table td {
            border-color: #334155;
        }

        .timeline-table th {
            background: #f8fafc;
            font-weight: 800;
            color: var(--primary);
        }

        .dark-mode .timeline-table th {
            background: #1e293b;
        }

        /* Responsive Mobile */
        @media (max-width: 768px) {
            .detail-panel {
                width: 100%;
            }

            .content {
                padding: 2rem;
            }

            .icon-grid {
                grid-template-columns: 1fr;
            }
        }
    </style>

    <script nonce="<?php echo $cspNonce; ?>" src="../../assets/course_event_runtime.js?v=2" defer></script>
</head>

<body data-on-contextmenu="return false;">
    <div class="progress-bar">
        <div class="progress-fill"></div>
    </div>

    <!-- Detail Panel -->
    <div id="detailPanel" class="detail-panel">
        <div class="panel-close" data-on-click="closePanel()">&times;</div>
        <div id="panelContent"></div>
    </div>

    <!-- Slide 1: Welcome -->
    <div class="slide active" id="slide1">
        <div class="container">
            <div class="header">
                <h1 class="animate-bounce"><i class="fas fa-baby"></i> Neonatal Resuscitation</h1>
                <p>NRP 8th Edition Specialist Course | 2026</p>
            </div>
            <div class="content">
                <div class="grid grid-cols-1 md:grid-cols-2 gap-12 items-center">
                    <div>
                        <h2 class="section-title">The First Breath</h2>
                        <p class="text-xl leading-relaxed text-gray-600 dark:text-gray-300">
                            The transition from womb to world is a biological masterpiece. However, 1 in 10 babies need
                            help starting their engine. This course will turn you into the bridge between life and
                            breath.
                        </p>
                        <div class="mt-12 flex gap-4">
                            <button class="btn" data-on-click="nextSlide()">Enter Training <i
                                    class="fas fa-arrow-right"></i></button>
                        </div>
                    </div>
                    <div class="media-module">
                        <img src="../../assets/images/courses/NeonatalResuscitation/nrp_warmer.png"
                            alt="Resuscitation Bed">
                        <div
                            class="p-4 bg-gray-50 dark:bg-slate-800 text-center text-sm font-bold text-gray-500 italic">
                            Target: The Newborn Intensive Zone</div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Slide 2: Equipment (Photos) -->
    <div class="slide" id="slide2">
        <div class="container">
            <div class="header">
                <h1>Resuscitation Armory</h1>
                <p>Knowing Your Tools</p>
            </div>
            <div class="content">
                <h2 class="section-title">Essential Airway Arsenal</h2>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-8 mb-12">
                    <div class="media-module cursor-pointer" data-on-click="showDetails('airway')">
                        <img src="../../assets/images/courses/NeonatalResuscitation/nrp_airway.png" alt="Airway Tools">
                        <div class="p-4 bg-blue-600 text-white font-bold flex justify-between">
                            <span>The T-Piece & Mask</span>
                            <i class="fas fa-info-circle"></i>
                        </div>
                    </div>
                    <div class="media-module cursor-pointer" data-on-click="showDetails('intubation')">
                        <img src="../../assets/images/courses/NeonatalResuscitation/nrp_intubation.png"
                            alt="Intubation Set">
                        <div class="p-4 bg-indigo-600 text-white font-bold flex justify-between">
                            <span>Intubation Kit</span>
                            <i class="fas fa-info-circle"></i>
                        </div>
                    </div>
                </div>
                <div class="flex justify-between">
                    <button class="btn btn-secondary" data-on-click="prevSlide()">Back</button>
                    <button class="btn" data-on-click="nextSlide()">Monitoring <i
                            class="fas fa-arrow-right"></i></button>
                </div>
            </div>
        </div>
    </div>

    <!-- Slide 3: Monitoring (Photo) -->
    <div class="slide" id="slide3">
        <div class="container">
            <div class="header">
                <h1>Digital Oversight</h1>
                <p>Tracking Vital Response</p>
            </div>
            <div class="content">
                <div class="grid grid-cols-1 md:grid-cols-2 gap-12 items-center">
                    <div class="media-module">
                        <img src="../../assets/images/courses/NeonatalResuscitation/nrp_monitoring.png"
                            alt="HR Monitor">
                    </div>
                    <div>
                        <h2 class="section-title">The Heart of Data</h2>
                        <ul class="space-y-6">
                            <li
                                class="flex gap-4 p-4 border rounded-xl hover:bg-blue-50 dark:hover:bg-slate-800 transition">
                                <i class="fas fa-heart-pulse text-2xl text-red-500"></i>
                                <div><strong>Pre-ductal Monitoring:</strong> Always right hand or wrist.</div>
                            </li>
                            <li
                                class="flex gap-4 p-4 border rounded-xl hover:bg-blue-50 dark:hover:bg-slate-800 transition">
                                <i class="fas fa-wave-square text-2xl text-blue-500"></i>
                                <div><strong>ECG Leads:</strong> The fastest way to detect HR during CPR.</div>
                            </li>
                        </ul>
                    </div>
                </div>
                <div class="flex justify-between mt-12">
                    <button class="btn btn-secondary" data-on-click="prevSlide()">Back</button>
                    <button class="btn" data-on-click="nextSlide()">Initial Assessment <i
                            class="fas fa-arrow-right"></i></button>
                </div>
            </div>
        </div>
    </div>

    <!-- Slide 4: Interactive Assessment -->
    <div class="slide" id="slide4">
        <div class="container">
            <div class="header">
                <h1>Initial Assessment</h1>
                <p>Criteria for Immediate Action</p>
            </div>
            <div class="content">
                <div class="icon-grid">
                    <div class="icon-card" data-on-click="showDetails('term')">
                        <i class="fas fa-clock"></i>
                        <h3 class="text-2xl font-bold mb-2">Term?</h3>
                        <p class="text-gray-500">Was the baby born at term gestation?</p>
                    </div>
                    <div class="icon-card" data-on-click="showDetails('tone')">
                        <i class="fas fa-dumbbell"></i>
                        <h3 class="text-2xl font-bold mb-2">Tone?</h3>
                        <p class="text-gray-500">Does the baby have good muscle tone?</p>
                    </div>
                    <div class="icon-card" data-on-click="showDetails('breathing')">
                        <i class="fas fa-lungs"></i>
                        <h3 class="text-2xl font-bold mb-2">Breathing?</h3>
                        <p class="text-gray-500">Is the baby crying or breathing well?</p>
                    </div>
                </div>
                <div class="info-box">
                    <p class="text-lg font-bold"><i class="fas fa-exclamation-triangle text-amber-500 mr-2"></i> If "NO"
                        to any: Bring to the radiant warmer for the Initial Steps.</p>
                </div>
                <div class="flex justify-between">
                    <button class="btn btn-secondary" data-on-click="prevSlide()">Back</button>
                    <button class="btn" data-on-click="nextSlide()">Preparation <i
                            class="fas fa-arrow-right"></i></button>
                </div>
            </div>
        </div>
    </div>

    <!-- Slide 5: Preparation -->
    <div class="slide" id="slide5">
        <div class="container">
            <div class="header">
                <h1>Mission Briefing</h1>
                <p>Preparation & Equipment Check</p>
            </div>
            <div class="content">
                <h2 class="section-title">The 4 Pre-birth Questions</h2>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-12">
                    <div class="p-6 bg-blue-50 dark:bg-slate-800 rounded-2xl border border-blue-200">
                        <ul class="space-y-4">
                            <li class="flex items-center gap-3"><span
                                    class="w-8 h-8 rounded-full bg-blue-600 text-white flex items-center justify-center font-bold">1</span>
                                What is the expected gestational age?</li>
                            <li class="flex items-center gap-3"><span
                                    class="w-8 h-8 rounded-full bg-blue-600 text-white flex items-center justify-center font-bold">2</span>
                                Is the amniotic fluid clear?</li>
                            <li class="flex items-center gap-3"><span
                                    class="w-8 h-8 rounded-full bg-blue-600 text-white flex items-center justify-center font-bold">3</span>
                                Are there additional risk factors?</li>
                            <li class="flex items-center gap-3"><span
                                    class="w-8 h-8 rounded-full bg-blue-600 text-white flex items-center justify-center font-bold">4</span>
                                What is our umbilical cord management plan?</li>
                        </ul>
                    </div>
                    <div class="p-6 bg-indigo-50 dark:bg-slate-800 rounded-2xl border border-indigo-200">
                        <h3 class="font-bold mb-4 text-indigo-600"><i class="fas fa-clipboard-check mr-2"></i> Equipment
                            Check</h3>
                        <p class="text-sm">Verify Warmth, Airway, Ventilation, Oxygen, and Intubation components BEFORE
                            every delivery.</p>
                    </div>
                </div>
                <div class="flex justify-between">
                    <button class="btn btn-secondary" data-on-click="prevSlide()">Back</button>
                    <button class="btn" data-on-click="nextSlide()">The Golden Minute <i
                            class="fas fa-arrow-right"></i></button>
                </div>
            </div>
        </div>
    </div>

    <!-- Slide 6: The Golden Minute -->
    <div class="slide" id="slide6">
        <div class="container">
            <div class="header">
                <h1>The Golden Minute</h1>
                <p>A Life-Saving Deadline</p>
            </div>
            <div class="content text-center">
                <div class="mb-8"><i class="fas fa-stopwatch text-9xl text-amber-500 animate-pulse"></i></div>
                <h2 class="text-4xl font-black mb-6">60 Seconds to Success</h2>
                <p class="text-2xl text-gray-500 max-w-3xl mx-auto leading-relaxed">
                    The interval from birth to the initiation of positive-pressure ventilation (PPV) is known as the
                    <strong>Golden Minute</strong>. By 1 minute, the baby should have been assessed, warmed, and if
                    necessary, have started receiving PPV.
                </p>
                <div class="mt-12 flex justify-center gap-8">
                    <div class="p-8 border-4 border-amber-500 rounded-3xl">
                        <span class="text-5xl font-black">01:00</span>
                        <p class="font-bold mt-2 uppercase">Deadline for PPV</p>
                    </div>
                </div>
                <div class="flex justify-between mt-12">
                    <button class="btn btn-secondary" data-on-click="prevSlide()">Back</button>
                    <button class="btn" data-on-click="nextSlide()">Warm, Dry, Stimulate <i
                            class="fas fa-arrow-right"></i></button>
                </div>
            </div>
        </div>
    </div>

    <!-- Slide 7: Warm, Dry, Stimulate -->
    <div class="slide" id="slide7">
        <div class="container">
            <div class="header">
                <h1>Physical Preparation</h1>
                <p>Warmth and Awakening</p>
            </div>
            <div class="content">
                <h2 class="section-title">Initial Steps of Care</h2>
                <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                    <div class="p-8 bg-orange-50 dark:bg-slate-800 rounded-2xl text-center">
                        <i class="fas fa-fire-alt text-4xl text-orange-500 mb-4"></i>
                        <h3 class="font-bold text-xl mb-2">Warm</h3>
                        <p class="text-sm">Provide warmth under a radiant warmer. Keep towels pre-heated.</p>
                    </div>
                    <div class="p-8 bg-blue-50 dark:bg-slate-800 rounded-2xl text-center">
                        <i class="fas fa-tint-slash text-4xl text-blue-500 mb-4"></i>
                        <h3 class="font-bold text-xl mb-2">Dry</h3>
                        <p class="text-sm">Vigorously dry to prevent evaporative heat loss. Replace wet linen.</p>
                    </div>
                    <div class="p-8 bg-green-50 dark:bg-slate-800 rounded-2xl text-center">
                        <i class="fas fa-hand-sparkles text-4xl text-green-500 mb-4"></i>
                        <h3 class="font-bold text-xl mb-2">Stimulate</h3>
                        <p class="text-sm">Gently rub back or flick soles to encourage the first breath.</p>
                    </div>
                </div>
                <div class="info-box bg-slate-50 border-slate-300">
                    <p><strong>Positioning:</strong> Ensure the head is in the "sniffing" position to open the airway.
                        Suction the mouth then nose if obstructed by secretions.</p>
                </div>
                <div class="flex justify-between">
                    <button class="btn btn-secondary" data-on-click="prevSlide()">Back</button>
                    <button class="btn" data-on-click="nextSlide()">Heart Rate Assessment <i
                            class="fas fa-arrow-right"></i></button>
                </div>
            </div>
        </div>
    </div>

    <!-- Slide 8: Heart Rate Assessment -->
    <div class="slide" id="slide8">
        <div class="container">
            <div class="header">
                <h1>The Vital Pulse</h1>
                <p>Measuring Real Response</p>
            </div>
            <div class="content">
                <h2 class="section-title">How to Assess Heart Rate</h2>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-12">
                    <div class="icon-card">
                        <i class="fas fa-stethoscope"></i>
                        <h3 class="text-2xl font-bold mb-4">Auscultation</h3>
                        <p>Listen over the left side of the chest for 6 seconds, then multiply by 10. This is the most
                            accurate manual method.</p>
                    </div>
                    <div class="icon-card">
                        <i class="fas fa-bolt"></i>
                        <h3 class="text-2xl font-bold mb-4">ECG / Pulse Ox</h3>
                        <p>Use electronic monitoring if HR is not easily audible or if the baby requires PPV. ECG
                            provides the fastest feedback.</p>
                    </div>
                </div>
                <div class="mt-8 p-6 bg-red-600 text-white rounded-2xl font-black text-center text-2xl">
                    TARGET HR > 100 BPM
                </div>
                <div class="flex justify-between mt-12">
                    <button class="btn btn-secondary" data-on-click="prevSlide()">Back</button>
                    <button class="btn" data-on-click="nextSlide()">PPV Initiation <i
                            class="fas fa-arrow-right"></i></button>
                </div>
            </div>
        </div>
    </div>

    <!-- Slide 9: PPV Initiation -->
    <div class="slide" id="slide9">
        <div class="container">
            <div class="header">
                <h1>Ventilation First</h1>
                <p>Starting Positive Pressure</p>
            </div>
            <div class="content">
                <div class="grid grid-cols-1 md:grid-cols-2 gap-12 items-center">
                    <div>
                        <h2 class="section-title">Initiating PPV</h2>
                        <ul class="space-y-6 text-lg">
                            <li class="flex gap-4"><i class="fas fa-check-circle text-success"></i>
                                <strong>Indications:</strong> Apnea, Gasping, or HR &lt; 100 bpm.</li>
                            <li class="flex gap-4"><i class="fas fa-check-circle text-success"></i> <strong>Initial
                                    PIP:</strong> 20-25 cm H2O.</li>
                            <li class="flex gap-4"><i class="fas fa-check-circle text-success"></i>
                                <strong>Rate:</strong> 40-60 breaths per minute ("Breathe-two-three").</li>
                        </ul>
                        <div class="mt-8 p-4 bg-yellow-100 dark:bg-yellow-900 border-l-4 border-yellow-500 italic">
                            The most important step in neonatal resuscitation is effective ventilation of the lungs.
                        </div>
                    </div>
                    <div class="media-module">
                        <img src="../../assets/images/courses/NeonatalResuscitation/nrp_airway.png" alt="PPV Setup">
                        <div class="p-3 text-center text-sm font-bold bg-blue-600 text-white">T-Piece Resuscitator Setup
                        </div>
                    </div>
                </div>
                <div class="flex justify-between mt-12">
                    <button class="btn btn-secondary" data-on-click="prevSlide()">Back</button>
                    <button class="btn" data-on-click="nextSlide()">Corrective Steps <i
                            class="fas fa-arrow-right"></i></button>
                </div>
            </div>
        </div>
    </div>

    <!-- Slide 10: MR. SOPA -->
    <div class="slide" id="slide10">
        <div class="container">
            <div class="header">
                <h1>MR. SOPA</h1>
                <p>Ventilation Corrective Steps</p>
            </div>
            <div class="content">
                <h2 class="section-title">The Corrective Sequence</h2>
                <p class="mb-8">If the chest is not rising with PPV, perform these steps in order:</p>
                <div class="grid grid-cols-2 md:grid-cols-3 gap-4">
                    <div class="p-4 border-2 border-primary rounded-xl text-center bg-white dark:bg-slate-800 cursor-pointer hover:bg-blue-50 transition"
                        data-on-click="showDetails('mask')">
                        <span class="text-3xl font-black block text-primary">M</span> <strong>Mask Adjustment</strong>
                    </div>
                    <div class="p-4 border-2 border-primary rounded-xl text-center bg-white dark:bg-slate-800 cursor-pointer hover:bg-blue-50 transition"
                        data-on-click="showDetails('reposition')">
                        <span class="text-3xl font-black block text-primary">R</span> <strong>Reposition Head</strong>
                    </div>
                    <div class="p-4 border-2 border-primary rounded-xl text-center bg-white dark:bg-slate-800 cursor-pointer hover:bg-blue-50 transition"
                        data-on-click="showDetails('suction')">
                        <span class="text-3xl font-black block text-primary">S</span> <strong>Suction Airway</strong>
                    </div>
                    <div class="p-4 border-2 border-primary rounded-xl text-center bg-white dark:bg-slate-800 cursor-pointer hover:bg-blue-50 transition"
                        data-on-click="showDetails('open')">
                        <span class="text-3xl font-black block text-primary">O</span> <strong>Open Mouth</strong>
                    </div>
                    <div class="p-4 border-2 border-primary rounded-xl text-center bg-white dark:bg-slate-800 cursor-pointer hover:bg-blue-50 transition"
                        data-on-click="showDetails('pressure')">
                        <span class="text-3xl font-black block text-primary">P</span> <strong>Pressure Increase</strong>
                    </div>
                    <div class="p-4 border-2 border-primary rounded-xl text-center bg-white dark:bg-slate-800 cursor-pointer hover:bg-blue-50 transition"
                        data-on-click="showDetails('airway_alt')">
                        <span class="text-3xl font-black block text-primary">A</span> <strong>Alternative
                            Airway</strong>
                    </div>
                </div>
                <div class="flex justify-between mt-12">
                    <button class="btn btn-secondary" data-on-click="prevSlide()">Back</button>
                    <button class="btn" data-on-click="nextSlide()">Alternative Airways <i
                            class="fas fa-arrow-right"></i></button>
                </div>
            </div>
        </div>
    </div>

    <!-- Slide 11: Alternative Airways -->
    <div class="slide" id="slide11">
        <div class="container">
            <div class="header">
                <h1>Securing the Path</h1>
                <p>LMA and Intubation</p>
            </div>
            <div class="content">
                <div class="grid grid-cols-1 md:grid-cols-2 gap-12">
                    <div class="media-module">
                        <img src="../../assets/images/courses/NeonatalResuscitation/nrp_intubation.png"
                            alt="Intubation">
                    </div>
                    <div>
                        <h2 class="section-title">Beyond the Mask</h2>
                        <div class="space-y-6">
                            <div class="p-4 bg-indigo-50 dark:bg-slate-800 rounded-xl">
                                <h3 class="font-bold text-indigo-600 mb-2">Laryngeal Mask (LMA)</h3>
                                <p class="text-sm">Quick to insert. Excellent for "cannot intubate, cannot ventilate"
                                    scenarios in babies >34 weeks or >2000g.</p>
                            </div>
                            <div class="p-4 bg-blue-50 dark:bg-slate-800 rounded-xl">
                                <h3 class="font-bold text-blue-600 mb-2">Endotracheal Tube (ETT)</h3>
                                <p class="text-sm">The definitive airway. Required for chest compressions and prolonged
                                    ventilation. Size matches gestational age.</p>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="flex justify-between mt-12">
                    <button class="btn btn-secondary" data-on-click="prevSlide()">Back</button>
                    <button class="btn" data-on-click="nextSlide()">Targeted SpO2 <i
                            class="fas fa-arrow-right"></i></button>
                </div>
            </div>
        </div>
    </div>

    <!-- Slide 12: Targeted SpO2 -->
    <div class="slide" id="slide12">
        <div class="container">
            <div class="header">
                <h1>Oxygen Evolution</h1>
                <p>Targeted SpO2 Timeline</p>
            </div>
            <div class="content">
                <h2 class="section-title">Post-natal Oxygen Targets</h2>
                <p class="mb-4">It is normal for oxygen saturation to be low initially. Do NOT over-oxygenate.</p>
                <table class="timeline-table">
                    <thead>
                        <tr>
                            <th>Time Post-Birth</th>
                            <th>Target Pre-ductal SpO₂</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td>1 min</td>
                            <td>60% - 65%</td>
                        </tr>
                        <tr>
                            <td>2 min</td>
                            <td>65% - 70%</td>
                        </tr>
                        <tr>
                            <td>3 min</td>
                            <td>70% - 75%</td>
                        </tr>
                        <tr>
                            <td>4 min</td>
                            <td>75% - 80%</td>
                        </tr>
                        <tr>
                            <td>5 min</td>
                            <td>80% - 85%</td>
                        </tr>
                        <tr>
                            <td>10 min</td>
                            <td>85% - 95%</td>
                        </tr>
                    </tbody>
                </table>
                <div class="info-box bg-red-50 border-red-500">
                    <p class="text-red-700 font-bold">CAUTION: Supplemental oxygen should be titrated using air/oxygen
                        blender based on these targets to avoid oxidative injury.</p>
                </div>
                <div class="flex justify-between">
                    <button class="btn btn-secondary" data-on-click="prevSlide()">Back</button>
                    <button class="btn" data-on-click="nextSlide()">Chest Compressions <i
                            class="fas fa-arrow-right"></i></button>
                </div>
            </div>
        </div>
    </div>

    <!-- Slide 13: Chest Compressions -->
    <div class="slide" id="slide13">
        <div class="container">
            <div class="header">
                <h1>Critical Support</h1>
                <p>Chest Compressions (HR &lt; 60)</p>
            </div>
            <div class="content">
                <div class="grid grid-cols-1 md:grid-cols-2 gap-12 items-center">
                    <div>
                        <h2 class="section-title">The Call to Compress</h2>
                        <ul class="space-y-6">
                            <li class="p-4 bg-red-50 dark:bg-slate-800 rounded-xl border-l-4 border-red-600">
                                <strong>Indication:</strong> Heart Rate &lt; 60 bpm after at least 30 seconds of EFFECTIVE
                                    ventilation. </li>
                            <li class="p-4 bg-gray-50 dark:bg-slate-800 rounded-xl">
                                <strong>Preparation:</strong> FiO2 should be increased to 100% immediately when
                                compressions start.
                            </li>
                        </ul>
                    </div>
                    <div class="media-module">
                        <img src="../../assets/images/courses/NeonatalResuscitation/nrp_compressions.png"
                            alt="Compressions">
                    </div>
                </div>
                <div class="flex justify-between mt-12">
                    <button class="btn btn-secondary" data-on-click="prevSlide()">Back</button>
                    <button class="btn" data-on-click="nextSlide()">Compression Technique <i
                            class="fas fa-arrow-right"></i></button>
                </div>
            </div>
        </div>
    </div>

    <!-- Slide 14: Compression Mechanics -->
    <div class="slide" id="slide14">
        <div class="container">
            <div class="header">
                <h1>The Rhythm of Life</h1>
                <p>2-Thumb Technique & 3:1 Ratio</p>
            </div>
            <div class="content">
                <h2 class="section-title">Mechanical Precision</h2>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-12">
                    <div class="space-y-6">
                        <div class="icon-card">
                            <i class="fas fa-hand-holding-heart"></i>
                            <h3 class="font-bold">2-Thumb Technique</h3>
                            <p>Encircle the chest with both hands. Place thumbs on the lower third of the sternum.
                                Compress 1/3 of the AP diameter.</p>
                        </div>
                        <div class="icon-card">
                            <i class="fas fa-sync"></i>
                            <h3 class="font-bold">3:1 Coordination</h3>
                            <p>3 compressions and 1 breath every 2 seconds. "One-and-two-and-three-and-Breathe-and..."
                            </p>
                        </div>
                    </div>
                    <div
                        class="p-8 bg-blue-600 text-white rounded-3xl flex flex-col justify-center items-center text-center">
                        <span class="text-6xl font-black mb-4">90 / 30</span>
                        <p class="text-xl">90 Compressions and 30 Breaths per minute.</p>
                        <p class="mt-4 opacity-75">Total of 120 events per minute.</p>
                    </div>
                </div>
                <div class="flex justify-between mt-12">
                    <button class="btn btn-secondary" data-on-click="prevSlide()">Back</button>
                    <button class="btn" data-on-click="nextSlide()">Medications <i
                            class="fas fa-arrow-right"></i></button>
                </div>
            </div>
        </div>
    </div>

    <!-- Slide 15: Medications -->
    <div class="slide" id="slide15">
        <div class="container">
            <div class="header">
                <h1>Adrenergic Support</h1>
                <p>Epinephrine Integration</p>
            </div>
            <div class="content">
                <h2 class="section-title">The Power of Epinephrine</h2>
                <div class="info-box border-red-600 bg-red-50">
                    <p class="text-red-800"><strong>Indication:</strong> HR remains &lt; 60 bpm after 60 seconds of
                            coordinated compressions and ventilation with 100% O2.</p>
                </div>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                    <div class="p-6 border rounded-2xl">
                        <h3 class="font-bold text-lg mb-4 text-primary">IV / IO Route (Preferred)</h3>
                        <p class="text-2xl font-black mb-2">0.01 - 0.03 mg/kg</p>
                        <p class="text-sm opacity-75">(0.1 - 0.3 mL/kg of 1:10,000 concentration)</p>
                    </div>
                    <div class="p-6 border rounded-2xl">
                        <h3 class="font-bold text-lg mb-4 text-secondary">Endotracheal Route</h3>
                        <p class="text-2xl font-black mb-2">0.05 - 0.1 mg/kg</p>
                        <p class="text-sm opacity-75">(0.5 - 1.0 mL/kg of 1:10,000 concentration)</p>
                    </div>
                </div>
                <div class="flex justify-between mt-12">
                    <button class="btn btn-secondary" data-on-click="prevSlide()">Back</button>
                    <button class="btn" data-on-click="nextSlide()">Volume Expansion <i
                            class="fas fa-arrow-right"></i></button>
                </div>
            </div>
        </div>
    </div>

    <!-- Slide 16: Volume Expansion -->
    <div class="slide" id="slide16">
        <div class="container">
            <div class="header">
                <h1>Circulatory Restore</h1>
                <p>Fluids and Blood</p>
            </div>
            <div class="content">
                <h2 class="section-title">Managing Shock</h2>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-12 items-center">
                    <div>
                        <p class="text-xl mb-6">Consider volume expansion if there is suspected blood loss or the baby
                            appears in shock (pale, delayed capillary refill).</p>
                        <div class="p-6 bg-slate-100 dark:bg-slate-800 rounded-2xl">
                            <h3 class="font-bold mb-4">Recommended Fluids</h3>
                            <ul class="space-y-3">
                                <li class="flex items-center gap-2"><i class="fas fa-tint text-blue-500"></i> Normal
                                    Saline (0.9% NaCl)</li>
                                <li class="flex items-center gap-2"><i class="fas fa-vial text-red-500"></i> O-Negative
                                    Emergency Blood</li>
                            </ul>
                            <div class="mt-4 font-black text-xl text-primary">DOSE: 10 mL/kg over 5-10 mins</div>
                        </div>
                    </div>
                    <div class="media-module">
                        <i class="fas fa-faucet-drip text-[150px] text-blue-200 block text-center my-12"></i>
                    </div>
                </div>
                <div class="flex justify-between mt-12">
                    <button class="btn btn-secondary" data-on-click="prevSlide()">Back</button>
                    <button class="btn" data-on-click="nextSlide()">Post-Resus Care <i
                            class="fas fa-arrow-right"></i></button>
                </div>
            </div>
        </div>
    </div>

    <!-- Slide 17: Post-Resuscitation Care -->
    <div class="slide" id="slide17">
        <div class="container">
            <div class="header">
                <h1>Stabilization Phase</h1>
                <p>The STABLE Protocol</p>
            </div>
            <div class="content">
                <h2 class="section-title">Beyond Resuscitation</h2>
                <div class="grid grid-cols-2 md:grid-cols-3 gap-4 text-center">
                    <div class="p-4 bg-orange-100 dark:bg-orange-900 rounded-xl font-bold">SUGAR (Glucose)</div>
                    <div class="p-4 bg-blue-100 dark:bg-blue-900 rounded-xl font-bold">TEMPERATURE</div>
                    <div class="p-4 bg-green-100 dark:bg-green-900 rounded-xl font-bold">AIRWAY</div>
                    <div class="p-4 bg-red-100 dark:bg-red-900 rounded-xl font-bold">BLOOD PRESSURE</div>
                    <div class="p-4 bg-purple-100 dark:bg-purple-900 rounded-xl font-bold">LAB WORK</div>
                    <div class="p-4 bg-indigo-100 dark:bg-indigo-900 rounded-xl font-bold">EMOTIONAL SUPPORT</div>
                </div>
                <p class="mt-12 text-center text-lg italic text-gray-500">"Stabilization is just as important as the
                    initial resuscitation."</p>
                <div class="flex justify-between mt-12">
                    <button class="btn btn-secondary" data-on-click="prevSlide()">Back</button>
                    <button class="btn" data-on-click="nextSlide()">Umbilical Access <i
                            class="fas fa-arrow-right"></i></button>
                </div>
            </div>
        </div>
    </div>

    <!-- Slide 18: Umbilical Access -->
    <div class="slide" id="slide18">
        <div class="container">
            <div class="header">
                <h1>Vascular Gateway</h1>
                <p>Umbilical Venous Catheter (UVC)</p>
            </div>
            <div class="content">
                <div class="grid grid-cols-1 md:grid-cols-2 gap-12 items-center">
                    <div class="media-module">
                        <img src="../../assets/images/courses/NeonatalResuscitation/nrp_uvc.png" alt="UVC Insertion">
                    </div>
                    <div>
                        <h2 class="section-title">Emergency Access</h2>
                        <p class="text-lg leading-relaxed">The umbilical vein is the fastest route for medications and
                            fluids during a neonatal emergency.</p>
                        <div class="mt-8 space-y-4">
                            <div class="p-4 border-l-4 border-blue-500 bg-blue-50 dark:bg-slate-800">
                                <h4 class="font-bold">Insertion Depth</h4>
                                <p class="text-sm">Insert only until flashback of blood (usually 2-4 cm). Do NOT insert
                                    too deep to avoid hepatic injury.</p>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="flex justify-between mt-12">
                    <button class="btn btn-secondary" data-on-click="prevSlide()">Back</button>
                    <button class="btn" data-on-click="nextSlide()">Special Circumstances <i
                            class="fas fa-arrow-right"></i></button>
                </div>
            </div>
        </div>
    </div>

    <!-- Slide 19: Special Circumstances -->
    <div class="slide" id="slide19">
        <div class="container">
            <div class="header">
                <h1>Unique Challenges</h1>
                <p>Complexity in Care</p>
            </div>
            <div class="content">
                <h2 class="section-title">Anatomical Anomalies</h2>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                    <div class="icon-card">
                        <i class="fas fa-bacteria"></i>
                        <h3 class="font-bold">Choanal Atresia</h3>
                        <p>Obstruction of nasal passages. Baby is pink when crying, blue when quiet. Use oral airway or
                            ETT.</p>
                    </div>
                    <div class="icon-card">
                        <i class="fas fa-lungs-virus"></i>
                        <h3 class="font-bold">Diaphragmatic Hernia (CDH)</h3>
                        <p>Avoid mask ventilation (inflates stomach and compresses lungs). Intubate immediately at
                            birth.</p>
                    </div>
                </div>
                <div class="flex justify-between mt-12">
                    <button class="btn btn-secondary" data-on-click="prevSlide()">Back</button>
                    <button class="btn" data-on-click="nextSlide()">Ethics <i class="fas fa-arrow-right"></i></button>
                </div>
            </div>
        </div>
    </div>

    <!-- Slide 20: Ethics -->
    <div class="slide" id="slide20">
        <div class="container">
            <div class="header">
                <h1>The Moral Compass</h1>
                <p>Ethics & Resuscitative Limits</p>
            </div>
            <div class="content text-center">
                <h2 class="text-3xl font-bold mb-8">When to Stop?</h2>
                <div
                    class="max-w-3xl mx-auto p-12 bg-slate-50 dark:bg-slate-800 rounded-3xl border-2 border-dashed border-slate-300">
                    <p class="text-xl italic leading-relaxed">
                        NRP 8th Edition suggests that if there is no detectable heart rate after <strong>20
                            minutes</strong> of high-quality, effective resuscitation efforts (including ventilation,
                        compressions, and medications), the team should discuss the discontinuation of efforts.
                    </p>
                </div>
                <p class="mt-8 text-danger font-bold uppercase"><i class="fas fa-hands-helping mr-2"></i> Always involve
                    the parents in the decision-making process.</p>
                <div class="flex justify-between mt-12">
                    <button class="btn btn-secondary" data-on-click="prevSlide()">Back</button>
                    <button class="btn" data-on-click="nextSlide()">Therapeutic Hypothermia <i
                            class="fas fa-arrow-right"></i></button>
                </div>
            </div>
        </div>
    </div>

    <!-- Slide 21: Therapeutic Hypothermia -->
    <div class="slide" id="slide21">
        <div class="container">
            <div class="header">
                <h1>Neuro Protection</h1>
                <p>Cooling for Recovery</p>
            </div>
            <div class="content">
                <div class="grid grid-cols-1 md:grid-cols-2 gap-12 items-center">
                    <div>
                        <h2 class="section-title">Therapeutic Cooling</h2>
                        <p class="text-lg">For babies ≥36 weeks with moderate-to-severe HIE (Hypoxic-Ischemic
                            Encephalopathy), cooling reduces death and disability.</p>
                        <div class="info-box border-blue-400">
                            <ul class="space-y-4">
                                <li><strong>Target Temp:</strong> 33.5°C</li>
                                <li><strong>Duration:</strong> 72 Hours</li>
                                <li><strong>Start:</strong> Within 6 hours of birth</li>
                            </ul>
                        </div>
                    </div>
                    <div class="media-module">
                        <i
                            class="fas fa-snowflake text-[150px] text-blue-100 block text-center my-12 animate-spin-slow"></i>
                    </div>
                </div>
                <div class="flex justify-between">
                    <button class="btn btn-secondary" data-on-click="prevSlide()">Back</button>
                    <button class="btn" data-on-click="nextSlide()">Final Evaluation <i
                            class="fas fa-arrow-right"></i></button>
                </div>
            </div>
        </div>
    </div>

    <!-- Slide 22: Key Takeaways -->
    <div class="slide" id="slide22">
        <div class="container">
            <div class="header">
                <h1>NRP Mastery</h1>
                <p>Key Takeaways & Clinical Pearls</p>
            </div>
            <div class="content">
                <h2 class="section-title">Critical Success Factors</h2>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                    <div class="p-6 bg-blue-50 dark:bg-slate-800 rounded-2xl border-l-4 border-blue-600">
                        <h3 class="font-bold text-blue-800 dark:text-blue-300 mb-2">1. Ventilation is King</h3>
                        <p class="text-sm">Effective PPV is the single most important step. If HR doesn't rise, go back
                            to MR. SOPA immediately.</p>
                    </div>
                    <div class="p-6 bg-green-50 dark:bg-slate-800 rounded-2xl border-l-4 border-green-600">
                        <h3 class="font-bold text-green-800 dark:text-green-300 mb-2">2. Team Coordination</h3>
                        <p class="text-sm">Resuscitation is a team sport. Clear communication and role assignment are as
                            vital as technical skills.</p>
                    </div>
                    <div class="p-6 bg-amber-50 dark:bg-slate-800 rounded-2xl border-l-4 border-amber-600">
                        <h3 class="font-bold text-amber-800 dark:text-amber-300 mb-2">3. Thermal Protection</h3>
                        <p class="text-sm">Cold stress increases oxygen consumption and metabolic rate. Keep the "Warm"
                            in NRP.</p>
                    </div>
                    <div class="p-6 bg-red-50 dark:bg-slate-800 rounded-2xl border-l-4 border-red-600">
                        <h3 class="font-bold text-red-800 dark:text-red-300 mb-2">4. Targeted Oxygen</h3>
                        <p class="text-sm">Avoid hyperoxia. Titrate FiO2 to meet pre-ductal SpO2 targets over the first
                            10 minutes.</p>
                    </div>
                </div>
                <div class="flex justify-between mt-12">
                    <button class="btn btn-secondary" data-on-click="prevSlide()">Back</button>
                    <button class="btn" data-on-click="nextSlide()">Board Exam <i
                            class="fas fa-arrow-right"></i></button>
                </div>
            </div>
        </div>
    </div>

    <!-- Slide 23: References -->
    <div class="slide" id="slide23">
        <div class="container">
            <div class="header">
                <h1>Clinical Evidence</h1>
                <p>References and Guidelines</p>
            </div>
            <div class="content">
                <h2 class="section-title">Evidence-Based Practice</h2>
                <div class="grid grid-cols-1 gap-6">
                    <div class="p-6 bg-slate-50 border border-slate-200 rounded-2xl">
                        <h3 class="font-bold text-lg text-primary mb-2"><i class="fas fa-book-medical mr-2"></i>Primary
                            Guidelines</h3>
                        <ul class="space-y-4 text-gray-700">
                            <li><strong>American Academy of Pediatrics (AAP) and American Heart Association
                                    (AHA):</strong> Textbook of Neonatal Resuscitation, 8th Edition (2021).</li>
                            <li><strong>International Liaison Committee on Resuscitation (ILCOR):</strong> Neonatal Life
                                Support 2020 International Consensus on Cardiopulmonary Resuscitation and Emergency
                                Cardiovascular Care Science With Treatment Recommendations.</li>
                            <li><strong>European Resuscitation Council (ERC):</strong> Guidelines 2021: Newborn
                                resuscitation and support of transition of infants at birth.</li>
                        </ul>
                    </div>
                </div>
                <div class="flex justify-between mt-12">
                    <button class="btn btn-secondary" data-on-click="prevSlide()">Back</button>
                    <button class="btn" data-on-click="nextSlide()">Board Exam <i
                            class="fas fa-arrow-right"></i></button>
                </div>
            </div>
        </div>
    </div>

    <!-- Quiz Intro -->
    <div class="slide" id="slide24">
        <div class="container">
            <div class="header">
                <h1>Knowledge Verdict</h1>
                <p>Board Exam Simulation</p>
            </div>
            <div class="content text-center">
                <i class="fas fa-user-md text-9xl text-blue-500 mb-8 animate-pulse"></i>
                <h2 class="text-4xl font-black mb-4">Board Certification Ready?</h2>
                <p class="text-xl text-gray-500 mb-12">You've seen the tools and internalised the algorithm. Now prove
                    it.</p>
                <button class="btn text-2xl px-12 py-5" data-on-click="startQuiz()">Launch Quiz</button>
            </div>
        </div>
    </div>

    <!-- Quiz Display -->
    <div class="slide" id="slide25">
        <div class="container">
            <div class="header">
                <h1>Question <span id="q-num">1</span></h1>
                <p id="q-category">NRP Board Simulation</p>
            </div>
            <div class="content">
                <p id="q-text" class="text-3xl font-bold mb-12"></p>
                <div id="q-options"></div>
                <div class="flex justify-between mt-12">
                    <button class="btn hidden" id="q-next" data-on-click="nextQuestion()">Next Question <i
                            class="fas fa-arrow-right"></i></button>
                </div>
            </div>
        </div>
    </div>

    <!-- Results -->
    <div class="slide" id="slide26">
        <div class="container">
            <div class="header">
                <h1>Specialist Status</h1>
                <p>Final Performance Metric</p>
            </div>
            <div class="content text-center">
                <h2 id="score-msg" class="text-5xl font-black mb-8">Performance Score</h2>
                <div id="score-circle"
                    class="w-64 h-64 rounded-full border-[15px] border-blue-500 flex items-center justify-center mx-auto mb-12">
                    <span id="score-num" class="text-7xl font-black">0%</span>
                </div>
                <button class="btn" data-on-click="nextSlide()">Final Validation <i
                        class="fas fa-check-circle"></i></button>
            </div>
        </div>
    </div>

    <!-- Final -->
    <div class="slide" id="slide27">
        <div class="container">
            <div class="header">
                <h1>Course Complete</h1>
                <p>Official Validation Signature</p>
            </div>
            <div class="content text-center">
                <div class="bg-blue-600 text-white p-12 rounded-3xl shadow-2xl relative overflow-hidden">
                    <div class="absolute -top-10 -right-10 w-40 h-40 bg-white opacity-10 rounded-full"></div>
                    <i class="fas fa-certificate text-8xl mb-6"></i>
                    <h2 class="text-4xl font-bold mb-4">Certification Accomplished</h2>
                    <p class="text-xl mb-12">You are now proficient in the NRP 8th Edition core algorithms.</p>
                    <button
                        class="bg-white text-blue-600 font-black px-12 py-5 rounded-2xl text-2xl hover:bg-gray-100 transition"
                        data-on-click="handleCourseCompletion()">FINISH MISSION</button>
                </div>
            </div>
        </div>
    </div>

    <script nonce="<?php echo $cspNonce; ?>">
        let currentSlideNum = 1;
        const totalSlides = 27;
        let score = 0;
        let currentQ = 0;

        const quizData = [
            { q: "What is the targeted pre-ductal SpO₂ at 1 minute?", options: ["60-65%", "70-75%", "85-95%", "100%"], correct: 0 },
            { q: "In MR. SOPA, the 'S' stands for?", options: ["Stimulation", "Suction", "Specialist", "Supply"], correct: 1 },
            { q: "What is the compression ratio?", options: ["2:1", "15:2", "30:2", "3:1"], correct: 3 },
            { q: "First step if HR is < 100?", options: ["CPR", "PPV", "Epinephrine", "Admit"], correct: 1 },
            { q: "Where to place Pulse-Ox probe?", options: ["Right Hand", "Left Foot", "Ear", "Forehead"], correct: 0 },
            { q: "What is the initial PIP for a term baby?", options: ["10-15 cm H2O", "20-25 cm H2O", "30-35 cm H2O", "40-45 cm H2O"], correct: 1 },
            { q: "When should chest compressions begin?", options: ["HR < 100", "HR < 80", "HR < 60", "HR < 40"], correct: 2 },
            { q: "Recommended Epinephrine dose (IV/IO)?", options: ["0.01-0.03 mg/kg", "0.05-0.1 mg/kg", "0.5-1.0 mg/kg", "1.0 mg/kg"], correct: 0 },
            { q: "Target temperature for Therapeutic Hypothermia?", options: ["32.0°C", "33.5°C", "35.0°C", "37.0°C"], correct: 1 },
            { q: "How long should resuscitation effort continue if no HR?", options: ["5 mins", "10 mins", "15 mins", "20 mins"], correct: 3 }
        ];

        // NAVIGATION ENGINE
        function showSlide(n) {
            document.querySelectorAll('.slide').forEach(s => s.classList.remove('active'));
            const target = document.getElementById('slide' + n);
            if (target) {
                target.classList.add('active');
                currentSlideNum = n;
                updateProgress();
                window.scrollTo({ top: 0, behavior: 'smooth' });
            }
        }

        function updateProgress() {
            document.querySelector('.progress-fill').style.width = ((currentSlideNum - 1) / (totalSlides - 1)) * 100 + '%';
        }

        function nextSlide() { if (currentSlideNum < totalSlides) showSlide(currentSlideNum + 1); }
        function prevSlide() { if (currentSlideNum > 1) showSlide(currentSlideNum - 1); }

        // KEYBOARD ENGINE
        document.addEventListener('keydown', (e) => {
            if (e.target.tagName === 'INPUT' || e.target.tagName === 'TEXTAREA') return;
            if (e.key === 'ArrowRight' || e.key === 'ArrowDown' || e.key === ' ') { e.preventDefault(); nextSlide(); }
            if (e.key === 'ArrowLeft' || e.key === 'ArrowUp') { e.preventDefault(); prevSlide(); }
        });

        // INTERACTION ENGINE
        function showDetails(type) {
            const panel = document.getElementById('detailPanel');
            const content = document.getElementById('panelContent');
            let html = '';

            switch (type) {
                case 'airway':
                    html = '<h2 class="text-3xl font-black mb-6">Ventilation Tools</h2><p class="text-xl">The T-Piece resuscitator is the gold standard for delivering controlled PIP and PEEP. The mask must cover the chin, mouth, and nose without pressing on the eyes.</p>';
                    break;
                case 'intubation':
                    html = '<h2 class="text-3xl font-black mb-6">Intubation Mastery</h2><p class="text-xl">Standard Miller 0 or 1 blades are used. ETT should be marked for depth based on gestational age or nasal-tragus length + 1cm.</p>';
                    break;
                case 'term':
                    html = '<h2 class="text-3xl font-black mb-6">Gestation Check</h2><p class="text-xl">Term babies (>37 weeks) have better lung surfactant levels and physiological resilience compared to preterm infants.</p>';
                    break;
                case 'tone':
                    html = '<h2 class="text-3xl font-black mb-6">Muscle Tone</h2><p class="text-xl">Active movement and flexed extremities indicate good muscle tone. A limp baby requires immediate intervention.</p>';
                    break;
                case 'breathing':
                    html = '<h2 class="text-3xl font-black mb-6">Respiratory Effort</h2><p class="text-xl">A vigorous cry is the best sign of effective breathing. Gasping or apnea indicates the need for PPV.</p>';
                    break;
                case 'mask':
                    html = '<h2 class="text-3xl font-black mb-6">Mask Adjustment</h2><p class="text-xl">Ensure a tight seal between the mask and face. Lift the jaw forward into the mask; do not press the mask onto the face.</p>';
                    break;
                case 'reposition':
                    html = '<h2 class="text-3xl font-black mb-6">Reposition Head</h2><p class="text-xl">Ensure the head is in the "sniffing" position. Placing a small towel under the shoulders can help maintain this position in newborns.</p>';
                    break;
                case 'suction':
                    html = '<h2 class="text-3xl font-black mb-6">Suction Airway</h2><p class="text-xl">Suction only if secretions are obstructing the airway or interfering with ventilation. Routine mouth-and-nose suctioning is not required for a vigorous newborn.</p>';
                    break;
                case 'open':
                    html = '<h2 class="text-3xl font-black mb-6">Open Mouth</h2><p class="text-xl">Gently open the baby\'s mouth and lift the jaw forward to ensure the airway is not obstructed by the tongue.</p>';
                    break;
                case 'pressure':
                    html = '<h2 class="text-3xl font-black mb-6">Pressure Increase</h2><p class="text-xl">Increase pressure in increments of 5 cm H2O until chest rise is achieved, up to a maximum of 40 cm H2O.</p>';
                    break;
                case 'airway_alt':
                    html = '<h2 class="text-3xl font-black mb-6">Alternative Airway</h2><p class="text-xl">If chest rise is not achieved after all steps, consider a laryngeal mask or endotracheal intubation.</p>';
                    break;
            }

            if (html) {
                content.innerHTML = html;
                panel.classList.add('active');
            }
        }

        function closePanel() { document.getElementById('detailPanel').classList.remove('active'); }

        // QUIZ ENGINE
        function startQuiz() { currentQ = 0; score = 0; showSlide(25); loadQuestion(); }
        function loadQuestion() {
            const data = quizData[currentQ];
            document.getElementById('q-num').innerText = currentQ + 1;
            document.getElementById('q-text').innerText = data.q;
            document.getElementById('q-next').classList.add('hidden');
            const optDiv = document.getElementById('q-options');
            optDiv.innerHTML = '';
            data.options.forEach((opt, idx) => {
                const b = document.createElement('div');
                b.className = 'quiz-option';
                b.innerText = opt;
                b.onclick = () => selectOption(b, idx);
                optDiv.appendChild(b);
            });
        }

        function selectOption(el, idx) {
            const data = quizData[currentQ];
            const opts = document.querySelectorAll('.quiz-option');
            opts.forEach(o => o.onclick = null);
            if (idx === data.correct) { el.classList.add('correct'); score++; }
            else { el.classList.add('incorrect'); opts[data.correct].classList.add('correct'); }
            document.getElementById('q-next').classList.remove('hidden');
        }

        function nextQuestion() {
            currentQ++;
            if (currentQ < quizData.length) loadQuestion();
            else showResults();
        }

        function showResults() {
            showSlide(26);
            const p = Math.round((score / quizData.length) * 100);
            document.getElementById('score-num').innerText = p + '%';
        }

        function handleCourseCompletion() {
            const courseId = <?php echo $courseId; ?>;
            const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content');
            if (typeof window.markCourseAsCompleted === 'function') {
                window.markCourseAsCompleted(courseId, csrfToken);
            } else {
                window.location.href = "../../student/courses.php";
            }
        }
    </script>
</body>

</html>
