<?php
/** @note PHP 8.4+ runtime target (EduBasic modernization) */
$chestPainSlides = [
    [
        'nav_title' => 'Why Chest Pain Matters',
        'title_html' => '<i class="fas fa-heart-pulse text-rose-200"></i> Why Chest Pain Matters',
        'subtitle' => 'One complaint, many risk levels',
        'heading_html' => '<i class="fas fa-triangle-exclamation"></i> The job is to find the dangerous minority fast',
        'content_html' => 'Chest pain is one of the most common emergency department complaints, but only a minority of patients have an immediately life-threatening diagnosis. The core challenge is to identify that dangerous minority quickly while using structured tools to safely disposition lower-risk patients.',
        'extra_html' => <<<'HTML'
<div class="grid-2 mt-6">
    <div class="icon-card">
        <i class="fas fa-skull-crossbones"></i>
        <h3>"Can't Miss" Diagnoses</h3>
        <p>The first task is ruling out the killers before settling on benign explanations.</p>
    </div>
    <div class="icon-card">
        <i class="fas fa-scale-balanced"></i>
        <h3>Risk Stratification</h3>
        <p>Most chest pain is not ACS, so structured disposition tools matter once immediate threats are addressed.</p>
    </div>
</div>
HTML,
        'flashcards' => [
            [
                'tone' => 'primary',
                'front_eyebrow' => 'Recall',
                'front_title' => 'Why Chest Pain Matters',
                'front_body' => 'Is chest pain first a triage problem or a diagnostic elegance problem?',
                'back_eyebrow' => 'Pearl',
                'back_title' => 'Remember',
                'back_body' => 'Approach chest pain as a triage problem first and a diagnostic elegance problem second.',
            ],
        ],
        'pearl' => 'Approach chest pain as a triage problem first and a diagnostic elegance problem second.',
    ],
    [
        'nav_title' => 'Big Six',
        'title_html' => '<i class="fas fa-list-check text-red-200"></i> The Big Six Killers',
        'subtitle' => 'Immediately life-threatening chest pain diagnoses',
        'heading_html' => '<i class="fas fa-bolt"></i> Name the killers before you name the likely diagnosis',
        'content_html' => 'A practical chest pain framework begins with the six diagnoses that can deteriorate fast: acute coronary syndrome, aortic dissection, pulmonary embolism, tension pneumothorax, cardiac tamponade, and esophageal rupture. These do not all present classically, so the first pass should stay broad.',
        'extra_html' => <<<'HTML'
<div class="cp-interactive-block mt-6" data-cp-killers-root>
    <div class="cp-choice-grid">
        <button type="button" class="cp-choice is-active" data-cp-killer="acs">
            <span class="cp-choice-icon"><i class="fas fa-heart-crack"></i></span>
            <span class="cp-choice-body">
                <strong>ACS</strong>
                <span>Pressure, diaphoresis, exertional pattern, or atypical ischemic equivalents.</span>
            </span>
        </button>
        <button type="button" class="cp-choice" data-cp-killer="dissection">
            <span class="cp-choice-icon"><i class="fas fa-arrows-up-down-left-right"></i></span>
            <span class="cp-choice-body">
                <strong>Dissection</strong>
                <span>Abrupt tearing pain, pulse differential, or neuro clues.</span>
            </span>
        </button>
        <button type="button" class="cp-choice" data-cp-killer="pe">
            <span class="cp-choice-icon"><i class="fas fa-lungs"></i></span>
            <span class="cp-choice-body">
                <strong>PE</strong>
                <span>Pleuritic pain, dyspnea, tachycardia, or syncope.</span>
            </span>
        </button>
        <button type="button" class="cp-choice" data-cp-killer="tension">
            <span class="cp-choice-icon"><i class="fas fa-wind"></i></span>
            <span class="cp-choice-body">
                <strong>Tension PTX</strong>
                <span>Sudden respiratory failure with unilateral exam change.</span>
            </span>
        </button>
        <button type="button" class="cp-choice" data-cp-killer="tamponade">
            <span class="cp-choice-icon"><i class="fas fa-droplet-circle-exclamation"></i></span>
            <span class="cp-choice-body">
                <strong>Tamponade</strong>
                <span>Hypotension, JVD, and a filling problem more than a pain problem.</span>
            </span>
        </button>
        <button type="button" class="cp-choice" data-cp-killer="boerhaave">
            <span class="cp-choice-icon"><i class="fas fa-burst"></i></span>
            <span class="cp-choice-body">
                <strong>Esophageal Rupture</strong>
                <span>Vomiting then severe pain with mediastinal or neck clues.</span>
            </span>
        </button>
    </div>
    <div class="cp-detail-panel">
        <div class="cp-detail is-visible" data-cp-killer-detail="acs">
            <h3><i class="fas fa-heartbeat"></i> Acute coronary syndrome</h3>
            <p>Pressure, radiation, diaphoresis, exertional pattern, or just unexplained dyspnea and nausea in older adults should push ECG within 10 minutes and early aspirin when not contraindicated.</p>
        </div>
        <div class="cp-detail" data-cp-killer-detail="dissection" hidden>
            <h3><i class="fas fa-aortic-aneurysm"></i> Aortic dissection</h3>
            <p>Abrupt tearing pain, pulse or blood-pressure asymmetry, neurologic findings, or mediastinal concern should slow reflex anticoagulation and trigger anti-impulse plus definitive imaging thinking.</p>
        </div>
        <div class="cp-detail" data-cp-killer-detail="pe" hidden>
            <h3><i class="fas fa-lungs"></i> Pulmonary embolism</h3>
            <p>Use pretest assessment first. Pleuritic pain plus dyspnea, tachycardia, hemoptysis, syncope, or recent thromboembolic risk can move the patient quickly into CTA or reperfusion planning.</p>
        </div>
        <div class="cp-detail" data-cp-killer-detail="tension" hidden>
            <h3><i class="fas fa-wind"></i> Tension pneumothorax</h3>
            <p>Unilateral absent breath sounds, rising respiratory distress, hypotension, and tension physiology justify immediate decompression before waiting on perfect imaging.</p>
        </div>
        <div class="cp-detail" data-cp-killer-detail="tamponade" hidden>
            <h3><i class="fas fa-droplet-circle-exclamation"></i> Cardiac tamponade</h3>
            <p>Hypotension with JVD, muffled heart sounds, pulsus paradoxus, or electrical alternans should move you to bedside echo and pericardiocentesis planning.</p>
        </div>
        <div class="cp-detail" data-cp-killer-detail="boerhaave" hidden>
            <h3><i class="fas fa-burst"></i> Esophageal rupture</h3>
            <p>Severe chest pain after forceful vomiting, subcutaneous emphysema, or septic deterioration is a surgical chest pain emergency and should not be dismissed as simple gastritis.</p>
        </div>
    </div>
</div>
HTML,
        'flashcards' => [
            [
                'tone' => 'danger',
                'front_eyebrow' => 'Memory cue',
                'front_title' => 'The Big Six',
                'front_body' => 'Can you list the chest pain killers before you flip?',
                'back_eyebrow' => 'Answer',
                'back_title' => 'ACS, dissection, PE, tension PTX, tamponade, esophageal rupture',
                'back_body' => 'This is the high-stakes first-pass differential before you start narrowing.',
            ],
        ],
        'pearl' => 'The safest chest pain clinician keeps the killers visible even when the first clue looks benign.',
    ],
    [
        'nav_title' => 'First 10 Minutes',
        'title_html' => '<i class="fas fa-stopwatch text-amber-200"></i> The First 10 Minutes',
        'subtitle' => 'Stabilize, assess, diagnose',
        'heading_html' => '<i class="fas fa-vitals"></i> Your first moves should run in parallel',
        'content_html' => 'The early chest pain workflow is parallel, not sequential: ABC assessment, vitals, monitor, IV access, focused history, and an ECG within 10 minutes. Aspirin is given early when ACS is a real possibility and there is no obvious contraindication.',
        'extra_html' => <<<'HTML'
<div class="grid-2 mt-6">
    <div class="card">
        <h3 style="font-weight: 700; margin-bottom: 0.75rem;">Immediate Actions</h3>
        <ul class="space-y-2">
            <li>ABCs and instability check</li>
            <li>Cardiac monitor and IV access</li>
            <li>12-lead ECG within 10 minutes</li>
            <li>Aspirin when ACS is reasonably suspected</li>
        </ul>
    </div>
    <div class="card">
        <h3 style="font-weight: 700; margin-bottom: 0.75rem;">Focused History</h3>
        <ul class="space-y-2">
            <li>Onset, character, radiation, duration, provoking factors</li>
            <li>Dyspnea, diaphoresis, syncope, vomiting, fever, hemoptysis</li>
            <li>Risk factors, recent procedures, cancer, immobility, stimulant use</li>
        </ul>
    </div>
</div>
HTML,
        'micro_check' => [
            'tone' => 'warning',
            'eyebrow' => 'First-step check',
            'title' => 'Quick Early Action',
            'prompt' => 'Which test is the highest-value first diagnostic step in an ED chest pain patient with possible ACS?',
            'options' => [
                'A' => 'Wait for the first troponin before testing',
                'B' => 'CT angiography before any bedside assessment',
                'C' => '12-lead ECG within 10 minutes',
                'D' => 'Stress testing before serial vitals',
            ],
            'answer' => 'C',
            'explanation' => 'The early ECG is the highest-yield first diagnostic move in possible ACS and can immediately redirect reperfusion care.',
            'success_message' => 'Correct. The ECG is the first decisive chest pain test.',
            'failure_message' => 'The chest pain workup should not drift before the first ECG is recorded and reviewed.',
        ],
        'flashcards' => [
            [
                'tone' => 'info',
                'front_eyebrow' => 'Recall',
                'front_title' => 'First 10 Minutes',
                'front_body' => 'What is one of the easiest chest pain errors to prevent?',
                'back_eyebrow' => 'Pearl',
                'back_title' => 'Remember',
                'back_body' => 'A delayed ECG is one of the easiest chest pain errors to prevent.',
            ],
        ],
        'pearl' => 'A delayed ECG is one of the easiest chest pain errors to prevent.',
    ],
    [
        'nav_title' => 'Stabilization',
        'title_html' => '<i class="fas fa-shield-heart text-green-200"></i> Initial Stabilization',
        'subtitle' => 'ABCs in chest pain',
        'heading_html' => '<i class="fas fa-briefcase-medical"></i> Stabilize before the perfect label',
        'content_html' => 'Immediate stabilization is driven by instability rather than diagnosis certainty. Hypoxia, severe respiratory distress, hypotension, altered mental status, or malignant arrhythmia change the pace and may justify rapid bedside intervention before the entire differential is sorted.',
        'extra_html' => <<<'HTML'
<div class="grid-2 mt-6">
    <div class="card">
        <h3 style="font-weight: 700; margin-bottom: 0.75rem;">Priority Supports</h3>
        <ul class="space-y-2">
            <li>Oxygen only when hypoxemic or clearly failing to ventilate</li>
            <li>Continuous ECG and pulse oximetry</li>
            <li>Large-bore access when unstable</li>
            <li>Immediate senior escalation for shock or severe dyspnea</li>
        </ul>
    </div>
    <div class="card">
        <h3 style="font-weight: 700; margin-bottom: 0.75rem;">Watch For</h3>
        <ul class="space-y-2">
            <li>Cardiogenic shock and pulmonary edema</li>
            <li>Tension physiology</li>
            <li>Pericardial tamponade</li>
            <li>Impending respiratory fatigue</li>
        </ul>
    </div>
</div>
HTML,
        'flashcards' => [
            [
                'tone' => 'warning',
                'front_eyebrow' => 'Recall',
                'front_title' => 'Stabilization',
                'front_body' => 'Can a normal-looking monitor hide an unsafe bedside picture?',
                'back_eyebrow' => 'Pearl',
                'back_title' => 'Remember',
                'back_body' => 'A normal-looking monitor can coexist with an unsafe bedside picture. Reassess the patient, not just the screen.',
            ],
        ],
        'pearl' => 'A normal-looking monitor can coexist with an unsafe bedside picture. Reassess the patient, not just the screen.',
    ],
    [
        'nav_title' => 'History and Exam',
        'title_html' => '<i class="fas fa-comments-medical text-pink-200"></i> History and Exam',
        'subtitle' => 'Targeted pattern recognition',
        'heading_html' => '<i class="fas fa-user-doctor"></i> The clues that change the pathway',
        'content_html' => 'History and exam help redirect the workup fast. Tearing pain to the back suggests dissection. Pleuritic pain with dyspnea raises PE or pericarditis. Exertional pressure with diaphoresis raises ACS. Vomiting before severe pain should reopen Boerhaave syndrome. Unequal pulses, JVD, friction rub, unilateral absent breath sounds, or pulsus paradoxus all matter.',
        'extra_html' => <<<'HTML'
<div class="grid-2 mt-6">
    <div class="card">
        <h3 style="font-weight: 700; margin-bottom: 0.75rem;">History Clues</h3>
        <ul class="space-y-2">
            <li>Abrupt maximal pain: think dissection</li>
            <li>Pleuritic dyspnea: think PE or pericardial disease</li>
            <li>Exertional pressure: think ACS</li>
            <li>Violent retching first: think esophageal rupture</li>
        </ul>
    </div>
    <div class="card">
        <h3 style="font-weight: 700; margin-bottom: 0.75rem;">Exam Clues</h3>
        <ul class="space-y-2">
            <li>Unequal pulses or BP differential</li>
            <li>JVD and muffled heart sounds</li>
            <li>Unilateral absent breath sounds</li>
            <li>Pericardial friction rub or pulsus paradoxus</li>
        </ul>
    </div>
</div>
HTML,
        'flashcards' => [
            [
                'tone' => 'success',
                'front_eyebrow' => 'Recall',
                'front_title' => 'History and Exam',
                'front_body' => 'What is chest pain history really for?',
                'back_eyebrow' => 'Pearl',
                'back_title' => 'Remember',
                'back_body' => 'Chest pain history is not about collecting every adjective. It is about finding the clues that change what is dangerous.',
            ],
        ],
        'pearl' => 'Chest pain history is not about collecting every adjective. It is about finding the clues that change what is dangerous.',
    ],
    [
        'nav_title' => 'ECG Core',
        'title_html' => '<i class="fas fa-file-waveform text-red-200"></i> ECG Interpretation',
        'subtitle' => 'The most important first test',
        'heading_html' => '<i class="fas fa-heart-circle-bolt"></i> Recognize ischemia and dangerous mimics',
        'content_html' => 'The ECG is central because it can reveal STEMI, ischemic changes, posterior infarction, RV infarction, pericarditis patterns, or right-heart strain. One normal ECG never ends the workup when the story still sounds dangerous.',
        'extra_html' => <<<'HTML'
<div class="grid-2 mt-6">
    <div class="card" style="border-left: 4px solid var(--danger);">
        <h3 style="font-weight: 700; margin-bottom: 0.75rem;">High-Risk Ischemic Patterns</h3>
        <ul class="space-y-2">
            <li>ST elevation in contiguous leads</li>
            <li>Posterior STEMI pattern with V1-V4 ST depression</li>
            <li>Hyperacute T waves and Wellens-type patterns</li>
            <li>Dynamic ST depression or T-wave inversion</li>
        </ul>
    </div>
    <div class="card" style="border-left: 4px solid var(--info);">
        <h3 style="font-weight: 700; margin-bottom: 0.75rem;">Important Mimic Clues</h3>
        <ul class="space-y-2">
            <li>Diffuse ST elevation with PR depression: pericarditis</li>
            <li>Sinus tachycardia or RV strain: consider PE</li>
            <li>Low voltage or electrical alternans: tamponade clue</li>
            <li>Compare with prior ECGs whenever possible</li>
        </ul>
    </div>
</div>
HTML,
        'flashcards' => [
            [
                'tone' => 'danger',
                'front_eyebrow' => 'Timing',
                'front_title' => 'How soon should the ECG happen?',
                'front_body' => 'This is a quality metric and a patient-safety issue.',
                'back_eyebrow' => 'Answer',
                'back_title' => 'Within 10 minutes',
                'back_body' => 'The initial ECG should not be delayed in a potentially ischemic chest pain patient.',
            ],
            [
                'tone' => 'warning',
                'front_eyebrow' => 'Repeat testing',
                'front_title' => 'Does one normal ECG rule out ACS?',
                'front_body' => 'Flip only if you are tempted to move on too early.',
                'back_eyebrow' => 'Answer',
                'back_title' => 'No',
                'back_body' => 'Serial ECGs matter because ischemia can be dynamic and the story may be stronger than the first tracing.',
            ],
        ],
        'pearl' => 'Never let a computer-generated "normal ECG" overrule bedside concern.',
    ],
    [
        'nav_title' => 'Biomarkers and Imaging',
        'title_html' => '<i class="fas fa-vial text-cyan-100"></i> Biomarkers and Imaging',
        'subtitle' => 'Beyond the first ECG',
        'heading_html' => '<i class="fas fa-magnifying-glass-chart"></i> Match the test to the question',
        'content_html' => 'High-sensitivity troponin is central to ACS pathways, but it must be interpreted with the story, ECG, and delta change. D-dimer belongs after structured pretest assessment, not as a random shotgun test. Imaging should answer a focused question: CXR for rapid screening, POCUS for bedside physiology, CTA for PE or dissection when indicated.',
        'extra_html' => <<<'HTML'
<div class="grid-2 mt-6">
    <div class="card">
        <h3 style="font-weight: 700; margin-bottom: 0.75rem;">Biomarkers</h3>
        <ul class="space-y-2">
            <li>hs-troponin with 0/1h or 0/2h pathways when appropriate</li>
            <li>D-dimer only after structured low/intermediate-risk PE or dissection assessment</li>
            <li>BNP may support heart failure but lacks chest pain specificity</li>
        </ul>
    </div>
    <div class="card">
        <h3 style="font-weight: 700; margin-bottom: 0.75rem;">Imaging</h3>
        <ul class="space-y-2">
            <li>CXR for pneumothorax, edema, pneumonia, mediastinal widening</li>
            <li>POCUS for effusion, RV strain, wall motion clues, gross pneumothorax physiology</li>
            <li>CTA for PE or aortic dissection when the question fits</li>
        </ul>
    </div>
</div>
HTML,
        'flashcards' => [
            [
                'tone' => 'danger',
                'front_eyebrow' => 'Recall',
                'front_title' => 'Biomarkers and Imaging',
                'front_body' => 'What makes a chest pain test “good”?',
                'back_eyebrow' => 'Pearl',
                'back_title' => 'Remember',
                'back_body' => 'Good chest pain testing is targeted. Every test should answer a specific dangerous question.',
            ],
        ],
        'pearl' => 'Good chest pain testing is targeted. Every test should answer a specific dangerous question.',
    ],
    [
        'nav_title' => 'Troponin',
        'title_html' => '<i class="fas fa-tint text-blue-100"></i> High-Sensitivity Troponin',
        'subtitle' => 'Use deltas, not isolated numbers',
        'heading_html' => '<i class="fas fa-chart-line"></i> The pattern matters more than the single value',
        'content_html' => 'High-sensitivity troponin supports rapid rule-in and rule-out pathways, but a single negative test does not safely exclude ACS in every patient. Serial timing, delta change, and the overall ischemic story remain essential. Troponin can also rise in renal failure, sepsis, PE, myocarditis, and demand ischemia.',
        'extra_html' => <<<'HTML'
<div class="grid-2 mt-6">
    <div class="card">
        <h3 style="font-weight: 700; margin-bottom: 0.75rem;">Practical Testing Strategy</h3>
        <ul class="space-y-2">
            <li>Draw at presentation</li>
            <li>Repeat at 1-3 hours depending on the assay pathway</li>
            <li>Use delta change plus symptoms and ECG, not the lab in isolation</li>
        </ul>
    </div>
    <div class="card">
        <h3 style="font-weight: 700; margin-bottom: 0.75rem;">Common Traps</h3>
        <ul class="space-y-2">
            <li>Calling all troponin rises ACS</li>
            <li>Stopping after one negative value too early</li>
            <li>Ignoring time from symptom onset</li>
        </ul>
    </div>
</div>
HTML,
        'pearl' => 'A troponin number without a time course and clinical context is not a decision by itself.',
    ],
    [
        'nav_title' => 'Risk Tools',
        'title_html' => '<i class="fas fa-calculator text-emerald-100"></i> Risk Stratification',
        'subtitle' => 'HEART, EDACS, and bedside judgment',
        'heading_html' => '<i class="fas fa-scale-balanced"></i> Decide who needs admission, observation, or safe discharge',
        'content_html' => 'For non-ischemic ECGs and non-crashing patients, structured tools support disposition. HEART and EDACS are practical when paired with serial hs-troponin and repeat ECG assessment. Scores are supports, not replacements for judgment.',
        'extra_html' => <<<'HTML'
<div class="grid-2 mt-6">
    <div class="card">
        <h3 style="font-weight: 700; margin-bottom: 0.75rem;">HEART Components</h3>
        <ul class="space-y-2">
            <li>History</li>
            <li>ECG</li>
            <li>Age</li>
            <li>Risk factors</li>
            <li>Troponin</li>
        </ul>
    </div>
    <div class="card">
        <h3 style="font-weight: 700; margin-bottom: 0.75rem;">Disposition Shape</h3>
        <ul class="space-y-2">
            <li>Low risk: often safe for discharge with documented follow-up</li>
            <li>Intermediate risk: observation and further testing</li>
            <li>High risk: admission or invasive evaluation</li>
        </ul>
    </div>
</div>
<div class="cp-interactive-block mt-6" data-cp-heart-root>
    <div class="cp-choice-grid cp-choice-grid--heart">
        <button type="button" class="cp-choice is-active" data-cp-heart="history">
            <span class="cp-choice-icon"><i class="fas fa-comments-medical"></i></span>
            <span class="cp-choice-body">
                <strong>History</strong>
                <span>How suspicious is the story?</span>
            </span>
        </button>
        <button type="button" class="cp-choice" data-cp-heart="ecg">
            <span class="cp-choice-icon"><i class="fas fa-file-waveform"></i></span>
            <span class="cp-choice-body">
                <strong>ECG</strong>
                <span>Normal, nonspecific, or ischemic?</span>
            </span>
        </button>
        <button type="button" class="cp-choice" data-cp-heart="age">
            <span class="cp-choice-icon"><i class="fas fa-user-clock"></i></span>
            <span class="cp-choice-body">
                <strong>Age</strong>
                <span>Risk rises with age bands.</span>
            </span>
        </button>
        <button type="button" class="cp-choice" data-cp-heart="risk">
            <span class="cp-choice-icon"><i class="fas fa-list-check"></i></span>
            <span class="cp-choice-body">
                <strong>Risk Factors</strong>
                <span>Atherosclerotic background still matters.</span>
            </span>
        </button>
        <button type="button" class="cp-choice" data-cp-heart="troponin">
            <span class="cp-choice-icon"><i class="fas fa-vial"></i></span>
            <span class="cp-choice-body">
                <strong>Troponin</strong>
                <span>Interpreted with timing and delta.</span>
            </span>
        </button>
    </div>
    <div class="cp-detail-panel">
        <div class="cp-detail is-visible" data-cp-heart-detail="history">
            <h3><i class="fas fa-comments-medical"></i> History</h3>
            <p>Use the story honestly. Highly suspicious ischemic pain scores higher than pain that is clearly pleuritic, positional, or musculoskeletal.</p>
        </div>
        <div class="cp-detail" data-cp-heart-detail="ecg" hidden>
            <h3><i class="fas fa-file-waveform"></i> ECG</h3>
            <p>Dynamic or clearly ischemic changes carry more weight than a normal tracing, but a normal ECG never fully overrules a dangerous story.</p>
        </div>
        <div class="cp-detail" data-cp-heart-detail="age" hidden>
            <h3><i class="fas fa-user-clock"></i> Age</h3>
            <p>Older age increases risk, but do not let younger age talk you out of a dangerous diagnosis when the symptoms and exam disagree.</p>
        </div>
        <div class="cp-detail" data-cp-heart-detail="risk" hidden>
            <h3><i class="fas fa-list-check"></i> Risk factors</h3>
            <p>Diabetes, smoking, hypertension, dyslipidemia, family history, obesity, and known CAD matter, but the tool still sits underneath bedside judgment.</p>
        </div>
        <div class="cp-detail" data-cp-heart-detail="troponin" hidden>
            <h3><i class="fas fa-vial"></i> Troponin</h3>
            <p>Interpret troponin with timing, delta, ECG, and the clinical story. The HEART score works best when serial testing is already part of the plan.</p>
        </div>
    </div>
</div>
HTML,
        'flashcards' => [
            [
                'tone' => 'success',
                'front_eyebrow' => 'HEART',
                'front_title' => 'Low-risk range',
                'front_body' => 'What HEART score range usually supports low short-term risk?',
                'back_eyebrow' => 'Answer',
                'back_title' => '0-3',
                'back_body' => 'Low-risk HEART scores can support discharge when serial testing and reassessment remain reassuring.',
            ],
        ],
        'micro_check' => [
            'tone' => 'success',
            'eyebrow' => 'Disposition scenario',
            'title' => 'Quick HEART Decision',
            'prompt' => 'A patient has low-risk chest pain, a normal ECG, negative serial troponins, and a HEART score of 2. What is the most appropriate disposition?',
            'options' => [
                'A' => 'Immediate cath lab activation',
                'B' => 'Automatic telemetry admission',
                'C' => 'Discharge with documented follow-up and return precautions',
                'D' => 'Fibrinolysis before discharge',
            ],
            'answer' => 'C',
            'explanation' => 'A low-risk HEART score with reassuring serial testing can support safe discharge when the clinician reassessment and follow-up plan are sound.',
            'success_message' => 'Correct. Structured discharge is appropriate for the genuinely low-risk patient.',
            'failure_message' => 'This scenario is designed to recognize safe low-risk discharge, not reflexive admission.',
        ],
        'pearl' => 'Scores should support the decision you would defend at the bedside, not override concerning physiology or clinical instinct.',
    ],
    [
        'nav_title' => 'ACS Pathway',
        'title_html' => '<i class="fas fa-heartbeat text-red-200"></i> ACS Pathway',
        'subtitle' => 'When chest pain becomes a coronary emergency',
        'heading_html' => '<i class="fas fa-ambulance"></i> Reperfusion and early medical therapy',
        'content_html' => 'When the ECG or serial troponin pattern points to ACS, treatment accelerates. STEMI requires immediate reperfusion planning. NSTEMI and unstable angina require risk-directed medical therapy, repeat reassessment, and early invasive planning when high-risk features are present.',
        'extra_html' => <<<'HTML'
<div class="grid-2 mt-6">
    <div class="card" style="border-left: 4px solid var(--danger);">
        <h3 style="font-weight: 700; margin-bottom: 0.75rem;">STEMI</h3>
        <ul class="space-y-2">
            <li>Primary PCI when available in the recommended window</li>
            <li>Fibrinolysis when PCI delay is excessive and no contraindication exists</li>
            <li>Dual antiplatelet therapy and anticoagulation per protocol</li>
        </ul>
    </div>
    <div class="card" style="border-left: 4px solid var(--warning);">
        <h3 style="font-weight: 700; margin-bottom: 0.75rem;">NSTEMI / UA</h3>
        <ul class="space-y-2">
            <li>Serial ECG and hs-troponin reassessment</li>
            <li>Risk-directed anti-ischemic therapy</li>
            <li>Early invasive strategy when high-risk features emerge</li>
        </ul>
    </div>
</div>
HTML,
        'pearl' => 'This course is the chest pain triage shell. For deep ACS management, the dedicated ACS course should be your longer companion.',
    ],
    [
        'nav_title' => 'Dissection',
        'title_html' => '<i class="fas fa-arrows-up-down-left-right text-slate-200"></i> Aortic Dissection',
        'subtitle' => 'The surgical chest pain emergency',
        'heading_html' => '<i class="fas fa-aortic-aneurysm"></i> Abrupt pain plus pulse findings should slow reflex anticoagulation',
        'content_html' => 'Aortic dissection classically presents with sudden severe tearing chest or back pain, blood pressure or pulse differential, and sometimes neurologic deficits. CTA is the diagnostic standard in stable patients. Beta-blockade before vasodilation remains the hemodynamic principle.',
        'extra_html' => <<<'HTML'
<div class="grid-2 mt-6">
    <div class="card">
        <h3 style="font-weight: 700; margin-bottom: 0.75rem;">Type A</h3>
        <ul class="space-y-2">
            <li>Ascending involvement</li>
            <li>Immediate cardiothoracic surgery pathway</li>
            <li>Mortality rises fast without treatment</li>
        </ul>
    </div>
    <div class="card">
        <h3 style="font-weight: 700; margin-bottom: 0.75rem;">Type B</h3>
        <ul class="space-y-2">
            <li>Descending only</li>
            <li>Medical management first unless complicated</li>
            <li>Target anti-impulse blood pressure control</li>
        </ul>
    </div>
</div>
HTML,
        'pearl' => 'A normal chest X-ray never safely closes the door on dissection when the story remains strong.',
    ],
    [
        'nav_title' => 'PE',
        'title_html' => '<i class="fas fa-lungs text-green-100"></i> Pulmonary Embolism',
        'subtitle' => 'The great masquerader',
        'heading_html' => '<i class="fas fa-route"></i> Use pretest probability before you use the scanner',
        'content_html' => 'PE often presents with dyspnea, pleuritic pain, tachycardia, and sometimes hemoptysis or syncope. The safest path is structured pretest assessment with Wells, PERC, or another validated pathway before D-dimer or CTA. Massive PE changes everything because shock or right-heart strain turns it into a reperfusion emergency.',
        'extra_html' => <<<'HTML'
<div class="grid-2 mt-6">
    <div class="card">
        <h3 style="font-weight: 700; margin-bottom: 0.75rem;">Clues</h3>
        <ul class="space-y-2">
            <li>Pleuritic pain and unexplained dyspnea</li>
            <li>Sinus tachycardia is the most common ECG clue</li>
            <li>Recent surgery, immobility, cancer, pregnancy, estrogen</li>
        </ul>
    </div>
    <div class="card">
        <h3 style="font-weight: 700; margin-bottom: 0.75rem;">Treatment Shape</h3>
        <ul class="space-y-2">
            <li>Anticoagulation when PE is likely and bleeding risk is acceptable</li>
            <li>Thrombolysis or advanced reperfusion for massive PE with shock</li>
            <li>Do not order D-dimer in clearly high-risk patients just to delay imaging</li>
        </ul>
    </div>
</div>
HTML,
        'pearl' => 'PE workups get cleaner when you decide the pretest probability before you order the first lab.',
    ],
    [
        'nav_title' => 'Tamponade and Pericarditis',
        'title_html' => '<i class="fas fa-circle-dot text-blue-100"></i> Pericardial Disease',
        'subtitle' => 'Tamponade and pericarditis',
        'heading_html' => '<i class="fas fa-compress-alt"></i> Chest pain changes when the pericardium is involved',
        'content_html' => 'Cardiac tamponade is a hemodynamic emergency marked by impaired filling, often with hypotension, JVD, muffled heart sounds, tachycardia, and pulsus paradoxus. Pericarditis is often pleuritic, positional, and associated with diffuse ST elevation and PR depression. POCUS is a fast differentiator at the bedside.',
        'extra_html' => <<<'HTML'
<div class="grid-2 mt-6">
    <div class="card" style="border-left: 4px solid var(--danger);">
        <h3 style="font-weight: 700; margin-bottom: 0.75rem;">Tamponade</h3>
        <ul class="space-y-2">
            <li>Beck triad and pulsus paradoxus</li>
            <li>Low voltage or electrical alternans may appear</li>
            <li>Pericardiocentesis is the definitive emergency move</li>
        </ul>
    </div>
    <div class="card" style="border-left: 4px solid var(--info);">
        <h3 style="font-weight: 700; margin-bottom: 0.75rem;">Pericarditis</h3>
        <ul class="space-y-2">
            <li>Pleuritic pain, often worse supine and improved leaning forward</li>
            <li>Diffuse ST elevation and PR depression</li>
            <li>Usually NSAIDs and colchicine, not emergent pericardiocentesis</li>
        </ul>
    </div>
</div>
HTML,
        'pearl' => 'Chest pain with hypotension and clear lungs should always make you think about tamponade.',
    ],
    [
        'nav_title' => 'Mimics and Safe Disposition',
        'title_html' => '<i class="fas fa-mask-face text-violet-100"></i> Mimics and Disposition',
        'subtitle' => 'Not all chest pain is cardiac, but all chest pain deserves structure',
        'heading_html' => '<i class="fas fa-door-open"></i> Close the loop safely',
        'content_html' => 'Pulmonary, gastrointestinal, musculoskeletal, and anxiety-related causes are common, but benign labels should come only after the dangerous workup is complete. Safe disposition requires documented reassessment, clear return precautions, and follow-up that matches the residual risk.',
        'extra_html' => <<<'HTML'
<div class="grid-2 mt-6">
    <div class="card">
        <h3 style="font-weight: 700; margin-bottom: 0.75rem;">Common Mimics</h3>
        <ul class="space-y-2">
            <li>Pneumonia, pleuritis, non-tension pneumothorax</li>
            <li>GERD, esophageal spasm, biliary pain</li>
            <li>Costochondritis, rib injury, zoster, panic</li>
        </ul>
    </div>
    <div class="card">
        <h3 style="font-weight: 700; margin-bottom: 0.75rem;">Safe Disposition Rules</h3>
        <ul class="space-y-2">
            <li>Repeat vitals and focused reassessment before discharge</li>
            <li>Document why the killers were ruled out or downgraded</li>
            <li>Give clear follow-up and return precautions</li>
        </ul>
    </div>
</div>
HTML,
        'pearl' => 'A good chest pain discharge is not "looks okay." It is a documented low-risk story with a defended plan.',
    ],
];

