<?php
/** @note PHP 8.4+ runtime target (EduBasic modernization) */
$acsSlides = [
    [
        'nav_title' => 'Why ACS Matters',
        'title_html' => '<i class="fas fa-exclamation-triangle text-amber-500"></i> Why ACS Matters',
        'subtitle' => 'High-Stakes Early Minutes',
        'heading_html' => '<i class="fas fa-clipboard-list"></i> ED Priorities',
        'content_html' => 'Acute coronary syndrome (ACS) encompasses the spectrum of unstable angina, NSTEMI, and STEMI. The emergency clinician must rapidly identify myocardial ischemia, relieve pain, and stabilize the patient. Missed ACS is highly dangerous because arrhythmia, cardiogenic shock, and mechanical complications can occur early and unexpectedly.',
        'pearl' => 'Think in parallel: obtain the ECG, secure access, assess hemodynamics, and start risk-directed therapy while taking the history.',
    ],
    [
        'nav_title' => 'Pathophysiology',
        'title_html' => '<i class="fas fa-microscope text-blue-500"></i> Pathophysiology',
        'subtitle' => 'Plaque Rupture to Infarction',
        'heading_html' => '<i class="fas fa-project-diagram"></i> Mechanism of Injury',
        'content_html' => 'Most ACS events begin with rupture or erosion of an atherosclerotic plaque. Platelet activation and thrombus formation narrow or occlude a coronary artery. Persistent occlusion causes myocardial necrosis, reflected by a biomarker rise and dynamic ECG changes. The extent and duration of ischemia drive prognosis.',
        'pearl' => 'A normal initial troponin does not exclude early ACS. Serial testing and clinical judgment are paramount as biomarkers take time to rise.',
    ],
    [
        'nav_title' => 'UA, NSTEMI, STEMI',
        'title_html' => '<i class="fas fa-layer-group text-purple-500"></i> ACS Spectrum',
        'subtitle' => 'UA, NSTEMI, and STEMI',
        'heading_html' => '<i class="fas fa-filter"></i> Classifying the Syndrome',
        'content_html' => 'The ACS spectrum operates as a continuum. <strong>Unstable angina</strong> features ischemic symptoms without biomarker elevation. <strong>NSTEMI</strong> has ischemic symptoms with troponin elevation. <strong>STEMI</strong> shows occlusion patterns demanding immediate reperfusion. The classification dictates the urgency of cardiology activation.',
        'extra_html' => <<<'HTML'
<div class="acx-lab mt-6" data-acx-spectrum-root>
    <div class="acx-lab__intro">
        <span class="acx-lab__eyebrow">Restore the syndrome-classification drill</span>
        <h3>Pick the ACS bucket and see the urgency lane</h3>
        <p>The classification is not academic. It tells the team how fast the reperfusion or invasive plan must move.</p>
    </div>
    <div class="acx-chip-grid">
        <button type="button" class="acx-chip is-active" data-key="ua">
            <span class="acx-chip__title">Unstable angina</span>
            <span class="acx-chip__meta">Ischemia without biomarker rise</span>
        </button>
        <button type="button" class="acx-chip" data-key="nstemi">
            <span class="acx-chip__title">NSTEMI</span>
            <span class="acx-chip__meta">Ischemia plus troponin rise</span>
        </button>
        <button type="button" class="acx-chip" data-key="stemi">
            <span class="acx-chip__title">STEMI</span>
            <span class="acx-chip__meta">Immediate reperfusion problem</span>
        </button>
        <button type="button" class="acx-chip" data-key="equivalent">
            <span class="acx-chip__title">STEMI equivalent</span>
            <span class="acx-chip__meta">Occlusion hiding on the ECG</span>
        </button>
    </div>
    <div class="acx-panel">
        <div class="acx-panel__eyebrow" data-role="eyebrow">ACS spectrum</div>
        <h3 data-role="title">Unstable angina</h3>
        <p data-role="body">Ischemic symptoms without biomarker rise still matter because plaque instability is present even before myocardial necrosis is measurable.</p>
        <div class="acx-panel__grid">
            <div class="acx-panel__fact">
                <span data-role="signal_label">What matters</span>
                <p data-role="signal">The patient can still deteriorate or declare evolving infarction on serial ECGs or troponins.</p>
            </div>
            <div class="acx-panel__fact">
                <span data-role="move_label">Best next move</span>
                <p data-role="move">Monitor, repeat ECGs and biomarkers, and keep the invasive-risk conversation open if symptoms or ECG change.</p>
            </div>
        </div>
    </div>
</div>
HTML,
        'pearl' => 'A patient can appear clinically stable while harboring a time-critical occlusion. The ECG pattern drives urgency, not just patient appearance.',
    ],
    [
        'nav_title' => 'High-Risk History',
        'title_html' => '<i class="fas fa-comments-medical text-green-500"></i> History',
        'subtitle' => 'Symptoms That Raise Suspicion',
        'heading_html' => '<i class="fas fa-radiation"></i> High-Risk Features',
        'content_html' => 'Classic ischemic pain is central heaviness radiating to the arm, jaw, or back, often with diaphoresis or dyspnea. Worrisome features include pain at rest, a crescendo pattern, and early exertional symptoms. Always ask about prior coronary disease, recent bleeding, and stroke history before considering antithrombotics.',
        'pearl' => '"Atypical" does not mean "low risk." Older adults, women, and diabetic patients often present with dyspnea, fatigue, or syncope.',
    ],
    [
        'nav_title' => 'Physical Exam',
        'title_html' => '<i class="fas fa-stethoscope text-indigo-500"></i> Physical Examination',
        'subtitle' => 'Look Beyond the Chest Pain',
        'heading_html' => '<i class="fas fa-search"></i> Exam Goals',
        'content_html' => 'Assess airway, breathing, circulation, percussion, and mental status. Hypotension, cool extremities, pulmonary edema, or altered mental status suggest shock. New murmurs raise concern for catastrophic mechanical complications. Always check for unequal blood pressures (suggestive of aortic dissection).',
        'pearl' => 'Before initiating antiplatelets or anticoagulants, definitively rule out aortic dissection or major hemorrhage.',
    ],
    [
        'nav_title' => 'ECG Timing',
        'title_html' => '<i class="fas fa-file-waveform text-red-500"></i> ECG Timing',
        'subtitle' => 'The First Test',
        'heading_html' => '<i class="fas fa-stopwatch"></i> ECG Within 10 Minutes',
        'content_html' => 'A 12-lead ECG is mandatory within 10 minutes of arrival. Repeat ECGs if symptoms persist or evolve. Dynamic ST changes, new T-wave inversions, hyperacute T waves, or ST-elevation in contiguous leads act as immediate triggers for reperfusion protocols, preceding any lab results.',
        'extra_html' => '<div class="card mt-6" style="border-left: 4px solid var(--primary);"><h3 style="font-weight:700; margin-bottom:1rem;"><i class="fas fa-table text-primary"></i> Territory Table</h3><div class="overflow-x-auto"><table class="w-full text-left border-collapse"><thead><tr class="bg-gray-50 dark:bg-gray-800"><th class="p-3 border-b">Leads</th><th class="p-3 border-b">Likely Territory</th><th class="p-3 border-b">Important Action</th></tr></thead><tbody><tr><td class="p-3 border-b border-gray-200 dark:border-gray-700 font-semibold">II, III, aVF</td><td class="p-3 border-b border-gray-200 dark:border-gray-700">Inferior wall</td><td class="p-3 border-b border-gray-200 dark:border-gray-700">Obtain right-sided leads</td></tr><tr><td class="p-3 border-b border-gray-200 dark:border-gray-700 font-semibold">V1-V4</td><td class="p-3 border-b border-gray-200 dark:border-gray-700">Anterior/septal</td><td class="p-3 border-b border-gray-200 dark:border-gray-700">Watch for shock</td></tr><tr><td class="p-3 font-semibold">I, aVL, V5-V6</td><td class="p-3">Lateral wall</td><td class="p-3">Check reciprocal inferior</td></tr></tbody></table></div></div>',
        'flashcards' => [
            [
                'tone' => 'danger',
                'front_eyebrow' => 'Timing',
                'front_title' => 'When should the first ECG happen?',
                'front_body' => 'Recall the ED timing target before you flip.',
                'back_eyebrow' => 'Answer',
                'back_title' => 'Within 10 minutes of arrival',
                'back_body' => 'The ECG is the first decisive test in suspected ACS and should not wait for labs.',
            ],
            [
                'tone' => 'info',
                'front_eyebrow' => 'Reassessment',
                'front_title' => 'One normal ECG enough?',
                'front_body' => 'What should you do if pain persists or the story still sounds ischemic?',
                'back_eyebrow' => 'Answer',
                'back_title' => 'Repeat the ECG',
                'back_body' => 'Dynamic ischemia can evolve. A single normal tracing does not end the evaluation.',
            ],
            [
                'tone' => 'warning',
                'front_eyebrow' => 'Pattern',
                'front_title' => 'Posterior MI clue',
                'front_body' => 'Which precordial pattern should make you think posterior infarction?',
                'back_eyebrow' => 'Answer',
                'back_title' => 'ST depression with tall R waves in V1-V3',
                'back_body' => 'This is a classic STEMI-equivalent pattern and should trigger escalation.',
            ],
        ],
        'pearl' => 'One normal ECG is not enough. Repeat the tracing if symptoms persist, especially during active pain.',
    ],
    [
        'nav_title' => 'STEMI Equivalents',
        'title_html' => '<i class="fas fa-mask text-gray-600"></i> STEMI Equivalents',
        'subtitle' => 'When Occlusion Hides',
        'heading_html' => '<i class="fas fa-eye"></i> Patterns Not to Miss',
        'content_html' => 'Not every critical occlusion manifests as obvious ST-elevation. <strong>Posterior MI</strong> shows horizontal ST depression with tall R waves in V1-V3. Left main ischemia produces diffuse ST depression with <strong>aVR elevation</strong>. De Winter T waves and new LBBB with concordant ischemic changes require immediate cath lab activation.',
        'pearl' => 'When the story screams ischemia but the ECG looks "strange," escalate early rather than waiting for classic ST-elevation.',
    ],
    [
        'nav_title' => 'Troponin',
        'title_html' => '<i class="fas fa-vial text-teal-500"></i> Troponin',
        'subtitle' => 'Biomarker Interpretation',
        'heading_html' => '<i class="fas fa-chart-line"></i> Use 0/1h or 0/2h Rapid Algorithms',
        'content_html' => '<strong>Class I Recommendation:</strong> High-sensitivity troponin (hs-cTn) allows for the 0/1h or 0/2h rapid rule-in/rule-out algorithms. Interpretation relies heavily on the clinical context and the delta change over time rather than an isolated peak. Other states like CKD, heart failure, sepsis, and PE can also elevate troponins.',
        'pearl' => 'An abnormal troponin plus non-ischemic symptoms does not automatically mean ACS. Match the biomarker to the story.',
    ],
    [
        'nav_title' => 'Risk Stratification',
        'title_html' => '<i class="fas fa-scale-balanced text-orange-500"></i> Risk Stratification',
        'subtitle' => 'Who Needs Aggressive Pathways',
        'heading_html' => '<i class="fas fa-clipboard-check"></i> Clinical Criteria',
        'content_html' => 'Risk stratification tools support decisions but do not replace clinical acumen. Patients exhibiting recurrent pain, dynamic ECG changes, hs-cTn elevation, heart failure, or hypotension are directed to rapid invasive evaluation and intensive monitoring.',
        'extra_html' => <<<'HTML'
<div class="grid-2 mt-6"><div class="card" style="border-top: 4px solid var(--danger);"><h3 style="font-weight:700; margin-bottom:0.75rem;"><i class="fas fa-exclamation-circle text-danger"></i> High-Risk Criteria</h3><ul class="space-y-2"><li><i class="fas fa-check text-success"></i> Ongoing ischemic pain</li><li><i class="fas fa-check text-success"></i> Dynamic ST-T changes</li><li><i class="fas fa-check text-success"></i> Troponin elevation</li><li><i class="fas fa-check text-success"></i> Hemodynamic instability</li></ul></div><div class="card" style="border-top: 4px solid var(--info);"><h3 style="font-weight:700; margin-bottom:0.75rem;"><i class="fas fa-route text-info"></i> Disposition Table</h3><ul class="space-y-2"><li><strong>STEMI:</strong> Immediate reperfusion</li><li><strong>NSTEMI (High):</strong> CCU + Cardiology</li><li><strong>Intermediate:</strong> Serial testing</li><li><strong>Low-risk:</strong> Observation / Discharge</li></ul></div></div>
<div class="acx-lab mt-6" data-acx-path-root>
    <div class="acx-lab__intro">
        <span class="acx-lab__eyebrow">Restore the risk-to-pathway drill</span>
        <h3>Choose the presentation and see the safest next lane</h3>
        <p>This is where bedside judgment beats autopilot: not every ACS patient needs the same speed, but some need faster escalation than they look.</p>
    </div>
    <div class="acx-chip-grid">
        <button type="button" class="acx-chip is-active" data-key="stemi">
            <span class="acx-chip__title">Diagnostic STEMI</span>
            <span class="acx-chip__meta">Immediate reperfusion</span>
        </button>
        <button type="button" class="acx-chip" data-key="highnstemi">
            <span class="acx-chip__title">High-risk NSTEMI</span>
            <span class="acx-chip__meta">Dynamic pain, troponin, instability</span>
        </button>
        <button type="button" class="acx-chip" data-key="lowrisk">
            <span class="acx-chip__title">Intermediate / lower risk</span>
            <span class="acx-chip__meta">Needs serial testing, not dismissal</span>
        </button>
        <button type="button" class="acx-chip" data-key="mimic">
            <span class="acx-chip__title">Dangerous mimic concern</span>
            <span class="acx-chip__meta">Dissection, PE, other killers</span>
        </button>
    </div>
    <div class="acx-panel">
        <div class="acx-panel__eyebrow" data-role="eyebrow">Risk to pathway</div>
        <h3 data-role="title">Diagnostic STEMI</h3>
        <p data-role="body">This patient belongs in the immediate reperfusion lane, with precise time stamps and cath-lab level urgency.</p>
        <div class="acx-panel__grid">
            <div class="acx-panel__fact">
                <span data-role="signal_label">What matters</span>
                <p data-role="signal">Every process delay is myocardium lost.</p>
            </div>
            <div class="acx-panel__fact">
                <span data-role="move_label">Best next move</span>
                <p data-role="move">Activate PCI now and continue supportive care, ECG confirmation, and transfer logistics in parallel.</p>
            </div>
        </div>
    </div>
</div>
HTML,
        'pearl' => 'Use scores to support a plan, not to replace bedside judgment. A sick patient with a borderline score is still sick.',
    ],
    [
        'nav_title' => 'Immediate Actions',
        'title_html' => '<i class="fas fa-bolt text-yellow-500"></i> Immediate Actions',
        'subtitle' => 'The ED Algorithm',
        'heading_html' => '<i class="fas fa-hourglass-half"></i> First-Hour Workflow',
        'content_html' => 'Place the patient on a monitor, obtain IV access, and treat pain. Give oxygen <em>only</em> if hypoxemic (SpO2 below 90%). Notify cardiology immediately for concerning ECGs. Draw necessary labs such as hs-cTn, CBC, and basic metabolic panel, and prioritize parallel processes to save myocardium.',
        'flashcards' => [
            [
                'tone' => 'info',
                'front_eyebrow' => 'First hour',
                'front_title' => 'What happens in parallel?',
                'front_body' => 'Name the first-hour bundle before you flip.',
                'back_eyebrow' => 'Answer',
                'back_title' => 'Monitor, IV access, ECG, labs, and consultant notification',
                'back_body' => 'Early ACS care works best when team tasks happen simultaneously rather than in sequence.',
            ],
            [
                'tone' => 'warning',
                'front_eyebrow' => 'Oxygen',
                'front_title' => 'Who gets oxygen immediately?',
                'front_body' => 'This is easy to overuse under stress.',
                'back_eyebrow' => 'Answer',
                'back_title' => 'Only the hypoxemic patient',
                'back_body' => 'Routine oxygen is not needed when saturation is adequate.',
            ],
            [
                'tone' => 'success',
                'front_eyebrow' => 'Operations',
                'front_title' => 'How do delays happen?',
                'front_body' => 'Think operationally, not only medically.',
                'back_eyebrow' => 'Answer',
                'back_title' => 'At transitions and unclear task ownership',
                'back_body' => 'Clear delegation for ECG, meds, labs, and cardiology contact prevents avoidable delay.',
            ],
        ],
        'pearl' => 'Delays occur at transitions. Clearly delegate tasks: ECG, meds, labs, and immediate consultant notification.',
    ],
    [
        'nav_title' => 'Antiplatelet Therapy',
        'title_html' => '<i class="fas fa-pills text-pink-500"></i> Antiplatelet Therapy',
        'subtitle' => 'Guideline Driven Management',
        'heading_html' => '<i class="fas fa-calendar-check"></i> Shift from Routine Pretreatment',
        'content_html' => '<strong>Key Updates (2025 ACC/AHA/ACEP Guideline):</strong> Aspirin is given immediately. Routine pretreatment with a P2Y12 inhibitor in NSTE-ACS patients whose coronary anatomy is unknown is <strong>no longer recommended</strong> (Class III harm) to avoid bleeding risks and potential need for CABG. For PCI, ticagrelor or prasugrel are preferred over clopidogrel in appropriate patients.',
        'micro_check' => [
            'tone' => 'warning',
            'eyebrow' => 'Guideline scenario',
            'title' => 'Quick P2Y12 Decision',
            'prompt' => 'A patient has likely NSTEMI, but coronary anatomy is still unknown. Which antiplatelet plan fits the updated guideline?',
            'options' => [
                'A' => 'Give aspirin now and avoid routine P2Y12 pretreatment until anatomy and plan are clearer',
                'B' => 'Load a P2Y12 inhibitor immediately in every case',
                'C' => 'Withhold all antiplatelet therapy until discharge',
                'D' => 'Give fibrinolysis instead of antiplatelet therapy',
            ],
            'answer' => 'A',
            'explanation' => 'Aspirin is still given early, but routine P2Y12 pretreatment in NSTE-ACS before anatomy is known is no longer recommended because it may increase bleeding and complicate CABG planning.',
            'success_message' => 'Correct. Aspirin remains early therapy, but routine P2Y12 pretreatment is not automatic when anatomy is unknown.',
            'failure_message' => 'The current guideline moved away from routine blind pretreatment with P2Y12 inhibitors in NSTE-ACS.',
        ],
        'pearl' => 'Give aspirin early, but pause before loading P2Y12 inhibitors in NSTEMI/UA until the anatomy and plan are clarified.',
    ],
    [
        'nav_title' => 'Anticoagulation',
        'title_html' => '<i class="fas fa-syringe text-purple-600"></i> Anticoagulation',
        'subtitle' => 'Choosing the Agent',
        'heading_html' => '<i class="fas fa-balance-scale-right"></i> Match Drug to Strategy',
        'content_html' => 'Heparin, enoxaparin, or bivalirudin selection depends on ACS subtype, renal function, and institutional protocol. It typically accompanies NSTEMI and STEMI prior to PCI. Always evaluate for bleeding risks, recent stroke, and thrombocytopenia before committing.',
        'pearl' => 'If the diagnosis is uncertain, hesitate before layering full-dose systemic anticoagulation onto undifferentiated chest pain.',
    ],
    [
        'nav_title' => 'Anti-Ischemic Therapy',
        'title_html' => '<i class="fas fa-lungs-virus text-cyan-500"></i> Anti-Ischemic Therapy',
        'subtitle' => 'Pain, Demand, and Perfusion',
        'heading_html' => '<i class="fas fa-bed-pulse"></i> Supportive Medical Management',
        'content_html' => 'Nitroglycerin eases pain and reduces preload, but is contraindicated in right ventricular infarction, severe hypotension, or recent phosphodiesterase inhibitor use. Beta-blockers reduce myocardial oxygen demand but must be withheld in acute heart failure or bradycardia.',
        'pearl' => 'Do not reflexively administer morphine. Analgesia hides symptoms. Continually evaluate hemodynamic response to any intervention.',
    ],
    [
        'nav_title' => 'Reperfusion',
        'title_html' => '<i class="fas fa-heart-pulse text-red-600"></i> Reperfusion',
        'subtitle' => 'Advances in PCI',
        'heading_html' => '<i class="fas fa-satellite-dish"></i> Radial Approach & Imaging',
        'content_html' => '<strong>2025 Guideline Updates:</strong> The radial artery approach is a Class I recommendation for PCI due to significantly lower bleeding complications. Intravascular imaging such as IVUS or OCT is strongly recommended to guide PCI. Primary PCI remains the gold standard for STEMI when achievable within recommended timeframes.',
        'extra_html' => '<div class="highlight-box success mt-6"><h4 style="font-weight:700; margin-bottom:0.5rem;"><i class="fas fa-truck-medical text-success"></i> Reperfusion Pathway</h4><p style="margin:0;">Diagnostic STEMI leads to the immediate PCI pathway. If PCI is delayed beyond acceptable targets and no contraindications exist, proceed with fibrinolysis followed by immediate transfer for rescue or routine post-lysis PCI.</p></div>',
        'pearl' => 'Document precise time stamps: symptom onset, first medical contact, diagnostic ECG, and cath lab activation.',
    ],
    [
        'nav_title' => 'Cardiogenic Shock',
        'title_html' => '<i class="fas fa-battery-quarter text-red-500"></i> Cardiogenic Shock',
        'subtitle' => 'The Unstable ACS Patient',
        'heading_html' => '<i class="fas fa-gears"></i> Mechanical Support Evolves',
        'content_html' => 'Shock in ACS is a multidisciplinary emergency with high mortality. Per 2025 guidelines, routine use of intra-aortic balloon pumps is not recommended. Individualized mechanical circulatory support with tailored vasopressors or inotropes is preferred based on hemodynamics and institutional capability.',
        'pearl' => 'A patient in shock needs continuous reassessment. Intervene aggressively and consult advanced heart failure teams immediately.',
    ],
    [
        'nav_title' => 'Mechanical Complications',
        'title_html' => '<i class="fas fa-heart-crack text-orange-600"></i> Mechanical Complications',
        'subtitle' => 'When the Story Changes Fast',
        'heading_html' => '<i class="fas fa-x-ray"></i> Post-MI Catastrophes',
        'content_html' => 'Rare but deadly: papillary muscle rupture causing flash pulmonary edema and severe MR, ventricular septal rupture causing a new harsh murmur and biventricular failure, and free wall rupture causing tamponade or PEA. Immediate bedside echocardiography and emergent cardiothoracic surgery consultation are required.',
        'pearl' => 'A new murmur accompanied by sudden shock in an ACS patient is a mechanical complication until proven otherwise.',
    ],
    [
        'nav_title' => 'RV and Posterior MI',
        'title_html' => '<i class="fas fa-map-location-dot text-indigo-400"></i> Right Ventricular & Posterior MI',
        'subtitle' => 'Regional Syndromes',
        'heading_html' => '<i class="fas fa-compress-arrows-alt"></i> Tailor the Physiology',
        'content_html' => 'Inferior MIs often extend to the right ventricle, making them preload dependent and unsafe for routine nitrate use. Posterior MIs hide behind anterior ST depression and require posterior leads. Both require tailored hemodynamic management distinct from standard anterior STEMIs.',
        'pearl' => 'If a patient with an inferior STEMI becomes abruptly hypotensive after nitroglycerin, suspect RV involvement immediately.',
    ],
    [
        'nav_title' => 'Special Populations',
        'title_html' => '<i class="fas fa-users text-pink-400"></i> Special Populations',
        'subtitle' => 'Presentations That Are Easy to Miss',
        'heading_html' => '<i class="fas fa-user-shield"></i> Women, Elders, CKD, and Drugs',
        'content_html' => 'Women, older adults, and diabetic patients often present atypically or later in their course. Chronic kidney disease complicates hs-cTn interpretation. Cocaine-associated ischemia requires aggressive blood pressure and heart rate control with benzodiazepines while avoiding unopposed alpha stimulation.',
        'pearl' => 'Beware of cognitive bias. Risk stratify based on objective data and nuanced histories rather than a textbook classic presentation.',
    ],
    [
        'nav_title' => 'Mimics and Pitfalls',
        'title_html' => '<i class="fas fa-skull text-gray-500"></i> Mimics and Pitfalls',
        'subtitle' => 'What Not to Miss',
        'heading_html' => '<i class="fas fa-biohazard"></i> Dangerous Alternatives',
        'content_html' => 'Aortic dissection, pulmonary embolism, pericarditis, tension pneumothorax, and esophageal rupture share symptoms with ACS. Erroneously administering powerful antiplatelets or anticoagulants to an aortic dissection patient can be instantly fatal.',
        'pearl' => 'When the story and the data do not perfectly align, deliberately pause and reopen your differential diagnosis.',
    ],
    [
        'nav_title' => 'Disposition',
        'title_html' => '<i class="fas fa-door-open text-blue-400"></i> Disposition & Secondary Prevention',
        'subtitle' => 'Closing the Loop',
        'heading_html' => '<i class="fas fa-hand-holding-heart"></i> Comprehensive Care Planning',
        'content_html' => 'Definite ACS requires telemetry, intensive monitoring, and cardiology involvement. At discharge, secondary prevention begins: smoking cessation, intensive lipid lowering, cardiac rehabilitation, and strict adherence to DAPT or other long-term plans.',
        'pearl' => 'Treatment extends beyond the ED. Communicating the secondary prevention plan clearly reduces recurrent events.',
    ],
];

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
        'exp' => 'Patients with RV infarction are preload dependent and can deteriorate after nitrates, especially if hypotensive.',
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
        'exp' => 'Routine pretreatment with P2Y12 inhibitors in NSTE-ACS when coronary anatomy is unknown is now Class III harm because it may increase bleeding risk and complicate CABG planning. Aspirin is still given immediately.',
    ],
];

