<?php
/** @note PHP 8.4+ runtime target (EduBasic modernization) */
$depressedConsciousnessSlides = [
    [
        'nav_title' => 'First Minute',
        'title_html' => '<i class="fas fa-heart-pulse text-rose-100"></i> Depressed Consciousness Is an Airway, Breathing, Circulation, and Brain Emergency',
        'subtitle' => 'The unresponsive patient needs a first-minute resuscitation sequence before a refined diagnosis.',
        'heading_html' => '<i class="fas fa-bolt"></i> Start with the reversible killers and the physiology you can fix now',
        'content_html' => 'Depressed consciousness or coma should immediately trigger airway protection, oxygenation, ventilation assessment, glucose, temperature, hemodynamic review, and a focused neurologic look for trauma or herniation signs. The safest frame is to treat unconsciousness as time-critical until the physiology and the cause are both clearer.',
        'extra_html' => <<<'HTML'
<div class="dcx-interactive-block mt-6" data-dcx-first-root>
    <div class="dcx-choice-grid">
        <button type="button" class="dcx-choice is-active" data-dcx-first="airway">
            <span class="dcx-choice-icon"><i class="fas fa-lungs"></i></span>
            <span class="dcx-choice-body">
                <strong>Airway / Breathing</strong>
                <span>Rescue first, not after the scan.</span>
            </span>
        </button>
        <button type="button" class="dcx-choice" data-dcx-first="glucose">
            <span class="dcx-choice-icon"><i class="fas fa-droplet"></i></span>
            <span class="dcx-choice-body">
                <strong>Glucose</strong>
                <span>Fast, fixable, too dangerous to miss.</span>
            </span>
        </button>
        <button type="button" class="dcx-choice" data-dcx-first="naloxone">
            <span class="dcx-choice-icon"><i class="fas fa-syringe"></i></span>
            <span class="dcx-choice-body">
                <strong>Naloxone</strong>
                <span>Use early when opioid physiology fits.</span>
            </span>
        </button>
        <button type="button" class="dcx-choice" data-dcx-first="brain">
            <span class="dcx-choice-icon"><i class="fas fa-brain"></i></span>
            <span class="dcx-choice-body">
                <strong>Brain Danger</strong>
                <span>Look for herniation, trauma, focal collapse.</span>
            </span>
        </button>
    </div>
    <div class="dcx-detail-panel">
        <div data-dcx-first-detail="airway">
            <h4>Protect breathing first</h4>
            <p>The unresponsive patient can lose the airway, aspirate, or hypoventilate before the diagnostic plan is even organized.</p>
            <ul>
                <li>Start with oxygenation, ventilation, suction readiness, and airway positioning.</li>
                <li>Do not let the neurologic workup outrun the physiology.</li>
                <li>A poor respiratory pattern can be the headline problem.</li>
            </ul>
        </div>
        <div data-dcx-first-detail="glucose" hidden>
            <h4>Glucose belongs in the first minute</h4>
            <p>Hypoglycemia is common, dangerous, and reverses quickly when the team checks it early instead of assuming intoxication or stroke first.</p>
            <ul>
                <li>Finger-stick glucose should be routine in coma care.</li>
                <li>Treat immediately when low; do not wait for broader labs.</li>
                <li>A corrected glucose does not end the search if the patient stays unresponsive.</li>
            </ul>
        </div>
        <div data-dcx-first-detail="naloxone" hidden>
            <h4>Naloxone is a first-minute tool, not a full diagnosis</h4>
            <p>When pinpoint pupils and respiratory depression fit opioid toxicity, naloxone plus ventilation support belongs early while the broader differential stays active.</p>
            <ul>
                <li>Use it because the risk of missing opioid physiology is high.</li>
                <li>Stay with the patient after response; mixed intoxication remains possible.</li>
                <li>Response does not erase trauma, seizure, or CNS infection risk.</li>
            </ul>
        </div>
        <div data-dcx-first-detail="brain" hidden>
            <h4>Look for immediate brain-danger clues</h4>
            <p>Pupil asymmetry, lateralizing deficits, posturing, trauma, or Cushing physiology can push the case toward emergent imaging and neurocritical escalation.</p>
            <ul>
                <li>Do a short focused neuro-threat scan early.</li>
                <li>Herniation clues change urgency fast.</li>
                <li>The structural catastrophe branch should stay visible from minute one.</li>
            </ul>
        </div>
    </div>
</div>
<div class="grid-3 mt-6">
    <div class="icon-card">
        <i class="fas fa-lungs"></i>
        <h3>Protect Breathing</h3>
        <p>Airway obstruction, aspiration risk, and inadequate ventilation can kill before the CT is even ordered.</p>
    </div>
    <div class="icon-card">
        <i class="fas fa-droplet"></i>
        <h3>Check Glucose</h3>
        <p>Hypoglycemia is common, dangerous, and fixable within minutes.</p>
    </div>
    <div class="icon-card">
        <i class="fas fa-brain"></i>
        <h3>Look for Brain Danger</h3>
        <p>Pupil asymmetry, trauma, seizure, and posturing should keep intracranial catastrophe visible.</p>
    </div>
</div>
HTML,
        'flashcards' => [
            [
                'tone' => 'danger',
                'front_eyebrow' => 'Opening move',
                'front_title' => 'What is the safest first frame for an unresponsive patient?',
                'front_body' => 'Think resuscitation before diagnosis.',
                'back_eyebrow' => 'Answer',
                'back_title' => 'Airway, breathing, circulation, glucose, and focused neurologic threat scan',
                'back_body' => 'The initial response is physiologic stabilization plus a rapid search for immediately reversible or catastrophic causes.',
            ],
        ],
        'pearl' => 'The first minute in coma care is about rescue, not elegance.',
    ],
    [
        'nav_title' => 'Reversible Killers',
        'title_html' => '<i class="fas fa-syringe text-cyan-100"></i> Oxygen, Glucose, and Naloxone Belong Early Because Missing Them Is High Cost and Low Value',
        'subtitle' => 'Reversible causes should be treated in parallel with the rest of the evaluation.',
        'heading_html' => '<i class="fas fa-hand-holding-medical"></i> Some causes of coma should be treated before the chart is even complete',
        'content_html' => 'Bedside glucose should be checked immediately, oxygenation corrected, and naloxone considered when opioid toxicity is plausible or the patient has respiratory depression. CDC guidance emphasizes that naloxone is safe, fast, and can reverse opioid overdose quickly, but the clinician still needs to remain with the patient and keep the broader differential open.',
        'extra_html' => <<<'HTML'
<div class="grid-2 mt-6">
    <div class="card">
        <h3 style="font-weight: 700; margin-bottom: 0.75rem;">Treat now if present</h3>
        <ul class="space-y-2">
            <li>Hypoglycemia</li>
            <li>Hypoxia or inadequate ventilation</li>
            <li>Opioid overdose with respiratory depression</li>
            <li>Severe hyperthermia or hypothermia</li>
        </ul>
    </div>
    <div class="card">
        <h3 style="font-weight: 700; margin-bottom: 0.75rem;">Do not let naloxone fool you</h3>
        <ul class="space-y-2">
            <li>More than one dose may be needed with fentanyl exposure</li>
            <li>Respiratory monitoring must continue after response</li>
            <li>Arousal after naloxone does not erase mixed intoxication or other pathology</li>
        </ul>
    </div>
</div>
HTML,
        'micro_check' => [
            'tone' => 'danger',
            'eyebrow' => 'Reversible killer',
            'title' => 'Quick First Intervention',
            'prompt' => 'A deeply somnolent patient has shallow respirations, pinpoint pupils, and no clear trauma history. What belongs early in the first-minute plan?',
            'options' => [
                'A' => 'Wait for CT before giving anything',
                'B' => 'Naloxone while supporting ventilation and continuing the broader workup',
                'C' => 'Skip glucose because pupils are small',
                'D' => 'Assume the problem is psychiatric',
            ],
            'answer' => 'B',
            'explanation' => 'When opioid toxicity is plausible, naloxone and ventilation support belong early while the rest of the differential remains active.',
            'success_message' => 'Correct. Treat the reversible threat while keeping the rest of the workup moving.',
            'failure_message' => 'This is an early naloxone-and-ventilation scenario, not a wait-for-imaging scenario.',
        ],
        'flashcards' => [
            [
                'tone' => 'primary',
                'front_eyebrow' => 'Recall',
                'front_title' => 'Reversible Killers',
                'front_body' => 'Where does naloxone fit in the first-minute plan?',
                'back_eyebrow' => 'Pearl',
                'back_title' => 'Remember',
                'back_body' => 'Naloxone is most powerful when it is part of an organized first-minute plan, not a substitute for one.',
            ],
        ],
        'pearl' => 'Naloxone is most powerful when it is part of an organized first-minute plan, not a substitute for one.',
    ],
    [
        'nav_title' => 'Localization',
        'title_html' => '<i class="fas fa-location-dot text-indigo-100"></i> Pupils, Gaze, Breathing Pattern, and Motor Response Still Help Localize the Catastrophe',
        'subtitle' => 'The neurologic exam in coma is brief but high yield.',
        'heading_html' => '<i class="fas fa-eye"></i> Localizing clues can separate diffuse toxic-metabolic states from focal structural disasters',
        'content_html' => 'Unequal pupils, gaze deviation, lateralizing motor deficits, abnormal posturing, or Cushing physiology should keep intracranial bleed, mass effect, stroke, or herniation near the top of the differential. A relatively symmetric exam with severe physiologic derangement can fit toxic-metabolic causes more often, but no single sign should be trusted in isolation.',
        'extra_html' => <<<'HTML'
<div class="dcx-interactive-block mt-6" data-dcx-localize-root>
    <div class="dcx-choice-grid">
        <button type="button" class="dcx-choice is-active" data-dcx-localize="structural">
            <span class="dcx-choice-icon"><i class="fas fa-location-dot"></i></span>
            <span class="dcx-choice-body">
                <strong>Structural</strong>
                <span>Focal signs, anisocoria, trauma, posturing.</span>
            </span>
        </button>
        <button type="button" class="dcx-choice" data-dcx-localize="metabolic">
            <span class="dcx-choice-icon"><i class="fas fa-flask"></i></span>
            <span class="dcx-choice-body">
                <strong>Toxic-Metabolic</strong>
                <span>Symmetric depression and systemic clues.</span>
            </span>
        </button>
        <button type="button" class="dcx-choice" data-dcx-localize="herniation">
            <span class="dcx-choice-icon"><i class="fas fa-triangle-exclamation"></i></span>
            <span class="dcx-choice-body">
                <strong>Herniation</strong>
                <span>Pupil change plus decline should scare the room.</span>
            </span>
        </button>
        <button type="button" class="dcx-choice" data-dcx-localize="brainstem">
            <span class="dcx-choice-icon"><i class="fas fa-eye"></i></span>
            <span class="dcx-choice-body">
                <strong>Brainstem</strong>
                <span>Gaze, pupils, breathing pattern, reflexes.</span>
            </span>
        </button>
    </div>
    <div class="dcx-detail-panel">
        <div data-dcx-localize-detail="structural">
            <h4>Structural emergency pattern</h4>
            <p>Anisocoria, gaze deviation, lateralized weakness, trauma, anticoagulation, or posturing should keep intracranial bleed, mass effect, or stroke near the top immediately.</p>
            <ul>
                <li>These are the patients who earn fast imaging and consultant escalation.</li>
                <li>Do not overlabel them “toxic-metabolic” because they are unresponsive.</li>
                <li>Trend matters if the neurologic picture is changing over minutes.</li>
            </ul>
        </div>
        <div data-dcx-localize-detail="metabolic" hidden>
            <h4>Toxic-metabolic pattern</h4>
            <p>Diffuse depression with more symmetric findings, medication exposure, organ failure, or infection often points toward a toxic-metabolic pathway.</p>
            <ul>
                <li>Symmetry is a clue, not a guarantee.</li>
                <li>Keep hypoglycemia, hypoxia, electrolyte collapse, and intoxication visible.</li>
                <li>Persistent coma after correction means the diagnosis is still incomplete.</li>
            </ul>
        </div>
        <div data-dcx-localize-detail="herniation" hidden>
            <h4>Herniation pattern</h4>
            <p>Worsening consciousness plus pupil change, posturing, bradycardia, or hypertensive response should make the room move like this is an intracranial pressure emergency.</p>
            <ul>
                <li>Support airway and perfusion while escalating urgently.</li>
                <li>Keep bedside ICP-thinking active while imaging is being arranged.</li>
                <li>This is not a watch-and-wait branch.</li>
            </ul>
        </div>
        <div data-dcx-localize-detail="brainstem" hidden>
            <h4>Brainstem clues matter</h4>
            <p>Pupils, gaze, breathing pattern, and brainstem reflexes can help localize catastrophe even before the scanner confirms it.</p>
            <ul>
                <li>Abnormal respirations are localization clues as well as airway clues.</li>
                <li>Use the exam to strengthen the urgency of imaging and monitoring.</li>
                <li>A focused exam can change the whole trajectory fast.</li>
            </ul>
        </div>
    </div>
</div>
<div class="grid-3 mt-6">
    <div class="card">
        <h3 style="font-weight: 700; margin-bottom: 0.75rem;">Think structural</h3>
        <p style="margin: 0;">Anisocoria, gaze deviation, hemiparesis, posturing, head trauma, anticoagulation.</p>
    </div>
    <div class="card">
        <h3 style="font-weight: 700; margin-bottom: 0.75rem;">Think toxic-metabolic</h3>
        <p style="margin: 0;">Symmetric findings, diffuse depression, medication exposures, organ failure, or severe infection.</p>
    </div>
    <div class="card">
        <h3 style="font-weight: 700; margin-bottom: 0.75rem;">Think herniation</h3>
        <p style="margin: 0;">Worsening consciousness plus pupil change, posturing, bradycardia, or hypertensive response.</p>
    </div>
</div>
HTML,
        'pearl' => 'A quick neurologic localization exam can change the urgency of imaging, airway protection, and consultant involvement within minutes.',
    ],
    [
        'nav_title' => 'Tox and Metabolic',
        'title_html' => '<i class="fas fa-flask text-amber-100"></i> Toxic, Metabolic, and Temperature Causes Stay Common Even in Very Sick-Looking Patients',
        'subtitle' => 'Do not let dramatic unresponsiveness push the differential too early into only stroke and bleed.',
        'heading_html' => '<i class="fas fa-vials"></i> Organ failure, toxins, and temperature extremes can all produce profound coma',
        'content_html' => 'Hypoglycemia, sodium disorders, hepatic failure, uremia, carbon dioxide retention, severe sepsis, alcohol or sedative intoxication, withdrawal states, carbon monoxide, hypothermia, and hyperthermia can all cause depressed consciousness. The history, exam, and initial labs should stay broad enough to catch mixed causes instead of forcing a single favorite explanation too early.',
        'extra_html' => <<<'HTML'
<div class="card mt-6" style="border-left: 4px solid var(--warning);">
    <h3 style="font-weight: 700; margin-bottom: 1rem;"><i class="fas fa-list-check"></i> High-yield early tests</h3>
    <ul class="space-y-2">
        <li>Glucose, electrolytes, renal function, liver injury markers when relevant</li>
        <li>Blood gas when ventilation failure or acid-base disturbance is likely</li>
        <li>Medication, toxin, alcohol, and exposure history from family or EMS</li>
        <li>Temperature and ECG when tox or metabolic causes are plausible</li>
    </ul>
</div>
HTML,
        'flashcards' => [
            [
                'tone' => 'info',
                'front_eyebrow' => 'Recall',
                'front_title' => 'Tox and Metabolic',
                'front_body' => 'Can profound coma still be a reversible metabolic problem?',
                'back_eyebrow' => 'Pearl',
                'back_title' => 'Remember',
                'back_body' => 'Profound coma can still be a reversible metabolic problem if the team looks for it early enough.',
            ],
        ],
        'pearl' => 'Profound coma can still be a reversible metabolic problem if the team looks for it early enough.',
    ],
    [
        'nav_title' => 'Imaging and Labs',
        'title_html' => '<i class="fas fa-x-ray text-sky-100"></i> Imaging and Labs Should Move in Parallel With Stabilization, Not After Everything Else Is Quiet',
        'subtitle' => 'The 2024 ACR criteria support CT head first when intracranial pathology is suspected, while more selective imaging is reasonable in clearly toxic-metabolic cases.',
        'heading_html' => '<i class="fas fa-camera-retro"></i> The right first study depends on whether the story is focal, traumatic, or diffuse',
        'content_html' => 'For depressed consciousness with suspected intracranial pathology or focal neurologic deficit, the 2024 ACR criteria support CT head without contrast as the usually appropriate initial study. In toxic-metabolic presentations without focal findings, immediate head imaging may be only selectively helpful, but it rises quickly in value when the patient is not improving after initial correction or when trauma, anticoagulation, seizure, or persistent abnormal exam findings remain.',
        'extra_html' => <<<'HTML'
<div class="grid-2 mt-6">
    <div class="card">
        <h3 style="font-weight: 700; margin-bottom: 0.75rem;">CT rises in value with</h3>
        <ul class="space-y-2">
            <li>Focal deficit or asymmetry</li>
            <li>Trauma or anticoagulation</li>
            <li>Seizure, severe headache, or suspected hemorrhage</li>
            <li>Persistent coma despite initial correction of likely medical triggers</li>
        </ul>
    </div>
    <div class="card">
        <h3 style="font-weight: 700; margin-bottom: 0.75rem;">Do in parallel</h3>
        <ul class="space-y-2">
            <li>Airway and ventilation stabilization</li>
            <li>Point-of-care glucose and lab acquisition</li>
            <li>ECG and exposure review</li>
            <li>Temperature and infection screening when indicated</li>
        </ul>
    </div>
</div>
HTML,
        'flashcards' => [
            [
                'tone' => 'warning',
                'front_eyebrow' => 'Recall',
                'front_title' => 'Imaging and Labs',
                'front_body' => 'What is the difference between the right scan and a reflex scan?',
                'back_eyebrow' => 'Pearl',
                'back_title' => 'Remember',
                'back_body' => 'The right scan is powerful. The reflex scan in every unresponsive patient is not the same thing.',
            ],
        ],
        'pearl' => 'The right scan is powerful. The reflex scan in every unresponsive patient is not the same thing.',
    ],
    [
        'nav_title' => 'EEG and Seizure',
        'title_html' => '<i class="fas fa-wave-square text-violet-100"></i> Persistent Coma Can Still Be Seizure Until EEG or Recovery Proves Otherwise',
        'subtitle' => 'A calm bed does not guarantee a calm cortex.',
        'heading_html' => '<i class="fas fa-brain"></i> Nonconvulsive status belongs on the list whenever recovery is wrong',
        'content_html' => 'When a patient remains unresponsive after a witnessed convulsion, has unexplained fluctuating mental status, or never meaningfully wakes up despite correction of obvious metabolic causes, nonconvulsive status epilepticus should remain in the differential. The seizure guidelines support rapid escalation to EEG or urgent neurology input instead of assuming a long postictal state forever.',
        'extra_html' => <<<'HTML'
<div class="dcx-interactive-block mt-6" data-dcx-eeg-root>
    <div class="dcx-choice-grid">
        <button type="button" class="dcx-choice is-active" data-dcx-eeg="postictal">
            <span class="dcx-choice-icon"><i class="fas fa-stopwatch"></i></span>
            <span class="dcx-choice-body">
                <strong>Still Postictal?</strong>
                <span>Only if recovery really makes sense.</span>
            </span>
        </button>
        <button type="button" class="dcx-choice" data-dcx-eeg="ncse">
            <span class="dcx-choice-icon"><i class="fas fa-wave-square"></i></span>
            <span class="dcx-choice-body">
                <strong>NCSE Risk</strong>
                <span>Persistent unexplained coma after convulsions.</span>
            </span>
        </button>
        <button type="button" class="dcx-choice" data-dcx-eeg="trigger">
            <span class="dcx-choice-icon"><i class="fas fa-bolt"></i></span>
            <span class="dcx-choice-body">
                <strong>Trigger EEG</strong>
                <span>When recovery is wrong, not when it is convenient.</span>
            </span>
        </button>
        <button type="button" class="dcx-choice" data-dcx-eeg="handoff">
            <span class="dcx-choice-icon"><i class="fas fa-people-arrows"></i></span>
            <span class="dcx-choice-body">
                <strong>Tell The Next Team</strong>
                <span>Make seizure concern explicit.</span>
            </span>
        </button>
    </div>
    <div class="dcx-detail-panel">
        <div data-dcx-eeg-detail="postictal">
            <h4>Do not hide behind “still postictal” forever</h4>
            <p>A short postictal recovery window can be reasonable. Persistent unresponsiveness without a believable recovery arc is a different problem.</p>
            <ul>
                <li>Ask whether the current course fits the seizure story.</li>
                <li>Correction of glucose or electrolytes should improve the picture if they were the whole cause.</li>
                <li>Delayed awakening should reopen the differential.</li>
            </ul>
        </div>
        <div data-dcx-eeg-detail="ncse" hidden>
            <h4>When NCSE belongs high</h4>
            <p>Persistent unresponsiveness after overt convulsions or fluctuating coma without explanation should keep nonconvulsive status epilepticus on the table.</p>
            <ul>
                <li>A calm bed does not equal a calm cortex.</li>
                <li>Do not accept prolonged coma without asking what would prove ongoing seizure activity.</li>
                <li>EEG discussion should happen early, not after hours of drift.</li>
            </ul>
        </div>
        <div data-dcx-eeg-detail="trigger" hidden>
            <h4>What should trigger EEG thinking</h4>
            <p>The patient who never clearly returns, keeps fluctuating, or has no convincing explanation after initial correction deserves an EEG pathway.</p>
            <ul>
                <li>Use neurology early when persistent seizure concern remains.</li>
                <li>The right trigger is wrong recovery, not perfect certainty.</li>
                <li>Build EEG into the plan before handoff if you still suspect it.</li>
            </ul>
        </div>
        <div data-dcx-eeg-detail="handoff" hidden>
            <h4>Make seizure concern part of the handoff</h4>
            <p>If the patient may still be seizing, the receiving team should hear that clearly instead of inheriting an unlabeled persistent coma.</p>
            <ul>
                <li>Name whether convulsions were seen and whether the patient woke up meaningfully.</li>
                <li>State what still needs to happen: EEG, neurology, repeat exam, or medication review.</li>
                <li>Unfinished seizure thinking should never stay implicit.</li>
            </ul>
        </div>
    </div>
</div>
<div class="highlight-box warning mt-6">
    <h4 style="font-weight: 700; margin-bottom: 0.5rem;"><i class="fas fa-lightbulb"></i> High-yield warning</h4>
    <p style="margin: 0;">If the patient never clearly returns, ask what would prove or disprove ongoing seizure activity rather than repeating “still postictal.”</p>
</div>
HTML,
        'flashcards' => [
            [
                'tone' => 'warning',
                'front_eyebrow' => 'EEG pearl',
                'front_title' => 'When should persistent unresponsiveness trigger EEG thinking?',
                'front_body' => 'Answer before you flip.',
                'back_eyebrow' => 'Answer',
                'back_title' => 'When recovery is unexplained or delayed after seizure or initial treatment',
                'back_body' => 'Persistent unexplained coma can represent nonconvulsive status and should not be dismissed as a prolonged routine postictal state.',
            ],
        ],
        'pearl' => 'The patient who never truly wakes up deserves an EEG conversation.',
    ],
    [
        'nav_title' => 'CNS Infection',
        'title_html' => '<i class="fas fa-bacteria text-green-100"></i> Fever, Headache, Rash, or Neck Stiffness With Depressed Consciousness Should Keep Meningitis and Encephalitis High',
        'subtitle' => 'Treatment should not be delayed while waiting for every downstream test.',
        'heading_html' => '<i class="fas fa-syringe"></i> Suspected CNS infection is a treat-now diagnosis as well as a test-now diagnosis',
        'content_html' => 'IDSA guidance treats bacterial meningitis as a neurologic and infectious disease emergency that requires blood cultures and prompt empiric therapy without harmful delays for imaging when treatment can already begin. Depressed consciousness, fever, headache, meningismus, rash, immunocompromise, or a compatible exposure story should keep meningitis or encephalitis high even while the rest of the coma workup continues.',
        'extra_html' => <<<'HTML'
<div class="grid-2 mt-6">
    <div class="card" style="border-left: 4px solid var(--danger);">
        <h3 style="font-weight: 700; margin-bottom: 0.75rem;">Act quickly when</h3>
        <ul class="space-y-2">
            <li>Fever plus altered consciousness</li>
            <li>Neck stiffness, petechiae, or severe headache</li>
            <li>Immunocompromise or recent CNS infection history</li>
            <li>Encephalitic features such as seizure or focal findings</li>
        </ul>
    </div>
    <div class="card" style="border-left: 4px solid var(--warning);">
        <h3 style="font-weight: 700; margin-bottom: 0.75rem;">Do not delay care for</h3>
        <ul class="space-y-2">
            <li>Blood cultures and early empiric therapy</li>
            <li>Dexamethasone when bacterial meningitis treatment strategy calls for it</li>
            <li>Imaging only when indicated before LP, not as a blanket delay tactic</li>
        </ul>
    </div>
</div>
HTML,
        'micro_check' => [
            'tone' => 'danger',
            'eyebrow' => 'Infectious emergency',
            'title' => 'Quick Meningitis Decision',
            'prompt' => 'A patient has fever, headache, neck stiffness, and depressed consciousness. What principle is most important in the first hour?',
            'options' => [
                'A' => 'Delay all treatment until every imaging result returns',
                'B' => 'Treat this as a meningitis emergency and begin prompt evaluation and empiric therapy without harmful delay',
                'C' => 'Assume viral illness because the patient is young',
                'D' => 'Ignore blood cultures entirely',
            ],
            'answer' => 'B',
            'explanation' => 'Suspected bacterial meningitis is a medical emergency; evaluation and treatment should proceed rapidly without avoidable delay.',
            'success_message' => 'Correct. The first hour matters in CNS infection care.',
            'failure_message' => 'This is a treat-now and test-now emergency, not a wait-and-see scenario.',
        ],
        'pearl' => 'If meningitis is plausible, delays become part of the pathology.',
    ],
    [
        'nav_title' => 'Post-Arrest and Disposition',
        'title_html' => '<i class="fas fa-hospital-user text-teal-100"></i> Post-Arrest Coma, ICU Escalation, and Handoff Discipline Decide the Next Outcome',
        'subtitle' => 'A patient who remains comatose after ROSC or major resuscitation needs structured post-event care, not generic observation.',
        'heading_html' => '<i class="fas fa-heart-circle-check"></i> Depressed consciousness cases usually finish with ICU-level communication, not a brief sign-out',
        'content_html' => 'The 2025 AHA post-cardiac arrest care guidance emphasizes diagnosis-specific post-ROSC management of oxygenation, ventilation, blood pressure, glucose, temperature, and neurologic testing. More broadly, many patients with depressed consciousness need ICU or closely monitored care because the risk remains high even after the initial reversible threats are treated. A strong handoff should name what was reversed, what remains unexplained, what imaging or EEG still matters, and what deterioration signs the receiving team should expect.',
        'extra_html' => <<<'HTML'
<div class="grid-2 mt-6">
    <div class="card">
        <h3 style="font-weight: 700; margin-bottom: 0.75rem;">High-risk admission features</h3>
        <ul class="space-y-2">
            <li>Persistent coma or airway dependence</li>
            <li>Seizure concern, infection concern, or intracranial pathology</li>
            <li>Post-arrest physiology or unexplained recurrent decline</li>
            <li>Need for continuous monitoring, EEG, or vasopressor support</li>
        </ul>
    </div>
    <div class="card">
        <h3 style="font-weight: 700; margin-bottom: 0.75rem;">Good handoff content</h3>
        <ul class="space-y-2">
            <li>What was reversed and what was only suspected</li>
            <li>What the pupils, motor exam, and airway status looked like over time</li>
            <li>Pending imaging, labs, EEG, LP, or consultant concerns</li>
            <li>Why the patient is still not safe for a lower-acuity setting</li>
        </ul>
    </div>
</div>
HTML,
        'flashcards' => [
            [
                'tone' => 'success',
                'front_eyebrow' => 'Recall',
                'front_title' => 'Post-Arrest and Disposition',
                'front_body' => 'What must the receiving team still understand after a coma case?',
                'back_eyebrow' => 'Pearl',
                'back_title' => 'Remember',
                'back_body' => 'A coma case is only partially managed if the receiving team cannot tell what still scares you most.',
            ],
        ],
        'pearl' => 'A coma case is only partially managed if the receiving team cannot tell what still scares you most.',
    ],
];

