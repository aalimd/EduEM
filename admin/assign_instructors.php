<?php
/** @note PHP 8.4+ runtime target (EduBasic modernization) */
/**
 * Bulk Instructor Assignment
 * Admin page for easily assigning instructors to courses with inline editing and bulk actions.
 */

require_once __DIR__ . '/../bootstrap.php';
checkRole('admin');
requireFullActivation();

require_once __DIR__ . '/../includes/audit_log.php';

$pageTitle = 'Assign Instructors';
$user = getCurrentUser();
$db = getDB();
$csrfToken = generateCSRFToken();

$success_message = '';
$error_message = '';

// ── Handle POST (AJAX single update & bulk update) ──────────────────────────
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $isAjax = !empty($_SERVER['HTTP_X_REQUESTED_WITH']) &&
        strtolower($_SERVER['HTTP_X_REQUESTED_WITH']) === 'xmlhttprequest';

    if (!isset($_POST['csrf_token']) || !validateCSRFToken($_POST['csrf_token'])) {
        if ($isAjax) {
            header('Content-Type: application/json');
            echo json_encode(['success' => false, 'message' => 'Security validation failed.']);
            exit;
        }
        $error_message = 'Security validation failed. Please try again.';
    } else {
        try {
            $action = $_POST['action'] ?? '';

            if ($action === 'assign_single') {
                // Single inline assignment
                $courseId = (int) ($_POST['course_id'] ?? 0);
                $instructorId = (int) ($_POST['instructor_id'] ?? 0);

                if ($courseId <= 0) {
                    throw new Exception('Invalid course ID');
                }

                // Verify course exists
                $stmt = $db->prepare("SELECT id, title, instructor_id FROM courses WHERE id = ?");
                $stmt->execute([$courseId]);
                $course = $stmt->fetch(PDO::FETCH_ASSOC);
                if (!$course) {
                    throw new Exception('Course not found');
                }

                $oldInstructorId = $course['instructor_id'];

                // Update instructor (0 means unassign)
                $stmt = $db->prepare("UPDATE courses SET instructor_id = ?, updated_at = NOW() WHERE id = ?");
                $stmt->execute([$instructorId ?: null, $courseId]);

                // Log the action
                AuditLog::logCourseAction('instructor_assigned', $courseId, $user['id'], [
                    'old_instructor_id' => $oldInstructorId,
                    'new_instructor_id' => $instructorId,
                    'course_title' => $course['title']
                ]);

                // Get new instructor name for response
                $instructorName = 'Not assigned';
                if ($instructorId > 0) {
                    $stmt = $db->prepare("SELECT first_name, last_name FROM users WHERE id = ?");
                    $stmt->execute([$instructorId]);
                    $inst = $stmt->fetch(PDO::FETCH_ASSOC);
                    if ($inst) {
                        $instructorName = $inst['first_name'] . ' ' . $inst['last_name'];
                    }
                }

                if ($isAjax) {
                    header('Content-Type: application/json');
                    echo json_encode([
                        'success' => true,
                        'message' => 'Instructor updated',
                        'instructor_name' => $instructorName
                    ]);
                    exit;
                }
                $success_message = 'Instructor updated for "' . htmlspecialchars($course['title'], ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') . '"';

            } elseif ($action === 'bulk_assign') {
                $courseIds = array_filter(array_map('intval', (array) ($_POST['course_ids'] ?? [])));
                $instructorId = (int) ($_POST['instructor_id'] ?? 0);

                if (empty($courseIds)) {
                    throw new Exception('No courses selected');
                }

                $placeholders = str_repeat('?,', count($courseIds) - 1) . '?';
                $stmt = $db->prepare("UPDATE courses SET instructor_id = ?, updated_at = NOW() WHERE id IN ($placeholders)");
                $stmt->execute(array_merge([$instructorId ?: null], $courseIds));

                $count = $stmt->rowCount();

                // Log the bulk action
                AuditLog::logSystemAction('bulk_instructor_assignment', $user['id'], [
                    'instructor_id' => $instructorId,
                    'course_count' => $count,
                    'course_ids' => $courseIds
                ]);

                if ($isAjax) {
                    header('Content-Type: application/json');
                    echo json_encode(['success' => true, 'message' => "$count courses updated"]);
                    exit;
                }
                $success_message = "$count courses updated successfully";
            }
        } catch (Exception $e) {
            $error_message = function_exists('publicErrorMessage')
                ? publicErrorMessage($e, 'Unable to assign instructors. Please try again.')
                : 'Unable to assign instructors. Please try again.';
            if ($isAjax) {
                header('Content-Type: application/json');
                echo json_encode(['success' => false, 'message' => $error_message]);
                exit;
            }
        }
    }
}

