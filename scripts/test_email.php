<?php
/** @note PHP 8.4+ runtime target (EduBasic modernization) */
/**
 * CLI mail diagnostic — never prints API keys.
 *
 * Usage:
 *   php scripts/test_email.php you@example.com
 *   php scripts/test_email.php you@example.com --show-config
 */
if (PHP_SAPI !== 'cli' && !defined('CLI_ACCESS')) {
    http_response_code(403);
    header('Content-Type: text/plain; charset=utf-8');
    exit("403 Forbidden: This script is CLI-only.\n");
}

require_once __DIR__ . '/../includes/email_functions.php';

$to = null;
$showConfig = false;
foreach (array_slice($argv, 1) as $arg) {
    if ($arg === '--show-config') {
        $showConfig = true;
        continue;
    }
    if ($to === null && $arg !== '' && $arg[0] !== '-') {
        $to = $arg;
    }
}

if ($to === null || !filter_var($to, FILTER_VALIDATE_EMAIL)) {
    fwrite(STDERR, "Usage: php scripts/test_email.php <recipient_email> [--show-config]\n");
    exit(1);
}

if ($showConfig) {
    $chain = function_exists('edubasicMailProviderChain') ? edubasicMailProviderChain() : [];
    $from = class_exists('EnvLoader') ? (string) EnvLoader::get('MAIL_FROM_ADDRESS', '') : '';
    $mailer = class_exists('EnvLoader') ? (string) EnvLoader::get('MAIL_MAILER', '') : '';
    $sndr = function_exists('edubasicMailApiKey') && edubasicMailApiKey('sndr') !== '';
    $zepto = function_exists('edubasicMailApiKey') && edubasicMailApiKey('zeptomail') !== '';
    echo "MAIL_MAILER={$mailer}\n";
    echo "MAIL_FROM_ADDRESS=" . ($from !== '' ? $from : '(empty)') . "\n";
    echo "SNDR_API_KEY set: " . ($sndr ? 'yes' : 'no') . "\n";
    echo "ZEPTOMAIL_API_KEY set: " . ($zepto ? 'yes' : 'no') . "\n";
    echo "curl extension: " . (function_exists('curl_init') ? 'yes' : 'NO') . "\n";
    echo "Provider chain: " . implode(' → ', $chain) . "\n";
    echo "---\n";
}

$subject = 'Test Email';
$message = '<p>Test email sent successfully from EM Edu Platform.</p>';

$ok = sendEmail($to, $subject, $message);
if ($ok) {
    echo "Successfully sent to {$to}\n";
    exit(0);
}

echo "Mail sending failed\n";
if (function_exists('edubasicMailLastError') && edubasicMailLastError() !== '') {
    echo "Reason: " . edubasicMailLastError() . "\n";
}
echo "\nChecklist:\n";
echo "  1. SNDR_API_KEY and/or ZEPTOMAIL_API_KEY set in .env\n";
echo "  2. MAIL_FROM_ADDRESS uses a domain verified in that provider's dashboard\n";
echo "  3. curl/openssl available on the server\n";
echo "  4. Hostinger allows outbound HTTPS to api.sndr.sh and api.zeptomail.com\n";
exit(1);
