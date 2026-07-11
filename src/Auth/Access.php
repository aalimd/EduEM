<?php
/** @note PHP 8.4+ runtime target (EduBasic modernization) */

declare(strict_types=1);

namespace EduBasic\Auth;

/**
 * Role / session access helpers for typed call sites.
 * Owns the thin accessors formerly only in includes/auth.php
 * (getCurrentUser, isLoggedIn, isUserAdmin, logout).
 */
final class Access
{
    public static function isLoggedIn(): bool
    {
        if (class_exists('SessionManager')) {
            return (bool) \SessionManager::isLoggedIn();
        }
        return isset($_SESSION['user_id']) && (int) $_SESSION['user_id'] > 0;
    }

    /**
     * @return array<string, mixed>|null
     */
    public static function currentUser(): ?array
    {
        if (class_exists('SessionManager') && method_exists('SessionManager', 'getCurrentUser')) {
            $user = \SessionManager::getCurrentUser();
            return is_array($user) ? $user : null;
        }
        return null;
    }

    public static function role(): string
    {
        $user = self::currentUser();
        if (is_array($user) && isset($user['role']) && (string) $user['role'] !== '') {
            return strtolower((string) $user['role']);
        }
        // Only trust session role while logged in (avoids stale values after logout).
        if (self::isLoggedIn()) {
            return strtolower((string) ($_SESSION['role'] ?? ''));
        }
        return '';
    }

    public static function isRole(string $role): bool
    {
        return self::role() === strtolower($role);
    }

    public static function isAdmin(): bool
    {
        return self::isRole('admin');
    }

    public static function isStudent(): bool
    {
        return self::isRole('student');
    }

    public static function userId(): int
    {
        $user = self::currentUser();
        return (int) ($user['id'] ?? $_SESSION['user_id'] ?? 0);
    }

    /**
     * Whether the current user may act as the given role (admin always true).
     */
    public static function canActAs(string $role): bool
    {
        return self::isAdmin() || self::isRole($role);
    }

    public static function logout(): void
    {
        if (class_exists('SessionManager') && method_exists('SessionManager', 'logout')) {
            \SessionManager::logout();
            return;
        }
        if (session_status() === PHP_SESSION_ACTIVE) {
            $_SESSION = [];
        }
    }

    /**
     * @return list<string>
     */
    public static function knownRoles(): array
    {
        return ['admin', 'supervisor', 'instructor', 'mentor', 'student'];
    }
}