$quizData = [
    [
        'q' => 'What belongs in the first-minute plan for a patient with depressed consciousness?',
        'opts' => [
            'A' => 'Airway, breathing, circulation, glucose, and a focused neurologic threat scan',
            'B' => 'Psychiatric assessment before vital signs',
            'C' => 'Wait quietly for spontaneous improvement',
            'D' => 'Routine discharge instructions',
        ],
        'ans' => 'A',
        'exp' => 'The first minute in coma care is resuscitation plus a rapid search for reversible and catastrophic causes.',
    ],
    [
        'q' => 'When opioid overdose is plausible in an unresponsive patient with respiratory depression, what belongs early?',
        'opts' => [
            'A' => 'Naloxone while supporting ventilation',
            'B' => 'Delay intervention until CT is done',
            'C' => 'Skip glucose testing',
            'D' => 'Assume primary psychiatric disease',
        ],
        'ans' => 'A',
        'exp' => 'Naloxone and ventilation support belong early when opioid toxicity is plausible.',
    ],
    [
        'q' => 'Which finding most strongly raises concern for a focal structural brain emergency?',
        'opts' => [
            'A' => 'Symmetric mild drowsiness only',
            'B' => 'Anisocoria with lateralizing motor findings',
            'C' => 'Normal pupils and normal motor exam',
            'D' => 'A history of poor sleep alone',
        ],
        'ans' => 'B',
        'exp' => 'Pupil asymmetry and lateralizing deficits should keep intracranial catastrophe high on the differential.',
    ],
    [
        'q' => 'Which patient most strongly needs EEG consideration for possible nonconvulsive status?',
        'opts' => [
            'A' => 'A patient fully back to baseline after a seizure',
            'B' => 'A patient with persistent unexplained unresponsiveness after convulsions stop',
            'C' => 'A patient with only shoulder pain',
            'D' => 'A patient who is awake and following commands',
        ],
        'ans' => 'B',
        'exp' => 'Persistent unexplained coma after seizure control should keep nonconvulsive status on the table.',
    ],
    [
        'q' => 'What is the best principle in suspected meningitis with depressed consciousness?',
        'opts' => [
            'A' => 'Delay therapy until all imaging is complete',
            'B' => 'Treat as a meningitis emergency and avoid harmful delays in empiric therapy',
            'C' => 'Ignore blood cultures',
            'D' => 'Assume it is only dehydration',
        ],
        'ans' => 'B',
        'exp' => 'Suspected bacterial meningitis is an emergency that requires rapid evaluation and treatment without avoidable delay.',
    ],
];

