<?php
/** @note PHP 8.4+ runtime target (EduBasic modernization) */
$hemoptysisSlides = [
    [
        'nav_title' => 'Why It Matters',
        'title_html' => '<i class="fas fa-lungs text-red-100"></i> Why Hemoptysis Is Dangerous',
        'subtitle' => 'The airway is often the first thing at risk, not the hemoglobin',
        'heading_html' => '<i class="fas fa-triangle-exclamation"></i> Think airway, side, and source from the first minute',
        'content_html' => 'Hemoptysis ranges from blood-streaked sputum to life-threatening airway flooding. The most unstable patients do not usually die from exsanguination. They die from asphyxiation and respiratory failure. That is why the emergency approach starts with airway protection, bleeding-side localization, and early procedural help rather than a slow diagnostic workup.',
        'extra_html' => <<<'HTML'
<div class="grid-3 mt-6">
    <div class="icon-card">
        <i class="fas fa-wind"></i>
        <h3>Airway First</h3>
        <p>Blood in the tracheobronchial tree can kill through obstruction and hypoxia long before shock appears.</p>
    </div>
    <div class="icon-card">
        <i class="fas fa-map-marker-alt"></i>
        <h3>Find The Side</h3>
        <p>Lateralizing the bleeding lung changes positioning, bronchoscopy strategy, and embolization planning.</p>
    </div>
    <div class="icon-card">
        <i class="fas fa-people-arrows"></i>
        <h3>Call Early</h3>
        <p>Pulmonology, interventional radiology, anesthesia, and thoracic surgery matter early in major bleeding.</p>
    </div>
</div>
HTML,
        'flashcards' => [
            [
                'tone' => 'primary',
                'front_eyebrow' => 'Recall',
                'front_title' => 'Why It Matters',
                'front_body' => 'Why is hemoptysis never a casual complaint?',
                'back_eyebrow' => 'Pearl',
                'back_title' => 'Remember',
                'back_body' => 'The unstable hemoptysis patient is primarily an airway emergency with a vascular cause, not a “coughing blood” complaint.',
            ],
        ],
        'pearl' => 'The unstable hemoptysis patient is primarily an airway emergency with a vascular cause, not a “coughing blood” complaint.',
    ],
    [
        'nav_title' => 'True Source',
        'title_html' => '<i class="fas fa-not-equal text-amber-100"></i> Hemoptysis, Pseudohemoptysis, Or Hematemesis?',
        'subtitle' => 'Make sure the blood is really coming from the lower respiratory tract',
        'heading_html' => '<i class="fas fa-filter-circle-xmark"></i> The wrong source sends you down the wrong pathway',
        'content_html' => 'Not every patient coughing up blood has true hemoptysis. Upper airway bleeding and hematemesis can both mimic pulmonary blood loss. The history should focus on cough versus vomiting, taste, associated GI symptoms, epistaxis, oral bleeding, and whether frothy sputum or food particles are present.',
        'extra_html' => <<<'HTML'
<div class="hpx-interactive-block mt-6" data-hpx-source-root>
    <div class="hpx-choice-grid">
        <button type="button" class="hpx-choice is-active" data-hpx-source="pulmonary">
            <span class="hpx-choice-icon"><i class="fas fa-lungs"></i></span>
            <span class="hpx-choice-body">
                <strong>True Hemoptysis</strong>
                <span>Cough, frothy sputum, respiratory symptoms.</span>
            </span>
        </button>
        <button type="button" class="hpx-choice" data-hpx-source="upper">
            <span class="hpx-choice-icon"><i class="fas fa-head-side-cough"></i></span>
            <span class="hpx-choice-body">
                <strong>Upper Airway</strong>
                <span>Epistaxis or oral bleeding masquerade.</span>
            </span>
        </button>
        <button type="button" class="hpx-choice" data-hpx-source="gi">
            <span class="hpx-choice-icon"><i class="fas fa-stomach"></i></span>
            <span class="hpx-choice-body">
                <strong>GI Source</strong>
                <span>Retching, melena, coffee-ground clues.</span>
            </span>
        </button>
        <button type="button" class="hpx-choice" data-hpx-source="unclear">
            <span class="hpx-choice-icon"><i class="fas fa-circle-question"></i></span>
            <span class="hpx-choice-body">
                <strong>Still Unclear</strong>
                <span>Work source before locking into the pathway.</span>
            </span>
        </button>
    </div>
    <div class="hpx-detail-panel">
        <div data-hpx-source-detail="pulmonary">
            <h4>What supports true hemoptysis</h4>
            <p>True hemoptysis usually behaves like a pulmonary syndrome: cough leads, the blood is frothy or sputum-mixed, and the patient often has dyspnea, fever, pleuritic pain, or known lung disease.</p>
            <ul>
                <li>Keep airway, side, and source in your first-minute mental model.</li>
                <li>Move toward chest imaging rather than GI workup when the history fits.</li>
                <li>Do not let small volume falsely reassure you if the patient is desaturating.</li>
            </ul>
        </div>
        <div data-hpx-source-detail="upper" hidden>
            <h4>When the source is upper airway</h4>
            <p>Posterior epistaxis, oral bleeding, or upper airway lesions can mimic hemoptysis and send the patient down the wrong pathway if the nose and mouth are not checked.</p>
            <ul>
                <li>No lower-respiratory history plus visible upper-airway blood should slow the pulmonary reflex.</li>
                <li>Stabilize and localize before ordering a hemoptysis workup.</li>
                <li>Do not anchor on the word “coughed” if the source is clearly above the glottis.</li>
            </ul>
        </div>
        <div data-hpx-source-detail="gi" hidden>
            <h4>When it sounds more GI</h4>
            <p>Nausea, retching, melena, coffee-ground material, or food particles suggest the patient may be vomiting blood rather than coughing it.</p>
            <ul>
                <li>GI symptoms and no pulmonary story should change the lane quickly.</li>
                <li>Airway risk still matters if the patient is actively bleeding.</li>
                <li>Make the source diagnosis explicit before the rest of the workup snowballs.</li>
            </ul>
        </div>
        <div data-hpx-source-detail="unclear" hidden>
            <h4>When you still cannot prove the source</h4>
            <p>An uncertain source is not a failure. It is a sign to slow down and clarify the path rather than committing to the wrong specialty algorithm.</p>
            <ul>
                <li>Look for pooled blood, epistaxis, oral bleeding, or GI clues.</li>
                <li>Use history and exam to reframe the complaint before advanced imaging.</li>
                <li>Anchor on physiology and airway risk while the source is still being sorted.</li>
            </ul>
        </div>
    </div>
</div>
<div class="grid-2 mt-6">
    <div class="card">
        <h3 style="font-weight: 700; margin-bottom: 0.75rem;">More Suggestive Of Hemoptysis</h3>
        <ul class="space-y-2">
            <li>Cough preceding blood</li>
            <li>Frothy bright red sputum</li>
            <li>Pulmonary symptoms such as dyspnea, fever, pleuritic pain, or chronic lung disease</li>
        </ul>
    </div>
    <div class="card">
        <h3 style="font-weight: 700; margin-bottom: 0.75rem;">More Suggestive Of Another Source</h3>
        <ul class="space-y-2">
            <li>Nausea, retching, melena, or coffee-ground material</li>
            <li>Epistaxis or oral cavity bleeding</li>
            <li>No cough and no respiratory symptoms</li>
        </ul>
    </div>
</div>
HTML,
        'pearl' => 'Before building a pulmonary differential, prove the blood is actually pulmonary.',
    ],
    [
        'nav_title' => 'Severity and Vascular Source',
        'title_html' => '<i class="fas fa-sitemap text-cyan-100"></i> Severity And Vascular Source',
        'subtitle' => 'Clinical instability matters more than memorizing a volume cutoff',
        'heading_html' => '<i class="fas fa-heart-pulse"></i> Bronchial arteries cause most major bleeding',
        'content_html' => 'Massive or life-threatening hemoptysis is best defined by airway compromise, respiratory distress, hypoxemia, or hemodynamic instability rather than by a single mL threshold. In major hemoptysis, about 90% of the culprit bleeding comes from the bronchial circulation, which is why bronchial artery embolization is such a central definitive therapy.',
        'extra_html' => <<<'HTML'
<div class="hpx-interactive-block mt-6" data-hpx-severity-root>
    <div class="hpx-choice-grid">
        <button type="button" class="hpx-choice is-active" data-hpx-severity="airway">
            <span class="hpx-choice-icon"><i class="fas fa-wind"></i></span>
            <span class="hpx-choice-body">
                <strong>Airway Threat</strong>
                <span>Clinical effect defines severity.</span>
            </span>
        </button>
        <button type="button" class="hpx-choice" data-hpx-severity="bronchial">
            <span class="hpx-choice-icon"><i class="fas fa-road-barrier"></i></span>
            <span class="hpx-choice-body">
                <strong>Bronchial Source</strong>
                <span>Most major bleeding lives here.</span>
            </span>
        </button>
        <button type="button" class="hpx-choice" data-hpx-severity="pulmonary">
            <span class="hpx-choice-icon"><i class="fas fa-heart-pulse"></i></span>
            <span class="hpx-choice-body">
                <strong>Pulmonary Vascular</strong>
                <span>Less common, still high-stakes.</span>
            </span>
        </button>
        <button type="button" class="hpx-choice" data-hpx-severity="team">
            <span class="hpx-choice-icon"><i class="fas fa-people-group"></i></span>
            <span class="hpx-choice-body">
                <strong>Call The Team</strong>
                <span>IR, pulmonary, anesthesia, surgery.</span>
            </span>
        </button>
    </div>
    <div class="hpx-detail-panel">
        <div data-hpx-severity-detail="airway">
            <h4>Clinical effect beats a rigid volume cutoff</h4>
            <p>Any amount of bleeding that floods the airway, causes hypoxemia, creates respiratory distress, or destabilizes the patient is life-threatening enough to change the room immediately.</p>
            <ul>
                <li>Think asphyxiation risk before hemoglobin loss.</li>
                <li>Document oxygenation, work of breathing, and secretion clearance.</li>
                <li>The unstable patient needs airway and procedural planning early.</li>
            </ul>
        </div>
        <div data-hpx-severity-detail="bronchial" hidden>
            <h4>Why bronchial arteries matter</h4>
            <p>The bronchial circulation is the main culprit in major hemoptysis, which is why bronchial artery embolization is so central in definitive care.</p>
            <ul>
                <li>CT or CTA helps define the arterial map.</li>
                <li>Think bronchial-source logic especially in recurrent or escalating bleeding.</li>
                <li>IR planning starts early, not after the room becomes chaotic.</li>
            </ul>
        </div>
        <div data-hpx-severity-detail="pulmonary" hidden>
            <h4>When pulmonary vascular causes rise</h4>
            <p>Pulmonary embolism, AVMs, pulmonary artery lesions, and special vascular pathology should stay visible when the story or imaging points that way.</p>
            <ul>
                <li>Do not force every case into a bronchiectasis or malignancy frame.</li>
                <li>CTA pathways may need to match PE or vascular suspicion.</li>
                <li>The source category changes intervention planning.</li>
            </ul>
        </div>
        <div data-hpx-severity-detail="team" hidden>
            <h4>Major hemoptysis is a team sport</h4>
            <p>The dangerous patient needs parallel thinking: airway protection, bleeding-side localization, imaging, bronchoscopy, and embolization planning can all be happening at once.</p>
            <ul>
                <li>Call pulmonary, IR, anesthesia, and surgery earlier than feels comfortable.</li>
                <li>Assign roles so one person protects the nonbleeding lung strategy.</li>
                <li>Do not wait for “one more episode” before escalating.</li>
            </ul>
        </div>
    </div>
</div>
<div class="grid-3 mt-6">
    <div class="card" style="border-top: 4px solid var(--danger);">
        <h3 style="font-weight: 700; margin-bottom: 0.75rem;">Life-Threatening Pattern</h3>
        <p style="margin: 0;">Any amount causing significant airway compromise, respiratory distress, hypoxia, or instability.</p>
    </div>
    <div class="card" style="border-top: 4px solid var(--warning);">
        <h3 style="font-weight: 700; margin-bottom: 0.75rem;">Bronchial Source</h3>
        <p style="margin: 0;">The bronchial circulation is responsible for the large majority of major hemoptysis cases.</p>
    </div>
    <div class="card" style="border-top: 4px solid var(--info);">
        <h3 style="font-weight: 700; margin-bottom: 0.75rem;">Pulmonary Source</h3>
        <p style="margin: 0;">Less common, but think PE, pulmonary artery lesions, AVMs, and special vascular pathology.</p>
    </div>
</div>
HTML,
        'flashcards' => [
            [
                'tone' => 'danger',
                'front_eyebrow' => 'Massive hemoptysis',
                'front_title' => 'What actually defines it best?',
                'front_body' => 'Volume or clinical effect?',
                'back_eyebrow' => 'Answer',
                'back_title' => 'Clinical effect',
                'back_body' => 'Airway compromise, respiratory distress, hypoxemia, or instability matter more than any single volume cutoff.',
            ],
        ],
        'pearl' => 'When bleeding threatens the airway, it is massive enough to change the room, whatever the measured volume.',
    ],
    [
        'nav_title' => 'Causes',
        'title_html' => '<i class="fas fa-book-medical text-blue-100"></i> Common Causes And High-Risk Clues',
        'subtitle' => 'Infection, cancer, bronchiectasis, PE, TB, and inflammatory disease lead the differential',
        'heading_html' => '<i class="fas fa-list-ul"></i> Causes become clearer when you combine host, symptoms, and imaging clues',
        'content_html' => 'The highest-yield causes of hemoptysis vary with geography and patient population, but infection, malignancy, bronchiectasis, pulmonary embolism, tuberculosis, and inflammatory/autoimmune disease remain central. Smoking history, weight loss, fever, cavitary disease, anticoagulation, PE symptoms, and recurrent episodes all reshape the workup.',
        'extra_html' => <<<'HTML'
<div class="hpx-interactive-block mt-6" data-hpx-path-root>
    <div class="hpx-choice-grid">
        <button type="button" class="hpx-choice is-active" data-hpx-path="bae">
            <span class="hpx-choice-icon"><i class="fas fa-band-aid"></i></span>
            <span class="hpx-choice-body">
                <strong>BAE</strong>
                <span>Main definitive pathway in many major bleeds.</span>
            </span>
        </button>
        <button type="button" class="hpx-choice" data-hpx-path="bronch">
            <span class="hpx-choice-icon"><i class="fas fa-tube-ventilator"></i></span>
            <span class="hpx-choice-body">
                <strong>Bronchoscopy</strong>
                <span>Localization, clearance, temporary control.</span>
            </span>
        </button>
        <button type="button" class="hpx-choice" data-hpx-path="surgery">
            <span class="hpx-choice-icon"><i class="fas fa-user-doctor"></i></span>
            <span class="hpx-choice-body">
                <strong>Surgery</strong>
                <span>Rescue or focal-lesion pathway.</span>
            </span>
        </button>
        <button type="button" class="hpx-choice" data-hpx-path="adjunct">
            <span class="hpx-choice-icon"><i class="fas fa-kit-medical"></i></span>
            <span class="hpx-choice-body">
                <strong>Adjuncts</strong>
                <span>Helpful, but not replacements for control.</span>
            </span>
        </button>
    </div>
    <div class="hpx-detail-panel">
        <div data-hpx-path-detail="bae">
            <h4>Why BAE is the modern mainstay</h4>
            <p>Once the pathologic arterial supply is identified, bronchial artery embolization directly targets the most common bleeding pathway in life-threatening or recurrent hemoptysis.</p>
            <ul>
                <li>Think of CT/CTA and BAE planning as one linked pathway.</li>
                <li>Escalate before the patient burns through the safe window.</li>
                <li>BAE is often definitive when the anatomy cooperates.</li>
            </ul>
        </div>
        <div data-hpx-path-detail="bronch" hidden>
            <h4>What bronchoscopy is for</h4>
            <p>Bronchoscopy helps localize the side, clear clot, suction blood, and support temporary hemostatic maneuvers or lung isolation when the airway is threatened.</p>
            <ul>
                <li>It may come before CT when the airway cannot wait.</li>
                <li>It is often complementary to embolization, not a replacement for it.</li>
                <li>Success depends on having an airway you can actually suction and scope.</li>
            </ul>
        </div>
        <div data-hpx-path-detail="surgery" hidden>
            <h4>When surgery enters the picture</h4>
            <p>Surgery is usually reserved for failed embolization, ongoing major bleeding, or a focal surgically correctable lesion when the team believes resection is the right rescue move.</p>
            <ul>
                <li>It is not the default first-line answer for most cases.</li>
                <li>It becomes more realistic when the lesion is localized and the patient is salvageable.</li>
                <li>Keep surgery in the loop early if the case is trending that way.</li>
            </ul>
        </div>
        <div data-hpx-path-detail="adjunct" hidden>
            <h4>Adjuncts support, not replace, source control</h4>
            <p>Nebulized tranexamic acid and topical bronchoscopic maneuvers may help some patients, but they do not replace airway protection, bronchoscopy, or embolization when the bleed is dangerous.</p>
            <ul>
                <li>Use adjuncts within a real escalation plan.</li>
                <li>Do not let temporary improvement stop definitive thinking.</li>
                <li>The safest adjunct is the one that does not delay source control.</li>
            </ul>
        </div>
    </div>
</div>
<div class="grid-2 mt-6">
    <div class="card">
        <h3 style="font-weight: 700; margin-bottom: 0.75rem;">Pulmonary And Airway Causes</h3>
        <ul class="space-y-2">
            <li>Bronchiectasis or chronic suppurative lung disease</li>
            <li>Pneumonia, TB, fungal cavitary disease, lung abscess</li>
            <li>Primary lung malignancy or endobronchial tumor</li>
        </ul>
    </div>
    <div class="card">
        <h3 style="font-weight: 700; margin-bottom: 0.75rem;">Vascular And Systemic Causes</h3>
        <ul class="space-y-2">
            <li>Pulmonary embolism or pulmonary infarction</li>
            <li>Diffuse alveolar hemorrhage and vasculitis</li>
            <li>Mitral stenosis, AVM, anticoagulation-related bleeding, or coagulopathy</li>
        </ul>
    </div>
</div>
HTML,
        'pearl' => 'A smoker with hemoptysis, a cavitary patient with fevers, and a dyspneic pleuritic patient with leg swelling are not the same workup.',
    ],
    [
        'nav_title' => 'Initial Stabilization',
        'title_html' => '<i class="fas fa-first-aid text-emerald-100"></i> Initial Stabilization',
        'subtitle' => 'Resuscitate first, then image with purpose',
        'heading_html' => '<i class="fas fa-stethoscope"></i> Positioning, oxygen, suction, and blood availability matter early',
        'content_html' => 'The first ED priorities are airway, breathing, circulation, suction setup, oxygenation, and a decision about whether the patient can protect the airway. Position the patient bleeding-side down when the source is known or strongly suspected to protect the contralateral lung. Establish IV access, send CBC/coagulation/type and screen, and prepare for escalation early if the pattern is unstable.',
        'extra_html' => <<<'HTML'
<div class="grid-2 mt-6">
    <div class="card" style="border-left: 4px solid var(--success);">
        <h3 style="font-weight: 700; margin-bottom: 0.75rem;">Immediate ED Moves</h3>
        <ul class="space-y-2">
            <li>Airway assessment, oxygen, suction, monitoring, and IV access</li>
            <li>Bleeding-side down if lateralized</li>
            <li>CBC, coagulation studies, renal function, and type/screen</li>
            <li>Reverse anticoagulation when clinically appropriate</li>
        </ul>
    </div>
    <div class="card" style="border-left: 4px solid var(--warning);">
        <h3 style="font-weight: 700; margin-bottom: 0.75rem;">Find The Instability</h3>
        <ul class="space-y-2">
            <li>Hypoxemia, respiratory fatigue, or inability to clear blood</li>
            <li>Hypotension or rapidly worsening bleeding</li>
            <li>Altered mental status or exhaustion</li>
            <li>Need for urgent bronchoscopy or airway control</li>
        </ul>
    </div>
</div>
HTML,
        'micro_check' => [
            'tone' => 'danger',
            'eyebrow' => 'Stabilization check',
            'title' => 'Quick Massive Hemoptysis Move',
            'prompt' => 'A patient with known right-sided massive hemoptysis becomes hypoxemic and cannot clear blood. What is the best immediate positioning move while airway help is coming?',
            'options' => [
                'A' => 'Lay the patient flat on their back',
                'B' => 'Place the bleeding right lung down',
                'C' => 'Place the left lung down',
                'D' => 'Trendelenburg position',
            ],
            'answer' => 'B',
            'explanation' => 'When the bleeding side is known, placing that lung down helps protect the nonbleeding lung from further contamination.',
            'success_message' => 'Correct. Lung-down positioning is a simple but high-value airway-protective move.',
            'failure_message' => 'Protect the nonbleeding lung by putting the known bleeding side down.',
        ],
        'flashcards' => [
            [
                'tone' => 'info',
                'front_eyebrow' => 'Recall',
                'front_title' => 'Initial Stabilization',
                'front_body' => 'How can positioning buy time before bronchoscopy or embolization?',
                'back_eyebrow' => 'Pearl',
                'back_title' => 'Remember',
                'back_body' => 'A correctly positioned patient can buy time before the bronchoscope or embolization team arrives.',
            ],
        ],
        'pearl' => 'A correctly positioned patient can buy time before the bronchoscope or embolization team arrives.',
    ],
    [
        'nav_title' => 'Imaging',
        'title_html' => '<i class="fas fa-x-ray text-indigo-100"></i> Imaging Strategy',
        'subtitle' => 'Chest radiograph plus contrast CT or CTA guide most pathways',
        'heading_html' => '<i class="fas fa-map-location-dot"></i> Stable patients usually get CT before bronchoscopy',
        'content_html' => 'For both massive and nonmassive hemoptysis, chest radiography plus contrast-enhanced CT or CTA are the main imaging tools. In life-threatening hemoptysis, multidetector CT and CTA are the preferred first diagnostic tests unless the airway is so threatened that bronchoscopy must happen first to control bleeding or secure ventilation. CT is superior to plain radiography for identifying both the cause and the anatomic bleeding origin.',
        'extra_html' => <<<'HTML'
<div class="grid-2 mt-6">
    <div class="card">
        <h3 style="font-weight: 700; margin-bottom: 0.75rem;">Stable Pattern</h3>
        <ul class="space-y-2">
            <li>Chest radiograph first</li>
            <li>Contrast CT or CTA to define cause and vascular anatomy</li>
            <li>Bronchoscopy then becomes more targeted</li>
        </ul>
    </div>
    <div class="card">
        <h3 style="font-weight: 700; margin-bottom: 0.75rem;">Unstable Pattern</h3>
        <ul class="space-y-2">
            <li>If the airway must be controlled immediately, bronchoscopy may come first</li>
            <li>CTA still matters quickly for embolization planning once the airway is safer</li>
            <li>Consider CT-PE protocol when the syndrome fits embolic disease</li>
        </ul>
    </div>
</div>
HTML,
        'flashcards' => [
            [
                'tone' => 'primary',
                'front_eyebrow' => 'Imaging rule',
                'front_title' => 'Best next study after chest radiograph in most stable hemoptysis patients',
                'front_body' => 'What usually clarifies both cause and anatomy best?',
                'back_eyebrow' => 'Answer',
                'back_title' => 'Contrast-enhanced CT or CTA',
                'back_body' => 'CT with contrast or CTA is central because it identifies both the likely source lesion and the vascular pathway that may need intervention.',
            ],
        ],
        'pearl' => 'In stable hemoptysis, CT usually tells the story before bronchoscopy does.',
    ],
    [
        'nav_title' => 'Airway and Bronchoscopy',
        'title_html' => '<i class="fas fa-head-side-mask text-orange-100"></i> Airway Control And Bronchoscopy',
        'subtitle' => 'Large airway access, suction, and lung isolation change outcomes',
        'heading_html' => '<i class="fas fa-wind"></i> Intubation is not the whole answer unless it enables airway clearance and procedural control',
        'content_html' => 'When airway control becomes necessary, the goal is not merely to pass a tube. It is to create a path for suctioning, bronchoscopy, and, when possible, isolation of the bleeding lung. Large-bore endotracheal access, bronchoscopic localization, bronchial blockers, and selective mainstem strategies all become relevant depending on the team and anatomy.',
        'extra_html' => <<<'HTML'
<div class="grid-2 mt-6">
    <div class="card" style="border-left: 4px solid var(--danger);">
        <h3 style="font-weight: 700; margin-bottom: 0.75rem;">Airway Goals</h3>
        <ul class="space-y-2">
            <li>Maintain oxygenation and ventilation</li>
            <li>Allow suctioning of clots and pooled blood</li>
            <li>Support bronchoscopic localization and hemostatic maneuvers</li>
        </ul>
    </div>
    <div class="card" style="border-left: 4px solid var(--info);">
        <h3 style="font-weight: 700; margin-bottom: 0.75rem;">Bronchoscopy Roles</h3>
        <ul class="space-y-2">
            <li>Localize the bleeding side</li>
            <li>Clear the airway and remove obstructing clot</li>
            <li>Support topical or mechanical hemostatic maneuvers when available</li>
        </ul>
    </div>
</div>
HTML,
        'flashcards' => [
            [
                'tone' => 'warning',
                'front_eyebrow' => 'Recall',
                'front_title' => 'Airway and Bronchoscopy',
                'front_body' => 'When is the airway only “partially controlled” in major hemoptysis?',
                'back_eyebrow' => 'Pearl',
                'back_title' => 'Remember',
                'back_body' => 'An airway you cannot suction or scope is only partially controlled in major hemoptysis.',
            ],
        ],
        'pearl' => 'An airway you cannot suction or scope is only partially controlled in major hemoptysis.',
    ],
    [
        'nav_title' => 'Definitive Intervention',
        'title_html' => '<i class="fas fa-band-aid text-teal-100"></i> Bronchial Artery Embolization And Surgery',
        'subtitle' => 'BAE is the modern mainstay for life-threatening or recurrent bleeding',
        'heading_html' => '<i class="fas fa-route-highway"></i> CT and IR planning should converge quickly',
        'content_html' => 'Bronchial artery embolization is indicated in patients with life-threatening or recurrent hemoptysis when pathological arteries are identified. It is the main definitive therapy in modern practice because it directly treats the culprit bronchial or systemic arterial supply. Surgery is usually a rescue or carefully selected strategy, especially after failed embolization or when a surgically correctable focal cause exists.',
        'extra_html' => <<<'HTML'
<div class="grid-2 mt-6">
    <div class="card">
        <h3 style="font-weight: 700; margin-bottom: 0.75rem;">When To Push For BAE</h3>
        <ul class="space-y-2">
            <li>Life-threatening hemoptysis</li>
            <li>Recurrent clinically significant hemoptysis</li>
            <li>Index bleeding pattern that appears to be escalating</li>
        </ul>
    </div>
    <div class="card">
        <h3 style="font-weight: 700; margin-bottom: 0.75rem;">When Surgery Enters</h3>
        <ul class="space-y-2">
            <li>Failed embolization with ongoing major bleeding</li>
            <li>Focal lesion requiring resection</li>
            <li>Team-specific rescue planning after airway and hemodynamics are addressed</li>
        </ul>
    </div>
</div>
HTML,
        'micro_check' => [
            'tone' => 'warning',
            'eyebrow' => 'Definitive care',
            'title' => 'Quick BAE Indication',
            'prompt' => 'Which statement best matches current definitive-management practice in major hemoptysis?',
            'options' => [
                'A' => 'Bronchial artery embolization is rarely useful',
                'B' => 'Bronchial artery embolization is a mainstay for life-threatening or recurrent hemoptysis',
                'C' => 'Chest radiograph alone is definitive treatment planning',
                'D' => 'Surgery is always first-line before embolization',
            ],
            'answer' => 'B',
            'explanation' => 'Modern practice treats BAE as a central definitive therapy for life-threatening or recurrent hemoptysis when the pathologic arterial supply is identified.',
            'success_message' => 'Correct. BAE is one of the key reasons CT/CTA matters so much in this course.',
            'failure_message' => 'Think about the intervention that directly targets the bronchial arterial source in most major bleeds.',
        ],
        'flashcards' => [
            [
                'tone' => 'success',
                'front_eyebrow' => 'Recall',
                'front_title' => 'Definitive Intervention',
                'front_body' => 'How are CT and embolization linked in massive hemoptysis?',
                'back_eyebrow' => 'Pearl',
                'back_title' => 'Remember',
                'back_body' => 'The CT scanner and the embolization suite are often part of the same life-saving pathway.',
            ],
        ],
        'pearl' => 'The CT scanner and the embolization suite are often part of the same life-saving pathway.',
    ],
    [
        'nav_title' => 'Nonmassive and Disposition',
        'title_html' => '<i class="fas fa-door-open text-emerald-100"></i> Nonmassive Hemoptysis And Disposition',
        'subtitle' => 'Stable does not mean harmless, especially in smokers and recurrent bleeders',
        'heading_html' => '<i class="fas fa-clipboard-check"></i> Disposition depends on stability, cause, recurrence, and follow-up reliability',
        'content_html' => 'Stable nonmassive hemoptysis still deserves a defended plan. Patients with malignancy risk, recurrent bleeding, abnormal imaging, anticoagulation concerns, TB features, or PE features usually need a more complete inpatient or urgent specialty pathway. Low-volume isolated hemoptysis with reassuring CT and follow-up reliability can often be managed as an outpatient with explicit return precautions.',
        'extra_html' => <<<'HTML'
<div class="grid-2 mt-6">
    <div class="card" style="border-left: 4px solid var(--success);">
        <h3 style="font-weight: 700; margin-bottom: 0.75rem;">Safer Outpatient Shape</h3>
        <ul class="space-y-2">
            <li>Low-volume bleeding and normal oxygenation</li>
            <li>No instability and no ongoing active bleed pattern</li>
            <li>Clear imaging strategy already completed or arranged</li>
            <li>Reliable follow-up and strict return precautions</li>
        </ul>
    </div>
    <div class="card" style="border-left: 4px solid var(--danger);">
        <h3 style="font-weight: 700; margin-bottom: 0.75rem;">Admit / Escalate</h3>
        <ul class="space-y-2">
            <li>Any life-threatening hemoptysis pattern</li>
            <li>Ongoing bleed, hypoxemia, or unstable vitals</li>
            <li>PE, cancer, TB, cavitary disease, or recurrent unexplained hemoptysis</li>
            <li>Need for bronchoscopy, IR, or airway monitoring</li>
        </ul>
    </div>
</div>
HTML,
        'flashcards' => [
            [
                'tone' => 'primary',
                'front_eyebrow' => 'Recall',
                'front_title' => 'Nonmassive and Disposition',
                'front_body' => 'Is a stable recurrent hemoptysis patient “finished” after a normal CXR?',
                'back_eyebrow' => 'Pearl',
                'back_title' => 'Remember',
                'back_body' => 'A stable smoker with recurrent hemoptysis and a “normal chest x-ray” is not finished just because the ED shift is.',
            ],
        ],
        'pearl' => 'A stable smoker with recurrent hemoptysis and a “normal chest x-ray” is not finished just because the ED shift is.',
    ],
];

