<?php
/** @note PHP 8.4+ runtime target (EduBasic modernization) */
$soreThroatSlides = [
    [
        'nav_title' => 'Airway First',
        'title_html' => '<i class="fas fa-lungs text-cyan-100"></i> Most Sore Throats Are Benign, But The Dangerous Ones Are Airway Problems',
        'subtitle' => 'The first ED job is to separate routine pharyngitis from impending airway compromise',
        'heading_html' => '<i class="fas fa-triangle-exclamation"></i> Drooling, stridor, muffled voice, trismus, toxic appearance, and severe pain out of proportion change the room',
        'content_html' => 'The emergency approach to sore throat begins with airway assessment, not with deciding which oral antibiotic to prescribe. Most patients have viral pharyngitis, but a small group have epiglottitis, peritonsillar abscess, retropharyngeal or deep neck infection, or other processes that can obstruct the airway or progress rapidly. The first question is simple: is the patient handling secretions, phonating normally, and breathing comfortably?',
        'extra_html' => <<<'HTML'
<div class="grid-3 mt-6">
    <div class="icon-card">
        <i class="fas fa-head-side-cough"></i>
        <h3>Routine Pattern</h3>
        <p>Well appearing, no drooling, no stridor, and able to tolerate oral intake.</p>
    </div>
    <div class="icon-card">
        <i class="fas fa-triangle-exclamation"></i>
        <h3>Airway Warning</h3>
        <p>Drooling, tripod positioning, stridor, muffled voice, severe odynophagia, or rapidly worsening symptoms.</p>
    </div>
    <div class="icon-card">
        <i class="fas fa-user-doctor"></i>
        <h3>Move Early</h3>
        <p>Call for senior airway and ENT support early when the patient looks like an epiglottitis or deep-neck case.</p>
    </div>
</div>
HTML,
        'flashcards' => [
            [
                'tone' => 'danger',
                'front_eyebrow' => 'First move',
                'front_title' => 'What matters before a strep test?',
                'front_body' => 'Think ABCs, secretions, and voice.',
                'back_eyebrow' => 'Answer',
                'back_title' => 'Airway assessment',
                'back_body' => 'In the ED, the dangerous sore throat patient is identified by airway risk and deep-space infection clues before microbiology decisions.',
            ],
        ],
        'pearl' => 'A sore throat becomes an emergency when the airway, secretions, or neck spaces start to matter more than the pharynx itself.',
    ],
    [
        'nav_title' => 'Common vs Dangerous',
        'title_html' => '<i class="fas fa-sitemap text-blue-100"></i> Build A Fast Differential: Viral, GAS, PTA, Epiglottitis, Deep Neck',
        'subtitle' => 'Most sore throats are viral, but the dangerous minority have patterns worth memorizing',
        'heading_html' => '<i class="fas fa-filter"></i> Pattern recognition prevents overtreatment and also prevents missed airway disease',
        'content_html' => 'Viruses remain the most common cause of sore throat in all age groups. Group A streptococcal pharyngitis is the classic bacterial cause, especially when viral symptoms are absent. Peritonsillar abscess usually announces itself with unilateral pain, trismus, uvular deviation, and a muffled “hot potato” voice. Epiglottitis and deep neck infection stand apart because airway protection and escalation outrank routine pharyngitis management.',
        'extra_html' => <<<'HTML'
<div class="stx-interactive-block mt-6" data-stx-pattern-root>
    <div class="stx-choice-grid">
        <button type="button" class="stx-choice is-active" data-stx-pattern="viral">
            <span class="stx-choice-icon"><i class="fas fa-leaf"></i></span>
            <span class="stx-choice-body">
                <strong>Viral</strong>
                <span>Cough, coryza, conjunctivitis, ulcers.</span>
            </span>
        </button>
        <button type="button" class="stx-choice" data-stx-pattern="gas">
            <span class="stx-choice-icon"><i class="fas fa-vial"></i></span>
            <span class="stx-choice-body">
                <strong>GAS</strong>
                <span>Testing helps when viral features are absent.</span>
            </span>
        </button>
        <button type="button" class="stx-choice" data-stx-pattern="pta">
            <span class="stx-choice-icon"><i class="fas fa-circle"></i></span>
            <span class="stx-choice-body">
                <strong>PTA</strong>
                <span>Unilateral pain, trismus, muffled voice.</span>
            </span>
        </button>
        <button type="button" class="stx-choice" data-stx-pattern="airway">
            <span class="stx-choice-icon"><i class="fas fa-triangle-exclamation"></i></span>
            <span class="stx-choice-body">
                <strong>Airway Danger</strong>
                <span>Epiglottitis and deep-neck infection cues.</span>
            </span>
        </button>
    </div>
    <div class="stx-detail-panel">
        <div data-stx-pattern-detail="viral">
            <h4>Viral sore throat shape</h4>
            <p>Viral disease usually announces itself by bringing upper respiratory companions into the room rather than by acting like a focal neck-space emergency.</p>
            <ul>
                <li>Cough, rhinorrhea, conjunctivitis, or oral ulcers lower the value of GAS testing.</li>
                <li>Supportive care is usually the pathway.</li>
                <li>The exception is a patient who still looks toxic or airway-compromised.</li>
            </ul>
        </div>
        <div data-stx-pattern-detail="gas" hidden>
            <h4>When GAS becomes the right question</h4>
            <p>Think GAS when viral features fall away and the phenotype is fever, inflamed tonsils, tender anterior nodes, or palatal petechiae.</p>
            <ul>
                <li>Do not treat the score alone; use testing when it changes management.</li>
                <li>Adults and children are not handled identically after a negative RADT.</li>
                <li>A positive test should not distract from a simultaneous abscess pattern.</li>
            </ul>
        </div>
        <div data-stx-pattern-detail="pta" hidden>
            <h4>PTA is a drainage problem</h4>
            <p>Peritonsillar abscess usually stops looking like routine bilateral pharyngitis and starts looking asymmetric and trismus-heavy.</p>
            <ul>
                <li>Unilateral pain, uvular deviation, and muffled voice matter together.</li>
                <li>Oral antibiotics alone are often not enough.</li>
                <li>Escalate earlier when the exam is classic or worsening.</li>
            </ul>
        </div>
        <div data-stx-pattern-detail="airway" hidden>
            <h4>Airway danger changes the whole visit</h4>
            <p>Drooling, stridor, severe odynophagia out of proportion, tripod posture, and toxic appearance move the case out of routine pharyngitis logic.</p>
            <ul>
                <li>Protect the airway before chasing microbiology.</li>
                <li>Minimize provocative exam maneuvers when epiglottitis is on the table.</li>
                <li>ENT and senior airway help should happen early, not late.</li>
            </ul>
        </div>
    </div>
</div>
<div class="grid-2 mt-6">
    <div class="card">
        <h3 style="font-weight: 700; margin-bottom: 0.75rem;">Usually Lower Risk</h3>
        <ul class="space-y-2">
            <li>Viral pharyngitis with cough, rhinorrhea, conjunctivitis, or oral ulcers</li>
            <li>Uncomplicated GAS without airway warning signs</li>
            <li>Mild tonsillitis with preserved intake and reassuring exam</li>
        </ul>
    </div>
    <div class="card">
        <h3 style="font-weight: 700; margin-bottom: 0.75rem;">Higher Risk</h3>
        <ul class="space-y-2">
            <li>Peritonsillar abscess with trismus, unilateral swelling, and muffled voice</li>
            <li>Epiglottitis with drooling, tripod posture, and severe odynophagia</li>
            <li>Deep neck infection with neck swelling, torticollis, toxic appearance, or airway symptoms</li>
        </ul>
    </div>
</div>
HTML,
        'pearl' => 'The sore throat differential gets safer when we intentionally separate microbial questions from airway questions.',
    ],
    [
        'nav_title' => 'History and Exam',
        'title_html' => '<i class="fas fa-clipboard-list text-emerald-100"></i> Focused History And Exam',
        'subtitle' => 'Ask questions that separate viral disease, GAS, abscess, epiglottitis, and deep neck infection quickly',
        'heading_html' => '<i class="fas fa-stethoscope"></i> Secretions, voice, trismus, unilateral findings, and neck symptoms matter more than a generic throat score',
        'content_html' => 'A useful sore throat history asks about fever, cough, rhinorrhea, hoarseness, difficulty swallowing secretions, unilateral pain, ear pain, neck swelling, rash, vaccination status when relevant, and progression speed. The exam should document tonsillar appearance, exudate, palatal petechiae, uvular deviation, trismus, muffled voice, neck range of motion, and whether the patient can safely manage secretions. In a toxic or airway-compromised patient, keep the exam efficient and escalation-focused.',
        'extra_html' => <<<'HTML'
<div class="stx-interactive-block mt-6" data-stx-testing-root>
    <div class="stx-choice-grid stx-choice-grid--compact">
        <button type="button" class="stx-choice is-active" data-stx-testing="viral">
            <span class="stx-choice-icon"><i class="fas fa-ban"></i></span>
            <span class="stx-choice-body">
                <strong>Clear Viral Features</strong>
                <span>Usually no GAS testing.</span>
            </span>
        </button>
        <button type="button" class="stx-choice" data-stx-testing="test">
            <span class="stx-choice-icon"><i class="fas fa-vials"></i></span>
            <span class="stx-choice-body">
                <strong>Test Now</strong>
                <span>No viral features and antibiotics would change.</span>
            </span>
        </button>
        <button type="button" class="stx-choice" data-stx-testing="child">
            <span class="stx-choice-icon"><i class="fas fa-child"></i></span>
            <span class="stx-choice-body">
                <strong>Child Negative RADT</strong>
                <span>Back it up with culture.</span>
            </span>
        </button>
        <button type="button" class="stx-choice" data-stx-testing="adult">
            <span class="stx-choice-icon"><i class="fas fa-user"></i></span>
            <span class="stx-choice-body">
                <strong>Adult Negative RADT</strong>
                <span>Routine backup culture usually not needed.</span>
            </span>
        </button>
    </div>
    <div class="stx-detail-panel">
        <div data-stx-testing-detail="viral">
            <h4>When testing adds little value</h4>
            <p>If the patient clearly looks viral, the safest move is usually to avoid unnecessary testing and unnecessary antibiotics.</p>
            <ul>
                <li>Cough, rhinorrhea, conjunctivitis, oral ulcers, or hoarseness lower GAS likelihood.</li>
                <li>Symptom care and return precautions are usually enough.</li>
                <li>Re-escalate only if the airway pattern stops feeling routine.</li>
            </ul>
        </div>
        <div data-stx-testing-detail="test" hidden>
            <h4>When testing is worth doing</h4>
            <p>Use RADT or throat culture when the syndrome fits GAS and the result will drive antibiotic decisions.</p>
            <ul>
                <li>Absence of viral features matters more than sore throat alone.</li>
                <li>Testing replaces guesswork; it does not replace airway assessment.</li>
                <li>Document why you thought GAS was plausible.</li>
            </ul>
        </div>
        <div data-stx-testing-detail="child" hidden>
            <h4>Children need a more cautious negative-test pathway</h4>
            <p>In children older than 3 years, a negative RADT usually needs backup throat culture because missed GAS has downstream consequences.</p>
            <ul>
                <li>Do not stop at a negative RADT when the guideline says culture matters.</li>
                <li>Make follow-up and result communication clear.</li>
                <li>Keep the microbiology path separate from airway triage.</li>
            </ul>
        </div>
        <div data-stx-testing-detail="adult" hidden>
            <h4>Adults are different after a negative RADT</h4>
            <p>Routine backup culture is generally not required in adolescents and adults after a negative RADT when the visit really is uncomplicated pharyngitis.</p>
            <ul>
                <li>That does not apply when the patient actually looks like PTA or epiglottitis.</li>
                <li>Use supportive care and clear return precautions.</li>
                <li>Avoid reflex antibiotics for diagnostic discomfort.</li>
            </ul>
        </div>
    </div>
</div>
<div class="grid-2 mt-6">
    <div class="card">
        <h3 style="font-weight: 700; margin-bottom: 0.75rem;">Helpful Questions</h3>
        <ul class="space-y-2">
            <li>Cough, rhinorrhea, conjunctivitis, or oral ulcers?</li>
            <li>Unilateral pain, trismus, drooling, or muffled voice?</li>
            <li>Neck swelling, severe odynophagia, or breathing difficulty?</li>
            <li>Recent sick contacts, recurrent tonsillitis, or immunocompromise?</li>
        </ul>
    </div>
    <div class="card">
        <h3 style="font-weight: 700; margin-bottom: 0.75rem;">Exam Priorities</h3>
        <ul class="space-y-2">
            <li>Airway, voice, and secretion handling</li>
            <li>Pharyngeal erythema, exudates, palatal petechiae</li>
            <li>Trismus, uvular deviation, asymmetric peritonsillar bulge</li>
            <li>Neck tenderness, swelling, and ROM limitation</li>
        </ul>
    </div>
</div>
HTML,
        'pearl' => 'If you document secretion tolerance, voice quality, and trismus, your sore throat note is already much safer.',
    ],
    [
        'nav_title' => 'GAS Testing',
        'title_html' => '<i class="fas fa-vials text-violet-100"></i> Test For GAS When The Pattern Fits, Not When The Patient Looks Viral',
        'subtitle' => 'Clear viral features lower the value of strep testing dramatically',
        'heading_html' => '<i class="fas fa-magnifying-glass"></i> CDC guidance still supports a symptom-driven testing strategy',
        'content_html' => 'Patients with clear viral features such as cough, rhinorrhea, hoarseness, oral ulcers, or conjunctivitis usually do not need testing for group A strep. When viral features are absent, clinical exam alone cannot reliably distinguish viral from GAS pharyngitis, so RADT or throat culture becomes the diagnostic path. In children older than 3 years, a negative RADT should be backed up by throat culture. In adolescents and adults, routine culture after a negative RADT is generally not required.',
        'extra_html' => <<<'HTML'
<div class="stx-interactive-block mt-6" data-stx-danger-root>
    <div class="stx-choice-grid">
        <button type="button" class="stx-choice is-active" data-stx-danger="pta">
            <span class="stx-choice-icon"><i class="fas fa-circle"></i></span>
            <span class="stx-choice-body">
                <strong>PTA</strong>
                <span>Drainage and asymmetry problem.</span>
            </span>
        </button>
        <button type="button" class="stx-choice" data-stx-danger="deepneck">
            <span class="stx-choice-icon"><i class="fas fa-user-doctor"></i></span>
            <span class="stx-choice-body">
                <strong>Deep Neck</strong>
                <span>Spread beyond the tonsil changes the room.</span>
            </span>
        </button>
        <button type="button" class="stx-choice" data-stx-danger="imaging">
            <span class="stx-choice-icon"><i class="fas fa-x-ray"></i></span>
            <span class="stx-choice-body">
                <strong>Imaging</strong>
                <span>Useful when the exam is equivocal or spread is suspected.</span>
            </span>
        </button>
        <button type="button" class="stx-choice" data-stx-danger="airway">
            <span class="stx-choice-icon"><i class="fas fa-lungs"></i></span>
            <span class="stx-choice-body">
                <strong>Airway Escalation</strong>
                <span>Do not let a throat complaint become a late airway call.</span>
            </span>
        </button>
    </div>
    <div class="stx-detail-panel">
        <div data-stx-danger-detail="pta">
            <h4>PTA pattern</h4>
            <p>Peritonsillar abscess is the bedside picture of asymmetry, trismus, uvular shift, and a muffled voice that no longer fits simple pharyngitis.</p>
            <ul>
                <li>Think drainage, pain control, and escalation.</li>
                <li>Do not let a positive strep test explain away the abscess signs.</li>
                <li>Swallowing difficulty and worsening asymmetry should move the visit faster.</li>
            </ul>
        </div>
        <div data-stx-danger-detail="deepneck" hidden>
            <h4>Deep neck infection pattern</h4>
            <p>Neck swelling, torticollis, reduced neck ROM, toxic appearance, and airway symptoms are clues that the infection may be outside the peritonsillar space.</p>
            <ul>
                <li>These patients often need CT, IV antibiotics, and specialist input.</li>
                <li>Airway risk can evolve even when the oropharynx is unimpressive.</li>
                <li>Disposition should lean toward observation or admission when uncertainty is high.</li>
            </ul>
        </div>
        <div data-stx-danger-detail="imaging" hidden>
            <h4>When imaging adds value</h4>
            <p>Imaging is especially helpful when the exam is not classic, the swelling may be deeper, or the team needs a better map before drainage or transfer.</p>
            <ul>
                <li>Use CT when deep-space spread is a real concern.</li>
                <li>Do not send an unstable airway patient to imaging before escalation.</li>
                <li>Imaging should clarify uncertainty, not delay obvious abscess care.</li>
            </ul>
        </div>
        <div data-stx-danger-detail="airway" hidden>
            <h4>When the airway outranks the throat</h4>
            <p>Drooling, stridor, progressive voice change, secretion intolerance, and respiratory effort are the signs that routine ENT timing may be too slow.</p>
            <ul>
                <li>Call early when the patient might deteriorate during transport or exam.</li>
                <li>Keep the patient calm and avoid aggressive oropharyngeal manipulation.</li>
                <li>Treat airway risk as the headline problem.</li>
            </ul>
        </div>
    </div>
</div>
<div class="grid-2 mt-6">
    <div class="card">
        <h3 style="font-weight: 700; margin-bottom: 0.75rem;">Do Test When</h3>
        <ul class="space-y-2">
            <li>Viral features are absent</li>
            <li>Fever, tonsillar inflammation, anterior cervical nodes, or palatal petechiae raise GAS suspicion</li>
            <li>The result will change antibiotic decisions</li>
        </ul>
    </div>
    <div class="card">
        <h3 style="font-weight: 700; margin-bottom: 0.75rem;">Do Not Test When</h3>
        <ul class="space-y-2">
            <li>The syndrome is clearly viral</li>
            <li>The real issue is abscess or airway compromise rather than simple pharyngitis</li>
            <li>The patient needs imaging, drainage, or airway escalation more than microbiology</li>
        </ul>
    </div>
</div>
HTML,
        'micro_check' => [
            'tone' => 'primary',
            'eyebrow' => 'Testing check',
            'title' => 'Quick Strep Testing Decision',
            'prompt' => 'Which patient is least likely to need GAS testing?',
            'options' => [
                'A' => 'Sore throat with cough, rhinorrhea, and conjunctivitis',
                'B' => 'Fever, tonsillar exudate, and no viral symptoms',
                'C' => 'Teenager with palatal petechiae and tender anterior nodes',
                'D' => 'Child with sore throat and absent cough',
            ],
            'answer' => 'A',
            'explanation' => 'Clear viral symptoms make GAS testing unnecessary in most patients.',
            'success_message' => 'Correct. Viral-pattern sore throat usually does not need strep testing.',
            'failure_message' => 'Look for the patient whose symptom cluster already strongly suggests a viral cause.',
        ],
        'pearl' => 'Good sore throat testing starts by deciding whether the throat looks viral before it looks bacterial.',
    ],
    [
        'nav_title' => 'Viral and GAS Care',
        'title_html' => '<i class="fas fa-pills text-lime-100"></i> Treat Viral And GAS Pharyngitis Differently, But Keep Both Uncomplicated Pathways Simple',
        'subtitle' => 'Avoid antibiotics for viral disease and use narrow, proven therapy for confirmed GAS',
        'heading_html' => '<i class="fas fa-prescription-bottle-medical"></i> The goal is symptom relief plus antibiotic stewardship',
        'content_html' => 'Viral pharyngitis is treated supportively with hydration, analgesics, and return precautions. Confirmed GAS pharyngitis should be treated with antibiotics, and penicillin or amoxicillin remains first-line therapy. Antibiotics shorten symptoms modestly, reduce transmission, and lower the risk of suppurative complications and acute rheumatic fever. The key is to confirm or strongly justify GAS before prescribing rather than treating every exudative throat empirically.',
        'extra_html' => <<<'HTML'
<div class="grid-2 mt-6">
    <div class="card">
        <h3 style="font-weight: 700; margin-bottom: 0.75rem;">Supportive Viral Care</h3>
        <ul class="space-y-2">
            <li>Analgesia and hydration</li>
            <li>Shared expectation that antibiotics are not helpful</li>
            <li>Return if airway symptoms, unilateral swelling, or worsening systemic illness develop</li>
        </ul>
    </div>
    <div class="card">
        <h3 style="font-weight: 700; margin-bottom: 0.75rem;">Confirmed GAS Care</h3>
        <ul class="space-y-2">
            <li>Penicillin or amoxicillin remains first-line</li>
            <li>Use allergy-appropriate alternatives when needed</li>
            <li>Do not let a positive test distract from a simultaneous abscess or airway problem</li>
        </ul>
    </div>
</div>
HTML,
        'flashcards' => [
            [
                'tone' => 'success',
                'front_eyebrow' => 'GAS treatment',
                'front_title' => 'First-line antibiotics',
                'front_body' => 'What remains first-line for confirmed group A strep pharyngitis?',
                'back_eyebrow' => 'Answer',
                'back_title' => 'Penicillin or amoxicillin',
                'back_body' => 'CDC guidance continues to list penicillin or amoxicillin as first-line therapy for confirmed GAS pharyngitis.',
            ],
        ],
        'pearl' => 'The safest antibiotic for sore throat is the one backed by a real bacterial pathway, not by diagnostic uncertainty.',
    ],
    [
        'nav_title' => 'PTA and Deep Neck',
        'title_html' => '<i class="fas fa-circle text-amber-100"></i> Peritonsillar Abscess And Deep Neck Infection Need More Than Oral Antibiotics',
        'subtitle' => 'Look for asymmetry, trismus, uvular deviation, muffled voice, and neck extension of disease',
        'heading_html' => '<i class="fas fa-syringe"></i> These are drainage and airway problems, not routine pharyngitis',
        'content_html' => 'Peritonsillar abscess typically presents with unilateral throat pain, muffled voice, trismus, uvular deviation, and asymmetric peritonsillar fullness. Deep neck infection may extend beyond the tonsillar space, bringing neck swelling, torticollis, systemic illness, or airway symptoms. Drainage, imaging, and ENT involvement depend on severity, certainty of diagnosis, and concern for spread. When the exam is equivocal, imaging can be much more reliable than isolated bedside signs.',
        'extra_html' => <<<'HTML'
<div class="grid-2 mt-6">
    <div class="card" style="border-left: 4px solid var(--warning);">
        <h3 style="font-weight: 700; margin-bottom: 0.75rem;">PTA Clues</h3>
        <ul class="space-y-2">
            <li>Unilateral severe throat pain</li>
            <li>Trismus and “hot potato” voice</li>
            <li>Uvula pushed away from the affected side</li>
            <li>Peritonsillar swelling or fluctuance</li>
        </ul>
    </div>
    <div class="card" style="border-left: 4px solid var(--danger);">
        <h3 style="font-weight: 700; margin-bottom: 0.75rem;">Deep Neck / Escalate</h3>
        <ul class="space-y-2">
            <li>Neck swelling, toxic appearance, torticollis, or reduced neck ROM</li>
            <li>Respiratory symptoms or secretion intolerance</li>
            <li>Need for CT, drainage planning, and ENT or surgical escalation</li>
        </ul>
    </div>
</div>
HTML,
        'micro_check' => [
            'tone' => 'warning',
            'eyebrow' => 'Pattern check',
            'title' => 'Quick PTA Signal',
            'prompt' => 'Which presentation most strongly suggests peritonsillar abscess over uncomplicated pharyngitis?',
            'options' => [
                'A' => 'Diffuse mild sore throat with cough and coryza',
                'B' => 'Unilateral throat pain, trismus, uvular deviation, and muffled voice',
                'C' => 'Mild odynophagia after shouting',
                'D' => 'Conjunctivitis with rhinorrhea and hoarseness',
            ],
            'answer' => 'B',
            'explanation' => 'Trismus, asymmetric swelling, uvular deviation, and a muffled voice are classic PTA clues.',
            'success_message' => 'Correct. That is the abscess pattern that needs escalation.',
            'failure_message' => 'Look for unilateral pain plus trismus, muffled voice, and uvular deviation.',
        ],
        'flashcards' => [
            [
                'tone' => 'primary',
                'front_eyebrow' => 'Recall',
                'front_title' => 'PTA and Deep Neck',
                'front_body' => 'When should you stop thinking “routine pharyngitis”?',
                'back_eyebrow' => 'Pearl',
                'back_title' => 'Remember',
                'back_body' => 'If the sore throat becomes asymmetric, trismus-heavy, and voice-changing, stop thinking routine pharyngitis.',
            ],
        ],
        'pearl' => 'If the sore throat becomes asymmetric, trismus-heavy, and voice-changing, stop thinking routine pharyngitis.',
    ],
    [
        'nav_title' => 'Epiglottitis',
        'title_html' => '<i class="fas fa-fire text-red-100"></i> Epiglottitis Is An Airway Emergency Until Proven Otherwise',
        'subtitle' => 'Adults may still present without dramatic stridor, but drooling, severe odynophagia, and toxic appearance matter',
        'heading_html' => '<i class="fas fa-shield-heart"></i> The safest move is to avoid provoking the airway and escalate early',
        'content_html' => 'Adult epiglottitis is uncommon but potentially life-threatening. Severe sore throat out of proportion to the oropharyngeal exam, muffled voice, drooling, tripod positioning, stridor, or respiratory distress should trigger immediate airway-focused thinking. Keep the patient calm, minimize unnecessary manipulation, coordinate experienced airway support early, and treat it as an airway-centered infectious emergency rather than as routine pharyngitis.',
        'extra_html' => <<<'HTML'
<div class="grid-3 mt-6">
    <div class="card">
        <h3 style="font-weight: 700; margin-bottom: 0.75rem;">Red Flags</h3>
        <p style="margin: 0;">Drooling, stridor, tripod positioning, toxic appearance, rapidly progressive odynophagia.</p>
    </div>
    <div class="card">
        <h3 style="font-weight: 700; margin-bottom: 0.75rem;">Do Early</h3>
        <p style="margin: 0;">Airway planning, monitoring, and senior help.</p>
    </div>
    <div class="card">
        <h3 style="font-weight: 700; margin-bottom: 0.75rem;">Do Not Delay</h3>
        <p style="margin: 0;">Do not get distracted by throat-swab logic when the airway is the real problem.</p>
    </div>
</div>
HTML,
        'flashcards' => [
            [
                'tone' => 'info',
                'front_eyebrow' => 'Recall',
                'front_title' => 'Epiglottitis',
                'front_body' => 'In epiglottitis, what matters more than microbiology?',
                'back_eyebrow' => 'Pearl',
                'back_title' => 'Remember',
                'back_body' => 'Epiglottitis is one of the few sore throat diagnoses where the airway strategy matters more than the exact microbiology in the first minutes.',
            ],
        ],
        'pearl' => 'Epiglottitis is one of the few sore throat diagnoses where the airway strategy matters more than the exact microbiology in the first minutes.',
    ],
    [
        'nav_title' => 'Disposition',
        'title_html' => '<i class="fas fa-door-open text-teal-100"></i> Safe Disposition Depends On Airway, Intake, Asymmetry, And Follow-Up',
        'subtitle' => 'The sore throat discharge question is really an airway-and-escalation question',
        'heading_html' => '<i class="fas fa-clipboard-check"></i> Patients go home safely only when dangerous pathways are genuinely off the table',
        'content_html' => 'Discharge is reasonable for patients with uncomplicated viral pharyngitis or confirmed GAS who have a reassuring airway, good oral intake, controlled pain, and reliable follow-up. Observe or escalate patients with trismus, asymmetric swelling, drooling, neck swelling, airway symptoms, immunocompromise, or uncertain diagnosis. The safest throat discharge is the one where we have intentionally ruled out abscess and airway disease, not just documented a red pharynx.',
        'extra_html' => <<<'HTML'
<div class="grid-2 mt-6">
    <div class="card" style="border-left: 4px solid var(--success);">
        <h3 style="font-weight: 700; margin-bottom: 0.75rem;">Safer Discharge Pattern</h3>
        <ul class="space-y-2">
            <li>No airway red flags or secretion issues</li>
            <li>No PTA, deep neck, or epiglottitis features</li>
            <li>Pain controlled and oral intake tolerated</li>
            <li>Reliable return precautions and follow-up</li>
        </ul>
    </div>
    <div class="card" style="border-left: 4px solid var(--danger);">
        <h3 style="font-weight: 700; margin-bottom: 0.75rem;">Admit / Escalate</h3>
        <ul class="space-y-2">
            <li>Drooling, stridor, airway concern, or worsening voice</li>
            <li>PTA or deep neck infection needing drainage or imaging</li>
            <li>Severe dehydration, immunocompromise, or toxic appearance</li>
            <li>Diagnostic uncertainty in a patient who may deteriorate</li>
        </ul>
    </div>
</div>
HTML,
        'flashcards' => [
            [
                'tone' => 'warning',
                'front_eyebrow' => 'Recall',
                'front_title' => 'Disposition',
                'front_body' => 'What question must you answer before sore-throat discharge?',
                'back_eyebrow' => 'Pearl',
                'back_title' => 'Remember',
                'back_body' => 'Sore throat is safest to discharge only after we answer the airway question, not just the antibiotic question.',
            ],
        ],
        'pearl' => 'Sore throat is safest to discharge only after we answer the airway question, not just the antibiotic question.',
    ],
];

