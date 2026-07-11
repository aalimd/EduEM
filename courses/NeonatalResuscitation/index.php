<?php
/** @note PHP 8.4+ runtime target (EduBasic modernization) */
/**
 * Neonatal Resuscitation — AHA/AAP 2025-aligned shell course
 * Educational overview for ED / delivery-room decision-making.
 * Confirm local NRP protocol, drug concentrations, and team roles before practice change.
 * Evidence review: 2026-07 (AHA/AAP 2025 Neonatal Resuscitation Guidelines + NRP algorithm principles)
 */
$nrpSlides = [
    [
        'nav_title' => 'Preparation',
        'title_html' => '<i class="fas fa-baby text-sky-100"></i> Neonatal Resuscitation Starts Before The Baby Arrives',
        'subtitle' => '2025 guidance: anticipation, checklist, briefing, and a dedicated newborn clinician',
        'heading_html' => '<i class="fas fa-people-group"></i> Every birth needs readiness — high-risk births need a prepared team',
        'content_html' => 'The 2025 AHA/AAP neonatal guidelines emphasize the Newborn Chain of Care from prenatal prevention through recovery. At least one trained person whose only responsibility is the newborn should attend every birth. Use a risk assessment, equipment checklist, and pre-birth briefing (roles, expected interventions, cord plan). Know gestational age, multiple gestation, amniotic fluid concerns, maternal conditions, and whether advanced airway or vascular access may be needed.',
        'extra_html' => <<<'HTML'
<div class="grid-3 mt-6">
    <div class="icon-card"><i class="fas fa-clipboard-check"></i><h3>Checklist</h3><p>Warmer, ventilation devices, suction, oxygen blender, pulse oximeter, ECG capability, UVC/IO kit, epinephrine drawn and labeled.</p></div>
    <div class="icon-card"><i class="fas fa-user-nurse"></i><h3>Roles</h3><p>Leader, airway/ventilation, HR/time keeper, access/medications, family communicator when staffing allows.</p></div>
    <div class="icon-card"><i class="fas fa-temperature-high"></i><h3>Thermoregulation</h3><p>Target core temperature 36.5–37.5 °C. Hypothermia and hyperthermia both worsen outcomes.</p></div>
</div>
HTML,
        'flashcards' => [[
            'tone' => 'primary',
            'front_eyebrow' => '2025 message',
            'front_title' => 'Minimum staffing for every birth?',
            'front_body' => 'What is the dedicated-person rule?',
            'back_eyebrow' => 'Answer',
            'back_title' => '≥1 trained person whose only job is the newborn',
            'back_body' => 'High-risk births need a full advanced team briefed before delivery.',
        ]],
        'pearl' => 'Equipment confusion is a clinical failure mode — checklists prevent it.',
    ],
    [
        'nav_title' => 'Cord Management',
        'title_html' => '<i class="fas fa-link text-rose-100"></i> Deferred Cord Clamping Is Part Of Transition Care',
        'subtitle' => 'Most vigorous newborns: defer clamping ≥60 seconds when feasible',
        'heading_html' => '<i class="fas fa-clock"></i> Plan the cord strategy with obstetrics before the baby is out',
        'content_html' => 'For term and preterm infants who do not need immediate resuscitation, deferred (delayed) cord clamping for at least 60 seconds is beneficial versus immediate clamping. Initial steps such as drying and stimulation can often proceed with the cord intact. Intact cord milking may be considered in selected nonvigorous late-preterm/term scenarios per guideline context, but should not be used as a routine substitute for deferred clamping in vigorous infants, and intact milking is not recommended under 28 weeks because of IVH risk. If immediate resuscitation is required, prioritize airway/ventilation — local protocols guide cord timing during rescue.',
        'flashcards' => [[
            'tone' => 'info',
            'front_eyebrow' => 'Cord',
            'front_title' => 'Minimum deferred clamp time for most non-resuscitation newborns?',
            'front_body' => '30 seconds or ≥60 seconds?',
            'back_eyebrow' => 'Answer',
            'back_title' => 'At least 60 seconds',
            'back_body' => '2025 guidance supports deferred clamping ≥60 s when the infant does not need immediate resuscitation.',
        ]],
        'pearl' => 'Deferred cord clamping is a transition intervention — coordinate it; do not invent it mid-code.',
    ],
    [
        'nav_title' => 'Initial Assessment',
        'title_html' => '<i class="fas fa-clipboard-list text-indigo-100"></i> Term? Tone? Breathing Or Crying?',
        'subtitle' => 'Most babies need only facilitation of normal transition',
        'heading_html' => '<i class="fas fa-list-check"></i> Three questions sort routine care from active support',
        'content_html' => 'Open with: Is the baby term? Does the baby have good tone? Is the baby breathing or crying? A vigorous term newborn who is breathing/crying can often remain skin-to-skin with ongoing observation. Apnea, gasping, poor tone, or failed transition moves the infant to the radiant warmer for initial steps and possible PPV. About 5–10% of newborns need help to breathe; ~1% need advanced measures.',
        'extra_html' => <<<'HTML'
<div class="nrx-lab mt-6" data-nrx-vigor-root>
    <div class="nrx-lab__intro">
        <span class="nrx-lab__eyebrow">Opening assessment drill</span>
        <h3>Tap the bedside question you are asking out loud</h3>
        <p>The first branch is not abstract — it is term status, tone, and breathing.</p>
    </div>
    <div class="nrx-chip-grid">
        <button type="button" class="nrx-chip is-active" data-key="term"><span class="nrx-chip__title">Term?</span><span class="nrx-chip__meta">Transition reserve</span></button>
        <button type="button" class="nrx-chip" data-key="tone"><span class="nrx-chip__title">Tone?</span><span class="nrx-chip__meta">Vigorous vs depressed</span></button>
        <button type="button" class="nrx-chip" data-key="breathing"><span class="nrx-chip__title">Breathing?</span><span class="nrx-chip__meta">Cry, gasp, or apnea</span></button>
        <button type="button" class="nrx-chip" data-key="branch"><span class="nrx-chip__title">Decision</span><span class="nrx-chip__meta">Skin-to-skin vs warmer</span></button>
    </div>
    <div class="nrx-panel">
        <div class="nrx-panel__eyebrow" data-role="eyebrow">Initial assessment</div>
        <h3 data-role="title">Term?</h3>
        <p data-role="body">Term infants usually have more transition reserve, but any baby can need help. Prematurity raises risk for heat loss, respiratory failure, and advanced support.</p>
        <div class="nrx-panel__grid">
            <div class="nrx-panel__fact"><span data-role="signal_label">What the answer means</span><p data-role="signal">Preterm status should widen your preparation, not freeze decision-making.</p></div>
            <div class="nrx-panel__fact"><span data-role="move_label">Best next move</span><p data-role="move">If preterm or high risk, keep warmer adjuncts, blender, and advanced help immediately available.</p></div>
        </div>
    </div>
</div>
HTML,
        'pearl' => 'Say the branch aloud so the whole room moves together.',
    ],
    [
        'nav_title' => 'Initial Steps',
        'title_html' => '<i class="fas fa-hand-holding-medical text-cyan-100"></i> Warm, Position, Clear Only If Needed, Dry, Stimulate, Reassess',
        'subtitle' => 'Routine suctioning is not recommended — meconium or clear fluid',
        'heading_html' => '<i class="fas fa-ban"></i> 2025: no routine oral/nasal/ETT suctioning',
        'content_html' => 'Provide warmth (skin-to-skin when appropriate; radiant warmer and adjuncts for resuscitation/preterm). Position the airway (sniffing). Clear the mouth/nose only if secretions obstruct breathing or ventilation. Dry and stimulate; do not let prolonged rubbing delay PPV. Routine suctioning of vigorous or nonvigorous infants for meconium-stained fluid is not recommended and can delay ventilation. If ventilation fails corrective steps and obstruction is suspected (meconium, mucus, blood), targeted suction including tracheal suction may be needed.',
        'flashcards' => [[
            'tone' => 'warning',
            'front_eyebrow' => 'Suction',
            'front_title' => 'Routine deep suction for meconium?',
            'front_body' => 'Recommended or not?',
            'back_eyebrow' => 'Answer',
            'back_title' => 'Not routine',
            'back_body' => 'Suction when the airway appears obstructed or ventilation is ineffective after corrective steps — do not delay PPV for ritual suctioning.',
        ]],
        'pearl' => 'Wiping and selective suction beat automatic deep suction that steals time from breaths.',
    ],
    [
        'nav_title' => 'Golden Minute',
        'title_html' => '<i class="fas fa-stopwatch text-amber-100"></i> Start Effective Ventilation Fast When Transition Fails',
        'subtitle' => 'Apnea, gasping, or HR &lt; 100 after initial steps → assisted ventilation',
        'heading_html' => '<i class="fas fa-lungs"></i> Effective lung inflation is the priority in newborn resuscitation',
        'content_html' => 'If the infant is apneic, gasping, or has a heart rate below 100/min despite initial steps, begin positive-pressure ventilation promptly — ideally within the first minute of life when indicated. Judge success by rising heart rate and chest movement, not by theatrical speed. Delaying ventilation increases mortality risk.',
        'flashcards' => [[
            'tone' => 'danger',
            'front_eyebrow' => 'Core',
            'front_title' => 'Central life-saving intervention?',
            'front_body' => 'Epinephrine or ventilation?',
            'back_eyebrow' => 'Answer',
            'back_title' => 'Effective ventilation',
            'back_body' => 'Most newborn problems are ventilation failures before they are medication failures.',
        ]],
        'pearl' => 'A baby who is not ventilated effectively will not be rescued by compressions alone.',
    ],
    [
        'nav_title' => 'PPV &amp; Airway',
        'title_html' => '<i class="fas fa-mask-ventilator text-emerald-100"></i> Face Mask First; Fix Leak; Use LMA Or ETT When Needed',
        'subtitle' => 'HR rise is the primary marker of effective ventilation',
        'heading_html' => '<i class="fas fa-wave-square"></i> If HR stays &lt; 100 and is not rising, improve ventilation — often with an alternative airway',
        'content_html' => 'Start PPV with a face mask or, when appropriate, a laryngeal mask (supraglottic airway). Leak and obstruction are common with masks — correct them early. Visible chest movement and improving heart rate define effectiveness. If HR remains &lt; 100/min without improvement, place an alternative airway (laryngeal mask or endotracheal tube). For spontaneously breathing preterms with work of breathing or hypoxia, CPAP may help establish FRC. Use a cardiac monitor (ECG) when resuscitation progresses — it is faster/more accurate for HR than intermittent auscultation alone; pulse oximetry guides oxygen.',
        'micro_check' => [
            'tone' => 'danger',
            'eyebrow' => 'Critical branch',
            'title' => 'Persistent bradycardia on PPV',
            'prompt' => 'A newborn remains bradycardic after ventilation begins. What should the team think first?',
            'options' => [
                'A' => 'Give epinephrine immediately',
                'B' => 'Ventilation may still be ineffective — optimize (MR SOPA / advanced airway)',
                'C' => 'Heart rate does not matter in newborns',
                'D' => 'Skip to volume expansion only',
            ],
            'answer' => 'B',
            'explanation' => 'Persistent low HR after starting PPV usually means ventilation quality is still inadequate.',
            'success_message' => 'Correct — optimize ventilation first.',
            'failure_message' => 'In neonatal resuscitation, low HR after PPV points back to ventilation quality first.',
        ],
        'flashcards' => [[
            'tone' => 'success',
            'front_eyebrow' => 'PPV',
            'front_title' => 'Best real-time report card for breaths?',
            'front_body' => 'Color alone, or HR + chest movement?',
            'back_eyebrow' => 'Answer',
            'back_title' => 'Rising heart rate + chest movement',
            'back_body' => 'HR is the primary indicator of effective neonatal ventilation.',
        ]],
        'pearl' => 'The heart rate is the report card for your ventilation.',
    ],
    [
        'nav_title' => 'Oxygen Targets',
        'title_html' => '<i class="fas fa-percentage text-sky-100"></i> Start Low, Titrate To Preductal SpO₂ Targets',
        'subtitle' => 'Pulse oximetry guides oxygen — avoid both hypoxia and hyperoxia',
        'heading_html' => '<i class="fas fa-gauge"></i> Term ≈ 21% start; preterm often 21–30% (very preterm may need more)',
        'content_html' => 'Initiate ventilation with air (21% oxygen) in term and late-preterm infants. Preterm infants 32–35 weeks often start at 21–30% oxygen. Very preterm infants (&lt;32 weeks) may require higher initial oxygen (often 30% up to higher concentrations) to meet targets — titrate with pulse oximetry. Approximate preductal SpO₂ goals after birth: ~60–65% at 1 min, 65–70% at 2 min, 70–75% at 3 min, 75–80% at 4 min, 80–85% at 5 min, and 85–95% by 10 min. During chest compressions, use 100% oxygen.',
        'extra_html' => <<<'HTML'
<div class="card mt-6">
    <h3 style="font-weight:700;margin-bottom:0.75rem;"><i class="fas fa-table"></i> Preductal SpO₂ time targets (approximate NRP ranges)</h3>
    <ul class="space-y-1">
        <li><strong>1 min:</strong> 60–65% &nbsp;|&nbsp; <strong>2 min:</strong> 65–70% &nbsp;|&nbsp; <strong>3 min:</strong> 70–75%</li>
        <li><strong>4 min:</strong> 75–80% &nbsp;|&nbsp; <strong>5 min:</strong> 80–85% &nbsp;|&nbsp; <strong>10 min:</strong> 85–95%</li>
    </ul>
    <p style="margin:0.75rem 0 0;font-size:0.9rem;color:var(--text-secondary);">Place the oximeter on the right hand/wrist (preductal). Confirm blender/device settings with your local NRP card.</p>
</div>
HTML,
        'flashcards' => [[
            'tone' => 'info',
            'front_eyebrow' => 'Oxygen',
            'front_title' => 'Starting FiO₂ for a term baby on PPV?',
            'front_body' => '100% or 21%?',
            'back_eyebrow' => 'Answer',
            'back_title' => '21% (room air), then titrate',
            'back_body' => 'Start air in term/late preterm; use SpO₂ targets. Use 100% O₂ once compressions start.',
        ]],
        'pearl' => 'Oxygen is a drug — start rationally and titrate to SpO₂, not to habit.',
    ],
    [
        'nav_title' => 'MR SOPA',
        'title_html' => '<i class="fas fa-screwdriver-wrench text-violet-100"></i> MR SOPA: Ventilation Corrective Steps',
        'subtitle' => 'Use when chest movement is poor or HR is not rising',
        'heading_html' => '<i class="fas fa-toolbox"></i> Structured troubleshooting beats random pressure increases',
        'content_html' => 'When PPV fails to move the chest or raise the heart rate, run MR SOPA: Mask adjustment, Reposition airway, Suction mouth/nose if needed, Open mouth, Pressure increase, Alternative airway (LMA or ETT). The goal is effective ventilation within seconds, not perfect recitation. 2025 guidance stresses alternative airway when face-mask ventilation does not raise HR.',
        'extra_html' => <<<'HTML'
<div class="card mt-6" style="border-left: 4px solid var(--primary);">
    <h3 style="font-weight:700;margin-bottom:0.75rem;"><i class="fas fa-list-ol"></i> MR SOPA</h3>
    <ul class="space-y-2">
        <li><strong>M</strong> — Mask adjustment (seal)</li>
        <li><strong>R</strong> — Reposition airway (sniffing)</li>
        <li><strong>S</strong> — Suction mouth and nose if obstructed</li>
        <li><strong>O</strong> — Open mouth</li>
        <li><strong>P</strong> — Pressure increase</li>
        <li><strong>A</strong> — Alternative airway (laryngeal mask or endotracheal tube)</li>
    </ul>
</div>
<div class="nrx-lab mt-6" data-nrx-mrsopa-root>
    <div class="nrx-lab__intro">
        <span class="nrx-lab__eyebrow">Corrective-steps lab</span>
        <h3>Choose the MR SOPA step you are using</h3>
        <p>Each step exists to create real chest movement and a rising HR.</p>
    </div>
    <div class="nrx-chip-grid">
        <button type="button" class="nrx-chip is-active" data-key="mask"><span class="nrx-chip__title">M</span><span class="nrx-chip__meta">Mask</span></button>
        <button type="button" class="nrx-chip" data-key="reposition"><span class="nrx-chip__title">R</span><span class="nrx-chip__meta">Reposition</span></button>
        <button type="button" class="nrx-chip" data-key="suction"><span class="nrx-chip__title">S / O</span><span class="nrx-chip__meta">Suction / Open</span></button>
        <button type="button" class="nrx-chip" data-key="pressure"><span class="nrx-chip__title">P</span><span class="nrx-chip__meta">Pressure</span></button>
        <button type="button" class="nrx-chip" data-key="airway"><span class="nrx-chip__title">A</span><span class="nrx-chip__meta">Alt airway</span></button>
    </div>
    <div class="nrx-panel">
        <div class="nrx-panel__eyebrow" data-role="eyebrow">MR SOPA</div>
        <h3 data-role="title">Mask adjustment</h3>
        <p data-role="body">The fastest fix is often seal-related. Re-seat the mask before escalating blindly.</p>
        <div class="nrx-panel__grid">
            <div class="nrx-panel__fact"><span data-role="signal_label">Use this when</span><p data-role="signal">Poor chest rise with suspected leak or poor hand position.</p></div>
            <div class="nrx-panel__fact"><span data-role="move_label">Goal</span><p data-role="move">Visible chest movement before advancing the sequence.</p></div>
        </div>
    </div>
</div>
HTML,
        'pearl' => 'MR SOPA only counts if it ends in chest movement and a rising HR.',
    ],
    [
        'nav_title' => 'Compressions',
        'title_html' => '<i class="fas fa-heart-circle-bolt text-red-100"></i> Compressions If HR Remains &lt; 60 After Effective Ventilation',
        'subtitle' => 'Preferably after ventilation via an advanced airway',
        'heading_html' => '<i class="fas fa-hand-back-fist"></i> 3:1 ratio · 2-thumb encircling hands · 100% oxygen',
        'content_html' => 'Start chest compressions when the heart rate remains &lt; 60/min despite about 30 seconds of ventilation that moves the chest, preferably through an endotracheal tube or laryngeal mask (2025). Use the 2-thumb–encircling hands technique (preferred). Coordinate compressions and ventilations at a 3:1 ratio (~90 compressions and 30 ventilations per minute). Increase inspired oxygen to 100% during compressions. Reassess HR frequently (ECG preferred). Do not start compressions before ventilation is effective — respiratory bradycardia is the usual problem.',
        'flashcards' => [[
            'tone' => 'danger',
            'front_eyebrow' => 'Threshold',
            'front_title' => 'Compression HR threshold?',
            'front_body' => 'After effective ventilation…',
            'back_eyebrow' => 'Answer',
            'back_title' => 'HR remains &lt; 60/min',
            'back_body' => 'Then 3:1 compressions with 100% O₂, preferably with advanced airway ventilation.',
        ]],
        'pearl' => 'If ventilation is poor, compressions are a false escalation.',
    ],
    [
        'nav_title' => 'Access &amp; Epinephrine',
        'title_html' => '<i class="fas fa-syringe text-pink-100"></i> UVC Preferred · IO Acceptable · Epinephrine Late',
        'subtitle' => 'Give epi if HR stays &lt; 60 after compressions + effective ventilation',
        'heading_html' => '<i class="fas fa-vial"></i> Intravascular route first; ET epi only while gaining access',
        'content_html' => 'Establish intravascular access when medications or volume are needed. Umbilical venous catheter (UVC) is preferred; intraosseous (IO) access is acceptable if UVC is not feasible (2025). Give epinephrine if HR remains &lt; 60/min despite ~60 seconds of coordinated compressions with adequate ventilation. Prefer IV/IO (UVC) epinephrine; endotracheal dosing may be used temporarily while vascular access is obtained. Common educational dosing (confirm local NRP card/concentration): IV/IO epinephrine 0.01–0.03 mg/kg (often taught as 0.1–0.3 mL/kg of 0.1 mg/mL / 1:10,000 solution), repeated every 3–5 minutes as needed; ET doses are higher (commonly 0.05–0.1 mg/kg) and less reliable. Flush IV doses and keep ventilation/compressions high-quality.',
        'extra_html' => <<<'HTML'
<div class="grid-2 mt-6">
    <div class="card" style="border-left:4px solid var(--danger);">
        <h3 style="font-weight:700;margin-bottom:0.5rem;">Epinephrine cues</h3>
        <ul class="space-y-1">
            <li>Indication: HR &lt; 60 after effective vent + compressions</li>
            <li>Best route: UVC/IV (IO if needed)</li>
            <li>ET: bridge only while gaining access</li>
            <li>Repeat q3–5 min if HR still &lt; 60</li>
        </ul>
    </div>
    <div class="card" style="border-left:4px solid var(--warning);">
        <h3 style="font-weight:700;margin-bottom:0.5rem;">Volume expansion</h3>
        <ul class="space-y-1">
            <li>Use when blood loss known/suspected and no response to epi</li>
            <li>Isotonic crystalloid or blood — typically ~10 mL/kg educational bolus</li>
            <li>Think abruptio, previa, feto-maternal hemorrhage, cord rupture</li>
        </ul>
    </div>
</div>
<div class="nrx-lab mt-6" data-nrx-escalation-root>
    <div class="nrx-lab__intro">
        <span class="nrx-lab__eyebrow">Heart-rate escalation lab</span>
        <h3>Pick the HR branch and see the next move</h3>
    </div>
    <div class="nrx-chip-grid">
        <button type="button" class="nrx-chip is-active" data-key="routine"><span class="nrx-chip__title">HR ≥ 100</span><span class="nrx-chip__meta">Improving transition</span></button>
        <button type="button" class="nrx-chip" data-key="ppv"><span class="nrx-chip__title">HR &lt; 100</span><span class="nrx-chip__meta">Ventilate / optimize</span></button>
        <button type="button" class="nrx-chip" data-key="compressions"><span class="nrx-chip__title">HR &lt; 60 after PPV</span><span class="nrx-chip__meta">Compressions + 100% O₂</span></button>
        <button type="button" class="nrx-chip" data-key="epi"><span class="nrx-chip__title">HR still &lt; 60</span><span class="nrx-chip__meta">Epi + access + volume?</span></button>
    </div>
    <div class="nrx-panel">
        <div class="nrx-panel__eyebrow" data-role="eyebrow">Heart-rate branch</div>
        <h3 data-role="title">HR ≥ 100 with improving breathing</h3>
        <p data-role="body">Transition is improving. Continue thermal care, monitoring, and decide on routine vs post-resuscitation observation.</p>
        <div class="nrx-panel__grid">
            <div class="nrx-panel__fact"><span data-role="signal_label">What this means</span><p data-role="signal">Immediate rescue phase may be ending — do not abandon temperature and glucose vigilance.</p></div>
            <div class="nrx-panel__fact"><span data-role="move_label">Best next move</span><p data-role="move">Support transition; monitor; plan disposition with parent contact when stable.</p></div>
        </div>
    </div>
</div>
HTML,
        'flashcards' => [[
            'tone' => 'warning',
            'front_eyebrow' => 'Access',
            'front_title' => 'Preferred medication route in newborn code?',
            'front_body' => 'ET first forever, or UVC/IV (IO if needed)?',
            'back_eyebrow' => 'Answer',
            'back_title' => 'UVC/IV preferred; IO acceptable; ET temporary',
            'back_body' => '2025: intravascular epinephrine preferred; ET while obtaining access.',
        ]],
        'pearl' => 'Epinephrine is late rescue — not the opening act.',
    ],
    [
        'nav_title' => 'Special Situations',
        'title_html' => '<i class="fas fa-triangle-exclamation text-orange-100"></i> Preterm, Meconium, And Persistent Failure',
        'subtitle' => 'Same priorities — different risks and adjuncts',
        'heading_html' => '<i class="fas fa-baby-carriage"></i> Thermoregulation and airway obstruction matter disproportionately',
        'content_html' => 'Preterm infants lose heat rapidly — use radiant warmer, plastic wrap/bag with cap, higher ambient temperature, and humidified gases when available; monitor to avoid hyperthermia too. Meconium-stained fluid no longer triggers routine intubation/suction of nonvigorous infants; ventilate first and suction only for obstruction. If HR remains undetectable after ~20 minutes of effective complete resuscitation, discuss redirection of care with the team and family (2025). Always consider reversible causes (pneumothorax, hypovolemia, airway malposition — DOPE-style thinking for intubated infants).',
        'pearl' => 'If everything is “done” and nothing works, re-check the airway, bilateral breath sounds, and blood loss story.',
    ],
    [
        'nav_title' => 'Post-Resuscitation',
        'title_html' => '<i class="fas fa-temperature-three-quarters text-teal-100"></i> Stabilization Is Still Resuscitation',
        'subtitle' => 'Temperature, glucose, oxygenation, seizures, BP, transfer',
        'heading_html' => '<i class="fas fa-bed-pulse"></i> Infants needing more than initial steps need monitoring',
        'content_html' => 'After HR and breathing improve, continue thermoregulation (36.5–37.5 °C), check glucose, reassess oxygen/ventilation needs, watch for seizures, support blood pressure, and arrange NICU/transfer when advanced measures were used. Therapeutic hypothermia may be considered for eligible infants with hypoxic-ischemic encephalopathy pathways — activate local protocol early. Document interventions, times, and response.',
        'flashcards' => [[
            'tone' => 'success',
            'front_eyebrow' => 'Temp',
            'front_title' => 'Target newborn temperature range?',
            'front_body' => 'After birth through stabilization…',
            'back_eyebrow' => 'Answer',
            'back_title' => '36.5–37.5 °C',
            'back_body' => 'Both hypothermia and hyperthermia are associated with harm.',
        ]],
        'pearl' => 'A baby who survives the first minutes can still deteriorate if stabilization is casual.',
    ],
    [
        'nav_title' => 'Team &amp; Ethics',
        'title_html' => '<i class="fas fa-comments text-indigo-100"></i> Communication, Training, And Stopping Rules',
        'subtitle' => '2025: train as teams; include family in the chain of care',
        'heading_html' => '<i class="fas fa-scale-balanced"></i> Technical skill without leadership is incomplete care',
        'content_html' => 'Use closed-loop communication, role clarity, and debriefing. Institutions should provide booster training and simulation because advanced neonatal codes are rare. When all effective steps are completed and no heart rate is detected by about 20 minutes, discuss redirection of care with the team and family. Ethical decisions follow NRP/institutional frameworks — not improvisation under stress.',
        'pearl' => 'A technically strong resuscitation still needs clear leadership and honest family communication.',
    ],
];

