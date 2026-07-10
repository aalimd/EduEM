<?php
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

require_once __DIR__ . '/env.php';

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

    // Validate that all required database credentials are set
    if (!DB_HOST || !DB_USER || DB_PASS === null || !DB_NAME) {
        $errorMsg = "Database configuration error: Missing required environment variables. ";
        $errorMsg .= "Please set HOSTINGER_DB_* variables in your .env file.";
        error_log($errorMsg);

        if (!EnvLoader::isDebug()) {
            http_response_code(500);
            die("Database configuration error. Please contact administrator.");
        } else {
            die($errorMsg);
        }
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

        try {
            // Primary connection attempt
            $dsn = "mysql:host=" . DB_HOST . ";dbname=" . DB_NAME . ";charset=utf8mb4";
            $options = [
                PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                PDO::ATTR_EMULATE_PREPARES => false,
                PDO::MYSQL_ATTR_INIT_COMMAND => "SET NAMES utf8mb4 COLLATE utf8mb4_unicode_ci",
                PDO::ATTR_TIMEOUT => $isHostinger ? 60 : 10 // Longer timeout for Hostinger
            ];

            if (EnvLoader::isDebug()) {
                error_log("Attempting database connection to " . DB_HOST . " with user " . DB_USER);
            }

            $pdo = new PDO($dsn, DB_USER, DB_PASS, $options);

            if (EnvLoader::isDebug()) {
                error_log("Database connection successful");
            }

        } catch (PDOException $e) {
            // Log the primary error
            error_log("Primary database connection failed: " . $e->getMessage());

            // Local XAMPP often uses a socket outside the default PDO path.
            if ($isLocal) {
                $localAttempts = [];

                if (DB_SOCKET !== '') {
                    $localAttempts[] = "mysql:unix_socket=" . DB_SOCKET . ";dbname=" . DB_NAME . ";charset=utf8mb4";
                }
                $localAttempts[] = "mysql:host=127.0.0.1;port=" . DB_PORT . ";dbname=" . DB_NAME . ";charset=utf8mb4";
                $localAttempts[] = "mysql:host=localhost;port=" . DB_PORT . ";dbname=" . DB_NAME . ";charset=utf8mb4";

                foreach (array_unique($localAttempts) as $attemptDsn) {
                    try {
                        if (EnvLoader::isDebug()) {
                            error_log("Trying local fallback DSN: {$attemptDsn}");
                        }
                        $pdo = new PDO($attemptDsn, DB_USER, DB_PASS, $options);
                        error_log("Database connected using local fallback DSN");
                        break;
                    } catch (PDOException $e2) {
                        if (EnvLoader::isDebug()) {
                            error_log("Local fallback failed: " . $e2->getMessage());
                        }
                        continue;
                    }
                }
            }

            // Try alternative hosts on Hostinger
            if ($pdo === null && $isHostinger) {
                $alternativeHosts = ['127.0.0.1', 'mysql', DB_HOST . '.hostinger.com'];

                foreach ($alternativeHosts as $altHost) {
                    if ($altHost === DB_HOST)
                        continue; // Skip if same as primary

                    try {
                        if (EnvLoader::isDebug()) {
                            error_log("Trying alternative host: {$altHost}");
                        }
                        $dsn = "mysql:host={$altHost};dbname=" . DB_NAME . ";charset=utf8mb4";
                        $pdo = new PDO($dsn, DB_USER, DB_PASS, $options);
                        error_log("Database connected using alternative host: {$altHost}");
                        break;
                    } catch (PDOException $e2) {
                        if (EnvLoader::isDebug()) {
                            error_log("Alternative host {$altHost} failed: " . $e2->getMessage());
                        }
                        continue;
                    }
                }
            }

            // If all attempts failed, throw exception or handle gracefully
            if ($pdo === null) {
                $errorMsg = "All database connection attempts failed. Last error: " . $e->getMessage();
                error_log($errorMsg);

                if (EnvLoader::isDebug()) {
                    throw new PDOException($errorMsg);
                } else {
                    // In production, show friendly error message
                    // We can't easily redirect here as headers might be sent, so we die with a message
                    // The global error handler will catch this if it was an exception, but since we're in a function returning a value...
                    // Actually, throwing an exception is best for the global handler to catch
                    throw new PDOException("Database connection unavailable");
                }
            }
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
        error_log("Database connection test failed: " . $e->getMessage());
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