$quizData = [
    [
        'q' => 'What is the first priority when evaluating a patient with sore throat in the ED?',
        'opts' => [
            'A' => 'Decide which antibiotic to prescribe',
            'B' => 'Assess airway, secretion tolerance, and signs of compromise',
            'C' => 'Calculate a Centor score before any exam',
            'D' => 'Order a viral panel for everyone',
        ],
        'ans' => 'B',
        'exp' => 'The first ED priority is airway and secretion assessment because dangerous sore throat diagnoses are airway-centered.',
    ],
    [
        'q' => 'Which patient is least likely to need GAS testing?',
        'opts' => [
            'A' => 'Patient with cough, rhinorrhea, and conjunctivitis',
            'B' => 'Patient with fever, exudate, and no viral symptoms',
            'C' => 'Patient with palatal petechiae and tender anterior nodes',
            'D' => 'Child with sore throat and absent cough',
        ],
        'ans' => 'A',
        'exp' => 'Clear viral features make GAS testing unnecessary in most patients.',
    ],
    [
        'q' => 'Which pattern most strongly suggests peritonsillar abscess?',
        'opts' => [
            'A' => 'Diffuse sore throat with cough and coryza',
            'B' => 'Unilateral throat pain, trismus, uvular deviation, and muffled voice',
            'C' => 'Mild irritation after a speech',
            'D' => 'Conjunctivitis with hoarseness',
        ],
        'ans' => 'B',
        'exp' => 'Trismus, unilateral pain, uvular deviation, and muffled voice are classic PTA clues.',
    ],
    [
        'q' => 'What remains first-line treatment for confirmed GAS pharyngitis?',
        'opts' => [
            'A' => 'Penicillin or amoxicillin',
            'B' => 'Routine broad-spectrum IV antibiotics',
            'C' => 'Antifungal therapy',
            'D' => 'No treatment is ever indicated',
        ],
        'ans' => 'A',
        'exp' => 'CDC guidance continues to recommend penicillin or amoxicillin as first-line treatment for confirmed GAS pharyngitis.',
    ],
    [
        'q' => 'Which sore throat patient most clearly needs immediate airway-focused escalation?',
        'opts' => [
            'A' => 'Well appearing patient with rhinorrhea and mild odynophagia',
            'B' => 'Patient with severe odynophagia, drooling, muffled voice, and stridor',
            'C' => 'Patient with positive RADT and improving pain',
            'D' => 'Patient with mild viral symptoms and normal intake',
        ],
        'ans' => 'B',
        'exp' => 'Drooling, muffled voice, stridor, and severe odynophagia are airway red flags for epiglottitis or deep-space infection.',
    ],
];

