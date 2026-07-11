<?php
/** @note PHP 8.4+ runtime target (EduBasic modernization) */
$strokeSlides = [
    [
        'nav_title' => 'Rapid Recognition',
        'title_html' => '<i class="fas fa-stopwatch text-amber-200"></i> Rapid Recognition',
        'subtitle' => 'Minutes matter because brain tissue does not wait',
        'heading_html' => '<i class="fas fa-triangle-exclamation"></i> Start with time, symptoms, and mimics',
        'content_html' => 'Acute stroke care begins with rapid recognition of focal neurologic deficit, immediate attention to last known well (LKW), and a parallel search for the common mimics that can derail reperfusion decisions. EMS prenotification and a visible door-to-needle clock improve speed and coordination.',
        'extra_html' => <<<'HTML'
<div class="grid-2 mt-6">
    <div class="card">
        <h3 style="font-weight: 700; margin-bottom: 0.75rem;">BE-FAST</h3>
        <ul class="space-y-2">
            <li>Balance and gait change</li>
            <li>Eyes and visual loss</li>
            <li>Face droop</li>
            <li>Arm weakness</li>
            <li>Speech change</li>
            <li>Time of onset or LKW</li>
        </ul>
    </div>
    <div class="card">
        <h3 style="font-weight: 700; margin-bottom: 0.75rem;">High-Value Mimics</h3>
        <ul class="space-y-2">
            <li>Hypoglycemia</li>
            <li>Postictal Todd paralysis</li>
            <li>Migraine aura</li>
            <li>Bell palsy or metabolic encephalopathy</li>
        </ul>
    </div>
</div>
<div class="st-interactive-block mt-6" data-st-recognition-root>
    <div class="st-choice-grid">
        <button type="button" class="st-choice is-active" data-st-recognition="befast">
            <span class="st-choice-icon"><i class="fas fa-stopwatch"></i></span>
            <span class="st-choice-body">
                <strong>BE-FAST</strong>
                <span>Use it to see the syndrome quickly and pull the clock into the room.</span>
            </span>
        </button>
        <button type="button" class="st-choice" data-st-recognition="mimics">
            <span class="st-choice-icon"><i class="fas fa-shuffle"></i></span>
            <span class="st-choice-body">
                <strong>Mimic traps</strong>
                <span>Several common mimics can push the team toward the wrong reperfusion decision.</span>
            </span>
        </button>
        <button type="button" class="st-choice" data-st-recognition="posterior">
            <span class="st-choice-icon"><i class="fas fa-compass"></i></span>
            <span class="st-choice-body">
                <strong>Posterior warning</strong>
                <span>Dizziness and diplopia can still be stroke, not “just vertigo.”</span>
            </span>
        </button>
    </div>
    <div class="st-detail-panel">
        <div class="st-detail is-visible" data-st-recognition-detail="befast">
            <h3><i class="fas fa-bolt"></i> Rapid-recognition pattern</h3>
            <p>BE-FAST helps the team catch the syndrome fast, but the most important hidden item is still last known well. If the clock is vague, the treatment pathway gets murkier immediately.</p>
            <ul>
                <li>Look for disabling deficit, not just a “positive stroke scale”</li>
                <li>Run glucose in parallel with the alert, not afterward</li>
                <li>EMS prenotification and a visible clock still save minutes</li>
            </ul>
        </div>
        <div class="st-detail" data-st-recognition-detail="mimics" hidden>
            <h3><i class="fas fa-mask-face"></i> Mimic traps that matter</h3>
            <p>Hypoglycemia, Todd paralysis, migraine aura, Bell palsy, intoxication, and metabolic encephalopathy can all look like stroke in the first pass. The ED job is to sort them fast without slowing real reperfusion cases.</p>
            <ul>
                <li>Todd paralysis usually follows an event the witness can help describe</li>
                <li>Bell palsy should not cause arm drift or aphasia</li>
                <li>Glucose is the fastest dangerous mimic to exclude</li>
            </ul>
        </div>
        <div class="st-detail" data-st-recognition-detail="posterior" hidden>
            <h3><i class="fas fa-map-location-dot"></i> Posterior-circulation warning</h3>
            <p>Posterior stroke gets missed because the presentation can feel “soft”: dizziness, imbalance, diplopia, dysarthria, or nausea. Those symptoms deserve a vascular brain, not just an inner-ear story, when the bedside pattern is wrong.</p>
            <ul>
                <li>Do not let a low score falsely reassure you if the deficit is disabling</li>
                <li>Basilar occlusion can deteriorate rapidly after a subtle start</li>
                <li>Bedside gait and eye findings matter here</li>
            </ul>
        </div>
    </div>
</div>
HTML,
        'flashcards' => [
            [
                'tone' => 'warning',
                'front_eyebrow' => 'Memory cue',
                'front_title' => 'What does the T in BE-FAST stand for?',
                'front_body' => 'It drives the reperfusion clock.',
                'back_eyebrow' => 'Answer',
                'back_title' => 'Time, especially last known well',
                'back_body' => 'Reperfusion decisions depend on when the patient was last known normal, not when they reached the ED.',
            ],
        ],
        'pearl' => 'Check glucose in every suspected stroke before you get comfortable calling it stroke.',
    ],
    [
        'nav_title' => 'TIA Pathway',
        'title_html' => '<i class="fas fa-exclamation-circle text-yellow-200"></i> TIA Pathway',
        'subtitle' => 'Transient does not mean safe',
        'heading_html' => '<i class="fas fa-shield-heart"></i> TIA is a warning stroke, not a reassurance',
        'content_html' => 'Transient ischemic attack should be approached as an unstable vascular event. Symptoms may clear quickly, but the short-term risk of completed stroke is real, so the same urgency for vascular workup and secondary prevention still applies.',
        'extra_html' => <<<'HTML'
<div class="grid-2 mt-6">
    <div class="card">
        <h3 style="font-weight: 700; margin-bottom: 0.75rem;">ABCD² Reminders</h3>
        <ul class="space-y-2">
            <li>Age 60 or older</li>
            <li>Blood pressure elevation</li>
            <li>Clinical deficits such as weakness or speech disturbance</li>
            <li>Duration of symptoms</li>
            <li>Diabetes</li>
        </ul>
    </div>
    <div class="card">
        <h3 style="font-weight: 700; margin-bottom: 0.75rem;">Management Shape</h3>
        <ul class="space-y-2">
            <li>Urgent brain and vascular imaging</li>
            <li>Cardioembolic source evaluation</li>
            <li>Short-course DAPT in selected high-risk TIA or minor stroke patients</li>
        </ul>
    </div>
</div>
HTML,
        'flashcards' => [
            [
                'tone' => 'primary',
                'front_eyebrow' => 'Recall',
                'front_title' => 'TIA Pathway',
                'front_body' => 'Does symptom resolution safely downgrade a high-risk TIA story?',
                'back_eyebrow' => 'Pearl',
                'back_title' => 'Remember',
                'back_body' => 'Never let symptom resolution downgrade the urgency of a high-risk TIA story.',
            ],
        ],
        'pearl' => 'Never let symptom resolution downgrade the urgency of a high-risk TIA story.',
    ],
    [
        'nav_title' => 'Stroke Types',
        'title_html' => '<i class="fas fa-columns text-blue-100"></i> Stroke Types',
        'subtitle' => 'Ischemic, hemorrhagic, and mimics',
        'heading_html' => '<i class="fas fa-layer-group"></i> The first branch point in management',
        'content_html' => 'Stroke evaluation quickly separates ischemic stroke, hemorrhagic stroke, and nonvascular mimics. The whole treatment pathway changes once that branch point is defined, especially when thrombolysis or anticoagulation reversal is on the table.',
        'extra_html' => <<<'HTML'
<div class="grid-3 mt-6">
    <div class="card" style="border-top: 4px solid var(--primary);">
        <h3 style="font-weight: 700; margin-bottom: 0.75rem;">Ischemic</h3>
        <p style="margin: 0;">Large vessel occlusion, cardioembolism, lacunar disease, dissection, or hypercoagulable causes.</p>
    </div>
    <div class="card" style="border-top: 4px solid var(--danger);">
        <h3 style="font-weight: 700; margin-bottom: 0.75rem;">Hemorrhagic</h3>
        <p style="margin: 0;">ICH or SAH, often with hypertension, aneurysm, amyloid, or anticoagulant contribution.</p>
    </div>
    <div class="card" style="border-top: 4px solid var(--warning);">
        <h3 style="font-weight: 700; margin-bottom: 0.75rem;">Mimics</h3>
        <p style="margin: 0;">Seizure, glucose derangement, migraine, Bell palsy, intoxication, and conversion disorder.</p>
    </div>
</div>
<div class="st-interactive-block mt-6" data-st-type-root>
    <div class="st-choice-grid">
        <button type="button" class="st-choice is-active" data-st-type="ischemic">
            <span class="st-choice-icon"><i class="fas fa-water"></i></span>
            <span class="st-choice-body">
                <strong>Ischemic stroke</strong>
                <span>Reperfusion may help, so speed and selection dominate the pathway.</span>
            </span>
        </button>
        <button type="button" class="st-choice" data-st-type="hemorrhagic">
            <span class="st-choice-icon"><i class="fas fa-droplet"></i></span>
            <span class="st-choice-body">
                <strong>Hemorrhagic stroke</strong>
                <span>Reversal, BP control, and neurosurgical planning replace thrombolysis.</span>
            </span>
        </button>
        <button type="button" class="st-choice" data-st-type="mimic">
            <span class="st-choice-icon"><i class="fas fa-question"></i></span>
            <span class="st-choice-body">
                <strong>Stroke mimic</strong>
                <span>The whole pathway changes when the syndrome is not vascular after all.</span>
            </span>
        </button>
    </div>
    <div class="st-detail-panel">
        <div class="st-detail is-visible" data-st-type-detail="ischemic">
            <h3><i class="fas fa-route"></i> Ischemic branch</h3>
            <p>This is the branch where time, disability, imaging, and contraindications all feed into IV thrombolysis and EVT selection. Missing time costs brain, but giving reperfusion to the wrong patient can also harm.</p>
            <ul>
                <li>Non-contrast CT first to exclude hemorrhage</li>
                <li>CTA matters more when LVO is plausible</li>
                <li>Disabling deficit matters more than memorized score cutoffs alone</li>
            </ul>
        </div>
        <div class="st-detail" data-st-type-detail="hemorrhagic" hidden>
            <h3><i class="fas fa-ban"></i> Hemorrhagic branch</h3>
            <p>Once hemorrhage is present or strongly suspected, the priorities shift: blood pressure, anticoagulation reversal, neurosurgery, and neurocritical care planning. Reflex aspirin or thrombolysis are now harmful ideas.</p>
            <ul>
                <li>Think reversal early if anticoagulants are involved</li>
                <li>Monitor for mass effect, hydrocephalus, and ICP issues</li>
                <li>Thunderclap and SAH logic still matter even if the first scan is tricky</li>
            </ul>
        </div>
        <div class="st-detail" data-st-type-detail="mimic" hidden>
            <h3><i class="fas fa-magnifying-glass"></i> Mimic branch</h3>
            <p>Not every focal complaint is stroke. The safest approach is to keep mimics visible early, rule out the dangerous easy ones, and then let the imaging and exam settle the branch.</p>
            <ul>
                <li>Correct glucose derangements before you lock into the wrong pathway</li>
                <li>Post-seizure deficits need context from the witness story</li>
                <li>Migraine aura and Bell palsy usually leave clues if you slow down for 30 seconds</li>
            </ul>
        </div>
    </div>
</div>
HTML,
        'pearl' => 'Naming the stroke type early is what keeps the wrong therapy out of the patient.',
    ],
    [
        'nav_title' => 'NIHSS and Labs',
        'title_html' => '<i class="fas fa-user-md text-cyan-100"></i> Neuro Exam and NIHSS',
        'subtitle' => 'Standardize the deficit quickly',
        'heading_html' => '<i class="fas fa-list-ol"></i> Severity scoring supports speed and communication',
        'content_html' => 'A focused neurologic exam plus NIH Stroke Scale scoring helps quantify severity, standardize handoffs, and clarify whether the deficit is disabling. Labs should run in parallel, not serially, so imaging and treatment are not delayed.',
        'extra_html' => <<<'HTML'
<div class="grid-2 mt-6">
    <div class="card">
        <h3 style="font-weight: 700; margin-bottom: 0.75rem;">NIHSS Domains</h3>
        <ul class="space-y-2">
            <li>Level of consciousness and gaze</li>
            <li>Visual fields and facial palsy</li>
            <li>Motor arm and leg deficits</li>
            <li>Language, neglect, ataxia, and sensory findings</li>
        </ul>
    </div>
    <div class="card">
        <h3 style="font-weight: 700; margin-bottom: 0.75rem;">Key Labs</h3>
        <ul class="space-y-2">
            <li>Glucose, CBC, BMP</li>
            <li>PT/INR and aPTT when anticoagulants are relevant</li>
            <li>Troponin and pregnancy testing when indicated</li>
        </ul>
    </div>
</div>
HTML,
        'flashcards' => [
            [
                'tone' => 'info',
                'front_eyebrow' => 'Recall',
                'front_title' => 'NIHSS and Labs',
                'front_body' => 'Does NIHSS alone decide whether a stroke deficit needs treatment?',
                'back_eyebrow' => 'Pearl',
                'back_title' => 'Remember',
                'back_body' => 'NIHSS helps, but the decision to treat still depends on whether the deficit is disabling in real life.',
            ],
        ],
        'pearl' => 'NIHSS helps, but the decision to treat still depends on whether the deficit is disabling in real life.',
    ],
    [
        'nav_title' => 'Localization',
        'title_html' => '<i class="fas fa-map-signs text-indigo-100"></i> Stroke Syndromes',
        'subtitle' => 'Localization clues that matter',
        'heading_html' => '<i class="fas fa-location-dot"></i> Patterns can point toward the vessel',
        'content_html' => 'Localization is helpful because it sharpens your suspicion for large vessel occlusion, posterior circulation involvement, and disabling syndromes that may not score dramatically on an abbreviated exam.',
        'extra_html' => <<<'HTML'
<div class="grid-2 mt-6">
    <div class="card">
        <h3 style="font-weight: 700; margin-bottom: 0.75rem;">Anterior Circulation</h3>
        <ul class="space-y-2">
            <li>MCA: face/arm greater than leg weakness, gaze preference, aphasia or neglect</li>
            <li>ACA: leg greater than arm weakness, personality change, incontinence</li>
            <li>PCA: homonymous visual loss, memory symptoms, thalamic sensory syndromes</li>
        </ul>
    </div>
    <div class="card">
        <h3 style="font-weight: 700; margin-bottom: 0.75rem;">Posterior Circulation</h3>
        <ul class="space-y-2">
            <li>Dizziness, diplopia, dysarthria, dysphagia, or ataxia</li>
            <li>Crossed findings can occur</li>
            <li>Basilar occlusion may present subtly before catastrophe</li>
        </ul>
    </div>
</div>
HTML,
        'flashcards' => [
            [
                'tone' => 'warning',
                'front_eyebrow' => 'Recall',
                'front_title' => 'Localization',
                'front_body' => 'Why are posterior circulation strokes easier to miss?',
                'back_eyebrow' => 'Pearl',
                'back_title' => 'Remember',
                'back_body' => 'Posterior circulation strokes are easier to miss because their deficits can look “nonspecific” under pressure.',
            ],
        ],
        'pearl' => 'Posterior circulation strokes are easier to miss because their deficits can look “nonspecific” under pressure.',
    ],
    [
        'nav_title' => 'Imaging',
        'title_html' => '<i class="fas fa-x-ray text-slate-100"></i> Imaging Strategy',
        'subtitle' => 'Right test, right time',
        'heading_html' => '<i class="fas fa-camera-retro"></i> Image early enough to change treatment',
        'content_html' => 'Non-contrast CT is the first imaging study because it rapidly excludes intracranial hemorrhage. CTA and perfusion imaging help identify large vessel occlusion and salvageable tissue when thrombectomy decisions are on the table. MRI is useful in selected unclear or unknown-onset cases when available without harmful delay.',
        'extra_html' => <<<'HTML'
<div class="grid-2 mt-6">
    <div class="card">
        <h3 style="font-weight: 700; margin-bottom: 0.75rem;">Non-Contrast CT</h3>
        <ul class="space-y-2">
            <li>Rules out hemorrhage before thrombolysis</li>
            <li>May show early ischemic change and ASPECTS clues</li>
        </ul>
    </div>
    <div class="card">
        <h3 style="font-weight: 700; margin-bottom: 0.75rem;">CTA / CTP / MRI</h3>
        <ul class="space-y-2">
            <li>Identify LVO for thrombectomy planning</li>
            <li>Perfusion mismatch can extend treatment selection in some patients</li>
            <li>MRI can support wake-up or unclear-onset evaluation in selected settings</li>
        </ul>
    </div>
</div>
HTML,
        'micro_check' => [
            'tone' => 'primary',
            'eyebrow' => 'Imaging check',
            'title' => 'Quick First Imaging Step',
            'prompt' => 'Which imaging study is the critical first step to exclude the main contraindication to IV thrombolysis?',
            'options' => [
                'A' => 'CT perfusion',
                'B' => 'MRI with contrast',
                'C' => 'Non-contrast head CT',
                'D' => 'Carotid Doppler only',
            ],
            'answer' => 'C',
            'explanation' => 'Non-contrast CT is the rapid first study because it rules out intracranial hemorrhage, the major immediate contraindication to thrombolysis.',
            'success_message' => 'Correct. Non-contrast CT is still the essential first imaging move.',
            'failure_message' => 'The first priority is excluding hemorrhage quickly, which is why non-contrast CT comes first.',
        ],
        'flashcards' => [
            [
                'tone' => 'success',
                'front_eyebrow' => 'Recall',
                'front_title' => 'Imaging',
                'front_body' => 'What imaging should come before “elegant” advanced imaging?',
                'back_eyebrow' => 'Pearl',
                'back_title' => 'Remember',
                'back_body' => 'Do not order elegant imaging before you have ordered the imaging that changes the first dangerous decision.',
            ],
        ],
        'pearl' => 'Do not order elegant imaging before you have ordered the imaging that changes the first dangerous decision.',
    ],
    [
        'nav_title' => 'IV Thrombolysis',
        'title_html' => '<i class="fas fa-syringe text-green-100"></i> IV Thrombolysis',
        'subtitle' => 'Alteplase or tenecteplase',
        'heading_html' => '<i class="fas fa-hourglass-half"></i> Reperfusion starts with patient selection and speed',
        'content_html' => 'Eligible patients with disabling ischemic stroke symptoms and an appropriate onset window can receive IV thrombolysis after hemorrhage is excluded. Alteplase and tenecteplase are both used in modern acute ischemic stroke care. The decision hinges on time, disabling deficit, contraindications, and safe blood pressure control.',
        'extra_html' => <<<'HTML'
<div class="grid-2 mt-6">
    <div class="card" style="border-left: 4px solid var(--success);">
        <h3 style="font-weight: 700; margin-bottom: 0.75rem;">Who Fits</h3>
        <ul class="space-y-2">
            <li>Disabling ischemic deficit</li>
            <li>Appropriate treatment window from last known well</li>
            <li>Non-contrast CT excludes hemorrhage</li>
            <li>Blood pressure is controlled below treatment threshold</li>
        </ul>
    </div>
    <div class="card" style="border-left: 4px solid var(--danger);">
        <h3 style="font-weight: 700; margin-bottom: 0.75rem;">High-Value Exclusions</h3>
        <ul class="space-y-2">
            <li>Intracranial hemorrhage or strong SAH concern</li>
            <li>Recent major intracranial surgery</li>
            <li>Unacceptable anticoagulation status without reversal or reassurance</li>
            <li>Non-disabling deficits that do not justify thrombolysis risk</li>
        </ul>
    </div>
</div>
HTML,
        'flashcards' => [
            [
                'tone' => 'danger',
                'front_eyebrow' => 'Threshold',
                'front_title' => 'BP before IV thrombolysis',
                'front_body' => 'What absolute target must be met first?',
                'back_eyebrow' => 'Answer',
                'back_title' => 'Below 185/110 mmHg',
                'back_body' => 'This pressure target reduces hemorrhagic risk before alteplase or tenecteplase is given.',
            ],
            [
                'tone' => 'success',
                'front_eyebrow' => 'Window',
                'front_title' => 'General early treatment window',
                'front_body' => 'What classic symptom-onset window is still central for IV thrombolysis?',
                'back_eyebrow' => 'Answer',
                'back_title' => 'Within 4.5 hours in eligible patients',
                'back_body' => 'Advanced imaging can broaden selection in some unknown-onset or extended-window cases, but the early window remains the backbone.',
            ],
        ],
        'pearl' => 'The door-to-needle clock should run in parallel with consent, blood pressure management, and imaging review, not after them.',
    ],
    [
        'nav_title' => 'Thrombectomy',
        'title_html' => '<i class="fas fa-magnet text-violet-100"></i> Endovascular Thrombectomy',
        'subtitle' => 'Large vessel occlusion management',
        'heading_html' => '<i class="fas fa-route"></i> LVO care is a systems problem as much as a technical one',
        'content_html' => 'Endovascular thrombectomy is the definitive reperfusion option for eligible patients with large vessel occlusion and disabling deficits. Selection now extends beyond the earliest window in properly imaged patients. If IV thrombolysis is indicated, it should not be withheld, but thrombectomy should not be delayed while waiting for it to “work.”',
        'extra_html' => <<<'HTML'
<div class="grid-2 mt-6">
    <div class="card">
        <h3 style="font-weight: 700; margin-bottom: 0.75rem;">Classic Candidates</h3>
        <ul class="space-y-2">
            <li>Anterior circulation LVO</li>
            <li>Disabling neurologic deficit</li>
            <li>Standard early window or selected extended-window mismatch cases</li>
        </ul>
    </div>
    <div class="card">
        <h3 style="font-weight: 700; margin-bottom: 0.75rem;">Workflow Priorities</h3>
        <ul class="space-y-2">
            <li>Rapid CTA or MRA recognition of LVO</li>
            <li>Transfer or direct routing to EVT-capable center</li>
            <li>Avoid hypotension during transport and procedure planning</li>
        </ul>
    </div>
</div>
<div class="st-interactive-block mt-6" data-st-evt-root>
    <div class="st-choice-grid">
        <button type="button" class="st-choice is-active" data-st-evt="classic">
            <span class="st-choice-icon"><i class="fas fa-bullseye"></i></span>
            <span class="st-choice-body">
                <strong>Classic EVT</strong>
                <span>Anterior-circulation LVO with a disabling syndrome.</span>
            </span>
        </button>
        <button type="button" class="st-choice" data-st-evt="extended">
            <span class="st-choice-icon"><i class="fas fa-clock-rotate-left"></i></span>
            <span class="st-choice-body">
                <strong>Extended / selected</strong>
                <span>Late-window, basilar, or selected large-core cases can still be actionable.</span>
            </span>
        </button>
        <button type="button" class="st-choice" data-st-evt="workflow">
            <span class="st-choice-icon"><i class="fas fa-people-arrows"></i></span>
            <span class="st-choice-body">
                <strong>Workflow trap</strong>
                <span>The system loses when IVT and transfer are treated like separate stories.</span>
            </span>
        </button>
    </div>
    <div class="st-detail-panel">
        <div class="st-detail is-visible" data-st-evt-detail="classic">
            <h3><i class="fas fa-link"></i> Classic thrombectomy candidate</h3>
            <p>The classic profile is LVO plus disabling deficit, identified fast enough that a stroke system can move the patient into EVT without wasting the reperfusion window.</p>
            <ul>
                <li>CTA or MRA should confirm the vessel problem quickly</li>
                <li>NIHSS helps communicate severity, but it is not the only gatekeeper</li>
                <li>Do not forget posterior syndromes that are disabling despite odd scoring</li>
            </ul>
        </div>
        <div class="st-detail" data-st-evt-detail="extended" hidden>
            <h3><i class="fas fa-clock"></i> Extended-window or selected cases</h3>
            <p>Modern EVT selection is broader than the earliest trials. Selected late-window, basilar-occlusion, and even some large-core patients may still benefit when imaging and specialist systems align.</p>
            <ul>
                <li>Perfusion or mismatch imaging often drives this branch</li>
                <li>Basilar occlusion deserves urgency even when the presentation starts subtly</li>
                <li>Know your system’s transfer and imaging thresholds before the patient arrives</li>
            </ul>
        </div>
        <div class="st-detail" data-st-evt-detail="workflow" hidden>
            <h3><i class="fas fa-shuffle"></i> Workflow trap to avoid</h3>
            <p>If IV thrombolysis is indicated, give it. But do not let the team wait around to see whether it works before transfer or thrombectomy planning. Those paths should run together.</p>
            <ul>
                <li>Bridge therapy should not slow thrombectomy</li>
                <li>Prearranged routing to the EVT center saves the most time</li>
                <li>Avoid hypotension during transport, sedation, and handoff</li>
            </ul>
        </div>
    </div>
</div>
HTML,
        'micro_check' => [
            'tone' => 'info',
            'eyebrow' => 'Advanced management',
            'title' => 'Quick EVT Candidate',
            'prompt' => 'Which patient is the strongest classic candidate for endovascular thrombectomy?',
            'options' => [
                'A' => 'Small lacunar infarct with mild sensory symptoms only',
                'B' => 'Large vessel occlusion with disabling deficit',
                'C' => 'Intracerebral hemorrhage',
                'D' => 'Chronic subdural hematoma',
            ],
            'answer' => 'B',
            'explanation' => 'Large vessel occlusion plus a disabling deficit is the classic thrombectomy profile, especially when imaging and timing support salvageable brain tissue.',
            'success_message' => 'Correct. LVO with disabling deficit is the core EVT pathway.',
            'failure_message' => 'Think LVO plus disabling deficit, not every stroke or every imaging abnormality.',
        ],
        'pearl' => 'Stroke systems save time when everyone already knows where the EVT-capable center is and how to get there.',
    ],
    [
        'nav_title' => 'Blood Pressure',
        'title_html' => '<i class="fas fa-tachometer-alt text-rose-100"></i> Blood Pressure',
        'subtitle' => 'Targets depend on the treatment path',
        'heading_html' => '<i class="fas fa-wave-square"></i> Lower pressure strategically, not reflexively',
        'content_html' => 'Blood pressure management changes with the stroke type and reperfusion plan. If IV thrombolysis is planned, BP must be lowered below 185/110 before treatment and kept below 180/105 afterward. In ischemic stroke without reperfusion therapy, permissive hypertension may be acceptable. In ICH, modern guidance supports early controlled lowering in selected patients while avoiding overcorrection.',
        'extra_html' => <<<'HTML'
<div class="grid-2 mt-6">
    <div class="card" style="border-left: 4px solid var(--primary);">
        <h3 style="font-weight: 700; margin-bottom: 0.75rem;">If IV Thrombolysis Planned</h3>
        <ul class="space-y-2">
            <li>Lower below 185/110 before bolus</li>
            <li>Maintain below 180/105 for 24 hours after treatment</li>
            <li>Labetalol, nicardipine, or clevidipine are common tools</li>
        </ul>
    </div>
    <div class="card" style="border-left: 4px solid var(--danger);">
        <h3 style="font-weight: 700; margin-bottom: 0.75rem;">If No IVT or ICH</h3>
        <ul class="space-y-2">
            <li>Permissive hypertension is often acceptable in untreated ischemic stroke up to 220/120</li>
            <li>In mild-moderate spontaneous ICH with SBP 150-220, early target near 140 and maintenance 130-150 is common guidance</li>
            <li>Do not over-lower and worsen perfusion</li>
        </ul>
    </div>
</div>
HTML,
        'flashcards' => [
            [
                'tone' => 'danger',
                'front_eyebrow' => 'Recall',
                'front_title' => 'Blood Pressure',
                'front_body' => 'What must you know before choosing a stroke BP target?',
                'back_eyebrow' => 'Pearl',
                'back_title' => 'Remember',
                'back_body' => 'The wrong blood pressure target can be harmful. Always ask which stroke pathway the patient is on first.',
            ],
        ],
        'pearl' => 'The wrong blood pressure target can be harmful. Always ask which stroke pathway the patient is on first.',
    ],
    [
        'nav_title' => 'Hemorrhagic Stroke',
        'title_html' => '<i class="fas fa-tint text-red-100"></i> Hemorrhagic Stroke',
        'subtitle' => 'ICH and SAH specifics',
        'heading_html' => '<i class="fas fa-ban"></i> Reverse, control pressure, and get specialists involved early',
        'content_html' => 'Hemorrhagic stroke care is built around blood pressure control, reversal of anticoagulation when present, neurosurgical consultation, and early neurocritical care planning. Thrombolysis and reflex antiplatelet therapy are off the table. SAH suspicion still demands urgency even if the first CT is unrevealing.',
        'extra_html' => <<<'HTML'
<div class="grid-2 mt-6">
    <div class="card">
        <h3 style="font-weight: 700; margin-bottom: 0.75rem;">Key Interventions</h3>
        <ul class="space-y-2">
            <li>Early BP control</li>
            <li>Head of bed elevation</li>
            <li>Neurosurgical consultation and possible EVD or evacuation planning</li>
            <li>Repeat imaging and ICP-aware monitoring</li>
        </ul>
    </div>
    <div class="card">
        <h3 style="font-weight: 700; margin-bottom: 0.75rem;">Anticoag Reversal</h3>
        <ul class="space-y-2">
            <li>Warfarin: 4-factor PCC plus IV vitamin K</li>
            <li>Heparin: protamine</li>
            <li>Dabigatran: idarucizumab</li>
            <li>Factor Xa inhibitors: andexanet alfa or local PCC-based protocol</li>
        </ul>
    </div>
</div>
HTML,
        'pearl' => 'In acute ICH, the first safe instinct is usually reversal and specialist escalation, not “just observe for a bit.”',
    ],
    [
        'nav_title' => 'Antithrombotic Timing',
        'title_html' => '<i class="fas fa-pills text-purple-100"></i> Antiplatelet and Anticoagulation Timing',
        'subtitle' => 'When timing matters as much as the drug',
        'heading_html' => '<i class="fas fa-clock"></i> Start too early and you can cause harm',
        'content_html' => 'Antiplatelet and anticoagulation timing depends on whether thrombolysis was given, the stroke mechanism, infarct size, hemorrhagic transformation risk, and follow-up imaging. Small mistakes in timing can create avoidable intracranial bleeding.',
        'extra_html' => <<<'HTML'
<div class="grid-2 mt-6">
    <div class="card">
        <h3 style="font-weight: 700; margin-bottom: 0.75rem;">Antiplatelets</h3>
        <ul class="space-y-2">
            <li>No IV thrombolysis: aspirin within 24-48 hours in typical ischemic stroke pathways</li>
            <li>Minor stroke or high-risk TIA: short-course DAPT in selected patients</li>
            <li>After IV thrombolysis: wait at least 24 hours and obtain follow-up imaging first</li>
        </ul>
    </div>
    <div class="card">
        <h3 style="font-weight: 700; margin-bottom: 0.75rem;">Anticoagulation</h3>
        <ul class="space-y-2">
            <li>AF-related stroke often starts DOAC days later, not immediately</li>
            <li>Large infarcts or hemorrhagic transformation push timing later</li>
            <li>Mechanism and imaging should guide the restart timeline</li>
        </ul>
    </div>
</div>
HTML,
        'flashcards' => [
            [
                'tone' => 'warning',
                'front_eyebrow' => 'Timing',
                'front_title' => 'When can antiplatelets start after IV thrombolysis?',
                'front_body' => 'Think bleed risk and imaging clearance.',
                'back_eyebrow' => 'Answer',
                'back_title' => 'At least 24 hours later and only after follow-up imaging excludes bleed',
                'back_body' => 'This timing rule helps reduce hemorrhagic complications after reperfusion therapy.',
            ],
        ],
        'pearl' => 'Antithrombotic timing is part of stroke treatment, not a detail to decide casually at sign-out.',
    ],
    [
        'nav_title' => 'Supportive Care',
        'title_html' => '<i class="fas fa-lungs text-teal-100"></i> Supportive Care and Complications',
        'subtitle' => 'Stabilize the patient while the brain recovers',
        'heading_html' => '<i class="fas fa-heartbeat"></i> Protect the physiology that protects the brain',
        'content_html' => 'Supportive stroke care includes airway protection when needed, oxygen for hypoxemia, glucose control, fever treatment, complication surveillance, and repeated neurologic reassessment. Large infarcts can deteriorate from edema or hemorrhagic transformation, so the exam cannot be treated as static.',
        'extra_html' => <<<'HTML'
<div class="grid-2 mt-6">
    <div class="card">
        <h3 style="font-weight: 700; margin-bottom: 0.75rem;">Core Supportive Moves</h3>
        <ul class="space-y-2">
            <li>Protect airway if mental status or swallowing is unsafe</li>
            <li>Treat hypoglycemia and avoid severe hyperglycemia</li>
            <li>Treat fever and search for infection source</li>
            <li>Repeat neuro checks after any change</li>
        </ul>
    </div>
    <div class="card">
        <h3 style="font-weight: 700; margin-bottom: 0.75rem;">Red-Flag Complications</h3>
        <ul class="space-y-2">
            <li>Hemorrhagic transformation with sudden worsening</li>
            <li>Cerebral edema and herniation risk</li>
            <li>Aspiration pneumonia</li>
            <li>VTE in the immobilized patient</li>
        </ul>
    </div>
</div>
HTML,
        'pearl' => 'If a stroke patient suddenly becomes sleepier, more hypertensive with bradycardia, or newly vomiting, think complication first.',
    ],
    [
        'nav_title' => 'Swallow and Rehab',
        'title_html' => '<i class="fas fa-utensils text-amber-100"></i> Swallow Safety and Rehabilitation',
        'subtitle' => 'Recovery starts early',
        'heading_html' => '<i class="fas fa-person-walking"></i> Prevent aspiration and start the recovery pathway',
        'content_html' => 'Stroke care does not stop after reperfusion decisions. Swallow safety, aspiration prevention, early mobilization, and rapid engagement of rehabilitation services all influence outcomes and complications.',
        'extra_html' => <<<'HTML'
<div class="grid-2 mt-6">
    <div class="card">
        <h3 style="font-weight: 700; margin-bottom: 0.75rem;">Swallow Safety</h3>
        <ul class="space-y-2">
            <li>Keep the patient NPO until swallow screening is passed</li>
            <li>Watch for cough, wet voice, or desaturation</li>
            <li>Use speech-language evaluation when screening fails</li>
        </ul>
    </div>
    <div class="card">
        <h3 style="font-weight: 700; margin-bottom: 0.75rem;">Recovery Team</h3>
        <ul class="space-y-2">
            <li>PT for mobility and balance</li>
            <li>OT for ADLs and limb function</li>
            <li>SLP for swallowing and communication</li>
        </ul>
    </div>
</div>
HTML,
        'pearl' => 'A passed swallow screen is a safety milestone, not a formality.',
    ],
    [
        'nav_title' => 'Prevention and Discharge',
        'title_html' => '<i class="fas fa-shield-alt text-emerald-100"></i> Secondary Prevention and Discharge',
        'subtitle' => 'Prevent the next stroke before the patient leaves',
        'heading_html' => '<i class="fas fa-door-open"></i> Etiology, prevention, and follow-up complete the job',
        'content_html' => 'Discharge planning and secondary prevention should start in the hospital. Lipid lowering, blood pressure control, diabetes management, smoking cessation, rhythm monitoring for occult atrial fibrillation, and investigation of cryptogenic mechanisms all matter. The safest discharge has medications, follow-up, and rehab already aligned.',
        'extra_html' => <<<'HTML'
<div class="grid-2 mt-6">
    <div class="card">
        <h3 style="font-weight: 700; margin-bottom: 0.75rem;">Secondary Prevention</h3>
        <ul class="space-y-2">
            <li>High-intensity statin when appropriate</li>
            <li>Blood pressure goal work and smoking cessation</li>
            <li>Mechanism-directed antiplatelet or anticoagulation plan</li>
        </ul>
    </div>
    <div class="card">
        <h3 style="font-weight: 700; margin-bottom: 0.75rem;">Cryptogenic Workup</h3>
        <ul class="space-y-2">
            <li>Extended rhythm monitoring for occult AF</li>
            <li>Bubble echo or PFO assessment in selected patients</li>
            <li>Neurology, rehab, and swallow follow-up arranged before departure</li>
        </ul>
    </div>
</div>
HTML,
        'pearl' => 'A good stroke discharge is not “stable for home.” It is a prevention plan with a mechanism-driven next step.',
    ],
];

