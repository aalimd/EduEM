<?php
/** @note PHP 8.4+ runtime target (EduBasic modernization) */
$amsSlides = [
    [
        'nav_title' => 'First 60 Seconds',
        'title_html' => '<i class="fas fa-stopwatch text-indigo-100"></i> Altered Mental Status Starts With Airway, Breathing, Circulation, and Immediate Reversible Causes',
        'subtitle' => 'The first emergency task is not naming the syndrome. It is preventing the patient from dying while the differential is still wide.',
        'heading_html' => '<i class="fas fa-bolt"></i> The first minute decides whether AMS stays diagnostic or becomes resuscitative',
        'content_html' => 'Altered mental status is a symptom, not a diagnosis. The earliest priorities are airway protection, oxygenation, ventilation, pulse, perfusion, temperature, and a bedside glucose check. If opioid toxicity is plausible, naloxone belongs early in the breathing-focused pathway rather than at the end of the evaluation. Severe hypoxia, shock, hypercapnia, hypoglycemia, opioid overdose, or hyperthermia can all present as "just AMS" unless the first minute stays physiologic.',
        'extra_html' => <<<'HTML'
<div class="grid-3 mt-6">
    <div class="icon-card">
        <i class="fas fa-lungs"></i>
        <h3>Airway / Ventilation</h3>
        <p>Snoring respirations, apnea, aspiration risk, or poor airway reflexes change the entire pace of the case.</p>
    </div>
    <div class="icon-card">
        <i class="fas fa-droplet"></i>
        <h3>Glucose First</h3>
        <p>A fingerstick glucose belongs in the opening minute because hypoglycemia is treatable and dangerous.</p>
    </div>
    <div class="icon-card">
        <i class="fas fa-syringe"></i>
        <h3>Reversal Path</h3>
        <p>Suspected opioid toxicity should trigger naloxone plus breathing support, not passive observation.</p>
    </div>
</div>
HTML,
        'flashcards' => [
            [
                'tone' => 'warning',
                'front_eyebrow' => 'Immediate test',
                'front_title' => 'What bedside test belongs in almost every AMS case right away?',
                'front_body' => 'Seconds, not the full lab panel.',
                'back_eyebrow' => 'Answer',
                'back_title' => 'Fingerstick glucose',
                'back_body' => 'A bedside glucose check is one of the fastest, highest-yield first-minute interventions in AMS.',
            ],
        ],
        'pearl' => 'The first AMS mistake is treating the diagnosis name as more urgent than the physiology.',
    ],
    [
        'nav_title' => 'Phenotype First',
        'title_html' => '<i class="fas fa-brain text-cyan-100"></i> Name the Mental Status Pattern Before You Chase the Cause',
        'subtitle' => 'Agitated delirium, lethargy, coma, focal deficit, post-ictal state, and psychiatric agitation do not behave the same way.',
        'heading_html' => '<i class="fas fa-sitemap"></i> Phenotype keeps the differential organized when the room gets chaotic',
        'content_html' => 'A helpful first split is not only altered versus normal, but how the patient is altered. Agitated delirium, hypoactive confusion, coma, fluctuating attention, focal neurologic deficit, post-ictal recovery, and intoxicated sedation point toward different high-risk branches. A psychiatric explanation should remain a diagnosis of exclusion when there is no convincing medical assessment yet.',
        'extra_html' => <<<'HTML'
<div class="grid-2 mt-6">
    <div class="card">
        <h3 style="font-weight: 700; margin-bottom: 0.75rem;">High-Risk Patterns</h3>
        <ul class="space-y-2">
            <li>Coma or near-coma</li>
            <li>Fluctuating attention and delirium</li>
            <li>Focal deficit or gaze deviation</li>
            <li>Persistent post-ictal or recurrent seizure concern</li>
        </ul>
    </div>
    <div class="card">
        <h3 style="font-weight: 700; margin-bottom: 0.75rem;">Common Traps</h3>
        <ul class="space-y-2">
            <li>Calling it intoxication before checking glucose and breathing</li>
            <li>Calling it psychiatric before excluding neurologic or toxic-metabolic causes</li>
            <li>Missing hypoactive delirium because the patient is quiet rather than violent</li>
            <li>Assuming a brief improvement means the danger is over</li>
        </ul>
    </div>
</div>
HTML,
        'flashcards' => [
            [
                'tone' => 'primary',
                'front_eyebrow' => 'Recall',
                'front_title' => 'Phenotype First',
                'front_body' => 'Why can a quiet delirious patient be more dangerous than a loud one?',
                'back_eyebrow' => 'Pearl',
                'back_title' => 'Remember',
                'back_body' => 'A quiet delirious patient can be more dangerous than the loud one because the room underreacts.',
            ],
        ],
        'pearl' => 'A quiet delirious patient can be more dangerous than the loud one because the room underreacts.',
    ],
    [
        'nav_title' => 'History and Exam',
        'title_html' => '<i class="fas fa-stethoscope text-emerald-100"></i> Focused History and Exam Should Hunt the Cause While Protecting the Brain',
        'subtitle' => 'Last known normal, medications, toxins, trauma, fever, anticoagulation, and baseline cognition matter immediately.',
        'heading_html' => '<i class="fas fa-clipboard-list"></i> Ask the questions that change imaging, antidotes, and escalation',
        'content_html' => 'A focused AMS history asks for last known normal, baseline cognition, witnessed seizure activity, trauma, anticoagulants, insulin or sulfonylurea use, alcohol or sedative exposure, opioid exposure, fever, headache, neck stiffness, and access to medications. The exam should document airway reflexes, respiratory pattern, pupils, gaze, speech, motor asymmetry, meningismus, trauma signs, skin findings, and whether the patient is inattentive versus deeply obtunded.',
        'extra_html' => <<<'HTML'
<div class="grid-3 mt-6">
    <div class="card">
        <h3 style="font-weight: 700; margin-bottom: 0.75rem;">History That Moves Care</h3>
        <p style="margin: 0;">Last known normal, medications, toxins, trauma, fever, seizure, anticoagulation, and baseline cognition.</p>
    </div>
    <div class="card">
        <h3 style="font-weight: 700; margin-bottom: 0.75rem;">Exam Pearls</h3>
        <p style="margin: 0;">Pupils, gaze, speech, motor asymmetry, meningismus, rash, temperature, and respiratory pattern all shift the branch.</p>
    </div>
    <div class="card">
        <h3 style="font-weight: 700; margin-bottom: 0.75rem;">Do Not Forget</h3>
        <p style="margin: 0;">Anticoagulated falls, subtle stroke, nonconvulsive seizure, and infection can all hide behind a vague mental-status change.</p>
    </div>
</div>
HTML,
        'flashcards' => [
            [
                'tone' => 'info',
                'front_eyebrow' => 'Recall',
                'front_title' => 'History and Exam',
                'front_body' => 'Is “unknown baseline” neutral information in AMS?',
                'back_eyebrow' => 'Pearl',
                'back_title' => 'Remember',
                'back_body' => 'In AMS, “I do not know the baseline” is itself a high-risk finding, not neutral information.',
            ],
        ],
        'pearl' => 'In AMS, “I do not know the baseline” is itself a high-risk finding, not neutral information.',
    ],
    [
        'nav_title' => 'Differential Framework',
        'title_html' => '<i class="fas fa-layer-group text-violet-100"></i> Use a Structured Differential So the Room Does Not Drift Toward One Favorite Diagnosis',
        'subtitle' => 'Reversible, structural, infectious, toxic, metabolic, traumatic, and psychiatric branches all stay alive early.',
        'heading_html' => '<i class="fas fa-arrows-to-circle"></i> Broad thinking is strongest when it is organized',
        'content_html' => 'A practical AMS differential should move through immediate reversible causes first, then structural neurologic causes, infection, toxicology, metabolic failure, trauma, and psychiatric explanations. The framework matters because a single early clue can pull the case in the wrong direction if the team stops asking what else could still kill the patient now.',
        'extra_html' => <<<'HTML'
<section class="ams-interactive-block mt-6" aria-label="Interactive AMS differential">
    <div class="ams-callout">
        <i class="fas fa-hand-pointer"></i>
        Tap each AEIOU TIPS bucket to expand the bedside pearl and keep the lethal branch visible.
    </div>
    <div class="ams-mnemonic-grid" role="group" aria-label="AEIOU TIPS differential">
        <button type="button" class="ams-chip" data-ams-bucket="a">
            <span class="ams-chip__key">A</span>
            <span class="ams-chip__text">Alcohol, Acidosis, Ammonia</span>
        </button>
        <button type="button" class="ams-chip" data-ams-bucket="e">
            <span class="ams-chip__key">E</span>
            <span class="ams-chip__text">Electrolytes, Endocrine, Encephalopathy</span>
        </button>
        <button type="button" class="ams-chip" data-ams-bucket="i">
            <span class="ams-chip__key">I</span>
            <span class="ams-chip__text">Insulin: Hypoglycemia / Hyperglycemia</span>
        </button>
        <button type="button" class="ams-chip" data-ams-bucket="o">
            <span class="ams-chip__key">O</span>
            <span class="ams-chip__text">Oxygen, Opiates, Overdose</span>
        </button>
        <button type="button" class="ams-chip" data-ams-bucket="u">
            <span class="ams-chip__key">U</span>
            <span class="ams-chip__text">Uremia</span>
        </button>
        <button type="button" class="ams-chip" data-ams-bucket="t">
            <span class="ams-chip__key">T</span>
            <span class="ams-chip__text">Trauma, Temperature, Toxins</span>
        </button>
        <button type="button" class="ams-chip" data-ams-bucket="i2">
            <span class="ams-chip__key">I</span>
            <span class="ams-chip__text">Infection</span>
        </button>
        <button type="button" class="ams-chip" data-ams-bucket="p">
            <span class="ams-chip__key">P</span>
            <span class="ams-chip__text">Psychiatric, Polypharmacy</span>
        </button>
        <button type="button" class="ams-chip" data-ams-bucket="s">
            <span class="ams-chip__key">S</span>
            <span class="ams-chip__text">Stroke, Seizure, Shock, SAH</span>
        </button>
    </div>
    <div class="ams-detail-panel" data-ams-bucket-panel aria-live="polite">
        <div class="ams-detail-panel__placeholder">
            <i class="fas fa-brain"></i>
            <div>
                <strong>Start with the mnemonic, then close the branch honestly.</strong>
                <p>Choose a bucket to reveal the high-yield emergency pearl and the “do not miss” trap.</p>
            </div>
        </div>
    </div>
</section>
<div class="card mt-6" style="border-left: 4px solid var(--primary);">
    <h3 style="font-weight: 700; margin-bottom: 1rem;"><i class="fas fa-list-check"></i> Working AMS buckets</h3>
    <ul class="space-y-2">
        <li>Immediate reversible: hypoglycemia, hypoxia, opioid toxicity, hypercapnia, temperature extremes</li>
        <li>Structural: stroke, intracranial hemorrhage, mass effect, hydrocephalus, traumatic brain injury</li>
        <li>Infectious: sepsis, meningitis, encephalitis</li>
        <li>Toxic / medication: alcohol, sedatives, opioids, anticholinergics, polypharmacy</li>
        <li>Metabolic: renal failure, liver failure, sodium disorders, acid-base problems</li>
        <li>Psychiatric only after medical danger has been assessed seriously</li>
    </ul>
</div>
HTML,
        'pearl' => 'The strongest AMS differential is not the longest list. It is the list that keeps the lethal branches visible.',
    ],
    [
        'nav_title' => 'Immediate Reversible Causes',
        'title_html' => '<i class="fas fa-bolt-lightning text-amber-100"></i> Immediate Reversible Causes Should Be Treated While the Rest of the Workup Is Still Loading',
        'subtitle' => 'Hypoglycemia, opioid toxicity, hypoxia, hypercapnia, and temperature emergencies are time-sensitive and treatable.',
        'heading_html' => '<i class="fas fa-triangle-exclamation"></i> The reversible branch is where minutes matter most',
        'content_html' => 'Hypoglycemia, opioid toxicity, hypoxia, hypercapnia, Wernicke risk, and severe temperature abnormalities are high-yield early targets because treatment can begin at bedside. CDC naloxone guidance continues to emphasize that naloxone can restore breathing within minutes in opioid overdose and may require repeated dosing for potent opioids such as fentanyl. If the patient is malnourished or alcohol-dependent, thiamine should stay visible in the differential instead of becoming an afterthought.',
        'extra_html' => <<<'HTML'
<div class="grid-2 mt-6">
    <div class="card" style="border-top: 4px solid var(--warning);">
        <h3 style="font-weight: 700; margin-bottom: 0.75rem;">Treat Early</h3>
        <ul class="space-y-2">
            <li>Fingerstick glucose and rapid correction if low</li>
            <li>Oxygenation and ventilation support</li>
            <li>Naloxone when opioid toxicity is plausible</li>
            <li>Temperature-directed management</li>
        </ul>
    </div>
    <div class="card" style="border-top: 4px solid var(--danger);">
        <h3 style="font-weight: 700; margin-bottom: 0.75rem;">Do Not Miss</h3>
        <ul class="space-y-2">
            <li>Recurrent sedation after naloxone</li>
            <li>Worsening hypercapnia despite oxygen</li>
            <li>Persistent altered status after glucose correction</li>
            <li>A mixed overdose hidden behind one obvious toxin</li>
        </ul>
    </div>
</div>
HTML,
        'micro_check' => [
            'tone' => 'warning',
            'eyebrow' => 'Reversible cause',
            'title' => 'Quick First-Test Decision',
            'prompt' => 'What bedside test should be obtained immediately in essentially every undifferentiated AMS patient?',
            'options' => [
                'A' => 'Lumbar puncture',
                'B' => 'Fingerstick glucose',
                'C' => 'Chest CT',
                'D' => 'EEG',
            ],
            'answer' => 'B',
            'explanation' => 'A bedside glucose check is fast, inexpensive, and can immediately uncover a dangerous reversible cause.',
            'success_message' => 'Correct. Glucose belongs in the opening minute.',
            'failure_message' => 'Think about the fastest reversible cause you can diagnose right now at bedside.',
        ],
        'flashcards' => [
            [
                'tone' => 'warning',
                'front_eyebrow' => 'Recall',
                'front_title' => 'Immediate Reversible Causes',
                'front_body' => 'What bedside test must never be skipped in AMS?',
                'back_eyebrow' => 'Pearl',
                'back_title' => 'Remember',
                'back_body' => 'If you skipped glucose, you have not really started the AMS workup yet.',
            ],
        ],
        'pearl' => 'If you skipped glucose, you have not really started the AMS workup yet.',
    ],
    [
        'nav_title' => 'Stroke and Seizure',
        'title_html' => '<i class="fas fa-brain text-red-100"></i> Stroke, Hemorrhage, and Seizure Stay Near the Top When AMS Has Focality or an Abrupt Neurologic Story',
        'subtitle' => 'New focal deficit, gaze deviation, aphasia, seizure, or unexplained coma should trigger a neuro branch fast.',
        'heading_html' => '<i class="fas fa-wave-square"></i> Structural and seizure causes demand speed, not passive observation',
        'content_html' => 'AMS with focal deficit, gaze deviation, aphasia, severe headache, persistent post-ictal failure to recover, or unexplained depressed consciousness should prompt urgent neurologic evaluation. The January 26, 2026 AHA/ASA acute ischemic stroke guideline continues to emphasize rapid treatment windows, including thrombolysis within 4.5 hours in eligible patients. Seizure-related AMS can be post-ictal, but ongoing failure to awaken or recurrent events should keep status epilepticus and nonconvulsive seizure on the table.',
        'extra_html' => <<<'HTML'
<section class="ams-interactive-block mt-6" aria-label="Interactive neuro branch">
    <div class="ams-callout">
        <i class="fas fa-bolt"></i>
        Use the buttons below like a quick bedside fork: stroke, hemorrhage, or seizure.
    </div>
    <div class="ams-neuro-grid" role="group" aria-label="Stroke, hemorrhage, and seizure pathways">
        <button type="button" class="ams-neuro-card" data-ams-neuro="stroke">
            <span class="ams-neuro-card__icon"><i class="fas fa-bolt"></i></span>
            <span class="ams-neuro-card__title">Stroke</span>
            <span class="ams-neuro-card__text">Focal deficit, aphasia, gaze deviation, cortical signs</span>
        </button>
        <button type="button" class="ams-neuro-card" data-ams-neuro="hemorrhage">
            <span class="ams-neuro-card__icon"><i class="fas fa-burst"></i></span>
            <span class="ams-neuro-card__title">ICH / SAH</span>
            <span class="ams-neuro-card__text">Thunderclap headache, coma, vomiting, anticoagulation, abrupt collapse</span>
        </button>
        <button type="button" class="ams-neuro-card" data-ams-neuro="seizure">
            <span class="ams-neuro-card__icon"><i class="fas fa-wave-square"></i></span>
            <span class="ams-neuro-card__title">Seizure</span>
            <span class="ams-neuro-card__text">Witnessed convulsion, tongue bite, recurrent events, delayed recovery</span>
        </button>
    </div>
    <div class="ams-detail-panel" data-ams-neuro-panel aria-live="polite">
        <div class="ams-detail-panel__placeholder">
            <i class="fas fa-stethoscope"></i>
            <div>
                <strong>Pick the branch that best matches the room.</strong>
                <p>The panel will surface the fast pearl, the top mimic, and the first action that should not wait.</p>
            </div>
        </div>
    </div>
</section>
HTML,
        'flashcards' => [
            [
                'tone' => 'danger',
                'front_eyebrow' => 'Seizure pearl',
                'front_title' => 'When does seizure become status epilepticus?',
                'front_body' => 'Answer before you flip so the treatment threshold stays automatic.',
                'back_eyebrow' => 'Answer',
                'back_title' => 'Five minutes or recurrent seizures without recovery',
                'back_body' => 'Seizure lasting more than 5 minutes or recurrent seizures without return to baseline should be treated as status epilepticus.',
            ],
        ],
        'pearl' => 'Post-ictal is common, but “still altered” stops being reassuring when the timeline stretches or focality appears.',
    ],
    [
        'nav_title' => 'Infection and Sepsis',
        'title_html' => '<i class="fas fa-bacteria text-emerald-100"></i> Infection, Sepsis, Meningitis, and Encephalitis Must Stay Visible Whenever Fever or Systemic Illness Joins AMS',
        'subtitle' => 'Fever is important, but absence of fever does not safely exclude serious CNS infection or sepsis.',
        'heading_html' => '<i class="fas fa-shield-virus"></i> The dangerous infection branch is defined by physiology, not by one perfect triad',
        'content_html' => 'AMS plus infection clues should trigger a sepsis and CNS infection pathway. Neck stiffness, rash, severe headache, immunocompromise, shock, seizures, or focal deficits should widen concern for meningitis or encephalitis. The current official IDSA bacterial meningitis guideline remains the core reference here; the practical emergency lesson is not to delay empiric therapy when bacterial meningitis is strongly suspected. Sepsis, severe pneumonia, and urinary infection can also cause delirium or obtundation, especially in older adults.',
        'extra_html' => <<<'HTML'
<div class="grid-2 mt-6">
    <div class="card" style="border-left: 4px solid var(--danger);">
        <h3 style="font-weight: 700; margin-bottom: 0.75rem;">CNS Infection Signals</h3>
        <ul class="space-y-2">
            <li>Headache, fever, meningismus, rash</li>
            <li>Seizure, photophobia, or focal neurologic change</li>
            <li>Immunocompromise or rapidly progressive decline</li>
        </ul>
    </div>
    <div class="card" style="border-left: 4px solid var(--warning);">
        <h3 style="font-weight: 700; margin-bottom: 0.75rem;">Systemic Infection Signals</h3>
        <ul class="space-y-2">
            <li>Hypotension, tachypnea, poor perfusion</li>
            <li>Older adult with delirium and subtle infection signs</li>
            <li>UTI, pneumonia, abdominal infection, or line source</li>
        </ul>
    </div>
</div>
HTML,
        'micro_check' => [
            'tone' => 'danger',
            'eyebrow' => 'Infectious branch',
            'title' => 'Quick Meningitis Decision',
            'prompt' => 'AMS plus which combination should most strongly keep meningitis or encephalitis near the top?',
            'options' => [
                'A' => 'Fever, severe headache, and neck stiffness',
                'B' => 'Mild isolated ankle pain',
                'C' => 'A chronic rash with no acute symptoms',
                'D' => 'Sleepiness after lunch only',
            ],
            'answer' => 'A',
            'explanation' => 'Fever, severe headache, neck stiffness, or seizure should keep CNS infection highly visible in AMS.',
            'success_message' => 'Correct. That pattern should rapidly widen the infection branch.',
            'failure_message' => 'Look for the headache-fever-meningismus pattern and severe systemic clues.',
        ],
        'flashcards' => [
            [
                'tone' => 'success',
                'front_eyebrow' => 'Recall',
                'front_title' => 'Infection and Sepsis',
                'front_body' => 'Does missing the textbook meningitis triad make CNS infection safe to dismiss?',
                'back_eyebrow' => 'Pearl',
                'back_title' => 'Remember',
                'back_body' => 'The absence of a textbook triad does not make CNS infection safe to dismiss.',
            ],
        ],
        'pearl' => 'The absence of a textbook triad does not make CNS infection safe to dismiss.',
    ],
    [
        'nav_title' => 'Toxic-Metabolic',
        'title_html' => '<i class="fas fa-flask text-sky-100"></i> Toxic and Metabolic Causes Are Common, But They Still Need Discipline and Pattern Recognition',
        'subtitle' => 'Medication lists, toxidromes, renal failure, liver failure, sodium disorders, and acid-base problems all belong here.',
        'heading_html' => '<i class="fas fa-vials"></i> Toxic-metabolic AMS is broad, but it becomes manageable when you pattern it',
        'content_html' => 'Medication effects, alcohol, sedatives, opioids, anticholinergics, withdrawal states, renal failure, liver failure, sodium disorders, hypercapnia, and acid-base derangement all cause AMS. The right move is not ordering every test at random, but aligning the history and phenotype with targeted labs, ECG, tox evaluation, and serial reassessment. A psychiatric diagnosis should remain a last branch rather than the first assumption in an unexplained AMS patient.',
        'extra_html' => <<<'HTML'
<div class="card mt-6" style="border-top: 4px solid var(--info);">
    <h3 style="font-weight: 700; margin-bottom: 1rem;"><i class="fas fa-notes-medical"></i> Common toxic-metabolic clues</h3>
    <ul class="space-y-2">
        <li>Pupil pattern, skin temperature, diaphoresis, dry mucosa, bowel sounds, and respirations can suggest a toxidrome</li>
        <li>Uremia, liver failure, sodium disorders, and severe acid-base problems may look “psychiatric” until labs return</li>
        <li>Alcohol and benzodiazepines do not protect a patient from also having trauma, stroke, or infection</li>
    </ul>
</div>
HTML,
        'flashcards' => [
            [
                'tone' => 'primary',
                'front_eyebrow' => 'Recall',
                'front_title' => 'Toxic-Metabolic',
                'front_body' => 'What is the danger of labeling AMS as “just intoxicated”?',
                'back_eyebrow' => 'Pearl',
                'back_title' => 'Remember',
                'back_body' => 'Intoxication is common in AMS, but it should never be allowed to become a diagnostic blindfold.',
            ],
        ],
        'pearl' => 'Intoxication is common in AMS, but it should never be allowed to become a diagnostic blindfold.',
    ],
    [
        'nav_title' => 'Imaging and Tests',
        'title_html' => '<i class="fas fa-camera text-cyan-100"></i> Imaging and Testing Should Follow the Branch You Are On, Not Panic Alone',
        'subtitle' => 'CT is powerful, but the highest-yield imaging decisions come from neurologic suspicion and failure to improve.',
        'heading_html' => '<i class="fas fa-magnifying-glass-chart"></i> Use imaging and tests to answer the next dangerous question',
        'content_html' => 'The 2024 ACR Appropriateness Criteria update continues to support noncontrast head CT as usually appropriate when adult AMS suggests intracranial pathology or focal neurologic deficit. The same framework makes a useful distinction: imaging can be less urgent when a clear toxic-metabolic cause is identified and the patient responds, but becomes more appropriate again when AMS persists despite treatment. ECG, CBC, chemistry, renal and liver studies, tox testing, blood gas, lactate, cultures, and lumbar puncture should be used to answer the branch you actually suspect.',
        'extra_html' => <<<'HTML'
<div class="grid-2 mt-6">
    <div class="card">
        <h3 style="font-weight: 700; margin-bottom: 0.75rem;">CT Head Thresholds</h3>
        <ul class="space-y-2">
            <li>Focal deficit or suspected intracranial pathology</li>
            <li>Persistent unexplained AMS</li>
            <li>Trauma, anticoagulation, or severe headache concern</li>
            <li>Failure to improve after treating a presumed medical cause</li>
        </ul>
    </div>
    <div class="card">
        <h3 style="font-weight: 700; margin-bottom: 0.75rem;">Targeted Tests</h3>
        <ul class="space-y-2">
            <li>ECG for arrhythmia, ischemia, or toxic clues</li>
            <li>Labs for metabolic and infectious branches</li>
            <li>LP when CNS infection or SAH remains in play</li>
            <li>EEG when nonconvulsive seizure is a serious concern</li>
        </ul>
    </div>
</div>
HTML,
        'flashcards' => [
            [
                'tone' => 'info',
                'front_eyebrow' => 'Recall',
                'front_title' => 'Imaging and Tests',
                'front_body' => 'When does a “normal first story” still need head CT in AMS?',
                'back_eyebrow' => 'Pearl',
                'back_title' => 'Remember',
                'back_body' => 'A normal first story does not always cancel the CT; persistent unexplained AMS keeps imaging alive.',
            ],
        ],
        'pearl' => 'A normal first story does not always cancel the CT; persistent unexplained AMS keeps imaging alive.',
    ],
    [
        'nav_title' => 'Delirium and Special Groups',
        'title_html' => '<i class="fas fa-user-group text-amber-100"></i> Older Adults, Delirium, Alcohol Use, and Special Populations Need Their Own Cognitive Guardrails',
        'subtitle' => 'Delirium, withdrawal, pregnancy, and chronic disease change what “altered” means and how fast the patient can worsen.',
        'heading_html' => '<i class="fas fa-users-medical"></i> Some AMS patients are missed because the room calls them “baseline difficult” or “just elderly”',
        'content_html' => 'Older adults can present with infection, dehydration, stroke, or medication toxicity as delirium without dramatic focal deficits. Alcohol use adds withdrawal, Wernicke risk, trauma, and mixed intoxication. Pregnancy or postpartum status should widen concern for eclampsia, severe hypertension, or thrombotic disease. The canonical teaching is simple: special-population labels should widen the workup, not narrow it.',
        'extra_html' => <<<'HTML'
<div class="grid-3 mt-6">
    <div class="card">
        <h3 style="font-weight: 700; margin-bottom: 0.75rem;">Older Adult</h3>
        <p style="margin: 0;">Delirium may be infection, medication effect, stroke, dehydration, or multifactorial illness.</p>
    </div>
    <div class="card">
        <h3 style="font-weight: 700; margin-bottom: 0.75rem;">Alcohol / Malnutrition</h3>
        <p style="margin: 0;">Withdrawal, trauma, thiamine deficiency, and mixed overdose all remain visible.</p>
    </div>
    <div class="card">
        <h3 style="font-weight: 700; margin-bottom: 0.75rem;">Pregnancy / Postpartum</h3>
        <p style="margin: 0;">Think eclampsia, stroke, severe hypertension, hemorrhage, and toxic-metabolic complications.</p>
    </div>
</div>
HTML,
        'flashcards' => [
            [
                'tone' => 'warning',
                'front_eyebrow' => 'Recall',
                'front_title' => 'Delirium and Special Groups',
                'front_body' => 'Is delirium a diagnosis or a vital-sign-level emergency?',
                'back_eyebrow' => 'Pearl',
                'back_title' => 'Remember',
                'back_body' => 'Delirium is a medical emergency, not a personality description.',
            ],
        ],
        'pearl' => 'Delirium is a medical emergency, not a personality description.',
    ],
    [
        'nav_title' => 'Disposition',
        'title_html' => '<i class="fas fa-door-open text-teal-100"></i> Disposition Depends on Cause, Residual Risk, and Whether the Dangerous Branch Is Truly Closed',
        'subtitle' => 'A patient who “looks better” after one intervention may still be unsafe for discharge or ward-level care.',
        'heading_html' => '<i class="fas fa-clipboard-check"></i> AMS disposition is safer when it is based on residual uncertainty, not temporary calm',
        'content_html' => 'Admission or escalation is appropriate for coma, persistent delirium, unresolved diagnosis, focal neurologic deficit, ongoing seizure concern, hypoxia, sepsis, need for repeated naloxone, major metabolic disturbance, CNS infection concern, or unsafe social support. Discharge is strongest only when the cause is clear, the patient has returned convincingly to baseline, the recurrence risk is acceptable, and the follow-up and supervision plan is real.',
        'extra_html' => <<<'HTML'
<div class="grid-2 mt-6">
    <div class="card" style="border-left: 4px solid var(--success);">
        <h3 style="font-weight: 700; margin-bottom: 0.75rem;">Safer Discharge Pattern</h3>
        <ul class="space-y-2">
            <li>Clear diagnosis with clear treatment response</li>
            <li>Return to baseline mental status</li>
            <li>No hidden neurologic or respiratory concern</li>
            <li>Reliable supervision and follow-up</li>
        </ul>
    </div>
    <div class="card" style="border-left: 4px solid var(--danger);">
        <h3 style="font-weight: 700; margin-bottom: 0.75rem;">Admit / Escalate</h3>
        <ul class="space-y-2">
            <li>Persistent or unexplained AMS</li>
            <li>Stroke, seizure, infection, trauma, or major metabolic concern</li>
            <li>Need for monitoring after overdose reversal</li>
            <li>Unsafe social context or no reliable baseline confirmation</li>
        </ul>
    </div>
</div>
HTML,
        'pearl' => 'Disposition is unsafe whenever the cause is unclear and the brain is still behaving abnormally.',
    ],
];

