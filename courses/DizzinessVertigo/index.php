<?php
/** @note PHP 8.4+ runtime target (EduBasic modernization) */
$dizzinessSlides = [
    [
        'nav_title' => 'Danger First',
        'title_html' => '<i class="fas fa-triangle-exclamation text-rose-100"></i> Dizziness Starts With Instability, Not With Fine Vestibular Labels',
        'subtitle' => 'The first branch is whether the patient is unstable, unable to walk safely, or showing stroke, bleed, or cardiac danger.',
        'heading_html' => '<i class="fas fa-bolt"></i> The opening question is whether this patient needs a resuscitation lens',
        'content_html' => 'Dizziness can hide posterior circulation stroke, arrhythmia, GI bleeding, sepsis, dissection, intoxication, and severe metabolic disease. The first steps are vital signs, glucose when indicated, ECG when presyncope or cardiogenic risk is plausible, gait safety, neurologic exam, and whether the patient can protect themselves from a fall while the workup begins.',
        'extra_html' => <<<'HTML'
<div class="grid-3 mt-6">
    <div class="icon-card">
        <i class="fas fa-heart-pulse"></i>
        <h3>Do Not Miss Instability</h3>
        <p>Syncope-like dizziness, hypotension, chest pain, hypoxia, or severe pallor shifts the case away from a pure vestibular pathway.</p>
    </div>
    <div class="icon-card">
        <i class="fas fa-person-walking"></i>
        <h3>Watch the Gait</h3>
        <p>Inability to stand or walk safely is a central red flag until the case proves otherwise.</p>
    </div>
    <div class="icon-card">
        <i class="fas fa-brain"></i>
        <h3>Stroke Still Counts</h3>
        <p>Dizziness with focal deficit, severe ataxia, or a central eye movement pattern deserves urgent stroke thinking.</p>
    </div>
</div>
HTML,
        'flashcards' => [
            [
                'tone' => 'danger',
                'front_eyebrow' => 'First priority',
                'front_title' => 'What is the first split in a dizzy patient?',
                'front_body' => 'Answer before flipping so your opening workflow stays disciplined.',
                'back_eyebrow' => 'Answer',
                'back_title' => 'Stable versus dangerous',
                'back_body' => 'Start with instability, stroke signs, gait failure, cardiogenic clues, and immediate safety, not symptom adjectives alone.',
            ],
        ],
        'pearl' => 'A patient who cannot safely sit, stand, or walk is not a casual vertigo workup.',
    ],
    [
        'nav_title' => 'Timing and Triggers',
        'title_html' => '<i class="fas fa-clock text-cyan-100"></i> Timing and Triggers Work Better Than Asking “What Do You Mean by Dizzy?”',
        'subtitle' => 'Modern emergency dizziness care organizes the case by pattern: acute vestibular syndrome, spontaneous episodic syndrome, or triggered episodic syndrome.',
        'heading_html' => '<i class="fas fa-diagram-project"></i> Pattern recognition keeps the differential useful and the testing focused',
        'content_html' => 'The Society for Academic Emergency Medicine GRACE-3 guideline recommends a timing-and-triggers framework rather than relying on symptom quality alone. Acute vestibular syndrome means continuous dizziness lasting longer than 24 hours. Spontaneous episodic vestibular syndrome means recurring episodes without a clear trigger. Triggered episodic vestibular syndrome means brief episodes reliably brought on by head movement or position change.',
        'extra_html' => <<<'HTML'
<div class="dv-interactive mt-6" data-dv-pattern-root>
    <div class="dv-interactive__intro">
        <p class="dv-interactive__eyebrow">Restore the old bedside sorter</p>
        <h3 class="dv-interactive__title">Tap the dizziness story first, then connect it to the modern syndrome pathway</h3>
        <p class="dv-interactive__copy">This keeps the old “what does the patient really mean by dizzy?” teaching, but ties it to the newer ED framework so the learner can move from symptom language to action.</p>
    </div>
    <div class="dv-choice-grid" role="tablist" aria-label="Dizziness type sorter">
        <button type="button" class="dv-choice is-active" data-dv-pattern="vertigo" aria-selected="true">
            <span class="dv-choice__label">Vertigo</span>
            <span class="dv-choice__sub">Room spinning or motion illusion</span>
        </button>
        <button type="button" class="dv-choice" data-dv-pattern="presyncope" aria-selected="false">
            <span class="dv-choice__label">Presyncope</span>
            <span class="dv-choice__sub">About to pass out</span>
        </button>
        <button type="button" class="dv-choice" data-dv-pattern="disequilibrium" aria-selected="false">
            <span class="dv-choice__label">Disequilibrium</span>
            <span class="dv-choice__sub">Off balance when standing or walking</span>
        </button>
        <button type="button" class="dv-choice" data-dv-pattern="lightheaded" aria-selected="false">
            <span class="dv-choice__label">Lightheadedness</span>
            <span class="dv-choice__sub">Vague floating or woozy feeling</span>
        </button>
    </div>
    <div class="dv-panel" data-dv-pattern-panel aria-live="polite">
            <div class="dv-panel__headline">
                <span class="dv-panel__pill">Vestibular story</span>
                <h4 class="dv-panel__title">Vertigo means an illusion of motion, not just “I feel bad.”</h4>
            </div>
            <p class="dv-panel__copy">True vertigo points you toward vestibular and central neurologic causes, but it does not automatically mean a benign ear diagnosis. The ED job is to decide whether the pattern is peripheral, central, or still dangerous.</p>
            <div class="dv-panel__grid">
                <div class="dv-panel__card">
                    <h4>High-yield first move</h4>
                    <p>Sort the pattern into AVS, spontaneous episodic, or triggered episodic before you choose tests.</p>
                </div>
                <div class="dv-panel__card">
                    <h4>Do not miss</h4>
                    <p>Posterior stroke, AICA ischemia, and cerebellar hemorrhage can all sound like isolated vertigo early on.</p>
                </div>
                <div class="dv-panel__card">
                    <h4>ED next step</h4>
                    <p>Check gait, eye movements, hearing pattern when relevant, and whether the story fits BPPV, neuritis, or a central syndrome.</p>
                </div>
            </div>
        </div>
    <div class="grid-3 mt-6">
        <div class="card">
            <h3 style="font-weight: 700; margin-bottom: 0.75rem;">AVS</h3>
            <p style="margin: 0;">Persistent continuous dizziness or vertigo, often with nausea, nystagmus, head-motion intolerance, and gait difficulty.</p>
        </div>
        <div class="card">
            <h3 style="font-weight: 700; margin-bottom: 0.75rem;">s-EVS</h3>
            <p style="margin: 0;">Self-limited spontaneous episodes that raise concern for vestibular migraine, Meniere disease, or posterior circulation TIA.</p>
        </div>
        <div class="card">
            <h3 style="font-weight: 700; margin-bottom: 0.75rem;">t-EVS</h3>
            <p style="margin: 0;">Brief triggered episodes, especially with head movement or rolling in bed, that fit posterior canal BPPV when the exam matches.</p>
        </div>
    </div>
</div>
HTML,
        'micro_check' => [
            'tone' => 'primary',
            'eyebrow' => 'Pattern recognition',
            'title' => 'Quick Syndrome Sort',
            'prompt' => 'A patient has continuous vertigo, nausea, and gait difficulty for the last 30 hours. Which pattern fits best?',
            'options' => [
                'A' => 'Acute vestibular syndrome',
                'B' => 'Triggered episodic vestibular syndrome',
                'C' => 'Spontaneous episodic vestibular syndrome',
                'D' => 'Only a psychiatric syndrome',
            ],
            'answer' => 'A',
            'explanation' => 'Continuous symptoms lasting longer than 24 hours fit acute vestibular syndrome.',
            'success_message' => 'Correct. This is the AVS branch.',
            'failure_message' => 'Use duration and trigger pattern first, not the adjective “spinning.”',
        ],
        'pearl' => 'The symptom adjective matters less than whether the dizziness is continuous, spontaneous episodic, or triggered.',
    ],
    [
        'nav_title' => 'AVS Bedside Exam',
        'title_html' => '<i class="fas fa-eye text-indigo-100"></i> In Acute Vestibular Syndrome, Bedside Eye Findings Matter More Than a Reflex CT',
        'subtitle' => 'GRACE-3 strongly favors trained bedside examination over routine first-line imaging in the right AVS patient.',
        'heading_html' => '<i class="fas fa-wave-square"></i> Use HINTS only when the syndrome fits and the examiner is trained',
        'content_html' => 'In acute vestibular syndrome with nystagmus, a trained clinician should use HINTS to distinguish central from peripheral causes, and should also assess hearing. In AVS without nystagmus, severity of gait unsteadiness becomes an important discriminator. GRACE-3 recommends against routine non-contrast CT or CTA in AVS and also against routine first-line MRI or MRA if a trained HINTS examiner is available; MRI or MRA becomes appropriate when the bedside exam is central or equivocal.',
        'extra_html' => <<<'HTML'
<div class="card mt-6" style="border-left: 4px solid var(--primary);">
    <h3 style="font-weight: 700; margin-bottom: 1rem;"><i class="fas fa-check-double"></i> Safe HINTS framing</h3>
    <ul class="space-y-2">
        <li>Only apply it in a true acute vestibular syndrome patient, not in every dizzy patient</li>
        <li>Use it only if the examiner is trained in bedside eye movement assessment</li>
        <li>If the result is central or equivocal, escalate to MRI or MRA rather than talking yourself into reassurance</li>
        <li>If the patient has severe gait failure or additional neurologic signs, central causes stay high risk</li>
    </ul>
</div>
HTML,
        'flashcards' => [
            [
                'tone' => 'warning',
                'front_eyebrow' => 'HINTS caveat',
                'front_title' => 'When is HINTS appropriate?',
                'front_body' => 'Do not use it as a generic dizziness shortcut.',
                'back_eyebrow' => 'Answer',
                'back_title' => 'Only in true AVS and only by a trained examiner',
                'back_body' => 'A mismatched syndrome or untrained exam turns HINTS into false reassurance rather than protection.',
            ],
        ],
        'pearl' => 'HINTS is powerful in the right hands and dangerous in the wrong context.',
    ],
    [
        'nav_title' => 'Stroke Red Flags',
        'title_html' => '<i class="fas fa-burst text-rose-100"></i> Posterior Circulation Stroke Can Present as “Just Vertigo,” So Red Flags Need a High Voice',
        'subtitle' => 'Isolated dizziness does not guarantee a benign vestibular diagnosis.',
        'heading_html' => '<i class="fas fa-triangle-exclamation"></i> Posterior circulation danger is usually missed by underestimating the neurologic story',
        'content_html' => 'Posterior circulation stroke can present with isolated dizziness or vertigo, especially early. Severe gait instability, inability to walk, focal neurologic findings, new headache or neck pain, central or equivocal HINTS, skew deviation, severe truncal ataxia, dysarthria, diplopia, hearing loss in the wrong pattern, or vascular risk factors should keep the stroke pathway open. A recent 2024 Annals review also emphasizes that transient isolated dizziness can represent posterior circulation TIA.',
        'extra_html' => <<<'HTML'
<div class="dv-interactive mt-6" data-dv-flag-root>
    <div class="dv-interactive__intro">
        <p class="dv-interactive__eyebrow dv-interactive__eyebrow--danger">Bring back the old red-flag drill</p>
        <h3 class="dv-interactive__title">Tap the dangerous branch that fits the story and see what should change immediately</h3>
        <p class="dv-interactive__copy">This restores the old high-yield danger teaching: stroke, hemorrhage, dissection, and cardiac presyncope deserve very different next moves even when the complaint is simply “dizzy.”</p>
    </div>
    <div class="dv-choice-grid dv-choice-grid--danger" role="tablist" aria-label="Dizziness red flags">
        <button type="button" class="dv-choice dv-choice--danger is-active" data-dv-flag="stroke" aria-selected="true">
            <span class="dv-choice__label">Stroke / TIA</span>
            <span class="dv-choice__sub">Central eye signs, unsafe gait, focality</span>
        </button>
        <button type="button" class="dv-choice dv-choice--danger" data-dv-flag="hemorrhage" aria-selected="false">
            <span class="dv-choice__label">Hemorrhage</span>
            <span class="dv-choice__sub">Headache, vomiting, rapid decline</span>
        </button>
        <button type="button" class="dv-choice dv-choice--danger" data-dv-flag="dissection" aria-selected="false">
            <span class="dv-choice__label">Dissection</span>
            <span class="dv-choice__sub">Neck pain, younger stroke-risk trap</span>
        </button>
        <button type="button" class="dv-choice dv-choice--danger" data-dv-flag="cardiac" aria-selected="false">
            <span class="dv-choice__label">Cardiac / Presyncope</span>
            <span class="dv-choice__sub">Arrhythmia, exertional collapse, perfusion risk</span>
        </button>
    </div>
    <div class="dv-panel dv-panel--danger" data-dv-flag-panel aria-live="polite">
            <div class="dv-panel__headline">
                <span class="dv-panel__pill">Posterior circulation branch</span>
                <h4 class="dv-panel__title">Stroke and TIA stay live when the bedside story feels central.</h4>
            </div>
            <p class="dv-panel__copy">Continuous vertigo, severe gait failure, dysarthria, diplopia, skew, limb ataxia, new hearing loss in the wrong pattern, or a central/equivocal trained HINTS result should keep posterior circulation stroke open.</p>
            <div class="dv-panel__grid">
                <div class="dv-panel__card">
                    <h4>High-yield first move</h4>
                    <p>Escalate to a stroke-focused pathway and do not let a normal CT close the case.</p>
                </div>
                <div class="dv-panel__card">
                    <h4>Do not miss</h4>
                    <p>Transient isolated dizziness can still represent posterior circulation TIA, especially when the vascular story is believable.</p>
                </div>
                <div class="dv-panel__card">
                    <h4>ED next step</h4>
                    <p>Use MRI or vascular imaging when the central branch remains open, and keep the bedside exam honest instead of reassuring yourself too early.</p>
                </div>
            </div>
        </div>
    <div class="grid-2 mt-6">
        <div class="card" style="border-left: 4px solid var(--danger);">
            <h3 style="font-weight: 700; margin-bottom: 0.75rem;">Think Stroke / TIA</h3>
            <ul class="space-y-2">
                <li>Central or equivocal bedside eye findings</li>
                <li>Severe gait or truncal ataxia</li>
                <li>Diplopia, dysarthria, limb ataxia, weakness, sensory change</li>
                <li>New headache, neck pain, or dissection concern</li>
            </ul>
        </div>
        <div class="card" style="border-left: 4px solid var(--warning);">
            <h3 style="font-weight: 700; margin-bottom: 0.75rem;">Do Not Over-Reassure</h3>
            <ul class="space-y-2">
                <li>A normal CT does not rule out posterior circulation ischemia</li>
                <li>Transient dizziness episodes can still be vascular</li>
                <li>Older age and vascular risk raise the stakes, but younger dissection patients can stroke too</li>
            </ul>
        </div>
    </div>
</div>
HTML,
        'micro_check' => [
            'tone' => 'danger',
            'eyebrow' => 'Stroke branch',
            'title' => 'Quick Posterior Stroke Decision',
            'prompt' => 'Which dizzy patient should keep posterior circulation stroke high on the list?',
            'options' => [
                'A' => 'Brief vertigo only when rolling in bed with a classic positive Dix-Hallpike',
                'B' => 'Continuous vertigo with inability to walk and a central or equivocal bedside eye exam',
                'C' => 'Mild lightheadedness after skipping lunch',
                'D' => 'Anxiety symptoms with a normal neurologic exam and normal gait',
            ],
            'answer' => 'B',
            'explanation' => 'Continuous vertigo plus severe gait impairment and central or equivocal exam findings should be treated as a stroke workup until proven otherwise.',
            'success_message' => 'Correct. That patient belongs in a stroke-focused pathway.',
            'failure_message' => 'Look for the patient with continuous symptoms, bad gait, and central bedside findings.',
        ],
        'pearl' => 'If the gait scares you, the stroke pathway should still be open.',
    ],
    [
        'nav_title' => 'Triggered Vertigo',
        'title_html' => '<i class="fas fa-arrows-rotate text-emerald-100"></i> Triggered Episodic Vertigo Needs a Positional Exam, Not an Automatic Brain Scan',
        'subtitle' => 'A short, clearly positional syndrome belongs in a Dix-Hallpike and maneuver pathway when the rest of the story fits.',
        'heading_html' => '<i class="fas fa-bed"></i> Posterior canal BPPV is diagnosed at the bedside and treated at the bedside',
        'content_html' => 'For triggered episodic vestibular syndrome, GRACE-3 recommends the Dix-Hallpike test to diagnose posterior canal BPPV. In patients with a positive Dix-Hallpike that fits posterior canal BPPV, routine CT, CTA, MRI, or MRA is not recommended. The AAO-HNS BPPV guideline emphasizes reducing inappropriate imaging and vestibular-suppressant overuse, while increasing the use of therapeutic repositioning maneuvers such as Epley.',
        'extra_html' => <<<'HTML'
<div class="grid-3 mt-6">
    <div class="icon-card">
        <i class="fas fa-bed"></i>
        <h3>Dix-Hallpike</h3>
        <p>Use it when symptoms are brief, clearly positional, and the patient is not telling a stroke story.</p>
    </div>
    <div class="icon-card">
        <i class="fas fa-hand-sparkles"></i>
        <h3>Epley</h3>
        <p>Posterior canal BPPV is treated, not merely labeled. A successful repositioning maneuver is part of the care plan.</p>
    </div>
    <div class="icon-card">
        <i class="fas fa-ban"></i>
        <h3>Avoid Routine Imaging</h3>
        <p>Classic posterior canal BPPV with a matching bedside exam does not need reflex brain imaging.</p>
    </div>
</div>
HTML,
        'flashcards' => [
            [
                'tone' => 'success',
                'front_eyebrow' => 'BPPV pearl',
                'front_title' => 'Best bedside treatment for posterior canal BPPV?',
                'front_body' => 'Think action, not just diagnosis.',
                'back_eyebrow' => 'Answer',
                'back_title' => 'Epley maneuver',
                'back_body' => 'A positive Dix-Hallpike with a fitting posterior canal BPPV story should lead to therapeutic repositioning rather than routine imaging.',
            ],
        ],
        'pearl' => 'A positive positional test should move you toward treatment, not toward unnecessary imaging.',
    ],
    [
        'nav_title' => 'Spontaneous Episodes',
        'title_html' => '<i class="fas fa-bell text-sky-100"></i> Spontaneous Episodic Dizziness Needs You to Separate Migraine and Meniere From Vascular Events',
        'subtitle' => 'Episodes without a clear trigger can be benign, but they can also be TIA.',
        'heading_html' => '<i class="fas fa-route"></i> The spontaneous episodic branch depends on the whole neurologic and vascular story',
        'content_html' => 'In spontaneous episodic vestibular syndrome, the history and exam should emphasize cranial nerves, visual fields, eye movements, limb coordination, and gait. GRACE-3 recommends against CT for distinguishing central from peripheral causes in this setting. If TIA is a real concern, CTA or MRA should be used to evaluate large vessel pathology. Vestibular migraine and Meniere disease remain common nonvascular diagnoses, but the job is to avoid mistaking a transient vascular event for a benign dizziness syndrome.',
        'extra_html' => <<<'HTML'
<div class="card mt-6" style="border-top: 4px solid var(--info);">
    <h3 style="font-weight: 700; margin-bottom: 1rem;"><i class="fas fa-list-check"></i> Questions that move the branch</h3>
    <ul class="space-y-2">
        <li>Are the episodes spontaneous or clearly positional?</li>
        <li>Was there focal neurologic change, diplopia, dysarthria, or gait collapse during the episode?</li>
        <li>Does the patient have migraine history, fluctuating hearing symptoms, or vascular risk?</li>
        <li>Is the neurologic exam and gait truly normal now, or just briefly improved?</li>
    </ul>
</div>
HTML,
        'flashcards' => [
            [
                'tone' => 'primary',
                'front_eyebrow' => 'Recall',
                'front_title' => 'Spontaneous Episodes',
                'front_body' => 'Is self-limited dizziness automatically benign?',
                'back_eyebrow' => 'Pearl',
                'back_title' => 'Remember',
                'back_body' => 'Self-limited dizziness is not automatically benign if the vascular story is plausible.',
            ],
        ],
        'pearl' => 'Self-limited dizziness is not automatically benign if the vascular story is plausible.',
    ],
    [
        'nav_title' => 'Imaging Choices',
        'title_html' => '<i class="fas fa-camera text-violet-100"></i> Imaging Should Follow the Syndrome and the Risk, Not the Clinician’s Anxiety',
        'subtitle' => 'Routine CT for dizziness has low yield in many vestibular patterns, but imaging matters when the central branch stays open.',
        'heading_html' => '<i class="fas fa-magnifying-glass-chart"></i> The safest imaging strategy is targeted, not indiscriminate',
        'content_html' => 'The 2024 ACR Appropriateness Criteria update supports imaging choices based on definable dizziness variants rather than vague symptom labels. Routine CT is low yield in many isolated vestibular presentations, especially classic BPPV and well-matched peripheral AVS, but MRI or vascular imaging becomes important when bedside findings are central, stroke or TIA remains plausible, or dissection or hemorrhage is being considered.',
        'extra_html' => <<<'HTML'
<div class="grid-2 mt-6">
    <div class="card">
        <h3 style="font-weight: 700; margin-bottom: 0.75rem;">Usually Low Yield</h3>
        <ul class="space-y-2">
            <li>Routine CT for classic posterior canal BPPV</li>
            <li>Routine CT for well-matched peripheral AVS</li>
            <li>Imaging ordered only because the symptom sounds dramatic</li>
        </ul>
    </div>
    <div class="card">
        <h3 style="font-weight: 700; margin-bottom: 0.75rem;">Imaging Becomes Important</h3>
        <ul class="space-y-2">
            <li>Central or equivocal HINTS in a trained exam</li>
            <li>Posterior circulation TIA or stroke concern</li>
            <li>Dissection, hemorrhage, focal deficit, or severe atypical headache</li>
        </ul>
    </div>
</div>
HTML,
        'micro_check' => [
            'tone' => 'warning',
            'eyebrow' => 'Imaging logic',
            'title' => 'Quick Imaging Decision',
            'prompt' => 'Which dizziness presentation most clearly supports targeted MRI or vascular imaging rather than reassurance alone?',
            'options' => [
                'A' => 'Classic positional vertigo with a positive Dix-Hallpike and no other red flags',
                'B' => 'AVS with a central or equivocal trained bedside eye exam',
                'C' => 'Single brief dizzy spell after standing up too quickly',
                'D' => 'Mild chronic imbalance with no acute change',
            ],
            'answer' => 'B',
            'explanation' => 'A central or equivocal bedside exam in true AVS should push toward MRI or vascular imaging for a central cause.',
            'success_message' => 'Correct. That bedside result is not a reassurance signal.',
            'failure_message' => 'Look for the AVS patient whose bedside exam fails to support a peripheral story.',
        ],
        'flashcards' => [
            [
                'tone' => 'info',
                'front_eyebrow' => 'Recall',
                'front_title' => 'Imaging Choices',
                'front_body' => 'What question should imaging answer in dizziness?',
                'back_eyebrow' => 'Pearl',
                'back_title' => 'Remember',
                'back_body' => 'Imaging should answer an active central question, not compensate for a missing clinical framework.',
            ],
        ],
        'pearl' => 'Imaging should answer an active central question, not compensate for a missing clinical framework.',
    ],
    [
        'nav_title' => 'Vestibular Neuritis',
        'title_html' => '<i class="fas fa-ear-listen text-amber-100"></i> Vestibular Neuritis Is Common, but the Diagnosis Is Safe Only After the Central Branch Shrinks',
        'subtitle' => 'Short-term steroids are a shared decision, not a mandatory emergency prescription.',
        'heading_html' => '<i class="fas fa-prescription-bottle-medical"></i> Treat symptoms, protect mobility, and avoid overstating certainty',
        'content_html' => 'When the story fits a peripheral acute vestibular syndrome and the bedside exam supports it, vestibular neuritis becomes a leading diagnosis. GRACE-3 recommends shared decision-making about short-term steroids within the first three days of symptoms because the supporting evidence is low certainty. Rescue antiemetics or vestibular suppressants can help briefly, but prolonged use may slow vestibular compensation and should not become the whole plan.',
        'extra_html' => <<<'HTML'
<div class="grid-3 mt-6">
    <div class="card">
        <h3 style="font-weight: 700; margin-bottom: 0.75rem;">What Fits</h3>
        <p style="margin: 0;">Continuous vertigo, nausea, head-motion intolerance, peripheral bedside findings, and no better central explanation.</p>
    </div>
    <div class="card">
        <h3 style="font-weight: 700; margin-bottom: 0.75rem;">What Helps</h3>
        <p style="margin: 0;">Hydration, nausea control, short-term symptom rescue, mobility guidance, and follow-up if recovery drags.</p>
    </div>
    <div class="card">
        <h3 style="font-weight: 700; margin-bottom: 0.75rem;">What Not To Do</h3>
        <p style="margin: 0;">Do not let a presumed neuritis label cancel central reassessment when the exam or course becomes atypical.</p>
    </div>
</div>
HTML,
        'flashcards' => [
            [
                'tone' => 'warning',
                'front_eyebrow' => 'Recall',
                'front_title' => 'Vestibular Neuritis',
                'front_body' => 'Is vestibular neuritis a diagnosis of exclusion?',
                'back_eyebrow' => 'Pearl',
                'back_title' => 'Remember',
                'back_body' => 'Vestibular neuritis is a positive peripheral diagnosis, not the name we give undifferentiated dizziness.',
            ],
        ],
        'pearl' => 'Vestibular neuritis is a positive peripheral diagnosis, not the name we give undifferentiated dizziness.',
    ],
    [
        'nav_title' => 'Non-Vestibular Mimics',
        'title_html' => '<i class="fas fa-heart text-red-100"></i> Many “Dizzy” Patients Are Not Vestibular At All',
        'subtitle' => 'Presyncope, arrhythmia, orthostasis, anemia, hypoglycemia, medication effects, and anxiety all live outside the vestibular box.',
        'heading_html' => '<i class="fas fa-stethoscope"></i> A safe dizziness approach still checks the non-neuro front door',
        'content_html' => 'Not every dizzy patient belongs in the vestibular syndromes. Presyncope should trigger cardiovascular thinking with ECG and hemodynamic assessment. Orthostatic symptoms, dehydration, bleeding, medication effects, anemia, hypoglycemia, panic, or toxic exposure may explain the complaint better than any inner-ear diagnosis. That is why the first branch starts with stability and why the history should ask about chest pain, palpitations, dyspnea, bleeding, diarrhea, and medication change.',
        'extra_html' => <<<'HTML'
<div class="card mt-6" style="border-left: 4px solid var(--danger);">
    <h3 style="font-weight: 700; margin-bottom: 1rem;"><i class="fas fa-heart-pulse"></i> Non-vestibular clues</h3>
    <ul class="space-y-2">
        <li>Palpitations, exertional near-syncope, chest pain, or ECG abnormality</li>
        <li>GI bleeding, severe dehydration, or orthostatic symptoms</li>
        <li>Medication changes, intoxication, hypoglycemia, or toxic exposure</li>
        <li>Chronic disequilibrium from neuropathy, vision loss, or parkinsonism rather than acute vertigo</li>
    </ul>
</div>
HTML,
        'flashcards' => [
            [
                'tone' => 'success',
                'front_eyebrow' => 'Recall',
                'front_title' => 'Non-Vestibular Mimics',
                'front_body' => 'When should you leave the “vertigo workup” lane?',
                'back_eyebrow' => 'Pearl',
                'back_title' => 'Remember',
                'back_body' => 'If the story sounds like presyncope, do not trap the patient in a vertigo workup.',
            ],
        ],
        'pearl' => 'If the story sounds like presyncope, do not trap the patient in a vertigo workup.',
    ],
    [
        'nav_title' => 'Disposition',
        'title_html' => '<i class="fas fa-door-open text-emerald-100"></i> Disposition Depends on Residual Risk, Safe Ambulation, and Diagnostic Honesty',
        'subtitle' => 'The goal is not to make every dizzy patient “look fine,” but to know who is safe to leave.',
        'heading_html' => '<i class="fas fa-clipboard-check"></i> Discharge requires a believable benign diagnosis and a stable functional exam',
        'content_html' => 'Safe discharge usually requires stable vitals, safe ambulation, a convincing benign diagnosis such as posterior canal BPPV or a peripheral syndrome with reassuring expert bedside findings, symptom control, and a follow-up plan. Admission or observation is more appropriate when the gait is unsafe, the diagnosis remains uncertain, a central cause still lives, the patient has recurrent high-risk episodes, or comorbidity makes home failure likely.',
        'extra_html' => <<<'HTML'
<div class="grid-2 mt-6">
    <div class="card" style="border-left: 4px solid var(--success);">
        <h3 style="font-weight: 700; margin-bottom: 0.75rem;">Safer Discharge</h3>
        <ul class="space-y-2">
            <li>Stable vitals and safe gait</li>
            <li>Diagnosis matches the syndrome and bedside exam</li>
            <li>Symptoms controlled enough for home function</li>
            <li>Clear return precautions and follow-up</li>
        </ul>
    </div>
    <div class="card" style="border-left: 4px solid var(--warning);">
        <h3 style="font-weight: 700; margin-bottom: 0.75rem;">Observation / Admission</h3>
        <ul class="space-y-2">
            <li>Unsafe ambulation or persistent severe vomiting</li>
            <li>Central cause not convincingly excluded</li>
            <li>Recurrent spontaneous episodes with vascular concern</li>
            <li>Frailty, anticoagulation, or home support concerns</li>
        </ul>
    </div>
</div>
HTML,
        'flashcards' => [
            [
                'tone' => 'primary',
                'front_eyebrow' => 'Recall',
                'front_title' => 'Disposition',
                'front_body' => 'Can you discharge unresolved gait danger with a reassuring speech?',
                'back_eyebrow' => 'Pearl',
                'back_title' => 'Remember',
                'back_body' => 'A patient with unresolved gait danger is not ready for a reassuring discharge speech.',
            ],
        ],
        'pearl' => 'A patient with unresolved gait danger is not ready for a reassuring discharge speech.',
    ],
];

