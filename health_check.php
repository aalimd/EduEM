<?php
/** @note PHP 8.4+ runtime target (EduBasic modernization) */
/**
 * System Health Check
 * Verify application readiness on any environment (local or Hostinger)
 * 
 * Usage: Navigate to /health_check.php in browser or run via CLI
 * 
 * @version 1.0.0
 */

// Don't use bootstrap to avoid errors if something is broken
require_once __DIR__ . '/config/env.php';
require_once __DIR__ . '/includes/system_settings.php';
require_once __DIR__ . '/includes/health_auth.php';
require_once __DIR__ . '/includes/hostinger_compatibility.php';
require_once __DIR__ . '/includes/asset_helpers.php';

// Set content type based on request
$isApi = isset($_GET['format']) && $_GET['format'] === 'json';
$isCli = PHP_SAPI === 'cli';

// Restrict web access to authenticated admins or token-based checks.
if (!$isCli) {
    header('X-Robots-Tag: noindex, nofollow');
    header('Cache-Control: no-store, no-cache, must-revalidate, max-age=0');
    header('Pragma: no-cache');

    $configuredToken = (string) EnvLoader::get('HEALTH_CHECK_TOKEN', '');
    $tokenCheck = validateHealthRequestToken(
        $configuredToken,
        ['HTTP_X_HEALTH_CHECK_TOKEN', 'HTTP_X_HEALTH_TOKEN']
    );
    $hasValidToken = (bool) ($tokenCheck['valid'] ?? false);

    if (!empty($tokenCheck['query_token_supplied'])) {
        http_response_code(400);
        if ($isApi) {
            header('Content-Type: application/json; charset=utf-8');
            echo json_encode([
                'status' => 'bad_request',
                'message' => 'Health tokens must be supplied in headers, not the query string.'
            ], JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);
        } else {
            header('Content-Type: text/plain; charset=utf-8');
            echo '400 Bad Request: Health tokens must be supplied in headers, not the query string.';
        }
        exit;
    }

    $isAdminSession = false;
    if (!$hasValidToken) {
        try {
            require_once __DIR__ . '/includes/session_manager.php';
            SessionManager::initialize();
            $isAdminSession = !empty($_SESSION['user_id']) && (($_SESSION['role'] ?? '') === 'admin');
        } catch (Throwable $e) {
            error_log('health_check auth initialization error: ' . $e->getMessage());
        }
    }

    if (!$hasValidToken && !$isAdminSession) {
        http_response_code(403);
        if ($isApi) {
            header('Content-Type: application/json; charset=utf-8');
            echo json_encode([
                'status' => 'forbidden',
                'message' => 'Authentication required for health checks.'
            ], JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);
        } else {
            header('Content-Type: text/plain; charset=utf-8');
            echo "403 Forbidden: Authentication required for health checks.";
        }
        exit;
    }
}

if ($isApi || $isCli) {
    header('Content-Type: application/json; charset=utf-8');
}

// Initialize checks array
$checks = [];
$startTime = microtime(true);

// ============================================================
// 1. PHP Version Check
// ============================================================
require_once __DIR__ . '/includes/php_requirements.php';
$checks['php_version'] = [
    'name' => 'PHP Version',
    'name_ar' => 'PHP Version',
    'required' => EDUBASIC_MIN_PHP,
    'current' => PHP_VERSION,
    'passed' => edubasic_php_version_ok()
];

// ============================================================
// 2. Required PHP Extensions
// ============================================================
$requiredExtensions = edubasic_required_extensions();

foreach ($requiredExtensions as $ext => $name) {
    $checks["ext_$ext"] = [
        'name' => $name,
        'name_ar' => $name,
        'passed' => extension_loaded($ext),
        'current' => extension_loaded($ext) ? 'Installed' : 'Missing'
    ];
}

// ============================================================
// 3. Environment Detection
// ============================================================
$isLocal = EnvLoader::isLocal();
$isHostinger = EnvLoader::isHostinger();
$envName = $isLocal ? 'Local (XAMPP)' : ($isHostinger ? 'Hostinger' : 'Production');

$checks['environment'] = [
    'name' => 'Environment Detection',
    'name_ar' => 'Environment Detection',
    'current' => $envName,
    'passed' => true,
    'details' => [
        'is_local' => $isLocal,
        'is_hostinger' => $isHostinger,
        'app_env' => EnvLoader::get('APP_ENV', 'not set'),
        'hostinger_mode' => EnvLoader::get('HOSTINGER_MODE', 'auto')
    ]
];

