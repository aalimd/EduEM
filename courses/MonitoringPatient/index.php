<?php
/** @note PHP 8.4+ runtime target (EduBasic modernization) */
$monitoringSlides = [
    [
        'nav_title' => 'Monitoring Mindset',
        'title_html' => '<i class="fas fa-monitor-waveform text-cyan-100"></i> Monitoring Is a Bedside Decision Tool, Not a Substitute for Looking at the Patient',
        'subtitle' => 'The strongest monitor users treat numbers as prompts for reassessment, not as complete answers.',
        'heading_html' => '<i class="fas fa-triangle-exclamation"></i> A good monitor supports clinical judgment. It does not replace it.',
        'content_html' => 'Patient monitoring is most valuable when it helps clinicians detect deterioration earlier, verify response to therapy, and escalate care before collapse. It becomes unsafe when alarms are ignored, artifacts are treated as truth, or the team trusts the screen more than the exam. The core mindset is simple: monitor the right patient, the right parameter, and the right trend for the right reason.',
        'extra_html' => <<<'HTML'
<div class="grid-3 mt-6">
    <div class="icon-card">
        <i class="fas fa-chart-line"></i>
        <h3>Trend Over Snapshot</h3>
        <p>A slow drift in vital signs often matters more than one isolated abnormal number.</p>
    </div>
    <div class="icon-card">
        <i class="fas fa-bell"></i>
        <h3>Alarm With Purpose</h3>
        <p>Every active alarm should correspond to a real clinical question or risk.</p>
    </div>
    <div class="icon-card">
        <i class="fas fa-user-doctor"></i>
        <h3>Return to the Bedside</h3>
        <p>A monitor should trigger direct reassessment, not passive observation from afar.</p>
    </div>
</div>
HTML,
        'flashcards' => [
            [
                'tone' => 'primary',
                'front_eyebrow' => 'Core principle',
                'front_title' => 'What is the safest way to use monitoring?',
                'front_body' => 'Answer before you flip.',
                'back_eyebrow' => 'Answer',
                'back_title' => 'As a bedside decision tool, not a bedside replacement',
                'back_body' => 'The monitor is strongest when it helps the clinician detect change and verify response, then returns them to direct patient assessment.',
            ],
        ],
        'pearl' => 'A monitor without a clinical question behind it becomes background noise very quickly.',
    ],
    [
        'nav_title' => 'Vital Sign Bundle',
        'title_html' => '<i class="fas fa-heart-pulse text-rose-100"></i> Vital Signs Work Best as a Bundle, Not as Separate Isolated Numbers',
        'subtitle' => 'Respiratory rate, pulse, pressure, temperature, oxygen saturation, and mental status tell a story together.',
        'heading_html' => '<i class="fas fa-layer-group"></i> The deterioration pattern often becomes obvious only when the parameters are read as a system',
        'content_html' => 'Respiratory rate, oxygen saturation, pulse, blood pressure, temperature, and neurologic status are the core bedside monitoring bundle for almost every acutely ill patient. NEWS2 was built around the same logic: these common parameters create a shared language for illness severity and escalation when they are tracked together rather than in isolation.',
        'extra_html' => <<<'HTML'
<div class="monitor-interactive mt-6" data-monitor-bundle-root>
    <div class="monitor-interactive__intro">
        <p class="monitor-interactive__eyebrow">Bring back the old bedside modules</p>
        <h3 class="monitor-interactive__title">Tap the vital-sign stream you want to interpret in context</h3>
        <p class="monitor-interactive__copy">This restores the old click-through monitoring feel so the learner can think in modules before integrating the whole trend again.</p>
    </div>
    <div class="monitor-choice-grid" role="tablist" aria-label="Vital sign bundle modules">
        <button type="button" class="monitor-choice is-active" data-monitor-bundle="respiratory" aria-selected="true">
            <span class="monitor-choice__label">Respiratory Rate</span>
            <span class="monitor-choice__sub">Often the earliest deterioration signal</span>
        </button>
        <button type="button" class="monitor-choice" data-monitor-bundle="pulse" aria-selected="false">
            <span class="monitor-choice__label">Pulse / Rhythm</span>
            <span class="monitor-choice__sub">Trend and context matter more than one number</span>
        </button>
        <button type="button" class="monitor-choice" data-monitor-bundle="pressure" aria-selected="false">
            <span class="monitor-choice__label">Blood Pressure</span>
            <span class="monitor-choice__sub">Normal pressure can still hide decline</span>
        </button>
        <button type="button" class="monitor-choice" data-monitor-bundle="spo2" aria-selected="false">
            <span class="monitor-choice__label">SpO2</span>
            <span class="monitor-choice__sub">Helpful, but incomplete</span>
        </button>
        <button type="button" class="monitor-choice" data-monitor-bundle="neuro" aria-selected="false">
            <span class="monitor-choice__label">Neuro / Temp</span>
            <span class="monitor-choice__sub">Confusion and fever change the story fast</span>
        </button>
    </div>
    <div class="monitor-panel" data-monitor-bundle-panel aria-live="polite">
            <div class="monitor-panel__headline">
                <span class="monitor-panel__pill">Respiratory trend</span>
                <h4 class="monitor-panel__title">Respiratory rate is often the earliest deterioration signal in the room.</h4>
            </div>
            <p class="monitor-panel__copy">A rising respiratory rate may be the first clue to sepsis, shock, metabolic acidosis, pain, or respiratory failure long before pressure falls or the team feels worried.</p>
            <div class="monitor-panel__grid">
                <div class="monitor-panel__card">
                    <h4>High-yield first move</h4>
                    <p>Look at the trend, the work of breathing, and whether the patient is compensating or tiring.</p>
                </div>
                <div class="monitor-panel__card">
                    <h4>Do not miss</h4>
                    <p>A “normal” oxygen saturation does not cancel a dangerous respiratory rate trend.</p>
                </div>
                <div class="monitor-panel__card">
                    <h4>ED next step</h4>
                    <p>Use respiratory rate as an early trigger for bedside reassessment and escalation.</p>
                </div>
            </div>
        </div>
</div>
<div class="grid-2 mt-6">
    <div class="card">
        <h3 style="font-weight: 700; margin-bottom: 0.75rem;">Watch for coherent patterns</h3>
        <ul class="space-y-2">
            <li>Tachypnea with rising heart rate before hypotension appears</li>
            <li>Falling mental status with relatively subtle early vital sign change</li>
            <li>Persistent fever plus new confusion suggesting sepsis or CNS infection</li>
            <li>Declining pressure plus falling urine output and cool extremities</li>
        </ul>
    </div>
    <div class="card">
        <h3 style="font-weight: 700; margin-bottom: 0.75rem;">Avoid single-number traps</h3>
        <ul class="space-y-2">
            <li>A normal SpO2 does not rule out shock</li>
            <li>A normal blood pressure does not rule out deterioration</li>
            <li>A “stable” heart rate may hide beta-blockade or conduction disease</li>
            <li>One normal reading does not erase the trend before it</li>
        </ul>
    </div>
</div>
HTML,
        'pearl' => 'When the vital signs disagree with the room’s comfort level, trust the trend and reassess the patient.',
    ],
    [
        'nav_title' => 'NEWS2 and Escalation',
        'title_html' => '<i class="fas fa-stopwatch text-amber-100"></i> Early Warning Scores Help Most When They Trigger a Faster Clinical Response, Not Just More Documentation',
        'subtitle' => 'NEWS2 is valuable because it standardizes deterioration language across teams and settings.',
        'heading_html' => '<i class="fas fa-arrow-up-right-dots"></i> Scores should support urgency, communication, and escalation, not replace judgment',
        'content_html' => 'The Royal College of Physicians describes NEWS2 as a standardized system for recognizing and responding to acute illness using six common physiologic variables plus oxygen need. It is useful because it turns deterioration into a common language, but it should never be used without clinical context. A high score should trigger timely bedside review, senior escalation, and cause-directed treatment rather than passive charting.',
        'extra_html' => <<<'HTML'
<div class="card mt-6" style="border-left: 4px solid var(--primary);">
    <h3 style="font-weight: 700; margin-bottom: 1rem;"><i class="fas fa-list-check"></i> High-yield NEWS2 habits</h3>
    <ul class="space-y-2">
        <li>Use the same scoring language during handoff and rapid response calls</li>
        <li>Track repeated scores to see whether treatment is working</li>
        <li>Do not let a modest score falsely reassure you if the patient looks worse</li>
        <li>New confusion counts as deterioration and should not be minimized</li>
    </ul>
</div>
HTML,
        'micro_check' => [
            'tone' => 'primary',
            'eyebrow' => 'Escalation logic',
            'title' => 'Quick Monitoring Decision',
            'prompt' => 'What is the best use of an early warning score like NEWS2?',
            'options' => [
                'A' => 'Use it instead of bedside reassessment',
                'B' => 'Use it as a common language for deterioration and escalation while still applying clinical judgment',
                'C' => 'Ignore it once the first score is documented',
                'D' => 'Apply it only to ICU patients',
            ],
            'answer' => 'B',
            'explanation' => 'NEWS2 is strongest as a standardized deterioration and response tool that works alongside clinical assessment.',
            'success_message' => 'Correct. The score supports action and communication, not passive charting.',
            'failure_message' => 'The goal is shared deterioration language plus bedside action, not replacing judgment.',
        ],
        'flashcards' => [
            [
                'tone' => 'primary',
                'front_eyebrow' => 'Recall',
                'front_title' => 'NEWS2 and Escalation',
                'front_body' => 'When is a track-and-trigger score actually useful?',
                'back_eyebrow' => 'Pearl',
                'back_title' => 'Remember',
                'back_body' => 'A score is useful only if it changes what the team does next.',
            ],
        ],
        'pearl' => 'A score is useful only if it changes what the team does next.',
    ],
    [
        'nav_title' => 'Telemetry',
        'title_html' => '<i class="fas fa-wave-square text-indigo-100"></i> Telemetry Should Answer a Rhythm Question, Not Serve as a Default Location Badge',
        'subtitle' => 'Appropriate monitoring reduces both missed events and alarm burden.',
        'heading_html' => '<i class="fas fa-heart"></i> Continuous ECG monitoring is most effective when the indication is explicit and reviewed daily',
        'content_html' => 'The AHA practice standards for electrocardiographic monitoring emphasize that telemetry should be used for clearly defined goals such as arrhythmia detection, ischemia surveillance in selected patients, or QT monitoring when risk is real. Overuse produces alarm fatigue and unnecessary workload, while underuse misses clinically meaningful events. A 2024 multicenter telemetry study also reinforced the value of daily reassessment of whether telemetry is still justified.',
        'extra_html' => <<<'HTML'
<div class="grid-2 mt-6">
    <div class="card">
        <h3 style="font-weight: 700; margin-bottom: 0.75rem;">Strong telemetry indications</h3>
        <ul class="space-y-2">
            <li>Unexplained syncope or ongoing arrhythmia concern</li>
            <li>Acute coronary syndromes and selected high-risk cardiac conditions</li>
            <li>Significant electrolyte disturbance or QT-risk monitoring</li>
            <li>Post-arrest or high-risk deteriorating patients when rhythm detection will change management</li>
        </ul>
    </div>
    <div class="card">
        <h3 style="font-weight: 700; margin-bottom: 0.75rem;">Telemetry pitfalls</h3>
        <ul class="space-y-2">
            <li>Leaving patients on telemetry after the rhythm question has ended</li>
            <li>Treating artifact as ventricular tachycardia without checking the patient</li>
            <li>Ignoring actionable alarms because too many nonactionable alarms are active</li>
            <li>Assuming telemetry alone is enough without blood pressure and oxygen monitoring</li>
        </ul>
    </div>
</div>
HTML,
        'flashcards' => [
            [
                'tone' => 'warning',
                'front_eyebrow' => 'Telemetry rule',
                'front_title' => 'What question should telemetry answer?',
                'front_body' => 'Be specific before you flip.',
                'back_eyebrow' => 'Answer',
                'back_title' => 'A rhythm, ischemia, or QT-risk question that changes management',
                'back_body' => 'Telemetry is best when the clinical team can state why the patient needs continuous ECG monitoring and when it should stop.',
            ],
        ],
        'pearl' => 'Telemetry without a reason becomes noise faster than it becomes protection.',
    ],
    [
        'nav_title' => 'SpO2 Limits',
        'title_html' => '<i class="fas fa-lungs text-sky-100"></i> Pulse Oximetry Is Essential, but It Does Not Tell You Everything About Oxygen Delivery or Ventilation',
        'subtitle' => 'SpO2 can look reassuring while the patient still deteriorates.',
        'heading_html' => '<i class="fas fa-droplet"></i> Use SpO2 as one part of respiratory monitoring, not as the whole respiratory story',
        'content_html' => 'Pulse oximetry is valuable because it is continuous and easy to use, but it has major blind spots. It can lag behind apnea during supplemental oxygen use, it may be unreliable with poor perfusion or motion, and it does not measure carbon dioxide clearance. A patient can have a normal oxygen saturation and still be in shock, tiring out, or retaining carbon dioxide.',
        'extra_html' => <<<'HTML'
<div class="grid-3 mt-6">
    <div class="card">
        <h3 style="font-weight: 700; margin-bottom: 0.75rem;">Can miss early ventilation failure</h3>
        <p style="margin: 0;">Supplemental oxygen may keep saturation normal while apnea or hypoventilation is already happening.</p>
    </div>
    <div class="card">
        <h3 style="font-weight: 700; margin-bottom: 0.75rem;">Can mislead in low perfusion</h3>
        <p style="margin: 0;">Shock, vasoconstriction, and motion reduce reliability of the waveform and the number.</p>
    </div>
    <div class="card">
        <h3 style="font-weight: 700; margin-bottom: 0.75rem;">Needs bedside correlation</h3>
        <p style="margin: 0;">Work of breathing, mentation, respiratory rate, and capnography often explain the real situation.</p>
    </div>
</div>
HTML,
        'flashcards' => [
            [
                'tone' => 'info',
                'front_eyebrow' => 'Recall',
                'front_title' => 'SpO2 Limits',
                'front_body' => 'Does a normal SpO2 mean breathing is fine?',
                'back_eyebrow' => 'Pearl',
                'back_title' => 'Remember',
                'back_body' => 'A normal SpO2 is not permission to stop looking at the patient’s breathing.',
            ],
        ],
        'pearl' => 'A normal SpO2 is not permission to stop looking at the patient’s breathing.',
    ],
    [
        'nav_title' => 'Capnography',
        'title_html' => '<i class="fas fa-chart-area text-emerald-100"></i> Capnography Gives an Earlier Window Into Ventilation Failure Than Pulse Oximetry Alone',
        'subtitle' => 'It is especially high yield in procedural sedation, airway confirmation, and deteriorating respiratory patients.',
        'heading_html' => '<i class="fas fa-wave-square"></i> ETCO2 trends often show danger before oxygen saturation falls',
        'content_html' => 'Capnography is most useful when ventilation failure would be dangerous and early detection matters. The ENA 2025 capnography guidance supports its use during procedural sedation and analgesia because airway obstruction and hypoventilation may appear on ETCO2 before desaturation is visible on pulse oximetry. It also remains valuable for waveform confirmation of endotracheal tube placement and for monitoring changing ventilation in selected critical care settings.',
        'extra_html' => <<<'HTML'
<div class="grid-2 mt-6">
    <div class="card">
        <h3 style="font-weight: 700; margin-bottom: 0.75rem;">High-yield uses</h3>
        <ul class="space-y-2">
            <li>Procedural sedation and analgesia</li>
            <li>Endotracheal tube confirmation with sustained waveform</li>
            <li>Tracking ventilation in worsening respiratory depression</li>
            <li>Detecting apnea earlier during oxygen therapy</li>
        </ul>
    </div>
    <div class="card">
        <h3 style="font-weight: 700; margin-bottom: 0.75rem;">Remember the limits</h3>
        <ul class="space-y-2">
            <li>Sampling line problems can create misleading values</li>
            <li>Low perfusion and severe lung disease complicate interpretation</li>
            <li>Waveform shape matters, not just the final number</li>
            <li>Capnography supports but does not replace the bedside exam</li>
        </ul>
    </div>
</div>
HTML,
        'micro_check' => [
            'tone' => 'success',
            'eyebrow' => 'Ventilation monitoring',
            'title' => 'Quick Respiratory Decision',
            'prompt' => 'Why is capnography especially useful during procedural sedation?',
            'options' => [
                'A' => 'It replaces direct patient observation',
                'B' => 'It can detect hypoventilation and apnea earlier than pulse oximetry alone',
                'C' => 'It measures blood pressure continuously',
                'D' => 'It makes telemetry unnecessary',
            ],
            'answer' => 'B',
            'explanation' => 'Capnography is valuable during sedation because ventilation compromise often appears on ETCO2 before desaturation is visible.',
            'success_message' => 'Correct. ETCO2 often warns the team earlier than SpO2 alone.',
            'failure_message' => 'The key advantage is earlier ventilation detection, especially during sedation and oxygen use.',
        ],
        'flashcards' => [
            [
                'tone' => 'warning',
                'front_eyebrow' => 'Recall',
                'front_title' => 'Capnography',
                'front_body' => 'Which monitor detects early ventilation failure first?',
                'back_eyebrow' => 'Pearl',
                'back_title' => 'Remember',
                'back_body' => 'If you care about early ventilation failure, capnography is often the monitor that sees it first.',
            ],
        ],
        'pearl' => 'If you care about early ventilation failure, capnography is often the monitor that sees it first.',
    ],
    [
        'nav_title' => 'Neuro and Urine Output',
        'title_html' => '<i class="fas fa-brain text-violet-100"></i> Neurologic Status and Urine Output Are Monitoring Parameters Too, Not Just Charting Tasks',
        'subtitle' => 'New confusion, falling GCS, and declining urine output often detect danger before more dramatic collapse.',
        'heading_html' => '<i class="fas fa-user-shield"></i> Perfusion and brain function belong in the monitoring strategy, not just on the note',
        'content_html' => 'A monitoring plan should include neurologic reassessment and output trends when clinical risk justifies them. NEWS2 already treats new confusion as a deterioration signal. Falling GCS or worsening agitation may signal hypoxia, sepsis, intracranial disease, or rising carbon dioxide. Declining urine output can be an early perfusion marker in shock, sepsis, dehydration, and renal injury rather than a late housekeeping detail.',
        'extra_html' => <<<'HTML'
<div class="grid-2 mt-6">
    <div class="card">
        <h3 style="font-weight: 700; margin-bottom: 0.75rem;">Neuro monitoring belongs when</h3>
        <ul class="space-y-2">
            <li>Sepsis, trauma, stroke, overdose, or sedation risk is present</li>
            <li>The patient is deteriorating or fluctuating mentally</li>
            <li>A new confusion pattern may be the first sign of serious decline</li>
        </ul>
    </div>
    <div class="card">
        <h3 style="font-weight: 700; margin-bottom: 0.75rem;">Urine output matters when</h3>
        <ul class="space-y-2">
            <li>Shock, sepsis, or major fluid shifts are in play</li>
            <li>Renal perfusion or AKI risk matters</li>
            <li>You need a trend that complements pressure, lactate, and bedside perfusion assessment</li>
        </ul>
    </div>
</div>
HTML,
        'flashcards' => [
            [
                'tone' => 'success',
                'front_eyebrow' => 'Recall',
                'front_title' => 'Neuro and Urine Output',
                'front_body' => 'Which early warnings show the patient is losing reserve?',
                'back_eyebrow' => 'Pearl',
                'back_title' => 'Remember',
                'back_body' => 'A new confusion signal or falling urine output can be the earliest warning that the patient is losing reserve.',
            ],
        ],
        'pearl' => 'A new confusion signal or falling urine output can be the earliest warning that the patient is losing reserve.',
    ],
    [
        'nav_title' => 'Invasive and Trend Monitoring',
        'title_html' => '<i class="fas fa-syringe text-amber-100"></i> Invasive Monitoring Is Helpful When It Answers a Real Hemodynamic Question, Not Just Because the Technology Exists',
        'subtitle' => 'Arterial lines, CVP trends, and other advanced tools work best when they are interpreted alongside the whole patient.',
        'heading_html' => '<i class="fas fa-chart-simple"></i> Use invasive data to sharpen decisions, not to decorate the room with numbers',
        'content_html' => 'Invasive monitoring can be useful when frequent arterial blood pressure measurement, blood sampling, or close hemodynamic trend tracking changes management. CVP and other invasive markers are much weaker as isolated static numbers than as part of a multimodal perfusion assessment. The most reliable habit is to interpret invasive data alongside pulse pressure, capillary refill, urine output, lactate, echo, and clinical response.',
        'extra_html' => <<<'HTML'
<div class="card mt-6" style="border-top: 4px solid var(--warning);">
    <h3 style="font-weight: 700; margin-bottom: 1rem;"><i class="fas fa-lightbulb"></i> High-yield rule</h3>
    <ul class="space-y-2">
        <li>Trends are usually more useful than single invasive numbers</li>
        <li>Damped lines, loose transducers, and poor leveling can create false reassurance or false panic</li>
        <li>Advanced monitoring should clarify a treatment question, not replace a multimodal perfusion exam</li>
    </ul>
</div>
HTML,
        'flashcards' => [
            [
                'tone' => 'warning',
                'front_eyebrow' => 'Interpretation pearl',
                'front_title' => 'What is the mistake with invasive hemodynamics?',
                'front_body' => 'Name it before you flip.',
                'back_eyebrow' => 'Answer',
                'back_title' => 'Treating a single static number as the whole truth',
                'back_body' => 'Advanced monitoring is strongest when used with trends, bedside perfusion assessment, and the rest of the physiology.',
            ],
        ],
        'pearl' => 'A beautifully displayed invasive number can still be wrong, and even a correct number can still be incomplete.',
    ],
    [
        'nav_title' => 'Alarm Hygiene and Escalation',
        'title_html' => '<i class="fas fa-bell-concierge text-teal-100"></i> Alarm Hygiene Is Patient Safety Work, Not a Workflow Nuisance',
        'subtitle' => 'The team should be able to tell which alarms are immediately actionable, which are likely artifact, and when rapid response is overdue.',
        'heading_html' => '<i class="fas fa-person-running"></i> Monitoring becomes lifesaving when alarms trigger verification, action, and escalation fast enough',
        'content_html' => 'Alarm fatigue is dangerous because too many low-value alerts make high-value deterioration easier to miss. The safest workflow is to confirm the signal, assess the patient, correct the obvious artifact, and escalate quickly when the change is real or the patient is clinically worse. Monitoring should feed into a rapid response mindset, not into endless delayed review.',
        'extra_html' => <<<'HTML'
<div class="monitor-interactive mt-6" data-monitor-alarm-root>
    <div class="monitor-interactive__intro">
        <p class="monitor-interactive__eyebrow monitor-interactive__eyebrow--danger">Restore the alarm drill</p>
        <h3 class="monitor-interactive__title">Tap the alarm type and decide what the safest first response is</h3>
        <p class="monitor-interactive__copy">This brings back the old “what do I do with this alarm?” teaching model, which is where monitoring safety usually succeeds or fails.</p>
    </div>
    <div class="monitor-choice-grid" role="tablist" aria-label="Alarm hygiene decisions">
        <button type="button" class="monitor-choice monitor-choice--danger is-active" data-monitor-alarm="artifact" aria-selected="true">
            <span class="monitor-choice__label">Likely Artifact</span>
            <span class="monitor-choice__sub">Loose lead, motion, damped line, bad sample</span>
        </button>
        <button type="button" class="monitor-choice monitor-choice--danger" data-monitor-alarm="desat" aria-selected="false">
            <span class="monitor-choice__label">Desaturation Alarm</span>
            <span class="monitor-choice__sub">Drop in SpO2 or poor waveform</span>
        </button>
        <button type="button" class="monitor-choice monitor-choice--danger" data-monitor-alarm="rhythm" aria-selected="false">
            <span class="monitor-choice__label">Rhythm Alarm</span>
            <span class="monitor-choice__sub">Possible tachyarrhythmia or telemetry event</span>
        </button>
        <button type="button" class="monitor-choice monitor-choice--danger" data-monitor-alarm="neuro" aria-selected="false">
            <span class="monitor-choice__label">New Confusion / Decline</span>
            <span class="monitor-choice__sub">Mental-status change despite “okay” numbers</span>
        </button>
    </div>
    <div class="monitor-panel monitor-panel--danger" data-monitor-alarm-panel aria-live="polite">
            <div class="monitor-panel__headline">
                <span class="monitor-panel__pill">Signal validation</span>
                <h4 class="monitor-panel__title">The first job is deciding whether the alarm represents the patient or the equipment.</h4>
            </div>
            <p class="monitor-panel__copy">Loose leads, motion, damped arterial lines, and poor sampling lines generate low-value alarms that still need verification.</p>
            <div class="monitor-panel__grid">
                <div class="monitor-panel__card">
                    <h4>High-yield first move</h4>
                    <p>Check the patient and the signal source at the same time.</p>
                </div>
                <div class="monitor-panel__card">
                    <h4>Do not miss</h4>
                    <p>Calling everything artifact too fast is how real deterioration gets missed.</p>
                </div>
                <div class="monitor-panel__card">
                    <h4>ED next step</h4>
                    <p>Fix the signal if it is false, but only after confirming the patient is actually okay.</p>
                </div>
            </div>
        </div>
</div>
<div class="grid-3 mt-6">
    <div class="card">
        <h3 style="font-weight: 700; margin-bottom: 0.75rem;">Fix the signal first</h3>
        <p style="margin: 0;">Loose leads, motion, damped lines, and blocked sampling lines create fake alarms that need troubleshooting.</p>
    </div>
    <div class="card">
        <h3 style="font-weight: 700; margin-bottom: 0.75rem;">Escalate sooner</h3>
        <p style="margin: 0;">Falling oxygenation, worsening mentation, recurrent arrhythmia, or failing response to treatment should shorten the escalation threshold.</p>
    </div>
    <div class="card">
        <h3 style="font-weight: 700; margin-bottom: 0.75rem;">Review daily</h3>
        <p style="margin: 0;">Telemetry and advanced alarms should be reassessed every day so the room is not full of low-value noise.</p>
    </div>
</div>
HTML,
        'pearl' => 'Good monitoring is active: validate, reassess, decide, escalate.',
    ],
];