$courseConfig = [
    'title' => 'Depressed Consciousness and Coma',
    'subtitle' => 'First-Minute Stabilization, Reversible Killers, Localization, Toxic-Metabolic Causes, Imaging, EEG, CNS Infection, and ICU Handoff',
    'author' => 'AAliMD',
    'year' => '2026',
    'theme' => 'theme-depressed-consciousness.css',
    'estimated_minutes' => 23,
    'hero' => [
        'icon' => 'fas fa-heart-pulse',
        'eyebrow' => 'Focused Neurocritical Course',
        'title' => 'Depressed consciousness gets safer when the first minute stays disciplined and the team treats coma as both a resuscitation and diagnostic emergency.',
        'description' => 'This shell course focuses the Depressed Consciousness module on the unresponsive patient: first-minute stabilization, glucose and naloxone, localization, toxic-metabolic causes, imaging, EEG, CNS infection, post-arrest care, and ICU handoff.',
        'highlights' => [
            ['icon' => 'fas fa-book-open', 'title' => count($depressedConsciousnessSlides) . ' Learning Slides', 'text' => 'From bedside rescue to post-ROSC and ICU thinking'],
            ['icon' => 'fas fa-bolt', 'title' => 'First-Minute Discipline', 'text' => 'Built around the reversible killers and structural disasters'],
            ['icon' => 'fas fa-clipboard-check', 'title' => count($quizData) . ' Quiz Questions', 'text' => 'Rapid retention for coma-pathway decisions'],
        ],
        'callout_title' => 'Clinical Theme',
        'callout_html' => 'This course stays narrower than the umbrella Altered Mental Status module. It is the dedicated coma and unresponsive-patient companion for ED and ICU handoff practice.',
    ],
    'objectives' => [
        [
            'title' => 'Knowledge Goals',
            'icon' => 'fas fa-brain',
            'items' => [
                'Recognize the first-minute priorities and reversible killers in depressed consciousness',
                'Understand how localization, toxic-metabolic clues, selective imaging, EEG, and infection pathways fit together',
                'Identify the post-arrest and ICU-level considerations that keep coma care from stalling after the first intervention',
            ],
        ],
        [
            'title' => 'Clinical Skills',
            'icon' => 'fas fa-stethoscope',
            'items' => [
                'Run a safer bedside coma assessment without delaying oxygenation, glucose correction, or naloxone when indicated',
                'Choose when CT, EEG, LP, and consultant escalation belong early in the pathway',
                'Give cleaner high-risk handoffs for coma, post-arrest, infection, or seizure-driven cases',
            ],
        ],
    ],
    'inline_style' => <<<'CSS'
.dcx-interactive-block {
    margin-top: 1.5rem;
    border: 1px solid rgba(244, 63, 94, 0.14);
    background:
        radial-gradient(circle at top left, rgba(244, 114, 182, 0.18), transparent 42%),
        linear-gradient(145deg, rgba(255, 255, 255, 0.97), rgba(255, 241, 242, 0.94));
    border-radius: 24px;
    padding: 1.2rem;
    box-shadow: 0 20px 40px rgba(15, 23, 42, 0.08);
}

.dcx-choice-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(180px, 1fr));
    gap: 0.85rem;
}