$quizData = [
    [
        'q' => 'What bedside test belongs immediately in almost every undifferentiated AMS evaluation?',
        'options' => [
            'Urine culture',
            'Fingerstick glucose',
            'Lumbar puncture',
            'MRI brain',
        ],
        'correct' => 1,
        'exp' => 'Fingerstick glucose is a fast, high-yield bedside test that can reveal a dangerous reversible cause immediately.',
    ],
    [
        'q' => 'Which pattern should keep stroke or other intracranial pathology high on the list?',
        'options' => [
            'Sudden AMS with focal neurologic deficit or gaze deviation',
            'Stable chronic insomnia',
            'Mild isolated ankle pain',
            'Simple thirst after exercise',
        ],
        'correct' => 0,
        'exp' => 'Sudden AMS with focal deficit or gaze deviation should rapidly widen concern for stroke, hemorrhage, or another structural neurologic emergency.',
    ],
    [
        'q' => 'When should seizure be treated as status epilepticus?',
        'options' => [
            'Only after 30 minutes have passed',
            'Only when intubation is required',
            'After 5 minutes or recurrent seizures without return to baseline',
            'Only when fever is present',
        ],
        'correct' => 2,
        'exp' => 'Seizure lasting more than 5 minutes or recurrent seizures without recovery should be treated as status epilepticus.',
    ],
    [
        'q' => 'AMS plus which combination should keep meningitis or encephalitis near the top?',
        'options' => [
            'Fever, severe headache, and neck stiffness',
            'A chronic dry cough alone',
            'Mild foot pain after walking',
            'Sleepiness after a meal only',
        ],
        'correct' => 0,
        'exp' => 'Fever, severe headache, neck stiffness, rash, seizure, or rapid decline should keep CNS infection highly visible in AMS.',
    ],
    [
        'q' => 'According to the 2024 ACR AMS imaging framework, when is noncontrast head CT usually appropriate early?',
        'options' => [
            'When AMS suggests intracranial pathology or focal neurologic deficit',
            'In every patient with a clearly corrected hypoglycemia and no neurologic concern',
            'Only after psychiatric causes are excluded',
            'Only if the patient requests imaging',
        ],
        'correct' => 0,
        'exp' => 'ACR continues to support noncontrast head CT as usually appropriate when AMS raises concern for intracranial pathology or focal neurologic deficit.',
    ],
    [
        'q' => 'Which patient is least safe for discharge after an AMS visit?',
        'options' => [
            'A patient with clear corrected hypoglycemia who is back to baseline with supervision',
            'A patient with persistent delirium and no confirmed cause',
            'A patient with a witnessed vasovagal event and normal mental status now',
            'A patient with medication-related sedation that fully resolved and reliable family supervision',
        ],
        'correct' => 1,
        'exp' => 'Persistent delirium or unexplained AMS is high risk and usually requires further monitored evaluation rather than discharge.',
    ],
];

