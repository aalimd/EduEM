<?php
/** @note PHP 8.4+ runtime target (EduBasic modernization) */
$vaginalBleedingSlides = [
    [
        'nav_title' => 'Stability First',
        'title_html' => '<i class="fas fa-triangle-exclamation text-red-100"></i> Acute Vaginal Bleeding Starts With Hemodynamics And Pregnancy Status',
        'subtitle' => 'The first ED split is unstable versus stable, and pregnant versus not-yet-proven-not-pregnant',
        'heading_html' => '<i class="fas fa-stopwatch"></i> In acute vaginal bleeding, a pregnancy test can be as urgent as the CBC',
        'content_html' => 'Emergency evaluation of vaginal bleeding begins by asking whether the patient is actively hemorrhaging, symptomatic from blood loss, or pregnant. Heavy bleeding can come from ectopic pregnancy, early pregnancy loss, acute abnormal uterine bleeding, retained products, trauma, or malignancy. The first decisions should focus on resuscitation, bleeding severity, pregnancy testing, and whether immediate gynecologic or surgical escalation is needed.',
        'extra_html' => <<<'HTML'
<div class="grid-3 mt-6">
    <div class="icon-card">
        <i class="fas fa-droplet"></i>
        <h3>Stabilize</h3>
        <p>Syncope, hypotension, pallor, tachycardia, or heavy pad saturation should trigger resuscitation-first thinking.</p>
    </div>
    <div class="icon-card">
        <i class="fas fa-person-pregnant"></i>
        <h3>Pregnancy First</h3>
        <p>Pregnancy testing belongs early because ectopic pregnancy changes everything about the workup and risk.</p>
    </div>
    <div class="icon-card">
        <i class="fas fa-user-doctor"></i>
        <h3>Do Not Delay Help</h3>
        <p>Severe bleeding, suspected rupture, or profound anemia should trigger consultant involvement early.</p>
    </div>
</div>
<div class="vbx-interactive-block mt-6" data-vbx-triage-root>
    <div class="vbx-choice-grid">
        <button type="button" class="vbx-choice is-active" data-vbx-triage="unstable">
            <span class="vbx-choice-icon"><i class="fas fa-bolt"></i></span>
            <span class="vbx-choice-body">
                <strong>Unstable</strong>
                <span>Hemorrhage, syncope, transfusion thinking</span>
            </span>
        </button>
        <button type="button" class="vbx-choice" data-vbx-triage="pregnancy">
            <span class="vbx-choice-icon"><i class="fas fa-person-pregnant"></i></span>
            <span class="vbx-choice-body">
                <strong>Pregnancy Branch</strong>
                <span>Ectopic until proven otherwise</span>
            </span>
        </button>
        <button type="button" class="vbx-choice" data-vbx-triage="aub">
            <span class="vbx-choice-icon"><i class="fas fa-droplet"></i></span>
            <span class="vbx-choice-body">
                <strong>Stable AUB</strong>
                <span>Medical control and structured triage</span>
            </span>
        </button>
        <button type="button" class="vbx-choice" data-vbx-triage="postmeno">
            <span class="vbx-choice-icon"><i class="fas fa-ribbon"></i></span>
            <span class="vbx-choice-body">
                <strong>Postmenopausal</strong>
                <span>Malignancy-risk pathway</span>
            </span>
        </button>
    </div>
    <div class="vbx-detail-panel">
        <div data-vbx-triage-detail="unstable">
            <h4>Unstable bleeding patient</h4>
            <p>The old course taught this clearly: if the patient is actively hemorrhaging or symptomatic from blood loss, we are in resuscitation mode before we are in classification mode.</p>
            <ul class="space-y-2 mt-4">
                <li><strong>First move:</strong> IV access, blood availability, pregnancy testing, gynecology or surgical escalation</li>
                <li><strong>Think of:</strong> ectopic rupture, severe AUB, retained products, trauma, coagulopathy</li>
                <li><strong>Disposition:</strong> unstable bleeding is an escalation problem, not a clinic follow-up problem</li>
            </ul>
        </div>
        <div data-vbx-triage-detail="pregnancy" hidden>
            <h4>Pregnancy branch</h4>
            <p>Pregnancy changes everything about the workup. Pain or bleeding in early pregnancy must be treated through an ectopic-aware lens until location is proven.</p>
            <ul class="space-y-2 mt-4">
                <li><strong>First move:</strong> pregnancy test, hemodynamic check, ultrasound and hCG strategy when stable</li>
                <li><strong>Think of:</strong> ectopic pregnancy, early pregnancy loss, pregnancy of unknown location</li>
                <li><strong>Disposition:</strong> rupture concern or unsafe follow-up means urgent escalation</li>
            </ul>
        </div>
        <div data-vbx-triage-detail="aub" hidden>
            <h4>Stable nonpregnant AUB branch</h4>
            <p>Once pregnancy is excluded and the patient is stable, the ED job becomes acute bleed control, anemia risk assessment, and deciding who needs urgent procedural help versus medical management and close follow-up.</p>
            <ul class="space-y-2 mt-4">
                <li><strong>First move:</strong> classify severity, check anemia/coagulopathy risk, choose medical bleed control if appropriate</li>
                <li><strong>Think of:</strong> PALM-COEIN causes, fibroids, ovulatory dysfunction, medication effect</li>
                <li><strong>Disposition:</strong> stable physiology is necessary, but diagnostic confidence still matters</li>
            </ul>
        </div>
        <div data-vbx-triage-detail="postmeno" hidden>
            <h4>Postmenopausal branch</h4>
            <p>This is the “do not minimize” pathway. The ED may not finish the cancer workup, but it must recognize the risk and secure the next step.</p>
            <ul class="space-y-2 mt-4">
                <li><strong>First move:</strong> confirm stability, start malignancy-risk evaluation pathway, secure reliable follow-up or admission</li>
                <li><strong>Think of:</strong> endometrial cancer, endometrial hyperplasia, cervical pathology, atrophy</li>
                <li><strong>Disposition:</strong> never let postmenopausal bleeding become a casually dismissed complaint</li>
            </ul>
        </div>
    </div>
</div>
HTML,
        'flashcards' => [
            [
                'tone' => 'danger',
                'front_eyebrow' => 'First move',
                'front_title' => 'What bedside test belongs early?',
                'front_body' => 'Think of the single test that rewrites the bleeding differential.',
                'back_eyebrow' => 'Answer',
                'back_title' => 'Pregnancy test',
                'back_body' => 'In reproductive-age patients with bleeding, pregnancy status immediately changes the emergency pathway and the imaging plan.',
            ],
        ],
        'pearl' => 'A vaginal bleeding patient is safest when we treat pregnancy as possible until it is excluded.',
    ],
    [
        'nav_title' => 'Pregnancy Bleeding',
        'title_html' => '<i class="fas fa-baby-carriage text-rose-100"></i> Early Pregnancy Bleeding: Ectopic Until Location Is Proven',
        'subtitle' => 'Pain or bleeding in early pregnancy must be approached through ectopic logic first',
        'heading_html' => '<i class="fas fa-burst"></i> The rupture pathway is what makes this an ED problem',
        'content_html' => 'Any pregnancy-capable patient with positive testing and vaginal bleeding deserves ectopic pregnancy consideration until an intrauterine pregnancy is confirmed. Unstable patients or those with signs of rupture need immediate resuscitation and surgical escalation. Stable patients are evaluated with quantitative hCG and pelvic ultrasound, and many will still require serial follow-up when the location or viability is uncertain. Early pregnancy loss is also common and should be managed with clear diagnostic criteria and counseling.',
        'extra_html' => <<<'HTML'
<div class="grid-2 mt-6">
    <div class="card" style="border-left: 4px solid var(--danger);">
        <h3 style="font-weight: 700; margin-bottom: 0.75rem;">Ectopic Red Flags</h3>
        <ul class="space-y-2">
            <li>Positive pregnancy test with pain or bleeding</li>
            <li>Syncope, shoulder pain, hypotension, or peritonitis</li>
            <li>No confirmed intrauterine pregnancy yet</li>
        </ul>
    </div>
    <div class="card" style="border-left: 4px solid var(--warning);">
        <h3 style="font-weight: 700; margin-bottom: 0.75rem;">Stable Early Pregnancy Loss Pathway</h3>
        <ul class="space-y-2">
            <li>Differentiate viable from nonviable intrauterine pregnancy carefully</li>
            <li>Offer expectant, medical, or surgical options when appropriate</li>
            <li>Do not assume “miscarriage” before ectopic is excluded</li>
        </ul>
    </div>
</div>
<div class="vbx-interactive-block mt-6" data-vbx-preg-root>
    <div class="vbx-choice-grid">
        <button type="button" class="vbx-choice is-active" data-vbx-preg="ectopic">
            <span class="vbx-choice-icon"><i class="fas fa-burst"></i></span>
            <span class="vbx-choice-body">
                <strong>Ectopic / Rupture</strong>
                <span>Pain, bleeding, syncope, shoulder pain</span>
            </span>
        </button>
        <button type="button" class="vbx-choice" data-vbx-preg="epl">
            <span class="vbx-choice-icon"><i class="fas fa-heart-crack"></i></span>
            <span class="vbx-choice-body">
                <strong>Early Pregnancy Loss</strong>
                <span>Stable loss pathway after ectopic exclusion</span>
            </span>
        </button>
        <button type="button" class="vbx-choice" data-vbx-preg="pul">
            <span class="vbx-choice-icon"><i class="fas fa-question"></i></span>
            <span class="vbx-choice-body">
                <strong>Pregnancy of Unknown Location</strong>
                <span>Safe follow-up becomes the key decision</span>
            </span>
        </button>
    </div>
    <div class="vbx-detail-panel">
        <div data-vbx-preg-detail="ectopic">
            <h4>Ectopic or rupture pathway</h4>
            <p>This is the emergency branch. A positive pregnancy test with pain or bleeding plus syncope, peritonitis, or shoulder pain should be treated as ectopic hemorrhage until proven otherwise.</p>
            <ul class="space-y-2 mt-4">
                <li><strong>Best clues:</strong> pain, bleeding, no confirmed IUP, hemodynamic change, free fluid concern</li>
                <li><strong>Best next move:</strong> resuscitate, urgent ultrasound or operative pathway, early consultant involvement</li>
            </ul>
        </div>
        <div data-vbx-preg-detail="epl" hidden>
            <h4>Early pregnancy loss pathway</h4>
            <p>Many stable patients with first-trimester bleeding have early pregnancy loss, but the label is safe only after ectopic logic has already been handled.</p>
            <ul class="space-y-2 mt-4">
                <li><strong>Best clues:</strong> stable vitals, intrauterine pregnancy findings, predictable loss criteria</li>
                <li><strong>Best next move:</strong> counseling plus expectant, medical, or procedural planning as appropriate</li>
            </ul>
        </div>
        <div data-vbx-preg-detail="pul" hidden>
            <h4>Pregnancy of unknown location</h4>
            <p>This branch is where disposition quality matters most. The patient may look stable, but the safety of outpatient follow-up determines whether discharge is actually acceptable.</p>
            <ul class="space-y-2 mt-4">
                <li><strong>Best clues:</strong> positive test without confirmed location, indeterminate ultrasound, ongoing symptoms</li>
                <li><strong>Best next move:</strong> clear serial hCG/ultrasound follow-up or escalate if follow-up is unsafe</li>
            </ul>
        </div>
    </div>
</div>
HTML,
        'micro_check' => [
            'tone' => 'danger',
            'eyebrow' => 'Pregnancy check',
            'title' => 'Quick Ectopic Bleeding Signal',
            'prompt' => 'Which bleeding patient should push ectopic pregnancy to the very top of the ED differential?',
            'options' => [
                'A' => 'Stable postmenopausal spotting',
                'B' => 'Positive pregnancy test, pelvic pain, bleeding, and syncope',
                'C' => 'Regular menses with mild cramps',
                'D' => 'Chronic intermenstrual spotting with negative test',
            ],
            'answer' => 'B',
            'explanation' => 'Pregnancy-associated bleeding with pain and syncope is classic rupture-aware ectopic territory.',
            'success_message' => 'Correct. That patient needs ectopic and hemorrhage logic immediately.',
            'failure_message' => 'Look for the pregnancy-associated bleeding pattern with symptoms suggesting rupture or blood loss.',
        ],
        'pearl' => 'In early pregnancy bleeding, “miscarriage” is not the first safe label unless ectopic has been handled.',
    ],
    [
        'nav_title' => 'History and Exam',
        'title_html' => '<i class="fas fa-clipboard-list text-emerald-100"></i> History And Exam Should Classify The Bleeding Pattern Quickly',
        'subtitle' => 'Volume, duration, cycle context, pain, pregnancy possibility, and coagulation clues drive the next step',
        'heading_html' => '<i class="fas fa-stethoscope"></i> The best bleeding history is built to find hemorrhage, pregnancy, endocrine causes, and malignancy risk',
        'content_html' => 'A useful vaginal bleeding history asks about pregnancy possibility, last menstrual period, bleeding amount, clots, pain, syncope, anticoagulants, bleeding disorders, hormonal medications, fibroid history, and whether bleeding is postcoital, intermenstrual, or postmenopausal. The exam should assess hemodynamics, visible bleeding, abdominal tenderness, uterine size, cervical lesions or trauma when relevant, and whether the patient can tolerate further evaluation. Pelvic exam helps when it changes the differential or the urgency, but it should not delay resuscitation or imaging in unstable patients.',
        'extra_html' => <<<'HTML'
<div class="grid-2 mt-6">
    <div class="card">
        <h3 style="font-weight: 700; margin-bottom: 0.75rem;">High-Yield Questions</h3>
        <ul class="space-y-2">
            <li>How much bleeding, how fast, and with clots or tissue?</li>
            <li>Pregnancy chance, missed period, or prior positive test?</li>
            <li>Pain, fever, syncope, anticoagulants, or coagulopathy history?</li>
            <li>Postmenopausal, postcoital, or chronic irregular bleeding pattern?</li>
        </ul>
    </div>
    <div class="card">
        <h3 style="font-weight: 700; margin-bottom: 0.75rem;">Exam Priorities</h3>
        <ul class="space-y-2">
            <li>Shock signs and visible bleeding severity</li>
            <li>Abdominal tenderness, peritonitis, uterine enlargement</li>
            <li>Cervical or vaginal source when clinically relevant</li>
            <li>Need for urgent transfusion, tamponade, or procedural control</li>
        </ul>
    </div>
</div>
<div class="vbx-interactive-block mt-6" data-vbx-pattern-root>
    <div class="vbx-choice-grid">
        <button type="button" class="vbx-choice is-active" data-vbx-pattern="heavy">
            <span class="vbx-choice-icon"><i class="fas fa-faucet-drip"></i></span>
            <span class="vbx-choice-body">
                <strong>Heavy Acute Bleeding</strong>
                <span>Hemorrhage logic first</span>
            </span>
        </button>
        <button type="button" class="vbx-choice" data-vbx-pattern="postcoital">
            <span class="vbx-choice-icon"><i class="fas fa-heart"></i></span>
            <span class="vbx-choice-body">
                <strong>Postcoital / Contact</strong>
                <span>Cervical source or lesion thinking</span>
            </span>
        </button>
        <button type="button" class="vbx-choice" data-vbx-pattern="intermenstrual">
            <span class="vbx-choice-icon"><i class="fas fa-arrows-rotate"></i></span>
            <span class="vbx-choice-body">
                <strong>Intermenstrual / Irregular</strong>
                <span>AUB pattern and hormonal causes</span>
            </span>
        </button>
        <button type="button" class="vbx-choice" data-vbx-pattern="postmeno">
            <span class="vbx-choice-icon"><i class="fas fa-ribbon"></i></span>
            <span class="vbx-choice-body">
                <strong>Postmenopausal</strong>
                <span>Malignancy pathway until excluded</span>
            </span>
        </button>
    </div>
    <div class="vbx-detail-panel">
        <div data-vbx-pattern-detail="heavy">
            <h4>Heavy acute bleeding pattern</h4>
            <p>Pad saturation, clots, syncope, or symptomatic anemia should move the team into hemorrhage severity mode before finer diagnostic labeling.</p>
            <ul class="space-y-2 mt-4">
                <li><strong>Think of:</strong> severe AUB, retained products, ectopic rupture, coagulopathy, trauma</li>
                <li><strong>Best next move:</strong> quantify loss, resuscitate, and secure blood if the physiology is moving</li>
            </ul>
        </div>
        <div data-vbx-pattern-detail="postcoital" hidden>
            <h4>Postcoital or contact bleeding</h4>
            <p>This pattern should shift attention toward a cervical or vaginal source rather than only uterine causes.</p>
            <ul class="space-y-2 mt-4">
                <li><strong>Think of:</strong> cervicitis, cervical lesion, trauma, polyp, malignancy risk</li>
                <li><strong>Best next move:</strong> examine the source when it will change care and the patient can tolerate it</li>
            </ul>
        </div>
        <div data-vbx-pattern-detail="intermenstrual" hidden>
            <h4>Intermenstrual or irregular bleeding</h4>
            <p>This is where PALM-COEIN thinking becomes useful after stability and pregnancy status are already handled.</p>
            <ul class="space-y-2 mt-4">
                <li><strong>Think of:</strong> ovulatory dysfunction, fibroids, iatrogenic causes, endocrine disease, coagulopathy</li>
                <li><strong>Best next move:</strong> use the pattern to guide labs, ultrasound, and follow-up rather than ordering everything reflexively</li>
            </ul>
        </div>
        <div data-vbx-pattern-detail="postmeno" hidden>
            <h4>Postmenopausal bleeding pattern</h4>
            <p>The patient may be stable, but the risk pathway is not low-acuity. This pattern deserves efficient evaluation and dependable follow-up planning.</p>
            <ul class="space-y-2 mt-4">
                <li><strong>Think of:</strong> endometrial carcinoma, hyperplasia, cervical disease, atrophy</li>
                <li><strong>Best next move:</strong> ultrasound-first evaluation and biopsy pathway when appropriate</li>
            </ul>
        </div>
    </div>
</div>
HTML,
        'pearl' => 'Bleeding history becomes much safer when we ask amount, pregnancy, pain, and menopausal status every time.',
    ],
    [
        'nav_title' => 'Nonpregnant AUB',
        'title_html' => '<i class="fas fa-droplet text-violet-100"></i> Acute AUB In Nonpregnant Patients Is Usually Managed Medically First If They Are Stable',
        'subtitle' => 'Classify the cause, stop the bleeding, and then plan long-term control',
        'heading_html' => '<i class="fas fa-diagram-project"></i> PALM-COEIN helps after stability, but stability comes first',
        'content_html' => 'For nonpregnant reproductive-age patients with acute abnormal uterine bleeding, ACOG guidance recommends rapid assessment for hypovolemia and then classification of likely causes using PALM-COEIN: structural causes such as polyp, adenomyosis, leiomyoma, and malignancy, and nonstructural causes such as coagulopathy, ovulatory dysfunction, endometrial, iatrogenic, and not otherwise classified. If the patient is stable and has no contraindication, medical management is usually first-line before procedural or surgical escalation.',
        'extra_html' => <<<'HTML'
<div class="grid-3 mt-6">
    <div class="card">
        <h3 style="font-weight: 700; margin-bottom: 0.75rem;">Structural</h3>
        <p style="margin: 0;">Polyp, adenomyosis, leiomyoma, malignancy or hyperplasia.</p>
    </div>
    <div class="card">
        <h3 style="font-weight: 700; margin-bottom: 0.75rem;">Nonstructural</h3>
        <p style="margin: 0;">Coagulopathy, ovulatory dysfunction, endometrial, iatrogenic, or not otherwise classified causes.</p>
    </div>
    <div class="card">
        <h3 style="font-weight: 700; margin-bottom: 0.75rem;">ED Goal</h3>
        <p style="margin: 0;">Control the acute bleed safely and decide who needs urgent procedural or specialty care.</p>
    </div>
</div>
HTML,
        'flashcards' => [
            [
                'tone' => 'warning',
                'front_eyebrow' => 'ACOG theme',
                'front_title' => 'Stable acute AUB',
                'front_body' => 'What is usually first-line in stable nonpregnant acute AUB?',
                'back_eyebrow' => 'Answer',
                'back_title' => 'Medical management',
                'back_body' => 'If clinically appropriate, medical management is generally the first treatment step before surgery or procedure.',
            ],
        ],
        'pearl' => 'In stable nonpregnant AUB, the ED job is usually bleed control and triage, not immediate operative intervention.',
    ],
    [
        'nav_title' => 'Medical Control',
        'title_html' => '<i class="fas fa-pills text-amber-100"></i> Medical Bleed Control Depends On Stability, Contraindications, And Access To Follow-Up',
        'subtitle' => 'Hormonal regimens and tranexamic acid are common acute tools when the patient is stable',
        'heading_html' => '<i class="fas fa-shield-heart"></i> Treatment should match the bleeding pattern and the patient’s risk profile',
        'content_html' => 'For stable nonpregnant acute AUB, common medical strategies include high-dose combined oral contraceptives, oral progestins, tranexamic acid, and, in selected settings, IV estrogen. The choice depends on contraindications such as thrombotic risk, estrogen sensitivity, age, medical comorbidity, and whether the patient needs urgent procedural control instead. Unstable patients, those failing medical therapy, or patients not suitable for medical treatment move more quickly toward surgical or procedural management.',
        'extra_html' => <<<'HTML'
<div class="grid-2 mt-6">
    <div class="card">
        <h3 style="font-weight: 700; margin-bottom: 0.75rem;">Common Acute Options</h3>
        <ul class="space-y-2">
            <li>Combined oral contraceptive multi-dose regimens</li>
            <li>Oral progestin regimens</li>
            <li>Tranexamic acid when appropriate</li>
            <li>Selected IV estrogen use in the right context</li>
        </ul>
    </div>
    <div class="card">
        <h3 style="font-weight: 700; margin-bottom: 0.75rem;">Escalate Instead When</h3>
        <ul class="space-y-2">
            <li>Hemodynamic instability or active heavy hemorrhage</li>
            <li>Contraindication to medical therapy</li>
            <li>Failed response to initial treatment</li>
            <li>Structural lesion or malignancy concern requiring procedure</li>
        </ul>
    </div>
</div>
HTML,
        'flashcards' => [
            [
                'tone' => 'primary',
                'front_eyebrow' => 'Recall',
                'front_title' => 'Medical Control',
                'front_body' => 'How do you choose the right acute AUB medication?',
                'back_eyebrow' => 'Pearl',
                'back_title' => 'Remember',
                'back_body' => 'The right acute AUB medication is the one that fits the patient’s bleeding severity and contraindications, not just the one we remember first.',
            ],
        ],
        'pearl' => 'The right acute AUB medication is the one that fits the patient’s bleeding severity and contraindications, not just the one we remember first.',
    ],
    [
        'nav_title' => 'Imaging',
        'title_html' => '<i class="fas fa-camera text-blue-100"></i> Ultrasound Is The Usual First Imaging Tool For Vaginal Bleeding',
        'subtitle' => 'Pregnancy status and age help determine what the ultrasound is trying to answer',
        'heading_html' => '<i class="fas fa-wave-square"></i> Imaging should define pregnancy location, structural causes, or endometrial risk',
        'content_html' => 'Pelvic ultrasound, often with both transabdominal and transvaginal views, is usually the most appropriate initial imaging study for abnormal vaginal bleeding. In early pregnancy, the key questions are pregnancy location, viability, and whether there is hemoperitoneum or adnexal concern. In nonpregnant AUB, ultrasound looks for fibroids, polyps, endometrial abnormalities, retained products, or other structural causes. MRI and sonohysterography are usually second-line rather than emergency default studies.',
        'extra_html' => <<<'HTML'
<div class="grid-3 mt-6">
    <div class="card">
        <h3 style="font-weight: 700; margin-bottom: 0.75rem;">Pregnancy Bleeding</h3>
        <p style="margin: 0;">Locate the pregnancy, assess viability, and look for ectopic clues.</p>
    </div>
    <div class="card">
        <h3 style="font-weight: 700; margin-bottom: 0.75rem;">Nonpregnant AUB</h3>
        <p style="margin: 0;">Look for fibroids, polyps, endometrial abnormalities, or retained material.</p>
    </div>
    <div class="card">
        <h3 style="font-weight: 700; margin-bottom: 0.75rem;">If Incomplete</h3>
        <p style="margin: 0;">Further endometrial evaluation, MRI, or procedural workup may follow based on risk and persistence.</p>
    </div>
</div>
HTML,
        'flashcards' => [
            [
                'tone' => 'info',
                'front_eyebrow' => 'Recall',
                'front_title' => 'Imaging',
                'front_body' => 'When does ultrasound answer the next question best in bleeding?',
                'back_eyebrow' => 'Pearl',
                'back_title' => 'Remember',
                'back_body' => 'In vaginal bleeding, ultrasound usually answers the next question best after the pregnancy status is known.',
            ],
        ],
        'pearl' => 'In vaginal bleeding, ultrasound usually answers the next question best after the pregnancy status is known.',
    ],
    [
        'nav_title' => 'Postmenopausal',
        'title_html' => '<i class="fas fa-ribbon text-fuchsia-100"></i> Postmenopausal Bleeding Is Cancer Until Efficiently Excluded',
        'subtitle' => 'Any bleeding after menopause deserves prompt and structured evaluation',
        'heading_html' => '<i class="fas fa-magnifying-glass"></i> The ED may not finish the full workup, but it must recognize the cancer-risk pathway',
        'content_html' => 'Bleeding after menopause requires prompt evaluation because endometrial cancer is a key concern. ACOG notes that transvaginal ultrasound can be an appropriate initial evaluation, and an endometrial thickness of 4 mm or less has a very high negative predictive value for endometrial cancer in patients with postmenopausal bleeding. Persistent, recurrent, or higher-risk bleeding requires biopsy or additional gynecologic evaluation even when the first step is nondiagnostic.',
        'extra_html' => <<<'HTML'
<div class="grid-2 mt-6">
    <div class="card">
        <h3 style="font-weight: 700; margin-bottom: 0.75rem;">Key ED Idea</h3>
        <ul class="space-y-2">
            <li>Postmenopausal bleeding is never routine</li>
            <li>Rule out severe bleeding now and malignancy pathway promptly</li>
            <li>Arrange reliable gynecologic follow-up if not admitted</li>
        </ul>
    </div>
    <div class="card">
        <h3 style="font-weight: 700; margin-bottom: 0.75rem;">Ultrasound Pearl</h3>
        <ul class="space-y-2">
            <li>TVUS can be the initial step</li>
            <li>Endometrial thickness 4 mm or less is reassuring</li>
            <li>Persistent bleeding still needs further evaluation</li>
        </ul>
    </div>
</div>
HTML,
        'micro_check' => [
            'tone' => 'warning',
            'eyebrow' => 'Risk check',
            'title' => 'Quick Postmenopausal Signal',
            'prompt' => 'What is the safest ED mindset toward vaginal bleeding after menopause?',
            'options' => [
                'A' => 'It is usually benign, so no evaluation is needed',
                'B' => 'Treat it as a prompt cancer-evaluation pathway until serious causes are excluded',
                'C' => 'It never needs ultrasound',
                'D' => 'It is the same as adolescent spotting',
            ],
            'answer' => 'B',
            'explanation' => 'Postmenopausal bleeding needs efficient evaluation to exclude endometrial carcinoma and related pathology.',
            'success_message' => 'Correct. Postmenopausal bleeding deserves prompt structured evaluation.',
            'failure_message' => 'Think of postmenopausal bleeding as a malignancy-risk pathway until it is evaluated properly.',
        ],
        'flashcards' => [
            [
                'tone' => 'warning',
                'front_eyebrow' => 'Recall',
                'front_title' => 'Postmenopausal',
                'front_body' => 'Can postmenopausal bleeding be dismissed if the patient looks well?',
                'back_eyebrow' => 'Pearl',
                'back_title' => 'Remember',
                'back_body' => 'Postmenopausal bleeding is a “do not minimize” complaint, even when the patient looks otherwise stable.',
            ],
        ],
        'pearl' => 'Postmenopausal bleeding is a “do not minimize” complaint, even when the patient looks otherwise stable.',
    ],
    [
        'nav_title' => 'Disposition',
        'title_html' => '<i class="fas fa-door-open text-teal-100"></i> Disposition Depends On Stability, Pregnancy, Bleeding Control, And Follow-Up Reliability',
        'subtitle' => 'Pain and bleeding control are not enough if the dangerous pathway is still unresolved',
        'heading_html' => '<i class="fas fa-clipboard-check"></i> A bleeding patient goes home safely only when the ED has addressed the high-risk branch intentionally',
        'content_html' => 'Admit or escalate patients with instability, heavy ongoing hemorrhage, symptomatic anemia, suspected ectopic pregnancy, pregnancy of unknown location with unsafe follow-up, severe early pregnancy loss complications, or bleeding requiring procedural control. Discharge is safest when the patient is stable, bleeding is controlled or mild, pregnancy questions are answered or safely arranged, anemia is acceptable, and follow-up is reliable. Return precautions should be explicit for syncope, worsening bleeding, severe pain, fever, or tissue passage concerns.',
        'extra_html' => <<<'HTML'
<div class="grid-2 mt-6">
    <div class="card" style="border-left: 4px solid var(--success);">
        <h3 style="font-weight: 700; margin-bottom: 0.75rem;">Safer Discharge Pattern</h3>
        <ul class="space-y-2">
            <li>Hemodynamically stable with controlled or low-volume bleeding</li>
            <li>Pregnancy and ectopic pathway addressed</li>
            <li>No severe anemia or urgent procedural need</li>
            <li>Clear follow-up and return precautions</li>
        </ul>
    </div>
    <div class="card" style="border-left: 4px solid var(--danger);">
        <h3 style="font-weight: 700; margin-bottom: 0.75rem;">Admit / Escalate</h3>
        <ul class="space-y-2">
            <li>Instability, syncope, transfusion need, or uncontrolled hemorrhage</li>
            <li>Suspected ectopic rupture or unclear pregnancy location with unsafe follow-up</li>
            <li>Post-procedural, malignant, or structural bleeding needing urgent intervention</li>
            <li>Diagnostic uncertainty in a patient who may deteriorate</li>
        </ul>
    </div>
</div>
HTML,
        'flashcards' => [
            [
                'tone' => 'success',
                'front_eyebrow' => 'Recall',
                'front_title' => 'Disposition',
                'front_body' => 'What three pathways must discharge prove are unlikely?',
                'back_eyebrow' => 'Pearl',
                'back_title' => 'Remember',
                'back_body' => 'The safest vaginal bleeding disposition is the one that proves why the patient is not on the hemorrhage, ectopic, or malignancy branch.',
            ],
        ],
        'pearl' => 'The safest vaginal bleeding disposition is the one that proves why the patient is not on the hemorrhage, ectopic, or malignancy branch.',
    ],
];

