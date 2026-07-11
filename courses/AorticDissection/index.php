<?php
/** @note PHP 8.4+ runtime target (EduBasic modernization) */
if (!function_exists('aorticDissectionEscape')) {
    function aorticDissectionEscape(string $value): string
    {
        return htmlspecialchars($value, ENT_QUOTES, 'UTF-8');
    }
}

$aorticSlides = [
    [
        'nav_title' => 'Pathophysiology',
        'title' => 'Pathophysiology',
        'subtitle' => 'The Intimal Tear',
        'heading' => 'How Dissections Form',
        'content_html' => 'An aortic dissection begins with a tear in the innermost layer of the aortic wall (the intima). Blood surges through this tear, separating the intima from the media and creating a "false lumen." This false lumen can propagate proximally towards the heart or distally down the descending aorta, compromising blood flow to vital organs.',
        'flashcards' => [
            [
                'tone' => 'primary',
                'front_eyebrow' => 'Recall',
                'front_title' => 'Pathophysiology',
                'front_body' => 'Where do aortic tears most commonly start?',
                'back_eyebrow' => 'Pearl',
                'back_title' => 'Remember',
                'back_body' => 'The tear most commonly occurs in regions of high shear stress: the right lateral wall of the ascending aorta or the descending aorta distal to the ligamentum arteriosum.',
            ],
        ],
        'pearl' => 'The tear most commonly occurs in regions of high shear stress: the right lateral wall of the ascending aorta or the descending aorta distal to the ligamentum arteriosum.',
    ],
    [
        'nav_title' => 'Stanford A vs B',
        'title' => 'Stanford Classification',
        'subtitle' => 'Type A vs Type B',
        'heading' => 'Anatomy Dictates Management',
        'content_html' => '<strong>Stanford Type A:</strong> Involves the ascending aorta (regardless of site of tear). This is a surgical emergency due to risk of cardiac tamponade, aortic regurgitation, and coronary artery occlusion. <br><br><strong>Stanford Type B:</strong> Involves ONLY the descending aorta (distal to the left subclavian artery). Generally managed medically unless complications arise (e.g., malperfusion).',
        'extra_html' => <<<'HTML'
<div class="adx-lab mt-6" data-adx-type-root>
    <div class="adx-lab__intro">
        <span class="adx-lab__eyebrow">Quick anatomy drill</span>
        <h3>Choose the dissection pattern and see the immediate lane</h3>
        <p>The old bedside teaching point still matters: anatomy decides urgency before the rest of the workup feels complete.</p>
    </div>
    <div class="adx-chip-grid">
        <button type="button" class="adx-chip is-active" data-key="typea">
            <span class="adx-chip__title">Type A</span>
            <span class="adx-chip__meta">Any ascending involvement</span>
        </button>
        <button type="button" class="adx-chip" data-key="typeb">
            <span class="adx-chip__title">Type B</span>
            <span class="adx-chip__meta">Descending only</span>
        </button>
        <button type="button" class="adx-chip" data-key="compb">
            <span class="adx-chip__title">Complicated B</span>
            <span class="adx-chip__meta">Rupture, pain, malperfusion</span>
        </button>
        <button type="button" class="adx-chip" data-key="pitfall">
            <span class="adx-chip__title">Common pitfall</span>
            <span class="adx-chip__meta">The anatomy trap that hurts patients</span>
        </button>
    </div>
    <div class="adx-panel">
        <div class="adx-panel__eyebrow" data-role="eyebrow">Stanford branch</div>
        <h3 data-role="title">Type A</h3>
        <p data-role="body">Any ascending aortic involvement is a Type A dissection, no matter where the primary tear started.</p>
        <div class="adx-panel__grid">
            <div class="adx-panel__fact">
                <span data-role="signal_label">What matters</span>
                <p data-role="signal">Tamponade, coronary involvement, acute AR, and rupture risk make this a surgical emergency.</p>
            </div>
            <div class="adx-panel__fact">
                <span data-role="move_label">Best next move</span>
                <p data-role="move">Call cardiothoracic surgery immediately, control pain and heart rate, and move toward definitive aortic-center care fast.</p>
            </div>
        </div>
    </div>
</div>
HTML,
        'flashcards' => [
            [
                'tone' => 'info',
                'front_eyebrow' => 'Recall',
                'front_title' => 'Stanford A vs B',
                'front_body' => 'When is a dissection Type A and why does it matter?',
                'back_eyebrow' => 'Pearl',
                'back_title' => 'Remember',
                'back_body' => 'If the ascending aorta is involved at all, it is a Type A dissection and requires immediate surgical consultation.',
            ],
        ],
        'pearl' => 'If the ascending aorta is involved at all, it is a Type A dissection and requires immediate surgical consultation.',
    ],
    [
        'nav_title' => 'Presentation',
        'title' => 'Clinical Presentation',
        'subtitle' => 'The "Tearing" Pain',
        'heading' => 'Recognizing the Classic Symptoms',
        'content_html' => 'The most common symptom is abrupt onset of severe "tearing" or "ripping" chest or back pain. Unlike acute coronary syndrome (ACS), which often crescendos, dissection pain is typically maximal at onset. The pain may migrate as the dissection propagates down the aorta.',
        'flashcards' => [
            [
                'tone' => 'warning',
                'front_eyebrow' => 'Recall',
                'front_title' => 'Presentation',
                'front_body' => 'How can dissection present without classic chest pain?',
                'back_eyebrow' => 'Pearl',
                'back_title' => 'Remember',
                'back_body' => 'Beware of painless dissections, which can present primarily with neurologic deficits such as syncope or stroke due to carotid or spinal artery involvement.',
            ],
        ],
        'pearl' => 'Beware of painless dissections, which can present primarily with neurologic deficits such as syncope or stroke due to carotid or spinal artery involvement.',
    ],
    [
        'nav_title' => 'High-Risk History',
        'title' => 'High-Risk History',
        'subtitle' => 'Who Deserves More Suspicion',
        'heading' => 'History Clues That Increase Pretest Probability',
        'content_html' => 'Known thoracic aneurysm, connective tissue disease (e.g., Marfan syndrome), bicuspid aortic valve, recent aortic manipulation, resistant hypertension, stimulant use, and a family history of acute aortic syndrome should all raise suspicion. Pregnancy and the early postpartum period also increase risk, especially in patients with underlying aortopathy.',
        'flashcards' => [
            [
                'tone' => 'success',
                'front_eyebrow' => 'Recall',
                'front_title' => 'High-Risk History',
                'front_body' => 'When should a normal ECG/CXR NOT reassure you in chest/back pain?',
                'back_eyebrow' => 'Pearl',
                'back_title' => 'Remember',
                'back_body' => 'When the pain is abrupt and the history includes an aortic risk factor, do not let an initially normal ECG or chest X-ray falsely reassure you.',
            ],
        ],
        'pearl' => 'When the pain is abrupt and the history includes an aortic risk factor, do not let an initially normal ECG or chest X-ray falsely reassure you.',
    ],
    [
        'nav_title' => 'Physical Exam',
        'title' => 'Physical Exam',
        'subtitle' => 'Targeted Assessment',
        'heading' => 'Finding the Clues',
        'content_html' => 'Key physical exam findings include pulse deficits (comparing radials or femorals), a blood pressure differential of more than 20 mmHg between arms, and a new diastolic murmur of aortic regurgitation. Also assess for signs of malperfusion, such as a cold extremity or focal neurologic deficits.',
        'flashcards' => [
            [
                'tone' => 'primary',
                'front_eyebrow' => 'Recall',
                'front_title' => 'Physical Exam',
                'front_body' => 'Do symmetric pulses rule out aortic dissection?',
                'back_eyebrow' => 'Pearl',
                'back_title' => 'Remember',
                'back_body' => 'Normal symmetric pulses do not rule out an aortic dissection. Up to 80% of patients have symmetric pulses on initial presentation.',
            ],
        ],
        'pearl' => 'Normal symmetric pulses do not rule out an aortic dissection. Up to 80% of patients have symmetric pulses on initial presentation.',
    ],
    [
        'nav_title' => 'ADD-RS & D-dimer',
        'title' => 'Risk Stratification',
        'subtitle' => 'ADD-RS and D-Dimer',
        'heading' => 'Using Decision Tools Carefully',
        'content_html' => 'The Aortic Dissection Detection Risk Score (ADD-RS) helps structure bedside suspicion using high-risk history, exam findings, and imaging clues. In selected low-risk patients, a low ADD-RS combined with a negative D-dimer can support further rule-out pathways, but neither test should override strong clinical suspicion.',
        'flashcards' => [
            [
                'tone' => 'info',
                'front_eyebrow' => 'Recall',
                'front_title' => 'ADD-RS & D-dimer',
                'front_body' => 'Can D-dimer stand alone to rule out acute aortic syndrome?',
                'back_eyebrow' => 'Pearl',
                'back_title' => 'Remember',
                'back_body' => 'Do not use D-dimer as a stand-alone rule-out test when the story sounds like acute aortic syndrome. If suspicion remains moderate or high, proceed to definitive imaging.',
            ],
        ],
        'pearl' => 'Do not use D-dimer as a stand-alone rule-out test when the story sounds like acute aortic syndrome. If suspicion remains moderate or high, proceed to definitive imaging.',
    ],
    [
        'nav_title' => 'ECG and CXR',
        'title' => 'Initial Diagnostics',
        'subtitle' => 'CXR and ECG',
        'heading' => 'Ruling Out STEMI and Identifying Signs',
        'content_html' => 'ECG is crucial to rule out STEMI, but remember that a Type A dissection can involve the right coronary artery and cause an inferior STEMI pattern. Chest X-ray classically shows a widened mediastinum or abnormal aortic contour.',
        'flashcards' => [
            [
                'tone' => 'warning',
                'front_eyebrow' => 'Recall',
                'front_title' => 'ECG and CXR',
                'front_body' => 'How often is CXR completely normal in confirmed dissection?',
                'back_eyebrow' => 'Pearl',
                'back_title' => 'Remember',
                'back_body' => 'Roughly 12-20% of patients with a confirmed aortic dissection have a completely normal chest X-ray. Do not rely on CXR to rule it out.',
            ],
        ],
        'pearl' => 'Roughly 12-20% of patients with a confirmed aortic dissection have a completely normal chest X-ray. Do not rely on CXR to rule it out.',
    ],
    [
        'nav_title' => 'Differential',
        'title' => 'Differential Diagnosis',
        'subtitle' => 'Dissection vs Other Killers',
        'heading' => 'Comparing Dangerous Chest Pain Patterns',
        'content_html' => 'The differential includes ACS, pulmonary embolism, esophageal rupture, tension pneumothorax, pericardial tamponade, and perforated abdominal catastrophe. Dissection overlaps with ACS more than many clinicians expect because it may produce ischemic ECG changes, troponin elevation, and diaphoresis. The pain tempo, pulse findings, and neurologic or limb symptoms often provide the best separation.',
        'flashcards' => [
            [
                'tone' => 'success',
                'front_eyebrow' => 'Recall',
                'front_title' => 'Differential',
                'front_body' => 'Why must you pause before anticoagulating severe chest pain?',
                'back_eyebrow' => 'Pearl',
                'back_title' => 'Remember',
                'back_body' => 'Dissection is one of the most important reasons not to reflexively anticoagulate every severe chest pain patient before you finish the bedside exam.',
            ],
        ],
        'pearl' => 'Dissection is one of the most important reasons not to reflexively anticoagulate every severe chest pain patient before you finish the bedside exam.',
        'extra_html' => '<div class="card mt-6"><h3 style="font-weight:700; margin-bottom:1rem;"><i class="fas fa-table" style="color: var(--primary);"></i> Differential Table</h3><table style="width:100%; border-collapse: collapse;"><thead><tr><th style="text-align:left; padding:0.75rem; border-bottom:1px solid #d1d5db;">Diagnosis</th><th style="text-align:left; padding:0.75rem; border-bottom:1px solid #d1d5db;">Typical Pattern</th><th style="text-align:left; padding:0.75rem; border-bottom:1px solid #d1d5db;">Clue</th></tr></thead><tbody><tr><td style="padding:0.75rem; border-bottom:1px solid #e5e7eb;">ACS</td><td style="padding:0.75rem; border-bottom:1px solid #e5e7eb;">Pressure, crescendo pain</td><td style="padding:0.75rem; border-bottom:1px solid #e5e7eb;">Dynamic ischemic ECG</td></tr><tr><td style="padding:0.75rem; border-bottom:1px solid #e5e7eb;">Pulmonary embolism</td><td style="padding:0.75rem; border-bottom:1px solid #e5e7eb;">Dyspnea, pleuritic pain</td><td style="padding:0.75rem; border-bottom:1px solid #e5e7eb;">Hypoxemia, RV strain</td></tr><tr><td style="padding:0.75rem;">Aortic dissection</td><td style="padding:0.75rem;">Abrupt maximal pain</td><td style="padding:0.75rem;">Pulse/BP differential, neuro deficit</td></tr></tbody></table></div>',
    ],
    [
        'nav_title' => 'CTA and TEE',
        'title' => 'Advanced Imaging',
        'subtitle' => 'The Gold Standard',
        'heading' => 'Confirming the Diagnosis',
        'content_html' => 'CTA (CT angiography) of the chest, abdomen, and pelvis is the gold standard imaging modality. It identifies the intimal flap, true and false lumens, and any branch vessel involvement. Transesophageal echocardiography (TEE) is an excellent alternative for unstable patients who cannot go to the scanner.',
        'pearl' => 'Always order the CTA to include the abdomen and pelvis to evaluate for mesenteric, renal, or iliac artery malperfusion.',
    ],
    [
        'nav_title' => 'POCUS Limits',
        'title' => 'Bedside Imaging',
        'subtitle' => 'POCUS and TEE',
        'heading' => 'What Ultrasound Can and Cannot Do',
        'content_html' => 'Focused cardiac ultrasound may identify pericardial effusion, a dilated aortic root, severe aortic regurgitation, or a gross proximal intimal flap, especially in Type A disease. It is not sensitive enough to exclude dissection. TEE is far more accurate and can rapidly define proximal disease in unstable patients or in those who should not leave the resuscitation bay.',
        'pearl' => 'Use POCUS as an acceleration tool, not a rule-out test. A negative bedside ultrasound should never cancel a CTA or TEE when suspicion is real.',
    ],
    [
        'nav_title' => 'Disposition',
        'title' => 'Complications and Disposition',
        'subtitle' => 'Malperfusion, Rupture, and Transfer',
        'heading' => 'Recognizing Who Needs Immediate Intervention',
        'content_html' => 'Type A dissections require emergent cardiothoracic surgery. Type B dissections are initially medical unless they are complicated by rupture, refractory pain, uncontrolled hypertension, rapid expansion, or branch-vessel malperfusion (e.g., stroke, mesenteric ischemia, renal failure, limb ischemia). Complicated Type B disease generally requires urgent endovascular or surgical consultation, often for TEVAR.',
        'pearl' => 'Early transfer to an experienced aortic center matters. Call surgery and the receiving center as soon as the diagnosis is suspected or confirmed, not after medical management is "finished."',
    ],
    [
        'nav_title' => 'Malperfusion',
        'title' => 'Malperfusion Syndromes',
        'subtitle' => 'Branch Vessel Ischemia',
        'heading' => 'The Organ Systems at Risk',
        'content_html' => 'The false lumen can obstruct branch vessels dynamically or statically. Coronary involvement causes myocardial ischemia. Carotid involvement causes stroke or syncope. Mesenteric ischemia may present with pain out of proportion. Renal ischemia worsens hypertension and kidney injury. Iliac or femoral involvement may present with a cold, pulseless limb. These findings transform both urgency and consultation needs.',
        'pearl' => 'Do not stop after identifying the diagnosis. You still need to identify which organs are being threatened right now.',
    ],
    [
        'nav_title' => 'Heart Rate First',
        'title' => 'Acute Management - Step 1',
        'subtitle' => 'Anti-Impulse Therapy',
        'heading' => 'Heart Rate Control First',
        'content_html' => 'The primary goal is to minimize aortic wall shear stress (dP/dt). You must lower the heart rate first. Target a heart rate below 60 bpm. Intravenous beta-blockers like esmolol (short-acting, titratable) or labetalol (mixed alpha/beta) are the agents of choice.',
        'pearl' => 'Never give a vasodilator like nitroprusside before adequate beta-blockade. Lowering blood pressure alone causes reflex tachycardia, which increases shear stress and propagates the dissection.',
    ],
    [
        'nav_title' => 'Blood Pressure',
        'title' => 'Acute Management - Step 2',
        'subtitle' => 'Blood Pressure Control',
        'heading' => 'Lowering the Pressure',
        'content_html' => 'Once the heart rate is controlled below 60 bpm, target a systolic blood pressure between 100 and 120 mmHg. If beta-blockers alone do not achieve this, add a potent intravenous vasodilator such as nicardipine, clevidipine, or nitroprusside.',
        'pearl' => 'Provide adequate analgesia, such as fentanyl or morphine. Pain causes a sympathetic surge, elevating both heart rate and blood pressure, making medical management impossible.',
    ],
    [
        'nav_title' => 'Drug Sequence',
        'title' => 'Drug Strategy',
        'subtitle' => 'Medication Sequence and Targets',
        'heading' => 'The Anti-Impulse Algorithm',
        'content_html' => 'A practical drug sequence is: analgesia, beta-blocker titration, then vasodilator only if blood pressure remains above target. Esmolol is attractive when you need minute-to-minute control. Labetalol is useful when both alpha and beta blockade are desirable. Nicardipine or clevidipine is commonly added after rate control if the systolic pressure remains too high.',
        'pearl' => 'The treatment algorithm is about shear control, not just a pretty blood pressure number on the monitor.',
        'extra_html' => <<<'HTML'
<div class="highlight-box success mt-6"><h4 style="font-weight:700; margin-bottom:0.5rem;"><i class="fas fa-diagram-project"></i> Anti-Impulse Algorithm</h4><p style="margin:0;">Pain control -&gt; start IV beta-blocker -&gt; titrate HR below 60 bpm -&gt; add vasodilator if SBP remains above 120 mmHg -&gt; repeat neurovascular exam and prepare transfer or operative pathway.</p></div>
<div class="adx-lab mt-6" data-adx-treatment-root>
    <div class="adx-lab__intro">
        <span class="adx-lab__eyebrow">Restore the anti-impulse sequence drill</span>
        <h3>Pick the step you are about to take</h3>
        <p>The order matters because a beautiful blood pressure number can still hide worsening shear stress.</p>
    </div>
    <div class="adx-chip-grid">
        <button type="button" class="adx-chip is-active" data-key="pain">
            <span class="adx-chip__title">Pain first</span>
            <span class="adx-chip__meta">Lower catecholamine drive</span>
        </button>
        <button type="button" class="adx-chip" data-key="beta">
            <span class="adx-chip__title">Beta-blocker</span>
            <span class="adx-chip__meta">Heart rate below 60</span>
        </button>
        <button type="button" class="adx-chip" data-key="vasodilator">
            <span class="adx-chip__title">Vasodilator later</span>
            <span class="adx-chip__meta">Only after rate control</span>
        </button>
        <button type="button" class="adx-chip" data-key="reassess">
            <span class="adx-chip__title">Reassess & transfer</span>
            <span class="adx-chip__meta">Trend organs and trajectory</span>
        </button>
    </div>
    <div class="adx-panel">
        <div class="adx-panel__eyebrow" data-role="eyebrow">Anti-impulse step</div>
        <h3 data-role="title">Pain control</h3>
        <p data-role="body">Pain is a hemodynamic problem in dissection because catecholamine surge worsens heart rate, blood pressure, and shear stress.</p>
        <div class="adx-panel__grid">
            <div class="adx-panel__fact">
                <span data-role="signal_label">What matters</span>
                <p data-role="signal">Analgesia is not optional comfort care here. It is part of treatment.</p>
            </div>
            <div class="adx-panel__fact">
                <span data-role="move_label">Best next move</span>
                <p data-role="move">Treat pain early while monitors, IV access, and definitive planning continue in parallel.</p>
            </div>
        </div>
    </div>
</div>
HTML,
        'flashcards' => [
            [
                'tone' => 'danger',
                'front_eyebrow' => 'Priority',
                'front_title' => 'What comes first?',
                'front_body' => 'Name the first hemodynamic target before you start chasing the blood pressure.',
                'back_eyebrow' => 'Answer',
                'back_title' => 'Heart rate first',
                'back_body' => 'Lower the heart rate below 60 bpm with IV beta-blockade before adding a vasodilator.',
            ],
            [
                'tone' => 'warning',
                'front_eyebrow' => 'Target',
                'front_title' => 'Blood pressure goal',
                'front_body' => 'Once rate control is in place, what systolic range are you aiming for?',
                'back_eyebrow' => 'Answer',
                'back_title' => 'SBP 100-120 mmHg',
                'back_body' => 'After beta-blockade, titrate the blood pressure into a controlled range without provoking reflex tachycardia.',
            ],
            [
                'tone' => 'info',
                'front_eyebrow' => 'Pitfall',
                'front_title' => 'Why not vasodilator first?',
                'front_body' => 'Flip this card if you are tempted to treat the monitor before the physiology.',
                'back_eyebrow' => 'Reason',
                'back_title' => 'Reflex tachycardia worsens shear stress',
                'back_body' => 'Dropping pressure before beta-blockade can increase heart rate and propagate the dissection.',
            ],
        ],
    ],
    [
        'nav_title' => 'Monitoring',
        'title' => 'Analgesia and Monitoring',
        'subtitle' => 'More Than Symptom Relief',
        'heading' => 'Resuscitation Bay Management',
        'content_html' => 'Continuous cardiac monitoring, frequent blood pressure checks, large-bore IV access, type and screen, and cross-sectional imaging coordination all happen alongside medication titration. Pain control is therapeutic because severe pain drives catecholamine surge and worsens aortic wall stress. Repeated neurologic and perfusion exams are essential because the exam can evolve as the dissection extends.',
        'pearl' => 'A patient who looks calmer after analgesia but develops a new pulse deficit or confusion is getting worse, not better.',
    ],
    [
        'nav_title' => 'Transfer',
        'title' => 'Transfer Workflow',
        'subtitle' => 'Moving Fast Without Losing Control',
        'heading' => 'What to Send With the Patient',
        'content_html' => 'When definitive surgery or endovascular therapy is unavailable locally, organize transfer as early as possible. Send the CTA images, medication drips with current rates, hemodynamic targets, blood availability, and the trend of neurovascular findings. Tell the receiving team whether the patient has tamponade, malperfusion, refractory pain, or the need for emergent airway control.',
        'pearl' => 'The best transfer is not simply rapid. It is rapid, hemodynamically controlled, and clearly communicated.',
        'extra_html' => '<div class="card mt-6"><h3 style="font-weight:700; margin-bottom:1rem;"><i class="fas fa-clipboard-check" style="color: var(--success);"></i> Transfer Checklist Table</h3><table style="width:100%; border-collapse: collapse;"><tbody><tr><td style="padding:0.75rem; border-bottom:1px solid #e5e7eb;">Imaging</td><td style="padding:0.75rem; border-bottom:1px solid #e5e7eb;">CTA chest/abdomen/pelvis pushed to receiving center</td></tr><tr><td style="padding:0.75rem; border-bottom:1px solid #e5e7eb;">Drips</td><td style="padding:0.75rem; border-bottom:1px solid #e5e7eb;">Current beta-blocker or vasodilator doses and targets</td></tr><tr><td style="padding:0.75rem;">Complications</td><td style="padding:0.75rem;">Tamponade, neurologic findings, limb or mesenteric ischemia</td></tr></tbody></table></div>',
    ],
    [
        'nav_title' => 'Pitfalls',
        'title' => 'Pitfalls',
        'subtitle' => 'Common Errors That Harm Patients',
        'heading' => 'Avoidable Missteps',
        'content_html' => 'Major pitfalls include anchoring on ACS too early, delaying imaging because the chest X-ray is normal, giving vasodilators before rate control, under-recognizing painless presentations, and failing to reassess for malperfusion after treatment begins. Another frequent error is not involving definitive consultants until after the entire workup is completed locally.',
        'pearl' => 'In dissection, diagnostic delay and communication delay are both treatment delays.',
    ],
    [
        'nav_title' => 'IMH and Ulcer',
        'title' => 'Related Acute Aortic Syndromes',
        'subtitle' => 'IMH and Penetrating Ulcer',
        'heading' => 'The Broader Family',
        'content_html' => 'Intramural hematoma and penetrating atherosclerotic ulcer belong to the same acute aortic syndrome family. Their presentation, imaging pathway, and early blood pressure goals are similar to classic dissection. Some patients will not have a visible flap but still need the same disciplined anti-impulse therapy and urgent aortic specialist involvement.',
        'pearl' => 'If the radiology report says intramural hematoma or penetrating ulcer, do not mentally downgrade the urgency. The same aortic principles still apply.',
    ],
    [
        'nav_title' => 'Operative Handoff',
        'title' => 'Operative Priorities',
        'subtitle' => 'What Surgery Needs to Know',
        'heading' => 'Preparing the Patient for Definitive Care',
        'content_html' => 'As soon as definitive teams are engaged, communicate whether the patient has tamponade, coronary ischemia, severe aortic regurgitation, stroke symptoms, limb ischemia, or evidence of rupture. Continue anti-impulse therapy, maintain IV access and blood availability, and avoid unnecessary delays for low-yield testing once the diagnosis is established.',
        'pearl' => 'The handoff should answer three questions clearly: where is the dissection, what organs are threatened, and how stable is the patient right now?',
    ],
];

