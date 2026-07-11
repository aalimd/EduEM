<?php
/** @note PHP 8.4+ runtime target (EduBasic modernization) */
$adultFeverSlides = [
    [
        'nav_title' => 'Why Fever Matters',
        'title_html' => '<i class="fas fa-thermometer-half text-amber-100"></i> Fever Is A Sign, Not A Diagnosis',
        'subtitle' => 'The ED job is to find danger, source clues, and the right disposition',
        'heading_html' => '<i class="fas fa-bullseye"></i> Start broad, then narrow deliberately',
        'content_html' => 'Adult fever is one of the most common ED presentations, but the spectrum ranges from self-limited viral illness to septic shock, meningitis, endocarditis, and neutropenic emergency. The first decision is not which antibiotic to use. It is whether the patient is unstable, immunologically vulnerable, or carrying a time-critical source that needs immediate escalation.',
        'extra_html' => <<<'HTML'
<div class="fever-interactive-block mt-6" data-fever-triage-root>
    <div class="fever-choice-grid">
        <button type="button" class="fever-choice is-active" data-fever-triage="danger">
            <span class="fever-choice-icon"><i class="fas fa-triangle-exclamation"></i></span>
            <span class="fever-choice-body">
                <strong>Danger First</strong>
                <span>Instability, meningismus, respiratory failure, and shock outrank the full differential.</span>
            </span>
        </button>
        <button type="button" class="fever-choice" data-fever-triage="source">
            <span class="fever-choice-icon"><i class="fas fa-magnifying-glass-location"></i></span>
            <span class="fever-choice-body">
                <strong>Source Hunt</strong>
                <span>Most fever workups start narrowing once the source family becomes visible.</span>
            </span>
        </button>
        <button type="button" class="fever-choice" data-fever-triage="host">
            <span class="fever-choice-icon"><i class="fas fa-user-shield"></i></span>
            <span class="fever-choice-body">
                <strong>Host Risk</strong>
                <span>Older, neutropenic, immunocompromised, and asplenic patients escalate sooner.</span>
            </span>
        </button>
    </div>
    <div class="fever-detail-panel">
        <div class="fever-detail is-visible" data-fever-triage-detail="danger">
            <h3><i class="fas fa-bolt"></i> Danger clues that change the whole visit</h3>
            <ul class="space-y-2">
                <li><strong>Poor perfusion or hypotension:</strong> start resuscitation and serious-infection treatment while clarifying the source</li>
                <li><strong>Altered mental status or meningismus:</strong> think CNS infection, sepsis, or another brain-threatening process</li>
                <li><strong>Hypoxia or severe work of breathing:</strong> pulmonary source and respiratory failure can outrun the temperature story</li>
            </ul>
        </div>
        <div class="fever-detail" data-fever-triage-detail="source" hidden>
            <h3><i class="fas fa-location-crosshairs"></i> Source clues that usually pay off early</h3>
            <p>Respiratory symptoms, urinary features, abdominal pain, rash, line access, dental disease, back pain, and travel or device history do more to narrow fever than a generic pan-culture approach.</p>
        </div>
        <div class="fever-detail" data-fever-triage-detail="host" hidden>
            <h3><i class="fas fa-user-shield"></i> Host-risk shortcuts</h3>
            <p>Neutropenia, transplant, biologics, frail older age, and asplenia lower the threshold for cultures, admission, and early empiric treatment even when the temperature story seems modest.</p>
        </div>
    </div>
</div>
HTML,
        'pearl' => 'Broad fever thinking prevents missed catastrophes. Narrow fever thinking prevents unnecessary antibiotics.',
    ],
    [
        'nav_title' => 'First 5 Minutes',
        'title_html' => '<i class="fas fa-stopwatch text-red-100"></i> The First 5 Minutes',
        'subtitle' => 'ABCs, perfusion, mental status, and temperature context',
        'heading_html' => '<i class="fas fa-heartbeat"></i> Stabilize before you intellectualize',
        'content_html' => 'A febrile patient with hypotension, hypoxia, respiratory distress, altered mental status, or rapidly worsening appearance should be managed as a time-critical emergency while the source is being clarified. Fever does not make the patient sick. Shock, hypoperfusion, CNS infection, airway compromise, or severe host vulnerability do.',
        'extra_html' => <<<'HTML'
<div class="grid-2 mt-6">
    <div class="card" style="border-left: 4px solid var(--danger);">
        <h3 style="font-weight: 700; margin-bottom: 0.75rem;">Immediate Priorities</h3>
        <ul class="space-y-2">
            <li>Airway, breathing, oxygenation, and work of breathing</li>
            <li>Heart rate, blood pressure, perfusion, and capillary refill</li>
            <li>Mental status, focal deficits, and glucose when needed</li>
            <li>IV access, monitoring, and early fluid/antimicrobial planning when severe infection is likely</li>
        </ul>
    </div>
    <div class="card" style="border-left: 4px solid var(--warning);">
        <h3 style="font-weight: 700; margin-bottom: 0.75rem;">Temperature Notes</h3>
        <ul class="space-y-2">
            <li>Confirm how the temperature was measured</li>
            <li>A normal temperature does not exclude serious infection in older or immunocompromised patients</li>
            <li>Hyperthermia syndromes do not behave like set-point fever and need active cooling</li>
        </ul>
    </div>
</div>
<div class="fever-interactive-block mt-6" data-fever-escalation-root>
    <div class="fever-choice-grid fever-choice-grid--wide">
        <button type="button" class="fever-choice is-active" data-fever-escalation="sepsis">
            <span class="fever-choice-icon"><i class="fas fa-droplet"></i></span>
            <span class="fever-choice-body">
                <strong>Shock / Sepsis</strong>
                <span>Perfusion problem first, source second.</span>
            </span>
        </button>
        <button type="button" class="fever-choice" data-fever-escalation="cns">
            <span class="fever-choice-icon"><i class="fas fa-brain"></i></span>
            <span class="fever-choice-body">
                <strong>CNS Infection</strong>
                <span>Headache, meningismus, seizure, or confusion changes urgency.</span>
            </span>
        </button>
        <button type="button" class="fever-choice" data-fever-escalation="neutropenia">
            <span class="fever-choice-icon"><i class="fas fa-shield-virus"></i></span>
            <span class="fever-choice-body">
                <strong>Neutropenic Fever</strong>
                <span>The host alone can make this an emergency.</span>
            </span>
        </button>
        <button type="button" class="fever-choice" data-fever-escalation="hyperthermia">
            <span class="fever-choice-icon"><i class="fas fa-sun"></i></span>
            <span class="fever-choice-body">
                <strong>Hyperthermia</strong>
                <span>Active cooling logic is different from infectious fever.</span>
            </span>
        </button>
    </div>
    <div class="fever-detail-panel">
        <div class="fever-detail is-visible" data-fever-escalation-detail="sepsis">
            <h3><i class="fas fa-heartbeat"></i> Shock or sepsis lane</h3>
            <p>Resuscitate early, treat likely serious infection without avoidable delay, and let the source clarification happen in parallel. The hypotensive febrile patient is never a "wait and see" case.</p>
        </div>
        <div class="fever-detail" data-fever-escalation-detail="cns" hidden>
            <h3><i class="fas fa-brain"></i> CNS infection lane</h3>
            <p>Headache, meningismus, seizure, focal deficit, or unexplained altered mental status raise meningitis or encephalitis. Imaging and LP decisions should move on a faster track.</p>
        </div>
        <div class="fever-detail" data-fever-escalation-detail="neutropenia" hidden>
            <h3><i class="fas fa-shield-virus"></i> Neutropenic fever lane</h3>
            <p>Recent chemotherapy plus fever is enough to trigger rapid cultures, empiric antibacterials, and escalation. Do not wait for a dramatic appearance or clear source.</p>
        </div>
        <div class="fever-detail" data-fever-escalation-detail="hyperthermia" hidden>
            <h3><i class="fas fa-sun"></i> Hyperthermia lane</h3>
            <p>Heat stroke and related syndromes need rapid active cooling, physiologic support, and removal from heat exposure. They are not managed like ordinary infectious fever.</p>
        </div>
    </div>
</div>
HTML,
        'flashcards' => [
            [
                'tone' => 'danger',
                'front_eyebrow' => 'Core move',
                'front_title' => 'What comes before the full fever differential?',
                'front_body' => 'Think like the first 5 minutes of emergency care.',
                'back_eyebrow' => 'Answer',
                'back_title' => 'ABCs, perfusion, and instability screening',
                'back_body' => 'The unstable febrile patient needs resuscitation and escalation while the source is being clarified, not a delayed diagnostic workup.',
            ],
        ],
        'pearl' => 'If the patient looks septic, meningitic, or shocked, the workup and treatment must happen in parallel.',
    ],
    [
        'nav_title' => 'History Map',
        'title_html' => '<i class="fas fa-clipboard-list text-orange-100"></i> History That Changes The Differential',
        'subtitle' => 'Localizing symptoms, exposures, devices, and medications',
        'heading_html' => '<i class="fas fa-route"></i> Ask the questions that reveal source and risk',
        'content_html' => 'Fever history should quickly sort patients into likely syndromes and hidden-risk groups. Duration, pattern, rigors, sick contacts, respiratory symptoms, urinary symptoms, abdominal pain, headache, rash, back pain, and device history all change the workup. Travel, recent antibiotics, immunosuppressants, chemotherapy, and indwelling lines or prosthetic material can completely reshape the differential.',
        'extra_html' => <<<'HTML'
<div class="grid-2 mt-6">
    <div class="card">
        <h3 style="font-weight: 700; margin-bottom: 0.75rem;">High-Yield Questions</h3>
        <ul class="space-y-2">
            <li>Respiratory, urinary, abdominal, CNS, skin, or joint symptoms</li>
            <li>Recent surgery, devices, line access, wounds, or dental infection</li>
            <li>IV drug use, prosthetic valves, or endocarditis risk</li>
            <li>Recent hospitalization, antibiotics, or resistant-organism history</li>
        </ul>
    </div>
    <div class="card">
        <h3 style="font-weight: 700; margin-bottom: 0.75rem;">Exposure Questions</h3>
        <ul class="space-y-2">
            <li>Travel destinations and timing of return</li>
            <li>Animal, insect, water, or food exposures</li>
            <li>Chemotherapy, steroids, transplant, or HIV history</li>
            <li>New medications that could trigger drug fever</li>
        </ul>
    </div>
</div>
HTML,
        'flashcards' => [
            [
                'tone' => 'primary',
                'front_eyebrow' => 'Recall',
                'front_title' => 'History Map',
                'front_body' => 'What history domains separate routine fever from dangerous infection?',
                'back_eyebrow' => 'Pearl',
                'back_title' => 'Remember',
                'back_body' => 'In fever, the difference between routine and dangerous is often hidden in the exposure history.',
            ],
        ],
        'pearl' => 'In fever, the difference between routine and dangerous is often hidden in the exposure history.',
    ],
    [
        'nav_title' => 'Source-Focused Exam',
        'title_html' => '<i class="fas fa-stethoscope text-emerald-100"></i> Source-Focused Physical Exam',
        'subtitle' => 'Do not stop at a generic “well appearing” impression',
        'heading_html' => '<i class="fas fa-search-plus"></i> The exam should actively look for hidden source clues',
        'content_html' => 'A good fever exam is deliberate rather than encyclopedic. Start with general appearance, perfusion, hydration, and mental status. Then actively search for pulmonary findings, meningismus, abdominal tenderness, flank pain, rash, cellulitis, septic joints, spinal tenderness, oral infection, catheter sites, and stigmata of endocarditis when the story fits.',
        'extra_html' => <<<'HTML'
<div class="grid-3 mt-6">
    <div class="card">
        <h3 style="font-weight: 700; margin-bottom: 0.75rem;">Look</h3>
        <ul class="space-y-2">
            <li>Rash, petechiae, jaundice, track marks, wounds</li>
            <li>Toxic appearance or delirium</li>
        </ul>
    </div>
    <div class="card">
        <h3 style="font-weight: 700; margin-bottom: 0.75rem;">Listen</h3>
        <ul class="space-y-2">
            <li>Focal lung findings, new murmurs, airway noise</li>
            <li>Patient narrative about pain and progression</li>
        </ul>
    </div>
    <div class="card">
        <h3 style="font-weight: 700; margin-bottom: 0.75rem;">Localize</h3>
        <ul class="space-y-2">
            <li>Abdomen, CVA tenderness, joints, spine, device sites</li>
            <li>Head, neck, oral cavity, and skin folds when relevant</li>
        </ul>
    </div>
</div>
HTML,
        'flashcards' => [
            [
                'tone' => 'info',
                'front_eyebrow' => 'Recall',
                'front_title' => 'Source-Focused Exam',
                'front_body' => 'Which exam areas beat another broad lab panel in fever?',
                'back_eyebrow' => 'Pearl',
                'back_title' => 'Remember',
                'back_body' => 'A careful skin, line, and back exam frequently outperforms another broad panel of labs.',
            ],
        ],
        'pearl' => 'A careful skin, line, and back exam frequently outperforms another broad panel of labs.',
    ],
    [
        'nav_title' => 'Targeted Workup',
        'title_html' => '<i class="fas fa-vials text-cyan-100"></i> Targeted Diagnostic Workup',
        'subtitle' => 'Order tests to answer questions, not because fever feels vague',
        'heading_html' => '<i class="fas fa-list-check"></i> Selective testing beats shotgun testing',
        'content_html' => 'Initial testing is guided by severity and suspected source. CBC, chemistries, urinalysis, pregnancy testing when relevant, imaging, and cultures all have roles, but the right question is what each test will change. Blood cultures matter when bacteremia, sepsis, endovascular infection, or severe host risk is plausible. They should be obtained before antibiotics when this can happen without a meaningful delay.',
        'extra_html' => <<<'HTML'
<div class="grid-2 mt-6">
    <div class="card">
        <h3 style="font-weight: 700; margin-bottom: 0.75rem;">Common Useful Tests</h3>
        <ul class="space-y-2">
            <li>CBC, renal profile, liver tests, and lactate when severe infection is possible</li>
            <li>Urinalysis and culture when urinary infection is plausible or the source is unclear</li>
            <li>Chest imaging when respiratory symptoms or hypoxia are present</li>
            <li>Source-specific imaging for abdomen, spine, joints, or soft tissue when indicated</li>
        </ul>
    </div>
    <div class="card">
        <h3 style="font-weight: 700; margin-bottom: 0.75rem;">Escalation Tests</h3>
        <ul class="space-y-2">
            <li>Lumbar puncture when meningitis or encephalitis is suspected</li>
            <li>Blood cultures for sepsis, endocarditis, severe device infection, or neutropenic fever</li>
            <li>Malaria testing in the right travel context</li>
            <li>Repeat reassessment when the diagnosis remains unclear</li>
        </ul>
    </div>
</div>
HTML,
        'flashcards' => [
            [
                'tone' => 'info',
                'front_eyebrow' => 'Culture rule',
                'front_title' => 'When should blood cultures be drawn relative to antibiotics?',
                'front_body' => 'Choose the balanced answer.',
                'back_eyebrow' => 'Answer',
                'back_title' => 'Before antibiotics when it does not cause meaningful delay',
                'back_body' => 'Cultures are important, but they should never create a dangerous delay in treating an unstable patient with likely serious infection.',
            ],
        ],
        'pearl' => 'Diagnostic precision matters, but not at the cost of delaying treatment in the crashing patient.',
    ],
    [
        'nav_title' => 'Serious Infection Red Flags',
        'title_html' => '<i class="fas fa-siren-on text-red-100"></i> Serious Infection Red Flags',
        'subtitle' => 'Recognize the patterns that force a faster pathway',
        'heading_html' => '<i class="fas fa-shield-virus"></i> Fever plus organ dysfunction changes the whole visit',
        'content_html' => 'The highest-risk febrile patients are those with altered mental status, hypotension, marked tachypnea, hypoxia, meningismus, petechiae, rapidly spreading soft-tissue findings, severe pain out of proportion, or concern for severe immunosuppression. qSOFA can support bedside escalation, but it should not be used as the sole gatekeeper for sepsis care.',
        'extra_html' => <<<'HTML'
<div class="grid-2 mt-6">
    <div class="card" style="border-left: 4px solid var(--danger);">
        <h3 style="font-weight: 700; margin-bottom: 0.75rem;">Act Now Features</h3>
        <ul class="space-y-2">
            <li>Hypotension or worsening perfusion</li>
            <li>Altered consciousness or meningismus</li>
            <li>Hypoxia, respiratory distress, or severe tachypnea</li>
            <li>Neutropenia, asplenia, or profound immunocompromise</li>
        </ul>
    </div>
    <div class="card" style="border-left: 4px solid var(--warning);">
        <h3 style="font-weight: 700; margin-bottom: 0.75rem;">Supportive Risk Tools</h3>
        <ul class="space-y-2">
            <li>qSOFA: low SBP, altered mentation, tachypnea</li>
            <li>Lactate and serial reassessment for occult hypoperfusion</li>
            <li>Organ dysfunction is more important than the temperature number alone</li>
        </ul>
    </div>
</div>
HTML,
        'micro_check' => [
            'tone' => 'danger',
            'eyebrow' => 'Escalation check',
            'title' => 'Quick First Action',
            'prompt' => 'A febrile patient is confused, tachycardic, and hypotensive with delayed capillary refill. What is the best immediate ED move?',
            'options' => [
                'A' => 'Wait for full source confirmation before treating',
                'B' => 'Begin resuscitation and early sepsis-directed treatment while evaluating the source',
                'C' => 'Give antipyretics first and reassess in 2 hours',
                'D' => 'Discharge if the temperature falls after acetaminophen',
            ],
            'answer' => 'B',
            'explanation' => 'This presentation is dangerous because perfusion and mental status are abnormal. Source identification is important, but it should happen in parallel with resuscitation and early treatment.',
            'success_message' => 'Correct. This is a resuscitation-first fever patient.',
            'failure_message' => 'The unstable febrile patient needs treatment and source evaluation in parallel, not serially.',
        ],
        'flashcards' => [
            [
                'tone' => 'warning',
                'front_eyebrow' => 'Recall',
                'front_title' => 'Serious Infection Red Flags',
                'front_body' => 'When has the febrile patient left the “simple fever” lane?',
                'back_eyebrow' => 'Pearl',
                'back_title' => 'Remember',
                'back_body' => 'The febrile patient with poor perfusion has already moved beyond “simple fever.”',
            ],
        ],
        'pearl' => 'The febrile patient with poor perfusion has already moved beyond “simple fever.”',
    ],
    [
        'nav_title' => 'Syndrome Clues',
        'title_html' => '<i class="fas fa-map-location-dot text-blue-100"></i> Common Source Patterns',
        'subtitle' => 'Respiratory, urinary, abdominal, CNS, skin, and endovascular thinking',
        'heading_html' => '<i class="fas fa-diagram-project"></i> Use syndromic clues to narrow the workup',
        'content_html' => 'Most adult fever evaluations become clearer once the clinician deliberately works through the major source families. Pulmonary infection, urinary infection, abdominal infection, CNS infection, skin and soft tissue infection, and endovascular infection each have characteristic history-exam-testing combinations that should shape the ED plan.',
        'extra_html' => <<<'HTML'
<div class="grid-3 mt-6">
    <div class="card">
        <h3 style="font-weight: 700; margin-bottom: 0.75rem;">Pulmonary / Urinary</h3>
        <ul class="space-y-2">
            <li>Cough, dyspnea, focal chest findings, hypoxia</li>
            <li>Dysuria, flank pain, catheter history, delirium in older adults</li>
        </ul>
    </div>
    <div class="card">
        <h3 style="font-weight: 700; margin-bottom: 0.75rem;">Abdominal / CNS</h3>
        <ul class="space-y-2">
            <li>RUQ pain, peritonism, diarrhea, hepatic or biliary clues</li>
            <li>Headache, neck stiffness, photophobia, seizures, focal deficits</li>
        </ul>
    </div>
    <div class="card">
        <h3 style="font-weight: 700; margin-bottom: 0.75rem;">Skin / Endovascular</h3>
        <ul class="space-y-2">
            <li>Cellulitis, abscess, necrotizing clues, septic joints</li>
            <li>Line infections, prosthetic valves, IV drug use, new murmurs</li>
        </ul>
    </div>
</div>
HTML,
        'flashcards' => [
            [
                'tone' => 'success',
                'front_eyebrow' => 'Recall',
                'front_title' => 'Syndrome Clues',
                'front_body' => 'Why is source-directed fever care better than pan-culture-and-hope?',
                'back_eyebrow' => 'Pearl',
                'back_title' => 'Remember',
                'back_body' => 'Source-directed fever care is faster, safer, and more antibiotic-smart than a generic “pan-culture and hope” approach.',
            ],
        ],
        'pearl' => 'Source-directed fever care is faster, safer, and more antibiotic-smart than a generic “pan-culture and hope” approach.',
    ],
    [
        'nav_title' => 'High-Risk Hosts',
        'title_html' => '<i class="fas fa-user-doctor text-purple-100"></i> High-Risk Hosts',
        'subtitle' => 'Neutropenia, immunocompromise, older adults, and asplenia',
        'heading_html' => '<i class="fas fa-user-shield"></i> The host can be the red flag',
        'content_html' => 'A modest fever in a high-risk host can represent a life-threatening infection. Neutropenic fever requires immediate attention. Older adults may present with confusion or functional decline rather than dramatic fever. Transplant recipients, patients on steroids or biologics, people with HIV, and asplenic patients all deserve a lower threshold for aggressive evaluation and early antimicrobial planning.',
        'extra_html' => <<<'HTML'
<div class="grid-2 mt-6">
    <div class="card" style="border-left: 4px solid var(--danger);">
        <h3 style="font-weight: 700; margin-bottom: 0.75rem;">Must-Not-Miss Hosts</h3>
        <ul class="space-y-2">
            <li>Recent chemotherapy or severe neutropenia</li>
            <li>Transplant or major immunosuppressive therapy</li>
            <li>Asplenia or sickle cell disease</li>
            <li>Frail older adults with delirium or collapse</li>
        </ul>
    </div>
    <div class="card" style="border-left: 4px solid var(--info);">
        <h3 style="font-weight: 700; margin-bottom: 0.75rem;">Operational Implications</h3>
        <ul class="space-y-2">
            <li>Lower threshold for cultures, admission, and broad empiric coverage</li>
            <li>Do not rely on “looks well” alone</li>
            <li>Reassess quickly if the source is unclear or vitals drift</li>
        </ul>
    </div>
</div>
HTML,
        'flashcards' => [
            [
                'tone' => 'danger',
                'front_eyebrow' => 'Neutropenic fever',
                'front_title' => 'When should empiric antibacterials begin?',
                'front_body' => 'Think triage-to-treatment timing.',
                'back_eyebrow' => 'Answer',
                'back_title' => 'Within 1 hour of triage when febrile neutropenia is identified',
                'back_body' => 'Febrile neutropenia is a high-risk infection syndrome. Early empiric therapy should not drift while waiting for the perfect source diagnosis.',
            ],
        ],
        'pearl' => 'In high-risk hosts, a normal-looking first impression is not enough to reassure you.',
    ],
    [
        'nav_title' => 'Travel and Mimics',
        'title_html' => '<i class="fas fa-globe-africa text-indigo-100"></i> Travel Fever And Noninfectious Mimics',
        'subtitle' => 'Do not miss malaria, drug fever, or hyperthermia syndromes',
        'heading_html' => '<i class="fas fa-compass"></i> Context prevents dangerous misses',
        'content_html' => 'Travel-associated fever requires itinerary, timing, outbreak awareness, exposure history, and a syndromic approach. At the same time, not every adult fever is infectious. Drug fever, pulmonary embolism, autoimmune disease, malignancy, transfusion reactions, and hyperthermia syndromes can all present with elevated temperature and systemic symptoms.',
        'extra_html' => <<<'HTML'
<div class="grid-2 mt-6">
    <div class="card">
        <h3 style="font-weight: 700; margin-bottom: 0.75rem;">Travel Questions</h3>
        <ul class="space-y-2">
            <li>Where did the patient travel, and when did symptoms start?</li>
            <li>Any mosquito, animal, freshwater, food, or crowd exposure?</li>
            <li>Could this be malaria, dengue, typhoid, or another travel-associated syndrome?</li>
        </ul>
    </div>
    <div class="card">
        <h3 style="font-weight: 700; margin-bottom: 0.75rem;">Noninfectious Mimics</h3>
        <ul class="space-y-2">
            <li>Drug fever with eosinophilia or rash</li>
            <li>Heat stroke or serotonin syndrome as hyperthermia, not set-point fever</li>
            <li>PE, autoimmune flare, or malignancy when the story does not fit infection</li>
        </ul>
    </div>
</div>
HTML,
        'micro_check' => [
            'tone' => 'warning',
            'eyebrow' => 'Temperature logic',
            'title' => 'Quick Hyperthermia Distinction',
            'prompt' => 'Which scenario is more consistent with hyperthermia than infectious fever?',
            'options' => [
                'A' => 'A patient with rigors, flank pain, and pyuria',
                'B' => 'A patient collapsed after heat exposure with hot dry skin and severe CNS dysfunction',
                'C' => 'A patient with cough, focal crackles, and fever',
                'D' => 'A patient with dysuria, urgency, and suprapubic pain',
            ],
            'answer' => 'B',
            'explanation' => 'Heat stroke is a hyperthermia syndrome with failed heat regulation, not a hypothalamic set-point fever. It needs rapid active cooling rather than an infectious workup alone.',
            'success_message' => 'Correct. This is a heat emergency, not a routine infectious fever pattern.',
            'failure_message' => 'Think of the collapse after heat exposure with severe neurologic dysfunction.',
        ],
        'flashcards' => [
            [
                'tone' => 'primary',
                'front_eyebrow' => 'Recall',
                'front_title' => 'Travel and Mimics',
                'front_body' => 'Which two history items most often rescue a misleading fever workup?',
                'back_eyebrow' => 'Pearl',
                'back_title' => 'Remember',
                'back_body' => 'The travel history and medication list are often the difference between a smart fever workup and a misleading one.',
            ],
        ],
        'pearl' => 'The travel history and medication list are often the difference between a smart fever workup and a misleading one.',
    ],
    [
        'nav_title' => 'Antibiotics and Disposition',
        'title_html' => '<i class="fas fa-pills text-green-100"></i> Antibiotic Decisions And Disposition',
        'subtitle' => 'Treat when indicated, de-escalate when possible, and discharge safely',
        'heading_html' => '<i class="fas fa-door-open"></i> Good fever care ends with a defended plan',
        'content_html' => 'Antibiotics should be source-directed, severity-aware, and host-aware. Severe bacterial infection, sepsis, meningitis, neutropenic fever, or a strong syndrome-based suspicion should lower the threshold for early therapy. Clear viral syndromes, well-appearing low-risk patients, or noninfectious causes should push the clinician away from reflex prescribing. Disposition depends on stability, source control, host risk, follow-up reliability, and return precautions.',
        'extra_html' => <<<'HTML'
<div class="grid-2 mt-6">
    <div class="card" style="border-left: 4px solid var(--success);">
        <h3 style="font-weight: 700; margin-bottom: 0.75rem;">Discharge Patterns</h3>
        <ul class="space-y-2">
            <li>Stable vitals and reassuring exam</li>
            <li>Clear low-risk syndrome or viral picture</li>
            <li>No severe host-risk features</li>
            <li>Reliable follow-up and explicit return precautions</li>
        </ul>
    </div>
    <div class="card" style="border-left: 4px solid var(--danger);">
        <h3 style="font-weight: 700; margin-bottom: 0.75rem;">Admit / Escalate Patterns</h3>
        <ul class="space-y-2">
            <li>Shock, organ dysfunction, or worsening trajectory</li>
            <li>Neutropenia, major immunocompromise, or unclear severe source</li>
            <li>Meningitis concern, endovascular infection, or failed outpatient treatment</li>
            <li>Poor follow-up, social risk, or need for parenteral therapy and reassessment</li>
        </ul>
    </div>
</div>
HTML,
        'flashcards' => [
            [
                'tone' => 'info',
                'front_eyebrow' => 'Recall',
                'front_title' => 'Antibiotics and Disposition',
                'front_body' => 'What must you be able to explain before discharging fever?',
                'back_eyebrow' => 'Pearl',
                'back_title' => 'Remember',
                'back_body' => 'Fever discharge is safe only when the clinician can explain why the patient is low risk and what should trigger immediate return.',
            ],
        ],
        'pearl' => 'Fever discharge is safe only when the clinician can explain why the patient is low risk and what should trigger immediate return.',
    ],
];

