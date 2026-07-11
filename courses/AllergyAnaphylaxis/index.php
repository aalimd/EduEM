<?php
/** @note PHP 8.4+ runtime target (EduBasic modernization) */
$allergySlides = [
    [
        'nav_title' => 'Pathophysiology',
        'title_html' => '<i class="fas fa-dna text-teal-300"></i> Pathophysiology',
        'subtitle' => 'The Immune Storm',
        'heading_html' => '<i class="fas fa-microscope"></i> IgE-Mediated Reaction',
        'content_html' => 'Anaphylaxis usually begins when a previously sensitized patient encounters the trigger again. IgE antibodies on mast cells and basophils cross-link, driving rapid mediator release. The result is systemic vasodilation, capillary leak, bronchoconstriction, mucosal edema, and the potential for sudden shock.',
        'flashcards' => [
            [
                'tone' => 'info',
                'front_eyebrow' => 'Step 1',
                'front_title' => 'Sensitization',
                'front_body' => 'What happens during the first meaningful exposure?',
                'back_eyebrow' => 'Answer',
                'back_title' => 'IgE antibodies are formed',
                'back_body' => 'The immune system creates allergen-specific IgE that primes mast cells for future reactions.',
            ],
            [
                'tone' => 'danger',
                'front_eyebrow' => 'Step 2',
                'front_title' => 'Re-exposure',
                'front_body' => 'What turns a trigger into a life-threatening event?',
                'back_eyebrow' => 'Answer',
                'back_title' => 'Mediator release from mast cells and basophils',
                'back_body' => 'Histamine and other mediators drive shock, bronchospasm, edema, and multi-system collapse.',
            ],
        ],
        'pearl' => 'Systemic vasodilation and bronchoconstriction can progress within minutes. The physiology is moving faster than the documentation.',
    ],
    [
        'nav_title' => 'Common Triggers',
        'title_html' => '<i class="fas fa-exclamation-circle text-amber-400"></i> Common Triggers',
        'subtitle' => 'Know the Culprits',
        'heading_html' => '<i class="fas fa-list-check"></i> Frequent Allergens',
        'extra_html' => '<div class="grid-2 mt-6"><div class="card" style="border-top: 4px solid #fb923c;"><h3 style="font-weight:700; margin-bottom:0.75rem;"><i class="fas fa-utensils text-warning"></i> Foods</h3><ul class="space-y-2"><li>Peanuts and tree nuts</li><li>Shellfish and fish</li><li>Milk, eggs, soy, and wheat</li></ul></div><div class="card" style="border-top: 4px solid #34d399;"><h3 style="font-weight:700; margin-bottom:0.75rem;"><i class="fas fa-pills text-success"></i> Medications</h3><ul class="space-y-2"><li>Penicillins and cephalosporins</li><li>NSAIDs such as aspirin or ibuprofen</li><li>Radiocontrast media</li></ul></div><div class="card" style="border-top: 4px solid #fbbf24;"><h3 style="font-weight:700; margin-bottom:0.75rem;"><i class="fas fa-spider text-warning"></i> Insect Stings</h3><ul class="space-y-2"><li>Bees, wasps, and hornets</li><li>Fire ants</li></ul></div><div class="card" style="border-top: 4px solid #818cf8;"><h3 style="font-weight:700; margin-bottom:0.75rem;"><i class="fas fa-hand-holding-medical text-primary"></i> Other Triggers</h3><ul class="space-y-2"><li>Latex</li><li>Exercise-associated reactions</li><li>Idiopathic reactions with no clear trigger</li></ul></div></div>',
        'content_html' => 'The trigger history matters because it supports diagnosis, future avoidance, and discharge counseling. Foods, medications, insect stings, latex, and exercise-related exposure are the major categories to review early.',
        'pearl' => 'A strong trigger story supports the diagnosis, but the bedside decision to treat is driven by the reaction in front of you.',
    ],
    [
        'nav_title' => 'Clinical Presentation',
        'title_html' => '<i class="fas fa-stethoscope text-blue-400"></i> Clinical Presentation',
        'subtitle' => 'Recognizing Anaphylaxis',
        'heading_html' => '<i class="fas fa-notes-medical"></i> Multi-System Involvement',
        'content_html' => 'Anaphylaxis is a clinical diagnosis. Cutaneous findings are common, but respiratory compromise, hypotension, GI symptoms, or rapidly progressive throat symptoms may dominate. Acute onset over minutes to hours with skin or mucosal involvement plus respiratory compromise or reduced blood pressure is enough to justify treatment.',
        'extra_html' => <<<'HTML'
<div class="grid-2 mt-6">
    <div class="card" style="border-top: 4px solid #db2777;">
        <h3 style="font-weight:700; margin-bottom:0.75rem;">Cutaneous</h3>
        <p>Hives, flushing, pruritus, angioedema.</p>
    </div>
    <div class="card" style="border-top: 4px solid #2563eb;">
        <h3 style="font-weight:700; margin-bottom:0.75rem;">Respiratory</h3>
        <p>Dyspnea, wheeze, stridor, cough, throat tightness.</p>
    </div>
    <div class="card" style="border-top: 4px solid #dc2626;">
        <h3 style="font-weight:700; margin-bottom:0.75rem;">Cardiovascular</h3>
        <p>Hypotension, dizziness, syncope, tachycardia, shock.</p>
    </div>
    <div class="card" style="border-top: 4px solid #d97706;">
        <h3 style="font-weight:700; margin-bottom:0.75rem;">Gastrointestinal</h3>
        <p>Nausea, vomiting, abdominal pain, diarrhea.</p>
    </div>
</div>
<div class="highlight-box danger mt-6">
    <h4 style="font-weight:700; margin-bottom:0.5rem;"><i class="fas fa-clipboard-check"></i> Diagnostic shortcut</h4>
    <p style="margin:0;">Acute onset plus skin or mucosal involvement and either respiratory compromise or reduced blood pressure is enough to act.</p>
</div>
<div class="aax-lab mt-6" data-aax-severity-root>
    <div class="aax-lab__intro">
        <span class="aax-lab__eyebrow">Restore the old severity drill</span>
        <h3>Tap the presentation that best matches the patient in front of you</h3>
        <p>This keeps the bedside decision anchored to physiology instead of waiting for a perfect textbook picture.</p>
    </div>
    <div class="aax-chip-grid">
        <button type="button" class="aax-chip is-active" data-key="allergy">
            <span class="aax-chip__title">Likely allergy only</span>
            <span class="aax-chip__meta">Skin symptoms without systemic compromise</span>
        </button>
        <button type="button" class="aax-chip" data-key="anaphylaxis">
            <span class="aax-chip__title">Likely anaphylaxis</span>
            <span class="aax-chip__meta">Multi-system or airway involvement</span>
        </button>
        <button type="button" class="aax-chip" data-key="shock">
            <span class="aax-chip__title">Anaphylactic shock</span>
            <span class="aax-chip__meta">Hypotension or collapse</span>
        </button>
        <button type="button" class="aax-chip" data-key="mimic">
            <span class="aax-chip__title">Possible mimic</span>
            <span class="aax-chip__meta">Still unsafe to dismiss casually</span>
        </button>
    </div>
    <div class="aax-panel">
        <div class="aax-panel__eyebrow" data-role="eyebrow">Severity sort</div>
        <h3 data-role="title">Likely allergic reaction only</h3>
        <p data-role="body">Cutaneous symptoms alone without respiratory compromise, hypotension, or rapid progression may still be uncomfortable, but they are not automatically anaphylaxis.</p>
        <div class="aax-panel__grid">
            <div class="aax-panel__fact">
                <span data-role="signal_label">What matters</span>
                <p data-role="signal">Do not overcall the physiology, but keep watching for progression if the story is evolving.</p>
            </div>
            <div class="aax-panel__fact">
                <span data-role="move_label">Best next move</span>
                <p data-role="move">Treat symptoms, reassess frequently, and escalate fast if airway, breathing, circulation, or rapid multi-system involvement appears.</p>
            </div>
        </div>
    </div>
</div>
HTML,
        'pearl' => 'Do not wait for every body system to declare itself. A patient can die from anaphylaxis before the rash becomes dramatic.',
    ],
    [
        'nav_title' => 'ABCDE Approach',
        'title_html' => '<i class="fas fa-truck-medical text-red-400"></i> Immediate Management',
        'subtitle' => 'Act Fast, Save Life',
        'heading_html' => '<i class="fas fa-list-ol"></i> The ABCDE Approach',
        'content_html' => 'Anaphylaxis is a first-minutes emergency. Airway, breathing, circulation, trigger removal, and ongoing evaluation all happen rapidly, but the team must stay anchored on the one intervention that reverses the deadly physiology: epinephrine.',
        'extra_html' => '<div class="space-y-3 mt-6"><div class="card" style="padding:12px; border-left: 4px solid #2563eb;"><h4 style="font-weight:700; color:#1d4ed8;">Airway</h4><p>Look for tongue swelling, stridor, hoarseness, and a threatened airway. Intubate early if deterioration is coming.</p></div><div class="card" style="padding:12px; border-left: 4px solid #4f46e5;"><h4 style="font-weight:700; color:#4338ca;">Breathing</h4><p>Give oxygen when needed and use bronchodilators for persistent bronchospasm, but remember these are adjuncts.</p></div><div class="card" style="padding:12px; border-left: 4px solid #16a34a;"><h4 style="font-weight:700; color:#15803d;">Circulation</h4><p>Get IV access, start fluid resuscitation for hypotension, and place the patient on continuous monitoring.</p></div><div class="card" style="padding:12px; border-left: 4px solid #dc2626;"><h4 style="font-weight:700; color:#b91c1c;">Discontinue Trigger and Drugs</h4><p>Stop the suspected exposure or infusion and give IM epinephrine immediately.</p></div><div class="card" style="padding:12px; border-left: 4px solid #7c3aed;"><h4 style="font-weight:700; color:#6d28d9;">Evaluate Response</h4><p>Reassess airway, vitals, perfusion, and the need for repeat epinephrine every few minutes.</p></div></div>',
        'pearl' => 'The ABCDE frame is helpful only if it accelerates epinephrine rather than delaying it.',
    ],
    [
        'nav_title' => 'Epinephrine',
        'title_html' => '<i class="fas fa-syringe text-green-400"></i> Epinephrine',
        'subtitle' => 'The Life-Saving Intervention',
        'heading_html' => '<i class="fas fa-bolt"></i> IM Epinephrine Dosing',
        'content_html' => 'IM epinephrine is the first-line treatment for anaphylaxis. Adults receive 0.3 to 0.5 mg IM of the 1 mg/mL concentration into the mid-anterolateral thigh. Pediatric patients receive 0.01 mg/kg IM, usually with a maximum single pediatric dose of 0.3 mg. Repeat dosing every 5 to 15 minutes may be needed if symptoms persist or recur.',
        'flashcards' => [
            [
                'tone' => 'success',
                'front_eyebrow' => 'Adult dose',
                'front_title' => 'What is the adult IM dose?',
                'front_body' => 'Pause before you flip.',
                'back_eyebrow' => 'Answer',
                'back_title' => '0.3 to 0.5 mg IM',
                'back_body' => 'Use the 1 mg/mL concentration and inject into the mid-anterolateral thigh.',
            ],
            [
                'tone' => 'info',
                'front_eyebrow' => 'Pediatric dose',
                'front_title' => 'What is the pediatric IM dose?',
                'front_body' => 'Think weight-based.',
                'back_eyebrow' => 'Answer',
                'back_title' => '0.01 mg/kg IM',
                'back_body' => 'The usual maximum single pediatric dose is 0.3 mg before puberty.',
            ],
            [
                'tone' => 'warning',
                'front_eyebrow' => 'Repeat dosing',
                'front_title' => 'How often can you repeat it?',
                'front_body' => 'This interval matters in unstable patients.',
                'back_eyebrow' => 'Answer',
                'back_title' => 'Every 5 to 15 minutes as needed',
                'back_body' => 'Repeat if symptoms persist or recur while reassessing response closely.',
            ],
        ],
        'pearl' => 'There are effectively no meaningful contraindications to IM epinephrine in true anaphylaxis. Delay is the bigger danger.',
    ],
    [
        'nav_title' => 'Adjunct Therapies',
        'title_html' => '<i class="fas fa-prescription-bottle-medical text-purple-400"></i> Adjunct Therapies',
        'subtitle' => 'Supportive and Secondary Treatments',
        'heading_html' => '<i class="fas fa-ban"></i> Adjuncts Do Not Replace Epinephrine',
        'content_html' => 'Antihistamines help itching and hives. Bronchodilators can support wheezing. Fluids support distributive shock. Steroids have delayed onset and are not reliable rescue therapy for the crashing patient. Use adjuncts after epinephrine, not instead of it.',
        'extra_html' => '<div class="grid-2 mt-6"><div class="card" style="border-top: 4px solid #3b82f6;"><h3 style="font-weight:700; margin-bottom:0.75rem;">Antihistamines</h3><p>Helpful for cutaneous symptoms only. They do not reverse shock or airway edema.</p></div><div class="card" style="border-top: 4px solid #f59e0b;"><h3 style="font-weight:700; margin-bottom:0.75rem;">Steroids</h3><p>Delayed onset. Consider them for refractory reactions, asthma, or specialist-directed care, not as the primary rescue drug.</p></div><div class="card" style="border-top: 4px solid #10b981;"><h3 style="font-weight:700; margin-bottom:0.75rem;">Bronchodilators</h3><p>Useful for wheeze and bronchospasm, but still secondary to epinephrine.</p></div><div class="card" style="border-top: 4px solid #6b7280;"><h3 style="font-weight:700; margin-bottom:0.75rem;">Fluids</h3><p>Normal saline boluses support hypotension and distributive shock.</p></div></div>',
        'micro_check' => [
            'tone' => 'danger',
            'eyebrow' => 'Bedside decision',
            'title' => 'Quick First-Line Choice',
            'prompt' => 'A patient has urticaria, throat tightness, wheezing, and hypotension after a medication exposure. What is the first-line medication?',
            'options' => [
                'A' => 'Diphenhydramine',
                'B' => 'IM epinephrine',
                'C' => 'Methylprednisolone',
                'D' => 'Nebulized albuterol only',
            ],
            'answer' => 'B',
            'explanation' => 'Only epinephrine reverses the airway edema, vasodilation, and shock physiology of anaphylaxis. The others are adjuncts.',
            'success_message' => 'Correct. This is an epinephrine-first emergency.',
            'failure_message' => 'Adjuncts may help symptoms, but they do not replace epinephrine in life-threatening anaphylaxis.',
        ],
        'pearl' => 'If you find yourself giving multiple adjuncts before epinephrine, the sequence has already gone wrong.',
    ],
    [
        'nav_title' => 'Observation',
        'title_html' => '<i class="fas fa-rotate-right text-amber-400"></i> Biphasic Reaction',
        'subtitle' => 'Danger After Improvement',
        'heading_html' => '<i class="fas fa-eye"></i> Monitoring and Observation',
        'content_html' => 'Biphasic reactions can occur after apparent improvement. Many patients need at least 4 to 6 hours of observation, and longer monitoring is reasonable after severe, refractory, or recurrent reactions or when multiple epinephrine doses were required.',
        'extra_html' => <<<'HTML'
<div class="glass-card mt-6">
    <h3 style="font-weight:700; margin-bottom:0.75rem;"><i class="fas fa-exclamation-triangle text-warning"></i> Higher-risk features for prolonged observation</h3>
    <ul class="space-y-2">
        <li>Severe initial reaction</li>
        <li>Delayed epinephrine administration</li>
        <li>History of asthma</li>
        <li>Recurrent symptoms or multiple epinephrine doses</li>
    </ul>
</div>
<div class="aax-lab mt-6" data-aax-disposition-root>
    <div class="aax-lab__intro">
        <span class="aax-lab__eyebrow">Restore the observation and discharge drill</span>
        <h3>Pick the recovery pattern and see the safest disposition</h3>
        <p>This is where many learners need structure: better now does not always mean ready to leave.</p>
    </div>
    <div class="aax-chip-grid">
        <button type="button" class="aax-chip is-active" data-key="brief">
            <span class="aax-chip__title">Single-dose response</span>
            <span class="aax-chip__meta">Rapid improvement, stable vitals</span>
        </button>
        <button type="button" class="aax-chip" data-key="longer">
            <span class="aax-chip__title">Severe or recurrent</span>
            <span class="aax-chip__meta">Needs longer watch</span>
        </button>
        <button type="button" class="aax-chip" data-key="icu">
            <span class="aax-chip__title">Infusion / airway / shock</span>
            <span class="aax-chip__meta">Critical-care territory</span>
        </button>
        <button type="button" class="aax-chip" data-key="discharge">
            <span class="aax-chip__title">Safe discharge package</span>
            <span class="aax-chip__meta">What must leave with the patient</span>
        </button>
    </div>
    <div class="aax-panel">
        <div class="aax-panel__eyebrow" data-role="eyebrow">Observation branch</div>
        <h3 data-role="title">Single-dose response with stable recovery</h3>
        <p data-role="body">Many patients who respond promptly to one IM dose and stay stable can be observed for a shorter period, but they still need real reassessment.</p>
        <div class="aax-panel__grid">
            <div class="aax-panel__fact">
                <span data-role="signal_label">What matters</span>
                <p data-role="signal">Improvement is reassuring, but observation should still be deliberate rather than rushed.</p>
            </div>
            <div class="aax-panel__fact">
                <span data-role="move_label">Best next move</span>
                <p data-role="move">Observe for an appropriate period, confirm symptom resolution, and prepare a strong discharge package before release.</p>
            </div>
        </div>
    </div>
</div>
HTML,
        'pearl' => 'Discharge decisions are risk-stratified. “Looks better now” is not enough if the early course was severe.',
    ],
    [
        'nav_title' => 'Severity Grading',
        'title_html' => '<i class="fas fa-layer-group text-blue-400"></i> Severity Grading',
        'subtitle' => 'Classifying the Reaction',
        'heading_html' => '<i class="fas fa-chart-column"></i> World Allergy Organization Grading',
        'extra_html' => '<div class="space-y-3 mt-6"><div class="card" style="border-left:6px solid #22c55e; padding:12px 16px;"><h4 style="font-weight:700; color:#15803d;">Grade 1</h4><p>Mild cutaneous symptoms without systemic involvement.</p></div><div class="card" style="border-left:6px solid #f59e0b; padding:12px 16px;"><h4 style="font-weight:700; color:#b45309;">Grade 2</h4><p>Multi-system symptoms such as GI involvement or mild respiratory symptoms.</p></div><div class="card" style="border-left:6px solid #ef4444; padding:12px 16px;"><h4 style="font-weight:700; color:#b91c1c;">Grade 3</h4><p>Life-threatening features such as bronchospasm, stridor, hypotension, arrhythmia, or altered consciousness.</p></div><div class="card" style="border-left:6px solid #7c3aed; padding:12px 16px;"><h4 style="font-weight:700; color:#6d28d9;">Grade 4</h4><p>Cardiac or respiratory arrest requiring immediate resuscitation.</p></div></div>',
        'content_html' => 'Severity grading helps teams communicate urgency, but the practical emergency threshold is simple: respiratory compromise, hypotension, or rapid progression means act now.',
        'pearl' => 'Useful grading systems support communication. They should never delay a treatment decision that is already obvious.',
    ],
    [
        'nav_title' => 'Positioning',
        'title_html' => '<i class="fas fa-bed text-green-400"></i> Patient Positioning',
        'subtitle' => 'A Life-Saving Maneuver',
        'heading_html' => '<i class="fas fa-person-arrow-down-to-line"></i> Critical Positioning Decisions',
        'content_html' => 'Positioning is not a minor comfort choice in anaphylaxis. Hypotensive patients should generally remain supine with legs elevated to optimize venous return. Semi-recumbent positioning may help a patient with respiratory distress if blood pressure is stable. Pregnant patients should be placed in the left lateral position.',
        'flashcards' => [
            [
                'tone' => 'success',
                'front_eyebrow' => 'Default',
                'front_title' => 'What is the default hypotension position?',
                'front_body' => 'Think venous return.',
                'back_eyebrow' => 'Answer',
                'back_title' => 'Supine with legs elevated',
                'back_body' => 'This supports preload in the vasodilated patient.',
            ],
            [
                'tone' => 'danger',
                'front_eyebrow' => 'Warning',
                'front_title' => 'What should you avoid?',
                'front_body' => 'There is one dangerous posture error here.',
                'back_eyebrow' => 'Answer',
                'back_title' => 'Do not sit or stand a hypotensive patient upright',
                'back_body' => 'Abrupt upright positioning can worsen venous collapse and precipitate cardiovascular arrest.',
            ],
        ],
        'pearl' => 'Do not let a frightened patient sit bolt upright if they are already hypotensive and vasodilated.',
    ],
    [
        'nav_title' => 'Refractory Cases',
        'title_html' => '<i class="fas fa-rotate text-red-400"></i> Refractory Anaphylaxis',
        'subtitle' => 'When Standard Therapy Fails',
        'heading_html' => '<i class="fas fa-triangle-exclamation"></i> Escalation Strategies',
        'content_html' => 'Refractory anaphylaxis is uncommon but dangerous. Persistent hypotension or bronchospasm after repeated IM epinephrine, fluids, and adjunctive support should trigger escalation, airway planning, and critical care involvement. IV epinephrine infusion is the classic next step. Glucagon is helpful when beta-blockade blunts epinephrine response.',
        'extra_html' => <<<'HTML'
<div class="space-y-3 mt-6">
    <div class="card" style="border-left: 6px solid #ef4444;">
        <h4 style="font-weight:700; color:#b91c1c;">IV Epinephrine Infusion</h4>
        <p><strong>0.1 to 1 mcg/kg/min</strong> for persistent hypotension after multiple IM doses and aggressive resuscitation.</p>
    </div>
    <div class="card" style="border-left: 6px solid #f59e0b;">
        <h4 style="font-weight:700; color:#b45309;">Glucagon</h4>
        <p><strong>1 to 5 mg IV</strong> for patients on beta-blockers who are poorly responsive to epinephrine.</p>
    </div>
    <div class="card" style="border-left: 6px solid #10b981;">
        <h4 style="font-weight:700; color:#15803d;">Additional Vasopressors</h4>
        <p>Consider vasopressin or other advanced shock strategies when the patient remains catecholamine resistant.</p>
    </div>
</div>
<div class="aax-lab mt-6" data-aax-escalation-root>
    <div class="aax-lab__intro">
        <span class="aax-lab__eyebrow">Restore the escalation logic</span>
        <h3>Choose the refractory scenario and see the next support layer</h3>
        <p>IM epinephrine is still the center of the case, but some patients need a clearer escalation branch.</p>
    </div>
    <div class="aax-chip-grid">
        <button type="button" class="aax-chip is-active" data-key="repeat">
            <span class="aax-chip__title">Still unstable after first IM dose</span>
            <span class="aax-chip__meta">Repeat, reassess, reposition</span>
        </button>
        <button type="button" class="aax-chip" data-key="shock">
            <span class="aax-chip__title">Persistent hypotension</span>
            <span class="aax-chip__meta">Think fluids + IV epi infusion</span>
        </button>
        <button type="button" class="aax-chip" data-key="beta">
            <span class="aax-chip__title">On a beta-blocker</span>
            <span class="aax-chip__meta">Blunted response is common</span>
        </button>
        <button type="button" class="aax-chip" data-key="airway">
            <span class="aax-chip__title">Airway worsening</span>
            <span class="aax-chip__meta">Do not let the tube become a surprise</span>
        </button>
    </div>
    <div class="aax-panel">
        <div class="aax-panel__eyebrow" data-role="eyebrow">Escalation branch</div>
        <h3 data-role="title">Still unstable after the first IM dose</h3>
        <p data-role="body">One dose is often enough, but not always. Persistent symptoms mean the physiology is still active and the team needs to repeat treatment while reassessing airway and perfusion.</p>
        <div class="aax-panel__grid">
            <div class="aax-panel__fact">
                <span data-role="signal_label">What matters</span>
                <p data-role="signal">Repeated IM epinephrine is normal in ongoing anaphylaxis; it is not a sign that the diagnosis was wrong.</p>
            </div>
            <div class="aax-panel__fact">
                <span data-role="move_label">Best next move</span>
                <p data-role="move">Repeat IM epinephrine, keep the patient positioned safely, and add oxygen, fluids, and monitoring as indicated.</p>
            </div>
        </div>
    </div>
</div>
HTML,
        'pearl' => 'Escalation is not a sign that epinephrine failed. It means the reaction is severe enough to need the next layer of support.',
    ],
    [
        'nav_title' => 'Special Populations',
        'title_html' => '<i class="fas fa-users text-purple-400"></i> Special Populations',
        'subtitle' => 'Unique Considerations',
        'heading_html' => '<i class="fas fa-user-shield"></i> Modified Approaches',
        'extra_html' => '<div class="grid-2 mt-6"><div class="card"><h3 style="font-weight:700; margin-bottom:0.75rem;">Pregnancy</h3><ul class="space-y-2"><li>Epinephrine is still indicated and should not be delayed.</li><li>Use the left lateral position.</li><li>Reassess fetal status after stabilization.</li></ul></div><div class="card"><h3 style="font-weight:700; margin-bottom:0.75rem;">Pediatrics</h3><ul class="space-y-2"><li>Use weight-based dosing.</li><li>Auto-injectors simplify emergency use.</li><li>The lateral thigh remains the preferred IM site.</li></ul></div><div class="card"><h3 style="font-weight:700; margin-bottom:0.75rem;">Beta-Blockers</h3><ul class="space-y-2"><li>Expect resistance to epinephrine and possible bradycardia.</li><li>Glucagon is the classic workaround.</li></ul></div><div class="card"><h3 style="font-weight:700; margin-bottom:0.75rem;">Cardiac Disease</h3><ul class="space-y-2"><li>Epinephrine is still indicated.</li><li>Monitor carefully for ischemia and arrhythmia.</li></ul></div></div>',
        'content_html' => 'Special populations change tactics, not the diagnosis. Pregnancy, pediatrics, beta-blockade, and underlying cardiac disease all require nuance, but none should create hesitation about epinephrine when true anaphylaxis is present.',
        'pearl' => 'The common error in special populations is under-treatment. The correct move is usually careful treatment, not delayed treatment.',
    ],
    [
        'nav_title' => 'Mimics',
        'title_html' => '<i class="fas fa-stethoscope text-blue-400"></i> Differential Diagnosis',
        'subtitle' => 'What Else Could It Be?',
        'heading_html' => '<i class="fas fa-shuffle"></i> Mimics of Anaphylaxis',
        'extra_html' => '<div class="grid-2 mt-6"><div class="card" style="border-top: 4px solid #ef4444;"><h3 style="font-weight:700; margin-bottom:0.75rem;">Vasovagal Syncope</h3><p>Bradycardia, pallor, and no urticaria. Often looks very different from distributive shock.</p></div><div class="card" style="border-top: 4px solid #f59e0b;"><h3 style="font-weight:700; margin-bottom:0.75rem;">Asthma Attack</h3><p>Wheezing without skin findings or hypotension. Prior asthma history often dominates.</p></div><div class="card" style="border-top: 4px solid #3b82f6;"><h3 style="font-weight:700; margin-bottom:0.75rem;">Panic Attack</h3><p>Hyperventilation and paresthesias without objective findings or hemodynamic change.</p></div><div class="card" style="border-top: 4px solid #10b981;"><h3 style="font-weight:700; margin-bottom:0.75rem;">Scombroid Poisoning</h3><p>Histamine syndrome after spoiled fish. Often improves with antihistamines alone.</p></div></div><div class="highlight-box info mt-6"><h4 style="font-weight:700; margin-bottom:0.5rem;"><i class="fas fa-lightbulb"></i> Key Pearl</h4><p style="margin:0;">When the diagnosis is uncertain but the patient may have anaphylaxis, treating for anaphylaxis is usually the safer error.</p></div>',
        'content_html' => 'The differential matters, but the emergency threshold remains practical. If the patient may be dying from anaphylaxis, epinephrine is safer than overconfidence in a mimic.',
        'pearl' => 'The risk of undertreating real anaphylaxis is often greater than the risk of treating a mimic.',
    ],
    [
        'nav_title' => 'Auto-Injectors',
        'title_html' => '<i class="fas fa-syringe text-green-400"></i> Auto-Injectors',
        'subtitle' => 'EpiPen and Alternatives',
        'heading_html' => '<i class="fas fa-box-open"></i> Available Devices',
        'content_html' => 'Discharge planning must include device access and training. EpiPen, Auvi-Q, generic auto-injectors, and prefilled syringe approaches all exist, but the bedside teaching point is the same: the patient must leave knowing how and when to use epinephrine.',
        'extra_html' => '<div class="grid-2 mt-6"><div class="card"><h3 style="font-weight:700; margin-bottom:0.75rem;">EpiPen</h3><p>Standard adult and pediatric dosing. Inject into the outer thigh.</p></div><div class="card"><h3 style="font-weight:700; margin-bottom:0.75rem;">Auvi-Q</h3><p>Audio prompts support correct use under stress.</p></div><div class="card"><h3 style="font-weight:700; margin-bottom:0.75rem;">Generic Devices</h3><p>Lower-cost options with similar emergency value.</p></div><div class="card"><h3 style="font-weight:700; margin-bottom:0.75rem;">Prefilled Syringe</h3><p>Lower-cost but more training dependent.</p></div></div><div class="highlight-box warning mt-6"><h4 style="font-weight:700; margin-bottom:0.5rem;"><i class="fas fa-prescription-bottle"></i> Prescription rule</h4><p style="margin:0;">Prescribe two auto-injectors whenever possible because some patients need a second dose.</p></div>',
        'pearl' => 'A patient who leaves with a prescription but without real device teaching is still under-prepared.',
    ],
    [
        'nav_title' => 'Case and Prevention',
        'title_html' => '<i class="fas fa-user-injured text-red-400"></i> Case and Prevention',
        'subtitle' => 'Apply the reaction and plan the future',
        'heading_html' => '<i class="fas fa-shield-heart"></i> From acute case to safe discharge',
        'content_html' => 'A classic emergency scenario is the patient with hives, throat tightness, tachycardia, and hypotension minutes after a food exposure. The bedside answer is IM epinephrine first, then positioning, airway reassessment, oxygen when needed, fluids, and escalation. After stabilization, the work continues: allergist referral, avoidance education, device teaching, medical alert planning, and clear return precautions.',
        'micro_check' => [
            'tone' => 'danger',
            'eyebrow' => 'Case scenario',
            'title' => 'Quick First Action',
            'prompt' => 'A 28-year-old patient develops diffuse hives, throat tightness, tachycardia, and BP 78/50 ten minutes after eating shrimp. What is your first action?',
            'options' => [
                'A' => 'Check the airway and wait for more information',
                'B' => 'Give IM epinephrine immediately',
                'C' => 'Give diphenhydramine first',
                'D' => 'Lay the patient flat and reassess later',
            ],
            'answer' => 'B',
            'explanation' => 'This is classic anaphylactic shock. Airway and positioning matter, but the first treatment priority is immediate IM epinephrine.',
            'success_message' => 'Correct. Epinephrine comes first in this shock physiology.',
            'failure_message' => 'The case already meets a life-threatening threshold. Waiting on epinephrine is the dangerous mistake.',
        ],
        'pearl' => 'The acute case is only half the job. Safe discharge requires trigger education, two auto-injectors when possible, and clear emergency-care instructions.',
    ],
];

