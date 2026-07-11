<?php
/** @note PHP 8.4+ runtime target (EduBasic modernization) */
/**
 * EM Edu Platform - Professional Installation Wizard
 * 
 * A comprehensive, secure installation wizard with:
 * - System requirements checking
 * - Database configuration
 * - Email (SMTP) configuration
 * - Admin account setup
 * - Security measures (CSRF, rate limiting)
 * 
 * @version 2.0.0
 * @author EM Edu Platform Team
 */

session_start();
error_reporting(0);
ini_set('display_errors', 0);

// ============================================================================
// CONSTANTS & CONFIGURATION
// ============================================================================
define('ROOT_DIR', dirname(__DIR__));
define('ENV_FILE', ROOT_DIR . '/.env');
define('LOCK_FILE', __DIR__ . '/.installed');

// ============================================================================
// SECURITY - Generate CSRF Token
// ============================================================================
if (empty($_SESSION['install_csrf'])) {
    $_SESSION['install_csrf'] = bin2hex(random_bytes(32));
}
$csrfToken = $_SESSION['install_csrf'];

// ============================================================================
// INSTALLATION LOCK CHECK
// ============================================================================
$isInstalled = file_exists(LOCK_FILE) || (file_exists(ENV_FILE) && filesize(ENV_FILE) > 100);

// When already installed, do not serve the installer UI over the web.
// (CLI reinstall is intentional ops; web reinstall is a common attack surface.)
if ($isInstalled && PHP_SAPI !== 'cli') {
    http_response_code(403);
    header('Content-Type: text/plain; charset=utf-8');
    header('X-Robots-Tag: noindex, nofollow');
    header('Cache-Control: no-store, no-cache, must-revalidate, max-age=0');
    header('X-Content-Type-Options: nosniff');
    exit("403 Forbidden: Installer is disabled because the system is already installed.\n");
}

// ============================================================================
// SYSTEM REQUIREMENTS CHECK
// ============================================================================
require_once __DIR__ . '/../includes/php_requirements.php';
$phpVersion = PHP_VERSION;
$requirements = [
    'php_version' => [
        'name' => 'PHP Version ≥ ' . EDUBASIC_RECOMMENDED_PHP,
        'name_ar' => 'PHP Version ≥ ' . EDUBASIC_RECOMMENDED_PHP,
        'passed' => edubasic_php_version_ok($phpVersion),
        'current' => $phpVersion,
        'required' => EDUBASIC_MIN_PHP
    ],
    'pdo' => [
        'name' => 'PDO Extension',
        'name_ar' => 'PDO Extension',
        'passed' => extension_loaded('pdo'),
        'current' => extension_loaded('pdo') ? 'Installed' : 'Not Installed',
        'required' => 'Required'
    ],
    'pdo_mysql' => [
        'name' => 'PDO MySQL Driver',
        'name_ar' => 'PDO MySQL Driver',
        'passed' => extension_loaded('pdo_mysql'),
        'current' => extension_loaded('pdo_mysql') ? 'Installed' : 'Not Installed',
        'required' => 'Required'
    ],
    'mbstring' => [
        'name' => 'Mbstring Extension',
        'name_ar' => 'Mbstring Extension',
        'passed' => extension_loaded('mbstring'),
        'current' => extension_loaded('mbstring') ? 'Installed' : 'Not Installed',
        'required' => 'Required'
    ],
    'json' => [
        'name' => 'JSON Extension',
        'name_ar' => 'JSON Extension',
        'passed' => extension_loaded('json'),
        'current' => extension_loaded('json') ? 'Installed' : 'Not Installed',
        'required' => 'Required'
    ],
    'openssl' => [
        'name' => 'OpenSSL Extension',
        'name_ar' => 'OpenSSL Extension',
        'passed' => extension_loaded('openssl'),
        'current' => extension_loaded('openssl') ? 'Installed' : 'Not Installed',
        'required' => 'Recommended'
    ],
    'writable_root' => [
        'name' => 'Root Directory Writable',
        'name_ar' => 'Root Directory Writable',
        'passed' => is_writable(ROOT_DIR),
        'current' => is_writable(ROOT_DIR) ? 'Writable' : 'Not Writable',
        'required' => 'Required'
    ],
    'writable_install' => [
        'name' => 'Install Directory Writable',
        'name_ar' => 'Install Directory Writable',
        'passed' => is_writable(__DIR__),
        'current' => is_writable(__DIR__) ? 'Writable' : 'Not Writable',
        'required' => 'Required'
    ]
];

