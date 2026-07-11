<?php
/** @note PHP 8.4+ runtime target (EduBasic modernization) */
$sedationSlides = [
    [
        'nav_title' => 'Rescue Mindset',
        'title_html' => '<i class="fas fa-syringe text-sky-100"></i> Procedural Sedation Starts With Rescue Capability, Not With Drug Choice Alone',
        'subtitle' => 'Sedation is safe when the team can recognize and rescue a deeper-than-intended state.',
        'heading_html' => '<i class="fas fa-lungs"></i> The real foundation is rescue readiness',
        'content_html' => 'The American Society of Anesthesiologists definition of procedural sedation reminds us that sedation exists on a continuum. A patient can slide deeper than intended, so the clinician performing sedation must be prepared to rescue airway, breathing, circulation, and hemodynamics rather than assuming the chosen drug guarantees the depth will stay stable.',
        'extra_html' => <<<'HTML'
<div class="grid-3 mt-6">
    <div class="icon-card">
        <i class="fas fa-user-doctor"></i>
        <h3>Assigned Roles</h3>
        <p>One clinician should own the procedure and another should own sedation monitoring and rescue.</p>
    </div>
    <div class="icon-card">
        <i class="fas fa-lungs"></i>
        <h3>Airway Rescue</h3>
        <p>Bag-mask skills, suction, oxygen, and escalation tools must be ready before medication is given.</p>
    </div>
    <div class="icon-card">
        <i class="fas fa-heart-pulse"></i>
        <h3>Continuous Monitoring</h3>
        <p>Oxygenation, ventilation, perfusion, and mental status trends matter more than a one-time normal number.</p>
    </div>
</div>
HTML,
        'flashcards' => [
            [
                'tone' => 'primary',
                'front_eyebrow' => 'Recall',
                'front_title' => 'Rescue Mindset',
                'front_body' => 'How is sedation safety actually measured?',
                'back_eyebrow' => 'Pearl',
                'back_title' => 'Remember',
                'back_body' => 'Sedation safety is measured by rescue readiness, not by how confident the team feels about one favorite drug.',
            ],
        ],
        'pearl' => 'Sedation safety is measured by rescue readiness, not by how confident the team feels about one favorite drug.',
    ],
    [
        'nav_title' => 'Sedation Continuum',
        'title_html' => '<i class="fas fa-layer-group text-indigo-100"></i> Minimal, Moderate, Deep, and General Anesthesia Are a Continuum, Not Separate Rooms',
        'subtitle' => 'Patients drift. The team must think one step ahead.',
        'heading_html' => '<i class="fas fa-arrow-right-arrow-left"></i> Sedation depth can change faster than the paperwork suggests',
        'content_html' => 'Moderate sedation can deepen unexpectedly, especially when opioids and sedatives are combined, when doses stack, or when the patient is elderly or physiologically fragile. That is why procedural sedation standards focus on anticipatory monitoring and rescue capability, not only on intended depth labels.',
        'flashcards' => [[
            'tone' => 'warning',
            'front_eyebrow' => 'Core concept',
            'front_title' => 'Why does the sedation continuum matter?',
            'front_body' => 'Answer before you flip so the concept stays operational.',
            'back_eyebrow' => 'Answer',
            'back_title' => 'Because patients can deepen unexpectedly',
            'back_body' => 'A “moderate sedation” plan still requires readiness to rescue a patient who becomes deeply sedated or apneic.',
        ]],
        'pearl' => 'The drug plan should never outpace the rescue plan.',
    ],
    [
        'nav_title' => 'Pre-Sedation Screen',
        'title_html' => '<i class="fas fa-clipboard-check text-emerald-100"></i> The Pre-Sedation Evaluation Should Predict Trouble Before the First Milligram',
        'subtitle' => 'Look for airway difficulty, aspiration risk, instability, drug interactions, and procedure urgency.',
        'heading_html' => '<i class="fas fa-user-check"></i> Better patient selection means fewer airway surprises',
        'content_html' => 'A pre-sedation assessment should cover airway risk, cardiopulmonary stability, baseline neurologic status, allergies, pregnancy status when relevant, current medications, substance use, last oral intake, prior sedation reactions, and the urgency of the procedure. The team should know whether this is an ideal sedation candidate or a patient who needs a modified plan or higher-level support.',
        'extra_html' => <<<'HTML'
<div class="grid-2 mt-6">
    <div class="card">
        <h3 style="font-weight: 700; margin-bottom: 0.75rem;">Ask before sedation</h3>
        <ul class="space-y-2">
            <li>What are the airway and aspiration risks?</li>
            <li>Is the patient hemodynamically stable?</li>
            <li>What comorbidities or medications increase adverse-event risk?</li>
            <li>How urgent is the procedure?</li>
        </ul>
    </div>
    <div class="card">
        <h3 style="font-weight: 700; margin-bottom: 0.75rem;">Pause if unclear</h3>
        <ul class="space-y-2">
            <li>Unstable cardiopulmonary physiology</li>
            <li>Anticipated difficult airway without a rescue plan</li>
            <li>High aspiration risk when procedure urgency is low</li>
            <li>No second clinician available to monitor sedation</li>
        </ul>
    </div>
</div>
<div class="psx-lab mt-6" data-psx-asa-root>
    <div class="psx-lab__intro">
        <span class="psx-lab__eyebrow">Restore the old risk-stratification habit</span>
        <h3>Tap the ASA bucket that best matches your patient</h3>
        <p>Use it to decide how much backup, pacing, and airway margin you need before the first dose.</p>
    </div>
    <div class="psx-chip-grid">
        <button type="button" class="psx-chip is-active" data-key="asa12">
            <span class="psx-chip__title">ASA I-II</span>
            <span class="psx-chip__meta">Healthy or mild disease</span>
        </button>
        <button type="button" class="psx-chip" data-key="asa3">
            <span class="psx-chip__title">ASA III</span>
            <span class="psx-chip__meta">Severe systemic disease</span>
        </button>
        <button type="button" class="psx-chip" data-key="asa45">
            <span class="psx-chip__title">ASA IV-V</span>
            <span class="psx-chip__meta">Physiology already fragile</span>
        </button>
        <button type="button" class="psx-chip" data-key="asae">
            <span class="psx-chip__title">Emergency modifier</span>
            <span class="psx-chip__meta">Urgency changes tolerance for risk</span>
        </button>
    </div>
    <div class="psx-panel">
        <div class="psx-panel__eyebrow" data-role="eyebrow">ASA risk</div>
        <h3 data-role="title">ASA I-II</h3>
        <p data-role="body">Healthy patients and those with mild stable disease are the most forgiving ED sedation candidates when the airway and procedure are otherwise straightforward.</p>
        <div class="psx-panel__grid">
            <div class="psx-panel__fact">
                <span data-role="risk_label">What changes</span>
                <p data-role="risk">The baseline cardiopulmonary reserve is usually favorable, so the main risk comes from the drug, airway, and team setup.</p>
            </div>
            <div class="psx-panel__fact">
                <span data-role="move_label">Best first move</span>
                <p data-role="move">Proceed with standard monitoring and rescue preparation, but do not let familiarity make you sloppy.</p>
            </div>
        </div>
    </div>
</div>
HTML,
        'pearl' => 'The pre-sedation assessment is the moment to admit the plan needs modification before the room gets busy.',
    ],
    [
        'nav_title' => 'Airway Risk',
        'title_html' => '<i class="fas fa-wind text-cyan-100"></i> Airway Risk Assessment Matters Because Sedation Problems Usually Declare Themselves in Ventilation First',
        'subtitle' => 'Difficult mask ventilation and airway obstruction deserve a high voice before the procedure begins.',
        'heading_html' => '<i class="fas fa-face-mask"></i> Sedation airway trouble often begins as a ventilation problem, not as a dramatic crash',
        'content_html' => 'Procedural sedation airway assessment should look at anatomy, obesity, OSA history, neck mobility, mouth opening, secretions, trauma, and whether bag-mask ventilation would be difficult if the patient slips deeper than planned. The team should know what the escalation sequence is before any sedative is pushed.',
        'extra_html' => <<<'HTML'
<div class="psx-lab mt-6" data-psx-airway-root>
    <div class="psx-lab__intro">
        <span class="psx-lab__eyebrow">Bring back the airway-risk drill</span>
        <h3>Choose the finding that most changes the rescue setup</h3>
        <p>The old course taught this well: sedation problems usually declare themselves in ventilation first.</p>
    </div>
    <div class="psx-chip-grid">
        <button type="button" class="psx-chip is-active" data-key="mallampati">
            <span class="psx-chip__title">Mallampati III-IV</span>
            <span class="psx-chip__meta">Tight oral view, limited reserve</span>
        </button>
        <button type="button" class="psx-chip" data-key="osa">
            <span class="psx-chip__title">OSA / obesity</span>
            <span class="psx-chip__meta">Mask ventilation may be harder</span>
        </button>
        <button type="button" class="psx-chip" data-key="trauma">
            <span class="psx-chip__title">Trauma / secretions</span>
            <span class="psx-chip__meta">Obstruction and suction burden</span>
        </button>
        <button type="button" class="psx-chip" data-key="plan">
            <span class="psx-chip__title">Rescue sequence</span>
            <span class="psx-chip__meta">Know what happens if BVM is poor</span>
        </button>
    </div>
    <div class="psx-panel">
        <div class="psx-panel__eyebrow" data-role="eyebrow">Airway risk</div>
        <h3 data-role="title">Mallampati III-IV</h3>
        <p data-role="body">Limited oropharyngeal view does not automatically forbid ED sedation, but it should raise concern for obstruction, difficult rescue, and limited room for complacency.</p>
        <div class="psx-panel__grid">
            <div class="psx-panel__fact">
                <span data-role="risk_label">What changes</span>
                <p data-role="risk">If the patient drifts deeper, mask ventilation and rescue positioning may be harder than expected.</p>
            </div>
            <div class="psx-panel__fact">
                <span data-role="move_label">Best first move</span>
                <p data-role="move">Keep suction, BVM, oral/nasal airways, and escalation tools open and close. If multiple red flags cluster, get extra help before dosing.</p>
            </div>
        </div>
    </div>
</div>
HTML,
        'micro_check' => [
            'tone' => 'warning',
            'eyebrow' => 'Airway branch',
            'title' => 'Quick Airway Decision',
            'prompt' => 'Which pre-sedation finding most strongly changes the rescue plan?',
            'options' => [
                'A' => 'A patient asking many questions',
                'B' => 'Predicted difficult mask ventilation and obstructive sleep apnea history',
                'C' => 'A patient who dislikes IVs',
                'D' => 'A short procedure duration',
            ],
            'answer' => 'B',
            'explanation' => 'Predicted difficult ventilation changes equipment, staffing, and rescue planning before sedation starts.',
            'success_message' => 'Correct. That is the airway-risk signal the team must act on before sedating.',
            'failure_message' => 'Look for the factor that changes rescue strategy, not only comfort.',
        ],
        'pearl' => 'The airway exam is not a formality when sedation can become deep faster than expected.',
    ],
    [
        'nav_title' => 'Fasting and Urgency',
        'title_html' => '<i class="fas fa-clock text-amber-100"></i> Fasting Status Matters, but Urgency and Benefit Still Shape the Decision',
        'subtitle' => 'Do not cancel emergency care casually, but also do not pretend aspiration risk disappears.',
        'heading_html' => '<i class="fas fa-scale-balanced"></i> Sedation decisions live at the intersection of urgency and aspiration risk',
        'content_html' => 'Modern emergency sedation guidance does not treat fasting status as an automatic stop sign for urgent painful procedures, but it does require honest risk discussion and planning. Aspiration risk should be balanced against the urgency of reduction, drainage, repair, or imaging. The safest decision is the one that acknowledges the risk and builds a mitigation plan rather than ignoring the question.',
        'flashcards' => [
            [
                'tone' => 'info',
                'front_eyebrow' => 'Recall',
                'front_title' => 'Fasting and Urgency',
                'front_body' => 'Does incomplete fasting always cancel emergency sedation?',
                'back_eyebrow' => 'Pearl',
                'back_title' => 'Remember',
                'back_body' => 'Fasting is a risk modifier, not the sole determinant of whether an emergency procedure can happen.',
            ],
        ],
        'pearl' => 'Fasting is a risk modifier, not the sole determinant of whether an emergency procedure can happen.',
    ],
    [
        'nav_title' => 'Monitoring',
        'title_html' => '<i class="fas fa-chart-line text-purple-100"></i> Monitoring Must Track Oxygenation, Ventilation, Perfusion, and Sedation Depth in Real Time',
        'subtitle' => 'Capnography helps because ventilation usually changes before desaturation appears.',
        'heading_html' => '<i class="fas fa-wave-square"></i> The best monitor is the one that gives the team time to intervene',
        'content_html' => 'Pulse oximetry, ECG as indicated, blood pressure, respiratory pattern, mental status, and capnography all strengthen the safety net during procedural sedation. Capnography is especially valuable because it can detect hypoventilation or apnea before oxygen saturation falls, giving the team a chance to intervene earlier.',
        'flashcards' => [[
            'tone' => 'success',
            'front_eyebrow' => 'Monitoring pearl',
            'front_title' => 'Why is capnography so useful during procedural sedation?',
            'front_body' => 'Name the reason before you flip.',
            'back_eyebrow' => 'Answer',
            'back_title' => 'Ventilation changes appear before desaturation',
            'back_body' => 'Capnography can reveal hypoventilation or apnea earlier than pulse oximetry alone.',
        ]],
        'pearl' => 'Sedation deterioration often shows up in the waveform before it shows up in the pulse oximeter.',
    ],
    [
        'nav_title' => 'Drug Selection',
        'title_html' => '<i class="fas fa-vials text-rose-100"></i> Drug Selection Should Follow the Physiology, the Procedure, and the Recovery Goal',
        'subtitle' => 'Ketamine, propofol, etomidate, and combinations each have different strengths and liabilities.',
        'heading_html' => '<i class="fas fa-pills"></i> Choose the drug for this patient and this procedure, not for habit alone',
        'content_html' => 'Ketamine is useful when preserving respiratory drive and supporting painful procedures matter. Propofol offers fast on and fast off but can drop pressure and ventilation. Etomidate may help when hemodynamic instability is a concern. Opioid plus benzodiazepine combinations require special respect because dose stacking can deepen sedation and worsen ventilation.',
        'extra_html' => <<<'HTML'
<div class="grid-3 mt-6">
    <div class="card">
        <h3 style="font-weight: 700; margin-bottom: 0.75rem;">Ketamine</h3>
        <p style="margin: 0;">Analgesic and dissociative strengths, but still watch laryngospasm, emesis, and recovery behavior.</p>
    </div>
    <div class="card">
        <h3 style="font-weight: 700; margin-bottom: 0.75rem;">Propofol</h3>
        <p style="margin: 0;">Great for fast recovery, but apnea and hypotension deserve anticipation.</p>
    </div>
    <div class="card">
        <h3 style="font-weight: 700; margin-bottom: 0.75rem;">Etomidate / Combinations</h3>
        <p style="margin: 0;">Choose thoughtfully when stability, duration, and airway reserve are concerns.</p>
    </div>
</div>
<div class="psx-lab mt-6" data-psx-agent-root>
    <div class="psx-lab__intro">
        <span class="psx-lab__eyebrow">Restore the old agent-selection teaching</span>
        <h3>Pick the physiology that matters most</h3>
        <p>The right sedative is the one that protects the problem you are most worried about in this patient.</p>
    </div>
    <div class="psx-chip-grid">
        <button type="button" class="psx-chip is-active" data-key="ketamine">
            <span class="psx-chip__title">Painful procedure</span>
            <span class="psx-chip__meta">Want analgesia and dissociation</span>
        </button>
        <button type="button" class="psx-chip" data-key="propofol">
            <span class="psx-chip__title">Fast on / fast off</span>
            <span class="psx-chip__meta">Can tolerate apnea and hypotension risk</span>
        </button>
        <button type="button" class="psx-chip" data-key="etomidate">
            <span class="psx-chip__title">Hemodynamic fragility</span>
            <span class="psx-chip__meta">Blood pressure reserve is limited</span>
        </button>
        <button type="button" class="psx-chip" data-key="combo">
            <span class="psx-chip__title">Mixed sedative plan</span>
            <span class="psx-chip__meta">Respect stacking and synergy</span>
        </button>
    </div>
    <div class="psx-panel">
        <div class="psx-panel__eyebrow" data-role="eyebrow">Agent fit</div>
        <h3 data-role="title">Ketamine</h3>
        <p data-role="body">Ketamine is especially useful when the procedure is painful and you want dissociation plus analgesia with less hemodynamic collapse than propofol.</p>
        <div class="psx-panel__grid">
            <div class="psx-panel__fact">
                <span data-role="risk_label">Best fit</span>
                <p data-role="risk">Fracture reduction, abscess drainage, and painful ED procedures when maintaining respiratory drive matters.</p>
            </div>
            <div class="psx-panel__fact">
                <span data-role="move_label">Watch for</span>
                <p data-role="move">Laryngospasm, emesis, and recovery agitation still require real monitoring and rescue planning.</p>
            </div>
        </div>
    </div>
</div>
HTML,
        'pearl' => 'The “best sedative” changes with the patient in front of you.',
    ],
    [
        'nav_title' => 'Ketamine and Propofol',
        'title_html' => '<i class="fas fa-shield-heart text-indigo-100"></i> Ketamine and Propofol Each Solve Different Problems in the ED',
        'subtitle' => 'Their strengths are different enough that the wrong habit can create the wrong complication.',
        'heading_html' => '<i class="fas fa-stethoscope"></i> Match the drug to the risk you are most trying to avoid',
        'content_html' => 'Ketamine may be especially helpful when pain control and airway reflex preservation matter, though it does not eliminate airway vigilance. Propofol may be a good fit when rapid offset is valuable and the team can handle apnea or hypotension. “Ketofol” may reduce some extremes of each drug in selected settings, but it is not a substitute for monitoring and dose discipline.',
        'flashcards' => [
            [
                'tone' => 'warning',
                'front_eyebrow' => 'Recall',
                'front_title' => 'Ketamine and Propofol',
                'front_body' => 'Does any sedation drug remove the need for airway rescue planning?',
                'back_eyebrow' => 'Pearl',
                'back_title' => 'Remember',
                'back_body' => 'No sedation drug removes the need for airway rescue planning.',
            ],
        ],
        'pearl' => 'No sedation drug removes the need for airway rescue planning.',
    ],
    [
        'nav_title' => 'Adverse Event Rescue',
        'title_html' => '<i class="fas fa-triangle-exclamation text-red-100"></i> Hypoxia, Apnea, Hypotension, and Laryngospasm Need a Pre-Planned Rescue Sequence',
        'subtitle' => 'The room should know the first rescue steps before the event happens.',
        'heading_html' => '<i class="fas fa-life-ring"></i> Rescue is faster when it is scripted',
        'content_html' => 'Most sedation complications are managed with early recognition, airway repositioning, jaw thrust, stimulation, bag-mask ventilation, oxygen escalation, suction, pressure support, and drug-specific reversal when appropriate. Hypotension needs fluid or vasopressor thinking based on the cause. Laryngospasm and apnea require immediate airway focus rather than diagnostic debate.',
        'extra_html' => <<<'HTML'
<div class="card mt-6" style="border-left: 4px solid var(--danger);">
    <h3 style="font-weight: 700; margin-bottom: 1rem;"><i class="fas fa-person-circle-exclamation"></i> Rescue sequence habits</h3>
    <ul class="space-y-2">
        <li>Stop further sedative dosing</li>
        <li>Reposition airway and apply jaw thrust</li>
        <li>Use bag-mask ventilation early when needed</li>
        <li>Escalate rapidly if oxygenation or ventilation does not recover</li>
    </ul>
</div>
HTML,
        'micro_check' => [
            'tone' => 'danger',
            'eyebrow' => 'Rescue sequence',
            'title' => 'Quick Sedation Rescue Decision',
            'prompt' => 'A sedated patient becomes apneic with falling chest motion. What is the most important immediate priority?',
            'options' => [
                'A' => 'Continue the procedure quickly',
                'B' => 'Airway repositioning and ventilation support',
                'C' => 'Wait for the oxygen saturation to fall further',
                'D' => 'Start discharge paperwork',
            ],
            'answer' => 'B',
            'explanation' => 'Sedation rescue begins with airway and ventilation support, not delayed response.',
            'success_message' => 'Correct. Rescue the airway and ventilation first.',
            'failure_message' => 'The right answer is airway and ventilation support now.',
        ],
        'flashcards' => [
            [
                'tone' => 'success',
                'front_eyebrow' => 'Recall',
                'front_title' => 'Adverse Event Rescue',
                'front_body' => 'What makes most sedation complications survivable?',
                'back_eyebrow' => 'Pearl',
                'back_title' => 'Remember',
                'back_body' => 'Sedation complications are usually survivable when the first rescue steps happen immediately.',
            ],
        ],
        'pearl' => 'Sedation complications are usually survivable when the first rescue steps happen immediately.',
    ],
    [
        'nav_title' => 'Recovery and Discharge',
        'title_html' => '<i class="fas fa-door-open text-green-100"></i> Recovery and Discharge Need Function, Stability, and Reliable Supervision',
        'subtitle' => 'Waking up is not the same as being discharge-ready.',
        'heading_html' => '<i class="fas fa-house-medical"></i> The patient should leave only when the sedation risk has truly drifted back down',
        'content_html' => 'Discharge after procedural sedation should require adequate mental status recovery, airway stability, hemodynamic stability, pain or procedure control, and reliable post-procedure supervision when needed. The team should document the sedative used, adverse events, recovery course, and discharge instructions rather than treating the case as “done” the moment the procedure is over.',
        'flashcards' => [
            [
                'tone' => 'primary',
                'front_eyebrow' => 'Recall',
                'front_title' => 'Recovery and Discharge',
                'front_body' => 'What marks the safe end of sedation?',
                'back_eyebrow' => 'Pearl',
                'back_title' => 'Remember',
                'back_body' => 'The safe end of sedation is documented recovery, not simply the end of the procedure.',
            ],
        ],
        'pearl' => 'The safe end of sedation is documented recovery, not simply the end of the procedure.',
    ],
];

