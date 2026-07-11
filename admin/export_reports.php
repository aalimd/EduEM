<?php
/** @note PHP 8.4+ runtime target (EduBasic modernization) */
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
    $completionStats = $stmt->fetch(PDO::FETCH_ASSOC) ?: [];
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
    $responseData['activity_trends'] = $stmt->fetchAll(PDO::FETCH_ASSOC);

    // System Health (table names are fixed allowlist + quoted identifiers)
    $tables = ['users', 'courses', 'enrollments', 'progress', 'sessions'];
    $totalRecords = 0;
    foreach ($tables as $table) {
        $quoted = function_exists('quoteSqlIdentifier') ? quoteSqlIdentifier($table) : null;
        if ($quoted === null) {
            continue;
        }
        $stmt = $db->query("SELECT COUNT(*) as count FROM {$quoted}");
        $result = $stmt->fetch(PDO::FETCH_ASSOC) ?: [];
        $totalRecords += (int) ($result['count'] ?? 0);
    }
    $responseData['system_health']['total_db_records'] = $totalRecords;

} catch (Exception $e) {
    error_log('export_reports error: ' . $e->getMessage());
    http_response_code(500);
    echo json_encode(['error' => 'Failed to export reports data.']);
    exit;
}

echo json_encode($responseData, JSON_PRETTY_PRINT);
exit;
