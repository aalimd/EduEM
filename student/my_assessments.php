<?php
/**
 * My Assessments - Modern Premium Redesign
 * Track assessments with premium UI and card-based layout
 */

require_once __DIR__ . '/../bootstrap.php';

$pageTitle = 'My Assessments';
requireFullActivation();

$user = getCurrentUser();
$db = getDB();

// Get assessment stats
$totalAssessments = 0;
$passedCount = 0;
$pendingCount = 0;

// Safe schema detector for hosting/local compatibility.
$tableHasColumn = static function ($db, $table, $column) {
    if (!preg_match('/^[a-zA-Z0-9_]+$/', (string) $table) || !preg_match('/^[a-zA-Z0-9_]+$/', (string) $column)) {
        return false;
    }
    $stmt = $db->prepare("SHOW COLUMNS FROM `{$table}` LIKE ?");
    $stmt->execute([$column]);
    return (bool) $stmt->fetch(PDO::FETCH_ASSOC);
};

// Fetch assessments for enrolled courses
try {
    $attemptUserColumn = $tableHasColumn($db, 'student_assessment_attempts', 'user_id') ? 'user_id' : 'student_id';
    $enrollmentUserColumn = $tableHasColumn($db, 'enrollments', 'student_id') ? 'student_id' : 'user_id';
    $courseDirectorySelect = $tableHasColumn($db, 'courses', 'directory_name')
        ? 'c.directory_name as course_directory'
        : 'NULL as course_directory';

    $query = "
        SELECT 
            a.*, 
            c.title as course_title,
            {$courseDirectorySelect},
            (
                SELECT MAX(score) 
                FROM student_assessment_attempts saa 
                WHERE saa.assessment_id = a.id AND saa.{$attemptUserColumn} = ?
            ) as best_score,
            (
                SELECT COUNT(*) 
                FROM student_assessment_attempts saa 
                WHERE saa.assessment_id = a.id AND saa.{$attemptUserColumn} = ?
            ) as attempt_count,
            (
                SELECT id 
                FROM student_assessment_attempts saa 
                WHERE saa.assessment_id = a.id AND saa.{$attemptUserColumn} = ? 
                ORDER BY score DESC LIMIT 1
            ) as attempt_id
        FROM assessments a
        JOIN courses c ON a.course_id = c.id
        WHERE c.is_active = 1
        AND EXISTS (
            SELECT 1
            FROM enrollments e
            WHERE e.course_id = c.id AND e.{$enrollmentUserColumn} = ?
        )
        ORDER BY c.title ASC, a.created_at DESC
    ";

    $stmt = $db->prepare($query);
    $stmt->execute([$user['id'], $user['id'], $user['id'], $user['id']]);
    $assessments = $stmt->fetchAll();

    // Calculate stats
    $totalAssessments = count($assessments);
    foreach ($assessments as $assessment) {
        if ($assessment['best_score'] !== null && $assessment['best_score'] >= $assessment['passing_score']) {
            $passedCount++;
        } elseif ($assessment['attempt_count'] == 0) {
            $pendingCount++;
        }
    }

} catch (Exception $e) {
    error_log("Error fetching student assessments: " . $e->getMessage());
    $assessments = [];
    $error_message = "Unable to load assessments. Please try again later.";
    // Temporary debug info - REMOVE after fixing
    $debug_error = $e->getMessage();
}

require_once __DIR__ . '/../includes/header.php';
?>

