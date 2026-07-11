<?php
/** @note PHP 8.4+ runtime target (EduBasic modernization) */
$diplopiaSlides = [
    [
        'nav_title' => 'Monocular vs Binocular',
        'title_html' => '<i class="fas fa-eye text-cyan-100"></i> The First Diplopia Split Is Monocular Versus Binocular',
        'subtitle' => 'That single distinction often changes the urgency of the whole visit.',
        'heading_html' => '<i class="fas fa-route"></i> Cover testing is the front-door branch point in double vision',
        'content_html' => 'True binocular diplopia disappears when either eye is covered and usually reflects ocular motor, orbital, neuromuscular, or brainstem disease. Monocular diplopia persists in one eye when the other is covered and is much more likely to reflect ocular surface, lens, or refractive pathology. In the ED, the cover test is often the fastest high-yield step after confirming the symptom is real.',
        'extra_html' => <<<'HTML'
<div class="dpx-interactive-block mt-6" data-dpx-split-root>
    <div class="dpx-choice-grid">
        <button type="button" class="dpx-choice is-active" data-dpx-split="binocular">
            <span class="dpx-choice-icon"><i class="fas fa-eye-slash"></i></span>
            <span class="dpx-choice-body">
                <strong>Binocular</strong>
                <span>Resolves when either eye is covered.</span>
            </span>
        </button>
        <button type="button" class="dpx-choice" data-dpx-split="monocular">
            <span class="dpx-choice-icon"><i class="fas fa-glasses"></i></span>
            <span class="dpx-choice-body">
                <strong>Monocular</strong>
                <span>Persists in one eye and shifts the lane.</span>
            </span>
        </button>
        <button type="button" class="dpx-choice" data-dpx-split="cover">
            <span class="dpx-choice-icon"><i class="fas fa-hand"></i></span>
            <span class="dpx-choice-body">
                <strong>Cover Test</strong>
                <span>The front-door branch point.</span>
            </span>
        </button>
        <button type="button" class="dpx-choice" data-dpx-split="urgent">
            <span class="dpx-choice-icon"><i class="fas fa-stopwatch"></i></span>
            <span class="dpx-choice-body">
                <strong>Urgency</strong>
                <span>Know which branch raises the stakes.</span>
            </span>
        </button>
    </div>
    <div class="dpx-detail-panel">
        <div data-dpx-split-detail="binocular">
            <h4>Binocular diplopia means alignment trouble</h4>
            <p>When the double vision disappears by covering either eye, the problem usually lives in ocular motility, orbit, neuromuscular junction, or brainstem pathways.</p>
            <ul>
                <li>This is the branch where aneurysm, stroke, myasthenia, and orbital disease stay visible.</li>
                <li>Do not over-reassure because acuity is normal.</li>
                <li>The rest of the workup should localize the pattern.</li>
            </ul>
        </div>
        <div data-dpx-split-detail="monocular" hidden>
            <h4>Monocular diplopia points somewhere else first</h4>
            <p>Persistent double vision in one eye more often reflects ocular surface, corneal, lens, or refractive pathology than a brainstem syndrome.</p>
            <ul>
                <li>It rarely starts as an urgent neuroimaging problem by itself.</li>
                <li>Use the history and eye exam to keep the pathway focused.</li>
                <li>This split prevents a lot of noisy workups.</li>
            </ul>
        </div>
        <div data-dpx-split-detail="cover" hidden>
            <h4>Why the cover test matters so much</h4>
            <p>The cover test is a small move with huge diagnostic value. Once it is done intentionally, the whole tree becomes cleaner.</p>
            <ul>
                <li>Make it an early bedside habit.</li>
                <li>Document the result clearly.</li>
                <li>Use it before you decide how urgent the complaint feels.</li>
            </ul>
        </div>
        <div data-dpx-split-detail="urgent" hidden>
            <h4>Which branch is usually more urgent?</h4>
            <p>Acute binocular diplopia is the branch more likely to represent cranial nerve, orbital, neuromuscular, or central neurologic disease that cannot wait.</p>
            <ul>
                <li>Binocular plus ptosis, pupil change, pain, or neuro findings is a true escalation story.</li>
                <li>Monocular patterns still deserve care, but usually through a different lens.</li>
                <li>Splitting the complaint early protects against over- and underreaction.</li>
            </ul>
        </div>
    </div>
</div>
<div class="grid-3 mt-6">
    <div class="icon-card">
        <i class="fas fa-eye-slash"></i>
        <h3>Binocular</h3>
        <p>Resolves when either eye is covered. Think cranial nerve, orbit, NMJ, or brainstem.</p>
    </div>
    <div class="icon-card">
        <i class="fas fa-glasses"></i>
        <h3>Monocular</h3>
        <p>Persists in one eye. Think ocular surface, lens, cornea, or refractive cause first.</p>
    </div>
    <div class="icon-card">
        <i class="fas fa-stopwatch"></i>
        <h3>Do It Early</h3>
        <p>The diagnosis tree becomes much cleaner once the cover test is done intentionally.</p>
    </div>
</div>
HTML,
        'flashcards' => [
            [
                'tone' => 'primary',
                'front_eyebrow' => 'Core split',
                'front_title' => 'What is the first question in a diplopia workup?',
                'front_body' => 'Answer before flipping.',
                'back_eyebrow' => 'Answer',
                'back_title' => 'Monocular or binocular?',
                'back_body' => 'That distinction rapidly shifts the differential from ocular causes toward neurologic, orbital, or neuromuscular causes.',
            ],
        ],
        'pearl' => 'If you do not separate monocular from binocular diplopia early, the rest of the workup gets noisier and less useful.',
    ],
    [
        'nav_title' => 'Red Flags',
        'title_html' => '<i class="fas fa-triangle-exclamation text-rose-100"></i> Some Diplopia Presentations Should Sound Like Stroke, Aneurysm, or Orbital Emergency Until Proven Otherwise',
        'subtitle' => 'Pain, ptosis, pupil change, neurologic deficits, trauma, and proptosis all raise the stakes.',
        'heading_html' => '<i class="fas fa-bolt"></i> The dangerous double-vision story usually announces itself in the history and focused exam',
        'content_html' => 'Acute binocular diplopia plus headache, anisocoria, ptosis, facial numbness, dysarthria, ataxia, weakness, severe eye pain, proptosis, fever, or recent trauma should not be treated as routine outpatient double vision. Recent ED series and neuro-ophthalmology literature show that urgent causes such as stroke, aneurysm, orbital disease, and cavernous sinus pathology remain common enough that a red-flag lens is necessary.',
        'extra_html' => <<<'HTML'
<div class="dpx-interactive-block mt-6" data-dpx-danger-root>
    <div class="dpx-choice-grid">
        <button type="button" class="dpx-choice is-active" data-dpx-danger="aneurysm">
            <span class="dpx-choice-icon"><i class="fas fa-burst"></i></span>
            <span class="dpx-choice-body">
                <strong>Aneurysm / CN III</strong>
                <span>Ptosis plus pupil change is dangerous.</span>
            </span>
        </button>
        <button type="button" class="dpx-choice" data-dpx-danger="stroke">
            <span class="dpx-choice-icon"><i class="fas fa-brain"></i></span>
            <span class="dpx-choice-body">
                <strong>Stroke / Brainstem</strong>
                <span>Ataxia, dysarthria, weakness, vertigo.</span>
            </span>
        </button>
        <button type="button" class="dpx-choice" data-dpx-danger="orbit">
            <span class="dpx-choice-icon"><i class="fas fa-eye"></i></span>
            <span class="dpx-choice-body">
                <strong>Orbit</strong>
                <span>Proptosis, pain, trauma, infection.</span>
            </span>
        </button>
        <button type="button" class="dpx-choice" data-dpx-danger="gca">
            <span class="dpx-choice-icon"><i class="fas fa-user-doctor"></i></span>
            <span class="dpx-choice-body">
                <strong>GCA / Mimics</strong>
                <span>Older patient with ischemic clues.</span>
            </span>
        </button>
    </div>
    <div class="dpx-detail-panel">
        <div data-dpx-danger-detail="aneurysm">
            <h4>Ptosis plus pupil change is not routine diplopia</h4>
            <p>Acute binocular diplopia with ptosis and anisocoria should raise compressive third-nerve palsy or aneurysm concern until imaging proves otherwise.</p>
            <ul>
                <li>This is an urgent vascular-imaging pathway.</li>
                <li>Pain makes the concern stronger, not weaker.</li>
                <li>Do not label it benign because the patient is otherwise awake.</li>
            </ul>
        </div>
        <div data-dpx-danger-detail="stroke" hidden>
            <h4>Brainstem or vascular red flags</h4>
            <p>Ataxia, dysarthria, weakness, numbness, vertigo, or other neurologic findings make acute binocular diplopia a central nervous system problem until proven otherwise.</p>
            <ul>
                <li>These patients need localization-driven neurovascular imaging.</li>
                <li>Diplopia can be the front-door sign of posterior circulation disease.</li>
                <li>Transient symptoms do not make the vascular story disappear.</li>
            </ul>
        </div>
        <div data-dpx-danger-detail="orbit" hidden>
            <h4>Orbit red flags change the branch</h4>
            <p>Proptosis, painful eye movement, trauma, lid edema, chemosis, fever, or entrapment clues shift the workup toward orbital disease.</p>
            <ul>
                <li>Think cellulitis, blowout fracture, entrapment, orbital apex, or thyroid eye disease.</li>
                <li>CT orbits becomes the right test when the exam points there.</li>
                <li>A painful swollen orbit is an escalation complaint, not a follow-up complaint.</li>
            </ul>
        </div>
        <div data-dpx-danger-detail="gca" hidden>
            <h4>Do not miss the older patient with ischemic clues</h4>
            <p>New diplopia in an older adult with headache, jaw claudication, scalp tenderness, or visual symptoms should keep giant cell arteritis high on the emergency list.</p>
            <ul>
                <li>GCA threatens both eyes and carries stroke risk.</li>
                <li>ESR, CRP, steroids, and urgent specialty framing matter.</li>
                <li>This is not just “diplopia plus headache.”</li>
            </ul>
        </div>
    </div>
</div>
<div class="grid-2 mt-6">
    <div class="card" style="border-left: 4px solid var(--danger);">
        <h3 style="font-weight: 700; margin-bottom: 0.75rem;">High-risk combinations</h3>
        <ul class="space-y-2">
            <li>Diplopia plus severe headache or neck pain</li>
            <li>Diplopia with ptosis or pupil asymmetry</li>
            <li>Diplopia with ataxia, dysarthria, weakness, or sensory loss</li>
            <li>Diplopia after trauma, with proptosis, or with suspected orbital infection</li>
        </ul>
    </div>
    <div class="card" style="border-left: 4px solid var(--warning);">
        <h3 style="font-weight: 700; margin-bottom: 0.75rem;">Do not over-reassure</h3>
        <ul class="space-y-2">
            <li>Transient symptoms can still be vascular</li>
            <li>Normal visual acuity does not rule out dangerous binocular diplopia</li>
            <li>An isolated palsy is not automatically benign if the history is wrong</li>
        </ul>
    </div>
</div>
HTML,
        'micro_check' => [
            'tone' => 'danger',
            'eyebrow' => 'Red-flag branch',
            'title' => 'Quick Danger Decision',
            'prompt' => 'Which diplopia presentation should immediately raise concern for urgent neurovascular or compressive pathology?',
            'options' => [
                'A' => 'Monocular double vision that persists in one eye only',
                'B' => 'Acute binocular diplopia with ptosis and a dilated pupil',
                'C' => 'Stable chronic refractive blur',
                'D' => 'Occasional ghosting after dry-eye symptoms only',
            ],
            'answer' => 'B',
            'explanation' => 'Acute binocular diplopia with ptosis and anisocoria raises concern for a compressive third-nerve palsy or aneurysm.',
            'success_message' => 'Correct. That combination belongs in an urgent imaging pathway.',
            'failure_message' => 'The dangerous pattern is binocular diplopia with ptosis and pupil change.',
        ],
        'pearl' => 'Double vision becomes a true emergency when it comes with the wrong neurologic or orbital company.',
    ],
    [
        'nav_title' => 'Localize the Pattern',
        'title_html' => '<i class="fas fa-map-signs text-indigo-100"></i> Diplopia Workups Get Faster When the Eye Movement Pattern Is Named, Not Just Described',
        'subtitle' => 'Direction of worsening, ptosis, and associated cranial nerve findings help localize the lesion.',
        'heading_html' => '<i class="fas fa-location-dot"></i> Horizontal, vertical, and oblique patterns can point toward the nerve, muscle, or brainstem region',
        'content_html' => 'The focused exam should document whether the diplopia is horizontal, vertical, or oblique, which gaze makes it worse, whether there is ptosis or anisocoria, and whether there are additional cranial nerve or brainstem findings. Recent acute binocular diplopia studies emphasize that “ophthalmoparesis plus” findings such as vertigo, internuclear signs, sensory deficits, or other neurologic symptoms make a central cause more likely.',
        'extra_html' => <<<'HTML'
<div class="grid-3 mt-6">
    <div class="card">
        <h3 style="font-weight: 700; margin-bottom: 0.75rem;">Horizontal</h3>
        <p style="margin: 0;">Often points toward VI palsy, internuclear patterns, or restrictive orbital processes.</p>
    </div>
    <div class="card">
        <h3 style="font-weight: 700; margin-bottom: 0.75rem;">Vertical</h3>
        <p style="margin: 0;">Can fit IV palsy, skew deviation, orbital disease, or brainstem pathology.</p>
    </div>
    <div class="card">
        <h3 style="font-weight: 700; margin-bottom: 0.75rem;">Oblique or mixed</h3>
        <p style="margin: 0;">Raises the odds of III palsy, multiple cranial nerve involvement, or complex orbital disease.</p>
    </div>
</div>
HTML,
        'flashcards' => [
            [
                'tone' => 'primary',
                'front_eyebrow' => 'Recall',
                'front_title' => 'Localize the Pattern',
                'front_body' => 'What exam detail must you state to localize diplopia?',
                'back_eyebrow' => 'Pearl',
                'back_title' => 'Remember',
                'back_body' => 'If the exam never states where the diplopia worsens, the localization workup is already weaker.',
            ],
        ],
        'pearl' => 'If the exam never states where the diplopia worsens, the localization workup is already weaker.',
    ],
    [
        'nav_title' => 'Third Nerve and Aneurysm',
        'title_html' => '<i class="fas fa-burst text-amber-100"></i> A Painful or Pupil-Involving Third-Nerve Palsy Is an Aneurysm Story Until It Is Not',
        'subtitle' => 'The safest habit is to treat acute CN III palsy with anisocoria as compressive until proven otherwise.',
        'heading_html' => '<i class="fas fa-user-injured"></i> Ptosis, ophthalmoplegia, and pupil change are not routine outpatient findings',
        'content_html' => 'AAO neuro-ophthalmology guidance still supports urgent neuroimaging and angiographic evaluation when acute third-nerve palsy is accompanied by pupil involvement, pain, or other concerning features. A posterior communicating artery aneurysm remains the classic dangerous cause. Even pupil-sparing palsies deserve context-aware evaluation rather than automatic reassurance.',
        'extra_html' => <<<'HTML'
<div class="card mt-6" style="border-top: 4px solid var(--danger);">
    <h3 style="font-weight: 700; margin-bottom: 1rem;"><i class="fas fa-siren-on"></i> Do not miss</h3>
    <ul class="space-y-2">
        <li>Ptosis with limited up, down, and medial gaze</li>
        <li>Unequal pupils or a new dilated pupil</li>
        <li>Headache, eye pain, or sudden onset</li>
        <li>Need for urgent CTA, MRA, or equivalent aneurysm workup</li>
    </ul>
</div>
HTML,
        'flashcards' => [
            [
                'tone' => 'danger',
                'front_eyebrow' => 'Never-miss pattern',
                'front_title' => 'What dangerous cause must stay high for acute CN III palsy with pupil involvement?',
                'front_body' => 'Answer before you flip.',
                'back_eyebrow' => 'Answer',
                'back_title' => 'Posterior communicating artery aneurysm',
                'back_body' => 'Painful or pupil-involving CN III palsy deserves urgent compressive and aneurysm evaluation.',
            ],
        ],
        'pearl' => 'A new dilated pupil changes the whole urgency of a diplopia case.',
    ],
    [
        'nav_title' => 'Brainstem and Cavernous Sinus',
        'title_html' => '<i class="fas fa-brain text-sky-100"></i> Multiple Cranial Nerves, Facial Numbness, Ataxia, or Internuclear Signs Push the Lesion Central',
        'subtitle' => 'The exam should actively look for “ophthalmoparesis plus,” not only count extraocular movement deficits.',
        'heading_html' => '<i class="fas fa-network-wired"></i> Brainstem and cavernous sinus disease usually announce themselves with companions',
        'content_html' => 'Central causes of acute binocular diplopia are more likely when there is vertigo, imbalance, ataxia, dysarthria, facial sensory change, Horner features, multiple ocular motor nerves involved, or internuclear ophthalmoplegia. Cavernous sinus lesions especially become likely when CN III, IV, VI, and trigeminal findings travel together. These are imaging-and-consult pathways, not “watch and wait” pathways.',
        'extra_html' => <<<'HTML'
<div class="grid-2 mt-6">
    <div class="card">
        <h3 style="font-weight: 700; margin-bottom: 0.75rem;">Think brainstem or stroke</h3>
        <ul class="space-y-2">
            <li>Diplopia with dysarthria, ataxia, weakness, or sensory change</li>
            <li>Internuclear ophthalmoplegia or skew deviation pattern</li>
            <li>Vertigo or gait instability with ocular motor findings</li>
        </ul>
    </div>
    <div class="card">
        <h3 style="font-weight: 700; margin-bottom: 0.75rem;">Think cavernous sinus or orbital apex</h3>
        <ul class="space-y-2">
            <li>Multiple ocular motor nerves involved together</li>
            <li>CN V pain or numbness</li>
            <li>Proptosis, chemosis, orbital pain, or optic nerve compromise</li>
        </ul>
    </div>
</div>
HTML,
        'flashcards' => [
            [
                'tone' => 'info',
                'front_eyebrow' => 'Recall',
                'front_title' => 'Brainstem and Cavernous Sinus',
                'front_body' => 'Which “small” extra sign makes diplopia dangerous?',
                'back_eyebrow' => 'Pearl',
                'back_title' => 'Remember',
                'back_body' => 'The extra neurologic sign that seems small is often the clue that makes the diplopia dangerous.',
            ],
        ],
        'pearl' => 'The extra neurologic sign that seems small is often the clue that makes the diplopia dangerous.',
    ],
    [
        'nav_title' => 'Orbit and Trauma',
        'title_html' => '<i class="fas fa-user-shield text-green-100"></i> Proptosis, Chemosis, Lid Swelling, or Trauma Shift the Workup Toward the Orbit',
        'subtitle' => 'Orbital cellulitis, thyroid eye disease, orbital apex disease, and blowout fracture all create distinctive diplopia patterns.',
        'heading_html' => '<i class="fas fa-mask-face"></i> The orbit should be examined as carefully as the pupils and motility',
        'content_html' => 'Orbital disease becomes more likely when diplopia is associated with proptosis, lid edema, pain with eye movement, restricted motility, redness, fever, or facial trauma. CT orbits is high yield when fracture, entrapment, orbital infection, or orbital mass is suspected. The adult ACR orbit and vision guidance supports targeted orbital imaging when the clinical exam already points there.',
        'extra_html' => <<<'HTML'
<div class="grid-3 mt-6">
    <div class="card">
        <h3 style="font-weight: 700; margin-bottom: 0.75rem;">Trauma</h3>
        <p style="margin: 0;">Think entrapment or blowout fracture, especially with vertical gaze pain or numb infraorbital region.</p>
    </div>
    <div class="card">
        <h3 style="font-weight: 700; margin-bottom: 0.75rem;">Orbital infection</h3>
        <p style="margin: 0;">Pain, fever, swelling, and painful eye movement demand rapid imaging and treatment.</p>
    </div>
    <div class="card">
        <h3 style="font-weight: 700; margin-bottom: 0.75rem;">Thyroid eye disease</h3>
        <p style="margin: 0;">Restrictive diplopia, lid retraction, and proptosis push the diagnosis toward the orbit rather than the brainstem.</p>
    </div>
</div>
HTML,
        'flashcards' => [
            [
                'tone' => 'warning',
                'front_eyebrow' => 'Recall',
                'front_title' => 'Orbit and Trauma',
                'front_body' => 'How should a swollen painful orbit be reframed?',
                'back_eyebrow' => 'Pearl',
                'back_title' => 'Remember',
                'back_body' => 'A swollen painful orbit is not just an eye complaint. It is an imaging-and-escalation complaint.',
            ],
        ],
        'pearl' => 'A swollen painful orbit is not just an eye complaint. It is an imaging-and-escalation complaint.',
    ],
    [
        'nav_title' => 'Myasthenia and GCA',
        'title_html' => '<i class="fas fa-shield-heart text-violet-100"></i> Ocular Myasthenia and Giant Cell Arteritis Are Two High-Yield Mimics With Very Different Risks',
        'subtitle' => 'One threatens fatigable neuromuscular weakness. The other threatens irreversible vision loss and stroke risk.',
        'heading_html' => '<i class="fas fa-user-doctor"></i> Pattern recognition matters because these diagnoses can be missed if the team thinks only in cranial-nerve terms',
        'content_html' => 'Ocular myasthenia gravis can mimic almost any painless binocular diplopia pattern and should be considered when ptosis or diplopia fluctuates or fatigues, especially if there are bulbar or respiratory symptoms. Giant cell arteritis should be considered in older adults with new diplopia, headache, jaw claudication, scalp tenderness, or visual symptoms. AAO guidance treats GCA as an ophthalmologic emergency because untreated ischemic injury can become bilateral quickly.',
        'extra_html' => <<<'HTML'
<div class="grid-2 mt-6">
    <div class="card" style="border-left: 4px solid var(--warning);">
        <h3 style="font-weight: 700; margin-bottom: 0.75rem;">Think ocular myasthenia when</h3>
        <ul class="space-y-2">
            <li>Ptosis or diplopia fluctuates during the day</li>
            <li>Exam pattern does not fit a single nerve well</li>
            <li>Dysphagia, dysarthria, or dyspnea raise concern for generalized disease</li>
        </ul>
    </div>
    <div class="card" style="border-left: 4px solid var(--danger);">
        <h3 style="font-weight: 700; margin-bottom: 0.75rem;">Think GCA when</h3>
        <ul class="space-y-2">
            <li>Age over 50 with new headache or jaw claudication</li>
            <li>Diplopia plus visual symptoms or constitutional symptoms</li>
            <li>You need ESR, CRP, urgent specialty input, and steroid urgency framing</li>
        </ul>
    </div>
</div>
HTML,
        'micro_check' => [
            'tone' => 'warning',
            'eyebrow' => 'Dangerous mimic',
            'title' => 'Quick Age-Based Decision',
            'prompt' => 'Which patient with diplopia most strongly pushes giant cell arteritis onto the emergency differential?',
            'options' => [
                'A' => 'A 22-year-old with dry eye and monocular ghosting',
                'B' => 'A 68-year-old with new diplopia, headache, and jaw claudication',
                'C' => 'A child with chronic strabismus',
                'D' => 'A patient with stable refractive blur only',
            ],
            'answer' => 'B',
            'explanation' => 'New diplopia with headache and jaw claudication in an older adult should make GCA a high-priority emergency consideration.',
            'success_message' => 'Correct. That is a GCA-risk pattern until proved otherwise.',
            'failure_message' => 'Look for the older patient with new diplopia plus systemic ischemic clues.',
        ],
        'flashcards' => [
            [
                'tone' => 'success',
                'front_eyebrow' => 'Recall',
                'front_title' => 'Myasthenia and GCA',
                'front_body' => 'Why can diplopia threaten more than one eye?',
                'back_eyebrow' => 'Pearl',
                'back_title' => 'Remember',
                'back_body' => 'Diplopia can be the first clue to a disease that threatens both eyes, not just eye movement comfort.',
            ],
        ],
        'pearl' => 'Diplopia can be the first clue to a disease that threatens both eyes, not just eye movement comfort.',
    ],
    [
        'nav_title' => 'Imaging Strategy',
        'title_html' => '<i class="fas fa-camera text-emerald-100"></i> Imaging Should Follow the Localization, Not the Anxiety',
        'subtitle' => 'CTA or MRA, MRI brain, MRI orbits, and CT orbits all have roles when chosen for the right question.',
        'heading_html' => '<i class="fas fa-crosshairs"></i> The safest imaging plan is targeted enough to answer the actual danger in front of you',
        'content_html' => 'Acute painful or pupil-involving CN III palsy pushes CTA or MRA. Stroke-like or brainstem-localizing symptoms push urgent brain and vascular imaging. Proptosis, trauma, orbital pain, or entrapment patterns push orbital imaging. Monocular diplopia without neurologic or orbital red flags rarely needs urgent neuroimaging. Recent ED audits show that over-imaging low-risk diplopia remains common when the history and exam are not used well.',
        'extra_html' => <<<'HTML'
<div class="dpx-interactive-block mt-6" data-dpx-imaging-root>
    <div class="dpx-choice-grid">
        <button type="button" class="dpx-choice is-active" data-dpx-imaging="cta">
            <span class="dpx-choice-icon"><i class="fas fa-camera"></i></span>
            <span class="dpx-choice-body">
                <strong>CTA / MRA</strong>
                <span>Painful or pupil-involving CN III, aneurysm, dissection.</span>
            </span>
        </button>
        <button type="button" class="dpx-choice" data-dpx-imaging="mri">
            <span class="dpx-choice-icon"><i class="fas fa-brain"></i></span>
            <span class="dpx-choice-body">
                <strong>MRI Brain</strong>
                <span>Central ocular motor or brainstem patterns.</span>
            </span>
        </button>
        <button type="button" class="dpx-choice" data-dpx-imaging="orbits">
            <span class="dpx-choice-icon"><i class="fas fa-eye"></i></span>
            <span class="dpx-choice-body">
                <strong>CT Orbits</strong>
                <span>Trauma, entrapment, cellulitis, orbital signs.</span>
            </span>
        </button>
        <button type="button" class="dpx-choice" data-dpx-imaging="none">
            <span class="dpx-choice-icon"><i class="fas fa-shield-heart"></i></span>
            <span class="dpx-choice-body">
                <strong>Not Every Case</strong>
                <span>Monocular low-risk patterns should stay targeted.</span>
            </span>
        </button>
    </div>
    <div class="dpx-detail-panel">
        <div data-dpx-imaging-detail="cta">
            <h4>When vascular imaging is the right answer</h4>
            <p>Painful or pupil-involving third-nerve palsy, aneurysm concern, or dissection-style history should push CTA or MRA up front.</p>
            <ul>
                <li>Choose vascular imaging to answer a vascular question.</li>
                <li>The wrong imaging delay can miss the dangerous diagnosis.</li>
                <li>Localization should drive urgency and modality.</li>
            </ul>
        </div>
        <div data-dpx-imaging-detail="mri" hidden>
            <h4>When MRI brain is the better path</h4>
            <p>Brainstem-localizing signs, internuclear patterns, ataxia, dysarthria, sensory loss, or central ocular motor syndromes often need MRI brain with or without vascular imaging.</p>
            <ul>
                <li>This is the central-cause lane.</li>
                <li>Do not default to a generic scan when the localization is already telling you more.</li>
                <li>Use the exam to decide what the MRI needs to answer.</li>
            </ul>
        </div>
        <div data-dpx-imaging-detail="orbits" hidden>
            <h4>When the orbit needs the scan</h4>
            <p>Trauma, entrapment, orbital pain, swelling, proptosis, or orbital infection clues make CT orbits the higher-yield study.</p>
            <ul>
                <li>Order orbit imaging when the pathology likely lives there.</li>
                <li>Do not bury orbital disease in a generic neurologic workup.</li>
                <li>The exam should be able to explain why you picked this path.</li>
            </ul>
        </div>
        <div data-dpx-imaging-detail="none" hidden>
            <h4>Good care is not scanning every monocular complaint</h4>
            <p>Low-risk monocular diplopia without neurologic or orbital red flags usually deserves a targeted ocular pathway rather than automatic urgent neuroimaging.</p>
            <ul>
                <li>Localization protects against over-imaging as much as missed imaging.</li>
                <li>The first split keeps the workup disciplined.</li>
                <li>Do not treat every double-vision complaint like a brainstem syndrome.</li>
            </ul>
        </div>
    </div>
</div>
<div class="card mt-6" style="border-top: 4px solid var(--primary);">
    <h3 style="font-weight: 700; margin-bottom: 1rem;"><i class="fas fa-list-check"></i> High-yield imaging rules</h3>
    <ul class="space-y-2">
        <li>CTA or MRA for suspected aneurysm, dissection, or painful CN III palsy</li>
        <li>MRI brain with or without vascular imaging for central ocular motor syndromes</li>
        <li>CT orbits for trauma, entrapment, cellulitis, or strong orbital-localizing signs</li>
        <li>Do not reflexively scan every monocular diplopia patient as if they had a brainstem syndrome</li>
    </ul>
</div>
HTML,
        'pearl' => 'Good imaging in diplopia is built on localization, not on a generic fear of missing something somewhere.',
    ],
    [
        'nav_title' => 'Disposition',
        'title_html' => '<i class="fas fa-door-open text-teal-100"></i> Diplopia Disposition Depends on Whether the Team Can Explain the Pattern and Trust the Follow-Up Path',
        'subtitle' => 'A benign-looking isolated palsy is different from a red-flag binocular syndrome with uncertain localization.',
        'heading_html' => '<i class="fas fa-house-chimney-medical"></i> Safe discharge in diplopia requires a believable low-risk story, not just stable vital signs',
        'content_html' => 'Urgent admission or same-day specialty escalation is more likely when there is aneurysm concern, stroke concern, cavernous sinus or orbital apex pathology, orbital infection, significant trauma, severe pain, progressive symptoms, or generalized myasthenic features. Selected isolated low-risk patterns may be managed with close follow-up, but only after dangerous causes are deliberately excluded and return precautions are explicit.',
        'extra_html' => <<<'HTML'
<div class="grid-2 mt-6">
    <div class="card">
        <h3 style="font-weight: 700; margin-bottom: 0.75rem;">Escalate now when</h3>
        <ul class="space-y-2">
            <li>Pupil-involving CN III palsy or aneurysm concern</li>
            <li>Brainstem or stroke-localizing findings</li>
            <li>Orbital cellulitis, orbital compartment concern, or major trauma</li>
            <li>Bulbar, respiratory, or generalized weakness suggesting myasthenic crisis risk</li>
        </ul>
    </div>
    <div class="card">
        <h3 style="font-weight: 700; margin-bottom: 0.75rem;">Discharge becomes safer when</h3>
        <ul class="space-y-2">
            <li>The pattern is low risk and well localized</li>
            <li>Urgent dangerous causes have been deliberately addressed</li>
            <li>Neuro-ophthalmology, ophthalmology, or neurology follow-up is believable</li>
            <li>Return precautions are explicit for headache, pupil change, weakness, or worsening diplopia</li>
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
                'back_body' => 'In diplopia, the safest discharge is the one where you can clearly say why the dangerous pathways no longer fit.',
            ],
        ],
        'pearl' => 'In diplopia, the safest discharge is the one where you can clearly say why the dangerous pathways no longer fit.',
    ],
];

