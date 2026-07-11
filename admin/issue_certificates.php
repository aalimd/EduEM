<?php
/** @note PHP 8.4+ runtime target (EduBasic modernization) */
/**
 * Issue Certificates for Completed Courses
 * One-time script to issue certificates for all existing completed courses
 */

require_once __DIR__ . '/../bootstrap.php';
require_once __DIR__ . '/../includes/certificate_functions.php';

requireLoginAndRole('admin');
requireFullActivation();

$pageTitle = 'Issue Certificates';
$user = getCurrentUser();
$db = getDB();

try {
    // Get all completed enrollments without certificates
    $stmt = $db->query("
        SELECT 
            e.id as enrollment_id,
            e.student_id,
            e.course_id,
            u.first_name,
            u.last_name,
            c.title as course_title
        FROM enrollments e
        JOIN users u ON e.student_id = u.id
        JOIN courses c ON e.course_id = c.id
        LEFT JOIN certificates_issued ci ON ci.user_id = e.student_id AND ci.course_id = e.course_id
        WHERE e.completion_status = 'completed'
        AND ci.id IS NULL
        ORDER BY e.student_id, e.course_id
    ");

    $pendingEnrollments = $stmt->fetchAll(PDO::FETCH_ASSOC) ?: [];
} catch (Exception $e) {
    $pendingEnrollments = [];
    $loadError = 'Failed to load pending certificates list.';
    error_log("issue_certificates load error: " . $e->getMessage());
}

$issued = 0;
$errors = 0;
$results = [];
$runError = '';
$runSuccess = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['action'] ?? '') === 'run') {
    requireCSRFToken();

    $confirm = trim((string) ($_POST['confirm'] ?? ''));
    if ($confirm !== 'ISSUE') {
        $runError = 'Confirmation required. Type ISSUE to run this one-time action.';
    } elseif (empty($pendingEnrollments)) {
        $runSuccess = 'Nothing to do. All completed courses already have certificates.';
    } else {
        foreach ($pendingEnrollments as $enrollment) {
            $studentName = trim(($enrollment['first_name'] ?? '') . ' ' . ($enrollment['last_name'] ?? ''));
            $courseTitle = (string) ($enrollment['course_title'] ?? '');
            try {
                $certId = issueCertificate(
                    (int) $enrollment['student_id'],
                    (int) $enrollment['course_id'],
                    (int) $enrollment['enrollment_id']
                );
                $issued++;
                $results[] = [
                    'student' => $studentName,
                    'course' => $courseTitle,
                    'status' => 'issued',
                    'message' => 'Certificate issued (ID: ' . (int) $certId . ')',
                ];
            } catch (Exception $e) {
                $errors++;
                $rowMessage = ($e instanceof PDOException)
                    ? 'Database error while issuing certificate.'
                    : $e->getMessage();
                $results[] = [
                    'student' => $studentName,
                    'course' => $courseTitle,
                    'status' => 'error',
                    'message' => $rowMessage,
                ];
                error_log("issue_certificates per-row error for user {$enrollment['student_id']} course {$enrollment['course_id']}: " . $e->getMessage());
            }
        }
        $runSuccess = "Completed. Issued: {$issued}. Errors: {$errors}.";
    }
}

// Show total certificates now (best-effort)
$totalCertificates = null;
try {
    $totalCertificates = (int) $db->query("SELECT COUNT(*) FROM certificates_issued")->fetchColumn();
} catch (Exception $e) {
    error_log("issue_certificates total query error: " . $e->getMessage());
}

require_once __DIR__ . '/../includes/header.php';
?>

