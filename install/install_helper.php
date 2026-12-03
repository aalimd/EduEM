<?php
/** @note PHP 8.4+ runtime target (EduBasic modernization) */
/**
 * EM Edu Platform - Professional Installation Helper
 *
 * This file handles all backend installation operations including:
 * - Database connection testing and creation
 * - SQL schema import with proper parsing
 * - Admin account setup
 * - Email configuration
 * - Security measures (CSRF, rate limiting, input validation)
 *
 * @version 2.0.0
 * @author EM Edu Platform Team
 */

session_start();
error_reporting(0);
ini_set('display_errors', 0);
set_time_limit(600); // 10 minutes for large imports

// ============================================================================
// CONSTANTS
// ============================================================================
define('ROOT_DIR', dirname(__DIR__));
define('SQL_FILES', [
    __DIR__ . '/fresh_structure.sql',
    ROOT_DIR . '/config/schema_alignment.sql',
    __DIR__ . '/course_buttons_schema.sql',
    ROOT_DIR . '/scripts/db_updates/2026-04-09_add_course_slide_bookmarks.sql',
    ROOT_DIR . '/scripts/db_updates/2026-04-16_add_student_notes.sql',
    ROOT_DIR . '/scripts/db_updates/2026-04-17_add_student_question_attempts.sql',
]);
define('ENV_FILE', ROOT_DIR . '/.env');
// Tracked bootstrap loader (code, not secrets). Must ship with every deployment.
define('BOOTSTRAP_FILE', ROOT_DIR . '/config/env.php');
define('LOG_FILE', __DIR__ . '/install_log.txt');
define('LOCK_FILE', __DIR__ . '/.installed');
define('RATE_LIMIT_FILE', __DIR__ . '/.rate_limits');
define('MAX_ATTEMPTS', 10);
define('RATE_WINDOW', 600); // 10 minutes

// ============================================================================
// UTILITY FUNCTIONS
// ============================================================================

/**
 * Send JSON response and exit
 */
function jsonResponse($success, $message, $data = [])
{
    header('Content-Type: application/json; charset=utf-8');
    echo json_encode([
        'success' => $success,
        'message' => $message,
        'data' => $data
    ], JSON_UNESCAPED_UNICODE);
    exit;
}

/**
 * Write to installation log
 */
function writeLog($msg, $level = 'INFO')
{
    $timestamp = date('Y-m-d H:i:s');
    $logEntry = "[$timestamp] [$level] $msg\n";
    file_put_contents(LOG_FILE, $logEntry, FILE_APPEND | LOCK_EX);
}

/**
 * Get client IP address
 */
function getClientIP()
{
    $headers = ['HTTP_CF_CONNECTING_IP', 'HTTP_X_FORWARDED_FOR', 'HTTP_X_REAL_IP', 'REMOTE_ADDR'];
    foreach ($headers as $header) {
        if (!empty($_SERVER[$header])) {
            $ip = explode(',', $_SERVER[$header])[0];
            return trim($ip);
        }
    }
    return 'unknown';
}

/**
 * Check rate limiting
 */
function checkRateLimit($action)
{
    $ip = getClientIP();
    $key = md5($ip . '_' . $action);
    $limits = [];

    if (file_exists(RATE_LIMIT_FILE)) {
        $content = file_get_contents(RATE_LIMIT_FILE);
        $limits = json_decode($content, true) ?: [];
    }

    $now = time();

    // Clean old entries
    foreach ($limits as $k => $data) {
        if ($data['expires'] < $now) {
            unset($limits[$k]);
        }
    }

    // Check current key
    if (isset($limits[$key])) {
        if ($limits[$key]['count'] >= MAX_ATTEMPTS) {
            writeLog("Rate limit exceeded for IP: $ip, action: $action", 'WARNING');
            return false;
        }
        $limits[$key]['count']++;
    } else {
        $limits[$key] = [
            'count' => 1,
            'expires' => $now + RATE_WINDOW
        ];
    }

    file_put_contents(RATE_LIMIT_FILE, json_encode($limits), LOCK_EX);
    return true;
}

/**
 * Validate CSRF token
 */
function validateCSRF($token)
{
    if (empty($_SESSION['install_csrf'])) {
        return false;
    }
    return hash_equals($_SESSION['install_csrf'], $token);
}

/**
 * Validate database name (prevent SQL injection)
 */
