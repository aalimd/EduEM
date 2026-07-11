<?php
/** @note PHP 8.4+ runtime target (EduBasic modernization) */
/**
 * Student Dashboard - Modern Redesign with Charts
 * Premium UI with progress visualization and learning analytics
 */

require_once __DIR__ . '/../bootstrap.php';
require_once __DIR__ . '/../includes/course_bookmarks.php';
require_once __DIR__ . '/../includes/student_notes.php';
require_once __DIR__ . '/../includes/student_question_attempts.php';
require_once __DIR__ . '/../includes/error_handler.php';

$pageTitle = 'Student Dashboard';
$user = getCurrentUser();

requireFullActivation();

// Initialize variables
$enrolledCourses = 0;
$completedCourses = 0;
$inProgressCourses = 0;
$certificatesCount = 0;
$totalStudyHours = 0;
$averageProgress = 0;
$recentCourses = [];
$upcomingAssessments = [];
$learningStreak = 0;
$weeklyProgress = [];
$courseProgressData = [];
$clinicalPearls = [];
$bookmarkFeatureAvailable = false;
$studyNotes = [];
$notesFeatureAvailable = false;
$weakQuestionReview = [];
$questionAttemptsFeatureAvailable = false;

if ($user) {
    try {
        $db = getDB();

        // Get enrolled courses statistics
        $stmt = $db->prepare("
            SELECT
                COUNT(e.id) as enrolled_count,
                COUNT(CASE WHEN e.completion_status = 'completed' THEN 1 END) as completed_count,
                COUNT(CASE WHEN e.completion_status = 'in_progress' THEN 1 END) as in_progress_count,
                AVG(e.progress_percentage) as avg_progress
            FROM (
                SELECT e1.*
                FROM enrollments e1
                INNER JOIN (
                    SELECT course_id, MAX(id) AS latest_enrollment_id
                    FROM enrollments
                    WHERE student_id = ?
                    GROUP BY course_id
                ) latest ON latest.latest_enrollment_id = e1.id
            ) e
            JOIN courses c ON e.course_id = c.id
            WHERE c.is_active = 1
        ");
        $stmt->execute([$user['id']]);
        $stats = $stmt->fetch(PDO::FETCH_ASSOC) ?: [];
        $enrolledCourses = (int) ($stats['enrolled_count'] ?? 0);
        $completedCourses = (int) ($stats['completed_count'] ?? 0);
        $inProgressCourses = (int) ($stats['in_progress_count'] ?? 0);
        $averageProgress = round((float) ($stats['avg_progress'] ?? 0), 1);

        // Get recent courses with progress
        $stmt = $db->prepare("
            SELECT
                c.id,
                c.title,
                c.directory_name,
                c.category,
                le.completion_status,
                le.progress_percentage as progress,
                le.enrollment_date,
                COALESCE(MAX(p.completion_date), le.completion_date) as completion_date,
                COALESCE(MAX(p.last_accessed), le.last_accessed, le.enrollment_date) as last_activity
            FROM (
                SELECT e1.*
                FROM enrollments e1
                INNER JOIN (
                    SELECT course_id, MAX(id) AS latest_enrollment_id
                    FROM enrollments
                    WHERE student_id = ?
                    GROUP BY course_id
                ) latest ON latest.latest_enrollment_id = e1.id
            ) le
            JOIN courses c ON le.course_id = c.id
            LEFT JOIN progress p ON le.id = p.enrollment_id
            WHERE c.is_active = 1
            GROUP BY le.id, c.id, c.title, c.directory_name, c.category,
                     le.completion_status, le.progress_percentage, le.enrollment_date, le.completion_date, le.last_accessed
            ORDER BY last_activity DESC
            LIMIT 5
        ");
        $stmt->execute([$user['id']]);
        $recentCourses = $stmt->fetchAll(PDO::FETCH_ASSOC);
        if (function_exists('hasAccessToCourse')) {
            $recentCourses = array_values(array_filter($recentCourses, function ($course) use ($user) {
                return hasAccessToCourse((int) $user['id'], (int) ($course['id'] ?? 0));
            }));
            if (count($recentCourses) > 5) {
                $recentCourses = array_slice($recentCourses, 0, 5);
            }
        }

        $bookmarkFeatureAvailable = courseBookmarksTableExists($db);
        if ($bookmarkFeatureAvailable) {
            $clinicalPearls = getCourseSlideBookmarks($db, (int) $user['id'], null, 6);
        }

        $notesFeatureAvailable = studentNotesTableExists($db);
        if ($notesFeatureAvailable) {
            $studyNotes = getStudentNotes($db, (int) $user['id'], null, 4);
        }

        $questionAttemptsFeatureAvailable = studentQuestionAttemptsTableExists($db);
        if ($questionAttemptsFeatureAvailable) {
            $weakQuestionReview = getStudentWeakQuestionReview($db, (int) $user['id'], 4);
        }

        // Get certificates count
        try {
            require_once __DIR__ . '/../includes/certificate_functions.php';
            $userCertificates = getUserCertificates($user['id']);
            $certificatesCount = is_array($userCertificates) ? count($userCertificates) : 0;
        } catch (Exception $certError) {
            $certificatesCount = 0;
        }

        // Get weekly progress data for chart (last 7 days)
        $stmt = $db->prepare("
            SELECT DATE(p.updated_at) as date, AVG(e.progress_percentage) as avg_rate
            FROM progress p
            JOIN (
                SELECT e1.id, e1.progress_percentage
                FROM enrollments e1
                INNER JOIN (
                    SELECT course_id, MAX(id) AS latest_enrollment_id
                    FROM enrollments
                    WHERE student_id = ?
                    GROUP BY course_id
                ) latest ON latest.latest_enrollment_id = e1.id
            ) e ON p.enrollment_id = e.id
            WHERE p.updated_at >= DATE_SUB(CURDATE(), INTERVAL 7 DAY)
            GROUP BY DATE(p.updated_at)
            ORDER BY date ASC
        ");
        $stmt->execute([$user['id']]);
        $weeklyProgress = $stmt->fetchAll(PDO::FETCH_ASSOC);

        // Get course progress for pie chart
        $stmt = $db->prepare("
            SELECT 
                CASE 
                    WHEN e.completion_status = 'completed' THEN 'Completed'
                    WHEN e.progress_percentage >= 50 THEN 'Good Progress'
                    WHEN e.progress_percentage > 0 THEN 'Just Started'
                    ELSE 'Not Started'
                END as status,
                COUNT(*) as count
            FROM (
                SELECT e1.*
                FROM enrollments e1
                INNER JOIN (
                    SELECT course_id, MAX(id) AS latest_enrollment_id
                    FROM enrollments
                    WHERE student_id = ?
                    GROUP BY course_id
                ) latest ON latest.latest_enrollment_id = e1.id
            ) e
            JOIN courses c ON e.course_id = c.id
            WHERE c.is_active = 1
            GROUP BY status
        ");
        $stmt->execute([$user['id']]);
        $courseProgressData = $stmt->fetchAll(PDO::FETCH_ASSOC);

        // Calculate learning streak (consecutive days with activity)
        $stmt = $db->prepare("
            SELECT DISTINCT DATE(updated_at) as activity_date
            FROM progress p
            JOIN (
                SELECT e1.id
                FROM enrollments e1
                INNER JOIN (
                    SELECT course_id, MAX(id) AS latest_enrollment_id
                    FROM enrollments
                    WHERE student_id = ?
                    GROUP BY course_id
                ) latest ON latest.latest_enrollment_id = e1.id
            ) e ON p.enrollment_id = e.id
            ORDER BY activity_date DESC
            LIMIT 30
        ");
        $stmt->execute([$user['id']]);
        $activityDates = $stmt->fetchAll(PDO::FETCH_COLUMN);

        $streak = 0;
        if (!empty($activityDates)) {
            $activitySet = array_fill_keys($activityDates, true);
            $cursor = new DateTime('today');

            // If there is no activity today, allow the streak to start from yesterday.
            if (!isset($activitySet[$cursor->format('Y-m-d')])) {
                $cursor->modify('-1 day');
            }

            while (isset($activitySet[$cursor->format('Y-m-d')])) {
                $streak++;
                $cursor->modify('-1 day');
            }
        }
        $learningStreak = $streak;

    } catch (Exception $e) {
        error_log("Dashboard error: " . $e->getMessage());
    }
}

require_once __DIR__ . '/../includes/header.php';

// Prepare chart data
$chartLabels = [];
$chartProgressData = [];
for ($i = 6; $i >= 0; $i--) {
    $date = date('Y-m-d', strtotime("-{$i} days"));
    $chartLabels[] = date('D', strtotime($date));

    $found = false;
    foreach ($weeklyProgress as $row) {
        if ($row['date'] === $date) {
            $chartProgressData[] = round((float) $row['avg_rate'], 1);
            $found = true;
            break;
        }
    }
    if (!$found)
        $chartProgressData[] = 0;
}

$statusLabels = [];
$statusData = [];
$statusColors = ['#10B981', '#3B82F6', '#F59E0B', '#EF4444'];
foreach ($courseProgressData as $item) {
    $statusLabels[] = $item['status'];
    $statusData[] = (int) $item['count'];
}

$formatDashboardRelativeDate = static function ($rawValue, $fallback = 'Recently') {
    $rawValue = trim((string) $rawValue);
    if ($rawValue === '') {
        return $fallback;
    }

    try {
        $target = new DateTime($rawValue);
        $today = new DateTime('today');
        $targetDay = (clone $target)->setTime(0, 0);
        $dayDiff = (int) $today->diff($targetDay)->format('%r%a');

        if ($dayDiff === 0) {
            return 'Today';
        }

        if ($dayDiff === -1) {
            return 'Yesterday';
        }

        if ($dayDiff > -7 && $dayDiff < 0) {
            return $target->format('l');
        }

        return $target->format('M j');
    } catch (Exception $e) {
        return $fallback;
    }
};

$buildQuickReviewUrl = static function ($url) {
    $url = trim((string) $url);
    if ($url === '') {
        return 'courses.php';
    }

    return $url . (!str_contains($url, '?') ? '?review=1' : '&review=1');
};

$continueCourse = null;
$reviewCourse = null;
$finishStrongCourse = null;

foreach ($recentCourses as $course) {
    $isCompleted = ($course['completion_status'] ?? '') === 'completed';
    $progressValue = (int) ($course['progress'] ?? 0);

    if (!$isCompleted && $continueCourse === null) {
        $continueCourse = $course;
    }

    if (!$isCompleted && $progressValue >= 80 && $finishStrongCourse === null) {
        $finishStrongCourse = $course;
    }

    if ($isCompleted && $reviewCourse === null) {
        $reviewCourse = $course;
    }
}

$primaryFocus = 'start';
$primaryCourse = $continueCourse ?: $reviewCourse;
$primaryCourseUrl = 'courses.php';
$primaryActionLabel = 'Browse Courses';
$primaryActionIcon = 'fas fa-compass';
$primaryEyebrow = 'Learning Command Center';
$primaryTitle = 'Start your first course';
$primaryDescription = 'Choose one focused module, begin learning, and the dashboard will keep your momentum clear from there.';
$primaryMetaItems = [
    ['label' => 'Best first step', 'value' => 'Browse the course library'],
    ['label' => 'Fastest win', 'value' => 'Start one high-yield module'],
];
$primaryProgress = 0;
$primaryStatusLabel = 'Ready to begin';
$primarySecondaryHref = '';
$primarySecondaryLabel = '';
$primarySecondaryIcon = '';

if ($primaryCourse) {
    $primaryCourseUrl = resolveStudentCourseUrl(
        (int) ($primaryCourse['id'] ?? 0),
        (string) ($primaryCourse['directory_name'] ?? '')
    );

    $primaryCategory = trim((string) ($primaryCourse['category'] ?? 'General'));
    $primaryLastActivity = $formatDashboardRelativeDate($primaryCourse['last_activity'] ?? $primaryCourse['completion_date'] ?? $primaryCourse['enrollment_date'] ?? '');

    if (($primaryCourse['completion_status'] ?? '') === 'completed') {
        $primaryFocus = 'review';
        $primaryCourseUrl = $buildQuickReviewUrl($primaryCourseUrl);
        $primaryActionLabel = 'Review Course';
        $primaryActionIcon = 'fas fa-rotate-left';
        $primaryTitle = (string) ($primaryCourse['title'] ?? 'Completed course');
        $primaryDescription = 'You finished this course. Use review mode to refresh the high-yield takeaways and reinforce retention.';
        $primaryStatusLabel = 'Completed';
        $primaryProgress = 100;
        $primaryMetaItems = [
            ['label' => 'Category', 'value' => $primaryCategory !== '' ? $primaryCategory : 'General'],
            ['label' => 'Last completion', 'value' => $primaryLastActivity],
        ];
        $primarySecondaryHref = 'progress.php';
        $primarySecondaryLabel = 'View Progress';
        $primarySecondaryIcon = 'fas fa-chart-line';
    } else {
        $primaryFocus = 'resume';
        $primaryActionLabel = 'Resume Course';
        $primaryActionIcon = 'fas fa-play';
        $primaryTitle = (string) ($primaryCourse['title'] ?? 'Continue learning');
        $primaryDescription = 'Pick up exactly where your learning is already active and keep building momentum without hunting for the next step.';
        $primaryStatusLabel = ((int) ($primaryCourse['progress'] ?? 0) >= 80) ? 'Close to completion' : 'In progress';
        $primaryProgress = max(0, min(100, (int) ($primaryCourse['progress'] ?? 0)));
        $primaryMetaItems = [
            ['label' => 'Category', 'value' => $primaryCategory !== '' ? $primaryCategory : 'General'],
            ['label' => 'Last activity', 'value' => $primaryLastActivity],
        ];
        $primarySecondaryHref = 'courses.php';
        $primarySecondaryLabel = 'Open My Courses';
        $primarySecondaryIcon = 'fas fa-book-open';
    }
}

$nextBestSteps = [];

if ($continueCourse) {
    $nextBestSteps[] = [
        'icon' => 'fas fa-play-circle',
        'tone' => 'emerald',
        'title' => 'Resume active learning',
        'description' => 'Jump back into ' . (string) ($continueCourse['title'] ?? 'your course') . ' and continue from your latest progress.',
        'cta' => 'Resume course',
        'url' => resolveStudentCourseUrl((int) ($continueCourse['id'] ?? 0), (string) ($continueCourse['directory_name'] ?? '')),
    ];
}

if ($finishStrongCourse && (!$continueCourse || (int) ($finishStrongCourse['id'] ?? 0) !== (int) ($continueCourse['id'] ?? 0))) {
    $nextBestSteps[] = [
        'icon' => 'fas fa-flag-checkered',
        'tone' => 'amber',
        'title' => 'Finish a nearly completed course',
        'description' => (string) ($finishStrongCourse['title'] ?? 'This course') . ' is already ' . (int) ($finishStrongCourse['progress'] ?? 0) . '% done.',
        'cta' => 'Finish strong',
        'url' => resolveStudentCourseUrl((int) ($finishStrongCourse['id'] ?? 0), (string) ($finishStrongCourse['directory_name'] ?? '')),
    ];
}

if ($bookmarkFeatureAvailable && !empty($clinicalPearls)) {
    $nextBestSteps[] = [
        'icon' => 'fas fa-bookmark',
        'tone' => 'blue',
        'title' => 'Review saved pearls',
        'description' => 'Open your bookmarked high-yield slides and refresh key decision points quickly.',
        'cta' => 'Open pearls',
        'url' => 'clinical_pearls.php',
    ];
}

if ($notesFeatureAvailable && !empty($studyNotes)) {
    $nextBestSteps[] = [
        'icon' => 'fas fa-note-sticky',
        'tone' => 'pink',
        'title' => 'Review your study notes',
        'description' => 'Open your saved notes and revisit the points you wrote in your own words.',
        'cta' => 'Open notes',
        'url' => 'notes.php',
    ];
}

if ($questionAttemptsFeatureAvailable && !empty($weakQuestionReview)) {
    $nextBestSteps[] = [
        'icon' => 'fas fa-brain',
        'tone' => 'amber',
        'title' => 'Revisit missed questions',
        'description' => 'Open the questions your latest attempts still missed and reinforce the reasoning before it fades.',
        'cta' => 'Open review',
        'url' => '#weak-topic-review',
    ];
}

if ($completedCourses > 0 && $reviewCourse) {
    $nextBestSteps[] = [
        'icon' => 'fas fa-certificate',
        'tone' => 'purple',
        'title' => 'Reinforce what you completed',
        'description' => 'Revisit ' . (string) ($reviewCourse['title'] ?? 'a completed course') . ' to lock in the key takeaways.',
        'cta' => 'Review course',
        'url' => $buildQuickReviewUrl(resolveStudentCourseUrl((int) ($reviewCourse['id'] ?? 0), (string) ($reviewCourse['directory_name'] ?? ''))),
    ];
}

$nextBestSteps[] = [
    'icon' => 'fas fa-compass',
    'tone' => 'slate',
    'title' => $enrolledCourses > 0 ? 'Explore another module' : 'Browse your first module',
    'description' => $enrolledCourses > 0
        ? 'Open the course library and choose your next high-yield topic.'
        : 'Browse the course library and begin with one focused module.',
    'cta' => 'Open course library',
    'url' => 'courses.php',
];

$seenActionUrls = [];
$nextBestSteps = array_values(array_filter($nextBestSteps, static function (array $step) use (&$seenActionUrls) {
    $key = trim((string) ($step['url'] ?? ''));
    if ($key === '' || isset($seenActionUrls[$key])) {
        return false;
    }
    $seenActionUrls[$key] = true;
    return true;
}));
$nextBestSteps = array_slice($nextBestSteps, 0, 3);
?>

<script src="<?php echo $basePath; ?>assets/js/chart.umd.min.js"></script>

<link rel="stylesheet" href="<?php echo htmlspecialchars(asset_url('assets/css/dashboard.css', $basePath), ENT_QUOTES); ?>">

<div class="dashboard-container">
    <!-- Welcome Banner -->
    <div class="welcome-banner mb-8">
        <div class="flex flex-col md:flex-row md:items-center md:justify-between">
            <div>
                <h1>Welcome back, <?php echo htmlspecialchars((string) ($user['first_name'] ?? '')); ?>! 🎓</h1>
                <p class="text-lg">Keep up the great work on your learning journey!</p>
                <?php if ($learningStreak > 0): ?>
                    <div class="mt-3">
                        <span class="streak-badge">
                            <i class="fas fa-fire"></i>
                            <?php echo $learningStreak; ?> Day Streak!
                        </span>
                    </div>
                <?php endif; ?>
            </div>
            <div class="hidden md:block">
                <i class="fas fa-graduation-cap text-6xl opacity-50"></i>
            </div>
        </div>
        <div class="welcome-stats">
            <div class="welcome-stat">
                <div class="welcome-stat-value"><?php echo $enrolledCourses; ?></div>
                <div class="welcome-stat-label">Enrolled Courses</div>
            </div>
            <div class="welcome-stat">
                <div class="welcome-stat-value"><?php echo $completedCourses; ?></div>
                <div class="welcome-stat-label">Completed</div>
            </div>
            <div class="welcome-stat">
                <div class="welcome-stat-value"><?php echo $averageProgress; ?>%</div>
                <div class="welcome-stat-label">Avg Progress</div>
            </div>
        </div>
    </div>

    <!-- Statistics Cards -->
    <div class="grid grid-cols-2 md:grid-cols-4 gap-4 mb-8">
        <div class="stat-card green">
            <div class="stat-icon green">
                <i class="fas fa-book-open"></i>
            </div>
            <div class="stat-value counter" data-target="<?php echo $enrolledCourses; ?>">0</div>
            <div class="stat-label">Enrolled Courses</div>
        </div>

        <div class="stat-card blue">
            <div class="stat-icon blue">
                <i class="fas fa-check-circle"></i>
            </div>
            <div class="stat-value counter" data-target="<?php echo $completedCourses; ?>">0</div>
            <div class="stat-label">Completed</div>
        </div>

        <div class="stat-card purple">
            <div class="stat-icon purple">
                <i class="fas fa-certificate"></i>
            </div>
            <div class="stat-value counter" data-target="<?php echo $certificatesCount; ?>">0</div>
            <div class="stat-label">Certificates</div>
        </div>

        <div class="stat-card orange">
            <div class="stat-icon orange">
                <i class="fas fa-spinner"></i>
            </div>
            <div class="stat-value counter" data-target="<?php echo $inProgressCourses; ?>">0</div>
            <div class="stat-label">In Progress</div>
        </div>
    </div>

    <section class="learning-command-center mb-8">
        <div class="learning-command-shell">
            <div class="learning-command-primary">
                <div class="learning-command-kicker">
                    <span class="learning-command-kicker__pill">
                        <i class="fas fa-bullseye"></i>
                        <?php echo htmlspecialchars($primaryEyebrow, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8'); ?>
                    </span>
                    <span class="learning-command-status"><?php echo htmlspecialchars($primaryStatusLabel, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8'); ?></span>
                </div>

                <div class="learning-command-copy">
                    <h2><?php echo htmlspecialchars($primaryTitle, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8'); ?></h2>
                    <p><?php echo htmlspecialchars($primaryDescription, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8'); ?></p>
                </div>

                <?php if ($primaryFocus !== 'start'): ?>
                    <div class="learning-command-progress">
                        <div class="learning-command-progress__header">
                            <span>Current progress</span>
                            <strong><?php echo (int) $primaryProgress; ?>%</strong>
                        </div>
                        <div class="learning-command-progress__bar">
                            <div class="learning-command-progress__fill" style="width: <?php echo (int) $primaryProgress; ?>%"></div>
                        </div>
                    </div>
                <?php endif; ?>

                <div class="learning-command-meta">
                    <?php foreach ($primaryMetaItems as $meta): ?>
                        <div class="learning-meta-item">
                            <span class="learning-meta-item__label"><?php echo htmlspecialchars((string) ($meta['label'] ?? '')); ?></span>
                            <strong><?php echo htmlspecialchars((string) ($meta['value'] ?? '')); ?></strong>
                        </div>
                    <?php endforeach; ?>
                </div>

                <div class="learning-command-actions">
                    <a href="<?php echo htmlspecialchars($primaryCourseUrl, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8'); ?>" class="learning-command-btn learning-command-btn--primary">
                        <i class="<?php echo htmlspecialchars($primaryActionIcon, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8'); ?>"></i>
                        <?php echo htmlspecialchars($primaryActionLabel, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8'); ?>
                    </a>
                    <?php if ($primarySecondaryHref !== '' && $primarySecondaryLabel !== ''): ?>
                        <a href="<?php echo htmlspecialchars($primarySecondaryHref, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8'); ?>" class="learning-command-btn learning-command-btn--secondary">
                            <i class="<?php echo htmlspecialchars($primarySecondaryIcon, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8'); ?>"></i>
                            <?php echo htmlspecialchars($primarySecondaryLabel, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8'); ?>
                        </a>
                    <?php endif; ?>
                </div>
            </div>

            <aside class="learning-command-next">
                <div class="learning-command-next__header">
                    <h3><i class="fas fa-list-check text-blue-500"></i> Next Best Steps</h3>
                    <p>Keep the next move obvious and lightweight.</p>
                </div>

                <div class="learning-step-list">
                    <?php foreach ($nextBestSteps as $step): ?>
                        <article class="learning-step-card learning-step-card--<?php echo htmlspecialchars((string) ($step['tone'] ?? 'slate')); ?>">
                            <div class="learning-step-card__icon">
                                <i class="<?php echo htmlspecialchars((string) ($step['icon'] ?? 'fas fa-arrow-right')); ?>"></i>
                            </div>
                            <div class="learning-step-card__body">
                                <h4><?php echo htmlspecialchars((string) ($step['title'] ?? 'Next step')); ?></h4>
                                <p><?php echo htmlspecialchars((string) ($step['description'] ?? '')); ?></p>
                                <a href="<?php echo htmlspecialchars((string) ($step['url'] ?? 'courses.php')); ?>" class="learning-step-card__link">
                                    <?php echo htmlspecialchars((string) ($step['cta'] ?? 'Open')); ?>
                                    <i class="fas fa-arrow-right"></i>
                                </a>
                            </div>
                        </article>
                    <?php endforeach; ?>
                </div>
            </aside>
        </div>
    </section>

    <!-- Charts Row -->
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6 mb-8">
        <!-- Progress Chart -->
        <div class="chart-card lg:col-span-2">
            <h3><i class="fas fa-chart-line text-green-500"></i> Your Learning Progress (Last 7 Days)</h3>
            <div class="chart-wrapper">
                <?php
                $hasProgressData = array_sum($chartProgressData) > 0;
                if ($hasProgressData): ?>
                    <canvas id="progressChart"></canvas>
                <?php else: ?>
                    <div class="chart-empty-state">
                        <i class="fas fa-chart-line"></i>
                        <p>No activity data yet</p>
                        <p class="text-xs mt-1">Start learning to see your progress here!</p>
                    </div>
                <?php endif; ?>
            </div>
        </div>

        <!-- Course Status Chart -->
        <div class="chart-card">
            <h3><i class="fas fa-chart-pie text-blue-500"></i> Course Status</h3>
            <div class="chart-wrapper">
                <?php if (!empty($statusLabels)): ?>
                    <canvas id="statusChart"></canvas>
                <?php else: ?>
                    <div class="chart-empty-state">
                        <i class="fas fa-chart-pie"></i>
                        <p>No courses enrolled</p>
                        <p class="text-xs mt-1">Enroll in a course to get started!</p>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <!-- Quick Actions & Recent Courses -->
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6 mb-8">
        <!-- Quick Actions -->
        <div class="chart-card">
            <h3><i class="fas fa-bolt text-yellow-500"></i> Quick Actions</h3>
            <div class="grid grid-cols-2 gap-4 mt-4">
                <a href="courses.php" class="quick-action green">
                    <i class="fas fa-book text-green-500"></i>
                    <span class="font-medium">My Courses</span>
                </a>
                <a href="progress.php" class="quick-action blue">
                    <i class="fas fa-chart-line text-blue-500"></i>
                    <span class="font-medium">Progress</span>
                </a>
                <a href="notes.php" class="quick-action pink">
                    <i class="fas fa-note-sticky text-pink-500"></i>
                    <span class="font-medium">Study Notes</span>
                </a>
                <a href="../certificates/my_certificates.php" class="quick-action purple">
                    <i class="fas fa-certificate text-purple-500"></i>
                    <span class="font-medium">Certificates</span>
                </a>
                <a href="profile.php" class="quick-action orange">
                    <i class="fas fa-user text-orange-500"></i>
                    <span class="font-medium">Profile</span>
                </a>
            </div>
        </div>

        <!-- Recent Courses -->
        <div class="chart-card lg:col-span-2">
            <div class="flex items-center justify-between mb-4">
                <h3 class="mb-0"><i class="fas fa-history text-green-500"></i> Recent Courses</h3>
                <a href="courses.php" class="text-sm text-green-600 hover:text-green-800 font-medium">View All →</a>
            </div>

            <?php if (empty($recentCourses)): ?>
                <div class="empty-state">
                    <i class="fas fa-book-open text-gray-300"></i>
                    <h4 class="text-lg font-medium text-gray-700 mb-2">No Courses Yet</h4>
                    <p class="mb-4">Start your learning journey by enrolling in a course!</p>
                    <a href="courses.php"
                        class="inline-flex items-center px-4 py-2 bg-green-600 text-white rounded-lg hover:bg-green-700 transition">
                        <i class="fas fa-search mr-2"></i> Browse Courses
                    </a>
                </div>
            <?php else: ?>
                <div class="space-y-3">
                    <?php foreach ($recentCourses as $course):
                        $progress = (int) ($course['progress'] ?? 0);
                        $progressClass = $course['completion_status'] === 'completed' ? 'green' : ($progress >= 50 ? 'blue' : 'yellow');
                        $courseUrl = resolveStudentCourseUrl((int) $course['id'], $course['directory_name'] ?? '');
                        $recentActivityLabel = $formatDashboardRelativeDate($course['last_activity'] ?? $course['completion_date'] ?? $course['enrollment_date'] ?? '', 'Recently');
                        ?>
                        <div class="course-card">
                            <div class="flex items-center justify-between">
                                <div class="flex-1">
                                    <h4 class="font-medium text-gray-900"><?php echo htmlspecialchars($course['title'], ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8'); ?></h4>
                                    <p class="text-sm text-gray-500">
                                        <?php echo htmlspecialchars($course['category'] ?? 'General', ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8'); ?>
                                    </p>
                                    <p class="text-xs text-slate-500 mt-1">
                                        <i class="fas fa-clock mr-1"></i>
                                        <?php echo ($course['completion_status'] === 'completed' ? 'Completed ' : 'Last active ') . htmlspecialchars($recentActivityLabel, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8'); ?>
                                    </p>
                                </div>
                                <div class="flex items-center gap-3">
                                    <?php if ($course['completion_status'] === 'completed'): ?>
                                        <span class="px-3 py-1 bg-green-100 text-green-700 rounded-full text-xs font-medium">
                                            <i class="fas fa-check mr-1"></i>Completed
                                        </span>
                                    <?php else: ?>
                                        <span class="text-sm font-medium text-gray-700"><?php echo $progress; ?>%</span>
                                    <?php endif; ?>
                                    <a href="<?php echo htmlspecialchars($course['completion_status'] === 'completed' ? $buildQuickReviewUrl($courseUrl, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') : $courseUrl); ?>"
                                        class="px-3 py-1 bg-green-600 text-white rounded-lg text-sm hover:bg-green-700 transition">
                                        <?php echo $course['completion_status'] === 'completed' ? 'Review' : 'Continue'; ?>
                                    </a>
                                </div>
                            </div>
                            <?php if ($course['completion_status'] !== 'completed'): ?>
                                <div class="course-progress-bar">
                                    <div class="course-progress-fill <?php echo $progressClass; ?>"
                                        style="width: <?php echo $progress; ?>%"></div>
                                </div>
                            <?php endif; ?>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </div>
    </div>

    <?php if ($bookmarkFeatureAvailable): ?>
        <div class="chart-card pearl-library-card mb-8" id="clinical-pearls">
            <div class="flex items-center justify-between mb-4">
                <h3 class="mb-0"><i class="fas fa-bookmark text-blue-500"></i> My Clinical Pearls</h3>
                <div class="flex items-center gap-3">
                    <span class="text-sm text-slate-500">Saved reference slides</span>
                    <a href="clinical_pearls.php" class="text-sm text-blue-600 hover:text-blue-800 font-semibold">View All →</a>
                </div>
            </div>

            <?php if (empty($clinicalPearls)): ?>
                <div class="empty-state">
                    <i class="fas fa-bookmark text-gray-300"></i>
                    <h4 class="text-lg font-medium text-gray-700 mb-2">No Saved Pearls Yet</h4>
                    <p class="mb-4">Save important slides from shell courses to build your own quick-reference library.</p>
                </div>
            <?php else: ?>
                <div class="pearl-grid">
                    <?php foreach ($clinicalPearls as $pearl): ?>
                        <?php
                        $savedAt = $pearl['updated_at'] ?: ($pearl['created_at'] ?? '');
                        $savedLabel = $savedAt ? date('M j', strtotime($savedAt)) : 'Saved';
                        ?>
                        <article class="pearl-card">
                            <div class="pearl-card__meta">
                                <span class="pearl-kind"><?php echo htmlspecialchars((string) ($pearl['slide_kind_label'] ?? 'Clinical Pearl')); ?></span>
                                <span class="pearl-date"><?php echo htmlspecialchars($savedLabel, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8'); ?></span>
                            </div>
                            <h4 class="pearl-title"><?php echo htmlspecialchars((string) ($pearl['nav_label'] ?? 'Saved Slide')); ?></h4>
                            <p class="pearl-course"><?php echo htmlspecialchars((string) ($pearl['course_title'] ?? 'Course')); ?></p>
                            <div class="pearl-card__footer">
                                <span class="pearl-slide-index">
                                    <?php if (!empty($pearl['slide_index'])): ?>
                                        Slide <?php echo (int) $pearl['slide_index']; ?>
                                    <?php else: ?>
                                        Saved Slide
                                    <?php endif; ?>
                                </span>
                                <a href="<?php echo htmlspecialchars((string) ($pearl['launch_url'] ?? 'courses.php')); ?>"
                                    class="pearl-open-link">
                                    Open Pearl <i class="fas fa-arrow-up-right-from-square"></i>
                                </a>
                            </div>
                        </article>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </div>
    <?php endif; ?>

    <?php if ($notesFeatureAvailable): ?>
        <div class="chart-card pearl-library-card mb-8" id="study-notes-dashboard">
            <div class="flex items-center justify-between mb-4">
                <h3 class="mb-0"><i class="fas fa-note-sticky text-pink-500"></i> Study Notes</h3>
                <div class="flex items-center gap-3">
                    <span class="text-sm text-slate-500">Your own words, saved for review</span>
                    <a href="notes.php" class="text-sm text-pink-600 hover:text-pink-800 font-semibold">View All →</a>
                </div>
            </div>

            <?php if (empty($studyNotes)): ?>
                <div class="empty-state">
                    <i class="fas fa-note-sticky text-gray-300"></i>
                    <h4 class="text-lg font-medium text-gray-700 mb-2">No Study Notes Yet</h4>
                    <p class="mb-4">Open any course and use the Notes tool to capture what matters in your own words.</p>
                </div>
            <?php else: ?>
                <div class="study-notes-dashboard-grid">
                    <?php foreach ($studyNotes as $note): ?>
                        <?php
                        $noteUpdatedLabel = $formatDashboardRelativeDate($note['updated_at'] ?? $note['created_at'] ?? '', 'Recently');
                        $scopeBadge = ($note['scope_type'] ?? '') === 'course'
                            ? 'Course Note'
                            : (!empty($note['slide_index']) ? 'Slide ' . (int) $note['slide_index'] : 'Slide Note');
                        ?>
                        <article class="study-note-preview-card">
                            <div class="study-note-preview-card__meta">
                                <span class="study-note-preview-card__badge"><?php echo htmlspecialchars($scopeBadge, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8'); ?></span>
                                <span class="study-note-preview-card__time"><?php echo htmlspecialchars($noteUpdatedLabel, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8'); ?></span>
                            </div>
                            <h4><?php echo htmlspecialchars((string) ($note['nav_label'] ?? 'Study Note')); ?></h4>
                            <p class="study-note-preview-card__course"><?php echo htmlspecialchars((string) ($note['course_title'] ?? 'Course')); ?></p>
                            <p class="study-note-preview-card__excerpt"><?php echo htmlspecialchars((string) ($note['note_excerpt'] ?? '')); ?></p>
                            <div class="study-note-preview-card__actions">
                                <a href="<?php echo htmlspecialchars((string) ($note['edit_url'] ?? 'notes.php')); ?>" class="study-note-preview-card__link">
                                    Edit in course <i class="fas fa-arrow-right"></i>
                                </a>
                            </div>
                        </article>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </div>
    <?php endif; ?>

    <?php if ($questionAttemptsFeatureAvailable): ?>
        <div class="chart-card pearl-library-card mb-8" id="weak-topic-review">
            <div class="flex items-center justify-between mb-4">
                <h3 class="mb-0"><i class="fas fa-brain text-amber-500"></i> Review Missed Questions</h3>
                <div class="flex items-center gap-3">
                    <span class="text-sm text-slate-500">Only questions whose latest attempt is still incorrect</span>
                </div>
            </div>

            <?php if (empty($weakQuestionReview)): ?>
                <div class="empty-state">
                    <i class="fas fa-circle-check text-gray-300"></i>
                    <h4 class="text-lg font-medium text-gray-700 mb-2">No Unresolved Misses</h4>
                    <p class="mb-4">When you miss a shell-course question, we’ll hold it here until you get it right on a later pass.</p>
                </div>
            <?php else: ?>
                <div class="weak-question-grid">
                    <?php foreach ($weakQuestionReview as $question): ?>
                        <?php
                        $questionUpdatedLabel = $formatDashboardRelativeDate($question['created_at'] ?? '', 'Recently');
                        $slideBadge = !empty($question['slide_index'])
                            ? 'Slide ' . (int) $question['slide_index']
                            : 'Knowledge Check';
                        ?>
                        <article class="weak-question-card">
                            <div class="weak-question-card__meta">
                                <span class="weak-question-card__badge"><?php echo htmlspecialchars($slideBadge, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8'); ?></span>
                                <span class="weak-question-card__time"><?php echo htmlspecialchars($questionUpdatedLabel, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8'); ?></span>
                            </div>
                            <h4><?php echo htmlspecialchars((string) ($question['nav_label'] ?? 'Missed Question')); ?></h4>
                            <p class="weak-question-card__course"><?php echo htmlspecialchars((string) ($question['course_title'] ?? 'Course')); ?></p>
                            <p class="weak-question-card__prompt"><?php echo htmlspecialchars((string) ($question['question_excerpt'] ?? '')); ?></p>
                            <div class="weak-question-card__answer">
                                <span class="weak-question-card__answer-label">Best answer</span>
                                <strong><?php echo htmlspecialchars((string) ($question['correct_answer_label'] ?? '')); ?></strong>
                            </div>
                            <?php if (!empty($question['explanation_excerpt'])): ?>
                                <p class="weak-question-card__explanation"><?php echo htmlspecialchars((string) ($question['explanation_excerpt'] ?? '')); ?></p>
                            <?php endif; ?>
                            <div class="weak-question-card__actions">
                                <a href="<?php echo htmlspecialchars((string) ($question['launch_url'] ?? 'courses.php')); ?>" class="weak-question-card__link">
                                    Reopen in course <i class="fas fa-arrow-right"></i>
                                </a>
                            </div>
                        </article>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </div>
    <?php endif; ?>
</div>

<script>
    // Animated Counter
    document.addEventListener('DOMContentLoaded', function () {
        const counters = document.querySelectorAll('.counter');
        const speed = 200;
        let progressChart = null;
        let statusChart = null;

        counters.forEach(counter => {
            const target = +counter.getAttribute('data-target');
            const increment = target / speed;

            const updateCount = () => {
                const count = +counter.innerText;
                if (count < target) {
                    counter.innerText = Math.ceil(count + increment);
                    setTimeout(updateCount, 1);
                } else {
                    counter.innerText = target.toLocaleString();
                }
            };
            updateCount();
        });

        function getChartThemeColors() {
            const isDark = document.documentElement.getAttribute('data-theme') === 'dark';
            return {
                grid: isDark ? 'rgba(148, 163, 184, 0.22)' : 'rgba(0, 0, 0, 0.05)',
                ticks: isDark ? '#cbd5e1' : '#64748b',
                legend: isDark ? '#cbd5e1' : '#475569',
                pointBorder: isDark ? '#0f172a' : '#ffffff'
            };
        }

        // Progress Chart
        <?php if ($hasProgressData): ?>
            const progressCtx = document.getElementById('progressChart').getContext('2d');
            progressChart = new Chart(progressCtx, {
                type: 'line',
                data: {
                    labels: <?php echo json_encode($chartLabels); ?>,
                    datasets: [{
                        label: 'Progress %',
                        data: <?php echo json_encode($chartProgressData); ?>,
                        borderColor: '#10B981',
                        backgroundColor: 'rgba(16, 185, 129, 0.1)',
                        borderWidth: 3,
                        fill: true,
                        tension: 0.4,
                        pointBackgroundColor: '#10B981',
                        pointBorderColor: '#ffffff',
                        pointBorderWidth: 2,
                        pointRadius: 6,
                        pointHoverRadius: 8
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        legend: {
                            display: false
                        }
                    },
                    scales: {
                        y: {
                            beginAtZero: true,
                            max: 100,
                            grid: {
                                color: 'rgba(0, 0, 0, 0.05)'
                            },
                            ticks: {
                                callback: function (value) {
                                    return value + '%';
                                }
                            }
                        },
                        x: {
                            grid: {
                                display: false
                            }
                        }
                    }
                }
            });
        <?php endif; ?>

        // Status Chart
        <?php if (!empty($statusLabels)): ?>
            const statusCtx = document.getElementById('statusChart').getContext('2d');
            statusChart = new Chart(statusCtx, {
                type: 'doughnut',
                data: {
                    labels: <?php echo json_encode($statusLabels); ?>,
                    datasets: [{
                        data: <?php echo json_encode($statusData); ?>,
                        backgroundColor: ['#10B981', '#3B82F6', '#F59E0B', '#EF4444'],
                        borderWidth: 0,
                        hoverOffset: 10
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    cutout: '60%',
                    plugins: {
                        legend: {
                            position: 'bottom',
                            labels: {
                                usePointStyle: true,
                                padding: 15
                            }
                        }
                    }
                }
            });
        <?php endif; ?>

        function applyChartTheme() {
            const colors = getChartThemeColors();

            if (progressChart) {
                progressChart.options.scales.y.grid.color = colors.grid;
                progressChart.options.scales.y.ticks.color = colors.ticks;
                progressChart.options.scales.x.ticks.color = colors.ticks;
                progressChart.data.datasets[0].pointBorderColor = colors.pointBorder;
                progressChart.update('none');
            }

            if (statusChart) {
                statusChart.options.plugins.legend.labels.color = colors.legend;
                statusChart.update('none');
            }
        }

        applyChartTheme();

        const themeObserver = new MutationObserver(function () {
            applyChartTheme();
        });

        themeObserver.observe(document.documentElement, {
            attributes: true,
            attributeFilter: ['data-theme', 'class']
        });
    });
</script>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
