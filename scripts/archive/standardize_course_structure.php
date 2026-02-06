<?php
/**
 * Course Standardization Script
 * Ensures all courses follow the exact structure:
 * - 20 study slides + 5 MCQ slides = 25 total slides
 * - 5 multiple choice questions per course
 * - Standardized navigation and functionality
 */

// Configuration
$targetStudySlides = 20;
$targetMCQSlides = 5;
$totalTargetSlides = $targetStudySlides + $targetMCQSlides;

// Get all course directories
$coursesDir = '../courses';
$courseDirs = array_filter(glob($coursesDir . '/*'), 'is_dir');

$standardized = 0;
$errors = [];

echo "Starting course standardization to 25 slides (20 study + 5 MCQ)...\n\n";

foreach ($courseDirs as $courseDir) {
    $courseName = basename($courseDir);
    $indexPath = $courseDir . '/index.php';

    if (!file_exists($indexPath)) {
        $errors[] = "$courseName: index.php not found";
        continue;
    }

    echo "Processing: $courseName\n";

    // Read the current course content
    $content = file_get_contents($indexPath);

    // Extract current slide count
    if (preg_match('/const totalSlides = (\d+)/', $content, $matches)) {
        $currentSlides = (int)$matches[1];
        echo "  Current slides: $currentSlides\n";

        if ($currentSlides == $totalTargetSlides) {
            echo "  Already standardized\n";
            continue;
        }
    } else {
        $errors[] = "$courseName: Could not find totalSlides variable";
        continue;
    }

    // Extract course topic for content generation
    $topic = ucwords(str_replace(['_', '-'], ' ', $courseName));

    // Generate standardized content based on course topic
    $newContent = generateStandardizedCourse($content, $topic, $courseName);

    // Write the standardized content
    if (file_put_contents($indexPath, $newContent)) {
        echo "  Successfully standardized to 25 slides\n";
        $standardized++;
    } else {
        $errors[] = "$courseName: Failed to write standardized content";
    }
}

echo "\nStandardization complete!\n";
echo "Courses standardized: $standardized\n";
echo "Total courses processed: " . count($courseDirs) . "\n";

if (!empty($errors)) {
    echo "\nErrors encountered:\n";
    foreach ($errors as $error) {
        echo "- $error\n";
    }
}

function generateStandardizedCourse($originalContent, $topic, $courseName) {
    // Extract existing elements that should be preserved
    $courseIdMatch = [];
    preg_match('/const CURRENT_COURSE_ID = Number\([^)]+\) \|\| (\d+)/', $originalContent, $courseIdMatch);
    $courseId = $courseIdMatch[1] ?? '0';

    // Extract color scheme
    $primaryColor = '#6b7280'; // Default gray
    if (preg_match('/--primary: ([^;]+)/', $originalContent, $colorMatch)) {
        $primaryColor = $colorMatch[1];
    }

    // Generate standardized course structure
    $standardizedCourse = generateCourseTemplate($topic, $courseName, $courseId, $primaryColor);

    return $standardizedCourse;
}

