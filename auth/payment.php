<?php
/** @note PHP 8.4+ runtime target (EduBasic modernization) */
/**
 * Payment Processing Page
 * Handles subscription payments during registration
 */

require_once __DIR__ . '/../config/env.php';
require_once __DIR__ . '/../bootstrap.php';
require_once __DIR__ . '/../includes/email_functions.php';
require_once __DIR__ . '/../includes/subscription_functions.php';
$csrfToken = generateCSRFToken();

$isLoggedIn = SessionManager::isLoggedIn();
$pendingKey = $isLoggedIn ? 'pending_subscription' : 'pending_registration';

if (!isset($_SESSION[$pendingKey])) {
    if ($isLoggedIn) {
        header('Location: ../student/dashboard.php');
        exit;
    }
    header('Location: register.php');
    exit;
}

$pendingReg = $_SESSION[$pendingKey];
$userId = $pendingReg['user_id'] ?? ($_SESSION['user_id'] ?? null);
$planId = $pendingReg['plan_id'] ?? null;
$email = $pendingReg['email'] ?? '';
$username = $pendingReg['username'] ?? '';

if ($isLoggedIn) {
    $sessionUserId = (int) ($_SESSION['user_id'] ?? 0);
    if ($sessionUserId <= 0 || (int) $userId !== $sessionUserId) {
        error_log("Payment page blocked due to session user mismatch. session_user_id={$sessionUserId}, pending_user_id=" . (int) $userId);
        unset($_SESSION[$pendingKey]);
        header('Location: ../student/subscription.php');
        exit;
    }
}

$db = getDB();
if (!$db) {
    $error = 'Database connection unavailable. Please try again later.';
    error_log("Payment page: Database connection failed");
}
$error = $error ?? '';
$success = '';

if ($db && $userId && ($email === '' || $username === '')) {
    try {
        $stmt = $db->prepare("SELECT email, username, email_verified FROM users WHERE id = ?");
        $stmt->execute([$userId]);
        $userRow = $stmt->fetch(PDO::FETCH_ASSOC);
        if ($userRow) {
            $email = $email ?: ($userRow['email'] ?? '');
            $username = $username ?: ($userRow['username'] ?? '');
            if (empty($userRow['email_verified'])) {
                $_SESSION['verification_user_id'] = $userId;
                header('Location: verify_email.php');
                exit;
            }
        }
    } catch (Exception $e) {
        error_log("Payment page: Error fetching user details: " . $e->getMessage());
    }
}

// Get plan details
$selectedPlan = null;
if ($db && function_exists('getSubscriptionPlans')) {
    $plans = getSubscriptionPlans();
    foreach ($plans as $plan) {
        if ($plan['id'] == $planId) {
            $selectedPlan = $plan;
            break;
        }
    }
}

if (!$selectedPlan) {
    $error = $error ?: 'Invalid subscription plan.';
}

$promotionRedemption = null;
$promotionCodeLabel = '';
$paymentOriginalAmount = (float) ($selectedPlan['price'] ?? 0);
$paymentDiscountAmount = 0.0;
$paymentFinalAmount = $paymentOriginalAmount;
$paymentCurrency = strtoupper((string) ($selectedPlan['currency'] ?? 'SAR'));

