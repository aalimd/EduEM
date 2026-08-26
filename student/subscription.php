<?php
/** @note PHP 8.4+ runtime target (EduBasic modernization) */
// Subscription system is now enabled for students

// Include required files
require_once '../config/db.php';
require_once __DIR__ . '/../includes/error_handler.php';
require_once '../includes/auth.php';
require_once '../includes/csrf.php';
require_once '../includes/subscription_functions.php';

// Check if user is logged in
requireLogin();

// Ensure CSRF token exists for forms and AJAX.
$csrf_token = generateCSRFToken();

// Set page title
$pageTitle = 'Subscription Management';

// Initialize variables
$user = getCurrentUser();
$message = '';
$error = '';
$userSubscription = null;
$subscriptionStats = null;
$systemEnabled = isSubscriptionSystemEnabled();
$plans = [];
$pendingTransfer = null;
$pendingPlanName = null;
$blockedCourseTitle = trim((string) ($_GET['course'] ?? ''));

if (!function_exists('sanitizeSubscriptionRedirectTarget')) {
    function sanitizeSubscriptionRedirectTarget($redirectUrl)
    {
        if (!is_string($redirectUrl)) {
            return null;
        }

        $redirectUrl = trim($redirectUrl);
        if ($redirectUrl === '' || strlen($redirectUrl) > 2048) {
            return null;
        }

        if (preg_match('/[\x00-\x1F\x7F]/', $redirectUrl)) {
            return null;
        }

        if ($redirectUrl[0] !== '/') {
            return null;
        }

        if (str_contains($redirectUrl, '\\') || strpos($redirectUrl, '//') === 0 || preg_match('/^[a-z][a-z0-9+.-]*:/i', $redirectUrl)) {
            return null;
        }

        return $redirectUrl;
    }
}

if (!function_exists('resolvePostSubscriptionRedirectTarget')) {
    function resolvePostSubscriptionRedirectTarget($defaultRole = 'student')
    {
        $candidate = $_SESSION['redirect_after_activation'] ?? null;
        $sanitized = sanitizeSubscriptionRedirectTarget($candidate);
        if ($sanitized === null) {
            return null;
        }

        $subscriptionPath = buildAppPath('student/subscription.php');
        if ($subscriptionPath !== '' && strpos($sanitized, $subscriptionPath) === 0) {
            return getRoleDashboardPath($defaultRole);
        }

        return $sanitized;
    }
}

