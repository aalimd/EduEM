<?php
/** @note PHP 8.4+ runtime target (EduBasic modernization) */
$dyspneaSlides = [
    [
        'nav_title' => 'First 5 Minutes',
        'title_html' => '<i class="fas fa-triangle-exclamation text-lime-100"></i> Acute Dyspnea Starts With Airway, Breathing, Oxygenation, And Immediate Killers',
        'subtitle' => 'The first ED split is crashing versus not crashing, not asthma versus COPD versus PE',
        'heading_html' => '<i class="fas fa-stopwatch"></i> Dyspnea becomes safer when we stabilize first and diagnose second',
        'content_html' => 'Acute dyspnea evaluation begins with airway patency, work of breathing, oxygen saturation, mental status, circulation, and whether the patient is tiring or failing. Tension pneumothorax, severe asthma, massive PE, acute pulmonary edema, airway obstruction, and sepsis all belong in the first-minute differential. Supplemental oxygen, noninvasive ventilation, bronchodilators, needle decompression, or intubation planning may be more important than the exact label in the first few minutes.',
        'extra_html' => <<<'HTML'
<div class="dyspnea-interactive mt-6" data-dyspnea-abcde-root>
    <div class="dyspnea-interactive__intro">
        <p class="dyspnea-interactive__eyebrow">Bring back the old ABCDE rhythm</p>
        <h3 class="dyspnea-interactive__title">Tap the ABCDE step you are actively checking in the first minutes</h3>
        <p class="dyspnea-interactive__copy">This restores the old procedural feel of the course so the learner walks through a real first-5-minutes respiratory assessment instead of only reading summary cards.</p>
    </div>
    <div class="dyspnea-choice-grid" role="tablist" aria-label="Dyspnea ABCDE assessment">
        <button type="button" class="dyspnea-choice is-active" data-dyspnea-abcde="airway" aria-selected="true">
            <span class="dyspnea-choice__label">Airway</span>
            <span class="dyspnea-choice__sub">Stridor, obstruction, inability to phonate</span>
        </button>
        <button type="button" class="dyspnea-choice" data-dyspnea-abcde="breathing" aria-selected="false">
            <span class="dyspnea-choice__label">Breathing</span>
            <span class="dyspnea-choice__sub">Work, rate, chest movement, silent chest</span>
        </button>
        <button type="button" class="dyspnea-choice" data-dyspnea-abcde="circulation" aria-selected="false">
            <span class="dyspnea-choice__label">Circulation</span>
            <span class="dyspnea-choice__sub">Shock, edema, PE, cardiac failure clues</span>
        </button>
        <button type="button" class="dyspnea-choice" data-dyspnea-abcde="disability" aria-selected="false">
            <span class="dyspnea-choice__label">Disability</span>
            <span class="dyspnea-choice__sub">Mental status, fatigue, CO2 retention</span>
        </button>
        <button type="button" class="dyspnea-choice" data-dyspnea-abcde="exposure" aria-selected="false">
            <span class="dyspnea-choice__label">Exposure</span>
            <span class="dyspnea-choice__sub">Rash, trauma, fever, leg swelling</span>
        </button>
    </div>
    <div class="dyspnea-panel" data-dyspnea-abcde-panel aria-live="polite">
            <div class="dyspnea-panel__headline">
                <span class="dyspnea-panel__pill">A</span>
                <h4 class="dyspnea-panel__title">Airway asks whether the patient can still move air past the upper airway safely.</h4>
            </div>
            <p class="dyspnea-panel__copy">Stridor, muffled voice, inability to phonate, angioedema, foreign-body concern, or impending exhaustion should move you toward immediate airway planning rather than a slow diagnostic workup.</p>
            <div class="dyspnea-panel__grid">
                <div class="dyspnea-panel__card">
                    <h4>High-yield first move</h4>
                    <p>Look for obstruction, listen for stridor, and decide whether the patient needs immediate airway backup.</p>
                </div>
                <div class="dyspnea-panel__card">
                    <h4>Do not miss</h4>
                    <p>A patient who can barely speak or is losing airway control may deteriorate before imaging or labs matter.</p>
                </div>
                <div class="dyspnea-panel__card">
                    <h4>ED next step</h4>
                    <p>Prepare airway rescue early if the upper-airway story is unstable.</p>
                </div>
            </div>
        </div>
</div>
<div class="dyspnea-interactive mt-6" data-dyspnea-escalation-root>
    <div class="dyspnea-interactive__intro">
        <p class="dyspnea-interactive__eyebrow dyspnea-interactive__eyebrow--danger">Escalation chooser</p>
        <h3 class="dyspnea-interactive__title">Tap the intervention that fits the physiology you are seeing</h3>
        <p class="dyspnea-interactive__copy">This restores the old bedside “what do I do right now?” learning pattern, which is especially useful when the patient is tiring in front of you.</p>
    </div>
    <div class="dyspnea-choice-grid" role="tablist" aria-label="Dyspnea escalation decisions">
        <button type="button" class="dyspnea-choice dyspnea-choice--danger is-active" data-dyspnea-escalation="oxygen" aria-selected="true">
            <span class="dyspnea-choice__label">Supplemental Oxygen</span>
            <span class="dyspnea-choice__sub">Hypoxemia or high-risk work of breathing</span>
        </button>
        <button type="button" class="dyspnea-choice dyspnea-choice--danger" data-dyspnea-escalation="niv" aria-selected="false">
            <span class="dyspnea-choice__label">NIV</span>
            <span class="dyspnea-choice__sub">Pulmonary edema or hypercapnic failure pattern</span>
        </button>
        <button type="button" class="dyspnea-choice dyspnea-choice--danger" data-dyspnea-escalation="decompression" aria-selected="false">
            <span class="dyspnea-choice__label">Needle / Tube</span>
            <span class="dyspnea-choice__sub">Tension pneumothorax pattern</span>
        </button>
        <button type="button" class="dyspnea-choice dyspnea-choice--danger" data-dyspnea-escalation="intubation" aria-selected="false">
            <span class="dyspnea-choice__label">Intubation Prep</span>
            <span class="dyspnea-choice__sub">Exhaustion, inability to protect airway, failing ventilation</span>
        </button>
    </div>
    <div class="dyspnea-panel dyspnea-panel--danger" data-dyspnea-escalation-panel aria-live="polite">
            <div class="dyspnea-panel__headline">
                <span class="dyspnea-panel__pill">Immediate support</span>
                <h4 class="dyspnea-panel__title">Supplemental oxygen treats hypoxemia and buys time, but it is not the whole plan.</h4>
            </div>
            <p class="dyspnea-panel__copy">Give oxygen when the patient is hypoxemic or obviously struggling, but do not mistake temporary saturation improvement for definitive management.</p>
            <div class="dyspnea-panel__grid">
                <div class="dyspnea-panel__card">
                    <h4>High-yield first move</h4>
                    <p>Correct hypoxemia and reassess the work of breathing immediately.</p>
                </div>
                <div class="dyspnea-panel__card">
                    <h4>Do not miss</h4>
                    <p>Severe dyspnea can still be dangerous even before the pulse oximeter looks dramatic.</p>
                </div>
                <div class="dyspnea-panel__card">
                    <h4>ED next step</h4>
                    <p>Keep searching for the cause while supporting oxygenation.</p>
                </div>
            </div>
        </div>
</div>
<div class="grid-3 mt-6">
    <div class="icon-card">
        <i class="fas fa-lungs"></i>
        <h3>Airway / Ventilation</h3>
        <p>Stridor, silent chest, exhaustion, altered mental status, or inability to speak full sentences are immediate danger signs.</p>
    </div>
    <div class="icon-card">
        <i class="fas fa-gauge-high"></i>
        <h3>Oxygenation</h3>
        <p>Hypoxemia matters, but severe dyspnea can still be dangerous even before the pulse oximeter looks dramatic.</p>
    </div>
    <div class="icon-card">
        <i class="fas fa-skull-crossbones"></i>
        <h3>Immediate Killers</h3>
        <p>Tension pneumothorax, massive PE, pulmonary edema, airway obstruction, and severe asthma belong on the first screen.</p>
    </div>
</div>
HTML,
        'flashcards' => [
            [
                'tone' => 'danger',
                'front_eyebrow' => 'First move',
                'front_title' => 'What matters before a detailed differential?',
                'front_body' => 'Think airway, work of breathing, and whether the patient is about to fail.',
                'back_eyebrow' => 'Answer',
                'back_title' => 'Stabilize oxygenation and ventilation',
                'back_body' => 'Acute dyspnea care starts with ABC stabilization and immediate killer recognition before narrowing the exact disease label.',
            ],
        ],
        'pearl' => 'The sick dyspneic patient often declares the need for intervention before they declare the diagnosis.',
    ],
    [
        'nav_title' => 'Pattern Recognition',
        'title_html' => '<i class="fas fa-sitemap text-cyan-100"></i> Pattern Recognition: Obstructive, Cardiac, Embolic, Infectious, Pleural, Metabolic',
        'subtitle' => 'The history and first look usually point toward the next diagnostic branch',
        'heading_html' => '<i class="fas fa-filter"></i> Dyspnea gets safer when we sort by physiology, not just by symptom word',
        'content_html' => 'Wheezing suggests obstructive disease but does not fully exclude heart failure. Orthopnea, crackles, edema, and hypertension point toward acute heart failure. Sudden pleuritic pain, tachycardia, syncope, or risk factors raise concern for pulmonary embolism. Fever and focal findings suggest pneumonia. Unilateral absent breath sounds or sudden pleuritic distress should keep pneumothorax visible. Severe metabolic acidosis, anemia, and sepsis can also present as primary shortness of breath.',
        'extra_html' => <<<'HTML'
<div class="dyspnea-interactive mt-6" data-dyspnea-sorter-root>
    <div class="dyspnea-interactive__intro">
        <p class="dyspnea-interactive__eyebrow dyspnea-interactive__eyebrow--info">Restore the old differential sorter</p>
        <h3 class="dyspnea-interactive__title">Tap the physiologic branch that best matches the story</h3>
        <p class="dyspnea-interactive__copy">This keeps the newer pattern-based shell structure, but brings back the old click-to-sort feel that made dyspnea differentials easier to retain.</p>
    </div>
    <div class="dyspnea-choice-grid" role="tablist" aria-label="Dyspnea differential sorter">
        <button type="button" class="dyspnea-choice dyspnea-choice--info is-active" data-dyspnea-sorter="obstructive" aria-selected="true">
            <span class="dyspnea-choice__label">Obstructive</span>
            <span class="dyspnea-choice__sub">Asthma, COPD, wheeze, prolonged expiration</span>
        </button>
        <button type="button" class="dyspnea-choice dyspnea-choice--info" data-dyspnea-sorter="cardiac" aria-selected="false">
            <span class="dyspnea-choice__label">Cardiac</span>
            <span class="dyspnea-choice__sub">Orthopnea, edema, crackles, pulmonary edema</span>
        </button>
        <button type="button" class="dyspnea-choice dyspnea-choice--info" data-dyspnea-sorter="embolic" aria-selected="false">
            <span class="dyspnea-choice__label">Embolic / Pleural</span>
            <span class="dyspnea-choice__sub">PE, pneumothorax, pleuritic distress</span>
        </button>
        <button type="button" class="dyspnea-choice dyspnea-choice--info" data-dyspnea-sorter="infectious" aria-selected="false">
            <span class="dyspnea-choice__label">Infectious</span>
            <span class="dyspnea-choice__sub">Pneumonia, sepsis, focal chest symptoms</span>
        </button>
        <button type="button" class="dyspnea-choice dyspnea-choice--info" data-dyspnea-sorter="metabolic" aria-selected="false">
            <span class="dyspnea-choice__label">Metabolic / Mimic</span>
            <span class="dyspnea-choice__sub">Acidosis, anemia, panic, toxic-metabolic stress</span>
        </button>
    </div>
    <div class="dyspnea-panel dyspnea-panel--info" data-dyspnea-sorter-panel aria-live="polite">
            <div class="dyspnea-panel__headline">
                <span class="dyspnea-panel__pill">Obstructive branch</span>
                <h4 class="dyspnea-panel__title">Wheeze and prolonged expiration point toward asthma or COPD, but still demand severity grading.</h4>
            </div>
            <p class="dyspnea-panel__copy">The key risk is not just bronchospasm. It is whether ventilation is failing, the patient is tiring, and CO2 is rising.</p>
            <div class="dyspnea-panel__grid">
                <div class="dyspnea-panel__card">
                    <h4>High-yield first move</h4>
                    <p>Use bronchodilators, steroids, oxygen strategy, and consider NIV for the right COPD patient.</p>
                </div>
                <div class="dyspnea-panel__card">
                    <h4>Do not miss</h4>
                    <p>A silent chest is worse than a loud wheeze, and heart failure can wheeze too.</p>
                </div>
                <div class="dyspnea-panel__card">
                    <h4>ED next step</h4>
                    <p>Assess severity and escalation need, not just the label.</p>
                </div>
            </div>
        </div>
</div>
<div class="grid-2 mt-6">
    <div class="card">
        <h3 style="font-weight: 700; margin-bottom: 0.75rem;">Pattern Clues</h3>
        <ul class="space-y-2">
            <li>Wheeze and prolonged expiration: asthma or COPD</li>
            <li>Orthopnea, crackles, edema: heart failure pattern</li>
            <li>Pleuritic pain, syncope, tachycardia: PE or pneumothorax pattern</li>
            <li>Fever and focal chest symptoms: infection pattern</li>
        </ul>
    </div>
    <div class="card">
        <h3 style="font-weight: 700; margin-bottom: 0.75rem;">Do Not Forget</h3>
        <ul class="space-y-2">
            <li>Silent chest can be worse than loud wheeze</li>
            <li>Heart failure can wheeze</li>
            <li>Normal pulse ox does not safely exclude serious disease early</li>
            <li>Metabolic dyspnea may have a normal chest exam</li>
        </ul>
    </div>
</div>
HTML,
        'micro_check' => [
            'tone' => 'warning',
            'eyebrow' => 'Pattern check',
            'title' => 'Quick PE Signal',
            'prompt' => 'Which dyspnea story should keep pulmonary embolism high on the ED differential?',
            'options' => [
                'A' => 'Slowly progressive dyspnea with chronic bilateral edema only',
                'B' => 'Sudden dyspnea with pleuritic chest pain, tachycardia, and syncope risk',
                'C' => 'URI symptoms with mild cough for one day',
                'D' => 'Stable chronic anemia with no acute change',
            ],
            'answer' => 'B',
            'explanation' => 'Sudden pleuritic dyspnea with tachycardia and syncope or PE risk factors fits the acute PE pathway.',
            'success_message' => 'Correct. That is the embolic dyspnea pattern we should actively pursue.',
            'failure_message' => 'Look for the sudden pleuritic dyspnea pattern with hemodynamic or embolic clues.',
        ],
        'pearl' => 'Dyspnea pattern recognition prevents us from treating every breathless patient as “just another wheezer.”',
    ],
    [
        'nav_title' => 'History and Exam',
        'title_html' => '<i class="fas fa-clipboard-list text-emerald-100"></i> Focused History And Exam Should Search For Failure, PE, Infection, And Airway Risk',
        'subtitle' => 'Onset, orthopnea, pleuritic pain, fever, sputum, edema, exposure history, and exam work change the pathway fast',
        'heading_html' => '<i class="fas fa-stethoscope"></i> The key dyspnea questions are the ones that move imaging, ventilation, and disposition',
        'content_html' => 'A useful dyspnea history asks about sudden versus progressive onset, orthopnea, PND, chest pain, pleurisy, cough, sputum, fever, leg swelling, prior VTE, asthma or COPD history, smoking, heart failure, sick contacts, and inhaler response. The exam should document respiratory rate, retractions, ability to speak, wheeze or crackles, unilateral breath sounds, JVP, peripheral edema, perfusion, and whether the patient is tiring or confused. Bedside appearance often matters as much as the stethoscope.',
        'extra_html' => <<<'HTML'
<div class="grid-2 mt-6">
    <div class="card">
        <h3 style="font-weight: 700; margin-bottom: 0.75rem;">History Questions That Matter</h3>
        <ul class="space-y-2">
            <li>Sudden or progressive?</li>
            <li>Orthopnea, chest pain, pleurisy, fever, sputum, or edema?</li>
            <li>Prior asthma, COPD, heart failure, or PE history?</li>
            <li>Recent immobilization, surgery, infection, or inhaler nonadherence?</li>
        </ul>
    </div>
    <div class="card">
        <h3 style="font-weight: 700; margin-bottom: 0.75rem;">Exam Priorities</h3>
        <ul class="space-y-2">
            <li>Work of breathing and sentence tolerance</li>
            <li>Wheeze, crackles, unilateral breath reduction, stridor</li>
            <li>Edema, perfusion, JVP, and shock clues</li>
            <li>Signs of fatigue, silent chest, or impending failure</li>
        </ul>
    </div>
</div>
HTML,
        'flashcards' => [
            [
                'tone' => 'primary',
                'front_eyebrow' => 'Recall',
                'front_title' => 'History and Exam',
                'front_body' => 'What is the dyspnea exam really a reassessment of?',
                'back_eyebrow' => 'Pearl',
                'back_title' => 'Remember',
                'back_body' => 'The dyspnea exam is really a reassessment of physiology, not just auscultation.',
            ],
        ],
        'pearl' => 'The dyspnea exam is really a reassessment of physiology, not just auscultation.',
    ],
    [
        'nav_title' => 'Initial Tests',
        'title_html' => '<i class="fas fa-vials text-blue-100"></i> Initial Tests Should Answer The Leading Physiologic Question',
        'subtitle' => 'ECG, CXR, blood gas, troponin, BNP, and selected labs are tools, not rituals',
        'heading_html' => '<i class="fas fa-magnifying-glass-chart"></i> The best dyspnea workup is targeted and fast, not broad and aimless',
        'content_html' => 'Common early tests in dyspnea include ECG, chest radiograph, focused bloodwork, troponin, BNP, venous or arterial blood gas when ventilation or acid-base status matters, and viral testing when it changes disposition or cohorting. BNP and troponin support a cardiac pathway but do not replace the exam. Blood gas becomes especially useful in COPD, severe asthma, and unexplained respiratory distress when hypercapnia or fatigue is suspected. No single lab rules out PE, pneumonia, or heart failure by itself.',
        'extra_html' => <<<'HTML'
<div class="grid-3 mt-6">
    <div class="card" style="border-top: 4px solid var(--info);">
        <h3 style="font-weight: 700; margin-bottom: 0.75rem;">ECG / Troponin</h3>
        <p style="margin: 0;">Useful when ACS, arrhythmia, strain, or heart failure is in the differential.</p>
    </div>
    <div class="card" style="border-top: 4px solid var(--warning);">
        <h3 style="font-weight: 700; margin-bottom: 0.75rem;">CXR / Gas</h3>
        <p style="margin: 0;">Helpful for pneumonia, edema, pneumothorax, and ventilation failure context.</p>
    </div>
    <div class="card" style="border-top: 4px solid var(--danger);">
        <h3 style="font-weight: 700; margin-bottom: 0.75rem;">Selective Labs</h3>
        <p style="margin: 0;">D-dimer, BNP, lactate, CBC, and chemistry should support the pathway you actually suspect.</p>
    </div>
</div>
HTML,
        'flashcards' => [
            [
                'tone' => 'info',
                'front_eyebrow' => 'Recall',
                'front_title' => 'Initial Tests',
                'front_body' => 'Which dyspnea test is best for the next hour?',
                'back_eyebrow' => 'Pearl',
                'back_title' => 'Remember',
                'back_body' => 'In dyspnea, the best test is the one that changes what we do in the next hour.',
            ],
        ],
        'pearl' => 'In dyspnea, the best test is the one that changes what we do in the next hour.',
    ],
    [
        'nav_title' => 'Imaging and POCUS',
        'title_html' => '<i class="fas fa-camera text-sky-100"></i> Imaging And POCUS Can Sort The Breathless Patient Fast',
        'subtitle' => 'Chest x-ray, bedside ultrasound, and CTPA should be driven by the likely disease branch',
        'heading_html' => '<i class="fas fa-wave-square"></i> Imaging should help answer whether this is edema, obstruction, infection, pleural disease, or PE',
        'content_html' => 'Chest radiography remains a high-yield early tool for pneumonia, pulmonary edema, pleural effusion, and pneumothorax context. Point-of-care ultrasound is increasingly useful in dyspnea for lung sliding, B-lines, pleural effusion, gross LV dysfunction, RV strain clues, and volume status patterning. CT pulmonary angiography is appropriate when PE probability is not low enough to exclude clinically and the diagnostic path supports it. POCUS should accelerate good reasoning, not replace it.',
        'extra_html' => <<<'HTML'
<div class="grid-2 mt-6">
    <div class="card">
        <h3 style="font-weight: 700; margin-bottom: 0.75rem;">High-Yield Early Imaging</h3>
        <ul class="space-y-2">
            <li>CXR for edema, pneumonia, effusion, and pneumothorax context</li>
            <li>Lung ultrasound for B-lines, sliding, consolidation, or effusion</li>
            <li>Cardiac ultrasound for gross ventricular or pericardial clues</li>
        </ul>
    </div>
    <div class="card">
        <h3 style="font-weight: 700; margin-bottom: 0.75rem;">PE Imaging Logic</h3>
        <ul class="space-y-2">
            <li>Use PERC only in truly very-low-risk patients</li>
            <li>D-dimer works after structured low or intermediate risk assessment</li>
            <li>CTPA is for the patient whose pretest pathway actually supports PE imaging</li>
        </ul>
    </div>
</div>
HTML,
        'flashcards' => [
            [
                'tone' => 'info',
                'front_eyebrow' => 'PE workup',
                'front_title' => 'When is PERC useful?',
                'front_body' => 'Think about pretest probability before ordering a D-dimer.',
                'back_eyebrow' => 'Answer',
                'back_title' => 'Only in truly very-low-risk patients',
                'back_body' => 'PERC is meant for patients whose clinical probability is already very low before testing begins.',
            ],
        ],
        'pearl' => 'Good dyspnea imaging is not one test for everyone; it is the right test for the branch you are on.',
    ],
    [
        'nav_title' => 'Cardiac Dyspnea',
        'title_html' => '<i class="fas fa-heart text-red-100"></i> Acute Heart Failure And Cardiogenic Dyspnea Need Fast Unloading, Not Just Oxygen',
        'subtitle' => 'Orthopnea, crackles, edema, hypertension, and pulmonary congestion should push the cardiac pathway forward',
        'heading_html' => '<i class="fas fa-bolt"></i> The breathless fluid-overloaded patient improves when pressure and congestion are treated, not when we just chase saturation',
        'content_html' => 'Acute heart failure dyspnea often presents with orthopnea, crackles, edema, elevated BP, and pulmonary congestion. Noninvasive ventilation can rapidly reduce work of breathing and support oxygenation in selected patients. Diuresis, vasodilators when blood pressure allows, and treatment of the precipitant are more important than reflexively flooding the patient with oxygen if they are not severely hypoxemic. Cardiac dyspnea should always keep ACS, arrhythmia, and valvular disease in mind.',
        'extra_html' => <<<'HTML'
<div class="grid-2 mt-6">
    <div class="card">
        <h3 style="font-weight: 700; margin-bottom: 0.75rem;">Cardiac Dyspnea Clues</h3>
        <ul class="space-y-2">
            <li>Orthopnea, PND, edema, crackles, elevated JVP</li>
            <li>Hypertension or ischemic chest symptoms</li>
            <li>BNP, troponin, ECG, and CXR support the picture</li>
        </ul>
    </div>
    <div class="card">
        <h3 style="font-weight: 700; margin-bottom: 0.75rem;">Management Themes</h3>
        <ul class="space-y-2">
            <li>Oxygen only when needed; avoid unnecessary hyperoxia</li>
            <li>Consider NIV early in the right patient</li>
            <li>Diuresis and afterload reduction when appropriate</li>
        </ul>
    </div>
</div>
HTML,
        'flashcards' => [
            [
                'tone' => 'warning',
                'front_eyebrow' => 'Recall',
                'front_title' => 'Cardiac Dyspnea',
                'front_body' => 'Is cardiac dyspnea only an oxygen problem?',
                'back_eyebrow' => 'Pearl',
                'back_title' => 'Remember',
                'back_body' => 'Cardiac dyspnea is a preload-and-afterload problem as much as it is an oxygen problem.',
            ],
        ],
        'pearl' => 'Cardiac dyspnea is a preload-and-afterload problem as much as it is an oxygen problem.',
    ],
    [
        'nav_title' => 'Obstructive Dyspnea',
        'title_html' => '<i class="fas fa-wind text-orange-100"></i> Asthma And COPD Exacerbations Need Structured Bronchodilator And Ventilatory Strategy',
        'subtitle' => 'Oxygen targets, bronchodilators, steroids, and NIV decisions all matter',
        'heading_html' => '<i class="fas fa-lungs"></i> Severe obstructive dyspnea is dangerous because fatigue and hypercapnia can outrun the wheeze',
        'content_html' => 'Acute asthma and COPD exacerbations share airflow obstruction but not exactly the same oxygen targets or risk profile. GINA continues to emphasize inhaled bronchodilators and systemic corticosteroids early for significant asthma exacerbations. GOLD guidance continues to support controlled oxygen therapy targeting SpO2 88% to 92% in many COPD exacerbations, along with bronchodilators, steroids, and antibiotics when indicated. Noninvasive ventilation becomes especially important in selected COPD patients with hypercapnic respiratory failure.',
        'extra_html' => <<<'HTML'
<div class="grid-3 mt-6">
    <div class="card" style="border-top: 4px solid var(--success);">
        <h3 style="font-weight: 700; margin-bottom: 0.75rem;">Asthma</h3>
        <p style="margin: 0;">Repeated bronchodilators, early steroids, and escalation if silent chest or fatigue appears.</p>
    </div>
    <div class="card" style="border-top: 4px solid var(--warning);">
        <h3 style="font-weight: 700; margin-bottom: 0.75rem;">COPD</h3>
        <p style="margin: 0;">Controlled oxygen, bronchodilators, steroids, and NIV when hypercapnic failure is emerging.</p>
    </div>
    <div class="card" style="border-top: 4px solid var(--danger);">
        <h3 style="font-weight: 700; margin-bottom: 0.75rem;">Red Flags</h3>
        <p style="margin: 0;">Exhaustion, rising CO2, silent chest, altered mental status, or inability to speak are escalation signs.</p>
    </div>
</div>
HTML,
        'micro_check' => [
            'tone' => 'danger',
            'eyebrow' => 'Obstructive check',
            'title' => 'Quick COPD Oxygen Target',
            'prompt' => 'For many COPD exacerbation patients, what oxygen saturation target is commonly recommended?',
            'options' => [
                'A' => '100% at all times',
                'B' => '88% to 92%',
                'C' => '70% to 75%',
                'D' => 'No oxygen is ever used',
            ],
            'answer' => 'B',
            'explanation' => 'GOLD guidance supports controlled oxygen targeting roughly 88% to 92% for many COPD exacerbations to avoid unnecessary hyperoxia.',
            'success_message' => 'Correct. Controlled oxygen is part of good COPD exacerbation care.',
            'failure_message' => 'Think about controlled oxygen rather than maximal saturation in many COPD exacerbations.',
        ],
        'flashcards' => [
            [
                'tone' => 'success',
                'front_eyebrow' => 'Recall',
                'front_title' => 'Obstructive Dyspnea',
                'front_body' => 'What is the clinical pearl for obstructive dyspnea?',
                'back_eyebrow' => 'Pearl',
                'back_title' => 'Remember',
                'back_body' => 'The wheezing patient becomes high risk when ventilation starts failing, not only when oxygen starts falling.',
            ],
        ],
        'pearl' => 'The wheezing patient becomes high risk when ventilation starts failing, not only when oxygen starts falling.',
    ],
    [
        'nav_title' => 'Disposition',
        'title_html' => '<i class="fas fa-door-open text-teal-100"></i> Disposition Depends On Oxygenation, Ventilation, Diagnosis Confidence, And Trajectory',
        'subtitle' => 'Dyspnea patients go home safely only when the physiology and the story are both reassuring',
        'heading_html' => '<i class="fas fa-clipboard-check"></i> A normal oxygen saturation after treatment does not automatically equal a safe discharge',
        'content_html' => 'Admission or escalation is appropriate for persistent hypoxemia, hypercapnia, need for NIV or high oxygen support, unresolved diagnosis, PE concern, acute heart failure, severe asthma or COPD, sepsis, pneumothorax, or a patient who still looks physiologically fragile after initial treatment. Discharge is safest when oxygenation is stable on room air or a baseline home requirement, work of breathing is clearly improved, the diagnosis is believable, treatment is in place, and follow-up is reliable. Reassessment matters more than the first response to nebulizers alone.',
        'extra_html' => <<<'HTML'
<div class="grid-2 mt-6">
    <div class="card" style="border-left: 4px solid var(--success);">
        <h3 style="font-weight: 700; margin-bottom: 0.75rem;">Safer Discharge Pattern</h3>
        <ul class="space-y-2">
            <li>Breathing comfortably with stable oxygenation</li>
            <li>No unresolved high-risk diagnosis</li>
            <li>Treatment plan, inhalers, or medications are in place</li>
            <li>Reliable follow-up and return precautions</li>
        </ul>
    </div>
    <div class="card" style="border-left: 4px solid var(--danger);">
        <h3 style="font-weight: 700; margin-bottom: 0.75rem;">Admit / Escalate</h3>
        <ul class="space-y-2">
            <li>Persistent distress, hypoxemia, or hypercapnia</li>
            <li>NIV need, silent chest, or tiring patient</li>
            <li>Acute heart failure, PE, pneumonia with severity, pneumothorax, or sepsis</li>
            <li>Diagnostic uncertainty in a patient who may decompensate</li>
        </ul>
    </div>
</div>
HTML,
        'flashcards' => [
            [
                'tone' => 'primary',
                'front_eyebrow' => 'Recall',
                'front_title' => 'Disposition',
                'front_body' => 'What is the real discharge test in dyspnea?',
                'back_eyebrow' => 'Pearl',
                'back_title' => 'Remember',
                'back_body' => 'Dyspnea is safest to discharge only after the patient looks and breathes better, not just after the monitor looks better.',
            ],
        ],
        'pearl' => 'Dyspnea is safest to discharge only after the patient looks and breathes better, not just after the monitor looks better.',
    ],
];

