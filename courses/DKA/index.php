<?php
/** @note PHP 8.4+ runtime target (EduBasic modernization) */
$dkaSlides = [
    [
        'nav_title' => 'DKA vs HHS',
        'title_html' => '<i class="fas fa-procedures text-cyan-100"></i> DKA, HHS, And The Overlap Zone',
        'subtitle' => 'Hyperglycemic crises live on a spectrum, and overlap is common',
        'heading_html' => '<i class="fas fa-scale-balanced"></i> Start by naming the crisis correctly',
        'content_html' => 'Diabetic ketoacidosis and hyperosmolar hyperglycemic state are both life-threatening hyperglycemic emergencies driven by insulin deficiency, counterregulatory hormones, volume depletion, and electrolyte loss. DKA is defined by hyperglycemia or diabetes history plus ketosis and metabolic acidosis, while HHS is defined by severe hyperglycemia plus hyperosmolality with little or no ketosis or acidosis. Mixed presentations are common and should be managed by following the ketoacidosis pathway while also respecting osmolality risk.',
        'extra_html' => <<<'HTML'
<div class="dka-interactive mt-6" data-dka-crisis-root>
    <div class="dka-interactive__intro">
        <p class="dka-interactive__eyebrow">Restore the old comparison teaching</p>
        <h3 class="dka-interactive__title">Tap the crisis type and see what matters most at the bedside</h3>
        <p class="dka-interactive__copy">This brings back the old DKA-versus-HHS comparison feel, but keeps the newer adult-consensus thresholds and overlap framing.</p>
    </div>
    <div class="dka-choice-grid" role="tablist" aria-label="Hyperglycemic crisis sorter">
        <button type="button" class="dka-choice is-active" data-dka-crisis="dka" aria-selected="true">
            <span class="dka-choice__label">DKA</span>
            <span class="dka-choice__sub">Ketosis and acidosis dominate</span>
        </button>
        <button type="button" class="dka-choice" data-dka-crisis="hhs" aria-selected="false">
            <span class="dka-choice__label">HHS</span>
            <span class="dka-choice__sub">Hyperosmolality and profound dehydration dominate</span>
        </button>
        <button type="button" class="dka-choice" data-dka-crisis="mixed" aria-selected="false">
            <span class="dka-choice__label">Mixed DKA/HHS</span>
            <span class="dka-choice__sub">Acidosis plus dangerous osmolality burden</span>
        </button>
    </div>
    <div class="dka-panel" data-dka-crisis-panel aria-live="polite">
            <div class="dka-panel__headline">
                <span class="dka-panel__pill">Ketoacidosis dominant</span>
                <h4 class="dka-panel__title">DKA means ketosis plus metabolic acidosis, even when glucose is not dramatic.</h4>
            </div>
            <p class="dka-panel__copy">The critical bedside pattern is ketonemia with acidemia. Adults may arrive with glucose below the older 250 mg/dL threshold, especially if they already carry a diabetes diagnosis or have an SGLT2-associated presentation.</p>
            <div class="dka-panel__grid">
                <div class="dka-panel__card">
                    <h4>High-yield first move</h4>
                    <p>Confirm ketones, pH, bicarbonate, potassium, and hemodynamic status. Start with fluids, then use potassium logic before insulin.</p>
                </div>
                <div class="dka-panel__card">
                    <h4>Do not miss</h4>
                    <p>Euglycemic DKA, pump interruption, pregnancy, and mixed DKA/HHS can all be missed if you anchor on glucose alone.</p>
                </div>
                <div class="dka-panel__card">
                    <h4>ED next step</h4>
                    <p>Treat as DKA until the ketoacidosis resolves, not until the glucose looks reassuring.</p>
                </div>
            </div>
        </div>
</div>
<div class="grid-3 mt-6">
    <div class="card" style="border-top: 4px solid var(--danger);">
        <h3 style="font-weight: 700; margin-bottom: 0.75rem;">DKA</h3>
        <ul class="space-y-2" style="margin: 0;">
            <li>Glucose 200 mg/dL or higher, or known diabetes with a compatible crisis</li>
            <li>β-hydroxybutyrate 3.0 mmol/L or higher, or urine ketones 2+ or higher</li>
            <li>pH below 7.3 and/or bicarbonate below 18 mmol/L</li>
        </ul>
    </div>
    <div class="card" style="border-top: 4px solid var(--warning);">
        <h3 style="font-weight: 700; margin-bottom: 0.75rem;">HHS</h3>
        <ul class="space-y-2" style="margin: 0;">
            <li>Glucose 600 mg/dL or higher</li>
            <li>Effective osmolality above 300 mOsm/kg, or total osmolality above 320 mOsm/kg</li>
            <li>Minimal ketonemia and no significant acidosis: pH 7.3 or higher and bicarbonate 15 mmol/L or higher</li>
        </ul>
    </div>
    <div class="card" style="border-top: 4px solid var(--info);">
        <h3 style="font-weight: 700; margin-bottom: 0.75rem;">Mixed DKA/HHS</h3>
        <ul class="space-y-2" style="margin: 0;">
            <li>DKA criteria plus marked hyperosmolality or very high glucose</li>
            <li>Mental-status change may be present, but it is no longer required for HHS diagnosis</li>
            <li>Treat the ketoacidosis pathway while watching sodium, osmolality, and neurologic risk</li>
        </ul>
    </div>
</div>
HTML,
        'pearl' => 'When in doubt, treat overlap patients as DKA first because unresolved ketoacidosis is the immediate danger, but do not ignore osmolality-driven neurologic risk.',
    ],
    [
        'nav_title' => 'Diagnosis',
        'title_html' => '<i class="fas fa-vials text-blue-100"></i> How DKA Is Diagnosed Now',
        'subtitle' => 'Glucose or diabetes history, plus ketones and acidosis',
        'heading_html' => '<i class="fas fa-magnifying-glass"></i> The 2024 adult consensus widened the glucose framing',
        'content_html' => 'Adult DKA diagnosis requires three components: hyperglycemia or a prior history of diabetes, elevated ketones, and metabolic acidosis. The 2024 adult consensus lowered the practical glucose criterion from greater than 250 mg/dL to 200 mg/dL or higher, or a prior history of diabetes regardless of the presenting glucose value, as long as elevated ketones and acidosis are present. Direct β-hydroxybutyrate is preferred over urine ketones for diagnosis and monitoring.',
        'extra_html' => <<<'HTML'
<div class="grid-2 mt-6">
    <div class="card">
        <h3 style="font-weight: 700; margin-bottom: 0.75rem;">Core Diagnostic Pieces</h3>
        <ul class="space-y-2">
            <li>Glucose 200 mg/dL or higher, or known diabetes with compatible presentation</li>
            <li>β-hydroxybutyrate 3.0 mmol/L or higher when measured directly</li>
            <li>Acidemia and/or low bicarbonate consistent with metabolic acidosis</li>
        </ul>
    </div>
    <div class="card">
        <h3 style="font-weight: 700; margin-bottom: 0.75rem;">Why Direct Ketones Matter</h3>
        <ul class="space-y-2">
            <li>β-hydroxybutyrate is the dominant ketoacid in DKA</li>
            <li>Urine nitroprusside can lag early and mislead during recovery</li>
            <li>Direct measurement is better for both diagnosis and response tracking</li>
        </ul>
    </div>
</div>
HTML,
        'flashcards' => [
            [
                'tone' => 'primary',
                'front_eyebrow' => 'DKA diagnosis',
                'front_title' => 'Preferred ketone test',
                'front_body' => 'Which ketone measurement is best for diagnosis and monitoring?',
                'back_eyebrow' => 'Answer',
                'back_title' => 'Direct β-hydroxybutyrate',
                'back_body' => 'The 2024 adult consensus recommends direct venous or capillary β-hydroxybutyrate rather than relying on urine ketones.',
            ],
        ],
        'pearl' => 'A “normal-ish” glucose does not rescue you from DKA if ketones and acidosis are present.',
    ],
    [
        'nav_title' => 'Severity and Unit',
        'title_html' => '<i class="fas fa-hospital-user text-indigo-100"></i> Severity Guides Level Of Care',
        'subtitle' => 'Use ketones, acid-base status, and mental status to choose the safest unit',
        'heading_html' => '<i class="fas fa-bed-pulse"></i> Not every adult with DKA needs ICU, but not every adult is safe off ICU either',
        'content_html' => 'The 2024 adult consensus uses β-hydroxybutyrate, pH, bicarbonate, and mental status to guide DKA severity and bed placement. Mild DKA may be managed in a regular or observation unit, moderate DKA usually belongs in step-down or intermediate care, and severe DKA, HHS, mixed crisis with major hyperosmolality, or critical illness belongs in the ICU. Subcutaneous rapid-acting insulin protocols should be limited to mild and uncomplicated selected moderate DKA with structured monitoring.',
        'extra_html' => <<<'HTML'
<div class="grid-3 mt-6">
    <div class="card" style="border-top: 4px solid var(--success);">
        <h3 style="font-weight: 700; margin-bottom: 0.75rem;">Mild DKA</h3>
        <ul class="space-y-2" style="margin: 0;">
            <li>β-hydroxybutyrate 3 to 6 mmol/L</li>
            <li>pH above 7.25 or bicarbonate 15 to 18 mmol/L</li>
            <li>Alert mental status</li>
            <li>Regular or observation unit if resources are appropriate</li>
        </ul>
    </div>
    <div class="card" style="border-top: 4px solid var(--warning);">
        <h3 style="font-weight: 700; margin-bottom: 0.75rem;">Moderate DKA</h3>
        <ul class="space-y-2" style="margin: 0;">
            <li>β-hydroxybutyrate 3 to 6 mmol/L</li>
            <li>pH 7.0 to 7.25 or bicarbonate 10 to under 15 mmol/L</li>
            <li>Alert or drowsy mental status</li>
            <li>Step-down or intermediate care is usually the safer fit</li>
        </ul>
    </div>
    <div class="card" style="border-top: 4px solid var(--danger);">
        <h3 style="font-weight: 700; margin-bottom: 0.75rem;">Severe DKA / HHS</h3>
        <ul class="space-y-2" style="margin: 0;">
            <li>β-hydroxybutyrate above 6 mmol/L</li>
            <li>pH below 7.0 or bicarbonate below 10 mmol/L</li>
            <li>Stupor, coma, major hyperosmolality, or another critical illness</li>
            <li>ICU-level monitoring is recommended</li>
        </ul>
    </div>
</div>
HTML,
        'micro_check' => [
            'tone' => 'info',
            'eyebrow' => 'Bed placement',
            'title' => 'Quick Level-Of-Care Call',
            'prompt' => 'A patient has β-hydroxybutyrate 5.2 mmol/L, pH 7.08, bicarbonate 12 mmol/L, and is drowsy but arousable. What is the best location of care?',
            'options' => [
                'A' => 'Discharge after fluids',
                'B' => 'Regular ward without close monitoring',
                'C' => 'Step-down or intermediate care',
                'D' => 'No insulin is needed',
            ],
            'answer' => 'C',
            'explanation' => 'This is moderate DKA by acid-base status and mental status, so monitored step-down or intermediate care is the safer fit.',
            'success_message' => 'Correct. Severity should shape where the patient is treated, not just what insulin order is chosen.',
            'failure_message' => 'Moderate DKA needs monitored care. The unit choice is part of good DKA management.',
        ],
        'pearl' => 'Choosing the right bed is part of resuscitation. A mild DKA pathway and a severe DKA pathway should not live in the same monitoring environment.',
    ],
    [
        'nav_title' => 'Triggers',
        'title_html' => '<i class="fas fa-hand-pointer text-amber-100"></i> Find The Trigger',
        'subtitle' => 'The crisis improves faster when the precipitant is found early',
        'heading_html' => '<i class="fas fa-diagram-project"></i> Infection and insulin interruption still lead the list',
        'content_html' => 'The most common DKA precipitants remain infection, insulin omission, pump failure, and physiological stress. SGLT2 inhibitors have become an important modern trigger because they can produce euglycemic DKA and delay recognition. Evaluate the trigger in parallel with resuscitation rather than waiting until the anion gap is closing.',
        'extra_html' => <<<'HTML'
<div class="dka-interactive mt-6" data-dka-trigger-root>
    <div class="dka-interactive__intro">
        <p class="dka-interactive__eyebrow dka-interactive__eyebrow--accent">Bring back the old 7 I's drill</p>
        <h3 class="dka-interactive__title">Tap the trigger bucket and connect it to the ED next move</h3>
        <p class="dka-interactive__copy">The crisis closes faster when the precipitant is found early. This keeps the old memorable trigger pattern, but updates it for modern DKA, pumps, and SGLT2 users.</p>
    </div>
    <div class="dka-choice-grid dka-choice-grid--wide" role="tablist" aria-label="DKA trigger drill">
        <button type="button" class="dka-choice dka-choice--soft is-active" data-dka-trigger="infection" aria-selected="true">
            <span class="dka-choice__label">Infection</span>
            <span class="dka-choice__sub">Pneumonia, UTI, SSTI, sepsis</span>
        </button>
        <button type="button" class="dka-choice dka-choice--soft" data-dka-trigger="infarction" aria-selected="false">
            <span class="dka-choice__label">Infarction</span>
            <span class="dka-choice__sub">MI, stroke, mesenteric ischemia</span>
        </button>
        <button type="button" class="dka-choice dka-choice--soft" data-dka-trigger="iatrogenic" aria-selected="false">
            <span class="dka-choice__label">Iatrogenic</span>
            <span class="dka-choice__sub">Steroids, SGLT2, medication effects</span>
        </button>
        <button type="button" class="dka-choice dka-choice--soft" data-dka-trigger="incision" aria-selected="false">
            <span class="dka-choice__label">Incision / Trauma</span>
            <span class="dka-choice__sub">Surgery, trauma, burns</span>
        </button>
        <button type="button" class="dka-choice dka-choice--soft" data-dka-trigger="intoxication" aria-selected="false">
            <span class="dka-choice__label">Intoxication</span>
            <span class="dka-choice__sub">Alcohol, toxins, substance use</span>
        </button>
        <button type="button" class="dka-choice dka-choice--soft" data-dka-trigger="initial" aria-selected="false">
            <span class="dka-choice__label">Initial Presentation</span>
            <span class="dka-choice__sub">New diabetes or first crisis</span>
        </button>
        <button type="button" class="dka-choice dka-choice--soft" data-dka-trigger="insulin" aria-selected="false">
            <span class="dka-choice__label">Insulin Interruption</span>
            <span class="dka-choice__sub">Missed doses, pump failure, affordability</span>
        </button>
    </div>
    <div class="dka-panel dka-panel--accent" data-dka-trigger-panel aria-live="polite">
            <div class="dka-panel__headline">
                <span class="dka-panel__pill">Most common trigger</span>
                <h4 class="dka-panel__title">Infection still leads the precipitant list.</h4>
            </div>
            <p class="dka-panel__copy">Pneumonia, urinary infection, skin infection, sepsis, and occult infection can all precipitate DKA or HHS through stress hormones and insulin resistance.</p>
            <div class="dka-panel__grid">
                <div class="dka-panel__card">
                    <h4>High-yield first move</h4>
                    <p>Look for fever, infiltrates, urinary symptoms, wounds, leukocytosis, and a source that needs treatment now.</p>
                </div>
                <div class="dka-panel__card">
                    <h4>Do not miss</h4>
                    <p>A patient can have normal temperature early and still have infection-driven DKA.</p>
                </div>
                <div class="dka-panel__card">
                    <h4>ED next step</h4>
                    <p>Treat the trigger in parallel with the crisis: cultures when appropriate, source evaluation, and antibiotics when the infection story is real.</p>
                </div>
            </div>
        </div>
</div>
<div class="grid-2 mt-6">
    <div class="card">
        <h3 style="font-weight: 700; margin-bottom: 0.75rem;">Common Triggers</h3>
        <ul class="space-y-2">
            <li>Infection, especially pneumonia or urinary infection</li>
            <li>Insulin omission, pump interruption, or access/affordability issues</li>
            <li>MI, stroke, pancreatitis, or other acute stressors</li>
            <li>New diabetes presentation</li>
        </ul>
    </div>
    <div class="card">
        <h3 style="font-weight: 700; margin-bottom: 0.75rem;">Modern Trigger Clues</h3>
        <ul class="space-y-2">
            <li>SGLT2 inhibitor use</li>
            <li>Pregnancy or prolonged fasting</li>
            <li>Very-low-carbohydrate diet or excessive alcohol</li>
            <li>Recent vomiting with reduced carbohydrate intake</li>
        </ul>
    </div>
</div>
HTML,
        'pearl' => 'If we fix the gap but miss the trigger, the patient comes back with the same crisis.',
    ],
    [
        'nav_title' => 'Fluids',
        'title_html' => '<i class="fas fa-droplet text-sky-100"></i> Fluids Come First',
        'subtitle' => 'Restore perfusion before trying to drive glucose down',
        'heading_html' => '<i class="fas fa-water"></i> Initial crystalloid choice matters, but reassessment matters more',
        'content_html' => 'Fluid resuscitation is the first treatment priority after ABCs because it restores perfusion, improves renal clearance, and begins lowering glucose before insulin ever starts. In adults, balanced crystalloids are now suggested when available because they are associated with faster DKA recovery, less hyperchloremic acidosis, and shorter hospital stay. Normal saline remains acceptable when it is the available or protocol-standard fluid, but reassessment should be deliberate.',
        'extra_html' => <<<'HTML'
<div class="grid-2 mt-6">
    <div class="card" style="border-left: 4px solid var(--info);">
        <h3 style="font-weight: 700; margin-bottom: 0.75rem;">Adult Starting Themes</h3>
        <ul class="space-y-2">
            <li>Begin isotonic crystalloid promptly after assessment</li>
            <li>Adults without major cardiac or renal compromise often start around 500 to 1,000 mL/h for the first 2 to 4 hours</li>
            <li>Then reassess perfusion, sodium, urine output, hemodynamics, and mental status before choosing the next bag</li>
        </ul>
    </div>
    <div class="card" style="border-left: 4px solid var(--warning);">
        <h3 style="font-weight: 700; margin-bottom: 0.75rem;">Balanced Fluid Recommendation</h3>
        <ul class="space-y-2">
            <li>Large-volume saline can create hyperchloremic non-anion gap acidosis</li>
            <li>Balanced crystalloids are preferred when available for many adults with DKA</li>
            <li>The final choice still has to fit local protocol, sodium profile, and the patient’s hemodynamics</li>
        </ul>
    </div>
</div>
HTML,
        'flashcards' => [
            [
                'tone' => 'info',
                'front_eyebrow' => 'First treatment',
                'front_title' => 'What comes before insulin?',
                'front_body' => 'What is the first priority after ABCs in most DKA patients?',
                'back_eyebrow' => 'Answer',
                'back_title' => 'Aggressive IV fluid resuscitation',
                'back_body' => 'Fluids restore perfusion and begin reversing the crisis before insulin-driven intracellular shifts start.',
            ],
        ],
        'pearl' => 'Insulin without enough fluid is one of the easiest ways to make DKA treatment feel harder than it should.',
    ],
    [
        'nav_title' => 'Potassium',
        'title_html' => '<i class="fas fa-bolt text-yellow-100"></i> Potassium Before Pride',
        'subtitle' => 'Total body potassium is depleted even when the serum number looks safe',
        'heading_html' => '<i class="fas fa-heart-pulse"></i> Insulin can turn borderline potassium into a lethal problem fast',
        'content_html' => 'Most DKA patients arrive with total-body potassium depletion even when serum potassium is normal or high. Insulin, correction of acidosis, and volume repletion push potassium back into cells and can drop the serum level rapidly. Replacement should begin once potassium falls below 5.0 mmol/L, aiming for 4 to 5 mmol/L during treatment.',
        'extra_html' => <<<'HTML'
<div class="grid-3 mt-6">
    <div class="card" style="border-top: 4px solid var(--danger);">
        <h3 style="font-weight: 700; margin-bottom: 0.75rem;">K &lt;3.5 mmol/L</h3>
        <p style="margin: 0;">Delay insulin. Replace potassium first, typically around 10 mmol/h, until the level is above 3.5 mmol/L.</p>
    </div>
    <div class="card" style="border-top: 4px solid var(--warning);">
        <h3 style="font-weight: 700; margin-bottom: 0.75rem;">K 3.5 to &lt;5.0 mmol/L</h3>
        <p style="margin: 0;">Add potassium to IV fluids, often 20 to 30 mmol/L, while insulin proceeds.</p>
    </div>
    <div class="card" style="border-top: 4px solid var(--success);">
        <h3 style="font-weight: 700; margin-bottom: 0.75rem;">K ≥5.0 mmol/L</h3>
        <p style="margin: 0;">Do not add potassium yet, but recheck frequently because it usually falls during treatment.</p>
    </div>
</div>
HTML,
        'micro_check' => [
            'tone' => 'danger',
            'eyebrow' => 'Electrolyte check',
            'title' => 'Quick Potassium Priority',
            'prompt' => 'A patient with DKA has a potassium of 3.1 mmol/L. What is the safest next step?',
            'options' => [
                'A' => 'Start insulin immediately at full rate',
                'B' => 'Delay insulin and replete potassium first',
                'C' => 'Give bicarbonate only',
                'D' => 'Stop fluids and repeat labs tomorrow',
            ],
            'answer' => 'B',
            'explanation' => 'Insulin should be delayed when potassium is low enough to create a high arrhythmic risk. Potassium repletion comes first.',
            'success_message' => 'Correct. Low potassium changes the order of DKA treatment.',
            'failure_message' => 'Insulin can worsen hypokalemia quickly. Potassium has to be corrected first here.',
        ],
        'flashcards' => [
            [
                'tone' => 'primary',
                'front_eyebrow' => 'Recall',
                'front_title' => 'Potassium',
                'front_body' => 'What deadly electrolyte shift happens when insulin starts in DKA?',
                'back_eyebrow' => 'Pearl',
                'back_title' => 'Remember',
                'back_body' => 'One of the most dangerous DKA mistakes is treating the glucose while forgetting what insulin is about to do to potassium.',
            ],
        ],
        'pearl' => 'One of the most dangerous DKA mistakes is treating the glucose while forgetting what insulin is about to do to potassium.',
    ],
    [
        'nav_title' => 'Insulin',
        'title_html' => '<i class="fas fa-syringe text-emerald-100"></i> Insulin Stops Ketogenesis',
        'subtitle' => 'Keep the drip going until ketoacidosis resolves, not until glucose looks pretty',
        'heading_html' => '<i class="fas fa-gauge-high"></i> The real endpoint is ketone and acid-base recovery',
        'content_html' => 'Continuous IV short-acting insulin at a fixed rate of 0.1 units/kg/h remains the preferred adult treatment for most DKA. Once glucose falls below 250 mg/dL, dextrose should be added and the infusion rate reduced to about 0.05 units/kg/h so insulin can continue driving ketone clearance. The key goal is resolution of ketoacidosis, not simply glucose normalization.',
        'extra_html' => <<<'HTML'
<div class="dka-interactive mt-6" data-dka-sequence-root>
    <div class="dka-interactive__intro">
        <p class="dka-interactive__eyebrow dka-interactive__eyebrow--warning">Restore the old management sequence</p>
        <h3 class="dka-interactive__title">Tap each treatment lever in the order a tired ED clinician actually needs it</h3>
        <p class="dka-interactive__copy">This rebuilds the old “what comes next?” learning pattern so the course works as a quick cognitive aid during real DKA care.</p>
    </div>
    <div class="dka-choice-grid" role="tablist" aria-label="DKA treatment sequence">
        <button type="button" class="dka-choice dka-choice--warning is-active" data-dka-sequence="fluids" aria-selected="true">
            <span class="dka-choice__label">Fluids</span>
            <span class="dka-choice__sub">Restore perfusion first</span>
        </button>
        <button type="button" class="dka-choice dka-choice--warning" data-dka-sequence="potassium" aria-selected="false">
            <span class="dka-choice__label">Potassium</span>
            <span class="dka-choice__sub">Check before insulin harms the patient</span>
        </button>
        <button type="button" class="dka-choice dka-choice--warning" data-dka-sequence="insulin" aria-selected="false">
            <span class="dka-choice__label">Insulin</span>
            <span class="dka-choice__sub">Stop ketogenesis, not just glucose</span>
        </button>
        <button type="button" class="dka-choice dka-choice--warning" data-dka-sequence="dextrose" aria-selected="false">
            <span class="dka-choice__label">Dextrose</span>
            <span class="dka-choice__sub">Keep insulin going safely</span>
        </button>
    </div>
    <div class="dka-panel dka-panel--warning" data-dka-sequence-panel aria-live="polite">
            <div class="dka-panel__headline">
                <span class="dka-panel__pill">Step 1</span>
                <h4 class="dka-panel__title">Fluids come first because perfusion and renal clearance are part of the treatment.</h4>
            </div>
            <p class="dka-panel__copy">Restoring intravascular volume improves circulation, lowers glucose before insulin, and helps the kidneys clear the biochemical chaos. For many adults, balanced crystalloids are preferred when available.</p>
            <div class="dka-panel__grid">
                <div class="dka-panel__card">
                    <h4>High-yield first move</h4>
                    <p>Start isotonic crystalloid promptly and reassess hemodynamics, sodium, urine output, and mental status.</p>
                </div>
                <div class="dka-panel__card">
                    <h4>Do not miss</h4>
                    <p>Fluid-sensitive adults with ESRD, heart failure, or pulmonary edema still need resuscitation, just with a more careful pace.</p>
                </div>
                <div class="dka-panel__card">
                    <h4>ED next step</h4>
                    <p>Do not rush to insulin before the patient has begun volume restoration.</p>
                </div>
            </div>
        </div>
</div>
<div class="grid-2 mt-6">
    <div class="card">
        <h3 style="font-weight: 700; margin-bottom: 0.75rem;">Adult IV Insulin Themes</h3>
        <ul class="space-y-2">
            <li>Start after initial fluid and potassium assessment</li>
            <li>Fixed-rate IV insulin 0.1 units/kg/h for DKA</li>
            <li>Add 5 to 10% dextrose when glucose falls below 250 mg/dL</li>
            <li>Reduce to about 0.05 units/kg/h while the ketones keep clearing</li>
        </ul>
    </div>
    <div class="card">
        <h3 style="font-weight: 700; margin-bottom: 0.75rem;">Mild / Moderate DKA Option</h3>
        <ul class="space-y-2">
            <li>Uncomplicated mild or moderate DKA can sometimes be treated with rapid-acting subcutaneous insulin analogues</li>
            <li>This is not for severe, complicated DKA or HHS</li>
            <li>Requires structured protocols and close monitoring</li>
        </ul>
    </div>
</div>
HTML,
        'flashcards' => [
            [
                'tone' => 'success',
                'front_eyebrow' => 'Adult IV insulin',
                'front_title' => 'Standard starting infusion',
                'front_body' => 'What is the usual fixed-rate IV insulin start for DKA?',
                'back_eyebrow' => 'Answer',
                'back_title' => '0.1 units/kg/h',
                'back_body' => 'That remains the standard adult IV insulin start for DKA in current consensus guidance.',
            ],
        ],
        'pearl' => 'If you stop insulin when the glucose looks nice but the ketones are still driving acidosis, the patient simply re-enters DKA.',
    ],
    [
        'nav_title' => 'Monitoring and Resolution',
        'title_html' => '<i class="fas fa-chart-line text-indigo-100"></i> Monitoring And Resolution',
        'subtitle' => 'Trend glucose often, labs every 4 hours, and resolve the right endpoints',
        'heading_html' => '<i class="fas fa-clipboard-check"></i> The anion gap is helpful context, not the main endpoint',
        'content_html' => 'During adult DKA treatment, bedside glucose should be checked every 1 to 2 hours, and blood should typically be drawn every 4 hours for electrolytes, creatinine, phosphate, β-hydroxybutyrate, and venous pH until the crisis resolves. Resolution is defined by ketones below 0.6 mmol/L and venous pH 7.3 or higher or bicarbonate 18 mmol/L or higher. The anion gap should not be used as the primary resolution target because saline-driven hyperchloremic acidosis can confuse the picture.',
        'extra_html' => <<<'HTML'
<div class="grid-2 mt-6">
    <div class="card" style="border-left: 4px solid var(--primary);">
        <h3 style="font-weight: 700; margin-bottom: 0.75rem;">Monitoring Rhythm</h3>
        <ul class="space-y-2">
            <li>Bedside glucose every 1 to 2 hours</li>
            <li>Electrolytes, renal function, β-hydroxybutyrate, and venous pH every 4 hours</li>
            <li>Watch urine output, perfusion, and mental status continuously</li>
        </ul>
    </div>
    <div class="card" style="border-left: 4px solid var(--accent);">
        <h3 style="font-weight: 700; margin-bottom: 0.75rem;">Resolution Criteria</h3>
        <ul class="space-y-2">
            <li>β-hydroxybutyrate below 0.6 mmol/L</li>
            <li>Venous pH 7.3 or higher or bicarbonate 18 mmol/L or higher</li>
            <li>Glucose ideally below about 200 mg/dL as the crisis resolves</li>
        </ul>
    </div>
</div>
HTML,
        'flashcards' => [
            [
                'tone' => 'info',
                'front_eyebrow' => 'Recall',
                'front_title' => 'Monitoring and Resolution',
                'front_body' => 'What actually defines resolution of DKA?',
                'back_eyebrow' => 'Pearl',
                'back_title' => 'Remember',
                'back_body' => 'Closing the gap is satisfying, but closing the ketones is what ends DKA.',
            ],
        ],
        'pearl' => 'Closing the gap is satisfying, but closing the ketones is what ends DKA.',
    ],
    [
        'nav_title' => 'Bicarb, Edema, Complications',
        'title_html' => '<i class="fas fa-triangle-exclamation text-rose-100"></i> Bicarbonate, Cerebral Edema, And Complications',
        'subtitle' => 'Know the complications we cause while trying to fix the crisis',
        'heading_html' => '<i class="fas fa-shield-halved"></i> Good DKA care means avoiding iatrogenic harm',
        'content_html' => 'Routine bicarbonate is not recommended because fluids and insulin usually correct the acidosis on their own, and bicarbonate can worsen hypokalemia and contribute to other harms. It is generally reserved for very severe acidemia, typically when pH is below 7.0. Cerebral edema is rare in adults but remains a feared complication, especially with osmotic shifts and worsening mental status. Hypoglycemia, hypokalemia, hyperchloremic non-anion gap acidosis, thrombosis, AKI, and fluid overload also deserve active prevention.',
        'extra_html' => <<<'HTML'
<div class="grid-3 mt-6">
    <div class="card">
        <h3 style="font-weight: 700; margin-bottom: 0.75rem;">Bicarbonate</h3>
        <p style="margin: 0;">Not routine. Consider only when acidosis is very severe, typically pH below 7.0.</p>
    </div>
    <div class="card">
        <h3 style="font-weight: 700; margin-bottom: 0.75rem;">Cerebral Edema</h3>
        <p style="margin: 0;">Rare in adults, more feared in children. Watch for mental-status change and escalating neurologic concern.</p>
    </div>
    <div class="card">
        <h3 style="font-weight: 700; margin-bottom: 0.75rem;">Common Treatment Risks</h3>
        <p style="margin: 0;">Hypoglycemia, hypokalemia, fluid overload, hyperchloremic acidosis, thrombosis, and AKI.</p>
    </div>
</div>
HTML,
        'flashcards' => [
            [
                'tone' => 'warning',
                'front_eyebrow' => 'Recall',
                'front_title' => 'Bicarb, Edema, Complications',
                'front_body' => 'Can a biochemically “improving” DKA patient still be harmed by treatment?',
                'back_eyebrow' => 'Pearl',
                'back_title' => 'Remember',
                'back_body' => 'The patient who is “improving” biochemically can still be getting hurt by the way we are treating them.',
            ],
        ],
        'pearl' => 'The patient who is “improving” biochemically can still be getting hurt by the way we are treating them.',
    ],
    [
        'nav_title' => 'High-Risk Adults',
        'title_html' => '<i class="fas fa-user-doctor text-fuchsia-100"></i> High-Risk Adults And Electrolyte Exceptions',
        'subtitle' => 'ESRD, heart failure, pregnancy, and severe phosphate depletion change the pace',
        'heading_html' => '<i class="fas fa-sliders"></i> Adult DKA care is not one-size-fits-all',
        'content_html' => 'Some adults need a more individualized DKA pathway. Dialysis patients, advanced CKD, and heart failure call for smaller reassessed fluid increments and careful potassium interpretation. Pregnancy lowers the threshold for concern and usually deserves multidisciplinary escalation. This course is built for adults; pediatric DKA has different cerebral-edema risk and fluid strategy. Phosphate and magnesium should be monitored, but routine phosphate replacement is not standard unless the depletion is clinically significant.',
        'extra_html' => <<<'HTML'
<div class="grid-2 mt-6">
    <div class="card" style="border-left: 4px solid var(--danger);">
        <h3 style="font-weight: 700; margin-bottom: 0.75rem;">Fluid-Sensitive Adults</h3>
        <ul class="space-y-2">
            <li>Dialysis or ESRD can make potassium and volume status look deceptively abnormal</li>
            <li>Heart failure and advanced CKD need smaller boluses with rapid bedside reassessment</li>
            <li>If shock, pulmonary edema, or mixed illness is present, escalate monitoring early</li>
        </ul>
    </div>
    <div class="card" style="border-left: 4px solid var(--info);">
        <h3 style="font-weight: 700; margin-bottom: 0.75rem;">Electrolyte Exceptions</h3>
        <ul class="space-y-2">
            <li>Routine phosphate replacement is not required for every adult with DKA</li>
            <li>Consider phosphate if there is severe hypophosphatemia, respiratory weakness, hemolysis, or cardiac dysfunction</li>
            <li>Replete magnesium when low, especially if arrhythmia risk or persistent potassium problems are present</li>
        </ul>
    </div>
</div>
HTML,
        'flashcards' => [
            [
                'tone' => 'success',
                'front_eyebrow' => 'Recall',
                'front_title' => 'High-Risk Adults',
                'front_body' => 'Who needs DKA care that is protocol-driven but not protocol-blind?',
                'back_eyebrow' => 'Pearl',
                'back_title' => 'Remember',
                'back_body' => 'Good DKA care is protocol-driven, but never protocol-blind. The sick adult with ESRD, heart failure, or pregnancy needs the same principles with a more careful pace.',
            ],
        ],
        'pearl' => 'Good DKA care is protocol-driven, but never protocol-blind. The sick adult with ESRD, heart failure, or pregnancy needs the same principles with a more careful pace.',
    ],
    [
        'nav_title' => 'Special Situations',
        'title_html' => '<i class="fas fa-user-shield text-violet-100"></i> Euglycemic And High-Risk Presentations',
        'subtitle' => 'SGLT2 users, pregnancy, pump failure, and mixed presentations need a lower suspicion threshold',
        'heading_html' => '<i class="fas fa-users"></i> The physiology changes, but the discipline stays the same',
        'content_html' => 'Special presentations change how easily DKA can be missed. Euglycemic DKA can occur with SGLT2 inhibitors, pregnancy, prolonged fasting, and reduced carbohydrate intake. Pump users can deteriorate rapidly because they may have no long-acting basal insulin on board. Pregnancy and mixed DKA/HHS physiology justify an earlier suspicion threshold and closer multidisciplinary coordination.',
        'extra_html' => <<<'HTML'
<div class="grid-2 mt-6">
    <div class="card">
        <h3 style="font-weight: 700; margin-bottom: 0.75rem;">Euglycemic DKA</h3>
        <ul class="space-y-2">
            <li>Near-normal glucose does not exclude DKA</li>
            <li>Add 5 to 10% dextrose early while insulin continues</li>
            <li>Stop SGLT2 inhibitors on admission</li>
        </ul>
    </div>
    <div class="card">
        <h3 style="font-weight: 700; margin-bottom: 0.75rem;">Other High-Risk Situations</h3>
        <ul class="space-y-2">
            <li>Pregnancy with vomiting or reduced intake</li>
            <li>Insulin pump interruption or infusion-set failure</li>
            <li>Mixed DKA/HHS with significant osmolality risk</li>
        </ul>
    </div>
</div>
HTML,
        'micro_check' => [
            'tone' => 'warning',
            'eyebrow' => 'Special situation',
            'title' => 'Quick Euglycemic DKA Trap',
            'prompt' => 'A patient on an SGLT2 inhibitor has vomiting, acidosis, and positive ketones, but glucose is 178 mg/dL. What is the safest interpretation?',
            'options' => [
                'A' => 'This cannot be DKA because glucose is below 200 mg/dL',
                'B' => 'This is likely euglycemic DKA and should be treated with insulin plus dextrose-containing fluids',
                'C' => 'Give bicarbonate alone',
                'D' => 'Discharge if the glucose remains under 200 mg/dL',
            ],
            'answer' => 'B',
            'explanation' => 'SGLT2 inhibitor–associated DKA can present with near-normal glucose. Acidosis and ketones still define the crisis and require standard DKA therapy with early dextrose support.',
            'success_message' => 'Correct. Euglycemic DKA is the modern trap we need to keep catching.',
            'failure_message' => 'Near-normal glucose does not rule out DKA in an SGLT2 user with acidosis and ketones.',
        ],
        'flashcards' => [
            [
                'tone' => 'primary',
                'front_eyebrow' => 'Recall',
                'front_title' => 'Special Situations',
                'front_body' => 'Can DKA present with near-normal glucose?',
                'back_eyebrow' => 'Pearl',
                'back_title' => 'Remember',
                'back_body' => 'The SGLT2 patient with vomiting and acidosis is a DKA patient until proven otherwise, even if the glucose looks deceptively calm.',
            ],
        ],
        'pearl' => 'The SGLT2 patient with vomiting and acidosis is a DKA patient until proven otherwise, even if the glucose looks deceptively calm.',
    ],
    [
        'nav_title' => 'Transition and Disposition',
        'title_html' => '<i class="fas fa-door-open text-teal-100"></i> Transition, Discharge, And Recurrence Prevention',
        'subtitle' => 'The last step is keeping the patient from bouncing right back',
        'heading_html' => '<i class="fas fa-clipboard-list"></i> Safe transition matters as much as acute correction',
        'content_html' => 'Transition from IV to subcutaneous insulin should include a deliberate overlap of about 1 to 2 hours so ketosis does not reappear during the handoff. Basal-bolus insulin is preferred for most hospitalized patients after DKA resolution, with the total daily dose guided by weight, prior insulin use, and hypoglycemia risk. Discharge planning should identify the trigger, fix insulin access problems, reinforce sick-day rules, and document follow-up.',
        'extra_html' => <<<'HTML'
<div class="grid-2 mt-6">
    <div class="card" style="border-left: 4px solid var(--success);">
        <h3 style="font-weight: 700; margin-bottom: 0.75rem;">Transition Principles</h3>
        <ul class="space-y-2">
            <li>Overlap subcutaneous insulin with IV insulin for 1 to 2 hours</li>
            <li>Basal-bolus insulin is preferred after resolution</li>
            <li>Do not wait until outpatient follow-up to fix clearly inadequate insulin plans</li>
        </ul>
    </div>
    <div class="card" style="border-left: 4px solid var(--warning);">
        <h3 style="font-weight: 700; margin-bottom: 0.75rem;">Recurrence Prevention</h3>
        <ul class="space-y-2">
            <li>Address insulin affordability and supply access</li>
            <li>Teach sick-day rules and ketone checks</li>
            <li>Review pump troubleshooting or SGLT2 discontinuation plans when relevant</li>
        </ul>
    </div>
</div>
HTML,
        'flashcards' => [
            [
                'tone' => 'info',
                'front_eyebrow' => 'Recall',
                'front_title' => 'Transition and Disposition',
                'front_body' => 'What three plans complete a safe DKA transition?',
                'back_eyebrow' => 'Pearl',
                'back_title' => 'Remember',
                'back_body' => 'A DKA discharge is incomplete until the trigger, the insulin plan, and the follow-up plan are all safer than they were on arrival.',
            ],
        ],
        'pearl' => 'A DKA discharge is incomplete until the trigger, the insulin plan, and the follow-up plan are all safer than they were on arrival.',
    ],
];

