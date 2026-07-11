<?php
/** @note PHP 8.4+ runtime target (EduBasic modernization) */
$burnSlides = [
    [
        'nav_title' => 'Zones of Injury',
        'title_html' => '<i class="fas fa-layer-group text-orange-300"></i> Zones of Injury',
        'subtitle' => 'Why early care changes burn depth',
        'heading_html' => '<i class="fas fa-bullseye"></i> The Three Burn Zones',
        'content_html' => 'Thermal injury is not static. The center of the wound contains irreversible necrosis, but the surrounding tissue may still be saved. The emergency team can preserve vulnerable tissue by restoring perfusion, preventing hypothermia, and avoiding delays in resuscitation.',
        'extra_html' => <<<'HTML'
<div class="grid-3 mt-6">
    <div class="card" style="border-top: 4px solid #111827;">
        <h3 style="font-weight: 700; margin-bottom: 0.75rem;">Zone of Coagulation</h3>
        <p>Central irreversible necrosis with tissue already lost.</p>
    </div>
    <div class="card" style="border-top: 4px solid var(--primary);">
        <h3 style="font-weight: 700; margin-bottom: 0.75rem;">Zone of Stasis</h3>
        <p>Ischemic but potentially salvageable tissue. This is the main target of early burn resuscitation.</p>
    </div>
    <div class="card" style="border-top: 4px solid var(--warning);">
        <h3 style="font-weight: 700; margin-bottom: 0.75rem;">Zone of Hyperemia</h3>
        <p>Peripheral inflammation with preserved perfusion and the highest chance of recovery.</p>
    </div>
</div>
HTML,
        'pearl' => 'Burn resuscitation is not only about fluids. It is about protecting the zone of stasis from secondary ischemic loss.',
    ],
    [
        'nav_title' => 'Systemic Response',
        'title_html' => '<i class="fas fa-biohazard text-red-300"></i> Systemic Response',
        'subtitle' => 'How local burns become whole-body shock',
        'heading_html' => '<i class="fas fa-heart-crack"></i> Capillary Leak and Hypermetabolism',
        'content_html' => 'Large burns trigger intense inflammation, endothelial injury, and capillary leak. Fluid and protein shift out of the intravascular space, causing edema and hypovolemia. At the same time, the patient enters a hypermetabolic state with heat loss, catabolism, and rising oxygen demand.',
        'extra_html' => <<<'HTML'
<div class="grid-2 mt-6">
    <div class="card" style="border-left: 4px solid var(--danger);">
        <h3 style="font-weight: 700; margin-bottom: 0.75rem;">Circulatory Consequences</h3>
        <ul class="space-y-2">
            <li>Capillary permeability rises sharply</li>
            <li>Plasma and proteins leave the vascular space</li>
            <li>Hypovolemic and distributive shock can coexist</li>
        </ul>
    </div>
    <div class="card" style="border-left: 4px solid var(--info);">
        <h3 style="font-weight: 700; margin-bottom: 0.75rem;">Metabolic Consequences</h3>
        <ul class="space-y-2">
            <li>Hypermetabolic stress may double or triple demand</li>
            <li>Heat loss and catabolism worsen quickly</li>
            <li>Core temperature and urine output need close reassessment</li>
        </ul>
    </div>
</div>
HTML,
        'pearl' => 'Burn shock is both a volume problem and a permeability problem, so the patient must be reassessed repeatedly rather than treated with a one-time formula.',
    ],
    [
        'nav_title' => 'Burn Depth',
        'title_html' => '<i class="fas fa-temperature-high text-amber-300"></i> Burn Depth',
        'subtitle' => 'Classification that changes management',
        'heading_html' => '<i class="fas fa-fire"></i> Superficial to Deep Injury',
        'content_html' => 'Classifying depth helps predict pain, healing potential, graft requirements, and whether the burn counts toward TBSA resuscitation calculations. First-degree erythema is painful, but it does not count toward resuscitation TBSA. Partial and full-thickness injuries do.',
        'flashcards' => [
            [
                'tone' => 'danger',
                'front_eyebrow' => '1st degree',
                'front_title' => 'Superficial burn',
                'front_body' => 'Think epidermis only before you flip.',
                'back_eyebrow' => 'Answer',
                'back_title' => 'Red, dry, painful, no blisters',
                'back_body' => 'Usually heals in days and is excluded from TBSA resuscitation calculations.',
            ],
            [
                'tone' => 'warning',
                'front_eyebrow' => '2nd degree',
                'front_title' => 'Partial-thickness burn',
                'front_body' => 'What clues point to dermal injury?',
                'back_eyebrow' => 'Answer',
                'back_title' => 'Blisters, wet surface, severe pain',
                'back_body' => 'These burns count toward TBSA and may heal over weeks depending on depth.',
            ],
            [
                'tone' => 'info',
                'front_eyebrow' => '3rd degree',
                'front_title' => 'Full-thickness burn',
                'front_body' => 'How does a full-thickness burn usually feel and look?',
                'back_eyebrow' => 'Answer',
                'back_title' => 'Leathery, pale or charred, often insensate',
                'back_body' => 'These burns destroy dermis and commonly require grafting.',
            ],
            [
                'tone' => 'primary',
                'front_eyebrow' => '4th degree',
                'front_title' => 'Deep tissue burn',
                'front_body' => 'What makes this different from a standard full-thickness burn?',
                'back_eyebrow' => 'Answer',
                'back_title' => 'Extends into muscle, tendon, or bone',
                'back_body' => 'This is a limb- and life-threatening injury with major operative implications.',
            ],
        ],
        'pearl' => 'Do not include simple erythema in the TBSA that drives fluid calculations. Count only partial-thickness or deeper injury.',
    ],
    [
        'nav_title' => 'Severity Tiers',
        'title_html' => '<i class="fas fa-triangles text-yellow-300"></i> Burn Severity',
        'subtitle' => 'Who can stay and who must transfer',
        'heading_html' => '<i class="fas fa-scale-balanced"></i> Minor, Moderate, and Major Patterns',
        'content_html' => 'Severity is determined by more than total surface area. TBSA, depth, age extremes, location, mechanism, and inhalation injury all change disposition. Early recognition of a major burn avoids delayed transfer and delayed definitive care.',
        'extra_html' => <<<'HTML'
<div class="space-y-4 mt-6">
    <div class="card" style="border-left: 5px solid var(--success);">
        <h3 style="font-weight: 700; color: var(--success-dark); margin-bottom: 0.5rem;">Minor Burns</h3>
        <p>Often less than 10% TBSA in healthy adults, without critical areas or inhalation injury, and may be managed locally when the patient is otherwise stable.</p>
    </div>
    <div class="card" style="border-left: 5px solid var(--warning);">
        <h3 style="font-weight: 700; color: var(--warning-dark); margin-bottom: 0.5rem;">Moderate Burns</h3>
        <p>Need admission, monitoring, and more cautious reassessment because TBSA, age, or mechanism raises the physiologic risk.</p>
    </div>
    <div class="card" style="border-left: 5px solid var(--danger);">
        <h3 style="font-weight: 700; color: var(--danger-dark); margin-bottom: 0.5rem;">Major Burns</h3>
        <p>Typically greater than 20% TBSA, full-thickness injury, high-voltage, critical-anatomy burns, or inhalation injury. These patients need burn-center level coordination.</p>
    </div>
</div>
<div class="bmx-lab mt-6" data-bmx-transfer-root>
    <div class="bmx-lab__intro">
        <span class="bmx-lab__eyebrow">Restore the transfer-decision drill</span>
        <h3>Pick the burn pattern and see the disposition lane</h3>
        <p>TBSA matters, but location, mechanism, age, and inhalation injury often matter more than people expect.</p>
    </div>
    <div class="bmx-chip-grid">
        <button type="button" class="bmx-chip is-active" data-key="minor">
            <span class="bmx-chip__title">Minor pattern</span>
            <span class="bmx-chip__meta">Small area, no critical features</span>
        </button>
        <button type="button" class="bmx-chip" data-key="moderate">
            <span class="bmx-chip__title">Moderate pattern</span>
            <span class="bmx-chip__meta">Admission and monitoring likely</span>
        </button>
        <button type="button" class="bmx-chip" data-key="major">
            <span class="bmx-chip__title">Major burn</span>
            <span class="bmx-chip__meta">Burn-center coordination now</span>
        </button>
        <button type="button" class="bmx-chip" data-key="special">
            <span class="bmx-chip__title">Critical anatomy / mechanism</span>
            <span class="bmx-chip__meta">Hands, face, inhalation, electrical</span>
        </button>
    </div>
    <div class="bmx-panel">
        <div class="bmx-panel__eyebrow" data-role="eyebrow">Burn transfer branch</div>
        <h3 data-role="title">Minor pattern</h3>
        <p data-role="body">Smaller burns outside critical areas may be managed locally when pain control, wound care, and follow-up are reliable.</p>
        <div class="bmx-panel__grid">
            <div class="bmx-panel__fact">
                <span data-role="signal_label">What matters</span>
                <p data-role="signal">Minor TBSA alone is not enough; anatomy, depth, age, and social follow-up still matter.</p>
            </div>
            <div class="bmx-panel__fact">
                <span data-role="move_label">Best next move</span>
                <p data-role="move">Treat locally only if the patient is otherwise stable and the wound-care plan is realistic.</p>
            </div>
        </div>
    </div>
</div>
HTML,
        'pearl' => 'A seemingly modest surface area burn becomes a major burn when it involves the face, hands, feet, genitalia, major joints, inhalation injury, or high-risk mechanism.',
    ],
    [
        'nav_title' => 'ABCDE Survey',
        'title_html' => '<i class="fas fa-truck-medical text-blue-300"></i> Primary Survey',
        'subtitle' => 'The first minutes still belong to ABCDE',
        'heading_html' => '<i class="fas fa-list-ol"></i> Burn Resuscitation Starts With Trauma Discipline',
        'content_html' => 'The first pass through a burn patient should stay anchored to airway, breathing, circulation, disability, and exposure. Burns are visually dramatic, but the team still needs the same disciplined resuscitation habits used in trauma and shock.',
        'extra_html' => <<<'HTML'
<div class="grid-2 mt-6">
    <div class="card"><h3 style="font-weight: 700;">A - Airway</h3><p>Soot, singed nasal hairs, hoarseness, stridor, and neck burns should immediately raise concern for inhalation injury.</p></div>
    <div class="card"><h3 style="font-weight: 700;">B - Breathing</h3><p>Assess ventilation, chest wall movement, circumferential chest burns, and toxic inhalation exposure.</p></div>
    <div class="card"><h3 style="font-weight: 700;">C - Circulation</h3><p>Obtain large-bore IV access, start warmed fluids, and monitor perfusion, pulses, and urine output.</p></div>
    <div class="card"><h3 style="font-weight: 700;">D - Disability</h3><p>Check mental status and consider hypoxia, trauma, or toxic exposure when the exam is abnormal.</p></div>
    <div class="card" style="grid-column: 1 / -1;"><h3 style="font-weight: 700;">E - Exposure</h3><p>Remove clothing and jewelry, examine fully, and prevent hypothermia while doing it.</p></div>
</div>
HTML,
        'pearl' => 'Do not let the wound distract you from the physiology. Burn patients still deteriorate through airway failure, shock, and occult associated trauma.',
    ],
    [
        'nav_title' => 'Airway Risk',
        'title_html' => '<i class="fas fa-lungs text-red-300"></i> Airway and Inhalation Injury',
        'subtitle' => 'Secure the airway before edema wins',
        'heading_html' => '<i class="fas fa-exclamation-triangle"></i> Signs That Should Trigger Early Escalation',
        'content_html' => 'Upper airway edema can evolve over hours after thermal or smoke exposure, turning a manageable airway into a crisis. The bedside decision is often not whether the airway is impossible yet, but whether it is predictable that it soon will be.',
        'extra_html' => <<<'HTML'
<div class="highlight-box danger mt-6">
    <h4 style="font-weight: 700; margin-bottom: 0.5rem;"><i class="fas fa-alert-circle"></i> Intubate Early If You Are Concerned</h4>
    <p style="margin: 0;">Delayed intubation after progressive airway edema is far more dangerous than early controlled airway management.</p>
</div>
<div class="grid-2 mt-6">
    <div class="card">
        <h3 style="font-weight: 700; margin-bottom: 0.75rem;">High-Risk Findings</h3>
        <ul class="space-y-2">
            <li>Stridor or progressive hoarseness</li>
            <li>Singed nasal hairs or facial burns</li>
            <li>Carbonaceous sputum</li>
            <li>Deep neck burns or enclosed-space fire exposure</li>
        </ul>
    </div>
    <div class="card">
        <h3 style="font-weight: 700; margin-bottom: 0.75rem;">Team Priorities</h3>
        <ul class="space-y-2">
            <li>Call for experienced airway help early</li>
            <li>Preoxygenate and prepare backup plans</li>
            <li>Keep cervical trauma in mind if mechanism suggests it</li>
            <li>Do not wait for swelling to become dramatic</li>
        </ul>
    </div>
</div>
HTML,
        'micro_check' => [
            'tone' => 'danger',
            'eyebrow' => 'Scenario',
            'title' => 'Quick Airway Decision',
            'prompt' => 'A patient from an enclosed-space fire has soot in the nares, facial burns, and a hoarse voice. What is the priority?',
            'options' => [
                'A' => 'Apply topical antimicrobials first',
                'B' => 'Secure the airway early',
                'C' => 'Wait for a chest x-ray before acting',
                'D' => 'Delay airway decisions until pulse oximetry changes',
            ],
            'answer' => 'B',
            'explanation' => 'These are classic inhalation injury red flags. Upper airway edema can worsen quickly, so early controlled airway management is the safer move.',
            'success_message' => 'Correct. This is an early-airway patient.',
            'failure_message' => 'Waiting is the dangerous move here. Inhalation injury can close the window for a controlled airway.',
        ],
        'pearl' => 'Pulse oximetry does not rule out inhalation injury and does not protect you from delayed airway edema.',
    ],
    [
        'nav_title' => 'CO Poisoning',
        'title_html' => '<i class="fas fa-smog text-slate-300"></i> Carbon Monoxide Exposure',
        'subtitle' => 'The silent killer in fire victims',
        'heading_html' => '<i class="fas fa-mask-face"></i> Normal Pulse Oximetry Can Mislead You',
        'content_html' => 'Carbon monoxide binds hemoglobin with extremely high affinity, displacing oxygen and impairing delivery. Standard pulse oximetry may look falsely reassuring because it cannot reliably distinguish carboxyhemoglobin from oxyhemoglobin.',
        'extra_html' => <<<'HTML'
<div class="grid-2 mt-6">
    <div class="card" style="border-left: 4px solid var(--warning);">
        <h3 style="font-weight: 700; margin-bottom: 0.75rem;">Clinical Clues</h3>
        <ul class="space-y-2">
            <li>Headache, dizziness, confusion</li>
            <li>Closed-space fire exposure</li>
            <li>Neurologic symptoms out of proportion to exam</li>
            <li>Cherry-red skin is late and uncommon</li>
        </ul>
    </div>
    <div class="card" style="border-left: 4px solid var(--info);">
        <h3 style="font-weight: 700; margin-bottom: 0.75rem;">Immediate Action</h3>
        <p>Place the patient on 100% oxygen via non-rebreather while the workup continues. This dramatically shortens the half-life of carboxyhemoglobin.</p>
    </div>
</div>
HTML,
        'pearl' => 'A fire victim with confusion and a normal pulse oximeter can still be critically hypoxic at the tissue level.',
    ],
    [
        'nav_title' => 'Burn Shock',
        'title_html' => '<i class="fas fa-droplet-slash text-cyan-300"></i> Burn Shock',
        'subtitle' => 'Why these patients need aggressive reassessment',
        'heading_html' => '<i class="fas fa-arrows-spin"></i> The Shock Cycle',
        'content_html' => 'Tissue injury drives inflammatory mediator release, capillary leak, and rapid intravascular depletion. Perfusion worsens, tissue damage expands, and the physiologic spiral accelerates unless fluids and monitoring are started early.',
        'extra_html' => <<<'HTML'
<div class="card mt-6" style="text-align: center;">
    <h3 style="font-weight: 700; margin-bottom: 1rem;">The Vicious Cycle</h3>
    <div class="flex flex-col items-center gap-3">
        <div class="course-shell-chip">Tissue injury</div>
        <i class="fas fa-arrow-down" style="color: var(--text-tertiary);"></i>
        <div class="course-shell-chip">Inflammatory mediator surge</div>
        <i class="fas fa-arrow-down" style="color: var(--text-tertiary);"></i>
        <div class="course-shell-chip">Capillary leak and edema</div>
        <i class="fas fa-arrow-down" style="color: var(--text-tertiary);"></i>
        <div class="course-shell-chip">Intravascular depletion and shock</div>
    </div>
</div>
HTML,
        'pearl' => 'Shock in burns is not “just dehydration.” It is a dynamic inflammatory shock state that demands ongoing titration.',
    ],
    [
        'nav_title' => 'TBSA Estimation',
        'title_html' => '<i class="fas fa-calculator text-amber-200"></i> TBSA Estimation',
        'subtitle' => 'Rule of Nines and the palm method',
        'heading_html' => '<i class="fas fa-ruler-combined"></i> Estimating Burn Surface Area',
        'content_html' => 'TBSA estimation guides transfer decisions and fluid calculations. The adult Rule of Nines is fast and clinically useful, while the palm method helps with irregular or patchy burns. As always, exclude superficial erythema from the resuscitation total.',
        'extra_html' => <<<'HTML'
<div class="grid-2 mt-6">
    <div class="card">
        <h3 style="font-weight: 700; margin-bottom: 0.75rem;">Adult Rule of Nines</h3>
        <ul class="space-y-2">
            <li>Head and neck: 9%</li>
            <li>Each arm: 9%</li>
            <li>Anterior torso: 18%</li>
            <li>Posterior torso: 18%</li>
            <li>Each leg: 18%</li>
            <li>Perineum/genitalia: 1%</li>
        </ul>
    </div>
    <div class="card">
        <h3 style="font-weight: 700; margin-bottom: 0.75rem;">Fast Practical Rules</h3>
        <ul class="space-y-2">
            <li>Patient palm including fingers is about 1% TBSA</li>
            <li>Use palm method for scattered burns</li>
            <li>Recalculate if the initial estimate seems too high or too low</li>
        </ul>
    </div>
</div>
HTML,
        'pearl' => 'Bad TBSA math becomes bad fluid math. If the number feels off, stop and recalculate before the fluids run away.',
    ],
    [
        'nav_title' => 'Fluid Choice',
        'title_html' => '<i class="fas fa-faucet-drip text-blue-200"></i> Fluid Choice',
        'subtitle' => 'What to hang first',
        'heading_html' => '<i class="fas fa-prescription-bottle"></i> Lactated Ringer\'s Leads',
        'content_html' => 'Lactated Ringer\'s is the standard starting fluid for burn resuscitation because it is an isotonic crystalloid with more physiologic composition than large-volume saline. Normal saline can worsen hyperchloremic acidosis when pushed aggressively.',
        'extra_html' => <<<'HTML'
<div class="grid-2 mt-6">
    <div class="card" style="border-top: 4px solid var(--success);">
        <h3 style="font-weight: 700; margin-bottom: 0.75rem;">Why LR Is Preferred</h3>
        <ul class="space-y-2">
            <li>Closer to physiologic electrolyte balance</li>
            <li>Helps limit hyperchloremic acidosis</li>
            <li>Standard starting crystalloid for large burns</li>
        </ul>
    </div>
    <div class="card" style="border-top: 4px solid var(--danger);">
        <h3 style="font-weight: 700; margin-bottom: 0.75rem;">When to Be Careful</h3>
        <ul class="space-y-2">
            <li>Avoid large-volume saline when possible</li>
            <li>Albumin is not the opening move in the first hours</li>
            <li>Warm the fluids and the room to avoid hypothermia</li>
        </ul>
    </div>
</div>
<div class="highlight-box info mt-6">
    <h4 style="font-weight: 700; margin-bottom: 0.5rem;"><i class="fas fa-info-circle"></i> Fluid Creep Reminder</h4>
    <p style="margin: 0;">Some centers consider colloid such as albumin later in the course to reduce escalating crystalloid requirements, but the initial bedside move is still crystalloid resuscitation and close titration.</p>
</div>
HTML,
        'pearl' => 'The right fluid matters, but the bigger win is titrating that fluid to physiology instead of blindly following a static number.',
    ],
    [
        'nav_title' => 'Parkland Formula',
        'title_html' => '<i class="fas fa-faucet text-indigo-200"></i> Parkland Formula',
        'subtitle' => 'A starting point, not the finish line',
        'heading_html' => '<i class="fas fa-equals"></i> 4 mL x kg x %TBSA',
        'content_html' => 'The Parkland formula estimates the first 24 hours of Lactated Ringer\'s for larger burns. Half of the calculated volume is given in the first 8 hours and the other half over the next 16 hours. The timing starts from the moment of injury, not the moment of arrival.',
        'flashcards' => [
            [
                'tone' => 'info',
                'front_eyebrow' => 'Formula',
                'front_title' => 'Parkland equation',
                'front_body' => 'Recall the full formula before you flip.',
                'back_eyebrow' => 'Answer',
                'back_title' => '4 mL x weight (kg) x %TBSA',
                'back_body' => 'Use this for the first 24 hours of initial crystalloid planning.',
            ],
            [
                'tone' => 'warning',
                'front_eyebrow' => 'Split',
                'front_title' => 'How is the 24-hour total divided?',
                'front_body' => 'The first window matters most.',
                'back_eyebrow' => 'Answer',
                'back_title' => '50% in first 8 hours, 50% in next 16',
                'back_body' => 'The clock starts at injury time, so delays before arrival matter.',
            ],
            [
                'tone' => 'danger',
                'front_eyebrow' => 'Common error',
                'front_title' => 'What is the usual timing mistake?',
                'front_body' => 'Think about when the clock starts.',
                'back_eyebrow' => 'Answer',
                'back_title' => 'Counting from arrival instead of injury',
                'back_body' => 'If the burn happened hours ago, the first-half window is already shrinking.',
            ],
        ],
        'pearl' => 'The Parkland formula helps you start resuscitation quickly, but hourly bedside reassessment determines whether you are truly resuscitating the patient.',
    ],
    [
        'nav_title' => 'Titration Targets',
        'title_html' => '<i class="fas fa-gauge-high text-green-200"></i> Fluid Titration',
        'subtitle' => 'Urine output is the bedside endpoint',
        'heading_html' => '<i class="fas fa-kidneys"></i> Adjust the Plan Hour by Hour',
        'content_html' => 'After the initial estimate, fluids should be adjusted to physiologic response. Urine output is the classic bedside target, with different goals for adults, children, and patients at risk of myoglobin-induced kidney injury.',
        'extra_html' => <<<'HTML'
<div class="grid-2 mt-6">
    <div class="card" style="border-left: 4px solid var(--success);">
        <h3 style="font-weight: 700; margin-bottom: 0.75rem;">Adult Goal</h3>
        <p style="font-size: 1.8rem; font-weight: 800; color: var(--success-dark);">0.5 mL/kg/hr</p>
        <p>Usually translates to about 30 to 50 mL per hour in many adults.</p>
    </div>
    <div class="card" style="border-left: 4px solid var(--info);">
        <h3 style="font-weight: 700; margin-bottom: 0.75rem;">Pediatric Goal</h3>
        <p style="font-size: 1.8rem; font-weight: 800; color: var(--info-dark);">1.0 mL/kg/hr</p>
        <p>Children have smaller reserves and need tighter monitoring.</p>
    </div>
</div>
<div class="highlight-box danger mt-6">
    <h4 style="font-weight: 700; margin-bottom: 0.5rem;"><i class="fas fa-triangle-exclamation"></i> Myoglobinuria Warning</h4>
    <p style="margin: 0;">If urine is red or rhabdomyolysis is suspected, raise the target toward 1.0 to 1.5 mL/kg/hr to protect the kidneys.</p>
</div>
<div class="bmx-lab mt-6" data-bmx-fluid-root>
    <div class="bmx-lab__intro">
        <span class="bmx-lab__eyebrow">Restore the fluid-adjustment drill</span>
        <h3>Choose the bedside response and see what to do next</h3>
        <p>The formula starts the resuscitation. Urine output and evolving physiology decide whether it is still the right rate.</p>
    </div>
    <div class="bmx-chip-grid">
        <button type="button" class="bmx-chip is-active" data-key="low">
            <span class="bmx-chip__title">Low urine output</span>
            <span class="bmx-chip__meta">The patient may still be under-resuscitated</span>
        </button>
        <button type="button" class="bmx-chip" data-key="high">
            <span class="bmx-chip__title">High urine output</span>
            <span class="bmx-chip__meta">Risk of fluid creep</span>
        </button>
        <button type="button" class="bmx-chip" data-key="rhabdo">
            <span class="bmx-chip__title">Rhabdomyolysis concern</span>
            <span class="bmx-chip__meta">Electrical or deep muscle injury</span>
        </button>
        <button type="button" class="bmx-chip" data-key="peds">
            <span class="bmx-chip__title">Pediatric burn</span>
            <span class="bmx-chip__meta">Different reserve, tighter goals</span>
        </button>
    </div>
    <div class="bmx-panel">
        <div class="bmx-panel__eyebrow" data-role="eyebrow">Fluid adjustment branch</div>
        <h3 data-role="title">Low urine output</h3>
        <p data-role="body">This often means the patient is still under-resuscitated, but the answer is to reassess the whole physiology before simply opening the fluid wide.</p>
        <div class="bmx-panel__grid">
            <div class="bmx-panel__fact">
                <span data-role="signal_label">What matters</span>
                <p data-role="signal">Check trend, perfusion, burn timing, IV function, and whether the estimated TBSA was wrong.</p>
            </div>
            <div class="bmx-panel__fact">
                <span data-role="move_label">Best next move</span>
                <p data-role="move">Increase fluids thoughtfully while reassessing perfusion, mental status, and other shock clues.</p>
            </div>
        </div>
    </div>
</div>
HTML,
        'pearl' => 'If the urine output is wrong, the answer is usually to reassess the patient and the fluid plan, not to trust the original formula more.',
    ],
    [
        'nav_title' => 'Initial Wound Care',
        'title_html' => '<i class="fas fa-bandage text-pink-200"></i> Initial Wound Care',
        'subtitle' => 'Clean, cover, and prevent secondary harm',
        'heading_html' => '<i class="fas fa-shield-heart"></i> Early Wound Principles',
        'content_html' => 'The first wound-care goals are to stop ongoing injury, protect viable tissue, reduce contamination, and avoid hypothermia. This is a controlled practical sequence, not a race to apply every topical product.',
        'extra_html' => <<<'HTML'
<div class="space-y-4 mt-6">
    <div class="card"><h3 style="font-weight: 700;">1. Stop the burning process</h3><p>Remove hot clothing and jewelry. For chemical burns, brush off powders first, then irrigate generously.</p></div>
    <div class="card"><h3 style="font-weight: 700;">2. Debride selectively</h3><p>Remove loose necrotic tissue and consider de-roofing large or mobility-limiting blisters.</p></div>
    <div class="card"><h3 style="font-weight: 700;">3. Apply appropriate topical coverage</h3><p>Choose simple, appropriate wound coverage. Avoid face-staining or allergenic topicals when they are a poor fit.</p></div>
    <div class="card"><h3 style="font-weight: 700;">4. Guard temperature</h3><p>Large wet dressings and cold rooms worsen hypothermia fast. Warm the patient while treating the wound.</p></div>
</div>
HTML,
        'pearl' => 'Large burns can become colder and sicker during wound care if the team forgets heat conservation.',
    ],
    [
        'nav_title' => 'Escharotomy',
        'title_html' => '<i class="fas fa-scalpel text-slate-100"></i> Escharotomy',
        'subtitle' => 'Releasing the tourniquet effect',
        'heading_html' => '<i class="fas fa-hand-paper"></i> Circumferential Full-Thickness Burns Can Strangle Perfusion',
        'content_html' => 'A circumferential full-thickness burn forms rigid eschar that cannot expand as underlying edema develops. The result can be distal ischemia, loss of pulses, worsening pain, cyanosis, or restricted chest wall expansion depending on the location.',
        'extra_html' => <<<'HTML'
<div class="grid-2 mt-6">
    <div class="card">
        <h3 style="font-weight: 700; margin-bottom: 0.75rem;">Clues to Ischemia</h3>
        <ul class="space-y-2">
            <li>Pallor or cyanosis</li>
            <li>Paresthesia or escalating pain</li>
            <li>Diminishing or absent distal pulses</li>
            <li>Reduced ventilation with circumferential chest burns</li>
        </ul>
    </div>
    <div class="card">
        <h3 style="font-weight: 700; margin-bottom: 0.75rem;">Emergency Action</h3>
        <p>Escharotomy releases the rigid eschar to restore perfusion or chest wall compliance. This is different from fasciotomy, which addresses deeper compartment pathology.</p>
    </div>
</div>
HTML,
        'pearl' => 'Absent pulses are a late sign. Do not wait for profound ischemia before escalating a circumferential full-thickness burn.',
    ],
    [
        'nav_title' => 'Chemical Burns',
        'title_html' => '<i class="fas fa-flask-vial text-lime-200"></i> Chemical Burns',
        'subtitle' => 'Acids, alkalis, and decontamination',
        'heading_html' => '<i class="fas fa-droplets"></i> Irrigation Comes Before Debate',
        'content_html' => 'Chemical burns continue to cause injury until the agent is removed. Alkalis usually penetrate more deeply than acids because they produce liquefaction necrosis, while acids more often create coagulation necrosis with a surface barrier.',
        'extra_html' => <<<'HTML'
<div class="grid-2 mt-6">
    <div class="card" style="border-top: 4px solid var(--warning);">
        <h3 style="font-weight: 700; margin-bottom: 0.75rem;">Acids</h3>
        <p>Cause coagulation necrosis, which may limit deeper penetration but still causes major injury.</p>
    </div>
    <div class="card" style="border-top: 4px solid var(--danger);">
        <h3 style="font-weight: 700; margin-bottom: 0.75rem;">Alkalis</h3>
        <p>Cause liquefaction necrosis and often travel deeper, making them especially dangerous.</p>
    </div>
</div>
<div class="highlight-box info mt-6">
    <h4 style="font-weight: 700; margin-bottom: 0.5rem;"><i class="fas fa-water"></i> Immediate Action</h4>
    <p style="margin: 0;">Brush off dry powder first, then irrigate copiously for at least 20 to 30 minutes. Do not try to neutralize the chemical because that can generate more heat.</p>
</div>
HTML,
        'pearl' => 'In chemical burns, time spent not irrigating is time the burn is still growing.',
    ],
    [
        'nav_title' => 'Electrical Burns',
        'title_html' => '<i class="fas fa-bolt text-yellow-200"></i> Electrical Burns',
        'subtitle' => 'The injury is often deeper than it looks',
        'heading_html' => '<i class="fas fa-mountain"></i> The Iceberg Effect',
        'content_html' => 'Electrical burns often show small external wounds while causing extensive internal muscle, nerve, and vascular injury. They are high-risk not only because of tissue destruction but also because of arrhythmias and rhabdomyolysis.',
        'extra_html' => <<<'HTML'
<div class="grid-2 mt-6">
    <div class="card">
        <h3 style="font-weight: 700; margin-bottom: 0.75rem;">Cardiac Risk</h3>
        <p>Electrical exposure can trigger ventricular fibrillation, asystole, or other rhythm disturbances. ECG monitoring is essential.</p>
    </div>
    <div class="card">
        <h3 style="font-weight: 700; margin-bottom: 0.75rem;">Renal Risk</h3>
        <p>Muscle destruction releases myoglobin, which can injure the kidneys and drive the need for more aggressive fluid targets.</p>
    </div>
</div>
HTML,
        'pearl' => 'When the skin findings look small after an electrical injury, assume the true injury burden may still be large.',
    ],
    [
        'nav_title' => 'Pediatric Burns',
        'title_html' => '<i class="fas fa-child-reaching text-cyan-200"></i> Pediatric Considerations',
        'subtitle' => 'Children are not just small adults',
        'heading_html' => '<i class="fas fa-baby"></i> Surface Area, Heat Loss, and Safety',
        'content_html' => 'Children have different body proportions, smaller reserves, and faster heat loss. Their TBSA estimation and resuscitation priorities must reflect those differences. Pediatric burns also demand a deliberate non-accidental trauma screen when the story or pattern is concerning.',
        'extra_html' => <<<'HTML'
<div class="grid-2 mt-6">
    <div class="card">
        <h3 style="font-weight: 700; margin-bottom: 0.75rem;">Modified Surface Area</h3>
        <ul class="space-y-2">
            <li>Head accounts for a larger percentage than in adults</li>
            <li>Leg percentages are smaller in younger children</li>
            <li>Maintenance fluids and glucose concerns matter more</li>
        </ul>
    </div>
    <div class="card">
        <h3 style="font-weight: 700; margin-bottom: 0.75rem;">Red Flags for Abuse</h3>
        <ul class="space-y-2">
            <li>Sharply demarcated immersion patterns</li>
            <li>Stocking or glove distribution</li>
            <li>Cigarette burns</li>
            <li>History that does not match the injury</li>
        </ul>
    </div>
</div>
HTML,
        'pearl' => 'Pediatric burn care is resuscitation plus safeguarding. Both parts matter.',
    ],
    [
        'nav_title' => 'Pain and Sedation',
        'title_html' => '<i class="fas fa-pills text-purple-200"></i> Pain Management',
        'subtitle' => 'A humanitarian and physiologic priority',
        'heading_html' => '<i class="fas fa-hand-holding-medical"></i> Treat Pain Early and Reassess Often',
        'content_html' => 'Burns are intensely painful, and uncontrolled pain worsens stress physiology. Analgesia should be titrated in small IV doses with continuous reassessment, especially in unstable or shocked patients where IM absorption is unreliable.',
        'extra_html' => <<<'HTML'
<div class="grid-3 mt-6">
    <div class="card">
        <h3 style="font-weight: 700; margin-bottom: 0.75rem;">Opioids</h3>
        <p>IV fentanyl or morphine are common choices for acute burn pain.</p>
    </div>
    <div class="card">
        <h3 style="font-weight: 700; margin-bottom: 0.75rem;">Ketamine</h3>
        <p>Excellent for painful procedures and often preserves respiratory drive.</p>
    </div>
    <div class="card">
        <h3 style="font-weight: 700; margin-bottom: 0.75rem;">Adjuncts</h3>
        <p>Anxiolysis and good communication reduce distress and improve cooperation during wound care.</p>
    </div>
</div>
HTML,
        'pearl' => 'The correct dose is the dose that relieves pain safely after repeated reassessment, not the largest dose you can remember.',
    ],
    [
        'nav_title' => 'Burn Center Transfer',
        'title_html' => '<i class="fas fa-ambulance text-orange-200"></i> Transfer Criteria',
        'subtitle' => 'Know when to call the burn center',
        'heading_html' => '<i class="fas fa-phone-volume"></i> Referral Triggers You Should Not Miss',
        'content_html' => 'Burn-center transfer decisions should happen early. Large TBSA, full-thickness burns, inhalation injury, electrical or chemical mechanisms, critical anatomy, major comorbidity, and pediatric resource limitations all push the patient toward specialty care.',
        'extra_html' => <<<'HTML'
<div class="card mt-6">
    <h3 style="font-weight: 700; margin-bottom: 1rem;">Common Burn-Center Referral Triggers</h3>
    <div class="grid-2">
        <ul class="space-y-2">
            <li>Partial-thickness burns greater than 10% TBSA</li>
            <li>Any full-thickness burn</li>
            <li>Face, hands, feet, genitalia, perineum, or major joints</li>
            <li>Inhalation injury</li>
        </ul>
        <ul class="space-y-2">
            <li>Electrical or lightning burns</li>
            <li>Chemical burns</li>
            <li>Significant comorbid disease or associated trauma</li>
            <li>Children when local resources are limited</li>
        </ul>
    </div>
</div>
HTML,
        'pearl' => 'Calling the burn center early is part of resuscitation, not an afterthought after the work is done.',
    ],
];

