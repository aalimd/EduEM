<?php
/** @note PHP 8.4+ runtime target (EduBasic modernization) */
$seizureSlides = [
    [
        'nav_title' => 'Danger First',
        'title_html' => '<i class="fas fa-bolt text-amber-100"></i> A Seizing Patient Is an Airway, Ventilation, and Time-Critical Emergency',
        'subtitle' => 'The opening move is physiologic control and injury prevention, not a perfect neurologic label.',
        'heading_html' => '<i class="fas fa-triangle-exclamation"></i> The first five minutes shape the entire seizure case',
        'content_html' => 'Any seizure lasting longer than 5 minutes, or recurrent seizures without recovery, should be treated as status epilepticus. The first priorities are safety, airway protection, oxygenation, bedside glucose, IV or IO access when possible, and deciding quickly whether this is convulsive status rather than a self-limited event.',
        'extra_html' => <<<'HTML'
<div class="grid-3 mt-6">
    <div class="icon-card">
        <i class="fas fa-lungs"></i>
        <h3>Protect Breathing</h3>
        <p>Jaw support, oxygen, suction readiness, and aspiration awareness matter early.</p>
    </div>
    <div class="icon-card">
        <i class="fas fa-stopwatch"></i>
        <h3>Watch the Clock</h3>
        <p>Seizure duration changes treatment. Long seizures are not “wait and see” problems.</p>
    </div>
    <div class="icon-card">
        <i class="fas fa-droplet"></i>
        <h3>Check Glucose</h3>
        <p>Hypoglycemia remains one of the fastest dangerous reversible causes.</p>
    </div>
</div>
HTML,
        'flashcards' => [[
            'tone' => 'danger',
            'front_eyebrow' => 'Status threshold',
            'front_title' => 'When should a generalized convulsive seizure be treated as status epilepticus?',
            'front_body' => 'Lock in the action threshold before you flip.',
            'back_eyebrow' => 'Answer',
            'back_title' => 'At 5 minutes or with recurrent seizures without recovery',
            'back_body' => 'Do not wait for prolonged damage. Treat early once the operational threshold is crossed.',
        ]],
        'pearl' => 'A seizure that is still going at 5 minutes is a treatment problem, not an observation problem.',
    ],
    [
        'nav_title' => 'Classification',
        'title_html' => '<i class="fas fa-sitemap text-cyan-100"></i> Classification Helps, but It Should Never Slow the First-Line Response',
        'subtitle' => 'Distinguish generalized, focal, provoked, unprovoked, and psychogenic possibilities while the patient is stabilizing.',
        'heading_html' => '<i class="fas fa-brain"></i> Use classification to refine the workup, not delay the rescue plan',
        'content_html' => 'After the first emergency moves, the seizure story should branch into generalized versus focal onset, provoked versus unprovoked, first seizure versus known epilepsy, and convulsive versus possible nonconvulsive status. Witness history, baseline neurologic function, medication adherence, fever, trauma, intoxication, pregnancy status, and metabolic triggers all matter.',
        'extra_html' => <<<'HTML'
<div class="grid-2 mt-6">
    <div class="card">
        <h3 style="font-weight: 700; margin-bottom: 0.75rem;">Provoked Clues</h3>
        <ul class="space-y-2">
            <li>Hypoglycemia, sodium disorder, alcohol withdrawal, infection, trauma, toxic exposure</li>
            <li>Medication nonadherence or abrupt antiseizure drug interruption</li>
            <li>Eclampsia or pregnancy-related hypertension concern</li>
        </ul>
    </div>
    <div class="card">
        <h3 style="font-weight: 700; margin-bottom: 0.75rem;">High-Risk History</h3>
        <ul class="space-y-2">
            <li>First seizure with no explanation</li>
            <li>Persistent focal deficit or failure to recover</li>
            <li>Head trauma, anticoagulation, or immunocompromise</li>
        </ul>
    </div>
</div>
<div class="sz-interactive-block mt-6" data-sz-class-root>
    <div class="sz-choice-grid">
        <button type="button" class="sz-choice is-active" data-sz-class="focal">
            <span class="sz-choice-icon"><i class="fas fa-crosshairs"></i></span>
            <span class="sz-choice-body">
                <strong>Focal onset</strong>
                <span>Aura, asymmetric motor activity, gaze deviation, or post-ictal focal deficit.</span>
            </span>
        </button>
        <button type="button" class="sz-choice" data-sz-class="generalized">
            <span class="sz-choice-icon"><i class="fas fa-expand"></i></span>
            <span class="sz-choice-body">
                <strong>Generalized onset</strong>
                <span>Bilateral tonic-clonic or absence-style events with faster global involvement.</span>
            </span>
        </button>
        <button type="button" class="sz-choice" data-sz-class="status">
            <span class="sz-choice-icon"><i class="fas fa-stopwatch"></i></span>
            <span class="sz-choice-body">
                <strong>Status pattern</strong>
                <span>Time threshold crossed or repeated seizures without a real wake-up.</span>
            </span>
        </button>
    </div>
    <div class="sz-detail-panel">
        <div class="sz-detail is-visible" data-sz-class-detail="focal">
            <h3><i class="fas fa-location-crosshairs"></i> Focal onset clues</h3>
            <p>Think focal when the story starts with a rising epigastric feeling, unilateral jerking, head or eye deviation, aphasia, or a Todd paralysis pattern after the event.</p>
            <ul>
                <li>Structural lesions and prior stroke matter more here</li>
                <li>Persistent focal deficits should lower the threshold for urgent imaging</li>
                <li>Witness details often separate focal-to-bilateral seizure from syncope or PNES</li>
            </ul>
        </div>
        <div class="sz-detail" data-sz-class-detail="generalized" hidden>
            <h3><i class="fas fa-brain"></i> Generalized onset clues</h3>
            <p>Generalized onset is more likely when both sides are involved from the start and the witness describes a truly bilateral tonic-clonic event without a clear focal beginning.</p>
            <ul>
                <li>Metabolic, toxic, and medication triggers stay high on the list</li>
                <li>Not every bilateral convulsion is primary generalized epilepsy</li>
                <li>Recovery pattern and trigger history still shape the workup</li>
            </ul>
        </div>
        <div class="sz-detail" data-sz-class-detail="status" hidden>
            <h3><i class="fas fa-bolt"></i> Status epilepticus pattern</h3>
            <p>Status is a treatment branch, not just a label. Once the patient crosses the five-minute threshold, or keeps seizing without recovery, the team should already be escalating beyond observation.</p>
            <ul>
                <li>Airway, glucose, benzodiazepine, and next-line planning happen in parallel</li>
                <li>Do not let classification delay first-line treatment</li>
                <li>Persistent coma after convulsions stop should keep nonconvulsive status visible</li>
            </ul>
        </div>
    </div>
</div>
HTML,
        'pearl' => 'The best seizure history often comes from witnesses, medication bottles, and family, not from the patient in the first minutes.',
    ],
    [
        'nav_title' => 'First-Line Treatment',
        'title_html' => '<i class="fas fa-syringe text-violet-100"></i> Benzodiazepines Are Still the First-Line Move for Convulsive Status',
        'subtitle' => 'Treat early with an adequate dose rather than repeated tiny doses that waste time.',
        'heading_html' => '<i class="fas fa-prescription-bottle-medical"></i> Early effective benzodiazepine treatment remains the core first-line action',
        'content_html' => 'The American Epilepsy Society guideline continues to support intramuscular midazolam, intravenous lorazepam, or intravenous diazepam as effective first-line therapy for convulsive status epilepticus. Route depends on access and speed. The main operational rule is simple: give an effective first dose fast and be ready for airway support rather than underdosing repeatedly.',
        'extra_html' => <<<'HTML'
<div class="card mt-6" style="border-left: 4px solid var(--primary);">
    <h3 style="font-weight: 700; margin-bottom: 1rem;"><i class="fas fa-check-double"></i> First-line treatment principles</h3>
    <ul class="space-y-2">
        <li>If IV access is delayed, IM midazolam is often faster than waiting</li>
        <li>Underdosing delays seizure control and can increase complications</li>
        <li>Prepare suction, bag-mask support, and monitoring before the sedative lands</li>
    </ul>
</div>
HTML,
        'micro_check' => [
            'tone' => 'danger',
            'eyebrow' => 'Immediate treatment',
            'title' => 'Quick First-Line Decision',
            'prompt' => 'A patient is still convulsing at 6 minutes and IV access is not ready. What is the best next move?',
            'options' => [
                'A' => 'Wait for CT first',
                'B' => 'Give an effective first-line benzodiazepine by an available route such as IM midazolam',
                'C' => 'Delay treatment until the seizure stops spontaneously',
                'D' => 'Order EEG before medication',
            ],
            'answer' => 'B',
            'explanation' => 'Status treatment should not wait for perfect IV access if IM benzodiazepine therapy is available.',
            'success_message' => 'Correct. Treat first, image later.',
            'failure_message' => 'The right move is immediate first-line therapy, not diagnostic delay.',
        ],
        'flashcards' => [
            [
                'tone' => 'primary',
                'front_eyebrow' => 'Recall',
                'front_title' => 'First-Line Treatment',
                'front_body' => 'What wins in status epilepticus: ideal route or fastest adequate route?',
                'back_eyebrow' => 'Pearl',
                'back_title' => 'Remember',
                'back_body' => 'The fastest adequate route beats the ideal route you do not have yet.',
            ],
        ],
        'pearl' => 'The fastest adequate route beats the ideal route you do not have yet.',
    ],
    [
        'nav_title' => 'Second-Line Therapy',
        'title_html' => '<i class="fas fa-pills text-sky-100"></i> If the Seizure Persists, Move Cleanly Into Established Status Therapy',
        'subtitle' => 'Do not live forever in the benzodiazepine phase.',
        'heading_html' => '<i class="fas fa-arrow-right-arrow-left"></i> Status care gets safer when the team knows exactly when to escalate',
        'content_html' => 'Once first-line benzodiazepine therapy has failed, established status epilepticus treatment should move toward a loading antiseizure medication such as fosphenytoin or phenytoin, valproate, or levetiracetam, depending on the patient context and local protocol. The goal is not endless repetition of the first step, but rapid escalation with monitoring and preparation for airway management.',
        'extra_html' => <<<'HTML'
<div class="grid-3 mt-6">
    <div class="card">
        <h3 style="font-weight: 700; margin-bottom: 0.75rem;">Levetiracetam</h3>
        <p style="margin: 0;">Commonly chosen for broad usability and fewer interaction concerns.</p>
    </div>
    <div class="card">
        <h3 style="font-weight: 700; margin-bottom: 0.75rem;">Valproate</h3>
        <p style="margin: 0;">Useful in many cases, but not a casual choice in pregnancy or severe liver disease.</p>
    </div>
    <div class="card">
        <h3 style="font-weight: 700; margin-bottom: 0.75rem;">Fosphenytoin / Phenytoin</h3>
        <p style="margin: 0;">Still relevant, but watch rhythm, pressure, and contraindication details.</p>
    </div>
</div>
HTML,
        'flashcards' => [[
            'tone' => 'warning',
            'front_eyebrow' => 'Escalation habit',
            'front_title' => 'What is the mistake after an adequate first benzodiazepine fails?',
            'front_body' => 'Name the bad habit before you flip.',
            'back_eyebrow' => 'Answer',
            'back_title' => 'Repeating the same phase without escalation',
            'back_body' => 'After first-line failure, the team should move promptly into established status therapy and airway planning.',
        ]],
        'pearl' => 'If the seizure is still active, the team should already be saying what the second-line agent is.',
    ],
    [
        'nav_title' => 'Refractory Status',
        'title_html' => '<i class="fas fa-exclamation-triangle text-rose-100"></i> Refractory Status Epilepticus Demands ICU Thinking and Continuous Monitoring',
        'subtitle' => 'This is where airway control, anesthetic infusions, EEG, and neurocritical care coordination matter most.',
        'heading_html' => '<i class="fas fa-wave-square"></i> Refractory seizures are a systems problem, not just a medication problem',
        'content_html' => 'Refractory convulsive status epilepticus should trigger ICU-level care, continuous EEG planning, and consideration of anesthetic infusions guided by local neurocritical care practice. The American Epilepsy Society refractory status review emphasizes the importance of structured escalation and recognition that success rates fall as delays accumulate.',
        'extra_html' => <<<'HTML'
<div class="card mt-6" style="border-top: 4px solid var(--danger);">
    <h3 style="font-weight: 700; margin-bottom: 1rem;"><i class="fas fa-hospital"></i> Refractory status priorities</h3>
    <ul class="space-y-2">
        <li>Airway and ventilation control</li>
        <li>Continuous EEG or urgent EEG access</li>
        <li>Hemodynamic support during sedative infusions</li>
        <li>Search for infection, autoimmune, toxic, and structural causes in parallel</li>
    </ul>
</div>
HTML,
        'flashcards' => [
            [
                'tone' => 'info',
                'front_eyebrow' => 'Recall',
                'front_title' => 'Refractory Status',
                'front_body' => 'Why does delayed escalation make seizures harder to stop?',
                'back_eyebrow' => 'Pearl',
                'back_title' => 'Remember',
                'back_body' => 'The later the escalation, the harder seizure control becomes.',
            ],
        ],
        'pearl' => 'The later the escalation, the harder seizure control becomes.',
    ],
    [
        'nav_title' => 'First Seizure Workup',
        'title_html' => '<i class="fas fa-magnifying-glass text-emerald-100"></i> A First Seizure Needs a Cause Hunt, Not Only a “Return to Baseline” Check',
        'subtitle' => 'Recovery matters, but it is not the whole workup.',
        'heading_html' => '<i class="fas fa-vials"></i> Image, lab, and trigger selection should match the story',
        'content_html' => 'A first seizure or unexplained seizure should prompt targeted labs, pregnancy testing when relevant, ECG, and neuroimaging when indicated by focal deficit, trauma, anticoagulation, immunocompromise, persistent AMS, fever, severe headache, or other red flags. The workup should separate provoked causes from likely epilepsy or structural brain disease.',
        'extra_html' => <<<'HTML'
<div class="grid-2 mt-6">
    <div class="card">
        <h3 style="font-weight: 700; margin-bottom: 0.75rem;">Common ED tests</h3>
        <ul class="space-y-2">
            <li>Glucose, sodium, renal function, calcium as indicated</li>
            <li>Pregnancy test when relevant</li>
            <li>ECG when syncope or arrhythmia mimic is possible</li>
            <li>Drug and alcohol context when clinically supported</li>
        </ul>
    </div>
    <div class="card">
        <h3 style="font-weight: 700; margin-bottom: 0.75rem;">Image sooner when</h3>
        <ul class="space-y-2">
            <li>Persistent focal deficit or delayed recovery</li>
            <li>Head trauma or anticoagulation</li>
            <li>Immunocompromise or infection concern</li>
            <li>First seizure with structural red flags</li>
        </ul>
    </div>
</div>
<div class="sz-interactive-block mt-6" data-sz-diagnostic-root>
    <div class="sz-choice-grid">
        <button type="button" class="sz-choice is-active" data-sz-diagnostic="provoked">
            <span class="sz-choice-icon"><i class="fas fa-flask-vial"></i></span>
            <span class="sz-choice-body">
                <strong>Provoked cause</strong>
                <span>Metabolic, toxic, infectious, withdrawal, or acute structural triggers.</span>
            </span>
        </button>
        <button type="button" class="sz-choice" data-sz-diagnostic="structural">
            <span class="sz-choice-icon"><i class="fas fa-brain"></i></span>
            <span class="sz-choice-body">
                <strong>Epilepsy / structural</strong>
                <span>First seizure with focal clues, abnormal exam, trauma, or a brain-lesion story.</span>
            </span>
        </button>
        <button type="button" class="sz-choice" data-sz-diagnostic="driving">
            <span class="sz-choice-icon"><i class="fas fa-car-side"></i></span>
            <span class="sz-choice-body">
                <strong>Driving and discharge</strong>
                <span>Safety counseling and follow-up are part of the ED workup, not an afterthought.</span>
            </span>
        </button>
    </div>
    <div class="sz-detail-panel">
        <div class="sz-detail is-visible" data-sz-diagnostic-detail="provoked">
            <h3><i class="fas fa-vial-circle-check"></i> Provoked-seizure workup</h3>
            <p>Look hard for glucose, sodium, calcium, infection, intoxication, withdrawal, eclampsia, or trauma when the seizure story feels acute rather than chronic epilepsy.</p>
            <ul>
                <li>Correct reversible triggers early</li>
                <li>Do not forget ECG when syncope or arrhythmia mimic is possible</li>
                <li>A believable provoked cause can change admission and antiseizure-drug decisions</li>
            </ul>
        </div>
        <div class="sz-detail" data-sz-diagnostic-detail="structural" hidden>
            <h3><i class="fas fa-microscope"></i> Structural / epilepsy branch</h3>
            <p>Urgent neuroimaging matters more when the seizure is focal, the recovery is wrong, trauma is present, anticoagulation is on board, or the patient is immunocompromised.</p>
            <ul>
                <li>CT leads acute trauma, bleed, or mass concern</li>
                <li>MRI becomes the higher-yield follow-up study for epilepsy evaluation</li>
                <li>First seizure plus focal findings should not be treated like a routine discharge</li>
            </ul>
        </div>
        <div class="sz-detail" data-sz-diagnostic-detail="driving" hidden>
            <h3><i class="fas fa-road"></i> Driving and discharge counseling</h3>
            <p>The ED should start the safety conversation. Driving restrictions, water safety, heights, heavy machinery, and neurology follow-up all need to be stated clearly before discharge.</p>
            <ul>
                <li>Local driving-law wording varies, but the counseling itself should not be skipped</li>
                <li>Reliable supervision and medication access affect disposition</li>
                <li>Document precautions when the seizure cause remains incompletely defined</li>
            </ul>
        </div>
    </div>
</div>
HTML,
        'pearl' => 'A patient waking up does not erase the need to explain why the seizure happened.',
    ],
    [
        'nav_title' => 'Nonconvulsive Concern',
        'title_html' => '<i class="fas fa-wave-square text-indigo-100"></i> Not All Ongoing Seizure Activity Convulses in Front of You',
        'subtitle' => 'Persistent altered mental status after a convulsion can still be seizure until proven otherwise.',
        'heading_html' => '<i class="fas fa-brain"></i> Nonconvulsive status should stay visible when recovery is abnormal',
        'content_html' => 'Delayed awakening, unexplained agitation, fluctuating mental status, or persistent coma after apparent seizure control should keep nonconvulsive status epilepticus on the differential. EEG matters most here. A calm room can be falsely reassuring if the cortex is still seizing.',
        'extra_html' => <<<'HTML'
<div class="highlight-box warning mt-6">
    <h4 style="font-weight: 700; margin-bottom: 0.5rem;"><i class="fas fa-lightbulb"></i> High-yield warning</h4>
    <p style="margin: 0;">If the patient never truly wakes up, do not assume “post-ictal” forever. Ask what would prove or disprove ongoing seizure activity.</p>
</div>
HTML,
        'micro_check' => [
            'tone' => 'warning',
            'eyebrow' => 'Monitoring branch',
            'title' => 'Quick EEG Decision',
            'prompt' => 'Which post-seizure patient most strongly needs EEG consideration for possible nonconvulsive status?',
            'options' => [
                'A' => 'A patient back to baseline and walking normally',
                'B' => 'A patient with persistent unexplained altered mental status after convulsions stop',
                'C' => 'A patient asking for discharge after a clear vasovagal event',
                'D' => 'A patient with mild muscle soreness only',
            ],
            'answer' => 'B',
            'explanation' => 'Persistent abnormal mental status after apparent seizure control is a classic reason to think about nonconvulsive status.',
            'success_message' => 'Correct. EEG becomes important when the mental status recovery is wrong.',
            'failure_message' => 'Look for the patient who never truly wakes up.',
        ],
        'flashcards' => [
            [
                'tone' => 'warning',
                'front_eyebrow' => 'Recall',
                'front_title' => 'Nonconvulsive Concern',
                'front_body' => 'How do you separate post-ictal state from nonconvulsive status?',
                'back_eyebrow' => 'Pearl',
                'back_title' => 'Remember',
                'back_body' => 'Post-ictal and nonconvulsive status can look similar until EEG separates them.',
            ],
        ],
        'pearl' => 'Post-ictal and nonconvulsive status can look similar until EEG separates them.',
    ],
    [
        'nav_title' => 'Special Populations',
        'title_html' => '<i class="fas fa-people-group text-teal-100"></i> Pediatric, Pregnancy, and Withdrawal Cases Need Tailored Thinking',
        'subtitle' => 'The seizure is not the same problem in every patient.',
        'heading_html' => '<i class="fas fa-user-doctor"></i> Context changes the cause hunt and the safest medication choices',
        'content_html' => 'Children need age-specific dosing and fever considerations. Pregnancy adds the need to think immediately about eclampsia, maternal stabilization, and safer medication choices. Alcohol or benzodiazepine withdrawal changes the trigger story. Older adults with a first seizure deserve careful structural, toxic, and metabolic evaluation rather than casual discharge.',
        'extra_html' => <<<'HTML'
<div class="grid-3 mt-6">
    <div class="card">
        <h3 style="font-weight: 700; margin-bottom: 0.75rem;">Pediatrics</h3>
        <p style="margin: 0;">Age-specific causes, fever, congenital syndromes, and dosing accuracy matter.</p>
    </div>
    <div class="card">
        <h3 style="font-weight: 700; margin-bottom: 0.75rem;">Pregnancy</h3>
        <p style="margin: 0;">Never miss eclampsia. The seizure may be obstetric until proven otherwise.</p>
    </div>
    <div class="card">
        <h3 style="font-weight: 700; margin-bottom: 0.75rem;">Withdrawal</h3>
        <p style="margin: 0;">Withdrawal seizures and autonomic danger often travel together.</p>
    </div>
</div>
<div class="sz-interactive-block mt-6" data-sz-special-root>
    <div class="sz-choice-grid">
        <button type="button" class="sz-choice is-active" data-sz-special="pregnancy">
            <span class="sz-choice-icon"><i class="fas fa-person-pregnant"></i></span>
            <span class="sz-choice-body">
                <strong>Pregnancy</strong>
                <span>Seizure plus hypertension or late pregnancy keeps eclampsia front and center.</span>
            </span>
        </button>
        <button type="button" class="sz-choice" data-sz-special="elderly">
            <span class="sz-choice-icon"><i class="fas fa-user-clock"></i></span>
            <span class="sz-choice-body">
                <strong>Older adult</strong>
                <span>Structural, toxic, and medication causes deserve more respect after a first seizure.</span>
            </span>
        </button>
        <button type="button" class="sz-choice" data-sz-special="withdrawal">
            <span class="sz-choice-icon"><i class="fas fa-wine-bottle"></i></span>
            <span class="sz-choice-body">
                <strong>Withdrawal</strong>
                <span>Autonomic escalation and delirium risk often ride with the seizure.</span>
            </span>
        </button>
        <button type="button" class="sz-choice" data-sz-special="pnes">
            <span class="sz-choice-icon"><i class="fas fa-masks-theater"></i></span>
            <span class="sz-choice-body">
                <strong>PNES</strong>
                <span>Protect the patient while avoiding the trap of repeated escalation for nonepileptic events.</span>
            </span>
        </button>
    </div>
    <div class="sz-detail-panel">
        <div class="sz-detail is-visible" data-sz-special-detail="pregnancy">
            <h3><i class="fas fa-heart-pulse"></i> Pregnancy / eclampsia branch</h3>
            <p>In a pregnant or recently postpartum patient, seizure can be obstetric until proven otherwise. Blood pressure, headache, visual symptoms, RUQ pain, and magnesium thinking matter immediately.</p>
            <ul>
                <li>Maternal stabilization still comes first</li>
                <li>Magnesium sulfate belongs in the early eclampsia conversation</li>
                <li>Obstetric escalation should run in parallel with the seizure workup</li>
            </ul>
        </div>
        <div class="sz-detail" data-sz-special-detail="elderly" hidden>
            <h3><i class="fas fa-user-shield"></i> Older-adult first seizure</h3>
            <p>An older adult with a first seizure should push you toward hemorrhage, stroke, tumor, medication toxicity, infection, and metabolic disturbance before you casually call it epilepsy.</p>
            <ul>
                <li>Anticoagulation and trauma amplify imaging urgency</li>
                <li>Polypharmacy and toxic interactions are common</li>
                <li>Return-to-baseline is reassuring, but not enough by itself</li>
            </ul>
        </div>
        <div class="sz-detail" data-sz-special-detail="withdrawal" hidden>
            <h3><i class="fas fa-triangle-exclamation"></i> Withdrawal seizures</h3>
            <p>Alcohol and benzodiazepine withdrawal seizures often signal a broader autonomic storm. The seizure may be brief, but the patient can still slide into delirium tremens and hemodynamic instability.</p>
            <ul>
                <li>Think about timing of last drink or benzodiazepine dose</li>
                <li>Watch for agitation, tachycardia, hypertension, and tremor escalation</li>
                <li>Withdrawal management is broader than one anticonvulsant dose</li>
            </ul>
        </div>
        <div class="sz-detail" data-sz-special-detail="pnes" hidden>
            <h3><i class="fas fa-comments"></i> PNES teaching points</h3>
            <p>Psychogenic nonepileptic seizures are real distress states, not malingering. The ED job is to keep the patient safe, avoid reflexive repeated status treatment when the pattern is inconsistent, and arrange appropriate follow-up.</p>
            <ul>
                <li>Protect dignity while avoiding dismissive language</li>
                <li>Repeated escalating sedation can cause harm when the event is nonepileptic</li>
                <li>Diagnosis belongs to a careful neurologic and often multidisciplinary pathway</li>
            </ul>
        </div>
    </div>
</div>
HTML,
        'pearl' => 'Pregnancy plus seizure means eclampsia stays on the table immediately.',
    ],
    [
        'nav_title' => 'Disposition',
        'title_html' => '<i class="fas fa-door-open text-green-100"></i> Disposition Depends on Recovery, Cause, Risk, and Follow-Up Reliability',
        'subtitle' => 'Not every seizure patient needs admission, but casual discharge can be dangerous.',
        'heading_html' => '<i class="fas fa-clipboard-check"></i> Safe discharge requires more than a normal moment in the room',
        'content_html' => 'Admission or observation is more likely when status epilepticus occurred, the seizure remains unexplained, recovery is incomplete, imaging or labs are abnormal, infection or pregnancy concerns remain, recurrent seizures occurred, or home supervision is weak. Discharge needs a believable low-risk pathway, seizure precautions, and rapid follow-up where appropriate.',
        'extra_html' => <<<'HTML'
<div class="grid-2 mt-6">
    <div class="card" style="border-left: 4px solid var(--success);">
        <h3 style="font-weight: 700; margin-bottom: 0.75rem;">Safer Discharge Features</h3>
        <ul class="space-y-2">
            <li>Back to baseline neurologic function</li>
            <li>Provoked cause addressed or low-risk known epilepsy pathway</li>
            <li>No persistent red flags, normalizing evaluation, reliable follow-up</li>
        </ul>
    </div>
    <div class="card" style="border-left: 4px solid var(--warning);">
        <h3 style="font-weight: 700; margin-bottom: 0.75rem;">Admission / Observation Features</h3>
        <ul class="space-y-2">
            <li>Status epilepticus or recurrent events</li>
            <li>Persistent AMS, focal deficit, infection, pregnancy, or imaging concern</li>
            <li>Unsafe home setting or unclear medication plan</li>
        </ul>
    </div>
</div>
HTML,
        'flashcards' => [
            [
                'tone' => 'success',
                'front_eyebrow' => 'Recall',
                'front_title' => 'Disposition',
                'front_body' => 'What must you be able to explain before discharge?',
                'back_eyebrow' => 'Pearl',
                'back_title' => 'Remember',
                'back_body' => 'If you cannot explain the seizure or trust the recovery, the patient is not really disposition-ready.',
            ],
        ],
        'pearl' => 'If you cannot explain the seizure or trust the recovery, the patient is not really disposition-ready.',
    ],
];