$quizData = [
    [
        'q' => 'Which framework is most useful for emergency dizziness evaluation?',
        'opts' => [
            'A' => 'Symptom adjective alone',
            'B' => 'Timing, triggers, and associated exam findings',
            'C' => 'Imaging every dizzy patient first',
            'D' => 'Diagnosing anxiety before examination',
        ],
        'ans' => 'B',
        'exp' => 'Current guidance favors timing, triggers, and associated findings over asking only what the dizziness “feels like.”',
    ],
    [
        'q' => 'In a true AVS patient with nystagmus, what does GRACE-3 support when an examiner is trained?',
        'opts' => [
            'A' => 'Routine CT for everyone',
            'B' => 'Routine CTA for everyone',
            'C' => 'HINTS plus hearing assessment',
            'D' => 'No examination at all',
        ],
        'ans' => 'C',
        'exp' => 'In AVS with nystagmus, trained clinicians should use HINTS and assess hearing rather than reflexively ordering routine CT or CTA.',
    ],
    [
        'q' => 'Which bedside test is recommended for suspected posterior canal BPPV in triggered episodic vertigo?',
        'opts' => [
            'A' => 'Dix-Hallpike',
            'B' => 'Romberg only',
            'C' => 'Lumbar puncture',
            'D' => 'Carotid massage',
        ],
        'ans' => 'A',
        'exp' => 'Dix-Hallpike is the recommended bedside diagnostic test for posterior canal BPPV when the syndrome fits.',
    ],
    [
        'q' => 'Which finding should most strongly keep posterior circulation stroke high on the list?',
        'opts' => [
            'A' => 'Classic positive Dix-Hallpike with brief positional episodes only',
            'B' => 'Continuous vertigo with severe gait unsteadiness and central eye findings',
            'C' => 'Lightheadedness after standing in the heat',
            'D' => 'Mild chronic imbalance with no acute change',
        ],
        'ans' => 'B',
        'exp' => 'Continuous symptoms plus severe gait difficulty and central or equivocal eye findings should trigger a stroke-focused workup.',
    ],
    [
        'q' => 'What is the preferred bedside treatment for posterior canal BPPV after a positive matching exam?',
        'opts' => [
            'A' => 'Long-term vestibular suppressants',
            'B' => 'Epley maneuver',
            'C' => 'Routine MRI',
            'D' => 'Observation only',
        ],
        'ans' => 'B',
        'exp' => 'Posterior canal BPPV should be treated with a therapeutic repositioning maneuver such as Epley.',
    ],
];

