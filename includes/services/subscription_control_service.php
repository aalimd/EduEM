<?php
/**
 * Subscription Control Center Service
 * Read-focused data provider for unified admin control center.
 */

require_once __DIR__ . '/../subscription_functions.php';

class SubscriptionControlService
{
    private $db;
    private $tableExistsCache = [];
    private $tableColumnExistsCache = [];
    private $idempotencyTableEnsured = false;

    public function __construct($db = null)
    {
        $this->db = $db ?: getDB();
    }

    public function ensureFeatureFlagSetting()
    {
        if (!$this->db || !$this->tableExists('system_settings')) {
            return;
        }

        $existingValue = function_exists('getSystemSetting')
            ? getSystemSetting('subscription_control_center_enabled', null)
            : null;

        if ($existingValue !== null) {
            return;
        }

        if (function_exists('updateSystemSetting')) {
            updateSystemSetting(
                'subscription_control_center_enabled',
                'false',
                'Enable unified subscription control center for administrators'
            );
            return;
        }

        try {
            $stmt = $this->db->prepare("
                INSERT INTO system_settings (setting_key, setting_value, setting_description, updated_at)
                VALUES (?, ?, ?, NOW())
            ");
            $stmt->execute([
                'subscription_control_center_enabled',
                'false',
                'Enable unified subscription control center for administrators'
            ]);
        } catch (Exception $e) {
            error_log('SubscriptionControlService::ensureFeatureFlagSetting failed: ' . $e->getMessage());
        }

        $this->ensureIdempotencyTable();
    }

    public function isControlCenterEnabled()
    {
        $value = function_exists('getSystemSetting')
            ? getSystemSetting('subscription_control_center_enabled', 'false')
            : 'false';

        return $this->normalizeBoolSetting($value);
    }

    public function getDashboardSnapshot()
    {
        $snapshot = [
            'total_plans' => 0,
            'active_plans' => 0,
            'total_subscriptions' => 0,
            'active_subscriptions' => 0,
            'expiring_soon_subscriptions' => 0,
            'pending_payments' => 0,
            'pending_registrations' => 0,
            'activation_queue' => 0,
            'non_compliant_active_students' => 0,
            'last_refreshed_at' => date('Y-m-d H:i:s')
        ];

        if ($this->tableExists('subscription_plans')) {
            $snapshot['total_plans'] = $this->fetchCount("SELECT COUNT(*) FROM subscription_plans");
            $snapshot['active_plans'] = $this->fetchCount("
                SELECT COUNT(*)
                FROM subscription_plans
                WHERE is_active = 1
                  AND (start_date IS NULL OR start_date <= CURDATE())
                  AND (end_date IS NULL OR end_date >= CURDATE())
            ");
        }

        if ($this->tableExists('user_subscriptions')) {
            $snapshot['total_subscriptions'] = $this->fetchCount("SELECT COUNT(*) FROM user_subscriptions");
            $snapshot['active_subscriptions'] = $this->fetchCount("
                SELECT COUNT(*)
                FROM user_subscriptions
                WHERE status = 'active'
                  AND end_date >= CURDATE()
            ");
            $snapshot['expiring_soon_subscriptions'] = $this->fetchCount("
                SELECT COUNT(*)
                FROM user_subscriptions
                WHERE status = 'active'
                  AND end_date BETWEEN CURDATE() AND DATE_ADD(CURDATE(), INTERVAL 7 DAY)
            ");
        }

        if ($this->tableExists('payment_transactions')) {
            $snapshot['pending_payments'] = $this->fetchCount("
                SELECT COUNT(*)
                FROM payment_transactions
                WHERE status IN ('pending', 'processing')
            ");
        }

        if ($this->tableExists('pending_registrations')) {
            $snapshot['pending_registrations'] = $this->fetchCount("SELECT COUNT(*) FROM pending_registrations");
        }

        if ($this->tableExists('users')) {
            $snapshot['activation_queue'] = $this->fetchCount("
                SELECT COUNT(*)
                FROM users
                WHERE role = 'student'
                  AND (admin_approved = 0 OR subscription_status = 'pending' OR is_active = 0)
            ");
        }

        if ($this->tableExists('users') && $this->tableExists('user_subscriptions')) {
            $snapshot['non_compliant_active_students'] = $this->fetchCount("
                SELECT COUNT(*)
                FROM users u
                LEFT JOIN user_subscriptions us
                    ON us.user_id = u.id
                   AND us.status = 'active'
                   AND us.end_date >= CURDATE()
                WHERE u.role = 'student'
                  AND u.is_active = 1
                  AND u.admin_approved = 1
                  AND u.email_verified = 1
                  AND us.id IS NULL
            ");
        }

        return $snapshot;
    }

    public function getPlanOptions()
    {
        if (!$this->tableExists('subscription_plans')) {
            return [];
        }

        return $this->fetchAll("
            SELECT id, name, name_ar, level, price, currency, is_active
            FROM subscription_plans
            ORDER BY sort_order ASC, price ASC, id ASC
        ");
    }

    public function getAvailablePlanLevels()
    {
        return $this->getPlanLevelOptions();
    }

    public function getSystemSettingsOverview()
    {
        $supportedCurrencies = $this->getSupportedCurrencyMap();
        $currencyCodes = array_keys($supportedCurrencies);
        $fallbackCurrency = !empty($currencyCodes) ? (string) $currencyCodes[0] : 'SAR';

        $currency = strtoupper(trim((string) $this->readSystemSettingValue('currency', $fallbackCurrency)));
        if (!isset($supportedCurrencies[$currency])) {
            $currency = $fallbackCurrency;
        }

        $defaultCurrency = strtoupper(trim((string) $this->readSystemSettingValue('default_currency', $currency)));
        if (!isset($supportedCurrencies[$defaultCurrency])) {
            $defaultCurrency = $currency;
        }

        $priceUpdateMode = strtolower(trim((string) $this->readSystemSettingValue('price_update_mode', 'manual')));
        if (!in_array($priceUpdateMode, ['manual', 'automatic', 'scheduled'], true)) {
            $priceUpdateMode = 'manual';
        }

        $currencyDisplayMode = strtolower(trim((string) $this->readSystemSettingValue('currency_display_mode', 'system')));
        if (!in_array($currencyDisplayMode, ['system', 'plan'], true)) {
            $currencyDisplayMode = 'system';
        }

        $freeCourseLimit = (int) $this->readSystemSettingValue('free_course_limit', 0);
        if ($freeCourseLimit < 0) {
            $freeCourseLimit = 0;
        }

        return [
            'subscription_system_enabled' => $this->normalizeBoolSetting(
                $this->readSystemSettingValue('subscription_system_enabled', 'true')
            ),
            'trial_auto_assign' => $this->normalizeBoolSetting(
                $this->readSystemSettingValue('trial_auto_assign', 'false')
            ),
            'free_course_limit' => $freeCourseLimit,
            'currency' => $currency,
            'default_currency' => $defaultCurrency,
            'price_update_mode' => $priceUpdateMode,
            'currency_display_mode' => $currencyDisplayMode,
            'supported_currencies' => $supportedCurrencies
        ];
    }

    public function getSubscriptionFeaturesOverview($limit = 200)
    {
        if (!$this->tableExists('subscription_features')) {
            return [];
        }

        $limit = $this->clampLimit($limit, 200, 1000);
        $titleArSelect = $this->tableHasColumn('subscription_features', 'title_ar') ? 'sf.title_ar' : "''";
        $descriptionArSelect = $this->tableHasColumn('subscription_features', 'description_ar') ? 'sf.description_ar' : "''";
        $isActiveSelect = $this->tableHasColumn('subscription_features', 'is_active') ? 'sf.is_active' : '1';
        $createdAtSelect = $this->tableHasColumn('subscription_features', 'created_at') ? 'sf.created_at' : 'NULL';
        $updatedAtSelect = $this->tableHasColumn('subscription_features', 'updated_at') ? 'sf.updated_at' : 'NULL';

        return $this->fetchAll("
            SELECT
                sf.id,
                sf.title,
                {$titleArSelect} AS title_ar,
                sf.description,
                {$descriptionArSelect} AS description_ar,
                sf.icon,
                sf.icon_color,
                {$isActiveSelect} AS is_active,
                sf.sort_order,
                {$createdAtSelect} AS created_at,
                {$updatedAtSelect} AS updated_at
            FROM subscription_features sf
            ORDER BY sf.sort_order ASC, sf.id ASC
            LIMIT {$limit}
        ");
    }

    public function getSubscriptionFaqsOverview($limit = 200)
    {
        if (!$this->tableExists('subscription_faqs')) {
            return [];
        }

        $limit = $this->clampLimit($limit, 200, 1000);
        $questionArSelect = $this->tableHasColumn('subscription_faqs', 'question_ar') ? 'sf.question_ar' : "''";
        $answerArSelect = $this->tableHasColumn('subscription_faqs', 'answer_ar') ? 'sf.answer_ar' : "''";
        $isActiveSelect = $this->tableHasColumn('subscription_faqs', 'is_active') ? 'sf.is_active' : '1';
        $createdAtSelect = $this->tableHasColumn('subscription_faqs', 'created_at') ? 'sf.created_at' : 'NULL';
        $updatedAtSelect = $this->tableHasColumn('subscription_faqs', 'updated_at') ? 'sf.updated_at' : 'NULL';

        return $this->fetchAll("
            SELECT
                sf.id,
                sf.question,
                {$questionArSelect} AS question_ar,
                sf.answer,
                {$answerArSelect} AS answer_ar,
                {$isActiveSelect} AS is_active,
                sf.sort_order,
                {$createdAtSelect} AS created_at,
                {$updatedAtSelect} AS updated_at
            FROM subscription_faqs sf
            ORDER BY sf.sort_order ASC, sf.id ASC
            LIMIT {$limit}
        ");
    }

    public function getPaymentMethodsOverview($limit = 200)
    {
        if (!$this->tableExists('payment_methods')) {
            return [];
        }

        $limit = $this->clampLimit($limit, 200, 1000);
        $descriptionSelect = $this->tableHasColumn('payment_methods', 'description') ? 'pm.description' : "''";
        $providerSelect = $this->tableHasColumn('payment_methods', 'provider') ? 'pm.provider' : "'other'";
        $providerConfigSelect = $this->tableHasColumn('payment_methods', 'provider_config') ? 'pm.provider_config' : "''";
        $currencySelect = $this->tableHasColumn('payment_methods', 'currency') ? 'pm.currency' : "'SAR'";
        $processingFeeSelect = $this->tableHasColumn('payment_methods', 'processing_fee') ? 'pm.processing_fee' : '0';
        $minAmountSelect = $this->tableHasColumn('payment_methods', 'min_amount') ? 'pm.min_amount' : '0';
        $maxAmountSelect = $this->tableHasColumn('payment_methods', 'max_amount') ? 'pm.max_amount' : 'NULL';
        $isActiveSelect = $this->tableHasColumn('payment_methods', 'is_active') ? 'pm.is_active' : '1';
        $sortOrderSelect = $this->tableHasColumn('payment_methods', 'sort_order') ? 'pm.sort_order' : '0';
        $testModeSelect = $this->tableHasColumn('payment_methods', 'test_mode') ? 'pm.test_mode' : '0';
        $createdAtSelect = $this->tableHasColumn('payment_methods', 'created_at') ? 'pm.created_at' : 'NULL';
        $updatedAtSelect = $this->tableHasColumn('payment_methods', 'updated_at') ? 'pm.updated_at' : 'NULL';

        return $this->fetchAll("
            SELECT
                pm.id,
                pm.name,
                {$descriptionSelect} AS description,
                {$providerSelect} AS provider,
                {$providerConfigSelect} AS provider_config,
                {$currencySelect} AS currency,
                {$processingFeeSelect} AS processing_fee,
                {$minAmountSelect} AS min_amount,
                {$maxAmountSelect} AS max_amount,
                {$isActiveSelect} AS is_active,
                {$sortOrderSelect} AS sort_order,
                {$testModeSelect} AS test_mode,
                {$createdAtSelect} AS created_at,
                {$updatedAtSelect} AS updated_at
            FROM payment_methods pm
            ORDER BY sort_order ASC, name ASC
            LIMIT {$limit}
        ");
    }

    public function getPromotionCodesOverview($limit = 120)
    {
        if (!$this->tableExists('promotion_codes')) {
            return [];
        }

        $limit = $this->clampLimit($limit, 120, 1000);
        $hasRedemptions = $this->tableExists('promotion_code_redemptions');

        if ($hasRedemptions) {
            return $this->fetchAll("
                SELECT
                    pc.id,
                    pc.code,
                    pc.name,
                    pc.description,
                    pc.plan_id,
                    pc.discount_type,
                    pc.discount_value,
                    pc.max_total_uses,
                    pc.max_uses_per_email,
                    pc.starts_at,
                    pc.ends_at,
                    pc.is_active,
                    pc.created_at,
                    pc.updated_at,
                    sp.name AS plan_name,
                    COUNT(pr.id) AS total_redemptions,
                    COALESCE(SUM(CASE WHEN pr.status = 'applied' THEN 1 ELSE 0 END), 0) AS applied_redemptions,
                    COALESCE(SUM(CASE WHEN pr.status = 'reserved' AND (pr.reservation_expires_at IS NULL OR pr.reservation_expires_at >= NOW()) THEN 1 ELSE 0 END), 0) AS active_reservations,
                    MAX(pr.applied_at) AS last_applied_at
                FROM promotion_codes pc
                LEFT JOIN subscription_plans sp ON sp.id = pc.plan_id
                LEFT JOIN promotion_code_redemptions pr ON pr.promotion_code_id = pc.id
                GROUP BY
                    pc.id, pc.code, pc.name, pc.description, pc.plan_id, pc.discount_type, pc.discount_value,
                    pc.max_total_uses, pc.max_uses_per_email, pc.starts_at, pc.ends_at, pc.is_active,
                    pc.created_at, pc.updated_at, sp.name
                ORDER BY pc.is_active DESC, pc.updated_at DESC, pc.id DESC
                LIMIT {$limit}
            ");
        }

        return $this->fetchAll("
            SELECT
                pc.id,
                pc.code,
                pc.name,
                pc.description,
                pc.plan_id,
                pc.discount_type,
                pc.discount_value,
                pc.max_total_uses,
                pc.max_uses_per_email,
                pc.starts_at,
                pc.ends_at,
                pc.is_active,
                pc.created_at,
                pc.updated_at,
                sp.name AS plan_name,
                0 AS total_redemptions,
                0 AS applied_redemptions,
                0 AS active_reservations,
                NULL AS last_applied_at
            FROM promotion_codes pc
            LEFT JOIN subscription_plans sp ON sp.id = pc.plan_id
            ORDER BY pc.is_active DESC, pc.updated_at DESC, pc.id DESC
            LIMIT {$limit}
        ");
    }

    public function getPlansOverview($limit = 120)
    {
        if (!$this->tableExists('subscription_plans')) {
            return [];
        }

        $limit = $this->clampLimit($limit, 120, 1000);
        $hasSubscriptions = $this->tableExists('user_subscriptions');
        $hasPlanUpdatedAt = $this->tableHasColumn('subscription_plans', 'updated_at');
        $planUpdatedSelect = $hasPlanUpdatedAt ? 'sp.updated_at' : 'NULL';
        $planUpdatedFallbackSelect = $hasPlanUpdatedAt ? 'updated_at' : 'NULL';
        $planUpdatedGroupClause = $hasPlanUpdatedAt ? ', sp.updated_at' : '';

        if ($hasSubscriptions) {
            return $this->fetchAll("
                SELECT
                    sp.id,
                    sp.name,
                    sp.name_ar,
                    sp.level,
                    sp.price,
                    sp.currency,
                    sp.duration_days,
                    sp.max_courses,
                    sp.start_date,
                    sp.end_date,
                    sp.is_active,
                    sp.sort_order,
                    sp.created_at,
                    {$planUpdatedSelect} AS updated_at,
                    COALESCE(SUM(CASE WHEN us.status = 'active' AND us.end_date >= CURDATE() THEN 1 ELSE 0 END), 0) AS active_subscribers
                FROM subscription_plans sp
                LEFT JOIN user_subscriptions us ON us.plan_id = sp.id
                GROUP BY
                    sp.id, sp.name, sp.name_ar, sp.level, sp.price, sp.currency,
                    sp.duration_days, sp.max_courses, sp.start_date, sp.end_date,
                    sp.is_active, sp.sort_order, sp.created_at{$planUpdatedGroupClause}
                ORDER BY sp.sort_order ASC, sp.price ASC, sp.id ASC
                LIMIT {$limit}
            ");
        }

        return $this->fetchAll("
            SELECT
                id,
                name,
                name_ar,
                level,
                price,
                currency,
                duration_days,
                max_courses,
                start_date,
                end_date,
                is_active,
                sort_order,
                created_at,
                {$planUpdatedFallbackSelect} AS updated_at,
                0 AS active_subscribers
            FROM subscription_plans
            ORDER BY sort_order ASC, price ASC, id ASC
            LIMIT {$limit}
        ");
    }

    public function getStudentOptions($limit = 120)
    {
        if (!$this->tableExists('users')) {
            return [];
        }

        $limit = $this->clampLimit($limit, 120, 1000);

        return $this->fetchAll("
            SELECT
                id,
                username,
                email,
                first_name,
                last_name,
                is_active,
                admin_approved,
                subscription_status
            FROM users
            WHERE role = 'student'
            ORDER BY created_at DESC, id DESC
            LIMIT {$limit}
        ");
    }

    public function getCourseMatrixOverview($planId, $limit = 250)
    {
        if ($planId <= 0 || !$this->tableExists('courses')) {
            return [];
        }

        if (function_exists('getPlanAccessibleCourses')) {
            $rows = getPlanAccessibleCourses((int) $planId);
            $limit = $this->clampLimit($limit, 250, 1200);
            return array_slice($rows, 0, $limit);
        }

        $limit = $this->clampLimit($limit, 250, 1200);
        $hasMatrix = $this->tableExists('course_subscription_permissions');

        if ($hasMatrix) {
            return $this->fetchAll("
                SELECT
                    c.id,
                    c.title,
                    c.category,
                    c.subscription_level,
                    c.is_free,
                    c.is_active,
                    COALESCE(csp.access_type, 'inherit') AS access_type
                FROM courses c
                LEFT JOIN course_subscription_permissions csp
                    ON csp.course_id = c.id
                   AND csp.plan_id = ?
                WHERE c.is_active = 1
                ORDER BY c.category ASC, c.title ASC
                LIMIT {$limit}
            ", [(int) $planId]);
        }

        return $this->fetchAll("
            SELECT
                c.id,
                c.title,
                c.category,
                c.subscription_level,
                c.is_free,
                c.is_active,
                'inherit' AS access_type
            FROM courses c
            WHERE c.is_active = 1
            ORDER BY c.category ASC, c.title ASC
            LIMIT {$limit}
        ");
    }

    public function getCourseMatrixStats($planId)
    {
        $stats = [
            'allowed_courses' => 0,
            'accessible_courses' => 0,
            'explicit_allowed_courses' => 0,
            'denied_courses' => 0,
            'inherited_courses' => 0,
            'explicit_permissions' => 0,
            'free_courses' => 0,
            'default_accessible_courses' => 0,
            'default_blocked_courses' => 0,
            'total_courses' => 0
        ];

        if ($planId <= 0 || !$this->tableExists('courses')) {
            return $stats;
        }

        if (function_exists('getCoursePermissionStats')) {
            $resolved = getCoursePermissionStats((int) $planId);
            if (is_array($resolved)) {
                return array_merge($stats, $resolved);
            }
        }

        if (!$this->tableExists('course_subscription_permissions')) {
            $stats['total_courses'] = $this->fetchCount("SELECT COUNT(*) FROM courses WHERE is_active = 1");
            $stats['inherited_courses'] = $stats['total_courses'];
            return $stats;
        }

        $row = $this->fetchOne("
            SELECT
                SUM(CASE WHEN COALESCE(csp.access_type, 'inherit') = 'allow' THEN 1 ELSE 0 END) AS allowed_courses,
                SUM(CASE WHEN COALESCE(csp.access_type, 'inherit') = 'deny' THEN 1 ELSE 0 END) AS denied_courses,
                SUM(CASE WHEN COALESCE(csp.access_type, 'inherit') = 'inherit' THEN 1 ELSE 0 END) AS inherited_courses,
                COUNT(*) AS total_courses
            FROM courses c
            LEFT JOIN course_subscription_permissions csp
                ON csp.course_id = c.id
               AND csp.plan_id = ?
            WHERE c.is_active = 1
        ", [(int) $planId]);

        if (!$row) {
            return $stats;
        }

        foreach ($stats as $key => $value) {
            $stats[$key] = (int) ($row[$key] ?? 0);
        }

        return $stats;
    }

    public function getSubscriptionsOverview($limit = 120)
    {
        if (!$this->tableExists('user_subscriptions')) {
            return [];
        }

        $limit = $this->clampLimit($limit, 120, 1000);
        $subscriptionPaymentStatusSelect = $this->tableHasColumn('user_subscriptions', 'payment_status') ? 'us.payment_status' : "''";
        $subscriptionAmountFallback = $this->tableHasColumn('user_subscriptions', 'amount_paid') ? 'us.amount_paid' : '0';
        $subscriptionCurrencyFallback = $this->tableHasColumn('user_subscriptions', 'currency') ? 'us.currency' : 'sp.currency';
        $subscriptionCreatedAtSelect = $this->tableHasColumn('user_subscriptions', 'created_at') ? 'us.created_at' : 'NULL';
        $subscriptionUpdatedSelect = $this->tableHasColumn('user_subscriptions', 'updated_at') ? 'us.updated_at' : 'NULL';
        $paymentJoin = '';
        $paymentAmountSelect = $subscriptionAmountFallback;
        $paymentCurrencySelect = $subscriptionCurrencyFallback;

        if ($this->tableExists('payment_transactions')) {
            $paymentJoin = "
                LEFT JOIN (
                    SELECT subscription_id, MAX(id) AS latest_payment_id
                    FROM payment_transactions
                    WHERE subscription_id IS NOT NULL
                    GROUP BY subscription_id
                ) latest_pt ON latest_pt.subscription_id = us.id
                LEFT JOIN payment_transactions pt ON pt.id = latest_pt.latest_payment_id
            ";
            $paymentAmountSelect = "COALESCE(pt.amount, {$subscriptionAmountFallback})";
            $paymentCurrencySelect = "COALESCE(pt.currency, {$subscriptionCurrencyFallback})";
        }

        return $this->fetchAll("
            SELECT
                us.id,
                us.user_id,
                us.plan_id,
                us.start_date,
                us.end_date,
                us.status,
                {$subscriptionPaymentStatusSelect} AS payment_status,
                {$paymentAmountSelect} AS amount_paid,
                {$paymentCurrencySelect} AS currency,
                {$subscriptionCreatedAtSelect} AS created_at,
                {$subscriptionUpdatedSelect} AS updated_at,
                u.username,
                u.email,
                u.first_name,
                u.last_name,
                u.is_active AS user_is_active,
                u.subscription_status AS user_subscription_status,
                sp.name AS plan_name,
                sp.level AS plan_level
            FROM user_subscriptions us
            LEFT JOIN users u ON u.id = us.user_id
            LEFT JOIN subscription_plans sp ON sp.id = us.plan_id
            {$paymentJoin}
            ORDER BY us.created_at DESC
            LIMIT {$limit}
        ");
    }

    public function getPaymentsOverview($limit = 120, array $filters = [])
    {
        if (!$this->tableExists('payment_transactions')) {
            return [];
        }

        $limit = $this->clampLimit($limit, 120, 1000);
        $hasPaymentMethodId = $this->tableHasColumn('payment_transactions', 'payment_method_id');
        $hasPaymentMethodsTable = $this->tableExists('payment_methods');
        $hasPlanId = $this->tableHasColumn('payment_transactions', 'plan_id');
        $paymentMethodJoin = ($hasPaymentMethodId && $hasPaymentMethodsTable)
            ? 'LEFT JOIN payment_methods pm ON pm.id = pt.payment_method_id'
            : '';
        $paymentPlanJoin = $hasPlanId ? 'LEFT JOIN subscription_plans sp ON sp.id = pt.plan_id' : '';
        $paymentTransactionIdSelect = $this->tableHasColumn('payment_transactions', 'transaction_id')
            ? 'pt.transaction_id'
            : "CONCAT('TXN-', pt.id)";
        $paymentPlanIdSelect = $hasPlanId ? 'pt.plan_id' : 'NULL';
        $paymentMethodIdSelect = $hasPaymentMethodId ? 'pt.payment_method_id' : 'NULL';
        $paymentDataSelect = $this->tableHasColumn('payment_transactions', 'payment_data') ? 'pt.payment_data' : "''";
        $paymentProcessedAtSelect = $this->tableHasColumn('payment_transactions', 'processed_at') ? 'pt.processed_at' : 'NULL';
        $paymentMethodNameSelect = ($hasPaymentMethodId && $hasPaymentMethodsTable) ? 'pm.name' : "''";
        $paymentProviderSelect = ($hasPaymentMethodId && $hasPaymentMethodsTable) ? 'pm.provider' : "''";
        $planNameSelect = $hasPlanId ? 'sp.name' : "''";
        $paymentUpdatedSelect = $this->tableHasColumn('payment_transactions', 'updated_at') ? 'pt.updated_at' : 'NULL';

        $whereMeta = $this->buildPaymentFilterWhereClause($filters, $hasPaymentMethodId && $hasPaymentMethodsTable);
        if ($whereMeta['force_empty']) {
            return [];
        }

        $whereClause = $whereMeta['sql'] !== '' ? 'WHERE ' . $whereMeta['sql'] : '';

        return $this->fetchAll("
            SELECT
                pt.id,
                {$paymentTransactionIdSelect} AS transaction_id,
                pt.user_id,
                {$paymentPlanIdSelect} AS plan_id,
                {$paymentMethodIdSelect} AS payment_method_id,
                {$paymentDataSelect} AS payment_data,
                pt.amount,
                pt.currency,
                pt.status,
                pt.created_at,
                {$paymentProcessedAtSelect} AS processed_at,
                {$paymentUpdatedSelect} AS updated_at,
                u.username,
                u.email,
                u.first_name,
                u.last_name,
                {$planNameSelect} AS plan_name,
                {$paymentMethodNameSelect} AS payment_method_name,
                {$paymentProviderSelect} AS payment_provider
            FROM payment_transactions pt
            LEFT JOIN users u ON u.id = pt.user_id
            {$paymentPlanJoin}
            {$paymentMethodJoin}
            {$whereClause}
            ORDER BY pt.created_at DESC
            LIMIT {$limit}
        ", $whereMeta['params']);
    }

    public function getPaymentStats(array $filters = [])
    {
        $base = [
            'total' => 0,
            'pending' => 0,
            'processing' => 0,
            'completed' => 0,
            'failed' => 0,
            'cancelled' => 0,
            'refunded' => 0,
            'rejected' => 0,
            'chargeback' => 0
        ];

        if (!$this->tableExists('payment_transactions')) {
            return $base;
        }

        $hasPaymentMethodId = $this->tableHasColumn('payment_transactions', 'payment_method_id');
        $hasPaymentMethodsTable = $this->tableExists('payment_methods');
        $paymentMethodJoin = ($hasPaymentMethodId && $hasPaymentMethodsTable)
            ? 'LEFT JOIN payment_methods pm ON pm.id = pt.payment_method_id'
            : '';

        $whereMeta = $this->buildPaymentFilterWhereClause($filters, $hasPaymentMethodId && $hasPaymentMethodsTable);
        if ($whereMeta['force_empty']) {
            return $base;
        }

        $whereClause = $whereMeta['sql'] !== '' ? 'WHERE ' . $whereMeta['sql'] : '';
        $row = $this->fetchOne("
            SELECT
                COUNT(*) AS total,
                SUM(CASE WHEN pt.status = 'pending' THEN 1 ELSE 0 END) AS pending,
                SUM(CASE WHEN pt.status = 'processing' THEN 1 ELSE 0 END) AS processing,
                SUM(CASE WHEN pt.status = 'completed' THEN 1 ELSE 0 END) AS completed,
                SUM(CASE WHEN pt.status = 'failed' THEN 1 ELSE 0 END) AS failed,
                SUM(CASE WHEN pt.status = 'cancelled' THEN 1 ELSE 0 END) AS cancelled,
                SUM(CASE WHEN pt.status = 'refunded' THEN 1 ELSE 0 END) AS refunded,
                SUM(CASE WHEN pt.status = 'rejected' THEN 1 ELSE 0 END) AS rejected,
                SUM(CASE WHEN pt.status = 'chargeback' THEN 1 ELSE 0 END) AS chargeback
            FROM payment_transactions pt
            LEFT JOIN users u ON u.id = pt.user_id
            {$paymentMethodJoin}
            {$whereClause}
        ", $whereMeta['params']);

        if (!$row) {
            return $base;
        }

        foreach ($base as $key => $value) {
            $base[$key] = (int) ($row[$key] ?? 0);
        }

        return $base;
    }

    public function getPaymentMethodsFilterOptions($limit = 300)
    {
        if (!$this->tableExists('payment_methods')) {
            return [];
        }

        $limit = $this->clampLimit($limit, 300, 1000);

        return $this->fetchAll("
            SELECT id, name, provider
            FROM payment_methods
            ORDER BY sort_order ASC, name ASC
            LIMIT {$limit}
        ");
    }

    public function getPaymentAuditOverview($limit = 20)
    {
        if (!$this->tableExists('audit_logs')) {
            return [];
        }

        $limit = $this->clampLimit($limit, 20, 200);

        return $this->fetchAll("
            SELECT
                al.id,
                al.user_id,
                al.action,
                al.resource_type,
                al.resource_id,
                al.details,
                al.severity,
                al.created_at,
                u.username,
                u.first_name,
                u.last_name
            FROM audit_logs al
            LEFT JOIN users u ON u.id = al.user_id
            WHERE al.action IN (
                'payment_status_update',
                'payment_status_updated',
                'payment_notice_sent',
                'bank_transfer_not_received_notice'
            )
            ORDER BY al.created_at DESC
            LIMIT {$limit}
        ");
    }

    public function getPaymentExportRows(array $filters = [])
    {
        if (!$this->tableExists('payment_transactions')) {
            return [];
        }

        $hasPaymentMethodId = $this->tableHasColumn('payment_transactions', 'payment_method_id');
        $hasPaymentMethodsTable = $this->tableExists('payment_methods');
        $hasPlanId = $this->tableHasColumn('payment_transactions', 'plan_id');
        $paymentMethodJoin = ($hasPaymentMethodId && $hasPaymentMethodsTable)
            ? 'LEFT JOIN payment_methods pm ON pm.id = pt.payment_method_id'
            : '';
        $planJoin = $hasPlanId ? 'LEFT JOIN subscription_plans sp ON sp.id = pt.plan_id' : '';
        $transactionIdSelect = $this->tableHasColumn('payment_transactions', 'transaction_id')
            ? 'pt.transaction_id'
            : "CONCAT('TXN-', pt.id)";
        $planNameSelect = $hasPlanId ? 'sp.name' : "''";
        $methodNameSelect = ($hasPaymentMethodId && $hasPaymentMethodsTable) ? 'pm.name' : "''";

        $whereMeta = $this->buildPaymentFilterWhereClause($filters, $hasPaymentMethodId && $hasPaymentMethodsTable);
        if ($whereMeta['force_empty']) {
            return [];
        }

        $whereClause = $whereMeta['sql'] !== '' ? 'WHERE ' . $whereMeta['sql'] : '';

        return $this->fetchAll("
            SELECT
                {$transactionIdSelect} AS transaction_id,
                pt.created_at,
                pt.amount,
                pt.currency,
                pt.status,
                u.first_name,
                u.last_name,
                u.email,
                {$planNameSelect} AS plan_name,
                {$methodNameSelect} AS payment_method_name
            FROM payment_transactions pt
            LEFT JOIN users u ON u.id = pt.user_id
            {$planJoin}
            {$paymentMethodJoin}
            {$whereClause}
            ORDER BY pt.created_at DESC
        ", $whereMeta['params']);
    }

    public function getRegistrationsOverview($limit = 120)
    {
        $limit = $this->clampLimit($limit, 120, 1000);
        $result = [
            'pending_registrations' => [],
            'activation_queue' => []
        ];

        if ($this->tableExists('pending_registrations')) {
            $promotionJoin = '';
            $promotionSelect = "'' AS promotion_code";
            if ($this->tableExists('promotion_code_redemptions')) {
                $promotionJoin = "
                    LEFT JOIN (
                        SELECT pending_registration_id, MAX(id) AS latest_redemption_id
                        FROM promotion_code_redemptions
                        WHERE pending_registration_id IS NOT NULL
                        GROUP BY pending_registration_id
                    ) latest_pr ON latest_pr.pending_registration_id = pr.id
                    LEFT JOIN promotion_code_redemptions pcr ON pcr.id = latest_pr.latest_redemption_id
                ";
                $promotionSelect = "COALESCE(NULLIF(pcr.code_snapshot, ''), '') AS promotion_code";
            }

            $result['pending_registrations'] = $this->fetchAll("
                SELECT
                    pr.id,
                    pr.username,
                    pr.email,
                    pr.first_name,
                    pr.last_name,
                    pr.plan_id,
                    pr.verification_expires_at,
                    pr.created_at,
                    sp.name AS plan_name,
                    {$promotionSelect}
                FROM pending_registrations pr
                LEFT JOIN subscription_plans sp ON sp.id = pr.plan_id
                {$promotionJoin}
                ORDER BY pr.created_at DESC
                LIMIT {$limit}
            ");
        }

        if ($this->tableExists('users')) {
            $result['activation_queue'] = $this->fetchAll("
                SELECT
                    u.id,
                    u.username,
                    u.email,
                    u.first_name,
                    u.last_name,
                    u.email_verified,
                    u.admin_approved,
                    u.is_active,
                    u.subscription_status,
                    u.created_at,
                    sp.name AS plan_name
                FROM users u
                LEFT JOIN subscription_plans sp ON sp.id = u.current_plan_id
                WHERE u.role = 'student'
                  AND (u.admin_approved = 0 OR u.subscription_status = 'pending' OR u.is_active = 0)
                ORDER BY u.created_at DESC
                LIMIT {$limit}
            ");
        }

        return $result;
    }

    public function getAuditOverview($limit = 120, array $filters = [], $offset = 0)
    {
        if (!$this->tableExists('audit_logs')) {
            return [];
        }

        $limit = $this->clampLimit($limit, 120, 1000);
        $offset = max(0, (int) $offset);
        $whereMeta = $this->buildAuditFilterWhereClause($filters);
        $whereClause = $whereMeta['sql'] !== '' ? 'WHERE ' . $whereMeta['sql'] : '';

        return $this->fetchAll("
            SELECT
                al.id,
                al.user_id,
                al.action,
                al.resource_type,
                al.resource_id,
                al.details,
                al.severity,
                al.created_at,
                u.username,
                u.first_name,
                u.last_name
            FROM audit_logs al
            LEFT JOIN users u ON u.id = al.user_id
            {$whereClause}
            ORDER BY al.created_at DESC
            LIMIT {$limit} OFFSET {$offset}
        ", $whereMeta['params']);
    }

    public function countAuditOverview(array $filters = [])
    {
        if (!$this->tableExists('audit_logs')) {
            return 0;
        }

        $whereMeta = $this->buildAuditFilterWhereClause($filters);
        $whereClause = $whereMeta['sql'] !== '' ? 'WHERE ' . $whereMeta['sql'] : '';

        return $this->fetchCount("
            SELECT COUNT(*)
            FROM audit_logs al
            LEFT JOIN users u ON u.id = al.user_id
            {$whereClause}
        ", $whereMeta['params']);
    }

    public function getAuditStatisticsOverview($days = 30)
    {
        $days = max(1, min(365, (int) $days));
        if (class_exists('AuditLog') && method_exists('AuditLog', 'getStatistics')) {
            $stats = AuditLog::getStatistics($days);
            if (is_array($stats)) {
                return $stats;
            }
        }

        return [
            'total_logs' => $this->fetchCount("
                SELECT COUNT(*)
                FROM audit_logs
                WHERE created_at >= DATE_SUB(NOW(), INTERVAL {$days} DAY)
            "),
            'error_logs' => $this->fetchCount("
                SELECT COUNT(*)
                FROM audit_logs
                WHERE created_at >= DATE_SUB(NOW(), INTERVAL {$days} DAY)
                  AND (severity = 'error' OR action LIKE '%error%')
            "),
            'warning_logs' => $this->fetchCount("
                SELECT COUNT(*)
                FROM audit_logs
                WHERE created_at >= DATE_SUB(NOW(), INTERVAL {$days} DAY)
                  AND (severity = 'warning' OR action LIKE '%warning%')
            "),
            'active_users' => $this->fetchCount("
                SELECT COUNT(DISTINCT user_id)
                FROM audit_logs
                WHERE created_at >= DATE_SUB(NOW(), INTERVAL {$days} DAY)
                  AND user_id IS NOT NULL
            "),
            'logs_by_action' => [],
            'logs_by_resource' => [],
            'most_active_users' => [],
            'daily_activity' => [],
            'failed_actions' => 0
        ];
    }

    public function getAuditFilterOptions($limitUsers = 200)
    {
        if (!$this->tableExists('audit_logs')) {
            return [
                'actions' => [],
                'resources' => [],
                'users' => []
            ];
        }

        $limitUsers = $this->clampLimit($limitUsers, 200, 1000);

        $actions = $this->fetchAll("
            SELECT DISTINCT action
            FROM audit_logs
            WHERE action IS NOT NULL
              AND action <> ''
            ORDER BY action ASC
            LIMIT 500
        ");
        $resources = $this->fetchAll("
            SELECT DISTINCT resource_type
            FROM audit_logs
            WHERE resource_type IS NOT NULL
              AND resource_type <> ''
            ORDER BY resource_type ASC
            LIMIT 500
        ");
        $users = $this->fetchAll("
            SELECT
                u.id,
                u.username,
                u.first_name,
                u.last_name,
                MAX(al.created_at) AS last_seen
            FROM audit_logs al
            INNER JOIN users u ON u.id = al.user_id
            GROUP BY u.id, u.username, u.first_name, u.last_name
            ORDER BY last_seen DESC
            LIMIT {$limitUsers}
        ");

        return [
            'actions' => array_values(array_filter(array_map(function ($row) {
                return isset($row['action']) ? trim((string) $row['action']) : '';
            }, $actions), 'strlen')),
            'resources' => array_values(array_filter(array_map(function ($row) {
                return isset($row['resource_type']) ? trim((string) $row['resource_type']) : '';
            }, $resources), 'strlen')),
            'users' => $users
        ];
    }

    public function createPlan(array $input, $actorUserId, $idempotencyKey = '')
    {
        return $this->runIdempotentOperation('plan_create', (int) $actorUserId, (string) $idempotencyKey, $input, function () use ($input, $actorUserId) {
            if (!$this->db || !$this->tableExists('subscription_plans')) {
                return ['success' => false, 'error' => 'Subscription plans table is unavailable.'];
            }

            $payload = $this->normalizePlanPayload($input, false);
            if (!$payload['success']) {
                return $payload;
            }

            $data = $payload['data'];

            try {
                $this->db->beginTransaction();
                $stmt = $this->db->prepare("
                    INSERT INTO subscription_plans
                    (name, name_ar, description, description_ar, price, currency, level, duration_days, max_courses, start_date, end_date, is_active, sort_order, created_at, updated_at)
                    VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, NOW(), NOW())
                ");
                $stmt->execute([
                    $data['name'],
                    $data['name_ar'],
                    $data['description'],
                    $data['description_ar'],
                    $data['price'],
                    $data['currency'],
                    $data['level'],
                    $data['duration_days'],
                    $data['max_courses'],
                    $data['start_date'],
                    $data['end_date'],
                    $data['is_active'],
                    $data['sort_order'],
                ]);

                $planId = (int) $this->db->lastInsertId();
                $this->db->commit();

                $this->logAudit('plan_create', (int) $actorUserId, [
                    'plan_id' => $planId,
                    'name' => $data['name'],
                    'level' => $data['level']
                ]);

                return [
                    'success' => true,
                    'message' => 'Plan created successfully.',
                    'plan_id' => $planId
                ];
            } catch (Exception $e) {
                if ($this->db->inTransaction()) {
                    $this->db->rollBack();
                }
                error_log('SubscriptionControlService::createPlan failed: ' . $e->getMessage());
                return ['success' => false, 'error' => 'Failed to create plan.'];
            }
        });
    }

    public function createPromotionCode(array $input, $actorUserId, $idempotencyKey = '')
    {
        return $this->runIdempotentOperation('promotion_code_create', (int) $actorUserId, (string) $idempotencyKey, $input, function () use ($input, $actorUserId) {
            if (!$this->db || !$this->tableExists('promotion_codes')) {
                return ['success' => false, 'error' => 'Promotion code tables are unavailable.'];
            }

            $payload = $this->normalizePromotionCodePayload($input, false);
            if (!($payload['success'] ?? false)) {
                return $payload;
            }

            $data = $payload['data'];

            try {
                $this->db->beginTransaction();
                $stmt = $this->db->prepare("
                    INSERT INTO promotion_codes (
                        code,
                        name,
                        description,
                        plan_id,
                        discount_type,
                        discount_value,
                        max_total_uses,
                        max_uses_per_email,
                        starts_at,
                        ends_at,
                        is_active,
                        created_at,
                        updated_at
                    ) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, NOW(), NOW())
                ");
                $stmt->execute([
                    $data['code'],
                    $data['name'],
                    $data['description'],
                    $data['plan_id'],
                    $data['discount_type'],
                    $data['discount_value'],
                    $data['max_total_uses'],
                    $data['max_uses_per_email'],
                    $data['starts_at'],
                    $data['ends_at'],
                    $data['is_active'],
                ]);
                $promotionCodeId = (int) $this->db->lastInsertId();
                $this->db->commit();

                $this->logAudit('promotion_code_create', (int) $actorUserId, [
                    'promotion_code_id' => $promotionCodeId,
                    'code' => $data['code']
                ]);

                return [
                    'success' => true,
                    'message' => 'Discount code created successfully.',
                    'promotion_code_id' => $promotionCodeId
                ];
            } catch (PDOException $e) {
                if ($this->db->inTransaction()) {
                    $this->db->rollBack();
                }
                if ((string) $e->getCode() === '23000') {
                    return ['success' => false, 'error' => 'This discount code already exists.'];
                }
                error_log('SubscriptionControlService::createPromotionCode failed: ' . $e->getMessage());
                return ['success' => false, 'error' => 'Failed to create discount code.'];
            } catch (Exception $e) {
                if ($this->db->inTransaction()) {
                    $this->db->rollBack();
                }
                error_log('SubscriptionControlService::createPromotionCode failed: ' . $e->getMessage());
                return ['success' => false, 'error' => 'Failed to create discount code.'];
            }
        });
    }

    public function updatePromotionCode($promotionCodeId, array $input, $actorUserId, $idempotencyKey = '')
    {
        $promotionCodeId = (int) $promotionCodeId;
        if ($promotionCodeId <= 0) {
            return ['success' => false, 'error' => 'Invalid discount code ID.'];
        }

        return $this->runIdempotentOperation('promotion_code_update', (int) $actorUserId, (string) $idempotencyKey, [
            'promotion_code_id' => $promotionCodeId,
            'input' => $input
        ], function () use ($promotionCodeId, $input, $actorUserId) {
            if (!$this->db || !$this->tableExists('promotion_codes')) {
                return ['success' => false, 'error' => 'Promotion code tables are unavailable.'];
            }

            $existing = $this->fetchOne("SELECT * FROM promotion_codes WHERE id = ? LIMIT 1", [$promotionCodeId]);
            if (!$existing) {
                return ['success' => false, 'error' => 'Discount code not found.'];
            }

            $lockCheck = $this->assertOptimisticLock(
                'promotion_codes',
                $promotionCodeId,
                (string) ($input['expected_updated_at'] ?? ''),
                'Discount code'
            );
            if (!($lockCheck['success'] ?? false)) {
                return $lockCheck;
            }

            $payload = $this->normalizePromotionCodePayload(array_merge($existing, $input), true);
            if (!($payload['success'] ?? false)) {
                return $payload;
            }

            $data = $payload['data'];

            try {
                $stmt = $this->db->prepare("
                    UPDATE promotion_codes
                    SET
                        code = ?,
                        name = ?,
                        description = ?,
                        plan_id = ?,
                        discount_type = ?,
                        discount_value = ?,
                        max_total_uses = ?,
                        max_uses_per_email = ?,
                        starts_at = ?,
                        ends_at = ?,
                        is_active = ?,
                        updated_at = IF(updated_at >= NOW(), DATE_ADD(updated_at, INTERVAL 1 SECOND), NOW())
                    WHERE id = ?
                ");
                $stmt->execute([
                    $data['code'],
                    $data['name'],
                    $data['description'],
                    $data['plan_id'],
                    $data['discount_type'],
                    $data['discount_value'],
                    $data['max_total_uses'],
                    $data['max_uses_per_email'],
                    $data['starts_at'],
                    $data['ends_at'],
                    $data['is_active'],
                    $promotionCodeId
                ]);

                $this->logAudit('promotion_code_update', (int) $actorUserId, [
                    'promotion_code_id' => $promotionCodeId,
                    'code' => $data['code']
                ]);

                return [
                    'success' => true,
                    'message' => 'Discount code updated successfully.',
                    'promotion_code_id' => $promotionCodeId
                ];
            } catch (PDOException $e) {
                if ((string) $e->getCode() === '23000') {
                    return ['success' => false, 'error' => 'This discount code already exists.'];
                }
                error_log('SubscriptionControlService::updatePromotionCode failed: ' . $e->getMessage());
                return ['success' => false, 'error' => 'Failed to update discount code.'];
            } catch (Exception $e) {
                error_log('SubscriptionControlService::updatePromotionCode failed: ' . $e->getMessage());
                return ['success' => false, 'error' => 'Failed to update discount code.'];
            }
        });
    }

    public function deletePromotionCode($promotionCodeId, $actorUserId, $idempotencyKey = '', $expectedUpdatedAt = '')
    {
        $promotionCodeId = (int) $promotionCodeId;
        if ($promotionCodeId <= 0) {
            return ['success' => false, 'error' => 'Invalid discount code ID.'];
        }

        return $this->runIdempotentOperation('promotion_code_delete', (int) $actorUserId, (string) $idempotencyKey, [
            'promotion_code_id' => $promotionCodeId,
            'expected_updated_at' => $expectedUpdatedAt
        ], function () use ($promotionCodeId, $actorUserId, $expectedUpdatedAt) {
            if (!$this->db || !$this->tableExists('promotion_codes')) {
                return ['success' => false, 'error' => 'Promotion code tables are unavailable.'];
            }

            $existing = $this->fetchOne("SELECT id, code FROM promotion_codes WHERE id = ? LIMIT 1", [$promotionCodeId]);
            if (!$existing) {
                return ['success' => false, 'error' => 'Discount code not found.'];
            }

            $lockCheck = $this->assertOptimisticLock(
                'promotion_codes',
                $promotionCodeId,
                (string) $expectedUpdatedAt,
                'Discount code'
            );
            if (!($lockCheck['success'] ?? false)) {
                return $lockCheck;
            }

            if ($this->tableExists('promotion_code_redemptions')) {
                $usageCount = $this->fetchCount(
                    "SELECT COUNT(*) FROM promotion_code_redemptions WHERE promotion_code_id = ?",
                    [$promotionCodeId]
                );
                if ($usageCount > 0) {
                    return ['success' => false, 'error' => 'This discount code already has usage history. Deactivate it instead of deleting it.'];
                }
            }

            try {
                $stmt = $this->db->prepare("DELETE FROM promotion_codes WHERE id = ?");
                $stmt->execute([$promotionCodeId]);
                if ($stmt->rowCount() <= 0) {
                    return ['success' => false, 'error' => 'Discount code was not deleted.'];
                }

                $this->logAudit('promotion_code_delete', (int) $actorUserId, [
                    'promotion_code_id' => $promotionCodeId,
                    'code' => (string) ($existing['code'] ?? '')
                ]);

                return ['success' => true, 'message' => 'Discount code deleted successfully.'];
            } catch (Exception $e) {
                error_log('SubscriptionControlService::deletePromotionCode failed: ' . $e->getMessage());
                return ['success' => false, 'error' => 'Failed to delete discount code.'];
            }
        });
    }

    public function updatePlan($planId, array $input, $actorUserId, $idempotencyKey = '')
    {
        $planId = (int) $planId;
        if ($planId <= 0) {
            return ['success' => false, 'error' => 'Invalid plan ID.'];
        }

        return $this->runIdempotentOperation('plan_update', (int) $actorUserId, (string) $idempotencyKey, ['plan_id' => $planId, 'input' => $input], function () use ($planId, $input, $actorUserId) {
            if (!$this->db || !$this->tableExists('subscription_plans')) {
                return ['success' => false, 'error' => 'Subscription plans table is unavailable.'];
            }

            $existingPlan = $this->fetchOne("SELECT * FROM subscription_plans WHERE id = ? LIMIT 1", [$planId]);
            if (!$existingPlan) {
                return ['success' => false, 'error' => 'Plan not found.'];
            }

            $lockCheck = $this->assertOptimisticLock(
                'subscription_plans',
                $planId,
                (string) ($input['expected_updated_at'] ?? ''),
                'Plan'
            );
            if (!($lockCheck['success'] ?? false)) {
                return $lockCheck;
            }

            $mergedInput = array_merge($existingPlan, $input);
            $payload = $this->normalizePlanPayload($mergedInput, true);
            if (!$payload['success']) {
                return $payload;
            }

            $data = $payload['data'];

            try {
                $stmt = $this->db->prepare("
                    UPDATE subscription_plans
                    SET
                        name = ?,
                        name_ar = ?,
                        description = ?,
                        description_ar = ?,
                        price = ?,
                        currency = ?,
                        level = ?,
                        duration_days = ?,
                        max_courses = ?,
                        start_date = ?,
                        end_date = ?,
                        is_active = ?,
                        sort_order = ?,
                        updated_at = IF(updated_at >= NOW(), DATE_ADD(updated_at, INTERVAL 1 SECOND), NOW())
                    WHERE id = ?
                ");
                $stmt->execute([
                    $data['name'],
                    $data['name_ar'],
                    $data['description'],
                    $data['description_ar'],
                    $data['price'],
                    $data['currency'],
                    $data['level'],
                    $data['duration_days'],
                    $data['max_courses'],
                    $data['start_date'],
                    $data['end_date'],
                    $data['is_active'],
                    $data['sort_order'],
                    $planId,
                ]);

                $this->logAudit('plan_update', (int) $actorUserId, [
                    'plan_id' => $planId,
                    'name' => $data['name'],
                    'level' => $data['level']
                ]);

                return [
                    'success' => true,
                    'message' => 'Plan updated successfully.',
                    'plan_id' => $planId
                ];
            } catch (Exception $e) {
                error_log('SubscriptionControlService::updatePlan failed: ' . $e->getMessage());
                return ['success' => false, 'error' => 'Failed to update plan.'];
            }
        });
    }

    public function deletePlan($planId, $actorUserId, $idempotencyKey = '', $expectedUpdatedAt = '')
    {
        $planId = (int) $planId;
        if ($planId <= 0) {
            return ['success' => false, 'error' => 'Invalid plan ID.'];
        }

        return $this->runIdempotentOperation('plan_delete', (int) $actorUserId, (string) $idempotencyKey, [
            'plan_id' => $planId,
            'expected_updated_at' => (string) $expectedUpdatedAt
        ], function () use ($planId, $actorUserId, $expectedUpdatedAt) {
            if (!$this->db || !$this->tableExists('subscription_plans')) {
                return ['success' => false, 'error' => 'Subscription plans table is unavailable.'];
            }

            $plan = $this->fetchOne("SELECT id, name FROM subscription_plans WHERE id = ? LIMIT 1", [$planId]);
            if (!$plan) {
                return ['success' => false, 'error' => 'Plan not found.'];
            }

            $lockCheck = $this->assertOptimisticLock(
                'subscription_plans',
                $planId,
                (string) $expectedUpdatedAt,
                'Plan'
            );
            if (!($lockCheck['success'] ?? false)) {
                return $lockCheck;
            }

            if ($this->tableExists('user_subscriptions')) {
                $historyUsage = $this->fetchCount("
                    SELECT COUNT(*)
                    FROM user_subscriptions
                    WHERE plan_id = ?
                ", [$planId]);
                if ($historyUsage > 0) {
                    return ['success' => false, 'error' => 'Plan has subscription history and cannot be deleted.'];
                }
            }

            if ($this->tableExists('payment_transactions')) {
                $paymentUsage = $this->fetchCount("
                    SELECT COUNT(*)
                    FROM payment_transactions
                    WHERE plan_id = ?
                ", [$planId]);
                if ($paymentUsage > 0) {
                    return ['success' => false, 'error' => 'Plan has payment history and cannot be deleted.'];
                }
            }

            if ($this->tableExists('pending_registrations')) {
                $pendingUsage = $this->fetchCount("
                    SELECT COUNT(*)
                    FROM pending_registrations
                    WHERE plan_id = ?
                ", [$planId]);
                if ($pendingUsage > 0) {
                    return ['success' => false, 'error' => 'Plan is still referenced by pending registrations and cannot be deleted.'];
                }
            }

            if ($this->tableExists('users') && $this->tableHasColumn('users', 'current_plan_id')) {
                $userUsage = $this->fetchCount("
                    SELECT COUNT(*)
                    FROM users
                    WHERE current_plan_id = ?
                ", [$planId]);
                if ($userUsage > 0) {
                    return ['success' => false, 'error' => 'Plan is still assigned on user accounts and cannot be deleted.'];
                }
            }

            try {
                $this->db->beginTransaction();

                if ($this->tableExists('course_subscription_permissions')) {
                    $stmt = $this->db->prepare("DELETE FROM course_subscription_permissions WHERE plan_id = ?");
                    $stmt->execute([$planId]);
                }

                if ($this->tableExists('plan_features')) {
                    $stmt = $this->db->prepare("DELETE FROM plan_features WHERE plan_id = ?");
                    $stmt->execute([$planId]);
                }

                $stmt = $this->db->prepare("DELETE FROM subscription_plans WHERE id = ?");
                $stmt->execute([$planId]);

                if ($stmt->rowCount() <= 0) {
                    $this->db->rollBack();
                    return ['success' => false, 'error' => 'Plan was not deleted.'];
                }

                $this->db->commit();

                $this->logAudit('plan_delete', (int) $actorUserId, [
                    'plan_id' => $planId,
                    'name' => $plan['name'] ?? ''
                ]);

                return [
                    'success' => true,
                    'message' => 'Plan deleted successfully.',
                    'plan_id' => $planId
                ];
            } catch (Exception $e) {
                if ($this->db->inTransaction()) {
                    $this->db->rollBack();
                }
                error_log('SubscriptionControlService::deletePlan failed: ' . $e->getMessage());
                return ['success' => false, 'error' => 'Failed to delete plan.'];
            }
        });
    }

    public function createFeature(array $input, $actorUserId, $idempotencyKey = '')
    {
        return $this->runIdempotentOperation('feature_create', (int) $actorUserId, (string) $idempotencyKey, $input, function () use ($input, $actorUserId) {
            if (!$this->db || !$this->tableExists('subscription_features')) {
                return ['success' => false, 'error' => 'Subscription features table is unavailable.'];
            }

            $title = trim((string) ($input['title'] ?? ''));
            if ($title === '') {
                return ['success' => false, 'error' => 'Feature title is required.'];
            }

            $description = trim((string) ($input['description'] ?? ''));
            $titleAr = trim((string) ($input['title_ar'] ?? ''));
            $descriptionAr = trim((string) ($input['description_ar'] ?? ''));
            $icon = trim((string) ($input['icon'] ?? 'fas fa-star'));
            if ($icon === '') {
                $icon = 'fas fa-star';
            }
            $iconColor = trim((string) ($input['icon_color'] ?? 'blue'));
            if ($iconColor === '') {
                $iconColor = 'blue';
            }
            $sortOrder = max(0, (int) ($input['sort_order'] ?? 0));
            $isActive = $this->normalizeBoolSetting($input['is_active'] ?? 1) ? 1 : 0;

            $columns = ['title', 'description', 'icon', 'icon_color', 'sort_order'];
            $values = [$title, $description, $icon, $iconColor, $sortOrder];

            if ($this->tableHasColumn('subscription_features', 'title_ar')) {
                $columns[] = 'title_ar';
                $values[] = $titleAr;
            }
            if ($this->tableHasColumn('subscription_features', 'description_ar')) {
                $columns[] = 'description_ar';
                $values[] = $descriptionAr;
            }
            if ($this->tableHasColumn('subscription_features', 'is_active')) {
                $columns[] = 'is_active';
                $values[] = $isActive;
            }

            $placeholders = implode(',', array_fill(0, count($columns), '?'));
            $sql = "INSERT INTO subscription_features (" . implode(',', $columns) . ") VALUES ({$placeholders})";

            try {
                $stmt = $this->db->prepare($sql);
                $stmt->execute($values);
                $featureId = (int) $this->db->lastInsertId();

                $this->logAudit('feature_create', (int) $actorUserId, [
                    'feature_id' => $featureId,
                    'title' => $title
                ]);

                return [
                    'success' => true,
                    'message' => 'Feature created successfully.',
                    'feature_id' => $featureId
                ];
            } catch (Exception $e) {
                error_log('SubscriptionControlService::createFeature failed: ' . $e->getMessage());
                return ['success' => false, 'error' => 'Failed to create feature.'];
            }
        });
    }

    public function updateFeature($featureId, array $input, $actorUserId, $idempotencyKey = '')
    {
        $featureId = (int) $featureId;
        if ($featureId <= 0) {
            return ['success' => false, 'error' => 'Invalid feature ID.'];
        }

        return $this->runIdempotentOperation('feature_update', (int) $actorUserId, (string) $idempotencyKey, [
            'feature_id' => $featureId,
            'input' => $input
        ], function () use ($featureId, $input, $actorUserId) {
            if (!$this->db || !$this->tableExists('subscription_features')) {
                return ['success' => false, 'error' => 'Subscription features table is unavailable.'];
            }

            $existing = $this->fetchOne("SELECT * FROM subscription_features WHERE id = ? LIMIT 1", [$featureId]);
            if (!$existing) {
                return ['success' => false, 'error' => 'Feature not found.'];
            }

            $lockCheck = $this->assertOptimisticLock(
                'subscription_features',
                $featureId,
                (string) ($input['expected_updated_at'] ?? ''),
                'Feature'
            );
            if (!($lockCheck['success'] ?? false)) {
                return $lockCheck;
            }

            $title = trim((string) ($input['title'] ?? ($existing['title'] ?? '')));
            if ($title === '') {
                return ['success' => false, 'error' => 'Feature title is required.'];
            }

            $description = trim((string) ($input['description'] ?? ($existing['description'] ?? '')));
            $titleAr = trim((string) ($input['title_ar'] ?? ($existing['title_ar'] ?? '')));
            $descriptionAr = trim((string) ($input['description_ar'] ?? ($existing['description_ar'] ?? '')));
            $icon = trim((string) ($input['icon'] ?? ($existing['icon'] ?? 'fas fa-star')));
            if ($icon === '') {
                $icon = 'fas fa-star';
            }
            $iconColor = trim((string) ($input['icon_color'] ?? ($existing['icon_color'] ?? 'blue')));
            if ($iconColor === '') {
                $iconColor = 'blue';
            }
            $sortOrder = max(0, (int) ($input['sort_order'] ?? ($existing['sort_order'] ?? 0)));
            $isActive = array_key_exists('is_active', $input)
                ? ($this->normalizeBoolSetting($input['is_active']) ? 1 : 0)
                : (int) ($existing['is_active'] ?? 1);

            $assignments = ['title = ?', 'description = ?', 'icon = ?', 'icon_color = ?', 'sort_order = ?'];
            $values = [$title, $description, $icon, $iconColor, $sortOrder];

            if ($this->tableHasColumn('subscription_features', 'title_ar')) {
                $assignments[] = 'title_ar = ?';
                $values[] = $titleAr;
            }
            if ($this->tableHasColumn('subscription_features', 'description_ar')) {
                $assignments[] = 'description_ar = ?';
                $values[] = $descriptionAr;
            }
            if ($this->tableHasColumn('subscription_features', 'is_active')) {
                $assignments[] = 'is_active = ?';
                $values[] = $isActive;
            }
            if ($this->tableHasColumn('subscription_features', 'updated_at')) {
                $assignments[] = 'updated_at = IF(updated_at >= NOW(), DATE_ADD(updated_at, INTERVAL 1 SECOND), NOW())';
            }

            $values[] = $featureId;
            $sql = "UPDATE subscription_features SET " . implode(', ', $assignments) . " WHERE id = ?";

            try {
                $stmt = $this->db->prepare($sql);
                $stmt->execute($values);

                $this->logAudit('feature_update', (int) $actorUserId, [
                    'feature_id' => $featureId,
                    'title' => $title
                ]);

                return [
                    'success' => true,
                    'message' => 'Feature updated successfully.',
                    'feature_id' => $featureId
                ];
            } catch (Exception $e) {
                error_log('SubscriptionControlService::updateFeature failed: ' . $e->getMessage());
                return ['success' => false, 'error' => 'Failed to update feature.'];
            }
        });
    }

    public function deleteFeature($featureId, $actorUserId, $idempotencyKey = '', $expectedUpdatedAt = '')
    {
        $featureId = (int) $featureId;
        if ($featureId <= 0) {
            return ['success' => false, 'error' => 'Invalid feature ID.'];
        }

        return $this->runIdempotentOperation('feature_delete', (int) $actorUserId, (string) $idempotencyKey, [
            'feature_id' => $featureId,
            'expected_updated_at' => (string) $expectedUpdatedAt
        ], function () use ($featureId, $actorUserId, $expectedUpdatedAt) {
            if (!$this->db || !$this->tableExists('subscription_features')) {
                return ['success' => false, 'error' => 'Subscription features table is unavailable.'];
            }

            $feature = $this->fetchOne("SELECT id, title FROM subscription_features WHERE id = ? LIMIT 1", [$featureId]);
            if (!$feature) {
                return ['success' => false, 'error' => 'Feature not found.'];
            }

            $lockCheck = $this->assertOptimisticLock(
                'subscription_features',
                $featureId,
                (string) $expectedUpdatedAt,
                'Feature'
            );
            if (!($lockCheck['success'] ?? false)) {
                return $lockCheck;
            }

            try {
                $this->db->beginTransaction();

                if ($this->tableExists('plan_features') && $this->tableHasColumn('plan_features', 'feature_id')) {
                    $stmt = $this->db->prepare("DELETE FROM plan_features WHERE feature_id = ?");
                    $stmt->execute([$featureId]);
                }

                $stmt = $this->db->prepare("DELETE FROM subscription_features WHERE id = ?");
                $stmt->execute([$featureId]);
                if ($stmt->rowCount() <= 0) {
                    $this->db->rollBack();
                    return ['success' => false, 'error' => 'Feature was not deleted.'];
                }

                $this->db->commit();

                $this->logAudit('feature_delete', (int) $actorUserId, [
                    'feature_id' => $featureId,
                    'title' => (string) ($feature['title'] ?? '')
                ]);

                return ['success' => true, 'message' => 'Feature deleted successfully.', 'feature_id' => $featureId];
            } catch (Exception $e) {
                if ($this->db->inTransaction()) {
                    $this->db->rollBack();
                }
                error_log('SubscriptionControlService::deleteFeature failed: ' . $e->getMessage());
                return ['success' => false, 'error' => 'Failed to delete feature.'];
            }
        });
    }

    public function createFaq(array $input, $actorUserId, $idempotencyKey = '')
    {
        return $this->runIdempotentOperation('faq_create', (int) $actorUserId, (string) $idempotencyKey, $input, function () use ($input, $actorUserId) {
            if (!$this->db || !$this->tableExists('subscription_faqs')) {
                return ['success' => false, 'error' => 'Subscription FAQs table is unavailable.'];
            }

            $question = trim((string) ($input['question'] ?? ''));
            $answer = trim((string) ($input['answer'] ?? ''));
            if ($question === '' || $answer === '') {
                return ['success' => false, 'error' => 'Question and answer are required.'];
            }

            $questionAr = trim((string) ($input['question_ar'] ?? ''));
            $answerAr = trim((string) ($input['answer_ar'] ?? ''));
            $sortOrder = max(0, (int) ($input['sort_order'] ?? 0));
            $isActive = $this->normalizeBoolSetting($input['is_active'] ?? 1) ? 1 : 0;

            $columns = ['question', 'answer', 'sort_order'];
            $values = [$question, $answer, $sortOrder];

            if ($this->tableHasColumn('subscription_faqs', 'question_ar')) {
                $columns[] = 'question_ar';
                $values[] = $questionAr;
            }
            if ($this->tableHasColumn('subscription_faqs', 'answer_ar')) {
                $columns[] = 'answer_ar';
                $values[] = $answerAr;
            }
            if ($this->tableHasColumn('subscription_faqs', 'is_active')) {
                $columns[] = 'is_active';
                $values[] = $isActive;
            }

            $placeholders = implode(',', array_fill(0, count($columns), '?'));
            $sql = "INSERT INTO subscription_faqs (" . implode(',', $columns) . ") VALUES ({$placeholders})";

            try {
                $stmt = $this->db->prepare($sql);
                $stmt->execute($values);
                $faqId = (int) $this->db->lastInsertId();

                $this->logAudit('faq_create', (int) $actorUserId, [
                    'faq_id' => $faqId,
                    'question' => $question
                ]);

                return [
                    'success' => true,
                    'message' => 'FAQ created successfully.',
                    'faq_id' => $faqId
                ];
            } catch (Exception $e) {
                error_log('SubscriptionControlService::createFaq failed: ' . $e->getMessage());
                return ['success' => false, 'error' => 'Failed to create FAQ.'];
            }
        });
    }

    public function updateFaq($faqId, array $input, $actorUserId, $idempotencyKey = '')
    {
        $faqId = (int) $faqId;
        if ($faqId <= 0) {
            return ['success' => false, 'error' => 'Invalid FAQ ID.'];
        }

        return $this->runIdempotentOperation('faq_update', (int) $actorUserId, (string) $idempotencyKey, [
            'faq_id' => $faqId,
            'input' => $input
        ], function () use ($faqId, $input, $actorUserId) {
            if (!$this->db || !$this->tableExists('subscription_faqs')) {
                return ['success' => false, 'error' => 'Subscription FAQs table is unavailable.'];
            }

            $existing = $this->fetchOne("SELECT * FROM subscription_faqs WHERE id = ? LIMIT 1", [$faqId]);
            if (!$existing) {
                return ['success' => false, 'error' => 'FAQ not found.'];
            }

            $lockCheck = $this->assertOptimisticLock(
                'subscription_faqs',
                $faqId,
                (string) ($input['expected_updated_at'] ?? ''),
                'FAQ'
            );
            if (!($lockCheck['success'] ?? false)) {
                return $lockCheck;
            }

            $question = trim((string) ($input['question'] ?? ($existing['question'] ?? '')));
            $answer = trim((string) ($input['answer'] ?? ($existing['answer'] ?? '')));
            if ($question === '' || $answer === '') {
                return ['success' => false, 'error' => 'Question and answer are required.'];
            }

            $questionAr = trim((string) ($input['question_ar'] ?? ($existing['question_ar'] ?? '')));
            $answerAr = trim((string) ($input['answer_ar'] ?? ($existing['answer_ar'] ?? '')));
            $sortOrder = max(0, (int) ($input['sort_order'] ?? ($existing['sort_order'] ?? 0)));
            $isActive = array_key_exists('is_active', $input)
                ? ($this->normalizeBoolSetting($input['is_active']) ? 1 : 0)
                : (int) ($existing['is_active'] ?? 1);

            $assignments = ['question = ?', 'answer = ?', 'sort_order = ?'];
            $values = [$question, $answer, $sortOrder];

            if ($this->tableHasColumn('subscription_faqs', 'question_ar')) {
                $assignments[] = 'question_ar = ?';
                $values[] = $questionAr;
            }
            if ($this->tableHasColumn('subscription_faqs', 'answer_ar')) {
                $assignments[] = 'answer_ar = ?';
                $values[] = $answerAr;
            }
            if ($this->tableHasColumn('subscription_faqs', 'is_active')) {
                $assignments[] = 'is_active = ?';
                $values[] = $isActive;
            }
            if ($this->tableHasColumn('subscription_faqs', 'updated_at')) {
                $assignments[] = 'updated_at = IF(updated_at >= NOW(), DATE_ADD(updated_at, INTERVAL 1 SECOND), NOW())';
            }

            $values[] = $faqId;
            $sql = "UPDATE subscription_faqs SET " . implode(', ', $assignments) . " WHERE id = ?";

            try {
                $stmt = $this->db->prepare($sql);
                $stmt->execute($values);

                $this->logAudit('faq_update', (int) $actorUserId, [
                    'faq_id' => $faqId,
                    'question' => $question
                ]);

                return [
                    'success' => true,
                    'message' => 'FAQ updated successfully.',
                    'faq_id' => $faqId
                ];
            } catch (Exception $e) {
                error_log('SubscriptionControlService::updateFaq failed: ' . $e->getMessage());
                return ['success' => false, 'error' => 'Failed to update FAQ.'];
            }
        });
    }

    public function deleteFaq($faqId, $actorUserId, $idempotencyKey = '', $expectedUpdatedAt = '')
    {
        $faqId = (int) $faqId;
        if ($faqId <= 0) {
            return ['success' => false, 'error' => 'Invalid FAQ ID.'];
        }

        return $this->runIdempotentOperation('faq_delete', (int) $actorUserId, (string) $idempotencyKey, [
            'faq_id' => $faqId,
            'expected_updated_at' => (string) $expectedUpdatedAt
        ], function () use ($faqId, $actorUserId, $expectedUpdatedAt) {
            if (!$this->db || !$this->tableExists('subscription_faqs')) {
                return ['success' => false, 'error' => 'Subscription FAQs table is unavailable.'];
            }

            $faq = $this->fetchOne("SELECT id, question FROM subscription_faqs WHERE id = ? LIMIT 1", [$faqId]);
            if (!$faq) {
                return ['success' => false, 'error' => 'FAQ not found.'];
            }

            $lockCheck = $this->assertOptimisticLock(
                'subscription_faqs',
                $faqId,
                (string) $expectedUpdatedAt,
                'FAQ'
            );
            if (!($lockCheck['success'] ?? false)) {
                return $lockCheck;
            }

            try {
                $stmt = $this->db->prepare("DELETE FROM subscription_faqs WHERE id = ?");
                $stmt->execute([$faqId]);
                if ($stmt->rowCount() <= 0) {
                    return ['success' => false, 'error' => 'FAQ was not deleted.'];
                }

                $this->logAudit('faq_delete', (int) $actorUserId, [
                    'faq_id' => $faqId,
                    'question' => (string) ($faq['question'] ?? '')
                ]);

                return ['success' => true, 'message' => 'FAQ deleted successfully.', 'faq_id' => $faqId];
            } catch (Exception $e) {
                error_log('SubscriptionControlService::deleteFaq failed: ' . $e->getMessage());
                return ['success' => false, 'error' => 'Failed to delete FAQ.'];
            }
        });
    }

    public function createPaymentMethod(array $input, $actorUserId, $idempotencyKey = '')
    {
        return $this->runIdempotentOperation('payment_method_create', (int) $actorUserId, (string) $idempotencyKey, $input, function () use ($input, $actorUserId) {
            if (!$this->db || !$this->tableExists('payment_methods')) {
                return ['success' => false, 'error' => 'Payment methods table is unavailable.'];
            }

            $name = trim((string) ($input['name'] ?? ''));
            if ($name === '') {
                return ['success' => false, 'error' => 'Payment method name is required.'];
            }

            $allowedProviders = ['stripe', 'paypal', 'bank_transfer', 'cash', 'other'];
            $provider = strtolower(trim((string) ($input['provider'] ?? 'other')));
            if (!in_array($provider, $allowedProviders, true)) {
                $provider = 'other';
            }

            $currency = strtoupper(trim((string) ($input['currency'] ?? 'SAR')));
            if ($currency === '') {
                $currency = 'SAR';
            }

            $processingFee = max(0.0, (float) ($input['processing_fee'] ?? 0));
            $minAmount = max(0.0, (float) ($input['min_amount'] ?? 0));
            $maxAmountRaw = trim((string) ($input['max_amount'] ?? ''));
            $maxAmount = ($maxAmountRaw === '') ? 999999.99 : max(0.0, (float) $maxAmountRaw);
            if ($maxAmount !== null && $maxAmount < $minAmount) {
                return ['success' => false, 'error' => 'Max amount must be greater than or equal to min amount.'];
            }

            $description = trim((string) ($input['description'] ?? ''));
            $providerConfig = trim((string) ($input['provider_config'] ?? ''));
            $isActive = $this->normalizeBoolSetting($input['is_active'] ?? 1) ? 1 : 0;
            $sortOrder = max(0, (int) ($input['sort_order'] ?? 0));
            $testMode = $this->normalizeBoolSetting($input['test_mode'] ?? 0) ? 1 : 0;

            $columns = ['name'];
            $values = [$name];

            if ($this->tableHasColumn('payment_methods', 'description')) {
                $columns[] = 'description';
                $values[] = $description;
            }
            if ($this->tableHasColumn('payment_methods', 'provider')) {
                $columns[] = 'provider';
                $values[] = $provider;
            }
            if ($this->tableHasColumn('payment_methods', 'provider_config')) {
                $columns[] = 'provider_config';
                $values[] = $providerConfig;
            }
            if ($this->tableHasColumn('payment_methods', 'currency')) {
                $columns[] = 'currency';
                $values[] = $currency;
            }
            if ($this->tableHasColumn('payment_methods', 'processing_fee')) {
                $columns[] = 'processing_fee';
                $values[] = $processingFee;
            }
            if ($this->tableHasColumn('payment_methods', 'min_amount')) {
                $columns[] = 'min_amount';
                $values[] = $minAmount;
            }
            if ($this->tableHasColumn('payment_methods', 'max_amount')) {
                $columns[] = 'max_amount';
                $values[] = $maxAmount;
            }
            if ($this->tableHasColumn('payment_methods', 'is_active')) {
                $columns[] = 'is_active';
                $values[] = $isActive;
            }
            if ($this->tableHasColumn('payment_methods', 'sort_order')) {
                $columns[] = 'sort_order';
                $values[] = $sortOrder;
            }
            if ($this->tableHasColumn('payment_methods', 'test_mode')) {
                $columns[] = 'test_mode';
                $values[] = $testMode;
            }

            $placeholders = implode(',', array_fill(0, count($columns), '?'));
            $sql = "INSERT INTO payment_methods (" . implode(',', $columns) . ") VALUES ({$placeholders})";

            try {
                $stmt = $this->db->prepare($sql);
                $stmt->execute($values);
                $methodId = (int) $this->db->lastInsertId();

                $this->logAudit('payment_method_create', (int) $actorUserId, [
                    'method_id' => $methodId,
                    'name' => $name,
                    'provider' => $provider
                ]);

                return [
                    'success' => true,
                    'message' => 'Payment method created successfully.',
                    'method_id' => $methodId
                ];
            } catch (Exception $e) {
                error_log('SubscriptionControlService::createPaymentMethod failed: ' . $e->getMessage());
                return ['success' => false, 'error' => 'Failed to create payment method.'];
            }
        });
    }

    public function updatePaymentMethod($methodId, array $input, $actorUserId, $idempotencyKey = '')
    {
        $methodId = (int) $methodId;
        if ($methodId <= 0) {
            return ['success' => false, 'error' => 'Invalid payment method ID.'];
        }

        return $this->runIdempotentOperation('payment_method_update', (int) $actorUserId, (string) $idempotencyKey, [
            'method_id' => $methodId,
            'input' => $input
        ], function () use ($methodId, $input, $actorUserId) {
            if (!$this->db || !$this->tableExists('payment_methods')) {
                return ['success' => false, 'error' => 'Payment methods table is unavailable.'];
            }

            $existing = $this->fetchOne("SELECT * FROM payment_methods WHERE id = ? LIMIT 1", [$methodId]);
            if (!$existing) {
                return ['success' => false, 'error' => 'Payment method not found.'];
            }

            $lockCheck = $this->assertOptimisticLock(
                'payment_methods',
                $methodId,
                (string) ($input['expected_updated_at'] ?? ''),
                'Payment method'
            );
            if (!($lockCheck['success'] ?? false)) {
                return $lockCheck;
            }

            $name = trim((string) ($input['name'] ?? ($existing['name'] ?? '')));
            if ($name === '') {
                return ['success' => false, 'error' => 'Payment method name is required.'];
            }

            $allowedProviders = ['stripe', 'paypal', 'bank_transfer', 'cash', 'other'];
            $provider = strtolower(trim((string) ($input['provider'] ?? ($existing['provider'] ?? 'other'))));
            if (!in_array($provider, $allowedProviders, true)) {
                $provider = 'other';
            }

            $currency = strtoupper(trim((string) ($input['currency'] ?? ($existing['currency'] ?? 'SAR'))));
            if ($currency === '') {
                $currency = 'SAR';
            }

            $processingFee = array_key_exists('processing_fee', $input)
                ? max(0.0, (float) $input['processing_fee'])
                : (float) ($existing['processing_fee'] ?? 0);
            $minAmount = array_key_exists('min_amount', $input)
                ? max(0.0, (float) $input['min_amount'])
                : (float) ($existing['min_amount'] ?? 0);
            $maxAmountRaw = array_key_exists('max_amount', $input)
                ? trim((string) $input['max_amount'])
                : trim((string) ($existing['max_amount'] ?? ''));
            $maxAmount = ($maxAmountRaw === '')
                ? (isset($existing['max_amount']) && $existing['max_amount'] !== '' ? (float) $existing['max_amount'] : 999999.99)
                : max(0.0, (float) $maxAmountRaw);
            if ($maxAmount !== null && $maxAmount < $minAmount) {
                return ['success' => false, 'error' => 'Max amount must be greater than or equal to min amount.'];
            }

            $description = trim((string) ($input['description'] ?? ($existing['description'] ?? '')));
            $providerConfig = trim((string) ($input['provider_config'] ?? ($existing['provider_config'] ?? '')));
            $isActive = array_key_exists('is_active', $input)
                ? ($this->normalizeBoolSetting($input['is_active']) ? 1 : 0)
                : (int) ($existing['is_active'] ?? 1);
            $sortOrder = array_key_exists('sort_order', $input)
                ? max(0, (int) $input['sort_order'])
                : max(0, (int) ($existing['sort_order'] ?? 0));
            $testMode = array_key_exists('test_mode', $input)
                ? ($this->normalizeBoolSetting($input['test_mode']) ? 1 : 0)
                : (int) ($existing['test_mode'] ?? 0);

            $assignments = ['name = ?'];
            $values = [$name];

            if ($this->tableHasColumn('payment_methods', 'description')) {
                $assignments[] = 'description = ?';
                $values[] = $description;
            }
            if ($this->tableHasColumn('payment_methods', 'provider')) {
                $assignments[] = 'provider = ?';
                $values[] = $provider;
            }
            if ($this->tableHasColumn('payment_methods', 'provider_config')) {
                $assignments[] = 'provider_config = ?';
                $values[] = $providerConfig;
            }
            if ($this->tableHasColumn('payment_methods', 'currency')) {
                $assignments[] = 'currency = ?';
                $values[] = $currency;
            }
            if ($this->tableHasColumn('payment_methods', 'processing_fee')) {
                $assignments[] = 'processing_fee = ?';
                $values[] = $processingFee;
            }
            if ($this->tableHasColumn('payment_methods', 'min_amount')) {
                $assignments[] = 'min_amount = ?';
                $values[] = $minAmount;
            }
            if ($this->tableHasColumn('payment_methods', 'max_amount')) {
                $assignments[] = 'max_amount = ?';
                $values[] = $maxAmount;
            }
            if ($this->tableHasColumn('payment_methods', 'is_active')) {
                $assignments[] = 'is_active = ?';
                $values[] = $isActive;
            }
            if ($this->tableHasColumn('payment_methods', 'sort_order')) {
                $assignments[] = 'sort_order = ?';
                $values[] = $sortOrder;
            }
            if ($this->tableHasColumn('payment_methods', 'test_mode')) {
                $assignments[] = 'test_mode = ?';
                $values[] = $testMode;
            }
            if ($this->tableHasColumn('payment_methods', 'updated_at')) {
                $assignments[] = 'updated_at = IF(updated_at >= NOW(), DATE_ADD(updated_at, INTERVAL 1 SECOND), NOW())';
            }

            $values[] = $methodId;
            $sql = "UPDATE payment_methods SET " . implode(', ', $assignments) . " WHERE id = ?";

            try {
                $stmt = $this->db->prepare($sql);
                $stmt->execute($values);

                $this->logAudit('payment_method_update', (int) $actorUserId, [
                    'method_id' => $methodId,
                    'name' => $name,
                    'provider' => $provider
                ]);

                return [
                    'success' => true,
                    'message' => 'Payment method updated successfully.',
                    'method_id' => $methodId
                ];
            } catch (Exception $e) {
                error_log('SubscriptionControlService::updatePaymentMethod failed: ' . $e->getMessage());
                return ['success' => false, 'error' => 'Failed to update payment method.'];
            }
        });
    }

    public function deletePaymentMethod($methodId, $actorUserId, $idempotencyKey = '', $expectedUpdatedAt = '')
    {
        $methodId = (int) $methodId;
        if ($methodId <= 0) {
            return ['success' => false, 'error' => 'Invalid payment method ID.'];
        }

        return $this->runIdempotentOperation('payment_method_delete', (int) $actorUserId, (string) $idempotencyKey, [
            'method_id' => $methodId,
            'expected_updated_at' => (string) $expectedUpdatedAt
        ], function () use ($methodId, $actorUserId, $expectedUpdatedAt) {
            if (!$this->db || !$this->tableExists('payment_methods')) {
                return ['success' => false, 'error' => 'Payment methods table is unavailable.'];
            }

            $method = $this->fetchOne("SELECT id, name FROM payment_methods WHERE id = ? LIMIT 1", [$methodId]);
            if (!$method) {
                return ['success' => false, 'error' => 'Payment method not found.'];
            }

            $lockCheck = $this->assertOptimisticLock(
                'payment_methods',
                $methodId,
                (string) $expectedUpdatedAt,
                'Payment method'
            );
            if (!($lockCheck['success'] ?? false)) {
                return $lockCheck;
            }

            if ($this->tableExists('payment_transactions') && $this->tableHasColumn('payment_transactions', 'payment_method_id')) {
                $usageCount = $this->fetchCount("
                    SELECT COUNT(*)
                    FROM payment_transactions
                    WHERE payment_method_id = ?
                ", [$methodId]);
                if ($usageCount > 0) {
                    return [
                        'success' => false,
                        'error' => 'Cannot delete this payment method because it has ' . $usageCount . ' transaction(s). Disable it instead.'
                    ];
                }
            }

            try {
                $stmt = $this->db->prepare("DELETE FROM payment_methods WHERE id = ?");
                $stmt->execute([$methodId]);
                if ($stmt->rowCount() <= 0) {
                    return ['success' => false, 'error' => 'Payment method was not deleted.'];
                }

                $this->logAudit('payment_method_delete', (int) $actorUserId, [
                    'method_id' => $methodId,
                    'name' => (string) ($method['name'] ?? '')
                ]);

                return ['success' => true, 'message' => 'Payment method deleted successfully.', 'method_id' => $methodId];
            } catch (Exception $e) {
                error_log('SubscriptionControlService::deletePaymentMethod failed: ' . $e->getMessage());
                return ['success' => false, 'error' => 'Failed to delete payment method.'];
            }
        });
    }

    public function deleteSubscription($subscriptionId, $actorUserId, $idempotencyKey = '', $expectedUpdatedAt = '')
    {
        $subscriptionId = (int) $subscriptionId;
        if ($subscriptionId <= 0) {
            return ['success' => false, 'error' => 'Invalid subscription ID.'];
        }

        return $this->runIdempotentOperation('subscription_delete', (int) $actorUserId, (string) $idempotencyKey, [
            'subscription_id' => $subscriptionId,
            'expected_updated_at' => (string) $expectedUpdatedAt
        ], function () use ($subscriptionId, $actorUserId, $expectedUpdatedAt) {
            if (!$this->db || !$this->tableExists('user_subscriptions')) {
                return ['success' => false, 'error' => 'Subscriptions table is unavailable.'];
            }

            $subscription = $this->fetchOne("
                SELECT id, user_id, plan_id, status, payment_status
                FROM user_subscriptions
                WHERE id = ?
                LIMIT 1
            ", [$subscriptionId]);
            if (!$subscription) {
                return ['success' => false, 'error' => 'Subscription not found.'];
            }

            $lockCheck = $this->assertOptimisticLock(
                'user_subscriptions',
                $subscriptionId,
                (string) $expectedUpdatedAt,
                'Subscription'
            );
            if (!($lockCheck['success'] ?? false)) {
                return $lockCheck;
            }

            $status = strtolower((string) ($subscription['status'] ?? ''));
            $paymentStatus = strtolower((string) ($subscription['payment_status'] ?? 'pending'));
            if (!in_array($status, ['pending', 'cancelled'], true) || $paymentStatus !== 'pending') {
                return ['success' => false, 'error' => 'Permanent deletion is only allowed for unpaid pending or cancelled subscriptions.'];
            }

            if ($this->tableExists('payment_transactions')) {
                $linkedPayments = $this->fetchCount("
                    SELECT COUNT(*)
                    FROM payment_transactions
                    WHERE subscription_id = ?
                ", [$subscriptionId]);
                if ($linkedPayments > 0) {
                    return ['success' => false, 'error' => 'Subscription has payment history and cannot be deleted permanently. Cancel it instead.'];
                }
            }

            try {
                $this->db->beginTransaction();

                $stmt = $this->db->prepare("DELETE FROM user_subscriptions WHERE id = ?");
                $stmt->execute([$subscriptionId]);
                if ($stmt->rowCount() <= 0) {
                    $this->db->rollBack();
                    return ['success' => false, 'error' => 'Subscription was not deleted.'];
                }

                $userId = (int) ($subscription['user_id'] ?? 0);
                if ($userId > 0 && $this->tableExists('users')) {
                    $activeCount = $this->fetchCount("
                        SELECT COUNT(*)
                        FROM user_subscriptions
                        WHERE user_id = ?
                          AND status = 'active'
                          AND end_date >= CURDATE()
                    ", [$userId]);

                    if ($activeCount === 0) {
                        $fields = [];
                        $values = [];
                        if ($this->tableHasColumn('users', 'subscription_status')) {
                            $fields[] = "subscription_status = 'none'";
                        }
                        if ($this->tableHasColumn('users', 'current_plan_id')) {
                            $fields[] = 'current_plan_id = NULL';
                        }
                        if ($this->tableHasColumn('users', 'subscription_end_date')) {
                            $fields[] = 'subscription_end_date = NULL';
                        }
                        if (!empty($fields)) {
                            $values[] = $userId;
                            $sql = "UPDATE users SET " . implode(', ', $fields) . " WHERE id = ?";
                            $stmt = $this->db->prepare($sql);
                            $stmt->execute($values);
                        }
                    }
                }

                $this->db->commit();

                $this->logAudit('subscription_delete', (int) $actorUserId, [
                    'subscription_id' => $subscriptionId,
                    'user_id' => (int) ($subscription['user_id'] ?? 0),
                    'plan_id' => (int) ($subscription['plan_id'] ?? 0),
                    'status' => (string) ($subscription['status'] ?? '')
                ]);

                return ['success' => true, 'message' => 'Subscription deleted successfully.', 'subscription_id' => $subscriptionId];
            } catch (Exception $e) {
                if ($this->db->inTransaction()) {
                    $this->db->rollBack();
                }
                error_log('SubscriptionControlService::deleteSubscription failed: ' . $e->getMessage());
                return ['success' => false, 'error' => 'Failed to delete subscription.'];
            }
        });
    }

    public function setCoursePermission($planId, $courseId, $accessType, $actorUserId, $idempotencyKey = '')
    {
        $planId = (int) $planId;
        $courseId = (int) $courseId;
        $accessType = strtolower(trim((string) $accessType));

        if ($planId <= 0 || $courseId <= 0) {
            return ['success' => false, 'error' => 'Invalid plan or course ID.'];
        }

        if (!in_array($accessType, ['inherit', 'allow', 'deny'], true)) {
            return ['success' => false, 'error' => 'Invalid access type.'];
        }

        return $this->runIdempotentOperation('course_permission_set', (int) $actorUserId, (string) $idempotencyKey, [
            'plan_id' => $planId,
            'course_id' => $courseId,
            'access_type' => $accessType
        ], function () use ($planId, $courseId, $accessType, $actorUserId) {
            if (!function_exists('setCoursePlanPermission')) {
                return ['success' => false, 'error' => 'Permission service is unavailable.'];
            }

            $ok = setCoursePlanPermission($courseId, $planId, $accessType);
            if (!$ok) {
                return ['success' => false, 'error' => 'Failed to update course permission.'];
            }

            $this->logAudit('course_permission_set', (int) $actorUserId, [
                'plan_id' => $planId,
                'course_id' => $courseId,
                'access_type' => $accessType
            ]);

            return ['success' => true, 'message' => 'Course permission updated successfully.'];
        });
    }

    public function bulkSetCoursePermissionAll($planId, $accessType, $actorUserId, $idempotencyKey = '')
    {
        $planId = (int) $planId;
        $accessType = strtolower(trim((string) $accessType));
        if ($planId <= 0) {
            return ['success' => false, 'error' => 'Invalid plan ID.'];
        }
        if (!in_array($accessType, ['inherit', 'allow', 'deny'], true)) {
            return ['success' => false, 'error' => 'Invalid access type.'];
        }

        return $this->runIdempotentOperation('course_permission_bulk_all', (int) $actorUserId, (string) $idempotencyKey, [
            'plan_id' => $planId,
            'access_type' => $accessType
        ], function () use ($planId, $accessType, $actorUserId) {
            if (!function_exists('bulkSetCoursePermissions')) {
                return ['success' => false, 'error' => 'Bulk permission service is unavailable.'];
            }

            $ok = bulkSetCoursePermissions($planId, ['all' => $accessType]);
            if (!$ok) {
                return ['success' => false, 'error' => 'Failed to apply bulk permissions.'];
            }

            $this->logAudit('course_permission_bulk_all', (int) $actorUserId, [
                'plan_id' => $planId,
                'access_type' => $accessType
            ]);

            return ['success' => true, 'message' => 'Bulk permissions applied successfully.'];
        });
    }

    public function copyCoursePermissionsBetweenPlans($fromPlanId, $toPlanId, $actorUserId, $idempotencyKey = '')
    {
        $fromPlanId = (int) $fromPlanId;
        $toPlanId = (int) $toPlanId;

        if ($fromPlanId <= 0 || $toPlanId <= 0 || $fromPlanId === $toPlanId) {
            return ['success' => false, 'error' => 'Invalid source/target plan.'];
        }

        return $this->runIdempotentOperation('course_permissions_copy', (int) $actorUserId, (string) $idempotencyKey, [
            'from_plan_id' => $fromPlanId,
            'to_plan_id' => $toPlanId
        ], function () use ($fromPlanId, $toPlanId, $actorUserId) {
            if (!function_exists('copyCoursePermissions')) {
                return ['success' => false, 'error' => 'Copy permission service is unavailable.'];
            }

            $ok = copyCoursePermissions($fromPlanId, $toPlanId);
            if (!$ok) {
                return ['success' => false, 'error' => 'Failed to copy permissions.'];
            }

            $this->logAudit('course_permissions_copy', (int) $actorUserId, [
                'from_plan_id' => $fromPlanId,
                'to_plan_id' => $toPlanId
            ]);

            return ['success' => true, 'message' => 'Permissions copied successfully.'];
        });
    }

    public function assignSubscription($userId, $planId, $actorUserId, $idempotencyKey = '')
    {
        $userId = (int) $userId;
        $planId = (int) $planId;

        if ($userId <= 0 || $planId <= 0) {
            return ['success' => false, 'error' => 'Invalid user or plan ID.'];
        }

        return $this->runIdempotentOperation('subscription_assign', (int) $actorUserId, (string) $idempotencyKey, [
            'user_id' => $userId,
            'plan_id' => $planId
        ], function () use ($userId, $planId, $actorUserId) {
            if (!function_exists('assignUserSubscription')) {
                return ['success' => false, 'error' => 'Subscription assignment service is unavailable.'];
            }

            $student = $this->fetchOne("
                SELECT id, role
                FROM users
                WHERE id = ?
                LIMIT 1
            ", [$userId]);
            if (!$student || strtolower((string) ($student['role'] ?? '')) !== 'student') {
                return ['success' => false, 'error' => 'Subscriptions can only be assigned to student accounts.'];
            }

            $plan = $this->fetchOne("
                SELECT id, name, price
                FROM subscription_plans
                WHERE id = ?
                  AND is_active = 1
                  AND (start_date IS NULL OR start_date <= CURDATE())
                  AND (end_date IS NULL OR end_date >= CURDATE())
                LIMIT 1
            ", [$planId]);
            if (!$plan) {
                return ['success' => false, 'error' => 'Plan is not active or is no longer available.'];
            }

            if ((float) ($plan['price'] ?? 0) > 0) {
                return ['success' => false, 'error' => 'Paid plans must be activated from the Payments tab after payment confirmation.'];
            }

            if (function_exists('getUserSubscription')) {
                $currentSubscription = getUserSubscription($userId);
                if ($currentSubscription) {
                    $currentPlanId = (int) ($currentSubscription['plan_id'] ?? 0);
                    if ($currentPlanId === $planId) {
                        return ['success' => true, 'message' => 'Student already has this active subscription.'];
                    }

                    return ['success' => false, 'error' => 'Student already has an active subscription. Cancel it before assigning a new plan.'];
                }
            }

            $ok = assignUserSubscription($userId, $planId, 'subscription_control_center');
            if (!$ok) {
                return ['success' => false, 'error' => 'Failed to assign subscription.'];
            }

            $this->logAudit('subscription_assign', (int) $actorUserId, [
                'user_id' => $userId,
                'plan_id' => $planId
            ]);

            return ['success' => true, 'message' => 'Subscription assigned successfully.'];
        });
    }

    public function cancelSubscription($subscriptionId, $actorUserId, $idempotencyKey = '', $expectedUpdatedAt = '')
    {
        $subscriptionId = (int) $subscriptionId;

        if ($subscriptionId <= 0) {
            return ['success' => false, 'error' => 'Invalid subscription ID.'];
        }

        return $this->runIdempotentOperation('subscription_cancel', (int) $actorUserId, (string) $idempotencyKey, [
            'subscription_id' => $subscriptionId,
            'expected_updated_at' => (string) $expectedUpdatedAt
        ], function () use ($subscriptionId, $actorUserId, $expectedUpdatedAt) {
            if (!function_exists('cancelUserSubscription')) {
                return ['success' => false, 'error' => 'Subscription cancellation service is unavailable.'];
            }

            $lockCheck = $this->assertOptimisticLock(
                'user_subscriptions',
                $subscriptionId,
                (string) $expectedUpdatedAt,
                'Subscription'
            );
            if (!($lockCheck['success'] ?? false)) {
                return $lockCheck;
            }

            $ok = cancelUserSubscription($subscriptionId, null);
            if (!$ok) {
                return ['success' => false, 'error' => 'Failed to cancel subscription.'];
            }

            $this->logAudit('subscription_cancel', (int) $actorUserId, [
                'subscription_id' => $subscriptionId
            ]);

            return ['success' => true, 'message' => 'Subscription cancelled successfully.'];
        });
    }

    public function updatePaymentStatus($transactionId, $status, $actorUserId, $idempotencyKey = '', $expectedUpdatedAt = '')
    {
        $transactionId = (int) $transactionId;
        $status = strtolower(trim((string) $status));

        if ($transactionId <= 0) {
            return ['success' => false, 'error' => 'Invalid transaction ID.'];
        }

        return $this->runIdempotentOperation('payment_status_update', (int) $actorUserId, (string) $idempotencyKey, [
            'transaction_id' => $transactionId,
            'status' => $status,
            'expected_updated_at' => (string) $expectedUpdatedAt
        ], function () use ($transactionId, $status, $actorUserId, $expectedUpdatedAt) {
            if (!function_exists('processPaymentStatusUpdate')) {
                return ['success' => false, 'error' => 'Payment update service is unavailable.'];
            }

            $lockCheck = $this->assertOptimisticLock(
                'payment_transactions',
                $transactionId,
                (string) $expectedUpdatedAt,
                'Payment transaction'
            );
            if (!($lockCheck['success'] ?? false)) {
                return $lockCheck;
            }

            $result = processPaymentStatusUpdate($transactionId, $status, (int) $actorUserId, []);
            if (!is_array($result)) {
                return ['success' => false, 'error' => 'Invalid payment service response.'];
            }

            if (!($result['success'] ?? false)) {
                return ['success' => false, 'error' => (string) ($result['message'] ?? 'Failed to update payment status.')];
            }

            $this->logAudit('payment_status_update', (int) $actorUserId, [
                'transaction_id' => $transactionId,
                'status' => $status
            ]);

            return ['success' => true, 'message' => (string) ($result['message'] ?? 'Payment status updated successfully.')];
        });
    }

    public function processRegistrationDecision($userId, $decision, $actorUserId, $notes = '', $idempotencyKey = '')
    {
        $userId = (int) $userId;
        $decision = strtolower(trim((string) $decision));
        $notes = trim((string) $notes);

        if ($userId <= 0) {
            return ['success' => false, 'error' => 'Invalid user ID.'];
        }

        if (!in_array($decision, ['approve', 'reject', 'force_activate'], true)) {
            return ['success' => false, 'error' => 'Invalid registration action.'];
        }

        return $this->runIdempotentOperation('registration_decision', (int) $actorUserId, (string) $idempotencyKey, [
            'user_id' => $userId,
            'decision' => $decision,
            'notes' => $notes
        ], function () use ($userId, $decision, $actorUserId, $notes) {
            require_once __DIR__ . '/../email_functions.php';

            if ($decision === 'approve') {
                $ok = function_exists('approveUserAccount') ? approveUserAccount($userId, (int) $actorUserId, $notes) : false;
            } elseif ($decision === 'force_activate') {
                $ok = function_exists('forceActivateUserAccount') ? forceActivateUserAccount($userId, (int) $actorUserId, $notes) : false;
            } else {
                $ok = function_exists('rejectUserAccount') ? rejectUserAccount($userId, (int) $actorUserId, $notes) : false;
            }

            if (!$ok) {
                return ['success' => false, 'error' => 'Failed to process registration action.'];
            }

            $this->logAudit('registration_decision', (int) $actorUserId, [
                'user_id' => $userId,
                'decision' => $decision
            ]);

            return ['success' => true, 'message' => 'Registration action completed successfully.'];
        });
    }

    public function deletePendingRegistration($pendingRegistrationId, $actorUserId, $idempotencyKey = '')
    {
        $pendingRegistrationId = (int) $pendingRegistrationId;
        if ($pendingRegistrationId <= 0) {
            return ['success' => false, 'error' => 'Invalid pending registration ID.'];
        }

        return $this->runIdempotentOperation('pending_registration_delete', (int) $actorUserId, (string) $idempotencyKey, [
            'pending_registration_id' => $pendingRegistrationId
        ], function () use ($pendingRegistrationId, $actorUserId) {
            if (!$this->tableExists('pending_registrations')) {
                return ['success' => false, 'error' => 'Pending registrations table is unavailable.'];
            }

            $row = $this->fetchOne("SELECT id, email, username FROM pending_registrations WHERE id = ? LIMIT 1", [$pendingRegistrationId]);
            if (!$row) {
                return ['success' => false, 'error' => 'Pending registration not found.'];
            }

            if (function_exists('releasePromotionRedemptionsForPendingRegistration')) {
                releasePromotionRedemptionsForPendingRegistration(
                    $this->db,
                    $pendingRegistrationId,
                    'Pending registration removed by admin.'
                );
            }

            $stmt = $this->db->prepare("DELETE FROM pending_registrations WHERE id = ?");
            $stmt->execute([$pendingRegistrationId]);
            if ($stmt->rowCount() <= 0) {
                return ['success' => false, 'error' => 'Pending registration was not removed.'];
            }

            $this->logAudit('pending_registration_delete', (int) $actorUserId, [
                'pending_registration_id' => $pendingRegistrationId,
                'email' => (string) ($row['email'] ?? ''),
                'username' => (string) ($row['username'] ?? '')
            ]);

            return ['success' => true, 'message' => 'Pending registration removed successfully.'];
        });
    }

    public function toggleSubscriptionSystem($enabled, $actorUserId, $idempotencyKey = '')
    {
        $enabled = (bool) $enabled;

        return $this->runIdempotentOperation('subscription_system_toggle', (int) $actorUserId, (string) $idempotencyKey, [
            'enabled' => $enabled ? 1 : 0
        ], function () use ($enabled, $actorUserId) {
            $ok = $this->writeSystemSettingValue('subscription_system_enabled', $enabled ? 'true' : 'false');
            if (!$ok) {
                return ['success' => false, 'error' => 'Failed to update subscription system status.'];
            }

            $this->logAudit('subscription_system_toggle', (int) $actorUserId, [
                'subscription_system_enabled' => $enabled
            ]);

            return [
                'success' => true,
                'message' => $enabled
                    ? 'Subscription system enabled successfully.'
                    : 'Subscription system disabled successfully.',
                'enabled' => $enabled
            ];
        });
    }

    public function updateSystemSettings(array $input, $actorUserId, $idempotencyKey = '')
    {
        return $this->runIdempotentOperation('system_settings_update', (int) $actorUserId, (string) $idempotencyKey, $input, function () use ($input, $actorUserId) {
            $supportedCurrencies = $this->getSupportedCurrencyMap();
            $currencyCodes = array_keys($supportedCurrencies);
            $fallbackCurrency = !empty($currencyCodes) ? (string) $currencyCodes[0] : 'SAR';

            $trialAutoAssign = $this->normalizeBoolSetting($input['trial_auto_assign'] ?? false) ? 'true' : 'false';
            $freeCourseLimit = max(0, (int) ($input['free_course_limit'] ?? 0));
            $currency = $this->normalizeCurrencyCode($input['currency'] ?? $fallbackCurrency, $supportedCurrencies);
            if (!isset($supportedCurrencies[$currency])) {
                return ['success' => false, 'error' => 'Unsupported currency selected.'];
            }

            $writes = [
                'trial_auto_assign' => $trialAutoAssign,
                'free_course_limit' => (string) $freeCourseLimit,
                'currency' => $currency,
            ];

            foreach ($writes as $key => $value) {
                if (!$this->writeSystemSettingValue($key, $value)) {
                    return ['success' => false, 'error' => 'Failed to update setting: ' . $key];
                }
            }

            $this->logAudit('system_settings_update', (int) $actorUserId, [
                'trial_auto_assign' => $trialAutoAssign,
                'free_course_limit' => $freeCourseLimit,
                'currency' => $currency
            ]);

            return ['success' => true, 'message' => 'System settings updated successfully.'];
        });
    }

    public function updatePricingSettings(array $input, $actorUserId, $idempotencyKey = '')
    {
        return $this->runIdempotentOperation('pricing_settings_update', (int) $actorUserId, (string) $idempotencyKey, $input, function () use ($input, $actorUserId) {
            $supportedCurrencies = $this->getSupportedCurrencyMap();
            $currencyCodes = array_keys($supportedCurrencies);
            $fallbackCurrency = !empty($currencyCodes) ? (string) $currencyCodes[0] : 'SAR';

            $defaultCurrency = $this->normalizeCurrencyCode(
                $input['default_currency'] ?? ($input['currency'] ?? $fallbackCurrency),
                $supportedCurrencies
            );
            if (!isset($supportedCurrencies[$defaultCurrency])) {
                return ['success' => false, 'error' => 'Unsupported default currency selected.'];
            }

            $priceUpdateMode = strtolower(trim((string) ($input['price_update_mode'] ?? 'manual')));
            if (!in_array($priceUpdateMode, ['manual', 'automatic', 'scheduled'], true)) {
                $priceUpdateMode = 'manual';
            }

            $currencyDisplayMode = strtolower(trim((string) ($input['currency_display_mode'] ?? 'system')));
            if (!in_array($currencyDisplayMode, ['system', 'plan'], true)) {
                $currencyDisplayMode = 'system';
            }

            $writes = [
                'currency' => $defaultCurrency,
                'default_currency' => $defaultCurrency,
                'price_update_mode' => $priceUpdateMode,
                'currency_display_mode' => $currencyDisplayMode,
            ];

            foreach ($writes as $key => $value) {
                if (!$this->writeSystemSettingValue($key, $value)) {
                    return ['success' => false, 'error' => 'Failed to update pricing setting: ' . $key];
                }
            }

            $this->logAudit('pricing_settings_update', (int) $actorUserId, [
                'default_currency' => $defaultCurrency,
                'price_update_mode' => $priceUpdateMode,
                'currency_display_mode' => $currencyDisplayMode
            ]);

            return ['success' => true, 'message' => 'Pricing settings updated successfully.'];
        });
    }

    public function bulkUpdatePlanPrices(array $input, $actorUserId, $idempotencyKey = '')
    {
        return $this->runIdempotentOperation('bulk_update_plan_prices', (int) $actorUserId, (string) $idempotencyKey, $input, function () use ($input, $actorUserId) {
            if (!$this->db || !$this->tableExists('subscription_plans')) {
                return ['success' => false, 'error' => 'Subscription plans table is unavailable.'];
            }

            $supportedCurrencies = $this->getSupportedCurrencyMap();
            $currencyCodes = array_keys($supportedCurrencies);
            $fallbackCurrency = !empty($currencyCodes) ? (string) $currencyCodes[0] : 'SAR';

            $fromCurrency = $this->normalizeCurrencyCode(
                $input['bulk_currency_from'] ?? ($input['from_currency'] ?? $fallbackCurrency),
                $supportedCurrencies
            );
            $toCurrency = $this->normalizeCurrencyCode(
                $input['bulk_currency_to'] ?? ($input['to_currency'] ?? $fallbackCurrency),
                $supportedCurrencies
            );

            if (!isset($supportedCurrencies[$fromCurrency]) || !isset($supportedCurrencies[$toCurrency])) {
                return ['success' => false, 'error' => 'Invalid currency selection for bulk update.'];
            }

            if ($fromCurrency === $toCurrency) {
                return ['success' => false, 'error' => 'Source and target currencies must be different.'];
            }

            $customRateRaw = trim((string) ($input['bulk_conversion_rate'] ?? ($input['conversion_rate'] ?? '')));
            if ($customRateRaw === '') {
                return ['success' => false, 'error' => 'Provide a conversion rate before updating plan currencies.'];
            }

            $customRate = (float) $customRateRaw;
            if ($customRate <= 0) {
                return ['success' => false, 'error' => 'Conversion rate must be greater than zero.'];
            }

            try {
                $this->db->beginTransaction();

                $stmt = $this->db->prepare("
                    SELECT id, price, currency
                    FROM subscription_plans
                    WHERE is_active = 1
                ");
                $stmt->execute();
                $plans = $stmt->fetchAll(PDO::FETCH_ASSOC);

                $updatedCount = 0;
                $hasUpdatedAt = $this->tableHasColumn('subscription_plans', 'updated_at');
                $updateSql = $hasUpdatedAt
                    ? "UPDATE subscription_plans
                       SET price = ?, currency = ?, updated_at = IF(updated_at >= NOW(), DATE_ADD(updated_at, INTERVAL 1 SECOND), NOW())
                       WHERE id = ?"
                    : "UPDATE subscription_plans SET price = ?, currency = ? WHERE id = ?";
                $updateStmt = $this->db->prepare($updateSql);

                foreach ($plans as $plan) {
                    $planCurrency = strtoupper(trim((string) ($plan['currency'] ?? '')));
                    if ($planCurrency !== $fromCurrency) {
                        continue;
                    }

                    $currentPrice = (float) ($plan['price'] ?? 0);
                    $newPrice = $customRate !== null ? ($currentPrice * $customRate) : $currentPrice;
                    $newPrice = round($newPrice, 2);

                    $updateStmt->execute([$newPrice, $toCurrency, (int) ($plan['id'] ?? 0)]);
                    $updatedCount++;
                }

                $this->db->commit();

                $this->logAudit('bulk_update_plan_prices', (int) $actorUserId, [
                    'from_currency' => $fromCurrency,
                    'to_currency' => $toCurrency,
                    'conversion_rate' => $customRate,
                    'updated_count' => $updatedCount
                ]);

                return [
                    'success' => true,
                    'message' => 'Successfully updated prices for ' . $updatedCount . ' plan(s).',
                    'updated_count' => $updatedCount
                ];
            } catch (Exception $e) {
                if ($this->db->inTransaction()) {
                    $this->db->rollBack();
                }
                error_log('SubscriptionControlService::bulkUpdatePlanPrices failed: ' . $e->getMessage());
                return ['success' => false, 'error' => 'Failed to bulk update plan prices.'];
            }
        });
    }

    public function bulkSetPlanLevel(array $input, $actorUserId, $idempotencyKey = '')
    {
        return $this->runIdempotentOperation('bulk_set_plan_level', (int) $actorUserId, (string) $idempotencyKey, $input, function () use ($input, $actorUserId) {
            if (!$this->db || !$this->tableExists('subscription_plans')) {
                return ['success' => false, 'error' => 'Subscription plans table is unavailable.'];
            }

            $level = strtolower(trim((string) ($input['level'] ?? '')));
            $allowedLevels = $this->getPlanLevelOptions();
            if (!in_array($level, $allowedLevels, true)) {
                return ['success' => false, 'error' => 'Invalid level selected.'];
            }

            $planIdsInput = $input['plan_ids'] ?? [];
            if (!is_array($planIdsInput)) {
                $planIdsInput = explode(',', (string) $planIdsInput);
            }

            $planIds = array_values(array_unique(array_filter(array_map('intval', $planIdsInput), function ($value) {
                return $value > 0;
            })));

            if (empty($planIds)) {
                return ['success' => false, 'error' => 'Select at least one plan.'];
            }

            $placeholders = implode(',', array_fill(0, count($planIds), '?'));
            $setClause = $this->tableHasColumn('subscription_plans', 'updated_at')
                ? "level = ?, updated_at = IF(updated_at >= NOW(), DATE_ADD(updated_at, INTERVAL 1 SECOND), NOW())"
                : "level = ?";
            $sql = "UPDATE subscription_plans SET {$setClause} WHERE id IN ({$placeholders})";

            try {
                $stmt = $this->db->prepare($sql);
                $stmt->execute(array_merge([$level], $planIds));
                $updatedCount = (int) $stmt->rowCount();

                $this->logAudit('bulk_set_plan_level', (int) $actorUserId, [
                    'level' => $level,
                    'plan_ids' => $planIds,
                    'updated_count' => $updatedCount
                ]);

                return [
                    'success' => true,
                    'message' => 'Plan levels updated successfully.',
                    'updated_count' => $updatedCount
                ];
            } catch (Exception $e) {
                error_log('SubscriptionControlService::bulkSetPlanLevel failed: ' . $e->getMessage());
                return ['success' => false, 'error' => 'Failed to update plan levels.'];
            }
        });
    }

    public function notifyPaymentNotReceived($transactionId, $actorUserId, $idempotencyKey = '')
    {
        $transactionId = (int) $transactionId;
        if ($transactionId <= 0) {
            return ['success' => false, 'error' => 'Invalid transaction ID.'];
        }

        return $this->runIdempotentOperation('payment_notify_not_received', (int) $actorUserId, (string) $idempotencyKey, [
            'transaction_id' => $transactionId
        ], function () use ($transactionId, $actorUserId) {
            if (!$this->db || !$this->tableExists('payment_transactions')) {
                return ['success' => false, 'error' => 'Payment transactions table is unavailable.'];
            }

            $hasMethodId = $this->tableHasColumn('payment_transactions', 'payment_method_id');
            $hasMethodsTable = $this->tableExists('payment_methods');
            $methodJoin = ($hasMethodId && $hasMethodsTable)
                ? 'LEFT JOIN payment_methods pm ON pm.id = pt.payment_method_id'
                : '';
            $providerSelect = ($hasMethodId && $hasMethodsTable) ? 'pm.provider' : "''";
            $methodNameSelect = ($hasMethodId && $hasMethodsTable) ? 'pm.name' : "''";
            $transactionCodeSelect = $this->tableHasColumn('payment_transactions', 'transaction_id')
                ? 'pt.transaction_id'
                : "CONCAT('TXN-', pt.id)";

            $transaction = $this->fetchOne("
                SELECT
                    pt.id,
                    pt.user_id,
                    {$transactionCodeSelect} AS transaction_id,
                    {$providerSelect} AS provider,
                    {$methodNameSelect} AS payment_method_name,
                    u.email,
                    u.first_name,
                    u.last_name
                FROM payment_transactions pt
                LEFT JOIN users u ON u.id = pt.user_id
                {$methodJoin}
                WHERE pt.id = ?
                LIMIT 1
            ", [$transactionId]);

            if (!$transaction) {
                return ['success' => false, 'error' => 'Transaction not found.'];
            }

            $provider = strtolower(trim((string) ($transaction['provider'] ?? '')));
            $methodName = strtolower(trim((string) ($transaction['payment_method_name'] ?? '')));
            $isBankTransfer = in_array($provider, ['bank_transfer', 'manual'], true) ||
                ($provider === '' && (strpos($methodName, 'bank') !== false || strpos($methodName, 'manual') !== false));
            if (!$isBankTransfer) {
                return ['success' => false, 'error' => 'Notification is only supported for bank transfer payments.'];
            }

            require_once __DIR__ . '/../email_functions.php';
            if (function_exists('sendEmail') && !empty($transaction['email'])) {
                $subject = 'Bank Transfer Notice';
                $body = "<p>We could not find the bank transfer for your subscription.</p>
                    <p>Please review your transfer details or contact support.</p>
                    <p>If you have a transfer receipt, please send it to our support team.</p>";
                $message = function_exists('buildEmailLayout')
                    ? buildEmailLayout('Bank Transfer Notice', 'Hello', $body, '', '', '#dc2626', 'Bank transfer not found')
                    : $body;
                sendEmail((string) $transaction['email'], $subject, $message);
            }

            $userId = (int) ($transaction['user_id'] ?? 0);
            if ($userId > 0 && $this->tableExists('user_activation_logs')) {
                $stmt = $this->db->prepare("
                    INSERT INTO user_activation_logs (user_id, action, performed_by, notes)
                    VALUES (?, 'bank_transfer_not_received_notice', ?, 'Bank transfer not received notice sent')
                ");
                $stmt->execute([$userId, (int) $actorUserId]);
            }

            if (class_exists('AuditLog')) {
                AuditLog::logSystemAction('payment_notice_sent', (int) $actorUserId, [
                    'transaction_id' => $transactionId,
                    'user_id' => $userId
                ]);
            }

            $this->logAudit('payment_notice_sent', (int) $actorUserId, [
                'transaction_id' => $transactionId,
                'user_id' => $userId
            ]);

            return ['success' => true, 'message' => 'Notification email sent successfully.'];
        });
    }

    public function toggleControlCenterFeature($enabled, $actorUserId, $idempotencyKey = '')
    {
        $enabled = (bool) $enabled;
        return $this->runIdempotentOperation('control_center_toggle', (int) $actorUserId, (string) $idempotencyKey, [
            'enabled' => $enabled ? 1 : 0
        ], function () use ($enabled, $actorUserId) {
            if (!function_exists('updateSystemSetting')) {
                return ['success' => false, 'error' => 'System settings service is unavailable.'];
            }

            $ok = updateSystemSetting('subscription_control_center_enabled', $enabled ? 'true' : 'false');
            if (!$ok) {
                return ['success' => false, 'error' => 'Failed to update feature flag.'];
            }

            if (function_exists('clearSystemSettingsCache')) {
                clearSystemSettingsCache();
            }

            $this->logAudit('control_center_toggle', (int) $actorUserId, [
                'enabled' => $enabled
            ]);

            return [
                'success' => true,
                'message' => $enabled ? 'Control center enabled.' : 'Control center disabled.',
                'enabled' => $enabled
            ];
        });
    }

    private function readSystemSettingValue($key, $default = null)
    {
        if (function_exists('getSystemSetting')) {
            return getSystemSetting((string) $key, $default);
        }

        if (!$this->tableExists('system_settings')) {
            return $default;
        }

        $row = $this->fetchOne("
            SELECT setting_value
            FROM system_settings
            WHERE setting_key = ?
            LIMIT 1
        ", [(string) $key]);

        return $row ? ($row['setting_value'] ?? $default) : $default;
    }

    private function writeSystemSettingValue($key, $value)
    {
        if (function_exists('updateSystemSetting')) {
            $ok = updateSystemSetting((string) $key, (string) $value);
            if ($ok && function_exists('clearSystemSettingsCache')) {
                clearSystemSettingsCache();
            }
            return (bool) $ok;
        }

        if (!$this->db || !$this->tableExists('system_settings')) {
            return false;
        }

        try {
            $stmt = $this->db->prepare("
                INSERT INTO system_settings (setting_key, setting_value, updated_at)
                VALUES (?, ?, NOW())
                ON DUPLICATE KEY UPDATE
                    setting_value = VALUES(setting_value),
                    updated_at = NOW()
            ");
            $stmt->execute([(string) $key, (string) $value]);
            return true;
        } catch (Exception $e) {
            error_log('SubscriptionControlService::writeSystemSettingValue failed: ' . $e->getMessage());
            return false;
        }
    }

    private function getSupportedCurrencyMap()
    {
        $currencies = function_exists('getSupportedCurrencies')
            ? getSupportedCurrencies()
            : ['SAR', 'USD', 'EUR'];

        $normalized = [];
        if (is_array($currencies)) {
            foreach ($currencies as $key => $value) {
                if (is_array($value)) {
                    $code = strtoupper(trim((string) $key));
                    if ($code === '' && isset($value['code'])) {
                        $code = strtoupper(trim((string) $value['code']));
                    }
                    if ($code === '') {
                        continue;
                    }
                    $name = trim((string) ($value['name'] ?? $value['name_ar'] ?? $code));
                    $symbol = trim((string) ($value['symbol'] ?? $code));
                    $normalized[$code] = [
                        'name' => $name !== '' ? $name : $code,
                        'symbol' => $symbol !== '' ? $symbol : $code
                    ];
                    continue;
                }

                $code = strtoupper(trim((string) (is_string($key) ? $key : $value)));
                if ($code === '') {
                    continue;
                }
                $normalized[$code] = [
                    'name' => $code,
                    'symbol' => $code
                ];
            }
        }

        if (empty($normalized)) {
            $normalized = [
                'SAR' => ['name' => 'Saudi Riyal', 'symbol' => 'SAR'],
                'USD' => ['name' => 'US Dollar', 'symbol' => '$'],
                'EUR' => ['name' => 'Euro', 'symbol' => 'EUR']
            ];
        }

        return $normalized;
    }

    private function normalizeCurrencyCode($value, array $supportedCurrencies)
    {
        $code = strtoupper(trim((string) $value));
        if ($code !== '' && isset($supportedCurrencies[$code])) {
            return $code;
        }

        $codes = array_keys($supportedCurrencies);
        return !empty($codes) ? (string) $codes[0] : 'SAR';
    }

    private function buildPaymentFilterWhereClause(array $filters, $canUsePaymentMethodJoin)
    {
        $where = [];
        $params = [];

        $allowedStatuses = ['pending', 'processing', 'completed', 'failed', 'cancelled', 'refunded', 'rejected', 'chargeback'];
        $status = strtolower(trim((string) ($filters['status'] ?? '')));
        if ($status !== '' && in_array($status, $allowedStatuses, true)) {
            $where[] = 'pt.status = ?';
            $params[] = $status;
        }

        $provider = strtolower(trim((string) ($filters['provider'] ?? '')));
        if ($provider !== '') {
            if (!$canUsePaymentMethodJoin) {
                return ['sql' => '', 'params' => [], 'force_empty' => true];
            }
            $where[] = 'pm.provider = ?';
            $params[] = $provider;
        }

        $paymentMethodId = (int) ($filters['payment_method'] ?? 0);
        if ($paymentMethodId > 0) {
            if (!$canUsePaymentMethodJoin) {
                return ['sql' => '', 'params' => [], 'force_empty' => true];
            }
            $where[] = 'pm.id = ?';
            $params[] = $paymentMethodId;
        }

        $dateFrom = $this->normalizeDateValue($filters['date_from'] ?? null);
        if ($dateFrom !== null) {
            $where[] = 'DATE(pt.created_at) >= ?';
            $params[] = $dateFrom;
        }

        $dateTo = $this->normalizeDateValue($filters['date_to'] ?? null);
        if ($dateTo !== null) {
            $where[] = 'DATE(pt.created_at) <= ?';
            $params[] = $dateTo;
        }

        $search = trim((string) ($filters['search'] ?? ''));
        if ($search !== '') {
            $searchTerm = '%' . $search . '%';
            $transactionExpr = $this->tableHasColumn('payment_transactions', 'transaction_id')
                ? 'pt.transaction_id'
                : "CONCAT('TXN-', pt.id)";
            $where[] = "({$transactionExpr} LIKE ? OR u.email LIKE ? OR CONCAT(COALESCE(u.first_name, ''), ' ', COALESCE(u.last_name, '')) LIKE ?)";
            $params[] = $searchTerm;
            $params[] = $searchTerm;
            $params[] = $searchTerm;
        }

        return [
            'sql' => implode(' AND ', $where),
            'params' => $params,
            'force_empty' => false
        ];
    }

    private function buildAuditFilterWhereClause(array $filters)
    {
        $where = [];
        $params = [];

        $userId = (int) ($filters['user_id'] ?? 0);
        if ($userId > 0) {
            $where[] = 'al.user_id = ?';
            $params[] = $userId;
        }

        $action = trim((string) ($filters['action'] ?? ''));
        if ($action !== '') {
            $where[] = 'al.action = ?';
            $params[] = $action;
        }

        $resourceType = trim((string) ($filters['resource_type'] ?? ''));
        if ($resourceType !== '') {
            $where[] = 'al.resource_type = ?';
            $params[] = $resourceType;
        }

        $severity = strtolower(trim((string) ($filters['severity'] ?? '')));
        if ($severity !== '') {
            $where[] = 'al.severity = ?';
            $params[] = $severity;
        }

        $dateFrom = $this->normalizeDateValue($filters['date_from'] ?? null);
        if ($dateFrom !== null) {
            $where[] = 'DATE(al.created_at) >= ?';
            $params[] = $dateFrom;
        }

        $dateTo = $this->normalizeDateValue($filters['date_to'] ?? null);
        if ($dateTo !== null) {
            $where[] = 'DATE(al.created_at) <= ?';
            $params[] = $dateTo;
        }

        return [
            'sql' => implode(' AND ', $where),
            'params' => $params
        ];
    }

    private function normalizeBoolSetting($value)
    {
        $normalized = strtolower(trim((string) $value));
        return in_array($normalized, ['1', 'true', 'yes', 'on'], true);
    }

    private function normalizePlanPayload(array $input, $allowPartial)
    {
        $name = trim((string) ($input['name'] ?? ''));
        if ($name === '') {
            return ['success' => false, 'error' => 'Plan name is required.'];
        }

        $price = isset($input['price']) ? (float) $input['price'] : 0.0;
        if ($price < 0) {
            $price = 0.0;
        }

        $currency = strtoupper(trim((string) ($input['currency'] ?? 'SAR')));
        if ($currency === '') {
            $currency = 'SAR';
        }

        $allowedLevels = $this->getPlanLevelOptions();
        $level = strtolower(trim((string) ($input['level'] ?? ($allowedLevels[0] ?? 'basic'))));
        if (!in_array($level, $allowedLevels, true)) {
            $level = $allowedLevels[0] ?? 'basic';
        }

        $durationDays = isset($input['duration_days']) ? (int) $input['duration_days'] : 30;
        if ($durationDays <= 0) {
            $durationDays = 30;
        }

        $maxCourses = isset($input['max_courses']) ? (int) $input['max_courses'] : -1;
        if ($maxCourses < -1) {
            $maxCourses = -1;
        }

        $sortOrder = isset($input['sort_order']) ? (int) $input['sort_order'] : 0;
        if ($sortOrder < 0) {
            $sortOrder = 0;
        }

        $startDate = $this->normalizeDateValue($input['start_date'] ?? null);
        $endDate = $this->normalizeDateValue($input['end_date'] ?? null);

        if ($startDate !== null && $endDate !== null && $endDate < $startDate) {
            if ($allowPartial) {
                $endDate = $startDate;
            } else {
                return ['success' => false, 'error' => 'Plan end date cannot be before start date.'];
            }
        }

        if ($startDate !== null && $endDate !== null) {
            $start = new DateTime($startDate);
            $end = new DateTime($endDate);
            $days = (int) $start->diff($end)->days + 1;
            if ($days > 0) {
                $durationDays = $days;
            }
        }

        $isActive = $this->normalizeBoolSetting($input['is_active'] ?? 0) ? 1 : 0;

        return [
            'success' => true,
            'data' => [
                'name' => $name,
                'name_ar' => trim((string) ($input['name_ar'] ?? '')),
                'description' => trim((string) ($input['description'] ?? '')),
                'description_ar' => trim((string) ($input['description_ar'] ?? '')),
                'price' => $price,
                'currency' => $currency,
                'level' => $level,
                'duration_days' => $durationDays,
                'max_courses' => $maxCourses,
                'start_date' => $startDate,
                'end_date' => $endDate,
                'is_active' => $isActive,
                'sort_order' => $sortOrder,
            ]
        ];
    }

    private function normalizePromotionCodePayload(array $input, $allowPartial)
    {
        $code = function_exists('normalizePromotionCodeValue')
            ? normalizePromotionCodeValue($input['code'] ?? '')
            : strtoupper(trim((string) ($input['code'] ?? '')));
        if ($code === '') {
            return ['success' => false, 'error' => 'Discount code is required.'];
        }

        $name = trim((string) ($input['name'] ?? ''));
        if ($name === '') {
            return ['success' => false, 'error' => 'Discount name is required.'];
        }

        $planId = isset($input['plan_id']) ? (int) $input['plan_id'] : 0;
        if ($planId <= 0) {
            $planId = null;
        } elseif (!$this->fetchOne("SELECT id FROM subscription_plans WHERE id = ? LIMIT 1", [$planId])) {
            return ['success' => false, 'error' => 'Selected plan was not found.'];
        }

        $discountType = strtolower(trim((string) ($input['discount_type'] ?? 'percent')));
        if (!in_array($discountType, ['percent', 'fixed'], true)) {
            $discountType = 'percent';
        }

        $discountValue = isset($input['discount_value']) ? (float) $input['discount_value'] : 0.0;
        if ($discountValue <= 0) {
            return ['success' => false, 'error' => 'Discount value must be greater than zero.'];
        }
        if ($discountType === 'percent' && $discountValue > 100) {
            if ($allowPartial) {
                $discountValue = 100.0;
            } else {
                return ['success' => false, 'error' => 'Percent discounts cannot exceed 100%.'];
            }
        }

        $maxTotalUses = trim((string) ($input['max_total_uses'] ?? ''));
        $maxTotalUses = $maxTotalUses === '' ? null : max(0, (int) $maxTotalUses);
        if ($maxTotalUses !== null && $maxTotalUses <= 0) {
            $maxTotalUses = null;
        }

        $maxUsesPerEmail = trim((string) ($input['max_uses_per_email'] ?? ''));
        $maxUsesPerEmail = $maxUsesPerEmail === '' ? null : max(0, (int) $maxUsesPerEmail);
        if ($maxUsesPerEmail !== null && $maxUsesPerEmail <= 0) {
            $maxUsesPerEmail = null;
        }

        $startsAt = $this->normalizeDateTimeValue($input['starts_at'] ?? null);
        $endsAt = $this->normalizeDateTimeValue($input['ends_at'] ?? null);
        if ($startsAt !== null && $endsAt !== null && strtotime($endsAt) < strtotime($startsAt)) {
            if ($allowPartial) {
                $endsAt = $startsAt;
            } else {
                return ['success' => false, 'error' => 'Discount end time cannot be before start time.'];
            }
        }

        return [
            'success' => true,
            'data' => [
                'code' => $code,
                'name' => $name,
                'description' => trim((string) ($input['description'] ?? '')),
                'plan_id' => $planId,
                'discount_type' => $discountType,
                'discount_value' => round($discountValue, 2),
                'max_total_uses' => $maxTotalUses,
                'max_uses_per_email' => $maxUsesPerEmail,
                'starts_at' => $startsAt,
                'ends_at' => $endsAt,
                'is_active' => $this->normalizeBoolSetting($input['is_active'] ?? 0) ? 1 : 0,
            ]
        ];
    }

    private function normalizeDateValue($value)
    {
        $date = trim((string) $value);
        if ($date === '') {
            return null;
        }
        $timestamp = strtotime($date);
        if ($timestamp === false) {
            return null;
        }
        return date('Y-m-d', $timestamp);
    }

    private function normalizeDateTimeValue($value)
    {
        $raw = trim((string) $value);
        if ($raw === '') {
            return null;
        }

        $timestamp = strtotime($raw);
        if ($timestamp === false) {
            return null;
        }

        return date('Y-m-d H:i:s', $timestamp);
    }

    private function getPlanLevelOptions()
    {
        $fallback = ['free', 'basic', 'premium', 'vip'];
        if (!$this->db || !$this->tableExists('subscription_plans')) {
            return $fallback;
        }

        try {
            $stmt = $this->db->query("SHOW COLUMNS FROM subscription_plans LIKE 'level'");
            $row = $stmt ? $stmt->fetch(PDO::FETCH_ASSOC) : null;
            if (!$row || !isset($row['Type'])) {
                return $fallback;
            }
            if (preg_match("/^enum\\((.*)\\)$/", (string) $row['Type'], $matches)) {
                $values = str_getcsv($matches[1], ',', "'");
                $values = array_values(array_filter(array_map(function ($value) {
                    return strtolower(trim((string) $value));
                }, $values), 'strlen'));
                if (!empty($values)) {
                    return $values;
                }
            }
        } catch (Exception $e) {
            error_log('SubscriptionControlService::getPlanLevelOptions failed: ' . $e->getMessage());
        }

        return $fallback;
    }

    private function ensureIdempotencyTable()
    {
        if ($this->idempotencyTableEnsured || !$this->db) {
            return;
        }

        try {
            $this->db->exec("
                CREATE TABLE IF NOT EXISTS idempotency_keys (
                    id BIGINT AUTO_INCREMENT PRIMARY KEY,
                    idempotency_key VARCHAR(128) NOT NULL,
                    action_name VARCHAR(120) NOT NULL,
                    user_id INT NOT NULL DEFAULT 0,
                    request_hash CHAR(64) NOT NULL,
                    response_payload LONGTEXT NULL,
                    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
                    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
                    UNIQUE KEY uniq_idempotency (idempotency_key, action_name, user_id)
                )
            ");
            $this->tableExistsCache['idempotency_keys'] = true;
        } catch (Exception $e) {
            error_log('SubscriptionControlService::ensureIdempotencyTable failed: ' . $e->getMessage());
        }

        $this->idempotencyTableEnsured = true;
    }

    private function runIdempotentOperation($action, $userId, $idempotencyKey, array $requestPayload, callable $handler)
    {
        try {
            $context = $this->startIdempotentOperation($action, (int) $userId, (string) $idempotencyKey, $requestPayload);
            if ($context['replay']) {
                return $context['response'];
            }
        } catch (Exception $e) {
            return ['success' => false, 'error' => $e->getMessage()];
        }

        try {
            $response = $handler();
            if (!is_array($response)) {
                $response = ['success' => false, 'error' => 'Invalid operation response.'];
            }
        } catch (Exception $e) {
            $response = ['success' => false, 'error' => $e->getMessage()];
        }

        $this->completeIdempotentOperation($context, $response);
        return $response;
    }

    private function startIdempotentOperation($action, $userId, $idempotencyKey, array $requestPayload)
    {
        $context = [
            'enabled' => false,
            'replay' => false,
            'record_id' => null
        ];

        $idempotencyKey = trim((string) $idempotencyKey);
        if ($idempotencyKey === '') {
            return $context;
        }

        $this->ensureIdempotencyTable();
        if (!$this->tableExists('idempotency_keys')) {
            return $context;
        }

        $requestHash = hash('sha256', json_encode($requestPayload, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES));
        $context['enabled'] = true;

        try {
            $stmt = $this->db->prepare("
                INSERT INTO idempotency_keys (idempotency_key, action_name, user_id, request_hash, response_payload, created_at, updated_at)
                VALUES (?, ?, ?, ?, NULL, NOW(), NOW())
            ");
            $stmt->execute([$idempotencyKey, $action, $userId, $requestHash]);
            $context['record_id'] = (int) $this->db->lastInsertId();
            return $context;
        } catch (PDOException $e) {
            if ((string) $e->getCode() !== '23000') {
                throw new Exception('Unable to initialize idempotency key.');
            }
        }

        $existing = $this->fetchOne("
            SELECT id, request_hash, response_payload
            FROM idempotency_keys
            WHERE idempotency_key = ?
              AND action_name = ?
              AND user_id = ?
            LIMIT 1
        ", [$idempotencyKey, $action, $userId]);

        if (!$existing) {
            throw new Exception('Unable to resolve idempotency key state.');
        }

        if (!hash_equals((string) ($existing['request_hash'] ?? ''), $requestHash)) {
            throw new Exception('Idempotency key was reused with a different payload.');
        }

        $existingPayload = trim((string) ($existing['response_payload'] ?? ''));
        if ($existingPayload !== '') {
            $decoded = json_decode($existingPayload, true);
            $context['replay'] = true;
            $context['response'] = is_array($decoded) ? $decoded : ['success' => true, 'message' => 'Duplicate request already processed.'];
            return $context;
        }

        throw new Exception('Duplicate request is already being processed.');
    }

    private function completeIdempotentOperation(array $context, array $response)
    {
        if (!($context['enabled'] ?? false) || ($context['replay'] ?? false) || empty($context['record_id']) || !$this->db) {
            return;
        }

        try {
            $stmt = $this->db->prepare("UPDATE idempotency_keys SET response_payload = ?, updated_at = NOW() WHERE id = ?");
            $stmt->execute([json_encode($response, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES), (int) $context['record_id']]);
        } catch (Exception $e) {
            error_log('SubscriptionControlService::completeIdempotentOperation failed: ' . $e->getMessage());
        }
    }

    private function normalizeTimestampValue($value)
    {
        $raw = trim((string) $value);
        if ($raw === '') {
            return '';
        }

        $timestamp = strtotime($raw);
        if ($timestamp === false) {
            return $raw;
        }

        return date('Y-m-d H:i:s', $timestamp);
    }

    private function assertOptimisticLock($table, $id, $expectedUpdatedAt, $label = 'Record')
    {
        $expected = trim((string) $expectedUpdatedAt);
        if ($expected === '') {
            return ['success' => true];
        }

        $id = (int) $id;
        if ($id <= 0) {
            return ['success' => false, 'error' => 'Invalid ' . $label . ' identifier.'];
        }

        if (!$this->tableExists($table)) {
            return ['success' => false, 'error' => $label . ' storage is unavailable.'];
        }

        if (!$this->tableHasColumn($table, 'updated_at')) {
            return ['success' => true];
        }

        $row = $this->fetchOne("SELECT updated_at FROM {$table} WHERE id = ? LIMIT 1", [$id]);
        if (!$row) {
            return ['success' => false, 'error' => $label . ' was not found.'];
        }

        $actualRaw = (string) ($row['updated_at'] ?? '');
        $actual = $this->normalizeTimestampValue($actualRaw);
        $expectedNormalized = $this->normalizeTimestampValue($expected);

        $sameValue = ($actual !== '' && $expectedNormalized !== '')
            ? hash_equals($actual, $expectedNormalized)
            : hash_equals($actualRaw, $expected);

        if (!$sameValue) {
            return [
                'success' => false,
                'error' => $label . ' was modified by another admin. Refresh and retry.',
                'error_code' => 'optimistic_lock_conflict'
            ];
        }

        return ['success' => true];
    }

    private function logAudit($action, $actorUserId, array $details = [])
    {
        if (!class_exists('AuditLog')) {
            return;
        }

        try {
            AuditLog::log('subscription_control', (string) $action, (int) $actorUserId, null, null, $details);
        } catch (Exception $e) {
            error_log('SubscriptionControlService::logAudit failed: ' . $e->getMessage());
        }
    }

    private function clampLimit($limit, $default, $max)
    {
        $value = (int) $limit;
        if ($value <= 0) {
            $value = (int) $default;
        }
        if ($value > (int) $max) {
            $value = (int) $max;
        }
        return $value;
    }

    private function tableExists($table)
    {
        if (isset($this->tableExistsCache[$table])) {
            return $this->tableExistsCache[$table];
        }

        if (!$this->db) {
            $this->tableExistsCache[$table] = false;
            return false;
        }

        try {
            $stmt = $this->db->prepare("
                SELECT COUNT(*)
                FROM information_schema.tables
                WHERE table_schema = DATABASE()
                  AND table_name = ?
            ");
            $stmt->execute([$table]);
            $exists = ((int) $stmt->fetchColumn()) > 0;
            $this->tableExistsCache[$table] = $exists;
            return $exists;
        } catch (Exception $e) {
            try {
                $quoted = $this->db->quote((string) $table);
                $stmt = $this->db->query("SHOW TABLES LIKE {$quoted}");
                $exists = $stmt ? (bool) $stmt->fetchColumn() : false;
                $this->tableExistsCache[$table] = $exists;
                return $exists;
            } catch (Exception $fallbackError) {
                error_log('SubscriptionControlService::tableExists failed: ' . $e->getMessage() . ' | fallback: ' . $fallbackError->getMessage());
                $this->tableExistsCache[$table] = false;
                return false;
            }
        }
    }

    private function tableHasColumn($table, $column)
    {
        $cacheKey = $table . '.' . $column;
        if (isset($this->tableColumnExistsCache[$cacheKey])) {
            return $this->tableColumnExistsCache[$cacheKey];
        }

        if (!$this->db || !$this->tableExists($table)) {
            $this->tableColumnExistsCache[$cacheKey] = false;
            return false;
        }

        try {
            $stmt = $this->db->prepare("
                SELECT COUNT(*)
                FROM information_schema.columns
                WHERE table_schema = DATABASE()
                  AND table_name = ?
                  AND column_name = ?
            ");
            $stmt->execute([$table, $column]);
            $exists = ((int) $stmt->fetchColumn()) > 0;
            $this->tableColumnExistsCache[$cacheKey] = $exists;
            return $exists;
        } catch (Exception $e) {
            $this->tableColumnExistsCache[$cacheKey] = false;
            return false;
        }
    }

    private function fetchAll($sql, array $params = [])
    {
        if (!$this->db) {
            return [];
        }

        try {
            $stmt = $this->db->prepare($sql);
            $stmt->execute($params);
            return $stmt->fetchAll(PDO::FETCH_ASSOC);
        } catch (Exception $e) {
            error_log('SubscriptionControlService::fetchAll failed: ' . $e->getMessage());
            return [];
        }
    }

    private function fetchOne($sql, array $params = [])
    {
        if (!$this->db) {
            return null;
        }

        try {
            $stmt = $this->db->prepare($sql);
            $stmt->execute($params);
            $row = $stmt->fetch(PDO::FETCH_ASSOC);
            return $row ?: null;
        } catch (Exception $e) {
            error_log('SubscriptionControlService::fetchOne failed: ' . $e->getMessage());
            return null;
        }
    }

    private function fetchCount($sql, array $params = [])
    {
        if (!$this->db) {
            return 0;
        }

        try {
            $stmt = $this->db->prepare($sql);
            $stmt->execute($params);
            return (int) $stmt->fetchColumn();
        } catch (Exception $e) {
            error_log('SubscriptionControlService::fetchCount failed: ' . $e->getMessage());
            return 0;
        }
    }
}
