<?php
/** @note PHP 8.4+ runtime target (EduBasic modernization) */
/**
 * Progress Service
 * Centralized service for managing course progress and completion
 *
 * This service consolidates all progress-related logic that was previously
 * duplicated across multiple endpoints.
 */

class ProgressService
{
    private PDO $db;

    /**
     * Constructor
     * @param PDO $db Database connection
     */
    public function __construct(PDO $db)
    {
        $this->db = $db;
    }

    /**
     * Update course progress for a student
     *
     * @param int|string $userId User ID
     * @param int|string $courseId Course ID
     * @param string $status Progress status (optional)
     * @return array Result with success status and message
     */
    public function updateProgress($userId, $courseId, $status = 'completed'): array
    {
        try {
            $userId = (int) $userId;
            $courseId = (int) $courseId;
            $status = (string) $status;

            // Validate inputs
            if ($userId <= 0 || $courseId <= 0) {
                return [
                    'success' => false,
                    'message' => 'Invalid user ID or course ID'
                ];
            }

            if (!$this->hasCourseAccess($userId, $courseId)) {
                return [
                    'success' => false,
                    'message' => 'Active subscription required for this course.'
                ];
            }

            // Check if enrollment exists
            $stmt = $this->db->prepare("
                SELECT id, completion_status
                FROM enrollments
                WHERE student_id = ? AND course_id = ?
            ");
            $stmt->execute([$userId, $courseId]);
            $enrollment = $stmt->fetch(PDO::FETCH_ASSOC);

            if (!$enrollment) {
                return [
                    'success' => false,
                    'message' => 'Enrollment not found. Please enroll in this course first.'
                ];
            }

            // Check if already completed
            if ($enrollment['completion_status'] === 'completed') {
                return [
                    'success' => true,
                    'message' => 'Course already marked as completed',
                    'already_completed' => true
                ];
            }

            // VALIDATION: Check assessment requirements before completion
            if ($status === 'completed') {
                $assessmentCheck = $this->checkAssessmentRequirements($userId, $courseId);
                if (!$assessmentCheck['passed']) {
                    return [
                        'success' => false,
                        'message' => 'Course cannot be completed. ' . $assessmentCheck['message']
                    ];
                }
            }

            // Update enrollment status
            $stmt = $this->db->prepare("
                UPDATE enrollments
                SET completion_status = ?,
                    completion_date = NOW(),
                    progress_percentage = 100,
                    last_accessed = NOW()
                WHERE id = ?
            ");
            $result = $stmt->execute([$status, $enrollment['id']]);

            if (!$result) {
                return [
                    'success' => false,
                    'message' => 'Failed to update progress'
                ];
            }

            // Update progress table if exists
            $this->updateProgressTable($enrollment['id']);

            // Generate certificate if completion is successful
            $certificateGenerated = false;
            if ($status === 'completed') {
                $certificateGenerated = $this->generateCertificate($userId, $courseId, $enrollment['id']);
            }

            // Log the completion
            if (class_exists('AuditLog')) {
                AuditLog::log('course', 'course_completion', $userId, 'courses', $courseId, [
                    'course_id' => $courseId,
                    'enrollment_id' => $enrollment['id']
                ]);
            }

            // Notify student of completion (stitch: progress -> notifications)
            if ($status === 'completed') {
                try {
                    if (!class_exists('NotificationManager')) {
                        $notifFile = __DIR__ . '/notifications.php';
                        if (is_file($notifFile)) {
                            require_once $notifFile;
                        }
                    }
                    if (class_exists('NotificationManager')) {
                        $courseTitle = 'course';
                        try {
                            $titleStmt = $this->db->prepare("SELECT title FROM courses WHERE id = ? LIMIT 1");
                            $titleStmt->execute([$courseId]);
                            $row = $titleStmt->fetch(PDO::FETCH_ASSOC);
                            if ($row && !empty($row['title'])) {
                                $courseTitle = (string) $row['title'];
                            }
                        } catch (Throwable $ignored) {
                        }
                        $notifTitle = 'Course completed';
                        $notifMessage = 'You have completed "' . $courseTitle . '".' . ($certificateGenerated ? ' Your certificate is ready.' : '');
                        NotificationManager::createNotification(
                            (int) $userId,
                            $notifTitle,
                            $notifMessage,
                            'success',
                            'normal',
                            null,
                            '/student/courses.php'
                        );
                    }
                } catch (Throwable $e) {
                    error_log('Progress completion notification failed: ' . $e->getMessage());
                }
            }

            return [
                'success' => true,
                'message' => 'Course marked as completed successfully',
                'certificate_generated' => $certificateGenerated,
                'enrollment_id' => $enrollment['id']
            ];

        } catch (PDOException $e) {
            error_log("ProgressService::updateProgress error: " . $e->getMessage());
            return [
                'success' => false,
                'message' => 'Database error occurred'
            ];
        }
    }

    /**
     * Mark course as complete (alias for updateProgress with 'completed' status)
     *
     * @param int $userId User ID
     * @param int $courseId Course ID
     * @return array Result with success status and message
     */
    public function markComplete($userId, $courseId): array
    {
        return $this->updateProgress($userId, $courseId, 'completed');
    }

    /**
     * Get progress for a specific enrollment
     *
     * @param int $userId User ID
     * @param int $courseId Course ID
     * @return array|null Progress data or null if not found
     */
    public function getProgress($userId, $courseId): ?array
    {
        try {
            $stmt = $this->db->prepare("
                SELECT
                    e.id as enrollment_id,
                    e.enrollment_date,
                    e.completion_date,
                    e.completion_status,
                    e.progress_percentage,
                    e.last_accessed,
                    c.title as course_title,
                    c.description as course_description
                FROM enrollments e
                JOIN courses c ON e.course_id = c.id
                WHERE e.student_id = ? AND e.course_id = ?
            ");
            $stmt->execute([(int) $userId, (int) $courseId]);
            $row = $stmt->fetch(PDO::FETCH_ASSOC);
            return is_array($row) ? $row : null;

        } catch (PDOException $e) {
            error_log("ProgressService::getProgress error: " . $e->getMessage());
            return null;
        }
    }

    /**
     * Get all progress for a user
     *
     * @param int $userId User ID
     * @return array Array of progress records
     */
    public function getAllProgress($userId)
    {
        try {
            $stmt = $this->db->prepare("
                SELECT
                    e.id as enrollment_id,
                    e.course_id,
                    e.enrollment_date,
                    e.completion_date,
                    e.completion_status,
                    e.progress_percentage,
                    e.last_accessed,
                    c.title as course_title,
                    c.description as course_description,
                    c.is_active as course_active
                FROM enrollments e
                JOIN courses c ON e.course_id = c.id
                WHERE e.student_id = ?
                ORDER BY e.last_accessed DESC
            ");
            $stmt->execute([$userId]);
            return $stmt->fetchAll(PDO::FETCH_ASSOC);

        } catch (PDOException $e) {
            error_log("ProgressService::getAllProgress error: " . $e->getMessage());
            return [];
        }
    }

    /**
     * Update progress table (marks all lessons as completed)
     *
     * @param int $enrollmentId Enrollment ID
     * @return bool Success status
     */
    private function updateProgressTable($enrollmentId)
    {
        try {
            // Mark all progress items as completed for this enrollment
            $stmt = $this->db->prepare("
                UPDATE progress
                SET completed = 1,
                    completion_date = NOW()
                WHERE enrollment_id = ? AND completed = 0
            ");
            return $stmt->execute([$enrollmentId]);

        } catch (PDOException $e) {
            error_log("ProgressService::updateProgressTable error: " . $e->getMessage());
            return false;
        }
    }

    /**
     * Generate certificate for completed course
     *
     * @param int $userId User ID
     * @param int $courseId Course ID
     * @param int $enrollmentId Enrollment ID
     * @return bool Success status
     */
    private function generateCertificate($userId, $courseId, $enrollmentId)
    {
        try {
            // Check if certificate already exists
            $stmt = $this->db->prepare("
            SELECT id FROM certificates_issued
            WHERE user_id = ? AND course_id = ?
        ");
            $stmt->execute([$userId, $courseId]);

            if ($stmt->fetch()) {
                // Certificate already exists
                return true;
            }

            // Fetch student name
            $stmt = $this->db->prepare("SELECT first_name, last_name FROM users WHERE id = ?");
            $stmt->execute([$userId]);
            $student = $stmt->fetch(PDO::FETCH_ASSOC);
            if (!$student) {
                error_log("generateCertificate: User $userId not found");
                return false;
            }
            $studentName = trim(($student['first_name'] ?? '') . ' ' . ($student['last_name'] ?? ''));
            if ($studentName === '') {
                $studentName = 'Student';
            }

            // Fetch course details
            $stmt = $this->db->prepare("SELECT title, category FROM courses WHERE id = ?");
            $stmt->execute([$courseId]);
            $course = $stmt->fetch(PDO::FETCH_ASSOC);
            if (!$course) {
                error_log("generateCertificate: Course $courseId not found");
                return false;
            }

            // Fetch completion date from enrollment
            $stmt = $this->db->prepare("SELECT completion_date FROM enrollments WHERE id = ?");
            $stmt->execute([$enrollmentId]);
            $enrollment = $stmt->fetch(PDO::FETCH_ASSOC) ?: [];
            $completionDate = $enrollment['completion_date'] ?? date('Y-m-d');

            // Try to get course level if column exists
            $courseLevel = null;
            try {
                $stmt = $this->db->prepare("SELECT 1 FROM INFORMATION_SCHEMA.COLUMNS WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = 'courses' AND COLUMN_NAME = 'level'");
                $stmt->execute();
                if ($stmt->fetch()) {
                    $stmt2 = $this->db->prepare("SELECT level FROM courses WHERE id = ?");
                    $stmt2->execute([$courseId]);
                    $row = $stmt2->fetch(PDO::FETCH_ASSOC) ?: [];
                    $courseLevel = $row['level'] ?? null;
                }
            } catch (Exception $e) {
                // level column doesn't exist, that's fine
            }

            // Generate unique certificate number
            $certificateNumber = $this->generateCertificateNumber($userId, $courseId);

            // Generate verification code
            $verificationCode = $this->generateVerificationCode();

            // Insert certificate with all required fields
            $stmt = $this->db->prepare("
            INSERT INTO certificates_issued
            (user_id, course_id, enrollment_id, certificate_number, verification_code,
             student_name, course_title, course_category, course_level, completion_date,
             issue_date, is_valid)
            VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, NOW(), 1)
        ");

            return $stmt->execute([
                $userId,
                $courseId,
                $enrollmentId,
                $certificateNumber,
                $verificationCode,
                $studentName,
                $course['title'],
                $course['category'] ?? null,
                $courseLevel,
                $completionDate
            ]);

        } catch (PDOException $e) {
            error_log("ProgressService::generateCertificate error: " . $e->getMessage());
            return false;
        }
    }

    /**
     * Generate unique certificate number
     *
     * @param int $userId User ID
     * @param int $courseId Course ID
     * @return string Certificate number
     */
    private function generateCertificateNumber($userId, $courseId)
    {
        $prefix = 'CERT';
        $timestamp = time();
        $random = mt_rand(1000, 9999);
        return sprintf('%s-%d-%d-%d-%d', $prefix, $userId, $courseId, $timestamp, $random);
    }

    /**
     * Generate verification code for certificate
     *
     * @return string Verification code
     */
    private function generateVerificationCode()
    {
        return strtoupper(bin2hex(random_bytes(8))); // 16 character hex string
    }

    /**
     * Verify if user has completed a course
     *
     * @param int $userId User ID
     * @param int $courseId Course ID
     * @return bool True if completed, false otherwise
     */
    public function isCompleted($userId, $courseId)
    {
        try {
            $stmt = $this->db->prepare("
                SELECT completion_status
                FROM enrollments
                WHERE student_id = ? AND course_id = ?
            ");
            $stmt->execute([$userId, $courseId]);
            $result = $stmt->fetch(PDO::FETCH_ASSOC);

            return $result && $result['completion_status'] === 'completed';

        } catch (PDOException $e) {
            error_log("ProgressService::isCompleted error: " . $e->getMessage());
            return false;
        }
    }

    /**
     * Get completion statistics for a user
     *
     * @param int $userId User ID
     * @return array Statistics array
     */
    public function getCompletionStats($userId)
    {
        try {
            $stmt = $this->db->prepare("
                SELECT
                    COUNT(*) as total_enrollments,
                    SUM(CASE WHEN completion_status = 'completed' THEN 1 ELSE 0 END) as completed_courses,
                    SUM(CASE WHEN completion_status = 'in_progress' THEN 1 ELSE 0 END) as in_progress_courses,
                    SUM(CASE WHEN completion_status = 'not_started' THEN 1 ELSE 0 END) as not_started_courses,
                    AVG(progress_percentage) as average_progress
                FROM enrollments
                WHERE student_id = ?
            ");
            $stmt->execute([(int) $userId]);
            $row = $stmt->fetch(PDO::FETCH_ASSOC);
            return is_array($row) ? $row : [
                'total_enrollments' => 0,
                'completed_courses' => 0,
                'in_progress_courses' => 0,
                'not_started_courses' => 0,
                'average_progress' => 0,
            ];

        } catch (PDOException $e) {
            error_log("ProgressService::getCompletionStats error: " . $e->getMessage());
            return [
                'total_enrollments' => 0,
                'completed_courses' => 0,
                'in_progress_courses' => 0,
                'not_started_courses' => 0,
                'average_progress' => 0
            ];
        }
    }

    /**
     * Save user's current slide position for resume feature
     *
     * @param int $userId User ID
     * @param int $courseId Course ID
     * @param int $slideNumber Current slide number
     * @return bool
     */
    public function saveCurrentSlide($userId, $courseId, $slideNumber): bool
    {
        try {
            $stmt = $this->db->prepare("
                UPDATE enrollments
                SET current_slide = ?, last_accessed = NOW()
                WHERE student_id = ? AND course_id = ?
            ");
            $stmt->execute([(int) $slideNumber, (int) $userId, (int) $courseId]);
            return true;
        } catch (PDOException $e) {
            error_log("ProgressService::saveCurrentSlide error: " . $e->getMessage());
            return false;
        }
    }

    /**
     * Get user's last saved slide position for resume feature
     *
     * @param int $userId User ID
     * @param int $courseId Course ID
     * @return int Slide number (defaults to 1)
     */
    public function getCurrentSlide($userId, $courseId): int
    {
        try {
            $stmt = $this->db->prepare("
                SELECT current_slide FROM enrollments
                WHERE student_id = ? AND course_id = ?
            ");
            $stmt->execute([(int)$userId, (int)$courseId]);
            $result = $stmt->fetch(PDO::FETCH_ASSOC);
            return $result ? (int)$result['current_slide'] : 1;
        } catch (PDOException $e) {
            error_log("ProgressService::getCurrentSlide error: " . $e->getMessage());
            return 1;
        }
    }

    /**
     * Check if user meets assessment requirements for course completion
     *
     * @param int $userId User ID
     * @param int $courseId Course ID
     * @return array ['passed' => bool, 'message' => string]
     */
    private function checkAssessmentRequirements($userId, $courseId)
    {
        try {
            // 1. Check if course has ANY assessments
            $stmt = $this->db->prepare("SELECT id, title, passing_score FROM assessments WHERE course_id = ?");
            $stmt->execute([$courseId]);
            $assessments = $stmt->fetchAll(PDO::FETCH_ASSOC);

            // If no assessments exist, requirement is met automatically
            if (empty($assessments)) {
                return ['passed' => true, 'message' => 'No assessments required'];
            }

            // Determine column name
            $attemptUserColumn = 'student_id';
            try {
                $colStmt = $this->db->query("SHOW COLUMNS FROM student_assessment_attempts LIKE 'user_id'");
                if ($colStmt->fetch()) {
                    $attemptUserColumn = 'user_id';
                }
            } catch (Exception $e) {
                error_log('ProgressService assessment column probe: ' . $e->getMessage());
            }

            // 2. Check each assessment
            foreach ($assessments as $assessment) {
                // Check for a passed attempt
                $attemptQuery = "
                    SELECT score
                    FROM student_assessment_attempts
                    WHERE $attemptUserColumn = ? AND assessment_id = ?
                    ORDER BY score DESC
                    LIMIT 1
                ";
                $attemptStmt = $this->db->prepare($attemptQuery);
                $attemptStmt->execute([$userId, $assessment['id']]);
                $bestAttempt = $attemptStmt->fetch(PDO::FETCH_ASSOC);

                if (!$bestAttempt) {
                    return [
                        'passed' => false,
                        'message' => "You must take the assessment '{$assessment['title']}' first."
                    ];
                }

                if ($bestAttempt['score'] < $assessment['passing_score']) {
                    return [
                        'passed' => false,
                        'message' => "You must pass '{$assessment['title']}' with at least {$assessment['passing_score']}%. Your best score is " . round($bestAttempt['score']) . "%."
                    ];
                }
            }

            // All assessments passed
            return ['passed' => true, 'message' => 'All assessment requirements met'];

        } catch (PDOException $e) {
            error_log("ProgressService::checkAssessmentRequirements error: " . $e->getMessage());
            // Fail safe: deny completion on error to prevent exploits
            return ['passed' => false, 'message' => 'Error verifying assessment status.'];
        }
    }

    /**
     * Validate that the user is still entitled to access this course.
     */
    private function hasCourseAccess($userId, $courseId)
    {
        if (!function_exists('hasAccessToCourse')) {
            return false;
        }
        return hasAccessToCourse((int) $userId, (int) $courseId);
    }

    /**
     * Reset and unenroll a user from a course
     * This deletes all progress, assessment attempts, certificates, and the enrollment record.
     *
     * @param int $userId User ID
     * @param int $courseId Course ID
     * @return array ['success' => bool, 'message' => string]
     */
    public function resetEnrollment($userId, $courseId)
    {
        try {
            $this->db->beginTransaction();

            // 1. Delete Certificate
            $stmt = $this->db->prepare("DELETE FROM certificates_issued WHERE user_id = ? AND course_id = ?");
            $stmt->execute([$userId, $courseId]);

            // 2. Delete Assessment Attempts & Answers
            // Determine column name
            $attemptUserColumn = 'student_id';
            try {
                $colStmt = $this->db->query("SHOW COLUMNS FROM student_assessment_attempts LIKE 'user_id'");
                if ($colStmt->fetch()) {
                    $attemptUserColumn = 'user_id';
                }
            } catch (Exception $e) {
                error_log('ProgressService resetEnrollment column probe: ' . $e->getMessage());
            }

            // First get attempt IDs to delete answers
            $stmt = $this->db->prepare("
                SELECT id FROM student_assessment_attempts
                WHERE $attemptUserColumn = ? AND assessment_id IN (SELECT id FROM assessments WHERE course_id = ?)
            ");
            $stmt->execute([$userId, $courseId]);
            $attemptIds = $stmt->fetchAll(PDO::FETCH_COLUMN);

            if (!empty($attemptIds)) {
                $placeholders = str_repeat('?,', count($attemptIds) - 1) . '?';

                // Delete answers
                $stmt = $this->db->prepare("DELETE FROM student_assessment_answers WHERE attempt_id IN ($placeholders)");
                $stmt->execute($attemptIds);

                // Delete attempts
                $stmt = $this->db->prepare("DELETE FROM student_assessment_attempts WHERE id IN ($placeholders)");
                $stmt->execute($attemptIds);
            }

            // 3. Delete Progress Records (Lessons completed)
            // First get enrollment ID
            $stmt = $this->db->prepare("SELECT id FROM enrollments WHERE student_id = ? AND course_id = ?");
            $stmt->execute([$userId, $courseId]);
            $enrollmentId = $stmt->fetchColumn();

            if ($enrollmentId) {
                $stmt = $this->db->prepare("DELETE FROM progress WHERE enrollment_id = ?");
                $stmt->execute([$enrollmentId]);

                // 4. Delete Enrollment Record
                $stmt = $this->db->prepare("DELETE FROM enrollments WHERE id = ?");
                $stmt->execute([$enrollmentId]);
            }

            $this->db->commit();

            // Log the action if AuditLog exists
            if (class_exists('AuditLog')) {
                AuditLog::log('course', 'enrollment_reset', getCurrentUser()['id'] ?? null, 'courses', $courseId, [
                    'target_user_id' => $userId,
                    'course_id' => $courseId,
                    'action_by' => getCurrentUser()['id'] ?? null
                ]);
            }

            return ['success' => true, 'message' => 'Enrollment reset and removed successfully'];

        } catch (PDOException $e) {
            $this->db->rollBack();
            error_log("ProgressService::resetEnrollment error: " . $e->getMessage() . " Code: " . $e->getCode());
            return ['success' => false, 'message' => 'Database error during reset: ' . $e->getMessage()];
        }
    }
}