// Check if all required requirements pass
$allRequirementsPassed = true;
foreach ($requirements as $req) {
    if ($req['required'] === 'Required' && !$req['passed']) {
        $allRequirementsPassed = false;
        break;
    }
}
?>
<!DOCTYPE html>
<html lang="en" dir="ltr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="robots" content="noindex, nofollow">
    <title>EM Edu Platform Installer</title>

    <!-- Local fonts and icons -->
    <link rel="stylesheet" href="../assets/css/site-fonts.css">
    <link rel="stylesheet" href="../assets/vendor/fontawesome/css/all.min.css">

    <!-- Styles -->
    <link rel="stylesheet" href="style.css">

    <style>
        /* RTL & Arabic Font Support */
        body {
            font-family: 'Cairo', 'Inter', -apple-system, BlinkMacSystemFont, sans-serif;
        }

        /* Step Content Animation */
        .step-content {
            display: none;
            opacity: 0;
            transform: translateY(20px);
        }

        .step-content.active {
            display: block;
            animation: slideIn 0.4s ease forwards;
        }

        @keyframes slideIn {
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        /* Loading Overlay */
        .loading-overlay {
            position: fixed;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(5px);
            z-index: 9999;
            display: none;
            align-items: center;
            justify-content: center;
            flex-direction: column;
        }

        .loading-overlay.show {
            display: flex;
        }

        .spinner {
            width: 50px;
            height: 50px;
            border: 4px solid #e2e8f0;
            border-top-color: #2563eb;
            border-radius: 50%;
            animation: spin 1s linear infinite;
        }

        @keyframes spin {
            to {
                transform: rotate(360deg);
            }
        }

        .loading-text {
            margin-top: 20px;
            font-weight: 600;
            color: #2563eb;
            font-size: 16px;
        }

        /* Progress Bar */
        .progress-bar {
            width: 100%;
            max-width: 300px;
            height: 6px;
            background: #e2e8f0;
            border-radius: 3px;
            margin-top: 15px;
            overflow: hidden;
        }

        .progress-bar-fill {
            height: 100%;
            background: linear-gradient(90deg, #2563eb, #3b82f6);
            border-radius: 3px;
            width: 0%;
            transition: width 0.3s ease;
        }

        /* Console Log */
        .log-console {
            background: #1e293b;
            color: #10b981;
            padding: 15px;
            border-radius: 8px;
            font-family: 'Courier New', monospace;
            font-size: 12px;
            max-height: 200px;
            overflow-y: auto;
            margin-top: 15px;
            display: none;
            text-align: left;
            direction: ltr;
        }

        .log-console.show {
            display: block;
        }

        .log-entry {
            padding: 2px 0;
        }

        .log-entry.error {
            color: #f87171;
        }

        .log-entry.success {
            color: #10b981;
        }

        .log-entry.warning {
            color: #fbbf24;
        }

        /* Already Installed Message */
        .installed-message {
            text-align: center;
            padding: 40px 20px;
        }

        .installed-icon {
            font-size: 80px;
            color: #10b981;
            margin-bottom: 20px;
        }

        /* Skip Button */
        .btn-skip {
            background: transparent;
            color: #64748b;
            border: 1px solid #e2e8f0;
        }

        .btn-skip:hover {
            background: #f1f5f9;
            color: #475569;
        }

        /* Email Test Button */
        .btn-test {
            background: #f59e0b;
            color: white;
        }

        .btn-test:hover {
            background: #d97706;
        }

        /* Form Row */
        .form-row {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 15px;
        }

        @media (max-width: 600px) {
            .form-row {
                grid-template-columns: 1fr;
            }
        }

        /* Button Group */
        .btn-group {
            display: flex;
            gap: 10px;
            margin-top: 20px;
        }

        .btn-group .btn {
            flex: 1;
        }

        /* Divider */
        .divider {
            border-top: 1px solid #e2e8f0;
            margin: 25px 0;
        }

        /* Section Title */
        .section-title {
            font-size: 16px;
            font-weight: 600;
            color: #374151;
            margin-bottom: 15px;
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .section-title i {
            color: #2563eb;
        }

        /* Checkbox Style */
        .checkbox-wrapper {
            display: flex;
            align-items: center;
            gap: 10px;
            padding: 12px;
            background: #f8fafc;
            border-radius: 8px;
            cursor: pointer;
        }

        .checkbox-wrapper input[type="checkbox"] {
            width: 18px;
            height: 18px;
            accent-color: #2563eb;
        }

        .checkbox-wrapper label {
            cursor: pointer;
            font-weight: 500;
        }

        /* Security Badge */
        .security-badge {
            display: inline-flex;
            align-items: center;
            gap: 5px;
            background: #dcfce7;
            color: #166534;
            padding: 4px 10px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: 500;
        }
    </style>
</head>

<body>
    <!-- Loading Overlay -->
    <div class="loading-overlay" id="loader">
        <div class="spinner"></div>
        <div class="loading-text" id="loader-text">Processing...</div>
        <div class="progress-bar" id="progress-bar">
            <div class="progress-bar-fill" id="progress-fill"></div>
        </div>
    </div>

    <div class="installer-container">
        <!-- Header -->
        <div class="header">
            <h1><i class="fas fa-graduation-cap"></i> EM Edu Platform</h1>
            <p>Professional Installation Wizard</p>
            <div class="security-badge">
                <i class="fas fa-shield-alt"></i>
                Protected by CSRF
            </div>
        </div>

        <div class="content">
            <?php if ($isInstalled): ?>
                <!-- Already Installed -->
                <div class="installed-message">
                    <div class="installed-icon">
                        <i class="fas fa-check-circle"></i>
                    </div>
                    <h2>System Already Installed</h2>
                    <p style="color: #64748b; margin: 15px 0;">
                        The platform is already installed. To reinstall, delete the following files:
                    </p>
                    <div style="background: #fef3c7; padding: 15px; border-radius: 8px; text-align: right; margin: 20px 0;">
                        <code style="display: block; direction: ltr;">.env</code>
                        <code style="display: block; direction: ltr;">install/.installed</code>
                    </div>
                    <div class="btn-group" style="justify-content: center;">
                        <a href="../auth/login.php" class="btn" style="max-width: 200px;">
                            <i class="fas fa-sign-in-alt"></i>
                            Login
                        </a>
                        <a href="../" class="btn btn-secondary" style="max-width: 200px;">
                            <i class="fas fa-home"></i>
                            Home
                        </a>
                    </div>
                </div>
            <?php else: ?>
                <!-- Steps Indicator -->
                <div class="steps">
                    <div class="step active" id="dot-1" title="System Check">1</div>
                    <div class="step" id="dot-2" title="Database">2</div>
                    <div class="step" id="dot-3" title="Import Data">3</div>
                    <div class="step" id="dot-4" title="Email">4</div>
                    <div class="step" id="dot-5" title="Admin Setup">5</div>
                </div>

                <!-- Message Box -->
                <div id="msg-box"></div>

                <!-- ============================================================ -->
                <!-- STEP 1: System Requirements Check -->
                <!-- ============================================================ -->
                <div class="step-content active" id="step-1">
                    <h2><i class="fas fa-server"></i> System Requirements Check</h2>

                    <div class="form-group">
                        <?php foreach ($requirements as $key => $req): ?>
                            <div class="req-item">
                                <span>
                                    <?php echo htmlspecialchars($req['name_ar'], ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8'); ?>
                                    <small style="color: #94a3b8; display: block; font-size: 11px;">
                                        <?php echo htmlspecialchars($req['current'], ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8'); ?>
                                    </small>
                                </span>
                                <span class="<?php echo $req['passed'] ? 'status-ok' : 'status-fail'; ?>">
                                    <i class="fas fa-<?php echo $req['passed'] ? 'check-circle' : 'times-circle'; ?>"></i>
                                </span>
                            </div>
                        <?php endforeach; ?>
                    </div>

                    <?php if ($allRequirementsPassed): ?>
                        <button onclick="goToStep(2)" class="btn">
                            Start Installation
                            <i class="fas fa-arrow-left" style="margin-right: 8px;"></i>
                        </button>
                    <?php else: ?>
                        <div class="alert alert-error">
                            <i class="fas fa-exclamation-triangle"></i>
                            Some requirements are missing. Please fix them before continuing.
                        </div>
                        <button class="btn btn-secondary" onclick="location.reload()">
                            <i class="fas fa-sync-alt"></i>
                            Recheck
                        </button>
                    <?php endif; ?>
                </div>

                <!-- ============================================================ -->
                <!-- STEP 2: Database Configuration -->
                <!-- ============================================================ -->
                <div class="step-content" id="step-2">
                    <h2><i class="fas fa-database"></i> Database Setup</h2>

                    <form id="form-db" onsubmit="event.preventDefault(); verifyDb();">
                        <input type="hidden" name="csrf_token" value="<?php echo htmlspecialchars($csrfToken, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8'); ?>">

                        <div class="form-row">
                            <div class="form-group">
                                <label>Host</label>
                                <input type="text" name="host" value="localhost" required
                                    placeholder="localhost or 127.0.0.1">
                            </div>
                            <div class="form-group">
                                <label>Database Name</label>
                                <input type="text" name="name" value="edu_platform" required placeholder="edu_platform">
                                <small style="color: #64748b;">It will be created if it does not exist</small>
                            </div>
                        </div>

                        <div class="form-row">
                            <div class="form-group">
                                <label>Username</label>
                                <input type="text" name="user" value="root" required placeholder="root">
                            </div>
                            <div class="form-group">
                                <label>Password</label>
                                <input type="password" name="pass" placeholder="Usually empty in XAMPP">
                            </div>
                        </div>

                        <button type="submit" class="btn">
                            Test Connection and Continue
                            <i class="fas fa-plug" style="margin-right: 8px;"></i>
                        </button>
                    </form>
                </div>

                <!-- ============================================================ -->
                <!-- STEP 3: Database Import -->
                <!-- ============================================================ -->
                <div class="step-content" id="step-3">
                    <h2><i class="fas fa-file-import"></i> Database Import</h2>

                    <div style="text-align: center; padding: 30px 0;">
                        <div style="font-size: 60px; color: #2563eb; margin-bottom: 20px;">
                            <i class="fas fa-database"></i>
                        </div>
                        <p style="color: #64748b; margin-bottom: 25px;">
                            All required tables will be created.<br>
                            This process may take a few minutes.
                        </p>

                        <div id="import-status-box">
                            <button onclick="startImport()" class="btn" style="max-width: 250px; margin: 0 auto;">
                                <i class="fas fa-play"></i>
                                Start Import
                            </button>
                        </div>

                        <div class="log-console" id="console-log"></div>
                    </div>
                </div>

                <!-- ============================================================ -->
                <!-- STEP 4: Email Configuration -->
                <!-- ============================================================ -->
                <div class="step-content" id="step-4">
                    <h2><i class="fas fa-envelope"></i> Email Setup</h2>

                    <div class="alert alert-success" style="margin-bottom: 20px;">
                        <i class="fas fa-check-circle"></i>
                        Database imported successfully!
                    </div>

                    <p style="color: #64748b; margin-bottom: 20px;">
                        Configure SMTP to send verification and password reset emails.
                        You can skip this step and set it up later.
                    </p>

                    <form id="form-email" onsubmit="event.preventDefault(); setupEmail();">
                        <input type="hidden" name="csrf_token" value="<?php echo htmlspecialchars($csrfToken, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8'); ?>">

                        <div class="checkbox-wrapper" style="margin-bottom: 20px;">
                            <input type="checkbox" id="skip_email" name="skip_email" value="1">
                            <label for="skip_email">Skip email setup (can be configured later)</label>
                        </div>

                        <div id="email-fields">
                            <div class="section-title">
                                <i class="fas fa-server"></i>
                                SMTP Server Settings
                            </div>

                            <div class="form-row">
                                <div class="form-group">
                                    <label>SMTP Host</label>
                                    <input type="text" name="mail_host" value=""
                                        placeholder="smtp.your-provider.com (from your .env later)">
                                </div>
                                <div class="form-group">
                                    <label>Port</label>
                                    <input type="number" name="mail_port" value="587" placeholder="587 or 465">
                                </div>
                            </div>

                            <div class="form-row">
                                <div class="form-group">
                                    <label>Username / Email</label>
                                    <input type="text" name="mail_username" value="emailapikey"
                                        placeholder="your@email.com">
                                </div>
                                <div class="form-group">
                                    <label>Password</label>
                                    <input type="password" name="mail_password"
                                        value="wSsVR60krhD3DakszzOpc71qnlpWAginFRkoi1rw7n+uSvrC88dvnkWYVw71SvYXGGVqQjob8rspkUsCgDtf3twlzVxWCCiF9mqRe1U4J3x17qnvhDzIXG5flBKOJYwLzwlun2hpEsAr+g=="
                                        placeholder="SMTP password">
                                </div>
                            </div>

                            <div class="form-row">
                                <div class="form-group">
                                    <label>Encryption</label>
                                    <select name="mail_encryption"
                                        style="width: 100%; padding: 10px 12px; border: 1px solid #e2e8f0; border-radius: 8px;">
                                        <option value="tls" selected>TLS (recommended)</option>
                                        <option value="ssl">SSL</option>
                                        <option value="">No encryption</option>
                                    </select>
                                </div>
                                <div class="form-group">
                                    <label>From Email</label>
                                    <input type="email" name="mail_from_address" value="" placeholder="noreply@yourdomain.com">
                                </div>
                            </div>
                        </div>

                        <div class="btn-group">
                            <button type="submit" class="btn">
                                Save and Continue
                                <i class="fas fa-arrow-left" style="margin-right: 8px;"></i>
                            </button>
                        </div>
                    </form>
                </div>

                <!-- ============================================================ -->
                <!-- STEP 5: Admin Setup -->
                <!-- ============================================================ -->
                <div class="step-content" id="step-5">
                    <h2><i class="fas fa-user-shield"></i> Admin Account Setup</h2>

                    <form id="form-admin" onsubmit="event.preventDefault(); setupAdmin();">
                        <input type="hidden" name="csrf_token" value="<?php echo htmlspecialchars($csrfToken, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8'); ?>">

                        <div class="section-title">
                            <i class="fas fa-cog"></i>
                            Site Settings
                        </div>

                        <div class="form-group">
                            <label>Site Name</label>
                            <input type="text" name="site_name" value="EM Edu Platform" required
                                placeholder="Platform name">
                        </div>

                        <div class="divider"></div>

                        <div class="section-title">
                            <i class="fas fa-user-cog"></i>
                            Admin Account
                        </div>

                        <div class="form-row">
                            <div class="form-group">
                                <label>Username</label>
                                <input type="text" name="username" value="admin" required placeholder="admin"
                                    pattern="[a-zA-Z0-9_]+" title="Letters, numbers, and underscores only">
                            </div>
                            <div class="form-group">
                                <label>Email</label>
                                <input type="email" name="email" required placeholder="admin@yourdomain.com">
                            </div>
                        </div>

                        <div class="form-group">
                            <label>Password</label>
                            <input type="password" name="password" required minlength="8"
                                placeholder="At least 8 characters">
                            <small style="color: #64748b;">Must be at least 8 characters</small>
                        </div>

                        <button type="submit" class="btn">
                            <i class="fas fa-check-circle"></i>
                            Complete Installation
                        </button>
                    </form>
                </div>

                <!-- ============================================================ -->
                <!-- STEP 6: Success -->
                <!-- ============================================================ -->
                <div class="step-content" id="step-6">
                    <div style="text-align: center; padding: 30px 0;">
                        <div style="font-size: 80px; color: #10b981; margin-bottom: 20px;">
                            <i class="far fa-check-circle"></i>
                        </div>
                        <h2>Installation Successful! 🎉</h2>
                        <p style="color: #64748b; margin: 15px 0;">
                            Congratulations! Your platform is installed and ready to use.
                        </p>

                        <div id="post-import-check" style="margin: 20px 0;"></div>

                        <div class="alert alert-error" style="text-align: right; margin: 25px 0;">
                            <i class="fas fa-shield-alt"></i>
                            <div>
                                <strong>Security Warning:</strong><br>
                                Please delete the <code>/install</code> folder after installation.
                            </div>
                        </div>

                        <div id="admin-credentials"
                            style="background: #f0fdf4; padding: 20px; border-radius: 8px; margin: 20px 0; text-align: right;">
                            <!-- Will be populated by JS -->
                        </div>

                        <div class="btn-group" style="justify-content: center;">
                            <a href="../auth/login.php" class="btn" style="max-width: 200px;">
                                <i class="fas fa-sign-in-alt"></i>
                                Login
                            </a>
                            <a href="../" class="btn btn-secondary" style="max-width: 200px;">
                                <i class="fas fa-home"></i>
                                Home
                            </a>
                        </div>
                    </div>
                </div>
            <?php endif; ?>
        </div>
    </div>

    <script>
        // ========================================================================
        // GLOBAL STATE
        // ========================================================================
        let currentStep = 1;
        let postImportCheck = null;
        const CSRF_TOKEN = '<?php echo htmlspecialchars($csrfToken, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8'); ?>';

        // ========================================================================
        // UI HELPERS
        // ========================================================================
        function showLoader(show, text = 'Processing...', showProgress = false) {
            const loader = document.getElementById('loader');
            const loaderText = document.getElementById('loader-text');
            const progressBar = document.getElementById('progress-bar');

            if (show) {
                loader.classList.add('show');
                loaderText.textContent = text;
                progressBar.style.display = showProgress ? 'block' : 'none';
            } else {
                loader.classList.remove('show');
            }
        }

        function updateProgress(percent) {
            document.getElementById('progress-fill').style.width = percent + '%';
        }

        function showMsg(type, msg) {
            const box = document.getElementById('msg-box');
            const cssClass = type === 'error' ? 'alert-error' : 'alert-success';
            const icon = type === 'error' ? 'exclamation-triangle' : 'check-circle';
            box.innerHTML = `
            <div class="alert ${cssClass}">
                <i class="fas fa-${icon}"></i>
                <span>${msg}</span>
            </div>
        `;

            // Auto-clear success messages
            if (type !== 'error') {
                setTimeout(() => { box.innerHTML = ''; }, 5000);
            }
        }

        function clearMsg() {
            document.getElementById('msg-box').innerHTML = '';
        }

        function renderPostImportCheck() {
            const container = document.getElementById('post-import-check');
            if (!container) {
                return;
            }
            if (!postImportCheck) {
                container.innerHTML = '';
                return;
            }

            const passed = postImportCheck.passed;
            const cssClass = passed ? 'alert-success' : 'alert-error';
            const icon = passed ? 'check-circle' : 'exclamation-triangle';
            const missing = postImportCheck.missing_tables || [];
            const total = postImportCheck.total_required || 0;
            const checkedAt = postImportCheck.checked_at || '';

            let missingHtml = '';
            if (!passed) {
                missingHtml = `
                    <div style="margin-top: 8px;">
                        <div style="font-weight: 600;">Missing tables (${missing.length}/${total}):</div>
                        <div style="direction: ltr; text-align: left; margin-top: 6px;">
                            ${missing.map(t => `<span style="display: inline-block; margin: 2px 6px; padding: 2px 8px; background: #fee2e2; border-radius: 6px;">${t}</span>`).join('')}
                        </div>
                    </div>
                `;
            }

            container.innerHTML = `
                <div class="alert ${cssClass}" style="text-align: right;">
                    <i class="fas fa-${icon}"></i>
                    <div>
                        <strong>Post-Import Check:</strong>
                        ${passed ? 'All required tables are ready.' : 'Some required tables are missing.'}
                        ${checkedAt ? `<div style="margin-top: 6px; color: #6b7280;">Checked at: ${checkedAt}</div>` : ''}
                        ${missingHtml}
                    </div>
                </div>
            `;
        }

        function goToStep(step) {
            clearMsg();

            // Hide all steps
            document.querySelectorAll('.step-content').forEach(el => {
                el.classList.remove('active');
            });

            // Show target step
            const targetStep = document.getElementById('step-' + step);
            if (targetStep) {
                targetStep.classList.add('active');
            }

            // Update step indicators
            for (let i = 1; i <= 6; i++) {
                const dot = document.getElementById('dot-' + i);
                if (!dot) continue;

                dot.classList.remove('active', 'completed');

                if (i < step) {
                    dot.classList.add('completed');
                } else if (i === step) {
                    dot.classList.add('active');
                }
            }

            currentStep = step;
            if (step === 6) {
                renderPostImportCheck();
            }
        }

        function addLogEntry(message, type = 'info') {
            const console = document.getElementById('console-log');
            console.classList.add('show');

            const entry = document.createElement('div');
            entry.className = 'log-entry ' + type;
            entry.textContent = `[${new Date().toLocaleTimeString()}] ${message}`;
            console.appendChild(entry);
            console.scrollTop = console.scrollHeight;
        }

        // ========================================================================
        // API CALLS
        // ========================================================================
        async function api(action, formData = null) {
            if (!formData) {
                formData = new FormData();
            }
            formData.append('action', action);
            formData.append('csrf_token', CSRF_TOKEN);

            try {
                const response = await fetch('install_helper.php', {
                    method: 'POST',
                    body: formData
                });

                if (!response.ok) {
                    throw new Error('Server error: ' + response.status);
                }

                return await response.json();
            } catch (e) {
                console.error('API Error:', e);
                return {
                    success: false,
                    message: 'Server connection failed. Please try again.'
                };
            }
        }

        // ========================================================================
        // STEP HANDLERS
        // ========================================================================

        // Step 2: Verify Database
        async function verifyDb() {
            showLoader(true, 'Testing connection...');
            clearMsg();

            const form = document.getElementById('form-db');
            const formData = new FormData(form);

            const result = await api('check_db', formData);
            showLoader(false);

            if (result.success) {
                showMsg('success', result.message);
                setTimeout(() => goToStep(3), 500);
            } else {
                showMsg('error', result.message);
            }
        }

        // Step 3: Import Database
        async function startImport() {
            showLoader(true, 'Importing database...', true);

            const statusBox = document.getElementById('import-status-box');
            statusBox.innerHTML = '<p style="color: #2563eb;">Importing... please wait.</p>';

            addLogEntry('Starting database import...');
            updateProgress(10);

            // Simulate progress
            let progress = 10;
            const progressInterval = setInterval(() => {
                if (progress < 90) {
                    progress += Math.random() * 10;
                    updateProgress(Math.min(progress, 90));
                }
            }, 500);

            const result = await api('import_db');

            clearInterval(progressInterval);
            updateProgress(100);

            setTimeout(() => {
                showLoader(false);

                if (result.success) {
                    addLogEntry(`Success: ${result.data?.success_count || 0} operations`, 'success');

                    if (result.data?.has_warnings) {
                        addLogEntry(`Warnings: ${result.data?.error_count || 0}`, 'warning');
                    }

                    postImportCheck = result.data?.post_import_check || null;
                    showMsg('success', result.message);
                    setTimeout(() => goToStep(4), 1000);
                } else {
                    addLogEntry('Failed: ' + result.message, 'error');
                    showMsg('error', result.message);

                    statusBox.innerHTML = `
                    <button onclick="startImport()" class="btn" style="max-width: 250px; margin: 0 auto;">
                        <i class="fas fa-redo"></i>
                        Retry
                    </button>
                `;
                }
            }, 500);
        }

        // Step 4: Setup Email
        async function setupEmail() {
            showLoader(true, 'Saving email settings...');
            clearMsg();

            const form = document.getElementById('form-email');
            const formData = new FormData(form);

            const result = await api('setup_email', formData);
            showLoader(false);

            if (result.success) {
                showMsg('success', result.message);
                setTimeout(() => goToStep(5), 500);
            } else {
                showMsg('error', result.message);
            }
        }

        // Step 5: Setup Admin
        async function setupAdmin() {
            showLoader(true, 'Creating admin account...');
            clearMsg();

            const form = document.getElementById('form-admin');
            const formData = new FormData(form);

            const result = await api('setup_admin', formData);
            showLoader(false);

            if (result.success) {
                // Show credentials
                if (result.data) {
                    document.getElementById('admin-credentials').innerHTML = `
                    <p><strong>Username:</strong> ${result.data.admin_username}</p>
                    <p><strong>Email:</strong> ${result.data.admin_email}</p>
                `;
                    if (!postImportCheck && result.data.post_import_check) {
                        postImportCheck = result.data.post_import_check;
                    }
                }

                goToStep(6);
            } else {
                showMsg('error', result.message);
            }
        }

        // ========================================================================
        // EVENT LISTENERS
        // ========================================================================
        document.addEventListener('DOMContentLoaded', function () {
            // Toggle email fields based on skip checkbox
            const skipEmail = document.getElementById('skip_email');
            const emailFields = document.getElementById('email-fields');

            if (skipEmail && emailFields) {
                skipEmail.addEventListener('change', function () {
                    emailFields.style.display = this.checked ? 'none' : 'block';
                });
            }
        });
    </script>
</body>

</html>
