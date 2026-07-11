<?php
/** @note PHP 8.4+ runtime target (EduBasic modernization) */
$jaundiceSlides = [
    [
        'nav_title' => 'First Look',
        'title_html' => '<i class="fas fa-triangle-exclamation text-amber-100"></i> Jaundice Is A Sign, Not A Diagnosis',
        'subtitle' => 'The first ED question is whether this is obstructive, hepatocellular, hemolytic, septic, or liver-failure physiology',
        'heading_html' => '<i class="fas fa-stopwatch"></i> The dangerous jaundiced patient declares themselves through physiology',
        'content_html' => 'Jaundice becomes an emergency when it travels with fever, hypotension, encephalopathy, GI bleeding, severe abdominal pain, coagulopathy, or rapidly worsening liver tests. The bedside job is to recognize whether the problem is biliary obstruction with infection, acute liver failure, severe hepatocellular injury, hemolysis, or decompensated cirrhosis. Yellow eyes alone do not define the urgency; the patient’s physiology does.',
        'extra_html' => <<<'HTML'
<div class="grid-3 mt-6">
    <div class="icon-card">
        <i class="fas fa-bacterium"></i>
        <h3>Septic / Obstructed</h3>
        <p>Fever, RUQ pain, hypotension, or confusion with jaundice should trigger cholangitis thinking fast.</p>
    </div>
    <div class="icon-card">
        <i class="fas fa-brain"></i>
        <h3>Liver Failure</h3>
        <p>Jaundice plus encephalopathy and coagulopathy is an ICU and hepatology-level problem.</p>
    </div>
    <div class="icon-card">
        <i class="fas fa-droplet"></i>
        <h3>Hemolysis / Benign Paths</h3>
        <p>Some jaundice is unconjugated and non-obstructive, but the ED still has to prove the safer pathway.</p>
    </div>
</div>
HTML,
        'flashcards' => [
            [
                'tone' => 'primary',
                'front_eyebrow' => 'Recall',
                'front_title' => 'First Look',
                'front_body' => 'Can a stable-looking jaundiced patient still be high risk?',
                'back_eyebrow' => 'Pearl',
                'back_title' => 'Remember',
                'back_body' => 'A stable-appearing jaundiced patient can still be evolving into cholangitis or liver failure, so vitals and mental status matter as much as bilirubin.',
            ],
        ],
        'pearl' => 'A stable-appearing jaundiced patient can still be evolving into cholangitis or liver failure, so vitals and mental status matter as much as bilirubin.',
    ],
    [
        'nav_title' => 'Bilirubin Pathway',
        'title_html' => '<i class="fas fa-route text-amber-100"></i> Click Through The Bilirubin Pathway',
        'subtitle' => 'The old high-yield teaching model still works: follow bilirubin step by step and the jaundice pattern gets easier fast',
        'heading_html' => '<i class="fas fa-hand-pointer"></i> Tap each step to see what fails, what the patient looks like, and what clues appear in urine or stool',
        'content_html' => 'A good jaundice workup starts by understanding where bilirubin is being produced, conjugated, moved, and eliminated. When we know which step has failed, we can explain indirect versus direct bilirubin, dark urine, pale stools, neonatal danger, and why obstruction behaves so differently from hemolysis.',
        'extra_html' => <<<'HTML'
<section class="jaundice-interactive-block">
    <div class="jaundice-pathway-grid">
        <button type="button" class="jaundice-pathway-card" data-jaundice-path="rbc" data-on-click="showJaundiceBilirubinDetail('rbc')">
            <span class="jaundice-pathway-card__eyebrow">Step 1</span>
            <i class="fas fa-droplet"></i>
            <h3>RBC Breakdown</h3>
            <p>Heme turns into unconjugated bilirubin before the liver ever sees it.</p>
        </button>
        <button type="button" class="jaundice-pathway-card" data-jaundice-path="liver" data-on-click="showJaundiceBilirubinDetail('liver')">
            <span class="jaundice-pathway-card__eyebrow">Step 2</span>
            <i class="fas fa-liver"></i>
            <h3>Liver Conjugation</h3>
            <p>UGT1A1 makes bilirubin water-soluble and changes the differential completely.</p>
        </button>
        <button type="button" class="jaundice-pathway-card" data-jaundice-path="bile" data-on-click="showJaundiceBilirubinDetail('bile')">
            <span class="jaundice-pathway-card__eyebrow">Step 3</span>
            <i class="fas fa-diagram-project"></i>
            <h3>Bile Flow</h3>
            <p>Blocked ducts turn a drainage pathway into a sepsis and source-control problem.</p>
        </button>
        <button type="button" class="jaundice-pathway-card" data-jaundice-path="elimination" data-on-click="showJaundiceBilirubinDetail('elimination')">
            <span class="jaundice-pathway-card__eyebrow">Step 4</span>
            <i class="fas fa-toilet"></i>
            <h3>Gut + Elimination</h3>
            <p>Urine and stool color are bedside clues to whether bilirubin is reaching the gut.</p>
        </button>
    </div>
    <div id="jaundice-bilirubin-detail" class="jaundice-detail-panel" aria-live="polite">
        <div class="jaundice-detail-panel__placeholder">
            <i class="fas fa-lightbulb"></i>
            <div>
                <h3>Choose a bilirubin step</h3>
                <p>Use the pathway to connect physiology with what the patient, urine, stool, and lab pattern are telling you.</p>
            </div>
        </div>
    </div>
</section>
HTML,
        'flashcards' => [
            [
                'tone' => 'info',
                'front_eyebrow' => 'Recall',
                'front_title' => 'Bilirubin Pathway',
                'front_body' => 'Why learn the bilirubin pathway instead of memorizing lists?',
                'back_eyebrow' => 'Pearl',
                'back_title' => 'Remember',
                'back_body' => 'If the learner understands where bilirubin is failing in the pathway, they stop memorizing jaundice and start reasoning through it.',
            ],
        ],
        'pearl' => 'If the learner understands where bilirubin is failing in the pathway, they stop memorizing jaundice and start reasoning through it.',
    ],
    [
        'nav_title' => 'Bilirubin Split',
        'title_html' => '<i class="fas fa-scale-balanced text-yellow-100"></i> Start By Splitting The Bilirubin Pattern',
        'subtitle' => 'Unconjugated and conjugated hyperbilirubinemia point the workup in very different directions',
        'heading_html' => '<i class="fas fa-filter"></i> Bilirubin fractionation is one of the fastest ways to narrow the differential',
        'content_html' => 'Unconjugated hyperbilirubinemia suggests increased production or impaired conjugation, such as hemolysis or Gilbert syndrome. Conjugated bilirubin elevation points more toward hepatocellular disease or cholestasis. The rest of the liver chemistries refine the pattern: AST and ALT dominance suggest hepatocellular injury, while alkaline phosphatase dominance suggests cholestasis or obstruction.',
        'extra_html' => <<<'HTML'
<div class="grid-2 mt-6">
    <div class="card">
        <h3 style="font-weight: 700; margin-bottom: 0.75rem;">Unconjugated Pattern</h3>
        <ul class="space-y-2">
            <li>Hemolysis or ineffective erythropoiesis</li>
            <li>Gilbert syndrome or impaired conjugation states</li>
            <li>Often less likely to reflect a blocked bile duct</li>
        </ul>
    </div>
    <div class="card">
        <h3 style="font-weight: 700; margin-bottom: 0.75rem;">Conjugated Pattern</h3>
        <ul class="space-y-2">
            <li>Hepatocellular injury or cholestasis</li>
            <li>Biliary obstruction, hepatitis, drug injury, or infiltrative disease</li>
            <li>Usually the pattern that drives RUQ imaging and urgent escalation</li>
        </ul>
    </div>
</div>
HTML,
        'flashcards' => [
            [
                'tone' => 'primary',
                'front_eyebrow' => 'Pattern clue',
                'front_title' => 'Predominantly unconjugated bilirubin',
                'front_body' => 'What broad mechanism family should jump up the list first?',
                'back_eyebrow' => 'Answer',
                'back_title' => 'Hemolysis or impaired conjugation',
                'back_body' => 'Purely unconjugated patterns usually do not behave like mechanical obstruction.',
            ],
        ],
        'pearl' => 'Fractionated bilirubin plus AST/ALT/ALP pattern recognition turns jaundice from a vague symptom into a useful map.',
    ],
    [
        'nav_title' => 'Pattern Sorter',
        'title_html' => '<i class="fas fa-sitemap text-green-100"></i> Pattern Sorter: Indirect, Hepatic, Or Cholestatic?',
        'subtitle' => 'Bring back the old classification logic, but make it more clinically useful for the ED',
        'heading_html' => '<i class="fas fa-filter-circle-dollar"></i> Tap the pattern that fits and see the matching clues, risks, and first test pathway',
        'content_html' => 'Direct versus indirect bilirubin is only the first split. The next move is to decide whether this behaves like pre-hepatic/hemolytic disease, hepatocellular injury, or cholestatic obstruction. That decision changes which labs matter most, which imaging comes first, and how quickly you escalate.',
        'extra_html' => <<<'HTML'
<section class="jaundice-interactive-block">
    <div class="jaundice-pattern-grid">
        <button type="button" class="jaundice-pattern-card jaundice-pattern-card--indirect" data-jaundice-pattern="indirect" data-on-click="showJaundicePatternDetail('indirect')">
            <span class="jaundice-pattern-card__eyebrow">Indirect first</span>
            <h3>Hemolytic / Impaired Conjugation</h3>
            <p>Think hemolysis, ineffective erythropoiesis, or Gilbert-type pathways before you chase the bile duct.</p>
        </button>
        <button type="button" class="jaundice-pattern-card jaundice-pattern-card--hepatic" data-jaundice-pattern="hepatic" data-on-click="showJaundicePatternDetail('hepatic')">
            <span class="jaundice-pattern-card__eyebrow">AST / ALT dominant</span>
            <h3>Hepatocellular Injury</h3>
            <p>Viral, toxic, ischemic, alcohol-related, autoimmune, or liver-failure physiology lives here.</p>
        </button>
        <button type="button" class="jaundice-pattern-card jaundice-pattern-card--cholestatic" data-jaundice-pattern="cholestatic" data-on-click="showJaundicePatternDetail('cholestatic')">
            <span class="jaundice-pattern-card__eyebrow">Direct + ALP pattern</span>
            <h3>Cholestatic / Obstructive</h3>
            <p>Obstruction, cholangitis, malignancy, and intrahepatic cholestasis drive imaging and drainage decisions.</p>
        </button>
    </div>
    <div id="jaundice-pattern-detail" class="jaundice-detail-panel jaundice-detail-panel--compact" aria-live="polite">
        <div class="jaundice-detail-panel__placeholder">
            <i class="fas fa-scale-balanced"></i>
            <div>
                <h3>Select a jaundice pattern</h3>
                <p>This is the practical branch point that decides whether you order hemolysis labs, focus on hepatocellular injury, or go straight toward RUQ imaging.</p>
            </div>
        </div>
    </div>
</section>
HTML,
        'flashcards' => [
            [
                'tone' => 'warning',
                'front_eyebrow' => 'Recall',
                'front_title' => 'Pattern Sorter',
                'front_body' => 'What does the right jaundice pattern split save you from?',
                'back_eyebrow' => 'Pearl',
                'back_title' => 'Remember',
                'back_body' => 'The right pattern split saves time, avoids the wrong imaging first, and makes the dangerous jaundice pathways stand out earlier.',
            ],
        ],
        'pearl' => 'The right pattern split saves time, avoids the wrong imaging first, and makes the dangerous jaundice pathways stand out earlier.',
    ],
    [
        'nav_title' => 'History and Exam',
        'title_html' => '<i class="fas fa-clipboard-list text-emerald-100"></i> Focused History And Exam',
        'subtitle' => 'Timing, pain pattern, stool and urine color, infection clues, alcohol, toxins, and liver-failure signs drive the next move',
        'heading_html' => '<i class="fas fa-stethoscope"></i> Jaundice history should answer whether this is obstructive, inflammatory, toxic, or decompensating',
        'content_html' => 'A focused jaundice history asks about fever, RUQ pain, pale stools, dark urine, pruritus, alcohol, acetaminophen, supplements, viral exposures, weight loss, prior gallstones, and chronic liver disease. The exam should look for hypotension, confusion, asterixis, jaundice severity, RUQ tenderness, hepatomegaly, ascites, bruising, GI bleeding, and stigmata of cirrhosis. The question is not simply “why are they yellow?” but “which failure mode is showing up?”',
        'extra_html' => <<<'HTML'
<div class="grid-2 mt-6">
    <div class="card">
        <h3 style="font-weight: 700; margin-bottom: 0.75rem;">History That Changes The Path</h3>
        <ul class="space-y-2">
            <li>Fever and RUQ pain: cholangitis or acute biliary infection</li>
            <li>Pale stools, dark urine, pruritus: cholestatic or obstructive pattern</li>
            <li>Alcohol, acetaminophen, supplements, or new medications: toxic injury</li>
            <li>Weight loss or painless jaundice: malignant obstruction until proven otherwise</li>
        </ul>
    </div>
    <div class="card">
        <h3 style="font-weight: 700; margin-bottom: 0.75rem;">Exam Priorities</h3>
        <ul class="space-y-2">
            <li>Mental status, asterixis, and bleeding risk</li>
            <li>RUQ tenderness, hepatomegaly, ascites, and peritonitis</li>
            <li>Signs of shock, sepsis, or ACLF physiology</li>
            <li>Chronic liver disease stigmata versus abrupt first presentation</li>
        </ul>
    </div>
</div>
HTML,
        'flashcards' => [
            [
                'tone' => 'success',
                'front_eyebrow' => 'Recall',
                'front_title' => 'History and Exam',
                'front_body' => 'Which targeted questions sharpen the jaundice workup?',
                'back_eyebrow' => 'Pearl',
                'back_title' => 'Remember',
                'back_body' => 'The jaundice workup becomes sharper when stool color, urine color, fever, pain, and mental status are asked on purpose.',
            ],
        ],
        'pearl' => 'The jaundice workup becomes sharper when stool color, urine color, fever, pain, and mental status are asked on purpose.',
    ],
    [
        'nav_title' => 'Labs',
        'title_html' => '<i class="fas fa-vials text-blue-100"></i> Labs Define The Pattern And The Threat',
        'subtitle' => 'Bilirubin, AST/ALT, ALP, INR, albumin, CBC, and creatinine tell you whether this is obstruction, inflammation, or failure',
        'heading_html' => '<i class="fas fa-magnifying-glass-chart"></i> The key lab question is not “are they abnormal?” but “what pattern do they form?”',
        'content_html' => 'Baseline ED labs usually include fractionated bilirubin, AST, ALT, alkaline phosphatase, albumin, INR, CBC, renal function, and often lipase or hepatitis testing when the story fits. INR and mental status deserve special attention because acute liver failure is defined by acute liver injury with coagulopathy and encephalopathy in a patient without preexisting cirrhosis. Creatinine and lactate help expose systemic deterioration, especially in sepsis, cholangitis, or ACLF.',
        'extra_html' => <<<'HTML'
<div class="grid-3 mt-6">
    <div class="card" style="border-top: 4px solid var(--warning);">
        <h3 style="font-weight: 700; margin-bottom: 0.75rem;">Hepatocellular</h3>
        <p style="margin: 0;">AST and ALT predominate over alkaline phosphatase.</p>
    </div>
    <div class="card" style="border-top: 4px solid var(--info);">
        <h3 style="font-weight: 700; margin-bottom: 0.75rem;">Cholestatic</h3>
        <p style="margin: 0;">Alkaline phosphatase and direct bilirubin dominate the picture.</p>
    </div>
    <div class="card" style="border-top: 4px solid var(--danger);">
        <h3 style="font-weight: 700; margin-bottom: 0.75rem;">Failure Pattern</h3>
        <p style="margin: 0;">INR elevation, encephalopathy, lactate rise, renal injury, or hypoglycemia signal a sicker liver patient immediately.</p>
    </div>
</div>
HTML,
        'micro_check' => [
            'tone' => 'danger',
            'eyebrow' => 'Failure check',
            'title' => 'Quick Acute Liver Failure Signal',
            'prompt' => 'Which jaundiced patient should trigger acute liver failure thinking right now?',
            'options' => [
                'A' => 'Mild isolated bilirubin elevation with normal mentation and normal INR',
                'B' => 'Jaundice with confusion and significant INR elevation without known cirrhosis',
                'C' => 'Chronic pruritus with stable vitals only',
                'D' => 'Resolved scleral icterus after fasting',
            ],
            'answer' => 'B',
            'explanation' => 'Acute liver failure is defined by acute liver injury with coagulopathy and clinically apparent encephalopathy in a patient without preexisting cirrhosis.',
            'success_message' => 'Correct. Encephalopathy plus coagulopathy changes the whole level of care.',
            'failure_message' => 'Think about the patient whose liver dysfunction has already reached the brain and the clotting system.',
        ],
        'flashcards' => [
            [
                'tone' => 'primary',
                'front_eyebrow' => 'Recall',
                'front_title' => 'Labs',
                'front_body' => 'Which jaundice lab matters most when the patient is sleepy or confused?',
                'back_eyebrow' => 'Pearl',
                'back_title' => 'Remember',
                'back_body' => 'The most important jaundice lab may be the INR when the patient is getting sleepy or confused.',
            ],
        ],
        'pearl' => 'The most important jaundice lab may be the INR when the patient is getting sleepy or confused.',
    ],
    [
        'nav_title' => 'Imaging',
        'title_html' => '<i class="fas fa-camera text-cyan-100"></i> Use Imaging To Sort Mechanical From Nonmechanical Disease',
        'subtitle' => 'Ultrasound is usually first, then CT or MRCP clarifies the level and cause when obstruction is suspected',
        'heading_html' => '<i class="fas fa-wave-square"></i> Imaging should answer whether there is a drainable problem',
        'content_html' => 'Imaging in jaundice starts by deciding how likely mechanical obstruction is. Ultrasound is commonly the first-line study because it can detect ductal dilation, gallstones, gallbladder pathology, and gross biliary obstruction quickly. When obstruction remains likely or the cause is unclear, CT or MRCP often clarifies the level of blockage, mass effect, or alternate diagnosis. Imaging is also shaped by whether the patient has painful jaundice, painless jaundice, or a nonmechanical pattern.',
        'extra_html' => <<<'HTML'
<div class="grid-2 mt-6">
    <div class="card">
        <h3 style="font-weight: 700; margin-bottom: 0.75rem;">Often First</h3>
        <ul class="space-y-2">
            <li>RUQ ultrasound for ductal dilation, gallstones, and biliary anatomy clues</li>
            <li>Fast and useful when obstruction is on the table</li>
            <li>Helpful for painful jaundice pathways</li>
        </ul>
    </div>
    <div class="card">
        <h3 style="font-weight: 700; margin-bottom: 0.75rem;">Then Clarify</h3>
        <ul class="space-y-2">
            <li>CT when broader abdominal pathology or malignancy is in play</li>
            <li>MRCP when ductal mapping matters and the patient is stable enough</li>
            <li>ERCP is primarily therapeutic, not the default diagnostic first step</li>
        </ul>
    </div>
</div>
HTML,
        'flashcards' => [
            [
                'tone' => 'info',
                'front_eyebrow' => 'Imaging pearl',
                'front_title' => 'First-line study in suspected obstructive jaundice',
                'front_body' => 'What study usually starts the imaging pathway?',
                'back_eyebrow' => 'Answer',
                'back_title' => 'Right upper quadrant ultrasound',
                'back_body' => 'Ultrasound is usually the first-line imaging study to look for biliary obstruction and gallstone disease.',
            ],
        ],
        'pearl' => 'The main imaging question in jaundice is simple: do we have a blocked system that someone needs to drain?',
    ],
    [
        'nav_title' => 'Cholangitis',
        'title_html' => '<i class="fas fa-bolt text-orange-100"></i> Ascending Cholangitis Is A Drainage Problem With Sepsis Risk',
        'subtitle' => 'Recognize the septic obstructive patient early and coordinate antibiotics plus source control',
        'heading_html' => '<i class="fas fa-fire"></i> Jaundice plus infection physiology should make us move faster, not slower',
        'content_html' => 'Acute cholangitis is biliary infection on top of obstruction and can deteriorate rapidly into shock and organ failure. The classic teaching triads help, but the practical ED approach is to combine systemic inflammation, cholestatic labs or jaundice, and imaging or clinical evidence of obstruction. Early resuscitation, antibiotics, and timely biliary drainage planning are core management steps. The sicker the patient is, the more urgent the decompression conversation becomes.',
        'extra_html' => <<<'HTML'
<div class="grid-3 mt-6">
    <div class="card" style="border-top: 4px solid var(--danger);">
        <h3 style="font-weight: 700; margin-bottom: 0.75rem;">Charcot Pattern</h3>
        <p style="margin: 0;">Fever, RUQ pain, and jaundice remain a high-yield bedside clue.</p>
    </div>
    <div class="card" style="border-top: 4px solid var(--warning);">
        <h3 style="font-weight: 700; margin-bottom: 0.75rem;">Systemic Severity</h3>
        <p style="margin: 0;">Hypotension, confusion, AKI, or lactate rise should make the team think about severe infection and urgent drainage.</p>
    </div>
    <div class="card" style="border-top: 4px solid var(--success);">
        <h3 style="font-weight: 700; margin-bottom: 0.75rem;">Management Bundle</h3>
        <p style="margin: 0;">Fluids, antibiotics, cultures when feasible, and rapid GI or surgical coordination for biliary decompression.</p>
    </div>
</div>
HTML,
        'micro_check' => [
            'tone' => 'warning',
            'eyebrow' => 'Pattern check',
            'title' => 'Quick Cholangitis Trigger',
            'prompt' => 'Which jaundiced patient should push ascending cholangitis high on the ED differential?',
            'options' => [
                'A' => 'Painless scleral icterus alone for months',
                'B' => 'Jaundice with fever, RUQ pain, and systemic illness',
                'C' => 'Isolated unconjugated bilirubin in a well patient',
                'D' => 'Yellow skin from carotene-rich diet',
            ],
            'answer' => 'B',
            'explanation' => 'Fever, RUQ pain, jaundice, and systemic illness fit the high-risk biliary infection pattern.',
            'success_message' => 'Correct. That patient needs sepsis-minded biliary escalation.',
            'failure_message' => 'Look for the jaundiced patient who also has infection physiology and RUQ pain.',
        ],
        'flashcards' => [
            [
                'tone' => 'info',
                'front_eyebrow' => 'Recall',
                'front_title' => 'Cholangitis',
                'front_body' => 'Is cholangitis mainly a lab problem or a source-control problem?',
                'back_eyebrow' => 'Pearl',
                'back_title' => 'Remember',
                'back_body' => 'Cholangitis is not just a liver-test problem; it is a source-control problem.',
            ],
        ],
        'pearl' => 'Cholangitis is not just a liver-test problem; it is a source-control problem.',
    ],
    [
        'nav_title' => 'Hepatic Injury',
        'title_html' => '<i class="fas fa-liver text-rose-100"></i> Hepatocellular Injury And Acute Liver Failure',
        'subtitle' => 'Acetaminophen, viral hepatitis, ischemia, drug injury, and alcohol all belong in the acute jaundice differential',
        'heading_html' => '<i class="fas fa-shield-heart"></i> The failing liver patient needs antidote thinking, transfer thinking, and ICU thinking early',
        'content_html' => 'Not all jaundice is obstructive. Acute hepatocellular injury can come from acetaminophen toxicity, viral hepatitis, ischemic hepatitis, alcohol-related hepatitis, autoimmune disease, or drug-induced liver injury. The patient crosses into acute liver failure when encephalopathy and coagulopathy appear without known cirrhosis. These patients often need ICU-level monitoring, rapid hepatology involvement, broad etiologic testing, and transfer discussion when transplant-level care may be needed.',
        'extra_html' => <<<'HTML'
<div class="grid-2 mt-6">
    <div class="card" style="border-left: 4px solid var(--warning);">
        <h3 style="font-weight: 700; margin-bottom: 0.75rem;">Hepatocellular Clues</h3>
        <ul class="space-y-2">
            <li>AST and ALT much higher than alkaline phosphatase</li>
            <li>Medication, supplement, toxin, viral, or ischemic history</li>
            <li>RUQ pain may be present, but ductal dilation may be absent</li>
        </ul>
    </div>
    <div class="card" style="border-left: 4px solid var(--danger);">
        <h3 style="font-weight: 700; margin-bottom: 0.75rem;">Escalation Clues</h3>
        <ul class="space-y-2">
            <li>Confusion, asterixis, rising INR, hypoglycemia, or lactate elevation</li>
            <li>Renal injury, severe acidosis, or hemodynamic instability</li>
            <li>Need for antidote therapy, ICU care, or transfer to a liver center</li>
        </ul>
    </div>
</div>
HTML,
        'pearl' => 'When jaundice comes with encephalopathy and INR elevation, the workup has moved beyond routine gastroenterology.',
    ],
    [
        'nav_title' => 'Disposition',
        'title_html' => '<i class="fas fa-door-open text-indigo-100"></i> Safe Disposition Depends On Physiology And Cause',
        'subtitle' => 'Many jaundiced patients need observation, admission, or specialty intervention even when they do not look dramatic at triage',
        'heading_html' => '<i class="fas fa-clipboard-check"></i> A normal blood pressure does not make jaundice low risk by itself',
        'content_html' => 'Admission or urgent transfer is common in jaundice when the patient has cholangitis, acute liver failure, significant coagulopathy, worsening renal function, GI bleeding, severe pain, sepsis, or unresolved obstruction. Observation may fit a partially clarified but still symptomatic patient who needs repeat labs, imaging, or consult input. Discharge belongs mainly to well-appearing patients with a benign or clearly explained low-risk pathway, preserved synthetic function, no infection or failure signs, and reliable follow-up.',
        'extra_html' => <<<'HTML'
<div class="grid-2 mt-6">
    <div class="card" style="border-left: 4px solid var(--success);">
        <h3 style="font-weight: 700; margin-bottom: 0.75rem;">Safer Discharge Pattern</h3>
        <ul class="space-y-2">
            <li>Stable vitals and mental status</li>
            <li>No cholangitis, acute liver failure, or severe obstruction concern</li>
            <li>Preserved synthetic function and a believable low-risk diagnosis</li>
            <li>Reliable follow-up with clear return precautions</li>
        </ul>
    </div>
    <div class="card" style="border-left: 4px solid var(--danger);">
        <h3 style="font-weight: 700; margin-bottom: 0.75rem;">Admit / Transfer</h3>
        <ul class="space-y-2">
            <li>Cholangitis, acute liver failure, or GI bleeding</li>
            <li>Marked coagulopathy, renal injury, or encephalopathy</li>
            <li>Ongoing biliary obstruction needing intervention</li>
            <li>Diagnostic uncertainty in a sick or worsening patient</li>
        </ul>
    </div>
</div>
HTML,
        'pearl' => 'Jaundice is safest to discharge only when the team can explain both the pattern and why the dangerous pathways are not active.',
    ],
];