// ── Fetch data ──────────────────────────────────────────────────────────────
$search = trim($_GET['search'] ?? '');
$filterInstructor = $_GET['instructor'] ?? '';
$filterCategory = trim($_GET['category'] ?? '');
$filterUnassigned = isset($_GET['unassigned']);

// Get all instructors
$stmt = $db->query("SELECT id, first_name, last_name, username, role FROM users WHERE role IN ('instructor', 'admin') ORDER BY role, first_name, last_name");
$instructors = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Get categories
$stmt = $db->query("SELECT DISTINCT category FROM courses WHERE category IS NOT NULL AND category != '' ORDER BY category");
$categories = $stmt->fetchAll(PDO::FETCH_COLUMN);

// Build courses query
$query = "
    SELECT c.id, c.title, c.category, c.instructor_id, c.is_active, c.directory_name,
           u.first_name as inst_first, u.last_name as inst_last,
           COUNT(DISTINCT e.id) as enrollment_count
    FROM courses c
    LEFT JOIN users u ON c.instructor_id = u.id
    LEFT JOIN enrollments e ON c.id = e.course_id
    WHERE 1=1
";
$params = [];

if ($search !== '') {
    $query .= " AND c.title LIKE ?";
    $params[] = "%{$search}%";
}
if ($filterInstructor !== '' && $filterInstructor !== 'all') {
    if ($filterInstructor === '0') {
        $query .= " AND (c.instructor_id IS NULL OR c.instructor_id = 0)";
    } else {
        $query .= " AND c.instructor_id = ?";
        $params[] = (int) $filterInstructor;
    }
}
if ($filterCategory !== '') {
    $query .= " AND c.category = ?";
    $params[] = $filterCategory;
}
if ($filterUnassigned) {
    $query .= " AND (c.instructor_id IS NULL OR c.instructor_id = 0)";
}

$query .= " GROUP BY c.id ORDER BY c.title ASC";
$stmt = $db->prepare($query);
$stmt->execute($params);
$courses = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Stats
$totalCourses = count($courses);
$unassignedCount = 0;
$instructorCounts = [];
foreach ($courses as $c) {
    if (empty($c['instructor_id'])) {
        $unassignedCount++;
    } else {
        $name = trim(($c['inst_first'] ?? '') . ' ' . ($c['inst_last'] ?? ''));
        $instructorCounts[$name] = ($instructorCounts[$name] ?? 0) + 1;
    }
}

require_once __DIR__ . '/../includes/header.php';
?>