.dcx-choice {
    display: flex;
    align-items: flex-start;
    gap: 0.85rem;
    width: 100%;
    border: 1px solid rgba(99, 102, 241, 0.16);
    border-radius: 18px;
    padding: 0.95rem 1rem;
    background: rgba(255, 255, 255, 0.88);
    color: var(--text-main);
    text-align: left;
    transition: transform 0.18s ease, box-shadow 0.18s ease, border-color 0.18s ease, background 0.18s ease;
}

.dcx-choice:hover,
.dcx-choice:focus-visible {
    transform: translateY(-2px);
    border-color: rgba(236, 72, 153, 0.38);
    box-shadow: 0 12px 24px rgba(99, 102, 241, 0.16);
    outline: none;
}

.dcx-choice.is-active {
    background: linear-gradient(135deg, rgba(99, 102, 241, 0.16), rgba(244, 63, 94, 0.1));
    border-color: rgba(99, 102, 241, 0.38);
    box-shadow: 0 16px 30px rgba(99, 102, 241, 0.16);
}

.dcx-choice-icon {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    width: 2.5rem;
    height: 2.5rem;
    border-radius: 999px;
    background: linear-gradient(135deg, rgba(99, 102, 241, 0.18), rgba(244, 63, 94, 0.14));
    color: #7c3aed;
    flex-shrink: 0;
}