$quizData = [
    [
        'q' => 'What is the zone of stasis in burn injury?',
        'opts' => [
            'A' => 'The area of irreversible central necrosis',
            'B' => 'The salvageable ischemic zone around the central injury',
            'C' => 'The unaffected skin surrounding the burn',
            'D' => 'The infected wound margin',
        ],
        'ans' => 'B',
        'exp' => 'The zone of stasis contains ischemic but potentially viable tissue that can recover with proper resuscitation and perfusion support.',
    ],
    [
        'q' => 'Which burn depth is classically associated with blisters and severe pain?',
        'opts' => [
            'A' => 'First-degree superficial burn',
            'B' => 'Second-degree partial-thickness burn',
            'C' => 'Third-degree full-thickness burn',
            'D' => 'Fourth-degree deep tissue burn',
        ],
        'ans' => 'B',
        'exp' => 'Partial-thickness burns involve the dermis, so blisters and severe pain are common findings.',
    ],
    [
        'q' => 'An adult has burns involving the entire left arm and the anterior torso. What is the estimated TBSA?',
        'opts' => [
            'A' => '18%',
            'B' => '27%',
            'C' => '36%',
            'D' => '9%',
        ],
        'ans' => 'B',
        'exp' => 'One entire arm is 9% and the anterior torso is 18%, for a total of 27% TBSA.',
    ],
    [
        'q' => 'Using the Parkland formula, how much fluid should a 100 kg patient with a 50% TBSA burn receive in the first 8 hours?',
        'opts' => [
            'A' => '20,000 mL',
            'B' => '10,000 mL',
            'C' => '5,000 mL',
            'D' => '2,000 mL',
        ],
        'ans' => 'B',
        'exp' => 'Total 24-hour volume is 4 x 100 x 50 = 20,000 mL. Half, or 10,000 mL, is given in the first 8 hours from the time of injury.',
    ],
    [
        'q' => 'A fire victim has soot in the nares and a hoarse voice. What is the priority action?',
        'opts' => [
            'A' => 'Apply topical antimicrobials',
            'B' => 'Secure the airway early',
            'C' => 'Wait for pulse oximetry to worsen',
            'D' => 'Treat pain first and reassess later',
        ],
        'ans' => 'B',
        'exp' => 'These are classic warning signs for inhalation injury and evolving upper airway edema. Early controlled airway management is the safer move.',
    ],
    [
        'q' => 'What is the correct emergency treatment for a circumferential full-thickness burn that is producing distal ischemia?',
        'opts' => [
            'A' => 'Fasciotomy',
            'B' => 'Escharotomy',
            'C' => 'Elevation alone',
            'D' => 'Mannitol infusion',
        ],
        'ans' => 'B',
        'exp' => 'Escharotomy releases the rigid burned tissue that is acting like a tourniquet. Fasciotomy addresses deeper compartment pathology.',
    ],
];