$quizData = [
    [
        'q' => 'What is the first-line medication for anaphylaxis?',
        'opts' => [
            'A' => 'Diphenhydramine',
            'B' => 'Methylprednisolone',
            'C' => 'Epinephrine',
            'D' => 'Albuterol',
        ],
        'ans' => 'C',
        'exp' => 'Epinephrine is the only medication that rapidly reverses the airway and shock physiology of anaphylaxis.',
    ],
    [
        'q' => 'Which finding most strongly represents dangerous respiratory compromise in anaphylaxis?',
        'opts' => [
            'A' => 'Runny nose',
            'B' => 'Sneezing',
            'C' => 'Stridor or wheezing',
            'D' => 'Itchy throat alone',
        ],
        'ans' => 'C',
        'exp' => 'Stridor and wheeze point to airway or bronchospastic compromise and should move the case into immediate emergency treatment.',
    ],
    [
        'q' => 'What is the correct adult IM epinephrine dose?',
        'opts' => [
            'A' => '0.1 mg',
            'B' => '0.3 to 0.5 mg',
            'C' => '1 mg',
            'D' => '0.01 mg/kg',
        ],
        'ans' => 'B',
        'exp' => 'The standard adult IM dose is 0.3 to 0.5 mg of the 1 mg/mL concentration into the anterolateral thigh.',
    ],
    [
        'q' => 'Why should a hypotensive anaphylaxis patient not sit or stand upright suddenly?',
        'opts' => [
            'A' => 'It may increase nausea',
            'B' => 'It can worsen venous collapse and precipitate arrest',
            'C' => 'It causes tachycardia only',
            'D' => 'It lowers oxygen saturation in every case',
        ],
        'ans' => 'B',
        'exp' => 'Abrupt upright posture can worsen venous return failure in severe vasodilation and contribute to cardiovascular collapse.',
    ],
    [
        'q' => 'How often may IM epinephrine be repeated if symptoms persist or recur?',
        'opts' => [
            'A' => 'Every 5 to 15 minutes',
            'B' => 'Every hour',
            'C' => 'Only once',
            'D' => 'Every 2 minutes',
        ],
        'ans' => 'A',
        'exp' => 'Repeat dosing every 5 to 15 minutes may be needed in ongoing or recurrent anaphylaxis while the patient is reassessed closely.',
    ],
];

