<?php
/** @note PHP 8.4+ runtime target (EduBasic modernization) */
$syncopeSlides = [
    [
        'nav_title' => 'Definition',
        'title_html' => '<i class="fas fa-person-falling text-cyan-100"></i> What Syncope Is',
        'subtitle' => 'A transient loss of consciousness due to cerebral hypoperfusion',
        'heading_html' => '<i class="fas fa-circle-question"></i> Start by naming the event correctly',
        'content_html' => 'Syncope is a transient loss of consciousness caused by global cerebral hypoperfusion, characterized by rapid onset, brief duration, and spontaneous complete recovery. It must be distinguished from seizure, hypoglycemia, intoxication, and other causes of transient loss of consciousness because the evaluation pathway changes immediately once the event is not truly syncopal.',
        'extra_html' => <<<'HTML'
<div class="grid-2 mt-6">
    <div class="card">
        <h3 style="font-weight: 700; margin-bottom: 0.75rem;">Core Features</h3>
        <ul class="space-y-2">
            <li>Rapid onset</li>
            <li>Short duration</li>
            <li>Spontaneous complete recovery</li>
        </ul>
    </div>
    <div class="card">
        <h3 style="font-weight: 700; margin-bottom: 0.75rem;">Immediate Distinguishers</h3>
        <ul class="space-y-2">
            <li>Seizure activity or postictal phase</li>
            <li>Hypoglycemia or metabolic derangement</li>
            <li>Head trauma, intoxication, or psychogenic events</li>
        </ul>
    </div>
</div>
HTML,
        'flashcards' => [
            [
                'tone' => 'primary',
                'front_eyebrow' => 'Recall',
                'front_title' => 'Definition',
                'front_body' => 'What is the first decision in a possible syncope case?',
                'back_eyebrow' => 'Pearl',
                'back_title' => 'Remember',
                'back_body' => 'The first syncope decision is whether the event was actually syncope at all.',
            ],
        ],
        'pearl' => 'The first syncope decision is whether the event was actually syncope at all.',
    ],
    [
        'nav_title' => 'Classification',
        'title_html' => '<i class="fas fa-sitemap text-blue-100"></i> Syncope Classification',
        'subtitle' => 'Reflex, orthostatic, cardiac, and other pathways',
        'heading_html' => '<i class="fas fa-layer-group"></i> Classification makes the workup safer',
        'content_html' => 'Most syncope falls into three broad buckets: reflex syncope, orthostatic hypotension, or cardiac syncope. The dangerous bucket is cardiac syncope because it carries the highest short-term mortality risk. Classification is guided by history, standing vitals, ECG, and whether a serious cause is already suspected.',
        'extra_html' => <<<'HTML'
<div class="grid-3 mt-6">
    <div class="card" style="border-top: 4px solid var(--success);">
        <h3 style="font-weight: 700; margin-bottom: 0.75rem;">Reflex</h3>
        <p style="margin: 0;">Vasovagal, emotional, pain-triggered, or situational syncope with transient reflex-mediated hypotension and bradycardia.</p>
    </div>
    <div class="card" style="border-top: 4px solid var(--warning);">
        <h3 style="font-weight: 700; margin-bottom: 0.75rem;">Orthostatic</h3>
        <p style="margin: 0;">Volume depletion, medication effect, autonomic failure, or neurogenic orthostatic hypotension.</p>
    </div>
    <div class="card" style="border-top: 4px solid var(--danger);">
        <h3 style="font-weight: 700; margin-bottom: 0.75rem;">Cardiac</h3>
        <p style="margin: 0;">Arrhythmia, structural heart disease, or ischemia-related causes with higher mortality risk.</p>
    </div>
</div>
<div class="sy-interactive-block mt-6" data-sy-bucket-root>
    <div class="sy-choice-grid">
        <button type="button" class="sy-choice is-active" data-sy-bucket="reflex">
            <span class="sy-choice-icon"><i class="fas fa-seedling"></i></span>
            <span class="sy-choice-body">
                <strong>Reflex</strong>
                <span>Prodrome, trigger, fast recovery</span>
            </span>
        </button>
        <button type="button" class="sy-choice" data-sy-bucket="orthostatic">
            <span class="sy-choice-icon"><i class="fas fa-arrows-up-down"></i></span>
            <span class="sy-choice-body">
                <strong>Orthostatic</strong>
                <span>Standing, meds, volume loss, autonomic failure</span>
            </span>
        </button>
        <button type="button" class="sy-choice" data-sy-bucket="cardiac">
            <span class="sy-choice-icon"><i class="fas fa-heartbeat"></i></span>
            <span class="sy-choice-body">
                <strong>Cardiac</strong>
                <span>Highest-risk bucket, monitor first</span>
            </span>
        </button>
        <button type="button" class="sy-choice" data-sy-bucket="mimic">
            <span class="sy-choice-icon"><i class="fas fa-brain"></i></span>
            <span class="sy-choice-body">
                <strong>Mimic / Not True Syncope</strong>
                <span>Seizure, toxic-metabolic, trauma, prolonged LOC</span>
            </span>
        </button>
    </div>
    <div class="sy-detail-panel">
        <div data-sy-bucket-detail="reflex">
            <h4>Reflex syncope</h4>
            <p>A warm-room trigger, procedural stress, pain, prolonged standing, nausea, pallor, or tunnel vision all support a reflex story. The key safety move is confirming the rest of the bedside workup still fits.</p>
            <ul class="space-y-2 mt-4">
                <li><strong>High-yield clues:</strong> prodrome, emotional or situational trigger, quick recovery once supine</li>
                <li><strong>Do not miss:</strong> a reflex-looking story with abnormal ECG, exertional collapse, or persistent hypotension</li>
                <li><strong>Best next move:</strong> standing vitals, ECG, hydration plan, and clear return precautions</li>
            </ul>
        </div>
        <div data-sy-bucket-detail="orthostatic" hidden>
            <h4>Orthostatic syncope</h4>
            <p>This bucket fits when standing clearly provokes symptoms and there is a believable physiologic reason such as diuretics, dehydration, blood loss, or autonomic failure.</p>
            <ul class="space-y-2 mt-4">
                <li><strong>High-yield clues:</strong> rise-from-bed symptoms, volume depletion, medication burden, neurogenic disease</li>
                <li><strong>Do not miss:</strong> occult GI bleed, sepsis, or cardiogenic shock masquerading as "just orthostasis"</li>
                <li><strong>Best next move:</strong> orthostatic vitals, med review, bleeding check, and targeted fluid strategy</li>
            </ul>
        </div>
        <div data-sy-bucket-detail="cardiac" hidden>
            <h4>Cardiac syncope</h4>
            <p>This is the danger bucket. Exertional or supine syncope, palpitations before the event, structural heart disease, or ECG abnormalities should push the course toward monitoring and urgent cardiology framing.</p>
            <ul class="space-y-2 mt-4">
                <li><strong>High-yield clues:</strong> exertional event, abnormal ECG, heart failure, chest pain, family history of sudden death</li>
                <li><strong>Do not miss:</strong> intermittent arrhythmia despite a normal first ECG</li>
                <li><strong>Best next move:</strong> telemetry, repeat ECG strategy, troponin/echo when indicated, and monitored disposition</li>
            </ul>
        </div>
        <div data-sy-bucket-detail="mimic" hidden>
            <h4>Mimic or alternate diagnosis</h4>
            <p>Not every collapse is syncope. Prolonged post-event confusion, persistent deficit, toxic-metabolic instability, or head trauma should redirect the workup quickly.</p>
            <ul class="space-y-2 mt-4">
                <li><strong>High-yield clues:</strong> postictal phase, focal deficit, glucose problem, intoxication, prolonged LOC</li>
                <li><strong>Do not miss:</strong> convulsive syncope being mislabeled as seizure or vice versa</li>
                <li><strong>Best next move:</strong> reframe the event before ordering a generic "syncope panel"</li>
            </ul>
        </div>
    </div>
</div>
HTML,
        'pearl' => 'Every syncope workup should deliberately ask: reflex, orthostatic, or cardiac?',
    ],
    [
        'nav_title' => 'Initial Evaluation',
        'title_html' => '<i class="fas fa-stethoscope text-emerald-100"></i> Initial Evaluation',
        'subtitle' => 'History, orthostatics, and ECG first',
        'heading_html' => '<i class="fas fa-magnifying-glass"></i> The bedside workup is still the most valuable part',
        'content_html' => 'The initial evaluation of syncope should answer three questions: was it syncope, is there a clear cause, and is the patient at high risk for a serious cardiovascular outcome? A careful history, focused exam, orthostatic vital signs, and a resting 12-lead ECG provide the highest yield.',
        'extra_html' => <<<'HTML'
<div class="grid-2 mt-6">
    <div class="card">
        <h3 style="font-weight: 700; margin-bottom: 0.75rem;">High-Yield History</h3>
        <ul class="space-y-2">
            <li>Prodrome, triggers, posture, exertion, recovery pattern</li>
            <li>Chest pain, palpitations, dyspnea, GI bleed clues</li>
            <li>Family history of sudden death or inherited arrhythmia</li>
        </ul>
    </div>
    <div class="card">
        <h3 style="font-weight: 700; margin-bottom: 0.75rem;">Core Bedside Tests</h3>
        <ul class="space-y-2">
            <li>Standing blood pressure and heart rate</li>
            <li>12-lead ECG in all patients</li>
            <li>Glucose, pregnancy test, or targeted labs when indicated</li>
        </ul>
    </div>
</div>
HTML,
        'flashcards' => [
            [
                'tone' => 'primary',
                'front_eyebrow' => 'Must do',
                'front_title' => 'Initial test all syncope patients should get',
                'front_body' => 'What single study should not be skipped?',
                'back_eyebrow' => 'Answer',
                'back_title' => 'A 12-lead ECG',
                'back_body' => 'The ECG is central because cardiac syncope is the highest-risk pathway and cannot be excluded clinically alone.',
            ],
        ],
        'pearl' => 'Standing vitals and ECG are not “optional extras” in syncope. They are the core bedside workup.',
    ],
    [
        'nav_title' => 'Investigations',
        'title_html' => '<i class="fas fa-vial text-indigo-100"></i> Essential Investigations',
        'subtitle' => 'Test deliberately, not reflexively',
        'heading_html' => '<i class="fas fa-list-check"></i> Most syncope does not need a broad shotgun workup',
        'content_html' => 'The best syncope investigations are targeted. ECG is universal. Bedside glucose is low-cost and high-yield. Hemoglobin, pregnancy testing, troponin, or imaging should answer specific questions such as bleeding, ischemia, or trauma rather than being ordered automatically in every patient.',
        'extra_html' => <<<'HTML'
<div class="grid-2 mt-6">
    <div class="card">
        <h3 style="font-weight: 700; margin-bottom: 0.75rem;">Common Useful Tests</h3>
        <ul class="space-y-2">
            <li>ECG for all patients</li>
            <li>Glucose in altered or unclear events</li>
            <li>CBC when anemia or bleeding is plausible</li>
            <li>Troponin when ischemia is suspected</li>
        </ul>
    </div>
    <div class="card">
        <h3 style="font-weight: 700; margin-bottom: 0.75rem;">When To Escalate</h3>
        <ul class="space-y-2">
            <li>Telemetry or monitoring for arrhythmic suspicion</li>
            <li>Echocardiography for structural heart disease concern</li>
            <li>CT head only when trauma, focal deficits, or alternate neurologic concern exists</li>
        </ul>
    </div>
</div>
HTML,
        'flashcards' => [
            [
                'tone' => 'info',
                'front_eyebrow' => 'Recall',
                'front_title' => 'Investigations',
                'front_body' => 'Does a normal ECG fully exclude cardiac syncope?',
                'back_eyebrow' => 'Pearl',
                'back_title' => 'Remember',
                'back_body' => 'A normal ECG does not rule out cardiac syncope, but skipping the ECG is still a major miss.',
            ],
        ],
        'pearl' => 'A normal ECG does not rule out cardiac syncope, but skipping the ECG is still a major miss.',
    ],
    [
        'nav_title' => 'Risk Features',
        'title_html' => '<i class="fas fa-triangle-exclamation text-red-100"></i> High-Risk Features',
        'subtitle' => 'Who might have a dangerous cause',
        'heading_html' => '<i class="fas fa-shield-halved"></i> Risk stratification supports disposition',
        'content_html' => 'Risk tools are supports, not replacements for judgment. The highest-risk syncope patients are those with abnormal ECGs, known structural heart disease, exertional or supine syncope, persistent abnormal vitals, severe anemia or bleeding concern, or a clear cardiovascular suspicion. The Canadian Syncope Risk Score is more useful than older rules when used in context.',
        'extra_html' => <<<'HTML'
<div class="grid-2 mt-6">
    <div class="card" style="border-left: 4px solid var(--danger);">
        <h3 style="font-weight: 700; margin-bottom: 0.75rem;">High-Risk Clues</h3>
        <ul class="space-y-2">
            <li>Abnormal ECG</li>
            <li>Syncope during exertion or while supine</li>
            <li>Chest pain, palpitations, or dyspnea</li>
            <li>Heart failure or known structural disease</li>
            <li>Family history of sudden death</li>
        </ul>
    </div>
    <div class="card" style="border-left: 4px solid var(--success);">
        <h3 style="font-weight: 700; margin-bottom: 0.75rem;">Low-Risk Shape</h3>
        <ul class="space-y-2">
            <li>Clear vasovagal trigger or orthostatic mechanism</li>
            <li>Normal ECG and reassuring standing vitals</li>
            <li>No serious comorbidity or cardiac warning features</li>
        </ul>
    </div>
</div>
<div class="sy-interactive-block mt-6" data-sy-risk-root>
    <div class="sy-choice-grid sy-choice-grid--compact">
        <button type="button" class="sy-choice is-active" data-sy-risk="cardiac">
            <span class="sy-choice-icon"><i class="fas fa-bolt"></i></span>
            <span class="sy-choice-body">
                <strong>Cardiac Red Flags</strong>
                <span>Monitor and escalate</span>
            </span>
        </button>
        <button type="button" class="sy-choice" data-sy-risk="bleed">
            <span class="sy-choice-icon"><i class="fas fa-droplet"></i></span>
            <span class="sy-choice-body">
                <strong>Bleed / Volume Loss</strong>
                <span>Hidden unstable cause</span>
            </span>
        </button>
        <button type="button" class="sy-choice" data-sy-risk="lowrisk">
            <span class="sy-choice-icon"><i class="fas fa-house-medical"></i></span>
            <span class="sy-choice-body">
                <strong>Low-Risk Shape</strong>
                <span>Reassuring discharge pattern</span>
            </span>
        </button>
    </div>
    <div class="sy-detail-panel">
        <div data-sy-risk-detail="cardiac">
            <h4>Cardiac-risk profile</h4>
            <p>Exertional or supine syncope, an abnormal ECG, palpitations before collapse, or known structural disease should shift the team toward monitored evaluation rather than outpatient reassurance.</p>
            <ul class="space-y-2 mt-4">
                <li><strong>Examples:</strong> exertional collapse, bifascicular block, QT prolongation, family history of sudden death</li>
                <li><strong>Disposition:</strong> telemetry, urgent cardiology framing, and no casual discharge</li>
            </ul>
        </div>
        <div data-sy-risk-detail="bleed" hidden>
            <h4>Bleed or volume-loss profile</h4>
            <p>Some "syncope" is really the first clue to hemorrhage or major intravascular depletion. GI bleed, ectopic pregnancy, dehydration, sepsis, or medication-related hypotension can sit in this bucket.</p>
            <ul class="space-y-2 mt-4">
                <li><strong>Examples:</strong> melena, hematemesis, pregnancy-risk history, profound orthostasis, hot-weather volume loss</li>
                <li><strong>Disposition:</strong> fix the underlying physiology, not just the faint</li>
            </ul>
        </div>
        <div data-sy-risk-detail="lowrisk" hidden>
            <h4>Low-risk discharge shape</h4>
            <p>The safest discharge story is a convincing vasovagal or orthostatic explanation plus a reassuring ECG, stable vitals, no major injury, and reliable follow-up.</p>
            <ul class="space-y-2 mt-4">
                <li><strong>Examples:</strong> prolonged standing, hot room, clear prodrome, quick recovery, normal ECG</li>
                <li><strong>Disposition:</strong> discharge with recurrence counseling, hydration advice, and return precautions</li>
            </ul>
        </div>
    </div>
</div>
HTML,
        'micro_check' => [
            'tone' => 'danger',
            'eyebrow' => 'Risk check',
            'title' => 'Quick Cardiac Red Flag',
            'prompt' => 'Which syncope scenario is most concerning for a cardiac cause?',
            'options' => [
                'A' => 'Syncope during prolonged standing in a hot room',
                'B' => 'Syncope immediately after defecation',
                'C' => 'Syncope during exercise',
                'D' => 'Syncope after seeing blood',
            ],
            'answer' => 'C',
            'explanation' => 'Exertional syncope is a major high-risk feature because it raises concern for arrhythmia or structural heart disease.',
            'success_message' => 'Correct. Exertional syncope should always make you think cardiac until proven otherwise.',
            'failure_message' => 'The highest-risk story here is the one that happens during exercise.',
        ],
        'pearl' => 'Exertional or supine syncope is a red flag until a safer explanation is proved.',
    ],
    [
        'nav_title' => 'Reflex Syncope',
        'title_html' => '<i class="fas fa-heart text-pink-100"></i> Vasovagal and Situational Syncope',
        'subtitle' => 'The common reflex pathway',
        'heading_html' => '<i class="fas fa-seedling"></i> Reflex syncope is common, but still deserves explanation',
        'content_html' => 'Vasovagal syncope is the most common benign syncope pattern and is often triggered by pain, fear, prolonged standing, emotional stress, heat, or dehydration. Situational syncope occurs with triggers such as coughing, urination, defecation, swallowing, or postprandial physiology. A recognizable prodrome supports reflex mechanisms.',
        'extra_html' => <<<'HTML'
<div class="grid-2 mt-6">
    <div class="card">
        <h3 style="font-weight: 700; margin-bottom: 0.75rem;">Typical Features</h3>
        <ul class="space-y-2">
            <li>Nausea, warmth, tunnel vision, diaphoresis</li>
            <li>Prolonged standing or emotional trigger</li>
            <li>Fast, complete recovery after lying down</li>
        </ul>
    </div>
    <div class="card">
        <h3 style="font-weight: 700; margin-bottom: 0.75rem;">Situational Triggers</h3>
        <ul class="space-y-2">
            <li>Micturition or defecation</li>
            <li>Cough or swallowing</li>
            <li>Postprandial hypotension</li>
            <li>Pain or procedural stress</li>
        </ul>
    </div>
</div>
HTML,
        'flashcards' => [
            [
                'tone' => 'warning',
                'front_eyebrow' => 'Recall',
                'front_title' => 'Reflex Syncope',
                'front_body' => 'When is a vasovagal story truly reassuring?',
                'back_eyebrow' => 'Pearl',
                'back_title' => 'Remember',
                'back_body' => 'A good vasovagal story is reassuring only when the ECG, vitals, and recovery pattern also fit.',
            ],
        ],
        'pearl' => 'A good vasovagal story is reassuring only when the ECG, vitals, and recovery pattern also fit.',
    ],
    [
        'nav_title' => 'Cardiac Syncope',
        'title_html' => '<i class="fas fa-heartbeat text-red-100"></i> Cardiac Syncope',
        'subtitle' => 'The highest mortality pathway',
        'heading_html' => '<i class="fas fa-bolt"></i> Arrhythmias and structural disease are the danger zone',
        'content_html' => 'Cardiac syncope carries the highest short-term mortality because the cause may be an unstable arrhythmia or critical structural disease. Warning features include exertional or supine syncope, abnormal ECG, known heart disease, palpitations before the event, or a family history of sudden cardiac death.',
        'extra_html' => <<<'HTML'
<div class="grid-2 mt-6">
    <div class="card">
        <h3 style="font-weight: 700; margin-bottom: 0.75rem;">Arrhythmic Causes</h3>
        <ul class="space-y-2">
            <li>VT/VF or high-grade AV block</li>
            <li>Brugada, long QT, WPW, inherited channelopathy clues</li>
            <li>Intermittent tachyarrhythmia or bradyarrhythmia</li>
        </ul>
    </div>
    <div class="card">
        <h3 style="font-weight: 700; margin-bottom: 0.75rem;">Structural Causes</h3>
        <ul class="space-y-2">
            <li>Aortic stenosis</li>
            <li>Hypertrophic cardiomyopathy</li>
            <li>Massive PE or ischemia-related pump failure</li>
            <li>Severe cardiomyopathy or heart failure</li>
        </ul>
    </div>
</div>
HTML,
        'flashcards' => [
            [
                'tone' => 'danger',
                'front_eyebrow' => 'Highest risk',
                'front_title' => 'Which syncope type carries the highest mortality?',
                'front_body' => 'Think arrhythmia and structural disease.',
                'back_eyebrow' => 'Answer',
                'back_title' => 'Cardiac syncope',
                'back_body' => 'Because the underlying cause may be lethal arrhythmia or serious structural heart disease.',
            ],
        ],
        'pearl' => 'When the event sounds cardiac, the safest disposition is usually monitoring and urgent cardiology-directed evaluation.',
    ],
    [
        'nav_title' => 'Orthostatic and Autonomic',
        'title_html' => '<i class="fas fa-arrows-up-down text-amber-100"></i> Orthostatic and Autonomic Syncope',
        'subtitle' => 'Blood pressure regulation failure',
        'heading_html' => '<i class="fas fa-gauge-high"></i> Volume, medications, and autonomic function all matter',
        'content_html' => 'Orthostatic syncope is driven by impaired blood pressure adaptation on standing. It may reflect dehydration, blood loss, medications, autonomic failure, or neurogenic orthostatic hypotension. Symptoms are often posture-related and improve when the patient sits or lies down.',
        'extra_html' => <<<'HTML'
<div class="grid-2 mt-6">
    <div class="card">
        <h3 style="font-weight: 700; margin-bottom: 0.75rem;">Orthostatic Clues</h3>
        <ul class="space-y-2">
            <li>Symptoms on rising from bed or chair</li>
            <li>Volume depletion or diuretic use</li>
            <li>Autonomic neuropathy or Parkinsonian disease</li>
        </ul>
    </div>
    <div class="card">
        <h3 style="font-weight: 700; margin-bottom: 0.75rem;">Typical Threshold</h3>
        <ul class="space-y-2">
            <li>Systolic drop of at least 20 mmHg</li>
            <li>Diastolic drop of at least 10 mmHg</li>
            <li>Assessed within minutes of standing</li>
        </ul>
    </div>
</div>
HTML,
        'flashcards' => [
            [
                'tone' => 'success',
                'front_eyebrow' => 'Recall',
                'front_title' => 'Orthostatic and Autonomic',
                'front_body' => 'What review is part of the syncope exam in older adults?',
                'back_eyebrow' => 'Pearl',
                'back_title' => 'Remember',
                'back_body' => 'Medication review is part of the syncope exam, especially in older adults and polypharmacy patients.',
            ],
        ],
        'pearl' => 'Medication review is part of the syncope exam, especially in older adults and polypharmacy patients.',
    ],
    [
        'nav_title' => 'Neurologic Mimics',
        'title_html' => '<i class="fas fa-brain text-indigo-100"></i> Neurologic Mimics and Special Populations',
        'subtitle' => 'Not every transient LOC event is syncope',
        'heading_html' => '<i class="fas fa-user-group"></i> Neurologic, pediatric, and geriatric context changes the workup',
        'content_html' => 'Neurologic causes of transient loss of consciousness are far less common than many clinicians think, but seizures, stroke, and metabolic causes still matter when the story does not fit true syncope. Pediatric and geriatric patients also need age-specific interpretation of triggers, orthostasis, trauma risk, and comorbidity burden.',
        'extra_html' => <<<'HTML'
<div class="grid-2 mt-6">
    <div class="card">
        <h3 style="font-weight: 700; margin-bottom: 0.75rem;">When It May Not Be Syncope</h3>
        <ul class="space-y-2">
            <li>Prolonged confusion or focal deficits</li>
            <li>Tonic-clonic activity or postictal recovery</li>
            <li>Persistent hypoglycemia or toxic/metabolic abnormalities</li>
        </ul>
    </div>
    <div class="card">
        <h3 style="font-weight: 700; margin-bottom: 0.75rem;">Population Nuances</h3>
        <ul class="space-y-2">
            <li>Children: congenital heart disease, exertional events, POTS patterns</li>
            <li>Older adults: polypharmacy, falls, carotid sinus sensitivity, occult bleeding</li>
            <li>Both extremes: witness history is especially helpful</li>
        </ul>
    </div>
</div>
HTML,
        'flashcards' => [
            [
                'tone' => 'primary',
                'front_eyebrow' => 'Recall',
                'front_title' => 'Neurologic Mimics',
                'front_body' => 'What “test” is often most valuable in unexplained TLOC?',
                'back_eyebrow' => 'Pearl',
                'back_title' => 'Remember',
                'back_body' => 'A witness description is one of the most valuable “tests” in unexplained transient loss of consciousness.',
            ],
        ],
        'pearl' => 'A witness description is one of the most valuable “tests” in unexplained transient loss of consciousness.',
    ],
    [
        'nav_title' => 'Disposition',
        'title_html' => '<i class="fas fa-hospital-user text-emerald-100"></i> Management and Disposition',
        'subtitle' => 'Who goes home and who needs monitoring',
        'heading_html' => '<i class="fas fa-door-open"></i> Safe disposition is the main ED decision',
        'content_html' => 'Disposition depends on whether a serious cause is suspected or found. High-risk patients with abnormal ECGs, persistent vital-sign abnormalities, cardiac red flags, severe anemia, or serious trauma usually need monitored evaluation. Low-risk reflex or orthostatic syncope with reassuring bedside workup can often be discharged with follow-up and clear instructions.',
        'extra_html' => <<<'HTML'
<div class="grid-2 mt-6">
    <div class="card" style="border-left: 4px solid var(--danger);">
        <h3 style="font-weight: 700; margin-bottom: 0.75rem;">Admit / Monitor</h3>
        <ul class="space-y-2">
            <li>Abnormal ECG or persistent abnormal vitals</li>
            <li>Cardiac red flags or structural disease</li>
            <li>Serious cause found or strongly suspected</li>
            <li>Major trauma or active bleed concern</li>
        </ul>
    </div>
    <div class="card" style="border-left: 4px solid var(--success);">
        <h3 style="font-weight: 700; margin-bottom: 0.75rem;">Discharge Candidates</h3>
        <ul class="space-y-2">
            <li>Clear vasovagal or orthostatic explanation</li>
            <li>Reassuring ECG, exam, and standing vitals</li>
            <li>No serious comorbidity or injury</li>
            <li>Good follow-up and return precautions in place</li>
        </ul>
    </div>
</div>
HTML,
        'micro_check' => [
            'tone' => 'success',
            'eyebrow' => 'Disposition check',
            'title' => 'Quick Low-Risk Decision',
            'prompt' => 'Which syncope patient is most appropriate for ED discharge with follow-up?',
            'options' => [
                'A' => 'Syncope during exercise with abnormal ECG',
                'B' => 'Syncope while supine with chest pain',
                'C' => 'Clear vasovagal syncope after prolonged standing with normal ECG and reassuring vitals',
                'D' => 'Unexplained syncope in a patient with heart failure and family history of sudden death',
            ],
            'answer' => 'C',
            'explanation' => 'A classic vasovagal story with normal ECG and reassuring standing vitals is the safest discharge pattern among these options.',
            'success_message' => 'Correct. This is the classic low-risk discharge story.',
            'failure_message' => 'Look for the reflex pattern with a reassuring ECG and no cardiac red flags.',
        ],
        'flashcards' => [
            [
                'tone' => 'info',
                'front_eyebrow' => 'Recall',
                'front_title' => 'Disposition',
                'front_body' => 'Is syncope discharge a default when the patient looks well again?',
                'back_eyebrow' => 'Pearl',
                'back_title' => 'Remember',
                'back_body' => 'Syncope discharge should be a defended decision, not a default when the patient looks well again.',
            ],
        ],
        'pearl' => 'Syncope discharge should be a defended decision, not a default when the patient looks well again.',
    ],
    [
        'nav_title' => 'Driving and Prevention',
        'title_html' => '<i class="fas fa-car text-violet-100"></i> Driving Advice and Prevention',
        'subtitle' => 'Counseling matters after the episode',
        'heading_html' => '<i class="fas fa-road"></i> Prevent recurrence and document safety advice',
        'content_html' => 'Driving advice after syncope depends on the suspected cause, recurrence risk, treatment success, and whether the patient drives privately or commercially. Education should also cover hydration, medication adjustment, trigger avoidance, compression strategies for orthostatic patients, and follow-up plans for recurrent or unexplained syncope.',
        'extra_html' => <<<'HTML'
<div class="grid-2 mt-6">
    <div class="card">
        <h3 style="font-weight: 700; margin-bottom: 0.75rem;">Driving Red Flags</h3>
        <ul class="space-y-2">
            <li>Unexplained syncope with high recurrence risk</li>
            <li>Syncope occurring while driving</li>
            <li>Untreated arrhythmic or structural cause</li>
        </ul>
    </div>
    <div class="card">
        <h3 style="font-weight: 700; margin-bottom: 0.75rem;">Prevention Themes</h3>
        <ul class="space-y-2">
            <li>Hydration and salt when appropriate</li>
            <li>Medication review and adjustment</li>
            <li>Counterpressure maneuvers for reflex syncope</li>
            <li>Documented follow-up and recurrence plan</li>
        </ul>
    </div>
</div>
<div class="sy-interactive-block mt-6" data-sy-driving-root>
    <div class="sy-choice-grid sy-choice-grid--compact">
        <button type="button" class="sy-choice is-active" data-sy-driving="restrict">
            <span class="sy-choice-icon"><i class="fas fa-ban"></i></span>
            <span class="sy-choice-body">
                <strong>Restrict Driving</strong>
                <span>Unsafe until clarified or treated</span>
            </span>
        </button>
        <button type="button" class="sy-choice" data-sy-driving="resume">
            <span class="sy-choice-icon"><i class="fas fa-check-circle"></i></span>
            <span class="sy-choice-body">
                <strong>May Resume</strong>
                <span>Lower recurrence setting</span>
            </span>
        </button>
        <button type="button" class="sy-choice" data-sy-driving="prevent">
            <span class="sy-choice-icon"><i class="fas fa-hand-holding-droplet"></i></span>
            <span class="sy-choice-body">
                <strong>Prevent Recurrence</strong>
                <span>What to teach before discharge</span>
            </span>
        </button>
    </div>
    <div class="sy-detail-panel">
        <div data-sy-driving-detail="restrict">
            <h4>When to restrict driving</h4>
            <p>Unexplained syncope, syncope while driving, recurrent syncope without a reliable prodrome, or untreated cardiac causes should prompt explicit temporary restriction and documentation.</p>
            <ul class="space-y-2 mt-4">
                <li><strong>High-risk stories:</strong> cardiac or arrhythmic syncope, commercial driving, recurrent unexplained events</li>
                <li><strong>Documentation point:</strong> write the advice clearly, including private versus occupational driving context</li>
            </ul>
        </div>
        <div data-sy-driving-detail="resume" hidden>
            <h4>When resumption is more reasonable</h4>
            <p>Patients with a single vasovagal episode, a clear reversible orthostatic cause, or a corrected cardiac cause may return to driving after symptoms are controlled and specialist advice is satisfied.</p>
            <ul class="space-y-2 mt-4">
                <li><strong>Safer examples:</strong> single reflex episode with strong prodrome, corrected medication-related orthostasis</li>
                <li><strong>Guardrail:</strong> local licensing rules and occupational standards still matter</li>
            </ul>
        </div>
        <div data-sy-driving-detail="prevent" hidden>
            <h4>Prevention teaching worth doing</h4>
            <p>The old course was right to emphasize education. Prevention works best when the patient is taught what to do before the next faint, not just what diagnosis they might have.</p>
            <ul class="space-y-2 mt-4">
                <li><strong>Reflex syncope:</strong> hydration, salt when appropriate, trigger avoidance, counterpressure maneuvers</li>
                <li><strong>Orthostatic syncope:</strong> medication review, compression strategies, slower positional changes</li>
                <li><strong>Everyone:</strong> follow-up plan, warning signs, and recurrence instructions</li>
            </ul>
        </div>
    </div>
</div>
HTML,
        'pearl' => 'Driving counseling should be individualized and documented, especially after unexplained or recurrent syncope.',
    ],
];

