<?php
/** @note PHP 8.4+ runtime target (EduBasic modernization) */
$nauseaVomitingSlides = [
    [
        'nav_title' => 'First 5 Minutes',
        'title_html' => '<i class="fas fa-triangle-exclamation text-cyan-100"></i> Start With Risk, Not Symptom Relief Alone',
        'subtitle' => 'Nausea and vomiting can signal shock, obstruction, pregnancy complications, DKA, intracranial disease, or toxin exposure',
        'heading_html' => '<i class="fas fa-stopwatch"></i> The first ED job is sorting stable discomfort from unstable disease',
        'content_html' => 'The emergency approach to nausea and vomiting starts with ABCs, volume status, bedside glucose, pregnancy consideration when relevant, and whether the patient has red flags for a dangerous cause. Repeated emesis may be the first visible sign of bowel obstruction, sepsis, DKA, increased intracranial pressure, ACS, toxic ingestion, or severe pregnancy-related disease. Symptom relief matters, but only after the team has decided whether the patient is sick, obstructed, bleeding, pregnant, or metabolically unstable.',
        'extra_html' => <<<'HTML'
<div class="grid-3 mt-6">
    <div class="icon-card">
        <i class="fas fa-droplet"></i>
        <h3>Resuscitate First</h3>
        <p>Hypotension, tachycardia, dehydration, severe electrolyte loss, or altered mental status change the room immediately.</p>
    </div>
    <div class="icon-card">
        <i class="fas fa-person-pregnant"></i>
        <h3>Pregnancy Matters</h3>
        <p>Pregnancy testing belongs early in reproductive-age patients because management and dangerous diagnoses change fast.</p>
    </div>
    <div class="icon-card">
        <i class="fas fa-ban"></i>
        <h3>Do Not Miss</h3>
        <p>Bilious or feculent emesis, GI bleeding, severe abdominal pain, focal neurologic findings, chest pain, or toxic exposure should trigger escalation.</p>
    </div>
</div>
<div class="nvx-interactive-block mt-6" data-nvx-triage-root>
    <div class="nvx-choice-grid">
        <button type="button" class="nvx-choice is-active" data-nvx-triage="unstable">
            <span class="nvx-choice-icon"><i class="fas fa-bolt"></i></span>
            <span class="nvx-choice-body">
                <strong>Unstable</strong>
                <span>Shock, dehydration, acid-base crisis, altered state</span>
            </span>
        </button>
        <button type="button" class="nvx-choice" data-nvx-triage="pregnancy">
            <span class="nvx-choice-icon"><i class="fas fa-person-pregnant"></i></span>
            <span class="nvx-choice-body">
                <strong>Pregnancy Branch</strong>
                <span>Hyperemesis, ectopic, severe maternal disease</span>
            </span>
        </button>
        <button type="button" class="nvx-choice" data-nvx-triage="obstruction">
            <span class="nvx-choice-icon"><i class="fas fa-road-barrier"></i></span>
            <span class="nvx-choice-body">
                <strong>Obstruction / Bleed</strong>
                <span>Bilious, feculent, distended, bleeding, severe pain</span>
            </span>
        </button>
        <button type="button" class="nvx-choice" data-nvx-triage="central">
            <span class="nvx-choice-icon"><i class="fas fa-brain"></i></span>
            <span class="nvx-choice-body">
                <strong>Central / Toxic</strong>
                <span>Headache, focal deficits, toxin or metabolic clues</span>
            </span>
        </button>
    </div>
    <div class="nvx-detail-panel">
        <div data-nvx-triage-detail="unstable">
            <h4>Unstable vomiting patient</h4>
            <p>The old course taught this well: if the patient is dry, acidotic, obtunded, or actively crashing, the vomiting is just the visible edge of a bigger emergency.</p>
            <ul class="space-y-2 mt-4">
                <li><strong>First move:</strong> ABCs, IV access, glucose, fluids, electrolytes, aspiration awareness</li>
                <li><strong>Think of:</strong> DKA, sepsis, shock, toxic ingestion, severe electrolyte loss</li>
                <li><strong>Disposition:</strong> observe or admit until physiology is truly corrected</li>
            </ul>
        </div>
        <div data-nvx-triage-detail="pregnancy" hidden>
            <h4>Pregnancy branch</h4>
            <p>Pregnancy testing belongs early because it changes medications, imaging, differential, and the threshold for escalation. Hyperemesis is not the only dangerous pregnancy vomiting story.</p>
            <ul class="space-y-2 mt-4">
                <li><strong>First move:</strong> pregnancy test, hydration assessment, ketones/electrolytes when severe</li>
                <li><strong>Think of:</strong> hyperemesis gravidarum, ectopic complications, hepatic or hypertensive pregnancy disease</li>
                <li><strong>Disposition:</strong> admit or observe if dehydration, weight loss, ketonuria, or failed outpatient care are present</li>
            </ul>
        </div>
        <div data-nvx-triage-detail="obstruction" hidden>
            <h4>Obstruction or bleeding branch</h4>
            <p>Bilious or feculent emesis, GI bleeding, abdominal distension, or severe focal pain should stop the team from treating this as a generic nausea complaint.</p>
            <ul class="space-y-2 mt-4">
                <li><strong>First move:</strong> NPO, targeted imaging, surgical thinking, hemodynamic reassessment</li>
                <li><strong>Think of:</strong> SBO, gastric outlet disease, upper GI bleed, ischemia, perforation</li>
                <li><strong>Disposition:</strong> symptom relief never replaces source identification here</li>
            </ul>
        </div>
        <div data-nvx-triage-detail="central" hidden>
            <h4>Central, toxic, or metabolic branch</h4>
            <p>Vomiting with headache, focal deficits, confusion, ketotic breathing, chest pain, or toxic exposure is a diagnostic warning flare, not just a symptom-control problem.</p>
            <ul class="space-y-2 mt-4">
                <li><strong>First move:</strong> glucose, neuro exam, ECG, and cause-directed labs or imaging</li>
                <li><strong>Think of:</strong> increased ICP, DKA, ACS, toxic ingestion, uremia, severe migraine syndromes</li>
                <li><strong>Disposition:</strong> treat the pathway, not just the emesis</li>
            </ul>
        </div>
    </div>
</div>
HTML,
        'flashcards' => [
            [
                'tone' => 'warning',
                'front_eyebrow' => 'Early test',
                'front_title' => 'One lab you should not forget',
                'front_body' => 'In a vomiting patient with any reproductive potential, what bedside or lab test belongs early?',
                'back_eyebrow' => 'Answer',
                'back_title' => 'Pregnancy testing',
                'back_body' => 'Pregnancy changes the differential, medication choices, imaging decisions, and disposition risk immediately.',
            ],
        ],
        'pearl' => 'The nausea patient who is dry, pregnant, obstructed, acidotic, or neurologically abnormal is not a “simple antiemetic and discharge” case.',
    ],
    [
        'nav_title' => 'Pattern Recognition',
        'title_html' => '<i class="fas fa-compass text-blue-100"></i> Vomiting Pattern Often Points To The Cause',
        'subtitle' => 'Quality, associated symptoms, and timing usually narrow the first-line differential fast',
        'heading_html' => '<i class="fas fa-sitemap"></i> Bilious, bloody, morning, postprandial, cyclic, and neurologic patterns are not interchangeable',
        'content_html' => 'Vomiting character and associated symptoms help the ED team localize the problem. Bilious vomiting suggests obstruction distal to the ampulla. Coffee-ground or frankly bloody emesis raises concern for upper GI bleeding. Early satiety and postprandial fullness may fit gastroparesis or gastric outlet disease. Morning vomiting or vomiting with headache and focal deficits can signal increased intracranial pressure. Cyclic episodes with hot-shower relief suggest cannabinoid hyperemesis syndrome, while persistent early-pregnancy symptoms raise concern for hyperemesis gravidarum.',
        'extra_html' => <<<'HTML'
<div class="grid-2 mt-6">
    <div class="card">
        <h3 style="font-weight: 700; margin-bottom: 0.75rem;">Pattern Clues</h3>
        <ul class="space-y-2">
            <li>Bilious or feculent: bowel obstruction until proven otherwise</li>
            <li>Bloody or coffee-ground: upper GI bleeding pathway</li>
            <li>Postprandial fullness and retained food: delayed gastric emptying or outlet pathology</li>
            <li>Headache, vision change, focal deficits, or morning vomiting: think central causes</li>
        </ul>
    </div>
    <div class="card">
        <h3 style="font-weight: 700; margin-bottom: 0.75rem;">Context Clues</h3>
        <ul class="space-y-2">
            <li>Severe abdominal pain and distension: obstruction, ischemia, or surgical abdomen</li>
            <li>Polyuria, polydipsia, abdominal pain, or Kussmaul breathing: DKA pathway</li>
            <li>Daily cannabis use with recurrent hot bathing: CHS pattern</li>
            <li>First-trimester pregnancy with weight loss or ketonuria: hyperemesis concern</li>
        </ul>
    </div>
</div>
<div class="nvx-interactive-block mt-6" data-nvx-pattern-root>
    <div class="nvx-choice-grid">
        <button type="button" class="nvx-choice is-active" data-nvx-pattern="bilious">
            <span class="nvx-choice-icon"><i class="fas fa-road-barrier"></i></span>
            <span class="nvx-choice-body">
                <strong>Bilious / Feculent</strong>
                <span>Distal bowel or outlet problem</span>
            </span>
        </button>
        <button type="button" class="nvx-choice" data-nvx-pattern="bloody">
            <span class="nvx-choice-icon"><i class="fas fa-droplet"></i></span>
            <span class="nvx-choice-body">
                <strong>Bloody / Coffee-Ground</strong>
                <span>Upper GI bleeding pathway</span>
            </span>
        </button>
        <button type="button" class="nvx-choice" data-nvx-pattern="central">
            <span class="nvx-choice-icon"><i class="fas fa-brain"></i></span>
            <span class="nvx-choice-body">
                <strong>Morning / Neuro</strong>
                <span>ICP, migraine, central cause</span>
            </span>
        </button>
        <button type="button" class="nvx-choice" data-nvx-pattern="cyclic">
            <span class="nvx-choice-icon"><i class="fas fa-repeat"></i></span>
            <span class="nvx-choice-body">
                <strong>Cyclic / Recurrent</strong>
                <span>CHS, CVS, gastroparesis</span>
            </span>
        </button>
    </div>
    <div class="nvx-detail-panel">
        <div data-nvx-pattern-detail="bilious">
            <h4>Bilious or feculent emesis</h4>
            <p>This is the old quick-reference logic worth keeping: bile plus distension, obstipation, or retained gastric contents should immediately push obstruction higher than benign gastroenteritis.</p>
            <ul class="space-y-2 mt-4">
                <li><strong>Ask:</strong> prior surgery, hernia, flatus/stool, severe colicky pain</li>
                <li><strong>Do not miss:</strong> strangulation, ischemia, perforation</li>
                <li><strong>Best next move:</strong> NPO, fluids, decompression when indicated, adult CT pathway</li>
            </ul>
        </div>
        <div data-nvx-pattern-detail="bloody" hidden>
            <h4>Bloody or coffee-ground emesis</h4>
            <p>Now the pathway changes from antiemetics to bleeding severity, airway risk, hemodynamics, and upper GI source control.</p>
            <ul class="space-y-2 mt-4">
                <li><strong>Ask:</strong> melena, liver disease, anticoagulants, retching history</li>
                <li><strong>Do not miss:</strong> variceal bleed or brisk upper GI hemorrhage</li>
                <li><strong>Best next move:</strong> resuscitate, risk-stratify, and escalate GI/critical care workflow</li>
            </ul>
        </div>
        <div data-nvx-pattern-detail="central" hidden>
            <h4>Morning vomiting or neuro clues</h4>
            <p>Vomiting with headache, vision change, gait change, focal deficits, or persistent altered mentation should reframe the case away from the gut.</p>
            <ul class="space-y-2 mt-4">
                <li><strong>Ask:</strong> headache timing, focal symptoms, recent trauma, toxic/metabolic clues</li>
                <li><strong>Do not miss:</strong> increased ICP, posterior stroke, meningitis, toxic-metabolic crisis</li>
                <li><strong>Best next move:</strong> neuro exam, glucose, imaging or lumbar pathway when indicated</li>
            </ul>
        </div>
        <div data-nvx-pattern-detail="cyclic" hidden>
            <h4>Cyclic or recurrent vomiting</h4>
            <p>Repeated presentations are where pattern recognition saves time: hot showers point toward CHS, retained food suggests gastroparesis, and migraine-linked episodes fit cyclic vomiting syndrome.</p>
            <ul class="space-y-2 mt-4">
                <li><strong>Ask:</strong> cannabis use, diabetes, gastric surgery, migraine history, symptom-free intervals</li>
                <li><strong>Do not miss:</strong> assuming every recurrent vomiting case is “viral” or “functional” without a pattern</li>
                <li><strong>Best next move:</strong> sort the phenotype before reflex imaging or reflex discharge</li>
            </ul>
        </div>
    </div>
</div>
HTML,
        'micro_check' => [
            'tone' => 'danger',
            'eyebrow' => 'Pattern check',
            'title' => 'Quick Obstruction Signal',
            'prompt' => 'Which vomiting pattern should push bowel obstruction high on the ED differential?',
            'options' => [
                'A' => 'Brief nausea after motion',
                'B' => 'Bilious vomiting with abdominal distension and reduced stool or flatus',
                'C' => 'Mild nausea during an anxiety episode',
                'D' => 'Single episode after a bad smell',
            ],
            'answer' => 'B',
            'explanation' => 'Bilious vomiting plus distension and obstructive bowel symptoms is a classic high-risk obstruction pattern.',
            'success_message' => 'Correct. That is the obstructive pattern we should escalate quickly.',
            'failure_message' => 'Look for bilious vomiting plus distension and obstructive bowel symptoms.',
        ],
        'pearl' => 'When the emesis pattern is specific, it saves the workup from becoming random.',
    ],
    [
        'nav_title' => 'History and Exam',
        'title_html' => '<i class="fas fa-clipboard-list text-emerald-100"></i> Focused History And Exam',
        'subtitle' => 'Timing, abdominal findings, neurologic clues, medication exposure, and hydration status drive the next step',
        'heading_html' => '<i class="fas fa-stethoscope"></i> The key questions are the ones that change imaging, antiemetics, and disposition',
        'content_html' => 'A useful vomiting history asks when the symptoms started, whether the patient can keep liquids down, what the vomit looks like, whether there is abdominal pain, diarrhea, constipation, fever, headache, chest pain, cannabis use, pregnancy, or toxin exposure, and whether any high-risk comorbidity such as diabetes or renal disease is present. The exam should document hydration, orthostasis when safe, abdominal tenderness or distension, peritonitis, mental status, focal neurologic findings, and whether aspiration or airway risk is emerging.',
        'extra_html' => <<<'HTML'
<div class="grid-2 mt-6">
    <div class="card">
        <h3 style="font-weight: 700; margin-bottom: 0.75rem;">High-Yield Questions</h3>
        <ul class="space-y-2">
            <li>Can you keep fluids down or are you vomiting everything?</li>
            <li>Is there abdominal pain, distension, diarrhea, constipation, melena, or hematemesis?</li>
            <li>Any pregnancy possibility, diabetes, daily cannabis use, toxin exposure, or recent surgery?</li>
            <li>Any headache, focal deficits, chest pain, or syncope?</li>
        </ul>
    </div>
    <div class="card">
        <h3 style="font-weight: 700; margin-bottom: 0.75rem;">Exam Priorities</h3>
        <ul class="space-y-2">
            <li>Volume status, mucous membranes, capillary refill, and orthostatic stress</li>
            <li>Abdominal tenderness, peritonitis, distension, hernias, and bowel sounds</li>
            <li>Mental status and focused neurologic exam when central causes are possible</li>
            <li>Weight loss, ketotic breath, or signs of severe pregnancy-related dehydration</li>
        </ul>
    </div>
</div>
HTML,
        'flashcards' => [
            [
                'tone' => 'primary',
                'front_eyebrow' => 'Recall',
                'front_title' => 'History and Exam',
                'front_body' => 'Which high-risk questions must appear in every vomiting history?',
                'back_eyebrow' => 'Pearl',
                'back_title' => 'Remember',
                'back_body' => 'The vomiting history gets safer when we ask about pregnancy, cannabis, diabetes, surgery, and neurologic symptoms every time.',
            ],
        ],
        'pearl' => 'The vomiting history gets safer when we ask about pregnancy, cannabis, diabetes, surgery, and neurologic symptoms every time.',
    ],
    [
        'nav_title' => 'Workup',
        'title_html' => '<i class="fas fa-vials text-violet-100"></i> Order Tests To Answer Danger Questions',
        'subtitle' => 'Pregnancy, glucose, electrolytes, ECG, and imaging should be targeted rather than automatic',
        'heading_html' => '<i class="fas fa-magnifying-glass-chart"></i> The best workup clarifies instability, obstruction, and special pathways quickly',
        'content_html' => 'Most vomiting patients need selective rather than indiscriminate testing. Pregnancy testing, glucose, electrolytes, renal function, and ECG are common early tools because dehydration, hypokalemia, QT risk, and metabolic crises are frequent ED problems. Imaging becomes more urgent when the patient has distension, peritonitis, focal abdominal findings, severe pain, GI bleeding, or neurologic features. Suspected obstruction deserves timely abdominal imaging, often CT in adults, because history and exam alone are not enough to guide management reliably.',
        'extra_html' => <<<'HTML'
<div class="grid-2 mt-6">
    <div class="card">
        <h3 style="font-weight: 700; margin-bottom: 0.75rem;">Common Early Tests</h3>
        <ul class="space-y-2">
            <li>Pregnancy test and bedside glucose when appropriate</li>
            <li>Electrolytes, renal function, and acid-base assessment for severe or persistent vomiting</li>
            <li>ECG before or during QT-sensitive antiemetic use in higher-risk patients</li>
            <li>Targeted lipase, ketones, liver tests, troponin, or toxicology when the story fits</li>
        </ul>
    </div>
    <div class="card">
        <h3 style="font-weight: 700; margin-bottom: 0.75rem;">Imaging Triggers</h3>
        <ul class="space-y-2">
            <li>Distension, prior abdominal surgery, obstipation, or bilious emesis</li>
            <li>Severe focal abdominal tenderness or peritonitis</li>
            <li>Neurologic symptoms or signs of increased intracranial pressure</li>
            <li>Diagnostic uncertainty in a high-risk or deteriorating patient</li>
        </ul>
    </div>
</div>
HTML,
        'flashcards' => [
            [
                'tone' => 'info',
                'front_eyebrow' => 'Imaging pearl',
                'front_title' => 'Suspected SBO',
                'front_body' => 'What adult imaging pathway often becomes central when obstruction is suspected?',
                'back_eyebrow' => 'Answer',
                'back_title' => 'Timely CT-based evaluation',
                'back_body' => 'In adults with suspected bowel obstruction, imaging does the real sorting because bedside findings alone are not sufficiently reliable.',
            ],
        ],
        'pearl' => 'A vomiting patient does not need every test, but the wrong missing test can be expensive.',
    ],
    [
        'nav_title' => 'Stabilization',
        'title_html' => '<i class="fas fa-droplet text-sky-100"></i> Stabilize Volume, Electrolytes, And Aspiration Risk',
        'subtitle' => 'Rehydration and cause-directed support come before reflex discharge',
        'heading_html' => '<i class="fas fa-life-ring"></i> Symptom control works best when the physiology is being corrected too',
        'content_html' => 'Initial treatment is usually built around IV or oral rehydration depending on severity, electrolyte correction, aspiration precautions when needed, and cause-directed management. Patients with ongoing losses or poor oral tolerance may need IV fluids and observation. If obstruction or a surgical abdomen is suspected, NPO status, decompression strategy when indicated, and early surgical input matter more than repeating antiemetics. If DKA, sepsis, ACS, or intracranial disease is driving the vomiting, the vomiting improves only when the underlying emergency is treated.',
        'extra_html' => <<<'HTML'
<div class="grid-3 mt-6">
    <div class="card" style="border-top: 4px solid var(--info);">
        <h3 style="font-weight: 700; margin-bottom: 0.75rem;">Fluids</h3>
        <p style="margin: 0;">Use oral rehydration when feasible; move to IV fluids when oral intake fails or dehydration is clinically significant.</p>
    </div>
    <div class="card" style="border-top: 4px solid var(--warning);">
        <h3 style="font-weight: 700; margin-bottom: 0.75rem;">Electrolytes</h3>
        <p style="margin: 0;">Persistent vomiting commonly drives hypokalemia, hypochloremia, and metabolic alkalosis, but DKA and sepsis can reverse the acid-base picture.</p>
    </div>
    <div class="card" style="border-top: 4px solid var(--danger);">
        <h3 style="font-weight: 700; margin-bottom: 0.75rem;">Aspiration Risk</h3>
        <p style="margin: 0;">Ongoing emesis with reduced consciousness, severe distension, or poor airway reflexes changes monitoring and disposition immediately.</p>
    </div>
</div>
HTML,
        'flashcards' => [
            [
                'tone' => 'info',
                'front_eyebrow' => 'Recall',
                'front_title' => 'Stabilization',
                'front_body' => 'Has the patient passed the discharge test if they still cannot hold fluids?',
                'back_eyebrow' => 'Pearl',
                'back_title' => 'Remember',
                'back_body' => 'The patient who cannot hold down fluids has not passed the discharge test yet, even if the antiemetic briefly worked.',
            ],
        ],
        'pearl' => 'The patient who cannot hold down fluids has not passed the discharge test yet, even if the antiemetic briefly worked.',
    ],
    [
        'nav_title' => 'Antiemetic Strategy',
        'title_html' => '<i class="fas fa-pills text-amber-100"></i> Match The Antiemetic To The Likely Pathway',
        'subtitle' => 'Use class strengths and adverse-effect profiles instead of treating every vomiting patient the same',
        'heading_html' => '<i class="fas fa-syringe"></i> Antiemetics help most when they fit the physiology and the patient risk',
        'content_html' => 'Ondansetron remains a common ED choice because it is effective and usually well tolerated, but QT risk and electrolyte abnormalities should stay on the radar. Dopamine antagonists such as metoclopramide or prochlorperazine are useful in migraine-associated nausea, gastroparesis-related symptoms, and some refractory cases, but dystonia, akathisia, and sedation must be anticipated. Antihistamine and anticholinergic approaches fit vestibular and motion-related syndromes better than diffuse abdominal emergencies. In pregnancy-related nausea and vomiting, pyridoxine with or without doxylamine remains the classic first-line pharmacologic option.',
        'extra_html' => <<<'HTML'
<div class="grid-2 mt-6">
    <div class="card">
        <h3 style="font-weight: 700; margin-bottom: 0.75rem;">Useful Class Matching</h3>
        <ul class="space-y-2">
            <li>5-HT3 antagonist: broad ED use, post-op and general nausea patterns</li>
            <li>Dopamine antagonists: migraine, gastroparesis-like symptoms, refractory nausea</li>
            <li>Antihistamine / anticholinergic: vestibular or motion-triggered nausea</li>
            <li>Pyridoxine with or without doxylamine: classic pregnancy-first-line pathway</li>
        </ul>
    </div>
    <div class="card">
        <h3 style="font-weight: 700; margin-bottom: 0.75rem;">Safety Themes</h3>
        <ul class="space-y-2">
            <li>Check QT, electrolytes, and polypharmacy risk when using QT-active drugs</li>
            <li>Watch for dystonia, akathisia, and sedation with dopamine antagonists</li>
            <li>Do not mask a surgical abdomen with symptom relief alone</li>
            <li>Reassess oral tolerance, vitals, and cause before discharge</li>
        </ul>
    </div>
</div>
<div class="nvx-interactive-block mt-6" data-nvx-antiemetic-root>
    <div class="nvx-choice-grid">
        <button type="button" class="nvx-choice is-active" data-nvx-antiemetic="ondansetron">
            <span class="nvx-choice-icon"><i class="fas fa-wave-square"></i></span>
            <span class="nvx-choice-body">
                <strong>5-HT3</strong>
                <span>General ED workhorse</span>
            </span>
        </button>
        <button type="button" class="nvx-choice" data-nvx-antiemetic="dopamine">
            <span class="nvx-choice-icon"><i class="fas fa-brain"></i></span>
            <span class="nvx-choice-body">
                <strong>Dopamine Antagonist</strong>
                <span>Migraine, gastroparesis, refractory</span>
            </span>
        </button>
        <button type="button" class="nvx-choice" data-nvx-antiemetic="vestibular">
            <span class="nvx-choice-icon"><i class="fas fa-compass"></i></span>
            <span class="nvx-choice-body">
                <strong>Antihistamine / Anticholinergic</strong>
                <span>Vestibular or motion-driven</span>
            </span>
        </button>
        <button type="button" class="nvx-choice" data-nvx-antiemetic="pregnancy">
            <span class="nvx-choice-icon"><i class="fas fa-baby"></i></span>
            <span class="nvx-choice-body">
                <strong>Pregnancy First-Line</strong>
                <span>Pyridoxine pathway</span>
            </span>
        </button>
    </div>
    <div class="nvx-detail-panel">
        <div data-nvx-antiemetic-detail="ondansetron">
            <h4>5-HT3 antagonist pattern</h4>
            <p>Ondansetron is still the broad emergency-medicine workhorse, but the old mechanism-matching style was helpful because it reminded learners not to use it mindlessly.</p>
            <ul class="space-y-2 mt-4">
                <li><strong>Best fit:</strong> broad undifferentiated nausea, post-op patterns, general symptomatic ED use</li>
                <li><strong>Watch for:</strong> QT prolongation, electrolyte derangement, polypharmacy risk</li>
                <li><strong>Teaching point:</strong> it treats symptoms well but does not clear a dangerous diagnosis</li>
            </ul>
        </div>
        <div data-nvx-antiemetic-detail="dopamine" hidden>
            <h4>Dopamine-antagonist pattern</h4>
            <p>These agents fit migraine-associated nausea, suspected gastroparesis, and some refractory cases better than a generic one-size-fits-all approach.</p>
            <ul class="space-y-2 mt-4">
                <li><strong>Best fit:</strong> migraine, gastroparesis-like symptoms, refractory nausea</li>
                <li><strong>Watch for:</strong> dystonia, akathisia, sedation, and the need for side-effect planning</li>
                <li><strong>Teaching point:</strong> match the drug to the syndrome, not just the complaint</li>
            </ul>
        </div>
        <div data-nvx-antiemetic-detail="vestibular" hidden>
            <h4>Vestibular / motion pattern</h4>
            <p>Motion and vestibular nausea often respond better to antihistamine or anticholinergic strategies than to repeating broad abdominal antiemetics.</p>
            <ul class="space-y-2 mt-4">
                <li><strong>Best fit:</strong> motion sickness, vestibular syndromes, vertigo-associated nausea</li>
                <li><strong>Watch for:</strong> sedation and anticholinergic burden</li>
                <li><strong>Teaching point:</strong> if the ear is driving the nausea, choose accordingly</li>
            </ul>
        </div>
        <div data-nvx-antiemetic-detail="pregnancy" hidden>
            <h4>Pregnancy first-line pattern</h4>
            <p>The old course was right to anchor this explicitly: pregnancy-related nausea is its own medication pathway, not just general ED nausea with a pregnancy note tacked on.</p>
            <ul class="space-y-2 mt-4">
                <li><strong>Best fit:</strong> classic nausea and vomiting of pregnancy before escalation</li>
                <li><strong>Watch for:</strong> dehydration, weight loss, ketonuria, failed outpatient therapy</li>
                <li><strong>Teaching point:</strong> pyridoxine with or without doxylamine remains the classic first step</li>
            </ul>
        </div>
    </div>
</div>
HTML,
        'flashcards' => [
            [
                'tone' => 'primary',
                'front_eyebrow' => 'Pregnancy pathway',
                'front_title' => 'First-line pharmacologic option',
                'front_body' => 'What classic medication approach is used first for nausea and vomiting of pregnancy?',
                'back_eyebrow' => 'Answer',
                'back_title' => 'Pyridoxine with or without doxylamine',
                'back_body' => 'That remains the classic first pharmacologic step before escalating to additional antiemetic options in more severe disease.',
            ],
        ],
        'pearl' => 'Choosing an antiemetic is easier when we ask what pathway is causing the vomiting, not just what drug is popular.',
    ],
    [
        'nav_title' => 'CHS and Gastroparesis',
        'title_html' => '<i class="fas fa-cannabis text-lime-100"></i> Special Syndromes: CHS And Gastroparesis',
        'subtitle' => 'These high-return diagnoses are easy to miss when the team stays too generic',
        'heading_html' => '<i class="fas fa-layer-group"></i> Recurrent vomiting deserves pattern-based special thinking',
        'content_html' => 'Cannabinoid hyperemesis syndrome should be considered in recurrent vomiting with frequent cannabis use, abdominal discomfort, and repeated hot bathing or showering behavior. Long-term control depends on cannabis cessation; ED care is supportive and locally protocolized. Gastroparesis is a chronic delayed-emptying syndrome, often diabetic or postsurgical, and should be suspected in recurrent postprandial nausea and vomiting with retained food and early satiety after mechanical obstruction has been excluded.',
        'extra_html' => <<<'HTML'
<div class="grid-2 mt-6">
    <div class="card" style="border-left: 4px solid var(--success);">
        <h3 style="font-weight: 700; margin-bottom: 0.75rem;">CHS Clues</h3>
        <ul class="space-y-2">
            <li>Frequent cannabis exposure with recurrent episodic vomiting</li>
            <li>Compulsive hot showers or baths for symptom relief</li>
            <li>Return visits unless cannabis use stops</li>
            <li>Supportive ED care plus clear cessation counseling</li>
        </ul>
    </div>
    <div class="card" style="border-left: 4px solid var(--info);">
        <h3 style="font-weight: 700; margin-bottom: 0.75rem;">Gastroparesis Clues</h3>
        <ul class="space-y-2">
            <li>Postprandial fullness, early satiety, nausea, and retained food emesis</li>
            <li>Diabetes, prior gastric surgery, or chronic motility history</li>
            <li>Exclude mechanical obstruction first</li>
            <li>Metoclopramide remains the only FDA-approved drug in the ACG guideline context</li>
        </ul>
    </div>
</div>
HTML,
        'micro_check' => [
            'tone' => 'warning',
            'eyebrow' => 'Pattern check',
            'title' => 'Quick CHS Next Step',
            'prompt' => 'A patient has recurrent vomiting, daily cannabis use, and says hot showers temporarily help every episode. What is the most important long-term treatment theme?',
            'options' => [
                'A' => 'Unlimited ondansetron refills only',
                'B' => 'Cannabis cessation counseling with supportive acute care',
                'C' => 'Immediate bowel surgery',
                'D' => 'Ignore the cannabis history',
            ],
            'answer' => 'B',
            'explanation' => 'CHS may improve acutely with supportive care, but durable control depends on stopping cannabis exposure.',
            'success_message' => 'Correct. CHS keeps coming back unless the exposure stops.',
            'failure_message' => 'Think about the one intervention that changes recurrence risk, not just tonight’s symptom relief.',
        ],
        'pearl' => 'CHS and gastroparesis are both recurrent-vomiting diagnoses, but one is exposure-driven and the other requires proven delayed emptying without obstruction.',
    ],
    [
        'nav_title' => 'Pregnancy and Disposition',
        'title_html' => '<i class="fas fa-clipboard-check text-rose-100"></i> Pregnancy-Specific Care And Safe Disposition',
        'subtitle' => 'The final decision depends on hydration, cause, oral tolerance, and whether a dangerous pathway is truly off the table',
        'heading_html' => '<i class="fas fa-door-open"></i> Discharge only after the patient can safely leave the ED, not just after nausea briefly improves',
        'content_html' => 'Hyperemesis gravidarum deserves escalation when nausea and vomiting in pregnancy produce dehydration, weight loss, ketonuria, electrolyte derangement, or failed outpatient treatment. More broadly, vomiting patients should be observed or admitted when they cannot tolerate fluids, remain tachycardic, have severe electrolyte derangement, GI bleeding, obstructive findings, severe pregnancy-related disease, or unresolved diagnostic uncertainty. Safe discharge requires improved symptoms, reassessed vitals, oral tolerance, a believable low-risk diagnosis, and clear return precautions.',
        'extra_html' => <<<'HTML'
<div class="grid-2 mt-6">
    <div class="card" style="border-left: 4px solid var(--success);">
        <h3 style="font-weight: 700; margin-bottom: 0.75rem;">Safer Discharge Pattern</h3>
        <ul class="space-y-2">
            <li>Cause is low risk or appropriately addressed</li>
            <li>Hydration improved and oral intake tolerated</li>
            <li>No surgical, neurologic, metabolic, or pregnancy red flags remain</li>
            <li>Reliable follow-up and return precautions are documented</li>
        </ul>
    </div>
    <div class="card" style="border-left: 4px solid var(--danger);">
        <h3 style="font-weight: 700; margin-bottom: 0.75rem;">Admit / Escalate</h3>
        <ul class="space-y-2">
            <li>Persistent inability to tolerate fluids</li>
            <li>Obstruction, GI bleeding, DKA, sepsis, ACS, or neurologic concern</li>
            <li>Hyperemesis gravidarum with dehydration or metabolic complications</li>
            <li>High-risk comorbidity or unresolved diagnostic uncertainty</li>
        </ul>
    </div>
</div>
HTML,
        'flashcards' => [
            [
                'tone' => 'warning',
                'front_eyebrow' => 'Recall',
                'front_title' => 'Pregnancy and Disposition',
                'front_body' => 'What two domains must be rechecked before vomiting discharge?',
                'back_eyebrow' => 'Pearl',
                'back_title' => 'Remember',
                'back_body' => 'The vomiting patient passes the discharge test only when the team has rechecked both physiology and diagnosis.',
            ],
        ],
        'pearl' => 'The vomiting patient passes the discharge test only when the team has rechecked both physiology and diagnosis.',
    ],
];

