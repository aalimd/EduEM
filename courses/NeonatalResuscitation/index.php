<?php
$nrpSlides = [
    [
        'nav_title' => 'Preparation',
        'title_html' => '<i class="fas fa-baby text-sky-100"></i> Neonatal Resuscitation Starts Before the Baby Arrives',
        'subtitle' => 'The safest resuscitation team is already briefed, warmed, equipped, and role-assigned.',
        'heading_html' => '<i class="fas fa-people-group"></i> Preparation is the first resuscitation step',
        'content_html' => 'Neonatal resuscitation outcomes depend heavily on preparation. The team should know gestational age, expected number of babies, amniotic fluid concerns, maternal risk factors, and whether extra airway or vascular support may be needed. Warmth, ventilation equipment, oxygen blending, pulse oximetry, and medication readiness should be confirmed before delivery.',
        'extra_html' => <<<'HTML'
<div class="grid-3 mt-6">
    <div class="icon-card">
        <i class="fas fa-temperature-high"></i>
        <h3>Warmth</h3>
        <p>Thermal control matters immediately, especially in preterm infants.</p>
    </div>
    <div class="icon-card">
        <i class="fas fa-lungs"></i>
        <h3>Ventilation Gear</h3>
        <p>Mask, T-piece or bag, suction, alternative airway tools, and oxygen strategy must be checked first.</p>
    </div>
    <div class="icon-card">
        <i class="fas fa-user-nurse"></i>
        <h3>Clear Roles</h3>
        <p>One person leads, one ventilates, one tracks heart rate and timing, and one prepares escalation.</p>
    </div>
</div>
HTML,
        'pearl' => 'In neonatal resuscitation, equipment confusion is a clinical problem, not only an operational problem.',
    ],
    [
        'nav_title' => 'Initial Questions',
        'title_html' => '<i class="fas fa-clipboard-list text-indigo-100"></i> The Opening Questions Quickly Sort Who Needs Routine Care and Who Needs Intervention',
        'subtitle' => 'Term? Good tone? Breathing or crying? These are high-value first seconds.',
        'heading_html' => '<i class="fas fa-list-check"></i> First assessment is about vigor, breathing, and transition',
        'content_html' => 'The initial neonatal assessment asks whether the infant is term, has good tone, and is breathing or crying. A vigorous newborn with reassuring answers moves toward routine care and observation. A baby who is apneic, gasping, limp, or clearly not transitioning well needs active resuscitation and the team must move without delay.',
        'extra_html' => <<<'HTML'
<div class="nrx-lab mt-6" data-nrx-vigor-root>
    <div class="nrx-lab__intro">
        <span class="nrx-lab__eyebrow">Bring back the opening assessment drill</span>
        <h3>Tap the bedside question you are asking out loud</h3>
        <p>The first branch in newborn resuscitation is not abstract. It is built from term status, tone, and breathing.</p>
    </div>
    <div class="nrx-chip-grid">
        <button type="button" class="nrx-chip is-active" data-key="term">
            <span class="nrx-chip__title">Term?</span>
            <span class="nrx-chip__meta">How much transition reserve should you expect?</span>
        </button>
        <button type="button" class="nrx-chip" data-key="tone">
            <span class="nrx-chip__title">Tone?</span>
            <span class="nrx-chip__meta">Is the baby vigorous or depressed?</span>
        </button>
        <button type="button" class="nrx-chip" data-key="breathing">
            <span class="nrx-chip__title">Breathing?</span>
            <span class="nrx-chip__meta">Crying, gasping, or apnea?</span>
        </button>
        <button type="button" class="nrx-chip" data-key="branch">
            <span class="nrx-chip__title">Decision branch</span>
            <span class="nrx-chip__meta">Routine care or radiant warmer?</span>
        </button>
    </div>
    <div class="nrx-panel">
        <div class="nrx-panel__eyebrow" data-role="eyebrow"></div>
        <h3 data-role="title"></h3>
        <p data-role="body"></p>
        <div class="nrx-panel__grid">
            <div class="nrx-panel__fact">
                <span data-role="signal_label"></span>
                <p data-role="signal"></p>
            </div>
            <div class="nrx-panel__fact">
                <span data-role="move_label"></span>
                <p data-role="move"></p>
            </div>
        </div>
    </div>
</div>
HTML,
        'pearl' => 'The first neonatal branch is vigor and breathing, not memorizing the entire algorithm before acting.',
    ],
    [
        'nav_title' => 'Golden Minute',
        'title_html' => '<i class="fas fa-stopwatch text-amber-100"></i> The Golden Minute Is About Starting Effective Ventilation Fast When It Is Needed',
        'subtitle' => 'Ventilation remains the main life-saving intervention in newborn resuscitation.',
        'heading_html' => '<i class="fas fa-clock"></i> In neonatal resuscitation, time to effective breaths matters more than theatrical speed',
        'content_html' => 'The golden minute concept emphasizes that if the infant is apneic, gasping, or has a low heart rate due to failed transition, effective positive-pressure ventilation should begin promptly. The focus is on effective chest movement and response, not merely on rushing through motions.',
        'flashcards' => [[
            'tone' => 'warning',
            'front_eyebrow' => 'Core principle',
            'front_title' => 'What is the central life-saving intervention in most neonatal resuscitations?',
            'front_body' => 'Answer before flipping.',
            'back_eyebrow' => 'Answer',
            'back_title' => 'Effective ventilation',
            'back_body' => 'Most newborn resuscitation failures are ventilation failures before they are medication failures.',
        ]],
        'pearl' => 'The newborn who is not ventilated effectively will not be rescued by compressions alone.',
    ],
    [
        'nav_title' => 'Initial Steps',
        'title_html' => '<i class="fas fa-hand-holding-medical text-cyan-100"></i> Warm, Position, Clear Only When Needed, Dry, Stimulate, and Reassess',
        'subtitle' => 'Routine suctioning is not a reflex action for vigorous newborns.',
        'heading_html' => '<i class="fas fa-baby-carriage"></i> The early steps are simple, but they work only if the reassessment is honest',
        'content_html' => 'Initial neonatal steps include warming, positioning the airway, clearing secretions only when they obstruct breathing or ventilation, drying, stimulation, and reassessing breathing and heart rate. Routine suctioning in a vigorous newborn is not recommended. The room should pause to reassess after the initial steps rather than assuming they worked.',
        'pearl' => 'The point of the initial steps is to improve breathing and heart rate, not to perform a ritual unchanged in every baby.',
    ],
    [
        'nav_title' => 'PPV',
        'title_html' => '<i class="fas fa-mask-ventilator text-emerald-100"></i> Positive-Pressure Ventilation Is the Critical Skill in Neonatal Resuscitation',
        'subtitle' => 'Chest movement and heart-rate response tell you whether the ventilation is effective.',
        'heading_html' => '<i class="fas fa-lungs"></i> Effective PPV is judged by the baby, not by the confidence of the operator',
        'content_html' => 'When PPV is started, the team should look for visible chest movement and improvement in heart rate. If the baby is not responding, the priority is to improve ventilation quality rather than jumping too quickly to downstream steps. A falling or persistently low heart rate usually means the ventilation still is not effective enough.',
        'micro_check' => [
            'tone' => 'danger',
            'eyebrow' => 'Critical branch',
            'title' => 'Quick NRP Decision',
            'prompt' => 'A newborn remains bradycardic after ventilation begins. What should the team think first?',
            'options' => [
                'A' => 'The baby definitely needs epinephrine immediately',
                'B' => 'Ventilation may still be ineffective and should be optimized',
                'C' => 'Skip to discharge planning',
                'D' => 'Heart rate does not matter in newborn resuscitation',
            ],
            'answer' => 'B',
            'explanation' => 'Persistent bradycardia after starting PPV often means ventilation quality is still inadequate and must be corrected first.',
            'success_message' => 'Correct. Optimize ventilation first.',
            'failure_message' => 'In neonatal resuscitation, persistent bradycardia usually points back to ventilation quality first.',
        ],
        'pearl' => 'The heart rate is often the report card for your ventilation.',
    ],
    [
        'nav_title' => 'MR SOPA',
        'title_html' => '<i class="fas fa-screwdriver-wrench text-violet-100"></i> MR SOPA Is a Ventilation Correction Sequence, Not a Memory Game',
        'subtitle' => 'Use it when chest movement is poor and the baby is not responding.',
        'heading_html' => '<i class="fas fa-toolbox"></i> Structured troubleshooting prevents wasted seconds',
        'content_html' => 'When PPV is not producing chest movement, the NRP corrective sequence MR SOPA should be used: mask adjustment, reposition airway, suction if needed, open mouth, pressure increase, and alternative airway. The purpose is not simply recitation. It is to achieve effective ventilation fast.',
        'extra_html' => <<<'HTML'
<div class="card mt-6" style="border-left: 4px solid var(--primary);">
    <h3 style="font-weight: 700; margin-bottom: 1rem;"><i class="fas fa-list-ol"></i> MR SOPA sequence</h3>
    <ul class="space-y-2">
        <li>Mask adjustment</li>
        <li>Reposition airway</li>
        <li>Suction mouth and nose only when needed</li>
        <li>Open mouth</li>
        <li>Pressure increase</li>
        <li>Alternative airway</li>
    </ul>
</div>
<div class="nrx-lab mt-6" data-nrx-mrsopa-root>
    <div class="nrx-lab__intro">
        <span class="nrx-lab__eyebrow">Restore the old corrective-steps interaction</span>
        <h3>Choose the MR SOPA step you are using right now</h3>
        <p>This should feel like a rescue sequence, not a memorization test. Each step exists to create real chest movement.</p>
    </div>
    <div class="nrx-chip-grid">
        <button type="button" class="nrx-chip is-active" data-key="mask">
            <span class="nrx-chip__title">M</span>
            <span class="nrx-chip__meta">Mask adjustment</span>
        </button>
        <button type="button" class="nrx-chip" data-key="reposition">
            <span class="nrx-chip__title">R</span>
            <span class="nrx-chip__meta">Reposition airway</span>
        </button>
        <button type="button" class="nrx-chip" data-key="suction">
            <span class="nrx-chip__title">S / O</span>
            <span class="nrx-chip__meta">Suction and open mouth</span>
        </button>
        <button type="button" class="nrx-chip" data-key="pressure">
            <span class="nrx-chip__title">P</span>
            <span class="nrx-chip__meta">Pressure increase</span>
        </button>
        <button type="button" class="nrx-chip" data-key="airway">
            <span class="nrx-chip__title">A</span>
            <span class="nrx-chip__meta">Alternative airway</span>
        </button>
    </div>
    <div class="nrx-panel">
        <div class="nrx-panel__eyebrow" data-role="eyebrow"></div>
        <h3 data-role="title"></h3>
        <p data-role="body"></p>
        <div class="nrx-panel__grid">
            <div class="nrx-panel__fact">
                <span data-role="signal_label"></span>
                <p data-role="signal"></p>
            </div>
            <div class="nrx-panel__fact">
                <span data-role="move_label"></span>
                <p data-role="move"></p>
            </div>
        </div>
    </div>
</div>
HTML,
        'pearl' => 'MR SOPA is only useful if it ends with effective chest movement.',
    ],
    [
        'nav_title' => 'Compressions',
        'title_html' => '<i class="fas fa-heart-circle-bolt text-red-100"></i> Chest Compressions Enter Only After Effective Ventilation Is Established',
        'subtitle' => 'Most neonatal bradycardia is respiratory in origin until proven otherwise.',
        'heading_html' => '<i class="fas fa-heart-pulse"></i> Compressions do not replace poor ventilation',
        'content_html' => 'Chest compressions are indicated when the heart rate remains below the threshold despite effective ventilation. This is why the team must be confident the ventilation is actually effective before declaring the baby a compressions problem. Coordination, correct technique, and reassessment remain critical.',
        'pearl' => 'If the ventilation is poor, compressions can become a false escalation.',
    ],
    [
        'nav_title' => 'Epinephrine and Volume',
        'title_html' => '<i class="fas fa-syringe text-pink-100"></i> Medications and Volume Come After Ventilation and Compressions Are Already Working Well',
        'subtitle' => 'Epinephrine is not the opening act in newborn resuscitation.',
        'heading_html' => '<i class="fas fa-vials"></i> Medication timing is safest when the basic physiology is already being supported well',
        'content_html' => 'Epinephrine and volume expansion should be considered only after the team has established effective ventilation and appropriate compressions, and when the infant still is not responding as expected. Umbilical venous access may be required. Volume expansion becomes especially relevant when blood loss or shock is suspected.',
        'extra_html' => <<<'HTML'
<div class="nrx-lab mt-6" data-nrx-escalation-root>
    <div class="nrx-lab__intro">
        <span class="nrx-lab__eyebrow">Restore the escalation-threshold drill</span>
        <h3>Pick the heart-rate branch and see the next move</h3>
        <p>The algorithm gets easier when the team links each heart-rate bucket to one specific action.</p>
    </div>
    <div class="nrx-chip-grid">
        <button type="button" class="nrx-chip is-active" data-key="routine">
            <span class="nrx-chip__title">HR ≥ 100</span>
            <span class="nrx-chip__meta">Breathing and transition improving</span>
        </button>
        <button type="button" class="nrx-chip" data-key="ppv">
            <span class="nrx-chip__title">HR &lt; 100</span>
            <span class="nrx-chip__meta">Ventilation problem until proven otherwise</span>
        </button>
        <button type="button" class="nrx-chip" data-key="compressions">
            <span class="nrx-chip__title">HR &lt; 60 after effective PPV</span>
            <span class="nrx-chip__meta">Start coordinated compressions</span>
        </button>
        <button type="button" class="nrx-chip" data-key="epi">
            <span class="nrx-chip__title">Persistent HR &lt; 60</span>
            <span class="nrx-chip__meta">After ventilation + compressions</span>
        </button>
    </div>
    <div class="nrx-panel">
        <div class="nrx-panel__eyebrow" data-role="eyebrow"></div>
        <h3 data-role="title"></h3>
        <p data-role="body"></p>
        <div class="nrx-panel__grid">
            <div class="nrx-panel__fact">
                <span data-role="signal_label"></span>
                <p data-role="signal"></p>
            </div>
            <div class="nrx-panel__fact">
                <span data-role="move_label"></span>
                <p data-role="move"></p>
            </div>
        </div>
    </div>
</div>
HTML,
        'pearl' => 'If the basics are weak, the medication sequence will look worse than it really is.',
    ],
    [
        'nav_title' => 'Post-Resuscitation',
        'title_html' => '<i class="fas fa-temperature-three-quarters text-teal-100"></i> Post-Resuscitation Care Matters Because Survival Is Not the End of the Case',
        'subtitle' => 'Temperature, glucose, seizures, oxygenation, and transfer planning all matter after initial stabilization.',
        'heading_html' => '<i class="fas fa-bed-pulse"></i> The next phase is stabilization and neuroprotection',
        'content_html' => 'After return of adequate breathing and circulation, the infant still needs careful support: temperature control, glucose monitoring, oxygen and ventilation reassessment, seizure monitoring, blood pressure attention, and transfer or NICU coordination when appropriate. Therapeutic hypothermia considerations may arise in eligible infants with hypoxic-ischemic injury pathways.',
        'pearl' => 'A baby who survives the first minutes can still deteriorate if the stabilization phase is handled casually.',
    ],
    [
        'nav_title' => 'Ethics and Communication',
        'title_html' => '<i class="fas fa-comments text-indigo-100"></i> Team Communication, Family Communication, and Ethical Decision-Making Still Belong in the Resuscitation Room',
        'subtitle' => 'The technical algorithm is only part of the work.',
        'heading_html' => '<i class="fas fa-scale-balanced"></i> The team should know when to continue, escalate, transfer, and communicate honestly',
        'content_html' => 'Neonatal resuscitation care includes shared language, documentation, family communication, and thoughtful handling of prolonged unsuccessful resuscitation. Ethical decisions should follow current NRP and institutional frameworks rather than being improvised under stress.',
        'pearl' => 'A technically strong resuscitation still needs clear leadership and communication.',
    ],
];