$quizData = [
    [
        'q' => 'What is the first priority in a patient with acute dyspnea in the ED?',
        'opts' => [
            'A' => 'Choose the antibiotic immediately',
            'B' => 'Stabilize airway, breathing, oxygenation, and identify immediate killers',
            'C' => 'Order a D-dimer for everyone',
            'D' => 'Discharge if the oxygen saturation is normal once',
        ],
        'ans' => 'B',
        'exp' => 'Acute dyspnea care starts with ABC stabilization and immediate killer recognition before a detailed differential.',
    ],
    [
        'q' => 'Which presentation should keep pulmonary embolism high on the ED differential?',
        'opts' => [
            'A' => 'Sudden dyspnea with pleuritic pain and tachycardia',
            'B' => 'Slowly progressive URI symptoms only',
            'C' => 'Chronic isolated edema without acute change',
            'D' => 'Stable mild wheeze after dust exposure only',
        ],
        'ans' => 'A',
        'exp' => 'Sudden pleuritic dyspnea with tachycardia and PE risk clues fits the PE pathway.',
    ],
    [
        'q' => 'In a structured low- or intermediate-risk PE workup, what test often comes before CT pulmonary angiography?',
        'opts' => [
            'A' => 'D-dimer when the pathway supports it',
            'B' => 'No testing at all',
            'C' => 'Routine bronchoscopy for everyone',
            'D' => 'Head CT',
        ],
        'ans' => 'A',
        'exp' => 'In structured low- or intermediate-risk PE assessment, D-dimer often comes before CTPA. CT pulmonary angiography is reserved for a patient whose risk pathway supports PE imaging.',
    ],
    [
        'q' => 'For many COPD exacerbation patients, what oxygen saturation target is commonly recommended?',
        'opts' => [
            'A' => '100% at all times',
            'B' => '88% to 92%',
            'C' => '70% to 75%',
            'D' => 'No oxygen is ever used',
        ],
        'ans' => 'B',
        'exp' => 'Controlled oxygen targeting roughly 88% to 92% is commonly recommended for many COPD exacerbations.',
    ],
    [
        'q' => 'Which dyspnea patient is least safe for casual discharge?',
        'opts' => [
            'A' => 'Patient with clear diagnosis, room-air stability, and strong follow-up',
            'B' => 'Patient with persistent distress and unresolved diagnosis after initial therapy',
            'C' => 'Patient with mild viral URI symptoms and no respiratory distress',
            'D' => 'Patient who returned to baseline after a low-risk transient event',
        ],
        'ans' => 'B',
        'exp' => 'Persistent distress plus unresolved diagnosis is a strong reason to escalate rather than discharge casually.',
    ],
];