$courseConfig = [
    'title' => 'Allergy & Anaphylaxis',
    'subtitle' => 'Recognition and Immediate Management',
    'author' => 'AAliMD',
    'year' => '2026',
    'theme' => 'theme-allergy.css',
    'estimated_minutes' => 20,
    'inline_style' => <<<'CSS'
.aax-lab {
    display: grid;
    gap: 1rem;
}

.aax-lab__intro {
    padding: 1rem 1.1rem;
    border-radius: 1.15rem;
    border: 1px solid rgba(239, 68, 68, 0.18);
    background: linear-gradient(135deg, rgba(239, 68, 68, 0.08), rgba(249, 115, 22, 0.08));
}

.aax-lab__eyebrow,
.aax-panel__eyebrow {
    display: inline-flex;
    font-size: 0.72rem;
    font-weight: 800;
    letter-spacing: 0.14em;
    text-transform: uppercase;
    color: var(--danger);
    margin-bottom: 0.5rem;
}

.aax-lab__intro h3,
.aax-panel h3 {
    margin: 0 0 0.45rem;
    font-size: 1.08rem;
    font-weight: 800;
    color: var(--text-main);
}

.aax-lab__intro p,
.aax-panel p {
    margin: 0;
    color: var(--text-muted);
    line-height: 1.6;
}

.aax-chip-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(170px, 1fr));
    gap: 0.85rem;
}