$quizData = [
    [
        'q' => 'What is the most important procedural sedation principle?',
        'opts' => [
            'A' => 'The chosen drug guarantees the intended depth',
            'B' => 'The team must be able to rescue a patient who becomes more deeply sedated than intended',
            'C' => 'Monitoring is optional for short procedures',
            'D' => 'Fasting status is the only decision factor',
        ],
        'ans' => 'B',
        'exp' => 'Sedation safety centers on rescue capability because patients can drift deeper than intended.',
    ],
    [
        'q' => 'Which monitoring tool is especially useful because ventilation changes often appear before desaturation?',
        'opts' => [
            'A' => 'Capnography',
            'B' => 'Temperature strip only',
            'C' => 'Urine dipstick',
            'D' => 'Skin marker',
        ],
        'ans' => 'A',
        'exp' => 'Capnography can reveal hypoventilation or apnea earlier than pulse oximetry alone.',
    ],
    [
        'q' => 'Which pre-sedation finding should most strongly modify the rescue plan?',
        'opts' => [
            'A' => 'Predicted difficult mask ventilation',
            'B' => 'A patient asking many questions',
            'C' => 'A short procedure',
            'D' => 'A fully normal airway and physiology',
        ],
        'ans' => 'A',
        'exp' => 'Predicted difficult mask ventilation changes staffing, equipment, and rescue thinking before sedation starts.',
    ],
    [
        'q' => 'What is the immediate priority when a sedated patient becomes apneic?',
        'opts' => [
            'A' => 'Continue the procedure',
            'B' => 'Airway repositioning and ventilation support',
            'C' => 'Delay action until saturations worsen',
            'D' => 'Ignore the capnography change',
        ],
        'ans' => 'B',
        'exp' => 'Sedation rescue starts with airway and ventilation support.',
    ],
    [
        'q' => 'Which statement about discharge after procedural sedation is best?',
        'opts' => [
            'A' => 'The procedure finishing is enough',
            'B' => 'Recovery requires stable airway, circulation, mental status, and appropriate supervision',
            'C' => 'Documentation is optional',
            'D' => 'Monitoring can stop as soon as the first eye opening occurs',
        ],
        'ans' => 'B',
        'exp' => 'Safe discharge depends on documented recovery, not only the procedure being complete.',
    ],
];

