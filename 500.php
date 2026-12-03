<?php
/** @note PHP 8.4+ runtime target (EduBasic modernization) */
/**
 * Custom 500 Error Page
 * User-friendly internal server error page
 */
require_once __DIR__ . '/includes/system_settings.php';
require_once __DIR__ . '/includes/hostinger_compatibility.php';
require_once __DIR__ . '/includes/asset_helpers.php';
require_once __DIR__ . '/includes/csp.php';

$pageTitle = 'Server Error';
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
                <div class="mx-auto h-24 w-24 text-red-400">
                    <i class="fas fa-exclamation-circle text-6xl"></i>
                </div>
                <h2 class="mt-6 text-3xl font-extrabold text-gray-900">
                    500 - Server Error
                </h2>
                <p class="mt-2 text-sm text-gray-600">
                    We're experiencing technical difficulties. Please try again later.
                </p>
            </div>

            <div class="space-y-4">
                <button data-action="reload-page" class="w-full flex justify-center py-2 px-4 border border-transparent rounded-md shadow-sm text-sm font-medium text-white bg-blue-600 hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500">
                    <i class="fas fa-refresh mr-2"></i>
                    Try Again
                </button>

                <a href="index.php" class="w-full flex justify-center py-2 px-4 border border-gray-300 rounded-md shadow-sm text-sm font-medium text-gray-700 bg-white hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500">
                    <i class="fas fa-home mr-2"></i>
                    Go to Homepage
                </a>
            </div>

            <div class="mt-8 border-t border-gray-200 pt-6">
                <div class="bg-yellow-50 border border-yellow-200 rounded-md p-4">
                    <div class="flex">
                        <div class="flex-shrink-0">
                            <i class="fas fa-info-circle text-yellow-400"></i>
                        </div>
                        <div class="ml-3">
                            <h3 class="text-sm font-medium text-yellow-800">
                                What happened?
                            </h3>
                            <div class="mt-2 text-sm text-yellow-700">
                                <p>
                                    Our servers encountered an unexpected error. This has been logged and our technical team has been notified.
                                </p>
                            </div>
                        </div>
                    </div>
                </div>

                <p class="mt-4 text-xs text-gray-500">
                    Error ID: <?php echo substr(md5(uniqid()), 0, 8); ?>
                </p>
            </div>
        </div>
    </div>

    <script <?php echo function_exists('cspNonceAttr') ? cspNonceAttr() : ''; ?>>
        document.querySelectorAll('[data-action="reload-page"]').forEach(function (el) {
            el.addEventListener('click', function () { window.location.reload(); });
        });

        // Auto-retry after 30 seconds
        setTimeout(function() {
            var retryButton = document.querySelector('[data-action="reload-page"]');
            if (retryButton) {
                retryButton.innerHTML = '<i class="fas fa-refresh fa-spin mr-2"></i>Retrying...';
                setTimeout(function() {
                    window.location.reload();
                }, 2000);
            }
        }, 30000);
    </script>
</body>
</html>
