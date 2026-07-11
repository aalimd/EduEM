<?php
/** @note PHP 8.4+ runtime target (EduBasic modernization) */
$courseConfig = [
    'title' => 'Hajj Cardiovascular Emergencies',
    'subtitle' => 'Chest Pain, Heart Failure, Syncope, Arrhythmia, and Safe Ritual Modification',
    'author' => 'AAliMD',
    'year' => '2026',
    'theme' => 'theme-hajj.css',
    'body_class' => 'course-hajj',
    'estimated_minutes' => 21,
    'hero' => [
        'icon' => 'fas fa-heart-pulse',
        'section_icon' => 'fas fa-shield-heart',
        'headline' => 'Cardiovascular Safety in a High-Exertion Pilgrimage',
        'body_html' => 'This Hajj-focused module bridges chronic cardiac preparation with acute emergency recognition. It is designed for clinicians, organizers, and frontline responders who need to spot dangerous chest pain, decompensated heart failure, arrhythmia, or heat-linked syncope early, while still understanding how ritual timing, wheelchair use, and safe deferment fit into patient-centered care.',
        'stats' => [
            ['icon' => 'fas fa-heartbeat', 'title' => '13 Learning Slides', 'text' => 'From pre-Hajj risk review to monitored evaluation, medication continuity, and emergency escalation'],
            ['icon' => 'fas fa-clipboard-question', 'title' => '7 Quiz Questions', 'text' => 'Focused on red flags, workflow, and safe counseling'],
            ['icon' => 'fas fa-person-cane', 'title' => 'High-Risk Focus', 'text' => 'Older pilgrims, chronic disease, and exertional symptom recognition'],
        ],
        'callout_icon' => 'fas fa-bolt',
        'callout_title' => 'Cardiovascular Theme',
        'callout_tone' => 'danger',
        'callout_body_html' => 'During Hajj, unsafe persistence can be as dangerous as the disease itself. Stop exertion early, investigate chest symptoms fast, and modify rituals when the physiology says so.',
    ],
    'objectives' => [
        [
            'title' => 'Knowledge Goals',
            'icon' => 'fas fa-brain',
            'tone' => 'warning',
            'items' => [
                'Identify which pilgrims need cardiac assessment or even Hajj deferment before travel',
                'Recognize the symptom clusters that demand immediate evaluation during rituals',
                'Distinguish likely ACS, heart failure, arrhythmia, and heat-linked syncope patterns',
            ],
        ],
        [
            'title' => 'Practice Goals',
            'icon' => 'fas fa-user-doctor',
            'tone' => 'success',
            'items' => [
                'Apply a first-10-minute workflow to chest pain and dyspnea in the field',
                'Use wheelchair support, ritual delay, or referral as legitimate safety interventions',
                'Communicate clear transfer and no-return instructions when risk remains high',
            ],
        ],
    ],
    'slides' => [
        [
            'nav_title' => 'Why Hajj Stresses the Heart',
            'title_html' => "<i class='fas fa-person-walking text-rose-200'></i> Why the Heart Is Stressed During Hajj",
            'subtitle' => 'Exertion, heat, crowding, and age',
            'heading_html' => "<i class='fas fa-route'></i> Pilgrimage conditions amplify cardiovascular load",
            'content_html' => "Hajj combines long walking distances, repeated crowd surges, poor sleep, dehydration risk, and heat exposure. CDC notes that some pilgrims walk up to <strong>55-65 km</strong> during the pilgrimage, while Saudi guidance reminds us that many pilgrims are older and may carry chronic disease into this workload. For the cardiovascular system, that means higher demand with lower margin for error.",
            'extra_html' => "<div class='grid-3 mt-6'><div class='card'><h3 style='font-weight:700; margin-bottom:0.75rem;'>Demand</h3><p>Prolonged walking, standing, emotional stress, and crowd navigation.</p></div><div class='card'><h3 style='font-weight:700; margin-bottom:0.75rem;'>Supply stress</h3><p>Heat, dehydration, missed medications, and poor intake reduce physiologic reserve.</p></div><div class='card'><h3 style='font-weight:700; margin-bottom:0.75rem;'>Delay risk</h3><p>Pilgrims often underreport symptoms to avoid interrupting rituals.</p></div></div>",
            'pearl' => 'In Hajj medicine, chest symptoms after exertion are never just a comfort issue until you prove they are benign.',
        ],
        [
            'nav_title' => 'Pre-Hajj Review',
            'title_html' => "<i class='fas fa-file-waveform text-red-200'></i> Pre-Hajj Cardiac Review",
            'subtitle' => 'Who can go, who needs modification, and who may need to defer',
            'heading_html' => "<i class='fas fa-clipboard-check'></i> Risk starts before the first ritual",
            'content_html' => "Saudi Ministry of Health guidance states that stable cardiac patients may perform Hajj, but they should be reviewed by a doctor before travel, carry enough medication, and keep a written medical card or report. The 2026 health requirements go further by identifying <strong>heart failure with symptoms on minimal physical effort</strong> among the conditions that can undermine the physical ability required for Hajj. This is a medical safety issue, not just a convenience issue.",
            'extra_html' => "<div class='highlight-box info mt-6'><h4 style='font-weight:700; margin-bottom:0.5rem;'><i class='fas fa-notes-medical'></i> Minimum preparation checklist</h4><p style='margin:0;'>Medication supply in original packaging, written diagnosis list, recent ECG or cardiac summary when available, emergency contact, and a shared plan for what symptoms trigger stopping rituals immediately.</p></div>",
            'pearl' => 'A pre-Hajj medication list and diagnosis card often becomes the fastest diagnostic tool once a pilgrim arrives symptomatic.',
        ],
        [
            'nav_title' => 'Cardiac Red Flags',
            'title_html' => "<i class='fas fa-triangle-exclamation text-yellow-200'></i> Symptoms You Must Not Normalize",
            'subtitle' => 'Warning signs during Tawaf, Sa\'i, Mina, and Arafat',
            'heading_html' => "<i class='fas fa-heart-circle-exclamation'></i> Saudi guidance gives explicit danger symptoms",
            'content_html' => "Saudi MOH advice for cardiac patients is direct: the pilgrim should seek the nearest healthcare center immediately for <strong>chest pain, pain radiating to the left arm, jaw, neck, or stomach, shortness of breath, dizziness, imbalance, or excessive sweating</strong>. During Hajj, these symptoms can be misread as fatigue or heat alone. They should instead trigger immediate cardiovascular evaluation until a safer explanation is proven.",
            'extra_html' => "<div class='card mt-6' style='border-left: 4px solid var(--danger);'><h3 style='font-weight:700; margin-bottom:1rem;'><i class='fas fa-bell'></i> Escalation cluster</h3><ul class='space-y-2'><li>Chest pressure or radiation</li><li>New or worsening dyspnea</li><li>Palpitations with weakness or near-syncope</li><li>Excessive sweating out of proportion to effort</li><li>Sudden fatigue that forces the pilgrim to stop</li></ul></div>",
            'pearl' => 'If the symptom pattern sounds ischemic, do not let the crowd or the ritual setting talk you out of that diagnosis.',
        ],
        [
            'nav_title' => 'Atypical Ischemia',
            'title_html' => "<i class='fas fa-user-clock text-orange-200'></i> Atypical Ischemia in Older and Diabetic Pilgrims",
            'subtitle' => 'Not every dangerous ACS presentation is classic chest pain',
            'heading_html' => "<i class='fas fa-triangle-exclamation'></i> The high-risk pilgrim may present with dyspnea, exhaustion, or diaphoresis more than pain",
            'content_html' => "Older pilgrims, diabetic patients, and those with chronic heart disease may present with ischemia as exertional dyspnea, marked fatigue, diaphoresis, nausea, or collapse rather than dramatic central chest pain. In Hajj, that can be mislabeled as heat exhaustion or simple overexertion. Clinicians should keep atypical ACS visible when the risk profile and exertional context fit, especially if symptoms are new, disproportionate, or recurrent.",
            'extra_html' => "<div class='grid-2 mt-6'><div class='card'><h3 style='font-weight:700; margin-bottom:0.75rem;'>Clues that still fit ischemia</h3><ul class='space-y-2'><li>Sudden exertional dyspnea with diaphoresis</li><li>New marked fatigue without clear respiratory findings</li><li>Nausea or upper-body discomfort in a high-risk pilgrim</li><li>Symptoms that recur with walking or crowd pressure</li></ul></div><div class='card'><h3 style='font-weight:700; margin-bottom:0.75rem;'>Why Hajj delays matter</h3><ul class='space-y-2'><li>Patients minimize symptoms to continue rituals</li><li>Heat can distract from ischemic physiology</li><li>Companions may normalize dangerous fatigue</li><li>Walking resumes before monitored evaluation starts</li></ul></div></div>",
            'micro_check' => [
                'tone' => 'danger',
                'eyebrow' => 'Atypical ACS',
                'title' => 'Quick Silent-Ischemia Pattern',
                'prompt' => 'Which Hajj presentation should still keep ACS high on the list even without classic chest pain?',
                'options' => [
                    'A' => 'New exertional dyspnea with diaphoresis in an older diabetic pilgrim',
                    'B' => 'Mild calf soreness after walking',
                    'C' => 'A single sneeze in an air-conditioned tent',
                    'D' => 'Sleepiness after a heavy meal with no exertional symptoms',
                ],
                'answer' => 'A',
                'explanation' => 'Older or diabetic pilgrims may present with ischemia as exertional dyspnea, diaphoresis, fatigue, or collapse rather than dramatic chest pain.',
                'success_message' => 'Correct. Atypical ischemia is still ischemia until proven otherwise.',
                'failure_message' => 'Think about the high-risk pilgrim with new exertional dyspnea and autonomic symptoms.',
            ],
            'pearl' => 'In mass-gathering cardiology, “not much chest pain” does not mean “not much risk.”',
        ],
        [
            'nav_title' => 'Four Cardiac Presentations',
            'title_html' => "<i class='fas fa-stethoscope text-emerald-200'></i> The Main Hajj Cardiac Presentations",
            'subtitle' => 'Four syndromes to think through quickly',
            'heading_html' => "<i class='fas fa-table-list'></i> Build the differential around physiology, not labels",
            'content_html' => "Most serious Hajj cardiovascular presentations fit four practical groups: <strong>acute coronary syndrome</strong>, <strong>acute heart failure or pulmonary edema</strong>, <strong>arrhythmia</strong>, and <strong>syncope or near-syncope</strong> from combined heat, dehydration, or rhythm instability. The differential stays broad, but these four buckets keep the first response organized while you assess vitals, perfusion, oxygenation, and electrocardiographic risk.",
            'extra_html' => <<<'HTML'
<div class='grid-2 mt-6'>
  <div class='card'><h3 style='font-weight:700; margin-bottom:0.75rem;'>Think ACS when</h3><p>Chest pain, radiation, diaphoresis, or exertional ischemic equivalents appear.</p></div>
  <div class='card'><h3 style='font-weight:700; margin-bottom:0.75rem;'>Think heart failure when</h3><p>Dyspnea, orthopnea, crackles, hypoxia, or fluid overload dominate.</p></div>
  <div class='card'><h3 style='font-weight:700; margin-bottom:0.75rem;'>Think arrhythmia when</h3><p>Palpitations, irregular pulse, presyncope, or sudden weakness occur.</p></div>
  <div class='card'><h3 style='font-weight:700; margin-bottom:0.75rem;'>Think combined heat plus cardiac stress when</h3><p>Collapse follows exertion with dehydration and poor reserve.</p></div>
</div>
<div class='hcx-lab mt-6' data-hcx-present-root>
  <div class='hcx-chip-grid'>
    <button type='button' class='hcx-chip' data-key='acs'>ACS</button>
    <button type='button' class='hcx-chip' data-key='hf'>Heart failure</button>
    <button type='button' class='hcx-chip' data-key='rhythm'>Arrhythmia</button>
    <button type='button' class='hcx-chip' data-key='collapse'>Heat + cardiac collapse</button>
  </div>
  <div class='hcx-panel' data-hcx-panel>
    <p class='hcx-kicker'>Cardiac branch</p>
    <h4>Tap the presentation bucket</h4>
    <p>Use this drill to connect the first clue, the first monitored data set, and the no-return rule before the pilgrim is allowed back into exertion.</p>
  </div>
</div>
HTML,
            'flashcards' => [
                [
                    'tone' => 'danger',
                    'front_eyebrow' => 'Pattern',
                    'front_title' => 'When should you think ACS first?',
                    'front_body' => 'Pause before flipping and name the ischemic pattern that matters most during Hajj exertion.',
                    'back_eyebrow' => 'Answer',
                    'back_title' => 'Chest pain plus radiation or diaphoresis',
                    'back_body' => 'Exertional chest pain, radiation, and sweating should keep ACS high on the list until proven otherwise.',
                ],
                [
                    'tone' => 'info',
                    'front_eyebrow' => 'Pattern',
                    'front_title' => 'When should heart failure move up?',
                    'front_body' => 'Recall the bedside clues that separate dyspnea from simple fatigue or heat stress.',
                    'back_eyebrow' => 'Answer',
                    'back_title' => 'Orthopnea, crackles, hypoxia, or fluid overload',
                    'back_body' => 'These findings should widen the differential toward acute heart failure or pulmonary edema.',
                ],
                [
                    'tone' => 'warning',
                    'front_eyebrow' => 'Pattern',
                    'front_title' => 'What makes collapse high-risk?',
                    'front_body' => 'Think about the history that should make you suspect arrhythmia instead of simple dehydration.',
                    'back_eyebrow' => 'Answer',
                    'back_title' => 'Sudden collapse, palpitations, or delayed recovery',
                    'back_body' => 'A bad syncope story means the patient needs rhythm-focused evaluation, not reassurance alone.',
                ],
            ],
            'pearl' => 'Hajj syncope is often mixed physiology. Heat and dehydration can unmask cardiac disease rather than replace it.',
        ],
        [
            'nav_title' => 'Chest Pain: First 10 Minutes',
            'title_html' => "<i class='fas fa-stopwatch text-sky-200'></i> Chest Pain: The First 10 Minutes",
            'subtitle' => 'Do the basics fast and in parallel',
            'heading_html' => "<i class='fas fa-bolt'></i> Early actions save myocardium and reduce delay",
            'content_html' => "For possible ACS in Hajj, the response should mirror standard emergency care: stop exertion immediately, place the patient in a monitored setting, obtain early ECG and vital signs, establish rapid medical evaluation, and activate the local pathway for transfer or advanced care. Aspirin, oxygen only if hypoxemic, and guideline-based therapy should follow the local emergency protocol. The major Hajj error is delay because the patient or team hopes it is only fatigue.",
            'extra_html' => "<div class='highlight-box warning mt-6'><h4 style='font-weight:700; margin-bottom:0.5rem;'><i class='fas fa-timer'></i> Operational warning</h4><p style='margin:0;'>Any patient with ischemic-sounding chest pain should leave the ritual stream immediately. Diagnostic work starts faster when the patient is physically out of the crowd flow.</p></div>",
            'flashcards' => [
                [
                    'tone' => 'danger',
                    'front_eyebrow' => 'First move',
                    'front_title' => 'What happens before the ECG?',
                    'front_body' => 'Name the action that prevents the next dangerous delay in a crowded ritual zone.',
                    'back_eyebrow' => 'Answer',
                    'back_title' => 'Stop exertion and remove the patient from the ritual stream',
                    'back_body' => 'The patient needs to leave the crowd flow immediately so monitored evaluation can start without obstruction.',
                ],
                [
                    'tone' => 'info',
                    'front_eyebrow' => 'Core data',
                    'front_title' => 'What belongs in the first 10 minutes?',
                    'front_body' => 'Try to recall the early parallel bundle before you flip.',
                    'back_eyebrow' => 'Answer',
                    'back_title' => 'Vitals, monitored setting, early ECG, and rapid escalation',
                    'back_body' => 'These steps should happen fast and in parallel for possible ACS during Hajj.',
                ],
                [
                    'tone' => 'success',
                    'front_eyebrow' => 'Therapy pearl',
                    'front_title' => 'When do you give oxygen?',
                    'front_body' => 'This one is easy to overuse under pressure. Flip only after you answer.',
                    'back_eyebrow' => 'Answer',
                    'back_title' => 'Only if the patient is hypoxemic',
                    'back_body' => 'Oxygen is not automatic for every chest pain patient. Use it when hypoxemia is present according to the local emergency pathway.',
                ],
            ],
            'pearl' => 'In crowded medicine, the fastest way to lose time is to hesitate before moving the patient to an evaluation zone.',
        ],
        [
            'nav_title' => 'Dyspnea and Heart Failure',
            'title_html' => "<i class='fas fa-lungs text-cyan-200'></i> Dyspnea and Acute Heart Failure",
            'subtitle' => 'Not every breathless pilgrim has heat exhaustion',
            'heading_html' => "<i class='fas fa-bed-pulse'></i> Separate fluid overload from heat stress and infection",
            'content_html' => "Shortness of breath during Hajj can represent pulmonary edema, pneumonia, asthma, pulmonary embolism, heat illness, or simple exhaustion. Heart failure becomes more likely when dyspnea is paired with orthopnea, crackles, hypoxia, edema, or prior cardiac disease. Heat may still be present, but clinicians should resist the shortcut of attributing all Hajj dyspnea to heat alone. The wrong label delays the right therapy.",
            'extra_html' => "<div class='card mt-6' style='border-top: 4px solid var(--info);'><h3 style='font-weight:700; margin-bottom:1rem;'><i class='fas fa-magnifying-glass'></i> Bedside clues that tilt toward heart failure</h3><ul class='space-y-2'><li>Known reduced cardiac reserve</li><li>New hypoxia out of proportion to exertion</li><li>Bibasal crackles or marked work of breathing</li><li>Need to sit upright to breathe comfortably</li><li>Recent missed cardiac medications</li></ul></div>",
            'pearl' => 'When dyspnea persists after cooling and rest, widen the lens quickly and think cardiac or respiratory failure.',
        ],
        [
            'nav_title' => 'First Data',
            'title_html' => "<i class='fas fa-wave-square text-sky-200'></i> The First Monitored Data Set",
            'subtitle' => 'ECG, pulse pattern, oxygenation, and perfusion belong early',
            'heading_html' => "<i class='fas fa-monitor-waveform'></i> Good cardiac triage during Hajj depends on collecting the right early data fast",
            'content_html' => "Once a symptomatic pilgrim is out of the crowd flow, the next crucial step is a monitored assessment: vital signs, oxygen saturation, pulse regularity, and an early ECG when available. This is especially important for chest pain, palpitations, collapse, and unexplained dyspnea. The purpose is not paperwork. It is to decide whether the patient is ischemic, in rhythm trouble, fluid overloaded, or still unstable despite brief rest.",
            'extra_html' => "<div class='grid-3 mt-6'><div class='card'><h3 style='font-weight:700; margin-bottom:0.75rem;'>Vitals</h3><p>Hypotension, tachycardia, or hypoxia change urgency immediately.</p></div><div class='card'><h3 style='font-weight:700; margin-bottom:0.75rem;'>Pulse / ECG</h3><p>Irregular rhythm, fast rate, or ischemic changes move the patient out of the low-risk lane.</p></div><div class='card'><h3 style='font-weight:700; margin-bottom:0.75rem;'>Reassessment</h3><p>Repeat the data after brief stabilization rather than relying on the first moment alone.</p></div></div>",
            'flashcards' => [
                [
                    'tone' => 'info',
                    'front_eyebrow' => 'Cardiac triage',
                    'front_title' => 'What belongs in the first monitored bundle?',
                    'front_body' => 'Think beyond “looked tired in the crowd.”',
                    'back_eyebrow' => 'Answer',
                    'back_title' => 'Vitals, oxygenation, pulse pattern, and early ECG',
                    'back_body' => 'Those elements help define ischemia, arrhythmia, heart failure, and hemodynamic risk early.',
                ],
            ],
            'pearl' => 'The difference between “fatigue” and “cardiac emergency” often appears only after the first monitored data are collected.',
        ],
        [
            'nav_title' => 'Palpitations and Collapse',
            'title_html' => "<i class='fas fa-wave-square text-violet-200'></i> Palpitations, Syncope, and Collapse",
            'subtitle' => 'Arrhythmia until proven otherwise in the wrong context',
            'heading_html' => "<i class='fas fa-heart-circle-bolt'></i> Collapse after exertion deserves rhythm thinking",
            'content_html' => "Presyncope or collapse during Hajj may come from dehydration alone, but it can also reflect atrial fibrillation with rapid rate, conduction disease, ischemia, or ventricular arrhythmia in a vulnerable patient. The key is context: sudden onset, no prodrome, persistent palpitations, chest symptoms, injury from collapse, or delayed recovery all push the evaluation toward higher-risk rhythm causes and away from simple fatigue.",
            'extra_html' => "<div class='grid-2 mt-6'><div class='card'><h3 style='font-weight:700; margin-bottom:0.75rem;'>Lower-risk pattern</h3><p>Lightheadedness after prolonged standing with fast recovery once supine and cooled.</p></div><div class='card'><h3 style='font-weight:700; margin-bottom:0.75rem;'>Higher-risk pattern</h3><p>Sudden collapse, chest pain, palpitations, head injury, or slow return to baseline.</p></div></div>",
            'pearl' => 'Do not let a recovered appearance erase the significance of a bad collapse story.',
        ],
        [
            'nav_title' => 'Medication Gaps',
            'title_html' => "<i class='fas fa-pills text-amber-100'></i> Medication Gaps, Diuretics, and Anticoagulation Issues",
            'subtitle' => 'The prescription story changes the cardiac story quickly',
            'heading_html' => "<i class='fas fa-notes-medical'></i> Missed medication, diuresis, and anticoagulants are not background details during Hajj",
            'content_html' => "Hajj travel and crowd movement can lead to missed doses of heart-failure medication, antianginals, anticoagulants, or rate-control therapy. Diuretics can also interact with heat and dehydration, making dizziness and collapse harder to interpret. In a symptomatic pilgrim, medication continuity is part of the emergency history because it changes the differential, the bleeding risk after a fall, and the likelihood of recurrent deterioration during the next ritual segment.",
            'extra_html' => "<div class='card mt-6' style='border-left: 4px solid var(--warning);'><h3 style='font-weight:700; margin-bottom:1rem;'><i class='fas fa-clipboard'></i> Ask immediately</h3><ul class='space-y-2'><li>Were today's cardiac medications taken?</li><li>Is the pilgrim on a diuretic and now dehydrated?</li><li>Is the pilgrim anticoagulated after a collapse or head strike?</li><li>Did symptoms begin after missed doses, long walking, or poor intake?</li></ul></div>",
            'pearl' => 'A medication gap can turn a borderline pilgrim into an emergency by the next crowd surge.',
        ],
        [
            'nav_title' => 'Medication and Ritual Modification',
            'title_html' => "<i class='fas fa-pills text-amber-200'></i> Medication Continuity and Ritual Modification",
            'subtitle' => 'Small operational choices change outcomes',
            'heading_html' => "<i class='fas fa-wheelchair'></i> Wheelchairs, rest, and salt restriction are part of the plan",
            'content_html' => "Saudi cardiac guidance advises pilgrims to keep enough medication, avoid excessive exertion, follow a low-fat and low-salt diet when prescribed, and <strong>use a wheelchair during Sa\'i and Tawaf when tired</strong>. They are also encouraged to perform Hajj with relatives or companions who can help in an emergency. For clinicians, this means supportive counseling should be practical: not just 'be careful,' but exactly how to reduce exertion and preserve medication adherence in the ritual setting.",
            'extra_html' => "<div class='highlight-box success mt-6'><h4 style='font-weight:700; margin-bottom:0.5rem;'><i class='fas fa-people-group'></i> Protective strategy</h4><p style='margin:0;'>A companion who knows the diagnosis, carries the medication list, and understands the red flags can shorten time to care dramatically if symptoms recur in the crowd.</p></div>",
            'pearl' => 'The best cardiovascular rescue is often the one you prevented with pacing, wheelchair support, and medication continuity.',
        ],
        [
            'nav_title' => 'Companion Briefing',
            'title_html' => "<i class='fas fa-people-group text-green-200'></i> Companion Briefing and No-Return Instructions",
            'subtitle' => 'The team around the pilgrim can prevent the second event',
            'heading_html' => "<i class='fas fa-bullhorn'></i> A safe discharge needs a shared plan, not only a better symptom score",
            'content_html' => "When a cardiac pilgrim improves after rest or evaluation, the next risk often depends on what the companions understand. They should know which symptoms mean immediate return, whether wheelchair support is required, which medications must not be missed, and whether the pilgrim should avoid the next ritual segment entirely. In Hajj care, companion instructions are part of the treatment plan because the patient rarely walks alone.",
            'extra_html' => "<div class='grid-2 mt-6'><div class='card'><h3 style='font-weight:700; margin-bottom:0.75rem;'>Companions should know</h3><ul class='space-y-2'><li>Chest pain or dyspnea red flags</li><li>Medication timing and access</li><li>When the pilgrim must use a wheelchair</li><li>How to reach the nearest health point quickly</li></ul></div><div class='card'><h3 style='font-weight:700; margin-bottom:0.75rem;'>No-return examples</h3><ul class='space-y-2'><li>Any unresolved chest pain story</li><li>Persistent palpitations or syncope concern</li><li>Ongoing hypoxia or heart-failure physiology</li><li>Unclear diagnosis after a concerning event</li></ul></div></div>",
            'pearl' => 'A pilgrim who is discharged without a companion briefing is often only half-discharged.',
        ],
        [
            'nav_title' => 'Transfer and No-Return',
            'title_html' => "<i class='fas fa-hospital text-indigo-200'></i> Disposition, Transfer, and No-Return Rules",
            'subtitle' => 'Protect the patient from the next stress wave',
            'heading_html' => "<i class='fas fa-arrow-up-right-dots'></i> Stabilization is not the same as fitness to resume",
            'content_html' => "Pilgrims with chest pain, recurrent dyspnea, persistent palpitations, syncope, ECG abnormalities, hemodynamic instability, or unclear diagnosis need higher-level evaluation and should not return to exposed exertion. Even when symptoms improve, the next question is whether the patient can tolerate the <strong>next climb, next heat period, and next crowd bottleneck</strong>. If the answer is uncertain, escalation is the safer choice.",
            'pearl' => 'In Hajj cardiology, disposition is a forecast. Ask whether the patient is safe for the next ritual, not just calmer than five minutes ago.',
        ],
    ],
    'summary' => [
        'core_points' => [
            'Hajj places older and chronically ill pilgrims under sustained cardiovascular stress',
            'Chest pain, radiation, dyspnea, dizziness, and diaphoresis need urgent evaluation',
            'ACS, heart failure, arrhythmia, and mixed heat-cardiac collapse are the big four patterns',
            'Wheelchairs, delayed exertion, and transfer are part of good care rather than signs of failure',
        ],
        'pearl_points' => [
            'Carry diagnosis and medication information into the field workflow',
            'Move symptomatic patients out of the ritual stream early',
            'Do not normalize exertional chest symptoms because the patient looks determined',
            'Return to rituals only after you judge the next physiologic challenge to be safe',
        ],
        'callout_html' => 'The quiz focuses on the threshold moments that matter most: when to escalate, when to stop rituals, and when to suspect real cardiac disease despite a Hajj setting.',
    ],
    'quiz' => [
        [
            'q' => 'Which pilgrim most clearly needs pre-Hajj re-evaluation or possible deferment based on Saudi health ability guidance?',
            'opts' => [
                'A' => 'A pilgrim with stable hypertension controlled on one medication',
                'B' => 'A pilgrim with heart failure symptoms on minimal exertion',
                'C' => 'A pilgrim with occasional motion sickness',
                'D' => 'A pilgrim with a remote history of childhood murmur and no symptoms',
            ],
            'ans' => 'B',
            'exp' => 'Saudi Hajj health requirements identify heart failure with symptoms on minimal effort as a condition that may compromise the physical ability required for Hajj.',
        ],
        [
            'q' => 'According to Saudi cardiac guidance, which symptom cluster should trigger immediate healthcare evaluation during Hajj?',
            'opts' => [
                'A' => 'Chest pain radiating to the arm or jaw with shortness of breath and sweating',
                'B' => 'Mild leg soreness after walking',
                'C' => 'Simple hunger before lunch',
                'D' => 'Sleepiness after late-night worship with no other symptoms',
            ],
            'ans' => 'A',
            'exp' => 'Chest pain, radiation, shortness of breath, dizziness, and excessive sweating are all explicitly flagged by Saudi MOH as warning symptoms for cardiac patients during Hajj.',
        ],
        [
            'q' => 'A pilgrim becomes tired and dyspneic during Tawaf but remains hemodynamically stable. Which advice aligns best with Saudi Hajj guidance?',
            'opts' => [
                'A' => 'Force the pilgrim to finish quickly before resting',
                'B' => 'Use a wheelchair or reduce exertion while reassessing clinically',
                'C' => 'Ignore the symptoms because crowding causes anxiety in everyone',
                'D' => 'Tell the pilgrim to stop all medication until the ritual ends',
            ],
            'ans' => 'B',
            'exp' => 'Saudi cardiac guidance specifically endorses reducing exertion and using a wheelchair during Sa\'i and Tawaf when fatigue develops.',
        ],
        [
            'q' => 'Which collapse story should make you most concerned about arrhythmia or other high-risk cardiac syncope?',
            'opts' => [
                'A' => 'Brief lightheadedness after standing that resolves rapidly after cooling',
                'B' => 'Sudden collapse with palpitations and delayed recovery',
                'C' => 'Sleepiness after a meal',
                'D' => 'Mild calf cramp after walking',
            ],
            'ans' => 'B',
            'exp' => 'Sudden collapse, palpitations, injury, and delayed recovery are higher-risk features that should not be dismissed as simple dehydration or fatigue.',
        ],
        [
            'q' => 'What is the safest disposition principle after a pilgrim improves from initial chest pain or dyspnea management?',
            'opts' => [
                'A' => 'Return to rituals immediately because the symptoms briefly settled',
                'B' => 'Discharge only if the crowd is light',
                'C' => 'Decide based on whether the patient is safe for the next exertional exposure and ritual segment',
                'D' => 'Let companions choose without clinical input',
            ],
            'ans' => 'C',
            'exp' => 'Disposition in Hajj care must anticipate the next heat, crowd, and walking challenge rather than relying on a short-lived improvement.',
        ],
        [
            'q' => 'Which presentation should still keep ACS high on the list even without classic crushing chest pain?',
            'opts' => [
                'A' => 'New exertional dyspnea with diaphoresis in an older diabetic pilgrim',
                'B' => 'A minor foot blister after walking',
                'C' => 'Hunger before a meal',
                'D' => 'Mild sleepiness after late worship with no exertional symptoms',
            ],
            'ans' => 'A',
            'exp' => 'Older or diabetic pilgrims may have ischemia with exertional dyspnea, diaphoresis, nausea, or marked fatigue rather than classic central chest pain.',
        ],
        [
            'q' => 'Which history detail most changes the interpretation of collapse or recurrent dizziness during Hajj?',
            'opts' => [
                'A' => 'The pilgrim prefers tea to coffee',
                'B' => 'Missed cardiac medication or anticoagulant use after a fall',
                'C' => 'The pilgrim wore new sandals',
                'D' => 'The pilgrim carried a small bag',
            ],
            'ans' => 'B',
            'exp' => 'Missed cardiac therapy can precipitate symptoms, and anticoagulation changes the risk after collapse or head injury.',
        ],
    ],
    'references' => [
        [
            'title' => 'Saudi Ministry of Health',
            'icon' => 'fas fa-landmark',
            'tone' => 'success',
            'items' => [
                ['text' => 'Health guidelines for cardiac and other chronic disease patients during Hajj or Umrah', 'url' => 'https://www.moh.gov.sa/en/healthawareness/pilgrims-health/pages/health-tips-for-some-patients-during-hajj.aspx'],
                ['text' => 'Saudi Hajj health requirements and recommendations', 'url' => 'https://www.moh.gov.sa/HealthAwareness/Pilgrims-Health/Documents/Hajj-Health-Requirements-English-language.pdf'],
            ],
        ],
        [
            'title' => 'Clinical Context',
            'icon' => 'fas fa-book-open-reader',
            'tone' => 'warning',
            'items' => [
                ['text' => 'CDC Yellow Book: Saudi Arabia Hajj and Umrah pilgrimages', 'url' => 'https://www.cdc.gov/yellow-book/hcp/africa-middle-east/saudi-arabia-hajj-and-umrah-pilgrimages.html'],
                'Use this module alongside your local ACS, heart failure, and syncope pathways.',
            ],
        ],
    ],
    'inline_style' => <<<'CSS'
.hcx-lab {
    margin-top: 1.25rem;
}

.hcx-chip-grid {
    display: grid;
    gap: 0.75rem;
    grid-template-columns: repeat(auto-fit, minmax(165px, 1fr));
}

.hcx-chip {
    border: 1px solid rgba(220, 38, 38, 0.18);
    background: linear-gradient(135deg, rgba(255, 255, 255, 0.92), rgba(254, 242, 242, 0.96));
    color: var(--text);
    border-radius: 18px;
    padding: 0.95rem 1rem;
    font-weight: 700;
    text-align: left;
    transition: transform 0.18s ease, box-shadow 0.18s ease, border-color 0.18s ease;
}

.hcx-chip:hover,
.hcx-chip:focus-visible {
    transform: translateY(-1px);
    border-color: rgba(220, 38, 38, 0.42);
    box-shadow: 0 12px 24px rgba(15, 23, 42, 0.12);
    outline: none;
}

.hcx-chip.is-active {
    background: linear-gradient(135deg, rgba(220, 38, 38, 0.14), rgba(14, 165, 233, 0.1));
    border-color: rgba(14, 165, 233, 0.38);
}

.hcx-panel {
    margin-top: 1rem;
    border-radius: 22px;
    padding: 1.25rem;
    background: linear-gradient(145deg, rgba(255, 255, 255, 0.96), rgba(239, 246, 255, 0.96));
    border: 1px solid rgba(14, 165, 233, 0.16);
    box-shadow: 0 18px 40px rgba(15, 23, 42, 0.08);
}

.hcx-panel h4 {
    margin: 0.2rem 0 0.6rem;
    font-size: 1.05rem;
    font-weight: 800;
}

.hcx-kicker {
    margin: 0;
    font-size: 0.78rem;
    letter-spacing: 0.08em;
    text-transform: uppercase;
    color: var(--danger);
    font-weight: 800;
}

.hcx-list {
    margin: 0.85rem 0 0;
    padding-left: 1.15rem;
}

.hcx-list li + li {
    margin-top: 0.35rem;
}

/* Dark mode — interactive lab readability */
:is(html[data-theme="dark"], html.dark-mode, body.dark-mode, .dark-mode) .hcx-lab__intro,
:is(html[data-theme="dark"], html.dark-mode, body.dark-mode, .dark-mode) .hcx-panel,
:is(html[data-theme="dark"], html.dark-mode, body.dark-mode, .dark-mode) .hcx-panel__fact,
:is(html[data-theme="dark"], html.dark-mode, body.dark-mode, .dark-mode) .hcx-chip {
    background: #1e293b !important;
    background-image: none !important;
    border-color: #475569 !important;
    color: #f1f5f9 !important;
    box-shadow: 0 12px 28px -20px rgba(0, 0, 0, 0.55) !important;
}

:is(html[data-theme="dark"], html.dark-mode, body.dark-mode, .dark-mode) .hcx-lab__intro h3,
:is(html[data-theme="dark"], html.dark-mode, body.dark-mode, .dark-mode) .hcx-panel h3,
:is(html[data-theme="dark"], html.dark-mode, body.dark-mode, .dark-mode) .hcx-chip__title {
    color: #f8fafc !important;
}

:is(html[data-theme="dark"], html.dark-mode, body.dark-mode, .dark-mode) .hcx-lab__intro p,
:is(html[data-theme="dark"], html.dark-mode, body.dark-mode, .dark-mode) .hcx-panel p,
:is(html[data-theme="dark"], html.dark-mode, body.dark-mode, .dark-mode) .hcx-chip__meta,
:is(html[data-theme="dark"], html.dark-mode, body.dark-mode, .dark-mode) .hcx-panel__fact p,
:is(html[data-theme="dark"], html.dark-mode, body.dark-mode, .dark-mode) .hcx-panel__fact span {
    color: #cbd5e1 !important;
}

:is(html[data-theme="dark"], html.dark-mode, body.dark-mode, .dark-mode) .hcx-lab__eyebrow,
:is(html[data-theme="dark"], html.dark-mode, body.dark-mode, .dark-mode) .hcx-panel__eyebrow {
    color: #fbbf24 !important;
}

:is(html[data-theme="dark"], html.dark-mode, body.dark-mode, .dark-mode) .hcx-chip.is-active {
    background: #1e3a5f !important;
    background-image: none !important;
    border-color: #60a5fa !important;
    color: #f8fafc !important;
}

:is(html[data-theme="dark"], html.dark-mode, body.dark-mode, .dark-mode) .hcx-chip.is-active .hcx-chip__title,
:is(html[data-theme="dark"], html.dark-mode, body.dark-mode, .dark-mode) .hcx-chip.is-active .hcx-chip__meta {
    color: #f1f5f9 !important;
}

:is(html[data-theme="dark"], html.dark-mode, body.dark-mode, .dark-mode) .hcx-chip:hover,
:is(html[data-theme="dark"], html.dark-mode, body.dark-mode, .dark-mode) .hcx-chip:focus-visible {
    border-color: #93c5fd !important;
    background: #273549 !important;
}

CSS,
    'inline_script' => <<<'JS'
(() => {
    const root = document.querySelector('[data-hcx-present-root]');
    if (!root) {
        return;
    }

    const panel = root.querySelector('[data-hcx-panel]');
    const buttons = Array.from(root.querySelectorAll('[data-key]'));
    const data = {
        acs: {
            kicker: 'Cardiac branch',
            title: 'ACS bucket',
            body: 'This branch rises when the story sounds ischemic, even if the crowd keeps trying to normalize it as fatigue.',
            bullets: [
                'First clue: chest pain, radiation, diaphoresis, nausea, or exertional ischemic equivalent',
                'First monitored data: ECG, vital signs, oxygenation, rapid transfer pathway',
                'No-return rule: unresolved ischemic story or abnormal monitored data means no return to rituals',
            ],
        },
        hf: {
            kicker: 'Cardiac branch',
            title: 'Heart failure / pulmonary edema bucket',
            body: 'Think about congestion and oxygenation, not just “shortness of breath after walking.”',
            bullets: [
                'First clue: dyspnea with orthopnea, crackles, edema, or known heart disease',
                'First monitored data: oxygen saturation, work of breathing, lung findings, hemodynamic trend',
                'No-return rule: hypoxia, persistent dyspnea, or unclear cause means higher-level care',
            ],
        },
        rhythm: {
            kicker: 'Cardiac branch',
            title: 'Arrhythmia bucket',
            body: 'Collapse with palpitations or an irregular pulse should be treated like rhythm disease until proven otherwise.',
            bullets: [
                'First clue: palpitations, irregular pulse, sudden weakness, presyncope, delayed recovery',
                'First monitored data: pulse regularity, ECG, injury-from-collapse history, medication gaps',
                'No-return rule: persistent palpitations, syncope concern, or abnormal ECG means no ritual restart',
            ],
        },
        collapse: {
            kicker: 'Cardiac branch',
            title: 'Heat + cardiac collapse bucket',
            body: 'During Hajj, heat and dehydration may expose cardiac disease rather than explain it away.',
            bullets: [
                'First clue: exertional collapse in an older or comorbid pilgrim with poor intake or heat exposure',
                'First monitored data: pulse pattern, oxygenation, ECG, perfusion, medication history',
                'No-return rule: if the physiology is mixed or uncertain, escalation is safer than reassurance',
            ],
        },
    };

    const render = (key) => {
        const item = data[key];
        if (!item) {
            return;
        }
        buttons.forEach((button) => {
            button.classList.toggle('is-active', button.dataset.key === key);
        });
        panel.innerHTML = `
            <p class="hcx-kicker">${item.kicker}</p>
            <h4>${item.title}</h4>
            <p>${item.body}</p>
            <ul class="hcx-list">
                ${item.bullets.map((bullet) => `<li>${bullet}</li>`).join('')}
            </ul>
        `;
    };

    buttons.forEach((button) => {
        button.addEventListener('click', () => render(button.dataset.key));
    });

    render('acs');
})();
JS,
    'completion_cards' => [
        ['icon' => 'fas fa-heart-circle-check', 'title' => 'Red Flag Recognition', 'text' => 'You can now spot the symptom clusters that need immediate cardiac escalation during Hajj.'],
        ['icon' => 'fas fa-wheelchair', 'title' => 'Safe Ritual Modification', 'text' => 'You have practical tools for reducing exertion without losing patient-centered Hajj care.'],
        ['icon' => 'fas fa-wave-square', 'title' => 'Collapse Evaluation', 'text' => 'You can approach syncope and palpitations with a more disciplined cardiovascular differential.'],
    ],
    'completion_message' => 'You have successfully completed the Hajj Cardiovascular Emergencies course.',
];

require_once __DIR__ . '/../../includes/course_shell_renderer.php';
