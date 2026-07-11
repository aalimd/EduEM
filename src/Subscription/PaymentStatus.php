<?php
/** @note PHP 8.4+ runtime target (EduBasic modernization) */

declare(strict_types=1);

namespace EduBasic\Subscription;

/**
 * Payment status normalization for user_subscriptions.payment_status
 * and payment_transactions.status validation.
 */
final class PaymentStatus
{
    /** @var list<string> */
    public const DEFAULT_SUBSCRIPTION_OPTIONS = ['pending', 'paid', 'completed', 'failed', 'refunded'];

    /** @var list<string> */
    public const TRANSACTION_STATUSES = [
        'pending',
        'processing',
        'completed',
        'failed',
        'cancelled',
        'refunded',
        'rejected',
        'chargeback',
    ];

    /** @var list<string>|null */
    private static ?array $optionsCache = null;

    /**
     * @return list<string>
     */
    public static function optionsForDb(\PDO $db): array
    {
        if (self::$optionsCache !== null) {
            return self::$optionsCache;
        }

        $options = self::DEFAULT_SUBSCRIPTION_OPTIONS;
        try {
            $stmt = $db->prepare("
                SELECT COLUMN_TYPE
                FROM information_schema.columns
                WHERE TABLE_SCHEMA = DATABASE()
                AND TABLE_NAME = 'user_subscriptions'
                AND COLUMN_NAME = 'payment_status'
                LIMIT 1
            ");
            $stmt->execute();
            $columnType = $stmt->fetchColumn();
            if (is_string($columnType) && $columnType !== '') {
                preg_match_all("/'([^']+)'/", $columnType, $matches);
                if (!empty($matches[1])) {
                    $options = array_values($matches[1]);
                }
            }
        } catch (\Throwable) {
            $options = self::DEFAULT_SUBSCRIPTION_OPTIONS;
        }

        self::$optionsCache = $options;
        return $options;
    }

    /**
     * Pure normalization against a known options list (no DB).
     *
     * @param list<string> $options
     */
    public static function normalize(string $status, array $options): string
    {
        $normalized = strtolower(trim($status));
        if ($normalized === '') {
            $normalized = 'pending';
        }
        if ($normalized === 'paid' && !in_array('paid', $options, true) && in_array('completed', $options, true)) {
            $normalized = 'completed';
        }
        if ($normalized === 'completed' && !in_array('completed', $options, true) && in_array('paid', $options, true)) {
            $normalized = 'paid';
        }
        if ($normalized === 'refunded' && !in_array('refunded', $options, true)) {
            $normalized = 'failed';
        }
        if (!in_array($normalized, $options, true)) {
            $normalized = in_array('pending', $options, true) ? 'pending' : ($options[0] ?? 'pending');
        }
        return $normalized;
    }

    public static function normalizeForDb(\PDO $db, string $status): string
    {
        return self::normalize($status, self::optionsForDb($db));
    }

    /**
     * @param list<string> $options
     */
    public static function paidValue(array $options): string
    {
        if (in_array('paid', $options, true)) {
            return 'paid';
        }
        if (in_array('completed', $options, true)) {
            return 'completed';
        }
        return $options[0] ?? 'pending';
    }

    public static function paidValueForDb(\PDO $db): string
    {
        return self::paidValue(self::optionsForDb($db));
    }

    public static function isValidTransactionStatus(string $status): bool
    {
        return in_array($status, self::TRANSACTION_STATUSES, true);
    }

    /**
     * Early validation for processPaymentStatusUpdate inputs (no DB).
     *
     * @return array{success: bool, message: string}|null null when inputs look processable
     */
    public static function validateProcessInputs(int $transactionId, string $status, int $adminId): ?array
    {
        if ($transactionId <= 0) {
            return ['success' => false, 'message' => 'Invalid transaction.'];
        }
        // adminId 0 was allowed by legacy body after transactionId check; Mutations facade
        // rejects adminId <= 0. Keep pure validation aligned with the full function:
        if (!self::isValidTransactionStatus($status)) {
            return ['success' => false, 'message' => 'Invalid status.'];
        }
        // adminId not hard-failed in legacy processPaymentStatusUpdate
        unset($adminId);
        return null;
    }

    /** @internal test helper */
    public static function resetCache(): void
    {
        self::$optionsCache = null;
    }
}
