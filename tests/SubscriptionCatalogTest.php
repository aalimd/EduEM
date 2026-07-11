<?php
/** @note PHP 8.4+ runtime target (EduBasic modernization) */

declare(strict_types=1);

use EduBasic\Subscription\Catalog;
use PHPUnit\Framework\TestCase;

final class SubscriptionCatalogTest extends TestCase
{
    public function testCatalogLoadsAndReportsEnabledFlag(): void
    {
        // Loads legacy subscription_functions via facade
        $enabled = Catalog::isEnabled();
        $this->assertIsBool($enabled);
    }

    public function testAllowedLevelsAndCurrencies(): void
    {
        $levels = Catalog::allowedCourseLevels();
        $this->assertIsArray($levels);
        // Default setting should yield at least one non-empty level string
        $this->assertNotEmpty($levels);

        $currencies = Catalog::supportedCurrencies();
        $this->assertArrayHasKey('SAR', $currencies);
        $this->assertArrayHasKey('USD', $currencies);
    }

    public function testFormatMoneyAndDisplayCurrency(): void
    {
        $formatted = Catalog::formatMoney(10.5, 'SAR');
        $this->assertIsString($formatted);
        $this->assertStringContainsString('10.50', $formatted);

        $code = Catalog::displayCurrency(null);
        $this->assertNotSame('', $code);
    }

    public function testPlansAndUserHelpersAreArrays(): void
    {
        $plans = Catalog::plans(true, false);
        $this->assertIsArray($plans);

        $this->assertNull(Catalog::userSubscription(0));
        $this->assertSame(\EduBasic\Subscription\UserSubscriptions::emptyStats(), Catalog::userStats(0));
        $this->assertSame([], Catalog::userHistory(0));
        $this->assertFalse(Catalog::hasCourseAccess(0, 0));
    }

    public function testCourseAccessFacadeDelegates(): void
    {
        $this->assertFalse(\EduBasic\Course\Access::hasAccess(0, 0));
        $this->assertIsBool(\EduBasic\Course\Access::subscriptionSystemEnabled());
    }
}
