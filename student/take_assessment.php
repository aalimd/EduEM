<?php
/** @note PHP 8.4+ runtime target (EduBasic modernization) */
/**
 * Take Assessment
 * Interface for students to take quizzes/exams
 */

require_once '../bootstrap.php';

if (!function_exists('assessmentDefaultRedirect')) {
    function assessmentDefaultRedirect($role)
    {
        switch ((string) $role) {
            case 'admin':
                return '../admin/dashboard.php';
            case 'instructor':
                return '../instructor/dashboard.php';
            default:
                return 'courses.php';
        }
    }
}

if (!function_exists('assessmentRedirectWithError')) {
    function assessmentRedirectWithError($message, $target)
    {
        if ($message !== '') {
            $_SESSION['error_message'] = $message;
        }
        header('Location: ' . $target);
        exit;
    }
}

// Auth Check
$user = getCurrentUser();
if (!$user) {
    header('Location: ../auth/login.php');
    exit;
}

$assessmentId = isset($_GET['id']) ? (int) $_GET['id'] : 0;
$isPreview = isset($_GET['preview']) && $_GET['preview'] == 1 && ($user['role'] === 'instructor' || $user['role'] === 'admin');
$role = (string) ($user['role'] ?? '');

if (!$assessmentId) {
    $target = $role === 'student' ? 'courses.php?error=invalid_course' : assessmentDefaultRedirect($role);
    assessmentRedirectWithError('Assessment not found.', $target);
}

if ($role !== 'student' && !$isPreview) {
    assessmentRedirectWithError('Access denied.', assessmentDefaultRedirect($role));
}

$db = getDB();

// Fetch Assessment Details
try {
    $stmt = $db->prepare("SELECT a.*, c.title as course_title, c.id as course_id FROM assessments a JOIN courses c ON a.course_id = c.id WHERE a.id = ? AND c.is_active = 1");
    $stmt->execute([$assessmentId]);
    $assessment = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$assessment) {
        $target = $role === 'student' ? 'courses.php?error=invalid_course' : assessmentDefaultRedirect($role);
        assessmentRedirectWithError('Assessment not found.', $target);
    }

    // Check Enrollment (unless preview)
    if (!$isPreview) {
        $hasSubscriptionAccess = function_exists('hasAccessToCourse')
            ? hasAccessToCourse((int) $user['id'], (int) $assessment['course_id'])
            : false;
        if (!$hasSubscriptionAccess) {
            assessmentRedirectWithError(
                'Active subscription required to access this assessment.',
                'subscription.php?error=subscription_required&course=' . urlencode((string) ($assessment['course_title'] ?? ''))
            );
        }

        $enrolStmt = $db->prepare("SELECT id FROM enrollments WHERE student_id = ? AND course_id = ?");
        $enrolStmt->execute([$user['id'], $assessment['course_id']]);
        if (!$enrolStmt->fetch()) {
            assessmentRedirectWithError('You must be enrolled in this course first.', 'courses.php?error=enrollment_required');
        }

        // Check if already taken (if logic requires single attempt, but for now we'll allow retakes or just track attempts)
        // Optionally logic to resume existing attempt could go here
    }

    // Fetch Questions
    $qStmt = $db->prepare("SELECT * FROM assessment_questions WHERE assessment_id = ? ORDER BY `order` ASC, created_at ASC");
    $qStmt->execute([$assessmentId]);
    $questions = $qStmt->fetchAll(PDO::FETCH_ASSOC);

    foreach ($questions as &$q) {
        $optStmt = $db->prepare("SELECT id, option_text FROM assessment_options WHERE assessment_question_id = ? ORDER BY id ASC");
        $optStmt->execute([$q['id']]);
        $q['options'] = $optStmt->fetchAll(PDO::FETCH_ASSOC);
    }
    unset($q);

} catch (Exception $e) {
    error_log('Error loading assessment: ' . $e->getMessage());
    $target = $role === 'student' ? 'courses.php?error=system_error' : assessmentDefaultRedirect($role);
    assessmentRedirectWithError('Error loading assessment. Please try again.', $target);
}

