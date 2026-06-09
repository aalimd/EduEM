<?php
require_once __DIR__ . '/../../includes/course_auth.php';
require_once __DIR__ . '/../../includes/legacy_course_shell.php';

header('Content-Type: text/html; charset=utf-8');
header('X-Frame-Options: DENY');
header('X-Content-Type-Options: nosniff');
header('X-XSS-Protection: 1; mode=block');
header('Referrer-Policy: no-referrer');

$cspNonce = base64_encode(random_bytes(16));
$noJs = isset($_GET['no_js']) && $_GET['no_js'] === '1';
if ($noJs) {
    header("Content-Security-Policy: default-src 'self'; base-uri 'self'; form-action 'self'; frame-ancestors 'none'; script-src 'none'; object-src 'none'; img-src 'self' data: https:; style-src 'self' 'unsafe-inline'; font-src 'self'; connect-src 'self'");
} else {
    $cspHeader = "default-src 'self'; base-uri 'self'; form-action 'self'; frame-ancestors 'none'; script-src 'self' 'nonce-{$cspNonce}'; object-src 'none'; img-src 'self' data: https:; style-src 'self' 'unsafe-inline'; font-src 'self'; connect-src 'self'";
    header('Content-Security-Policy: ' . $cspHeader);
}

// Course Metadata
$courseTitle = 'Pulmonary Embolism';
$courseSubtitle = 'Diagnosis, Risk Stratification, and Management';
$courseId = (int) ($course_id ?? 0);
$courseRole = 'student';
$authorName = 'AAliMD';
$courseYear = date('Y');
$publishable = true;

if ($publishable !== true) {
    http_response_code(404);
    exit('Internal template only. Copy this folder into a new course directory before publishing.');
}