function validateDbName($name)
{
    // Only allow alphanumeric and underscore
    return preg_match('/^[a-zA-Z][a-zA-Z0-9_]{0,63}$/', $name);
}

/**
 * Validate database host
 */
function validateDbHost($host)
{
    // Allow localhost, IPs, and hostnames
    if ($host === 'localhost' || $host === '127.0.0.1') {
        return true;
    }
    // Basic hostname validation
    return preg_match('/^[a-zA-Z0-9][a-zA-Z0-9\.\-]{0,253}[a-zA-Z0-9]?$/', $host);
}

/**
 * Detect the application URL
 */
function detectAppUrl()
{
    $protocol = 'http';
    if (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') {
        $protocol = 'https';
    } elseif (!empty($_SERVER['HTTP_X_FORWARDED_PROTO'])) {
        $protocol = $_SERVER['HTTP_X_FORWARDED_PROTO'];
    }

    $host = $_SERVER['HTTP_HOST'] ?? 'localhost';

    // Get the path to the application root (parent of /install)
    $scriptPath = dirname(dirname($_SERVER['SCRIPT_NAME']));
    $scriptPath = rtrim($scriptPath, '/');

    return $protocol . '://' . $host . $scriptPath;
}

/**
 * Parse SQL file into individual statements
 * Handles semicolons inside strings and comments properly
 */
function parseSqlStatements($sqlContent)
{
    $statements = [];
    $currentStatement = '';
    $inString = false;
    $stringChar = '';
    $inComment = false;
    $inMultiLineComment = false;
    $delimiter = ';';

    $lines = explode("\n", $sqlContent);

    foreach ($lines as $line) {
        $trimmedLine = trim($line);

        if (stripos($trimmedLine, 'DELIMITER ') === 0) {
            $delimiter = trim(substr($trimmedLine, 10));
            continue;
        }

        // Skip empty lines
        if (empty($trimmedLine)) {
            continue;
        }

        // Skip single-line comments (but keep MySQL directives like /*!40101 ... */)
        if (strpos($trimmedLine, '--') === 0 || strpos($trimmedLine, '#') === 0) {
            continue;
        }

        // Process character by character for proper parsing
        $lineLength = strlen($line);
        for ($i = 0; $i < $lineLength; $i++) {
            $char = $line[$i];
            $nextChar = isset($line[$i + 1]) ? $line[$i + 1] : '';

            // Handle multi-line comments
            if (!$inString) {
                if ($char === '/' && $nextChar === '*' && !$inMultiLineComment) {
                    // Check if it's a MySQL directive (starts with !)
                    if (isset($line[$i + 2]) && $line[$i + 2] === '!') {
                        $currentStatement .= $char;
                        continue;
                    }
                    $inMultiLineComment = true;
                    $i++;
                    continue;
                }
                if ($char === '*' && $nextChar === '/' && $inMultiLineComment) {
                    $inMultiLineComment = false;
                    $i++;
                    continue;
                }
                if ($inMultiLineComment) {
                    continue;
                }
            }

            // Handle strings
            if (($char === "'" || $char === '"') && !$inString) {
                $inString = true;
                $stringChar = $char;
                $currentStatement .= $char;
                continue;
            }

            if ($inString && $char === $stringChar) {
                // Check for escaped quote
                if ($nextChar === $stringChar) {
                    $currentStatement .= $char . $nextChar;
                    $i++;
                    continue;
                }
                // Check for backslash escape
                $prevChar = isset($line[$i - 1]) ? $line[$i - 1] : '';
                if ($prevChar !== '\\') {
                    $inString = false;
                }
                $currentStatement .= $char;
                continue;
            }

            // Handle statement terminator
            $delimiterLength = strlen($delimiter);
            if (!$inString && $delimiterLength > 0 && substr($line, $i, $delimiterLength) === $delimiter) {
                $finalStatement = trim($currentStatement);
                if (!empty($finalStatement) && $finalStatement !== ';') {
                    $statements[] = $finalStatement;
                }
                $currentStatement = '';
                $i += $delimiterLength - 1;
                continue;
            }

            $currentStatement .= $char;
        }

        // Add newline if we're in the middle of a statement
        if (!empty($currentStatement)) {
            $currentStatement .= "\n";
        }
    }

    // Add any remaining statement
    $finalStatement = trim($currentStatement);
    if (!empty($finalStatement) && $finalStatement !== ';') {
        $statements[] = $finalStatement;
    }

    return $statements;
}

