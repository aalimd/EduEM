<?php
/** @note PHP 8.4+ runtime target (EduBasic modernization) */
$cardiacResusSlides = [
    [
        'nav_title' => 'Recognize Arrest',
        'title_html' => '<i class="fas fa-heart-crack text-rose-100"></i> Cardiac Resuscitation Starts With Fast Recognition and Immediate Action',
        'subtitle' => 'The most expensive delay in arrest care is the delay before high-quality CPR actually begins.',
        'heading_html' => '<i class="fas fa-bolt"></i> Recognition should move directly into compressions, call for help, and defibrillator access',
        'content_html' => 'The 2025 AHA adult basic life support guidance keeps the opening priorities clear: identify unresponsiveness and absent or abnormal breathing, activate the emergency response system, and begin CPR immediately if there is no definite pulse within 10 seconds. Cardiac arrest care is a no-delay workflow because survival falls rapidly when compressions and defibrillation are postponed.',
        'extra_html' => <<<'HTML'
<div class="crx-interactive-block mt-6" data-crx-shock-root>
    <div class="crx-choice-grid">
        <button type="button" class="crx-choice is-active" data-crx-shock="shock">
            <span class="crx-choice-icon"><i class="fas fa-bolt-lightning"></i></span>
            <span class="crx-choice-body">
                <strong>Shock Now</strong>
                <span>Protect the rhythm advantage.</span>
            </span>
        </button>
        <button type="button" class="crx-choice" data-crx-shock="epi">
            <span class="crx-choice-icon"><i class="fas fa-syringe"></i></span>
            <span class="crx-choice-body">
                <strong>Epinephrine</strong>
                <span>After failed shocks, not before the first one.</span>
            </span>
        </button>
        <button type="button" class="crx-choice" data-crx-shock="antiarrhythmic">
            <span class="crx-choice-icon"><i class="fas fa-pills"></i></span>
            <span class="crx-choice-body">
                <strong>Antiarrhythmic</strong>
                <span>For refractory VF or pulseless VT.</span>
            </span>
        </button>
        <button type="button" class="crx-choice" data-crx-shock="mistake">
            <span class="crx-choice-icon"><i class="fas fa-triangle-exclamation"></i></span>
            <span class="crx-choice-body">
                <strong>Big Mistake</strong>
                <span>Do not trade shocks for setup perfection.</span>
            </span>
        </button>
    </div>
    <div class="crx-detail-panel">
        <div data-crx-shock-detail="shock">
            <h4>Shockable rhythm workflow</h4>
            <p>Once VF or pulseless VT is recognized, the room should move toward rapid shock delivery with CPR continuing while the defibrillator is being readied.</p>
            <ul>
                <li>Charge while compressions continue whenever possible.</li>
                <li>Keep the pre-shock pause as short as possible.</li>
                <li>Resume compressions immediately after the shock.</li>
            </ul>
        </div>
        <div data-crx-shock-detail="epi" hidden>
            <h4>Where epinephrine fits</h4>
            <p>Epinephrine matters, but it does not replace the first shock. Think of it as support after the shockable sequence is already moving.</p>
            <ul>
                <li>Give it after failed shocks, not instead of shocking.</li>
                <li>Let a medication nurse handle timing while CPR quality stays protected.</li>
                <li>Do not allow drug prep to lengthen rhythm pauses.</li>
            </ul>
        </div>
        <div data-crx-shock-detail="antiarrhythmic" hidden>
            <h4>Antiarrhythmics are rescue tools</h4>
            <p>Amiodarone or lidocaine belongs in refractory shockable arrest, after the room has already executed the high-value early shocks and CPR cycles.</p>
            <ul>
                <li>Use them for persistent VF or pulseless VT after shocks and epinephrine are underway.</li>
                <li>They support the algorithm; they do not replace defibrillation.</li>
                <li>Magnesium is rhythm-specific when torsades is the concern.</li>
            </ul>
        </div>
        <div data-crx-shock-detail="mistake" hidden>
            <h4>What loses the rhythm advantage</h4>
            <p>The most common failure is letting airway, IV, ultrasound, or room confusion create a long gap before or around the shock.</p>
            <ul>
                <li>Do not chase the perfect tube before the first shock.</li>
                <li>Do not pause for long monitor debates when VF or pulseless VT is obvious.</li>
                <li>Make one team member responsible for protecting pause discipline.</li>
            </ul>
        </div>
    </div>
</div>
<div class="grid-3 mt-6">
    <div class="icon-card">
        <i class="fas fa-clock"></i>
        <h3>No Long Pulse Hunt</h3>
        <p>Health care professionals should not spend more than 10 seconds deciding whether a pulse is present.</p>
    </div>
    <div class="icon-card">
        <i class="fas fa-person-running"></i>
        <h3>Call the Team Early</h3>
        <p>Activate the system and get the defibrillator moving while compressions begin.</p>
    </div>
    <div class="icon-card">
        <i class="fas fa-hand-holding-heart"></i>
        <h3>Start CPR Now</h3>
        <p>The algorithm works only after the first compression actually happens.</p>
    </div>
</div>
HTML,
        'flashcards' => [
            [
                'tone' => 'danger',
                'front_eyebrow' => 'Opening rule',
                'front_title' => 'How long should pulse assessment take in suspected adult cardiac arrest?',
                'front_body' => 'Answer before you flip.',
                'back_eyebrow' => 'Answer',
                'back_title' => 'No more than 10 seconds',
                'back_body' => 'If no definite pulse is felt within 10 seconds, the resuscitation sequence should move directly into CPR.',
            ],
        ],
        'pearl' => 'Arrest recognition should feel fast, decisive, and repetitive enough that the team does not freeze.',
    ],
    [
        'nav_title' => 'High-Quality CPR',
        'title_html' => '<i class="fas fa-hand-fist text-cyan-100"></i> High-Quality CPR Is Still the Foundation Everything Else Rests On',
        'subtitle' => 'Defibrillation, drugs, airway, and ultrasound all become weaker when compressions are weak.',
        'heading_html' => '<i class="fas fa-arrows-down-to-line"></i> Compression rate, depth, recoil, and interruptions still determine the whole quality of the resuscitation',
        'content_html' => 'The AHA adult BLS and ALS guidance continues to emphasize high-quality CPR: rate 100 to 120 per minute, depth about 5 to 6 cm in adults, full chest recoil, minimal interruptions, and appropriate ventilation without hyperventilation. Feedback devices and deliberate compressor rotation can help preserve quality when the resuscitation is prolonged.',
        'extra_html' => <<<'HTML'
<div class="crx-interactive-block mt-6" data-crx-cause-root>
    <div class="crx-choice-grid crx-choice-grid--compact">
        <button type="button" class="crx-choice is-active" data-crx-cause="hypoxia">
            <span class="crx-choice-icon"><i class="fas fa-lungs"></i></span>
            <span class="crx-choice-body">
                <strong>Hypoxia</strong>
                <span>Airway, oxygen, and ventilation failures.</span>
            </span>
        </button>
        <button type="button" class="crx-choice" data-crx-cause="hypovolemia">
            <span class="crx-choice-icon"><i class="fas fa-droplet"></i></span>
            <span class="crx-choice-body">
                <strong>Hypovolemia</strong>
                <span>Bleeding and volume loss clues.</span>
            </span>
        </button>
        <button type="button" class="crx-choice" data-crx-cause="obstructive">
            <span class="crx-choice-icon"><i class="fas fa-road-barrier"></i></span>
            <span class="crx-choice-body">
                <strong>Obstructive</strong>
                <span>Tamponade, tension, thrombosis.</span>
            </span>
        </button>
        <button type="button" class="crx-choice" data-crx-cause="metabolic">
            <span class="crx-choice-icon"><i class="fas fa-flask"></i></span>
            <span class="crx-choice-body">
                <strong>Tox / Metabolic</strong>
                <span>Acid-base, potassium, toxins.</span>
            </span>
        </button>
    </div>
    <div class="crx-detail-panel">
        <div data-crx-cause-detail="hypoxia">
            <h4>When to think hypoxia</h4>
            <p>Hypoxic arrest often hides behind airway obstruction, severe bronchospasm, respiratory fatigue, or disconnected oxygen delivery.</p>
            <ul>
                <li>Check the airway and ventilation plan early.</li>
                <li>Look for tube or bag-mask problems during PEA.</li>
                <li>Keep cause-hunting active while CPR continues.</li>
            </ul>
        </div>
        <div data-crx-cause-detail="hypovolemia" hidden>
            <h4>When to think hypovolemia</h4>
            <p>Occult hemorrhage, GI bleed, trauma, ruptured AAA, postpartum bleeding, and profound dehydration can all present as PEA.</p>
            <ul>
                <li>Ask whether the story is really “arrest from volume loss.”</li>
                <li>Use ultrasound or exam clues only if they do not interrupt CPR.</li>
                <li>Move blood or fluids quickly when the physiology fits.</li>
            </ul>
        </div>
        <div data-crx-cause-detail="obstructive" hidden>
            <h4>When to think obstructive causes</h4>
            <p>Tamponade, tension pneumothorax, and thrombosis are the classic lifesaving diagnoses in nonshockable arrest.</p>
            <ul>
                <li>Look for tension or tamponade clues when PEA persists.</li>
                <li>Massive PE should stay on the table when the story fits.</li>
                <li>Assign one person to reversible-cause thinking every cycle.</li>
            </ul>
        </div>
        <div data-crx-cause-detail="metabolic" hidden>
            <h4>When to think toxins and metabolic causes</h4>
            <p>Potassium disturbances, severe acidosis, overdose, and endocrine collapse can all turn CPR into a reversible-cause race.</p>
            <ul>
                <li>Check the history for dialysis, overdose, insulin, or renal disease.</li>
                <li>Use lab and bedside clues to guide empiric treatment when appropriate.</li>
                <li>Keep the team from defaulting to “just more CPR” without naming a likely driver.</li>
            </ul>
        </div>
    </div>
</div>
<div class="grid-2 mt-6">
    <div class="card">
        <h3 style="font-weight: 700; margin-bottom: 0.75rem;">CPR quality anchors</h3>
        <ul class="space-y-2">
            <li>Rate: 100 to 120 compressions per minute</li>
            <li>Depth: about 5 to 6 cm in adults</li>
            <li>Complete recoil with minimal leaning</li>
            <li>Keep pauses as short as possible</li>
        </ul>
    </div>
    <div class="card">
        <h3 style="font-weight: 700; margin-bottom: 0.75rem;">Common quality killers</h3>
        <ul class="space-y-2">
            <li>Prolonged pre-shock and post-shock pauses</li>
            <li>Too much ventilation</li>
            <li>Fatigued compressors who stay on too long</li>
            <li>Stopping compressions for tasks that could happen during compressions</li>
        </ul>
    </div>
</div>
HTML,
        'micro_check' => [
            'tone' => 'primary',
            'eyebrow' => 'CPR quality',
            'title' => 'Quick Compression Decision',
            'prompt' => 'Which action most directly protects CPR quality during a prolonged arrest?',
            'options' => [
                'A' => 'Let one compressor stay indefinitely to avoid swapping',
                'B' => 'Rotate compressors and minimize interruptions',
                'C' => 'Pause frequently to reassess every few seconds',
                'D' => 'Ventilate faster than recommended',
            ],
            'answer' => 'B',
            'explanation' => 'Deliberate rotation and minimal interruptions preserve compression quality better than prolonged single-operator fatigue.',
            'success_message' => 'Correct. CPR quality is protected by disciplined role changes and short pauses.',
            'failure_message' => 'Think about what keeps compressions strong without adding unnecessary interruptions.',
        ],
        'pearl' => 'If the team is not actively protecting CPR quality, the rest of the algorithm is standing on a weak floor.',
    ],
    [
        'nav_title' => 'Shockable Rhythms',
        'title_html' => '<i class="fas fa-bolt-lightning text-amber-100"></i> In VF and Pulseless VT, Defibrillation Speed Matters More Than Medication Speed',
        'subtitle' => 'Shockable rhythm care is built around rapid shock delivery with immediate return to compressions.',
        'heading_html' => '<i class="fas fa-plug-circle-bolt"></i> Charge early, shock decisively, and avoid wasting the rhythm advantage with long pauses',
        'content_html' => 'The 2025 AHA ALS guidance continues to place rapid defibrillation at the center of VF and pulseless VT treatment. CPR should continue while the defibrillator is readied, the shock should be delivered promptly, and compressions should resume immediately after shock delivery. Epinephrine and antiarrhythmics are important later in the sequence, but they do not replace early shock therapy.',
        'extra_html' => <<<'HTML'
<div class="crx-interactive-block mt-6" data-crx-support-root>
    <div class="crx-choice-grid">
        <button type="button" class="crx-choice is-active" data-crx-support="access">
            <span class="crx-choice-icon"><i class="fas fa-syringe"></i></span>
            <span class="crx-choice-body">
                <strong>IV vs IO</strong>
                <span>Choose the route that protects time.</span>
            </span>
        </button>
        <button type="button" class="crx-choice" data-crx-support="bvm">
            <span class="crx-choice-icon"><i class="fas fa-mask-ventilator"></i></span>
            <span class="crx-choice-body">
                <strong>Bag-Mask</strong>
                <span>Good basic airway beats a disruptive advanced one.</span>
            </span>
        </button>
        <button type="button" class="crx-choice" data-crx-support="advanced">
            <span class="crx-choice-icon"><i class="fas fa-tube-ventilator"></i></span>
            <span class="crx-choice-body">
                <strong>Advanced Airway</strong>
                <span>Use it when the team can place it cleanly.</span>
            </span>
        </button>
        <button type="button" class="crx-choice" data-crx-support="ventilation">
            <span class="crx-choice-icon"><i class="fas fa-wind"></i></span>
            <span class="crx-choice-body">
                <strong>Ventilation Rule</strong>
                <span>Too much air quietly worsens the code.</span>
            </span>
        </button>
    </div>
    <div class="crx-detail-panel">
        <div data-crx-support-detail="access">
            <h4>IV first, but do not get stuck there</h4>
            <p>Cardiac arrest access is about speed and reliability, not prestige. If IV is delayed, IO is the right next move.</p>
            <ul>
                <li>Let one person own access while the rest of the code keeps moving.</li>
                <li>Do not make the first shock or CPR cycle wait for a line.</li>
                <li>Transition to IO quickly when repeated IV attempts are costing time.</li>
            </ul>
        </div>
        <div data-crx-support-detail="bvm" hidden>
            <h4>Bag-mask ventilation still matters</h4>
            <p>High-quality bag-mask ventilation with a disciplined two-person technique can be safer than rushed intubation in many arrests.</p>
            <ul>
                <li>Use positioning, seal, and adjuncts well.</li>
                <li>Keep ventilation measured rather than excessive.</li>
                <li>Upgrade only when the team can do it without harming CPR.</li>
            </ul>
        </div>
        <div data-crx-support-detail="advanced" hidden>
            <h4>Advanced airway should serve the algorithm</h4>
            <p>Intubation or supraglottic placement becomes helpful only when it improves oxygenation and workflow without stealing shocks or long CPR pauses.</p>
            <ul>
                <li>Choose the device that matches the team’s real skill in the room.</li>
                <li>Avoid repeated attempts that fracture the resuscitation rhythm.</li>
                <li>Reassess whether the airway plan is helping or just consuming time.</li>
            </ul>
        </div>
        <div data-crx-support-detail="ventilation" hidden>
            <h4>Ventilation discipline after airway placement</h4>
            <p>Once an advanced airway is in place, the room should move to asynchronous ventilation without hyperventilation.</p>
            <ul>
                <li>Ten breaths per minute is the default anchor.</li>
                <li>Overventilation lowers perfusion and can sabotage ROSC.</li>
                <li>Watch the person at the bag the way you watch the compressor.</li>
            </ul>
        </div>
    </div>
</div>
<div class="grid-3 mt-6">
    <div class="card">
        <h3 style="font-weight: 700; margin-bottom: 0.75rem;">First priority</h3>
        <p style="margin: 0;">Defibrillate quickly while protecting compression continuity.</p>
    </div>
    <div class="card">
        <h3 style="font-weight: 700; margin-bottom: 0.75rem;">Drug timing</h3>
        <p style="margin: 0;">Epinephrine follows failed shocks; amiodarone or lidocaine belongs in refractory shockable arrest.</p>
    </div>
    <div class="card">
        <h3 style="font-weight: 700; margin-bottom: 0.75rem;">What not to do</h3>
        <p style="margin: 0;">Do not delay defibrillation to secure the perfect airway or the perfect IV.</p>
    </div>
</div>
HTML,
        'flashcards' => [
            [
                'tone' => 'warning',
                'front_eyebrow' => 'Shockable arrest pearl',
                'front_title' => 'What comes first in VF or pulseless VT?',
                'front_body' => 'Say the priority before you flip.',
                'back_eyebrow' => 'Answer',
                'back_title' => 'Rapid defibrillation with immediate CPR resumption',
                'back_body' => 'Shockable arrest is won first by prompt defibrillation and preserved compression quality, not by early medication alone.',
            ],
        ],
        'pearl' => 'The shockable rhythm advantage disappears quickly if the room spends too long preparing instead of shocking.',
    ],
    [
        'nav_title' => 'Nonshockable Rhythms',
        'title_html' => '<i class="fas fa-ban text-violet-100"></i> In PEA and Asystole, the Team Wins by High-Quality CPR, Early Epinephrine, and Cause Hunting',
        'subtitle' => 'Nonshockable arrest is a reversible-cause problem until proved otherwise.',
        'heading_html' => '<i class="fas fa-magnifying-glass"></i> H’s and T’s matter because they turn futile CPR into treatable physiology',
        'content_html' => 'The AHA ALS algorithm keeps nonshockable arrest management focused on CPR, epinephrine, and systematic search for reversible causes. Defibrillation is not indicated in asystole or PEA. The meaningful gains come from finding hypovolemia, hypoxia, acidosis, potassium problems, tamponade, tension pneumothorax, thrombosis, toxins, or other treatable causes while high-quality CPR continues.',
        'extra_html' => <<<'HTML'
<div class="grid-2 mt-6">
    <div class="card">
        <h3 style="font-weight: 700; margin-bottom: 0.75rem;">Core nonshockable steps</h3>
        <ul class="space-y-2">
            <li>Continue high-quality CPR</li>
            <li>Give epinephrine early and on schedule</li>
            <li>Check rhythm and pulse at organized intervals, not constantly</li>
            <li>Assign a team member to reversible-cause thinking</li>
        </ul>
    </div>
    <div class="card">
        <h3 style="font-weight: 700; margin-bottom: 0.75rem;">High-yield reversible causes</h3>
        <ul class="space-y-2">
            <li>Hypovolemia, hypoxia, hydrogen ion, hypo or hyperkalemia</li>
            <li>Tension pneumothorax, tamponade, thrombosis, toxins</li>
            <li>Massive hemorrhage or occult PE when the story fits</li>
            <li>Severe metabolic or airway failure as the hidden driver</li>
        </ul>
    </div>
</div>
HTML,
        'flashcards' => [
            [
                'tone' => 'primary',
                'front_eyebrow' => 'Recall',
                'front_title' => 'Nonshockable Rhythms',
                'front_body' => 'What does PEA often represent during a code?',
                'back_eyebrow' => 'Pearl',
                'back_title' => 'Remember',
                'back_body' => 'PEA is often the rhythm of a treatable cause that has not been named yet.',
            ],
        ],
        'pearl' => 'PEA is often the rhythm of a treatable cause that has not been named yet.',
    ],
    [
        'nav_title' => 'Airway and Access',
        'title_html' => '<i class="fas fa-lungs text-sky-100"></i> Airway and Vascular Access Matter During Arrest, but They Must Never Steal Time From CPR and Defibrillation',
        'subtitle' => 'The best airway and access strategy is the one that supports the algorithm without interrupting it.',
        'heading_html' => '<i class="fas fa-syringe"></i> Choose the airway and access plan that preserves momentum, not the one that looks most advanced on paper',
        'content_html' => 'The 2025 AHA ALS guidance keeps IV access as first-line for medication delivery in cardiac arrest, with IO as a reasonable alternative when IV access is delayed or not feasible. Advanced airway placement may be considered, but should not delay compressions or defibrillation. Once an advanced airway is placed, ventilations should continue asynchronously at 10 breaths per minute without interrupting compressions.',
        'extra_html' => <<<'HTML'
<div class="grid-3 mt-6">
    <div class="icon-card">
        <i class="fas fa-syringe"></i>
        <h3>IV First, IO Fast</h3>
        <p>Do not let failed IV attempts postpone the rest of the algorithm when IO is available.</p>
    </div>
    <div class="icon-card">
        <i class="fas fa-mask-ventilator"></i>
        <h3>Airway With Discipline</h3>
        <p>Airway placement should fit the room’s skill and should not create long pauses in CPR.</p>
    </div>
    <div class="icon-card">
        <i class="fas fa-wind"></i>
        <h3>Avoid Hyperventilation</h3>
        <p>Too much ventilation reduces perfusion and can quietly worsen the whole resuscitation.</p>
    </div>
</div>
HTML,
        'micro_check' => [
            'tone' => 'warning',
            'eyebrow' => 'Arrest workflow',
            'title' => 'Quick Airway Decision',
            'prompt' => 'Which statement best reflects current airway and access priorities during adult cardiac arrest?',
            'options' => [
                'A' => 'Advanced airway placement should come before the first shock in VF',
                'B' => 'IV is first-line, IO is reasonable when IV is delayed, and neither should delay CPR or defibrillation',
                'C' => 'Stop compressions for every ventilation after an advanced airway is placed',
                'D' => 'Ventilate as fast as possible after intubation',
            ],
            'answer' => 'B',
            'explanation' => 'The algorithm prioritizes preserving CPR and defibrillation while obtaining practical access and airway support.',
            'success_message' => 'Correct. The best airway and access strategy is the one that protects the arrest workflow.',
            'failure_message' => 'Think about what preserves compressions and defibrillation while still advancing the resuscitation.',
        ],
        'flashcards' => [
            [
                'tone' => 'info',
                'front_eyebrow' => 'Recall',
                'front_title' => 'Airway and Access',
                'front_body' => 'When is an advanced airway actually a team loss during CPR?',
                'back_eyebrow' => 'Pearl',
                'back_title' => 'Remember',
                'back_body' => 'An advanced airway that costs the team a shock or a minute of weak CPR is not an airway win.',
            ],
        ],
        'pearl' => 'An advanced airway that costs the team a shock or a minute of weak CPR is not an airway win.',
    ],
    [
        'nav_title' => 'Feedback During CPR',
        'title_html' => '<i class="fas fa-chart-line text-emerald-100"></i> Physiologic Feedback During CPR Can Sharpen the Team’s Next Decision',
        'subtitle' => 'ETCO2, arterial line data, and focused ultrasound can help, but only if they do not disrupt compressions.',
        'heading_html' => '<i class="fas fa-wave-square"></i> Feedback tools are adjuncts for better CPR and ROSC detection, not excuses for interruptions',
        'content_html' => 'The 2025 ALS guidance states that an abrupt rise in end-tidal CO2 may help detect ROSC and that arterial pressure or ETCO2 may be used to help monitor CPR quality when feasible. Point-of-care ultrasound can help with reversible-cause diagnosis, but only if it is used without causing prolonged pauses or false reassurance. The rule is simple: feedback tools support the resuscitation only when they do not slow the resuscitation.',
        'extra_html' => <<<'HTML'
<div class="grid-2 mt-6">
    <div class="card">
        <h3 style="font-weight: 700; margin-bottom: 0.75rem;">Useful feedback signals</h3>
        <ul class="space-y-2">
            <li>Abrupt ETCO2 rise suggesting ROSC</li>
            <li>Arterial waveform return during organized rhythm</li>
            <li>Physiology trends during prolonged CPR when invasive monitoring is already present</li>
        </ul>
    </div>
    <div class="card">
        <h3 style="font-weight: 700; margin-bottom: 0.75rem;">Common mistakes</h3>
        <ul class="space-y-2">
            <li>Stopping compressions too long for ultrasound views</li>
            <li>Treating one low ETCO2 number as a standalone futility decision</li>
            <li>Allowing equipment interpretation to overshadow the bedside rhythm of the code</li>
        </ul>
    </div>
</div>
HTML,
        'flashcards' => [
            [
                'tone' => 'warning',
                'front_eyebrow' => 'Recall',
                'front_title' => 'Feedback During CPR',
                'front_body' => 'When do CPR feedback devices help rather than distract?',
                'back_eyebrow' => 'Pearl',
                'back_title' => 'Remember',
                'back_body' => 'Feedback devices help only when they protect CPR quality instead of distracting from it.',
            ],
        ],
        'pearl' => 'Feedback devices help only when they protect CPR quality instead of distracting from it.',
    ],
    [
        'nav_title' => 'ROSC Care',
        'title_html' => '<i class="fas fa-heart-circle-check text-teal-100"></i> ROSC Is the End of One Algorithm and the Start of Another',
        'subtitle' => 'Post-arrest care determines whether circulation becomes meaningful survival.',
        'heading_html' => '<i class="fas fa-hospital-user"></i> Post-arrest patients need structured oxygen, ventilation, pressure, temperature, and cause-directed care',
        'content_html' => 'The 2025 AHA post-cardiac arrest care guideline emphasizes protocolized management after ROSC: optimize oxygenation and ventilation, support blood pressure, check glucose, define the arrest cause, and apply temperature control and fever prevention appropriately. ROSC should be confirmed not only by rhythm but by pulse, pressure, perfusion, and often a sustained ETCO2 rise.',
        'extra_html' => <<<'HTML'
<div class="grid-3 mt-6">
    <div class="card">
        <h3 style="font-weight: 700; margin-bottom: 0.75rem;">Confirm ROSC with</h3>
        <p style="margin: 0;">Pulse, organized rhythm, blood pressure, perfusion, and physiologic evidence such as ETCO2 rise.</p>
    </div>
    <div class="card">
        <h3 style="font-weight: 700; margin-bottom: 0.75rem;">Post-arrest priorities</h3>
        <p style="margin: 0;">Oxygen, ventilation, pressure, coronary or noncoronary cause search, and targeted temperature strategy.</p>
    </div>
    <div class="card">
        <h3 style="font-weight: 700; margin-bottom: 0.75rem;">Do not forget</h3>
        <p style="margin: 0;">Fever prevention, sedation needs, and transfer into a post-arrest capable environment.</p>
    </div>
</div>
HTML,
        'flashcards' => [
            [
                'tone' => 'success',
                'front_eyebrow' => 'ROSC pearl',
                'front_title' => 'What confirms ROSC best?',
                'front_body' => 'Think beyond the monitor rhythm alone.',
                'back_eyebrow' => 'Answer',
                'back_title' => 'Rhythm plus pulse, pressure, and perfusion',
                'back_body' => 'Organized electrical activity matters only if circulation has truly returned and perfusion is being restored.',
            ],
        ],
        'pearl' => 'A post-arrest patient can still die quickly if the team treats ROSC like the finish line instead of the handoff point.',
    ],
    [
        'nav_title' => 'Team Dynamics and Debrief',
        'title_html' => '<i class="fas fa-people-group text-indigo-100"></i> Team Roles, Closed-Loop Communication, and Debriefing Make High-Quality Resuscitation More Reproducible',
        'subtitle' => 'Great codes are usually organized, not loud.',
        'heading_html' => '<i class="fas fa-comments"></i> The best team leaders protect clarity, time discipline, and rhythm in the room',
        'content_html' => 'Resuscitation quality improves when roles are explicit, orders are acknowledged back, rhythm checks are time-disciplined, and the team pauses after the event to identify what helped or hurt performance. Debriefing is not optional culture work; it is quality improvement for the next arrest.',
        'extra_html' => <<<'HTML'
<div class="card mt-6" style="border-left: 4px solid var(--primary);">
    <h3 style="font-weight: 700; margin-bottom: 1rem;"><i class="fas fa-list-check"></i> Resuscitation team habits that help</h3>
    <ul class="space-y-2">
        <li>Explicit leader, compressor, defibrillator, airway, medication, and recorder roles</li>
        <li>Closed-loop language for shocks, drugs, and rhythm checks</li>
        <li>Predictable 2-minute cycles with planned task transitions</li>
        <li>Short structured debrief after ROSC or termination</li>
    </ul>
</div>
HTML,
        'flashcards' => [
            [
                'tone' => 'success',
                'front_eyebrow' => 'Recall',
                'front_title' => 'Team Dynamics and Debrief',
                'front_body' => 'Why do organized team dynamics change code outcomes?',
                'back_eyebrow' => 'Pearl',
                'back_title' => 'Remember',
                'back_body' => 'When the code feels organized, survival work becomes easier for everyone in the room.',
            ],
        ],
        'pearl' => 'When the code feels organized, survival work becomes easier for everyone in the room.',
    ],
];

