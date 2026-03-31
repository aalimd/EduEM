<?php
require_once '../../includes/course_auth.php';
header('Content-Type: text/html; charset=utf-8');
header('X-Frame-Options: DENY');
header('X-Content-Type-Options: nosniff');
header('X-XSS-Protection: 1; mode=block');
header('Referrer-Policy: no-referrer');
$cspNonce = base64_encode(random_bytes(16));
$cspHeader = "default-src 'self'; base-uri 'self'; form-action 'self'; frame-ancestors 'none'; script-src 'self' 'nonce-{$cspNonce}'; object-src 'none'; img-src 'self' data: https:; style-src 'self' 'unsafe-inline' https://fonts.googleapis.com https://cdnjs.cloudflare.com; font-src 'self' https://fonts.gstatic.com https://cdnjs.cloudflare.com; connect-src 'self'";
header('Content-Security-Policy: ' . $cspHeader);
$courseTitle = 'Allergy & Anaphylaxis';
$courseSubtitle = 'Recognition and Immediate Management';
$courseId = (int) ($course_id ?? 0);
$authorName = 'AAliMD';
$courseYear = '2026';
?><!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token"
        content="<?php echo isset($_SESSION['csrf_token']) ? htmlspecialchars($_SESSION['csrf_token']) : ''; ?>">
    <meta name="course-id" content="<?php echo (int) $courseId; ?>">
    <meta name="course-author" content="<?php echo htmlspecialchars($authorName, ENT_QUOTES, 'UTF-8'); ?>">
    <meta name="course-year" content="<?php echo htmlspecialchars($courseYear, ENT_QUOTES, 'UTF-8'); ?>">
    <title><?php echo htmlspecialchars($courseTitle); ?></title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap"
        rel="stylesheet">
    <link rel="stylesheet" href="../../css/tailwind.min.css">
    <link rel="stylesheet" href="../../css/style.css">
    <link rel="stylesheet" href="../../css/course_style.css">
    <script nonce="<?php echo $cspNonce; ?>" src="../../assets/script.js?v=2.4"></script>
    <script nonce="<?php echo $cspNonce; ?>" src="../../assets/course_event_runtime.js?v=2" defer></script>

    <!-- Design System CSS -->
    <link rel="stylesheet" href="../../assets/css/course-variables.css">
    <link rel="stylesheet" href="../../assets/css/themes/theme-allergy.css">
    <link rel="stylesheet" href="../../assets/css/course-base.css">
    <link rel="stylesheet" href="../../assets/css/course-components.css">
    <link rel="stylesheet" href="../../assets/css/course-animations.css">
    <link rel="stylesheet" href="../../assets/css/course-dark-mode.css">
</head>