$contentSlides = [
    [
        'title' => 'Topic Overview',
        'subtitle' => 'The Urgency of Pulmonary Embolism',
        'heading' => 'Why Pulmonary Embolism Matters',
        'content' => 'Pulmonary embolism (PE) is a life-threatening cause of cardiovascular collapse and hypoxia. It is known as the "great masquerader" because its symptoms often mimic other common conditions. Missing a PE can result in sudden right heart failure and death, making early consideration and systematic risk stratification essential in the emergency department.',
        'pearl' => 'Always consider PE in any patient with unexplained dyspnea, tachycardia, or chest pain.',
    ],
    [
        'title' => 'Core Pathophysiology',
        'subtitle' => 'Mechanism of Disease',
        'heading' => 'Right Ventricular Strain and Hypoxia',
        'content' => 'A thrombus lodging in the pulmonary arterial tree causes an abrupt increase in pulmonary vascular resistance. The right ventricle (RV) is thin-walled and not designed to pump against high resistance. This leads to acute RV dilation, bowing of the interventricular septum, and ultimately right heart failure and obstructive shock. Additionally, the resulting V/Q mismatch causes profound hypoxemia.',
        'pearl' => 'The morbidity of a massive PE is driven by acute right ventricular failure (obstructive shock), not just hypoxia.',
    ],
    [
        'title' => 'Epidemiology and Risk',
        'subtitle' => 'Who Gets This and Why',
        'heading' => 'Virchow\'s Triad in Action',
        'content' => 'Risk factors for PE trace back to Virchow\'s Triad: endothelial injury, venous stasis, and hypercoagulability. High-risk patients include those with active malignancy, recent major surgery or trauma, prolonged immobility, pregnancy, and those taking exogenous estrogen (OCPs or hormone replacement therapy). Prior history of DVT or PE is also a massive red flag.',
        'pearl' => 'Always ask female patients of childbearing age about oral contraceptive use and recent pregnancies.',
    ],
    [
        'title' => 'Clinical Presentation',
        'subtitle' => 'Typical and Atypical Features',
        'heading' => 'The "Great Masquerader"',
        'content' => 'The classic triad of dyspnea, pleuritic chest pain, and hemoptysis is actually rare. Patients most commonly present with sudden-onset shortness of breath and tachycardia. Beware of atypical presentations, such as new-onset atrial fibrillation, isolated syncope, or unexplained hypotension without a clear infectious source.',
        'pearl' => 'Syncope can be the only presenting symptom of a massive PE due to a transient drop in cardiac output.',
    ],
    [
        'title' => 'Focused Examination',
        'subtitle' => 'Findings That Change Management',
        'heading' => 'What to Look For',
        'content' => 'Examine the lower extremities for unilateral leg swelling, warmth, or tenderness, which highly suggests a DVT. Listen to the lungs—patients with PE often have clear lungs despite significant hypoxia. Evaluate for signs of right heart strain, such as a loud P2, jugular venous distension (JVD), or a right ventricular heave.',
        'pearl' => 'Clear lungs in a hypoxic, dyspneic patient should significantly raise your suspicion for a pulmonary embolism.',
    ],
    [
        'title' => 'Initial Tests',
        'subtitle' => 'First-Line Diagnostics',
        'heading' => 'ECG, CXR, and Labs',
        'content' => 'Order an ECG, CXR, Troponin, and BNP. The CXR is often normal but is crucial to rule out pneumonia or pneumothorax. Classic (but rare) CXR findings include Hampton\'s hump and Westermark sign. The ECG typically shows sinus tachycardia, but look for signs of RV strain: T-wave inversions in V1-V4, new RBBB, or the classic S1Q3T3 pattern.',
        'pearl' => 'Sinus tachycardia is the most common ECG finding in PE. The S1Q3T3 pattern is classic but insensitive.',
        'extra_html' => '<div class="card mt-6"><h3 style="font-weight:700; margin-bottom:1rem;"><i class="fas fa-table" style="color: var(--primary);"></i> Diagnostic Test Utility</h3><table style="width:100%; border-collapse: collapse;"><thead><tr><th style="text-align:left; padding:0.75rem; border-bottom:1px solid #d1d5db;">Test</th><th style="text-align:left; padding:0.75rem; border-bottom:1px solid #d1d5db;">Utility</th><th style="text-align:left; padding:0.75rem; border-bottom:1px solid #d1d5db;">Pitfall</th></tr></thead><tbody><tr><td style="padding:0.75rem; border-bottom:1px solid #e5e7eb;">ECG</td><td style="padding:0.75rem; border-bottom:1px solid #e5e7eb;">Identify RV strain / arrhythmias</td><td style="padding:0.75rem; border-bottom:1px solid #e5e7eb;">Often normal except for tachycardia</td></tr><tr><td style="padding:0.75rem; border-bottom:1px solid #e5e7eb;">CXR</td><td style="padding:0.75rem; border-bottom:1px solid #e5e7eb;">Rule out other causes of hypoxia</td><td style="padding:0.75rem; border-bottom:1px solid #e5e7eb;">Rarely shows direct signs of PE</td></tr><tr><td style="padding:0.75rem;">Troponin/BNP</td><td style="padding:0.75rem;">Assess for myocardial strain (prognostic)</td><td style="padding:0.75rem;">Elevated levels don\'t diagnose PE, they stratify risk</td></tr></tbody></table></div>',
    ],
    [
        'title' => 'Risk Stratification',
        'subtitle' => 'Pretest Probability and Scoring',
        'heading' => 'PERC, Wells, and D-Dimer',
        'content' => 'First, determine the clinical gestalt. For low-probability patients, use the PERC rule; if negative, PE is ruled out without a D-dimer. For low/moderate probability, calculate the Wells or Geneva score. If testing is indicated, order a D-dimer. Remember to use age-adjusted D-dimer thresholds for patients over 50 (Age x 10 = cutoff).',
        'pearl' => 'Never apply the PERC rule to a patient with a moderate or high pretest probability of PE.',
    ],
    [
        'title' => 'Differential Diagnosis',
        'subtitle' => 'Dangerous Mimics',
        'heading' => 'What Else Could It Be?',
        'content' => 'Always consider the other deadly causes of chest pain and dyspnea: Acute Coronary Syndrome (ACS), Thoracic Aortic Dissection, Tension Pneumothorax, and Cardiac Tamponade. Carefully review the ECG and CXR, and consider a bedside echocardiogram to help differentiate between these conditions.',
        'pearl' => 'Thrombolytics given for a suspected PE in a patient who actually has an aortic dissection can be fatal.',
        'extra_html' => '<div class="grid-2 mt-6"><div class="card"><h3 style="font-weight:700; margin-bottom:0.75rem;">ACS</h3><p>Both present with chest pain, ECG changes, and elevated troponin. ACS typically has a central, crushing pain, whereas PE pain is often pleuritic.</p></div><div class="card"><h3 style="font-weight:700; margin-bottom:0.75rem;">Aortic Dissection</h3><p>Presents with sudden, tearing chest/back pain. An asymmetric pulse or a widened mediastinum on CXR points away from PE and towards dissection.</p></div></div>',
    ],
    [
        'title' => 'Immediate ED Actions',
        'subtitle' => 'The First Hour',
        'heading' => 'Resuscitation and Imaging',
        'content' => 'Apply supplemental oxygen, establish large-bore IV access, and place the patient on a cardiac monitor. Perform a bedside POCUS echocardiogram to look for a dilated right ventricle or the "D-sign". If the patient is stable and pretest probability is moderate-to-high, expedite a CT Pulmonary Angiogram (CTPA).',
        'pearl' => 'In an unstable patient where CTPA is not feasible, a bedside echo showing severe RV dilation can justify empiric thrombolysis.',
    ],
    [
        'title' => 'Treatment Step 1',
        'subtitle' => 'Anticoagulation',
        'heading' => 'Initiating Therapy',
        'content' => 'If clinical suspicion is high and imaging will be delayed, start anticoagulation empirically. Standard options include Low Molecular Weight Heparin (LMWH, e.g., Enoxaparin) or Unfractionated Heparin (if the patient has renal failure or may need imminent procedures). Direct Oral Anticoagulants (DOACs) like Apixaban or Rivaroxaban are frequently used for stable patients.',
        'pearl' => 'Do not delay anticoagulation for a CT scan in a highly suspicious, stable patient with no bleeding contraindications.',
    ],
    [
        'title' => 'Treatment Step 2',
        'subtitle' => 'Submassive PE Management',
        'heading' => 'The Intermediate-Risk Patient',
        'content' => 'A submassive PE involves normal blood pressure but evidence of right heart strain (on echo or CT) and/or elevated cardiac biomarkers (Troponin/BNP). These patients require close monitoring in a step-down or ICU setting. Consider involving a Pulmonary Embolism Response Team (PERT) for potential catheter-directed thrombolysis or half-dose systemic thrombolytics.',
        'pearl' => 'Submassive PE patients can decompensate rapidly; aggressive fluid resuscitation can worsen RV failure. Use fluids very cautiously.',
    ],
    [
        'title' => 'Procedures or Advanced Support',
        'subtitle' => 'Massive PE Management',
        'heading' => 'The High-Risk Patient',
        'content' => 'A massive PE presents with sustained hypotension, cardiogenic shock, or cardiac arrest. The immediate treatment of choice is systemic thrombolysis (e.g., Alteplase). If thrombolysis is contraindicated or fails, consult cardiothoracic surgery or interventional radiology immediately for surgical embolectomy or catheter-based interventions. ECMO may be considered as a bridge.',
        'pearl' => 'In massive PE with obstructive shock, push norepinephrine early to maintain systemic pressure and preserve RV coronary perfusion.',
    ],
    [
        'title' => 'Complications',
        'subtitle' => 'What Can Go Wrong',
        'heading' => 'Deterioration and Arrest',
        'content' => 'Watch closely for sudden hemodynamic collapse. A common mode of cardiac arrest in massive PE is Pulseless Electrical Activity (PEA). Additionally, over-resuscitating with IV fluids can push the intra-ventricular septum further into the left ventricle, fatally dropping cardiac output.',
        'pearl' => 'PEA arrest in the context of known or highly suspected DVT/PE is an indication for systemic thrombolysis during CPR.',
    ],
    [
        'title' => 'Special Populations',
        'subtitle' => 'Pregnancy',
        'heading' => 'Diagnosis During Pregnancy',
        'content' => 'PE is a leading cause of maternal mortality. D-dimer naturally increases during pregnancy, making standard cutoffs less useful (though a negative D-dimer in the first trimester is still helpful). If imaging is required, a V/Q scan is often preferred to reduce breast radiation, though CTPA is also safe and acceptable.',
        'pearl' => 'Do not use the PERC rule in pregnant patients, as it has not been validated for this population.',
    ],
    [
        'title' => 'Pitfalls',
        'subtitle' => 'Common Errors',
        'heading' => 'Where We Go Wrong',
        'content' => '1. Ordering a D-dimer on a high-probability patient (they need a CTPA regardless of the result). 2. Forgetting to age-adjust the D-dimer for patients over 50. 3. Anchoring on a COPD or asthma exacerbation without considering PE when the patient is not responding to standard therapies. 4. Discharging a patient with syncope without considering PE.',
        'pearl' => 'A negative D-dimer in a high-pretest-probability patient does not rule out a pulmonary embolism.',
    ],
    [
        'title' => 'Disposition',
        'subtitle' => 'Admit vs. Discharge',
        'heading' => 'Using the PESI Score',
        'content' => 'Determine disposition using the Pulmonary Embolism Severity Index (PESI) or simplified PESI (sPESI). Patients with a sPESI of 0 who have good social support and no bleeding risks are excellent candidates for direct discharge on a DOAC. Patients with elevated biomarkers or RV strain require admission, often to a monitored bed or ICU.',
        'pearl' => 'Before discharging a patient with a PE, ensure they can actually afford and obtain their DOAC prescription immediately.',
    ],
    [
        'title' => 'Follow-Up and Prevention',
        'subtitle' => 'Outpatient Care',
        'heading' => 'Beyond the Emergency Department',
        'content' => 'Patients discharged on a DOAC need clear instructions on bleeding risks and adherence. Follow-up should be arranged with primary care or hematology. For unprovoked PEs, especially in older patients, an outpatient workup for occult malignancy may be necessary.',
        'pearl' => 'Ensure the patient understands that DOACs have no dietary restrictions (unlike Warfarin), but adherence is absolutely critical.',
    ],
];