if ($db && $selectedPlan && function_exists('cleanupExpiredPromotionReservations')) {
    cleanupExpiredPromotionReservations($db);

    $promotionRedemptionId = (int) ($pendingReg['promotion_redemption_id'] ?? 0);
    if ($promotionRedemptionId > 0 && function_exists('getPromotionRedemptionById')) {
        $promotionRedemption = getPromotionRedemptionById($db, $promotionRedemptionId);
        if (!$promotionRedemption) {
            $error = $error ?: 'Your saved discount code could not be loaded. Please restart registration or contact support.';
        } else {
            $redemptionStatus = strtolower(trim((string) ($promotionRedemption['status'] ?? 'reserved')));
            $redemptionPlanId = (int) ($promotionRedemption['plan_id'] ?? 0);
            $redemptionUserId = (int) ($promotionRedemption['user_id'] ?? 0);
            $redemptionPaymentId = (int) ($promotionRedemption['payment_transaction_id'] ?? 0);
            $reservationExpiresAt = $promotionRedemption['reservation_expires_at'] ?? null;

            if ($reservationExpiresAt && strtotime((string) $reservationExpiresAt) < time()) {
                releasePromotionRedemptionById($db, (int) ($promotionRedemption['id'] ?? 0), 'Promotion reservation expired before payment.');
                $promotionRedemption = null;
                $error = $error ?: 'Your reserved discount code expired before payment. Please register again.';
            } elseif ($redemptionPlanId > 0 && $redemptionPlanId !== (int) $planId) {
                $promotionRedemption = null;
                $error = $error ?: 'Your saved discount code does not match the selected plan.';
            } elseif ($redemptionUserId > 0 && (int) $userId > 0 && $redemptionUserId !== (int) $userId) {
                $promotionRedemption = null;
                $error = $error ?: 'Your saved discount code does not belong to this account.';
            } elseif ($redemptionStatus === 'released') {
                $promotionRedemption = null;
                $error = $error ?: 'This discount code is no longer available for this registration.';
            } elseif ($redemptionStatus === 'applied' && $redemptionPaymentId > 0) {
                unset($_SESSION[$pendingKey]);
                $promotionRedemption = null;
                $error = $error ?: 'A payment request for this registration was already submitted.';
            } else {
                $promotionCodeLabel = (string) (($promotionRedemption['code_snapshot'] ?? '') ?: ($promotionRedemption['code'] ?? ''));
                $paymentOriginalAmount = (float) ($promotionRedemption['original_amount'] ?? $paymentOriginalAmount);
                $paymentDiscountAmount = (float) ($promotionRedemption['discount_amount'] ?? 0);
                $paymentFinalAmount = max(0, (float) ($promotionRedemption['final_amount'] ?? $paymentOriginalAmount));
                $paymentCurrency = strtoupper((string) ($promotionRedemption['currency'] ?? $paymentCurrency));
            }
        }
    }
}