$quizData = [
    [
        'q' => 'What is the operational treatment threshold for generalized convulsive status epilepticus?',
        'opts' => [
            'A' => '1 minute',
            'B' => '5 minutes',
            'C' => '15 minutes',
            'D' => '30 minutes',
        ],
        'ans' => 'B',
        'exp' => 'A convulsive seizure lasting 5 minutes or more should be treated as status epilepticus.',
    ],
    [
        'q' => 'Which action is most appropriate when a patient is still convulsing and IV access is delayed?',
        'opts' => [
            'A' => 'Wait for CT',
            'B' => 'Use an effective first-line benzodiazepine by an immediately available route such as IM midazolam',
            'C' => 'Observe without medication',
            'D' => 'Discharge once the shaking slows',
        ],
        'ans' => 'B',
        'exp' => 'Treatment should not be delayed waiting for perfect access when a first-line route is available now.',
    ],
    [
        'q' => 'Which patient should prompt EEG consideration for possible nonconvulsive status epilepticus?',
        'opts' => [
            'A' => 'A patient back to baseline after a brief seizure',
            'B' => 'A patient with persistent altered mental status after convulsive activity stops',
            'C' => 'A patient with only shoulder soreness',
            'D' => 'A patient with normal gait and no confusion',
        ],
        'ans' => 'B',
        'exp' => 'Persistent abnormal mental status after apparent seizure control should keep nonconvulsive status on the table.',
    ],
    [
        'q' => 'Which seizure context should immediately raise concern for eclampsia?',
        'opts' => [
            'A' => 'A healthy athlete after a marathon',
            'B' => 'A pregnant patient with seizure and hypertension features',
            'C' => 'A child with a simple febrile seizure history only',
            'D' => 'A patient with resolved motion sickness',
        ],
        'ans' => 'B',
        'exp' => 'Pregnancy plus seizure requires immediate consideration of eclampsia.',
    ],
    [
        'q' => 'Which discharge feature is most reassuring after a seizure evaluation?',
        'opts' => [
            'A' => 'Persistent unexplained delirium',
            'B' => 'Recurrent seizures in the ED',
            'C' => 'Return to baseline with a believable low-risk explanation and follow-up',
            'D' => 'New focal deficit',
        ],
        'ans' => 'C',
        'exp' => 'Safe discharge depends on recovery, explanation, low residual risk, and reliable follow-up.',
    ],
];

