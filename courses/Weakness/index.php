<?php
/** @note PHP 8.4+ runtime target (EduBasic modernization) */
$weaknessSlides = [
    [
        'nav_title' => 'Weakness Vs Fatigue',
        'title_html' => '<i class="fas fa-brain text-cyan-100"></i> Weakness Is A Pattern, Not A Diagnosis',
        'subtitle' => 'Start by separating true motor weakness from fatigue, pain, or poor effort',
        'heading_html' => '<i class="fas fa-filter"></i> Not every “I feel weak” complaint is motor failure',
        'content_html' => 'Emergency weakness evaluation starts by asking whether the patient truly cannot generate strength or whether the complaint is fatigue, dyspnea, pain-limited effort, dizziness, or malaise. Once true weakness is present, the ED job is to recognize the high-risk pattern quickly: focal stroke, cord lesion, Guillain-Barre syndrome, myasthenic crisis, metabolic paralysis, toxic causes, or another neuromuscular emergency.',
        'extra_html' => <<<'HTML'
<div class="grid-2 mt-6">
    <div class="card">
        <h3 style="font-weight: 700; margin-bottom: 0.75rem;">True Weakness</h3>
        <ul class="space-y-2">
            <li>Failure to generate force on exam</li>
            <li>Drift, proximal difficulty, foot drop, or clear motor deficit</li>
            <li>Objective pattern that can be localized</li>
        </ul>
    </div>
    <div class="card">
        <h3 style="font-weight: 700; margin-bottom: 0.75rem;">Common Mimics</h3>
        <ul class="space-y-2">
            <li>Fatigue, generalized malaise, pain-limited movement</li>
            <li>Dyspnea, presyncope, or severe deconditioning</li>
            <li>Functional symptoms or reduced participation</li>
        </ul>
    </div>
</div>
HTML,
        'flashcards' => [
            [
                'tone' => 'primary',
                'front_eyebrow' => 'Recall',
                'front_title' => 'Weakness Vs Fatigue',
                'front_body' => 'Why is treating “weak” as one disease dangerous?',
                'back_eyebrow' => 'Pearl',
                'back_title' => 'Remember',
                'back_body' => 'The weakness workup becomes much safer the moment we stop treating “weak” as a single disease.',
            ],
        ],
        'pearl' => 'The weakness workup becomes much safer the moment we stop treating “weak” as a single disease.',
    ],
    [
        'nav_title' => 'First 5 Minutes',
        'title_html' => '<i class="fas fa-stopwatch text-red-100"></i> The First 5 Minutes',
        'subtitle' => 'Airway, breathing, focal deficits, respiratory muscle risk, and glucose first',
        'heading_html' => '<i class="fas fa-triangle-exclamation"></i> Weakness can be a respiratory emergency before it is a diagnosis',
        'content_html' => 'Some weakness patients are neurologic emergencies from the first glance: acute focal deficits suggesting stroke, ascending areflexic weakness suggesting Guillain-Barre syndrome, bulbar weakness or fatigable ptosis suggesting myasthenic crisis, back pain with bilateral weakness suggesting spinal cord compression, or electrolyte and toxic syndromes creating arrhythmic risk. ABCs, bedside glucose, and the need for urgent imaging or airway support all come before an exhaustive differential.',
        'extra_html' => <<<'HTML'
<div class="wk-interactive-block mt-6" data-wk-danger-root>
    <div class="wk-choice-grid">
        <button type="button" class="wk-choice is-active" data-wk-danger="stroke">
            <span class="wk-choice-icon"><i class="fas fa-brain"></i></span>
            <span class="wk-choice-body">
                <strong>Stroke Pattern</strong>
                <span>Sudden focal weakness, speech change, gaze deviation, or hemisensory findings.</span>
            </span>
        </button>
        <button type="button" class="wk-choice" data-wk-danger="respiratory">
            <span class="wk-choice-icon"><i class="fas fa-lungs"></i></span>
            <span class="wk-choice-body">
                <strong>Respiratory Pattern</strong>
                <span>Bulbar symptoms, weak cough, shallow breathing, or progressive generalized weakness.</span>
            </span>
        </button>
        <button type="button" class="wk-choice" data-wk-danger="metabolic">
            <span class="wk-choice-icon"><i class="fas fa-bolt"></i></span>
            <span class="wk-choice-body">
                <strong>Metabolic Pattern</strong>
                <span>Electrolyte derangement, paralysis, arrhythmia risk, or ECG change.</span>
            </span>
        </button>
    </div>
    <div class="wk-detail-panel">
        <div class="wk-detail is-visible" data-wk-danger-detail="stroke">
            <h3><i class="fas fa-brain"></i> Stroke-first lane</h3>
            <p>When the weakness is sudden and focal, think stroke workflow immediately: glucose, NIHSS-style neurologic assessment, urgent brain imaging, and reperfusion timing.</p>
        </div>
        <div class="wk-detail" data-wk-danger-detail="respiratory" hidden>
            <h3><i class="fas fa-lungs"></i> Respiratory-risk lane</h3>
            <p>Weak cough, dysphagia, nasal speech, or shallow breathing can turn weakness into an airway or ICU problem before the limb exam looks dramatic. This is where GBS and myasthenic crisis get dangerous.</p>
        </div>
        <div class="wk-detail" data-wk-danger-detail="metabolic" hidden>
            <h3><i class="fas fa-bolt"></i> Metabolic or toxic lane</h3>
            <p>Potassium disorders, glucose emergencies, toxins, and endocrine collapse can cause weakness plus cardiac risk. ECG and chemistry can change the next hour more than a broad neurology panel.</p>
        </div>
    </div>
</div>
HTML,
        'flashcards' => [
            [
                'tone' => 'danger',
                'front_eyebrow' => 'First move',
                'front_title' => 'Bedside test you should not skip',
                'front_body' => 'What fast test belongs in the first minutes of acute weakness?',
                'back_eyebrow' => 'Answer',
                'back_title' => 'Point-of-care glucose',
                'back_body' => 'Hypoglycemia is reversible, common, and easy to miss if the team jumps straight to a complex neurologic differential.',
            ],
        ],
        'pearl' => 'A weakness patient can need oxygen, glucose, stroke imaging, or ICU-level respiratory monitoring before neurology finishes the consult note.',
    ],
    [
        'nav_title' => 'Pattern Recognition',
        'title_html' => '<i class="fas fa-sitemap text-blue-100"></i> Pattern Recognition And Localization',
        'subtitle' => 'The distribution of weakness usually points to the level of the problem',
        'heading_html' => '<i class="fas fa-map-location-dot"></i> Focal, symmetric, proximal, distal, UMN, or LMN changes the path',
        'content_html' => 'Pattern recognition is the backbone of weakness evaluation. Sudden unilateral weakness points toward stroke or another central lesion. Symmetric ascending weakness raises concern for Guillain-Barre syndrome. Proximal weakness suggests myopathy or endocrine disease. Fatigable ocular or bulbar weakness suggests myasthenia. Reflexes, sensory findings, cranial nerve involvement, and bowel or bladder symptoms help define the level.',
        'extra_html' => <<<'HTML'
<div class="grid-2 mt-6">
    <div class="card">
        <h3 style="font-weight: 700; margin-bottom: 0.75rem;">High-Yield Patterns</h3>
        <ul class="space-y-2">
            <li>Focal unilateral: stroke, hemorrhage, structural CNS lesion</li>
            <li>Ascending symmetric: Guillain-Barre syndrome</li>
            <li>Proximal more than distal: myopathy, endocrine, inflammatory muscle disease</li>
            <li>Fatigable ocular or bulbar: myasthenia gravis</li>
        </ul>
    </div>
    <div class="card">
        <h3 style="font-weight: 700; margin-bottom: 0.75rem;">Localization Clues</h3>
        <ul class="space-y-2">
            <li>Hyperreflexia or Babinski: central pathway</li>
            <li>Areflexia: peripheral neuropathy or motor neuron/peripheral pathway</li>
            <li>Sensory level or sphincter dysfunction: spinal cord</li>
            <li>Cranial nerve findings: brainstem, NMJ, or neuromuscular pattern</li>
        </ul>
    </div>
</div>
<div class="wk-interactive-block mt-6" data-wk-localization-root>
    <div class="wk-choice-grid wk-choice-grid--wide">
        <button type="button" class="wk-choice is-active" data-wk-localization="focal">
            <span class="wk-choice-icon"><i class="fas fa-crosshairs"></i></span>
            <span class="wk-choice-body">
                <strong>Focal Unilateral</strong>
                <span>Central lesion until proven otherwise.</span>
            </span>
        </button>
        <button type="button" class="wk-choice" data-wk-localization="ascending">
            <span class="wk-choice-icon"><i class="fas fa-arrow-up-wide-short"></i></span>
            <span class="wk-choice-body">
                <strong>Ascending Symmetric</strong>
                <span>Think Guillain-Barre syndrome.</span>
            </span>
        </button>
        <button type="button" class="wk-choice" data-wk-localization="proximal">
            <span class="wk-choice-icon"><i class="fas fa-person-walking"></i></span>
            <span class="wk-choice-body">
                <strong>Proximal</strong>
                <span>Myopathy or endocrine pattern.</span>
            </span>
        </button>
        <button type="button" class="wk-choice" data-wk-localization="fatigable">
            <span class="wk-choice-icon"><i class="fas fa-eye"></i></span>
            <span class="wk-choice-body">
                <strong>Fatigable Ocular/Bulbar</strong>
                <span>Think myasthenia or NMJ disease.</span>
            </span>
        </button>
        <button type="button" class="wk-choice" data-wk-localization="cord">
            <span class="wk-choice-icon"><i class="fas fa-grip-lines-vertical"></i></span>
            <span class="wk-choice-body">
                <strong>Sensory Level / Sphincter</strong>
                <span>Think spinal cord until proven otherwise.</span>
            </span>
        </button>
    </div>
    <div class="wk-detail-panel">
        <div class="wk-detail is-visible" data-wk-localization-detail="focal">
            <h3><i class="fas fa-crosshairs"></i> Focal unilateral weakness</h3>
            <p>Sudden facial, arm, or leg weakness with speech or gaze changes is a central emergency pattern. Do not let preserved consciousness falsely reassure you.</p>
        </div>
        <div class="wk-detail" data-wk-localization-detail="ascending" hidden>
            <h3><i class="fas fa-arrow-up-wide-short"></i> Ascending symmetric weakness</h3>
            <p>Progressive leg-to-arm weakness with reduced reflexes after a recent infection is the classic Guillain-Barre lane, and respiratory monitoring belongs early.</p>
        </div>
        <div class="wk-detail" data-wk-localization-detail="proximal" hidden>
            <h3><i class="fas fa-person-walking"></i> Proximal pattern</h3>
            <p>Trouble rising from a chair, climbing stairs, or lifting from the shoulders points toward muscle disease, endocrine causes, steroid myopathy, or inflammatory myopathy more than a focal CNS lesion.</p>
        </div>
        <div class="wk-detail" data-wk-localization-detail="fatigable" hidden>
            <h3><i class="fas fa-eye"></i> Fatigable ocular or bulbar pattern</h3>
            <p>Ptosis, diplopia, dysphagia, and voice fatigue should make you think myasthenia quickly, especially when strength fluctuates across the day or the exam worsens with repetition.</p>
        </div>
        <div class="wk-detail" data-wk-localization-detail="cord" hidden>
            <h3><i class="fas fa-grip-lines-vertical"></i> Sensory level or sphincter pattern</h3>
            <p>Back pain, bilateral weakness, a sensory level, or bladder symptoms raise spinal cord compression, myelitis, or another cord emergency until imaging says otherwise.</p>
        </div>
    </div>
</div>
HTML,
        'pearl' => 'Weakness distribution often tells you more in 30 seconds than a broad lab panel does in 3 hours.',
    ],
    [
        'nav_title' => 'History and Exam',
        'title_html' => '<i class="fas fa-clipboard-list text-emerald-100"></i> Focused History And Exam',
        'subtitle' => 'Onset, progression, cranial symptoms, reflexes, and gait are the high-yield pieces',
        'heading_html' => '<i class="fas fa-stethoscope"></i> The right questions can narrow the differential dramatically',
        'content_html' => 'The history should capture timing, progression, distribution, sensory symptoms, cranial complaints, bowel or bladder symptoms, infection history, medication and toxin exposures, and whether the patient can walk, swallow, or breathe normally. The exam should focus on objective strength, reflexes, cranial nerves, sensation, gait when safe, and whether respiratory effort is deteriorating.',
        'extra_html' => <<<'HTML'
<div class="grid-2 mt-6">
    <div class="card">
        <h3 style="font-weight: 700; margin-bottom: 0.75rem;">History Questions That Matter</h3>
        <ul class="space-y-2">
            <li>Minutes, hours, days, or weeks?</li>
            <li>Focal or generalized? Proximal or distal?</li>
            <li>Diplopia, dysphagia, ptosis, back pain, or urinary retention?</li>
            <li>Recent infection, vaccination, toxin, statin, steroid, or electrolyte loss?</li>
        </ul>
    </div>
    <div class="card">
        <h3 style="font-weight: 700; margin-bottom: 0.75rem;">Exam Priorities</h3>
        <ul class="space-y-2">
            <li>Objective strength grading and drift</li>
            <li>Reflexes and plantar responses</li>
            <li>Cranial nerves and bulbar function</li>
            <li>Sensation, coordination, and gait if safe</li>
        </ul>
    </div>
</div>
HTML,
        'flashcards' => [
            [
                'tone' => 'info',
                'front_eyebrow' => 'Recall',
                'front_title' => 'History and Exam',
                'front_body' => 'What must you ask in every progressive weakness patient?',
                'back_eyebrow' => 'Pearl',
                'back_title' => 'Remember',
                'back_body' => 'Ask about breathing and swallowing in every progressive weakness patient, not only after the diagnosis seems “neuromuscular.”',
            ],
        ],
        'pearl' => 'Ask about breathing and swallowing in every progressive weakness patient, not only after the diagnosis seems “neuromuscular.”',
    ],
    [
        'nav_title' => 'Dangerous Pathways',
        'title_html' => '<i class="fas fa-siren-on text-orange-100"></i> Dangerous Weakness Pathways',
        'subtitle' => 'Stroke, Guillain-Barre, myasthenic crisis, cord compression, and metabolic paralysis',
        'heading_html' => '<i class="fas fa-shield-halved"></i> These are the pathways that can kill or disable quickly',
        'content_html' => 'Several weakness syndromes require immediate escalation. Sudden focal weakness is stroke until proven otherwise. Ascending areflexic weakness suggests Guillain-Barre syndrome and can progress to respiratory failure. Fatigable bulbar weakness suggests myasthenic crisis. Back pain with bilateral weakness or a sensory level raises concern for cord compression. Severe hypo- or hyperkalemia can cause paralysis with cardiac instability.',
        'extra_html' => <<<'HTML'
<div class="grid-3 mt-6">
    <div class="card">
        <h3 style="font-weight: 700; margin-bottom: 0.75rem;">Central</h3>
        <p style="margin: 0;">Stroke, hemorrhage, spinal cord compression, or transverse myelitis.</p>
    </div>
    <div class="card">
        <h3 style="font-weight: 700; margin-bottom: 0.75rem;">Neuromuscular</h3>
        <p style="margin: 0;">Guillain-Barre syndrome, myasthenic crisis, botulism, or tick paralysis.</p>
    </div>
    <div class="card">
        <h3 style="font-weight: 700; margin-bottom: 0.75rem;">Metabolic / Toxic</h3>
        <p style="margin: 0;">Potassium disorders, rhabdomyolysis, thyroid disease, toxic medication effects, or severe endocrine disturbances.</p>
    </div>
</div>
HTML,
        'micro_check' => [
            'tone' => 'danger',
            'eyebrow' => 'Pattern check',
            'title' => 'Quick Guillain-Barre Signal',
            'prompt' => 'Which weakness story most strongly suggests Guillain-Barre syndrome?',
            'options' => [
                'A' => 'Sudden isolated facial droop and aphasia',
                'B' => 'Progressive symmetric ascending weakness with reduced reflexes after a recent infection',
                'C' => 'Chronic proximal weakness over months on statins only',
                'D' => 'Single-limb weakness after trauma',
            ],
            'answer' => 'B',
            'explanation' => 'Progressive symmetric ascending weakness with areflexia after a recent infection is the classic emergency pattern for Guillain-Barre syndrome.',
            'success_message' => 'Correct. That is the ascending-areflexic pattern we should catch early.',
            'failure_message' => 'Think of the symmetric ascending patient with reflex loss after a recent infectious trigger.',
        ],
        'flashcards' => [
            [
                'tone' => 'warning',
                'front_eyebrow' => 'Recall',
                'front_title' => 'Dangerous Pathways',
                'front_body' => 'When does weakness become immediately dangerous?',
                'back_eyebrow' => 'Pearl',
                'back_title' => 'Remember',
                'back_body' => 'Weakness becomes dangerous when the pattern is progressive, respiratory, bulbar, or central.',
            ],
        ],
        'pearl' => 'Weakness becomes dangerous when the pattern is progressive, respiratory, bulbar, or central.',
    ],
    [
        'nav_title' => 'Workup',
        'title_html' => '<i class="fas fa-vials text-violet-100"></i> Targeted Workup',
        'subtitle' => 'Glucose, electrolytes, ECG, CK, imaging, and respiratory measures based on the pattern',
        'heading_html' => '<i class="fas fa-magnifying-glass-chart"></i> Order tests to answer localization and danger questions',
        'content_html' => 'Weakness workup should be targeted to the suspected level. Glucose, electrolytes, renal function, CK, and ECG help identify metabolic and toxic causes quickly. Brain imaging is urgent in sudden focal deficits. MRI spine is often central in suspected cord compression. In neuromuscular weakness, respiratory monitoring such as forced vital capacity or negative inspiratory force can be more important than another serum test.',
        'extra_html' => <<<'HTML'
<div class="grid-2 mt-6">
    <div class="card">
        <h3 style="font-weight: 700; margin-bottom: 0.75rem;">Common Early Tests</h3>
        <ul class="space-y-2">
            <li>Point-of-care glucose and ECG</li>
            <li>Electrolytes including potassium, calcium, and magnesium when relevant</li>
            <li>CK when myopathy or rhabdomyolysis is possible</li>
            <li>Brain imaging for sudden focal syndromes</li>
        </ul>
    </div>
    <div class="card">
        <h3 style="font-weight: 700; margin-bottom: 0.75rem;">Pattern-Specific Tests</h3>
        <ul class="space-y-2">
            <li>MRI spine for cord symptoms or sensory level</li>
            <li>Respiratory muscle monitoring in GBS or myasthenic crisis concern</li>
            <li>Targeted thyroid, inflammatory, autoimmune, or toxicology testing when the pattern fits</li>
        </ul>
    </div>
</div>
HTML,
        'flashcards' => [
            [
                'tone' => 'warning',
                'front_eyebrow' => 'Monitoring pearl',
                'front_title' => 'What bedside trend matters in progressive neuromuscular weakness?',
                'front_body' => 'Think beyond limb strength.',
                'back_eyebrow' => 'Answer',
                'back_title' => 'Respiratory function',
                'back_body' => 'Declining respiratory muscle strength may force ICU escalation even before the limb exam looks catastrophic.',
            ],
        ],
        'pearl' => 'The right weakness test is the one that changes the next hour, not just the next clinic visit.',
    ],
    [
        'nav_title' => 'Respiratory and ICU Risk',
        'title_html' => '<i class="fas fa-lungs text-teal-100"></i> Respiratory Monitoring And ICU Risk',
        'subtitle' => 'GBS and myasthenia can fail in the chest before they fail in the limbs',
        'heading_html' => '<i class="fas fa-wind"></i> If breathing or swallowing is slipping, the room has to change',
        'content_html' => 'Weakness becomes an airway and ICU problem when bulbar symptoms, poor cough, secretion burden, shallow breathing, or rapidly progressive generalized weakness appear. In Guillain-Barre syndrome and myasthenic crisis, serial respiratory assessments matter because deterioration can be quick. The patient who still speaks in full sentences can still be approaching failure.',
        'extra_html' => <<<'HTML'
<div class="grid-2 mt-6">
    <div class="card" style="border-left: 4px solid var(--danger);">
        <h3 style="font-weight: 700; margin-bottom: 0.75rem;">Respiratory Red Flags</h3>
        <ul class="space-y-2">
            <li>Weak cough, secretion retention, or inability to count full sentences comfortably</li>
            <li>Bulbar weakness with dysphagia or nasal speech</li>
            <li>Rapid progression over hours to days</li>
            <li>Falling respiratory measurements or rising fatigue</li>
        </ul>
    </div>
    <div class="card" style="border-left: 4px solid var(--warning);">
        <h3 style="font-weight: 700; margin-bottom: 0.75rem;">Escalation Themes</h3>
        <ul class="space-y-2">
            <li>Early ICU involvement for progressive neuromuscular weakness</li>
            <li>Do not wait for overt respiratory arrest to call for airway help</li>
            <li>Bulbar weakness changes aspiration and disposition risk immediately</li>
        </ul>
    </div>
</div>
HTML,
        'micro_check' => [
            'tone' => 'warning',
            'eyebrow' => 'Disposition check',
            'title' => 'Quick ICU Trigger',
            'prompt' => 'Which weakness patient most clearly needs ICU-level escalation now?',
            'options' => [
                'A' => 'Stable chronic proximal weakness over months with normal breathing',
                'B' => 'Progressive generalized weakness with dysphagia, weak cough, and increasing work of breathing',
                'C' => 'Mild fatigue after poor sleep with normal objective strength',
                'D' => 'Resolved transient hand cramp',
            ],
            'answer' => 'B',
            'explanation' => 'Bulbar symptoms, weak cough, and progressive respiratory involvement signal a neuromuscular emergency that can deteriorate quickly.',
            'success_message' => 'Correct. This is an ICU problem, not a routine observation patient.',
            'failure_message' => 'Look for the patient whose breathing and bulbar function are starting to fail.',
        ],
        'flashcards' => [
            [
                'tone' => 'success',
                'front_eyebrow' => 'Recall',
                'front_title' => 'Respiratory and ICU Risk',
                'front_body' => 'What weakness pattern answers the ICU disposition for you?',
                'back_eyebrow' => 'Pearl',
                'back_title' => 'Remember',
                'back_body' => 'If the weakness is reaching the diaphragm or bulbar muscles, the disposition question is answered for you.',
            ],
        ],
        'pearl' => 'If the weakness is reaching the diaphragm or bulbar muscles, the disposition question is answered for you.',
    ],
    [
        'nav_title' => 'Disposition',
        'title_html' => '<i class="fas fa-door-open text-amber-100"></i> Disposition And Follow-Up',
        'subtitle' => 'Weakness discharge is safe only when the dangerous pathways are truly off the table',
        'heading_html' => '<i class="fas fa-clipboard-check"></i> Reassessment is part of the decision',
        'content_html' => 'Most serious weakness syndromes are not discharge diagnoses from the first ED pass. Admit or escalate patients with progressive weakness, abnormal reflex patterns, respiratory or bulbar involvement, cord features, sudden focal deficits, or major electrolyte/toxic abnormalities. Outpatient management belongs mainly to stable, clearly explained, nonprogressive patterns with safe follow-up and documented return precautions.',
        'extra_html' => <<<'HTML'
<div class="grid-2 mt-6">
    <div class="card" style="border-left: 4px solid var(--success);">
        <h3 style="font-weight: 700; margin-bottom: 0.75rem;">Safer Discharge Pattern</h3>
        <ul class="space-y-2">
            <li>No progression and no objective high-risk neurologic pattern</li>
            <li>Normal respiratory and bulbar function</li>
            <li>Benign explanation or reversible low-risk cause identified</li>
            <li>Reliable follow-up and strict return precautions</li>
        </ul>
    </div>
    <div class="card" style="border-left: 4px solid var(--danger);">
        <h3 style="font-weight: 700; margin-bottom: 0.75rem;">Admit / Escalate</h3>
        <ul class="space-y-2">
            <li>Progressive or severe weakness</li>
            <li>Stroke, cord, GBS, myasthenic crisis, or metabolic paralysis concern</li>
            <li>Respiratory compromise or dysphagia</li>
            <li>Diagnostic uncertainty in a high-risk pattern</li>
        </ul>
    </div>
</div>
HTML,
        'flashcards' => [
            [
                'tone' => 'primary',
                'front_eyebrow' => 'Recall',
                'front_title' => 'Disposition',
                'front_body' => 'What must you be able to explain before discharge?',
                'back_eyebrow' => 'Pearl',
                'back_title' => 'Remember',
                'back_body' => 'The safest weakness discharge is the one where we can explain both the cause and why the dangerous alternatives are unlikely.',
            ],
        ],
        'pearl' => 'The safest weakness discharge is the one where we can explain both the cause and why the dangerous alternatives are unlikely.',
    ],
];

