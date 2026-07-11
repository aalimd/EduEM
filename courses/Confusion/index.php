<?php
/** @note PHP 8.4+ runtime target (EduBasic modernization) */
$confusionSlides = [
    [
        'nav_title' => 'Delirium First',
        'title_html' => '<i class="fas fa-brain text-indigo-100"></i> Acute Confusion in the ED Should Be Treated as Delirium Until Proven Otherwise',
        'subtitle' => 'In older adults especially, new confusion is usually a medical syndrome before it is a psychiatric diagnosis.',
        'heading_html' => '<i class="fas fa-triangle-exclamation"></i> Delirium is an emergency because it signals acute brain dysfunction',
        'content_html' => 'Confusion in the emergency department often represents delirium: an acute, fluctuating disorder of attention, awareness, and cognition caused by underlying illness, medication effects, environmental stress, or physiologic instability. The modern ED approach starts by assuming there is an acute cause to find, not by blaming age, dementia, or a vague behavioral label.',
        'extra_html' => <<<'HTML'
<div class="confusion-interactive-block mt-6" data-confusion-triage-root>
    <div class="confusion-choice-grid confusion-choice-grid--triage">
        <button type="button" class="confusion-choice is-active" data-confusion-choice="life-threatening">
            <span class="confusion-choice-icon"><i class="fas fa-exclamation-triangle"></i></span>
            <span class="confusion-choice-body">
                <strong>Life-Threatening</strong>
                <span>Do not miss the reversible killers in the first minutes.</span>
            </span>
        </button>
        <button type="button" class="confusion-choice" data-confusion-choice="time-sensitive">
            <span class="confusion-choice-icon"><i class="fas fa-clock"></i></span>
            <span class="confusion-choice-body">
                <strong>Time-Sensitive</strong>
                <span>Use a clock-driven first-pass so the workup does not drift.</span>
            </span>
        </button>
        <button type="button" class="confusion-choice" data-confusion-choice="team-approach">
            <span class="confusion-choice-icon"><i class="fas fa-user-doctor"></i></span>
            <span class="confusion-choice-body">
                <strong>Team Approach</strong>
                <span>Delirium gets safer when multiple disciplines close the same gaps.</span>
            </span>
        </button>
    </div>
    <div class="confusion-detail-panel">
        <div class="confusion-detail is-visible" data-confusion-detail="life-threatening">
            <h3><i class="fas fa-bolt"></i> First causes to rule out now</h3>
            <ul class="space-y-2">
                <li><strong>Sepsis and shock:</strong> especially pneumonia, abdominal infection, or occult urinary source when symptoms support it</li>
                <li><strong>Hypoxia or hypercarbia:</strong> low oxygen, tiring respiratory failure, or rising CO2 can present as confusion before collapse</li>
                <li><strong>Hypoglycemia:</strong> fingerstick glucose belongs in the first pass, not later in the workup</li>
                <li><strong>Stroke, seizure, or bleed:</strong> focal deficits, trauma, anticoagulation, headache, or postictal clues raise the stakes fast</li>
            </ul>
        </div>
        <div class="confusion-detail" data-confusion-detail="time-sensitive" hidden>
            <h3><i class="fas fa-stopwatch"></i> Clock-driven first 30 minutes</h3>
            <div class="confusion-mini-timeline">
                <div><strong>0 to 5 min</strong><span>ABCs, vitals, glucose, oxygenation, immediate collateral.</span></div>
                <div><strong>5 to 15 min</strong><span>Medication review, focused neurologic exam, ECG, and targeted labs.</span></div>
                <div><strong>15 to 30 min</strong><span>Selective CT, infection testing, retention/constipation checks, and cause-directed treatment.</span></div>
            </div>
        </div>
        <div class="confusion-detail" data-confusion-detail="team-approach" hidden>
            <h3><i class="fas fa-user-group"></i> Who closes the delirium gaps?</h3>
            <div class="confusion-tag-grid">
                <span>ED physician: stabilizes and directs the cause hunt</span>
                <span>Nursing: repeats orientation, checks retention, pain, hydration, and behavior trends</span>
                <span>Family or caregiver: gives baseline function and confirms fluctuation</span>
                <span>Pharmacy: spots deliriogenic drugs, withdrawal risk, and safer medication choices</span>
            </div>
        </div>
    </div>
</div>
HTML,
        'flashcards' => [
            [
                'tone' => 'danger',
                'front_eyebrow' => 'Core framing',
                'front_title' => 'What should acute confusion trigger in the ED?',
                'front_body' => 'Answer before you flip.',
                'back_eyebrow' => 'Answer',
                'back_title' => 'A delirium-first medical evaluation',
                'back_body' => 'New confusion should trigger a search for acute illness, medications, physiologic stress, or environmental precipitant rather than casual reassurance.',
            ],
        ],
        'pearl' => 'Calling a patient confused is not a diagnosis. It is the start of a cause hunt.',
    ],
    [
        'nav_title' => 'Recognize the Pattern',
        'title_html' => '<i class="fas fa-eye text-cyan-100"></i> Delirium Is Missed Most Often When the Patient Is Quiet, Slow, or “Just Not Themselves”',
        'subtitle' => 'Hypoactive delirium is often more dangerous because it is easier to overlook.',
        'heading_html' => '<i class="fas fa-user-check"></i> Recognition depends on attention, baseline change, and collateral history',
        'content_html' => 'Delirium can be hyperactive, hypoactive, or mixed. The easiest cases to miss are the quiet ones: the sleepy patient, the inattentive patient, the patient whose family says they are not acting like themselves, or the person with dementia whose usual baseline is being misread. Collateral history is often more valuable than the patient interview alone.',
        'extra_html' => <<<'HTML'
<div class="grid-2 mt-6">
    <div class="card">
        <h3 style="font-weight: 700; margin-bottom: 0.75rem;">Clues that support delirium</h3>
        <ul class="space-y-2">
            <li>Acute change over hours to days</li>
            <li>Inattention, fluctuating alertness, disorganized thinking</li>
            <li>Sleep-wake disruption, hallucinations, or psychomotor change</li>
            <li>Collateral history that the patient is not at baseline</li>
        </ul>
    </div>
    <div class="card">
        <h3 style="font-weight: 700; margin-bottom: 0.75rem;">Why it gets missed</h3>
        <ul class="space-y-2">
            <li>Hypoactive patients look calm instead of sick</li>
            <li>Dementia and delirium are mistaken for each other</li>
            <li>Busy environments amplify inattention and sensory overload</li>
            <li>No one asked family or caregivers about baseline function</li>
        </ul>
    </div>
</div>
<div class="confusion-interactive-block mt-6" data-confusion-subtype-root>
    <div class="confusion-choice-grid">
        <button type="button" class="confusion-choice is-active" data-confusion-subtype="hyperactive">
            <span class="confusion-choice-icon"><i class="fas fa-bolt"></i></span>
            <span class="confusion-choice-body">
                <strong>Hyperactive</strong>
                <span>Agitated, restless, combative, or hallucinating.</span>
            </span>
        </button>
        <button type="button" class="confusion-choice" data-confusion-subtype="hypoactive">
            <span class="confusion-choice-icon"><i class="fas fa-moon"></i></span>
            <span class="confusion-choice-body">
                <strong>Hypoactive</strong>
                <span>Quiet, slowed, sleepy, and easiest to under-triage.</span>
            </span>
        </button>
        <button type="button" class="confusion-choice" data-confusion-subtype="mixed">
            <span class="confusion-choice-icon"><i class="fas fa-shuffle"></i></span>
            <span class="confusion-choice-body">
                <strong>Mixed</strong>
                <span>Shifts between agitated and withdrawn through the same shift.</span>
            </span>
        </button>
    </div>
    <div class="confusion-detail-panel">
        <div class="confusion-detail is-visible" data-confusion-subtype-detail="hyperactive">
            <h3><i class="fas fa-bolt"></i> Hyperactive delirium</h3>
            <p>The obvious presentation is the loudest, not the most common. It often gets attention quickly, but teams can still miss pain, hypoxia, retention, or withdrawal underneath the agitation.</p>
        </div>
        <div class="confusion-detail" data-confusion-subtype-detail="hypoactive" hidden>
            <h3><i class="fas fa-moon"></i> Hypoactive delirium</h3>
            <p>This is the common miss: the patient who is sleepy, inattentive, or "pleasantly confused" while actually carrying high fall risk, poor intake, and untreated acute illness.</p>
        </div>
        <div class="confusion-detail" data-confusion-subtype-detail="mixed" hidden>
            <h3><i class="fas fa-shuffle"></i> Mixed delirium</h3>
            <p>Fluctuation itself is the clue. If staff on different hours describe different behavior states, the patient may not be improving at all; they may simply be cycling.</p>
        </div>
    </div>
</div>
HTML,
        'pearl' => 'The quiet delirious patient is often at higher risk of being under-evaluated than the agitated one.',
    ],
    [
        'nav_title' => 'Screen Fast',
        'title_html' => '<i class="fas fa-clipboard-check text-emerald-100"></i> Screening Tools Help Most When They Are Fast Enough To Be Used Reliably',
        'subtitle' => 'The 2026 ED delirium guideline supports brief tools such as 4AT, bCAM, CAM-ICU, mCAM, AMT-4, RASS, and DTS-based workflows.',
        'heading_html' => '<i class="fas fa-stopwatch"></i> The best screen is the one your team can perform consistently under pressure',
        'content_html' => 'The 2026 GRADE-based ED delirium guideline for older adults supports brief structured tools to rule delirium in or out, with all recommendations remaining conditional because ED evidence is still limited. In practice, the useful habit is simple: assess arousal, test attention, compare to baseline, and do not stop after one reassuring glance.',
        'extra_html' => <<<'HTML'
<div class="card mt-6" style="border-left: 4px solid var(--primary);">
    <h3 style="font-weight: 700; margin-bottom: 1rem;"><i class="fas fa-list-check"></i> High-yield bedside sequence</h3>
    <ul class="space-y-2">
        <li>Start with arousal using RASS or another brief level-of-consciousness tool</li>
        <li>Check attention with months backward or similar focused task</li>
        <li>Look for acute change and fluctuation with collateral input</li>
        <li>Use a structured tool such as 4AT or bCAM when the patient can participate</li>
    </ul>
</div>
HTML,
        'micro_check' => [
            'tone' => 'primary',
            'eyebrow' => 'Screening logic',
            'title' => 'Quick Recognition Decision',
            'prompt' => 'Which patient is easiest to miss if the team is not deliberately screening for delirium?',
            'options' => [
                'A' => 'A loud combative patient',
                'B' => 'A quiet sleepy patient with acute inattention',
                'C' => 'A patient with a documented chronic psychotic disorder at baseline',
                'D' => 'A fully alert patient with no cognitive change',
            ],
            'answer' => 'B',
            'explanation' => 'Hypoactive delirium is commonly missed because it appears less disruptive while still carrying major risk.',
            'success_message' => 'Correct. Quiet delirium is the miss we have to deliberately prevent.',
            'failure_message' => 'Look for the patient whose acute confusion is hidden by low activity rather than agitation.',
        ],
        'flashcards' => [
            [
                'tone' => 'primary',
                'front_eyebrow' => 'Recall',
                'front_title' => 'Screen Fast',
                'front_body' => 'What must the team check to truly screen for delirium?',
                'back_eyebrow' => 'Pearl',
                'back_title' => 'Remember',
                'back_body' => 'If the team never checks attention, the team is not really screening for delirium.',
            ],
        ],
        'pearl' => 'If the team never checks attention, the team is not really screening for delirium.',
    ],
    [
        'nav_title' => 'High-Risk Causes',
        'title_html' => '<i class="fas fa-magnifying-glass text-amber-100"></i> Most Delirium Cases Are Driven by Common Triggers Hiding in Plain Sight',
        'subtitle' => 'Infection, dehydration, medications, retention, pain, and hypoxia still outrun rare diagnoses.',
        'heading_html' => '<i class="fas fa-vials"></i> Workups improve when the clinician actively hunts for the common precipitant clusters',
        'content_html' => 'A useful delirium differential is practical rather than encyclopedic: infection, medication adverse effects or withdrawal, dehydration, electrolyte problems, hypoxia, hypercarbia, urinary retention, fecal impaction, pain, sleep deprivation, stroke, and intracranial catastrophe when the story supports it. Many patients have more than one trigger, which is why delirium often persists if the workup stops after the first plausible explanation.',
        'extra_html' => <<<'HTML'
<div class="grid-3 mt-6">
    <div class="card">
        <h3 style="font-weight: 700; margin-bottom: 0.75rem;">Body system triggers</h3>
        <p style="margin: 0;">Sepsis, hypoxia, urinary retention, constipation, pain, and dehydration are common and fixable.</p>
    </div>
    <div class="card">
        <h3 style="font-weight: 700; margin-bottom: 0.75rem;">Medication triggers</h3>
        <p style="margin: 0;">Anticholinergics, sedatives, opioids, polypharmacy, alcohol withdrawal, and missed home drugs matter.</p>
    </div>
    <div class="card">
        <h3 style="font-weight: 700; margin-bottom: 0.75rem;">Neurologic triggers</h3>
        <p style="margin: 0;">Stroke, seizure, intracranial bleed, meningitis, and subdural injury stay important when the story is focal or severe.</p>
    </div>
</div>
<div class="confusion-interactive-block mt-6" data-confusion-causes-root>
    <div class="confusion-cause-header">
        <h3><i class="fas fa-search"></i> I WATCH DEATH cause drill</h3>
        <p>Tap the mnemonic that best fits the bedside clue you just uncovered.</p>
    </div>
    <div class="confusion-cause-grid">
        <button type="button" class="confusion-cause-pill is-active" data-confusion-cause="infection"><strong>I</strong><span>Infection</span></button>
        <button type="button" class="confusion-cause-pill" data-confusion-cause="withdrawal"><strong>W</strong><span>Withdrawal</span></button>
        <button type="button" class="confusion-cause-pill" data-confusion-cause="acute-metabolic"><strong>A</strong><span>Acute Metabolic</span></button>
        <button type="button" class="confusion-cause-pill" data-confusion-cause="trauma"><strong>T</strong><span>Trauma</span></button>
        <button type="button" class="confusion-cause-pill" data-confusion-cause="cns"><strong>C</strong><span>CNS</span></button>
        <button type="button" class="confusion-cause-pill" data-confusion-cause="hypoxia"><strong>H</strong><span>Hypoxia</span></button>
        <button type="button" class="confusion-cause-pill" data-confusion-cause="deficiency"><strong>D</strong><span>Deficiency</span></button>
        <button type="button" class="confusion-cause-pill" data-confusion-cause="endocrine"><strong>E</strong><span>Endocrine</span></button>
        <button type="button" class="confusion-cause-pill" data-confusion-cause="acute-vascular"><strong>A</strong><span>Acute Vascular</span></button>
        <button type="button" class="confusion-cause-pill" data-confusion-cause="toxins"><strong>T</strong><span>Toxins</span></button>
        <button type="button" class="confusion-cause-pill" data-confusion-cause="heavy-metals"><strong>H</strong><span>Heavy Metals</span></button>
    </div>
    <div class="confusion-detail-panel">
        <div class="confusion-detail is-visible" data-confusion-cause-detail="infection">
            <h3><i class="fas fa-bacteria"></i> Infection</h3>
            <p>Pneumonia, sepsis, skin infection, and symptomatic urinary infection remain common delirium triggers. Look for fever, rigors, focal infectious symptoms, and source clues rather than assuming every positive urine test is causal.</p>
        </div>
        <div class="confusion-detail" data-confusion-cause-detail="withdrawal" hidden>
            <h3><i class="fas fa-triangle-exclamation"></i> Withdrawal</h3>
            <p>Alcohol and benzodiazepine withdrawal are high-stakes confusion causes. Autonomic overdrive, tremor, diaphoresis, hallucinations, or a missed dose history push this higher.</p>
        </div>
        <div class="confusion-detail" data-confusion-cause-detail="acute-metabolic" hidden>
            <h3><i class="fas fa-vial-circle-check"></i> Acute metabolic</h3>
            <p>Hypoglycemia, severe hyperglycemia, sodium disorders, renal failure, hepatic failure, and acid-base problems can all present as "confusion" before anyone names the chemistry.</p>
        </div>
        <div class="confusion-detail" data-confusion-cause-detail="trauma" hidden>
            <h3><i class="fas fa-bandage"></i> Trauma</h3>
            <p>Falls, subdural hematoma, occult head strike, or pain from fractures matter especially in older adults with anticoagulation or unreliable recall.</p>
        </div>
        <div class="confusion-detail" data-confusion-cause-detail="cns" hidden>
            <h3><i class="fas fa-brain"></i> CNS pathology</h3>
            <p>Stroke, seizure, meningitis, encephalitis, and intracranial bleed move higher when the patient has focal deficits, severe headache, meningismus, or postictal clues.</p>
        </div>
        <div class="confusion-detail" data-confusion-cause-detail="hypoxia" hidden>
            <h3><i class="fas fa-lungs"></i> Hypoxia</h3>
            <p>Pneumonia, PE, heart failure, or tiring COPD can produce confusion through low oxygen or hypercarbia. Pulse oximetry helps, but work of breathing and gas retention clues matter too.</p>
        </div>
        <div class="confusion-detail" data-confusion-cause-detail="deficiency" hidden>
            <h3><i class="fas fa-seedling"></i> Deficiency</h3>
            <p>Thiamine deficiency still matters in alcohol use disorder or malnutrition. B12 or folate issues matter more for the broader cognitive story than the first-minute rescue.</p>
        </div>
        <div class="confusion-detail" data-confusion-cause-detail="endocrine" hidden>
            <h3><i class="fas fa-hospital-user"></i> Endocrine</h3>
            <p>Thyroid crisis, adrenal failure, and severe endocrine dysregulation are less common but easy to miss if the hemodynamics or medication history do not fit simpler triggers.</p>
        </div>
        <div class="confusion-detail" data-confusion-cause-detail="acute-vascular" hidden>
            <h3><i class="fas fa-heart-pulse"></i> Acute vascular</h3>
            <p>Shock, hypertensive emergency, or low-flow states can all impair brain function. Do not separate the blood pressure story from the confusion story.</p>
        </div>
        <div class="confusion-detail" data-confusion-cause-detail="toxins" hidden>
            <h3><i class="fas fa-pills"></i> Toxins and drugs</h3>
            <p>Anticholinergics, sedatives, opioids, polypharmacy, intoxication, and missed home medications are common, practical causes that deserve direct medication reconciliation.</p>
        </div>
        <div class="confusion-detail" data-confusion-cause-detail="heavy-metals" hidden>
            <h3><i class="fas fa-radiation"></i> Heavy metals</h3>
            <p>Rare, but worth remembering when the occupational or environmental story fits and common ED triggers have not explained the picture.</p>
        </div>
    </div>
</div>
HTML,
        'pearl' => 'A negative urine test does not end a delirium workup any more than a normal ECG ends a chest pain workup.',
    ],
    [
        'nav_title' => 'Testing and Imaging',
        'title_html' => '<i class="fas fa-x-ray text-sky-100"></i> Imaging Should Follow the Story, Not a Reflex Rule That Every Confused Patient Gets Scanned',
        'subtitle' => 'The 2026 ED delirium guideline and the 2024 ACR criteria both support selective imaging rather than automatic CT for every delirious older adult.',
        'heading_html' => '<i class="fas fa-camera"></i> Order the tests that answer an active question, not the tests that make the room feel busy',
        'content_html' => 'Targeted testing usually includes glucose, oxygenation, medication review, focused labs, ECG when arrhythmia or ischemia matters, and selective urine or infection testing based on symptoms and findings. Head CT becomes more compelling with trauma, anticoagulation, focal deficit, severe headache, seizure, markedly depressed level of consciousness, or concern for intracranial pathology. It is not mandatory in every delirious patient.',
        'extra_html' => <<<'HTML'
<div class="grid-2 mt-6">
    <div class="card">
        <h3 style="font-weight: 700; margin-bottom: 0.75rem;">Low-yield habits to avoid</h3>
        <ul class="space-y-2">
            <li>Routine CT in every confused older adult without a neurologic or trauma story</li>
            <li>Ordering urine studies without symptoms or findings supporting infection</li>
            <li>Stopping after one mild abnormality while the patient is still clearly delirious</li>
        </ul>
    </div>
    <div class="card">
        <h3 style="font-weight: 700; margin-bottom: 0.75rem;">When imaging rises in value</h3>
        <ul class="space-y-2">
            <li>Focal deficit, trauma, anticoagulation, or seizure</li>
            <li>Severe headache, marked lethargy, or suspected intracranial lesion</li>
            <li>Confusion that persists despite correction of obvious medical triggers</li>
        </ul>
    </div>
</div>
HTML,
        'flashcards' => [
            [
                'tone' => 'info',
                'front_eyebrow' => 'Recall',
                'front_title' => 'Testing and Imaging',
                'front_body' => 'Should delirium workups be selective, casual, or both focused and disciplined?',
                'back_eyebrow' => 'Pearl',
                'back_title' => 'Remember',
                'back_body' => 'Delirium workups should be selective, but they should never be casual.',
            ],
        ],
        'pearl' => 'Delirium workups should be selective, but they should never be casual.',
    ],
    [
        'nav_title' => 'Nonpharmacologic Care',
        'title_html' => '<i class="fas fa-house-medical text-green-100"></i> The Environment Can Make Delirium Better or Much Worse in a Single Hour',
        'subtitle' => 'The TADA and ADEPT approaches emphasize that calm, orientation, sensory aids, mobility, and sleep protection are treatments, not extras.',
        'heading_html' => '<i class="fas fa-volume-low"></i> Nonpharmacologic care is the first-line delirium treatment unless safety is already failing',
        'content_html' => 'Modern delirium management prioritizes orienting communication, family or caregiver presence when helpful, hearing aids and glasses, pain control, hydration, toileting, sleep protection, reduced tethers, and a low-stimulation environment. Many agitated patients get better when the environment stops worsening the delirium.',
        'extra_html' => <<<'HTML'
<div class="card mt-6" style="border-top: 4px solid var(--success);">
    <h3 style="font-weight: 700; margin-bottom: 1rem;"><i class="fas fa-hand-holding-heart"></i> First-line delirium care often looks simple</h3>
    <ul class="space-y-2">
        <li>Reintroduce yourself, location, and plan repeatedly</li>
        <li>Restore hearing aids, glasses, and familiar cues</li>
        <li>Treat pain, retention, constipation, dehydration, and hypoxia</li>
        <li>Reduce unnecessary restraints, alarms, and nighttime disruption</li>
    </ul>
</div>
<div class="confusion-interactive-block mt-6" data-confusion-care-root>
    <div class="confusion-care-flow">
        <button type="button" class="confusion-flow-step is-active" data-confusion-care="reorient">
            <i class="fas fa-compass"></i>
            <span>Reorientation</span>
        </button>
        <span class="confusion-flow-arrow"><i class="fas fa-arrow-right"></i></span>
        <button type="button" class="confusion-flow-step" data-confusion-care="environment">
            <i class="fas fa-volume-off"></i>
            <span>Quiet Environment</span>
        </button>
        <span class="confusion-flow-arrow"><i class="fas fa-arrow-right"></i></span>
        <button type="button" class="confusion-flow-step" data-confusion-care="sleep">
            <i class="fas fa-moon"></i>
            <span>Sleep Protection</span>
        </button>
        <span class="confusion-flow-arrow"><i class="fas fa-arrow-right"></i></span>
        <button type="button" class="confusion-flow-step" data-confusion-care="mobilize">
            <i class="fas fa-walking"></i>
            <span>Mobility and Tethers</span>
        </button>
    </div>
    <div class="confusion-detail-panel">
        <div class="confusion-detail is-visible" data-confusion-care-detail="reorient">
            <h3><i class="fas fa-compass"></i> Reorientation</h3>
            <p>Repeat who you are, where the patient is, and what happens next. Use family voices, glasses, hearing aids, clocks, and a consistent plan to shrink the sense of threat.</p>
        </div>
        <div class="confusion-detail" data-confusion-care-detail="environment" hidden>
            <h3><i class="fas fa-volume-off"></i> Quiet environment</h3>
            <p>Lower the alarm burden, reduce crowding, dim the room when appropriate, and stop turning the room itself into a delirium trigger.</p>
        </div>
        <div class="confusion-detail" data-confusion-care-detail="sleep" hidden>
            <h3><i class="fas fa-moon"></i> Sleep protection</h3>
            <p>Avoid stacking nighttime interruptions if the patient is safe. Cluster care, restore day-night cues, and think twice before giving a sedative when the real need is sleep hygiene.</p>
        </div>
        <div class="confusion-detail" data-confusion-care-detail="mobilize" hidden>
            <h3><i class="fas fa-walking"></i> Mobility and tethers</h3>
            <p>Remove unnecessary lines, assess for urinary retention or constipation, and get the patient moving when safe. Tethers often create the agitation that later gets medicated.</p>
        </div>
    </div>
</div>
HTML,
        'flashcards' => [
            [
                'tone' => 'success',
                'front_eyebrow' => 'First-line management',
                'front_title' => 'What should come before routine sedating medication for delirium?',
                'front_body' => 'Think environmental and physiologic treatment first.',
                'back_eyebrow' => 'Answer',
                'back_title' => 'Nonpharmacologic de-escalation and treatment of the underlying cause',
                'back_body' => 'Orientation, sensory aids, pain relief, hydration, toileting, and environmental calming are first-line delirium care unless immediate danger forces faster control.',
            ],
        ],
        'pearl' => 'A loud chaotic room can create the agitation that then gets blamed on the patient.',
    ],
    [
        'nav_title' => 'Medication Use',
        'title_html' => '<i class="fas fa-pills text-rose-100"></i> Sedating a Delirious Patient Is a Safety Tool, Not a Delirium Cure',
        'subtitle' => 'Medication belongs mainly in severe distress or dangerous agitation after nonpharmacologic steps have started.',
        'heading_html' => '<i class="fas fa-shield-heart"></i> Use the lowest effective dose and keep treating the cause in parallel',
        'content_html' => 'The ADEPT tool and recent ED delirium reviews support reserving medication for patients whose agitation threatens safety, procedures, or essential care. When medication is necessary, the goal is symptom control with the lowest effective dose, while continuing to search for underlying causes. Benzodiazepines are generally avoided unless alcohol or benzodiazepine withdrawal is suspected.',
        'extra_html' => <<<'HTML'
<div class="grid-2 mt-6">
    <div class="card" style="border-left: 4px solid var(--warning);">
        <h3 style="font-weight: 700; margin-bottom: 0.75rem;">Medication may be needed when</h3>
        <ul class="space-y-2">
            <li>The patient is a danger to self or staff</li>
            <li>Essential imaging, procedures, or treatment cannot proceed safely</li>
            <li>Severe distress persists despite environmental and physiologic treatment</li>
        </ul>
    </div>
    <div class="card" style="border-left: 4px solid var(--danger);">
        <h3 style="font-weight: 700; margin-bottom: 0.75rem;">Medication pitfalls</h3>
        <ul class="space-y-2">
            <li>Using sedation before looking for pain, retention, or hypoxia</li>
            <li>Stacking doses in a frail older adult without reassessment</li>
            <li>Using benzodiazepines outside the withdrawal pathway</li>
        </ul>
    </div>
</div>
HTML,
        'micro_check' => [
            'tone' => 'warning',
            'eyebrow' => 'Treatment sequence',
            'title' => 'Quick Agitation Decision',
            'prompt' => 'What is the best first management frame for a delirious older adult who is uncomfortable, pulling lines, and clearly disoriented?',
            'options' => [
                'A' => 'Assume psychiatric disease and ignore medical triggers',
                'B' => 'Start with environmental de-escalation and treatment of reversible causes, then add the lowest effective medication only if safety still fails',
                'C' => 'Use benzodiazepines automatically',
                'D' => 'Do nothing because delirium always resolves on its own',
            ],
            'answer' => 'B',
            'explanation' => 'Modern delirium care prioritizes nonpharmacologic and cause-directed treatment, with medication reserved for persistent danger or severe distress.',
            'success_message' => 'Correct. Medication is a safety tool, not the first and only delirium treatment.',
            'failure_message' => 'Start with calming the environment and treating reversible causes, then use the lowest effective medication only if needed for safety.',
        ],
        'pearl' => 'If a sedated patient is still delirious, the workup and trigger treatment still have to happen.',
    ],
    [
        'nav_title' => 'Disposition',
        'title_html' => '<i class="fas fa-door-open text-teal-100"></i> Delirium Disposition Depends on Cause, Reversibility, Safety, and the Reliability of the Next Environment',
        'subtitle' => 'A briefly calmer patient is not automatically safe for discharge.',
        'heading_html' => '<i class="fas fa-house-chimney-medical"></i> Safe handoff means the next team understands the delirium story and the unresolved risks',
        'content_html' => 'Disposition should consider the severity of the underlying cause, persistence of inattention or fluctuating mentation, fall risk, caregiver reliability, medication changes, and whether delirium is improving or simply being masked. Discharge is safest only when the trigger has been addressed, baseline is convincingly restored, and the home environment can recognize deterioration.',
        'extra_html' => <<<'HTML'
<div class="grid-2 mt-6">
    <div class="card">
        <h3 style="font-weight: 700; margin-bottom: 0.75rem;">Admission or observation fits when</h3>
        <ul class="space-y-2">
            <li>Underlying illness remains active or incompletely treated</li>
            <li>Confusion persists, fluctuates, or threatens falls and treatment adherence</li>
            <li>The patient lacks safe supervision or reliable medication follow-through</li>
        </ul>
    </div>
    <div class="card">
        <h3 style="font-weight: 700; margin-bottom: 0.75rem;">Discharge is more believable when</h3>
        <ul class="space-y-2">
            <li>The acute trigger is treated and baseline is restored</li>
            <li>Family or caregivers confirm return to usual function</li>
            <li>Clear follow-up and return precautions are understood</li>
        </ul>
    </div>
</div>
HTML,
        'flashcards' => [
            [
                'tone' => 'warning',
                'front_eyebrow' => 'Recall',
                'front_title' => 'Disposition',
                'front_body' => 'Is a quieter room the same as clinical improvement?',
                'back_eyebrow' => 'Pearl',
                'back_title' => 'Remember',
                'back_body' => 'If the patient is only calmer because the room is quieter, that is not the same as being better.',
            ],
        ],
        'pearl' => 'If the patient is only calmer because the room is quieter, that is not the same as being better.',
    ],
];