$courseConfig = [
    'title' => 'Emergency Dyspnea Management',
    'subtitle' => 'Acute Triage, Oxygenation, Imaging, High-Risk Causes, and Safe Disposition',
    'author' => 'AAliMD',
    'year' => '2026',
    'theme' => 'theme-dyspnea.css',
    'estimated_minutes' => 23,
    'inline_style' => <<<'CSS'
.dyspnea-interactive {
    margin-top: 1.5rem;
    padding: 1.35rem;
    border: 1px solid rgba(56, 189, 248, 0.16);
    border-radius: 1.4rem;
    background:
        radial-gradient(circle at top left, rgba(132, 204, 22, 0.12), transparent 32%),
        linear-gradient(145deg, rgba(255, 255, 255, 0.94), rgba(248, 250, 252, 0.98));
    box-shadow: 0 18px 38px rgba(15, 23, 42, 0.08);
}

:is(html[data-theme="dark"], html.dark-mode, body.dark-mode, .dark-mode) .dyspnea-interactive {
    border-color: rgba(56, 189, 248, 0.18);
    background:
        radial-gradient(circle at top left, rgba(132, 204, 22, 0.12), transparent 32%),
        linear-gradient(145deg, rgba(15, 23, 42, 0.95), rgba(30, 41, 59, 0.97));
    box-shadow: 0 20px 40px rgba(2, 6, 23, 0.42);
}

.dyspnea-interactive__intro {
    margin-bottom: 1rem;
}

.dyspnea-interactive__eyebrow {
    margin: 0 0 0.4rem;
    font-size: 0.78rem;
    letter-spacing: 0.12em;
    text-transform: uppercase;
    font-weight: 800;
    color: #4d7c0f;
}

.dyspnea-interactive__eyebrow--danger {
    color: #b91c1c;
}

.dyspnea-interactive__eyebrow--info {
    color: #0369a1;
}

:is(html[data-theme="dark"], html.dark-mode, body.dark-mode, .dark-mode) .dyspnea-interactive__eyebrow {
    color: #d9f99d;
}

:is(html[data-theme="dark"], html.dark-mode, body.dark-mode, .dark-mode) .dyspnea-interactive__eyebrow--danger {
    color: #fecaca;
}

:is(html[data-theme="dark"], html.dark-mode, body.dark-mode, .dark-mode) .dyspnea-interactive__eyebrow--info {
    color: #bae6fd;
}

.dyspnea-interactive__title {
    margin: 0 0 0.5rem;
    font-size: 1.16rem;
    font-weight: 800;
    color: var(--text-primary);
}

.dyspnea-interactive__copy {
    margin: 0;
    line-height: 1.75;
    color: var(--text-secondary);
}

.dyspnea-choice-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(180px, 1fr));
    gap: 0.85rem;
    margin-top: 1rem;
}