$courseConfig = [
    'title' => 'Procedural Sedation in the Emergency Department',
    'subtitle' => 'Rescue Readiness, Airway Risk, Monitoring, Drug Choice, Adverse Events, and Recovery',
    'author' => 'AAliMD',
    'year' => '2026',
    'theme' => 'theme-procedural-sedation.css',
    'estimated_minutes' => 22,
    'inline_style' => <<<'CSS'
.psx-lab {
    display: grid;
    gap: 1rem;
    margin-top: 1rem;
}

.psx-lab__intro {
    padding: 1rem 1.1rem;
    border-radius: 1.15rem;
    border: 1px solid rgba(14, 165, 233, 0.18);
    background: linear-gradient(135deg, rgba(14, 165, 233, 0.08), rgba(129, 140, 248, 0.12));
}

.psx-lab__eyebrow,
.psx-panel__eyebrow {
    display: inline-flex;
    align-items: center;
    gap: 0.35rem;
    font-size: 0.72rem;
    letter-spacing: 0.14em;
    text-transform: uppercase;
    font-weight: 800;
    color: var(--primary);
    margin-bottom: 0.5rem;
}

.psx-lab__intro h3,
.psx-panel h3 {
    margin: 0 0 0.45rem;
    font-size: 1.08rem;
    font-weight: 800;
    color: var(--text-main);
}

.psx-lab__intro p,
.psx-panel p {
    margin: 0;
    color: var(--text-muted);
    line-height: 1.6;
}

.psx-chip-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(170px, 1fr));
    gap: 0.85rem;
}