$quizData = [
    [
        'q' => 'What is the safest opening frame for a new confused older adult in the ED?',
        'opts' => [
            'A' => 'Assume dementia progression only',
            'B' => 'Assume delirium and search for an acute cause',
            'C' => 'Assume primary psychosis first',
            'D' => 'Treat with sedation and skip the workup',
        ],
        'ans' => 'B',
        'exp' => 'Acute confusion in the ED should be treated as delirium until proved otherwise.',
    ],
    [
        'q' => 'Which delirium presentation is easiest to miss?',
        'opts' => [
            'A' => 'Hyperactive delirium',
            'B' => 'Hypoactive delirium',
            'C' => 'A fully alert patient at baseline',
            'D' => 'A patient with no attention problems',
        ],
        'ans' => 'B',
        'exp' => 'Hypoactive delirium is commonly underrecognized because the patient appears quiet rather than disruptive.',
    ],
    [
        'q' => 'Which bedside element is most essential when screening for delirium?',
        'opts' => [
            'A' => 'Attention testing and collateral history',
            'B' => 'CT scan in every patient',
            'C' => 'Psych consult before medical exam',
            'D' => 'Urinalysis in every patient regardless of symptoms',
        ],
        'ans' => 'A',
        'exp' => 'Attention testing and collateral baseline information are central to delirium recognition.',
    ],
    [
        'q' => 'What is the best first-line management approach for most delirious patients?',
        'opts' => [
            'A' => 'Immediate benzodiazepines for everyone',
            'B' => 'Nonpharmacologic de-escalation and treatment of reversible causes',
            'C' => 'Assume the behavior is intentional',
            'D' => 'Skip pain, retention, and oxygen assessment',
        ],
        'ans' => 'B',
        'exp' => 'First-line delirium management focuses on the environment and on treating underlying triggers.',
    ],
    [
        'q' => 'Which statement about delirium disposition is best?',
        'opts' => [
            'A' => 'A calmer patient is always ready for discharge',
            'B' => 'Disposition depends on cause, persistent cognitive change, and safety of the next environment',
            'C' => 'Delirium never needs caregiver collateral',
            'D' => 'A normal head CT proves delirium is resolved',
        ],
        'ans' => 'B',
        'exp' => 'Safe disposition depends on recovery, underlying cause, caregiver reliability, and residual risk.',
    ],
];

