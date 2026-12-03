<?php
/** @note PHP 8.4+ runtime target (EduBasic modernization) */
/**
 * System Settings Helper
 * Consolidated system settings management functions
 * Centralizes all system configuration operations
 */

require_once __DIR__ . '/../config/db.php';
// CSP nonce helpers (this file is included by nearly every HTML entry point).
require_once __DIR__ . '/csp.php';

/**
 * System Settings Cache
 * Global cache to prevent repeated database queries
 */
if (!isset($GLOBALS['_system_settings_cache'])) {
    $GLOBALS['_system_settings_cache'] = [];
}

/**
 * Get a system setting value
 * Priority: Environment Variables > Database > Default
 *
 * @param string $key Setting key
 * @param mixed $default Default value if not found
 * @return mixed Setting value or default
 */
if (!function_exists('getSystemSetting')) {
    function getSystemSetting($key, $default = null)
    {
        // Check cache first
        if (isset($GLOBALS['_system_settings_cache'][$key])) {
            return $GLOBALS['_system_settings_cache'][$key];
        }

        $databaseFirstKeys = [
            'subscription_system_enabled',
            'subscription_required_for_registration',
            'subscription_activation_required',
            'default_subscription_plan',
        ];
        $preferDatabase = in_array($key, $databaseFirstKeys, true);

        // Try environment variables first (highest priority) for regular settings.
        // Subscription-control settings are admin-managed and must honor the database first.
        $envKey = strtoupper($key);
        if (!$preferDatabase && class_exists('EnvLoader')) {
            $envValue = EnvLoader::get($envKey, null);
            if ($envValue !== null) {
                $GLOBALS['_system_settings_cache'][$key] = $envValue;
                return $envValue;
            }
        }

        // Try database
        try {
            $db = getDB();
            if ($db) {
                $stmt = $db->prepare("SELECT setting_value FROM system_settings WHERE setting_key = ?");
                $stmt->execute([$key]);
                $result = $stmt->fetch(PDO::FETCH_ASSOC);

                if ($result) {
                    $value = $result['setting_value'];
                    $GLOBALS['_system_settings_cache'][$key] = $value;
                    return $value;
                }
            }
        } catch (PDOException $e) {
            error_log("System settings table error: " . $e->getMessage());
        }

        // For admin-controlled subscription settings, only fall back to env if the DB value is absent.
        if ($preferDatabase && class_exists('EnvLoader')) {
            $envValue = EnvLoader::get($envKey, null);
            if ($envValue !== null) {
                $GLOBALS['_system_settings_cache'][$key] = $envValue;
                return $envValue;
            }
        }

        // Return default if not found
        $GLOBALS['_system_settings_cache'][$key] = $default;
        return $default;
    }
}

if (!function_exists('getAppBrandName')) {
    function getAppBrandName($default = 'EM Edu Platform')
    {
        $fallback = class_exists('EnvLoader') ? (string) EnvLoader::get('APP_NAME', $default) : $default;
        $siteName = trim((string) getSystemSetting('site_name', $fallback));
        return $siteName !== '' ? $siteName : $fallback;
    }
}

if (!function_exists('getAppLearningName')) {
    function getAppLearningName($default = 'EM Edu Learning')
    {
        $appName = trim((string) getAppBrandName(str_replace('Learning', 'Platform', $default)));
        if ($appName === '') {
            return $default;
        }

        if (preg_match('/\bPlatform\b/i', $appName)) {
            return preg_replace('/\bPlatform\b/i', 'Learning', $appName, 1) ?: $appName;
        }

        return $appName;
    }
}

if (!function_exists('getAppTeamLabel')) {
    function getAppTeamLabel($suffix = 'Team')
    {
        $appName = trim((string) getAppBrandName());
        $suffix = trim((string) $suffix);
        return $suffix === '' ? $appName : $appName . ' ' . $suffix;
    }
}

if (!function_exists('getAppPageTitle')) {
    function getAppPageTitle($pageTitle = null)
    {
        $appName = getAppBrandName();
        $pageTitle = trim((string) $pageTitle);
        return $pageTitle !== '' ? $pageTitle . ' - ' . $appName : $appName;
    }
}

/**
 * Update a system setting value
 *
 * @param string $key Setting key
 * @param mixed $value Setting value
 * @param string|null $description Optional description
 * @return bool Success status
 */