$courseConfig = [
    'title' => 'Emergency Dizziness & Vertigo Evaluation',
    'subtitle' => 'Timing and Triggers, Bedside Eye Findings, Posterior Stroke Red Flags, BPPV, Imaging, and Safe Disposition',
    'author' => 'AAliMD',
    'year' => '2026',
    'theme' => 'theme-dizziness-vertigo.css',
    'estimated_minutes' => 22,
    'inline_style' => <<<'CSS'
.dv-interactive {
    margin-top: 1.5rem;
    padding: 1.35rem;
    border: 1px solid rgba(96, 165, 250, 0.18);
    border-radius: 1.4rem;
    background:
        radial-gradient(circle at top left, rgba(56, 189, 248, 0.18), transparent 38%),
        linear-gradient(145deg, rgba(255, 255, 255, 0.92), rgba(241, 245, 249, 0.96));
    box-shadow: 0 18px 40px rgba(15, 23, 42, 0.08);
}

:is(html[data-theme="dark"], html.dark-mode, body.dark-mode, .dark-mode) .dv-interactive {
    border-color: rgba(56, 189, 248, 0.2);
    background:
        radial-gradient(circle at top left, rgba(14, 165, 233, 0.18), transparent 38%),
        linear-gradient(145deg, rgba(15, 23, 42, 0.94), rgba(30, 41, 59, 0.96));
    box-shadow: 0 20px 40px rgba(2, 6, 23, 0.45);
}

.dv-interactive__intro {
    margin-bottom: 1rem;
}

.dv-interactive__eyebrow {
    margin: 0 0 0.4rem;
    font-size: 0.78rem;
    letter-spacing: 0.12em;
    text-transform: uppercase;
    font-weight: 800;
    color: #0f766e;
}

.dv-interactive__eyebrow--danger {
    color: #be123c;
}

:is(html[data-theme="dark"], html.dark-mode, body.dark-mode, .dark-mode) .dv-interactive__eyebrow {
    color: #5eead4;
}

:is(html[data-theme="dark"], html.dark-mode, body.dark-mode, .dark-mode) .dv-interactive__eyebrow--danger {
    color: #fda4af;
}

.dv-interactive__title {
    margin: 0 0 0.5rem;
    font-size: 1.15rem;
    font-weight: 800;
    color: var(--text-primary);
}

.dv-interactive__copy {
    margin: 0;
    color: var(--text-secondary);
    line-height: 1.7;
}

.dv-choice-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(180px, 1fr));
    gap: 0.9rem;
    margin-top: 1.15rem;
}