// ============================================================
// 4. Configuration Files
// ============================================================
$checks['env_file'] = [
    'name' => '.env Configuration File',
    'name_ar' => '.env Configuration File',
    'passed' => file_exists(__DIR__ . '/.env'),
    'current' => file_exists(__DIR__ . '/.env') ? 'Exists' : 'Missing'
];

$checks['htaccess'] = [
    'name' => '.htaccess File',
    'name_ar' => '.htaccess File',
    'passed' => file_exists(__DIR__ . '/.htaccess'),
    'current' => file_exists(__DIR__ . '/.htaccess') ? 'Exists' : 'Missing'
];

// ============================================================
// 5. APP_URL Configuration
// ============================================================
$appUrl = EnvLoader::get('APP_URL', '');
$checks['app_url'] = [
    'name' => 'APP_URL Configuration',
    'name_ar' => 'APP_URL Configuration',
    'current' => $appUrl ?: 'NOT SET',
    'passed' => !empty($appUrl),
    'warning' => empty($appUrl) ? 'APP_URL should be set in .env for reliable operation' : null
];

// ============================================================
// 6. Base Path Detection
// ============================================================
if (file_exists(__DIR__ . '/includes/base_path.php')) {
    require_once __DIR__ . '/includes/base_path.php';
    $basePath = getBasePath();
    $baseUrl = getBaseUrl();
} else {
    $basePath = '/';
    $baseUrl = 'N/A';
}

$checks['base_path'] = [
    'name' => 'Base Path Detection',
    'name_ar' => 'Base Path Detection',
    'current' => $basePath,
    'base_url' => $baseUrl,
    'passed' => true
];

// ============================================================
// 7. Database Connection
// ============================================================
try {
    require_once __DIR__ . '/config/db.php';
    $db = getDB();

    if ($db) {
        // Test a simple query
        $stmt = $db->query("SELECT 1 as test");
        $result = $stmt->fetch();

        // Never surface DB host/name/user in health output (web or CLI JSON).
        // Connectivity status only — credentials live exclusively in .env.
        $checks['database'] = [
            'name' => 'Database Connection',
            'name_ar' => 'Database Connection',
            'passed' => true,
            'current' => 'Connected',
            'details' => [
                'credentials_source' => '.env',
                'configured' => true,
            ],
        ];
    } else {
        throw new Exception('Database connection returned null');
    }
} catch (Exception $e) {
    $err = 'Connection failed';
    if (EnvLoader::isDebug()) {
        $err = class_exists(\EduBasic\Security\Secrets::class)
            ? \EduBasic\Security\Secrets::redact($e->getMessage())
            : 'Connection failed (debug)';
    }
    $checks['database'] = [
        'name' => 'Database Connection',
        'name_ar' => 'Database Connection',
        'passed' => false,
        'current' => 'Failed',
        'error' => $err,
    ];
}

// ============================================================
// 8. Writable Directories
// ============================================================
$writableDirs = [
    'tmp' => 'Temporary Files',
    'tmp/sessions' => 'Session Storage',
    'logs' => 'Log Files',
    'uploads' => 'User Uploads',
    'backups' => 'Database Backups'
];

foreach ($writableDirs as $dir => $name) {
    $path = __DIR__ . '/' . $dir;
    $exists = is_dir($path);
    $writable = $exists && is_writable($path);

    $checks["dir_$dir"] = [
        'name' => "Directory: /$dir",
        'name_ar' => "Directory: /$dir",
        'passed' => $writable,
        'current' => !$exists ? 'Missing' : ($writable ? 'Writable' : 'Not Writable'),
        'path' => $path
    ];
}

// ============================================================
// 9. Email Configuration
// ============================================================
// Never surface mail keys/passwords; only configuration status.
$mailHost = EnvLoader::get('MAIL_HOST', '');
$mailUser = EnvLoader::get('MAIL_USERNAME', '');
$mailPass = EnvLoader::get('MAIL_PASSWORD', '');
$mailMailer = strtolower(trim((string) EnvLoader::get('MAIL_MAILER', 'mail')));
$resendReady = trim((string) EnvLoader::get('RESEND_API_KEY', '')) !== '';
$sndrReady = trim((string) EnvLoader::get('SNDR_API_KEY', '')) !== '';
$zeptoReady = trim((string) EnvLoader::get('ZEPTOMAIL_API_KEY', '')) !== ''
    || (stripos((string) $mailHost, 'zeptomail') !== false && trim((string) $mailPass) !== '');
