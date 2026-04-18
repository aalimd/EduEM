<?php
/**
 * Hostinger Compatibility Layer
 * Ensures the application works properly on Hostinger shared hosting
 */

/**
 * Check if we're running on Hostinger
 */
function isHostingerEnvironment()
{
    $serverName = $_SERVER['SERVER_NAME'] ?? '';
    $httpHost = $_SERVER['HTTP_HOST'] ?? '';

    // Check for Hostinger-specific indicators
    $hostingerIndicators = [
        'hostinger',
        '000webhost',
        'hostingerapp.com',
        'temp-domains.com'
    ];

    foreach ($hostingerIndicators as $indicator) {
        if (
            strpos(strtolower($serverName), $indicator) !== false ||
            strpos(strtolower($httpHost), $indicator) !== false
        ) {
            return true;
        }
    }

    // Check for Hostinger IP ranges (common ranges)
    $remoteAddr = $_SERVER['REMOTE_ADDR'] ?? '';
    $hostingerIPs = [
        '31.170.',    // Hostinger IP range
        '185.224.',   // Hostinger IP range
        '145.14.',    // Hostinger IP range
        '194.5.'      // Hostinger IP range
    ];

    foreach ($hostingerIPs as $ipRange) {
        if (strpos($remoteAddr, $ipRange) === 0) {
            return true;
        }
    }

    return false;
}

/**
 * Get memory limit safely
 */
function getMemoryLimit()
{
    $memoryLimit = ini_get('memory_limit');
    if (preg_match('/^(\d+)(.)$/', $memoryLimit, $matches)) {
        $value = (int) $matches[1];
        $unit = strtolower($matches[2]);

        switch ($unit) {
            case 'g':
                $value *= 1024;
            case 'm':
                $value *= 1024;
            case 'k':
                $value *= 1024;
        }

        return $value;
    }

    return 128 * 1024 * 1024; // Default 128MB
}

/**
 * Check if we have sufficient resources
 */
function checkSystemResources()
{
    $issues = [];

    // Check memory limit
    $memoryLimit = getMemoryLimit();
    if ($memoryLimit < 64 * 1024 * 1024) { // Less than 64MB
        $issues[] = 'Low memory limit detected: ' . ini_get('memory_limit');
    }

    // Check execution time limit
    $timeLimit = ini_get('max_execution_time');
    if ($timeLimit > 0 && $timeLimit < 30) { // Less than 30 seconds
        $issues[] = 'Low execution time limit: ' . $timeLimit . ' seconds';
    }

    // Check upload limits
    $uploadMax = ini_get('upload_max_filesize');
    $postMax = ini_get('post_max_size');

    if ($uploadMax && strpos($uploadMax, 'M') !== false) {
        $uploadBytes = (int) $uploadMax * 1024 * 1024;
        if ($uploadBytes < 10 * 1024 * 1024) { // Less than 10MB
            $issues[] = 'Low upload limit: ' . $uploadMax;
        }
    }

    return $issues;
}

/**
 * Optimize database queries for shared hosting
 */
function optimizeQuery($query)
{
    // Add query hints for better performance on shared hosting
    if (stripos($query, 'SELECT') === 0) {
        // Add SQL_NO_CACHE to prevent caching issues
        if (stripos($query, 'SQL_NO_CACHE') === false) {
            $query = str_ireplace('SELECT', 'SELECT SQL_NO_CACHE', $query);
        }
    }

    return $query;
}

/**
 * Safe file operations for shared hosting
 */
function safeFileWrite($filename, $content)
{
    // Create directory if it doesn't exist
    $dir = dirname($filename);
    if (!is_dir($dir)) {
        mkdir($dir, 0755, true);
    }

    // Write file with proper permissions
    $tempFile = $filename . '.tmp';
    if (file_put_contents($tempFile, $content) !== false) {
        if (rename($tempFile, $filename)) {
            chmod($filename, 0644);
            return true;
        }
    }

    // Cleanup temp file if something went wrong
    if (file_exists($tempFile)) {
        unlink($tempFile);
    }

    return false;
}

/**
 * Get system information
 */
function getSystemInfo()
{
    return [
        'php_version' => PHP_VERSION,
        'server_software' => $_SERVER['SERVER_SOFTWARE'] ?? 'Unknown',
        'memory_limit' => ini_get('memory_limit'),
        'max_execution_time' => ini_get('max_execution_time'),
        'upload_max_filesize' => ini_get('upload_max_filesize'),
        'post_max_size' => ini_get('post_max_size'),
        'is_hostinger' => isHostingerEnvironment(),
        'document_root' => $_SERVER['DOCUMENT_ROOT'] ?? 'Unknown',
        'script_filename' => $_SERVER['SCRIPT_FILENAME'] ?? 'Unknown'
    ];
}

/**
 * Log system information for debugging
 */
function logSystemInfo()
{
    $info = getSystemInfo();
    $logMessage = "System Info: PHP " . $info['php_version'] .
        ", Memory: " . $info['memory_limit'] .
        ", Hostinger: " . ($info['is_hostinger'] ? 'Yes' : 'No');

    error_log($logMessage);
}

/**
 * Check if file operations are allowed
 */
function checkFilePermissions($path)
{
    $issues = [];

    // Check if path exists
    if (!file_exists($path)) {
        $issues[] = "Path does not exist: $path";
        return $issues;
    }

    // Check if readable
    if (!is_readable($path)) {
        $issues[] = "Path not readable: $path";
    }

    // Check if writable
    if (!is_writable($path)) {
        $issues[] = "Path not writable: $path";
    }

    // Check if executable (for directories)
    if (is_dir($path) && !is_executable($path)) {
        $issues[] = "Directory not executable: $path";
    }

    return $issues;
}

