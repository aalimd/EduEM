<?php
/** @note PHP 8.4+ runtime target (EduBasic modernization) */
$shockSlides = [
    [
        'nav_title' => 'Why Shock Matters',
        'title_html' => '<i class="fas fa-bolt text-amber-200"></i> Why Shock Matters',
        'subtitle' => 'The critical patient in front of you',
        'heading_html' => '<i class="fas fa-heart-crack"></i> Perfusion failure is the real emergency',
        'content_html' => 'Shock is life-threatening circulatory failure that produces inadequate tissue perfusion and cellular hypoxia. The patient may still have a "normal" blood pressure early on, but the physiology is already failing. Early recognition and cause-directed resuscitation are the difference between salvageable organ injury and multi-organ collapse.',
        'extra_html' => <<<'HTML'
<div class="grid-2 mt-6">
    <div class="icon-card">
        <i class="fas fa-wave-square"></i>
        <h3>Perfusion Failure</h3>
        <p>Shock is not defined by hypotension alone. It is defined by failing oxygen delivery to tissues.</p>
    </div>
    <div class="icon-card">
        <i class="fas fa-stopwatch"></i>
        <h3>Time Sensitive</h3>
        <p>Every delay in resuscitation and source control increases the risk of irreversible organ injury.</p>
    </div>
</div>
HTML,
        'pearl' => 'Do not wait for profound hypotension before you call the patient "in shock." The bedside clues start earlier.',
    ],
    [
        'nav_title' => 'Definition',
        'title_html' => '<i class="fas fa-book-medical text-red-200"></i> Defining Shock',
        'subtitle' => 'More than low blood pressure',
        'heading_html' => '<i class="fas fa-triangle-exclamation"></i> Cellular hypoxia is the real endpoint',
        'content_html' => 'Shock is a state of cellular and tissue hypoxia caused by inadequate oxygen delivery, excess oxygen demand, or ineffective oxygen utilization. Hypotension is common, but compensated shock can exist with preserved blood pressure, especially in younger or previously healthy patients.',
        'extra_html' => <<<'HTML'
<div class="grid-2 mt-6">
    <div class="card" style="border-left: 4px solid var(--danger);">
        <h3 style="font-weight: 700; margin-bottom: 0.75rem;">Official Framing</h3>
        <p style="margin: 0;">Circulatory failure leads to impaired oxygen delivery and anaerobic metabolism, reflected by lactate rise, acidosis, organ dysfunction, and worsening perfusion markers.</p>
    </div>
    <div class="card" style="border-left: 4px solid var(--info);">
        <h3 style="font-weight: 700; margin-bottom: 0.75rem;">Why BP Misleads</h3>
        <p style="margin: 0;">Compensated vasoconstriction can temporarily preserve blood pressure while tissue perfusion continues to deteriorate.</p>
    </div>
</div>
HTML,
        'pearl' => 'If the skin is cool, mentation is changing, lactate is rising, and urine output is falling, the body is already telling you the blood pressure is not the whole story.',
    ],
    [
        'nav_title' => 'DO2 vs VO2',
        'title_html' => '<i class="fas fa-scale-balanced text-cyan-100"></i> DO2 vs VO2',
        'subtitle' => 'Supply and demand',
        'heading_html' => '<i class="fas fa-arrows-left-right-to-line"></i> Shock begins when delivery can no longer meet demand',
        'content_html' => 'Oxygen delivery depends on cardiac output, hemoglobin, and oxygen saturation. Oxygen consumption rises with fever, seizures, agitation, pain, and work of breathing. Shock occurs when delivery falls below demand or tissues can no longer use oxygen effectively.',
        'extra_html' => <<<'HTML'
<div class="grid-2 mt-6">
    <div class="card">
        <h3 style="font-weight: 700; margin-bottom: 0.75rem;">Oxygen Delivery (DO2)</h3>
        <ul class="space-y-2">
            <li>Cardiac output = heart rate x stroke volume</li>
            <li>Hemoglobin concentration and oxygen carrying capacity</li>
            <li>Oxygen saturation and effective gas exchange</li>
        </ul>
    </div>
    <div class="card">
        <h3 style="font-weight: 700; margin-bottom: 0.75rem;">Oxygen Consumption (VO2)</h3>
        <ul class="space-y-2">
            <li>Fever, infection, and systemic inflammation</li>
            <li>Agitation, seizures, pain, and anxiety</li>
            <li>Increased work of breathing</li>
        </ul>
    </div>
</div>
HTML,
        'flashcards' => [
            [
                'tone' => 'info',
                'front_eyebrow' => 'Delivery',
                'front_title' => 'Three major DO2 drivers',
                'front_body' => 'Pause before you flip.',
                'back_eyebrow' => 'Answer',
                'back_title' => 'Cardiac output, hemoglobin, oxygen saturation',
                'back_body' => 'When any of these fail, delivery falls and shock physiology worsens.',
            ],
            [
                'tone' => 'warning',
                'front_eyebrow' => 'Demand',
                'front_title' => 'What raises VO2?',
                'front_body' => 'Name the common bedside drivers.',
                'back_eyebrow' => 'Answer',
                'back_title' => 'Fever, agitation, seizures, pain, work of breathing',
                'back_body' => 'Reducing demand can be just as important as increasing delivery.',
            ],
        ],
        'pearl' => 'Shock resuscitation is often two-sided: improve delivery and blunt demand at the same time.',
    ],
    [
        'nav_title' => 'Stages',
        'title_html' => '<i class="fas fa-hourglass-half text-green-200"></i> Stages of Shock',
        'subtitle' => 'The window of opportunity',
        'heading_html' => '<i class="fas fa-chart-line"></i> Compensation fails in predictable steps',
        'content_html' => 'Shock often evolves through compensated, decompensated, and then irreversible stages. Early catecholamine compensation can preserve pressure temporarily, but once organ dysfunction and acidosis accelerate, the patient becomes much harder to recover.',
        'extra_html' => <<<'HTML'
<div class="space-y-4 mt-6">
    <div class="card" style="border-left: 4px solid var(--success);">
        <h3 style="font-weight: 700; margin-bottom: 0.5rem; color: var(--success-dark);">1. Compensated Shock</h3>
        <p style="margin: 0;">Tachycardia, vasoconstriction, cool skin, anxiety, and preserved blood pressure can all coexist.</p>
    </div>
    <div class="card" style="border-left: 4px solid var(--warning);">
        <h3 style="font-weight: 700; margin-bottom: 0.5rem; color: var(--warning);">2. Decompensated Shock</h3>
        <p style="margin: 0;">Hypotension, altered mentation, oliguria, and worsening acidosis signal failing compensation.</p>
    </div>
    <div class="card" style="border-left: 4px solid var(--danger);">
        <h3 style="font-weight: 700; margin-bottom: 0.5rem; color: var(--danger-dark);">3. Irreversible Shock</h3>
        <p style="margin: 0;">Multi-organ failure and profound cellular injury continue despite aggressive resuscitation.</p>
    </div>
</div>
HTML,
        'pearl' => 'The best time to change shock trajectory is while the patient still looks "compensated."',
    ],
    [
        'nav_title' => 'Four Families',
        'title_html' => '<i class="fas fa-sitemap text-amber-200"></i> The Four Shock Families',
        'subtitle' => 'A classification system that guides action',
        'heading_html' => '<i class="fas fa-layer-group"></i> Pump, tank, pipes, or obstruction',
        'content_html' => 'Every undifferentiated shock patient should be sorted quickly into four major physiology buckets: hypovolemic, cardiogenic, distributive, or obstructive. This framing makes the first resuscitation moves safer and faster.',
        'extra_html' => <<<'HTML'
<div class="grid-2 mt-6">
    <div class="icon-card">
        <i class="fas fa-tint"></i>
        <h3>Hypovolemic</h3>
        <p>The tank is empty. Volume loss lowers preload and cardiac output.</p>
    </div>
    <div class="icon-card">
        <i class="fas fa-heartbeat"></i>
        <h3>Cardiogenic</h3>
        <p>The pump is failing. Congestion rises while forward flow falls.</p>
    </div>
    <div class="icon-card">
        <i class="fas fa-network-wired"></i>
        <h3>Distributive</h3>
        <p>The pipes are too dilated. Effective preload and vascular tone collapse.</p>
    </div>
    <div class="icon-card">
        <i class="fas fa-road-barrier"></i>
        <h3>Obstructive</h3>
        <p>Blood flow is mechanically blocked. The fix is usually urgent decompression or reperfusion.</p>
    </div>
</div>
<div class="shx-interactive-block mt-6" data-shx-family-root>
    <div class="shx-choice-grid">
        <button type="button" class="shx-choice is-active" data-shx-family="hypovolemic">
            <span class="shx-choice-icon"><i class="fas fa-tint"></i></span>
            <span class="shx-choice-body">
                <strong>Hypovolemic</strong>
                <span>Empty tank, low preload</span>
            </span>
        </button>
        <button type="button" class="shx-choice" data-shx-family="cardiogenic">
            <span class="shx-choice-icon"><i class="fas fa-heart-crack"></i></span>
            <span class="shx-choice-body">
                <strong>Cardiogenic</strong>
                <span>Broken pump, rising congestion</span>
            </span>
        </button>
        <button type="button" class="shx-choice" data-shx-family="distributive">
            <span class="shx-choice-icon"><i class="fas fa-network-wired"></i></span>
            <span class="shx-choice-body">
                <strong>Distributive</strong>
                <span>Leaky or too-wide pipes</span>
            </span>
        </button>
        <button type="button" class="shx-choice" data-shx-family="obstructive">
            <span class="shx-choice-icon"><i class="fas fa-road-barrier"></i></span>
            <span class="shx-choice-body">
                <strong>Obstructive</strong>
                <span>Mechanical block to flow</span>
            </span>
        </button>
    </div>
    <div class="shx-detail-panel">
        <div data-shx-family-detail="hypovolemic">
            <h4>Hypovolemic shock</h4>
            <p>The old course got this right in one sentence: the tank is empty. The key move is replacing the right thing while stopping ongoing loss.</p>
            <ul class="space-y-2 mt-4">
                <li><strong>Common clues:</strong> cool skin, flat neck veins, bleeding, dehydration, GI loss, burns</li>
                <li><strong>Hemodynamics:</strong> low preload, low output, compensatory high SVR</li>
                <li><strong>Best first move:</strong> blood for blood loss, crystalloid for non-hemorrhagic loss, source control in parallel</li>
            </ul>
        </div>
        <div data-shx-family-detail="cardiogenic" hidden>
            <h4>Cardiogenic shock</h4>
            <p>Here the pump is failing. Congestion rises while forward flow falls, so reflex fluid loading can make the physiology worse instead of better.</p>
            <ul class="space-y-2 mt-4">
                <li><strong>Common clues:</strong> wet lungs, rising JVP, ischemic story, poor squeeze, malignant arrhythmia</li>
                <li><strong>Hemodynamics:</strong> high filling pressure, low output, usually high SVR</li>
                <li><strong>Best first move:</strong> cautious preload assessment, vasoactive support, reperfusion or mechanical escalation when needed</li>
            </ul>
        </div>
        <div data-shx-family-detail="distributive" hidden>
            <h4>Distributive shock</h4>
            <p>The blood volume may still be present, but functionally it is in the wrong place because vascular tone has collapsed or capillary leak is dominating.</p>
            <ul class="space-y-2 mt-4">
                <li><strong>Common clues:</strong> warm skin early, sepsis, anaphylaxis, neurogenic pattern</li>
                <li><strong>Hemodynamics:</strong> low SVR, low effective preload, sometimes normal or high output early</li>
                <li><strong>Best first move:</strong> treat the cause fast, support with fluids when appropriate, and start norepinephrine or IM epinephrine when indicated</li>
            </ul>
        </div>
        <div data-shx-family-detail="obstructive" hidden>
            <h4>Obstructive shock</h4>
            <p>This is the family where the pressor is not the main fix. Tamponade, tension pneumothorax, and massive PE need decompression or reperfusion logic.</p>
            <ul class="space-y-2 mt-4">
                <li><strong>Common clues:</strong> JVD, RV strain, unilateral absent breath sounds, tamponade physiology</li>
                <li><strong>Hemodynamics:</strong> impaired filling or outflow, low output, compensatory high SVR</li>
                <li><strong>Best first move:</strong> release the obstruction instead of endlessly escalating medication</li>
            </ul>
        </div>
    </div>
</div>
HTML,
        'pearl' => 'Ask yourself: is the problem empty tank, broken pump, leaky pipes, or blocked flow? That one question organizes the first minutes.',
    ],
    [
        'nav_title' => 'Hypovolemia',
        'title_html' => '<i class="fas fa-droplet text-blue-100"></i> Hypovolemic Shock',
        'subtitle' => 'The empty tank',
        'heading_html' => '<i class="fas fa-person-falling-burst"></i> Causes and physiology',
        'content_html' => 'Hypovolemic shock results from reduced preload due to blood loss or non-hemorrhagic fluid loss. Common causes include trauma, GI bleeding, ectopic pregnancy, dehydration, severe vomiting or diarrhea, burns, and third-spacing states such as pancreatitis.',
        'extra_html' => <<<'HTML'
<div class="grid-2 mt-6">
    <div class="card">
        <h3 style="font-weight: 700; margin-bottom: 0.75rem;">Mechanisms</h3>
        <ul class="space-y-2">
            <li><strong>Hemorrhagic:</strong> Trauma, GI bleed, ruptured AAA, ectopic pregnancy</li>
            <li><strong>Non-hemorrhagic:</strong> Dehydration, burns, GI losses, third-spacing</li>
        </ul>
    </div>
    <div class="card">
        <h3 style="font-weight: 700; margin-bottom: 0.75rem;">Hemodynamics</h3>
        <ul class="space-y-2">
            <li>Low preload and low filling pressures</li>
            <li>Reduced cardiac output</li>
            <li>Compensatory increase in SVR</li>
        </ul>
    </div>
</div>
HTML,
        'pearl' => 'The treatment principle is simple: replace what was lost and stop ongoing loss.',
    ],
    [
        'nav_title' => 'Hemorrhage',
        'title_html' => '<i class="fas fa-tint text-red-200"></i> Hemorrhagic Shock',
        'subtitle' => 'Stop the bleed',
        'heading_html' => '<i class="fas fa-syringe"></i> ATLS pattern recognition and massive transfusion',
        'content_html' => 'Hemorrhagic shock is time-critical blood loss. Tachycardia, narrowing pulse pressure, altered mentation, cool skin, and worsening lactate should push you toward blood products, hemorrhage control, and activation of local trauma pathways rather than reflex large-volume crystalloid.',
        'extra_html' => <<<'HTML'
<div class="card mt-6">
    <h3 style="font-weight: 700; margin-bottom: 1rem;">ATLS Hemorrhage Snapshot</h3>
    <div class="overflow-x-auto">
        <table class="w-full text-left border-collapse">
            <thead>
                <tr class="bg-gray-50 dark:bg-gray-800">
                    <th class="p-3 border-b">Class</th>
                    <th class="p-3 border-b">Estimated Loss</th>
                    <th class="p-3 border-b">Heart Rate</th>
                    <th class="p-3 border-b">Mental Status</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td class="p-3 border-b border-gray-200 dark:border-gray-700 font-semibold">I</td>
                    <td class="p-3 border-b border-gray-200 dark:border-gray-700">&lt; 15%</td>
                    <td class="p-3 border-b border-gray-200 dark:border-gray-700">&lt; 100</td>
                    <td class="p-3 border-b border-gray-200 dark:border-gray-700">Anxious</td>
                </tr>
                <tr>
                    <td class="p-3 border-b border-gray-200 dark:border-gray-700 font-semibold">II</td>
                    <td class="p-3 border-b border-gray-200 dark:border-gray-700">15-30%</td>
                    <td class="p-3 border-b border-gray-200 dark:border-gray-700">&gt; 100</td>
                    <td class="p-3 border-b border-gray-200 dark:border-gray-700">Agitated</td>
                </tr>
                <tr>
                    <td class="p-3 border-b border-gray-200 dark:border-gray-700 font-semibold">III</td>
                    <td class="p-3 border-b border-gray-200 dark:border-gray-700">30-40%</td>
                    <td class="p-3 border-b border-gray-200 dark:border-gray-700">&gt; 120</td>
                    <td class="p-3 border-b border-gray-200 dark:border-gray-700">Confused</td>
                </tr>
                <tr>
                    <td class="p-3 font-semibold">IV</td>
                    <td class="p-3">&gt; 40%</td>
                    <td class="p-3">&gt; 140</td>
                    <td class="p-3">Lethargic</td>
                </tr>
            </tbody>
        </table>
    </div>
</div>
<div class="highlight-box danger mt-6">
    <h4 style="font-weight: 700; margin-bottom: 0.5rem;"><i class="fas fa-briefcase-medical"></i> Massive Transfusion</h4>
    <p style="margin: 0;">Trigger balanced component therapy or whole blood per local protocol when life-threatening hemorrhage is suspected, and prioritize hemorrhage control in parallel.</p>
</div>
HTML,
        'flashcards' => [
            [
                'tone' => 'danger',
                'front_eyebrow' => 'Resuscitation',
                'front_title' => 'Best initial fluid in major traumatic hemorrhage?',
                'front_body' => 'Crystalloid habit can worsen coagulopathy.',
                'back_eyebrow' => 'Answer',
                'back_title' => 'Blood products or whole blood per protocol',
                'back_body' => 'Large-volume crystalloid worsens dilution and coagulopathy in major hemorrhage.',
            ],
            [
                'tone' => 'warning',
                'front_eyebrow' => 'Adjunct',
                'front_title' => 'When to think TXA',
                'front_body' => 'Flip if you need the memory cue.',
                'back_eyebrow' => 'Answer',
                'back_title' => 'Early in eligible traumatic hemorrhage',
                'back_body' => 'Give it according to local protocol and timing criteria rather than as a delayed afterthought.',
            ],
        ],
        'pearl' => 'In hemorrhagic shock, definitive treatment is blood plus source control, not just better blood pressure.',
    ],
    [
        'nav_title' => 'Cardiogenic',
        'title_html' => '<i class="fas fa-heartbeat text-red-200"></i> Cardiogenic Shock',
        'subtitle' => 'The broken pump',
        'heading_html' => '<i class="fas fa-heart-crack"></i> Low output with rising congestion',
        'content_html' => 'Cardiogenic shock follows pump failure from myocardial infarction, myocarditis, cardiomyopathy, acute valvular catastrophe, or malignant arrhythmia. These patients often have elevated filling pressures, low cardiac output, pulmonary edema, and high mortality without rapid reperfusion or advanced support.',
        'extra_html' => <<<'HTML'
<div class="grid-2 mt-6">
    <div class="card">
        <h3 style="font-weight: 700; margin-bottom: 0.75rem;">Mechanisms</h3>
        <ul class="space-y-2">
            <li><strong>Myopathic:</strong> MI, myocarditis, cardiomyopathy</li>
            <li><strong>Mechanical:</strong> Acute MR/AR, VSD rupture</li>
            <li><strong>Arrhythmic:</strong> VT/VF, complete heart block</li>
        </ul>
    </div>
    <div class="card">
        <h3 style="font-weight: 700; margin-bottom: 0.75rem;">Hemodynamics</h3>
        <ul class="space-y-2">
            <li>High filling pressures and venous congestion</li>
            <li>Low cardiac output</li>
            <li>Compensatory vasoconstriction and rising SVR</li>
        </ul>
    </div>
</div>
HTML,
        'pearl' => 'Do not reflex large fluid boluses into pulmonary edema and rising JVP. These patients need careful preload assessment and definitive cause-directed therapy.',
    ],
    [
        'nav_title' => 'Mechanical Support',
        'title_html' => '<i class="fas fa-gears text-blue-100"></i> Mechanical Support',
        'subtitle' => 'When drugs are not enough',
        'heading_html' => '<i class="fas fa-lungs"></i> Device therapy in refractory cardiogenic shock',
        'content_html' => 'Mechanical circulatory support is considered when shock persists despite vasoactive support and cause-directed therapy. Device choice depends on the physiology, local expertise, and the path to reperfusion or recovery.',
        'extra_html' => <<<'HTML'
<div class="grid-1 mt-6">
    <div class="card">
        <h3 style="font-weight: 700; margin-bottom: 0.5rem;">IABP</h3>
        <p style="margin: 0;">Augments coronary perfusion and decreases afterload, but provides only modest cardiac output support.</p>
    </div>
    <div class="card">
        <h3 style="font-weight: 700; margin-bottom: 0.5rem;">Impella</h3>
        <p style="margin: 0;">Micro-axial pump that unloads the left ventricle and provides stronger forward flow support.</p>
    </div>
    <div class="card">
        <h3 style="font-weight: 700; margin-bottom: 0.5rem;">VA-ECMO</h3>
        <p style="margin: 0;">Full heart-lung support for profoundly unstable patients, usually in specialized centers.</p>
    </div>
</div>
HTML,
        'pearl' => 'Mechanical support is not a rescue button to press late. Early escalation and early specialist consultation matter.',
    ],
    [
        'nav_title' => 'Distributive',
        'title_html' => '<i class="fas fa-network-wired text-purple-200"></i> Distributive Shock',
        'subtitle' => 'The leaky or too-wide pipes',
        'heading_html' => '<i class="fas fa-arrows-turn-right"></i> Vasodilation, relative hypovolemia, and maldistribution',
        'content_html' => 'Distributive shock includes septic, anaphylactic, and neurogenic physiology. Effective preload falls, vascular tone collapses, and early cardiac output may be normal or high before later decompensation. Resuscitation focuses on rapid cause recognition, vasopressors, and targeted therapy.',
        'extra_html' => <<<'HTML'
<div class="grid-2 mt-6">
    <div class="card">
        <h3 style="font-weight: 700; margin-bottom: 0.75rem;">Mechanisms</h3>
        <ul class="space-y-2">
            <li>Sepsis and inflammatory vasoplegia</li>
            <li>Anaphylaxis with histamine-mediated vasodilation and capillary leak</li>
            <li>Neurogenic shock after spinal cord injury with loss of sympathetic tone</li>
        </ul>
    </div>
    <div class="card">
        <h3 style="font-weight: 700; margin-bottom: 0.75rem;">Hemodynamics</h3>
        <ul class="space-y-2">
            <li>Low effective preload</li>
            <li>Low SVR</li>
            <li>Often high or normal cardiac output early</li>
        </ul>
    </div>
</div>
HTML,
        'pearl' => 'In distributive shock, the blood volume may be present but functionally in the wrong place.',
    ],
    [
        'nav_title' => 'Sepsis, Epi, Neuro',
        'title_html' => '<i class="fas fa-truck-medical text-violet-200"></i> Distributive Details',
        'subtitle' => 'Sepsis, anaphylaxis, and neurogenic shock',
        'heading_html' => '<i class="fas fa-list-check"></i> Recognize the subtype and move fast',
        'content_html' => 'Septic shock needs immediate cultures when feasible, broad-spectrum antibiotics, crystalloid resuscitation, lactate-guided reassessment, and early norepinephrine. Anaphylactic shock needs intramuscular epinephrine immediately. Neurogenic shock classically presents with hypotension, warm skin, and bradycardia after spinal injury and still demands exclusion of hemorrhage first.',
        'extra_html' => <<<'HTML'
<div class="grid-3 mt-6">
    <div class="card" style="border-top: 4px solid var(--primary);">
        <h3 style="font-weight: 700; margin-bottom: 0.75rem;">Septic Shock</h3>
        <p>Measure lactate, obtain cultures when that does not meaningfully delay care, begin broad-spectrum antibiotics, give early crystalloids, and add norepinephrine if MAP stays low.</p>
    </div>
    <div class="card" style="border-top: 4px solid var(--danger);">
        <h3 style="font-weight: 700; margin-bottom: 0.75rem;">Anaphylaxis</h3>
        <p>Give IM epinephrine 0.3-0.5 mg to the mid-outer thigh. There are no absolute contraindications when true anaphylaxis is present.</p>
    </div>
    <div class="card" style="border-top: 4px solid var(--warning);">
        <h3 style="font-weight: 700; margin-bottom: 0.75rem;">Neurogenic Shock</h3>
        <p>Warm skin plus bradycardia and hypotension after spinal injury should raise concern, but hemorrhage must still be ruled out first.</p>
    </div>
</div>
HTML,
        'micro_check' => [
            'tone' => 'warning',
            'eyebrow' => 'Subtype check',
            'title' => 'Quick Neurogenic Shock Decision',
            'prompt' => 'Which presentation most strongly fits neurogenic shock?',
            'options' => [
                'A' => 'Tachycardia, cool skin, narrow pulse pressure after GI bleed',
                'B' => 'Bradycardia, hypotension, warm dry skin after spinal trauma',
                'C' => 'Hypotension, hives, and wheezing after antibiotic exposure',
                'D' => 'JVD, muffled heart sounds, and hypotension after penetrating chest trauma',
            ],
            'answer' => 'B',
            'explanation' => 'Neurogenic shock reflects loss of sympathetic tone, so the unusual clue is bradycardia with hypotension and warm skin. In trauma, hemorrhage still needs exclusion first.',
            'success_message' => 'Correct. Bradycardia plus warm vasodilated skin is the classic neurogenic pattern.',
            'failure_message' => 'Look for the loss of sympathetic tone pattern: hypotension with bradycardia and warm skin.',
        ],
        'pearl' => 'Distributive shock treatment changes dramatically once you identify the subtype, so naming the physiology early matters.',
    ],
    [
        'nav_title' => 'Obstructive',
        'title_html' => '<i class="fas fa-road-barrier text-orange-200"></i> Obstructive Shock',
        'subtitle' => 'The blocked pipe',
        'heading_html' => '<i class="fas fa-lock"></i> Mechanical blockage of circulation',
        'content_html' => 'Obstructive shock is caused by impaired filling or outflow from tension pneumothorax, cardiac tamponade, or massive pulmonary embolism. The central problem is mechanical, so the definitive treatment is relief of the obstruction rather than a better vasopressor dose.',
        'extra_html' => <<<'HTML'
<div class="grid-2 mt-6">
    <div class="card">
        <h3 style="font-weight: 700; margin-bottom: 0.75rem;">Mechanisms</h3>
        <ul class="space-y-2">
            <li>Cardiac tamponade compressing the right heart</li>
            <li>Tension pneumothorax kinking venous return</li>
            <li>Massive PE blocking right ventricular outflow</li>
        </ul>
    </div>
    <div class="card">
        <h3 style="font-weight: 700; margin-bottom: 0.75rem;">Hemodynamics</h3>
        <ul class="space-y-2">
            <li>High right-sided filling pressure and JVD</li>
            <li>Low cardiac output</li>
            <li>High SVR as compensation</li>
        </ul>
    </div>
</div>
HTML,
        'pearl' => 'If the diagnosis is obstructive shock, ask what you need to release or reperfuse right now.',
    ],
    [
        'nav_title' => 'Obstructive Emergencies',
        'title_html' => '<i class="fas fa-triangle-exclamation text-yellow-200"></i> Obstructive Emergencies',
        'subtitle' => 'Specific bedside actions',
        'heading_html' => '<i class="fas fa-kit-medical"></i> Tamponade, PE, and tension pneumothorax',
        'content_html' => 'Cardiac tamponade classically presents with hypotension, JVD, and muffled heart sounds. Massive pulmonary embolism presents with shock plus right-heart strain. Tension pneumothorax remains a clinical diagnosis that should be decompressed immediately, not after imaging delay.',
        'extra_html' => <<<'HTML'
<div class="grid-2 mt-6">
    <div class="card">
        <h3 style="font-weight: 700; margin-bottom: 0.75rem;">Cardiac Tamponade</h3>
        <ul class="space-y-2">
            <li>Beck triad: hypotension, JVD, muffled heart sounds</li>
            <li>ECG may show low voltage or electrical alternans</li>
            <li>Definitive treatment is pericardiocentesis</li>
        </ul>
    </div>
    <div class="card">
        <h3 style="font-weight: 700; margin-bottom: 0.75rem;">Massive PE and Tension PTX</h3>
        <ul class="space-y-2">
            <li>High-risk PE may require systemic lysis or catheter-based reperfusion</li>
            <li>Tension pneumothorax requires immediate decompression then tube thoracostomy</li>
            <li>Do not wait for a confirmatory X-ray in the crashing patient</li>
        </ul>
    </div>
</div>
HTML,
        'pearl' => 'Mechanical shock dies from delay. The bedside procedure or reperfusion pathway is the treatment.',
    ],
    [
        'nav_title' => 'Assessment',
        'title_html' => '<i class="fas fa-stethoscope text-cyan-100"></i> Bedside Assessment',
        'subtitle' => 'The shock exam',
        'heading_html' => '<i class="fas fa-clipboard-check"></i> Pattern recognition starts with the body',
        'content_html' => 'The shock exam should deliberately check mental status, skin temperature, capillary refill, pulse character, urine output, work of breathing, JVP, and blood pressure trends. Tachycardia usually appears before hypotension. Oliguria and confusion are perfusion problems until proven otherwise.',
        'extra_html' => <<<'HTML'
<div class="grid-2 mt-6">
    <div class="card">
        <h3 style="font-weight: 700; margin-bottom: 0.75rem;">Physical Clues</h3>
        <ul class="space-y-2">
            <li>Altered mental status: anxiety, confusion, obtundation</li>
            <li>Cool clammy skin in hypovolemia and cardiogenic states</li>
            <li>Warm flushed skin in early distributive states</li>
            <li>Urine output under 0.5 mL/kg/hr suggests underperfusion</li>
        </ul>
    </div>
    <div class="card">
        <h3 style="font-weight: 700; margin-bottom: 0.75rem;">Shock Index</h3>
        <p style="margin-bottom: 0.75rem;"><strong>Shock Index = HR / SBP</strong></p>
        <ul class="space-y-2">
            <li>Normal roughly 0.5-0.7</li>
            <li>&gt; 0.9 suggests danger and possible occult shock</li>
            <li>Example: HR 100 with SBP 100 gives an index of 1.0</li>
        </ul>
    </div>
</div>
<div class="shx-interactive-block mt-6" data-shx-profile-root>
    <div class="shx-choice-grid shx-choice-grid--compact">
        <button type="button" class="shx-choice is-active" data-shx-profile="cold">
            <span class="shx-choice-icon"><i class="fas fa-temperature-quarter"></i></span>
            <span class="shx-choice-body">
                <strong>Cold Shock Profile</strong>
                <span>Cool, clammy, narrow perfusion</span>
            </span>
        </button>
        <button type="button" class="shx-choice" data-shx-profile="warm">
            <span class="shx-choice-icon"><i class="fas fa-temperature-high"></i></span>
            <span class="shx-choice-body">
                <strong>Warm Shock Profile</strong>
                <span>Vasodilated, distributive look</span>
            </span>
        </button>
        <button type="button" class="shx-choice" data-shx-profile="congested">
            <span class="shx-choice-icon"><i class="fas fa-lungs"></i></span>
            <span class="shx-choice-body">
                <strong>JVD / Congestion Profile</strong>
                <span>Pump or blockage problem</span>
            </span>
        </button>
        <button type="button" class="shx-choice" data-shx-profile="occult">
            <span class="shx-choice-icon"><i class="fas fa-eye"></i></span>
            <span class="shx-choice-body">
                <strong>Occult Shock Profile</strong>
                <span>Vitals look “okay,” physiology does not</span>
            </span>
        </button>
    </div>
    <div class="shx-detail-panel">
        <div data-shx-profile-detail="cold">
            <h4>Cold shock profile</h4>
            <p>Cool clammy skin, delayed capillary refill, narrow pulse pressure, and dropping urine output usually mean the body is clamping down to preserve core perfusion.</p>
            <ul class="space-y-2 mt-4">
                <li><strong>Think of:</strong> hypovolemic or cardiogenic physiology first</li>
                <li><strong>Best next move:</strong> ask whether the patient needs volume, blood, or pump support</li>
            </ul>
        </div>
        <div data-shx-profile-detail="warm" hidden>
            <h4>Warm shock profile</h4>
            <p>Warm flushed skin with hypotension is the classic distributive look, especially in early sepsis or neurogenic states before the patient cools off later.</p>
            <ul class="space-y-2 mt-4">
                <li><strong>Think of:</strong> sepsis, anaphylaxis, neurogenic shock</li>
                <li><strong>Best next move:</strong> identify the subtype quickly because the treatment path changes immediately</li>
            </ul>
        </div>
        <div data-shx-profile-detail="congested" hidden>
            <h4>Congested or JVD-heavy profile</h4>
            <p>Distended neck veins, pulmonary edema, or a plethoric IVC should slow any reflex fluid push and make you think broken pump or blocked circulation.</p>
            <ul class="space-y-2 mt-4">
                <li><strong>Think of:</strong> cardiogenic shock, tamponade, tension pneumothorax, massive PE</li>
                <li><strong>Best next move:</strong> use ultrasound, ECG, and the chest exam to sort pump failure from obstruction</li>
            </ul>
        </div>
        <div data-shx-profile-detail="occult" hidden>
            <h4>Occult shock profile</h4>
            <p>This was one of the old deck’s strongest lessons: a normal-looking blood pressure can hide dangerous physiology when tachycardia, mentation change, skin signs, or shock index are already off.</p>
            <ul class="space-y-2 mt-4">
                <li><strong>Think of:</strong> compensated hemorrhage, early sepsis, young trauma patients, hidden underperfusion</li>
                <li><strong>Best next move:</strong> trust trend data, shock index, and bedside physiology instead of waiting for dramatic hypotension</li>
            </ul>
        </div>
    </div>
</div>
HTML,
        'flashcards' => [
            [
                'tone' => 'warning',
                'front_eyebrow' => 'Threshold',
                'front_title' => 'Shock index danger zone',
                'front_body' => 'What value should make you uneasy?',
                'back_eyebrow' => 'Answer',
                'back_title' => 'Greater than 0.9',
                'back_body' => 'A concerning shock index can unmask occult shock before the pressure crashes.',
            ],
        ],
        'pearl' => 'When the vitals look "okay" but the shock index, mentation, and skin exam do not, trust the physiology.',
    ],
    [
        'nav_title' => 'RUSH Exam',
        'title_html' => '<i class="fas fa-wave-square text-blue-100"></i> RUSH Exam',
        'subtitle' => 'Pump, tank, and pipes',
        'heading_html' => '<i class="fas fa-magnifying-glass-chart"></i> Ultrasound for undifferentiated shock',
        'content_html' => 'The RUSH exam helps sort undifferentiated shock using rapid ultrasound of the pump, tank, and pipes. It supports early classification, but like every bedside tool it should be interpreted with the entire clinical picture.',
        'extra_html' => <<<'HTML'
<div class="grid-3 mt-6">
    <div class="card">
        <h3 style="font-weight: 700; margin-bottom: 0.75rem;">Pump</h3>
        <p style="margin: 0;">Look for contractility, right-heart strain, and pericardial effusion.</p>
    </div>
    <div class="card">
        <h3 style="font-weight: 700; margin-bottom: 0.75rem;">Tank</h3>
        <p style="margin: 0;">Assess IVC behavior, free fluid, and clues to preload state or hemorrhage.</p>
    </div>
    <div class="card">
        <h3 style="font-weight: 700; margin-bottom: 0.75rem;">Pipes</h3>
        <p style="margin: 0;">Check the aorta and major veins for aneurysm, dissection clues, or DVT.</p>
    </div>
</div>
HTML,
        'pearl' => 'RUSH is a fast physiology clarifier, not a substitute for the entire differential.',
    ],
    [
        'nav_title' => 'VIP Rule',
        'title_html' => '<i class="fas fa-kit-medical text-emerald-100"></i> VIP Rule',
        'subtitle' => 'Ventilate, infuse, pump',
        'heading_html' => '<i class="fas fa-bolt-lightning"></i> A practical first-pass framework',
        'content_html' => 'A simple operational framework for shock is VIP: ventilate, infuse, and pump. Protect oxygenation and ventilation, give the right fluid strategy for the cause, and use vasopressors or inotropes when perfusion remains inadequate.',
        'extra_html' => <<<'HTML'
<div class="grid-3 mt-6">
    <div class="card">
        <h3 style="font-weight: 700; margin-bottom: 0.75rem;">Ventilate</h3>
        <p style="margin: 0;">Give oxygen when needed, reduce work of breathing, and resuscitate before intubation when possible.</p>
    </div>
    <div class="card">
        <h3 style="font-weight: 700; margin-bottom: 0.75rem;">Infuse</h3>
        <p style="margin: 0;">Match the fluid to the physiology: blood for blood loss, crystalloids for septic hypoperfusion, restraint in overload states.</p>
    </div>
    <div class="card">
        <h3 style="font-weight: 700; margin-bottom: 0.75rem;">Pump</h3>
        <p style="margin: 0;">Start vasoactive support early when MAP and end-organ perfusion are not recovering.</p>
    </div>
</div>
HTML,
        'micro_check' => [
            'tone' => 'danger',
            'eyebrow' => 'First-hour scenario',
            'title' => 'Quick VIP Priority',
            'prompt' => 'A trauma patient with hemorrhagic shock is rapidly deteriorating. Which "I" choice is safest?',
            'options' => [
                'A' => 'Large repeated saline boluses only',
                'B' => 'Balanced blood product resuscitation with hemorrhage control',
                'C' => 'Delay fluids until CT is complete',
                'D' => 'Phenylephrine as the sole intervention',
            ],
            'answer' => 'B',
            'explanation' => 'In hemorrhagic shock, infusion should match the cause. Blood products and hemorrhage control are safer than reflexive large crystalloid loads.',
            'success_message' => 'Correct. The fluid strategy must match the physiology.',
            'failure_message' => 'This physiology needs blood and bleeding control, not only saline or pressors.',
        ],
        'pearl' => 'VIP is useful only if you tailor each step to the actual shock type in front of you.',
    ],
    [
        'nav_title' => 'Fluids',
        'title_html' => '<i class="fas fa-jug-detergent text-blue-100"></i> Fluid Strategy',
        'subtitle' => 'What and how much',
        'heading_html' => '<i class="fas fa-flask-vial"></i> Crystalloids, blood, and dynamic reassessment',
        'content_html' => 'Balanced crystalloids are preferred to normal saline for many shock resuscitation scenarios because they reduce hyperchloremic acidosis risk. But fluids are never one-size-fits-all. Hemorrhagic shock requires blood products, while cardiogenic shock may worsen with indiscriminate boluses.',
        'extra_html' => <<<'HTML'
<div class="grid-2 mt-6">
    <div class="card">
        <h3 style="font-weight: 700; margin-bottom: 0.75rem;">Balanced Crystalloids</h3>
        <ul class="space-y-2">
            <li>Lactated Ringer's or Plasma-Lyte are often preferred</li>
            <li>Useful in septic and non-hemorrhagic hypovolemic states</li>
            <li>Reassess after each bolus rather than reflexively repeating</li>
        </ul>
    </div>
    <div class="card">
        <h3 style="font-weight: 700; margin-bottom: 0.75rem;">Blood Products</h3>
        <ul class="space-y-2">
            <li>Use balanced component therapy or whole blood per protocol</li>
            <li>Prioritize uncrossmatched blood when delay is dangerous</li>
            <li>Crystalloid alone worsens dilution and coagulopathy in hemorrhage</li>
        </ul>
    </div>
</div>
<div class="highlight-box warning mt-6">
    <h4 style="font-weight: 700; margin-bottom: 0.5rem;"><i class="fas fa-ban"></i> Myth Busting</h4>
    <p style="margin: 0;">Albumin has not shown routine mortality benefit in most shock states and should not replace disciplined cause-specific resuscitation.</p>
</div>
HTML,
        'pearl' => 'The question is never "fluids or no fluids?" The question is "which fluid, how much, and for what physiology?"',
    ],
    [
        'nav_title' => 'Vasoactives',
        'title_html' => '<i class="fas fa-syringe text-purple-100"></i> Vasopressors and Inotropes',
        'subtitle' => 'The pressor choice matters',
        'heading_html' => '<i class="fas fa-wave-square"></i> Match the drug to the problem',
        'content_html' => 'Norepinephrine is the first-line vasopressor for septic and many undifferentiated shock states. Epinephrine is critical in anaphylaxis and can support refractory shock. Dobutamine adds inotropy for low-output states. Vasopressin often serves as a norepinephrine-sparing adjunct rather than a standalone front-line choice.',
        'extra_html' => <<<'HTML'
<div class="card mt-6">
    <h3 style="font-weight: 700; margin-bottom: 1rem;">Common Vasoactive Choices</h3>
    <div class="overflow-x-auto">
        <table class="w-full text-left border-collapse">
            <thead>
                <tr class="bg-gray-50 dark:bg-gray-800">
                    <th class="p-3 border-b">Agent</th>
                    <th class="p-3 border-b">Main Receptors</th>
                    <th class="p-3 border-b">Typical Use</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td class="p-3 border-b border-gray-200 dark:border-gray-700 font-semibold">Norepinephrine</td>
                    <td class="p-3 border-b border-gray-200 dark:border-gray-700">Alpha &gt; Beta</td>
                    <td class="p-3 border-b border-gray-200 dark:border-gray-700">First-line for septic, cardiogenic, and undifferentiated shock</td>
                </tr>
                <tr>
                    <td class="p-3 border-b border-gray-200 dark:border-gray-700 font-semibold">Epinephrine</td>
                    <td class="p-3 border-b border-gray-200 dark:border-gray-700">Alpha + Beta</td>
                    <td class="p-3 border-b border-gray-200 dark:border-gray-700">Anaphylaxis and refractory shock states</td>
                </tr>
                <tr>
                    <td class="p-3 border-b border-gray-200 dark:border-gray-700 font-semibold">Dobutamine</td>
                    <td class="p-3 border-b border-gray-200 dark:border-gray-700">Beta-1</td>
                    <td class="p-3 border-b border-gray-200 dark:border-gray-700">Low-output cardiogenic shock with poor squeeze</td>
                </tr>
                <tr>
                    <td class="p-3 font-semibold">Vasopressin</td>
                    <td class="p-3">V1</td>
                    <td class="p-3">Adjunct to reduce norepinephrine requirement</td>
                </tr>
            </tbody>
        </table>
    </div>
</div>
<div class="shx-interactive-block mt-6" data-shx-pressor-root>
    <div class="shx-choice-grid">
        <button type="button" class="shx-choice is-active" data-shx-pressor="norepi">
            <span class="shx-choice-icon"><i class="fas fa-droplet"></i></span>
            <span class="shx-choice-body">
                <strong>Norepinephrine</strong>
                <span>Default pressor for many shock states</span>
            </span>
        </button>
        <button type="button" class="shx-choice" data-shx-pressor="epi">
            <span class="shx-choice-icon"><i class="fas fa-syringe"></i></span>
            <span class="shx-choice-body">
                <strong>Epinephrine</strong>
                <span>Anaphylaxis and refractory states</span>
            </span>
        </button>
        <button type="button" class="shx-choice" data-shx-pressor="dobutamine">
            <span class="shx-choice-icon"><i class="fas fa-heartbeat"></i></span>
            <span class="shx-choice-body">
                <strong>Dobutamine</strong>
                <span>Low-output pump support</span>
            </span>
        </button>
        <button type="button" class="shx-choice" data-shx-pressor="vasopressin">
            <span class="shx-choice-icon"><i class="fas fa-link"></i></span>
            <span class="shx-choice-body">
                <strong>Vasopressin</strong>
                <span>Adjunct, not default front line</span>
            </span>
        </button>
    </div>
    <div class="shx-detail-panel">
        <div data-shx-pressor-detail="norepi">
            <h4>Norepinephrine</h4>
            <p>This is still the first pressor to think of in septic shock and many undifferentiated shock states because it raises vascular tone reliably without the dopamine arrhythmia baggage.</p>
            <ul class="space-y-2 mt-4">
                <li><strong>Best fit:</strong> septic or vasodilatory shock, many undifferentiated hypotensive states</li>
                <li><strong>Do not forget:</strong> start it early when underperfusion persists; do not wait for perfect central access</li>
            </ul>
        </div>
        <div data-shx-pressor-detail="epi" hidden>
            <h4>Epinephrine</h4>
            <p>Epinephrine is not just a backup pressor. In anaphylaxis it is the life-saving first move, and in some refractory shock states it adds both vasopressor and inotropic support.</p>
            <ul class="space-y-2 mt-4">
                <li><strong>Best fit:</strong> anaphylaxis, refractory septic shock, select peri-arrest states</li>
                <li><strong>Do not forget:</strong> IM epinephrine first in true anaphylaxis</li>
            </ul>
        </div>
        <div data-shx-pressor-detail="dobutamine" hidden>
            <h4>Dobutamine</h4>
            <p>When the issue is low forward flow from a weak pump, adding inotropy can matter more than squeezing the vasculature harder.</p>
            <ul class="space-y-2 mt-4">
                <li><strong>Best fit:</strong> cardiogenic shock with poor squeeze and low-output physiology</li>
                <li><strong>Do not forget:</strong> it can worsen hypotension if vascular tone is already too low</li>
            </ul>
        </div>
        <div data-shx-pressor-detail="vasopressin" hidden>
            <h4>Vasopressin</h4>
            <p>Vasopressin usually works as an adjunct rather than a solo front-line agent, especially when norepinephrine requirements are climbing.</p>
            <ul class="space-y-2 mt-4">
                <li><strong>Best fit:</strong> norepinephrine-sparing support in vasodilatory shock</li>
                <li><strong>Do not forget:</strong> it complements the primary pressor rather than replacing physiology-first thinking</li>
            </ul>
        </div>
    </div>
</div>
HTML,
        'flashcards' => [
            [
                'tone' => 'success',
                'front_eyebrow' => 'First line',
                'front_title' => 'Default pressor for septic shock',
                'front_body' => 'Which agent should be on the tip of your tongue?',
                'back_eyebrow' => 'Answer',
                'back_title' => 'Norepinephrine',
                'back_body' => 'It is the evidence-based first-line vasopressor for septic shock and many undifferentiated shock states.',
            ],
            [
                'tone' => 'danger',
                'front_eyebrow' => 'Must know',
                'front_title' => 'First-line drug in anaphylactic shock?',
                'front_body' => 'Delay is the preventable failure.',
                'back_eyebrow' => 'Answer',
                'back_title' => 'Epinephrine',
                'back_body' => 'Give IM epinephrine promptly. Delayed epinephrine is a preventable failure.',
            ],
        ],
        'pearl' => 'Do not delay norepinephrine waiting for central access. A well-sited proximal peripheral IV is acceptable while definitive access is arranged.',
    ],
    [
        'nav_title' => 'Complications',
        'title_html' => '<i class="fas fa-skull-crossbones text-red-100"></i> Complications',
        'subtitle' => 'MODS and the aftermath',
        'heading_html' => '<i class="fas fa-lungs"></i> Multi-organ dysfunction is the price of delayed reversal',
        'content_html' => 'If shock persists, the lungs, kidneys, liver, and coagulation system begin to fail. ARDS, acute tubular necrosis, ischemic hepatitis, DIC, and refractory acidosis are all late markers that the resuscitation window is closing.',
        'extra_html' => <<<'HTML'
<div class="grid-2 mt-6">
    <div class="card">
        <h3 style="font-weight: 700; margin-bottom: 0.75rem;">What Fails</h3>
        <ul class="space-y-2">
            <li><strong>Lungs:</strong> ARDS</li>
            <li><strong>Kidneys:</strong> ATN and dialysis-requiring injury</li>
            <li><strong>Liver:</strong> Ischemic hepatitis</li>
            <li><strong>Hematology:</strong> DIC</li>
        </ul>
    </div>
    <div class="card">
        <h3 style="font-weight: 700; margin-bottom: 0.75rem;">What Prevents It</h3>
        <ul class="space-y-2">
            <li>Early recognition and cause control</li>
            <li>Rapid perfusion restoration</li>
            <li>Repeated reassessment rather than single-pass treatment</li>
            <li>Escalation before the physiology becomes irreversible</li>
        </ul>
    </div>
</div>
HTML,
        'pearl' => 'The best MODS treatment is not a late salvage therapy. It is the earlier resuscitation that prevented MODS from developing.',
    ],
];