$quizData = [
    [
        'q' => 'What is the most important life-saving intervention in most neonatal resuscitations?',
        'opts' => [
            'A' => 'Immediate epinephrine',
            'B' => 'Effective ventilation',
            'C' => 'Immediate chest compressions for every infant',
            'D' => 'Routine suctioning',
        ],
        'ans' => 'B',
        'exp' => 'Ventilation is the core intervention in most neonatal resuscitation events.',
    ],
    [
        'q' => 'What should the team think first when heart rate remains low after PPV begins?',
        'opts' => [
            'A' => 'Ventilation may still be ineffective',
            'B' => 'Skip directly to discharge',
            'C' => 'Heart rate is not relevant',
            'D' => 'Stop monitoring',
        ],
        'ans' => 'A',
        'exp' => 'Persistent bradycardia often means ventilation still needs correction.',
    ],
    [
        'q' => 'What is the purpose of MR SOPA?',
        'opts' => [
            'A' => 'A medication checklist',
            'B' => 'A ventilation corrective sequence when chest movement is poor',
            'C' => 'A discharge score',
            'D' => 'A family communication script',
        ],
        'ans' => 'B',
        'exp' => 'MR SOPA is the structured corrective sequence for ineffective ventilation.',
    ],
    [
        'q' => 'When do chest compressions belong in neonatal resuscitation?',
        'opts' => [
            'A' => 'Before trying ventilation',
            'B' => 'Only after effective ventilation has been established and the heart rate remains critically low',
            'C' => 'For every apneic baby automatically',
            'D' => 'Only after discharge',
        ],
        'ans' => 'B',
        'exp' => 'Compressions come after effective ventilation has been established and the heart rate remains low.',
    ],
    [
        'q' => 'Which statement about post-resuscitation care is best?',
        'opts' => [
            'A' => 'The case ends once the baby cries',
            'B' => 'Post-resuscitation care includes temperature, glucose, oxygenation, neurologic monitoring, and transfer planning',
            'C' => 'Monitoring is unnecessary after initial stabilization',
            'D' => 'Family communication is optional',
        ],
        'ans' => 'B',
        'exp' => 'Post-resuscitation stabilization remains a critical part of neonatal care.',
    ],
];