.dv-choice {
    appearance: none;
    border: 1px solid rgba(37, 99, 235, 0.16);
    border-radius: 1.15rem;
    background: rgba(255, 255, 255, 0.84);
    padding: 1rem 1rem 0.95rem;
    text-align: left;
    cursor: pointer;
    transition: transform 0.18s ease, box-shadow 0.18s ease, border-color 0.18s ease, background 0.18s ease;
    box-shadow: 0 10px 24px rgba(37, 99, 235, 0.08);
}

.dv-choice:hover,
.dv-choice:focus-visible {
    transform: translateY(-2px);
    border-color: rgba(37, 99, 235, 0.34);
    box-shadow: 0 18px 30px rgba(37, 99, 235, 0.14);
    outline: none;
}

.dv-choice.is-active {
    border-color: rgba(8, 145, 178, 0.55);
    background: linear-gradient(135deg, rgba(14, 165, 233, 0.12), rgba(16, 185, 129, 0.12));
    box-shadow: 0 18px 34px rgba(8, 145, 178, 0.16);
}

.dv-choice--danger {
    border-color: rgba(225, 29, 72, 0.16);
    box-shadow: 0 10px 24px rgba(190, 24, 93, 0.08);
}

.dv-choice--danger:hover,
.dv-choice--danger:focus-visible {
    border-color: rgba(225, 29, 72, 0.34);
    box-shadow: 0 18px 30px rgba(190, 24, 93, 0.14);
}