$quizData = [
    [
        'q' => 'Which test is preferred for diagnosing and monitoring DKA when available?',
        'opts' => [
            'A' => 'Urine glucose only',
            'B' => 'Direct β-hydroxybutyrate',
            'C' => 'Serum osmolarity only',
            'D' => 'HbA1c only',
        ],
        'ans' => 'B',
        'exp' => 'Direct β-hydroxybutyrate is preferred over urine ketones because it better reflects the dominant ketoacid in DKA and is more reliable for monitoring response.',
    ],
    [
        'q' => 'Which profile best fits hyperglycemic hyperosmolar state rather than classic DKA?',
        'opts' => [
            'A' => 'Glucose 640 mg/dL, osmolality above 320 mOsm/kg, minimal ketones, pH 7.35, bicarbonate 18 mmol/L',
            'B' => 'Glucose 240 mg/dL, β-hydroxybutyrate 4.8 mmol/L, pH 7.18, bicarbonate 12 mmol/L',
            'C' => 'Glucose 180 mg/dL, positive ketones, pH 7.22, bicarbonate 14 mmol/L in an SGLT2 user',
            'D' => 'Glucose 310 mg/dL, β-hydroxybutyrate 5.1 mmol/L, pH 7.05, drowsy mental status',
        ],
        'ans' => 'A',
        'exp' => 'HHS is defined by marked hyperglycemia and hyperosmolality with minimal ketones and without significant acidosis. The other answer choices fit DKA or euglycemic DKA patterns.',
    ],
    [
        'q' => 'What is the first treatment priority in most adult DKA patients after ABCs?',
        'opts' => [
            'A' => 'Immediate bicarbonate infusion',
            'B' => 'Aggressive IV fluid resuscitation',
            'C' => 'Stop all glucose monitoring',
            'D' => 'Discharge if the patient is young',
        ],
        'ans' => 'B',
        'exp' => 'Fluid resuscitation is the cornerstone of early DKA treatment because it restores perfusion and begins correcting the metabolic crisis before insulin fully takes effect.',
    ],
    [
        'q' => 'When should IV insulin be delayed during DKA treatment?',
        'opts' => [
            'A' => 'Whenever glucose is below 400 mg/dL',
            'B' => 'When potassium is low enough to create high arrhythmic risk, typically below 3.5 mmol/L',
            'C' => 'Any time bicarbonate is under 18 mmol/L',
            'D' => 'Only if the anion gap is closed',
        ],
        'ans' => 'B',
        'exp' => 'Low potassium can become life-threatening when insulin drives it intracellularly. Potassium has to be corrected first when it is markedly low.',
    ],
    [
        'q' => 'What should happen when glucose falls below about 250 mg/dL during IV insulin treatment of DKA?',
        'opts' => [
            'A' => 'Stop insulin immediately',
            'B' => 'Add dextrose to fluids and continue insulin at a lower rate while ketoacidosis resolves',
            'C' => 'Switch to discharge planning only',
            'D' => 'Give bicarbonate automatically',
        ],
        'ans' => 'B',
        'exp' => 'Once glucose falls below about 250 mg/dL, dextrose is added so insulin can keep clearing ketones and correcting acidosis without provoking hypoglycemia.',
    ],
    [
        'q' => 'Which statement about routine bicarbonate therapy in adult DKA is most accurate?',
        'opts' => [
            'A' => 'It should be given to every patient with DKA',
            'B' => 'It is generally not recommended and is reserved for very severe acidemia, typically pH below 7.0',
            'C' => 'It replaces the need for fluids',
            'D' => 'It closes the anion gap faster without any trade-offs',
        ],
        'ans' => 'B',
        'exp' => 'Routine bicarbonate is not recommended in adult DKA because fluids and insulin usually resolve the acidosis, and bicarbonate can create harms. It is generally reserved for very severe acidemia.',
    ],
];