$quizData = [
    [
        'q' => 'What is the most appropriate first treatment priority in ventricular fibrillation arrest?',
        'opts' => [
            'A' => 'Immediate epinephrine before shocking',
            'B' => 'Rapid defibrillation with immediate return to CPR',
            'C' => 'Advanced airway before CPR',
            'D' => 'Delay shock until all lines are secured',
        ],
        'ans' => 'B',
        'exp' => 'VF and pulseless VT are shockable rhythms, and rapid defibrillation with immediate CPR resumption is central to treatment.',
    ],
    [
        'q' => 'Which statement best describes treatment of PEA or asystole?',
        'opts' => [
            'A' => 'Defibrillation is the key first step',
            'B' => 'High-quality CPR, early epinephrine, and aggressive reversible-cause search matter most',
            'C' => 'Antiarrhythmics are more important than compressions',
            'D' => 'Airway placement should always come before CPR',
        ],
        'ans' => 'B',
        'exp' => 'Nonshockable arrest care is built around CPR, epinephrine, and finding the H’s and T’s.',
    ],
    [
        'q' => 'What is the safest principle about airway and vascular access during adult cardiac arrest?',
        'opts' => [
            'A' => 'Access and airway should never delay CPR or defibrillation',
            'B' => 'Advanced airway comes before all shock attempts',
            'C' => 'IV access must succeed before IO is considered',
            'D' => 'Ventilation should increase well above 10 breaths per minute after intubation',
        ],
        'ans' => 'A',
        'exp' => 'Airway and access matter, but they should support the algorithm without delaying CPR or shocks.',
    ],
    [
        'q' => 'Which physiologic change may help detect ROSC during ongoing resuscitation?',
        'opts' => [
            'A' => 'Abrupt sustained rise in ETCO2',
            'B' => 'A lower-quality compression waveform',
            'C' => 'Loss of arterial line tracing',
            'D' => 'A random isolated pulse ox value',
        ],
        'ans' => 'A',
        'exp' => 'An abrupt sustained ETCO2 increase may help indicate ROSC during resuscitation.',
    ],
    [
        'q' => 'What is the best framing of ROSC care?',
        'opts' => [
            'A' => 'It ends the resuscitation work',
            'B' => 'It begins structured post-arrest care focused on oxygenation, ventilation, blood pressure, temperature, and cause identification',
            'C' => 'It means the patient no longer needs close monitoring',
            'D' => 'It eliminates the need for debriefing or team review',
        ],
        'ans' => 'B',
        'exp' => 'ROSC begins a post-arrest care phase that strongly influences meaningful survival and neurologic outcome.',
    ],
];