$courseConfig = [
    'title' => 'Sore Throat Management',
    'subtitle' => 'Emergency Airway Assessment, GAS Testing, Deep Neck Infection, and Safe Disposition',
    'author' => 'AAliMD',
    'year' => '2026',
    'theme' => 'theme-sore-throat.css',
    'estimated_minutes' => 20,
    'hero' => [
        'icon' => 'fas fa-head-side-cough',
        'section_icon' => 'fas fa-notes-medical',
        'headline' => 'A practical ED framework for separating routine pharyngitis from the throat infections that threaten the airway',
        'body_html' => 'This course focuses on emergency sore throat evaluation: airway-first triage, viral versus GAS pattern recognition, targeted GAS testing, uncomplicated treatment, peritonsillar abscess, adult epiglottitis, and the disposition decisions that keep dangerous throat disease from being missed.',
        'stats' => [
            ['icon' => 'fas fa-book-open', 'title' => count($soreThroatSlides) . ' Learning Slides', 'text' => 'From airway screen to discharge decisions'],
            ['icon' => 'fas fa-triangle-exclamation', 'title' => 'Airway First', 'text' => 'Epiglottitis, PTA, and deep neck infection red flags'],
            ['icon' => 'fas fa-clipboard-check', 'title' => count($quizData) . ' Quiz Questions', 'text' => 'Rapid retention check before completion'],
        ],
        'callout_icon' => 'fas fa-lungs',
        'callout_title' => 'Core ED Theme',
        'callout_tone' => 'danger',
        'callout_body_html' => 'Most sore throats are viral and low risk. The job is to find the minority with airway danger, deep-space infection, or an abscess that needs more than routine outpatient treatment.',
    ],
    'objectives' => [
        [
            'title' => 'Knowledge Goals',
            'icon' => 'fas fa-lightbulb',
            'tone' => 'warning',
            'items' => [
                'Separate viral pharyngitis, GAS pharyngitis, PTA, epiglottitis, and deep neck infection using bedside patterns',
                'Know when GAS testing is useful and when viral symptoms make testing unnecessary',
                'Recognize the airway red flags that should interrupt routine sore throat workflow',
            ],
        ],
        [
            'title' => 'Clinical Skills',
            'icon' => 'fas fa-hand-holding-medical',
            'tone' => 'success',
            'items' => [
                'Perform a focused sore throat history and exam that emphasizes secretion tolerance, voice, trismus, and neck findings',
                'Treat viral and confirmed GAS pharyngitis appropriately without overusing antibiotics',
                'Escalate PTA, epiglottitis, and deep neck infection earlier and more safely',
            ],
        ],
    ],
    'inline_style' => <<<'CSS'
.stx-interactive-block {
    margin-top: 1.5rem;
    border: 1px solid rgba(59, 130, 246, 0.14);
    background:
        radial-gradient(circle at top left, rgba(34, 211, 238, 0.18), transparent 42%),
        linear-gradient(145deg, rgba(255, 255, 255, 0.97), rgba(239, 246, 255, 0.94));
    border-radius: 24px;
    padding: 1.2rem;
    box-shadow: 0 20px 40px rgba(15, 23, 42, 0.08);
}

.stx-choice-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(180px, 1fr));
    gap: 0.85rem;
}