$quizData = [
    [
        'q' => 'What is the most important life-saving intervention in most neonatal resuscitations?',
        'opts' => [
            'A' => 'Immediate epinephrine',
            'B' => 'Effective ventilation of the lungs',
            'C' => 'Immediate chest compressions for every infant',
            'D' => 'Routine deep suctioning',
        ],
        'ans' => 'B',
        'exp' => '2025 top messages: effective ventilation with rising HR is the priority for newborns who need resuscitation.',
    ],
    [
        'q' => 'For most vigorous newborns who do not need immediate resuscitation, deferred cord clamping should be at least:',
        'opts' => [
            'A' => '10 seconds',
            'B' => '30 seconds',
            'C' => '60 seconds',
            'D' => '10 minutes',
        ],
        'ans' => 'C',
        'exp' => '2025 guidance supports deferred cord clamping for at least 60 seconds when immediate resuscitation is not required.',
    ],
    [
        'q' => 'When should chest compressions begin in neonatal resuscitation?',
        'opts' => [
            'A' => 'Before any ventilation attempt',
            'B' => 'If HR remains < 60/min after effective ventilation (preferably with advanced airway)',
            'C' => 'For every baby with meconium-stained fluid',
            'D' => 'Only after epinephrine fails',
        ],
        'ans' => 'B',
        'exp' => 'Compressions if HR < 60 after appropriate ventilation corrective steps, preferably including ETT or LMA.',
    ],
    [
        'q' => 'Preferred epinephrine route when HR stays < 60 after compressions and ventilation?',
        'opts' => [
            'A' => 'Endotracheal forever as first choice',
            'B' => 'Intravascular (UVC/IV); IO if UVC not feasible; ET only while gaining access',
            'C' => 'Intramuscular thigh only',
            'D' => 'Subcutaneous',
        ],
        'ans' => 'B',
        'exp' => '2025: intravascular epinephrine preferred; ET may be considered while vascular access is obtained; IO acceptable if UVC not feasible.',
    ],
    [
        'q' => 'Correct coordinated compression-to-ventilation ratio in neonatal resuscitation?',
        'opts' => [
            'A' => '15:2',
            'B' => '30:2',
            'C' => '3:1 (about 90 compressions and 30 ventilations per minute)',
            'D' => '5:1 continuous asynchronous',
        ],
        'ans' => 'C',
        'exp' => 'Use 3 compressions to 1 ventilation with the 2-thumb encircling technique and 100% oxygen during compressions.',
    ],
    [
        'q' => 'Starting oxygen concentration for PPV in a term newborn (before compressions)?',
        'opts' => [
            'A' => 'Always 100%',
            'B' => '21% (room air), titrated to SpO₂ targets',
            'C' => '50% fixed for 10 minutes',
            'D' => 'No oxygen blender needed ever',
        ],
        'ans' => 'B',
        'exp' => 'Term/late preterm: start 21% and titrate with pulse oximetry to minute-specific SpO₂ targets; use 100% O₂ once compressions start.',
    ],
    [
        'q' => 'Which statement about suctioning is most consistent with current guidance?',
        'opts' => [
            'A' => 'All meconium-stained babies need immediate intubation and tracheal suction',
            'B' => 'Routine oral/nasal/ETT suctioning is not recommended; suction when the airway is obstructed or ventilation fails',
            'C' => 'Never suction even if the trachea is plugged and the chest will not rise',
            'D' => 'Suction replaces the need for PPV',
        ],
        'ans' => 'B',
        'exp' => '2025: avoid routine suctioning (clear or meconium). Suction for obstruction; do not delay ventilation.',
    ],
];