$quizData = [
    [
        'q' => 'A febrile patient is confused, hypotensive, and poorly perfused. What is the best immediate ED approach?',
        'opts' => [
            'A' => 'Wait for the full laboratory panel before intervening',
            'B' => 'Begin resuscitation and early serious-infection treatment while clarifying the source',
            'C' => 'Give acetaminophen and reassess later',
            'D' => 'Discharge if the temperature improves',
        ],
        'ans' => 'B',
        'exp' => 'The unstable febrile patient needs resuscitation and early treatment in parallel with the diagnostic workup, not after it.',
    ],
    [
        'q' => 'Which statement about blood cultures in serious adult fever is most accurate?',
        'opts' => [
            'A' => 'They should always be drawn after antibiotics',
            'B' => 'They matter only in endocarditis',
            'C' => 'They should be drawn before antibiotics when that does not cause meaningful delay',
            'D' => 'They replace the need for reassessment',
        ],
        'ans' => 'C',
        'exp' => 'Cultures are important in severe infection syndromes, but they should not create a dangerous delay in treating an unstable patient.',
    ],
    [
        'q' => 'What is the safest principle for febrile neutropenia after recent chemotherapy?',
        'opts' => [
            'A' => 'Observe for several hours before deciding on antibiotics',
            'B' => 'Treat it as a high-risk infection syndrome and start empiric antibacterials rapidly',
            'C' => 'Use only oral antipyretics unless cultures are positive',
            'D' => 'Discharge if the patient looks comfortable',
        ],
        'ans' => 'B',
        'exp' => 'Febrile neutropenia is a must-not-miss emergency. Empiric antibacterial therapy should begin rapidly rather than waiting for the source to declare itself.',
    ],
    [
        'q' => 'Which presentation is more consistent with hyperthermia than infectious fever?',
        'opts' => [
            'A' => 'Flank pain, pyuria, and rigors',
            'B' => 'Focal crackles and cough',
            'C' => 'Collapse after heat exposure with severe CNS dysfunction',
            'D' => 'Suprapubic pain and urinary urgency',
        ],
        'ans' => 'C',
        'exp' => 'Heat stroke is a hyperthermia syndrome that requires active cooling. It is not managed like a routine infectious fever.',
    ],
    [
        'q' => 'Which adult fever patient is the best candidate for ED discharge?',
        'opts' => [
            'A' => 'A stable patient with a likely viral syndrome, reassuring exam, and clear return precautions',
            'B' => 'A neutropenic patient with recent chemotherapy',
            'C' => 'A patient with hypotension and rising lactate',
            'D' => 'A patient with meningismus and headache',
        ],
        'ans' => 'A',
        'exp' => 'Discharge is safest when the patient is stable, low risk, and supported by a defended diagnosis, follow-up, and clear return precautions.',
    ],
];