.dv-choice--danger.is-active {
    border-color: rgba(190, 24, 93, 0.5);
    background: linear-gradient(135deg, rgba(251, 113, 133, 0.12), rgba(251, 191, 36, 0.12));
    box-shadow: 0 18px 34px rgba(190, 24, 93, 0.16);
}

:is(html[data-theme="dark"], html.dark-mode, body.dark-mode, .dark-mode) .dv-choice {
    background: rgba(15, 23, 42, 0.78);
    border-color: rgba(96, 165, 250, 0.2);
    box-shadow: 0 16px 28px rgba(2, 6, 23, 0.4);
}

:is(html[data-theme="dark"], html.dark-mode, body.dark-mode, .dark-mode) .dv-choice.is-active {
    background: linear-gradient(135deg, rgba(14, 165, 233, 0.24), rgba(16, 185, 129, 0.2));
}

:is(html[data-theme="dark"], html.dark-mode, body.dark-mode, .dark-mode) .dv-choice--danger.is-active {
    background: linear-gradient(135deg, rgba(244, 63, 94, 0.22), rgba(251, 191, 36, 0.18));
}

.dv-choice__label {
    display: block;
    font-weight: 800;
    color: var(--text-primary);
    margin-bottom: 0.25rem;
}

.dv-choice__sub {
    display: block;
    font-size: 0.92rem;
    line-height: 1.45;
    color: var(--text-secondary);
}

