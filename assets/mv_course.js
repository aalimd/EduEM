/**
 * MV Course JavaScript - Mechanical Ventilation Course
 * Handles slide navigation, quiz functionality, and interactions
 */

let currentSlide = 1;
let totalSlides = 10; // Will be set dynamically
let currentQuestion = 0;
let questions = window.quizQuestions || [];

// Copy protection - Client-side only (not effective)
document.addEventListener('keydown', function (e) {
    if (e.ctrlKey || e.metaKey) {
        switch (e.key) {
            case 'c':
            case 'C':
            case 's':
            case 'S':
            case 'u':
            case 'U':
                e.preventDefault();
                alert('Copying content is disabled.');
                break;
        }
    }
});

// Progress tracking
function updateProgress() {
    const progressFill = document.querySelector('.progress-fill');
    if (progressFill) {
        const percentage = ((currentSlide - 1) / (totalSlides - 1)) * 100;
        progressFill.style.width = `${percentage}%`;
    }
}

// Slide navigation
function showSlide(slideNumber) {
    document.querySelectorAll('.slide').forEach(slide => slide.classList.remove('active'));
    const newSlide = document.getElementById(`slide${slideNumber}`);
    if (newSlide) {
        newSlide.classList.add('active');
        currentSlide = slideNumber;
        updateProgress();
        window.scrollTo({ top: 0, behavior: 'smooth' });
    }
}

function nextSlide() {
    if (currentSlide < totalSlides) showSlide(currentSlide + 1);
}

function prevSlide() {
    if (currentSlide > 1) showSlide(currentSlide - 1);
}

// Details functions
function showDetails(type) {
    const detailsContainer = document.getElementById('details');
    if (!detailsContainer) return;

    let content = '';
    switch (type) {
        case 'niv':
            content = `<div class="p-4 bg-blue-50 rounded-lg border-l-4 border-blue-500">
                                <h3 class="font-bold text-xl text-blue-700 mb-2">Key Indications for NIV</h3>
                                <p><strong>Strong Evidence:</strong> Cardiogenic Pulmonary Edema (CPE), COPD Exacerbation.</p>
                                <p><strong>Consider for:</strong> Asthma, post-extubation respiratory failure, pneumonia (in select patients), pre-intubation oxygenation.</p>
                                <p><strong>Criteria:</strong> Patient must be alert, cooperative, and able to protect their own airway.</p>
                               </div>`;
            break;
        case 'imv':
            content = `<div class="p-4 bg-red-50 rounded-lg border-l-4 border-red-500">
                                <h3 class="font-bold text-xl text-red-700 mb-2">Key Indications for Intubation</h3>
                                <p><strong>Airway Protection:</strong> Altered mental status (e.g., GCS < 8), loss of airway reflexes.</p>
                                <p><strong>Failure of Ventilation/Oxygenation:</strong> Hypoxemia or hypercarbia despite maximal NIV or other support, apnea.</p>
                                <p><strong>Anticipated Clinical Course:</strong> Impending airway compromise (e.g., anaphylaxis, inhalation injury), need for deep sedation for procedures.</p>
                               </div>`;
            break;
    }
    detailsContainer.innerHTML = content;
    detailsContainer.scrollIntoView({ behavior: 'smooth', block: 'center' });
}

