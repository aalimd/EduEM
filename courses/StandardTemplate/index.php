<?php
/** @note PHP 8.4+ runtime target (EduBasic modernization) */
require_once __DIR__ . '/../../includes/course_auth.php';
require_once __DIR__ . '/../../includes/legacy_course_shell.php';

header('Content-Type: text/html; charset=utf-8');
header('X-Frame-Options: DENY');
header('X-Content-Type-Options: nosniff');
header('X-XSS-Protection: 1; mode=block');
header('Referrer-Policy: no-referrer');

$cspNonce = base64_encode(random_bytes(16));
$noJs = isset($_GET['no_js']) && $_GET['no_js'] === '1';
if ($noJs) {
    header("Content-Security-Policy: default-src 'self'; base-uri 'self'; form-action 'self'; frame-ancestors 'none'; script-src 'none'; object-src 'none'; img-src 'self' data: https:; style-src 'self' 'unsafe-inline'; font-src 'self'; connect-src 'self'");
} else {
    $cspHeader = "default-src 'self'; base-uri 'self'; form-action 'self'; frame-ancestors 'none'; script-src 'self' 'nonce-{$cspNonce}'; object-src 'none'; img-src 'self' data: https:; style-src 'self' 'unsafe-inline'; font-src 'self'; connect-src 'self'";
    header('Content-Security-Policy: ' . $cspHeader);
}

// Internal authoring scaffold only.
$courseTitle = 'Standard Lesson Template';
$courseSubtitle = 'Internal Authoring Scaffold for New Courses';
$courseId = (int) ($course_id ?? 0);
$courseRole = 'template';
$authorName = 'AAliMD';
$courseYear = '2026';
$publishable = false;

if ($publishable !== true) {
    http_response_code(404);
    exit('Internal template only. Copy this folder into a new course directory before publishing.');
}

