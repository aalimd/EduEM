<?php
/** @note PHP 8.4+ runtime target (EduBasic modernization) */

declare(strict_types=1);

namespace EduBasic\Subscription;

/**
 * Currency catalog + formatting for subscriptions.
 * Owns pure logic formerly in includes/subscription_functions.php.
 */
final class Currency
{
    /**
     * @return array<string, array{name: string, symbol: string, name_ar: string}>
     */
    public static function supported(): array
    {
        return [
            'USD' => [
                'name' => 'US Dollar',
                'symbol' => '$',
                'name_ar' => 'US Dollar',
            ],
            'EUR' => [
                'name' => 'Euro',
                'symbol' => '€',
                'name_ar' => 'Euro',
            ],
            'GBP' => [
                'name' => 'British Pound',
                'symbol' => '£',
                'name_ar' => 'British Pound',
            ],
            'SAR' => [
                'name' => 'Saudi Riyal',
                'symbol' => 'SAR',
                'name_ar' => 'Saudi Riyal',
            ],
            'AED' => [
                'name' => 'UAE Dirham',
                'symbol' => 'AED',
                'name_ar' => 'UAE Dirham',
            ],
        ];
    }

    /**
     * Formatting symbols (includes EGP used by formatCurrency but not full catalog).
     *
     * @return array<string, string>
     */
    public static function symbols(): array
    {
        return [
            'USD' => '$',
            'EUR' => '€',
            'GBP' => '£',
            'SAR' => 'SAR',
            'EGP' => 'EGP',
            'AED' => 'AED',
        ];
    }

    public static function symbol(string $currency): string
    {
        $currency = strtoupper(trim($currency));
        $symbols = self::symbols();
        return $symbols[$currency] ?? $currency;
    }

    /**
     * Display currency code based on system setting + optional plan currency.
     */
    public static function display(?string $planCurrency = null): string
    {
        $displayMode = 'system';
        $systemCurrency = 'USD';

        if (function_exists('getSystemSetting')) {
            $displayMode = (string) getSystemSetting('currency_display_mode', 'system');
            $systemCurrency = (string) getSystemSetting('currency', 'USD');
        }

        if ($displayMode === 'system') {
            return $systemCurrency;
        }

        return $planCurrency !== null && $planCurrency !== ''
            ? (string) $planCurrency
            : $systemCurrency;
    }

    public static function format(float|int|string $amount, string $currency = 'USD'): string
    {
        $amount = (float) $amount;
        $currency = (string) $currency;
        $symbol = self::symbol($currency);

        switch ($currency) {
            case 'SAR':
            case 'EGP':
            case 'AED':
                return number_format($amount, 2, '.', ',') . ' ' . $symbol;

            default:
                return $symbol . number_format($amount, 2);
        }
    }
}
