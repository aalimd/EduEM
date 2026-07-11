<?php
/** @note PHP 8.4+ runtime target (EduBasic modernization) */
$sepsisSlides = [
    [
        'nav_title' => 'Why Sepsis Matters',
        'title_html' => '<i class="fas fa-exclamation-triangle text-red-300"></i> Why Sepsis Matters',
        'subtitle' => 'A time-dependent emergency',
        'heading_html' => '<i class="fas fa-heart-crack"></i> Organ dysfunction can accelerate quickly',
        'content_html' => 'Sepsis is not simply infection plus fever. It is life-threatening organ dysfunction caused by a dysregulated host response to infection. Delays in recognition, antimicrobials, hemodynamic support, and source control all worsen survival, so the emergency team has to move earlier than the physiology deteriorates.',
        'extra_html' => <<<'HTML'
<div class="grid-3 mt-6">
    <div class="icon-card">
        <i class="fas fa-brain"></i>
        <h3>Rapid Recognition</h3>
        <p>Use clinical suspicion, lactate, and bedside deterioration cues early.</p>
    </div>
    <div class="icon-card">
        <i class="fas fa-syringe"></i>
        <h3>Timely Treatment</h3>
        <p>Antimicrobials, fluids, and vasopressors work best when started decisively.</p>
    </div>
    <div class="icon-card">
        <i class="fas fa-tools"></i>
        <h3>Source Control</h3>
        <p>Definitive care requires removing or draining the infection source promptly.</p>
    </div>
</div>
HTML,
        'pearl' => 'Treat sepsis like a countdown problem: identify it, support perfusion, and narrow the uncertainty quickly.',
    ],
    [
        'nav_title' => 'Sepsis and Shock',
        'title_html' => '<i class="fas fa-book-medical text-amber-200"></i> Sepsis and Septic Shock',
        'subtitle' => 'Definitions that drive urgency',
        'heading_html' => '<i class="fas fa-scale-balanced"></i> Sepsis-3 Framework',
        'content_html' => 'The Sepsis-3 framework defines sepsis as suspected or confirmed infection with life-threatening organ dysfunction. Septic shock is a more severe subgroup marked by profound circulatory and cellular-metabolic abnormalities, typically requiring vasopressors after adequate fluids and carrying a much higher mortality risk.',
        'extra_html' => <<<'HTML'
<div class="spx-interactive-block mt-6" data-spx-recognition-root>
    <div class="spx-choice-grid">
        <button type="button" class="spx-choice is-active" data-spx-recognition="qsofa">
            <span class="spx-choice-icon"><i class="fas fa-calculator"></i></span>
            <span class="spx-choice-body">
                <strong>qSOFA</strong>
                <span>Useful for risk, not exclusion.</span>
            </span>
        </button>
        <button type="button" class="spx-choice" data-spx-recognition="lactate">
            <span class="spx-choice-icon"><i class="fas fa-vial-circle-check"></i></span>
            <span class="spx-choice-body">
                <strong>Lactate</strong>
                <span>Occult hypoperfusion clue.</span>
            </span>
        </button>
        <button type="button" class="spx-choice" data-spx-recognition="bedside">
            <span class="spx-choice-icon"><i class="fas fa-stethoscope"></i></span>
            <span class="spx-choice-body">
                <strong>Bedside Drift</strong>
                <span>Confusion, oliguria, mottling, changing vitals.</span>
            </span>
        </button>
        <button type="button" class="spx-choice" data-spx-recognition="reassess">
            <span class="spx-choice-icon"><i class="fas fa-arrows-rotate"></i></span>
            <span class="spx-choice-body">
                <strong>Serial Reassessment</strong>
                <span>Sepsis declares itself over time.</span>
            </span>
        </button>
    </div>
    <div class="spx-detail-panel">
        <div data-spx-recognition-detail="qsofa">
            <h4>Use qSOFA as a warning tool, not a gatekeeper</h4>
            <p>qSOFA helps flag higher-risk patients, but a low score does not safely exclude sepsis when the bedside story still feels wrong.</p>
            <ul>
                <li>Think of it as a risk lens rather than a screening finish line.</li>
                <li>Do not let a low qSOFA stop escalation in a clearly deteriorating patient.</li>
                <li>Context still outranks the score.</li>
            </ul>
        </div>
        <div data-spx-recognition-detail="lactate" hidden>
            <h4>Lactate exposes occult trouble</h4>
            <p>Lactate is valuable because it can reveal hypoperfusion before the blood pressure has fully collapsed.</p>
            <ul>
                <li>Check it early when sepsis is plausible.</li>
                <li>Trend it when initially elevated.</li>
                <li>Interpret it alongside the bedside picture, not alone.</li>
            </ul>
        </div>
        <div data-spx-recognition-detail="bedside" hidden>
            <h4>Bedside drift is often the earliest clue</h4>
            <p>New confusion, oliguria, mottled skin, rising respiratory rate, or quietly worsening vitals often tell you the patient is sicker before the label is tidy.</p>
            <ul>
                <li>Ask what organ system is starting to fail.</li>
                <li>Perfusion clues matter as much as fever history.</li>
                <li>Trust the patient’s trajectory, not only their first numbers.</li>
            </ul>
        </div>
        <div data-spx-recognition-detail="reassess" hidden>
            <h4>Reassessment is part of recognition</h4>
            <p>Sepsis can look moderate at one timestamp and dangerous thirty minutes later. Repeated exam and perfusion review are part of diagnosis, not just follow-up.</p>
            <ul>
                <li>Revisit mental status, pressure, capillary refill, urine, and oxygenation.</li>
                <li>Document what is improving and what is not.</li>
                <li>Use repeated bedside data to decide how aggressive the next step should be.</li>
            </ul>
        </div>
    </div>
</div>
<div class="grid-2 mt-6">
    <div class="card" style="border-left: 4px solid var(--warning);">
        <h3 style="font-weight: 700; margin-bottom: 0.75rem;">Sepsis</h3>
        <ul class="space-y-2">
            <li>Suspected infection plus acute organ dysfunction</li>
            <li>Often operationalized through SOFA or bedside organ-failure markers</li>
            <li>Needs urgent therapy and close reassessment</li>
        </ul>
    </div>
    <div class="card" style="border-left: 4px solid var(--danger);">
        <h3 style="font-weight: 700; margin-bottom: 0.75rem;">Septic Shock</h3>
        <ul class="space-y-2">
            <li>Persistent hypotension despite adequate fluid resuscitation</li>
            <li>Typically paired with elevated lactate and tissue hypoperfusion</li>
            <li>Requires vasopressors and higher-intensity monitoring</li>
        </ul>
    </div>
</div>
HTML,
        'pearl' => 'You do not need a perfect label before acting. When infection plus organ dysfunction is likely, start the sepsis pathway while you refine the diagnosis.',
    ],
    [
        'nav_title' => 'Recognition',
        'title_html' => '<i class="fas fa-eye text-cyan-200"></i> Recognition at the Bedside',
        'subtitle' => 'qSOFA, NEWS2, lactate, and clinical suspicion',
        'heading_html' => '<i class="fas fa-magnifying-glass-chart"></i> Use tools as supports, not substitutes',
        'content_html' => 'No single bedside score rules sepsis in or out. qSOFA can identify higher-risk patients, NEWS2 can highlight acute deterioration, and lactate can reveal occult hypoperfusion. The best bedside move is to combine these with serial reassessment and the overall clinical story.',
        'extra_html' => <<<'HTML'
<div class="grid-2 mt-6">
    <div class="card">
        <h3 style="font-weight: 700; margin-bottom: 0.75rem;">qSOFA Reminders</h3>
        <ul class="space-y-2">
            <li>Respiratory rate 22/min or higher</li>
            <li>Altered mental status</li>
            <li>Systolic blood pressure 100 mmHg or lower</li>
        </ul>
    </div>
    <div class="card">
        <h3 style="font-weight: 700; margin-bottom: 0.75rem;">What Escalates Concern</h3>
        <ul class="space-y-2">
            <li>Rising lactate or persistent elevation</li>
            <li>New confusion, oliguria, or mottled skin</li>
            <li>Hypotension, tachypnea, or rapidly changing vitals</li>
        </ul>
    </div>
</div>
HTML,
        'flashcards' => [
            [
                'tone' => 'info',
                'front_eyebrow' => 'qSOFA',
                'front_title' => 'Respiratory threshold',
                'front_body' => 'Which respiratory rate counts?',
                'back_eyebrow' => 'Answer',
                'back_title' => '22/min or higher',
                'back_body' => 'Tachypnea is one of the three qSOFA risk criteria.',
            ],
            [
                'tone' => 'warning',
                'front_eyebrow' => 'qSOFA',
                'front_title' => 'Pressure threshold',
                'front_body' => 'What systolic BP should raise concern?',
                'back_eyebrow' => 'Answer',
                'back_title' => '100 mmHg or lower',
                'back_body' => 'Low systolic pressure in infection should trigger escalation and perfusion assessment.',
            ],
            [
                'tone' => 'danger',
                'front_eyebrow' => 'Recognition',
                'front_title' => 'Can qSOFA exclude sepsis?',
                'front_body' => 'Think before you flip.',
                'back_eyebrow' => 'Answer',
                'back_title' => 'No',
                'back_body' => 'qSOFA helps risk stratify but should not be the sole screening or exclusion tool.',
            ],
        ],
        'pearl' => 'A patient can look only moderately ill and still be on the edge of septic shock. Lactate and serial bedside reassessment help expose that risk.',
    ],
    [
        'nav_title' => 'First Assessment',
        'title_html' => '<i class="fas fa-stethoscope text-green-200"></i> First Assessment',
        'subtitle' => 'ABCDE plus immediate labs',
        'heading_html' => '<i class="fas fa-list-check"></i> Stabilize while you investigate',
        'content_html' => 'The first sepsis evaluation still belongs to airway, breathing, circulation, disability, and exposure. Stabilization and investigation should happen in parallel: secure access, start monitoring, check perfusion, and get the first lab set moving immediately.',
        'extra_html' => <<<'HTML'
<div class="grid-2 mt-6">
    <div class="card">
        <h3 style="font-weight: 700; margin-bottom: 0.75rem;">Immediate Bedside Priorities</h3>
        <ul class="space-y-2">
            <li>Airway and breathing assessment with oxygen when indicated</li>
            <li>Blood pressure, pulse, capillary refill, temperature, urine output</li>
            <li>Mental status and perfusion checks</li>
            <li>Early vasopressor planning if shock persists</li>
        </ul>
    </div>
    <div class="card">
        <h3 style="font-weight: 700; margin-bottom: 0.75rem;">Initial Labs and Tests</h3>
        <ul class="space-y-2">
            <li>Lactate, CBC, renal profile, bilirubin, coagulation tests</li>
            <li>Blood cultures before antibiotics when this does not cause meaningful delay</li>
            <li>ABG or VBG when acid-base status matters</li>
            <li>Imaging targeted to likely source</li>
        </ul>
    </div>
</div>
HTML,
        'pearl' => 'Send cultures before antibiotics when you can do so fast, but do not protect the culture bottle at the expense of the patient.',
    ],
    [
        'nav_title' => 'Antimicrobial Timing',
        'title_html' => '<i class="fas fa-clock text-orange-200"></i> Antimicrobial Timing',
        'subtitle' => 'Treat shock and high-likelihood sepsis without drift',
        'heading_html' => '<i class="fas fa-hourglass-start"></i> Early antibiotics save time you cannot get back',
        'content_html' => 'For adults with septic shock or clearly probable sepsis, antimicrobials should begin as soon as possible, ideally within 1 hour of recognition. When sepsis is only possible and shock is absent, perform a rapid focused evaluation and, if concern remains, start therapy within 3 hours. The key is speed with judgment, not reflex treatment of every fever.',
        'extra_html' => <<<'HTML'
<div class="spx-interactive-block mt-6" data-spx-antibiotic-root>
    <div class="spx-choice-grid">
        <button type="button" class="spx-choice is-active" data-spx-antibiotic="shock">
            <span class="spx-choice-icon"><i class="fas fa-bolt"></i></span>
            <span class="spx-choice-body">
                <strong>Shock / Definite</strong>
                <span>Think one-hour treatment path.</span>
            </span>
        </button>
        <button type="button" class="spx-choice" data-spx-antibiotic="possible">
            <span class="spx-choice-icon"><i class="fas fa-clock"></i></span>
            <span class="spx-choice-body">
                <strong>Possible Sepsis</strong>
                <span>Rapid focused workup, then treat within 3 hours if concern holds.</span>
            </span>
        </button>
        <button type="button" class="spx-choice" data-spx-antibiotic="cultures">
            <span class="spx-choice-icon"><i class="fas fa-vials"></i></span>
            <span class="spx-choice-body">
                <strong>Cultures</strong>
                <span>Before antibiotics only if it does not create harmful delay.</span>
            </span>
        </button>
        <button type="button" class="spx-choice" data-spx-antibiotic="selection">
            <span class="spx-choice-icon"><i class="fas fa-pills"></i></span>
            <span class="spx-choice-body">
                <strong>Selection</strong>
                <span>Source, host, and resistance risk.</span>
            </span>
        </button>
    </div>
    <div class="spx-detail-panel">
        <div data-spx-antibiotic-detail="shock">
            <h4>Shock changes the clock</h4>
            <p>When septic shock or clearly probable sepsis is in front of you, antimicrobials belong as soon as possible, ideally inside the first hour.</p>
            <ul>
                <li>This is not the time for diagnostic drift.</li>
                <li>The patient should not be waiting for perfect source confirmation.</li>
                <li>First-hour delays are some of the hardest mistakes to recover from.</li>
            </ul>
        </div>
        <div data-spx-antibiotic-detail="possible" hidden>
            <h4>Possible sepsis without shock still needs urgency</h4>
            <p>When shock is absent and sepsis is possible rather than definite, do a rapid focused evaluation and start treatment within 3 hours if concern remains.</p>
            <ul>
                <li>This is judgment with speed, not reflex treatment of every fever.</li>
                <li>The bedside picture should sharpen quickly, not drift indefinitely.</li>
                <li>Use the evaluation window to improve, not postpone, the decision.</li>
            </ul>
        </div>
        <div data-spx-antibiotic-detail="cultures" hidden>
            <h4>Protect the patient more than the bottles</h4>
            <p>Obtain blood cultures before antibiotics when you can do it fast. If the patient is crashing, start treatment and catch up on cultures immediately after.</p>
            <ul>
                <li>Cultures matter, but delay matters more in unstable sepsis.</li>
                <li>Build a workflow where blood culture collection does not bottleneck treatment.</li>
                <li>Document when urgency required treatment-first logic.</li>
            </ul>
        </div>
        <div data-spx-antibiotic-detail="selection" hidden>
            <h4>Choose the first regimen on purpose</h4>
            <p>Initial therapy should be broad enough to cover the likely source and host risk, while keeping stewardship ready for the next day.</p>
            <ul>
                <li>Pneumonia, urine, abdomen, line infection, and neutropenia do not start with the same regimen.</li>
                <li>Recent hospitalization and resistance history should reshape your first guess.</li>
                <li>Broad first, smarter later is the goal.</li>
            </ul>
        </div>
    </div>
</div>
<div class="highlight-box warning mt-6">
    <h4 style="font-weight: 700; margin-bottom: 0.5rem;"><i class="fas fa-vials"></i> Blood Cultures</h4>
    <p style="margin: 0;">Obtain cultures before antibiotics when this does not substantially delay treatment. If the patient is crashing, start treatment and catch up on the rest fast.</p>
</div>
<div class="card mt-6">
    <h3 style="font-weight: 700; margin-bottom: 0.75rem;">Antibiotic Selection Principles</h3>
    <ul class="space-y-2">
        <li>Cover the most likely source and likely pathogens up front</li>
        <li>Escalate for immunocompromise or multidrug-resistant risk</li>
        <li>Narrow or stop therapy when cultures and the clinical picture allow</li>
    </ul>
</div>
HTML,
        'micro_check' => [
            'tone' => 'danger',
            'eyebrow' => 'Timing decision',
            'title' => 'Quick Antibiotic Priority',
            'prompt' => 'A patient with probable septic shock is hypotensive, confused, and lactate is 4.5 mmol/L. What is the safest antimicrobial timing target?',
            'options' => [
                'A' => 'Wait 6 hours for full source confirmation',
                'B' => 'Start broad-spectrum antimicrobials as soon as possible, ideally within 1 hour',
                'C' => 'Delay antibiotics until after ICU transfer',
                'D' => 'Wait for a second lactate before deciding',
            ],
            'answer' => 'B',
            'explanation' => 'In probable or definite sepsis with shock, treatment should not drift. Broad-spectrum antimicrobials should start immediately, ideally within 1 hour of recognition.',
            'success_message' => 'Correct. This is a 1-hour antibiotic patient.',
            'failure_message' => 'This presentation is too unstable for delay. Early antimicrobials are part of the first-hour response.',
        ],
        'pearl' => 'The hardest mistakes to fix in sepsis are the first-hour delays that seemed reasonable at the time.',
    ],
    [
        'nav_title' => 'Empiric Coverage',
        'title_html' => '<i class="fas fa-pills text-violet-200"></i> Empiric Coverage',
        'subtitle' => 'Broad enough to protect the patient, narrow enough to refine later',
        'heading_html' => '<i class="fas fa-shield-virus"></i> Match source, host, and resistance risk',
        'content_html' => 'Empiric therapy should be source-directed and locally informed. Pneumonia, urinary infection, abdominal sepsis, skin/soft tissue infection, line infection, and neutropenic sepsis can all require different starting coverage. The first goal is adequate initial coverage; the second is planned narrowing once microbiology and clinical response clarify the picture.',
        'extra_html' => <<<'HTML'
<div class="spx-interactive-block mt-6" data-spx-fluid-root>
    <div class="spx-choice-grid">
        <button type="button" class="spx-choice is-active" data-spx-fluid="start">
            <span class="spx-choice-icon"><i class="fas fa-droplet"></i></span>
            <span class="spx-choice-body">
                <strong>Start Here</strong>
                <span>30 mL/kg crystalloid anchor for shock or hypoperfusion.</span>
            </span>
        </button>
        <button type="button" class="spx-choice" data-spx-fluid="balanced">
            <span class="spx-choice-icon"><i class="fas fa-water"></i></span>
            <span class="spx-choice-body">
                <strong>Balanced Fluids</strong>
                <span>Preferred first-line when available.</span>
            </span>
        </button>
        <button type="button" class="spx-choice" data-spx-fluid="response">
            <span class="spx-choice-icon"><i class="fas fa-heart-pulse"></i></span>
            <span class="spx-choice-body">
                <strong>Response</strong>
                <span>Watch perfusion, urine, lactate, mentation.</span>
            </span>
        </button>
        <button type="button" class="spx-choice" data-spx-fluid="stop">
            <span class="spx-choice-icon"><i class="fas fa-hand"></i></span>
            <span class="spx-choice-body">
                <strong>Slow Down</strong>
                <span>Fluid overload or nonresponse means reassess.</span>
            </span>
        </button>
    </div>
    <div class="spx-detail-panel">
        <div data-spx-fluid-detail="start">
            <h4>Why the opening bolus matters</h4>
            <p>The initial fluid step is an opening resuscitation move for septic shock or sepsis-induced hypoperfusion, not a promise of endless fluid.</p>
            <ul>
                <li>Use crystalloids first.</li>
                <li>Think of 30 mL/kg as the starting anchor, not the full story.</li>
                <li>Make the second decision based on response, not habit.</li>
            </ul>
        </div>
        <div data-spx-fluid-detail="balanced" hidden>
            <h4>Balanced crystalloids fit the first phase well</h4>
            <p>Balanced crystalloids are suggested over normal saline during initial adult resuscitation because the goal is effective perfusion support without unnecessary downside.</p>
            <ul>
                <li>Use what is practical and available, but know the preferred frame.</li>
                <li>The fluid type matters less than delayed resuscitation, but it still matters.</li>
                <li>Stay consistent with the unit’s shock workflow when possible.</li>
            </ul>
        </div>
        <div data-spx-fluid-detail="response" hidden>
            <h4>Reassess what is getting better</h4>
            <p>MAP, capillary refill, urine output, lactate trend, pulse pressure, and mental status help tell you whether the first fluid decision actually improved perfusion.</p>
            <ul>
                <li>Use more than one endpoint.</li>
                <li>The patient who looks more perfused is often telling you as much as the monitor.</li>
                <li>Reassessment is the real skill after the first bolus.</li>
            </ul>
        </div>
        <div data-spx-fluid-detail="stop" hidden>
            <h4>Know when to slow or pivot</h4>
            <p>Rising oxygen needs, pulmonary edema, severe heart failure, renal dysfunction, or flat hemodynamic response should make the team question more fluid and think earlier about vasopressors.</p>
            <ul>
                <li>Not every septic patient needs the same fluid trajectory.</li>
                <li>Fluid overload is not a harmless tradeoff.</li>
                <li>The safest pivot is often earlier, not later, vasopressor planning.</li>
            </ul>
        </div>
    </div>
</div>
<div class="grid-2 mt-6">
    <div class="card">
        <h3 style="font-weight: 700; margin-bottom: 0.75rem;">Common Escalation Triggers</h3>
        <ul class="space-y-2">
            <li>Recent hospitalization or recent broad-spectrum antibiotic exposure</li>
            <li>Known resistant organisms or high local resistance burden</li>
            <li>Immunocompromise or neutropenia</li>
            <li>Suspected abdominal or device-related source</li>
        </ul>
    </div>
    <div class="card">
        <h3 style="font-weight: 700; margin-bottom: 0.75rem;">Stewardship Principles</h3>
        <ul class="space-y-2">
            <li>Review cultures daily</li>
            <li>De-escalate when susceptibilities or negative cultures allow</li>
            <li>Shorter courses are favored when source control is adequate</li>
            <li>Reassess whether infection is still the right diagnosis</li>
        </ul>
    </div>
</div>
HTML,
        'pearl' => 'The ideal antibiotic plan is broad enough for the first hours and smarter by day two.',
    ],
    [
        'nav_title' => 'Initial Fluids',
        'title_html' => '<i class="fas fa-droplet text-blue-100"></i> Initial Fluids',
        'subtitle' => 'Resuscitate, then reassess dynamically',
        'heading_html' => '<i class="fas fa-water"></i> Crystalloids first, fluid overload never ignored',
        'content_html' => 'For septic shock or sepsis-induced hypoperfusion, the Surviving Sepsis Campaign recommends crystalloids as first-line fluid and suggests balanced crystalloids over normal saline during initial resuscitation. A common starting target is 30 mL/kg, followed by repeated bedside reassessment rather than automatic continued bolusing.',
        'extra_html' => <<<'HTML'
<div class="grid-2 mt-6">
    <div class="card" style="border-left: 4px solid var(--info);">
        <h3 style="font-weight: 700; margin-bottom: 0.75rem;">What to Watch Improve</h3>
        <ul class="space-y-2">
            <li>MAP and pulse pressure</li>
            <li>Capillary refill and skin perfusion</li>
            <li>Urine output</li>
            <li>Lactate trend and mental status</li>
        </ul>
    </div>
    <div class="card" style="border-left: 4px solid var(--danger);">
        <h3 style="font-weight: 700; margin-bottom: 0.75rem;">What Should Slow You Down</h3>
        <ul class="space-y-2">
            <li>Rising oxygen needs or pulmonary edema</li>
            <li>Known heart failure or severe renal dysfunction</li>
            <li>No clear hemodynamic response after initial resuscitation</li>
            <li>Evidence that the patient is no longer fluid responsive</li>
        </ul>
    </div>
</div>
HTML,
        'flashcards' => [
            [
                'tone' => 'info',
                'front_eyebrow' => 'Starting point',
                'front_title' => 'Initial fluid dose',
                'front_body' => 'What is the common early target for shock or hypoperfusion?',
                'back_eyebrow' => 'Answer',
                'back_title' => '30 mL/kg crystalloid',
                'back_body' => 'Use it as an opening target for septic shock or hypoperfusion, then reassess dynamically.',
            ],
            [
                'tone' => 'success',
                'front_eyebrow' => 'Fluid type',
                'front_title' => 'Preferred initial fluid',
                'front_body' => 'Which fluid class leads initial resuscitation?',
                'back_eyebrow' => 'Answer',
                'back_title' => 'Crystalloids, preferably balanced crystalloids',
                'back_body' => 'Balanced crystalloids are suggested over normal saline during initial adult resuscitation.',
            ],
            [
                'tone' => 'warning',
                'front_eyebrow' => 'Reassessment',
                'front_title' => 'What comes after the first bolus?',
                'front_body' => 'Think dynamic, not automatic.',
                'back_eyebrow' => 'Answer',
                'back_title' => 'Reassess perfusion and fluid responsiveness',
                'back_body' => 'Further fluids should be individualized rather than repeated blindly.',
            ],
        ],
        'pearl' => 'The first fluid decision is easy. The second and third decisions are where experienced sepsis care really shows up.',
    ],
    [
        'nav_title' => 'Vasopressors',
        'title_html' => '<i class="fas fa-syringe text-red-200"></i> Vasopressors',
        'subtitle' => 'What to start when fluids are not enough',
        'heading_html' => '<i class="fas fa-bolt"></i> Norepinephrine leads septic shock support',
        'content_html' => 'When hypotension persists after initial resuscitation, septic shock needs vasopressor support without unnecessary delay. The 2021 Surviving Sepsis Campaign adult guidelines recommend norepinephrine as the first-line agent. Vasopressin is commonly added on escalating norepinephrine doses, and epinephrine remains a useful next escalation for refractory shock.',
        'extra_html' => <<<'HTML'
<div class="space-y-4 mt-6">
    <div class="card" style="border-left: 4px solid var(--primary);">
        <h3 style="font-weight: 700; margin-bottom: 0.5rem;">First-line: Norepinephrine</h3>
        <p>Use norepinephrine first and titrate to a practical MAP target, usually 65 mmHg or higher unless the patient needs an individualized target.</p>
    </div>
    <div class="card" style="border-left: 4px solid var(--warning);">
        <h3 style="font-weight: 700; margin-bottom: 0.5rem;">Second-line: Vasopressin</h3>
        <p>Add vasopressin as norepinephrine needs escalate to reduce catecholamine burden and support pressure.</p>
    </div>
    <div class="card" style="border-left: 4px solid var(--danger);">
        <h3 style="font-weight: 700; margin-bottom: 0.5rem;">Refractory Shock: Epinephrine</h3>
        <p>Use epinephrine when shock persists despite norepinephrine and vasopressin, while reassessing source control and cardiac function.</p>
    </div>
</div>
HTML,
        'pearl' => 'Do not wait until the patient has fully failed fluids before thinking about vasopressors. The setup should begin early.',
    ],
    [
        'nav_title' => 'Source Control',
        'title_html' => '<i class="fas fa-tools text-teal-200"></i> Source Control',
        'subtitle' => 'The intervention antibiotics cannot replace',
        'heading_html' => '<i class="fas fa-scalpel"></i> Drain, remove, decompress, debride',
        'content_html' => 'A septic patient does not get fully better if the infection source remains in place. Abscesses need drainage, obstructed systems need decompression, infected devices may need removal, and necrotic tissue may need debridement. The decision should happen early, not after hours of failed resuscitation.',
        'extra_html' => <<<'HTML'
<div class="grid-2 mt-6">
    <div class="card">
        <h3 style="font-weight: 700; margin-bottom: 0.75rem;">Common Source-Control Moves</h3>
        <ul class="space-y-2">
            <li>Drain abscesses or empyemas</li>
            <li>Relieve urinary or biliary obstruction</li>
            <li>Debride necrotic or infected tissue</li>
            <li>Remove infected intravascular devices when feasible</li>
        </ul>
    </div>
    <div class="card">
        <h3 style="font-weight: 700; margin-bottom: 0.75rem;">Operational Rule</h3>
        <p>If a source-control procedure is clearly indicated, consult the right team early and plan it while the resuscitation is ongoing.</p>
    </div>
</div>
HTML,
        'pearl' => 'Every hour spent treating a drainable source without actually draining it is an hour the infection keeps winning.',
    ],
    [
        'nav_title' => 'Monitoring Goals',
        'title_html' => '<i class="fas fa-chart-line text-emerald-200"></i> Monitoring and Goals',
        'subtitle' => 'Know what improvement should look like',
        'heading_html' => '<i class="fas fa-bullseye"></i> Resuscitation needs measurable endpoints',
        'content_html' => 'Good sepsis care tracks both macrocirculation and tissue perfusion. The bedside team should repeatedly reassess MAP, mental status, capillary refill, urine output, lactate trend, oxygenation, and whether vasopressor needs are stabilizing or escalating.',
        'extra_html' => <<<'HTML'
<div class="grid-2 mt-6">
    <div class="card">
        <h3 style="font-weight: 700; margin-bottom: 0.75rem;">Macro Goals</h3>
        <ul class="space-y-2">
            <li>MAP usually 65 mmHg or higher</li>
            <li>Urine output at least 0.5 mL/kg/hr</li>
            <li>Blood pressure support trending in the right direction</li>
            <li>Improving mental status and skin perfusion</li>
        </ul>
    </div>
    <div class="card">
        <h3 style="font-weight: 700; margin-bottom: 0.75rem;">Perfusion Markers</h3>
        <ul class="space-y-2">
            <li>Down-trending or clearing lactate</li>
            <li>Improving capillary refill</li>
            <li>Better temperature gradient and pulse quality</li>
            <li>Less evidence of new organ dysfunction</li>
        </ul>
    </div>
</div>
HTML,
        'flashcards' => [
            [
                'tone' => 'success',
                'front_eyebrow' => 'Pressure target',
                'front_title' => 'Usual MAP goal',
                'front_body' => 'What pressure target anchors early shock management?',
                'back_eyebrow' => 'Answer',
                'back_title' => 'MAP 65 mmHg or higher',
                'back_body' => 'This is the usual starting target, though some patients need individualized goals.',
            ],
            [
                'tone' => 'info',
                'front_eyebrow' => 'Urine output',
                'front_title' => 'Minimum bedside target',
                'front_body' => 'What urine output suggests better renal perfusion?',
                'back_eyebrow' => 'Answer',
                'back_title' => 'At least 0.5 mL/kg/hr',
                'back_body' => 'Persistent oliguria should push you back into reassessment mode.',
            ],
        ],
        'pearl' => 'The best resuscitation endpoint is not one number. It is a pattern of improving perfusion across several markers.',
    ],
    [
        'nav_title' => 'SOFA and Organs',
        'title_html' => '<i class="fas fa-list-ol text-indigo-200"></i> SOFA and Organ Dysfunction',
        'subtitle' => 'Six organ systems, one worsening trajectory',
        'heading_html' => '<i class="fas fa-table-columns"></i> Track where sepsis is hitting the patient',
        'content_html' => 'SOFA organizes organ dysfunction across respiratory, coagulation, liver, cardiovascular, neurologic, and renal systems. In practice, the emergency clinician often uses the concept more than the full score: identify which organ systems are failing, how fast, and whether the trend is improving or worsening.',
        'extra_html' => <<<'HTML'
<div class="grid-3 mt-6">
    <div class="card"><h3 style="font-weight: 700;">Respiratory</h3><p>Oxygenation failure and escalating support needs.</p></div>
    <div class="card"><h3 style="font-weight: 700;">Coagulation</h3><p>Platelet decline or coagulopathy.</p></div>
    <div class="card"><h3 style="font-weight: 700;">Liver</h3><p>Rising bilirubin and cholestatic dysfunction.</p></div>
    <div class="card"><h3 style="font-weight: 700;">Cardiovascular</h3><p>Hypotension and vasopressor requirements.</p></div>
    <div class="card"><h3 style="font-weight: 700;">Neurologic</h3><p>GCS decline, delirium, or new confusion.</p></div>
    <div class="card"><h3 style="font-weight: 700;">Renal</h3><p>Creatinine rise and falling urine output.</p></div>
</div>
HTML,
        'pearl' => 'SOFA is useful not because it is elegant, but because it keeps the team from overlooking organ dysfunction outside the blood pressure alone.',
    ],
    [
        'nav_title' => 'Special Populations',
        'title_html' => '<i class="fas fa-users text-sky-200"></i> Special Populations',
        'subtitle' => 'Pediatrics, elders, and immune compromise',
        'heading_html' => '<i class="fas fa-user-shield"></i> The sepsis pathway needs nuance, not delay',
        'content_html' => 'Special populations change tactics, not urgency. Children require age-adjusted vitals and repeated 10 to 20 mL/kg boluses with reassessment, older adults often present atypically, and immunocompromised patients need broader pathogen thinking and lower tolerance for clinical drift.',
        'extra_html' => <<<'HTML'
<div class="grid-2 mt-6">
    <div class="card">
        <h3 style="font-weight: 700; margin-bottom: 0.75rem;">Pediatric Sepsis</h3>
        <ul class="space-y-2">
            <li>Use age-adjusted vitals and shock cues</li>
            <li>Give 10 to 20 mL/kg aliquots with reassessment after each</li>
            <li>Escalate earlier when fluid overload risk is high</li>
        </ul>
    </div>
    <div class="card">
        <h3 style="font-weight: 700; margin-bottom: 0.75rem;">Elders and Immunocompromise</h3>
        <ul class="space-y-2">
            <li>Atypical symptoms and blunted fever responses are common</li>
            <li>Comorbidities and polypharmacy complicate the picture</li>
            <li>Resistance risk and opportunistic pathogens matter more</li>
        </ul>
    </div>
</div>
HTML,
        'pearl' => 'The common error in special populations is under-recognition, not overreaction.',
    ],
    [
        'nav_title' => 'Complications',
        'title_html' => '<i class="fas fa-triangle-exclamation text-red-100"></i> Complications',
        'subtitle' => 'What organ failure looks like in real time',
        'heading_html' => '<i class="fas fa-lungs-virus"></i> ARDS, AKI, delirium, and multisystem collapse',
        'content_html' => 'Sepsis can unravel across the lungs, kidneys, brain, circulation, and coagulation system. ARDS, acute kidney injury, delirium, and progressive multi-organ failure all shift the patient toward higher-intensity care and more cautious fluid, oxygenation, and sedation decisions.',
        'extra_html' => <<<'HTML'
<div class="grid-2 mt-6">
    <div class="card">
        <h3 style="font-weight: 700; margin-bottom: 0.75rem;">Common Major Complications</h3>
        <ul class="space-y-2">
            <li>ARDS with worsening oxygenation</li>
            <li>Acute kidney injury and oliguria</li>
            <li>Delirium and septic encephalopathy</li>
            <li>Refractory shock and multi-organ failure</li>
        </ul>
    </div>
    <div class="card">
        <h3 style="font-weight: 700; margin-bottom: 0.75rem;">How the Bedside Plan Changes</h3>
        <ul class="space-y-2">
            <li>Reassess ventilatory strategy</li>
            <li>Avoid unnecessary nephrotoxins</li>
            <li>Escalate ICU-level monitoring</li>
            <li>Think beyond the initial source and ask what is being missed</li>
        </ul>
    </div>
</div>
HTML,
        'pearl' => 'The patient who is “still septic” after treatment has earned a fresh search for missed source, inadequate perfusion, or a new complication.',
    ],
    [
        'nav_title' => 'Adjuncts and Stewardship',
        'title_html' => '<i class="fas fa-capsules text-purple-100"></i> Adjuncts and Stewardship',
        'subtitle' => 'What helps, what does not, and what should narrow',
        'heading_html' => '<i class="fas fa-sliders"></i> Shock support after the first bundle',
        'content_html' => 'The 2021 Surviving Sepsis Campaign adult guidelines suggest IV corticosteroids in septic shock, recommend insulin therapy when glucose reaches 180 mg/dL or higher, and continue to favor antimicrobial de-escalation and shorter treatment durations when source control is adequate. Supportive decisions should get smarter as diagnostic certainty improves.',
        'extra_html' => <<<'HTML'
<div class="grid-2 mt-6">
    <div class="card">
        <h3 style="font-weight: 700; margin-bottom: 0.75rem;">Useful Adjuncts</h3>
        <ul class="space-y-2">
            <li>IV corticosteroids for selected septic shock patients</li>
            <li>Restrictive transfusion strategy unless another indication exists</li>
            <li>Enteral nutrition and post-ICU planning when feasible</li>
        </ul>
    </div>
    <div class="card">
        <h3 style="font-weight: 700; margin-bottom: 0.75rem;">What to Avoid Routinely</h3>
        <ul class="space-y-2">
            <li>Blindly prolonged antibiotic courses</li>
            <li>Vitamin C as routine sepsis therapy</li>
            <li>Automatic extra fluids after the resuscitation phase</li>
        </ul>
    </div>
</div>
HTML,
        'flashcards' => [
            [
                'tone' => 'warning',
                'front_eyebrow' => 'Glucose',
                'front_title' => 'Insulin threshold',
                'front_body' => 'When should insulin therapy be started in sepsis or septic shock?',
                'back_eyebrow' => 'Answer',
                'back_title' => 'At a glucose level of 180 mg/dL or higher',
                'back_body' => 'The adult guidelines recommend initiating insulin therapy at this threshold.',
            ],
            [
                'tone' => 'success',
                'front_eyebrow' => 'Stewardship',
                'front_title' => 'Can antibiotics narrow later?',
                'front_body' => 'What should happen once cultures and susceptibilities clarify the picture?',
                'back_eyebrow' => 'Answer',
                'back_title' => 'Yes, de-escalate or shorten when appropriate',
                'back_body' => 'Adequate source control and microbiology should push the regimen toward narrower, shorter therapy when safe.',
            ],
        ],
        'pearl' => 'The second day of sepsis care should look more precise than the first day, not just more exhausted.',
    ],
    [
        'nav_title' => 'Recovery',
        'title_html' => '<i class="fas fa-hospital-user text-emerald-100"></i> Recovery and Follow-Up',
        'subtitle' => 'Sepsis care does not end at survival',
        'heading_html' => '<i class="fas fa-route"></i> Think beyond discharge',
        'content_html' => 'Sepsis survivors often leave the hospital with physical weakness, cognitive deficits, anxiety, depression, or recurrent care needs. The Surviving Sepsis Campaign guidance emphasizes post-hospital follow-up, rehabilitation, mental-health support, medication reconciliation, and discharge planning that patients and families can realistically follow.',
        'extra_html' => <<<'HTML'
<div class="grid-3 mt-6">
    <div class="card">
        <h3 style="font-weight: 700; margin-bottom: 0.75rem;">Physical</h3>
        <p>Weakness, fatigue, breathlessness, and reduced exercise tolerance can persist for months.</p>
    </div>
    <div class="card">
        <h3 style="font-weight: 700; margin-bottom: 0.75rem;">Cognitive</h3>
        <p>Concentration, memory, and processing difficulties are common after critical illness.</p>
    </div>
    <div class="card">
        <h3 style="font-weight: 700; margin-bottom: 0.75rem;">Psychological</h3>
        <p>Anxiety, depression, and post-traumatic stress symptoms deserve active follow-up, not passive hope.</p>
    </div>
</div>
HTML,
        'pearl' => 'A patient who survives sepsis still needs a plan for what recovery will demand after discharge.',
    ],
];