$quizData = [
    [
        'q' => 'What is the safest overall principle of patient monitoring?',
        'opts' => [
            'A' => 'Treat every alarm as automatically true',
            'B' => 'Use monitoring to support bedside assessment and trend recognition',
            'C' => 'Rely on one normal vital sign to exclude deterioration',
            'D' => 'Use monitors instead of direct reassessment',
        ],
        'ans' => 'B',
        'exp' => 'Monitoring is safest when it supports bedside judgment, trend recognition, and escalation rather than replacing direct assessment.',
    ],
    [
        'q' => 'What is the best role of NEWS2 or a similar early warning score?',
        'opts' => [
            'A' => 'Replace clinical judgment',
            'B' => 'Provide a shared deterioration and escalation language',
            'C' => 'Apply only in ICU patients',
            'D' => 'Ignore repeated trends once the first score is documented',
        ],
        'ans' => 'B',
        'exp' => 'Early warning scores are most helpful as a standardized language for recognizing and escalating deterioration.',
    ],
    [
        'q' => 'Which statement about telemetry is best?',
        'opts' => [
            'A' => 'Telemetry should be left on by default once started',
            'B' => 'Telemetry should answer a defined rhythm or monitoring question and be reassessed daily',
            'C' => 'Telemetry replaces blood pressure and oxygen monitoring',
            'D' => 'All hospitalized patients benefit equally from continuous telemetry',
        ],
        'ans' => 'B',
        'exp' => 'Telemetry is most useful when the indication is explicit and still being reviewed rather than left on indefinitely.',
    ],
    [
        'q' => 'Why is capnography especially valuable during procedural sedation?',
        'opts' => [
            'A' => 'It can detect hypoventilation and apnea earlier than pulse oximetry alone',
            'B' => 'It measures blood pressure continuously',
            'C' => 'It makes bedside observation unnecessary',
            'D' => 'It replaces telemetry',
        ],
        'ans' => 'A',
        'exp' => 'Capnography often shows ventilation compromise earlier than pulse oximetry, especially during oxygen therapy and sedation.',
    ],
    [
        'q' => 'What is the safest first response to an unexpected monitor alarm?',
        'opts' => [
            'A' => 'Assume it is artifact and silence it forever',
            'B' => 'Confirm the signal, assess the patient, and escalate if the change is real or clinically concerning',
            'C' => 'Look only at the screen without examining the patient',
            'D' => 'Ignore it unless another alarm sounds',
        ],
        'ans' => 'B',
        'exp' => 'The safest alarm workflow is to validate the signal, reassess the patient, and escalate quickly when the change is real or dangerous.',
    ],
];