<div class="max-w-5xl mx-auto px-4 py-8">
    <div class="mb-6">
        <h1 class="text-3xl font-bold text-gray-800">Auto-Issue Certificates</h1>
        <p class="text-gray-600 mt-2">
            One-time admin tool: issue certificates for completed enrollments that do not have a certificate yet.
        </p>
    </div>

    <div class="bg-amber-50 border border-amber-200 text-amber-800 p-4 rounded-lg mb-6">
        <div class="font-semibold mb-1">Warning</div>
        <div class="text-sm">
            This action writes to the database and may take time. Use only if you understand the impact.
        </div>
    </div>

    <?php if (!empty($loadError)): ?>
        <div class="bg-red-50 text-red-700 p-4 rounded-lg mb-6">
            <?php echo htmlspecialchars($loadError, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8'); ?>
        </div>
    <?php endif; ?>

    <?php if ($runError): ?>
        <div class="bg-red-50 text-red-700 p-4 rounded-lg mb-6">
            <?php echo htmlspecialchars($runError, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8'); ?>
        </div>
    <?php endif; ?>

    <?php if ($runSuccess): ?>
        <div class="bg-green-50 text-green-700 p-4 rounded-lg mb-6">
            <?php echo htmlspecialchars($runSuccess, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8'); ?>
        </div>
    <?php endif; ?>

    <div class="bg-white rounded-lg shadow p-6 mb-6">
        <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
            <div>
                <div class="text-sm text-gray-500">Pending Certificates</div>
                <div class="text-3xl font-bold text-gray-900 mt-1"><?php echo number_format(count($pendingEnrollments)); ?></div>
            </div>
            <div>
                <div class="text-sm text-gray-500">Total Certificates</div>
                <div class="text-3xl font-bold text-gray-900 mt-1">
                    <?php echo $totalCertificates === null ? '-' : number_format($totalCertificates); ?>
                </div>
            </div>
            <div>
                <div class="text-sm text-gray-500">Last Run Result</div>
                <div class="text-sm font-semibold text-gray-900 mt-2">
                    <?php echo $runSuccess ? htmlspecialchars($runSuccess, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') : 'Not run yet'; ?>
                </div>
            </div>
        </div>
    </div>

    <div class="bg-white rounded-lg shadow p-6 mb-8">
        <h2 class="text-lg font-semibold text-gray-800 mb-3">Run Issuance</h2>
        <form method="post" class="flex flex-col md:flex-row gap-3 items-start md:items-end">
            <?php echo csrfTokenField(); ?>
            <input type="hidden" name="action" value="run">
            <div class="flex-1 w-full">
                <label class="block text-sm font-medium text-gray-700 mb-1">Type ISSUE to confirm</label>
                <input name="confirm" type="text" class="w-full px-3 py-2 border border-gray-300 rounded-lg"
                    placeholder="ISSUE" autocomplete="off" required>
            </div>
            <button type="submit"
                class="bg-red-600 hover:bg-red-700 text-white px-5 py-2.5 rounded-lg font-semibold"
                onclick="return confirm('Are you sure you want to issue certificates for ALL pending completed enrollments?');">
                Run Now
            </button>
        </form>
    </div>

    <?php if (!empty($results)): ?>
        <div class="bg-white rounded-lg shadow overflow-hidden">
            <div class="px-6 py-4 border-b border-gray-200">
                <h2 class="text-lg font-semibold text-gray-800">Run Details</h2>
            </div>
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-gray-200">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Student</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Course</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Status</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Message</th>
                        </tr>
                    </thead>
                    <tbody class="bg-white divide-y divide-gray-200">
                        <?php foreach ($results as $r): ?>
                            <tr>
                                <td class="px-6 py-4 text-sm text-gray-900"><?php echo htmlspecialchars($r['student'], ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8'); ?></td>
                                <td class="px-6 py-4 text-sm text-gray-900"><?php echo htmlspecialchars($r['course'], ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8'); ?></td>
                                <td class="px-6 py-4 text-sm">
                                    <?php if ($r['status'] === 'issued'): ?>
                                        <span class="inline-flex px-2 py-1 text-xs font-semibold rounded-full bg-green-100 text-green-800">Issued</span>
                                    <?php else: ?>
                                        <span class="inline-flex px-2 py-1 text-xs font-semibold rounded-full bg-red-100 text-red-800">Error</span>
                                    <?php endif; ?>
                                </td>
                                <td class="px-6 py-4 text-sm text-gray-700"><?php echo htmlspecialchars($r['message'], ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8'); ?></td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    <?php endif; ?>
</div>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