$quizData = [
    [
        'q' => 'A patient presents within 2 hours of last known well with disabling focal deficits and a non-contrast CT showing no hemorrhage. What is the immediate first reperfusion step if no contraindications exist?',
        'opts' => [
            'A' => 'Start IV alteplase or tenecteplase',
            'B' => 'Wait for MRI confirmation first',
            'C' => 'Give a heparin bolus',
            'D' => 'Start dual antiplatelet therapy instead',
        ],
        'ans' => 'A',
        'exp' => 'Eligible ischemic stroke patients in the treatment window should receive IV thrombolysis promptly. MRI confirmation or alternative antithrombotics should not delay reperfusion when the pathway is already clear.',
    ],
    [
        'q' => 'What blood pressure must be achieved before administering IV alteplase or tenecteplase?',
        'opts' => [
            'A' => 'Below 220/120 mmHg',
            'B' => 'Below 200/110 mmHg',
            'C' => 'Below 185/110 mmHg',
            'D' => 'Below 160/90 mmHg',
        ],
        'ans' => 'C',
        'exp' => 'Blood pressure should be lowered below 185/110 before IV thrombolysis and maintained below 180/105 afterward for 24 hours.',
    ],
    [
        'q' => 'Which imaging study is the critical first step to rule out the main contraindication to IV thrombolysis?',
        'opts' => [
            'A' => 'Non-contrast head CT',
            'B' => 'CT perfusion',
            'C' => 'MRI with contrast',
            'D' => 'Carotid Doppler ultrasound',
        ],
        'ans' => 'A',
        'exp' => 'Non-contrast head CT is fast and effective for ruling out intracranial hemorrhage, the major immediate contraindication to thrombolysis.',
    ],
    [
        'q' => 'Which patient is the strongest classic candidate for endovascular thrombectomy?',
        'opts' => [
            'A' => 'Small lacunar infarct with mild isolated sensory symptoms',
            'B' => 'Large vessel occlusion with disabling deficit',
            'C' => 'Intracerebral hemorrhage',
            'D' => 'Chronic subdural hematoma',
        ],
        'ans' => 'B',
        'exp' => 'Large vessel occlusion with a disabling deficit is the classic thrombectomy pathway, especially when imaging and timing support salvageable tissue.',
    ],
    [
        'q' => 'When should antiplatelet or anticoagulant therapy generally be started after IV thrombolysis?',
        'opts' => [
            'A' => 'Immediately after the infusion finishes',
            'B' => 'At 6 hours post-infusion',
            'C' => 'After 24 hours and only after follow-up imaging shows no hemorrhage',
            'D' => 'Never after thrombolysis',
        ],
        'ans' => 'C',
        'exp' => 'Antithrombotic therapy is generally deferred for at least 24 hours after thrombolysis and only started once follow-up imaging excludes intracranial hemorrhage.',
    ],
];