$courseConfig = [
    'title' => 'Acute Coronary Syndrome',
    'subtitle' => 'Diagnosis, Risk Stratification, and Early ED Management',
    'author' => 'AAliMD',
    'year' => '2026',
    'theme' => 'theme-standard.css',
    'estimated_minutes' => 24,
    'inline_style' => <<<'CSS'
.acx-lab {
    display: grid;
    gap: 1rem;
}

.acx-lab__intro {
    padding: 1rem 1.1rem;
    border-radius: 1.15rem;
    border: 1px solid rgba(239, 68, 68, 0.16);
    background: linear-gradient(135deg, rgba(251, 191, 36, 0.08), rgba(239, 68, 68, 0.08));
}

.acx-lab__eyebrow,
.acx-panel__eyebrow {
    display: inline-flex;
    font-size: 0.72rem;
    font-weight: 800;
    letter-spacing: 0.14em;
    text-transform: uppercase;
    color: var(--warning-dark);
    margin-bottom: 0.5rem;
}

.acx-lab__intro h3,
.acx-panel h3 {
    margin: 0 0 0.45rem;
    font-size: 1.08rem;
    font-weight: 800;
    color: var(--text-main);
}

.acx-lab__intro p,
.acx-panel p {
    margin: 0;
    color: var(--text-muted);
    line-height: 1.6;
}

.acx-chip-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(170px, 1fr));
    gap: 0.85rem;
}