$quizData = [
    [
        'q' => 'Which feature should push bowel obstruction high on the ED differential in a vomiting patient?',
        'opts' => [
            'A' => 'Bilious vomiting with abdominal distension and reduced stool or flatus',
            'B' => 'Mild nausea after motion',
            'C' => 'One episode after a foul smell',
            'D' => 'Transient nausea relieved by rest',
        ],
        'ans' => 'A',
        'exp' => 'Bilious vomiting with distension and obstructive bowel symptoms is a classic obstruction pattern that deserves escalation.',
    ],
    [
        'q' => 'In a vomiting patient with reproductive potential, which early test most directly changes differential and management?',
        'opts' => [
            'A' => 'Serum uric acid',
            'B' => 'Pregnancy test',
            'C' => 'D-dimer',
            'D' => 'Creatine kinase in every case',
        ],
        'ans' => 'B',
        'exp' => 'Pregnancy testing changes medication selection, imaging considerations, and the differential immediately.',
    ],
    [
        'q' => 'Which medication class effect best matches ondansetron?',
        'opts' => [
            'A' => '5-HT3 antagonism',
            'B' => 'H1 antagonism',
            'C' => 'NK1 antagonism only',
            'D' => 'Pure antacid therapy',
        ],
        'ans' => 'A',
        'exp' => 'Ondansetron is a serotonin 5-HT3 antagonist and remains a common ED antiemetic.',
    ],
    [
        'q' => 'What is the most important long-term management theme in cannabinoid hyperemesis syndrome?',
        'opts' => [
            'A' => 'Cannabis cessation plus supportive acute care',
            'B' => 'Repeat CT scans only',
            'C' => 'Ignoring the cannabis history',
            'D' => 'Assuming it is always infection',
        ],
        'ans' => 'A',
        'exp' => 'Supportive ED treatment may help the current episode, but long-term control depends on stopping cannabis exposure.',
    ],
    [
        'q' => 'What is the classic first-line pharmacologic option for nausea and vomiting of pregnancy?',
        'opts' => [
            'A' => 'High-dose opioids',
            'B' => 'Pyridoxine with or without doxylamine',
            'C' => 'Routine antibiotics',
            'D' => 'Immediate surgery',
        ],
        'ans' => 'B',
        'exp' => 'Pyridoxine with or without doxylamine remains the classic first-line pharmacologic approach for nausea and vomiting of pregnancy.',
    ],
];

