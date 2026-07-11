<?php
/** @note PHP 8.4+ runtime target (EduBasic modernization) */
$shortnessSlides = [
    [
        'nav_title' => 'Respiratory Scope',
        'title_html' => '<i class="fas fa-lungs text-sky-100"></i> When Shortness Of Breath Looks Primarily Respiratory, Treat Pattern And Physiology Together',
        'subtitle' => 'This module focuses on the breathless patient whose dominant branch looks respiratory after the first stabilization pass',
        'heading_html' => '<i class="fas fa-compass"></i> Respiratory shortness of breath is more than a symptom list: it is an oxygenation, ventilation, and fatigue problem',
        'content_html' => 'Shortness of breath becomes a respiratory-management problem when the working phenotype centers on asthma, COPD, pneumonia, pneumothorax, pleural disease, airway inflammation, or hypercapnic ventilatory failure. The key emergency job is to connect the bedside pattern to the right oxygen strategy, bronchodilators, steroids, antibiotics, decompression, noninvasive ventilation, or escalation plan. A calm respiratory exam can mislead when fatigue or CO2 retention is rising.',
        'extra_html' => <<<'HTML'
<div class="sbx-interactive-block mt-6" data-sbx-phenotype-root>
    <div class="sbx-choice-grid">
        <button type="button" class="sbx-choice is-active" data-sbx-phenotype="obstructive">
            <span class="sbx-choice-icon"><i class="fas fa-wind"></i></span>
            <span class="sbx-choice-body">
                <strong>Obstructive</strong>
                <span>Asthma or COPD with airflow limitation.</span>
            </span>
        </button>
        <button type="button" class="sbx-choice" data-sbx-phenotype="infectious">
            <span class="sbx-choice-icon"><i class="fas fa-bacteria"></i></span>
            <span class="sbx-choice-body">
                <strong>Infectious</strong>
                <span>Pneumonia and lower respiratory infection.</span>
            </span>
        </button>
        <button type="button" class="sbx-choice" data-sbx-phenotype="pleural">
            <span class="sbx-choice-icon"><i class="fas fa-burst"></i></span>
            <span class="sbx-choice-body">
                <strong>Pleural</strong>
                <span>Pneumothorax, effusion, unilateral clues.</span>
            </span>
        </button>
        <button type="button" class="sbx-choice" data-sbx-phenotype="failure">
            <span class="sbx-choice-icon"><i class="fas fa-mask-ventilator"></i></span>
            <span class="sbx-choice-body">
                <strong>Ventilatory Failure</strong>
                <span>Fatigue, hypercapnia, NIV or intubation thinking.</span>
            </span>
        </button>
    </div>
    <div class="sbx-detail-panel">
        <div data-sbx-phenotype-detail="obstructive">
            <h4>Obstructive branch</h4>
            <p>Asthma and COPD become dangerous when the patient is tiring, moving less air, or sliding into hypercapnia, not only when the saturation number looks dramatic.</p>
            <ul>
                <li>Pair bronchodilators, steroids, and oxygen strategy with repeated reassessment.</li>
                <li>Listen for poor air movement, not just wheeze volume.</li>
                <li>Keep NIV and escalation in mind when fatigue appears.</li>
            </ul>
        </div>
        <div data-sbx-phenotype-detail="infectious" hidden>
            <h4>Infectious branch</h4>
            <p>Pneumonia is a respiratory complaint plus a perfusion and disposition problem. Oxygen need, sepsis markers, and follow-up reality decide whether the patient is safe.</p>
            <ul>
                <li>Use imaging and vitals to frame severity, not to replace the bedside impression.</li>
                <li>Ask whether this is pneumonia alone or pneumonia plus sepsis.</li>
                <li>Disposition should reflect oxygenation and reserve, not x-ray wording alone.</li>
            </ul>
        </div>
        <div data-sbx-phenotype-detail="pleural" hidden>
            <h4>Pleural branch</h4>
            <p>Pneumothorax, effusion, and empyema often declare themselves through sudden pleuritic dyspnea, asymmetry, or a unilateral exam that does not sound like diffuse wheeze.</p>
            <ul>
                <li>Tension physiology is a bedside call.</li>
                <li>Ultrasound and x-ray help, but they should not delay decompression when the pattern is obvious.</li>
                <li>Keep unilateral clues visible during the first pass.</li>
            </ul>
        </div>
        <div data-sbx-phenotype-detail="failure" hidden>
            <h4>Ventilatory failure branch</h4>
            <p>The respiratory complaint becomes a failure complaint when work of breathing, mental status, gas exchange, or fatigue say the patient may not hold the line much longer.</p>
            <ul>
                <li>Use blood gas and trajectory to decide whether NIV is buying time or losing it.</li>
                <li>The quiet, exhausted patient can be sicker than the noisy one.</li>
                <li>Have an intubation plan before the crash, not after it.</li>
            </ul>
        </div>
    </div>
</div>
<div class="grid-3 mt-6">
    <div class="icon-card">
        <i class="fas fa-wind"></i>
        <h3>Obstructive</h3>
        <p>Asthma and COPD need bronchodilators, steroids, oxygen strategy, and reassessment for fatigue.</p>
    </div>
    <div class="icon-card">
        <i class="fas fa-bacteria"></i>
        <h3>Infectious</h3>
        <p>Pneumonia and lower respiratory infection need severity framing, imaging context, and disposition discipline.</p>
    </div>
    <div class="icon-card">
        <i class="fas fa-triangle-exclamation"></i>
        <h3>Pleural / Failure</h3>
        <p>Pneumothorax, effusion, and ventilatory failure can deteriorate before the chart catches up.</p>
    </div>
</div>
HTML,
        'flashcards' => [
            [
                'tone' => 'danger',
                'front_eyebrow' => 'Respiratory red flag',
                'front_title' => 'What makes a wheezing patient dangerous?',
                'front_body' => 'Not just noise. Watch for poor air movement, exhaustion, and rising ventilatory failure.',
                'back_eyebrow' => 'Answer',
                'back_title' => 'Fatigue and silent chest matter more than loud wheeze',
                'back_body' => 'A quieter chest with worsening effort, poor speech, or altered mentation can signal impending respiratory failure.',
            ],
        ],
        'pearl' => 'Respiratory shortness of breath becomes high risk when ventilation and trajectory are worsening, not only when the saturation looks bad.',
    ],
    [
        'nav_title' => 'Asthma',
        'title_html' => '<i class="fas fa-wind text-cyan-100"></i> Severe Asthma Needs Repeated Bronchodilation, Early Steroids, And Vigilance For Exhaustion',
        'subtitle' => 'The sick asthma patient can crash from fatigue and airflow obstruction even before hypoxemia becomes dramatic',
        'heading_html' => '<i class="fas fa-lungs"></i> The key asthma question is whether the patient is still moving air safely',
        'content_html' => 'GINA continues to emphasize rapid inhaled bronchodilator therapy and early systemic corticosteroids for significant acute asthma exacerbations. Ipratropium, magnesium sulfate, and escalation planning become important in severe attacks. Red flags include inability to speak, altered mental status, silent chest, rising CO2, and poor response to initial therapy. Intubation is a rescue path, not a casual escalation, because severe asthma can be difficult to ventilate safely once the patient is on a ventilator.',
        'extra_html' => <<<'HTML'
<div class="grid-2 mt-6">
    <div class="card">
        <h3 style="font-weight: 700; margin-bottom: 0.75rem;">High-Yield First Moves</h3>
        <ul class="space-y-2">
            <li>Repeated short-acting bronchodilators</li>
            <li>Early systemic corticosteroids</li>
            <li>Add ipratropium in more severe presentations</li>
            <li>Escalate if fatigue or poor air movement appears</li>
        </ul>
    </div>
    <div class="card">
        <h3 style="font-weight: 700; margin-bottom: 0.75rem;">Danger Signs</h3>
        <ul class="space-y-2">
            <li>Silent chest or minimal air entry</li>
            <li>Inability to speak in phrases</li>
            <li>Confusion, drowsiness, or exhaustion</li>
            <li>Rising CO2 or worsening work of breathing</li>
        </ul>
    </div>
</div>
HTML,
        'micro_check' => [
            'tone' => 'danger',
            'eyebrow' => 'Asthma check',
            'title' => 'Quick Silent-Chest Signal',
            'prompt' => 'In an asthma patient, which finding is most concerning for impending respiratory failure?',
            'options' => [
                'A' => 'Mild wheeze with normal speech',
                'B' => 'Improving cough after one nebulizer',
                'C' => 'Poor air movement with exhaustion and broken speech',
                'D' => 'Mild tachycardia after albuterol',
            ],
            'answer' => 'C',
            'explanation' => 'Silent chest, exhaustion, and inability to speak normally are high-risk signs that ventilation is failing.',
            'success_message' => 'Correct. Poor air movement plus exhaustion is the danger pattern.',
            'failure_message' => 'Look for fatigue and poor air movement rather than loud wheeze alone.',
        ],
        'flashcards' => [
            [
                'tone' => 'primary',
                'front_eyebrow' => 'Recall',
                'front_title' => 'Asthma',
                'front_body' => 'Is a quieter chest better or worse in severe asthma?',
                'back_eyebrow' => 'Pearl',
                'back_title' => 'Remember',
                'back_body' => 'The worst asthma exam is often quieter, not louder.',
            ],
        ],
        'pearl' => 'The worst asthma exam is often quieter, not louder.',
    ],
    [
        'nav_title' => 'COPD',
        'title_html' => '<i class="fas fa-smog text-amber-100"></i> COPD Exacerbations Need Controlled Oxygen, Bronchodilators, Steroids, And NIV Awareness',
        'subtitle' => 'COPD management is strongest when oxygen, ventilation, bronchodilators, and infection triggers are handled together',
        'heading_html' => '<i class="fas fa-gauge-high"></i> COPD shortness of breath is about airflow obstruction and ventilatory reserve, not just low oxygen',
        'content_html' => 'GOLD guidance continues to support controlled oxygen therapy targeting about 88% to 92% for many COPD exacerbations, together with bronchodilators and systemic steroids. Antibiotics are appropriate when bacterial infection is suspected by sputum purulence, increased sputum volume, clinical pneumonia, or the need for ventilatory support. Blood gas interpretation and reassessment matter because hypercapnia and fatigue may define the next step better than the first pulse oximeter reading.',
        'extra_html' => <<<'HTML'
<div class="sbx-interactive-block mt-6" data-sbx-copd-root>
    <div class="sbx-choice-grid">
        <button type="button" class="sbx-choice is-active" data-sbx-copd="oxygen">
            <span class="sbx-choice-icon"><i class="fas fa-gauge-high"></i></span>
            <span class="sbx-choice-body">
                <strong>Controlled Oxygen</strong>
                <span>Target physiology, not reflex saturation.</span>
            </span>
        </button>
        <button type="button" class="sbx-choice" data-sbx-copd="therapy">
            <span class="sbx-choice-icon"><i class="fas fa-syringe"></i></span>
            <span class="sbx-choice-body">
                <strong>Core Therapy</strong>
                <span>Bronchodilators, steroids, infection thinking.</span>
            </span>
        </button>
        <button type="button" class="sbx-choice" data-sbx-copd="niv">
            <span class="sbx-choice-icon"><i class="fas fa-mask-ventilator"></i></span>
            <span class="sbx-choice-body">
                <strong>NIV Pivot</strong>
                <span>When hypercapnic fatigue should change the plan.</span>
            </span>
        </button>
        <button type="button" class="sbx-choice" data-sbx-copd="redflags">
            <span class="sbx-choice-icon"><i class="fas fa-triangle-exclamation"></i></span>
            <span class="sbx-choice-body">
                <strong>Red Flags</strong>
                <span>When the patient may be failing fast.</span>
            </span>
        </button>
    </div>
    <div class="sbx-detail-panel">
        <div data-sbx-copd-detail="oxygen">
            <h4>Controlled oxygen matters</h4>
            <p>Many COPD exacerbations need oxygen, but the safest move is usually measured oxygenation rather than reflexively driving every patient to maximal saturation.</p>
            <ul>
                <li>For many patients, a target around 88% to 92% is a useful anchor.</li>
                <li>Interpret oxygen need together with ventilation and mental status.</li>
                <li>Repeat reassessment matters more than a single pulse oximeter value.</li>
            </ul>
        </div>
        <div data-sbx-copd-detail="therapy" hidden>
            <h4>Core COPD treatment package</h4>
            <p>Bronchodilators and systemic steroids remain central, while antibiotics are guided by purulence, volume change, pneumonia, or the need for ventilatory support.</p>
            <ul>
                <li>Do not miss the infection trigger.</li>
                <li>Use the response to early therapy to judge trajectory.</li>
                <li>Keep the blood gas pathway visible when CO2 retention is likely.</li>
            </ul>
        </div>
        <div data-sbx-copd-detail="niv" hidden>
            <h4>When NIV becomes the better next move</h4>
            <p>NIV is most helpful when the patient is still protecting the airway, can cooperate, and shows a reversible hypercapnic failure pattern.</p>
            <ul>
                <li>Look for respiratory distress, acidosis, or rising CO2.</li>
                <li>Reassess within the first hour for real physiologic improvement.</li>
                <li>Do not let NIV delay intubation when the patient is losing ground.</li>
            </ul>
        </div>
        <div data-sbx-copd-detail="redflags" hidden>
            <h4>Red flags that mean the room should tighten up</h4>
            <p>Somnolence, worsening air hunger, silent or minimal air movement, persistent acidemia, or inability to tolerate support should push the team toward escalation.</p>
            <ul>
                <li>Watch for fatigue and mental-status change.</li>
                <li>Do not let a “known COPD” label make the decline feel routine.</li>
                <li>Failure often shows up in trajectory before collapse.</li>
            </ul>
        </div>
    </div>
</div>
<div class="grid-3 mt-6">
    <div class="card" style="border-top: 4px solid var(--warning);">
        <h3 style="font-weight: 700; margin-bottom: 0.75rem;">Controlled Oxygen</h3>
        <p style="margin: 0;">Avoid reflexively pushing every COPD patient to maximal saturation without considering ventilatory physiology.</p>
    </div>
    <div class="card" style="border-top: 4px solid var(--success);">
        <h3 style="font-weight: 700; margin-bottom: 0.75rem;">Medical Therapy</h3>
        <p style="margin: 0;">Bronchodilators and steroids remain core; antibiotics are selected when infection features or severity support them.</p>
    </div>
    <div class="card" style="border-top: 4px solid var(--danger);">
        <h3 style="font-weight: 700; margin-bottom: 0.75rem;">Escalation</h3>
        <p style="margin: 0;">Hypercapnia, worsening pH, fatigue, or poor response to initial therapy should trigger NIV or higher-level planning.</p>
    </div>
</div>
HTML,
        'flashcards' => [
            [
                'tone' => 'warning',
                'front_eyebrow' => 'COPD oxygen target',
                'front_title' => 'What saturation target fits many COPD exacerbations?',
                'front_body' => 'Think controlled oxygen, not automatic 100%.',
                'back_eyebrow' => 'Answer',
                'back_title' => 'Roughly 88% to 92%',
                'back_body' => 'Many COPD exacerbation patients are managed with controlled oxygen in that range while the team watches for ventilatory failure.',
            ],
        ],
        'micro_check' => [
            'tone' => 'warning',
            'eyebrow' => 'COPD check',
            'title' => 'Quick COPD Oxygen Target',
            'prompt' => 'For many COPD exacerbation patients, what oxygen saturation target is commonly recommended?',
            'options' => [
                'A' => '100% at all times',
                'B' => '96% to 100%',
                'C' => '88% to 92%',
                'D' => 'No oxygen should ever be used',
            ],
            'answer' => 'C',
            'explanation' => 'Controlled oxygen targeting roughly 88% to 92% is commonly recommended for many COPD exacerbations.',
            'success_message' => 'Correct. Controlled oxygen is part of safe COPD care.',
            'failure_message' => 'Think controlled oxygen rather than maximal saturation in many COPD exacerbations.',
        ],
        'pearl' => 'A COPD patient with a “good” saturation can still be in trouble if the ventilation story is worsening.',
    ],
    [
        'nav_title' => 'Pneumonia',
        'title_html' => '<i class="fas fa-lungs-virus text-emerald-100"></i> Pneumonia Shortness Of Breath Needs Severity Framing, Imaging, Antibiotics, And Sepsis Awareness',
        'subtitle' => 'The real question is not simply “Is there an infiltrate?” but whether the patient is stable enough for the floor, ICU, or home',
        'heading_html' => '<i class="fas fa-user-doctor"></i> Infectious shortness of breath becomes dangerous when oxygenation, blood pressure, mental status, or trajectory are unstable',
        'content_html' => 'Respiratory infection should be suspected when dyspnea is paired with fever, cough, sputum, pleuritic pain, consolidation clues, or sepsis physiology. Chest imaging helps anchor the diagnosis, but the emergency decision is really about severity, oxygen requirement, hemodynamics, mental status, comorbidity, and safe follow-up. Current ATS/IDSA pathways continue to support short antibiotic courses once clinical stability is achieved, but the unstable or septic patient belongs to a resuscitation pathway first.',
        'extra_html' => <<<'HTML'
<div class="sbx-interactive-block mt-6" data-sbx-niv-root>
    <div class="sbx-choice-grid">
        <button type="button" class="sbx-choice is-active" data-sbx-niv="candidate">
            <span class="sbx-choice-icon"><i class="fas fa-thumbs-up"></i></span>
            <span class="sbx-choice-body">
                <strong>Good Candidate</strong>
                <span>Reversible distress with airway protection intact.</span>
            </span>
        </button>
        <button type="button" class="sbx-choice" data-sbx-niv="poor">
            <span class="sbx-choice-icon"><i class="fas fa-ban"></i></span>
            <span class="sbx-choice-body">
                <strong>Poor Candidate</strong>
                <span>Vomiting, agitation, secretions, or rapid decline.</span>
            </span>
        </button>
        <button type="button" class="sbx-choice" data-sbx-niv="reassess">
            <span class="sbx-choice-icon"><i class="fas fa-clock"></i></span>
            <span class="sbx-choice-body">
                <strong>Reassess Fast</strong>
                <span>The first hour decides if NIV is helping.</span>
            </span>
        </button>
        <button type="button" class="sbx-choice" data-sbx-niv="intubate">
            <span class="sbx-choice-icon"><i class="fas fa-tube-ventilator"></i></span>
            <span class="sbx-choice-body">
                <strong>Intubate Now</strong>
                <span>When the physiology says the mask is too late.</span>
            </span>
        </button>
    </div>
    <div class="sbx-detail-panel">
        <div data-sbx-niv-detail="candidate">
            <h4>Who benefits from NIV</h4>
            <p>A cooperative patient with reversible respiratory distress, preserved airway protection, and a physiology that NIV can unload is the classic success pattern.</p>
            <ul>
                <li>COPD with hypercapnic distress is the high-yield example.</li>
                <li>Selected pulmonary edema patients also benefit.</li>
                <li>The mask should make the work of breathing look better quickly.</li>
            </ul>
        </div>
        <div data-sbx-niv-detail="poor" hidden>
            <h4>Who is a poor NIV candidate</h4>
            <p>If the patient cannot protect the airway, is vomiting, severely agitated, or drowning in secretions, the mask can become delay instead of treatment.</p>
            <ul>
                <li>Do not force NIV onto the wrong physiology.</li>
                <li>Mask intolerance is data, not just a compliance problem.</li>
                <li>Airway protection still outranks noninvasive support.</li>
            </ul>
        </div>
        <div data-sbx-niv-detail="reassess" hidden>
            <h4>The first hour matters most</h4>
            <p>NIV should produce visible physiologic improvement early: easier breathing, better mentation, improved gas exchange, or at least a cleaner trajectory.</p>
            <ul>
                <li>Use vitals, mental status, and blood gas trends together.</li>
                <li>No improvement is a warning, not a reason to wait indefinitely.</li>
                <li>Reassessment should be scheduled, not accidental.</li>
            </ul>
        </div>
        <div data-sbx-niv-detail="intubate" hidden>
            <h4>When the room should pivot to intubation</h4>
            <p>Persistent deterioration, exhaustion, worsening acidosis, or loss of airway control means the next move may need to be invasive support rather than “one more trial” of NIV.</p>
            <ul>
                <li>Get ahead of the crash by naming failure early.</li>
                <li>Use NIV as a bridge only when it is actually bridging somewhere safer.</li>
                <li>The right time to intubate is before the arrest.</li>
            </ul>
        </div>
    </div>
</div>
<div class="grid-2 mt-6">
    <div class="card">
        <h3 style="font-weight: 700; margin-bottom: 0.75rem;">Severity Questions</h3>
        <ul class="space-y-2">
            <li>Is there persistent hypoxemia or rising oxygen need?</li>
            <li>Is the patient hypotensive, confused, or septic?</li>
            <li>Can oral treatment and follow-up actually work here?</li>
            <li>Does imaging support a focal or diffuse infectious process?</li>
        </ul>
    </div>
    <div class="card">
        <h3 style="font-weight: 700; margin-bottom: 0.75rem;">Care Themes</h3>
        <ul class="space-y-2">
            <li>Start appropriate antibiotics when bacterial CAP is likely</li>
            <li>Address sepsis, oxygenation, and fluids based on physiology</li>
            <li>Reassess after initial therapy rather than assuming the first plan is enough</li>
        </ul>
    </div>
</div>
HTML,
        'pearl' => 'Pneumonia disposition is often decided by oxygenation, perfusion, and follow-up reality more than by the x-ray alone.',
    ],
    [
        'nav_title' => 'Pneumothorax',
        'title_html' => '<i class="fas fa-compress text-rose-100"></i> Pneumothorax And Pleural Disease Must Stay Visible In Acute Respiratory Shortness Of Breath',
        'subtitle' => 'Sudden pleuritic dyspnea, unilateral breath changes, and shock clues should keep the pleural branch active',
        'heading_html' => '<i class="fas fa-burst"></i> Tension physiology is a bedside diagnosis that should not wait for a perfect image',
        'content_html' => 'Pneumothorax can present with sudden dyspnea, pleuritic pain, unilateral breath-sound reduction, tachycardia, and respiratory distress. Tension physiology adds hemodynamic instability or rapidly worsening respiratory compromise and is treated immediately. Pleural effusions can also worsen shortness of breath, especially when large or infected, but the emergency pneumothorax patient is the one we cannot afford to miss while focusing only on wheeze or pneumonia.',
        'extra_html' => <<<'HTML'
<div class="grid-3 mt-6">
    <div class="card">
        <h3 style="font-weight: 700; margin-bottom: 0.75rem;">Pneumothorax Clues</h3>
        <p style="margin: 0;">Sudden pleuritic dyspnea, unilateral breath reduction, tachycardia, and distress.</p>
    </div>
    <div class="card">
        <h3 style="font-weight: 700; margin-bottom: 0.75rem;">Tension Pattern</h3>
        <p style="margin: 0;">Shock, rapidly worsening distress, and severe unilateral findings require decompression before delay.</p>
    </div>
    <div class="card">
        <h3 style="font-weight: 700; margin-bottom: 0.75rem;">Pleural Disease</h3>
        <p style="margin: 0;">Effusions and empyema can drive dyspnea too, especially when the respiratory reserve is already poor.</p>
    </div>
</div>
HTML,
        'micro_check' => [
            'tone' => 'danger',
            'eyebrow' => 'Pleural check',
            'title' => 'Quick Tension Pattern',
            'prompt' => 'Which bedside picture should push tension pneumothorax high on the list right now?',
            'options' => [
                'A' => 'Slow cough for a week with mild diffuse wheeze',
                'B' => 'Sudden pleuritic dyspnea with unilateral breath loss and hypotension',
                'C' => 'Stable orthopnea with leg edema',
                'D' => 'Mild sore throat with normal vitals',
            ],
            'answer' => 'B',
            'explanation' => 'Sudden pleuritic dyspnea plus unilateral findings and hemodynamic instability is the classic danger pattern.',
            'success_message' => 'Correct. That is the pleural emergency pattern we act on immediately.',
            'failure_message' => 'Look for sudden unilateral respiratory findings with instability.',
        ],
        'flashcards' => [
            [
                'tone' => 'info',
                'front_eyebrow' => 'Recall',
                'front_title' => 'Pneumothorax',
                'front_body' => 'Is tension pneumothorax primarily an imaging diagnosis?',
                'back_eyebrow' => 'Pearl',
                'back_title' => 'Remember',
                'back_body' => 'Tension pneumothorax is a physiology problem first and an imaging problem second.',
            ],
        ],
        'pearl' => 'Tension pneumothorax is a physiology problem first and an imaging problem second.',
    ],
    [
        'nav_title' => 'NIV and Failure',
        'title_html' => '<i class="fas fa-mask-ventilator text-violet-100"></i> Noninvasive Ventilation Helps The Right Patient, But Not The Wrong One',
        'subtitle' => 'NIV can unload work of breathing and improve gas exchange when the patient can still protect the airway and cooperate',
        'heading_html' => '<i class="fas fa-wave-square"></i> The question is whether the patient is failing in a way NIV can reverse safely',
        'content_html' => 'NIV is most useful when acute respiratory distress is driven by a reversible ventilatory or oxygenation problem such as COPD exacerbation with hypercapnic respiratory failure or selected cases of acute cardiogenic pulmonary edema. It is far less useful when the patient cannot protect the airway, is vomiting actively, is profoundly agitated, or is deteriorating too fast. Blood gas trends, mental status, work of breathing, and response in the first hour matter more than simply placing the mask.',
        'extra_html' => <<<'HTML'
<div class="grid-2 mt-6">
    <div class="card" style="border-left: 4px solid var(--success);">
        <h3 style="font-weight: 700; margin-bottom: 0.75rem;">Better NIV Candidates</h3>
        <ul class="space-y-2">
            <li>Hypercapnic COPD exacerbation with respiratory distress</li>
            <li>Selected acute pulmonary edema patients</li>
            <li>Cooperative patient with preserved airway protection</li>
        </ul>
    </div>
    <div class="card" style="border-left: 4px solid var(--danger);">
        <h3 style="font-weight: 700; margin-bottom: 0.75rem;">Poor NIV Candidates</h3>
        <ul class="space-y-2">
            <li>Cannot protect airway or manage secretions</li>
            <li>Persistent vomiting or severe agitation</li>
            <li>Rapid decompensation despite initial support</li>
        </ul>
    </div>
</div>
HTML,
        'flashcards' => [
            [
                'tone' => 'info',
                'front_eyebrow' => 'NIV principle',
                'front_title' => 'What should improve quickly after NIV starts?',
                'front_body' => 'Look at work of breathing, mental status, gas exchange, and trajectory.',
                'back_eyebrow' => 'Answer',
                'back_title' => 'The first hour should show physiologic response',
                'back_body' => 'If the patient is not breathing easier or the gas-exchange trend is not improving, the team should reassess the plan urgently.',
            ],
        ],
        'pearl' => 'A mask is not the treatment goal; physiologic improvement is the treatment goal.',
    ],
    [
        'nav_title' => 'Testing and Imaging',
        'title_html' => '<i class="fas fa-x-ray text-indigo-100"></i> Respiratory Testing Should Clarify Phenotype, Not Delay Treatment',
        'subtitle' => 'CXR, blood gas, ultrasound, viral testing, and selective labs should support the branch you are already on',
        'heading_html' => '<i class="fas fa-magnifying-glass-chart"></i> Shortness of breath workup is most useful when it answers what is happening to the lungs right now',
        'content_html' => 'Chest radiography is high yield in pneumonia, pleural disease, pulmonary edema context, and pneumothorax follow-up. Blood gas testing becomes especially useful in COPD, severe asthma, or unexplained respiratory distress when hypercapnia or fatigue is suspected. Ultrasound can rapidly clarify lung sliding, pleural fluid, or diffuse interstitial patterns. Viral testing and lab work should be used when they change isolation, diagnosis, or disposition rather than by routine habit alone.',
        'extra_html' => <<<'HTML'
<div class="grid-3 mt-6">
    <div class="card">
        <h3 style="font-weight: 700; margin-bottom: 0.75rem;">CXR</h3>
        <p style="margin: 0;">Best for pneumonia, edema context, pleural fluid, and pneumothorax review.</p>
    </div>
    <div class="card">
        <h3 style="font-weight: 700; margin-bottom: 0.75rem;">Blood Gas</h3>
        <p style="margin: 0;">Most helpful when ventilation failure or acid-base burden may change the next move.</p>
    </div>
    <div class="card">
        <h3 style="font-weight: 700; margin-bottom: 0.75rem;">Ultrasound</h3>
        <p style="margin: 0;">Useful for sliding, B-lines, effusions, and rapid bedside respiratory patterning.</p>
    </div>
</div>
HTML,
        'flashcards' => [
            [
                'tone' => 'warning',
                'front_eyebrow' => 'Recall',
                'front_title' => 'Testing and Imaging',
                'front_body' => 'What should a respiratory workup explain—and not distract from?',
                'back_eyebrow' => 'Pearl',
                'back_title' => 'Remember',
                'back_body' => 'A respiratory workup should explain the physiology you are seeing, not distract from it.',
            ],
        ],
        'pearl' => 'A respiratory workup should explain the physiology you are seeing, not distract from it.',
    ],
    [
        'nav_title' => 'Disposition',
        'title_html' => '<i class="fas fa-door-open text-teal-100"></i> Reassessment And Disposition Decide Whether Respiratory Shortness Of Breath Is Truly Safe',
        'subtitle' => 'Good disposition comes from trend, reserve, and diagnosis confidence, not just a temporary improvement',
        'heading_html' => '<i class="fas fa-clipboard-check"></i> The safest discharge is the one that still makes sense after treatment, repeat vitals, and reality checks',
        'content_html' => 'Admission or escalation is appropriate when there is ongoing oxygen need, hypercapnia, need for NIV, unresolved pneumonia severity, concern for pneumothorax or pleural complication, severe asthma, severe COPD, poor response to initial therapy, or unreliable follow-up. Discharge is strongest when the respiratory pattern is believable, oxygenation is stable, work of breathing is clearly improved, inhaler or antibiotic plans are in place, and the patient can actually return quickly if worse.',
        'extra_html' => <<<'HTML'
<div class="grid-2 mt-6">
    <div class="card" style="border-left: 4px solid var(--success);">
        <h3 style="font-weight: 700; margin-bottom: 0.75rem;">Safer Discharge Pattern</h3>
        <ul class="space-y-2">
            <li>Clear improvement in work of breathing</li>
            <li>Stable oxygenation on room air or baseline support</li>
            <li>Diagnosis and treatment plan fit the bedside story</li>
            <li>Follow-up and return precautions are realistic</li>
        </ul>
    </div>
    <div class="card" style="border-left: 4px solid var(--danger);">
        <h3 style="font-weight: 700; margin-bottom: 0.75rem;">Admission / Escalation Triggers</h3>
        <ul class="space-y-2">
            <li>Need for NIV or persistent oxygen support</li>
            <li>Severe asthma or COPD physiology</li>
            <li>Pneumonia with hypoxemia, sepsis, or frailty</li>
            <li>Unresolved diagnosis or repeated deterioration</li>
        </ul>
    </div>
</div>
HTML,
        'flashcards' => [
            [
                'tone' => 'success',
                'front_eyebrow' => 'Recall',
                'front_title' => 'Disposition',
                'front_body' => 'What is the real discharge test for this presentation?',
                'back_eyebrow' => 'Pearl',
                'back_title' => 'Remember',
                'back_body' => 'The real discharge test is whether the patient is safer now and still likely to be safe after leaving the ED.',
            ],
        ],
        'pearl' => 'The real discharge test is whether the patient is safer now and still likely to be safe after leaving the ED.',
    ],
];