$quizData = [
    [
        'q' => 'What bedside test belongs early in most reproductive-age patients with acute vaginal bleeding?',
        'opts' => [
            'A' => 'ANA level',
            'B' => 'Pregnancy test',
            'C' => 'D-dimer',
            'D' => 'Lipase',
        ],
        'ans' => 'B',
        'exp' => 'Pregnancy status immediately changes the emergency differential and management of vaginal bleeding.',
    ],
    [
        'q' => 'Which bleeding patient should push ectopic pregnancy to the top of the ED differential?',
        'opts' => [
            'A' => 'Positive pregnancy test, pain, bleeding, and syncope',
            'B' => 'Postmenopausal spotting without pain',
            'C' => 'Stable chronic intermenstrual spotting with negative test',
            'D' => 'Normal menses with cramps',
        ],
        'ans' => 'A',
        'exp' => 'Pregnancy-associated bleeding with pain and syncope is classic ectopic rupture-aware territory.',
    ],
    [
        'q' => 'What is usually the first-line treatment approach for stable nonpregnant acute AUB if clinically appropriate?',
        'opts' => [
            'A' => 'Immediate hysterectomy for everyone',
            'B' => 'Medical management',
            'C' => 'No treatment at all',
            'D' => 'Routine CT angiography',
        ],
        'ans' => 'B',
        'exp' => 'ACOG recommends medical management as the initial treatment for most stable nonpregnant patients with acute AUB.',
    ],
    [
        'q' => 'What is usually the most appropriate initial imaging study for abnormal vaginal bleeding?',
        'opts' => [
            'A' => 'Pelvic ultrasound',
            'B' => 'Head CT',
            'C' => 'No imaging in any patient',
            'D' => 'Routine MRI for everyone',
        ],
        'ans' => 'A',
        'exp' => 'Pelvic ultrasound, often using both transabdominal and transvaginal approaches, is usually the initial imaging study.',
    ],
    [
        'q' => 'What is the safest clinical mindset toward postmenopausal bleeding?',
        'opts' => [
            'A' => 'It is usually trivial and can wait indefinitely',
            'B' => 'It should be evaluated promptly because malignancy must be excluded',
            'C' => 'It never needs ultrasound or biopsy planning',
            'D' => 'It is managed exactly like adolescent irregular bleeding',
        ],
        'ans' => 'B',
        'exp' => 'Postmenopausal bleeding requires prompt evaluation because endometrial carcinoma and related pathology must be excluded.',
    ],
];