$quizData = [
    [
        'q' => 'A 65-year-old female presents with acute shortness of breath and right-sided chest pain that worsens with deep inspiration. Which of the following is an atypical presentation that should still raise suspicion for a massive Pulmonary Embolism?',
        'opts' => [
            'A' => 'Gradual onset exertional dyspnea over 3 months',
            'B' => 'Isolated syncope without chest pain',
            'C' => 'Productive cough with yellow sputum',
            'D' => 'Chest pain that is reproducible with palpation'
        ],
        'ans' => 'B',
        'exp' => 'Syncope is a known presentation of massive PE, caused by a sudden, transient obstruction of right ventricular outflow leading to a drop in cardiac output and cerebral hypoperfusion.',
    ],
    [
        'q' => 'Which of the following patients is the MOST appropriate candidate for applying the PERC (Pulmonary Embolism Rule-out Criteria) rule?',
        'opts' => [
            'A' => 'A 30-year-old female with sudden dyspnea and right leg swelling (High pretest probability)',
            'B' => 'A 45-year-old male with dyspnea, tachycardia, and active lung cancer (Moderate pretest probability)',
            'C' => 'A 25-year-old male with sharp chest pain after a coughing fit, normal vitals, and a clinical gestalt of low probability',
            'D' => 'A 28-year-old pregnant female with pleuritic chest pain'
        ],
        'ans' => 'C',
        'exp' => 'The PERC rule should ONLY be applied to patients with a low pretest probability (clinical gestalt). It is not validated for pregnant patients and should never be used in moderate or high-risk patients.',
    ],
    [
        'q' => 'A 72-year-old male with low pretest probability for PE has a D-dimer ordered. What is his age-adjusted D-dimer threshold for a negative result?',
        'opts' => [
            'A' => '500 ng/mL',
            'B' => '650 ng/mL',
            'C' => '720 ng/mL',
            'D' => '1000 ng/mL'
        ],
        'ans' => 'C',
        'exp' => 'For patients over the age of 50, the age-adjusted D-dimer cutoff is calculated as Age x 10. For a 72-year-old, the threshold is 720 ng/mL.',
    ],
    [
        'q' => 'A patient is diagnosed with a Submassive (Intermediate-Risk) Pulmonary Embolism. What are the defining characteristics of a submassive PE compared to a massive PE?',
        'opts' => [
            'A' => 'Hemodynamic instability and cardiogenic shock',
            'B' => 'Normal blood pressure with evidence of right ventricular strain or elevated cardiac biomarkers',
            'C' => 'Normal blood pressure and no signs of right heart strain',
            'D' => 'Cardiac arrest with Pulseless Electrical Activity (PEA)'
        ],
        'ans' => 'B',
        'exp' => 'Submassive PE is defined by the presence of right ventricular strain (on echo or CT) or myocardial necrosis (elevated troponin) in a patient who is hemodynamically stable (normal blood pressure). Massive PE is defined by hemodynamic instability.',
    ],
    [
        'q' => 'You are considering discharging a 40-year-old male newly diagnosed with a small PE. His vitals are stable, his sPESI score is 0, and he has no bleeding risks. What is the most critical logistical step before discharge?',
        'opts' => [
            'A' => 'Ordering a screening colonoscopy prior to discharge',
            'B' => 'Administering a dose of Alteplase in the ED',
            'C' => 'Ensuring he can afford and immediately obtain his prescribed DOAC (e.g., Apixaban)',
            'D' => 'Consulting cardiothoracic surgery for an embolectomy'
        ],
        'ans' => 'C',
        'exp' => 'For outpatient management of low-risk PE, it is absolutely essential that the patient can reliably access and start their oral anticoagulation immediately upon discharge.',
    ],
];