.dyspnea-choice {
    appearance: none;
    border: 1px solid rgba(132, 204, 22, 0.18);
    border-radius: 1.15rem;
    background: rgba(255, 255, 255, 0.86);
    padding: 1rem;
    text-align: left;
    cursor: pointer;
    transition: transform 0.18s ease, border-color 0.18s ease, box-shadow 0.18s ease, background 0.18s ease;
    box-shadow: 0 12px 24px rgba(56, 189, 248, 0.08);
}

.dyspnea-choice:hover,
.dyspnea-choice:focus-visible {
    transform: translateY(-2px);
    border-color: rgba(56, 189, 248, 0.34);
    box-shadow: 0 18px 30px rgba(56, 189, 248, 0.14);
    outline: none;
}

.dyspnea-choice.is-active {
    border-color: rgba(101, 163, 13, 0.45);
    background: linear-gradient(135deg, rgba(132, 204, 22, 0.14), rgba(56, 189, 248, 0.12));
    box-shadow: 0 18px 34px rgba(56, 189, 248, 0.16);
}

.dyspnea-choice--danger {
    border-color: rgba(239, 68, 68, 0.18);
}

.dyspnea-choice--danger:hover,
.dyspnea-choice--danger:focus-visible {
    border-color: rgba(239, 68, 68, 0.34);
}

