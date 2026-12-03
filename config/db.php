<?php
/** @note PHP 8.4+ runtime target (EduBasic modernization) */
// Secure database configuration using environment variables with enhanced error handling
// Block direct web hits of this config file (include-only).
if (PHP_SAPI !== 'cli') {
    $dbScript = str_replace('\\', '/', (string) (__FILE__ ?? ''));
    $requestScript = str_replace('\\', '/', (string) ($_SERVER['SCRIPT_FILENAME'] ?? ''));
    if ($dbScript !== '' && $requestScript !== '' && realpath($dbScript) === realpath($requestScript)) {
        http_response_code(403);
        header('Content-Type: text/plain; charset=utf-8');
        header('X-Robots-Tag: noindex, nofollow');
        exit("403 Forbidden\n");
    }
}

// Fail with a clear, logged error if the bootstrap loader is missing, instead of a
// silent blank HTTP 500. `config/env.php` is tracked code (not secrets); if it is
// ever absent the deployment is incomplete. See docs: bootstrap durability.
$__edubasicEnvFile = __DIR__ . '/env.php';
if (!is_file($__edubasicEnvFile)) {
    $__edubasicEnvMsg = 'Bootstrap loader missing: ' . $__edubasicEnvFile
        . ' (config/env.php must be deployed; secrets live in .env).';
    if (function_exists('error_log')) {
        error_log($__edubasicEnvMsg);
    }
    $__edubasicLogDir = dirname(__DIR__) . '/logs';
    if (is_dir($__edubasicLogDir) && is_writable($__edubasicLogDir)) {
        @file_put_contents(
            $__edubasicLogDir . '/php_errors.log',
            '[' . date('Y-m-d H:i:s') . '] ' . $__edubasicEnvMsg . PHP_EOL,
            FILE_APPEND
        );
    }
    unset($__edubasicEnvMsg, $__edubasicLogDir, $__edubasicEnvFile);
    if (PHP_SAPI === 'cli') {
        fwrite(STDERR, "FATAL: " . 'config/env.php is missing; deployment incomplete.' . PHP_EOL);
        exit(1);
    }
    http_response_code(500);
    header('Content-Type: text/html; charset=utf-8');
    header('X-Robots-Tag: noindex, nofollow');
    exit('<!doctype html><html lang="en"><head><meta charset="utf-8">'
        . '<meta name="viewport" content="width=device-width, initial-scale=1">'
        . '<title>Configuration Error</title></head><body>'
        . '<h1>Configuration Error</h1>'
        . '<p>The application bootstrap file <code>config/env.php</code> is missing. '
        . 'This is a deployment problem, not a user error. Please contact the administrator.</p>'
        . '</body></html>');
}
unset($__edubasicEnvFile);

require_once __DIR__ . '/env.php';

// Composer autoload for Security\Secrets redaction helpers (optional if vendor missing)
$__edubasicComposer = dirname(__DIR__) . '/vendor/autoload.php';
if (is_file($__edubasicComposer)) {
    require_once $__edubasicComposer;
}
unset($__edubasicComposer);

// Auto-detect environment
$isLocal = EnvLoader::isLocal();
$isHostinger = EnvLoader::isHostinger();

// Database configuration - works for both local and Hostinger
// Database configuration - environment aware
if ($isLocal) {
    // Local development environment
    define('DB_HOST', EnvLoader::get('LOCAL_DB_HOST', EnvLoader::get('DB_HOST', 'localhost')));
    define('DB_USER', EnvLoader::get('LOCAL_DB_USER', EnvLoader::get('DB_USER', 'root')));
    define('DB_PASS', EnvLoader::get('LOCAL_DB_PASS', EnvLoader::get('DB_PASS', '')));
    define('DB_NAME', EnvLoader::get('LOCAL_DB_NAME', EnvLoader::get('DB_NAME', 'edu_platform_local')));
    define('DB_PORT', (string) EnvLoader::get('LOCAL_DB_PORT', EnvLoader::get('DB_PORT', '3306')));
    define('DB_SOCKET', (string) EnvLoader::get('LOCAL_DB_SOCKET', EnvLoader::get('DB_SOCKET', '/Applications/XAMPP/xamppfiles/var/mysql/mysql.sock')));
} else {
    // Production/Hostinger environment
    define('DB_HOST', EnvLoader::get('HOSTINGER_DB_HOST', EnvLoader::get('DB_HOST', 'localhost')));
    define('DB_USER', EnvLoader::get('HOSTINGER_DB_USER', EnvLoader::get('DB_USER')));
    define('DB_PASS', EnvLoader::get('HOSTINGER_DB_PASS', EnvLoader::get('DB_PASS', '')));
    define('DB_NAME', EnvLoader::get('HOSTINGER_DB_NAME', EnvLoader::get('DB_NAME')));
    define('DB_PORT', (string) EnvLoader::get('HOSTINGER_DB_PORT', EnvLoader::get('DB_PORT', '3306')));
    define('DB_SOCKET', (string) EnvLoader::get('HOSTINGER_DB_SOCKET', EnvLoader::get('DB_SOCKET', '')));

    // Validate that all required database credentials are set from .env only.
    // Production must never allow empty password (Hostinger always requires one).
    $passMissing = (DB_PASS === null || DB_PASS === '');
    if (!DB_HOST || !DB_USER || $passMissing || !DB_NAME) {
        $errorMsg = 'Database configuration error: missing HOSTINGER_DB_* or DB_* values in .env '
            . '(host/user/name/password). Credentials must never be hardcoded in PHP.';
        if (class_exists(\EduBasic\Security\Secrets::class)) {
            \EduBasic\Security\Secrets::log($errorMsg);
        } else {
            error_log($errorMsg);
        }

        if (!EnvLoader::isDebug()) {
            http_response_code(500);
            die("Database configuration error. Please contact administrator.");
        }
        die($errorMsg);
    }
}