$courseConfig = [
    'title' => 'Neonatal Resuscitation',
    'subtitle' => 'AHA/AAP 2025-aligned: preparation, ventilation first, MR SOPA, compressions, epi/access, and post-care',
    'author' => 'AAliMD',
    'year' => '2026',
    'theme' => 'theme-neonatal-resuscitation.css',
    'estimated_minutes' => 28,
    'inline_style' => <<<'CSS'
.nrx-lab {
    display: grid;
    gap: 1rem;
}

.nrx-lab__intro {
    padding: 1rem 1.1rem;
    border-radius: 1.15rem;
    border: 1px solid rgba(14, 165, 233, 0.18);
    background: linear-gradient(135deg, rgba(14, 165, 233, 0.08), rgba(16, 185, 129, 0.1));
}

.nrx-lab__eyebrow,
.nrx-panel__eyebrow {
    display: inline-flex;
    font-size: 0.72rem;
    font-weight: 800;
    letter-spacing: 0.14em;
    text-transform: uppercase;
    color: var(--primary);
    margin-bottom: 0.5rem;
}

.nrx-lab__intro h3,
.nrx-panel h3 {
    margin: 0 0 0.45rem;
    font-size: 1.08rem;
    font-weight: 800;
    color: var(--text-main);
}

.nrx-lab__intro p,
.nrx-panel p {
    margin: 0;
    color: var(--text-muted);
    line-height: 1.6;
}

.nrx-chip-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(160px, 1fr));
    gap: 0.85rem;
}