$courseConfig = [
    'title' => 'Nausea & Vomiting',
    'subtitle' => 'Emergency Evaluation, Red Flags, Antiemetics, and Safe Disposition',
    'author' => 'AAliMD',
    'year' => '2026',
    'theme' => 'theme-nausea-vomiting.css',
    'estimated_minutes' => 22,
    'hero' => [
        'icon' => 'fas fa-hand-holding-medical',
        'section_icon' => 'fas fa-notes-medical',
        'headline' => 'A practical ED framework for one of the broadest symptom complaints in emergency medicine',
        'body_html' => 'This course focuses on nausea and vomiting in the emergency department: recognizing danger patterns, choosing targeted workup, correcting dehydration and electrolyte loss, matching antiemetics to the likely pathway, identifying CHS and gastroparesis, handling pregnancy-specific disease, and making safer disposition decisions.',
        'stats' => [
            ['icon' => 'fas fa-book-open', 'title' => count($nauseaVomitingSlides) . ' Learning Slides', 'text' => 'From first-5-minute red flags to discharge criteria'],
            ['icon' => 'fas fa-triangle-exclamation', 'title' => 'Red-Flag First', 'text' => 'Obstruction, pregnancy complications, DKA, bleeding, and central causes'],
            ['icon' => 'fas fa-clipboard-check', 'title' => count($quizData) . ' Quiz Questions', 'text' => 'Rapid retention check before completion'],
        ],
        'callout_icon' => 'fas fa-ban',
        'callout_title' => 'Core ED Theme',
        'callout_tone' => 'danger',
        'callout_body_html' => 'A vomiting patient is safe only after we answer four questions: is the patient unstable, is there a dangerous cause, can they tolerate fluids, and did our treatment improve the real problem rather than just the symptom.',
    ],
    'objectives' => [
        [
            'title' => 'Knowledge Goals',
            'icon' => 'fas fa-lightbulb',
            'tone' => 'warning',
            'items' => [
                'Use vomiting pattern recognition to narrow obstruction, bleeding, metabolic, neurologic, toxic, and pregnancy pathways quickly',
                'Recognize when CHS, gastroparesis, DKA, hyperemesis gravidarum, or intracranial disease should move high on the ED list',
                'Understand how antiemetic classes differ in use case and adverse-effect profile',
            ],
        ],
        [
            'title' => 'Clinical Skills',
            'icon' => 'fas fa-hand-holding-medical',
            'tone' => 'success',
            'items' => [
                'Perform a focused history and exam that identifies red flags, dehydration severity, and aspiration risk',
                'Choose pregnancy testing, metabolic workup, ECG, and imaging in a targeted way rather than reflexively',
                'Make safer observation, admission, and discharge decisions based on oral tolerance, physiology, and diagnostic confidence',
            ],
        ],
    ],
    'inline_style' => <<<'CSS'
.nvx-interactive-block {
    margin-top: 1.5rem;
    border: 1px solid rgba(249, 115, 22, 0.14);
    background:
        radial-gradient(circle at top left, rgba(251, 146, 60, 0.18), transparent 42%),
        linear-gradient(145deg, rgba(255, 251, 235, 0.95), rgba(255, 255, 255, 0.94));
    border-radius: 24px;
    padding: 1.2rem;
    box-shadow: 0 20px 40px rgba(124, 45, 18, 0.08);
}

.nvx-choice-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(180px, 1fr));
    gap: 0.85rem;
}