$smtpReady = $mailHost !== '' && $mailUser !== '' && $mailPass !== ''
    && stripos((string) $mailHost, 'zeptomail') === false;
// Resend key alone is enough (SMTP bootstrap uses RESEND_API_KEY).
$mailConfigured = $resendReady || $sndrReady || $zeptoReady || $smtpReady || $mailMailer === 'mail';
$parts = [];
if ($resendReady) {
    $parts[] = 'Resend';
}
if ($sndrReady) {
    $parts[] = 'SNDR';
}
if ($zeptoReady) {
    $parts[] = 'ZeptoMail';
}
if ($smtpReady && !$resendReady) {
    $parts[] = 'SMTP';
}
if ($parts === [] && $mailMailer === 'mail') {
    $parts[] = 'PHP mail()';
}
$failover = count($parts) > 1 ? ' (auto-failover)' : '';
$mailCurrent = $parts !== []
    ? ('Configured: ' . implode(' + ', $parts) . $failover . ' via .env')
    : 'Incomplete in .env (set RESEND_API_KEY and/or SNDR_API_KEY / ZEPTOMAIL_API_KEY)';

$checks['email_config'] = [
    'name' => 'Email Configuration',
    'name_ar' => 'Email Configuration',
    'passed' => $mailConfigured && ($resendReady || $sndrReady || $zeptoReady || $smtpReady || $mailMailer === 'mail'),
    'current' => $mailCurrent,
    'mailer' => $mailMailer,
    // Boolean flags only — never expose key values
    'resend_key_set' => $resendReady,
    'sndr_key_set' => $sndrReady,
    'zeptomail_key_set' => $zeptoReady,
];

// ============================================================
// 10. Security Settings
// ============================================================
$csrfSecret = EnvLoader::get('CSRF_SECRET', '');
$appDebug = EnvLoader::get('APP_DEBUG', 'false');