.dyspnea-choice--danger.is-active {
    border-color: rgba(185, 28, 28, 0.5);
    background: linear-gradient(135deg, rgba(248, 113, 113, 0.16), rgba(251, 191, 36, 0.12));
}

.dyspnea-choice--info {
    border-color: rgba(14, 165, 233, 0.2);
}

.dyspnea-choice--info:hover,
.dyspnea-choice--info:focus-visible {
    border-color: rgba(14, 165, 233, 0.34);
}

.dyspnea-choice--info.is-active {
    border-color: rgba(3, 105, 161, 0.46);
    background: linear-gradient(135deg, rgba(125, 211, 252, 0.14), rgba(132, 204, 22, 0.1));
}

:is(html[data-theme="dark"], html.dark-mode, body.dark-mode, .dark-mode) .dyspnea-choice {
    background: rgba(15, 23, 42, 0.78);
    border-color: rgba(56, 189, 248, 0.16);
    box-shadow: 0 16px 28px rgba(2, 6, 23, 0.38);
}

:is(html[data-theme="dark"], html.dark-mode, body.dark-mode, .dark-mode) .dyspnea-choice.is-active {
    background: linear-gradient(135deg, rgba(132, 204, 22, 0.16), rgba(14, 165, 233, 0.18));
}

:is(html[data-theme="dark"], html.dark-mode, body.dark-mode, .dark-mode) .dyspnea-choice--danger.is-active {
    background: linear-gradient(135deg, rgba(239, 68, 68, 0.18), rgba(245, 158, 11, 0.16));
}

