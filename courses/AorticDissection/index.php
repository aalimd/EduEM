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
$noJs = isset($_GET['no_js']) && $_GET['no_js'] === '1';
if ($noJs) {
    header("Content-Security-Policy: default-src 'self'; base-uri 'self'; form-action 'self'; frame-ancestors 'none'; script-src 'none'; object-src 'none'; img-src 'self' data: https:; style-src 'self' 'unsafe-inline' https://fonts.googleapis.com https://cdnjs.cloudflare.com; font-src 'self' https://fonts.gstatic.com https://cdnjs.cloudflare.com; connect-src 'self'");
} else {
    $cspHeader = "default-src 'self'; base-uri 'self'; form-action 'self'; frame-ancestors 'none'; script-src 'self' 'nonce-{$cspNonce}'; object-src 'none'; img-src 'self' data: https:; style-src 'self' 'unsafe-inline' https://fonts.googleapis.com https://cdnjs.cloudflare.com; font-src 'self' https://fonts.gstatic.com https://cdnjs.cloudflare.com; connect-src 'self'";
    header('Content-Security-Policy: ' . $cspHeader);
}

// =====================================================
// COURSE CONFIGURATION - CUSTOMIZE THESE
// =====================================================
$courseTitle = 'Aortic Dissection';
$courseSubtitle = 'Critical Assessment & Rapid Management';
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
    <meta name="course-author"
        content="<?php echo htmlspecialchars($authorName ?? 'Emergency Medicine Education', ENT_QUOTES, 'UTF-8'); ?>">
    <meta name="course-year" content="<?php echo htmlspecialchars($courseYear ?? date('Y'), ENT_QUOTES, 'UTF-8'); ?>">
    <title><?php echo htmlspecialchars($courseTitle); ?></title>

    <!-- Font Awesome 6 -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap"
        rel="stylesheet">
    <!-- Tailwind CSS -->
    <link rel="stylesheet" href="../../css/tailwind.min.css">
    <?php if (!$noJs): ?>
        <script nonce="<?php echo $cspNonce; ?>" src="../../assets/script.js?v=2.4"></script>
        <script nonce="<?php echo $cspNonce; ?>" src="./course.js?v=2"></script>
    <?php endif; ?>

    <!-- Design System CSS -->
    <link rel="stylesheet" href="../../assets/css/course-variables.css">
    <link rel="stylesheet" href="../../assets/css/themes/theme-standard.css">
    <link rel="stylesheet" href="../../assets/css/course-base.css">
    <link rel="stylesheet" href="../../assets/css/course-components.css">
    <link rel="stylesheet" href="../../assets/css/course-animations.css">
    <link rel="stylesheet" href="../../assets/css/course-dark-mode.css">

    <link rel="stylesheet" href="../../css/style.css">
    <link rel="stylesheet" href="../../css/course_style.css">

    <script nonce="<?php echo $cspNonce; ?>" src="../../assets/course_event_runtime.js?v=2" defer></script>
</head>