$courseConfig = [
    'title' => 'Vaginal Bleeding',
    'subtitle' => 'Emergency Hemorrhage Triage, Pregnancy-First Evaluation, AUB, Ultrasound, and Safe Disposition',
    'author' => 'AAliMD',
    'year' => '2026',
    'theme' => 'theme-vaginal-bleeding.css',
    'estimated_minutes' => 22,
    'hero' => [
        'icon' => 'fas fa-droplet',
        'section_icon' => 'fas fa-notes-medical',
        'headline' => 'A practical ED framework for one of the most anxiety-provoking and high-risk gynecologic complaints',
        'body_html' => 'This course focuses on acute vaginal bleeding in emergency medicine: instability and hemorrhage first, pregnancy-first logic, ectopic pregnancy, early pregnancy loss, acute abnormal uterine bleeding, ultrasound-first imaging, postmenopausal bleeding risk, and the disposition decisions that prevent missed emergencies.',
        'stats' => [
            ['icon' => 'fas fa-book-open', 'title' => count($vaginalBleedingSlides) . ' Learning Slides', 'text' => 'From first-5-minute triage to discharge safety'],
            ['icon' => 'fas fa-triangle-exclamation', 'title' => 'Hemorrhage First', 'text' => 'Ectopic rupture, severe AUB, and postmenopausal cancer risk'],
            ['icon' => 'fas fa-clipboard-check', 'title' => count($quizData) . ' Quiz Questions', 'text' => 'Rapid retention check before completion'],
        ],
        'callout_icon' => 'fas fa-person-pregnant',
        'callout_title' => 'Core ED Theme',
        'callout_tone' => 'danger',
        'callout_body_html' => 'In acute vaginal bleeding, the safest first questions are: is the patient unstable, could this be pregnancy-related, and is there a hemorrhage, ectopic, or malignancy pathway that needs urgent control?',
    ],
    'objectives' => [
        [
            'title' => 'Knowledge Goals',
            'icon' => 'fas fa-lightbulb',
            'tone' => 'warning',
            'items' => [
                'Recognize the highest-risk bleeding pathways, especially ectopic pregnancy, major acute AUB, and postmenopausal malignancy risk',
                'Understand how pregnancy status changes the diagnostic pathway immediately',
                'Use ultrasound and structured bleeding classification to narrow the cause safely',
            ],
        ],
        [
            'title' => 'Clinical Skills',
            'icon' => 'fas fa-hand-holding-medical',
            'tone' => 'success',
            'items' => [
                'Perform a focused vaginal bleeding history and exam aimed at hemorrhage severity, pregnancy, and cancer-risk patterns',
                'Choose medical bleed control and imaging more intentionally in stable nonpregnant acute AUB',
                'Build safer observation, admission, and discharge plans around stability and follow-up reliability',
            ],
        ],
    ],
    'inline_style' => <<<'CSS'
.vbx-interactive-block {
    margin-top: 1.5rem;
    border: 1px solid rgba(190, 24, 93, 0.14);
    background:
        radial-gradient(circle at top left, rgba(244, 114, 182, 0.18), transparent 42%),
        linear-gradient(145deg, rgba(255, 251, 252, 0.96), rgba(255, 255, 255, 0.94));
    border-radius: 24px;
    padding: 1.2rem;
    box-shadow: 0 20px 40px rgba(136, 19, 55, 0.08);
}

.vbx-choice-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(180px, 1fr));
    gap: 0.85rem;
}

