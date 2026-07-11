<?php
/** @note PHP 8.4+ runtime target (EduBasic modernization) */

declare(strict_types=1);

use EduBasic\Subscription\Mutations;
use PHPUnit\Framework\TestCase;

final class SubscriptionMutationsTest extends TestCase
{
    public function testInvalidIdsAreRejectedWithoutWriting(): void
    {
        $this->assertFalse(Mutations::create(0, 1));
        $this->assertFalse(Mutations::create(1, 0));
        $this->assertFalse(Mutations::assign(0, 1));
        $this->assertFalse(Mutations::assign(1, 0));
        $this->assertFalse(Mutations::cancel(0));
    }

    public function testProcessPaymentStatusRejectsBadParams(): void
    {
        $result = Mutations::processPaymentStatus(0, 'completed', 1);
        $this->assertIsArray($result);
        $this->assertFalse($result['success'] ?? true);
        $this->assertArrayHasKey('message', $result);
    }
}