$quizData = [
    [
        'q' => 'What is the highest-yield first branch in a diplopia evaluation?',
        'opts' => [
            'A' => 'Monocular versus binocular',
            'B' => 'Left eye versus right eye only',
            'C' => 'Morning versus evening only',
            'D' => 'Whether the patient is wearing glasses',
        ],
        'ans' => 'A',
        'exp' => 'The monocular-versus-binocular split rapidly changes the differential and urgency.',
    ],
    [
        'q' => 'Which diplopia pattern most strongly suggests urgent aneurysm workup?',
        'opts' => [
            'A' => 'Monocular diplopia with dry eye symptoms',
            'B' => 'Acute binocular diplopia with ptosis and pupil involvement',
            'C' => 'Stable childhood strabismus',
            'D' => 'Chronic refractive blur',
        ],
        'ans' => 'B',
        'exp' => 'Acute CN III palsy with anisocoria or pain should be treated as a compressive or aneurysmal emergency until proved otherwise.',
    ],
    [
        'q' => 'What feature most strongly pushes acute binocular diplopia toward a central cause?',
        'opts' => [
            'A' => 'Ataxia or other neurologic deficits',
            'B' => 'Improved vision with pinhole testing',
            'C' => 'Monocular ghosting only',
            'D' => 'Dry eye symptoms only',
        ],
        'ans' => 'A',
        'exp' => 'Ataxia, vertigo, dysarthria, sensory loss, or other neurologic findings make a central cause more likely.',
    ],
    [
        'q' => 'Which diplopia patient should trigger giant cell arteritis concern?',
        'opts' => [
            'A' => 'A 19-year-old with contact lens discomfort',
            'B' => 'A 68-year-old with new diplopia, headache, and jaw claudication',
            'C' => 'A child with chronic amblyopia',
            'D' => 'A patient with simple dry eye',
        ],
        'ans' => 'B',
        'exp' => 'New diplopia with ischemic or inflammatory clues in an older adult should raise concern for giant cell arteritis.',
    ],
    [
        'q' => 'Which statement about diplopia imaging is best?',
        'opts' => [
            'A' => 'Every diplopia patient needs the same head CT',
            'B' => 'Imaging should follow localization and red flags, such as CTA or MRA for painful CN III palsy and CT orbits for trauma or orbital signs',
            'C' => 'Monocular diplopia always needs urgent neuroimaging',
            'D' => 'Imaging can replace the eye movement exam',
        ],
        'ans' => 'B',
        'exp' => 'The safest imaging strategy in diplopia is targeted to the localization and red flags rather than one generic study for everyone.',
    ],
];

