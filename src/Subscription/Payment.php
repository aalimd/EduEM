<?php
/** @note PHP 8.4+ runtime target (EduBasic modernization) */

declare(strict_types=1);

namespace EduBasic\Subscription;

/**
 * Payment transaction processing and subscription record updates.
 * Owns logic formerly in processPaymentStatusUpdate / updateUserSubscriptionRecord.
 */
final class Payment
{
    public static function updateUserSubscriptionRecord(\PDO $db, int $subscriptionId, array $fieldValues): bool
    {
        if ($subscriptionId <= 0) {
            return false;
        }

        $assignments = [];
        $params = [];
        foreach ($fieldValues as $column => $value) {
            if (!Schema::tableHasColumn($db, 'user_subscriptions', (string) $column)) {
                continue;
            }
            $assignments[] = "{$column} = ?";
            $params[] = $value;
        }

        if (Schema::tableHasColumn($db, 'user_subscriptions', 'updated_at')) {
            $assignments[] = 'updated_at = NOW()';
        }

        if ($assignments === []) {
            return true;
        }

        $params[] = $subscriptionId;
        $stmt = $db->prepare('UPDATE user_subscriptions SET ' . implode(', ', $assignments) . ' WHERE id = ?');
        return $stmt->execute($params);
    }

    /**
     * Extend or set subscription end date from today / current end + duration.
     */
    public static function computeRenewalEndDate(string $today, mixed $currentEndDate, int $durationDays): string
    {
        if ($durationDays <= 0) {
            $durationDays = 30;
        }
        $currentEndTimestamp = (!empty($currentEndDate) && $currentEndDate !== '0000-00-00')
            ? strtotime((string) $currentEndDate)
            : false;
        $baseDate = ($currentEndTimestamp && $currentEndTimestamp > strtotime($today))
            ? (string) $currentEndDate
            : $today;
        return date('Y-m-d', strtotime($baseDate . ' + ' . $durationDays . ' days'));
    }