<style>
    .ai-page { max-width: 1400px; margin: 0 auto; padding: 1.5rem; }
    .ai-stats { display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 1rem; margin-bottom: 1.5rem; }
    .ai-stat-card { background: var(--bg-secondary, #fff); border-radius: 0.75rem; padding: 1.25rem; box-shadow: 0 1px 3px rgba(0,0,0,0.08); display: flex; align-items: center; gap: 1rem; }
    .ai-stat-icon { width: 48px; height: 48px; border-radius: 12px; display: flex; align-items: center; justify-content: center; font-size: 1.25rem; color: #fff; }
    .ai-stat-icon.blue { background: linear-gradient(135deg, #3b82f6, #2563eb); }
    .ai-stat-icon.amber { background: linear-gradient(135deg, #f59e0b, #d97706); }
    .ai-stat-icon.green { background: linear-gradient(135deg, #10b981, #059669); }
    .ai-stat-label { font-size: 0.8rem; color: var(--text-tertiary, #6b7280); }
    .ai-stat-value { font-size: 1.5rem; font-weight: 700; color: var(--text-primary, #1f2937); }

    .ai-toolbar { background: var(--bg-secondary, #fff); border-radius: 0.75rem; padding: 1rem 1.25rem; box-shadow: 0 1px 3px rgba(0,0,0,0.08); margin-bottom: 1rem; }
    .ai-toolbar-row { display: flex; flex-wrap: wrap; align-items: center; gap: 0.75rem; }
    .ai-toolbar input[type="text"], .ai-toolbar select {
        padding: 0.5rem 0.75rem; border: 1px solid var(--border-color, #d1d5db); border-radius: 0.5rem;
        font-size: 0.875rem; background: var(--bg-primary, #fff); color: var(--text-primary, #1f2937);
    }
    .ai-toolbar input[type="text"]:focus, .ai-toolbar select:focus { outline: none; border-color: #3b82f6; box-shadow: 0 0 0 2px rgba(59,130,246,0.15); }
    .ai-btn { padding: 0.5rem 1rem; border-radius: 0.5rem; font-size: 0.875rem; font-weight: 500; border: none; cursor: pointer; display: inline-flex; align-items: center; gap: 0.375rem; transition: all 0.15s; }
    .ai-btn-primary { background: #3b82f6; color: #fff; }
    .ai-btn-primary:hover { background: #2563eb; }
    .ai-btn-success { background: #10b981; color: #fff; }
    .ai-btn-success:hover { background: #059669; }
    .ai-btn-secondary { background: var(--bg-tertiary, #f3f4f6); color: var(--text-primary, #374151); border: 1px solid var(--border-color, #d1d5db); }
    .ai-btn-secondary:hover { background: var(--bg-hover, #e5e7eb); }

    .ai-bulk-bar { background: linear-gradient(135deg, #3b82f6, #2563eb); color: #fff; border-radius: 0.75rem; padding: 0.75rem 1.25rem; margin-bottom: 1rem; display: none; align-items: center; gap: 1rem; flex-wrap: wrap; }
    .ai-bulk-bar.visible { display: flex; }
    .ai-bulk-bar select { padding: 0.4rem 0.6rem; border-radius: 0.375rem; border: 1px solid rgba(255,255,255,0.3); background: rgba(255,255,255,0.15); color: #fff; font-size: 0.875rem; }
    .ai-bulk-bar select option { color: #1f2937; background: #fff; }
    .ai-bulk-bar .ai-btn { background: rgba(255,255,255,0.2); color: #fff; border: 1px solid rgba(255,255,255,0.3); }
    .ai-bulk-bar .ai-btn:hover { background: rgba(255,255,255,0.35); }

    .ai-table-wrap { background: var(--bg-secondary, #fff); border-radius: 0.75rem; box-shadow: 0 1px 3px rgba(0,0,0,0.08); overflow: hidden; }
    .ai-table { width: 100%; border-collapse: collapse; }
    .ai-table th { background: var(--bg-tertiary, #f9fafb); padding: 0.75rem 1rem; text-align: left; font-size: 0.75rem; font-weight: 600; text-transform: uppercase; letter-spacing: 0.05em; color: var(--text-tertiary, #6b7280); border-bottom: 1px solid var(--border-color, #e5e7eb); }
    .ai-table td { padding: 0.75rem 1rem; border-bottom: 1px solid var(--border-color, #f3f4f6); font-size: 0.875rem; color: var(--text-primary, #1f2937); vertical-align: middle; }
    .ai-table tbody tr:hover { background: var(--bg-hover, #f9fafb); }
    .ai-table .course-title { font-weight: 600; }
    .ai-table .badge { display: inline-flex; align-items: center; gap: 0.25rem; padding: 0.2rem 0.6rem; border-radius: 9999px; font-size: 0.75rem; font-weight: 500; }
    .ai-table .badge-green { background: #dcfce7; color: #166534; }
    .ai-table .badge-red { background: #fef2f2; color: #991b1b; }
    .ai-table .badge-amber { background: #fffbeb; color: #92400e; }

    .ai-select-instructor {
        padding: 0.4rem 0.6rem; border: 1px solid var(--border-color, #d1d5db); border-radius: 0.5rem;
        font-size: 0.85rem; background: var(--bg-primary, #fff); color: var(--text-primary, #1f2937);
        width: 100%; max-width: 220px; cursor: pointer;
    }
    .ai-select-instructor:focus { outline: none; border-color: #3b82f6; box-shadow: 0 0 0 2px rgba(59,130,246,0.15); }
    .ai-select-instructor.saving { opacity: 0.5; pointer-events: none; }
    .ai-select-instructor.saved { border-color: #10b981; background-color: #f0fdf4; }
    .ai-select-instructor.error { border-color: #ef4444; background-color: #fef2f2; }

    .ai-check { width: 1rem; height: 1rem; cursor: pointer; accent-color: #3b82f6; }
    .ai-empty { text-align: center; padding: 3rem 1rem; color: var(--text-tertiary, #9ca3af); }
    .ai-empty i { font-size: 2.5rem; margin-bottom: 0.75rem; display: block; }
    .ai-back-link { display: inline-flex; align-items: center; gap: 0.375rem; color: var(--text-tertiary, #6b7280); font-size: 0.875rem; text-decoration: none; margin-bottom: 1rem; }
    .ai-back-link:hover { color: var(--text-primary, #3b82f6); }

    @media (max-width: 768px) {
        .ai-page { padding: 1rem; }
        .ai-stats { grid-template-columns: 1fr; }
        .ai-toolbar-row { flex-direction: column; align-items: stretch; }
        .ai-table-wrap { overflow-x: auto; }
    }
</style>

<div class="ai-page">
    <a href="courses.php" class="ai-back-link"><i class="fas fa-arrow-left"></i> Back to Course Management</a>

    <div style="margin-bottom: 1.5rem;">
        <h1 style="font-size: 1.75rem; font-weight: 700; color: var(--text-primary, #1f2937);">
            <i class="fas fa-user-edit" style="color: #3b82f6; margin-right: 0.5rem;"></i>Assign Instructors
        </h1>
        <p style="color: var(--text-tertiary, #6b7280); margin-top: 0.25rem;">
            Quickly assign or change instructors for courses. Changes save automatically.
        </p>
    </div>

    <?php if ($success_message): ?>
        <div style="background: #dcfce7; color: #166534; padding: 0.75rem 1rem; border-radius: 0.5rem; margin-bottom: 1rem; display: flex; align-items: center; gap: 0.5rem;">
            <i class="fas fa-check-circle"></i> <?php echo htmlspecialchars($success_message, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8'); ?>
        </div>
    <?php endif; ?>
    <?php if ($error_message): ?>
        <div style="background: #fef2f2; color: #991b1b; padding: 0.75rem 1rem; border-radius: 0.5rem; margin-bottom: 1rem; display: flex; align-items: center; gap: 0.5rem;">
            <i class="fas fa-exclamation-circle"></i> <?php echo htmlspecialchars($error_message, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8'); ?>
        </div>
    <?php endif; ?>

    <!-- Stats -->
    <div class="ai-stats">
        <div class="ai-stat-card">
            <div class="ai-stat-icon blue"><i class="fas fa-book"></i></div>
            <div>
                <div class="ai-stat-label">Total Courses</div>
                <div class="ai-stat-value"><?php echo $totalCourses; ?></div>
            </div>
        </div>
        <div class="ai-stat-card">
            <div class="ai-stat-icon amber"><i class="fas fa-user-slash"></i></div>
            <div>
                <div class="ai-stat-label">Unassigned</div>
                <div class="ai-stat-value"><?php echo $unassignedCount; ?></div>
            </div>
        </div>
        <div class="ai-stat-card">
            <div class="ai-stat-icon green"><i class="fas fa-chalkboard-teacher"></i></div>
            <div>
                <div class="ai-stat-label">Instructors Used</div>
                <div class="ai-stat-value"><?php echo count($instructorCounts); ?></div>
            </div>
        </div>
    </div>

    <!-- Filters -->
    <div class="ai-toolbar">
        <form method="GET" class="ai-toolbar-row" id="filterForm">
            <input type="text" name="search" value="<?php echo htmlspecialchars($search, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8'); ?>"
                placeholder="Search courses..." style="min-width: 200px;">

            <select name="instructor" onchange="this.form.submit()">
                <option value="">All Instructors</option>
                <option value="0" <?php echo $filterInstructor === '0' ? 'selected' : ''; ?>>Unassigned</option>
                <?php foreach ($instructors as $inst): ?>
                    <option value="<?php echo $inst['id']; ?>" <?php echo $filterInstructor == $inst['id'] ? 'selected' : ''; ?>>
                        <?php echo htmlspecialchars($inst['first_name'] . ' ' . $inst['last_name'], ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8'); ?>
                    </option>
                <?php endforeach; ?>
            </select>

            <select name="category" onchange="this.form.submit()">
                <option value="">All Categories</option>
                <?php foreach ($categories as $cat): ?>
                    <option value="<?php echo htmlspecialchars($cat, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8'); ?>" <?php echo $filterCategory === $cat ? 'selected' : ''; ?>>
                        <?php echo htmlspecialchars($cat, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8'); ?>
                    </option>
                <?php endforeach; ?>
            </select>

            <button type="submit" class="ai-btn ai-btn-primary"><i class="fas fa-search"></i> Filter</button>

            <?php if ($search || $filterInstructor !== '' || $filterCategory || $filterUnassigned): ?>
                <a href="assign_instructors.php" class="ai-btn ai-btn-secondary"><i class="fas fa-times"></i> Clear</a>
            <?php endif; ?>
        </form>
    </div>

    <!-- Bulk Action Bar -->
    <div class="ai-bulk-bar" id="bulkBar">
        <span id="bulkCount">0</span> course(s) selected
        <select id="bulkInstructor">
            <option value="0">— Unassign —</option>
            <?php foreach ($instructors as $inst): ?>
                <option value="<?php echo $inst['id']; ?>">
                    <?php echo htmlspecialchars($inst['first_name'] . ' ' . $inst['last_name'], ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8'); ?>
                </option>
            <?php endforeach; ?>
        </select>
        <button class="ai-btn" onclick="applyBulkAssign()"><i class="fas fa-check"></i> Assign</button>
        <button class="ai-btn" onclick="clearSelection()"><i class="fas fa-times"></i> Cancel</button>
    </div>

    <!-- Courses Table -->
    <div class="ai-table-wrap">
        <table class="ai-table">
            <thead>
                <tr>
                    <th style="width: 40px;"><input type="checkbox" class="ai-check" id="selectAll"></th>
                    <th>Course</th>
                    <th>Category</th>
                    <th style="min-width: 220px;">Instructor</th>
                    <th>Enrollments</th>
                    <th>Status</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($courses)): ?>
                    <tr>
                        <td colspan="6" class="ai-empty">
                            <i class="fas fa-inbox"></i>
                            <p>No courses match your filters</p>
                        </td>
                    </tr>
                <?php else: ?>
                    <?php foreach ($courses as $course): ?>
                        <tr>
                            <td><input type="checkbox" class="ai-check course-cb" value="<?php echo $course['id']; ?>"></td>
                            <td>
                                <span class="course-title"><?php echo htmlspecialchars($course['title'], ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8'); ?></span>
                                <br><small style="color: var(--text-tertiary, #9ca3af);"><?php echo htmlspecialchars($course['directory_name'], ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8'); ?></small>
                            </td>
                            <td>
                                <?php if ($course['category']): ?>
                                    <span class="badge badge-green"><?php echo htmlspecialchars($course['category'], ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8'); ?></span>
                                <?php else: ?>
                                    <span style="color: var(--text-tertiary, #9ca3af);">—</span>
                                <?php endif; ?>
                            </td>
                            <td>
                                <select class="ai-select-instructor" data-course-id="<?php echo $course['id']; ?>"
                                    onchange="assignInstructor(this)">
                                    <option value="0" <?php echo empty($course['instructor_id']) ? 'selected' : ''; ?>>
                                        — Not assigned —
                                    </option>
                                    <?php foreach ($instructors as $inst): ?>
                                        <option value="<?php echo $inst['id']; ?>"
                                            <?php echo ($course['instructor_id'] == $inst['id']) ? 'selected' : ''; ?>>
                                            <?php echo htmlspecialchars($inst['first_name'] . ' ' . $inst['last_name'], ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8'); ?>
                                        </option>
                                    <?php endforeach; ?>
                                </select>
                            </td>
                            <td><?php echo number_format($course['enrollment_count']); ?></td>
                            <td>
                                <?php if ($course['is_active']): ?>
                                    <span class="badge badge-green"><i class="fas fa-check"></i> Active</span>
                                <?php else: ?>
                                    <span class="badge badge-red"><i class="fas fa-times"></i> Inactive</span>
                                <?php endif; ?>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>

    <?php if (!empty($instructorCounts)): ?>
    <div style="margin-top: 1.5rem;">
        <div class="ai-toolbar">
            <h3 style="font-size: 1rem; font-weight: 600; margin-bottom: 0.75rem; color: var(--text-primary, #1f2937);">
                <i class="fas fa-chart-bar" style="color: #3b82f6; margin-right: 0.375rem;"></i>Instructor Breakdown
            </h3>
            <div style="display: flex; flex-wrap: wrap; gap: 0.75rem;">
                <?php arsort($instructorCounts); foreach ($instructorCounts as $name => $cnt): ?>
                    <div style="background: var(--bg-tertiary, #f3f4f6); padding: 0.5rem 1rem; border-radius: 0.5rem; font-size: 0.875rem;">
                        <strong><?php echo htmlspecialchars($name, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8'); ?></strong>
                        <span style="color: var(--text-tertiary, #6b7280); margin-left: 0.25rem;">(<?php echo $cnt; ?> course<?php echo $cnt !== 1 ? 's' : ''; ?>)</span>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
    </div>
    <?php endif; ?>
</div>

<script>
const CSRF_TOKEN = <?php echo json_encode($csrfToken); ?>;

// ── Select All ──────────────────────────────────────────────────────────────
document.getElementById('selectAll').addEventListener('change', function () {
    document.querySelectorAll('.course-cb').forEach(cb => { cb.checked = this.checked; });
    updateBulkBar();
});
document.querySelectorAll('.course-cb').forEach(cb => {
    cb.addEventListener('change', updateBulkBar);
});

function updateBulkBar() {
    const checked = document.querySelectorAll('.course-cb:checked');
    const bar = document.getElementById('bulkBar');
    document.getElementById('bulkCount').textContent = checked.length;
    bar.classList.toggle('visible', checked.length > 0);
}

function clearSelection() {
    document.querySelectorAll('.course-cb').forEach(cb => { cb.checked = false; });
    document.getElementById('selectAll').checked = false;
    updateBulkBar();
}

// ── Inline Instructor Assignment (AJAX) ─────────────────────────────────────
function assignInstructor(selectEl) {
    const courseId = selectEl.dataset.courseId;
    const instructorId = selectEl.value;

    selectEl.classList.add('saving');
    selectEl.classList.remove('saved', 'error');

    const formData = new FormData();
    formData.append('action', 'assign_single');
    formData.append('course_id', courseId);
    formData.append('instructor_id', instructorId);
    formData.append('csrf_token', CSRF_TOKEN);

    fetch(window.location.pathname, {
        method: 'POST',
        body: formData,
        headers: { 'X-Requested-With': 'XMLHttpRequest' },
        credentials: 'same-origin'
    })
    .then(r => r.json())
    .then(data => {
        selectEl.classList.remove('saving');
        if (data.success) {
            selectEl.classList.add('saved');
            setTimeout(() => selectEl.classList.remove('saved'), 2000);
        } else {
            selectEl.classList.add('error');
            alert('Error: ' + (data.message || 'Update failed'));
            setTimeout(() => selectEl.classList.remove('error'), 3000);
        }
    })
    .catch(err => {
        selectEl.classList.remove('saving');
        selectEl.classList.add('error');
        alert('Network error. Please try again.');
        setTimeout(() => selectEl.classList.remove('error'), 3000);
    });
}

// ── Bulk Assignment ─────────────────────────────────────────────────────────
function applyBulkAssign() {
    const checked = document.querySelectorAll('.course-cb:checked');
    if (checked.length === 0) return;

    const instructorId = document.getElementById('bulkInstructor').value;
    const instructorText = document.getElementById('bulkInstructor').selectedOptions[0].text.trim();
    const action = instructorId === '0' ? 'unassign' : 'assign to ' + instructorText;

    if (!confirm(`${action} ${checked.length} course(s)?`)) return;

    const formData = new FormData();
    formData.append('action', 'bulk_assign');
    formData.append('instructor_id', instructorId);
    formData.append('csrf_token', CSRF_TOKEN);
    checked.forEach(cb => formData.append('course_ids[]', cb.value));

    fetch(window.location.pathname, {
        method: 'POST',
        body: formData,
        headers: { 'X-Requested-With': 'XMLHttpRequest' },
        credentials: 'same-origin'
    })
    .then(r => r.json())
    .then(data => {
        if (data.success) {
            // Update dropdowns in place
            checked.forEach(cb => {
                const row = cb.closest('tr');
                const sel = row.querySelector('.ai-select-instructor');
                if (sel) {
                    sel.value = instructorId;
                    sel.classList.add('saved');
                    setTimeout(() => sel.classList.remove('saved'), 2000);
                }
            });
            clearSelection();
        } else {
            alert('Error: ' + (data.message || 'Bulk update failed'));
        }
    })
    .catch(() => alert('Network error. Please try again.'));
}
</script>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