$courseConfig = [
    'title' => 'Emergency DKA Management',
    'subtitle' => 'Modern Adult DKA and HHS Stabilization, Monitoring, and Transition',
    'author' => 'AAliMD',
    'year' => '2026',
    'theme' => 'theme-dka.css',
    'estimated_minutes' => 25,
    'inline_style' => <<<'CSS'
.dka-interactive {
    margin-top: 1.5rem;
    padding: 1.35rem;
    border: 1px solid rgba(20, 184, 166, 0.18);
    border-radius: 1.4rem;
    background:
        radial-gradient(circle at top left, rgba(45, 212, 191, 0.18), transparent 36%),
        linear-gradient(145deg, rgba(255, 255, 255, 0.94), rgba(240, 253, 250, 0.98));
    box-shadow: 0 18px 38px rgba(15, 23, 42, 0.08);
}

:is(html[data-theme="dark"], html.dark-mode, body.dark-mode, .dark-mode) .dka-interactive {
    border-color: rgba(45, 212, 191, 0.18);
    background:
        radial-gradient(circle at top left, rgba(13, 148, 136, 0.22), transparent 36%),
        linear-gradient(145deg, rgba(15, 23, 42, 0.95), rgba(30, 41, 59, 0.97));
    box-shadow: 0 20px 42px rgba(2, 6, 23, 0.42);
}

.dka-interactive__intro {
    margin-bottom: 1rem;
}

.dka-interactive__eyebrow {
    margin: 0 0 0.4rem;
    font-size: 0.78rem;
    letter-spacing: 0.12em;
    text-transform: uppercase;
    font-weight: 800;
    color: #0f766e;
}

.dka-interactive__eyebrow--accent {
    color: #0f766e;
}

.dka-interactive__eyebrow--warning {
    color: #b45309;
}

:is(html[data-theme="dark"], html.dark-mode, body.dark-mode, .dark-mode) .dka-interactive__eyebrow {
    color: #99f6e4;
}

:is(html[data-theme="dark"], html.dark-mode, body.dark-mode, .dark-mode) .dka-interactive__eyebrow--warning {
    color: #fde68a;
}

.dka-interactive__title {
    margin: 0 0 0.5rem;
    font-size: 1.16rem;
    font-weight: 800;
    color: var(--text-primary);
}

.dka-interactive__copy {
    margin: 0;
    line-height: 1.75;
    color: var(--text-secondary);
}

.dka-choice-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(180px, 1fr));
    gap: 0.85rem;
    margin-top: 1rem;
}