$courseConfig = [
    'title' => 'Cardiac Resuscitation Essentials',
    'subtitle' => 'Arrest Recognition, High-Quality CPR, Shockable and Nonshockable Rhythms, Airway and Access, CPR Feedback, ROSC Care, and Team Performance',
    'author' => 'AAliMD',
    'year' => '2026',
    'theme' => 'theme-cardiac-resuscitation.css',
    'estimated_minutes' => 24,
    'hero' => [
        'icon' => 'fas fa-heart-crack',
        'eyebrow' => 'High-Yield Resuscitation Course',
        'title' => 'Cardiac arrest care gets stronger when the team protects CPR quality, rhythm-specific priorities, and post-ROSC handoff with the same discipline.',
        'description' => 'This shell course teaches the adult cardiac resuscitation workflow: arrest recognition, high-quality CPR, shockable vs nonshockable rhythms, airway and access discipline, physiologic feedback during CPR, ROSC care, and team performance.',
        'highlights' => [
            ['icon' => 'fas fa-book-open', 'title' => count($cardiacResusSlides) . ' Learning Slides', 'text' => 'From first compression to post-arrest care'],
            ['icon' => 'fas fa-bolt-lightning', 'title' => 'Rhythm-Specific Action', 'text' => 'Built around the practical differences between shockable and nonshockable arrest'],
            ['icon' => 'fas fa-clipboard-check', 'title' => count($quizData) . ' Quiz Questions', 'text' => 'Rapid retention for the adult resuscitation sequence'],
        ],
        'callout_title' => 'Clinical Theme',
        'callout_html' => 'Use this course as the ED and in-hospital adult cardiac arrest map. It is designed to reduce delays, low-value pauses, weak CPR, and incomplete post-ROSC transitions.',
    ],
    'objectives' => [
        [
            'title' => 'Knowledge Goals',
            'icon' => 'fas fa-brain',
            'items' => [
                'Recognize how fast arrest identification, CPR quality, and rhythm-specific priorities shape outcomes',
                'Understand when defibrillation, epinephrine, reversible-cause treatment, airway support, and physiologic feedback matter most',
                'Identify the post-ROSC and team-performance steps that turn algorithm knowledge into reproducible care',
            ],
        ],
        [
            'title' => 'Clinical Skills',
            'icon' => 'fas fa-stethoscope',
            'items' => [
                'Run a cleaner adult arrest sequence with fewer low-value delays and interruptions',
                'Choose airway, access, and feedback strategies that support rather than disrupt CPR',
                'Transition more safely into post-arrest care and structured debriefing',
            ],
        ],
    ],
    'inline_style' => <<<'CSS'
.crx-interactive-block {
    margin-top: 1.5rem;
    border: 1px solid rgba(245, 158, 11, 0.16);
    background:
        radial-gradient(circle at top left, rgba(248, 113, 113, 0.2), transparent 42%),
        linear-gradient(145deg, rgba(255, 255, 255, 0.97), rgba(255, 247, 237, 0.94));
    border-radius: 24px;
    padding: 1.2rem;
    box-shadow: 0 22px 42px rgba(15, 23, 42, 0.08);
}

.crx-choice-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(180px, 1fr));
    gap: 0.85rem;
}