$courseConfig = [
    'title' => 'Neonatal Resuscitation',
    'subtitle' => 'Preparation, Golden Minute, Effective Ventilation, MR SOPA, Compressions, Medications, and Post-Resuscitation Care',
    'author' => 'AAliMD',
    'year' => '2026',
    'theme' => 'theme-neonatal-resuscitation.css',
    'estimated_minutes' => 22,
    'inline_style' => <<<'CSS'
.nrx-lab {
    display: grid;
    gap: 1rem;
}

.nrx-lab__intro {
    padding: 1rem 1.1rem;
    border-radius: 1.15rem;
    border: 1px solid rgba(14, 165, 233, 0.18);
    background: linear-gradient(135deg, rgba(14, 165, 233, 0.08), rgba(16, 185, 129, 0.1));
}

.nrx-lab__eyebrow,
.nrx-panel__eyebrow {
    display: inline-flex;
    font-size: 0.72rem;
    font-weight: 800;
    letter-spacing: 0.14em;
    text-transform: uppercase;
    color: var(--primary);
    margin-bottom: 0.5rem;
}

.nrx-lab__intro h3,
.nrx-panel h3 {
    margin: 0 0 0.45rem;
    font-size: 1.08rem;
    font-weight: 800;
    color: var(--text-main);
}

.nrx-lab__intro p,
.nrx-panel p {
    margin: 0;
    color: var(--text-muted);
    line-height: 1.6;
}

.nrx-chip-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(160px, 1fr));
    gap: 0.85rem;
}

