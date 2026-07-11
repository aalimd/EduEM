<?php
/**
 * Admin/Supervisor Certificates
 * List and review issued certificates across the system.
 */

require_once __DIR__ . '/../bootstrap.php';

// Supervisor menu links here; allow admin to access too.
requireLoginAndRole('supervisor');
requireFullActivation();

$pageTitle = 'Certificates';
$user = getCurrentUser();

$db = getDB();

// Filters
$search = trim((string) ($_GET['search'] ?? ''));
$validFilter = (string) ($_GET['valid'] ?? '1'); // 1=valid, 0=invalid, all=all
$page = (int) ($_GET['page'] ?? 1);
$page = max(1, $page);
$limit = 20;
$offset = ($page - 1) * $limit;

// Build query
$query = "
    SELECT SQL_CALC_FOUND_ROWS
        ci.id,
        ci.certificate_number,
        ci.user_id,
        ci.course_id,
        ci.student_name,
        ci.course_title,
        ci.course_category,
        ci.course_level,
        ci.completion_date,
        ci.issue_date,
        ci.download_count,
        ci.is_valid,
        u.username AS student_username,
        u.email AS student_email
    FROM certificates_issued ci
    LEFT JOIN users u ON ci.user_id = u.id
    WHERE 1=1
";
$params = [];

if ($validFilter === '1' || $validFilter === '0') {
    $query .= " AND ci.is_valid = ? ";
    $params[] = (int) $validFilter;
}

if ($search !== '') {
    $query .= " AND (
        ci.certificate_number LIKE ?
        OR ci.student_name LIKE ?
        OR ci.course_title LIKE ?
        OR u.username LIKE ?
        OR u.email LIKE ?
    ) ";
    $like = '%' . $search . '%';
    $params[] = $like;
    $params[] = $like;
    $params[] = $like;
    $params[] = $like;
    $params[] = $like;
}

$query .= " ORDER BY ci.issue_date DESC LIMIT ? OFFSET ? ";
$params[] = $limit;
$params[] = $offset;

$stmt = $db->prepare($query);
$stmt->execute($params);
$certificates = $stmt->fetchAll(PDO::FETCH_ASSOC);

$stmt = $db->query("SELECT FOUND_ROWS() AS total");
$total = (int) (($stmt->fetch(PDO::FETCH_ASSOC) ?: [])['total'] ?? 0);
$totalPages = (int) max(1, ceil($total / $limit));