$quizData = [
    [
        'q' => 'Which of the following is an early sign of shock often seen before hypotension?',
        'opts' => [
            'A' => 'Bradycardia',
            'B' => 'Polyuria',
            'C' => 'Tachycardia',
            'D' => 'Warm dry skin in every shock state',
        ],
        'ans' => 'C',
        'exp' => 'Tachycardia is a common early compensatory response to falling perfusion. Hypotension is usually a later finding.',
    ],
    [
        'q' => 'A patient has hypotension, distended neck veins, and distant heart sounds. Which shock type is most likely?',
        'opts' => [
            'A' => 'Hypovolemic',
            'B' => 'Obstructive',
            'C' => 'Distributive',
            'D' => 'Neurogenic',
        ],
        'ans' => 'B',
        'exp' => 'This is Beck triad for cardiac tamponade, a classic obstructive shock presentation.',
    ],
    [
        'q' => 'What is the first-line vasopressor for septic shock?',
        'opts' => [
            'A' => 'Epinephrine',
            'B' => 'Dopamine',
            'C' => 'Norepinephrine',
            'D' => 'Phenylephrine',
        ],
        'ans' => 'C',
        'exp' => 'Norepinephrine is the evidence-based first-line vasopressor for septic shock because it reliably restores vascular tone with fewer arrhythmias than dopamine.',
    ],
    [
        'q' => 'Which patient is most likely in neurogenic shock?',
        'opts' => [
            'A' => 'Tachycardic, hypotensive, cool skin',
            'B' => 'Bradycardic, hypotensive, warm dry skin',
            'C' => 'Tachycardic, hypotensive, febrile with rigors',
            'D' => 'Tachycardic, hypertensive, wet lungs',
        ],
        'ans' => 'B',
        'exp' => 'Neurogenic shock reflects loss of sympathetic tone, so hypotension with bradycardia and warm vasodilated skin is the classic pattern.',
    ],
    [
        'q' => 'In traumatic hemorrhagic shock, which resuscitation fluid strategy is best?',
        'opts' => [
            'A' => 'Two liters of normal saline only',
            'B' => 'Hetastarch colloid',
            'C' => 'Balanced blood products or whole blood per protocol',
            'D' => 'D5W',
        ],
        'ans' => 'C',
        'exp' => 'Hemorrhagic shock needs blood replacement and hemorrhage control. Large-volume crystalloid alone worsens dilution and coagulopathy.',
    ],
];