$quizData = [
    [
        'q' => 'Which classic symptom cluster should push ascending cholangitis high on the ED differential?',
        'opts' => [
            'A' => 'Fever, RUQ pain, and jaundice',
            'B' => 'Jaundice with isolated itching only',
            'C' => 'Painless scleral icterus after fasting',
            'D' => 'Unconjugated bilirubin elevation without symptoms',
        ],
        'ans' => 'A',
        'exp' => 'Fever, RUQ pain, and jaundice are the classic Charcot-pattern clue for ascending cholangitis.',
    ],
    [
        'q' => 'Predominantly unconjugated hyperbilirubinemia most strongly suggests which broad mechanism family?',
        'opts' => [
            'A' => 'Mechanical common bile duct obstruction only',
            'B' => 'Hemolysis or impaired bilirubin conjugation',
            'C' => 'Septic shock only',
            'D' => 'Pancreatic head mass only',
        ],
        'ans' => 'B',
        'exp' => 'Unconjugated patterns point toward increased production or impaired conjugation rather than classic obstructive cholestasis.',
    ],
    [
        'q' => 'What imaging study is usually first-line when obstructive jaundice is suspected?',
        'opts' => [
            'A' => 'Right upper quadrant ultrasound',
            'B' => 'Head CT',
            'C' => 'Plain chest radiograph only',
            'D' => 'No imaging is needed',
        ],
        'ans' => 'A',
        'exp' => 'Ultrasound is usually the first imaging study to evaluate biliary obstruction and gallstone-related disease.',
    ],
    [
        'q' => 'Which combination should trigger acute liver failure thinking in a jaundiced patient without known cirrhosis?',
        'opts' => [
            'A' => 'Normal mentation and normal INR',
            'B' => 'Confusion with significant INR elevation',
            'C' => 'Mild pruritus alone',
            'D' => 'Stable dark urine for months',
        ],
        'ans' => 'B',
        'exp' => 'Acute liver failure is defined by acute liver injury plus coagulopathy and clinically apparent encephalopathy in someone without preexisting cirrhosis.',
    ],
    [
        'q' => 'Which jaundiced patient is the safest discharge candidate from the ED?',
        'opts' => [
            'A' => 'A patient with fever, hypotension, and RUQ pain',
            'B' => 'A patient with confusion and rising INR',
            'C' => 'A stable patient with a clearly explained low-risk pattern, preserved synthetic function, and reliable follow-up',
            'D' => 'A patient with ongoing GI bleeding',
        ],
        'ans' => 'C',
        'exp' => 'Discharge is safest only when the patient is stable, the cause is low risk or clarified, synthetic function is preserved, and follow-up is reliable.',
    ],
];