/**
 * Database connection function with enhanced error handling for both environments
 *
 * @return PDO|null
 */
function getDB()
{
    static $pdo = null;

    if ($pdo === null) {
        $isLocal = EnvLoader::isLocal();
        $isHostinger = EnvLoader::isHostinger();

        $options = [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES => false,
            PDO::ATTR_STRINGIFY_FETCHES => false,
            PDO::MYSQL_ATTR_INIT_COMMAND => "SET NAMES utf8mb4 COLLATE utf8mb4_unicode_ci",
            PDO::ATTR_TIMEOUT => $isHostinger ? 60 : 10,
        ];
        // Disallow multi-statements on the wire when the driver supports it (PHP 8.x / mysqlnd).
        if (defined('PDO::MYSQL_ATTR_MULTI_STATEMENTS')) {
            $options[PDO::MYSQL_ATTR_MULTI_STATEMENTS] = false;
        }

        // Build ordered DSN candidates. Local XAMPP: prefer unix socket first so we
        // do not log a noisy failure for "localhost" → wrong default socket path.
        $dsnCandidates = [];
        if ($isLocal && defined('DB_SOCKET') && DB_SOCKET !== '' && is_string(DB_SOCKET)) {
            $dsnCandidates[] = 'mysql:unix_socket=' . DB_SOCKET . ';dbname=' . DB_NAME . ';charset=utf8mb4';
        }
        if ($isLocal) {
            $dsnCandidates[] = 'mysql:host=127.0.0.1;port=' . DB_PORT . ';dbname=' . DB_NAME . ';charset=utf8mb4';
        }
        $dsnCandidates[] = 'mysql:host=' . DB_HOST . ';dbname=' . DB_NAME . ';charset=utf8mb4';
        if ($isLocal) {
            $dsnCandidates[] = 'mysql:host=localhost;port=' . DB_PORT . ';dbname=' . DB_NAME . ';charset=utf8mb4';
        }
        if ($isHostinger) {
            foreach (['127.0.0.1', 'mysql', DB_HOST . '.hostinger.com'] as $altHost) {
                if ($altHost === DB_HOST) {
                    continue;
                }
                $dsnCandidates[] = 'mysql:host=' . $altHost . ';dbname=' . DB_NAME . ';charset=utf8mb4';
            }
        }
        $dsnCandidates = array_values(array_unique($dsnCandidates));

        $lastError = null;
        foreach ($dsnCandidates as $dsn) {
            try {
                if (EnvLoader::isDebug()) {
                    // Never log DB user/password — only a redacted DSN shape.
                    $safeDsn = class_exists(\EduBasic\Security\Secrets::class)
                        ? \EduBasic\Security\Secrets::redactDsn($dsn)
                        : preg_replace('/(unix_socket=)[^;]+/i', '$1[SOCKET]', $dsn);
                    error_log('Attempting database connection (credentials from .env only): ' . $safeDsn);
                }
                $pdo = new PDO($dsn, DB_USER, DB_PASS, $options);
                if (EnvLoader::isDebug()) {
                    error_log('Database connection successful');
                }
                break;
            } catch (PDOException $e) {
                $lastError = $e;
                if (EnvLoader::isDebug()) {
                    $msg = $e->getMessage();
                    if (class_exists(\EduBasic\Security\Secrets::class)) {
                        $msg = \EduBasic\Security\Secrets::redact($msg);
                    }
                    error_log('Database connection attempt failed: ' . $msg);
                }
                $pdo = null;
            }
        }

        if ($pdo === null) {
            $lastMsg = $lastError ? $lastError->getMessage() : '';
            if ($lastMsg !== '' && class_exists(\EduBasic\Security\Secrets::class)) {
                $lastMsg = \EduBasic\Security\Secrets::redact($lastMsg);
            }
            // Never put raw PDO text (can include host/user hints) into shared logs without redaction.
            $errorMsg = 'All database connection attempts failed.'
                . ($lastMsg !== '' ? (' Last error: ' . $lastMsg) : '');
            if (class_exists(\EduBasic\Security\Secrets::class)) {
                \EduBasic\Security\Secrets::log($errorMsg);
            } else {
                error_log($errorMsg);
            }
            if (EnvLoader::isDebug()) {
                throw new PDOException($errorMsg);
            }
            // Production: return null so callers can show a friendly message
            // instead of an uncaught exception / generic Server Error page.
            return null;
        }
    }

    return $pdo;
}

function testDBConnection()
{
    try {
        $db = getDB();
        if ($db === null) {
            return false;
        }
        $stmt = $db->prepare("SELECT 1");
        $stmt->execute();
        return true;
    } catch (PDOException $e) {
        $msg = $e->getMessage();
        if (class_exists(\EduBasic\Security\Secrets::class)) {
            \EduBasic\Security\Secrets::log('Database connection test failed: ' . $msg);
        } else {
            error_log('Database connection test failed');
        }
        return false;
    }
}

function healthCheck()
{
    $result = [
        'database' => testDBConnection(),
        'environment' => EnvLoader::isLocal() ? 'local' : (EnvLoader::isHostinger() ? 'hostinger' : 'production'),
        'timestamp' => date('Y-m-d H:i:s')
    ];
    return $result;
}