.dv-panel {
    margin-top: 1rem;
    padding: 1.1rem 1.15rem;
    border-radius: 1.2rem;
    border: 1px solid rgba(8, 145, 178, 0.16);
    background: rgba(248, 250, 252, 0.92);
}

.dv-panel--danger {
    border-color: rgba(190, 24, 93, 0.18);
}

:is(html[data-theme="dark"], html.dark-mode, body.dark-mode, .dark-mode) .dv-panel {
    background: rgba(15, 23, 42, 0.9);
}

.dv-panel__headline {
    display: flex;
    flex-wrap: wrap;
    align-items: center;
    gap: 0.7rem;
    margin-bottom: 0.9rem;
}

.dv-panel__title {
    margin: 0;
    font-size: 1.08rem;
    font-weight: 800;
    color: var(--text-primary);
}

.dv-panel__pill {
    display: inline-flex;
    align-items: center;
    padding: 0.33rem 0.65rem;
    border-radius: 999px;
    font-size: 0.78rem;
    font-weight: 700;
    background: rgba(14, 165, 233, 0.12);
    color: #0f766e;
}

.dv-panel--danger .dv-panel__pill {
    background: rgba(251, 113, 133, 0.14);
    color: #be123c;
}

:is(html[data-theme="dark"], html.dark-mode, body.dark-mode, .dark-mode) .dv-panel__pill {
    color: #99f6e4;
}

:is(html[data-theme="dark"], html.dark-mode, body.dark-mode, .dark-mode) .dv-panel--danger .dv-panel__pill {
    color: #fecdd3;
}

.dv-panel__copy {
    margin: 0 0 0.9rem;
    color: var(--text-secondary);
    line-height: 1.75;
}

.dv-panel__grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(180px, 1fr));
    gap: 0.9rem;
}

.dv-panel__card {
    padding: 0.9rem;
    border-radius: 1rem;
    background: rgba(255, 255, 255, 0.72);
    border: 1px solid rgba(148, 163, 184, 0.2);
}

:is(html[data-theme="dark"], html.dark-mode, body.dark-mode, .dark-mode) .dv-panel__card {
    background: rgba(30, 41, 59, 0.82);
    border-color: rgba(148, 163, 184, 0.14);
}

.dv-panel__card h4 {
    margin: 0 0 0.45rem;
    font-size: 0.86rem;
    letter-spacing: 0.08em;
    text-transform: uppercase;
    font-weight: 800;
    color: var(--text-secondary);
}

.dv-panel__card p,
.dv-panel__card ul {
    margin: 0;
    color: var(--text-primary);
    line-height: 1.65;
}

.dv-panel__card ul {
    padding-left: 1.1rem;
}

