<?php
require_once '../../includes/course_auth.php';
header('Content-Type: text/html; charset=utf-8');
header('X-Frame-Options: DENY');
header('X-Content-Type-Options: nosniff');
header('X-XSS-Protection: 1; mode=block');
header('Referrer-Policy: no-referrer');
$cspNonce = base64_encode(random_bytes(16));
$cspHeader = "default-src 'self'; base-uri 'self'; form-action 'self'; frame-ancestors 'none'; script-src 'self' 'nonce-{$cspNonce}'; object-src 'none'; img-src 'self' data: https:; style-src 'self' 'unsafe-inline' https://fonts.googleapis.com https://cdnjs.cloudflare.com; font-src 'self' https://fonts.gstatic.com https://cdnjs.cloudflare.com; connect-src 'self'";
header('Content-Security-Policy: ' . $cspHeader);
$courseTitle = 'Burn Management';
$courseSubtitle = 'Assessment & Fluid Resuscitation';
$courseId = (int) ($course_id ?? 0);
$authorName = 'AAliMD';
$courseYear = '2026';
$courseContentLoader = __DIR__ . '/content_loader.php';
if (is_file($courseContentLoader)) {
    require_once $courseContentLoader;
}

if (!function_exists('injectCourseScriptNonce')) {
    function injectCourseScriptNonce(string $html, string $nonce): string
    {
        $replacement = '<script nonce="' . htmlspecialchars($nonce, ENT_QUOTES, 'UTF-8') . '"$1>';
        return preg_replace('/<script(?![^>]*\bnonce=)([^>]*)>/i', $replacement, $html) ?? $html;
    }
}
?><!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token"
        content="<?php echo isset($_SESSION['csrf_token']) ? htmlspecialchars($_SESSION['csrf_token']) : ''; ?>">
    <meta name="course-id" content="<?php echo (int) $courseId; ?>">
    <meta name="course-author" content="<?php echo htmlspecialchars($authorName, ENT_QUOTES, 'UTF-8'); ?>">
    <meta name="course-year" content="<?php echo htmlspecialchars($courseYear, ENT_QUOTES, 'UTF-8'); ?>">
    <title>
        <?php echo htmlspecialchars($courseTitle); ?>
    </title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap"
        rel="stylesheet">
    <link rel="stylesheet" href="../../css/tailwind.min.css">
    <link rel="stylesheet" href="../../css/style.css">
    <link rel="stylesheet" href="../../css/course_style.css">
    <script nonce="<?php echo $cspNonce; ?>" src="../../assets/script.js?v=2.4"></script>
    <script nonce="<?php echo $cspNonce; ?>" src="../../assets/course_event_runtime.js?v=2" defer></script>

    <!-- Design System CSS -->
    <link rel="stylesheet" href="../../assets/css/course-variables.css">
    <link rel="stylesheet" href="../../assets/css/themes/theme-burns.css"> <!-- Theme: Fire -->
    <link rel="stylesheet" href="../../assets/css/course-base.css">
    <link rel="stylesheet" href="../../assets/css/course-components.css">
    <link rel="stylesheet" href="../../assets/css/course-animations.css">
    <link rel="stylesheet" href="../../assets/css/course-dark-mode.css">
</head>

<body data-on-contextmenu="return false;">
    <script nonce="<?php echo $cspNonce; ?>">
        const CURRENT_COURSE_ID = <?php echo (int) $courseId; ?>;
        const COURSE_ID = CURRENT_COURSE_ID;
        const CSRF_TOKEN = '<?php echo htmlspecialchars($_SESSION['csrf_token'] ?? '', ENT_QUOTES); ?>';
    </script>
    <?php
    require_once '../../config/db.php';
    $db = getDB();
    $course = null;
    $htmlContent = '';

    try {
        $stmt = $db->prepare("SELECT id, html_content FROM courses WHERE directory_name = ? AND is_active = 1 ORDER BY updated_at DESC, id DESC LIMIT 1");
        $stmt->execute(['BurnManagement']);
        $course = $stmt->fetch();
    } catch (Exception $e) {
        error_log('Burn Management course lookup failed: ' . $e->getMessage());
    }

    if ($course) {
        $courseId = (int) $course['id'];
        $htmlContent = (string) ($course['html_content'] ?? '');
    }

    if ($htmlContent === '' && function_exists('loadBurnManagementFallbackHtml')) {
        $htmlContent = loadBurnManagementFallbackHtml();
    }

    if ($htmlContent !== '') {
        echo injectCourseScriptNonce($htmlContent, $cspNonce);
    } else {
        error_log('Burn Management course content unavailable from both DB and version-controlled fallback.');
        echo '<div class="container"><div class="highlight-box danger">Course content not found. Please contact administrator.</div></div>';
    }
    ?>

    <script nonce="<?php echo $cspNonce; ?>">
        const totalSlides = 28; // Updated count
        let currentSlide = 1;

        // Navigation Functions
        function showSlide(n) {
            const currentObj = document.getElementById(`slide${currentSlide}`);
            if (currentObj) currentObj.classList.remove('active');

            currentSlide = n;
            const nextObj = document.getElementById(`slide${currentSlide}`);
            if (nextObj) nextObj.classList.add('active');

            const progress = document.querySelector('.progress-fill');
            if (progress) progress.style.width = `${(currentSlide / totalSlides) * 100}%`;
            window.scrollTo(0, 0);

            // Trigger Quiz Logic if built-in
            if (typeof loadQuestion === 'function' && currentSlide >= 22 && currentSlide <= 27) {
                loadQuestion(currentSlide - 22);
            } else if (typeof showResults === 'function' && currentSlide === 28) {
                showResults();
            }
        }

        function nextSlide() { if (currentSlide < totalSlides) showSlide(currentSlide + 1); }
        function prevSlide() { if (currentSlide > 1) showSlide(currentSlide - 1); }

        // Home key handling
        document.addEventListener('keydown', (e) => {
            if (e.key === 'ArrowRight') nextSlide();
            if (e.key === 'ArrowLeft') prevSlide();
        });

        // Quiz Logic Wrappers
        // The actual quiz variables (questions, score) and logic (loadQuestion, selectAnswer)
        // are defined in the DB content's <script> block, which is now nonce-enabled.
    </script>
</body>

</html>