$quizData = [
    [
        'q' => 'Which statement best reflects how qSOFA should be used in adult sepsis care?',
        'opts' => [
            'A' => 'It is the sole screening test needed to exclude sepsis',
            'B' => 'It is useful for risk stratification but should not be used alone to diagnose or exclude sepsis',
            'C' => 'It replaces lactate and organ dysfunction assessment',
            'D' => 'It should only be applied after ICU admission',
        ],
        'ans' => 'B',
        'exp' => 'qSOFA can highlight higher-risk patients, but current guidance does not support using it as the sole screening or exclusion tool.',
    ],
    [
        'q' => 'For septic shock or sepsis-induced hypoperfusion, what is the common initial crystalloid target used in early resuscitation?',
        'opts' => [
            'A' => '10 mL/kg',
            'B' => '20 mL/kg',
            'C' => '30 mL/kg',
            'D' => '50 mL/kg',
        ],
        'ans' => 'C',
        'exp' => 'A 30 mL/kg crystalloid starting target remains a common early approach for septic shock or hypoperfusion, followed by dynamic reassessment.',
    ],
    [
        'q' => 'Which vasopressor is first-line for adult septic shock according to the current Surviving Sepsis Campaign guidance?',
        'opts' => [
            'A' => 'Dopamine',
            'B' => 'Epinephrine',
            'C' => 'Phenylephrine',
            'D' => 'Norepinephrine',
        ],
        'ans' => 'D',
        'exp' => 'The 2021 Surviving Sepsis Campaign adult guidelines recommend norepinephrine as the first-line vasopressor for adult septic shock.',
    ],
    [
        'q' => 'What is the best description of source control in sepsis?',
        'opts' => [
            'A' => 'Waiting for cultures to return before any intervention',
            'B' => 'Narrowing antibiotics after 24 hours',
            'C' => 'Removing, draining, or debriding the infectious focus as soon as feasible',
            'D' => 'Using steroids before fluids',
        ],
        'ans' => 'C',
        'exp' => 'Source control means eliminating the focus of infection, such as draining an abscess, removing an infected line, or relieving obstruction.',
    ],
    [
        'q' => 'At what glucose threshold do the 2021 Surviving Sepsis Campaign adult guidelines recommend starting insulin therapy in sepsis or septic shock?',
        'opts' => [
            'A' => '140 mg/dL',
            'B' => '160 mg/dL',
            'C' => '180 mg/dL',
            'D' => '220 mg/dL',
        ],
        'ans' => 'C',
        'exp' => 'The adult guidelines recommend initiating insulin therapy at a glucose level of 180 mg/dL or higher.',
    ],
];