$courseConfig = [
    'title' => 'Approach to Altered Mental Status',
    'subtitle' => 'First 60 Seconds, Reversible Causes, Neurologic Emergencies, Infection, Toxic-Metabolic Causes, and Safe Disposition',
    'author' => 'AAliMD',
    'year' => '2026',
    'theme' => 'theme-ams.css',
    'estimated_minutes' => 24,
    'inline_style' => <<<'CSS'
.ams-interactive-block {
    display: grid;
    gap: 1rem;
}

.ams-callout {
    display: flex;
    align-items: flex-start;
    gap: 0.75rem;
    padding: 1rem 1.1rem;
    border-radius: 1rem;
    background: linear-gradient(135deg, rgba(56, 189, 248, 0.12), rgba(99, 102, 241, 0.12));
    border: 1px solid rgba(99, 102, 241, 0.18);
    color: var(--text-main);
}

.ams-callout i {
    color: var(--primary);
    font-size: 1.05rem;
    margin-top: 0.1rem;
}

.ams-mnemonic-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(170px, 1fr));
    gap: 0.9rem;
}

.ams-chip,
.ams-neuro-card {
    appearance: none;
    border: 1px solid rgba(99, 102, 241, 0.18);
    background: linear-gradient(180deg, rgba(255, 255, 255, 0.96), rgba(245, 247, 255, 0.96));
    border-radius: 1.1rem;
    padding: 1rem;
    text-align: left;
    cursor: pointer;
    transition: transform 160ms ease, box-shadow 160ms ease, border-color 160ms ease, background 160ms ease;
    box-shadow: 0 18px 34px rgba(15, 23, 42, 0.06);
    color: var(--text-main);
}