.aax-chip {
    appearance: none;
    border: 1px solid rgba(239, 68, 68, 0.16);
    border-radius: 1.05rem;
    padding: 0.95rem 1rem;
    text-align: left;
    cursor: pointer;
    color: var(--text-main);
    background: linear-gradient(180deg, rgba(255, 255, 255, 0.96), rgba(255, 247, 237, 0.96));
    box-shadow: 0 18px 34px rgba(15, 23, 42, 0.06);
    transition: transform 160ms ease, box-shadow 160ms ease, border-color 160ms ease, background 160ms ease;
}

.aax-chip:hover,
.aax-chip:focus-visible {
    transform: translateY(-1px);
    border-color: rgba(239, 68, 68, 0.42);
    box-shadow: 0 20px 36px rgba(239, 68, 68, 0.14);
    outline: none;
}

.aax-chip.is-active {
    border-color: rgba(220, 38, 38, 0.76);
    background: linear-gradient(180deg, rgba(254, 226, 226, 0.9), rgba(255, 237, 213, 0.92));
    box-shadow: 0 22px 40px rgba(220, 38, 38, 0.16);
}

.aax-chip__title {
    display: block;
    font-size: 0.98rem;
    font-weight: 800;
    margin-bottom: 0.35rem;
}

.aax-chip__meta {
    display: block;
    font-size: 0.83rem;
    color: var(--text-muted);
}