$quizData = [
    [
        'q' => 'Which asthma finding is most concerning for impending respiratory failure?',
        'options' => [
            'Mild wheeze with full-sentence speech',
            'Poor air movement with exhaustion and broken speech',
            'Mild tachycardia after albuterol',
            'Cough that improves after a nebulizer',
        ],
        'correct' => 1,
        'exp' => 'Poor air movement plus exhaustion and broken speech is a high-risk severe asthma pattern.',
    ],
    [
        'q' => 'For many COPD exacerbation patients, what oxygen saturation target is commonly used?',
        'options' => [
            '100% at all times',
            '96% to 100%',
            '88% to 92%',
            'No oxygen should ever be used',
        ],
        'correct' => 2,
        'exp' => 'Controlled oxygen around 88% to 92% is commonly used for many COPD exacerbation patients.',
    ],
    [
        'q' => 'Which bedside picture should keep tension pneumothorax high on the list right now?',
        'options' => [
            'Slow cough with mild diffuse wheeze',
            'Sudden pleuritic dyspnea with unilateral breath loss and hypotension',
            'Stable orthopnea with leg edema',
            'Mild sore throat with normal vitals',
        ],
        'correct' => 1,
        'exp' => 'Sudden unilateral findings with instability is the tension pneumothorax danger pattern.',
    ],
    [
        'q' => 'Which patient is the strongest NIV candidate?',
        'options' => [
            'A vomiting patient who cannot protect the airway',
            'A profoundly agitated patient tearing off the mask',
            'A COPD patient with hypercapnic respiratory distress who can cooperate',
            'A patient in arrest',
        ],
        'correct' => 2,
        'exp' => 'NIV is most useful in a cooperative patient with reversible hypercapnic respiratory distress, especially COPD.',
    ],
    [
        'q' => 'What usually makes pneumonia disposition unsafe for discharge?',
        'options' => [
            'A single cough in the waiting room',
            'Hypoxemia, sepsis, or inability to ensure follow-up',
            'A normal temperature',
            'A request for a work note',
        ],
        'correct' => 1,
        'exp' => 'Pneumonia becomes unsafe for discharge when oxygenation, perfusion, or follow-up reliability are not reassuring.',
    ],
];