if (!function_exists('updateSystemSetting')) {
    function updateSystemSetting($key, $value, $description = null)
    {
        try {
            $db = getDB();
            if ($db === null) {
                error_log("Database connection failed in updateSystemSetting");
                return false;
            }

            // Check if setting exists
            $stmt = $db->prepare("SELECT id FROM system_settings WHERE setting_key = ?");
            $stmt->execute([$key]);
            $exists = $stmt->fetch();

            if ($exists) {
                // Update existing setting
                if ($description !== null) {
                    $stmt = $db->prepare("
                        UPDATE system_settings
                        SET setting_value = ?, setting_description = ?, updated_at = NOW()
                        WHERE setting_key = ?
                    ");
                    $stmt->execute([$value, $description, $key]);
                } else {
                    $stmt = $db->prepare("
                        UPDATE system_settings
                        SET setting_value = ?, updated_at = NOW()
                        WHERE setting_key = ?
                    ");
                    $stmt->execute([$value, $key]);
                }
            } else {
                // Insert new setting
                $stmt = $db->prepare("
                    INSERT INTO system_settings (setting_key, setting_value, setting_description)
                    VALUES (?, ?, ?)
                ");
                $stmt->execute([$key, $value, $description]);
            }

            // Clear cache to ensure fresh data on next read
            clearSystemSettingsCache();

            return true;

        } catch (PDOException $e) {
            error_log("Error updating system setting '{$key}': " . $e->getMessage());
            return false;
        }
    }
}

/**
 * Delete a system setting
 *
 * @param string $key Setting key
 * @return bool Success status
 */
if (!function_exists('deleteSystemSetting')) {
    function deleteSystemSetting($key)
    {
        try {
            $db = getDB();
            if ($db === null) {
                return false;
            }

            $stmt = $db->prepare("DELETE FROM system_settings WHERE setting_key = ?");
            $stmt->execute([$key]);

            // Clear cache
            clearSystemSettingsCache();

            return $stmt->rowCount() > 0;

        } catch (PDOException $e) {
            error_log("Error deleting system setting '{$key}': " . $e->getMessage());
            return false;
        }
    }
}

/**
 * Get all system settings as associative array
 *
 * @return array All settings as key => value pairs
 */
if (!function_exists('getAllSystemSettings')) {
    function getAllSystemSettings()
    {
        try {
            $db = getDB();
            if ($db === null) {
                return [];
            }

            $stmt = $db->query("
                SELECT setting_key, setting_value, setting_description, updated_at
                FROM system_settings
                ORDER BY setting_key
            ");

            $settings = [];
            while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
                $settings[$row['setting_key']] = [
                    'value' => $row['setting_value'],
                    'description' => $row['setting_description'],
                    'updated_at' => $row['updated_at']
                ];
            }

            return $settings;

        } catch (PDOException $e) {
            error_log("Error getting all system settings: " . $e->getMessage());
            return [];
        }
    }
}

/**
 * Clear system settings cache
 * Call this after updating settings to ensure fresh data
 */
if (!function_exists('clearSystemSettingsCache')) {
    function clearSystemSettingsCache()
    {
        $GLOBALS['_system_settings_cache'] = [];
    }
}

/**
 * Get system setting with type casting
 *
 * @param string $key Setting key
 * @param string $type Type to cast to (bool, int, float, string, array)
 * @param mixed $default Default value
 * @return mixed Typed value
 */
function getSystemSettingTyped($key, $type = 'string', $default = null)
{
    $value = getSystemSetting($key, $default);

    switch ($type) {
        case 'bool':
        case 'boolean':
            return filter_var($value, FILTER_VALIDATE_BOOLEAN);

        case 'int':
        case 'integer':
            return (int) $value;

        case 'float':
        case 'double':
            return (float) $value;

        case 'array':
            if (is_string($value)) {
                $decoded = json_decode($value, true);
                return is_array($decoded) ? $decoded : [];
            }
            return is_array($value) ? $value : [];

        case 'string':
        default:
            return (string) $value;
    }
}

/**
 * Batch update multiple settings
 *
 * @param array $settings Associative array of key => value pairs
 * @return bool Success status
 */
function batchUpdateSystemSettings(array $settings)
{
    try {
        $db = getDB();
        if ($db === null) {
            return false;
        }

        $db->beginTransaction();

        foreach ($settings as $key => $value) {
            $description = is_array($value) ? ($value['description'] ?? null) : null;
            $actualValue = is_array($value) ? ($value['value'] ?? $value) : $value;

            if (!updateSystemSetting($key, $actualValue, $description)) {
                $db->rollBack();
                return false;
            }
        }

        $db->commit();
        clearSystemSettingsCache();

        return true;

    } catch (Exception $e) {
        if ($db->inTransaction()) {
            $db->rollBack();
        }
        error_log("Error in batch update system settings: " . $e->getMessage());
        return false;
    }
}

/**
 * Check if a system setting exists
 *
 * @param string $key Setting key
 * @return bool True if exists
 */
function systemSettingExists($key)
{
    try {
        $db = getDB();
        if ($db === null) {
            return false;
        }

        $stmt = $db->prepare("SELECT COUNT(*) as count FROM system_settings WHERE setting_key = ?");
        $stmt->execute([$key]);
        $result = $stmt->fetch(PDO::FETCH_ASSOC);

        return $result['count'] > 0;

    } catch (PDOException $e) {
        error_log("Error checking system setting existence: " . $e->getMessage());
        return false;
    }
}