/**
 * Generate dynamic .htaccess file based on APP_URL
 * This ensures RewriteBase is correct for both local and hosting environments
 */
function generateHtaccess($appUrl)
{
    // Parse the path from APP_URL
    $parsedPath = parse_url($appUrl, PHP_URL_PATH);
    $rewriteBase = '/';

    if ($parsedPath && $parsedPath !== '/') {
        $rewriteBase = '/' . trim($parsedPath, '/') . '/';
    }

    $dateGenerated = date('Y-m-d H:i:s');

    $htaccessContent = <<<HTACCESS
# EM Edu Platform - Auto-generated .htaccess
# Generated: {$dateGenerated}
# APP_URL: {$appUrl}
# RewriteBase: {$rewriteBase}

# Basic security for EM Edu Platform

# Prevent access to sensitive files
<FilesMatch "\.(htaccess|htpasswd|ini|log|sh|inc|bak|backup|sql|env)$">
    Require all denied
</FilesMatch>

# Prevent directory listing
Options -Indexes

# Basic security headers
<IfModule mod_headers.c>
    Header always set X-Content-Type-Options nosniff
    Header always set X-Frame-Options DENY
    Header always set X-XSS-Protection "1; mode=block"
    Header always set Referrer-Policy "strict-origin-when-cross-origin"
    # CSP allowed for local scripts
    Header always set Content-Security-Policy "default-src 'self'; script-src 'self' 'unsafe-inline' 'unsafe-eval' https://cdnjs.cloudflare.com https://cdn.tiny.cloud; style-src 'self' 'unsafe-inline' https://fonts.googleapis.com https://cdnjs.cloudflare.com https://cdn.tiny.cloud; font-src 'self' https://fonts.gstatic.com https://cdnjs.cloudflare.com; img-src 'self' data: https: blob:; connect-src 'self'; frame-ancestors 'none';"
    <FilesMatch "\.(js|css|woff2?|ttf|otf)$">
        Header set Cache-Control "public, max-age=31536000, immutable"
        Header unset Pragma
        Header unset Expires
    </FilesMatch>
</IfModule>

# Enable Gzip Compression
<IfModule mod_deflate.c>
    AddOutputFilterByType DEFLATE application/javascript
    AddOutputFilterByType DEFLATE application/rss+xml
    AddOutputFilterByType DEFLATE application/vnd.ms-fontobject
    AddOutputFilterByType DEFLATE application/x-font
    AddOutputFilterByType DEFLATE application/x-font-opentype
    AddOutputFilterByType DEFLATE application/x-font-otf
    AddOutputFilterByType DEFLATE application/x-font-truetype
    AddOutputFilterByType DEFLATE application/x-font-ttf
    AddOutputFilterByType DEFLATE application/x-javascript
    AddOutputFilterByType DEFLATE application/xhtml+xml
    AddOutputFilterByType DEFLATE application/xml
    AddOutputFilterByType DEFLATE font/opentype
    AddOutputFilterByType DEFLATE font/otf
    AddOutputFilterByType DEFLATE font/ttf
    AddOutputFilterByType DEFLATE image/svg+xml
    AddOutputFilterByType DEFLATE image/x-icon
    AddOutputFilterByType DEFLATE text/css
    AddOutputFilterByType DEFLATE text/html
    AddOutputFilterByType DEFLATE text/javascript
    AddOutputFilterByType DEFLATE text/plain
    AddOutputFilterByType DEFLATE text/xml
    AddOutputFilterByType DEFLATE application/json
</IfModule>

# Clean URLs Implementation
<IfModule mod_rewrite.c>
    RewriteEngine On
    RewriteBase {$rewriteBase}

    RewriteCond %{REQUEST_URI} !/courses/ [NC]
    RewriteCond %{REQUEST_FILENAME} !-d
    RewriteCond %{REQUEST_FILENAME}.php -f
    RewriteRule ^(.+)$ \$1.php [NC,L]
</IfModule>
HTACCESS;

    $htaccessPath = ROOT_DIR . '/.htaccess';

    // Backup existing .htaccess if it exists
    if (file_exists($htaccessPath)) {
        $backupPath = ROOT_DIR . '/.htaccess.backup.' . date('Y-m-d_H-i-s');
        copy($htaccessPath, $backupPath);
        writeLog("Backed up existing .htaccess to: $backupPath");
    }

    $result = file_put_contents($htaccessPath, $htaccessContent, LOCK_EX);

    if ($result !== false) {
        writeLog("Generated .htaccess with RewriteBase: $rewriteBase");
        return true;
    }

    writeLog("Failed to generate .htaccess", 'ERROR');
    return false;
}