@media (max-width: 720px) {
    .dv-choice-grid,
    .dv-panel__grid {
        grid-template-columns: 1fr;
    }
}
CSS,
    'hero' => [
        'icon' => 'fas fa-compass-drafting',
        'eyebrow' => 'High-Yield Neuro Front Door',
        'title' => 'Dizziness gets safer when we sort the syndrome early, respect stroke red flags, and stop ordering reflex low-yield imaging.',
        'description' => 'This shell course teaches a modern emergency approach to dizziness and vertigo: instability first, timing and triggers, AVS bedside assessment, posterior circulation danger, BPPV, targeted imaging, vestibular neuritis, non-vestibular mimics, and disposition.',
        'highlights' => [
            ['icon' => 'fas fa-book-open', 'title' => count($dizzinessSlides) . ' Learning Slides', 'text' => 'From danger-first triage to final disposition'],
            ['icon' => 'fas fa-route', 'title' => 'Pattern First', 'text' => 'AVS, spontaneous episodic, and triggered episodic pathways'],
            ['icon' => 'fas fa-clipboard-check', 'title' => count($quizData) . ' Quiz Questions', 'text' => 'Rapid retention on HINTS, BPPV, stroke, and imaging logic'],
        ],
        'callout_title' => 'Clinical Theme',
        'callout_html' => 'Use this course as the symptom-first ED map for dizziness and vertigo. It is designed to reduce missed stroke and reduce low-yield imaging at the same time.',
    ],
    'objectives' => [
        [
            'title' => 'Knowledge Goals',
            'icon' => 'fas fa-brain',
            'items' => [
                'Separate dizziness syndromes using timing, triggers, and associated findings rather than symptom adjectives alone',
                'Recognize when central causes remain high risk despite a common peripheral-looking complaint',
                'Choose bedside testing, imaging, and BPPV treatment more deliberately using current guidance',
            ],
        ],
        [
            'title' => 'Clinical Skills',
            'icon' => 'fas fa-stethoscope',
            'items' => [
                'Run an instability-first dizziness assessment that respects gait safety, stroke clues, and non-vestibular mimics',
                'Use the AVS, s-EVS, and t-EVS framework to organize the differential and testing strategy',
                'Make safer discharge decisions based on function, risk, and diagnostic honesty rather than temporary improvement',
            ],
        ],
    ],
    'slides' => $dizzinessSlides,
    'summary' => [
        'core_points' => [
            'Dizziness should be organized by timing, triggers, and associated findings rather than symptom adjectives alone',
            'In true AVS, trained bedside eye examination is more useful than reflex CT in many cases',
            'Posterior stroke and TIA remain live threats whenever gait, focality, or the bedside exam looks wrong',
            'Posterior canal BPPV is a bedside diagnosis and bedside treatment problem, not a routine imaging problem',
        ],
        'pearl_points' => [
            'HINTS belongs only in true AVS and only for trained examiners',
            'A normal CT does not safely close the posterior circulation stroke branch',
            'Presyncope and cardiogenic dizziness should not be trapped in a vestibular workup',
            'Discharge requires safe gait, stable physiology, and a believable benign diagnosis',
        ],
        'callout_html' => 'Use the quiz to lock in timing-and-triggers thinking, AVS bedside logic, BPPV treatment, posterior stroke red flags, and smarter imaging choices.',
    ],
    'quiz' => $quizData,
    'references' => [
        [
            'title' => 'Emergency Dizziness Guidance',
            'icon' => 'fas fa-book-medical',
            'tone' => 'primary',
            'items' => [
                [
                    'text' => 'SAEM GRACE-3: Acute Dizziness and Vertigo in the Emergency Department',
                    'url' => 'https://www.saem.org/publications/grace/grace-3',
                ],
                [
                    'text' => 'GRACE-3 guideline publication in Academic Emergency Medicine (2023)',
                    'url' => 'https://pubmed.ncbi.nlm.nih.gov/37166022/',
                ],
                [
                    'text' => 'ACR Appropriateness Criteria: Dizziness and Ataxia (2024 update)',
                    'url' => 'https://pubmed.ncbi.nlm.nih.gov/38823940/',
                ],
            ],
        ],
        [
            'title' => 'BPPV and Posterior Circulation Risk',
            'icon' => 'fas fa-ear-listen',
            'tone' => 'warning',
            'items' => [
                [
                    'text' => 'AAO-HNS Clinical Practice Guideline: Benign Paroxysmal Positional Vertigo (Update)',
                    'url' => 'https://www.entnet.org/BPPVCPG',
                ],
                [
                    'text' => 'Recognizing Posterior Circulation TIAs Presenting as Episodic Isolated Dizziness (Ann Emerg Med 2024)',
                    'url' => 'https://pubmed.ncbi.nlm.nih.gov/38795083/',
                ],
                [
                    'text' => 'Corticosteroids for Vestibular Neuritis: Evidence Synthesis for GRACE Guidelines',
                    'url' => 'https://pubmed.ncbi.nlm.nih.gov/35975654/',
                ],
            ],
        ],
    ],
    'completion_cards' => [
        [
            'icon' => 'fas fa-route',
            'title' => 'Pattern Recognition',
            'text' => 'You now have a clearer timing-and-triggers framework for dizzy patients in the ED.',
        ],
        [
            'icon' => 'fas fa-brain',
            'title' => 'Stroke Protection',
            'text' => 'You strengthened the bedside cues that should keep posterior circulation stroke and TIA visible.',
        ],
        [
            'icon' => 'fas fa-hand-sparkles',
            'title' => 'BPPV Treatment',
            'text' => 'You can now move more confidently from bedside diagnosis to Epley maneuver when the posterior canal story fits.',
        ],
    ],
    'completion_message' => 'You have successfully completed the Emergency Dizziness & Vertigo Evaluation course.',
    'inline_script' => <<<'JS'
