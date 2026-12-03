<?php
/** @note PHP 8.4+ runtime target (EduBasic modernization) */
/**
 * Post-login beta acknowledgement gate.
 * This page records a per-user acknowledgement before allowing dashboard access.
 */

require_once __DIR__ . '/../bootstrap.php';

function resolveAcknowledgementNextTarget($role)
{
    $defaultTarget = function_exists('getRoleDashboardPath')
        ? getRoleDashboardPath($role)
        : '../student/dashboard.php';

    if (function_exists('getAuthNextTarget')) {
        return getAuthNextTarget($defaultTarget, false, [
            $_SESSION['beta_ack_redirect_after'] ?? null
        ]) ?? $defaultTarget;
    }

    return $defaultTarget;
}

function formatAcknowledgementDestinationLabel($target, $role)
{
    $target = (string) $target;
    $path = parse_url($target, PHP_URL_PATH) ?: $target;
    $normalized = trim(strtolower($path), '/');

    $roleDashboard = trim(strtolower((string) (function_exists('getRoleDashboardPath')
        ? getRoleDashboardPath($role)
        : '../student/dashboard.php')), '/');

    if ($normalized === $roleDashboard || str_ends_with($normalized, '/dashboard.php') || str_ends_with($normalized, '/dashboard')) {
        return 'Dashboard';
    }

    $labelMap = [
        'student/courses.php' => 'My Courses',
        'student/courses' => 'My Courses',
        'student/profile.php' => 'Profile',
        'student/profile' => 'Profile',
        'student/subscription.php' => 'Subscription',
        'student/subscription' => 'Subscription',
        'student/my_assessments.php' => 'Assessments',
        'student/my_assessments' => 'Assessments',
        'student/notifications.php' => 'Notifications',
        'student/notifications' => 'Notifications',
        'admin/dashboard.php' => 'Admin Dashboard',
        'admin/dashboard' => 'Admin Dashboard',
        'instructor/dashboard.php' => 'Instructor Dashboard',
        'instructor/dashboard' => 'Instructor Dashboard',
        'mentor/dashboard.php' => 'Mentor Dashboard',
        'mentor/dashboard' => 'Mentor Dashboard',
        'supervisor/dashboard.php' => 'Supervisor Dashboard',
        'supervisor/dashboard' => 'Supervisor Dashboard',
    ];

    foreach ($labelMap as $pattern => $label) {
        if ($normalized === trim(strtolower($pattern), '/')) {
            return $label;
        }
    }

    if (str_contains($normalized, '/courses/') || str_contains($normalized, '/course/')) {
        return 'your course';
    }

    return 'the next page';
}

if (!SessionManager::isLoggedIn()) {
    $loginRedirect = function_exists('buildAuthUrlWithNext')
        ? buildAuthUrlWithNext('login.php', resolveAcknowledgementNextTarget('student'))
        : 'login.php';
    header('Location: ' . $loginRedirect);
    exit;
}

requireVerifiedActiveAccount();

$user = getCurrentUser();
if (!$user || empty($user['id'])) {
    $loginRedirect = function_exists('buildAuthUrlWithNext')
        ? buildAuthUrlWithNext('login.php', resolveAcknowledgementNextTarget('student'))
        : 'login.php';
    header('Location: ' . $loginRedirect);
    exit;
}

$role = (string) ($user['role'] ?? 'student');
$nextTarget = resolveAcknowledgementNextTarget($role);
$nextTargetLabel = formatAcknowledgementDestinationLabel($nextTarget, $role);
if (function_exists('rememberAuthNextTarget')) {
    rememberAuthNextTarget($nextTarget);
}
$_SESSION['beta_ack_redirect_after'] = $nextTarget;

if (!isBetaAcknowledgementRequired()) {
    unset($_SESSION['beta_ack_redirect_after']);
    if (function_exists('forgetAuthNextTarget')) {
        forgetAuthNextTarget();
    }
    header('Location: ' . $nextTarget);
    exit;
}

if (hasUserAcknowledgedBetaNotice((int) $user['id'])) {
    unset($_SESSION['beta_ack_redirect_after']);
    if (function_exists('forgetAuthNextTarget')) {
        forgetAuthNextTarget();
    }
    header('Location: ' . $nextTarget);
    exit;
}

