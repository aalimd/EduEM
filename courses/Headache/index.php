<?php
/** @note PHP 8.4+ runtime target (EduBasic modernization) */
$headacheSlides = [
    [
        'nav_title' => 'Primary vs Secondary',
        'title_html' => '<i class="fas fa-head-side-virus text-cyan-100"></i> Primary Vs Secondary Headache',
        'subtitle' => 'Most headaches are benign, but the dangerous minority is the whole ED challenge',
        'heading_html' => '<i class="fas fa-scale-balanced"></i> Sort the headache before you treat it',
        'content_html' => 'Emergency headache care starts with one key question: is this a primary headache disorder such as migraine, tension-type headache, or cluster headache, or is it secondary to a dangerous process such as subarachnoid hemorrhage, meningitis, intracranial hypertension, venous sinus thrombosis, giant cell arteritis, or arterial dissection? The job is to identify the dangerous minority early without over-imaging every primary headache.',
        'extra_html' => <<<'HTML'
<div class="grid-2 mt-6">
    <div class="card" style="border-left: 4px solid var(--success);">
        <h3 style="font-weight: 700; margin-bottom: 0.75rem;">Primary Headache Patterns</h3>
        <ul class="space-y-2">
            <li>Migraine with typical recurrent phenotype</li>
            <li>Tension-type headache without neurologic red flags</li>
            <li>Cluster headache with autonomic features and restlessness</li>
        </ul>
    </div>
    <div class="card" style="border-left: 4px solid var(--danger);">
        <h3 style="font-weight: 700; margin-bottom: 0.75rem;">Secondary Danger Themes</h3>
        <ul class="space-y-2">
            <li>Thunderclap onset</li>
            <li>Fever, meningismus, or encephalopathy</li>
            <li>Pregnancy, immunocompromise, cancer, age older than 50, or focal deficits</li>
        </ul>
    </div>
</div>
<div class="hd-interactive-block mt-6" data-hd-primary-root>
    <div class="hd-choice-grid">
        <button type="button" class="hd-choice is-active" data-hd-primary="primary">
            <span class="hd-choice-icon"><i class="fas fa-face-smile"></i></span>
            <span class="hd-choice-body">
                <strong>Primary pattern</strong>
                <span>Recognizable recurrent phenotype without danger clues.</span>
            </span>
        </button>
        <button type="button" class="hd-choice" data-hd-primary="secondary">
            <span class="hd-choice-icon"><i class="fas fa-triangle-exclamation"></i></span>
            <span class="hd-choice-body">
                <strong>Secondary danger</strong>
                <span>Onset, host factors, or exam findings force a more urgent workup.</span>
            </span>
        </button>
        <button type="button" class="hd-choice" data-hd-primary="host">
            <span class="hd-choice-icon"><i class="fas fa-user-shield"></i></span>
            <span class="hd-choice-body">
                <strong>Host matters</strong>
                <span>Pregnancy, cancer, age, or immunocompromise can change everything.</span>
            </span>
        </button>
    </div>
    <div class="hd-detail-panel">
        <div class="hd-detail is-visible" data-hd-primary-detail="primary">
            <h3><i class="fas fa-puzzle-piece"></i> Primary-headache reassurance pattern</h3>
            <p>A good primary pattern has a familiar phenotype, a reassuring exam, and no red flags trying to pull the visit into a secondary pathway.</p>
            <ul>
                <li>Migraine, tension, and cluster each have recognizable bedside clues</li>
                <li>Reassurance only counts after a real red-flag screen</li>
                <li>“Looks like prior migraines” still needs one honest pass through danger questions</li>
            </ul>
        </div>
        <div class="hd-detail" data-hd-primary-detail="secondary" hidden>
            <h3><i class="fas fa-siren-on"></i> Secondary-headache danger pattern</h3>
            <p>The ED challenge is spotting the dangerous minority early: SAH, meningitis, IIH, CVT, GCA, dissection, glaucoma, hypertensive emergency, and mass-effect syndromes.</p>
            <ul>
                <li>Onset story matters as much as severity</li>
                <li>Normal appearance does not exclude SAH or meningitis</li>
                <li>The right workup starts with the right dangerous question</li>
            </ul>
        </div>
        <div class="hd-detail" data-hd-primary-detail="host" hidden>
            <h3><i class="fas fa-clipboard-user"></i> Host factors that change the visit</h3>
            <p>Age older than 50, pregnancy, anticoagulation, cancer, or immunocompromise should lower the threshold for imaging, LP, steroids, or specialist escalation depending on the phenotype.</p>
            <ul>
                <li>Pregnancy changes vascular and hypertensive differential thinking</li>
                <li>New headache after 50 pushes GCA and structural causes higher</li>
                <li>Immunocompromise widens the infectious and mass-lesion differential fast</li>
            </ul>
        </div>
    </div>
</div>
HTML,
        'pearl' => 'A headache visit is really a sorting problem: benign primary pattern or secondary emergency until proven otherwise.',
    ],
    [
        'nav_title' => 'Red Flags',
        'title_html' => '<i class="fas fa-triangle-exclamation text-red-100"></i> SNOOP Red Flags',
        'subtitle' => 'Use red flags to decide who needs escalation',
        'heading_html' => '<i class="fas fa-siren-on"></i> The onset story matters as much as the pain score',
        'content_html' => 'Red flags should immediately reshape the workup. The classic SNOOP framework covers systemic symptoms or immunosuppression, neurologic deficits, sudden onset, older age at first headache, and pattern change. The modern extension also includes positional worsening, precipitated by exertion or Valsalva, papilledema, pregnancy, and progressive course.',
        'extra_html' => <<<'HTML'
<div class="grid-3 mt-6">
    <div class="card">
        <h3 style="font-weight: 700; margin-bottom: 0.75rem;">Systemic / Host</h3>
        <ul class="space-y-2">
            <li>Fever, cancer, immunocompromise, pregnancy</li>
            <li>Weight loss or severe systemic illness</li>
        </ul>
    </div>
    <div class="card">
        <h3 style="font-weight: 700; margin-bottom: 0.75rem;">Neuro / Onset</h3>
        <ul class="space-y-2">
            <li>Focal deficits or confusion</li>
            <li>Thunderclap onset reaching max intensity in under 1 minute</li>
        </ul>
    </div>
    <div class="card">
        <h3 style="font-weight: 700; margin-bottom: 0.75rem;">Pattern / Position</h3>
        <ul class="space-y-2">
            <li>New headache after age 50</li>
            <li>Progressive change, papilledema, exertional or positional trigger</li>
        </ul>
    </div>
</div>
<div class="hd-interactive-block mt-6" data-hd-redflag-root>
    <div class="hd-choice-grid">
        <button type="button" class="hd-choice is-active" data-hd-redflag="systemic">
            <span class="hd-choice-icon"><i class="fas fa-virus"></i></span>
            <span class="hd-choice-body">
                <strong>Systemic / host</strong>
                <span>Fever, cancer, pregnancy, and immunocompromise all raise the stakes.</span>
            </span>
        </button>
        <button type="button" class="hd-choice" data-hd-redflag="onset">
            <span class="hd-choice-icon"><i class="fas fa-bolt"></i></span>
            <span class="hd-choice-body">
                <strong>Onset / neuro</strong>
                <span>Thunderclap and focal deficits should immediately change the pathway.</span>
            </span>
        </button>
        <button type="button" class="hd-choice" data-hd-redflag="pattern">
            <span class="hd-choice-icon"><i class="fas fa-chart-line"></i></span>
            <span class="hd-choice-body">
                <strong>Pattern / position</strong>
                <span>Progressive, positional, exertional, or papilledema-linked stories are not routine.</span>
            </span>
        </button>
    </div>
    <div class="hd-detail-panel">
        <div class="hd-detail is-visible" data-hd-redflag-detail="systemic">
            <h3><i class="fas fa-user-doctor"></i> Systemic and host red flags</h3>
            <p>Host factors often make the headache dangerous before the phenotype does. Fever, cancer, pregnancy, and immunocompromise should lower your threshold for escalation and broaden the differential immediately.</p>
            <ul>
                <li>Meningitis and encephalitis live here</li>
                <li>Pregnancy should trigger preeclampsia, CVT, and vascular thinking</li>
                <li>Cancer and immunocompromise widen structural and infectious risk</li>
            </ul>
        </div>
        <div class="hd-detail" data-hd-redflag-detail="onset" hidden>
            <h3><i class="fas fa-stopwatch"></i> Onset and neurologic red flags</h3>
            <p>Thunderclap means maximal intensity in under a minute, not just “very severe.” Focal deficit, confusion, seizure, or syncope should also push the patient firmly out of the routine-primary bucket.</p>
            <ul>
                <li>SAH is an onset diagnosis before it is a CT diagnosis</li>
                <li>Normal exam does not erase a thunderclap story</li>
                <li>Ask about speed, not just severity adjectives</li>
            </ul>
        </div>
        <div class="hd-detail" data-hd-redflag-detail="pattern" hidden>
            <h3><i class="fas fa-arrows-up-down"></i> Pattern, position, and progression</h3>
            <p>New headache after 50, progressive change, papilledema, exertional trigger, or positional worsening should make you think about GCA, mass effect, IIH, CSF pressure disorders, CVT, or vascular causes.</p>
            <ul>
                <li>Pattern change matters even in patients with a headache history</li>
                <li>Papilledema changes the urgency of imaging and LP planning</li>
                <li>Positional or Valsalva-related headache should not be shrugged off</li>
            </ul>
        </div>
    </div>
</div>
HTML,
        'micro_check' => [
            'tone' => 'danger',
            'eyebrow' => 'Red-flag check',
            'title' => 'Quick Thunderclap Decision',
            'prompt' => 'Which headache story is the most dangerous red flag for subarachnoid hemorrhage?',
            'options' => [
                'A' => 'A bilateral pressure headache that built over 2 days',
                'B' => 'A unilateral throbbing headache with photophobia similar to prior migraines',
                'C' => 'A headache that reached maximum intensity in less than 1 minute',
                'D' => 'A tension-type headache after poor sleep',
            ],
            'answer' => 'C',
            'explanation' => 'Thunderclap headache is dangerous because the speed of onset raises concern for subarachnoid hemorrhage and other vascular emergencies.',
            'success_message' => 'Correct. The abrupt peak is the red flag, not just the word “severe.”',
            'failure_message' => 'Look for the headache that hits maximum intensity almost immediately.',
        ],
        'pearl' => '“Worst headache” is vague. “Reached peak in under a minute” is the real red-flag language.',
    ],
    [
        'nav_title' => 'History',
        'title_html' => '<i class="fas fa-clipboard-list text-blue-100"></i> Focused Headache History',
        'subtitle' => 'Onset, phenotype, and “is this different?” are the highest-yield questions',
        'heading_html' => '<i class="fas fa-route"></i> Build the phenotype before you reach for imaging',
        'content_html' => 'The best headache history asks how fast the pain peaked, whether the pattern is new or clearly different, whether there are infectious or neurologic symptoms, and whether the patient has a known primary headache syndrome. Associated aura, photophobia, nausea, autonomic symptoms, jaw claudication, neck pain, pregnancy, or anticoagulant use all change the differential.',
        'extra_html' => <<<'HTML'
<div class="grid-2 mt-6">
    <div class="card">
        <h3 style="font-weight: 700; margin-bottom: 0.75rem;">High-Yield Questions</h3>
        <ul class="space-y-2">
            <li>How quickly did it reach maximum intensity?</li>
            <li>Is this the same as prior headaches or clearly different?</li>
            <li>Any fever, neck stiffness, syncope, seizure, or focal symptoms?</li>
            <li>Any pregnancy, trauma, anticoagulation, cancer, or immunosuppression?</li>
        </ul>
    </div>
    <div class="card">
        <h3 style="font-weight: 700; margin-bottom: 0.75rem;">Pattern Clues</h3>
        <ul class="space-y-2">
            <li>Migraine: unilateral, pulsatile, nausea, photophobia, functional impairment</li>
            <li>Cluster: orbital pain, tearing, rhinorrhea, agitation</li>
            <li>GCA: age older than 50, scalp tenderness, jaw claudication, visual change</li>
            <li>Dissection: neck pain or partial Horner syndrome</li>
        </ul>
    </div>
</div>
HTML,
        'flashcards' => [
            [
                'tone' => 'primary',
                'front_eyebrow' => 'Recall',
                'front_title' => 'History',
                'front_body' => 'What single history question is highest-yield in headache?',
                'back_eyebrow' => 'Pearl',
                'back_title' => 'Remember',
                'back_body' => 'The question “Is this different from your usual headache?” is one of the highest-yield questions in the visit.',
            ],
        ],
        'pearl' => 'The question “Is this different from your usual headache?” is one of the highest-yield questions in the visit.',
    ],
    [
        'nav_title' => 'Exam',
        'title_html' => '<i class="fas fa-stethoscope text-emerald-100"></i> Focused Physical Exam',
        'subtitle' => 'Vitals, neuro exam, fundoscopy, meningismus, and temporal arteries',
        'heading_html' => '<i class="fas fa-eye"></i> The exam should search for raised ICP, infection, and vascular clues',
        'content_html' => 'A headache exam should deliberately assess vital signs, mental status, cranial nerves, motor and sensory findings, gait when safe, meningismus, and the funduscopic exam when possible. Fever, severe hypertension, papilledema, focal deficits, cranial neuropathies, temporal artery tenderness, or reduced alertness move the patient out of the “simple headache” category quickly.',
        'extra_html' => <<<'HTML'
<div class="grid-2 mt-6">
    <div class="card">
        <h3 style="font-weight: 700; margin-bottom: 0.75rem;">Exam Priorities</h3>
        <ul class="space-y-2">
            <li>Vitals including fever and severe hypertension</li>
            <li>Mental status and focal neurologic deficits</li>
            <li>Fundoscopy for papilledema when possible</li>
            <li>Neck stiffness, photophobia, or cranial nerve findings</li>
        </ul>
    </div>
    <div class="card">
        <h3 style="font-weight: 700; margin-bottom: 0.75rem;">Do Not Forget</h3>
        <ul class="space-y-2">
            <li>Temporal artery tenderness and jaw claudication clues</li>
            <li>Eye pain, visual symptoms, and acute glaucoma clues</li>
            <li>Neck pain and Horner features in possible dissection</li>
            <li>Pregnancy-related blood pressure and preeclampsia context</li>
        </ul>
    </div>
</div>
HTML,
        'flashcards' => [
            [
                'tone' => 'info',
                'front_eyebrow' => 'Recall',
                'front_title' => 'Exam',
                'front_body' => 'Does a normal neuro exam eliminate SAH or meningitis?',
                'back_eyebrow' => 'Pearl',
                'back_title' => 'Remember',
                'back_body' => 'A normal neuro exam lowers risk but does not eliminate subarachnoid hemorrhage or meningitis.',
            ],
        ],
        'pearl' => 'A normal neuro exam lowers risk but does not eliminate subarachnoid hemorrhage or meningitis.',
    ],
    [
        'nav_title' => 'Imaging and LP',
        'title_html' => '<i class="fas fa-x-ray text-indigo-100"></i> Imaging And Lumbar Puncture',
        'subtitle' => 'Use CT, CTA, MRI, and LP to answer specific danger questions',
        'heading_html' => '<i class="fas fa-notes-medical"></i> Headache imaging is most useful when the red flags justify it',
        'content_html' => 'Imaging is not required for every headache, but it becomes essential with thunderclap onset, focal deficits, altered mental status, papilledema, immunocompromise, cancer, pregnancy-related concern, new headache after age 50, or pattern change with dangerous features. Non-contrast CT is first-line for suspected hemorrhage. CTA, venography, MRI, or LP are chosen based on the danger being tested.',
        'extra_html' => <<<'HTML'
<div class="grid-2 mt-6">
    <div class="card" style="border-left: 4px solid var(--primary);">
        <h3 style="font-weight: 700; margin-bottom: 0.75rem;">When CT Is Central</h3>
        <ul class="space-y-2">
            <li>Thunderclap headache or trauma</li>
            <li>Acute focal deficits or altered consciousness</li>
            <li>Concern for acute hemorrhage or mass effect</li>
        </ul>
    </div>
    <div class="card" style="border-left: 4px solid var(--accent);">
        <h3 style="font-weight: 700; margin-bottom: 0.75rem;">When LP Still Matters</h3>
        <ul class="space-y-2">
            <li>Suspected meningitis or encephalitis</li>
            <li>Suspected subarachnoid hemorrhage when CT is negative but concern remains</li>
            <li>Possible idiopathic intracranial hypertension with the right setting</li>
        </ul>
    </div>
</div>
HTML,
        'flashcards' => [
            [
                'tone' => 'primary',
                'front_eyebrow' => 'Thunderclap workup',
                'front_title' => 'First test for suspected subarachnoid hemorrhage',
                'front_body' => 'What should happen first in the ED?',
                'back_eyebrow' => 'Answer',
                'back_title' => 'Non-contrast CT head',
                'back_body' => 'Non-contrast CT is the first-line test for thunderclap headache and suspected acute hemorrhage.',
            ],
        ],
        'pearl' => 'Imaging is most powerful when you already know what dangerous question you are asking it to answer.',
    ],
    [
        'nav_title' => 'SAH',
        'title_html' => '<i class="fas fa-brain text-rose-100"></i> Thunderclap Headache And Subarachnoid Hemorrhage',
        'subtitle' => 'Treat the abrupt severe onset as vascular until ruled out',
        'heading_html' => '<i class="fas fa-bolt"></i> Thunderclap is an onset pattern, not a severity adjective',
        'content_html' => 'Subarachnoid hemorrhage remains one of the most dangerous missed headache diagnoses because some patients look neurologically intact at first. The classic clue is sudden headache reaching maximal intensity in under 1 minute. Nausea, vomiting, neck pain, syncope, transient loss of consciousness, or exertional onset strengthen concern, but they do not have to be present.',
        'extra_html' => <<<'HTML'
<div class="grid-2 mt-6">
    <div class="card" style="border-left: 4px solid var(--danger);">
        <h3 style="font-weight: 700; margin-bottom: 0.75rem;">Why SAH Gets Missed</h3>
        <ul class="space-y-2">
            <li>Normal neuro exam does not exclude it</li>
            <li>Patients may be labeled “migraine” because they look too well</li>
            <li>The speed of onset is not always asked clearly</li>
        </ul>
    </div>
    <div class="card" style="border-left: 4px solid var(--warning);">
        <h3 style="font-weight: 700; margin-bottom: 0.75rem;">Next-Step Logic</h3>
        <ul class="space-y-2">
            <li>Immediate non-contrast CT</li>
            <li>If CT is negative but suspicion persists, LP or CTA may still be needed depending on timing and context</li>
            <li>Neurosurgical or stroke-neurovascular escalation when confirmed</li>
        </ul>
    </div>
</div>
HTML,
        'flashcards' => [
            [
                'tone' => 'warning',
                'front_eyebrow' => 'Recall',
                'front_title' => 'SAH',
                'front_body' => 'Can SAH present with a normal exam?',
                'back_eyebrow' => 'Pearl',
                'back_title' => 'Remember',
                'back_body' => 'A patient can have a normal exam and still have a dangerous SAH. Do not let normality bias erase the onset story.',
            ],
        ],
        'pearl' => 'A patient can have a normal exam and still have a dangerous SAH. Do not let normality bias erase the onset story.',
    ],
    [
        'nav_title' => 'Meningitis and Other Secondary',
        'title_html' => '<i class="fas fa-virus text-orange-100"></i> Meningitis And Other Dangerous Secondary Causes',
        'subtitle' => 'Infectious, inflammatory, venous, and vascular mimics',
        'heading_html' => '<i class="fas fa-shield-virus"></i> Dangerous headache is broader than SAH alone',
        'content_html' => 'Fever, meningismus, photophobia, altered mentation, immunocompromise, or seizure should raise concern for meningitis or encephalitis. Other dangerous secondary causes include giant cell arteritis, cerebral venous thrombosis, cervical artery dissection, idiopathic intracranial hypertension, acute glaucoma, and hypertensive emergency. The diagnostic threshold changes with age, host factors, pregnancy, and eye findings.',
        'extra_html' => <<<'HTML'
<div class="grid-3 mt-6">
    <div class="card">
        <h3 style="font-weight: 700; margin-bottom: 0.75rem;">Meningitis / Encephalitis</h3>
        <p style="margin: 0;">Fever, neck stiffness, confusion, photophobia, seizure, or immunocompromise should lower the threshold for urgent empiric treatment and LP planning.</p>
    </div>
    <div class="card">
        <h3 style="font-weight: 700; margin-bottom: 0.75rem;">GCA / CVT / IIH</h3>
        <p style="margin: 0;">New headache after age 50, jaw claudication, papilledema, pregnancy, OCP use, or visual symptoms should change the workup immediately.</p>
    </div>
    <div class="card">
        <h3 style="font-weight: 700; margin-bottom: 0.75rem;">Dissection / Eye Emergencies</h3>
        <p style="margin: 0;">Neck pain, Horner syndrome, sudden visual loss, or painful red eye require targeted vascular or ophthalmic evaluation.</p>
    </div>
</div>
HTML,
        'micro_check' => [
            'tone' => 'danger',
            'eyebrow' => 'Infectious emergency',
            'title' => 'Quick Meningitis Decision',
            'prompt' => 'A febrile patient has severe headache, confusion, and meningismus. CT is normal. What is the best next step?',
            'options' => [
                'A' => 'Delay treatment until CSF results are back',
                'B' => 'Start empiric antimicrobials and dexamethasone, then proceed with LP as appropriate',
                'C' => 'Discharge because CT is normal',
                'D' => 'Treat as migraine first and reassess tomorrow',
            ],
            'answer' => 'B',
            'explanation' => 'Suspected meningitis is time-critical. A normal CT does not rule it out, and antimicrobials should not be delayed while the lumbar puncture plan is finalized.',
            'success_message' => 'Correct. Suspected meningitis is a treat-now headache syndrome.',
            'failure_message' => 'Do not let a normal CT create false reassurance in suspected meningitis.',
        ],
        'flashcards' => [
            [
                'tone' => 'success',
                'front_eyebrow' => 'Recall',
                'front_title' => 'Meningitis and Other Secondary',
                'front_body' => 'Does a normal head CT clear meningitis?',
                'back_eyebrow' => 'Pearl',
                'back_title' => 'Remember',
                'back_body' => 'Normal head CT does not clear meningitis. If the syndrome fits, treatment has to move.',
            ],
        ],
        'pearl' => 'Normal head CT does not clear meningitis. If the syndrome fits, treatment has to move.',
    ],
    [
        'nav_title' => 'Primary Patterns',
        'title_html' => '<i class="fas fa-layer-group text-violet-100"></i> Primary Headache Recognition',
        'subtitle' => 'Migraine, tension-type, and cluster headaches have recognizable phenotypes',
        'heading_html' => '<i class="fas fa-puzzle-piece"></i> Once red flags are addressed, phenotype matters',
        'content_html' => 'Primary headaches should be recognized by phenotype, not by exclusion alone. Migraine usually causes disabling unilateral or bilateral throbbing pain with nausea and photophobia. Tension-type headache is often bilateral, non-pulsatile, and milder. Cluster headache is short, severe, orbital or temporal, and paired with autonomic features plus restlessness.',
        'extra_html' => <<<'HTML'
<div class="grid-3 mt-6">
    <div class="card">
        <h3 style="font-weight: 700; margin-bottom: 0.75rem;">Migraine</h3>
        <ul class="space-y-2">
            <li>Photophobia, phonophobia, nausea</li>
            <li>Functional impairment and desire for dark quiet space</li>
        </ul>
    </div>
    <div class="card">
        <h3 style="font-weight: 700; margin-bottom: 0.75rem;">Tension-Type</h3>
        <ul class="space-y-2">
            <li>Bilateral, pressure-like, non-pulsatile</li>
            <li>Usually no major nausea or autonomic features</li>
        </ul>
    </div>
    <div class="card">
        <h3 style="font-weight: 700; margin-bottom: 0.75rem;">Cluster</h3>
        <ul class="space-y-2">
            <li>Orbital pain, tearing, rhinorrhea, ptosis</li>
            <li>Patient is restless and cannot stay still</li>
        </ul>
    </div>
</div>
<div class="hd-interactive-block mt-6" data-hd-phenotype-root>
    <div class="hd-choice-grid">
        <button type="button" class="hd-choice is-active" data-hd-phenotype="migraine">
            <span class="hd-choice-icon"><i class="fas fa-moon"></i></span>
            <span class="hd-choice-body">
                <strong>Migraine</strong>
                <span>Photophobia, nausea, and wanting a dark quiet room.</span>
            </span>
        </button>
        <button type="button" class="hd-choice" data-hd-phenotype="tension">
            <span class="hd-choice-icon"><i class="fas fa-bandage"></i></span>
            <span class="hd-choice-body">
                <strong>Tension-type</strong>
                <span>Pressure-like, bilateral, and usually less behaviorally dramatic.</span>
            </span>
        </button>
        <button type="button" class="hd-choice" data-hd-phenotype="cluster">
            <span class="hd-choice-icon"><i class="fas fa-fire"></i></span>
            <span class="hd-choice-body">
                <strong>Cluster</strong>
                <span>Severe unilateral orbital pain with autonomic features and restlessness.</span>
            </span>
        </button>
    </div>
    <div class="hd-detail-panel">
        <div class="hd-detail is-visible" data-hd-phenotype-detail="migraine">
            <h3><i class="fas fa-head-side-mask"></i> Migraine phenotype</h3>
            <p>Migraine usually brings photophobia, phonophobia, nausea, pulsatile pain, and enough impairment that the patient wants the room dark and still. A good migraine story feels like a known syndrome, not a brand-new dangerous pattern.</p>
            <ul>
                <li>ED treatment should stay nonopioid-first</li>
                <li>Reassess before discharge even when the diagnosis seems clear</li>
                <li>Do not let prior migraine history blind you to new red flags</li>
            </ul>
        </div>
        <div class="hd-detail" data-hd-phenotype-detail="tension" hidden>
            <h3><i class="fas fa-circle-dot"></i> Tension-type phenotype</h3>
            <p>Tension-type headache is often bilateral, non-pulsatile, and less disabling than migraine, without prominent autonomic features or strong nausea. It should not come with major neurologic alarm bells.</p>
            <ul>
                <li>Usually pressure-like rather than pounding</li>
                <li>Severe new tension-style headache can still be secondary</li>
                <li>A “mild phenotype” does not excuse skipping the red-flag screen</li>
            </ul>
        </div>
        <div class="hd-detail" data-hd-phenotype-detail="cluster" hidden>
            <h3><i class="fas fa-burst"></i> Cluster phenotype</h3>
            <p>Cluster headache is short, savage, unilateral, and autonomic. The patient is often restless and pacing, not curled quietly under a blanket like many migraine patients.</p>
            <ul>
                <li>Look for tearing, rhinorrhea, ptosis, or conjunctival injection</li>
                <li>High-flow oxygen is a first-line abortive tool</li>
                <li>Restlessness is one of the most useful bedside clues</li>
            </ul>
        </div>
    </div>
</div>
HTML,
        'flashcards' => [
            [
                'tone' => 'warning',
                'front_eyebrow' => 'Cluster clue',
                'front_title' => 'Still or restless?',
                'front_body' => 'How do cluster patients often behave during attacks?',
                'back_eyebrow' => 'Answer',
                'back_title' => 'Restless and agitated',
                'back_body' => 'Cluster headache patients often pace or rock, unlike many migraine patients who prefer to lie still in a dark room.',
            ],
        ],
        'pearl' => 'A well-described primary phenotype is reassuring only after you have dealt honestly with the red flags.',
    ],
    [
        'nav_title' => 'ED Treatment',
        'title_html' => '<i class="fas fa-pills text-green-100"></i> ED Treatment Of Primary Headache',
        'subtitle' => 'Nonopioid migraine therapy, cluster abortives, and reassessment',
        'heading_html' => '<i class="fas fa-syringe"></i> Treat the likely primary syndrome without making recurrence worse',
        'content_html' => 'For migraine in the ED, nonopioid therapies are preferred over routine opioid use. Dopamine-antagonist antiemetics, NSAIDs, and other evidence-supported parenteral options outperform reflex opioid prescribing and reduce recurrence risk. Cluster headache responds to high-flow oxygen and triptan-based abortive therapy when appropriate. Reassessment after treatment is part of the intervention, not an afterthought.',
        'extra_html' => <<<'HTML'
<div class="grid-2 mt-6">
    <div class="card" style="border-left: 4px solid var(--success);">
        <h3 style="font-weight: 700; margin-bottom: 0.75rem;">Migraine ED Themes</h3>
        <ul class="space-y-2">
            <li>Use nonopioid parenteral therapy first</li>
            <li>Hydration only when clinically needed, not as symbolic treatment</li>
            <li>Reassess pain, neurologic status, and oral tolerance before discharge</li>
        </ul>
    </div>
    <div class="card" style="border-left: 4px solid var(--warning);">
        <h3 style="font-weight: 700; margin-bottom: 0.75rem;">Cluster ED Themes</h3>
        <ul class="space-y-2">
            <li>High-flow oxygen is a first-line abortive option</li>
            <li>Triptan therapy can help when not contraindicated</li>
            <li>Recognize autonomic features and severe unilateral orbital pain</li>
        </ul>
    </div>
</div>
HTML,
        'micro_check' => [
            'tone' => 'success',
            'eyebrow' => 'Treatment check',
            'title' => 'Quick Cluster Abortive',
            'prompt' => 'A patient has classic cluster headache with tearing, nasal congestion, and pacing. What is the best first-line abortive ED option among these choices?',
            'options' => [
                'A' => 'High-flow oxygen by non-rebreather',
                'B' => 'Routine opioid monotherapy',
                'C' => 'Observe without treatment',
                'D' => 'Only oral acetaminophen',
            ],
            'answer' => 'A',
            'explanation' => 'High-flow oxygen is a first-line abortive therapy for cluster headache and should be available early when the phenotype is classic.',
            'success_message' => 'Correct. High-flow oxygen is one of the practical ED wins in cluster headache.',
            'failure_message' => 'Think of the fast, evidence-based abortive that works right in the ED.',
        ],
        'flashcards' => [
            [
                'tone' => 'primary',
                'front_eyebrow' => 'Recall',
                'front_title' => 'ED Treatment',
                'front_body' => 'Why are opioids a poor shortcut in ED headache care?',
                'back_eyebrow' => 'Pearl',
                'back_title' => 'Remember',
                'back_body' => 'Opioids are not a shortcut through careful headache medicine. They often create a worse return visit later.',
            ],
        ],
        'pearl' => 'Opioids are not a shortcut through careful headache medicine. They often create a worse return visit later.',
    ],
    [
        'nav_title' => 'Disposition',
        'title_html' => '<i class="fas fa-door-open text-amber-100"></i> Reassessment And Disposition',
        'subtitle' => 'A safe headache discharge is a defended decision',
        'heading_html' => '<i class="fas fa-clipboard-check"></i> Disposition should match risk, response, and reliability',
        'content_html' => 'Headache disposition depends on whether a dangerous secondary cause remains plausible, whether symptoms improved as expected, and whether the patient can follow through safely. Admit or escalate patients with red flags, persistent neurologic findings, uncontrolled pain with concern for secondary disease, meningitis suspicion, papilledema, pregnancy-related severe headache, or unreliable follow-up. Discharge primary headache patients only after reassessment and explicit return precautions.',
        'extra_html' => <<<'HTML'
<div class="grid-2 mt-6">
    <div class="card" style="border-left: 4px solid var(--danger);">
        <h3 style="font-weight: 700; margin-bottom: 0.75rem;">Do Not Discharge Lightly</h3>
        <ul class="space-y-2">
            <li>Persistent red flags or diagnostic uncertainty</li>
            <li>Abnormal neuro exam or vital-sign instability</li>
            <li>Pregnancy-related severe headache or suspected secondary cause</li>
            <li>Need for urgent imaging, LP, consultation, or observation</li>
        </ul>
    </div>
    <div class="card" style="border-left: 4px solid var(--success);">
        <h3 style="font-weight: 700; margin-bottom: 0.75rem;">Safer Discharge Shape</h3>
        <ul class="space-y-2">
            <li>Clear primary headache phenotype</li>
            <li>No red flags, focal deficits, or dangerous host factors</li>
            <li>Symptom improvement after ED treatment</li>
            <li>Documented precautions for thunderclap change, fever, weakness, confusion, or vision loss</li>
        </ul>
    </div>
</div>
HTML,
        'flashcards' => [
            [
                'tone' => 'info',
                'front_eyebrow' => 'Recall',
                'front_title' => 'Disposition',
                'front_body' => 'What is the real discharge test for this presentation?',
                'back_eyebrow' => 'Pearl',
                'back_title' => 'Remember',
                'back_body' => 'Reassessment is part of headache treatment. The patient you discharge should look safer after the ED visit than when they arrived.',
            ],
        ],
        'pearl' => 'Reassessment is part of headache treatment. The patient you discharge should look safer after the ED visit than when they arrived.',
    ],
];

