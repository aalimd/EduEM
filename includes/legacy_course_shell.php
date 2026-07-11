<?php
/** @note PHP 8.4+ runtime target (EduBasic modernization) */
require_once __DIR__ . '/course_bookmarks.php';

function buildLegacyCourseBookmarkConfig(int $courseId, string $logPrefix = 'LegacyCourse'): array
{
    $bookmarkConfig = [
        'enabled' => false,
        'toggleUrl' => '../../api/toggle_slide_bookmark.php',
        'listUrl' => '../../api/list_slide_bookmarks.php',
        'initialSlideIds' => [],
    ];

    try {
        $currentUser = class_exists('SessionManager') ? SessionManager::getCurrentUser() : null;
        if ($currentUser && strtolower((string) ($currentUser['role'] ?? '')) === 'student') {
            $db = function_exists('getDB') ? getDB() : null;
            if ($db instanceof PDO && courseBookmarksTableExists($db) && $courseId > 0) {
                $bookmarkConfig['enabled'] = true;
                $bookmarkConfig['initialSlideIds'] = getCourseBookmarkIdsForCourse($db, (int) $currentUser['id'], $courseId);
            }
        }
    } catch (Exception $e) {
        error_log($logPrefix . ' bookmark init failed: ' . $e->getMessage());
    }

    return $bookmarkConfig;
}

function renderLegacyCourseShellStart(
    string $courseTitle,
    string $courseSubtitle,
    int $estimatedMinutes,
    int $totalSlides,
    string $backToCoursesUrl,
    array $bookmarkConfig,
    string $backLinkLabel = 'Back to Courses'
): void {
    $courseTitleEsc = htmlspecialchars($courseTitle, ENT_QUOTES);
    $courseSubtitleEsc = htmlspecialchars($courseSubtitle, ENT_QUOTES);
    $backToCoursesUrlEsc = htmlspecialchars($backToCoursesUrl, ENT_QUOTES);
    $backLinkLabelEsc = htmlspecialchars($backLinkLabel, ENT_QUOTES);
    $estimatedMinutes = (int) $estimatedMinutes;
    $totalSlides = (int) $totalSlides;
    $bookmarkEnabled = !empty($bookmarkConfig['enabled']);
    ?>
    <div class="course-shell-app" data-course-shell-app data-total-slides="<?php echo $totalSlides; ?>">
        <aside class="course-shell-drawer" id="course-shell-drawer" aria-label="Course map" aria-hidden="true">
            <div class="course-shell-drawer__header">
                <p class="course-shell-drawer__eyebrow">Course Map</p>
                <h2 class="course-shell-drawer__title"><?php echo $courseTitleEsc; ?></h2>
                <p class="course-shell-drawer__subtitle"><?php echo $courseSubtitleEsc; ?></p>
                <div class="course-shell-drawer__meta">
                    <span class="course-shell-chip" data-shell-meta="time">
                        <i class="far fa-clock"></i>
                        <span>Estimated <?php echo $estimatedMinutes; ?> min</span>
                    </span>
                    <span class="course-shell-chip course-shell-chip--accent" data-shell-meta="progress">
                        <i class="fas fa-route"></i>
                        <span><?php echo $totalSlides; ?> stops</span>
                    </span>
                </div>
            </div>
            <nav class="course-shell-drawer__nav" id="course-shell-drawer-nav" aria-label="Course sections"></nav>
        </aside>

        <button type="button" class="course-shell-backdrop" id="course-shell-backdrop" aria-hidden="true" hidden tabindex="-1"></button>

        <div class="course-shell-main">
            <header class="course-shell-topbar" id="course-shell-topbar">
                <div class="course-shell-topbar__cluster">
                    <button
                        type="button"
                        class="course-shell-icon-btn"
                        id="course-shell-drawer-toggle"
                        aria-label="Open course map"
                        aria-controls="course-shell-drawer"
                        aria-expanded="false"
                    >
                        <i class="fas fa-bars"></i>
                    </button>
                    <a href="<?php echo $backToCoursesUrlEsc; ?>" class="course-shell-back-link">
                        <i class="fas fa-arrow-left"></i>
                        <span><?php echo $backLinkLabelEsc; ?></span>
                    </a>
                </div>

                <div class="course-shell-topbar__center">
                    <p class="course-shell-topbar__eyebrow"><?php echo htmlspecialchars(function_exists('getAppLearningName') ? getAppLearningName() : 'EM Edu Learning', ENT_QUOTES); ?></p>
                    <h1 class="course-shell-topbar__title"><?php echo $courseTitleEsc; ?></h1>
                    <p class="course-shell-topbar__section" id="course-shell-current-label" aria-live="polite" aria-atomic="true">Start Here</p>
                </div>

                <div class="course-shell-topbar__cluster course-shell-topbar__cluster--meta">
                    <span class="course-shell-chip" data-shell-meta="time">
                        <i class="far fa-clock"></i>
                        <span id="course-shell-time-label">Estimated <?php echo $estimatedMinutes; ?> min</span>
                    </span>
                    <span class="course-shell-chip course-shell-chip--accent" data-shell-meta="progress">
                        <i class="fas fa-signal"></i>
                        <span id="course-shell-progress-label">1 / <?php echo $totalSlides; ?></span>
                    </span>
                    <?php if ($bookmarkEnabled): ?>
                        <button
                            type="button"
                            class="course-shell-bookmark-btn"
                            id="course-shell-bookmark-toggle"
                            aria-pressed="false"
                            aria-label="Save current slide"
                        >
                            <i class="far fa-bookmark"></i>
                            <span>Save Slide</span>
                        </button>
                    <?php endif; ?>
                    <button type="button" class="course-shell-focus-btn" id="course-shell-focus-toggle" aria-pressed="false">
                        <i class="fas fa-expand"></i>
                        <span>Focus</span>
                    </button>
                    <button
                        type="button"
                        class="theme-toggle-btn course-shell-theme-btn course-shell-icon-btn"
                        id="course-shell-theme-toggle"
                        aria-label="Switch to dark mode"
                        title="Switch to dark mode"
                    >
                        <i class="fas fa-moon" aria-hidden="true"></i>
                    </button>
                </div>
            </header>

            <p class="course-shell-sr-only" id="course-shell-announcer" aria-live="polite" aria-atomic="true"></p>

            <main class="course-shell-stage" id="course-shell-stage">
                <div class="progress-bar">
                    <div class="progress-fill" id="progress-fill"></div>
                </div>
    <?php
}

function renderLegacyCourseShellEnd(): void
{
    ?>
            </main>
        </div>
    </div>
    <?php
}
