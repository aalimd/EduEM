<?php
/** @note PHP 8.4+ runtime target (EduBasic modernization) */
/**
 * Certificate Functions — BC wrappers over EduBasic\Certificates\Service
 */

// Prefer shared autoload (Composer + src/ fallback) via env.php when available.
$__edubasicEnv = dirname(__DIR__) . '/config/env.php';
if (is_file($__edubasicEnv)) {
    require_once $__edubasicEnv;
} else {
    $__edubasicAutoload = dirname(__DIR__) . '/includes/edubasic_autoload.php';
    if (is_file($__edubasicAutoload)) {
        require_once $__edubasicAutoload;
    }
}
unset($__edubasicEnv, $__edubasicAutoload);

/**
 * Get certificate settings with caching
 * @return array Certificate settings
 */
function getCertificateSettings()
{
    return \EduBasic\Certificates\Service::settings();
}

/**
 * Get active certificate signatures
 * @return array List of active signatures
 */
function getCertificateSignatures()
{
    return \EduBasic\Certificates\Service::signatures();
}

/**
 * Generate unique certificate number
 */
function generateCertificateNumber($userId, $courseId)
{
    return \EduBasic\Certificates\Service::generateNumber((int) $userId, (int) $courseId);
}

/**
 * Generate secure verification code
 */
function generateVerificationCode()
{
    return \EduBasic\Certificates\Service::generateVerificationCode();
}

/**
 * Issue certificate (create record)
 * @return int Certificate ID
 * @throws Exception if course not completed
 */
function issueCertificate($userId, $courseId, $enrollmentId)
{
    try {
        return \EduBasic\Certificates\Service::issue((int) $userId, (int) $courseId, (int) $enrollmentId);
    } catch (\RuntimeException $e) {
        throw new Exception($e->getMessage());
    }
}

/**
 * Get user's certificates
 * @return array List of certificates
 */
function getUserCertificates($userId)
{
    return \EduBasic\Certificates\Service::forUser((int) $userId);
}

/**
 * Get certificate by ID
 * @return array|false Certificate data or false
 */
function getCertificateById($certificateId)
{
    return \EduBasic\Certificates\Service::byId((int) $certificateId);
}

/**
 * Verify certificate by number and optional code
 * @return array|false Certificate data or false
 */
function verifyCertificate($certificateNumber, $verificationCode = null)
{
    return \EduBasic\Certificates\Service::verify(
        (string) $certificateNumber,
        $verificationCode !== null ? (string) $verificationCode : null
    );
}

/**
 * Track certificate download
 */
function trackCertificateDownload($certificateId)
{
    return \EduBasic\Certificates\Service::trackDownload((int) $certificateId);
}

/**
 * Track certificate email
 */
function trackCertificateEmail($certificateId)
{
    return \EduBasic\Certificates\Service::trackEmail((int) $certificateId);
}

/**
 * Clear certificate settings cache
 */
function clearCertificateSettingsCache()
{
    \EduBasic\Certificates\Service::clearSettingsCache();
}

/**
 * Get certificate for user and course
 * @return array|false Certificate data or false
 */
function getCertificateForUserCourse($userId, $courseId)
{
    return \EduBasic\Certificates\Service::forUserCourse((int) $userId, (int) $courseId);
}