$courseConfig = [
    'title' => 'Shortness of Breath Management',
    'subtitle' => 'Respiratory Phenotypes, Oxygen Strategy, NIV, Pneumonia, Asthma, COPD, And Pleural Emergencies',
    'author' => 'AAliMD',
    'year' => '2026',
    'theme' => 'theme-shortness-of-breath.css',
    'estimated_minutes' => 20,
    'hero' => [
        'icon' => 'fas fa-lungs',
        'eyebrow' => 'Respiratory Companion Module',
        'title' => 'Shortness of breath becomes safer when we match the respiratory phenotype to the right support fast.',
        'description' => 'This course focuses on the respiratory branch of shortness of breath: severe asthma, COPD exacerbation, pneumonia, pneumothorax, NIV decisions, and reassessment before disposition.',
        'highlights' => [
            ['icon' => 'fas fa-book-open', 'title' => count($shortnessSlides) . ' Learning Slides', 'text' => 'From respiratory pattern recognition to safe disposition'],
            ['icon' => 'fas fa-mask-ventilator', 'title' => 'NIV And Ventilation', 'text' => 'Know when the mask helps and when it delays the real rescue'],
            ['icon' => 'fas fa-clipboard-check', 'title' => count($quizData) . ' Quiz Questions', 'text' => 'Rapid retention check for respiratory emergencies'],
        ],
        'callout_title' => 'Clinical Focus',
        'callout_html' => 'Use this module when the patient looks primarily respiratory after the first stabilization pass and you need sharper oxygen, bronchodilator, NIV, infection, and pleural-disease decisions.',
    ],
    'objectives' => [
        [
            'title' => 'Knowledge Goals',
            'icon' => 'fas fa-brain',
            'items' => [
                'Differentiate obstructive, infectious, pleural, and ventilatory-failure patterns within respiratory shortness of breath',
                'Keep silent chest, hypercapnia, pneumothorax, and pneumonia severity visible during initial management',
                'Use controlled oxygen and escalation decisions more intentionally in COPD and asthma',
            ],
        ],
        [
            'title' => 'Clinical Skills',
            'icon' => 'fas fa-stethoscope',
            'items' => [
                'Recognize when asthma, COPD, pneumonia, or pleural disease is the dominant respiratory branch',
                'Choose blood gas, chest imaging, ultrasound, NIV, and antibiotics based on physiology and trajectory',
                'Make safer admission and discharge decisions after true reassessment instead of one-time improvement',
            ],
        ],
    ],
    'inline_style' => <<<'CSS'
.sbx-interactive-block {
    margin-top: 1.5rem;
    border: 1px solid rgba(14, 165, 233, 0.14);
    background:
        radial-gradient(circle at top left, rgba(56, 189, 248, 0.18), transparent 42%),
        linear-gradient(145deg, rgba(255, 255, 255, 0.97), rgba(236, 254, 255, 0.94));
    border-radius: 24px;
    padding: 1.2rem;
    box-shadow: 0 20px 40px rgba(15, 23, 42, 0.08);
}

.sbx-choice-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(180px, 1fr));
    gap: 0.85rem;
}