/**
 * Create .env file with all required variables
 */
function createEnvFile($dbConfig, $emailConfig = [], $siteName = 'EM Edu Platform')
{
    $appUrl = detectAppUrl();
    $dateGenerated = date('Y-m-d H:i:s');

    // Prepare email config with defaults
    $mailHost = $emailConfig['host'] ?? 'localhost';
    $mailPort = $emailConfig['port'] ?? '587';
    $mailUsername = $emailConfig['username'] ?? '';
    $mailPassword = $emailConfig['password'] ?? '';
    $mailEncryption = $emailConfig['encryption'] ?? 'tls';
    $mailFromAddress = $emailConfig['from_address'] ?? ('noreply@' . ($_SERVER['HTTP_HOST'] ?? 'localhost'));

    $envContent = "# EM Edu Platform Configuration\n";
    $envContent .= "# Generated by installer on {$dateGenerated}\n\n";

    $envContent .= "# Application Settings\n";
    $envContent .= "APP_ENV=production\n";
    $envContent .= "APP_DEBUG=false\n";
    $envContent .= "APP_URL={$appUrl}\n\n";

    $envContent .= "# ==========================================\n";
    $envContent .= "# Database Configuration (Dual Environment)\n";
    $envContent .= "# ==========================================\n\n";

    $isHostinger = false;
    if (class_exists('EnvLoader')) {
        $isHostinger = EnvLoader::isHostinger();
    } else {
        // Fallback detection if EnvLoader not available
        $httpHost = $_SERVER['HTTP_HOST'] ?? '';
        $isHostinger = str_contains($httpHost, 'hostinger') || str_contains($httpHost, '000webhost');
    }

    if ($isHostinger) {
        // If installing on Hostinger, primary is Hostinger
        $envContent .= "# 1. Hostinger Environment (Active)\n";
        $envContent .= "HOSTINGER_DB_HOST={$dbConfig['host']}\n";
        $envContent .= "HOSTINGER_DB_NAME={$dbConfig['name']}\n";
        $envContent .= "HOSTINGER_DB_USER={$dbConfig['user']}\n";
        $envContent .= "HOSTINGER_DB_PASS={$dbConfig['pass']}\n\n";

        $envContent .= "# 2. Local Environment (Placeholder)\n";
        $envContent .= "LOCAL_DB_HOST=localhost\n";
        $envContent .= "LOCAL_DB_NAME=edu_platform_local\n";
        $envContent .= "LOCAL_DB_USER=root\n";
        $envContent .= "LOCAL_DB_PASS=\n\n";
    } else {
        // If installing Locally, primary is Local
        $envContent .= "# 1. Local Environment (Active)\n";
        $envContent .= "LOCAL_DB_HOST={$dbConfig['host']}\n";
        $envContent .= "LOCAL_DB_NAME={$dbConfig['name']}\n";
        $envContent .= "LOCAL_DB_USER={$dbConfig['user']}\n";
        $envContent .= "LOCAL_DB_PASS={$dbConfig['pass']}\n\n";

        $envContent .= "# 2. Hostinger Environment (Production)\n";
        $envContent .= "# Update these values when deploying to Hostinger (never commit real secrets)\n";
        $envContent .= "HOSTINGER_DB_HOST=localhost\n";
        $envContent .= "HOSTINGER_DB_NAME=your_hostinger_db_name\n";
        $envContent .= "HOSTINGER_DB_USER=your_hostinger_db_user\n";
        $envContent .= "HOSTINGER_DB_PASS=\n\n";
    }

    // Add fallback standard vars for compatibility
    $envContent .= "# Fallback / Standard Configuration\n";
    $envContent .= "DB_HOST={$dbConfig['host']}\n";
    $envContent .= "DB_NAME={$dbConfig['name']}\n";
    $envContent .= "DB_USER={$dbConfig['user']}\n";
    $envContent .= "DB_PASS={$dbConfig['pass']}\n\n";

    $envContent .= "# Email Configuration (SMTP)\n";
    $envContent .= "MAIL_HOST={$mailHost}\n";
    $envContent .= "MAIL_PORT={$mailPort}\n";
    $envContent .= "MAIL_USERNAME={$mailUsername}\n";
    $envContent .= "MAIL_PASSWORD={$mailPassword}\n";
    $envContent .= "MAIL_ENCRYPTION={$mailEncryption}\n";
    $envContent .= "MAIL_FROM_ADDRESS={$mailFromAddress}\n";
    $envContent .= "MAIL_FROM_NAME={$siteName}\n\n";

    $envContent .= "HOSTINGER_MODE=" . ($isHostinger ? 'true' : 'false') . "\n";
    $envContent .= "CSRF_SECRET=" . bin2hex(random_bytes(32)) . "\n\n";

    $envContent .= "# Session Settings\n";
    $envContent .= "SESSION_LIFETIME=1800\n\n";

    $envContent .= "# Subscription System (enabled by default)\n";
    $envContent .= "SUBSCRIPTION_SYSTEM_ENABLED=true\n";

    $result = file_put_contents(ENV_FILE, $envContent, LOCK_EX);
    if ($result === false) {
        return false;
    }

    // Generate .htaccess with correct RewriteBase for this environment
    generateHtaccess($appUrl);

    // Create lock file to prevent reinstallation
    file_put_contents(LOCK_FILE, date('Y-m-d H:i:s') . "\n" . getClientIP(), LOCK_EX);

    return true;
}