if (!isset($_SESSION['csrf_token']) || empty($_SESSION['csrf_token'])) {
    generateCSRFToken();
}
$csrfToken = (string) ($_SESSION['csrf_token'] ?? '');

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!isset($_POST['csrf_token']) || !validateCSRFToken($_POST['csrf_token'])) {
        $error = 'Security validation failed. Please refresh and try again.';
    } elseif (($_POST['acknowledge'] ?? '') !== '1') {
        $error = 'Please confirm acknowledgement to continue.';
    } else {
        if (recordUserBetaAcknowledgement((int) $user['id'])) {
            $target = resolveAcknowledgementNextTarget($role);
            unset($_SESSION['beta_ack_redirect_after']);
            if (function_exists('forgetAuthNextTarget')) {
                forgetAuthNextTarget();
            }
            header('Location: ' . $target);
            exit;
        }
        $error = 'Unable to record acknowledgement. Please try again.';
    }
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo htmlspecialchars(getAppPageTitle('Acknowledgement Required'), ENT_QUOTES); ?></title>
    <?php if (function_exists('renderFaviconTags')) { renderFaviconTags(); } ?>

    <link rel="stylesheet" href="<?php echo htmlspecialchars(asset_relative_url('assets/css/site-fonts.css', '../'), ENT_QUOTES); ?>">
    <link rel="stylesheet" href="<?php echo htmlspecialchars(asset_relative_url('assets/vendor/fontawesome/css/all.min.css', '../'), ENT_QUOTES); ?>">
    <link rel="stylesheet" href="<?php echo htmlspecialchars(asset_relative_url('assets/css/tailwind-public.css', '../'), ENT_QUOTES); ?>">
    <style>
        body {
            font-family: 'Inter', sans-serif;
            background:
                radial-gradient(1200px 520px at 14% -10%, rgba(16, 185, 129, 0.22), transparent 60%),
                radial-gradient(900px 420px at 86% 110%, rgba(59, 130, 246, 0.14), transparent 60%),
                linear-gradient(135deg, #07111e, #0f172a 52%, #13233c);
        }
    </style>
</head>

<body class="min-h-screen flex items-center justify-center p-4 text-slate-100">
    <div class="w-full max-w-xl flex flex-col gap-4">
    <div data-announcement-slot="auth_banner" data-announcement-limit="2"></div>
    <div class="w-full max-w-xl rounded-[2rem] border border-slate-700/50 bg-slate-950/82 p-8 shadow-[0_32px_80px_rgba(2,6,23,0.45)] backdrop-blur-xl">
        <div class="mx-auto mb-5 inline-flex items-center gap-2 rounded-full border border-emerald-400/25 bg-emerald-400/10 px-4 py-2 text-xs font-bold uppercase tracking-[0.18em] text-emerald-200">
            <i class="fas fa-shield-heart"></i>
            Safety acknowledgement
        </div>

        <div class="w-16 h-16 mx-auto mb-5 rounded-full bg-gradient-to-br from-emerald-500/20 via-teal-500/20 to-blue-500/20 border border-emerald-400/25 flex items-center justify-center">
            <span class="text-2xl text-emerald-100"><i class="fas fa-hand-holding-heart"></i></span>
        </div>

        <h1 class="text-2xl md:text-3xl font-extrabold text-center mb-3">Beta Acknowledgement</h1>
        <p class="text-center text-slate-300 leading-relaxed mb-6">
            This environment supports education, simulation, and internal testing. It is not a substitute for clinical judgement, local protocols, or emergency escalation.
        </p>

        <div class="rounded-2xl border border-amber-400/30 bg-amber-400/10 px-4 py-3 text-sm text-amber-100 mb-4">
            <div class="font-semibold mb-1">Use this platform as learning support, not as the sole basis for patient care.</div>
            <p class="opacity-90">You should still rely on formal guidelines, your supervising team, and real-time clinical assessment.</p>
        </div>

        <div class="rounded-2xl border border-blue-400/20 bg-blue-400/10 px-4 py-3 text-sm text-blue-100 mb-6">
            After acknowledgement, we will return you to <span class="font-semibold"><?php echo htmlspecialchars($nextTargetLabel, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8'); ?></span>.
        </div>

        <?php if ($error): ?>
            <div class="rounded-2xl border border-red-400/35 bg-red-500/12 px-4 py-3 text-sm text-red-100 mb-6">
                <?php echo htmlspecialchars($error, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8'); ?>
            </div>
        <?php endif; ?>

        <form method="POST" class="space-y-4">
            <input type="hidden" name="csrf_token" value="<?php echo htmlspecialchars($csrfToken, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8'); ?>">
            <input type="hidden" name="acknowledge" value="1">
            <input type="hidden" name="next" value="<?php echo htmlspecialchars($nextTarget, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8'); ?>">

            <button type="submit"
                class="w-full rounded-xl px-6 py-3.5 bg-gradient-to-r from-emerald-600 via-teal-600 to-blue-600 hover:from-emerald-700 hover:via-teal-700 hover:to-blue-700 font-bold text-white shadow-lg transition-all duration-200">
                I Acknowledge and Continue
            </button>
        </form>
    </div>
    </div>
    <script nonce="<?php echo function_exists('cspNonceAttr') ? cspNonceAttr() : ''; ?>">
        window.EduAnnouncementsConfig = {
            endpoint: '../public_announcements.php'
        };
    </script>
    <script src="<?php echo htmlspecialchars(asset_relative_url('assets/js/public-announcements.js', '../'), ENT_QUOTES); ?>"></script>
</body>

</html>