<body data-on-contextmenu="return false;">
    <script nonce="<?php echo $cspNonce; ?>">
        const CURRENT_COURSE_ID = <?php echo (int) $courseId; ?>;
        const COURSE_ID = CURRENT_COURSE_ID;
        const CSRF_TOKEN = '<?php echo htmlspecialchars($_SESSION['csrf_token'] ?? '', ENT_QUOTES); ?>';
    </script>
    <div class="progress-bar">
        <div class="progress-fill"></div>
    </div>
    <div class="slide active" id="slide1">
        <div class="container">
            <div class="header">
                <h1 class="animate-bounce"><i class="fas fa-allergies"></i> Allergy & Anaphylaxis</h1>
                <p>Recognition and Immediate Management</p>
            </div>
            <div class="content">
                <div class="grid grid-cols-1 md:grid-cols-2 gap-12 items-center">
                    <div>
                        <h2 class="section-title">Course Overview</h2>
                        <p class="text-xl leading-relaxed text-gray-600 dark:text-gray-300">
                            Anaphylaxis is a severe, potentially life-threatening allergic reaction.
                            Rapid recognition and immediate intervention with Epinephrine are critical for survival.
                            This course covers pathophysiology, triggers, clinical presentation, and emergency
                            management.
                        </p>
                        <div class="mt-8 flex gap-4">
                            <button class="btn" data-on-click="nextSlide()">Start Course <i
                                    class="fas fa-arrow-right"></i></button>
                        </div>
                    </div>
                    <div class="icon-grid" style="margin: 0;">
                        <div class="icon-card">
                            <i class="fas fa-syringe"></i>
                            <h3 class="text-xl font-bold">Epinephrine First</h3>
                            <p class="text-sm">The only life-saving medication</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="slide" id="slide2">
        <div class="container">
            <div class="header">
                <h1><i class="fas fa-dna icon-pulse" style="margin-right: 12px;"></i>Pathophysiology</h1>
                <p>The Immune Storm ⚡</p>
            </div>
            <div class="content">
                <h2 class="section-title"><i class="fas fa-microscope mr-2"></i>IgE-Mediated Reaction</h2>
                <div class="grid-2 stagger-container">
                    <!-- Card 1: Sensitization -->
                    <div class="flip-card" style="height: 180px;">
                        <div class="flip-card-inner">
                            <div class="flip-card-front"
                                style="background: linear-gradient(135deg, #0d9488 0%, #14b8a6 100%);">
                                <i class="fas fa-shield-virus fa-3x float-slow" style="margin-bottom: 12px;"></i>
                                <h3 class="font-bold text-xl">Sensitization</h3>
                                <p class="text-xs" style="opacity: 0.9;">Hover to learn more</p>
                            </div>
                            <div class="flip-card-back">
                                <i class="fas fa-shield-virus fa-2x"
                                    style="color: var(--primary); margin-bottom: 8px;"></i>
                                <h4 class="font-bold text-lg" style="color: var(--primary);">First Exposure</h4>
                                <p class="text-sm">Immune system creates specific <strong>IgE antibodies</strong>
                                    against the allergen.</p>
                            </div>
                        </div>
                    </div>
                    <!-- Card 2: Degranulation -->
                    <div class="flip-card" style="height: 180px;">
                        <div class="flip-card-inner">
                            <div class="flip-card-front"
                                style="background: linear-gradient(135deg, #dc2626 0%, #ef4444 100%);">
                                <i class="fas fa-bomb fa-3x float-slow" style="margin-bottom: 12px;"></i>
                                <h3 class="font-bold text-xl">Degranulation</h3>
                                <p class="text-xs" style="opacity: 0.9;">Hover to learn more</p>
                            </div>
                            <div class="flip-card-back">
                                <i class="fas fa-bomb fa-2x" style="color: var(--danger); margin-bottom: 8px;"></i>
                                <h4 class="font-bold text-lg" style="color: var(--danger);">Re-exposure</h4>
                                <p class="text-sm">IgE triggers <strong>Mast cells & Basophils</strong> to release
                                    Histamine and other mediators.</p>
                            </div>
                        </div>
                    </div>
                </div>
                <!-- Result Box with Pulse Animation -->
                <div class="highlight-box danger mt-6" style="position: relative; overflow: hidden;">
                    <div
                        style="position: absolute; top: 0; left: 0; right: 0; bottom: 0; background: linear-gradient(90deg, transparent, rgba(255,255,255,0.3), transparent); animation: shimmerLoad 2s linear infinite;">
                    </div>
                    <div class="flex items-center gap-4">
                        <div class="icon-pulse" style="font-size: 2rem;">⚠️</div>
                        <div>
                            <h4 class="font-bold text-lg" style="color: #991b1b;">Critical Result</h4>
                            <p><strong>Systemic vasodilation</strong> → Shock 💔 | <strong>Bronchoconstriction</strong>
                                → Respiratory Distress 🫁</p>
                        </div>
                    </div>
                </div>
                <div class="nav-buttons mt-6">
                    <button class="btn btn-secondary" data-on-click="prevSlide()">Back</button>
                    <button class="btn" data-on-click="nextSlide()">Triggers <i class="fas fa-arrow-right"></i></button>
                </div>
            </div>
        </div>
    </div>
    <div class="slide" id="slide3">
        <div class="container">
            <div class="header">
                <h1><i class="fas fa-exclamation-circle icon-bounce"
                        style="margin-right: 12px; color: #f59e0b;"></i>Common Triggers</h1>
                <p>Know the Culprits 🔍</p>
            </div>
            <div class="content">
                <h2 class="section-title"><i class="fas fa-list-check mr-2"></i>Frequent Allergens</h2>
                <div class="grid-2 stagger-container">
                    <!-- Foods -->
                    <div class="gradient-card" style="background: linear-gradient(135deg, #f97316 0%, #fb923c 100%);">
                        <div class="flex items-center gap-3 mb-3">
                            <i class="fas fa-utensils fa-2x float-slow"></i>
                            <h4 class="font-bold text-xl">Foods</h4>
                        </div>
                        <ul class="list-disc pl-5 space-y-1" style="opacity: 0.95;">
                            <li>🥜 Peanuts & Tree Nuts</li>
                            <li>🦐 Shellfish & Fish</li>
                            <li>🥛 Milk, Eggs, Soy, Wheat</li>
                        </ul>
                    </div>
                    <!-- Medications -->
                    <div class="gradient-card" style="background: linear-gradient(135deg, #10b981 0%, #34d399 100%);">
                        <div class="flex items-center gap-3 mb-3">
                            <i class="fas fa-pills fa-2x float-slow"></i>
                            <h4 class="font-bold text-xl">Medications</h4>
                        </div>
                        <ul class="list-disc pl-5 space-y-1" style="opacity: 0.95;">
                            <li>💊 Penicillins, Cephalosporins</li>
                            <li>🩹 NSAIDs (Aspirin, Ibuprofen)</li>
                            <li>🔬 Radiocontrast Media</li>
                        </ul>
                    </div>
                    <!-- Insect Stings -->
                    <div class="gradient-card" style="background: linear-gradient(135deg, #eab308 0%, #fbbf24 100%);">
                        <div class="flex items-center gap-3 mb-3">
                            <i class="fas fa-spider fa-2x float-slow"></i>
                            <h4 class="font-bold text-xl">Insect Stings</h4>
                        </div>
                        <ul class="list-disc pl-5 space-y-1" style="opacity: 0.95;">
                            <li>🐝 Bees, Wasps, Hornets</li>
                            <li>🐜 Fire Ants</li>
                        </ul>
                    </div>
                    <!-- Others -->
                    <div class="gradient-card" style="background: linear-gradient(135deg, #6366f1 0%, #818cf8 100%);">
                        <div class="flex items-center gap-3 mb-3">
                            <i class="fas fa-hand-holding-medical fa-2x float-slow"></i>
                            <h4 class="font-bold text-xl">Others</h4>
                        </div>
                        <ul class="list-disc pl-5 space-y-1" style="opacity: 0.95;">
                            <li>🧤 Latex</li>
                            <li>🏃 Exercise-induced</li>
                            <li>❓ Idiopathic (Unknown)</li>
                        </ul>
                    </div>
                </div>
                <div class="nav-buttons mt-6">
                    <button class="btn btn-secondary" data-on-click="prevSlide()">Back</button>
                    <button class="btn" data-on-click="nextSlide()">Symptoms <i class="fas fa-arrow-right"></i></button>
                </div>
            </div>
        </div>
    </div>
    <div class="slide" id="slide4">
        <div class="container">
            <div class="header">
                <h1><i class="fas fa-stethoscope icon-pulse" style="margin-right: 12px; color: #3b82f6;"></i>Clinical
                    Presentation</h1>
                <p>Recognizing Anaphylaxis 👀</p>
            </div>
            <div class="content">
                <h2 class="section-title"><i class="fas fa-notes-medical mr-2"></i>Multi-System Involvement</h2>
                <div class="grid-2 stagger-container">
                    <!-- Cutaneous -->
                    <div class="gradient-card" style="background: linear-gradient(135deg, #f472b6 0%, #db2777 100%);">
                        <div class="flex items-center gap-3 mb-2">
                            <i class="fas fa-hand-dots fa-2x float-slow" style="color: white;"></i>
                            <h3 class="font-bold text-xl text-white">Cutaneous (80-90%)</h3>
                        </div>
                        <p class="text-white text-sm opacity-90">Hives (Urticaria), Itching (Pruritus), Flushing,
                            Swelling (Angioedema).</p>
                    </div>
                    <!-- Respiratory -->
                    <div class="gradient-card" style="background: linear-gradient(135deg, #60a5fa 0%, #2563eb 100%);">
                        <div class="flex items-center gap-3 mb-2">
                            <i class="fas fa-lungs fa-2x float-slow" style="color: white;"></i>
                            <h3 class="font-bold text-xl text-white">Respiratory (70%)</h3>
                        </div>
                        <p class="text-white text-sm opacity-90">Shortness of breath, Wheezing, Stridor (Upper airway),
                            Cough.</p>
                    </div>
                    <!-- Cardiovascular -->
                    <div class="gradient-card" style="background: linear-gradient(135deg, #f87171 0%, #dc2626 100%);">
                        <div class="flex items-center gap-3 mb-2">
                            <i class="fas fa-heart-crack fa-2x float-slow" style="color: white;"></i>
                            <h3 class="font-bold text-xl text-white">Cardiovascular (10-45%)</h3>
                        </div>
                        <p class="text-white text-sm opacity-90">Hypotension (Shock), Tachycardia, Dizziness, Syncope.
                        </p>
                    </div>
                    <!-- Gastrointestinal -->
                    <div class="gradient-card" style="background: linear-gradient(135deg, #fbbf24 0%, #d97706 100%);">
                        <div class="flex items-center gap-3 mb-2">
                            <i class="fas fa-stomach-sick fa-2x float-slow" style="color: white;"></i>
                            <h3 class="font-bold text-xl text-white">Gastrointestinal (30-45%)</h3>
                        </div>
                        <p class="text-white text-sm opacity-90">Nausea, Vomiting, Abdominal Pain, Diarrhea.</p>
                    </div>
                </div>
                <div class="highlight-box danger mt-6" style="border-left: 5px solid #dc2626;">
                    <p class="font-bold text-center text-lg"><i class="fas fa-clipboard-check mr-2"></i>Diagnostic
                        Criteria</p>
                    <p class="text-sm text-center mt-1">Acute onset (minutes to hours) with skin/mucosal involvement
                        <strong>AND</strong> either Respiratory compromise <strong>OR</strong> Reduced BP.
                    </p>
                </div>
                <div class="nav-buttons mt-4">
                    <button class="btn btn-secondary" data-on-click="prevSlide()">Back</button>
                    <button class="btn" data-on-click="nextSlide()">Management <i
                            class="fas fa-arrow-right"></i></button>
                </div>
            </div>
        </div>
    </div>
    <div class="slide" id="slide5">
        <div class="container">
            <div class="header">
                <h1><i class="fas fa-truck-medical icon-bounce"
                        style="margin-right: 12px; color: #ef4444;"></i>Immediate Management</h1>
                <p>Act Fast, Save Life 🚑</p>
            </div>
            <div class="content">
                <h2 class="section-title">The ABCDE Approach</h2>
                <div class="space-y-3 stagger-container">
                    <!-- A -->
                    <div class="card flex items-center gap-4 hover-lift" style="padding: 12px;">
                        <div
                            class="bg-blue-100 p-3 rounded-full text-blue-600 font-bold text-xl w-12 h-12 flex items-center justify-center icon-pulse">
                            A</div>
                        <div>
                            <h4 class="font-bold text-blue-700">Airway</h4>
                            <p class="text-sm text-gray-600">Assess for patency. Look for stridor/tongue swelling. Early
                                intubation if threatened.</p>
                        </div>
                    </div>
                    <!-- B -->
                    <div class="card flex items-center gap-4 hover-lift" style="padding: 12px;">
                        <div class="bg-indigo-100 p-3 rounded-full text-indigo-600 font-bold text-xl w-12 h-12 flex items-center justify-center icon-pulse"
                            style="animation-delay: 0.2s;">B</div>
                        <div>
                            <h4 class="font-bold text-indigo-700">Breathing</h4>
                            <p class="text-sm text-gray-600">High-flow oxygen (15L/min NRB). Nebulized Albuterol for
                                wheezing.</p>
                        </div>
                    </div>
                    <!-- C -->
                    <div class="card flex items-center gap-4 hover-lift" style="padding: 12px;">
                        <div class="bg-green-100 p-3 rounded-full text-green-600 font-bold text-xl w-12 h-12 flex items-center justify-center icon-pulse"
                            style="animation-delay: 0.4s;">C</div>
                        <div>
                            <h4 class="font-bold text-green-700">Circulation</h4>
                            <p class="text-sm text-gray-600">IV Access. Fluid bolus (20ml/kg) for hypotension. Cardiac
                                monitoring.</p>
                        </div>
                    </div>
                    <!-- D -->
                    <div class="card flex items-center gap-4 hover-lift"
                        style="padding: 12px; border-left: 4px solid #dc2626;">
                        <div class="bg-red-100 p-3 rounded-full text-red-600 font-bold text-xl w-12 h-12 flex items-center justify-center icon-pulse"
                            style="animation-delay: 0.6s;">D</div>
                        <div>
                            <h4 class="font-bold text-red-600">Discontinue Trigger & DRUGS</h4>
                            <p class="text-sm font-bold text-gray-700">Stop any infusion if suspected. <span
                                    class="text-red-600">GIVE EPINEPHRINE IMMEDIATELY.</span></p>
                        </div>
                    </div>
                    <!-- E -->
                    <div class="card flex items-center gap-4 hover-lift" style="padding: 12px;">
                        <div class="bg-purple-100 p-3 rounded-full text-purple-600 font-bold text-xl w-12 h-12 flex items-center justify-center icon-pulse"
                            style="animation-delay: 0.8s;">E</div>
                        <div>
                            <h4 class="font-bold text-purple-700">Evaluate Response</h4>
                            <p class="text-sm text-gray-600">Reassess vitals every 5 minutes. Prepare for repeat
                                epinephrine.</p>
                        </div>
                    </div>
                </div>
                <div class="nav-buttons mt-6">
                    <button class="btn btn-secondary" data-on-click="prevSlide()">Back</button>
                    <button class="btn" data-on-click="nextSlide()">Epinephrine <i
                            class="fas fa-arrow-right"></i></button>
                </div>
            </div>
        </div>
    </div>
    <div class="slide" id="slide6">
        <div class="container">
            <div class="header">
                <h1><i class="fas fa-syringe icon-pulse" style="margin-right: 12px; color: #10b981;"></i>Epinephrine
                </h1>
                <p>The Life-Saving Intervention ⚡</p>
            </div>
            <div class="content">
                <h2 class="section-title">IM Epinephrine Dosing</h2>
                <div class="grid-2 stagger-container">
                    <div class="gradient-card" style="background: linear-gradient(135deg, #059669 0%, #10b981 100%);">
                        <div class="flex items-center gap-3 mb-3">
                            <i class="fas fa-user fa-2x float-slow" style="color: white;"></i>
                            <h4 class="font-bold text-xl text-white">Adult</h4>
                        </div>
                        <p class="text-3xl font-bold text-white mt-2 mb-1">0.3 - 0.5 mg IM</p>
                        <p class="text-white text-sm opacity-90">Use <strong>1:1,000</strong> concentration (1
                            mg/mL).<br>Inject into mid-anterolateral thigh.</p>
                    </div>
                    <div class="gradient-card" style="background: linear-gradient(135deg, #0ea5e9 0%, #38bdf8 100%);">
                        <div class="flex items-center gap-3 mb-3">
                            <i class="fas fa-child fa-2x float-slow" style="color: white;"></i>
                            <h4 class="font-bold text-xl text-white">Pediatric</h4>
                        </div>
                        <p class="text-3xl font-bold text-white mt-2 mb-1">0.01 mg/kg IM</p>
                        <p class="text-white text-sm opacity-90">Max single dose <strong>0.3 mg</strong> in
                            children.<br>Use auto-injector if available.</p>
                    </div>
                </div>
                <div class="highlight-box warning mt-6" style="border-left: 5px solid #f59e0b;">
                    <div class="flex items-center gap-3">
                        <i class="fas fa-clock fa-2x text-warning icon-bounce"></i>
                        <div>
                            <p class="font-bold text-lg">Repeat Dosing</p>
                            <p class="text-sm">Repeat every <strong>5-15 minutes</strong> if symptoms persist or recur.
                                Most patients respond to 1-2 doses.</p>
                        </div>
                    </div>
                </div>
                <div class="nav-buttons mt-6">
                    <button class="btn btn-secondary" data-on-click="prevSlide()">Back</button>
                    <button class="btn" data-on-click="nextSlide()">Adjuncts <i class="fas fa-arrow-right"></i></button>
                </div>
            </div>
        </div>
    </div>
    <div class="slide" id="slide7">
        <div class="container">
            <div class="header">
                <h1><i class="fas fa-prescription-bottle-medical icon-pulse"
                        style="margin-right: 12px; color: #8b5cf6;"></i>Adjunct Therapies</h1>
                <p>Supportive & Secondary Treatments 💊</p>
            </div>
            <div class="content">
                <h2 class="section-title text-danger"><i class="fas fa-ban mr-2"></i>Adjuncts Do NOT Replace Epinephrine
                </h2>
                <div class="grid-2 stagger-container">
                    <!-- Antihistamines -->
                    <div class="card hover-lift" style="border-top: 4px solid #3b82f6;">
                        <h4 class="font-bold text-primary mb-2"><i class="fas fa-pills mr-2"></i>Antihistamines</h4>
                        <p class="text-sm text-gray-600">Diphenhydramine or cetirizine for hives/itching only. <strong
                                class="text-danger">Does not reverse shock.</strong></p>
                    </div>
                    <!-- Steroids -->
                    <div class="card hover-lift" style="border-top: 4px solid #f59e0b;">
                        <h4 class="font-bold text-warning mb-2"><i class="fas fa-vial mr-2"></i>Steroids</h4>
                        <p class="text-sm text-gray-600">Methylprednisolone/Prednisone has <strong>delayed onset</strong>
                            and is <strong>not recommended routinely</strong> to prevent biphasic reactions. Consider it
                            mainly for refractory reactions, ongoing asthma, or specialist-directed care.</p>
                    </div>
                    <!-- Bronchodilators -->
                    <div class="card hover-lift" style="border-top: 4px solid #10b981;">
                        <h4 class="font-bold text-success mb-2"><i class="fas fa-lungs mr-2"></i>Bronchodilators</h4>
                        <p class="text-sm text-gray-600">Albuterol nebulizer helps with wheezing/bronchospasm. Secondary
                            to Epinephrine.</p>
                    </div>
                    <!-- Fluids -->
                    <div class="card hover-lift" style="border-top: 4px solid #6b7280;">
                        <h4 class="font-bold text-gray-600 mb-2"><i class="fas fa-water mr-2"></i>Fluids</h4>
                        <p class="text-sm text-gray-600">Normal saline boluses (20ml/kg) for hypotension and
                            distributive shock.</p>
                    </div>
                </div>
                <div class="nav-buttons mt-6">
                    <button class="btn btn-secondary" data-on-click="prevSlide()">Back</button>
                    <button class="btn" data-on-click="nextSlide()">Biphasic Rxn <i
                            class="fas fa-arrow-right"></i></button>
                </div>
            </div>
        </div>
    </div>
    <div class="slide" id="slide8">
        <div class="container">
            <div class="header">
                <h1><i class="fas fa-rotate-right icon-spin-slow"
                        style="margin-right: 12px; color: #f59e0b;"></i>Biphasic Reaction</h1>
                <p>Danger After Improvement ⚠️</p>
            </div>
            <div class="content">
                <h2 class="section-title">Monitoring & Observation</h2>
                <div class="glass-card mb-6">
                    <div class="flex items-start gap-4">
                        <i class="fas fa-eye fa-2x text-primary mt-1"></i>
                        <div>
                            <p class="text-lg font-bold">Observation Period</p>
                            <p class="text-sm mt-1">Biphasic reactions can occur hours after initial resolution. Observe
                                patients for at least <strong>4-6 hours</strong> (longer if severe reaction or required
                                multiple epinephrine doses).</p>
                        </div>
                    </div>
                    <hr class="my-4" style="border-color: rgba(255,255,255,0.1);">
                    <h4 class="font-bold mb-2">High Risk Factors:</h4>
                    <ul class="list-disc pl-6 space-y-2 stagger-container">
                        <li><i class="fas fa-arrow-up text-danger mr-2"></i>Severe initial reaction</li>
                        <li><i class="fas fa-clock text-warning mr-2"></i>Delayed epinephrine administration</li>
                        <li><i class="fas fa-lungs text-primary mr-2"></i>History of Asthma</li>
                    </ul>
                </div>
                <div class="highlight-box warning mt-6" style="border-left: 5px solid #f59e0b;">
                    <p class="font-bold text-lg"><i class="fas fa-prescription-bottle mr-2"></i>Discharge Plan</p>
                    <p class="mt-1">Always discharge with <strong>Epi auto-injector</strong> and clear return
                        instructions.</p>
                </div>
                <div class="nav-buttons mt-6">
                    <button class="btn btn-secondary" data-on-click="prevSlide()">Back</button>
                    <button class="btn" data-on-click="nextSlide()">Severity <i class="fas fa-arrow-right"></i></button>
                </div>
            </div>
        </div>
    </div>
    <!-- NEW SLIDE 9: Severity Grading -->
    <div class="slide" id="slide9">
        <div class="container">
            <div class="header">
                <h1><i class="fas fa-layer-group" style="margin-right: 12px; color: #3b82f6;"></i> Severity Grading</h1>
                <p>Classifying the Reaction 📊</p>
            </div>
            <div class="content">
                <h2 class="section-title">World Allergy Organization Grading</h2>
                <div class="space-y-3 stagger-container">
                    <!-- Grade 1 -->
                    <div class="glass-card hover-lift" style="border-left:6px solid #22c55e; padding: 12px 16px;">
                        <div class="flex items-center gap-4">
                            <div class="text-3xl font-bold text-success">1</div>
                            <div>
                                <h4 class="font-bold text-success">Mild - Cutaneous Only</h4>
                                <p class="text-sm text-gray-600">Generalized urticaria, angioedema, or pruritus without
                                    systemic symptoms.</p>
                            </div>
                        </div>
                    </div>
                    <!-- Grade 2 -->
                    <div class="glass-card hover-lift" style="border-left:6px solid #f59e0b; padding: 12px 16px;">
                        <div class="flex items-center gap-4">
                            <div class="text-3xl font-bold text-warning">2</div>
                            <div>
                                <h4 class="font-bold text-warning">Moderate - Multi-system</h4>
                                <p class="text-sm text-gray-600">GI symptoms (nausea, vomiting), mild respiratory
                                    symptoms (rhinorrhea, cough).</p>
                            </div>
                        </div>
                    </div>
                    <!-- Grade 3 -->
                    <div class="glass-card hover-lift" style="border-left:6px solid #ef4444; padding: 12px 16px;">
                        <div class="flex items-center gap-4">
                            <div class="text-3xl font-bold text-danger">3</div>
                            <div>
                                <h4 class="font-bold text-danger">Severe - Life-threatening</h4>
                                <p class="text-sm text-gray-600">Bronchospasm, stridor, hypotension, arrhythmia, altered
                                    consciousness.</p>
                            </div>
                        </div>
                    </div>
                    <!-- Grade 4 -->
                    <div class="glass-card hover-lift" style="border-left:6px solid #7c3aed; padding: 12px 16px;">
                        <div class="flex items-center gap-4">
                            <div class="text-3xl font-bold" style="color:#7c3aed">4</div>
                            <div>
                                <h4 class="font-bold" style="color:#7c3aed">Cardiac/Respiratory Arrest</h4>
                                <p class="text-sm text-gray-600">Requires immediate CPR and ACLS protocol with
                                    epinephrine.</p>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="nav-buttons mt-6">
                    <button class="btn btn-secondary" data-on-click="prevSlide()">Back</button>
                    <button class="btn" data-on-click="nextSlide()">Positioning <i
                            class="fas fa-arrow-right"></i></button>
                </div>
            </div>
        </div>
    </div>
    <!-- NEW SLIDE 10: Patient Positioning -->
    <div class="slide" id="slide10">
        <div class="container">
            <div class="header">
                <h1><i class="fas fa-bed icon-pulse" style="margin-right: 12px; color: #10b981;"></i> Patient
                    Positioning</h1>
                <p>Life-Saving Maneuver 🛌</p>
            </div>
            <div class="content">
                <h2 class="section-title">Critical Positioning Decisions</h2>
                <div class="grid-2 stagger-container">
                    <!-- Supine -->
                    <div class="gradient-card" style="background: linear-gradient(135deg, #10b981 0%, #34d399 100%);">
                        <div class="flex items-center gap-3 mb-2">
                            <i class="fas fa-person-arrow-down-to-line fa-2x text-white"></i>
                            <h3 class="font-bold text-lg text-white">Supine + Legs Up</h3>
                        </div>
                        <p class="text-sm text-white opacity-95">Default position for hypotension. Improves venous
                            return to heart.</p>
                    </div>
                    <!-- Semi-Recumbent -->
                    <div class="gradient-card" style="background: linear-gradient(135deg, #f59e0b 0%, #fbbf24 100%);">
                        <div class="flex items-center gap-3 mb-2">
                            <i class="fas fa-couch fa-2x text-white"></i>
                            <h3 class="font-bold text-lg text-white">Semi-Recumbent</h3>
                        </div>
                        <p class="text-sm text-white opacity-95">For respiratory distress with adequate BP. Easier
                            breathing.</p>
                    </div>
                    <!-- Left Lateral -->
                    <div class="gradient-card" style="background: linear-gradient(135deg, #3b82f6 0%, #60a5fa 100%);">
                        <div class="flex items-center gap-3 mb-2">
                            <i class="fas fa-person-pregnant fa-2x text-white"></i>
                            <h3 class="font-bold text-lg text-white">Left Lateral</h3>
                        </div>
                        <p class="text-sm text-white opacity-95">For pregnant patients to avoid IVC compression.</p>
                    </div>
                    <!-- Warning -->
                    <div class="gradient-card" style="background: linear-gradient(135deg, #ef4444 0%, #f87171 100%);">
                        <div class="flex items-center gap-3 mb-2">
                            <i class="fas fa-skull-crossbones fa-2x text-white icon-shudder"></i>
                            <h3 class="font-bold text-lg text-white">Avoid Upright</h3>
                        </div>
                        <p class="text-sm text-white opacity-95"><strong>NEVER</strong> sit/stand a hypotensive patient.
                            Risk of empty ventricle syndrome (Death).</p>
                    </div>
                </div>
                <div class="nav-buttons mt-6">
                    <button class="btn btn-secondary" data-on-click="prevSlide()">Back</button>
                    <button class="btn" data-on-click="nextSlide()">Refractory <i
                            class="fas fa-arrow-right"></i></button>
                </div>
            </div>
        </div>
    </div>
    <!-- NEW SLIDE 11: Refractory Anaphylaxis -->
    <div class="slide" id="slide11">
        <div class="container">
            <div class="header">
                <h1><i class="fas fa-rotate icon-spin-slow" style="margin-right: 12px; color: #ef4444;"></i> Refractory
                    Anaphylaxis</h1>
                <p>When Standard Therapy Fails 🛑</p>
            </div>
            <div class="content">
                <h2 class="section-title">Escalation Strategies</h2>
                <div class="space-y-3 stagger-container">
                    <!-- IV Epi -->
                    <div class="glass-card hover-lift" style="border-left: 6px solid #ef4444;">
                        <h4 class="font-bold text-danger mb-1"><i class="fas fa-syringe mr-2"></i>IV Epinephrine
                            Infusion</h4>
                        <p class="text-sm text-gray-700"><strong>0.1-1 mcg/kg/min</strong> continuous infusion. <span
                                class="text-xs text-gray-500">(For persistent hypotension after multiple IM
                                doses)</span></p>
                    </div>
                    <!-- Glucagon -->
                    <div class="glass-card hover-lift" style="border-left: 6px solid #f59e0b;">
                        <h4 class="font-bold text-warning mb-1"><i class="fas fa-prescription-bottle mr-2"></i>Glucagon
                        </h4>
                        <p class="text-sm text-gray-700"><strong>1-5 mg IV</strong> over 5 mins. <span
                                class="text-xs text-gray-500">(For patients on beta-blockers, bypasses blocked
                                receptors)</span></p>
                    </div>
                    <!-- Vasopressin -->
                    <div class="glass-card hover-lift" style="border-left: 6px solid #10b981;">
                        <h4 class="font-bold text-success mb-1"><i class="fas fa-droplet mr-2"></i>Vasopressin</h4>
                        <p class="text-sm text-gray-700"><strong>0.01-0.04 units/min</strong>. <span
                                class="text-xs text-gray-500">(For catecholamine-resistant shock)</span></p>
                    </div>
                    <!-- Methylene Blue -->
                    <div class="glass-card hover-lift" style="border-left: 6px solid #3b82f6;">
                        <h4 class="font-bold text-primary mb-1"><i class="fas fa-heart-pulse mr-2"></i>Methylene Blue
                        </h4>
                        <p class="text-sm text-gray-700"><strong>1-2 mg/kg IV</strong>. <span
                                class="text-xs text-gray-500">(Last resort for refractory distributive shock)</span></p>
                    </div>
                </div>
                <div class="nav-buttons mt-6">
                    <button class="btn btn-secondary" data-on-click="prevSlide()">Back</button>
                    <button class="btn" data-on-click="nextSlide()">Special Cases <i
                            class="fas fa-arrow-right"></i></button>
                </div>
            </div>
        </div>
    </div>
    <!-- NEW SLIDE 12: Special Populations -->
    <div class="slide" id="slide12">
        <div class="container">
            <div class="header">
                <h1><i class="fas fa-users icon-pulse" style="margin-right: 12px; color: #8b5cf6;"></i> Special
                    Populations</h1>
                <p>Unique Considerations 👥</p>
            </div>
            <div class="content">
                <h2 class="section-title">Modified Approaches</h2>
                <div class="grid-2 stagger-container">
                    <!-- Pregnancy -->
                    <div class="glass-card hover-lift">
                        <h4 class="font-bold text-pink-500 mb-2"><i class="fas fa-person-pregnant mr-2"></i>Pregnancy
                        </h4>
                        <ul class="text-sm list-disc pl-5 text-gray-700">
                            <li><strong>Epinephrine is SAFE</strong> <span class="text-xs">- do not delay!</span></li>
                            <li>Left lateral position to prevent compression.</li>
                            <li>Monitor fetus after stabilization.</li>
                        </ul>
                    </div>
                    <!-- Pediatrics -->
                    <div class="glass-card hover-lift">
                        <h4 class="font-bold text-blue-500 mb-2"><i class="fas fa-baby mr-2"></i>Pediatrics</h4>
                        <ul class="text-sm list-disc pl-5 text-gray-700">
                            <li><strong>0.01 mg/kg IM</strong> <span class="text-xs">(max 0.3mg pre-pubertal)</span>
                            </li>
                            <li>Use weight-based auto-injector.</li>
                            <li>Lateral thigh injection preferred.</li>
                        </ul>
                    </div>
                    <!-- Beta-Blockers -->
                    <div class="glass-card hover-lift">
                        <h4 class="font-bold text-warning mb-2"><i class="fas fa-pills mr-2"></i>Beta-Blockers</h4>
                        <ul class="text-sm list-disc pl-5 text-gray-700">
                            <li>May have <strong>paradoxical bradycardia</strong>.</li>
                            <li>Resistant to Epinephrine?</li>
                            <li>Consider <strong>Glucagon</strong> 1-5mg IV.</li>
                        </ul>
                    </div>
                    <!-- Cardiac -->
                    <div class="glass-card hover-lift">
                        <h4 class="font-bold text-purple-500 mb-2"><i class="fas fa-heart-pulse mr-2"></i>Cardiac
                            Disease</h4>
                        <ul class="text-sm list-disc pl-5 text-gray-700">
                            <li>Epinephrine is <strong>still indicated!</strong></li>
                            <li>Benefits outweigh risks of ischemia.</li>
                            <li>Monitor for arrhythmias.</li>
                        </ul>
                    </div>
                </div>
                <div class="nav-buttons mt-6">
                    <button class="btn btn-secondary" data-on-click="prevSlide()">Back</button>
                    <button class="btn" data-on-click="nextSlide()">Diagnosis <i
                            class="fas fa-arrow-right"></i></button>
                </div>
            </div>
        </div>
    </div>
    <!-- SLIDE 13: Differential Diagnosis -->
    <div class="slide" id="slide13">
        <div class="container">
            <div class="header">
                <h1><i class="fas fa-stethoscope icon-pulse" style="margin-right: 12px; color: #3b82f6;"></i>
                    Differential Diagnosis</h1>
                <p>What Else Could It Be? 🤔</p>
            </div>
            <div class="content">
                <h2 class="section-title">Mimics of Anaphylaxis</h2>
                <div class="grid-2 stagger-container">
                    <!-- Vasovagal -->
                    <div class="glass-card hover-lift" style="border-top: 4px solid #ef4444;">
                        <h4 class="font-bold text-danger mb-2"><i class="fas fa-face-flushed mr-2"></i>Vasovagal Syncope
                        </h4>
                        <p class="text-sm text-gray-600">Bradycardia + pale skin (vs tachycardia + flushing in
                            anaphylaxis). <strong>No urticaria</strong>.</p>
                    </div>
                    <!-- Asthma -->
                    <div class="glass-card hover-lift" style="border-top: 4px solid #f59e0b;">
                        <h4 class="font-bold text-warning mb-2"><i class="fas fa-wind mr-2"></i>Asthma Attack</h4>
                        <p class="text-sm text-gray-600">Wheezing without skin findings. No hypotension. History of
                            asthma.</p>
                    </div>
                    <!-- Panic Attack -->
                    <div class="glass-card hover-lift" style="border-top: 4px solid #3b82f6;">
                        <h4 class="font-bold text-primary mb-2"><i class="fas fa-brain mr-2"></i>Panic Attack</h4>
                        <p class="text-sm text-gray-600">Hyperventilation, paresthesias. No objective findings. Normal
                            vitals.</p>
                    </div>
                    <!-- Scombroid -->
                    <div class="glass-card hover-lift" style="border-top: 4px solid #10b981;">
                        <h4 class="font-bold text-success mb-2"><i class="fas fa-fish mr-2"></i>Scombroid Poisoning</h4>
                        <p class="text-sm text-gray-600">Histamine in spoiled fish. Flushing, urticaria. Usually
                            responds to antihistamines alone.</p>
                    </div>
                </div>
                <div class="highlight-box mt-6"
                    style="background: rgba(59, 130, 246, 0.1); border-left: 5px solid #3b82f6;">
                    <p class="font-bold text-lg text-primary"><i class="fas fa-lightbulb icon-bounce mr-2"></i>Key Pearl
                    </p>
                    <p class="text-sm">When in doubt, <strong>treat for anaphylaxis!</strong> The risk of NOT treating
                        is far greater than the risk of epinephrine.</p>
                </div>
                <div class="nav-buttons mt-6">
                    <button class="btn btn-secondary" data-on-click="prevSlide()">Back</button>
                    <button class="btn" data-on-click="nextSlide()">Auto-Injectors <i
                            class="fas fa-arrow-right"></i></button>
                </div>
            </div>
        </div>
    </div>
    <!-- SLIDE 14: Auto-Injectors -->
    <div class="slide" id="slide14">
        <div class="container">
            <div class="header">
                <h1><i class="fas fa-syringe icon-pulse" style="margin-right: 12px; color: #10b981;"></i> Auto-Injectors
                </h1>
                <p>EpiPen & Alternatives 💉</p>
            </div>
            <div class="content">
                <h2 class="section-title">Available Devices</h2>
                <div class="grid-2 stagger-container">
                    <!-- EpiPen -->
                    <div class="glass-card hover-lift">
                        <div class="flex items-center gap-3 mb-2">
                            <i class="fas fa-syringe fa-2x text-primary"></i>
                            <h3 class="font-bold text-lg text-primary">EpiPen®</h3>
                        </div>
                        <p class="text-sm text-gray-600">0.3mg (adult) or 0.15mg (pediatric). <br><strong>Inject into
                                outer thigh. Hold 10 seconds.</strong></p>
                    </div>
                    <!-- Auvi-Q -->
                    <div class="glass-card hover-lift">
                        <div class="flex items-center gap-3 mb-2">
                            <i class="fas fa-volume-up fa-2x text-success"></i>
                            <h3 class="font-bold text-lg text-success">Auvi-Q®</h3>
                        </div>
                        <p class="text-sm text-gray-600">Audio instructions guide you through injection. Same dosing as
                            EpiPen.</p>
                    </div>
                    <!-- Generic -->
                    <div class="glass-card hover-lift">
                        <div class="flex items-center gap-3 mb-2">
                            <i class="fas fa-tag fa-2x text-warning"></i>
                            <h3 class="font-bold text-lg text-warning">Generic</h3>
                        </div>
                        <p class="text-sm text-gray-600">Authorized generic versions available at lower cost. Same
                            efficacy.</p>
                    </div>
                    <!-- Syringe -->
                    <div class="glass-card hover-lift">
                        <div class="flex items-center gap-3 mb-2">
                            <i class="fas fa-prescription fa-2x text-danger"></i>
                            <h3 class="font-bold text-lg text-danger">Prefilled Syringe</h3>
                        </div>
                        <p class="text-sm text-gray-600">Manual syringe with 1:1000 epinephrine. Requires training but
                            cheapest option.</p>
                    </div>
                </div>
                <div class="highlight-box warning mt-6" style="border-left: 5px solid #f59e0b;">
                    <p class="font-bold text-lg"><i
                            class="fas fa-exclamation-triangle mr-2 text-warning icon-bounce"></i>Prescription Rule</p>
                    <p class="text-sm mt-1">Always prescribe <strong>TWO</strong> auto-injectors! ~20% of reactions
                        require a second dose.</p>
                </div>
                <div class="nav-buttons mt-6">
                    <button class="btn btn-secondary" data-on-click="prevSlide()">Back</button>
                    <button class="btn" data-on-click="nextSlide()">Case Study <i
                            class="fas fa-arrow-right"></i></button>
                </div>
            </div>
        </div>
    </div>
    <!-- SLIDE 15: Interactive Case Study 1 -->
    <div class="slide" id="slide15">
        <div class="container">
            <div class="header">
                <h1><i class="fas fa-user-injured icon-pulse" style="margin-right: 12px; color: #ef4444;"></i> Case
                    Study</h1>
                <p>Apply Your Knowledge 🧠</p>
            </div>
            <div class="content">
                <h2 class="section-title">Case: 28-year-old Female</h2>
                <div class="glass-card mb-6" style="border-left: 6px solid #3b82f6;">
                    <p class="text-lg"><strong>Scenario:</strong> A 28-year-old woman develops diffuse hives, throat
                        tightness, and feels "like she's going to pass out" 10 minutes after eating shrimp at a
                        restaurant.</p>
                    <div class="mt-3 flex gap-4 text-sm font-bold text-gray-700">
                        <span class="bg-red-100 text-red-700 px-3 py-1 rounded-full">BP 78/50 📉</span>
                        <span class="bg-red-100 text-red-700 px-3 py-1 rounded-full">HR 120 📈</span>
                        <span class="bg-yellow-100 text-yellow-700 px-3 py-1 rounded-full">O2 sat 94%</span>
                    </div>
                </div>
                <div class="highlight-box danger mb-6 icon-bounce-slow">
                    <p class="font-bold text-xl text-center"><i class="fas fa-question-circle mr-2"></i>What is your
                        FIRST action?</p>
                </div>
                <div class="grid-2 stagger-container">
                    <div class="glass-card hover-lift interactive-card cursor-pointer"
                        data-on-click="showCaseAnswer(1)">
                        <h4 class="font-bold text-center"><i class="fas fa-stethoscope mr-2 text-blue-500"></i>Check
                            airway</h4>
                    </div>
                    <div class="glass-card hover-lift interactive-card cursor-pointer"
                        data-on-click="showCaseAnswer(2)">
                        <h4 class="font-bold text-center"><i class="fas fa-syringe mr-2 text-red-500"></i>Give
                            Epinephrine IM</h4>
                    </div>
                    <div class="glass-card hover-lift interactive-card cursor-pointer"
                        data-on-click="showCaseAnswer(3)">
                        <h4 class="font-bold text-center"><i class="fas fa-pills mr-2 text-yellow-500"></i>Give Benadryl
                        </h4>
                    </div>
                    <div class="glass-card hover-lift interactive-card cursor-pointer"
                        data-on-click="showCaseAnswer(4)">
                        <h4 class="font-bold text-center"><i class="fas fa-bed mr-2 text-purple-500"></i>Lay patient
                            flat</h4>
                    </div>
                </div>
                <div id="case1-answer"
                    class="hidden mt-4 p-4 bg-green-50 rounded-lg border-l-4 border-green-500 shadow-md transition-all duration-300">
                </div>
                <div class="nav-buttons mt-6">
                    <button class="btn btn-secondary" data-on-click="prevSlide()">Back</button>
                    <button class="btn" data-on-click="nextSlide()">Prevention <i
                            class="fas fa-arrow-right"></i></button>
                </div>
            </div>
        </div>
    </div>
    <!-- SLIDE 16: Prevention & Long-term Management -->
    <div class="slide" id="slide16">
        <div class="container">
            <div class="header">
                <h1><i class="fas fa-shield-heart icon-pulse" style="margin-right: 12px; color: #10b981;"></i>
                    Prevention</h1>
                <p>Long-term Management 🛡️</p>
            </div>
            <div class="content">
                <h2 class="section-title">After the ED Visit</h2>
                <div class="space-y-4 stagger-container">
                    <!-- Step 1 -->
                    <div class="glass-card hover-lift flex items-center gap-4">
                        <div
                            class="bg-blue-100 p-3 rounded-full text-blue-600 font-bold w-12 h-12 flex items-center justify-center text-xl shadow-sm">
                            1</div>
                        <div>
                            <h4 class="font-bold text-blue-700">Allergist Referral</h4>
                            <p class="text-sm text-gray-600">Skin testing, specific IgE testing to identify triggers.
                            </p>
                        </div>
                    </div>
                    <!-- Step 2 -->
                    <div class="glass-card hover-lift flex items-center gap-4">
                        <div
                            class="bg-green-100 p-3 rounded-full text-green-600 font-bold w-12 h-12 flex items-center justify-center text-xl shadow-sm">
                            2</div>
                        <div>
                            <h4 class="font-bold text-green-700">Avoidance Education</h4>
                            <p class="text-sm text-gray-600">Teach patient to read labels, recognize hidden allergens.
                            </p>
                        </div>
                    </div>
                    <!-- Step 3 -->
                    <div class="glass-card hover-lift flex items-center gap-4">
                        <div
                            class="bg-yellow-100 p-3 rounded-full text-yellow-600 font-bold w-12 h-12 flex items-center justify-center text-xl shadow-sm">
                            3</div>
                        <div>
                            <h4 class="font-bold text-yellow-700">Auto-injector Training</h4>
                            <p class="text-sm text-gray-600">Demonstrate use. Prescribe 2 devices. Review expiration
                                dates.</p>
                        </div>
                    </div>
                    <!-- Step 4 -->
                    <div class="glass-card hover-lift flex items-center gap-4">
                        <div
                            class="bg-red-100 p-3 rounded-full text-red-600 font-bold w-12 h-12 flex items-center justify-center text-xl shadow-sm">
                            4</div>
                        <div>
                            <h4 class="font-bold text-red-700">Medical Alert</h4>
                            <p class="text-sm text-gray-600">Bracelet/necklace indicating allergy.</p>
                        </div>
                    </div>
                </div>
                <div class="nav-buttons mt-6">
                    <button class="btn btn-secondary" data-on-click="prevSlide()">Back</button>
                    <button class="btn" data-on-click="nextSlide()">Discharge <i
                            class="fas fa-arrow-right"></i></button>
                </div>
            </div>
        </div>
    </div>
    <!-- SLIDE 17: Discharge Planning -->
    <div class="slide" id="slide17">
        <div class="container">
            <div class="header">
                <h1><i class="fas fa-clipboard-list icon-pulse" style="margin-right: 12px; color: #3b82f6;"></i>
                    Discharge Planning</h1>
                <p>Essential Instructions 📝</p>
            </div>
            <div class="content">
                <h2 class="section-title">Before Leaving the ED</h2>
                <div class="grid-2 stagger-container">
                    <div class="highlight-box"
                        style="border-left: 5px solid #10b981; background: rgba(16, 185, 129, 0.1);">
                        <h4 class="font-bold mb-2 text-success"><i class="fas fa-syringe mr-2"></i>Prescriptions</h4>
                        <ul class="text-sm list-disc pl-5 text-gray-700 font-medium">
                            <li>Epinephrine auto-injector <strong>x2</strong></li>
                            <li>Oral antihistamine PRN</li>
                            <li>Consider steroids only for refractory symptoms, asthma, or specialist-directed care</li>
                        </ul>
                    </div>
                    <div class="highlight-box warning"
                        style="border-left: 5px solid #ef4444; background: rgba(239, 68, 68, 0.1);">
                        <h4 class="font-bold mb-2 text-danger"><i class="fas fa-hospital mr-2"></i>Return Precautions
                        </h4>
                        <ul class="text-sm list-disc pl-5 text-gray-700 font-medium">
                            <li>Return if symptoms recur</li>
                            <li>Watch for biphasic reaction</li>
                            <li>Observation is risk-stratified: many need at least 4-6h, longer if severe or recurrent</li>
                        </ul>
                    </div>
                </div>
                <div class="glass-card mt-6" style="border-left: 6px solid #8b5cf6;">
                    <h4 class="font-bold text-purple-600 mb-2"><i class="fas fa-graduation-cap mr-2"></i>Patient
                        Education</h4>
                    <p class="text-sm text-gray-700">Teach signs of anaphylaxis, proper auto-injector technique, and when
                        to seek emergency care after self-administration of epinephrine, especially if symptoms persist,
                        recur, are severe, or a second dose is needed.</p>
                </div>
                <div class="nav-buttons mt-6">
                    <button class="btn btn-secondary" data-on-click="prevSlide()">Back</button>
                    <button class="btn" data-on-click="nextSlide()">Key Points <i
                            class="fas fa-arrow-right"></i></button>
                </div>
            </div>
        </div>
    </div>
    <!-- SLIDE 18: Key Takeaways -->
    <div class="slide" id="slide18">
        <div class="container">
            <div class="header">
                <h1><i class="fas fa-star icon-spin-slow" style="margin-right: 12px; color: #fbbf24;"></i> Key Takeaways
                </h1>
                <p>Summary 🌟</p>
            </div>
            <div class="content">
                <h2 class="section-title">Remember These Points</h2>
                <div class="space-y-3 stagger-container">
                    <div class="glass-card hover-lift flex items-center gap-3">
                        <i class="fas fa-check-circle text-success text-2xl"></i>
                        <p class="font-bold text-gray-800">Epinephrine is FIRST-LINE - no contraindications in
                            anaphylaxis!</p>
                    </div>
                    <div class="glass-card hover-lift flex items-center gap-3">
                        <i class="fas fa-check-circle text-success text-2xl"></i>
                        <p class="font-bold text-gray-800">IM injection into anterolateral thigh - 0.3-0.5mg adult.</p>
                    </div>
                    <div class="glass-card hover-lift flex items-center gap-3">
                        <i class="fas fa-check-circle text-success text-2xl"></i>
                        <p class="font-bold text-gray-800">Position supine with legs elevated - avoid sitting/standing!
                        </p>
                    </div>
                    <div class="glass-card hover-lift flex items-center gap-3">
                        <i class="fas fa-check-circle text-success text-2xl"></i>
                        <p class="font-bold text-gray-800">Antihistamines are adjuncts, and steroids are not routine rescue therapy.</p>
                    </div>
                    <div class="glass-card hover-lift flex items-center gap-3">
                        <i class="fas fa-check-circle text-success text-2xl"></i>
                        <p class="font-bold text-gray-800">Observation should be risk-stratified: many need at least 4-6 hours, with longer monitoring for severe, refractory, or recurrent reactions.</p>
                    </div>
                    <div class="glass-card hover-lift flex items-center gap-3">
                        <i class="fas fa-check-circle text-success text-2xl"></i>
                        <p class="font-bold text-gray-800">Discharge with 2 auto-injectors and clear emergency-care instructions if symptoms persist, recur, or a second dose is needed.</p>
                    </div>
                </div>
                <div class="nav-buttons mt-6">
                    <button class="btn btn-secondary" data-on-click="prevSlide()">Back</button>
                    <button class="btn" data-on-click="nextSlide()">Interactive Check <i
                            class="fas fa-arrow-right"></i></button>
                </div>
            </div>
        </div>
    </div>
    <!-- SLIDE 19: Interactive Medication Order -->
    <div class="slide" id="slide19">
        <div class="container">
            <div class="header">
                <h1><i class="fas fa-list-ol icon-pulse" style="margin-right: 12px; color: #3b82f6;"></i> Priority Check
                </h1>
                <p>Test Your Understanding 🧠</p>
            </div>
            <div class="content">
                <h2 class="section-title">Drag to Order: Anaphylaxis Treatment</h2>
                <p class="text-sm mb-4">Click items in the correct order of priority:</p>
                <div id="priority-items" class="space-y-2 stagger-container">
                    <div class="glass-card hover-lift priority-item cursor-pointer" data-order="2"
                        data-on-click="selectPriority(this)">
                        <h4 class="font-bold"><i class="fas fa-bed mr-2 text-primary"></i>Position patient supine</h4>
                    </div>
                    <div class="glass-card hover-lift priority-item cursor-pointer" data-order="1"
                        data-on-click="selectPriority(this)">
                        <h4 class="font-bold"><i class="fas fa-syringe mr-2 text-danger"></i>Give Epinephrine IM</h4>
                    </div>
                    <div class="glass-card hover-lift priority-item cursor-pointer" data-order="4"
                        data-on-click="selectPriority(this)">
                        <h4 class="font-bold"><i class="fas fa-pills mr-2 text-warning"></i>Antihistamine</h4>
                    </div>
                    <div class="glass-card hover-lift priority-item cursor-pointer" data-order="3"
                        data-on-click="selectPriority(this)">
                        <h4 class="font-bold"><i class="fas fa-wind mr-2 text-success"></i>High-flow O2</h4>
                    </div>
                </div>
                <div id="priority-result" class="hidden mt-4 p-4 rounded-lg shadow-md transition-all"></div>
                <div id="priority-selected" class="mt-4 p-3 bg-gray-50 rounded-lg min-h-[50px] border border-gray-200">
                    <span class="text-sm text-gray-500">Click items above in order...</span>
                </div>
                <div class="nav-buttons mt-6">
                    <button class="btn btn-secondary" data-on-click="prevSlide()">Back</button>
                    <button class="btn" data-on-click="nextSlide()">Quiz <i class="fas fa-arrow-right"></i></button>
                </div>
            </div>
        </div>
    </div>
    <!-- SLIDE 20: Interactive Algorithm -->
    <div class="slide" id="slide20">
        <div class="container">
            <div class="header">
                <h1><i class="fas fa-sitemap"></i> Treatment Algorithm</h1>
                <p>Visual Guide</p>
            </div>
            <div class="content">
                <h2 class="section-title">Anaphylaxis Management Flow</h2>
                <div class="card p-4">
                    <div class="text-center space-y-3">
                        <div
                            style="background: linear-gradient(135deg, #ef4444, #dc2626); color: white; padding: 12px; border-radius: 8px; font-weight: bold;">
                            <i class="fas fa-triangle-exclamation mr-2"></i>Recognize Anaphylaxis
                        </div>
                        <div style="font-size: 1.5rem; color: var(--text-secondary);">↓</div>
                        <div
                            style="background: linear-gradient(135deg, #22c55e, #16a34a); color: white; padding: 12px; border-radius: 8px; font-weight: bold;">
                            <i class="fas fa-syringe mr-2"></i>EPINEPHRINE IM (0.3-0.5mg)
                        </div>
                        <div style="font-size: 1.5rem; color: var(--text-secondary);">↓</div>
                        <div class="grid-2 gap-2">
                            <div
                                style="background: linear-gradient(135deg, #3b82f6, #2563eb); color: white; padding: 8px; border-radius: 8px; font-size: 0.875rem;">
                                <i class="fas fa-bed mr-1"></i>Supine + Legs Up
                            </div>
                            <div
                                style="background: linear-gradient(135deg, #3b82f6, #2563eb); color: white; padding: 8px; border-radius: 8px; font-size: 0.875rem;">
                                <i class="fas fa-phone mr-1"></i>Call for Help
                            </div>
                        </div>
                        <div style="font-size: 1.5rem; color: var(--text-secondary);">↓</div>
                        <div class="grid-2 gap-2">
                            <div
                                style="background: linear-gradient(135deg, #f59e0b, #d97706); color: white; padding: 8px; border-radius: 8px; font-size: 0.875rem;">
                                <i class="fas fa-wind mr-1"></i>O2 + Albuterol
                            </div>
                            <div
                                style="background: linear-gradient(135deg, #f59e0b, #d97706); color: white; padding: 8px; border-radius: 8px; font-size: 0.875rem;">
                                <i class="fas fa-droplet mr-1"></i>IV Fluids
                            </div>
                        </div>
                        <div style="font-size: 1.5rem; color: var(--text-secondary);">↓</div>
                        <div
                            style="background: linear-gradient(135deg, #a855f7, #7c3aed); color: white; padding: 12px; border-radius: 8px;">
                            <i class="fas fa-rotate mr-2"></i>Repeat
                            Epi q5-15min PRN
                        </div>
                    </div>
                </div>
                <!-- SLIDE 21: References -->
                <div class="slide" id="slide21">
                    <div class="container">
                        <div class="header">
                            <h1>Clinical Evidence</h1>
                            <p>References and Guidelines</p>
                        </div>
                        <div class="content">
                            <h2 class="section-title">Evidence-Based Practice</h2>
                            <div class="grid grid-cols-1 gap-6">
                                <div class="p-6 bg-slate-50 border border-slate-200 rounded-2xl">
                                    <h3 class="font-bold text-lg text-primary mb-2"><i
                                            class="fas fa-book-medical mr-2"></i>Primary Guidelines</h3>
                                    <ul class="space-y-4 text-gray-700">
                                        <li><strong>World Allergy Organization (WAO):</strong> World Allergy
                                            Organization anaphylaxis guidance 2020.</li>
                                        <li><strong>American Academy of Allergy, Asthma & Immunology (AAAAI):</strong>
                                            Anaphylaxis: a 2023 practice parameter update.</li>
                                        <li><strong>Resuscitation Council UK:</strong> Emergency treatment of
                                            anaphylaxis guidelines for healthcare providers (2021 update).</li>
                                    </ul>
                                </div>
                            </div>
                            <div class="nav-buttons mt-6">
                                <button class="btn btn-secondary" data-on-click="prevSlide()">Back</button>
                                <button class="btn" data-on-click="nextSlide()">Start Quiz <i
                                        class="fas fa-arrow-right"></i></button>
                            </div>
                        </div>
                    </div>
                </div>
                <!-- Quiz Section -->
                <div class="slide" id="slide22">
                    <div class="container">
                        <div class="header">
                            <h1>Question 1</h1>
                        </div>
                        <div class="content">
                            <h3 class="text-xl font-bold mb-6" id="q1_text">What is the FIRST-LINE medication for
                                Anaphylaxis?</h3>
                            <div class="space-y-3" id="q1_options"></div>
                            <div id="q1_explanation"
                                class="hidden mt-6 p-4 bg-blue-50 rounded-lg text-sm border-l-4 border-blue-500"></div>
                            <div class="mt-8 flex justify-end">
                                <button id="q1_next" class="btn hidden">Next</button>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="slide" id="slide23">
                    <div class="container">
                        <div class="header">
                            <h1>Question 2</h1>
                        </div>
                        <div class="content">
                            <h3 class="text-xl font-bold mb-6" id="q2_text">Which symptom involves the cutoff for
                                Respiratory system
                                compromise?</h3>
                            <div class="space-y-3" id="q2_options"></div>
                            <div id="q2_explanation"
                                class="hidden mt-6 p-4 bg-blue-50 rounded-lg text-sm border-l-4 border-blue-500"></div>
                            <div class="mt-8 flex justify-end">
                                <button id="q2_next" class="btn hidden">Next</button>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="slide" id="slide24">
                    <div class="container">
                        <div class="header">
                            <h1>Question 3</h1>
                        </div>
                        <div class="content">
                            <h3 class="text-xl font-bold mb-6" id="q3_text">What is the correct IM Epinephrine dose for
                                an adult?
                            </h3>
                            <div class="space-y-3" id="q3_options"></div>
                            <div id="q3_explanation"
                                class="hidden mt-6 p-4 bg-blue-50 rounded-lg text-sm border-l-4 border-blue-500"></div>
                            <div class="mt-8 flex justify-end">
                                <button id="q3_next" class="btn hidden">Next</button>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="slide" id="slide25">
                    <div class="container">
                        <div class="header">
                            <h1>Question 4</h1>
                        </div>
                        <div class="content">
                            <h3 class="text-xl font-bold mb-6" id="q4_text">Why should an anaphylactic patient NOT sit
                                or stand up
                                suddenly?</h3>
                            <div class="space-y-3" id="q4_options"></div>
                            <div id="q4_explanation"
                                class="hidden mt-6 p-4 bg-blue-50 rounded-lg text-sm border-l-4 border-blue-500"></div>
                            <div class="mt-8 flex justify-end">
                                <button id="q4_next" class="btn hidden">Next</button>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="slide" id="slide26">
                    <div class="container">
                        <div class="header">
                            <h1>Question 5</h1>
                        </div>
                        <div class="content">
                            <h3 class="text-xl font-bold mb-6" id="q5_text">How often can you repeat Epinephrine dosing?
                            </h3>
                            <div class="space-y-3" id="q5_options"></div>
                            <div id="q5_explanation"
                                class="hidden mt-6 p-4 bg-blue-50 rounded-lg text-sm border-l-4 border-blue-500"></div>
                            <div class="mt-8 flex justify-end">
                                <button id="q5_next" class="btn hidden">Next</button>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="slide" id="slide27">
                    <div class="container">
                        <div class="header">
                            <h1><i class="fas fa-trophy icon-bounce"
                                    style="margin-right: 12px; color: #f59e0b;"></i>Results</h1>
                            <p>Quiz Summary 🎯</p>
                        </div>
                        <div class="content text-center">
                            <h2 class="section-title">Your Score</h2>
                            <!-- Animated Score Circle -->
                            <div style="position: relative; width: 150px; height: 150px; margin: 0 auto 20px;">
                                <svg class="progress-ring" viewBox="0 0 100 100"
                                    style="width: 100%; height: 100%; transform: rotate(-90deg);">
                                    <circle class="bg" cx="50" cy="50" r="45"
                                        style="fill: none; stroke: #e5e7eb; stroke-width: 8;">
                                    </circle>
                                    <circle id="score-circle" cx="50" cy="50" r="45"
                                        style="fill: none; stroke: var(--primary); stroke-width: 8; stroke-linecap: round; stroke-dasharray: 283; stroke-dashoffset: 283; transition: stroke-dashoffset 1.5s ease;">
                                    </circle>
                                </svg>
                                <div style="position: absolute; top: 50%; left: 50%; transform: translate(-50%, -50%);">
                                    <div class="text-4xl font-bold" style="color: var(--primary);" id="final-score">0%
                                    </div>
                                </div>
                            </div>
                            <div class="text-lg mb-6" id="result-message" style="font-size: 1.25rem;">Complete the quiz
                                to see your
                                results.</div>
                            <div
                                style="display: grid; grid-template-columns: 1fr 1fr; gap: 16px; max-width: 300px; margin: 0 auto 24px;">
                                <div class="gradient-card"
                                    style="background: linear-gradient(135deg, #10b981 0%, #34d399 100%); padding: 16px;">
                                    <i class="fas fa-check fa-2x" style="margin-bottom: 8px;"></i>
                                    <div class="font-bold">Correct</div>
                                    <div style="font-size: 2rem;" id="correct-count">0</div>
                                </div>
                                <div class="gradient-card"
                                    style="background: linear-gradient(135deg, #ef4444 0%, #f87171 100%); padding: 16px;">
                                    <i class="fas fa-times fa-2x" style="margin-bottom: 8px;"></i>
                                    <div class="font-bold">Incorrect</div>
                                    <div style="font-size: 2rem;" id="incorrect-count">0</div>
                                </div>
                            </div>
                            <button class="btn btn-secondary mr-4" data-on-click="restartQuiz()"><i
                                    class="fas fa-rotate-left mr-2"></i> Retry Quiz</button>
                            <button id="finish-btn" class="btn hidden" data-on-click="handleCourseCompletion()"><i
                                    class="fas fa-check-circle mr-2"></i> Complete Course</button>
                        </div>
                    </div>
                </div>
                <!-- Confetti Container -->
                <div id="confetti-container" class="confetti-container"></div>
                <script nonce="<?php echo $cspNonce; ?>">
                    let currentSlide = 1;
                    const totalSlides = 27;
                    function showSlide(n) {
                        const currentObj = document.getElementById(`slide${currentSlide}`);
                        if (currentObj) currentObj.classList.remove('active');
                        currentSlide = n;
                        const nextObj = document.getElementById(`slide${currentSlide}`);
                        if (nextObj) nextObj.classList.add('active');
                        document.querySelector('.progress-fill').style.width = `${(currentSlide / totalSlides) * 100}%`;
                        window.scrollTo(0, 0);

                        // Trigger Quiz Logic based on slide number
                        if (currentSlide >= 22 && currentSlide <= 26) {
                            loadQuestion(currentSlide - 22);
                        } else if (currentSlide === 27) {
                            showResults();
                        }
                    }
                    function nextSlide() { if (currentSlide < totalSlides) showSlide(currentSlide + 1); }
                    function prevSlide() { if (currentSlide > 1) showSlide(currentSlide - 1); }
                    document.addEventListener('keydown', (e) => {
                        if (e.key === 'ArrowRight') nextSlide();
                        if (e.key === 'ArrowLeft') prevSlide();
                    });
                    let score = 0;
                    const passingScore = 4;
                    const questions = [
                        { text: "What is the FIRST-LINE medication for Anaphylaxis?", options: ["Benadryl (Diphenhydramine)", "Solu-Medrol (Steroids)", "Epinephrine", "Albuterol"], correct: 2, explanation: "Epinephrine is the ONLY medication that reverses shock and airway edema. Antihistamines and Steroids are adjuncts and do not treat life-threatening symptoms." },
                        { text: "Which symptom involves the cutoff for Respiratory system compromise?", options: ["Runny nose", "Sneezing", "Stridor / Wheezing", "Itchy throat"], correct: 2, explanation: "Stridor and Wheezing indicate airway obstruction or bronchoconstriction, hallmarks of severe anaphylaxis." },
                        { text: "What is the correct IM Epinephrine dose for an adult?", options: ["0.1 mg", "0.3 - 0.5 mg", "1 mg", "0.01 mg/kg"], correct: 1, explanation: "The standard adult dose is 0.3 to 0.5 mg of 1:1,000 concentration IM." },
                        { text: "Why should an anaphylactic patient NOT sit or stand up suddenly?", options: ["Risk of dizziness", "Risk of Empty Ventricle Syndrome (Cardiac Arrest)", "It increases heart rate too much", "It causes nausea"], correct: 1, explanation: "Upright posture can lead to fatal 'Empty Ventricle Syndrome' due to profound vasodilation and lack of venous return." },
                        { text: "How often can you repeat Epinephrine dosing?", options: ["Every 5-15 minutes", "Every hour", "Only once", "Every 2 minutes"], correct: 0, explanation: "Epinephrine can be repeated every 5-15 minutes if symptoms persist or recur." }
                    ];
                    function startQuiz() {
                        score = 0;
                        showSlide(22);
                        loadQuestion(0);
                    }
                    function loadQuestion(index) {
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
                            qNext.onclick = nextSlide;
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
                        const isCorrect = optIndex === q.correct;

                        for (let i = 0; i < options.length; i++) {
                            options[i].onclick = null;
                            options[i].classList.add('disabled');
                            if (i === q.correct) {
                                options[i].classList.add('correct');
                                options[i].classList.add('selected');
                            } else if (i === optIndex && !isCorrect) {
                                options[i].classList.add('incorrect');
                                options[i].classList.add('selected');
                                options[i].classList.add('shake');
                            }
                        }

                        if (isCorrect) {
                            score++;
                            triggerConfetti();
                        }

                        if (qExplanation) {
                            const icon = isCorrect ? '✅' : '❌';
                            const bgColor = isCorrect ? 'linear-gradient(135deg, #d1fae5, #ecfdf5)' : 'linear-gradient(135deg, #fee2e2, #fef2f2)';
                            const borderColor = isCorrect ? '#10b981' : '#ef4444';
                            qExplanation.innerHTML = `<div style="display: flex; align-items: center; gap: 12px; margin-bottom: 8px;"><span style="font-size: 1.5rem;">${icon}</span><strong style="font-size: 1.1rem;">${isCorrect ? 'Correct!' : 'Incorrect'}</strong></div><p>${q.explanation}</p>`;
                            qExplanation.style.background = bgColor;
                            qExplanation.style.borderLeftColor = borderColor;
                            qExplanation.classList.remove('hidden');
                            qExplanation.style.display = 'block';
                        }

                        if (qNext) {
                            qNext.classList.remove('hidden');
                            if (qIndex === 4) {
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

                    // Confetti Animation Function
                    function triggerConfetti() {
                        const container = document.getElementById('confetti-container');
                        if (!container) return;
                        const colors = ['#10b981', '#3b82f6', '#8b5cf6', '#f59e0b', '#ef4444', '#ec4899'];
                        for (let i = 0; i < 50; i++) {
                            const confetti = document.createElement('div');
                            confetti.className = 'confetti';
                            confetti.style.left = Math.random() * 100 + '%';
                            confetti.style.background = colors[Math.floor(Math.random() * colors.length)];
                            confetti.style.animationDelay = Math.random() * 0.5 + 's';
                            confetti.style.animationDuration = (Math.random() * 1 + 2) + 's';
                            container.appendChild(confetti);
                            setTimeout(() => confetti.remove(), 3500);
                        }
                    }
                    function showResults() {
                        const finalScorePercent = Math.round((score / 5) * 100);
                        const scoreDisplay = document.getElementById('final-score');
                        const correctDisplay = document.getElementById('correct-count');
                        const incorrectDisplay = document.getElementById('incorrect-count');
                        const msgDisplay = document.getElementById('result-message');
                        const finishBtn = document.getElementById('finish-btn');
                        const scoreCircle = document.getElementById('score-circle');

                        showSlide(26);

                        // Animate the score circle
                        if (scoreCircle) {
                            const circumference = 283; // 2 * π * 45
                            const offset = circumference - (circumference * finalScorePercent / 100);
                            setTimeout(() => {
                                scoreCircle.style.strokeDashoffset = offset;
                                // Change color based on score
                                if (score >= passingScore) {
                                    scoreCircle.style.stroke = '#10b981';
                                } else {
                                    scoreCircle.style.stroke = '#ef4444';
                                }
                            }, 300);
                        }

                        // Animate score count up
                        if (scoreDisplay) {
                            let current = 0;
                            const increment = finalScorePercent / 30;
                            const timer = setInterval(() => {
                                current += increment;
                                if (current >= finalScorePercent) {
                                    current = finalScorePercent;
                                    clearInterval(timer);
                                }
                                scoreDisplay.innerText = `${Math.round(current)}%`;
                            }, 30);
                        }

                        if (correctDisplay) correctDisplay.innerText = score;
                        if (incorrectDisplay) incorrectDisplay.innerText = 5 - score;

                        if (msgDisplay) {
                            if (score >= passingScore) {
                                msgDisplay.innerHTML = '🎉 <strong>Mastery Achieved!</strong> You can now complete the course.';
                                msgDisplay.style.color = '#10b981';
                                // Trigger celebration confetti
                                setTimeout(() => {
                                    triggerConfetti();
                                    setTimeout(triggerConfetti, 500);
                                }, 800);
                                if (finishBtn) {
                                    finishBtn.classList.remove('hidden');
                                    finishBtn.style.display = 'inline-flex';
                                }
                            } else {
                                msgDisplay.innerHTML = '📚 Below passing score (80%). <strong>Review and try again!</strong>';
                                msgDisplay.style.color = '#ef4444';
                                if (finishBtn) finishBtn.classList.add('hidden');
                            }
                        }
                    }
                    function restartQuiz() { startQuiz(); }
                    function handleCourseCompletion() {
                        if (typeof markCourseAsCompleted === 'function') {
                            markCourseAsCompleted();
                        } else {
                            alert('Completion function not found. Please contact support.');
                        }
                    }
                    // Interactive Case Study function
                    function showCaseAnswer(choice) {
                        const answerDiv = document.getElementById('case1-answer');
                        if (!answerDiv) return;
                        answerDiv.classList.remove('hidden');
                        if (choice === 2) {
                            answerDiv.innerHTML = '<b class="text-green-600">Correct!</b> Epinephrine IM is always the FIRST action in anaphylaxis. While positioning and airway assessment are important, epinephrine should not be delayed.';
                            answerDiv.className = 'mt-4 p-4 bg-green-50 rounded-lg border-l-4 border-green-500';
                        } else {
                            answerDiv.innerHTML = '<b class="text-red-600">Not quite.</b> While that is important, the FIRST action should always be giving Epinephrine IM. Every minute of delay increases mortality.';
                            answerDiv.className = 'mt-4 p-4 bg-red-50 rounded-lg border-l-4 border-red-500';
                        }
                    }
                    // Priority ordering interactive
                    let priorityOrder = [];
                    function selectPriority(elem) {
                        if (elem.classList.contains('selected')) return;
                        elem.classList.add('selected', 'bg-blue-100');
                        priorityOrder.push(parseInt(elem.dataset.order));
                        const selectedDiv = document.getElementById('priority-selected');
                        if (selectedDiv) {
                            const items = document.querySelectorAll('.priority-item.selected');
                            selectedDiv.innerHTML = Array.from(items).map((el, i) => `<span class="inline-block bg-blue-500 text-white px-2 py-1 rounded mr-1 text- s m">${i + 1}. ${el.innerText}</span>`).join('');
                        }
                        if (priorityOrder.length === 4) {
                            checkPriorityOrder();
                        }
                    }
                    function checkPriorityOrder() {
                        const correct = [1, 2, 3, 4];
                        const isCorrect = JSON.stringify(priorityOrder) === JSON.stringify(correct);
                        const resultDiv = document.getElementById('priority-result');
                        if (resultDiv) {
                            resultDiv.classList.remove('hidden');
                            if (isCorrect) {
                                resultDiv.innerHTML = '<b class="text-green-600">Perfect!</b> Correct order: 1) Epinephrine, 2) Position, 3) Oxygen, 4) Antihistamine';
                                resultDiv.className = 'mt-4 p-4 bg-green-50 rounded-lg border-l-4 border-green-500';
                            } else {
                                resultDiv.innerHTML = '<b class="text-red-600">Try again!</b> Correct order: 1) Epinephrine, 2) Position, 3) Oxygen, 4) Antihistamine. Refresh to retry.';
                                resultDiv.className = 'mt-4 p-4 bg-red-50 rounded-lg border-l-4 border-red-500';
                            }
                        }
                    }
                </script>
</body>

</html>
