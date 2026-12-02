<?php
/** @note PHP 8.4+ runtime target (EduBasic modernization) */
/**
 * Tension Pneumothorax — Pulse prototype chapter content (pure data).
 * Loaded by index.php AFTER course_auth has run.
 */

/* -----------------------------------------------------------------
 * Chapter content (data-driven render)
 * ----------------------------------------------------------------- */
$spineLabels = [
    'ch1' => 'Physiology', 'ch2' => 'Recognition', 'ch3' => 'Contexts',
    'ch4' => 'Confirm', 'ch5' => 'Needle Lab', 'ch6' => 'Finger',
    'ch7' => 'Drain', 'ch8' => 'Masquerades', 'ch9' => 'Pitfalls',
    'ch10' => 'Cases', 'ch11' => 'Recap',
];

$torsoSvg = <<<'SVG'
<svg viewBox="0 0 420 540" role="img" aria-label="Anterior chest wall anatomy with candidate needle sites">
  <defs>
    <linearGradient id="lungL" x1="0" y1="0" x2="0" y2="1">
      <stop offset="0" stop-color="var(--pulse)" stop-opacity=".07"/>
      <stop offset="1" stop-color="var(--pulse)" stop-opacity=".02"/>
    </linearGradient>
  </defs>

  <!-- torso silhouette -->
  <path d="M118 62 Q210 20 302 62 L320 96 Q334 148 328 228 Q322 330 302 428 Q262 480 210 484 Q158 480 118 428 Q98 330 92 228 Q86 148 100 96 Z"
        fill="none" stroke="var(--line-strong)" stroke-width="2"/>

  <!-- lung fields -->
  <path d="M136 132 Q118 220 132 330 Q160 352 186 330 Q198 230 184 140 Q160 122 136 132 Z" fill="url(#lungL)"/>
  <path d="M284 132 Q302 220 288 330 Q260 352 234 330 Q222 230 236 140 Q260 122 284 132 Z" fill="url(#lungL)"/>

  <!-- heart hint -->
  <ellipse cx="182" cy="242" rx="34" ry="44" transform="rotate(-18 182 242)"
           fill="var(--alarm)" opacity=".08"/>
  <text x="182" y="300" text-anchor="middle" font-size="9" fill="var(--text-low)">heart</text>

  <!-- clavicles -->
  <path d="M120 106 Q162 92 202 110" fill="none" stroke="var(--line-strong)" stroke-width="2.4" stroke-linecap="round"/>
  <path d="M300 106 Q258 92 218 110" fill="none" stroke="var(--line-strong)" stroke-width="2.4" stroke-linecap="round"/>

  <!-- sternum -->
  <rect x="201" y="114" width="18" height="146" rx="8" fill="none" stroke="var(--line-strong)" stroke-width="2"/>
  <line x1="201" y1="148" x2="219" y2="148" stroke="var(--line)" stroke-width="1.4"/>
  <line x1="201" y1="206" x2="219" y2="206" stroke="var(--line)" stroke-width="1.4"/>
  <text x="210" y="278" text-anchor="middle" font-size="9" fill="var(--text-low)">sternum</text>

  <!-- ribs: patient right (viewer left) -->
  <g stroke="var(--line-strong)" stroke-width="2" fill="none">
    <path d="M112 134 Q104 156 132 168 Q176 178 204 172"/>
    <path d="M110 162 Q102 190 134 202 Q178 212 205 206"/>
    <path d="M108 192 Q102 222 136 234 Q178 244 206 238"/>
    <path d="M107 222 Q103 254 139 266 Q179 276 207 270"/>
    <path d="M107 252 Q106 286 143 297 Q181 306 208 300"/>
    <path d="M109 282 Q111 316 149 326 Q184 333 209 327"/>
    <path d="M113 312 Q118 344 155 352 Q187 357 210 351"/>
    <!-- costal margin sweep -->
    <path d="M155 352 Q186 372 210 368 Q236 372 265 350" stroke-width="2.4"/>
  </g>
  <!-- ribs: patient left (viewer right) mirror -->
  <g stroke="var(--line-strong)" stroke-width="2" fill="none">
    <path d="M308 134 Q316 156 288 168 Q244 178 216 172"/>
    <path d="M310 162 Q318 190 286 202 Q242 212 215 206"/>
    <path d="M312 192 Q318 222 284 234 Q242 244 214 238"/>
    <path d="M313 222 Q317 254 281 266 Q241 276 213 270"/>
    <path d="M313 252 Q314 286 277 297 Q239 306 212 300"/>
    <path d="M311 282 Q309 316 271 326 Q236 333 211 327"/>
    <path d="M307 312 Q302 344 265 352 Q233 357 210 351"/>
  </g>

  <!-- landmark guides -->
  <g stroke-dasharray="4 5" stroke-width="1.3" stroke="var(--pulse)" opacity=".55">
    <line x1="132" y1="140" x2="132" y2="268"/>
    <line x1="86"  y1="180" x2="86"  y2="290"/>
  </g>
  <text x="132" y="284" text-anchor="middle" font-size="8.5" fill="var(--pulse)" opacity=".85">midclavicular</text>
  <text x="86" y="304" text-anchor="middle" font-size="8.5" fill="var(--pulse)" opacity=".85">ant. axillary</text>

  <!-- intercostal space counter (patient right) -->
  <g font-size="8.5" fill="var(--text-low)" text-anchor="end" font-family="monospace">
    <text x="66" y="153">ICS 1</text>
    <text x="66" y="181">ICS 2</text>
    <text x="66" y="211">ICS 3</text>
    <text x="66" y="241">ICS 4</text>
    <text x="66" y="271">ICS 5</text>
  </g>

  <!-- candidate sites -->
  <g class="torso-dot" data-site="A" role="button" tabindex="0" aria-label="Site A — second intercostal space, midclavicular line">
    <circle cx="132" cy="166" r="9" fill="var(--pulse-dim)" stroke="var(--pulse)" stroke-width="1.6"/>
    <circle cx="132" cy="166" r="3" fill="var(--pulse)"/>
    <text x="147" y="163" font-size="10" font-weight="700" fill="var(--text-hi)">A</text>
  </g>
  <g class="torso-dot" data-site="B" role="button" tabindex="0" aria-label="Site B — parasternal, beside sternum">
    <circle cx="190" cy="164" r="9" fill="var(--pulse-dim)" stroke="var(--pulse)" stroke-width="1.6"/>
    <circle cx="190" cy="164" r="3" fill="var(--pulse)"/>
    <text x="175" y="161" font-size="10" font-weight="700" fill="var(--text-hi)">B</text>
  </g>
  <g class="torso-dot" data-site="C" role="button" tabindex="0" aria-label="Site C — eighth intercostal space, midaxillary">
    <circle cx="78" cy="352" r="9" fill="var(--pulse-dim)" stroke="var(--pulse)" stroke-width="1.6"/>
    <circle cx="78" cy="352" r="3" fill="var(--pulse)"/>
    <text x="63" y="349" font-size="10" font-weight="700" fill="var(--text-hi)">C</text>
  </g>
  <g class="torso-dot" data-site="D" role="button" tabindex="0" aria-label="Site D — fourth fifth intercostal space, anterior axillary line">
    <circle cx="86" cy="228" r="9" fill="var(--pulse-dim)" stroke="var(--pulse)" stroke-width="1.6"/>
    <circle cx="86" cy="228" r="3" fill="var(--pulse)"/>
    <text x="101" y="225" font-size="10" font-weight="700" fill="var(--text-hi)">D</text>
  </g>
