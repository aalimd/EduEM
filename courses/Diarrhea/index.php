<?php
$diarrheaSlides = [
    [
        'nav_title' => 'First 5 Minutes',
        'title_html' => '<i class="fas fa-triangle-exclamation text-amber-100"></i> Is This Simple Gastroenteritis Or A Systemic Emergency?',
        'subtitle' => 'Diarrhea can be the primary problem or a clue to sepsis, ischemia, or toxic ingestion',
        'heading_html' => '<i class="fas fa-stopwatch"></i> The first ED job is sorting stable dehydration from life-threatening pathology',
        'content_html' => 'The emergency approach to diarrhea starts with ABCs, assessing volume status, and checking for red flags. While most cases are self-limiting viral or bacterial gastroenteritis, diarrhea can also be the presenting symptom of severe sepsis, mesenteric ischemia, toxic ingestions, or inflammatory bowel disease flares. The initial focus must be on identifying hemodynamic instability, severe electrolyte derangements, and surgical abdomens.',
        'extra_html' => <<<HTML
<div class="grid-3 mt-6">
    <div class="icon-card">
        <i class="fas fa-droplet"></i>
        <h3>Volume Status</h3>
        <p>Hypotension, tachycardia, poor capillary refill, and dry mucous membranes demand immediate fluid resuscitation.</p>
    </div>
    <div class="icon-card">
        <i class="fas fa-fire"></i>
        <h3>Systemic Toxicity</h3>
        <p>High fever, rigors, or altered mental status suggest invasive bacterial infection or sepsis requiring early antibiotics.</p>
    </div>
    <div class="icon-card">
        <i class="fas fa-ban"></i>
        <h3>Red Flags</h3>
        <p>Bloody stools, severe abdominal pain out of proportion to exam, or recent antibiotic use change the differential immediately.</p>
    </div>
</div>
HTML,
        'pearl' => 'Do not anchor on "viral gastroenteritis" if the patient has severe focal pain, is older with vascular risk factors, or presents with profound shock.',
    ],
    [
        'nav_title' => 'History and Clues',
        'title_html' => '<i class="fas fa-clipboard-list text-blue-100"></i> The History Narrows The Differential',
        'subtitle' => 'Duration, stool characteristics, and exposures guide the workup',
        'heading_html' => '<i class="fas fa-magnifying-glass"></i> Ask the questions that change management',
        'content_html' => 'A focused history should determine if the diarrhea is acute (<14 days) or chronic, watery or bloody, and whether there are associated symptoms like vomiting, fever, or severe pain. Crucial epidemiological clues include recent travel, antibiotic use, hospitalizations, immunocompromised status, and similar illness in contacts.',
        'extra_html' => <<<HTML
<div class="grid-2 mt-6">
    <div class="card">
        <h3 style="font-weight: 700; margin-bottom: 0.75rem;">Key Characteristics</h3>
        <ul class="space-y-2">
            <li><strong>Bloody stool:</strong> Think invasive bacteria (Salmonella, Shigella, E. coli O157:H7, Campylobacter), IBD, or ischemia.</li>
            <li><strong>Watery, voluminous:</strong> Often viral, enterotoxigenic bacteria, or Giardia.</li>
            <li><strong>Recent antibiotics:</strong> Clostridioides difficile until proven otherwise.</li>
        </ul>
    </div>
    <div class="card">
        <h3 style="font-weight: 700; margin-bottom: 0.75rem;">High-Risk Populations</h3>
        <ul class="space-y-2">
            <li><strong>Elderly:</strong> Higher risk for severe dehydration, ischemia, and C. diff.</li>
            <li><strong>Immunocompromised:</strong> Consider CMV, Cryptosporidium, Microsporidia.</li>
            <li><strong>Recent Travel:</strong> Traveler\'s diarrhea pathways (often E. coli, sometimes parasites).</li>
        </ul>
    </div>
</div>
HTML,
        'pearl' => 'Always ask about recent antibiotic use and hospitalizations; missing C. difficile can lead to fulminant colitis.',
    ],
    [
        'nav_title' => 'Red Flag: Ischemia',
        'title_html' => '<i class="fas fa-heart-pulse text-red-100"></i> Mesenteric Ischemia',
        'subtitle' => 'When diarrhea is a sign of dying gut',
        'heading_html' => '<i class="fas fa-skull-crossbones"></i> Pain out of proportion to exam',
        'content_html' => 'Mesenteric ischemia often presents early with rapid-onset, severe abdominal pain and forceful bowel evacuation (which can be diarrhea). It frequently occurs in older patients with atrial fibrillation or significant vascular disease. If you suspect it, do not wait for the lactate to rise—order a CTA abdomen/pelvis.',
        'extra_html' => <<<HTML
<div class="highlight-box danger mt-6">
    <h4 style="font-weight: 700; margin-bottom: 0.5rem;">
        <i class="fas fa-exclamation-triangle"></i> The Classic Trap
    </h4>
    <p style="margin: 0;">Diagnosing "gastroenteritis" in a 75-year-old with atrial fibrillation, severe abdominal pain, and an unimpressive physical exam. A normal lactate does not rule out early mesenteric ischemia.</p>
</div>
HTML,
        'pearl' => 'In an older adult with severe pain and diarrhea, think vascular before viral.',
    ],
    [
        'nav_title' => 'Diagnostic Workup',
        'title_html' => '<i class="fas fa-vials text-violet-100"></i> Targeted Testing',
        'subtitle' => 'Not every patient needs stool studies or blood work',
        'heading_html' => '<i class="fas fa-flask"></i> Test when it changes management',
        'content_html' => 'Routine lab testing is unnecessary for mild, watery diarrhea in young, healthy patients. However, if the patient has severe dehydration, red flags, or comorbidities, a targeted workup is required. Check electrolytes and renal function to assess dehydration severity. Stool studies (multiplex PCR, culture, C. diff toxin/PCR) are indicated for dysentery (bloody stool), severe illness, prolonged duration, or high-risk hosts.',
        'extra_html' => <<<HTML
<div class="grid-2 mt-6">
    <div class="card">
        <h3 style="font-weight: 700; margin-bottom: 0.75rem;">When to order blood work</h3>
        <ul class="space-y-2">
            <li>Severe dehydration or shock</li>
            <li>Extremes of age</li>
            <li>Significant comorbidities (e.g., renal failure, heart failure)</li>
            <li>Systemic toxicity or suspected sepsis</li>
        </ul>
    </div>
    <div class="card">
        <h3 style="font-weight: 700; margin-bottom: 0.75rem;">When to order stool studies</h3>
        <ul class="space-y-2">
            <li>Bloody diarrhea (dysentery)</li>
            <li>Fever > 38.5°C (101.3°F)</li>
            <li>Recent antibiotic use or hospitalization (C. diff testing)</li>
            <li>Immunocompromised host or symptoms > 7 days</li>
        </ul>
    </div>
</div>
HTML,
        'pearl' => 'Stool multiplex PCR panels are fast and sensitive, but do not blindly treat every positive result—many are self-limiting.',
    ],
    [
        'nav_title' => 'Management: Fluids & Meds',
        'title_html' => '<i class="fas fa-glass-water text-cyan-100"></i> Resuscitation and Symptom Control',
        'subtitle' => 'Fluid replacement is the cornerstone of therapy',
        'heading_html' => '<i class="fas fa-pump-medical"></i> Correct the deficit and stop the losses',
        'content_html' => 'Rehydration is the most important intervention. Oral rehydration solutions (ORS) are preferred for mild to moderate dehydration. IV fluids (Lactated Ringer\'s or Normal Saline) are required for severe dehydration, shock, or inability to tolerate PO. Antimotility agents (e.g., loperamide) can provide symptom relief but should generally be avoided in dysentery (bloody diarrhea) or suspected C. difficile due to the risk of prolonged infection or toxic megacolon.',
        'extra_html' => <<<HTML
<div class="grid-2 mt-6">
    <div class="card" style="border-top: 4px solid var(--info);">
        <h3 style="font-weight: 700; margin-bottom: 0.75rem;">Antibiotics: Yes or No?</h3>
        <p style="margin: 0;">Routine empiric antibiotics are NOT recommended for acute watery diarrhea. Consider them for severe traveler\'s diarrhea, dysentery with fever, or proven specific pathogens (e.g., Shigella, Giardia, C. diff).</p>
    </div>
    <div class="card" style="border-top: 4px solid var(--danger);">
        <h3 style="font-weight: 700; margin-bottom: 0.75rem;">C. difficile Treatment</h3>
        <p style="margin: 0;">Stop offending antibiotics if possible. First-line therapy is typically oral vancomycin or fidaxomicin. Do NOT use antimotility agents.</p>
    </div>
</div>
HTML,
        'pearl' => 'In E. coli O157:H7 (often suspected with bloody diarrhea and NO fever), antibiotics may increase the risk of Hemolytic Uremic Syndrome (HUS).',
    ],
    [
        'nav_title' => 'Disposition',
        'title_html' => '<i class="fas fa-door-open text-emerald-100"></i> Safe Discharge vs. Admission',
        'subtitle' => 'Ensuring the patient can cope at home',
        'heading_html' => '<i class="fas fa-clipboard-check"></i> Can they keep up with their losses?',
        'content_html' => 'Patients can be safely discharged if they are hemodynamically stable, have no red flags, and can tolerate oral fluids well enough to maintain hydration. Admission is necessary for intractable vomiting, severe dehydration or AKI not responsive to ED fluids, systemic toxicity, suspected surgical abdomen, or vulnerable patients lacking home support.',
        'extra_html' => <<<HTML
<div class="highlight-box success mt-6">
    <h4 style="font-weight: 700; margin-bottom: 0.5rem;">
        <i class="fas fa-home"></i> Discharge Instructions
    </h4>
    <ul class="space-y-1">
        <li>Push oral rehydration solutions (not just water or sugary sports drinks).</li>
        <li>Eat a bland diet as tolerated (BRAT diet is okay but not strictly necessary).</li>
        <li>Return precautions for: inability to keep fluids down, high fever, bloody stools, severe abdominal pain, or decreased urine output.</li>
        <li>Strict hand hygiene to prevent spread!</li>
    </ul>
</div>
HTML,
        'pearl' => 'Always check a standing blood pressure if you are considering discharging an elderly patient with diarrhea.',
    ],
];