$courseConfig = [
    'title' => 'Acute Sepsis Management',
    'subtitle' => 'Recognition, Resuscitation, Source Control, and Recovery',
    'author' => 'AAliMD',
    'year' => '2026',
    'theme' => 'theme-sepsis.css',
    'estimated_minutes' => 21,
    'hero' => [
        'icon' => 'fas fa-exclamation-triangle',
        'section_icon' => 'fas fa-siren-on',
        'headline' => 'Emergency Department Sepsis Care Built Around the First Critical Hours',
        'body_html' => 'This course translates sepsis care into emergency workflow: recognize organ dysfunction early, time antibiotics appropriately, use fluids and vasopressors with repeated reassessment, and never let source control or post-sepsis recovery planning become afterthoughts.',
        'stats' => [
            ['icon' => 'fas fa-book-open', 'title' => count($sepsisSlides) . ' Learning Slides', 'text' => 'Recognition, resuscitation, source control, complications, and follow-up'],
            ['icon' => 'fas fa-brain', 'title' => count($quizData) . ' Quiz Questions', 'text' => 'High-yield recall before completion'],
            ['icon' => 'fas fa-stopwatch', 'title' => 'First-Hour Focus', 'text' => 'Antimicrobials, perfusion, and escalation pathways that cannot drift'],
        ],
        'callout_icon' => 'fas fa-clock',
        'callout_title' => 'Core ED Theme',
        'callout_tone' => 'danger',
        'callout_body_html' => 'In sepsis, minutes matter twice: once when organ dysfunction begins, and again when the team finally realizes it.',
    ],
    'objectives' => [
        [
            'title' => 'Recognition Goals',
            'icon' => 'fas fa-lightbulb',
            'tone' => 'warning',
            'items' => [
                'Identify sepsis and septic shock using clinical suspicion, lactate, and organ dysfunction rather than any single score alone',
                'Recognize who needs immediate antimicrobial and hemodynamic escalation',
                'Spot dangerous trends in perfusion before the patient fully crashes',
            ],
        ],
        [
            'title' => 'Management Goals',
            'icon' => 'fas fa-hand-holding-medical',
            'tone' => 'success',
            'items' => [
                'Apply a practical first-hour sepsis sequence for the emergency department',
                'Use crystalloids, vasopressors, and source control in the right order',
                'Plan monitoring, stewardship, and recovery rather than stopping at initial stabilization',
            ],
        ],
    ],
    'inline_style' => <<<'CSS'
.spx-interactive-block {
    margin-top: 1.5rem;
    border: 1px solid rgba(239, 68, 68, 0.12);
    background:
        radial-gradient(circle at top left, rgba(248, 113, 113, 0.16), transparent 42%),
        linear-gradient(145deg, rgba(255, 255, 255, 0.97), rgba(254, 242, 242, 0.94));
    border-radius: 24px;
    padding: 1.2rem;
    box-shadow: 0 20px 40px rgba(15, 23, 42, 0.08);
}

.spx-choice-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(180px, 1fr));
    gap: 0.85rem;
}

