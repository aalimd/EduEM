<?php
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
            strpos(strtolower($documentRoot), 'xampp') !== false ||
            strpos(strtolower($documentRoot), 'htdocs') !== false ||
            strpos(strtolower($serverName), 'localhost') !== false ||
            strpos(strtolower($serverName), '127.0.0.1') !== false;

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
                    if (strpos(trim($line), '#') === 0 || strpos(trim($line), '//') === 0) {
                        continue;
                    }
                    if (strpos($line, '=') !== false) {
                        list($key, $value) = explode('=', $line, 2);
                        $key = trim($key);
                        $value = trim($value);
                        if (
                            (strpos($value, '"') === 0 && strrpos($value, '"') === strlen($value) - 1) ||
                            (strpos($value, "'") === 0 && strrpos($value, "'") === strlen($value) - 1)
                        ) {
                            $value = substr($value, 1, -1);
                        }
                        self::$vars[$key] = $value;
                    }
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
                // Skip comments
                if (strpos(trim($line), '#') === 0 || strpos(trim($line), '//') === 0) {
                    continue;
                }

                // Parse key=value pairs
                if (strpos($line, '=') !== false) {
                    list($key, $value) = explode('=', $line, 2);
                    $key = trim($key);
                    $value = trim($value);

                    // Remove quotes if present
                    if (
                        (strpos($value, '"') === 0 && strrpos($value, '"') === strlen($value) - 1) ||
                        (strpos($value, "'") === 0 && strrpos($value, "'") === strlen($value) - 1)
                    ) {
                        $value = substr($value, 1, -1);
                    }

                    self::$vars[$key] = $value;

                    // Set in $_ENV and putenv for compatibility
                    $_ENV[$key] = $value;
                    putenv("$key=$value");
                }
            }
        }

        self::$loaded = true;
        return true;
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

// Deployment Key (Added for CI/CD Security)
if (!defined('DEPLOY_KEY')) {
    define('DEPLOY_KEY', 'EduSec_2026_Tr#9Xm$KLP');
}

// ZeptoMail SMTP Configuration (Must be set BEFORE EnvLoader::load)
$zeptoConfig = [
    'MAIL_MAILER' => 'smtp',
    'MAIL_HOST' => 'smtp.zeptomail.com',
    'MAIL_PORT' => '587',
    'MAIL_USERNAME' => 'emailapikey',
    'MAIL_PASSWORD' => 'wSsVR61x8xL5Bv14nmf8c79pmAgBAwmnQR8rjleg7SWtS/2ToMc/xUHHU1KuFKdNRWZoRmAS8b18kB9R1WEKhot+m18FWyiF9mqRe1U4J3x17qnvhDzPWG1bkhCKJYIOzwtrnGlgFcgg+g==',
    'MAIL_ENCRYPTION' => 'tls',
    'MAIL_FROM_ADDRESS' => 'noreply@aamd.sa',
    'MAIL_FROM_NAME' => 'Edu EM Platform'
];

foreach ($zeptoConfig as $key => $value) {
    putenv("$key=$value");
    $_ENV[$key] = $value;
    $_SERVER[$key] = $value; // Final fallback
}

// Auto-load environment variables
EnvLoader::load();

// End of file