$totalSlides = 2 + count($contentSlides) + 1 + count($quizData) + 1;
$estimatedMinutes = 20;
$backToCoursesUrl = rtrim(getBasePath(), '/') . '/student/courses.php';
$backLinkLabel = 'Back to Courses';
$bookmarkConfig = buildLegacyCourseBookmarkConfig($courseId, 'PulmonaryEmbolism');
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="<?php echo isset($_SESSION['csrf_token']) ? htmlspecialchars($_SESSION['csrf_token']) : ''; ?>">
    <meta name="course-id" content="<?php echo (int) $courseId; ?>">
    <meta name="course-author" content="<?php echo htmlspecialchars($authorName, ENT_QUOTES, 'UTF-8'); ?>">
    <meta name="course-year" content="<?php echo htmlspecialchars($courseYear, ENT_QUOTES, 'UTF-8'); ?>">
    <meta name="course-estimated-minutes" content="<?php echo (int) $estimatedMinutes; ?>">
    <meta name="course-total-slides" content="<?php echo (int) $totalSlides; ?>">
    <title><?php echo htmlspecialchars($courseTitle); ?></title>

    <link rel="stylesheet" href="../../assets/vendor/fontawesome/css/all.min.css">
    <link rel="stylesheet" href="../../assets/css/site-fonts.css">
    <link rel="stylesheet" href="../../css/tailwind.min.css">
    <link rel="stylesheet" href="<?php echo htmlspecialchars(asset_relative_url('assets/css/course-shell-ui.css', '../../'), ENT_QUOTES); ?>">
    <?php if (!$noJs): ?>
        <script nonce="<?php echo $cspNonce; ?>">
            window.DISABLE_FLOATING_BUTTONS = true;
            window.COURSE_ID = <?php echo (int) $courseId; ?>;
            window.EDU_SHELL_COURSE = true;
            window.EDU_SHELL_BOOKMARKS = <?php echo json_encode($bookmarkConfig, JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_UNESCAPED_SLASHES); ?>;
        </script>
        <script nonce="<?php echo $cspNonce; ?>" src="<?php echo htmlspecialchars(asset_relative_url('assets/script.js', '../../'), ENT_QUOTES); ?>"></script>
        <script nonce="<?php echo $cspNonce; ?>" src="<?php echo htmlspecialchars(asset_relative_url('assets/js/course_shell.js', '../../'), ENT_QUOTES); ?>"></script>
        <script nonce="<?php echo $cspNonce; ?>" src="<?php echo htmlspecialchars(asset_relative_url('courses/PulmonaryEmbolism/course.js', '../../'), ENT_QUOTES); ?>"></script>
    <?php endif; ?>

    <link rel="stylesheet" href="../../assets/css/course-variables.css">
    <link rel="stylesheet" href="../../assets/css/themes/theme-standard.css">
    <link rel="stylesheet" href="../../assets/css/course-base.css">
    <link rel="stylesheet" href="../../assets/css/course-components.css">
    <link rel="stylesheet" href="../../assets/css/course-animations.css">
    <link rel="stylesheet" href="../../assets/css/course-dark-mode.css">
    <link rel="stylesheet" href="../../css/style.css">
    <link rel="stylesheet" href="../../css/course_style.css">
    <script nonce="<?php echo $cspNonce; ?>" src="<?php echo htmlspecialchars(asset_relative_url('assets/course_event_runtime.js', '../../'), ENT_QUOTES); ?>" defer></script>
