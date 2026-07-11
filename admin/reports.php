<?php
/**
 * Admin Reports & Analytics
 * Comprehensive reporting dashboard
 */

require_once '../bootstrap.php';
checkRole('admin');

$pageTitle = 'Reports & Analytics';
require_once '../includes/header.php';

$user = getCurrentUser();
$db = getDB();

// Get filter parameters
$period = $_GET['period'] ?? 'month';
$startDate = $_GET['start_date'] ?? '';
$endDate = $_GET['end_date'] ?? '';
$allowedPeriods = ['today', 'week', 'month', 'year'];
if (!in_array($period, $allowedPeriods, true)) {
    $period = 'month';
}
$normalizeDate = static function ($value) {
    $value = trim((string) $value);
    if ($value === '') {
        return '';
    }
    $dt = DateTime::createFromFormat('Y-m-d', $value);
    return ($dt && $dt->format('Y-m-d') === $value) ? $value : '';
};
$startDate = $normalizeDate($startDate);
$endDate = $normalizeDate($endDate);

// Calculate date range based on period
$now = new DateTime();
switch ($period) {
    case 'today':
        $startDate = $startDate ?: $now->format('Y-m-d');
        $endDate = $endDate ?: $now->format('Y-m-d');
        break;
    case 'week':
        $startDate = $startDate ?: $now->modify('-7 days')->format('Y-m-d');
        $endDate = $endDate ?: (new DateTime())->format('Y-m-d');
        break;
    case 'month':
        $startDate = $startDate ?: $now->modify('-30 days')->format('Y-m-d');
        $endDate = $endDate ?: (new DateTime())->format('Y-m-d');
        break;
    case 'year':
        $startDate = $startDate ?: $now->modify('-365 days')->format('Y-m-d');
        $endDate = $endDate ?: (new DateTime())->format('Y-m-d');
        break;
    default:
        $startDate = $startDate ?: $now->modify('-30 days')->format('Y-m-d');
        $endDate = $endDate ?: (new DateTime())->format('Y-m-d');
}
if ($startDate > $endDate) {
    [$startDate, $endDate] = [$endDate, $startDate];
}

// Initialize variables with default values
$totalUsers = 0;
$newUsers30d = 0;
$totalEnrollments = 0;
$newEnrollments30d = 0;
$totalCompletions = 0;
$totalCourses = 0;
$completionRate = 0;

