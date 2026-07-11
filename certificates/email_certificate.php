<?php
/** @note PHP 8.4+ runtime target (EduBasic modernization) */
/**
 * Email Certificate Link
 * Sends the certificate view link to the student via email.
 */

require_once __DIR__ . '/../bootstrap.php';
require_once __DIR__ . '/../includes/certificate_functions.php';
require_once __DIR__ . '/../includes/email_functions.php';
require_once __DIR__ . '/../includes/csrf.php';

requireLogin();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['error' => 'Method not allowed']);
    exit;
}

// CSRF check
if (!validateCSRFToken($_POST['csrf_token'] ?? '')) {
    http_response_code(403);
    echo json_encode(['error' => 'Invalid CSRF token']);
    exit;
}

$cert_id = (int) ($_POST['cert_id'] ?? 0);
if ($cert_id <= 0) {
    http_response_code(400);
    echo json_encode(['error' => 'Invalid certificate ID']);
    exit;
}

$user = getCurrentUser();
$certificate = getCertificateById($cert_id);

if (!$certificate) {
    http_response_code(404);
    echo json_encode(['error' => 'Certificate not found']);
    exit;
}

// Only the owner, admin/supervisor, or the course instructor can email.
$certificateUserId = (int) ($certificate['user_id'] ?? $certificate['student_id'] ?? 0);
$canAccess = in_array($user['role'] ?? '', ['admin', 'supervisor'], true) || $certificateUserId === (int) ($user['id'] ?? 0);
if (!$canAccess && ($user['role'] ?? '') === 'instructor') {
    $db = getDB();
    $stmt = $db->prepare("SELECT id FROM courses WHERE id = ? AND instructor_id = ?");
    $stmt->execute([$certificate['course_id'], $user['id']]);
    $canAccess = (bool) $stmt->fetch();
}
if (!$canAccess) {
    http_response_code(403);
    echo json_encode(['error' => 'Access denied']);
    exit;
}

// Build certificate URL
$protocol = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') ? 'https' : 'http';
$host = $_SERVER['HTTP_HOST'] ?? 'localhost';
$basePath = function_exists('getBasePath') ? getBasePath() : '/';
$certUrl = $protocol . '://' . $host . $basePath . 'certificates/generate.php?cert_id=' . $cert_id;
$verifyUrl = $protocol . '://' . $host . $basePath . 'certificates/verify.php?code=' . urlencode($certificate['certificate_number']);

$settings = getCertificateSettings();
$orgName = $settings['organization_name'] ?? (function_exists('getAppBrandName') ? getAppBrandName() : 'EM Edu Platform');

// Build email
$studentName = htmlspecialchars($certificate['student_name'], ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
$courseTitle = htmlspecialchars($certificate['course_title'], ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
$certNumber = htmlspecialchars($certificate['certificate_number'], ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
$completionDate = date('F j, Y', strtotime($certificate['completion_date']));
$issueDate = date('F j, Y', strtotime($certificate['issue_date']));

$subject = "Your Certificate of Completion - {$certificate['course_title']}";

$emailBody = <<<HTML
<div style="font-family: 'Inter', Arial, sans-serif; max-width: 600px; margin: 0 auto; background: #ffffff;">
    <div style="background: linear-gradient(135deg, #1e40af, #3b82f6); padding: 32px; text-align: center; color: white;">
        <h1 style="font-size: 24px; margin: 0 0 8px;">🎓 Certificate of Completion</h1>
        <p style="margin: 0; opacity: 0.9; font-size: 14px;">{$orgName}</p>
    </div>
    <div style="padding: 32px;">
        <p style="font-size: 16px; color: #374151; margin-bottom: 20px;">
            Congratulations, <strong>{$studentName}</strong>!
        </p>
        <p style="font-size: 15px; color: #6b7280; line-height: 1.6; margin-bottom: 24px;">
            You have successfully completed <strong style="color: #1e40af;">{$courseTitle}</strong>.
            Your certificate is ready to view and download.
        </p>
        <div style="background: #f8fafc; border-left: 4px solid #1e40af; padding: 16px 20px; border-radius: 6px; margin-bottom: 24px;">
            <div style="font-size: 13px; color: #6b7280; margin-bottom: 4px;">Certificate Number</div>
            <div style="font-size: 15px; font-weight: 600; color: #1f2937; font-family: monospace;">{$certNumber}</div>
            <div style="font-size: 13px; color: #6b7280; margin-top: 8px;">Completed: {$completionDate}</div>
            <div style="font-size: 13px; color: #6b7280;">Issued: {$issueDate}</div>
        </div>
        <div style="text-align: center; margin: 28px 0;">
            <a href="{$certUrl}" style="display: inline-block; padding: 14px 32px; background: linear-gradient(135deg, #1e40af, #3b82f6); color: white; text-decoration: none; border-radius: 8px; font-weight: 600; font-size: 15px;">
                View Certificate
            </a>
        </div>
        <p style="font-size: 13px; color: #9ca3af; text-align: center;">
            Anyone can verify this certificate at:<br>
            <a href="{$verifyUrl}" style="color: #3b82f6;">{$verifyUrl}</a>
        </p>
    </div>
    <div style="padding: 16px 32px; background: #f8fafc; border-top: 1px solid #e5e7eb; text-align: center; font-size: 12px; color: #9ca3af;">
        &copy; {$orgName} &bull; This is an automated notification
    </div>
</div>
HTML;

// Send email to the certificate owner
$recipientEmail = $user['email'];
$sent = sendEmail($recipientEmail, $subject, $emailBody);

if ($sent) {
    trackCertificateEmail($cert_id);
    echo json_encode(['success' => true, 'message' => 'Certificate emailed to ' . $recipientEmail]);
} else {
    http_response_code(500);
    echo json_encode(['error' => 'Failed to send email. Please try again later.']);
}
