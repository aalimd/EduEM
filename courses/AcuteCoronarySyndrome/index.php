<?php
require_once '../../includes/course_auth.php';

header('Content-Type: text/html; charset=utf-8');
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

$courseTitle = 'Acute Coronary Syndrome';
$courseSubtitle = 'Diagnosis, Risk Stratification, and Early ED Management';
$courseId = (int) ($course_id ?? 0);
$authorName = 'AAliMD';
$courseYear = '2026';
$publishable = true;

if ($publishable !== true) {
    http_response_code(404);
    exit('Course unavailable.');
}

$contentSlides = [
    [
        'title' => '<i class="fas fa-exclamation-triangle text-amber-500"></i> Why ACS Matters',
        'subtitle' => 'High-Stakes Early Minutes',
        'heading' => '<i class="fas fa-clipboard-list"></i> ED Priorities',
        'content' => 'Acute coronary syndrome (ACS) encompasses the spectrum of unstable angina, NSTEMI, and STEMI. The emergency clinician must rapidly identify myocardial ischemia, relieve pain, and stabilize the patient. Missed ACS is highly dangerous because arrhythmia, cardiogenic shock, and mechanical complications can occur early and unexpectedly.',
        'pearl' => 'Think in parallel: obtain the ECG, secure access, assess hemodynamics, and start risk-directed therapy while taking the history.',
    ],
    [
        'title' => '<i class="fas fa-microscope text-blue-500"></i> Pathophysiology',
        'subtitle' => 'Plaque Rupture to Infarction',
        'heading' => '<i class="fas fa-project-diagram"></i> Mechanism of Injury',
        'content' => 'Most ACS events begin with rupture or erosion of an atherosclerotic plaque. Platelet activation and thrombus formation narrow or occlude a coronary artery. Persistent occlusion causes myocardial necrosis, reflected by a biomarker rise and dynamic ECG changes. The extent and duration of ischemia drive prognosis.',
        'pearl' => 'A normal initial troponin does not exclude early ACS. Serial testing and clinical judgment are paramount as biomarkers take time to rise.',
    ],
    [
        'title' => '<i class="fas fa-layer-group text-purple-500"></i> ACS Spectrum',
        'subtitle' => 'UA, NSTEMI, and STEMI',
        'heading' => '<i class="fas fa-filter"></i> Classifying the Syndrome',
        'content' => 'The ACS spectrum operates as a continuum. <b>Unstable angina</b> features ischemic symptoms without biomarker elevation. <b>NSTEMI</b> has ischemic symptoms with troponin elevation. <b>STEMI</b> shows occlusion patterns demanding immediate reperfusion. The classification dictates the urgency of cardiology activation.',
        'pearl' => 'A patient can appear clinically stable while harboring a time-critical occlusion. The ECG pattern drives urgency, not just patient appearance.',
    ],
    [
        'title' => '<i class="fas fa-comments-medical text-green-500"></i> History',
        'subtitle' => 'Symptoms That Raise Suspicion',
        'heading' => '<i class="fas fa-radiation"></i> High-Risk Features',
        'content' => 'Classic ischemic pain is central heaviness radiating to the arm, jaw, or back, often with diaphoresis or dyspnea. Worrisome features include pain at rest, a crescendo pattern, and early exertional symptoms. Always ask about prior coronary disease, recent bleeding, and stroke history before considering antithrombotics.',
        'pearl' => '“Atypical” does not mean “low risk.” Older adults, women, and diabetic patients often present with dyspnea, fatigue, or syncope.',
    ],
    [
        'title' => '<i class="fas fa-stethoscope text-indigo-500"></i> Physical Examination',
        'subtitle' => 'Look Beyond the Chest Pain',
        'heading' => '<i class="fas fa-search"></i> Exam Goals',
        'content' => 'Assess airway, breathing, circulation, percussion, and mental status. Hypotension, cool extremities, pulmonary edema, or altered mental status suggest shock. New murmurs raise concern for catastrophic mechanical complications. Always check for unequal blood pressures (suggestive of aortic dissection).',
        'pearl' => 'Before initiating antiplatelets or anticoagulants, definitively rule out aortic dissection or major hemorrhage.',
    ],
    [
        'title' => '<i class="fas fa-file-waveform text-red-500"></i> ECG Timing',
        'subtitle' => 'The First Test',
        'heading' => '<i class="fas fa-stopwatch"></i> ECG Within 10 Minutes',
        'content' => 'A 12-lead ECG is mandatory within 10 minutes of arrival. Repeat ECGs if symptoms persist or evolve. Dynamic ST changes, new T-wave inversions, hyperacute T waves, or ST-elevation in contiguous leads act as immediate triggers for reperfusion protocols, preceding any lab results.',
        'pearl' => 'One normal ECG is not enough. Repeat the tracing if symptoms persist, especially during active pain.',
        'extra_html' => '<div class="card mt-6" style="border-left: 4px solid var(--primary);"><h3 style="font-weight:700; margin-bottom:1rem;"><i class="fas fa-table text-primary"></i> Territory Table</h3><div class="overflow-x-auto"><table class="w-full text-left border-collapse"><thead><tr class="bg-gray-50 dark:bg-gray-800"><th class="p-3 border-b">Leads</th><th class="p-3 border-b">Likely Territory</th><th class="p-3 border-b">Important Action</th></tr></thead><tbody><tr><td class="p-3 border-b border-gray-200 dark:border-gray-700 font-semibold">II, III, aVF</td><td class="p-3 border-b border-gray-200 dark:border-gray-700">Inferior wall</td><td class="p-3 border-b border-gray-200 dark:border-gray-700">Obtain right-sided leads</td></tr><tr><td class="p-3 border-b border-gray-200 dark:border-gray-700 font-semibold">V1-V4</td><td class="p-3 border-b border-gray-200 dark:border-gray-700">Anterior/septal</td><td class="p-3 border-b border-gray-200 dark:border-gray-700">Watch for shock</td></tr><tr><td class="p-3 font-semibold">I, aVL, V5-V6</td><td class="p-3">Lateral wall</td><td class="p-3">Check reciprocal inferior</td></tr></tbody></table></div></div>',
    ],
    [
        'title' => '<i class="fas fa-mask text-gray-600"></i> STEMI Equivalents',
        'subtitle' => 'When Occlusion Hides',
        'heading' => '<i class="fas fa-eye"></i> Patterns Not to Miss',
        'content' => 'Not every critical occlusion manifests as obvious ST-elevation. <b>Posterior MI</b> shows horizontal ST depression with tall R waves in V1-V3. Left main ischemia produces diffuse ST depression with <b>aVR elevation</b>. De Winter T waves and new LBBB with concordant ischemic changes require immediate cath lab activation.',
        'pearl' => 'When the story screams ischemia but the ECG looks “strange,” escalate early rather than waiting for classic ST-elevation.',
    ],
    [
        'title' => '<i class="fas fa-vial text-teal-500"></i> Troponin',
        'subtitle' => 'Biomarker Interpretation',
        'heading' => '<i class="fas fa-chart-line"></i> Use 0/1h or 0/2h Rapid Algorithms',
        'content' => '<b>Class I Recommendation:</b> High-sensitivity troponin (hs-cTn) allows for the 0/1h or 0/2h rapid rule-in/rule-out algorithms. Interpretation relies heavily on the clinical context and the "delta" (change over time) rather than an isolated peak. Other states like CKD, heart failure, sepsis, and PE can also elevate troponins.',
        'pearl' => 'An abnormal troponin plus non-ischemic symptoms does not automatically mean ACS. Match the biomarker to the story.',
    ],
    [
        'title' => '<i class="fas fa-scale-balanced text-orange-500"></i> Risk Stratification',
        'subtitle' => 'Who Needs Aggressive Pathways',
        'heading' => '<i class="fas fa-clipboard-check"></i> Clinical Criteria',
        'content' => 'Risk stratification tools support decisions but do not replace clinical acumen. Patients exhibiting recurrent pain, dynamic ECG changes, hs-cTn elevation, heart failure, or hypotension are directed to rapid invasive early evaluation and intensive monitoring.',
        'pearl' => 'Use scores to support a plan, not to replace bedside judgment. A sick patient with a “borderline” score is still sick.',
        'extra_html' => '<div class="grid-2 mt-6"><div class="card" style="border-top: 4px solid var(--danger);"><h3 style="font-weight:700; margin-bottom:0.75rem;"><i class="fas fa-exclamation-circle text-danger"></i> High-Risk Criteria</h3><ul class="space-y-2"><li><i class="fas fa-check text-success"></i> Ongoing ischemic pain</li><li><i class="fas fa-check text-success"></i> Dynamic ST-T changes</li><li><i class="fas fa-check text-success"></i> Troponin elevation</li><li><i class="fas fa-check text-success"></i> Hemodynamic instability</li></ul></div><div class="card" style="border-top: 4px solid var(--info);"><h3 style="font-weight:700; margin-bottom:0.75rem;"><i class="fas fa-route text-info"></i> Disposition Table</h3><ul class="space-y-2"><li><b>STEMI:</b> Immediate reperfusion</li><li><b>NSTEMI (High):</b> CCU + Cardiology</li><li><b>Intermediate:</b> Serial testing</li><li><b>Low-risk:</b> Observation / Discharge</li></ul></div></div>',
    ],
    [
        'title' => '<i class="fas fa-bolt text-yellow-500"></i> Immediate Actions',
        'subtitle' => 'The ED Algorithm',
        'heading' => '<i class="fas fa-hourglass-half"></i> First-Hour Workflow',
        'content' => 'Place the patient on a monitor, obtain IV access, and treat pain. Give oxygen <i>only</i> if hypoxemic (SpO2 &lt; 90%). Notify cardiology immediately for concerning ECGs. Draw necessary labs (hs-cTn, CBC, basic metabolic panel) and prioritize parallel processes to save myocardium.',
        'pearl' => 'Delays occur at transitions. Clearly delegate tasks: ECG, meds, labs, and immediate consultant notification.',
    ],
    [
        'title' => '<i class="fas fa-pills text-pink-500"></i> Antiplatelet Therapy',
        'subtitle' => 'Guideline Driven Management',
        'heading' => '<i class="fas fa-calendar-check"></i> Shift from Routine Pretreatment',
        'content' => '<b>Key Updates (2025 ACC/AHA/ACEP Guideline):</b> Aspirin is given immediately. Routine pre-treatment with a P2Y12 inhibitor in NSTE-ACS patients <i>whose coronary anatomy is unknown</i> is <b>no longer recommended</b> (Class III harm) to avoid bleeding risks and potential need for CABG. For PCI, ticagrelor or prasugrel are preferred over clopidogrel in appropriate patients.',
        'pearl' => 'Give aspirin early, but pause before loading P2Y12 inhibitors in NSTEMI/UA until the anatomy and plan are clarified.',
    ],
    [
        'title' => '<i class="fas fa-syringe text-purple-600"></i> Anticoagulation',
        'subtitle' => 'Choosing the Agent',
        'heading' => '<i class="fas fa-balance-scale-right"></i> Match Drug to Strategy',
        'content' => 'Heparin, enoxaparin, or bivalirudin selection depends on ACS subtype, renal function, and institutional protocol. It typically accompanies NSTEMI and STEMI prior to PCI. Always evaluate for bleeding risks, recent stroke, and thrombocytopenia before committing.',
        'pearl' => 'If the diagnosis is uncertain, hesitate before layering full-dose systemic anticoagulation onto undifferentiated chest pain.',
    ],
    [
        'title' => '<i class="fas fa-lungs-virus text-cyan-500"></i> Anti-Ischemic Therapy',
        'subtitle' => 'Pain, Demand, and Perfusion',
        'heading' => '<i class="fas fa-bed-pulse"></i> Supportive Medical Management',
        'content' => 'Nitroglycerin eases pain and reduces preload, but is contraindicated in right ventricular infarction, severe hypotension, or recent phosphodiesterase inhibitor use. Beta-blockers reduce myocardial oxygen demand but must be withheld in acute heart failure or bradycardia.',
        'pearl' => 'Do not reflexively administer morphine. Analgesia hides symptoms. Continually evaluate hemodynamic response to any intervention.',
    ],
    [
        'title' => '<i class="fas fa-heart-pulse text-red-600"></i> Reperfusion',
        'subtitle' => 'Advances in PCI',
        'heading' => '<i class="fas fa-satellite-dish"></i> Radial Approach & Imaging',
        'content' => '<b>2025 Guideline Updates:</b> The radial artery approach is Class I recommendation for PCI due to significantly lower bleeding complications. Intravascular imaging (IVUS or OCT) is strongly recommended to guide PCI. Primary PCI remains the gold standard for STEMI when achievable within recommended timeframes (FMC-to-device ≤90 min).',
        'pearl' => 'Document precise time stamps: symptom onset, first medical contact, diagnostic ECG, and cath lab activation.',
        'extra_html' => '<div class="highlight-box success mt-6"><h4 style="font-weight:700; margin-bottom:0.5rem;"><i class="fas fa-truck-medical text-success"></i> Reperfusion Pathway</h4><p style="margin:0;">Diagnostic STEMI -> immediate PCI pathway. If PCI is delayed > 120 minutes and no contraindications exist, proceed with fibrinolysis, followed by immediate transfer for rescue or routine post-lysis PCI.</p></div>',
    ],
    [
        'title' => '<i class="fas fa-battery-quarter text-red-500"></i> Cardiogenic Shock',
        'subtitle' => 'The Unstable ACS Patient',
        'heading' => '<i class="fas fa-gears"></i> Mechanical Support Evolves',
        'content' => 'Shock in ACS is a multidisciplinary emergency with high mortality. Per 2025 guidelines, routine use of intra-aortic balloon pumps (IABP) is not recommended. Individualized mechanical circulatory support (e.g., Impella) with tailored vasopressors/inotropes is preferred based on hemodynamics and institutional capability.',
        'pearl' => 'A patient in shock needs continuous reassessment. Intervene aggressively and consult advanced heart failure teams immediately.',
    ],
    [
        'title' => '<i class="fas fa-heart-crack text-orange-600"></i> Mechanical Complications',
        'subtitle' => 'When the Story Changes Fast',
        'heading' => '<i class="fas fa-x-ray"></i> Post-MI Catastrophes',
        'content' => 'Rare but deadly: Papillary muscle rupture (flash pulmonary edema, severe MR), ventricular septal rupture (new harsh murmur, biventricular failure), and free wall rupture (tamponade, PEA). Immediate bedside echocardiography and emergent cardiothoracic surgery consultation are required.',
        'pearl' => 'A new murmur accompanied by sudden shock in an ACS patient is a mechanical complication until proven otherwise.',
    ],
    [
        'title' => '<i class="fas fa-map-location-dot text-indigo-400"></i> Right Ventricular & Posterior MI',
        'subtitle' => 'Regional Syndromes',
        'heading' => '<i class="fas fa-compress-arrows-alt"></i> Tailor the Physiology',
        'content' => 'Inferior MIs often extend to the right ventricle, making them preload-dependent (avoid nitrates). Posterior MIs hide behind anterior ST depression (obtain posterior leads). Both require tailored hemodynamic management distinct from standard anterior STEMIs.',
        'pearl' => 'If a patient with an inferior STEMI becomes abruptly hypotensive after receiving nitroglycerin, suspect RV involvement immediately.',
    ],
    [
        'title' => '<i class="fas fa-users text-pink-400"></i> Special Populations',
        'subtitle' => 'Presentations That Are Easy to Miss',
        'heading' => '<i class="fas fa-user-shield"></i> Women, Elders, CKD, and Drugs',
        'content' => 'Women, the elderly, and diabetics often present atypically or later in their course. Chronic kidney disease complicates hs-cTn interpretations. Cocaine-associated ischemia requires aggressive blood pressure and heart rate control with benzodiazepines while avoiding unopposed alpha-stimulation.',
        'pearl' => 'Beware of cognitive bias. Risk stratify based on objective data and nuanced histories, rather than a textbook "classic" presentation.',
    ],
    [
        'title' => '<i class="fas fa-skull text-gray-500"></i> Mimics and Pitfalls',
        'subtitle' => 'What Not to Miss',
        'heading' => '<i class="fas fa-biohazard"></i> Dangerous Alternatives',
        'content' => 'Aortic dissection, pulmonary embolism, pericarditis, tension pneumothorax, and esophageal rupture share symptoms with ACS. Erroneously administering powerful antiplatelets or anticoagulants to an aortic dissection patient can be instantly fatal.',
        'pearl' => 'When the story and the data do not perfectly align, deliberately pause and re-open your differential diagnosis.',
    ],
    [
        'title' => '<i class="fas fa-door-open text-blue-400"></i> Disposition & Secondary Prevention',
        'subtitle' => 'Closing the Loop',
        'heading' => '<i class="fas fa-hand-holding-heart"></i> Comprehensive Care Planning',
        'content' => 'Definite ACS requires telemetry, intensive monitoring, and cardiology involvement. At discharge, secondary prevention initiates: smoking cessation, intensive lipid lowering (PCSK9/ezetimibe alongside statins as per new guidelines), cardiac rehab, and strict adherence to DAPT protocols.',
        'pearl' => 'Treatment extends beyond the ED. Effectively communicating the secondary prevention plan drastically reduces recurrent events.',
    ],
];