$courseConfig = [
    'title' => 'Patient Monitoring',
    'subtitle' => 'Vital Sign Bundles, NEWS2, Telemetry, SpO2 Limits, Capnography, Neuro Checks, Urine Output, Invasive Trends, and Alarm Hygiene',
    'author' => 'AAliMD',
    'year' => '2026',
    'theme' => 'theme-monitoring.css',
    'estimated_minutes' => 22,
    'inline_style' => <<<'CSS'
.monitor-interactive {
    margin-top: 1.5rem;
    padding: 1.35rem;
    border: 1px solid rgba(59, 130, 246, 0.16);
    border-radius: 1.4rem;
    background:
        radial-gradient(circle at top left, rgba(14, 165, 233, 0.14), transparent 32%),
        linear-gradient(145deg, rgba(255, 255, 255, 0.94), rgba(248, 250, 252, 0.98));
    box-shadow: 0 18px 38px rgba(15, 23, 42, 0.08);
}

:is(html[data-theme="dark"], html.dark-mode, body.dark-mode, .dark-mode) .monitor-interactive {
    border-color: rgba(96, 165, 250, 0.18);
    background:
        radial-gradient(circle at top left, rgba(14, 165, 233, 0.18), transparent 32%),
        linear-gradient(145deg, rgba(15, 23, 42, 0.95), rgba(30, 41, 59, 0.97));
    box-shadow: 0 20px 40px rgba(2, 6, 23, 0.42);
}

.monitor-interactive__intro {
    margin-bottom: 1rem;
}

.monitor-interactive__eyebrow {
    margin: 0 0 0.4rem;
    font-size: 0.78rem;
    letter-spacing: 0.12em;
    text-transform: uppercase;
    font-weight: 800;
    color: #1d4ed8;
}

.monitor-interactive__eyebrow--danger {
    color: #b91c1c;
}

:is(html[data-theme="dark"], html.dark-mode, body.dark-mode, .dark-mode) .monitor-interactive__eyebrow {
    color: #bfdbfe;
}

:is(html[data-theme="dark"], html.dark-mode, body.dark-mode, .dark-mode) .monitor-interactive__eyebrow--danger {
    color: #fecaca;
}

.monitor-interactive__title {
    margin: 0 0 0.5rem;
    font-size: 1.16rem;
    font-weight: 800;
    color: var(--text-primary);
}

.monitor-interactive__copy {
    margin: 0;
    line-height: 1.75;
    color: var(--text-secondary);
}

.monitor-choice-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(180px, 1fr));
    gap: 0.85rem;
    margin-top: 1rem;
}