$courseConfig = [
    'title' => 'Emergency Delirium and Confusion',
    'subtitle' => 'Recognition, Screening, Cause-Hunting, Selective Testing, Nonpharmacologic Care, Medication Caution, and Safe Disposition',
    'author' => 'AAliMD',
    'year' => '2026',
    'theme' => 'theme-confusion.css',
    'estimated_minutes' => 22,
    'hero' => [
        'icon' => 'fas fa-brain',
        'eyebrow' => 'Focused Neuro-Geriatric Course',
        'title' => 'Confusion gets safer when the team recognizes delirium early, screens deliberately, and treats the room as part of the therapy.',
        'description' => 'This shell course focuses the Confusion module on delirium care: recognition, rapid screening, targeted cause-hunting, selective imaging, nonpharmacologic treatment, medication caution, and safe handoff.',
        'highlights' => [
            ['icon' => 'fas fa-book-open', 'title' => count($confusionSlides) . ' Learning Slides', 'text' => 'Delirium-first ED care from recognition to disposition'],
            ['icon' => 'fas fa-user-clock', 'title' => 'Older Adults Focus', 'text' => 'Built around the patients in whom delirium is most often missed'],
            ['icon' => 'fas fa-clipboard-check', 'title' => count($quizData) . ' Quiz Questions', 'text' => 'Rapid retention for screening and treatment priorities'],
        ],
        'callout_title' => 'Clinical Theme',
        'callout_html' => 'This course intentionally stays narrower than the umbrella Altered Mental Status course. It is the dedicated delirium and acute confusion companion for ED practice.',
    ],
    'objectives' => [
        [
            'title' => 'Knowledge Goals',
            'icon' => 'fas fa-brain',
            'items' => [
                'Recognize delirium as an acute medical syndrome rather than a vague behavioral label',
                'Understand how brief ED screening tools, collateral history, and selective testing improve diagnosis',
                'Identify when nonpharmacologic treatment should lead and when medication is justified for safety',
            ],
        ],
        [
            'title' => 'Clinical Skills',
            'icon' => 'fas fa-stethoscope',
            'items' => [
                'Screen for inattention and fluctuation more reliably in older adults with acute confusion',
                'Build cause-directed delirium workups instead of reflexive overtesting or undertesting',
                'Choose safer disposition and handoff plans for delirious patients and their caregivers',
            ],
        ],
    ],
    'inline_style' => <<<'CSS'
.confusion-interactive-block {
    display: grid;
    gap: 1rem;
}

.confusion-choice-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(180px, 1fr));
    gap: 0.9rem;
}