$quizData = [
    [
        'q' => 'Which of the following describes a Stanford Type A dissection?',
        'opts' => [
            'A' => 'Involves the descending aorta only, distal to the left subclavian.',
            'B' => 'Involves the ascending aorta, regardless of the site of the primary tear.',
            'C' => 'An intramural hematoma that does not progress.',
            'D' => 'Only involves the aortic arch without ascending involvement.',
        ],
        'ans' => 'B',
        'exp' => 'Stanford Type A involves the ascending aorta. It is considered a surgical emergency due to the high risk of catastrophic complications like cardiac tamponade or coronary occlusion.',
    ],
    [
        'q' => 'Which characteristic of chest pain is most specific for aortic dissection?',
        'opts' => [
            'A' => 'Crescendo pain that builds up over several hours.',
            'B' => 'Pleuritic chest pain aggravated by breathing.',
            'C' => 'Abrupt, sudden-onset pain that is maximal at its inception.',
            'D' => 'Dull, aching pain radiating to the jaw.',
        ],
        'ans' => 'C',
        'exp' => 'Dissection pain is characteristically abrupt and maximal at onset ("tearing" or "ripping"). ACS pain is typically gradual and building (crescendo).',
    ],
    [
        'q' => 'What is the most critical first step in the medical management of acute dissection?',
        'opts' => [
            'A' => 'Lowering the blood pressure rapidly with nitroprusside.',
            'B' => 'Lowering the heart rate to below 60 bpm using beta-blockers.',
            'C' => 'Administering aspirin and clopidogrel immediately.',
            'D' => 'Performing a stat D-dimer test.',
        ],
        'ans' => 'B',
        'exp' => 'Heart rate control must always precede blood pressure control to reduce aortic wall shear stress (dP/dt). Giving vasodilators first causes reflex tachycardia and can tear the aorta further.',
    ],
    [
        'q' => 'A normal chest X-ray safely rules out an aortic dissection.',
        'opts' => [
            'A' => 'True',
            'B' => 'False',
            'C' => 'Only if the patient is under 50.',
            'D' => 'Only if D-dimer is also negative.',
        ],
        'ans' => 'B',
        'exp' => 'False. Between 12% and 20% of patients with an acute aortic dissection will have a completely normal chest X-ray.',
    ],
    [
        'q' => 'Which imaging modality is the gold standard for diagnosing aortic dissection in the emergency department?',
        'opts' => [
            'A' => 'Transthoracic echocardiogram (TTE)',
            'B' => 'Chest X-ray',
            'C' => 'CT angiography (CTA) of the chest, abdomen, and pelvis',
            'D' => 'Magnetic resonance imaging (MRI)',
        ],
        'ans' => 'C',
        'exp' => 'CTA is rapid, highly sensitive and specific, and determines the extent of the dissection plus involvement of branch vessels and malperfusion.',
    ],
];