function showVentDetails(type) {
    const detailsContainer = document.getElementById('details-vent');
    if (!detailsContainer) return;

    let content = '';
    switch (type) {
        case 'mode':
            content = `<div class="p-4 bg-gray-50 rounded-lg border-l-4 border-gray-500">
                                <h3 class="font-bold text-xl text-gray-700 mb-2">Mode: Assist-Control / Volume Control (AC/VC)</h3>
                                <p><strong>What it is:</strong> The ventilator delivers a preset tidal volume with every breath. The patient can trigger a breath (Assist), or if they don't, the ventilator will deliver a breath at the set rate (Control). This is a safe, effective, and common initial mode.</p>
                                <p><strong>Evidence:</strong> AC/VC is a standard initial mode used in major clinical trials like the ARDSNet studies. It ensures a minimum minute ventilation and unloads the work of breathing.</p>
                               </div>`;
            break;
        case 'vt':
            content = `<div class="p-4 bg-green-50 rounded-lg border-l-4 border-green-500">
                                <h3 class="font-bold text-xl text-green-700 mb-2">Tidal Volume (Vₜ)</h3>
                                <p><strong>What it is:</strong> The volume of air delivered with each breath, measured in mL.</p>
                                <p><strong>Physiological Goal:</strong> To achieve adequate ventilation (CO₂ removal) without over-distending the alveoli, which causes barotrauma and volutrauma (Ventilator-Induced Lung Injury - VILI).</p>
                                <p><strong>Evidence (ARDSNet):</strong> The single most important principle is <strong>low tidal volume ventilation</strong>. The landmark ARMA trial showed that a Vₜ of 6 mL/kg ideal body weight (IBW) significantly reduced mortality in ARDS patients compared to 12 mL/kg. This principle has been extrapolated to most ventilated patients.</p>
                                <p><strong>Starting Point:</strong> 6-8 mL/kg based on IBW. For patients with ARDS or severe obstructive disease, start at 6 mL/kg.</p>
                               </div>`;
            break;
        case 'rr':
            content = `<div class="p-4 bg-yellow-50 rounded-lg border-l-4 border-yellow-500">
                                <h3 class="font-bold text-xl text-yellow-700 mb-2">Respiratory Rate (RR)</h3>
                                <p><strong>What it is:</strong> The number of breaths the ventilator delivers per minute.</p>
                                <p><strong>Physiological Goal:</strong> The primary driver of CO₂ removal (minute ventilation = Vₜ x RR). A higher rate blows off more CO₂, lowering serum PaCO₂. A lower rate retains CO₂.</p>
                                <p><strong>Evidence:</strong> Titration of RR is based on end-tidal CO₂ and ABG/VBG results to achieve a target pH (typically >7.25), not necessarily a normal PaCO₂. In obstructive disease (asthma/COPD), a low RR (8-12) is crucial to allow for full exhalation and prevent air-trapping (auto-PEEP).</p>
                                <p><strong>Starting Point:</strong> 14-18 bpm is a safe starting point for most patients.</p>
                               </div>`;
            break;
        case 'peep':
            content = `<div class="p-4 bg-purple-50 rounded-lg border-l-4 border-purple-500">
                                <h3 class="font-bold text-xl text-purple-700 mb-2">Positive End-Expiratory Pressure (PEEP)</h3>
                                <p><strong>What it is:</strong> The amount of pressure maintained in the lungs at the end of exhalation.</p>
                                <p><strong>Physiological Goal:</strong> To prevent alveolar collapse (atelectasis) and recruit collapsed alveoli, which improves the surface area for gas exchange. This improves oxygenation by improving V/Q matching.</p>
                                <p><strong>Evidence:</strong> Higher PEEP is a cornerstone of ARDS management (see ARDSNet PEEP/FiO₂ tables). However, high PEEP can decrease preload and cause hypotension, so it must be used cautiously in unstable patients.</p>
                                <p><strong>Starting Point:</strong> 5 cm H₂O is a physiologic starting point that mimics the effect of our own glottis. Higher levels are used for moderate to severe hypoxemia.</p>
                               </div>`;
            break;
        case 'fio2':
            content = `<div class="p-4 bg-red-50 rounded-lg border-l-4 border-red-500">
                                <h3 class="font-bold text-xl text-red-700 mb-2">Fraction of Inspired Oxygen (FiO₂)</h3>
                                <p><strong>What it is:</strong> The percentage of oxygen in the air delivered to the patient (room air is 21%).</p>
                                <p><strong>Physiological Goal:</strong> To provide enough oxygen to achieve adequate arterial oxygen saturation (SpO₂ > 92%) while avoiding oxygen toxicity.</p>
                                <p><strong>Evidence:</strong> While life-saving, prolonged exposure to high FiO₂ (>60%) can cause oxidative lung injury by generating inflammatory free radicals. The goal is always to use the lowest possible FiO₂ to meet oxygenation goals.</p>
                                <p><strong>Starting Point:</strong> Start at 100% immediately post-intubation to overcome any peri-procedural hypoxia. Wean quickly (within minutes) to the lowest FiO₂ that maintains SpO₂ > 92%.</p>
                               </div>`;
            break;
    }
    detailsContainer.innerHTML = content;
    detailsContainer.scrollIntoView({ behavior: 'smooth', block: 'center' });
}