$quizData = [
    [
        'q' => 'What is the most clinically important way to define life-threatening hemoptysis?',
        'opts' => [
            'A' => 'Only by a strict milliliter cutoff',
            'B' => 'By the presence of airway compromise, respiratory distress, hypoxemia, or instability',
            'C' => 'Only by hemoglobin level',
            'D' => 'Only by cough frequency',
        ],
        'ans' => 'B',
        'exp' => 'Clinical instability and airway threat define life-threatening hemoptysis more usefully than a rigid volume threshold.',
    ],
    [
        'q' => 'What vascular bed causes most cases of major hemoptysis?',
        'opts' => [
            'A' => 'The bronchial circulation',
            'B' => 'The coronary circulation',
            'C' => 'The portal circulation',
            'D' => 'The superior vena cava',
        ],
        'ans' => 'A',
        'exp' => 'Most major hemoptysis comes from the bronchial circulation, which is why bronchial artery embolization is so important.',
    ],
    [
        'q' => 'In a stable patient with hemoptysis, which study best clarifies both cause and vascular anatomy after initial chest radiography?',
        'opts' => [
            'A' => 'CT with contrast or CTA',
            'B' => 'EEG',
            'C' => 'Routine abdominal ultrasound',
            'D' => 'No imaging is needed',
        ],
        'ans' => 'A',
        'exp' => 'Stable patients usually benefit most from contrast CT or CTA because it identifies both the likely cause and the arterial anatomy for potential intervention.',
    ],
    [
        'q' => 'A patient has known right-sided massive hemoptysis. What positioning move helps protect the nonbleeding lung while the airway is being managed?',
        'opts' => [
            'A' => 'Left side down',
            'B' => 'Right side down',
            'C' => 'Prone position only',
            'D' => 'Flat supine',
        ],
        'ans' => 'B',
        'exp' => 'Placing the known bleeding lung down helps limit further contamination of the opposite lung.',
    ],
    [
        'q' => 'What is the current mainstay definitive therapy for life-threatening or recurrent hemoptysis when the pathologic arterial source is identified?',
        'opts' => [
            'A' => 'Bronchial artery embolization',
            'B' => 'Routine opioid therapy',
            'C' => 'Observation only',
            'D' => 'Immediate surgery in every case',
        ],
        'ans' => 'A',
        'exp' => 'Bronchial artery embolization is a central definitive therapy for life-threatening or recurrent hemoptysis in current practice.',
    ],
];

