<?php
// Insert "Allergy and Anaphylaxis" Course
// Run this script from the command line or browser to add the course

require_once __DIR__ . '/install_access.php';
requireCliForInstallScript();

// Check if running from CLI or web
// Load environment and DB connection
require_once __DIR__ . '/../config/env.php';
require_once __DIR__ . '/../config/db.php';
$isCli = (php_sapi_name() === 'cli');
if (!$isCli) {
    echo "<pre>";
}

echo "Starting course insertion...\n";

// HTML Content for the course
// Using Heredoc for cleaner HTML injection
$htmlContent = <<<'HTML'
    <div class="progress-bar">
        <div class="progress-fill"></div>
    </div>

    <!-- Slide 1: Introduction -->
    <div class="slide active" id="slide1">
        <div class="container">
            <div class="header">
                <h1 class="animate-bounce"><i class="fas fa-allergies"></i> Allergy & Anaphylaxis</h1>
                <p>Recognition and Immediate Management</p>
            </div>
            <div class="content">
                <div class="grid grid-cols-1 md:grid-cols-2 gap-12 items-center">
                    <div>
                        <h2 class="section-title">Course Overview</h2>
                        <p class="text-xl leading-relaxed text-gray-600 dark:text-gray-300">
                            Anaphylaxis is a severe, potentially life-threatening allergic reaction. 
                            Rapid recognition and immediate intervention with Epinephrine are critical for survival.
                            This course covers pathophysiology, triggers, clinical presentation, and emergency management.
                        </p>
                        <div class="mt-8 flex gap-4">
                            <button class="btn" onclick="nextSlide()">Start Course <i class="fas fa-arrow-right"></i></button>
                        </div>
                    </div>
                    <div class="icon-grid" style="margin: 0;">
                        <div class="icon-card">
                            <i class="fas fa-syringe"></i>
                            <h3 class="text-xl font-bold">Epinephrine First</h3>
                            <p class="text-sm">The only life-saving medication</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Slide 2: Pathophysiology -->
    <div class="slide" id="slide2">
        <div class="container">
            <div class="header">
                <h1>Pathophysiology</h1>
                <p>The Immune Storm</p>
            </div>
            <div class="content">
                <h2 class="section-title">IgE-Mediated Reaction</h2>
                <div class="grid-2">
                    <div class="icon-card">
                        <i class="fas fa-shield-virus"></i>
                        <h3 class="font-bold text-xl mb-3">Sensitization</h3>
                        <p class="text-sm">First exposure: Immune system creates specific IgE antibodies against the allergen.</p>
                    </div>
                    <div class="icon-card">
                        <i class="fas fa-bomb"></i>
                        <h3 class="font-bold text-xl mb-3">Degranulation</h3>
                        <p class="text-sm">Re-exposure: IgE triggers Mast cells and Basophils to release Histamine and other mediators.</p>
                    </div>
                </div>
                <div class="highlight-box warning mt-8">
                    <p class="font-bold"><i class="fas fa-exclamation-triangle mr-2"></i> Result: Systemic vasodilation, removing vascular tone (Shock) and bronchoconstriction (Respiratory Distress).</p>
                </div>
                <div class="nav-buttons">
                    <button class="btn btn-secondary" onclick="prevSlide()">Back</button>
                    <button class="btn" onclick="nextSlide()">Triggers <i class="fas fa-arrow-right"></i></button>
                </div>
            </div>
        </div>
    </div>

    <!-- Slide 3: Common Triggers -->
    <div class="slide" id="slide3">
        <div class="container">
            <div class="header">
                <h1>Common Triggers</h1>
                <p>Know the Culprits</p>
            </div>
            <div class="content">
                <h2 class="section-title">Frequent Allergens</h2>
                <div class="grid-2">
                    <div class="card">
                        <h4 class="font-bold text-primary"><i class="fas fa-utensils mr-2"></i> Foods</h4>
                        <ul class="list-disc pl-5 mt-2 space-y-1">
                            <li>Peanuts & Tree Nuts</li>
                            <li>Shellfish & Fish</li>
                            <li>Milk, Eggs, Soy, Wheat</li>
                        </ul>
                    </div>
                    <div class="card">
                        <h4 class="font-bold text-success"><i class="fas fa-pills mr-2"></i> Medications</h4>
                        <ul class="list-disc pl-5 mt-2 space-y-1">
                            <li>Antibiotics (Penicillins, Cephalosporins)</li>
                            <li>NSAIDs (Aspirin, Ibuprofen)</li>
                            <li>Radiocontrast Media</li>
                        </ul>
                    </div>
                    <div class="card">
                        <h4 class="font-bold text-warning"><i class="fas fa-spider mr-2"></i> Insect Stings</h4>
                        <ul class="list-disc pl-5 mt-2 space-y-1">
                            <li>Bees, Wasps, Hornets</li>
                            <li>Fire Ants</li>
                        </ul>
                    </div>
                    <div class="card">
                        <h4 class="font-bold text-gray-500"><i class="fas fa-hand-holding-medical mr-2"></i> Others</h4>
                        <ul class="list-disc pl-5 mt-2 space-y-1">
                            <li>Latex</li>
                            <li>Exercise-induced</li>
                            <li>Idiopathic (Unknown cause)</li>
                        </ul>
                    </div>
                </div>
                <div class="nav-buttons mt-8">
                    <button class="btn btn-secondary" onclick="prevSlide()">Back</button>
                    <button class="btn" onclick="nextSlide()">Symptoms <i class="fas fa-arrow-right"></i></button>
                </div>
            </div>
        </div>
    </div>

    <!-- Slide 4: Signs & Symptoms -->
    <div class="slide" id="slide4">
        <div class="container">
            <div class="header">
                <h1>Clinical Presentation</h1>
                <p>Recognizing Anaphylaxis</p>
            </div>
            <div class="content">
                <h2 class="section-title">Multi-System Involvement</h2>
                <div class="grid-2">
                    <div class="icon-card">
                        <i class="fas fa-hand-dots"></i>
                        <h3 class="font-bold text-lg">Cutaneous (80-90%)</h3>
                        <p class="text-xs">Hives (Urticaria), Itching (Pruritus), Flushing, Swelling (Angioedema).</p>
                    </div>
                    <div class="icon-card">
                        <i class="fas fa-lungs"></i>
                        <h3 class="font-bold text-lg">Respiratory (70%)</h3>
                        <p class="text-xs">Shortness of breath, Wheezing, Stridor (Upper airway), Cough.</p>
                    </div>
                    <div class="icon-card">
                        <i class="fas fa-heart-crack"></i>
                        <h3 class="font-bold text-lg">Cardiovascular (10-45%)</h3>
                        <p class="text-xs">Hypotension (Shock), Tachycardia, Dizziness, Syncope.</p>
                    </div>
                    <div class="icon-card">
                        <i class="fas fa-stomach-sick"></i>
                        <h3 class="font-bold text-lg">Gastrointestinal (30-45%)</h3>
                        <p class="text-xs">Nausea, Vomiting, Abdominal Pain, Diarrhea.</p>
                    </div>
                </div>
                <div class="highlight-box danger mt-6">
                    <p class="font-bold text-center">Diagnostic Criteria</p>
                    <p class="text-sm text-center">Acute onset (minutes to hours) with skin/mucosal invovlement AND either Respiratory compromise OR Reduced BP.</p>
                </div>
                <div class="nav-buttons">
                    <button class="btn btn-secondary" onclick="prevSlide()">Back</button>
                    <button class="btn" onclick="nextSlide()">Management <i class="fas fa-arrow-right"></i></button>
                </div>
            </div>
        </div>
    </div>

    <!-- Slide 5: Management - ABCDE -->
    <div class="slide" id="slide5">
        <div class="container">
            <div class="header">
                <h1>Immediate Management</h1>
                <p>Act Fast, Save Life</p>
            </div>
            <div class="content">
                <h2 class="section-title">The ABCs</h2>
                <div class="space-y-4">
                    <div class="card flex items-center gap-4">
                        <div class="bg-blue-100 p-3 rounded-full text-blue-600 font-bold text-xl w-12 h-12 flex items-center justify-center">A</div>
                        <div>
                            <h4 class="font-bold">Airway</h4>
                            <p class="text-sm">Assess for patency. Look for stridor/tongue swelling. Early intubation if threatened.</p>
                        </div>
                    </div>
                    <div class="card flex items-center gap-4">
                        <div class="bg-blue-100 p-3 rounded-full text-blue-600 font-bold text-xl w-12 h-12 flex items-center justify-center">B</div>
                        <div>
                            <h4 class="font-bold">Breathing</h4>
                            <p class="text-sm">High-flow oxygen (15L/min NRB). Nebulized Albuterol for wheezing.</p>
                        </div>
                    </div>
                    <div class="card flex items-center gap-4">
                        <div class="bg-blue-100 p-3 rounded-full text-blue-600 font-bold text-xl w-12 h-12 flex items-center justify-center">C</div>
                        <div>
                            <h4 class="font-bold">Circulation</h4>
                            <p class="text-sm">IV Access. Fluid bolus (20ml/kg) for hypotension. Cardiac monitoring.</p>
                        </div>
                    </div>
                    <div class="card flex items-center gap-4">
                        <div class="bg-red-100 p-3 rounded-full text-red-600 font-bold text-xl w-12 h-12 flex items-center justify-center">D</div>
                        <div>
                            <h4 class="font-bold text-red-600">Discontinue Trigger & DRUG</h4>
                            <p class="text-sm font-bold">Stop any infusion if suspected. GIVE EPINEPHRINE IMMEDIATELY.</p>
                        </div>
                    </div>
                    <div class="card flex items-center gap-4">
                        <div class="bg-blue-100 p-3 rounded-full text-blue-600 font-bold text-xl w-12 h-12 flex items-center justify-center">E</div>
                        <div>
                            <h4 class="font-bold">Exposure/Position</h4>
                            <p class="text-sm">Remove stinger if present. <b>Supine position</b> with legs elevated. Do NOT sit/stand up (risk of empty ventricle syndrome).</p>
                        </div>
                    </div>
                </div>
                <div class="nav-buttons mt-6">
                    <button class="btn btn-secondary" onclick="prevSlide()">Back</button>
                    <button class="btn" onclick="nextSlide()">Epinephrine <i class="fas fa-arrow-right"></i></button>
                </div>
            </div>
        </div>
    </div>

    <!-- Slide 6: Epinephrine -->
    <div class="slide" id="slide6">
        <div class="container">
            <div class="header">
                <h1>Epinephrine</h1>
                <p>The First-Line Treatment</p>
            </div>
            <div class="content">
                <center>
                    <div class="highlight-box success inline-block px-8 py-4 mb-6">
                        <h2 class="text-2xl font-bold m-0"><i class="fas fa-check-circle"></i> No Absolute Contraindication in Anaphylaxis</h2>
                    </div>
                </center>
                <div class="grid-2">
                    <div class="card border-l-4 border-blue-500">
                        <h3 class="font-bold text-xl mb-2">Adult Dose</h3>
                        <p class="text-4xl font-black text-blue-600 mb-2">0.3 - 0.5 mg</p>
                        <p class="text-sm text-gray-500">IM (Intramuscular) into Anterolateral Thigh</p>
                        <p class="text-xs text-gray-400 mt-2">Concentration: 1:1,000 (1mg/ml)</p>
                    </div>
                    <div class="card border-l-4 border-green-500">
                        <h3 class="font-bold text-xl mb-2">Pediatric Dose</h3>
                        <p class="text-4xl font-black text-green-600 mb-2">0.01 mg/kg</p>
                        <p class="text-sm text-gray-500">Max dose 0.3 mg (pre-pubertal)</p>
                        <p class="text-xs text-gray-400 mt-2">Max dose 0.5 mg (teenagers)</p>
                    </div>
                </div>
                <div class="mt-6 p-4 bg-gray-100 rounded-lg">
                    <h4 class="font-bold"><i class="fas fa-repeat mr-2"></i> Repeat Dosing</h4>
                    <p class="text-sm">Can repeat every 5-15 minutes if symptoms persist or reoccur. Most respond to 1-2 doses.</p>
                </div>
                <div class="nav-buttons mt-6">
                    <button class="btn btn-secondary" onclick="prevSlide()">Back</button>
                    <button class="btn" onclick="nextSlide()">Adjuncts <i class="fas fa-arrow-right"></i></button>
                </div>
            </div>
        </div>
    </div>

    <!-- Slide 7: Adjunctive Therapies -->
    <div class="slide" id="slide7">
        <div class="container">
            <div class="header">
                <h1>Adjunctive Therapies</h1>
                <p>Second-Line Treatments</p>
            </div>
            <div class="content">
                <h2 class="section-title">NEVER Substitute for Epinephrine</h2>
                <div class="grid-2">
                    <div class="icon-card">
                        <i class="fas fa-capsules"></i>
                        <h4 class="font-bold">Antihistamines</h4>
                        <p class="text-xs mb-2">H1 Blockers: Diphenhydramine (Benadryl) 25-50mg IV/IM/PO</p>
                        <p class="text-xs">H2 Blockers: Famotidine (Pepcid) 20mg IV</p>
                        <span class="text-[10px] text-gray-400 italic">Relieves itching/hives only. Does not treat shock or airway.</span>
                    </div>
                    <div class="icon-card">
                        <i class="fas fa-tablets"></i>
                        <h4 class="font-bold">Corticosteroids</h4>
                        <p class="text-xs mb-2">Methylprednisolone (Solu-Medrol) 125mg IV</p>
                        <p class="text-xs">Prednisone 50mg PO</p>
                        <span class="text-[10px] text-gray-400 italic">May prevent biphasic reaction (delayed recurrence), but onset takes hours.</span>
                    </div>
                    <div class="icon-card">
                        <i class="fas fa-prescription-bottle-alt"></i>
                        <h4 class="font-bold">Bronchodilators</h4>
                        <p class="text-xs">Albuterol Nebulizer</p>
                        <p class="text-xs text-gray-400">For persistent wheezing despite Epinephrine.</p>
                    </div>
                    <div class="icon-card">
                        <i class="fas fa-heartbeat"></i>
                        <h4 class="font-bold">Glucagon</h4>
                        <p class="text-xs">For patients on Beta-Blockers who don't respond to Epi.</p>
                        <p class="text-xs text-gray-400">1-5 mg IV over 5 min.</p>
                    </div>
                </div>
                <div class="nav-buttons mt-8">
                    <button class="btn btn-secondary" onclick="prevSlide()">Back</button>
                    <button class="btn" onclick="nextSlide()">Quiz <i class="fas fa-arrow-right"></i></button>
                </div>
            </div>
        </div>
    </div>

    <!-- Slide 8: Quiz Intro -->
    <div class="slide" id="slide8">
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
                    <button class="btn btn-lg" onclick="startQuiz()">Start Quiz <i class="fas fa-play ml-2"></i></button>
                </center>
                <div class="nav-buttons justify-start">
                    <button class="btn btn-secondary" onclick="prevSlide()">Review Content</button>
                </div>
            </div>
        </div>
    </div>

    <!-- Quiz Question Slides (Generated dynamically or hardcoded) -->
    <!-- Q1 -->
    <div class="slide" id="slide9">
        <div class="container">
            <div class="header"><h1>Question 1</h1></div>
            <div class="content">
                <h3 class="text-xl font-bold mb-6" id="q1_text">What is the FIRST-LINE medication for Anaphylaxis?</h3>
                <div class="space-y-3" id="q1_options"></div>
                <div id="q1_explanation" class="hidden mt-6 p-4 bg-blue-50 rounded-lg text-sm border-l-4 border-blue-500"></div>
                <div class="mt-8 flex justify-end">
                    <button id="q1_next" class="btn hidden">Next</button>
                </div>
            </div>
        </div>
    </div>

    <!-- Q2 -->
    <div class="slide" id="slide10">
        <div class="container">
            <div class="header"><h1>Question 2</h1></div>
            <div class="content">
                <h3 class="text-xl font-bold mb-6" id="q2_text">Which symptom involves the cutoff for Respiratory system compromise?</h3>
                <div class="space-y-3" id="q2_options"></div>
                <div id="q2_explanation" class="hidden mt-6 p-4 bg-blue-50 rounded-lg text-sm border-l-4 border-blue-500"></div>
                <div class="mt-8 flex justify-end">
                    <button id="q2_next" class="btn hidden">Next</button>
                </div>
            </div>
        </div>
    </div>

    <!-- Q3 -->
    <div class="slide" id="slide11">
        <div class="container">
            <div class="header"><h1>Question 3</h1></div>
            <div class="content">
                <h3 class="text-xl font-bold mb-6" id="q3_text">What is the correct IM Epinephrine dose for an adult?</h3>
                <div class="space-y-3" id="q3_options"></div>
                <div id="q3_explanation" class="hidden mt-6 p-4 bg-blue-50 rounded-lg text-sm border-l-4 border-blue-500"></div>
                <div class="mt-8 flex justify-end">
                    <button id="q3_next" class="btn hidden">Next</button>
                </div>
            </div>
        </div>
    </div>

    <!-- Q4 -->
    <div class="slide" id="slide12">
        <div class="container">
            <div class="header"><h1>Question 4</h1></div>
            <div class="content">
                <h3 class="text-xl font-bold mb-6" id="q4_text">Why should an anaphylactic patient NOT sit or stand up suddenly?</h3>
                <div class="space-y-3" id="q4_options"></div>
                <div id="q4_explanation" class="hidden mt-6 p-4 bg-blue-50 rounded-lg text-sm border-l-4 border-blue-500"></div>
                <div class="mt-8 flex justify-end">
                    <button id="q4_next" class="btn hidden">Next</button>
                </div>
            </div>
        </div>
    </div>

    <!-- Q5 -->
    <div class="slide" id="slide13">
        <div class="container">
            <div class="header"><h1>Question 5</h1></div>
            <div class="content">
                <h3 class="text-xl font-bold mb-6" id="q5_text">How often can you repeat Epinephrine dosing?</h3>
                <div class="space-y-3" id="q5_options"></div>
                <div id="q5_explanation" class="hidden mt-6 p-4 bg-blue-50 rounded-lg text-sm border-l-4 border-blue-500"></div>
                <div class="mt-8 flex justify-end">
                    <button id="q5_next" class="btn hidden">Next</button>
                </div>
            </div>
        </div>
    </div>

    <!-- Results Slide -->
    <div class="slide" id="slide14">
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
                        <div class="bg-green-100 p-4 rounded-lg">
                            <i class="fas fa-check text-green-600 mb-1"></i>
                            <div class="font-bold text-green-700">Correct</div>
                            <div class="text-2xl" id="correct-count">0</div>
                        </div>
                        <div class="bg-red-100 p-4 rounded-lg">
                            <i class="fas fa-times text-red-600 mb-1"></i>
                            <div class="font-bold text-red-700">Incorrect</div>
                            <div class="text-2xl" id="incorrect-count">0</div>
                        </div>
                    </div>

                    <button class="btn btn-secondary mr-4" onclick="restartQuiz()"><i class="fas fa-rotate-left mr-2"></i> Retry Quiz</button>
                    <button id="finish-btn" class="btn hidden" onclick="handleCourseCompletion()"><i class="fas fa-check-circle mr-2"></i> Complete Course</button>
                </div>
            </div>
        </div>
    </div>

    <script>
        let currentSlide = 1;
        const totalSlides = 14;

        function showSlide(n) {
            const currentObj = document.getElementById(`slide${currentSlide}`);
            if (currentObj) currentObj.classList.remove('active');

            currentSlide = n;
            const nextObj = document.getElementById(`slide${currentSlide}`);
            if (nextObj) nextObj.classList.add('active');

            document.querySelector('.progress-fill').style.width = `${(currentSlide / totalSlides) * 100}%`;
            window.scrollTo(0, 0);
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
        const passingScore = 4; // 80%

        const questions = [
            { text: "What is the FIRST-LINE medication for Anaphylaxis?", options: ["Benadryl (Diphenhydramine)", "Solu-Medrol (Steroids)", "Epinephrine", "Albuterol"], correct: 2, explanation: "Epinephrine is the ONLY medication that reverses shock and airway edema. Antihistamines and Steroids are adjuncts and do not treat life-threatening symptoms." },
            { text: "Which symptom involves the cutoff for Respiratory system compromise?", options: ["Runny nose", "Sneezing", "Stridor / Wheezing", "Itchy throat"], correct: 2, explanation: "Stridor and Wheezing indicate airway obstruction or bronchoconstriction, hallmarks of severe anaphylaxis." },
            { text: "What is the correct IM Epinephrine dose for an adult?", options: ["0.1 mg", "0.3 - 0.5 mg", "1 mg", "0.01 mg/kg"], correct: 1, explanation: "The standard adult dose is 0.3 to 0.5 mg of 1:1,000 concentration IM." },
            { text: "Why should an anaphylactic patient NOT sit or stand up suddenly?", options: ["Risk of dizziness", "Risk of Empty Ventricle Syndrome (Cardiac Arrest)", "It increases heart rate too much", "It causes nausea"], correct: 1, explanation: "Upright posture can lead to fatal 'Empty Ventricle Syndrome' due to profound vasodilation and lack of venous return." },
            { text: "How often can you repeat Epinephrine dosing?", options: ["Every 5-15 minutes", "Every hour", "Only once", "Every 2 minutes"], correct: 0, explanation: "Epinephrine can be repeated every 5-15 minutes if symptoms persist or recur." }
        ];

        function startQuiz() {
            score = 0;
            showSlide(9); // Slide 9 is Q1
            loadQuestion(0);
        }

        function loadQuestion(index) {
            const q = questions[index];
            const slideId = 9 + index; // Q1 starts at slide 9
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
                    btn.onclick = () => selectAnswer(index, i);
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
                if (qIndex === 4) { // Last question
                    qNext.innerHTML = 'View Results <i class="fas fa-trophy ml-2"></i>';
                    qNext.onclick = showResults;
                } else {
                    qNext.innerHTML = 'Next Question <i class="fas fa-arrow-right ml-2"></i>';
                    qNext.onclick = () => {
                        nextSlide();
                        loadQuestion(qIndex + 1);
                    };
                }
            }
        }

        function showResults() {
            const finalScorePercent = Math.round((score / 5) * 100);
            const scoreDisplay = document.getElementById('final-score');
            const correctDisplay = document.getElementById('correct-count');
            const incorrectDisplay = document.getElementById('incorrect-count');
            const msgDisplay = document.getElementById('result-message');
            const finishBtn = document.getElementById('finish-btn');

            if (scoreDisplay) scoreDisplay.innerText = `${finalScorePercent}%`;
            if (correctDisplay) correctDisplay.innerText = score;
            if (incorrectDisplay) incorrectDisplay.innerText = 5 - score;

            if (msgDisplay) {
                if (score >= passingScore) {
                    msgDisplay.innerText = "Mastery Achieved! You can now complete the course.";
                    msgDisplay.classList.add('text-green-600');
                    if (finishBtn) {
                        finishBtn.classList.remove('hidden');
                        finishBtn.classList.add('inline-flex'); // Ensure it displays correctly
                    }
                } else {
                    msgDisplay.innerText = "Below passing score (80%). Please review the material and try again.";
                    msgDisplay.classList.add('text-red-600');
                    if (finishBtn) finishBtn.classList.add('hidden');
                }
            }

            showSlide(14); // Results slide
        }

        function restartQuiz() { startQuiz(); }

        function handleCourseCompletion() {
            const completeBtn = document.getElementById('completeBtn');
            if (completeBtn) {
                completeBtn.click();
            } else {
                alert('Completion function not found. Please contact support.');
            }
        }
    </script>
HTML;

try {
    // Initialize DB connection
    $db = getDB();

    // 1. Check if course exists
    $title = "Allergy and Anaphylaxis";
    $directoryName = "AllergyAnaphylaxis";

    $stmt = $db->prepare("SELECT id FROM courses WHERE title = ?");
    $stmt->execute([$title]);
    $existingCourse = $stmt->fetch();

    if ($existingCourse) {
        // Update existing course
        echo "Updating existing course '{$title}'...\n";
        $stmt = $db->prepare("
            UPDATE courses 
            SET html_content = ?, updated_at = NOW() 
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
            "Comprehensive guide to recognizing and managing Anaphylaxis, including Epinephrine administration.",
            $directoryName,
            $htmlContent,
            $categoryName,
            $categoryId,
            'beginner',
            1,
            'all',
            1
        ]);
        echo "Course created successfully.\n";
    }

} catch (Exception $e) {
    echo "Error: " . $e->getMessage() . "\n";
}