.dka-choice-grid--wide {
    grid-template-columns: repeat(auto-fit, minmax(160px, 1fr));
}

.dka-choice {
    appearance: none;
    border: 1px solid rgba(13, 148, 136, 0.16);
    border-radius: 1.15rem;
    background: rgba(255, 255, 255, 0.86);
    padding: 1rem;
    text-align: left;
    cursor: pointer;
    transition: transform 0.18s ease, border-color 0.18s ease, box-shadow 0.18s ease, background 0.18s ease;
    box-shadow: 0 12px 24px rgba(13, 148, 136, 0.08);
}

.dka-choice:hover,
.dka-choice:focus-visible {
    transform: translateY(-2px);
    border-color: rgba(13, 148, 136, 0.35);
    box-shadow: 0 18px 30px rgba(13, 148, 136, 0.14);
    outline: none;
}

.dka-choice.is-active {
    border-color: rgba(13, 148, 136, 0.5);
    background: linear-gradient(135deg, rgba(45, 212, 191, 0.14), rgba(34, 197, 94, 0.12));
    box-shadow: 0 18px 34px rgba(13, 148, 136, 0.16);
}

.dka-choice--soft.is-active {
    background: linear-gradient(135deg, rgba(45, 212, 191, 0.14), rgba(250, 204, 21, 0.12));
}