.crx-choice-grid--compact {
    grid-template-columns: repeat(auto-fit, minmax(190px, 1fr));
}

.crx-choice {
    display: flex;
    align-items: flex-start;
    gap: 0.85rem;
    width: 100%;
    border: 1px solid rgba(239, 68, 68, 0.16);
    border-radius: 18px;
    padding: 0.95rem 1rem;
    background: rgba(255, 255, 255, 0.88);
    color: var(--text-main);
    text-align: left;
    transition: transform 0.18s ease, box-shadow 0.18s ease, border-color 0.18s ease, background 0.18s ease;
}

.crx-choice:hover,
.crx-choice:focus-visible {
    transform: translateY(-2px);
    border-color: rgba(245, 158, 11, 0.42);
    box-shadow: 0 12px 26px rgba(245, 158, 11, 0.18);
    outline: none;
}

.crx-choice.is-active {
    background: linear-gradient(135deg, rgba(248, 113, 113, 0.18), rgba(245, 158, 11, 0.12));
    border-color: rgba(239, 68, 68, 0.42);
    box-shadow: 0 16px 30px rgba(248, 113, 113, 0.18);
}

.crx-choice-icon {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    width: 2.5rem;
    height: 2.5rem;
    border-radius: 999px;
    background: linear-gradient(135deg, rgba(248, 113, 113, 0.18), rgba(245, 158, 11, 0.14));
    color: #b45309;
    flex-shrink: 0;
}

