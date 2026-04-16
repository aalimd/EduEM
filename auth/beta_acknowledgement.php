<?php
/**
 * Post-login beta acknowledgement gate.
 * This page records a per-user acknowledgement before allowing dashboard access.
 */

require_once __DIR__ . '/../bootstrap.php';

/**
 * Allow only safe same-origin application redirects.
 */
function sanitizeInternalRedirectTarget($redirectUrl)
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

    if (filter_var($redirectUrl, FILTER_VALIDATE_URL)) {
        $parts = parse_url($redirectUrl);
        if (!$parts) {
            return null;
        }

        $scheme = strtolower((string) ($parts['scheme'] ?? ''));
        if ($scheme !== 'http' && $scheme !== 'https') {
            return null;
        }

        $requestHost = parse_url('//' . ($_SERVER['HTTP_HOST'] ?? ''), PHP_URL_HOST);
        $targetHost = strtolower((string) ($parts['host'] ?? ''));
        if ($targetHost === '' || strtolower((string) $requestHost) !== $targetHost) {
            return null;
        }

        $path = (string) ($parts['path'] ?? '/');
        $query = isset($parts['query']) ? ('?' . $parts['query']) : '';
        $fragment = isset($parts['fragment']) ? ('#' . $parts['fragment']) : '';
        $redirectUrl = $path . $query . $fragment;
    }

    if (strpos($redirectUrl, '\\') !== false || strpos($redirectUrl, '//') === 0 || preg_match('/^[a-z][a-z0-9+.-]*:/i', $redirectUrl)) {
        return null;
    }

    if ($redirectUrl[0] !== '/') {
        return null;
    }

    return $redirectUrl;
}

function resolveAcknowledgementNextTarget($role)
{
    $defaultTarget = function_exists('getRoleDashboardPath')
        ? getRoleDashboardPath($role)
        : '../student/dashboard.php';

    $candidates = [];
    if (isset($_POST['next'])) {
        $candidates[] = (string) $_POST['next'];
    }
    if (isset($_GET['next'])) {
        $candidates[] = (string) $_GET['next'];
    }
    if (isset($_SESSION['beta_ack_redirect_after'])) {
        $candidates[] = (string) $_SESSION['beta_ack_redirect_after'];
    }

    foreach ($candidates as $candidate) {
        $sanitized = sanitizeInternalRedirectTarget($candidate);
        if ($sanitized !== null) {
            return $sanitized;
        }
    }

    return $defaultTarget;
}

if (!SessionManager::isLoggedIn()) {
    header('Location: login.php');
    exit;
}

requireVerifiedActiveAccount();

$user = getCurrentUser();
if (!$user || empty($user['id'])) {
    header('Location: login.php');
    exit;
}

$role = (string) ($user['role'] ?? 'student');
$nextTarget = resolveAcknowledgementNextTarget($role);
$_SESSION['beta_ack_redirect_after'] = $nextTarget;

if (!isBetaAcknowledgementRequired()) {
    unset($_SESSION['beta_ack_redirect_after']);
    header('Location: ' . $nextTarget);
    exit;
}

if (hasUserAcknowledgedBetaNotice((int) $user['id'])) {
    unset($_SESSION['beta_ack_redirect_after']);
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
    <title>Acknowledgement Required - Edu EM Platform</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        body {
            font-family: 'Inter', sans-serif;
            background: radial-gradient(1200px 500px at 20% -10%, rgba(56, 189, 248, 0.22), transparent 60%),
                radial-gradient(900px 400px at 80% 110%, rgba(245, 158, 11, 0.14), transparent 60%),
                linear-gradient(135deg, #0f172a, #0b1a3d);
        }
    </style>
</head>

<body class="min-h-screen flex items-center justify-center p-4 text-slate-100">
    <div class="w-full max-w-xl flex flex-col gap-4">
    <div data-announcement-slot="auth_banner" data-announcement-limit="2"></div>
    <div class="w-full max-w-xl bg-slate-900/90 border border-sky-900/40 rounded-3xl shadow-2xl p-8">
        <div class="w-16 h-16 mx-auto mb-5 rounded-full bg-gradient-to-br from-sky-500/20 to-indigo-500/20 border border-sky-500/30 flex items-center justify-center">
            <span class="text-2xl">i</span>
        </div>

        <h1 class="text-2xl md:text-3xl font-extrabold text-center mb-3">Beta Acknowledgement</h1>
        <p class="text-center text-slate-300 leading-relaxed mb-6">
            This environment is for education and testing. It is not for direct clinical decision-making.
        </p>

        <div class="bg-amber-500/12 border border-amber-400/35 rounded-xl px-4 py-3 text-amber-100 text-sm mb-6">
            Do not use this platform as a sole source for patient care decisions.
        </div>

        <?php if ($error): ?>
            <div class="bg-red-500/15 border border-red-400/40 rounded-xl px-4 py-3 text-red-100 text-sm mb-6">
                <?php echo htmlspecialchars($error); ?>
            </div>
        <?php endif; ?>

        <form method="POST" class="space-y-4">
            <input type="hidden" name="csrf_token" value="<?php echo htmlspecialchars($csrfToken); ?>">
            <input type="hidden" name="acknowledge" value="1">
            <input type="hidden" name="next" value="<?php echo htmlspecialchars($nextTarget); ?>">

            <button type="submit"
                class="w-full rounded-xl px-6 py-3.5 bg-gradient-to-r from-sky-600 to-indigo-600 hover:from-sky-700 hover:to-indigo-700 font-bold text-white shadow-lg transition-all duration-200">
                I Acknowledge and Continue
            </button>
        </form>
    </div>
    </div>
    <script>
        window.EduAnnouncementsConfig = {
            endpoint: '../public_announcements.php'
        };
    </script>
    <script src="../assets/js/public-announcements.js"></script>
</body>

</html>