$courseConfig = [
    'title' => 'Adult Fever Evaluation',
    'subtitle' => 'Structured ED Assessment, Source Clues, and Safe Disposition',
    'author' => 'AAliMD',
    'year' => '2026',
    'theme' => 'theme-adult-fever.css',
    'estimated_minutes' => 24,
    'hero' => [
        'icon' => 'fas fa-thermometer-half',
        'section_icon' => 'fas fa-user-doctor',
        'headline' => 'A practical emergency framework for the broad adult fever presentation',
        'body_html' => 'This course is designed to help clinicians evaluate adult fever without missing instability, serious infection, or high-risk host factors. It emphasizes first-5-minute priorities, source-focused history and exam, selective diagnostics, travel and mimic awareness, antimicrobial judgment, and safe ED disposition.',
        'stats' => [
            ['icon' => 'fas fa-book-open', 'title' => count($adultFeverSlides) . ' Learning Slides', 'text' => 'From first-look triage to safe discharge decisions'],
            ['icon' => 'fas fa-user-shield', 'title' => 'High-Risk Host Focus', 'text' => 'Neutropenia, older adults, immunocompromise, and travel fever'],
            ['icon' => 'fas fa-clipboard-check', 'title' => count($quizData) . ' Quiz Questions', 'text' => 'Rapid retention check before completion'],
        ],
        'callout_icon' => 'fas fa-syringe',
        'callout_title' => 'Core ED Theme',
        'callout_tone' => 'warning',
        'callout_body_html' => 'Fever care is not about treating a number. It is about spotting instability, identifying likely source, respecting host risk, and making a defended antibiotic and disposition decision.',
    ],
    'objectives' => [
        [
            'title' => 'Knowledge Goals',
            'icon' => 'fas fa-lightbulb',
            'tone' => 'warning',
            'items' => [
                'Recognize when adult fever represents severe infection, sepsis, or a special host emergency',
                'Use history, exposure review, and focused exam to narrow the likely source quickly',
                'Differentiate infectious fever from travel-related syndromes, drug fever, and hyperthermia mimics',
            ],
        ],
        [
            'title' => 'Clinical Skills',
            'icon' => 'fas fa-hand-holding-medical',
            'tone' => 'success',
            'items' => [
                'Prioritize the unstable febrile patient in the first 5 minutes',
                'Order targeted cultures, labs, imaging, and lumbar puncture only when they answer real clinical questions',
                'Choose safer antimicrobial and disposition plans using severity, source, and host-risk framing',
            ],
        ],
    ],
    'inline_style' => <<<'CSS'
.fever-interactive-block {
    display: grid;
    gap: 1rem;
}

.fever-choice-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(190px, 1fr));
    gap: 0.85rem;
}

