<?php
/** @note PHP 8.4+ runtime target (EduBasic modernization) */
require_once __DIR__ . '/../bootstrap.php';
require_once __DIR__ . '/../includes/student_notes.php';

$pageTitle = 'My Study Notes';
$user = getCurrentUser();

requireFullActivation();
$user = getCurrentUser();

if (!$user || strtolower((string) ($user['role'] ?? '')) !== 'student') {
    header('Location: ../auth/login.php');
    exit;
}

$db = getDB();
$notesFeatureAvailable = studentNotesTableExists($db);
$notes = [];
$courseFilters = [];
$scopeFilters = [
    'slide' => 'Slide Notes',
    'course' => 'Course Notes',
];
$totalNotes = 0;
$uniqueCourses = 0;
$latestNoteLabel = 'No notes yet';
$courseNotesCount = 0;

$formatSavedLabel = static function ($rawValue, $fallback = 'Recently updated') {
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

$buildSearchHaystack = static function (array $note): string {
    $value = trim((string) (
        ($note['nav_label'] ?? '') . ' ' .
        ($note['course_title'] ?? '') . ' ' .
        ($note['note_excerpt'] ?? '') . ' ' .
        ($note['scope_label'] ?? '')
    ));

    if ($value === '') {
        return '';
    }

    if (function_exists('mb_strtolower')) {
        return mb_strtolower($value, 'UTF-8');
    }

    return strtolower($value);
};

if ($notesFeatureAvailable) {
    $notes = getStudentNotes($db, (int) $user['id'], null, 250);
    $totalNotes = count($notes);

    $courseMap = [];
    foreach ($notes as $note) {
        $courseId = (int) ($note['course_id'] ?? 0);
        $courseTitle = trim((string) ($note['course_title'] ?? 'Course'));
        if ($courseId > 0 && $courseTitle !== '') {
            $courseMap[$courseId] = $courseTitle;
        }

        if (($note['scope_type'] ?? '') === 'course') {
            $courseNotesCount++;
        }
    }

    asort($courseMap, SORT_NATURAL | SORT_FLAG_CASE);
    $courseFilters = $courseMap;
    $uniqueCourses = count($courseMap);

    if (!empty($notes)) {
        $latestNoteLabel = $formatSavedLabel($notes[0]['updated_at'] ?? $notes[0]['created_at'] ?? '', 'Recently updated');
    }
}

$prefillCourseId = isset($_GET['course_id']) ? (int) $_GET['course_id'] : 0;
$prefillScope = isset($_GET['scope']) ? studentNoteNormalizeScopeType((string) $_GET['scope']) : '';

require_once __DIR__ . '/../includes/header.php';
?>

<link rel="stylesheet" href="<?php echo htmlspecialchars(asset_url('assets/css/student-notes.css', $basePath), ENT_QUOTES); ?>">

<div class="study-notes-page">
    <section class="study-notes-hero">
        <div class="study-notes-hero__copy">
            <span class="study-notes-kicker">
                <i class="fas fa-note-sticky"></i>
                My Study Notes
            </span>
            <h1>Keep your own course memory, not just course progress.</h1>
            <p>Capture what matters in your own words, reopen it later, and jump back to the exact course context when you want a fast refresher.</p>
        </div>

        <div class="study-notes-hero__stats">
            <div class="study-notes-stat">
                <span class="study-notes-stat__label">Saved notes</span>
                <strong id="notes-total-count"><?php echo $totalNotes; ?></strong>
            </div>
            <div class="study-notes-stat">
                <span class="study-notes-stat__label">Courses covered</span>
                <strong id="notes-course-count"><?php echo $uniqueCourses; ?></strong>
            </div>
            <div class="study-notes-stat">
                <span class="study-notes-stat__label">Course notes</span>
                <strong id="notes-course-note-count"><?php echo $courseNotesCount; ?></strong>
            </div>
            <div class="study-notes-stat">
                <span class="study-notes-stat__label">Latest update</span>
                <strong id="notes-latest-label"><?php echo htmlspecialchars($latestNoteLabel, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8'); ?></strong>
            </div>
        </div>
    </section>

    <?php if (!$notesFeatureAvailable): ?>
        <section class="study-notes-surface study-notes-empty-shell">
            <div class="study-notes-empty-state">
                <div class="study-notes-empty-state__icon">
                    <i class="fas fa-note-sticky"></i>
                </div>
                <h2>Study Notes are not available yet</h2>
                <p>The notes table is not present in this environment, so personal notes cannot load yet.</p>
                <a href="dashboard.php" class="study-notes-btn study-notes-btn--primary">
                    <i class="fas fa-arrow-left"></i>
                    Back to Dashboard
                </a>
            </div>
        </section>
    <?php else: ?>
        <section class="study-notes-surface">
            <div class="study-notes-toolbar">
                <div class="study-notes-search">
                    <i class="fas fa-search"></i>
                    <input type="search" id="notes-search" placeholder="Search by note text, slide title, or course...">
                </div>

                <div class="study-notes-filter-group">
                    <label class="study-notes-filter">
                        <span>Course</span>
                        <select id="notes-course-filter">
                            <option value="">All courses</option>
                            <?php foreach ($courseFilters as $courseId => $courseTitle): ?>
                                <option value="<?php echo (int) $courseId; ?>" <?php echo $prefillCourseId === (int) $courseId ? 'selected' : ''; ?>>
                                    <?php echo htmlspecialchars($courseTitle, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8'); ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </label>

                    <label class="study-notes-filter">
                        <span>Type</span>
                        <select id="notes-scope-filter">
                            <option value="">All note types</option>
                            <?php foreach ($scopeFilters as $scopeKey => $scopeLabel): ?>
                                <option value="<?php echo htmlspecialchars($scopeKey, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8'); ?>" <?php echo $prefillScope === $scopeKey ? 'selected' : ''; ?>>
                                    <?php echo htmlspecialchars($scopeLabel, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8'); ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </label>
                </div>
            </div>

            <?php if (empty($notes)): ?>
                <div class="study-notes-empty-state">
                    <div class="study-notes-empty-state__icon">
                        <i class="fas fa-note-sticky"></i>
                    </div>
                    <h2>No study notes yet</h2>
                    <p>Open any course and use the new Notes tool to capture what matters in your own words.</p>
                    <div class="study-notes-empty-state__actions">
                        <a href="courses.php" class="study-notes-btn study-notes-btn--primary">
                            <i class="fas fa-compass"></i>
                            Browse Courses
                        </a>
                        <a href="dashboard.php" class="study-notes-btn study-notes-btn--secondary">
                            <i class="fas fa-arrow-left"></i>
                            Back to Dashboard
                        </a>
                    </div>
                </div>
            <?php else: ?>
                <div class="study-notes-results-meta">
                    <span id="notes-visible-count"><?php echo $totalNotes; ?></span>
                    <span>notes visible</span>
                </div>

                <div class="study-notes-grid" id="study-notes-grid">
                    <?php foreach ($notes as $note): ?>
                        <?php
                        $updatedLabel = $formatSavedLabel($note['updated_at'] ?? $note['created_at'] ?? '', 'Recently updated');
                        $searchHaystack = $buildSearchHaystack($note);
                        $scopeDescriptor = ($note['scope_type'] ?? '') === 'course'
                            ? 'Course overview'
                            : (!empty($note['slide_index']) ? 'Slide ' . (int) $note['slide_index'] : 'Slide note');
                        ?>
                        <article
                            class="study-note-card"
                            data-note-card
                            data-course-id="<?php echo (int) ($note['course_id'] ?? 0); ?>"
                            data-scope="<?php echo htmlspecialchars((string) ($note['scope_type'] ?? 'slide')); ?>"
                            data-search="<?php echo htmlspecialchars($searchHaystack, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8'); ?>"
                            data-updated-label="<?php echo htmlspecialchars($updatedLabel, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8'); ?>"
                        >
                            <div class="study-note-card__top">
                                <div class="study-note-card__meta">
                                    <span class="study-note-badge"><?php echo htmlspecialchars((string) ($note['scope_label'] ?? 'Study Note')); ?></span>
                                    <span class="study-note-date"><?php echo htmlspecialchars($updatedLabel, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8'); ?></span>
                                </div>
                                <button
                                    type="button"
                                    class="study-note-remove-btn"
                                    data-remove-note
                                    data-course-id="<?php echo (int) ($note['course_id'] ?? 0); ?>"
                                    data-scope-type="<?php echo htmlspecialchars((string) ($note['scope_type'] ?? 'slide')); ?>"
                                    data-slide-id="<?php echo htmlspecialchars((string) ($note['slide_id'] ?? '')); ?>"
                                    aria-label="Delete study note"
                                    title="Delete study note"
                                >
                                    <i class="fas fa-trash-can"></i>
                                </button>
                            </div>

                            <div class="study-note-card__body">
                                <h3><?php echo htmlspecialchars((string) ($note['nav_label'] ?? 'Study Note')); ?></h3>
                                <p class="study-note-card__course"><?php echo htmlspecialchars((string) ($note['course_title'] ?? 'Course')); ?></p>
                                <div class="study-note-card__details">
                                    <span><i class="fas fa-layer-group"></i> <?php echo htmlspecialchars($scopeDescriptor, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8'); ?></span>
                                    <span><i class="fas fa-folder-open"></i> <?php echo htmlspecialchars((string) ($note['category'] ?? 'General')); ?></span>
                                </div>
                                <p class="study-note-card__excerpt"><?php echo nl2br(htmlspecialchars((string) ($note['note_excerpt'] ?? ''))); ?></p>
                            </div>

                            <div class="study-note-card__actions">
                                <a href="<?php echo htmlspecialchars((string) ($note['launch_url'] ?? 'courses.php')); ?>" class="study-notes-btn study-notes-btn--secondary study-notes-btn--compact">
                                    <i class="fas fa-arrow-up-right-from-square"></i>
                                    Open
                                </a>
                                <a href="<?php echo htmlspecialchars((string) ($note['edit_url'] ?? 'courses.php')); ?>" class="study-notes-btn study-notes-btn--primary study-notes-btn--compact">
                                    <i class="fas fa-pen"></i>
                                    Edit in Course
                                </a>
                            </div>
                        </article>
                    <?php endforeach; ?>
                </div>

                <div class="study-notes-empty-state study-notes-empty-state--filtered hidden" id="study-notes-filter-empty">
                    <div class="study-notes-empty-state__icon">
                        <i class="fas fa-filter"></i>
                    </div>
                    <h2>No notes match this filter</h2>
                    <p>Try another course or clear the search to bring your notes back into view.</p>
                </div>

                <div class="study-notes-empty-state hidden" id="study-notes-library-empty">
                    <div class="study-notes-empty-state__icon">
                        <i class="fas fa-note-sticky"></i>
                    </div>
                    <h2>Your study notes library is empty now</h2>
                    <p>Create another note inside a course whenever you want to rebuild your personal reference set.</p>
                    <div class="study-notes-empty-state__actions">
                        <a href="courses.php" class="study-notes-btn study-notes-btn--primary">
                            <i class="fas fa-compass"></i>
                            Browse Courses
                        </a>
                        <a href="dashboard.php" class="study-notes-btn study-notes-btn--secondary">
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
    const searchInput = document.getElementById('notes-search');
    const courseFilter = document.getElementById('notes-course-filter');
    const scopeFilter = document.getElementById('notes-scope-filter');
    const grid = document.getElementById('study-notes-grid');
    const cards = Array.from(document.querySelectorAll('[data-note-card]'));
    const visibleCount = document.getElementById('notes-visible-count');
    const totalCount = document.getElementById('notes-total-count');
    const courseCount = document.getElementById('notes-course-count');
    const courseNoteCount = document.getElementById('notes-course-note-count');
    const emptyFiltered = document.getElementById('study-notes-filter-empty');
    const emptyLibrary = document.getElementById('study-notes-library-empty');
    const latestLabel = document.getElementById('notes-latest-label');
    const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '';

    function existingCards() {
        return cards.filter(function (card) {
            return card.isConnected;
        });
    }

    function updateSummary() {
        const currentCards = existingCards();
        const activeCards = currentCards.filter(function (card) {
            return !card.hidden;
        });

        if (grid) {
            grid.classList.toggle('hidden', currentCards.length === 0);
        }

        if (emptyLibrary) {
            emptyLibrary.classList.toggle('hidden', currentCards.length !== 0);
        }

        if (visibleCount) {
            visibleCount.textContent = String(activeCards.length);
        }

        if (totalCount) {
            totalCount.textContent = String(currentCards.length);
        }

        if (emptyFiltered) {
            emptyFiltered.classList.toggle('hidden', activeCards.length !== 0 || currentCards.length === 0);
        }

        if (courseCount) {
            const uniqueCourseIds = new Set(
                currentCards.map(function (node) {
                    return node.dataset.courseId || '';
                }).filter(Boolean)
            );
            courseCount.textContent = String(uniqueCourseIds.size);
        }

        if (courseNoteCount) {
            const notesOnly = currentCards.filter(function (node) {
                return (node.dataset.scope || '') === 'course';
            });
            courseNoteCount.textContent = String(notesOnly.length);
        }

        if (latestLabel) {
            latestLabel.textContent = currentCards[0]?.dataset.updatedLabel || 'No notes yet';
        }
    }

    function applyFilters() {
        const searchValue = (searchInput?.value || '').trim().toLowerCase();
        const courseValue = courseFilter?.value || '';
        const scopeValue = scopeFilter?.value || '';

        cards.forEach(function (card) {
            const matchesSearch = !searchValue || (card.dataset.search || '').includes(searchValue);
            const matchesCourse = !courseValue || (card.dataset.courseId || '') === courseValue;
            const matchesScope = !scopeValue || (card.dataset.scope || '') === scopeValue;
            card.hidden = !(matchesSearch && matchesCourse && matchesScope);
        });

        updateSummary();
    }

    searchInput?.addEventListener('input', applyFilters);
    courseFilter?.addEventListener('change', applyFilters);
    scopeFilter?.addEventListener('change', applyFilters);

    document.addEventListener('click', async function (event) {
        const button = event.target.closest('[data-remove-note]');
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

        const card = button.closest('[data-note-card]');
        if (!card) {
            return;
        }

        button.disabled = true;
        button.classList.add('is-removing');

        const formData = new FormData();
        formData.append('csrf_token', csrfToken);
        formData.append('course_id', button.dataset.courseId || '');
        formData.append('scope_type', button.dataset.scopeType || 'slide');
        formData.append('slide_id', button.dataset.slideId || '');

        try {
            const response = await fetch('../api/delete_student_note.php', {
                method: 'POST',
                body: formData,
                credentials: 'same-origin'
            });

            const payload = await response.json();
            if (!response.ok || !payload || !payload.success) {
                throw new Error((payload && payload.message) || 'Could not remove study note.');
            }

            card.remove();
            applyFilters();
        } catch (error) {
            window.alert(error.message || 'Could not remove study note.');
            button.disabled = false;
            button.classList.remove('is-removing');
        }
    });

    applyFilters();
});
</script>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
