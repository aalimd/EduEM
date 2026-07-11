<?php
/** @note PHP 8.4+ runtime target (EduBasic modernization) */
if (PHP_SAPI !== 'cli' && !defined('CLI_ACCESS')) {
    http_response_code(403);
    header('Content-Type: text/plain; charset=utf-8');
    exit("403 Forbidden: This script is CLI-only.\n");
}

$courseContentSource = __DIR__ . '/../courses/BurnManagement/content_source.php';
if (is_file($courseContentSource)) {
    require_once $courseContentSource;
}
// Insert "Burn Management" Course - V2 (Expanded & Polished)
if (!function_exists('getBurnManagementCourseHtml')) {
    function getBurnManagementCourseHtml()
    {
        $localFallback = __DIR__ . '/../courses/BurnManagement/content_fallback.html';
        if (is_file($localFallback)) {
            $html = (string) file_get_contents($localFallback);
            if (trim($html) !== '') {
                return $html;
            }
        }

        return <<<'HTML'
    <div class="progress-bar">
        <div class="progress-fill"></div>
    </div>
    
    <!-- SLIDE 1: Hero -->
    <div class="slide active" id="slide1">
        <div class="container">
            <div class="header">
                <h1 class="animate-bounce" style="color: var(--primary);"><i class="fas fa-fire"></i> Burn Management</h1>
                <p>Assessment, TBSA, and Fluid Resuscitation</p>
            </div>
            <div class="content">
                <div class="grid grid-cols-1 md:grid-cols-2 gap-12 items-center">
                    <div>
                        <h2 class="section-title">Critical Care for Burns</h2>
                        <p class="text-xl leading-relaxed text-gray-600 dark:text-gray-300">
                            Severe burns induce a massive systemic inflammatory response. 
                            Survival depends on accurate assessment of burn depth, total body surface area (TBSA), 
                            and rapid fluid resuscitation to prevent shock.
                        </p>
                        <div class="mt-8 flex gap-4">
                            <button class="btn" data-on-click="nextSlide()">Start Module <i
                                    class="fas fa-arrow-right"></i></button>
                        </div>
                    </div>
                    <div class="icon-grid" style="margin: 0;">
                        <div class="icon-card">
                            <i class="fas fa-droplet" style="color: var(--secondary);"></i>
                            <h3 class="text-xl font-bold">Fluid Resuscitation</h3>
                            <p class="text-sm">Parkland Formula</p>
                        </div>
                        <div class="icon-card">
                            <i class="fas fa-calculator" style="color: var(--accent);"></i>
                            <h3 class="text-xl font-bold">TBSA Calculation</h3>
                            <p class="text-sm">Rule of Nines</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- SLIDE 2: Anatomy -->
    <div class="slide" id="slide2">
        <div class="container">
            <div class="header">
                <h1><i class="fas fa-layer-group icon-pulse" style="margin-right: 12px; color: var(--secondary);"></i>Skin Anatomy</h1>
                <p>Understanding Layers 🧬</p>
            </div>
            <div class="content">
                <h2 class="section-title">The Three Zones of Injury</h2>
                <div class="grid-3 stagger-container">
                    <!-- Coagulation -->
                    <div class="glass-card hover-lift" style="border-top: 4px solid #000;">
                        <h4 class="font-bold mb-2">Zone of Coagulation</h4>
                        <p class="text-sm text-gray-600 dark:text-gray-300">The center of the burn. Irreversible tissue necrosis is already present.</p>
                    </div>
                    <!-- Stasis -->
                    <div class="glass-card hover-lift" style="border-top: 4px solid var(--primary);">
                        <h4 class="font-bold mb-2">Zone of Stasis</h4>
                        <p class="text-sm text-gray-600 dark:text-gray-300">Surrounds the center. Tissue is ischemic but salvageable with proper fluids.</p>
                    </div>
                    <!-- Hyperemia -->
                    <div class="glass-card hover-lift" style="border-top: 4px solid var(--primary-light);">
                        <h4 class="font-bold mb-2">Zone of Hyperemia</h4>
                        <p class="text-sm text-gray-600 dark:text-gray-300">Outer zone. Increased blood flow. Usually recovers fully.</p>
                    </div>
                </div>
                <!-- Interactive Note -->
                <div class="highlight-box mt-6" style="border-left: 5px solid var(--primary);">
                    <p class="font-bold text-lg"><i class="fas fa-bullseye mr-2"></i>Goal of Care</p>
                    <p>Fluid resuscitation aims to <strong>save the Zone of Stasis</strong> from converting to necrosis.</p>
                </div>
                <div class="nav-buttons mt-6">
                    <button class="btn btn-secondary" data-on-click="prevSlide()">Back</button>
                    <button class="btn" data-on-click="nextSlide()">Pathophysiology <i class="fas fa-arrow-right"></i></button>
                </div>
            </div>
        </div>
    </div>

    <!-- SLIDE 3: Pathophysiology (NEW) -->
    <div class="slide" id="slide3">
        <div class="container">
            <div class="header">
                <h1><i class="fas fa-biohazard icon-pulse" style="margin-right: 12px; color: var(--primary);"></i>Systemic Response</h1>
                <p>The Burn Shock ⚠️</p>
            </div>
            <div class="content">
                <div class="grid-2 stagger-container">
                    <div class="glass-card">
                        <div class="flex items-center gap-3 mb-3">
                            <div class="p-2 rounded-full" style="background: rgba(239, 68, 68, 0.2);"><i class="fas fa-heart-crack text-red-500"></i></div>
                            <h3 class="font-bold text-lg">Cardiovascular</h3>
                        </div>
                        <ul class="list-disc pl-5 text-sm space-y-1 text-gray-700 dark:text-gray-300">
                            <li>Increased Capillary Permeability ("Capillary Leak")</li>
                            <li>Loss of fluids & proteins into extravascular space</li>
                            <li><strong>Result:</strong> Hypovolemic Shock & Edema</li>
                        </ul>
                    </div>
                    <div class="glass-card">
                        <div class="flex items-center gap-3 mb-3">
                            <div class="p-2 rounded-full" style="background: rgba(59, 130, 246, 0.2);"><i class="fas fa-thermometer-half text-blue-500"></i></div>
                            <h3 class="font-bold text-lg">Metabolic</h3>
                        </div>
                        <ul class="list-disc pl-5 text-sm space-y-1 text-gray-700 dark:text-gray-300">
                            <li>Hypermetabolic State (up to 2-3x BMR)</li>
                            <li>Muscle wasting (Catabolism)</li>
                            <li>Assess core temperature frequently</li>
                        </ul>
                    </div>
                </div>
                <div class="nav-buttons mt-6">
                    <button class="btn btn-secondary" data-on-click="prevSlide()">Back</button>
                    <button class="btn" data-on-click="nextSlide()">Classification <i class="fas fa-arrow-right"></i></button>
                </div>
            </div>
        </div>
    </div>

    <!-- SLIDE 4: Classification (Flip Cards) -->
    <div class="slide" id="slide4">
        <div class="container">
            <div class="header">
                <h1><i class="fas fa-temperature-high icon-pulse" style="margin-right: 12px; color: var(--primary);"></i>Burn Depth</h1>
                <p>Classification 🌡️</p>
            </div>
            <div class="content">
                <div class="grid-2 stagger-container">
                    <!-- 1st Degree -->
                    <div class="flip-card" style="height: 200px;">
                        <div class="flip-card-inner">
                            <div class="flip-card-front" style="background: linear-gradient(135deg, #fecaca 0%, #fca5a5 100%); border: 1px solid rgba(255,255,255,0.2);">
                                <h3 class="font-bold text-xl" style="color: #7f1d1d;">1st Degree</h3>
                                <p class="text-sm" style="color: #991b1b;">Superficial</p>
                                <p class="text-xs opacity-75 mt-4" style="color: #991b1b;">Click to reveal</p>
                            </div>
                            <div class="flip-card-back">
                                <h4 class="font-bold text-red-600">Epidermis Only</h4>
                                <ul class="text-sm list-disc pl-5 mt-2 text-left">
                                    <li>Red, dry, painful</li>
                                    <li>Blanches with pressure</li>
                                    <li>No blisters</li>
                                    <li>Heals in 3-6 days</li>
                                </ul>
                            </div>
                        </div>
                    </div>
                    <!-- 2nd Degree -->
                    <div class="flip-card" style="height: 200px;">
                        <div class="flip-card-inner">
                            <div class="flip-card-front" style="background: linear-gradient(135deg, #fdba74 0%, #fb923c 100%); border: 1px solid rgba(255,255,255,0.2);">
                                <h3 class="font-bold text-xl" style="color: #431407;">2nd Degree</h3>
                                <p class="text-sm" style="color: #7c2d12;">Partial Thickness</p>
                            </div>
                            <div class="flip-card-back">
                                <h4 class="font-bold text-orange-600">Dermis Involvement</h4>
                                <ul class="text-sm list-disc pl-5 mt-2 text-left">
                                    <li>Red, wet, weeping</li>
                                    <li><strong>Blisters present</strong></li>
                                    <li>Very painful</li>
                                    <li>Heals in 2-3 weeks</li>
                                </ul>
                            </div>
                        </div>
                    </div>
                    <!-- 3rd Degree -->
                    <div class="flip-card" style="height: 200px;">
                        <div class="flip-card-inner">
                            <div class="flip-card-front" style="background: linear-gradient(135deg, #94a3b8 0%, #475569 100%); border: 1px solid rgba(255,255,255,0.2);">
                                <h3 class="font-bold text-xl text-white">3rd Degree</h3>
                                <p class="text-sm text-gray-200">Full Thickness</p>
                            </div>
                            <div class="flip-card-back">
                                <h4 class="font-bold text-gray-700">Through Dermis</h4>
                                <ul class="text-sm list-disc pl-5 mt-2 text-left">
                                    <li>Leathery, white/charred</li>
                                    <li><strong>Insensate</strong> (Painless)</li>
                                    <li>Requires grafting</li>
                                </ul>
                            </div>
                        </div>
                    </div>
                     <!-- 4th Degree -->
                     <div class="flip-card" style="height: 200px;">
                        <div class="flip-card-inner">
                            <div class="flip-card-front" style="background: linear-gradient(135deg, #1f2937 0%, #000000 100%); border: 1px solid rgba(255,255,255,0.2);">
                                <h3 class="font-bold text-xl text-white">4th Degree</h3>
                                <p class="text-sm text-gray-400">Deep Tissue</p>
                            </div>
                            <div class="flip-card-back">
                                <h4 class="font-bold text-black">Muscle/Bone</h4>
                                <ul class="text-sm list-disc pl-5 mt-2 text-left">
                                    <li>Black, charred</li>
                                    <li>Exposed bone/muscle</li>
                                    <li>Requires amputation</li>
                                </ul>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="nav-buttons mt-6">
                    <button class="btn btn-secondary" data-on-click="prevSlide()">Back</button>
                    <button class="btn" data-on-click="nextSlide()">Severity <i class="fas fa-arrow-right"></i></button>
                </div>
            </div>
        </div>
    </div>

    <!-- SLIDE 5: Severity (NEW) -->
    <div class="slide" id="slide5">
        <div class="container">
            <div class="header">
                <h1>Classification</h1>
                <p>ABA Severity Criteria</p>
            </div>
            <div class="content">
                <div class="space-y-4">
                    <div class="glass-card" style="border-left: 5px solid var(--success);">
                        <h4 class="font-bold text-green-700 dark:text-green-400">Minor Burns</h4>
                        <p class="text-sm"><10% TBSA (Adults) or <5% (Young/Old). Direct output treatment.</p>
                    </div>
                    <div class="glass-card" style="border-left: 5px solid var(--warning);">
                        <h4 class="font-bold text-yellow-700 dark:text-yellow-400">Moderate Burns</h4>
                        <p class="text-sm">10-20% TBSA (Adults). Suspected inhalation. Admission required.</p>
                    </div>
                    <div class="glass-card" style="border-left: 5px solid var(--danger);">
                        <h4 class="font-bold text-red-700 dark:text-red-400">Major Burns</h4>
                        <p class="text-sm">>20% TBSA. High-voltage electrical. Face/Hands/Feet/Genitalia involvement. <strong>Burn Center Referral.</strong></p>
                    </div>
                </div>
                <div class="nav-buttons mt-6">
                     <button class="btn btn-secondary" data-on-click="prevSlide()">Back</button>
                     <button class="btn" data-on-click="nextSlide()">Primary Survey <i class="fas fa-arrow-right"></i></button>
                </div>
            </div>
        </div>
    </div>

    <!-- SLIDE 6: Primary Survey (ABCDE) (NEW) -->
    <div class="slide" id="slide6">
        <div class="container">
            <div class="header">
                <h1>Primary Survey</h1>
                <p>The ABCDE Approach</p>
            </div>
            <div class="content">
                <div class="grid-2 gap-4">
                    <div class="glass-card p-4">
                        <strong class="text-blue-600 block mb-1">A - Airway</strong>
                        <p class="text-sm">Check for soot, singed hairs, stridor. <strong>Early intubation</strong> if inhalation injury suspected.</p>
                    </div>
                    <div class="glass-card p-4">
                        <strong class="text-blue-600 block mb-1">B - Breathing</strong>
                        <p class="text-sm">Assess for circumferential chest burns (restriction). Check CO/Cyanide.</p>
                    </div>
                    <div class="glass-card p-4">
                        <strong class="text-blue-600 block mb-1">C - Circulation</strong>
                        <p class="text-sm">IV access (2 large bore) in non-burned skin if possible. Start LR.</p>
                    </div>
                    <div class="glass-card p-4">
                        <strong class="text-blue-600 block mb-1">D - Disability</strong>
                        <p class="text-sm">GCS score. Rule out hypoxia or associated trauma.</p>
                    </div>
                    <div class="glass-card p-4 col-span-2">
                        <strong class="text-blue-600 block mb-1">E - Exposure</strong>
                        <p class="text-sm">Remove ALL clothing/jewelry (prevents constriction). Keep warm (prevent hypothermia).</p>
                    </div>
                </div>
                <div class="nav-buttons mt-6">
                    <button class="btn btn-secondary" data-on-click="prevSlide()">Back</button>
                    <button class="btn" data-on-click="nextSlide()">Airway <i class="fas fa-arrow-right"></i></button>
                </div>
            </div>
        </div>
    </div>

    <!-- SLIDE 7: Airway Management (NEW) -->
    <div class="slide" id="slide7">
        <div class="container">
            <div class="header">
                <h1>Airway</h1>
                <p>Inhalation Injury 🫁</p>
            </div>
            <div class="content">
                <div class="highlight-box danger mb-6">
                    <p class="font-bold"><i class="fas fa-exclamation-triangle mr-2"></i>Killer: Upper Airway Edema</p>
                    <p class="text-sm">Edema progresses rapidly over hours. If in doubt, INTUBATE EARLY.</p>
                </div>
                <h3 class="font-bold mb-4">Indications for Intubation</h3>
                <ul class="list-styled space-y-3">
                    <li class="glass-card py-2 px-4 shadow-sm">Stridor / Hoarseness</li>
                    <li class="glass-card py-2 px-4 shadow-sm">Singed nasal hairs / Facial burns</li>
                    <li class="glass-card py-2 px-4 shadow-sm">Carbonaceous sputum (Soot spit)</li>
                    <li class="glass-card py-2 px-4 shadow-sm">Deep burns to neck (circumferential)</li>
                </ul>
                <div class="nav-buttons mt-6">
                    <button class="btn btn-secondary" data-on-click="prevSlide()">Back</button>
                    <button class="btn" data-on-click="nextSlide()">CO Poisoning <i class="fas fa-arrow-right"></i></button>
                </div>
            </div>
        </div>
    </div>

    <!-- SLIDE 8: Carbon Monoxide (NEW) -->
    <div class="slide" id="slide8">
        <div class="container">
            <div class="header">
                <h1>Breathing</h1>
                <p>The Silent Killer: CO 😶‍🌫️</p>
            </div>
            <div class="content">
                <div class="grid-2 stagger-container">
                    <div>
                        <h3 class="font-bold text-lg mb-2">Carbon Monoxide (CO)</h3>
                        <div class="glass-card">
                            <ul class="list-disc pl-5 space-y-2 text-sm">
                                <li>Affinity for Hemoglobin is <strong>200x</strong> oxygen.</li>
                                <li><strong>Pulse Oximetry is FALSELY NORMAL</strong> (reads COHb as OxyHb).</li>
                                <li>Symptoms: Headache, Confusion, Cherry-red skin (late/rare).</li>
                            </ul>
                        </div>
                    </div>
                    <div>
                        <h3 class="font-bold text-lg mb-2">Management</h3>
                        <div class="glass-card text-center relative overflow-hidden">
                            <div style="position:absolute; top:0; left:0; width:100%; height:5px; background:var(--primary);"></div>
                            <h4 class="text-2xl font-black text-blue-600 mt-4">100% O2</h4>
                            <p class="text-sm text-gray-500 mb-2">Non-rebreather Mask</p>
                            <p class="text-xs">Reduces CO half-life from ~4 hrs to ~45 mins.</p>
                        </div>
                    </div>
                </div>
                <div class="nav-buttons mt-6">
                    <button class="btn btn-secondary" data-on-click="prevSlide()">Back</button>
                    <button class="btn" data-on-click="nextSlide()">Burn Shock <i class="fas fa-arrow-right"></i></button>
                </div>
            </div>
        </div>
    </div>

    <!-- SLIDE 9: Burn Shock (NEW) -->
    <div class="slide" id="slide9">
        <div class="container">
            <div class="header">
                <h1>Circulation</h1>
                <p>Burn Shock Pathophysiology</p>
            </div>
            <div class="content">
                <div class="glass-card p-6">
                    <h3 class="text-center font-bold text-xl mb-4">The Vicious Cycle</h3>
                    <div class="flex flex-col items-center gap-2">
                        <div class="bg-red-100 dark:bg-red-900 px-4 py-2 rounded font-bold">Tissue Injury</div>
                        <i class="fas fa-arrow-down text-gray-400"></i>
                        <div class="bg-orange-100 dark:bg-orange-900 px-4 py-2 rounded font-bold">Cytokine Storm</div>
                        <i class="fas fa-arrow-down text-gray-400"></i>
                        <div class="bg-yellow-100 dark:bg-yellow-900 px-4 py-2 rounded font-bold">Capillary Leak</div>
                        <i class="fas fa-arrow-down text-gray-400"></i>
                        <div class="bg-blue-100 dark:bg-blue-900 px-4 py-2 rounded font-bold">Intravascular Volume Depletion</div>
                    </div>
                </div>
                <div class="highlight-box info mt-6">
                    <p><strong>Key Concept:</strong> Burn shock is <strong>Hypovolemic</strong> and <strong>Distributive</strong>. Aggressive fluids are needed to maintain perfusion.</p>
                </div>
                <div class="nav-buttons mt-6">
                    <button class="btn btn-secondary" data-on-click="prevSlide()">Back</button>
                    <button class="btn" data-on-click="nextSlide()">Rule of Nines <i class="fas fa-arrow-right"></i></button>
                </div>
            </div>
        </div>
    </div>

    <!-- SLIDE 10: Rule of Nines -->
    <div class="slide" id="slide10">
        <div class="container">
            <div class="header">
                <h1><i class="fas fa-calculator icon-bounce" style="margin-right: 12px; color: var(--accent);"></i>Rule of Nines</h1>
                <p>Estimating TBSA % 🔢</p>
            </div>
            <div class="content">
                <div class="grid-2 stagger-container">
                    <!-- Adult Visual -->
                    <div>
                        <div class="glass-card text-center p-4">
                            <i class="fas fa-child fa-4x text-gray-400 mb-4"></i>
                            <div class="grid grid-cols-2 gap-2 text-left text-sm">
                                <div><strong class="text-primary">Head:</strong> 9%</div>
                                <div><strong class="text-primary">Each Arm:</strong> 9%</div>
                                <div><strong class="text-primary">Front Torso:</strong> 18%</div>
                                <div><strong class="text-primary">Back Torso:</strong> 18%</div>
                                <div><strong class="text-primary">Each Leg:</strong> 18%</div>
                                <div><strong class="text-primary">Genitals:</strong> 1%</div>
                            </div>
                        </div>
                    </div>
                    <!-- Info -->
                    <div>
                        <h3 class="font-bold text-xl mb-4">Calculation Rules</h3>
                        <div class="space-y-3">
                            <div class="card hover-lift border-l-4 border-yellow-500">
                                <p><strong>Palm Method:</strong> Patient's palm (including fingers) ≈ 1% TBSA. Use for patchy burns.</p>
                            </div>
                            <div class="card hover-lift border-l-4 border-red-500">
                                <p><strong>Exclude Erythema:</strong> Do NOT include simple redness (1st degree) in TBSA calculation. Only 2nd/3rd degree.</p>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="nav-buttons mt-6">
                    <button class="btn btn-secondary" data-on-click="prevSlide()">Back</button>
                    <button class="btn" data-on-click="nextSlide()">Fluid Choices <i class="fas fa-arrow-right"></i></button>
                </div>
            </div>
        </div>
    </div>

    <!-- SLIDE 11: Fluid Choices (NEW) -->
    <div class="slide" id="slide11">
        <div class="container">
            <div class="header">
                <h1>Fluid Resuscitation</h1>
                <p>The Fluid of Choice 🩸</p>
            </div>
            <div class="content">
                <div class="grid-2 gap-6">
                    <div class="glass-card hover-lift" style="border-top: 4px solid var(--success);">
                        <h3 class="font-bold text-xl mb-2 text-green-700 dark:text-green-400"><i class="fas fa-check-circle mr-2"></i>Lactated Ringer's (LR)</h3>
                        <p class="text-sm">The <strong>GOLD STANDARD</strong> for burn resuscitation.</p>
                        <ul class="list-disc pl-5 mt-2 text-sm space-y-2">
                            <li>Isotonic crystalloid.</li>
                            <li>Buffering capacity (Lactate converts to Bicarb) combats metabolic acidosis.</li>
                            <li>Closer to physiological pH than Saline.</li>
                        </ul>
                    </div>
                    <div class="glass-card hover-lift" style="border-top: 4px solid var(--danger);">
                        <h3 class="font-bold text-xl mb-2 text-red-700 dark:text-red-400"><i class="fas fa-times-circle mr-2"></i>Normal Saline (NS)</h3>
                        <p class="text-sm">Avoid large volumes!</p>
                        <ul class="list-disc pl-5 mt-2 text-sm space-y-2">
                            <li>Causes <strong>Hyperchloremic Metabolism Acidosis</strong>.</li>
                            <li>Only use if LR is unavailable or for diluting meds.</li>
                        </ul>
                    </div>
                </div>
                <div class="highlight-box info mt-6">
                    <p><strong>Colloids (Albumin):</strong> Evidence suggests adding Albumin <strong>after the first 8-12 hours</strong> may reduce total fluid requirements ("Fluid Creep").</p>
                </div>
                <div class="nav-buttons mt-6">
                    <button class="btn btn-secondary" data-on-click="prevSlide()">Back</button>
                    <button class="btn" data-on-click="nextSlide()">Parkland Formula <i class="fas fa-arrow-right"></i></button>
                </div>
            </div>
        </div>
    </div>

    <!-- SLIDE 12: Parkland Formula -->
    <div class="slide" id="slide12">
        <div class="container">
            <div class="header">
                <h1><i class="fas fa-faucet icon-pulse" style="margin-right: 12px; color: #3b82f6;"></i>Parkland Formula</h1>
                <p>Fluid Resuscitation 💧</p>
            </div>
            <div class="content">
                <div class="gradient-card mx-auto max-w-2xl text-center mb-8" style="background: linear-gradient(135deg, #2563eb 0%, #1d4ed8 100%);">
                    <h2 class="text-3xl font-bold text-white mb-2">4 mL x kg x %TBSA</h2>
                    <p class="text-blue-100">Lactated Ringer's (LR) in first 24 hours</p>
                </div>

                <h2 class="section-title text-center">Administration Ratios</h2>
                <div class="grid-2 gap-4 stagger-container">
                    <div class="glass-card text-center" style="border-bottom: 5px solid #3b82f6;">
                        <h3 class="text-2xl font-bold text-blue-600">First 8 Hours</h3>
                        <p class="text-4xl font-extrabold my-2">50%</p>
                        <p class="text-sm text-gray-500 dark:text-gray-400">of total calculated volume</p>
                    </div>
                    <div class="glass-card text-center" style="border-bottom: 5px solid #93c5fd;">
                        <h3 class="text-2xl font-bold text-blue-400">Next 16 Hours</h3>
                        <p class="text-4xl font-extrabold my-2">50%</p>
                        <p class="text-sm text-gray-500 dark:text-gray-400">of total calculated volume</p>
                    </div>
                </div>
                <div class="highlight-box warning mt-6">
                    <p><strong>Note:</strong> Start time is from <strong>time of injury</strong>, not time of arrival!</p>
                </div>
                <div class="nav-buttons mt-6">
                    <button class="btn btn-secondary" data-on-click="prevSlide()">Back</button>
                    <button class="btn" data-on-click="nextSlide()">Fluid Titration <i class="fas fa-arrow-right"></i></button>
                </div>
            </div>
        </div>
    </div>

    <!-- SLIDE 13: Titration (NEW) -->
    <div class="slide" id="slide13">
        <div class="container">
            <div class="header">
                <h1>Fluid Titration</h1>
                <p>Adjusting to Response ⚖️</p>
            </div>
            <div class="content">
                <div class="glass-card mb-6">
                    <h3 class="font-bold text-lg mb-2">The Goal: Urine Output (UOP)</h3>
                    <p class="text-sm mb-4">Parkland is just a <strong>starting point</strong>. Titrate fluids hourly to maintain UOP.</p>
                </div>
                <div class="grid-2 gap-6">
                    <div class="glass-card border-green-500 border-l-4">
                        <h4 class="font-bold">Adult Target</h4>
                        <p class="text-3xl font-black text-green-600 my-2">0.5 mL/kg/hr</p>
                        <p class="text-xs text-gray-500 dark:text-gray-400">(Usually 30-50 mL/hr)</p>
                    </div>
                    <div class="glass-card border-blue-500 border-l-4">
                        <h4 class="font-bold">Pediatric Target</h4>
                        <p class="text-3xl font-black text-blue-600 my-2">1.0 mL/kg/hr</p>
                        <p class="text-xs text-gray-500 dark:text-gray-400">(Children < 30kg)</p>
                    </div>
                </div>
                <div class="highlight-box danger mt-6">
                    <p><strong>Warning:</strong> Clear red urine (Myoglobinuria) suggests Rhabdomyolysis. Increase UOP target to <strong>1.0-1.5 mL/kg/hr</strong> to clear pigments.</p>
                </div>
                <div class="nav-buttons mt-6">
                    <button class="btn btn-secondary" data-on-click="prevSlide()">Back</button>
                    <button class="btn" data-on-click="nextSlide()">Wound Care <i class="fas fa-arrow-right"></i></button>
                </div>
            </div>
        </div>
    </div>

    <!-- SLIDE 14: Wound Care (NEW) -->
    <div class="slide" id="slide14">
        <div class="container">
            <div class="header">
                <h1>initial Wound Care</h1>
                <p>Clean, Cover, Protect 🩹</p>
            </div>
            <div class="content">
                <ul class="list-styled space-y-4">
                    <li class="glass-card p-4">
                        <strong class="block mb-1">1. Stop the Burning Process</strong>
                        <p class="text-sm">Remove clothing. Irrigate chemical burns copiously (20-30 mins). Brush off powders first.</p>
                    </li>
                    <li class="glass-card p-4">
                        <strong class="block mb-1">2. Debridement</strong>
                        <p class="text-sm">Remove loose, necrotic skin. De-roof large blisters (>2cm) or those restricting movement.</p>
                    </li>
                    <li class="glass-card p-4">
                        <strong class="block mb-1">3. Antimicrobials</strong>
                        <p class="text-sm"><strong>Silver Sulfadiazine (Silvadene):</strong> Common, soothing. Avoid on face (staining) or sulfa allergy.</p>
                        <p class="text-sm mt-1"><strong>Bacitracin / Neosporin:</strong> Good for facial burns.</p>
                    </li>
                    <li class="glass-card p-4">
                        <strong class="block mb-1">4. Temperature Control</strong>
                        <p class="text-sm">Keep room warm (85°F / 30°C). Avoid wet dressings on large areas (Hypothermia risk).</p>
                    </li>
                </ul>
                <div class="nav-buttons mt-6">
                    <button class="btn btn-secondary" data-on-click="prevSlide()">Back</button>
                    <button class="btn" data-on-click="nextSlide()">Escharotomy <i class="fas fa-arrow-right"></i></button>
                </div>
            </div>
        </div>
    </div>

    <!-- SLIDE 15: Escharotomy (NEW) -->
    <div class="slide" id="slide15">
        <div class="container">
            <div class="header">
                <h1>Escharotomy</h1>
                <p>Releasing the Pressure 🔪</p>
            </div>
            <div class="content">
                <div class="grid-2 items-center gap-8">
                    <div>
                        <h3 class="font-bold text-xl mb-4">Compartment Syndrome</h3>
                        <p class="text-gray-700 dark:text-gray-300 mb-4">
                            Full-thickness circumferential burns create a rigid "tourniquet" (Eschar). Edema underneath builds pressure, cutting off blood flow.
                        </p>
                        <div class="highlight-box danger">
                            <p class="font-bold">Signs of Ischemia:</p>
                            <ul class="list-disc pl-5 text-sm">
                                <li>Pallor / Cyanosis</li>
                                <li>Absent pulses (Late sign)</li>
                                <li>Paresthesia / Pain (if not deep)</li>
                            </ul>
                        </div>
                    </div>
                    <div class="glass-card text-center">
                        <i class="fas fa-scalpel fa-3x text-gray-500 mb-4"></i>
                        <h4 class="font-bold text-lg">Procedure</h4>
                        <p class="text-sm mb-4">Incising the eschar laterally and medially to release tension.</p>
                        <p class="text-xs text-red-500 font-bold">EMERGENCY PROCEDURE</p>
                        <p class="text-xs text-gray-500">Usually painless (nerves dead), but sedate anyway.</p>
                    </div>
                </div>
                <div class="nav-buttons mt-6">
                    <button class="btn btn-secondary" data-on-click="prevSlide()">Back</button>
                    <button class="btn" data-on-click="nextSlide()">Chemical Burns <i class="fas fa-arrow-right"></i></button>
                </div>
            </div>
        </div>
    </div>

    <!-- SLIDE 16: Chemical Burns (NEW) -->
    <div class="slide" id="slide16">
        <div class="container">
            <div class="header">
                <h1>Chemical Burns</h1>
                <p>Acids vs Alkalis 🧪</p>
            </div>
            <div class="content">
                <div class="grid-2 stagger-container">
                    <div class="glass-card" style="border-top: 4px solid var(--warning);">
                        <h3 class="font-bold text-lg mb-2">Acid Burns</h3>
                        <p class="text-sm">Causes <strong>Coagulation Necrosis</strong> (forms a barrier eschar). Limits deep penetration.</p>
                        <p class="text-xs mt-2 text-gray-500">Ex: Sulfuric acid, Hydrochloric acid.</p>
                    </div>
                    <div class="glass-card" style="border-top: 4px solid var(--danger);">
                        <h3 class="font-bold text-lg mb-2">Alkali Burns</h3>
                        <p class="text-sm">Causes <strong>Liquefaction Necrosis</strong>. Dissolves tissues and penetrates DEEP.</p>
                        <p class="text-xs font-bold text-red-600 mt-2">Much worse than acids!</p>
                        <p class="text-xs text-gray-500">Ex: Cement, Lye, Drain Cleaners.</p>
                    </div>
                </div>
                <div class="highlight-box info mt-6">
                    <p><strong>Management:</strong> Copious irrigation with water for at least 30 minutes! Do not try to neutralize (generates heat).</p>
                </div>
                <div class="nav-buttons mt-6">
                    <button class="btn btn-secondary" data-on-click="prevSlide()">Back</button>
                    <button class="btn" data-on-click="nextSlide()">Electrical Burns <i class="fas fa-arrow-right"></i></button>
                </div>
            </div>
        </div>
    </div>

    <!-- SLIDE 17: Electrical Burns (NEW) -->
    <div class="slide" id="slide17">
        <div class="container">
            <div class="header">
                <h1>Electrical Burns</h1>
                <p>The Iceberg Effect ⚡</p>
            </div>
            <div class="content">
                <div class="flex items-center gap-6 mb-6">
                    <div class="p-4 bg-yellow-400 rounded-full dark:bg-yellow-600"><i class="fas fa-bolt fa-2x text-white"></i></div>
                    <div>
                        <h3 class="font-bold text-lg">Internal Damage</h3>
                        <p class="text-sm text-gray-600 dark:text-gray-300">Visible skin wounds are often small ("Entrance" & "Exit"), but massive muscle/nerve damage occurs internally.</p>
                    </div>
                </div>
                <div class="grid-2 gap-4">
                    <div class="glass-card">
                        <h4 class="font-bold text-red-600 mb-2">Cardiac Arrhythmias</h4>
                        <p class="text-sm">Ventricular Fibrillation (Low voltage AC) or Asystole (DC/Lightning). <strong>ECG Monitoring is mandatory.</strong></p>
                    </div>
                    <div class="glass-card">
                        <h4 class="font-bold text-orange-600 mb-2">Rhabdomyolysis</h4>
                        <p class="text-sm">Muscle breakdown releases Myoglobin → Renal Failure. Aggressive fluids needed.</p>
                    </div>
                </div>
                <div class="nav-buttons mt-6">
                    <button class="btn btn-secondary" data-on-click="prevSlide()">Back</button>
                    <button class="btn" data-on-click="nextSlide()">Pediatrics <i class="fas fa-arrow-right"></i></button>
                </div>
            </div>
        </div>
    </div>

    <!-- SLIDE 18: Pediatric Burns (NEW) -->
    <div class="slide" id="slide18">
        <div class="container">
            <div class="header">
                <h1>Pediatric Considerations</h1>
                <p>Kids are Different 🧸</p>
            </div>
            <div class="content">
                <div class="grid-2 gap-6">
                    <div class="glass-card">
                        <h3 class="font-bold text-lg mb-2">Rule of Nines Modified</h3>
                        <ul class="list-disc pl-5 text-sm space-y-1">
                            <li><strong>Head is LARGER:</strong> 18% (decreases with age).</li>
                            <li><strong>Legs are SMALLER:</strong> 14% each.</li>
                        </ul>
                    </div>
                    <div class="glass-card">
                        <h3 class="font-bold text-lg mb-2">Metabolism</h3>
                        <ul class="list-disc pl-5 text-sm space-y-1">
                            <li>Higher surface area to mass ratio.</li>
                            <li>Rapid heat loss (prone to hypothermia).</li>
                            <li>Need maintenance dextrose (small glycogen stores).</li>
                        </ul>
                    </div>
                </div>
                <div class="highlight-box warning mt-6">
                    <p><strong>Non-Accidental Trauma (Abuse):</strong> Suspect if: Sharply demarcated edges, stocking/glove distribution, cigarette burns, or history mismatch.</p>
                </div>
                <div class="nav-buttons mt-6">
                    <button class="btn btn-secondary" data-on-click="prevSlide()">Back</button>
                    <button class="btn" data-on-click="nextSlide()">Pain Management <i class="fas fa-arrow-right"></i></button>
                </div>
            </div>
        </div>
    </div>

    <!-- SLIDE 19: Pain Management (NEW) -->
    <div class="slide" id="slide19">
        <div class="container">
            <div class="header">
                <h1>Pain Management</h1>
                <p>Humanitarian Priority 💊</p>
            </div>
            <div class="content">
                <div class="glass-card text-center mb-6">
                    <h3 class="font-bold text-xl mb-2">Small Doses, Frequently</h3>
                    <p class="text-gray-600 dark:text-gray-300">Burns are excruciating. Uncontrolled pain increases hypermetabolism.</p>
                </div>
                <div class="grid-3 gap-4">
                    <div class="glass-card">
                        <strong class="block text-blue-600">Opioids</strong>
                        <p class="text-sm">Fentanyl (quick, short) or Morphine (longer). <strong>IV Only</strong> (IM/SubQ absorption is unreliable in shock).</p>
                    </div>
                    <div class="glass-card">
                        <strong class="block text-blue-600">Ketamine</strong>
                        <p class="text-sm">Excellent for procedural sedation (debridement). Preserves respiratory drive.</p>
                    </div>
                    <div class="glass-card">
                        <strong class="block text-blue-600">Anxiety</strong>
                        <p class="text-sm">Benzodiazepines (Midazolam) often needed as adjuncts.</p>
                    </div>
                </div>
                <div class="nav-buttons mt-6">
                    <button class="btn btn-secondary" data-on-click="prevSlide()">Back</button>
                    <button class="btn" data-on-click="nextSlide()">Transfer Criteria <i class="fas fa-arrow-right"></i></button>
                </div>
            </div>
        </div>
    </div>

    <!-- SLIDE 20: Transfer Criteria (NEW) -->
    <div class="slide" id="slide20">
        <div class="container">
            <div class="header">
                <h1>Transfer Criteria</h1>
                <p>When to Call the Burn Center 🚑</p>
            </div>
            <div class="content">
                <div class="glass-card">
                    <h3 class="font-bold text-xl mb-4 text-center">ABA Referral Guidelines</h3>
                    <ul class="list-styled grid grid-cols-1 md:grid-cols-2 gap-2 text-sm">
                        <li><i class="fas fa-check text-green-500 mr-2"></i> Partial thickness > 10% TBSA.</li>
                        <li><i class="fas fa-check text-green-500 mr-2"></i> ANY Full thickness burns.</li>
                        <li><i class="fas fa-check text-green-500 mr-2"></i> Face, Hands, Feet, Genitalia, Perineum, Major Joints.</li>
                        <li><i class="fas fa-check text-green-500 mr-2"></i> Electrical / Lightning burns.</li>
                        <li><i class="fas fa-check text-green-500 mr-2"></i> Chemical burns.</li>
                        <li><i class="fas fa-check text-green-500 mr-2"></i> Inhalation injury.</li>
                        <li><i class="fas fa-check text-green-500 mr-2"></i> Multiple comorbidities.</li>
                        <li><i class="fas fa-check text-green-500 mr-2"></i> Children (if hospital not equipped).</li>
                    </ul>
                </div>
                <div class="nav-buttons mt-6">
                    <button class="btn btn-secondary" data-on-click="prevSlide()">Back</button>
                    <button class="btn" data-on-click="nextSlide()">Quiz <i class="fas fa-arrow-right"></i></button>
                </div>
            </div>
        </div>
    </div>

    <!-- SLIDE 21: Quiz Intro -->
    <div class="slide" id="slide21">
        <div class="container">
            <div class="header">
                <h1>Knowledge Check</h1>
                <p>Verify Your Understanding</p>
            </div>
            <div class="content">
                <center class="py-10">
                    <i class="fas fa-clipboard-check text-6xl text-primary mb-6"></i>
                    <h2 class="text-2xl font-bold mb-4">Quiz Instructions</h2>
                    <ul class="text-left w-fit mx-auto list-disc space-y-2 mb-8">
                        <li>5 Clinical Questions</li>
                        <li>Select the best answer for each</li>
                        <li>Passing Score: 80% (4/5)</li>
                    </ul>
                    <button class="btn btn-lg" data-on-click="startQuiz()">Start Quiz <i class="fas fa-play ml-2"></i></button>
                </center>
                <div class="nav-buttons justify-start">
                    <button class="btn btn-secondary" data-on-click="prevSlide()">Review Content</button>
                </div>
            </div>
        </div>
    </div>

    <!-- Quiz Question Slides -->
    <!-- Q1 -->
    <div class="slide" id="slide22">
        <div class="container">
            <div class="header"><h1>Question 1</h1></div>
            <div class="content">
                <h3 class="text-xl font-bold mb-6" id="q1_text">What is the "Zone of Stasis"?</h3>
                <div class="space-y-3" id="q1_options"></div>
                <div id="q1_explanation" class="hidden mt-6 p-4 bg-blue-50 dark:bg-slate-800 rounded-lg text-sm border-l-4 border-blue-500 q-explanation"></div>
                <div class="mt-8 flex justify-end">
                    <button id="q1_next" class="btn hidden">Next</button>
                </div>
            </div>
        </div>
    </div>

    <!-- Q2 -->
    <div class="slide" id="slide23">
        <div class="container">
            <div class="header"><h1>Question 2</h1></div>
            <div class="content">
                <h3 class="text-xl font-bold mb-6" id="q2_text">Which degree of burn is characterized by blisters and pain?</h3>
                <div class="space-y-3" id="q2_options"></div>
                <div id="q2_explanation" class="hidden mt-6 p-4 bg-blue-50 dark:bg-slate-800 rounded-lg text-sm border-l-4 border-blue-500 q-explanation"></div>
                <div class="mt-8 flex justify-end">
                    <button id="q2_next" class="btn hidden">Next</button>
                </div>
            </div>
        </div>
    </div>

    <!-- Q3 -->
    <div class="slide" id="slide24">
        <div class="container">
            <div class="header"><h1>Question 3</h1></div>
            <div class="content">
                <h3 class="text-xl font-bold mb-6" id="q3_text">Calculate TBSA: Adult with Burns to entire Left Arm and Front Torso.</h3>
                <div class="space-y-3" id="q3_options"></div>
                <div id="q3_explanation" class="hidden mt-6 p-4 bg-blue-50 dark:bg-slate-800 rounded-lg text-sm border-l-4 border-blue-500 q-explanation"></div>
                <div class="mt-8 flex justify-end">
                    <button id="q3_next" class="btn hidden">Next</button>
                </div>
            </div>
        </div>
    </div>

    <!-- Q4 -->
    <div class="slide" id="slide25">
        <div class="container">
            <div class="header"><h1>Question 4</h1></div>
            <div class="content">
                <h3 class="text-xl font-bold mb-6" id="q4_text">According to Parkland Formula (4mL), how much fluid in first 8 hours for 100kg patient with 50% TBSA?</h3>
                <div class="space-y-3" id="q4_options"></div>
                <div id="q4_explanation" class="hidden mt-6 p-4 bg-blue-50 dark:bg-slate-800 rounded-lg text-sm border-l-4 border-blue-500 q-explanation"></div>
                <div class="mt-8 flex justify-end">
                    <button id="q4_next" class="btn hidden">Next</button>
                </div>
            </div>
        </div>
    </div>

    <!-- Q5 -->
    <div class="slide" id="slide26">
        <div class="container">
            <div class="header"><h1>Question 5</h1></div>
            <div class="content">
                <h3 class="text-xl font-bold mb-6" id="q5_text">A patient has soot in the nares and a hoarse voice. What is the priority?</h3>
                <div class="space-y-3" id="q5_options"></div>
                <div id="q5_explanation" class="hidden mt-6 p-4 bg-blue-50 dark:bg-slate-800 rounded-lg text-sm border-l-4 border-blue-500 q-explanation"></div>
                <div class="mt-8 flex justify-end">
                    <button id="q5_next" class="btn hidden">Next</button>
                </div>
            </div>
        </div>
    </div>

    <!-- Q6 -->
    <div class="slide" id="slide27">
        <div class="container">
            <div class="header"><h1>Question 6</h1></div>
            <div class="content">
                <h3 class="text-xl font-bold mb-6" id="q6_text">What is the treatment for a circumferential full-thickness burn producing ischemia?</h3>
                <div class="space-y-3" id="q6_options"></div>
                <div id="q6_explanation" class="hidden mt-6 p-4 bg-blue-50 dark:bg-slate-800 rounded-lg text-sm border-l-4 border-blue-500 q-explanation"></div>
                <div class="mt-8 flex justify-end">
                    <button id="q6_next" class="btn hidden">Next</button>
                </div>
            </div>
        </div>
    </div>

    <!-- Results Slide -->
    <div class="slide" id="slide28">
        <div class="container">
            <div class="header">
                <h1>Quiz Results</h1>
                <p>Performance Summary</p>
            </div>
            <div class="content text-center">
                <div class="py-8">
                    <div class="text-6xl font-black mb-2 text-primary" id="final-score">0%</div>
                    <p class="text-xl font-medium mb-6" id="result-message">Assessing...</p>
                    
                    <div class="grid grid-cols-2 gap-4 max-w-sm mx-auto mb-8">
                        <div class="bg-green-100 dark:bg-green-900 p-4 rounded-lg">
                            <i class="fas fa-check text-green-600 dark:text-green-400 mb-1"></i>
                            <div class="font-bold text-green-700 dark:text-green-300">Correct</div>
                            <div class="text-2xl" id="correct-count">0</div>
                        </div>
                        <div class="bg-red-100 dark:bg-red-900 p-4 rounded-lg">
                            <i class="fas fa-times text-red-600 dark:text-red-400 mb-1"></i>
                            <div class="font-bold text-red-700 dark:text-red-300">Incorrect</div>
                            <div class="text-2xl" id="incorrect-count">0</div>
                        </div>
                    </div>

                    <button class="btn btn-secondary mr-4" data-on-click="restartQuiz()"><i class="fas fa-rotate-left mr-2"></i> Retry Quiz</button>
                    <button id="finish-btn" class="btn hidden" data-on-click="handleCourseCompletion()"><i class="fas fa-check-circle mr-2"></i> Complete Course</button>
                </div>
            </div>
        </div>
    </div>

    <script>
        let currentSlide = 1;
        const totalSlides = 28;

        function showSlide(n) {
            const currentObj = document.getElementById(`slide${currentSlide}`);
            if (currentObj) currentObj.classList.remove('active');

            currentSlide = n;
            const nextObj = document.getElementById(`slide${currentSlide}`);
            if (nextObj) nextObj.classList.add('active');

            document.querySelector('.progress-fill').style.width = `${(currentSlide / totalSlides) * 100}%`;
            window.scrollTo(0, 0);

            // Trigger Quiz Logic
            // Slide 22 is Q1 (index 0) ... Slide 27 is Q6 (index 5)
            if (currentSlide >= 22 && currentSlide <= 27) {
                loadQuestion(currentSlide - 22);
            } else if (currentSlide === 28) {
                showResults();
            }
        }

        function nextSlide() { if (currentSlide < totalSlides) showSlide(currentSlide + 1); }
        function prevSlide() { if (currentSlide > 1) showSlide(currentSlide - 1); }

        // Home key handling
        document.addEventListener('keydown', (e) => {
            if (e.key === 'ArrowRight') nextSlide();
            if (e.key === 'ArrowLeft') prevSlide();
        });

        // Quiz Logic
        let score = 0;
        const passingScore = 5; // 80% of 6 is 4.8 => 5

        const questions = [
            { text: "What is the 'Zone of Stasis'?", options: ["The area of irreversible necrosis", "The salvageable area surrounding the necrosis", "The outer zone of hyperemia", "The infection zone"], correct: 1, explanation: "The Zone of Stasis contains ischemic tissue that can be saved with proper fluid resuscitation, or converted to necrosis if perfused poorly." },
            { text: "Which degree of burn is characterized by blisters and pain?", options: ["1st Degree (Superficial)", "2nd Degree (Partial Thickness)", "3rd Degree (Full Thickness)", "4th Degree"], correct: 1, explanation: "2nd Degree burns involve the dermis, causing blisters and exposing nerves (extreme pain)." },
            { text: "Calculate TBSA: Adult with Burns to entire Left Arm and Front Torso.", options: ["18%", "27%", "36%", "9%"], correct: 1, explanation: "Left Arm (9%) + Front Torso (18%) = 27% TBSA." },
            { text: "Parkland (4mL): 100kg patient, 50% TBSA. How much fluid in FIRST 8 hours?", options: ["20,000 mL", "10,000 mL", "5,000 mL", "2,000 mL"], correct: 1, explanation: "Total = 4 * 100 * 50 = 20,000 mL. First 8 hours gets 50% = 10,000 mL." },
            { text: "A patient has soot in the nares and a hoarse voice. What is the priority?", options: ["Apply burn ointment", "Intubate immediately/early", "Start IV fluids", "Check carbon monoxide"], correct: 1, explanation: "These are signs of Inhalation Injury. Upper airway edema can close the airway rapidly. Secure the airway early!" },
            { text: "What is the treatment for a circumferential full-thickness burn producing ischemia?", options: ["Fasciotomy", "Escharotomy", "Elevation only", "Mannitol"], correct: 1, explanation: "Escharotomy (cutting the eschar) releases the tourniquet effect. Fasciotomy is deeper (for muscle compartments), usually for electrical burns." }
        ];

        function startQuiz() {
            score = 0;
            showSlide(22); // Slide 22 is Q1
            loadQuestion(0);
        }

        function loadQuestion(index) {
            const q = questions[index];
            const slideId = 22 + index;
            const qText = document.getElementById(`q${index + 1}_text`);
            const qOptions = document.getElementById(`q${index + 1}_options`);
            const qExplanation = document.getElementById(`q${index + 1}_explanation`);
            const qNext = document.getElementById(`q${index + 1}_next`);

            if (qText) qText.innerText = q.text;
            if (qExplanation) {
                qExplanation.classList.add('hidden');
                qExplanation.innerHTML = '';
            }
            if (qNext) {
                qNext.classList.add('hidden');
                qNext.onclick = nextSlide;
            }

            if (qOptions) {
                qOptions.innerHTML = '';
                q.options.forEach((opt, i) => {
                    const btn = document.createElement('div');
                    btn.className = 'quiz-option';
                    btn.innerHTML = `<span class="option-letter">${String.fromCharCode(65 + i)}</span> <span>${opt}</span>`;
                    btn.onclick = () => selectAnswer(index, i); // Inline OK here in generated internal script, but CSP requires data-on-click for static. This script block is nonce-protected or unsafe-inline allowed.
                    // Actually, for CSP strictness, we should add event listeners manually.
                    // But standard "quiz-option" usually has click handlers attached by runtime or this script.
                    qOptions.appendChild(btn);
                });
            }
        }

        function selectAnswer(qIndex, optIndex) {
            const q = questions[qIndex];
            const qOptions = document.getElementById(`q${qIndex + 1}_options`);
            const qExplanation = document.getElementById(`q${qIndex + 1}_explanation`);
            const qNext = document.getElementById(`q${qIndex + 1}_next`);

            const options = qOptions.children;
            for (let i = 0; i < options.length; i++) {
                options[i].onclick = null;
                options[i].classList.add('disabled');
                if (i === q.correct) options[i].classList.add('correct');
                else if (i === optIndex) options[i].classList.add('incorrect');
            }

            if (optIndex === q.correct) score++;

            if (qExplanation) {
                qExplanation.innerHTML = `<b>${optIndex === q.correct ? 'Correct!' : 'Incorrect.'}</b><br>${q.explanation}`;
                qExplanation.classList.remove('hidden');
            }

            if (qNext) {
                qNext.classList.remove('hidden');
                if (qIndex === 5) { // Last question (index 5)
                    qNext.innerHTML = 'View Results <i class="fas fa-trophy ml-2"></i>';
                    qNext.onclick = showResults; // Standard JS event
                } else {
                    qNext.innerHTML = 'Next Question <i class="fas fa-arrow-right ml-2"></i>';
                    qNext.onclick = () => {
                        nextSlide(); // Move to next slide
                        // loadQuestion(qIndex + 1); // Triggered by showSlide logic
                    };
                }
            }
        }

        function showResults() {
            const finalScorePercent = Math.round((score / 6) * 100);
            const scoreDisplay = document.getElementById('final-score');
            const correctDisplay = document.getElementById('correct-count');
            const incorrectDisplay = document.getElementById('incorrect-count');
            const msgDisplay = document.getElementById('result-message');
            const finishBtn = document.getElementById('finish-btn');

            if (scoreDisplay) scoreDisplay.innerText = `${finalScorePercent}%`;
            if (correctDisplay) correctDisplay.innerText = score;
            if (incorrectDisplay) incorrectDisplay.innerText = 6 - score;

            if (msgDisplay) {
                if (score >= passingScore) {
                    msgDisplay.innerText = "Mastery Achieved! You can now complete the course.";
                    msgDisplay.classList.add('text-green-600');
                    if (finishBtn) {
                        finishBtn.classList.remove('hidden');
                        finishBtn.classList.add('inline-flex');
                    }
                } else {
                    msgDisplay.innerText = "Below passing score. Please review the material and try again.";
                    msgDisplay.classList.add('text-red-600');
                    if (finishBtn) finishBtn.classList.add('hidden');
                }
            }
            showSlide(28); // Results
        }

        function restartQuiz() { startQuiz(); }

        function handleCourseCompletion() {
            // Trigger global completion if available
            if (typeof triggerCourseCompletion === 'function') {
                triggerCourseCompletion(COURSE_ID);
            } else {
                // Fallback to hidden btn
                const completeBtn = document.getElementById('completeBtn'); // Legacy
                if (completeBtn) completeBtn.click();
            }
        }
    </script>
HTML;
    }
}

