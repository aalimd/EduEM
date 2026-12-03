<?php
/** @note PHP 8.4+ runtime target (EduBasic modernization) */
declare(strict_types=1);

use EduBasic\Auth\StudentAccess;
use PHPUnit\Framework\TestCase;

/**
 * Locks the student-record (PII) authorization policy.
 *
 * The audit found supervisor/student_details.php allowed any signed-in
 * supervisor to read any student's record. The platform model is
 * institution-wide oversight, so the policy is centralized in StudentAccess and
 * must fail closed for everyone else. If supervisor→student scoping is ever
 * introduced, change StudentAccess and update these expectations.
 */
final class StudentAccessPolicyTest extends TestCase
{
    public function testAdminsAndSupervisorsHaveInstitutionWideView(): void
    {
        $this->assertTrue(StudentAccess::canViewStudent('admin', 1, 99));
        $this->assertTrue(StudentAccess::canViewStudent('supervisor', 2, 99));
    }

    public function testScopedRolesRequireAssignment(): void
    {
        $this->assertFalse(StudentAccess::canViewStudent('mentor', 3, 99));
        $this->assertTrue(StudentAccess::canViewStudent('mentor', 3, 99, true));
        $this->assertFalse(StudentAccess::canViewStudent('instructor', 4, 99));
        $this->assertTrue(StudentAccess::canViewStudent('instructor', 4, 99, true));
    }

    public function testStudentsCannotBrowseOthersButCanSeeSelf(): void
    {
        $this->assertFalse(StudentAccess::canViewStudent('student', 7, 99));
        $this->assertTrue(StudentAccess::canViewStudent('student', 7, 7, false, true));
        // Self flag alone is not enough when the ids disagree.
        $this->assertFalse(StudentAccess::canViewStudent('student', 7, 99, false, true));
    }

    public function testUnknownRoleIsDenied(): void
    {
        $this->assertFalse(StudentAccess::canViewStudent('guest', 1, 99));
        $this->assertFalse(StudentAccess::canViewStudent('', 1, 99));
    }

    public function testInvalidIdsAreDenied(): void
    {
        $this->assertFalse(StudentAccess::canViewStudent('admin', 1, 0));
        $this->assertFalse(StudentAccess::canViewStudent('admin', 0, 99));
        $this->assertFalse(StudentAccess::canViewStudent('admin', 0, 0));
    }
}
