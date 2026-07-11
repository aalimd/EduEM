<?php
/** @note PHP 8.4+ runtime target (EduBasic modernization) */
/**
 * Assessment Result
 * Displays the score and feedback after a student submits an assessment
 */

require_once '../includes/auth.php';
require_once '../bootstrap.php';

// Auth Check
$user = getCurrentUser();
if (!$user) {
    header('Location: ../auth/login.php');
    exit;
}

$attemptId = isset($_GET['attempt_id']) ? (int) $_GET['attempt_id'] : 0;
if (!$attemptId) {
    header('Location: courses.php');
    exit;
}

$db = getDB();

// Fetch Attempt Details
try {
    // Determine column name
    $attemptUserColumn = 'student_id';
    try {
        $colStmt = $db->query("SHOW COLUMNS FROM student_assessment_attempts LIKE 'user_id'");
        if ($colStmt && $colStmt->fetch()) {
            $attemptUserColumn = 'user_id';
        }
    } catch (Exception $e) {
        error_log('assessment_result column probe: ' . $e->getMessage());
    }

    $stmt = $db->prepare("
        SELECT 
            att.*, 
            a.title as assessment_title, 
            a.passing_score,
            c.title as course_title,
            c.id as course_id,
            c.directory_name
        FROM student_assessment_attempts att
        JOIN assessments a ON att.assessment_id = a.id
        JOIN courses c ON a.course_id = c.id
        WHERE att.id = ? AND att.$attemptUserColumn = ?
    ");
    $stmt->execute([$attemptId, $user['id']]);
    $attempt = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$attempt) {
        die('Result not found or access denied');
    }

    $isPassed = $attempt['score'] >= $attempt['passing_score'];
    $scoreClass = $isPassed ? 'text-green-600' : 'text-red-600';
    $statusIcon = $isPassed ? 'fa-check-circle' : 'fa-times-circle';
    $statusText = $isPassed ? 'Passed' : 'Failed';
    $statusColor = $isPassed ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800';

} catch (Exception $e) {
    die('Error loading results');
}

$pageTitle = 'Result: ' . htmlspecialchars($attempt['assessment_title'], ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
require_once '../includes/header.php';
?>

<div class="max-w-3xl mx-auto px-4 py-12">
    <div class="bg-white shadow-xl rounded-2xl overflow-hidden text-center">
        <!-- Result Header -->
        <div class="p-8 <?php echo $isPassed ? 'bg-green-50' : 'bg-red-50'; ?>">
            <div
                class="mx-auto w-24 h-24 rounded-full flex items-center justify-center mb-4 <?php echo $isPassed ? 'bg-green-100 text-green-600' : 'bg-red-100 text-red-600'; ?>">
                <i class="fas <?php echo $statusIcon; ?> text-5xl"></i>
            </div>
            <h1 class="text-3xl font-bold text-gray-900 mb-2">
                <?php echo $isPassed ? 'Congratulations!' : 'Better Luck Next Time'; ?>
            </h1>
            <p class="text-gray-600">
                You have <?php echo strtolower($statusText); ?> the
                <strong><?php echo htmlspecialchars($attempt['assessment_title'], ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8'); ?></strong>
            </p>
        </div>

        <!-- Score Details -->
        <div class="p-8 border-b border-gray-100">
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                <div class="p-4 bg-gray-50 rounded-xl">
                    <div class="text-sm text-gray-500 uppercase font-semibold">Your Score</div>
                    <div class="text-3xl font-bold <?php echo $scoreClass; ?>"><?php echo round($attempt['score']); ?>%
                    </div>
                </div>
                <div class="p-4 bg-gray-50 rounded-xl">
                    <div class="text-sm text-gray-500 uppercase font-semibold">Passing Score</div>
                    <div class="text-3xl font-bold text-gray-700"><?php echo $attempt['passing_score']; ?>%</div>
                </div>
                <div class="p-4 bg-gray-50 rounded-xl">
                    <div class="text-sm text-gray-500 uppercase font-semibold">Time Taken</div>
                    <div class="text-3xl font-bold text-gray-700">
                        <?php
                        $start = new DateTime($attempt['start_time']);
                        $end = new DateTime($attempt['end_time']);
                        $interval = $start->diff($end);
                        echo $interval->format('%im %ss');
                        ?>
                    </div>
                </div>
            </div>
        </div>

        <!-- Action Buttons -->
        <div class="p-8 bg-gray-50 flex justify-center space-x-4">
            <a href="courses.php"
                class="px-6 py-3 border border-gray-300 text-gray-700 font-medium rounded-lg hover:bg-gray-100 transition">
                <i class="fas fa-list mr-2"></i> My Courses
            </a>
            <?php if (!$isPassed): ?>
                <a href="take_assessment.php?id=<?php echo $attempt['assessment_id']; ?>"
                    class="px-6 py-3 bg-blue-600 text-white font-medium rounded-lg hover:bg-blue-700 transition shadow-md">
                    <i class="fas fa-redo mr-2"></i> Retake Quiz
                </a>
            <?php else:
                $courseUrl = resolveStudentCourseUrl((int) $attempt['course_id'], $attempt['directory_name'] ?? '');
                ?>
                <a href="<?php echo htmlspecialchars($courseUrl, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8'); ?>"
                    class="px-6 py-3 bg-blue-600 text-white font-medium rounded-lg hover:bg-blue-700 transition shadow-md">
                    <i class="fas fa-arrow-right mr-2"></i> Continue Course
                </a>
            <?php endif; ?>
        </div>
    </div>
</div>

<?php require_once '../includes/footer.php'; ?>