.nrx-chip {
    appearance: none;
    border: 1px solid rgba(14, 116, 144, 0.18);
    border-radius: 1.05rem;
    padding: 0.95rem 1rem;
    text-align: left;
    cursor: pointer;
    color: var(--text-main);
    background: linear-gradient(180deg, rgba(255, 255, 255, 0.96), rgba(240, 253, 250, 0.96));
    box-shadow: 0 18px 34px rgba(15, 23, 42, 0.06);
    transition: transform 160ms ease, box-shadow 160ms ease, border-color 160ms ease, background 160ms ease;
}

.nrx-chip:hover,
.nrx-chip:focus-visible {
    transform: translateY(-1px);
    border-color: rgba(14, 116, 144, 0.44);
    box-shadow: 0 20px 36px rgba(8, 145, 178, 0.16);
    outline: none;
}

.nrx-chip.is-active {
    border-color: rgba(13, 148, 136, 0.7);
    background: linear-gradient(180deg, rgba(45, 212, 191, 0.16), rgba(20, 184, 166, 0.08));
    box-shadow: 0 22px 40px rgba(20, 184, 166, 0.18);
}

.nrx-chip__title {
    display: block;
    font-size: 0.98rem;
    font-weight: 800;
    margin-bottom: 0.35rem;
}