$courseConfig = [
    'title' => 'Aortic Dissection',
    'subtitle' => 'Critical Assessment and Rapid Management',
    'author' => 'AAliMD',
    'year' => '2026',
    'theme' => 'theme-standard.css',
    'estimated_minutes' => 20,
    'inline_style' => <<<'CSS'
.adx-lab {
    display: grid;
    gap: 1rem;
}

.adx-lab__intro {
    padding: 1rem 1.1rem;
    border-radius: 1.15rem;
    border: 1px solid rgba(239, 68, 68, 0.16);
    background: linear-gradient(135deg, rgba(239, 68, 68, 0.08), rgba(59, 130, 246, 0.08));
}

.adx-lab__eyebrow,
.adx-panel__eyebrow {
    display: inline-flex;
    font-size: 0.72rem;
    font-weight: 800;
    letter-spacing: 0.14em;
    text-transform: uppercase;
    color: var(--danger);
    margin-bottom: 0.5rem;
}

.adx-lab__intro h3,
.adx-panel h3 {
    margin: 0 0 0.45rem;
    font-size: 1.08rem;
    font-weight: 800;
    color: var(--text-main);
}

.adx-lab__intro p,
.adx-panel p {
    margin: 0;
    color: var(--text-muted);
    line-height: 1.6;
}

.adx-chip-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(170px, 1fr));
    gap: 0.85rem;
}