if (realpath($_SERVER['SCRIPT_FILENAME'] ?? '') !== __FILE__) {
    return;
}

require_once __DIR__ . '/install_access.php';
requireCliForInstallScript();

require_once __DIR__ . '/../config/env.php';
require_once __DIR__ . '/../config/db.php';

echo "Starting Burn Management course insertion...\n";

$htmlContent = getBurnManagementCourseHtml();

try {
    // Initialize DB connection
    $db = getDB();

    // 1. Check if course exists
    $title = "Burn Management";
    $directoryName = "BurnManagement";

    $stmt = $db->prepare("SELECT id FROM courses WHERE title = ?");
    $stmt->execute([$title]);
    $existingCourse = $stmt->fetch();

    if ($existingCourse) {
        // Update existing course
        echo "Updating existing course '{$title}' (ID: {$existingCourse['id']})...\n";
        $stmt = $db->prepare("
            UPDATE courses 
            SET html_content = ?, updated_at = NOW(), duration_hours = 3.0, level = 'advanced'
            WHERE id = ?
        ");
        $stmt->execute([$htmlContent, $existingCourse['id']]);
        echo "Course updated successfully.\n";
    } else {
        // Create new course
        echo "Creating new course '{$title}'...\n";

        // Ensure category exists
        $categoryName = 'Emergency Medicine';
        $stmt = $db->prepare("SELECT id FROM categories WHERE name = ?");
        $stmt->execute([$categoryName]);
        $cat = $stmt->fetch();
        $categoryId = $cat ? $cat['id'] : 1;

        $stmt = $db->prepare("
                INSERT INTO courses (
                    title, description, directory_name, html_content, category, category_id,
                    level, duration_hours, subscription_level, is_active, created_at, updated_at
                ) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, NOW(), NOW())
            ");

        $stmt->execute([
            $title,
            "Comprehensive management of thermal, chemical, and electrical burns, including Parkland Formula and ABA referral criteria.",
            $directoryName,
            $htmlContent,
            $categoryName,
            $categoryId,
            'advanced',
            3.0,
            'free',
            1
        ]);
        echo "Course created successfully.\n";
    }

} catch (Exception $e) {
    echo "Error: " . $e->getMessage() . "\n";
}
