<?php
/**
 * Course structure audit — admin / CLI only.
 * Note: directory is also blocked by reports/.htaccess for web access.
 */
if (PHP_SAPI !== 'cli') {
    require_once __DIR__ . '/../includes/auth.php';
    checkRole('admin');
    requireFullActivation();
}

header('Content-Type: application/json; charset=utf-8');
header('X-Robots-Tag: noindex, nofollow');
header('Cache-Control: no-store, no-cache, must-revalidate, max-age=0');

$coursesDir = __DIR__ . '/../courses';
$results = [];

$dirs = array_filter(glob($coursesDir . '/*'), 'is_dir');

foreach ($dirs as $dir) {
    $courseName = basename($dir);
    $indexFile = $dir . '/index.php';

    if (!file_exists($indexFile)) {
        $results[$courseName] = ['error' => 'No index.php found'];
        continue;
    }

    $content = file_get_contents($indexFile);

    // Check Slide Count
    $slideCount = substr_count($content, '<div class="slide');

    // Check Summary
    $hasSummary = stripos($content, 'Summary') !== false || stripos($content, 'Key Takeaways') !== false;

    // Check MCQs
    // Simple heuristic: count occurrences of "question:" in the JS array, or "Quiz Question" in HTML
    $mcqCount = substr_count($content, 'question: "') + substr_count($content, "question: '");
    if ($mcqCount == 0) {
        $mcqCount = substr_count($content, '<h1>Quiz Question');
    }

    // Check References
    $hasReferences = stripos($content, 'References') !== false;

    // Check Buttons
    $hasAuthorBox = strpos($content, 'author-box') !== false;
    $hasHomeBtn = strpos($content, 'home-btn') !== false;
    $hasForumBtn = strpos($content, 'forum-btn') !== false;
    $hasCopyrightBtn = strpos($content, 'copyright-btn') !== false;
    $hasCompleteBtn = strpos($content, 'complete-btn') !== false;
    $hasMadeBy = stripos($content, 'Made by AAliMD') !== false;

    // Check MCQ Feedback Logic
    // Looking for the specific feedback HTML structure or logic
    $hasCorrectFeedback = strpos($content, 'Correct!') !== false && strpos($content, 'bg-green-100') !== false;
    $hasIncorrectFeedback = strpos($content, 'Incorrect') !== false && strpos($content, 'bg-red-100') !== false;
    $hasStandardFeedback = $hasCorrectFeedback && $hasIncorrectFeedback;

    $results[$courseName] = [
        'slides' => $slideCount,
        'has_summary' => $hasSummary,
        'mcq_count' => $mcqCount,
        'has_references' => $hasReferences,
        'buttons' => [
            'author' => $hasAuthorBox,
            'home' => $hasHomeBtn,
            'forum' => $hasForumBtn,
            'copyright' => $hasCopyrightBtn,
            'complete' => $hasCompleteBtn,
            'made_by' => $hasMadeBy
        ],
        'standard_feedback' => $hasStandardFeedback
    ];
}

echo json_encode($results, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);
