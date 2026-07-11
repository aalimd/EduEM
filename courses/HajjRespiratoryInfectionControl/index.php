<?php
/** @note PHP 8.4+ runtime target (EduBasic modernization) */
$courseConfig = [
    'title' => 'Hajj Respiratory Infection Control',
    'subtitle' => 'Vaccines, Asthma, Pneumonia, MERS Awareness, and Crowd-Safe Respiratory Care',
    'author' => 'AAliMD',
    'year' => '2026',
    'theme' => 'theme-hajj.css',
    'body_class' => 'course-hajj',
    'estimated_minutes' => 21,
    'hero' => [
        'icon' => 'fas fa-lungs-virus',
        'section_icon' => 'fas fa-shield-virus',
        'headline' => 'Respiratory Safety in the World\'s Largest Pilgrimage',
        'body_html' => 'Respiratory disease remains one of the most common Hajj clinical threats because crowd density, dust, prolonged exposure, and international travel converge in a short time window. This module equips teams to prevent transmission, optimize high-risk patients before rituals, recognize severe respiratory deterioration early, and escalate without delay when pneumonia, asthma, COPD, or special pathogens become concerns.',
        'stats' => [
            ['icon' => 'fas fa-layer-group', 'title' => '13 Learning Slides', 'text' => 'Vaccination, prevention, severity assessment, respiratory triage, and high-risk pathogens'],
            ['icon' => 'fas fa-mask-face', 'title' => 'Prevention First', 'text' => 'Masking, hand hygiene, and crowd-risk reduction built into workflow'],
            ['icon' => 'fas fa-clipboard-question', 'title' => '7 Quiz Questions', 'text' => 'Focused on practical actions, not trivia'],
        ],
        'callout_icon' => 'fas fa-head-side-mask',
        'callout_title' => 'Respiratory Theme',
        'callout_tone' => 'info',
        'callout_body_html' => 'In Hajj medicine, prevention and triage are inseparable. The same crowd that spreads disease can also delay recognition of who is about to fail.',
    ],
    'objectives' => [
        [
            'title' => 'Knowledge Goals',
            'icon' => 'fas fa-microscope',
            'tone' => 'warning',
            'items' => [
                'Understand current Saudi Hajj vaccine and respiratory prevention expectations',
                'Recognize common respiratory syndromes and the red flags for pneumonia or failure',
                'Identify when MERS, tuberculosis, or severe crowd-linked transmission should change management',
            ],
        ],
        [
            'title' => 'Practice Goals',
            'icon' => 'fas fa-hand-holding-heart',
            'tone' => 'success',
            'items' => [
                'Optimize asthma or chronic lung disease patients before high-exertion rituals',
                'Use masking, distancing, and hand hygiene as operational habits, not posters alone',
                'Escalate hypoxia, severe work of breathing, or suspected severe infection rapidly',
            ],
        ],
    ],
    'slides' => [
        [
            'nav_title' => 'Why Respiratory Disease Spreads',
            'title_html' => "<i class='fas fa-users-viewfinder text-cyan-200'></i> Why Respiratory Disease Is So Common",
            'subtitle' => 'Density, travel, and prolonged close contact',
            'heading_html' => "<i class='fas fa-people-group'></i> Hajj creates ideal transmission conditions",
            'content_html' => "CDC\'s current Hajj guidance states that respiratory tract infections are common during Hajj and that pneumonia is among the most common causes of hospital admission. Even outdoors, crowd density can reach <strong>nine pilgrims per square meter</strong>, which increases the probability of transmission of viral and bacterial respiratory disease. Dust, sleep disruption, heat, and exertion make the airway even less forgiving.",
            'extra_html' => "<div class='grid-3 mt-6'><div class='card'><h3 style='font-weight:700; margin-bottom:0.75rem;'>Crowding</h3><p>Close contact amplifies droplet and contact spread.</p></div><div class='card'><h3 style='font-weight:700; margin-bottom:0.75rem;'>Dust and smoke</h3><p>These aggravate asthma and can blur infection versus irritation.</p></div><div class='card'><h3 style='font-weight:700; margin-bottom:0.75rem;'>International mixing</h3><p>Pilgrims arrive from many regions with different pathogen burdens.</p></div></div>",
            'flashcards' => [
            [
                'tone' => 'primary',
                'front_eyebrow' => 'Recall',
                'front_title' => 'Why Respiratory Disease Spreads',
                'front_body' => 'What makes respiratory spread so efficient in mass gatherings?',
                'back_eyebrow' => 'Pearl',
                'back_title' => 'Remember',
                'back_body' => 'If a pilgrim becomes breathless during Hajj, assume both infection and non-infectious triggers are on the table until you sort them out.',
            ],
        ],
        'pearl' => 'If a pilgrim becomes breathless during Hajj, assume both infection and non-infectious triggers are on the table until you sort them out.',
        ],
        [
            'nav_title' => 'Vaccines and Entry Protection',
            'title_html' => "<i class='fas fa-syringe text-green-200'></i> Vaccines and Entry Protection",
            'subtitle' => 'What should be completed before travel',
            'heading_html' => "<i class='fas fa-certificate'></i> Respiratory protection starts before arrival",
            'content_html' => "Saudi Arabia\'s 1447H (2026) Hajj health requirements require meningococcal vaccination for all Hajj travelers and identify COVID-19 documentation requirements for specified groups. The same document advises all travelers to receive the updated seasonal influenza vaccine and to remain current on routine immunizations. CDC similarly recommends influenza vaccination and attention to pneumococcal vaccination in older or comorbid pilgrims. Vaccination does not remove all respiratory risk, but it changes the severity landscape in a mass gathering.",
            'extra_html' => "<div class='card mt-6' style='border-left: 4px solid var(--success);'><h3 style='font-weight:700; margin-bottom:1rem;'><i class='fas fa-list-check'></i> Pre-travel respiratory package</h3><ul class='space-y-2'><li>Meningococcal ACYW documentation as required by Saudi regulations</li><li>Influenza update before travel</li><li>COVID-19 documentation according to current Saudi requirements</li><li>Routine immunizations and indicated pneumococcal vaccines for high-risk groups</li></ul></div>",
            'flashcards' => [
            [
                'tone' => 'info',
                'front_eyebrow' => 'Recall',
                'front_title' => 'Vaccines and Entry Protection',
                'front_body' => 'What is the better prevention question than “was the pilgrim vaccinated?”',
                'back_eyebrow' => 'Pearl',
                'back_title' => 'Remember',
                'back_body' => 'In Hajj prevention, the important question is not only "Was the pilgrim vaccinated?" but also "Was the right pilgrim optimized for the right risk?"',
            ],
        ],
        'pearl' => 'In Hajj prevention, the important question is not only "Was the pilgrim vaccinated?" but also "Was the right pilgrim optimized for the right risk?"',
        ],
        [
            'nav_title' => 'Prevention Bundle',
            'title_html' => "<i class='fas fa-hand-sparkles text-sky-200'></i> The Prevention Bundle",
            'subtitle' => 'Simple measures that still matter',
            'heading_html' => "<i class='fas fa-shield'></i> Masking, hand hygiene, and etiquette reduce spread",
            'content_html' => "Saudi Hajj requirements advise pilgrims to wash hands after coughing or sneezing, use disposable tissues, wear regular face masks during rituals and in crowded places, avoid contact with people who appear ill, and avoid sharing personal belongings. CDC adds cough etiquette, hand sanitizer when soap and water are not available, and physical distancing where feasible. None of these measures is glamorous, but together they form the highest-yield respiratory control package in a dense pilgrimage setting.",
            'extra_html' => "<div class='highlight-box success mt-6'><h4 style='font-weight:700; margin-bottom:0.5rem;'><i class='fas fa-mask-face'></i> The operational bundle</h4><p style='margin:0;'>Masks in crowds, hand hygiene before and after contact, cough etiquette, avoiding visibly ill close contacts when possible, and not sharing personal respiratory items are the bedrock habits to reinforce all season.</p></div>",
            'flashcards' => [
            [
                'tone' => 'warning',
                'front_eyebrow' => 'Recall',
                'front_title' => 'Prevention Bundle',
                'front_body' => 'When does a prevention measure actually count in the field?',
                'back_eyebrow' => 'Pearl',
                'back_title' => 'Remember',
                'back_body' => 'A prevention measure only counts if it is operationally easy enough that people will keep doing it while tired.',
            ],
        ],
        'pearl' => 'A prevention measure only counts if it is operationally easy enough that people will keep doing it while tired.',
        ],
        [
            'nav_title' => 'Asthma and Chronic Lung Disease',
            'title_html' => "<i class='fas fa-lungs text-teal-200'></i> Asthma and Chronic Lung Disease",
            'subtitle' => 'Optimize before the ritual starts',
            'heading_html' => "<i class='fas fa-prescription-bottle-medical'></i> Prepare the airway before dust and crowding do",
            'content_html' => "Saudi guidance for asthmatics advises pre-travel physician review, enough inhalers carried in an appropriate manner, and rest after each ritual. It also notes that crowding, dust, smoke, infection, and motion can trigger attacks. CDC specifically recommends prescribing adequate supplies of portable respiratory medications and notes that inhalers are easier to transport than nebulizers. A pilgrim who depends on a device that is not immediately accessible is already at risk.",
            'extra_html' => "<div class='grid-2 mt-6'><div class='card'><h3 style='font-weight:700; margin-bottom:0.75rem;'>Pre-ritual advice</h3><ul class='space-y-2'><li>Review inhaler technique before travel</li><li>Carry rescue medication on the person, not in distant luggage</li><li>Plan rest breaks after each major ritual effort</li></ul></div><div class='card'><h3 style='font-weight:700; margin-bottom:0.75rem;'>Trigger control</h3><ul class='space-y-2'><li>Avoid dense dust or smoke exposure when possible</li><li>Use the prescribed bronchodilator plan before exertion if indicated</li><li>Escalate early when relief is incomplete</li></ul></div></div>",
            'flashcards' => [
            [
                'tone' => 'success',
                'front_eyebrow' => 'Recall',
                'front_title' => 'Asthma and Chronic Lung Disease',
                'front_body' => 'What beats a perfect inhaler plan left in the tent?',
                'back_eyebrow' => 'Pearl',
                'back_title' => 'Remember',
                'back_body' => 'Portable, accessible inhalers beat perfect plans that are left behind in the tent or hotel.',
            ],
        ],
        'pearl' => 'Portable, accessible inhalers beat perfect plans that are left behind in the tent or hotel.',
        ],
        [
            'nav_title' => 'Common Syndromes',
            'title_html' => "<i class='fas fa-user-doctor text-orange-200'></i> Common Syndromes You Will See",
            'subtitle' => 'Separate mild infection from severe respiratory illness',
            'heading_html' => "<i class='fas fa-stethoscope'></i> Build a practical frontline respiratory differential",
            'content_html' => "The typical Hajj respiratory differential includes viral upper respiratory infection, community-acquired pneumonia, asthma or COPD exacerbation, heat-linked dyspnea, and less common but higher-stakes conditions such as pulmonary embolism or severe bacterial infection. Respiratory infection is common, but that must not make clinicians complacent. The job is to identify the pilgrim who is tiring, hypoxic, septic, or deteriorating behind a crowded waiting area.",
            'extra_html' => <<<'HTML'
<div class='card mt-6' style='border-top: 4px solid var(--warning);'>
  <h3 style='font-weight:700; margin-bottom:1rem;'><i class='fas fa-triangle-exclamation'></i> Red flags for higher-level care</h3>
  <ul class='space-y-2'>
    <li>Low oxygen saturation or cyanosis</li>
    <li>Marked work of breathing or inability to speak in full sentences</li>
    <li>Confusion, exhaustion, or impending airway failure</li>
    <li>Chest pain, hemoptysis, or severe dehydration</li>
    <li>Failure to improve after initial bronchodilator or supportive care</li>
  </ul>
</div>
<div class='hrx-lab mt-6' data-hrx-syndrome-root>
  <div class='hrx-chip-grid'>
    <button type='button' class='hrx-chip' data-key='uri'>Upper respiratory infection</button>
    <button type='button' class='hrx-chip' data-key='pneumonia'>Pneumonia</button>
    <button type='button' class='hrx-chip' data-key='bronchospasm'>Asthma / COPD flare</button>
    <button type='button' class='hrx-chip' data-key='danger'>Respiratory danger branch</button>
  </div>
  <div class='hrx-panel' data-hrx-panel>
    <p class='hrx-kicker'>Respiratory sorter</p>
    <h4>Pick the syndrome branch</h4>
    <p>Use this lab to match the bedside picture to the first operational move and the no-return threshold before the pilgrim goes back into crowd exposure.</p>
  </div>
</div>
HTML,
            'flashcards' => [
            [
                'tone' => 'primary',
                'front_eyebrow' => 'Recall',
                'front_title' => 'Common Syndromes',
                'front_body' => 'How does the sick respiratory pilgrim often look before they look dramatic?',
                'back_eyebrow' => 'Pearl',
                'back_title' => 'Remember',
                'back_body' => 'The sick respiratory pilgrim often looks tired before they look dramatic.',
            ],
        ],
        'pearl' => 'The sick respiratory pilgrim often looks tired before they look dramatic.',
        ],
        [
            'nav_title' => 'Pneumonia Severity',
            'title_html' => "<i class='fas fa-lungs text-red-200'></i> Pneumonia Severity and the No-Return Decision",
            'subtitle' => 'The key issue is not only infection but whether the pilgrim can tolerate the next exposure',
            'heading_html' => "<i class='fas fa-bed-pulse'></i> Hypoxia, frailty, and systemic illness turn a common syndrome into a dangerous one",
            'content_html' => "Pneumonia is common enough during Hajj that it can be normalized, but it remains one of the most important admission diagnoses. A pilgrim with fever, cough, focal findings, and new oxygen need should not be treated like a routine upper respiratory case. Hypoxia, confusion, dehydration, frailty, severe comorbidity, or inability to manage safely in crowded lodging should push the case toward higher-level care and away from immediate return to rituals.",
            'extra_html' => "<div class='grid-2 mt-6'><div class='card'><h3 style='font-weight:700; margin-bottom:0.75rem;'>Danger clues</h3><ul class='space-y-2'><li>Low oxygen saturation or rising oxygen need</li><li>Confusion, exhaustion, or inability to walk safely</li><li>Systemic illness with poor intake or dehydration</li><li>Frailty or major chronic disease on top of infection</li></ul></div><div class='card'><h3 style='font-weight:700; margin-bottom:0.75rem;'>Safer outpatient pattern</h3><ul class='space-y-2'><li>Mild illness with stable oxygenation</li><li>Reliable medications, fluids, and follow-up</li><li>Supportive lodging environment</li><li>Clear return precautions</li></ul></div></div>",
            'flashcards' => [
            [
                'tone' => 'info',
                'front_eyebrow' => 'Recall',
                'front_title' => 'Pneumonia Severity',
                'front_body' => 'What factors decide pneumonia disposition as much as auscultation during Hajj?',
                'back_eyebrow' => 'Pearl',
                'back_title' => 'Remember',
                'back_body' => 'During Hajj, pneumonia disposition is often decided by oxygenation and living conditions as much as by auscultation.',
            ],
        ],
        'pearl' => 'During Hajj, pneumonia disposition is often decided by oxygenation and living conditions as much as by auscultation.',
        ],
        [
            'nav_title' => 'Pneumonia, MERS, and Special Pathogens',
            'title_html' => "<i class='fas fa-lungs-virus text-red-200'></i> Pneumonia, MERS, and Special Pathogens",
            'subtitle' => 'Know when the story becomes more specific',
            'heading_html' => "<i class='fas fa-magnifying-glass-chart'></i> Use exposure clues and severity clues together",
            'content_html' => "CDC notes that pneumonia remains a common reason for Hajj admission and reminds clinicians about MERS risk in relation to camel exposure and raw or undercooked camel products. CDC also flags the importance of tuberculosis awareness because pilgrims arrive from areas with high TB burden. Saudi Hajj requirements echo the need to avoid camels in farms, markets, or barns. Persistent cough, fever, hypoxia, focal findings, high-risk exposures, or severe systemic illness should move the workup beyond a simple 'Hajj cold.'",
            'extra_html' => "<div class='grid-2 mt-6'><div class='card'><h3 style='font-weight:700; margin-bottom:0.75rem;'>Think MERS risk when</h3><p>There is camel exposure, raw camel product exposure, or severe lower respiratory disease with relevant epidemiology.</p></div><div class='card'><h3 style='font-weight:700; margin-bottom:0.75rem;'>Think TB follow-up when</h3><p>There is persistent cough, constitutional symptoms, or concern about exposure in a pilgrim from a high-burden setting.</p></div></div>",
            'flashcards' => [
            [
                'tone' => 'warning',
                'front_eyebrow' => 'Recall',
                'front_title' => 'Pneumonia, MERS, and Special Pathogens',
                'front_body' => 'When should mass-gathering respiratory illness raise special-pathogen concern?',
                'back_eyebrow' => 'Pearl',
                'back_title' => 'Remember',
                'back_body' => 'Mass gathering medicine is not only about common pathogens. It is about knowing when the pattern is too severe or too specific to ignore.',
            ],
        ],
        'pearl' => 'Mass gathering medicine is not only about common pathogens. It is about knowing when the pattern is too severe or too specific to ignore.',
        ],
        [
            'nav_title' => 'Field Oxygen and Inhalers',
            'title_html' => "<i class='fas fa-mask-ventilator text-cyan-100'></i> Field Oxygen, Inhalers, and Early Respiratory Support",
            'subtitle' => 'Support physiology first while you refine the diagnosis',
            'heading_html' => "<i class='fas fa-wind'></i> The immediate question is whether the pilgrim is tiring, hypoxic, or bronchospastic right now",
            'content_html' => "In the field, respiratory care begins with oxygenation, work of breathing, and access to the patient's own rescue plan. A bronchospastic pilgrim may need prompt bronchodilator therapy, while a hypoxic pilgrim with likely pneumonia or another severe process needs oxygen and escalation according to the local pathway. The Hajj-specific error is delay because inhalers are buried in luggage, the patient is left standing in the crowd, or the team waits too long for a perfect diagnosis before supporting breathing.",
            'extra_html' => "<div class='card mt-6' style='border-left: 4px solid var(--info);'><h3 style='font-weight:700; margin-bottom:1rem;'><i class='fas fa-forward-step'></i> High-yield field moves</h3><ol class='space-y-2' style='padding-left:1.25rem;'><li>Move the pilgrim out of dense flow and encourage masking when tolerated.</li><li>Check oxygen saturation and work of breathing early.</li><li>Use accessible rescue inhalers or bronchodilator pathways when the pattern fits.</li><li>Escalate quickly for hypoxia, exhaustion, or poor response to initial support.</li></ol></div>",
            'flashcards' => [
                [
                    'tone' => 'info',
                    'front_eyebrow' => 'Respiratory support',
                    'front_title' => 'What is the first respiratory mistake to avoid during Hajj?',
                    'front_body' => 'Think operationally, not academically.',
                    'back_eyebrow' => 'Answer',
                    'back_title' => 'Delaying support while the patient stays in the crowd',
                    'back_body' => 'Move the patient, assess breathing, support oxygenation, and use the rescue plan early instead of waiting for a perfect label.',
                ],
            ],
            'pearl' => 'A pilgrim does not need a final diagnosis before they need help breathing.',
        ],
        [
            'nav_title' => 'Triage and Cohorting',
            'title_html' => "<i class='fas fa-house-chimney-medical text-blue-200'></i> Triage, Cohorting, and Room Safety",
            'subtitle' => 'Protect the patient and the surrounding group',
            'heading_html' => "<i class='fas fa-bed'></i> Respiratory management includes where the patient goes next",
            'content_html' => "Because pilgrims live and travel closely together, disposition affects transmission as much as it affects the individual patient. Symptomatic pilgrims should be masked when tolerated, separated from the densest contact environment when possible, and advised not to share personal items. A clinically improving patient who returns to a crowded enclosed room with no instructions may spread disease or deteriorate again overnight.",
            'extra_html' => "<div class='highlight-box info mt-6'><h4 style='font-weight:700; margin-bottom:0.5rem;'><i class='fas fa-people-arrows'></i> Practical room-level advice</h4><p style='margin:0;'>Improve ventilation where possible, limit close contact with visibly ill pilgrims, keep personal inhalers and tissues with the patient, and ensure companions know what signs mean it is time to seek care again.</p></div>",
            'pearl' => 'A discharge instruction that ignores the sleeping arrangement is not a complete respiratory plan during Hajj.',
        ],
        [
            'nav_title' => 'Exposure Interview',
            'title_html' => "<i class='fas fa-clipboard-question text-amber-100'></i> The Exposure Interview That Changes Management",
            'subtitle' => 'A few questions can separate a routine crowd infection from a more dangerous story',
            'heading_html' => "<i class='fas fa-magnifying-glass'></i> Ask the specific questions that move isolation, escalation, and counseling",
            'content_html' => "A useful Hajj respiratory interview asks about camel exposure, raw camel products, sick close contacts, known TB exposure, recent travel clusters, existing lung disease, inhaler access, and whether the patient shares a tightly crowded room with vulnerable companions. These details do not replace examination, but they sharpen the branch: more concern for special pathogens, more need for mask discipline, or stronger reasons to separate a deteriorating pilgrim from the group quickly.",
            'extra_html' => "<div class='grid-2 mt-6'><div class='card'><h3 style='font-weight:700; margin-bottom:0.75rem;'>Ask about</h3><ul class='space-y-2'><li>Camel or raw camel product exposure</li><li>Persistent cough or TB risk factors</li><li>Known asthma or COPD with limited medication access</li><li>Crowded sleeping space with high-risk roommates</li></ul></div><div class='card'><h3 style='font-weight:700; margin-bottom:0.75rem;'>Why it matters</h3><ul class='space-y-2'><li>Changes concern for MERS or TB follow-up</li><li>Improves prevention and cohorting advice</li><li>Reveals who may deteriorate overnight</li><li>Guides safer return-to-lodging decisions</li></ul></div></div>",
            'pearl' => 'The right exposure question can change both the diagnosis and the room plan.',
        ],
        [
            'nav_title' => 'Initial Response',
            'title_html' => "<i class='fas fa-kit-medical text-emerald-200'></i> Initial Response and Escalation",
            'subtitle' => 'What to do before definitive diagnosis is complete',
            'heading_html' => "<i class='fas fa-bolt'></i> Stabilize first, then refine the label",
            'content_html' => "The first response to a sick respiratory pilgrim is physiologic, not academic: assess airway and breathing, check oxygenation, move the patient out of the crowd, apply oxygen if indicated, give bronchodilator therapy when the pattern fits, and activate higher care when hypoxia, exhaustion, or severe infection is suspected. The label can evolve, but the danger signs must be treated immediately.",
            'extra_html' => "<div class='card mt-6' style='border-left: 4px solid var(--primary);'><h3 style='font-weight:700; margin-bottom:1rem;'><i class='fas fa-forward-step'></i> First-response sequence</h3><ol class='space-y-2' style='padding-left:1.25rem;'><li>Mask and relocate out of dense flow when feasible.</li><li>Assess oxygen saturation, respiratory rate, and work of breathing.</li><li>Support oxygenation and ventilation according to the local protocol.</li><li>Treat the likely reversible cause while preparing transfer for severe cases.</li><li>Reassess frequently because fatigue can worsen fast.</li></ol></div>",
            'pearl' => 'Breathing work is often a more urgent clue than the exact diagnosis name in the first few minutes.',
        ],
        [
            'nav_title' => 'Lodging and Companions',
            'title_html' => "<i class='fas fa-bed text-indigo-100'></i> Lodging, Companions, and the Next 12 Hours",
            'subtitle' => 'Respiratory disposition during Hajj is a room-level decision as much as a bedside decision',
            'heading_html' => "<i class='fas fa-house-user'></i> Ask whether the pilgrim can safely return to that sleeping and crowd environment tonight",
            'content_html' => "A pilgrim with respiratory illness may worsen overnight because the lodging environment is crowded, poorly ventilated, or far from quick medical access. Companion capability matters too: do they know the inhaler plan, the fever or hypoxia red flags, and when to seek help immediately? Discharge can be appropriate, but only when the medication plan, mask use, hydration, sleep environment, and re-presentation thresholds are clear enough to work in real life.",
            'extra_html' => "<div class='highlight-box success mt-6'><h4 style='font-weight:700; margin-bottom:0.5rem;'><i class='fas fa-key'></i> Safe return checklist</h4><p style='margin:0;'>Mask available, medications in hand, breathing improved, oxygenation stable, companions briefed, and a clear plan for where to go if the pilgrim worsens overnight.</p></div>",
            'pearl' => 'If the overnight plan is weak, the discharge plan is weak.',
        ],
        [
            'nav_title' => 'Safe Disposition',
            'title_html' => "<i class='fas fa-door-open text-indigo-200'></i> Safe Disposition",
            'subtitle' => 'When can the pilgrim continue and when should they stop',
            'heading_html' => "<i class='fas fa-arrow-up-right-dots'></i> Disposition depends on the next exposure, not the current chair",
            'content_html' => "Pilgrims with persistent hypoxia, severe work of breathing, suspected pneumonia with systemic illness, poor response to bronchodilators, concern for MERS or other special pathogens, or inability to manage safely in their lodging should be escalated. Those with milder illness still need a plan for mask use, hydration, medications, follow-up, and re-presentation thresholds. The safest question is: will this pilgrim tolerate the <strong>next crowd, next night, and next ritual effort</strong> without hidden deterioration?",
            'pearl' => 'A pilgrim who looks improved but cannot safely manage the next 12 hours still has an unfinished respiratory problem.',
        ],
    ],
    'summary' => [
        'core_points' => [
            'Respiratory infections are common during Hajj and pneumonia remains an important admission diagnosis',
            'Saudi and CDC guidance both support masking, hand hygiene, cough etiquette, and vaccine optimization',
            'Asthma and chronic lung disease require accessible rescue medication and exertion planning',
            'Hypoxia, severe work of breathing, and special exposure histories demand escalation',
        ],
        'pearl_points' => [
            'Treat prevention as part of clinical care, not a separate education task',
            'Portable inhalers and mask availability matter operationally',
            'MERS and TB become more important when the story is severe or exposure-specific',
            'Disposition must account for crowding and sleeping conditions, not just symptom improvement',
        ],
        'callout_html' => 'The quiz reinforces the practical choices that most reduce harm: vaccines before travel, mask-and-hand hygiene during rituals, and rapid escalation of the tiring patient.',
    ],
    'quiz' => [
        [
            'q' => 'Which respiratory prevention measure is explicitly advised by Saudi Hajj guidance for crowded ritual settings?',
            'opts' => [
                'A' => 'Avoid all oral fluids',
                'B' => 'Wear regular face masks in crowded places and during rituals',
                'C' => 'Share inhalers to save supplies',
                'D' => 'Stop all walking once cough begins',
            ],
            'ans' => 'B',
            'exp' => 'Saudi Hajj respiratory guidance advises regular face mask use during rituals and in crowded places as part of the prevention bundle.',
        ],
        [
            'q' => 'Which vaccine is recommended for all travelers intending to perform Hajj in the current Saudi health requirements, even though it is not the universal entry certificate like meningococcal vaccination?',
            'opts' => [
                'A' => 'Seasonal influenza vaccine',
                'B' => 'Rabies vaccine',
                'C' => 'Japanese encephalitis vaccine',
                'D' => 'Cholera vaccine for every pilgrim',
            ],
            'ans' => 'A',
            'exp' => 'Saudi 1447H guidance advises all travelers intending to perform Hajj to receive the updated seasonal influenza vaccine.',
        ],
        [
            'q' => 'What is the best preparation advice for an asthmatic pilgrim according to Saudi and CDC guidance?',
            'opts' => [
                'A' => 'Rely on a nebulizer left in the hotel room',
                'B' => 'Carry adequate inhalers on the person and review the plan before travel',
                'C' => 'Avoid all prescribed bronchodilators during Hajj',
                'D' => 'Wait for a severe attack before using rescue medication',
            ],
            'ans' => 'B',
            'exp' => 'Both Saudi and CDC guidance emphasize pre-travel review and adequate portable inhaler supplies for respiratory patients during Hajj.',
        ],
        [
            'q' => 'Which exposure should increase concern for MERS in a pilgrim with lower respiratory illness?',
            'opts' => [
                'A' => 'Camel exposure or raw camel product exposure',
                'B' => 'Walking in an air-conditioned corridor',
                'C' => 'Using bottled water',
                'D' => 'Sleeping after sunset',
            ],
            'ans' => 'A',
            'exp' => 'CDC identifies close contact with camels and raw or undercooked camel products as risk factors for MERS-CoV infection.',
        ],
        [
            'q' => 'Which finding most strongly argues for escalation rather than routine return to rituals?',
            'opts' => [
                'A' => 'Brief throat irritation with normal breathing',
                'B' => 'Low oxygen saturation and increasing work of breathing',
                'C' => 'Mild cough with good energy',
                'D' => 'A single sneeze after dust exposure',
            ],
            'ans' => 'B',
            'exp' => 'Hypoxia and increasing work of breathing signal possible respiratory failure or severe disease and need urgent escalation.',
        ],
        [
            'q' => 'Which pilgrim with respiratory symptoms should not simply continue the next ritual segment?',
            'opts' => [
                'A' => 'A pilgrim with improving mild cough and stable oxygenation',
                'B' => 'A pilgrim who cannot speak full sentences and has rising work of breathing',
                'C' => 'A pilgrim asking for extra tissues',
                'D' => 'A pilgrim with mild throat irritation after dust',
            ],
            'ans' => 'B',
            'exp' => 'Inability to speak full sentences and rising work of breathing are red flags for severe respiratory distress and require escalation.',
        ],
        [
            'q' => 'Which discharge instruction best fits a pilgrim returning to lodging after a mild respiratory illness?',
            'opts' => [
                'A' => 'No need to discuss the sleeping environment or companions',
                'B' => 'Share inhalers with roommates if anyone worsens',
                'C' => 'Return only with mask use, medications in hand, stable breathing, and clear companion instructions for worsening symptoms',
                'D' => 'Avoid all fluids until the cough settles',
            ],
            'ans' => 'C',
            'exp' => 'Respiratory disposition during Hajj must include mask use, medication access, stable breathing, and a clear overnight escalation plan.',
        ],
    ],
    'references' => [
        [
            'title' => 'Saudi Ministry of Health',
            'icon' => 'fas fa-landmark',
            'tone' => 'success',
            'items' => [
                ['text' => 'Hajj 1447H (2026) health requirements: respiratory and vaccine sections', 'url' => 'https://www.moh.gov.sa/HealthAwareness/Pilgrims-Health/Documents/Hajj-Health-Requirements-English-language.pdf'],
                ['text' => 'Health tips for asthmatics and chronic disease patients during Hajj or Umrah', 'url' => 'https://www.moh.gov.sa/en/healthawareness/pilgrims-health/pages/health-tips-for-some-patients-during-hajj.aspx'],
            ],
        ],
        [
            'title' => 'Clinical Context',
            'icon' => 'fas fa-book-open-reader',
            'tone' => 'info',
            'items' => [
                ['text' => 'CDC Yellow Book: Saudi Arabia Hajj and Umrah pilgrimages', 'url' => 'https://www.cdc.gov/yellow-book/hcp/africa-middle-east/saudi-arabia-hajj-and-umrah-pilgrimages.html'],
                'Apply these principles alongside your local asthma, pneumonia, and oxygenation protocols.',
            ],
        ],
    ],
    'inline_style' => <<<'CSS'
.hrx-lab {
    margin-top: 1.25rem;
}

.hrx-chip-grid {
    display: grid;
    gap: 0.75rem;
    grid-template-columns: repeat(auto-fit, minmax(185px, 1fr));
}

.hrx-chip {
    border: 1px solid rgba(14, 165, 233, 0.2);
    background: linear-gradient(135deg, rgba(240, 249, 255, 0.96), rgba(236, 253, 245, 0.96));
    color: var(--text);
    border-radius: 18px;
    padding: 0.95rem 1rem;
    font-weight: 700;
    text-align: left;
    transition: transform 0.18s ease, box-shadow 0.18s ease, border-color 0.18s ease;
}

.hrx-chip:hover,
.hrx-chip:focus-visible {
    transform: translateY(-1px);
    border-color: rgba(5, 150, 105, 0.42);
    box-shadow: 0 12px 24px rgba(15, 23, 42, 0.12);
    outline: none;
}

.hrx-chip.is-active {
    background: linear-gradient(135deg, rgba(5, 150, 105, 0.14), rgba(14, 165, 233, 0.12));
    border-color: rgba(5, 150, 105, 0.42);
}

.hrx-panel {
    margin-top: 1rem;
    border-radius: 22px;
    padding: 1.25rem;
    background: linear-gradient(145deg, rgba(255, 255, 255, 0.96), rgba(240, 253, 250, 0.98));
    border: 1px solid rgba(5, 150, 105, 0.16);
    box-shadow: 0 18px 40px rgba(15, 23, 42, 0.08);
}

.hrx-panel h4 {
    margin: 0.2rem 0 0.6rem;
    font-size: 1.05rem;
    font-weight: 800;
}

.hrx-kicker {
    margin: 0;
    font-size: 0.78rem;
    letter-spacing: 0.08em;
    text-transform: uppercase;
    color: var(--secondary);
    font-weight: 800;
}

.hrx-list {
    margin: 0.85rem 0 0;
    padding-left: 1.15rem;
}

.hrx-list li + li {
    margin-top: 0.35rem;
}

/* Dark mode — interactive lab readability */
:is(html[data-theme="dark"], html.dark-mode, body.dark-mode, .dark-mode) .hrx-lab__intro,
:is(html[data-theme="dark"], html.dark-mode, body.dark-mode, .dark-mode) .hrx-panel,
:is(html[data-theme="dark"], html.dark-mode, body.dark-mode, .dark-mode) .hrx-panel__fact,
:is(html[data-theme="dark"], html.dark-mode, body.dark-mode, .dark-mode) .hrx-chip {
    background: #1e293b !important;
    background-image: none !important;
    border-color: #475569 !important;
    color: #f1f5f9 !important;
    box-shadow: 0 12px 28px -20px rgba(0, 0, 0, 0.55) !important;
}

:is(html[data-theme="dark"], html.dark-mode, body.dark-mode, .dark-mode) .hrx-lab__intro h3,
:is(html[data-theme="dark"], html.dark-mode, body.dark-mode, .dark-mode) .hrx-panel h3,
:is(html[data-theme="dark"], html.dark-mode, body.dark-mode, .dark-mode) .hrx-chip__title {
    color: #f8fafc !important;
}

:is(html[data-theme="dark"], html.dark-mode, body.dark-mode, .dark-mode) .hrx-lab__intro p,
:is(html[data-theme="dark"], html.dark-mode, body.dark-mode, .dark-mode) .hrx-panel p,
:is(html[data-theme="dark"], html.dark-mode, body.dark-mode, .dark-mode) .hrx-chip__meta,
:is(html[data-theme="dark"], html.dark-mode, body.dark-mode, .dark-mode) .hrx-panel__fact p,
:is(html[data-theme="dark"], html.dark-mode, body.dark-mode, .dark-mode) .hrx-panel__fact span {
    color: #cbd5e1 !important;
}

:is(html[data-theme="dark"], html.dark-mode, body.dark-mode, .dark-mode) .hrx-lab__eyebrow,
:is(html[data-theme="dark"], html.dark-mode, body.dark-mode, .dark-mode) .hrx-panel__eyebrow {
    color: #fbbf24 !important;
}

:is(html[data-theme="dark"], html.dark-mode, body.dark-mode, .dark-mode) .hrx-chip.is-active {
    background: #1e3a5f !important;
    background-image: none !important;
    border-color: #60a5fa !important;
    color: #f8fafc !important;
}

:is(html[data-theme="dark"], html.dark-mode, body.dark-mode, .dark-mode) .hrx-chip.is-active .hrx-chip__title,
:is(html[data-theme="dark"], html.dark-mode, body.dark-mode, .dark-mode) .hrx-chip.is-active .hrx-chip__meta {
    color: #f1f5f9 !important;
}

:is(html[data-theme="dark"], html.dark-mode, body.dark-mode, .dark-mode) .hrx-chip:hover,
:is(html[data-theme="dark"], html.dark-mode, body.dark-mode, .dark-mode) .hrx-chip:focus-visible {
    border-color: #93c5fd !important;
    background: #273549 !important;
}

CSS,
    'inline_script' => <<<'JS'
(() => {
    const root = document.querySelector('[data-hrx-syndrome-root]');
    if (!root) {
        return;
    }

    const panel = root.querySelector('[data-hrx-panel]');
    const buttons = Array.from(root.querySelectorAll('[data-key]'));
    const data = {
        uri: {
            kicker: 'Respiratory sorter',
            title: 'Upper respiratory infection branch',
            body: 'This is the mildest branch, but it still needs masking, fluids, and a safe room plan.',
            bullets: [
                'First clue: cough, sore throat, congestion, stable oxygenation, no major work of breathing',
                'Field move: mask, hydration, symptom relief, reinforce prevention bundle',
                'No-return cue: not stable if the story is actually tiring, hypoxic, or rapidly worsening',
            ],
        },
        pneumonia: {
            kicker: 'Respiratory sorter',
            title: 'Pneumonia branch',
            body: 'The decision is driven by oxygenation, frailty, and whether the pilgrim can safely tolerate the next exposure.',
            bullets: [
                'First clue: fever, cough, focal findings, new oxygen need, systemic illness',
                'Field move: assess oxygenation, move out of crowd flow, escalate for severe or frail patients',
                'No-return cue: hypoxia, confusion, dehydration, poor lodging safety, or major comorbidity',
            ],
        },
        bronchospasm: {
            kicker: 'Respiratory sorter',
            title: 'Asthma / COPD flare branch',
            body: 'This branch depends on breathing work and access to rescue therapy more than on a perfect label.',
            bullets: [
                'First clue: wheeze, tight chest, dust trigger, known inhaler use, incomplete relief',
                'Field move: inhaler / bronchodilator pathway, oxygen if indicated, close reassessment',
                'No-return cue: rising work of breathing, poor response, inability to speak full sentences, or hypoxia',
            ],
        },
        danger: {
            kicker: 'Respiratory sorter',
            title: 'Respiratory danger branch',
            body: 'This is the branch where the exact diagnosis can wait, but airway and oxygenation support cannot.',
            bullets: [
                'First clue: cyanosis, confusion, exhaustion, chest pain, hemoptysis, impending failure',
                'Field move: remove from dense flow, support breathing, escalate immediately',
                'No-return cue: if the pilgrim is tiring or hypoxic now, there is no safe return to rituals',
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
            <p class="hrx-kicker">${item.kicker}</p>
            <h4>${item.title}</h4>
            <p>${item.body}</p>
            <ul class="hrx-list">
                ${item.bullets.map((bullet) => `<li>${bullet}</li>`).join('')}
            </ul>
        `;
    };

    buttons.forEach((button) => {
        button.addEventListener('click', () => render(button.dataset.key));
    });

    render('danger');
})();
JS,
    'completion_cards' => [
        ['icon' => 'fas fa-mask-face', 'title' => 'Prevention Control', 'text' => 'You can now translate mask, hand hygiene, and vaccine guidance into field workflow.'],
        ['icon' => 'fas fa-lungs', 'title' => 'Airway Preparedness', 'text' => 'You have a safer approach to asthma and chronic lung disease during Hajj exertion.'],
        ['icon' => 'fas fa-user-doctor', 'title' => 'Respiratory Triage', 'text' => 'You can separate minor illness from the pilgrim who needs rapid escalation.'],
    ],
    'completion_message' => 'You have successfully completed the Hajj Respiratory Infection Control course.',
];

require_once __DIR__ . '/../../includes/course_shell_renderer.php';