.aax-panel {
    border-radius: 1.15rem;
    border: 1px solid rgba(239, 68, 68, 0.18);
    background: linear-gradient(160deg, rgba(255, 251, 235, 0.96), rgba(255, 237, 213, 0.96));
    padding: 1.1rem 1.15rem;
    box-shadow: inset 0 1px 0 rgba(255, 255, 255, 0.72), 0 18px 34px rgba(15, 23, 42, 0.05);
}

.aax-panel__grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
    gap: 0.8rem;
    margin-top: 1rem;
}

.aax-panel__fact {
    padding: 0.9rem 0.95rem;
    border-radius: 0.95rem;
    background: rgba(255, 255, 255, 0.76);
    border: 1px solid rgba(251, 146, 60, 0.18);
}

.aax-panel__fact span {
    display: block;
    font-size: 0.72rem;
    font-weight: 800;
    letter-spacing: 0.12em;
    text-transform: uppercase;
    color: var(--text-muted);
    margin-bottom: 0.45rem;
}

:is(html[data-theme="dark"], html.dark-mode, body.dark-mode, .dark-mode) .aax-lab__intro,
:is(html[data-theme="dark"], html.dark-mode, body.dark-mode, .dark-mode) .aax-panel,
:is(html[data-theme="dark"], html.dark-mode, body.dark-mode, .dark-mode) .aax-chip,
:is(html[data-theme="dark"], html.dark-mode, body.dark-mode, .dark-mode) .aax-panel__fact {
    color: var(--text-main);
}

