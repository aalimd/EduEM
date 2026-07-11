<?php
/** @note PHP 8.4+ runtime target (EduBasic modernization) */
require_once '../bootstrap.php';
requireLogin();
checkRole('admin');
require_once '../includes/csrf.php';

if (($_SERVER['REQUEST_METHOD'] ?? '') !== 'POST') {
    http_response_code(405);
    header('Content-Type: text/plain; charset=utf-8');
    echo 'Method not allowed';
    exit;
}
requireCSRFToken();

$db = getDB();

// Get filter parameters
$search = $_POST['search'] ?? '';
$instructorFilter = $_POST['instructor'] ?? '';
$statusFilter = $_POST['status'] ?? '';
$sortBy = $_POST['sort_by'] ?? 'created_at';
$sortOrder = $_POST['sort_order'] ?? 'DESC';

// Validate sort parameters
$allowedSortFields = ['id', 'title', 'created_at', 'is_active'];
$allowedSortOrders = ['ASC', 'DESC'];

if (!in_array($sortBy, $allowedSortFields)) {
    $sortBy = 'created_at';
}
if (!in_array(strtoupper($sortOrder), $allowedSortOrders)) {
    $sortOrder = 'DESC';
}
$sortOrder = strtoupper($sortOrder);

// Build query
$query = "
SELECT c.*,
u.first_name, u.last_name, u.username,
COUNT(DISTINCT e.id) as enrollment_count,
COUNT(DISTINCT CASE WHEN e.completion_status = 'completed' THEN e.id END) as completion_count
FROM courses c
LEFT JOIN users u ON c.instructor_id = u.id
LEFT JOIN enrollments e ON c.id = e.course_id
WHERE 1=1
";
$params = [];

if (!empty($search)) {
    $query .= " AND (c.title LIKE ? OR c.description LIKE ? OR c.directory_name LIKE ?)";
    $searchParam = "%$search%";
    $params[] = $searchParam;
    $params[] = $searchParam;
    $params[] = $searchParam;
}

if (!empty($instructorFilter)) {
    $query .= " AND c.instructor_id = ?";
    $params[] = $instructorFilter;
}

if ($statusFilter !== '') {
    $query .= " AND c.is_active = ?";
    $params[] = (int) $statusFilter;
}

// Build ORDER BY clause based on sort parameters
$orderByClause = " ORDER BY ";
switch ($sortBy) {
    case 'id':
        $orderByClause .= "c.id";
        break;
    case 'title':
        $orderByClause .= "c.title";
        break;
    case 'created_at':
        $orderByClause .= "c.created_at";
        break;
    case 'is_active':
        $orderByClause .= "c.is_active";
        break;
    default:
        $orderByClause .= "c.created_at";
}
$orderByClause .= " " . $sortOrder;

$query .= " GROUP BY c.id" . $orderByClause;

$stmt = $db->prepare($query);
$stmt->execute($params);
$courses = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Set headers for CSV download
header('Content-Type: text/csv; charset=utf-8');
header('Content-Disposition: attachment; filename=courses_export_' . date('Y-m-d_H-i-s') . '.csv');

// Create output stream
$output = fopen('php://output', 'w');

// Write CSV headers
fputcsv($output, [
    'ID',
    'Title',
    'Description',
    'Directory Name',
    'Instructor',
    'Level',
    'Subscription Level',
    'Status',
    'Enrollments',
    'Completions',
    'Created Date'
]);

$sanitizeCsvCell = static function ($value) {
    $value = (string) $value;
    return preg_match('/^[=\+\-@]/', $value) ? "\t" . $value : $value;
};

// Write course data
foreach ($courses as $course) {
    $row = [
        $course['id'],
        $course['title'],
        $course['description'],
        $course['directory_name'],
        $course['first_name'] ? ($course['first_name'] . ' ' . $course['last_name']) : 'Not assigned',
        $course['level'],
        $course['subscription_level'],
        $course['is_active'] ? 'Active' : 'Inactive',
        $course['enrollment_count'],
        $course['completion_count'],
        $course['created_at']
    ];
    $row = array_map($sanitizeCsvCell, $row);
    fputcsv($output, $row);
}

fclose($output);
exit;
?>