$quizData = [
    [
        'q' => 'Which statement best defines true syncope?',
        'opts' => [
            'A' => 'A prolonged loss of consciousness with postictal confusion',
            'B' => 'Transient loss of consciousness due to cerebral hypoperfusion with spontaneous complete recovery',
            'C' => 'Any collapse caused by seizure activity',
            'D' => 'Any dizziness without loss of consciousness',
        ],
        'ans' => 'B',
        'exp' => 'True syncope is a transient loss of consciousness caused by cerebral hypoperfusion, with rapid onset and spontaneous complete recovery.',
    ],
    [
        'q' => 'Which feature is most concerning for cardiac syncope?',
        'opts' => [
            'A' => 'Syncope during prolonged standing',
            'B' => 'Syncope during exercise',
            'C' => 'Syncope after eating',
            'D' => 'Syncope during defecation',
        ],
        'ans' => 'B',
        'exp' => 'Exertional syncope is a major red flag for arrhythmic or structural cardiac disease and should be treated as high risk.',
    ],
    [
        'q' => 'What is the single most important initial diagnostic test in syncope evaluation?',
        'opts' => [
            'A' => 'Head CT in every patient',
            'B' => 'EEG',
            'C' => '12-lead ECG',
            'D' => 'MRI brain',
        ],
        'ans' => 'C',
        'exp' => 'A 12-lead ECG is central to syncope evaluation because it can identify arrhythmic or structural clues that define the highest-risk pathway.',
    ],
    [
        'q' => 'Which medication class commonly contributes to orthostatic hypotension and syncope?',
        'opts' => [
            'A' => 'Diuretics',
            'B' => 'Topical antibiotics',
            'C' => 'Inhaled bronchodilators only',
            'D' => 'Topical antifungals',
        ],
        'ans' => 'A',
        'exp' => 'Diuretics can cause volume depletion and are a common medication contributor to orthostatic syncope.',
    ],
    [
        'q' => 'Which syncope patient is the best discharge candidate from the ED?',
        'opts' => [
            'A' => 'Unexplained syncope with abnormal ECG',
            'B' => 'Syncope while supine with chest pain',
            'C' => 'Clear vasovagal syncope with normal ECG and reassuring vitals',
            'D' => 'Syncope in a patient with heart failure and family history of sudden death',
        ],
        'ans' => 'C',
        'exp' => 'A classic vasovagal episode with a normal ECG and reassuring vitals is the lowest-risk scenario here and is usually appropriate for discharge with good follow-up and return precautions.',
    ],
];