$jaundiceInteractiveStyle = <<<'CSS'
.jaundice-interactive-block {
    margin-top: 1.5rem;
}

.jaundice-pathway-grid,
.jaundice-pattern-grid {
    display: grid;
    gap: 1rem;
    margin-top: 1.25rem;
}

.jaundice-pathway-grid {
    grid-template-columns: repeat(4, minmax(0, 1fr));
}

.jaundice-pattern-grid {
    grid-template-columns: repeat(3, minmax(0, 1fr));
}

.jaundice-pathway-card,
.jaundice-pattern-card {
    position: relative;
    overflow: hidden;
    width: 100%;
    text-align: left;
    border: 1px solid rgba(148, 163, 184, 0.18);
    border-radius: 24px;
    padding: 1.15rem 1.15rem 1.25rem;
    background: linear-gradient(180deg, rgba(255, 255, 255, 0.98), rgba(255, 251, 235, 0.95));
    box-shadow: 0 20px 52px rgba(15, 23, 42, 0.08);
    transition: transform 180ms ease, box-shadow 180ms ease, border-color 180ms ease;
}

.jaundice-pathway-card::before,
.jaundice-pattern-card::before {
    content: "";
    position: absolute;
    inset: auto -18% -46% auto;
    width: 132px;
    height: 132px;
    border-radius: 999px;
    background: radial-gradient(circle, rgba(255, 255, 255, 0.86), rgba(255, 255, 255, 0));
    pointer-events: none;
}