$courseConfig = [
    'title' => 'Hemoptysis',
    'subtitle' => 'Airway-First Stabilization, Imaging, Embolization, and Safe Disposition',
    'author' => 'AAliMD',
    'year' => '2026',
    'theme' => 'theme-hemoptysis.css',
    'estimated_minutes' => 22,
    'hero' => [
        'icon' => 'fas fa-lungs',
        'section_icon' => 'fas fa-shield-heart',
        'headline' => 'A practical emergency framework for one of the highest-risk airway complaints',
        'body_html' => 'This course focuses on the emergency approach to hemoptysis: confirming the source, classifying severity, recognizing the vascular anatomy, stabilizing the airway, using CT and bronchoscopy wisely, understanding when bronchial artery embolization should happen, and making safer disposition decisions.',
        'stats' => [
            ['icon' => 'fas fa-book-open', 'title' => count($hemoptysisSlides) . ' Learning Slides', 'text' => 'From source confirmation to embolization and disposition'],
            ['icon' => 'fas fa-wind', 'title' => 'Airway-First Thinking', 'text' => 'Because major hemoptysis usually kills by asphyxiation, not blood loss'],
            ['icon' => 'fas fa-clipboard-check', 'title' => count($quizData) . ' Quiz Questions', 'text' => 'Rapid retention check before completion'],
        ],
        'callout_icon' => 'fas fa-band-aid',
        'callout_title' => 'Core ED Theme',
        'callout_tone' => 'danger',
        'callout_body_html' => 'Hemoptysis care becomes safer when we think in this order: airway, side, source, CT/CTA, bronchoscopy when needed, and early embolization planning.',
    ],
    'objectives' => [
        [
            'title' => 'Knowledge Goals',
            'icon' => 'fas fa-lightbulb',
            'tone' => 'warning',
            'items' => [
                'Differentiate true hemoptysis from pseudohemoptysis and hematemesis',
                'Recognize why clinical instability matters more than a rigid volume threshold',
                'Understand the central role of CT/CTA and bronchial artery embolization in modern hemoptysis care',
            ],
        ],
        [
            'title' => 'Clinical Skills',
            'icon' => 'fas fa-hand-holding-medical',
            'tone' => 'success',
            'items' => [
                'Stabilize the airway and position the patient to protect the nonbleeding lung',
                'Choose chest radiography, contrast CT/CTA, and bronchoscopy in the right sequence',
                'Identify which patients need inpatient escalation, IR involvement, or safe outpatient follow-up',
            ],
        ],
    ],
    'inline_style' => <<<'CSS'
.hpx-interactive-block {
    margin-top: 1.5rem;
    border: 1px solid rgba(220, 38, 38, 0.14);
    background:
        radial-gradient(circle at top left, rgba(249, 115, 22, 0.18), transparent 42%),
        linear-gradient(145deg, rgba(255, 255, 255, 0.97), rgba(255, 247, 237, 0.94));
    border-radius: 24px;
    padding: 1.2rem;
    box-shadow: 0 20px 40px rgba(15, 23, 42, 0.08);
}

.hpx-choice-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(180px, 1fr));
    gap: 0.85rem;
}