.sbx-choice {
    display: flex;
    align-items: flex-start;
    gap: 0.85rem;
    width: 100%;
    border: 1px solid rgba(14, 165, 233, 0.16);
    border-radius: 18px;
    padding: 0.95rem 1rem;
    background: rgba(255, 255, 255, 0.88);
    color: var(--text-main);
    text-align: left;
    transition: transform 0.18s ease, box-shadow 0.18s ease, border-color 0.18s ease, background 0.18s ease;
}

.sbx-choice:hover,
.sbx-choice:focus-visible {
    transform: translateY(-2px);
    border-color: rgba(16, 185, 129, 0.34);
    box-shadow: 0 12px 24px rgba(14, 165, 233, 0.16);
    outline: none;
}

.sbx-choice.is-active {
    background: linear-gradient(135deg, rgba(14, 165, 233, 0.16), rgba(16, 185, 129, 0.1));
    border-color: rgba(14, 165, 233, 0.42);
    box-shadow: 0 16px 30px rgba(14, 165, 233, 0.16);
}

.sbx-choice-icon {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    width: 2.5rem;
    height: 2.5rem;
    border-radius: 999px;
    background: linear-gradient(135deg, rgba(14, 165, 233, 0.18), rgba(16, 185, 129, 0.14));
    color: #0f766e;
    flex-shrink: 0;
}