function showNivDetails(type) {
    const detailsContainer = document.getElementById('details-niv');
    if (!detailsContainer) return;

    let content = '';
    switch (type) {
        case 'cpap':
            content = `<div class="p-4 bg-blue-50 rounded-lg border-l-4 border-blue-500">
                                <h3 class="font-bold text-xl text-blue-700 mb-2">CPAP: Continuous Positive Airway Pressure</h3>
                                <p><strong>Mechanism:</strong> Provides one constant pressure throughout the respiratory cycle to splint open airways, increase functional residual capacity (FRC), and recruit fluid-filled alveoli.</p>
                                <p><strong>Best Use (Evidence):</strong> First-line for cardiogenic pulmonary edema (CPE). Multiple studies show it reduces the need for intubation and improves mortality by decreasing the work of breathing and improving oxygenation.</p>
                                <p><strong>Starting Settings:</strong> Begin at 5-10 cm H₂O and titrate to effect.</p>
                               </div>`;
            break;
        case 'bipap':
            content = `<div class="p-4 bg-green-50 rounded-lg border-l-4 border-green-500">
                                <h3 class="font-bold text-xl text-green-700 mb-2">BiPAP: Bilevel Positive Airway Pressure</h3>
                                <p><strong>Mechanism:</strong> Provides a higher inspiratory pressure (IPAP) and a lower expiratory pressure (EPAP). EPAP recruits alveoli like CPAP, while the IPAP provides pressure support to augment tidal volume and reduce the work of breathing, helping to blow off CO₂.</p>
                                <p><strong>Best Use (Evidence):</strong> First-line for COPD exacerbation. The 3-D trial and others have demonstrated that BiPAP significantly reduces the need for intubation in these patients.</p>
                                <p><strong>Starting Settings:</strong> IPAP 10-12 cm H₂O, EPAP 5-6 cm H₂O. Titrate IPAP to improve ventilation and EPAP to improve oxygenation.</p>
                               </div>`;
            break;
    }
    detailsContainer.innerHTML = content;
    detailsContainer.scrollIntoView({ behavior: 'smooth', block: 'center' });
}

function showAlarmDetails(type) {
    const detailsContainer = document.getElementById('details-alarms');
    if (!detailsContainer) return;

    let content = '';
    switch (type) {
        case 'high':
            content = `<div class="p-4 bg-red-50 rounded-lg border-l-4 border-red-500">
                                <h3 class="font-bold text-xl text-red-700 mb-2">High-Pressure Alarm: D.O.P.E.</h3>
                                <p class="mb-2">There is an <strong>obstruction</strong> somewhere.</p>
                                <ul class="list-disc pl-5 space-y-2">
                                    <li><strong>D</strong>isplacement: ETT has moved (e.g., right mainstem).</li>
                                    <li><strong>O</strong>bstruction: Mucus plug, kinked tube, patient biting tube.</li>
                                    <li><strong>P</strong>neumothorax: A tension pneumothorax is a life-threatening cause.</li>
                                    <li><strong>E</strong>quipment / Stacking: Patient-ventilator dyssynchrony ("bucking"), bronchospasm, ARDS.</li>
                                </ul>
                               </div>`;
            break;
        case 'low':
            content = `<div class="p-4 bg-blue-50 rounded-lg border-l-4 border-blue-500">
                                <h3 class="font-bold text-xl text-blue-700 mb-2">Low-Pressure Alarm: Think Leak</h3>
                                <p class="mb-2">There is a <strong>leak</strong> somewhere.</p>
                                 <ul class="list-disc pl-5 space-y-2">
                                    <li><strong>Disconnection:</strong> The circuit has become disconnected from the patient or ventilator.</li>
                                    <li><strong>Deflated Cuff:</strong> The ETT cuff has a leak or was not fully inflated.</li>
                                    <li><strong>Displacement:</strong> The tube has been partially or fully extubated.</li>
                                    <li><strong>Equipment Failure:</strong> A crack or leak in the ventilator tubing.</li>
                                </ul>
                               </div>`;
            break;
    }
    detailsContainer.innerHTML = content;
    detailsContainer.scrollIntoView({ behavior: 'smooth', block: 'center' });
}