.confusion-choice-grid--triage {
    grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
}

.confusion-choice,
.confusion-flow-step,
.confusion-cause-pill {
    appearance: none;
    border: 1px solid rgba(74, 99, 255, 0.14);
    background:
        linear-gradient(140deg, rgba(255, 255, 255, 0.98), rgba(237, 242, 255, 0.94));
    border-radius: 22px;
    cursor: pointer;
    color: #11203f;
    font: inherit;
    text-align: left;
    transition: transform 0.2s ease, box-shadow 0.2s ease, border-color 0.2s ease, background 0.2s ease;
}

.confusion-choice,
.confusion-flow-step {
    display: flex;
    gap: 0.95rem;
    align-items: flex-start;
    padding: 1rem 1.05rem;
    box-shadow: 0 12px 30px rgba(26, 41, 84, 0.08);
}

.confusion-choice:hover,
.confusion-choice:focus-visible,
.confusion-flow-step:hover,
.confusion-flow-step:focus-visible,
.confusion-cause-pill:hover,
.confusion-cause-pill:focus-visible {
    transform: translateY(-2px);
    border-color: rgba(74, 99, 255, 0.42);
    box-shadow: 0 16px 34px rgba(37, 52, 105, 0.16);
    outline: none;
}

.confusion-choice.is-active,
.confusion-flow-step.is-active,
.confusion-cause-pill.is-active {
    border-color: rgba(38, 73, 214, 0.52);
    background:
        linear-gradient(140deg, rgba(69, 91, 219, 0.14), rgba(64, 180, 193, 0.12)),
        linear-gradient(140deg, rgba(255, 255, 255, 0.98), rgba(237, 242, 255, 0.96));
    box-shadow: 0 18px 38px rgba(39, 72, 176, 0.18);
}