.acx-chip {
    appearance: none;
    border: 1px solid rgba(245, 158, 11, 0.18);
    border-radius: 1.05rem;
    padding: 0.95rem 1rem;
    text-align: left;
    cursor: pointer;
    color: var(--text-main);
    background: linear-gradient(180deg, rgba(255, 255, 255, 0.96), rgba(255, 251, 235, 0.96));
    box-shadow: 0 18px 34px rgba(15, 23, 42, 0.06);
    transition: transform 160ms ease, box-shadow 160ms ease, border-color 160ms ease, background 160ms ease;
}

.acx-chip:hover,
.acx-chip:focus-visible {
    transform: translateY(-1px);
    border-color: rgba(239, 68, 68, 0.42);
    box-shadow: 0 20px 36px rgba(239, 68, 68, 0.14);
    outline: none;
}

.acx-chip.is-active {
    border-color: rgba(239, 68, 68, 0.72);
    background: linear-gradient(180deg, rgba(254, 243, 199, 0.92), rgba(254, 226, 226, 0.92));
}

.acx-chip__title {
    display: block;
    font-size: 0.98rem;
    font-weight: 800;
    margin-bottom: 0.35rem;
}

.acx-chip__meta {
    display: block;
    font-size: 0.83rem;
    color: var(--text-muted);
}

