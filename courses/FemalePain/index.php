<?php
/** @note PHP 8.4+ runtime target (EduBasic modernization) */
$femalePainSlides = [
    [
        'nav_title' => 'First 5 Minutes',
        'title_html' => '<i class="fas fa-triangle-exclamation text-rose-100"></i> Acute Pelvic Pain Starts With Instability And Pregnancy Status',
        'subtitle' => 'The first ED split is unstable versus stable, and pregnant versus not-yet-proven-not-pregnant',
        'heading_html' => '<i class="fas fa-stopwatch"></i> In acute pelvic pain, a pregnancy test is often as important as the vital signs',
        'content_html' => 'The emergency approach to acute pelvic pain begins with hemodynamics, bleeding severity, and pregnancy testing. Ectopic pregnancy, ovarian torsion, tubo-ovarian abscess, ruptured hemorrhagic cyst, appendicitis, renal colic, and bowel pathology can all present through the same doorway. In the unstable patient, the right question is not the perfect diagnosis but whether there is hemorrhage, sepsis, or ischemia that needs immediate escalation.',
        'extra_html' => <<<'HTML'
<div class="grid-3 mt-6">
    <div class="icon-card">
        <i class="fas fa-person-pregnant"></i>
        <h3>Pregnancy First</h3>
        <p>A pregnancy-capable patient with pelvic pain should be treated as pregnant until testing proves otherwise.</p>
    </div>
    <div class="icon-card">
        <i class="fas fa-droplet"></i>
        <h3>Instability Matters</h3>
        <p>Hypotension, syncope, pallor, and severe bleeding should raise immediate concern for rupture or hemorrhage.</p>
    </div>
    <div class="icon-card">
        <i class="fas fa-briefcase-medical"></i>
        <h3>Do Not Narrow Too Early</h3>
        <p>Gynecologic and nongynecologic surgical emergencies often overlap in early presentation.</p>
    </div>
</div>
<div class="fp-interactive-block mt-6" data-fp-triage-root>
    <div class="fp-choice-grid">
        <button type="button" class="fp-choice is-active" data-fp-triage="unstable">
            <span class="fp-choice-icon"><i class="fas fa-heart-pulse"></i></span>
            <span class="fp-choice-body">
                <strong>Unstable</strong>
                <span>Hypotension, syncope, pallor, or heavy bleeding means hemorrhage or sepsis first.</span>
            </span>
        </button>
        <button type="button" class="fp-choice" data-fp-triage="pregnancy">
            <span class="fp-choice-icon"><i class="fas fa-person-pregnant"></i></span>
            <span class="fp-choice-body">
                <strong>Pregnancy possible</strong>
                <span>Pregnancy changes the differential immediately, even before imaging is back.</span>
            </span>
        </button>
        <button type="button" class="fp-choice" data-fp-triage="infection">
            <span class="fp-choice-icon"><i class="fas fa-temperature-high"></i></span>
            <span class="fp-choice-body">
                <strong>Infection signal</strong>
                <span>Fever, discharge, or TOA concern push the visit toward antibiotics and escalation.</span>
            </span>
        </button>
    </div>
    <div class="fp-detail-panel">
        <div class="fp-detail is-visible" data-fp-triage-detail="unstable">
            <h3><i class="fas fa-triangle-exclamation"></i> Unstable branch</h3>
            <p>When the patient is unstable, the job is to decide whether this is hemorrhage, sepsis, or ischemia that needs immediate control. Do not wait for a polished diagnosis before acting.</p>
            <ul>
                <li>Resuscitation and consultant activation run in parallel</li>
                <li>Ruptured ectopic and severe hemorrhagic cyst remain high on the list</li>
                <li>Peritonitis or toxic appearance should slow any discharge thinking to zero</li>
            </ul>
        </div>
        <div class="fp-detail" data-fp-triage-detail="pregnancy" hidden>
            <h3><i class="fas fa-burst"></i> Pregnancy-first branch</h3>
            <p>A pregnancy-capable patient with pelvic pain is safest when we assume pregnancy is possible until testing proves otherwise. Ectopic logic should start before the room gets comfortable.</p>
            <ul>
                <li>Pregnancy test belongs in the first-minute bundle</li>
                <li>Positive test plus pain or bleeding pushes ectopic high immediately</li>
                <li>Ultrasound and follow-up strategy depend on pregnancy status from the start</li>
            </ul>
        </div>
        <div class="fp-detail" data-fp-triage-detail="infection" hidden>
            <h3><i class="fas fa-shield-virus"></i> Infection branch</h3>
            <p>Fever, discharge, cervical motion tenderness, or tubo-ovarian abscess concern should keep PID and pelvic infection active even when the presentation feels vague.</p>
            <ul>
                <li>TOA and severe PID can deteriorate fast</li>
                <li>Empiric treatment threshold should stay low in the right patient</li>
                <li>Oral intolerance, pregnancy, or severe illness strengthen admission logic</li>
            </ul>
        </div>
    </div>
</div>
HTML,
        'flashcards' => [
            [
                'tone' => 'danger',
                'front_eyebrow' => 'First move',
                'front_title' => 'Bedside test you should not delay',
                'front_body' => 'What test belongs in the first minutes of acute pelvic pain evaluation?',
                'back_eyebrow' => 'Answer',
                'back_title' => 'Pregnancy test',
                'back_body' => 'A positive pregnancy test instantly elevates ectopic pregnancy and changes imaging, consultation, and disposition decisions.',
            ],
        ],
        'pearl' => 'A reproductive-age pelvic pain patient is safest when we assume pregnancy is possible until proven otherwise.',
    ],
    [
        'nav_title' => 'Differential Map',
        'title_html' => '<i class="fas fa-sitemap text-pink-100"></i> Build The Differential Around The Red-Flag Pathways',
        'subtitle' => 'Ectopic pregnancy, torsion, PID/TOA, cyst rupture, and nongynecologic mimics should all stay visible early',
        'heading_html' => '<i class="fas fa-filter"></i> Pattern recognition helps us sort hemorrhage, infection, and ischemia fast',
        'content_html' => 'Acute pelvic pain in the ED is often a race between several time-sensitive diagnoses. Ectopic pregnancy becomes the hemorrhage pathway, ovarian torsion the ischemia pathway, and PID or tubo-ovarian abscess the infection pathway. Hemorrhagic cysts, endometriosis flares, fibroid degeneration, appendicitis, renal colic, and bowel disease remain important mimics. The distribution of pain, bleeding pattern, GI and GU symptoms, fever, and onset speed help narrow the path.',
        'extra_html' => <<<'HTML'
<div class="grid-2 mt-6">
    <div class="card">
        <h3 style="font-weight: 700; margin-bottom: 0.75rem;">High-Risk Gynecologic Causes</h3>
        <ul class="space-y-2">
            <li>Ectopic pregnancy</li>
            <li>Ovarian torsion</li>
            <li>PID and tubo-ovarian abscess</li>
            <li>Hemorrhagic or ruptured ovarian cyst</li>
        </ul>
    </div>
    <div class="card">
        <h3 style="font-weight: 700; margin-bottom: 0.75rem;">Important Mimics</h3>
        <ul class="space-y-2">
            <li>Appendicitis and bowel pathology</li>
            <li>Renal colic or UTI-related pain</li>
            <li>Early pregnancy loss or nongynecologic bleeding source</li>
            <li>Functional pain does not get to be the first assumption</li>
        </ul>
    </div>
</div>
<div class="fp-interactive-block mt-6" data-fp-pattern-root>
    <div class="fp-choice-grid">
        <button type="button" class="fp-choice is-active" data-fp-pattern="sudden">
            <span class="fp-choice-icon"><i class="fas fa-bolt"></i></span>
            <span class="fp-choice-body">
                <strong>Sudden onset</strong>
                <span>Torsion, rupture, or ectopic should rise quickly when the story is abrupt.</span>
            </span>
        </button>
        <button type="button" class="fp-choice" data-fp-pattern="gradual">
            <span class="fp-choice-icon"><i class="fas fa-clock"></i></span>
            <span class="fp-choice-body">
                <strong>Gradual onset</strong>
                <span>PID, endometriosis flare, or bowel/urinary processes often build more slowly.</span>
            </span>
        </button>
        <button type="button" class="fp-choice" data-fp-pattern="cyclic">
            <span class="fp-choice-icon"><i class="fas fa-arrows-rotate"></i></span>
            <span class="fp-choice-body">
                <strong>Cyclic / recurrent</strong>
                <span>Menstrual timing can help, but it should not falsely reassure you.</span>
            </span>
        </button>
        <button type="button" class="fp-choice" data-fp-pattern="nongyn">
            <span class="fp-choice-icon"><i class="fas fa-not-equal"></i></span>
            <span class="fp-choice-body">
                <strong>Non-gynecologic mimic</strong>
                <span>Appendicitis, renal colic, and bowel disease still come through this doorway.</span>
            </span>
        </button>
    </div>
    <div class="fp-detail-panel">
        <div class="fp-detail is-visible" data-fp-pattern-detail="sudden">
            <h3><i class="fas fa-hourglass-half"></i> Sudden-onset pathway</h3>
            <p>Sudden unilateral pelvic pain with nausea, syncope, or bleeding is the high-stakes branch where torsion, rupture, and ectopic compete. This is where time-sensitive diagnosis matters most.</p>
            <ul>
                <li>Torsion is the ovarian-ischemia pathway</li>
                <li>Positive pregnancy test plus abrupt pain keeps ectopic near the top</li>
                <li>Hemorrhagic or ruptured cyst remains common but should not be assumed too early</li>
            </ul>
        </div>
        <div class="fp-detail" data-fp-pattern-detail="gradual" hidden>
            <h3><i class="fas fa-list-check"></i> Gradual-onset pathway</h3>
            <p>Gradual diffuse pain, fever, discharge, or urinary and GI symptoms make PID, tubo-ovarian abscess, appendicitis, diverticulitis, and urinary causes more plausible.</p>
            <ul>
                <li>Infection clues matter more here</li>
                <li>Do not narrow to gynecologic disease too soon</li>
                <li>Progression over hours to days can help separate the path</li>
            </ul>
        </div>
        <div class="fp-detail" data-fp-pattern-detail="cyclic" hidden>
            <h3><i class="fas fa-calendar-days"></i> Cyclic or recurrent pattern</h3>
            <p>Cyclic pain points toward dysmenorrhea, ovulation pain, endometriosis, or fibroid-related symptoms, but a familiar pattern should not excuse ignoring new severity or red flags.</p>
            <ul>
                <li>New intensity or bleeding pattern still changes the visit</li>
                <li>Endometriosis flares can still coexist with another acute problem</li>
                <li>Reassurance only counts when instability and pregnancy are addressed</li>
            </ul>
        </div>
        <div class="fp-detail" data-fp-pattern-detail="nongyn" hidden>
            <h3><i class="fas fa-stethoscope"></i> Non-gynecologic mimic pathway</h3>
            <p>Appendicitis, renal colic, urinary retention, diverticulitis, bowel pathology, and even abdominal wall pain can look like pelvic disease in the first pass.</p>
            <ul>
                <li>GI and GU symptoms should shape the differential early</li>
                <li>CT becomes more useful when the pelvis is not the full story</li>
                <li>Functional pain should never be the first assumption in an ED pelvic pain visit</li>
            </ul>
        </div>
    </div>
</div>
HTML,
        'pearl' => 'The differential gets safer when we organize it by what kills the ovary, ruptures the tube, or seeds the pelvis with infection.',
    ],
    [
        'nav_title' => 'History and Exam',
        'title_html' => '<i class="fas fa-clipboard-list text-emerald-100"></i> History And Exam Should Look For Rupture, Torsion, Infection, And Pregnancy',
        'subtitle' => 'Onset, bleeding, GI symptoms, discharge, syncope, and unilateral findings are the high-yield pieces',
        'heading_html' => '<i class="fas fa-stethoscope"></i> Acute pelvic pain becomes clearer when we ask the questions that change imaging and consult timing',
        'content_html' => 'The history should capture onset speed, unilateral versus diffuse pain, vaginal bleeding, last menstrual period, pregnancy possibility, syncope, shoulder pain, fever, discharge, STI risk, nausea and vomiting, urinary symptoms, and prior cyst or torsion history. The exam should focus on hemodynamics, abdominal tenderness, peritonitis, adnexal or cervical motion tenderness, discharge, and whether the patient can tolerate the exam safely. Pelvic exam can help, but it is one piece of the decision, not the whole decision.',
        'extra_html' => <<<'HTML'
<div class="grid-2 mt-6">
    <div class="card">
        <h3 style="font-weight: 700; margin-bottom: 0.75rem;">History Questions That Matter</h3>
        <ul class="space-y-2">
            <li>Sudden unilateral pain or gradual diffuse pain?</li>
            <li>Vaginal bleeding, missed period, or pregnancy concern?</li>
            <li>Fever, discharge, dyspareunia, or STI exposure?</li>
            <li>Nausea, vomiting, syncope, or shoulder-tip pain?</li>
        </ul>
    </div>
    <div class="card">
        <h3 style="font-weight: 700; margin-bottom: 0.75rem;">Exam Priorities</h3>
        <ul class="space-y-2">
            <li>Shock signs or significant bleeding</li>
            <li>Peritoneal tenderness or rebound</li>
            <li>Adnexal tenderness or mass</li>
            <li>Cervical motion tenderness, discharge, or pelvic infection clues</li>
        </ul>
    </div>
</div>
HTML,
        'flashcards' => [
            [
                'tone' => 'primary',
                'front_eyebrow' => 'Recall',
                'front_title' => 'History and Exam',
                'front_body' => 'What history and exam steps keep pelvic pain workups safe?',
                'back_eyebrow' => 'Pearl',
                'back_title' => 'Remember',
                'back_body' => 'Pelvic pain history is most useful when it is built to expose ectopic, torsion, or PID rather than to prove a vague diagnosis.',
            ],
        ],
        'pearl' => 'Pelvic pain history is most useful when it is built to expose ectopic, torsion, or PID rather than to prove a vague diagnosis.',
    ],
    [
        'nav_title' => 'Ectopic Pathway',
        'title_html' => '<i class="fas fa-person-pregnant text-red-100"></i> Ectopic Pregnancy Is The First Pregnancy-Centered Emergency To Exclude',
        'subtitle' => 'Pain, bleeding, and positive pregnancy testing should trigger ectopic logic immediately',
        'heading_html' => '<i class="fas fa-burst"></i> Rupture is the disaster pathway, but stable ectopic still needs urgent control',
        'content_html' => 'Any pregnancy-capable patient with pelvic pain or bleeding deserves ectopic pregnancy consideration until the pregnancy location is proven. Unstable patients with suspected rupture need immediate resuscitation and surgical escalation. Stable patients move through quantitative hCG, pelvic ultrasound, and serial follow-up logic when the diagnosis is not yet definitive. A positive test with no intrauterine pregnancy is not something to dismiss casually in the ED.',
        'extra_html' => <<<'HTML'
<div class="grid-3 mt-6">
    <div class="card" style="border-top: 4px solid var(--danger);">
        <h3 style="font-weight: 700; margin-bottom: 0.75rem;">Rupture Clues</h3>
        <p style="margin: 0;">Syncope, hypotension, shoulder pain, peritonitis, heavy bleeding, or hemoperitoneum concern.</p>
    </div>
    <div class="card" style="border-top: 4px solid var(--warning);">
        <h3 style="font-weight: 700; margin-bottom: 0.75rem;">Stable Workup</h3>
        <p style="margin: 0;">Quantitative hCG plus transabdominal and transvaginal ultrasound guide the next step.</p>
    </div>
    <div class="card" style="border-top: 4px solid var(--success);">
        <h3 style="font-weight: 700; margin-bottom: 0.75rem;">Definitive Path</h3>
        <p style="margin: 0;">Management depends on symptoms, stability, location certainty, and follow-up reliability.</p>
    </div>
</div>
HTML,
        'micro_check' => [
            'tone' => 'danger',
            'eyebrow' => 'Pregnancy check',
            'title' => 'Quick Ectopic Signal',
            'prompt' => 'Which acute pelvic pain story should push ectopic pregnancy to the top of the ED differential?',
            'options' => [
                'A' => 'Diffuse chronic pain with negative pregnancy test',
                'B' => 'Positive pregnancy test, pelvic pain, vaginal bleeding, and syncope',
                'C' => 'Gradual urinary frequency only',
                'D' => 'Stable constipation without bleeding',
            ],
            'answer' => 'B',
            'explanation' => 'Positive pregnancy testing with pelvic pain and bleeding is already ectopic territory, and syncope raises rupture concern.',
            'success_message' => 'Correct. That patient needs rupture-aware ectopic escalation.',
            'failure_message' => 'Look for the pregnancy-associated pain-and-bleeding pattern, especially when syncope or instability is present.',
        ],
        'flashcards' => [
            [
                'tone' => 'info',
                'front_eyebrow' => 'Recall',
                'front_title' => 'Ectopic Pathway',
                'front_body' => 'What does a positive pregnancy test do to pelvic pain risk?',
                'back_eyebrow' => 'Pearl',
                'back_title' => 'Remember',
                'back_body' => 'A positive pregnancy test turns pelvic pain into an ectopic problem until proven otherwise.',
            ],
        ],
        'pearl' => 'A positive pregnancy test turns pelvic pain into an ectopic problem until proven otherwise.',
    ],
    [
        'nav_title' => 'Torsion Pathway',
        'title_html' => '<i class="fas fa-rotate-right text-amber-100"></i> Ovarian Torsion Is A Time-Sensitive Ischemic Emergency',
        'subtitle' => 'Sudden unilateral pain with nausea or vomiting should keep torsion high even when imaging is imperfect',
        'heading_html' => '<i class="fas fa-hourglass-half"></i> The ovary is at risk while the team is still debating the scan',
        'content_html' => 'Ovarian torsion typically presents with sudden unilateral pelvic pain, often with nausea and vomiting. Ultrasound with Doppler is the usual first imaging test, but neither clinical findings nor Doppler flow alone can reliably rule torsion out. Torsion remains a surgical diagnosis, and when suspicion is real, timely gynecologic consultation matters more than false reassurance from a partially normal scan.',
        'extra_html' => <<<'HTML'
<div class="grid-2 mt-6">
    <div class="card">
        <h3 style="font-weight: 700; margin-bottom: 0.75rem;">Typical Pattern</h3>
        <ul class="space-y-2">
            <li>Sudden unilateral pelvic pain</li>
            <li>Nausea and vomiting are common</li>
            <li>Adnexal mass may be present but is not required</li>
            <li>Intermittent pain does not make torsion safe</li>
        </ul>
    </div>
    <div class="card">
        <h3 style="font-weight: 700; margin-bottom: 0.75rem;">Management Themes</h3>
        <ul class="space-y-2">
            <li>Ultrasound with Doppler is the usual first study</li>
            <li>Doppler flow alone should not drive discharge decisions</li>
            <li>Timely gynecologic surgery preserves ovarian function</li>
        </ul>
    </div>
</div>
HTML,
        'flashcards' => [
            [
                'tone' => 'warning',
                'front_eyebrow' => 'Torsion pearl',
                'front_title' => 'Can normal Doppler exclude torsion?',
                'front_body' => 'Think carefully before reassuring yourself.',
                'back_eyebrow' => 'Answer',
                'back_title' => 'No',
                'back_body' => 'ACOG emphasizes that Doppler flow alone should not guide decision making when torsion is clinically suspected.',
            ],
        ],
        'pearl' => 'Torsion is the pelvic-pain diagnosis that punishes overreliance on a single reassuring imaging feature.',
    ],
    [
        'nav_title' => 'PID and TOA',
        'title_html' => '<i class="fas fa-bacterium text-violet-100"></i> PID And Tubo-Ovarian Abscess Need Early Recognition And A Low Threshold For Treatment',
        'subtitle' => 'Mild presentations still matter because delayed treatment can damage fertility and seed the pelvis',
        'heading_html' => '<i class="fas fa-shield-virus"></i> Infection is the pelvic pain pathway that is easiest to undertreat when symptoms look vague',
        'content_html' => 'PID often presents subtly, and no single symptom or lab finding reliably confirms it. CDC guidance supports a low threshold for presumptive treatment in at-risk patients with pelvic pain when no better explanation is found and cervical motion, uterine, or adnexal tenderness is present. Severe illness, pregnancy, tubo-ovarian abscess, oral intolerance, or failure of outpatient therapy should move the patient toward hospitalization and IV treatment.',
        'extra_html' => <<<'HTML'
<div class="grid-2 mt-6">
    <div class="card" style="border-left: 4px solid var(--warning);">
        <h3 style="font-weight: 700; margin-bottom: 0.75rem;">Clinical Minimum Criteria</h3>
        <ul class="space-y-2">
            <li>Cervical motion tenderness</li>
            <li>Uterine tenderness</li>
            <li>Adnexal tenderness</li>
        </ul>
    </div>
    <div class="card" style="border-left: 4px solid var(--danger);">
        <h3 style="font-weight: 700; margin-bottom: 0.75rem;">Hospitalize / Escalate</h3>
        <ul class="space-y-2">
            <li>Pregnancy or tubo-ovarian abscess</li>
            <li>Severe illness, fever, or oral intolerance</li>
            <li>No response to outpatient therapy</li>
            <li>Surgical emergency not excluded</li>
        </ul>
    </div>
</div>
HTML,
        'micro_check' => [
            'tone' => 'warning',
            'eyebrow' => 'PID check',
            'title' => 'Quick PID Threshold',
            'prompt' => 'Which finding combination should keep the threshold for empiric PID treatment low in an at-risk patient with pelvic pain?',
            'options' => [
                'A' => 'Normal pelvic exam and no tenderness',
                'B' => 'Cervical motion tenderness with no better explanation',
                'C' => 'Shoulder pain after trauma only',
                'D' => 'Isolated constipation without pelvic tenderness',
            ],
            'answer' => 'B',
            'explanation' => 'CDC guidance supports presumptive PID treatment when at-risk patients have pelvic pain, no alternate clear cause, and one of the minimum pelvic tenderness criteria.',
            'success_message' => 'Correct. PID is safer to treat early than to miss.',
            'failure_message' => 'Look for the patient whose pelvic tenderness meets the CDC low-threshold treatment logic.',
        ],
        'flashcards' => [
            [
                'tone' => 'warning',
                'front_eyebrow' => 'Recall',
                'front_title' => 'PID and TOA',
                'front_body' => 'Why can being too strict about PID criteria cause long-term harm?',
                'back_eyebrow' => 'Pearl',
                'back_title' => 'Remember',
                'back_body' => 'PID is one of the few ED diagnoses where being too strict up front can cause long-term harm.',
            ],
        ],
        'pearl' => 'PID is one of the few ED diagnoses where being too strict up front can cause long-term harm.',
    ],
    [
        'nav_title' => 'Imaging Strategy',
        'title_html' => '<i class="fas fa-camera text-blue-100"></i> Ultrasound First For Gynecologic Pain, CT When The Differential Leaves The Pelvis',
        'subtitle' => 'The imaging plan should follow pregnancy status and the most likely organ system',
        'heading_html' => '<i class="fas fa-wave-square"></i> Good imaging begins with a narrowed differential, not with a default scanner',
        'content_html' => 'Current ACR guidance supports combined transabdominal and transvaginal pelvic ultrasound with Doppler as the usual initial imaging study for reproductive-age patients with suspected gynecologic or obstetric pelvic pain. CT becomes more useful when appendicitis, bowel disease, stone disease, or another nongynecologic process is more likely. In pregnancy, ultrasound leads, and MRI is generally preferred over CT when a nongynecologic diagnosis still needs clarification and the patient is stable.',
        'extra_html' => <<<'HTML'
<div class="grid-3 mt-6">
    <div class="card">
        <h3 style="font-weight: 700; margin-bottom: 0.75rem;">Usually First</h3>
        <p style="margin: 0;">Transabdominal plus transvaginal ultrasound with Doppler.</p>
    </div>
    <div class="card">
        <h3 style="font-weight: 700; margin-bottom: 0.75rem;">CT Helps More When</h3>
        <p style="margin: 0;">GI or GU pathology becomes more likely than primary gynecologic disease.</p>
    </div>
    <div class="card">
        <h3 style="font-weight: 700; margin-bottom: 0.75rem;">Pregnancy Note</h3>
        <p style="margin: 0;">Ultrasound first; MRI is often preferred to CT for stable pregnant patients with lingering diagnostic uncertainty.</p>
    </div>
</div>
<div class="fp-interactive-block mt-6" data-fp-imaging-root>
    <div class="fp-choice-grid">
        <button type="button" class="fp-choice is-active" data-fp-imaging="ultrasound">
            <span class="fp-choice-icon"><i class="fas fa-wave-square"></i></span>
            <span class="fp-choice-body">
                <strong>Ultrasound first</strong>
                <span>Most reproductive-age gynecologic pain starts here.</span>
            </span>
        </button>
        <button type="button" class="fp-choice" data-fp-imaging="ct">
            <span class="fp-choice-icon"><i class="fas fa-camera"></i></span>
            <span class="fp-choice-body">
                <strong>CT branch</strong>
                <span>Use it when the differential leaves the pelvis and turns GI or GU.</span>
            </span>
        </button>
        <button type="button" class="fp-choice" data-fp-imaging="pregnancy">
            <span class="fp-choice-icon"><i class="fas fa-baby"></i></span>
            <span class="fp-choice-body">
                <strong>Pregnancy context</strong>
                <span>Pregnancy changes imaging priorities and tolerance for radiation.</span>
            </span>
        </button>
    </div>
    <div class="fp-detail-panel">
        <div class="fp-detail is-visible" data-fp-imaging-detail="ultrasound">
            <h3><i class="fas fa-heartbeat"></i> Ultrasound-first pathway</h3>
            <p>Transabdominal plus transvaginal ultrasound with Doppler is usually the highest-yield first study for suspected gynecologic or obstetric pelvic pain.</p>
            <ul>
                <li>It helps with ectopic logic, torsion clues, TOA, cysts, and hemorrhagic fluid</li>
                <li>A reassuring Doppler alone does not exclude torsion</li>
                <li>Ultrasound findings still need to match the bedside story</li>
            </ul>
        </div>
        <div class="fp-detail" data-fp-imaging-detail="ct" hidden>
            <h3><i class="fas fa-location-arrow"></i> CT branch</h3>
            <p>CT becomes more useful when the working differential shifts toward appendicitis, bowel disease, urinary pathology, or another nongynecologic abdominal source.</p>
            <ul>
                <li>Use it when the question is no longer mainly ovarian, uterine, or pregnancy-related</li>
                <li>It can also help when ultrasound is nondiagnostic and the pelvic story is incomplete</li>
                <li>Choose the scanner based on the organ-system question, not habit</li>
            </ul>
        </div>
        <div class="fp-detail" data-fp-imaging-detail="pregnancy" hidden>
            <h3><i class="fas fa-person-pregnant"></i> Pregnancy imaging branch</h3>
            <p>In pregnancy, ultrasound leads. MRI is often the safer next clarifier when the patient is stable and a nongynecologic diagnosis still needs definition.</p>
            <ul>
                <li>Keep ectopic and pregnancy-location questions visible</li>
                <li>Use CT only when the clinical need outweighs the radiation concern</li>
                <li>The best imaging plan follows the pregnancy status from the first test onward</li>
            </ul>
        </div>
    </div>
</div>
HTML,
        'pearl' => 'The best pelvic-pain imaging choice depends on whether the question is gynecologic, gastrointestinal, urinary, or pregnancy-related.',
    ],
    [
        'nav_title' => 'Disposition',
        'title_html' => '<i class="fas fa-door-open text-teal-100"></i> Disposition Depends On Stability, Pregnancy, Torsion Risk, Infection Severity, And Follow-Up',
        'subtitle' => 'Pain control alone is never the only discharge standard in acute pelvic pain',
        'heading_html' => '<i class="fas fa-clipboard-check"></i> A pelvic pain discharge is safe only when the dangerous pathways are intentionally excluded or controlled',
        'content_html' => 'Admit or escalate patients with ectopic pregnancy concern, suspected torsion, tubo-ovarian abscess, severe PID, hemodynamic instability, significant hemorrhage, pregnancy-related uncertainty, or unresolved surgical differential. Observation may fit patients awaiting serial exams, repeat ultrasound, repeat hCG, or consultant input. Discharge is safest when pregnancy has been addressed, instability is absent, a lower-risk diagnosis is believable, pain is controlled, and return precautions are explicit.',
        'extra_html' => <<<'HTML'
<div class="grid-2 mt-6">
    <div class="card" style="border-left: 4px solid var(--success);">
        <h3 style="font-weight: 700; margin-bottom: 0.75rem;">Safer Discharge Pattern</h3>
        <ul class="space-y-2">
            <li>Pregnancy question answered or safely arranged</li>
            <li>No torsion, rupture, or severe infection concern</li>
            <li>Pain controlled with reliable follow-up</li>
            <li>Clear return precautions for syncope, bleeding, fever, worsening pain, or vomiting</li>
        </ul>
    </div>
    <div class="card" style="border-left: 4px solid var(--danger);">
        <h3 style="font-weight: 700; margin-bottom: 0.75rem;">Admit / Escalate</h3>
        <ul class="space-y-2">
            <li>Suspected ectopic rupture or unstable pregnancy-related pain</li>
            <li>Suspected torsion or TOA</li>
            <li>Sepsis, hemorrhage, or unresolved surgical abdomen concern</li>
            <li>Pregnancy with unclear location and unreliable follow-up</li>
        </ul>
    </div>
</div>
HTML,
        'flashcards' => [
            [
                'tone' => 'success',
                'front_eyebrow' => 'Recall',
                'front_title' => 'Disposition',
                'front_body' => 'What must be excluded before pelvic pain discharge?',
                'back_eyebrow' => 'Pearl',
                'back_title' => 'Remember',
                'back_body' => 'The safest pelvic-pain disposition is the one that explicitly proves why ectopic, torsion, and serious infection are not being missed.',
            ],
        ],
        'pearl' => 'The safest pelvic-pain disposition is the one that explicitly proves why ectopic, torsion, and serious infection are not being missed.',
    ],
];