$contentSlides = [
    [
        'title' => 'Topic Overview',
        'subtitle' => 'Why This Course Matters',
        'heading' => 'Replace With Your Opening Teaching Point',
        'content' => 'Author note: open with the real emergency medicine problem. Tell the learner why this topic matters in the first five minutes of care, what gets missed, and what bad outcome you are helping them prevent.',
        'pearl' => 'Best practice: make the first content slide feel clinical, not academic. Start with bedside urgency and high-yield framing.',
    ],
    [
        'title' => 'Core Pathophysiology',
        'subtitle' => 'Mechanism of Disease',
        'heading' => 'Explain the Underlying Process',
        'content' => 'Author note: explain the disease process in simple language. Focus on the physiology that changes diagnosis or treatment decisions in the ED rather than writing a textbook chapter.',
        'pearl' => 'Ask: what part of the pathophysiology changes what I do tonight in the emergency department?',
    ],
    [
        'title' => 'Epidemiology and Risk',
        'subtitle' => 'Who Gets This and Why',
        'heading' => 'High-Risk Patient Groups',
        'content' => 'Author note: list the risk factors, vulnerable populations, or historical clues that should increase bedside suspicion. Keep it clinically actionable rather than exhaustive.',
        'pearl' => 'The best risk-factor slide helps the learner raise or lower pretest probability at the bedside.',
    ],
    [
        'title' => 'Clinical Presentation',
        'subtitle' => 'Typical and Atypical Features',
        'heading' => 'What the Learner Should Recognize',
        'content' => 'Author note: describe the classic symptom pattern, then name the atypical or easy-to-miss presentations. This is often one of the highest-value slides in the whole course.',
        'pearl' => 'Always include the “don’t-miss atypical presentation” group: older adults, immunocompromised patients, children, pregnancy, or other relevant populations.',
    ],
    [
        'title' => 'Focused Examination',
        'subtitle' => 'Findings That Change Management',
        'heading' => 'Bedside Exam Priorities',
        'content' => 'Author note: tell the learner exactly what to look for on exam and why it matters. Separate reassuring findings from red flags whenever possible.',
        'pearl' => 'A good exam slide answers: what do I need to touch, compare, listen for, or document before I order more tests?',
    ],
    [
        'title' => 'Initial Tests',
        'subtitle' => 'First-Line Diagnostics',
        'heading' => 'What to Order Early',
        'content' => 'Author note: explain the first diagnostic tests, what they help with, and their limitations. Mention when a normal first test is not enough.',
        'pearl' => 'State clearly what a first test can rule in, what it cannot rule out, and when repeat testing is needed.',
        'extra_html' => '<div class="card mt-6"><h3 style="font-weight:700; margin-bottom:1rem;"><i class="fas fa-table" style="color: var(--primary);"></i> Decision Table Placeholder</h3><table style="width:100%; border-collapse: collapse;"><thead><tr><th style="text-align:left; padding:0.75rem; border-bottom:1px solid #d1d5db;">Test</th><th style="text-align:left; padding:0.75rem; border-bottom:1px solid #d1d5db;">Use</th><th style="text-align:left; padding:0.75rem; border-bottom:1px solid #d1d5db;">Pitfall</th></tr></thead><tbody><tr><td style="padding:0.75rem; border-bottom:1px solid #e5e7eb;">Example test</td><td style="padding:0.75rem; border-bottom:1px solid #e5e7eb;">What it helps clarify</td><td style="padding:0.75rem; border-bottom:1px solid #e5e7eb;">When it misleads</td></tr><tr><td style="padding:0.75rem;">Second example</td><td style="padding:0.75rem;">Why it matters</td><td style="padding:0.75rem;">What the learner should remember</td></tr></tbody></table></div>',
    ],
    [
        'title' => 'Risk Stratification',
        'subtitle' => 'Who Needs Escalation',
        'heading' => 'Scoring Tools and Clinical Judgment',
        'content' => 'Author note: include scores only if they genuinely help decisions. Explain when the tool is useful, when it is dangerous to over-trust it, and what high-risk features should override the score.',
        'pearl' => 'If a patient looks sick, the score supports your plan; it does not veto it.',
    ],
    [
        'title' => 'Differential Diagnosis',
        'subtitle' => 'Look-Alikes and Alternatives',
        'heading' => 'Dangerous Mimics',
        'content' => 'Author note: compare the main diagnosis with the most dangerous alternatives. This slide should protect the learner from anchoring too early.',
        'pearl' => 'The best differential slide names the specific clue that should make the learner pivot.',
        'extra_html' => '<div class="grid-2 mt-6"><div class="card"><h3 style="font-weight:700; margin-bottom:0.75rem;">Mimic 1</h3><p>Replace with how it overlaps and how to separate it clinically.</p></div><div class="card"><h3 style="font-weight:700; margin-bottom:0.75rem;">Mimic 2</h3><p>Replace with the bedside clue or first test that points away from the main diagnosis.</p></div></div>',
    ],
    [
        'title' => 'Immediate ED Actions',
        'subtitle' => 'The First Hour',
        'heading' => 'Initial Management Sequence',
        'content' => 'Author note: describe the first-hour workflow in order. Include monitoring, IV access, labs, early medications, consultant notification, or resuscitation priorities as appropriate.',
        'pearl' => 'This slide should read like a real ED algorithm, not a generic management paragraph.',
    ],
    [
        'title' => 'Treatment Step 1',
        'subtitle' => 'First-Line Therapy',
        'heading' => 'What to Do First',
        'content' => 'Author note: explain the initial treatment step, target, and common pitfall. Use exact physiologic targets when relevant.',
        'pearl' => 'If there is a common wrong first step, call it out directly.',
    ],
    [
        'title' => 'Treatment Step 2',
        'subtitle' => 'Escalation Therapy',
        'heading' => 'What to Do When First-Line Care Is Not Enough',
        'content' => 'Author note: describe when to escalate, what to add, and how to reassess. This is where many weak courses stay too vague.',
        'pearl' => 'The escalation slide should answer: what makes me change course, and what is the next move?',
    ],
    [
        'title' => 'Procedures or Advanced Support',
        'subtitle' => 'Optional High-Acuity Section',
        'heading' => 'What the Learner Needs to Know in Critical Cases',
        'content' => 'Author note: use this slide for procedures, advanced imaging, airway decisions, vasoactives, invasive monitoring, or other high-acuity interventions when relevant.',
        'pearl' => 'If the topic does not need this slide, repurpose it for another management pearl instead of leaving it generic.',
    ],
    [
        'title' => 'Complications',
        'subtitle' => 'What Can Go Wrong',
        'heading' => 'Early Deterioration Triggers',
        'content' => 'Author note: list the complications that change urgency, consultant involvement, or monitoring needs. Focus on what the ED clinician can recognize early.',
        'pearl' => 'A complications slide should make the learner faster at noticing deterioration, not just aware that bad things exist.',
    ],
    [
        'title' => 'Special Populations',
        'subtitle' => 'Patients Who Need Modified Thinking',
        'heading' => 'Children, Pregnancy, Older Adults, or Other Relevant Groups',
        'content' => 'Author note: highlight the one or two populations where the presentation, differential, or treatment changes meaningfully.',
        'pearl' => 'Special populations are usually where missed diagnoses happen. Make this section practical.',
    ],
    [
        'title' => 'Pitfalls',
        'subtitle' => 'Common Errors',
        'heading' => 'How Learners Get Burned on This Topic',
        'content' => 'Author note: list the high-frequency cognitive and systems errors. Think missed diagnosis, wrong test timing, delayed escalation, or misleading reassurance.',
        'pearl' => 'If you want a course to feel real, write the mistake slide honestly.',
    ],
    [
        'title' => 'Disposition',
        'subtitle' => 'Admit, Observe, Transfer, or Discharge',
        'heading' => 'Closing the Loop Safely',
        'content' => 'Author note: tell the learner what drives disposition and what must be documented in the plan. Include transfer triggers when relevant.',
        'pearl' => 'Disposition is part of management. Avoid ending the course before the actual close-out decision.',
    ],
    [
        'title' => 'Follow-Up and Prevention',
        'subtitle' => 'What Happens After the ED',
        'heading' => 'Ongoing Care',
        'content' => 'Author note: include recurrence prevention, counseling, outpatient testing, medication adherence, or specialty follow-up if it matters to outcomes.',
        'pearl' => 'This slide is optional for some topics, but it often turns a good course into a complete one.',
    ],
];