$courseConfig = [
    'title' => 'Burn Management',
    'subtitle' => 'Assessment, TBSA, Inhalation Injury, and Fluid Resuscitation',
    'author' => 'AAliMD',
    'year' => '2026',
    'theme' => 'theme-burns.css',
    'estimated_minutes' => 22,
    'inline_style' => <<<'CSS'
.bmx-lab {
    display: grid;
    gap: 1rem;
}

.bmx-lab__intro {
    padding: 1rem 1.1rem;
    border-radius: 1.15rem;
    border: 1px solid rgba(245, 158, 11, 0.18);
    background: linear-gradient(135deg, rgba(245, 158, 11, 0.08), rgba(249, 115, 22, 0.08));
}

.bmx-lab__eyebrow,
.bmx-panel__eyebrow {
    display: inline-flex;
    font-size: 0.72rem;
    font-weight: 800;
    letter-spacing: 0.14em;
    text-transform: uppercase;
    color: var(--warning-dark);
    margin-bottom: 0.5rem;
}

.bmx-lab__intro h3,
.bmx-panel h3 {
    margin: 0 0 0.45rem;
    font-size: 1.08rem;
    font-weight: 800;
    color: var(--text-main);
}

.bmx-lab__intro p,
.bmx-panel p {
    margin: 0;
    color: var(--text-muted);
    line-height: 1.6;
}

.bmx-chip-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(170px, 1fr));
    gap: 0.85rem;
}