function generateCourseTemplate($topic, $courseName, $courseId, $primaryColor) {
    $topicLower = strtolower(str_replace(' ', '', $topic));

    // Generate topic-specific content
    $studySlidesContent = generateStudySlides($topic, $courseName);
    $mcqContent = generateMCQContent($topic, $courseName);

    $template = '<?php
// Protect this course content
require_once \'../../includes/course_auth.php\';

// Set the content type to HTML
header(\'Content-Type: text/html; charset=utf-8\');

// Add security headers
header(\'X-Frame-Options: DENY\');
header(\'X-Content-Type-Options: nosniff\');
header(\'X-XSS-Protection: 1; mode=block\');
header(\'Referrer-Policy: no-referrer\');
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="<?php echo isset($_SESSION[\'csrf_token\']) ? htmlspecialchars($_SESSION[\'csrf_token\']) : \'\'; ?>">
    <title>' . $topic . ' Evaluation and Management</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.3/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="../../assets/script.js"></script>
    <style>
        :root {
            --primary: ' . $primaryColor . ';
            --secondary: #4b5563;
            --success: #22c55e;
            --warning: #f59e0b;
            --info: #06b6d4;
            --light: #fefefe;
            --dark: #0f172a;
            --accent: #9ca3af;
            --course-id: ' . $courseId . ';
        }

        html { scroll-behavior: smooth; }
        body {
            font-family: \'Inter\', sans-serif;
            background-color: var(--light);
            color: var(--dark);
            -webkit-font-smoothing: antialiased;
            -moz-osx-font-smoothing: grayscale;
        }

        .slide {
            min-height: 100vh;
            width: 100%;
            display: none;
            align-items: center;
            justify-content: center;
            padding: 2rem 1rem;
            transition: opacity 0.5s ease-in-out;
        }

        .slide.active {
            display: flex;
            animation: fadeIn 0.6s ease-in-out;
        }

        .container {
            max-width: 1200px;
            width: 100%;
            background: white;
            border-radius: 16px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.1);
            overflow: hidden;
        }

        .header {
            background: linear-gradient(135deg, var(--primary), var(--secondary));
            color: white;
            padding: 2.5rem;
            text-align: center;
            position: relative;
        }

        .header h1 {
            font-size: clamp(2rem, 5vw, 2.8rem);
            font-weight: 700;
            margin-bottom: 0.5rem;
        }

        .header p {
            font-size: clamp(1rem, 3vw, 1.3rem);
            opacity: 0.9;
        }

        .content {
            padding: clamp(1.5rem, 5vw, 3rem);
        }

        .section-title {
            color: var(--primary);
            font-size: clamp(1.5rem, 4vw, 2rem);
            margin-bottom: 1.5rem;
            border-left: 5px solid var(--primary);
            padding-left: 1rem;
            font-weight: 600;
        }

        .icon-container {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 1.5rem;
            margin: 2rem 0;
        }

        .icon-card {
            background: var(--light);
            border-radius: 12px;
            padding: 1.5rem;
            text-align: center;
            transition: transform 0.3s ease, box-shadow 0.3s ease, border-color 0.3s ease;
            cursor: pointer;
            border: 2px solid transparent;
        }

        .icon-card:hover {
            box-shadow: 0 12px 24px rgba(0,0,0,0.15);
            border-color: var(--primary);
        }

        .btn {
            background: var(--primary);
            color: white;
            border: none;
            padding: 0.85rem 1.75rem;
            border-radius: 8px;
            cursor: pointer;
            font-size: 1rem;
            font-weight: 500;
            transition: background 0.3s ease, transform 0.3s ease, box-shadow 0.3s ease;
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
        }

        .btn:hover {
            background: var(--secondary);
            box-shadow: 0 4px 15px rgba(0,0,0,0.3);
        }

        .btn-secondary {
            background: #64748b;
        }

        .btn-secondary:hover {
            background: #475569;
        }

        .progress-bar {
            height: 5px;
            background: #e5e7eb;
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            z-index: 1000;
        }

        .progress-fill {
            height: 100%;
            background: var(--primary);
            width: 0%;
            transition: width 0.4s ease-in-out;
            border-radius: 0 2px 2px 0;
        }

        .highlight-box {
            background: #f0fdfa;
            border-left: 5px solid var(--primary);
            padding: 1.5rem;
            margin: 1.5rem 0;
            border-radius: 8px;
            box-shadow: 0 4px 12px rgba(0,0,0,0.05);
        }

        .quiz-option {
            background: var(--light);
            padding: 1rem;
            margin: 0.75rem 0;
            border-radius: 8px;
            cursor: pointer;
            transition: all 0.3s ease;
            border: 2px solid #e2e8f0;
            display: flex;
            align-items: center;
        }

        .quiz-option:hover {
            border-color: var(--primary);
        }

        .quiz-option.selected.correct {
            background-color: #dcfce7;
            border-color: var(--success);
            color: #15803d;
            font-weight: 600;
        }

        .quiz-option.selected.incorrect {
            background-color: #fee2e2;
            border-color: #dc2626;
            color: #b91c1c;
        }

        .quiz-option.disabled {
            cursor: not-allowed;
            opacity: 0.7;
        }

        .quiz-explanation {
            display: none;
            margin-top: 1.5rem;
            padding: 1.25rem;
            background: #f0f9ff;
            border-left: 5px solid var(--info);
            border-radius: 8px;
            animation: fadeIn 0.5s ease;
        }

        .quiz-explanation h4 {
            font-weight: 700;
            color: var(--info);
            margin-bottom: 0.5rem;
            font-size: 1.1rem;
        }

        @keyframes fadeIn {
            from { opacity: 0; }
            to { opacity: 1; }
        }

        .author-box {
            position: fixed;
            bottom: 20px;
            left: 20px;
            background-color: white;
            color: var(--dark);
            padding: 10px 15px;
            border-radius: 8px;
            box-shadow: 0 4px 12px rgba(0,0,0,0.15);
            z-index: 1002;
            font-size: 0.9rem;
            display: flex;
            align-items: center;
        }

        .home-btn {
            position: fixed;
            bottom: 20px;
            right: 20px;
            background-color: var(--primary);
            color: white;
            width: 50px;
            height: 50px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.5rem;
            box-shadow: 0 4px 12px rgba(0,0,0,0.2);
            transition: all 0.3s ease;
            z-index: 1002;
            text-decoration: none;
        }

        .home-btn:hover {
            box-shadow: 0 6px 16px rgba(0,0,0,0.3);
        }

        .complete-btn {
            position: fixed;
            bottom: 30px;
            left: 50%;
            background: linear-gradient(135deg, #10b981, #059669);
            color: white;
            width: 180px;
            height: 50px;
            font-size: 1rem;
            font-weight: 700;
            border-radius: 25px;
            cursor: pointer;
            z-index: 1002;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
            box-shadow: 0 8px 25px rgba(16, 185, 129, 0.4), 0 4px 10px rgba(0,0,0,0.2);
            border: 2px solid rgba(255,255,255,0.2);
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            text-transform: uppercase;
            letter-spacing: 0.5px;
            overflow: hidden;
            transform: translateX(-50%);
        }

        .complete-btn:hover {
            background: linear-gradient(135deg, #059669, #047857);
            box-shadow: 0 12px 35px rgba(16, 185, 129, 0.6), 0 6px 15px rgba(0,0,0,0.3);
        }

        .complete-btn:disabled {
            background: linear-gradient(135deg, #6b7280, #4b5563);
            cursor: not-allowed;
            box-shadow: 0 4px 8px rgba(0,0,0,0.2);
            opacity: 0.7;
        }
    </style>
</head>
<body oncontextmenu="return false;">
    <script>
        const CURRENT_COURSE_ID = Number(getComputedStyle(document.documentElement).getPropertyValue(\'--course-id\')) || ' . $courseId . ';

        document.addEventListener(\'keydown\', function (e) {
            if (e.ctrlKey || e.metaKey) {
                switch (e.key) {
                    case \'c\':
                    case \'C\':
                    case \'s\':
                    case \'S\':
                    case \'u\':
                    case \'U\':
                        e.preventDefault();
                        alert(\'Copying content is disabled.\');
                        break;
                }
            }
        });
    </script>

    <div class="progress-bar">
        <div class="progress-fill"></div>
    </div>

    <!-- Slide 1: Title Slide -->
    <div class="slide active" id="slide1">
        <div class="container">
            <div class="header">
                <h1><i class="fas fa-graduation-cap pulse"></i> ' . $topic . ' Evaluation and Management</h1>
                <p>A Core Concepts Guide for Emergency Medicine | 2025 Update</p>
            </div>
            <div class="content">
                <h2 class="section-title">Course Overview</h2>
                <p class="text-lg text-gray-600 mb-6">This comprehensive course covers the essential evaluation and management of ' . strtolower($topic) . ' in the emergency department setting. By the end of this course, you will be equipped with the knowledge and skills to provide optimal care for patients presenting with ' . strtolower($topic) . '.</p>
                <div class="icon-container">
                    <div class="icon-card">
                        <i class="fas fa-stethoscope text-blue-500"></i>
                        <h3 class="font-bold text-xl mb-2">Clinical Assessment</h3>
                        <p>Master systematic evaluation techniques for accurate diagnosis</p>
                    </div>
                    <div class="icon-card">
                        <i class="fas fa-pills text-green-500"></i>
                        <h3 class="font-bold text-xl mb-2">Treatment Strategies</h3>
                        <p>Learn evidence-based management approaches</p>
                    </div>
                    <div class="icon-card">
                        <i class="fas fa-brain text-purple-500"></i>
                        <h3 class="font-bold text-xl mb-2">Critical Thinking</h3>
                        <p>Develop decision-making skills for complex cases</p>
                    </div>
                </div>
                <div class="text-center mt-8">
                    <button class="btn" onclick="nextSlide()">Begin Course <i class="fas fa-arrow-right"></i></button>
                </div>
            </div>
        </div>
    </div>

    ' . $studySlidesContent . '

    <!-- MCQ Slides (21-25) -->
    ' . $mcqContent . '

    <div id="author-box" class="author-box">
        <a href="https://x.com/I_am_Doctor" target="_blank">Made by AAliMD 🇸🇦</a>
        <button onclick="closeAuthorBox()" class="author-close-btn">&times;</button>
    </div>

    <a href="../../student/courses.php" class="home-btn" title="Back to Lessons"><i class="fas fa-home"></i></a>
    <button class="complete-btn" onclick="handleCourseCompletion()">
        <i class="fas fa-check-circle"></i>
        <span>Mark Course as Complete</span>
    </button>

    <script>
        let currentSlide = 1;
        const totalSlides = 25;
        let currentQuestion = 0;

        const questions = [
            {
                question: "What is the primary goal when evaluating a patient with ' . $topic . '?",
                options: ["Rapid symptom relief", "Comprehensive assessment and appropriate management", "Immediate discharge", "Referral to specialist only"],
                correct: 1,
                explanation: "Correct. A comprehensive assessment ensures proper diagnosis and management of ' . strtolower($topic) . '."
            },
            {
                question: "Which of the following is most critical in the initial management of ' . $topic . '?",
                options: ["Patient comfort", "Airway and vital signs stability", "Detailed history only", "Immediate imaging"],
                correct: 1,
                explanation: "Correct. Ensuring airway patency and hemodynamic stability takes precedence in emergency care."
            },
            {
                question: "What is the recommended approach for pain management in ' . $topic . '?",
                options: ["Opioids first-line", "NSAIDs as primary choice", "Individualized based on patient factors", "Avoid all analgesics"],
                correct: 2,
                explanation: "Correct. Pain management should be tailored to the patient\'s condition, comorbidities, and response to previous treatments."
            },
            {
                question: "When should consultation be considered for ' . $topic . '?",
                options: ["Never in emergency department", "Only for complex cases", "When diagnosis is uncertain or complications arise", "After failed initial treatment only"],
                correct: 2,
                explanation: "Correct. Early consultation is appropriate when the diagnosis is uncertain or when specialized care is needed."
            },
            {
                question: "What is essential for patient education regarding ' . $topic . '?",
                options: ["Detailed discharge instructions", "Follow-up care planning", "Both A and B", "Neither"],
                correct: 2,
                explanation: "Correct. Comprehensive patient education including discharge instructions and follow-up planning improves outcomes."
            }
        ];

        function updateProgress() {
            const progressFill = document.querySelector(\'.progress-fill\');
            const percentage = ((currentSlide - 1) / (totalSlides - 1)) * 100;
            progressFill.style.width = `${percentage}%`;
        }

        function showSlide(slideNumber) {
            document.querySelectorAll(\'.slide\').forEach(slide => slide.classList.remove(\'active\'));
            const newSlide = document.getElementById(`slide${slideNumber}`);
            if (newSlide) {
                newSlide.classList.add(\'active\');
                currentSlide = slideNumber;
                updateProgress();
                window.scrollTo({ top: 0, behavior: \'smooth\' });
            }
        }

        function nextSlide() {
            try {
                if (currentSlide < totalSlides) {
                    showSlide(currentSlide + 1);
                }
            } catch (error) {
                console.error(\'Error in nextSlide:\', error);
                alert(\'Navigation error. Please refresh the page.\');
            }
        }

        function prevSlide() {
            if (currentSlide > 1) showSlide(currentSlide - 1);
        }

        function loadQuestion() {
            const q = questions[currentQuestion];
            document.getElementById(\'quizQuestionTitle\').textContent = `Question ${currentQuestion + 1} of ${questions.length}`;
            document.getElementById(\'quizQuestion\').textContent = q.question;
            const optionsDiv = document.getElementById(\'quizOptions\');
            optionsDiv.innerHTML = \'\';
            q.options.forEach((opt, index) => {
                const div = document.createElement(\'div\');
                div.className = \'quiz-option\';
                div.innerHTML = `<span class="font-bold mr-3">${String.fromCharCode(65 + index)}.</span> <div>${opt}</div>`;
                div.onclick = () => selectAnswer(div, index, q.correct, q.explanation);
                optionsDiv.appendChild(div);
            });
            document.getElementById(\'quizExplanation\').style.display = \'none\';
            document.getElementById(\'nextBtn\').style.display = \'none\';
        }

        function selectAnswer(element, index, correctIndex, explanation) {
            const isCorrect = index === correctIndex;
            const options = document.querySelectorAll(\'.quiz-option\');
            element.classList.add(\'selected\');

            if (isCorrect) {
                element.classList.add(\'correct\');
                const explanationDiv = document.getElementById(\'quizExplanation\');
                explanationDiv.innerHTML = `<h4>Explanation</h4><p>${explanation}</p>`;
                explanationDiv.style.display = \'block\';
                options.forEach(opt => {
                    opt.classList.add(\'disabled\');
                    opt.onclick = null;
                });
                document.getElementById(\'nextBtn\').style.display = \'inline-flex\';
                if (currentQuestion >= questions.length - 1) {
                    document.getElementById(\'nextBtn\').textContent = \'Complete Course\';
                }
            } else {
                element.classList.add(\'incorrect\');
                element.classList.add(\'disabled\');
                element.onclick = null;
            }
        }

        function nextQuizQuestion() {
            currentQuestion++;
            if (currentQuestion < questions.length) {
                loadQuestion();
            } else {
                // Quiz completed, go to completion slide
                showSlide(25);
            }
        }

        function startQuiz() {
            currentQuestion = 0;
            loadQuestion();
            showSlide(21); // Start quiz from slide 21
        }

        function closeAuthorBox() {
            document.getElementById(\'author-box\').style.display = \'none\';
        }

        function handleCourseCompletion() {
            let courseId = ' . $courseId . ';
            const csrfToken = \'<?php echo htmlspecialchars($_SESSION[\'csrf_token\'] ?? \'\', ENT_QUOTES); ?>\';

            if (!courseId) {
                alert(\'Course ID not found. Please refresh the page and try again.\');
                return;
            }

            if (!csrfToken) {
                alert(\'Security token not found. Please refresh the page and try again.\');
                return;
            }

            window.markCourseAsCompleted(courseId, csrfToken);
        }

        function showSuccessMessage(message) {
            alert("🎉 " + message + " \\n\\nYou can now view your progress in the dashboard!");
            setTimeout(() => {
                window.location.href = "../../student/courses.php";
            }, 2000);
        }

        document.addEventListener(\'DOMContentLoaded\', () => {
            showSlide(1);
        });
    </script>
</body>
</html>';

    return $template;
}

function generateStudySlides($topic, $courseName) {
    $topicLower = strtolower(str_replace(' ', '', $topic));

    // Generate 19 study slides (slides 2-20) with topic-specific content
    $slides = '';

    // Slide 2: Learning Objectives
    $slides .= '
    <!-- Slide 2: Learning Objectives -->
    <div class="slide" id="slide2">
        <div class="container">
            <div class="header">
                <h1>Learning Objectives</h1>
                <p>What You Will Learn</p>
            </div>
            <div class="content">
                <h2 class="section-title">Course Goals</h2>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <h3 class="font-bold text-xl mb-3 text-blue-800"><i class="fas fa-bullseye mr-2"></i>Clinical Skills</h3>
                        <ul class="list-disc pl-5 space-y-2">
                            <li>Perform systematic assessment of ' . strtolower($topic) . '</li>
                            <li>Identify critical findings requiring immediate intervention</li>
                            <li>Develop differential diagnosis skills</li>
                            <li>Master emergency management protocols</li>
                        </ul>
                    </div>
                    <div>
                        <h3 class="font-bold text-xl mb-3 text-green-800"><i class="fas fa-brain mr-2"></i>Knowledge Base</h3>
                        <ul class="list-disc pl-5 space-y-2">
                            <li>Understand pathophysiology of ' . strtolower($topic) . '</li>
                            <li>Know evidence-based treatment guidelines</li>
                            <li>Recognize complications and red flags</li>
                            <li>Apply appropriate disposition strategies</li>
                        </ul>
                    </div>
                </div>
                <div class="nav-buttons">
                    <button class="btn btn-secondary" onclick="prevSlide()"><i class="fas fa-arrow-left"></i> Previous</button>
                    <button class="btn" onclick="nextSlide()">Next <i class="fas fa-arrow-right"></i></button>
                </div>
            </div>
        </div>
    </div>';

    // Slide 3: Epidemiology
    $slides .= '
    <!-- Slide 3: Epidemiology -->
    <div class="slide" id="slide3">
        <div class="container">
            <div class="header">
                <h1>Epidemiology</h1>
                <p>Understanding the Scope</p>
            </div>
            <div class="content">
                <h2 class="section-title">' . $topic . ' Statistics</h2>
                <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                    <div class="bg-blue-50 p-6 rounded-lg text-center">
                        <div class="text-3xl font-bold text-blue-600 mb-2">Common</div>
                        <p>' . $topic . ' is one of the most frequent complaints in emergency departments</p>
                    </div>
                    <div class="bg-green-50 p-6 rounded-lg text-center">
                        <div class="text-3xl font-bold text-green-600 mb-2">Variable</div>
                        <p>Presentations range from mild to life-threatening conditions</p>
                    </div>
                    <div class="bg-yellow-50 p-6 rounded-lg text-center">
                        <div class="text-3xl font-bold text-yellow-600 mb-2">Impact</div>
                        <p>Proper evaluation prevents missed diagnoses and complications</p>
                    </div>
                </div>
                <div class="nav-buttons">
                    <button class="btn btn-secondary" onclick="prevSlide()"><i class="fas fa-arrow-left"></i> Previous</button>
                    <button class="btn" onclick="nextSlide()">Next <i class="fas fa-arrow-right"></i></button>
                </div>
            </div>
        </div>
    </div>';

    // Slide 4: Pathophysiology
    $slides .= '
    <!-- Slide 4: Pathophysiology -->
    <div class="slide" id="slide4">
        <div class="container">
            <div class="header">
                <h1>Pathophysiology</h1>
                <p>Understanding the Disease Process</p>
            </div>
            <div class="content">
                <h2 class="section-title">Mechanisms of ' . $topic . '</h2>
                <div class="space-y-6">
                    <div class="bg-gray-50 p-6 rounded-lg">
                        <h3 class="font-bold text-xl mb-3">Primary Mechanisms</h3>
                        <p>The pathophysiology of ' . strtolower($topic) . ' involves complex interactions between physiological systems. Understanding these mechanisms is crucial for effective diagnosis and treatment.</p>
                    </div>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div class="bg-blue-50 p-4 rounded-lg">
                            <h4 class="font-bold text-blue-800 mb-2">Acute Process</h4>
                            <p>Sudden onset requiring immediate evaluation and intervention.</p>
                        </div>
                        <div class="bg-green-50 p-4 rounded-lg">
                            <h4 class="font-bold text-green-800 mb-2">Chronic Factors</h4>
                            <p>Underlying conditions that may contribute to presentation.</p>
                        </div>
                    </div>
                </div>
                <div class="nav-buttons">
                    <button class="btn btn-secondary" onclick="prevSlide()"><i class="fas fa-arrow-left"></i> Previous</button>
                    <button class="btn" onclick="nextSlide()">Next <i class="fas fa-arrow-right"></i></button>
                </div>
            </div>
        </div>
    </div>';

    // Slide 5: Clinical Presentation
    $slides .= '
    <!-- Slide 5: Clinical Presentation -->
    <div class="slide" id="slide5">
        <div class="container">
            <div class="header">
                <h1>Clinical Presentation</h1>
                <p>Signs and Symptoms</p>
            </div>
            <div class="content">
                <h2 class="section-title">Common Presentations</h2>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <h3 class="font-bold text-xl mb-3 text-blue-800"><i class="fas fa-thermometer-half mr-2"></i>Typical Symptoms</h3>
                        <ul class="list-disc pl-5 space-y-2">
                            <li>Primary symptom of ' . strtolower($topic) . '</li>
                            <li>Associated symptoms that may accompany</li>
                            <li>Alarming features requiring urgent attention</li>
                            <li>Variable presentation based on underlying cause</li>
                        </ul>
                    </div>
                    <div>
                        <h3 class="font-bold text-xl mb-3 text-green-800"><i class="fas fa-stethoscope mr-2"></i>Physical Findings</h3>
                        <ul class="list-disc pl-5 space-y-2">
                            <li>Vital sign abnormalities</li>
                            <li>Key physical examination findings</li>
                            <li>Neurological assessment components</li>
                            <li>Systematic evaluation approach</li>
                        </ul>
                    </div>
                </div>
                <div class="nav-buttons">
                    <button class="btn btn-secondary" onclick="prevSlide()"><i class="fas fa-arrow-left"></i> Previous</button>
                    <button class="btn" onclick="nextSlide()">Next <i class="fas fa-arrow-right"></i></button>
                </div>
            </div>
        </div>
    </div>';

    // Slide 6: Initial Assessment
    $slides .= '
    <!-- Slide 6: Initial Assessment -->
    <div class="slide" id="slide6">
        <div class="container">
            <div class="header">
                <h1>Initial Assessment</h1>
                <p>Primary Survey</p>
            </div>
            <div class="content">
                <h2 class="section-title">ABCs of Emergency Care</h2>
                <div class="space-y-4">
                    <div class="bg-red-50 p-4 rounded-lg border-l-4 border-red-500">
                        <h3 class="font-bold text-red-800"><strong>A</strong> - Airway</h3>
                        <p>Assess and secure airway patency. Consider need for advanced airway management.</p>
                    </div>
                    <div class="bg-blue-50 p-4 rounded-lg border-l-4 border-blue-500">
                        <h3 class="font-bold text-blue-800"><strong>B</strong> - Breathing</h3>
                        <p>Evaluate respiratory effort, oxygen saturation, and work of breathing.</p>
                    </div>
                    <div class="bg-green-50 p-4 rounded-lg border-l-4 border-green-500">
                        <h3 class="font-bold text-green-800"><strong>C</strong> - Circulation</h3>
                        <p>Check pulse, blood pressure, perfusion, and cardiac rhythm.</p>
                    </div>
                </div>
                <div class="nav-buttons">
                    <button class="btn btn-secondary" onclick="prevSlide()"><i class="fas fa-arrow-left"></i> Previous</button>
                    <button class="btn" onclick="nextSlide()">Next <i class="fas fa-arrow-right"></i></button>
                </div>
            </div>
        </div>
    </div>';

    // Slide 7: History Taking
    $slides .= '
    <!-- Slide 7: History Taking -->
    <div class="slide" id="slide7">
        <div class="container">
            <div class="header">
                <h1>History Taking</h1>
                <p>Comprehensive Patient Interview</p>
            </div>
            <div class="content">
                <h2 class="section-title">OPQRST Assessment</h2>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div class="space-y-3">
                        <div class="bg-blue-50 p-3 rounded"><strong>O:</strong> Onset - When did it start?</div>
                        <div class="bg-green-50 p-3 rounded"><strong>P:</strong> Provoking/Palliative - What makes it better/worse?</div>
                        <div class="bg-yellow-50 p-3 rounded"><strong>Q:</strong> Quality - Describe the sensation</div>
                    </div>
                    <div class="space-y-3">
                        <div class="bg-purple-50 p-3 rounded"><strong>R:</strong> Radiation - Does it spread?</div>
                        <div class="bg-pink-50 p-3 rounded"><strong>S:</strong> Severity - Rate the pain 1-10</div>
                        <div class="bg-indigo-50 p-3 rounded"><strong>T:</strong> Timing - Constant or intermittent?</div>
                    </div>
                </div>
                <div class="mt-6 bg-gray-100 p-4 rounded-lg">
                    <h3 class="font-bold mb-2">Additional History</h3>
                    <ul class="list-disc pl-5 space-y-1">
                        <li>Past medical history and medications</li>
                        <li>Allergies and social history</li>
                        <li>Review of systems</li>
                        <li>Family history when relevant</li>
                    </ul>
                </div>
                <div class="nav-buttons">
                    <button class="btn btn-secondary" onclick="prevSlide()"><i class="fas fa-arrow-left"></i> Previous</button>
                    <button class="btn" onclick="nextSlide()">Next <i class="fas fa-arrow-right"></i></button>
                </div>
            </div>
        </div>
    </div>';

    // Slide 8: Physical Examination
    $slides .= '
    <!-- Slide 8: Physical Examination -->
    <div class="slide" id="slide8">
        <div class="container">
            <div class="header">
                <h1>Physical Examination</h1>
                <p>Systematic Assessment</p>
            </div>
            <div class="content">
                <h2 class="section-title">Complete Physical Exam</h2>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <h3 class="font-bold text-xl mb-3 text-blue-800"><i class="fas fa-heartbeat mr-2"></i>Vital Signs</h3>
                        <ul class="list-disc pl-5 space-y-1">
                            <li>Blood pressure and pulse rate</li>
                            <li>Respiratory rate and oxygen saturation</li>
                            <li>Temperature and level of consciousness</li>
                            <li>Weight and BMI when relevant</li>
                        </ul>
                    </div>
                    <div>
                        <h3 class="font-bold text-xl mb-3 text-green-800"><i class="fas fa-user-md mr-2"></i>Focused Exam</h3>
                        <ul class="list-disc pl-5 space-y-1">
                            <li>General appearance and mental status</li>
                            <li>Cardiovascular and pulmonary assessment</li>
                            <li>Neurological examination</li>
                            <li>Skin and extremity evaluation</li>
                        </ul>
                    </div>
                </div>
                <div class="nav-buttons">
                    <button class="btn btn-secondary" onclick="prevSlide()"><i class="fas fa-arrow-left"></i> Previous</button>
                    <button class="btn" onclick="nextSlide()">Next <i class="fas fa-arrow-right"></i></button>
                </div>
            </div>
        </div>
    </div>';

    // Slide 9: Diagnostic Workup
    $slides .= '
    <!-- Slide 9: Diagnostic Workup -->
    <div class="slide" id="slide9">
        <div class="container">
            <div class="header">
                <h1>Diagnostic Workup</h1>
                <p>Appropriate Testing</p>
            </div>
            <div class="content">
                <h2 class="section-title">Laboratory and Imaging Studies</h2>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div class="bg-blue-50 p-6 rounded-lg">
                        <h3 class="font-bold text-xl mb-3 text-blue-800"><i class="fas fa-vial mr-2"></i>Laboratory Tests</h3>
                        <ul class="space-y-2">
                            <li><strong>CBC:</strong> Complete blood count for infection/inflammation</li>
                            <li><strong>BMP:</strong> Basic metabolic panel for electrolyte imbalance</li>
                            <li><strong>Urinalysis:</strong> When urinary tract involvement suspected</li>
                            <li><strong>Other tests:</strong> Based on clinical suspicion</li>
                        </ul>
                    </div>
                    <div class="bg-green-50 p-6 rounded-lg">
                        <h3 class="font-bold text-xl mb-3 text-green-800"><i class="fas fa-x-ray mr-2"></i>Imaging Studies</h3>
                        <ul class="space-y-2">
                            <li><strong>X-ray:</strong> Initial imaging for bony abnormalities</li>
                            <li><strong>CT/MRI:</strong> Advanced imaging when indicated</li>
                            <li><strong>Ultrasound:</strong> Bedside assessment when appropriate</li>
                            <li><strong>EKG:</strong> Cardiac monitoring when indicated</li>
                        </ul>
                    </div>
                </div>
                <div class="nav-buttons">
                    <button class="btn btn-secondary" onclick="prevSlide()"><i class="fas fa-arrow-left"></i> Previous</button>
                    <button class="btn" onclick="nextSlide()">Next <i class="fas fa-arrow-right"></i></button>
                </div>
            </div>
        </div>
    </div>';

    // Slide 10: Treatment Principles
    $slides .= '
    <!-- Slide 10: Treatment Principles -->
    <div class="slide" id="slide10">
        <div class="container">
            <div class="header">
                <h1>Treatment Principles</h1>
                <p>Evidence-Based Management</p>
            </div>
            <div class="content">
                <h2 class="section-title">Core Treatment Strategies</h2>
                <div class="space-y-6">
                    <div class="bg-green-50 p-6 rounded-lg">
                        <h3 class="font-bold text-xl mb-3 text-green-800">Symptom Management</h3>
                        <p>Address patient comfort while pursuing definitive diagnosis and treatment.</p>
                    </div>
                    <div class="bg-blue-50 p-6 rounded-lg">
                        <h3 class="font-bold text-xl mb-3 text-blue-800">Targeted Therapy</h3>
                        <p>Treat the underlying cause once identified through appropriate diagnostic workup.</p>
                    </div>
                    <div class="bg-yellow-50 p-6 rounded-lg">
                        <h3 class="font-bold text-xl mb-3 text-yellow-800">Supportive Care</h3>
                        <p>Maintain physiological stability while diagnostic and therapeutic interventions proceed.</p>
                    </div>
                </div>
                <div class="nav-buttons">
                    <button class="btn btn-secondary" onclick="prevSlide()"><i class="fas fa-arrow-left"></i> Previous</button>
                    <button class="btn" onclick="nextSlide()">Next <i class="fas fa-arrow-right"></i></button>
                </div>
            </div>
        </div>
    </div>';

    // Slide 11: Medications
    $slides .= '
    <!-- Slide 11: Medications -->
    <div class="slide" id="slide11">
        <div class="container">
            <div class="header">
                <h1>Medications</h1>
                <p>Pharmacological Management</p>
            </div>
            <div class="content">
                <h2 class="section-title">Common Medications Used</h2>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <h3 class="font-bold text-xl mb-3 text-blue-800"><i class="fas fa-pills mr-2"></i>Analgesics</h3>
                        <ul class="list-disc pl-5 space-y-2">
                            <li><strong>NSAIDs:</strong> Ibuprofen, naproxen for inflammation</li>
                            <li><strong>Acetaminophen:</strong> Alternative for NSAID contraindications</li>
                            <li><strong>Opioids:</strong> Reserved for severe pain when necessary</li>
                            <li><strong>Adjunctive:</strong> Consider topical agents when appropriate</li>
                        </ul>
                    </div>
                    <div>
                        <h3 class="font-bold text-xl mb-3 text-green-800"><i class="fas fa-syringe mr-2"></i>Other Medications</h3>
                        <ul class="list-disc pl-5 space-y-2">
                            <li><strong>Antiemetics:</strong> For nausea and vomiting</li>
                            <li><strong>Antipyretics:</strong> When fever is present</li>
                            <li><strong>Antibiotics:</strong> Only when infection is confirmed</li>
                            <li><strong>Other:</strong> Based on specific diagnosis</li>
                        </ul>
                    </div>
                </div>
                <div class="nav-buttons">
                    <button class="btn btn-secondary" onclick="prevSlide()"><i class="fas fa-arrow-left"></i> Previous</button>
                    <button class="btn" onclick="nextSlide()">Next <i class="fas fa-arrow-right"></i></button>
                </div>
            </div>
        </div>
    </div>';

    // Slide 12: Procedures
    $slides .= '
    <!-- Slide 12: Procedures -->
    <div class="slide" id="slide12">
        <div class="container">
            <div class="header">
                <h1>Procedures</h1>
                <p>Interventional Management</p>
            </div>
            <div class="content">
                <h2 class="section-title">Common Procedures</h2>
                <div class="space-y-4">
                    <div class="bg-blue-50 p-4 rounded-lg">
                        <h3 class="font-bold text-blue-800">Diagnostic Procedures</h3>
                        <p>Blood draws, imaging studies, and other diagnostic interventions as indicated by clinical presentation.</p>
                    </div>
                    <div class="bg-green-50 p-4 rounded-lg">
                        <h3 class="font-bold text-green-800">Therapeutic Procedures</h3>
                        <p>Interventions aimed at treating the underlying condition and improving patient outcomes.</p>
                    </div>
                    <div class="bg-yellow-50 p-4 rounded-lg">
                        <h3 class="font-bold text-yellow-800">Monitoring Procedures</h3>
                        <p>Continuous assessment and monitoring to ensure patient stability and response to treatment.</p>
                    </div>
                </div>
                <div class="nav-buttons">
                    <button class="btn btn-secondary" onclick="prevSlide()"><i class="fas fa-arrow-left"></i> Previous</button>
                    <button class="btn" onclick="nextSlide()">Next <i class="fas fa-arrow-right"></i></button>
                </div>
            </div>
        </div>
    </div>';

    // Slide 13: Complications
    $slides .= '
    <!-- Slide 13: Complications -->
    <div class="slide" id="slide13">
        <div class="container">
            <div class="header">
                <h1>Complications</h1>
                <p>What Can Go Wrong</p>
            </div>
            <div class="content">
                <h2 class="section-title">Potential Complications</h2>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div class="bg-red-50 p-6 rounded-lg">
                        <h3 class="font-bold text-xl mb-3 text-red-800"><i class="fas fa-exclamation-triangle mr-2"></i>Acute Complications</h3>
                        <ul class="space-y-2">
                            <li>Deterioration requiring urgent intervention</li>
                            <li>Adverse reactions to medications</li>
                            <li>Procedural complications</li>
                            <li>Rapid clinical decline</li>
                        </ul>
                    </div>
                    <div class="bg-yellow-50 p-6 rounded-lg">
                        <h3 class="font-bold text-xl mb-3 text-yellow-800"><i class="fas fa-clock mr-2"></i>Long-term Complications</h3>
                        <ul class="space-y-2">
                            <li>Chronic pain or disability</li>
                            <li>Functional limitations</li>
                            <li>Psychological impact</li>
                            <li>Healthcare utilization</li>
                        </ul>
                    </div>
                </div>
                <div class="nav-buttons">
                    <button class="btn btn-secondary" onclick="prevSlide()"><i class="fas fa-arrow-left"></i> Previous</button>
                    <button class="btn" onclick="nextSlide()">Next <i class="fas fa-arrow-right"></i></button>
                </div>
            </div>
        </div>
    </div>';

    // Slide 14: Special Populations
    $slides .= '
    <!-- Slide 14: Special Populations -->
    <div class="slide" id="slide14">
        <div class="container">
            <div class="header">
                <h1>Special Populations</h1>
                <p>Considerations for Unique Patients</p>
            </div>
            <div class="content">
                <h2 class="section-title">Patient-Specific Considerations</h2>
                <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                    <div class="bg-blue-50 p-4 rounded-lg">
                        <h3 class="font-bold text-blue-800 mb-2"><i class="fas fa-baby mr-2"></i>Pediatric</h3>
                        <p>Age-specific assessment and treatment considerations</p>
                    </div>
                    <div class="bg-green-50 p-4 rounded-lg">
                        <h3 class="font-bold text-green-800 mb-2"><i class="fas fa-user-plus mr-2"></i>Geriatric</h3>
                        <p>Age-related changes and comorbidities</p>
                    </div>
                    <div class="bg-yellow-50 p-4 rounded-lg">
                        <h3 class="font-bold text-yellow-800 mb-2"><i class="fas fa-venus mr-2"></i>Pregnant</h3>
                        <p>Pregnancy-specific evaluation and management</p>
                    </div>
                </div>
                <div class="mt-6 bg-purple-50 p-4 rounded-lg">
                    <h3 class="font-bold text-purple-800 mb-2">Other Considerations</h3>
                    <ul class="list-disc pl-5 space-y-1">
                        <li>Patients with disabilities or mobility issues</li>
                        <li>Cultural and language barriers</li>
                        <li>Mental health comorbidities</li>
                        <li>Social determinants of health</li>
                    </ul>
                </div>
                <div class="nav-buttons">
                    <button class="btn btn-secondary" onclick="prevSlide()"><i class="fas fa-arrow-left"></i> Previous</button>
                    <button class="btn" onclick="nextSlide()">Next <i class="fas fa-arrow-right"></i></button>
                </div>
            </div>
        </div>
    </div>';

    // Slide 15: Disposition
    $slides .= '
    <!-- Slide 15: Disposition -->
    <div class="slide" id="slide15">
        <div class="container">
            <div class="header">
                <h1>Disposition</h1>
                <p>Discharge Planning and Follow-up</p>
            </div>
            <div class="content">
                <h2 class="section-title">Discharge Considerations</h2>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div class="bg-green-50 p-6 rounded-lg">
                        <h3 class="font-bold text-xl mb-3 text-green-800"><i class="fas fa-home mr-2"></i>Home Discharge</h3>
                        <ul class="space-y-2">
                            <li>Stable patients with adequate support</li>
                            <li>Clear discharge instructions</li>
                            <li>Appropriate follow-up arranged</li>
                            <li>Pain management plan</li>
                        </ul>
                    </div>
                    <div class="bg-yellow-50 p-6 rounded-lg">
                        <h3 class="font-bold text-xl mb-3 text-yellow-800"><i class="fas fa-hospital mr-2"></i>Hospital Admission</h3>
                        <ul class="space-y-2">
                            <li>Unstable vital signs</li>
                            <li>Severe symptoms requiring monitoring</li>
                            <li>Diagnostic uncertainty</li>
                            <li>Need for specialized care</li>
                        </ul>
                    </div>
                </div>
                <div class="nav-buttons">
                    <button class="btn btn-secondary" onclick="prevSlide()"><i class="fas fa-arrow-left"></i> Previous</button>
                    <button class="btn" onclick="nextSlide()">Next <i class="fas fa-arrow-right"></i></button>
                </div>
            </div>
        </div>
    </div>';

    // Slide 16: Patient Education
    $slides .= '
    <!-- Slide 16: Patient Education -->
    <div class="slide" id="slide16">
        <div class="container">
            <div class="header">
                <h1>Patient Education</h1>
                <p>Empowering Patients</p>
            </div>
            <div class="content">
                <h2 class="section-title">Key Teaching Points</h2>
                <div class="space-y-4">
                    <div class="bg-blue-50 p-4 rounded-lg">
                        <h3 class="font-bold text-blue-800">Symptom Recognition</h3>
                        <p>Educate patients on when to seek medical attention for worsening symptoms.</p>
                    </div>
                    <div class="bg-green-50 p-4 rounded-lg">
                        <h3 class="font-bold text-green-800">Medication Management</h3>
                        <p>Proper use of prescribed medications and potential side effects.</p>
                    </div>
                    <div class="bg-yellow-50 p-4 rounded-lg">
                        <h3 class="font-bold text-yellow-800">Lifestyle Modifications</h3>
                        <p>Healthy habits and preventive measures to reduce recurrence.</p>
                    </div>
                    <div class="bg-purple-50 p-4 rounded-lg">
                        <h3 class="font-bold text-purple-800">Follow-up Care</h3>
                        <p>Importance of scheduled appointments and ongoing monitoring.</p>
                    </div>
                </div>
                <div class="nav-buttons">
                    <button class="btn btn-secondary" onclick="prevSlide()"><i class="fas fa-arrow-left"></i> Previous</button>
                    <button class="btn" onclick="nextSlide()">Next <i class="fas fa-arrow-right"></i></button>
                </div>
            </div>
        </div>
    </div>';

    // Slide 17: Case Studies
    $slides .= '
    <!-- Slide 17: Case Studies -->
    <div class="slide" id="slide17">
        <div class="container">
            <div class="header">
                <h1>Case Studies</h1>
                <p>Clinical Application</p>
            </div>
            <div class="content">
                <h2 class="section-title">Learning from Real Cases</h2>
                <div class="space-y-6">
                    <div class="bg-gray-50 p-4 rounded-lg">
                        <h3 class="font-bold text-lg mb-2">Case Study 1</h3>
                        <p><strong>Scenario:</strong> A typical presentation of ' . strtolower($topic) . ' requiring emergency evaluation.</p>
                        <p><strong>Key Learning Points:</strong> Systematic assessment and appropriate management approach.</p>
                    </div>
                    <div class="bg-blue-50 p-4 rounded-lg">
                        <h3 class="font-bold text-lg mb-2">Case Study 2</h3>
                        <p><strong>Scenario:</strong> A complex case with diagnostic challenges.</p>
                        <p><strong>Key Learning Points:</strong> Differential diagnosis and consultation when appropriate.</p>
                    </div>
                </div>
                <div class="nav-buttons">
                    <button class="btn btn-secondary" onclick="prevSlide()"><i class="fas fa-arrow-left"></i> Previous</button>
                    <button class="btn" onclick="nextSlide()">Next <i class="fas fa-arrow-right"></i></button>
                </div>
            </div>
        </div>
    </div>';

    // Slide 18: Evidence-Based Guidelines
    $slides .= '
    <!-- Slide 18: Evidence-Based Guidelines -->
    <div class="slide" id="slide18">
        <div class="container">
            <div class="header">
                <h1>Evidence-Based Guidelines</h1>
                <p>Current Recommendations</p>
            </div>
            <div class="content">
                <h2 class="section-title">Clinical Practice Guidelines</h2>
                <div class="space-y-4">
                    <div class="bg-blue-50 p-4 rounded-lg">
                        <h3 class="font-bold text-blue-800">Primary Guidelines</h3>
                        <p>Current evidence-based recommendations for evaluation and management of ' . strtolower($topic) . '.</p>
                    </div>
                    <div class="bg-green-50 p-4 rounded-lg">
                        <h3 class="font-bold text-green-800">Supporting Literature</h3>
                        <p>Key studies and meta-analyses supporting clinical practice recommendations.</p>
                    </div>
                    <div class="bg-yellow-50 p-4 rounded-lg">
                        <h3 class="font-bold text-yellow-800">Quality Measures</h3>
                        <p>Performance measures and quality indicators for optimal patient care.</p>
                    </div>
                </div>
                <div class="nav-buttons">
                    <button class="btn btn-secondary" onclick="prevSlide()"><i class="fas fa-arrow-left"></i> Previous</button>
                    <button class="btn" onclick="nextSlide()">Next <i class="fas fa-arrow-right"></i></button>
                </div>
            </div>
        </div>
    </div>';

    // Slide 19: Summary
    $slides .= '
    <!-- Slide 19: Summary -->
    <div class="slide" id="slide19">
        <div class="container">
            <div class="header">
                <h1>Course Summary</h1>
                <p>Key Takeaways</p>
            </div>
            <div class="content">
                <h2 class="section-title">' . $topic . ' Management Checklist</h2>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div class="bg-green-50 p-6 rounded-lg">
                        <h3 class="font-bold text-xl mb-3 text-green-800"><i class="fas fa-check-circle mr-2"></i>Core Principles</h3>
                        <ul class="space-y-3">
                            <li class="flex items-start"><i class="fas fa-stethoscope text-green-600 mr-3 mt-1"></i><span>Comprehensive assessment is essential</span></li>
                            <li class="flex items-start"><i class="fas fa-brain text-green-600 mr-3 mt-1"></i><span>Consider differential diagnosis carefully</span></li>
                            <li class="flex items-start"><i class="fas fa-pills text-green-600 mr-3 mt-1"></i><span>Treat based on evidence-based guidelines</span></li>
                            <li class="flex items-start"><i class="fas fa-users text-green-600 mr-3 mt-1"></i><span>Patient education improves outcomes</span></li>
                        </ul>
                    </div>
                    <div class="bg-blue-50 p-6 rounded-lg">
                        <h3 class="font-bold text-xl mb-3 text-blue-800"><i class="fas fa-lightbulb mr-2"></i>Clinical Pearls</h3>
                        <ul class="space-y-3">
                            <li class="flex items-start"><i class="fas fa-clock text-blue-600 mr-3 mt-1"></i><span>Timely intervention prevents complications</span></li>
                            <li class="flex items-start"><i class="fas fa-exclamation-triangle text-blue-600 mr-3 mt-1"></i><span>Recognize red flags requiring urgent care</span></li>
                            <li class="flex items-start"><i class="fas fa-hand-holding-heart text-blue-600 mr-3 mt-1"></i><span>Patient-centered care improves satisfaction</span></li>
                            <li class="flex items-start"><i class="fas fa-graduation-cap text-blue-600 mr-3 mt-1"></i><span>Continuous learning enhances competence</span></li>
                        </ul>
                    </div>
                </div>
                <div class="nav-buttons">
                    <button class="btn btn-secondary" onclick="prevSlide()"><i class="fas fa-arrow-left"></i> Previous</button>
                    <button class="btn" onclick="nextSlide()">Next <i class="fas fa-arrow-right"></i></button>
                </div>
            </div>
        </div>
    </div>';

    // Slide 20: Quiz Introduction
    $slides .= '
    <!-- Slide 20: Quiz Introduction -->
    <div class="slide" id="slide20">
        <div class="container">
            <div class="header">
                <h1>Knowledge Assessment</h1>
                <p>Test Your Understanding</p>
            </div>
            <div class="content">
                <h2 class="section-title">Quiz Instructions</h2>
                <div class="bg-blue-50 p-6 rounded-lg text-center">
                    <i class="fas fa-question-circle text-4xl text-blue-600 mb-4"></i>
                    <p class="text-lg mb-4">You have completed the comprehensive ' . $topic . ' course. Now test your knowledge with our interactive quiz.</p>
                    <p class="text-sm text-gray-600">The quiz consists of 5 multiple-choice questions covering key concepts from this course.</p>
                </div>

                <div class="text-center mt-6">
                    <button class="btn" onclick="startQuiz()">Start Quiz <i class="fas fa-play"></i></button>
                </div>

                <div class="nav-buttons">
                    <button class="btn btn-secondary" onclick="prevSlide()"><i class="fas fa-arrow-left"></i> Previous</button>
                    <button class="btn" onclick="startQuiz()">Start Quiz <i class="fas fa-play"></i></button>
                </div>
            </div>
        </div>
    </div>';

    return $slides;
}

function generateMCQContent($topic, $courseName) {
    $topicLower = strtolower(str_replace(' ', '', $topic));

    return '
    <!-- MCQ Slides (21-25) -->
    <!-- Slide 21: Question 1 -->
    <div class="slide" id="slide21">
        <div class="container">
            <div class="header">
                <h1>Question 1 of 5</h1>
                <p>Knowledge Assessment</p>
            </div>
            <div class="content">
                <h2 class="section-title" id="quizQuestionTitle">Question 1 of 5</h2>
                <p id="quizQuestion" class="text-xl mb-4">What is the primary goal when evaluating a patient with ' . $topic . '?</p>
                <div id="quizOptions"></div>
                <div id="quizExplanation" class="quiz-explanation"></div>
                <div class="nav-buttons">
                    <button class="btn btn-secondary" onclick="prevSlide()"><i class="fas fa-arrow-left"></i> Previous</button>
                    <button class="btn" onclick="nextQuizQuestion()" id="nextBtn" style="display: none;">Next Question <i class="fas fa-arrow-right"></i></button>
                </div>
            </div>
        </div>
    </div>

    <!-- Slide 22: Question 2 -->
    <div class="slide" id="slide22">
        <div class="container">
            <div class="header">
                <h1>Question 2 of 5</h1>
                <p>Knowledge Assessment</p>
            </div>
            <div class="content">
                <h2 class="section-title">Question 2 of 5</h2>
                <p class="text-xl mb-4">Which of the following is most critical in the initial management of ' . $topic . '?</p>
                <div id="quizOptions"></div>
                <div id="quizExplanation" class="quiz-explanation"></div>
                <div class="nav-buttons">
                    <button class="btn btn-secondary" onclick="prevSlide()"><i class="fas fa-arrow-left"></i> Previous</button>
                    <button class="btn" onclick="nextQuizQuestion()" id="nextBtn" style="display: none;">Next Question <i class="fas fa-arrow-right"></i></button>
                </div>
            </div>
        </div>
    </div>

    <!-- Slide 23: Question 3 -->
    <div class="slide" id="slide23">
        <div class="container">
            <div class="header">
                <h1>Question 3 of 5</h1>
                <p>Knowledge Assessment</p>
            </div>
            <div class="content">
                <h2 class="section-title">Question 3 of 5</h2>
                <p class="text-xl mb-4">What is the recommended approach for pain management in ' . $topic . '?</p>
                <div id="quizOptions"></div>
                <div id="quizExplanation" class="quiz-explanation"></div>
                <div class="nav-buttons">
                    <button class="btn btn-secondary" onclick="prevSlide()"><i class="fas fa-arrow-left"></i> Previous</button>
                    <button class="btn" onclick="nextQuizQuestion()" id="nextBtn" style="display: none;">Next Question <i class="fas fa-arrow-right"></i></button>
                </div>
            </div>
        </div>
    </div>

    <!-- Slide 24: Question 4 -->
    <div class="slide" id="slide24">
        <div class="container">
            <div class="header">
                <h1>Question 4 of 5</h1>
                <p>Knowledge Assessment</p>
            </div>
            <div class="content">
                <h2 class="section-title">Question 4 of 5</h2>
                <p class="text-xl mb-4">When should consultation be considered for ' . $topic . '?</p>
                <div id="quizOptions"></div>
                <div id="quizExplanation" class="quiz-explanation"></div>
                <div class="nav-buttons">
                    <button class="btn btn-secondary" onclick="prevSlide()"><i class="fas fa-arrow-left"></i> Previous</button>
                    <button class="btn" onclick="nextQuizQuestion()" id="nextBtn" style="display: none;">Next Question <i class="fas fa-arrow-right"></i></button>
                </div>
            </div>
        </div>
    </div>

    <!-- Slide 25: Question 5 & Completion -->
    <div class="slide" id="slide25">
        <div class="container">
            <div class="header">
                <h1>Question 5 of 5</h1>
                <p>Final Assessment</p>
            </div>
            <div class="content">
                <h2 class="section-title">Question 5 of 5</h2>
                <p class="text-xl mb-4">What is essential for patient education regarding ' . $topic . '?</p>
                <div id="quizOptions"></div>
                <div id="quizExplanation" class="quiz-explanation"></div>
                <div class="text-center mt-6">
                    <button class="btn" onclick="handleCourseCompletion()">Mark Course as Complete <i class="fas fa-check-circle"></i></button>
                </div>
                <div class="nav-buttons">
                    <button class="btn btn-secondary" onclick="prevSlide()"><i class="fas fa-arrow-left"></i> Previous</button>
                    <button class="btn" onclick="handleCourseCompletion()">Complete Course <i class="fas fa-trophy"></i></button>
                </div>
            </div>
        </div>
    </div>';
}
?>
