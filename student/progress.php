<?php
/** @note PHP 8.4+ runtime target (EduBasic modernization) */
/**
 * My Progress - Modern Redesign with Visual Analytics
 * Premium progress tracking with charts and achievements
 */

require_once __DIR__ . '/../bootstrap.php';

$pageTitle = 'My Progress';
$user = getCurrentUser();

requireFullActivation();

$db = getDB();

// Initialize variables
$progressData = [];
$totalCourses = 0;
$completedCourses = 0;
$inProgressCourses = 0;
$completionPercentage = 0;
$averageProgress = 0;
$weeklyActivity = [];
$error = '';

try {
    // Get progress data with enrollment info
    $stmt = $db->prepare("
        SELECT c.id as course_id, c.title, c.directory_name, c.category,
               le.completion_status as status, le.enrollment_date,
               le.progress_percentage,
               MAX(p.last_accessed) as last_accessed,
               MAX(p.completion_date) as completion_date
        FROM (
            SELECT e1.*
            FROM enrollments e1
            INNER JOIN (
                SELECT course_id, MAX(id) AS latest_enrollment_id
                FROM enrollments
                WHERE student_id = ?
                GROUP BY course_id
            ) latest ON latest.latest_enrollment_id = e1.id
        ) le
        JOIN courses c ON le.course_id = c.id
        LEFT JOIN progress p ON le.id = p.enrollment_id
        WHERE c.is_active = 1
        GROUP BY le.id, c.id, c.title, c.directory_name, c.category,
                 le.completion_status, le.enrollment_date, le.progress_percentage, le.last_accessed
        ORDER BY COALESCE(MAX(p.last_accessed), le.last_accessed, le.enrollment_date) DESC
    ");
    $stmt->execute([$user['id']]);
    $progressData = $stmt->fetchAll(PDO::FETCH_ASSOC);
    if (function_exists('hasAccessToCourse')) {
        $progressData = array_values(array_filter($progressData, function ($course) use ($user) {
            return hasAccessToCourse((int) $user['id'], (int) ($course['course_id'] ?? 0));
        }));
    }

    // Get overall statistics
    $stmt = $db->prepare("
        SELECT
            COUNT(DISTINCT e.id) as total_enrolled,
            COUNT(DISTINCT CASE WHEN e.completion_status = 'completed' THEN e.id END) as total_completed,
            COUNT(DISTINCT CASE WHEN e.completion_status = 'in_progress' THEN e.id END) as in_progress,
            AVG(e.progress_percentage) as avg_progress
        FROM (
            SELECT e1.*
            FROM enrollments e1
            INNER JOIN (
                SELECT course_id, MAX(id) AS latest_enrollment_id
                FROM enrollments
                WHERE student_id = ?
                GROUP BY course_id
            ) latest ON latest.latest_enrollment_id = e1.id
        ) e
        JOIN courses c ON e.course_id = c.id
        WHERE c.is_active = 1
    ");
    $stmt->execute([$user['id']]);
    $stats = $stmt->fetch(PDO::FETCH_ASSOC) ?: [];

    $totalCourses = (int) ($stats['total_enrolled'] ?? 0);
    $completedCourses = (int) ($stats['total_completed'] ?? 0);
    $inProgressCourses = (int) ($stats['in_progress'] ?? 0);
    $averageProgress = round((float) ($stats['avg_progress'] ?? 0), 1);
    $completionPercentage = $totalCourses > 0 ? round(($completedCourses / $totalCourses) * 100) : 0;
    if (function_exists('hasAccessToCourse')) {
        $totalCourses = count($progressData);
        $completedCourses = 0;
        $inProgressCourses = 0;
        $totalProgress = 0.0;
        foreach ($progressData as $course) {
            $status = (string) ($course['status'] ?? '');
            if ($status === 'completed') {
                $completedCourses++;
            } elseif ($status === 'in_progress') {
                $inProgressCourses++;
            }
            $totalProgress += (float) ($course['progress_percentage'] ?? 0);
        }
        $averageProgress = $totalCourses > 0 ? round($totalProgress / $totalCourses, 1) : 0;
        $completionPercentage = $totalCourses > 0 ? round(($completedCourses / $totalCourses) * 100) : 0;
    }

    // Get weekly activity for chart
    $stmt = $db->prepare("
        SELECT DATE(p.updated_at) as activity_date, COUNT(*) as activities
        FROM progress p
        JOIN (
            SELECT e1.id
            FROM enrollments e1
            INNER JOIN (
                SELECT course_id, MAX(id) AS latest_enrollment_id
                FROM enrollments
                WHERE student_id = ?
                GROUP BY course_id
            ) latest ON latest.latest_enrollment_id = e1.id
        ) e ON p.enrollment_id = e.id
        WHERE p.updated_at >= DATE_SUB(CURDATE(), INTERVAL 7 DAY)
        GROUP BY DATE(p.updated_at)
    ");
    $stmt->execute([$user['id']]);
    $weeklyActivity = $stmt->fetchAll(PDO::FETCH_ASSOC);

} catch (PDOException $e) {
    error_log("Database error in student progress: " . $e->getMessage());
    $error = "Error loading progress data. Please try again later.";
}

require_once __DIR__ . '/../includes/header.php';

// Prepare chart data
$chartLabels = [];
$chartData = [];
for ($i = 6; $i >= 0; $i--) {
    $date = date('Y-m-d', strtotime("-{$i} days"));
    $chartLabels[] = date('D', strtotime($date));
    $found = false;
    foreach ($weeklyActivity as $row) {
        if ($row['activity_date'] === $date) {
            $chartData[] = (int) $row['activities'];
            $found = true;
            break;
        }
    }
    if (!$found)
        $chartData[] = 0;
}
?>

<!-- Chart.js CDN -->
<!-- Chart.js Local -->
<script src="../assets/js/chart.umd.min.js"></script>

<style>
    /* Premium Progress Page Styles */
    .progress-container {
        max-width: 1400px;
        margin: 0 auto;
        padding: 1.5rem;
    }

    /* Page Header */
    .page-header {
        background: linear-gradient(135deg, #8B5CF6 0%, #7C3AED 50%, #6D28D9 100%);
        border-radius: 1.5rem;
        padding: 2rem;
        color: white;
        margin-bottom: 2rem;
        position: relative;
        overflow: hidden;
        box-shadow: 0 20px 40px rgba(139, 92, 246, 0.3);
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

    .page-header h1 {
        font-size: 2rem;
        font-weight: 700;
        position: relative;
        z-index: 1;
    }

    /* Stats Cards */
    .stat-card {
        background: white;
        border-radius: 1.25rem;
        padding: 1.5rem;
        box-shadow: 0 4px 20px rgba(0, 0, 0, 0.08);
        transition: all 0.3s ease;
        position: relative;
        overflow: hidden;
    }

    .stat-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 12px 40px rgba(0, 0, 0, 0.12);
    }

    .stat-icon {
        width: 56px;
        height: 56px;
        border-radius: 1rem;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1.25rem;
        margin-bottom: 1rem;
    }

    .stat-icon.purple {
        background: linear-gradient(135deg, #8B5CF6, #7C3AED);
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

    .stat-icon.orange {
        background: linear-gradient(135deg, #F59E0B, #D97706);
        color: white;
    }

    .stat-value {
        font-size: 2rem;
        font-weight: 700;
        color: #1F2937;
    }

    .stat-label {
        color: #6B7280;
        font-size: 0.875rem;
    }

    /* Progress Ring */
    .progress-ring-container {
        position: relative;
        width: 200px;
        height: 200px;
        margin: 0 auto;
    }

    .progress-ring {
        transform: rotate(-90deg);
    }

    .progress-ring-bg {
        fill: none;
        stroke: #E5E7EB;
        stroke-width: 12;
    }

    .progress-ring-fill {
        fill: none;
        stroke: url(#progressGradient);
        stroke-width: 12;
        stroke-linecap: round;
        transition: stroke-dashoffset 1s ease-out;
    }

    .progress-ring-text {
        position: absolute;
        top: 50%;
        left: 50%;
        transform: translate(-50%, -50%);
        text-align: center;
    }

    .progress-ring-value {
        font-size: 2.5rem;
        font-weight: 700;
        color: #1F2937;
    }

    .progress-ring-label {
        font-size: 0.875rem;
        color: #6B7280;
    }

    /* Chart Card */
    .chart-card {
        background: white;
        border-radius: 1.25rem;
        padding: 1.5rem;
        box-shadow: 0 4px 20px rgba(0, 0, 0, 0.08);
    }

    .chart-card h3 {
        font-size: 1.125rem;
        font-weight: 600;
        color: #1F2937;
        margin-bottom: 1rem;
        display: flex;
        align-items: center;
        gap: 0.5rem;
    }

    /* Chart Wrapper - CRITICAL for mobile responsiveness */
    .chart-wrapper {
        position: relative;
        width: 100%;
        height: 250px;
        min-height: 200px;
    }

    @media (max-width: 768px) {
        .chart-wrapper {
            height: 200px;
            min-height: 180px;
        }
    }

    /* Course Progress Card */
    .course-progress-card {
        background: white;
        border-radius: 1rem;
        padding: 1.25rem;
        transition: all 0.3s ease;
        border: 2px solid transparent;
    }

    .course-progress-card:hover {
        border-color: #8B5CF6;
        box-shadow: 0 8px 25px rgba(139, 92, 246, 0.15);
    }

    .course-progress-bar {
        height: 10px;
        background: #E5E7EB;
        border-radius: 9999px;
        overflow: hidden;
        margin: 0.75rem 0;
    }

    .course-progress-fill {
        height: 100%;
        border-radius: 9999px;
        transition: width 1s ease-out;
    }

    .fill-purple {
        background: linear-gradient(90deg, #8B5CF6, #7C3AED);
    }

    .fill-green {
        background: linear-gradient(90deg, #10B981, #059669);
    }

    .fill-blue {
        background: linear-gradient(90deg, #3B82F6, #1D4ED8);
    }

    /* Achievement Card */
    .achievement-card {
        background: white;
        border-radius: 1.25rem;
        padding: 2rem;
        text-align: center;
        box-shadow: 0 4px 20px rgba(0, 0, 0, 0.08);
        transition: all 0.3s ease;
        position: relative;
        overflow: hidden;
    }

    .achievement-card:hover {
        transform: translateY(-5px) scale(1.02);
    }

    .achievement-card.unlocked {
        background: linear-gradient(135deg, #FEF3C7, #FDE68A);
        border: 2px solid #F59E0B;
    }

    .achievement-card.locked {
        opacity: 0.6;
        filter: grayscale(50%);
    }

    .achievement-icon {
        width: 80px;
        height: 80px;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        margin: 0 auto 1rem;
        font-size: 2rem;
    }

    .achievement-icon.gold {
        background: linear-gradient(135deg, #F59E0B, #D97706);
        color: white;
    }

    .achievement-icon.silver {
        background: linear-gradient(135deg, #9CA3AF, #6B7280);
        color: white;
    }

    .achievement-icon.bronze {
        background: linear-gradient(135deg, #D97706, #B45309);
        color: white;
    }

    /* Status Badge */
    .status-badge {
        display: inline-flex;
        align-items: center;
        padding: 0.375rem 0.75rem;
        border-radius: 9999px;
        font-size: 0.75rem;
        font-weight: 600;
    }

    .status-completed {
        background: #D1FAE5;
        color: #065F46;
    }

    .status-in-progress {
        background: #FEF3C7;
        color: #92400E;
    }

    .status-not-started {
        background: #E5E7EB;
        color: #374151;
    }

    /* Empty State */
    .empty-state {
        text-align: center;
        padding: 4rem 2rem;
    }

    .empty-state i {
        font-size: 5rem;
        color: #D1D5DB;
        margin-bottom: 1.5rem;
    }

    @media (max-width: 768px) {
        .page-header h1 {
            font-size: 1.5rem;
        }

        .page-header {
            padding: 1.5rem;
            margin-bottom: 1.5rem;
        }

        /* Smaller progress ring on mobile */
        .progress-ring-container {
            width: 140px;
            height: 140px;
        }

        .progress-ring-value {
            font-size: 1.5rem;
        }

        .progress-ring-label {
            font-size: 0.75rem;
        }

        /* Stats cards - 2 columns */
        .stat-card {
            padding: 1rem;
        }

        .stat-icon {
            width: 44px;
            height: 44px;
            font-size: 1rem;
            margin-bottom: 0.75rem;
        }

        .stat-value {
            font-size: 1.5rem;
        }

        .stat-label {
            font-size: 0.75rem;
        }

        /* Chart card padding */
        .chart-card {
            padding: 1rem;
        }

        .chart-card h3 {
            font-size: 1rem;
            margin-bottom: 0.75rem;
        }

        /* Chart wrapper - taller on mobile */
        .chart-wrapper {
            height: 220px;
            min-height: 180px;
        }

        /* Course progress cards */
        .course-progress-card {
            padding: 1rem;
        }

        /* Achievement cards */
        .achievement-card {
            padding: 1.25rem;
        }

        .achievement-icon {
            width: 60px;
            height: 60px;
            font-size: 1.5rem;
        }
    }

    /* Extra small screens */
    @media (max-width: 480px) {
        .progress-container {
            padding: 1rem;
        }

        .progress-ring-container {
            width: 120px;
            height: 120px;
        }

        .progress-ring-value {
            font-size: 1.25rem;
        }

        .stat-value {
            font-size: 1.25rem;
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

    [data-theme="dark"] .chart-card {
        background: #1e293b;
        border: 1px solid #334155;
    }

    [data-theme="dark"] .chart-card h3 {
        color: #f1f5f9;
    }

    [data-theme="dark"] .progress-ring-bg {
        stroke: #334155;
    }

    [data-theme="dark"] .progress-ring-value {
        color: #f1f5f9;
    }

    [data-theme="dark"] .progress-ring-label {
        color: #94a3b8;
    }

    [data-theme="dark"] .course-progress-card {
        background: #1e293b;
        border-color: #334155;
    }

    [data-theme="dark"] .course-progress-card:hover {
        border-color: #8B5CF6;
    }

    [data-theme="dark"] .course-progress-card h4 {
        color: #f1f5f9;
    }

    [data-theme="dark"] .course-progress-card p {
        color: #94a3b8;
    }

    [data-theme="dark"] .course-progress-bar {
        background: #334155;
    }

    [data-theme="dark"] .status-in-progress {
        background: rgba(245, 158, 11, 0.2);
        color: #fbbf24;
    }

    [data-theme="dark"] .status-completed {
        background: rgba(16, 185, 129, 0.2);
        color: #34d399;
    }

    [data-theme="dark"] .achievement-card {
        background: #1e293b;
        border: 1px solid #334155;
    }

    [data-theme="dark"] .achievement-card h4 {
        color: #f1f5f9;
    }

    [data-theme="dark"] .achievement-card p {
        color: #94a3b8;
    }

    [data-theme="dark"] .achievement-card.unlocked {
        background: rgba(245, 158, 11, 0.15);
        border-color: #f59e0b;
    }

    [data-theme="dark"] .empty-state {
        background: #1e293b;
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

    [data-theme="dark"] .text-gray-500,
    [data-theme="dark"] .text-gray-600 {
        color: #94a3b8 !important;
    }

    [data-theme="dark"] .text-gray-700,
    [data-theme="dark"] .text-gray-800,
    [data-theme="dark"] .text-gray-900 {
        color: #f1f5f9 !important;
    }

    [data-theme="dark"] .bg-purple-50 {
        background: rgba(139, 92, 246, 0.15) !important;
    }
</style>

<div class="progress-container">
    <!-- Page Header -->
    <div class="page-header">
        <div class="flex flex-col md:flex-row md:items-center md:justify-between">
            <div>
                <h1><i class="fas fa-chart-line mr-3"></i>My Progress</h1>
                <p class="text-lg opacity-90 mt-2">Track your learning journey and achievements</p>
            </div>
            <div class="hidden md:block">
                <i class="fas fa-trophy text-6xl opacity-30"></i>
            </div>
        </div>
    </div>

    <?php if ($error): ?>
        <div class="bg-red-100 border-l-4 border-red-500 text-red-700 p-4 rounded-lg mb-6">
            <i class="fas fa-exclamation-circle mr-2"></i><?php echo htmlspecialchars($error, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8'); ?>
        </div>
    <?php endif; ?>

    <!-- Stats Overview -->
    <div class="grid grid-cols-2 md:grid-cols-4 gap-4 mb-8">
        <div class="stat-card">
            <div class="stat-icon purple"><i class="fas fa-book-open"></i></div>
            <div class="stat-value"><?php echo $totalCourses; ?></div>
            <div class="stat-label">Total Enrolled</div>
        </div>
        <div class="stat-card">
            <div class="stat-icon green"><i class="fas fa-check-circle"></i></div>
            <div class="stat-value"><?php echo $completedCourses; ?></div>
            <div class="stat-label">Completed</div>
        </div>
        <div class="stat-card">
            <div class="stat-icon blue"><i class="fas fa-spinner"></i></div>
            <div class="stat-value"><?php echo $inProgressCourses; ?></div>
            <div class="stat-label">In Progress</div>
        </div>
        <div class="stat-card">
            <div class="stat-icon orange"><i class="fas fa-percentage"></i></div>
            <div class="stat-value"><?php echo $averageProgress; ?>%</div>
            <div class="stat-label">Avg Progress</div>
        </div>
    </div>

    <!-- Progress Ring & Activity Chart -->
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6 mb-8">
        <!-- Progress Ring -->
        <div class="chart-card text-center">
            <h3><i class="fas fa-bullseye text-purple-500"></i> Overall Completion</h3>
            <div class="progress-ring-container my-6">
                <svg class="progress-ring" viewBox="0 0 200 200" width="100%" height="100%">
                    <defs>
                        <linearGradient id="progressGradient" x1="0%" y1="0%" x2="100%" y2="0%">
                            <stop offset="0%" style="stop-color:#8B5CF6" />
                            <stop offset="100%" style="stop-color:#7C3AED" />
                        </linearGradient>
                    </defs>
                    <circle class="progress-ring-bg" cx="100" cy="100" r="85" />
                    <circle class="progress-ring-fill" cx="100" cy="100" r="85" stroke-dasharray="534"
                        stroke-dashoffset="<?php echo 534 - (534 * $completionPercentage / 100); ?>" />
                </svg>
                <div class="progress-ring-text">
                    <div class="progress-ring-value"><?php echo $completionPercentage; ?>%</div>
                    <div class="progress-ring-label">Complete</div>
                </div>
            </div>
            <p class="text-gray-600"><?php echo $completedCourses; ?> of <?php echo $totalCourses; ?> courses completed
            </p>
        </div>

        <!-- Activity Chart -->
        <div class="chart-card lg:col-span-2">
            <h3><i class="fas fa-chart-bar text-blue-500"></i> Weekly Learning Activity</h3>
            <div class="chart-wrapper">
                <canvas id="activityChart"></canvas>
            </div>
        </div>
    </div>

    <!-- Course Progress Details -->
    <div class="chart-card mb-8">
        <div class="flex items-center justify-between mb-6">
            <h3 class="mb-0"><i class="fas fa-list-check text-green-500"></i> Course Progress Details</h3>
            <span class="text-gray-500 text-sm"><?php echo count($progressData); ?> courses</span>
        </div>

        <?php if (empty($progressData)): ?>
            <div class="empty-state">
                <i class="fas fa-rocket"></i>
                <h3 class="text-xl font-semibold text-gray-700 mb-2">Start Your Learning Journey!</h3>
                <p class="text-gray-500 mb-4">Enroll in courses to track your progress here.</p>
                <a href="courses.php"
                    class="inline-flex items-center px-6 py-3 bg-purple-600 text-white rounded-lg font-semibold hover:bg-purple-700 transition">
                    <i class="fas fa-compass mr-2"></i>Browse Courses
                </a>
            </div>
        <?php else: ?>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <?php foreach ($progressData as $course):
                    $progress = (int) ($course['progress_percentage'] ?? 0);
                    $isCompleted = $course['status'] === 'completed';
                    $fillClass = $isCompleted ? 'fill-green' : ($progress >= 50 ? 'fill-purple' : 'fill-blue');
                    $courseUrl = resolveStudentCourseUrl((int) $course['course_id'], $course['directory_name'] ?? '');
                    ?>
                    <div class="course-progress-card">
                        <div class="flex items-start justify-between">
                            <div class="flex-1">
                                <h4 class="font-semibold text-gray-900"><?php echo htmlspecialchars($course['title'], ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8'); ?></h4>
                                <p class="text-sm text-gray-500">
                                    <?php echo htmlspecialchars($course['category'] ?? 'General', ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8'); ?>
                                </p>
                            </div>
                            <span class="status-badge <?php echo $isCompleted ? 'status-completed' : 'status-in-progress'; ?>">
                                <?php echo $isCompleted ? 'Completed' : 'In Progress'; ?>
                            </span>
                        </div>

                        <div class="course-progress-bar">
                            <div class="course-progress-fill <?php echo $fillClass; ?>"
                                style="width: <?php echo $progress; ?>%"></div>
                        </div>

                        <div class="flex items-center justify-between text-sm">
                            <span class="text-gray-600">
                                <i class="fas fa-clock mr-1"></i>
                                <?php echo $course['last_accessed'] ? date('M j', strtotime($course['last_accessed'])) : 'Not started'; ?>
                            </span>
                            <span class="font-semibold text-purple-600"><?php echo $progress; ?>%</span>
                        </div>

                        <a href="<?php echo htmlspecialchars($courseUrl, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8'); ?>"
                            class="mt-3 block text-center py-2 bg-purple-50 text-purple-600 rounded-lg font-medium hover:bg-purple-100 transition">
                            <?php echo $isCompleted ? 'Review Course' : 'Continue Learning'; ?>
                        </a>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </div>

    <!-- Achievements Section -->
    <?php if ($totalCourses > 0): ?>
        <div class="mb-8">
            <h2 class="text-2xl font-bold text-gray-800 mb-6 flex items-center">
                <i class="fas fa-medal text-yellow-500 mr-3"></i>Achievements
            </h2>
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                <!-- First Course -->
                <div class="achievement-card <?php echo $completedCourses >= 1 ? 'unlocked' : 'locked'; ?>">
                    <div class="achievement-icon gold">
                        <i class="fas fa-star"></i>
                    </div>
                    <h4 class="text-lg font-bold text-gray-900 mb-2">First Steps</h4>
                    <p class="text-gray-600 text-sm">Complete your first course</p>
                    <?php if ($completedCourses >= 1): ?>
                        <span class="mt-3 inline-block px-3 py-1 bg-green-100 text-green-700 rounded-full text-xs font-bold">
                            <i class="fas fa-check mr-1"></i>Unlocked!
                        </span>
                    <?php else: ?>
                        <div class="mt-3 text-xs text-gray-500">0/1 completed</div>
                    <?php endif; ?>
                </div>

                <!-- Five Courses -->
                <div class="achievement-card <?php echo $completedCourses >= 5 ? 'unlocked' : 'locked'; ?>">
                    <div class="achievement-icon silver">
                        <i class="fas fa-graduation-cap"></i>
                    </div>
                    <h4 class="text-lg font-bold text-gray-900 mb-2">Dedicated Learner</h4>
                    <p class="text-gray-600 text-sm">Complete 5 courses</p>
                    <?php if ($completedCourses >= 5): ?>
                        <span class="mt-3 inline-block px-3 py-1 bg-green-100 text-green-700 rounded-full text-xs font-bold">
                            <i class="fas fa-check mr-1"></i>Unlocked!
                        </span>
                    <?php else: ?>
                        <div class="mt-3 text-xs text-gray-500"><?php echo $completedCourses; ?>/5 completed</div>
                    <?php endif; ?>
                </div>

                <!-- All Courses -->
                <div class="achievement-card <?php echo $completionPercentage >= 100 ? 'unlocked' : 'locked'; ?>">
                    <div class="achievement-icon bronze">
                        <i class="fas fa-trophy"></i>
                    </div>
                    <h4 class="text-lg font-bold text-gray-900 mb-2">Course Master</h4>
                    <p class="text-gray-600 text-sm">Complete all enrolled courses</p>
                    <?php if ($completionPercentage >= 100): ?>
                        <span class="mt-3 inline-block px-3 py-1 bg-green-100 text-green-700 rounded-full text-xs font-bold">
                            <i class="fas fa-check mr-1"></i>Unlocked!
                        </span>
                    <?php else: ?>
                        <div class="mt-3 text-xs text-gray-500"><?php echo $completionPercentage; ?>% complete</div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    <?php endif; ?>
</div>

<script>
    document.addEventListener('DOMContentLoaded', function () {
        function getChartThemeColors() {
            const isDark = document.documentElement.getAttribute('data-theme') === 'dark';
            return {
                grid: isDark ? 'rgba(148, 163, 184, 0.22)' : 'rgba(0, 0, 0, 0.05)',
                ticks: isDark ? '#cbd5e1' : '#64748b'
            };
        }

        // Activity Chart
        const ctx = document.getElementById('activityChart').getContext('2d');
        const activityChart = new Chart(ctx, {
            type: 'bar',
            data: {
                labels: <?php echo json_encode($chartLabels); ?>,
                datasets: [{
                    label: 'Activities',
                    data: <?php echo json_encode($chartData); ?>,
                    backgroundColor: 'rgba(139, 92, 246, 0.8)',
                    borderRadius: 8,
                    borderSkipped: false
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: { display: false }
                },
                scales: {
                    y: {
                        beginAtZero: true,
                        grid: { color: 'rgba(0,0,0,0.05)' },
                        ticks: { stepSize: 1 }
                    },
                    x: {
                        grid: { display: false }
                    }
                }
            }
        });

        function applyChartTheme() {
            const colors = getChartThemeColors();
            activityChart.options.scales.y.grid.color = colors.grid;
            activityChart.options.scales.y.ticks.color = colors.ticks;
            activityChart.options.scales.x.ticks.color = colors.ticks;
            activityChart.update('none');
        }

        applyChartTheme();

        const themeObserver = new MutationObserver(function () {
            applyChartTheme();
        });

        themeObserver.observe(document.documentElement, {
            attributes: true,
            attributeFilter: ['data-theme', 'class']
        });
    });
</script>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