.psx-chip {
    appearance: none;
    border: 1px solid rgba(99, 102, 241, 0.18);
    border-radius: 1.05rem;
    padding: 0.95rem 1rem;
    text-align: left;
    cursor: pointer;
    color: var(--text-main);
    background: linear-gradient(180deg, rgba(255, 255, 255, 0.96), rgba(244, 247, 255, 0.96));
    box-shadow: 0 18px 34px rgba(15, 23, 42, 0.06);
    transition: transform 160ms ease, box-shadow 160ms ease, border-color 160ms ease, background 160ms ease;
}

.psx-chip:hover,
.psx-chip:focus-visible {
    transform: translateY(-1px);
    border-color: rgba(79, 70, 229, 0.44);
    box-shadow: 0 20px 36px rgba(79, 70, 229, 0.15);
    outline: none;
}

.psx-chip.is-active {
    border-color: rgba(79, 70, 229, 0.76);
    background: linear-gradient(180deg, rgba(99, 102, 241, 0.16), rgba(129, 140, 248, 0.09));
    box-shadow: 0 22px 40px rgba(79, 70, 229, 0.18);
}

.psx-chip__title {
    display: block;
    font-size: 0.98rem;
    font-weight: 800;
    margin-bottom: 0.35rem;
}

.psx-chip__meta {
    display: block;
    font-size: 0.83rem;
    color: var(--text-muted);
}

