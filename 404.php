<?php
/** @note PHP 8.4+ runtime target (EduBasic modernization) */
/**
 * Custom 404 Error Page
 * User-friendly page not found error
 */
require_once __DIR__ . '/includes/system_settings.php';
require_once __DIR__ . '/includes/hostinger_compatibility.php';
require_once __DIR__ . '/includes/asset_helpers.php';
require_once __DIR__ . '/includes/csp.php';

$pageTitle = 'Page Not Found';
$assetBasePath = function_exists('getAppBasePath') && getAppBasePath() !== ''
    ? getAppBasePath()
    : '/';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo htmlspecialchars(getAppPageTitle($pageTitle), ENT_QUOTES); ?></title>
    <?php if (function_exists('renderFaviconTags')) { renderFaviconTags(); } ?>

    <link rel="stylesheet" href="<?php echo htmlspecialchars(asset_url('assets/css/site-fonts.css', $assetBasePath), ENT_QUOTES); ?>">
    <link rel="stylesheet" href="<?php echo htmlspecialchars(asset_url('assets/vendor/fontawesome/css/all.min.css', $assetBasePath), ENT_QUOTES); ?>">
    <link rel="stylesheet" href="<?php echo htmlspecialchars(asset_url('assets/css/tailwind-public.css', $assetBasePath), ENT_QUOTES); ?>">
</head>
<body class="bg-gray-50">
    <div class="min-h-screen flex items-center justify-center py-12 px-4 sm:px-6 lg:px-8">
        <div class="max-w-md w-full space-y-8 text-center">
            <div>
                <div class="mx-auto h-24 w-24 text-gray-400">
                    <i class="fas fa-exclamation-triangle text-6xl"></i>
                </div>
                <h2 class="mt-6 text-3xl font-extrabold text-gray-900">
                    404 - Page Not Found
                </h2>
                <p class="mt-2 text-sm text-gray-600">
                    Sorry, we couldn't find the page you're looking for.
                </p>
            </div>

            <div class="space-y-4">
                <a href="index.php" class="w-full flex justify-center py-2 px-4 border border-transparent rounded-md shadow-sm text-sm font-medium text-white bg-blue-600 hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500">
                    <i class="fas fa-home mr-2"></i>
                    Go to Homepage
                </a>

                <button type="button" data-action="history-back" class="w-full flex justify-center py-2 px-4 border border-gray-300 rounded-md shadow-sm text-sm font-medium text-gray-700 bg-white hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500">
                    <i class="fas fa-arrow-left mr-2"></i>
                    Go Back
                </button>
            </div>

            <div class="mt-8 border-t border-gray-200 pt-6">
                <p class="text-xs text-gray-500">
                    If you believe this is an error, please contact support.
                </p>
            </div>
        </div>
    </div>
    <script <?php echo function_exists('cspNonceAttr') ? cspNonceAttr() : ''; ?>>
        document.querySelectorAll('[data-action="history-back"]').forEach(function (el) {
            el.addEventListener('click', function () { history.back(); });
        });
    </script>
</body>
</html>