// Handle Submission
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['submit_assessment'])) {
    if ($isPreview) {
        assessmentRedirectWithError(
            'Preview mode does not allow submissions.',
            'take_assessment.php?id=' . $assessmentId . '&preview=1'
        );
    }

    // Validate CSRF token
    if (!isset($_POST['csrf_token']) || !validateCSRFToken($_POST['csrf_token'])) {
        assessmentRedirectWithError(
            'Security validation failed. Please refresh the page and try again.',
            'take_assessment.php?id=' . $assessmentId
        );
    }

    try {
        $db->beginTransaction();

        // Determine column name (schema may use student_id or user_id)
        $attemptUserColumn = 'student_id';
        try {
            $colStmt = $db->query("SHOW COLUMNS FROM student_assessment_attempts LIKE 'user_id'");
            if ($colStmt && $colStmt->fetch()) {
                $attemptUserColumn = 'user_id';
            }
        } catch (Exception $e) {
            // Column probe only — default student_id remains valid
            error_log('take_assessment column probe: ' . $e->getMessage());
        }

        // Create Attempt Record
        $stmt = $db->prepare("INSERT INTO student_assessment_attempts ($attemptUserColumn, assessment_id, start_time, end_time, status) VALUES (?, ?, NOW(), NOW(), 'completed')");
        $stmt->execute([$user['id'], $assessmentId]);
        $attemptId = $db->lastInsertId();

        $totalScore = 0;
        $maxScore = 0;

        // Process Answers
        foreach ($questions as $q) {
            $questionPoints = (float) ($q['points'] ?? 0);
            $maxScore += $questionPoints;
            $qId = (int) $q['id'];
            $userAnswer = $_POST['q_' . $qId] ?? null;
            $validOptionIds = array_map('intval', array_column($q['options'] ?? [], 'id'));
            $validOptionLookup = array_fill_keys($validOptionIds, true);

            if ($q['question_type'] === 'single_choice') {
                $selectedOptionId = (int) $userAnswer;
                if ($selectedOptionId > 0 && isset($validOptionLookup[$selectedOptionId])) {
                    // Validate option belongs to this question before scoring.
                    $check = $db->prepare("SELECT is_correct FROM assessment_options WHERE id = ? AND assessment_question_id = ?");
                    $check->execute([$selectedOptionId, $qId]);
                    $isCorrect = (int) $check->fetchColumn() === 1;

                    // Save Answer
                    $ansStmt = $db->prepare("INSERT INTO student_assessment_answers (attempt_id, question_id, option_id) VALUES (?, ?, ?)");
                    $ansStmt->execute([$attemptId, $qId, $selectedOptionId]);

                    if ($isCorrect) {
                        $totalScore += $questionPoints;
                    }
                }
            } elseif ($q['question_type'] === 'multi_choice') {
                if (is_array($userAnswer)) {
                    $selectedOptionIds = array_values(array_unique(array_map('intval', $userAnswer)));
                    $filteredSelection = [];
                    foreach ($selectedOptionIds as $optId) {
                        if ($optId > 0 && isset($validOptionLookup[$optId])) {
                            $filteredSelection[] = $optId;
                        }
                    }

                    // Fetch all correct option IDs for this question.
                    $correctOptsStmt = $db->prepare("SELECT id FROM assessment_options WHERE assessment_question_id = ? AND is_correct = 1");
                    $correctOptsStmt->execute([$qId]);
                    $correctOpts = array_map('intval', $correctOptsStmt->fetchAll(PDO::FETCH_COLUMN));

                    // Exact match scoring only for valid options tied to this question.
                    sort($filteredSelection, SORT_NUMERIC);
                    sort($correctOpts, SORT_NUMERIC);

                    if (!empty($correctOpts) && $filteredSelection == $correctOpts) {
                        $totalScore += $questionPoints;
                    }

                    // Save each validated selected option.
                    if (!empty($filteredSelection)) {
                        $ansStmt = $db->prepare("INSERT INTO student_assessment_answers (attempt_id, question_id, option_id) VALUES (?, ?, ?)");
                        foreach ($filteredSelection as $optId) {
                            $ansStmt->execute([$attemptId, $qId, $optId]);
                        }
                    }
                }
            } elseif ($q['question_type'] === 'text') {
                // Save text answer - manual grading needed usually, but for now just save
                $ansStmt = $db->prepare("INSERT INTO student_assessment_answers (attempt_id, question_id, text_answer) VALUES (?, ?, ?)");
                $ansStmt->execute([$attemptId, $qId, $userAnswer]);
            }
        }

        // Calculate Final Score percentage
        $finalPercent = ($maxScore > 0) ? ($totalScore / $maxScore) * 100 : 0;

        // Update Attempt
        $update = $db->prepare("UPDATE student_assessment_attempts SET score = ? WHERE id = ?");
        $update->execute([$finalPercent, $attemptId]);

        $db->commit();

        // Redirect to result
        header("Location: assessment_result.php?attempt_id=$attemptId");
        exit;

    } catch (Exception $e) {
        $db->rollBack();
        $error = function_exists('publicErrorMessage') ? publicErrorMessage($e, 'Submission failed. Please try again.') : 'Submission failed. Please try again.';
    }
}

$flashError = '';
if (!empty($_SESSION['error_message'])) {
    $flashError = (string) $_SESSION['error_message'];
    unset($_SESSION['error_message']);
}