$slideCounter = 3;

$quizData = [
    [
        'q' => 'Which action should happen first in a patient arriving with suspected ACS?',
        'opts' => [
            'A' => 'Obtain and interpret a 12-lead ECG within 10 minutes',
            'B' => 'Wait for the first troponin result before any other action',
            'C' => 'Send the patient directly to CT pulmonary angiography',
            'D' => 'Give fibrinolysis before recording an ECG',
        ],
        'ans' => 'A',
        'exp' => 'The first ED priority in suspected ACS is a rapid ECG. The ECG may reveal STEMI, posterior MI, or dynamic ischemia before troponin results are available.',
    ],
    [
        'q' => 'Which ECG finding should raise concern for a posterior myocardial infarction?',
        'opts' => [
            'A' => 'Diffuse PR depression',
            'B' => 'Horizontal ST depression with tall R waves in V1-V3',
            'C' => 'Isolated sinus bradycardia',
            'D' => 'Low-voltage QRS complexes in all leads',
        ],
        'ans' => 'B',
        'exp' => 'Posterior MI often appears as reciprocal-looking ST depression in V1-V3 with tall R waves. Posterior leads help confirm the diagnosis.',
    ],
    [
        'q' => 'Which statement about troponin is most accurate?',
        'opts' => [
            'A' => 'Any elevated troponin always proves plaque rupture',
            'B' => 'A single normal troponin excludes ACS in all patients',
            'C' => 'Troponin must be interpreted with symptoms, ECG, and delta change',
            'D' => 'Troponin is unnecessary if the chest pain sounds classic',
        ],
        'ans' => 'C',
        'exp' => 'Troponin confirms myocardial injury, but the cause still requires clinical interpretation. Serial change and the overall ischemic picture are essential.',
    ],
    [
        'q' => 'Which patient characteristic is a contraindication to routine nitrate use for ischemic chest pain?',
        'opts' => [
            'A' => 'Suspected right ventricular infarction with hypotension',
            'B' => 'History of treated hypertension',
            'C' => 'Mild tachycardia at triage',
            'D' => 'Prior stress test within the last year',
        ],
        'ans' => 'A',
        'exp' => 'Patients with RV infarction are preload-dependent and can deteriorate after nitrates, especially if hypotensive.',
    ],
    [
        'q' => 'According to the 2025 ACC/AHA/ACEP Guideline, what is the recommendation regarding routine pre-treatment with a P2Y12 inhibitor in NSTE-ACS patients whose coronary anatomy is unknown?',
        'opts' => [
            'A' => 'It should be administered immediately in the ambulance.',
            'B' => 'It is strongly recommended for all suspected NSTE-ACS patients.',
            'C' => 'It is no longer recommended (Class III) due to bleeding risks.',
            'D' => 'It should only be given if the troponin is completely normal.',
        ],
        'ans' => 'C',
        'exp' => 'Per the 2025 ACC/AHA/ACEP Guideline, routine pretreatment with P2Y12 inhibitors in NSTE-ACS when coronary anatomy is unknown is Class III (harm) due to increased bleeding risk, particularly if CABG is required. Aspirin is still given immediately.',
    ],
];
?><!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token"
        content="<?php echo isset($_SESSION['csrf_token']) ? htmlspecialchars($_SESSION['csrf_token']) : ''; ?>">
    <meta name="course-id" content="<?php echo (int) $courseId; ?>">
    <meta name="course-author"
        content="<?php echo htmlspecialchars($authorName, ENT_QUOTES, 'UTF-8'); ?>">
    <meta name="course-year" content="<?php echo htmlspecialchars($courseYear, ENT_QUOTES, 'UTF-8'); ?>">
    <title><?php echo htmlspecialchars($courseTitle); ?></title>

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap"
        rel="stylesheet">
    <link rel="stylesheet" href="../../css/tailwind.min.css">
    <?php if (!$noJs): ?>
        <script nonce="<?php echo $cspNonce; ?>" src="../../assets/script.js?v=2.4"></script>
        <script nonce="<?php echo $cspNonce; ?>" src="./course.js?v=3"></script>
    <?php endif; ?>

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

    <div class="progress-bar">
        <div class="progress-fill" id="progress-fill"></div>
    </div>

    <div class="slide active" id="slide1">
        <div class="container">
            <div class="header">
                <h1><i class="fas fa-heartbeat pulse" style="color: #ffbba6;"></i> <?php echo htmlspecialchars($courseTitle); ?></h1>
                <p><i class="fas fa-shield-cat"></i> <?php echo htmlspecialchars($courseSubtitle); ?> | <?php echo htmlspecialchars($courseYear); ?> Edition</p>
            </div>
            <div class="content">
                <h2 class="section-title"><i class="fas fa-door-open text-primary"></i> Welcome to the ACS Course</h2>
                <p class="mb-6" style="font-size: 1.1rem; color: var(--gray-600); line-height: 1.75;">
                    This course focuses on the emergency department approach to suspected acute coronary syndrome, from
                    first ECG through reperfusion planning and safe disposition. The goal is practical: recognize high-risk
                    features early, avoid common cognitive traps, and match treatment to the ECG pattern, troponin trend,
                    and hemodynamic picture.
                </p>

                <div class="grid-2 mt-6">
                    <div class="icon-card">
                        <i class="fas fa-book-open"></i>
                        <h3>20 Learning Slides</h3>
                        <p>Diagnosis, treatment algorithms, and pitfalls</p>
                    </div>
                    <div class="icon-card">
                        <i class="fas fa-brain"></i>
                        <h3>5 Quiz Questions</h3>
                        <p>Rapid retention check before completion</p>
                    </div>
                </div>

                <div class="highlight-box success mt-6">
                    <h4 style="font-weight: 700; margin-bottom: 0.5rem;">
                        <i class="fas fa-bolt"></i> Core ED Theme
                    </h4>
                    <p style="margin: 0;">ACS management is a time-dependent team sport. Diagnose early, reassess often,
                        and escalate faster than the disease progresses.</p>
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

    <div class="slide" id="slide2">
        <div class="container">
            <div class="header">
                <h1><i class="fas fa-bullseye" style="color: #a6e3ff;"></i> Learning Objectives</h1>
                <p>What You Should Be Able to Do</p>
            </div>
            <div class="content">
                <div class="grid-2">
                    <div class="card hover-lift" style="border-top: 4px solid var(--warning); background: rgba(255, 255, 255, 0.6); backdrop-filter: blur(10px);">
                        <h3 style="font-weight: 700; color: var(--primary-dark); margin-bottom: 1rem;">
                            <i class="fas fa-lightbulb" style="color: var(--warning);"></i> Knowledge Goals
                        </h3>
                        <ul class="space-y-3" style="list-style: none; padding: 0;">
                            <li>✓ Distinguish unstable angina, NSTEMI, STEMI, and STEMI-equivalent patterns</li>
                            <li>✓ Interpret ECG and troponin data in the clinical context</li>
                            <li><i class="fas fa-bullseye text-warning mr-2"></i> Recognize shock, mechanical complications, and dangerous mimics</li>
                        </ul>
                    </div>
                    <div class="card hover-lift" style="border-top: 4px solid var(--success); background: rgba(255, 255, 255, 0.6); backdrop-filter: blur(10px);">
                        <h3 style="font-weight: 700; color: var(--success-dark); margin-bottom: 1rem;">
                            <i class="fas fa-hand-holding-medical" style="color: var(--success);"></i> Skill Goals
                        </h3>
                        <ul class="space-y-3" style="list-style: none; padding: 0;">
                            <li><i class="fas fa-check-circle text-success mr-2"></i> Build a first-hour ACS algorithm for the ED team</li>
                            <li><i class="fas fa-check-circle text-success mr-2"></i> Choose risk-directed antiplatelet and anticoagulation strategies</li>
                            <li><i class="fas fa-check-circle text-success mr-2"></i> Plan reperfusion, monitoring, admission, or transfer safely</li>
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

    <?php
    foreach ($contentSlides as $slide):
        ?>
        <div class="slide" id="slide<?php echo $slideCounter; ?>">
            <div class="container">
                <div class="header">
                    <h1><?php echo $slide['title']; ?></h1>
                    <p><?php echo htmlspecialchars($slide['subtitle']); ?></p>
                </div>
                <div class="content">
                    <h2 class="section-title"><?php echo $slide['heading']; ?></h2>

                    <p class="mb-6" style="font-size: 1.05rem; color: var(--gray-700); line-height: 1.8;">
                        <?php echo $slide['content']; ?>
                    </p>

                    <?php if (!empty($slide['extra_html'])): ?>
                        <?php echo $slide['extra_html']; ?>
                    <?php endif; ?>

                    <div class="highlight-box mt-6">
                        <h4 style="font-weight: 700; margin-bottom: 0.5rem;">
                            <i class="fas fa-star" style="color: var(--warning);"></i> Clinical Pearl
                        </h4>
                        <p style="margin: 0;"><?php echo htmlspecialchars($slide['pearl']); ?></p>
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

    <div class="slide" id="slide<?php echo $summarySlideNum; ?>">
        <div class="container">
            <div class="header">
                <h1><i class="fas fa-clipboard-list" style="color: #bbf7d0;"></i> Course Summary</h1>
                <p>Key Takeaways</p>
            </div>
            <div class="content">
                <div class="grid-2">
                    <div class="card" style="border-left: 4px solid var(--success);">
                        <h3 style="font-weight: 700; color: var(--success-dark); margin-bottom: 1rem;">
                            <i class="fas fa-check-double"></i> Core Concepts
                        </h3>
                        <ul class="space-y-3" style="list-style: none; padding: 0;">
                            <li>• ECG first, repeat it when symptoms evolve</li>
                            <li>• Troponin supports the diagnosis but never replaces context</li>
                            <li>• STEMI and STEMI-equivalent patterns need immediate reperfusion planning</li>
                            <li>• Shock, new murmurs, and RV/posterior findings change the treatment algorithm</li>
                        </ul>
                    </div>
                    <div class="card" style="border-left: 4px solid var(--primary);">
                        <h3 style="font-weight: 700; color: var(--primary-dark); margin-bottom: 1rem;">
                            <i class="fas fa-gem"></i> Clinical Pearls
                        </h3>
                        <ul class="space-y-3" style="list-style: none; padding: 0;">
                            <li>💎 One normal ECG or troponin does not end the evaluation</li>
                            <li>💎 Always reconsider dissection before reflex antithrombotics</li>
                            <li>💎 Time stamps matter in reperfusion care</li>
                            <li>💎 A safe disposition plan is part of treatment, not an afterthought</li>
                        </ul>
                    </div>
                </div>

                <div class="highlight-box success mt-6">
                    <h4 style="font-weight: 700; margin-bottom: 0.5rem;">
                        <i class="fas fa-trophy"></i> Ready for the Quiz!
                    </h4>
                    <p style="margin: 0;">You have completed the learning content. Use the five-question quiz to lock in
                        the ECG, biomarker, and reperfusion priorities.</p>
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

    <?php
    $quizTitles = ['Question 1 of 5', 'Question 2 of 5', 'Question 3 of 5', 'Question 4 of 5', 'Final Question'];
    foreach ($quizData as $idx => $quiz):
        $q = $idx + 1;
        $slideNum = $summarySlideNum + $q;
        ?>
        <div class="slide" id="slide<?php echo $slideNum; ?>">
            <div class="container">
                <div class="header">
                    <h1><i class="fas fa-question-circle text-purple-300"></i> <?php echo $quizTitles[$q - 1]; ?></h1>
                    <p>Test Your Knowledge</p>
                </div>
                <div class="content">
                    <h2 class="section-title"><i class="fas fa-clipboard-question text-purple-600"></i> Question <?php echo $q; ?></h2>
                    <p class="mb-6" style="font-size: 1.1rem; color: var(--gray-800); font-weight: 500;">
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
                        <h4><i class="fas fa-info-circle"></i> Explanation</h4>
                        <p><?php echo htmlspecialchars($quiz['exp']); ?></p>
                    </div>

                    <?php if ($q === 5): ?>
                        <div class="highlight-box success mt-6" id="completion-message" style="display: none;">
                            <h4 style="font-weight: 700; margin-bottom: 0.5rem;">
                                <i class="fas fa-medal"></i> Congratulations!
                            </h4>
                            <p style="margin: 0;">You have finished the knowledge check. Continue to the final slide to
                                save course completion.</p>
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

    <div class="slide" id="slide<?php echo $summarySlideNum + count($quizData) + 1; ?>">
        <div class="container">
            <div class="header">
                <h1><i class="fas fa-graduation-cap text-yellow-400"></i> Course Completed!</h1>
                <p><?php echo htmlspecialchars($courseTitle); ?> - References & Final Assessment</p>
            </div>
            <div class="content">
                <h2 class="section-title"><i class="fas fa-book-medical text-primary"></i> Key Guidelines and Studies</h2>
                <div class="grid grid-cols-2 gap-6 mb-8">
                    <div class="bg-blue-50 dark:bg-blue-900/20 p-5 rounded-xl border border-blue-100 dark:border-blue-800 shadow-sm transition-transform hover:-translate-y-1">
                        <h4 class="font-bold text-blue-800 dark:text-blue-300 mb-3"><i class="fas fa-file-medical text-blue-500"></i> Clinical Guidelines (2026 Update)</h4>
                        <ul class="space-y-2 text-sm text-gray-700 dark:text-gray-300">
                            <li><i class="fas fa-angle-right text-blue-400"></i> 2025 ACC/AHA/ACEP/NAEMSP/SCAI Guideline for the Management of Patients With Acute Coronary Syndromes</li>
                            <li><i class="fas fa-angle-right text-blue-400"></i> 2023 ESC Acute Coronary Syndromes Guidelines</li>
                            <li><i class="fas fa-angle-right text-blue-400"></i> High-sensitivity troponin 0/1h and 0/2h rapid diagnostic algorithms</li>
                        </ul>
                    </div>
                    <div class="bg-green-50 dark:bg-green-900/20 p-5 rounded-xl border border-green-100 dark:border-green-800 shadow-sm transition-transform hover:-translate-y-1">
                        <h4 class="font-bold text-green-800 dark:text-green-300 mb-3"><i class="fas fa-stethoscope text-green-500"></i> Practice Resources</h4>
                        <ul class="space-y-2 text-sm text-gray-700 dark:text-gray-300">
                            <li><i class="fas fa-angle-right text-green-400"></i> Immediate STEMI reperfusion and DAPT protocols</li>
                            <li><i class="fas fa-angle-right text-green-400"></i> Individualized cardiogenic shock mechanical support</li>
                            <li><i class="fas fa-angle-right text-green-400"></i> Secondary prevention & risk stratification</li>
                        </ul>
                    </div>
                </div>

                <div class="icon-container mb-8">
                    <div class="icon-card">
                        <i class="fas fa-brain text-purple-500"></i>
                        <h3 class="font-bold text-xl mb-2">Knowledge Acquired</h3>
                        <p>Recognized the major ACS phenotypes, criteria, and first-hour priorities</p>
                    </div>
                    <div class="icon-card">
                        <i class="fas fa-user-md text-green-500"></i>
                        <h3 class="font-bold text-xl mb-2">Clinical Skills</h3>
                        <p>Improved ECG interpretation, risk stratification, and reperfusion planning</p>
                    </div>
                    <div class="icon-card">
                        <i class="fas fa-award text-blue-500"></i>
                        <h3 class="font-bold text-xl mb-2">Professional Growth</h3>
                        <p>Strengthened evidence-based bedside decision-making in chest pain care</p>
                    </div>
                </div>

                <div class="text-center">
                    <div class="bg-green-50 p-8 rounded-lg mb-6">
                        <i class="fas fa-trophy text-6xl text-green-600 mb-4"></i>
                        <h2 class="text-2xl font-bold text-green-800 mb-2">Congratulations!</h2>
                        <p class="text-lg text-green-700">You have successfully completed the Acute Coronary Syndrome
                            course.</p>
                    </div>
                    <button class="btn js-complete-btn">Complete Course</button>
                </div>
                <div class="text-center mt-8 text-sm text-gray-500">
                    <p>This course is based on current evidence-based guidelines and emergency medicine best practices.</p>
                </div>
                <div class="nav-buttons">
                    <button class="btn btn-secondary" data-nav="prev"><i class="fas fa-arrow-left"></i> Previous</button>
                    <button class="btn" data-slide-target="1">Restart Course <i class="fas fa-redo"></i></button>
                </div>
            </div>
        </div>
    </div>

</body>
</html>
