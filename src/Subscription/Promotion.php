<?php
/** @note PHP 8.4+ runtime target (EduBasic modernization) */

declare(strict_types=1);

namespace EduBasic\Subscription;

/**
 * Promotion code helpers — pure math + DB operations.
 * Behavioral parity with includes/subscription_functions.php promotion_* APIs.
 */
final class Promotion
{
    public static function normalizeCode(mixed $code): string
    {
        $normalized = strtoupper(trim((string) $code));
        $normalized = preg_replace('/[^A-Z0-9_-]+/', '', $normalized) ?? '';
        return substr($normalized, 0, 64);
    }

    /**
     * @return array<string, mixed>
     */
    public static function extractDetailsFromPaymentData(mixed $paymentData): array
    {
        if (is_array($paymentData)) {
            return $paymentData;
        }

        $raw = trim((string) $paymentData);
        if ($raw === '') {
            return [];
        }

        try {
            $decoded = json_decode($raw, true, 512, JSON_THROW_ON_ERROR);
            return is_array($decoded) ? $decoded : [];
        } catch (\JsonException) {
            return [];
        }
    }

    /**
     * Default structure for validatePromotionCodeForPlan responses.
     *
     * @return array<string, mixed>
     */
    public static function emptyValidationResult(string $message = 'Invalid discount code.'): array
    {
        return [
            'success' => false,
            'message' => $message,
            'promotion_code_id' => 0,
            'code' => '',
            'name' => '',
            'description' => '',
            'plan_id' => 0,
            'original_amount' => 0.0,
            'discount_amount' => 0.0,
            'final_amount' => 0.0,
            'currency' => 'SAR',
            'discount_type' => '',
            'discount_value' => 0.0,
        ];
    }

    /**
     * Pure discount calculation (percent or fixed).
     *
     * @return array{discount_type: string, discount_amount: float, final_amount: float}|null null if invalid config
     */
    public static function computeDiscount(float $originalAmount, string $discountType, float $discountValue): ?array
    {
        if ($originalAmount <= 0 || $discountValue <= 0) {
            return null;
        }

        $discountType = strtolower(trim($discountType));
        if ($discountType === 'percent') {
            $discountAmount = round($originalAmount * min(100, max(0, $discountValue)) / 100, 2);
        } else {
            $discountAmount = min($originalAmount, round($discountValue, 2));
            $discountType = 'fixed';
        }

        $discountAmount = min($originalAmount, max(0, round($discountAmount, 2)));
        $finalAmount = max(0, round($originalAmount - $discountAmount, 2));

        return [
            'discount_type' => $discountType,
            'discount_amount' => $discountAmount,
            'final_amount' => $finalAmount,
        ];
    }