.monitor-choice {
    appearance: none;
    border: 1px solid rgba(59, 130, 246, 0.18);
    border-radius: 1.15rem;
    background: rgba(255, 255, 255, 0.86);
    padding: 1rem;
    text-align: left;
    cursor: pointer;
    transition: transform 0.18s ease, border-color 0.18s ease, box-shadow 0.18s ease, background 0.18s ease;
    box-shadow: 0 12px 24px rgba(59, 130, 246, 0.08);
}

.monitor-choice:hover,
.monitor-choice:focus-visible {
    transform: translateY(-2px);
    border-color: rgba(59, 130, 246, 0.34);
    box-shadow: 0 18px 30px rgba(59, 130, 246, 0.14);
    outline: none;
}

.monitor-choice.is-active {
    border-color: rgba(29, 78, 216, 0.46);
    background: linear-gradient(135deg, rgba(125, 211, 252, 0.14), rgba(99, 102, 241, 0.12));
    box-shadow: 0 18px 34px rgba(59, 130, 246, 0.16);
}

.monitor-choice--danger {
    border-color: rgba(239, 68, 68, 0.18);
}

.monitor-choice--danger:hover,
.monitor-choice--danger:focus-visible {
    border-color: rgba(239, 68, 68, 0.34);
}

.monitor-choice--danger.is-active {
    border-color: rgba(185, 28, 28, 0.5);
    background: linear-gradient(135deg, rgba(248, 113, 113, 0.16), rgba(251, 191, 36, 0.12));
}

