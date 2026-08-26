<?php
/** @note PHP 8.4+ runtime target (EduBasic modernization) */
/**
 * Pulmonary Embolism — shared shell course
 * Evidence-aligned EM teaching (ESC PE, PERC/Wells, risk strata)
 * Last evidence review: 2026-07
 */
$peSlides = [
    [
        'nav_title' => 'Why PE Matters',
        'title_html' => '<i class="fas fa-lungs text-cyan-100"></i> Pulmonary Embolism Is The Great Masquerader',
        'subtitle' => 'Missed PE can mean sudden right-heart failure and death',
        'heading_html' => '<i class="fas fa-bolt"></i> Keep PE on the differential for unexplained dyspnea, tachycardia, or chest pain',
        'content_html' => 'Pulmonary embolism (PE) is a life-threatening cause of cardiovascular collapse and hypoxia. Symptoms often mimic pneumonia, ACS, anxiety, and COPD exacerbation. Early consideration plus systematic risk stratification are essential emergency skills.',
        'flashcards' => [[
            'tone' => 'warning',
            'front_eyebrow' => 'Suspicion',
            'front_title' => 'When should PE enter your mind?',
            'front_body' => 'Name three classic entry complaints.',
            'back_eyebrow' => 'Answer',
            'back_title' => 'Dyspnea, tachycardia, chest pain',
            'back_body' => 'Also consider unexplained syncope, new AF, and hypoxia with clear lungs.',
        ]],
        'pearl' => 'Always consider PE in unexplained dyspnea, tachycardia, or chest pain — especially when the story does not fit a single simple diagnosis.',
    ],
    [
        'nav_title' => 'Pathophysiology',
        'title_html' => '<i class="fas fa-heart-pulse text-rose-100"></i> Right Ventricular Strain And Obstructive Shock',
        'subtitle' => 'The thin-walled RV is the weak link',
        'heading_html' => '<i class="fas fa-diagram-project"></i> Clot load raises PVR → RV failure → systemic collapse',
        'content_html' => 'Thrombus in the pulmonary arteries abruptly increases pulmonary vascular resistance. The right ventricle dilates, the septum bows leftward, left ventricular filling falls, and obstructive shock develops. V/Q mismatch drives hypoxemia, but death is often from RV failure, not hypoxia alone.',
        'flashcards' => [[
            'tone' => 'danger',
            'front_eyebrow' => 'Mechanism',
            'front_title' => 'What kills in massive PE?',
            'front_body' => 'Hypoxia alone, or acute RV failure?',
            'back_eyebrow' => 'Answer',
            'back_title' => 'Acute right ventricular failure',
            'back_body' => 'Obstructive shock from RV overload is the central threat.',
        ]],
        'pearl' => 'Massive PE morbidity is driven by acute right ventricular failure (obstructive shock), not just low oxygen saturation.',
    ],
    [
        'nav_title' => 'Risk Factors',
        'title_html' => '<i class="fas fa-user-injured text-amber-100"></i> Virchow\'s Triad In Real Patients',
        'subtitle' => 'Stasis, injury, hypercoagulability',
        'heading_html' => '<i class="fas fa-list-check"></i> Ask the history that changes pretest probability',
        'content_html' => 'High-yield risks include active malignancy, recent major surgery or trauma, prolonged immobility, prior VTE, pregnancy/postpartum state, and exogenous estrogen. Prior DVT/PE is a major red flag. Risk factors raise pretest probability — they do not alone make the diagnosis.',
        'extra_html' => <<<'HTML'
<div class="grid-3 mt-6">
    <div class="icon-card"><i class="fas fa-bed"></i><h3>Stasis</h3><p>Immobility, travel, hospitalization, cast, paralysis.</p></div>
    <div class="icon-card"><i class="fas fa-band-aid"></i><h3>Injury</h3><p>Surgery, trauma, central lines, inflammation.</p></div>
    <div class="icon-card"><i class="fas fa-droplet"></i><h3>Hypercoagulable</h3><p>Cancer, estrogen, pregnancy, inherited/acquired thrombophilia.</p></div>
</div>
HTML,
        'flashcards' => [[
            'tone' => 'info',
            'front_eyebrow' => 'History',
            'front_title' => 'What estrogen-related question matters?',
            'front_body' => 'In reproductive-age patients…',
            'back_eyebrow' => 'Answer',
            'back_title' => 'OCP / HRT / pregnancy-postpartum',
            'back_body' => 'Exogenous estrogen and pregnancy-related states elevate VTE risk.',
        ]],
        'pearl' => 'Always ask about oral contraceptives, pregnancy, and recent postpartum status when relevant.',
    ],
    [
        'nav_title' => 'Presentation',
        'title_html' => '<i class="fas fa-stethoscope text-sky-100"></i> Typical And Atypical Presentations',
        'subtitle' => 'The classic triad is uncommon',
        'heading_html' => '<i class="fas fa-masks-theater"></i> Dyspnea and tachycardia dominate; syncope can be the only clue',
        'content_html' => 'Sudden dyspnea and tachycardia are common. Pleuritic pain and hemoptysis are less consistent. Atypical entries include new atrial fibrillation, isolated syncope, unexplained hypotension, and “COPD not responding to usual therapy.”',
        'flashcards' => [[
            'tone' => 'warning',
            'front_eyebrow' => 'Atypical',
            'front_title' => 'Can syncope alone be PE?',
            'front_body' => 'Yes or no?',
            'back_eyebrow' => 'Answer',
            'back_title' => 'Yes',
            'back_body' => 'Transient RV outflow obstruction can cause cerebral hypoperfusion and syncope.',
        ]],
        'pearl' => 'Syncope can be the only presenting symptom of a high-risk PE.',
    ],
    [
        'nav_title' => 'Exam Clues',
        'title_html' => '<i class="fas fa-hand-holding-medical text-emerald-100"></i> Findings That Change Management',
        'subtitle' => 'Leg signs, clear lungs, and RV strain markers',
        'heading_html' => '<i class="fas fa-search"></i> Look for DVT clues and right-heart strain',
        'content_html' => 'Check for unilateral leg swelling or calf tenderness. Lungs may be clear despite hypoxia. Strain clues include loud P2, JVD, RV heave, and ECG changes. Hemodynamic instability redefines the entire pathway toward massive PE care.',
        'pearl' => 'Clear lungs in a hypoxic, dyspneic patient should raise PE suspicion.',
    ],
    [
        'nav_title' => 'First Tests',
        'title_html' => '<i class="fas fa-file-waveform text-violet-100"></i> ECG, CXR, Troponin, BNP',
        'subtitle' => 'First-line tests support risk and rule out mimics',
        'heading_html' => '<i class="fas fa-vials"></i> Sinus tachycardia is common; S1Q3T3 is classic but insensitive',
        'content_html' => 'Order ECG and CXR early. CXR often excludes alternative causes more than it diagnoses PE. Troponin/BNP help risk-stratify RV strain after PE is found (or highly suspected). ECG may show sinus tach, T-wave inversions V1–V4, new RBBB, or S1Q3T3.',
        'extra_html' => <<<'HTML'
<div class="card mt-6">
    <h3 style="font-weight:700;margin-bottom:0.75rem;"><i class="fas fa-table"></i> Test utility</h3>
    <ul class="space-y-2">
        <li><strong>ECG:</strong> strain / arrhythmia clues — often only sinus tach.</li>
        <li><strong>CXR:</strong> exclude pneumonia/PTX; rarely shows Hampton or Westermark.</li>
        <li><strong>Troponin/BNP:</strong> prognostic strain markers, not PE diagnostic tests.</li>
    </ul>
</div>
HTML,
        'flashcards' => [[
            'tone' => 'primary',
            'front_eyebrow' => 'ECG',
            'front_title' => 'Most common ECG finding in PE?',
            'front_body' => 'S1Q3T3 or something simpler?',
            'back_eyebrow' => 'Answer',
            'back_title' => 'Sinus tachycardia',
            'back_body' => 'S1Q3T3 is classic but uncommon; do not wait for it.',
        ]],
        'pearl' => 'Sinus tachycardia is the most common ECG finding in PE.',
    ],
    [
        'nav_title' => 'Pretest Pathway',
        'title_html' => '<i class="fas fa-scale-balanced text-indigo-100"></i> PERC, Wells, And Age-Adjusted D-Dimer',
        'subtitle' => 'Match testing intensity to pretest probability',
        'heading_html' => '<i class="fas fa-route"></i> Low gestalt → PERC; testing pathway → D-dimer or straight to CTPA',
        'content_html' => 'Start with clinical gestalt. For truly low-probability patients, PERC can avoid testing if negative. Never use PERC in moderate/high probability or pregnancy. For patients who need testing, use Wells/Geneva frameworks and D-dimer with age-adjusted thresholds (age × 10 ng/mL FEU for age >50 in many pathways). High probability patients generally need imaging, not a D-dimer rule-out.',
        'extra_html' => <<<'HTML'
<div class="bp-interactive-block mt-6" data-pe-path-root>
    <div class="bp-choice-grid bp-choice-grid--wide">
        <button type="button" class="bp-choice is-active" data-pe-path="low">
            <span class="bp-choice-icon"><i class="fas fa-leaf"></i></span>
            <span class="bp-choice-body"><strong>Low probability</strong><span>Gestalt low — consider PERC.</span></span>
        </button>
        <button type="button" class="bp-choice" data-pe-path="mod">
            <span class="bp-choice-icon"><i class="fas fa-vial"></i></span>
            <span class="bp-choice-body"><strong>Intermediate</strong><span>D-dimer (age-adjusted) pathway.</span></span>
        </button>
        <button type="button" class="bp-choice" data-pe-path="high">
            <span class="bp-choice-icon"><i class="fas fa-lungs"></i></span>
            <span class="bp-choice-body"><strong>High probability</strong><span>Image — do not rely on D-dimer alone.</span></span>
        </button>
        <button type="button" class="bp-choice" data-pe-path="unstable">
            <span class="bp-choice-icon"><i class="fas fa-bolt"></i></span>
            <span class="bp-choice-body"><strong>Unstable</strong><span>Resuscitate; bedside echo; consider empiric therapy.</span></span>
        </button>
    </div>
    <div class="bp-detail-panel">
        <div class="bp-detail is-visible" data-pe-path-detail="low">
            <h3>Low probability</h3>
            <p>If PERC is fully negative, further PE testing may be unnecessary. If PERC fails, move to D-dimer rather than skipping straight to CT in many pathways.</p>
        </div>
        <div class="bp-detail" data-pe-path-detail="mod" hidden>
            <h3>Intermediate probability</h3>
            <p>Use D-dimer with age adjustment when appropriate. Positive D-dimer → CTPA (or V/Q when CT contraindicated).</p>
        </div>
        <div class="bp-detail" data-pe-path-detail="high" hidden>
            <h3>High probability</h3>
            <p>Proceed to definitive imaging. A negative D-dimer does not safely exclude PE when pretest probability is high.</p>
        </div>
        <div class="bp-detail" data-pe-path-detail="unstable" hidden>
            <h3>Unstable / high-risk physiology</h3>
            <p>ABC support, cautious fluids, pressors as needed, bedside echo for RV strain, expedited CT if stable enough, or consider reperfusion if massive PE physiology is clear and alternatives are excluded as best as possible.</p>
        </div>
    </div>
</div>
HTML,
        'flashcards' => [[
            'tone' => 'danger',
            'front_eyebrow' => 'PERC',
            'front_title' => 'Can you PERC a high-probability patient?',
            'front_body' => 'Yes or no?',
            'back_eyebrow' => 'Answer',
            'back_title' => 'No',
            'back_body' => 'PERC is only for low pretest probability. Wrong population = false reassurance.',
        ]],
        'pearl' => 'Never apply PERC to moderate/high pretest probability — or to pregnant patients (not validated).',
    ],
    [
        'nav_title' => 'Deadly Mimics',
        'title_html' => '<i class="fas fa-skull text-red-100"></i> ACS, Dissection, PTX, Tamponade',
        'subtitle' => 'Wrong diagnosis + wrong lytics can kill',
        'heading_html' => '<i class="fas fa-shield-halved"></i> Keep the alternate killers on the same page',
        'content_html' => 'Chest pain/dyspnea differentials include ACS, aortic dissection, tension pneumothorax, and tamponade. ECG, CXR, and bedside echo help sort physiology. Thrombolytics for presumed PE in an undiagnosed aortic dissection can be catastrophic.',
        'extra_html' => <<<'HTML'
<div class="grid-2 mt-6">
    <div class="card"><h3 style="font-weight:700;margin-bottom:0.5rem;">ACS</h3><p>Central pressure-like pain, ischemic ECG, troponin rise — may coexist with PE rarely, but treat the dominant syndrome carefully.</p></div>
    <div class="card"><h3 style="font-weight:700;margin-bottom:0.5rem;">Dissection</h3><p>Sudden tearing pain, pulse deficit, neurologic signs, widened mediastinum — do not give PE-dose lytics blindly.</p></div>
</div>
HTML,
        'pearl' => 'Thrombolytics for presumed PE in an actual aortic dissection can be fatal.',
    ],
    [
        'nav_title' => 'First Hour Actions',
        'title_html' => '<i class="fas fa-truck-medical text-orange-100"></i> Oxygen, Access, Monitor, POCUS, Imaging',
        'subtitle' => 'Stabilize while you confirm',
        'heading_html' => '<i class="fas fa-heart-circle-bolt"></i> Bedside echo can show RV strain when CT is delayed',
        'content_html' => 'Provide oxygen for hypoxemia, large-bore IV access, continuous monitoring. Bedside echo looking for RV dilation/D-sign can support high-risk physiology. Stable moderate/high probability patients need expedited CTPA when feasible.',
        'pearl' => 'In an unstable patient who cannot go to CT, severe RV dilation on echo plus high clinical suspicion may support reperfusion decisions after team discussion.',
    ],
    [
        'nav_title' => 'Anticoagulation',
        'title_html' => '<i class="fas fa-syringe text-teal-100"></i> Start Therapy When Suspicion Is High',
        'subtitle' => 'Do not let imaging logistics create a treatment vacuum',
        'heading_html' => '<i class="fas fa-clock"></i> Empiric anticoagulation if delay + high suspicion + low bleed risk',
        'content_html' => 'If suspicion is high and imaging will be delayed, start anticoagulation when bleeding risk allows. Options include LMWH, UFH (renal failure / procedures / instability), or pathway-appropriate DOAC strategies for selected stable patients after diagnosis. Local protocols and contraindications always win.',
        'flashcards' => [[
            'tone' => 'success',
            'front_eyebrow' => 'Timing',
            'front_title' => 'High suspicion, CT delayed, no bleed risk — what next?',
            'front_body' => 'Wait for the scan, or anticoagulate?',
            'back_eyebrow' => 'Answer',
            'back_title' => 'Anticoagulate (if safe)',
            'back_body' => 'Do not leave a high-probability PE untreated while logistics catch up.',
        ]],
        'pearl' => 'Do not delay anticoagulation for CT logistics in a highly suspicious stable patient without bleeding contraindications.',
    ],
    [
        'nav_title' => 'Intermediate Risk',
        'title_html' => '<i class="fas fa-gauge-high text-yellow-100"></i> Submassive / Intermediate-Risk PE',
        'subtitle' => 'Normal BP with RV strain or biomarker injury',
        'heading_html' => '<i class="fas fa-hospital"></i> Monitor closely; consider PERT / advanced options',
        'content_html' => 'Intermediate-risk PE: hemodynamic stability with RV strain (echo/CT) and/or elevated troponin/BNP. Admit to a monitored setting. Involve PERT where available for catheter-directed therapy or selected thrombolysis discussions. Use fluids very cautiously — excess volume can worsen RV failure.',
        'pearl' => 'Submassive PE can decompensate rapidly; aggressive fluids may worsen RV output.',
    ],
    [
        'nav_title' => 'High-Risk PE',
        'title_html' => '<i class="fas fa-skull-crossbones text-red-200"></i> Massive PE Needs Reperfusion Thinking',
        'subtitle' => 'Hypotension, shock, or arrest',
        'heading_html' => '<i class="fas fa-bolt"></i> Systemic thrombolysis when indicated; escalate if fails or contraindicated',
        'content_html' => 'Massive/high-risk PE presents with sustained hypotension, shock, or arrest. First-line reperfusion is often systemic thrombolysis when not contraindicated. If lytics fail or are contraindicated, pursue catheter or surgical embolectomy pathways and consider ECMO as a bridge in selected centers. Support RV coronary perfusion with early norepinephrine when shocked.',
        'flashcards' => [[
            'tone' => 'danger',
            'front_eyebrow' => 'Shock',
            'front_title' => 'First-line pressor idea in massive PE shock?',
            'front_body' => 'Why norepinephrine early?',
            'back_eyebrow' => 'Answer',
            'back_title' => 'Support systemic pressure / RV perfusion',
            'back_body' => 'Hypotension worsens RV ischemia; early pressor support is often preferred over large fluid boluses.',
        ]],
        'pearl' => 'In massive PE obstructive shock, push norepinephrine early to preserve RV coronary perfusion.',
    ],
    [
        'nav_title' => 'Arrest &amp; Pitfalls',
        'title_html' => '<i class="fas fa-heart-crack text-rose-100"></i> PEA Arrest And Common Errors',
        'subtitle' => 'Know the failure modes',
        'heading_html' => '<i class="fas fa-triangle-exclamation"></i> PEA + suspected PE may justify thrombolysis during CPR',
        'content_html' => 'Massive PE arrest often presents as PEA. Over-resuscitation with fluids can further impair LV filling. Common pitfalls: D-dimer in high-probability patients, forgetting age-adjusted D-dimer, anchoring on COPD/anxiety, and missing PE after syncope.',
        'pearl' => 'A negative D-dimer does not rule out PE when pretest probability is high.',
    ],
    [
        'nav_title' => 'Pregnancy',
        'title_html' => '<i class="fas fa-person-pregnant text-pink-100"></i> PE Evaluation In Pregnancy',
        'subtitle' => 'A leading cause of maternal mortality',
        'heading_html' => '<i class="fas fa-baby"></i> Do not under-test; choose imaging wisely',
        'content_html' => 'Standard D-dimer rises in pregnancy; pathways differ by trimester and local protocol. PERC is not validated in pregnancy. When imaging is needed, V/Q or CTPA may both be acceptable depending on chest radiograph, local expertise, and counseling. Treat maternal life-threatening PE as an emergency.',
        'pearl' => 'Do not use PERC in pregnant patients — it has not been validated for this population.',
    ],
    [
        'nav_title' => 'Disposition',
        'title_html' => '<i class="fas fa-door-open text-green-100"></i> PESI / sPESI And Safe Discharge',
        'subtitle' => 'Not every PE needs a multi-day admission',
        'heading_html' => '<i class="fas fa-house-medical"></i> Low-risk + logistics + follow-up = outpatient possible',
        'content_html' => 'Use PESI or sPESI plus clinical judgment. sPESI 0 with good supports and no major bleed risk can be considered for early discharge on a DOAC when local pathways allow. RV strain or elevated biomarkers generally need admission/monitoring. Before discharge, confirm the patient can obtain anticoagulation immediately.',
        'flashcards' => [[
            'tone' => 'success',
            'front_eyebrow' => 'Discharge',
            'front_title' => 'Critical logistics before home DOAC?',
            'front_body' => 'What must you ensure?',
            'back_eyebrow' => 'Answer',
            'back_title' => 'Can obtain and start the drug today',
            'back_body' => 'A perfect sPESI score fails if the patient leaves without anticoagulation in hand.',
        ]],
        'pearl' => 'Before discharging PE, ensure the patient can afford and immediately obtain their anticoagulant.',
    ],
    [
        'nav_title' => 'Follow-Up',
        'title_html' => '<i class="fas fa-calendar-check text-blue-100"></i> Prevention And Continuity',
        'subtitle' => 'Beyond the ED bay',
        'heading_html' => '<i class="fas fa-user-doctor"></i> Bleeding education, adherence, and unprovoked-PE workup',
        'content_html' => 'Counsel on bleeding risk, adherence, and return precautions. Arrange PCP/hematology follow-up. For unprovoked PE, outpatient evaluation for occult malignancy or thrombophilia may be considered based on age and context — not always an ED task, but the handoff matters.',
        'pearl' => 'DOACs need strict adherence; missed doses reopen clot risk quickly.',
    ],
];

