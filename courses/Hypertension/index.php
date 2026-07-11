<?php
/** @note PHP 8.4+ runtime target (EduBasic modernization) */
$hypertensionSlides = [
    [
        'nav_title' => 'Repeat and Reframe',
        'title_html' => '<i class="fas fa-stethoscope text-red-100"></i> Elevated BP In The ED Starts With Repeat Measurement, Not Panic',
        'subtitle' => 'A bad cuff size, pain, anxiety, or a rushed single reading can distort the first impression',
        'heading_html' => '<i class="fas fa-arrows-rotate"></i> Before naming a crisis, make sure we are measuring the problem correctly',
        'content_html' => 'The first step in acute-care hypertension is to repeat the blood pressure using proper technique, the right cuff, and a calmer physiologic moment when possible. Elevated BP in the ED is common and does not automatically equal hypertensive emergency. Pain, distress, urinary retention, stimulant exposure, withdrawal, and acute illness can all transiently raise blood pressure. The next question is not “How high is the number?” but “Is there acute target-organ injury?”',
        'extra_html' => <<<'HTML'
<div class="bp-interactive-block mt-6" data-bp-firstpass-root>
    <div class="bp-choice-grid">
        <button type="button" class="bp-choice is-active" data-bp-firstpass="repeat">
            <span class="bp-choice-icon"><i class="fas fa-repeat"></i></span>
            <span class="bp-choice-body">
                <strong>Repeat It</strong>
                <span>One alarming reading should not trigger a cascade before it is confirmed correctly.</span>
            </span>
        </button>
        <button type="button" class="bp-choice" data-bp-firstpass="drivers">
            <span class="bp-choice-icon"><i class="fas fa-heart-pulse"></i></span>
            <span class="bp-choice-body">
                <strong>Look For Drivers</strong>
                <span>Pain, stimulant exposure, agitation, retention, and acute illness can all amplify the number.</span>
            </span>
        </button>
        <button type="button" class="bp-choice" data-bp-firstpass="injury">
            <span class="bp-choice-icon"><i class="fas fa-magnifying-glass"></i></span>
            <span class="bp-choice-body">
                <strong>Ask The Real Question</strong>
                <span>The emergency is defined by organ injury, not by the number alone.</span>
            </span>
        </button>
    </div>
    <div class="bp-detail-panel">
        <div class="bp-detail is-visible" data-bp-firstpass-detail="repeat">
            <h3><i class="fas fa-stethoscope"></i> Confirm the measurement first</h3>
            <p>Use the right cuff, recheck after a few minutes when possible, and avoid labeling a crisis off one rushed triage number in a painful, frightened, or actively ill patient.</p>
        </div>
        <div class="bp-detail" data-bp-firstpass-detail="drivers" hidden>
            <h3><i class="fas fa-wave-square"></i> Reversible pressure drivers</h3>
            <p>Pain, stimulant use, alcohol or benzo withdrawal, urinary retention, and acute systemic illness can all push BP up. Treating the driver may matter more than reflex BP medication.</p>
        </div>
        <div class="bp-detail" data-bp-firstpass-detail="injury" hidden>
            <h3><i class="fas fa-triangle-exclamation"></i> The real emergency split</h3>
            <p>Chest pain, pulmonary edema, confusion, focal deficits, pregnancy-related severe features, or aortic symptoms change the pathway. Without injury, most patients do not need aggressive ED lowering.</p>
        </div>
    </div>
</div>
HTML,
        'flashcards' => [
            [
                'tone' => 'warning',
                'front_eyebrow' => 'First move',
                'front_title' => 'What should happen before calling it a crisis?',
                'front_body' => 'Think measurement, context, and physiology.',
                'back_eyebrow' => 'Answer',
                'back_title' => 'Repeat BP with proper technique',
                'back_body' => 'The AHA acute-care statement emphasizes repeated BP measurement and addressing contributing conditions before reflex pharmacologic treatment.',
            ],
        ],
        'pearl' => 'A severe blood pressure reading becomes much more useful after we confirm it and interpret it in context.',
    ],
    [
        'nav_title' => 'Emergency vs Asymptomatic',
        'title_html' => '<i class="fas fa-triangle-exclamation text-orange-100"></i> Hypertensive Emergency Means Pressure Plus Acute Organ Injury',
        'subtitle' => 'A large number without target-organ damage does not behave like a true hypertensive emergency',
        'heading_html' => '<i class="fas fa-shield-halved"></i> The dangerous split is emergency versus asymptomatic elevation, not urgency versus non-urgency semantics',
        'content_html' => 'A hypertensive emergency is severe blood pressure elevation with new or worsening target-organ damage such as encephalopathy, acute ischemia, pulmonary edema, aortic syndrome, intracranial hemorrhage, AKI, or eclampsia. When the patient has no acute target-organ injury, the safer pathway is usually conservative ED care, careful reassessment, and outpatient blood pressure control planning rather than rapid IV lowering. The organ injury defines the emergency, not the number by itself.',
        'extra_html' => <<<'HTML'
<div class="grid-2 mt-6">
    <div class="card" style="border-left: 4px solid var(--danger);">
        <h3 style="font-weight: 700; margin-bottom: 0.75rem;">Hypertensive Emergency</h3>
        <ul class="space-y-2">
            <li>Severe BP elevation plus acute target-organ injury</li>
            <li>Needs monitored setting and usually IV titratable therapy</li>
            <li>BP goals depend on the specific organ syndrome</li>
        </ul>
    </div>
    <div class="card" style="border-left: 4px solid var(--success);">
        <h3 style="font-weight: 700; margin-bottom: 0.75rem;">Asymptomatic Elevated BP</h3>
        <ul class="space-y-2">
            <li>No evidence of acute target-organ damage</li>
            <li>Usually not an IV-treatment problem</li>
            <li>Recheck, address drivers, arrange follow-up, and consider oral treatment selectively</li>
        </ul>
    </div>
</div>
<div class="bp-interactive-block mt-6" data-bp-branch-root>
    <div class="bp-choice-grid bp-choice-grid--wide">
        <button type="button" class="bp-choice is-active" data-bp-branch="asymptomatic">
            <span class="bp-choice-icon"><i class="fas fa-house-chimney-medical"></i></span>
            <span class="bp-choice-body">
                <strong>Asymptomatic Elevation</strong>
                <span>No clear acute target-organ injury.</span>
            </span>
        </button>
        <button type="button" class="bp-choice" data-bp-branch="cardiopulmonary">
            <span class="bp-choice-icon"><i class="fas fa-lungs"></i></span>
            <span class="bp-choice-body">
                <strong>Heart / Lungs / Aorta</strong>
                <span>Pulmonary edema, ACS, or dissection-style symptoms.</span>
            </span>
        </button>
        <button type="button" class="bp-choice" data-bp-branch="neuro">
            <span class="bp-choice-icon"><i class="fas fa-brain"></i></span>
            <span class="bp-choice-body">
                <strong>Neurologic</strong>
                <span>Encephalopathy, ICH, seizure, or stroke pathway concerns.</span>
            </span>
        </button>
        <button type="button" class="bp-choice" data-bp-branch="pregnancy">
            <span class="bp-choice-icon"><i class="fas fa-person-pregnant"></i></span>
            <span class="bp-choice-body">
                <strong>Pregnancy / Postpartum</strong>
                <span>Sustained severe-range BP with pregnancy-specific risk.</span>
            </span>
        </button>
    </div>
    <div class="bp-detail-panel">
        <div class="bp-detail is-visible" data-bp-branch-detail="asymptomatic">
            <h3><i class="fas fa-house-chimney-medical"></i> Asymptomatic markedly elevated BP</h3>
            <p>Recheck, address reversible drivers, assess follow-up reliability, and avoid reflex IV lowering. The immediate risk is usually lower than the long-term risk story.</p>
        </div>
        <div class="bp-detail" data-bp-branch-detail="cardiopulmonary" hidden>
            <h3><i class="fas fa-heart-pulse"></i> Cardiopulmonary or aortic syndrome</h3>
            <p>Pulmonary edema, ACS, or tearing chest or back pain move the patient into a monitored, syndrome-specific emergency lane. The BP target follows the organ syndrome, not a generic crisis rule.</p>
        </div>
        <div class="bp-detail" data-bp-branch-detail="neuro" hidden>
            <h3><i class="fas fa-brain"></i> Neurologic injury lane</h3>
            <p>Confusion, focal deficits, seizure, severe headache, or intracranial bleeding concern turns severe BP into a brain-protection problem. Imaging and BP goals depend on the exact neuro syndrome.</p>
        </div>
        <div class="bp-detail" data-bp-branch-detail="pregnancy" hidden>
            <h3><i class="fas fa-person-pregnant"></i> Pregnancy or postpartum severe hypertension</h3>
            <p>Sustained severe-range BP in pregnancy or postpartum is its own emergency pathway because maternal stroke and eclampsia risk are real even before the rest of the workup is complete.</p>
        </div>
    </div>
</div>
HTML,
        'micro_check' => [
            'tone' => 'danger',
            'eyebrow' => 'Pattern check',
            'title' => 'Quick Emergency Signal',
            'prompt' => 'Which patient most clearly fits hypertensive emergency rather than asymptomatic elevated blood pressure?',
            'options' => [
                'A' => 'Markedly elevated BP with no symptoms and a normal exam',
                'B' => 'Severely elevated BP with acute pulmonary edema and hypoxia',
                'C' => 'Mild headache only after a stressful argument',
                'D' => 'Chronic hypertension medication refill visit',
            ],
            'answer' => 'B',
            'explanation' => 'Acute pulmonary edema is target-organ injury. That turns severe hypertension into a monitored emergency.',
            'success_message' => 'Correct. Organ injury is what makes it an emergency.',
            'failure_message' => 'Look for the patient whose severe BP is already injuring a critical organ.',
        ],
        'pearl' => 'The practical ED split is simple: severe BP with organ injury is a crisis; severe BP without organ injury usually is not.',
    ],
    [
        'nav_title' => 'Target-Organ Screen',
        'title_html' => '<i class="fas fa-eye text-cyan-100"></i> Screen Fast For Brain, Heart, Lungs, Aorta, Kidneys, And Pregnancy',
        'subtitle' => 'The history and exam should be built to find the organ that is in trouble',
        'heading_html' => '<i class="fas fa-clipboard-list"></i> Target-organ injury is usually found by directed questioning and focused exam, not by shotgun testing',
        'content_html' => 'A focused screen for hypertensive emergency asks about chest pain, dyspnea, tearing back pain, neurologic symptoms, visual change, confusion, seizures, oliguria, pregnancy or postpartum status, and stimulant or medication exposures. The exam should look for pulmonary edema, focal deficits, encephalopathy, retinal changes when available, pulse deficits, and signs of pregnancy-related severe disease. ECG, creatinine, urinalysis, troponin, chest imaging, neuroimaging, or CT angiography should be driven by the organ syndrome you are trying to confirm or exclude.',
        'extra_html' => <<<'HTML'
<div class="grid-3 mt-6">
    <div class="card">
        <h3 style="font-weight: 700; margin-bottom: 0.75rem;">Brain</h3>
        <p style="margin: 0;">Confusion, severe headache, seizure, visual change, focal deficits, or altered mental status.</p>
    </div>
    <div class="card">
        <h3 style="font-weight: 700; margin-bottom: 0.75rem;">Heart / Lungs / Aorta</h3>
        <p style="margin: 0;">Chest pain, pulmonary edema, ACS symptoms, tearing pain, or pulse asymmetry.</p>
    </div>
    <div class="card">
        <h3 style="font-weight: 700; margin-bottom: 0.75rem;">Kidney / Pregnancy</h3>
        <p style="margin: 0;">AKI, hematuria or proteinuria context, pregnancy, postpartum severe headache, RUQ pain, or seizures.</p>
    </div>
</div>
HTML,
        'flashcards' => [
            [
                'tone' => 'primary',
                'front_eyebrow' => 'Recall',
                'front_title' => 'Target-Organ Screen',
                'front_body' => 'What should the ED hypertension workup aim at?',
                'back_eyebrow' => 'Pearl',
                'back_title' => 'Remember',
                'back_body' => 'The ED hypertension workup should be aimed at the organ in danger, not at generating a generic hypertension panel.',
            ],
        ],
        'pearl' => 'The ED hypertension workup should be aimed at the organ in danger, not at generating a generic hypertension panel.',
    ],
    [
        'nav_title' => 'Workup Strategy',
        'title_html' => '<i class="fas fa-vials text-blue-100"></i> Test To Confirm Or Exclude Injury, Not To Punish The Number',
        'subtitle' => 'Asymptomatic elevation and true hypertensive emergency deserve different diagnostic intensity',
        'heading_html' => '<i class="fas fa-magnifying-glass-chart"></i> Severe BP alone is not a reason for routine broad ED testing in every patient',
        'content_html' => 'When severe blood pressure elevation is asymptomatic, routine screening for acute target-organ injury is often unnecessary, especially if the patient has a reassuring history and exam. In contrast, suspected hypertensive emergency should trigger disease-specific testing immediately. The safest approach is to let symptoms, exam findings, and risk context decide the diagnostic depth rather than automatically ordering the same tests for every elevated reading.',
        'extra_html' => <<<'HTML'
<div class="grid-2 mt-6">
    <div class="card">
        <h3 style="font-weight: 700; margin-bottom: 0.75rem;">When Broad ED Testing Often Is Not Needed</h3>
        <ul class="space-y-2">
            <li>Repeated severe BP but no symptoms of organ injury</li>
            <li>Normal focused exam and reassuring overall presentation</li>
            <li>Plan for outpatient follow-up is realistic</li>
        </ul>
    </div>
    <div class="card">
        <h3 style="font-weight: 700; margin-bottom: 0.75rem;">When Testing Should Escalate</h3>
        <ul class="space-y-2">
            <li>Neurologic symptoms, chest pain, pulmonary edema, AKI concern, or pregnancy-related warning signs</li>
            <li>Concern for aortic syndrome, ACS, intracranial event, or eclampsia</li>
            <li>Any uncertainty about whether end-organ damage is already present</li>
        </ul>
    </div>
</div>
HTML,
        'flashcards' => [
            [
                'tone' => 'success',
                'front_eyebrow' => 'ACEP theme',
                'front_title' => 'Asymptomatic markedly elevated BP',
                'front_body' => 'Is routine ED screening for organ injury required in every asymptomatic patient?',
                'back_eyebrow' => 'Answer',
                'back_title' => 'Usually no',
                'back_body' => 'ACEP guidance supports a more selective approach, reserving testing for patients whose history, exam, or follow-up context changes disposition.',
            ],
        ],
        'pearl' => 'The safest hypertension workup is selective but serious, not routine but shallow.',
    ],
    [
        'nav_title' => 'Controlled Lowering',
        'title_html' => '<i class="fas fa-gauge-high text-amber-100"></i> Lower BP Carefully In Emergencies And Gradually When There Is No Injury',
        'subtitle' => 'The main hazard is not only uncontrolled pressure, but also organ hypoperfusion from dropping it too fast',
        'heading_html' => '<i class="fas fa-sliders"></i> One-size-fits-all BP reduction is exactly what we should avoid',
        'content_html' => 'True hypertensive emergencies generally require controlled lowering with IV titratable agents in a monitored setting. For most emergencies, the reduction is careful rather than abrupt because chronic autoregulation may be shifted and sudden overcorrection can worsen cerebral, coronary, or renal perfusion. When no acute organ injury is present, gradual outpatient-oriented control is usually safer than aggressive ED lowering.',
        'extra_html' => <<<'HTML'
<div class="grid-3 mt-6">
    <div class="card" style="border-top: 4px solid var(--danger);">
        <h3 style="font-weight: 700; margin-bottom: 0.75rem;">Emergency</h3>
        <p style="margin: 0;">Use IV titratable therapy and monitor closely.</p>
    </div>
    <div class="card" style="border-top: 4px solid var(--warning);">
        <h3 style="font-weight: 700; margin-bottom: 0.75rem;">Do Not Overshoot</h3>
        <p style="margin: 0;">Rapid over-lowering can injure brain, heart, and kidneys by hypoperfusion.</p>
    </div>
    <div class="card" style="border-top: 4px solid var(--success);">
        <h3 style="font-weight: 700; margin-bottom: 0.75rem;">No Injury</h3>
        <p style="margin: 0;">Favor outpatient control and follow-up rather than reflex IV treatment.</p>
    </div>
</div>
HTML,
        'flashcards' => [
            [
                'tone' => 'info',
                'front_eyebrow' => 'Recall',
                'front_title' => 'Controlled Lowering',
                'front_body' => 'What determines how fast to lower severe BP?',
                'back_eyebrow' => 'Pearl',
                'back_title' => 'Remember',
                'back_body' => 'In acute-care hypertension, the safest treatment speed is determined by the organ syndrome, not by how dramatic the triage number looks.',
            ],
        ],
        'pearl' => 'In acute-care hypertension, the safest treatment speed is determined by the organ syndrome, not by how dramatic the triage number looks.',
    ],
    [
        'nav_title' => 'Compelling Conditions',
        'title_html' => '<i class="fas fa-bolt text-violet-100"></i> Some Syndromes Need Disease-Specific BP Thinking Right Away',
        'subtitle' => 'Aortic syndrome, stroke, ICH, pulmonary edema, ACS, and severe pregnancy hypertension do not share the same target or pace',
        'heading_html' => '<i class="fas fa-sitemap"></i> Compelling conditions break the generic hypertension algorithm',
        'content_html' => 'Severe hypertension becomes especially high stakes when it appears inside another time-sensitive syndrome. Acute aortic syndromes, intracranial hemorrhage, stroke reperfusion decisions, acute pulmonary edema, acute coronary syndromes, and severe pregnancy hypertension all require disease-specific blood pressure strategies. The safe principle is to identify the syndrome first and then follow its BP pathway rather than applying a generic “hypertensive crisis” rule to all of them.',
        'extra_html' => <<<'HTML'
<div class="grid-2 mt-6">
    <div class="card">
        <h3 style="font-weight: 700; margin-bottom: 0.75rem;">Examples Of Compelling Conditions</h3>
        <ul class="space-y-2">
            <li>Acute aortic syndrome</li>
            <li>Intracranial hemorrhage or stroke pathway patient</li>
            <li>Acute cardiogenic pulmonary edema or ACS</li>
            <li>Pheochromocytoma crisis or stimulant-mediated severe hypertension</li>
        </ul>
    </div>
    <div class="card">
        <h3 style="font-weight: 700; margin-bottom: 0.75rem;">Pregnancy And Postpartum</h3>
        <ul class="space-y-2">
            <li>Severe-range BP in pregnancy or postpartum is an obstetric emergency</li>
            <li>Think preeclampsia, eclampsia, stroke risk, and magnesium pathway when appropriate</li>
            <li>Labetalol, hydralazine, and nifedipine remain familiar acute treatment options depending on context</li>
        </ul>
    </div>
</div>
HTML,
        'micro_check' => [
            'tone' => 'warning',
            'eyebrow' => 'Pregnancy check',
            'title' => 'Quick Severe Pregnancy HTN Signal',
            'prompt' => 'Which patient should be treated as an obstetric severe-hypertension emergency?',
            'options' => [
                'A' => 'Postpartum patient with sustained severe-range BP and headache',
                'B' => 'Well patient with mildly elevated home BP log',
                'C' => 'Anxiety-related transient rise that normalizes on repeat',
                'D' => 'Controlled chronic hypertension on routine follow-up',
            ],
            'answer' => 'A',
            'explanation' => 'Acute severe hypertension in pregnancy or postpartum requires urgent treatment because of maternal stroke and morbidity risk.',
            'success_message' => 'Correct. Pregnancy and postpartum severe-range hypertension is its own emergency pathway.',
            'failure_message' => 'Look for the pregnant or postpartum patient with sustained severe-range pressure and symptoms.',
        ],
        'pearl' => 'Hypertension gets dangerous faster when it is part of aortic, neurologic, cardiac, or pregnancy disease.',
    ],
    [
        'nav_title' => 'Discharge and Follow-Up',
        'title_html' => '<i class="fas fa-door-open text-emerald-100"></i> Asymptomatic Elevated BP Is Often A Follow-Up Problem More Than An IV-Drug Problem',
        'subtitle' => 'Safe discharge depends on repeat BP, absence of injury, medication access, and reliable outpatient follow-up',
        'heading_html' => '<i class="fas fa-clipboard-check"></i> Good hypertension discharge is about risk reduction, not just a lower final number',
        'content_html' => 'For asymptomatic markedly elevated blood pressure, routine ED medical intervention is not always required. The safer discharge question is whether acute target-organ injury has been excluded, whether reversible drivers have been addressed, whether the patient has medication access and realistic follow-up, and whether starting or adjusting oral therapy will help more than it harms. Patients with poor follow-up, high long-term risk, or medication gaps may benefit from treatment initiation or re-initiation plus clear outpatient handoff.',
        'extra_html' => <<<'HTML'
<div class="grid-2 mt-6">
    <div class="card" style="border-left: 4px solid var(--success);">
        <h3 style="font-weight: 700; margin-bottom: 0.75rem;">Safer Discharge Pattern</h3>
        <ul class="space-y-2">
            <li>No acute target-organ injury</li>
            <li>BP rechecked and drivers addressed</li>
            <li>Medication plan and follow-up are realistic</li>
            <li>Clear return precautions for chest pain, dyspnea, neuro symptoms, or worsening headache</li>
        </ul>
    </div>
    <div class="card" style="border-left: 4px solid var(--danger);">
        <h3 style="font-weight: 700; margin-bottom: 0.75rem;">Do Not Discharge Casually</h3>
        <ul class="space-y-2">
            <li>Uncertain organ injury status</li>
            <li>Persistent symptoms suggesting emergency pathway</li>
            <li>Poor medication access without a recovery plan</li>
            <li>Pregnancy, postpartum severe BP, or evolving high-risk syndrome</li>
        </ul>
    </div>
</div>
HTML,
        'flashcards' => [
            [
                'tone' => 'warning',
                'front_eyebrow' => 'Recall',
                'front_title' => 'Discharge and Follow-Up',
                'front_body' => 'What does the right plan for asymptomatic high BP include?',
                'back_eyebrow' => 'Pearl',
                'back_title' => 'Remember',
                'back_body' => 'The right discharge plan for asymptomatic elevated BP is follow-up, access, and education, not just the lowest number we can force in the ED.',
            ],
        ],
        'pearl' => 'The right discharge plan for asymptomatic elevated BP is follow-up, access, and education, not just the lowest number we can force in the ED.',
    ],
];