.nrx-chip {
    appearance: none;
    border: 1px solid rgba(14, 116, 144, 0.18);
    border-radius: 1.05rem;
    padding: 0.95rem 1rem;
    text-align: left;
    cursor: pointer;
    color: var(--text-main);
    background: linear-gradient(180deg, rgba(255, 255, 255, 0.96), rgba(240, 253, 250, 0.96));
    box-shadow: 0 18px 34px rgba(15, 23, 42, 0.06);
    transition: transform 160ms ease, box-shadow 160ms ease, border-color 160ms ease, background 160ms ease;
}

.nrx-chip:hover,
.nrx-chip:focus-visible {
    transform: translateY(-1px);
    border-color: rgba(14, 116, 144, 0.44);
    box-shadow: 0 20px 36px rgba(8, 145, 178, 0.16);
    outline: none;
}

.nrx-chip.is-active {
    border-color: rgba(13, 148, 136, 0.7);
    background: linear-gradient(180deg, rgba(45, 212, 191, 0.16), rgba(20, 184, 166, 0.08));
    box-shadow: 0 22px 40px rgba(20, 184, 166, 0.18);
}

.nrx-chip__title {
    display: block;
    font-size: 0.98rem;
    font-weight: 800;
    margin-bottom: 0.35rem;
}