.sbx-choice-body {
    display: flex;
    flex-direction: column;
    gap: 0.18rem;
}

.sbx-choice-body strong {
    font-size: 0.98rem;
    font-weight: 800;
}

.sbx-choice-body span {
    font-size: 0.83rem;
    color: var(--text-muted);
}

.sbx-detail-panel {
    margin-top: 1rem;
    border-radius: 20px;
    padding: 1rem 1.1rem;
    background: rgba(255, 255, 255, 0.82);
    border: 1px solid rgba(148, 163, 184, 0.2);
}

.sbx-detail-panel h4 {
    margin: 0 0 0.55rem;
    font-size: 1rem;
    font-weight: 800;
    color: #0f766e;
}

.sbx-detail-panel p {
    margin: 0;
    color: var(--text-main);
}

.sbx-detail-panel ul {
    margin: 0.9rem 0 0;
    padding-left: 1.15rem;
}

.sbx-detail-panel li + li {
    margin-top: 0.38rem;
}

body:is(html[data-theme="dark"], html.dark-mode, body.dark-mode, .dark-mode) .sbx-interactive-block {
    border-color: rgba(56, 189, 248, 0.2);
    background:
        radial-gradient(circle at top left, rgba(14, 165, 233, 0.16), transparent 42%),
        linear-gradient(145deg, rgba(15, 23, 42, 0.96), rgba(30, 41, 59, 0.94));
    box-shadow: 0 22px 42px rgba(2, 6, 23, 0.34);
}