.vbx-choice {
    display: flex;
    align-items: flex-start;
    gap: 0.85rem;
    width: 100%;
    border: 1px solid rgba(190, 24, 93, 0.16);
    border-radius: 18px;
    padding: 0.95rem 1rem;
    background: rgba(255, 255, 255, 0.88);
    color: var(--text-main);
    text-align: left;
    transition: transform 0.18s ease, box-shadow 0.18s ease, border-color 0.18s ease, background 0.18s ease;
}

.vbx-choice:hover,
.vbx-choice:focus-visible {
    transform: translateY(-2px);
    border-color: rgba(190, 24, 93, 0.4);
    box-shadow: 0 12px 24px rgba(190, 24, 93, 0.16);
    outline: none;
}

.vbx-choice.is-active {
    background: linear-gradient(135deg, rgba(244, 114, 182, 0.2), rgba(251, 146, 60, 0.1));
    border-color: rgba(157, 23, 77, 0.5);
    box-shadow: 0 16px 30px rgba(190, 24, 93, 0.18);
}

.vbx-choice-icon {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    width: 2.5rem;
    height: 2.5rem;
    border-radius: 999px;
    background: linear-gradient(135deg, rgba(244, 114, 182, 0.18), rgba(251, 146, 60, 0.14));
    color: #9d174d;
    flex-shrink: 0;
}