.jaundice-pathway-card:hover,
.jaundice-pathway-card:focus-visible,
.jaundice-pathway-card.is-active,
.jaundice-pattern-card:hover,
.jaundice-pattern-card:focus-visible,
.jaundice-pattern-card.is-active {
    transform: translateY(-4px);
    border-color: rgba(180, 83, 9, 0.42);
    box-shadow: 0 22px 48px rgba(180, 83, 9, 0.18);
}

.jaundice-pathway-card.is-active,
.jaundice-pattern-card.is-active {
    background: linear-gradient(180deg, rgba(255, 251, 235, 1), rgba(240, 253, 244, 0.95));
}

.jaundice-pathway-card__eyebrow,
.jaundice-pattern-card__eyebrow {
    display: inline-flex;
    align-items: center;
    padding: 0.32rem 0.72rem;
    border-radius: 999px;
    font-size: 0.76rem;
    font-weight: 700;
    letter-spacing: 0.08em;
    text-transform: uppercase;
    color: #0f172a;
    background: rgba(255, 255, 255, 0.76);
    border: 1px solid rgba(148, 163, 184, 0.2);
    margin-bottom: 0.8rem;
}

.jaundice-pathway-card i {
    display: block;
    font-size: 1.55rem;
    margin-bottom: 0.85rem;
    color: var(--primary);
}