.bmx-chip {
    appearance: none;
    border: 1px solid rgba(245, 158, 11, 0.18);
    border-radius: 1.05rem;
    padding: 0.95rem 1rem;
    text-align: left;
    cursor: pointer;
    color: var(--text-main);
    background: linear-gradient(180deg, rgba(255, 255, 255, 0.96), rgba(255, 247, 237, 0.96));
    box-shadow: 0 18px 34px rgba(15, 23, 42, 0.06);
    transition: transform 160ms ease, box-shadow 160ms ease, border-color 160ms ease, background 160ms ease;
}

.bmx-chip:hover,
.bmx-chip:focus-visible {
    transform: translateY(-1px);
    border-color: rgba(249, 115, 22, 0.42);
    box-shadow: 0 20px 36px rgba(249, 115, 22, 0.14);
    outline: none;
}

.bmx-chip.is-active {
    border-color: rgba(234, 88, 12, 0.72);
    background: linear-gradient(180deg, rgba(254, 243, 199, 0.92), rgba(255, 237, 213, 0.92));
}

.bmx-chip__title {
    display: block;
    font-size: 0.98rem;
    font-weight: 800;
    margin-bottom: 0.35rem;
}

.bmx-chip__meta {
    display: block;
    font-size: 0.83rem;
    color: var(--text-muted);
}

