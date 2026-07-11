<?php
/** @note PHP 8.4+ runtime target (EduBasic modernization) */

declare(strict_types=1);

use EduBasic\Subscription\PaymentStatus;
use EduBasic\Subscription\Promotion;
use EduBasic\Subscription\Schema;
use PHPUnit\Framework\TestCase;

final class SubscriptionPaymentPromotionTest extends TestCase
{
    public function testPaymentStatusNormalizePure(): void
    {
        $opts = ['pending', 'completed', 'failed'];
        $this->assertSame('completed', PaymentStatus::normalize('paid', $opts));
        $this->assertSame('completed', PaymentStatus::normalize('completed', $opts));
        $this->assertSame('pending', PaymentStatus::normalize('', $opts));
        $this->assertSame('failed', PaymentStatus::normalize('refunded', $opts));
        $this->assertSame('pending', PaymentStatus::normalize('unknown', $opts));

        $paidOpts = ['pending', 'paid', 'failed'];
        $this->assertSame('paid', PaymentStatus::normalize('completed', $paidOpts));
        $this->assertSame('paid', PaymentStatus::paidValue($paidOpts));
        $this->assertSame('completed', PaymentStatus::paidValue($opts));
    }

    public function testTransactionStatusValidation(): void
    {
        $this->assertTrue(PaymentStatus::isValidTransactionStatus('completed'));
        $this->assertTrue(PaymentStatus::isValidTransactionStatus('chargeback'));
        $this->assertFalse(PaymentStatus::isValidTransactionStatus('paid'));
        $this->assertFalse(PaymentStatus::isValidTransactionStatus(''));

        $bad = PaymentStatus::validateProcessInputs(0, 'completed', 1);
        $this->assertIsArray($bad);
        $this->assertFalse($bad['success']);

        $badStatus = PaymentStatus::validateProcessInputs(1, 'not-a-status', 1);
        $this->assertIsArray($badStatus);
        $this->assertSame('Invalid status.', $badStatus['message']);

        $this->assertNull(PaymentStatus::validateProcessInputs(5, 'completed', 0));
    }

    public function testPromotionDiscountMath(): void
    {
        $pct = Promotion::computeDiscount(100.0, 'percent', 20);
        $this->assertNotNull($pct);
        $this->assertEqualsWithDelta(20.0, $pct['discount_amount'], 0.001);
        $this->assertEqualsWithDelta(80.0, $pct['final_amount'], 0.001);
        $this->assertSame('percent', $pct['discount_type']);

        $fixed = Promotion::computeDiscount(50.0, 'fixed', 12.5);
        $this->assertNotNull($fixed);
        $this->assertEqualsWithDelta(12.5, $fixed['discount_amount'], 0.001);
        $this->assertEqualsWithDelta(37.5, $fixed['final_amount'], 0.001);
        $this->assertSame('fixed', $fixed['discount_type']);

        $cap = Promotion::computeDiscount(10.0, 'fixed', 99);
        $this->assertNotNull($cap);
        $this->assertEqualsWithDelta(10.0, $cap['discount_amount'], 0.001);
        $this->assertEqualsWithDelta(0.0, $cap['final_amount'], 0.001);

        $this->assertNull(Promotion::computeDiscount(0, 'percent', 10));
        $this->assertNull(Promotion::computeDiscount(10, 'percent', 0));
    }

    public function testEmptyValidationResultShape(): void
    {
        $r = Promotion::emptyValidationResult('x');
        $this->assertFalse($r['success']);
        $this->assertSame('x', $r['message']);
        $this->assertArrayHasKey('final_amount', $r);
        $this->assertArrayHasKey('promotion_code_id', $r);
    }

    public function testSchemaWithoutDb(): void
    {
        $this->assertFalse(Schema::promotionTablesReady(null));
    }

    public function testBcWrappersLoad(): void
    {
        require_once dirname(__DIR__) . '/includes/subscription_functions.php';
        $this->assertTrue(function_exists('normalizeSubscriptionPaymentStatus'));
        $this->assertTrue(function_exists('validatePromotionCodeForPlan'));
        $this->assertTrue(function_exists('cleanupExpiredPromotionReservations'));
        $this->assertTrue(function_exists('getPaidPaymentStatusValue'));
        $this->assertTrue(function_exists('subscriptionTableHasColumn'));
        $this->assertTrue(function_exists('processPaymentStatusUpdate'));
        $this->assertTrue(function_exists('updateUserSubscriptionRecord'));
    }

    public function testPaymentProcessAndRenewalHelpers(): void
    {
        $this->assertSame(
            '2026-02-14',
            \EduBasic\Subscription\Payment::computeRenewalEndDate('2026-01-01', '2026-01-15', 30)
        );
        $this->assertSame(
            '2026-01-31',
            \EduBasic\Subscription\Payment::computeRenewalEndDate('2026-01-01', null, 30)
        );
        // default duration when 0
        $this->assertSame(
            '2026-01-31',
            \EduBasic\Subscription\Payment::computeRenewalEndDate('2026-01-01', '0000-00-00', 0)
        );

        $r = \EduBasic\Subscription\Payment::processStatusUpdate(0, 'completed', 1);
        $this->assertFalse($r['success']);
        $this->assertSame('Invalid transaction.', $r['message']);

        $r2 = \EduBasic\Subscription\Mutations::processPaymentStatus(0, 'completed', 1);
        $this->assertFalse($r2['success']);
    }
}