$courseConfig = [
    'title' => 'Acute Stroke Management',
    'subtitle' => 'Recognition, Reperfusion, Blood Pressure, and Prevention',
    'author' => 'AAliMD',
    'year' => '2026',
    'theme' => 'theme-stroke.css',
    'estimated_minutes' => 24,
    'hero' => [
        'icon' => 'fas fa-brain',
        'section_icon' => 'fas fa-door-open',
        'headline' => 'Time-critical stroke care for the emergency department',
        'body_html' => 'This course focuses on the early ED management of acute stroke: rapid recognition, imaging choice, IV thrombolysis, thrombectomy pathways, blood pressure strategy, hemorrhagic stroke safeguards, and safe secondary prevention planning. The goal is disciplined decision-making under time pressure.',
        'stats' => [
            ['icon' => 'fas fa-book-open', 'title' => count($strokeSlides) . ' Learning Slides', 'text' => 'From BE-FAST to discharge and prevention'],
            ['icon' => 'fas fa-stopwatch', 'title' => 'Time-Critical Care', 'text' => 'LKW, CT, reperfusion, and transfer logic'],
            ['icon' => 'fas fa-clipboard-check', 'title' => count($quizData) . ' Quiz Questions', 'text' => 'Rapid retention check before completion'],
        ],
        'callout_icon' => 'fas fa-bolt',
        'callout_title' => 'Core ED Theme',
        'callout_tone' => 'success',
        'callout_body_html' => 'Stroke care works best when recognition, imaging, blood pressure, and reperfusion decisions happen in parallel instead of drifting in sequence.',
    ],
    'objectives' => [
        [
            'title' => 'Knowledge Goals',
            'icon' => 'fas fa-lightbulb',
            'tone' => 'warning',
            'items' => [
                'Differentiate ischemic, hemorrhagic, and mimic pathways quickly',
                'Understand imaging, thrombolysis, thrombectomy, and blood pressure thresholds',
                'Recognize complications, swallow safety issues, and prevention priorities',
            ],
        ],
        [
            'title' => 'Clinical Skills',
            'icon' => 'fas fa-hand-holding-medical',
            'tone' => 'success',
            'items' => [
                'Run a rapid stroke alert workflow built around LKW and NCCT',
                'Identify candidates for IV thrombolysis and thrombectomy without avoidable delay',
                'Use safer timing for antithrombotics, anticoagulation reversal, and supportive care',
            ],
        ],
    ],
    'inline_style' => <<<'CSS'
.st-interactive-block {
    display: grid;
    gap: 1rem;
}

.st-choice-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(190px, 1fr));
    gap: 0.85rem;
}