$quizData = [
    [
        'q' => 'A headache reached maximum intensity in under 1 minute. What is the most appropriate first ED test?',
        'opts' => [
            'A' => 'Outpatient MRI next week',
            'B' => 'Non-contrast CT head',
            'C' => 'Acetaminophen and discharge',
            'D' => 'ESR alone',
        ],
        'ans' => 'B',
        'exp' => 'Thunderclap headache should trigger immediate evaluation for subarachnoid hemorrhage and other vascular emergencies, beginning with non-contrast CT head.',
    ],
    [
        'q' => 'Which finding is a red flag for secondary headache rather than a reassuring primary pattern?',
        'opts' => [
            'A' => 'A recurrent headache identical to prior migraines',
            'B' => 'Photophobia with a known migraine history',
            'C' => 'New headache after age 50 with jaw claudication',
            'D' => 'A bilateral pressure headache after stress',
        ],
        'ans' => 'C',
        'exp' => 'New headache after age 50 with jaw claudication is a major red flag for giant cell arteritis and demands urgent evaluation.',
    ],
    [
        'q' => 'A patient with fever, headache, confusion, and meningismus has a normal CT. What is the best next step?',
        'opts' => [
            'A' => 'Delay treatment until CSF results return',
            'B' => 'Start empiric antimicrobials and dexamethasone, then proceed with LP as appropriate',
            'C' => 'Treat as migraine and reassess tomorrow',
            'D' => 'Discharge because CT is normal',
        ],
        'ans' => 'B',
        'exp' => 'Suspected meningitis is time-critical. A normal CT does not exclude it, and treatment should not be delayed while the lumbar puncture plan is finalized.',
    ],
    [
        'q' => 'Which feature is most characteristic of cluster headache?',
        'opts' => [
            'A' => 'Patients prefer to lie still in a dark room',
            'B' => 'Severe unilateral orbital pain with tearing and pacing',
            'C' => 'Only mild bilateral pressure without autonomic features',
            'D' => 'Chronic daily headache with papilledema',
        ],
        'ans' => 'B',
        'exp' => 'Cluster headache typically causes severe unilateral orbital or temporal pain with ipsilateral autonomic symptoms and marked restlessness.',
    ],
    [
        'q' => 'What is the best ED treatment principle for acute primary migraine?',
        'opts' => [
            'A' => 'Routine opioids are first-line',
            'B' => 'Nonopioid evidence-supported ED therapies are preferred, with reassessment before discharge',
            'C' => 'No reassessment is needed if pain decreases slightly',
            'D' => 'All migraine patients need head CT before treatment',
        ],
        'ans' => 'B',
        'exp' => 'Evidence-supported nonopioid therapies are preferred in the ED, and the patient should be reassessed before discharge.',
    ],
];