$quizData = [
    [
        'q' => 'What bedside test belongs early in almost every reproductive-age patient with acute pelvic pain?',
        'opts' => [
            'A' => 'D-dimer',
            'B' => 'Pregnancy test',
            'C' => 'Lactate in every case',
            'D' => 'ANA panel',
        ],
        'ans' => 'B',
        'exp' => 'Pregnancy testing changes the differential and should be obtained early in pelvic pain evaluation.',
    ],
    [
        'q' => 'Which pattern should push ectopic pregnancy highest on the ED differential?',
        'opts' => [
            'A' => 'Positive pregnancy test, pelvic pain, vaginal bleeding, and syncope',
            'B' => 'Chronic constipation only',
            'C' => 'Low back pain after lifting',
            'D' => 'Negative pregnancy test with URI symptoms',
        ],
        'ans' => 'A',
        'exp' => 'Positive pregnancy testing with pelvic pain and bleeding is ectopic territory until location is proven, especially when syncope suggests rupture.',
    ],
    [
        'q' => 'Which statement about ovarian torsion is most accurate?',
        'opts' => [
            'A' => 'Normal Doppler flow reliably excludes torsion',
            'B' => 'Torsion is purely a laboratory diagnosis',
            'C' => 'Torsion is a surgical diagnosis and Doppler alone should not guide discharge decisions',
            'D' => 'Torsion never occurs without a malignant mass',
        ],
        'ans' => 'C',
        'exp' => 'ACOG emphasizes that torsion is a surgical diagnosis and Doppler flow alone should not drive decision making.',
    ],
    [
        'q' => 'According to CDC PID guidance, when should empiric treatment threshold remain low?',
        'opts' => [
            'A' => 'Only after a positive gonorrhea culture',
            'B' => 'In at-risk patients with pelvic pain and cervical, uterine, or adnexal tenderness when no better explanation is found',
            'C' => 'Only after CT proves a tubo-ovarian abscess',
            'D' => 'Never in the ED',
        ],
        'ans' => 'B',
        'exp' => 'CDC recommends a low threshold for presumptive PID treatment because delay can increase reproductive harm.',
    ],
    [
        'q' => 'What is usually the initial imaging study for reproductive-age patients with suspected gynecologic pelvic pain?',
        'opts' => [
            'A' => 'Head CT',
            'B' => 'Transabdominal and transvaginal pelvic ultrasound with Doppler',
            'C' => 'Routine MRI for everyone',
            'D' => 'No imaging is ever needed',
        ],
        'ans' => 'B',
        'exp' => 'Current ACR guidance supports combined transabdominal and transvaginal pelvic ultrasound with Doppler as the usual initial imaging study.',
    ],
];