$courseConfig = [
    'title' => 'Approach to Shock',
    'subtitle' => 'Clinical Assessment and Cause-Directed Management',
    'author' => 'AAliMD',
    'year' => '2026',
    'theme' => 'theme-shock.css',
    'estimated_minutes' => 25,
    'hero' => [
        'icon' => 'fas fa-bolt',
        'section_icon' => 'fas fa-door-open',
        'headline' => 'Recognize the physiology early and resuscitate with purpose',
        'body_html' => 'This course is built for emergency clinicians who need a fast, practical framework for undifferentiated shock. We focus on bedside recognition, shock physiology, rapid classification, ultrasound integration, and cause-specific treatment so the first hour feels structured instead of chaotic.',
        'stats' => [
            ['icon' => 'fas fa-book-open', 'title' => count($shockSlides) . ' Learning Slides', 'text' => 'From bedside recognition to vasopressor choice'],
            ['icon' => 'fas fa-notes-medical', 'title' => '4 Shock Families', 'text' => 'Hypovolemic, cardiogenic, distributive, and obstructive'],
            ['icon' => 'fas fa-clipboard-check', 'title' => count($quizData) . ' Quiz Questions', 'text' => 'Rapid retention check before completion'],
        ],
        'callout_icon' => 'fas fa-truck-medical',
        'callout_title' => 'Core ED Theme',
        'callout_tone' => 'warning',
        'callout_body_html' => 'The safest shock resuscitation starts by naming the physiology early. Tank, pump, pipes, or obstruction should guide every next step.',
    ],
    'objectives' => [
        [
            'title' => 'Knowledge Goals',
            'icon' => 'fas fa-lightbulb',
            'tone' => 'warning',
            'items' => [
                'Define shock using oxygen delivery, oxygen demand, and organ perfusion',
                'Differentiate hypovolemic, cardiogenic, distributive, and obstructive physiology',
                'Recognize early bedside clues before profound hypotension develops',
            ],
        ],
        [
            'title' => 'Clinical Skills',
            'icon' => 'fas fa-hand-holding-medical',
            'tone' => 'success',
            'items' => [
                'Use the shock exam and RUSH framework to narrow the differential quickly',
                'Match fluids, blood products, vasopressors, and procedures to the cause',
                'Prevent deterioration by escalating before MODS and irreversible shock develop',
            ],
        ],
    ],
    'inline_style' => <<<'CSS'
.shx-interactive-block {
    margin-top: 1.5rem;
    border: 1px solid rgba(220, 38, 38, 0.14);
    background:
        radial-gradient(circle at top left, rgba(239, 68, 68, 0.18), transparent 42%),
        linear-gradient(145deg, rgba(255, 255, 255, 0.96), rgba(254, 242, 242, 0.94));
    border-radius: 24px;
    padding: 1.2rem;
    box-shadow: 0 20px 40px rgba(127, 29, 29, 0.08);
}

.shx-choice-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(180px, 1fr));
    gap: 0.85rem;
}