.dka-choice--warning {
    border-color: rgba(245, 158, 11, 0.2);
    box-shadow: 0 12px 24px rgba(245, 158, 11, 0.08);
}

.dka-choice--warning:hover,
.dka-choice--warning:focus-visible {
    border-color: rgba(245, 158, 11, 0.35);
    box-shadow: 0 18px 30px rgba(245, 158, 11, 0.14);
}

.dka-choice--warning.is-active {
    border-color: rgba(217, 119, 6, 0.5);
    background: linear-gradient(135deg, rgba(251, 191, 36, 0.16), rgba(251, 146, 60, 0.14));
    box-shadow: 0 18px 34px rgba(217, 119, 6, 0.14);
}

:is(html[data-theme="dark"], html.dark-mode, body.dark-mode, .dark-mode) .dka-choice {
    background: rgba(15, 23, 42, 0.78);
    border-color: rgba(45, 212, 191, 0.18);
    box-shadow: 0 16px 28px rgba(2, 6, 23, 0.38);
}

:is(html[data-theme="dark"], html.dark-mode, body.dark-mode, .dark-mode) .dka-choice.is-active {
    background: linear-gradient(135deg, rgba(13, 148, 136, 0.24), rgba(34, 197, 94, 0.18));
}

:is(html[data-theme="dark"], html.dark-mode, body.dark-mode, .dark-mode) .dka-choice--warning.is-active {
    background: linear-gradient(135deg, rgba(245, 158, 11, 0.22), rgba(251, 191, 36, 0.18));
}