.fever-choice-grid--wide {
    grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
}

.fever-choice {
    appearance: none;
    border: 1px solid rgba(224, 111, 28, 0.18);
    background: linear-gradient(145deg, rgba(255, 250, 242, 0.98), rgba(255, 240, 220, 0.94));
    border-radius: 22px;
    padding: 1rem 1.05rem;
    display: flex;
    gap: 0.9rem;
    align-items: flex-start;
    text-align: left;
    cursor: pointer;
    box-shadow: 0 14px 30px rgba(110, 62, 6, 0.08);
    transition: transform 0.2s ease, box-shadow 0.2s ease, border-color 0.2s ease, background 0.2s ease;
}

.fever-choice:hover,
.fever-choice:focus-visible {
    transform: translateY(-2px);
    border-color: rgba(219, 114, 23, 0.42);
    box-shadow: 0 18px 36px rgba(110, 62, 6, 0.14);
    outline: none;
}

.fever-choice.is-active {
    border-color: rgba(217, 119, 6, 0.45);
    background:
        linear-gradient(145deg, rgba(245, 158, 11, 0.14), rgba(220, 38, 38, 0.08)),
        linear-gradient(145deg, rgba(255, 250, 242, 0.98), rgba(255, 240, 220, 0.94));
}

.fever-choice-icon {
    width: 2.6rem;
    height: 2.6rem;
    flex-shrink: 0;
    border-radius: 16px;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    color: #fff;
    background: linear-gradient(135deg, #f59e0b, #dc2626);
    box-shadow: 0 12px 24px rgba(190, 77, 9, 0.24);
}

.fever-choice-body {
    display: grid;
    gap: 0.25rem;
}

.fever-choice-body strong {
    font-size: 1rem;
    color: #4c2303;
}

.fever-choice-body span {
    color: #784421;
    line-height: 1.45;
    font-size: 0.93rem;
}

.fever-detail-panel {
    border-radius: 26px;
    padding: 1.15rem 1.3rem;
    background: linear-gradient(160deg, rgba(84, 35, 4, 0.98), rgba(122, 44, 9, 0.96));
    color: #fff7eb;
    box-shadow: 0 22px 45px rgba(67, 28, 5, 0.24);
}

.fever-detail {
    display: none;
}

.fever-detail.is-visible {
    display: block;
}

.fever-detail h3 {
    display: flex;
    align-items: center;
    gap: 0.55rem;
    margin: 0 0 0.85rem;
    font-size: 1.05rem;
    font-weight: 700;
    color: #fff;
}

.fever-detail p,
.fever-detail li {
    color: rgba(255, 245, 230, 0.95);
}

body:is(html[data-theme="dark"], html.dark-mode, body.dark-mode, .dark-mode) .fever-choice {
    border-color: rgba(255, 176, 104, 0.18);
    background: linear-gradient(145deg, rgba(43, 24, 8, 0.98), rgba(64, 32, 11, 0.96));
    box-shadow: 0 18px 36px rgba(0, 0, 0, 0.26);
}

body:is(html[data-theme="dark"], html.dark-mode, body.dark-mode, .dark-mode) .fever-choice.is-active {
    background:
        linear-gradient(145deg, rgba(245, 158, 11, 0.18), rgba(220, 38, 38, 0.12)),
        linear-gradient(145deg, rgba(43, 24, 8, 0.98), rgba(64, 32, 11, 0.96));
    border-color: rgba(255, 176, 104, 0.34);
}

body:is(html[data-theme="dark"], html.dark-mode, body.dark-mode, .dark-mode) .fever-choice-body strong,
body:is(html[data-theme="dark"], html.dark-mode, body.dark-mode, .dark-mode) .fever-choice-body span {
    color: #fff1db;
}

body:is(html[data-theme="dark"], html.dark-mode, body.dark-mode, .dark-mode) .fever-detail-panel {
    background: linear-gradient(160deg, rgba(28, 15, 4, 0.98), rgba(59, 23, 7, 0.96));
}
CSS,
    'slides' => $adultFeverSlides,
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

    const initAdultFeverInteractions = () => {
        initChoiceBlock('[data-fever-triage-root]', 'data-fever-triage', 'data-fever-triage-detail');
        initChoiceBlock('[data-fever-escalation-root]', 'data-fever-escalation', 'data-fever-escalation-detail');
    };

    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', initAdultFeverInteractions, { once: true });
    } else {
        initAdultFeverInteractions();
    }
})();
JS,
    'summary' => [
        'core_points' => [
            'Adult fever is a sign that requires severity assessment, source thinking, and host-risk framing',
            'The unstable febrile patient needs treatment and diagnostic clarification in parallel',
            'Blood cultures and diagnostics should support care, not delay lifesaving therapy',
            'Disposition is safe only when the risk story, source story, and follow-up story all fit',
        ],
        'pearl_points' => [
            'Older and immunocompromised patients may look less dramatic while carrying more dangerous disease',
            'Neutropenic fever and meningitis concern should trigger a lower threshold for escalation',
            'Travel history and medication review are essential parts of fever care',
            'Not every elevated temperature is infectious fever; hyperthermia and drug reactions matter',
        ],
        'callout_html' => 'Use the five-question quiz to lock in instability recognition, targeted cultures, febrile neutropenia urgency, hyperthermia distinction, and safe discharge logic.',
    ],
    'quiz' => $quizData,
    'references' => [
        [
            'title' => 'Serious Infection And Sepsis',
            'icon' => 'fas fa-file-medical',
            'tone' => 'danger',
            'items' => [
                [
                    'text' => 'Surviving Sepsis Campaign: International Guidelines for Management of Sepsis and Septic Shock 2021',
                    'url' => 'https://www.sccm.org/Clinical-Resources/Guidelines/Guidelines/Surviving-Sepsis-Guidelines-2021',
                ],
            ],
        ],
        [
            'title' => 'High-Risk Hosts And Travel Fever',
            'icon' => 'fas fa-user-shield',
            'tone' => 'warning',
            'items' => [
                [
                    'text' => 'ASCO/IDSA Clinical Practice Guideline Update for Outpatient Management of Fever and Neutropenia in Adults Treated for Malignancy',
                    'url' => 'https://www.idsociety.org/practice-guideline/fever-and-neutropenia-in-adults-with-cancer/',
                ],
                [
                    'text' => 'CDC Yellow Book 2026: Post-Travel Evaluation of the Ill Traveler',
                    'url' => 'https://www.cdc.gov/yellow-book/hcp/post-travel-evaluation/post-travel-evaluation-of-the-ill-traveler.html',
                ],
            ],
        ],
        [
            'title' => 'Antibiotic Stewardship',
            'icon' => 'fas fa-pills',
            'tone' => 'success',
            'items' => [
                [
                    'text' => 'CDC Core Elements of Antibiotic Stewardship',
                    'url' => 'https://www.cdc.gov/antibiotic-use/hcp/core-elements/index.html',
                ],
            ],
        ],
    ],
    'completion_cards' => [
        [
            'icon' => 'fas fa-brain',
            'title' => 'Knowledge Acquired',
            'text' => 'You reinforced the major source families, high-risk hosts, and mimic syndromes in adult fever.',
        ],
        [
            'icon' => 'fas fa-user-md',
            'title' => 'Clinical Skills',
            'text' => 'You improved your first-5-minute triage, source-focused workup, and culture-to-antibiotic timing decisions.',
        ],
        [
            'icon' => 'fas fa-award',
            'title' => 'Operational Readiness',
            'text' => 'You now have a stronger ED framework for deciding who needs aggressive treatment, who needs more searching, and who can go home safely.',
        ],
    ],
    'completion_message' => 'You have successfully completed the Adult Fever Evaluation course.',
];

require_once __DIR__ . '/../../includes/course_shell_renderer.php';