$courseConfig = [
    'title' => 'Headache in the Emergency Department',
    'subtitle' => 'Red Flags, Dangerous Secondary Causes, and Practical ED Treatment',
    'author' => 'AAliMD',
    'year' => '2026',
    'theme' => 'theme-headache.css',
    'estimated_minutes' => 25,
    'hero' => [
        'icon' => 'fas fa-head-side-virus',
        'section_icon' => 'fas fa-brain',
        'headline' => 'A fast, disciplined ED framework for one of the most common and most dangerous complaints',
        'body_html' => 'This course focuses on emergency headache evaluation: primary versus secondary headache, SNOOP red flags, focused history and exam, imaging and LP decisions, thunderclap headache, meningitis and other secondary causes, phenotype-based primary headache recognition, practical ED treatment, and safe disposition.',
        'stats' => [
            ['icon' => 'fas fa-book-open', 'title' => count($headacheSlides) . ' Learning Slides', 'text' => 'From red flags and CT to migraine and cluster therapy'],
            ['icon' => 'fas fa-triangle-exclamation', 'title' => 'Red-Flag First', 'text' => 'Built around thunderclap, meningitis, age, pregnancy, and papilledema clues'],
            ['icon' => 'fas fa-clipboard-check', 'title' => count($quizData) . ' Quiz Questions', 'text' => 'High-yield retention check before completion'],
        ],
        'callout_icon' => 'fas fa-bolt',
        'callout_title' => 'Core ED Theme',
        'callout_tone' => 'danger',
        'callout_body_html' => 'Headache care becomes safer when we respect onset, phenotype, red flags, and reassessment instead of treating every headache as “probably migraine.”',
    ],
    'objectives' => [
        [
            'title' => 'Knowledge Goals',
            'icon' => 'fas fa-lightbulb',
            'tone' => 'warning',
            'items' => [
                'Differentiate primary headache patterns from dangerous secondary headache syndromes',
                'Use SNOOP-style red flags to identify patients who need imaging, LP, or urgent escalation',
                'Recognize the practical ED implications of thunderclap onset, meningitis concern, and special host factors',
            ],
        ],
        [
            'title' => 'Clinical Skills',
            'icon' => 'fas fa-hand-holding-medical',
            'tone' => 'success',
            'items' => [
                'Perform a focused headache history and exam that actually changes decision-making',
                'Choose CT, CTA, MRI, or LP for the right dangerous question rather than as reflex testing',
                'Treat migraine and cluster headache more effectively while avoiding routine opioid-first care',
            ],
        ],
    ],
    'inline_style' => <<<'CSS'
.hd-interactive-block {
    display: grid;
    gap: 1rem;
}

.hd-choice-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(190px, 1fr));
    gap: 0.85rem;
}