.spx-choice {
    display: flex;
    align-items: flex-start;
    gap: 0.85rem;
    width: 100%;
    border: 1px solid rgba(239, 68, 68, 0.16);
    border-radius: 18px;
    padding: 0.95rem 1rem;
    background: rgba(255, 255, 255, 0.88);
    color: var(--text-main);
    text-align: left;
    transition: transform 0.18s ease, box-shadow 0.18s ease, border-color 0.18s ease, background 0.18s ease;
}

.spx-choice:hover,
.spx-choice:focus-visible {
    transform: translateY(-2px);
    border-color: rgba(245, 158, 11, 0.34);
    box-shadow: 0 12px 24px rgba(239, 68, 68, 0.14);
    outline: none;
}

.spx-choice.is-active {
    background: linear-gradient(135deg, rgba(239, 68, 68, 0.14), rgba(245, 158, 11, 0.1));
    border-color: rgba(239, 68, 68, 0.38);
    box-shadow: 0 16px 30px rgba(239, 68, 68, 0.14);
}

.spx-choice-icon {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    width: 2.5rem;
    height: 2.5rem;
    border-radius: 999px;
    background: linear-gradient(135deg, rgba(239, 68, 68, 0.18), rgba(245, 158, 11, 0.14));
    color: #b45309;
    flex-shrink: 0;
}