.dka-choice__label {
    display: block;
    margin-bottom: 0.22rem;
    font-weight: 800;
    color: var(--text-primary);
}

.dka-choice__sub {
    display: block;
    color: var(--text-secondary);
    font-size: 0.92rem;
    line-height: 1.45;
}

.dka-panel {
    margin-top: 1rem;
    padding: 1.1rem 1.15rem;
    border-radius: 1.2rem;
    border: 1px solid rgba(13, 148, 136, 0.16);
    background: rgba(248, 250, 252, 0.92);
}

.dka-panel--accent {
    border-color: rgba(20, 184, 166, 0.22);
}

.dka-panel--warning {
    border-color: rgba(245, 158, 11, 0.24);
}

:is(html[data-theme="dark"], html.dark-mode, body.dark-mode, .dark-mode) .dka-panel {
    background: rgba(15, 23, 42, 0.9);
}

.dka-panel__headline {
    display: flex;
    flex-wrap: wrap;
    align-items: center;
    gap: 0.7rem;
    margin-bottom: 0.9rem;
}

.dka-panel__title {
    margin: 0;
    font-size: 1.08rem;
    font-weight: 800;
    color: var(--text-primary);
}

.dka-panel__pill {
    display: inline-flex;
    align-items: center;
    padding: 0.33rem 0.65rem;
    border-radius: 999px;
    font-size: 0.78rem;
    font-weight: 700;
    background: rgba(45, 212, 191, 0.14);
    color: #0f766e;
}

.dka-panel--warning .dka-panel__pill {
    background: rgba(251, 191, 36, 0.18);
    color: #b45309;
}

:is(html[data-theme="dark"], html.dark-mode, body.dark-mode, .dark-mode) .dka-panel__pill {
    color: #99f6e4;
}

:is(html[data-theme="dark"], html.dark-mode, body.dark-mode, .dark-mode) .dka-panel--warning .dka-panel__pill {
    color: #fde68a;
}

.dka-panel__copy {
    margin: 0 0 0.9rem;
    color: var(--text-secondary);
    line-height: 1.75;
}

.dka-panel__grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(180px, 1fr));
    gap: 0.9rem;
}

.dka-panel__card {
    padding: 0.9rem;
    border-radius: 1rem;
    background: rgba(255, 255, 255, 0.74);
    border: 1px solid rgba(148, 163, 184, 0.18);
}