.crx-choice-body {
    display: flex;
    flex-direction: column;
    gap: 0.18rem;
}

.crx-choice-body strong {
    font-size: 0.98rem;
    font-weight: 800;
}

.crx-choice-body span {
    font-size: 0.83rem;
    color: var(--text-muted);
}

.crx-detail-panel {
    margin-top: 1rem;
    border-radius: 20px;
    padding: 1rem 1.1rem;
    background: rgba(255, 255, 255, 0.82);
    border: 1px solid rgba(148, 163, 184, 0.2);
}

.crx-detail-panel h4 {
    margin: 0 0 0.55rem;
    font-size: 1rem;
    font-weight: 800;
    color: #7f1d1d;
}

.crx-detail-panel p {
    margin: 0;
    color: var(--text-main);
}

.crx-detail-panel ul {
    margin: 0.9rem 0 0;
    padding-left: 1.15rem;
}

.crx-detail-panel li + li {
    margin-top: 0.38rem;
}

body:is(html[data-theme="dark"], html.dark-mode, body.dark-mode, .dark-mode) .crx-interactive-block {
    border-color: rgba(248, 113, 113, 0.22);
    background:
        radial-gradient(circle at top left, rgba(190, 24, 93, 0.2), transparent 42%),
        linear-gradient(145deg, rgba(15, 23, 42, 0.96), rgba(30, 41, 59, 0.94));
    box-shadow: 0 24px 44px rgba(2, 6, 23, 0.34);
}