.adx-chip {
    appearance: none;
    border: 1px solid rgba(239, 68, 68, 0.16);
    border-radius: 1.05rem;
    padding: 0.95rem 1rem;
    text-align: left;
    cursor: pointer;
    color: var(--text-main);
    background: linear-gradient(180deg, rgba(255, 255, 255, 0.96), rgba(248, 250, 252, 0.96));
    box-shadow: 0 18px 34px rgba(15, 23, 42, 0.06);
    transition: transform 160ms ease, box-shadow 160ms ease, border-color 160ms ease, background 160ms ease;
}

.adx-chip:hover,
.adx-chip:focus-visible {
    transform: translateY(-1px);
    border-color: rgba(37, 99, 235, 0.42);
    box-shadow: 0 20px 36px rgba(37, 99, 235, 0.14);
    outline: none;
}

.adx-chip.is-active {
    border-color: rgba(220, 38, 38, 0.72);
    background: linear-gradient(180deg, rgba(254, 226, 226, 0.92), rgba(219, 234, 254, 0.92));
}

.adx-chip__title {
    display: block;
    font-size: 0.98rem;
    font-weight: 800;
    margin-bottom: 0.35rem;
}

.adx-chip__meta {
    display: block;
    font-size: 0.83rem;
    color: var(--text-muted);
}