// Stats (cheap aggregates)
$stats = [
    'total' => 0,
    'valid' => 0,
    'invalid' => 0,
    'unique_users' => 0,
];
try {
    $stmt = $db->query("
        SELECT
            COUNT(*) AS total,
            SUM(CASE WHEN is_valid = 1 THEN 1 ELSE 0 END) AS valid,
            SUM(CASE WHEN is_valid = 0 THEN 1 ELSE 0 END) AS invalid,
            COUNT(DISTINCT user_id) AS unique_users
        FROM certificates_issued
    ");
    $stats = array_merge($stats, ($stmt->fetch(PDO::FETCH_ASSOC) ?: []));
} catch (Exception $e) {
    // Keep page functional even if the stats query fails for schema differences.
    error_log("admin_certificates stats error: " . $e->getMessage());
}

require_once __DIR__ . '/../includes/header.php';
$basePath = function_exists('getBasePath') ? getBasePath() : '/';
?>

<div class="max-w-7xl mx-auto px-4 py-8">
    <div class="mb-8">
        <h1 class="text-3xl font-bold text-gray-800"><?php echo htmlspecialchars($pageTitle); ?></h1>
        <p class="text-gray-600 mt-2">Monitor issued certificates across students and courses</p>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
        <div class="bg-white rounded-lg shadow p-6">
            <div class="text-sm text-gray-500">Total Certificates</div>
            <div class="text-3xl font-bold text-gray-900 mt-2"><?php echo (int) ($stats['total'] ?? 0); ?></div>
        </div>
        <div class="bg-white rounded-lg shadow p-6">
            <div class="text-sm text-gray-500">Valid</div>
            <div class="text-3xl font-bold text-green-600 mt-2"><?php echo (int) ($stats['valid'] ?? 0); ?></div>
        </div>
        <div class="bg-white rounded-lg shadow p-6">
            <div class="text-sm text-gray-500">Invalid</div>
            <div class="text-3xl font-bold text-red-600 mt-2"><?php echo (int) ($stats['invalid'] ?? 0); ?></div>
        </div>
        <div class="bg-white rounded-lg shadow p-6">
            <div class="text-sm text-gray-500">Unique Users</div>
            <div class="text-3xl font-bold text-blue-600 mt-2"><?php echo (int) ($stats['unique_users'] ?? 0); ?></div>
        </div>
    </div>

    <div class="bg-white rounded-lg shadow mb-6 p-5">
        <form method="get" class="grid grid-cols-1 md:grid-cols-3 gap-4 items-end">
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Search</label>
                <input type="text" name="search" value="<?php echo htmlspecialchars($search); ?>"
                    placeholder="Certificate #, student, course, email..."
                    class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500">
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Validity</label>
                <select name="valid"
                    class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500">
                    <option value="1" <?php echo $validFilter === '1' ? 'selected' : ''; ?>>Valid only</option>
                    <option value="0" <?php echo $validFilter === '0' ? 'selected' : ''; ?>>Invalid only</option>
                    <option value="all" <?php echo $validFilter === 'all' ? 'selected' : ''; ?>>All</option>
                </select>
            </div>
            <div class="flex gap-2">
                <button type="submit"
                    class="px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition-colors">
                    <i class="fas fa-search mr-2"></i>Filter
                </button>
                <a href="<?php echo htmlspecialchars(toCleanUrl($basePath . 'certificates/admin_certificates.php')); ?>"
                    class="px-4 py-2 bg-gray-100 text-gray-800 rounded-lg hover:bg-gray-200 transition-colors">
                    Reset
                </a>
            </div>
        </form>
    </div>

    <div class="bg-white rounded-lg shadow overflow-hidden">
        <div class="px-6 py-4 border-b border-gray-200 flex items-center justify-between">
            <h2 class="text-lg font-semibold text-gray-800">
                Issued Certificates
                <span class="text-sm text-gray-500 font-normal">(<?php echo number_format($total); ?>)</span>
            </h2>
        </div>

        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-200">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Certificate</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Student</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Course</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Issued</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Downloads</th>
                        <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">Actions</th>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y divide-gray-200">
                    <?php if (empty($certificates)): ?>
                        <tr>
                            <td colspan="6" class="px-6 py-10 text-center text-gray-500">
                                No certificates found.
                            </td>
                        </tr>
                    <?php else: ?>
                        <?php foreach ($certificates as $cert): ?>
                            <?php
                            $certId = (int) ($cert['id'] ?? 0);
                            $certNumber = (string) ($cert['certificate_number'] ?? '');
                            $studentName = (string) ($cert['student_name'] ?? '');
                            $studentEmail = (string) ($cert['student_email'] ?? '');
                            $courseTitle = (string) ($cert['course_title'] ?? '');
                            $issueDate = (string) ($cert['issue_date'] ?? '');
                            $downloads = (int) ($cert['download_count'] ?? 0);
                            $isValid = (int) ($cert['is_valid'] ?? 0) === 1;
                            $viewUrl = toCleanUrl($basePath . 'certificates/generate.php?cert_id=' . $certId);
                            ?>
                            <tr>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <div class="text-sm font-semibold text-gray-900"><?php echo htmlspecialchars($certNumber); ?></div>
                                    <div class="text-xs text-gray-500">
                                        <?php echo $isValid ? 'Valid' : 'Invalid'; ?>
                                    </div>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <div class="text-sm text-gray-900"><?php echo htmlspecialchars($studentName); ?></div>
                                    <div class="text-xs text-gray-500"><?php echo htmlspecialchars($studentEmail); ?></div>
                                </td>
                                <td class="px-6 py-4">
                                    <div class="text-sm text-gray-900"><?php echo htmlspecialchars($courseTitle); ?></div>
                                    <div class="text-xs text-gray-500">
                                        <?php
                                        $cat = (string) ($cert['course_category'] ?? '');
                                        $lvl = (string) ($cert['course_level'] ?? '');
                                        $meta = trim(($cat !== '' ? $cat : '') . ($lvl !== '' ? (' • ' . $lvl) : ''));
                                        echo htmlspecialchars($meta !== '' ? $meta : '-');
                                        ?>
                                    </div>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-700">
                                    <?php echo $issueDate ? htmlspecialchars(date('Y-m-d', strtotime($issueDate))) : '-'; ?>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-700">
                                    <?php echo number_format($downloads); ?>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-right">
                                    <a href="<?php echo htmlspecialchars($viewUrl); ?>" target="_blank"
                                        class="inline-flex items-center px-3 py-1.5 bg-gray-100 text-gray-800 rounded-lg hover:bg-gray-200">
                                        <i class="fas fa-eye mr-2"></i>View
                                    </a>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>

        <?php if ($totalPages > 1): ?>
            <div class="px-6 py-4 border-t border-gray-200 flex items-center justify-between">
                <div class="text-sm text-gray-600">
                    Page <?php echo (int) $page; ?> of <?php echo (int) $totalPages; ?>
                </div>
                <div class="flex gap-2">
                    <?php
                    $qs = $_GET;
                    ?>
                    <?php if ($page > 1): ?>
                        <?php $qs['page'] = $page - 1; ?>
                        <a class="px-3 py-1.5 bg-gray-100 rounded hover:bg-gray-200"
                            href="<?php echo htmlspecialchars(toCleanUrl($basePath . 'certificates/admin_certificates.php?' . http_build_query($qs))); ?>">
                            Prev
                        </a>
                    <?php endif; ?>
                    <?php if ($page < $totalPages): ?>
                        <?php $qs['page'] = $page + 1; ?>
                        <a class="px-3 py-1.5 bg-gray-100 rounded hover:bg-gray-200"
                            href="<?php echo htmlspecialchars(toCleanUrl($basePath . 'certificates/admin_certificates.php?' . http_build_query($qs))); ?>">
                            Next
                        </a>
                    <?php endif; ?>
                </div>
            </div>
        <?php endif; ?>
    </div>
</div>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>