.nrx-chip__meta {
    display: block;
    font-size: 0.83rem;
    color: var(--text-muted);
}

.nrx-panel {
    border-radius: 1.15rem;
    border: 1px solid rgba(14, 116, 144, 0.16);
    background: linear-gradient(160deg, rgba(248, 250, 252, 0.98), rgba(236, 253, 245, 0.98));
    padding: 1.1rem 1.15rem;
    box-shadow: inset 0 1px 0 rgba(255, 255, 255, 0.72), 0 18px 34px rgba(15, 23, 42, 0.05);
}

.nrx-panel__grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
    gap: 0.8rem;
    margin-top: 1rem;
}

.nrx-panel__fact {
    padding: 0.9rem 0.95rem;
    border-radius: 0.95rem;
    background: rgba(255, 255, 255, 0.78);
    border: 1px solid rgba(148, 163, 184, 0.18);
}

.nrx-panel__fact span {
    display: block;
    font-size: 0.72rem;
    font-weight: 800;
    letter-spacing: 0.12em;
    text-transform: uppercase;
    color: var(--text-muted);
    margin-bottom: 0.45rem;
}

:is(html[data-theme="dark"], html.dark-mode, body.dark-mode, .dark-mode) .nrx-lab__intro,
:is(html[data-theme="dark"], html.dark-mode, body.dark-mode, .dark-mode) .nrx-panel,
:is(html[data-theme="dark"], html.dark-mode, body.dark-mode, .dark-mode) .nrx-chip,
:is(html[data-theme="dark"], html.dark-mode, body.dark-mode, .dark-mode) .nrx-panel__fact {
    color: var(--text-main);
}