.vbx-choice-body {
    display: flex;
    flex-direction: column;
    gap: 0.18rem;
}

.vbx-choice-body strong {
    font-size: 0.98rem;
    font-weight: 800;
}

.vbx-choice-body span {
    font-size: 0.83rem;
    color: var(--text-muted);
}

.vbx-detail-panel {
    margin-top: 1rem;
    border-radius: 20px;
    padding: 1rem 1.1rem;
    background: rgba(255, 255, 255, 0.84);
    border: 1px solid rgba(244, 114, 182, 0.16);
}

.vbx-detail-panel h4 {
    margin: 0 0 0.55rem;
    font-size: 1rem;
    font-weight: 800;
    color: #881337;
}

.vbx-detail-panel p {
    margin: 0;
    color: var(--text-main);
}

.vbx-detail-panel ul {
    margin: 0.9rem 0 0;
    padding-left: 1.15rem;
}

.vbx-detail-panel li + li {
    margin-top: 0.38rem;
}

body:is(html[data-theme="dark"], html.dark-mode, body.dark-mode, .dark-mode) .vbx-interactive-block {
    border-color: rgba(244, 114, 182, 0.2);
    background:
        radial-gradient(circle at top left, rgba(244, 114, 182, 0.16), transparent 42%),
        linear-gradient(145deg, rgba(30, 41, 59, 0.96), rgba(15, 23, 42, 0.94));
    box-shadow: 0 22px 42px rgba(15, 23, 42, 0.36);
}

