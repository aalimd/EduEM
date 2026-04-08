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


// Course configuration
$courseTitle = 'Procedural Sedation & Analgesia';
$courseSubtitle = 'Clinical Excellence in Emergency Practice';
$courseId = (int) ($course_id ?? 0);
$authorName = 'AAliMD';
$courseYear = '2026';
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo htmlspecialchars($courseTitle); ?></title>
    <!-- Font Awesome 6.5.1 -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="../../css/tailwind.min.css">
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
            display: flex;
            flex-direction: column;
            min-height: 80vh;
            margin: auto;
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
            flex-grow: 1;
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

        .grid-2 {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 2rem;
        }

        .grid-3 {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 2rem;
        }

        .card {
            background: white;
            padding: 2.5rem;
            border-radius: 20px;
            border: 1px solid #e2e8f0;
            transition: all 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275);
            position: relative;
            overflow: hidden;
        }

        .dark-mode .card {
            background: #1e293b;
            border-color: #334155;
        }

        .card:hover {
            transform: translateY(-5px);
            box-shadow: 0 15px 30px rgba(0, 0, 0, 0.05);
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
            text-align: center;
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

        .highlight-box {
            background: #f8fafc;
            border-radius: 12px;
            padding: 1.5rem;
            margin: 1.5rem 0;
            border-left: 5px solid var(--primary);
        }

        .dark-mode .highlight-box {
            background: #1e293b;
            border-color: var(--primary-light);
        }

        .highlight-box.warning {
            border-left-color: var(--warning);
            background: #fffbeb;
        }

        .dark-mode .highlight-box.warning {
            background: rgba(245, 158, 11, 0.1);
        }

        .highlight-box.danger {
            border-left-color: var(--danger);
            background: #fef2f2;
        }

        .dark-mode .highlight-box.danger {
            background: rgba(239, 68, 68, 0.1);
        }

        .highlight-box.success {
            border-left-color: var(--success);
            background: #f0fdf4;
        }

        .dark-mode .highlight-box.success {
            background: rgba(16, 185, 129, 0.1);
        }

        .nav-buttons {
            display: flex;
            justify-content: space-between;
            padding: 2rem 4rem;
            background: rgba(0, 0, 0, 0.02);
            border-top: 1px solid rgba(0, 0, 0, 0.05);
        }

        .btn {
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
            background: var(--primary);
            color: white;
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
            gap: 1rem;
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

        .option-letter {
            width: 32px;
            height: 32px;
            background: rgba(255, 255, 255, 0.2);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: 700;
            flex-shrink: 0;
        }
    </style>

    <script nonce="<?php echo $cspNonce; ?>" src="../../assets/course_event_runtime.js?v=2" defer></script>
</head>

<body>
    <div class="progress-bar">
        <div class="progress-fill"></div>
    </div>

    <!-- Slide 1: Welcome -->
    <div class="slide active" id="slide1">
        <div class="container">
            <div class="header">
                <h1 class="animate-bounce"><i class="fas fa-syringe"></i> <?php echo htmlspecialchars($courseTitle); ?>
                </h1>
                <p><?php echo htmlspecialchars($courseSubtitle); ?></p>
            </div>
            <div class="content">
                <div class="grid grid-cols-1 md:grid-cols-2 gap-12 items-center">
                    <div>
                        <h2 class="section-title">Mastering Sedation</h2>
                        <p class="text-xl leading-relaxed text-gray-600 dark:text-gray-300">
                            Effective procedural sedation is an art form that balances patient comfort with clinical
                            safety.
                            This course provides the essential toolkit for emergency and acute care practitioners.
                        </p>
                        <div class="mt-8 flex gap-4">
                            <button class="btn" data-on-click="nextSlide()">Begin Training <i
                                    class="fas fa-arrow-right"></i></button>
                        </div>
                    </div>
                    <div class="icon-grid" style="margin: 0;">
                        <div class="icon-card">
                            <i class="fas fa-shield-halved"></i>
                            <h3 class="text-xl font-bold">Safety First</h3>
                            <p class="text-sm">Risk stratification & Prep</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Slide 2: Objectives -->
    <div class="slide" id="slide2">
        <div class="container">
            <div class="header">
                <h1>Educational Objectives</h1>
                <p>Learning Milestones</p>
            </div>
            <div class="content">
                <h2 class="section-title">Course Goals</h2>
                <div class="grid-2">
                    <div class="icon-card">
                        <i class="fas fa-user-check"></i>
                        <h3 class="font-bold text-xl mb-3">Risk Assessment</h3>
                        <p class="text-sm text-gray-600">Master ASA and Mallampati stratification.</p>
                    </div>
                    <div class="icon-card">
                        <i class="fas fa-flask-vial"></i>
                        <h3 class="font-bold text-xl mb-3">Pharmacology</h3>
                        <p class="text-sm text-gray-600">Select the right agent for the right patient.</p>
                    </div>
                </div>
                <div class="highlight-box mt-8">
                    <p class="font-bold text-center"><i class="fas fa-award text-blue-500 mr-2"></i> Elevate your
                        practice with evidence-based sedation strategies.</p>
                </div>
                <div class="nav-buttons">
                    <button class="btn btn-secondary" data-on-click="prevSlide()">Back</button>
                    <button class="btn" data-on-click="nextSlide()">Continue <i class="fas fa-arrow-right"></i></button>
                </div>
            </div>
        </div>
    </div>

    <!-- Slide 3: Definitions -->
    <div class="slide" id="slide3">
        <div class="container">
            <div class="header">
                <h1>Foundations: Definitions</h1>
                <p>PSA vs. General Anesthesia</p>
            </div>
            <div class="content">
                <h2 class="section-title">Clarifying Key Terms</h2>
                <div class="grid-2">
                    <div class="icon-card">
                        <i class="fas fa-book-medical"></i>
                        <h3 class="font-bold text-xl mb-3">PSA Definition</h3>
                        <p class="text-sm">A technique using sedatives to tolerate unpleasant procedures while
                            maintaining cardiorespiratory function.</p>
                    </div>
                    <div class="icon-card">
                        <i class="fas fa-brain-circuit"></i>
                        <h3 class="font-bold text-xl mb-3">Dissociative Sedation</h3>
                        <p class="text-sm">A "trance-like" state (Ketamine) where the patient is detached from their
                            environment without losing airway reflexes.</p>
                    </div>
                </div>
                <div class="highlight-box success mt-8">
                    <p class="font-bold"><i class="fas fa-check-double mr-2"></i> Goal: Analgesia & anxiolysis while
                        preserving airway reflexes.</p>
                </div>
                <div class="nav-buttons">
                    <button class="btn btn-secondary" data-on-click="prevSlide()">Back</button>
                    <button class="btn" data-on-click="nextSlide()">Continue <i class="fas fa-arrow-right"></i></button>
                </div>
            </div>
        </div>
    </div>

    <!-- Slide 4: Continuum of Sedation -->
    <div class="slide" id="slide4">
        <div class="container">
            <div class="header">
                <h1>Continuum of Sedation</h1>
                <p>ASA Physical Status Classification</p>
            </div>
            <div class="content">
                <h2 class="section-title">The Four Stages</h2>
                <div class="overflow-x-auto">
                    <table class="w-full text-left bg-gray-50 rounded-lg">
                        <thead class="bg-primary text-white">
                            <tr>
                                <th class="p-4">Level</th>
                                <th class="p-4">Responsive</th>
                                <th class="p-4">Airway</th>
                                <th class="p-4">Ventilation</th>
                            </tr>
                        </thead>
                        <tbody class="text-sm">
                            <tr class="border-b">
                                <td class="p-4 font-bold">Minimal (Anxiolysis)</td>
                                <td class="p-4">Normal to voice</td>
                                <td class="p-4">Unaffected</td>
                                <td class="p-4">Unaffected</td>
                            </tr>
                            <tr class="border-b bg-white">
                                <td class="p-4 font-bold">Moderate (Conscious)</td>
                                <td class="p-4">Purposeful to touch</td>
                                <td class="p-4">No intervention</td>
                                <td class="p-4">Adequate</td>
                            </tr>
                            <tr class="border-b">
                                <td class="p-4 font-bold text-warning">Deep Sedation</td>
                                <td class="p-4">Purposeful to pain</td>
                                <td class="p-4">May need help</td>
                                <td class="p-4">May be impaired</td>
                            </tr>
                            <tr class="bg-red-50">
                                <td class="p-4 font-bold text-danger">General Anesthesia</td>
                                <td class="p-4">Unarousable</td>
                                <td class="p-4">Frequent interventions</td>
                                <td class="p-4">Frequently inadequate</td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
            <div class="nav-buttons">
                <button class="btn btn-secondary" data-on-click="prevSlide()">Back</button>
                <button class="btn btn-primary" data-on-click="nextSlide()">Continue</button>
            </div>
        </div>
    </div>

    <!-- Slide 5: Pre-Sedation Evaluation -->
    <div class="slide" id="slide5">
        <div class="container">
            <div class="header">
                <h1>Pre-Sedation Evaluation</h1>
                <p>History & Physical (H&P) Essentials</p>
            </div>
            <div class="content">
                <h2 class="section-title">Patient Assessment</h2>
                <div class="grid-2">
                    <div class="icon-card">
                        <i class="fas fa-list-check"></i>
                        <h4 class="font-bold mb-3">AMPLE History</h4>
                        <ul class="text-xs text-left space-y-2">
                            <li>• <b>A:</b> Allergies</li>
                            <li>• <b>M:</b> Medications (sedatives/opiates)</li>
                            <li>• <b>P:</b> Past medical history (OSA, COPD)</li>
                            <li>• <b>L:</b> Last oral intake (NPO)</li>
                            <li>• <b>E:</b> Events leading to procedure</li>
                        </ul>
                    </div>
                    <div class="icon-card">
                        <i class="fas fa-stethoscope"></i>
                        <h4 class="font-bold mb-3">Focused Physical</h4>
                        <ul class="text-xs text-left space-y-2">
                            <li>• Baseline Vitals & SpO2</li>
                            <li>• Heart and Lung auscultation</li>
                            <li>• <b>Airway Assessment:</b> LEMON rule</li>
                            <li>• Baseline Mental Status</li>
                        </ul>
                    </div>
                </div>
                <div class="nav-buttons mt-8">
                    <button class="btn btn-secondary" data-on-click="prevSlide()">Back</button>
                    <button class="btn" data-on-click="nextSlide()">Risk Strat <i
                            class="fas fa-arrow-right"></i></button>
                </div>
            </div>
        </div>
    </div>

    <!-- Slide 6: Risk Stratification - ASA -->
    <div class="slide" id="slide6">
        <div class="container">
            <div class="header">
                <h1>Risk Stratification</h1>
                <p>ASA Physical Status Classification</p>
            </div>
            <div class="content">
                <h2 class="section-title">ASA Classification System</h2>
                <div class="grid-2">
                    <div class="card bg-green-50 border-green-200">
                        <h4 class="font-bold">ASA I & II</h4>
                        <p class="text-sm text-gray-700 mt-1">Healthy or mild systemic disease. Safest for ED sedation.
                        </p>
                    </div>
                    <div class="card bg-yellow-50 border-yellow-200">
                        <h4 class="font-bold">ASA III</h4>
                        <p class="text-sm text-gray-700 mt-1">Severe systemic disease. Risk significantly increases.
                            Careful evaluation needed.</p>
                    </div>
                    <div class="card bg-red-50 border-red-200 col-span-2 mt-4">
                        <h4 class="font-bold">ASA IV & V</h4>
                        <p class="text-sm text-gray-700 mt-1">Life-threatening disease or moribund state. PSA is
                            extremely high risk; consider alternate strategies or operating room context.</p>
                    </div>
                </div>
                <div class="highlight-box warning mt-8">
                    <p><b>Note:</b> Addition of "E" to any class indicates an Emergency procedure (e.g., ASA IIIE).</p>
                </div>
            </div>
            <div class="nav-buttons">
                <button class="btn btn-secondary" data-on-click="prevSlide()">Back</button>
                <button class="btn btn-primary" data-on-click="nextSlide()">Continue</button>
            </div>
        </div>
    </div>

    <!-- Slide 7: Mallampati Score -->
    <div class="slide" id="slide7">
        <div class="container">
            <div class="header">
                <h1>Airway Assessment</h1>
                <p>The Mallampati Classification</p>
            </div>
            <div class="content">
                <h2 class="section-title">Predicting Difficult Intubation/Ventilation</h2>
                <center>
                    <div class="grid-2 max-w-2xl">
                        <div class="card text-center">
                            <h3 class="font-bold text-2xl">Class I & II</h3>
                            <p>Uvula visible. Generally simple to bag/intubate.</p>
                        </div>
                        <div class="card text-center border-orange-500">
                            <h3 class="font-bold text-2xl text-orange-600">Class III & IV</h3>
                            <p>Uvula partially or NOT visible. High risk for airway obstruction.</p>
                        </div>
                    </div>
                </center>
                <div class="highlight-box mt-8">
                    <h4 class="font-bold mb-2">Remember: LEMON Mnemonic</h4>
                    <p class="text-sm"><b>L</b>ook externally, <b>E</b>valuate 3-3-2 rule, <b>M</b>allampati,
                        <b>O</b>bstruction, <b>N</b>eck mobility.
                    </p>
                </div>
            </div>
            <div class="nav-buttons">
                <button class="btn btn-secondary" data-on-click="prevSlide()">Back</button>
                <button class="btn btn-primary" data-on-click="nextSlide()">Continue</button>
            </div>
        </div>
    </div>

    <!-- Slide 8: Fasting Guidelines (NPO) -->
    <div class="slide" id="slide8">
        <div class="container">
            <div class="header">
                <h1>Fasting Guidelines</h1>
                <p>NPO Status in the ED</p>
            </div>
            <div class="content">
                <h2 class="section-title">Risk of Aspiration vs. Procedure Urgency</h2>
                <div class="card mb-6">
                    <p class="text-lg">Modern ACEP guidelines state that <b>recent food intake is NOT a
                            contraindication</b> to PSA, but it should be factored into the risk stratification.</p>
                </div>
                <div class="grid-2">
                    <div class="icon-card"><i class="fas fa-glass-water"></i>
                        <h4 class="font-bold">2 Hours</h4>
                        <p>Clear liquids (Water, Juice no pulp)</p>
                    </div>
                    <div class="icon-card"><i class="fas fa-utensils"></i>
                        <h4 class="font-bold">6 Hours</h4>
                        <p>Light meal / Solids</p>
                    </div>
                </div>
                <div class="highlight-box warning mt-8">
                    <p>For emergence/critical procedures, do not delay PSA based solely on NPO status if the clinical
                        benefits of sedation outweigh the aspiration risk.</p>
                </div>
                <div class="nav-buttons mt-8">
                    <button class="btn btn-secondary" data-on-click="prevSlide()">Back</button>
                    <button class="btn" data-on-click="nextSlide()">Preparation <i
                            class="fas fa-arrow-right"></i></button>
                </div>
            </div>
        </div>
    </div>

    <!-- Slide 9: Preparation - SOAP ME -->
    <div class="slide" id="slide9">
        <div class="container">
            <div class="header">
                <h1>Preparation Rituals</h1>
                <p>The SOAP ME Mnemonic</p>
            </div>
            <div class="content">
                <h2 class="section-title">Standardized Setup</h2>
                <div class="grid-2">
                    <div class="space-y-3">
                        <div class="card p-4 hover:shadow-md transition-shadow"><b>S - Suction:</b> Functional, under
                            pillow</div>
                        <div class="card p-4 hover:shadow-md transition-shadow"><b>O - Oxygen:</b> Mask, nasal cannula,
                            BVM</div>
                        <div class="card p-4 hover:shadow-md transition-shadow"><b>A - Airway:</b> OPA, NPA, LMA,
                            ET-Tube</div>
                    </div>
                    <div class="space-y-3">
                        <div class="card p-4 hover:shadow-md transition-shadow"><b>P - Pharmacy:</b> Sedative +
                            Resuscitation meds</div>
                        <div class="card p-4 hover:shadow-md transition-shadow"><b>M - Monitoring:</b> Pulse-ox, BP,
                            EKG, CO2</div>
                        <div class="card p-4 hover:shadow-md transition-shadow"><b>E - Equipment:</b> BVM, Laryngoscope,
                            Monitor</div>
                    </div>
                </div>
                <div class="nav-buttons mt-8">
                    <button class="btn btn-secondary" data-on-click="prevSlide()">Back</button>
                    <button class="btn" data-on-click="nextSlide()">Drug Selection <i
                            class="fas fa-arrow-right"></i></button>
                </div>
            </div>
        </div>
    </div>

    <!-- Slide 10: Pharmacology - Introduction -->
    <div class="slide" id="slide10">
        <div class="container">
            <div class="header">
                <h1>Pharmacology Toolbox</h1>
                <p>Choosing the Right Agent</p>
            </div>
            <div class="content">
                <h2 class="section-title">The Ideal Sedative</h2>
                <div class="icon-grid">
                    <div class="icon-card"><i class="fas fa-bolt"></i>
                        <h4 class="font-bold">Onset</h4>
                        <p class="text-xs">Rapid (&lt; 60s)</p>
                    </div>
                    <div class="icon-card"><i class="fas fa-hourglass-start"></i>
                        <h4 class="font-bold">Duration</h4>
                        <p class="text-xs">Short (10-15m)</p>
                    </div>
                    <div class="icon-card"><i class="fas fa-heart-circle-check"></i>
                        <h4 class="font-bold">Stable</h4>
                        <p class="text-xs">Hemodynamically neutral</p>
                    </div>
                </div>
                <div class="nav-buttons">
                    <button class="btn btn-secondary" data-on-click="prevSlide()">Back</button>
                    <button class="btn" data-on-click="nextSlide()">Ketamine <i class="fas fa-arrow-right"></i></button>
                </div>
            </div>
        </div>
    </div>

    <!-- Slide 11: Agent Profile - Ketamine -->
    <div class="slide" id="slide11">
        <div class="container">
            <div class="header">
                <h1>The Specialist: Ketamine</h1>
                <p>Dissociative Sedation King</p>
            </div>
            <div class="content">
                <h2 class="section-title">Mechanism: NMDA Antagonist</h2>
                <div class="grid-2">
                    <div class="icon-card">
                        <i class="fas fa-syringe"></i>
                        <h4 class="font-bold text-primary">Dosing (IV)</h4>
                        <p class="text-3xl font-extrabold mb-1">1 - 1.5 mg/kg</p>
                        <p class="text-xs text-gray-400">Onset: 60s | Duration: 15m</p>
                    </div>
                    <div class="icon-card">
                        <i class="fas fa-shield-heart"></i>
                        <h4 class="font-bold text-success">Clinical Profile</h4>
                        <ul class="text-xs text-left mt-2 space-y-1">
                            <li>• Preserves Airway Reflexes</li>
                            <li>• Spontaneous Ventilation</li>
                            <li>• Hemodynamic stability (↑ BP)</li>
                            <li>• Profound Analgesia</li>
                        </ul>
                    </div>
                </div>
                <div class="highlight-box warning mt-8">
                    <p class="text-sm"><b>Emergence:</b> Vivid dreams in 10-20% of adults. Manage with low-dose
                        benzodiazepines if distressing.</p>
                </div>
                <div class="nav-buttons mt-8">
                    <button class="btn btn-secondary" data-on-click="prevSlide()">Back</button>
                    <button class="btn" data-on-click="nextSlide()">Propofol <i class="fas fa-arrow-right"></i></button>
                </div>
            </div>
        </div>
    </div>

    <!-- Slide 12: Agent Profile - Propofol -->
    <div class="slide" id="slide12">
        <div class="container">
            <div class="header">
                <h1>The Fast Favorite: Propofol</h1>
                <p>Ultra-Short Acting Hypnotic</p>
            </div>
            <div class="content">
                <h2 class="section-title">Mechanism: GABA Agonist</h2>
                <div class="grid-2">
                    <div class="icon-card">
                        <i class="fas fa-clock-rotate-left"></i>
                        <h4 class="font-bold text-primary">Dosing (IV)</h4>
                        <p class="text-3xl font-extrabold mb-1">0.5 - 1 mg/kg</p>
                        <p class="text-xs text-gray-400">Titrate 10-20mg every 60s</p>
                    </div>
                    <div class="icon-card">
                        <i class="fas fa-triangle-exclamation"></i>
                        <h4 class="font-bold text-danger">High Maintenance</h4>
                        <ul class="text-xs text-left mt-2 space-y-1">
                            <li>• <b>Hypotension:</b> Vasodilator</li>
                            <li>• <b>Apnea:</b> Respiratory depression</li>
                            <li>• <b>No Analgesia:</b> Use for imaging/settings without pain</li>
                        </ul>
                    </div>
                </div>
                <div class="highlight-box danger mt-8">
                    <p class="text-sm"><b>Airway Warning:</b> Propofol has a narrow therapeutic window. Have BVM and
                        Suction ready at the bedside.</p>
                </div>
                <div class="nav-buttons mt-8">
                    <button class="btn btn-secondary" data-on-click="prevSlide()">Back</button>
                    <button class="btn" data-on-click="nextSlide()">Etomidate <i
                            class="fas fa-arrow-right"></i></button>
                </div>
            </div>
        </div>
    </div>

    <!-- Slide 13: Agent Profile - Etomidate -->
    <div class="slide" id="slide13">
        <div class="container">
            <div class="header">
                <h1>The Stable Choice: Etomidate</h1>
                <p>Hemodynamically Neutral Hypnotic</p>
            </div>
            <div class="content">
                <h2 class="section-title">Ideal for Unstable Patients</h2>
                <div class="grid-2">
                    <div class="icon-card">
                        <i class="fas fa-heart-pulse"></i>
                        <h4 class="font-bold">Dosing (IV)</h4>
                        <p class="text-3xl font-extrabold">0.1 - 0.15 mg/kg</p>
                        <p class="text-xs text-gray-400">Duration: 5-10m</p>
                    </div>
                    <div class="icon-card">
                        <i class="fas fa-star-of-life"></i>
                        <h4 class="font-bold">Advantages</h4>
                        <ul class="text-xs text-left mt-2 space-y-1">
                            <li>• Zero Effect on Blood Pressure</li>
                            <li>• No Histamine Release</li>
                            <li>• Perfect for Cardioversions</li>
                        </ul>
                    </div>
                </div>
                <div class="highlight-box warning mt-8">
                    <p class="text-sm"><b>Myoclonus:</b> Brief muscle twitching occurs in 30%. Not a seizure, but warn
                        the procedure team.</p>
                </div>
                <div class="nav-buttons mt-8">
                    <button class="btn btn-secondary" data-on-click="prevSlide()">Back</button>
                    <button class="btn" data-on-click="nextSlide()">Balanced Trio <i
                            class="fas fa-arrow-right"></i></button>
                </div>
            </div>
        </div>
    </div>

    <!-- Slide 14: Agent Profile - Midazolam/Fentanyl -->
    <div class="slide" id="slide14">
        <div class="container">
            <div class="header">
                <h1>Traditional Duo: Midaz & Fentanyl</h1>
                <p>The "Balanced" Technique</p>
            </div>
            <div class="content">
                <h2 class="section-title">Synergistic Combination</h2>
                <div class="grid-2">
                    <div class="icon-card">
                        <i class="fas fa-droplet text-red-500"></i>
                        <h4 class="font-bold">Fentanyl (1 mcg/kg)</h4>
                        <p class="text-xs text-left mt-2">• Rapid onset Analgesia<br>• Risk: Chest wall rigidity
                            (rare)<br>• Profound respiratory depression</p>
                    </div>
                    <div class="icon-card">
                        <i class="fas fa-pills text-blue-500"></i>
                        <h4 class="font-bold">Midazolam (0.02 mg/kg)</h4>
                        <p class="text-xs text-left mt-2">• Amnesia & Anxiolysis<br>• Risk: Prolonged recovery<br>•
                            Paradoxical agitation possible</p>
                    </div>
                </div>
                <div class="highlight-box danger mt-8">
                    <p class="text-sm"><b>The 1+1=3 Rule:</b> Combining benzodiazepines and opioids significantly
                        increases the risk of respiratory depression compared to either drug alone.</p>
                </div>
                <div class="nav-buttons mt-8">
                    <button class="btn btn-secondary" data-on-click="prevSlide()">Back</button>
                    <button class="btn" data-on-click="nextSlide()">Ketofol <i class="fas fa-arrow-right"></i></button>
                </div>
            </div>
        </div>
    </div>

    <!-- Slide 15: Agent Profile - Ketofol -->
    <div class="slide" id="slide15">
        <div class="container">
            <div class="header">
                <h1>The Hybrid: Ketofol</h1>
                <p>Ketamine + Propofol Synergy</p>
            </div>
            <div class="content">
                <h2 class="section-title">Best of Both Worlds</h2>
                <div class="card text-center mb-8">
                    <p class="text-lg font-semibold">Combining <b>Ketamine</b> and <b>Propofol</b> to offset each
                        other's side effects.</p>
                </div>
                <div class="icon-grid">
                    <div class="icon-card"><i class="fas fa-arrow-up text-green-500"></i>
                        <p class="text-xs">Ketamine keeps BP up</p>
                    </div>
                    <div class="icon-card"><i class="fas fa-arrow-down text-blue-500"></i>
                        <p class="text-xs">Propofol reduces PONV</p>
                    </div>
                    <div class="icon-card"><i class="fas fa-face-smile text-amber-500"></i>
                        <p class="text-xs">Smooth emergence</p>
                    </div>
                </div>
                <div class="nav-buttons mt-8">
                    <button class="btn btn-secondary" data-on-click="prevSlide()">Back</button>
                    <button class="btn" data-on-click="nextSlide()">Monitoring <i
                            class="fas fa-arrow-right"></i></button>
                </div>
            </div>
        </div>
    </div>

    <!-- Slide 16: Monitoring -->
    <div class="slide" id="slide16">
        <div class="container">
            <div class="header">
                <h1>Vigilance Systems</h1>
                <p>Monitoring Patient Safety</p>
            </div>
            <div class="content">
                <h2 class="section-title">Standard of Care</h2>
                <div class="grid-2">
                    <div class="icon-card">
                        <i class="fas fa-heart-circle-check"></i>
                        <h4 class="font-bold">Vital Signs</h4>
                        <p class="text-xs">Q5 minute recording. Mandatory continuous pulse-oximetry.</p>
                    </div>
                    <div class="icon-card">
                        <i class="fas fa-user-doctor"></i>
                        <h4 class="font-bold">Personnel</h4>
                        <p class="text-xs">Dedicated person for airway monitoring only.</p>
                    </div>
                </div>
                <div class="highlight-box success mt-8">
                    <p class="text-sm"><b>Clinical Rule:</b> Watch the chest rise. Do not wait for the monitor to alarm.
                    </p>
                </div>
                <div class="nav-buttons mt-8">
                    <button class="btn btn-secondary" data-on-click="prevSlide()">Back</button>
                    <button class="btn" data-on-click="nextSlide()">Capnography <i
                            class="fas fa-arrow-right"></i></button>
                </div>
            </div>
        </div>
    </div>

    <!-- Slide 17: Capnography (EtCO2) -->
    <div class="slide" id="slide17">
        <div class="container">
            <div class="header">
                <h1>The Early Warning</h1>
                <p>Capnography (EtCO2) Essentials</p>
            </div>
            <div class="content">
                <h2 class="section-title">Gold Standard Ventilation Monitoring</h2>
                <div class="icon-grid">
                    <div class="icon-card">
                        <i class="fas fa-wave-square text-blue-500"></i>
                        <h4 class="font-bold">Real-Time Waveform</h4>
                        <p class="text-xs">Breath-by-breath ventilation data.</p>
                    </div>
                    <div class="icon-card">
                        <i class="fas fa-bolt-lightning text-amber-500"></i>
                        <h4 class="font-bold">Speed of Detection</h4>
                        <p class="text-xs">Detects apnea 60s faster than SpO2.</p>
                    </div>
                </div>
                <div class="highlight-box info mt-8">
                    <p class="text-sm"><b>Waveform Pearl:</b> A flat line means immediate assessment is required (Apnea
                        vs. Dislodged Cannula).</p>
                </div>
                <div class="nav-buttons mt-4">
                    <button class="btn btn-secondary" data-on-click="prevSlide()">Back</button>
                    <button class="btn" data-on-click="nextSlide()">Complications <i
                            class="fas fa-arrow-right"></i></button>
                </div>
            </div>
        </div>
    </div>

    <!-- Slide 18: Complications - Airway -->
    <div class="slide" id="slide18">
        <div class="container">
            <div class="header">
                <h1>Emergency Protocol</h1>
                <p>Airway Obstruction & Apnea</p>
            </div>
            <div class="content">
                <h2 class="section-title">Step-Up Management</h2>
                <div class="grid-2">
                    <div class="icon-card">
                        <i class="fas fa-hand-fist text-primary"></i>
                        <h4 class="font-bold">1. Stimulation</h4>
                        <p class="text-xs">Chest rub, loud call. Often breaks simple apnea.</p>
                    </div>
                    <div class="icon-card">
                        <i class="fas fa-user-plus text-secondary"></i>
                        <h4 class="font-bold">2. Manuevers</h4>
                        <p class="text-xs">Head-tilt, Chin-lift, Jaw-thrust.</p>
                    </div>
                    <div class="icon-card">
                        <i class="fas fa-mask-ventilator text-amber-600"></i>
                        <h4 class="font-bold">3. Adjuncts</h4>
                        <p class="text-xs">OPA, NPA, or LMA insertion.</p>
                    </div>
                    <div class="icon-card">
                        <i class="fas fa-lungs text-red-500"></i>
                        <h4 class="font-bold">4. Bag-Mask</h4>
                        <p class="text-xs">100% O2 with functional seal.</p>
                    </div>
                </div>
                <div class="nav-buttons mt-8">
                    <button class="btn btn-secondary" data-on-click="prevSlide()">Back</button>
                    <button class="btn" data-on-click="nextSlide()">Laryngospasm <i
                            class="fas fa-arrow-right"></i></button>
                </div>
            </div>
        </div>
    </div>

    <!-- Slide 19: Complications - Laryngospasm -->
    <div class="slide" id="slide19">
        <div class="container">
            <div class="header">
                <h1>Critical Risk</h1>
                <p>Laryngospasm: Recognize & Respond</p>
            </div>
            <div class="content">
                <h2 class="section-title">The Silent Stranger</h2>
                <div class="grid-2">
                    <div class="icon-card">
                        <i class="fas fa-triangle-exclamation text-danger"></i>
                        <h4 class="font-bold">Recognition</h4>
                        <p class="text-xs text-left mt-2">• Paradoxical chest movement<br>• High-pitched stridor<br>•
                            Rapid SpO2 drop</p>
                    </div>
                    <div class="icon-card">
                        <i class="fas fa-kit-medical text-success"></i>
                        <h4 class="font-bold">Response</h4>
                        <p class="text-xs text-left mt-2">• 100% O2 with forceful CPAP<br>• Larson's Maneuver<br>•
                            Succinylcholine (Low dose)</p>
                    </div>
                </div>
                <div class="highlight-box danger mt-8">
                    <p class="text-center font-bold">Laryngospasm during RSA is a medical emergency requiring aggressive
                        airway management.</p>
                </div>
                <div class="nav-buttons">
                    <button class="btn btn-secondary" data-on-click="prevSlide()">Back</button>
                    <button class="btn" data-on-click="nextSlide()">Discharge <i
                            class="fas fa-arrow-right"></i></button>
                </div>
            </div>
        </div>
    </div>

    <!-- Slide 20: Discharge Criteria -->
    <div class="slide" id="slide20">
        <div class="container">
            <div class="header">
                <h1>Ready for Home?</h1>
                <p>Recovery & Discharge Criteria</p>
            </div>
            <div class="content">
                <h2 class="section-title">Safety Requirements</h2>
                <div class="grid-2">
                    <div class="icon-card">
                        <i class="fas fa-person-walking text-primary"></i>
                        <h4 class="font-bold">Clinical Prep</h4>
                        <ul class="text-xs text-left mt-2 space-y-1">
                            <li>• Vitals back to baseline</li>
                            <li>• Mental status at baseline</li>
                            <li>• Tolerating oral fluids</li>
                            <li>• Adequate pain control</li>
                        </ul>
                    </div>
                    <div class="icon-card">
                        <i class="fas fa-car-side text-secondary"></i>
                        <h4 class="font-bold">Social Prep</h4>
                        <ul class="text-xs text-left mt-2 space-y-1">
                            <li>• Responsible adult escort</li>
                            <li>• Written discharge instructions</li>
                            <li>• No driving for 24 hours</li>
                        </ul>
                    </div>
                </div>
                <div class="nav-buttons mt-8">
                    <button class="btn btn-secondary" data-on-click="prevSlide()">Back</button>
                    <button class="btn" data-on-click="nextSlide()">Pearls <i class="fas fa-arrow-right"></i></button>
                </div>
            </div>
        </div>
    </div>

    <!-- Slide 21: Clinical Pearls -->
    <div class="slide" id="slide21">
        <div class="container">
            <div class="header">
                <h1>Expert Wisdom</h1>
                <p>Clinical Pearls for the ED</p>
            </div>
            <div class="content">
                <h2 class="section-title">The Art of the Craft</h2>
                <div class="icon-grid">
                    <div class="icon-card"><i class="fas fa-lightbulb text-amber-500"></i>
                        <h4 class="font-bold">Titrate</h4>
                        <p class="text-xs">Go slow with Propofol; rapid with Ketamine.</p>
                    </div>
                    <div class="icon-card"><i class="fas fa-masks-theater text-blue-500"></i>
                        <h4 class="font-bold">Position</h4>
                        <p class="text-xs">Head-tilt is your best friend for apnea.</p>
                    </div>
                    <div class="icon-card"><i class="fas fa-comments text-green-500"></i>
                        <h4 class="font-bold">Talk</h4>
                        <p class="text-xs">Calm voices during Ketamine emergence.</p>
                    </div>
                </div>
                <div class="nav-buttons">
                    <button class="btn btn-secondary" data-on-click="prevSlide()">Back</button>
                    <button class="btn" data-on-click="nextSlide()">Final Quiz <i
                            class="fas fa-arrow-right"></i></button>
                </div>
            </div>
        </div>
    </div>

    <!-- Slide 22: Quiz Start -->
    <div class="slide" id="slide22">
        <div class="container">
            <div class="header">
                <h1 class="animate-pulse">Clinical Mastery Challenge</h1>
                <p>Final Assessment - Case Studies</p>
            </div>
            <div class="content">
                <div class="text-center p-8">
                    <i class="fas fa-user-md text-8xl text-primary mb-6"></i>
                    <h2 class="text-3xl font-bold mb-4">Are You Ready?</h2>
                    <p class="text-gray-600 mb-8 max-w-xl mx-auto">This quiz covers 10 high-fidelity scenarios. You must
                        apply clinical reasoning to pass.</p>
                    <button class="btn btn-lg" data-on-click="startQuiz()">Start Assessment <i
                            class="fas fa-play ml-2"></i></button>
                </div>
            </div>
        </div>
    </div>

    <!-- Slide 23-32: Quiz Questions -->
    <div class="slide" id="slide23" data-quiz="true">
        <div class="container">
            <div class="header">
                <div class="flex justify-between items-center w-full mb-2">
                    <span class="text-xs uppercase tracking-widest text-blue-400 font-bold">Assessment 01/10</span>
                </div>
                <h1>Question 1</h1>
                <p>Agent Mechanics</p>
            </div>
            <div class="content">
                <h2 class="section-title text-xl font-bold mb-6" id="q1_text">Which agent provides "Dissociative
                    Sedation" while preserving protective airway reflexes?</h2>
                <div class="quiz-options grid gap-4" id="q1_options"></div>
                <div id="q1_explanation" class="quiz-explanation hidden mt-6 p-4 rounded-xl glass"></div>
            </div>
            <div class="nav-buttons">
                <button class="btn btn-secondary" data-on-click="prevSlide()">Back</button>
                <button class="btn hidden" id="q1_next" data-on-click="nextSlide()">Next Question <i
                        class="fas fa-arrow-right"></i></button>
            </div>
        </div>
    </div>

    <!-- Slides 24-32 simplified for this block (logic handled by JS) -->
    <div class="slide" id="slide24">
        <div class="container">
            <div class="header">
                <div class="flex justify-between items-center w-full mb-2">
                    <span class="text-xs uppercase tracking-widest text-blue-400 font-bold" id="q2_progress">Assessment
                        02/10</span>
                </div>
                <h1>Question 2</h1>
                <p>Monitoring</p>
            </div>
            <div class="content">
                <h2 class="section-title" id="q2_text"></h2>
                <div class="quiz-options grid gap-4" id="q2_options"></div>
                <div id="q2_explanation" class="quiz-explanation hidden mt-6 p-4 rounded-xl glass"></div>
            </div>
            <div class="nav-buttons"><button class="btn btn-secondary" data-on-click="prevSlide()">Back</button><button
                    class="btn btn-primary hidden" id="q2_next" data-on-click="nextSlide()">Next Question</button></div>
        </div>
    </div>
    <div class="slide" id="slide25">
        <div class="container">
            <div class="header">
                <div class="flex justify-between items-center w-full mb-2">
                    <span class="text-xs uppercase tracking-widest text-blue-400 font-bold" id="q3_progress">Assessment
                        03/10</span>
                </div>
                <h1>Question 3</h1>
                <p>Pharmacology</p>
            </div>
            <div class="content">
                <h2 class="section-title" id="q3_text"></h2>
                <div class="quiz-options grid gap-4" id="q3_options"></div>
                <div id="q3_explanation" class="quiz-explanation hidden mt-6 p-4 rounded-xl glass"></div>
            </div>
            <div class="nav-buttons"><button class="btn btn-secondary" data-on-click="prevSlide()">Back</button><button
                    class="btn btn-primary hidden" id="q3_next" data-on-click="nextSlide()">Next Question</button></div>
        </div>
    </div>
    <div class="slide" id="slide26">
        <div class="container">
            <div class="header">
                <div class="flex justify-between items-center w-full mb-2">
                    <span class="text-xs uppercase tracking-widest text-blue-400 font-bold" id="q4_progress">Assessment
                        04/10</span>
                </div>
                <h1>Question 4</h1>
                <p>Guidelines</p>
            </div>
            <div class="content">
                <h2 class="section-title" id="q4_text"></h2>
                <div class="quiz-options grid gap-4" id="q4_options"></div>
                <div id="q4_explanation" class="quiz-explanation hidden mt-6 p-4 rounded-xl glass"></div>
            </div>
            <div class="nav-buttons"><button class="btn btn-secondary" data-on-click="prevSlide()">Back</button><button
                    class="btn btn-primary hidden" id="q4_next" data-on-click="nextSlide()">Next Question</button></div>
        </div>
    </div>
    <div class="slide" id="slide27">
        <div class="container">
            <div class="header">
                <div class="flex justify-between items-center w-full mb-2">
                    <span class="text-xs uppercase tracking-widest text-blue-400 font-bold" id="q5_progress">Assessment
                        05/10</span>
                </div>
                <h1>Question 5</h1>
                <p>Emergency Management</p>
            </div>
            <div class="content">
                <h2 class="section-title" id="q5_text"></h2>
                <div class="quiz-options grid gap-4" id="q5_options"></div>
                <div id="q5_explanation" class="quiz-explanation hidden mt-6 p-4 rounded-xl glass"></div>
            </div>
            <div class="nav-buttons"><button class="btn btn-secondary" data-on-click="prevSlide()">Back</button><button
                    class="btn btn-primary hidden" id="q5_next" data-on-click="nextSlide()">Next Question</button></div>
        </div>
    </div>
    <div class="slide" id="slide28">
        <div class="container">
            <div class="header">
                <div class="flex justify-between items-center w-full mb-2">
                    <span class="text-xs uppercase tracking-widest text-blue-400 font-bold" id="q6_progress">Assessment
                        06/10</span>
                </div>
                <h1>Question 6</h1>
                <p>Definitions</p>
            </div>
            <div class="content">
                <h2 class="section-title" id="q6_text"></h2>
                <div class="quiz-options grid gap-4" id="q6_options"></div>
                <div id="q6_explanation" class="quiz-explanation hidden mt-6 p-4 rounded-xl glass"></div>
            </div>
            <div class="nav-buttons"><button class="btn btn-secondary" data-on-click="prevSlide()">Back</button><button
                    class="btn btn-primary hidden" id="q6_next" data-on-click="nextSlide()">Next Question</button></div>
        </div>
    </div>
    <div class="slide" id="slide29">
        <div class="container">
            <div class="header">
                <div class="flex justify-between items-center w-full mb-2">
                    <span class="text-xs uppercase tracking-widest text-blue-400 font-bold" id="q7_progress">Assessment
                        07/10</span>
                </div>
                <h1>Question 7</h1>
                <p>Preparation</p>
            </div>
            <div class="content">
                <h2 class="section-title" id="q7_text"></h2>
                <div class="quiz-options grid gap-4" id="q7_options"></div>
                <div id="q7_explanation" class="quiz-explanation hidden mt-6 p-4 rounded-xl glass"></div>
            </div>
            <div class="nav-buttons"><button class="btn btn-secondary" data-on-click="prevSlide()">Back</button><button
                    class="btn btn-primary hidden" id="q7_next" data-on-click="nextSlide()">Next Question</button></div>
        </div>
    </div>
    <div class="slide" id="slide30">
        <div class="container">
            <div class="header">
                <div class="flex justify-between items-center w-full mb-2">
                    <span class="text-xs uppercase tracking-widest text-blue-400 font-bold" id="q8_progress">Assessment
                        08/10</span>
                </div>
                <h1>Question 8</h1>
                <p>Synergy</p>
            </div>
            <div class="content">
                <h2 class="section-title" id="q8_text"></h2>
                <div class="quiz-options grid gap-4" id="q8_options"></div>
                <div id="q8_explanation" class="quiz-explanation hidden mt-6 p-4 rounded-xl glass"></div>
            </div>
            <div class="nav-buttons"><button class="btn btn-secondary" data-on-click="prevSlide()">Back</button><button
                    class="btn btn-primary hidden" id="q8_next" data-on-click="nextSlide()">Next Question</button></div>
        </div>
    </div>
    <div class="slide" id="slide31">
        <div class="container">
            <div class="header">
                <div class="flex justify-between items-center w-full mb-2">
                    <span class="text-xs uppercase tracking-widest text-blue-400 font-bold" id="q9_progress">Assessment
                        09/10</span>
                </div>
                <h1>Question 9</h1>
                <p>Risk Assessment</p>
            </div>
            <div class="content">
                <h2 class="section-title" id="q9_text"></h2>
                <div class="quiz-options grid gap-4" id="q9_options"></div>
                <div id="q9_explanation" class="quiz-explanation hidden mt-6 p-4 rounded-xl glass"></div>
            </div>
            <div class="nav-buttons"><button class="btn btn-secondary" data-on-click="prevSlide()">Back</button><button
                    class="btn btn-primary hidden" id="q9_next" data-on-click="nextSlide()">Next Question</button></div>
        </div>
    </div>
    <div class="slide" id="slide32">
        <div class="container">
            <div class="header">
                <div class="flex justify-between items-center w-full mb-2">
                    <span class="text-xs uppercase tracking-widest text-blue-400 font-bold" id="q10_progress">Assessment
                        10/10</span>
                </div>
                <h1>Question 10</h1>
                <p>Discharge</p>
            </div>
            <div class="content">
                <h2 class="section-title" id="q10_text"></h2>
                <div class="quiz-options grid gap-4" id="q10_options"></div>
                <div id="q10_explanation" class="quiz-explanation hidden mt-6 p-4 rounded-xl glass"></div>
            </div>
            <div class="nav-buttons"><button class="btn btn-secondary" data-on-click="prevSlide()">Back</button><button
                    class="btn btn-primary hidden" id="q10_next" data-on-click="nextSlide()" id="finalQuizBtn">Finish
                    Quiz</button></div>
        </div>
    </div>

    <!-- Slide 33: Results -->
    <div class="slide" id="slide33">
        <div class="container">
            <div class="header">
                <h1>Performance Report</h1>
                <p>Procedural Sedation Mastery</p>
            </div>
            <div class="content">
                <div class="text-center py-10">
                    <div class="inline-block p-1 rounded-full bg-gradient-to-tr from-primary to-accent mb-6 shadow-2xl">
                        <div class="bg-white dark:bg-dark rounded-full p-8">
                            <h2 class="text-6xl font-black text-primary" id="final-score">0%</h2>
                        </div>
                    </div>
                    <div id="result-message" class="text-2xl font-bold mb-8 text-primary">Assessment Complete!</div>
                    <div class="grid-2 max-w-lg mx-auto gap-4">
                        <div class="icon-card text-left aspect-auto h-auto py-6">
                            <i class="fas fa-check-circle text-success text-2xl mb-2"></i>
                            <h4 class="font-bold">Correct</h4>
                            <p id="correct-count" class="text-4xl font-black">0</p>
                        </div>
                        <div class="icon-card text-left aspect-auto h-auto py-6">
                            <i class="fas fa-times-circle text-danger text-2xl mb-2"></i>
                            <h4 class="font-bold">Incorrect</h4>
                            <p id="incorrect-count" class="text-4xl font-black">0</p>
                        </div>
                    </div>
                </div>
                <div class="nav-buttons mt-8">
                    <button class="btn btn-secondary" data-on-click="restartQuiz()">Restart Quiz</button>
                    <button class="btn btn-lg" data-on-click="nextSlide()">View Summary <i
                            class="fas fa-arrow-right ml-2"></i></button>
                </div>
            </div>
        </div>
    </div>

    <!-- Slide 34: Final Conclusion & References -->
    <div class="slide" id="slide34">
        <div class="container">
            <div class="header">
                <h1>Course Complete</h1>
                <p>Clinical Excellence Achieved</p>
            </div>
            <div class="content text-center py-8">
                <div class="max-w-3xl mx-auto glass p-8 rounded-3xl border border-white/20 shadow-2xl mb-8">
                    <i class="fas fa-award text-7xl text-accent mb-6 drop-shadow-lg"></i>
                    <h2 class="text-3xl font-black mb-4 text-primary">Mastery Certified</h2>
                    <p class="text-gray-600 dark:text-gray-300 mb-8 leading-relaxed">
                        You have successfully navigated the complexities of ED Procedural Sedation.
                        Your practice is now aligned with current ACEP and ASA safety standards for ED procedural sedation.
                    </p>

                    <div class="text-left bg-dark/5 dark:bg-white/5 p-6 rounded-2xl border border-primary/10">
                        <h4 class="text-xs uppercase tracking-widest text-primary font-bold mb-4"><i
                                class="fas fa-book-open mr-2"></i> Clinical References</h4>
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4 text-[10px] font-mono opacity-80">
                            <p>• ACEP Clinical Policy: Procedural Sedation and Analgesia in the Emergency Department</p>
                            <p>• ACEP/ENA policy statement: Procedural Sedation in the Emergency Department (reaffirmed 2023)</p>
                            <p>• ASA Practice Guidelines for Moderate Procedural Sedation and Analgesia (2018)</p>
                            <p>• Current ketamine safety data, capnography, and airway management recommendations</p>
                        </div>
                    </div>
                </div>
                <button data-on-click="handleCourseCompletion()"
                    class="btn btn-lg text-xl px-12 block w-full max-w-2xl mx-auto py-5 shadow-xl hover:scale-[1.02] transition-transform">Claim
                    Mastery Credits <i class="fas fa-sign-out-alt ml-2"></i></button>
            </div>
        </div>
    </div>

    <script nonce="<?php echo $cspNonce; ?>">
        let currentSlide = 1;
        const totalSlides = 34;

        function showSlide(n) {
            const currentObj = document.getElementById(`slide${currentSlide}`);
            if (currentObj) currentObj.classList.remove('active');

            currentSlide = n;
            const nextObj = document.getElementById(`slide${currentSlide}`);
            if (nextObj) nextObj.classList.add('active');

            document.querySelector('.progress-fill').style.width = `${(currentSlide / totalSlides) * 100}%`;
            window.scrollTo(0, 0);
        }

        function nextSlide() { if (currentSlide < totalSlides) showSlide(currentSlide + 1); }
        function prevSlide() { if (currentSlide > 1) showSlide(currentSlide - 1); }

        // Home key handling
        document.addEventListener('keydown', (e) => {
            if (e.key === 'ArrowRight') nextSlide();
            if (e.key === 'ArrowLeft') prevSlide();
        });

        let score = 0;
        let currentQuestionIndex = 0;
        let selectedOpt = null;

        const questions = [
            { text: "Which agent provides 'Dissociative Sedation' while preserving protective airway reflexes?", category: "Agent Mechanics", options: ["Propofol", "Ketamine", "Etomidate", "Midazolam"], correct: 1, explanation: "Ketamine is a dissociative agent that maintains airway muscle tone and spontaneous ventilation while providing profound analgesia." },
            { text: "Which monitoring tool provides the EARLIEST warning of hypoventilation/apnea during sedation?", category: "Monitoring", options: ["Pulse Oximetry", "EKG Monitoring", "Capnography (EtCO2)", "Blood Pressure"], correct: 2, explanation: "Capnography detects apnea breath-by-breath, often 60 seconds before oxygen saturation begins to drop." },
            { text: "Which agent is historically avoided in patients with severe egg or soy allergies?", category: "Safety", options: ["Ketamine", "Fentanyl", "Etomidate", "Propofol"], correct: 3, explanation: "Propofol is formulated in a lipid emulsion containing egg lecithin and soybean oil." },
            { text: "According to ACEP clinical policy, is current NPO status a contraindication to emergency PSA?", category: "Guidelines", options: ["Yes, mandatory 8-hour wait", "No, but risk must be stratified", "Only for ASA Class III patients", "Only if using Propofol"], correct: 1, explanation: "ACEP states that while fasting should be considered, it is not a prerequisite and should not delay urgent procedures." },
            { text: "A patient develops stridor and paradoxical chest movement during PSA. What is the suspected condition?", category: "Emergency Management", options: ["Aspiration", "Laryngospasm", "Deep Sedation", "Opioid Toxicity"], correct: 1, explanation: "These are textbook signs of laryngospasm (closure of the vocal cords)." },
            { text: "Which sedation level is defined by purposeful response to painful stimulation only?", category: "Definitions", options: ["Minimal", "Moderate", "Deep", "General Anesthesia"], correct: 2, explanation: "Deep sedation is characterized by purposeful response following repeated or painful stimulation." },
            { text: "In the SOAP ME mnemonic, what does the 'S' stand for?", category: "Preparation", options: ["Sedation", "Staffing", "Suction", "Site Preparation"], correct: 2, explanation: "S stands for Suction - ensuring functional suction is immediately available at the bedside." },
            { text: "What is a primary benefit of combining Ketamine and Propofol (Ketofol)?", category: "Synergy", options: ["Prolonged sedation", "Profound vomiting", "Hemodynamic stability synergy", "Reduced need for oxygen"], correct: 2, explanation: "Ketamine's sympathomimetic effect offsets Propofol's vasodilatory hypotension." },
            { text: "An ASA III patient is defined as having:", category: "Risk Assessment", options: ["Mild systemic disease", "Normal health", "Severe systemic disease", "Near-death status"], correct: 2, explanation: "ASA III indicates a patient with severe systemic disease that may be limiting but not life-threatening." },
            { text: "To be safely discharged, a patient's mental status must be:", category: "Discharge", options: ["Fully alert for 4 hours", "Better than arrival", "At or near their pre-sedation baseline", "Asleep but arousable"], correct: 2, explanation: "Patients must return to their baseline mentation and have stable vitals before discharge." }
        ];

        function startQuiz() {
            score = 0;
            currentQuestionIndex = 0;
            showSlide(23);
            loadQuestion(0);
        }

        function loadQuestion(index) {
            currentQuestionIndex = index;
            const q = questions[index];
            const qText = document.getElementById(`q${index + 1}_text`);
            const qOptions = document.getElementById(`q${index + 1}_options`);
            const qExplanation = document.getElementById(`q${index + 1}_explanation`);
            const qNext = document.getElementById(`q${index + 1}_next`);

            if (qText) qText.innerText = q.text;
            if (qExplanation) {
                qExplanation.classList.add('hidden');
                qExplanation.innerHTML = '';
            }
            if (qNext) {
                qNext.classList.add('hidden');
                qNext.onclick = nextSlide; // Default back to nextSlide
            }

            if (qOptions) {
                qOptions.innerHTML = '';
                q.options.forEach((opt, i) => {
                    const btn = document.createElement('div');
                    btn.className = 'quiz-option';
                    btn.innerHTML = `<span class="option-letter">${String.fromCharCode(65 + i)}</span> <span>${opt}</span>`;
                    btn.onclick = () => selectAnswer(index, i);
                    qOptions.appendChild(btn);
                });
            }
        }

        function selectAnswer(qIndex, optIndex) {
            const q = questions[qIndex];
            const qOptions = document.getElementById(`q${qIndex + 1}_options`);
            const qExplanation = document.getElementById(`q${qIndex + 1}_explanation`);
            const qNext = document.getElementById(`q${qIndex + 1}_next`);

            const options = qOptions.children;
            for (let i = 0; i < options.length; i++) {
                options[i].onclick = null;
                if (i === q.correct) options[i].classList.add('correct');
                else if (i === optIndex) options[i].classList.add('incorrect');
            }

            if (optIndex === q.correct) score++;

            if (qExplanation) {
                qExplanation.innerHTML = `<b>${optIndex === q.correct ? 'Correct!' : 'Incorrect.'}</b><br>${q.explanation}`;
                qExplanation.classList.remove('hidden');
            }

            if (qNext) {
                qNext.classList.remove('hidden');
                if (qIndex === 9) {
                    qNext.innerHTML = 'View Results <i class="fas fa-trophy ml-2"></i>';
                    qNext.onclick = showResults;
                } else {
                    qNext.innerHTML = 'Next Question <i class="fas fa-arrow-right ml-2"></i>';
                    qNext.onclick = () => {
                        nextSlide();
                        loadQuestion(qIndex + 1);
                    };
                }
            }
        }

        function showResults() {
            const finalScorePercent = Math.round((score / 10) * 100);
            const scoreDisplay = document.getElementById('final-score');
            const correctDisplay = document.getElementById('correct-count');
            const incorrectDisplay = document.getElementById('incorrect-count');
            const msgDisplay = document.getElementById('result-message');

            if (scoreDisplay) scoreDisplay.innerText = `${finalScorePercent}%`;
            if (correctDisplay) correctDisplay.innerText = score;
            if (incorrectDisplay) incorrectDisplay.innerText = 10 - score;

            if (msgDisplay) {
                if (finalScorePercent >= 80) msgDisplay.innerText = "Mastery Achieved!";
                else msgDisplay.innerText = "Keep Refining Your Practice.";
            }

            showSlide(33);
        }

        function restartQuiz() { startQuiz(); }

        function handleCourseCompletion() {
            if (typeof markCourseAsCompleted === 'function') {
                markCourseAsCompleted();
            } else {
                window.location.href = '../../index.php';
            }
        }
    </script>
</body>

</html>