$quizData = [
    [
        'q' => 'What is the key feature that distinguishes hypertensive emergency from asymptomatic elevated blood pressure?',
        'opts' => [
            'A' => 'Any systolic BP above 160 mmHg',
            'B' => 'Acute target-organ injury',
            'C' => 'A history of chronic hypertension',
            'D' => 'Patient anxiety at triage',
        ],
        'ans' => 'B',
        'exp' => 'Hypertensive emergency is defined by severe BP elevation plus acute target-organ injury, not by a number alone.',
    ],
    [
        'q' => 'What should usually happen first when a triage BP is markedly elevated but the patient appears stable?',
        'opts' => [
            'A' => 'Immediate IV antihypertensive therapy for everyone',
            'B' => 'Repeat BP with proper technique and assess for contributing factors and organ injury',
            'C' => 'Discharge without reassessment',
            'D' => 'Assume aortic dissection',
        ],
        'ans' => 'B',
        'exp' => 'The safer first move is to repeat the measurement correctly and assess whether there is acute target-organ damage or a reversible driver.',
    ],
    [
        'q' => 'Which presentation most clearly suggests hypertensive emergency?',
        'opts' => [
            'A' => 'Repeated severe BP with no symptoms and reassuring exam',
            'B' => 'Severe BP with acute pulmonary edema and hypoxia',
            'C' => 'Medication refill request with no complaints',
            'D' => 'Mild anxiety and transient headache that resolves',
        ],
        'ans' => 'B',
        'exp' => 'Acute pulmonary edema is target-organ injury and makes this a true hypertensive emergency.',
    ],
    [
        'q' => 'What is generally the safer approach for asymptomatic markedly elevated blood pressure without organ injury?',
        'opts' => [
            'A' => 'Rapid IV reduction in every patient',
            'B' => 'Conservative ED management, repeat measurement, and outpatient-oriented follow-up',
            'C' => 'Ignore the blood pressure completely',
            'D' => 'Admit everyone automatically',
        ],
        'ans' => 'B',
        'exp' => 'Current guidance supports a conservative, outpatient-oriented approach when there is no evidence of acute target-organ injury.',
    ],
    [
        'q' => 'Which patient should trigger an obstetric severe-hypertension pathway?',
        'opts' => [
            'A' => 'A postpartum patient with sustained severe-range BP and headache',
            'B' => 'A well patient with home BP in the 140s/90s',
            'C' => 'An asymptomatic patient whose repeat BP normalizes',
            'D' => 'A patient with chronic hypertension asking for a refill',
        ],
        'ans' => 'A',
        'exp' => 'Severe-range hypertension in pregnancy or postpartum is an obstetric emergency and should be treated urgently.',
    ],
];