.psx-panel {
    border-radius: 1.15rem;
    border: 1px solid rgba(99, 102, 241, 0.18);
    background: linear-gradient(160deg, rgba(248, 250, 252, 0.98), rgba(236, 242, 255, 0.98));
    padding: 1.1rem 1.15rem;
    box-shadow: inset 0 1px 0 rgba(255, 255, 255, 0.7), 0 18px 34px rgba(15, 23, 42, 0.05);
}

.psx-panel__grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
    gap: 0.8rem;
    margin-top: 1rem;
}

.psx-panel__fact {
    padding: 0.9rem 0.95rem;
    border-radius: 0.95rem;
    background: rgba(255, 255, 255, 0.76);
    border: 1px solid rgba(148, 163, 184, 0.2);
}

.psx-panel__fact span {
    display: block;
    font-size: 0.72rem;
    letter-spacing: 0.12em;
    text-transform: uppercase;
    font-weight: 800;
    color: var(--text-muted);
    margin-bottom: 0.45rem;
}

:is(html[data-theme="dark"], html.dark-mode, body.dark-mode, .dark-mode) .psx-lab__intro,
:is(html[data-theme="dark"], html.dark-mode, body.dark-mode, .dark-mode) .psx-panel,
:is(html[data-theme="dark"], html.dark-mode, body.dark-mode, .dark-mode) .psx-chip,
:is(html[data-theme="dark"], html.dark-mode, body.dark-mode, .dark-mode) .psx-panel__fact {
    color: var(--text-main);
}