.nvx-choice {
    display: flex;
    align-items: flex-start;
    gap: 0.85rem;
    width: 100%;
    border: 1px solid rgba(249, 115, 22, 0.16);
    border-radius: 18px;
    padding: 0.95rem 1rem;
    background: rgba(255, 255, 255, 0.86);
    color: var(--text-main);
    text-align: left;
    transition: transform 0.18s ease, box-shadow 0.18s ease, border-color 0.18s ease, background 0.18s ease;
}

.nvx-choice:hover,
.nvx-choice:focus-visible {
    transform: translateY(-2px);
    border-color: rgba(234, 88, 12, 0.42);
    box-shadow: 0 12px 24px rgba(249, 115, 22, 0.16);
    outline: none;
}

.nvx-choice.is-active {
    background: linear-gradient(135deg, rgba(251, 146, 60, 0.18), rgba(251, 191, 36, 0.12));
    border-color: rgba(234, 88, 12, 0.48);
    box-shadow: 0 16px 30px rgba(249, 115, 22, 0.18);
}

.nvx-choice-icon {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    width: 2.5rem;
    height: 2.5rem;
    border-radius: 999px;
    background: linear-gradient(135deg, rgba(251, 146, 60, 0.18), rgba(251, 191, 36, 0.14));
    color: #c2410c;
    flex-shrink: 0;
}