// Get active payment methods
$paymentMethods = [];
if ($db) {
    try {
        $stmt = $db->prepare("SELECT * FROM payment_methods WHERE is_active = 1 ORDER BY sort_order");
        $stmt->execute();
        $paymentMethods = $stmt->fetchAll(PDO::FETCH_ASSOC);
    } catch (Exception $e) {
        error_log("Payment page: Error fetching payment methods: " . $e->getMessage());
        $paymentMethods = [];
    }
}
$manualReviewOnly = !empty($paymentMethods);
foreach ($paymentMethods as $method) {
    $provider = strtolower((string) ($method['provider'] ?? ''));
    if (in_array($provider, ['stripe', 'paypal'], true)) {
        $manualReviewOnly = false;
        break;
    }
}
if ($selectedPlan) {
    if ($paymentFinalAmount > 0 && empty($paymentMethods)) {
        $error = $error ?: 'Payment methods are currently unavailable. Please contact support.';
    }
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['payment_method'])) {
    // Rate limiting on payment submissions - 3 per 10 minutes
    $clientIP = function_exists('getClientIP') ? getClientIP() : ($_SERVER['REMOTE_ADDR'] ?? 'unknown');
    $rateKey = 'payment_' . md5($clientIP . '_' . ($userId ?? ''));
    if (function_exists('checkRateLimit') && !checkRateLimit($rateKey, 3, 600)) {
        $error = 'Too many payment submissions. Please try again in 10 minutes.';
    }
    // CSRF protection
    elseif (!isset($_POST['csrf_token']) || !validateCSRFToken($_POST['csrf_token'])) {
        $error = 'Security validation failed. Please refresh the page and try again.';
    } elseif (!$db) {
        $error = 'Database connection unavailable. Please try again later.';
    } elseif (!$selectedPlan) {
        $error = 'Invalid subscription plan selected.';
    } elseif (empty($paymentMethods)) {
        $error = 'Payment methods are currently unavailable. Please contact support.';
    } else {
        if ($paymentFinalAmount <= 0) {
            $error = 'This registration no longer requires payment.';
        } elseif (!$promotionRedemption) {
            // Re-verify plan price at submission time to prevent stale pricing when no reserved discount is attached.
            $stmt = $db->prepare("SELECT price FROM subscription_plans WHERE id = ? AND is_active = 1");
            $stmt->execute([$selectedPlan['id']]);
            $currentPrice = $stmt->fetchColumn();
            if ($currentPrice === false || (float) $currentPrice !== (float) $selectedPlan['price']) {
                $error = 'Plan pricing has changed. Please refresh the page and try again.';
                $selectedPlan['price'] = $currentPrice;
            }
        }
    }

    if (empty($error)) {
        // Process payment (simplified - in real implementation, this would integrate with payment gateways)
        $paymentMethodId = (int) $_POST['payment_method'];

        try {
            // Validate payment method
            $stmt = $db->prepare("SELECT * FROM payment_methods WHERE id = ? AND is_active = 1");
            $stmt->execute([$paymentMethodId]);
            $paymentMethod = $stmt->fetch(PDO::FETCH_ASSOC);

            if (!$paymentMethod) {
                throw new Exception('Invalid payment method selected.');
            }

            $transactionId = 'TXN_' . date('YmdHis') . '_' . bin2hex(random_bytes(4));
            $provider = $paymentMethod['provider'] ?? '';
            // Critical Fix: Use Plan Currency for Transaction Record to avoid mismatch
            // The payment method currency is only for gateway processing, but the record must match the plan.
            $currency = $paymentCurrency ?: ($selectedPlan['currency'] ?? 'SAR');
            $gatewayCurrency = $paymentMethod['currency'] ?? 'SAR'; // Keep for gateway logic if needed later

            $isBankTransfer = $provider === 'bank_transfer' || $provider === 'manual';
            $displayCurrency = function_exists('getDisplayCurrency') ? getDisplayCurrency($currency) : $currency;
            $formattedAmount = formatCurrency($paymentFinalAmount, $displayCurrency);
            $paymentDataPayload = [
                'gateway_currency' => $gatewayCurrency,
                'original_amount' => round((float) $paymentOriginalAmount, 2),
                'discount_amount' => round((float) $paymentDiscountAmount, 2),
                'final_amount' => round((float) $paymentFinalAmount, 2),
            ];
            if ($promotionRedemption) {
                $paymentDataPayload['promotion_redemption_id'] = (int) ($promotionRedemption['id'] ?? 0);
                $paymentDataPayload['promotion_code_id'] = (int) ($promotionRedemption['promotion_code_id'] ?? 0);
                $paymentDataPayload['promotion_code'] = (string) ($promotionCodeLabel ?: ($promotionRedemption['code'] ?? ''));
            }
            $paymentDescription = "Subscription to " . ($selectedPlan['name'] ?? 'Unknown Plan');
            if (!empty($paymentDataPayload['promotion_code'])) {
                $paymentDescription .= " (Promo " . $paymentDataPayload['promotion_code'] . ")";
            }

            $db->beginTransaction();

            if ($isBankTransfer) {
                $stmt = $db->prepare("
                    INSERT INTO payment_transactions (user_id, payment_method_id, plan_id, amount, currency, transaction_id, status, description, payment_data, created_at)
                    VALUES (?, ?, ?, ?, ?, ?, 'pending', ?, ?, NOW())
                ");
                $stmt->execute([
                    $userId,
                    $paymentMethodId,
                    $selectedPlan['id'],
                    $paymentFinalAmount,
                    $currency,
                    $transactionId,
                    $paymentDescription,
                    json_encode($paymentDataPayload, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES)
                ]);
                $paymentTransactionId = (int) $db->lastInsertId();

                if ($promotionRedemption) {
                    markPromotionRedemptionApplied(
                        $db,
                        (int) ($promotionRedemption['id'] ?? 0),
                        (int) $userId,
                        $paymentTransactionId,
                        'Payment request submitted.'
                    );
                }
                $db->commit();
                unset($_SESSION[$pendingKey]);

                $success = $isLoggedIn
                    ? 'Bank transfer request received. Your subscription will be activated after admin verification.'
                    : 'Bank transfer request received. Your account will be activated after admin verification.';
                if (function_exists('sendEmail')) {
                    try {
                        if (!empty($email)) {
                            $subject = 'Bank transfer received';
                            $body = "<p>We received your bank transfer request.</p>
                                <p><strong>Plan:</strong> " . htmlspecialchars($selectedPlan['name'] ?? 'Subscription') . "</p>
                                <p><strong>Amount:</strong> " . htmlspecialchars($formattedAmount) . "</p>
                                " . (!empty($paymentDataPayload['promotion_code']) ? "<p><strong>Code:</strong> " . htmlspecialchars($paymentDataPayload['promotion_code']) . "</p>" : '') . "
                                <p>We will confirm your payment as soon as possible.</p>";
                            $message = function_exists('buildEmailLayout')
                                ? buildEmailLayout('Bank Transfer Received', "Hello {$username}", $body, '', '', '#2563eb', 'Bank transfer received')
                                : $body;
                            sendEmail($email, $subject, $message);
                        }

                        $adminEmail = getSystemSetting('admin_email', '');
                        if (empty($adminEmail)) {
                            $adminEmail = getSystemSetting('support_email', '');
                        }
                        if (!empty($adminEmail)) {
                            $subject = 'New bank transfer request';
                            $adminBody = "<p>A student submitted a bank transfer request.</p>
                                <p><strong>Student:</strong> " . htmlspecialchars($username ?: 'Student') . " (" . htmlspecialchars($email ?: 'N/A') . ")</p>
                                <p><strong>Plan:</strong> " . htmlspecialchars($selectedPlan['name'] ?? 'Subscription') . "</p>
                                <p><strong>Amount:</strong> " . htmlspecialchars($currency) . " " . number_format($paymentFinalAmount, 2) . "</p>
                                " . (!empty($paymentDataPayload['promotion_code']) ? "<p><strong>Code:</strong> " . htmlspecialchars($paymentDataPayload['promotion_code']) . "</p>" : '') . "
                                <p><strong>Transaction ID:</strong> " . htmlspecialchars($transactionId) . "</p>";
                            $message = function_exists('buildEmailLayout')
                                ? buildEmailLayout('Bank Transfer Request', 'Admin Notification', $adminBody, '', '', '#f59e0b', 'New bank transfer request')
                                : $adminBody;
                            sendEmail($adminEmail, $subject, $message);
                        }
                    } catch (Exception $notificationError) {
                        error_log("Payment notification error for user $userId: " . $notificationError->getMessage());
                    }
                }
            } else {
                $stmt = $db->prepare("
                    INSERT INTO payment_transactions (user_id, payment_method_id, plan_id, amount, currency, transaction_id, status, description, payment_data, created_at)
                    VALUES (?, ?, ?, ?, ?, ?, 'pending', ?, ?, NOW())
                ");
                $stmt->execute([
                    $userId,
                    $paymentMethodId,
                    $selectedPlan['id'],
                    $paymentFinalAmount,
                    $currency,
                    $transactionId,
                    $paymentDescription,
                    json_encode($paymentDataPayload, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES)
                ]);
                $paymentTransactionId = (int) $db->lastInsertId();

                if ($promotionRedemption) {
                    markPromotionRedemptionApplied(
                        $db,
                        (int) ($promotionRedemption['id'] ?? 0),
                        (int) $userId,
                        $paymentTransactionId,
                        'Payment request submitted.'
                    );
                }
                $db->commit();
                unset($_SESSION[$pendingKey]);

                if (function_exists('sendEmail')) {
                    try {
                        if (!empty($email)) {
                            $emailSubject = 'Payment received - Pending review';
                            $body = "<p>Your payment was received and is pending review.</p>
                                <p><strong>Plan:</strong> " . htmlspecialchars($selectedPlan['name'] ?? 'Unknown Plan') . "</p>
                                <p><strong>Amount:</strong> " . htmlspecialchars($formattedAmount) . "</p>
                                " . (!empty($paymentDataPayload['promotion_code']) ? "<p><strong>Code:</strong> " . htmlspecialchars($paymentDataPayload['promotion_code']) . "</p>" : '') . "
                                <p><strong>Transaction ID:</strong> {$transactionId}</p>
                                <p><strong>Duration:</strong> {$selectedPlan['duration_days']} days</p>
                                <p>You will be notified once your access is approved.</p>";
                            $emailMessage = function_exists('buildEmailLayout')
                                ? buildEmailLayout('Payment Received', "Hello {$username}", $body, '', '', '#2563eb', 'Payment received')
                                : $body;
                            sendEmail($email, $emailSubject, $emailMessage);
                        }

                        $adminEmail = getSystemSetting('admin_email', '');
                        if (empty($adminEmail)) {
                            $adminEmail = getSystemSetting('support_email', '');
                        }
                        if (!empty($adminEmail)) {
                            $subject = 'Payment received - approval required';
                            $adminBody = "<p>Payment received and requires admin approval.</p>
                                <p><strong>Student:</strong> " . htmlspecialchars($username ?: 'Student') . " (" . htmlspecialchars($email ?: 'N/A') . ")</p>
                                <p><strong>Plan:</strong> " . htmlspecialchars($selectedPlan['name'] ?? 'Subscription') . "</p>
                                <p><strong>Amount:</strong> " . htmlspecialchars($currency) . " " . number_format($paymentFinalAmount, 2) . "</p>
                                " . (!empty($paymentDataPayload['promotion_code']) ? "<p><strong>Code:</strong> " . htmlspecialchars($paymentDataPayload['promotion_code']) . "</p>" : '') . "
                                <p><strong>Transaction ID:</strong> " . htmlspecialchars($transactionId) . "</p>";
                            $message = function_exists('buildEmailLayout')
                                ? buildEmailLayout('Payment Received', 'Admin Notification', $adminBody, '', '', '#0ea5e9', 'Payment received')
                                : $adminBody;
                            sendEmail($adminEmail, $subject, $message);
                        }
                    } catch (Exception $notificationError) {
                        error_log("Payment notification error for user $userId: " . $notificationError->getMessage());
                    }
                }

                $success = $isLoggedIn
                    ? 'Payment received. Your subscription awaits admin approval.'
                    : 'Payment received. Your account awaits admin approval.';
            }

        } catch (Exception $e) {
            if ($db && $db->inTransaction()) {
                $db->rollBack();
            }
            error_log("Payment processing error for user $userId: " . $e->getMessage());
            $error = 'Payment failed. Please try again or contact support.';
        }
    }
}

$pageTitle = 'Complete Your Subscription';
require_once '../includes/header.php';
?>

<div class="min-h-screen flex items-center justify-center p-4">
    <div class="register-card rounded-2xl shadow-xl w-full max-w-2xl p-8">
	        <div class="text-center mb-8">
	            <div
	                class="mx-auto bg-green-100 text-green-600 w-16 h-16 rounded-full flex items-center justify-center mb-4">
	                <i class="fas fa-credit-card text-2xl"></i>
	            </div>
	            <h1 class="text-3xl font-bold text-gray-800">Complete Your Subscription</h1>
	            <p class="text-gray-600 mt-2">
                    <?php echo $manualReviewOnly ? 'Submit your payment request for manual review' : 'Secure payment processing'; ?>
                </p>
	        </div>

        <?php if ($error): ?>
            <div class="bg-red-50 text-red-700 p-3 rounded-lg mb-6">
                <div class="flex items-center">
                    <i class="fas fa-exclamation-circle mr-2"></i>
                    <span><?php echo htmlspecialchars($error); ?></span>
                </div>
            </div>
        <?php endif; ?>

        <?php if ($success): ?>
            <div class="bg-green-50 text-green-700 p-3 rounded-lg mb-6">
                <div class="flex items-center">
                    <i class="fas fa-check-circle mr-2"></i>
                    <span><?php echo htmlspecialchars($success); ?></span>
                </div>
                <div class="mt-3">
                    <a href="<?php echo $isLoggedIn ? '../student/dashboard.php' : 'login.php'; ?>"
                        class="inline-flex items-center px-4 py-2 bg-blue-600 text-white rounded-md hover:bg-blue-700 transition">
                        <i class="fas fa-sign-in-alt mr-2"></i>
                        <?php echo $isLoggedIn ? 'Back to Dashboard' : 'Login Now'; ?>
                    </a>
                </div>
            </div>
	        <?php elseif ($selectedPlan && empty($success)): ?>

                <?php if ($manualReviewOnly): ?>
                    <div class="bg-amber-50 border border-amber-200 rounded-lg p-4 mb-6">
                        <div class="flex items-start">
                            <i class="fas fa-clock text-amber-500 mt-0.5 mr-3"></i>
                            <div>
                                <h4 class="text-sm font-medium text-amber-800">Manual review flow</h4>
                                <p class="text-sm text-amber-700 mt-1">
                                    Your request will be saved first, then an administrator will review the payment and activate access.
                                </p>
                            </div>
                        </div>
                    </div>
                <?php endif; ?>

	            <!-- Subscription Summary -->
	            <div class="bg-blue-50 border border-blue-200 rounded-lg p-6 mb-6">
                <h3 class="text-lg font-semibold text-blue-800 mb-4">Subscription Summary</h3>
                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <p class="text-sm text-blue-600">Plan</p>
                        <p class="font-semibold text-blue-800">
                            <?php echo htmlspecialchars($selectedPlan['name'] ?? 'Unknown Plan'); ?>
                        </p>
                    </div>
                    <div>
                        <p class="text-sm text-blue-600">Amount</p>
                        <p class="font-semibold text-blue-800">
                            <?php
                            $displayCurrency = function_exists('getDisplayCurrency') ? getDisplayCurrency($paymentCurrency ?: ($selectedPlan['currency'] ?? null)) : ($paymentCurrency ?: ($selectedPlan['currency'] ?? 'SAR'));
                            echo formatCurrency($paymentFinalAmount, $displayCurrency);
                            ?>
                        </p>
                    </div>
                    <div>
                        <p class="text-sm text-blue-600">Duration</p>
                        <p class="font-semibold text-blue-800"><?php echo $selectedPlan['duration_days']; ?> days</p>
                    </div>
                    <div>
                        <p class="text-sm text-blue-600">Enrollment Limit</p>
                        <p class="font-semibold text-blue-800">
                            <?php
                            if (isset($selectedPlan['max_courses']) && $selectedPlan['max_courses'] !== null) {
                                $maxCourses = (int) $selectedPlan['max_courses'];
                                if ($maxCourses < 0) {
                                    echo 'Unlimited enrollments';
                                } elseif ($maxCourses === 0) {
                                    echo 'No new enrollments';
                                } else {
                                    echo 'Enroll in up to ' . $maxCourses . ' courses';
                                }
                            } else {
                                echo 'Unlimited enrollments';
                            }
                            ?>
                        </p>
                    </div>
                </div>
                <?php if ($promotionRedemption && $paymentDiscountAmount > 0): ?>
                    <div class="mt-4 pt-4 border-t border-blue-200 grid grid-cols-1 md:grid-cols-3 gap-3">
                        <div>
                            <p class="text-sm text-blue-600">Original Price</p>
                            <p class="font-semibold text-blue-800"><?php echo formatCurrency($paymentOriginalAmount, $displayCurrency); ?></p>
                        </div>
                        <div>
                            <p class="text-sm text-blue-600">Code</p>
                            <p class="font-semibold text-blue-800"><?php echo htmlspecialchars($promotionCodeLabel); ?></p>
                        </div>
                        <div>
                            <p class="text-sm text-blue-600">Discount</p>
                            <p class="font-semibold text-emerald-700">-<?php echo formatCurrency($paymentDiscountAmount, $displayCurrency); ?></p>
                        </div>
                    </div>
                <?php endif; ?>
            </div>

            <!-- Payment Method Selection -->
            <form method="POST" autocomplete="off">
                <input type="hidden" name="csrf_token" value="<?php echo htmlspecialchars($csrfToken); ?>">

                <div class="mb-6">
                    <h3 class="text-lg font-semibold text-gray-800 mb-4">Select Payment Method</h3>

                    <?php if (empty($paymentMethods)): ?>
                        <div class="bg-red-50 border border-red-200 rounded-lg p-4">
                            <div class="flex items-center">
                                <i class="fas fa-exclamation-triangle text-red-500 mr-3"></i>
                                <div>
                                    <h4 class="text-sm font-medium text-red-800">No Payment Methods Available</h4>
                                    <p class="text-sm text-red-700">Please contact support for assistance with your
                                        subscription.</p>
                                </div>
                            </div>
                        </div>
                    <?php else: ?>
                        <div class="space-y-3">
                            <?php foreach ($paymentMethods as $method): ?>
                                <?php
                                $provider = $method['provider'] ?? ($method['gateway'] ?? 'other');
                                $providerConfig = [];
                                if (!empty($method['provider_config'])) {
                                    $decodedConfig = json_decode($method['provider_config'], true);
                                    if (is_array($decodedConfig)) {
                                        $providerConfig = $decodedConfig;
                                    }
                                }
                                $isBankTransfer = $provider === 'bank_transfer' || $provider === 'manual';
                                $detailsId = 'bank_transfer_' . $method['id'];
                                ?>
                                <label
                                    class="flex items-start p-4 border border-gray-200 rounded-lg cursor-pointer hover:border-blue-300 hover:bg-blue-50 transition">
                                    <input type="radio" name="payment_method" value="<?php echo $method['id']; ?>"
                                        data-bank-transfer="<?php echo $isBankTransfer ? '1' : '0'; ?>"
                                        data-details-id="<?php echo $detailsId; ?>"
                                        class="h-4 w-4 text-blue-600 focus:ring-blue-500 border-gray-300 mt-1" required>
                                    <div class="ml-4 flex-1">
                                        <div class="flex items-center justify-between">
                                            <div class="font-medium text-gray-900"><?php echo htmlspecialchars($method['name']); ?>
                                            </div>
                                            <div class="text-sm text-gray-500"><?php echo htmlspecialchars(strtoupper((string) $method['currency']), ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8'); ?></div>
                                        </div>
                                        <?php if ($method['description']): ?>
                                            <div class="text-sm text-gray-600 mt-1">
                                                <?php echo htmlspecialchars($method['description']); ?>
                                            </div>
                                        <?php endif; ?>
                                        <?php if ($method['processing_fee'] > 0): ?>
                                            <div class="text-xs text-orange-600 mt-1">Processing fee:
                                                <?php echo $method['processing_fee']; ?>%
                                            </div>
                                        <?php endif; ?>
                                        <?php if ($isBankTransfer): ?>
                                            <div id="<?php echo $detailsId; ?>" class="mt-3 text-sm text-gray-700 hidden">
                                                <?php if (!empty($providerConfig)): ?>
                                                    <div class="grid grid-cols-1 md:grid-cols-2 gap-2">
                                                        <?php if (!empty($providerConfig['bank_name'])): ?>
                                                            <div><span class="font-medium">Bank:</span>
                                                                <?php echo htmlspecialchars($providerConfig['bank_name']); ?></div>
                                                        <?php endif; ?>
                                                        <?php if (!empty($providerConfig['account_name'])): ?>
                                                            <div><span class="font-medium">Account Name:</span>
                                                                <?php echo htmlspecialchars($providerConfig['account_name']); ?></div>
                                                        <?php endif; ?>
                                                        <?php if (!empty($providerConfig['account_number'])): ?>
                                                            <div><span class="font-medium">Account Number:</span>
                                                                <?php echo htmlspecialchars($providerConfig['account_number']); ?></div>
                                                        <?php endif; ?>
                                                        <?php if (!empty($providerConfig['iban'])): ?>
                                                            <div><span class="font-medium">IBAN:</span>
                                                                <?php echo htmlspecialchars($providerConfig['iban']); ?></div>
                                                        <?php endif; ?>
                                                        <?php if (!empty($providerConfig['swift'])): ?>
                                                            <div><span class="font-medium">SWIFT:</span>
                                                                <?php echo htmlspecialchars($providerConfig['swift']); ?></div>
                                                        <?php endif; ?>
                                                    </div>
                                                    <?php if (!empty($providerConfig['instructions'])): ?>
                                                        <div class="mt-2"><?php echo htmlspecialchars($providerConfig['instructions']); ?></div>
                                                    <?php endif; ?>
                                                <?php else: ?>
                                                    <div>Bank transfer details will be provided by admin.</div>
                                                <?php endif; ?>
                                            </div>
                                        <?php endif; ?>
                                    </div>
                                    <div class="ml-4">
                                        <?php
                                        $iconClass = 'fas fa-credit-card';
                                        switch ($provider) {
                                            case 'paypal':
                                                $iconClass = 'fab fa-paypal';
                                                break;
                                            case 'stripe':
                                                $iconClass = 'fab fa-stripe-s';
                                                break;
                                            case 'bank_transfer':
                                            case 'manual':
                                                $iconClass = 'fas fa-university';
                                                break;
                                        }
                                        ?>
                                        <i class="<?php echo $iconClass; ?> text-2xl text-gray-400"></i>
                                    </div>
                                </label>
                            <?php endforeach; ?>
                        </div>
                    <?php endif; ?>
                </div>

	                <?php if (!empty($paymentMethods)): ?>
	                    <button type="submit" id="paymentSubmitButton"
	                        data-default-label="<?php echo htmlspecialchars(($manualReviewOnly ? 'Submit Payment Request' : 'Complete Payment') . ' - ' . formatCurrency($paymentFinalAmount, $paymentCurrency ?: ($selectedPlan['currency'] ?? 'SAR'))); ?>"
	                        class="w-full bg-green-600 hover:bg-green-700 text-white font-semibold py-3 px-4 rounded-lg transition duration-300 flex items-center justify-center">
	                        <i class="fas fa-credit-card mr-2"></i>
	                        <span id="paymentSubmitLabel"><?php echo $manualReviewOnly ? 'Submit Payment Request -' : 'Complete Payment -'; ?>
	                            <?php echo formatCurrency($paymentFinalAmount, $paymentCurrency ?: ($selectedPlan['currency'] ?? 'SAR')); ?></span>
	                    </button>
                <?php endif; ?>
            </form>

            <div class="mt-6 text-center">
                <p class="text-sm text-gray-600">
                    <a href="register.php" class="text-blue-600 hover:text-blue-800">← Back to Registration</a>
                </p>
            </div>

        <?php endif; ?>
    </div>
</div>
<script nonce="<?php echo function_exists('cspNonceAttr') ? cspNonceAttr() : ''; ?>">
    const paymentMethodInputs = document.querySelectorAll('input[name="payment_method"]');
    const submitLabel = document.getElementById('paymentSubmitLabel');
    const defaultLabel = document.getElementById('paymentSubmitButton')?.getAttribute('data-default-label') || '';

    function updateBankTransferDetails() {
        document.querySelectorAll('[id^="bank_transfer_"]').forEach(el => el.classList.add('hidden'));
        let isBankTransfer = false;
        paymentMethodInputs.forEach(input => {
            if (input.checked) {
                isBankTransfer = input.dataset.bankTransfer === '1';
                const detailsId = input.dataset.detailsId;
                if (detailsId) {
                    const details = document.getElementById(detailsId);
                    if (details) {
                        details.classList.remove('hidden');
                    }
                }
            }
        });
        if (submitLabel) {
            submitLabel.textContent = isBankTransfer ? 'Transfer Sent' : defaultLabel;
        }
    }

    paymentMethodInputs.forEach(input => {
        input.addEventListener('change', updateBankTransferDetails);
    });
</script>

<?php require_once '../includes/footer.php'; ?>