.dcx-choice-body {
    display: flex;
    flex-direction: column;
    gap: 0.18rem;
}

.dcx-choice-body strong {
    font-size: 0.98rem;
    font-weight: 800;
}

.dcx-choice-body span {
    font-size: 0.83rem;
    color: var(--text-muted);
}

.dcx-detail-panel {
    margin-top: 1rem;
    border-radius: 20px;
    padding: 1rem 1.1rem;
    background: rgba(255, 255, 255, 0.82);
    border: 1px solid rgba(148, 163, 184, 0.2);
}

.dcx-detail-panel h4 {
    margin: 0 0 0.55rem;
    font-size: 1rem;
    font-weight: 800;
    color: #7c3aed;
}

.dcx-detail-panel p {
    margin: 0;
    color: var(--text-main);
}

.dcx-detail-panel ul {
    margin: 0.9rem 0 0;
    padding-left: 1.15rem;
}

.dcx-detail-panel li + li {
    margin-top: 0.38rem;
}

body:is(html[data-theme="dark"], html.dark-mode, body.dark-mode, .dark-mode) .dcx-interactive-block {
    border-color: rgba(167, 139, 250, 0.2);
    background:
        radial-gradient(circle at top left, rgba(99, 102, 241, 0.18), transparent 42%),
        linear-gradient(145deg, rgba(15, 23, 42, 0.96), rgba(30, 41, 59, 0.94));
    box-shadow: 0 22px 42px rgba(2, 6, 23, 0.34);
}