.hpx-choice {
    display: flex;
    align-items: flex-start;
    gap: 0.85rem;
    width: 100%;
    border: 1px solid rgba(220, 38, 38, 0.16);
    border-radius: 18px;
    padding: 0.95rem 1rem;
    background: rgba(255, 255, 255, 0.88);
    color: var(--text-main);
    text-align: left;
    transition: transform 0.18s ease, box-shadow 0.18s ease, border-color 0.18s ease, background 0.18s ease;
}

.hpx-choice:hover,
.hpx-choice:focus-visible {
    transform: translateY(-2px);
    border-color: rgba(249, 115, 22, 0.42);
    box-shadow: 0 12px 24px rgba(249, 115, 22, 0.16);
    outline: none;
}

.hpx-choice.is-active {
    background: linear-gradient(135deg, rgba(239, 68, 68, 0.16), rgba(249, 115, 22, 0.1));
    border-color: rgba(220, 38, 38, 0.42);
    box-shadow: 0 16px 30px rgba(249, 115, 22, 0.16);
}

.hpx-choice-icon {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    width: 2.5rem;
    height: 2.5rem;
    border-radius: 999px;
    background: linear-gradient(135deg, rgba(239, 68, 68, 0.18), rgba(249, 115, 22, 0.14));
    color: #c2410c;
    flex-shrink: 0;
}

