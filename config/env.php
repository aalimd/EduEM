<?php
/** @note PHP 8.4+ runtime target (EduBasic modernization) */
// Block direct web hits of this config file (include-only).
if (PHP_SAPI !== 'cli') {
    $envScript = str_replace('\\', '/', (string) (__FILE__ ?? ''));
    $requestScript = str_replace('\\', '/', (string) ($_SERVER['SCRIPT_FILENAME'] ?? ''));
    if ($envScript !== '' && $requestScript !== '' && @realpath($envScript) === @realpath($requestScript)) {
        http_response_code(403);
        header('Content-Type: text/plain; charset=utf-8');
        header('X-Robots-Tag: noindex, nofollow');
        exit("403 Forbidden\n");
    }
}

// Load EduBasic\* classes for every entry point that requires env.php
// (login, reset_password, APIs, etc.) — works with or without vendor/.
$__edubasicAutoload = dirname(__DIR__) . '/includes/edubasic_autoload.php';
if (is_file($__edubasicAutoload)) {
    require_once $__edubasicAutoload;
}
unset($__edubasicAutoload);

/**
 * Environment Variables Loader
 * Securely loads environment variables for the application
 * Compatible with Hostinger shared hosting
 */

class EnvLoader
{
    private static $loaded = false;
    private static $vars = [];
    private static $isLocal = null;
    private static $isHostinger = null;