.ams-chip:hover,
.ams-neuro-card:hover,
.ams-chip:focus-visible,
.ams-neuro-card:focus-visible {
    transform: translateY(-1px);
    border-color: rgba(99, 102, 241, 0.46);
    box-shadow: 0 18px 34px rgba(79, 70, 229, 0.14);
    outline: none;
}

.ams-chip.is-active,
.ams-neuro-card.is-active {
    border-color: rgba(79, 70, 229, 0.75);
    background: linear-gradient(180deg, rgba(99, 102, 241, 0.14), rgba(129, 140, 248, 0.08));
    box-shadow: 0 22px 40px rgba(79, 70, 229, 0.18);
}

.ams-chip__key {
    display: inline-flex;
    width: 2rem;
    height: 2rem;
    align-items: center;
    justify-content: center;
    border-radius: 999px;
    background: rgba(99, 102, 241, 0.14);
    color: var(--primary);
    font-weight: 800;
    margin-bottom: 0.7rem;
}

.ams-chip__text,
.ams-neuro-card__text {
    display: block;
    font-size: 0.95rem;
    line-height: 1.45;
}

.ams-neuro-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(190px, 1fr));
    gap: 0.9rem;
}

.ams-neuro-card {
    min-height: 170px;
}

.ams-neuro-card__icon {
    display: inline-flex;
    width: 2.5rem;
    height: 2.5rem;
    align-items: center;
    justify-content: center;
    border-radius: 999px;
    background: rgba(239, 68, 68, 0.12);
    color: var(--danger);
    font-size: 1rem;
    margin-bottom: 0.9rem;
}