$quizData = [
    [
        'q' => 'What is the most critical first step when evaluating acute weakness in the ED?',
        'opts' => [
            'A' => 'Immediately order a vitamin panel',
            'B' => 'Stabilize ABCs and check for reversible or life-threatening causes such as hypoglycemia, stroke, or respiratory compromise',
            'C' => 'Assume the patient is fatigued until proven otherwise',
            'D' => 'Schedule outpatient EMG',
        ],
        'ans' => 'B',
        'exp' => 'Acute weakness can reflect stroke, respiratory failure, or a reversible metabolic emergency. The first ED step is stabilization and exclusion of immediate threats.',
    ],
    [
        'q' => 'Which pattern most strongly suggests Guillain-Barre syndrome?',
        'opts' => [
            'A' => 'Sudden isolated aphasia',
            'B' => 'Progressive symmetric ascending weakness with reduced reflexes',
            'C' => 'Chronic unilateral shoulder pain only',
            'D' => 'Stable fatigue without objective weakness',
        ],
        'ans' => 'B',
        'exp' => 'Progressive symmetric ascending weakness with areflexia is a classic emergency pattern for Guillain-Barre syndrome.',
    ],
    [
        'q' => 'Which associated feature should push a weakness patient toward spinal cord compression rather than a peripheral-only cause?',
        'opts' => [
            'A' => 'Back pain with bilateral weakness and bowel or bladder symptoms',
            'B' => 'Mild fatigue after exercise',
            'C' => 'Single muscle cramp',
            'D' => 'Stable chronic proximal weakness only',
        ],
        'ans' => 'A',
        'exp' => 'Back pain, bilateral weakness, sensory level, and bowel or bladder dysfunction are major spinal cord red flags.',
    ],
    [
        'q' => 'What bedside priority becomes crucial in progressive neuromuscular weakness such as GBS or myasthenic crisis?',
        'opts' => [
            'A' => 'Only tracking the pain score',
            'B' => 'Serial respiratory function and bulbar monitoring',
            'C' => 'Waiting until respiratory arrest to escalate',
            'D' => 'Avoiding all reassessment',
        ],
        'ans' => 'B',
        'exp' => 'Respiratory decline can outpace dramatic limb findings, so serial respiratory and bulbar assessment is essential.',
    ],
    [
        'q' => 'Which weakness patient is the safest discharge candidate from the ED?',
        'opts' => [
            'A' => 'A patient with progressive dysphagia and weak cough',
            'B' => 'A patient with sudden unilateral arm and face weakness',
            'C' => 'A patient with stable, nonprogressive symptoms, reassuring exam, no respiratory or bulbar involvement, and reliable follow-up',
            'D' => 'A patient with bilateral leg weakness and urinary retention',
        ],
        'ans' => 'C',
        'exp' => 'Discharge is safest only when the pattern is stable, low risk, explained, and supported by reliable follow-up and return precautions.',
    ],
];