</svg>
SVG;

$chapters = [
    [
        'id' => 'ch1', 'n' => '01', 'kicker' => 'Physiology',
        'title' => 'Pressure, not volume',
        'html' => <<<'HTML'
<p>A tension pneumothorax is a <strong>one-way valve failure</strong>: every breath — or every ventilator beat — pumps air into the pleural space through a hole that acts as a flap. Air enters, never leaves. Pleural pressure climbs toward and above atmospheric, and the injury becomes a <strong>pressurized compartment syndrome of the chest</strong>.</p>
<p>Three consequences kill, in order of speed:</p>
<ul>
<li><strong>Venous return collapses.</strong> Rising intrathoracic pressure kinks the great veins; preload crashes and cardiac output falls. This — not hypoxia — is what arrests the patient.</li>
<li><strong>The mediastinum shifts.</strong> The trachea, heart, and great vessels are pushed away from the tension side, kinking the cavae further and compressing the healthy lung.</li>
<li><strong>Ventilation fails.</strong> The affected lung collapses; the compressed healthy lung barely moves. Hypoxia follows shock rather than causing it.</li>
</ul>
<div class="pl-flag pl-flag--warn"><i></i><div class="pl-flag__body">
<h4>Why this matters clinically</h4>
<p>Everything about treatment follows physiology: you are not "letting air out", you are <strong>depressurizing a compartment</strong>. That is why a single needle works within seconds — and why the hole it creates must be replaced by a real drain before the valve refills.</p>
</div></div>
HTML,
    ],
    [
        'id' => 'ch2', 'n' => '02', 'kicker' => 'Recognition',
        'title' => 'The bedside exam in sixty seconds',
        'html' => <<<'HTML'
<p>Tension pneumothorax announces itself through <strong>exam asymmetry</strong>. Train your eyes to compare sides, not to inspect one chest:</p>
<ul>
<li><strong>Look:</strong> unilateral hyperexpansion, absent chest-wall movement on the affected side, neck vein distension (if volume status allows)</li>
<li><strong>Listen:</strong> absent breath sounds anteriorly on the affected side — the most reliable finding in the awake patient</li>
<li><strong>Feel:</strong> tracheal position in the suprasternal notch — deviation <em>away</em> from the tension side is late and pre-arrest; hyperresonance to percussion confirms air, not effusion</li>
<li><strong>Monitor:</strong> hypotension + tachycardia + falling saturations that respond poorly to oxygen = pressure problem until proven otherwise</li>
</ul>
<div class="pl-flag"><i></i><div class="pl-flag__body">
<h4>The exam trap</h4>
<p>Breath sounds transmit surprisingly well in thin and pediatric chests, and are nearly absent in obese ones regardless of pathology. <strong>Absent sounds mean little without asymmetry</strong>; present sounds on both sides argue strongly against tension.</p>
</div></div>
HTML,
    ],
    [
        'id' => 'ch3', 'n' => '03', 'kicker' => 'Contexts',
        'title' => 'Three patients who hide tension',
        'html' => <<<'HTML'
<ul>
<li><strong>The ventilated patient.</strong> Any sudden deterioration on positive pressure — pressure alarm, falling sats, rising HR — is tension until proven otherwise. <strong>Disconnect the circuit first.</strong> Auto-PEEP release is instantaneous diagnosis and often complete cure; the needle is only needed if the patient stays collapsed after apnea.</li>
<li><strong>The trauma patient.</strong> Penetrating chest wounds seal themselves as the chest wall closes around the tract — a textbook one-way valve. Tension here is common, fast, and often coexists with hemothorax (<strong>hemopneumothorax</strong>: expect blood, not just air, when the needle goes in).</li>
<li><strong>The awake medical patient.</strong> Tall, thin, smoker, or asthmatic with sudden pleuritic pain and breathlessness. Most have simple pneumothorax — the skill is spotting the minority whose numbers tip into tension physiology.</li>
</ul>
<div class="pl-flag pl-flag--ok"><i></i><div class="pl-flag__body">
<h4>Pediatric note</h4>
<p>Children compensate brilliantly then collapse abruptly; chest walls transmit sound so well that auscultation misleads. Maintain a <strong>lower threshold for ultrasound and decompression</strong>, and remember chest tubes scale down — a pigtail often suffices.</p>
</div></div>
HTML,
    ],
    [
        'id' => 'ch4', 'n' => '04', 'kicker' => 'Confirm',
        'title' => 'Confirm or act?',
        'html' => <<<'HTML'
<p>Tension pneumothorax is a <strong>clinical diagnosis</strong>. In the unstable patient, imaging is how you lose them. Everything hinges on stability:</p>
<ul>
<li><strong>Unstable + suspicion</strong> → decompress now. No film, no ultrasound, no debate.</li>
<li><strong>Stable or ambiguous</strong> → bedside ultrasound first: absent lung sliding with a lung point is diagnostic. Supine films are unreliable — air layers anteriorly.</li>
<li><strong>Intubated patients</strong> → the <strong>deep sulcus sign</strong> (abnormally deep, dark costophrenic angle on the affected side) is the classic supine-film clue.</li>
</ul>
<div class="pl-flag"><i></i><div class="pl-flag__body">
<h4>Classic board trap</h4>
<p>"Stable patient — next best step?" → imaging or observation. "Hypotensive with silent chest" → a needle, immediately. Exam stems telegraph the answer through <strong>hemodynamics</strong>; read them before touching an option.</p>
</div></div>
HTML,
    ],
    [
        'id' => 'ch5', 'n' => '05', 'kicker' => 'Interactive',
        'title' => 'Decision Lab — pick the needle site',
        'html' => <<<HTML
<p>You have a 14-gauge, ≥ 8 cm over-the-needle catheter. The patient is hypotensive with a silent right chest. <strong>Where does the needle go?</strong> Click a pin or a button — anatomy feedback is instant.</p>
<div class="pl-exhibit">
<div class="pl-exhibit__head"><span>Needle Decompression Lab</span><span id="labTries">attempts: 0</span></div>
<div class="pl-exhibit__body">
<div class="pl-torso-wrap">{$torsoSvg}</div>
<div class="pl-sites">
<button type="button" class="pl-site" data-site="A"><b>A — 2nd ICS, midclavicular line</b><span>Classic ATLS site.</span></button>
<button type="button" class="pl-site" data-site="B"><b>B — Parasternal, beside sternum</b><span>Mediastinal territory.</span></button>
<button type="button" class="pl-site" data-site="C"><b>C — 8th ICS, midaxillary line</b><span>Low and lateral.</span></button>
<button type="button" class="pl-site" data-site="D"><b>D — 4th/5th ICS, anterior axillary line</b><span>Current ATLS-preferred alternative.</span></button>
<p class="pl-feedback" id="labFeedback">Await your needle…</p>
</div></div></div>
<div class="pl-flag pl-flag--warn"><i></i><div class="pl-flag__body">
<h4>Evidence corner — catheter length</h4>
<p>Chest-wall thickness at the 2nd ICS averages 1.6–2.5&nbsp;cm but reaches <strong>4–5&nbsp;cm in muscular or obese adults</strong>, where standard 5&nbsp;cm needles fail to reach the pleura in a third of attempts. <strong>Use an 8&nbsp;cm catheter</strong>, or prefer the thinner anterior-axillary wall — failure rates there are roughly half.</p>
</div></div>
HTML,
    ],
    [
        'id' => 'ch6', 'n' => '06', 'kicker' => 'Technique',
        'title' => 'Finger thoracostomy — when a finger beats a needle',
        'html' => <<<'HTML'
<p>In traumatic arrest, intubated patients, and any chest you have already opened, a <strong>finger thoracostomy</strong> is faster, bigger, and diagnostic — you feel the lung, the pressure release, and sometimes bleeding, all at once.</p>
<ul>
<li><strong>Site:</strong> 4th–5th ICS, anterior-to-mid axillary line — the "safe triangle" bounded by pectoralis major, latissimus dorsi, and the nipple line</li>
<li><strong>Cut:</strong> 3–4 cm incision over the rib, blunt dissection with heavy forceps <strong>over the superior rib border</strong></li>
<li><strong>Pop and sweep:</strong> pierce the pleura deliberately; sweep 360° to confirm lung-free space and feel for adhesions before leaving the finger as a temporary valve</li>
<li><strong>Feel the diagnosis:</strong> hissing air = pneumothorax. Blood at the base = hemothorax needing a real tube and possibly blood.</li>
</ul>
<div class="pl-flag pl-flag--warn"><i></i><div class="pl-flag__body">
<h4>Simple ≠ tension</h4>
<p>Not every pneumothorax needs decompression. Simple ones in stable patients get observation or a small-bore drain — <strong>the finger test of instability is the vital signs, never the film size</strong>.</p>
</div></div>
HTML,
    ],
    [
        'id' => 'ch7', 'n' => '07', 'kicker' => 'Definitive Care',
        'title' => 'From hiss to drain — the ten-minute clock',
        'html' => <<<'HTML'
<p>The needle bought minutes, not cure. Every decompressed chest gets a <strong>28–32 Fr drain</strong> (pigtail acceptable in non-traumatic, stable patients) before anything else happens.</p>
<ul>
<li><strong>Site:</strong> 4th–5th ICS safe triangle; blunt dissection, finger confirmation</li>
<li><strong>Direction:</strong> posterior-apical for air; posterior-basal if blood dominates</li>
<li><strong>Suction:</strong> −20 cm H₂O once connected; swinging column = patent system</li>
<li><strong>Reassess both chests</strong> — contralateral tension exists, and recurrence while you watch means the valve lesion persists</li>
</ul>
<div class="pl-flag"><i></i><div class="pl-flag__body">
<h4>Persistent air leak</h4>
<p>An ongoing leak after 48 hours, or a lung that will not re-expand, means <strong>bronchopleural fistula or failed lung re-apposition</strong> — thoracic surgery consult, not a bigger suction setting.</p>
</div></div>
HTML,
    ],
    [
        'id' => 'ch8', 'n' => '08', 'kicker' => 'Differential',
        'title' => 'Masquerades and ambushes',
        'html' => <<<'HTML'
<ul>
<li><strong>Auto-PEEP (dynamic hyperinflation).</strong> Obstructed patients stacking breaths develop bilateral "tension physiology" without any pneumothorax. Disconnect first; needles in both chests of an auto-PEEP patient cause harm.</li>
<li><strong>Giant bullae.</strong> Emphysematous bullae mimic pneumothorax on film — and draining one creates a chronic air leak. Ultrasound (look for the lung point) or prior imaging settles it.</li>
<li><strong>Hemopneumothorax.</strong> Trauma rarely offers pure air; anticipate blood on decompression and prepare transfusion plus a large-bore tube.</li>
<li><strong>Bilateral tension.</strong> Rare, devastating, and invisible on exam because <em>both</em> sides are silent — suspect it in arrest after ventilation, and treat both chests.</li>
</ul>
HTML,
    ],
    [
        'id' => 'ch9', 'n' => '09', 'kicker' => 'Safety',
        'title' => 'Complication map &amp; safety habits',
        'html' => <<<'HTML'
<ul>
<li><strong>Too medial</strong> (parasternal) → internal mammary vessels and mediastinal structures</li>
<li><strong>Below the rib instead of above</strong> → intercostal artery laceration; the bundle hides in the costal groove</li>
<li><strong>Too low laterally</strong> → liver (right) or spleen (left)</li>
<li><strong>Wrong-side decompression</strong> → converts a simple pneumothorax into a true tension. Announce side, site, and space out loud before every attempt: <em>"Right anterior axillary, 4th space, over the rib."</em></li>
<li><strong>Re-tensioning</strong> → the catheter kinks or dislodges; keep your hand on it until the drain replaces it</li>
</ul>
<div class="pl-flag pl-flag--ok"><i></i><div class="pl-flag__body">
<h4>Institutional habit worth copying</h4>
<p>Pre-load the needle kit <em>on the same trolley side as the silent chest</em>. Motor memory beats memory under adrenaline.</p>
</div></div>
HTML,
    ],
    [
        'id' => 'ch10', 'n' => '10', 'kicker' => 'Apply it',
        'title' => 'Two patients, two decisions',
        'html' => <<<'HTML'
<p>Read each vignette, commit to a choice, then check yourself. Stability drives everything.</p>

<div class="pl-case" data-pl-case>
<span class="pl-case__tag">Case A · Basketball court</span>
<p>A 24-year-old tall, thin man develops sudden right-sided pleuritic pain mid-game. HR 115, BP 118/76, SpO₂ 94%, RR 24. Breath sounds reduced on the right; trachea central; he walks to the trolley.</p>
<div class="pl-case__choices">
<button type="button" class="pl-opt" data-correct="0"><em>A</em><span>Immediate needle decompression — reduced sounds = tension until proven otherwise</span></button>
<button type="button" class="pl-opt" data-correct="1"><em>B</em><span>Oxygen, monitoring, chest film or ultrasound — stable simple pneumothorax pathway</span></button>
<button type="button" class="pl-opt" data-correct="0"><em>C</em><span>Finger thoracostomy now to be safe</span></button>
</div>
<p class="pl-q__why">Normal blood pressure and walking status = <strong>stable</strong>. Decompressing a simple pneumothorax converts it into an open valve you must now drain — the exact harm the "unstable-only" rule exists to prevent.</p>
</div>

<div class="pl-case" data-pl-case>
<span class="pl-case__tag">Case B · ICU, ventilated COPD</span>
<p>A 58-year-old intubated for a COPD exacerbation suddenly drops: HR 150, BP 70/40, SpO₂ 78%. Neck veins distended, both chests quiet, alarm reads peak pressures climbing.</p>
<div class="pl-case__choices">
<button type="button" class="pl-opt" data-correct="0"><em>A</em><span>Disconnect the circuit for 30 seconds and reassess</span></button>
<button type="button" class="pl-opt" data-correct="0"><em>B</em><span>Portable chest X-ray immediately</span></button>
<button type="button" class="pl-opt" data-correct="0"><em>C</em><span>Increase sedation and PEEP to recruit lung</span></button>
</div>
<p class="pl-q__why">Auto-PEEP mimics tension and coexists with it. Disconnection costs nothing and often fixes everything; if collapse persists apneic, proceed to <strong>bilateral finger thoracostomies</strong> — arrest physiology on a vent outranks needle length math.</p>
</div>
HTML,
    ],
    [
        'id' => 'ch11', 'n' => '11', 'kicker' => 'Recap',
        'title' => 'Rapid recap',
        'html' => <<<'HTML'
<p>Tap any card to flip. If one surprises you, that chapter deserves a re-read.</p>
HTML,
    ],
];