.stx-choice-grid--compact {
    grid-template-columns: repeat(auto-fit, minmax(190px, 1fr));
}

.stx-choice {
    display: flex;
    align-items: flex-start;
    gap: 0.85rem;
    width: 100%;
    border: 1px solid rgba(37, 99, 235, 0.16);
    border-radius: 18px;
    padding: 0.95rem 1rem;
    background: rgba(255, 255, 255, 0.88);
    color: var(--text-main);
    text-align: left;
    transition: transform 0.18s ease, box-shadow 0.18s ease, border-color 0.18s ease, background 0.18s ease;
}

.stx-choice:hover,
.stx-choice:focus-visible {
    transform: translateY(-2px);
    border-color: rgba(14, 165, 233, 0.42);
    box-shadow: 0 12px 24px rgba(14, 165, 233, 0.16);
    outline: none;
}

.stx-choice.is-active {
    background: linear-gradient(135deg, rgba(59, 130, 246, 0.16), rgba(34, 211, 238, 0.1));
    border-color: rgba(37, 99, 235, 0.42);
    box-shadow: 0 16px 30px rgba(14, 165, 233, 0.16);
}

.stx-choice-icon {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    width: 2.5rem;
    height: 2.5rem;
    border-radius: 999px;
    background: linear-gradient(135deg, rgba(59, 130, 246, 0.18), rgba(34, 211, 238, 0.14));
    color: #0f766e;
    flex-shrink: 0;
}