$courseConfig = [
    'title' => 'Emergency Diplopia Evaluation',
    'subtitle' => 'Monocular vs Binocular Sorting, Red Flags, CN III and Aneurysm, Brainstem and Orbital Patterns, Myasthenia, GCA, Imaging, and Disposition',
    'author' => 'AAliMD',
    'year' => '2026',
    'theme' => 'theme-diplopia.css',
    'estimated_minutes' => 22,
    'hero' => [
        'icon' => 'fas fa-eye',
        'eyebrow' => 'Focused Neuro-Ophthalmic Course',
        'title' => 'Diplopia care gets safer when the clinician localizes the pattern early instead of treating every double-vision complaint the same way.',
        'description' => 'This shell course teaches the ED approach to diplopia: monocular-versus-binocular sorting, red flags, ocular motor localization, aneurysm-risk CN III palsy, central and orbital syndromes, myasthenia and giant cell arteritis, imaging strategy, and disposition.',
        'highlights' => [
            ['icon' => 'fas fa-book-open', 'title' => count($diplopiaSlides) . ' Learning Slides', 'text' => 'From first split to safe escalation'],
            ['icon' => 'fas fa-burst', 'title' => 'Aneurysm Awareness', 'text' => 'Built to keep pupil-involving CN III palsy high risk'],
            ['icon' => 'fas fa-clipboard-check', 'title' => count($quizData) . ' Quiz Questions', 'text' => 'Rapid retention for localization and imaging decisions'],
        ],
        'callout_title' => 'Clinical Theme',
        'callout_html' => 'Use this course as the ED front-door map for dangerous and not-dangerous diplopia. It is designed to reduce missed aneurysm, stroke, orbital, and inflammatory cases.',
    ],
    'objectives' => [
        [
            'title' => 'Knowledge Goals',
            'icon' => 'fas fa-brain',
            'items' => [
                'Recognize the high-yield first branches and red flags in acute diplopia',
                'Understand how ocular motor patterns, pupils, and associated neurologic findings drive localization',
                'Identify when aneurysm, stroke, orbital disease, myasthenia, or giant cell arteritis should dominate the workup',
            ],
        ],
        [
            'title' => 'Clinical Skills',
            'icon' => 'fas fa-stethoscope',
            'items' => [
                'Separate monocular from binocular diplopia quickly at the bedside',
                'Choose more targeted imaging and escalation paths based on localization rather than generic scanning',
                'Make safer disposition decisions for low-risk isolated patterns versus urgent neuro-ophthalmic emergencies',
            ],
        ],
    ],
    'inline_style' => <<<'CSS'
.dpx-interactive-block {
    margin-top: 1.5rem;
    border: 1px solid rgba(59, 130, 246, 0.14);
    background:
        radial-gradient(circle at top left, rgba(99, 102, 241, 0.16), transparent 42%),
        linear-gradient(145deg, rgba(255, 255, 255, 0.97), rgba(238, 242, 255, 0.94));
    border-radius: 24px;
    padding: 1.2rem;
    box-shadow: 0 20px 40px rgba(15, 23, 42, 0.08);
}

.dpx-choice-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(180px, 1fr));
    gap: 0.85rem;
}