.jaundice-pathway-card h3,
.jaundice-pattern-card h3 {
    margin: 0 0 0.45rem;
    font-weight: 700;
    color: #0f172a;
}

.jaundice-pathway-card p,
.jaundice-pattern-card p {
    margin: 0;
    color: #475569;
    line-height: 1.58;
}

.jaundice-pattern-card--indirect {
    background: linear-gradient(180deg, rgba(239, 246, 255, 0.98), rgba(255, 251, 235, 0.94));
}

.jaundice-pattern-card--hepatic {
    background: linear-gradient(180deg, rgba(255, 251, 235, 0.98), rgba(254, 242, 242, 0.94));
}

.jaundice-pattern-card--cholestatic {
    background: linear-gradient(180deg, rgba(240, 253, 244, 0.98), rgba(248, 250, 252, 0.95));
}

.jaundice-detail-panel {
    margin-top: 1.2rem;
    padding: 1.35rem;
    border-radius: 24px;
    border: 1px solid rgba(148, 163, 184, 0.18);
    background: linear-gradient(180deg, rgba(255, 255, 255, 0.98), rgba(248, 250, 252, 0.96));
    box-shadow: 0 20px 56px rgba(15, 23, 42, 0.1);
}

.jaundice-detail-panel--compact {
    padding-top: 1.15rem;
}

.jaundice-detail-panel__placeholder {
    display: grid;
    grid-template-columns: auto 1fr;
    gap: 1rem;
    align-items: center;
}

.jaundice-detail-panel__placeholder i {
    width: 54px;
    height: 54px;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    border-radius: 18px;
    font-size: 1.25rem;
    color: var(--primary);
    background: rgba(180, 83, 9, 0.12);
}

.jaundice-detail-panel__placeholder h3,
.jaundice-detail-panel__header h3 {
    margin: 0 0 0.38rem;
    color: #0f172a;
    font-weight: 700;
    font-size: 1.22rem;
}

.jaundice-detail-panel__placeholder p,
.jaundice-detail-panel__header p {
    margin: 0;
    color: #475569;
    line-height: 1.6;
}

.jaundice-detail-panel__header {
    margin-bottom: 1rem;
}