.ams-neuro-card__title {
    display: block;
    font-weight: 800;
    margin-bottom: 0.5rem;
    font-size: 1rem;
}

.ams-detail-panel {
    min-height: 170px;
    border-radius: 1.2rem;
    border: 1px solid rgba(99, 102, 241, 0.18);
    background: linear-gradient(160deg, rgba(248, 250, 252, 0.98), rgba(238, 242, 255, 0.98));
    box-shadow: inset 0 1px 0 rgba(255, 255, 255, 0.72), 0 18px 34px rgba(15, 23, 42, 0.05);
    padding: 1.15rem 1.2rem;
}

.ams-detail-panel__placeholder {
    display: flex;
    align-items: flex-start;
    gap: 0.9rem;
    color: var(--text-muted);
}

.ams-detail-panel__placeholder i {
    color: var(--primary);
    font-size: 1.15rem;
    margin-top: 0.15rem;
}

.ams-detail-card__eyebrow {
    display: inline-flex;
    align-items: center;
    gap: 0.5rem;
    font-size: 0.78rem;
    font-weight: 700;
    text-transform: uppercase;
    letter-spacing: 0.08em;
    color: var(--primary);
    margin-bottom: 0.7rem;
}

.ams-detail-card__title {
    font-size: 1.12rem;
    font-weight: 800;
    margin-bottom: 0.7rem;
    color: var(--text-main);
}

