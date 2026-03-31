<?php
// Protect this course content
require_once '../../includes/course_auth.php';

// Set the content type to HTML
header('Content-Type: text/html; charset=utf-8');

// Add security headers
header('X-Frame-Options: DENY');
header('X-Content-Type-Options: nosniff');
header('X-XSS-Protection: 1; mode=block');
header('Referrer-Policy: no-referrer');

$cspNonce = base64_encode(random_bytes(16));
$noJs = isset($_GET['no_js']) && $_GET['no_js'] === '1';
if ($noJs) {
    header("Content-Security-Policy: default-src 'self'; base-uri 'self'; form-action 'self'; frame-ancestors 'none'; script-src 'none'; object-src 'none'; img-src 'self' data: https:; style-src 'self' 'unsafe-inline' https://fonts.googleapis.com https://cdnjs.cloudflare.com; font-src 'self' https://fonts.gstatic.com https://cdnjs.cloudflare.com; connect-src 'self'");
} else {
    $cspHeader = "default-src 'self'; base-uri 'self'; form-action 'self'; frame-ancestors 'none'; script-src 'self' 'nonce-{$cspNonce}'; object-src 'none'; img-src 'self' data: https:; style-src 'self' 'unsafe-inline' https://fonts.googleapis.com https://cdnjs.cloudflare.com; font-src 'self' https://fonts.gstatic.com https://cdnjs.cloudflare.com; connect-src 'self'";
    header('Content-Security-Policy: ' . $cspHeader);
}

// =====================================================
// COURSE CONFIGURATION - CUSTOMIZE THESE
// =====================================================
$courseTitle = 'Acute Coronary Syndrome';
$courseSubtitle = 'Diagnosis & Management in Emergency Medicine';
$courseId = (int) ($course_id ?? 0);
$authorName = 'AAliMD';
$courseYear = '2025';
$publishable = false;

if ($publishable !== true) {
    http_response_code(404);
    exit('Course unavailable.');
}
?><!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token"
        content="<?php echo isset($_SESSION['csrf_token']) ? htmlspecialchars($_SESSION['csrf_token']) : ''; ?>">
    <meta name="course-id" content="<?php echo (int) $courseId; ?>">
    <meta name="course-author"
        content="<?php echo htmlspecialchars($authorName ?? 'Emergency Medicine Education', ENT_QUOTES, 'UTF-8'); ?>">
    <meta name="course-year" content="<?php echo htmlspecialchars($courseYear ?? date('Y'), ENT_QUOTES, 'UTF-8'); ?>">
    <title><?php echo htmlspecialchars($courseTitle); ?></title>

    <!-- Font Awesome 6 -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap"
        rel="stylesheet">
    <!-- Tailwind CSS -->
    <link rel="stylesheet" href="../../css/tailwind.min.css">
    <?php if (!$noJs): ?>
        <script nonce="<?php echo $cspNonce; ?>" src="../../assets/script.js?v=2.4"></script>
        <script nonce="<?php echo $cspNonce; ?>" src="./course.js?v=2"></script>
    <?php endif; ?>

    <!-- Design System CSS -->
    <link rel="stylesheet" href="../../assets/css/course-variables.css">
    <link rel="stylesheet" href="../../assets/css/themes/theme-standard.css">
    <link rel="stylesheet" href="../../assets/css/course-base.css">
    <link rel="stylesheet" href="../../assets/css/course-components.css">
    <link rel="stylesheet" href="../../assets/css/course-animations.css">
    <link rel="stylesheet" href="../../assets/css/course-dark-mode.css">

    <link rel="stylesheet" href="../../css/style.css">
    <link rel="stylesheet" href="../../css/course_style.css">

    <script nonce="<?php echo $cspNonce; ?>" src="../../assets/course_event_runtime.js?v=2" defer></script>
</head>