.shx-choice-grid--compact {
    grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
}

.shx-choice {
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

.shx-choice:hover,
.shx-choice:focus-visible {
    transform: translateY(-2px);
    border-color: rgba(220, 38, 38, 0.42);
    box-shadow: 0 12px 24px rgba(220, 38, 38, 0.16);
    outline: none;
}

.shx-choice.is-active {
    background: linear-gradient(135deg, rgba(248, 113, 113, 0.18), rgba(251, 191, 36, 0.1));
    border-color: rgba(185, 28, 28, 0.48);
    box-shadow: 0 16px 30px rgba(220, 38, 38, 0.18);
}

.shx-choice-icon {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    width: 2.5rem;
    height: 2.5rem;
    border-radius: 999px;
    background: linear-gradient(135deg, rgba(248, 113, 113, 0.18), rgba(251, 191, 36, 0.14));
    color: #b91c1c;
    flex-shrink: 0;
}

.shx-choice-body {
    display: flex;
    flex-direction: column;
    gap: 0.18rem;
}

.shx-choice-body strong {
    font-size: 0.98rem;
    font-weight: 800;
}

.shx-choice-body span {
    font-size: 0.83rem;
    color: var(--text-muted);
}

.shx-detail-panel {
    margin-top: 1rem;
    border-radius: 20px;
    padding: 1rem 1.1rem;
    background: rgba(255, 255, 255, 0.84);
    border: 1px solid rgba(248, 113, 113, 0.16);
}

.shx-detail-panel h4 {
    margin: 0 0 0.55rem;
    font-size: 1rem;
    font-weight: 800;
    color: #7f1d1d;
}

.shx-detail-panel p {
    margin: 0;
    color: var(--text-main);
}

.shx-detail-panel ul {
    margin: 0.9rem 0 0;
    padding-left: 1.15rem;
}

.shx-detail-panel li + li {
    margin-top: 0.38rem;
}

body:is(html[data-theme="dark"], html.dark-mode, body.dark-mode, .dark-mode) .shx-interactive-block {
    border-color: rgba(248, 113, 113, 0.2);
    background:
        radial-gradient(circle at top left, rgba(248, 113, 113, 0.16), transparent 42%),
        linear-gradient(145deg, rgba(30, 41, 59, 0.96), rgba(15, 23, 42, 0.94));
    box-shadow: 0 22px 42px rgba(15, 23, 42, 0.36);
}

body:is(html[data-theme="dark"], html.dark-mode, body.dark-mode, .dark-mode) .shx-choice {
    background: rgba(15, 23, 42, 0.78);
    border-color: rgba(248, 113, 113, 0.2);
}

body:is(html[data-theme="dark"], html.dark-mode, body.dark-mode, .dark-mode) .shx-choice.is-active {
    background: linear-gradient(135deg, rgba(248, 113, 113, 0.24), rgba(251, 191, 36, 0.14));
    border-color: rgba(251, 191, 36, 0.34);
}

body:is(html[data-theme="dark"], html.dark-mode, body.dark-mode, .dark-mode) .shx-choice-icon {
    color: #fca5a5;
    background: linear-gradient(135deg, rgba(248, 113, 113, 0.22), rgba(251, 191, 36, 0.16));
}

body:is(html[data-theme="dark"], html.dark-mode, body.dark-mode, .dark-mode) .shx-choice-body strong,
body:is(html[data-theme="dark"], html.dark-mode, body.dark-mode, .dark-mode) .shx-detail-panel h4,
body:is(html[data-theme="dark"], html.dark-mode, body.dark-mode, .dark-mode) .shx-detail-panel p,
body:is(html[data-theme="dark"], html.dark-mode, body.dark-mode, .dark-mode) .shx-detail-panel li {
    color: #f8fafc;
}

body:is(html[data-theme="dark"], html.dark-mode, body.dark-mode, .dark-mode) .shx-choice-body span {
    color: #cbd5e1;
}

body:is(html[data-theme="dark"], html.dark-mode, body.dark-mode, .dark-mode) .shx-detail-panel {
    background: rgba(15, 23, 42, 0.74);
    border-color: rgba(248, 113, 113, 0.18);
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
        initChoiceBlock('[data-shx-family-root]', 'data-shx-family', 'data-shx-family-detail');
        initChoiceBlock('[data-shx-profile-root]', 'data-shx-profile', 'data-shx-profile-detail');
        initChoiceBlock('[data-shx-pressor-root]', 'data-shx-pressor', 'data-shx-pressor-detail');
    });
})();
JS,
    'slides' => $shockSlides,
    'summary' => [
        'core_points' => [
            'Shock is perfusion failure, not just a low blood pressure number',
            'Classify the physiology early: hypovolemic, cardiogenic, distributive, or obstructive',
            'Use bedside exam, shock index, and RUSH to refine the cause quickly',
            'Treat the physiology directly: blood for blood loss, pressors for vasoplegia, procedures for obstruction',
        ],
        'pearl_points' => [
            'Tachycardia, confusion, cool skin, and oliguria often appear before hypotension',
            'Do not delay norepinephrine when distributive shock remains underperfused',
            'Mechanical shock needs mechanical treatment, not just more medication',
            'Repeated reassessment is part of the treatment, not an optional extra step',
        ],
        'callout_html' => 'Use the five-question quiz to lock in the early bedside clues, the shock families, and the safest first-line resuscitation moves.',
    ],
    'quiz' => $quizData,
    'references' => [
        [
            'title' => 'Primary Guidelines',
            'icon' => 'fas fa-file-medical',
            'tone' => 'primary',
            'items' => [
                [
                    'text' => 'Surviving Sepsis Campaign: International Guidelines for Management of Sepsis and Septic Shock 2021',
                    'url' => 'https://pubmed.ncbi.nlm.nih.gov/34605781/',
                ],
                [
                    'text' => 'SCCM Surviving Sepsis Campaign adult guidelines hub',
                    'url' => 'https://www.sccm.org/SurvivingSepsisCampaign/Guidelines/Adult-Patients',
                ],
                [
                    'text' => 'ATLS shock classification and hemorrhage control principles',
                    'url' => 'https://www.facs.org/quality-programs/trauma/education/advanced-trauma-life-support/',
                ]
            ],
        ],
        [
            'title' => 'Vasopressors & Physiology',
            'icon' => 'fas fa-heart-pulse',
            'tone' => 'warning',
            'items' => [
                [
                    'text' => 'Norepinephrine first-line in septic shock; MAP target typically 65 mm Hg initially',
                    'url' => 'https://pubmed.ncbi.nlm.nih.gov/34605781/',
                ],
                [
                    'text' => 'Distinguish hypovolemic, distributive, cardiogenic, and obstructive shock at the bedside',
                    'url' => 'https://pubmed.ncbi.nlm.nih.gov/34605781/',
                ]
            ],
        ],
    ],
    'completion_cards' => [
        [
            'icon' => 'fas fa-brain',
            'title' => 'Knowledge Acquired',
            'text' => 'You reinforced the physiology and classification of shock across the major ED shock families.',
        ],
        [
            'icon' => 'fas fa-user-md',
            'title' => 'Clinical Skills',
            'text' => 'You strengthened bedside recognition, ultrasound framing, and cause-directed resuscitation choices.',
        ],
        [
            'icon' => 'fas fa-award',
            'title' => 'Operational Readiness',
            'text' => 'You now have a cleaner first-hour framework for the crashing patient with undifferentiated shock.',
        ],
    ],
    'completion_message' => 'You have successfully completed the Shock course.',
];

require_once __DIR__ . '/../../includes/course_shell_renderer.php';