.jaundice-detail-panel__eyebrow {
    display: inline-block;
    margin-bottom: 0.55rem;
    font-size: 0.78rem;
    font-weight: 700;
    letter-spacing: 0.08em;
    text-transform: uppercase;
    color: var(--primary-dark);
}

.jaundice-detail-panel__tags {
    display: flex;
    flex-wrap: wrap;
    gap: 0.5rem;
    margin-top: 0.85rem;
}

.jaundice-detail-panel__tag {
    display: inline-flex;
    align-items: center;
    padding: 0.42rem 0.72rem;
    border-radius: 999px;
    font-size: 0.82rem;
    font-weight: 600;
    color: #0f172a;
    background: rgba(180, 83, 9, 0.12);
    border: 1px solid rgba(180, 83, 9, 0.18);
}

.jaundice-detail-panel__grid {
    display: grid;
    grid-template-columns: repeat(3, minmax(0, 1fr));
    gap: 0.9rem;
    margin-top: 1rem;
}

.jaundice-detail-panel__section {
    padding: 1rem;
    border-radius: 18px;
    background: rgba(248, 250, 252, 0.92);
    border: 1px solid rgba(148, 163, 184, 0.16);
}

.jaundice-detail-panel__section h4 {
    margin: 0 0 0.65rem;
    font-size: 0.95rem;
    font-weight: 700;
    color: #0f172a;
}

.jaundice-detail-panel__section ul {
    margin: 0;
    padding-left: 1.1rem;
    color: #334155;
    line-height: 1.64;
}

.jaundice-detail-panel__pearl {
    margin-top: 1rem;
    padding: 0.95rem 1rem;
    border-radius: 18px;
    background: rgba(22, 101, 52, 0.08);
    border: 1px solid rgba(22, 101, 52, 0.16);
    color: #14532d;
    line-height: 1.62;
}

.dark-mode .jaundice-pathway-card,
.dark-mode .jaundice-pattern-card,
.dark-mode .jaundice-detail-panel,
.dark-mode .jaundice-detail-panel__section {
    background: linear-gradient(180deg, rgba(15, 23, 42, 0.94), rgba(30, 41, 59, 0.94));
    border-color: rgba(148, 163, 184, 0.2);
    box-shadow: 0 22px 48px rgba(2, 6, 23, 0.34);
}

.dark-mode .jaundice-pathway-card.is-active,
.dark-mode .jaundice-pattern-card.is-active {
    background: linear-gradient(180deg, rgba(180, 83, 9, 0.18), rgba(30, 41, 59, 0.96));
}

.dark-mode .jaundice-pathway-card__eyebrow,
.dark-mode .jaundice-pattern-card__eyebrow,
.dark-mode .jaundice-detail-panel__tag {
    color: #f8fafc;
    background: rgba(15, 23, 42, 0.45);
    border-color: rgba(148, 163, 184, 0.22);
}

.dark-mode .jaundice-pathway-card h3,
.dark-mode .jaundice-pattern-card h3,
.dark-mode .jaundice-detail-panel__placeholder h3,
.dark-mode .jaundice-detail-panel__header h3,
.dark-mode .jaundice-detail-panel__section h4 {
    color: #f8fafc;
}

.dark-mode .jaundice-pathway-card p,
.dark-mode .jaundice-pattern-card p,
.dark-mode .jaundice-detail-panel__placeholder p,
.dark-mode .jaundice-detail-panel__header p,
.dark-mode .jaundice-detail-panel__section ul {
    color: #cbd5e1;
}

.dark-mode .jaundice-detail-panel__placeholder i {
    color: #fde68a;
    background: rgba(180, 83, 9, 0.18);
}

.dark-mode .jaundice-detail-panel__eyebrow {
    color: #fde68a;
}

.dark-mode .jaundice-detail-panel__pearl {
    background: rgba(22, 101, 52, 0.18);
    border-color: rgba(134, 239, 172, 0.16);
    color: #dcfce7;
}

@media (max-width: 900px) {
    .jaundice-pathway-grid,
    .jaundice-pattern-grid,
    .jaundice-detail-panel__grid {
        grid-template-columns: 1fr 1fr;
    }
}

@media (max-width: 640px) {
    .jaundice-pathway-grid,
    .jaundice-pattern-grid,
    .jaundice-detail-panel__grid {
        grid-template-columns: 1fr;
    }
}
CSS;