$quizData = [
    [
        'q' => 'A 55-year-old man has abrupt tearing chest pain radiating to the back with different blood pressures in each arm. What diagnosis is most likely?',
        'opts' => [
            'A' => 'Aortic dissection',
            'B' => 'Stable angina',
            'C' => 'Pulmonary embolism',
            'D' => 'Costochondritis',
        ],
        'ans' => 'A',
        'exp' => 'Abrupt tearing pain with pulse or blood pressure differential is classic for acute aortic dissection and should trigger immediate anti-impulse planning and definitive imaging.',
    ],
    [
        'q' => 'A patient has pleuritic chest pain, dyspnea, sinus tachycardia, and elevated D-dimer after structured pretest assessment. What imaging test is most appropriate next?',
        'opts' => [
            'A' => 'Repeat ECG only',
            'B' => 'Posterior ECG leads',
            'C' => 'CT pulmonary angiography',
            'D' => 'Discharge without imaging',
        ],
        'ans' => 'C',
        'exp' => 'When the pretest pathway supports pulmonary embolism and D-dimer is positive, CT pulmonary angiography is the standard next diagnostic study in a stable patient.',
    ],
    [
        'q' => 'A patient has low-risk chest pain, a normal ECG, negative serial troponins, and a HEART score of 2. What is the most appropriate disposition?',
        'opts' => [
            'A' => 'Immediate cardiac catheterization',
            'B' => 'Automatic telemetry admission',
            'C' => 'Discharge with documented follow-up and return precautions',
            'D' => 'Immediate fibrinolysis',
        ],
        'ans' => 'C',
        'exp' => 'A low HEART score with reassuring serial evaluation can support safe discharge when reassessment and follow-up are properly documented.',
    ],
    [
        'q' => 'Which finding is most concerning for cardiac tamponade?',
        'opts' => [
            'A' => 'Diffuse ST elevation alone',
            'B' => 'Elevated troponin alone',
            'C' => 'Pulsus paradoxus greater than 15 mmHg',
            'D' => 'Isolated reproducible chest wall tenderness',
        ],
        'ans' => 'C',
        'exp' => 'Pulsus paradoxus is a high-value tamponade clue and should push you toward bedside echocardiography and urgent intervention planning.',
    ],
    [
        'q' => 'A STEMI patient cannot reach a PCI-capable center within 120 minutes. What is the most appropriate initial reperfusion strategy if no contraindication exists?',
        'opts' => [
            'A' => 'Wait without reperfusion until PCI becomes available',
            'B' => 'Administer fibrinolytics promptly',
            'C' => 'Discharge with antiplatelet therapy',
            'D' => 'Avoid all reperfusion because transport is delayed',
        ],
        'ans' => 'B',
        'exp' => 'When PCI delay exceeds guideline targets and no contraindication exists, prompt fibrinolysis is the appropriate initial reperfusion strategy.',
    ],
];

