<?php
/** @note PHP 8.4+ runtime target (EduBasic modernization) */
declare(strict_types=1);

use PHPUnit\Framework\TestCase;

/**
 * Durability guards for the authorization fixes from the security audit:
 *
 *  1. The legacy requireLoginAndRole() fallback must NOT trust $_SESSION['role']
 *     on its own — it re-verifies via SessionManager / getCurrentUser.
 *  2. instructor/edit_course_content.php must scope its UPDATE by instructor_id
 *     for non-admins (defense-in-depth IDOR prevention).
 *  3. supervisor/student_details.php must call the centralized StudentAccess
 *     policy before returning PII.
 *
 * These are source-level assertions so a future refactor that silently drops a
 * guard fails CI instead of re-introducing the vulnerability.
 */
final class AuthorizationHardeningTest extends TestCase
{
    private static function root(): string
    {
        return dirname(__DIR__);
    }

    public function testLegacyRoleFallbackDoesNotTrustSessionAlone(): void
    {
        $src = file_get_contents(self::root() . '/includes/auth.php');
        $this->assertIsString($src);

        $start = strpos($src, 'function requireLoginAndRole(');
        $this->assertNotFalse($start, 'requireLoginAndRole() must exist');
        $body = substr($src, $start, 1400);

        $this->assertStringContainsString(
            'isFullyActivated',
            $body,
            'The legacy fallback must re-verify activation from the database.'
        );
        $this->assertStringContainsString(
            'getCurrentUser',
            $body,
            'The legacy fallback must resolve the role from the current user, not $_SESSION alone.'
        );
    }

    public function testInstructorUpdateIsScopedByInstructorId(): void
    {
        $src = file_get_contents(self::root() . '/instructor/edit_course_content.php');
        $this->assertIsString($src);

        $this->assertStringContainsString(
            'instructor_id = ?',
            $src,
            'Instructor course-content UPDATE must be scoped by instructor_id for non-admins.'
        );
    }

    public function testSupervisorStudentDetailsUsesCentralPolicy(): void
    {
        $src = file_get_contents(self::root() . '/supervisor/student_details.php');
        $this->assertIsString($src);

        $this->assertStringContainsString(
            'StudentAccess::canViewStudent',
            $src,
            'Student PII must be gated by the centralized StudentAccess policy.'
        );
    }
}
