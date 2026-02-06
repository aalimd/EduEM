<?php
/**
 * Session Performance Optimizer
 * Enhances session handling for better performance on shared hosting
 */

require_once __DIR__ . '/../config/env.php';

class SessionOptimizer
{
    private static $optimized = false;

    /**
     * Optimize session configuration for performance
     */
    public static function optimize()
    {
        if (self::$optimized) {
            return true;
        }

        try {
            // Only optimize if sessions aren't already active and headers haven't been sent
            if (session_status() === PHP_SESSION_NONE && !headers_sent()) {
                // Set optimal session configuration
                ini_set('session.gc_probability', 1);
                ini_set('session.gc_divisor', 100);
                ini_set('session.gc_maxlifetime', 1800); // 30 minutes

                // Use files for session storage (better for shared hosting)
                if (!ini_get('session.save_handler') || ini_get('session.save_handler') === 'files') {
                    $sessionPath = ini_get('session.save_path');
                    if (empty($sessionPath)) {
                        $sessionPath = sys_get_temp_dir();
                    }

                    // Ensure session directory exists and is writable
                    if (!is_dir($sessionPath)) {
                        @mkdir($sessionPath, 0755, true);
                    }

                    if (is_writable($sessionPath)) {
                        session_save_path($sessionPath);
                    }
                }

                // Set secure cookie parameters
                ini_set('session.cookie_httponly', 1);
                ini_set('session.use_only_cookies', 1);
                ini_set('session.cookie_secure', EnvLoader::isProduction() ? 1 : 0);
                ini_set('session.cookie_samesite', 'Lax');
                ini_set('session.cookie_lifetime', 0);

                // Use SHA-256 for session ID generation if available
                if (function_exists('hash_algos') && in_array('sha256', hash_algos())) {
                    ini_set('session.hash_function', 'sha256');
                    ini_set('session.entropy_length', 32);
                }
            }

            self::$optimized = true;
            return true;

        } catch (Exception $e) {
            error_log("Session optimization failed: " . $e->getMessage());
            return false;
        }
    }

    /**
     * Clean up old session files
     */
    public static function cleanupOldSessions()
    {
        try {
            $sessionPath = session_save_path();
            if (!$sessionPath || !is_dir($sessionPath)) {
                return false;
            }

            $files = glob($sessionPath . '/sess_*');
            $deleted = 0;
            $maxAge = 86400; // 24 hours

            foreach ($files as $file) {
                if (is_file($file) && (time() - filemtime($file)) > $maxAge) {
                    if (@unlink($file)) {
                        $deleted++;
                    }
                }
            }

            if ($deleted > 0) {
                error_log("Cleaned up $deleted old session files");
            }

            return $deleted;

        } catch (Exception $e) {
            error_log("Session cleanup failed: " . $e->getMessage());
            return false;
        }
    }

    /**
     * Get session statistics
     */
    public static function getSessionStats()
    {
        $stats = [
            'session_save_path' => session_save_path(),
            'session_name' => session_name(),
            'session_id_length' => strlen(session_id()),
            'gc_probability' => ini_get('session.gc_probability'),
            'gc_divisor' => ini_get('session.gc_divisor'),
            'gc_maxlifetime' => ini_get('session.gc_maxlifetime'),
            'cookie_lifetime' => ini_get('session.cookie_lifetime'),
            'use_only_cookies' => ini_get('session.use_only_cookies'),
            'hash_function' => ini_get('session.hash_function'),
            'active_sessions' => 0
        ];

        // Count active session files
        $sessionPath = session_save_path();
        if ($sessionPath && is_dir($sessionPath)) {
            $files = glob($sessionPath . '/sess_*');
            $stats['active_sessions'] = count($files);
        }

        return $stats;
    }

    /**
     * Regenerate session ID safely
     */
    public static function regenerateId()
    {
        try {
            // Only regenerate if session is active
            if (session_status() === PHP_SESSION_ACTIVE) {
                // Preserve session data during regeneration
                $oldData = $_SESSION;

                if (@session_regenerate_id(true)) {
                    // Restore session data
                    $_SESSION = $oldData;
                    return true;
                }
            }
            return false;
        } catch (Exception $e) {
            error_log("Session ID regeneration failed: " . $e->getMessage());
            return false;
        }
    }
}

// Auto-optimize sessions when included
SessionOptimizer::optimize();
?>