.hd-choice {
    appearance: none;
    border: 1px solid rgba(124, 58, 237, 0.16);
    background: linear-gradient(145deg, rgba(251, 248, 255, 0.98), rgba(244, 236, 255, 0.96));
    border-radius: 22px;
    padding: 1rem 1.05rem;
    display: flex;
    gap: 0.9rem;
    align-items: flex-start;
    text-align: left;
    cursor: pointer;
    box-shadow: 0 14px 30px rgba(92, 56, 139, 0.08);
    transition: transform 0.2s ease, box-shadow 0.2s ease, border-color 0.2s ease, background 0.2s ease;
}

.hd-choice:hover,
.hd-choice:focus-visible {
    transform: translateY(-2px);
    border-color: rgba(124, 58, 237, 0.38);
    box-shadow: 0 18px 36px rgba(92, 56, 139, 0.14);
    outline: none;
}

.hd-choice.is-active {
    border-color: rgba(124, 58, 237, 0.42);
    background:
        linear-gradient(145deg, rgba(14, 165, 233, 0.08), rgba(236, 72, 153, 0.1)),
        linear-gradient(145deg, rgba(251, 248, 255, 0.98), rgba(244, 236, 255, 0.96));
}

.hd-choice-icon {
    width: 2.65rem;
    height: 2.65rem;
    flex-shrink: 0;
    border-radius: 16px;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    color: #fff;
    background: linear-gradient(135deg, #7c3aed, #ec4899);
    box-shadow: 0 12px 24px rgba(96, 47, 122, 0.22);
}

.hd-choice-body {
    display: grid;
    gap: 0.25rem;
}

.hd-choice-body strong {
    font-size: 1rem;
    color: #5a2486;
}

.hd-choice-body span {
    color: #7a5a92;
    line-height: 1.45;
    font-size: 0.93rem;
}

.hd-detail-panel {
    border-radius: 26px;
    padding: 1.15rem 1.3rem;
    background: linear-gradient(160deg, rgba(93, 37, 154, 0.98), rgba(145, 38, 88, 0.96));
    color: #fdf7ff;
    box-shadow: 0 22px 45px rgba(67, 27, 92, 0.24);
}

.hd-detail {
    display: none;
}

.hd-detail.is-visible {
    display: block;
}

.hd-detail h3 {
    display: flex;
    align-items: center;
    gap: 0.55rem;
    margin: 0 0 0.85rem;
    font-size: 1.05rem;
    font-weight: 700;
    color: #fff;
}

.hd-detail p,
.hd-detail li {
    color: rgba(253, 247, 255, 0.96);
}

.hd-detail ul {
    margin: 0.75rem 0 0;
    padding-left: 1.1rem;
    display: grid;
    gap: 0.45rem;
}

body:is(html[data-theme="dark"], html.dark-mode, body.dark-mode, .dark-mode) .hd-choice {
    border-color: rgba(221, 214, 254, 0.18);
    background: linear-gradient(145deg, rgba(33, 17, 50, 0.98), rgba(52, 23, 68, 0.96));
    box-shadow: 0 18px 36px rgba(0, 0, 0, 0.28);
}

body:is(html[data-theme="dark"], html.dark-mode, body.dark-mode, .dark-mode) .hd-choice.is-active {
    background:
        linear-gradient(145deg, rgba(14, 165, 233, 0.16), rgba(236, 72, 153, 0.18)),
        linear-gradient(145deg, rgba(33, 17, 50, 0.98), rgba(52, 23, 68, 0.96));
    border-color: rgba(221, 214, 254, 0.34);
}

body:is(html[data-theme="dark"], html.dark-mode, body.dark-mode, .dark-mode) .hd-choice-body strong,
body:is(html[data-theme="dark"], html.dark-mode, body.dark-mode, .dark-mode) .hd-choice-body span {
    color: #f5f3ff;
}

body:is(html[data-theme="dark"], html.dark-mode, body.dark-mode, .dark-mode) .hd-detail-panel {
    background: linear-gradient(160deg, rgba(35, 13, 58, 0.98), rgba(69, 17, 44, 0.97));
}
CSS,
    'slides' => $headacheSlides,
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

    const initHeadacheInteractions = () => {
        initChoiceBlock('[data-hd-primary-root]', 'data-hd-primary', 'data-hd-primary-detail');
        initChoiceBlock('[data-hd-redflag-root]', 'data-hd-redflag', 'data-hd-redflag-detail');
        initChoiceBlock('[data-hd-phenotype-root]', 'data-hd-phenotype', 'data-hd-phenotype-detail');
    };

    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', initHeadacheInteractions, { once: true });
    } else {
        initHeadacheInteractions();
    }
})();
JS,
    'summary' => [
        'core_points' => [
            'Headache workup begins with red-flag screening, not with the pain score alone',
            'Thunderclap onset, meningitis syndrome, papilledema, age older than 50, pregnancy, and focal deficits all change the pathway',
            'Imaging and LP should answer specific high-risk questions',
            'Primary headache treatment still requires reassessment before discharge',
        ],
        'pearl_points' => [
            'The onset story is one of the most important pieces of the visit',
            'A normal neuro exam does not rule out SAH or meningitis',
            'Cluster headache patients are often restless, not quietly light-avoidant',
            'A safe headache discharge is a documented, defended decision',
        ],
        'callout_html' => 'Use the five-question quiz to lock in thunderclap CT logic, GCA clues, meningitis urgency, cluster recognition, and ED migraine treatment principles.',
    ],
    'quiz' => $quizData,
    'references' => [
        [
            'title' => 'Emergency Headache Evaluation',
            'icon' => 'fas fa-file-medical',
            'tone' => 'danger',
            'items' => [
                [
                    'text' => 'ACEP Clinical Policy: Adult Patients Presenting to the Emergency Department With Acute Headache',
                    'url' => 'https://www.acep.org/siteassets/sites/acep/media/clinical-policies/cp-headache.pdf',
                ],
                [
                    'text' => 'ACR Appropriateness Criteria Headache: 2022 Update',
                    'url' => 'https://pubmed.ncbi.nlm.nih.gov/37029971/',
                ],
            ],
        ],
        [
            'title' => 'Classification And Primary Headache Treatment',
            'icon' => 'fas fa-brain',
            'tone' => 'primary',
            'items' => [
                [
                    'text' => 'International Classification of Headache Disorders (ICHD-3)',
                    'url' => 'https://ichd-3.org/',
                ],
                [
                    'text' => 'American Headache Society 2025 Guideline Update for Acute Treatment of Migraine in the Emergency Department',
                    'url' => 'https://americanheadachesociety.org/research/library/2025-er-migraine-guidelines-provide-clear-direction-for-clinicians',
                ],
            ],
        ],
        [
            'title' => 'Infectious Secondary Headache',
            'icon' => 'fas fa-virus',
            'tone' => 'warning',
            'items' => [
                [
                    'text' => 'IDSA Clinical Practice Guidelines for the Management of Bacterial Meningitis',
                    'url' => 'https://www.idsociety.org/practice-guideline/bacterial-meningitis/',
                ],
            ],
        ],
    ],
    'completion_cards' => [
        [
            'icon' => 'fas fa-brain',
            'title' => 'Knowledge Acquired',
            'text' => 'You reinforced the highest-yield red flags, imaging logic, and dangerous secondary headache syndromes.',
        ],
        [
            'icon' => 'fas fa-user-md',
            'title' => 'Clinical Skills',
            'text' => 'You improved your focused history, exam, CT/LP decisions, and practical ED treatment approach for headache.',
        ],
        [
            'icon' => 'fas fa-award',
            'title' => 'Operational Readiness',
            'text' => 'You now have a stronger quick-reference framework for thunderclap headache, meningitis concern, and phenotype-based primary headache care.',
        ],
    ],
    'completion_message' => 'You have successfully completed the Headache course.',
];

require_once __DIR__ . '/../../includes/course_shell_renderer.php';
