<?php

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