:is(html[data-theme="dark"], html.dark-mode, body.dark-mode, .dark-mode) .monitor-choice {
    background: rgba(15, 23, 42, 0.78);
    border-color: rgba(96, 165, 250, 0.18);
    box-shadow: 0 16px 28px rgba(2, 6, 23, 0.38);
}

:is(html[data-theme="dark"], html.dark-mode, body.dark-mode, .dark-mode) .monitor-choice.is-active {
    background: linear-gradient(135deg, rgba(59, 130, 246, 0.18), rgba(99, 102, 241, 0.16));
}

:is(html[data-theme="dark"], html.dark-mode, body.dark-mode, .dark-mode) .monitor-choice--danger.is-active {
    background: linear-gradient(135deg, rgba(239, 68, 68, 0.18), rgba(245, 158, 11, 0.16));
}

.monitor-choice__label {
    display: block;
    margin-bottom: 0.22rem;
    font-weight: 800;
    color: var(--text-primary);
}

.monitor-choice__sub {
    display: block;
    color: var(--text-secondary);
    font-size: 0.92rem;
    line-height: 1.45;
}

.monitor-panel {
    margin-top: 1rem;
    padding: 1.1rem 1.15rem;
    border-radius: 1.2rem;
    border: 1px solid rgba(59, 130, 246, 0.18);
    background: rgba(248, 250, 252, 0.92);
}