body:is(html[data-theme="dark"], html.dark-mode, body.dark-mode, .dark-mode) .crx-choice {
    background: rgba(15, 23, 42, 0.78);
    border-color: rgba(248, 113, 113, 0.22);
}

body:is(html[data-theme="dark"], html.dark-mode, body.dark-mode, .dark-mode) .crx-choice.is-active {
    background: linear-gradient(135deg, rgba(190, 24, 93, 0.28), rgba(180, 83, 9, 0.2));
    border-color: rgba(251, 146, 60, 0.38);
}

body:is(html[data-theme="dark"], html.dark-mode, body.dark-mode, .dark-mode) .crx-choice-icon {
    color: #fdba74;
    background: linear-gradient(135deg, rgba(248, 113, 113, 0.24), rgba(245, 158, 11, 0.2));
}

body:is(html[data-theme="dark"], html.dark-mode, body.dark-mode, .dark-mode) .crx-choice-body strong,
body:is(html[data-theme="dark"], html.dark-mode, body.dark-mode, .dark-mode) .crx-detail-panel h4,
body:is(html[data-theme="dark"], html.dark-mode, body.dark-mode, .dark-mode) .crx-detail-panel p,
body:is(html[data-theme="dark"], html.dark-mode, body.dark-mode, .dark-mode) .crx-detail-panel li {
    color: #e2e8f0;
}

