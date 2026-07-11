<?php
/** @note PHP 8.4+ runtime target (EduBasic modernization) */

declare(strict_types=1);

use EduBasic\Subscription\Catalog;
use EduBasic\Subscription\Mutations;
use EduBasic\Subscription\Plans;
use EduBasic\Subscription\UserSubscriptions;
use PHPUnit\Framework\TestCase;

final class SubscriptionUserPlansTest extends TestCase
{
    public function testPlansInvalidAndList(): void
    {
        $this->assertNull(Plans::find(0));
        $this->assertNull(Catalog::plan(0));
        $plans = Plans::list(true, false);
        $this->assertIsArray($plans);
        $this->assertSame($plans, Catalog::plans(true, false));
    }

    public function testUserSubscriptionInvalidIds(): void
    {
        $this->assertNull(UserSubscriptions::current(0));
        $this->assertNull(Catalog::userSubscription(0));
        $this->assertFalse(UserSubscriptions::create(0, 1));
        $this->assertFalse(UserSubscriptions::create(1, 0));
        $this->assertFalse(Mutations::create(0, 1));
        $this->assertFalse(UserSubscriptions::assign(0, 1));
        $this->assertFalse(UserSubscriptions::cancel(0));
        $this->assertFalse(Mutations::cancel(0));
        $this->assertSame([], UserSubscriptions::history(0));
        $this->assertSame(UserSubscriptions::emptyStats(), Catalog::userStats(0));
    }

    public function testEmptyStatsShape(): void
    {
        $stats = UserSubscriptions::emptyStats();
        $this->assertArrayHasKey('total_subscriptions', $stats);
        $this->assertArrayHasKey('active_subscription', $stats);
        $this->assertArrayHasKey('total_spent', $stats);
        $this->assertArrayHasKey('last_subscription_date', $stats);
        $this->assertSame(0, $stats['total_subscriptions']);
        $this->assertNull($stats['active_subscription']);
    }

    public function testBcWrappers(): void
    {
        require_once dirname(__DIR__) . '/includes/subscription_functions.php';
        $this->assertTrue(function_exists('getSubscriptionPlans'));
        $this->assertTrue(function_exists('getSubscriptionPlan'));
        $this->assertTrue(function_exists('getUserSubscription'));
        $this->assertTrue(function_exists('createUserSubscription'));
        $this->assertTrue(function_exists('assignUserSubscription'));
        $this->assertTrue(function_exists('cancelUserSubscription'));
        $this->assertTrue(function_exists('getUserSubscriptionHistory'));
        $this->assertTrue(function_exists('getUserSubscriptionStats'));
        $this->assertTrue(function_exists('hasActivePaymentMethods'));

        $this->assertNull(getUserSubscription(0));
        $this->assertFalse(createUserSubscription(0, 1));
        $this->assertIsArray(getSubscriptionPlans(true, false));
        $this->assertIsBool(hasActivePaymentMethods());
    }
}