$pageTitle = htmlspecialchars($assessment['title'], ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
require_once '../includes/header.php';
?>

<div class="max-w-4xl mx-auto px-4 py-8">
    <?php if ($flashError): ?>
        <div class="bg-red-50 border-l-4 border-red-400 p-4 mb-6">
            <p class="text-sm text-red-700"><?php echo htmlspecialchars($flashError, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8'); ?></p>
        </div>
    <?php endif; ?>

    <?php if ($isPreview): ?>
        <div class="bg-yellow-50 border-l-4 border-yellow-400 p-4 mb-6">
            <div class="flex">
                <div class="flex-shrink-0">
                    <i class="fas fa-eye text-yellow-700"></i>
                </div>
                <div class="ml-3">
                    <p class="text-sm text-yellow-700">
                        Instructor Preview Mode. Submissions will not be saved.
                    </p>
                </div>
            </div>
        </div>
    <?php endif; ?>

    <div class="bg-white shadow rounded-lg overflow-hidden">
        <div class="px-6 py-5 border-b border-gray-200 bg-gray-50">
            <h1 class="text-2xl font-bold text-gray-900"><?php echo htmlspecialchars($assessment['title'], ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8'); ?></h1>
            <p class="mt-1 text-sm text-gray-500"><?php echo htmlspecialchars($assessment['description'], ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8'); ?></p>
            <div class="mt-2 flex items-center text-sm text-gray-500">
                <span class="mr-4"><i class="fas fa-book mr-1"></i>
                    <?php echo htmlspecialchars($assessment['course_title'], ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8'); ?></span>
                <span><i class="fas fa-chart-bar mr-1"></i> Pass: <?php echo $assessment['passing_score']; ?>%</span>
                <span class="ml-4"><i class="fas fa-list mr-1"></i> Questions: <?php echo count($questions); ?></span>
            </div>
        </div>

        <form method="POST" class="p-6 space-y-8">
            <input type="hidden" name="csrf_token" value="<?php echo htmlspecialchars(generateCSRFToken(), ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8'); ?>">
            <?php foreach ($questions as $index => $q): ?>
                <div class="border-b border-gray-100 pb-8 last:border-0">
                    <div class="flex items-start">
                        <span
                            class="flex-shrink-0 bg-blue-100 text-blue-800 font-bold h-8 w-8 rounded-full flex items-center justify-center mr-4">
                            <?php echo $index + 1; ?>
                        </span>
                        <div class="flex-1">
                            <h3 class="text-lg font-medium text-gray-900 mb-4">
                                <?php echo nl2br(htmlspecialchars($q['question_text'], ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8')); ?>
                            </h3>

                            <?php if ($q['question_type'] === 'single_choice'): ?>
                                <div class="space-y-3">
                                    <?php foreach ($q['options'] as $opt): ?>
                                        <label
                                            class="flex items-center p-3 border rounded-lg cursor-pointer hover:bg-gray-50 transition">
                                            <input type="radio" name="q_<?php echo $q['id']; ?>" value="<?php echo $opt['id']; ?>"
                                                class="h-4 w-4 text-blue-600 focus:ring-blue-500 border-gray-300">
                                            <span
                                                class="ml-3 text-gray-700"><?php echo htmlspecialchars($opt['option_text'], ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8'); ?></span>
                                        </label>
                                    <?php endforeach; ?>
                                </div>

                            <?php elseif ($q['question_type'] === 'multi_choice'): ?>
                                <div class="space-y-3">
                                    <?php foreach ($q['options'] as $opt): ?>
                                        <label
                                            class="flex items-center p-3 border rounded-lg cursor-pointer hover:bg-gray-50 transition">
                                            <input type="checkbox" name="q_<?php echo $q['id']; ?>[]"
                                                value="<?php echo $opt['id']; ?>"
                                                class="h-4 w-4 text-blue-600 focus:ring-blue-500 border-gray-300 rounded">
                                            <span
                                                class="ml-3 text-gray-700"><?php echo htmlspecialchars($opt['option_text'], ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8'); ?></span>
                                        </label>
                                    <?php endforeach; ?>
                                </div>

                            <?php elseif ($q['question_type'] === 'text'): ?>
                                <textarea name="q_<?php echo $q['id']; ?>" rows="3"
                                    class="shadow-sm focus:ring-blue-500 focus:border-blue-500 block w-full sm:text-sm border-gray-300 rounded-md"
                                    placeholder="Type your answer here..."></textarea>
                            <?php endif; ?>
                        </div>
                        <div class="ml-4 text-sm text-gray-400 font-medium">
                            <?php echo $q['points']; ?> pts
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>

            <?php if (!$isPreview): ?>
                <div class="pt-4 flex justify-end">
                    <button type="submit" name="submit_assessment"
                        class="bg-green-600 text-white px-8 py-3 rounded-lg font-bold hover:bg-green-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-green-500 transition shadow-lg">
                        Submit Assessment <i class="fas fa-paper-plane ml-2"></i>
                    </button>
                </div>
            <?php else: ?>
                <div class="pt-4 flex justify-end">
                    <button type="button" disabled
                        class="bg-gray-300 text-gray-500 px-8 py-3 rounded-lg font-bold cursor-not-allowed">
                        Submit (Disabled in Preview)
                    </button>
                </div>
            <?php endif; ?>
        </form>
    </div>
</div>

<?php require_once '../includes/footer.php'; ?>