body:is(html[data-theme="dark"], html.dark-mode, body.dark-mode, .dark-mode) .crx-choice-body span {
    color: #cbd5e1;
}

body:is(html[data-theme="dark"], html.dark-mode, body.dark-mode, .dark-mode) .crx-detail-panel {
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
        initChoiceBlock('[data-crx-shock-root]', 'data-crx-shock', 'data-crx-shock-detail');
        initChoiceBlock('[data-crx-cause-root]', 'data-crx-cause', 'data-crx-cause-detail');
        initChoiceBlock('[data-crx-support-root]', 'data-crx-support', 'data-crx-support-detail');
    });
})();
JS,
    'slides' => $cardiacResusSlides,
    'summary' => [
        'core_points' => [
            'Rapid recognition and immediate CPR are the first arrest priorities',
            'High-quality CPR remains the floor under every other ACLS intervention',
            'Shockable rhythms depend on rapid defibrillation, while nonshockable rhythms depend on CPR, epinephrine, and reversible-cause treatment',
            'ROSC begins a structured post-arrest care phase rather than ending the work',
        ],
        'pearl_points' => [
            'Any intervention that steals too much time from compressions has to justify itself',
            'IV is first-line, but IO is reasonable when IV is delayed',
            'ETCO2 and other physiologic feedback tools help only when they do not interrupt the code',
            'Great resuscitations are usually organized, not chaotic',
        ],
        'callout_html' => 'Use the quiz to lock in the opening arrest sequence, shockable versus nonshockable priorities, airway and access discipline, ROSC detection, and post-arrest framing.',
    ],
    'quiz' => $quizData,
    'references' => [
        [
            'title' => 'Core AHA Resuscitation Guidance',
            'icon' => 'fas fa-book-medical',
            'tone' => 'primary',
            'items' => [
                ['text' => 'Part 7: Adult Basic Life Support | American Heart Association CPR & First Aid', 'url' => 'https://cpr.heart.org/en/resuscitation-science/cpr-and-ecc-guidelines/adult-basic-and-advanced-life-support'],
                ['text' => 'Part 9: Adult Advanced Life Support | American Heart Association CPR & First Aid', 'url' => 'https://cpr.heart.org/en/resuscitation-science/cpr-and-ecc-guidelines/adult-advanced-life-support'],
                ['text' => 'Part 11: Post-Cardiac Arrest Care | American Heart Association CPR & First Aid', 'url' => 'https://cpr.heart.org/en/resuscitation-science/cpr-and-ecc-guidelines/post-cardiac-arrest-care'],
            ],
        ],
        [
            'title' => 'Evidence and System Performance',
            'icon' => 'fas fa-chart-line',
            'tone' => 'warning',
            'items' => [
                ['text' => '2020 AHA Guidelines for CPR and ECC, Top Things to Know: Adult Basic and Advanced Life Support', 'url' => 'https://professional.heart.org/en/science-news/2020-aha-guidelines-for-cpr-and-ecc%5Ctop-things-to-know'],
                'Use these references alongside local code-blue workflow, defibrillator setup, post-arrest ICU, and family communication protocols.',
            ],
        ],
    ],
    'completion_cards' => [
        ['icon' => 'fas fa-hand-fist', 'title' => 'Stronger CPR Focus', 'text' => 'You now have a clearer quality-first frame for adult cardiac arrest care.'],
        ['icon' => 'fas fa-bolt-lightning', 'title' => 'Cleaner Algorithm Use', 'text' => 'You strengthened your rhythm-specific decision-making for shockable and nonshockable arrest.'],
        ['icon' => 'fas fa-heart-circle-check', 'title' => 'Better ROSC Transition', 'text' => 'You can now move more safely from active arrest into structured post-arrest care.'],
    ],
    'completion_message' => 'You have successfully completed the Cardiac Resuscitation Essentials course.',
];

require_once __DIR__ . '/../../includes/course_shell_renderer.php';