<body>

    <!-- Progress Bar -->
    <div class="progress-bar">
        <div class="progress-fill" id="progress-fill"></div>
    </div>

    <!-- =====================================================
         SLIDE 1: HERO / INTRODUCTION
         ===================================================== -->

    <!-- Theme Toggle -->

    <div class="slide active" id="slide1">
        <div class="container">
            <div class="header">
                <h1><i class="fas fa-graduation-cap pulse"></i> <?php echo htmlspecialchars($courseTitle); ?></h1>
                <p><?php echo htmlspecialchars($courseSubtitle); ?> | <?php echo $courseYear; ?> Edition</p>
            </div>
            <div class="content">
                <h2 class="section-title">Aortic Dissection</h2>
                <p class="mb-6" style="font-size: 1.1rem; color: var(--gray-600); line-height: 1.7;">
                    Aortic dissection is a life-threatening cardiovascular emergency that requires rapid diagnosis and
                    immediate intervention. This course provides clinical pearls on recognizing the subtle presentations
                    of aortic dissection, interpreting advanced imaging, and managing blood pressure and heart rate in
                    the Golden Hour.
                </p>

                <div class="grid-2 mt-6">
                    <div class="icon-card">
                        <i class="fas fa-book-open"></i>
                        <h3>10 Learning Slides</h3>
                        <p>Core concepts & clinical pearls</p>
                    </div>
                    <div class="icon-card">
                        <i class="fas fa-brain"></i>
                        <h3>5 Quiz Questions</h3>
                        <p>Test your understanding</p>
                    </div>
                </div>

                <div class="nav-buttons">
                    <div></div>
                    <button class="btn btn-primary" data-nav="next">
                        Start Learning <i class="fas fa-arrow-right"></i>
                    </button>
                </div>
            </div>
        </div>
    </div>

    <!-- =====================================================
         SLIDE 2: LEARNING OBJECTIVES
         ===================================================== -->
    <div class="slide" id="slide2">
        <div class="container">
            <div class="header">
                <h1><i class="fas fa-bullseye"></i> Learning Objectives</h1>
                <p>What You'll Master</p>
            </div>
            <div class="content">
                <div class="grid-2">
                    <div class="card">
                        <h3 style="font-weight: 700; color: var(--primary-dark); margin-bottom: 1rem;">
                            <i class="fas fa-lightbulb" style="color: var(--warning);"></i> Knowledge Goals
                        </h3>
                        <ul class="space-y-3" style="list-style: none; padding: 0;">
                            <li>✓ Stanford Classification differences</li>
                            <li>✓ Typical and atypical clinical presentations</li>
                            <li>✓ Medical management targets (HR and BP)</li>
                        </ul>
                    </div>
                    <div class="card">
                        <h3 style="font-weight: 700; color: var(--success-dark); margin-bottom: 1rem;">
                            <i class="fas fa-hand-holding-medical" style="color: var(--success);"></i> Skill Goals
                        </h3>
                        <ul class="space-y-3" style="list-style: none; padding: 0;">
                            <li>✓ Interpret initial imaging (CXR, POCUS, CTA)</li>
                            <li>✓ Select appropriate antihypertension agents</li>
                            <li>✓ Coordinate rapid surgical consultation</li>
                        </ul>
                    </div>
                </div>

                <div class="nav-buttons">
                    <button class="btn btn-secondary" data-nav="prev">
                        <i class="fas fa-arrow-left"></i> Previous
                    </button>
                    <button class="btn btn-primary" data-nav="next">
                        Continue <i class="fas fa-arrow-right"></i>
                    </button>
                </div>
            </div>
        </div>
    </div>

    <!-- =====================================================
         SLIDES 3-12: CONTENT (Dynamic Medical Content)
         ===================================================== -->
    <?php
    $contentSlides = [
        [
            'title' => 'Pathophysiology',
            'subtitle' => 'The Intimal Tear',
            'heading' => 'How Dissections Form',
            'content' => 'An aortic dissection begins with a tear in the innermost layer of the aortic wall (the intima). Blood surges through this tear, separating the intima from the media and creating a "false lumen." This false lumen can propagate proximally towards the heart or distally down the descending aorta, compromising blood flow to vital organs.',
            'pearl' => 'The tear most commonly occurs in regions of high shear stress: the right lateral wall of the ascending aorta or the descending aorta distal to the ligamentum arteriosum.'
        ],
        [
            'title' => 'Stanford Classification',
            'subtitle' => 'Type A vs Type B',
            'heading' => 'Anatomy Dictates Management',
            'content' => '<strong>Stanford Type A:</strong> Involves the ascending aorta (regardless of site of tear). This is a surgical emergency due to risk of cardiac tamponade, aortic regurgitation, and coronary artery occlusion. <br><br><strong>Stanford Type B:</strong> Involves ONLY the descending aorta (distal to the left subclavian artery). Generally managed medically unless complications arise (e.g., malperfusion).',
            'pearl' => 'If the ascending aorta is involved AT ALL, it is a Type A dissection and requires immediate surgical consultation.'
        ],
        [
            'title' => 'Clinical Presentation',
            'subtitle' => 'The "Tearing" Pain',
            'heading' => 'Recognizing the Classic Symptoms',
            'content' => 'The most common symptom is abrupt onset of severe "tearing" or "ripping" chest or back pain. Unlike acute coronary syndrome (ACS) which often crescendos, dissection pain is typically maximal at onset. The pain may migrate as the dissection propagates down the aorta.',
            'pearl' => 'Beware of "painless" dissections, which can present primarily with neurologic deficits (e.g., syncope, stroke) due to carotid or spinal artery involvement.'
        ],
        [
            'title' => 'High-Risk History',
            'subtitle' => 'Who Deserves More Suspicion',
            'heading' => 'History Clues That Increase Pretest Probability',
            'content' => 'Known thoracic aneurysm, connective tissue disease (e.g., Marfan syndrome), bicuspid aortic valve, recent aortic manipulation, resistant hypertension, stimulant use, and a family history of acute aortic syndrome should all raise suspicion. Pregnancy and the early postpartum period also increase risk, especially in patients with underlying aortopathy.',
            'pearl' => 'When the pain is abrupt and the history includes an aortic risk factor, do not let an initially normal ECG or chest X-ray falsely reassure you.'
        ],
        [
            'title' => 'Physical Exam',
            'subtitle' => 'Targeted Assessment',
            'heading' => 'Finding the Clues',
            'content' => 'Key physical exam findings include pulse deficits (comparing radials or femorals), a blood pressure differential of >20 mmHg between arms, and a new diastolic murmur of aortic regurgitation. Also assess for signs of malperfusion (e.g., cold extremity, focal neuro deficits).',
            'pearl' => 'Normal symmetric pulses do NOT rule out an aortic dissection! Up to 80% of patients have symmetric pulses on initial presentation.'
        ],
        [
            'title' => 'Risk Stratification',
            'subtitle' => 'ADD-RS and D-Dimer',
            'heading' => 'Using Decision Tools Carefully',
            'content' => 'The Aortic Dissection Detection Risk Score (ADD-RS) helps structure bedside suspicion using high-risk history, exam findings, and imaging clues. In selected low-risk patients, a low ADD-RS combined with a negative D-dimer can support further rule-out pathways, but neither test should override strong clinical suspicion.',
            'pearl' => 'Do not use D-dimer as a stand-alone rule-out test when the story sounds like acute aortic syndrome. If suspicion remains moderate or high, proceed to definitive imaging.'
        ],
        [
            'title' => 'Initial Diagnostics',
            'subtitle' => 'CXR and ECG',
            'heading' => 'Ruling out STEMI & Identifying Signs',
            'content' => 'ECG is crucial to rule out STEMI, but remember that a Type A dissection can involve the right coronary artery and cause an inferior STEMI pattern. CXR classically shows a widened mediastinum or abnormal aortic contour.',
            'pearl' => 'Roughly 12-20% of patients with a confirmed aortic dissection have a completely normal chest X-ray. Do not rely on CXR to rule it out.'
        ],
        [
            'title' => 'Differential Diagnosis',
            'subtitle' => 'Dissection vs Other Killers',
            'heading' => 'Comparing Dangerous Chest Pain Patterns',
            'content' => 'The differential includes ACS, pulmonary embolism, esophageal rupture, tension pneumothorax, pericardial tamponade, and perforated abdominal catastrophe. Dissection overlaps with ACS more than many clinicians expect because it may produce ischemic ECG changes, troponin elevation, and diaphoresis. The pain tempo, pulse findings, and neurologic or limb symptoms often provide the best separation.',
            'pearl' => 'Dissection is one of the most important reasons not to reflexively anticoagulate every severe chest pain patient before you finish the bedside exam.',
            'extra_html' => '<div class="card mt-6"><h3 style="font-weight:700; margin-bottom:1rem;"><i class="fas fa-table" style="color: var(--primary);"></i> Differential Table</h3><table style="width:100%; border-collapse: collapse;"><thead><tr><th style="text-align:left; padding:0.75rem; border-bottom:1px solid #d1d5db;">Diagnosis</th><th style="text-align:left; padding:0.75rem; border-bottom:1px solid #d1d5db;">Typical Pattern</th><th style="text-align:left; padding:0.75rem; border-bottom:1px solid #d1d5db;">Clue</th></tr></thead><tbody><tr><td style="padding:0.75rem; border-bottom:1px solid #e5e7eb;">ACS</td><td style="padding:0.75rem; border-bottom:1px solid #e5e7eb;">Pressure, crescendo pain</td><td style="padding:0.75rem; border-bottom:1px solid #e5e7eb;">Dynamic ischemic ECG</td></tr><tr><td style="padding:0.75rem; border-bottom:1px solid #e5e7eb;">Pulmonary embolism</td><td style="padding:0.75rem; border-bottom:1px solid #e5e7eb;">Dyspnea, pleuritic pain</td><td style="padding:0.75rem; border-bottom:1px solid #e5e7eb;">Hypoxemia, RV strain</td></tr><tr><td style="padding:0.75rem;">Aortic dissection</td><td style="padding:0.75rem;">Abrupt maximal pain</td><td style="padding:0.75rem;">Pulse/BP differential, neuro deficit</td></tr></tbody></table></div>'
        ],
        [
            'title' => 'Advanced Imaging',
            'subtitle' => 'The Gold Standard',
            'heading' => 'Confirming the Diagnosis',
            'content' => 'CTA (CT Angiography) of the chest, abdomen, and pelvis is the gold standard imaging modality. It identifies the intimal flap, true and false lumens, and any branch vessel involvement. Transesophageal echocardiography (TEE) is an excellent alternative for unstable patients who cannot go to the scanner.',
            'pearl' => 'Always order the CTA to include the abdomen and pelvis to evaluate for mesenteric, renal, or iliac artery malperfusion.'
        ],
        [
            'title' => 'Bedside Imaging',
            'subtitle' => 'POCUS and TEE',
            'heading' => 'What Ultrasound Can and Cannot Do',
            'content' => 'Focused cardiac ultrasound may identify pericardial effusion, a dilated aortic root, severe aortic regurgitation, or gross proximal intimal flap, especially in Type A disease. It is not sensitive enough to exclude dissection. TEE is far more accurate and can rapidly define proximal disease in unstable patients or in those who should not leave the resuscitation bay.',
            'pearl' => 'Use POCUS as an acceleration tool, not a rule-out test. A negative bedside ultrasound should never cancel a CTA or TEE when suspicion is real.'
        ],
        [
            'title' => 'Complications and Disposition',
            'subtitle' => 'Malperfusion, Rupture, and Transfer',
            'heading' => 'Recognizing Who Needs Immediate Intervention',
            'content' => 'Type A dissections require emergent cardiothoracic surgery. Type B dissections are initially medical unless they are complicated by rupture, refractory pain, uncontrolled hypertension, rapid expansion, or branch-vessel malperfusion (e.g., stroke, mesenteric ischemia, renal failure, limb ischemia). Complicated Type B disease generally requires urgent endovascular or surgical consultation, often for TEVAR.',
            'pearl' => 'Early transfer to an experienced aortic center matters. Call surgery and the receiving center as soon as the diagnosis is suspected or confirmed, not after medical management is “finished.”'
        ],
        [
            'title' => 'Malperfusion Syndromes',
            'subtitle' => 'Branch Vessel Ischemia',
            'heading' => 'The Organ Systems at Risk',
            'content' => 'The false lumen can obstruct branch vessels dynamically or statically. Coronary involvement causes myocardial ischemia. Carotid involvement causes stroke or syncope. Mesenteric ischemia may present with pain out of proportion. Renal ischemia worsens hypertension and kidney injury. Iliac or femoral involvement may present with a cold, pulseless limb. These findings transform both urgency and consultation needs.',
            'pearl' => 'Do not stop after identifying the diagnosis. You still need to identify which organs are being threatened right now.'
        ],
        [
            'title' => 'Acute Management - Step 1',
            'subtitle' => 'Anti-Impulse Therapy',
            'heading' => 'Heart Rate Control FIRST',
            'content' => 'The primary goal is to minimize aortic wall shear stress (dP/dt). You must lower the heart rate FIRST. Target a heart rate &lt; 60 bpm. Intravenous beta-blockers like Esmolol (short-acting, titratable) or Labetalol (mixed alpha/beta) are the agents of choice.',
            'pearl' => 'Never give a vasodilator (like nitroprusside) before adequate beta-blockade! Lowering BP alone causes reflex tachycardia, which increases shear stress and propagates the dissection.'
        ],
        [
            'title' => 'Acute Management - Step 2',
            'subtitle' => 'Blood Pressure Control',
            'heading' => 'Lowering the Pressure',
            'content' => 'Once the heart rate is controlled (&lt;60 bpm), target a systolic blood pressure (SBP) between 100-120 mmHg. If beta-blockers alone do not achieve this, add a potent intravenous vasodilator such as Nicardipine, Clevidipine, or Nitroprusside.',
            'pearl' => 'Provide adequate analgesia (e.g., Fentanyl or Morphine). Pain causes a sympathetic surge, elevating both heart rate and blood pressure, making medical management impossible.'
        ],
        [
            'title' => 'Drug Strategy',
            'subtitle' => 'Medication Sequence and Targets',
            'heading' => 'The Anti-Impulse Algorithm',
            'content' => 'A practical drug sequence is: analgesia, beta-blocker titration, then vasodilator only if blood pressure remains above target. Esmolol is attractive when you need minute-to-minute control. Labetalol is useful when both alpha and beta blockade are desirable. Nicardipine or clevidipine is commonly added after rate control if the systolic pressure remains too high.',
            'pearl' => 'The treatment algorithm is about shear control, not just a pretty blood pressure number on the monitor.',
            'extra_html' => '<div class="highlight-box success mt-6"><h4 style="font-weight:700; margin-bottom:0.5rem;"><i class="fas fa-diagram-project"></i> Anti-Impulse Algorithm</h4><p style="margin:0;">Pain control -> start IV beta-blocker -> titrate HR below 60 bpm -> add vasodilator if SBP remains above 120 mmHg -> repeat neurovascular exam and prepare transfer or operative pathway.</p></div>'
        ],
        [
            'title' => 'Analgesia and Monitoring',
            'subtitle' => 'More Than Symptom Relief',
            'heading' => 'Resuscitation Bay Management',
            'content' => 'Continuous cardiac monitoring, frequent blood pressure checks, large-bore IV access, type and screen, and cross-sectional imaging coordination all happen alongside medication titration. Pain control is therapeutic because severe pain drives catecholamine surge and worsens aortic wall stress. Repeated neurologic and perfusion exams are essential because the exam can evolve as the dissection extends.',
            'pearl' => 'A patient who “looks calmer” after analgesia but develops a new pulse deficit or confusion is getting worse, not better.'
        ],
        [
            'title' => 'Transfer Workflow',
            'subtitle' => 'Moving Fast Without Losing Control',
            'heading' => 'What to Send With the Patient',
            'content' => 'When definitive surgery or endovascular therapy is unavailable locally, organize transfer as early as possible. Send the CTA images, medication drips with current rates, hemodynamic targets, blood availability, and the trend of neurovascular findings. Tell the receiving team whether the patient has tamponade, malperfusion, refractory pain, or need for emergent airway control.',
            'pearl' => 'The best transfer is not simply rapid. It is rapid, hemodynamically controlled, and clearly communicated.',
            'extra_html' => '<div class="card mt-6"><h3 style="font-weight:700; margin-bottom:1rem;"><i class="fas fa-clipboard-check" style="color: var(--success);"></i> Transfer Checklist Table</h3><table style="width:100%; border-collapse: collapse;"><tbody><tr><td style="padding:0.75rem; border-bottom:1px solid #e5e7eb;">Imaging</td><td style="padding:0.75rem; border-bottom:1px solid #e5e7eb;">CTA chest/abdomen/pelvis pushed to receiving center</td></tr><tr><td style="padding:0.75rem; border-bottom:1px solid #e5e7eb;">Drips</td><td style="padding:0.75rem; border-bottom:1px solid #e5e7eb;">Current beta-blocker/vasodilator doses and targets</td></tr><tr><td style="padding:0.75rem;">Complications</td><td style="padding:0.75rem;">Tamponade, neurologic findings, limb or mesenteric ischemia</td></tr></tbody></table></div>'
        ],
        [
            'title' => 'Pitfalls',
            'subtitle' => 'Common Errors That Harm Patients',
            'heading' => 'Avoidable Missteps',
            'content' => 'Major pitfalls include anchoring on ACS too early, delaying imaging because the chest X-ray is normal, giving vasodilators before rate control, under-recognizing painless presentations, and failing to reassess for malperfusion after treatment begins. Another frequent error is not involving definitive consultants until after the entire workup is completed locally.',
            'pearl' => 'In dissection, diagnostic delay and communication delay are both treatment delays.'
        ],
        [
            'title' => 'Related Acute Aortic Syndromes',
            'subtitle' => 'IMH and Penetrating Ulcer',
            'heading' => 'The Broader Family',
            'content' => 'Intramural hematoma and penetrating atherosclerotic ulcer belong to the same acute aortic syndrome family. Their presentation, imaging pathway, and early blood pressure goals are similar to classic dissection. Some patients will not have a visible flap but still need the same disciplined anti-impulse therapy and urgent aortic specialist involvement.',
            'pearl' => 'If the radiology report says intramural hematoma or penetrating ulcer, do not mentally downgrade the urgency. The same aortic principles still apply.'
        ],
        [
            'title' => 'Operative Priorities',
            'subtitle' => 'What Surgery Needs to Know',
            'heading' => 'Preparing the Patient for Definitive Care',
            'content' => 'As soon as definitive teams are engaged, communicate whether the patient has tamponade, coronary ischemia, severe aortic regurgitation, stroke symptoms, limb ischemia, or evidence of rupture. Continue anti-impulse therapy, maintain IV access and blood availability, and avoid unnecessary delays for low-yield testing once the diagnosis is established.',
            'pearl' => 'The handoff should answer three questions clearly: where is the dissection, what organs are threatened, and how stable is the patient right now?'
        ],
    ];

    $slideCounter = 3;
    foreach ($contentSlides as $index => $slide):
        ?>
        <div class="slide" id="slide<?php echo $slideCounter; ?>">
            <div class="container">
                <div class="header">
                    <h1><?php echo htmlspecialchars($slide['title']); ?></h1>
                    <p><?php echo htmlspecialchars($slide['subtitle']); ?></p>
                </div>
                <div class="content">
                    <h2 class="section-title"><?php echo htmlspecialchars($slide['heading']); ?></h2>

                    <p class="mb-6" style="font-size: 1.15rem; color: var(--gray-700); line-height: 1.8;">
                        <?php echo $slide['content']; ?>
                    </p>

                    <?php if (!empty($slide['extra_html'])): ?>
                        <?php echo $slide['extra_html']; ?>
                    <?php endif; ?>

                    <div class="highlight-box">
                        <h4 style="font-weight: 700; margin-bottom: 0.5rem; color: var(--warning-dark);">
                            <i class="fas fa-gem" style="color: var(--warning);"></i> Clinical Pearl
                        </h4>
                        <p style="margin: 0; font-size: 1.05rem; font-weight: 500;">
                            <?php echo htmlspecialchars($slide['pearl']); ?></p>
                    </div>

                    <div class="nav-buttons">
                        <button class="btn btn-secondary" data-nav="prev">
                            <i class="fas fa-arrow-left"></i> Previous
                        </button>
                        <button class="btn btn-primary" data-nav="next">
                            Next <i class="fas fa-arrow-right"></i>
                        </button>
                    </div>
                </div>
            </div>
        </div>
        <?php
        $slideCounter++;
    endforeach;
    ?>

    <?php $summarySlideNum = $slideCounter; ?>

    <!-- =====================================================
         SUMMARY
         ===================================================== -->
    <div class="slide" id="slide<?php echo $summarySlideNum; ?>">
        <div class="container">
            <div class="header">
                <h1><i class="fas fa-clipboard-list"></i> Course Summary</h1>
                <p>Key Takeaways</p>
            </div>
            <div class="content">
                <div class="grid-2">
                    <div class="card" style="border-left: 4px solid var(--success);">
                        <h3 style="font-weight: 700; color: var(--success-dark); margin-bottom: 1rem;">
                            <i class="fas fa-check-double"></i> Core Concepts
                        </h3>
                        <ul class="space-y-3" style="list-style: none; padding: 0;">
                            <li>• Type A requires immediate surgery</li>
                            <li>• Complicated Type B often needs urgent TEVAR evaluation</li>
                            <li>• CTA is the gold standard imaging</li>
                            <li>• Target SBP 100-120 &amp; HR &lt; 60</li>
                        </ul>
                    </div>
                    <div class="card" style="border-left: 4px solid var(--primary);">
                        <h3 style="font-weight: 700; color: var(--primary-dark); margin-bottom: 1rem;">
                            <i class="fas fa-gem"></i> Clinical Pearls
                        </h3>
                        <ul class="space-y-3" style="list-style: none; padding: 0;">
                            <li>💎 Normal pulses do not rule it out</li>
                            <li>💎 Always control HR before BP</li>
                            <li>💎 Maximal pain at onset is a major red flag</li>
                            <li>💎 Use ADD-RS and D-dimer only as adjuncts, not overrides</li>
                        </ul>
                    </div>
                </div>

                <div class="highlight-box success mt-6">
                    <h4 style="font-weight: 700; margin-bottom: 0.5rem;">
                        <i class="fas fa-trophy"></i> Ready for the Quiz!
                    </h4>
                    <p style="margin: 0;">You've completed the learning content. Test your knowledge with 5 quick
                        questions.</p>
                </div>

                <div class="nav-buttons">
                    <button class="btn btn-secondary" data-nav="prev">
                        <i class="fas fa-arrow-left"></i> Previous
                    </button>
                    <button class="btn btn-success" data-nav="next">
                        <i class="fas fa-question-circle"></i> Start Quiz
                    </button>
                </div>
            </div>
        </div>
    </div>

    <!-- =====================================================
         QUIZ QUESTIONS
         ===================================================== -->
    <?php
    $quizData = [
        [
            'q' => 'Which of the following describes a Stanford Type A dissection?',
            'opts' => [
                'A' => 'Involves the descending aorta only, distal to the left subclavian.',
                'B' => 'Involves the ascending aorta, regardless of the site of the primary tear.',
                'C' => 'An intramural hematoma that does not progress.',
                'D' => 'Only involves the aortic arch without ascending involvement.'
            ],
            'ans' => 'B',
            'exp' => 'Stanford Type A involves the ascending aorta. It is considered a surgical emergency due to the high risk of catastrophic complications like cardiac tamponade or coronary occlusion.'
        ],
        [
            'q' => 'Which characteristic of chest pain is most specific for aortic dissection?',
            'opts' => [
                'A' => 'Crescendo pain that builds up over several hours.',
                'B' => 'Pleuritic chest pain aggravated by breathing.',
                'C' => 'Abrupt, sudden-onset pain that is maximal at its inception.',
                'D' => 'Dull, aching pain radiating to the jaw.'
            ],
            'ans' => 'C',
            'exp' => 'Dissection pain is characteristically abrupt and maximal at onset ("tearing" or "ripping"). ACS pain is typically gradual and building (crescendo).'
        ],
        [
            'q' => 'What is the most critical FIRST step in the medical management of acute dissection?',
            'opts' => [
                'A' => 'Lowering the blood pressure rapidly with nitroprusside.',
                'B' => 'Lowering the heart rate to &lt;60 bpm using beta-blockers.',
                'C' => 'Administering aspirin and clopidogrel immediately.',
                'D' => 'Performing a stat D-dimer test.'
            ],
            'ans' => 'B',
            'exp' => 'Heart rate control must always precede blood pressure control to reduce aortic wall shear stress (dP/dt). Giving vasodilators first causes reflex tachycardia and can tear the aorta further.'
        ],
        [
            'q' => 'A normal chest X-ray safely rules out an aortic dissection.',
            'opts' => [
                'A' => 'True',
                'B' => 'False',
                'C' => 'Only if the patient is under 50.',
                'D' => 'Only if D-dimer is also negative.'
            ],
            'ans' => 'B',
            'exp' => 'False! Between 12% and 20% of patients with an acute aortic dissection will have a completely normal chest X-ray.'
        ],
        [
            'q' => 'Which imaging modality is the "Gold Standard" for diagnosing aortic dissection in the emergency department?',
            'opts' => [
                'A' => 'Transthoracic Echocardiogram (TTE)',
                'B' => 'Chest X-ray',
                'C' => 'CT Angiography (CTA) of the Chest, Abdomen, and Pelvis',
                'D' => 'Magnetic Resonance Imaging (MRI)'
            ],
            'ans' => 'C',
            'exp' => 'CTA is rapid, highly sensitive and specific, and determines the extent of the dissection and involvement of branch vessels (malperfusion).'
        ]
    ];

    $quizTitles = ['Question 1 of 5', 'Question 2 of 5', 'Question 3 of 5', 'Question 4 of 5', 'Final Question'];

    foreach ($quizData as $idx => $quiz):
        $q = $idx + 1;
        $slideNum = $summarySlideNum + $q;
        ?>
        <div class="slide" id="slide<?php echo $slideNum; ?>">
            <div class="container">
                <div class="header">
                    <h1><i class="fas fa-question-circle"></i> <?php echo $quizTitles[$q - 1]; ?></h1>
                    <p>Test Your Knowledge</p>
                </div>
                <div class="content">
                    <h2 class="section-title">Question <?php echo $q; ?></h2>
                    <p class="mb-6" style="font-size: 1.15rem; color: var(--gray-800); font-weight: 500;">
                        <?php echo htmlspecialchars($quiz['q']); ?>
                    </p>

                    <div id="quiz<?php echo $q; ?>-options" class="space-y-3">
                        <?php foreach ($quiz['opts'] as $letter => $text): ?>
                            <div class="quiz-option" data-q="<?php echo $q; ?>" data-answer="<?php echo $letter; ?>">
                                <span class="option-letter"><?php echo $letter; ?></span>
                                <span><?php echo htmlspecialchars($text); ?></span>
                            </div>
                        <?php endforeach; ?>
                    </div>

                    <div id="quizFeedback<?php echo $q; ?>" class="quiz-feedback mt-4 mb-4" style="display: none;"></div>
                    <div id="quiz<?php echo $q; ?>-explanation" class="quiz-explanation" style="display: none;">
                        <h4><i class="fas fa-lightbulb"></i> Explanation</h4>
                        <p><?php echo htmlspecialchars($quiz['exp']); ?></p>
                    </div>

                    <?php if ($q === 5): ?>
                        <div class="highlight-box success mt-6" id="completion-message" style="display: none;">
                            <h4 style="font-weight: 700; margin-bottom: 0.5rem;">
                                <i class="fas fa-medal"></i> Congratulations!
                            </h4>
                            <p style="margin: 0;">You've completed this course. Click the next button to view your certificate
                                options.</p>
                        </div>
                    <?php endif; ?>

                    <div class="nav-buttons">
                        <button class="btn btn-secondary" data-nav="prev">
                            <i class="fas fa-arrow-left"></i> Previous
                        </button>
                        <?php if ($q < 5): ?>
                            <button class="btn btn-primary" data-nav="next">
                                Next Question <i class="fas fa-arrow-right"></i>
                            </button>
                        <?php else: ?>
                            <button class="btn btn-success" data-nav="next">
                                Finish Course <i class="fas fa-flag-checkered"></i>
                            </button>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
    <?php endforeach; ?>

    <!-- Completion -->
    <div class="slide" id="slide<?php echo $summarySlideNum + count($quizData) + 1; ?>">
        <div class="container">
            <div class="header">
                <h1>Course Completed!</h1>
                <p><?php echo $courseTitle ?? 'Course Title'; ?> - References & Final Assessment</p>
            </div>
            <div class="content">
                <h2 class="section-title">Key Guidelines and Studies</h2>
                <div class="grid grid-cols-2 gap-6 mb-8">
                    <div class="bg-blue-50 p-4 rounded-lg">
                        <h4 class="font-bold text-blue-800">Clinical Guidelines</h4>
                        <ul class="space-y-1 text-sm">
                            <li>• 2022 ACC/AHA Guideline for the Diagnosis and Management of Aortic Disease</li>
                            <li>• ADD-RS and D-dimer evidence reviews for acute aortic syndrome rule-out</li>
                        </ul>
                    </div>
                    <div class="bg-green-50 p-4 rounded-lg">
                        <h4 class="font-bold text-green-800">Additional Resources</h4>
                        <ul class="space-y-1 text-sm">
                            <li>• IRAD (International Registry of Acute Aortic Dissection) updates</li>
                            <li>• Type B dissection reviews on malperfusion and TEVAR</li>
                        </ul>
                    </div>
                </div>

                <div class="icon-container mb-8">
                    <div class="icon-card">
                        <i class="fas fa-brain text-purple-500"></i>
                        <h3 class="font-bold text-xl mb-2">Knowledge Acquired</h3>
                        <p>Mastered core concepts and evidence-based strategies</p>
                    </div>
                    <div class="icon-card">
                        <i class="fas fa-user-md text-green-500"></i>
                        <h3 class="font-bold text-xl mb-2">Clinical Skills</h3>
                        <p>Enhanced assessment and management capabilities</p>
                    </div>
                    <div class="icon-card">
                        <i class="fas fa-award text-blue-500"></i>
                        <h3 class="font-bold text-xl mb-2">Professional Development</h3>
                        <p>Contributed to continuing medical education goals</p>
                    </div>
                </div>

                <div class="text-center">
                    <div class="bg-green-50 p-8 rounded-lg mb-6">
                        <i class="fas fa-trophy text-6xl text-green-600 mb-4"></i>
                        <h2 class="text-2xl font-bold text-green-800 mb-2">Congratulations!</h2>
                        <p class="text-lg text-green-700">You have successfully completed this course.</p>
                    </div>
                    <button class="btn js-complete-btn">Complete Course</button>
                </div>
                <div class="text-center mt-8 text-sm text-gray-500">
                    <p>This course is based on current evidence-based guidelines and best practices in emergency
                        medicine.</p>
                </div>
                <div class="nav-buttons">
                    <button class="btn btn-secondary" data-nav="prev"><i class="fas fa-arrow-left"></i>
                        Previous</button>
                    <button class="btn" data-slide-target="1">Restart Course <i class="fas fa-redo"></i></button>
                </div>
            </div>
        </div>
    </div>

    <!-- Complete Button -->

    <!-- Author Box -->

    <!-- =====================================================
         NAVIGATION & QUIZ JAVASCRIPT
         ===================================================== -->

</body>

</html>