    public static function cleanupExpiredReservations(?\PDO $db = null): int
    {
        $db = $db ?? self::pdo();
        if (!$db instanceof \PDO || !Schema::promotionTablesReady($db)) {
            return 0;
        }

        try {
            $stmt = $db->prepare("
                UPDATE promotion_code_redemptions
                SET
                    status = 'released',
                    notes = CASE
                        WHEN notes IS NULL OR notes = '' THEN 'Reservation expired'
                        ELSE CONCAT(notes, '\nReservation expired')
                    END,
                    updated_at = NOW()
                WHERE status = 'reserved'
                  AND reservation_expires_at IS NOT NULL
                  AND reservation_expires_at < NOW()
            ");
            $stmt->execute();
            return (int) $stmt->rowCount();
        } catch (\Throwable $e) {
            error_log('cleanupExpiredPromotionReservations failed: ' . $e->getMessage());
            return 0;
        }
    }

    /**
     * @return array<string, mixed>|null
     */
    public static function codeDetails(\PDO $db, mixed $promotionCode): ?array
    {
        if (!Schema::promotionTablesReady($db)) {
            return null;
        }

        $normalizedCode = self::normalizeCode($promotionCode);
        if ($normalizedCode === '') {
            return null;
        }

        try {
            $stmt = $db->prepare("
                SELECT pc.*, sp.name AS scoped_plan_name
                FROM promotion_codes pc
                LEFT JOIN subscription_plans sp ON sp.id = pc.plan_id
                WHERE pc.code = ?
                  AND pc.is_active = 1
                  AND (pc.starts_at IS NULL OR pc.starts_at <= NOW())
                  AND (pc.ends_at IS NULL OR pc.ends_at >= NOW())
                LIMIT 1
            ");
            $stmt->execute([$normalizedCode]);
            $row = $stmt->fetch(\PDO::FETCH_ASSOC);
            return is_array($row) ? $row : null;
        } catch (\Throwable $e) {
            error_log('getPromotionCodeDetails failed: ' . $e->getMessage());
            return null;
        }
    }

    /**
     * @return array<string, mixed>
     */
    public static function validateForPlan(\PDO $db, mixed $promotionCode, int $planId, string $email = ''): array
    {
        $result = self::emptyValidationResult();

        if (!Schema::promotionTablesReady($db)) {
            $result['message'] = 'Discount codes are not available right now.';
            return $result;
        }

        self::cleanupExpiredReservations($db);

        $normalizedCode = self::normalizeCode($promotionCode);
        if ($normalizedCode === '') {
            $result['message'] = 'Please enter a valid discount code.';
            return $result;
        }

        if ($planId <= 0) {
            $result['message'] = 'Please select a subscription plan before applying a discount code.';
            return $result;
        }

        $promo = self::codeDetails($db, $normalizedCode);
        if (!$promo) {
            $result['message'] = 'This discount code is invalid, inactive, or expired.';
            return $result;
        }

        $dateSql = Schema::planDateWindowSql($db);
        $stmt = $db->prepare("
            SELECT id, name, price, currency
            FROM subscription_plans
            WHERE id = ?
              AND is_active = 1
              {$dateSql}
            LIMIT 1
        ");
        $stmt->execute([$planId]);
        $plan = $stmt->fetch(\PDO::FETCH_ASSOC) ?: null;
        if (!is_array($plan)) {
            $result['message'] = 'The selected subscription plan is no longer available.';
            return $result;
        }

        $scopedPlanId = (int) ($promo['plan_id'] ?? 0);
        if ($scopedPlanId > 0 && $scopedPlanId !== $planId) {
            $result['message'] = 'This discount code does not apply to the selected plan.';
            return $result;
        }

        $originalAmount = (float) ($plan['price'] ?? 0);
        if ($originalAmount <= 0) {
            $result['message'] = 'This plan is already free and does not need a discount code.';
            return $result;
        }

        $maxTotalUses = isset($promo['max_total_uses']) ? (int) $promo['max_total_uses'] : 0;
        if ($maxTotalUses > 0) {
            $stmt = $db->prepare("
                SELECT COUNT(*)
                FROM promotion_code_redemptions
                WHERE promotion_code_id = ?
                  AND (
                        status = 'applied'
                        OR (
                            status = 'reserved'
                            AND (reservation_expires_at IS NULL OR reservation_expires_at >= NOW())
                        )
                      )
            ");
            $stmt->execute([(int) $promo['id']]);
            if ((int) $stmt->fetchColumn() >= $maxTotalUses) {
                $result['message'] = 'This discount code has reached its usage limit.';
                return $result;
            }
        }

        $email = strtolower(trim($email));
        $maxUsesPerEmail = isset($promo['max_uses_per_email']) ? (int) $promo['max_uses_per_email'] : 0;
        if ($email !== '' && $maxUsesPerEmail > 0) {
            $stmt = $db->prepare("
                SELECT COUNT(*)
                FROM promotion_code_redemptions
                WHERE promotion_code_id = ?
                  AND LOWER(email) = ?
                  AND (
                        status = 'applied'
                        OR (
                            status = 'reserved'
                            AND (reservation_expires_at IS NULL OR reservation_expires_at >= NOW())
                        )
                      )
            ");
            $stmt->execute([(int) $promo['id'], $email]);
            if ((int) $stmt->fetchColumn() >= $maxUsesPerEmail) {
                $result['message'] = 'This discount code has already been used for this email address.';
                return $result;
            }
        }

        $discountType = strtolower(trim((string) ($promo['discount_type'] ?? '')));
        $discountValue = (float) ($promo['discount_value'] ?? 0);
        $computed = self::computeDiscount($originalAmount, $discountType, $discountValue);
        if ($computed === null) {
            $result['message'] = 'This discount code is not configured correctly.';
            return $result;
        }

        $result['success'] = true;
        $result['message'] = $computed['final_amount'] <= 0
            ? 'Code applied. This registration will not require payment after verification.'
            : 'Discount code applied successfully.';
        $result['promotion_code_id'] = (int) ($promo['id'] ?? 0);
        $result['code'] = (string) ($promo['code'] ?? $normalizedCode);
        $result['name'] = (string) ($promo['name'] ?? 'Promotion');
        $result['description'] = (string) ($promo['description'] ?? '');
        $result['plan_id'] = $planId;
        $result['original_amount'] = $originalAmount;
        $result['discount_amount'] = $computed['discount_amount'];
        $result['final_amount'] = $computed['final_amount'];
        $result['currency'] = (string) ($plan['currency'] ?? 'SAR');
        $result['discount_type'] = $computed['discount_type'];
        $result['discount_value'] = $discountValue;

        return $result;
    }

    /**
     * @param array<string, mixed> $validationResult
     */
    public static function reserveRedemption(
        \PDO $db,
        array $validationResult,
        int $pendingRegistrationId,
        string $email,
        mixed $reservationExpiresAt
    ): int {
        if (
            !Schema::promotionTablesReady($db)
            || !($validationResult['success'] ?? false)
            || (int) ($validationResult['promotion_code_id'] ?? 0) <= 0
        ) {
            return 0;
        }

        try {
            $stmt = $db->prepare("
                INSERT INTO promotion_code_redemptions (
                    promotion_code_id,
                    pending_registration_id,
                    email,
                    plan_id,
                    code_snapshot,
                    status,
                    original_amount,
                    discount_amount,
                    final_amount,
                    currency,
                    reservation_expires_at,
                    created_at,
                    updated_at
                ) VALUES (?, ?, ?, ?, ?, 'reserved', ?, ?, ?, ?, ?, NOW(), NOW())
            ");
            $stmt->execute([
                (int) $validationResult['promotion_code_id'],
                $pendingRegistrationId,
                trim($email),
                (int) ($validationResult['plan_id'] ?? 0) ?: null,
                (string) ($validationResult['code'] ?? ''),
                (float) ($validationResult['original_amount'] ?? 0),
                (float) ($validationResult['discount_amount'] ?? 0),
                (float) ($validationResult['final_amount'] ?? 0),
                strtoupper((string) ($validationResult['currency'] ?? 'SAR')),
                $reservationExpiresAt ?: null,
            ]);
            return (int) $db->lastInsertId();
        } catch (\Throwable $e) {
            error_log('reservePromotionCodeRedemption failed: ' . $e->getMessage());
            return 0;
        }
    }

    /**
     * @return array<string, mixed>|null
     */
    public static function redemptionByPendingRegistration(\PDO $db, int $pendingRegistrationId): ?array
    {
        if (!Schema::promotionTablesReady($db)) {
            return null;
        }

        try {
            $stmt = $db->prepare("
                SELECT pr.*, pc.code, pc.name AS promotion_name, pc.description AS promotion_description
                FROM promotion_code_redemptions pr
                LEFT JOIN promotion_codes pc ON pc.id = pr.promotion_code_id
                WHERE pr.pending_registration_id = ?
                ORDER BY pr.created_at DESC, pr.id DESC
                LIMIT 1
            ");
            $stmt->execute([$pendingRegistrationId]);
            $row = $stmt->fetch(\PDO::FETCH_ASSOC);
            return is_array($row) ? $row : null;
        } catch (\Throwable $e) {
            error_log('getPromotionRedemptionByPendingRegistration failed: ' . $e->getMessage());
            return null;
        }
    }

    /**
     * @return array<string, mixed>|null
     */
    public static function redemptionById(\PDO $db, int $redemptionId): ?array
    {
        if (!Schema::promotionTablesReady($db) || $redemptionId <= 0) {
            return null;
        }

        try {
            $stmt = $db->prepare("
                SELECT pr.*, pc.code, pc.name AS promotion_name, pc.description AS promotion_description
                FROM promotion_code_redemptions pr
                LEFT JOIN promotion_codes pc ON pc.id = pr.promotion_code_id
                WHERE pr.id = ?
                LIMIT 1
            ");
            $stmt->execute([$redemptionId]);
            $row = $stmt->fetch(\PDO::FETCH_ASSOC);
            return is_array($row) ? $row : null;
        } catch (\Throwable $e) {
            error_log('getPromotionRedemptionById failed: ' . $e->getMessage());
            return null;
        }
    }

    public static function attachToUser(\PDO $db, int $redemptionId, int $userId): bool
    {
        if (!Schema::promotionTablesReady($db) || $redemptionId <= 0 || $userId <= 0) {
            return false;
        }

        try {
            $stmt = $db->prepare("
                UPDATE promotion_code_redemptions
                SET user_id = ?, updated_at = NOW()
                WHERE id = ?
            ");
            return $stmt->execute([$userId, $redemptionId]);
        } catch (\Throwable $e) {
            error_log('attachPromotionRedemptionToUser failed: ' . $e->getMessage());
            return false;
        }
    }

    public static function markApplied(
        \PDO $db,
        int $redemptionId,
        ?int $userId = null,
        ?int $paymentTransactionId = null,
        string $notes = ''
    ): bool {
        if (!Schema::promotionTablesReady($db) || $redemptionId <= 0) {
            return false;
        }

        try {
            $notes = trim($notes);
            $stmt = $db->prepare("
                UPDATE promotion_code_redemptions
                SET
                    status = 'applied',
                    user_id = COALESCE(?, user_id),
                    payment_transaction_id = COALESCE(?, payment_transaction_id),
                    applied_at = COALESCE(applied_at, NOW()),
                    notes = CASE
                        WHEN ? = '' THEN notes
                        WHEN notes IS NULL OR notes = '' THEN ?
                        ELSE CONCAT(notes, '\n', ?)
                    END,
                    updated_at = NOW()
                WHERE id = ?
            ");
            return $stmt->execute([
                $userId,
                $paymentTransactionId,
                $notes,
                $notes,
                $notes,
                $redemptionId,
            ]);
        } catch (\Throwable $e) {
            error_log('markPromotionRedemptionApplied failed: ' . $e->getMessage());
            return false;
        }
    }

    public static function releaseById(
        \PDO $db,
        int $redemptionId,
        string $notes = '',
        bool $allowAppliedRelease = false
    ): bool {
        if (!Schema::promotionTablesReady($db) || $redemptionId <= 0) {
            return false;
        }

        $allowedStatuses = $allowAppliedRelease ? ['reserved', 'applied'] : ['reserved'];
        $placeholders = implode(',', array_fill(0, count($allowedStatuses), '?'));
        $notes = trim($notes);
        $params = array_merge(
            [$notes, $notes, $notes],
            $allowedStatuses,
            [$redemptionId]
        );

        try {
            $stmt = $db->prepare("
                UPDATE promotion_code_redemptions
                SET
                    status = 'released',
                    notes = CASE
                        WHEN ? = '' THEN notes
                        WHEN notes IS NULL OR notes = '' THEN ?
                        ELSE CONCAT(notes, '\n', ?)
                    END,
                    updated_at = NOW()
                WHERE status IN ({$placeholders})
                  AND id = ?
            ");
            return $stmt->execute($params);
        } catch (\Throwable $e) {
            error_log('releasePromotionRedemptionById failed: ' . $e->getMessage());
            return false;
        }
    }

    public static function releaseForPendingRegistration(\PDO $db, int $pendingRegistrationId, string $notes = ''): int
    {
        if (!Schema::promotionTablesReady($db) || $pendingRegistrationId <= 0) {
            return 0;
        }

        $notes = trim($notes);
        try {
            $stmt = $db->prepare("
                UPDATE promotion_code_redemptions
                SET
                    status = 'released',
                    notes = CASE
                        WHEN ? = '' THEN notes
                        WHEN notes IS NULL OR notes = '' THEN ?
                        ELSE CONCAT(notes, '\n', ?)
                    END,
                    updated_at = NOW()
                WHERE pending_registration_id = ?
                  AND status = 'reserved'
            ");
            $stmt->execute([$notes, $notes, $notes, $pendingRegistrationId]);
            return (int) $stmt->rowCount();
        } catch (\Throwable $e) {
            error_log('releasePromotionRedemptionsForPendingRegistration failed: ' . $e->getMessage());
            return 0;
        }
    }

    private static function pdo(): ?\PDO
    {
        if (!function_exists('getDB')) {
            return null;
        }
        $db = getDB();
        return $db instanceof \PDO ? $db : null;
    }
}