// Handle form submissions
if ($systemEnabled) {
    $db = getDB();
    if ($db) {
        try {
            $stmt = $db->prepare("
                SELECT pt.*, pm.name as payment_method_name, pm.provider
                FROM payment_transactions pt
                LEFT JOIN payment_methods pm ON pt.payment_method_id = pm.id
                WHERE pt.user_id = ? AND pt.status IN ('pending', 'processing')
                ORDER BY pt.created_at DESC
                LIMIT 1
            ");
            $stmt->execute([$user['id']]);
            $pendingTransfer = $stmt->fetch(PDO::FETCH_ASSOC) ?: null;
            if ($pendingTransfer) {
                $provider = $pendingTransfer['provider'] ?? '';
                $isBankTransfer = $provider === 'bank_transfer' || $provider === 'manual';
                if (!$isBankTransfer) {
                    $pendingTransfer = null;
                }
            }
            if ($pendingTransfer) {
                $stmt = $db->prepare("SELECT current_plan_id FROM users WHERE id = ?");
                $stmt->execute([$user['id']]);
                $currentPlanId = (int) ($stmt->fetchColumn() ?: 0);
                if ($currentPlanId > 0) {
                    $plan = getSubscriptionPlan($currentPlanId, false);
                    $pendingPlanName = $plan['name'] ?? null;
                }
            }
        } catch (Exception $e) {
            error_log("Subscription page: Error fetching pending transfer: " . $e->getMessage());
        }
    }
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Validate CSRF token first
    if (!isset($_POST['csrf_token']) || !validateCSRFToken($_POST['csrf_token'])) {
        $error = 'Security validation failed. Please refresh the page and try again.';
    } elseif (isset($_POST['action'])) {
        try {
            switch ($_POST['action']) {
                case 'select_plan':
                    $planId = (int) $_POST['plan_id'];

                    // Check if plan exists and is active
                    $plan = getSubscriptionPlan($planId, false);
                    if (!$plan || !$plan['is_active']) {
                        throw new Exception('Invalid subscription plan selected.');
                    }
                    $today = date('Y-m-d');
                    if (!empty($plan['start_date']) && $plan['start_date'] !== '0000-00-00' && $plan['start_date'] > $today) {
                        throw new Exception('This plan has not started yet.');
                    }
                    if (!empty($plan['end_date']) && $plan['end_date'] !== '0000-00-00' && $plan['end_date'] < $today) {
                        throw new Exception('This plan has expired.');
                    }

                    if (!$systemEnabled) {
                        throw new Exception('Subscription system is currently disabled.');
                    }

                    if ($pendingTransfer) {
                        throw new Exception('You already have a pending bank transfer. Please wait for admin confirmation.');
                    }

                    $planPrice = (float) ($plan['price'] ?? 0);
                    if ($planPrice <= 0) {
                        assignUserSubscription($user['id'], $planId, 'free_plan');
                        $redirectTarget = resolvePostSubscriptionRedirectTarget($user['role'] ?? 'student');
                        unset($_SESSION['redirect_after_activation']);

                        if ($redirectTarget !== null) {
                            header('Location: ' . $redirectTarget);
                            exit;
                        }

                        $message = 'Subscription activated successfully! You now have access to premium courses.';
                        break;
                    }

                    if (function_exists('hasActivePaymentMethods') && !hasActivePaymentMethods()) {
                        throw new Exception('No payment methods are currently available. Please contact support.');
                    }

                    $_SESSION['pending_subscription'] = [
                        'user_id' => $user['id'],
                        'plan_id' => $planId,
                        'email' => $user['email'] ?? '',
                        'username' => $user['username'] ?? ''
                    ];

                    header('Location: ../auth/payment.php?plan=' . $planId . '&user=' . $user['id']);
                    exit;
                    break;

                case 'cancel_pending_transaction':
                    if ($pendingTransfer) {
                        $stmt = $db->prepare("UPDATE payment_transactions SET status = 'cancelled', updated_at = NOW() WHERE id = ? AND user_id = ? AND status IN ('pending', 'processing')");
                        $stmt->execute([$pendingTransfer['id'], $user['id']]);
                        $pendingTransfer = null;
                        $message = 'Pending transaction cancelled. You can now select a new plan.';
                    }
                    break;

                case 'cancel_subscription':
                    // Use the cancelUserSubscription function instead of direct DB access
                    $subscriptionId = getUserSubscription($user['id']);
                    if ($subscriptionId) {
                        cancelUserSubscription($subscriptionId['id'], $user['id']);
                        $message = 'Subscription cancelled successfully.';
                    } else {
                        throw new Exception('No active subscription found to cancel.');
                    }
                    break;
            }
        } catch (Exception $e) {
            $error = function_exists('publicErrorMessage') ? publicErrorMessage($e, 'Unable to process subscription request. Please try again.') : 'Unable to process subscription request. Please try again.';
        }
    }
}

// Get user's current subscription and stats
$userSubscription = getUserSubscription($user['id']);
$subscriptionStats = getUserSubscriptionStats($user['id']);
$hasActiveSubscription = $userSubscription && $userSubscription['status'] === 'active' && strtotime($userSubscription['end_date']) >= strtotime(date('Y-m-d'));

// Get available plans
$plans = getSubscriptionPlans(true, true);

// Check for error messages from course access
if (isset($_GET['error'])) {
    switch ($_GET['error']) {
        case 'subscription_required':
            $error = '';
            break;
    }
}
?>

<?php
require_once '../includes/header.php';
?>

<style>
    .subscription-container {
        max-width: 1400px;
        margin: 0 auto;
        padding: 1.5rem;
    }

    .page-header {
        background: linear-gradient(135deg, #0F766E 0%, #0891B2 45%, #2563EB 100%);
        border-radius: 1.5rem;
        padding: 2rem;
        color: #fff;
        margin-bottom: 1.5rem;
        position: relative;
        overflow: hidden;
        box-shadow: 0 20px 40px rgba(15, 118, 110, 0.28);
    }

    .page-header::before {
        content: '';
        position: absolute;
        top: -50%;
        right: -15%;
        width: 360px;
        height: 360px;
        background: radial-gradient(circle, rgba(255, 255, 255, 0.16), transparent 70%);
        animation: float 8s infinite ease-in-out;
    }

    @keyframes float {

        0%,
        100% {
            transform: translateY(0);
        }

        50% {
            transform: translateY(-18px);
        }
    }

    .page-header h1 {
        font-size: 2rem;
        font-weight: 700;
        margin: 0;
        position: relative;
        z-index: 1;
    }

    .page-header p {
        margin-top: 0.5rem;
        opacity: 0.95;
        position: relative;
        z-index: 1;
    }

    .header-stats {
        display: flex;
        gap: 1rem;
        margin-top: 1.25rem;
        flex-wrap: wrap;
        position: relative;
        z-index: 1;
    }

    .header-stat {
        min-width: 140px;
        background: rgba(255, 255, 255, 0.18);
        border: 1px solid rgba(255, 255, 255, 0.22);
        border-radius: 0.9rem;
        backdrop-filter: blur(10px);
        padding: 0.8rem 1rem;
    }

    .header-stat-value {
        font-size: 1rem;
        font-weight: 700;
        line-height: 1.2;
    }

    .header-stat-label {
        font-size: 0.75rem;
        opacity: 0.9;
        margin-top: 0.2rem;
    }

    .alert {
        border-radius: 0.9rem;
        padding: 0.9rem 1rem;
        margin-bottom: 1rem;
        font-size: 0.95rem;
    }

    .alert-success {
        background: #ECFDF5;
        border: 1px solid #A7F3D0;
        color: #065F46;
    }

    .alert-error {
        background: #FEF2F2;
        border: 1px solid #FECACA;
        color: #991B1B;
    }

    .alert-warning {
        background: #FFFBEB;
        border: 1px solid #FDE68A;
        color: #92400E;
    }

    .alert-info {
        background: #EFF6FF;
        border: 1px solid #BFDBFE;
        color: #1E40AF;
    }

    .alert-action {
        margin-left: auto;
        white-space: nowrap;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        padding: 0.45rem 0.85rem;
        border-radius: 0.6rem;
        font-weight: 600;
        font-size: 0.83rem;
        background: #2563EB;
        color: #fff;
        text-decoration: none;
    }

    .subscription-card {
        background: #fff;
        border: 1px solid #E5E7EB;
        border-radius: 1rem;
        padding: 1.2rem;
        margin-bottom: 1rem;
    }

    .subscription-card-header {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 0.9rem;
        flex-wrap: wrap;
    }

    .eyebrow {
        font-size: 0.8rem;
        color: #64748B;
        margin-bottom: 0.2rem;
    }

    .plan-name {
        font-size: 1.5rem;
        font-weight: 700;
        color: #0F172A;
        line-height: 1.2;
    }

    .plan-end {
        margin-top: 0.15rem;
        font-size: 0.9rem;
        color: #475569;
    }

    .plans-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
        gap: 1rem;
        margin-top: 1rem;
    }

    .plan-card {
        background: #fff;
        border: 1px solid #E5E7EB;
        border-radius: 1rem;
        padding: 1.2rem;
        transition: all 0.25s ease;
        position: relative;
    }

    .plan-card:hover {
        transform: translateY(-3px);
        box-shadow: 0 12px 28px rgba(2, 132, 199, 0.14);
        border-color: #7DD3FC;
    }

    .plan-card.is-current {
        border-color: #34D399;
        box-shadow: 0 10px 24px rgba(16, 185, 129, 0.12);
    }

    .plan-card-head {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 0.6rem;
        margin-bottom: 0.35rem;
    }

    .plan-title {
        font-size: 1.55rem;
        font-weight: 800;
        color: #0F172A;
    }

    .plan-duration {
        font-size: 0.88rem;
        color: #64748B;
        margin-top: 0.2rem;
    }

    .plan-description {
        margin-top: 0.8rem;
        font-size: 0.95rem;
        color: #475569;
        min-height: 2.8rem;
    }

    .plan-limit {
        margin: 0.75rem 0 0.95rem;
        font-size: 0.8rem;
        color: #64748B;
    }

    .badge-current {
        font-size: 0.72rem;
        padding: 0.28rem 0.55rem;
        border-radius: 9999px;
        background: #DCFCE7;
        color: #166534;
        font-weight: 700;
    }

    .btn {
        width: 100%;
        border: none;
        border-radius: 0.7rem;
        padding: 0.68rem 0.9rem;
        font-weight: 600;
        font-size: 0.92rem;
        cursor: pointer;
        transition: all 0.22s ease;
    }

    .btn-primary {
        background: linear-gradient(135deg, #0EA5E9, #2563EB);
        color: #fff;
        box-shadow: 0 8px 20px rgba(37, 99, 235, 0.24);
    }

    .btn-primary:hover {
        transform: translateY(-1px);
        box-shadow: 0 12px 24px rgba(37, 99, 235, 0.3);
    }

    .btn-primary:disabled {
        opacity: 0.55;
        cursor: not-allowed;
        transform: none;
        box-shadow: none;
    }

    .btn-muted {
        background: #F1F5F9;
        color: #64748B;
        cursor: default;
    }

    .btn-outline-danger {
        width: auto;
        background: #fff;
        border: 1px solid #FCA5A5;
        color: #B91C1C;
        padding: 0.62rem 1rem;
    }

    .btn-outline-danger:hover {
        background: #FEF2F2;
    }

    [data-theme="dark"] .subscription-card,
    [data-theme="dark"] .plan-card {
        background: #1E293B;
        border-color: #334155;
        box-shadow: 0 10px 26px rgba(2, 6, 23, 0.28);
    }

    [data-theme="dark"] .eyebrow,
    [data-theme="dark"] .plan-duration,
    [data-theme="dark"] .plan-limit {
        color: #94A3B8;
    }

    [data-theme="dark"] .plan-name,
    [data-theme="dark"] .plan-title {
        color: #F1F5F9;
    }

    [data-theme="dark"] .plan-end,
    [data-theme="dark"] .plan-description,
    [data-theme="dark"] .plan-duration {
        color: #94A3B8;
    }

    [data-theme="dark"] .btn-muted {
        background: #334155;
        color: #CBD5E1;
    }

    [data-theme="dark"] .badge-current {
        background: rgba(16, 185, 129, 0.18);
        color: #86EFAC;
        border: 1px solid rgba(16, 185, 129, 0.45);
    }

    [data-theme="dark"] .btn-outline-danger {
        background: #1E293B;
        border-color: #DC2626;
        color: #FCA5A5;
    }

    [data-theme="dark"] .btn-outline-danger:hover {
        background: rgba(220, 38, 38, 0.16);
    }

    [data-theme="dark"] .alert-action {
        background: #1D4ED8;
        color: #fff;
    }

    @media (max-width: 768px) {
        .subscription-container {
            padding: 1rem;
        }

        .page-header {
            padding: 1.4rem;
        }

        .page-header h1 {
            font-size: 1.6rem;
        }

        .header-stat {
            min-width: 120px;
            padding: 0.65rem 0.85rem;
        }
    }
</style>

<div class="subscription-container">
    <div class="page-header">
        <h1><i class="fas fa-crown mr-3"></i>Subscription</h1>
        <p>Choose a plan to access paid courses and premium features.</p>

        <div class="header-stats">
            <div class="header-stat">
                <div class="header-stat-value">
                    <?php echo $hasActiveSubscription ? htmlspecialchars($userSubscription['plan_name'] ?? 'Active', ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') : 'No Active Plan'; ?>
                </div>
                <div class="header-stat-label">Current Plan</div>
            </div>
            <div class="header-stat">
                <div class="header-stat-value">
                    <?php
                    if ($hasActiveSubscription) {
                        echo 'Active';
                    } elseif ($pendingTransfer) {
                        echo 'Pending';
                    } else {
                        echo 'Not Active';
                    }
                    ?>
                </div>
                <div class="header-stat-label">Status</div>
            </div>
            <div class="header-stat">
                <div class="header-stat-value"><?php echo count($plans); ?></div>
                <div class="header-stat-label">Available Plans</div>
            </div>
        </div>
    </div>

    <?php if ($message): ?>
        <div class="alert alert-success">
            <?php echo htmlspecialchars($message, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8'); ?>
        </div>
    <?php endif; ?>

    <?php if ($error): ?>
        <div class="alert alert-error">
            <?php echo htmlspecialchars($error, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8'); ?>
        </div>
    <?php endif; ?>

    <?php if (isset($_GET['error']) && $_GET['error'] === 'subscription_required'): ?>
        <?php if ($hasActiveSubscription): ?>
            <div class="alert alert-warning">
                <?php if ($blockedCourseTitle !== ''): ?>
                    "<?php echo htmlspecialchars($blockedCourseTitle, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8'); ?>" needs a higher subscription level. Please upgrade below.
                <?php else: ?>
                    This course requires a higher subscription plan. Please upgrade below.
                <?php endif; ?>
            </div>
        <?php else: ?>
            <div class="alert alert-warning flex flex-wrap items-center gap-3">
                <div class="font-medium">
                    <?php if ($blockedCourseTitle !== ''): ?>
                        Choose a plan to unlock "<?php echo htmlspecialchars($blockedCourseTitle, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8'); ?>" and continue.
                    <?php else: ?>
                        Your account cannot be activated without an active plan. Choose a plan to continue.
                    <?php endif; ?>
                </div>
                <a href="#plans" class="alert-action">View Plans</a>
            </div>
        <?php endif; ?>
    <?php endif; ?>

    <?php if (!$systemEnabled): ?>
        <div class="alert alert-warning">
            Subscription system is disabled. All courses are free.
        </div>
    <?php endif; ?>

    <?php if ($pendingTransfer): ?>
        <div class="alert alert-info">
            <div class="font-semibold mb-1">Bank transfer pending confirmation</div>
            <div class="sm:flex sm:justify-between sm:items-center">
                <div class="text-sm">
                    We received your transfer request. Status:
                    <?php echo htmlspecialchars(ucfirst($pendingTransfer['status'])); ?>.
                    Amount: <?php echo htmlspecialchars($pendingTransfer['currency'], ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8'); ?>
                    <?php echo number_format($pendingTransfer['amount'], 2); ?>.
                    Method: <?php echo htmlspecialchars($pendingTransfer['payment_method_name'] ?? 'Bank Transfer', ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8'); ?>.
                    <?php if (!empty($pendingPlanName)): ?>
                        Plan: <?php echo htmlspecialchars($pendingPlanName, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8'); ?>.
                    <?php endif; ?>
                </div>
                <form method="POST" class="mt-2 sm:mt-0 ml-0 sm:ml-4">
                    <input type="hidden" name="csrf_token" value="<?php echo htmlspecialchars($csrf_token, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8'); ?>">
                    <input type="hidden" name="action" value="cancel_pending_transaction">
                    <button type="submit"
                        class="text-sm text-red-600 hover:text-red-800 underline font-medium bg-transparent border-0 p-0 cursor-pointer"
                        onclick="return confirm('Are you sure you want to cancel this pending request?');">
                        Cancel Request
                    </button>
                </form>
            </div>
        </div>
    <?php endif; ?>

    <?php if (!$userSubscription && (($user['subscription_status'] ?? '') === 'active')): ?>
        <div class="alert alert-warning">
            Your subscription is active but synchronization is still in progress. Please try again shortly or contact support.
        </div>
    <?php endif; ?>

    <?php if ($userSubscription && $userSubscription['status'] === 'active'): ?>
        <div class="alert alert-success">
            Subscription active. You can access premium courses.
        </div>
    <?php endif; ?>

    <?php if ($userSubscription && $userSubscription['status'] === 'active'): ?>
        <div class="subscription-card">
            <div class="subscription-card-header">
                <div>
                    <div class="eyebrow">Current Plan</div>
                    <div class="plan-name"><?php echo htmlspecialchars($userSubscription['plan_name'], ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8'); ?></div>
                    <div class="plan-end">Ends on <?php echo date('M j, Y', strtotime($userSubscription['end_date'])); ?>
                    </div>
                </div>
                <form method="POST">
                    <input type="hidden" name="csrf_token" value="<?php echo htmlspecialchars($csrf_token, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8'); ?>">
                    <input type="hidden" name="action" value="cancel_subscription">
                    <button type="submit" class="btn btn-outline-danger">
                        Cancel Subscription
                    </button>
                </form>
            </div>
        </div>
    <?php endif; ?>

    <?php if (!empty($plans)): ?>
        <div id="plans" class="plans-grid">
            <?php foreach ($plans as $plan): ?>
                <?php
                $isCurrent = $userSubscription && $userSubscription['status'] === 'active' && $userSubscription['plan_id'] == $plan['id'];
                $currency = function_exists('getDisplayCurrency') ? getDisplayCurrency($plan['currency'] ?? null) : ($plan['currency'] ?? 'SAR');
                $price = formatCurrency($plan['price'], $currency);
                $today = date('Y-m-d');
                $startsInFuture = !empty($plan['start_date']) && $plan['start_date'] > $today;
                ?>
                <div class="plan-card <?php echo $isCurrent ? 'is-current' : ''; ?>">
                    <div class="plan-card-head">
                        <h3 class="text-lg font-semibold"><?php echo htmlspecialchars($plan['name'], ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8'); ?></h3>
                        <?php if ($isCurrent): ?>
                            <span class="badge-current">Current</span>
                        <?php endif; ?>
                    </div>
                    <div class="plan-title"><?php echo $price; ?></div>
                    <div class="plan-duration"><?php echo $plan['duration_days']; ?> days</div>
                    <?php if ($startsInFuture): ?>
                        <div class="plan-duration">Starts on <?php echo date('M j, Y', strtotime($plan['start_date'])); ?></div>
                    <?php endif; ?>
                    <p class="plan-description"><?php echo htmlspecialchars($plan['description'], ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8'); ?></p>
                    <div class="plan-limit">
                        <?php
                        if (isset($plan['max_courses'])) {
                            $maxCourses = (int) $plan['max_courses'];
                            if ($maxCourses < 0) {
                                echo 'Unlimited enrollments';
                            } elseif ($maxCourses === 0) {
                                echo 'No new enrollments';
                            } else {
                                echo 'Enroll in up to ' . $maxCourses . ' courses';
                            }
                        }
                        ?>
                    </div>
                    <?php if ($isCurrent): ?>
                        <button class="btn btn-muted" disabled>Active</button>
                    <?php else: ?>
                        <form method="POST">
                            <input type="hidden" name="csrf_token" value="<?php echo htmlspecialchars($csrf_token, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8'); ?>">
                            <input type="hidden" name="action" value="select_plan">
                            <input type="hidden" name="plan_id" value="<?php echo $plan['id']; ?>">
                            <button type="submit" class="btn btn-primary" <?php echo (!$systemEnabled || $pendingTransfer || $startsInFuture) ? 'disabled' : ''; ?>>
                                <?php echo $startsInFuture ? 'Not Started' : 'Subscribe'; ?>
                            </button>
                        </form>
                    <?php endif; ?>
                </div>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
</div>

<?php
require_once '../includes/footer.php';
?>