$checks['security'] = [
    'name' => 'Security Configuration',
    'name_ar' => 'Security Configuration',
    'passed' => true,
    'details' => [
        'csrf_secret_set' => !empty($csrfSecret) && $csrfSecret !== 'local_dev_change_me',
        'debug_mode' => $appDebug === 'true' ? 'Enabled (Development)' : 'Disabled (Production)',
        'https' => (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') ? 'Active' : 'Inactive'
    ],
    'warnings' => []
];

if (empty($csrfSecret) || $csrfSecret === 'local_dev_change_me') {
    $checks['security']['warnings'][] = 'CSRF_SECRET should be set to a unique random string in production';
}

if ($appDebug === 'true' && !$isLocal) {
    $checks['security']['warnings'][] = 'APP_DEBUG should be false in production';
}

// ============================================================
// Summary
// ============================================================
$totalChecks = count($checks);
$passedChecks = count(array_filter($checks, fn($c) => $c['passed'] ?? false));
$failedChecks = $totalChecks - $passedChecks;
$allPassed = $failedChecks === 0;

$executionTime = round((microtime(true) - $startTime) * 1000, 2);

$result = [
    'status' => $allPassed ? 'healthy' : 'issues_found',
    'status_ar' => $allPassed ? 'Healthy' : 'Issues Found',
    'summary' => [
        'total' => $totalChecks,
        'passed' => $passedChecks,
        'failed' => $failedChecks
    ],
    'environment' => $envName,
    'timestamp' => date('Y-m-d H:i:s'),
    'execution_time_ms' => $executionTime,
    'checks' => $checks
];

// ============================================================
// Output
// ============================================================
if ($isApi || $isCli) {
    echo json_encode($result, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);
    exit;
}

// HTML Output for browser
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo htmlspecialchars(getAppPageTitle('System Health Check'), ENT_QUOTES); ?></title>
    <?php if (function_exists('renderFaviconTags')) { renderFaviconTags(); } ?>

    <?php
    $assetBasePath = function_exists('getAppBasePath') && getAppBasePath() !== ''
        ? getAppBasePath()
        : '/';
    ?>
    <link rel="stylesheet" href="<?php echo htmlspecialchars(asset_url('assets/css/site-fonts.css', $assetBasePath), ENT_QUOTES); ?>">
    <style>
        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        body {
            font-family: 'Cairo', sans-serif;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            padding: 20px;
        }

        .container {
            max-width: 900px;
            margin: 0 auto;
        }

        .card {
            background: white;
            border-radius: 16px;
            box-shadow: 0 10px 40px rgba(0, 0, 0, 0.2);
            overflow: hidden;
            margin-bottom: 20px;
        }

        .header {
            background: linear-gradient(135deg, #1e293b 0%, #334155 100%);
            color: white;
            padding: 30px;
            text-align: center;
        }

        .header h1 {
            font-size: 28px;
            margin-bottom: 10px;
        }

        .status-badge {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 10px 20px;
            border-radius: 50px;
            font-weight: 600;
            font-size: 18px;
            margin-top: 15px;
        }

        .status-healthy {
            background: #10b981;
            color: white;
        }

        .status-issues {
            background: #ef4444;
            color: white;
        }

        .summary {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 15px;
            padding: 20px;
            background: #f8fafc;
        }

        .summary-item {
            text-align: center;
            padding: 15px;
            background: white;
            border-radius: 12px;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.05);
        }

        .summary-number {
            font-size: 32px;
            font-weight: 700;
        }

        .summary-label {
            color: #64748b;
            font-size: 14px;
        }

        .checks {
            padding: 20px;
        }

        .check-item {
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 15px;
            border-bottom: 1px solid #e2e8f0;
        }

        .check-item:last-child {
            border-bottom: none;
        }

        .check-name {
            font-weight: 600;
            color: #1e293b;
        }

        .check-value {
            color: #64748b;
            font-size: 14px;
        }

        .check-status {
            width: 28px;
            height: 28px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 14px;
            color: white;
        }

        .status-pass {
            background: #10b981;
        }

        .status-fail {
            background: #ef4444;
        }

        .info-bar {
            display: flex;
            justify-content: space-between;
            padding: 15px 20px;
            background: #f1f5f9;
            font-size: 13px;
            color: #64748b;
        }

        .btn {
            display: inline-block;
            padding: 12px 24px;
            background: #3b82f6;
            color: white;
            text-decoration: none;
            border-radius: 8px;
            font-weight: 600;
            margin: 10px 5px;
        }

        .btn:hover {
            background: #2563eb;
        }

        .btn-secondary {
            background: #64748b;
        }

        .btn-secondary:hover {
            background: #475569;
        }

        @media (max-width: 600px) {
            .summary {
                grid-template-columns: 1fr;
            }

            .check-item {
                flex-wrap: wrap;
                gap: 10px;
            }
        }
    </style>
</head>

<body>
    <div class="container">
        <div class="card">
            <div class="header">
                <h1>🏥 System Health Check</h1>
                <p><?php echo htmlspecialchars(getAppBrandName(), ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8'); ?> Health Check</p>
                <div class="status-badge <?php echo $allPassed ? 'status-healthy' : 'status-issues'; ?>">
                    <?php echo $allPassed ? '✓ System Healthy' : '⚠ Issues Found'; ?>
                </div>
            </div>

            <div class="summary">
                <div class="summary-item">
                    <div class="summary-number" style="color: #3b82f6;">
                        <?php echo $totalChecks; ?>
                    </div>
                    <div class="summary-label">Total Checks</div>
                </div>
                <div class="summary-item">
                    <div class="summary-number" style="color: #10b981;">
                        <?php echo $passedChecks; ?>
                    </div>
                    <div class="summary-label">Passed</div>
                </div>
                <div class="summary-item">
                    <div class="summary-number" style="color: #ef4444;">
                        <?php echo $failedChecks; ?>
                    </div>
                    <div class="summary-label">Failed</div>
                </div>
            </div>

            <div class="checks">
                <?php foreach ($checks as $key => $check): ?>
                    <div class="check-item">
                        <div>
                            <div class="check-name">
                                <?php echo htmlspecialchars($check['name_ar'] ?? $check['name'], ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8'); ?>
                            </div>
                            <div class="check-value">
                                <?php echo htmlspecialchars($check['current'] ?? '', ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8'); ?>
                            </div>
                        </div>
                        <div class="check-status <?php echo $check['passed'] ? 'status-pass' : 'status-fail'; ?>">
                            <?php echo $check['passed'] ? '✓' : '✗'; ?>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>

            <div class="info-bar">
                <span>Environment:
                    <?php echo htmlspecialchars($envName, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8'); ?>
                </span>
                <span>Execution Time:
                    <?php echo $executionTime; ?>ms
                </span>
                <span>
                    <?php echo date('Y-m-d H:i:s'); ?>
                </span>
            </div>
        </div>

        <div style="text-align: center;">
            <a href="?format=json" class="btn btn-secondary">📄 JSON Format</a>
            <a href="auth/login.php" class="btn">🔐 Login</a>
            <a href="index.php" class="btn">🏠 Home</a>
        </div>
    </div>
</body>

</html>