.dyspnea-choice__label {
    display: block;
    margin-bottom: 0.22rem;
    font-weight: 800;
    color: var(--text-primary);
}

.dyspnea-choice__sub {
    display: block;
    color: var(--text-secondary);
    font-size: 0.92rem;
    line-height: 1.45;
}

.dyspnea-panel {
    margin-top: 1rem;
    padding: 1.1rem 1.15rem;
    border-radius: 1.2rem;
    border: 1px solid rgba(56, 189, 248, 0.18);
    background: rgba(248, 250, 252, 0.92);
}

.dyspnea-panel--danger {
    border-color: rgba(239, 68, 68, 0.2);
}

.dyspnea-panel--info {
    border-color: rgba(14, 165, 233, 0.22);
}

:is(html[data-theme="dark"], html.dark-mode, body.dark-mode, .dark-mode) .dyspnea-panel {
    background: rgba(15, 23, 42, 0.9);
}

.dyspnea-panel__headline {
    display: flex;
    flex-wrap: wrap;
    align-items: center;
    gap: 0.7rem;
    margin-bottom: 0.9rem;
}

.dyspnea-panel__title {
    margin: 0;
    font-size: 1.08rem;
    font-weight: 800;
    color: var(--text-primary);
}

.dyspnea-panel__pill {
    display: inline-flex;
    align-items: center;
    padding: 0.33rem 0.65rem;
    border-radius: 999px;
    font-size: 0.78rem;
    font-weight: 700;
    background: rgba(132, 204, 22, 0.16);
    color: #4d7c0f;
}

.dyspnea-panel--danger .dyspnea-panel__pill {
    background: rgba(248, 113, 113, 0.16);
    color: #b91c1c;
}

.dyspnea-panel--info .dyspnea-panel__pill {
    background: rgba(125, 211, 252, 0.18);
    color: #0369a1;
}

:is(html[data-theme="dark"], html.dark-mode, body.dark-mode, .dark-mode) .dyspnea-panel__pill {
    color: #d9f99d;
}

:is(html[data-theme="dark"], html.dark-mode, body.dark-mode, .dark-mode) .dyspnea-panel--danger .dyspnea-panel__pill {
    color: #fecaca;
}

:is(html[data-theme="dark"], html.dark-mode, body.dark-mode, .dark-mode) .dyspnea-panel--info .dyspnea-panel__pill {
    color: #bae6fd;
}

.dyspnea-panel__copy {
    margin: 0 0 0.9rem;
    color: var(--text-secondary);
    line-height: 1.75;
}

.dyspnea-panel__grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(180px, 1fr));
    gap: 0.9rem;
}

.dyspnea-panel__card {
    padding: 0.9rem;
    border-radius: 1rem;
    background: rgba(255, 255, 255, 0.74);
    border: 1px solid rgba(148, 163, 184, 0.18);
}

:is(html[data-theme="dark"], html.dark-mode, body.dark-mode, .dark-mode) .dyspnea-panel__card {
    background: rgba(30, 41, 59, 0.82);
    border-color: rgba(148, 163, 184, 0.14);
}

.dyspnea-panel__card h4 {
    margin: 0 0 0.45rem;
    font-size: 0.85rem;
    letter-spacing: 0.08em;
    text-transform: uppercase;
    font-weight: 800;
    color: var(--text-secondary);
}

.dyspnea-panel__card p,
.dyspnea-panel__card ul {
    margin: 0;
    color: var(--text-primary);
    line-height: 1.65;
}

.dyspnea-panel__card ul {
    padding-left: 1.1rem;
}