$courseConfig = [
    'title' => 'Female Pelvic Pain',
    'subtitle' => 'Emergency Pregnancy-First Evaluation, Torsion, PID, Ultrasound, and Safe Disposition',
    'author' => 'AAliMD',
    'year' => '2026',
    'theme' => 'theme-female-pain.css',
    'estimated_minutes' => 23,
    'hero' => [
        'icon' => 'fas fa-notes-medical',
        'section_icon' => 'fas fa-user-doctor',
        'headline' => 'A practical ED framework for acute pelvic pain that keeps hemorrhage, torsion, infection, and pregnancy risk visible from the start',
        'body_html' => 'This course focuses on acute pelvic pain in emergency medicine: instability and pregnancy testing, ectopic pregnancy, ovarian torsion, PID and tubo-ovarian abscess, hemorrhagic cysts and mimics, ultrasound-first imaging, and the disposition choices that prevent missed gynecologic emergencies.',
        'stats' => [
            ['icon' => 'fas fa-book-open', 'title' => count($femalePainSlides) . ' Learning Slides', 'text' => 'From first-5-minute triage to discharge safety'],
            ['icon' => 'fas fa-triangle-exclamation', 'title' => 'Red-Flag First', 'text' => 'Ectopic rupture, torsion, and severe pelvic infection'],
            ['icon' => 'fas fa-clipboard-check', 'title' => count($quizData) . ' Quiz Questions', 'text' => 'Rapid retention check before completion'],
        ],
        'callout_icon' => 'fas fa-person-pregnant',
        'callout_title' => 'Core ED Theme',
        'callout_tone' => 'danger',
        'callout_body_html' => 'In acute pelvic pain, the fastest safe framework is simple: ask if the patient is unstable, ask if pregnancy is possible, then actively sort hemorrhage, torsion, infection, and nongynecologic surgical mimics.',
    ],
    'objectives' => [
        [
            'title' => 'Knowledge Goals',
            'icon' => 'fas fa-lightbulb',
            'tone' => 'warning',
            'items' => [
                'Recognize the red-flag pathways in acute pelvic pain, especially ectopic pregnancy, torsion, and PID/TOA',
                'Understand how pregnancy status changes the diagnostic tree immediately',
                'Use imaging and consultation choices that match gynecologic versus nongynecologic concern',
            ],
        ],
        [
            'title' => 'Clinical Skills',
            'icon' => 'fas fa-hand-holding-medical',
            'tone' => 'success',
            'items' => [
                'Perform a focused pelvic pain history and exam aimed at rupture, ischemia, and infection',
                'Apply pregnancy testing, ultrasound, and selective CT or MRI more intentionally',
                'Build safer observation, admission, and discharge plans based on stability and follow-up reliability',
            ],
        ],
    ],
    'inline_style' => <<<'CSS'
.fp-interactive-block {
    display: grid;
    gap: 1rem;
}

.fp-choice-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(190px, 1fr));
    gap: 0.85rem;
}