:is(html[data-theme="dark"], html.dark-mode, body.dark-mode, .dark-mode) .aax-lab__intro {
    background: linear-gradient(135deg, rgba(153, 27, 27, 0.24), rgba(194, 65, 12, 0.24));
}

:is(html[data-theme="dark"], html.dark-mode, body.dark-mode, .dark-mode) .aax-chip {
    background: linear-gradient(180deg, rgba(31, 41, 55, 0.96), rgba(69, 26, 3, 0.9));
}

:is(html[data-theme="dark"], html.dark-mode, body.dark-mode, .dark-mode) .aax-panel {
    background: linear-gradient(160deg, rgba(31, 41, 55, 0.96), rgba(120, 53, 15, 0.9));
}

:is(html[data-theme="dark"], html.dark-mode, body.dark-mode, .dark-mode) .aax-panel__fact {
    background: rgba(31, 41, 55, 0.7);
}
CSS,
    'inline_script' => <<<'JS'
(() => {
    const severityData = {
        allergy: {
            eyebrow: 'Severity sort',
            title: 'Likely allergic reaction only',
            body: 'Cutaneous symptoms alone without respiratory compromise, hypotension, or rapid progression may still be uncomfortable, but they are not automatically anaphylaxis.',
            signalLabel: 'What matters',
            signal: 'Do not overcall the physiology, but keep watching for progression if the story is evolving.',
            moveLabel: 'Best next move',
            move: 'Treat symptoms, reassess frequently, and escalate fast if airway, breathing, circulation, or rapid multi-system involvement appears.'
        },
        anaphylaxis: {
            eyebrow: 'Severity sort',
            title: 'Likely anaphylaxis',
            body: 'Acute exposure plus respiratory compromise, throat symptoms, or multi-system involvement is enough to act even before the picture becomes dramatic.',
            signalLabel: 'What matters',
            signal: 'You do not need every organ system or a perfect rash to justify treatment.',
            moveLabel: 'Best next move',
            move: 'Give IM epinephrine promptly and manage the patient like an unstable emergency until they prove otherwise.'
        },
        shock: {
            eyebrow: 'Severity sort',
            title: 'Anaphylactic shock',
            body: 'Hypotension, syncope, collapse, or rapidly worsening perfusion means the distributive shock physiology is already here.',
            signalLabel: 'What matters',
            signal: 'This is no longer a watch-and-see case. Delayed epinephrine becomes dangerous fast.',
            moveLabel: 'Best next move',
            move: 'IM epinephrine now, supine positioning, fluids, monitoring, and escalation for infusion-level support if needed.'
        },
        mimic: {
            eyebrow: 'Severity sort',
            title: 'Possible mimic',
            body: 'Vasovagal syncope, panic, asthma, or scombroid can mimic anaphylaxis, but the safer error is usually to treat when true anaphylaxis remains plausible.',
            signalLabel: 'What matters',
            signal: 'Diagnostic uncertainty does not protect the patient from airway edema or shock if you guess wrong.',
            moveLabel: 'Best next move',
            move: 'Keep mimics in mind, but do not let them become a reason to delay epinephrine when the patient may be dying from anaphylaxis.'
        }
    };

    const escalationData = {
        repeat: {
            eyebrow: 'Escalation branch',
            title: 'Still unstable after the first IM dose',
            body: 'One dose is often enough, but not always. Persistent symptoms mean the physiology is still active and the team needs to repeat treatment while reassessing airway and perfusion.',
            signalLabel: 'What matters',
            signal: 'Repeated IM epinephrine is normal in ongoing anaphylaxis; it is not a sign that the diagnosis was wrong.',
            moveLabel: 'Best next move',
            move: 'Repeat IM epinephrine, keep the patient positioned safely, and add oxygen, fluids, and monitoring as indicated.'
        },
        shock: {
            eyebrow: 'Escalation branch',
            title: 'Persistent hypotension',
            body: 'This is where distributive shock support becomes more aggressive and the bedside team should stop pretending this is still a routine allergy room case.',
            signalLabel: 'What matters',
            signal: 'Multiple IM doses plus fluids may still not fully reverse profound vasodilation.',
            moveLabel: 'Best next move',
            move: 'Prepare an IV epinephrine infusion, continue fluid resuscitation, and bring critical-care-level support into the room.'
        },
        beta: {
            eyebrow: 'Escalation branch',
            title: 'Patient on a beta-blocker',
            body: 'Beta-blockade can blunt the usual adrenergic response and make anaphylaxis look strangely resistant to epinephrine.',
            signalLabel: 'What matters',
            signal: 'Do not interpret poor response as proof the diagnosis is wrong if the presentation still fits.',
            moveLabel: 'Best next move',
            move: 'Continue epinephrine-based care, but add glucagon early when the response is inadequate.'
        },
        airway: {
            eyebrow: 'Escalation branch',
            title: 'Airway worsening',
            body: 'Hoarseness, stridor, progressive swelling, or increased work of breathing should move the team toward a planned airway rather than a panicked one.',
            signalLabel: 'What matters',
            signal: 'Waiting until the anatomy disappears is the wrong airway strategy in anaphylaxis.',
            moveLabel: 'Best next move',
            move: 'Call for skilled airway help early and prepare for a difficult airway while continuing epinephrine and supportive care.'
        }
    };

    const dispositionData = {
        brief: {
            eyebrow: 'Observation branch',
            title: 'Single-dose response with stable recovery',
            body: 'Many patients who respond promptly to one IM dose and stay stable can be observed for a shorter period, but they still need real reassessment.',
            signalLabel: 'What matters',
            signal: 'Improvement is reassuring, but observation should still be deliberate rather than rushed.',
            moveLabel: 'Best next move',
            move: 'Observe for an appropriate period, confirm symptom resolution, and prepare a strong discharge package before release.'
        },
        longer: {
            eyebrow: 'Observation branch',
            title: 'Severe or recurrent reaction',
            body: 'The more dramatic the reaction or the more repeat epinephrine it required, the longer the team should hesitate before discharge.',
            signalLabel: 'What matters',
            signal: 'These patients carry more risk of rebound or delayed deterioration.',
            moveLabel: 'Best next move',
            move: 'Extend observation and keep admission thresholds lower when the early course was severe or unstable.'
        },
        icu: {
            eyebrow: 'Observation branch',
            title: 'Infusion, airway, or shock-level support',
            body: 'Once the patient needs infusion support, advanced airway management, or remains hemodynamically unstable, this is no longer an ED observation case.',
            signalLabel: 'What matters',
            signal: 'Disposition now follows critical-care needs, not how much the rash improved.',
            moveLabel: 'Best next move',
            move: 'Admit to a monitored or ICU setting and continue aggressive reassessment.'
        },
        discharge: {
            eyebrow: 'Discharge branch',
            title: 'Safe discharge package',
            body: 'The patient should leave with more than reassurance: two auto-injectors when possible, device teaching, trigger guidance, follow-up, and return precautions.',
            signalLabel: 'What matters',
            signal: 'A prescription without teaching is an incomplete discharge.',
            moveLabel: 'Best next move',
            move: 'Teach when to use epinephrine, when to call EMS, and why persistent or recurrent symptoms mean immediate emergency care.'
        }
    };

    function bindAaxLab(selector, data) {
        document.querySelectorAll(selector).forEach((root) => {
            const chips = Array.from(root.querySelectorAll('.aax-chip'));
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

            if (chips[0]) {
                render(chips[0].dataset.key);
            }
        });
    }

    bindAaxLab('[data-aax-severity-root]', severityData);
    bindAaxLab('[data-aax-escalation-root]', escalationData);
    bindAaxLab('[data-aax-disposition-root]', dispositionData);
})();
JS,
    'hero' => [
        'icon' => 'fas fa-allergies',
        'section_icon' => 'fas fa-syringe',
        'headline' => 'Epinephrine First, Every Time the Physiology Demands It',
        'body_html' => 'Anaphylaxis is a severe, potentially life-threatening allergic reaction. Rapid recognition and immediate intervention with epinephrine are critical for survival. This course covers pathophysiology, triggers, clinical presentation, emergency management, and safe discharge planning.',
        'stats' => [
            ['icon' => 'fas fa-book-open', 'title' => count($allergySlides) . ' Learning Slides', 'text' => 'Recognition, treatment, escalation, and discharge planning'],
            ['icon' => 'fas fa-brain', 'title' => count($quizData) . ' Quiz Questions', 'text' => 'High-yield retention before completion'],
            ['icon' => 'fas fa-syringe', 'title' => 'Core Drug', 'text' => 'Built around epinephrine-first emergency care'],
        ],
        'callout_icon' => 'fas fa-bolt',
        'callout_title' => 'Critical Theme',
        'callout_tone' => 'danger',
        'callout_body_html' => 'When anaphylaxis is real or strongly possible, delayed epinephrine is more dangerous than decisive treatment.',
    ],
    'objectives' => [
        [
            'title' => 'Knowledge Goals',
            'icon' => 'fas fa-lightbulb',
            'tone' => 'warning',
            'items' => [
                'Recognize the physiology, triggers, and diagnostic pattern of anaphylaxis',
                'Differentiate first-line rescue therapy from supportive adjuncts',
                'Identify refractory presentations, special populations, and dangerous mimics',
            ],
        ],
        [
            'title' => 'Practice Goals',
            'icon' => 'fas fa-hand-holding-medical',
            'tone' => 'success',
            'items' => [
                'Give the correct IM epinephrine dose without delay',
                'Position, monitor, and escalate unstable patients safely',
                'Build a safe discharge plan with device teaching and clear return precautions',
            ],
        ],
    ],
    'slides' => $allergySlides,
    'summary' => [
        'core_points' => [
            'Epinephrine is first-line therapy and should not be delayed in true anaphylaxis',
            'Respiratory compromise, hypotension, and rapid progression are enough to act',
            'Adjunct therapies may help symptoms but do not replace epinephrine',
            'Observation and discharge planning should be risk-stratified',
        ],
        'pearl_points' => [
            'Treat the physiology you see, not the uncertainty you wish would disappear',
            'Do not sit or stand a hypotensive patient upright',
            'Glucagon matters when beta-blockade blunts epinephrine response',
            'Every discharge needs device education and return instructions',
        ],
        'callout_html' => 'Use the quiz to lock in the bedside rules that matter most: epinephrine first, correct positioning, correct dosing, and safe follow-through.',
    ],
    'quiz' => $quizData,
    'references' => [
        [
            'title' => 'Primary Guidelines',
            'icon' => 'fas fa-book-medical',
            'tone' => 'primary',
            'items' => [
                [
                    'text' => 'AAAAI/ACAAI Anaphylaxis: A 2023 practice parameter update',
                    'url' => 'https://pubmed.ncbi.nlm.nih.gov/38108678/',
                ],
                [
                    'text' => 'World Allergy Organization anaphylaxis guidance (updated statements)',
                    'url' => 'https://www.worldallergyorganizationjournal.org/',
                ],
                [
                    'text' => 'Resuscitation Council UK: Emergency treatment of anaphylaxis guidelines',
                    'url' => 'https://www.resus.org.uk/library/additional-guidance/guidance-anaphylaxis',
                ]
            ],
        ],
        [
            'title' => 'Clinical Use',
            'icon' => 'fas fa-syringe',
            'tone' => 'success',
            'items' => [
                [
                    'text' => 'IM epinephrine is first-line; antihistamines and steroids are adjuncts only',
                    'url' => 'https://pubmed.ncbi.nlm.nih.gov/38108678/',
                ],
                [
                    'text' => 'Risk-stratified observation and biphasic-reaction counseling after stabilization',
                    'url' => 'https://pubmed.ncbi.nlm.nih.gov/38108678/',
                ]
            ],
        ],
    ],
    'completion_cards' => [
        [
            'icon' => 'fas fa-syringe',
            'title' => 'First-Line Recognition',
            'text' => 'You can now identify when epinephrine must be given immediately.',
        ],
        [
            'icon' => 'fas fa-bed',
            'title' => 'Safer Positioning',
            'text' => 'You have a clearer approach to hypotension, airway risk, and post-treatment observation.',
        ],
        [
            'icon' => 'fas fa-shield-heart',
            'title' => 'Safer Discharge',
            'text' => 'You can now close the loop with device teaching, follow-up, and return precautions.',
        ],
    ],
    'completion_message' => 'You have successfully completed the Allergy & Anaphylaxis course.',
];

require_once __DIR__ . '/../../includes/course_shell_renderer.php';