@media (max-width: 720px) {
    .dyspnea-choice-grid,
    .dyspnea-panel__grid {
        grid-template-columns: 1fr;
    }
}
CSS,
    'hero' => [
        'icon' => 'fas fa-lungs',
        'section_icon' => 'fas fa-notes-medical',
        'headline' => 'A practical ED framework for one of the most common and most dangerous presenting symptoms in emergency medicine',
        'body_html' => 'This course focuses on emergency dyspnea management: first-5-minute triage, physiologic pattern recognition, targeted history and exam, high-yield tests, chest imaging and POCUS, cardiac and obstructive pathways, PE logic, and the disposition choices that prevent a briefly improved patient from becoming a missed respiratory failure.',
        'stats' => [
            ['icon' => 'fas fa-book-open', 'title' => count($dyspneaSlides) . ' Learning Slides', 'text' => 'From airway triage to discharge safety'],
            ['icon' => 'fas fa-triangle-exclamation', 'title' => 'Immediate Killers', 'text' => 'PE, edema, tension pneumothorax, airway obstruction, and severe asthma'],
            ['icon' => 'fas fa-clipboard-check', 'title' => count($quizData) . ' Quiz Questions', 'text' => 'Rapid retention check before completion'],
        ],
        'callout_icon' => 'fas fa-heart-pulse',
        'callout_title' => 'Core ED Theme',
        'callout_tone' => 'danger',
        'callout_body_html' => 'In dyspnea, the safest early questions are simple: is the patient failing, what organ system is driving the physiology, and which immediate killer needs to be excluded or treated first?',
    ],
    'objectives' => [
        [
            'title' => 'Knowledge Goals',
            'icon' => 'fas fa-lightbulb',
            'tone' => 'warning',
            'items' => [
                'Recognize the major physiologic dyspnea patterns that should change early ED management',
                'Understand how oxygen, POCUS, chest imaging, and structured PE assessment fit into acute dyspnea care',
                'Keep the immediate killers visible even when the presentation looks like a familiar COPD or asthma visit',
            ],
        ],
        [
            'title' => 'Clinical Skills',
            'icon' => 'fas fa-hand-holding-medical',
            'tone' => 'success',
            'items' => [
                'Perform a focused dyspnea history and exam built around impending respiratory failure and organ-system patterning',
                'Choose initial tests and imaging more intentionally instead of reflexively',
                'Build safer admission and discharge decisions based on physiology, trajectory, and diagnosis confidence',
            ],
        ],
    ],
    'slides' => $dyspneaSlides,
    'summary' => [
        'core_points' => [
            'Acute dyspnea care starts with ABC stabilization and immediate killer recognition',
            'Pattern recognition helps separate obstructive, cardiac, embolic, infectious, and metabolic dyspnea pathways quickly',
            'CXR, POCUS, blood gas, and structured PE assessment are powerful when matched to the right branch',
            'Disposition depends on physiology and trajectory, not just a temporary improvement after treatment',
        ],
        'pearl_points' => [
            'Severe dyspnea can be dangerous even before the oxygen saturation looks dramatic',
            'Heart failure can wheeze and COPD can retain CO2 long before the room gets quiet',
            'PERC belongs only in truly very-low-risk patients',
            'Controlled oxygen matters in many COPD exacerbations',
        ],
        'callout_html' => 'Use the quiz to lock in ABC-first dyspnea care, PE pattern recognition, targeted imaging, COPD oxygen targets, and safe disposition thresholds.',
    ],
    'quiz' => $quizData,
    'references' => [
        [
            'title' => 'Core Dyspnea Guidance',
            'icon' => 'fas fa-lungs',
            'tone' => 'primary',
            'items' => [
                [
                    'text' => 'GINA 2025 Global Strategy for Asthma Management and Prevention',
                    'url' => 'https://ginasthma.org/2025-gina-strategy-report/',
                ],
                [
                    'text' => 'GOLD 2026 Report and Pocket Guide',
                    'url' => 'https://goldcopd.org/2026-gold-report-and-pocket-guide/',
                ],
                [
                    'text' => '2022 ACC/AHA/HFSA Guideline for the Management of Heart Failure',
                    'url' => 'https://hfsa.org/hfguidelines2022',
                ],
            ],
        ],
        [
            'title' => 'Risk-Stratification And Acute PE Guidance',
            'icon' => 'fas fa-triangle-exclamation',
            'tone' => 'warning',
            'items' => [
                [
                    'text' => '2019 ESC Guidelines for Acute Pulmonary Embolism',
                    'url' => 'https://www.acc.org/latest-in-cardiology/ten-points-to-remember/2019/09/04/13/39/2019-esc-guidelines-for-acute-pulmonary-embolism',
                ],
                [
                    'text' => 'Point-of-Care Ultrasound in Dyspnea: 2024 Clinical Review',
                    'url' => 'https://pubmed.ncbi.nlm.nih.gov/38362007/',
                ],
            ],
        ],
    ],
    'completion_cards' => [
        [
            'icon' => 'fas fa-book-medical',
            'title' => 'Knowledge Acquired',
            'text' => 'You reinforced the high-risk physiologic dyspnea patterns that change emergency treatment fast.',
        ],
        [
            'icon' => 'fas fa-user-md',
            'title' => 'Clinical Skills',
            'text' => 'You improved your ability to connect airway status, oxygenation, imaging, and PE/HF/COPD logic in the first hour of care.',
        ],
        [
            'icon' => 'fas fa-award',
            'title' => 'Operational Readiness',
            'text' => 'You now have a stronger quick-reference framework for avoiding missed respiratory failure and high-risk dyspnea diagnoses.',
        ],
    ],
    'completion_message' => 'You have successfully completed the Emergency Dyspnea Management course.',
    'inline_script' => <<<'JS'