<style>
    /* Assessments Page Styles */
    .assessments-container {
        max-width: 1400px;
        margin: 0 auto;
        padding: 1.5rem;
    }

    /* Page Header */
    .page-header {
        background: linear-gradient(135deg, #F59E0B 0%, #D97706 50%, #B45309 100%);
        border-radius: 1.5rem;
        padding: 2rem;
        color: white;
        margin-bottom: 2rem;
        position: relative;
        overflow: hidden;
        box-shadow: 0 20px 40px rgba(245, 158, 11, 0.3);
    }

    .page-header::before {
        content: '';
        position: absolute;
        top: -50%;
        right: -20%;
        width: 400px;
        height: 400px;
        background: radial-gradient(circle, rgba(255, 255, 255, 0.15) 0%, transparent 70%);
        animation: float 8s infinite ease-in-out;
    }

    @keyframes float {

        0%,
        100% {
            transform: translateY(0);
        }

        50% {
            transform: translateY(-20px);
        }
    }

    /* Stats Cards */
    .stat-card {
        background: white;
        border-radius: 1rem;
        padding: 1.25rem;
        box-shadow: 0 4px 15px rgba(0, 0, 0, 0.08);
        text-align: center;
        transition: all 0.3s ease;
    }

    .stat-card:hover {
        transform: translateY(-3px);
        box-shadow: 0 8px 25px rgba(0, 0, 0, 0.12);
    }

    .stat-icon {
        width: 48px;
        height: 48px;
        border-radius: 12px;
        display: flex;
        align-items: center;
        justify-content: center;
        margin: 0 auto 0.75rem;
        font-size: 1.25rem;
    }

    .stat-icon.orange {
        background: linear-gradient(135deg, #F59E0B, #D97706);
        color: white;
    }

    .stat-icon.green {
        background: linear-gradient(135deg, #10B981, #059669);
        color: white;
    }

    .stat-icon.blue {
        background: linear-gradient(135deg, #3B82F6, #1D4ED8);
        color: white;
    }

    .stat-value {
        font-size: 1.75rem;
        font-weight: 700;
        color: #1F2937;
    }

    .stat-label {
        font-size: 0.75rem;
        color: #6B7280;
        text-transform: uppercase;
    }

    /* Assessment Cards */
    .assessment-card {
        background: white;
        border-radius: 1rem;
        box-shadow: 0 4px 15px rgba(0, 0, 0, 0.08);
        overflow: hidden;
        transition: all 0.3s ease;
        border: 2px solid transparent;
    }

    .assessment-card:hover {
        border-color: #F59E0B;
        box-shadow: 0 8px 30px rgba(245, 158, 11, 0.15);
        transform: translateY(-3px);
    }

    .assessment-card-header {
        padding: 1.25rem;
        border-bottom: 1px solid #E5E7EB;
    }

    .assessment-card-body {
        padding: 1.25rem;
    }

    .assessment-type-badge {
        display: inline-flex;
        align-items: center;
        padding: 0.375rem 0.75rem;
        border-radius: 9999px;
        font-size: 0.75rem;
        font-weight: 600;
    }

    .badge-quiz {
        background: #DBEAFE;
        color: #1E40AF;
    }

    .badge-exam {
        background: #FEE2E2;
        color: #991B1B;
    }

    .status-badge {
        display: inline-flex;
        align-items: center;
        padding: 0.375rem 0.75rem;
        border-radius: 9999px;
        font-size: 0.75rem;
        font-weight: 600;
    }

    .status-passed {
        background: #D1FAE5;
        color: #065F46;
    }

    .status-failed {
        background: #FEE2E2;
        color: #991B1B;
    }

    .status-pending {
        background: #E5E7EB;
        color: #374151;
    }

    .score-display {
        font-size: 2rem;
        font-weight: 700;
    }

    .score-passed {
        color: #10B981;
    }

    .score-failed {
        color: #EF4444;
    }

    .btn-primary {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        padding: 0.625rem 1.25rem;
        background: linear-gradient(135deg, #F59E0B, #D97706);
        color: white;
        border: none;
        border-radius: 0.75rem;
        font-size: 0.875rem;
        font-weight: 600;
        text-decoration: none;
        transition: all 0.3s ease;
        box-shadow: 0 4px 15px rgba(245, 158, 11, 0.3);
    }

    .btn-primary:hover {
        transform: translateY(-2px);
        box-shadow: 0 6px 20px rgba(245, 158, 11, 0.4);
        color: white;
    }

    .btn-secondary {
        display: inline-flex;
        align-items: center;
        padding: 0.5rem 1rem;
        background: #F3F4F6;
        color: #374151;
        border-radius: 0.5rem;
        font-size: 0.75rem;
        font-weight: 600;
        text-decoration: none;
        transition: all 0.2s ease;
    }

    .btn-secondary:hover {
        background: #E5E7EB;
        color: #1F2937;
    }

    /* Empty State */
    .empty-state {
        text-align: center;
        padding: 4rem 2rem;
        background: white;
        border-radius: 1.5rem;
        box-shadow: 0 4px 20px rgba(0, 0, 0, 0.08);
    }

    .empty-state i {
        font-size: 4rem;
        color: #D1D5DB;
        margin-bottom: 1.5rem;
    }

    @media (max-width: 768px) {
        .page-header {
            padding: 1.5rem;
        }

        .page-header h1 {
            font-size: 1.5rem;
        }

        .stat-card {
            padding: 1rem;
        }

        .stat-value {
            font-size: 1.5rem;
        }

        .assessment-card-header,
        .assessment-card-body {
            padding: 1rem;
        }

        .score-display {
            font-size: 1.5rem;
        }
    }

    /* ========== DARK MODE FIXES ========== */
    [data-theme="dark"] .stat-card {
        background: #1e293b;
        border: 1px solid #334155;
    }

    [data-theme="dark"] .stat-value {
        color: #f1f5f9;
    }

    [data-theme="dark"] .stat-label {
        color: #94a3b8;
    }

    [data-theme="dark"] .assessment-card {
        background: #1e293b;
        border-color: #334155;
    }

    [data-theme="dark"] .assessment-card:hover {
        border-color: #F59E0B;
    }

    [data-theme="dark"] .assessment-card-header {
        border-bottom-color: #334155;
    }

    [data-theme="dark"] .assessment-card-header h3 {
        color: #f1f5f9;
    }

    [data-theme="dark"] .assessment-card-body {
        background: #1e293b;
    }

    [data-theme="dark"] .badge-quiz {
        background: rgba(59, 130, 246, 0.2);
        color: #60a5fa;
    }

    [data-theme="dark"] .badge-exam {
        background: rgba(239, 68, 68, 0.2);
        color: #f87171;
    }

    [data-theme="dark"] .status-passed {
        background: rgba(16, 185, 129, 0.2);
        color: #34d399;
    }

    [data-theme="dark"] .status-failed {
        background: rgba(239, 68, 68, 0.2);
        color: #f87171;
    }

    [data-theme="dark"] .status-pending {
        background: rgba(107, 114, 128, 0.2);
        color: #9ca3af;
    }

    [data-theme="dark"] .btn-secondary {
        background: #334155;
        color: #e2e8f0;
    }

    [data-theme="dark"] .btn-secondary:hover {
        background: #475569;
    }

    [data-theme="dark"] .empty-state {
        background: #1e293b;
        border: 1px solid #334155;
    }

    [data-theme="dark"] .empty-state h3 {
        color: #f1f5f9;
    }

    [data-theme="dark"] .empty-state p {
        color: #94a3b8;
    }

    [data-theme="dark"] .empty-state i {
        color: #475569;
    }

    [data-theme="dark"] .text-gray-400 {
        color: #64748b !important;
    }

    [data-theme="dark"] .text-gray-500 {
        color: #94a3b8 !important;
    }

    [data-theme="dark"] .text-gray-700,
    [data-theme="dark"] .text-gray-900 {
        color: #f1f5f9 !important;
    }
</style>

<div class="assessments-container">
    <!-- Page Header -->
    <div class="page-header">
        <div class="flex flex-col md:flex-row md:items-center md:justify-between">
            <div>
                <h1 class="text-2xl font-bold"><i class="fas fa-clipboard-list mr-3"></i>My Assessments</h1>
                <p class="text-lg opacity-90 mt-2">Track your quizzes and exams progress</p>
            </div>
            <div class="hidden md:block">
                <i class="fas fa-tasks text-6xl opacity-30"></i>
            </div>
        </div>
    </div>

    <?php if (isset($error_message)): ?>
        <div class="bg-red-100 border-l-4 border-red-500 text-red-700 p-4 rounded-lg mb-6">
            <i class="fas fa-exclamation-circle mr-2"></i><?php echo htmlspecialchars($error_message); ?>
        </div>
        <?php if (isset($debug_error)): ?>
            <div class="bg-yellow-100 border-l-4 border-yellow-500 text-yellow-800 p-4 rounded-lg mb-6"
                style="font-family:monospace;font-size:0.85rem;">
                <strong>DEBUG (remove after fix):</strong><br>
                <?php echo htmlspecialchars($debug_error); ?>
            </div>
        <?php endif; ?>
    <?php endif; ?>

    <!-- Stats Overview -->
    <div class="grid grid-cols-3 gap-4 mb-8">
        <div class="stat-card">
            <div class="stat-icon orange"><i class="fas fa-clipboard-list"></i></div>
            <div class="stat-value"><?php echo $totalAssessments; ?></div>
            <div class="stat-label">Total</div>
        </div>
        <div class="stat-card">
            <div class="stat-icon green"><i class="fas fa-check-circle"></i></div>
            <div class="stat-value"><?php echo $passedCount; ?></div>
            <div class="stat-label">Passed</div>
        </div>
        <div class="stat-card">
            <div class="stat-icon blue"><i class="fas fa-hourglass-half"></i></div>
            <div class="stat-value"><?php echo $pendingCount; ?></div>
            <div class="stat-label">Pending</div>
        </div>
    </div>

    <?php if (empty($assessments)): ?>
        <div class="empty-state">
            <i class="fas fa-clipboard-list"></i>
            <h3 class="text-xl font-semibold text-gray-700 mb-2">No Assessments Found</h3>
            <p class="text-gray-500 mb-6">Enroll in courses to see quizzes and exams here.</p>
            <a href="courses.php" class="btn-primary">
                <i class="fas fa-book-open mr-2"></i>Browse Courses
            </a>
        </div>
    <?php else: ?>
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
            <?php foreach ($assessments as $assessment):
                $isPassed = $assessment['best_score'] !== null && $assessment['best_score'] >= $assessment['passing_score'];
                $hasAttempted = $assessment['attempt_count'] > 0;
                ?>
                <div class="assessment-card">
                    <div class="assessment-card-header">
                        <div class="flex items-start justify-between">
                            <div class="flex-1">
                                <span
                                    class="assessment-type-badge <?php echo $assessment['type'] === 'exam' ? 'badge-exam' : 'badge-quiz'; ?>">
                                    <i
                                        class="fas <?php echo $assessment['type'] === 'exam' ? 'fa-file-signature' : 'fa-clipboard-check'; ?> mr-1"></i>
                                    <?php echo ucfirst($assessment['type']); ?>
                                </span>
                                <h3 class="text-lg font-semibold text-gray-900 mt-2">
                                    <?php echo htmlspecialchars($assessment['title']); ?>
                                </h3>
                                <p class="text-sm text-gray-500 mt-1">
                                    <i class="fas fa-book mr-1"></i><?php echo htmlspecialchars($assessment['course_title']); ?>
                                </p>
                            </div>
                        </div>
                    </div>

                    <div class="assessment-card-body">
                        <div class="flex items-center justify-between mb-4">
                            <div>
                                <div class="text-xs text-gray-500 mb-1">Best Score</div>
                                <?php if ($hasAttempted): ?>
                                    <div class="score-display <?php echo $isPassed ? 'score-passed' : 'score-failed'; ?>">
                                        <?php echo number_format($assessment['best_score'], 0); ?>%
                                    </div>
                                <?php else: ?>
                                    <div class="text-gray-400 text-2xl font-bold">-</div>
                                <?php endif; ?>
                            </div>
                            <div class="text-right">
                                <div class="text-xs text-gray-500 mb-1">Status</div>
                                <?php if (!$hasAttempted): ?>
                                    <span class="status-badge status-pending">Not Started</span>
                                <?php elseif ($isPassed): ?>
                                    <span class="status-badge status-passed"><i class="fas fa-check mr-1"></i>Passed</span>
                                <?php else: ?>
                                    <span class="status-badge status-failed"><i class="fas fa-times mr-1"></i>Failed</span>
                                <?php endif; ?>
                            </div>
                        </div>

                        <div class="flex items-center justify-between text-sm text-gray-500 mb-4">
                            <span><i class="fas fa-trophy mr-1"></i>Pass: <?php echo $assessment['passing_score']; ?>%</span>
                            <span><i class="fas fa-redo mr-1"></i><?php echo $assessment['attempt_count']; ?> attempts</span>
                        </div>

                        <div class="flex items-center gap-2">
                            <a href="take_assessment.php?id=<?php echo $assessment['id']; ?>"
                                class="btn-primary flex-1 justify-center">
                                <?php echo $hasAttempted ? 'Retake' : 'Start'; ?>
                                <i class="fas fa-arrow-right ml-2"></i>
                            </a>
                            <?php if ($hasAttempted): ?>
                                <a href="assessment_result.php?attempt_id=<?php echo $assessment['attempt_id']; ?>"
                                    class="btn-secondary">
                                    Review
                                </a>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
</div>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>