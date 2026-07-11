<?php
/** @note PHP 8.4+ runtime target (EduBasic modernization) */

declare(strict_types=1);

use EduBasic\Subscription\Currency;
use EduBasic\Subscription\Levels;
use EduBasic\Subscription\Promotion;
use EduBasic\Subscription\System;
use PHPUnit\Framework\TestCase;

final class SubscriptionPureHelpersTest extends TestCase
{
    public function testCurrencySupportedAndFormat(): void
    {
        $supported = Currency::supported();
        $this->assertArrayHasKey('SAR', $supported);
        $this->assertArrayHasKey('USD', $supported);
        $this->assertSame('$10.50', Currency::format(10.5, 'USD'));
        $this->assertSame('10.50 SAR', Currency::format(10.5, 'SAR'));
        $this->assertSame('$', Currency::symbol('USD'));
    }

    public function testPromotionNormalizeAndExtract(): void
    {
        $this->assertSame('SAVE-20', Promotion::normalizeCode(' save-20 '));
        $this->assertSame('ABC12', Promotion::normalizeCode('abc@12!!'));
        $this->assertSame([], Promotion::extractDetailsFromPaymentData(''));
        $this->assertSame(['a' => 1], Promotion::extractDetailsFromPaymentData(['a' => 1]));
        $this->assertSame(['code' => 'X'], Promotion::extractDetailsFromPaymentData('{"code":"X"}'));
        $this->assertSame([], Promotion::extractDetailsFromPaymentData('not-json'));
    }

    public function testLevelsAccessRules(): void
    {
        $this->assertSame('allow', Levels::normalizeAccessType('ALLOW'));
        $this->assertSame('inherit', Levels::normalizeAccessType('nope'));
        $this->assertFalse(Levels::courseSupportsPlanOverrides([
            'is_free' => 1,
            'subscription_level' => 'basic',
        ]));
        $this->assertTrue(Levels::courseSupportsPlanOverrides([
            'is_free' => 0,
            'subscription_level' => 'advanced',
        ]));

        $free = Levels::resolvePlanCourseEffectiveAccess(
            ['level' => 'basic', 'price' => 0],
            ['is_free' => 1, 'subscription_level' => 'free']
        );
        $this->assertSame(1, $free['effective_access']);
        $this->assertSame('free', $free['effective_source']);

        $allow = Levels::resolvePlanCourseEffectiveAccess(
            ['level' => 'basic', 'price' => 10],
            [
                'is_free' => 0,
                'subscription_level' => 'advanced',
                'access_type' => 'allow',
            ]
        );
        $this->assertSame(1, $allow['effective_access']);
        $this->assertSame('plan_allow', $allow['effective_source']);

        $deny = Levels::resolvePlanCourseEffectiveAccess(
            ['level' => 'premium', 'price' => 99],
            [
                'is_free' => 0,
                'subscription_level' => 'basic',
                'access_type' => 'deny',
            ]
        );
        $this->assertSame(0, $deny['effective_access']);

        $levelOk = Levels::resolvePlanCourseEffectiveAccess(
            ['level' => 'advanced', 'price' => 50],
            [
                'is_free' => 0,
                'subscription_level' => 'intermediate',
                'access_type' => 'inherit',
                'has_any_explicit_permissions' => 0,
            ]
        );
        $this->assertSame(1, $levelOk['effective_access']);
        $this->assertSame('course_default', $levelOk['effective_source']);
    }

    public function testSystemAndBcWrappers(): void
    {
        $this->assertIsBool(System::isEnabled());

        require_once dirname(__DIR__) . '/includes/subscription_functions.php';
        $this->assertSame(Currency::format(1, 'USD'), formatCurrency(1, 'USD'));
        $this->assertSame(Promotion::normalizeCode('x-1'), normalizePromotionCodeValue('x-1'));
        $this->assertSame(
            Levels::normalizeAccessType('deny'),
            normalizePlanCourseAccessType('deny')
        );
        $this->assertSame(
            Levels::accessHierarchy(),
            getCourseAccessLevelHierarchy()
        );
        $this->assertSame(System::isEnabled(), isSubscriptionSystemEnabled());
    }
}