.bmx-panel {
    border-radius: 1.15rem;
    border: 1px solid rgba(148, 163, 184, 0.18);
    background: linear-gradient(160deg, rgba(255, 255, 255, 0.96), rgba(255, 251, 235, 0.96));
    padding: 1.1rem 1.15rem;
}

.bmx-panel__grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
    gap: 0.8rem;
    margin-top: 1rem;
}

.bmx-panel__fact {
    padding: 0.9rem 0.95rem;
    border-radius: 0.95rem;
    background: rgba(255, 255, 255, 0.78);
    border: 1px solid rgba(148, 163, 184, 0.18);
}

.bmx-panel__fact span {
    display: block;
    font-size: 0.72rem;
    font-weight: 800;
    letter-spacing: 0.12em;
    text-transform: uppercase;
    color: var(--text-muted);
    margin-bottom: 0.45rem;
}

/* Dark mode — interactive lab readability */
:is(html[data-theme="dark"], html.dark-mode, body.dark-mode, .dark-mode) .bmx-lab__intro,
:is(html[data-theme="dark"], html.dark-mode, body.dark-mode, .dark-mode) .bmx-panel,
:is(html[data-theme="dark"], html.dark-mode, body.dark-mode, .dark-mode) .bmx-panel__fact,
:is(html[data-theme="dark"], html.dark-mode, body.dark-mode, .dark-mode) .bmx-chip {
    background: #1e293b !important;
    background-image: none !important;
    border-color: #475569 !important;
    color: #f1f5f9 !important;
    box-shadow: 0 12px 28px -20px rgba(0, 0, 0, 0.55) !important;
}