$courseConfig = [
    'title' => 'Syncope',
    'subtitle' => 'Evaluation, Risk Stratification, and Safe Emergency Disposition',
    'author' => 'AAliMD',
    'year' => '2026',
    'theme' => 'theme-syncope.css',
    'estimated_minutes' => 20,
    'hero' => [
        'icon' => 'fas fa-person-falling',
        'section_icon' => 'fas fa-door-open',
        'headline' => 'A structured ED framework for transient loss of consciousness',
        'body_html' => 'This course focuses on the emergency evaluation of syncope: definition, classification, high-yield bedside workup, risk features, cardiac danger signs, orthostatic and reflex pathways, and safe disposition. The goal is to identify the high-risk cardiac minority without over-testing everyone else.',
        'stats' => [
            ['icon' => 'fas fa-book-open', 'title' => count($syncopeSlides) . ' Learning Slides', 'text' => 'From definition and ECG to driving advice'],
            ['icon' => 'fas fa-heartbeat', 'title' => 'Risk-Driven Care', 'text' => 'Built around cardiac red flags and safe discharge logic'],
            ['icon' => 'fas fa-clipboard-check', 'title' => count($quizData) . ' Quiz Questions', 'text' => 'Rapid retention check before completion'],
        ],
        'callout_icon' => 'fas fa-shield-cat',
        'callout_title' => 'Core ED Theme',
        'callout_tone' => 'success',
        'callout_body_html' => 'The best syncope workup is disciplined bedside medicine: history, standing vitals, ECG, and risk framing before broad testing.',
    ],
    'objectives' => [
        [
            'title' => 'Knowledge Goals',
            'icon' => 'fas fa-lightbulb',
            'tone' => 'warning',
            'items' => [
                'Differentiate reflex, orthostatic, and cardiac syncope patterns',
                'Recognize high-risk features that change ED disposition',
                'Use bedside evaluation to separate true syncope from mimics',
            ],
        ],
        [
            'title' => 'Clinical Skills',
            'icon' => 'fas fa-hand-holding-medical',
            'tone' => 'success',
            'items' => [
                'Apply standing vitals and ECG-first syncope evaluation safely',
                'Identify low-risk patients appropriate for discharge with follow-up',
                'Document recurrence counseling, driving advice, and prevention clearly',
            ],
        ],
    ],
    'inline_style' => <<<'CSS'
.sy-interactive-block {
    margin-top: 1.5rem;
    border: 1px solid rgba(34, 197, 94, 0.12);
    background:
        radial-gradient(circle at top left, rgba(34, 211, 238, 0.18), transparent 42%),
        linear-gradient(145deg, rgba(255, 255, 255, 0.96), rgba(240, 249, 255, 0.94));
    border-radius: 24px;
    padding: 1.2rem;
    box-shadow: 0 20px 40px rgba(15, 23, 42, 0.08);
}

.sy-choice-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(180px, 1fr));
    gap: 0.85rem;
}