.dpx-choice {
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

.dpx-choice:hover,
.dpx-choice:focus-visible {
    transform: translateY(-2px);
    border-color: rgba(59, 130, 246, 0.38);
    box-shadow: 0 12px 24px rgba(99, 102, 241, 0.16);
    outline: none;
}

.dpx-choice.is-active {
    background: linear-gradient(135deg, rgba(99, 102, 241, 0.16), rgba(14, 165, 233, 0.1));
    border-color: rgba(99, 102, 241, 0.38);
    box-shadow: 0 16px 30px rgba(99, 102, 241, 0.16);
}

.dpx-choice-icon {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    width: 2.5rem;
    height: 2.5rem;
    border-radius: 999px;
    background: linear-gradient(135deg, rgba(99, 102, 241, 0.18), rgba(14, 165, 233, 0.14));
    color: #4f46e5;
    flex-shrink: 0;
}

.dpx-choice-body {
    display: flex;
    flex-direction: column;
    gap: 0.18rem;
}

.dpx-choice-body strong {
    font-size: 0.98rem;
    font-weight: 800;
}

.dpx-choice-body span {
    font-size: 0.83rem;
    color: var(--text-muted);
}

.dpx-detail-panel {
    margin-top: 1rem;
    border-radius: 20px;
    padding: 1rem 1.1rem;
    background: rgba(255, 255, 255, 0.82);
    border: 1px solid rgba(148, 163, 184, 0.2);
}

.dpx-detail-panel h4 {
    margin: 0 0 0.55rem;
    font-size: 1rem;
    font-weight: 800;
    color: #3730a3;
}

.dpx-detail-panel p {
    margin: 0;
    color: var(--text-main);
}

.dpx-detail-panel ul {
    margin: 0.9rem 0 0;
    padding-left: 1.15rem;
}

.dpx-detail-panel li + li {
    margin-top: 0.38rem;
}

body:is(html[data-theme="dark"], html.dark-mode, body.dark-mode, .dark-mode) .dpx-interactive-block {
    border-color: rgba(129, 140, 248, 0.2);
    background:
        radial-gradient(circle at top left, rgba(99, 102, 241, 0.18), transparent 42%),
        linear-gradient(145deg, rgba(15, 23, 42, 0.96), rgba(30, 41, 59, 0.94));
    box-shadow: 0 22px 42px rgba(2, 6, 23, 0.34);
}

body:is(html[data-theme="dark"], html.dark-mode, body.dark-mode, .dark-mode) .dpx-choice {
    background: rgba(15, 23, 42, 0.78);
    border-color: rgba(129, 140, 248, 0.22);
}

body:is(html[data-theme="dark"], html.dark-mode, body.dark-mode, .dark-mode) .dpx-choice.is-active {
    background: linear-gradient(135deg, rgba(79, 70, 229, 0.28), rgba(14, 165, 233, 0.16));
    border-color: rgba(129, 140, 248, 0.3);
}

body:is(html[data-theme="dark"], html.dark-mode, body.dark-mode, .dark-mode) .dpx-choice-icon {
    color: #c7d2fe;
    background: linear-gradient(135deg, rgba(99, 102, 241, 0.22), rgba(14, 165, 233, 0.16));
}

body:is(html[data-theme="dark"], html.dark-mode, body.dark-mode, .dark-mode) .dpx-choice-body strong,
body:is(html[data-theme="dark"], html.dark-mode, body.dark-mode, .dark-mode) .dpx-detail-panel h4,
body:is(html[data-theme="dark"], html.dark-mode, body.dark-mode, .dark-mode) .dpx-detail-panel p,
body:is(html[data-theme="dark"], html.dark-mode, body.dark-mode, .dark-mode) .dpx-detail-panel li {
    color: #e2e8f0;
}

body:is(html[data-theme="dark"], html.dark-mode, body.dark-mode, .dark-mode) .dpx-choice-body span {
    color: #cbd5e1;
}

body:is(html[data-theme="dark"], html.dark-mode, body.dark-mode, .dark-mode) .dpx-detail-panel {
    background: rgba(15, 23, 42, 0.74);
    border-color: rgba(129, 140, 248, 0.16);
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
        initChoiceBlock('[data-dpx-split-root]', 'data-dpx-split', 'data-dpx-split-detail');
        initChoiceBlock('[data-dpx-danger-root]', 'data-dpx-danger', 'data-dpx-danger-detail');
        initChoiceBlock('[data-dpx-imaging-root]', 'data-dpx-imaging', 'data-dpx-imaging-detail');
    });
})();
JS,
    'slides' => $diplopiaSlides,
    'summary' => [
        'core_points' => [
            'The first diplopia split is monocular versus binocular',
            'Acute binocular diplopia with ptosis, pupil change, neurologic deficits, or orbital signs is high risk',
            'Painful or pupil-involving CN III palsy should be treated as compressive or aneurysmal until proved otherwise',
            'Imaging should follow localization: vascular imaging for aneurysm risk, brain imaging for central syndromes, and orbital imaging for orbital patterns',
        ],
        'pearl_points' => [
            'Cover testing and a good motility exam prevent a lot of unnecessary and low-yield imaging',
            'The small additional sign such as ataxia, numbness, or proptosis often makes the diagnosis path obvious',
            'Ocular myasthenia and giant cell arteritis are easy to miss if the clinician thinks only in single-nerve terms',
            'A safe diplopia discharge requires a believable low-risk explanation and a trusted follow-up path',
        ],
        'callout_html' => 'Use the quiz to lock in the front-door diplopia split, aneurysm risk pattern, central red flags, GCA clue set, and targeted imaging strategy.',
    ],
    'quiz' => $quizData,
    'references' => [
        [
            'title' => 'ED and Neuro-Ophthalmic Evaluation',
            'icon' => 'fas fa-book-medical',
            'tone' => 'primary',
            'items' => [
                ['text' => 'Presentation, Management and Outcomes of Patients With Diplopia in the Emergency Department', 'url' => 'https://pubmed.ncbi.nlm.nih.gov/40580880/'],
                ['text' => 'Acute Binocular Diplopia: Peripheral or Central?', 'url' => 'https://pubmed.ncbi.nlm.nih.gov/32797299/'],
                ['text' => 'Evaluation of Diplopia by Emergency Medicine Physicians and Consulting Neurologists', 'url' => 'https://pubmed.ncbi.nlm.nih.gov/35500240/'],
            ],
        ],
        [
            'title' => 'Targeted Pattern Recognition',
            'icon' => 'fas fa-camera',
            'tone' => 'warning',
            'items' => [
                ['text' => 'Basic Approach to Diplopia', 'url' => 'https://eyewiki.aao.org/Basic_Approach_to_Diplopia'],
                ['text' => 'Acquired Oculomotor Nerve Palsy', 'url' => 'https://eyewiki.aao.org/Oculomotor_nerve_palsy'],
                ['text' => 'Giant Cell Arteritis', 'url' => 'https://eyewiki.aao.org/Giant_Cell_Arteritis'],
            ],
        ],
    ],
    'completion_cards' => [
        ['icon' => 'fas fa-eye', 'title' => 'Sharper First Split', 'text' => 'You now have a cleaner monocular-versus-binocular entry point for diplopia cases.'],
        ['icon' => 'fas fa-burst', 'title' => 'Better Red-Flag Detection', 'text' => 'You strengthened your recognition of aneurysm, stroke, and orbital warning patterns.'],
        ['icon' => 'fas fa-camera', 'title' => 'Targeted Imaging', 'text' => 'You can now match imaging and escalation more cleanly to the localization pattern.'],
    ],
    'completion_message' => 'You have successfully completed the Emergency Diplopia Evaluation course.',
];

require_once __DIR__ . '/../../includes/course_shell_renderer.php';