.stx-choice-body {
    display: flex;
    flex-direction: column;
    gap: 0.18rem;
}

.stx-choice-body strong {
    font-size: 0.98rem;
    font-weight: 800;
}

.stx-choice-body span {
    font-size: 0.83rem;
    color: var(--text-muted);
}

.stx-detail-panel {
    margin-top: 1rem;
    border-radius: 20px;
    padding: 1rem 1.1rem;
    background: rgba(255, 255, 255, 0.82);
    border: 1px solid rgba(148, 163, 184, 0.2);
}

.stx-detail-panel h4 {
    margin: 0 0 0.55rem;
    font-size: 1rem;
    font-weight: 800;
    color: #1e3a8a;
}

.stx-detail-panel p {
    margin: 0;
    color: var(--text-main);
}

.stx-detail-panel ul {
    margin: 0.9rem 0 0;
    padding-left: 1.15rem;
}

.stx-detail-panel li + li {
    margin-top: 0.38rem;
}

body:is(html[data-theme="dark"], html.dark-mode, body.dark-mode, .dark-mode) .stx-interactive-block {
    border-color: rgba(56, 189, 248, 0.2);
    background:
        radial-gradient(circle at top left, rgba(14, 165, 233, 0.16), transparent 42%),
        linear-gradient(145deg, rgba(15, 23, 42, 0.96), rgba(30, 41, 59, 0.94));
    box-shadow: 0 22px 42px rgba(2, 6, 23, 0.34);
}