$quizData = [
    [
        'q' => 'Replace this with a high-yield clinical question that tests recognition, not trivia.',
        'opts' => [
            'A' => 'Replace with option A',
            'B' => 'Replace with option B',
            'C' => 'Replace with option C',
            'D' => 'Replace with option D',
        ],
        'ans' => 'A',
        'exp' => 'Author note: explain why the correct answer is right and why the learner should care in real clinical practice.',
    ],
    [
        'q' => 'Write a second question that tests interpretation, prioritization, or next-step thinking.',
        'opts' => [
            'A' => 'Replace with option A',
            'B' => 'Replace with option B',
            'C' => 'Replace with option C',
            'D' => 'Replace with option D',
        ],
        'ans' => 'B',
        'exp' => 'Author note: keep explanations short, specific, and clinically anchored.',
    ],
    [
        'q' => 'Use at least one question to test a dangerous pitfall or commonly missed pattern.',
        'opts' => [
            'A' => 'Replace with option A',
            'B' => 'Replace with option B',
            'C' => 'Replace with option C',
            'D' => 'Replace with option D',
        ],
        'ans' => 'C',
        'exp' => 'Author note: the best MCQs reinforce a decision threshold, not just a memorized phrase.',
    ],
    [
        'q' => 'Test treatment sequencing, escalation, or disposition when relevant.',
        'opts' => [
            'A' => 'Replace with option A',
            'B' => 'Replace with option B',
            'C' => 'Replace with option C',
            'D' => 'Replace with option D',
        ],
        'ans' => 'D',
        'exp' => 'Author note: do not let all questions sit at the same difficulty level.',
    ],
    [
        'q' => 'Use the final question for the one thing you most want remembered after the course ends.',
        'opts' => [
            'A' => 'Replace with option A',
            'B' => 'Replace with option B',
            'C' => 'Replace with option C',
            'D' => 'Replace with option D',
        ],
        'ans' => 'A',
        'exp' => 'Author note: the final question should reinforce the highest-risk take-home point.',
    ],
];