.nvx-choice-body {
    display: flex;
    flex-direction: column;
    gap: 0.18rem;
}

.nvx-choice-body strong {
    font-size: 0.98rem;
    font-weight: 800;
}

.nvx-choice-body span {
    font-size: 0.83rem;
    color: var(--text-muted);
}

.nvx-detail-panel {
    margin-top: 1rem;
    border-radius: 20px;
    padding: 1rem 1.1rem;
    background: rgba(255, 255, 255, 0.82);
    border: 1px solid rgba(251, 146, 60, 0.16);
}

.nvx-detail-panel h4 {
    margin: 0 0 0.55rem;
    font-size: 1rem;
    font-weight: 800;
    color: #7c2d12;
}

.nvx-detail-panel p {
    margin: 0;
    color: var(--text-main);
}

.nvx-detail-panel ul {
    margin: 0.9rem 0 0;
    padding-left: 1.15rem;
}

.nvx-detail-panel li + li {
    margin-top: 0.38rem;
}

body:is(html[data-theme="dark"], html.dark-mode, body.dark-mode, .dark-mode) .nvx-interactive-block {
    border-color: rgba(251, 146, 60, 0.2);
    background:
        radial-gradient(circle at top left, rgba(251, 146, 60, 0.16), transparent 42%),
        linear-gradient(145deg, rgba(30, 41, 59, 0.96), rgba(15, 23, 42, 0.94));
    box-shadow: 0 22px 42px rgba(15, 23, 42, 0.36);
}

