<?php
/** @note PHP 8.4+ runtime target (EduBasic modernization) */
/**
 * Acute Diarrhea in the ED — shell course
 * Evidence-aligned EM teaching (ACG / IDSA / WHO principles)
 * Last evidence review: 2026-07
 */
$diarrheaSlides = [
    [
        'nav_title' => 'First 5 Minutes',
        'title_html' => '<i class="fas fa-triangle-exclamation text-amber-100"></i> Is This Simple Gastroenteritis Or A Systemic Emergency?',
        'subtitle' => 'Diarrhea can be the primary problem or a clue to sepsis, ischemia, or toxic ingestion',
        'heading_html' => '<i class="fas fa-stopwatch"></i> The first ED job is sorting stable dehydration from life-threatening pathology',
        'content_html' => 'The emergency approach to diarrhea starts with ABCs, assessing volume status, and checking for red flags. While most cases are self-limiting viral or bacterial gastroenteritis, diarrhea can also be the presenting symptom of severe sepsis, mesenteric ischemia, toxic ingestions, or inflammatory bowel disease flares. The initial focus must be on identifying hemodynamic instability, severe electrolyte derangements, and surgical abdomens.',
        'extra_html' => <<<'HTML'
<div class="grid-3 mt-6">
    <div class="icon-card">
        <i class="fas fa-droplet"></i>
        <h3>Volume Status</h3>
        <p>Hypotension, tachycardia, poor capillary refill, and dry mucous membranes demand immediate fluid resuscitation.</p>
    </div>
    <div class="icon-card">
        <i class="fas fa-fire"></i>
        <h3>Systemic Toxicity</h3>
        <p>High fever, rigors, or altered mental status suggest invasive bacterial infection or sepsis requiring early antibiotics.</p>
    </div>
    <div class="icon-card">
        <i class="fas fa-ban"></i>
        <h3>Red Flags</h3>
        <p>Bloody stools, severe abdominal pain out of proportion to exam, or recent antibiotic use change the differential immediately.</p>
    </div>
</div>
HTML,
        'flashcards' => [
            [
                'tone' => 'warning',
                'front_eyebrow' => 'First move',
                'front_title' => 'What three things do you assess first?',
                'front_body' => 'Think stability, perfusion, and dangerous mimics.',
                'back_eyebrow' => 'Answer',
                'back_title' => 'ABCs, volume status, red flags',
                'back_body' => 'Most “gastroenteritis” is mild — but shock, severe pain, blood, or recent antibiotics force a different pathway.',
            ],
        ],
        'pearl' => 'Do not anchor on "viral gastroenteritis" if the patient has severe focal pain, is older with vascular risk factors, or presents with profound shock.',
    ],
    [
        'nav_title' => 'Triage Sorter',
        'title_html' => '<i class="fas fa-sitemap text-sky-100"></i> Sort The Presentation Before Ordering The Panel',
        'subtitle' => 'Stable watery illness, dysentery, antibiotic-associated diarrhea, and ischemia-risk are different jobs',
        'heading_html' => '<i class="fas fa-layer-group"></i> Pick the branch that matches the bedside picture',
        'content_html' => 'A useful ED habit is to place every diarrhea presentation into a working branch: uncomplicated watery diarrhea, dysentery (bloody/feverish invasive illness), antibiotic-associated C. difficile risk, or “pain out of proportion / vascular risk” ischemia pathway. The branch decides urgency of labs, imaging, isolation, and antibiotics.',
        'extra_html' => <<<'HTML'
<div class="bp-interactive-block mt-6" data-diarr-branch-root>
    <div class="bp-choice-grid bp-choice-grid--wide">
        <button type="button" class="bp-choice is-active" data-diarr-branch="watery">
            <span class="bp-choice-icon"><i class="fas fa-water"></i></span>
            <span class="bp-choice-body">
                <strong>Watery / Mild</strong>
                <span>Stable, no blood, no recent antibiotics.</span>
            </span>
        </button>
        <button type="button" class="bp-choice" data-diarr-branch="dysentery">
            <span class="bp-choice-icon"><i class="fas fa-droplet"></i></span>
            <span class="bp-choice-body">
                <strong>Dysentery</strong>
                <span>Blood, fever, tenesmus, toxicity.</span>
            </span>
        </button>
        <button type="button" class="bp-choice" data-diarr-branch="cdiff">
            <span class="bp-choice-icon"><i class="fas fa-bacteria"></i></span>
            <span class="bp-choice-body">
                <strong>Antibiotic-associated</strong>
                <span>Recent antibiotics or healthcare exposure.</span>
            </span>
        </button>
        <button type="button" class="bp-choice" data-diarr-branch="ischemia">
            <span class="bp-choice-icon"><i class="fas fa-heart-pulse"></i></span>
            <span class="bp-choice-body">
                <strong>Ischemia risk</strong>
                <span>Older, AF/vascular disease, pain ≫ exam.</span>
            </span>
        </button>
    </div>
    <div class="bp-detail-panel">
        <div class="bp-detail is-visible" data-diarr-branch-detail="watery">
            <h3><i class="fas fa-glass-water"></i> Uncomplicated watery diarrhea</h3>
            <p>Focus on ORS/IV fluids as needed, avoid unnecessary stool panels, and give clear return precautions. Empiric antibiotics are usually not needed.</p>
        </div>
        <div class="bp-detail" data-diarr-branch-detail="dysentery" hidden>
            <h3><i class="fas fa-vial-circle-check"></i> Dysentery pathway</h3>
            <p>Assess severity, consider stool testing, rehydrate aggressively, and treat invasive pathogens selectively. Avoid antimotility agents while the patient is toxic or bloody with fever.</p>
        </div>
        <div class="bp-detail" data-diarr-branch-detail="cdiff" hidden>
            <h3><i class="fas fa-hospital"></i> C. difficile pathway</h3>
            <p>Test for C. diff, isolate, stop unnecessary antibiotics, and avoid antimotility agents. Severe disease needs early resuscitation and specialist involvement.</p>
        </div>
        <div class="bp-detail" data-diarr-branch-detail="ischemia" hidden>
            <h3><i class="fas fa-triangle-exclamation"></i> Vascular emergency pathway</h3>
            <p>Do not wait for lactate. Resuscitate, involve surgery early, and obtain CTA abdomen/pelvis when mesenteric ischemia is plausible.</p>
        </div>
    </div>
</div>
HTML,
        'flashcards' => [
            [
                'tone' => 'primary',
                'front_eyebrow' => 'Branching',
                'front_title' => 'Why does the first branch matter?',
                'front_body' => 'What changes when you label watery vs dysentery vs C. diff vs ischemia?',
                'back_eyebrow' => 'Answer',
                'back_title' => 'Tests, isolation, antibiotics, and imaging',
                'back_body' => 'One complaint, four very different resource and safety pathways.',
            ],
        ],
        'pearl' => 'Name the branch early — it prevents both under-testing of dangerous disease and over-testing of mild gastroenteritis.',
    ],
    [
        'nav_title' => 'History and Clues',
        'title_html' => '<i class="fas fa-clipboard-list text-blue-100"></i> The History Narrows The Differential',
        'subtitle' => 'Duration, stool characteristics, and exposures guide the workup',
        'heading_html' => '<i class="fas fa-magnifying-glass"></i> Ask the questions that change management',
        'content_html' => 'A focused history should determine if the diarrhea is acute (<14 days) or chronic, watery or bloody, and whether there are associated symptoms like vomiting, fever, or severe pain. Crucial epidemiological clues include recent travel, antibiotic use, hospitalizations, immunocompromised status, and similar illness in contacts.',
        'extra_html' => <<<'HTML'
<div class="grid-2 mt-6">
    <div class="card">
        <h3 style="font-weight: 700; margin-bottom: 0.75rem;">Key Characteristics</h3>
        <ul class="space-y-2">
            <li><strong>Bloody stool:</strong> Think invasive bacteria (Salmonella, Shigella, STEC/O157:H7, Campylobacter), IBD, or ischemia.</li>
            <li><strong>Watery, voluminous:</strong> Often viral, enterotoxigenic bacteria, or Giardia.</li>
            <li><strong>Recent antibiotics:</strong> Clostridioides difficile until proven otherwise.</li>
        </ul>
    </div>
    <div class="card">
        <h3 style="font-weight: 700; margin-bottom: 0.75rem;">High-Risk Populations</h3>
        <ul class="space-y-2">
            <li><strong>Elderly:</strong> Higher risk for severe dehydration, ischemia, and C. diff.</li>
            <li><strong>Immunocompromised:</strong> Consider CMV, Cryptosporidium, Microsporidia.</li>
            <li><strong>Recent travel:</strong> Traveler's diarrhea pathways (often E. coli; sometimes parasites).</li>
        </ul>
    </div>
</div>
HTML,
        'flashcards' => [
            [
                'tone' => 'info',
                'front_eyebrow' => 'History',
                'front_title' => 'Which exposure is the C. diff clue?',
                'front_body' => 'Travel, street food, or recent antibiotics?',
                'back_eyebrow' => 'Answer',
                'back_title' => 'Recent antibiotics / healthcare exposure',
                'back_body' => 'Clindamycin, fluoroquinolones, and cephalosporins are classic triggers — but any antibiotic can matter.',
            ],
        ],
        'pearl' => 'Always ask about recent antibiotic use and hospitalizations; missing C. difficile can lead to fulminant colitis.',
    ],
    [
        'nav_title' => 'Red Flag: Ischemia',
        'title_html' => '<i class="fas fa-heart-pulse text-red-100"></i> Mesenteric Ischemia',
        'subtitle' => 'When diarrhea is a sign of dying gut',
        'heading_html' => '<i class="fas fa-skull-crossbones"></i> Pain out of proportion to exam',
        'content_html' => 'Mesenteric ischemia often presents early with rapid-onset, severe abdominal pain and forceful bowel evacuation (which can be diarrhea). It frequently occurs in older patients with atrial fibrillation or significant vascular disease. If you suspect it, do not wait for the lactate to rise — order a CTA abdomen/pelvis and involve surgery early.',
        'extra_html' => <<<'HTML'
<div class="highlight-box danger mt-6">
    <h4 style="font-weight: 700; margin-bottom: 0.5rem;">
        <i class="fas fa-exclamation-triangle"></i> The Classic Trap
    </h4>
    <p style="margin: 0;">Diagnosing "gastroenteritis" in a 75-year-old with atrial fibrillation, severe abdominal pain, and an unimpressive physical exam. A normal lactate does not rule out early mesenteric ischemia.</p>
</div>
HTML,
        'flashcards' => [
            [
                'tone' => 'danger',
                'front_eyebrow' => 'Ischemia',
                'front_title' => 'Does a normal lactate exclude mesenteric ischemia?',
                'front_body' => 'Yes or no?',
                'back_eyebrow' => 'Answer',
                'back_title' => 'No',
                'back_body' => 'Lactate rises late. Clinical pattern + CTA wins over a single lab value.',
            ],
        ],
        'pearl' => 'In an older adult with severe pain and diarrhea, think vascular before viral.',
    ],
    [
        'nav_title' => 'C. difficile',
        'title_html' => '<i class="fas fa-bacteria text-orange-100"></i> Clostridioides difficile In The ED',
        'subtitle' => 'Healthcare-associated diarrhea that can become fulminant',
        'heading_html' => '<i class="fas fa-shield-virus"></i> Test, isolate, stop the trigger, treat severity',
        'content_html' => 'Suspect C. difficile after recent antibiotics, hospitalization, or in older/frail patients with frequent watery stools. Order stool C. diff testing when suspicion is meaningful. Stop unnecessary antibiotics when possible. Avoid antimotility agents. Severity assessment (hypotension, shock, ileus, megacolon, marked leukocytosis) drives disposition and therapy intensity. IDSA guidance commonly uses oral vancomycin or fidaxomicin as preferred agents for many adult CDI episodes — confirm local antibiogram and current policy.',
        'extra_html' => <<<'HTML'
<div class="grid-2 mt-6">
    <div class="card" style="border-left: 4px solid var(--warning);">
        <h3 style="font-weight: 700; margin-bottom: 0.75rem;">ED actions</h3>
        <ul class="space-y-2">
            <li>Contact precautions / isolation early</li>
            <li>Stool C. diff assay when indicated</li>
            <li>Stop unnecessary antibiotics &amp; PPIs when feasible</li>
            <li>Resuscitate and image if surgical abdomen suspected</li>
        </ul>
    </div>
    <div class="card" style="border-left: 4px solid var(--danger);">
        <h3 style="font-weight: 700; margin-bottom: 0.75rem;">Danger signs</h3>
        <ul class="space-y-2">
            <li>Shock, ileus, toxic megacolon</li>
            <li>Peritonitis or marked abdominal distension</li>
            <li>Severe AKI / multi-organ failure</li>
            <li>Need for urgent surgical consultation</li>
        </ul>
    </div>
</div>
HTML,
        'flashcards' => [
            [
                'tone' => 'warning',
                'front_eyebrow' => 'C. diff',
                'front_title' => 'Should you give loperamide for suspected CDI?',
                'front_body' => 'Usually yes or usually no?',
                'back_eyebrow' => 'Answer',
                'back_title' => 'Usually no',
                'back_body' => 'Antimotility agents can worsen toxin-mediated colitis and are avoided when C. diff is likely.',
            ],
        ],
        'pearl' => 'Isolation is a treatment decision too — protect the next patient while you treat this one.',
    ],
    [
        'nav_title' => 'STEC / HUS Risk',
        'title_html' => '<i class="fas fa-biohazard text-rose-100"></i> Bloody Diarrhea Without Fever Is Not Always “Simple”',
        'subtitle' => 'Shiga toxin–producing E. coli and hemolytic uremic syndrome risk',
        'heading_html' => '<i class="fas fa-ban"></i> Antibiotics can worsen some bloody-diarrhea syndromes',
        'content_html' => 'When afebrile bloody diarrhea suggests Shiga toxin–producing E. coli (STEC / O157:H7), avoid routine empiric antibiotics because they may increase the risk of hemolytic uremic syndrome (HUS). Supportive care, careful volume management, and public-health awareness matter. Always reassess for evolving renal injury, hemolysis, and thrombocytopenia.',
        'extra_html' => <<<'HTML'
<div class="highlight-box warning mt-6">
    <h4 style="font-weight: 700; margin-bottom: 0.5rem;"><i class="fas fa-lightbulb"></i> Practice rule</h4>
    <p style="margin:0;">Bloody diarrhea + little/no fever + epidemiologic clues → think STEC and pause before “just start cipro.”</p>
</div>
HTML,
        'flashcards' => [
            [
                'tone' => 'danger',
                'front_eyebrow' => 'STEC',
                'front_title' => 'Why avoid empiric antibiotics in suspected O157?',
                'front_body' => 'Resistance only, or a clinical complication?',
                'back_eyebrow' => 'Answer',
                'back_title' => 'Increased HUS risk',
                'back_body' => 'Antibiotic treatment of STEC has been associated with higher HUS risk; supportive care is preferred unless another clear indication exists.',
            ],
        ],
        'pearl' => 'Not all bloody diarrhea is “invasive bacteria that needs antibiotics today.”',
    ],
    [
        'nav_title' => 'Diagnostic Workup',
        'title_html' => '<i class="fas fa-vials text-violet-100"></i> Targeted Testing',
        'subtitle' => 'Not every patient needs stool studies or blood work',
        'heading_html' => '<i class="fas fa-flask"></i> Test when it changes management',
        'content_html' => 'Routine lab testing is unnecessary for mild, watery diarrhea in young, healthy patients. However, if the patient has severe dehydration, red flags, or comorbidities, a targeted workup is required. Check electrolytes and renal function to assess dehydration severity. Stool studies (multiplex PCR, culture, C. diff toxin/PCR) are indicated for dysentery, severe illness, prolonged duration, or high-risk hosts.',
        'extra_html' => <<<'HTML'
<div class="grid-2 mt-6">
    <div class="card">
        <h3 style="font-weight: 700; margin-bottom: 0.75rem;">When to order blood work</h3>
        <ul class="space-y-2">
            <li>Severe dehydration or shock</li>
            <li>Extremes of age</li>
            <li>Significant comorbidities (e.g., renal failure, heart failure)</li>
            <li>Systemic toxicity or suspected sepsis</li>
        </ul>
    </div>
    <div class="card">
        <h3 style="font-weight: 700; margin-bottom: 0.75rem;">When to order stool studies</h3>
        <ul class="space-y-2">
            <li>Bloody diarrhea (dysentery)</li>
            <li>Fever &gt; 38.5°C (101.3°F)</li>
            <li>Recent antibiotic use or hospitalization (C. diff testing)</li>
            <li>Immunocompromised host or symptoms &gt; 7 days</li>
        </ul>
    </div>
</div>
HTML,
        'flashcards' => [
            [
                'tone' => 'info',
                'front_eyebrow' => 'Stewardship',
                'front_title' => 'Do mild self-limited cases need multiplex PCR?',
                'front_body' => 'Usually yes or usually no?',
                'back_eyebrow' => 'Answer',
                'back_title' => 'Usually no',
                'back_body' => 'Test when results change isolation, antibiotics, imaging, or disposition — not for every watery illness.',
            ],
        ],
        'pearl' => 'Stool multiplex PCR panels are fast and sensitive, but do not blindly treat every positive result — many are self-limiting.',
    ],
    [
        'nav_title' => 'Fluids &amp; Meds',
        'title_html' => '<i class="fas fa-glass-water text-cyan-100"></i> Resuscitation and Symptom Control',
        'subtitle' => 'Fluid replacement is the cornerstone of therapy',
        'heading_html' => '<i class="fas fa-pump-medical"></i> Correct the deficit and stop unsafe shortcuts',
        'content_html' => 'Rehydration is the most important intervention. Oral rehydration solutions (ORS) are preferred for mild to moderate dehydration. IV crystalloids (Lactated Ringer\'s or Normal Saline) are required for severe dehydration, shock, or inability to tolerate PO. Antimotility agents (e.g., loperamide) can provide symptom relief in selected non-toxic watery diarrhea but should generally be avoided in dysentery, suspected C. difficile, or when a surgical/ischemic process remains possible.',
        'extra_html' => <<<'HTML'
<div class="grid-2 mt-6">
    <div class="card" style="border-top: 4px solid var(--info);">
        <h3 style="font-weight: 700; margin-bottom: 0.75rem;">Antibiotics: Yes or No?</h3>
        <p style="margin: 0;">Routine empiric antibiotics are NOT recommended for uncomplicated acute watery diarrhea. Consider them for selected severe traveler's diarrhea, selected invasive bacterial illness, or proven treatable pathogens (e.g., Shigella, Giardia, C. diff) per guidelines and local resistance patterns.</p>
    </div>
    <div class="card" style="border-top: 4px solid var(--danger);">
        <h3 style="font-weight: 700; margin-bottom: 0.75rem;">C. difficile Treatment Cue</h3>
        <p style="margin: 0;">Stop offending antibiotics if possible. Preferred agents commonly include oral vancomycin or fidaxomicin for many adult CDI episodes — follow current IDSA/local policy. Do NOT use antimotility agents.</p>
    </div>
</div>
HTML,
        'flashcards' => [
            [
                'tone' => 'success',
                'front_eyebrow' => 'Fluids',
                'front_title' => 'Best first rehydration for mild–moderate dehydration?',
                'front_body' => 'IV always, or ORS when possible?',
                'back_eyebrow' => 'Answer',
                'back_title' => 'ORS when the gut can keep up',
                'back_body' => 'WHO-style oral rehydration is first-line when the patient can drink; IV for severe dehydration, shock, or failed PO.',
            ],
        ],
        'pearl' => 'In suspected STEC (often bloody diarrhea with little fever), antibiotics may increase HUS risk — treat the syndrome, not the reflex.',
    ],
    [
        'nav_title' => 'Electrolytes',
        'title_html' => '<i class="fas fa-bolt text-yellow-100"></i> Potassium, Sodium, And Kidney Injury',
        'subtitle' => 'Diarrhea is a volume problem that becomes a chemistry problem',
        'heading_html' => '<i class="fas fa-flask-vial"></i> Reassess after the first fluids',
        'content_html' => 'Severe diarrhea can cause hypokalemia, metabolic acidosis, hyponatremia or hypernatremia, and prerenal AKI. Check electrolytes and creatinine when illness is severe, prolonged, or the patient is elderly/comorbid. Replete potassium carefully once urine output and renal function allow, and never ignore concurrent metabolic derangements that will worsen with further GI losses.',
        'extra_html' => <<<'HTML'
<div class="grid-3 mt-6">
    <div class="icon-card"><i class="fas fa-battery-quarter"></i><h3>Hypokalemia</h3><p>Weakness, arrhythmias, ileus risk — replete with monitoring.</p></div>
    <div class="icon-card"><i class="fas fa-scale-balanced"></i><h3>Na disorders</h3><p>Correct free-water and sodium carefully; avoid over-rapid swings.</p></div>
    <div class="icon-card"><i class="fas fa-kidneys"></i><h3>AKI</h3><p>Volume first; avoid nephrotoxins; reassess after resuscitation.</p></div>
</div>
HTML,
        'flashcards' => [
            [
                'tone' => 'warning',
                'front_eyebrow' => 'Labs',
                'front_title' => 'Who needs labs?',
                'front_body' => 'Every mild case, or selected higher-risk patients?',
                'back_eyebrow' => 'Answer',
                'back_title' => 'Selected higher-risk patients',
                'back_body' => 'Severe losses, extremes of age, comorbidities, systemic toxicity, or disposition uncertainty.',
            ],
        ],
        'pearl' => 'After the first liter, reassess — fluids fix volume, but chemistry may still be unsafe for discharge.',
    ],
    [
        'nav_title' => 'Disposition',
        'title_html' => '<i class="fas fa-door-open text-emerald-100"></i> Safe Discharge vs Admission',
        'subtitle' => 'Ensuring the patient can cope at home',
        'heading_html' => '<i class="fas fa-clipboard-check"></i> Can they keep up with their losses?',
        'content_html' => 'Patients can be safely discharged if they are hemodynamically stable, have no red flags, and can tolerate oral fluids well enough to maintain hydration. Admission is necessary for intractable vomiting, severe dehydration or AKI not responsive to ED fluids, systemic toxicity, suspected surgical abdomen/ischemia, severe C. diff, or vulnerable patients lacking home support.',
        'extra_html' => <<<'HTML'
<div class="highlight-box success mt-6">
    <h4 style="font-weight: 700; margin-bottom: 0.5rem;">
        <i class="fas fa-home"></i> Discharge Instructions
    </h4>
    <ul class="space-y-1">
        <li>Push oral rehydration solutions (not just water or sugary sports drinks alone).</li>
        <li>Advance diet as tolerated; strict BRAT is optional, not mandatory.</li>
        <li>Return for: inability to keep fluids down, high fever, bloody stools, severe abdominal pain, dizziness/syncope, or decreased urine output.</li>
        <li>Strict hand hygiene to prevent household spread.</li>
    </ul>
</div>
HTML,
        'flashcards' => [
            [
                'tone' => 'success',
                'front_eyebrow' => 'Disposition',
                'front_title' => 'Best discharge vital sign habit in the elderly?',
                'front_body' => 'What simple bedside check reduces bounce-backs?',
                'back_eyebrow' => 'Answer',
                'back_title' => 'Orthostatic / standing BP check',
                'back_body' => 'Standing BP and gait after fluids often reveal residual volume depletion.',
            ],
        ],
        'pearl' => 'Always check a standing blood pressure if you are considering discharging an elderly patient with diarrhea.',
    ],
    [
        'nav_title' => 'Public Health',
        'title_html' => '<i class="fas fa-people-group text-indigo-100"></i> Isolation, Outbreaks, And Work Restrictions',
        'subtitle' => 'Your patient may be the index case for a household or facility',
        'heading_html' => '<i class="fas fa-hands-bubbles"></i> Infection control is part of emergency care',
        'content_html' => 'Advise hand hygiene with soap and water (alcohol gels are less reliable against C. difficile spores). Food handlers, healthcare workers, and daycare contacts may need work exclusion until symptoms resolve per local public-health rules. Reportable pathogens and outbreak clusters should trigger early infection-control involvement.',
        'extra_html' => <<<'HTML'
<div class="card mt-6" style="border-left: 4px solid var(--primary);">
    <p style="margin:0;"><strong>ED pearl:</strong> Isolation decisions can start before the PCR result when clinical risk is high — protect the department while the test is pending.</p>
</div>
HTML,
        'pearl' => 'Soap and water beats gel alone when C. diff is on the table.',
    ],
];

