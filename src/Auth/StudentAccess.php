<?php
/** @note PHP 8.4+ runtime target (EduBasic modernization) */

declare(strict_types=1);

namespace EduBasic\Auth;

/**
 * Authorization policy for reading an individual *student's* record (PII).
 *
 * The institution model for this platform is institution-wide oversight:
 * supervisors and admins may view any student (their list pages already show
 * every student). This class encodes that decision in ONE place so the policy
 * is explicit, reviewable and fail-safe, instead of being implied by a bare
 * role check scattered across pages.
 *
 * If the platform ever gains supervisor→student assignments, tighten
 * {@see self::canViewStudent()} here (e.g. require an assignment row) and every
 * caller inherits the stricter rule.
 */
final class StudentAccess
{
    /** Roles allowed to view any student's record (institution-wide oversight). */
    private const WIDE_VIEW_ROLES = ['admin', 'supervisor'];

    /** Roles allowed to view a student they are explicitly assigned to. */
    private const SCOPED_VIEW_ROLES = ['mentor', 'instructor'];

    /**
     * Whether the current user may read the given student's record.
     *
     * @param string $viewerRole    Lowercased role of the current user.
     * @param int    $viewerId      Current user id.
     * @param int    $studentId     Target student id.
     * @param bool   $isAssigned    True when the viewer is assigned to the student
     *                              (mentor_assignments / course ownership).
     * @param bool   $isSelf        True when the viewer IS the student.
     */
    public static function canViewStudent(
        string $viewerRole,
        int $viewerId,
        int $studentId,
        bool $isAssigned = false,
        bool $isSelf = false
    ): bool {
        $viewerRole = strtolower($viewerRole);

        if ($studentId <= 0 || $viewerId <= 0) {
            return false;
        }
        if ($isSelf && $viewerId === $studentId) {
            return true;
        }
        if (in_array($viewerRole, self::WIDE_VIEW_ROLES, true)) {
            return true;
        }
        if (in_array($viewerRole, self::SCOPED_VIEW_ROLES, true)) {
            return $isAssigned;
        }

        return false;
    }
}
