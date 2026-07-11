<?php
/** @note PHP 8.4+ runtime target (EduBasic modernization) */

declare(strict_types=1);

namespace EduBasic\Subscription;

/**
 * Subscription write operations for typed call sites.
 * Create/assign/cancel owned by UserSubscriptions; payments by Payment.
 */
final class Mutations
{
    public static function create(int $userId, int $planId, string $paymentStatus = 'pending'): bool
    {
        if ($userId <= 0 || $planId <= 0) {
            return false;
        }
        return UserSubscriptions::create($userId, $planId, $paymentStatus);
    }

    /**
     * Assign a free plan only (legacy refuses paid without payment).
     */
    public static function assign(int $userId, int $planId, string $source = 'admin'): bool
    {
        if ($userId <= 0 || $planId <= 0) {
            return false;
        }
        return UserSubscriptions::assign($userId, $planId, $source);
    }

    public static function cancel(int $subscriptionId, ?int $userId = null): bool
    {
        if ($subscriptionId <= 0) {
            return false;
        }
        return UserSubscriptions::cancel($subscriptionId, $userId);
    }

    /**
     * @param array<string, mixed> $options
     * @return array<string, mixed>
     */
    public static function processPaymentStatus(int $transactionId, string $status, int $adminId, array $options = []): array
    {
        // Typed early rejects (facade-level): bad ids before processing
        if ($transactionId <= 0 || $adminId <= 0) {
            return ['success' => false, 'message' => 'Invalid payment update parameters.'];
        }
        $early = PaymentStatus::validateProcessInputs($transactionId, $status, $adminId);
        if ($early !== null) {
            return $early;
        }

        // Ensure legacy helpers (getSubscriptionPlan, createUserSubscription, email) are loaded
        Catalog::ensureLoaded();
        return Payment::processStatusUpdate($transactionId, $status, $adminId, $options);
    }
}