.monitor-panel--danger {
    border-color: rgba(239, 68, 68, 0.2);
}

:is(html[data-theme="dark"], html.dark-mode, body.dark-mode, .dark-mode) .monitor-panel {
    background: rgba(15, 23, 42, 0.9);
}

.monitor-panel__headline {
    display: flex;
    flex-wrap: wrap;
    align-items: center;
    gap: 0.7rem;
    margin-bottom: 0.9rem;
}

.monitor-panel__title {
    margin: 0;
    font-size: 1.08rem;
    font-weight: 800;
    color: var(--text-primary);
}

.monitor-panel__pill {
    display: inline-flex;
    align-items: center;
    padding: 0.33rem 0.65rem;
    border-radius: 999px;
    font-size: 0.78rem;
    font-weight: 700;
    background: rgba(125, 211, 252, 0.18);
    color: #1d4ed8;
}

.monitor-panel--danger .monitor-panel__pill {
    background: rgba(248, 113, 113, 0.16);
    color: #b91c1c;
}

:is(html[data-theme="dark"], html.dark-mode, body.dark-mode, .dark-mode) .monitor-panel__pill {
    color: #bfdbfe;
}

:is(html[data-theme="dark"], html.dark-mode, body.dark-mode, .dark-mode) .monitor-panel--danger .monitor-panel__pill {
    color: #fecaca;
}

.monitor-panel__copy {
    margin: 0 0 0.9rem;
    color: var(--text-secondary);
    line-height: 1.75;
}

.monitor-panel__grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(180px, 1fr));
    gap: 0.9rem;
}

.monitor-panel__card {
    padding: 0.9rem;
    border-radius: 1rem;
    background: rgba(255, 255, 255, 0.74);
    border: 1px solid rgba(148, 163, 184, 0.18);
}

:is(html[data-theme="dark"], html.dark-mode, body.dark-mode, .dark-mode) .monitor-panel__card {
    background: rgba(30, 41, 59, 0.82);
    border-color: rgba(148, 163, 184, 0.14);
}

.monitor-panel__card h4 {
    margin: 0 0 0.45rem;
    font-size: 0.85rem;
    letter-spacing: 0.08em;
    text-transform: uppercase;
    font-weight: 800;
    color: var(--text-secondary);
}

.monitor-panel__card p {
    margin: 0;
    color: var(--text-primary);
    line-height: 1.65;
}