function showSpecialDetails(type) {
    const detailsContainer = document.getElementById('details-special');
    if (!detailsContainer) return;

    let content = '';
    switch (type) {
        case 'obstructive':
            content = `<div class="p-4 bg-yellow-50 rounded-lg border-l-4 border-yellow-500">
                                <h3 class="font-bold text-xl text-yellow-700 mb-2">Obstructive Disease (Asthma/COPD)</h3>
                                <p class="mb-2">The primary goal is to <strong>allow for complete exhalation</strong> to prevent "breath stacking" (auto-PEEP) and subsequent hypotension/barotrauma.</p>
                                <ul class="list-disc pl-5 space-y-2">
                                    <li><strong>Low RR:</strong> Start at 8-12 bpm.</li>
                                    <li><strong>Low I:E Ratio:</strong> Set to 1:4 or 1:5 to maximize expiratory time.</li>
                                    <li><strong>Low Tidal Volume:</strong> 6 mL/kg IBW.</li>
                                    <li><strong>Permissive Hypercapnia:</strong> Tolerate a higher PaCO₂ and lower pH as long as the patient is stable. This is a key evidence-based concept to avoid auto-PEEP.</li>
                                </ul>
                               </div>`;
            break;
        case 'ards':
            content = `<div class="p-4 bg-purple-50 rounded-lg border-l-4 border-purple-500">
                                <h3 class="font-bold text-xl text-purple-700 mb-2">ARDS</h3>
                                <p class="mb-2">The goal is to recruit collapsed, fluid-filled alveoli while preventing overdistension of healthy lung tissue (VILI).</p>
                                <ul class="list-disc pl-5 space-y-2">
                                    <li><strong>Low Tidal Volume:</strong> 4-6 mL/kg IBW is critical (per ARDSNet).</li>
                                    <li><strong>Higher PEEP:</strong> Often require PEEP > 10 cm H₂O to maintain oxygenation, guided by the ARDSNet PEEP/FiO₂ tables.</li>
                                    <li><strong>Monitor Plateau Pressure:</strong> Keep P<sub>plat</sub> < 30 cm H₂O. This is a crucial VILI prevention target.</li>
                                    <li><strong>Prone Positioning:</strong> For moderate-severe ARDS, proning has a mortality benefit (PROSEVA trial).</li>
                                </ul>
                               </div>`;
            break;
    }
    detailsContainer.innerHTML = content;
    detailsContainer.scrollIntoView({ behavior: 'smooth', block: 'center' });
}

// Quiz functions
function loadQuestion() {
    const q = questions[currentQuestion];
    const quizQuestionTitle = document.getElementById('quizQuestionTitle');
    const quizQuestion = document.getElementById('quizQuestion');
    const optionsDiv = document.getElementById('quizOptions');

    if (quizQuestionTitle) quizQuestionTitle.textContent = `Question ${currentQuestion + 1} of ${questions.length}`;
    if (quizQuestion) quizQuestion.textContent = q.question;

    if (optionsDiv) {
        optionsDiv.innerHTML = '';
        q.options.forEach((opt, index) => {
            const div = document.createElement('div');
            div.className = 'quiz-option';
            div.innerHTML = `<span class="font-bold mr-3">${String.fromCharCode(65 + index)}.</span> <div>${opt}</div>`;
            div.onclick = () => selectAnswer(div, index, q.correct, q.explanation);
            optionsDiv.appendChild(div);
        });
    }

    const explanationDiv = document.getElementById('quizExplanation');
    if (explanationDiv) {
        explanationDiv.style.display = 'none';
    }

    const feedbackDiv = document.getElementById('quizFeedback');
    if (feedbackDiv) {
        feedbackDiv.style.display = 'none';
    }

    const nextBtn = document.getElementById('nextBtn');
    if (nextBtn) {
        nextBtn.style.display = 'none';
    }
}