document.addEventListener('DOMContentLoaded', function () {
    const patternDetails = {
        vertigo: {
            pill: 'Vestibular story',
            title: 'Vertigo means an illusion of motion, not just “I feel bad.”',
            copy: 'True vertigo points you toward vestibular and central neurologic causes, but it does not automatically mean a benign ear diagnosis. The ED job is to decide whether the pattern is peripheral, central, or still dangerous.',
            first: 'Sort the pattern into AVS, spontaneous episodic, or triggered episodic before you choose tests.',
            doNotMiss: 'Posterior stroke, AICA ischemia, and cerebellar hemorrhage can all sound like isolated vertigo early on.',
            nextMove: 'Check gait, eye movements, hearing pattern when relevant, and whether the story fits BPPV, neuritis, or a central syndrome.'
        },
        presyncope: {
            pill: 'Perfusion story',
            title: 'Presyncope should pull you toward circulation before vestibular labels.',
            copy: '“I felt like I was about to black out” is a perfusion warning until proven otherwise. These patients may have arrhythmia, orthostasis, bleeding, dehydration, ACS, PE, or sepsis rather than a vestibular disorder.',
            first: 'Get vitals, ECG, glucose when appropriate, orthostatic thinking, and a rapid review of bleeding and cardiopulmonary clues.',
            doNotMiss: 'Exertional symptoms, palpitations, chest pain, dyspnea, GI bleeding, or hypotension should move the case out of the vertigo lane.',
            nextMove: 'Treat this as a hemodynamic and cardiac workup first, then reassess whether anything vestibular remains.'
        },
        disequilibrium: {
            pill: 'Gait story',
            title: 'Disequilibrium means imbalance while standing or walking, not always vertigo.',
            copy: 'This pattern often points toward gait systems: cerebellum, sensory loss, vision, neuropathy, parkinsonism, medications, or deconditioning. In the ED, new severe imbalance still has to keep central causes visible.',
            first: 'Watch the patient sit, stand, turn, and walk if it is safe. A frightening gait is itself a red flag.',
            doNotMiss: 'Acute cerebellar stroke, posterior circulation ischemia, intoxication, and severe metabolic disturbance can all present as “I cannot keep my balance.”',
            nextMove: 'Use neurologic exam, gait severity, medication review, and systemic illness clues to decide whether this is central, toxic, or chronic multifactorial imbalance.'
        },
        lightheaded: {
            pill: 'Vague symptom story',
            title: 'Lightheadedness is a weak word, so the history has to become more precise.',
            copy: 'Some patients use “lightheaded” for anxiety, hyperventilation, medication effects, dehydration, hypoglycemia, or very early presyncope. The answer is not to dismiss it; the answer is to force the story into a safer branch.',
            first: 'Ask what the patient was doing, whether they felt motion, whether they nearly fainted, and whether there are metabolic, toxic, or emotional triggers.',
            doNotMiss: 'Do not let a vague descriptor hide hypoglycemia, intoxication, orthostatic collapse, or a subtle cardiogenic story.',
            nextMove: 'Reframe the symptom into vertigo, presyncope, disequilibrium, or a systemic/metabolic complaint before you settle the differential.'
        }
    };

    const redFlagDetails = {
        stroke: {
            pill: 'Posterior circulation branch',
            title: 'Stroke and TIA stay live when the bedside story feels central.',
            copy: 'Continuous vertigo, severe gait failure, dysarthria, diplopia, skew, limb ataxia, new hearing loss in the wrong pattern, or a central/equivocal trained HINTS result should keep posterior circulation stroke open.',
            first: 'Escalate to a stroke-focused pathway and do not let a normal CT close the case.',
            doNotMiss: 'Transient isolated dizziness can still represent posterior circulation TIA, especially when the vascular story is believable.',
            nextMove: 'Use MRI or vascular imaging when the central branch remains open, and keep the bedside exam honest instead of reassuring yourself too early.'
        },
        hemorrhage: {
            pill: 'Bleed / mass-effect branch',
            title: 'Severe headache plus vertigo should make you think hemorrhage, not just a bad vestibular spell.',
            copy: 'Cerebellar hemorrhage can present with abrupt vertigo, vomiting, headache, inability to walk, and rapid deterioration from posterior fossa mass effect. This branch behaves differently from ischemic stroke and can crash fast.',
            first: 'Treat severe headache, repeated vomiting, or rapid worsening as a bleed warning and image urgently.',
            doNotMiss: 'A deteriorating posterior fossa bleed can compress the brainstem even if the initial complaint sounded like isolated dizziness.',
            nextMove: 'Urgent CT is appropriate here, with early neurosurgical awareness if the clinical picture or imaging supports hemorrhage.'
        },
        dissection: {
            pill: 'Neck pain branch',
            title: 'Vertebral artery dissection is the younger-patient trap in dizziness care.',
            copy: 'A patient with new neck pain, recent manipulation or trauma, occipital headache, or focal posterior symptoms can have vertebral artery dissection even without the classic older-stroke profile.',
            first: 'Keep dissection visible when the age feels “too young” for stroke but the neck/head story is wrong.',
            doNotMiss: 'Do not dismiss the case just because the patient is younger or initially lacks dramatic weakness.',
            nextMove: 'Escalate to vascular imaging when dissection stays plausible and do not bury the diagnosis under “vertigo” alone.'
        },
        cardiac: {
            pill: 'Cardiogenic branch',
            title: 'Some dizzy patients are actually pre-syncopal because the heart is failing them.',
            copy: 'Arrhythmia, ACS, PE, structural heart disease, severe anemia, or hemodynamic collapse can all present as dizziness. These patients often need ECG-driven, perfusion-driven thinking rather than any vestibular pathway.',
            first: 'Look for palpitations, exertional symptoms, chest pain, dyspnea, hypotension, pallor, or abnormal rhythm.',
            doNotMiss: 'A patient who feels “dizzy” when walking and almost collapses may be one step away from syncope, not one Epley maneuver away from discharge.',
            nextMove: 'Move immediately into cardiac monitoring, ECG, targeted labs, and hemodynamic stabilization if that story is present.'
        }
    };

    function renderPanel(panel, detail, danger) {
        if (!panel || !detail) {
            return;
        }

        panel.innerHTML = `
            <div class="dv-panel__headline">
                <span class="dv-panel__pill">${detail.pill}</span>
                <h4 class="dv-panel__title">${detail.title}</h4>
            </div>
            <p class="dv-panel__copy">${detail.copy}</p>
            <div class="dv-panel__grid">
                <div class="dv-panel__card">
                    <h4>High-yield first move</h4>
                    <p>${detail.first}</p>
                </div>
                <div class="dv-panel__card">
                    <h4>Do not miss</h4>
                    <p>${detail.doNotMiss}</p>
                </div>
                <div class="dv-panel__card">
                    <h4>ED next step</h4>
                    <p>${detail.nextMove}</p>
                </div>
            </div>
        `;

        panel.classList.toggle('dv-panel--danger', Boolean(danger));
    }

    function bindInteractive(rootSelector, buttonSelector, panelSelector, contentMap, defaultKey, danger) {
        document.querySelectorAll(rootSelector).forEach(function (root) {
            const panel = root.querySelector(panelSelector);
            const buttons = Array.from(root.querySelectorAll(buttonSelector));

            function activate(key) {
                buttons.forEach(function (button) {
                    const isActive = button.getAttribute(buttonSelector.includes('pattern') ? 'data-dv-pattern' : 'data-dv-flag') === key;
                    button.classList.toggle('is-active', isActive);
                    button.setAttribute('aria-selected', isActive ? 'true' : 'false');
                });
                renderPanel(panel, contentMap[key], danger);
            }

            buttons.forEach(function (button) {
                button.addEventListener('click', function () {
                    activate(button.getAttribute(buttonSelector.includes('pattern') ? 'data-dv-pattern' : 'data-dv-flag'));
                });
            });

            activate(defaultKey);
        });
    }

    bindInteractive('[data-dv-pattern-root]', '[data-dv-pattern]', '[data-dv-pattern-panel]', patternDetails, 'vertigo', false);
    bindInteractive('[data-dv-flag-root]', '[data-dv-flag]', '[data-dv-flag-panel]', redFlagDetails, 'stroke', true);
});
JS,
];

require_once __DIR__ . '/../../includes/course_shell_renderer.php';