$quizData = [
    [
        'q' => 'A 78-year-old male with atrial fibrillation presents with sudden onset of severe, diffuse abdominal pain and two episodes of loose stool. His abdomen is soft and non-tender. What is the most critical next step?',
        'opts' => [
            'A' => 'Discharge with loperamide for gastroenteritis',
            'B' => 'Order a CTA of the abdomen and pelvis',
            'C' => 'Wait for serum lactate results before imaging',
            'D' => 'Administer a fleet enema',
        ],
        'ans' => 'B',
        'exp' => 'This presentation (pain out of proportion to exam in an elderly patient with A-fib) is classic for mesenteric ischemia. CTA is the diagnostic test of choice and should not be delayed waiting for lactate.',
    ],
    [
        'q' => 'Which of the following patients with acute diarrhea should generally NOT receive empiric antimotility agents like loperamide?',
        'opts' => [
            'A' => 'A 25-year-old with watery diarrhea and no fever',
            'B' => 'A 40-year-old with traveler\'s diarrhea without blood',
            'C' => 'A 60-year-old with bloody diarrhea and a fever of 39°C',
            'D' => 'A 30-year-old with diarrhea after eating at a food truck, no fever',
        ],
        'ans' => 'C',
        'exp' => 'Antimotility agents should be avoided in patients with dysentery (bloody diarrhea with fever) or suspected C. difficile, as they can prolong the illness or increase the risk of complications like toxic megacolon.',
    ],
    [
        'q' => 'A 65-year-old female presents with frequent, watery diarrhea for 4 days. She recently finished a course of clindamycin for a dental infection. What is the most appropriate initial diagnostic test?',
        'opts' => [
            'A' => 'CT abdomen with IV contrast',
            'B' => 'Stool test for Clostridioides difficile toxin/PCR',
            'C' => 'Colonoscopy in the ED',
            'D' => 'Blood cultures only',
        ],
        'ans' => 'B',
        'exp' => 'Recent antibiotic use (especially clindamycin) is a major risk factor for C. difficile infection. Testing stool for C. difficile is the most appropriate next step.',
    ],
    [
        'q' => 'Why should antibiotics generally be avoided in a patient with afebrile bloody diarrhea, particularly if Shiga toxin-producing E. coli (like O157:H7) is suspected?',
        'opts' => [
            'A' => 'They cause antibiotic resistance quickly',
            'B' => 'They may increase the risk of Hemolytic Uremic Syndrome (HUS)',
            'C' => 'They worsen the diarrhea volume',
            'D' => 'They interact with oral rehydration solutions',
        ],
        'ans' => 'B',
        'exp' => 'Antibiotic use in Shiga toxin-producing E. coli infections is associated with an increased risk of developing Hemolytic Uremic Syndrome (HUS).',
    ],
];