$jaundiceInteractiveScript = <<<'JS'
window.showJaundiceBilirubinDetail = function (step) {
    const detail = document.getElementById('jaundice-bilirubin-detail');
    const cards = document.querySelectorAll('[data-jaundice-path]');
    const content = {
        rbc: {
            eyebrow: 'Pre-hepatic step',
            title: 'RBC Breakdown And Unconjugated Bilirubin',
            summary: 'Before the liver does anything, heme is converted into unconjugated bilirubin. This is why hemolysis and ineffective erythropoiesis can cause jaundice without a blocked bile duct.',
            tags: ['Indirect bilirubin', 'Hemolysis labs', 'No dark urine by bilirubin alone'],
            clues: ['Reticulocytosis, elevated LDH, and low haptoglobin support hemolysis.', 'Large hematoma resorption or ineffective erythropoiesis can also push the indirect bilirubin up.', 'Purely indirect hyperbilirubinemia usually does not explain pale stools or cholestatic itch.'],
            risks: ['Massive hemolysis can still be dangerous even if the biliary tree is normal.', 'Neonates are vulnerable because unconjugated bilirubin can cross the blood-brain barrier.'],
            next: ['Order CBC, smear, LDH, reticulocyte count, and haptoglobin when hemolysis is plausible.', 'Do not jump straight to RUQ imaging unless the rest of the story points that way.'],
            pearl: 'Indirect bilirubin should make you think production or conjugation problems before obstruction.'
        },
        liver: {
            eyebrow: 'Hepatic step',
            title: 'Liver Conjugation Via UGT1A1',
            summary: 'Conjugation turns bilirubin water-soluble. When this step is weak or overwhelmed, indirect bilirubin rises without creating a classic obstructive picture.',
            tags: ['UGT1A1', 'Gilbert syndrome', 'Direct vs indirect'],
            clues: ['Gilbert syndrome often causes mild intermittent indirect bilirubin elevation with otherwise normal liver tests.', 'Crigler-Najjar is rare but explains severe impaired conjugation.', 'This step is a lab-pattern problem more than an imaging problem.'],
            risks: ['A well patient with mild intermittent indirect bilirubin is very different from a septic or coagulopathic jaundiced patient.', 'Do not overcall benign impaired conjugation as biliary obstruction.'],
            next: ['Confirm the bilirubin fraction and look at AST, ALT, ALP, INR, CBC, and symptoms together.', 'Reassure only after hemolysis and dangerous hepatic physiology have been reasonably excluded.'],
            pearl: 'Conjugation failure explains why some jaundice is real but still non-obstructive and lower risk.'
        },
        bile: {
            eyebrow: 'Post-hepatic step',
            title: 'Bile Flow And Biliary Obstruction',
            summary: 'Once bilirubin is conjugated, it should move into bile and into the gut. If that pathway is blocked, direct bilirubin refluxes back into blood and the patient starts to look cholestatic.',
            tags: ['Direct bilirubin', 'Dark urine', 'RUQ ultrasound'],
            clues: ['Direct hyperbilirubinemia with ALP elevation supports cholestatic or obstructive disease.', 'Dark urine and pale stools are strong bedside obstruction clues.', 'Painful jaundice suggests stones or infection; painless jaundice raises malignancy concern.'],
            risks: ['Obstructed bile ducts plus infection create cholangitis and a source-control emergency.', 'Painless progressive jaundice can reflect malignant obstruction.'],
            next: ['Use RUQ ultrasound first in most obstructive pathways.', 'Escalate quickly if fever, hypotension, confusion, or cholangitis physiology is present.'],
            pearl: 'Once direct bilirubin cannot drain, the workup shifts toward imaging, drainage, and sepsis risk.'
        },
        elimination: {
            eyebrow: 'Bedside clue step',
            title: 'Gut Conversion, Urine, And Stool Color',
            summary: 'When bilirubin reaches the gut, bacteria convert it into urobilinogen and stercobilin. When it does not, stool loses pigment and bilirubin spills into urine instead.',
            tags: ['Pale stools', 'Dark urine', 'Stool clue matters'],
            clues: ['Brown stool depends on bilirubin reaching the intestine.', 'Dark urine supports conjugated bilirubin getting filtered by the kidney.', 'Pale stools plus jaundice should keep obstruction or biliary atresia high on the list.'],
            risks: ['Conjugated neonatal jaundice with pale stools is never a benign “watch and wait” story.', 'Ignoring urine and stool color can delay diagnosis of real obstruction.'],
            next: ['Ask about stool and urine color deliberately in every jaundice history.', 'In infants, conjugated jaundice with pale stools demands urgent evaluation for biliary atresia.'],
            pearl: 'Urine and stool color are not trivia in jaundice; they are pathway clues.'
        }
    }[step];

    if (!detail || !content) return;

    cards.forEach((card) => {
        const active = card.dataset.jaundicePath === step;
        card.classList.toggle('is-active', active);
        card.setAttribute('aria-pressed', active ? 'true' : 'false');
    });

    const renderList = (items) => items.map((item) => `<li>${item}</li>`).join('');
    const renderTags = (items) => items.map((item) => `<span class="jaundice-detail-panel__tag">${item}</span>`).join('');

    detail.innerHTML = `
        <div class="jaundice-detail-panel__header">
            <span class="jaundice-detail-panel__eyebrow">${content.eyebrow}</span>
            <h3>${content.title}</h3>
            <p>${content.summary}</p>
            <div class="jaundice-detail-panel__tags">${renderTags(content.tags)}</div>
        </div>
        <div class="jaundice-detail-panel__grid">
            <div class="jaundice-detail-panel__section">
                <h4>What you should see</h4>
                <ul>${renderList(content.clues)}</ul>
            </div>
            <div class="jaundice-detail-panel__section">
                <h4>Why it matters</h4>
                <ul>${renderList(content.risks)}</ul>
            </div>
            <div class="jaundice-detail-panel__section">
                <h4>Best next move</h4>
                <ul>${renderList(content.next)}</ul>
            </div>
        </div>
        <div class="jaundice-detail-panel__pearl"><strong>Clinical pearl:</strong> ${content.pearl}</div>
    `;
};

window.showJaundicePatternDetail = function (pattern) {
    const detail = document.getElementById('jaundice-pattern-detail');
    const cards = document.querySelectorAll('[data-jaundice-pattern]');
    const content = {
        indirect: {
            eyebrow: 'Indirect dominant',
            title: 'Hemolytic / Impaired Conjugation Pattern',
            summary: 'Predominantly unconjugated bilirubin should make you think production or conjugation before mechanical obstruction.',
            tags: ['CBC + smear', 'LDH / haptoglobin', 'Gilbert pattern'],
            clues: ['Indirect bilirubin predominates.', 'CBC, reticulocytes, LDH, haptoglobin, and smear become high-yield early tests.', 'AST, ALT, and ALP may be normal or only minimally changed.'],
            risks: ['Severe hemolysis can still cause instability.', 'Neonates are a special danger zone because indirect bilirubin can affect the brain.'],
            next: ['Work up hemolysis and conjugation problems first.', 'Do not make obstruction your default unless the rest of the history supports it.'],
            pearl: 'Indirect jaundice is often a blood or conjugation problem before it is a bile-duct problem.'
        },
        hepatic: {
            eyebrow: 'AST / ALT led',
            title: 'Hepatocellular Pattern',
            summary: 'When AST and ALT dominate, think primary liver injury: viral, toxic, ischemic, alcohol-related, autoimmune, or acute liver failure.',
            tags: ['Medication review', 'INR matters', 'Acute liver failure check'],
            clues: ['AST and ALT rise more than ALP.', 'History of toxins, acetaminophen, alcohol, shock, viral exposure, or autoimmune disease becomes very important.', 'INR, glucose, lactate, and mentation change urgency fast.'],
            risks: ['Confusion plus INR elevation without known cirrhosis should trigger acute liver failure thinking.', 'These patients may need ICU-level care, antidote therapy, or transfer.'],
            next: ['Check synthetic function, mental status, glucose, renal function, and acetaminophen level when relevant.', 'Escalate early if the patient is encephalopathic or coagulopathic.'],
            pearl: 'The sick liver patient is identified by physiology and synthetic failure, not bilirubin alone.'
        },
        cholestatic: {
            eyebrow: 'Direct + ALP dominant',
            title: 'Cholestatic / Obstructive Pattern',
            summary: 'Direct bilirubin with a cholestatic enzyme pattern pushes the pathway toward obstruction, cholangitis, intrahepatic cholestasis, or malignancy.',
            tags: ['RUQ ultrasound', 'Drainage thinking', 'Charcot pattern'],
            clues: ['Direct bilirubin and ALP dominate the lab pattern.', 'Dark urine, pale stools, pruritus, fever, and RUQ pain help refine urgency.', 'Ultrasound is usually the first imaging step.'],
            risks: ['Cholangitis is a source-control emergency.', 'Painless progressive jaundice can signal malignant obstruction.'],
            next: ['Start with RUQ ultrasound in most obstructive pathways.', 'Move quickly toward antibiotics, consults, and drainage planning when infection physiology appears.'],
            pearl: 'The cholestatic pattern should make us ask whether there is a blocked system that someone needs to drain.'
        }
    }[pattern];

    if (!detail || !content) return;

    cards.forEach((card) => {
        const active = card.dataset.jaundicePattern === pattern;
        card.classList.toggle('is-active', active);
        card.setAttribute('aria-pressed', active ? 'true' : 'false');
    });

    const renderList = (items) => items.map((item) => `<li>${item}</li>`).join('');
    const renderTags = (items) => items.map((item) => `<span class="jaundice-detail-panel__tag">${item}</span>`).join('');

    detail.innerHTML = `
        <div class="jaundice-detail-panel__header">
            <span class="jaundice-detail-panel__eyebrow">${content.eyebrow}</span>
            <h3>${content.title}</h3>
            <p>${content.summary}</p>
            <div class="jaundice-detail-panel__tags">${renderTags(content.tags)}</div>
        </div>
        <div class="jaundice-detail-panel__grid">
            <div class="jaundice-detail-panel__section">
                <h4>Pattern clues</h4>
                <ul>${renderList(content.clues)}</ul>
            </div>
            <div class="jaundice-detail-panel__section">
                <h4>What makes it dangerous</h4>
                <ul>${renderList(content.risks)}</ul>
            </div>
            <div class="jaundice-detail-panel__section">
                <h4>ED next move</h4>
                <ul>${renderList(content.next)}</ul>
            </div>
        </div>
        <div class="jaundice-detail-panel__pearl"><strong>Clinical pearl:</strong> ${content.pearl}</div>
    `;
};
JS;