function selectAnswer(element, index, correctIndex, explanation) {
    const isCorrect = index === correctIndex;
    const options = document.querySelectorAll('.quiz-option');

    // Add selected class to the clicked option
    element.classList.add('selected');

    // Show feedback message first
    let feedbackDiv = document.getElementById('quizFeedback');
    if (!feedbackDiv) {
        // Create feedback div if it doesn't exist
        feedbackDiv = document.createElement('div');
        feedbackDiv.id = 'quizFeedback';
        feedbackDiv.className = 'quiz-feedback mt-4 mb-4';
        const quizOptions = document.getElementById('quizOptions');
        if (quizOptions && quizOptions.parentNode) {
            quizOptions.parentNode.insertBefore(feedbackDiv, quizOptions.nextSibling);
        }
    }

    if (isCorrect) {
        element.classList.add('correct');
        feedbackDiv.innerHTML = '<div class="highlight-box success"><h4><i class="fas fa-check-circle"></i> Correct!</h4><p>Well done! Your answer is correct.</p></div>';
        feedbackDiv.style.display = 'block';

        // Show explanation after feedback
        const explanationDiv = document.getElementById('quizExplanation');
        if (explanationDiv) {
            explanationDiv.innerHTML = `<h4><i class="fas fa-info-circle"></i> Explanation</h4><p>${explanation}</p>`;
            explanationDiv.style.display = 'block';
        }

        // Disable all options
        options.forEach(opt => {
            opt.classList.add('disabled');
            opt.onclick = null;
        });

        // Show next button
        const nextBtn = document.getElementById('nextBtn');
        if (nextBtn) {
            nextBtn.style.display = 'inline-flex';
            if (currentQuestion >= questions.length - 1) {
                nextBtn.textContent = 'Finish Quiz';
            }
        }

    } else {
        element.classList.add('incorrect');
        feedbackDiv.innerHTML = '<div class="highlight-box" style="background-color: #fee; border-left: 4px solid var(--danger);"><h4><i class="fas fa-times-circle"></i> Incorrect</h4><p>That\'s not the correct answer. Let\'s review the correct answer below.</p></div>';
        feedbackDiv.style.display = 'block';

        // Show correct answer and explanation
        options.forEach(opt => {
            opt.classList.add('disabled');
            opt.onclick = null;
        });
        options[correctIndex].classList.add('correct');

        const explanationDiv = document.getElementById('quizExplanation');
        if (explanationDiv) {
            explanationDiv.innerHTML = `<h4><i class="fas fa-info-circle"></i> Explanation</h4><p>${explanation}</p>`;
            explanationDiv.style.display = 'block';
        }

        // Show next button
        const nextBtn = document.getElementById('nextBtn');
        if (nextBtn) {
            nextBtn.style.display = 'inline-flex';
            if (currentQuestion >= questions.length - 1) {
                nextBtn.textContent = 'Finish Quiz';
            }
        }
    }
}

function nextQuizQuestion() {
    currentQuestion++;
    if (currentQuestion < questions.length) {
        loadQuestion();
    } else {
        // Quiz is completed, mark course as completed
        markCourseAsCompleted();
        // Completion message will be shown by markCourseAsCompleted()
    }
}

// Course completion functions
function showCompletionMessage() {
    // Hide quiz slide and show completion message
    const quizSlide = document.getElementById('slide9');
    if (quizSlide) quizSlide.classList.remove('active');

    const completionSlide = document.createElement('div');
    completionSlide.className = 'slide active';
    completionSlide.id = 'completionSlide';
    completionSlide.innerHTML = `
        <div class="container">
            <div class="header">
                <h1>Course Completed!</h1>
                <p>Congratulations on finishing the Mechanical Ventilation course</p>
            </div>
            <div class="content text-center">
                <div class="text-6xl text-green-500 mb-6">✓</div>
                <h2 class="section-title">Well Done!</h2>
                <p class="text-xl mb-6">You have successfully completed the Mechanical Ventilation course.</p>
                <p class="mb-8">Your progress has been saved to your dashboard.</p>
                <a href="../../student/courses.php" class="btn">Back to Courses</a>
            </div>
        </div>
    `;
    document.body.appendChild(completionSlide);
}

