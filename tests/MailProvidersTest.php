<?php
/** @note PHP 8.4+ runtime target (EduBasic modernization) */

declare(strict_types=1);

use EduBasic\Security\Secrets;
use PHPUnit\Framework\TestCase;

require_once dirname(__DIR__) . '/includes/email_functions.php';

final class MailProvidersTest extends TestCase
{
    public function testResendKeyIsDedicated(): void
    {
        $env = [
            'MAIL_MAILER' => 'auto',
            'RESEND_API_KEY' => 're_test_key_abcdefghij',
            'MAIL_PASSWORD' => 'other-secret',
            'MAIL_HOST' => '',
        ];
        $this->assertSame('re_test_key_abcdefghij', edubasicMailApiKey('resend', $env));

        $env['RESEND_API_KEY'] = '';
        $env['MAIL_HOST'] = 'smtp.resend.com';
        $env['MAIL_USERNAME'] = 'resend';
        $this->assertSame('other-secret', edubasicMailApiKey('resend', $env));
    }

    public function testAutoPrefersResendWhenKeyPresent(): void
    {
        $env = [
            'MAIL_MAILER' => 'auto',
            'RESEND_API_KEY' => 're_primary_key_xxxxx',
            'SNDR_API_KEY' => 'sndr_live_backup',
            'ZEPTOMAIL_API_KEY' => 'zepto_also',
            'MAIL_HOST' => '',
            'MAIL_USERNAME' => '',
            'MAIL_PASSWORD' => '',
        ];
        $chain = edubasicMailProviderChain($env);
        $this->assertSame('resend', $chain[0]);
        $this->assertContains('sndr', $chain);
        $this->assertContains('zeptomail', $chain);
    }

    public function testResendPrefersSmtpByDefault(): void
    {
        $this->assertTrue(edubasicMailResendPrefersSmtp(['RESEND_TRANSPORT' => 'smtp']));
        $this->assertTrue(edubasicMailResendPrefersSmtp([]));
        $this->assertFalse(edubasicMailResendPrefersSmtp(['RESEND_TRANSPORT' => 'http']));
    }

    public function testSndrKeyNeverUsesMailPassword(): void
    {
        $env = [
            'MAIL_MAILER' => 'sndr',
            'MAIL_PASSWORD' => 'zepto-or-smtp-secret-should-not-be-used-for-sndr',
            'SNDR_API_KEY' => '',
        ];
        $this->assertSame('', edubasicMailApiKey('sndr', $env));

        $env['SNDR_API_KEY'] = 'sndr_live_testkey_abc';
        $this->assertSame('sndr_live_testkey_abc', edubasicMailApiKey('sndr', $env));
    }

    public function testZeptoUsesDedicatedKeyFirst(): void
    {
        $env = [
            'MAIL_MAILER' => 'zeptomail',
            'ZEPTOMAIL_API_KEY' => 'zepto-dedicated-key',
            'MAIL_PASSWORD' => 'legacy-password',
        ];
        $this->assertSame('zepto-dedicated-key', edubasicMailApiKey('zeptomail', $env));
    }

    public function testZeptoLegacyPasswordOnlyWhenMailerIsZepto(): void
    {
        $env = [
            'MAIL_MAILER' => 'sndr',
            'SNDR_API_KEY' => 'sndr_live_x',
            'MAIL_PASSWORD' => 'should-not-become-zepto-key',
            'ZEPTOMAIL_API_KEY' => '',
            'MAIL_HOST' => '',
        ];
        $this->assertSame('', edubasicMailApiKey('zeptomail', $env));

        $env['MAIL_HOST'] = 'smtp.zeptomail.com';
        $this->assertSame('should-not-become-zepto-key', edubasicMailApiKey('zeptomail', $env));
    }

    public function testDualKeysAutoFailoverChainSndrThenZepto(): void
    {
        $env = [
            'MAIL_MAILER' => 'sndr',
            'SNDR_API_KEY' => 'sndr_live_primary',
            'ZEPTOMAIL_API_KEY' => 'zepto_backup_token',
            'MAIL_HOST' => '',
            'MAIL_USERNAME' => '',
            'MAIL_PASSWORD' => '',
        ];
        $chain = edubasicMailProviderChain($env);
        $this->assertSame(['sndr', 'zeptomail'], $chain);
    }

    public function testDualKeysAutoFailoverChainZeptoThenSndr(): void
    {
        $env = [
            'MAIL_MAILER' => 'zeptomail',
            'SNDR_API_KEY' => 'sndr_live_backup',
            'ZEPTOMAIL_API_KEY' => 'zepto_primary_token',
        ];
        $chain = edubasicMailProviderChain($env);
        $this->assertSame(['zeptomail', 'sndr'], $chain);
    }

    public function testMailMailerPromotesToSndrWhenKeyPresent(): void
    {
        $env = [
            'MAIL_MAILER' => 'mail',
            'SNDR_API_KEY' => 'sndr_live_auto',
            'ZEPTOMAIL_API_KEY' => 'zepto_also',
        ];
        $chain = edubasicMailProviderChain($env);
        $this->assertSame('sndr', $chain[0]);
        $this->assertContains('zeptomail', $chain);
        $this->assertNotContains('mail', $chain);
    }

    public function testSecretsRedactSndrResendAndEmails(): void
    {
        $msg = Secrets::redact('key sndr_live_1jMm_3R_extra_long_secret and Bearer abc.def re_abcDEF1234567890 to=user@example.com');
        $this->assertStringNotContainsString('sndr_live_1jMm', $msg);
        $this->assertStringContainsString('sndr_[REDACTED]', $msg);
        $this->assertStringContainsString('Bearer [REDACTED]', $msg);
        $this->assertStringContainsString('re_[REDACTED]', $msg);
        $this->assertStringNotContainsString('user@example.com', $msg);

        $long = str_repeat('A', 48) . '==';
        $out = Secrets::redact('token=' . $long);
        $this->assertStringNotContainsString($long, $out);

        $this->assertSame('u***@example.com', Secrets::maskEmail('user@example.com'));
        $this->assertSame(64, strlen(Secrets::hashEmail('user@example.com')));
    }

    public function testAllTransactionalHelpersDelegateToSendEmail(): void
    {
        $path = dirname(__DIR__) . '/includes/email_functions.php';
        $src = (string) file_get_contents($path);
        foreach ([
            'sendWelcomeEmail',
            'sendVerificationEmail',
            'sendPasswordResetEmail',
            'sendAccountActivatedEmail',
            'sendAccountRejectedEmail',
            'sendAdminNotification',
            'sendCourseCompletionEmail',
        ] as $fn) {
            $this->assertStringContainsString('function ' . $fn, $src);
            // Each helper body (up to next function) must call sendEmail once.
            if (!preg_match(
                '/function\s+' . preg_quote($fn, '/') . '\b[\s\S]*?(?=\nfunction\s+\w+)/',
                $src,
                $m
            )) {
                $this->fail("Could not isolate body for {$fn}");
            }
            $this->assertStringContainsString(
                'sendEmail(',
                $m[0],
                "{$fn} must use sendEmail() so SNDR/Zepto failover applies"
            );
        }
    }
}