$quizData = [
    [
        'q' => 'A 78-year-old man with atrial fibrillation presents with sudden severe diffuse abdominal pain and two episodes of loose stool. His abdomen is soft and non-tender. What is the most critical next step?',
        'opts' => [
            'A' => 'Discharge with loperamide for gastroenteritis',
            'B' => 'Order a CTA of the abdomen and pelvis',
            'C' => 'Wait for serum lactate results before imaging',
            'D' => 'Administer a fleet enema',
        ],
        'ans' => 'B',
        'exp' => 'Pain out of proportion in an elderly patient with A-fib is classic for mesenteric ischemia. CTA should not be delayed waiting for lactate.',
    ],
    [
        'q' => 'Which patient with acute diarrhea should generally NOT receive empiric antimotility agents like loperamide?',
        'opts' => [
            'A' => 'A 25-year-old with watery diarrhea and no fever',
            'B' => 'A 40-year-old with traveler\'s diarrhea without blood',
            'C' => 'A 60-year-old with bloody diarrhea and fever of 39°C',
            'D' => 'A 30-year-old with diarrhea after street food, no fever',
        ],
        'ans' => 'C',
        'exp' => 'Avoid antimotility agents in dysentery (bloody diarrhea with fever) or suspected C. difficile because of complication risk.',
    ],
    [
        'q' => 'A 65-year-old woman has frequent watery diarrhea for 4 days after finishing clindamycin for a dental infection. What is the most appropriate initial diagnostic test?',
        'opts' => [
            'A' => 'CT abdomen with IV contrast',
            'B' => 'Stool test for Clostridioides difficile toxin/PCR',
            'C' => 'Colonoscopy in the ED',
            'D' => 'Blood cultures only',
        ],
        'ans' => 'B',
        'exp' => 'Recent high-risk antibiotics make C. difficile testing the highest-yield next step.',
    ],
    [
        'q' => 'Why should antibiotics generally be avoided when afebrile bloody diarrhea suggests Shiga toxin–producing E. coli (e.g., O157:H7)?',
        'opts' => [
            'A' => 'They cause resistance within hours',
            'B' => 'They may increase the risk of hemolytic uremic syndrome (HUS)',
            'C' => 'They always worsen stool volume',
            'D' => 'They interact with oral rehydration solutions',
        ],
        'ans' => 'B',
        'exp' => 'Antibiotic use in STEC infections has been associated with increased HUS risk; supportive care is preferred.',
    ],
    [
        'q' => 'Best initial rehydration strategy for mild–moderate dehydration from watery diarrhea in a patient who can drink?',
        'opts' => [
            'A' => 'Immediate central line and vasopressors',
            'B' => 'Oral rehydration solution (ORS)',
            'C' => 'Only plain water without electrolytes',
            'D' => 'Routine blood transfusion',
        ],
        'ans' => 'B',
        'exp' => 'ORS is first-line for mild–moderate dehydration when oral intake is possible; IV fluids are for severe dehydration/shock or failed PO.',
    ],
    [
        'q' => 'Which statement about C. difficile care in the ED is most accurate?',
        'opts' => [
            'A' => 'Antimotility agents are first-line therapy',
            'B' => 'Isolation can wait until PCR is positive in high-risk cases',
            'C' => 'Stop unnecessary antibiotics and avoid antimotility agents while evaluating/treating CDI',
            'D' => 'All watery diarrhea requires vancomycin on arrival',
        ],
        'ans' => 'C',
        'exp' => 'Core ED moves: risk recognition, testing when indicated, isolation, stop unnecessary antibiotics, avoid antimotility agents, and treat by severity/local protocol.',
    ],
];