$quizData = [
    [
        'q' => 'Which atypical presentation should still raise suspicion for high-risk PE?',
        'opts' => [
            'A' => 'Gradual exertional dyspnea over 3 months only',
            'B' => 'Isolated syncope without chest pain',
            'C' => 'Productive yellow sputum with fever for a week',
            'D' => 'Chest wall pain fully reproducible by palpation only',
        ],
        'ans' => 'B',
        'exp' => 'Syncope can reflect transient RV outflow obstruction and cerebral hypoperfusion in high-risk PE.',
    ],
    [
        'q' => 'Who is the most appropriate candidate for the PERC rule?',
        'opts' => [
            'A' => 'High pretest probability with unilateral leg swelling',
            'B' => 'Moderate probability with active cancer',
            'C' => 'Low gestalt probability, young, normal vitals, no PERC positives',
            'D' => 'Pregnant patient with pleuritic pain',
        ],
        'ans' => 'C',
        'exp' => 'PERC applies only to low pretest probability and is not validated in pregnancy.',
    ],
    [
        'q' => 'Age-adjusted D-dimer threshold for a 72-year-old (ng/mL FEU, age × 10 rule)?',
        'opts' => [
            'A' => '500',
            'B' => '650',
            'C' => '720',
            'D' => '1000',
        ],
        'ans' => 'C',
        'exp' => 'For age >50, many pathways use age × 10 (72 × 10 = 720).',
    ],
    [
        'q' => 'Defining features of intermediate-risk (submassive) PE versus high-risk (massive) PE?',
        'opts' => [
            'A' => 'Sustained hypotension and shock',
            'B' => 'Normal blood pressure with RV strain and/or elevated cardiac biomarkers',
            'C' => 'Normal BP and no RV strain markers',
            'D' => 'PEA arrest only',
        ],
        'ans' => 'B',
        'exp' => 'Intermediate-risk PE is hemodynamically stable with RV/biomarker injury; massive PE is defined by instability.',
    ],
    [
        'q' => 'Most critical logistics step before discharging a low-risk PE on a DOAC?',
        'opts' => [
            'A' => 'Screening colonoscopy before leaving the ED',
            'B' => 'Empiric full-dose alteplase in the ED',
            'C' => 'Confirm the patient can obtain and start the DOAC immediately',
            'D' => 'Urgent embolectomy consult for all small PEs',
        ],
        'ans' => 'C',
        'exp' => 'Outpatient PE pathways fail if anticoagulation does not start the same day.',
    ],
    [
        'q' => 'Why avoid large empiric fluid boluses in shocked PE with RV strain?',
        'opts' => [
            'A' => 'Fluids always cause anaphylaxis',
            'B' => 'Excess volume can worsen septal bowing and LV filling',
            'C' => 'Fluids dissolve clot too quickly',
            'D' => 'Fluids invalidate the D-dimer',
        ],
        'ans' => 'B',
        'exp' => 'Over-filling a failing RV can further impair left-sided output; use fluids cautiously and support pressure.',
    ],
];