.adx-panel {
    border-radius: 1.15rem;
    border: 1px solid rgba(148, 163, 184, 0.18);
    background: linear-gradient(160deg, rgba(255, 255, 255, 0.96), rgba(239, 246, 255, 0.96));
    padding: 1.1rem 1.15rem;
}

.adx-panel__grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
    gap: 0.8rem;
    margin-top: 1rem;
}

.adx-panel__fact {
    padding: 0.9rem 0.95rem;
    border-radius: 0.95rem;
    background: rgba(255, 255, 255, 0.78);
    border: 1px solid rgba(148, 163, 184, 0.18);
}

.adx-panel__fact span {
    display: block;
    font-size: 0.72rem;
    font-weight: 800;
    letter-spacing: 0.12em;
    text-transform: uppercase;
    color: var(--text-muted);
    margin-bottom: 0.45rem;
}

/* Dark mode — interactive lab readability */
:is(html[data-theme="dark"], html.dark-mode, body.dark-mode, .dark-mode) .adx-lab__intro,
:is(html[data-theme="dark"], html.dark-mode, body.dark-mode, .dark-mode) .adx-panel,
:is(html[data-theme="dark"], html.dark-mode, body.dark-mode, .dark-mode) .adx-panel__fact,
:is(html[data-theme="dark"], html.dark-mode, body.dark-mode, .dark-mode) .adx-chip {
    background: #1e293b !important;
    background-image: none !important;
    border-color: #475569 !important;
    color: #f1f5f9 !important;
    box-shadow: 0 12px 28px -20px rgba(0, 0, 0, 0.55) !important;
}