$courseConfig = [
    'title' => 'Hypertension',
    'subtitle' => 'Emergency Recognition, Target-Organ Injury, Controlled Lowering, and Safe Disposition',
    'author' => 'AAliMD',
    'year' => '2026',
    'theme' => 'theme-hypertension.css',
    'estimated_minutes' => 21,
    'hero' => [
        'icon' => 'fas fa-heartbeat',
        'section_icon' => 'fas fa-notes-medical',
        'headline' => 'A practical ED framework for deciding when elevated blood pressure is dangerous and when it is mainly a follow-up problem',
        'body_html' => 'This course focuses on acute-care hypertension: proper repeat measurement, the split between hypertensive emergency and asymptomatic elevation, target-organ injury screening, selective workup, controlled BP lowering, compelling conditions such as aortic syndrome and pregnancy-related severe hypertension, and safer discharge planning.',
        'stats' => [
            ['icon' => 'fas fa-book-open', 'title' => count($hypertensionSlides) . ' Learning Slides', 'text' => 'From repeat measurement to syndrome-specific escalation'],
            ['icon' => 'fas fa-triangle-exclamation', 'title' => 'Emergency First', 'text' => 'Brain, heart, lungs, kidneys, aorta, and pregnancy pathways'],
            ['icon' => 'fas fa-clipboard-check', 'title' => count($quizData) . ' Quiz Questions', 'text' => 'Rapid retention check before completion'],
        ],
        'callout_icon' => 'fas fa-gauge-high',
        'callout_title' => 'Core ED Theme',
        'callout_tone' => 'danger',
        'callout_body_html' => 'In the ED, elevated blood pressure is dangerous when it is injuring an organ or attached to a compelling acute syndrome. Without that, the safest move is usually confirmation, context, and follow-up rather than reflex IV treatment.',
    ],
    'objectives' => [
        [
            'title' => 'Knowledge Goals',
            'icon' => 'fas fa-lightbulb',
            'tone' => 'warning',
            'items' => [
                'Distinguish hypertensive emergency from asymptomatic elevated blood pressure using organ-injury logic',
                'Recognize the high-risk organ syndromes that should trigger immediate escalation',
                'Understand why BP lowering speed must match the specific syndrome rather than the number alone',
            ],
        ],
        [
            'title' => 'Clinical Skills',
            'icon' => 'fas fa-hand-holding-medical',
            'tone' => 'success',
            'items' => [
                'Repeat blood pressure properly and address reversible drivers before overcalling a crisis',
                'Choose focused testing based on neurologic, cardiac, pulmonary, renal, aortic, or pregnancy clues',
                'Build safer discharge plans for asymptomatic elevated BP with medication access and follow-up in mind',
            ],
        ],
    ],
    'inline_style' => <<<'CSS'
.bp-interactive-block {
    display: grid;
    gap: 1rem;
}

.bp-choice-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(185px, 1fr));
    gap: 0.85rem;
}