$totalSlides = 2 + count($contentSlides) + 1 + count($quizData) + 1;
$estimatedMinutes = 20;
$backToCoursesUrl = rtrim(getBasePath(), '/') . '/student/courses.php';
$backLinkLabel = 'Back to Courses';
$bookmarkConfig = buildLegacyCourseBookmarkConfig($courseId, 'StandardTemplate');
?><!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token"
        content="<?php echo isset($_SESSION['csrf_token']) ? htmlspecialchars($_SESSION['csrf_token'], ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') : ''; ?>">
    <meta name="course-id" content="<?php echo (int) $courseId; ?>">
    <meta name="course-author" content="<?php echo htmlspecialchars($authorName, ENT_QUOTES, 'UTF-8'); ?>">
    <meta name="course-year" content="<?php echo htmlspecialchars($courseYear, ENT_QUOTES, 'UTF-8'); ?>">
    <meta name="course-estimated-minutes" content="<?php echo (int) $estimatedMinutes; ?>">
    <meta name="course-total-slides" content="<?php echo (int) $totalSlides; ?>">
    <title><?php echo htmlspecialchars($courseTitle, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8'); ?></title>
    <?php if (function_exists('renderFaviconTags')) { renderFaviconTags(); } ?>


    <link rel="stylesheet" href="../../assets/vendor/fontawesome/css/all.min.css">
    <link rel="stylesheet" href="../../assets/css/site-fonts.css">
    <link rel="stylesheet" href="../../css/tailwind.min.css">
    <link rel="stylesheet" href="<?php echo htmlspecialchars(asset_relative_url('assets/css/course-shell-ui.css', '../../'), ENT_QUOTES); ?>
    <link rel="stylesheet" href="../../assets/css/course-theme-compat.css" data-edu-course-compat="1">
">
    <?php if (!$noJs): ?>
        <script nonce="<?php echo $cspNonce; ?>">
            window.DISABLE_FLOATING_BUTTONS = true;
            window.COURSE_ID = <?php echo (int) $courseId; ?>;
            window.EDU_SHELL_COURSE = true;
            window.EDU_SHELL_BOOKMARKS = <?php echo json_encode($bookmarkConfig, JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_UNESCAPED_SLASHES); ?>;
        </script>
        <script nonce="<?php echo $cspNonce; ?>" src="<?php echo htmlspecialchars(asset_relative_url('assets/script.js', '../../'), ENT_QUOTES); ?>"></script>
        <script nonce="<?php echo $cspNonce; ?>" src="<?php echo htmlspecialchars(asset_relative_url('assets/js/course_shell.js', '../../'), ENT_QUOTES); ?>"></script>
        <script nonce="<?php echo $cspNonce; ?>" src="<?php echo htmlspecialchars(asset_relative_url('courses/StandardTemplate/course.js', '../../'), ENT_QUOTES); ?>"></script>
    <?php endif; ?>

    <link rel="stylesheet" href="../../assets/css/course-variables.css">
    <link rel="stylesheet" href="../../assets/css/themes/theme-standard.css">
    <link rel="stylesheet" href="../../assets/css/course-base.css">
    <link rel="stylesheet" href="../../assets/css/course-components.css">
    <link rel="stylesheet" href="../../assets/css/course-animations.css">
    <link rel="stylesheet" href="../../assets/css/course-dark-mode.css">
    <link rel="stylesheet" href="../../css/style.css">
    <link rel="stylesheet" href="../../css/course_style.css">
    <script nonce="<?php echo $cspNonce; ?>" src="<?php echo htmlspecialchars(asset_relative_url('assets/course_event_runtime.js', '../../'), ENT_QUOTES); ?>" defer></script>
    <link rel="stylesheet" href="../../assets/css/course-dual-mode-fix.css" data-edu-dual-mode="1">
</head>
<body data-course-shell="1">

    <?php renderLegacyCourseShellStart(
        $courseTitle,
        $courseSubtitle,
        $estimatedMinutes,
        $totalSlides,
        $backToCoursesUrl,
        $bookmarkConfig,
        $backLinkLabel
    ); ?>

    <div class="slide active" id="slide1">
        <div class="container">
            <div class="header">
                <h1><i class="fas fa-layer-group pulse"></i> <?php echo htmlspecialchars($courseTitle, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8'); ?></h1>
                <p><?php echo htmlspecialchars($courseSubtitle, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8'); ?> | <?php echo htmlspecialchars($courseYear, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8'); ?> Edition</p>
            </div>
            <div class="content">
                <h2 class="section-title">How to Use This Template</h2>
                <p class="mb-6" style="font-size: 1.1rem; color: var(--gray-600); line-height: 1.75;">
                    This folder is the standard scaffold for new authored courses. Duplicate the directory, rename it to
                    the new course slug, update the arrays at the top of the file, then register the new directory in the
                    database as an active course. Do not publish directly from this template folder.
                </p>

                <div class="grid-2 mt-6">
                    <div class="icon-card">
                        <i class="fas fa-list-check"></i>
                        <h3>Core Scaffold</h3>
                        <p>17 content slides, summary, quiz, and completion flow</p>
                    </div>
                    <div class="icon-card">
                        <i class="fas fa-screwdriver-wrench"></i>
                        <h3>Author Notes</h3>
                        <p>Every section tells the next author what belongs there</p>
                    </div>
                </div>

                <div class="highlight-box success mt-6">
                    <h4 style="font-weight: 700; margin-bottom: 0.5rem;">
                        <i class="fas fa-clipboard-check"></i> Author Checklist
                    </h4>
                    <p style="margin: 0;">Before publishing a copy, replace every placeholder, add at least one table or
                        algorithm, add real references, and confirm the quiz explanations teach something useful.</p>
                </div>

                <div class="nav-buttons">
                    <div></div>
                    <button class="btn btn-primary" data-nav="next">
                        Review Template <i class="fas fa-arrow-right"></i>
                    </button>
                </div>
            </div>
        </div>
    </div>

    <div class="slide" id="slide2">
        <div class="container">
            <div class="header">
                <h1><i class="fas fa-bullseye"></i> Template Goals</h1>
                <p>What Every New Course Should Achieve</p>
            </div>
            <div class="content">
                <div class="grid-2">
                    <div class="card">
                        <h3 style="font-weight: 700; color: var(--primary-dark); margin-bottom: 1rem;">
                            <i class="fas fa-book-open" style="color: var(--warning);"></i> Educational Goals
                        </h3>
                        <ul class="space-y-3" style="list-style: none; padding: 0;">
                            <li>✓ Clear symptom recognition and red-flag framing</li>
                            <li>✓ Real ED decision points, not generic textbook summaries</li>
                            <li>✓ Practical treatment sequencing and disposition guidance</li>
                        </ul>
                    </div>
                    <div class="card">
                        <h3 style="font-weight: 700; color: var(--success-dark); margin-bottom: 1rem;">
                            <i class="fas fa-gem" style="color: var(--success);"></i> Quality Goals
                        </h3>
                        <ul class="space-y-3" style="list-style: none; padding: 0;">
                            <li>✓ At least 20 meaningful teaching slides in the final course copy</li>
                            <li>✓ 5 strong MCQs with explanations</li>
                            <li>✓ Real references plus one or more tables, figures, or algorithms</li>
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

    <?php
    $slideCounter = 3;
    foreach ($contentSlides as $slide):
        ?>
        <div class="slide" id="slide<?php echo $slideCounter; ?>">
            <div class="container">
                <div class="header">
                    <h1><?php echo htmlspecialchars($slide['title'], ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8'); ?></h1>
                    <p><?php echo htmlspecialchars($slide['subtitle'], ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8'); ?></p>
                </div>
                <div class="content">
                    <h2 class="section-title"><?php echo htmlspecialchars($slide['heading'], ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8'); ?></h2>

                    <p class="mb-6" style="font-size: 1.05rem; color: var(--gray-700); line-height: 1.8;">
                        <?php echo htmlspecialchars($slide['content'], ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8'); ?>
                    </p>

                    <?php if (!empty($slide['extra_html'])): ?>
                        <?php echo $slide['extra_html']; ?>
                    <?php endif; ?>

                    <div class="highlight-box mt-6">
                        <h4 style="font-weight: 700; margin-bottom: 0.5rem;">
                            <i class="fas fa-star" style="color: var(--warning);"></i> Template Note
                        </h4>
                        <p style="margin: 0;"><?php echo htmlspecialchars($slide['pearl'], ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8'); ?></p>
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
        <?php
        $slideCounter++;
    endforeach;
    $summarySlideNum = $slideCounter;
    ?>

    <div class="slide" id="slide<?php echo $summarySlideNum; ?>">
        <div class="container">
            <div class="header">
                <h1><i class="fas fa-clipboard-list"></i> Template Summary</h1>
                <p>Final Author Review</p>
            </div>
            <div class="content">
                <div class="grid-2">
                    <div class="card" style="border-left: 4px solid var(--success);">
                        <h3 style="font-weight: 700; color: var(--success-dark); margin-bottom: 1rem;">
                            <i class="fas fa-check-double"></i> Must-Haves
                        </h3>
                        <ul class="space-y-3" style="list-style: none; padding: 0;">
                            <li>• Topic-specific opening and bedside relevance</li>
                            <li>• Diagnostic and management decision points</li>
                            <li>• Dangerous mimics, pitfalls, and disposition plan</li>
                            <li>• References plus at least one visual decision aid</li>
                        </ul>
                    </div>
                    <div class="card" style="border-left: 4px solid var(--primary);">
                        <h3 style="font-weight: 700; color: var(--primary-dark); margin-bottom: 1rem;">
                            <i class="fas fa-triangle-exclamation"></i> Do Not Publish If
                        </h3>
                        <ul class="space-y-3" style="list-style: none; padding: 0;">
                            <li>• Placeholder text is still visible</li>
                            <li>• The course lacks a true first-hour workflow</li>
                            <li>• The quiz tests trivia instead of clinical reasoning</li>
                            <li>• The references or disposition plan are missing</li>
                        </ul>
                    </div>
                </div>

                <div class="highlight-box success mt-6">
                    <h4 style="font-weight: 700; margin-bottom: 0.5rem;">
                        <i class="fas fa-trophy"></i> Template Ready for Adaptation
                    </h4>
                    <p style="margin: 0;">The next author should copy this scaffold into a real course directory, then
                        replace the placeholders with topic-specific teaching and evidence.</p>
                </div>

                <div class="nav-buttons">
                    <button class="btn btn-secondary" data-nav="prev">
                        <i class="fas fa-arrow-left"></i> Previous
                    </button>
                    <button class="btn btn-success" data-nav="next">
                        <i class="fas fa-question-circle"></i> Review Quiz Template
                    </button>
                </div>
            </div>
        </div>
    </div>

    <?php
    $quizTitles = ['Question 1 of 5', 'Question 2 of 5', 'Question 3 of 5', 'Question 4 of 5', 'Final Question'];
    foreach ($quizData as $idx => $quiz):
        $q = $idx + 1;
        $slideNum = $summarySlideNum + $q;
        ?>
        <div class="slide" id="slide<?php echo $slideNum; ?>">
            <div class="container">
                <div class="header">
                    <h1><i class="fas fa-question-circle"></i> <?php echo $quizTitles[$q - 1]; ?></h1>
                    <p>Quiz Template</p>
                </div>
                <div class="content">
                    <h2 class="section-title">Question <?php echo $q; ?></h2>
                    <p class="mb-6" style="font-size: 1.1rem; color: var(--gray-800); font-weight: 500;">
                        <?php echo htmlspecialchars($quiz['q'], ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8'); ?>
                    </p>

                    <div id="quiz<?php echo $q; ?>-options" class="space-y-3"
                        data-correct-answer="<?php echo htmlspecialchars($quiz['ans'], ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8'); ?>">
                        <?php foreach ($quiz['opts'] as $letter => $text): ?>
                            <div class="quiz-option" data-q="<?php echo $q; ?>" data-answer="<?php echo $letter; ?>">
                                <span class="option-letter"><?php echo $letter; ?></span>
                                <span><?php echo htmlspecialchars($text, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8'); ?></span>
                            </div>
                        <?php endforeach; ?>
                    </div>

                    <div id="quizFeedback<?php echo $q; ?>" class="quiz-feedback mt-4 mb-4" style="display: none;"></div>
                    <div id="quiz<?php echo $q; ?>-explanation" class="quiz-explanation" style="display: none;">
                        <h4><i class="fas fa-info-circle"></i> Explanation</h4>
                        <p><?php echo htmlspecialchars($quiz['exp'], ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8'); ?></p>
                    </div>

                    <?php if ($q === 5): ?>
                        <div class="highlight-box success mt-6" id="completion-message" style="display: none;">
                            <h4 style="font-weight: 700; margin-bottom: 0.5rem;">
                                <i class="fas fa-medal"></i> Template Quiz Complete
                            </h4>
                            <p style="margin: 0;">Use the completion slide as a final author QA checklist before a copied
                                course goes live.</p>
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
                            <button class="btn btn-success" data-nav="next">
                                Finish Review <i class="fas fa-flag-checkered"></i>
                            </button>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
    <?php endforeach; ?>

    <div class="slide" id="slide<?php echo $summarySlideNum + count($quizData) + 1; ?>">
        <div class="container">
            <div class="header">
                <h1>Template Complete</h1>
                <p><?php echo htmlspecialchars($courseTitle, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8'); ?> - Author QA and Reference Checklist</p>
            </div>
            <div class="content">
                <h2 class="section-title">Final Author QA</h2>
                <div class="grid grid-cols-2 gap-6 mb-8">
                    <div class="bg-blue-50 p-4 rounded-lg">
                        <h4 class="font-bold text-blue-800">Reference Checklist</h4>
                        <ul class="space-y-1 text-sm">
                            <li>• Add current guideline names and publication years</li>
                            <li>• Add one landmark trial or evidence review if relevant</li>
                            <li>• Ensure all recommendations match your cited evidence</li>
                        </ul>
                    </div>
                    <div class="bg-green-50 p-4 rounded-lg">
                        <h4 class="font-bold text-green-800">Release Checklist</h4>
                        <ul class="space-y-1 text-sm">
                            <li>• Replace placeholders in title, content, and quiz text</li>
                            <li>• Add at least one real table, figure, or algorithm</li>
                            <li>• Register the copied folder as an active course directory</li>
                        </ul>
                    </div>
                </div>

                <div class="icon-container mb-8">
                    <div class="icon-card">
                        <i class="fas fa-brain text-purple-500"></i>
                        <h3 class="font-bold text-xl mb-2">Teaching Depth</h3>
                        <p>Make sure the copied course teaches decisions, not just definitions</p>
                    </div>
                    <div class="icon-card">
                        <i class="fas fa-user-md text-green-500"></i>
                        <h3 class="font-bold text-xl mb-2">Clinical Utility</h3>
                        <p>Every slide should help the learner act faster or more safely</p>
                    </div>
                    <div class="icon-card">
                        <i class="fas fa-award text-blue-500"></i>
                        <h3 class="font-bold text-xl mb-2">Publication Discipline</h3>
                        <p>Only the copied course folder should go live, never this template itself</p>
                    </div>
                </div>

                <div class="text-center">
                    <div class="bg-green-50 p-8 rounded-lg mb-6">
                        <i class="fas fa-screwdriver-wrench text-6xl text-green-600 mb-4"></i>
                        <h2 class="text-2xl font-bold text-green-800 mb-2">Template Review Finished</h2>
                        <p class="text-lg text-green-700">This scaffold is ready to be copied and adapted into a real
                            course directory.</p>
                    </div>
                    <button class="btn js-complete-btn">Complete Review</button>
                </div>
                <div class="text-center mt-8 text-sm text-gray-500">
                    <p>This internal template should stay inactive in the database and hidden from student course listings.</p>
                </div>
                <div class="nav-buttons">
                    <button class="btn btn-secondary" data-nav="prev"><i class="fas fa-arrow-left"></i> Previous</button>
                    <button class="btn" data-slide-target="1">Restart Template <i class="fas fa-redo"></i></button>
                </div>
            </div>
        </div>
    </div>

    <?php renderLegacyCourseShellEnd(); ?>

<!-- EDU_EVIDENCE_FOOTER: auto-updated clinical source trail -->
<section class="edu-evidence-footer" aria-label="Key evidence sources" style="max-width:56rem;margin:2rem auto;padding:1.25rem 1.5rem;border:1px solid #e5e7eb;border-radius:0.75rem;background:#f8fafc;">
  <h2 style="font-size:1.1rem;font-weight:700;color:#0f172a;margin:0 0 0.5rem 0;"><i class="fas fa-book-medical" aria-hidden="true"></i> Key Evidence Sources</h2>
  <p style="font-size:0.85rem;color:#475569;margin:0 0 0.75rem 0;">Primary guidelines and landmark sources for this module. Confirm local protocols and the newest society updates before practice change.</p>
  <ul style="margin:0;padding-left:1.1rem;font-size:0.9rem;color:#1e293b;">
    <li style="margin:0.35rem 0;"><a href="https://www.acep.org/patient-care/clinical-policies/" target="_blank" rel="noopener noreferrer" style="color:#1d4ed8;text-decoration:underline;">Internal authoring template — attach topic-specific guideline links before publishing</a></li>
    <li style="margin:0.35rem 0;"><a href="https://www.acep.org/patient-care/clinical-policies/" target="_blank" rel="noopener noreferrer" style="color:#1d4ed8;text-decoration:underline;">ACEP clinical policies for topic-specific authoring</a></li>
    <li style="margin:0.35rem 0;"><a href="https://cpr.heart.org/en/resuscitation-science/cpr-and-ecc-guidelines" target="_blank" rel="noopener noreferrer" style="color:#1d4ed8;text-decoration:underline;">AHA CPR & ECC guidelines hub</a></li>
    <li style="margin:0.35rem 0;"><a href="https://pubmed.ncbi.nlm.nih.gov/" target="_blank" rel="noopener noreferrer" style="color:#1d4ed8;text-decoration:underline;">PubMed clinical literature search starting point</a></li>
  </ul>
  <p style="font-size:0.75rem;color:#64748b;margin:0.75rem 0 0 0;">Evidence trail last reviewed: 2026-07 (portfolio quality pass). Educational content — not a substitute for clinical judgment.</p>
</section>

</body>
</html>