function markCourseAsCompleted() {
    // Get course ID from global variable
    const courseId = Number(getComputedStyle(document.documentElement).getPropertyValue('--course-id')) || 0;
    const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '';

    // Call the standardized function if available
    if (window.markCourseAsCompleted) {
        window.markCourseAsCompleted(courseId, csrfToken);
        return;
    }

    // Fallback implementation
    if (!courseId) {
        alert('Course ID not found. Please refresh the page and try again.');
        return;
    }

    // Create FormData object to send the completion data
    const formData = new FormData();
    formData.append('course_id', courseId);
    formData.append('csrf_token', csrfToken);

    // Show loading state
    const completionButtons = document.querySelectorAll('.complete-btn');
    completionButtons.forEach(button => {
        button.disabled = true;
        button.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Completing...';
    });

    // Send the data using fetch API with proper headers - use relative path
    const updateProgressPath = '../../student/update_progress.php';
    fetch(updateProgressPath, {
        method: 'POST',
        body: formData,
        headers: {
            'X-Requested-With': 'XMLHttpRequest'
        }
    })
        .then(response => {
            if (response.ok) {
                return response.json();
            }
            throw new Error('Network response was not ok.');
        })
        .then(data => {
            if (data.success) {
                // Show success message
                showSuccessMessage('Course completed successfully!');
                // Hide the completion button
                completionButtons.forEach(button => button.style.display = 'none');
            } else {
                throw new Error(data.message || 'Failed to complete course');
            }
        })
        .catch(error => {
            console.error('Error:', error);
            alert('Error: ' + error.message);
            // Re-enable buttons
            completionButtons.forEach(button => {
                button.disabled = false;
                button.innerHTML = '<i class="fas fa-check"></i> Mark as Complete';
            });
        });
}

function showSuccessMessage(message) {
    alert("🎉 " + message + " \n\nYou can now view your progress in the dashboard!");
    // Redirect to courses page after a short delay
    setTimeout(() => {
        window.location.href = "../../student/courses.php";
    }, 2000);
}

function handleCourseCompletion() {
    // Get course ID from global variable
    const courseId = Number(getComputedStyle(document.documentElement).getPropertyValue('--course-id')) || 0;
    const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '';

    // Validate course ID
    if (!courseId) {
        alert('Course ID not found. Please refresh the page and try again.');
        return;
    }

    // Create FormData object to send the completion data
    const formData = new FormData();
    formData.append('course_id', courseId);
    formData.append('csrf_token', csrfToken);

    // Show loading state
    const completionButtons = document.querySelectorAll('.complete-btn');
    completionButtons.forEach(button => {
        button.disabled = true;
        button.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Completing...';
    });

    // Send the data using fetch API with proper headers - use relative path
    const updateProgressPath2 = '../../student/update_progress.php';
    fetch(updateProgressPath2, {
        method: 'POST',
        body: formData,
        headers: {
            'X-Requested-With': 'XMLHttpRequest'
        }
    })
        .then(response => {
            if (response.ok) {
                return response.json();
            }
            throw new Error('Network response was not ok.');
        })
        .then(data => {
            if (data.success) {
                // Show success message
                showSuccessMessage('Course completed successfully!');
                // Hide the completion button
                completionButtons.forEach(button => button.style.display = 'none');
            } else {
                throw new Error(data.message || 'Failed to complete course');
            }
        })
        .catch(error => {
            console.error('Error:', error);
            alert('Error: ' + error.message);
            // Re-enable buttons
            completionButtons.forEach(button => {
                button.disabled = false;
                button.innerHTML = '<i class="fas fa-check"></i> Mark as Complete';
            });
        });
}

// Utility functions
function startQuiz() {
    currentQuestion = 0;
    loadQuestion();
    showSlide(9);
}

function resetPresentation() {
    // Reset details if any
    const detailsContainers = ['details', 'details-vent', 'details-niv', 'details-alarms', 'details-special'];
    detailsContainers.forEach(id => {
        const container = document.getElementById(id);
        if (container) container.innerHTML = '';
    });
    showSlide(1);
}

function closeAuthorBox() {
    const authorBox = document.getElementById('author-box');
    if (authorBox) authorBox.style.display = 'none';
}

// Initialize when DOM is loaded
document.addEventListener('DOMContentLoaded', () => {
    // Set total slides dynamically
    const allSlides = document.querySelectorAll('.slide');
    totalSlides = allSlides.length;

    showSlide(1);

    // Set course ID in CSS variable
    const courseId = Number(getComputedStyle(document.documentElement).getPropertyValue('--course-id')) || 0;
    document.documentElement.style.setProperty('--course-id', courseId);
});