.spx-choice-body {
    display: flex;
    flex-direction: column;
    gap: 0.18rem;
}

.spx-choice-body strong {
    font-size: 0.98rem;
    font-weight: 800;
}

.spx-choice-body span {
    font-size: 0.83rem;
    color: var(--text-muted);
}

.spx-detail-panel {
    margin-top: 1rem;
    border-radius: 20px;
    padding: 1rem 1.1rem;
    background: rgba(255, 255, 255, 0.82);
    border: 1px solid rgba(148, 163, 184, 0.2);
}

.spx-detail-panel h4 {
    margin: 0 0 0.55rem;
    font-size: 1rem;
    font-weight: 800;
    color: #991b1b;
}

.spx-detail-panel p {
    margin: 0;
    color: var(--text-main);
}

.spx-detail-panel ul {
    margin: 0.9rem 0 0;
    padding-left: 1.15rem;
}

.spx-detail-panel li + li {
    margin-top: 0.38rem;
}

body:is(html[data-theme="dark"], html.dark-mode, body.dark-mode, .dark-mode) .spx-interactive-block {
    border-color: rgba(248, 113, 113, 0.2);
    background:
        radial-gradient(circle at top left, rgba(239, 68, 68, 0.18), transparent 42%),
        linear-gradient(145deg, rgba(15, 23, 42, 0.96), rgba(30, 41, 59, 0.94));
    box-shadow: 0 22px 42px rgba(2, 6, 23, 0.34);
}