.ams-detail-card__body {
    color: var(--text-main);
    margin-bottom: 0.9rem;
    line-height: 1.6;
}

.ams-detail-card__grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(180px, 1fr));
    gap: 0.8rem;
}

.ams-detail-card__pill {
    border-radius: 0.95rem;
    padding: 0.8rem 0.85rem;
    background: rgba(255, 255, 255, 0.74);
    border: 1px solid rgba(99, 102, 241, 0.12);
}

.ams-detail-card__pill strong {
    display: block;
    font-size: 0.82rem;
    margin-bottom: 0.28rem;
    color: var(--primary);
}

:is(html[data-theme="dark"], html.dark-mode, body.dark-mode, .dark-mode) .ams-callout {
    background: linear-gradient(135deg, rgba(59, 130, 246, 0.18), rgba(99, 102, 241, 0.18));
    border-color: rgba(129, 140, 248, 0.28);
}

:is(html[data-theme="dark"], html.dark-mode, body.dark-mode, .dark-mode) .ams-chip,
:is(html[data-theme="dark"], html.dark-mode, body.dark-mode, .dark-mode) .ams-neuro-card,
:is(html[data-theme="dark"], html.dark-mode, body.dark-mode, .dark-mode) .ams-detail-panel {
    background: linear-gradient(180deg, rgba(15, 23, 42, 0.92), rgba(30, 41, 59, 0.94));
    border-color: rgba(129, 140, 248, 0.22);
    box-shadow: 0 20px 40px rgba(2, 6, 23, 0.34);
}

:is(html[data-theme="dark"], html.dark-mode, body.dark-mode, .dark-mode) .ams-chip.is-active,
:is(html[data-theme="dark"], html.dark-mode, body.dark-mode, .dark-mode) .ams-neuro-card.is-active {
    background: linear-gradient(180deg, rgba(67, 56, 202, 0.34), rgba(30, 41, 59, 0.98));
    border-color: rgba(165, 180, 252, 0.48);
}

:is(html[data-theme="dark"], html.dark-mode, body.dark-mode, .dark-mode) .ams-chip__text,
:is(html[data-theme="dark"], html.dark-mode, body.dark-mode, .dark-mode) .ams-neuro-card__text,
:is(html[data-theme="dark"], html.dark-mode, body.dark-mode, .dark-mode) .ams-detail-card__body,
:is(html[data-theme="dark"], html.dark-mode, body.dark-mode, .dark-mode) .ams-detail-card__title,
:is(html[data-theme="dark"], html.dark-mode, body.dark-mode, .dark-mode) .ams-detail-panel__placeholder,
:is(html[data-theme="dark"], html.dark-mode, body.dark-mode, .dark-mode) .ams-detail-card__pill {
    color: var(--text-main);
}

:is(html[data-theme="dark"], html.dark-mode, body.dark-mode, .dark-mode) .ams-detail-card__pill {
    background: rgba(30, 41, 59, 0.82);
    border-color: rgba(129, 140, 248, 0.18);
}
CSS,
    'inline_script' => <<<'JS'
