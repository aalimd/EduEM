<?php
/**
 * Certificate Functions
 * Core functions for certificate management
 */

/**
 * Get certificate settings with caching
 * 
 * @return array Certificate settings
 */
function getCertificateSettings()
{
    static $settings = null;

    if ($settings === null) {
        $cacheKey = 'certificate_settings';

        // Try to get from cache if cache functions exist
        if (function_exists('getCachedData')) {
            $settings = getCachedData($cacheKey, 3600);
        }

        if ($settings === null) {
            try {
                $db = getDB();
                $stmt = $db->query("SELECT * FROM certificate_settings WHERE id = 1");
                $settings = $stmt->fetch();

                // Cache if function exists
                if (function_exists('setCachedData') && $settings) {
                    setCachedData($cacheKey, $settings);
                }
            } catch (Exception $e) {
                error_log("Error loading certificate settings: " . $e->getMessage());
                // Return defaults if database fails
                $settings = [
                    'primary_color' => '#1e40af',
                    'secondary_color' => '#3b82f6',
                    'accent_color' => '#60a5fa',
                    'background_color' => '#ffffff',
                    'text_color' => '#374151',
                    'title_font' => 'Playfair Display',
                    'body_font' => 'Inter',
                    'title_size' => 48,
                    'body_size' => 18,
                    'certificate_title' => 'Certificate of Completion',
                    'certificate_subtitle' => 'Awarded for Successful Course Completion',
                    'body_text' => 'has successfully completed the course requirements and demonstrated proficiency in',
                    'footer_text' => 'Through dedication, perseverance, and commitment to excellence in medical education.',
                    'organization_name' => function_exists('getAppBrandName') ? getAppBrandName() : 'EM Edu Platform',
                    'show_qr_code' => 1,
                    'show_certificate_number' => 1,
                    'show_completion_date' => 1,
                    'show_course_details' => 1
                ];
            }
        }
    }

    return $settings;
}

/**
 * Get active certificate signatures
 * 
 * @return array List of active signatures
 */
