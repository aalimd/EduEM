<?php
if (PHP_SAPI !== 'cli' && !defined('CLI_ACCESS')) {
    http_response_code(403);
    header('Content-Type: text/plain; charset=utf-8');
    exit("403 Forbidden: This script is CLI-only.\n");
}

/**
 * Batch update script to add MCQ feedback functionality to all course files
 * Run this script via web browser: http://yourdomain.com/scripts/batch_update_mcq_feedback.php
 */

$coursesDir = __DIR__ . '/../courses/';
$updatedFiles = [];
$skippedFiles = [];

// List of course files that use selectQuizAnswer
$courseFiles = [
    'BackPainManagement/index.php',
    'BackPain/index.php',
    'DizzinessVertigo/index.php',
    'AbdominalPainDemo/index.php',
    'Diplopia/index.php',
    'DepressedConsciousness/index.php',
    'Cyanosis/index.php',
    'CardiacResuscitation/index.php',
    'BrainResuscitation/index.php',
    'AlteredMentalStatus/index.php',
    'Airway/index.php',
    'AdultFever/index.php',
    'AbdominalPain/index.php',
    'TraumaResus/index.php',
    'Dyspnea/index.php',
];

foreach ($courseFiles as $file) {
    $filePath = $coursesDir . $file;
    
    if (!file_exists($filePath)) {
        $skippedFiles[] = "$file (not found)";
        continue;
    }
    
    $content = file_get_contents($filePath);
    $originalContent = $content;
    
    // Check if function needs updating (look for old pattern without feedbackDiv)
    if (strpos($content, 'function selectQuizAnswer') === false) {
        $skippedFiles[] = "$file (no selectQuizAnswer function)";
        continue;
    }
    
    // Skip if already updated (has feedbackDiv)
    if (strpos($content, 'const feedbackDiv = document.getElementById') !== false) {
        $skippedFiles[] = "$file (already updated)";
        continue;
    }
    
    // Update selectQuizAnswer function - add feedbackDiv variable
    $pattern1 = '/const explanationDiv = document\.getElementById\(`quizExplanation\$\{questionNumber\}`\);/';
    $replacement1 = "const explanationDiv = document.getElementById(`quizExplanation\${questionNumber}`);\n            const feedbackDiv = document.getElementById(`quizFeedback\${questionNumber}`);";
    $content = preg_replace($pattern1, $replacement1, $content);
    
    // Add feedback message display logic before explanation
    $pattern2 = '/\/\/ Check if correct\s+const isCorrect = selectedIndex === correctIndex;\s+if \(isCorrect\) \{/';
    $replacement2 = "// Check if correct\n            const isCorrect = selectedIndex === correctIndex;\n\n            // Show feedback message first\n            if (feedbackDiv) {\n                if (isCorrect) {\n                    feedbackDiv.innerHTML = '<div class=\"highlight-box success\"><h4><i class=\"fas fa-check-circle\"></i> Correct!</h4><p>Well done! Your answer is correct.</p></div>';\n                } else {\n                    feedbackDiv.innerHTML = '<div class=\"highlight-box\" style=\"background-color: #fee; border-left: 4px solid var(--danger);\"><h4><i class=\"fas fa-times-circle\"></i> Incorrect</h4><p>That\\'s not the correct answer. The correct answer is highlighted below.</p></div>';\n                }\n                feedbackDiv.style.display = 'block';\n            }\n\n            if (isCorrect) {";
    $content = preg_replace($pattern2, $replacement2, $content);
    
    // Update explanation display to check if explanationDiv exists
    $content = str_replace('explanationDiv.style.display = \'block\';', 'if (explanationDiv) explanationDiv.style.display = \'block\';', $content);
    
    // Add feedback divs before explanation divs (for questions 1-5)
    for ($i = 1; $i <= 5; $i++) {
        $pattern = '/(\s*)<div id="quizExplanation' . $i . '" class="quiz-explanation/';
        $replacement = '$1<div id="quizFeedback' . $i . '" class="quiz-feedback mt-4 mb-4" style="display: none;"></div>$1<div id="quizExplanation' . $i . '" class="quiz-explanation';
        $content = preg_replace($pattern, $replacement, $content);
    }
    
    if ($content !== $originalContent) {
        file_put_contents($filePath, $content);
        $updatedFiles[] = $file;
    } else {
        $skippedFiles[] = "$file (no changes needed)";
    }
}

// Output results
header('Content-Type: text/html; charset=utf-8');
?>
<!DOCTYPE html>
<html>
<head>
    <title>MCQ Feedback Update Results</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 20px; }
        .success { color: green; }
        .info { color: blue; }
        ul { list-style-type: none; padding-left: 0; }
        li { padding: 5px 0; }
    </style>
</head>
<body>
    <h1>MCQ Feedback Update Results</h1>
    
    <h2 class="success">Updated Files (<?php echo count($updatedFiles); ?>)</h2>
    <ul>
        <?php foreach ($updatedFiles as $file): ?>
            <li>✓ <?php echo htmlspecialchars($file); ?></li>
        <?php endforeach; ?>
    </ul>
    
    <h2 class="info">Skipped Files (<?php echo count($skippedFiles); ?>)</h2>
    <ul>
        <?php foreach ($skippedFiles as $file): ?>
            <li>○ <?php echo htmlspecialchars($file); ?></li>
        <?php endforeach; ?>
    </ul>
    
    <p><strong>Note:</strong> Some files may need manual review if they have custom MCQ implementations.</p>
</body>
</html>