$courseConfig = [
    'title' => 'Weakness Evaluation',
    'subtitle' => 'Pattern Recognition, Dangerous Neuromuscular Syndromes, and Safe ED Disposition',
    'author' => 'AAliMD',
    'year' => '2026',
    'theme' => 'theme-weakness.css',
    'estimated_minutes' => 24,
    'hero' => [
        'icon' => 'fas fa-brain',
        'section_icon' => 'fas fa-user-md',
        'headline' => 'A practical emergency framework for one of the broadest and most dangerous neurologic complaints',
        'body_html' => 'This course focuses on emergency weakness evaluation: distinguishing true weakness from fatigue, recognizing dangerous patterns, localizing the lesion, performing a targeted history and exam, ordering the right first tests, identifying respiratory and bulbar risk, and choosing safe disposition. The goal is rapid bedside sorting, not turning the ED into a neuromuscular lecture hall.',
        'stats' => [
            ['icon' => 'fas fa-book-open', 'title' => count($weaknessSlides) . ' Learning Slides', 'text' => 'From first-5-minute danger signs to disposition'],
            ['icon' => 'fas fa-triangle-exclamation', 'title' => 'Red-Flag First', 'text' => 'Stroke, cord, GBS, myasthenia, and metabolic paralysis patterns'],
            ['icon' => 'fas fa-clipboard-check', 'title' => count($quizData) . ' Quiz Questions', 'text' => 'Rapid retention check before completion'],
        ],
        'callout_icon' => 'fas fa-lungs',
        'callout_title' => 'Core ED Theme',
        'callout_tone' => 'danger',
        'callout_body_html' => 'Weakness care becomes safer when we ask these questions early: is this true weakness, where is it localizing, is breathing or swallowing at risk, and which dangerous pathway fits best right now?',
    ],
    'objectives' => [
        [
            'title' => 'Knowledge Goals',
            'icon' => 'fas fa-lightbulb',
            'tone' => 'warning',
            'items' => [
                'Differentiate true weakness from fatigue and other common mimics',
                'Use weakness pattern and localization clues to narrow the emergency differential quickly',
                'Recognize which pathways signal stroke, cord compression, GBS, myasthenic crisis, or metabolic paralysis',
            ],
        ],
        [
            'title' => 'Clinical Skills',
            'icon' => 'fas fa-hand-holding-medical',
            'tone' => 'success',
            'items' => [
                'Perform a targeted weakness history and exam that drives immediate ED decisions',
                'Choose early labs, ECG, neuroimaging, spine imaging, and respiratory monitoring based on the pattern',
                'Escalate ICU- and consult-level weakness patients before respiratory or bulbar failure becomes obvious',
            ],
        ],
    ],
    'inline_style' => <<<'CSS'
.wk-interactive-block {
    display: grid;
    gap: 1rem;
}

.wk-choice-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(185px, 1fr));
    gap: 0.85rem;
}