:is(html[data-theme="dark"], html.dark-mode, body.dark-mode, .dark-mode) .adx-lab__intro h3,
:is(html[data-theme="dark"], html.dark-mode, body.dark-mode, .dark-mode) .adx-panel h3,
:is(html[data-theme="dark"], html.dark-mode, body.dark-mode, .dark-mode) .adx-chip__title {
    color: #f8fafc !important;
}

:is(html[data-theme="dark"], html.dark-mode, body.dark-mode, .dark-mode) .adx-lab__intro p,
:is(html[data-theme="dark"], html.dark-mode, body.dark-mode, .dark-mode) .adx-panel p,
:is(html[data-theme="dark"], html.dark-mode, body.dark-mode, .dark-mode) .adx-chip__meta,
:is(html[data-theme="dark"], html.dark-mode, body.dark-mode, .dark-mode) .adx-panel__fact p,
:is(html[data-theme="dark"], html.dark-mode, body.dark-mode, .dark-mode) .adx-panel__fact span {
    color: #cbd5e1 !important;
}

:is(html[data-theme="dark"], html.dark-mode, body.dark-mode, .dark-mode) .adx-lab__eyebrow,
:is(html[data-theme="dark"], html.dark-mode, body.dark-mode, .dark-mode) .adx-panel__eyebrow {
    color: #fbbf24 !important;
}

:is(html[data-theme="dark"], html.dark-mode, body.dark-mode, .dark-mode) .adx-chip.is-active {
    background: #1e3a5f !important;
    background-image: none !important;
    border-color: #60a5fa !important;
    color: #f8fafc !important;
}

:is(html[data-theme="dark"], html.dark-mode, body.dark-mode, .dark-mode) .adx-chip.is-active .adx-chip__title,
:is(html[data-theme="dark"], html.dark-mode, body.dark-mode, .dark-mode) .adx-chip.is-active .adx-chip__meta {
    color: #f1f5f9 !important;
}