.st-choice {
    appearance: none;
    border: 1px solid rgba(29, 78, 216, 0.16);
    background: linear-gradient(145deg, rgba(245, 249, 255, 0.98), rgba(236, 244, 255, 0.96));
    border-radius: 22px;
    padding: 1rem 1.05rem;
    display: flex;
    gap: 0.9rem;
    align-items: flex-start;
    text-align: left;
    cursor: pointer;
    box-shadow: 0 14px 30px rgba(30, 58, 138, 0.08);
    transition: transform 0.2s ease, box-shadow 0.2s ease, border-color 0.2s ease, background 0.2s ease;
}

.st-choice:hover,
.st-choice:focus-visible {
    transform: translateY(-2px);
    border-color: rgba(29, 78, 216, 0.38);
    box-shadow: 0 18px 36px rgba(30, 58, 138, 0.14);
    outline: none;
}

.st-choice.is-active {
    border-color: rgba(29, 78, 216, 0.42);
    background:
        linear-gradient(145deg, rgba(14, 165, 233, 0.1), rgba(34, 197, 94, 0.08)),
        linear-gradient(145deg, rgba(245, 249, 255, 0.98), rgba(236, 244, 255, 0.96));
}

.st-choice-icon {
    width: 2.65rem;
    height: 2.65rem;
    flex-shrink: 0;
    border-radius: 16px;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    color: #fff;
    background: linear-gradient(135deg, #1d4ed8, #0ea5e9);
    box-shadow: 0 12px 24px rgba(24, 55, 130, 0.22);
}

.st-choice-body {
    display: grid;
    gap: 0.25rem;
}

.st-choice-body strong {
    font-size: 1rem;
    color: #173b7a;
}

.st-choice-body span {
    color: #4e648b;
    line-height: 1.45;
    font-size: 0.93rem;
}

.st-detail-panel {
    border-radius: 26px;
    padding: 1.15rem 1.3rem;
    background: linear-gradient(160deg, rgba(15, 63, 148, 0.98), rgba(6, 78, 112, 0.96));
    color: #f8fbff;
    box-shadow: 0 22px 45px rgba(24, 42, 84, 0.24);
}

.st-detail {
    display: none;
}

.st-detail.is-visible {
    display: block;
}

.st-detail h3 {
    display: flex;
    align-items: center;
    gap: 0.55rem;
    margin: 0 0 0.85rem;
    font-size: 1.05rem;
    font-weight: 700;
    color: #fff;
}

.st-detail p,
.st-detail li {
    color: rgba(248, 251, 255, 0.96);
}

.st-detail ul {
    margin: 0.75rem 0 0;
    padding-left: 1.1rem;
    display: grid;
    gap: 0.45rem;
}

body:is(html[data-theme="dark"], html.dark-mode, body.dark-mode, .dark-mode) .st-choice {
    border-color: rgba(125, 211, 252, 0.16);
    background: linear-gradient(145deg, rgba(11, 24, 48, 0.98), rgba(17, 37, 74, 0.96));
    box-shadow: 0 18px 36px rgba(0, 0, 0, 0.28);
}

body:is(html[data-theme="dark"], html.dark-mode, body.dark-mode, .dark-mode) .st-choice.is-active {
    background:
        linear-gradient(145deg, rgba(14, 165, 233, 0.18), rgba(34, 197, 94, 0.14)),
        linear-gradient(145deg, rgba(11, 24, 48, 0.98), rgba(17, 37, 74, 0.96));
    border-color: rgba(125, 211, 252, 0.3);
}

body:is(html[data-theme="dark"], html.dark-mode, body.dark-mode, .dark-mode) .st-choice-body strong,
body:is(html[data-theme="dark"], html.dark-mode, body.dark-mode, .dark-mode) .st-choice-body span {
    color: #eff6ff;
}

body:is(html[data-theme="dark"], html.dark-mode, body.dark-mode, .dark-mode) .st-detail-panel {
    background: linear-gradient(160deg, rgba(8, 22, 44, 0.98), rgba(8, 43, 58, 0.97));
}
CSS,
    'slides' => $strokeSlides,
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

    const initStrokeInteractions = () => {
        initChoiceBlock('[data-st-recognition-root]', 'data-st-recognition', 'data-st-recognition-detail');
        initChoiceBlock('[data-st-type-root]', 'data-st-type', 'data-st-type-detail');
        initChoiceBlock('[data-st-evt-root]', 'data-st-evt', 'data-st-evt-detail');
    };

    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', initStrokeInteractions, { once: true });
    } else {
        initStrokeInteractions();
    }
})();
JS,
    'summary' => [
        'core_points' => [
            'Time is brain: know LKW, activate fast, and image early',
            'Non-contrast CT is the first imaging step because it excludes hemorrhage',
            'IV thrombolysis and thrombectomy depend on correct selection, pressure targets, and speed',
            'Stroke care continues beyond reperfusion with swallow safety, complication monitoring, and prevention',
        ],
        'pearl_points' => [
            'Check glucose in every suspected stroke before pushing the pathway forward',
            'Do not over-lower blood pressure without knowing the stroke treatment path',
            'Antithrombotic timing after thrombolysis is a safety issue, not an afterthought',
            'A safe stroke discharge is a prevention plan, not just a stable set of vitals',
        ],
        'callout_html' => 'Use the five-question quiz to lock in the imaging-first logic, reperfusion thresholds, and post-thrombolysis safety rules.',
    ],
    'quiz' => $quizData,
    'references' => [
        [
            'title' => 'Primary Guidelines',
            'icon' => 'fas fa-file-medical',
            'tone' => 'primary',
            'items' => [

                [
                    'text' => 'AHA/ASA 2019 Update: Early Management of Acute Ischemic Stroke',
                    'url' => 'https://pubmed.ncbi.nlm.nih.gov/31662037/',
                ],
                [
                    'text' => 'Tenecteplase vs alteplase evidence context for eligible AIS patients',
                    'url' => 'https://pubmed.ncbi.nlm.nih.gov/29766745/',
                ],
                [
                    'text' => 'AHA stroke guidelines and professional resources hub',
                    'url' => 'https://www.stroke.org/en/professionals/stroke-resource-library/guidelines',
                ],

                [
                    'text' => '2019 Update to the 2018 AHA/ASA Guidelines for Early Management of Acute Ischemic Stroke',
                    'url' => 'https://pubmed.ncbi.nlm.nih.gov/31662037/',
                ],
                [
                    'text' => 'AHA/ASA guidelines hub for stroke systems and reperfusion',
                    'url' => 'https://www.stroke.org/en/professionals/stroke-resource-library/guidelines',
                ],
                [
                    'text' => 'Endovascular thrombectomy evidence base for large-vessel occlusion',
                    'url' => 'https://pubmed.ncbi.nlm.nih.gov/31662037/',
                ]
            ],
        ],
        [
            'title' => 'Time-Critical Care',
            'icon' => 'fas fa-clock',
            'tone' => 'warning',
            'items' => [
                [
                    'text' => 'IV thrombolysis within eligible time windows (typically up to 4.5 h for selected patients)',
                    'url' => 'https://pubmed.ncbi.nlm.nih.gov/31662037/',
                ],
                [
                    'text' => 'BP generally <185/110 mm Hg before IV thrombolysis when indicated',
                    'url' => 'https://pubmed.ncbi.nlm.nih.gov/31662037/',
                ]
            ],
        ],
    ],
    'completion_cards' => [
        [
            'icon' => 'fas fa-brain',
            'title' => 'Knowledge Acquired',
            'text' => 'You reinforced rapid stroke recognition, imaging logic, and reperfusion thresholds.',
        ],
        [
            'icon' => 'fas fa-user-md',
            'title' => 'Clinical Skills',
            'text' => 'You improved your stroke-alert workflow, BP strategy, and post-thrombolysis safety decisions.',
        ],
        [
            'icon' => 'fas fa-award',
            'title' => 'Operational Readiness',
            'text' => 'You now have a cleaner ED framework for acute stroke from arrival through prevention planning.',
        ],
    ],
    'completion_message' => 'You have successfully completed the Acute Stroke Management course.',
];

require_once __DIR__ . '/../../includes/course_shell_renderer.php';