@media (max-width: 720px) {
    .monitor-choice-grid,
    .monitor-panel__grid {
        grid-template-columns: 1fr;
    }
}
CSS,
    'hero' => [
        'icon' => 'fas fa-monitor-waveform',
        'eyebrow' => 'Resuscitation Support Course',
        'title' => 'Monitoring changes outcomes only when the team turns trends and alarms into bedside reassessment and timely action.',
        'description' => 'This shell course teaches the practical monitoring workflow for acutely ill patients: vital sign pattern recognition, NEWS2, telemetry indications, pulse oximetry limits, capnography, neurologic and urine-output monitoring, invasive trends, and alarm hygiene.',
        'highlights' => [
            ['icon' => 'fas fa-book-open', 'title' => count($monitoringSlides) . ' Learning Slides', 'text' => 'From core vital signs to alarm escalation'],
            ['icon' => 'fas fa-chart-line', 'title' => 'Trend Mindset', 'text' => 'Built around deterioration recognition rather than passive observation'],
            ['icon' => 'fas fa-clipboard-check', 'title' => count($quizData) . ' Quiz Questions', 'text' => 'Rapid retention for safer monitoring decisions'],
        ],
        'callout_title' => 'Clinical Theme',
        'callout_html' => 'Use this course as the clinical monitoring map for acutely ill patients. It is designed to reduce alarm fatigue, missed deterioration, and overreliance on any single monitor.',
    ],
    'objectives' => [
        [
            'title' => 'Knowledge Goals',
            'icon' => 'fas fa-brain',
            'items' => [
                'Understand how monitoring supports deterioration recognition, treatment response, and escalation',
                'Recognize the strengths and blind spots of telemetry, pulse oximetry, capnography, and invasive monitoring',
                'Identify how alarm management and early warning scores fit into safe clinical workflows',
            ],
        ],
        [
            'title' => 'Clinical Skills',
            'icon' => 'fas fa-stethoscope',
            'items' => [
                'Read vital signs as a bundle and act on trends rather than isolated values',
                'Choose monitoring modalities that answer real clinical questions instead of adding noise',
                'Escalate faster when alarms, early warning scores, and bedside findings align toward deterioration',
            ],
        ],
    ],
    'slides' => $monitoringSlides,
    'summary' => [
        'core_points' => [
            'Monitoring is safest when it supports bedside reassessment and trend recognition',
            'NEWS2 and similar systems are useful because they standardize deterioration language and escalation',
            'Telemetry, pulse oximetry, and capnography each answer different questions and have different blind spots',
            'Alarm hygiene and daily reassessment of monitoring need are patient safety work',
        ],
        'pearl_points' => [
            'A normal single number does not erase a dangerous trend',
            'Telemetry should answer a rhythm question, not simply follow bed location',
            'SpO2 can look normal while ventilation is failing',
            'Validate the signal, then assess the patient, then escalate',
        ],
        'callout_html' => 'Use the quiz to lock in the monitoring mindset, NEWS2 role, telemetry indication logic, capnography value, and safest alarm-response workflow.',
    ],
    'quiz' => $quizData,
    'references' => [
        [
            'title' => 'Early Warning and Monitoring Standards',
            'icon' => 'fas fa-book-medical',
            'tone' => 'primary',
            'items' => [
                ['text' => 'National Early Warning Score (NEWS) 2 | Royal College of Physicians', 'url' => 'https://www.rcp.ac.uk/improving-care/resources/national-early-warning-score-news-2'],
                ['text' => 'Using NEWS2: an essential component of reliable clinical assessment', 'url' => 'https://pubmed.ncbi.nlm.nih.gov/36427875/'],
                ['text' => 'Update to Practice Standards for Electrocardiographic Monitoring in Hospital Settings', 'url' => 'https://pubmed.ncbi.nlm.nih.gov/28974521/'],
            ],
        ],
        [
            'title' => 'Telemetry and Capnography Use',
            'icon' => 'fas fa-wave-square',
            'tone' => 'warning',
            'items' => [
                ['text' => 'Appropriateness and outcomes of hospitalized patients telemetry monitored for cardiac arrhythmias in accordance with the American Heart Association Practice Standards', 'url' => 'https://pubmed.ncbi.nlm.nih.gov/39067328/'],
                ['text' => 'ENA Clinical Practice Guideline Synopsis: The Use of Capnography During Procedural Sedation/Analgesia', 'url' => 'https://pubmed.ncbi.nlm.nih.gov/40049782/'],
                ['text' => 'Capnography Monitoring During Procedural Sedation and Analgesia', 'url' => 'https://pubmed.ncbi.nlm.nih.gov/30523011/'],
            ],
        ],
    ],
    'completion_cards' => [
        ['icon' => 'fas fa-chart-line', 'title' => 'Trend Awareness', 'text' => 'You now have a stronger trend-first monitoring mindset for acutely ill patients.'],
        ['icon' => 'fas fa-wave-square', 'title' => 'Better Modality Choice', 'text' => 'You strengthened your understanding of what telemetry, SpO2, and capnography each can and cannot tell you.'],
        ['icon' => 'fas fa-bell', 'title' => 'Safer Alarm Response', 'text' => 'You can now turn alarms and scores into faster reassessment and escalation instead of passive noise.'],
    ],
    'completion_message' => 'You have successfully completed the Patient Monitoring course.',
    'inline_script' => <<<'JS'