$courseConfig = [
    'title' => 'Essential Chest Pain Evaluation',
    'subtitle' => 'Emergency Triage, Differential Diagnosis, and Safe Disposition',
    'author' => 'AAliMD',
    'year' => '2026',
    'theme' => 'theme-chest-pain.css',
    'estimated_minutes' => 22,
    'hero' => [
        'icon' => 'fas fa-heart-pulse',
        'section_icon' => 'fas fa-door-open',
        'headline' => 'A practical ED framework for one of the highest-stakes complaints',
        'body_html' => 'This course is designed as the broad chest pain triage shell for the emergency department. It focuses on the Big Six killers, the first 10 minutes, ECG-first workflow, structured risk stratification, and safe disposition. The goal is not just to diagnose ACS, but to keep all dangerous alternatives visible while the workup unfolds.',
        'stats' => [
            ['icon' => 'fas fa-book-open', 'title' => count($chestPainSlides) . ' Learning Slides', 'text' => 'From first ECG to final disposition'],
            ['icon' => 'fas fa-shield-heart', 'title' => 'Big Six Framework', 'text' => 'Killers, triage moves, and redirect clues'],
            ['icon' => 'fas fa-clipboard-check', 'title' => count($quizData) . ' Quiz Questions', 'text' => 'Rapid retention check before completion'],
        ],
        'callout_icon' => 'fas fa-route',
        'callout_title' => 'Core ED Theme',
        'callout_tone' => 'warning',
        'callout_body_html' => 'Chest pain evaluation is strongest when you combine ECG-first urgency with structured differential thinking and documented reassessment.',
    ],
    'objectives' => [
        [
            'title' => 'Knowledge Goals',
            'icon' => 'fas fa-lightbulb',
            'tone' => 'warning',
            'items' => [
                'Recognize the six immediately life-threatening chest pain diagnoses',
                'Interpret early ECG, troponin, and imaging decisions in context',
                'Differentiate broad chest pain triage from disease-specific ACS management',
            ],
        ],
        [
            'title' => 'Clinical Skills',
            'icon' => 'fas fa-hand-holding-medical',
            'tone' => 'success',
            'items' => [
                'Run the first 10 minutes of a chest pain evaluation more safely',
                'Use HEART and structured reassessment to support disposition',
                'Pause reflex anticoagulation or closure when an alternate killer is still plausible',
            ],
        ],
    ],
    'inline_style' => <<<'CSS'
.cp-interactive-block {
    display: grid;
    gap: 1rem;
}

.cp-choice-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(185px, 1fr));
    gap: 0.85rem;
}