.acx-panel {
    border-radius: 1.15rem;
    border: 1px solid rgba(148, 163, 184, 0.18);
    background: linear-gradient(160deg, rgba(255, 255, 255, 0.96), rgba(255, 247, 237, 0.96));
    padding: 1.1rem 1.15rem;
}

.acx-panel__grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
    gap: 0.8rem;
    margin-top: 1rem;
}

.acx-panel__fact {
    padding: 0.9rem 0.95rem;
    border-radius: 0.95rem;
    background: rgba(255, 255, 255, 0.78);
    border: 1px solid rgba(148, 163, 184, 0.18);
}

.acx-panel__fact span {
    display: block;
    font-size: 0.72rem;
    font-weight: 800;
    letter-spacing: 0.12em;
    text-transform: uppercase;
    color: var(--text-muted);
    margin-bottom: 0.45rem;
}

/* Dark mode — interactive lab readability */
:is(html[data-theme="dark"], html.dark-mode, body.dark-mode, .dark-mode) .acx-lab__intro,
:is(html[data-theme="dark"], html.dark-mode, body.dark-mode, .dark-mode) .acx-panel,
:is(html[data-theme="dark"], html.dark-mode, body.dark-mode, .dark-mode) .acx-panel__fact,
:is(html[data-theme="dark"], html.dark-mode, body.dark-mode, .dark-mode) .acx-chip {
    background: #1e293b !important;
    background-image: none !important;
    border-color: #475569 !important;
    color: #f1f5f9 !important;
    box-shadow: 0 12px 28px -20px rgba(0, 0, 0, 0.55) !important;
}