$courseConfig = [
    'title' => 'Acute Diarrhea in the ED',
    'subtitle' => 'Red flags, rehydration, C. diff, STEC/HUS risk, and safe disposition',
    'author' => 'AAliMD',
    'year' => '2026',
    'theme' => 'theme-abdominal-pain.css',
    'estimated_minutes' => 22,
    'hero' => [
        'icon' => 'fas fa-notes-medical',
        'section_icon' => 'fas fa-stethoscope',
        'headline' => 'A decision-focused ED map for acute diarrhea',
        'body_html' => 'Sort dangerous mimics from self-limited gastroenteritis. Master volume resuscitation, C. difficile and STEC caution, targeted testing, and discharge safety — aligned with ACG/IDSA/WHO practice principles.',
        'stats' => [
            ['icon' => 'fas fa-book-open', 'title' => count($diarrheaSlides) . ' Learning Slides', 'text' => 'Branch-based clinical pathways'],
            ['icon' => 'fas fa-layer-group', 'title' => 'Interactive Sorter', 'text' => 'Watery · Dysentery · C. diff · Ischemia'],
            ['icon' => 'fas fa-clipboard-check', 'title' => count($quizData) . ' Quiz Questions', 'text' => 'Clinical reasoning checks'],
        ],
        'callout_icon' => 'fas fa-exclamation-circle',
        'callout_title' => 'Core ED Principle',
        'callout_tone' => 'warning',
        'callout_body_html' => 'In elderly patients with severe pain and diarrhea, always consider mesenteric ischemia. A normal lactate does not rule it out.',
    ],
    'objectives' => [
        [
            'title' => 'Knowledge Goals',
            'icon' => 'fas fa-lightbulb',
            'tone' => 'primary',
            'items' => [
                'Identify red flags: blood, severe pain out of proportion, recent antibiotics, shock.',
                'Distinguish watery diarrhea, dysentery, C. difficile risk, and ischemia pathways.',
                'Know when stool testing, isolation, antibiotics, or CTA change outcomes.',
            ],
        ],
        [
            'title' => 'Clinical Skills',
            'icon' => 'fas fa-stethoscope',
            'tone' => 'success',
            'items' => [
                'Assess volume status and choose ORS vs IV crystalloid correctly.',
                'Avoid antimotility agents and antibiotics when they can harm (dysentery, CDI, STEC).',
                'Disposition safely with clear return precautions and standing BP checks in the elderly.',
            ],
        ],
    ],
    'inline_style' => <<<'CSS'
.bp-interactive-block { margin-top: 1rem; }
.bp-choice-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(140px, 1fr)); gap: 0.75rem; }
.bp-choice-grid--wide { grid-template-columns: repeat(auto-fit, minmax(160px, 1fr)); }
.bp-choice {
    display: flex; gap: 0.65rem; align-items: flex-start; text-align: left;
    border: 1px solid var(--border-color, #e5e7eb); border-radius: 0.85rem;
    background: var(--bg-secondary, #fff); padding: 0.85rem; cursor: pointer;
    transition: border-color .15s ease, box-shadow .15s ease, transform .15s ease;
}
.bp-choice:hover, .bp-choice:focus-visible { border-color: var(--primary, #2563eb); outline: none; box-shadow: 0 0 0 3px rgba(37,99,235,.15); }
.bp-choice.is-active { border-color: var(--primary, #2563eb); box-shadow: 0 0 0 3px rgba(37,99,235,.12); }
.bp-choice-icon { width: 2rem; height: 2rem; border-radius: 999px; display: inline-flex; align-items: center; justify-content: center; background: rgba(37,99,235,.1); color: var(--primary, #2563eb); flex-shrink: 0; }
.bp-choice-body { display: flex; flex-direction: column; gap: 0.2rem; font-size: 0.9rem; color: var(--text-secondary, #475569); }
.bp-choice-body strong { color: var(--text-primary, #0f172a); font-size: 0.95rem; }
.bp-detail-panel { margin-top: 0.9rem; }
.bp-detail { border: 1px solid var(--border-color, #e5e7eb); border-radius: 0.85rem; padding: 1rem 1.1rem; background: var(--bg-secondary, #f8fafc); }
.bp-detail h3 { margin: 0 0 0.4rem; font-size: 1rem; font-weight: 700; color: var(--text-primary, #0f172a); }
.bp-detail p { margin: 0; color: var(--text-secondary, #475569); line-height: 1.5; }

/* Dark mode — bp interactive labs */
:is(html[data-theme="dark"], html.dark-mode, body.dark-mode, .dark-mode) .bp-choice,
:is(html[data-theme="dark"], html.dark-mode, body.dark-mode, .dark-mode) .bp-detail,
:is(html[data-theme="dark"], html.dark-mode, body.dark-mode, .dark-mode) .bp-detail-panel,
:is(html[data-theme="dark"], html.dark-mode, body.dark-mode, .dark-mode) .bp-choice-body {
    background: #1e293b !important;
    background-image: none !important;
    border-color: #475569 !important;
    color: #f1f5f9 !important;
}
:is(html[data-theme="dark"], html.dark-mode, body.dark-mode, .dark-mode) .bp-choice-body strong,
:is(html[data-theme="dark"], html.dark-mode, body.dark-mode, .dark-mode) .bp-detail h3 {
    color: #f8fafc !important;
}
:is(html[data-theme="dark"], html.dark-mode, body.dark-mode, .dark-mode) .bp-choice-body span,
:is(html[data-theme="dark"], html.dark-mode, body.dark-mode, .dark-mode) .bp-detail p {
    color: #cbd5e1 !important;
}
:is(html[data-theme="dark"], html.dark-mode, body.dark-mode, .dark-mode) .bp-choice.is-active {
    background: #1e3a5f !important;
    border-color: #60a5fa !important;
}

CSS,
    'inline_script' => <<<'JS'
(function () {
    function initDiarrheaInteractions() {
        document.querySelectorAll('[data-diarr-branch-root]').forEach(function (root) {
            var buttons = root.querySelectorAll('[data-diarr-branch]');
            var details = root.querySelectorAll('[data-diarr-branch-detail]');
            buttons.forEach(function (btn) {
                btn.addEventListener('click', function () {
                    var key = btn.getAttribute('data-diarr-branch');
                    buttons.forEach(function (b) { b.classList.toggle('is-active', b === btn); });
                    details.forEach(function (panel) {
                        var match = panel.getAttribute('data-diarr-branch-detail') === key;
                        panel.hidden = !match;
                        panel.classList.toggle('is-visible', match);
                    });
                });
            });
        });
    }
    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', initDiarrheaInteractions, { once: true });
    } else {
        initDiarrheaInteractions();
    }
})();
JS,
    'slides' => $diarrheaSlides,
    'summary' => [
        'core_points' => [
            'Branch first: watery vs dysentery vs C. diff risk vs ischemia-risk pain.',
            'Resuscitate volume early; prefer ORS when mild–moderate and PO is possible.',
            'Target testing to severe, prolonged, bloody, antibiotic-associated, or high-risk hosts.',
            'Avoid antimotility agents in dysentery/CDI; avoid empiric antibiotics when STEC/HUS risk is high.',
        ],
        'pearl_points' => [
            'Pain out of proportion + elderly + vascular risk = CTA for mesenteric ischemia.',
            'Recent antibiotics → think C. difficile, isolate, and avoid antimotility agents.',
            'Afebrile bloody diarrhea may be STEC — antibiotics can increase HUS risk.',
            'Standing BP before discharging older adults prevents bounce-backs.',
        ],
        'callout_html' => 'Use the interactive sorter and quiz to lock in branch selection, not just pathogen lists.',
    ],
    'quiz' => $quizData,
    'references' => [
        [
            'title' => 'Primary Guidelines',
            'icon' => 'fas fa-file-medical',
            'tone' => 'primary',
            'items' => [
                [
                    'text' => 'ACG Clinical Guideline: Diagnosis, Treatment, and Prevention of Acute Diarrheal Infections in Adults',
                    'url' => 'https://pubmed.ncbi.nlm.nih.gov/27068718/',
                ],
                [
                    'text' => 'IDSA Clinical Practice Guidelines for Clostridioides difficile Infection (2021 update)',
                    'url' => 'https://pubmed.ncbi.nlm.nih.gov/33881296/',
                ],
                [
                    'text' => 'WHO diarrhoeal disease / oral rehydration principles',
                    'url' => 'https://www.who.int/news-room/fact-sheets/detail/diarrhoeal-disease',
                ],
            ],
        ],
        [
            'title' => 'High-Risk Pathways',
            'icon' => 'fas fa-triangle-exclamation',
            'tone' => 'warning',
            'items' => [
                [
                    'text' => 'STEC / HUS antibiotic caution in selected bloody diarrhea syndromes',
                    'url' => 'https://pubmed.ncbi.nlm.nih.gov/27068718/',
                ],
                [
                    'text' => 'Mesenteric ischemia — pain out of proportion; early CTA',
                    'url' => 'https://pubmed.ncbi.nlm.nih.gov/27068718/',
                ],
            ],
        ],
    ],
    'completion_cards' => [
        [
            'icon' => 'fas fa-check-circle',
            'title' => 'Red Flags Mastered',
            'text' => 'You can separate self-limited illness from ischemia, CDI, STEC, and sepsis pathways.',
        ],
        [
            'icon' => 'fas fa-flask',
            'title' => 'Targeted Workup',
            'text' => 'You know when to test, isolate, image, and when supportive care alone is enough.',
        ],
        [
            'icon' => 'fas fa-house-medical',
            'title' => 'Safe Disposition',
            'text' => 'You can rehydrate, counsel return precautions, and discharge high-risk patients more safely.',
        ],
    ],
    'completion_message' => 'You have successfully completed Acute Diarrhea in the ED.',
];

require_once __DIR__ . '/../../includes/course_shell_renderer.php';