document.addEventListener('DOMContentLoaded', function () {
    const bundleDetails = {
        respiratory: {
            pill: 'Respiratory trend',
            title: 'Respiratory rate is often the earliest deterioration signal in the room.',
            copy: 'A rising respiratory rate may be the first clue to sepsis, shock, metabolic acidosis, pain, or respiratory failure long before pressure falls or the team feels worried.',
            first: 'Look at the trend, the work of breathing, and whether the patient is compensating or tiring.',
            doNotMiss: 'A “normal” oxygen saturation does not cancel a dangerous respiratory rate trend.',
            nextMove: 'Use respiratory rate as an early trigger for bedside reassessment and escalation.'
        },
        pulse: {
            pill: 'Pulse / telemetry stream',
            title: 'Pulse and rhythm only help when they are read in context.',
            copy: 'Tachycardia, bradycardia, ectopy, or a “stable” heart rate all need clinical interpretation. Beta-blockade, conduction disease, pain, shock, and fever can change what the number means.',
            first: 'Decide whether the pulse trend is compensatory, primary rhythm disease, or artifact.',
            doNotMiss: 'A stable number can still be wrong or clinically misleading.',
            nextMove: 'Pair the pulse stream with perfusion, ECG context, and the bedside exam.'
        },
        pressure: {
            pill: 'Perfusion stream',
            title: 'Blood pressure is a trend question, not a single-number comfort blanket.',
            copy: 'A patient can be deteriorating before overt hypotension appears. Relative decline, narrowing pulse pressure, and poor perfusion clues matter.',
            first: 'Compare the current pressure to the patient’s baseline and the trend over time.',
            doNotMiss: 'Normal pressure does not rule out shock, especially early or in compensated patients.',
            nextMove: 'Use pressure with pulse, mental status, urine output, and capillary refill to judge perfusion.'
        },
        spo2: {
            pill: 'Oxygenation stream',
            title: 'SpO2 is essential, but it is not the whole respiratory story.',
            copy: 'Pulse oximetry can lag behind apnea, mislead in low perfusion, and say nothing about carbon dioxide clearance.',
            first: 'Check the waveform quality and match the saturation to the patient’s work of breathing.',
            doNotMiss: 'Normal SpO2 does not exclude ventilation failure, shock, or impending exhaustion.',
            nextMove: 'Use SpO2 with respiratory rate, mental status, and capnography when the situation is risky.'
        },
        neuro: {
            pill: 'Brain / infection stream',
            title: 'New confusion and fever are monitoring findings, not charting footnotes.',
            copy: 'Neurologic change and temperature shift often reveal deterioration before the team sees dramatic circulatory collapse.',
            first: 'Treat new confusion as a real deterioration signal and ask why it is happening.',
            doNotMiss: 'Sepsis, CNS infection, hypoxia, hypercapnia, and shock can all show up here first.',
            nextMove: 'Escalate the bedside review and expand the differential when neuro or temperature trends worsen.'
        }
    };

    const alarmDetails = {
        artifact: {
            pill: 'Signal validation',
            title: 'The first job is deciding whether the alarm represents the patient or the equipment.',
            copy: 'Loose leads, motion, damped arterial lines, and poor sampling lines generate low-value alarms that still need verification.',
            first: 'Check the patient and the signal source at the same time.',
            doNotMiss: 'Calling everything artifact too fast is how real deterioration gets missed.',
            nextMove: 'Fix the signal if it is false, but only after confirming the patient is actually okay.'
        },
        desat: {
            pill: 'Respiratory alarm',
            title: 'Desaturation alarms deserve waveform verification and immediate bedside reassessment.',
            copy: 'Low perfusion, motion, and a bad waveform can create false alarms, but true desaturation can also be the earliest warning of airway, breathing, or circulation failure.',
            first: 'Check the waveform, oxygen delivery, patient appearance, and work of breathing immediately.',
            doNotMiss: 'A poor waveform and a sick-looking patient should still make you treat the patient as the priority.',
            nextMove: 'Correct the signal or escalate oxygenation and ventilation support if the change is real.'
        },
        rhythm: {
            pill: 'Telemetry alarm',
            title: 'Rhythm alarms should answer a real rhythm question, not provoke blind treatment.',
            copy: 'Artifact can mimic VT, but true arrhythmia can also deteriorate quickly. The patient and the tracing both matter.',
            first: 'Look at the patient, then the rhythm strip, then the hemodynamics.',
            doNotMiss: 'Treating artifact as VT is bad, but ignoring a real unstable rhythm is worse.',
            nextMove: 'Escalate when the rhythm is real and clinically meaningful, and retire telemetry when the rhythm question is over.'
        },
        neuro: {
            pill: 'Clinical alarm',
            title: 'A new mental-status change can be a monitor alarm even before the monitor looks dramatic.',
            copy: 'When the patient becomes newly confused, agitated, or hard to arouse, the clinical bedside alarm may be more important than any single device tone.',
            first: 'Go to the patient immediately and reassess airway, breathing, circulation, and causes of sudden decline.',
            doNotMiss: 'Do not let “numbers look okay” delay action on a meaningful neurologic change.',
            nextMove: 'Treat new confusion as deterioration until the cause is found and the patient stabilizes.'
        }
    };

    function renderMonitorPanel(panel, detail) {
        if (!panel || !detail) {
            return;
        }

        panel.innerHTML = `
            <div class="monitor-panel__headline">
                <span class="monitor-panel__pill">${detail.pill}</span>
                <h4 class="monitor-panel__title">${detail.title}</h4>
            </div>
            <p class="monitor-panel__copy">${detail.copy}</p>
            <div class="monitor-panel__grid">
                <div class="monitor-panel__card">
                    <h4>High-yield first move</h4>
                    <p>${detail.first}</p>
                </div>
                <div class="monitor-panel__card">
                    <h4>Do not miss</h4>
                    <p>${detail.doNotMiss}</p>
                </div>
                <div class="monitor-panel__card">
                    <h4>ED next step</h4>
                    <p>${detail.nextMove}</p>
                </div>
            </div>
        `;
    }

    function bindMonitorInteractive(rootSelector, buttonSelector, panelSelector, map, keyAttribute, defaultKey) {
        document.querySelectorAll(rootSelector).forEach(function (root) {
            const panel = root.querySelector(panelSelector);
            const buttons = Array.from(root.querySelectorAll(buttonSelector));

            function activate(key) {
                buttons.forEach(function (button) {
                    const isActive = button.getAttribute(keyAttribute) === key;
                    button.classList.toggle('is-active', isActive);
                    button.setAttribute('aria-selected', isActive ? 'true' : 'false');
                });
                renderMonitorPanel(panel, map[key]);
            }

            buttons.forEach(function (button) {
                button.addEventListener('click', function () {
                    activate(button.getAttribute(keyAttribute));
                });
            });

            activate(defaultKey);
        });
    }

    bindMonitorInteractive('[data-monitor-bundle-root]', '[data-monitor-bundle]', '[data-monitor-bundle-panel]', bundleDetails, 'data-monitor-bundle', 'respiratory');
    bindMonitorInteractive('[data-monitor-alarm-root]', '[data-monitor-alarm]', '[data-monitor-alarm-panel]', alarmDetails, 'data-monitor-alarm', 'artifact');
});
JS,
];

require_once __DIR__ . '/../../includes/course_shell_renderer.php';