:is(html[data-theme="dark"], html.dark-mode, body.dark-mode, .dark-mode) .acx-lab__intro h3,
:is(html[data-theme="dark"], html.dark-mode, body.dark-mode, .dark-mode) .acx-panel h3,
:is(html[data-theme="dark"], html.dark-mode, body.dark-mode, .dark-mode) .acx-chip__title {
    color: #f8fafc !important;
}

:is(html[data-theme="dark"], html.dark-mode, body.dark-mode, .dark-mode) .acx-lab__intro p,
:is(html[data-theme="dark"], html.dark-mode, body.dark-mode, .dark-mode) .acx-panel p,
:is(html[data-theme="dark"], html.dark-mode, body.dark-mode, .dark-mode) .acx-chip__meta,
:is(html[data-theme="dark"], html.dark-mode, body.dark-mode, .dark-mode) .acx-panel__fact p,
:is(html[data-theme="dark"], html.dark-mode, body.dark-mode, .dark-mode) .acx-panel__fact span {
    color: #cbd5e1 !important;
}

:is(html[data-theme="dark"], html.dark-mode, body.dark-mode, .dark-mode) .acx-lab__eyebrow,
:is(html[data-theme="dark"], html.dark-mode, body.dark-mode, .dark-mode) .acx-panel__eyebrow {
    color: #fbbf24 !important;
}