.hpx-choice-body {
    display: flex;
    flex-direction: column;
    gap: 0.18rem;
}

.hpx-choice-body strong {
    font-size: 0.98rem;
    font-weight: 800;
}

.hpx-choice-body span {
    font-size: 0.83rem;
    color: var(--text-muted);
}

.hpx-detail-panel {
    margin-top: 1rem;
    border-radius: 20px;
    padding: 1rem 1.1rem;
    background: rgba(255, 255, 255, 0.82);
    border: 1px solid rgba(148, 163, 184, 0.2);
}

.hpx-detail-panel h4 {
    margin: 0 0 0.55rem;
    font-size: 1rem;
    font-weight: 800;
    color: #7f1d1d;
}

.hpx-detail-panel p {
    margin: 0;
    color: var(--text-main);
}

.hpx-detail-panel ul {
    margin: 0.9rem 0 0;
    padding-left: 1.15rem;
}

.hpx-detail-panel li + li {
    margin-top: 0.38rem;
}

body:is(html[data-theme="dark"], html.dark-mode, body.dark-mode, .dark-mode) .hpx-interactive-block {
    border-color: rgba(248, 113, 113, 0.22);
    background:
        radial-gradient(circle at top left, rgba(249, 115, 22, 0.16), transparent 42%),
        linear-gradient(145deg, rgba(15, 23, 42, 0.96), rgba(30, 41, 59, 0.94));
    box-shadow: 0 22px 42px rgba(2, 6, 23, 0.34);
}