$courseConfig = [
    'title' => 'Jaundice',
    'subtitle' => 'Emergency Pattern Recognition, Obstruction Pathways, Liver Failure, and Safe Disposition',
    'author' => 'AAliMD',
    'year' => '2026',
    'theme' => 'theme-jaundice.css',
    'body_class' => 'course-shell--jaundice-interactive',
    'estimated_minutes' => 23,
    'inline_style' => $jaundiceInteractiveStyle,
    'inline_script' => $jaundiceInteractiveScript,
    'hero' => [
        'icon' => 'fas fa-liver',
        'section_icon' => 'fas fa-notes-medical',
        'headline' => 'A practical ED framework for turning jaundice into a fast, high-yield decision tree',
        'body_html' => 'This course focuses on emergency jaundice evaluation: bilirubin pattern recognition, history and exam clues, liver chemistry interpretation, obstruction imaging, cholangitis, acute liver failure, and safer observation, admission, and discharge decisions.',
        'stats' => [
            ['icon' => 'fas fa-book-open', 'title' => count($jaundiceSlides) . ' Learning Slides', 'text' => 'From bilirubin split to ICU-risk disposition'],
            ['icon' => 'fas fa-triangle-exclamation', 'title' => 'Red-Flag First', 'text' => 'Cholangitis, obstruction, liver failure, and septic physiology'],
            ['icon' => 'fas fa-clipboard-check', 'title' => count($quizData) . ' Quiz Questions', 'text' => 'Rapid retention check before completion'],
        ],
        'callout_icon' => 'fas fa-fire',
        'callout_title' => 'Core ED Theme',
        'callout_tone' => 'danger',
        'callout_body_html' => 'A jaundiced patient becomes high risk when the story points to a blocked infected biliary tree, a failing liver, or systemic deterioration. The job is to find which one fast.',
    ],
    'objectives' => [
        [
            'title' => 'Knowledge Goals',
            'icon' => 'fas fa-lightbulb',
            'tone' => 'warning',
            'items' => [
                'Separate unconjugated from conjugated patterns and relate them to the broader ED differential',
                'Recognize how cholestatic, hepatocellular, and liver-failure lab profiles change urgency and workup',
                'Identify the bedside clues that should push cholangitis, malignant obstruction, or acute liver failure to the top of the list',
            ],
        ],
        [
            'title' => 'Clinical Skills',
            'icon' => 'fas fa-hand-holding-medical',
            'tone' => 'success',
            'items' => [
                'Use focused history, exam, and lab interpretation to classify jaundice quickly in the ED',
                'Choose ultrasound, CT, MRCP, and therapeutic consult pathways more intentionally',
                'Escalate sepsis, biliary obstruction, coagulopathy, encephalopathy, and transfer-level liver patients early',
            ],
        ],
    ],
    'slides' => $jaundiceSlides,
    'summary' => [
        'core_points' => [
            'Jaundice is a sign that must be classified into obstructive, hepatocellular, hemolytic, or failure patterns',
            'Fractionated bilirubin plus AST/ALT/ALP and INR create the fastest ED map',
            'Ultrasound is commonly first-line when obstruction is suspected, but the real goal is deciding whether there is a drainable biliary problem',
            'Cholangitis and acute liver failure are the jaundice pathways that should rapidly change disposition and level of care',
        ],
        'pearl_points' => [
            'Fever plus RUQ pain plus jaundice should trigger biliary sepsis thinking',
            'Jaundice with encephalopathy and coagulopathy is an ICU-level liver problem',
            'Painless jaundice deserves malignancy thinking until proven otherwise',
            'Discharge should follow physiology, synthetic function, and diagnostic clarity, not bilirubin alone',
        ],
        'callout_html' => 'Use the quiz to lock in the bilirubin split, ultrasound-first obstruction pathway, cholangitis recognition, acute liver failure definition, and safe jaundice disposition.',
    ],
    'quiz' => $quizData,
    'references' => [
        [
            'title' => 'Evaluation And Imaging',
            'icon' => 'fas fa-camera',
            'tone' => 'primary',
            'items' => [
                [
                    'text' => 'ACG Clinical Guideline: Evaluation of Abnormal Liver Chemistries',
                    'url' => 'https://pubmed.ncbi.nlm.nih.gov/27995906/',
                ],
                [
                    'text' => 'ACR Appropriateness Criteria: Jaundice',
                    'url' => 'https://pubmed.ncbi.nlm.nih.gov/31054739/',
                ],
            ],
        ],
        [
            'title' => 'High-Risk Jaundice Pathways',
            'icon' => 'fas fa-triangle-exclamation',
            'tone' => 'warning',
            'items' => [
                [
                    'text' => 'Tokyo Guidelines 2018: Diagnostic Criteria and Severity Grading of Acute Cholangitis',
                    'url' => 'https://pubmed.ncbi.nlm.nih.gov/29032610/',
                ],
                [
                    'text' => 'Tokyo Guidelines 2018: Initial Management of Acute Biliary Infection and Flowchart for Acute Cholangitis',
                    'url' => 'https://pubmed.ncbi.nlm.nih.gov/28941329/',
                ],
                [
                    'text' => 'AASLD: Management of Acute Liver Failure',
                    'url' => 'https://www.aasld.org/practice-guidelines/management-acute-liver-failure',
                ],
            ],
        ],
    ],
    'completion_cards' => [
        [
            'icon' => 'fas fa-book-medical',
            'title' => 'Knowledge Acquired',
            'text' => 'You reinforced how to classify jaundice by bilirubin fraction, liver chemistry pattern, and ED risk profile.',
        ],
        [
            'icon' => 'fas fa-user-md',
            'title' => 'Clinical Skills',
            'text' => 'You improved your ability to recognize cholangitis, obstruction, hepatocellular injury, and acute liver failure early.',
        ],
        [
            'icon' => 'fas fa-award',
            'title' => 'Operational Readiness',
            'text' => 'You now have a stronger quick-reference framework for imaging, consult timing, and safer jaundice disposition decisions.',
        ],
    ],
    'completion_message' => 'You have successfully completed the Jaundice course.',
];

require_once __DIR__ . '/../../includes/course_shell_renderer.php';