:is(html[data-theme="dark"], html.dark-mode, body.dark-mode, .dark-mode) .bmx-lab__intro h3,
:is(html[data-theme="dark"], html.dark-mode, body.dark-mode, .dark-mode) .bmx-panel h3,
:is(html[data-theme="dark"], html.dark-mode, body.dark-mode, .dark-mode) .bmx-chip__title {
    color: #f8fafc !important;
}

:is(html[data-theme="dark"], html.dark-mode, body.dark-mode, .dark-mode) .bmx-lab__intro p,
:is(html[data-theme="dark"], html.dark-mode, body.dark-mode, .dark-mode) .bmx-panel p,
:is(html[data-theme="dark"], html.dark-mode, body.dark-mode, .dark-mode) .bmx-chip__meta,
:is(html[data-theme="dark"], html.dark-mode, body.dark-mode, .dark-mode) .bmx-panel__fact p,
:is(html[data-theme="dark"], html.dark-mode, body.dark-mode, .dark-mode) .bmx-panel__fact span {
    color: #cbd5e1 !important;
}

:is(html[data-theme="dark"], html.dark-mode, body.dark-mode, .dark-mode) .bmx-lab__eyebrow,
:is(html[data-theme="dark"], html.dark-mode, body.dark-mode, .dark-mode) .bmx-panel__eyebrow {
    color: #fbbf24 !important;
}