function runPostImportCheck($pdo)
{
    $requiredTables = [
        'users',
        'courses',
        'enrollments',
        'progress',
        'notifications',
        'audit_logs',
        'system_settings',
        'subscription_plans',
        'user_subscriptions',
        'payment_transactions'
    ];

    try {
        $stmt = $pdo->query("SHOW TABLES");
        $existingTables = $stmt->fetchAll(PDO::FETCH_COLUMN);
    } catch (Exception $e) {
        return [
            'passed' => false,
            'missing_tables' => $requiredTables,
            'error' => $e->getMessage(),
            'total_required' => count($requiredTables),
            'checked_at' => date('Y-m-d H:i:s')
        ];
    }

    $missing = [];
    foreach ($requiredTables as $table) {
        if (!in_array($table, $existingTables)) {
            $missing[] = $table;
        }
    }

    return [
        'passed' => count($missing) === 0,
        'missing_tables' => $missing,
        'total_required' => count($requiredTables),
        'checked_at' => date('Y-m-d H:i:s')
    ];
}

// ============================================================================
// SECURITY CHECKS
// ============================================================================

// Check if already installed (lock file exists)
$isInstalled = file_exists(LOCK_FILE) || (file_exists(ENV_FILE) && filesize(ENV_FILE) > 100);
$action = $_POST['action'] ?? '';

// Allow check_status action even if installed (for UI)
if ($isInstalled && $action !== 'check_status') {
    writeLog("Installation attempt blocked - already installed", 'WARNING');
    jsonResponse(false, 'System already installed. Delete .env and .installed to reinstall.');
}

// Rate limiting for all actions
if (!empty($action) && !checkRateLimit($action)) {
    jsonResponse(false, 'Maximum attempts exceeded. Please wait 10 minutes.');
}

// CSRF validation for all POST actions (except check_status)
if ($_SERVER['REQUEST_METHOD'] === 'POST' && $action !== 'check_status') {
    $csrfToken = $_POST['csrf_token'] ?? '';
    if (!validateCSRF($csrfToken)) {
        writeLog("CSRF validation failed for action: $action", 'WARNING');
        jsonResponse(false, 'Security validation failed. Please refresh and try again.');
    }
}

// ============================================================================
// ACTION HANDLERS
// ============================================================================