.confusion-choice-icon,
.confusion-flow-step i {
    width: 2.6rem;
    height: 2.6rem;
    border-radius: 16px;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    color: #fff;
    background: linear-gradient(135deg, #4658d6, #2c89a0);
    box-shadow: 0 12px 24px rgba(46, 83, 180, 0.22);
    flex-shrink: 0;
}

.confusion-choice-body {
    display: grid;
    gap: 0.25rem;
}

.confusion-choice-body strong {
    font-size: 1rem;
}

.confusion-choice-body span {
    color: #4a5f85;
    line-height: 1.45;
    font-size: 0.93rem;
}

.confusion-detail-panel {
    border-radius: 26px;
    padding: 1.2rem 1.3rem;
    background:
        linear-gradient(160deg, rgba(18, 29, 67, 0.98), rgba(32, 73, 105, 0.96));
    color: #eef4ff;
    box-shadow: 0 22px 45px rgba(12, 20, 54, 0.24);
}

.confusion-detail {
    display: none;
}

.confusion-detail.is-visible {
    display: block;
}

.confusion-detail h3,
.confusion-cause-header h3 {
    display: flex;
    align-items: center;
    gap: 0.55rem;
    margin: 0 0 0.85rem;
    font-size: 1.05rem;
    font-weight: 700;
    color: #fff;
}

.confusion-detail p,
.confusion-detail li,
.confusion-cause-header p,
.confusion-mini-timeline span,
.confusion-tag-grid span {
    color: rgba(235, 243, 255, 0.92);
}

.confusion-mini-timeline {
    display: grid;
    gap: 0.8rem;
}

.confusion-mini-timeline div {
    display: grid;
    gap: 0.25rem;
    padding: 0.8rem 0.95rem;
    border-radius: 18px;
    background: rgba(255, 255, 255, 0.08);
}

.confusion-mini-timeline strong {
    color: #fff;
}

.confusion-tag-grid {
    display: grid;
    gap: 0.65rem;
}

.confusion-tag-grid span {
    display: block;
    padding: 0.75rem 0.85rem;
    border-radius: 16px;
    background: rgba(255, 255, 255, 0.08);
}

.confusion-cause-header {
    display: grid;
    gap: 0.35rem;
}

.confusion-cause-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(120px, 1fr));
    gap: 0.7rem;
}