body:is(html[data-theme="dark"], html.dark-mode, body.dark-mode, .dark-mode) .spx-choice {
    background: rgba(15, 23, 42, 0.78);
    border-color: rgba(248, 113, 113, 0.22);
}

body:is(html[data-theme="dark"], html.dark-mode, body.dark-mode, .dark-mode) .spx-choice.is-active {
    background: linear-gradient(135deg, rgba(153, 27, 27, 0.34), rgba(180, 83, 9, 0.16));
    border-color: rgba(251, 146, 60, 0.3);
}

body:is(html[data-theme="dark"], html.dark-mode, body.dark-mode, .dark-mode) .spx-choice-icon {
    color: #fdba74;
    background: linear-gradient(135deg, rgba(239, 68, 68, 0.24), rgba(245, 158, 11, 0.18));
}

body:is(html[data-theme="dark"], html.dark-mode, body.dark-mode, .dark-mode) .spx-choice-body strong,
body:is(html[data-theme="dark"], html.dark-mode, body.dark-mode, .dark-mode) .spx-detail-panel h4,
body:is(html[data-theme="dark"], html.dark-mode, body.dark-mode, .dark-mode) .spx-detail-panel p,
body:is(html[data-theme="dark"], html.dark-mode, body.dark-mode, .dark-mode) .spx-detail-panel li {
    color: #e2e8f0;
}