$cards = [
    ['Kill mechanism', 'Intrathoracic pressure strangling venous return — shock first, hypoxia second.'],
    ['Vent first', 'Sudden deterioration on positive pressure: disconnect the circuit before reaching for a needle.'],
    ['Imaging rule', 'Unstable = clinical diagnosis + needle. Stable = ultrasound first, film second.'],
    ['Deep sulcus sign', 'Intubated supine tension: abnormally deep dark costophrenic angle on the affected side.'],
    ['Accepted sites', '2nd ICS midclavicular or 4th/5th ICS anterior axillary — always over the top of the rib.'],
    ['Size matters', 'Use ≥8 cm catheters; 5 cm needles fail to reach pleura in many muscular or obese chests.'],
    ['After the hiss', 'Chest drain within minutes. The needle bought time, not cure.'],
    ['Persistent leak', 'Air leak past 48 h or non-re-expanding lung = bronchopleural fistula → thoracic surgery.'],
];

$quiz = [
    [
        'q' => 'Hypotensive trauma patient, silent left chest. Next step?',
        'opts' => ['Immediate needle/finger decompression', 'Portable chest X-ray first', 'CT chest to confirm', 'Prophylactic bilateral drains'],
        'ans' => 0,
        'why' => 'Unstable plus suspicion equals clinical diagnosis and decompression. Any imaging first is delay.',
    ],
    [
        'q' => 'Intubated asthmatic suddenly loses pressure and saturation. First action?',
        'opts' => ['Bilateral needles immediately', 'Disconnect the ventilator circuit', 'Increase PEEP', 'Start compressions'],
        'ans' => 1,
        'why' => 'Auto-PEEP mimic: disconnection is instantaneous, diagnostic, and often therapeutic.',
    ],
    [
        'q' => 'Why walk the needle over the superior border of the lower rib?',
        'opts' => ['To avoid entering the pleura', 'The neurovascular bundle runs beneath each rib', 'The lung sits higher there', 'It is less painful'],
        'ans' => 1,
        'why' => 'Vein, artery, and nerve travel in the costal groove on the undersurface of every rib.',
    ],
    [
        'q' => 'Which finding best supports tension in an intubated, supine patient?',
        'opts' => ['White lung on the affected side', 'Deep sulcus sign on the affected side', 'Trachea deviated toward the affected side', 'Symmetric breath sounds'],
        'ans' => 1,
        'why' => 'Anterior layering air deepens the ipsilateral costophrenic angle on supine films — the deep sulcus sign.',
    ],
    [
        'q' => 'Stable tall thin man, large primary spontaneous pneumothorax, SpO₂ 95% on air. Best management?',
        'opts' => ['Needle aspiration only if he deteriorates; oxygen + observation or small drain per protocol', 'Emergency needle decompression', 'Bilateral drains', 'Intubation for protection'],
        'ans' => 0,
        'why' => 'Stability rules. Simple pneumothorax in a stable patient follows the observation/small-bore pathway — never preemptive decompression.',
    ],
    [
        'q' => 'After successful decompression the catheter accidentally kinks and vitals slide again. Why?',
        'opts' => ['The lung re-collapsed instantly from negative pressure', 'The one-way valve lesion persists and re-pressurizes the chest', 'Needle decompression causes recurrent tension by design', 'The patient developed auto-PEEP from oxygen'],
        'ans' => 1,
        'why' => 'The original defect keeps pumping air. That is why the drain must replace the needle promptly and why you stay hands-on until it does.',
    ],
];