:is(html[data-theme="dark"], html.dark-mode, body.dark-mode, .dark-mode) .nrx-lab__intro {
    background: linear-gradient(135deg, rgba(14, 165, 233, 0.16), rgba(20, 184, 166, 0.18));
}

:is(html[data-theme="dark"], html.dark-mode, body.dark-mode, .dark-mode) .nrx-chip {
    background: linear-gradient(180deg, rgba(15, 23, 42, 0.92), rgba(22, 78, 99, 0.88));
}

:is(html[data-theme="dark"], html.dark-mode, body.dark-mode, .dark-mode) .nrx-panel {
    background: linear-gradient(160deg, rgba(15, 23, 42, 0.95), rgba(19, 78, 74, 0.92));
}

:is(html[data-theme="dark"], html.dark-mode, body.dark-mode, .dark-mode) .nrx-panel__fact {
    background: rgba(15, 23, 42, 0.66);
}
CSS,
    'inline_script' => <<<'JS'
(() => {
    const vigorData = {
        term: {
            eyebrow: 'Initial assessment',
            title: 'Term?',
            body: 'Term infants usually have more transition reserve, but any baby can need help. Prematurity raises risk for heat loss, respiratory failure, and advanced support.',
            signalLabel: 'What the answer means',
            signal: 'Preterm status should widen your preparation, not freeze decision-making.',
            moveLabel: 'Best next move',
            move: 'If preterm or high risk, keep warmer adjuncts, blender, and advanced help immediately available.'
        },
        tone: {
            eyebrow: 'Initial assessment',
            title: 'Tone?',
            body: 'Good flexed tone supports routine transition. A limp baby should move you toward active support without delay.',
            signalLabel: 'What the answer means',
            signal: 'Poor tone is a vigor red flag often paired with ineffective breathing.',
            moveLabel: 'Best next move',
            move: 'To the warmer: initial steps and rapid reassessment of breathing and heart rate.'
        },
        breathing: {
            eyebrow: 'Initial assessment',
            title: 'Breathing or crying?',
            body: 'A vigorous cry is reassuring. Gasping or apnea is a ventilation problem until corrected.',
            signalLabel: 'What the answer means',
            signal: 'Breathing quality is one of the fastest clues that PPV may be required.',
            moveLabel: 'Best next move',
            move: 'If apneic or gasping after initial steps, start effective PPV promptly.'
        },
        branch: {
            eyebrow: 'Decision branch',
            title: 'Skin-to-skin vs radiant warmer?',
            body: 'Term + good tone + breathing/crying often means routine care skin-to-skin. Any “no” moves the infant into active assessment and support.',
            signalLabel: 'What the answer means',
            signal: 'This branch turns the first observations into coordinated action.',
            moveLabel: 'Best next move',
            move: 'Say the branch aloud so the room moves together.'
        }
    };

    const mrsopaData = {
        mask: {
            eyebrow: 'MR SOPA',
            title: 'Mask adjustment',
            body: 'The fastest fix is often seal-related. Re-seat the mask before escalating blindly.',
            signalLabel: 'Use this when',
            signal: 'Poor chest rise with suspected leak or poor hand position.',
            moveLabel: 'Goal',
            move: 'Visible chest movement before advancing the sequence.'
        },
        reposition: {
            eyebrow: 'MR SOPA',
            title: 'Reposition airway',
            body: 'Sniffing position is not cosmetic — a small head-position change can restore ventilation.',
            signalLabel: 'Use this when',
            signal: 'Seal seems OK but the airway still looks closed.',
            moveLabel: 'Goal',
            move: 'Restore alignment; reassess chest motion and HR response.'
        },
        suction: {
            eyebrow: 'MR SOPA',
            title: 'Suction and open mouth',
            body: 'Secretions or a closed mouth can make decent pressure look ineffective. Suction only when obstruction is likely.',
            signalLabel: 'Use this when',
            signal: 'Suspected secretions/blockage preventing airflow.',
            moveLabel: 'Goal',
            move: 'Create a patent path for the next assisted breath without delaying ventilation.'
        },
        pressure: {
            eyebrow: 'MR SOPA',
            title: 'Pressure increase',
            body: 'If seal and airway are optimized but the chest barely moves, increase pressure thoughtfully.',
            signalLabel: 'Use this when',
            signal: 'Good seal/position but inadequate chest rise.',
            moveLabel: 'Goal',
            move: 'Deliver effective ventilation, not just a prettier rhythm.'
        },
        airway: {
            eyebrow: 'MR SOPA',
            title: 'Alternative airway (LMA or ETT)',
            body: 'If mask ventilation still fails, stop pretending the mask is enough. 2025 emphasizes alternative airway when HR does not rise.',
            signalLabel: 'Use this when',
            signal: 'Chest still not moving / HR not rising after earlier steps.',
            moveLabel: 'Goal',
            move: 'Place LMA or ETT promptly so resuscitation proceeds on a real ventilatory foundation.'
        }
    };

    const escalationData = {
        routine: {
            eyebrow: 'Heart-rate branch',
            title: 'HR ≥ 100 with improving breathing',
            body: 'Transition is improving. Continue thermal care, monitoring, and decide on routine vs post-resuscitation observation.',
            signalLabel: 'What this means',
            signal: 'Immediate rescue phase may be ending — do not abandon temperature and glucose vigilance.',
            moveLabel: 'Best next move',
            move: 'Support transition; monitor; plan disposition with parent contact when stable.'
        },
        ppv: {
            eyebrow: 'Heart-rate branch',
            title: 'HR < 100',
            body: 'This is a ventilation problem until proven otherwise. Start/optimize PPV; use MR SOPA and advanced airway as needed.',
            signalLabel: 'What this means',
            signal: 'Do not jump to compressions solely because HR is low.',
            moveLabel: 'Best next move',
            move: 'Effective PPV now; ECG/pulse oximetry as resuscitation escalates; reassess every 15–30 seconds.'
        },
        compressions: {
            eyebrow: 'Heart-rate branch',
            title: 'HR remains < 60 after effective ventilation',
            body: 'Start coordinated 3:1 chest compressions with 100% oxygen, preferably after advanced airway ventilation is established.',
            signalLabel: 'What this means',
            signal: 'Confirm ventilation is truly effective before labeling this a compressions problem.',
            moveLabel: 'Best next move',
            move: '2-thumb technique, 3:1 ratio (~90 compressions / 30 ventilations per min), 100% O₂, continuous quality reassessment.'
        },
        epi: {
            eyebrow: 'Heart-rate branch',
            title: 'HR still < 60 after compressions + ventilation',
            body: 'Give epinephrine preferentially via UVC/IV (IO if needed). ET epi only while access is obtained. Consider volume if blood loss is suspected.',
            signalLabel: 'What this means',
            signal: 'Basics are in place but HR remains critically low — meds and reversible causes now matter.',
            moveLabel: 'Best next move',
            move: 'IV/IO epi 0.01–0.03 mg/kg (confirm local card), q3–5 min; UVC preferred; think hypovolemia/pneumothorax if no response.'
        }
    };

    function bindNrpLab(selector, data) {
        document.querySelectorAll(selector).forEach((root) => {
            const chips = Array.from(root.querySelectorAll('.nrx-chip'));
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

    bindNrpLab('[data-nrx-vigor-root]', vigorData);
    bindNrpLab('[data-nrx-mrsopa-root]', mrsopaData);
    bindNrpLab('[data-nrx-escalation-root]', escalationData);
})();
JS,
    'hero' => [
        'icon' => 'fas fa-baby',
        'eyebrow' => 'AHA / AAP 2025-aligned educational module',
        'title' => 'Neonatal resuscitation: ventilation first, then structured escalation',
        'description' => 'Updated to reflect 2025 AHA/AAP neonatal life-support priorities: deferred cord clamping, selective suctioning, SpO₂-guided oxygen, MR SOPA with LMA/ETT, compressions at HR < 60 after effective ventilation, UVC/IO access, and intravascular epinephrine.',
        'highlights' => [
            ['icon' => 'fas fa-book-open', 'title' => count($nrpSlides) . ' Learning Slides', 'text' => 'Chain of care from prep through post-resuscitation'],
            ['icon' => 'fas fa-lungs', 'title' => 'Ventilation First', 'text' => 'HR rise is the report card for effective breaths'],
            ['icon' => 'fas fa-clipboard-check', 'title' => count($quizData) . ' Quiz Questions', 'text' => 'Cord, O₂, 3:1, epi route, suction rules'],
        ],
        'callout_title' => 'Practice note',
        'callout_html' => 'Educational overview aligned with 2025 AHA/AAP neonatal guidelines. Confirm drug concentrations, device settings, and local NRP protocols before clinical use.',
    ],
    'objectives' => [
        [
            'title' => 'Knowledge Goals',
            'icon' => 'fas fa-brain',
            'items' => [
                'Apply 2025 priorities: deferred cord clamping when appropriate, ventilation first, SpO₂-guided oxygen',
                'State HR thresholds for PPV focus (<100) and compressions (<60 after effective ventilation)',
                'Know 3:1 compressions, 100% O₂ during compressions, UVC/IO preference, and epi timing/route',
            ],
        ],
        [
            'title' => 'Clinical Skills',
            'icon' => 'fas fa-stethoscope',
            'items' => [
                'Run MR SOPA to achieve chest movement and rising HR',
                'Avoid routine suctioning that delays ventilation',
                'Plan post-resuscitation monitoring, temperature targets, and escalation communication',
            ],
        ],
    ],
    'slides' => $nrpSlides,
    'summary' => [
        'core_points' => [
            'Prepare with checklist, roles, and risk stratification before every birth',
            'Deferred cord clamping ≥60 s for most newborns not needing immediate rescue',
            'Effective ventilation is the priority; rising HR confirms success',
            'Compressions if HR < 60 after effective ventilation (preferably advanced airway): 3:1, 100% O₂',
            'Epinephrine via UVC/IV (IO if needed) if HR stays < 60 after compressions; ET only as bridge',
            'Post-care: temperature 36.5–37.5 °C, glucose, oxygenation, seizures, transfer',
        ],
        'pearl_points' => [
            'No routine suctioning for clear or meconium fluid',
            'Start term PPV in 21% O₂; titrate to minute SpO₂ targets',
            'MR SOPA ends with LMA/ETT when the mask fails',
            'If no HR after ~20 minutes of complete effective resuscitation, discuss redirection of care',
        ],
        'callout_html' => 'Use the interactive labs to lock HR branches, MR SOPA, and the 2025 escalation order before the quiz.',
    ],
    'quiz' => $quizData,
    'references' => [
        [
            'title' => 'Primary 2025 Guidelines',
            'icon' => 'fas fa-book-medical',
            'tone' => 'primary',
            'items' => [
                ['text' => '2025 AHA and AAP Guidelines: Part 5 Neonatal Resuscitation (CPR & ECC hub)', 'url' => 'https://cpr.heart.org/en/resuscitation-science/cpr-and-ecc-guidelines/neonatal-resuscitation'],
                ['text' => '2025 Neonatal Resuscitation Algorithm (AHA PDF)', 'url' => 'https://cpr.heart.org/-/media/CPR-Files/CPR-Guidelines-Files/2025-Algorithms/1-2-Algorithm-Neonatal-Resuscitation-250129.pdf'],
                ['text' => 'Neonatal Resuscitation: 2020 AHA Guidelines for CPR and ECC (prior full set context)', 'url' => 'https://www.ahajournals.org/doi/10.1161/CIR.0000000000000902'],
            ],
        ],
        [
            'title' => 'Practice Support',
            'icon' => 'fas fa-stethoscope',
            'tone' => 'warning',
            'items' => [
                ['text' => 'AAFP summary of AHA neonatal resuscitation guidance', 'url' => 'https://www.aafp.org/pubs/afp/issues/2021/1000/p425.html'],
                ['text' => 'Use with local NRP provider materials, drug cards, and NICU transfer pathways', 'url' => 'https://cpr.heart.org/en/resuscitation-science/cpr-and-ecc-guidelines/neonatal-resuscitation'],
            ],
        ],
    ],
    'completion_cards' => [
        ['icon' => 'fas fa-baby', 'title' => '2025-Ready Mindset', 'text' => 'You can brief, prepare, and start with ventilation-first priorities aligned to current guidance.'],
        ['icon' => 'fas fa-lungs', 'title' => 'Numbers That Matter', 'text' => 'You know HR < 100 / < 60 branches, SpO₂ targets, 3:1 compressions, and epi route preference.'],
        ['icon' => 'fas fa-bed-pulse', 'title' => 'After The Code', 'text' => 'You can plan temperature, glucose, monitoring, and family communication after ROSC-equivalent recovery.'],
    ],
    'completion_message' => 'You have completed the 2025-aligned Neonatal Resuscitation educational module. Confirm all doses and device settings against your local NRP card before clinical use.',
];

require_once __DIR__ . '/../../includes/course_shell_renderer.php';