</head>
<body data-course-shell="1">

    <?php renderLegacyCourseShellStart(
        $courseTitle,
        $courseSubtitle,
        $estimatedMinutes,
        $totalSlides,
        $backToCoursesUrl,
        $bookmarkConfig,
        $backLinkLabel
    ); ?>

    <!-- Title Slide -->
    <div class="slide active" id="slide1">
        <div class="container">
            <div class="header">
                <h1><i class="fas fa-lungs pulse" style="color: var(--primary);"></i> <?php echo htmlspecialchars($courseTitle); ?></h1>
                <p><?php echo htmlspecialchars($courseSubtitle); ?> | <?php echo htmlspecialchars($courseYear); ?> Edition</p>
            </div>
            <div class="content">
                <h2 class="section-title">Introduction</h2>
                <p class="mb-6" style="font-size: 1.1rem; color: var(--gray-600); line-height: 1.75;">
                    Welcome to the Pulmonary Embolism course. This module covers the critical pathophysiology, risk stratification, 
                    diagnostic strategies, and evidence-based management of PE in the emergency setting.
                </p>

                <div class="grid-2 mt-6">
                    <div class="icon-card">
                        <i class="fas fa-stethoscope"></i>
                        <h3>Clinical Focus</h3>
                        <p>Recognize typical and atypical presentations of PE.</p>
                    </div>
                    <div class="icon-card">
                        <i class="fas fa-chart-line"></i>
                        <h3>Risk Stratification</h3>
                        <p>Master the use of PERC, Wells, and age-adjusted D-dimer.</p>
                    </div>
                </div>

                <div class="nav-buttons mt-6">
                    <div></div>
                    <button class="btn btn-primary" data-nav="next">
                        Start Course <i class="fas fa-arrow-right"></i>
                    </button>
                </div>
            </div>
        </div>
    </div>

    <div class="slide" id="slide2">
        <div class="container">
            <div class="header">
                <h1><i class="fas fa-bullseye"></i> Learning Objectives</h1>
                <p>What You Will Learn in This Course</p>
            </div>
            <div class="content">
                <div class="grid-2">
                    <div class="card">
                        <h3 style="font-weight: 700; color: var(--primary-dark); margin-bottom: 1rem;">
                            <i class="fas fa-book-open" style="color: var(--warning);"></i> Core Concepts
                        </h3>
                        <ul class="space-y-3" style="list-style: none; padding: 0;">
                            <li>✓ Understand RV strain and obstructive shock</li>
                            <li>✓ Apply clinical decision rules accurately</li>
                            <li>✓ Navigate massive and submassive PE algorithms</li>
                        </ul>
                    </div>
                    <div class="card">
                        <h3 style="font-weight: 700; color: var(--success-dark); margin-bottom: 1rem;">
                            <i class="fas fa-gem" style="color: var(--success);"></i> High-Yield Skills
                        </h3>
                        <ul class="space-y-3" style="list-style: none; padding: 0;">
                            <li>✓ Age-adjusted D-dimer application</li>
                            <li>✓ Distinguishing PE from dangerous mimics</li>
                            <li>✓ Safe disposition using the PESI score</li>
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

    <!-- Content Slides -->
    <?php
    $slideCounter = 3;
    foreach ($contentSlides as $slide):
        ?>
        <div class="slide" id="slide<?php echo $slideCounter; ?>">
            <div class="container">
                <div class="header">
                    <h1><?php echo htmlspecialchars($slide['title']); ?></h1>
                    <p><?php echo htmlspecialchars($slide['subtitle']); ?></p>
                </div>
                <div class="content">
                    <h2 class="section-title"><?php echo htmlspecialchars($slide['heading']); ?></h2>

                    <p class="mb-6" style="font-size: 1.05rem; color: var(--gray-700); line-height: 1.8;">
                        <?php echo htmlspecialchars($slide['content']); ?>
                    </p>

                    <?php if (!empty($slide['extra_html'])): ?>
                        <?php echo $slide['extra_html']; ?>
                    <?php endif; ?>

                    <div class="highlight-box mt-6" style="background-color: var(--warning-light); border-left: 4px solid var(--warning);">
                        <h4 style="font-weight: 700; margin-bottom: 0.5rem; color: var(--warning-dark);">
                            <i class="fas fa-lightbulb"></i> Clinical Pearl
                        </h4>
                        <p style="margin: 0; color: var(--gray-800);"><?php echo htmlspecialchars($slide['pearl']); ?></p>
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
    $summarySlideNum = $slideCounter;
    ?>

    <!-- Summary Slide -->
    <div class="slide" id="slide<?php echo $summarySlideNum; ?>">
        <div class="container">
            <div class="header">
                <h1><i class="fas fa-clipboard-list"></i> Course Summary</h1>
                <p>High-Yield Review</p>
            </div>
            <div class="content">
                <div class="grid-2">
                    <div class="card" style="border-left: 4px solid var(--success);">
                        <h3 style="font-weight: 700; color: var(--success-dark); margin-bottom: 1rem;">
                            <i class="fas fa-check-double"></i> Key Takeaways
                        </h3>
                        <ul class="space-y-3" style="list-style: none; padding: 0;">
                            <li>• PE is a disease of RV strain and obstructive shock.</li>
                            <li>• Use PERC for low risk, Wells for pretest probability.</li>
                            <li>• Always age-adjust D-dimers (Age x 10) for >50 yrs.</li>
                            <li>• Syncope is a critical atypical presentation of PE.</li>
                        </ul>
                    </div>
                    <div class="card" style="border-left: 4px solid var(--primary);">
                        <h3 style="font-weight: 700; color: var(--primary-dark); margin-bottom: 1rem;">
                            <i class="fas fa-triangle-exclamation"></i> Watch Out For
                        </h3>
                        <ul class="space-y-3" style="list-style: none; padding: 0;">
                            <li>• Never apply PERC to moderate/high-risk patients.</li>
                            <li>• A normal ECG does NOT rule out PE.</li>
                            <li>• Be cautious with IV fluids in submassive/massive PE.</li>
                            <li>• Ensure access to DOACs before outpatient discharge.</li>
                        </ul>
                    </div>
                </div>

                <div class="nav-buttons mt-6">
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

    <!-- Quiz Slides -->
    <?php
    $quizTitles = ['Question 1 of 5', 'Question 2 of 5', 'Question 3 of 5', 'Question 4 of 5', 'Final Question'];
    foreach ($quizData as $idx => $quiz):
        $q = $idx + 1;
        $slideNum = $summarySlideNum + $q;
        ?>
        <div class="slide" id="slide<?php echo $slideNum; ?>">
            <div class="container">
                <div class="header">
                    <h1><i class="fas fa-question-circle"></i> <?php echo $quizTitles[$q - 1]; ?></h1>
                    <p>Knowledge Check</p>
                </div>
                <div class="content">
                    <h2 class="section-title">Question <?php echo $q; ?></h2>
                    <p class="mb-6" style="font-size: 1.1rem; color: var(--gray-800); font-weight: 500;">
                        <?php echo htmlspecialchars($quiz['q']); ?>
                    </p>

                    <div id="quiz<?php echo $q; ?>-options" class="space-y-3"
                        data-correct-answer="<?php echo htmlspecialchars($quiz['ans']); ?>">
                        <?php foreach ($quiz['opts'] as $letter => $text): ?>
                            <div class="quiz-option" data-q="<?php echo $q; ?>" data-answer="<?php echo $letter; ?>">
                                <span class="option-letter"><?php echo $letter; ?></span>
                                <span><?php echo htmlspecialchars($text); ?></span>
                            </div>
                        <?php endforeach; ?>
                    </div>

                    <div id="quizFeedback<?php echo $q; ?>" class="quiz-feedback mt-4 mb-4" style="display: none;"></div>
                    <div id="quiz<?php echo $q; ?>-explanation" class="quiz-explanation" style="display: none;">
                        <h4><i class="fas fa-info-circle"></i> Explanation</h4>
                        <p><?php echo htmlspecialchars($quiz['exp']); ?></p>
                    </div>

                    <?php if ($q === 5): ?>
                        <div class="highlight-box success mt-6" id="completion-message" style="display: none;">
                            <h4 style="font-weight: 700; margin-bottom: 0.5rem;">
                                <i class="fas fa-medal"></i> Quiz Complete
                            </h4>
                            <p style="margin: 0;">Great job! You have completed the knowledge check.</p>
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

    <!-- Completion Slide -->
    <div class="slide" id="slide<?php echo $summarySlideNum + count($quizData) + 1; ?>">
        <div class="container">
            <div class="header">
                <h1>Course Complete</h1>
                <p><?php echo htmlspecialchars($courseTitle); ?> - Congratulations!</p>
            </div>
            <div class="content">
                <h2 class="section-title">Well Done!</h2>
                
                <div class="text-center">
                    <div class="bg-green-50 p-8 rounded-lg mb-6">
                        <i class="fas fa-certificate text-6xl text-green-600 mb-4"></i>
                        <h2 class="text-2xl font-bold text-green-800 mb-2">You Have Finished the Course</h2>
                        <p class="text-lg text-green-700">Your progress has been recorded successfully.</p>
                    </div>
                    <button class="btn js-complete-btn" style="background-color: var(--primary); color: white; padding: 10px 20px; font-size: 1.1rem; border-radius: 6px;">
                        Mark as Complete & Return
                    </button>
                </div>
                
                <div class="nav-buttons mt-8">
                    <button class="btn btn-secondary" data-nav="prev"><i class="fas fa-arrow-left"></i> Previous</button>
                    <button class="btn" data-slide-target="1">Review Course <i class="fas fa-redo"></i></button>
                </div>
            </div>
        </div>
    </div>

    <?php renderLegacyCourseShellEnd(); ?>
</body>
</html>
