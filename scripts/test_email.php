<?php
/** @note PHP 8.4+ runtime target (EduBasic modernization) */
if (PHP_SAPI !== 'cli' && !defined('CLI_ACCESS')) {
    http_response_code(403);
    header('Content-Type: text/plain; charset=utf-8');
    exit("403 Forbidden: This script is CLI-only.
");
}


require_once __DIR__ . '/../includes/email_functions.php';

$to = $argv[1] ?? null;
if (!$to) {
    fwrite(STDERR, "Usage: php scripts/test_email.php <recipient_email>\n");
    exit(1);
}

$subject = 'Test Email';
$message = '<p>Test email sent successfully.</p>';

$ok = sendEmail($to, $subject, $message);
echo $ok ? "Successfully sent\n" : "Mail sending failed\n";