.confusion-cause-pill {
    display: grid;
    gap: 0.2rem;
    justify-items: start;
    padding: 0.85rem 0.9rem;
    box-shadow: 0 12px 26px rgba(26, 41, 84, 0.08);
}

.confusion-cause-pill strong {
    font-size: 1rem;
    color: #4054cf;
}

.confusion-cause-pill span {
    font-size: 0.84rem;
    color: #4a5f85;
}

.confusion-care-flow {
    display: grid;
    grid-template-columns: repeat(4, minmax(0, 1fr));
    gap: 0.7rem;
    align-items: center;
}

.confusion-flow-step {
    justify-content: center;
    align-items: center;
    text-align: center;
    min-height: 102px;
    padding: 1rem 0.85rem;
}

.confusion-flow-step span {
    display: block;
    font-weight: 700;
    color: #10203f;
}

.confusion-flow-arrow {
    display: none;
}

@media (min-width: 960px) {
    .confusion-care-flow {
        grid-template-columns: repeat(7, minmax(0, 1fr));
    }

    .confusion-flow-arrow {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        color: rgba(67, 88, 160, 0.9);
        font-size: 1rem;
    }
}

@media (max-width: 959px) {
    .confusion-care-flow {
        grid-template-columns: repeat(2, minmax(0, 1fr));
    }
}