:is(html[data-theme="dark"], html.dark-mode, body.dark-mode, .dark-mode) .bmx-chip.is-active {
    background: #1e3a5f !important;
    background-image: none !important;
    border-color: #60a5fa !important;
    color: #f8fafc !important;
}

:is(html[data-theme="dark"], html.dark-mode, body.dark-mode, .dark-mode) .bmx-chip.is-active .bmx-chip__title,
:is(html[data-theme="dark"], html.dark-mode, body.dark-mode, .dark-mode) .bmx-chip.is-active .bmx-chip__meta {
    color: #f1f5f9 !important;
}

:is(html[data-theme="dark"], html.dark-mode, body.dark-mode, .dark-mode) .bmx-chip:hover,
:is(html[data-theme="dark"], html.dark-mode, body.dark-mode, .dark-mode) .bmx-chip:focus-visible {
    border-color: #93c5fd !important;
    background: #273549 !important;
}

CSS,
    'inline_script' => <<<'JS'
(() => {
    const transferData = {
        minor: {
            eyebrow: 'Burn transfer branch',
            title: 'Minor pattern',
            body: 'Smaller burns outside critical areas may be managed locally when pain control, wound care, and follow-up are reliable.',
            signalLabel: 'What matters',
            signal: 'Minor TBSA alone is not enough; anatomy, depth, age, and social follow-up still matter.',
            moveLabel: 'Best next move',
            move: 'Treat locally only if the patient is otherwise stable and the wound-care plan is realistic.'
        },
        moderate: {
            eyebrow: 'Burn transfer branch',
            title: 'Moderate pattern',
            body: 'These patients often need admission, monitoring, and repeated reassessment even if they do not obviously need a burn center yet.',
            signalLabel: 'What matters',
            signal: 'Physiology and pain burden are large enough that outpatient care is often too optimistic.',
            moveLabel: 'Best next move',
            move: 'Admit, reassess frequently, and keep specialist consultation in the conversation if the picture worsens.'
        },
        major: {
            eyebrow: 'Burn transfer branch',
            title: 'Major burn',
            body: 'Large TBSA, full-thickness injury, inhalation injury, or major shock physiology should push the case rapidly toward a burn-center pathway.',
            signalLabel: 'What matters',
            signal: 'Waiting until the patient looks even sicker does not improve the transfer decision.',
            moveLabel: 'Best next move',
            move: 'Call the burn center early while airway, fluids, warming, and analgesia continue.'
        },
        special: {
            eyebrow: 'Burn transfer branch',
            title: 'Critical anatomy or mechanism',
            body: 'Face, hands, feet, genitalia, major joints, electrical burns, chemical burns, or inhalation injury can all make a seemingly modest TBSA a specialty-care burn.',
            signalLabel: 'What matters',
            signal: 'Mechanism and location can outrank surface area in disposition.',
            moveLabel: 'Best next move',
            move: 'Escalate earlier rather than later when the burn threatens function, airway, or deep tissue.'
        }
    };

    const fluidData = {
        low: {
            eyebrow: 'Fluid adjustment branch',
            title: 'Low urine output',
            body: 'This often means the patient is still under-resuscitated, but the answer is to reassess the whole physiology before simply opening the fluid wide.',
            signalLabel: 'What matters',
            signal: 'Check trend, perfusion, burn timing, IV function, and whether the estimated TBSA was wrong.',
            moveLabel: 'Best next move',
            move: 'Increase fluids thoughtfully while reassessing perfusion, mental status, and other shock clues.'
        },
        high: {
            eyebrow: 'Fluid adjustment branch',
            title: 'High urine output',
            body: 'When urine output is running above target, the patient may be sliding into fluid creep rather than benefiting from it.',
            signalLabel: 'What matters',
            signal: 'Too much fluid worsens edema, airway burden, and compartment problems.',
            moveLabel: 'Best next move',
            move: 'Ease the rate down in a controlled way and continue frequent reassessment rather than letting the formula keep running unchecked.'
        },
        rhabdo: {
            eyebrow: 'Fluid adjustment branch',
            title: 'Rhabdomyolysis concern',
            body: 'Electrical injury or deep muscle damage changes the kidney-protection target and often justifies a higher urine-output goal.',
            signalLabel: 'What matters',
            signal: 'Red or dark urine means the kidney target is different from the standard adult burn target.',
            moveLabel: 'Best next move',
            move: 'Push the urine-output goal upward and keep monitoring for worsening muscle injury and kidney stress.'
        },
        peds: {
            eyebrow: 'Fluid adjustment branch',
            title: 'Pediatric burn',
            body: 'Children lose reserve quickly, cool quickly, and need tighter urine-output targets plus closer monitoring than adults.',
            signalLabel: 'What matters',
            signal: 'The pediatric endpoint is not the adult number with a smaller bag.',
            moveLabel: 'Best next move',
            move: 'Use pediatric targets and reassess temperature, glucose, and perfusion aggressively while titrating fluids.'
        }
    };

    function bindBmxLab(selector, data) {
        document.querySelectorAll(selector).forEach((root) => {
            const chips = Array.from(root.querySelectorAll('.bmx-chip'));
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

    bindBmxLab('[data-bmx-transfer-root]', transferData);
    bindBmxLab('[data-bmx-fluid-root]', fluidData);
})();
JS,
    'hero' => [
        'icon' => 'fas fa-fire',
        'section_icon' => 'fas fa-shield-heart',
        'headline' => 'High-Stakes Burn Care for the First Emergency Department Hours',
        'body_html' => 'Severe burns trigger shock, airway risk, heat loss, and difficult transfer decisions all at once. This module focuses on the first emergency department priorities: classify the burn correctly, estimate TBSA accurately, secure the airway early when inhalation injury is likely, and use fluid resuscitation as a monitored physiologic intervention rather than a memorized formula alone.',
        'stats' => [
            ['icon' => 'fas fa-book-open', 'title' => count($burnSlides) . ' Learning Slides', 'text' => 'Burn depth, inhalation injury, TBSA, fluids, wound care, and transfer'],
            ['icon' => 'fas fa-brain', 'title' => count($quizData) . ' Quiz Questions', 'text' => 'Rapid retention check before completion'],
            ['icon' => 'fas fa-faucet', 'title' => 'Resuscitation Focus', 'text' => 'Built around airway risk, shock physiology, and urine-output guided fluids'],
        ],
        'callout_icon' => 'fas fa-triangle-exclamation',
        'callout_title' => 'Core ED Theme',
        'callout_tone' => 'warning',
        'callout_body_html' => 'Burn patients do not fail because the team forgot the formula. They fail because airway, perfusion, temperature control, and transfer decisions drift out of focus during the first hours.',
    ],
    'objectives' => [
        [
            'title' => 'Knowledge Goals',
            'icon' => 'fas fa-lightbulb',
            'tone' => 'warning',
            'items' => [
                'Distinguish burn depth, burn severity, and TBSA methods accurately',
                'Recognize inhalation injury, carbon monoxide toxicity, and burn shock early',
                'Understand the role and limits of the Parkland formula',
            ],
        ],
        [
            'title' => 'Practice Goals',
            'icon' => 'fas fa-user-doctor',
            'tone' => 'success',
            'items' => [
                'Run an ABCDE-based first assessment for major burns',
                'Titrate fluid resuscitation to urine output and bedside physiology',
                'Identify when wound care, escharotomy, or burn-center transfer cannot wait',
            ],
        ],
    ],
    'slides' => $burnSlides,
    'summary' => [
        'core_points' => [
            'Protect the zone of stasis through early perfusion, warming, and disciplined reassessment',
            'Secure the airway early when inhalation injury is likely instead of waiting for overt failure',
            'Use TBSA and the Parkland formula to start resuscitation, then titrate to urine output and clinical response',
            'Chemical, electrical, pediatric, and circumferential burns each change the algorithm',
        ],
        'pearl_points' => [
            'Do not include first-degree erythema in resuscitation TBSA',
            'A normal pulse oximeter does not rule out carbon monoxide toxicity',
            'Absent pulses are a late sign in circumferential full-thickness injury',
            'Calling the burn center early is part of good resuscitation care',
        ],
        'callout_html' => 'Use the six-question quiz to lock in the airway, TBSA, and fluid-resuscitation decisions that matter most in the first hours.',
    ],
    'quiz' => $quizData,
    'references' => [
        [
            'title' => 'Primary Guidelines',
            'icon' => 'fas fa-file-medical',
            'tone' => 'primary',
            'items' => [
                [
                    'text' => 'American Burn Association educational resources',
                    'url' => 'https://ameriburn.org/',
                ],
                [
                    'text' => 'Advanced Burn Life Support principles overview',
                    'url' => 'https://ameriburn.org/education/abls-program/',
                ],

                [
                    'text' => 'American Burn Association: burn center referral criteria and fluid resuscitation principles',
                    'url' => 'https://ameriburn.org/resources/burncenterreferralcriteria/',
                ],
                [
                    'text' => 'ISBI Practice Guidelines for Burn Care (international consensus)',
                    'url' => 'https://pubmed.ncbi.nlm.nih.gov/27542628/',
                ],
                [
                    'text' => 'Parkland/modified fluid formulas and lactate Ringer preference in major burns',
                    'url' => 'https://pubmed.ncbi.nlm.nih.gov/27542628/',
                ]
            ],
        ],
    ],
    'completion_cards' => [
        [
            'icon' => 'fas fa-fire-extinguisher',
            'title' => 'Burn Recognition',
            'text' => 'You can now classify burn depth, estimate TBSA, and spot major-burn transfer triggers faster.',
        ],
        [
            'icon' => 'fas fa-lungs',
            'title' => 'Airway and Toxic Exposure',
            'text' => 'You have a cleaner decision pathway for inhalation injury and carbon monoxide exposure.',
        ],
        [
            'icon' => 'fas fa-droplet',
            'title' => 'Resuscitation Skills',
            'text' => 'You can start fluids quickly, then adjust them to urine output and bedside physiology.',
        ],
    ],
    'completion_message' => 'You have successfully completed the Burn Management course.',
];

require_once __DIR__ . '/../../includes/course_shell_renderer.php';