// Get KPI data
try {
    // User metrics
    $stmt = $db->prepare("
        SELECT
            COUNT(*) as total_users,
            COUNT(CASE WHEN created_at >= DATE_SUB(NOW(), INTERVAL 30 DAY) THEN 1 END) as new_users_30d
        FROM users
    ");
    $stmt->execute();
    $userStats = $stmt->fetch(PDO::FETCH_ASSOC) ?: [];
    $totalUsers = $userStats['total_users'] ?? 0;
    $newUsers30d = $userStats['new_users_30d'] ?? 0;

    // Enrollment metrics
    $stmt = $db->prepare("
        SELECT
            COUNT(e.id) as total_enrollments,
            COUNT(CASE WHEN e.enrollment_date >= DATE_SUB(NOW(), INTERVAL 30 DAY) THEN 1 END) as new_enrollments_30d
        FROM enrollments e
        JOIN courses c ON e.course_id = c.id
        WHERE c.is_active = 1
    ");
    $stmt->execute();
    $enrollmentStats = $stmt->fetch(PDO::FETCH_ASSOC) ?: [];
    $totalEnrollments = $enrollmentStats['total_enrollments'] ?? 0;
    $newEnrollments30d = $enrollmentStats['new_enrollments_30d'] ?? 0;

    // Course metrics
    $stmt = $db->query("
        SELECT
            COUNT(*) as total_courses,
            COUNT(CASE WHEN is_active = 1 THEN 1 END) as active_courses
        FROM courses
    ");
    $courseStats = $stmt->fetch(PDO::FETCH_ASSOC) ?: [];
    $totalCourses = $courseStats['total_courses'] ?? 0;

    // Completion metrics
    $stmt = $db->prepare("
        SELECT
            COUNT(CASE WHEN e.completion_status = 'completed' THEN 1 END) as total_completions
        FROM enrollments e
        JOIN courses c ON e.course_id = c.id
        WHERE c.is_active = 1
    ");
    $stmt->execute();
    $completionStats = $stmt->fetch(PDO::FETCH_ASSOC) ?: [];
    $totalCompletions = $completionStats['total_completions'] ?? 0;

    // Calculate completion rate
    $completionRate = $totalEnrollments > 0 ? round(($totalCompletions / $totalEnrollments) * 100, 1) : 0;

} catch (Exception $e) {
    error_log("Error getting KPI data: " . $e->getMessage());
}

// Get course performance data
$coursePerformance = [];
try {
    $stmt = $db->prepare("
        SELECT
            c.title,
            COUNT(DISTINCT e.id) as enrollments,
            COUNT(DISTINCT CASE WHEN e.completion_status = 'completed' THEN e.id END) as completions,
            ROUND(
                (COUNT(DISTINCT CASE WHEN e.completion_status = 'completed' THEN e.id END) * 100.0) /
                NULLIF(COUNT(DISTINCT e.id), 0),
                1
            ) as completion_rate,
            ROUND(AVG(CASE WHEN e.completion_date IS NOT NULL THEN DATEDIFF(e.completion_date, e.enrollment_date) END), 1) as avg_completion_days
        FROM courses c
        LEFT JOIN enrollments e ON c.id = e.course_id
        WHERE c.is_active = 1
        GROUP BY c.id, c.title
        ORDER BY enrollments DESC
        LIMIT 10
    ");
    $stmt->execute();
    $coursePerformance = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch (Exception $e) {
    error_log("Error getting course performance data: " . $e->getMessage());
    $coursePerformance = [];
}

// Get activity trends (last 30 days)
$activityTrends = [];
try {
    $stmt = $db->prepare("
        SELECT
            t.event_date as date,
            SUM(t.new_users) as new_users,
            SUM(t.new_enrollments) as new_enrollments,
            SUM(t.completions) as completions
        FROM (
            SELECT DATE(created_at) as event_date, COUNT(*) as new_users, 0 as new_enrollments, 0 as completions
            FROM users
            WHERE DATE(created_at) BETWEEN ? AND ?
            GROUP BY DATE(created_at)
            UNION ALL
            SELECT DATE(enrollment_date) as event_date, 0 as new_users, COUNT(*) as new_enrollments, 0 as completions
            FROM enrollments
            WHERE DATE(enrollment_date) BETWEEN ? AND ?
            GROUP BY DATE(enrollment_date)
            UNION ALL
            SELECT DATE(completion_date) as event_date, 0 as new_users, 0 as new_enrollments, COUNT(*) as completions
            FROM enrollments
            WHERE completion_status = 'completed'
              AND completion_date IS NOT NULL
              AND DATE(completion_date) BETWEEN ? AND ?
            GROUP BY DATE(completion_date)
        ) t
        GROUP BY t.event_date
        ORDER BY date DESC
        LIMIT 30
    ");
    $stmt->execute([$startDate, $endDate, $startDate, $endDate, $startDate, $endDate]);
    $activityTrends = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch (Exception $e) {
    error_log("Error getting activity trends: " . $e->getMessage());
    $activityTrends = [];
}

// Get system health data
$systemHealth = [
    'total_db_records' => 0,
    'active_students' => 0,
    'active_courses' => 0,
    'last_update' => date('Y-m-d H:i:s')
];

try {
    // Count total database records across main tables (using whitelist)
    $allowedTables = ['users', 'courses', 'enrollments', 'progress', 'sessions'];
    $totalRecords = 0;
    foreach ($allowedTables as $table) {
        $quoted = function_exists('quoteSqlIdentifier') ? quoteSqlIdentifier($table) : null;
        if ($quoted === null) {
            continue;
        }
        $stmt = $db->query("SELECT COUNT(*) as count FROM {$quoted}");
        $result = $stmt->fetch(PDO::FETCH_ASSOC) ?: [];
        $totalRecords += (int) ($result['count'] ?? 0);
    }
    $systemHealth['total_db_records'] = $totalRecords;

    // Active students (logged in within last 24 hours)
    $stmt = $db->query("SELECT COUNT(DISTINCT user_id) as count FROM sessions WHERE last_activity >= DATE_SUB(NOW(), INTERVAL 24 HOUR)");
    $systemHealth['active_students'] = (($stmt->fetch(PDO::FETCH_ASSOC) ?: [])['count'] ?? null);

    // Active courses
    $stmt = $db->query("SELECT COUNT(*) as count FROM courses WHERE is_active = 1");
    $systemHealth['active_courses'] = (($stmt->fetch(PDO::FETCH_ASSOC) ?: [])['count'] ?? null);

} catch (Exception $e) {
    error_log("Error getting system health data: " . $e->getMessage());
}
?>

<div class="max-w-7xl mx-auto px-4 py-8">
    <div class="mb-8">
        <h1 class="text-3xl font-bold text-gray-800"><?php echo $pageTitle; ?></h1>
        <p class="text-gray-600 mt-2">Comprehensive analytics and reporting dashboard</p>
    </div>

    <!-- Filters -->
    <div class="bg-white rounded-lg shadow mb-8">
        <div class="px-6 py-4 border-b border-gray-200">
            <h2 class="text-lg font-medium text-gray-900">Report Filters</h2>
        </div>
        <div class="px-6 py-4">
            <form method="GET" class="flex flex-wrap items-center gap-4">
                <div class="flex items-center gap-2">
                    <label class="text-sm font-medium text-gray-700">Period:</label>
                    <select name="period"
                        class="px-3 py-2 border border-gray-300 rounded-md text-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500">
                        <option value="today" <?php echo $period === 'today' ? 'selected' : ''; ?>>Today</option>
                        <option value="week" <?php echo $period === 'week' ? 'selected' : ''; ?>>Last 7 Days</option>
                        <option value="month" <?php echo $period === 'month' ? 'selected' : ''; ?>>Last 30 Days</option>
                        <option value="year" <?php echo $period === 'year' ? 'selected' : ''; ?>>Last Year</option>
                    </select>
                </div>

                <div class="flex items-center gap-2">
                    <label class="text-sm font-medium text-gray-700">From:</label>
                    <input type="date" name="start_date" value="<?php echo htmlspecialchars($startDate); ?>"
                        class="px-3 py-2 border border-gray-300 rounded-md text-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500">
                </div>

                <div class="flex items-center gap-2">
                    <label class="text-sm font-medium text-gray-700">To:</label>
                    <input type="date" name="end_date" value="<?php echo htmlspecialchars($endDate); ?>"
                        class="px-3 py-2 border border-gray-300 rounded-md text-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500">
                </div>

                <button type="submit"
                    class="px-4 py-2 bg-blue-600 text-white rounded-md text-sm font-medium hover:bg-blue-700">
                    <i class="fas fa-search mr-1"></i>Apply Filters
                </button>

                <a href="<?php echo basename($_SERVER['PHP_SELF']); ?>"
                    class="px-4 py-2 text-gray-600 border border-gray-300 rounded-md text-sm font-medium hover:bg-gray-50">
                    <i class="fas fa-times mr-1"></i>Reset
                </a>

                <button onclick="exportReports()"
                    class="px-4 py-2 bg-green-600 text-white rounded-md text-sm font-medium hover:bg-green-700">
                    <i class="fas fa-download mr-1"></i>Export Data
                </button>
            </form>
        </div>
    </div>

    <!-- Key Performance Indicators -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
        <div class="bg-white rounded-lg shadow p-6">
            <div class="flex items-center">
                <div class="p-3 rounded-full bg-blue-100 text-blue-600 mr-4">
                    <i class="fas fa-users text-xl"></i>
                </div>
                <div>
                    <p class="text-sm text-gray-500">Total Users</p>
                    <p class="text-2xl font-bold"><?php echo number_format($totalUsers); ?></p>
                    <p class="text-xs text-green-600">+<?php echo number_format($newUsers30d); ?> this month</p>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-lg shadow p-6">
            <div class="flex items-center">
                <div class="p-3 rounded-full bg-green-100 text-green-600 mr-4">
                    <i class="fas fa-graduation-cap text-xl"></i>
                </div>
                <div>
                    <p class="text-sm text-gray-500">Course Enrollments</p>
                    <p class="text-2xl font-bold"><?php echo number_format($totalEnrollments); ?></p>
                    <p class="text-xs text-green-600">+<?php echo number_format($newEnrollments30d); ?> this month</p>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-lg shadow p-6">
            <div class="flex items-center">
                <div class="p-3 rounded-full bg-purple-100 text-purple-600 mr-4">
                    <i class="fas fa-check-circle text-xl"></i>
                </div>
                <div>
                    <p class="text-sm text-gray-500">Completions</p>
                    <p class="text-2xl font-bold"><?php echo number_format($totalCompletions); ?></p>
                    <p class="text-xs text-green-600"><?php echo number_format($completionRate, 1); ?>% completion rate
                    </p>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-lg shadow p-6">
            <div class="flex items-center">
                <div class="p-3 rounded-full bg-orange-100 text-orange-600 mr-4">
                    <i class="fas fa-book text-xl"></i>
                </div>
                <div>
                    <p class="text-sm text-gray-500">Active Courses</p>
                    <p class="text-2xl font-bold"><?php echo number_format($totalCourses); ?></p>
                    <p class="text-xs text-gray-500">Available to students</p>
                </div>
            </div>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-2 gap-8 mb-8">
        <!-- Course Performance Analysis -->
        <div class="bg-white rounded-lg shadow">
            <div class="px-6 py-4 border-b border-gray-200">
                <h2 class="text-lg font-medium text-gray-900">Top Performing Courses</h2>
            </div>
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-gray-200">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                Course</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                Enrollments</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                Completion Rate</th>
                        </tr>
                    </thead>
                    <tbody class="bg-white divide-y divide-gray-200">
                        <?php foreach ($coursePerformance as $course): ?>
                            <tr>
                                <td class="px-6 py-4">
                                    <div class="text-sm font-medium text-gray-900">
                                        <?php echo htmlspecialchars($course['title']); ?>
                                    </div>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                    <?php echo number_format($course['enrollments']); ?>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <div class="flex items-center">
                                        <div class="w-full bg-gray-200 rounded-full h-2 mr-2">
                                            <div class="bg-blue-600 h-2 rounded-full"
                                                style="width: <?php echo min(100, $course['completion_rate'] ?? 0); ?>%">
                                            </div>
                                        </div>
                                        <span
                                            class="text-sm text-gray-500"><?php echo number_format($course['completion_rate'] ?? 0, 1); ?>%</span>
                                    </div>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>

        <!-- System Health Monitoring -->
        <div class="bg-white rounded-lg shadow">
            <div class="px-6 py-4 border-b border-gray-200">
                <h2 class="text-lg font-medium text-gray-900">System Health</h2>
            </div>
            <div class="px-6 py-4 space-y-4">
                <div class="flex items-center justify-between">
                    <span class="text-sm text-gray-600">Database Records</span>
                    <span
                        class="text-sm font-medium"><?php echo number_format($systemHealth['total_db_records']); ?></span>
                </div>
                <div class="flex items-center justify-between">
                    <span class="text-sm text-gray-600">Active Students (24h)</span>
                    <span
                        class="text-sm font-medium"><?php echo number_format($systemHealth['active_students']); ?></span>
                </div>
                <div class="flex items-center justify-between">
                    <span class="text-sm text-gray-600">Active Courses</span>
                    <span
                        class="text-sm font-medium"><?php echo number_format($systemHealth['active_courses']); ?></span>
                </div>
                <div class="flex items-center justify-between">
                    <span class="text-sm text-gray-600">Last System Check</span>
                    <span
                        class="text-sm font-medium"><?php echo htmlspecialchars($systemHealth['last_update']); ?></span>
                </div>
            </div>
        </div>
    </div>

    <!-- Activity Trends Chart Placeholder -->
    <div class="bg-white rounded-lg shadow p-6">
        <div class="flex items-center justify-between mb-4">
            <h2 class="text-lg font-medium text-gray-900">Activity Trends (Last 30 Days)</h2>
            <span class="text-sm text-gray-500">Data points: <?php echo count($activityTrends); ?></span>
        </div>

        <div class="bg-gray-50 rounded-lg p-8 text-center">
            <i class="fas fa-chart-line text-4xl text-gray-400 mb-4"></i>
            <h3 class="text-lg font-medium text-gray-900 mb-2">Chart Visualization</h3>
            <p class="text-gray-600">Interactive charts would be displayed here showing user registrations, enrollments,
                and course completions over time.</p>
            <p class="text-sm text-gray-500 mt-2">This would typically use Chart.js or similar library for data
                visualization.</p>
        </div>

        <!-- Simple data table as fallback -->
        <div class="mt-6 overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-200">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Date
                        </th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">New
                            Users</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                            Enrollments</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                            Completions</th>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y divide-gray-200">
                    <?php foreach (array_slice($activityTrends, 0, 10) as $trend): ?>
                        <tr>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                                <?php echo htmlspecialchars($trend['date']); ?>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                <?php echo number_format($trend['new_users'] ?? 0); ?>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                <?php echo number_format($trend['new_enrollments'] ?? 0); ?>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                <?php echo number_format($trend['completions'] ?? 0); ?>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<script>
    // Export reports functionality
    function exportReports() {
        // Collect current filter parameters
        const params = new URLSearchParams(window.location.search);
        const exportUrl = 'export_reports.php?' + params.toString();

        // Create a temporary link and click it
        const link = document.createElement('a');
        link.href = exportUrl;
        link.download = 'reports_export.json';
        document.body.appendChild(link);
        link.click();
        document.body.removeChild(link);
    }
</script>

<?php require_once '../includes/footer.php'; ?>