.sy-choice-grid--compact {
    grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
}

.sy-choice {
    display: flex;
    align-items: flex-start;
    gap: 0.85rem;
    width: 100%;
    border: 1px solid rgba(59, 130, 246, 0.18);
    border-radius: 18px;
    padding: 0.95rem 1rem;
    background: rgba(255, 255, 255, 0.86);
    color: var(--text-main);
    text-align: left;
    transition: transform 0.18s ease, box-shadow 0.18s ease, border-color 0.18s ease, background 0.18s ease;
}

.sy-choice:hover,
.sy-choice:focus-visible {
    transform: translateY(-2px);
    border-color: rgba(14, 165, 233, 0.44);
    box-shadow: 0 12px 24px rgba(14, 165, 233, 0.16);
    outline: none;
}

.sy-choice.is-active {
    background: linear-gradient(135deg, rgba(8, 145, 178, 0.18), rgba(14, 165, 233, 0.1));
    border-color: rgba(8, 145, 178, 0.52);
    box-shadow: 0 16px 30px rgba(14, 165, 233, 0.18);
}

.sy-choice-icon {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    width: 2.5rem;
    height: 2.5rem;
    border-radius: 999px;
    background: linear-gradient(135deg, rgba(14, 165, 233, 0.18), rgba(34, 197, 94, 0.14));
    color: #0f766e;
    flex-shrink: 0;
}