:is(html[data-theme="dark"], html.dark-mode, body.dark-mode, .dark-mode) .adx-chip:hover,
:is(html[data-theme="dark"], html.dark-mode, body.dark-mode, .dark-mode) .adx-chip:focus-visible {
    border-color: #93c5fd !important;
    background: #273549 !important;
}

CSS,
    'inline_script' => <<<'JS'
(() => {
    const typeData = {
        typea: {
            eyebrow: 'Stanford branch',
            title: 'Type A',
            body: 'Any ascending aortic involvement is a Type A dissection, no matter where the primary tear started.',
            signalLabel: 'What matters',
            signal: 'Tamponade, coronary involvement, acute AR, and rupture risk make this a surgical emergency.',
            moveLabel: 'Best next move',
            move: 'Call cardiothoracic surgery immediately, control pain and heart rate, and move toward definitive aortic-center care fast.'
        },
        typeb: {
            eyebrow: 'Stanford branch',
            title: 'Type B',
            body: 'Descending-only dissections usually start in the medical lane, but the patient still needs disciplined anti-impulse therapy and close reassessment.',
            signalLabel: 'What matters',
            signal: 'This is not automatically benign; it is just less automatically operative than Type A.',
            moveLabel: 'Best next move',
            move: 'Start controlled medical therapy, monitor for pain, blood-pressure failure, rupture, or branch-vessel ischemia, and involve vascular or aortic specialists early.'
        },
        compb: {
            eyebrow: 'Stanford branch',
            title: 'Complicated Type B',
            body: 'Type B becomes an intervention problem when there is rupture, refractory pain, uncontrolled hypertension, expansion, or malperfusion.',
            signalLabel: 'What matters',
            signal: 'The presence of threatened organs changes the urgency dramatically.',
            moveLabel: 'Best next move',
            move: 'Escalate to urgent TEVAR or surgical consultation while continuing anti-impulse therapy.'
        },
        pitfall: {
            eyebrow: 'Stanford branch',
            title: 'The classification pitfall',
            body: 'People undercall Type A when the main pain is in the back or when the tear appears distal, but any ascending extension still makes it Type A.',
            signalLabel: 'What matters',
            signal: 'If the ascending aorta is involved at all, the operative lane has already opened.',
            moveLabel: 'Best next move',
            move: 'Read the imaging with anatomy and urgency in mind, not just with the chief complaint in mind.'
        }
    };

    const treatmentData = {
        pain: {
            eyebrow: 'Anti-impulse step',
            title: 'Pain control',
            body: 'Pain is a hemodynamic problem in dissection because catecholamine surge worsens heart rate, blood pressure, and shear stress.',
            signalLabel: 'What matters',
            signal: 'Analgesia is not optional comfort care here. It is part of treatment.',
            moveLabel: 'Best next move',
            move: 'Treat pain early while monitors, IV access, and definitive planning continue in parallel.'
        },
        beta: {
            eyebrow: 'Anti-impulse step',
            title: 'Beta-blocker first',
            body: 'Heart-rate control comes before vasodilator therapy because the main target is shear stress, not just the systolic number.',
            signalLabel: 'What matters',
            signal: 'If the heart rate is still high, the dissection is still being stressed.',
            moveLabel: 'Best next move',
            move: 'Titrate IV beta-blockade toward a heart rate below 60 before chasing the blood pressure.'
        },
        vasodilator: {
            eyebrow: 'Anti-impulse step',
            title: 'Vasodilator after rate control',
            body: 'Once the heart rate is controlled, a vasodilator can help bring systolic pressure into the target range safely.',
            signalLabel: 'What matters',
            signal: 'Vasodilator-first therapy risks reflex tachycardia and worsening shear.',
            moveLabel: 'Best next move',
            move: 'Add nicardipine, clevidipine, or a similar agent only after beta-blockade is doing its job.'
        },
        reassess: {
            eyebrow: 'Anti-impulse step',
            title: 'Reassess and transfer',
            body: 'Even when the vitals improve, the patient can still be extending a dissection or developing malperfusion.',
            signalLabel: 'What matters',
            signal: 'The end point is controlled physiology plus a safe operative or transfer plan.',
            moveLabel: 'Best next move',
            move: 'Repeat neurovascular exams, communicate threatened organs clearly, and move the patient toward definitive care without delay.'
        }
    };

    function bindAdxLab(selector, data) {
        document.querySelectorAll(selector).forEach((root) => {
            const chips = Array.from(root.querySelectorAll('.adx-chip'));
            const nodes = {
                eyebrow: root.querySelector('[data-role="eyebrow"]'),
                title: root.querySelector('[data-role="title"]'),
                body: root.querySelector('[data-role="body"]'),
                signalLabel: root.querySelector('[data-role="signal_label"]'),
                signal: root.querySelector('[data-role="signal"]'),
                moveLabel: root.querySelector('[data-role="move_label"]'),
                move: root.querySelector('[data-role="move"]')
            };

            function render(key) {
                const item = data[key];
                if (!item) return;
                chips.forEach((chip) => chip.classList.toggle('is-active', chip.dataset.key === key));
                if (nodes.eyebrow) nodes.eyebrow.textContent = item.eyebrow;
                if (nodes.title) nodes.title.textContent = item.title;
                if (nodes.body) nodes.body.textContent = item.body;
                if (nodes.signalLabel) nodes.signalLabel.textContent = item.signalLabel;
                if (nodes.signal) nodes.signal.textContent = item.signal;
                if (nodes.moveLabel) nodes.moveLabel.textContent = item.moveLabel;
                if (nodes.move) nodes.move.textContent = item.move;
            }

            chips.forEach((chip) => chip.addEventListener('click', () => render(chip.dataset.key)));
            if (chips[0]) render(chips[0].dataset.key);
        });
    }

    bindAdxLab('[data-adx-type-root]', typeData);
    bindAdxLab('[data-adx-treatment-root]', treatmentData);
})();
JS,
    'hero' => [
        'icon' => 'fas fa-heart-pulse',
        'section_icon' => 'fas fa-triangle-exclamation',
        'headline' => 'Recognize the Red Flags Before Catastrophe',
        'body_html' => 'Aortic dissection is a life-threatening cardiovascular emergency that demands rapid recognition, definitive imaging, and disciplined anti-impulse therapy. This module focuses on the bedside clues, imaging choices, and management sequence that matter most during the first critical minutes.',
        'stats' => [
            ['icon' => 'fas fa-book-open', 'title' => count($aorticSlides) . ' Learning Slides', 'text' => 'Recognition, imaging, hemodynamic control, and transfer priorities'],
            ['icon' => 'fas fa-brain', 'title' => count($quizData) . ' Quiz Questions', 'text' => 'Rapid reinforcement of the highest-yield decisions'],
            ['icon' => 'fas fa-bolt', 'title' => 'Emergency Focus', 'text' => 'Built for chest pain differentials, anti-impulse therapy, and urgent escalation'],
        ],
        'callout_icon' => 'fas fa-heart-circle-exclamation',
        'callout_title' => 'Operational Theme',
        'callout_tone' => 'danger',
        'callout_body_html' => 'Suspect early, image decisively, control heart rate before blood pressure, and involve the aortic team without delay.',
    ],
    'objectives' => [
        [
            'title' => 'Knowledge Goals',
            'icon' => 'fas fa-lightbulb',
            'tone' => 'warning',
            'items' => [
                'Differentiate Stanford Type A from Type B and connect anatomy to urgency',
                'Recognize typical, atypical, and painless presentations that raise suspicion',
                'Understand the medication sequence and targets for anti-impulse therapy',
            ],
        ],
        [
            'title' => 'Skill Goals',
            'icon' => 'fas fa-hand-holding-medical',
            'tone' => 'success',
            'items' => [
                'Use bedside history and exam findings to escalate imaging quickly',
                'Interpret initial ECG, CXR, CTA, and focused ultrasound in context',
                'Coordinate early surgery, endovascular consultation, and controlled transfer',
            ],
        ],
    ],
    'slides' => array_map(
        static function (array $slide): array {
            return [
                'nav_title' => $slide['nav_title'],
                'title_html' => "<i class='fas fa-heart-pulse text-red-200'></i> " . aorticDissectionEscape($slide['title']),
                'subtitle' => $slide['subtitle'],
                'heading_html' => "<i class='fas fa-stethoscope'></i> " . aorticDissectionEscape($slide['heading']),
                'content_html' => $slide['content_html'],
                'extra_html' => $slide['extra_html'] ?? '',
                'flashcards' => $slide['flashcards'] ?? [],
                'pearl' => $slide['pearl'],
                'pearl_icon' => 'fas fa-gem',
                'pearl_label' => 'Clinical Pearl',
            ];
        },
        $aorticSlides
    ),
    'summary' => [
        'core_points' => [
            'Type A dissection requires immediate surgical involvement',
            'Complicated Type B disease often needs urgent TEVAR or surgical evaluation',
            'CTA of the chest, abdomen, and pelvis is the diagnostic imaging standard',
            'Target systolic blood pressure 100-120 mmHg and heart rate below 60 bpm',
        ],
        'pearl_points' => [
            'Normal pulses and a normal chest X-ray do not rule out dissection',
            'Maximal pain at onset is a major bedside red flag',
            'Control heart rate before blood pressure to reduce shear stress',
            'Use ADD-RS and D-dimer as adjuncts, not as overrides of strong suspicion',
        ],
        'callout_html' => 'You have completed the learning sequence. Use the 5-question knowledge check to reinforce recognition, imaging, and anti-impulse priorities before leaving the module.',
    ],
    'quiz' => $quizData,
    'references' => [
        [
            'title' => 'Primary Guidelines',
            'icon' => 'fas fa-file-medical',
            'tone' => 'primary',
            'items' => [
                [
                    'text' => 'ESC 2014 aortic diseases guideline (classic framework; use with newer ACC/AHA 2022)',
                    'url' => 'https://pubmed.ncbi.nlm.nih.gov/25173340/',
                ],
                [
                    'text' => 'IRAD observational insights into acute aortic dissection presentation',
                    'url' => 'https://pubmed.ncbi.nlm.nih.gov/10824076/',
                ],

                [
                    'text' => '2022 ACC/AHA Guideline for the Diagnosis and Management of Aortic Disease',
                    'url' => 'https://pubmed.ncbi.nlm.nih.gov/36322642/',
                ],
                [
                    'text' => 'AHA scientific focus: acute aortic syndromes and anti-impulse therapy principles',
                    'url' => 'https://www.ahajournals.org/doi/10.1161/CIR.0000000000001106',
                ]
            ],
        ],
        [
            'title' => 'Practice Focus',
            'icon' => 'fas fa-stethoscope',
            'tone' => 'warning',
            'items' => [
                [
                    'text' => 'Stanford classification drives surgical vs medical pathway',
                    'url' => 'https://pubmed.ncbi.nlm.nih.gov/36322642/',
                ],
                [
                    'text' => 'Heart-rate and BP control before vasodilators in type A/B acute syndromes',
                    'url' => 'https://pubmed.ncbi.nlm.nih.gov/36322642/',
                ]
            ],
        ],
    ],
    'completion_cards' => [
        ['icon' => 'fas fa-brain', 'title' => 'Recognition', 'text' => 'You can now spot the bedside features that separate dissection from other chest pain killers.'],
        ['icon' => 'fas fa-wave-square', 'title' => 'Anti-Impulse Therapy', 'text' => 'You have a practical sequence for heart rate control, blood pressure control, and analgesia.'],
        ['icon' => 'fas fa-truck-medical', 'title' => 'Escalation', 'text' => 'You can communicate transfer priorities and threatened-organ findings more effectively.'],
    ],
    'completion_message' => 'You have successfully completed the Aortic Dissection course.',
];

require_once __DIR__ . '/../../includes/course_shell_renderer.php';
