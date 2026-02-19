<?php
/**
 * Student Dashboard - Modern Redesign with Charts
 * Premium UI with progress visualization and learning analytics
 */

require_once __DIR__ . '/../bootstrap.php';
require_once __DIR__ . '/../includes/error_handler.php';

$pageTitle = 'Student Dashboard';
$user = getCurrentUser();

requireFullActivation();

// Initialize variables
$enrolledCourses = 0;
$completedCourses = 0;
$inProgressCourses = 0;
$certificatesCount = 0;
$totalStudyHours = 0;
$averageProgress = 0;
$recentCourses = [];
$upcomingAssessments = [];
$learningStreak = 0;
$weeklyProgress = [];
$courseProgressData = [];

if ($user) {
    try {
        $db = getDB();

        // Get enrolled courses statistics
        $stmt = $db->prepare("
            SELECT
                COUNT(e.id) as enrolled_count,
                COUNT(CASE WHEN e.completion_status = 'completed' THEN 1 END) as completed_count,
                COUNT(CASE WHEN e.completion_status = 'in_progress' THEN 1 END) as in_progress_count,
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
        $stats = $stmt->fetch(PDO::FETCH_ASSOC);
        $enrolledCourses = (int) ($stats['enrolled_count'] ?? 0);
        $completedCourses = (int) ($stats['completed_count'] ?? 0);
        $inProgressCourses = (int) ($stats['in_progress_count'] ?? 0);
        $averageProgress = round((float) ($stats['avg_progress'] ?? 0), 1);

        // Get recent courses with progress
        $stmt = $db->prepare("
            SELECT
                c.id,
                c.title,
                c.directory_name,
                c.category,
                le.completion_status,
                le.progress_percentage as progress,
                le.enrollment_date,
                COALESCE(MAX(p.completion_date), le.completion_date) as completion_date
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
                     le.completion_status, le.progress_percentage, le.enrollment_date, le.completion_date, le.last_accessed
            ORDER BY COALESCE(MAX(p.last_accessed), le.last_accessed, le.enrollment_date) DESC
            LIMIT 5
        ");
        $stmt->execute([$user['id']]);
        $recentCourses = $stmt->fetchAll(PDO::FETCH_ASSOC);
        if (function_exists('hasAccessToCourse')) {
            $recentCourses = array_values(array_filter($recentCourses, function ($course) use ($user) {
                return hasAccessToCourse((int) $user['id'], (int) ($course['id'] ?? 0));
            }));
            if (count($recentCourses) > 5) {
                $recentCourses = array_slice($recentCourses, 0, 5);
            }
        }

        // Get certificates count
        try {
            require_once __DIR__ . '/../includes/certificate_functions.php';
            $userCertificates = getUserCertificates($user['id']);
            $certificatesCount = is_array($userCertificates) ? count($userCertificates) : 0;
        } catch (Exception $certError) {
            $certificatesCount = 0;
        }

        // Get weekly progress data for chart (last 7 days)
        $stmt = $db->prepare("
            SELECT DATE(p.updated_at) as date, AVG(e.progress_percentage) as avg_rate
            FROM progress p
            JOIN (
                SELECT e1.id, e1.progress_percentage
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
            ORDER BY date ASC
        ");
        $stmt->execute([$user['id']]);
        $weeklyProgress = $stmt->fetchAll(PDO::FETCH_ASSOC);

        // Get course progress for pie chart
        $stmt = $db->prepare("
            SELECT 
                CASE 
                    WHEN e.completion_status = 'completed' THEN 'Completed'
                    WHEN e.progress_percentage >= 50 THEN 'Good Progress'
                    WHEN e.progress_percentage > 0 THEN 'Just Started'
                    ELSE 'Not Started'
                END as status,
                COUNT(*) as count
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
            GROUP BY status
        ");
        $stmt->execute([$user['id']]);
        $courseProgressData = $stmt->fetchAll(PDO::FETCH_ASSOC);

        // Calculate learning streak (consecutive days with activity)
        $stmt = $db->prepare("
            SELECT DISTINCT DATE(updated_at) as activity_date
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
            ORDER BY activity_date DESC
            LIMIT 30
        ");
        $stmt->execute([$user['id']]);
        $activityDates = $stmt->fetchAll(PDO::FETCH_COLUMN);

        $streak = 0;
        if (!empty($activityDates)) {
            $activitySet = array_fill_keys($activityDates, true);
            $cursor = new DateTime('today');

            // If there is no activity today, allow the streak to start from yesterday.
            if (!isset($activitySet[$cursor->format('Y-m-d')])) {
                $cursor->modify('-1 day');
            }

            while (isset($activitySet[$cursor->format('Y-m-d')])) {
                $streak++;
                $cursor->modify('-1 day');
            }
        }
        $learningStreak = $streak;

    } catch (Exception $e) {
        error_log("Dashboard error: " . $e->getMessage());
    }
}

require_once __DIR__ . '/../includes/header.php';

// Prepare chart data
$chartLabels = [];
$chartProgressData = [];
for ($i = 6; $i >= 0; $i--) {
    $date = date('Y-m-d', strtotime("-{$i} days"));
    $chartLabels[] = date('D', strtotime($date));

    $found = false;
    foreach ($weeklyProgress as $row) {
        if ($row['date'] === $date) {
            $chartProgressData[] = round((float) $row['avg_rate'], 1);
            $found = true;
            break;
        }
    }
    if (!$found)
        $chartProgressData[] = 0;
}

$statusLabels = [];
$statusData = [];
$statusColors = ['#10B981', '#3B82F6', '#F59E0B', '#EF4444'];
foreach ($courseProgressData as $item) {
    $statusLabels[] = $item['status'];
    $statusData[] = (int) $item['count'];
}
?>

<script src="<?php echo $basePath; ?>assets/js/chart.umd.min.js"></script>

<style>
    /* Premium Student Dashboard Styles */
    .dashboard-container {
        max-width: 1400px;
        margin: 0 auto;
        padding: 1.5rem;
    }

    /* Gradient Welcome Banner - Softer green for less eye strain */
    .welcome-banner {
        background: linear-gradient(135deg, #059669 0%, #047857 50%, #065F46 100%);
        border-radius: 1.5rem;
        padding: 2rem;
        color: white;
        position: relative;
        overflow: hidden;
        box-shadow: 0 20px 40px rgba(5, 150, 105, 0.25);
    }

    .welcome-banner::before {
        content: '';
        position: absolute;
        top: -50%;
        right: -20%;
        width: 400px;
        height: 400px;
        background: radial-gradient(circle, rgba(255, 255, 255, 0.15) 0%, transparent 70%);
        animation: float 8s infinite ease-in-out;
    }

    .welcome-banner::after {
        content: '';
        position: absolute;
        bottom: -30%;
        left: -10%;
        width: 300px;
        height: 300px;
        background: radial-gradient(circle, rgba(255, 255, 255, 0.1) 0%, transparent 70%);
        animation: float 10s infinite ease-in-out reverse;
    }

    @keyframes float {

        0%,
        100% {
            transform: translateY(0) rotate(0deg);
        }

        50% {
            transform: translateY(-20px) rotate(10deg);
        }
    }

    .welcome-banner h1 {
        font-size: 2rem;
        font-weight: 700;
        margin-bottom: 0.5rem;
        position: relative;
        z-index: 1;
    }

    .welcome-banner p {
        opacity: 0.9;
        position: relative;
        z-index: 1;
    }

    .welcome-stats {
        display: flex;
        gap: 1.5rem;
        margin-top: 1.5rem;
        position: relative;
        z-index: 1;
        flex-wrap: wrap;
    }

    .welcome-stat {
        text-align: center;
        padding: 1rem 1.5rem;
        background: rgba(255, 255, 255, 0.2);
        border-radius: 1rem;
        backdrop-filter: blur(10px);
        min-width: 120px;
    }

    .welcome-stat-value {
        font-size: 1.75rem;
        font-weight: 700;
    }

    .welcome-stat-label {
        font-size: 0.875rem;
        opacity: 0.9;
    }

    /* Statistics Cards */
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

    .stat-card::after {
        content: '';
        position: absolute;
        top: 0;
        right: 0;
        width: 80px;
        height: 80px;
        border-radius: 50%;
        opacity: 0.1;
        transform: translate(30%, -30%);
    }

    .stat-card.green::after {
        background: #10B981;
    }

    .stat-card.blue::after {
        background: #3B82F6;
    }

    .stat-card.purple::after {
        background: #8B5CF6;
    }

    .stat-card.orange::after {
        background: #F59E0B;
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

    .stat-icon.green {
        background: linear-gradient(135deg, #10B981, #059669);
        color: white;
    }

    .stat-icon.blue {
        background: linear-gradient(135deg, #3B82F6, #1D4ED8);
        color: white;
    }

    .stat-icon.purple {
        background: linear-gradient(135deg, #8B5CF6, #7C3AED);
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
        line-height: 1;
    }

    .stat-label {
        color: #6B7280;
        font-size: 0.875rem;
        margin-top: 0.25rem;
    }

    /* Chart Cards */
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

    /* Course Card */
    .course-card {
        background: white;
        border-radius: 1rem;
        padding: 1.25rem;
        transition: all 0.3s ease;
        border: 1px solid #F3F4F6;
    }

    .course-card:hover {
        transform: translateX(5px);
        box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
        border-color: #10B981;
    }

    .course-progress-bar {
        height: 8px;
        background: #E5E7EB;
        border-radius: 9999px;
        overflow: hidden;
        margin-top: 0.75rem;
    }

    .course-progress-fill {
        height: 100%;
        border-radius: 9999px;
        transition: width 1s ease-out;
    }

    .course-progress-fill.green {
        background: linear-gradient(90deg, #10B981, #059669);
    }

    .course-progress-fill.yellow {
        background: linear-gradient(90deg, #F59E0B, #D97706);
    }

    .course-progress-fill.blue {
        background: linear-gradient(90deg, #3B82F6, #1D4ED8);
    }

    /* Quick Actions */
    .quick-action {
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        padding: 1.5rem;
        background: white;
        border-radius: 1rem;
        text-decoration: none;
        color: #374151;
        transition: all 0.3s ease;
        box-shadow: 0 2px 10px rgba(0, 0, 0, 0.05);
        text-align: center;
    }

    .quick-action:hover {
        transform: translateY(-5px);
        box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
    }

    .quick-action i {
        font-size: 2rem;
        margin-bottom: 0.75rem;
        transition: transform 0.3s ease;
    }

    .quick-action:hover i {
        transform: scale(1.2);
    }

    .quick-action.green:hover {
        background: linear-gradient(135deg, #10B981, #059669);
        color: white;
    }

    .quick-action.blue:hover {
        background: linear-gradient(135deg, #3B82F6, #1D4ED8);
        color: white;
    }

    .quick-action.purple:hover {
        background: linear-gradient(135deg, #8B5CF6, #7C3AED);
        color: white;
    }

    .quick-action.orange:hover {
        background: linear-gradient(135deg, #F59E0B, #D97706);
        color: white;
    }

    /* Streak Badge */
    .streak-badge {
        display: inline-flex;
        align-items: center;
        gap: 0.5rem;
        background: linear-gradient(135deg, #F59E0B, #D97706);
        color: white;
        padding: 0.5rem 1rem;
        border-radius: 9999px;
        font-weight: 600;
        font-size: 0.875rem;
        box-shadow: 0 4px 15px rgba(245, 158, 11, 0.4);
    }

    .streak-badge i {
        animation: flame 0.5s infinite alternate;
    }

    @keyframes flame {
        0% {
            transform: scale(1);
        }

        100% {
            transform: scale(1.2);
        }
    }

    /* Empty State */
    .empty-state {
        text-align: center;
        padding: 3rem;
        color: #6B7280;
    }

    .empty-state i {
        font-size: 4rem;
        margin-bottom: 1rem;
        opacity: 0.5;
    }

    /* Chart Empty State */
    .chart-empty-state {
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        height: 100%;
        min-height: 200px;
        color: #9CA3AF;
        text-align: center;
        padding: 2rem;
    }

    .chart-empty-state i {
        font-size: 3rem;
        margin-bottom: 1rem;
        opacity: 0.4;
    }

    .chart-empty-state p {
        font-size: 0.875rem;
        margin: 0;
    }

    /* Animated Counter */
    .counter {
        display: inline-block;
    }

    @media (max-width: 768px) {
        .welcome-banner h1 {
            font-size: 1.5rem;
        }

        .welcome-stat {
            min-width: 100px;
            padding: 0.75rem 1rem;
        }
    }

    /* Chart Wrapper - CRITICAL for mobile responsiveness */
    .chart-wrapper {
        position: relative;
        width: 100%;
        height: 280px;
        min-height: 200px;
    }

    @media (max-width: 768px) {
        .chart-wrapper {
            height: 220px;
            min-height: 180px;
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

    [data-theme="dark"] .chart-empty-state {
        color: #64748b;
    }

    [data-theme="dark"] .chart-empty-state i {
        color: #475569;
    }

    [data-theme="dark"] .course-card {
        background: #1e293b;
        border-color: #334155;
    }

    [data-theme="dark"] .course-card:hover {
        border-color: #059669;
    }

    [data-theme="dark"] .course-card h4 {
        color: #f1f5f9;
    }

    [data-theme="dark"] .course-card p {
        color: #94a3b8;
    }

    [data-theme="dark"] .course-progress-bar {
        background: #334155;
    }

    [data-theme="dark"] .quick-action {
        background: #1e293b;
        border: 1px solid #334155;
        color: #e2e8f0;
    }

    [data-theme="dark"] .quick-action span {
        color: #e2e8f0;
    }

    [data-theme="dark"] .empty-state {
        background: #1e293b;
        color: #94a3b8;
    }

    [data-theme="dark"] .empty-state h4 {
        color: #f1f5f9;
    }

    [data-theme="dark"] .text-gray-700,
    [data-theme="dark"] .text-gray-900 {
        color: #f1f5f9 !important;
    }

    [data-theme="dark"] .text-gray-500,
    [data-theme="dark"] .text-gray-600 {
        color: #94a3b8 !important;
    }
</style>

<div class="dashboard-container">
    <!-- Welcome Banner -->
    <div class="welcome-banner mb-8">
        <div class="flex flex-col md:flex-row md:items-center md:justify-between">
            <div>
                <h1>Welcome back, <?php echo htmlspecialchars((string) ($user['first_name'] ?? '')); ?>! 🎓</h1>
                <p class="text-lg">Keep up the great work on your learning journey!</p>
                <?php if ($learningStreak > 0): ?>
                    <div class="mt-3">
                        <span class="streak-badge">
                            <i class="fas fa-fire"></i>
                            <?php echo $learningStreak; ?> Day Streak!
                        </span>
                    </div>
                <?php endif; ?>
            </div>
            <div class="hidden md:block">
                <i class="fas fa-graduation-cap text-6xl opacity-50"></i>
            </div>
        </div>
        <div class="welcome-stats">
            <div class="welcome-stat">
                <div class="welcome-stat-value"><?php echo $enrolledCourses; ?></div>
                <div class="welcome-stat-label">Enrolled Courses</div>
            </div>
            <div class="welcome-stat">
                <div class="welcome-stat-value"><?php echo $completedCourses; ?></div>
                <div class="welcome-stat-label">Completed</div>
            </div>
            <div class="welcome-stat">
                <div class="welcome-stat-value"><?php echo $averageProgress; ?>%</div>
                <div class="welcome-stat-label">Avg Progress</div>
            </div>
        </div>
    </div>

    <!-- Statistics Cards -->
    <div class="grid grid-cols-2 md:grid-cols-4 gap-4 mb-8">
        <div class="stat-card green">
            <div class="stat-icon green">
                <i class="fas fa-book-open"></i>
            </div>
            <div class="stat-value counter" data-target="<?php echo $enrolledCourses; ?>">0</div>
            <div class="stat-label">Enrolled Courses</div>
        </div>

        <div class="stat-card blue">
            <div class="stat-icon blue">
                <i class="fas fa-check-circle"></i>
            </div>
            <div class="stat-value counter" data-target="<?php echo $completedCourses; ?>">0</div>
            <div class="stat-label">Completed</div>
        </div>

        <div class="stat-card purple">
            <div class="stat-icon purple">
                <i class="fas fa-certificate"></i>
            </div>
            <div class="stat-value counter" data-target="<?php echo $certificatesCount; ?>">0</div>
            <div class="stat-label">Certificates</div>
        </div>

        <div class="stat-card orange">
            <div class="stat-icon orange">
                <i class="fas fa-spinner"></i>
            </div>
            <div class="stat-value counter" data-target="<?php echo $inProgressCourses; ?>">0</div>
            <div class="stat-label">In Progress</div>
        </div>
    </div>

    <!-- Charts Row -->
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6 mb-8">
        <!-- Progress Chart -->
        <div class="chart-card lg:col-span-2">
            <h3><i class="fas fa-chart-line text-green-500"></i> Your Learning Progress (Last 7 Days)</h3>
            <div class="chart-wrapper">
                <?php
                $hasProgressData = array_sum($chartProgressData) > 0;
                if ($hasProgressData): ?>
                    <canvas id="progressChart"></canvas>
                <?php else: ?>
                    <div class="chart-empty-state">
                        <i class="fas fa-chart-line"></i>
                        <p>No activity data yet</p>
                        <p class="text-xs mt-1">Start learning to see your progress here!</p>
                    </div>
                <?php endif; ?>
            </div>
        </div>

        <!-- Course Status Chart -->
        <div class="chart-card">
            <h3><i class="fas fa-chart-pie text-blue-500"></i> Course Status</h3>
            <div class="chart-wrapper">
                <?php if (!empty($statusLabels)): ?>
                    <canvas id="statusChart"></canvas>
                <?php else: ?>
                    <div class="chart-empty-state">
                        <i class="fas fa-chart-pie"></i>
                        <p>No courses enrolled</p>
                        <p class="text-xs mt-1">Enroll in a course to get started!</p>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <!-- Quick Actions & Recent Courses -->
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6 mb-8">
        <!-- Quick Actions -->
        <div class="chart-card">
            <h3><i class="fas fa-bolt text-yellow-500"></i> Quick Actions</h3>
            <div class="grid grid-cols-2 gap-4 mt-4">
                <a href="courses.php" class="quick-action green">
                    <i class="fas fa-book text-green-500"></i>
                    <span class="font-medium">My Courses</span>
                </a>
                <a href="progress.php" class="quick-action blue">
                    <i class="fas fa-chart-line text-blue-500"></i>
                    <span class="font-medium">Progress</span>
                </a>
                <a href="../certificates/my_certificates.php" class="quick-action purple">
                    <i class="fas fa-certificate text-purple-500"></i>
                    <span class="font-medium">Certificates</span>
                </a>
                <a href="profile.php" class="quick-action orange">
                    <i class="fas fa-user text-orange-500"></i>
                    <span class="font-medium">Profile</span>
                </a>
            </div>
        </div>

        <!-- Recent Courses -->
        <div class="chart-card lg:col-span-2">
            <div class="flex items-center justify-between mb-4">
                <h3 class="mb-0"><i class="fas fa-history text-green-500"></i> Recent Courses</h3>
                <a href="courses.php" class="text-sm text-green-600 hover:text-green-800 font-medium">View All →</a>
            </div>

            <?php if (empty($recentCourses)): ?>
                <div class="empty-state">
                    <i class="fas fa-book-open text-gray-300"></i>
                    <h4 class="text-lg font-medium text-gray-700 mb-2">No Courses Yet</h4>
                    <p class="mb-4">Start your learning journey by enrolling in a course!</p>
                    <a href="courses.php"
                        class="inline-flex items-center px-4 py-2 bg-green-600 text-white rounded-lg hover:bg-green-700 transition">
                        <i class="fas fa-search mr-2"></i> Browse Courses
                    </a>
                </div>
            <?php else: ?>
                <div class="space-y-3">
                    <?php foreach ($recentCourses as $course):
                        $progress = (int) ($course['progress'] ?? 0);
                        $progressClass = $course['completion_status'] === 'completed' ? 'green' : ($progress >= 50 ? 'blue' : 'yellow');
                        $courseUrl = resolveStudentCourseUrl((int) $course['id'], $course['directory_name'] ?? '');
                        ?>
                        <div class="course-card">
                            <div class="flex items-center justify-between">
                                <div class="flex-1">
                                    <h4 class="font-medium text-gray-900"><?php echo htmlspecialchars($course['title']); ?></h4>
                                    <p class="text-sm text-gray-500">
                                        <?php echo htmlspecialchars($course['category'] ?? 'General'); ?>
                                    </p>
                                </div>
                                <div class="flex items-center gap-3">
                                    <?php if ($course['completion_status'] === 'completed'): ?>
                                        <span class="px-3 py-1 bg-green-100 text-green-700 rounded-full text-xs font-medium">
                                            <i class="fas fa-check mr-1"></i>Completed
                                        </span>
                                    <?php else: ?>
                                        <span class="text-sm font-medium text-gray-700"><?php echo $progress; ?>%</span>
                                    <?php endif; ?>
                                    <a href="<?php echo htmlspecialchars($courseUrl); ?>"
                                        class="px-3 py-1 bg-green-600 text-white rounded-lg text-sm hover:bg-green-700 transition">
                                        <?php echo $course['completion_status'] === 'completed' ? 'Review' : 'Continue'; ?>
                                    </a>
                                </div>
                            </div>
                            <?php if ($course['completion_status'] !== 'completed'): ?>
                                <div class="course-progress-bar">
                                    <div class="course-progress-fill <?php echo $progressClass; ?>"
                                        style="width: <?php echo $progress; ?>%"></div>
                                </div>
                            <?php endif; ?>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </div>
    </div>

    <!-- Continue Learning Section -->
    <?php if (!empty($recentCourses) && isset($recentCourses[0]) && $recentCourses[0]['completion_status'] !== 'completed'):
        $featuredCourseUrl = resolveStudentCourseUrl(
            (int) $recentCourses[0]['id'],
            $recentCourses[0]['directory_name'] ?? ''
        );
        ?>
        <div class="chart-card bg-gradient-to-r from-green-500 to-emerald-600 text-white">
            <div class="flex flex-col md:flex-row md:items-center md:justify-between">
                <div>
                    <h3 class="text-white mb-2"><i class="fas fa-play-circle mr-2"></i> Continue Where You Left Off</h3>
                    <p class="text-xl font-semibold"><?php echo htmlspecialchars($recentCourses[0]['title']); ?></p>
                    <p class="opacity-90 mt-1">You're <?php echo (int) ($recentCourses[0]['progress'] ?? 0); ?>% complete -
                        keep going!</p>
                </div>
                <a href="<?php echo htmlspecialchars($featuredCourseUrl); ?>"
                    class="mt-4 md:mt-0 inline-flex items-center px-6 py-3 bg-white text-green-600 rounded-lg font-semibold hover:bg-green-50 transition shadow-lg">
                    <i class="fas fa-play mr-2"></i> Resume Learning
                </a>
            </div>
        </div>
    <?php endif; ?>
</div>

<script>
    // Animated Counter
    document.addEventListener('DOMContentLoaded', function () {
        const counters = document.querySelectorAll('.counter');
        const speed = 200;
        let progressChart = null;
        let statusChart = null;

        counters.forEach(counter => {
            const target = +counter.getAttribute('data-target');
            const increment = target / speed;

            const updateCount = () => {
                const count = +counter.innerText;
                if (count < target) {
                    counter.innerText = Math.ceil(count + increment);
                    setTimeout(updateCount, 1);
                } else {
                    counter.innerText = target.toLocaleString();
                }
            };
            updateCount();
        });

        function getChartThemeColors() {
            const isDark = document.documentElement.getAttribute('data-theme') === 'dark';
            return {
                grid: isDark ? 'rgba(148, 163, 184, 0.22)' : 'rgba(0, 0, 0, 0.05)',
                ticks: isDark ? '#cbd5e1' : '#64748b',
                legend: isDark ? '#cbd5e1' : '#475569',
                pointBorder: isDark ? '#0f172a' : '#ffffff'
            };
        }

        // Progress Chart
        <?php if ($hasProgressData): ?>
            const progressCtx = document.getElementById('progressChart').getContext('2d');
            progressChart = new Chart(progressCtx, {
                type: 'line',
                data: {
                    labels: <?php echo json_encode($chartLabels); ?>,
                    datasets: [{
                        label: 'Progress %',
                        data: <?php echo json_encode($chartProgressData); ?>,
                        borderColor: '#10B981',
                        backgroundColor: 'rgba(16, 185, 129, 0.1)',
                        borderWidth: 3,
                        fill: true,
                        tension: 0.4,
                        pointBackgroundColor: '#10B981',
                        pointBorderColor: '#ffffff',
                        pointBorderWidth: 2,
                        pointRadius: 6,
                        pointHoverRadius: 8
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        legend: {
                            display: false
                        }
                    },
                    scales: {
                        y: {
                            beginAtZero: true,
                            max: 100,
                            grid: {
                                color: 'rgba(0, 0, 0, 0.05)'
                            },
                            ticks: {
                                callback: function (value) {
                                    return value + '%';
                                }
                            }
                        },
                        x: {
                            grid: {
                                display: false
                            }
                        }
                    }
                }
            });
        <?php endif; ?>

        // Status Chart
        <?php if (!empty($statusLabels)): ?>
            const statusCtx = document.getElementById('statusChart').getContext('2d');
            statusChart = new Chart(statusCtx, {
                type: 'doughnut',
                data: {
                    labels: <?php echo json_encode($statusLabels); ?>,
                    datasets: [{
                        data: <?php echo json_encode($statusData); ?>,
                        backgroundColor: ['#10B981', '#3B82F6', '#F59E0B', '#EF4444'],
                        borderWidth: 0,
                        hoverOffset: 10
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    cutout: '60%',
                    plugins: {
                        legend: {
                            position: 'bottom',
                            labels: {
                                usePointStyle: true,
                                padding: 15
                            }
                        }
                    }
                }
            });
        <?php endif; ?>

        function applyChartTheme() {
            const colors = getChartThemeColors();

            if (progressChart) {
                progressChart.options.scales.y.grid.color = colors.grid;
                progressChart.options.scales.y.ticks.color = colors.ticks;
                progressChart.options.scales.x.ticks.color = colors.ticks;
                progressChart.data.datasets[0].pointBorderColor = colors.pointBorder;
                progressChart.update('none');
            }

            if (statusChart) {
                statusChart.options.plugins.legend.labels.color = colors.legend;
                statusChart.update('none');
            }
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