.bp-choice-grid--wide {
    grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
}

.bp-choice {
    appearance: none;
    border: 1px solid rgba(195, 45, 56, 0.16);
    background: linear-gradient(145deg, rgba(255, 246, 246, 0.98), rgba(255, 233, 234, 0.95));
    border-radius: 22px;
    padding: 1rem 1.05rem;
    display: flex;
    gap: 0.9rem;
    align-items: flex-start;
    text-align: left;
    cursor: pointer;
    box-shadow: 0 14px 30px rgba(99, 27, 33, 0.08);
    transition: transform 0.2s ease, box-shadow 0.2s ease, border-color 0.2s ease, background 0.2s ease;
}

.bp-choice:hover,
.bp-choice:focus-visible {
    transform: translateY(-2px);
    border-color: rgba(185, 28, 28, 0.42);
    box-shadow: 0 18px 36px rgba(99, 27, 33, 0.14);
    outline: none;
}

.bp-choice.is-active {
    border-color: rgba(185, 28, 28, 0.42);
    background:
        linear-gradient(145deg, rgba(185, 28, 28, 0.1), rgba(29, 78, 216, 0.08)),
        linear-gradient(145deg, rgba(255, 246, 246, 0.98), rgba(255, 233, 234, 0.95));
}

.bp-choice-icon {
    width: 2.6rem;
    height: 2.6rem;
    flex-shrink: 0;
    border-radius: 16px;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    color: #fff;
    background: linear-gradient(135deg, #b91c1c, #1d4ed8);
    box-shadow: 0 12px 24px rgba(65, 47, 130, 0.22);
}

.bp-choice-body {
    display: grid;
    gap: 0.25rem;
}

.bp-choice-body strong {
    font-size: 1rem;
    color: #43141c;
}

.bp-choice-body span {
    color: #784553;
    line-height: 1.45;
    font-size: 0.93rem;
}

.bp-detail-panel {
    border-radius: 26px;
    padding: 1.15rem 1.3rem;
    background: linear-gradient(160deg, rgba(62, 13, 28, 0.98), rgba(31, 64, 142, 0.96));
    color: #eef2ff;
    box-shadow: 0 22px 45px rgba(30, 20, 67, 0.24);
}

.bp-detail {
    display: none;
}

.bp-detail.is-visible {
    display: block;
}

.bp-detail h3 {
    display: flex;
    align-items: center;
    gap: 0.55rem;
    margin: 0 0 0.85rem;
    font-size: 1.05rem;
    font-weight: 700;
    color: #fff;
}

.bp-detail p,
.bp-detail li {
    color: rgba(238, 242, 255, 0.94);
}

body:is(html[data-theme="dark"], html.dark-mode, body.dark-mode, .dark-mode) .bp-choice {
    border-color: rgba(244, 114, 114, 0.18);
    background: linear-gradient(145deg, rgba(40, 17, 25, 0.98), rgba(29, 33, 68, 0.96));
    box-shadow: 0 18px 36px rgba(0, 0, 0, 0.26);
}

body:is(html[data-theme="dark"], html.dark-mode, body.dark-mode, .dark-mode) .bp-choice.is-active {
    background:
        linear-gradient(145deg, rgba(185, 28, 28, 0.18), rgba(29, 78, 216, 0.14)),
        linear-gradient(145deg, rgba(40, 17, 25, 0.98), rgba(29, 33, 68, 0.96));
    border-color: rgba(248, 113, 113, 0.34);
}

body:is(html[data-theme="dark"], html.dark-mode, body.dark-mode, .dark-mode) .bp-choice-body strong,
body:is(html[data-theme="dark"], html.dark-mode, body.dark-mode, .dark-mode) .bp-choice-body span {
    color: #f3f4ff;
}

body:is(html[data-theme="dark"], html.dark-mode, body.dark-mode, .dark-mode) .bp-detail-panel {
    background: linear-gradient(160deg, rgba(24, 10, 19, 0.98), rgba(19, 33, 79, 0.97));
}
CSS,
    'slides' => $hypertensionSlides,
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

    const initHypertensionInteractions = () => {
        initChoiceBlock('[data-bp-firstpass-root]', 'data-bp-firstpass', 'data-bp-firstpass-detail');
        initChoiceBlock('[data-bp-branch-root]', 'data-bp-branch', 'data-bp-branch-detail');
    };

    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', initHypertensionInteractions, { once: true });
    } else {
        initHypertensionInteractions();
    }
})();
JS,
    'summary' => [
        'core_points' => [
            'Elevated BP in the ED should be confirmed and interpreted in context before treatment decisions are made',
            'Hypertensive emergency requires acute target-organ injury, not just a high number',
            'True emergencies need monitored, syndrome-specific BP lowering; asymptomatic elevation usually does not',
            'Discharge planning matters as much as the last BP reading when no organ injury is present',
        ],
        'pearl_points' => [
            'Repeat the blood pressure with proper technique before escalating',
            'Treat the organ syndrome, not the number by itself',
            'Do not over-lower BP rapidly unless the specific condition calls for it',
            'Pregnancy and postpartum severe hypertension deserve their own emergency pathway',
        ],
        'callout_html' => 'Use the quiz to lock in the emergency versus asymptomatic split, target-organ injury logic, conservative management of asymptomatic elevated BP, and urgent treatment of severe pregnancy-related hypertension.',
    ],
    'quiz' => $quizData,
    'references' => [
        [
            'title' => 'Acute-Care Hypertension Guidance',
            'icon' => 'fas fa-heart-pulse',
            'tone' => 'primary',
            'items' => [
                [
                    'text' => 'American Heart Association: The Management of Elevated Blood Pressure in the Acute Care Setting (2024)',
                    'url' => 'https://pubmed.ncbi.nlm.nih.gov/38804130/',
                ],
                [
                    'text' => 'Evaluation and Management of Hypertensive Emergency (BMJ, 2024)',
                    'url' => 'https://pubmed.ncbi.nlm.nih.gov/39059997/',
                ],
            ],
        ],
        [
            'title' => 'Emergency Medicine And Pregnancy-Specific Guidance',
            'icon' => 'fas fa-triangle-exclamation',
            'tone' => 'warning',
            'items' => [
                [
                    'text' => 'ACEP Clinical Policy: Outpatient Management of Adult Patients Presenting to the ED With Asymptomatic Elevated Blood Pressure (2025)',
                    'url' => 'https://pubmed.ncbi.nlm.nih.gov/40543987/',
                ],
                [
                    'text' => 'ACOG Committee Opinion No. 767: Emergent Therapy for Acute-Onset, Severe Hypertension During Pregnancy and the Postpartum Period',
                    'url' => 'https://pubmed.ncbi.nlm.nih.gov/30575639/',
                ],
                [
                    'text' => 'SMFM Special Statement: A Quality Metric for Evaluating Timely Treatment of Severe Hypertension',
                    'url' => 'https://pubmed.ncbi.nlm.nih.gov/34648743/',
                ],
            ],
        ],
    ],
    'completion_cards' => [
        [
            'icon' => 'fas fa-book-medical',
            'title' => 'Knowledge Acquired',
            'text' => 'You reinforced the ED split between hypertensive emergency and asymptomatic elevated blood pressure.',
        ],
        [
            'icon' => 'fas fa-user-md',
            'title' => 'Clinical Skills',
            'text' => 'You improved your ability to screen for organ injury, choose focused testing, and avoid unsafe BP overcorrection.',
        ],
        [
            'icon' => 'fas fa-award',
            'title' => 'Operational Readiness',
            'text' => 'You now have a stronger quick-reference framework for emergency treatment, pregnancy escalation, and safe discharge planning.',
        ],
    ],
    'completion_message' => 'You have successfully completed the Hypertension course.',
];

require_once __DIR__ . '/../../includes/course_shell_renderer.php';