body:is(html[data-theme="dark"], html.dark-mode, body.dark-mode, .dark-mode) .confusion-choice,
body:is(html[data-theme="dark"], html.dark-mode, body.dark-mode, .dark-mode) .confusion-flow-step,
body:is(html[data-theme="dark"], html.dark-mode, body.dark-mode, .dark-mode) .confusion-cause-pill {
    border-color: rgba(128, 157, 255, 0.22);
    background:
        linear-gradient(140deg, rgba(21, 35, 71, 0.98), rgba(22, 48, 69, 0.96));
    color: #e8f0ff;
    box-shadow: 0 18px 36px rgba(0, 0, 0, 0.28);
}

body:is(html[data-theme="dark"], html.dark-mode, body.dark-mode, .dark-mode) .confusion-choice.is-active,
body:is(html[data-theme="dark"], html.dark-mode, body.dark-mode, .dark-mode) .confusion-flow-step.is-active,
body:is(html[data-theme="dark"], html.dark-mode, body.dark-mode, .dark-mode) .confusion-cause-pill.is-active {
    background:
        linear-gradient(140deg, rgba(74, 99, 255, 0.22), rgba(31, 146, 165, 0.2)),
        linear-gradient(140deg, rgba(21, 35, 71, 0.98), rgba(22, 48, 69, 0.96));
    border-color: rgba(128, 157, 255, 0.42);
}