body:is(html[data-theme="dark"], html.dark-mode, body.dark-mode, .dark-mode) .stx-choice {
    background: rgba(15, 23, 42, 0.78);
    border-color: rgba(56, 189, 248, 0.22);
}

body:is(html[data-theme="dark"], html.dark-mode, body.dark-mode, .dark-mode) .stx-choice.is-active {
    background: linear-gradient(135deg, rgba(37, 99, 235, 0.28), rgba(8, 145, 178, 0.16));
    border-color: rgba(34, 197, 94, 0.26);
}

body:is(html[data-theme="dark"], html.dark-mode, body.dark-mode, .dark-mode) .stx-choice-icon {
    color: #67e8f9;
    background: linear-gradient(135deg, rgba(59, 130, 246, 0.24), rgba(34, 211, 238, 0.18));
}

body:is(html[data-theme="dark"], html.dark-mode, body.dark-mode, .dark-mode) .stx-choice-body strong,
body:is(html[data-theme="dark"], html.dark-mode, body.dark-mode, .dark-mode) .stx-detail-panel h4,
body:is(html[data-theme="dark"], html.dark-mode, body.dark-mode, .dark-mode) .stx-detail-panel p,
body:is(html[data-theme="dark"], html.dark-mode, body.dark-mode, .dark-mode) .stx-detail-panel li {
    color: #e2e8f0;
}