body:is(html[data-theme="dark"], html.dark-mode, body.dark-mode, .dark-mode) .spx-choice-body span {
    color: #cbd5e1;
}

body:is(html[data-theme="dark"], html.dark-mode, body.dark-mode, .dark-mode) .spx-detail-panel {
    background: rgba(15, 23, 42, 0.74);
    border-color: rgba(248, 113, 113, 0.16);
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
        initChoiceBlock('[data-spx-recognition-root]', 'data-spx-recognition', 'data-spx-recognition-detail');
        initChoiceBlock('[data-spx-antibiotic-root]', 'data-spx-antibiotic', 'data-spx-antibiotic-detail');
        initChoiceBlock('[data-spx-fluid-root]', 'data-spx-fluid', 'data-spx-fluid-detail');
    });
})();
JS,
    'slides' => $sepsisSlides,
    'summary' => [
        'core_points' => [
            'Suspected infection plus organ dysfunction should trigger urgent sepsis thinking',
            'Antimicrobials should be immediate in shock or high-likelihood sepsis and not delayed by nonessential steps',
            'Crystalloids start resuscitation, but perfusion reassessment determines the next move',
            'Norepinephrine is the adult first-line vasopressor and source control remains non-negotiable',
        ],
        'pearl_points' => [
            'qSOFA helps risk stratify but should not rule sepsis out',
            'Culture first when feasible, but never at the cost of dangerous treatment delay',
            'By day two, antibiotics and goals should be narrower and smarter than day one',
            'Recovery planning is part of good sepsis care, not a separate project',
        ],
        'callout_html' => 'Use the five-question quiz to lock in the recognition, fluid, vasopressor, and stewardship decisions that drive real ED sepsis care.',
    ],
    'quiz' => $quizData,
    'references' => [
        [
            'title' => 'Primary Guidelines',
            'icon' => 'fas fa-file-medical',
            'tone' => 'primary',
            'items' => [
                [
                    'text' => 'Surviving Sepsis Campaign: International Guidelines for Management of Sepsis and Septic Shock 2021',
                    'url' => 'https://pubmed.ncbi.nlm.nih.gov/34605781/',
                ],
                [
                    'text' => 'SCCM Surviving Sepsis Campaign adult guidelines',
                    'url' => 'https://www.sccm.org/SurvivingSepsisCampaign/Guidelines/Adult-Patients',
                ],
                [
                    'text' => 'SCCM Surviving Sepsis Campaign pediatric guidelines',
                    'url' => 'https://www.sccm.org/SurvivingSepsisCampaign/Guidelines/Pediatric-Patients',
                ],
                [
                    'text' => 'Sepsis-3 consensus definitions (Singer et al., 2016)',
                    'url' => 'https://pubmed.ncbi.nlm.nih.gov/26903338/',
                ]
            ],
        ],
        [
            'title' => 'Practice Focus',
            'icon' => 'fas fa-stethoscope',
            'tone' => 'success',
            'items' => [
                [
                    'text' => 'Antimicrobials immediately in septic shock / high-likelihood sepsis (ideally within 1 hour)',
                    'url' => 'https://pubmed.ncbi.nlm.nih.gov/34605781/',
                ],
                [
                    'text' => 'At least 30 mL/kg crystalloid for sepsis-induced hypoperfusion; norepinephrine first-line pressor; initial MAP ~65 mm Hg',
                    'url' => 'https://pubmed.ncbi.nlm.nih.gov/34605781/',
                ]
            ],
        ],
    ],
    'completion_cards' => [
        [
            'icon' => 'fas fa-search',
            'title' => 'Recognition Skills',
            'text' => 'You can now identify higher-risk sepsis patterns faster and more consistently at the bedside.',
        ],
        [
            'icon' => 'fas fa-droplet',
            'title' => 'Resuscitation Skills',
            'text' => 'You have a cleaner sequence for antimicrobials, fluids, vasopressors, and source control.',
        ],
        [
            'icon' => 'fas fa-route',
            'title' => 'Recovery Thinking',
            'text' => 'You can connect ICU stabilization to stewardship, discharge planning, and post-sepsis recovery needs.',
        ],
    ],
    'completion_message' => 'You have successfully completed the Acute Sepsis Management course.',
];

require_once __DIR__ . '/../../includes/course_shell_renderer.php';