<body>

    <!-- Progress Bar -->
    <div class="progress-bar">
        <div class="progress-fill" id="progress-fill"></div>
    </div>

    <!-- =====================================================
         SLIDE 1: HERO / INTRODUCTION
         ===================================================== -->

    <!-- Theme Toggle -->

    <div class="slide active" id="slide1">
        <div class="container">
            <div class="header">
                <h1><i class="fas fa-graduation-cap pulse"></i> <?php echo htmlspecialchars($courseTitle); ?></h1>
                <p><?php echo htmlspecialchars($courseSubtitle); ?> | <?php echo $courseYear; ?> Edition</p>
            </div>
            <div class="content">
                <h2 class="section-title">Welcome to This Course</h2>
                <p class="mb-6" style="font-size: 1.1rem; color: var(--gray-600); line-height: 1.7;">
                    [CUSTOMIZE: Write your course introduction here. Explain what learners will gain and why this topic
                    matters.]
                </p>

                <div class="grid-2 mt-6">
                    <div class="icon-card">
                        <i class="fas fa-book-open"></i>
                        <h3>20 Learning Slides</h3>
                        <p>Core concepts & clinical pearls</p>
                    </div>
                    <div class="icon-card">
                        <i class="fas fa-brain"></i>
                        <h3>5 Quiz Questions</h3>
                        <p>Test your understanding</p>
                    </div>
                </div>

                <div class="nav-buttons">
                    <div></div>
                    <button class="btn btn-primary" data-nav="next">
                        Start Learning <i class="fas fa-arrow-right"></i>
                    </button>
                </div>
            </div>
        </div>
    </div>

    <!-- =====================================================
         SLIDE 2: LEARNING OBJECTIVES
         ===================================================== -->
    <div class="slide" id="slide2">
        <div class="container">
            <div class="header">
                <h1><i class="fas fa-bullseye"></i> Learning Objectives</h1>
                <p>What You'll Master</p>
            </div>
            <div class="content">
                <div class="grid-2">
                    <div class="card">
                        <h3 style="font-weight: 700; color: var(--primary-dark); margin-bottom: 1rem;">
                            <i class="fas fa-lightbulb" style="color: var(--warning);"></i> Knowledge Goals
                        </h3>
                        <ul class="space-y-3" style="list-style: none; padding: 0;">
                            <li>✓ [Objective 1 - What they'll understand]</li>
                            <li>✓ [Objective 2 - Key concepts to learn]</li>
                            <li>✓ [Objective 3 - Important principles]</li>
                        </ul>
                    </div>
                    <div class="card">
                        <h3 style="font-weight: 700; color: var(--success-dark); margin-bottom: 1rem;">
                            <i class="fas fa-hand-holding-medical" style="color: var(--success);"></i> Skill Goals
                        </h3>
                        <ul class="space-y-3" style="list-style: none; padding: 0;">
                            <li>✓ [Skill 1 - What they'll be able to do]</li>
                            <li>✓ [Skill 2 - Clinical application]</li>
                            <li>✓ [Skill 3 - Practical competency]</li>
                        </ul>
                    </div>
                </div>

                <div class="nav-buttons">
                    <button class="btn btn-secondary" data-nav="prev">
                        <i class="fas fa-arrow-left"></i> Previous
                    </button>
                    <button class="btn btn-primary" data-nav="next">
                        Continue <i class="fas fa-arrow-right"></i>
                    </button>
                </div>
            </div>
        </div>
    </div>

    <!-- =====================================================
         SLIDES 3-19: CONTENT (Generated with PHP)
         ===================================================== -->
    <?php for ($i = 3; $i <= 19; $i++): ?>
        <div class="slide" id="slide<?php echo $i; ?>">
            <div class="container">
                <div class="header">
                    <h1>[Slide <?php echo $i; ?> Title]</h1>
                    <p>[Subtitle for this topic]</p>
                </div>
                <div class="content">
                    <h2 class="section-title">[Section Heading]</h2>

                    <p class="mb-6" style="font-size: 1.05rem; color: var(--gray-700); line-height: 1.7;">
                        [CONTENT: Add your educational content here. This is placeholder for slide <?php echo $i; ?>.]
                    </p>

                    <div class="highlight-box">
                        <h4 style="font-weight: 700; margin-bottom: 0.5rem;">
                            <i class="fas fa-star" style="color: var(--warning);"></i> Key Point
                        </h4>
                        <p style="margin: 0;">[Important takeaway or clinical pearl for this section]</p>
                    </div>

                    <div class="nav-buttons">
                        <button class="btn btn-secondary" data-nav="prev">
                            <i class="fas fa-arrow-left"></i> Previous
                        </button>
                        <button class="btn btn-primary" data-nav="next">
                            Next <i class="fas fa-arrow-right"></i>
                        </button>
                    </div>
                </div>
            </div>
        </div>
    <?php endfor; ?>

    <!-- =====================================================
         SLIDE 20: SUMMARY
         ===================================================== -->
    <div class="slide" id="slide20">
        <div class="container">
            <div class="header">
                <h1><i class="fas fa-clipboard-list"></i> Course Summary</h1>
                <p>Key Takeaways</p>
            </div>
            <div class="content">
                <div class="grid-2">
                    <div class="card" style="border-left: 4px solid var(--success);">
                        <h3 style="font-weight: 700; color: var(--success-dark); margin-bottom: 1rem;">
                            <i class="fas fa-check-double"></i> Core Concepts
                        </h3>
                        <ul class="space-y-3" style="list-style: none; padding: 0;">
                            <li>• [Key concept 1]</li>
                            <li>• [Key concept 2]</li>
                            <li>• [Key concept 3]</li>
                            <li>• [Key concept 4]</li>
                        </ul>
                    </div>
                    <div class="card" style="border-left: 4px solid var(--primary);">
                        <h3 style="font-weight: 700; color: var(--primary-dark); margin-bottom: 1rem;">
                            <i class="fas fa-gem"></i> Clinical Pearls
                        </h3>
                        <ul class="space-y-3" style="list-style: none; padding: 0;">
                            <li>💎 [Pearl 1]</li>
                            <li>💎 [Pearl 2]</li>
                            <li>💎 [Pearl 3]</li>
                            <li>💎 [Pearl 4]</li>
                        </ul>
                    </div>
                </div>

                <div class="highlight-box success mt-6">
                    <h4 style="font-weight: 700; margin-bottom: 0.5rem;">
                        <i class="fas fa-trophy"></i> Ready for the Quiz!
                    </h4>
                    <p style="margin: 0;">You've completed the learning content. Test your knowledge with 5 quick
                        questions.</p>
                </div>

                <div class="nav-buttons">
                    <button class="btn btn-secondary" data-nav="prev">
                        <i class="fas fa-arrow-left"></i> Previous
                    </button>
                    <button class="btn btn-success" data-nav="next">
                        <i class="fas fa-question-circle"></i> Start Quiz
                    </button>
                </div>
            </div>
        </div>
    </div>

    <!-- =====================================================
         SLIDES 21-25: QUIZ QUESTIONS
         ===================================================== -->
    <?php
    $quizTitles = ['Question 1 of 5', 'Question 2 of 5', 'Question 3 of 5', 'Question 4 of 5', 'Final Question'];
    for ($q = 1; $q <= 5; $q++):
        $slideNum = 20 + $q;
        ?>
        <div class="slide" id="slide<?php echo $slideNum; ?>">
            <div class="container">
                <div class="header">
                    <h1><i class="fas fa-question-circle"></i> <?php echo $quizTitles[$q - 1]; ?></h1>
                    <p>Test Your Knowledge</p>
                </div>
                <div class="content">
                    <h2 class="section-title">Question <?php echo $q; ?></h2>
                    <p class="mb-6" style="font-size: 1.1rem; color: var(--gray-800); font-weight: 500;">
                        [CUSTOMIZE: Write your question here]
                    </p>

                    <div id="quiz<?php echo $q; ?>-options">
                        <div class="quiz-option" data-q="<?php echo (int) $q; ?>" data-answer="A">
                            <span class="option-letter">A</span>
                            <span>[Option A text]</span>
                        </div>
                        <div class="quiz-option" data-q="<?php echo (int) $q; ?>" data-answer="B">
                            <span class="option-letter">B</span>
                            <span>[Option B text]</span>
                        </div>
                        <div class="quiz-option" data-q="<?php echo (int) $q; ?>" data-answer="C">
                            <span class="option-letter">C</span>
                            <span>[Option C text]</span>
                        </div>
                        <div class="quiz-option" data-q="<?php echo (int) $q; ?>" data-answer="D">
                            <span class="option-letter">D</span>
                            <span>[Option D text]</span>
                        </div>
                    </div>

                    <div id="quizFeedback<?php echo $q; ?>" class="quiz-feedback mt-4 mb-4" style="display: none;"></div>
                    <div id="quiz<?php echo $q; ?>-explanation" class="quiz-explanation" style="display: none;">
                        <h4><i class="fas fa-info-circle"></i> Explanation</h4>
                        <p>[CUSTOMIZE: Explain the correct answer here]</p>
                    </div>

                    <?php if ($q === 5): ?>
                        <div class="highlight-box success mt-6" id="completion-message" style="display: none;">
                            <h4 style="font-weight: 700; margin-bottom: 0.5rem;">
                                <i class="fas fa-medal"></i> Congratulations!
                            </h4>
                            <p style="margin: 0;">You've completed this course. Click the green button below to save your
                                progress!</p>
                        </div>
                    <?php endif; ?>

                    <div class="nav-buttons">
                        <button class="btn btn-secondary" data-nav="prev">
                            <i class="fas fa-arrow-left"></i> Previous
                        </button>
                        <?php if ($q < 5): ?>
                            <button class="btn btn-primary" data-nav="next">
                                Next Question <i class="fas fa-arrow-right"></i>
                            </button>
                        <?php else: ?>
                            <button class="btn btn-secondary" data-slide-target="1">
                                <i class="fas fa-redo"></i> Restart
                            </button>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
    <?php endfor; ?>

    <!-- Slide 26: Completion -->
    <div class="slide" id="slide26">
        <div class="container">
            <div class="header">
                <h1>Course Completed!</h1>
                <p><?php echo $courseTitle ?? 'Course Title'; ?> - References & Final Assessment</p>
            </div>
            <div class="content">
                <h2 class="section-title">Key Guidelines and Studies</h2>
                <div class="grid grid-cols-2 gap-6 mb-8">
                    <div class="bg-blue-50 p-4 rounded-lg">
                        <h4 class="font-bold text-blue-800">Clinical Guidelines</h4>
                        <ul class="space-y-1 text-sm">
                            <li>• [Guideline 1]</li>
                            <li>• [Guideline 2]</li>
                            <li>• [Guideline 3]</li>
                        </ul>
                    </div>
                    <div class="bg-green-50 p-4 rounded-lg">
                        <h4 class="font-bold text-green-800">Additional Resources</h4>
                        <ul class="space-y-1 text-sm">
                            <li>• [Resource 1]</li>
                            <li>• [Resource 2]</li>
                            <li>• [Resource 3]</li>
                        </ul>
                    </div>
                </div>

                <div class="icon-container mb-8">
                    <div class="icon-card">
                        <i class="fas fa-brain text-purple-500"></i>
                        <h3 class="font-bold text-xl mb-2">Knowledge Acquired</h3>
                        <p>Mastered core concepts and evidence-based strategies</p>
                    </div>
                    <div class="icon-card">
                        <i class="fas fa-user-md text-green-500"></i>
                        <h3 class="font-bold text-xl mb-2">Clinical Skills</h3>
                        <p>Enhanced assessment and management capabilities</p>
                    </div>
                    <div class="icon-card">
                        <i class="fas fa-award text-blue-500"></i>
                        <h3 class="font-bold text-xl mb-2">Professional Development</h3>
                        <p>Contributed to continuing medical education goals</p>
                    </div>
                </div>

                <div class="text-center">
                    <div class="bg-green-50 p-8 rounded-lg mb-6">
                        <i class="fas fa-trophy text-6xl text-green-600 mb-4"></i>
                        <h2 class="text-2xl font-bold text-green-800 mb-2">Congratulations!</h2>
                        <p class="text-lg text-green-700">You have successfully completed this course.</p>
                    </div>
                    <button class="btn js-complete-btn">Complete Course</button>
                </div>
                <div class="text-center mt-8 text-sm text-gray-500">
                    <p>This course is based on current evidence-based guidelines and best practices in emergency
                        medicine.</p>
                </div>
                <div class="nav-buttons">
                    <button class="btn btn-secondary" data-nav="prev"><i class="fas fa-arrow-left"></i>
                        Previous</button>
                    <button class="btn" data-slide-target="1">Restart Course <i class="fas fa-redo"></i></button>
                </div>
            </div>
        </div>
    </div>

    <!-- Complete Button -->

    <!-- Author Box -->

    <!-- =====================================================
         NAVIGATION & QUIZ JAVASCRIPT
         ===================================================== -->

</body>

</html>
