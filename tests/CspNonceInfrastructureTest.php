<?php
/** @note PHP 8.4+ runtime target (EduBasic modernization) */
declare(strict_types=1);

use EduBasic\Security\Csp;
use PHPUnit\Framework\TestCase;

/**
 * Locks the CSP nonce infrastructure used for the strict-CSP migration.
 *
 * The nonce must be present, random-looking, and consistently injected into
 * both the header value and the cspNonceAttr() output. A regression here would
 * silently produce an empty nonce and break the eventual strict policy.
 */
final class CspNonceInfrastructureTest extends TestCase
{
    public function testNonceIsNonEmptyAndBase64(): void
    {
        $nonce = Csp::nonce();
        $this->assertNotSame('', $nonce);
        // base64 of 16 random bytes = 24 chars ending with '='.
        $this->assertMatchesRegularExpression('#^[A-Za-z0-9+/]{22}==$#', $nonce);
    }

    public function testNonceIsStableWithinRequest(): void
    {
        $this->assertSame(Csp::nonce(), Csp::nonce());
    }

    public function testHeaderValueCarriesNonceAndDropsUnsafe(): void
    {
        $header = Csp::headerValue();
        $this->assertStringContainsString("'nonce-" . Csp::nonce() . "'", $header);
        $this->assertStringContainsString('frame-ancestors', $header);
        // The final strict header must not allow eval or inline.
        $this->assertStringNotContainsString("'unsafe-eval'", $header);
        $this->assertDoesNotMatchRegularExpression("/script-src[^;]*'unsafe-inline'/", $header);
    }

    public function testAttrHelperUsesSameNonce(): void
    {
        require_once dirname(__DIR__) . '/includes/csp.php';
        $this->assertTrue(function_exists('cspNonceAttr'));
        $this->assertStringContainsString(Csp::nonce(), cspNonceAttr());
        $this->assertStringStartsWith('nonce="', cspNonceAttr());
    }
}