/**
 * Safe session handling for shared hosting
 */
function safeSessionStart()
{
    // Check if session is already started
    if (session_status() === PHP_SESSION_NONE) {
        // Set session configuration for shared hosting
        ini_set('session.gc_probability', 1);
        ini_set('session.gc_divisor', 100);
        ini_set('session.gc_maxlifetime', 3600); // 1 hour

        // Try to start session
        if (!session_start()) {
            error_log("Failed to start session");
            return false;
        }
    }

    return true;
}

function normalizeServerPath($path, $docRoot = '')
{
    $path = is_string($path) ? $path : '';
    if ($path === '') {
        return '/';
    }
    $path = str_replace('\\', '/', $path);
    if (strpos($path, '://') !== false) {
        $parts = parse_url($path);
        $path = $parts['path'] ?? '/';
    }
    if ($docRoot) {
        $docRoot = str_replace('\\', '/', $docRoot);
        if (strpos($path, $docRoot) === 0) {
            $path = substr($path, strlen($docRoot));
        }
    }
    $markers = ['/htdocs/', '/public_html/'];
    foreach ($markers as $marker) {
        $pos = strpos($path, $marker);
        if ($pos !== false) {
            $path = substr($path, $pos + strlen($marker));
            $path = '/' . ltrim($path, '/');
            break;
        }
    }
    $path = '/' . ltrim($path, '/');
    $path = preg_replace('#/+#', '/', $path);
    return $path;
}

function getNormalizedScriptName()
{
    $script = $_SERVER['SCRIPT_NAME'] ?? ($_SERVER['PHP_SELF'] ?? '');
    $docRoot = $_SERVER['DOCUMENT_ROOT'] ?? '';
    $normalized = normalizeServerPath($script, $docRoot);
    if ($normalized === '/' || strpos($normalized, '/Applications/') !== false || strpos($normalized, '/xamppfiles/') !== false) {
        $requestPath = parse_url($_SERVER['REQUEST_URI'] ?? '', PHP_URL_PATH) ?: '';
        if ($requestPath !== '') {
            $normalized = normalizeServerPath($requestPath, $docRoot);
        }
    }
    return $normalized;
}

function getAppBasePath()
{
    $docRoot = realpath($_SERVER['DOCUMENT_ROOT'] ?? '');
    $appRoot = realpath(dirname(__DIR__));
    if ($docRoot && $appRoot && $docRoot === $appRoot) {
        return '/';
    }
    if (class_exists('EnvLoader')) {
        $appUrl = EnvLoader::get('APP_URL', '');
        if (!empty($appUrl)) {
            $path = parse_url($appUrl, PHP_URL_PATH) ?: '';
            $path = '/' . trim($path, '/');
            return $path === '/' ? '/' : $path;
        }
    }
    return '';
}

/**
 * Clean up old files (for maintenance)
 */
function cleanupOldFiles($directory, $maxAge = 86400)
{ // 24 hours default
    if (!is_dir($directory)) {
        return 0;
    }

    $files = glob($directory . '/*');
    $deleted = 0;

    foreach ($files as $file) {
        if (is_file($file)) {
            $fileAge = time() - filemtime($file);
            if ($fileAge > $maxAge) {
                if (unlink($file)) {
                    $deleted++;
                }
            }
        }
    }

    return $deleted;
}

/**
 * Get database connection with Hostinger optimizations
 */
function getOptimizedDBConnection()
{
    static $pdo = null;

    if ($pdo === null) {
        try {
            // Database configuration
            $host = defined('DB_HOST') ? DB_HOST : 'localhost';
            $user = defined('DB_USER') ? DB_USER : 'root';
            $pass = defined('DB_PASS') ? DB_PASS : '';
            $name = defined('DB_NAME') ? DB_NAME : 'edu_platform_local';

            $dsn = "mysql:host=$host;dbname=$name;charset=utf8mb4";

            $options = [
                PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                PDO::ATTR_EMULATE_PREPARES => false,
                PDO::MYSQL_ATTR_INIT_COMMAND => "SET NAMES utf8mb4 COLLATE utf8mb4_unicode_ci"
            ];

            // Hostinger-specific optimizations
            if (isHostingerEnvironment()) {
                $options[PDO::MYSQL_ATTR_USE_BUFFERED_QUERY] = true;
                $options[PDO::ATTR_PERSISTENT] = false; // Disable persistent connections on shared hosting
            }

            $pdo = new PDO($dsn, $user, $pass, $options);

            // Set connection timeout for shared hosting
            $pdo->setAttribute(PDO::ATTR_TIMEOUT, 30);

        } catch (PDOException $e) {
            error_log("Database connection failed: " . $e->getMessage());
            throw new Exception("Database connection failed");
        }
    }

    return $pdo;
}

/**
 * Initialize Hostinger compatibility
 */
function initHostingerCompatibility()
{
    if (php_sapi_name() === 'cli') {
        return;
    }

    // Log system information
    logSystemInfo();

    // Check system resources
    $resourceIssues = checkSystemResources();
    if (!empty($resourceIssues)) {
        foreach ($resourceIssues as $issue) {
            error_log("Resource issue: $issue");
        }
    }

    // Set PHP configuration for shared hosting
    if (isHostingerEnvironment()) {
        // Error reporting handled by error_handler.php
        ini_set('log_errors', 1);
        ini_set('error_log', __DIR__ . '/../logs/php_errors.log');

        // Optimize for shared hosting
        ini_set('mysql.connect_timeout', 30);
        ini_set('default_socket_timeout', 30);
    }
}

// Initialize compatibility on include
initHostingerCompatibility();
?>