.sy-choice-body {
    display: flex;
    flex-direction: column;
    gap: 0.18rem;
}

.sy-choice-body strong {
    font-size: 0.98rem;
    font-weight: 800;
}

.sy-choice-body span {
    font-size: 0.83rem;
    color: var(--text-muted);
}

.sy-detail-panel {
    margin-top: 1rem;
    border-radius: 20px;
    padding: 1rem 1.1rem;
    background: rgba(255, 255, 255, 0.8);
    border: 1px solid rgba(148, 163, 184, 0.2);
}

.sy-detail-panel h4 {
    margin: 0 0 0.55rem;
    font-size: 1rem;
    font-weight: 800;
    color: #0f172a;
}

.sy-detail-panel p {
    margin: 0;
    color: var(--text-main);
}

.sy-detail-panel ul {
    margin: 0.9rem 0 0;
    padding-left: 1.15rem;
}

.sy-detail-panel li + li {
    margin-top: 0.38rem;
}

body:is(html[data-theme="dark"], html.dark-mode, body.dark-mode, .dark-mode) .sy-interactive-block {
    border-color: rgba(56, 189, 248, 0.2);
    background:
        radial-gradient(circle at top left, rgba(14, 165, 233, 0.16), transparent 42%),
        linear-gradient(145deg, rgba(15, 23, 42, 0.96), rgba(30, 41, 59, 0.94));
    box-shadow: 0 22px 42px rgba(2, 6, 23, 0.34);
}

