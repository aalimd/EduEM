<?php
/** @note PHP 8.4+ runtime target (EduBasic modernization) */
require_once __DIR__ . '/../bootstrap.php';
require_once __DIR__ . '/../includes/course_bookmarks.php';

$pageTitle = 'My Clinical Pearls';
$user = getCurrentUser();

requireFullActivation();
$user = getCurrentUser();

if (!$user || strtolower((string) ($user['role'] ?? '')) !== 'student') {
    header('Location: ../auth/login.php');
    exit;
}

$db = getDB();
$bookmarkFeatureAvailable = courseBookmarksTableExists($db);
$pearls = [];
$courseFilters = [];
$kindFilters = [];
$totalPearls = 0;
$uniqueCourses = 0;
$latestSavedLabel = 'No saves yet';

$formatSavedLabel = static function ($rawValue, $fallback = 'Recently saved') {
    $rawValue = trim((string) $rawValue);
    if ($rawValue === '') {
        return $fallback;
    }

    try {
        return (new DateTime($rawValue))->format('M j, Y');
    } catch (Exception $e) {
        return $fallback;
    }
};

$buildSearchHaystack = static function (array $pearl): string {
    $value = trim((string) (($pearl['nav_label'] ?? '') . ' ' . ($pearl['course_title'] ?? '')));
    if ($value === '') {
        return '';
    }

    if (function_exists('mb_strtolower')) {
        return mb_strtolower($value, 'UTF-8');
    }

    return strtolower($value);
};

if ($bookmarkFeatureAvailable) {
    $pearls = getCourseSlideBookmarks($db, (int) $user['id'], null, 250);
    $totalPearls = count($pearls);

    $courseMap = [];
    $kindMap = [];

    foreach ($pearls as $pearl) {
        $courseId = (int) ($pearl['course_id'] ?? 0);
        $courseTitle = trim((string) ($pearl['course_title'] ?? 'Course'));
        if ($courseId > 0 && $courseTitle !== '') {
            $courseMap[$courseId] = $courseTitle;
        }

        $kindKey = trim((string) ($pearl['slide_kind'] ?? 'content'));
        $kindLabel = trim((string) ($pearl['slide_kind_label'] ?? 'Clinical Pearl'));
        if ($kindKey !== '' && $kindLabel !== '') {
            $kindMap[$kindKey] = $kindLabel;
        }
    }

    asort($courseMap, SORT_NATURAL | SORT_FLAG_CASE);
    asort($kindMap, SORT_NATURAL | SORT_FLAG_CASE);

    $courseFilters = $courseMap;
    $kindFilters = $kindMap;
    $uniqueCourses = count($courseMap);

    if (!empty($pearls)) {
        $latestSavedLabel = $formatSavedLabel($pearls[0]['updated_at'] ?? $pearls[0]['created_at'] ?? '', 'Recently saved');
    }
}

require_once __DIR__ . '/../includes/header.php';
?>

<link rel="stylesheet" href="<?php echo htmlspecialchars(asset_url('assets/css/clinical-pearls.css', $basePath), ENT_QUOTES); ?>">