body:is(html[data-theme="dark"], html.dark-mode, body.dark-mode, .dark-mode) .dcx-choice {
    background: rgba(15, 23, 42, 0.78);
    border-color: rgba(167, 139, 250, 0.24);
}

body:is(html[data-theme="dark"], html.dark-mode, body.dark-mode, .dark-mode) .dcx-choice.is-active {
    background: linear-gradient(135deg, rgba(99, 102, 241, 0.28), rgba(190, 24, 93, 0.16));
    border-color: rgba(167, 139, 250, 0.3);
}

body:is(html[data-theme="dark"], html.dark-mode, body.dark-mode, .dark-mode) .dcx-choice-icon {
    color: #c4b5fd;
    background: linear-gradient(135deg, rgba(99, 102, 241, 0.22), rgba(244, 63, 94, 0.18));
}

body:is(html[data-theme="dark"], html.dark-mode, body.dark-mode, .dark-mode) .dcx-choice-body strong,
body:is(html[data-theme="dark"], html.dark-mode, body.dark-mode, .dark-mode) .dcx-detail-panel h4,
body:is(html[data-theme="dark"], html.dark-mode, body.dark-mode, .dark-mode) .dcx-detail-panel p,
body:is(html[data-theme="dark"], html.dark-mode, body.dark-mode, .dark-mode) .dcx-detail-panel li {
    color: #e2e8f0;
}