    /**
     * Auto-detect if running locally or on Hostinger
     */
    public static function detectEnvironment()
    {
        if (self::$isLocal !== null) {
            return self::$isLocal;
        }

        $httpHost = $_SERVER['HTTP_HOST'] ?? '';
        $serverName = $_SERVER['SERVER_NAME'] ?? '';
        $documentRoot = $_SERVER['DOCUMENT_ROOT'] ?? '';
        $isCli = PHP_SAPI === 'cli' || PHP_SAPI === 'cli-server';

        // Check for local development indicators
        $localIndicators = [
            'localhost',
            '127.0.0.1',
            '::1',
            'xampp',
            'htdocs',
            'local',
            'dev',
            'test'
        ];

        // Check if running locally
        $isLocal = $isCli ||
            in_array(strtolower($httpHost), $localIndicators) ||
            str_contains(strtolower($documentRoot), 'xampp') ||
            str_contains(strtolower($documentRoot), 'htdocs') ||
            str_contains(strtolower($serverName), 'localhost') ||
            str_contains(strtolower($serverName), '127.0.0.1');

        // Check for Hostinger indicators
        $hostingerIndicators = [
            'hostinger',
            '000webhost',
            'hostingerapp.com',
            'temp-domains.com',
            'hpanel.hostinger.com'
        ];

        $isHostinger = false;
        foreach ($hostingerIndicators as $indicator) {
            if (
                strpos(strtolower($httpHost), $indicator) !== false ||
                strpos(strtolower($serverName), $indicator) !== false ||
                strpos(strtolower($documentRoot), $indicator) !== false
            ) {
                $isHostinger = true;
                break;
            }
        }

        // Check for Hostinger document root pattern: /home/u[0-9]+/domains/
        // This pattern is common in Hostinger shared hosting
        if (!$isHostinger && preg_match('#/home/u\d+/domains/#', $documentRoot)) {
            $isHostinger = true;
        }

        // Check for Hostinger user ID pattern in document root (u857148016, etc.)
        if (!$isHostinger && preg_match('#/home/u\d+#', $documentRoot)) {
            $isHostinger = true;
        }

        // If explicitly set in .env, use that (but load first, avoiding circular dependency)
        if (!self::$loaded) {
            // Load without calling detectEnvironment again
            $baseDir = dirname(__FILE__) . '/..';
            $envFile = $baseDir . '/.env';

            if (file_exists($envFile)) {
                $lines = file($envFile, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
                foreach ($lines as $line) {
                    $parsed = self::parseEnvLine($line);
                    if ($parsed === null) {
                        continue;
                    }
                    self::$vars[$parsed[0]] = $parsed[1];
                }
            }
        }

        $envHostinger = isset(self::$vars['HOSTINGER_MODE']) ? self::$vars['HOSTINGER_MODE'] : null;
        if ($envHostinger !== null) {
            $isHostinger = ($envHostinger === 'true' || $envHostinger === '1');
            $isLocal = !$isHostinger;
        }

        // If Hostinger was detected by pattern but .env says local, prioritize .env
        // But if .env doesn't exist or HOSTINGER_MODE is not set, use pattern detection
        if ($isHostinger && $envHostinger === null) {
            // Pattern detected Hostinger but .env doesn't have HOSTINGER_MODE
            // This is fine - use pattern detection
        }

        self::$isLocal = $isLocal;
        self::$isHostinger = $isHostinger;

        return self::$isLocal;
    }

    /**
     * Check if running locally
     */
    public static function isLocal()
    {
        self::detectEnvironment();
        return self::$isLocal;
    }

    /**
     * Check if running on Hostinger
     */
    public static function isHostinger()
    {
        self::detectEnvironment();
        return self::$isHostinger;
    }

    /**
     * Load environment variables from .env file
     */
    public static function load($envFile = null)
    {
        if (self::$loaded) {
            return true;
        }

        $baseDir = dirname(__FILE__) . '/..';

        if ($envFile === null) {
            $envFile = $baseDir . '/.env';
        }

        if (!file_exists($envFile)) {
            $fallbacks = [
                $baseDir . '/.env.example',
                dirname(__FILE__) . '/env.example'
            ];

            foreach ($fallbacks as $fallback) {
                if (file_exists($fallback)) {
                    $envFile = $fallback;
                    break;
                }
            }
        }

        if (file_exists($envFile)) {
            $lines = file($envFile, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);

            foreach ($lines as $line) {
                $parsed = self::parseEnvLine($line);
                if ($parsed === null) {
                    continue;
                }

                [$key, $value] = $parsed;
                self::$vars[$key] = $value;

                // Set in $_ENV and putenv for compatibility
                $_ENV[$key] = $value;
                putenv("$key=$value");
            }
        }

        self::$loaded = true;
        return true;
    }

    /**
     * Parse a single .env line into [key, value] or null if not a assignment.
     * Supports quoted values and trailing inline comments outside quotes.
     *
     * @return array{0:string,1:string}|null
     */
    private static function parseEnvLine($line)
    {
        $line = trim((string) $line);
        if ($line === '' || $line[0] === '#' || strpos($line, '//') === 0) {
            return null;
        }

        if (!str_contains($line, '=')) {
            return null;
        }

        list($key, $value) = explode('=', $line, 2);
        $key = trim($key);
        if ($key === '' || !preg_match('/^[A-Za-z_][A-Za-z0-9_]*$/', $key)) {
            return null;
        }

        $value = trim($value);

        // Double-quoted value
        if ($value !== '' && $value[0] === '"') {
            if (preg_match('/^"((?:\\\\.|[^"\\\\])*)"/', $value, $m)) {
                $value = stripcslashes($m[1]);
            } else {
                // Unclosed quote — take rest after first quote (fail closed to empty for secrets safety)
                $value = substr($value, 1);
            }
        } elseif ($value !== '' && $value[0] === "'") {
            // Single-quoted value (no escape expansion)
            if (preg_match("/^'([^']*)'/", $value, $m)) {
                $value = $m[1];
            } else {
                $value = substr($value, 1);
            }
        } else {
            // Unquoted: strip inline comments
            if (preg_match('/\s+#/', $value)) {
                $value = preg_replace('/\s+#.*$/', '', $value);
            }
            if (preg_match('/\s+\/\//', $value)) {
                $value = preg_replace('/\s+\/\/.*$/', '', $value);
            }
            $value = trim((string) $value);
        }

        return [$key, $value];
    }

    /**
     * Get environment variable with fallback
     */
    public static function get($key, $default = null)
    {
        self::load();

        // Check our loaded vars first
        if (isset(self::$vars[$key])) {
            return self::$vars[$key];
        }

        // Check $_ENV
        if (isset($_ENV[$key])) {
            return $_ENV[$key];
        }

        // Check getenv
        $value = getenv($key);
        if ($value !== false) {
            return $value;
        }

        return $default;
    }

    /**
     * Check if running in debug mode
     */
    public static function isDebug()
    {
        // Auto-enable debug mode locally
        if (self::isLocal()) {
            return self::get('APP_DEBUG', 'true') === 'true';
        }
        return self::get('APP_DEBUG', 'false') === 'true';
    }

    /**
     * Check if running in production
     */
    public static function isProduction()
    {
        return !self::isLocal() && self::get('APP_ENV', 'production') === 'production';
    }
}

// Auto-load environment variables
EnvLoader::load();

// Deployment key must come from environment (.env or server env vars).
if (!defined('DEPLOY_KEY')) {
    define('DEPLOY_KEY', (string) EnvLoader::get('DEPLOY_KEY', ''));
}

/**
 * Durable error logging.
 *
 * The 2026-12-02 outage was a blank HTTP 500 with no trace because the server's
 * php.ini had log_errors=Off and nothing forced a writable error_log path before
 * the fatal. This runs on every request (before any error can occur in app code)
 * so failures are ALWAYS recorded to a known file, regardless of php.ini:
 *   - display_errors is forced off (never leak internals to users);
 *   - log_errors is forced on;
 *   - error_log points at logs/php_errors.log.
 * Only active for web requests; CLI (tests, cron) keeps its own settings.
 */
if (PHP_SAPI !== 'cli') {
    $__edubasicLogDir = dirname(__DIR__) . '/logs';
    if (is_dir($__edubasicLogDir) && is_writable($__edubasicLogDir)) {
        @ini_set('log_errors', '1');
        @ini_set('error_log', $__edubasicLogDir . '/php_errors.log');
        // Never display errors unless explicitly in debug mode.
        @ini_set('display_errors', EnvLoader::isDebug() ? '1' : '0');
    } else {
        // Directory missing/unwritable: at minimum keep logging enabled so the
        // error reaches the SAPI log rather than vanishing.
        @ini_set('log_errors', '1');
        @ini_set('display_errors', '0');
    }
    unset($__edubasicLogDir);
}

// End of file