:is(html[data-theme="dark"], html.dark-mode, body.dark-mode, .dark-mode) .dka-panel__card {
    background: rgba(30, 41, 59, 0.82);
    border-color: rgba(148, 163, 184, 0.14);
}

.dka-panel__card h4 {
    margin: 0 0 0.45rem;
    font-size: 0.85rem;
    letter-spacing: 0.08em;
    text-transform: uppercase;
    font-weight: 800;
    color: var(--text-secondary);
}

.dka-panel__card p,
.dka-panel__card ul {
    margin: 0;
    color: var(--text-primary);
    line-height: 1.65;
}

.dka-panel__card ul {
    padding-left: 1.1rem;
}

@media (max-width: 720px) {
    .dka-choice-grid,
    .dka-panel__grid {
        grid-template-columns: 1fr;
    }
}
CSS,
    'hero' => [
        'icon' => 'fas fa-procedures',
        'section_icon' => 'fas fa-syringe',
        'headline' => 'A practical emergency framework for DKA, HHS, and overlap presentations',
        'body_html' => 'This course focuses on adult hyperglycemic crises: DKA versus HHS, updated diagnostic criteria, severity and level-of-care decisions, trigger identification, fluids, potassium, insulin, monitoring, resolution, euglycemic DKA, special populations, complications, and safe transition to subcutaneous insulin. The goal is fast bedside clarity without losing the biochemical discipline that keeps patients safe.',
        'stats' => [
            ['icon' => 'fas fa-book-open', 'title' => count($dkaSlides) . ' Learning Slides', 'text' => 'From diagnosis and fluids to transition and prevention'],
            ['icon' => 'fas fa-bolt', 'title' => 'Electrolyte-Critical Care', 'text' => 'Potassium, dextrose timing, and resolution endpoints matter'],
            ['icon' => 'fas fa-clipboard-check', 'title' => count($quizData) . ' Quiz Questions', 'text' => 'Rapid retention check before completion'],
        ],
        'callout_icon' => 'fas fa-droplet',
        'callout_title' => 'Core ED Theme',
        'callout_tone' => 'info',
        'callout_body_html' => 'DKA care gets safer when we respect sequence: fluids, potassium logic, insulin, monitoring, and deliberate transition instead of chasing glucose alone.',
    ],
    'objectives' => [
        [
            'title' => 'Knowledge Goals',
            'icon' => 'fas fa-lightbulb',
            'tone' => 'warning',
            'items' => [
                'Differentiate DKA, HHS, and mixed presentations using current adult diagnostic framing',
                'Recognize why β-hydroxybutyrate, severity staging, potassium, and resolution criteria matter more than a single glucose value',
                'Identify modern traps such as euglycemic DKA in SGLT2 inhibitor users',
            ],
        ],
        [
            'title' => 'Clinical Skills',
            'icon' => 'fas fa-hand-holding-medical',
            'tone' => 'success',
            'items' => [
                'Sequence fluids, potassium replacement, insulin, dextrose, and monitoring correctly in adult DKA',
                'Know when mild or uncomplicated moderate DKA may be eligible for subcutaneous rapid-acting insulin protocols and non-ICU pathways',
                'Transition safely to subcutaneous insulin while reducing recurrence risk at discharge',
            ],
        ],
    ],
    'slides' => $dkaSlides,
    'summary' => [
        'core_points' => [
            'Adult DKA requires hyperglycemia or diabetes history, elevated ketones, and metabolic acidosis',
            'DKA severity and mixed HHS physiology help determine unit placement and monitoring intensity',
            'Fluids and potassium logic come before aggressive glucose chasing',
            'Insulin continues until the ketoacidosis resolves, not just until glucose improves',
            'Transition and trigger management are part of the emergency treatment, not an afterthought',
        ],
        'pearl_points' => [
            'Direct β-hydroxybutyrate is better than urine ketones for diagnosis and monitoring',
            'Balanced crystalloids are preferred for many adults when available and may shorten DKA resolution',
            'Routine bicarbonate is not recommended in most adult DKA',
            'SGLT2 inhibitor users can have dangerous DKA with near-normal glucose',
            'Routine phosphate replacement is not required unless depletion is clinically significant',
        ],
        'callout_html' => 'Use the six-question quiz to lock in DKA versus HHS criteria, level-of-care decisions, fluids-first thinking, potassium safety, dextrose timing, and the limited role of bicarbonate in adult DKA.',
    ],
    'quiz' => $quizData,
    'references' => [
        [
            'title' => 'Current Adult Consensus',
            'icon' => 'fas fa-file-medical',
            'tone' => 'primary',
            'items' => [
                [
                    'text' => 'Hyperglycemic Crises in Adults With Diabetes: A Consensus Report (2024)',
                    'url' => 'https://pmc.ncbi.nlm.nih.gov/articles/PMC11272983/',
                ],
                [
                    'text' => 'The 2022 Management of Diabetic Ketoacidosis in Adults guideline (JBDS)',
                    'url' => 'https://pubmed.ncbi.nlm.nih.gov/35224769/',
                ],
            ],
        ],
        [
            'title' => 'Supporting Evidence',
            'icon' => 'fas fa-vials',
            'tone' => 'success',
            'items' => [
                [
                    'text' => 'Clinical effects of balanced crystalloids versus saline in adults with DKA',
                    'url' => 'https://jamanetwork.com/journals/jamanetworkopen/fullarticle/2769905',
                ],
                [
                    'text' => 'Subcutaneous rapid-acting insulin analogues for diabetic ketoacidosis (Cochrane Review)',
                    'url' => 'https://pubmed.ncbi.nlm.nih.gov/26798030/',
                ],
            ],
        ],
    ],
    'completion_cards' => [
        [
            'icon' => 'fas fa-brain',
            'title' => 'Knowledge Acquired',
            'text' => 'You reinforced the current adult DKA diagnostic framework and the modern traps around euglycemic presentations.',
        ],
        [
            'icon' => 'fas fa-user-md',
            'title' => 'Clinical Skills',
            'text' => 'You strengthened your fluids-first, potassium-safe, insulin-disciplined approach to adult hyperglycemic crises.',
        ],
        [
            'icon' => 'fas fa-award',
            'title' => 'Operational Readiness',
            'text' => 'You now have a stronger quick-reference framework for DKA, HHS overlap, and safe transition to subcutaneous therapy.',
        ],
    ],
    'completion_message' => 'You have successfully completed the Emergency DKA Management course.',
    'inline_script' => <<<'JS'