.wk-choice-grid--wide {
    grid-template-columns: repeat(auto-fit, minmax(190px, 1fr));
}

.wk-choice {
    appearance: none;
    border: 1px solid rgba(37, 99, 235, 0.16);
    background: linear-gradient(145deg, rgba(243, 249, 255, 0.98), rgba(229, 240, 255, 0.95));
    border-radius: 22px;
    padding: 1rem 1.05rem;
    display: flex;
    gap: 0.9rem;
    align-items: flex-start;
    text-align: left;
    cursor: pointer;
    box-shadow: 0 14px 30px rgba(27, 60, 112, 0.08);
    transition: transform 0.2s ease, box-shadow 0.2s ease, border-color 0.2s ease, background 0.2s ease;
}

.wk-choice:hover,
.wk-choice:focus-visible {
    transform: translateY(-2px);
    border-color: rgba(37, 99, 235, 0.38);
    box-shadow: 0 18px 36px rgba(27, 60, 112, 0.14);
    outline: none;
}

.wk-choice.is-active {
    border-color: rgba(37, 99, 235, 0.4);
    background:
        linear-gradient(145deg, rgba(37, 99, 235, 0.1), rgba(14, 165, 233, 0.08)),
        linear-gradient(145deg, rgba(243, 249, 255, 0.98), rgba(229, 240, 255, 0.95));
}