:is(html[data-theme="dark"], html.dark-mode, body.dark-mode, .dark-mode) .psx-lab__intro {
    background: linear-gradient(135deg, rgba(14, 165, 233, 0.16), rgba(99, 102, 241, 0.18));
    border-color: rgba(96, 165, 250, 0.22);
}

:is(html[data-theme="dark"], html.dark-mode, body.dark-mode, .dark-mode) .psx-chip {
    background: linear-gradient(180deg, rgba(15, 23, 42, 0.92), rgba(30, 41, 59, 0.92));
}

:is(html[data-theme="dark"], html.dark-mode, body.dark-mode, .dark-mode) .psx-panel {
    background: linear-gradient(160deg, rgba(15, 23, 42, 0.95), rgba(30, 41, 59, 0.96));
}

:is(html[data-theme="dark"], html.dark-mode, body.dark-mode, .dark-mode) .psx-panel__fact {
    background: rgba(15, 23, 42, 0.66);
}
CSS,
    'inline_script' => <<<'JS'
(() => {
    const asaData = {
        asa12: {
            eyebrow: 'ASA risk',
            title: 'ASA I-II',
            body: 'Healthy patients and those with mild stable disease are the most forgiving ED sedation candidates when the airway and procedure are otherwise straightforward.',
            riskLabel: 'What changes',
            risk: 'The baseline cardiopulmonary reserve is usually favorable, so the main risk comes from the drug, airway, and team setup.',
            moveLabel: 'Best first move',
            move: 'Proceed with standard monitoring and rescue preparation, but do not let familiarity make you sloppy.'
        },
        asa3: {
            eyebrow: 'ASA risk',
            title: 'ASA III',
            body: 'Severe systemic disease raises the odds that a routine sedative dose becomes a hemodynamic or ventilatory event.',
            riskLabel: 'What changes',
            risk: 'Heart failure, COPD, OSA, or major metabolic disease narrows the safety margin and makes stacking doses more dangerous.',
            moveLabel: 'Best first move',
            move: 'Slow the plan down, assign a dedicated airway watcher, and decide early whether a different drug or higher-acuity setting is wiser.'
        },
        asa45: {
            eyebrow: 'ASA risk',
            title: 'ASA IV-V',
            body: 'This physiology is already unstable enough that ED procedural sedation can become an airway or shock problem very quickly.',
            riskLabel: 'What changes',
            risk: 'The procedure may still need to happen, but the tolerance for apnea, vasodilation, or aspiration is much lower.',
            moveLabel: 'Best first move',
            move: 'Escalate planning early: senior airway help, full rescue equipment, and an honest discussion about whether the OR, ICU, or different technique is safer.'
        },
        asae: {
            eyebrow: 'ASA modifier',
            title: 'Emergency modifier',
            body: 'The “E” does not lower risk. It only explains why the team may accept risk because the painful or dangerous condition cannot wait.',
            riskLabel: 'What changes',
            risk: 'Urgency may justify sedation despite fasting or comorbidity, but it does not erase aspiration, airway, or hemodynamic concerns.',
            moveLabel: 'Best first move',
            move: 'Say the tradeoff out loud: why the procedure is urgent, which risks you are accepting, and how the team will mitigate them.'
        }
    };

    const airwayData = {
        mallampati: {
            eyebrow: 'Airway risk',
            title: 'Mallampati III-IV',
            body: 'Limited oropharyngeal view does not automatically forbid ED sedation, but it should raise concern for obstruction, difficult rescue, and limited room for complacency.',
            riskLabel: 'What changes',
            risk: 'If the patient drifts deeper, mask ventilation and rescue positioning may be harder than expected.',
            moveLabel: 'Best first move',
            move: 'Keep suction, BVM, oral/nasal airways, and escalation tools open and close. If multiple red flags cluster, get extra help before dosing.'
        },
        osa: {
            eyebrow: 'Airway risk',
            title: 'OSA / obesity',
            body: 'These patients can lose upper-airway tone quickly and may desaturate later than their ventilation fails.',
            riskLabel: 'What changes',
            risk: 'Mask seal, jaw-thrust dependence, and hypoventilation risk all go up when sedation deepens.',
            moveLabel: 'Best first move',
            move: 'Pre-position well, keep capnography visible, and be ready to support ventilation early rather than waiting for the sat to drift.'
        },
        trauma: {
            eyebrow: 'Airway risk',
            title: 'Trauma / blood / secretions',
            body: 'Facial trauma, oral bleeding, vomiting, or heavy secretions can turn a modest sedation problem into a suction-and-oxygenation emergency.',
            riskLabel: 'What changes',
            risk: 'Bag-mask effectiveness and visualization worsen when the airway is contaminated.',
            moveLabel: 'Best first move',
            move: 'Set up suction first, plan who owns airway contamination, and know when you would stop the procedure and convert to full airway control.'
        },
        plan: {
            eyebrow: 'Rescue sequence',
            title: 'Know the next three steps before dosing',
            body: 'The team should not invent the rescue algorithm after apnea begins. Everyone should know the immediate airway sequence.',
            riskLabel: 'What changes',
            risk: 'Confusion costs seconds, and most sedation harm lives in those first rescue seconds.',
            moveLabel: 'Best first move',
            move: 'Name the sequence now: stop dosing, reposition, jaw thrust, BVM, suction, call for escalation if recovery is not immediate.'
        }
    };

    const agentData = {
        ketamine: {
            eyebrow: 'Agent fit',
            title: 'Ketamine',
            body: 'Ketamine is especially useful when the procedure is painful and you want dissociation plus analgesia with less hemodynamic collapse than propofol.',
            riskLabel: 'Best fit',
            risk: 'Fracture reduction, abscess drainage, and painful ED procedures when maintaining respiratory drive matters.',
            moveLabel: 'Watch for',
            move: 'Laryngospasm, emesis, and recovery agitation still require real monitoring and rescue planning.'
        },
        propofol: {
            eyebrow: 'Agent fit',
            title: 'Propofol',
            body: 'Propofol is attractive when you want rapid onset and rapid recovery, but only if the team can absorb apnea and blood-pressure drops safely.',
            riskLabel: 'Best fit',
            risk: 'Short procedures or imaging-type goals when fast recovery matters and the patient has physiologic reserve.',
            moveLabel: 'Watch for',
            move: 'Apnea and hypotension. Push it gently and expect to rescue ventilation faster than your monitor alarms.'
        },
        etomidate: {
            eyebrow: 'Agent fit',
            title: 'Etomidate',
            body: 'Etomidate earns its keep when blood-pressure reserve is poor and a brief hypnotic effect is enough for the procedure.',
            riskLabel: 'Best fit',
            risk: 'Cardioversion or unstable physiology where hypotension is the complication you most want to avoid.',
            moveLabel: 'Watch for',
            move: 'Myoclonus and the fact that etomidate gives hypnosis, not analgesia. Painful procedures may still need another plan.'
        },
        combo: {
            eyebrow: 'Combination risk',
            title: 'Opioid plus benzodiazepine / ketofol',
            body: 'Combinations can be elegant or dangerous. Synergy is real, and so is dose stacking.',
            riskLabel: 'Best fit',
            risk: 'Selected patients where you intentionally want balanced effects, not when you are improvising around poor planning.',
            moveLabel: 'Watch for',
            move: 'Respect the “one plus one equals three” problem: mixed sedatives often deepen ventilation failure faster than teams expect.'
        }
    };

    function bindSedationLab(selector, data) {
        document.querySelectorAll(selector).forEach((root) => {
            const chips = Array.from(root.querySelectorAll('.psx-chip'));
            const nodes = {
                eyebrow: root.querySelector('[data-role="eyebrow"]'),
                title: root.querySelector('[data-role="title"]'),
                body: root.querySelector('[data-role="body"]'),
                riskLabel: root.querySelector('[data-role="risk_label"]'),
                risk: root.querySelector('[data-role="risk"]'),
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
                if (nodes.riskLabel) nodes.riskLabel.textContent = item.riskLabel;
                if (nodes.risk) nodes.risk.textContent = item.risk;
                if (nodes.moveLabel) nodes.moveLabel.textContent = item.moveLabel;
                if (nodes.move) nodes.move.textContent = item.move;
            }

            chips.forEach((chip) => {
                chip.addEventListener('click', () => render(chip.dataset.key));
            });

            if (chips[0]) {
                render(chips[0].dataset.key);
            }
        });
    }

    bindSedationLab('[data-psx-asa-root]', asaData);
    bindSedationLab('[data-psx-airway-root]', airwayData);
    bindSedationLab('[data-psx-agent-root]', agentData);
})();
JS,
    'hero' => [
        'icon' => 'fas fa-syringe',
        'eyebrow' => 'Resuscitation Skills Course',
        'title' => 'Procedural sedation becomes safer when the team plans for rescue before the first medication is pushed.',
        'description' => 'This shell course teaches the ED approach to procedural sedation: rescue mindset, pre-sedation assessment, airway risk, fasting and urgency, monitoring, drug selection, adverse-event rescue, and recovery.',
        'highlights' => [
            ['icon' => 'fas fa-book-open', 'title' => count($sedationSlides) . ' Learning Slides', 'text' => 'From pre-sedation screening to recovery'],
            ['icon' => 'fas fa-lungs', 'title' => 'Rescue First', 'text' => 'Sedation safety is built on airway and ventilation rescue'],
            ['icon' => 'fas fa-clipboard-check', 'title' => count($quizData) . ' Quiz Questions', 'text' => 'Rapid retention for safe sedation decisions'],
        ],
        'callout_title' => 'Clinical Theme',
        'callout_html' => 'Use this course as the ED front-door map for safer procedural sedation, not only as a drug comparison sheet.',
    ],
    'objectives' => [
        [
            'title' => 'Knowledge Goals',
            'icon' => 'fas fa-brain',
            'items' => [
                'Understand the sedation continuum and why rescue capability matters more than intended depth labels alone',
                'Recognize airway, aspiration, monitoring, and drug-selection factors that change risk before the procedure starts',
                'Identify early rescue steps for apnea, hypoxia, hypotension, and other sedation complications',
            ],
        ],
        [
            'title' => 'Clinical Skills',
            'icon' => 'fas fa-stethoscope',
            'items' => [
                'Run a safer pre-sedation screen that changes staffing, equipment, and rescue planning',
                'Choose monitoring and drug strategies that match the patient physiology and procedure needs',
                'Make more reliable recovery and discharge decisions after ED sedation',
            ],
        ],
    ],
    'slides' => $sedationSlides,
    'summary' => [
        'core_points' => [
            'Procedural sedation safety depends on rescue capability and continuous monitoring',
            'Airway, aspiration, and hemodynamic risk should be assessed before the first sedative dose',
            'Capnography helps because ventilation failure often appears before desaturation',
            'Recovery and discharge require documented physiologic and functional recovery',
        ],
        'pearl_points' => [
            'The best sedative changes with the patient and procedure',
            'Airway rescue planning matters more than favorite-drug loyalty',
            'Urgency can outweigh fasting, but only with honest risk planning',
            'Most sedation complications are won or lost in the first rescue steps',
        ],
        'callout_html' => 'Use the quiz to lock in rescue readiness, capnography value, airway-risk thinking, adverse-event response, and safe discharge criteria.',
    ],
    'quiz' => $quizData,
    'references' => [
        [
            'title' => 'Core Sedation Standards',
            'icon' => 'fas fa-book-medical',
            'tone' => 'primary',
            'items' => [
                ['text' => 'ASA Statement on Continuum of Depth of Sedation', 'url' => 'https://www.asahq.org/standards-and-practice-parameters/statement-on-continuum-of-depth-of-sedation-definition-of-general-anesthesia-and-levels-of-sedationanalgesia'],
                ['text' => 'ASA Practice Guidelines for Moderate Procedural Sedation and Analgesia', 'url' => 'https://pubmed.ncbi.nlm.nih.gov/28114147/'],
                ['text' => 'ACEP Clinical Policy / literature framing on ED procedural sedation and analgesia', 'url' => 'https://pubmed.ncbi.nlm.nih.gov/30777045/'],
            ],
        ],
        [
            'title' => 'Monitoring and Adverse Event Literature',
            'icon' => 'fas fa-wave-square',
            'tone' => 'warning',
            'items' => [
                ['text' => 'Systematic review of capnography during procedural sedation', 'url' => 'https://pubmed.ncbi.nlm.nih.gov/29317111/'],
                ['text' => 'Ketamine, propofol, and adverse-event review in ED sedation practice', 'url' => 'https://pubmed.ncbi.nlm.nih.gov/36184183/'],
                'Use these with local ED sedation, airway rescue, and discharge protocols.',
            ],
        ],
    ],
    'completion_cards' => [
        ['icon' => 'fas fa-lungs', 'title' => 'Rescue Readiness', 'text' => 'You now have a stronger rescue-first mindset for ED procedural sedation.'],
        ['icon' => 'fas fa-wave-square', 'title' => 'Monitoring Discipline', 'text' => 'You strengthened your use of capnography and physiologic monitoring during sedation.'],
        ['icon' => 'fas fa-door-open', 'title' => 'Safer Recovery', 'text' => 'You can now make clearer recovery and discharge decisions after sedation events.'],
    ],
    'completion_message' => 'You have successfully completed the Procedural Sedation in the Emergency Department course.',
];

require_once __DIR__ . '/../../includes/course_shell_renderer.php';