    public static function processStatusUpdate(int $transactionId, string $status, int $adminId, array $options = []): array
    {
        $db = getDB();
        if ($db === null) {
            return ['success' => false, 'message' => 'Database connection failed.'];
        }

        $transactionId = (int) $transactionId;
        $adminId = (int) $adminId;
        $status = (string) $status;
        if (!is_array($options)) {
            $options = [];
        }

        $early = PaymentStatus::validateProcessInputs($transactionId, $status, $adminId);
        if ($early !== null) {
            return $early;
        }

        $stmt = $db->prepare("
            SELECT pt.*, pm.provider, pm.name as payment_method_name,
                   u.id as user_id, u.email, u.first_name, u.last_name, u.current_plan_id,
                   sp.name as plan_name
            FROM payment_transactions pt
            LEFT JOIN payment_methods pm ON pt.payment_method_id = pm.id
            LEFT JOIN users u ON pt.user_id = u.id
            LEFT JOIN subscription_plans sp ON pt.plan_id = sp.id
            WHERE pt.id = ?
        ");
        $stmt->execute([$transactionId]);
        $transaction = $stmt->fetch(\PDO::FETCH_ASSOC);

        if (!is_array($transaction)) {
            return ['success' => false, 'message' => 'Transaction not found.'];
        }

        $userId = (int) ($transaction['user_id'] ?? 0);
        $planId = (int) ($transaction['plan_id'] ?? $transaction['current_plan_id'] ?? 0);
        $fullName = trim(($transaction['first_name'] ?? '') . ' ' . ($transaction['last_name'] ?? ''));
        $transactionSubscriptionId = (int) ($transaction['subscription_id'] ?? 0);
        $paymentData = \EduBasic\Subscription\Promotion::extractDetailsFromPaymentData($transaction['payment_data'] ?? '');
        $promotionRedemptionId = (int) ($paymentData['promotion_redemption_id'] ?? 0);
        $today = date('Y-m-d');

        if ($status === 'completed') {
            if ($userId <= 0) {
                return ['success' => false, 'message' => 'Invalid user for this transaction.'];
            }

            if ($planId <= 0 && !empty($transaction['subscription_id'])) {
                $stmt = $db->prepare("SELECT plan_id FROM user_subscriptions WHERE id = ?");
                $stmt->execute([(int) $transaction['subscription_id']]);
                $planId = (int) ($stmt->fetchColumn() ?: 0);
            }

            if ($planId <= 0 && !empty($transaction['description'])) {
                $planName = '';
                if (preg_match('/Subscription to\s+(.*)$/i', $transaction['description'], $matches)) {
                    $planName = trim($matches[1]);
                }
                if ($planName !== '') {
                    $stmt = $db->prepare("SELECT id FROM subscription_plans WHERE name = ? OR name_ar = ? LIMIT 1");
                    $stmt->execute([$planName, $planName]);
                    $planId = (int) ($stmt->fetchColumn() ?: 0);
                }
            }

            if ($planId <= 0) {
                return ['success' => false, 'message' => 'Subscription plan could not be resolved for this transaction.'];
            }

            try {
                $db->beginTransaction();

                $stmt = $db->prepare("
                    SELECT id, status, processed_at, subscription_id
                    FROM payment_transactions
                    WHERE id = ?
                    LIMIT 1
                    FOR UPDATE
                ");
                $stmt->execute([$transactionId]);
                $lockedTransaction = $stmt->fetch(\PDO::FETCH_ASSOC);

                if (!$lockedTransaction) {
                    throw new \RuntimeException('Transaction not found for processing.');
                }

                $alreadyCompleted = (($lockedTransaction['status'] ?? '') === 'completed' && !empty($lockedTransaction['processed_at']));
                $linkedSubscriptionId = (int) ($lockedTransaction['subscription_id'] ?? 0);
                $linkedSubscription = null;

                if ($linkedSubscriptionId > 0) {
                    $stmt = $db->prepare("
                        SELECT id, user_id, plan_id, status, start_date, end_date
                        FROM user_subscriptions
                        WHERE id = ?
                        LIMIT 1
                        FOR UPDATE
                    ");
                    $stmt->execute([$linkedSubscriptionId]);
                    $linkedSubscription = $stmt->fetch(\PDO::FETCH_ASSOC) ?: null;
                }

                $plan = getSubscriptionPlan($planId, false);
                if (!$plan) {
                    throw new \RuntimeException('Subscription plan could not be loaded for activation.');
                }

                $durationDays = (int) ($plan['duration_days'] ?? 0);
                if ($durationDays <= 0) {
                    $durationDays = 30;
                }

                $paidStatus = \EduBasic\Subscription\PaymentStatus::normalizeForDb($db, \EduBasic\Subscription\PaymentStatus::paidValueForDb($db));
                $metadataFields = [
                    'status' => 'active',
                    'payment_status' => $paidStatus,
                    'amount_paid' => $transaction['amount'],
                    'currency' => $transaction['currency'],
                    'transaction_id' => $transactionId,
                ];

                $stmt = $db->prepare("
                    SELECT id, user_id, plan_id, status, start_date, end_date
                    FROM user_subscriptions
                    WHERE user_id = ? AND plan_id = ? AND status = 'active' AND end_date >= CURDATE()
                    ORDER BY end_date DESC, id DESC
                    LIMIT 1
                    FOR UPDATE
                ");
                $stmt->execute([$userId, $planId]);
                $activeSubscription = $stmt->fetch(\PDO::FETCH_ASSOC) ?: null;
                $subscription = $activeSubscription;

                if ($alreadyCompleted && $activeSubscription) {
                    $activeSubscriptionId = (int) ($activeSubscription['id'] ?? 0);
                    $activeSubscriptionEndDate = $activeSubscription['end_date'] ?? null;

                    $stmt = $db->prepare("UPDATE payment_transactions SET status = 'completed', processed_at = COALESCE(processed_at, NOW()), subscription_id = ?, updated_at = NOW() WHERE id = ?");
                    $stmt->execute([$activeSubscriptionId, $transactionId]);

                    if (\EduBasic\Subscription\Schema::tableHasColumn($db, 'users', 'subscription_end_date')) {
                        $stmt = $db->prepare("
                            UPDATE users
                            SET is_active = 1, admin_approved = 1, subscription_status = 'active', current_plan_id = ?, subscription_end_date = ?
                            WHERE id = ?
                        ");
                        $stmt->execute([$planId, $activeSubscriptionEndDate, $userId]);
                    } else {
                        $stmt = $db->prepare("UPDATE users SET is_active = 1, admin_approved = 1, subscription_status = 'active', current_plan_id = ? WHERE id = ?");
                        $stmt->execute([$planId, $userId]);
                    }

                    $db->commit();
                    return ['success' => true, 'message' => 'Payment was already confirmed.'];
                }

                if (!$subscription && $linkedSubscription && (int) ($linkedSubscription['user_id'] ?? 0) === $userId && (int) ($linkedSubscription['plan_id'] ?? 0) === $planId) {
                    $subscription = $linkedSubscription;
                }

                if (!$subscription && function_exists('createUserSubscription')) {
                    $created = createUserSubscription($userId, $planId, $paidStatus);
                    if (!$created) {
                        throw new \RuntimeException('Subscription creation failed. Check plan status.');
                    }
                    $stmt = $db->prepare("
                        SELECT id, user_id, plan_id, status, start_date, end_date
                        FROM user_subscriptions
                        WHERE user_id = ? AND plan_id = ? AND status = 'active'
                        ORDER BY end_date DESC, id DESC
                        LIMIT 1
                        FOR UPDATE
                    ");
                    $stmt->execute([$userId, $planId]);
                    $subscription = $stmt->fetch(\PDO::FETCH_ASSOC) ?: null;
                }

                if (!$subscription) {
                    throw new \RuntimeException('Subscription record not found after confirmation.');
                }

                $subscriptionId = (int) ($subscription['id'] ?? 0);
                if ($subscriptionId <= 0) {
                    throw new \RuntimeException('Subscription record is invalid after confirmation.');
                }

                $subscriptionEndDate = $subscription['end_date'] ?? null;
                $currentEndTimestamp = (!empty($subscriptionEndDate) && $subscriptionEndDate !== '0000-00-00')
                    ? strtotime((string) $subscriptionEndDate)
                    : false;

                if ($activeSubscription) {
                    $baseDate = ($currentEndTimestamp && $currentEndTimestamp > strtotime($today))
                        ? $subscriptionEndDate
                        : $today;
                    $subscriptionEndDate = date('Y-m-d', strtotime($baseDate . ' + ' . $durationDays . ' days'));
                    $metadataFields['end_date'] = $subscriptionEndDate;
                } elseif ($alreadyCompleted && $linkedSubscription && $currentEndTimestamp && $currentEndTimestamp >= strtotime($today)) {
                    $subscriptionEndDate = (string) $linkedSubscription['end_date'];
                } else {
                    $baseDate = ($currentEndTimestamp && $currentEndTimestamp > strtotime($today))
                        ? $subscriptionEndDate
                        : $today;
                    $subscriptionEndDate = date('Y-m-d', strtotime($baseDate . ' + ' . $durationDays . ' days'));
                    $metadataFields['end_date'] = $subscriptionEndDate;
                }

                if (!self::updateUserSubscriptionRecord($db, $subscriptionId, $metadataFields)) {
                    throw new \RuntimeException('Failed to update subscription payment details.');
                }

                if ($subscriptionEndDate === null || $subscriptionEndDate === '' || $subscriptionEndDate === '0000-00-00') {
                    $stmt = $db->prepare("SELECT end_date FROM user_subscriptions WHERE id = ? LIMIT 1");
                    $stmt->execute([$subscriptionId]);
                    $subscriptionEndDate = $stmt->fetchColumn() ?: null;
                }

                $stmt = $db->prepare("UPDATE payment_transactions SET status = ?, processed_at = COALESCE(processed_at, NOW()), subscription_id = ?, updated_at = NOW() WHERE id = ?");
                $stmt->execute([$status, $subscriptionId, $transactionId]);

                if (\EduBasic\Subscription\Schema::tableHasColumn($db, 'users', 'subscription_end_date')) {
                    $stmt = $db->prepare("
                        UPDATE users
                        SET is_active = 1, admin_approved = 1, subscription_status = 'active', current_plan_id = ?, subscription_end_date = ?
                        WHERE id = ?
                    ");
                    $stmt->execute([$planId, $subscriptionEndDate, $userId]);
                } else {
                    $stmt = $db->prepare("UPDATE users SET is_active = 1, admin_approved = 1, subscription_status = 'active', current_plan_id = ? WHERE id = ?");
                    $stmt->execute([$planId, $userId]);
                }

                $stmt = $db->prepare("INSERT INTO user_activation_logs (user_id, action, performed_by, notes) VALUES (?, 'approved', ?, 'Payment confirmed')");
                $stmt->execute([$userId, $adminId]);

                if ($promotionRedemptionId > 0) {
                    \EduBasic\Subscription\Promotion::markApplied($db, $promotionRedemptionId, $userId > 0 ? $userId : null, (int) $transactionId, 'Payment confirmed');
                }

                if (function_exists('sendAccountActivatedEmail') && !empty($transaction['email'])) {
                    sendAccountActivatedEmail($transaction['email'], $fullName ?: 'User');
                }
                if (function_exists('sendEmail')) {
                    if (!empty($transaction['email'])) {
                        $subject = 'Subscription activated';
                        $body = "<p>Your payment was confirmed and your subscription is now active.</p>
                            <p><strong>Transaction ID:</strong> " . htmlspecialchars($transaction['transaction_id'] ?? 'N/A', ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') . "</p>";
                        $message = function_exists('buildEmailLayout')
                            ? buildEmailLayout('Subscription Activated', "Hello {$fullName}", $body, '', '', '#16a34a', 'Subscription activated')
                            : $body;
                        sendEmail($transaction['email'], $subject, $message);
                    }

                    $adminEmail = getSystemSetting('admin_email', '');
                    if (empty($adminEmail)) {
                        $adminEmail = getSystemSetting('support_email', '');
                    }
                    if (!empty($adminEmail)) {
                        $subject = 'Payment confirmed';
                        $adminBody = "<p>Subscription activated after payment confirmation.</p>
                            <p><strong>Student:</strong> " . htmlspecialchars($fullName ?: 'User', ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') . "</p>
                            <p><strong>Email:</strong> " . htmlspecialchars($transaction['email'] ?? 'N/A', ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') . "</p>
                            <p><strong>Plan:</strong> " . htmlspecialchars($transaction['plan_name'] ?? 'Subscription', ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') . "</p>
                            <p><strong>Transaction ID:</strong> " . htmlspecialchars($transaction['transaction_id'] ?? 'N/A', ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') . "</p>";
                        $message = function_exists('buildEmailLayout')
                            ? buildEmailLayout('Payment Confirmed', 'Admin Notification', $adminBody, '', '', '#0ea5e9', 'Payment confirmed')
                            : $adminBody;
                        sendEmail($adminEmail, $subject, $message);
                    }
                }

                $db->commit();
            } catch (\Throwable $activationError) {
                if ($db && $db->inTransaction()) {
                    $db->rollBack();
                }
                return ['success' => false, 'message' => $activationError->getMessage()];
            }
        } else {
            try {
                $db->beginTransaction();

                $stmt = $db->prepare("UPDATE payment_transactions SET status = ?, updated_at = NOW() WHERE id = ?");
                $stmt->execute([$status, $transactionId]);

                if ($transactionSubscriptionId > 0) {
                    if (!self::updateUserSubscriptionRecord($db, $transactionSubscriptionId, [
                        'payment_status' => \EduBasic\Subscription\PaymentStatus::normalizeForDb($db, $status),
                    ])) {
                        throw new \RuntimeException('Failed to update linked subscription payment status.');
                    }
                }

                if (
                    $promotionRedemptionId > 0
                    && in_array($status, ['failed', 'cancelled', 'rejected'], true)
                    && $transactionSubscriptionId <= 0
                ) {
                    \EduBasic\Subscription\Promotion::releaseById(
                        $db,
                        $promotionRedemptionId,
                        'Payment request was not completed.',
                        true
                    );
                }

                if ($userId > 0 && in_array($status, ['failed', 'rejected', 'refunded', 'chargeback'], true)) {
                    $stmt = $db->prepare("INSERT INTO user_activation_logs (user_id, action, performed_by, notes) VALUES (?, 'rejected', ?, 'Payment not confirmed')");
                    $stmt->execute([$userId, $adminId]);
                }

                $db->commit();
            } catch (\Throwable $paymentError) {
                if ($db && $db->inTransaction()) {
                    $db->rollBack();
                }
                return ['success' => false, 'message' => $paymentError->getMessage()];
            }

            if ($userId > 0 && in_array($status, ['failed', 'cancelled', 'refunded', 'rejected', 'chargeback'], true) && function_exists('sendEmail') && !empty($transaction['email'])) {
                $subject = 'Payment Not Confirmed';
                $body = "<p>We could not confirm your payment.</p>
                    <p>Please contact support if you have already paid.</p>";
                $message = function_exists('buildEmailLayout')
                    ? buildEmailLayout('Payment Not Confirmed', 'Hello', $body, '', '', '#dc2626', 'Payment not confirmed')
                    : $body;
                sendEmail($transaction['email'], $subject, $message);
            }
        }

        if (file_exists(dirname(__DIR__, 2) . '/includes/audit_log.php')) {
            require_once dirname(__DIR__, 2) . '/includes/audit_log.php';
            if (class_exists('AuditLog')) {
                AuditLog::logSystemAction('payment_status_updated', $adminId, [
                    'transaction_id' => $transactionId,
                    'status' => $status,
                    'user_id' => $userId
                ]);
            }
        }

        return ['success' => true, 'message' => 'Transaction status updated successfully.'];
    }
}