body:is(html[data-theme="dark"], html.dark-mode, body.dark-mode, .dark-mode) .sbx-choice {
    background: rgba(15, 23, 42, 0.78);
    border-color: rgba(56, 189, 248, 0.22);
}

body:is(html[data-theme="dark"], html.dark-mode, body.dark-mode, .dark-mode) .sbx-choice.is-active {
    background: linear-gradient(135deg, rgba(14, 165, 233, 0.26), rgba(5, 150, 105, 0.18));
    border-color: rgba(16, 185, 129, 0.32);
}

body:is(html[data-theme="dark"], html.dark-mode, body.dark-mode, .dark-mode) .sbx-choice-icon {
    color: #67e8f9;
    background: linear-gradient(135deg, rgba(14, 165, 233, 0.22), rgba(16, 185, 129, 0.18));
}

body:is(html[data-theme="dark"], html.dark-mode, body.dark-mode, .dark-mode) .sbx-choice-body strong,
body:is(html[data-theme="dark"], html.dark-mode, body.dark-mode, .dark-mode) .sbx-detail-panel h4,
body:is(html[data-theme="dark"], html.dark-mode, body.dark-mode, .dark-mode) .sbx-detail-panel p,
body:is(html[data-theme="dark"], html.dark-mode, body.dark-mode, .dark-mode) .sbx-detail-panel li {
    color: #e2e8f0;
}