body:is(html[data-theme="dark"], html.dark-mode, body.dark-mode, .dark-mode) .vbx-choice {
    background: rgba(15, 23, 42, 0.78);
    border-color: rgba(244, 114, 182, 0.2);
}

body:is(html[data-theme="dark"], html.dark-mode, body.dark-mode, .dark-mode) .vbx-choice.is-active {
    background: linear-gradient(135deg, rgba(244, 114, 182, 0.22), rgba(251, 146, 60, 0.14));
    border-color: rgba(251, 191, 36, 0.3);
}

body:is(html[data-theme="dark"], html.dark-mode, body.dark-mode, .dark-mode) .vbx-choice-icon {
    color: #f9a8d4;
    background: linear-gradient(135deg, rgba(244, 114, 182, 0.22), rgba(251, 146, 60, 0.16));
}

body:is(html[data-theme="dark"], html.dark-mode, body.dark-mode, .dark-mode) .vbx-choice-body strong,
body:is(html[data-theme="dark"], html.dark-mode, body.dark-mode, .dark-mode) .vbx-detail-panel h4,
body:is(html[data-theme="dark"], html.dark-mode, body.dark-mode, .dark-mode) .vbx-detail-panel p,
body:is(html[data-theme="dark"], html.dark-mode, body.dark-mode, .dark-mode) .vbx-detail-panel li {
    color: #f8fafc;
}