body:is(html[data-theme="dark"], html.dark-mode, body.dark-mode, .dark-mode) .nvx-choice {
    background: rgba(15, 23, 42, 0.78);
    border-color: rgba(251, 146, 60, 0.2);
}

body:is(html[data-theme="dark"], html.dark-mode, body.dark-mode, .dark-mode) .nvx-choice.is-active {
    background: linear-gradient(135deg, rgba(251, 146, 60, 0.28), rgba(217, 119, 6, 0.16));
    border-color: rgba(251, 191, 36, 0.38);
}

body:is(html[data-theme="dark"], html.dark-mode, body.dark-mode, .dark-mode) .nvx-choice-icon {
    color: #fdba74;
    background: linear-gradient(135deg, rgba(251, 146, 60, 0.22), rgba(251, 191, 36, 0.18));
}

body:is(html[data-theme="dark"], html.dark-mode, body.dark-mode, .dark-mode) .nvx-choice-body strong,
body:is(html[data-theme="dark"], html.dark-mode, body.dark-mode, .dark-mode) .nvx-detail-panel h4,
body:is(html[data-theme="dark"], html.dark-mode, body.dark-mode, .dark-mode) .nvx-detail-panel p,
body:is(html[data-theme="dark"], html.dark-mode, body.dark-mode, .dark-mode) .nvx-detail-panel li {
    color: #f8fafc;
}