try {
    switch ($action) {

        // ====================================================================
        // Check installation status
        // ====================================================================
        case 'check_status':
            jsonResponse(true, 'Status check', [
                'installed' => $isInstalled,
                'env_exists' => file_exists(ENV_FILE),
                'lock_exists' => file_exists(LOCK_FILE)
            ]);
            break;

        // ====================================================================
        // Test database connection
        // ====================================================================
        case 'check_db':
            $host = trim($_POST['host'] ?? '');
            $user = trim($_POST['user'] ?? '');
            $pass = $_POST['pass'] ?? '';
            $name = trim($_POST['name'] ?? '');

            // Validate inputs
            if (empty($host) || empty($user) || empty($name)) {
                jsonResponse(false, 'All database fields are required (except password).');
            }

            if (!validateDbHost($host)) {
                jsonResponse(false, 'Invalid host name.');
            }

            if (!validateDbName($name)) {
                jsonResponse(false, 'Invalid database name. Use letters, numbers, and underscores only.');
            }

            try {
                // Connect without database first
                $dsn = "mysql:host=$host;charset=utf8mb4";
                $pdo = new PDO($dsn, $user, $pass, [
                    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                    PDO::ATTR_TIMEOUT => 10
                ]);

                // Try to create database if not exists
                $pdo->exec("CREATE DATABASE IF NOT EXISTS `$name` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci");

                // Verify we can connect to the database
                $pdo = new PDO("mysql:host=$host;dbname=$name;charset=utf8mb4", $user, $pass, [
                    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION
                ]);

                // Get MySQL version
                $version = $pdo->query("SELECT VERSION()")->fetchColumn();

                // Store config in session
                $_SESSION['install_db'] = [
                    'host' => $host,
                    'user' => $user,
                    'pass' => $pass,
                    'name' => $name
                ];

                writeLog("Database connection successful: $host/$name (MySQL $version)");

                jsonResponse(true, 'Database connection successful!', [
                    'mysql_version' => $version
                ]);

            } catch (PDOException $e) {
                $errorCode = $e->getCode();
                $errorMessage = 'Database connection failed.';

                // User-friendly error messages
                switch ($errorCode) {
                    case 1045:
                        $errorMessage = 'Invalid username or password.';
                        break;
                    case 2002:
                        $errorMessage = 'Unable to connect to the database server. Check that MySQL is running.';
                        break;
                    case 1049:
                        $errorMessage = 'Database does not exist and cannot be created.';
                        break;
                }

                writeLog("Database connection failed: " . $e->getMessage(), 'ERROR');
                jsonResponse(false, $errorMessage);
            }
            break;

        // ====================================================================
        // Import database schema
        // ====================================================================
        case 'import_db':
            if (!isset($_SESSION['install_db'])) {
                jsonResponse(false, 'Session expired. Please return to the previous step.');
            }

            $missingFiles = [];
            foreach (SQL_FILES as $sqlFile) {
                if (!file_exists($sqlFile)) {
                    $missingFiles[] = $sqlFile;
                }
            }
            if (!empty($missingFiles)) {
                writeLog("SQL files not found: " . implode(', ', $missingFiles), 'ERROR');
                jsonResponse(false, 'Database files not found.');
            }

            $db = $_SESSION['install_db'];

            try {
                $dsn = "mysql:host={$db['host']};dbname={$db['name']};charset=utf8mb4";
                $pdo = new PDO($dsn, $db['user'], $db['pass'], [
                    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                    PDO::ATTR_TIMEOUT => 300
                ]);

                $statements = [];
                $total = 0;
                foreach (SQL_FILES as $sqlFile) {
                    $sqlContent = file_get_contents($sqlFile);
                    if ($sqlContent === false) {
                        jsonResponse(false, 'Failed to read SQL file.');
                    }
                    $fileStatements = parseSqlStatements($sqlContent);
                    $fileTotal = count($fileStatements);
                    $total += $fileTotal;
                    $statements = array_merge($statements, $fileStatements);
                    writeLog("Loaded SQL file: $sqlFile ($fileTotal statements)");
                }

                if ($total === 0) {
                    jsonResponse(false, 'SQL files are empty or invalid.');
                }

                writeLog("Starting database import: $total statements to execute (combined)");

                // Disable foreign key checks during import
                $pdo->exec("SET FOREIGN_KEY_CHECKS = 0");
                //$pdo->exec("SET SQL_MODE = 'NO_AUTO_VALUE_ON_ZERO'");

                $successCount = 0;
                $errorCount = 0;
                $errors = [];
                $criticalError = false;

                foreach ($statements as $index => $stmt) {
                    try {
                        $pdo->exec($stmt);
                        $successCount++;
                    } catch (PDOException $e) {
                        $errorCode = $e->getCode();
                        $errorMsg = $e->getMessage();

                        // Classify errors
                        $isCritical = false;

                        // Duplicate key errors (1062) are often okay during fresh install
                        if ($errorCode == 1062) {
                            $isCritical = false;
                        }
                        // Table already exists (1050) - okay for fresh install
                        elseif ($errorCode == 1050) {
                            $isCritical = false;
                        }
                        // Constraint errors might be critical
                        elseif ($errorCode == 1452 || $errorCode == 1451) {
                            $isCritical = false; // FK issues, often order-related
                        }
                        // Syntax errors are critical
                        elseif ($errorCode == 1064) {
                            $isCritical = true;
                        }
                        // Unknown table/column errors are critical
                        elseif ($errorCode == 1146 || $errorCode == 1054) {
                            $isCritical = true;
                        }

                        $shortStmt = substr(trim($stmt), 0, 100);
                        $errors[] = [
                            'code' => $errorCode,
                            'message' => $errorMsg,
                            'statement' => $shortStmt,
                            'critical' => $isCritical
                        ];

                        writeLog(
                            "SQL Error [$errorCode]: $errorMsg | Statement: $shortStmt",
                            $isCritical ? 'ERROR' : 'WARNING'
                        );

                        $errorCount++;

                        if ($isCritical) {
                            $criticalError = true;
                            break; // Stop on critical errors
                        }
                    }
                }

                // Re-enable foreign key checks
                $pdo->exec("SET FOREIGN_KEY_CHECKS = 1");

                writeLog("Database import completed: $successCount success, $errorCount errors");

                if ($criticalError) {
                    jsonResponse(false, 'Database import failed due to a critical error.', [
                        'success_count' => $successCount,
                        'error_count' => $errorCount,
                        'errors' => array_slice($errors, 0, 5) // Only show first 5 errors
                    ]);
                }

                $postImportCheck = runPostImportCheck($pdo);
                $_SESSION['post_import_check'] = $postImportCheck;

                jsonResponse(true, "Database imported successfully! ($successCount operations)", [
                    'success_count' => $successCount,
                    'error_count' => $errorCount,
                    'has_warnings' => $errorCount > 0,
                    'post_import_check' => $postImportCheck
                ]);

            } catch (PDOException $e) {
                writeLog("Database import failed: " . $e->getMessage(), 'ERROR');
                jsonResponse(false, 'Database import failed. Check the connection.');
            }
            break;

        // ====================================================================
        // Configure email settings
        // ====================================================================
        case 'setup_email':
            $mailHost = trim($_POST['mail_host'] ?? '');
            $mailPort = trim($_POST['mail_port'] ?? '587');
            $mailUsername = trim($_POST['mail_username'] ?? '');
            $mailPassword = $_POST['mail_password'] ?? '';
            $mailEncryption = trim($_POST['mail_encryption'] ?? 'tls');
            $mailFromAddress = trim($_POST['mail_from_address'] ?? '');
            $skipEmail = isset($_POST['skip_email']) && $_POST['skip_email'] === '1';

            // Store email config in session
            $_SESSION['install_email'] = [
                'host' => $mailHost,
                'port' => $mailPort,
                'username' => $mailUsername,
                'password' => $mailPassword,
                'encryption' => $mailEncryption,
                'from_address' => $mailFromAddress,
                'skipped' => $skipEmail
            ];

            // If skipping email setup, just continue
            if ($skipEmail) {
                writeLog("Email configuration skipped by user");
                jsonResponse(true, 'Email setup skipped.');
            }

            // Validate email settings
            if (empty($mailHost) || empty($mailUsername) || empty($mailFromAddress)) {
                jsonResponse(false, 'Please fill all email fields or choose skip.');
            }

            if (!filter_var($mailFromAddress, FILTER_VALIDATE_EMAIL)) {
                jsonResponse(false, 'Invalid email address.');
            }

            writeLog("Email configuration saved: $mailHost:$mailPort");
            jsonResponse(true, 'Email settings saved.');
            break;

        // ====================================================================
        // Create admin account and finalize installation
        // ====================================================================
        case 'setup_admin':
            if (!isset($_SESSION['install_db'])) {
                jsonResponse(false, 'Session expired. Please start over.');
            }

            $siteName = trim($_POST['site_name'] ?? 'EM Edu Platform');
            $adminUsername = trim($_POST['username'] ?? '');
            $adminEmail = trim($_POST['email'] ?? '');
            $adminPassword = $_POST['password'] ?? '';

            // Validation
            if (empty($adminUsername) || strlen($adminUsername) < 3) {
                jsonResponse(false, 'Username must be at least 3 characters.');
            }

            if (!preg_match('/^[a-zA-Z0-9_]+$/', $adminUsername)) {
                jsonResponse(false, 'Username must contain letters and numbers only.');
            }

            if (!filter_var($adminEmail, FILTER_VALIDATE_EMAIL)) {
                jsonResponse(false, 'Invalid email address.');
            }

            if (strlen($adminPassword) < 8) {
                jsonResponse(false, 'Password must be at least 8 characters.');
            }

            $db = $_SESSION['install_db'];
            $emailConfig = $_SESSION['install_email'] ?? [];

            try {
                $dsn = "mysql:host={$db['host']};dbname={$db['name']};charset=utf8mb4";
                $pdo = new PDO($dsn, $db['user'], $db['pass'], [
                    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION
                ]);

                // Update or insert site name
                $stmt = $pdo->prepare("SELECT id FROM system_settings WHERE setting_key = 'site_name'");
                $stmt->execute();

                if ($stmt->fetch()) {
                    $pdo->prepare("UPDATE system_settings SET setting_value = ? WHERE setting_key = 'site_name'")
                        ->execute([$siteName]);
                } else {
                    $pdo->prepare("INSERT INTO system_settings (setting_key, setting_value, setting_description) VALUES ('site_name', ?, 'Website name')")
                        ->execute([$siteName]);
                }

                // Create admin user
                $hashedPassword = function_exists('hashPassword')
                    ? hashPassword($adminPassword)
                    : password_hash($adminPassword, PASSWORD_DEFAULT);

                // Check if user exists
                $stmt = $pdo->prepare("SELECT id FROM users WHERE username = ? OR email = ?");
                $stmt->execute([$adminUsername, $adminEmail]);

                if ($stmt->fetch()) {
                    // Update existing admin
                    $pdo->prepare("UPDATE users SET password = ?, role = 'admin', is_active = 1, admin_approved = 1, email_verified = 1 WHERE username = ? OR email = ?")
                        ->execute([$hashedPassword, $adminUsername, $adminEmail]);
                    writeLog("Updated existing admin user: $adminUsername");
                } else {
                    // Create new admin
                    $stmt = $pdo->prepare("
                        INSERT INTO users (username, email, password, first_name, last_name, role, is_active, admin_approved, email_verified, subscription_status)
                        VALUES (?, ?, ?, 'System', 'Administrator', 'admin', 1, 1, 1, 'active')
                    ");
                    $stmt->execute([$adminUsername, $adminEmail, $hashedPassword]);
                    writeLog("Created new admin user: $adminUsername");
                }

                // Durability gate: the tracked bootstrap loader must be present.
                // Without it every page returns a blank HTTP 500 (2026-12-02 outage).
                if (!is_file(BOOTSTRAP_FILE)) {
                    writeLog('Bootstrap loader missing: ' . BOOTSTRAP_FILE, 'ERROR');
                    jsonResponse(
                        false,
                        'Installation incomplete: config/env.php is missing from the uploaded package. '
                        . 'Re-upload the full release (config/env.php is required).'
                    );
                }

                // Create .env file
                if (!createEnvFile($db, $emailConfig, $siteName)) {
                    jsonResponse(false, 'Failed to create settings file. Check folder permissions.');
                }

                // Clear installation session
                unset($_SESSION['install_db']);
                unset($_SESSION['install_email']);
                unset($_SESSION['install_csrf']);

                writeLog("Installation completed successfully!");

                $postImportCheck = $_SESSION['post_import_check'] ?? null;
                jsonResponse(true, 'Installation completed successfully!', [
                    'admin_username' => $adminUsername,
                    'admin_email' => $adminEmail,
                    'post_import_check' => $postImportCheck
                ]);

            } catch (PDOException $e) {
                writeLog("Admin setup failed: " . $e->getMessage(), 'ERROR');
                jsonResponse(false, 'Failed to create admin account.');
            }
            break;

        // ====================================================================
        // Default - Unknown action
        // ====================================================================
        default:
            if (!empty($action)) {
                writeLog("Unknown action attempted: $action", 'WARNING');
            jsonResponse(false, 'Unknown action.');
            }
            // Empty action - do nothing (page load)
            break;
    }

} catch (Exception $e) {
    writeLog("Critical error: " . $e->getMessage(), 'ERROR');
    jsonResponse(false, 'Unexpected error. Please try again.');
}
?>
