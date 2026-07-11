<?php
/** @note PHP 8.4+ runtime target (EduBasic modernization) */
$courseConfig = [
    'title' => 'Hajj Heat-Related Illnesses',
    'subtitle' => 'Heat Exhaustion, Heatstroke, Dehydration, and Field Response',
    'author' => 'AAliMD',
    'year' => '2026',
    'theme' => 'theme-hajj.css',
    'body_class' => 'course-hajj',
    'estimated_minutes' => 21,
    'hero' => [
        'icon' => 'fas fa-sun',
        'section_icon' => 'fas fa-person-walking',
        'headline' => 'Heat Safety During the Pilgrimage',
        'body_html' => 'This module prepares teams for one of the most time-critical Hajj threats: heat injury during movement between rituals, prolonged standing, and crowd exposure. The practical goal is to recognize heat stress early, separate heat exhaustion from heatstroke, cool aggressively, and decide when a pilgrim must stop rituals and move to higher care.',
        'stats' => [
            ['icon' => 'fas fa-layer-group', 'title' => '14 Learning Slides', 'text' => 'Pilgrimage heat patterns, cooling, monitoring, complications, and prevention'],
            ['icon' => 'fas fa-brain', 'title' => '7 Quiz Questions', 'text' => 'Rapid retention check for frontline decision-making'],
            ['icon' => 'fas fa-umbrella-beach', 'title' => 'Operational Depth', 'text' => 'Built around Arafat, Tawaf, Mina, Jamarat, and safe no-return decisions'],
        ],
        'callout_icon' => 'fas fa-temperature-high',
        'callout_title' => 'Operational Theme',
        'callout_tone' => 'warning',
        'callout_body_html' => 'Cool first, transfer in parallel, and never let a neurologically abnormal pilgrim keep walking in direct sun.',
    ],
    'objectives' => [
        [
            'title' => 'Knowledge Goals',
            'icon' => 'fas fa-lightbulb',
            'tone' => 'warning',
            'items' => [
                'Recognize the Hajj sites and timings most associated with thermal injury',
                'Differentiate cramps, syncope, exhaustion, dehydration, and heatstroke',
                'Identify medication and chronic disease factors that amplify heat risk',
            ],
        ],
        [
            'title' => 'Practice Goals',
            'icon' => 'fas fa-hand-holding-medical',
            'tone' => 'success',
            'items' => [
                'Launch a field cooling response before transport is complete',
                'Escalate immediately when neurologic symptoms or shock appear',
                'Give clear return-to-ritual or stop-ritual instructions after reassessment',
            ],
        ],
    ],
    'slides' => [
        [
            'nav_title' => 'Route Heat Risk',
            'title_html' => "<i class='fas fa-route text-yellow-200'></i> Why Heat Defines Hajj Risk",
            'subtitle' => 'Pilgrimage, distance, and climate',
            'heading_html' => "<i class='fas fa-map-location-dot'></i> The exposure pattern is built into the rituals",
            'content_html' => "Current CDC Hajj guidance notes that some pilgrims walk roughly <strong>55-65 km</strong> across the five days of Hajj. Saudi Ministry of Health guidance separately identifies high-incidence thermal injury zones such as <strong>Tawaf at noon, Upper Arafat at noon, and Mina/Jamarat during long crowded walks</strong>. That means heat injury is not a random complication. It is a predictable operational risk tied to route, timing, humidity, and exertion.",
            'extra_html' => "<div class='grid-3 mt-6'><div class='card' style='border-top: 4px solid var(--warning);'><h3 style='font-weight:700; margin-bottom:0.75rem;'>Arafat</h3><p>Long outdoor exposure with prayer, walking, and delayed self-reporting.</p></div><div class='card' style='border-top: 4px solid var(--secondary);'><h3 style='font-weight:700; margin-bottom:0.75rem;'>Tawaf</h3><p>Dense crowding, reflective heat, prolonged standing, and delayed access out of the flow.</p></div><div class='card' style='border-top: 4px solid var(--accent);'><h3 style='font-weight:700; margin-bottom:0.75rem;'>Mina and Jamarat</h3><p>Distance, crowd pressure, and exertion compound dehydration and fatigue.</p></div></div>",
            'flashcards' => [
            [
                'tone' => 'primary',
                'front_eyebrow' => 'Recall',
                'front_title' => 'Route Heat Risk',
                'front_body' => 'How should you think geographically about heat cases on the route?',
                'back_eyebrow' => 'Pearl',
                'back_title' => 'Remember',
                'back_body' => 'Think geographically. When the route is hot, the next heat case is often minutes away, not hours away.',
            ],
        ],
        'pearl' => 'Think geographically. When the route is hot, the next heat case is often minutes away, not hours away.',
        ],
        [
            'nav_title' => 'High-Risk Pilgrims',
            'title_html' => "<i class='fas fa-triangle-exclamation text-orange-300'></i> Who Deteriorates First",
            'subtitle' => 'Risk groups before collapse',
            'heading_html' => "<i class='fas fa-user-shield'></i> Vulnerability is usually visible before the event",
            'content_html' => "Heat risk rises sharply in older adults, pilgrims with chronic heart or lung disease, kidney disease, diabetes, obesity, fever, limited conditioning, recent illness, or poor hydration. Saudi health requirements for Hajj 1447H (2026) specifically warn that severe chronic disease can undermine the physical ability required for Hajj, and the same document highlights medications such as <strong>diuretics</strong> as agents that may worsen dehydration or interfere with heat exchange.",
            'extra_html' => "<div class='highlight-box info mt-6'><h4 style='font-weight:700; margin-bottom:0.5rem;'><i class='fas fa-notes-medical'></i> High-risk review before travel</h4><p style='margin:0;'>Ask about prior heat illness, routine diuretic use, poor mobility, missed medications, limited oral intake, and whether the pilgrim has a written medical summary. These details often predict who will decompensate in the crowd.</p></div>",
            'flashcards' => [
            [
                'tone' => 'info',
                'front_eyebrow' => 'Recall',
                'front_title' => 'High-Risk Pilgrims',
                'front_body' => 'Can a pilgrim already be on the heat pathway before the thermometer is high?',
                'back_eyebrow' => 'Pearl',
                'back_title' => 'Remember',
                'back_body' => 'A tired pilgrim with diuretics, poor intake, and dizziness is already on the heat pathway even before the thermometer is high.',
            ],
        ],
        'pearl' => 'A tired pilgrim with diuretics, poor intake, and dizziness is already on the heat pathway even before the thermometer is high.',
        ],
        [
            'nav_title' => 'Heat Illness Spectrum',
            'title_html' => "<i class='fas fa-list-check text-teal-200'></i> The Heat Illness Spectrum",
            'subtitle' => 'Not every hot pilgrim has heatstroke',
            'heading_html' => "<i class='fas fa-temperature-half'></i> Sort mild heat strain from life-threatening heatstroke",
            'content_html' => "The frontline task is classification. Heat cramps and heat syncope may respond quickly to rest, cooling, and oral fluids. <strong>Heat exhaustion</strong> usually presents with weakness, nausea, headache, heavy sweating, thirst, and dizziness. <strong>Heatstroke</strong> is different: core temperature is very high and central nervous system function is impaired, leading to confusion, delirium, seizures, or coma. Once mental status is altered, this becomes a time-critical emergency.",
            'extra_html' => <<<'HTML'
<div class='card mt-6' style='border-left: 4px solid var(--primary);'>
  <h3 style='font-weight:700; margin-bottom:1rem;'><i class='fas fa-table'></i> Quick sorting table</h3>
  <div class='overflow-x-auto'>
    <table class='w-full text-left border-collapse'>
      <thead>
        <tr class='bg-gray-50'>
          <th class='p-3 border-b'>Pattern</th>
          <th class='p-3 border-b'>Typical findings</th>
          <th class='p-3 border-b'>Immediate move</th>
        </tr>
      </thead>
      <tbody>
        <tr>
          <td class='p-3 border-b font-semibold'>Heat cramps / syncope</td>
          <td class='p-3 border-b'>Painful spasms or brief fainting after exertion</td>
          <td class='p-3 border-b'>Shade, rest, cooling, oral rehydration if safe</td>
        </tr>
        <tr>
          <td class='p-3 border-b font-semibold'>Heat exhaustion</td>
          <td class='p-3 border-b'>Heavy sweating, weakness, nausea, thirst, dizziness</td>
          <td class='p-3 border-b'>Active cooling plus reassessment within minutes</td>
        </tr>
        <tr>
          <td class='p-3 font-semibold'>Heatstroke</td>
          <td class='p-3'>Altered mental status, collapse, seizures, coma</td>
          <td class='p-3'>Emergency activation, aggressive cooling, urgent transport</td>
        </tr>
      </tbody>
    </table>
  </div>
</div>
<div class='hhx-lab mt-6' data-hhx-spectrum-root>
  <div class='hhx-chip-grid'>
    <button type='button' class='hhx-chip' data-key='cramps'>Heat cramps / syncope</button>
    <button type='button' class='hhx-chip' data-key='exhaustion'>Heat exhaustion</button>
    <button type='button' class='hhx-chip' data-key='heatstroke'>Heatstroke</button>
    <button type='button' class='hhx-chip' data-key='noreturn'>Unsafe for return</button>
  </div>
  <div class='hhx-panel' data-hhx-panel>
    <p class='hhx-kicker'>Heat sorter</p>
    <h4>Pick the bedside pattern</h4>
    <p>Use the spectrum as a rapid operational branch: what does it look like, what should happen now, and what means the pilgrim should not re-enter the route?</p>
  </div>
</div>
HTML,
            'flashcards' => [
            [
                'tone' => 'warning',
                'front_eyebrow' => 'Recall',
                'front_title' => 'Heat Illness Spectrum',
                'front_body' => 'What neurologic change is the line you cannot miss?',
                'back_eyebrow' => 'Pearl',
                'back_title' => 'Remember',
                'back_body' => 'Neurologic change is the line you cannot miss. Once confusion or seizure appears, treat as heatstroke until proven otherwise.',
            ],
        ],
        'pearl' => 'Neurologic change is the line you cannot miss. Once confusion or seizure appears, treat as heatstroke until proven otherwise.',
        ],
        [
            'nav_title' => 'Heat Exhaustion',
            'title_html' => "<i class='fas fa-droplet text-cyan-200'></i> Heat Exhaustion",
            'subtitle' => 'The window where we can still prevent collapse',
            'heading_html' => "<i class='fas fa-stethoscope'></i> Recognize the pre-shock stage early",
            'content_html' => "Saudi MOH public guidance describes common early symptoms as <strong>headache, heavy sweating, nausea, weakness, extreme thirst, and vertigo</strong>. Many pilgrims will minimize these symptoms because they are trying to continue rituals. That is why teams need a low threshold to stop exertion, move the patient out of sun, begin cooling, and reassess after a short interval rather than waiting for obvious collapse.",
            'extra_html' => "<div class='grid-2 mt-6'><div class='card' style='border-top: 4px solid var(--success);'><h3 style='font-weight:700; margin-bottom:0.75rem;'>Usually present</h3><ul class='space-y-2'><li>Headache</li><li>Heavy sweating</li><li>Nausea or weakness</li><li>Extreme thirst</li><li>Dizziness when standing or walking</li></ul></div><div class='card' style='border-top: 4px solid var(--danger);'><h3 style='font-weight:700; margin-bottom:0.75rem;'>Escalation signs</h3><ul class='space-y-2'><li>Confusion or agitation</li><li>Syncope that does not rapidly clear</li><li>Persistent vomiting</li><li>Hypotension or poor perfusion</li><li>No improvement after active cooling</li></ul></div></div>",
            'flashcards' => [
            [
                'tone' => 'success',
                'front_eyebrow' => 'Recall',
                'front_title' => 'Heat Exhaustion',
                'front_body' => 'When should you stop treating heat exhaustion like a minor complaint?',
                'back_eyebrow' => 'Pearl',
                'back_title' => 'Remember',
                'back_body' => 'If the patient does not clearly improve after early cooling and rest, stop treating it like a minor complaint.',
            ],
        ],
        'pearl' => 'If the patient does not clearly improve after early cooling and rest, stop treating it like a minor complaint.',
        ],
        [
            'nav_title' => 'Heatstroke Red Flags',
            'title_html' => "<i class='fas fa-brain text-red-300'></i> Heatstroke",
            'subtitle' => 'A neurologic emergency in the crowd',
            'heading_html' => "<i class='fas fa-siren-on'></i> Heatstroke is not just severe dehydration",
            'content_html' => "MOH heat injury guidance defines sunstroke as a severe rise in body temperature, often above <strong>40&deg;C</strong>, with failure of thermoregulation and central nervous system dysfunction. Delirium, convulsions, coma, severe agitation, and collapse all fit the picture. At this point the priority is not oral fluids or rest alone. The priority is <strong>rapid cooling plus emergency evacuation</strong> while protecting airway, breathing, and circulation.",
            'extra_html' => "<div class='highlight-box danger mt-6'><h4 style='font-weight:700; margin-bottom:0.5rem;'><i class='fas fa-bolt'></i> Heatstroke red flags</h4><p style='margin:0;'>Altered mental status, seizure, persistent hypotension, hot dry skin or paradoxically persistent sweating, inability to protect the airway, or signs of multiorgan dysfunction all require emergency-level management.</p></div>",
            'micro_check' => [
                'tone' => 'danger',
                'eyebrow' => 'Scenario',
                'title' => 'Quick Heatstroke Decision',
                'prompt' => 'A 55-year-old pilgrim arrives confused with a core temperature of 40.5C after prolonged sun exposure. What is the immediate next step?',
                'options' => [
                    'A' => 'Let the pilgrim rest in place and try oral fluids first',
                    'B' => 'Start rapid cooling and arrange emergency evacuation in parallel',
                    'C' => 'Wait for laboratory confirmation before escalating',
                    'D' => 'Allow the pilgrim to continue once the crowd thins',
                ],
                'answer' => 'B',
                'explanation' => 'Neurologic dysfunction plus severe hyperthermia should be treated as heatstroke. Cooling and evacuation must start immediately and in parallel.',
                'success_message' => 'Yes. Heatstroke is a time-critical cooling and transfer emergency.',
                'failure_message' => 'This presentation should not be managed as simple exhaustion or delayed until more data arrives.',
            ],
            'flashcards' => [
            [
                'tone' => 'danger',
                'front_eyebrow' => 'Recall',
                'front_title' => 'Heatstroke Red Flags',
                'front_body' => 'Should you wait for a perfect temperature before treating heatstroke?',
                'back_eyebrow' => 'Pearl',
                'back_title' => 'Remember',
                'back_body' => 'Do not wait for a perfect temperature reading when the neurologic picture is already telling you the answer.',
            ],
        ],
        'pearl' => 'Do not wait for a perfect temperature reading when the neurologic picture is already telling you the answer.',
        ],
        [
            'nav_title' => 'First 5 Minutes',
            'title_html' => "<i class='fas fa-fan text-blue-200'></i> First 5 Minutes in the Field",
            'subtitle' => 'Cooling and transport start together',
            'heading_html' => "<i class='fas fa-kit-medical'></i> The immediate response sequence",
            'content_html' => "Saudi MOH first-aid guidance for severe heat illness is clear: stay with the patient, call for emergency help, move the patient to a cool place, remove outer clothing, cool the body with cold water or cold compresses, and circulate air with a fan or air conditioner if possible. In practice, the first five minutes should run in parallel: <strong>shade, expose, cool, monitor, and move</strong>.",
            'extra_html' => "<div class='card mt-6' style='border-top: 4px solid var(--info);'><h3 style='font-weight:700; margin-bottom:1rem;'><i class='fas fa-person-running'></i> Parallel response checklist</h3><ol class='space-y-2' style='padding-left:1.25rem;'><li>Move out of the crowd flow and into shade or a cooled zone.</li><li>Remove excess clothing and place cold compresses on the head, neck, and axillae.</li><li>Use a fan or active airflow whenever available.</li><li>Monitor mental status, pulse, breathing, and ability to drink safely.</li><li>Arrange urgent transport if there is neurologic change, shock, or no prompt improvement.</li></ol></div>",
            'flashcards' => [
                [
                    'tone' => 'info',
                    'front_eyebrow' => 'Field Sequence',
                    'front_title' => 'First move',
                    'front_body' => 'What should the team do before the transport chain is fully organized?',
                    'back_eyebrow' => 'Answer',
                    'back_title' => 'Start cooling immediately',
                    'back_body' => 'Move to shade, expose the patient, and begin cooling while emergency transfer is being arranged.',
                ],
                [
                    'tone' => 'danger',
                    'front_eyebrow' => 'Red Flag',
                    'front_title' => 'Stop the ritual now?',
                    'front_body' => 'Which bedside change means the pilgrim should no longer keep walking in the crowd?',
                    'back_eyebrow' => 'Answer',
                    'back_title' => 'Any neurologic abnormality',
                    'back_body' => 'Confusion, agitation, seizure, or collapse should be treated as heatstroke until proven otherwise.',
                ],
                [
                    'tone' => 'success',
                    'front_eyebrow' => 'Memory Hook',
                    'front_title' => 'Five-word response',
                    'front_body' => 'Can you recall the parallel field sequence from memory before you flip?',
                    'back_eyebrow' => 'Answer',
                    'back_title' => 'Shade, expose, cool, monitor, move',
                    'back_body' => 'This is the practical sequence for the first five minutes of severe heat illness during Hajj.',
                ],
            ],
            'pearl' => 'Transport should never delay cooling. The body has to be cooled while the transfer is being organized.',
        ],
        [
            'nav_title' => 'Fluids and Medication Traps',
            'title_html' => "<i class='fas fa-glass-water text-sky-200'></i> Fluids, Salts, and Medication Traps",
            'subtitle' => 'Hydration is more than telling people to drink',
            'heading_html' => "<i class='fas fa-vial-circle-check'></i> Rehydrate safely and review what worsens loss",
            'content_html' => "MOH Hajj guidance advises pilgrims to drink fluids regularly and not wait for thirst. It also warns against caffeinated or heavily sweetened drinks when heat stress is building. For stable patients who are awake and not vomiting, oral rehydration can reverse the downward spiral. But clinicians should also ask what is pushing water loss: diuretics, poor appetite, vomiting, diarrhea, fever, or relentless exertion in full sun.",
            'extra_html' => "<div class='grid-2 mt-6'><div class='card'><h3 style='font-weight:700; margin-bottom:0.75rem;'>Helpful</h3><ul class='space-y-2'><li>Frequent fluids before thirst becomes severe</li><li>Rest breaks in shaded or cooled areas</li><li>Medication review before Hajj for heat-sensitive regimens</li></ul></div><div class='card'><h3 style='font-weight:700; margin-bottom:0.75rem;'>Risk multipliers</h3><ul class='space-y-2'><li>Diuretics or poor access to medications</li><li>Persistent vomiting or diarrhea</li><li>Overconfidence after temporary improvement</li></ul></div></div>",
            'pearl' => 'A heat case that keeps recurring often has an uncorrected driver such as ongoing diuretics, diarrhea, or immediate return to exertion.',
        ],
        [
            'nav_title' => 'Prevention by Timing',
            'title_html' => "<i class='fas fa-clock text-amber-200'></i> Prevention by Timing and Route",
            'subtitle' => 'The best heat case is the one we intercept upstream',
            'heading_html' => "<i class='fas fa-umbrella'></i> Prevention bundle for teams and pilgrims",
            'content_html' => "MOH guidance recommends avoiding direct sun exposure, using umbrellas, staying hydrated, and reducing time in exposed areas especially between <strong>10:00 am and 4:00 pm</strong>. CDC Hajj guidance adds that many rituals can be performed after sunset or modified when illness makes direct exposure unsafe. Operationally, this means education should be tied to route planning, not just posters.",
            'extra_html' => "<div class='highlight-box success mt-6'><h4 style='font-weight:700; margin-bottom:0.5rem;'><i class='fas fa-shield-heart'></i> Prevention bundle</h4><p style='margin:0;'>Shade whenever possible, regular fluid intake, light clothing, umbrellas, early rest breaks, buddy observation, and willingness to postpone non-essential exertion are the pillars of heat prevention during Hajj.</p></div>",
            'pearl' => 'If the crowd has entered a high-heat window, prevention must become active and repeated, not passive and one-time.',
        ],
        [
            'nav_title' => 'Special Populations',
            'title_html' => "<i class='fas fa-user-group text-green-200'></i> Special Populations",
            'subtitle' => 'Chronic disease, frailty, and ritual modification',
            'heading_html' => "<i class='fas fa-wheelchair'></i> Safer options are part of good medical care",
            'content_html' => "Saudi guidance for chronic disease during Hajj emphasizes medical review before travel, carrying a medical report, taking enough medication, and using a wheelchair during Tawaf or Sa'i when fatigue develops. CDC also notes that, except for presence on Arafat at the required time, many rituals can be delayed, performed by proxy, or adapted when illness intervenes. Good Hajj medicine respects both safety and ritual continuity.",
            'extra_html' => "<div class='card mt-6' style='border-left: 4px solid var(--secondary);'><h3 style='font-weight:700; margin-bottom:1rem;'><i class='fas fa-clipboard-check'></i> Ask before clearing return to rituals</h3><ul class='space-y-2'><li>Has mental status normalized?</li><li>Can the pilgrim walk without recurrent dizziness?</li><li>Is oral intake reliable?</li><li>Has the medication plan been adjusted if needed?</li><li>Is the next ritual route safer if delayed or modified?</li></ul></div>",
            'pearl' => 'A wheelchair or delayed ritual is often the medically correct intervention, not a failure of the pilgrimage plan.',
        ],
        [
            'nav_title' => 'Cooling Methods',
            'title_html' => "<i class='fas fa-snowflake text-cyan-100'></i> Cooling Methods That Work in the Real Hajj Field",
            'subtitle' => 'The team needs methods that can start now, not only after arrival',
            'heading_html' => "<i class='fas fa-fan'></i> The best cooling method is the one your team can launch immediately and sustain safely",
            'content_html' => "MOH first-aid guidance emphasizes immediate relocation, clothing removal, cold water or cold compresses, and active air circulation. In practice, field teams should think in layers: move to shade or cooled shelter, expose the trunk and neck as culturally and practically appropriate, apply cold water or cold compresses, and keep airflow moving. Cooling should continue during handoff and transport, not stop when the stretcher appears.",
            'extra_html' => "<div class='grid-2 mt-6'><div class='card'><h3 style='font-weight:700; margin-bottom:0.75rem;'>High-yield field methods</h3><ul class='space-y-2'><li>Shade or air-conditioned shelter</li><li>Cold compresses to head, neck, and axillae</li><li>Fan-assisted airflow</li><li>Repeated reassessment while transfer is arranged</li></ul></div><div class='card'><h3 style='font-weight:700; margin-bottom:0.75rem;'>Common mistakes</h3><ul class='space-y-2'><li>Stopping cooling once transport is called</li><li>Letting the patient remain clothed in direct heat</li><li>Returning the pilgrim to the crowd after only temporary improvement</li><li>Delaying escalation for neurologic red flags</li></ul></div></div>",
            'flashcards' => [
                [
                    'tone' => 'info',
                    'front_eyebrow' => 'Cooling principle',
                    'front_title' => 'When should cooling stop?',
                    'front_body' => 'Think about what happens during transport and handoff.',
                    'back_eyebrow' => 'Answer',
                    'back_title' => 'Not when the ambulance arrives',
                    'back_body' => 'Cooling continues during transfer and reassessment until the patient is clearly improving under medical supervision.',
                ],
            ],
            'pearl' => 'Calling for help is not the end of the cooling phase. It is the start of a longer one.',
        ],
        [
            'nav_title' => 'Monitoring and Triage',
            'title_html' => "<i class='fas fa-heart-pulse text-rose-100'></i> Monitoring and Triage After the First Cooling Moves",
            'subtitle' => 'Improvement must be observed, not assumed',
            'heading_html' => "<i class='fas fa-clipboard-list'></i> A heat patient is safer only when the trend is safer",
            'content_html' => "After first cooling, teams should reassess mental status, pulse, perfusion, temperature when available, vomiting, ability to drink safely, and the stability of standing or walking. MOH heat guidance advises urgent medical assessment if symptoms fail to improve after initial cooling. In a Hajj setting, serial trend matters because the pilgrim who looks slightly better at minute five may still fail on the next walk or in the next hot bottleneck.",
            'extra_html' => "<div class='card mt-6' style='border-top: 4px solid var(--warning);'><h3 style='font-weight:700; margin-bottom:1rem;'><i class='fas fa-repeat'></i> Reassessment bundle</h3><ul class='space-y-2'><li>Is the pilgrim alert and oriented now?</li><li>Has dizziness clearly improved or only partially improved?</li><li>Can the patient drink without vomiting or aspiration concern?</li><li>Is the pulse still rapid or the patient poorly perfused?</li><li>Would the next ritual segment recreate the same heat stress immediately?</li></ul></div>",
            'micro_check' => [
                'tone' => 'warning',
                'eyebrow' => 'Reassessment',
                'title' => 'Quick No-Return Signal',
                'prompt' => 'Which finding after initial cooling most clearly makes return to rituals unsafe right now?',
                'options' => [
                    'A' => 'The pilgrim asks whether prayers can be delayed',
                    'B' => 'Persistent vomiting and incomplete recovery of strength',
                    'C' => 'The pilgrim feels embarrassed about leaving the crowd',
                    'D' => 'The team is short on chairs',
                ],
                'answer' => 'B',
                'explanation' => 'Persistent vomiting and incomplete functional recovery mean the patient is not safely stabilized for renewed heat exposure.',
                'success_message' => 'Correct. The reassessment trend is still unsafe.',
                'failure_message' => 'Look for persistent physiologic or functional instability after cooling.',
            ],
            'pearl' => 'Heat triage is a trend decision, not a single-vital-sign decision.',
        ],
        [
            'nav_title' => 'Complications',
            'title_html' => "<i class='fas fa-triangle-exclamation text-red-200'></i> Complications That Mean the Heat Event Is Bigger Than It Looks",
            'subtitle' => 'Severe heat illness can injure more than the skin and the circulation',
            'heading_html' => "<i class='fas fa-vial-circle-check'></i> Think kidneys, muscle breakdown, electrolytes, and prolonged recovery",
            'content_html' => "Severe heat illness can evolve into kidney injury, severe dehydration, rhabdomyolysis, electrolyte disturbances, and prolonged weakness even when the pilgrim initially wakes up or feels more alert. That is why heatstroke and near-heatstroke patients need facility-level reassessment, not reassurance in the field. A patient who cannot maintain oral intake or continues to vomit is also at risk of worsening dehydration even if the crowd pressure temporarily eases.",
            'extra_html' => "<div class='grid-3 mt-6'><div class='card'><h3 style='font-weight:700; margin-bottom:0.75rem;'>Kidney risk</h3><p>Poor intake, heat stress, and low perfusion can combine into acute kidney injury.</p></div><div class='card'><h3 style='font-weight:700; margin-bottom:0.75rem;'>Muscle injury</h3><p>Severe exertional heat illness can involve muscle breakdown and delayed pain or weakness.</p></div><div class='card'><h3 style='font-weight:700; margin-bottom:0.75rem;'>Return risk</h3><p>A pilgrim who looks better briefly may still deteriorate during the next exposure or overnight.</p></div></div>",
            'pearl' => 'Heatstroke follow-up is about what the organs suffered, not only what the thermometer showed.',
        ],
        [
            'nav_title' => 'Team Surveillance',
            'title_html' => "<i class='fas fa-people-line text-amber-100'></i> Team Surveillance, Buddy Checks, and Heat Messaging",
            'subtitle' => 'The safest heat case is intercepted before collapse',
            'heading_html' => "<i class='fas fa-bullhorn'></i> Prevention becomes stronger when the whole team watches the route together",
            'content_html' => "CDC and MOH both support practical heat-risk reduction: shade, umbrellas, hydration, and shifting exertion where possible. Operationally, teams should go further by encouraging buddy observation, early reporting of dizziness, shaded pause points, and direct messaging about the most dangerous heat windows. A pilgrim is more likely to present early if the system keeps saying that stopping is acceptable and expected.",
            'extra_html' => "<div class='highlight-box success mt-6'><h4 style='font-weight:700; margin-bottom:0.5rem;'><i class='fas fa-people-group'></i> Crowd-facing script</h4><p style='margin:0;'>Tell pilgrims before the hottest segments: use shade and umbrellas, drink before thirst, report dizziness early, and accept wheelchairs or delayed rituals if symptoms appear. Normalizing early help-seeking prevents late dramatic collapse.</p></div>",
            'pearl' => 'Heat prevention works best when the crowd hears permission to stop before the body forces it.',
        ],
        [
            'nav_title' => 'Safe Return',
            'title_html' => "<i class='fas fa-hospital-user text-indigo-200'></i> Disposition and Safe Return",
            'subtitle' => 'Who can resume and who must escalate',
            'heading_html' => "<i class='fas fa-door-open'></i> Closing the loop after stabilization",
            'content_html' => "Minor heat strain may recover with rest, cooling, and fluids, but the clinician still has to decide if the pilgrim can safely re-enter the same environment. Any patient with altered mental status, persistent weakness, ongoing vomiting, hypotension, chest symptoms, severe dehydration, or recurrent syncope needs facility-level care. Saudi public guidance also advises medical evaluation when symptoms do not improve after initial cooling. The clinical endpoint is not 'looks better'; it is 'safe for the next exposure.'",
            'pearl' => 'Disposition should be based on the next heat challenge ahead, not just the momentary calm in front of you.',
        ],
    ],
    'summary' => [
        'core_points' => [
            'Heat illness during Hajj is predictable because route, timing, and crowding drive exposure',
            'Heat exhaustion is the last safe warning window before neurologic failure',
            'Heatstroke means altered mental status plus severe hyperthermia until proven otherwise',
            'Cooling, monitoring, and transfer should start in parallel rather than in sequence',
        ],
        'pearl_points' => [
            'Know the hot zones before the patient arrives',
            'Review diuretics, frailty, and poor intake in every recurrent case',
            'Return to rituals is a medical decision, not a crowd-pressure decision',
            'Safer timing, shade, and wheelchair use are valid preventive interventions',
        ],
        'callout_html' => 'Use the quiz to reinforce the one habit that changes outcomes most: recognizing heatstroke early and acting before transport is complete.',
    ],
    'quiz' => [
        [
            'q' => 'Which finding most strongly points to heatstroke rather than uncomplicated heat exhaustion?',
            'opts' => [
                'A' => 'Extreme thirst after walking',
                'B' => 'Heavy sweating with headache',
                'C' => 'Altered mental status or seizure in a hot exposed pilgrim',
                'D' => 'Mild nausea that improves with rest',
            ],
            'ans' => 'C',
            'exp' => 'Central nervous system dysfunction is the key red flag that upgrades a hot pilgrim from exhaustion to heatstroke and demands emergency-level care.',
        ],
        [
            'q' => 'A pilgrim develops headache, weakness, nausea, and heavy sweating during exposed walking. What is the best first action?',
            'opts' => [
                'A' => 'Tell the pilgrim to finish the ritual quickly and drink later',
                'B' => 'Move to shade, begin active cooling, and reassess promptly',
                'C' => 'Wait 1 hour to see if the symptoms settle on their own',
                'D' => 'Give caffeine to improve alertness',
            ],
            'ans' => 'B',
            'exp' => 'Early heat exhaustion should be interrupted immediately with shade, cooling, and reassessment before the patient progresses to collapse or heatstroke.',
        ],
        [
            'q' => 'Which sites are specifically highlighted by Saudi guidance as areas with high incidence of thermal injuries?',
            'opts' => [
                'A' => 'Tawaf at noon, Upper Arafat at noon, and Mina/Jamarat during long walks',
                'B' => 'Only indoor prayer halls',
                'C' => 'Air-conditioned walkways only',
                'D' => 'Only hotel rooms in Makkah',
            ],
            'ans' => 'A',
            'exp' => 'Saudi MOH heat guidance specifically names Tawaf at noon, Upper Arafat at noon, and Mina/Jamarat as high-risk heat locations.',
        ],
        [
            'q' => 'Which medication class deserves special review because it can worsen dehydration during Hajj heat exposure?',
            'opts' => [
                'A' => 'Topical emollients',
                'B' => 'Diuretics',
                'C' => 'Artificial tears',
                'D' => 'Topical antibiotics',
            ],
            'ans' => 'B',
            'exp' => 'Saudi Hajj health requirements note that medications such as diuretics can exacerbate dehydration and may require adjustment by the treating physician.',
        ],
        [
            'q' => 'After initial cooling, when should a symptomatic pilgrim be escalated to medical facility care?',
            'opts' => [
                'A' => 'Only if the family insists',
                'B' => 'Only after the ritual ends',
                'C' => 'When symptoms fail to improve promptly or red flags such as confusion, vomiting, or hypotension are present',
                'D' => 'Never, as long as the pilgrim can still stand',
            ],
            'ans' => 'C',
            'exp' => 'Persistent symptoms or red flags after early cooling mean the patient is not safely stabilized and needs escalation.',
        ],
        [
            'q' => 'Which monitoring finding after the first cooling steps most strongly argues against return to rituals?',
            'opts' => [
                'A' => 'The pilgrim asks for a family member',
                'B' => 'Persistent vomiting and incomplete functional recovery',
                'C' => 'A desire to leave quickly',
                'D' => 'Improved comfort in the shade',
            ],
            'ans' => 'B',
            'exp' => 'Persistent vomiting and incomplete functional recovery mean the pilgrim is not safely stabilized for renewed exertion or heat exposure.',
        ],
        [
            'q' => 'What is the best operational principle once heatstroke is suspected and transport has been activated?',
            'opts' => [
                'A' => 'Pause all cooling so the receiving team can start fresh',
                'B' => 'Continue active cooling during transfer and handoff',
                'C' => 'Let the pilgrim dress fully before reassessment',
                'D' => 'Wait for the family to decide whether heatstroke is likely',
            ],
            'ans' => 'B',
            'exp' => 'Cooling should continue during transfer and handoff. Transport does not replace active heat management.',
        ],
    ],
    'references' => [
        [
            'title' => 'Saudi Ministry of Health',
            'icon' => 'fas fa-landmark',
            'tone' => 'success',
            'items' => [
                ['text' => 'Saudi Hajj health requirements and recommendations', 'url' => 'https://www.moh.gov.sa/HealthAwareness/Pilgrims-Health/Documents/Hajj-Health-Requirements-English-language.pdf'],
                ['text' => 'Heat injuries during Hajj: symptoms, hot zones, and first aid', 'url' => 'https://www.moh.gov.sa/en/HealthAwareness/Pilgrims_Health/Pages/Thermal-injuries-during-Hajj.aspx'],
                ['text' => 'General Hajj prevention tips on hydration, sun avoidance, and hygiene', 'url' => 'https://www.moh.gov.sa/en/Hajj1432/DataCenter/Articles/Pages/General-Tips-for-Hajj-Pilgrims.aspx'],
            ],
        ],
        [
            'title' => 'Clinical Context',
            'icon' => 'fas fa-book-open-reader',
            'tone' => 'warning',
            'items' => [
                ['text' => 'CDC Yellow Book: Saudi Arabia Hajj and Umrah pilgrimages', 'url' => 'https://www.cdc.gov/yellow-book/hcp/africa-middle-east/saudi-arabia-hajj-and-umrah-pilgrimages.html'],
                'Use local Hajj incident command and transfer protocols together with this teaching module.',
            ],
        ],
    ],
    'inline_style' => <<<'CSS'
.hhx-lab {
    margin-top: 1.25rem;
}

.hhx-chip-grid {
    display: grid;
    gap: 0.75rem;
    grid-template-columns: repeat(auto-fit, minmax(180px, 1fr));
}

.hhx-chip {
    border: 1px solid rgba(37, 99, 235, 0.18);
    background: linear-gradient(135deg, rgba(15, 23, 42, 0.04), rgba(37, 99, 235, 0.08));
    color: var(--text);
    border-radius: 18px;
    padding: 0.95rem 1rem;
    font-weight: 700;
    text-align: left;
    transition: transform 0.18s ease, box-shadow 0.18s ease, border-color 0.18s ease;
}

.hhx-chip:hover,
.hhx-chip:focus-visible {
    transform: translateY(-1px);
    border-color: rgba(234, 179, 8, 0.55);
    box-shadow: 0 12px 24px rgba(15, 23, 42, 0.12);
    outline: none;
}

.hhx-chip.is-active {
    background: linear-gradient(135deg, rgba(234, 179, 8, 0.16), rgba(249, 115, 22, 0.14));
    border-color: rgba(249, 115, 22, 0.55);
}

.hhx-panel {
    margin-top: 1rem;
    border-radius: 22px;
    padding: 1.25rem;
    background: linear-gradient(145deg, rgba(255, 255, 255, 0.94), rgba(255, 247, 237, 0.96));
    border: 1px solid rgba(249, 115, 22, 0.16);
    box-shadow: 0 18px 40px rgba(15, 23, 42, 0.08);
}

.hhx-panel h4 {
    margin: 0.2rem 0 0.6rem;
    font-size: 1.05rem;
    font-weight: 800;
}

.hhx-kicker {
    margin: 0;
    font-size: 0.78rem;
    letter-spacing: 0.08em;
    text-transform: uppercase;
    color: var(--secondary);
    font-weight: 800;
}

.hhx-list {
    margin: 0.85rem 0 0;
    padding-left: 1.15rem;
}

.hhx-list li + li {
    margin-top: 0.35rem;
}

/* Dark mode — interactive lab readability */
:is(html[data-theme="dark"], html.dark-mode, body.dark-mode, .dark-mode) .hhx-lab__intro,
:is(html[data-theme="dark"], html.dark-mode, body.dark-mode, .dark-mode) .hhx-panel,
:is(html[data-theme="dark"], html.dark-mode, body.dark-mode, .dark-mode) .hhx-panel__fact,
:is(html[data-theme="dark"], html.dark-mode, body.dark-mode, .dark-mode) .hhx-chip {
    background: #1e293b !important;
    background-image: none !important;
    border-color: #475569 !important;
    color: #f1f5f9 !important;
    box-shadow: 0 12px 28px -20px rgba(0, 0, 0, 0.55) !important;
}

:is(html[data-theme="dark"], html.dark-mode, body.dark-mode, .dark-mode) .hhx-lab__intro h3,
:is(html[data-theme="dark"], html.dark-mode, body.dark-mode, .dark-mode) .hhx-panel h3,
:is(html[data-theme="dark"], html.dark-mode, body.dark-mode, .dark-mode) .hhx-chip__title {
    color: #f8fafc !important;
}

:is(html[data-theme="dark"], html.dark-mode, body.dark-mode, .dark-mode) .hhx-lab__intro p,
:is(html[data-theme="dark"], html.dark-mode, body.dark-mode, .dark-mode) .hhx-panel p,
:is(html[data-theme="dark"], html.dark-mode, body.dark-mode, .dark-mode) .hhx-chip__meta,
:is(html[data-theme="dark"], html.dark-mode, body.dark-mode, .dark-mode) .hhx-panel__fact p,
:is(html[data-theme="dark"], html.dark-mode, body.dark-mode, .dark-mode) .hhx-panel__fact span {
    color: #cbd5e1 !important;
}

:is(html[data-theme="dark"], html.dark-mode, body.dark-mode, .dark-mode) .hhx-lab__eyebrow,
:is(html[data-theme="dark"], html.dark-mode, body.dark-mode, .dark-mode) .hhx-panel__eyebrow {
    color: #fbbf24 !important;
}

:is(html[data-theme="dark"], html.dark-mode, body.dark-mode, .dark-mode) .hhx-chip.is-active {
    background: #1e3a5f !important;
    background-image: none !important;
    border-color: #60a5fa !important;
    color: #f8fafc !important;
}

:is(html[data-theme="dark"], html.dark-mode, body.dark-mode, .dark-mode) .hhx-chip.is-active .hhx-chip__title,
:is(html[data-theme="dark"], html.dark-mode, body.dark-mode, .dark-mode) .hhx-chip.is-active .hhx-chip__meta {
    color: #f1f5f9 !important;
}

:is(html[data-theme="dark"], html.dark-mode, body.dark-mode, .dark-mode) .hhx-chip:hover,
:is(html[data-theme="dark"], html.dark-mode, body.dark-mode, .dark-mode) .hhx-chip:focus-visible {
    border-color: #93c5fd !important;
    background: #273549 !important;
}

CSS,
    'inline_script' => <<<'JS'
(() => {
    const root = document.querySelector('[data-hhx-spectrum-root]');
    if (!root) {
        return;
    }

    const panel = root.querySelector('[data-hhx-panel]');
    const buttons = Array.from(root.querySelectorAll('[data-key]'));
    const data = {
        cramps: {
            kicker: 'Heat sorter',
            title: 'Heat cramps / syncope',
            body: 'Usually brief, exertional, and responsive to shade, rest, cooling, and oral rehydration when the airway is safe.',
            bullets: [
                'Typical picture: painful spasms or a short faint with quick clearing',
                'Field move: shade, rest, leg support, cooling, oral fluids if the patient can drink',
                'No-return cue: persistent dizziness, repeat syncope, or poor recovery within minutes',
            ],
        },
        exhaustion: {
            kicker: 'Heat sorter',
            title: 'Heat exhaustion',
            body: 'This is the preventable collapse window: the pilgrim is still talking, but the physiology is slipping.',
            bullets: [
                'Typical picture: heavy sweating, weakness, headache, nausea, thirst, postural dizziness',
                'Field move: active cooling now, reassess trend, and stop exertion completely',
                'No-return cue: vomiting, hypotension, incomplete functional recovery, or worsening weakness',
            ],
        },
        heatstroke: {
            kicker: 'Heat sorter',
            title: 'Heatstroke',
            body: 'Neurologic dysfunction plus severe hyperthermia is a parallel cooling-and-transfer emergency.',
            bullets: [
                'Typical picture: confusion, agitation, seizure, coma, collapse, very high temperature',
                'Field move: aggressive cooling, airway-breathing-circulation support, urgent evacuation',
                'No-return cue: any neurologic abnormality already means no return to rituals',
            ],
        },
        noreturn: {
            kicker: 'Disposition branch',
            title: 'Unsafe for return',
            body: 'A momentary improvement is not enough if the next heat exposure is likely to recreate the same failure.',
            bullets: [
                'Red flags: altered mental status, persistent vomiting, hypotension, recurrent syncope, incomplete recovery',
                'Operational move: escalate to facility-level care and brief companions clearly',
                'Safety test: ask whether the pilgrim can tolerate the next crowd bottleneck, not just the next few steps',
            ],
        },
    };

    const render = (key) => {
        const item = data[key];
        if (!item) {
            return;
        }
        buttons.forEach((button) => {
            button.classList.toggle('is-active', button.dataset.key === key);
        });
        panel.innerHTML = `
            <p class="hhx-kicker">${item.kicker}</p>
            <h4>${item.title}</h4>
            <p>${item.body}</p>
            <ul class="hhx-list">
                ${item.bullets.map((bullet) => `<li>${bullet}</li>`).join('')}
            </ul>
        `;
    };

    buttons.forEach((button) => {
        button.addEventListener('click', () => render(button.dataset.key));
    });

    render('heatstroke');
})();
JS,
    'completion_cards' => [
        ['icon' => 'fas fa-temperature-high', 'title' => 'Heat Recognition', 'text' => 'You can now separate heat exhaustion from heatstroke with faster bedside confidence.'],
        ['icon' => 'fas fa-fan', 'title' => 'Field Cooling', 'text' => 'You have a practical first-5-minute cooling sequence for crowd and route settings.'],
        ['icon' => 'fas fa-route', 'title' => 'Route Planning', 'text' => 'You can connect timing and geography to proactive prevention during Hajj.'],
    ],
    'completion_message' => 'You have successfully completed the Hajj Heat-Related Illnesses course.',
];

require_once __DIR__ . '/../../includes/course_shell_renderer.php';