(() => {
    const bucketCards = {
        a: {
            eyebrow: 'AEIOU TIPS',
            title: 'Alcohol, Acidosis, Ammonia',
            body: 'Alcohol intoxication and withdrawal, ketoacidosis, lactic acidosis, and hepatic failure all live here. Agitation and hallucinations can be alcohol withdrawal, not primary psychiatric disease.',
            pearl: 'Do not miss',
            pearlText: 'Withdrawal, Wernicke risk, and hepatic encephalopathy can overlap in the same patient.',
            move: 'Best first move',
            moveText: 'Check glucose, vitals, respiratory status, and look hard for withdrawal or liver-failure clues.'
        },
        e: {
            eyebrow: 'AEIOU TIPS',
            title: 'Electrolytes, Endocrine, Encephalopathy',
            body: 'Sodium disorders, calcium extremes, thyroid emergencies, adrenal crisis, and hypertensive encephalopathy can all present as unexplained AMS.',
            pearl: 'Do not miss',
            pearlText: 'Quiet confusion can be severe hyponatremia or endocrine catastrophe before it becomes seizure or shock.',
            move: 'Best first move',
            moveText: 'Push chemistry, ECG, blood gas, and targeted endocrine labs when the phenotype fits.'
        },
        i: {
            eyebrow: 'AEIOU TIPS',
            title: 'Insulin: Hypoglycemia and Hyperglycemia',
            body: 'Hypoglycemia can mimic stroke, seizure, intoxication, or coma. Severe hyperglycemia through DKA or HHS can do the same in the other direction.',
            pearl: 'Do not miss',
            pearlText: 'Glucose belongs in the opening minute of essentially every undifferentiated AMS case.',
            move: 'Best first move',
            moveText: 'Fingerstick glucose now. If low and you cannot safely wait, treat.'
        },
        o: {
            eyebrow: 'AEIOU TIPS',
            title: 'Oxygen, Opiates, and Overdose',
            body: 'Hypoxia and hypercapnia are direct brain poisons. Opioids, sedatives, mixed overdose, and carbon monoxide can all hide behind “sleepiness.”',
            pearl: 'Do not miss',
            pearlText: 'A normal oxygen saturation does not exclude hypercapnia or overdose.',
            move: 'Best first move',
            moveText: 'Watch respirations, pupils, ETCO2 or blood gas when needed, and use naloxone early when opioid toxicity is plausible.'
        },
        u: {
            eyebrow: 'AEIOU TIPS',
            title: 'Uremia',
            body: 'Renal failure can drive lethargy, delirium, asterixis, acidosis, hyperkalemia, and multisystem instability.',
            pearl: 'Do not miss',
            pearlText: 'Dialysis patients can still be toxic, volume overloaded, infected, or severely hyperkalemic at the same time.',
            move: 'Best first move',
            moveText: 'Check chemistry, ECG, acid-base status, and volume picture early.'
        },
        t: {
            eyebrow: 'AEIOU TIPS',
            title: 'Trauma, Temperature, Toxins',
            body: 'Head trauma, intracranial bleed, hypothermia, hyperthermia, and environmental or toxic exposures are easy to miss when the history is poor.',
            pearl: 'Do not miss',
            pearlText: 'An anticoagulated older adult with a fall can have a dangerous bleed after apparently minor trauma.',
            move: 'Best first move',
            moveText: 'Expose, inspect, temperature-check, and keep CT alive when trauma or heat illness fits.'
        },
        i2: {
            eyebrow: 'AEIOU TIPS',
            title: 'Infection',
            body: 'Sepsis, meningitis, encephalitis, pneumonia, urinary infection, and occult abdominal sources remain major AMS causes, especially in older adults.',
            pearl: 'Do not miss',
            pearlText: 'No fever does not safely exclude CNS infection or sepsis in a frail or immunocompromised patient.',
            move: 'Best first move',
            moveText: 'Look for physiology, source, cultures, antibiotics, and LP/CT decisions in parallel.'
        },
        p: {
            eyebrow: 'AEIOU TIPS',
            title: 'Psychiatric and Polypharmacy',
            body: 'Psychiatric agitation is real, but primary psychiatric disease should narrow the case only after medical danger has been assessed honestly. Polypharmacy is a huge older-adult trap.',
            pearl: 'Do not miss',
            pearlText: 'A quiet sedated patient on many medications can be more dangerous than the dramatic agitated one.',
            move: 'Best first move',
            moveText: 'Review the medication list, tox branch, vitals, and collateral history before declaring the cause psychiatric.'
        },
        s: {
            eyebrow: 'AEIOU TIPS',
            title: 'Stroke, Seizure, Shock, SAH',
            body: 'Structural brain emergencies and shock states can both cause profound mental-status change. The timeline and focality matter here.',
            pearl: 'Do not miss',
            pearlText: 'Persistent post-ictal failure to recover is not automatically benign, and thunderclap headache before collapse is a hemorrhage warning.',
            move: 'Best first move',
            moveText: 'Keep CT, stroke protocol, status epilepticus treatment, and shock resuscitation visible until one branch clearly wins.'
        }
    };

    const neuroCards = {
        stroke: {
            eyebrow: 'Neuro branch',
            title: 'Stroke Path',
            body: 'Sudden focal deficit, aphasia, gaze deviation, neglect, or cortical signs should trigger rapid stroke thinking even when the patient is globally confused.',
            pearl: 'Top mimic',
            pearlText: 'Hypoglycemia still belongs near the top until checked.',
            move: 'Best first move',
            moveText: 'Activate the stroke pathway and move toward rapid noncontrast head CT and reperfusion eligibility review.'
        },
        hemorrhage: {
            eyebrow: 'Neuro branch',
            title: 'ICH / SAH Path',
            body: 'Thunderclap headache, vomiting, abrupt collapse, coma, anticoagulation, or hypertensive emergency should widen concern for intracranial hemorrhage fast.',
            pearl: 'Do not miss',
            pearlText: 'A normal first exam does not erase the hemorrhage concern when the story is abrupt and severe.',
            move: 'Best first move',
            moveText: 'Get emergent head CT, control physiology, and escalate quickly when hemorrhage is plausible.'
        },
        seizure: {
            eyebrow: 'Neuro branch',
            title: 'Seizure / Post-Ictal Path',
            body: 'Witnessed convulsion, tongue bite, incontinence, gaze preference, or delayed recovery should keep seizure and nonconvulsive status visible.',
            pearl: 'Action threshold',
            pearlText: 'Five minutes or recurrent seizures without recovery should be treated as status epilepticus.',
            move: 'Best first move',
            moveText: 'Protect airway and breathing, check glucose, and escalate seizure treatment if recovery is not convincing.'
        }
    };

    function renderDetailCard(data) {
        return `
            <div class="ams-detail-card">
                <div class="ams-detail-card__eyebrow"><i class="fas fa-layer-group"></i>${data.eyebrow}</div>
                <div class="ams-detail-card__title">${data.title}</div>
                <p class="ams-detail-card__body">${data.body}</p>
                <div class="ams-detail-card__grid">
                    <div class="ams-detail-card__pill">
                        <strong>${data.pearl}</strong>
                        <span>${data.pearlText}</span>
                    </div>
                    <div class="ams-detail-card__pill">
                        <strong>${data.move}</strong>
                        <span>${data.moveText}</span>
                    </div>
                </div>
            </div>
        `;
    }

    function wireInteractiveCards(selector, panelSelector, dataset, attrName) {
        const buttons = Array.from(document.querySelectorAll(selector));
        const panel = document.querySelector(panelSelector);
        if (!buttons.length || !panel) {
            return;
        }

        buttons.forEach((button) => {
            button.addEventListener('click', () => {
                const key = button.getAttribute(attrName);
                if (!key || !dataset[key]) {
                    return;
                }

                buttons.forEach((candidate) => candidate.classList.toggle('is-active', candidate === button));
                panel.innerHTML = renderDetailCard(dataset[key]);
            });
        });
    }

    document.addEventListener('DOMContentLoaded', () => {
        wireInteractiveCards('[data-ams-bucket]', '[data-ams-bucket-panel]', bucketCards, 'data-ams-bucket');
        wireInteractiveCards('[data-ams-neuro]', '[data-ams-neuro-panel]', neuroCards, 'data-ams-neuro');
    });
})();
JS,
    'hero' => [
        'icon' => 'fas fa-brain',
        'eyebrow' => 'Canonical Neuro Symptom Course',
        'title' => 'Altered mental status becomes safer when the team treats physiology first and keeps the lethal branches visible.',
        'description' => 'This shell course is the front-door emergency approach to AMS: first-minute stabilization, immediate reversible causes, structured differential, imaging thresholds, stroke and seizure, infection, toxic-metabolic causes, delirium, and disposition.',
        'highlights' => [
            ['icon' => 'fas fa-book-open', 'title' => count($amsSlides) . ' Learning Slides', 'text' => 'From first-minute stabilization to final disposition'],
            ['icon' => 'fas fa-bolt', 'title' => 'Reversible First', 'text' => 'Glucose, oxygenation, naloxone, temperature, and ventilation before drift'],
            ['icon' => 'fas fa-clipboard-check', 'title' => count($quizData) . ' Quiz Questions', 'text' => 'Rapid retention check for high-risk AMS decisions'],
        ],
        'callout_title' => 'Clinical Theme',
        'callout_html' => 'Use this course as the umbrella ED approach to AMS. It is meant to sit above the more focused delirium and depressed-consciousness modules, not duplicate them.',
    ],
    'objectives' => [
        [
            'title' => 'Knowledge Goals',
            'icon' => 'fas fa-brain',
            'items' => [
                'Separate immediate reversible causes from structural, infectious, toxic, metabolic, traumatic, and psychiatric AMS branches',
                'Recognize when focal deficit, seizure timeline, meningismus, or intoxication clues move the case rapidly toward a specific high-risk path',
                'Use current imaging and emergency-treatment logic more deliberately in stroke, overdose, and persistent unexplained AMS',
            ],
        ],
        [
            'title' => 'Clinical Skills',
            'icon' => 'fas fa-stethoscope',
            'items' => [
                'Run a first-minute AMS assessment that prioritizes airway, breathing, circulation, glucose, and immediate antidote decisions',
                'Choose labs, CT, LP, ECG, and escalation based on the active branch rather than ordering randomly',
                'Make safer admission and discharge decisions based on residual risk and return to baseline, not temporary calm',
            ],
        ],
    ],
    'slides' => $amsSlides,
    'summary' => [
        'core_points' => [
            'AMS is a symptom that should first be approached as a physiologic emergency, not a label',
            'Glucose, oxygenation, ventilation, naloxone need, and temperature are first-minute priorities',
            'Stroke, hemorrhage, seizure, CNS infection, toxicology, and metabolic failure all stay near the top until the branch closes clearly',
            'Disposition is unsafe whenever the patient remains altered or the diagnosis remains uncertain',
        ],
        'pearl_points' => [
            'Hypoactive delirium is easy to miss and still dangerous',
            'Intoxication does not protect a patient from trauma, stroke, or infection',
            'Persistent unexplained AMS keeps imaging and escalation alive',
            'A psychiatric explanation should narrow the case only after medical danger has been assessed honestly',
        ],
        'callout_html' => 'Use the quiz to lock in first-minute glucose testing, seizure timing, CNS infection red flags, CT thresholds, and the safest discharge standard for AMS.',
    ],
    'quiz' => $quizData,
    'references' => [
        [
            'title' => 'Imaging and Neuro Emergency Guidance',
            'icon' => 'fas fa-brain',
            'tone' => 'primary',
            'items' => [
                [
                    'text' => 'ACR Appropriateness Criteria: Altered Mental Status, Coma, Delirium, and Psychosis (2024 update)',
                    'url' => 'https://acsearch.acr.org/docs/3102409/Narrative/',
                ],
                [
                    'text' => 'AHA/ASA 2026 Guideline for the Early Management of Patients With Acute Ischemic Stroke',
                    'url' => 'https://professional.heart.org/en/science-news/2026-guideline-for-the-early-management-of-patients-with-acute-ischemic-stroke',
                ],
            ],
        ],
        [
            'title' => 'Reversible Causes and Infection Guidance',
            'icon' => 'fas fa-syringe',
            'tone' => 'warning',
            'items' => [
                [
                    'text' => 'CDC Lifesaving Naloxone (updated June 11, 2025)',
                    'url' => 'https://www.cdc.gov/stop-overdose/caring/naloxone.html',
                ],
                [
                    'text' => 'IDSA Clinical Practice Guideline for Bacterial Meningitis',
                    'url' => 'https://www.idsociety.org/practice-guideline/bacterial-meningitis/',
                ],
                'Use these principles alongside your local stroke alert, overdose, sepsis, meningitis, and toxicology pathways.',
            ],
        ],
    ],
    'completion_cards' => [
        [
            'icon' => 'fas fa-bolt-lightning',
            'title' => 'First-Minute Discipline',
            'text' => 'You now have a clearer first-minute framework for airway, breathing, circulation, glucose, naloxone, and temperature emergencies.',
        ],
        [
            'icon' => 'fas fa-brain',
            'title' => 'Branch Recognition',
            'text' => 'You strengthened your ability to separate stroke, seizure, infection, toxicology, and metabolic AMS pathways faster.',
        ],
        [
            'icon' => 'fas fa-user-doctor',
            'title' => 'Safer Disposition',
            'text' => 'You can now make more reliable admission and discharge decisions when the mental-status story is still uncertain.',
        ],
    ],
    'completion_message' => 'You have successfully completed the Approach to Altered Mental Status course.',
];

require_once __DIR__ . '/../../includes/course_shell_renderer.php';
