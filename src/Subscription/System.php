<?php
/** @note PHP 8.4+ runtime target (EduBasic modernization) */

declare(strict_types=1);

namespace EduBasic\Subscription;

/**
 * Subscription system on/off flag.
 */
final class System
{
    public static function isEnabled(): bool
    {
        try {
            if (function_exists('getSystemSetting')) {
                return getSystemSetting('subscription_system_enabled', 'false') === 'true';
            }

            if (class_exists('EnvLoader')) {
                return \EnvLoader::get('SUBSCRIPTION_SYSTEM_ENABLED', 'false') === 'true';
            }

            return false;
        } catch (\Throwable $e) {
            error_log('Error checking subscription system status: ' . $e->getMessage());
            return false;
        }
    }
}