$courseConfig = [
    'title' => 'Seizures and Status Epilepticus',
    'subtitle' => 'First-Line Stabilization, Status Thresholds, Escalation, First-Seizure Workup, EEG, and Disposition',
    'author' => 'AAliMD',
    'year' => '2026',
    'theme' => 'theme-seizures.css',
    'estimated_minutes' => 23,
    'hero' => [
        'icon' => 'fas fa-bolt',
        'eyebrow' => 'High-Yield Neuro Emergency',
        'title' => 'Seizure care gets safer when the team treats time, breathing, and escalation thresholds as seriously as the diagnosis.',
        'description' => 'This shell course teaches the emergency approach to seizures and status epilepticus: danger-first stabilization, first-line benzodiazepines, escalation into established and refractory status, first-seizure workup, EEG logic, special populations, and safe disposition.',
        'highlights' => [
            ['icon' => 'fas fa-book-open', 'title' => count($seizureSlides) . ' Learning Slides', 'text' => 'From first-minute rescue to final disposition'],
            ['icon' => 'fas fa-stopwatch', 'title' => 'Status at 5 Minutes', 'text' => 'Time changes treatment in convulsive seizures'],
            ['icon' => 'fas fa-clipboard-check', 'title' => count($quizData) . ' Quiz Questions', 'text' => 'Rapid retention for status thresholds and safe next steps'],
        ],
        'callout_title' => 'Clinical Theme',
        'callout_html' => 'Use this course as the ED front-door map for seizures and status epilepticus. It is built to reduce delayed treatment and missed ongoing seizure activity.',
    ],
    'objectives' => [
        [
            'title' => 'Knowledge Goals',
            'icon' => 'fas fa-brain',
            'items' => [
                'Recognize when a seizure becomes status epilepticus and requires immediate escalation',
                'Separate first-line, established status, and refractory status treatment phases more cleanly',
                'Identify when imaging, EEG, and broader cause-hunting matter most after seizure control',
            ],
        ],
        [
            'title' => 'Clinical Skills',
            'icon' => 'fas fa-stethoscope',
            'items' => [
                'Run a danger-first seizure assessment that prioritizes airway, glucose, timing, and the next medication phase',
                'Choose safer workups for first seizure, persistent AMS, pregnancy, withdrawal, and focal-risk cases',
                'Make better admission and discharge decisions based on residual risk and recovery quality',
            ],
        ],
    ],
    'inline_style' => <<<'CSS'
.sz-interactive-block {
    display: grid;
    gap: 1rem;
}

.sz-choice-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(190px, 1fr));
    gap: 0.85rem;
}