.fp-choice {
    appearance: none;
    border: 1px solid rgba(225, 29, 72, 0.16);
    background: linear-gradient(145deg, rgba(255, 248, 250, 0.98), rgba(255, 238, 244, 0.96));
    border-radius: 22px;
    padding: 1rem 1.05rem;
    display: flex;
    gap: 0.9rem;
    align-items: flex-start;
    text-align: left;
    cursor: pointer;
    box-shadow: 0 14px 30px rgba(120, 31, 64, 0.08);
    transition: transform 0.2s ease, box-shadow 0.2s ease, border-color 0.2s ease, background 0.2s ease;
}

.fp-choice:hover,
.fp-choice:focus-visible {
    transform: translateY(-2px);
    border-color: rgba(225, 29, 72, 0.38);
    box-shadow: 0 18px 36px rgba(120, 31, 64, 0.14);
    outline: none;
}

.fp-choice.is-active {
    border-color: rgba(225, 29, 72, 0.42);
    background:
        linear-gradient(145deg, rgba(236, 72, 153, 0.1), rgba(14, 165, 233, 0.08)),
        linear-gradient(145deg, rgba(255, 248, 250, 0.98), rgba(255, 238, 244, 0.96));
}

.fp-choice-icon {
    width: 2.65rem;
    height: 2.65rem;
    flex-shrink: 0;
    border-radius: 16px;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    color: #fff;
    background: linear-gradient(135deg, #e11d48, #0ea5e9);
    box-shadow: 0 12px 24px rgba(120, 31, 64, 0.22);
}

.fp-choice-body {
    display: grid;
    gap: 0.25rem;
}

.fp-choice-body strong {
    font-size: 1rem;
    color: #7a1737;
}

.fp-choice-body span {
    color: #8f566a;
    line-height: 1.45;
    font-size: 0.93rem;
}

.fp-detail-panel {
    border-radius: 26px;
    padding: 1.15rem 1.3rem;
    background: linear-gradient(160deg, rgba(127, 22, 69, 0.98), rgba(7, 89, 133, 0.96));
    color: #fff7fb;
    box-shadow: 0 22px 45px rgba(67, 27, 58, 0.24);
}

.fp-detail {
    display: none;
}

.fp-detail.is-visible {
    display: block;
}

.fp-detail h3 {
    display: flex;
    align-items: center;
    gap: 0.55rem;
    margin: 0 0 0.85rem;
    font-size: 1.05rem;
    font-weight: 700;
    color: #fff;
}

.fp-detail p,
.fp-detail li {
    color: rgba(255, 247, 251, 0.96);
}

.fp-detail ul {
    margin: 0.75rem 0 0;
    padding-left: 1.1rem;
    display: grid;
    gap: 0.45rem;
}

body:is(html[data-theme="dark"], html.dark-mode, body.dark-mode, .dark-mode) .fp-choice {
    border-color: rgba(251, 191, 209, 0.16);
    background: linear-gradient(145deg, rgba(46, 13, 29, 0.98), rgba(31, 38, 71, 0.96));
    box-shadow: 0 18px 36px rgba(0, 0, 0, 0.28);
}

body:is(html[data-theme="dark"], html.dark-mode, body.dark-mode, .dark-mode) .fp-choice.is-active {
    background:
        linear-gradient(145deg, rgba(236, 72, 153, 0.18), rgba(14, 165, 233, 0.16)),
        linear-gradient(145deg, rgba(46, 13, 29, 0.98), rgba(31, 38, 71, 0.96));
    border-color: rgba(251, 191, 209, 0.34);
}

body:is(html[data-theme="dark"], html.dark-mode, body.dark-mode, .dark-mode) .fp-choice-body strong,
body:is(html[data-theme="dark"], html.dark-mode, body.dark-mode, .dark-mode) .fp-choice-body span {
    color: #fff1f7;
}

body:is(html[data-theme="dark"], html.dark-mode, body.dark-mode, .dark-mode) .fp-detail-panel {
    background: linear-gradient(160deg, rgba(48, 10, 26, 0.98), rgba(8, 42, 59, 0.97));
}
CSS,
    'slides' => $femalePainSlides,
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

    const initFemalePainInteractions = () => {
        initChoiceBlock('[data-fp-triage-root]', 'data-fp-triage', 'data-fp-triage-detail');
        initChoiceBlock('[data-fp-pattern-root]', 'data-fp-pattern', 'data-fp-pattern-detail');
        initChoiceBlock('[data-fp-imaging-root]', 'data-fp-imaging', 'data-fp-imaging-detail');
    };

    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', initFemalePainInteractions, { once: true });
    } else {
        initFemalePainInteractions();
    }
})();
JS,
    'summary' => [
        'core_points' => [
            'Pregnancy testing is a first-step tool in acute pelvic pain, not an afterthought',
            'Ectopic pregnancy, ovarian torsion, and PID/TOA are the highest-yield gynecologic emergencies to catch early',
            'Ultrasound is usually the initial imaging study when gynecologic pain is suspected',
            'Disposition depends on stability, pregnancy status, infection severity, torsion concern, and follow-up reliability',
        ],
        'pearl_points' => [
            'Positive pregnancy test plus pelvic pain should trigger ectopic logic immediately',
            'Normal Doppler flow does not reliably exclude torsion',
            'PID deserves a low threshold for treatment in the right clinical context',
            'A pelvic-pain discharge is safe only after the dangerous pathways have been addressed intentionally',
        ],
        'callout_html' => 'Use the quiz to lock in pregnancy-first triage, rupture-aware ectopic logic, torsion caution despite Doppler, low-threshold PID treatment, and ultrasound-first imaging.',
    ],
    'quiz' => $quizData,
    'references' => [
        [
            'title' => 'Pregnancy And Torsion Guidance',
            'icon' => 'fas fa-person-pregnant',
            'tone' => 'primary',
            'items' => [
                [
                    'text' => 'ACOG Practice Bulletin: Tubal Ectopic Pregnancy',
                    'url' => 'https://pubmed.ncbi.nlm.nih.gov/29470343/',
                ],
                [
                    'text' => 'ACOG FAQ: Ectopic Pregnancy',
                    'url' => 'https://www.acog.org/womens-health/faqs/ectopic-pregnancy',
                ],
                [
                    'text' => 'ACOG Committee Opinion: Adnexal Torsion in Adolescents',
                    'url' => 'https://www.acog.org/clinical/clinical-guidance/committee-opinion/articles/2019/08/adnexal-torsion-in-adolescents',
                ],
            ],
        ],
        [
            'title' => 'Pelvic Infection And Imaging',
            'icon' => 'fas fa-camera',
            'tone' => 'warning',
            'items' => [
                [
                    'text' => 'CDC STI Treatment Guidelines: Pelvic Inflammatory Disease',
                    'url' => 'https://www.cdc.gov/std/treatment-guidelines/pid.htm',
                ],
                [
                    'text' => 'ACR Appropriateness Criteria: Acute Pelvic Pain in the Reproductive Age Group (2023 Update)',
                    'url' => 'https://pubmed.ncbi.nlm.nih.gov/38823952/',
                ],
            ],
        ],
    ],
    'completion_cards' => [
        [
            'icon' => 'fas fa-book-medical',
            'title' => 'Knowledge Acquired',
            'text' => 'You reinforced the high-yield emergency pathways that make acute pelvic pain dangerous.',
        ],
        [
            'icon' => 'fas fa-user-md',
            'title' => 'Clinical Skills',
            'text' => 'You improved your ability to prioritize pregnancy status, torsion risk, infection severity, and imaging strategy in the ED.',
        ],
        [
            'icon' => 'fas fa-award',
            'title' => 'Operational Readiness',
            'text' => 'You now have a stronger quick-reference framework for avoiding missed ectopic pregnancy, torsion, and severe pelvic infection.',
        ],
    ],
    'completion_message' => 'You have successfully completed the Female Pelvic Pain course.',
];

require_once __DIR__ . '/../../includes/course_shell_renderer.php';