body:is(html[data-theme="dark"], html.dark-mode, body.dark-mode, .dark-mode) .vbx-choice-body span {
    color: #cbd5e1;
}

body:is(html[data-theme="dark"], html.dark-mode, body.dark-mode, .dark-mode) .vbx-detail-panel {
    background: rgba(15, 23, 42, 0.74);
    border-color: rgba(244, 114, 182, 0.18);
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
        initChoiceBlock('[data-vbx-triage-root]', 'data-vbx-triage', 'data-vbx-triage-detail');
        initChoiceBlock('[data-vbx-preg-root]', 'data-vbx-preg', 'data-vbx-preg-detail');
        initChoiceBlock('[data-vbx-pattern-root]', 'data-vbx-pattern', 'data-vbx-pattern-detail');
    });
})();
JS,
    'slides' => $vaginalBleedingSlides,
    'summary' => [
        'core_points' => [
            'Acute vaginal bleeding begins with stability and pregnancy testing',
            'Pregnancy-associated bleeding should be treated as ectopic-risk bleeding until pregnancy location is proven',
            'Stable nonpregnant acute AUB is usually managed medically first when appropriate',
            'Postmenopausal bleeding is a prompt malignancy-evaluation pathway, not a complaint to minimize',
        ],
        'pearl_points' => [
            'A pregnancy test belongs early in most reproductive-age bleeding evaluations',
            'Heavy bleeding with syncope or hypotension is a resuscitation problem before it is a diagnostic puzzle',
            'Ultrasound is usually the first imaging step after the pregnancy question is answered',
            'A bleeding discharge is safe only when the hemorrhage and ectopic pathways are intentionally addressed',
        ],
        'callout_html' => 'Use the quiz to lock in pregnancy-first bleeding triage, ectopic red flags, stable nonpregnant AUB medical management, ultrasound-first imaging, and prompt evaluation of postmenopausal bleeding.',
    ],
    'quiz' => $quizData,
    'references' => [
        [
            'title' => 'Pregnancy-Related Bleeding',
            'icon' => 'fas fa-person-pregnant',
            'tone' => 'primary',
            'items' => [
                [
                    'text' => 'ACOG Practice Bulletin: Tubal Ectopic Pregnancy',
                    'url' => 'https://pubmed.ncbi.nlm.nih.gov/29470343/',
                ],
                [
                    'text' => 'ACOG Early Pregnancy Loss Practice Bulletin',
                    'url' => 'https://www.acog.org/clinical/clinical-guidance/practice-bulletin/articles/2018/11/early-pregnancy-loss',
                ],
            ],
        ],
        [
            'title' => 'AUB And Imaging Guidance',
            'icon' => 'fas fa-camera',
            'tone' => 'warning',
            'items' => [
                [
                    'text' => 'ACOG Management of Acute Abnormal Uterine Bleeding in Nonpregnant Reproductive-Aged Women',
                    'url' => 'https://www.acog.org/clinical/clinical-guidance/committee-opinion/articles/2013/04/management-of-acute-abnormal-uterine-bleeding-in-nonpregnant-reproductive-aged-women',
                ],
                [
                    'text' => 'ACR Appropriateness Criteria: Abnormal Uterine Bleeding',
                    'url' => 'https://pubmed.ncbi.nlm.nih.gov/33153547/',
                ],
                [
                    'text' => 'ACOG: Evaluating the Endometrium in Women With Postmenopausal Bleeding',
                    'url' => 'https://www.acog.org/clinical/clinical-guidance/committee-opinion/articles/2018/05/the-role-of-transvaginal-ultrasonography-in-evaluating-the-endometrium-of-women-with-postmenopausal-bleeding',
                ],
            ],
        ],
    ],
    'completion_cards' => [
        [
            'icon' => 'fas fa-book-medical',
            'title' => 'Knowledge Acquired',
            'text' => 'You reinforced the high-risk bleeding pathways that change emergency vaginal bleeding care.',
        ],
        [
            'icon' => 'fas fa-user-md',
            'title' => 'Clinical Skills',
            'text' => 'You improved your ability to separate hemorrhage, pregnancy-related bleeding, nonpregnant AUB, and postmenopausal risk in the ED.',
        ],
        [
            'icon' => 'fas fa-award',
            'title' => 'Operational Readiness',
            'text' => 'You now have a stronger quick-reference framework for avoiding missed ectopic pregnancy, severe AUB, and postmenopausal malignancy pathways.',
        ],
    ],
    'completion_message' => 'You have successfully completed the Vaginal Bleeding course.',
];

require_once __DIR__ . '/../../includes/course_shell_renderer.php';
