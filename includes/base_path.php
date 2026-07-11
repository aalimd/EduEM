<?php
/** @note PHP 8.4+ runtime target (EduBasic modernization) */
/**
 * Dynamic Base Path Calculator
 * Calculates the base path automatically based on the environment
 * Works for both XAMPP local and Hostinger
 * 
 * @version 1.0.0
 */

/**
 * Get the base path for the application
 * Priority:
 * 1. APP_URL from .env (most reliable)
 * 2. Auto-detection from server variables (fallback)
 * 3. Root path '/' (last resort)
 * 
 * @return string Base path with leading and trailing slashes (e.g., '/EduBasic/' or '/')
 */
function getBasePath()
{
    static $basePath = null;

    // Return cached value if already calculated
    if ($basePath !== null) {
        return $basePath;
    }

    $docRoot = realpath($_SERVER['DOCUMENT_ROOT'] ?? '');
    $appRoot = realpath(dirname(__DIR__));
    if ($docRoot && $appRoot && $docRoot === $appRoot) {
        $basePath = '/';
        return $basePath;
    }

    // Priority 1: Get from APP_URL in .env (most reliable method)
    if (class_exists('EnvLoader')) {
        $appUrl = EnvLoader::get('APP_URL', '');
        if (!empty($appUrl)) {
            $parsedPath = parse_url($appUrl, PHP_URL_PATH);

            // If path exists and is not just root
            if ($parsedPath && $parsedPath !== '/') {
                $basePath = '/' . trim($parsedPath, '/') . '/';
                return $basePath;
            }

            // If path is root or empty, application is at domain root
            if ($parsedPath === '/' || empty($parsedPath)) {
                $basePath = '/';
                return $basePath;
            }
        }
    }

    // Priority 2: Auto-detect from SCRIPT_NAME (fallback for when .env is not fully configured)
    $scriptName = $_SERVER['SCRIPT_NAME'] ?? '';

    if (!empty($scriptName)) {
        // Extract the application directory from script path
        // Example: /EduBasic/admin/dashboard.php -> /EduBasic/
        $pathParts = explode('/', trim($scriptName, '/'));

        if (count($pathParts) > 1) {
            $potentialBase = $pathParts[0];

            // Make sure it's the app folder, not a PHP subfolder
            $appSubfolders = ['admin', 'auth', 'student', 'instructor', 'mentor', 'supervisor', 'api', 'includes', 'config', 'install', 'assets', 'css', 'courses'];

            if (!in_array(strtolower($potentialBase), $appSubfolders)) {
                $basePath = '/' . $potentialBase . '/';
                return $basePath;
            }
        }
    }

    // Priority 3: Try to detect from DOCUMENT_ROOT and __DIR__
    $docRoot = $_SERVER['DOCUMENT_ROOT'] ?? '';
    $currentDir = dirname(__DIR__); // Parent of includes/ = application root

    if (!empty($docRoot) && !empty($currentDir) && strpos($currentDir, $docRoot) === 0) {
        $relativePath = substr($currentDir, strlen($docRoot));
        if (!empty($relativePath) && $relativePath !== '/') {
            $basePath = '/' . trim($relativePath, '/') . '/';
            return $basePath;
        }
    }

    // Priority 4: Default to root (for applications installed at domain root)
    $basePath = '/';
    return $basePath;
}

/**
 * Get the full base URL for the application
 * 
 * @return string Full URL (e.g., 'https://example.com/EduBasic/')
 */
function getBaseUrl()
{
    // First try APP_URL from .env
    if (class_exists('EnvLoader')) {
        $appUrl = EnvLoader::get('APP_URL', '');
        if (!empty($appUrl)) {
            $docRoot = realpath($_SERVER['DOCUMENT_ROOT'] ?? '');
            $appRoot = realpath(dirname(__DIR__));
            if ($docRoot && $appRoot && $docRoot === $appRoot) {
                $parsed = parse_url($appUrl);
                $scheme = $parsed['scheme'] ?? 'http';
                $host = $parsed['host'] ?? ($_SERVER['HTTP_HOST'] ?? 'localhost');
                $port = isset($parsed['port']) ? ':' . $parsed['port'] : '';
                return $scheme . '://' . $host . $port . '/';
            }
            return rtrim($appUrl, '/') . '/';
        }
    }

    // Fallback: build from server variables
    $scheme = 'http';

    // Check for HTTPS
    if (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') {
        $scheme = 'https';
    } elseif (!empty($_SERVER['HTTP_X_FORWARDED_PROTO']) && $_SERVER['HTTP_X_FORWARDED_PROTO'] === 'https') {
        $scheme = 'https';
    } elseif (!empty($_SERVER['SERVER_PORT']) && $_SERVER['SERVER_PORT'] == 443) {
        $scheme = 'https';
    }

    $host = $_SERVER['HTTP_HOST'] ?? $_SERVER['SERVER_NAME'] ?? 'localhost';

    return $scheme . '://' . $host . getBasePath();
}

/**
 * Get the RewriteBase value for .htaccess
 * 
 * @return string RewriteBase path (e.g., '/EduBasic/' or '/')
 */
function getRewriteBase()
{
    return getBasePath();
}

/**
 * Check if the application is running in a subdirectory
 * 
 * @return bool True if running in subdirectory, false if at root
 */
function isInSubdirectory()
{
    return getBasePath() !== '/';
}

/**
 * Convert a relative path to absolute URL
 * 
 * @param string $relativePath Path relative to application root (e.g., 'admin/dashboard.php')
 * @return string Full URL
 */
function toAbsoluteUrl($relativePath)
{
    return getBaseUrl() . ltrim($relativePath, '/');
}

/**
 * Convert a URL/path to a "clean" URL by removing a trailing ".php".
 * Preserves query strings and fragments (e.g. "page.php?x=1" -> "page?x=1").
 */
if (!function_exists('toCleanUrl')) {
    function toCleanUrl($url)
    {
        return preg_replace('/\\.php(?=($|\\?|#))/', '', (string) $url);
    }
}