.wk-choice-icon {
    width: 2.6rem;
    height: 2.6rem;
    flex-shrink: 0;
    border-radius: 16px;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    color: #fff;
    background: linear-gradient(135deg, #2563eb, #06b6d4);
    box-shadow: 0 12px 24px rgba(24, 77, 148, 0.22);
}

.wk-choice-body {
    display: grid;
    gap: 0.25rem;
}

.wk-choice-body strong {
    font-size: 1rem;
    color: #12284d;
}

.wk-choice-body span {
    color: #49617f;
    line-height: 1.45;
    font-size: 0.93rem;
}

.wk-detail-panel {
    border-radius: 26px;
    padding: 1.15rem 1.3rem;
    background: linear-gradient(160deg, rgba(11, 38, 84, 0.98), rgba(8, 92, 119, 0.96));
    color: #edf8ff;
    box-shadow: 0 22px 45px rgba(10, 34, 76, 0.24);
}

.wk-detail {
    display: none;
}

.wk-detail.is-visible {
    display: block;
}

.wk-detail h3 {
    display: flex;
    align-items: center;
    gap: 0.55rem;
    margin: 0 0 0.85rem;
    font-size: 1.05rem;
    font-weight: 700;
    color: #fff;
}

.wk-detail p,
.wk-detail li {
    color: rgba(237, 248, 255, 0.95);
}

body:is(html[data-theme="dark"], html.dark-mode, body.dark-mode, .dark-mode) .wk-choice {
    border-color: rgba(125, 211, 252, 0.16);
    background: linear-gradient(145deg, rgba(13, 26, 50, 0.98), rgba(12, 43, 59, 0.96));
    box-shadow: 0 18px 36px rgba(0, 0, 0, 0.28);
}

body:is(html[data-theme="dark"], html.dark-mode, body.dark-mode, .dark-mode) .wk-choice.is-active {
    background:
        linear-gradient(145deg, rgba(37, 99, 235, 0.18), rgba(6, 182, 212, 0.14)),
        linear-gradient(145deg, rgba(13, 26, 50, 0.98), rgba(12, 43, 59, 0.96));
    border-color: rgba(125, 211, 252, 0.34);
}

body:is(html[data-theme="dark"], html.dark-mode, body.dark-mode, .dark-mode) .wk-choice-body strong,
body:is(html[data-theme="dark"], html.dark-mode, body.dark-mode, .dark-mode) .wk-choice-body span {
    color: #ecfeff;
}

body:is(html[data-theme="dark"], html.dark-mode, body.dark-mode, .dark-mode) .wk-detail-panel {
    background: linear-gradient(160deg, rgba(7, 20, 42, 0.98), rgba(7, 52, 71, 0.97));
}
CSS,
    'slides' => $weaknessSlides,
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

    const initWeaknessInteractions = () => {
        initChoiceBlock('[data-wk-danger-root]', 'data-wk-danger', 'data-wk-danger-detail');
        initChoiceBlock('[data-wk-localization-root]', 'data-wk-localization', 'data-wk-localization-detail');
    };

    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', initWeaknessInteractions, { once: true });
    } else {
        initWeaknessInteractions();
    }
})();
JS,
    'summary' => [
        'core_points' => [
            'The first weakness split is true motor weakness versus fatigue or another mimic',
            'Pattern recognition and localization are the fastest ways to narrow the emergency differential',
            'Progressive, respiratory, bulbar, central, or cord-pattern weakness should not be handled casually',
            'Disposition should reflect danger, progression, and whether a safe explanation truly exists',
        ],
        'pearl_points' => [
            'Check glucose early in acute weakness',
            'GBS and myasthenic crisis are respiratory diseases as much as strength diseases',
            'Back pain plus bilateral weakness or sphincter symptoms should trigger cord thinking',
            'A safe weakness discharge requires more than a normal CBC',
        ],
        'callout_html' => 'Use the five-question quiz to lock in ABC-first logic, GBS pattern recognition, cord red flags, respiratory monitoring, and safer weakness disposition.',
    ],
    'quiz' => $quizData,
    'references' => [
        [
            'title' => 'Acute Central Weakness',
            'icon' => 'fas fa-brain',
            'tone' => 'primary',
            'items' => [
                [
                    'text' => 'AHA/ASA Early Management of Acute Ischemic Stroke Guideline',
                    'url' => 'https://www.ahajournals.org/doi/10.1161/STR.0000000000000211',
                ],
            ],
        ],
        [
            'title' => 'Acute Neuromuscular Weakness',
            'icon' => 'fas fa-bolt',
            'tone' => 'warning',
            'items' => [
                [
                    'text' => 'EAN/PNS Guideline on Diagnosis and Treatment of Guillain-Barre Syndrome',
                    'url' => 'https://pubmed.ncbi.nlm.nih.gov/37814552/',
                ],
                [
                    'text' => 'International Consensus Guidance for Management of Myasthenia Gravis: 2020 Update',
                    'url' => 'https://pmc.ncbi.nlm.nih.gov/articles/PMC7884987/',
                ],
            ],
        ],
    ],
    'completion_cards' => [
        [
            'icon' => 'fas fa-brain',
            'title' => 'Knowledge Acquired',
            'text' => 'You reinforced the high-risk weakness patterns and the fastest bedside localization framework.',
        ],
        [
            'icon' => 'fas fa-user-md',
            'title' => 'Clinical Skills',
            'text' => 'You improved your ability to sort stroke, cord, neuromuscular, and metabolic weakness safely in the ED.',
        ],
        [
            'icon' => 'fas fa-award',
            'title' => 'Operational Readiness',
            'text' => 'You now have a stronger quick-reference framework for weakness patients who can deteriorate neurologically or respiratorily.',
        ],
    ],
    'completion_message' => 'You have successfully completed the Weakness Evaluation course.',
];

require_once __DIR__ . '/../../includes/course_shell_renderer.php';