body:is(html[data-theme="dark"], html.dark-mode, body.dark-mode, .dark-mode) .hpx-choice {
    background: rgba(15, 23, 42, 0.78);
    border-color: rgba(248, 113, 113, 0.22);
}

body:is(html[data-theme="dark"], html.dark-mode, body.dark-mode, .dark-mode) .hpx-choice.is-active {
    background: linear-gradient(135deg, rgba(127, 29, 29, 0.34), rgba(194, 65, 12, 0.18));
    border-color: rgba(251, 146, 60, 0.32);
}

body:is(html[data-theme="dark"], html.dark-mode, body.dark-mode, .dark-mode) .hpx-choice-icon {
    color: #fdba74;
    background: linear-gradient(135deg, rgba(239, 68, 68, 0.24), rgba(249, 115, 22, 0.18));
}

body:is(html[data-theme="dark"], html.dark-mode, body.dark-mode, .dark-mode) .hpx-choice-body strong,
body:is(html[data-theme="dark"], html.dark-mode, body.dark-mode, .dark-mode) .hpx-detail-panel h4,
body:is(html[data-theme="dark"], html.dark-mode, body.dark-mode, .dark-mode) .hpx-detail-panel p,
body:is(html[data-theme="dark"], html.dark-mode, body.dark-mode, .dark-mode) .hpx-detail-panel li {
    color: #e2e8f0;
}