$courseConfig = [
    'title' => 'Pulmonary Embolism',
    'subtitle' => 'Suspicion, testing pathways, risk strata, and ED management',
    'author' => 'AAliMD',
    'year' => '2026',
    'theme' => 'theme-pulmonary-embolism.css',
    'body_class' => 'course-pe',
    'estimated_minutes' => 24,
    'hero' => [
        'icon' => 'fas fa-lungs',
        'section_icon' => 'fas fa-heart-pulse',
        'headline' => 'A practical ED map for PE that does not miss high-risk physiology',
        'body_html' => 'From PERC and age-adjusted D-dimer to CTPA, anticoagulation timing, intermediate-risk monitoring, and massive PE reperfusion thinking — built for bedside decisions.',
        'stats' => [
            ['icon' => 'fas fa-book-open', 'title' => count($peSlides) . ' Learning Slides', 'text' => 'Pathophysiology to disposition'],
            ['icon' => 'fas fa-route', 'title' => 'Interactive Path', 'text' => 'Low · Intermediate · High · Unstable'],
            ['icon' => 'fas fa-clipboard-check', 'title' => count($quizData) . ' Quiz Items', 'text' => 'PERC, D-dimer, risk strata'],
        ],
        'callout_icon' => 'fas fa-exclamation-triangle',
        'callout_title' => 'Core PE Rule',
        'callout_tone' => 'warning',
        'callout_body_html' => 'Match testing to pretest probability. PERC is for low gestalt only. High probability needs imaging — not false reassurance from D-dimer.',
    ],
    'objectives' => [
        [
            'title' => 'Knowledge Goals',
            'icon' => 'fas fa-lightbulb',
            'tone' => 'primary',
            'items' => [
                'Explain RV failure as the driver of high-risk PE physiology.',
                'Apply PERC/Wells-style thinking and age-adjusted D-dimer correctly.',
                'Differentiate low, intermediate, and high-risk PE management pathways.',
            ],
        ],
        [
            'title' => 'Clinical Skills',
            'icon' => 'fas fa-stethoscope',
            'tone' => 'success',
            'items' => [
                'Choose when to anticoagulate before imaging.',
                'Use bedside clues and echo/CT strain markers for risk strata.',
                'Disposition low-risk PE safely with real-world anticoagulation logistics.',
            ],
        ],
    ],
    'inline_style' => <<<'CSS'
/* --- Path sorter (interactive lab) base styles -------------- */
.bp-interactive-block{margin-top:1rem}
.bp-choice-grid{display:grid;grid-template-columns:repeat(auto-fit,minmax(150px,1fr));gap:.75rem}
.bp-choice-grid--wide{grid-template-columns:repeat(auto-fit,minmax(160px,1fr))}
.bp-choice{display:flex;gap:.65rem;align-items:flex-start;text-align:left;border:1px solid var(--border-color,#e5e7eb);border-radius:var(--radius-lg,1rem);background:var(--bg-secondary,#fff);padding:.85rem;cursor:pointer;transition:border-color .15s ease,box-shadow .15s ease}
.bp-choice:hover,.bp-choice:focus-visible{border-color:var(--primary,#2563eb);outline:none;box-shadow:0 0 0 3px rgba(37,99,235,.15)}
.bp-choice.is-active{border-color:var(--primary,#2563eb);box-shadow:0 0 0 3px rgba(37,99,235,.12)}
.bp-choice-icon{width:2rem;height:2rem;border-radius:999px;display:inline-flex;align-items:center;justify-content:center;background:rgba(37,99,235,.1);color:var(--primary,#2563eb);flex-shrink:0}
.bp-choice-body{display:flex;flex-direction:column;gap:.2rem;font-size:.9rem;color:var(--text-secondary,#475569)}
.bp-choice-body strong{color:var(--text-primary,#0f172a);font-size:.95rem}
.bp-detail-panel{margin-top:.9rem}
.bp-detail{border:1px solid var(--border-color,#e5e7eb);border-radius:var(--radius-lg,1rem);padding:1rem 1.1rem;background:var(--bg-secondary,#f8fafc)}
.bp-detail h3{margin:0 0 .4rem;font-size:1rem;font-weight:700}
.bp-detail p{margin:0;color:var(--text-secondary,#475569);line-height:1.5}

/* Dark mode — bp interactive labs */
:is(html[data-theme="dark"], html.dark-mode, body.dark-mode, .dark-mode) .bp-choice,
:is(html[data-theme="dark"], html.dark-mode, body.dark-mode, .dark-mode) .bp-detail,
:is(html[data-theme="dark"], html.dark-mode, body.dark-mode, .dark-mode) .bp-detail-panel,
:is(html[data-theme="dark"], html.dark-mode, body.dark-mode, .dark-mode) .bp-choice-body {
    background: #1e293b !important;
    background-image: none !important;
    border-color: #475569 !important;
    color: #f1f5f9 !important;
}
:is(html[data-theme="dark"], html.dark-mode, body.dark-mode, .dark-mode) .bp-choice-body strong,
:is(html[data-theme="dark"], html.dark-mode, body.dark-mode, .dark-mode) .bp-detail h3 {
    color: #f8fafc !important;
}
:is(html[data-theme="dark"], html.dark-mode, body.dark-mode, .dark-mode) .bp-choice-body span,
:is(html[data-theme="dark"], html.dark-mode, body.dark-mode, .dark-mode) .bp-detail p {
    color: #cbd5e1 !important;
}
:is(html[data-theme="dark"], html.dark-mode, body.dark-mode, .dark-mode) .bp-choice.is-active {
    background: #1e3a5f !important;
    border-color: #60a5fa !important;
}

/* ============================================================
   PE course-scoped UX layer (scoped under body.course-pe so the
   other 53 courses are untouched)
   ============================================================ */

/* --- 1. Softer, more physical slide entrance ---------------- */
@media (prefers-reduced-motion: no-preference) {
    body.course-pe .slide.active {
        animation: peSlideIn .42s cubic-bezier(.22,.61,.36,1);
    }
    @keyframes peSlideIn {
        from { opacity: 0; transform: translateY(14px) scale(.996); }
        to   { opacity: 1; transform: none; }
    }
}

/* --- 2. Clinical Pearl redesign ----------------------------- */
/* JS tags pearl boxes with .pe-pearl (star-icon heuristic) so the
   hero callout and quiz-complete boxes keep their own look.     */
body.course-pe .pe-pearl {
    position: relative;
    border-left-width: 4px;
    border-radius: var(--radius-lg);
    box-shadow: var(--shadow-card);
    overflow: hidden;
}
body.course-pe .pe-pearl::after {
    content: "";
    position: absolute;
    inset: 0 0 auto 0;
    height: 3px;
    background: linear-gradient(90deg, currentColor, transparent 70%);
    opacity: .35;
    pointer-events: none;
}
body.course-pe .pe-pearl::before {
    content: "Clinical Pearl";
    display: block;
    font-size: .66rem;
    font-weight: 800;
    letter-spacing: .14em;
    text-transform: uppercase;
    opacity: .85;
    margin-bottom: .3rem;
}
body.course-pe .pe-pearl.pe-tone-warning::before { color: var(--warning-dark, #b45309); }
body.course-pe .pe-pearl.pe-tone-danger::before  { color: var(--danger-dark, #b91c1c); }
body.course-pe .pe-pearl.pe-tone-success::before { color: var(--success-dark, #047857); }
body.course-pe .pe-pearl.pe-tone-info::before    { color: var(--info-dark, #0e7490); }
body.course-pe .pe-pearl:not([class*="pe-tone"])::before { color: var(--primary-dark, #9f1239); }

/* --- 3. Quiz options: tactile feedback + focus rings -------- */
body.course-pe .quiz-option {
    transition: transform .16s ease, box-shadow .16s ease,
                border-color .16s ease, background-color .16s ease;
}
@media (prefers-reduced-motion: no-preference) {
    body.course-pe .quiz-option:hover { transform: translateY(-2px); }
}
body.course-pe .quiz-option:hover {
    box-shadow: 0 8px 20px -10px rgba(15, 23, 42, .28);
}
body.course-pe .quiz-option:focus-visible {
    outline: 3px solid color-mix(in srgb, var(--primary) 55%, transparent);
    outline-offset: 2px;
}
body.course-pe .option-letter {
    font-weight: 800;
}

/* --- 4. Global focus-visible ring (a11y) -------------------- */
body.course-pe :is(button, a, [tabindex]):focus-visible {
    outline: 3px solid color-mix(in srgb, var(--primary) 55%, transparent);
    outline-offset: 2px;
    border-radius: .5rem;
}

/* --- 5. Path-sorter detail panel: smooth swap --------------- */
@media (prefers-reduced-motion: no-preference) {
    body.course-pe .bp-detail.is-visible { animation: peDetailIn .26s ease; }
    @keyframes peDetailIn {
        from { opacity: 0; transform: translateY(-4px); }
        to   { opacity: 1; transform: none; }
    }
}

/* --- 6. Keyboard hint pill ---------------------------------- */
.pe-kbd-hint {
    position: fixed;
    left: 50%;
    bottom: 1.4rem;
    transform: translateX(-50%);
    z-index: 60;
    display: inline-flex;
    align-items: center;
    gap: .55rem;
    padding: .55rem .95rem;
    border-radius: 999px;
    background: rgba(15, 23, 42, .88);
    color: #f1f5f9;
    font-size: .8rem;
    font-weight: 600;
    box-shadow: 0 12px 30px -12px rgba(0, 0, 0, .45);
    backdrop-filter: blur(8px);
    -webkit-backdrop-filter: blur(8px);
    pointer-events: none;
    opacity: 0;
    transition: opacity .35s ease;
}
.pe-kbd-hint.is-shown { opacity: 1; }
.pe-kbd-hint kbd {
    display: inline-block;
    min-width: 1.55rem;
    text-align: center;
    padding: .12rem .38rem;
    border-radius: .4rem;
    background: rgba(255, 255, 255, .14);
    border: 1px solid rgba(255, 255, 255, .22);
    font-family: inherit;
    font-size: .78rem;
}
@media (max-width: 640px) {
    .pe-kbd-hint { display: none; } /* touch devices have visible buttons */
}

/* --- 7. Dark-mode parity for new pieces --------------------- */
:is(html[data-theme="dark"], html.dark-mode, body.dark-mode, .dark-mode) body.course-pe .pe-pearl {
    box-shadow: 0 12px 30px -16px rgba(0, 0, 0, .6);
}
:is(html[data-theme="dark"], html.dark-mode, body.dark-mode, .dark-mode) body.course-pe .pe-kbd-hint {
    background: rgba(226, 232, 240, .94);
    color: #0f172a;
}
:is(html[data-theme="dark"], html.dark-mode, body.dark-mode, .dark-mode) body.course-pe .pe-kbd-hint kbd {
    background: rgba(15, 23, 42, .12);
    border-color: rgba(15, 23, 42, .2);
}

CSS,
    'inline_script' => <<<'JS'
(function(){
  function init(){
    /* --- A. Tag clinical-pearl boxes for scoped styling ------ */
    document.querySelectorAll('.slide[data-slide-kind="content"] .highlight-box').forEach(function(box){
      if (box.querySelector('h4 i.fa-star')) {
        box.classList.add('pe-pearl');
        var m = (box.className.match(/highlight-box\s+(warning|danger|success|info)/) || []);
        if (m[1]) box.classList.add('pe-tone-' + m[1]);
      }
    });

    /* --- B. Live "time left" in existing time chips --------- */
    var totalEl = document.querySelector('meta[name="course-total-slides"]');
    var estEl   = document.querySelector('meta[name="course-estimated-minutes"]');
    var total   = totalEl ? parseInt(totalEl.content, 10) : 0;
    var est     = estEl   ? parseInt(estEl.content, 10)   : 0;
    var timeLabels = [
      document.getElementById('course-shell-time-label'),
      document.getElementById('course-shell-drawer-time-label')
    ].filter(Boolean);
    var slides = Array.prototype.slice.call(document.querySelectorAll('.slide'));

    function updateTimeLeft(){
      if (!total || !est || !timeLabels.length) return;
      var active = document.querySelector('.slide.active');
      if (!active) return;
      var idx = parseInt(active.getAttribute('data-slide-index') || '1', 10);
      var txt;
      if (idx <= 1)            { txt = 'Estimated ' + est + ' min'; }
      else if (idx >= total)   { txt = 'All slides viewed'; }
      else {
        var remain = Math.max(1, Math.round(est * (1 - (idx - 1) / (total - 1))));
        txt = '~' + remain + ' min left';
      }
      timeLabels.forEach(function(el){ el.textContent = txt; });
    }

    if ('MutationObserver' in window && slides.length) {
      var mo = new MutationObserver(updateTimeLeft);
      slides.forEach(function(s){
        mo.observe(s, { attributes: true, attributeFilter: ['class'] });
      });
    }
    updateTimeLeft();

    /* --- C. First-run keyboard hint (desktop only) ---------- */
    try {
      if (!sessionStorage.getItem('pe-kbd-hint-dismissed')
          && window.matchMedia('(hover: hover) and (pointer: fine)').matches
          && slides.length > 1) {
        var hint = document.createElement('div');
        hint.className = 'pe-kbd-hint';
        hint.setAttribute('aria-hidden', 'true');
        hint.innerHTML = '<kbd>←</kbd><kbd>→</kbd><span>arrow keys to navigate</span>';
        document.body.appendChild(hint);
        requestAnimationFrame(function(){ hint.classList.add('is-shown'); });
        var dismiss = function(){
          hint.classList.remove('is-shown');
          sessionStorage.setItem('pe-kbd-hint-dismissed', '1');
          setTimeout(function(){ hint.remove(); }, 400);
          document.removeEventListener('keydown', dismiss, true);
          clearTimeout(timer);
        };
        var timer = setTimeout(dismiss, 5000);
        document.addEventListener('keydown', dismiss, true);
      }
    } catch (e) { /* never block the course on hint failures */ }

    /* --- D. Existing PE path sorter (unchanged behavior) ---- */
    document.querySelectorAll('[data-pe-path-root]').forEach(function(root){
      var buttons=root.querySelectorAll('[data-pe-path]');
      var details=root.querySelectorAll('[data-pe-path-detail]');
      buttons.forEach(function(btn){
        btn.addEventListener('click',function(){
          var key=btn.getAttribute('data-pe-path');
          buttons.forEach(function(b){b.classList.toggle('is-active',b===btn);});
          details.forEach(function(panel){
            var match=panel.getAttribute('data-pe-path-detail')===key;
            panel.hidden=!match;
            panel.classList.toggle('is-visible',match);
          });
        });
      });
    });
  }
  if(document.readyState==='loading'){document.addEventListener('DOMContentLoaded',init,{once:true});}
  else{init();}
})();
JS,
    'slides' => $peSlides,
    'summary' => [
        'core_points' => [
            'Suspect PE broadly; confirm with probability-matched testing.',
            'PERC is for low gestalt only; high probability needs imaging.',
            'Intermediate-risk PE needs monitoring; high-risk PE needs reperfusion thinking.',
            'Anticoagulation logistics determine whether outpatient PE is actually safe.',
        ],
        'pearl_points' => [
            'RV failure, not hypoxia alone, drives massive PE death.',
            'Age-adjust D-dimer; never D-dimer-rule-out high probability patients.',
            'Caution fluids in RV strain; support blood pressure early in shock.',
            'Pregnancy pathways differ — do not PERC pregnant patients.',
        ],
        'callout_html' => 'Use the interactive path sorter before the quiz to lock probability-based testing.',
    ],
    'quiz' => $quizData,
    'references' => [
        [
            'title' => 'Primary Guidelines',
            'icon' => 'fas fa-file-medical',
            'tone' => 'primary',
            'items' => [
                ['text' => 'ESC 2019 Guidelines for the diagnosis and management of acute pulmonary embolism', 'url' => 'https://pubmed.ncbi.nlm.nih.gov/31497889/'],
                ['text' => 'ACEP clinical policies / PE evaluation resources', 'url' => 'https://www.acep.org/patient-care/clinical-policies/'],
                ['text' => 'PERC rule derivation/validation literature (Kline et al.)', 'url' => 'https://pubmed.ncbi.nlm.nih.gov/18342961/'],
            ],
        ],
        [
            'title' => 'Risk Tools & Practice',
            'icon' => 'fas fa-stethoscope',
            'tone' => 'warning',
            'items' => [
                ['text' => 'Age-adjusted D-dimer strategies in suspected PE', 'url' => 'https://pubmed.ncbi.nlm.nih.gov/24635712/'],
                ['text' => 'PESI / simplified PESI severity indexing for disposition', 'url' => 'https://pubmed.ncbi.nlm.nih.gov/16014596/'],
                ['text' => 'YEARS algorithm context for PE workups', 'url' => 'https://pubmed.ncbi.nlm.nih.gov/28555590/'],
            ],
        ],
    ],
    'completion_cards' => [
        ['icon' => 'fas fa-route', 'title' => 'Probability Pathways', 'text' => 'You can match PERC, D-dimer, and CTPA to the right pretest risk.'],
        ['icon' => 'fas fa-heart-pulse', 'title' => 'Risk Strata', 'text' => 'You can separate low, intermediate, and high-risk PE physiology.'],
        ['icon' => 'fas fa-house-medical', 'title' => 'Safe Disposition', 'text' => 'You know when outpatient DOAC pathways are realistic — and when they are not.'],
    ],
    'completion_message' => 'You have successfully completed the Pulmonary Embolism course.',
];

require_once __DIR__ . '/../../includes/course_shell_renderer.php';