body:is(html[data-theme="dark"], html.dark-mode, body.dark-mode, .dark-mode) .nvx-choice-body span {
    color: #cbd5e1;
}

body:is(html[data-theme="dark"], html.dark-mode, body.dark-mode, .dark-mode) .nvx-detail-panel {
    background: rgba(15, 23, 42, 0.74);
    border-color: rgba(251, 146, 60, 0.18);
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
        initChoiceBlock('[data-nvx-triage-root]', 'data-nvx-triage', 'data-nvx-triage-detail');
        initChoiceBlock('[data-nvx-pattern-root]', 'data-nvx-pattern', 'data-nvx-pattern-detail');
        initChoiceBlock('[data-nvx-antiemetic-root]', 'data-nvx-antiemetic', 'data-nvx-antiemetic-detail');
    });
})();
JS,
    'slides' => $nauseaVomitingSlides,
    'summary' => [
        'core_points' => [
            'Nausea and vomiting is a symptom cluster, not a diagnosis',
            'Pattern recognition helps separate obstruction, GI bleeding, pregnancy disease, CHS, gastroparesis, and central causes',
            'Early pregnancy testing, glucose, electrolytes, and selective imaging often change management fast',
            'Discharge is safe only after reassessment of oral tolerance, vitals, and the likely underlying cause',
        ],
        'pearl_points' => [
            'Bilious vomiting plus distension should trigger obstruction thinking',
            'Do not let symptom relief hide a surgical or metabolic emergency',
            'CHS keeps recurring unless cannabis exposure stops',
            'Pregnancy changes the whole decision tree early',
        ],
        'callout_html' => 'Use the quiz to lock in obstruction pattern recognition, pregnancy-first thinking, antiemetic class matching, CHS management, and hyperemesis-safe escalation.',
    ],
    'quiz' => $quizData,
    'references' => [
        [
            'title' => 'General And Motility Guidance',
            'icon' => 'fas fa-stomach',
            'tone' => 'primary',
            'items' => [
                [
                    'text' => 'ACG Clinical Guideline: Gastroparesis (2022)',
                    'url' => 'https://pubmed.ncbi.nlm.nih.gov/35926490/',
                ],
                [
                    'text' => 'ACR Appropriateness Criteria: Suspected Small-Bowel Obstruction',
                    'url' => 'https://pubmed.ncbi.nlm.nih.gov/32370974/',
                ],
            ],
        ],
        [
            'title' => 'Special Populations And Syndromes',
            'icon' => 'fas fa-layer-group',
            'tone' => 'warning',
            'items' => [
                [
                    'text' => 'ACOG Practice Bulletin No. 189: Nausea and Vomiting of Pregnancy',
                    'url' => 'https://pubmed.ncbi.nlm.nih.gov/29266076/',
                ],
                [
                    'text' => 'Managing Cannabinoid Hyperemesis Syndrome (Annals of Emergency Medicine, 2026)',
                    'url' => 'https://pubmed.ncbi.nlm.nih.gov/41632059/',
                ],
            ],
        ],
    ],
    'completion_cards' => [
        [
            'icon' => 'fas fa-book-medical',
            'title' => 'Knowledge Acquired',
            'text' => 'You reinforced the high-yield vomiting patterns, red flags, and special syndromes that change ED management.',
        ],
        [
            'icon' => 'fas fa-user-md',
            'title' => 'Clinical Skills',
            'text' => 'You improved your ability to match workup, rehydration, and antiemetics to the likely ED pathway instead of treating all vomiting the same way.',
        ],
        [
            'icon' => 'fas fa-award',
            'title' => 'Operational Readiness',
            'text' => 'You now have a stronger quick-reference framework for obstruction, pregnancy disease, CHS, gastroparesis, and safe discharge decisions.',
        ],
    ],
    'completion_message' => 'You have successfully completed the Nausea & Vomiting course.',
];

require_once __DIR__ . '/../../includes/course_shell_renderer.php';