<div class="pearls-page">
    <section class="pearls-hero">
        <div class="pearls-hero__copy">
            <span class="pearls-kicker">
                <i class="fas fa-bookmark"></i>
                My Clinical Pearls
            </span>
            <h1>Build your personal quick-reference library.</h1>
            <p>Every saved slide becomes a fast review point you can reopen directly inside the course. Keep the best red flags, algorithms, and pearls close without searching through full modules again.</p>
        </div>

        <div class="pearls-hero__stats">
            <div class="pearls-stat">
                <span class="pearls-stat__label">Saved slides</span>
                <strong id="pearls-total-count"><?php echo $totalPearls; ?></strong>
            </div>
            <div class="pearls-stat">
                <span class="pearls-stat__label">Courses covered</span>
                <strong id="pearls-course-count"><?php echo $uniqueCourses; ?></strong>
            </div>
            <div class="pearls-stat">
                <span class="pearls-stat__label">Latest save</span>
                <strong id="pearls-latest-save"><?php echo htmlspecialchars($latestSavedLabel, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8'); ?></strong>
            </div>
        </div>
    </section>

    <?php if (!$bookmarkFeatureAvailable): ?>
        <section class="pearls-surface pearls-empty-shell">
            <div class="pearls-empty-state">
                <div class="pearls-empty-state__icon">
                    <i class="fas fa-bookmark"></i>
                </div>
                <h2>Clinical Pearls are not available yet</h2>
                <p>The bookmark table is not present in this environment, so the study library cannot load yet.</p>
                <a href="dashboard.php" class="pearls-btn pearls-btn--primary">
                    <i class="fas fa-arrow-left"></i>
                    Back to Dashboard
                </a>
            </div>
        </section>
    <?php else: ?>
        <section class="pearls-surface">
            <div class="pearls-toolbar">
                <div class="pearls-search">
                    <i class="fas fa-search"></i>
                    <input type="search" id="pearls-search" placeholder="Search by slide title or course...">
                </div>

                <div class="pearls-filter-group">
                    <label class="pearls-filter">
                        <span>Course</span>
                        <select id="pearls-course-filter">
                            <option value="">All courses</option>
                            <?php foreach ($courseFilters as $courseId => $courseTitle): ?>
                                <option value="<?php echo (int) $courseId; ?>"><?php echo htmlspecialchars($courseTitle, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8'); ?></option>
                            <?php endforeach; ?>
                        </select>
                    </label>

                    <label class="pearls-filter">
                        <span>Type</span>
                        <select id="pearls-kind-filter">
                            <option value="">All types</option>
                            <?php foreach ($kindFilters as $kindKey => $kindLabel): ?>
                                <option value="<?php echo htmlspecialchars($kindKey, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8'); ?>"><?php echo htmlspecialchars($kindLabel, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8'); ?></option>
                            <?php endforeach; ?>
                        </select>
                    </label>
                </div>
            </div>

            <?php if (empty($pearls)): ?>
                <div class="pearls-empty-state">
                    <div class="pearls-empty-state__icon">
                        <i class="fas fa-bookmark"></i>
                    </div>
                    <h2>No saved pearls yet</h2>
                    <p>When you save important slides inside a course, they’ll appear here as your personal quick-reference library.</p>
                    <div class="pearls-empty-state__actions">
                        <a href="courses.php" class="pearls-btn pearls-btn--primary">
                            <i class="fas fa-compass"></i>
                            Browse Courses
                        </a>
                        <a href="dashboard.php" class="pearls-btn pearls-btn--secondary">
                            <i class="fas fa-arrow-left"></i>
                            Back to Dashboard
                        </a>
                    </div>
                </div>
            <?php else: ?>
                <div class="pearls-results-meta">
                    <span id="pearls-visible-count"><?php echo $totalPearls; ?></span>
                    <span>pearls visible</span>
                </div>

                <div class="pearls-grid" id="pearls-grid">
                    <?php foreach ($pearls as $pearl): ?>
                        <?php
                        $savedLabel = $formatSavedLabel($pearl['updated_at'] ?? $pearl['created_at'] ?? '', 'Recently saved');
                        $slideIndex = !empty($pearl['slide_index']) ? 'Slide ' . (int) $pearl['slide_index'] : 'Saved slide';
                        $searchHaystack = $buildSearchHaystack($pearl);
                        ?>
                        <article
                            class="pearl-library-card-v2"
                            data-pearl-card
                            data-course-id="<?php echo (int) ($pearl['course_id'] ?? 0); ?>"
                            data-kind="<?php echo htmlspecialchars((string) ($pearl['slide_kind'] ?? 'content')); ?>"
                            data-search="<?php echo htmlspecialchars($searchHaystack, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8'); ?>"
                            data-saved-label="<?php echo htmlspecialchars($savedLabel, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8'); ?>"
                        >
                            <div class="pearl-library-card-v2__top">
                                <div class="pearl-library-card-v2__meta">
                                    <span class="pearl-badge"><?php echo htmlspecialchars((string) ($pearl['slide_kind_label'] ?? 'Clinical Pearl')); ?></span>
                                    <span class="pearl-saved-date"><?php echo htmlspecialchars($savedLabel, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8'); ?></span>
                                </div>
                                <button
                                    type="button"
                                    class="pearl-remove-btn"
                                    data-remove-pearl
                                    data-course-id="<?php echo (int) ($pearl['course_id'] ?? 0); ?>"
                                    data-slide-id="<?php echo htmlspecialchars((string) ($pearl['slide_id'] ?? '')); ?>"
                                    data-slide-kind="<?php echo htmlspecialchars((string) ($pearl['slide_kind'] ?? 'content')); ?>"
                                    data-nav-label="<?php echo htmlspecialchars((string) ($pearl['nav_label'] ?? 'Saved Slide')); ?>"
                                    data-slide-index="<?php echo htmlspecialchars((string) ($pearl['slide_index'] ?? '')); ?>"
                                    aria-label="Remove saved pearl"
                                    title="Remove saved pearl"
                                >
                                    <i class="fas fa-bookmark"></i>
                                </button>
                            </div>

                            <div class="pearl-library-card-v2__body">
                                <h3><?php echo htmlspecialchars((string) ($pearl['nav_label'] ?? 'Saved Slide')); ?></h3>
                                <p class="pearl-library-card-v2__course"><?php echo htmlspecialchars((string) ($pearl['course_title'] ?? 'Course')); ?></p>
                                <div class="pearl-library-card-v2__details">
                                    <span><i class="fas fa-layer-group"></i> <?php echo htmlspecialchars($slideIndex, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8'); ?></span>
                                    <span><i class="fas fa-folder-open"></i> <?php echo htmlspecialchars((string) ($pearl['category'] ?? 'General')); ?></span>
                                </div>
                            </div>

                            <div class="pearl-library-card-v2__actions">
                                <a href="<?php echo htmlspecialchars((string) ($pearl['launch_url'] ?? 'courses.php')); ?>" class="pearls-btn pearls-btn--primary pearls-btn--compact">
                                    <i class="fas fa-arrow-up-right-from-square"></i>
                                    Open exact slide
                                </a>
                            </div>
                        </article>
                    <?php endforeach; ?>
                </div>

                <div class="pearls-empty-state pearls-empty-state--filtered hidden" id="pearls-filter-empty">
                    <div class="pearls-empty-state__icon">
                        <i class="fas fa-filter"></i>
                    </div>
                    <h2>No pearls match this filter</h2>
                    <p>Try a different course or clear the search to see your saved learning points again.</p>
                </div>

                <div class="pearls-empty-state hidden" id="pearls-library-empty">
                    <div class="pearls-empty-state__icon">
                        <i class="fas fa-bookmark"></i>
                    </div>
                    <h2>Your study library is empty now</h2>
                    <p>Save another slide from a course whenever you want to rebuild your quick-reference library.</p>
                    <div class="pearls-empty-state__actions">
                        <a href="courses.php" class="pearls-btn pearls-btn--primary">
                            <i class="fas fa-compass"></i>
                            Browse Courses
                        </a>
                        <a href="dashboard.php" class="pearls-btn pearls-btn--secondary">
                            <i class="fas fa-arrow-left"></i>
                            Back to Dashboard
                        </a>
                    </div>
                </div>
            <?php endif; ?>
        </section>
    <?php endif; ?>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const searchInput = document.getElementById('pearls-search');
    const courseFilter = document.getElementById('pearls-course-filter');
    const kindFilter = document.getElementById('pearls-kind-filter');
    const grid = document.getElementById('pearls-grid');
    const cards = Array.from(document.querySelectorAll('[data-pearl-card]'));
    const visibleCount = document.getElementById('pearls-visible-count');
    const totalCount = document.getElementById('pearls-total-count');
    const courseCount = document.getElementById('pearls-course-count');
    const emptyFiltered = document.getElementById('pearls-filter-empty');
    const emptyLibrary = document.getElementById('pearls-library-empty');
    const latestSave = document.getElementById('pearls-latest-save');
    const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '';

    function updateSummary() {
        const activeCards = cards.filter(function (card) {
            return card.isConnected && !card.hasAttribute('hidden');
        });
        const existingCards = cards.filter(function (card) {
            return card.isConnected;
        });

        if (grid) {
            grid.classList.toggle('hidden', existingCards.length === 0);
        }

        if (emptyLibrary) {
            emptyLibrary.classList.toggle('hidden', existingCards.length !== 0);
        }

        if (visibleCount) {
            visibleCount.textContent = String(activeCards.length);
        }

        if (emptyFiltered) {
            emptyFiltered.classList.toggle('hidden', activeCards.length !== 0 || existingCards.length === 0);
        }

        if (courseCount) {
            const uniqueCourseIds = new Set(
                existingCards.map(function (node) {
                    return node.dataset.courseId || '';
                }).filter(Boolean)
            );
            courseCount.textContent = String(uniqueCourseIds.size);
        }

        if (latestSave) {
            latestSave.textContent = existingCards[0]?.dataset.savedLabel || 'No saves yet';
        }
    }

    function getCurrentTotalCount() {
        const existingCards = cards.filter(function (card) {
            return card.isConnected;
        });
        return existingCards.length;
    }

    function applyFilters() {
        const searchValue = (searchInput?.value || '').trim().toLowerCase();
        const courseValue = courseFilter?.value || '';
        const kindValue = kindFilter?.value || '';

        cards.forEach(function (card) {
            const matchesSearch = !searchValue || (card.dataset.search || '').includes(searchValue);
            const matchesCourse = !courseValue || (card.dataset.courseId || '') === courseValue;
            const matchesKind = !kindValue || (card.dataset.kind || '') === kindValue;
            card.hidden = !(matchesSearch && matchesCourse && matchesKind);
        });

        updateSummary();
    }

    searchInput?.addEventListener('input', applyFilters);
    courseFilter?.addEventListener('change', applyFilters);
    kindFilter?.addEventListener('change', applyFilters);

    document.addEventListener('click', async function (event) {
        const button = event.target.closest('[data-remove-pearl]');
        if (!button) {
            return;
        }

        event.preventDefault();

        if (!csrfToken) {
            window.alert('Security token missing. Please refresh and try again.');
            return;
        }

        if (button.disabled) {
            return;
        }

        const card = button.closest('[data-pearl-card]');
        if (!card) {
            return;
        }

        button.disabled = true;
        button.classList.add('is-removing');

        const formData = new FormData();
        formData.append('csrf_token', csrfToken);
        formData.append('course_id', button.dataset.courseId || '');
        formData.append('slide_id', button.dataset.slideId || '');
        formData.append('slide_kind', button.dataset.slideKind || 'content');
        formData.append('nav_label', button.dataset.navLabel || 'Saved Slide');
        formData.append('slide_index', button.dataset.slideIndex || '');

        try {
            const response = await fetch('../api/toggle_slide_bookmark.php', {
                method: 'POST',
                body: formData,
                credentials: 'same-origin'
            });

            const payload = await response.json();
            if (!response.ok || !payload || !payload.success) {
                throw new Error((payload && payload.message) || 'Could not remove saved pearl.');
            }

            if (payload.bookmarked) {
                throw new Error('The saved pearl could not be removed safely. Please refresh and try again.');
            }

            card.remove();
            if (totalCount) {
                totalCount.textContent = String(getCurrentTotalCount());
            }

            applyFilters();
        } catch (error) {
            window.alert(error.message || 'Could not remove saved pearl.');
            button.disabled = false;
            button.classList.remove('is-removing');
        }
    });

    updateSummary();
});
</script>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
