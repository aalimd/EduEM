<?php
/** @note PHP 8.4+ runtime target (EduBasic modernization) */
$courseConfig = [
    'title' => 'Hajj Crowd Trauma and First Response',
    'subtitle' => 'Falls, Sprains, Nosebleeds, Hypoglycemia, Crush Risk, and Immediate Escalation',
    'author' => 'AAliMD',
    'year' => '2026',
    'theme' => 'theme-hajj.css',
    'body_class' => 'course-hajj',
    'estimated_minutes' => 20,
    'hero' => [
        'icon' => 'fas fa-people-carry-box',
        'section_icon' => 'fas fa-kit-medical',
        'headline' => 'First Response for Common Hajj Injuries',
        'body_html' => 'This module focuses on the injury and first-aid problems that occur when millions of pilgrims move through the holy sites: falls, ankle sprains, bruises, nosebleeds, hypoglycemia, blisters, and the far more dangerous crowd-collapse and crush scenarios. It is built to help teams act fast on scene, know what can be handled with first aid, and recognize when immediate transport is the only safe option.',
        'stats' => [
            ['icon' => 'fas fa-person-falling', 'title' => '13 Learning Slides', 'text' => 'Practical first response for the injuries actually seen during Hajj, plus head injury and crowd-scene command'],
            ['icon' => 'fas fa-phone-volume', 'title' => 'Escalation Ready', 'text' => 'Includes scene red flags and when to call for urgent help'],
            ['icon' => 'fas fa-clipboard-question', 'title' => '7 Quiz Questions', 'text' => 'Focused on action sequences, danger signs, and escalation triggers'],
        ],
        'callout_icon' => 'fas fa-triangle-exclamation',
        'callout_title' => 'First-Response Theme',
        'callout_tone' => 'warning',
        'callout_body_html' => 'During Hajj, the right first aid is useful, but the right escalation is lifesaving. Know the difference early.',
    ],
    'objectives' => [
        [
            'title' => 'Knowledge Goals',
            'icon' => 'fas fa-book-medical',
            'tone' => 'warning',
            'items' => [
                'Recognize the common injury patterns highlighted by current Saudi Hajj guidance',
                'Understand the red flags that separate simple first aid from urgent transport',
                'Identify how crowding changes trauma risk and rescue difficulty',
            ],
        ],
        [
            'title' => 'Practice Goals',
            'icon' => 'fas fa-hand-holding-medical',
            'tone' => 'success',
            'items' => [
                'Apply cold compresses, elevation, bleeding control, and glucose rescue appropriately',
                'Protect the scene while moving the injured pilgrim out of crowd flow',
                'Escalate early for crush, head injury, persistent bleeding, or altered consciousness',
            ],
        ],
    ],
    'slides' => [
        [
            'nav_title' => 'Why Injuries Matter',
            'title_html' => "<i class='fas fa-road-barrier text-amber-200'></i> Why Injuries Still Matter in Hajj",
            'subtitle' => 'Mass gathering medicine is also trauma medicine',
            'heading_html' => "<i class='fas fa-users-between-lines'></i> Movement creates predictable injury patterns",
            'content_html' => "Saudi MOH\'s current Hajj injury guidance highlights falls, ankle sprains, hypoglycemia, nosebleeds, and bruises as common emergencies during pilgrim movement. CDC also reminds clinicians that trauma remains a major cause of injury and death during Hajj, especially when dense crowding creates crush hazards and slows rescue. That means a good Hajj health system must be ready for both simple first aid and rapid extraction from dangerous scenes.",
            'extra_html' => "<div class='grid-3 mt-6'><div class='card'><h3 style='font-weight:700; margin-bottom:0.75rem;'>Minor but common</h3><p>Bruises, blisters, nosebleeds, sprains, and simple falls.</p></div><div class='card'><h3 style='font-weight:700; margin-bottom:0.75rem;'>Hidden risk</h3><p>Head injury, dehydration, hypoglycemia, and delayed deterioration after collapse.</p></div><div class='card'><h3 style='font-weight:700; margin-bottom:0.75rem;'>High-stakes event</h3><p>Crowd compression or crush with limited rescue access.</p></div></div>",
            'flashcards' => [
            [
                'tone' => 'primary',
                'front_eyebrow' => 'Recall',
                'front_title' => 'Why Injuries Matter',
                'front_body' => 'Why do crowd-trauma injuries demand a system response?',
                'back_eyebrow' => 'Pearl',
                'back_title' => 'Remember',
                'back_body' => 'The first scene question is not only "What happened?" but also "Is this crowd still a threat to the patient and responders?"',
            ],
        ],
        'pearl' => 'The first scene question is not only "What happened?" but also "Is this crowd still a threat to the patient and responders?"',
        ],
        [
            'nav_title' => 'Falls and Footwear',
            'title_html' => "<i class='fas fa-shoe-prints text-sky-200'></i> Falls, Footwear, and Scene Prevention",
            'subtitle' => 'Prevent the injury before you treat it',
            'heading_html' => "<i class='fas fa-person-walking'></i> Many Hajj injuries start with avoidable mechanics",
            'content_html' => "Saudi MOH\'s 2025 common injury guidance advises pilgrims to wear proper footwear and avoid slippery surfaces and steep climbs to reduce fall-related injury. This sounds basic, but it is operationally powerful because tired, dehydrated pilgrims moving in a crowd are more likely to misstep. Prevention is especially important for older adults, people with neuropathy, and anyone already unstable from heat or chronic disease.",
            'extra_html' => "<div class='highlight-box info mt-6'><h4 style='font-weight:700; margin-bottom:0.5rem;'><i class='fas fa-shield-heart'></i> Practical prevention message</h4><p style='margin:0;'>Footwear, pacing, hydration, and not forcing movement on slippery or steep paths are part of Hajj injury prevention, not comfort extras.</p></div>",
            'flashcards' => [
            [
                'tone' => 'info',
                'front_eyebrow' => 'Recall',
                'front_title' => 'Falls and Footwear',
                'front_body' => 'Which physiologic states turn a pilgrim into a fall waiting to happen?',
                'back_eyebrow' => 'Pearl',
                'back_title' => 'Remember',
                'back_body' => 'A pilgrim who is already dizzy, hypoglycemic, or overheated is a fall case waiting to happen.',
            ],
        ],
        'pearl' => 'A pilgrim who is already dizzy, hypoglycemic, or overheated is a fall case waiting to happen.',
        ],
        [
            'nav_title' => 'Sprains and Bruises',
            'title_html' => "<i class='fas fa-bandage text-green-200'></i> Sprains and Bruises",
            'subtitle' => 'Useful first aid without over-treating',
            'heading_html' => "<i class='fas fa-suitcase-medical'></i> Know what first aid actually helps",
            'content_html' => "Saudi MOH guidance recommends <strong>cold compresses, elevation of the foot, and avoidance of pressure on the injured area</strong> for ankle sprains or bruises. These are appropriate first steps when the injury is isolated and the patient can still be assessed safely. But deformity, inability to bear weight, severe swelling, neurovascular symptoms, or associated collapse should shift the case from simple first aid to facility evaluation.",
            'extra_html' => "<div class='card mt-6' style='border-left: 4px solid var(--success);'><h3 style='font-weight:700; margin-bottom:1rem;'><i class='fas fa-list-check'></i> On-scene sprain sequence</h3><ol class='space-y-2' style='padding-left:1.25rem;'><li>Stop further walking and move the pilgrim out of crowd flow.</li><li>Apply a cold compress.</li><li>Elevate the injured limb when possible.</li><li>Avoid continued pressure or forced completion of the ritual.</li><li>Escalate if weight bearing is not possible or the injury looks unstable.</li></ol></div>",
            'flashcards' => [
            [
                'tone' => 'warning',
                'front_eyebrow' => 'Recall',
                'front_title' => 'Sprains and Bruises',
                'front_body' => 'What is the wrong next step after a sprain on the route?',
                'back_eyebrow' => 'Pearl',
                'back_title' => 'Remember',
                'back_body' => 'The wrong next step after a sprain is not lack of ice. It is forcing the pilgrim to keep walking on it.',
            ],
        ],
        'pearl' => 'The wrong next step after a sprain is not lack of ice. It is forcing the pilgrim to keep walking on it.',
        ],
        [
            'nav_title' => 'Fracture and Neurovascular Checks',
            'title_html' => "<i class='fas fa-bone text-cyan-200'></i> Fracture Suspicion and Neurovascular Checks",
            'subtitle' => 'Not every “sprain” is safe to treat like a sprain',
            'heading_html' => "<i class='fas fa-hand-holding-medical'></i> Deformity, severe pain, and circulation concerns need a different pathway",
            'content_html' => "A pilgrim with marked swelling, deformity, severe tenderness, inability to bear weight, numbness, pallor, or a cold distal limb may have more than a simple sprain. In a crowded Hajj environment, the immediate priorities are to stop further movement, support the limb gently, assess distal sensation and perfusion, and escalate toward facility care. The mistake to avoid is encouraging continued walking because the ritual route still looks short.",
            'extra_html' => "<div class='grid-2 mt-6'><div class='card'><h3 style='font-weight:700; margin-bottom:0.75rem;'>Think unstable injury when</h3><ul class='space-y-2'><li>The limb looks deformed</li><li>Weight bearing is impossible</li><li>Pain is severe and localized</li><li>There is numbness or poor distal color</li></ul></div><div class='card'><h3 style='font-weight:700; margin-bottom:0.75rem;'>Immediate priorities</h3><ul class='space-y-2'><li>Stop walking and support the limb</li><li>Check pulses, color, warmth, and sensation</li><li>Keep the patient out of dense crowd flow</li><li>Escalate for facility evaluation</li></ul></div></div>",
            'flashcards' => [
            [
                'tone' => 'success',
                'front_eyebrow' => 'Recall',
                'front_title' => 'Fracture and Neurovascular Checks',
                'front_body' => 'What exam prevents a limb injury from being mislabeled “minor”?',
                'back_eyebrow' => 'Pearl',
                'back_title' => 'Remember',
                'back_body' => 'The neurovascular check is what prevents a bad limb injury from being mislabeled as a minor stop-and-go problem.',
            ],
        ],
        'pearl' => 'The neurovascular check is what prevents a bad limb injury from being mislabeled as a minor stop-and-go problem.',
        ],
        [
            'nav_title' => 'Nosebleeds and Minor Bleeding',
            'title_html' => "<i class='fas fa-droplet text-red-200'></i> Nosebleeds and Minor Bleeding",
            'subtitle' => 'Simple technique matters',
            'heading_html' => "<i class='fas fa-face-grin-beam-sweat'></i> Heat and dryness make epistaxis common",
            'content_html' => "Saudi injury guidance notes that nosebleeds during Hajj are often related to heat or dehydration. The recommended first aid is straightforward: <strong>sit the pilgrim down, lean forward, and apply gentle pressure to the nose for 10 minutes</strong>. If bleeding persists, the pilgrim should go to the nearest health facility or call 937 for advice and support.",
            'extra_html' => "<div class='grid-2 mt-6'><div class='card'><h3 style='font-weight:700; margin-bottom:0.75rem;'>Do</h3><ul class='space-y-2'><li>Sit forward</li><li>Pinch and hold steady pressure</li><li>Reassess after the full interval</li></ul></div><div class='card'><h3 style='font-weight:700; margin-bottom:0.75rem;'>Escalate when</h3><ul class='space-y-2'><li>Bleeding persists despite first aid</li><li>The patient is anticoagulated or unstable</li><li>There is associated trauma, syncope, or airway concern</li></ul></div></div>",
            'flashcards' => [
            [
                'tone' => 'primary',
                'front_eyebrow' => 'Recall',
                'front_title' => 'Nosebleeds and Minor Bleeding',
                'front_body' => 'When does “minor” bleeding become a major problem?',
                'back_eyebrow' => 'Pearl',
                'back_title' => 'Remember',
                'back_body' => 'Minor bleeding becomes a major problem when it is paired with anticoagulation, collapse, or airway compromise.',
            ],
        ],
        'pearl' => 'Minor bleeding becomes a major problem when it is paired with anticoagulation, collapse, or airway compromise.',
        ],
        [
            'nav_title' => 'Hypoglycemia in Motion',
            'title_html' => "<i class='fas fa-candy-cane text-purple-200'></i> Hypoglycemia in Motion",
            'subtitle' => 'The tired pilgrim may not only be dehydrated',
            'heading_html' => "<i class='fas fa-chart-line'></i> Think glucose whenever weakness seems out of proportion",
            'content_html' => "Saudi MOH\'s common injury update also highlights hypoglycemia and advises pilgrims with diabetes to monitor glucose regularly and eat balanced snacks. During Hajj, long walking, delayed meals, heat, and medication timing changes can quickly create symptomatic hypoglycemia. Tremor, sweating, confusion, weakness, or near-syncope should trigger point-of-care glucose assessment whenever available and immediate treatment according to the local protocol.",
            'extra_html' => "<div class='highlight-box warning mt-6'><h4 style='font-weight:700; margin-bottom:0.5rem;'><i class='fas fa-cookie-bite'></i> Diabetes safety principle</h4><p style='margin:0;'>A diabetic pilgrim who is sweating and weak in the heat may have heat illness, hypoglycemia, or both. Do not anchor too early.</p></div>",
            'flashcards' => [
            [
                'tone' => 'info',
                'front_eyebrow' => 'Recall',
                'front_title' => 'Hypoglycemia in Motion',
                'front_body' => 'When should you check glucose instead of assuming heat alone?',
                'back_eyebrow' => 'Pearl',
                'back_title' => 'Remember',
                'back_body' => 'If the story includes diabetes, long exertion, and poor intake, check glucose early instead of assuming heat alone.',
            ],
        ],
        'pearl' => 'If the story includes diabetes, long exertion, and poor intake, check glucose early instead of assuming heat alone.',
        ],
        [
            'nav_title' => 'Crush and Crowd Collapse',
            'title_html' => "<i class='fas fa-people-arrows-left-right text-red-300'></i> Crush and Crowd Collapse",
            'subtitle' => 'Rare compared with sprains, but far more dangerous',
            'heading_html' => "<i class='fas fa-siren'></i> Compression injury is an immediate rescue problem",
            'content_html' => "CDC emphasizes that trauma is a major cause of injury and death during Hajj and notes that deadly crowd crush events have occurred when dense movement breaks down. Death in these events often results from <strong>asphyxiation or head trauma</strong>, and rescue is harder because emergency services struggle to reach the patient. Any crowd-compressed patient, collapsed patient, or trampled patient deserves rapid extraction, airway-breathing-circulation assessment, and low threshold for hospital transfer.",
            'extra_html' => "<div class='card mt-6' style='border-top: 4px solid var(--danger);'><h3 style='font-weight:700; margin-bottom:1rem;'><i class='fas fa-triangle-exclamation'></i> Crush red flags</h3><ul class='space-y-2'><li>Reduced consciousness or confusion</li><li>Chest compression or breathing difficulty</li><li>Head injury or loss of consciousness</li><li>Severe limb pain, swelling, or inability to move</li><li>Delayed rescue from a tightly packed crowd</li></ul></div>",
            'flashcards' => [
            [
                'tone' => 'warning',
                'front_eyebrow' => 'Recall',
                'front_title' => 'Crush and Crowd Collapse',
                'front_body' => 'In crowd trauma, what often matters more than the first bandage?',
                'back_eyebrow' => 'Pearl',
                'back_title' => 'Remember',
                'back_body' => 'In crowd trauma, airway and scene control often matter more than the first bandage.',
            ],
        ],
        'pearl' => 'In crowd trauma, airway and scene control often matter more than the first bandage.',
        ],
        [
            'nav_title' => 'Head Injury',
            'title_html' => "<i class='fas fa-head-side-virus text-purple-200'></i> Head Injury, Loss of Consciousness, and Anticoagulation Risk",
            'subtitle' => 'A pilgrim who wakes up is not automatically a low-risk pilgrim',
            'heading_html' => "<i class='fas fa-brain'></i> Falls and collapse become higher stakes when the head is involved",
            'content_html' => "Head impact, brief loss of consciousness, persistent vomiting, confusion, severe headache, seizure, or delayed recovery all raise concern after a fall or collapse. Anticoagulation makes the story more dangerous because even a seemingly small head strike can hide serious bleeding risk. During Hajj, a recovered appearance should not erase a bad mechanism or a concerning recovery pattern.",
            'extra_html' => "<div class='highlight-box danger mt-6'><h4 style='font-weight:700; margin-bottom:0.5rem;'><i class='fas fa-circle-exclamation'></i> High-risk head-injury clues</h4><p style='margin:0;'>Anticoagulant use, vomiting, confusion, repeated collapse, seizure, severe headache, or any loss of consciousness should move the patient rapidly toward higher-level evaluation.</p></div>",
            'micro_check' => [
                'tone' => 'danger',
                'eyebrow' => 'Head injury',
                'title' => 'Quick Anticoagulation Decision',
                'prompt' => 'A pilgrim on anticoagulation falls, strikes the head, and says they feel “mostly fine.” What is the safest next move?',
                'options' => [
                    'A' => 'Let them continue the ritual because they are awake',
                    'B' => 'Treat it as a higher-risk head injury and escalate for evaluation',
                    'C' => 'Offer water and ignore the head strike',
                    'D' => 'Ask the companion to watch only if symptoms worsen tomorrow',
                ],
                'answer' => 'B',
                'explanation' => 'Anticoagulation plus head injury raises the risk significantly, even when the patient looks temporarily improved.',
                'success_message' => 'Correct. This is not a routine “walk it off” fall.',
                'failure_message' => 'A head strike on anticoagulation should not be normalized because the patient is still awake.',
            ],
            'flashcards' => [
            [
                'tone' => 'success',
                'front_eyebrow' => 'Recall',
                'front_title' => 'Head Injury',
                'front_body' => 'Can a good-looking pilgrim still have a dangerous head-injury story?',
                'back_eyebrow' => 'Pearl',
                'back_title' => 'Remember',
                'back_body' => 'A good-looking patient can still have a bad head-injury story.',
            ],
        ],
        'pearl' => 'A good-looking patient can still have a bad head-injury story.',
        ],
        [
            'nav_title' => 'Scene Command',
            'title_html' => "<i class='fas fa-bullhorn text-orange-200'></i> Scene Command in Dense Crowds",
            'subtitle' => 'The crowd itself can remain the hazard',
            'heading_html' => "<i class='fas fa-people-roof'></i> Rescue becomes safer when someone actively controls space, flow, and bystanders",
            'content_html' => "In dense Hajj environments, rescuers must think beyond the patient and protect a working space. That means moving the patient out of the active stream when possible, preventing new trampling or pressure, calling for higher support early, and assigning bystanders or companions clear tasks instead of letting everyone crowd in. Good scene command creates the time and airspace needed for real care.",
            'extra_html' => "<div class='card mt-6' style='border-left: 4px solid var(--warning);'><h3 style='font-weight:700; margin-bottom:1rem;'><i class='fas fa-list-check'></i> Scene priorities in a crowd</h3><ol class='space-y-2' style='padding-left:1.25rem;'><li>Create breathing room around the patient.</li><li>Reduce continued foot traffic and pressure on the scene.</li><li>Assign one person to call for help and one to guide responders.</li><li>Protect airway, consciousness, and obvious bleeding while awaiting extraction.</li></ol></div>",
            'pearl' => 'A crowded rescue without command can create the second injury while you are trying to treat the first one.',
        ],
        [
            'nav_title' => 'Blisters and Open Skin',
            'title_html' => "<i class='fas fa-shoe-prints text-teal-200'></i> Blisters, Chafing, and Open Skin",
            'subtitle' => 'Small lesions become big problems when walking continues',
            'heading_html' => "<i class='fas fa-hand-holding-droplet'></i> Protect skin early to prevent infection and loss of mobility",
            'content_html' => "CDC notes that chafing, dermatitis, and infected blisters can become significant problems during Hajj because of prolonged walking and heat. It advises keeping skin dry, improving ventilation in skin folds, and protecting open sores and blisters. This is especially important for pilgrims with diabetes or neuropathy, because minor trauma can escalate into infection or impaired walking very quickly.",
            'extra_html' => "<div class='grid-2 mt-6'><div class='card'><h3 style='font-weight:700; margin-bottom:0.75rem;'>Protective steps</h3><ul class='space-y-2'><li>Keep the area clean and dry</li><li>Cover open sores or blisters</li><li>Use protective footwear when medically appropriate</li></ul></div><div class='card'><h3 style='font-weight:700; margin-bottom:0.75rem;'>Higher-risk patients</h3><ul class='space-y-2'><li>Diabetes</li><li>Peripheral neuropathy</li><li>Poor circulation</li><li>Inability to inspect feet regularly</li></ul></div></div>",
            'pearl' => 'A small foot lesion is not small if it removes the pilgrim\'s ability to walk safely through the next ritual.',
        ],
        [
            'nav_title' => 'Diabetes and Feet',
            'title_html' => "<i class='fas fa-shoe-prints text-green-100'></i> Diabetes, Feet, and Delayed Infection Risk",
            'subtitle' => 'A seemingly minor skin injury may be high-risk in the wrong patient',
            'heading_html' => "<i class='fas fa-bacteria'></i> Reduced sensation and poor circulation make “minor” trauma less minor",
            'content_html' => "Pilgrims with diabetes or neuropathy may not feel early blister injury until the skin has already broken down. Heat, sweat, crowd movement, and long walking then increase the chance of infection and loss of mobility. The practical lesson is to inspect the feet, protect open areas early, and escalate sooner when a diabetic pilgrim has pain, swelling, spreading redness, or difficulty walking safely.",
            'extra_html' => "<div class='grid-2 mt-6'><div class='card'><h3 style='font-weight:700; margin-bottom:0.75rem;'>Why this matters</h3><ul class='space-y-2'><li>Neuropathy can hide worsening injury</li><li>Open skin increases infection risk</li><li>Mobility loss affects every next ritual segment</li><li>Glucose instability can slow recovery</li></ul></div><div class='card'><h3 style='font-weight:700; margin-bottom:0.75rem;'>Escalate earlier when</h3><ul class='space-y-2'><li>There is spreading redness or discharge</li><li>Walking becomes unsafe</li><li>There is severe pain despite “minor” appearance</li><li>Glucose control is poor or the patient is systemically unwell</li></ul></div></div>",
            'pearl' => 'In a diabetic pilgrim, foot care is mobility protection and infection prevention at the same time.',
        ],
        [
            'nav_title' => 'When First Aid Is Not Enough',
            'title_html' => "<i class='fas fa-phone text-indigo-200'></i> When First Aid Is Not Enough",
            'subtitle' => 'Know the escalation threshold early',
            'heading_html' => "<i class='fas fa-arrow-up-right-dots'></i> Immediate help prevents delayed harm",
            'content_html' => "Persistent bleeding, suspected fracture, crush exposure, head injury, repeated collapse, altered consciousness, severe pain, neurovascular compromise, or inability to continue basic function safely all require escalation. Saudi MOH specifically advises pilgrims to visit the nearest health facility or call <strong>937</strong> when first-aid measures are not enough. The key is not to linger on scene too long trying to make a severe problem fit into a minor-injury box.",
            'extra_html' => <<<'HTML'
<div class='highlight-box danger mt-6'>
  <h4 style='font-weight:700; margin-bottom:0.5rem;'><i class='fas fa-phone-volume'></i> Immediate escalation triggers</h4>
  <p style='margin:0;'>Persistent bleeding, head trauma, breathing difficulty, altered mental status, severe deformity, or crush exposure should move the case rapidly toward emergency services or facility transfer.</p>
</div>
<div class='htx-lab mt-6' data-htx-tier-root>
  <div class='htx-chip-grid'>
    <button type='button' class='htx-chip' data-key='simple'>Simple first aid</button>
    <button type='button' class='htx-chip' data-key='facility'>Facility evaluation</button>
    <button type='button' class='htx-chip' data-key='emergency'>Emergency extraction</button>
    <button type='button' class='htx-chip' data-key='diabetic'>Diabetic foot / walking unsafe</button>
  </div>
  <div class='htx-panel' data-htx-panel>
    <p class='htx-kicker'>Trauma escalation lab</p>
    <h4>Choose the response tier</h4>
    <p>Use this branch to decide whether the scene stays in first aid, moves to facility-level evaluation, or jumps straight to emergency extraction.</p>
  </div>
</div>
HTML,
            'pearl' => 'The strongest first-aid skill is knowing when to stop doing first aid and start evacuation.',
        ],
        [
            'nav_title' => 'Post-Incident Reassessment',
            'title_html' => "<i class='fas fa-clipboard-list text-blue-200'></i> Post-Incident Reassessment",
            'subtitle' => 'Do not send the pilgrim back without a second look',
            'heading_html' => "<i class='fas fa-repeat'></i> Reassess function, safety, and the next route",
            'content_html' => "After first response, reassess walking ability, consciousness, pain control, glucose stability when relevant, bleeding control, and the safety of the next movement plan. A pilgrim who can stand for a moment may still be unsafe for stairs, crowd compression, or a long walk back to the tent. The final decision must account for the next ritual demands, not just the current resting appearance.",
            'pearl' => 'Before clearing return to movement, ask whether this pilgrim can safely face the next crowd bottleneck, not just the next few steps.',
        ],
    ],
    'summary' => [
        'core_points' => [
            'Common Hajj injuries include falls, sprains, bruises, nosebleeds, hypoglycemia, and skin breakdown',
            'Simple first aid helps only when the injury is truly minor and stable',
            'Crush exposure, head injury, persistent bleeding, or altered consciousness require rapid escalation',
            'Scene safety and extraction from crowd flow are core parts of first response',
        ],
        'pearl_points' => [
            'Footwear, pacing, and hydration reduce more injuries than late treatment can',
            'Do not force injured pilgrims to continue walking on an unstable limb',
            'Check glucose early in a weak diabetic pilgrim',
            'A short reassessment after first aid often reveals who is still unsafe',
        ],
        'callout_html' => 'The quiz focuses on high-yield scene decisions: what to do first, what to treat simply, and what to escalate without hesitation.',
    ],
    'quiz' => [
        [
            'q' => 'Which first-aid combination matches current Saudi MOH advice for an ankle sprain or bruise during Hajj?',
            'opts' => [
                'A' => 'Apply cold compresses, elevate the foot, and avoid pressure on the injured area',
                'B' => 'Massage the ankle and force the pilgrim to keep walking',
                'C' => 'Use heat only during the first minutes after injury',
                'D' => 'Ignore the injury unless the ritual is over',
            ],
            'ans' => 'A',
            'exp' => 'Saudi MOH common injury guidance recommends cold compresses, elevation, and avoiding pressure for sprains and bruises.',
        ],
        [
            'q' => 'What is the recommended first-aid position for a Hajj pilgrim with a nosebleed?',
            'opts' => [
                'A' => 'Lie flat with the head tilted back',
                'B' => 'Sit down, lean forward, and pinch the nose gently for 10 minutes',
                'C' => 'Walk briskly until the bleeding stops',
                'D' => 'Drink hot tea immediately',
            ],
            'ans' => 'B',
            'exp' => 'Saudi MOH guidance advises sitting down, leaning forward, and applying gentle pressure for 10 minutes for nosebleeds.',
        ],
        [
            'q' => 'Which pilgrim story should push you to consider hypoglycemia instead of assuming heat alone?',
            'opts' => [
                'A' => 'A diabetic pilgrim with sweating, weakness, and poor oral intake after prolonged walking',
                'B' => 'A healthy pilgrim asking for directions',
                'C' => 'A pilgrim with a minor shoe stain',
                'D' => 'A pilgrim sleeping comfortably after dinner',
            ],
            'ans' => 'A',
            'exp' => 'Diabetes plus long exertion and poor intake is a classic setup for hypoglycemia, which can overlap with heat illness symptoms.',
        ],
        [
            'q' => 'Which feature makes crowd trauma especially dangerous during Hajj?',
            'opts' => [
                'A' => 'It is always painless',
                'B' => 'Rescue can be delayed because dense crowds limit access and asphyxiation or head trauma may occur',
                'C' => 'It only affects people indoors',
                'D' => 'It never requires hospital care',
            ],
            'ans' => 'B',
            'exp' => 'CDC highlights that crowd crush events are dangerous because asphyxiation and head trauma occur and emergency movement through dense crowds is difficult.',
        ],
        [
            'q' => 'When should first aid transition quickly to emergency escalation or facility transfer?',
            'opts' => [
                'A' => 'When there is head injury, persistent bleeding, crush exposure, or altered consciousness',
                'B' => 'When a pilgrim politely asks for water',
                'C' => 'When a bruise is mildly tender but improving',
                'D' => 'Only after the family insists on transport',
            ],
            'ans' => 'A',
            'exp' => 'These are clear red flags that exceed simple on-scene first aid and need urgent medical escalation.',
        ],
        [
            'q' => 'Which fall story should most strongly push you toward urgent head-injury escalation?',
            'opts' => [
                'A' => 'A fall with immediate full recovery and no head strike',
                'B' => 'A head strike in a pilgrim taking anticoagulation',
                'C' => 'A shoe slipping off briefly without a fall',
                'D' => 'Mild muscle soreness the next day',
            ],
            'ans' => 'B',
            'exp' => 'Anticoagulation plus head strike makes the story higher risk even if the patient looks temporarily improved.',
        ],
        [
            'q' => 'What is the first scene priority during a dense crowd-collapse event once you reach the patient?',
            'opts' => [
                'A' => 'Begin a detailed history before moving anyone',
                'B' => 'Create space, reduce ongoing crowd pressure, and protect airway-breathing-circulation',
                'C' => 'Ask the pilgrim to stand immediately',
                'D' => 'Wait for the crowd to clear naturally',
            ],
            'ans' => 'B',
            'exp' => 'In crowd trauma, scene control and ABC protection are the first priorities because ongoing compression and limited access can worsen harm rapidly.',
        ],
    ],
    'references' => [
        [
            'title' => 'Saudi Ministry of Health',
            'icon' => 'fas fa-landmark',
            'tone' => 'success',
            'items' => [
                ['text' => 'MOH 2025 common injuries guidance for Hajj pilgrims', 'url' => 'https://www.moh.gov.sa/en/Ministry/MediaCenter/News/Pages/News-2025-06-3-003.aspx'],
                ['text' => 'General Hajj prevention tips on hydration, sun avoidance, and when to seek care', 'url' => 'https://www.moh.gov.sa/en/Hajj1432/DataCenter/Articles/Pages/General-Tips-for-Hajj-Pilgrims.aspx'],
            ],
        ],
        [
            'title' => 'Clinical Context',
            'icon' => 'fas fa-book-open-reader',
            'tone' => 'warning',
            'items' => [
                ['text' => 'CDC Yellow Book: trauma, skin, and safety considerations during Hajj', 'url' => 'https://www.cdc.gov/yellow-book/hcp/africa-middle-east/saudi-arabia-hajj-and-umrah-pilgrimages.html'],
                'Use local trauma, fracture, glucose, and emergency transport pathways to operationalize this module.',
            ],
        ],
    ],
    'inline_style' => <<<'CSS'
.htx-lab {
    margin-top: 1.25rem;
}

.htx-chip-grid {
    display: grid;
    gap: 0.75rem;
    grid-template-columns: repeat(auto-fit, minmax(175px, 1fr));
}

.htx-chip {
    border: 1px solid rgba(249, 115, 22, 0.18);
    background: linear-gradient(135deg, rgba(255, 247, 237, 0.96), rgba(239, 246, 255, 0.96));
    color: var(--text);
    border-radius: 18px;
    padding: 0.95rem 1rem;
    font-weight: 700;
    text-align: left;
    transition: transform 0.18s ease, box-shadow 0.18s ease, border-color 0.18s ease;
}

.htx-chip:hover,
.htx-chip:focus-visible {
    transform: translateY(-1px);
    border-color: rgba(234, 88, 12, 0.42);
    box-shadow: 0 12px 24px rgba(15, 23, 42, 0.12);
    outline: none;
}

.htx-chip.is-active {
    background: linear-gradient(135deg, rgba(239, 68, 68, 0.14), rgba(249, 115, 22, 0.12));
    border-color: rgba(239, 68, 68, 0.42);
}

.htx-panel {
    margin-top: 1rem;
    border-radius: 22px;
    padding: 1.25rem;
    background: linear-gradient(145deg, rgba(255, 255, 255, 0.96), rgba(255, 247, 237, 0.98));
    border: 1px solid rgba(249, 115, 22, 0.16);
    box-shadow: 0 18px 40px rgba(15, 23, 42, 0.08);
}

.htx-panel h4 {
    margin: 0.2rem 0 0.6rem;
    font-size: 1.05rem;
    font-weight: 800;
}

.htx-kicker {
    margin: 0;
    font-size: 0.78rem;
    letter-spacing: 0.08em;
    text-transform: uppercase;
    color: var(--warning);
    font-weight: 800;
}

.htx-list {
    margin: 0.85rem 0 0;
    padding-left: 1.15rem;
}

.htx-list li + li {
    margin-top: 0.35rem;
}

/* Dark mode — interactive lab readability */
:is(html[data-theme="dark"], html.dark-mode, body.dark-mode, .dark-mode) .htx-lab__intro,
:is(html[data-theme="dark"], html.dark-mode, body.dark-mode, .dark-mode) .htx-panel,
:is(html[data-theme="dark"], html.dark-mode, body.dark-mode, .dark-mode) .htx-panel__fact,
:is(html[data-theme="dark"], html.dark-mode, body.dark-mode, .dark-mode) .htx-chip {
    background: #1e293b !important;
    background-image: none !important;
    border-color: #475569 !important;
    color: #f1f5f9 !important;
    box-shadow: 0 12px 28px -20px rgba(0, 0, 0, 0.55) !important;
}

:is(html[data-theme="dark"], html.dark-mode, body.dark-mode, .dark-mode) .htx-lab__intro h3,
:is(html[data-theme="dark"], html.dark-mode, body.dark-mode, .dark-mode) .htx-panel h3,
:is(html[data-theme="dark"], html.dark-mode, body.dark-mode, .dark-mode) .htx-chip__title {
    color: #f8fafc !important;
}

:is(html[data-theme="dark"], html.dark-mode, body.dark-mode, .dark-mode) .htx-lab__intro p,
:is(html[data-theme="dark"], html.dark-mode, body.dark-mode, .dark-mode) .htx-panel p,
:is(html[data-theme="dark"], html.dark-mode, body.dark-mode, .dark-mode) .htx-chip__meta,
:is(html[data-theme="dark"], html.dark-mode, body.dark-mode, .dark-mode) .htx-panel__fact p,
:is(html[data-theme="dark"], html.dark-mode, body.dark-mode, .dark-mode) .htx-panel__fact span {
    color: #cbd5e1 !important;
}

:is(html[data-theme="dark"], html.dark-mode, body.dark-mode, .dark-mode) .htx-lab__eyebrow,
:is(html[data-theme="dark"], html.dark-mode, body.dark-mode, .dark-mode) .htx-panel__eyebrow {
    color: #fbbf24 !important;
}

:is(html[data-theme="dark"], html.dark-mode, body.dark-mode, .dark-mode) .htx-chip.is-active {
    background: #1e3a5f !important;
    background-image: none !important;
    border-color: #60a5fa !important;
    color: #f8fafc !important;
}

:is(html[data-theme="dark"], html.dark-mode, body.dark-mode, .dark-mode) .htx-chip.is-active .htx-chip__title,
:is(html[data-theme="dark"], html.dark-mode, body.dark-mode, .dark-mode) .htx-chip.is-active .htx-chip__meta {
    color: #f1f5f9 !important;
}

:is(html[data-theme="dark"], html.dark-mode, body.dark-mode, .dark-mode) .htx-chip:hover,
:is(html[data-theme="dark"], html.dark-mode, body.dark-mode, .dark-mode) .htx-chip:focus-visible {
    border-color: #93c5fd !important;
    background: #273549 !important;
}

CSS,
    'inline_script' => <<<'JS'
(() => {
    const root = document.querySelector('[data-htx-tier-root]');
    if (!root) {
        return;
    }

    const panel = root.querySelector('[data-htx-panel]');
    const buttons = Array.from(root.querySelectorAll('[data-key]'));
    const data = {
        simple: {
            kicker: 'Trauma escalation lab',
            title: 'Simple first aid tier',
            body: 'This tier works only when the injury is clearly minor, stable, and function can be reassessed safely.',
            bullets: [
                'Typical examples: stable sprain, bruise, simple nosebleed that stops, protected blister care',
                'First move: move out of crowd flow, treat, reassess function, and do not force continued walking',
                'Escalate out of this tier if weight bearing, bleeding control, or recovery is not clearly improving',
            ],
        },
        facility: {
            kicker: 'Trauma escalation lab',
            title: 'Facility evaluation tier',
            body: 'This tier is for cases that may be more than first aid but do not yet look like a scene-wide rescue emergency.',
            bullets: [
                'Typical examples: suspected fracture, impossible weight bearing, persistent bleeding, neurovascular concern',
                'First move: support the injury, protect circulation and sensation, arrange facility-level evaluation',
                'Do not return: if safe walking or safe self-care is doubtful, the pilgrim should not re-enter the route',
            ],
        },
        emergency: {
            kicker: 'Trauma escalation lab',
            title: 'Emergency extraction tier',
            body: 'This is the branch for airway, brain, crush, or scene-control danger.',
            bullets: [
                'Typical examples: crush exposure, head injury with loss of consciousness, altered mental status, breathing difficulty',
                'First move: create space, protect airway-breathing-circulation, call emergency support early',
                'Do not delay: do not keep trying first aid on a problem that already meets emergency criteria',
            ],
        },
        diabetic: {
            kicker: 'Trauma escalation lab',
            title: 'Diabetic foot / walking unsafe tier',
            body: 'A small wound is not a small problem when neuropathy, poor circulation, infection risk, or glucose instability are present.',
            bullets: [
                'Typical examples: blister with redness, open skin, severe pain, poor glucose control, unsafe walking',
                'First move: protect the area, check the broader diabetes context, escalate earlier than usual',
                'Do not return: if the next ritual depends on unsafe walking, the route plan must change',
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
            <p class="htx-kicker">${item.kicker}</p>
            <h4>${item.title}</h4>
            <p>${item.body}</p>
            <ul class="htx-list">
                ${item.bullets.map((bullet) => `<li>${bullet}</li>`).join('')}
            </ul>
        `;
    };

    buttons.forEach((button) => {
        button.addEventListener('click', () => render(button.dataset.key));
    });

    render('emergency');
})();
JS,
    'completion_cards' => [
        ['icon' => 'fas fa-person-falling', 'title' => 'Scene Awareness', 'text' => 'You can now approach common Hajj injuries with stronger scene-safety instincts.'],
        ['icon' => 'fas fa-bandage', 'title' => 'Useful First Aid', 'text' => 'You have a clearer sequence for sprains, bruises, nosebleeds, and minor skin injury.'],
        ['icon' => 'fas fa-siren', 'title' => 'Early Escalation', 'text' => 'You know the red flags that turn a simple scene into an emergency transfer.'],
    ],
    'completion_message' => 'You have successfully completed the Hajj Crowd Trauma and First Response course.',
];

require_once __DIR__ . '/../../includes/course_shell_renderer.php';