document.addEventListener('DOMContentLoaded', function () {
    const crisisDetails = {
        dka: {
            pill: 'Ketoacidosis dominant',
            title: 'DKA means ketosis plus metabolic acidosis, even when glucose is not dramatic.',
            copy: 'The critical bedside pattern is ketonemia with acidemia. Adults may arrive with glucose below the older 250 mg/dL threshold, especially if they already carry a diabetes diagnosis or have an SGLT2-associated presentation.',
            first: 'Confirm ketones, pH, bicarbonate, potassium, and hemodynamic status. Start with fluids, then use potassium logic before insulin.',
            doNotMiss: 'Euglycemic DKA, pump interruption, pregnancy, and mixed DKA/HHS can all be missed if you anchor on glucose alone.',
            nextMove: 'Treat as DKA until the ketoacidosis resolves, not until the glucose looks reassuring.'
        },
        hhs: {
            pill: 'Hyperosmolar crisis dominant',
            title: 'HHS is a dehydration-and-osmolality emergency more than a ketosis emergency.',
            copy: 'The key danger is profound dehydration, hyperosmolality, and neurologic vulnerability. Mental-status change is common, but it is no longer required for diagnosis in adults.',
            first: 'Respect volume depletion, sodium, osmolality, renal function, and the pace of correction before becoming overly insulin-focused.',
            doNotMiss: 'Older adults with infection, MI, stroke, or social neglect may present with severe HHS and minimal ketones.',
            nextMove: 'Fluids come first, then insulin more deliberately, while watching the neurologic story and osmolality trend.'
        },
        mixed: {
            pill: 'Overlap crisis',
            title: 'Mixed DKA/HHS patients can be acidotic and dangerously hyperosmolar at the same time.',
            copy: 'These patients need the discipline of the DKA pathway plus the caution of an osmolality-heavy HHS case. The overlap group can deteriorate neurologically while still looking biochemically “typical” for DKA.',
            first: 'Follow the ketoacidosis pathway, but watch sodium, corrected sodium, osmolality, and mental status more carefully than in straightforward DKA.',
            doNotMiss: 'Very high glucose, severe dehydration, and drowsiness in an acidotic patient should make you think overlap, not “pure DKA.”',
            nextMove: 'Use monitored care and reassess trajectory often because both acidosis and osmotic injury are active threats.'
        }
    };

    const triggerDetails = {
        infection: {
            pill: 'Most common trigger',
            title: 'Infection still leads the precipitant list.',
            copy: 'Pneumonia, urinary infection, skin infection, sepsis, and occult infection can all precipitate DKA or HHS through stress hormones and insulin resistance.',
            first: 'Look for fever, infiltrates, urinary symptoms, wounds, leukocytosis, and a source that needs treatment now.',
            doNotMiss: 'A patient can have normal temperature early and still have infection-driven DKA.',
            nextMove: 'Treat the trigger in parallel with the crisis: cultures when appropriate, source evaluation, and antibiotics when the infection story is real.'
        },
        infarction: {
            pill: 'Vascular stress trigger',
            title: 'MI, stroke, and mesenteric ischemia can be the hidden cause.',
            copy: 'Acute ischemic events drive a major catecholamine and cortisol surge. Older adults with HHS especially can present with vascular catastrophes rather than simple medication lapse.',
            first: 'Watch for chest pain, ECG changes, focal deficits, abdominal pain out of proportion, and unexplained lactate or shock.',
            doNotMiss: 'Do not blame persistent pain entirely on DKA if the exam or history suggests infarction.',
            nextMove: 'Expand the workup fast when the vascular story is believable.'
        },
        iatrogenic: {
            pill: 'Medication trigger',
            title: 'Modern DKA can be medication-associated, especially with SGLT2 inhibitors.',
            copy: 'Steroids, thiazides, atypical antipsychotics, and especially SGLT2 inhibitors can worsen insulin deficiency or create euglycemic DKA.',
            first: 'Review the medication list early instead of after the gap starts closing.',
            doNotMiss: 'Near-normal glucose does not protect an SGLT2 user from DKA.',
            nextMove: 'Stop the offending medication when appropriate and manage the crisis with the same biochemical discipline.'
        },
        incision: {
            pill: 'Surgery / trauma trigger',
            title: 'Recent surgery or trauma can tip a vulnerable patient into crisis.',
            copy: 'Tissue injury, fasting, interrupted insulin, pain, and infection risk all contribute. Burns and major trauma can also create overlap physiology.',
            first: 'Ask about recent procedures, injuries, decreased intake, and insulin interruptions around the event.',
            doNotMiss: 'Do not overlook occult infection or bleeding after recent surgery.',
            nextMove: 'Treat the DKA, but also decide whether this is really a post-op complication pathway.'
        },
        intoxication: {
            pill: 'Toxic / alcohol trigger',
            title: 'Alcohol and toxins can blur the line between DKA, starvation ketosis, and toxic-metabolic illness.',
            copy: 'Alcohol use disorder, cocaine, and mixed ingestions can precipitate or complicate DKA. Vomiting and poor intake can make the biochemical picture more confusing.',
            first: 'Clarify alcohol, substance, starvation, and ingestion history early.',
            doNotMiss: 'Do not call everything “alcoholic ketoacidosis” without checking whether diabetes and insulin deficiency are also in play.',
            nextMove: 'Use the history, glucose pattern, ketones, and overall metabolic picture to separate the crisis correctly.'
        },
        initial: {
            pill: 'New diabetes trigger',
            title: 'For some patients, DKA is how diabetes announces itself.',
            copy: 'New-onset diabetes remains a common entry point into DKA, especially in younger adults but not only there.',
            first: 'Ask about weight loss, polyuria, polydipsia, prior symptoms, and whether the patient has ever been told they have diabetes.',
            doNotMiss: 'New diabetes patients often need more education and follow-up support than returning patients with a known regimen.',
            nextMove: 'Start the crisis treatment, but also prepare for education, insulin teaching, and a clearer diagnosis plan.'
        },
        insulin: {
            pill: 'Most practical trigger',
            title: 'Missed insulin, pump failure, or insulin rationing is still one of the most common causes.',
            copy: 'Patients may stop insulin because of affordability, vomiting, fear of hypoglycemia, misunderstanding, or pump / infusion-set failure.',
            first: 'Ask directly whether insulin was missed, whether the pump delivered correctly, and whether cost or access is part of the story.',
            doNotMiss: 'Do not discharge a patient with the same broken insulin access problem that caused this admission.',
            nextMove: 'Fix the supply problem, the teaching gap, or the pump issue before calling the discharge safe.'
        }
    };

    const sequenceDetails = {
        fluids: {
            pill: 'Step 1',
            title: 'Fluids come first because perfusion and renal clearance are part of the treatment.',
            copy: 'Restoring intravascular volume improves circulation, lowers glucose before insulin, and helps the kidneys clear the biochemical chaos. For many adults, balanced crystalloids are preferred when available.',
            first: 'Start isotonic crystalloid promptly and reassess hemodynamics, sodium, urine output, and mental status.',
            doNotMiss: 'Fluid-sensitive adults with ESRD, heart failure, or pulmonary edema still need resuscitation, just with a more careful pace.',
            nextMove: 'Do not rush to insulin before the patient has begun volume restoration.'
        },
        potassium: {
            pill: 'Step 2',
            title: 'Potassium logic decides whether insulin is safe yet.',
            copy: 'Total body potassium is depleted even when the initial serum number looks normal or high. Insulin can cause a dangerous intracellular shift quickly.',
            first: 'If potassium is below 3.5 mmol/L, delay insulin and replace potassium first.',
            doNotMiss: 'A “normal” starting potassium can still crash after fluids and insulin begin.',
            nextMove: 'Use frequent rechecks and target a safer potassium range while treatment continues.'
        },
        insulin: {
            pill: 'Step 3',
            title: 'Insulin stops ketogenesis, but only after fluids and potassium are addressed.',
            copy: 'The real endpoint is ketone and acid-base recovery. A nice glucose value without closed ketoacidosis is not a success state.',
            first: 'Use fixed-rate IV insulin for most adults after the fluid and potassium check is safe.',
            doNotMiss: 'Stopping insulin too early is one of the fastest ways to recreate the crisis.',
            nextMove: 'Continue insulin until the DKA resolves by ketone and acid-base criteria.'
        },
        dextrose: {
            pill: 'Step 4',
            title: 'Dextrose is not a sign to stop treatment; it is how you keep insulin going safely.',
            copy: 'Once glucose falls below about 250 mg/dL, dextrose must be added so insulin can continue clearing ketones without creating hypoglycemia.',
            first: 'Add dextrose and reduce the insulin rate rather than shutting the drip off.',
            doNotMiss: 'The patient who becomes hypoglycemic before the gap closes needs more dextrose, not abandonment of the insulin plan.',
            nextMove: 'Think of dextrose as part of DKA treatment, not as a contradiction to it.'
        }
    };

    function renderDkaPanel(panel, detail) {
        if (!panel || !detail) {
            return;
        }

        panel.innerHTML = `
            <div class="dka-panel__headline">
                <span class="dka-panel__pill">${detail.pill}</span>
                <h4 class="dka-panel__title">${detail.title}</h4>
            </div>
            <p class="dka-panel__copy">${detail.copy}</p>
            <div class="dka-panel__grid">
                <div class="dka-panel__card">
                    <h4>High-yield first move</h4>
                    <p>${detail.first}</p>
                </div>
                <div class="dka-panel__card">
                    <h4>Do not miss</h4>
                    <p>${detail.doNotMiss}</p>
                </div>
                <div class="dka-panel__card">
                    <h4>ED next step</h4>
                    <p>${detail.nextMove}</p>
                </div>
            </div>
        `;
    }

    function bindDkaInteractive(rootSelector, buttonSelector, panelSelector, map, keyAttribute, defaultKey) {
        document.querySelectorAll(rootSelector).forEach(function (root) {
            const panel = root.querySelector(panelSelector);
            const buttons = Array.from(root.querySelectorAll(buttonSelector));

            function activate(key) {
                buttons.forEach(function (button) {
                    const isActive = button.getAttribute(keyAttribute) === key;
                    button.classList.toggle('is-active', isActive);
                    button.setAttribute('aria-selected', isActive ? 'true' : 'false');
                });
                renderDkaPanel(panel, map[key]);
            }

            buttons.forEach(function (button) {
                button.addEventListener('click', function () {
                    activate(button.getAttribute(keyAttribute));
                });
            });

            activate(defaultKey);
        });
    }

    bindDkaInteractive('[data-dka-crisis-root]', '[data-dka-crisis]', '[data-dka-crisis-panel]', crisisDetails, 'data-dka-crisis', 'dka');
    bindDkaInteractive('[data-dka-trigger-root]', '[data-dka-trigger]', '[data-dka-trigger-panel]', triggerDetails, 'data-dka-trigger', 'infection');
    bindDkaInteractive('[data-dka-sequence-root]', '[data-dka-sequence]', '[data-dka-sequence-panel]', sequenceDetails, 'data-dka-sequence', 'fluids');
});
JS,
];

require_once __DIR__ . '/../../includes/course_shell_renderer.php';