.nrx-chip__meta {
    display: block;
    font-size: 0.83rem;
    color: var(--text-muted);
}

.nrx-panel {
    border-radius: 1.15rem;
    border: 1px solid rgba(14, 116, 144, 0.16);
    background: linear-gradient(160deg, rgba(248, 250, 252, 0.98), rgba(236, 253, 245, 0.98));
    padding: 1.1rem 1.15rem;
    box-shadow: inset 0 1px 0 rgba(255, 255, 255, 0.72), 0 18px 34px rgba(15, 23, 42, 0.05);
}

.nrx-panel__grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
    gap: 0.8rem;
    margin-top: 1rem;
}

.nrx-panel__fact {
    padding: 0.9rem 0.95rem;
    border-radius: 0.95rem;
    background: rgba(255, 255, 255, 0.78);
    border: 1px solid rgba(148, 163, 184, 0.18);
}

.nrx-panel__fact span {
    display: block;
    font-size: 0.72rem;
    font-weight: 800;
    letter-spacing: 0.12em;
    text-transform: uppercase;
    color: var(--text-muted);
    margin-bottom: 0.45rem;
}

.dark-mode .nrx-lab__intro,
.dark-mode .nrx-panel,
.dark-mode .nrx-chip,
.dark-mode .nrx-panel__fact {
    color: var(--text-main);
}