$courseConfig = [
    'title' => 'Diarrhea',
    'subtitle' => 'Assessment, Red Flags, and Safe Management in the ED',
    'author' => 'AAliMD',
    'year' => '2026',
    'theme' => 'theme-standard.css',
    'estimated_minutes' => 15,
    'hero' => [
        'icon' => 'fas fa-poop',
        'section_icon' => 'fas fa-notes-medical',
        'headline' => 'Mastering the ED evaluation of acute diarrhea',
        'body_html' => 'This course covers the crucial steps in assessing patients with diarrhea: identifying red flags like ischemia and C. diff, targeting the diagnostic workup, managing rehydration, and ensuring safe disposition. Learn to differentiate self-limiting gastroenteritis from life-threatening emergencies.',
        'stats' => [
            ['icon' => 'fas fa-book-open', 'title' => count($diarrheaSlides) . ' Learning Slides', 'text' => 'High-yield clinical pathways'],
            ['icon' => 'fas fa-skull-crossbones', 'title' => 'Red-Flag Focus', 'text' => 'Ischemia, C. diff, and Dysentery'],
            ['icon' => 'fas fa-clipboard-check', 'title' => count($quizData) . ' Quiz Questions', 'text' => 'Test your clinical reasoning'],
        ],
        'callout_icon' => 'fas fa-exclamation-circle',
        'callout_title' => 'Core ED Principle',
        'callout_tone' => 'warning',
        'callout_body_html' => 'In elderly patients with severe pain and diarrhea, always consider mesenteric ischemia. A normal lactate does not rule it out.',
    ],
    'objectives' => [
        [
            'title' => 'Knowledge Goals',
            'icon' => 'fas fa-lightbulb',
            'tone' => 'primary',
            'items' => [
                'Identify the red flags associated with acute diarrhea (blood, severe pain, recent antibiotics).',
                'Understand when to order stool studies and when to defer testing.',
                'Recognize the risk factors and presentation of C. difficile and mesenteric ischemia.',
            ],
        ],
        [
            'title' => 'Clinical Skills',
            'icon' => 'fas fa-stethoscope',
            'tone' => 'success',
            'items' => [
                'Appropriately assess volume status and initiate tailored rehydration therapy.',
                'Know when to prescribe, and when to avoid, antimotility agents and empiric antibiotics.',
                'Determine safe criteria for ED discharge versus hospital admission.',
            ],
        ],
    ],
    'inline_style' => '',
    'inline_script' => '',
    'slides' => $diarrheaSlides,
    'summary' => [
        'core_points' => [
            'Assess volume status and resuscitate early.',
            'Red flags include bloody stool, severe pain out of proportion, and recent antibiotics.',
            'Target stool testing to severe, prolonged, bloody, or high-risk cases.',
            'Rehydration is the primary treatment; avoid antimotility agents in dysentery or suspected C. diff.',
        ],
        'pearl_points' => [
            'Pain out of proportion + diarrhea in the elderly = CTA for ischemia.',
            'Always ask about recent antibiotics (C. diff risk).',
            'Avoid antibiotics in afebrile bloody diarrhea to reduce HUS risk (E. coli O157:H7).',
        ],
        'callout_html' => 'Use the quiz to test your understanding of these critical decision points.',
    ],
    'quiz' => $quizData,
    'references' => [
        [
            'title' => 'Clinical Guidelines',
            'icon' => 'fas fa-book-medical',
            'tone' => 'primary',
            'items' => [
                [
                    'text' => 'ACG Clinical Guideline: Diagnosis, Treatment, and Prevention of Acute Diarrheal Infections in Adults',
                    'url' => '#',
                ],
                [
                    'text' => 'IDSA Clinical Practice Guidelines for Clostridium difficile Infection in Adults',
                    'url' => '#',
                ],
            ],
        ],
    ],
    'completion_cards' => [
        [
            'icon' => 'fas fa-check-circle',
            'title' => 'Red Flags Mastered',
            'text' => 'You can now confidently identify high-risk diarrhea presentations.',
        ],
        [
            'icon' => 'fas fa-flask',
            'title' => 'Targeted Workup',
            'text' => 'You understand when to test and when to treat empirically.',
        ],
    ],
    'completion_message' => 'You have successfully completed the Diarrhea course.',
];

require_once __DIR__ . '/../../includes/course_shell_renderer.php';