body:is(html[data-theme="dark"], html.dark-mode, body.dark-mode, .dark-mode) .stx-choice-body span {
    color: #cbd5e1;
}

body:is(html[data-theme="dark"], html.dark-mode, body.dark-mode, .dark-mode) .stx-detail-panel {
    background: rgba(15, 23, 42, 0.74);
    border-color: rgba(56, 189, 248, 0.18);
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
        initChoiceBlock('[data-stx-pattern-root]', 'data-stx-pattern', 'data-stx-pattern-detail');
        initChoiceBlock('[data-stx-testing-root]', 'data-stx-testing', 'data-stx-testing-detail');
        initChoiceBlock('[data-stx-danger-root]', 'data-stx-danger', 'data-stx-danger-detail');
    });
})();
JS,
    'slides' => $soreThroatSlides,
    'summary' => [
        'core_points' => [
            'Airway and secretion tolerance come before strep logic in the ED sore throat patient',
            'Clear viral features make GAS testing unnecessary in most cases',
            'PTA and epiglottitis are pattern-recognition diagnoses that require escalation, not routine pharyngitis care',
            'Disposition depends on airway safety, asymmetry, intake, and diagnostic confidence',
        ],
        'pearl_points' => [
            'Drooling, stridor, and muffled voice are airway warnings until proven otherwise',
            'Unilateral pain plus trismus and uvular deviation should trigger PTA thinking',
            'Penicillin or amoxicillin remains first-line for confirmed GAS',
            'Do not let a positive strep test distract from an abscess or airway problem',
        ],
        'callout_html' => 'Use the quiz to lock in airway-first triage, viral-pattern GAS testing restraint, PTA recognition, first-line GAS therapy, and immediate escalation of the dangerous sore throat patient.',
    ],
    'quiz' => $quizData,
    'references' => [
        [
            'title' => 'Pharyngitis And GAS Guidance',
            'icon' => 'fas fa-virus',
            'tone' => 'primary',
            'items' => [
                [
                    'text' => 'CDC Clinical Guidance for Group A Streptococcal Pharyngitis',
                    'url' => 'https://www.cdc.gov/group-a-strep/hcp/clinical-guidance/strep-throat.html',
                ],
                [
                    'text' => 'IDSA Clinical Practice Guideline for Group A Streptococcal Pharyngitis',
                    'url' => 'https://pubmed.ncbi.nlm.nih.gov/23091044/',
                ],
            ],
        ],
        [
            'title' => 'Dangerous Sore Throat Pathways',
            'icon' => 'fas fa-triangle-exclamation',
            'tone' => 'warning',
            'items' => [
                [
                    'text' => 'Airway Management of Adult Epiglottitis: Systematic Review and Meta-analysis',
                    'url' => 'https://pubmed.ncbi.nlm.nih.gov/38230383/',
                ],
                [
                    'text' => 'Diagnosis of Peritonsillar Abscess: Prospective Study Comparing Clinical With CT Findings',
                    'url' => 'https://pubmed.ncbi.nlm.nih.gov/39857112/',
                ],
            ],
        ],
    ],
    'completion_cards' => [
        [
            'icon' => 'fas fa-book-medical',
            'title' => 'Knowledge Acquired',
            'text' => 'You reinforced the key bedside patterns that separate viral and GAS pharyngitis from airway-threatening throat disease.',
        ],
        [
            'icon' => 'fas fa-user-md',
            'title' => 'Clinical Skills',
            'text' => 'You improved your ability to assess the airway, choose testing wisely, and escalate PTA and epiglottitis safely.',
        ],
        [
            'icon' => 'fas fa-award',
            'title' => 'Operational Readiness',
            'text' => 'You now have a stronger quick-reference framework for the sore throat patients who can decompensate fast.',
        ],
    ],
    'completion_message' => 'You have successfully completed the Sore Throat Management course.',
];

require_once __DIR__ . '/../../includes/course_shell_renderer.php';