body:is(html[data-theme="dark"], html.dark-mode, body.dark-mode, .dark-mode) .confusion-choice-body span,
body:is(html[data-theme="dark"], html.dark-mode, body.dark-mode, .dark-mode) .confusion-cause-pill span,
body:is(html[data-theme="dark"], html.dark-mode, body.dark-mode, .dark-mode) .confusion-flow-step span {
    color: rgba(230, 239, 255, 0.88);
}

body:is(html[data-theme="dark"], html.dark-mode, body.dark-mode, .dark-mode) .confusion-detail-panel {
    background:
        linear-gradient(160deg, rgba(9, 15, 37, 0.98), rgba(18, 40, 60, 0.97));
}
CSS,
    'slides' => $confusionSlides,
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
                choice.addEventListener('click', () => {
                    show(choice.getAttribute(choiceAttr));
                });
            });

            const firstActive = choices.find((choice) => choice.classList.contains('is-active')) || choices[0];
            show(firstActive.getAttribute(choiceAttr));
        });
    };

    const initConfusionInteractions = () => {
        initChoiceBlock('[data-confusion-triage-root]', 'data-confusion-choice', 'data-confusion-detail');
        initChoiceBlock('[data-confusion-subtype-root]', 'data-confusion-subtype', 'data-confusion-subtype-detail');
        initChoiceBlock('[data-confusion-causes-root]', 'data-confusion-cause', 'data-confusion-cause-detail');
        initChoiceBlock('[data-confusion-care-root]', 'data-confusion-care', 'data-confusion-care-detail');
    };

    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', initConfusionInteractions, { once: true });
    } else {
        initConfusionInteractions();
    }
})();
JS,
    'summary' => [
        'core_points' => [
            'Acute confusion in the ED should usually be treated as delirium until proved otherwise',
            'Hypoactive delirium is commonly missed and deserves deliberate screening',
            'Testing and imaging should follow the clinical story rather than a blanket rule',
            'Nonpharmacologic and cause-directed treatment are first-line, with medication reserved for persistent danger or severe distress',
        ],
        'pearl_points' => [
            'A caregiver baseline history is often one of the most important diagnostic tests',
            'Quiet delirium is often more dangerous than loud delirium because it is easier to miss',
            'Sedation may control behavior without treating the delirium trigger',
            'A calmer patient is not automatically a recovered patient',
        ],
        'callout_html' => 'Use the quiz to lock in delirium-first framing, hypoactive recognition, screening logic, first-line treatment, and safer disposition thinking.',
    ],
    'quiz' => $quizData,
    'references' => [
        [
            'title' => 'ED Delirium Guidance',
            'icon' => 'fas fa-book-medical',
            'tone' => 'primary',
            'items' => [
                ['text' => 'GRADE-Based Clinical Practice Guidelines for Emergency Department Delirium Risk Stratification, Screening, and Brain Imaging in Older Patients With Suspected Delirium', 'url' => 'https://pubmed.ncbi.nlm.nih.gov/41146403/'],
                ['text' => 'Managing Delirium and Agitation in the Older Emergency Department Patient: The ADEPT Tool', 'url' => 'https://pubmed.ncbi.nlm.nih.gov/31563402/'],
                ['text' => 'Delirium Prevention and Management in Older Adults in the Emergency Department', 'url' => 'https://pubmed.ncbi.nlm.nih.gov/40210345/'],
            ],
        ],
        [
            'title' => 'Selective Imaging Guidance',
            'icon' => 'fas fa-camera',
            'tone' => 'warning',
            'items' => [
                ['text' => 'ACR Appropriateness Criteria: Altered Mental Status, Coma, Delirium, and Psychosis (Revised 2024)', 'url' => 'https://acsearch.acr.org/docs/3102409/Narrative/'],
                'Use these references alongside local falls, sepsis, stroke, urinary retention, and medication-reconciliation protocols.',
            ],
        ],
    ],
    'completion_cards' => [
        ['icon' => 'fas fa-brain', 'title' => 'Delirium Recognition', 'text' => 'You now have a clearer delirium-first frame for acute confusion in the ED.'],
        ['icon' => 'fas fa-house-medical', 'title' => 'Better First-Line Care', 'text' => 'You strengthened your use of nonpharmacologic and cause-directed treatment before sedating out of habit.'],
        ['icon' => 'fas fa-door-open', 'title' => 'Safer Handoffs', 'text' => 'You can now make more reliable disposition and caregiver communication decisions for delirious patients.'],
    ],
    'completion_message' => 'You have successfully completed the Emergency Delirium and Confusion course.',
];

require_once __DIR__ . '/../../includes/course_shell_renderer.php';