body:is(html[data-theme="dark"], html.dark-mode, body.dark-mode, .dark-mode) .dcx-choice-body span {
    color: #cbd5e1;
}

body:is(html[data-theme="dark"], html.dark-mode, body.dark-mode, .dark-mode) .dcx-detail-panel {
    background: rgba(15, 23, 42, 0.74);
    border-color: rgba(167, 139, 250, 0.16);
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
        initChoiceBlock('[data-dcx-first-root]', 'data-dcx-first', 'data-dcx-first-detail');
        initChoiceBlock('[data-dcx-localize-root]', 'data-dcx-localize', 'data-dcx-localize-detail');
        initChoiceBlock('[data-dcx-eeg-root]', 'data-dcx-eeg', 'data-dcx-eeg-detail');
    });
})();
JS,
    'slides' => $depressedConsciousnessSlides,
    'summary' => [
        'core_points' => [
            'Depressed consciousness is a resuscitation problem before it becomes a narrow diagnostic puzzle',
            'Glucose, oxygenation, ventilation, and naloxone belong early when reversible threats are plausible',
            'Localization, selective imaging, EEG, and CNS infection treatment decisions should move in parallel with stabilization',
            'Many coma patients require ICU-level monitoring and a precise handoff even after the first reversible step succeeds',
        ],
        'pearl_points' => [
            'A calm bed does not rule out nonconvulsive status',
            'Naloxone response does not eliminate mixed intoxication or other pathology',
            'Fever plus depressed consciousness is a CNS infection emergency until proved otherwise',
            'The receiving team should hear what remains unexplained, not only what was already done',
        ],
        'callout_html' => 'Use the quiz to lock in the first-minute plan, naloxone logic, focal-danger recognition, EEG triggers, and meningitis treatment urgency.',
    ],
    'quiz' => $quizData,
    'references' => [
        [
            'title' => 'Coma Evaluation and Imaging',
            'icon' => 'fas fa-book-medical',
            'tone' => 'primary',
            'items' => [
                ['text' => 'ACR Appropriateness Criteria: Altered Mental Status, Coma, Delirium, and Psychosis (Revised 2024)', 'url' => 'https://acsearch.acr.org/docs/3102409/Narrative/'],
                ['text' => 'American Epilepsy Society Guideline: Treatment of Convulsive Status Epilepticus', 'url' => 'https://pubmed.ncbi.nlm.nih.gov/26900382/'],
                ['text' => 'Managing Delirium and Agitation in the Older Emergency Department Patient: The ADEPT Tool', 'url' => 'https://pubmed.ncbi.nlm.nih.gov/31563402/'],
            ],
        ],
        [
            'title' => 'Reversible and Infectious Emergencies',
            'icon' => 'fas fa-syringe',
            'tone' => 'warning',
            'items' => [
                ['text' => 'CDC: Lifesaving Naloxone', 'url' => 'https://www.cdc.gov/stop-overdose/caring/naloxone.html'],
                ['text' => 'IDSA Clinical Practice Guidelines for the Management of Bacterial Meningitis', 'url' => 'https://www.idsociety.org/practice-guideline/bacterial-meningitis/'],
                ['text' => 'AHA 2025 Post-Cardiac Arrest Care', 'url' => 'https://cpr.heart.org/en/resuscitation-science/cpr-and-ecc-guidelines/post-cardiac-arrest-care'],
            ],
        ],
    ],
    'completion_cards' => [
        ['icon' => 'fas fa-bolt', 'title' => 'First-Minute Control', 'text' => 'You now have a clearer first-minute sequence for the unresponsive patient.'],
        ['icon' => 'fas fa-brain', 'title' => 'Sharper Differential', 'text' => 'You strengthened your use of localization, EEG thinking, and CNS infection urgency.'],
        ['icon' => 'fas fa-hospital-user', 'title' => 'Cleaner Escalation', 'text' => 'You can now hand off coma and post-arrest cases with stronger ICU-level clarity.'],
    ],
    'completion_message' => 'You have successfully completed the Depressed Consciousness and Coma course.',
];

require_once __DIR__ . '/../../includes/course_shell_renderer.php';