body:is(html[data-theme="dark"], html.dark-mode, body.dark-mode, .dark-mode) .hpx-choice-body span {
    color: #cbd5e1;
}

body:is(html[data-theme="dark"], html.dark-mode, body.dark-mode, .dark-mode) .hpx-detail-panel {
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
        initChoiceBlock('[data-hpx-source-root]', 'data-hpx-source', 'data-hpx-source-detail');
        initChoiceBlock('[data-hpx-severity-root]', 'data-hpx-severity', 'data-hpx-severity-detail');
        initChoiceBlock('[data-hpx-path-root]', 'data-hpx-path', 'data-hpx-path-detail');
    });
})();
JS,
    'slides' => $hemoptysisSlides,
    'summary' => [
        'core_points' => [
            'Major hemoptysis is an airway emergency first',
            'Clinical instability and airway compromise define danger better than a single mL cutoff',
            'CT/CTA usually guides the cause and the vascular roadmap in stable patients',
            'Bronchial artery embolization is central definitive therapy for life-threatening or recurrent bleeding',
        ],
        'pearl_points' => [
            'Protect the nonbleeding lung with bleeding-side-down positioning when the source is known',
            'Most major bleeding comes from the bronchial circulation',
            'A normal chest radiograph does not end the workup in the right-risk patient',
            'Disposition should account for recurrence, cancer risk, PE/TB clues, and follow-up reliability',
        ],
        'callout_html' => 'Use the five-question quiz to lock in severity definition, bronchial-source logic, CT/CTA sequencing, lung-down positioning, and when BAE becomes the main definitive therapy.',
    ],
    'quiz' => $quizData,
    'references' => [
        [
            'title' => 'Imaging Guidance',
            'icon' => 'fas fa-x-ray',
            'tone' => 'primary',
            'items' => [
                [
                    'text' => 'BTS guideline for investigation of massive haemoptysis pathways (context)',
                    'url' => 'https://pubmed.ncbi.nlm.nih.gov/20627904/',
                ],
                [
                    'text' => 'Clinical approach to life-threatening hemoptysis',
                    'url' => 'https://pubmed.ncbi.nlm.nih.gov/31477734/',
                ],

                [
                    'text' => 'ACR Appropriateness Criteria: Hemoptysis',
                    'url' => 'https://pubmed.ncbi.nlm.nih.gov/32370959/',
                ],
            ],
        ],
        [
            'title' => 'Interventional Guidance',
            'icon' => 'fas fa-band-aid',
            'tone' => 'danger',
            'items' => [
                [
                    'text' => 'CIRSE Standards of Practice on Bronchial Artery Embolisation',
                    'url' => 'https://pmc.ncbi.nlm.nih.gov/articles/PMC9117352/',
                ],
            ],
        ],
    ],
    'completion_cards' => [
        [
            'icon' => 'fas fa-brain',
            'title' => 'Knowledge Acquired',
            'text' => 'You reinforced the modern airway-first and CT/CTA-first logic for hemoptysis evaluation.',
        ],
        [
            'icon' => 'fas fa-user-md',
            'title' => 'Clinical Skills',
            'text' => 'You improved your ability to stabilize, lateralize, image, and escalate hemoptysis safely.',
        ],
        [
            'icon' => 'fas fa-award',
            'title' => 'Operational Readiness',
            'text' => 'You now have a stronger quick-reference framework for major and nonmassive hemoptysis in the ED.',
        ],
    ],
    'completion_message' => 'You have successfully completed the Hemoptysis course.',
];

require_once __DIR__ . '/../../includes/course_shell_renderer.php';