function getCertificateSignatures()
{
    try {
        $db = getDB();
        $stmt = $db->query("
            SELECT * FROM certificate_signatures 
            WHERE is_active = 1 
            ORDER BY sort_order, id
        ");
        return $stmt->fetchAll();
    } catch (Exception $e) {
        error_log("Error loading certificate signatures: " . $e->getMessage());
        return [];
    }
}

/**
 * Generate unique certificate number
 * 
 * @param int $userId User ID
 * @param int $courseId Course ID
 * @return string Unique certificate number
 */
function generateCertificateNumber($userId, $courseId)
{
    $timestamp = time();
    $random = str_pad(mt_rand(0, 9999), 4, '0', STR_PAD_LEFT);
    return sprintf(
        'CERT-%04d-%06d-%s-%s',
        $courseId,
        $userId,
        date('Ymd', $timestamp),
        $random
    );
}

/**
 * Generate secure verification code
 * 
 * @return string Verification code
 */
function generateVerificationCode()
{
    return bin2hex(random_bytes(16));
}

/**
 * Issue certificate (create record)
 * 
 * @param int $userId User ID
 * @param int $courseId Course ID
 * @param int $enrollmentId Enrollment ID
 * @return int Certificate ID
 * @throws Exception if course not completed
 */
function issueCertificate($userId, $courseId, $enrollmentId)
{
    $db = getDB();

    // Determine column name
    $certUserColumn = 'student_id';
    try {
        $colStmt = $db->query("SHOW COLUMNS FROM certificates_issued LIKE 'user_id'");
        if ($colStmt && $colStmt->fetch()) {
            $certUserColumn = 'user_id';
        }
    } catch (Exception $e) {
        error_log('issueCertificate column probe: ' . $e->getMessage());
    }

    // Check if already issued
    $stmt = $db->prepare("
        SELECT id FROM certificates_issued 
        WHERE $certUserColumn = ? AND course_id = ? AND enrollment_id = ?
    ");
    $stmt->execute([$userId, $courseId, $enrollmentId]);

    if ($existing = $stmt->fetch()) {
        return $existing['id'];
    }

    // Get student and course info
    $stmt = $db->prepare("
        SELECT 
            u.first_name, u.last_name,
            c.title, c.category, c.level,
            e.completion_date
        FROM enrollments e
        JOIN users u ON e.student_id = u.id
        JOIN courses c ON e.course_id = c.id
        WHERE e.id = ? AND e.completion_status = 'completed'
    ");
    $stmt->execute([$enrollmentId]);
    $data = $stmt->fetch();

    if (!$data) {
        throw new Exception('Course not completed');
    }

    // Create certificate record
    $certNumber = generateCertificateNumber($userId, $courseId);
    $verificationCode = generateVerificationCode();

    $stmt = $db->prepare("
        INSERT INTO certificates_issued 
        (certificate_number, $certUserColumn, course_id, enrollment_id, 
         student_name, course_title, course_category, course_level,
         completion_date, verification_code)
        VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)
    ");

    $stmt->execute([
        $certNumber,
        $userId,
        $courseId,
        $enrollmentId,
        $data['first_name'] . ' ' . $data['last_name'],
        $data['title'],
        $data['category'],
        $data['level'],
        $data['completion_date'],
        $verificationCode
    ]);

    return $db->lastInsertId();
}

/**
 * Get user's certificates
 * 
 * @param int $userId User ID
 * @return array List of certificates
 */
function getUserCertificates($userId)
{
    try {
        $db = getDB();
        // Determine column name
        $certUserColumn = 'student_id';
        try {
            $colStmt = $db->query("SHOW COLUMNS FROM certificates_issued LIKE 'user_id'");
            if ($colStmt && $colStmt->fetch()) {
                $certUserColumn = 'user_id';
            }
        } catch (Exception $e) {
            error_log('getUserCertificates column probe: ' . $e->getMessage());
        }

        $stmt = $db->prepare("
            SELECT 
                ci.*,
                c.title as course_title,
                c.category
            FROM certificates_issued ci
            JOIN courses c ON ci.course_id = c.id
            WHERE ci.$certUserColumn = ? AND ci.is_valid = 1
            ORDER BY ci.issue_date DESC
        ");
        $stmt->execute([$userId]);
        return $stmt->fetchAll();
    } catch (Exception $e) {
        error_log("Error getting user certificates: " . $e->getMessage());
        return [];
    }
}

/**
 * Get certificate by ID
 * 
 * @param int $certificateId Certificate ID
 * @return array|false Certificate data or false
 */
function getCertificateById($certificateId)
{
    try {
        $db = getDB();
        $stmt = $db->prepare("
            SELECT * FROM certificates_issued 
            WHERE id = ? AND is_valid = 1
        ");
        $stmt->execute([$certificateId]);
        return $stmt->fetch();
    } catch (Exception $e) {
        error_log("Error getting certificate: " . $e->getMessage());
        return false;
    }
}

/**
 * Verify certificate by number and optional code
 * 
 * @param string $certificateNumber Certificate number
 * @param string|null $verificationCode Verification code (optional)
 * @return array|false Certificate data or false
 */
function verifyCertificate($certificateNumber, $verificationCode = null)
{
    try {
        $db = getDB();

        if ($verificationCode) {
            $stmt = $db->prepare("
                SELECT * FROM certificates_issued 
                WHERE certificate_number = ? AND verification_code = ? AND is_valid = 1
            ");
            $stmt->execute([$certificateNumber, $verificationCode]);
        } else {
            $stmt = $db->prepare("
                SELECT * FROM certificates_issued 
                WHERE certificate_number = ? AND is_valid = 1
            ");
            $stmt->execute([$certificateNumber]);
        }

        return $stmt->fetch();
    } catch (Exception $e) {
        error_log("Error verifying certificate: " . $e->getMessage());
        return false;
    }
}

/**
 * Track certificate download
 * 
 * @param int $certificateId Certificate ID
 * @return bool Success status
 */
function trackCertificateDownload($certificateId)
{
    try {
        $db = getDB();
        $stmt = $db->prepare("
            UPDATE certificates_issued 
            SET download_count = download_count + 1,
                last_downloaded = NOW()
            WHERE id = ?
        ");
        $stmt->execute([$certificateId]);
        return true;
    } catch (Exception $e) {
        error_log("Error tracking certificate download: " . $e->getMessage());
        return false;
    }
}

/**
 * Track certificate email
 * 
 * @param int $certificateId Certificate ID
 * @return bool Success status
 */
function trackCertificateEmail($certificateId)
{
    try {
        $db = getDB();
        $stmt = $db->prepare("
            UPDATE certificates_issued 
            SET emailed_count = emailed_count + 1,
                last_emailed = NOW()
            WHERE id = ?
        ");
        $stmt->execute([$certificateId]);
        return true;
    } catch (Exception $e) {
        error_log("Error tracking certificate email: " . $e->getMessage());
        return false;
    }
}

/**
 * Clear certificate settings cache
 * 
 * @return void
 */
function clearCertificateSettingsCache()
{
    if (function_exists('clearCache')) {
        clearCache('certificate_settings');
    }
}

/**
 * Get certificate for user and course
 * 
 * @param int $userId User ID
 * @param int $courseId Course ID
 * @return array|false Certificate data or false
 */
function getCertificateForUserCourse($userId, $courseId)
{
    try {
        $db = getDB();

        // Determine column name
        $certUserColumn = 'student_id';
        try {
            $colStmt = $db->query("SHOW COLUMNS FROM certificates_issued LIKE 'user_id'");
            if ($colStmt && $colStmt->fetch()) {
                $certUserColumn = 'user_id';
            }
        } catch (Exception $e) {
            error_log('getCertificateForUserCourse column probe: ' . $e->getMessage());
        }

        $stmt = $db->prepare("
            SELECT * FROM certificates_issued 
            WHERE $certUserColumn = ? AND course_id = ? AND is_valid = 1
            ORDER BY issue_date DESC
            LIMIT 1
        ");
        $stmt->execute([$userId, $courseId]);
        return $stmt->fetch();
    } catch (Exception $e) {
        error_log("Error getting certificate for user/course: " . $e->getMessage());
        return false;
    }
}
?>