.dark-mode .nrx-lab__intro {
    background: linear-gradient(135deg, rgba(14, 165, 233, 0.16), rgba(20, 184, 166, 0.18));
}

.dark-mode .nrx-chip {
    background: linear-gradient(180deg, rgba(15, 23, 42, 0.92), rgba(22, 78, 99, 0.88));
}

.dark-mode .nrx-panel {
    background: linear-gradient(160deg, rgba(15, 23, 42, 0.95), rgba(19, 78, 74, 0.92));
}

.dark-mode .nrx-panel__fact {
    background: rgba(15, 23, 42, 0.66);
}
CSS,
    'inline_script' => <<<'JS'
(() => {
    const vigorData = {
        term: {
            eyebrow: 'Initial assessment',
            title: 'Term?',
            body: 'A term infant usually has more transition reserve, but prematurity should immediately widen concern about temperature loss, respiratory failure, and the need for extra support.',
            signalLabel: 'What the answer means',
            signal: 'Preterm does not guarantee resuscitation, but it lowers the margin for delay and error.',
            moveLabel: 'Best next move',
            move: 'If preterm or high risk, keep the warmer, ventilation gear, and escalation help mentally “closer” from the first second.'
        },
        tone: {
            eyebrow: 'Initial assessment',
            title: 'Tone?',
            body: 'Good flexed tone points toward better transition. A limp baby should push you toward active support instead of watchful optimism.',
            signalLabel: 'What the answer means',
            signal: 'Poor tone is a vigor red flag and often pairs with ineffective breathing or poor perfusion.',
            moveLabel: 'Best next move',
            move: 'Bring the infant to the warmer, start the initial steps, and reassess breathing and heart rate without delay.'
        },
        breathing: {
            eyebrow: 'Initial assessment',
            title: 'Breathing or crying?',
            body: 'A vigorous cry is reassuring. Gasping or apnea is not partial success; it is a ventilation problem until corrected.',
            signalLabel: 'What the answer means',
            signal: 'Breathing quality is one of the fastest clues to whether this baby will need PPV.',
            moveLabel: 'Best next move',
            move: 'If the baby is apneic or gasping, move toward effective ventilation fast rather than waiting for spontaneous recovery.'
        },
        branch: {
            eyebrow: 'Decision branch',
            title: 'Routine care or radiant warmer?',
            body: 'If the baby is term, has good tone, and is breathing or crying, routine care is reasonable. A “no” to any of those questions moves the infant into active assessment and support.',
            signalLabel: 'What the answer means',
            signal: 'This branch turns the first three observations into action instead of letting the team hover indecisively.',
            moveLabel: 'Best next move',
            move: 'Say the branch aloud so the whole room moves together: routine care versus active resuscitation steps.'
        }
    };

    const mrsopaData = {
        mask: {
            eyebrow: 'MR SOPA',
            title: 'Mask adjustment',
            body: 'The fastest fix is often seal-related. Re-seat the mask and make the interface honest before assuming the baby needs a bigger intervention.',
            signalLabel: 'Use this when',
            signal: 'You have poor chest rise and suspect leak around the mask or poor hand position.',
            moveLabel: 'Goal',
            move: 'Get visible chest movement before advancing down the sequence.'
        },
        reposition: {
            eyebrow: 'MR SOPA',
            title: 'Reposition airway',
            body: 'The sniffing position is not cosmetic. A small head tilt change can rescue ineffective ventilation fast.',
            signalLabel: 'Use this when',
            signal: 'Seal seems acceptable but the airway still looks closed or the chest is not rising.',
            moveLabel: 'Goal',
            move: 'Restore alignment and reassess chest motion and heart-rate response immediately.'
        },
        suction: {
            eyebrow: 'MR SOPA',
            title: 'Suction and open mouth',
            body: 'Secretions, a closed mouth, or upper-airway obstruction can make decent pressure look ineffective.',
            signalLabel: 'Use this when',
            signal: 'You suspect secretions or a blocked oral passage are preventing airflow.',
            moveLabel: 'Goal',
            move: 'Clear only what matters and create a patent path for the next assisted breath.'
        },
        pressure: {
            eyebrow: 'MR SOPA',
            title: 'Pressure increase',
            body: 'If the interface and airway are optimized but the chest still barely moves, increase pressure thoughtfully rather than endlessly repeating weak breaths.',
            signalLabel: 'Use this when',
            signal: 'You have a good seal and position but inadequate chest rise.',
            moveLabel: 'Goal',
            move: 'Deliver effective ventilation, not just a prettier rhythm.'
        },
        airway: {
            eyebrow: 'MR SOPA',
            title: 'Alternative airway',
            body: 'If mask ventilation is still not working, the team has to stop pretending the mask is enough and move to a more definitive airway.',
            signalLabel: 'Use this when',
            signal: 'The chest is still not moving after the earlier corrective steps.',
            moveLabel: 'Goal',
            move: 'Place an advanced airway promptly so the resuscitation can progress on a real ventilatory foundation.'
        }
    };

    const escalationData = {
        routine: {
            eyebrow: 'Heart-rate branch',
            title: 'HR at or above 100',
            body: 'If the baby is breathing effectively and the heart rate is up, the pathway shifts toward observation, support, and ongoing reassessment.',
            signalLabel: 'What this means',
            signal: 'The transition is improving and the immediate rescue phase may be ending.',
            moveLabel: 'Best next move',
            move: 'Continue thermal control, monitor, and decide whether the infant needs routine care or post-resuscitation support.'
        },
        ppv: {
            eyebrow: 'Heart-rate branch',
            title: 'HR below 100',
            body: 'This is a ventilation problem until proven otherwise. PPV belongs early and the team should judge success by chest movement and heart-rate response.',
            signalLabel: 'What this means',
            signal: 'Do not jump to compressions just because the heart rate is low.',
            moveLabel: 'Best next move',
            move: 'Start or optimize PPV and reassess quickly.'
        },
        compressions: {
            eyebrow: 'Heart-rate branch',
            title: 'HR below 60 after effective PPV',
            body: 'Now the algorithm truly widens. Chest compressions belong only after the team is confident the ventilation is effective.',
            signalLabel: 'What this means',
            signal: 'Poor PPV still masquerades as a compressions indication, so be sure the basics are real.',
            moveLabel: 'Best next move',
            move: 'Start coordinated 3:1 compressions with 100% oxygen while maintaining effective ventilation.'
        },
        epi: {
            eyebrow: 'Heart-rate branch',
            title: 'Persistent HR below 60 after compressions and ventilation',
            body: 'Epinephrine is a late escalation step in neonatal resuscitation, not the first rescue move.',
            signalLabel: 'What this means',
            signal: 'The team has already established effective ventilation and coordinated compressions, yet the heart rate remains critically low.',
            moveLabel: 'Best next move',
            move: 'Give epinephrine by the preferred route, think about access and possible blood loss, and keep the fundamentals strong.'
        }
    };

    function bindNrpLab(selector, data) {
        document.querySelectorAll(selector).forEach((root) => {
            const chips = Array.from(root.querySelectorAll('.nrx-chip'));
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
                nodes.eyebrow.textContent = item.eyebrow;
                nodes.title.textContent = item.title;
                nodes.body.textContent = item.body;
                nodes.signalLabel.textContent = item.signalLabel;
                nodes.signal.textContent = item.signal;
                nodes.moveLabel.textContent = item.moveLabel;
                nodes.move.textContent = item.move;
            }

            chips.forEach((chip) => chip.addEventListener('click', () => render(chip.dataset.key)));

            if (chips[0]) {
                render(chips[0].dataset.key);
            }
        });
    }

    bindNrpLab('[data-nrx-vigor-root]', vigorData);
    bindNrpLab('[data-nrx-mrsopa-root]', mrsopaData);
    bindNrpLab('[data-nrx-escalation-root]', escalationData);
})();
JS,
    'hero' => [
        'icon' => 'fas fa-baby',
        'eyebrow' => 'Resuscitation Skills Course',
        'title' => 'Neonatal resuscitation becomes safer when the team treats preparation and effective ventilation as the center of the algorithm.',
        'description' => 'This shell course teaches the newborn resuscitation approach: pre-delivery preparation, initial assessment, golden minute, effective PPV, MR SOPA, compressions, medications, post-resuscitation stabilization, and ethical communication.',
        'highlights' => [
            ['icon' => 'fas fa-book-open', 'title' => count($nrpSlides) . ' Learning Slides', 'text' => 'From pre-brief to post-resuscitation care'],
            ['icon' => 'fas fa-lungs', 'title' => 'Ventilation First', 'text' => 'Most neonatal resuscitation problems are solved through effective ventilation'],
            ['icon' => 'fas fa-clipboard-check', 'title' => count($quizData) . ' Quiz Questions', 'text' => 'Rapid retention for NRP-critical decisions'],
        ],
        'callout_title' => 'Clinical Theme',
        'callout_html' => 'Use this course as a neonatal resuscitation map anchored to preparation, effective breaths, honest reassessment, and team clarity.',
    ],
    'objectives' => [
        [
            'title' => 'Knowledge Goals',
            'icon' => 'fas fa-brain',
            'items' => [
                'Recognize the opening NRP questions and why effective ventilation dominates the early pathway',
                'Understand when MR SOPA, compressions, medications, and post-resuscitation support belong',
                'Identify the role of preparation, communication, and stabilization after initial recovery',
            ],
        ],
        [
            'title' => 'Clinical Skills',
            'icon' => 'fas fa-stethoscope',
            'items' => [
                'Run a clearer team-based newborn resuscitation sequence from preparation through reassessment',
                'Use heart-rate response to judge ventilation quality more accurately',
                'Make safer escalation and post-resuscitation support decisions for compromised infants',
            ],
        ],
    ],
    'slides' => $nrpSlides,
    'summary' => [
        'core_points' => [
            'Preparation is the first step in neonatal resuscitation',
            'Effective ventilation is the key life-saving intervention in most newborn resuscitations',
            'Persistent bradycardia often points back to inadequate ventilation first',
            'Post-resuscitation stabilization is part of the resuscitation, not an afterthought',
        ],
        'pearl_points' => [
            'MR SOPA only matters if it leads to better chest movement and heart-rate response',
            'Compressions should not outrun ventilation quality',
            'Medication decisions come after the fundamentals are working well',
            'Family and team communication are part of expert neonatal care',
        ],
        'callout_html' => 'Use the quiz to lock in the golden-minute mindset, PPV priorities, MR SOPA purpose, compression timing, and post-resuscitation care.',
    ],
    'quiz' => $quizData,
    'references' => [
        [
            'title' => 'NRP and AHA Guidance',
            'icon' => 'fas fa-book-medical',
            'tone' => 'primary',
            'items' => [
                ['text' => 'AHA / ILCOR Neonatal Resuscitation Highlights (2025 update pathway)', 'url' => 'https://cpr.heart.org/en/resuscitation-science/cpr-and-ecc-guidelines/neonatal-resuscitation'],
                ['text' => 'Neonatal Resuscitation: 2020 AHA Guidelines for CPR and ECC', 'url' => 'https://www.ahajournals.org/doi/10.1161/CIR.0000000000000902'],
                ['text' => 'Neonatal Resuscitation: Updated Guidelines from the AHA (AAFP summary)', 'url' => 'https://www.aafp.org/pubs/afp/issues/2021/1000/p425.html'],
            ],
        ],
        [
            'title' => 'Operational Support',
            'icon' => 'fas fa-temperature-three-quarters',
            'tone' => 'warning',
            'items' => [
                'Use these references alongside local NRP training standards, delivery-room checklists, and NICU transfer pathways.',
            ],
        ],
    ],
    'completion_cards' => [
        ['icon' => 'fas fa-baby', 'title' => 'Preparation Mindset', 'text' => 'You now have a stronger pre-brief and equipment-readiness approach to neonatal resuscitation.'],
        ['icon' => 'fas fa-lungs', 'title' => 'Ventilation First', 'text' => 'You strengthened the central role of effective PPV and heart-rate response in newborn rescue.'],
        ['icon' => 'fas fa-bed-pulse', 'title' => 'Beyond the First Minute', 'text' => 'You can now think more clearly about escalation, stabilization, and post-resuscitation support.'],
    ],
    'completion_message' => 'You have successfully completed the Neonatal Resuscitation course.',
];

require_once __DIR__ . '/../../includes/course_shell_renderer.php';