body:is(html[data-theme="dark"], html.dark-mode, body.dark-mode, .dark-mode) .sy-choice {
    background: rgba(15, 23, 42, 0.78);
    border-color: rgba(56, 189, 248, 0.22);
}

body:is(html[data-theme="dark"], html.dark-mode, body.dark-mode, .dark-mode) .sy-choice.is-active {
    background: linear-gradient(135deg, rgba(8, 145, 178, 0.28), rgba(21, 128, 61, 0.16));
    border-color: rgba(34, 197, 94, 0.38);
}

body:is(html[data-theme="dark"], html.dark-mode, body.dark-mode, .dark-mode) .sy-choice-icon {
    color: #67e8f9;
    background: linear-gradient(135deg, rgba(14, 165, 233, 0.22), rgba(34, 197, 94, 0.2));
}

body:is(html[data-theme="dark"], html.dark-mode, body.dark-mode, .dark-mode) .sy-choice-body strong,
body:is(html[data-theme="dark"], html.dark-mode, body.dark-mode, .dark-mode) .sy-detail-panel h4,
body:is(html[data-theme="dark"], html.dark-mode, body.dark-mode, .dark-mode) .sy-detail-panel p,
body:is(html[data-theme="dark"], html.dark-mode, body.dark-mode, .dark-mode) .sy-detail-panel li {
    color: #e2e8f0;
}