.sz-choice {
    appearance: none;
    border: 1px solid rgba(37, 99, 235, 0.18);
    background: linear-gradient(145deg, rgba(245, 250, 255, 0.98), rgba(231, 242, 255, 0.96));
    border-radius: 22px;
    padding: 1rem 1.05rem;
    display: flex;
    gap: 0.9rem;
    align-items: flex-start;
    text-align: left;
    cursor: pointer;
    box-shadow: 0 14px 30px rgba(24, 54, 120, 0.08);
    transition: transform 0.2s ease, box-shadow 0.2s ease, border-color 0.2s ease, background 0.2s ease;
}

.sz-choice:hover,
.sz-choice:focus-visible {
    transform: translateY(-2px);
    border-color: rgba(37, 99, 235, 0.4);
    box-shadow: 0 18px 36px rgba(24, 54, 120, 0.14);
    outline: none;
}

.sz-choice.is-active {
    border-color: rgba(37, 99, 235, 0.42);
    background:
        linear-gradient(145deg, rgba(14, 165, 233, 0.1), rgba(245, 158, 11, 0.1)),
        linear-gradient(145deg, rgba(245, 250, 255, 0.98), rgba(231, 242, 255, 0.96));
}

.sz-choice-icon {
    width: 2.6rem;
    height: 2.6rem;
    flex-shrink: 0;
    border-radius: 16px;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    color: #fff;
    background: linear-gradient(135deg, #2563eb, #f59e0b);
    box-shadow: 0 12px 24px rgba(22, 51, 124, 0.22);
}

.sz-choice-body {
    display: grid;
    gap: 0.25rem;
}

.sz-choice-body strong {
    font-size: 1rem;
    color: #143569;
}

.sz-choice-body span {
    color: #4b6487;
    line-height: 1.45;
    font-size: 0.93rem;
}

.sz-detail-panel {
    border-radius: 26px;
    padding: 1.15rem 1.3rem;
    background: linear-gradient(160deg, rgba(17, 52, 127, 0.98), rgba(128, 61, 9, 0.96));
    color: #f8fbff;
    box-shadow: 0 22px 45px rgba(27, 44, 84, 0.24);
}

.sz-detail {
    display: none;
}

.sz-detail.is-visible {
    display: block;
}

.sz-detail h3 {
    display: flex;
    align-items: center;
    gap: 0.55rem;
    margin: 0 0 0.85rem;
    font-size: 1.05rem;
    font-weight: 700;
    color: #fff;
}

.sz-detail p,
.sz-detail li {
    color: rgba(248, 251, 255, 0.96);
}

.sz-detail ul {
    margin: 0.75rem 0 0;
    padding-left: 1.1rem;
    display: grid;
    gap: 0.45rem;
}

body:is(html[data-theme="dark"], html.dark-mode, body.dark-mode, .dark-mode) .sz-choice {
    border-color: rgba(125, 211, 252, 0.18);
    background: linear-gradient(145deg, rgba(14, 24, 46, 0.98), rgba(31, 42, 74, 0.96));
    box-shadow: 0 18px 36px rgba(0, 0, 0, 0.28);
}

body:is(html[data-theme="dark"], html.dark-mode, body.dark-mode, .dark-mode) .sz-choice.is-active {
    background:
        linear-gradient(145deg, rgba(14, 165, 233, 0.18), rgba(245, 158, 11, 0.16)),
        linear-gradient(145deg, rgba(14, 24, 46, 0.98), rgba(31, 42, 74, 0.96));
    border-color: rgba(125, 211, 252, 0.32);
}

body:is(html[data-theme="dark"], html.dark-mode, body.dark-mode, .dark-mode) .sz-choice-body strong,
body:is(html[data-theme="dark"], html.dark-mode, body.dark-mode, .dark-mode) .sz-choice-body span {
    color: #eff6ff;
}

body:is(html[data-theme="dark"], html.dark-mode, body.dark-mode, .dark-mode) .sz-detail-panel {
    background: linear-gradient(160deg, rgba(7, 20, 43, 0.98), rgba(81, 44, 7, 0.97));
}
CSS,
    'slides' => $seizureSlides,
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

    const initSeizureInteractions = () => {
        initChoiceBlock('[data-sz-class-root]', 'data-sz-class', 'data-sz-class-detail');
        initChoiceBlock('[data-sz-diagnostic-root]', 'data-sz-diagnostic', 'data-sz-diagnostic-detail');
        initChoiceBlock('[data-sz-special-root]', 'data-sz-special', 'data-sz-special-detail');
    };

    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', initSeizureInteractions, { once: true });
    } else {
        initSeizureInteractions();
    }
})();
JS,
    'summary' => [
        'core_points' => [
            'Convulsive seizures at 5 minutes should be treated as status epilepticus',
            'Effective benzodiazepine treatment should not be delayed waiting for perfect IV access',
            'Persistent abnormal mental status after convulsions stop should keep nonconvulsive status on the list',
            'First seizure evaluation is a cause hunt, not just a recovery check',
        ],
        'pearl_points' => [
            'Underdosing first-line therapy wastes time and increases downstream risk',
            'Pregnancy plus seizure should trigger eclampsia thinking immediately',
            'The later the escalation, the harder refractory status becomes to control',
            'A patient who is not clearly back to baseline is not a routine discharge',
        ],
        'callout_html' => 'Use the quiz to lock in the 5-minute status threshold, first-line route choice, EEG triggers, pregnancy thinking, and safer disposition logic.',
    ],
    'quiz' => $quizData,
    'references' => [
        [
            'title' => 'Status Epilepticus Guidance',
            'icon' => 'fas fa-book-medical',
            'tone' => 'primary',
            'items' => [
                ['text' => 'American Epilepsy Society Guideline: Treatment of Convulsive Status Epilepticus', 'url' => 'https://pubmed.ncbi.nlm.nih.gov/26900382/'],
                ['text' => 'ILAE Definition and Classification of Status Epilepticus', 'url' => 'https://pubmed.ncbi.nlm.nih.gov/26336950/'],
                ['text' => 'Clinical Practice Guidelines on the Management of Status Epilepticus in Adults: Systematic Review (2024)', 'url' => 'https://pubmed.ncbi.nlm.nih.gov/38606469/'],
            ],
        ],
        [
            'title' => 'Refractory and Advanced Care',
            'icon' => 'fas fa-wave-square',
            'tone' => 'warning',
            'items' => [
                ['text' => 'American Epilepsy Society Review: Treatment of Refractory Convulsive Status Epilepticus', 'url' => 'https://pubmed.ncbi.nlm.nih.gov/32822230/'],
                'Use these references alongside local ICU, EEG, toxicology, obstetric, and neurology escalation pathways.',
            ],
        ],
    ],
    'completion_cards' => [
        ['icon' => 'fas fa-stopwatch', 'title' => 'Time Discipline', 'text' => 'You now have a clearer status-threshold mindset for seizure emergencies.'],
        ['icon' => 'fas fa-syringe', 'title' => 'Better Escalation', 'text' => 'You strengthened the move from first-line therapy into established and refractory status care.'],
        ['icon' => 'fas fa-brain', 'title' => 'Safer Monitoring', 'text' => 'You can now recognize when EEG and broader neurologic workup should stay active after the convulsions stop.'],
    ],
    'completion_message' => 'You have successfully completed the Seizures and Status Epilepticus course.',
];

require_once __DIR__ . '/../../includes/course_shell_renderer.php';