body:is(html[data-theme="dark"], html.dark-mode, body.dark-mode, .dark-mode) .sbx-choice-body span {
    color: #cbd5e1;
}

body:is(html[data-theme="dark"], html.dark-mode, body.dark-mode, .dark-mode) .sbx-detail-panel {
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
        initChoiceBlock('[data-sbx-phenotype-root]', 'data-sbx-phenotype', 'data-sbx-phenotype-detail');
        initChoiceBlock('[data-sbx-copd-root]', 'data-sbx-copd', 'data-sbx-copd-detail');
        initChoiceBlock('[data-sbx-niv-root]', 'data-sbx-niv', 'data-sbx-niv-detail');
    });
})();
JS,
    'slides' => $shortnessSlides,
    'summary' => [
        'core_points' => [
            'Respiratory shortness of breath becomes high risk when ventilation, fatigue, or trajectory are worsening',
            'Severe asthma and COPD need early bronchodilator strategy plus careful reassessment for failure',
            'Pneumonia, pneumothorax, and pleural disease change the branch fast and should stay visible',
            'NIV works best when the patient is a good physiologic and airway candidate',
        ],
        'pearl_points' => [
            'The worst asthma patient may be getting quieter, not louder',
            'Controlled oxygen matters in many COPD exacerbations',
            'Tension pneumothorax is treated from the bedside pattern, not from delayed perfection',
            'Respiratory disposition depends on trend and reserve, not a single improved vital sign',
        ],
        'callout_html' => 'Use the quiz to lock in asthma red flags, COPD oxygen targets, NIV selection, pneumonia severity framing, and pleural emergency recognition.',
    ],
    'quiz' => $quizData,
    'references' => [
        [
            'title' => 'Obstructive And Respiratory Failure Guidance',
            'icon' => 'fas fa-wind',
            'tone' => 'primary',
            'items' => [
                [
                    'text' => 'GINA 2025 Global Strategy For Asthma Management And Prevention',
                    'url' => 'https://ginasthma.org/2025-gina-strategy-report/',
                ],
                [
                    'text' => 'GOLD 2026 Report And Pocket Guide',
                    'url' => 'https://goldcopd.org/2026-gold-report-and-pocket-guide/',
                ],
                [
                    'text' => 'ATS/ERS Clinical Practice Guideline On Noninvasive Ventilation For Acute Respiratory Failure',
                    'url' => 'https://www.thoracic.org/statements/resources/cc/niv-guidelines.pdf',
                ],
            ],
        ],
        [
            'title' => 'Pneumonia And Acute Respiratory Assessment',
            'icon' => 'fas fa-lungs-virus',
            'tone' => 'warning',
            'items' => [
                [
                    'text' => 'ATS/IDSA Community-Acquired Pneumonia Clinical Pathway',
                    'url' => 'https://www.idsociety.org/practice-guideline/community-acquired-pneumonia-cap-in-adults/',
                ],
                [
                    'text' => 'ATS 2025 Pneumonia Guideline Update: Antibiotics And Steroids In Adults With Pneumonia',
                    'url' => 'https://site.thoracic.org/press-releases/treatment-with-antibiotics-and-steroids-in-adults-with-pneumonia-addressed-in-latest-clinical-practice-guideline',
                ],
                [
                    'text' => 'Point-of-Care Ultrasound In Dyspnea: 2024 Clinical Review',
                    'url' => 'https://pubmed.ncbi.nlm.nih.gov/38362007/',
                ],
            ],
        ],
    ],
    'completion_cards' => [
        [
            'icon' => 'fas fa-book-medical',
            'title' => 'Knowledge Acquired',
            'text' => 'You reinforced the respiratory phenotypes that change shortness-of-breath management fast.',
        ],
        [
            'icon' => 'fas fa-user-md',
            'title' => 'Clinical Skills',
            'text' => 'You improved your ability to use oxygen, bronchodilators, NIV, antibiotics, imaging, and reassessment more deliberately.',
        ],
        [
            'icon' => 'fas fa-award',
            'title' => 'Operational Readiness',
            'text' => 'You now have a cleaner respiratory-management framework for the breathless patient whose main problem is in the lungs.',
        ],
    ],
    'completion_message' => 'You have successfully completed the Shortness of Breath Management course.',
];

require_once __DIR__ . '/../../includes/course_shell_renderer.php';