.cp-choice-grid--heart {
    grid-template-columns: repeat(auto-fit, minmax(160px, 1fr));
}

.cp-choice {
    appearance: none;
    border: 1px solid rgba(190, 24, 93, 0.18);
    background: linear-gradient(145deg, rgba(255, 245, 248, 0.98), rgba(255, 234, 241, 0.96));
    border-radius: 22px;
    padding: 1rem 1.05rem;
    display: flex;
    gap: 0.9rem;
    align-items: flex-start;
    text-align: left;
    cursor: pointer;
    box-shadow: 0 14px 30px rgba(115, 17, 55, 0.08);
    transition: transform 0.2s ease, box-shadow 0.2s ease, border-color 0.2s ease, background 0.2s ease;
}

.cp-choice:hover,
.cp-choice:focus-visible {
    transform: translateY(-2px);
    border-color: rgba(190, 24, 93, 0.4);
    box-shadow: 0 18px 36px rgba(115, 17, 55, 0.14);
    outline: none;
}

.cp-choice.is-active {
    border-color: rgba(190, 24, 93, 0.44);
    background:
        linear-gradient(145deg, rgba(225, 29, 72, 0.1), rgba(59, 130, 246, 0.08)),
        linear-gradient(145deg, rgba(255, 245, 248, 0.98), rgba(255, 234, 241, 0.96));
}

