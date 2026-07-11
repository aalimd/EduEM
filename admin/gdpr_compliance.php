<?php
/** @note PHP 8.4+ runtime target (EduBasic modernization) */
/**
 * GDPR Compliance Management
 * Admin interface for handling GDPR data requests
 */

require_once '../includes/auth.php';
checkRole('admin');
requireFullActivation();

$pageTitle = 'GDPR Compliance';
require_once '../includes/header.php';

// Database connection with error recovery
$db = getDB();
$error = '';
$success = '';
$downloadUrl = '';

if (!$db) {
    $error = 'Database connection failed. Please try again later or contact administrator.';
    error_log("GDPR page: Database connection failed");
}

// Handle GDPR actions
if ($db && $_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action'])) {
    requireCSRFToken();
    // Rate limiting check (basic implementation)
    $rateLimitKey = 'gdpr_action_' . session_id();
    if (!isset($_SESSION[$rateLimitKey])) {
        $_SESSION[$rateLimitKey] = time();
    } elseif (time() - $_SESSION[$rateLimitKey] < 2) { // 2 second minimum between actions
        $error = 'Please wait a moment before performing another action.';
    }

    if (empty($error)) {
        try {
            $_SESSION[$rateLimitKey] = time(); // Update timestamp

            if ($_POST['action'] === 'export_data' && isset($_POST['user_id'])) {
                $userId = (int) $_POST['user_id'];

                // Get user data
                // Avoid exporting password hashes and other sensitive internal fields.
                $stmt = $db->prepare("
                SELECT
                    id, username, email, first_name, last_name, role,
                    subscription_status, current_plan_id, subscription_end_date,
                    email_verified, admin_approved, is_active,
                    created_at, last_login, login_count, updated_at
                FROM users
                WHERE id = ?
                LIMIT 1
            ");
                $stmt->execute([$userId]);
                $user = $stmt->fetch(PDO::FETCH_ASSOC);

                if (!$user) {
                    throw new Exception('User not found');
                }

                // Check which optional tables exist
                $tableExists = [];
                $optionalTables = ['enrollments', 'progress', 'payment_transactions', 'user_activation_logs', 'sessions', 'payment_methods'];
                foreach ($optionalTables as $table) {
                    try {
                        $tableExists[$table] = function_exists('dbTableExists')
                            ? dbTableExists($db, $table)
                            : false;
                    } catch (Exception $e) {
                        $tableExists[$table] = false;
                    }
                }

                $hasColumn = function (string $table, string $column) use ($db): bool {
                    try {
                        $stmt = $db->prepare("SELECT 1 FROM INFORMATION_SCHEMA.COLUMNS WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = ? AND COLUMN_NAME = ?");
                        $stmt->execute([$table, $column]);
                        return $stmt->fetch(PDO::FETCH_ASSOC) !== false;
                    } catch (Exception $e) {
                        return false;
                    }
                };

                // Collect all user data
                $exportData = [
                    'user_profile' => $user,
                    'enrollments' => [],
                    'progress' => [],
                    'payment_transactions' => [],
                    'user_activation_logs' => [],
                    'sessions' => [],
                    'export_date' => date('Y-m-d H:i:s'),
                    'gdpr_compliance' => true,
                    'available_tables' => $tableExists
                ];

                // Get enrollments
                if ($tableExists['enrollments']) {
                    $userColumn = $hasColumn('enrollments', 'student_id') ? 'student_id' : ($hasColumn('enrollments', 'user_id') ? 'user_id' : null);
                    if ($userColumn) {
                        $stmt = $db->prepare("
                        SELECT e.*, c.title as course_title
                        FROM enrollments e
                        LEFT JOIN courses c ON e.course_id = c.id
                        WHERE e.$userColumn = ?
                        ORDER BY e.created_at DESC
                    ");
                        $stmt->execute([$userId]);
                        $exportData['enrollments'] = $stmt->fetchAll(PDO::FETCH_ASSOC);
                    }
                }

                // Get progress
                if ($tableExists['progress']) {
                    $userColumn = $hasColumn('progress', 'student_id') ? 'student_id' : ($hasColumn('progress', 'user_id') ? 'user_id' : null);
                    if ($userColumn) {
                        $stmt = $db->prepare("
                        SELECT p.*, c.title as course_title
                        FROM progress p
                        LEFT JOIN courses c ON p.course_id = c.id
                        WHERE p.$userColumn = ?
                        ORDER BY p.updated_at DESC
                    ");
                        $stmt->execute([$userId]);
                        $exportData['progress'] = $stmt->fetchAll(PDO::FETCH_ASSOC);
                    }
                }

                // Get payment transactions
                if ($tableExists['payment_transactions'] && $tableExists['payment_methods']) {
                    $stmt = $db->prepare("SELECT pt.*, pm.name as payment_method_name FROM payment_transactions pt LEFT JOIN payment_methods pm ON pt.payment_method_id = pm.id WHERE pt.user_id = ?");
                    $stmt->execute([$userId]);
                    $exportData['payment_transactions'] = $stmt->fetchAll(PDO::FETCH_ASSOC);
                } elseif ($tableExists['payment_transactions']) {
                    $stmt = $db->prepare("SELECT * FROM payment_transactions WHERE user_id = ?");
                    $stmt->execute([$userId]);
                    $exportData['payment_transactions'] = $stmt->fetchAll(PDO::FETCH_ASSOC);
                }

                // Get activation logs
                if ($tableExists['user_activation_logs']) {
                    $stmt = $db->prepare("SELECT * FROM user_activation_logs WHERE user_id = ? ORDER BY created_at DESC");
                    $stmt->execute([$userId]);
                    $exportData['user_activation_logs'] = $stmt->fetchAll(PDO::FETCH_ASSOC);
                }

                // Get session data (without sensitive session data)
                if ($tableExists['sessions']) {
                    $stmt = $db->prepare("SELECT id, user_id, ip_address, user_agent, created_at, last_activity FROM sessions WHERE user_id = ?");
                    $stmt->execute([$userId]);
                    $exportData['sessions'] = $stmt->fetchAll(PDO::FETCH_ASSOC);
                }

                // Store exports in a non-web-accessible location when possible.
                // Prefer system temp (common on shared hosting) and fall back to an app tmp directory.
                $exportsDirCandidates = [];
                $sysTempDir = (string) @sys_get_temp_dir();
                if ($sysTempDir !== '') {
                    $exportsDirCandidates[] = rtrim($sysTempDir, '/\\') . DIRECTORY_SEPARATOR . 'edubasic_gdpr_exports';
                }
                $exportsDirCandidates[] = __DIR__ . '/../tmp/gdpr_exports';

                $exportsDir = null;
                foreach ($exportsDirCandidates as $candidate) {
                    if (!is_dir($candidate)) {
                        @mkdir($candidate, 0755, true);
                    }
                    if (is_dir($candidate) && is_writable($candidate)) {
                        $exportsDir = $candidate;
                        break;
                    }
                }

                if (!$exportsDir) {
                    throw new Exception('Exports directory is not writable');
                }

                // If the export folder is under the app root, deny direct web access.
                $htaccessPath = rtrim($exportsDir, '/\\') . DIRECTORY_SEPARATOR . '.htaccess';
                if (!file_exists($htaccessPath)) {
                    @file_put_contents($htaccessPath, "Require all denied\nDeny from all\n");
                }

                $randomSuffix = bin2hex(random_bytes(8));
                $filename = 'gdpr_data_export_user_' . $userId . '_' . date('Ymd_His') . '_' . $randomSuffix . '.json';
                $filepath = rtrim($exportsDir, '/\\') . DIRECTORY_SEPARATOR . $filename;

                $payload = json_encode($exportData, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE);
                if ($payload === false) {
                    throw new Exception('Failed to encode export data');
                }

                if (file_put_contents($filepath, $payload) === false) {
                    throw new Exception('Failed to write export file');
                }

                // Log the export (store filename for download endpoint)
                $stmt = $db->prepare("INSERT INTO gdpr_requests (user_id, request_type, status, file_path, processed_by, processed_at) VALUES (?, 'export', 'completed', ?, ?, NOW())");
                $stmt->execute([$userId, $filename, $_SESSION['user_id']]);
                $requestId = (int) $db->lastInsertId();

                $downloadLink = function_exists('toAbsoluteUrl')
                    ? toCleanUrl(toAbsoluteUrl('auth/gdpr_export_download.php?request_id=' . $requestId))
                    : ('../auth/gdpr_export_download.php?request_id=' . $requestId);
                $downloadUrl = $downloadLink;

                $success = 'Data export completed. Request ID: ' . $requestId;

                // Send email notification to user
                if (function_exists('sendEmail')) {
                    $userName = trim($user['first_name'] . ' ' . $user['last_name']) ?: $user['username'];

                    $emailSubject = 'Your GDPR Data Export is Ready - ' . getAppBrandName();
                    $body = "<p>Your GDPR data export request has been processed successfully and is ready for download.</p>
                    <p><strong>Included data:</strong> profile information, course history, progress, payment records, account activity, and sessions.</p>
                    <p><strong>Completed:</strong> " . date('F j, Y \a\t g:i A') . "</p>
                    <p>You must be logged in to download your export.</p>
                    <p>For security reasons, do not share this link with others.</p>";
                    $emailMessage = function_exists('buildEmailLayout')
                        ? buildEmailLayout('GDPR Data Export', "Hello {$userName}", $body, 'Download Export', $downloadLink, '#2563eb', 'Your GDPR export is ready')
                        : $body;

                    $emailSent = sendEmail($user['email'], $emailSubject, $emailMessage);
                    if ($emailSent) {
                        $success .= ' Email notification sent to user.';
                    } else {
                        $success .= ' (Email notification failed to send - check logs)';
                    }
                }

                error_log("GDPR Data Export completed for user ID: $userId, file: $filename, request_id: $requestId");

            } elseif ($_POST['action'] === 'delete_data' && isset($_POST['user_id'])) {
                $userId = (int) $_POST['user_id'];

                // Get user info before deletion
                $stmt = $db->prepare("SELECT username, email, first_name, last_name FROM users WHERE id = ?");
                $stmt->execute([$userId]);
                $user = $stmt->fetch(PDO::FETCH_ASSOC);

                if (!$user) {
                    throw new Exception('User not found');
                }

                // Start transaction
                $db->beginTransaction();

                try {
                    // Anonymize instead of delete for audit purposes
                    $anonymizedEmail = 'deleted_' . $userId . '@anonymized.com';
                    $anonymizedName = 'Deleted User';

                    // Update user record (soft delete/anonymize).
                    // Some deployments don't have "deleted_at"/"deletion_reason" columns, so build the UPDATE dynamically.
                    $hasUserColumn = function (string $column) use ($db): bool {
                        try {
                            $stmt = $db->prepare("SELECT 1 FROM INFORMATION_SCHEMA.COLUMNS WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = 'users' AND COLUMN_NAME = ?");
                            $stmt->execute([$column]);
                            return $stmt->fetch(PDO::FETCH_ASSOC) !== false;
                        } catch (Exception $e) {
                            return false;
                        }
                    };

                    $updateFields = [
                        'email = ?',
                        "username = CONCAT('deleted_user_', id)",
                        'first_name = ?',
                        "last_name = ''",
                        "password = ''",
                        'is_active = 0',
                        'email_verified = 0'
                    ];

                    if ($hasUserColumn('admin_approved')) {
                        $updateFields[] = 'admin_approved = 0';
                    }
                    if ($hasUserColumn('can_change_email')) {
                        $updateFields[] = 'can_change_email = 0';
                    }
                    if ($hasUserColumn('can_change_password')) {
                        $updateFields[] = 'can_change_password = 0';
                    }
                    if ($hasUserColumn('subscription_status')) {
                        $updateFields[] = "subscription_status = 'none'";
                    }
                    if ($hasUserColumn('current_plan_id')) {
                        $updateFields[] = 'current_plan_id = NULL';
                    }
                    if ($hasUserColumn('subscription_end_date')) {
                        $updateFields[] = 'subscription_end_date = NULL';
                    }
                    if ($hasUserColumn('last_login')) {
                        $updateFields[] = 'last_login = NULL';
                    }
                    if ($hasUserColumn('login_count')) {
                        $updateFields[] = 'login_count = 0';
                    }
                    if ($hasUserColumn('deleted_at')) {
                        $updateFields[] = 'deleted_at = NOW()';
                    }
                    if ($hasUserColumn('deletion_reason')) {
                        $updateFields[] = "deletion_reason = 'GDPR Request'";
                    }

                    $sql = "UPDATE users SET\n                    " . implode(",\n                    ", $updateFields) . "\n                    WHERE id = ?";
                    $stmt = $db->prepare($sql);
                    $stmt->execute([$anonymizedEmail, $anonymizedName, $userId]);

                    // Delete sensitive data
                    $tablesToClean = [
                        'sessions' => 'user_id',
                        'password_resets' => 'user_id',
                        'user_activation_logs' => 'user_id'
                    ];

                    foreach ($tablesToClean as $table => $column) {
                        $tableQuoted = function_exists('quoteSqlIdentifier') ? quoteSqlIdentifier($table) : null;
                        $columnQuoted = function_exists('quoteSqlIdentifier') ? quoteSqlIdentifier($column) : null;
                        if ($tableQuoted === null || $columnQuoted === null) {
                            throw new RuntimeException('Invalid GDPR cleanup identifier');
                        }
                        $stmt = $db->prepare("DELETE FROM {$tableQuoted} WHERE {$columnQuoted} = ?");
                        $stmt->execute([$userId]);
                    }

                    // Anonymize payment data
                    $stmt = $db->prepare("UPDATE payment_transactions SET
                    payment_data = '{\"anonymized\": true, \"gdpr_deleted\": true}',
                    updated_at = NOW()
                    WHERE user_id = ?");
                    $stmt->execute([$userId]);

                    // Log the deletion
                    $stmt = $db->prepare("INSERT INTO gdpr_requests (user_id, request_type, status, processed_by, processed_at, notes) VALUES (?, 'deletion', 'completed', ?, NOW(), 'User data anonymized per GDPR request')");
                    $stmt->execute([$userId, $_SESSION['user_id']]);

                    $db->commit();
                    $success = 'User data has been anonymized per GDPR requirements.';

                    // Send email notification to user about data deletion
                    if (function_exists('sendEmail')) {
                        $userName = trim($user['first_name'] . ' ' . $user['last_name']) ?: $user['username'];

                        $emailSubject = 'GDPR Data Deletion Completed - ' . getAppBrandName();
                        $teamLabel = htmlspecialchars(function_exists('getAppTeamLabel') ? getAppTeamLabel() : 'EM Edu Platform Team', ENT_QUOTES, 'UTF-8');
                        $emailMessage = "
                    <html>
                    <head>
                        <style>
                            body { font-family: Arial, sans-serif; line-height: 1.6; color: #333; }
                            .container { max-width: 600px; margin: 0 auto; padding: 20px; }
                            .header { background: #dc3545; color: white; padding: 20px; text-align: center; }
                            .content { padding: 20px; background: #f9f9f9; }
                            .footer { padding: 20px; text-align: center; color: #666; font-size: 12px; }
                        </style>
                    </head>
                    <body>
                        <div class='container'>
                            <div class='header'>
                                <h1>GDPR Data Deletion Completed</h1>
                            </div>
                            <div class='content'>
                                <p>Dear {$userName},</p>

                                <p>Your GDPR right to erasure (right to be forgotten) request has been processed successfully.</p>

                                <p><strong>What was done:</strong></p>
                                <ul>
                                    <li>Your personal information has been anonymized</li>
                                    <li>Sensitive account data has been permanently deleted</li>
                                    <li>Payment information has been anonymized</li>
                                    <li>Your account is no longer active</li>
                                    <li>All session data has been removed</li>
                                </ul>

                                <p><strong>What was preserved:</strong></p>
                                <ul>
                                    <li>Anonymous course enrollment records (for educational statistics)</li>
                                    <li>Anonymous progress data (for platform analytics)</li>
                                    <li>Audit trail of the deletion request (for legal compliance)</li>
                                </ul>

                                <p><strong>Important Notes:</strong></p>
                                <ul>
                                    <li>You will no longer be able to access your account</li>
                                    <li>The deletion was completed on " . date('F j, Y \a\t g:i A') . "</li>
                                    <li>You may create a new account if you wish to continue using our services</li>
                                </ul>

                                <p>If you have any questions about this process or need further assistance, please contact our support team.</p>

                                <p>We thank you for being part of our educational platform and respect your privacy rights.</p>

                                <p>Best regards,<br>The {$teamLabel}</p>
                            </div>
                            <div class='footer'>
                                <p>This is an automated message confirming your GDPR data deletion request.<br>
                                If you did not request this deletion, please contact support immediately.</p>
                            </div>
                        </div>
                    </body>
                    </html>";

                        $emailSent = sendEmail($user['email'], $emailSubject, $emailMessage);
                        if ($emailSent) {
                            $success .= ' Email notification sent to user.';
                        } else {
                            $success .= ' (Email notification failed to send - check logs)';
                        }
                    }

                    error_log("GDPR Data Deletion completed for user ID: $userId");

                } catch (Exception $e) {
                    $db->rollBack();
                    throw $e;
                }

            } elseif ($_POST['action'] === 'process_manual' && isset($_POST['user_identifier']) && isset($_POST['request_type'])) {
                $identifier = trim($_POST['user_identifier']);
                $requestType = $_POST['request_type'];

                // Input validation
                if (empty($identifier)) {
                    throw new Exception('User identifier cannot be empty');
                }

                if (!in_array($requestType, ['export', 'deletion'])) {
                    throw new Exception('Invalid request type');
                }

                // Length validation
                if (strlen($identifier) > 100) {
                    throw new Exception('User identifier too long');
                }

                // Find user by ID or email
                if (is_numeric($identifier)) {
                    // Search by ID
                    $stmt = $db->prepare("SELECT id, username, email FROM users WHERE id = ?");
                    $stmt->execute([$identifier]);
                } else {
                    // Search by email or username
                    $stmt = $db->prepare("SELECT id, username, email FROM users WHERE email = ? OR username = ?");
                    $stmt->execute([$identifier, $identifier]);
                }

                $user = $stmt->fetch(PDO::FETCH_ASSOC);
                if (!$user) {
                    throw new Exception('User not found with identifier: ' . htmlspecialchars($identifier));
                }

                // Check if user already has a pending request of this type
                $stmt = $db->prepare("SELECT id FROM gdpr_requests WHERE user_id = ? AND request_type = ? AND status = 'pending'");
                $stmt->execute([$user['id'], $requestType]);
                $existingRequest = $stmt->fetch(PDO::FETCH_ASSOC);

                if ($existingRequest) {
                    throw new Exception('User already has a pending ' . $requestType . ' request');
                }

                // Create new GDPR request
                $stmt = $db->prepare("INSERT INTO gdpr_requests (user_id, request_type, status, created_at) VALUES (?, ?, 'pending', NOW())");
                $stmt->execute([$user['id'], $requestType]);

                $success = ucfirst($requestType) . ' request created for user: ' . htmlspecialchars($user['username']) . ' (' . htmlspecialchars($user['email']) . ')';

            } elseif ($_POST['action'] === 'reject_request' && isset($_POST['request_id'])) {
                $requestId = (int) $_POST['request_id'];
                $reason = trim($_POST['rejection_reason'] ?? '');

                $stmt = $db->prepare("UPDATE gdpr_requests SET status = 'rejected', processed_by = ?, processed_at = NOW(), notes = ? WHERE id = ?");
                $stmt->execute([$_SESSION['user_id'], $reason, $requestId]);

                $success = 'GDPR request rejected.';
            }

        } catch (Exception $e) {
            $rawMessage = (string) $e->getMessage();
            $error = ($e instanceof PDOException)
                ? 'Database operation failed while processing the GDPR request.'
                : ('Error: ' . $rawMessage);
            error_log("GDPR compliance error: " . $e->getMessage());

            // Additional error recovery
            if (str_contains($rawMessage, 'directory')) {
                $error .= ' Please check file permissions and contact administrator.';
            } elseif (str_contains($rawMessage, 'connection')) {
                $error .= ' Database connection issue. Please try again later.';
            }
        }
    }
}

// Get GDPR requests
try {
    $query = "SELECT g.*, u.username, u.email, u.first_name, u.last_name,
                     p.first_name as processor_first, p.last_name as processor_last
              FROM gdpr_requests g
              LEFT JOIN users u ON g.user_id = u.id
              LEFT JOIN users p ON g.processed_by = p.id
              ORDER BY g.created_at DESC";
    $stmt = $db->query($query);
    $gdprRequests = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch (Exception $e) {
    $gdprRequests = [];
}

// Get statistics
try {
    $statsQuery = "SELECT
        COUNT(*) as total_requests,
        COUNT(CASE WHEN status = 'pending' THEN 1 END) as pending_requests,
        COUNT(CASE WHEN status = 'completed' THEN 1 END) as completed_requests,
        COUNT(CASE WHEN request_type = 'export' THEN 1 END) as export_requests,
        COUNT(CASE WHEN request_type = 'deletion' THEN 1 END) as deletion_requests
        FROM gdpr_requests";
    $stmt = $db->query($statsQuery);
    $stats = $stmt->fetch(PDO::FETCH_ASSOC);
} catch (Exception $e) {
    $stats = ['total_requests' => 0, 'pending_requests' => 0, 'completed_requests' => 0, 'export_requests' => 0, 'deletion_requests' => 0];
}
?>

<div class="max-w-7xl mx-auto px-4 py-8">
    <div class="mb-8">
        <h1 class="text-3xl font-bold text-gray-800"><?php echo $pageTitle; ?></h1>
        <p class="text-gray-600 mt-2">Manage GDPR data protection requests and compliance</p>
    </div>

    <?php if ($error): ?>
        <div class="bg-red-50 text-red-700 p-4 rounded-lg mb-6 flex items-center">
            <i class="fas fa-exclamation-circle mr-2"></i>
            <?php echo htmlspecialchars($error); ?>
        </div>
    <?php endif; ?>

    <?php if ($success): ?>
        <div class="bg-green-50 text-green-700 p-4 rounded-lg mb-6 flex items-center">
            <i class="fas fa-check-circle mr-2"></i>
            <?php echo htmlspecialchars($success); ?>
            <?php if (!empty($downloadUrl)): ?>
                <a href="<?php echo htmlspecialchars($downloadUrl); ?>" class="ml-4 underline font-medium hover:text-green-800">
                    Download export
                </a>
            <?php endif; ?>
        </div>
    <?php endif; ?>

    <!-- Statistics Cards -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-5 gap-6 mb-8">
        <div class="bg-white rounded-lg shadow-md p-6">
            <div class="flex items-center">
                <div class="p-2 bg-blue-100 rounded-lg">
                    <i class="fas fa-clipboard-list text-blue-600 text-xl"></i>
                </div>
                <div class="ml-4">
                    <p class="text-sm font-medium text-gray-600">Total Requests</p>
                    <p class="text-2xl font-bold text-gray-900"><?php echo number_format($stats['total_requests']); ?>
                    </p>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-lg shadow-md p-6">
            <div class="flex items-center">
                <div class="p-2 bg-yellow-100 rounded-lg">
                    <i class="fas fa-clock text-yellow-600 text-xl"></i>
                </div>
                <div class="ml-4">
                    <p class="text-sm font-medium text-gray-600">Pending</p>
                    <p class="text-2xl font-bold text-gray-900"><?php echo number_format($stats['pending_requests']); ?>
                    </p>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-lg shadow-md p-6">
            <div class="flex items-center">
                <div class="p-2 bg-green-100 rounded-lg">
                    <i class="fas fa-check-circle text-green-600 text-xl"></i>
                </div>
                <div class="ml-4">
                    <p class="text-sm font-medium text-gray-600">Completed</p>
                    <p class="text-2xl font-bold text-gray-900">
                        <?php echo number_format($stats['completed_requests']); ?></p>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-lg shadow-md p-6">
            <div class="flex items-center">
                <div class="p-2 bg-purple-100 rounded-lg">
                    <i class="fas fa-download text-purple-600 text-xl"></i>
                </div>
                <div class="ml-4">
                    <p class="text-sm font-medium text-gray-600">Data Exports</p>
                    <p class="text-2xl font-bold text-gray-900"><?php echo number_format($stats['export_requests']); ?>
                    </p>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-lg shadow-md p-6">
            <div class="flex items-center">
                <div class="p-2 bg-red-100 rounded-lg">
                    <i class="fas fa-trash text-red-600 text-xl"></i>
                </div>
                <div class="ml-4">
                    <p class="text-sm font-medium text-gray-600">Data Deletions</p>
                    <p class="text-2xl font-bold text-gray-900">
                        <?php echo number_format($stats['deletion_requests']); ?></p>
                </div>
            </div>
        </div>
    </div>

    <!-- Manual Request Processing -->
    <div class="bg-white rounded-lg shadow-md p-6 mb-6">
        <h2 class="text-xl font-semibold text-gray-800 mb-4">Process GDPR Request</h2>
        <form method="post" class="grid grid-cols-1 md:grid-cols-3 gap-4">
            <?php echo csrfTokenField(); ?>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">User ID or Email</label>
                <input type="text" name="user_identifier" required
                    class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-blue-500 focus:border-blue-500"
                    placeholder="Enter user ID or email">
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">Request Type</label>
                <select name="request_type" required
                    class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-blue-500 focus:border-blue-500">
                    <option value="export">Data Export</option>
                    <option value="deletion">Data Deletion</option>
                </select>
            </div>

            <div class="flex items-end">
                <button type="submit" name="action" value="process_manual"
                    class="w-full bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-lg font-medium transition-colors duration-200">
                    <i class="fas fa-cog mr-2"></i>Process Request
                </button>
            </div>
        </form>
    </div>

    <!-- GDPR Requests Table -->
    <div class="bg-white rounded-lg shadow-md overflow-hidden">
        <div class="px-6 py-4 border-b border-gray-200">
            <h2 class="text-xl font-semibold text-gray-800">GDPR Requests</h2>
        </div>
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-200">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">User
                        </th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                            Request Type</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                            Status</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                            Requested</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                            Processed</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                            Actions</th>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y divide-gray-200">
                    <?php foreach ($gdprRequests as $request): ?>
                        <tr>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <div class="text-sm font-medium text-gray-900">
                                    <?php echo htmlspecialchars(($request['first_name'] ?? '') . ' ' . ($request['last_name'] ?? '')); ?>
                                </div>
                                <div class="text-sm text-gray-500">
                                    <?php echo htmlspecialchars($request['email'] ?? ''); ?>
                                    <br><small>ID: <?php echo $request['user_id']; ?></small>
                                </div>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <span
                                    class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium
                                <?php echo $request['request_type'] === 'export' ? 'bg-purple-100 text-purple-800' : 'bg-red-100 text-red-800'; ?>">
                                    <i
                                        class="fas fa-<?php echo $request['request_type'] === 'export' ? 'download' : 'trash'; ?> mr-1"></i>
                                    <?php echo ucfirst($request['request_type']); ?>
                                </span>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <?php
                                $statusColors = [
                                    'pending' => 'bg-yellow-100 text-yellow-800',
                                    'processing' => 'bg-blue-100 text-blue-800',
                                    'completed' => 'bg-green-100 text-green-800',
                                    'rejected' => 'bg-red-100 text-red-800'
                                ];
                                $statusColor = $statusColors[$request['status']] ?? 'bg-gray-100 text-gray-800';
                                ?>
                                <span
                                    class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium <?php echo $statusColor; ?>">
                                    <?php echo ucfirst($request['status']); ?>
                                </span>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                <?php echo date('M j, Y H:i', strtotime($request['created_at'])); ?>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                <?php if ($request['processed_at']): ?>
                                    <?php echo date('M j, Y H:i', strtotime($request['processed_at'])); ?>
                                    <br><small>By:
                                        <?php echo htmlspecialchars(($request['processor_first'] ?? '') . ' ' . ($request['processor_last'] ?? '')); ?></small>
                                <?php else: ?>
                                    <span class="text-gray-400">Not processed</span>
                                <?php endif; ?>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                                <?php if ($request['status'] === 'pending'): ?>
                                    <div class="flex space-x-2">
                                        <form method="post" class="inline">
                                            <?php echo csrfTokenField(); ?>
                                            <input type="hidden" name="action" value="export_data">
                                            <input type="hidden" name="user_id" value="<?php echo $request['user_id']; ?>">
                                            <button type="submit" onclick="return confirm('Export all user data?')"
                                                class="text-purple-600 hover:text-purple-900">
                                                <i class="fas fa-download"></i> Export
                                            </button>
                                        </form>

                                        <form method="post" class="inline">
                                            <?php echo csrfTokenField(); ?>
                                            <input type="hidden" name="action" value="delete_data">
                                            <input type="hidden" name="user_id" value="<?php echo $request['user_id']; ?>">
                                            <button type="submit"
                                                onclick="return confirm('This will anonymize user data. Continue?')"
                                                class="text-red-600 hover:text-red-900">
                                                <i class="fas fa-trash"></i> Delete
                                            </button>
                                        </form>

                                        <button onclick="rejectRequest(<?php echo $request['id']; ?>)"
                                            class="text-gray-600 hover:text-gray-900">
                                            <i class="fas fa-times"></i> Reject
                                        </button>
                                    </div>
                                <?php elseif ($request['status'] === 'completed' && $request['file_path']): ?>
                                    <a href="../auth/gdpr_export_download.php?request_id=<?php echo (int) $request['id']; ?>"
                                        class="text-blue-600 hover:text-blue-900">
                                        <i class="fas fa-file-download"></i> Download
                                    </a>
                                <?php else: ?>
                                    <span class="text-gray-400"><?php echo ucfirst($request['status']); ?></span>
                                <?php endif; ?>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
        <?php if (empty($gdprRequests)): ?>
            <div class="px-6 py-4 text-center text-gray-500">
                No GDPR requests found.
            </div>
        <?php endif; ?>
    </div>
</div>

<!-- Reject Request Modal -->
<div id="rejectModal" class="fixed inset-0 bg-gray-600 bg-opacity-50 overflow-y-auto h-full w-full hidden z-50">
    <div class="relative top-20 mx-auto p-5 border w-96 shadow-lg rounded-md bg-white">
        <div class="mt-3">
            <div class="flex items-center justify-between mb-4">
                <h3 class="text-lg font-medium text-gray-900">Reject GDPR Request</h3>
                <button onclick="closeModal('rejectModal')" class="text-gray-400 hover:text-gray-600">
                    <i class="fas fa-times"></i>
                </button>
            </div>
            <form method="post" id="rejectForm">
                <?php echo csrfTokenField(); ?>
                <input type="hidden" name="action" value="reject_request">
                <input type="hidden" name="request_id" id="rejectRequestId">

                <div class="mb-4">
                    <label class="block text-sm font-medium text-gray-700">Reason for Rejection</label>
                    <textarea name="rejection_reason" id="rejectionReason" rows="4" required
                        class="mt-1 block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500"
                        placeholder="Please provide a reason for rejecting this request..."></textarea>
                </div>

                <div class="flex justify-end space-x-3">
                    <button type="button" onclick="closeModal('rejectModal')"
                        class="px-4 py-2 border border-gray-300 rounded-md text-gray-700 hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500">
                        Cancel
                    </button>
                    <button type="submit"
                        class="px-4 py-2 bg-red-600 border border-transparent rounded-md text-white hover:bg-red-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-red-500">
                        Reject Request
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
    function rejectRequest(requestId) {
        document.getElementById('rejectRequestId').value = requestId;
        document.getElementById('rejectionReason').value = '';
        document.getElementById('rejectModal').classList.remove('hidden');
    }

    function closeModal(modalId) {
        document.getElementById(modalId).classList.add('hidden');
    }

    // Close modal when clicking outside
    document.getElementById('rejectModal').addEventListener('click', function (e) {
        if (e.target === this) {
            closeModal('rejectModal');
        }
    });
</script>

<?php require_once '../includes/footer.php'; ?>