body:is(html[data-theme="dark"], html.dark-mode, body.dark-mode, .dark-mode) .sy-choice-body span {
    color: #cbd5e1;
}

body:is(html[data-theme="dark"], html.dark-mode, body.dark-mode, .dark-mode) .sy-detail-panel {
    background: rgba(15, 23, 42, 0.74);
    border-color: rgba(56, 189, 248, 0.18);
}
CSS,
    'inline_script' => <<<'JS'
(function () {
    function initChoiceBlock(rootSelector, buttonAttr, detailAttr) {
        document.querySelectorAll(rootSelector).forEach((root) => {
            const buttons = Array.from(root.querySelectorAll('[' + buttonAttr + ']'));
            const panels = Array.from(root.querySelectorAll('[' + detailAttr + ']'));

            function activate(value) {
                buttons.forEach((button) => {
                    button.classList.toggle('is-active', button.getAttribute(buttonAttr) === value);
                });
                panels.forEach((panel) => {
                    panel.hidden = panel.getAttribute(detailAttr) !== value;
                });
            }

            buttons.forEach((button) => {
                button.addEventListener('click', function () {
                    activate(this.getAttribute(buttonAttr));
                });
            });

            const initial = buttons.find((button) => button.classList.contains('is-active')) || buttons[0];
            if (initial) {
                activate(initial.getAttribute(buttonAttr));
            }
        });
    }

    document.addEventListener('DOMContentLoaded', function () {
        initChoiceBlock('[data-sy-bucket-root]', 'data-sy-bucket', 'data-sy-bucket-detail');
        initChoiceBlock('[data-sy-risk-root]', 'data-sy-risk', 'data-sy-risk-detail');
        initChoiceBlock('[data-sy-driving-root]', 'data-sy-driving', 'data-sy-driving-detail');
    });
})();
JS,
    'slides' => $syncopeSlides,
    'summary' => [
        'core_points' => [
            'First decide whether the event was true syncope or another transient LOC syndrome',
            'History, standing vitals, and ECG are the core syncope workup',
            'Cardiac syncope carries the highest mortality and should drive admission or monitoring',
            'Disposition should be risk-based and explicitly documented',
        ],
        'pearl_points' => [
            'Exertional or supine syncope is a red flag',
            'Clear vasovagal stories are reassuring only when ECG and vitals are also reassuring',
            'Medication review is part of the diagnosis in orthostatic syncope',
            'Driving advice after syncope should be individualized and written down',
        ],
        'callout_html' => 'Use the five-question quiz to lock in definition, cardiac red flags, ECG-first workup, and low-risk discharge logic.',
    ],
    'quiz' => $quizData,
    'references' => [
        [
            'title' => 'Primary Guidelines',
            'icon' => 'fas fa-file-medical',
            'tone' => 'primary',
            'items' => [
                [
                    'text' => '2017 ACC/AHA/HRS Guideline for the Evaluation and Management of Patients With Syncope',
                    'url' => 'https://pubmed.ncbi.nlm.nih.gov/28286221/',
                ],
                [
                    'text' => 'ESC Guidelines for the diagnosis and management of syncope (2018)',
                    'url' => 'https://pubmed.ncbi.nlm.nih.gov/29562304/',
                ],
                [
                    'text' => 'ED risk stratification tools (e.g., Canadian Syncope Risk Score literature)',
                    'url' => 'https://pubmed.ncbi.nlm.nih.gov/27520384/',
                ]
            ],
        ],
    ],
    'completion_cards' => [
        [
            'icon' => 'fas fa-brain',
            'title' => 'Knowledge Acquired',
            'text' => 'You reinforced the major syncope pathways and the highest-risk red flags.',
        ],
        [
            'icon' => 'fas fa-user-md',
            'title' => 'Clinical Skills',
            'text' => 'You improved your ECG-first, standing-vitals-first ED evaluation and disposition logic.',
        ],
        [
            'icon' => 'fas fa-award',
            'title' => 'Operational Readiness',
            'text' => 'You now have a safer quick-reference framework for the common but high-stakes syncope presentation.',
        ],
    ],
    'completion_message' => 'You have successfully completed the Syncope course.',
];

require_once __DIR__ . '/../../includes/course_shell_renderer.php';
