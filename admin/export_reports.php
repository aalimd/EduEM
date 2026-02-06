<?php
/**
 * Export Reports Data
 * Exports analytics data to JSON format
 */

require_once '../bootstrap.php';
checkRole('admin');

header('Content-Type: application/json');
header('Content-Disposition: attachment; filename="reports_export_' . date('Y-m-d') . '.json"');

$user = getCurrentUser();
$db = getDB();

// Get filter parameters
$period = $_GET['period'] ?? 'month';
$startDate = $_GET['start_date'] ?? '';
$endDate = $_GET['end_date'] ?? '';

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

$responseData = [
    'meta' => [
        'generated_at' => date('Y-m-d H:i:s'),
        'generated_by' => $user['username'],
        'period' => $period,
        'date_range' => [
            'start' => $startDate,
            'end' => $endDate
        ]
    ],
    'kpi' => [],
    'course_performance' => [],
    'activity_trends' => [],
    'system_health' => []
];

try {
    // KPI Data
    // User metrics
    $stmt = $db->prepare("
        SELECT
            COUNT(*) as total_users,
            COUNT(CASE WHEN created_at >= DATE_SUB(NOW(), INTERVAL 30 DAY) THEN 1 END) as new_users_30d
        FROM users
    ");
    $stmt->execute();
    $responseData['kpi']['users'] = $stmt->fetch(PDO::FETCH_ASSOC);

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
    $responseData['kpi']['enrollments'] = $stmt->fetch(PDO::FETCH_ASSOC);

    // Course metrics
    $stmt = $db->query("
        SELECT
            COUNT(*) as total_courses,
            COUNT(CASE WHEN is_active = 1 THEN 1 END) as active_courses
        FROM courses
    ");
    $responseData['kpi']['courses'] = $stmt->fetch(PDO::FETCH_ASSOC);

    // Completion metrics
    $stmt = $db->prepare("
        SELECT
            COUNT(CASE WHEN e.completion_status = 'completed' THEN 1 END) as total_completions
        FROM enrollments e
        JOIN courses c ON e.course_id = c.id
        WHERE c.is_active = 1
    ");
    $stmt->execute();
    $completionStats = $stmt->fetch(PDO::FETCH_ASSOC);
    $responseData['kpi']['completions'] = $completionStats;

    // Course Performance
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
        LIMIT 20
    ");
    $stmt->execute();
    $responseData['course_performance'] = $stmt->fetchAll(PDO::FETCH_ASSOC);

    // Activity Trends
    $stmt = $db->prepare("
        SELECT
            DATE(created_at) as date,
            COUNT(CASE WHEN DATE(created_at) = DATE(?) THEN 1 END) as new_users,
            COUNT(CASE WHEN DATE(enrollment_date) = DATE(?) THEN 1 END) as new_enrollments,
            COUNT(CASE WHEN DATE(updated_at) = DATE(?) AND status = 'completed' THEN 1 END) as completions
        FROM (
            SELECT created_at, NULL as enrollment_date, NULL as updated_at, NULL as status FROM users WHERE DATE(created_at) >= DATE_SUB(CURDATE(), INTERVAL 30 DAY)
            UNION ALL
            SELECT NULL, enrollment_date, NULL, NULL FROM enrollments WHERE DATE(enrollment_date) >= DATE_SUB(CURDATE(), INTERVAL 30 DAY)
            UNION ALL
            SELECT NULL, NULL, updated_at, status FROM enrollments WHERE DATE(updated_at) >= DATE_SUB(CURDATE(), INTERVAL 30 DAY) AND status = 'completed'
        ) combined
        GROUP BY DATE(created_at)
        ORDER BY date DESC
        LIMIT 30
    ");
    $stmt->execute([date('Y-m-d'), date('Y-m-d'), date('Y-m-d')]);
    $responseData['activity_trends'] = $stmt->fetchAll(PDO::FETCH_ASSOC);

    // System Health
    $tables = ['users', 'courses', 'enrollments', 'progress', 'sessions'];
    $totalRecords = 0;
    foreach ($tables as $table) {
        $stmt = $db->query("SELECT COUNT(*) as count FROM $table");
        $result = $stmt->fetch(PDO::FETCH_ASSOC);
        $totalRecords += $result['count'];
    }
    $responseData['system_health']['total_db_records'] = $totalRecords;

} catch (Exception $e) {
    http_response_code(500);
    echo json_encode(['error' => $e->getMessage()]);
    exit;
}

echo json_encode($responseData, JSON_PRETTY_PRINT);
exit;