document.addEventListener('DOMContentLoaded', function () {
    const abcdeDetails = {
        airway: {
            pill: 'A',
            title: 'Airway asks whether the patient can still move air past the upper airway safely.',
            copy: 'Stridor, muffled voice, inability to phonate, angioedema, foreign-body concern, or impending exhaustion should move you toward immediate airway planning rather than a slow diagnostic workup.',
            first: 'Look for obstruction, listen for stridor, and decide whether the patient needs immediate airway backup.',
            doNotMiss: 'A patient who can barely speak or is losing airway control may deteriorate before imaging or labs matter.',
            nextMove: 'Prepare airway rescue early if the upper-airway story is unstable.'
        },
        breathing: {
            pill: 'B',
            title: 'Breathing asks how hard the patient is working and whether ventilation is failing.',
            copy: 'Respiratory rate, accessory muscle use, silent chest, asymmetric movement, and inability to speak in sentences often tell you more than the oxygen saturation alone.',
            first: 'Assess work of breathing, chest movement, air entry, wheeze, crackles, and silent chest risk.',
            doNotMiss: 'The tiring asthma or COPD patient can be more dangerous than the loudly wheezing one.',
            nextMove: 'Choose oxygen, bronchodilators, NIV, decompression, or intubation planning based on the physiology in front of you.'
        },
        circulation: {
            pill: 'C',
            title: 'Circulation keeps shock, pulmonary edema, and embolic collapse visible.',
            copy: 'Tachycardia, hypotension, JVP elevation, edema, cool extremities, or syncope clues can shift the case away from a simple obstructive pathway and toward cardiac or embolic failure.',
            first: 'Check perfusion, blood pressure, pulse quality, edema, JVP, and shock clues.',
            doNotMiss: 'Massive PE and acute heart failure may present as primary dyspnea before the diagnosis feels obvious.',
            nextMove: 'Support the circulation while you decide whether the branch is cardiac, embolic, septic, or mixed.'
        },
        disability: {
            pill: 'D',
            title: 'Disability asks whether the brain is beginning to fail from hypoxia, hypercapnia, or exhaustion.',
            copy: 'Confusion, agitation, somnolence, rising CO2, or loss of airway protection are escalation signals, not minor symptoms.',
            first: 'Look at mental status, cooperation, and whether the patient is tiring or protecting the airway poorly.',
            doNotMiss: 'Hypercapnic respiratory failure can declare itself through behavior and mentation before catastrophic collapse.',
            nextMove: 'Escalate respiratory support early if disability is emerging.'
        },
        exposure: {
            pill: 'E',
            title: 'Exposure keeps the hidden diagnosis from staying hidden.',
            copy: 'Rash, urticaria, leg swelling, trauma, fever, chest wall injury, cyanosis, or toxic clues can completely change the dyspnea pathway.',
            first: 'Expose enough to look for anaphylaxis, DVT clues, trauma, infection, or skin findings that move the diagnosis.',
            doNotMiss: 'A quick look at the whole patient often catches the diagnosis that the chest exam alone misses.',
            nextMove: 'Use the exposure findings to refine the branch and avoid anchoring too early.'
        }
    };

    const escalationDetails = {
        oxygen: {
            pill: 'Immediate support',
            title: 'Supplemental oxygen treats hypoxemia and buys time, but it is not the whole plan.',
            copy: 'Give oxygen when the patient is hypoxemic or obviously struggling, but do not mistake temporary saturation improvement for definitive management.',
            first: 'Correct hypoxemia and reassess the work of breathing immediately.',
            doNotMiss: 'Severe dyspnea can still be dangerous even before the pulse oximeter looks dramatic.',
            nextMove: 'Keep searching for the cause while supporting oxygenation.'
        },
        niv: {
            pill: 'Escalation support',
            title: 'NIV is strongest in the right physiology: pulmonary edema and selected hypercapnic failure.',
            copy: 'Noninvasive ventilation can rapidly improve work of breathing and gas exchange in acute cardiogenic pulmonary edema and selected COPD exacerbations with hypercapnic failure.',
            first: 'Think NIV early when the patient is cooperative, tiring, and fits a pulmonary edema or COPD hypercapnia pattern.',
            doNotMiss: 'NIV is not a rescue for every dyspneic patient and can delay definitive airway control when the patient is crashing.',
            nextMove: 'Use NIV deliberately and keep reassessing whether the patient is improving or failing through it.'
        },
        decompression: {
            pill: 'Immediate procedure',
            title: 'Tension pneumothorax is a treatment diagnosis when the pattern is clear.',
            copy: 'Unilateral absent breath sounds, hemodynamic compromise, severe pleuritic distress, and rapid deterioration should trigger decompression rather than a wait-for-imaging reflex.',
            first: 'Recognize the pattern and decompress when the patient is unstable and the diagnosis is likely.',
            doNotMiss: 'Waiting for confirmatory imaging can be the dangerous move in tension physiology.',
            nextMove: 'Perform decompression and continue full resuscitation and definitive chest drainage planning.'
        },
        intubation: {
            pill: 'Failure pathway',
            title: 'Intubation prep starts before the patient arrests from respiratory exhaustion.',
            copy: 'Impending respiratory failure is suggested by exhaustion, altered mental status, inability to protect the airway, silent chest, or worsening ventilation despite support.',
            first: 'Call for help early and prepare a controlled airway strategy before the patient loses it completely.',
            doNotMiss: 'The fatigued dyspneic patient can collapse after looking “stable enough” for only a few minutes.',
            nextMove: 'Move from rescue support to definitive airway planning when the trajectory is failing.'
        }
    };

    const sorterDetails = {
        obstructive: {
            pill: 'Obstructive branch',
            title: 'Wheeze and prolonged expiration point toward asthma or COPD, but still demand severity grading.',
            copy: 'The key risk is not just bronchospasm. It is whether ventilation is failing, the patient is tiring, and CO2 is rising.',
            first: 'Use bronchodilators, steroids, oxygen strategy, and consider NIV for the right COPD patient.',
            doNotMiss: 'A silent chest is worse than a loud wheeze, and heart failure can wheeze too.',
            nextMove: 'Assess severity and escalation need, not just the label.'
        },
        cardiac: {
            pill: 'Cardiac branch',
            title: 'Orthopnea, edema, crackles, and hypertension should push the cardiac pathway forward.',
            copy: 'Acute heart failure dyspnea improves when pressure and congestion are treated, not when the patient is simply placed on more oxygen.',
            first: 'Think ECG, troponin, BNP, CXR, POCUS, diuresis, vasodilators, and NIV when appropriate.',
            doNotMiss: 'Cardiac dyspnea may present with wheeze and can be mistaken for pure obstructive disease.',
            nextMove: 'Unload the patient and search for the precipitant such as ACS, arrhythmia, or valvular disease.'
        },
        embolic: {
            pill: 'Embolic / pleural branch',
            title: 'Sudden pleuritic dyspnea keeps PE and pneumothorax high on the list.',
            copy: 'This branch is driven by timing, pleuritic pain, tachycardia, syncope, unilateral breath findings, and risk context rather than by wheeze alone.',
            first: 'Use structured PE risk assessment, D-dimer when appropriate, CTPA when supported, and immediate decompression when tension pneumothorax is likely.',
            doNotMiss: 'A normal early saturation does not safely exclude serious embolic or pleural disease.',
            nextMove: 'Move fast when the history is sudden and the physiology fits an embolic or pleural emergency.'
        },
        infectious: {
            pill: 'Infectious branch',
            title: 'Pneumonia and sepsis dyspnea need source recognition, not just oxygen.',
            copy: 'Fever, sputum, focal findings, infiltrates, and systemic illness can all drive the infectious branch, but the real danger is the patient whose infection is also tipping into sepsis or ARDS.',
            first: 'Get imaging, cultures when appropriate, and start treatment when the infection story is real.',
            doNotMiss: 'Elderly or immunocompromised patients may present with subtle exam findings despite significant disease.',
            nextMove: 'Treat the source and decide whether the physiology needs admission, escalation, or ICU-level support.'
        },
        metabolic: {
            pill: 'Metabolic / mimic branch',
            title: 'Some dyspnea is really acidosis, anemia, panic, toxic exposure, or systemic stress.',
            copy: 'Kussmaul breathing, severe anemia, salicylates, sepsis, and panic can all present as shortness of breath without a primary lung problem.',
            first: 'Match the breathing pattern to the metabolic story and do not anchor on the chest exam alone.',
            doNotMiss: 'A relatively quiet chest does not mean the patient is safe if the metabolic physiology is worsening.',
            nextMove: 'Use blood gas, lactate, CBC, chemistry, and the broader systemic history to move this branch correctly.'
        }
    };

    function renderDyspneaPanel(panel, detail) {
        if (!panel || !detail) {
            return;
        }

        panel.innerHTML = `
            <div class="dyspnea-panel__headline">
                <span class="dyspnea-panel__pill">${detail.pill}</span>
                <h4 class="dyspnea-panel__title">${detail.title}</h4>
            </div>
            <p class="dyspnea-panel__copy">${detail.copy}</p>
            <div class="dyspnea-panel__grid">
                <div class="dyspnea-panel__card">
                    <h4>High-yield first move</h4>
                    <p>${detail.first}</p>
                </div>
                <div class="dyspnea-panel__card">
                    <h4>Do not miss</h4>
                    <p>${detail.doNotMiss}</p>
                </div>
                <div class="dyspnea-panel__card">
                    <h4>ED next step</h4>
                    <p>${detail.nextMove}</p>
                </div>
            </div>
        `;
    }

    function bindDyspneaInteractive(rootSelector, buttonSelector, panelSelector, map, keyAttribute, defaultKey) {
        document.querySelectorAll(rootSelector).forEach(function (root) {
            const panel = root.querySelector(panelSelector);
            const buttons = Array.from(root.querySelectorAll(buttonSelector));

            function activate(key) {
                buttons.forEach(function (button) {
                    const isActive = button.getAttribute(keyAttribute) === key;
                    button.classList.toggle('is-active', isActive);
                    button.setAttribute('aria-selected', isActive ? 'true' : 'false');
                });
                renderDyspneaPanel(panel, map[key]);
            }

            buttons.forEach(function (button) {
                button.addEventListener('click', function () {
                    activate(button.getAttribute(keyAttribute));
                });
            });

            activate(defaultKey);
        });
    }

    bindDyspneaInteractive('[data-dyspnea-abcde-root]', '[data-dyspnea-abcde]', '[data-dyspnea-abcde-panel]', abcdeDetails, 'data-dyspnea-abcde', 'airway');
    bindDyspneaInteractive('[data-dyspnea-escalation-root]', '[data-dyspnea-escalation]', '[data-dyspnea-escalation-panel]', escalationDetails, 'data-dyspnea-escalation', 'oxygen');
    bindDyspneaInteractive('[data-dyspnea-sorter-root]', '[data-dyspnea-sorter]', '[data-dyspnea-sorter-panel]', sorterDetails, 'data-dyspnea-sorter', 'obstructive');
});
JS,
];

require_once __DIR__ . '/../../includes/course_shell_renderer.php';