.cp-choice-icon {
    width: 2.6rem;
    height: 2.6rem;
    flex-shrink: 0;
    border-radius: 16px;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    color: #fff;
    background: linear-gradient(135deg, #e11d48, #2563eb);
    box-shadow: 0 12px 24px rgba(103, 20, 68, 0.22);
}

.cp-choice-body {
    display: grid;
    gap: 0.25rem;
}

.cp-choice-body strong {
    font-size: 1rem;
    color: #541028;
}

.cp-choice-body span {
    color: #7c4255;
    line-height: 1.45;
    font-size: 0.93rem;
}

.cp-detail-panel {
    border-radius: 26px;
    padding: 1.15rem 1.3rem;
    background: linear-gradient(160deg, rgba(79, 12, 47, 0.98), rgba(25, 57, 126, 0.96));
    color: #fdf2f8;
    box-shadow: 0 22px 45px rgba(46, 17, 60, 0.24);
}

.cp-detail {
    display: none;
}

.cp-detail.is-visible {
    display: block;
}

.cp-detail h3 {
    display: flex;
    align-items: center;
    gap: 0.55rem;
    margin: 0 0 0.85rem;
    font-size: 1.05rem;
    font-weight: 700;
    color: #fff;
}

.cp-detail p,
.cp-detail li {
    color: rgba(251, 240, 248, 0.95);
}

body:is(html[data-theme="dark"], html.dark-mode, body.dark-mode, .dark-mode) .cp-choice {
    border-color: rgba(244, 114, 182, 0.18);
    background: linear-gradient(145deg, rgba(46, 14, 31, 0.98), rgba(19, 33, 67, 0.96));
    box-shadow: 0 18px 36px rgba(0, 0, 0, 0.28);
}

body:is(html[data-theme="dark"], html.dark-mode, body.dark-mode, .dark-mode) .cp-choice.is-active {
    background:
        linear-gradient(145deg, rgba(225, 29, 72, 0.18), rgba(37, 99, 235, 0.14)),
        linear-gradient(145deg, rgba(46, 14, 31, 0.98), rgba(19, 33, 67, 0.96));
    border-color: rgba(244, 114, 182, 0.34);
}

body:is(html[data-theme="dark"], html.dark-mode, body.dark-mode, .dark-mode) .cp-choice-body strong,
body:is(html[data-theme="dark"], html.dark-mode, body.dark-mode, .dark-mode) .cp-choice-body span {
    color: #fdf2f8;
}

body:is(html[data-theme="dark"], html.dark-mode, body.dark-mode, .dark-mode) .cp-detail-panel {
    background: linear-gradient(160deg, rgba(27, 9, 18, 0.98), rgba(19, 33, 79, 0.97));
}
CSS,
    'slides' => $chestPainSlides,
    'inline_script' => <<<'JS'
(() => {
    const initChoiceBlock = (rootSelector, choiceAttr, detailAttr) => {
        document.querySelectorAll(rootSelector).forEach((root) => {
            const choices = Array.from(root.querySelectorAll(`[${choiceAttr}]`));
            const details = Array.from(root.querySelectorAll(`[${detailAttr}]`));
            if (!choices.length || !details.length) {
                return;
            }

            const show = (key) => {
                choices.forEach((choice) => {
                    const isActive = choice.getAttribute(choiceAttr) === key;
                    choice.classList.toggle('is-active', isActive);
                    choice.setAttribute('aria-pressed', isActive ? 'true' : 'false');
                });

                details.forEach((detail) => {
                    const isVisible = detail.getAttribute(detailAttr) === key;
                    detail.classList.toggle('is-visible', isVisible);
                    detail.hidden = !isVisible;
                });
            };

            choices.forEach((choice) => {
                choice.addEventListener('click', () => show(choice.getAttribute(choiceAttr)));
            });

            const initialChoice = choices.find((choice) => choice.classList.contains('is-active')) || choices[0];
            show(initialChoice.getAttribute(choiceAttr));
        });
    };

    const initChestPainInteractions = () => {
        initChoiceBlock('[data-cp-killers-root]', 'data-cp-killer', 'data-cp-killer-detail');
        initChoiceBlock('[data-cp-heart-root]', 'data-cp-heart', 'data-cp-heart-detail');
    };

    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', initChestPainInteractions, { once: true });
    } else {
        initChestPainInteractions();
    }
})();
JS,
    'summary' => [
        'core_points' => [
            'Start every chest pain evaluation by holding the Big Six in view',
            'The first ECG should happen within 10 minutes and may need repetition',
            'Troponin, D-dimer, CXR, POCUS, and CTA should answer specific questions',
            'Disposition is safest when tied to structured risk assessment and reassessment',
        ],
        'pearl_points' => [
            'Do not let a single normal ECG or troponin end a dangerous story too early',
            'Document why the killers were downgraded before you discharge a patient',
            'Chest pain triage is broader than ACS and should stay broad until the data narrow it',
            'When dissection or tamponade is plausible, the workup changes immediately',
        ],
        'callout_html' => 'Use the five-question quiz to lock in the Big Six, ECG-first workflow, and safe low-risk discharge logic.',
    ],
    'quiz' => $quizData,
    'references' => [
        [
            'title' => 'Primary Guidelines',
            'icon' => 'fas fa-file-medical',
            'tone' => 'primary',
            'items' => [
                [
                    'text' => '2021 AHA/ACC/ASE/CHEST/SAEM/SCCT/SCMR Guideline for Evaluation and Diagnosis of Chest Pain',
                    'url' => 'https://pubmed.ncbi.nlm.nih.gov/34709879/',
                ],
                [
                    'text' => '2025 ACC/AHA/ACEP/NAEMSP/SCAI Guideline for the Management of Patients With Acute Coronary Syndromes',
                    'url' => 'https://pubmed.ncbi.nlm.nih.gov/40014670/',
                ],
                [
                    'text' => 'ESC 0/1-hour high-sensitivity troponin algorithms for NSTE-ACS pathways',
                    'url' => 'https://pubmed.ncbi.nlm.nih.gov/37622654/',
                ]
            ],
        ],
        [
            'title' => 'Risk Tools & Alternate Killers',
            'icon' => 'fas fa-stethoscope',
            'tone' => 'warning',
            'items' => [
                [
                    'text' => 'HEART score for ED chest pain risk stratification',
                    'url' => 'https://pubmed.ncbi.nlm.nih.gov/23465250/',
                ],
                [
                    'text' => 'Keep PE, aortic dissection, tamponade, pneumothorax, and esophageal catastrophe on the differential',
                    'url' => 'https://pubmed.ncbi.nlm.nih.gov/34709879/',
                ]
            ],
        ],
    ],
    'completion_cards' => [
        [
            'icon' => 'fas fa-brain',
            'title' => 'Knowledge Acquired',
            'text' => 'You reinforced the high-stakes differential and testing framework for ED chest pain.',
        ],
        [
            'icon' => 'fas fa-user-md',
            'title' => 'Clinical Skills',
            'text' => 'You improved ECG-first triage, broad killer recognition, and structured risk-based disposition.',
        ],
        [
            'icon' => 'fas fa-award',
            'title' => 'Operational Readiness',
            'text' => 'You now have a cleaner first-pass algorithm for chest pain that works under time pressure.',
        ],
    ],
    'completion_message' => 'You have successfully completed the Chest Pain Evaluation course.',
];

require_once __DIR__ . '/../../includes/course_shell_renderer.php';