:is(html[data-theme="dark"], html.dark-mode, body.dark-mode, .dark-mode) .acx-chip.is-active {
    background: #1e3a5f !important;
    background-image: none !important;
    border-color: #60a5fa !important;
    color: #f8fafc !important;
}

:is(html[data-theme="dark"], html.dark-mode, body.dark-mode, .dark-mode) .acx-chip.is-active .acx-chip__title,
:is(html[data-theme="dark"], html.dark-mode, body.dark-mode, .dark-mode) .acx-chip.is-active .acx-chip__meta {
    color: #f1f5f9 !important;
}

:is(html[data-theme="dark"], html.dark-mode, body.dark-mode, .dark-mode) .acx-chip:hover,
:is(html[data-theme="dark"], html.dark-mode, body.dark-mode, .dark-mode) .acx-chip:focus-visible {
    border-color: #93c5fd !important;
    background: #273549 !important;
}

CSS,
    'inline_script' => <<<'JS'
(() => {
    const spectrumData = {
        ua: {
            eyebrow: 'ACS spectrum',
            title: 'Unstable angina',
            body: 'Ischemic symptoms without biomarker rise still matter because plaque instability is present even before myocardial necrosis is measurable.',
            signalLabel: 'What matters',
            signal: 'The patient can still deteriorate or declare evolving infarction on serial ECGs or troponins.',
            moveLabel: 'Best next move',
            move: 'Monitor, repeat ECGs and biomarkers, and keep the invasive-risk conversation open if symptoms or ECG change.'
        },
        nstemi: {
            eyebrow: 'ACS spectrum',
            title: 'NSTEMI',
            body: 'Troponin elevation confirms myocardial injury in the right ischemic context, and the patient now belongs in a higher-risk invasive planning lane.',
            signalLabel: 'What matters',
            signal: 'There is infarction even without ST elevation, and recurrent pain or instability makes the case higher risk.',
            moveLabel: 'Best next move',
            move: 'Continue guideline therapy, monitor closely, and involve cardiology early for invasive timing.'
        },
        stemi: {
            eyebrow: 'ACS spectrum',
            title: 'STEMI',
            body: 'A diagnostic STEMI is a reperfusion emergency, not a serial-testing problem.',
            signalLabel: 'What matters',
            signal: 'The ECG itself has already told you the clock is dangerous.',
            moveLabel: 'Best next move',
            move: 'Activate the PCI pathway immediately and keep the rest of the work moving in parallel.'
        },
        equivalent: {
            eyebrow: 'ACS spectrum',
            title: 'STEMI equivalent',
            body: 'Posterior MI, de Winter T waves, or other occlusion patterns need the same urgency as classic ST elevation.',
            signalLabel: 'What matters',
            signal: 'Missing the occlusion because the ECG looked unusual is a systems failure, not a benign delay.',
            moveLabel: 'Best next move',
            move: 'Escalate to reperfusion-level care when the ischemic story and occlusion pattern fit.'
        }
    };

    const pathData = {
        stemi: {
            eyebrow: 'Risk to pathway',
            title: 'Diagnostic STEMI',
            body: 'This patient belongs in the immediate reperfusion lane, with precise time stamps and cath-lab level urgency.',
            signalLabel: 'What matters',
            signal: 'Every process delay is myocardium lost.',
            moveLabel: 'Best next move',
            move: 'Activate PCI now and continue supportive care, ECG confirmation, and transfer logistics in parallel.'
        },
        highnstemi: {
            eyebrow: 'Risk to pathway',
            title: 'High-risk NSTEMI / unstable NSTE-ACS',
            body: 'Recurrent pain, dynamic ECG changes, troponin rise, or hemodynamic instability mean the patient is no longer in a slow serial-testing lane.',
            signalLabel: 'What matters',
            signal: 'Not every NSTEMI is the same. Some are invasive-plan problems right now.',
            moveLabel: 'Best next move',
            move: 'Admit to monitored care, involve cardiology early, and pursue a rapid invasive strategy.'
        },
        lowrisk: {
            eyebrow: 'Risk to pathway',
            title: 'Intermediate or lower-risk chest pain',
            body: 'This patient may still have ACS, but the next move is structured serial evaluation rather than immediate cath activation.',
            signalLabel: 'What matters',
            signal: 'Lower risk does not mean no risk, and discharge should never be casual.',
            moveLabel: 'Best next move',
            move: 'Repeat ECG and hs-troponin using the chosen algorithm, then decide observation versus discharge with a real safety plan.'
        },
        mimic: {
            eyebrow: 'Risk to pathway',
            title: 'Dangerous mimic concern',
            body: 'When dissection, PE, or another killer rises on the differential, blindly following the ACS pathway can hurt the patient.',
            signalLabel: 'What matters',
            signal: 'Antithrombotics can be catastrophic in the wrong disease.',
            moveLabel: 'Best next move',
            move: 'Pause, reopen the differential, and prove the diagnosis before layering high-risk ACS therapy.'
        }
    };

    function bindAcxLab(selector, data) {
        document.querySelectorAll(selector).forEach((root) => {
            const chips = Array.from(root.querySelectorAll('.acx-chip'));
            const nodes = {
                eyebrow: root.querySelector('[data-role="eyebrow"]'),
                title: root.querySelector('[data-role="title"]'),
                body: root.querySelector('[data-role="body"]'),
                signalLabel: root.querySelector('[data-role="signal_label"]'),
                signal: root.querySelector('[data-role="signal"]'),
                moveLabel: root.querySelector('[data-role="move_label"]'),
                move: root.querySelector('[data-role="move"]')
            };

            function render(key) {
                const item = data[key];
                if (!item) return;
                chips.forEach((chip) => chip.classList.toggle('is-active', chip.dataset.key === key));
                if (nodes.eyebrow) nodes.eyebrow.textContent = item.eyebrow;
                if (nodes.title) nodes.title.textContent = item.title;
                if (nodes.body) nodes.body.textContent = item.body;
                if (nodes.signalLabel) nodes.signalLabel.textContent = item.signalLabel;
                if (nodes.signal) nodes.signal.textContent = item.signal;
                if (nodes.moveLabel) nodes.moveLabel.textContent = item.moveLabel;
                if (nodes.move) nodes.move.textContent = item.move;
            }

            chips.forEach((chip) => chip.addEventListener('click', () => render(chip.dataset.key)));
            if (chips[0]) render(chips[0].dataset.key);
        });
    }

    bindAcxLab('[data-acx-spectrum-root]', spectrumData);
    bindAcxLab('[data-acx-path-root]', pathData);
})();
JS,
    'hero' => [
        'icon' => 'fas fa-heartbeat',
        'section_icon' => 'fas fa-door-open',
        'headline' => 'Time-Dependent Ischemia Care for the Emergency Department',
        'body_html' => 'This course focuses on the emergency department approach to suspected acute coronary syndrome, from first ECG through reperfusion planning and safe disposition. The goal is practical: recognize high-risk features early, avoid common cognitive traps, and match treatment to the ECG pattern, troponin trend, and hemodynamic picture.',
        'stats' => [
            ['icon' => 'fas fa-book-open', 'title' => count($acsSlides) . ' Learning Slides', 'text' => 'Diagnosis, treatment algorithms, and common pitfalls'],
            ['icon' => 'fas fa-brain', 'title' => count($quizData) . ' Quiz Questions', 'text' => 'Rapid retention check before completion'],
            ['icon' => 'fas fa-bolt', 'title' => 'ED First Hour', 'text' => 'Built around ECG timing, reperfusion, and safe escalation'],
        ],
        'callout_icon' => 'fas fa-shield-cat',
        'callout_title' => 'Core ED Theme',
        'callout_tone' => 'success',
        'callout_body_html' => 'ACS management is a time-dependent team sport. Diagnose early, reassess often, and escalate faster than the disease progresses.',
    ],
    'objectives' => [
        [
            'title' => 'Knowledge Goals',
            'icon' => 'fas fa-lightbulb',
            'tone' => 'warning',
            'items' => [
                'Distinguish unstable angina, NSTEMI, STEMI, and STEMI-equivalent patterns',
                'Interpret ECG and troponin data in the clinical context',
                'Recognize shock, mechanical complications, and dangerous mimics',
            ],
        ],
        [
            'title' => 'Skill Goals',
            'icon' => 'fas fa-hand-holding-medical',
            'tone' => 'success',
            'items' => [
                'Build a first-hour ACS algorithm for the ED team',
                'Choose risk-directed antiplatelet and anticoagulation strategies',
                'Plan reperfusion, monitoring, admission, or transfer safely',
            ],
        ],
    ],
    'slides' => $acsSlides,
    'summary' => [
        'core_points' => [
            'ECG first and repeat it when symptoms evolve',
            'Troponin supports the diagnosis but never replaces context',
            'STEMI and STEMI-equivalent patterns need immediate reperfusion planning',
            'Shock, new murmurs, and RV or posterior findings change the treatment algorithm',
        ],
        'pearl_points' => [
            'One normal ECG or troponin does not end the evaluation',
            'Always reconsider dissection before reflex antithrombotics',
            'Time stamps matter in reperfusion care',
            'A safe disposition plan is part of treatment, not an afterthought',
        ],
        'callout_html' => 'Use the five-question quiz to lock in the ECG, biomarker, and reperfusion priorities before leaving the module.',
    ],
    'quiz' => $quizData,
    'references' => [
        [
            'title' => 'Primary Guidelines',
            'icon' => 'fas fa-file-medical',
            'tone' => 'primary',
            'items' => [
                [
                    'text' => '2025 ACC/AHA/ACEP/NAEMSP/SCAI Guideline for the Management of Patients With Acute Coronary Syndromes',
                    'url' => 'https://pubmed.ncbi.nlm.nih.gov/40014670/',
                ],
                [
                    'text' => '2023 ESC Guidelines for the management of acute coronary syndromes',
                    'url' => 'https://pubmed.ncbi.nlm.nih.gov/37622654/',
                ],
                [
                    'text' => 'High-sensitivity cardiac troponin rapid rule-out pathways (0/1h, 0/2h)',
                    'url' => 'https://pubmed.ncbi.nlm.nih.gov/33257946/',
                ]
            ],
        ],
        [
            'title' => 'Practice Focus',
            'icon' => 'fas fa-stethoscope',
            'tone' => 'success',
            'items' => [
                [
                    'text' => 'Aspirin loading early; supplemental oxygen only if hypoxemic (SpO2 typically <90%)',
                    'url' => 'https://www.ahajournals.org/doi/10.1161/CIR.0000000000001309',
                ],
                [
                    'text' => 'STEMI and STEMI-equivalent patterns require immediate reperfusion planning',
                    'url' => 'https://pubmed.ncbi.nlm.nih.gov/40014670/',
                ]
            ],
        ],
    ],
    'completion_cards' => [
        [
            'icon' => 'fas fa-brain',
            'title' => 'Knowledge Acquired',
            'text' => 'Recognized the major ACS phenotypes, criteria, and first-hour priorities.',
        ],
        [
            'icon' => 'fas fa-user-md',
            'title' => 'Clinical Skills',
            'text' => 'Improved ECG interpretation, risk stratification, and reperfusion planning.',
        ],
        [
            'icon' => 'fas fa-award',
            'title' => 'Professional Growth',
            'text' => 'Strengthened evidence-based bedside decision-making in chest pain care.',
        ],
    ],
    'completion_message' => 'You have successfully completed the Acute Coronary Syndrome course.',
];

require_once __DIR__ . '/../../includes/course_shell_renderer.php';
