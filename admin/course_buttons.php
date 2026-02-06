<?php
/**
 * Course Floating Buttons Management
 * Admin page to manage course action buttons
 */

require_once __DIR__ . '/../bootstrap.php';

// Security check - admin only
$user = getCurrentUser();
if (!$user || $user['role'] !== 'admin') {
    header('Location: ../auth/login.php');
    exit;
}

$db = getDB();
$pageTitle = 'Course Buttons';

// Handle form submissions
$success_message = '';
$error_message = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action'])) {
    // CSRF check
    if (!isset($_POST['csrf_token']) || !hash_equals($_SESSION['csrf_token'] ?? '', $_POST['csrf_token'])) {
        $error_message = 'Security validation failed.';
    } else {
        try {
            switch ($_POST['action']) {
                case 'add':
                    $stmt = $db->prepare("
                        INSERT INTO course_floating_buttons 
                        (name, title, icon, position, offset_bottom, offset_right, 
                         background_color, text_color, button_type, action_content, 
                         modal_title, display_order, is_active, show_on_all_courses)
                        VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)
                    ");
                    $stmt->execute([
                        trim($_POST['name']),
                        trim($_POST['title']),
                        trim($_POST['icon']),
                        $_POST['position'],
                        (int) $_POST['offset_bottom'],
                        (int) $_POST['offset_right'],
                        $_POST['background_color'],
                        $_POST['text_color'],
                        $_POST['button_type'],
                        $_POST['action_content'],
                        trim($_POST['modal_title']),
                        (int) $_POST['display_order'],
                        isset($_POST['is_active']) ? 1 : 0,
                        isset($_POST['show_on_all_courses']) ? 1 : 0
                    ]);
                    $success_message = 'Button added successfully!';
                    break;

                case 'update':
                    $stmt = $db->prepare("
                        UPDATE course_floating_buttons SET
                            name = ?, title = ?, icon = ?, position = ?,
                            offset_bottom = ?, offset_right = ?,
                            background_color = ?, text_color = ?,
                            button_type = ?, action_content = ?,
                            modal_title = ?, display_order = ?,
                            is_active = ?, show_on_all_courses = ?
                        WHERE id = ?
                    ");
                    $stmt->execute([
                        trim($_POST['name']),
                        trim($_POST['title']),
                        trim($_POST['icon']),
                        $_POST['position'],
                        (int) $_POST['offset_bottom'],
                        (int) $_POST['offset_right'],
                        $_POST['background_color'],
                        $_POST['text_color'],
                        $_POST['button_type'],
                        $_POST['action_content'],
                        trim($_POST['modal_title']),
                        (int) $_POST['display_order'],
                        isset($_POST['is_active']) ? 1 : 0,
                        isset($_POST['show_on_all_courses']) ? 1 : 0,
                        (int) $_POST['button_id']
                    ]);
                    $success_message = 'Button updated successfully!';
                    break;

                case 'delete':
                    $stmt = $db->prepare("DELETE FROM course_floating_buttons WHERE id = ?");
                    $stmt->execute([(int) $_POST['button_id']]);
                    $success_message = 'Button deleted successfully!';
                    break;

                case 'toggle':
                    $stmt = $db->prepare("UPDATE course_floating_buttons SET is_active = NOT is_active WHERE id = ?");
                    $stmt->execute([(int) $_POST['button_id']]);
                    $success_message = 'Button status toggled!';
                    break;
            }
        } catch (PDOException $e) {
            error_log("Course buttons error: " . $e->getMessage());
            $error_message = 'Database error occurred.';
        }
    }
}

// Fetch all buttons
$buttons = [];
try {
    $stmt = $db->query("SELECT * FROM course_floating_buttons ORDER BY position, display_order");
    $buttons = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    $error_message = 'Failed to load buttons.';
}

// Get button for editing
$editButton = null;
if (isset($_GET['edit'])) {
    foreach ($buttons as $btn) {
        if ($btn['id'] == $_GET['edit']) {
            $editButton = $btn;
            break;
        }
    }
}

require_once __DIR__ . '/../includes/header.php';
?>

<style>
    .btn-card {
        background: var(--bg-primary);
        border-radius: 1rem;
        padding: 1.5rem;
        box-shadow: 0 4px 15px rgba(0, 0, 0, 0.08);
        transition: all 0.3s ease;
    }

    .btn-card:hover {
        box-shadow: 0 8px 25px rgba(0, 0, 0, 0.12);
    }

    .btn-preview {
        width: 50px;
        height: 50px;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1.25rem;
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.2);
    }

    .form-card {
        background: var(--bg-primary);
        border-radius: 1rem;
        padding: 2rem;
        box-shadow: 0 4px 15px rgba(0, 0, 0, 0.08);
    }

    .form-group {
        margin-bottom: 1.25rem;
    }

    .form-label {
        display: block;
        font-weight: 600;
        margin-bottom: 0.5rem;
        color: var(--text-primary);
    }

    .form-input,
    .form-select,
    .form-textarea {
        width: 100%;
        padding: 0.75rem 1rem;
        border: 2px solid var(--border-color);
        border-radius: 0.5rem;
        font-size: 1rem;
        transition: border-color 0.3s;
        background: var(--bg-primary);
        color: var(--text-primary);
    }

    .form-input:focus,
    .form-select:focus,
    .form-textarea:focus {
        outline: none;
        border-color: #3B82F6;
    }

    .badge-active {
        background: #10B981;
        color: white;
        padding: 0.25rem 0.75rem;
        border-radius: 9999px;
        font-size: 0.75rem;
        font-weight: 600;
    }

    .badge-inactive {
        background: #EF4444;
        color: white;
        padding: 0.25rem 0.75rem;
        border-radius: 9999px;
        font-size: 0.75rem;
        font-weight: 600;
    }

    .icon-grid {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(50px, 1fr));
        gap: 0.5rem;
        max-height: 200px;
        overflow-y: auto;
        border: 2px solid var(--border-color);
        border-radius: 0.5rem;
        padding: 1rem;
    }

    .icon-option {
        width: 40px;
        height: 40px;
        display: flex;
        align-items: center;
        justify-content: center;
        border: 2px solid transparent;
        border-radius: 0.5rem;
        cursor: pointer;
        transition: all 0.2s;
    }

    .icon-option:hover,
    .icon-option.selected {
        border-color: #3B82F6;
        background: var(--accent-light);
    }

    [data-theme="dark"] .btn-card,
    [data-theme="dark"] .form-card {
        box-shadow: var(--shadow-md);
    }
</style>

<div class="admin-container" style="padding: 1.5rem; max-width: 1400px; margin: 0 auto;">
    <!-- Page Header -->
    <div class="admin-page-header" style="margin-bottom: 2rem;">
        <h1 style="font-size: 1.75rem; font-weight: 700; color: var(--text-primary);">
            <i class="fas fa-mouse-pointer text-blue-500 mr-3"></i>Course Floating Buttons
        </h1>
        <p style="color: var(--text-secondary); margin-top: 0.5rem;">
            Manage the floating action buttons that appear on all course pages
        </p>
    </div>

    <!-- Alerts -->
    <?php if ($success_message): ?>
        <div
            style="background: var(--success-light); color: var(--success); padding: 1rem 1.5rem; border-radius: 1rem; margin-bottom: 1.5rem; display: flex; align-items: center; gap: 0.75rem; border: 1px solid var(--border-color);">
            <i class="fas fa-check-circle text-xl"></i>
            <span>
                <?php echo htmlspecialchars($success_message); ?>
            </span>
        </div>
    <?php endif; ?>

    <?php if ($error_message): ?>
        <div
            style="background: var(--error-light); color: var(--error); padding: 1rem 1.5rem; border-radius: 1rem; margin-bottom: 1.5rem; display: flex; align-items: center; gap: 0.75rem; border: 1px solid var(--border-color);">
            <i class="fas fa-exclamation-circle text-xl"></i>
            <span>
                <?php echo htmlspecialchars($error_message); ?>
            </span>
        </div>
    <?php endif; ?>

    <div style="display: grid; grid-template-columns: 1fr 400px; gap: 2rem;">
        <!-- Buttons List -->
        <div>
            <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 1.5rem;">
                <h2 style="font-size: 1.25rem; font-weight: 600;">
                    <i class="fas fa-list text-gray-500 mr-2"></i>All Buttons
                    <span style="color: var(--text-secondary); font-weight: 400;">(
                        <?php echo count($buttons); ?>)
                    </span>
                </h2>
                <button onclick="resetForm()" class="admin-btn admin-btn-primary"
                    style="padding: 0.5rem 1rem; border-radius: 0.5rem;">
                    <i class="fas fa-plus mr-2"></i>Add New
                </button>
            </div>

            <div style="display: grid; gap: 1rem;">
                <?php foreach ($buttons as $btn): ?>
                    <div class="btn-card">
                        <div style="display: flex; align-items: center; gap: 1rem;">
                            <!-- Preview -->
                            <div class="btn-preview"
                                style="background: <?php echo htmlspecialchars($btn['background_color']); ?>; color: <?php echo htmlspecialchars($btn['text_color']); ?>;">
                                <i class="fas <?php echo htmlspecialchars($btn['icon']); ?>"></i>
                            </div>

                            <!-- Info -->
                            <div style="flex: 1;">
                                <div style="display: flex; align-items: center; gap: 0.75rem;">
                                    <h3 style="font-weight: 600; font-size: 1.1rem;">
                                        <?php echo htmlspecialchars($btn['name']); ?>
                                    </h3>
                                    <span class="<?php echo $btn['is_active'] ? 'badge-active' : 'badge-inactive'; ?>">
                                        <?php echo $btn['is_active'] ? 'Active' : 'Inactive'; ?>
                                    </span>
                                </div>
                                <p style="color: var(--text-secondary); font-size: 0.875rem; margin-top: 0.25rem;">
                                    <?php echo htmlspecialchars($btn['title'] ?? 'No title'); ?>
                                </p>
                                <div
                                    style="display: flex; gap: 1rem; margin-top: 0.5rem; font-size: 0.75rem; color: var(--text-tertiary);">
                                    <span><i class="fas fa-arrows-alt mr-1"></i>
                                        <?php echo $btn['position']; ?>
                                    </span>
                                    <span><i class="fas fa-mouse-pointer mr-1"></i>
                                        <?php echo $btn['button_type']; ?>
                                    </span>
                                    <span><i class="fas fa-sort mr-1"></i>Order:
                                        <?php echo $btn['display_order']; ?>
                                    </span>
                                </div>
                            </div>

                            <!-- Actions -->
                            <div style="display: flex; gap: 0.5rem;">
                                <a href="?edit=<?php echo $btn['id']; ?>" class="admin-btn"
                                    style="padding: 0.5rem; border-radius: 0.5rem; background: var(--accent-light); color: var(--accent-primary);">
                                    <i class="fas fa-edit"></i>
                                </a>
                                <form method="POST" style="display: inline;">
                                    <input type="hidden" name="csrf_token"
                                        value="<?php echo htmlspecialchars($_SESSION['csrf_token'] ?? ''); ?>">
                                    <input type="hidden" name="action" value="toggle">
                                    <input type="hidden" name="button_id" value="<?php echo $btn['id']; ?>">
                                    <button type="submit" class="admin-btn"
                                        style="padding: 0.5rem; border-radius: 0.5rem; background: <?php echo $btn['is_active'] ? 'var(--warning-light)' : 'var(--success-light)'; ?>; color: <?php echo $btn['is_active'] ? 'var(--warning)' : 'var(--success)'; ?>; border: 1px solid var(--border-color); cursor: pointer;">
                                        <i
                                            class="fas <?php echo $btn['is_active'] ? 'fa-toggle-on' : 'fa-toggle-off'; ?>"></i>
                                    </button>
                                </form>
                                <form method="POST" style="display: inline;"
                                    onsubmit="return confirm('Delete this button?');">
                                    <input type="hidden" name="csrf_token"
                                        value="<?php echo htmlspecialchars($_SESSION['csrf_token'] ?? ''); ?>">
                                    <input type="hidden" name="action" value="delete">
                                    <input type="hidden" name="button_id" value="<?php echo $btn['id']; ?>">
                                    <button type="submit" class="admin-btn"
                                        style="padding: 0.5rem; border-radius: 0.5rem; background: var(--error-light); color: var(--error); border: 1px solid var(--border-color); cursor: pointer;">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                </form>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>

                <?php if (empty($buttons)): ?>
                    <div class="btn-card" style="text-align: center; padding: 3rem;">
                        <i class="fas fa-mouse-pointer text-4xl text-gray-300 mb-4"></i>
                        <h3 style="color: var(--text-secondary); font-weight: 600;">No buttons yet</h3>
                        <p style="color: var(--text-tertiary);">Add your first floating button</p>
                    </div>
                <?php endif; ?>
            </div>
        </div>

        <!-- Add/Edit Form -->
        <div>
            <div class="form-card" style="position: sticky; top: 1rem;">
                <h2 style="font-size: 1.25rem; font-weight: 600; margin-bottom: 1.5rem;">
                    <i class="fas <?php echo $editButton ? 'fa-edit' : 'fa-plus'; ?> text-blue-500 mr-2"></i>
                    <?php echo $editButton ? 'Edit Button' : 'Add New Button'; ?>
                </h2>

                <form method="POST" id="buttonForm">
                    <input type="hidden" name="csrf_token"
                        value="<?php echo htmlspecialchars($_SESSION['csrf_token'] ?? ''); ?>">
                    <input type="hidden" name="action" value="<?php echo $editButton ? 'update' : 'add'; ?>">
                    <?php if ($editButton): ?>
                        <input type="hidden" name="button_id" value="<?php echo $editButton['id']; ?>">
                    <?php endif; ?>

                    <div class="form-group">
                        <label class="form-label">Name (identifier)</label>
                        <input type="text" name="name" class="form-input" required
                            value="<?php echo htmlspecialchars($editButton['name'] ?? ''); ?>"
                            placeholder="e.g., copyright, home, forum">
                    </div>

                    <div class="form-group">
                        <label class="form-label">Title (tooltip)</label>
                        <input type="text" name="title" class="form-input"
                            value="<?php echo htmlspecialchars($editButton['title'] ?? ''); ?>"
                            placeholder="e.g., Copyright Information">
                    </div>

                    <div class="form-group">
                        <label class="form-label">Icon (Font Awesome)</label>
                        <input type="text" name="icon" id="iconInput" class="form-input" required
                            value="<?php echo htmlspecialchars($editButton['icon'] ?? 'fa-circle'); ?>"
                            placeholder="e.g., fa-home, fa-copyright">
                        <div style="margin-top: 0.5rem; display: flex; align-items: center; gap: 1rem;">
                            <span>Preview:</span>
                            <div id="iconPreview" class="btn-preview"
                                style="width: 40px; height: 40px; background: #e11d48; color: white;">
                                <i class="fas <?php echo htmlspecialchars($editButton['icon'] ?? 'fa-circle'); ?>"></i>
                            </div>
                        </div>
                    </div>

                    <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1rem;">
                        <div class="form-group">
                            <label class="form-label">Position</label>
                            <select name="position" class="form-select">
                                <option value="bottom-right" <?php echo ($editButton['position'] ?? '') === 'bottom-right' ? 'selected' : ''; ?>>Bottom Right</option>
                                <option value="bottom-left" <?php echo ($editButton['position'] ?? '') === 'bottom-left' ? 'selected' : ''; ?>>Bottom Left</option>
                                <option value="top-right" <?php echo ($editButton['position'] ?? '') === 'top-right' ? 'selected' : ''; ?>>Top Right</option>
                                <option value="top-left" <?php echo ($editButton['position'] ?? '') === 'top-left' ? 'selected' : ''; ?>>Top Left</option>
                            </select>
                        </div>

                        <div class="form-group">
                            <label class="form-label">Display Order</label>
                            <input type="number" name="display_order" class="form-input" min="0"
                                value="<?php echo (int) ($editButton['display_order'] ?? 0); ?>">
                        </div>
                    </div>

                    <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1rem;">
                        <div class="form-group">
                            <label class="form-label">Offset Bottom (px)</label>
                            <input type="number" name="offset_bottom" class="form-input" min="0"
                                value="<?php echo (int) ($editButton['offset_bottom'] ?? 20); ?>">
                        </div>

                        <div class="form-group">
                            <label class="form-label">Offset Right/Left (px)</label>
                            <input type="number" name="offset_right" class="form-input" min="0"
                                value="<?php echo (int) ($editButton['offset_right'] ?? 20); ?>">
                        </div>
                    </div>

                    <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1rem;">
                        <div class="form-group">
                            <label class="form-label">Background Color</label>
                            <input type="color" name="background_color" class="form-input"
                                style="height: 45px; padding: 0.25rem;"
                                value="<?php echo htmlspecialchars($editButton['background_color'] ?? '#e11d48'); ?>">
                        </div>

                        <div class="form-group">
                            <label class="form-label">Text Color</label>
                            <input type="color" name="text_color" class="form-input"
                                style="height: 45px; padding: 0.25rem;"
                                value="<?php echo htmlspecialchars($editButton['text_color'] ?? '#ffffff'); ?>">
                        </div>
                    </div>

                    <div class="form-group">
                        <label class="form-label">Button Type</label>
                        <select name="button_type" id="buttonType" class="form-select" onchange="toggleContentField()">
                            <option value="modal" <?php echo ($editButton['button_type'] ?? '') === 'modal' ? 'selected' : ''; ?>>Modal (popup)</option>
                            <option value="link" <?php echo ($editButton['button_type'] ?? '') === 'link' ? 'selected' : ''; ?>>Link (redirect)</option>
                            <option value="function" <?php echo ($editButton['button_type'] ?? '') === 'function' ? 'selected' : ''; ?>>Function (JS)</option>
                        </select>
                    </div>

                    <div class="form-group" id="modalTitleGroup">
                        <label class="form-label">Modal Title</label>
                        <input type="text" name="modal_title" class="form-input"
                            value="<?php echo htmlspecialchars($editButton['modal_title'] ?? ''); ?>"
                            placeholder="Title shown in the modal header">
                    </div>

                    <div class="form-group">
                        <label class="form-label" id="contentLabel">Modal Content (HTML)</label>
                        <textarea name="action_content" class="form-textarea" rows="5"
                            placeholder="HTML content for modal, URL for link, or function name"><?php echo htmlspecialchars($editButton['action_content'] ?? ''); ?></textarea>
                    </div>

                    <div class="form-group" style="display: flex; gap: 2rem;">
                        <label style="display: flex; align-items: center; gap: 0.5rem; cursor: pointer;">
                            <input type="checkbox" name="is_active" <?php echo ($editButton['is_active'] ?? 1) ? 'checked' : ''; ?>>
                            <span>Active</span>
                        </label>
                        <label style="display: flex; align-items: center; gap: 0.5rem; cursor: pointer;">
                            <input type="checkbox" name="show_on_all_courses" <?php echo ($editButton['show_on_all_courses'] ?? 1) ? 'checked' : ''; ?>>
                            <span>Show on all courses</span>
                        </label>
                    </div>

                    <div style="display: flex; gap: 1rem; margin-top: 1.5rem;">
                        <button type="submit" class="admin-btn admin-btn-primary"
                            style="flex: 1; padding: 0.875rem; border-radius: 0.5rem;">
                            <i class="fas fa-save mr-2"></i>
                            <?php echo $editButton ? 'Update' : 'Add'; ?> Button
                        </button>
                        <?php if ($editButton): ?>
                            <a href="course_buttons.php" class="admin-btn"
                                style="padding: 0.875rem 1.5rem; border-radius: 0.5rem; background: var(--bg-tertiary); color: var(--text-primary); text-decoration: none; border: 1px solid var(--border-color);">
                                Cancel
                            </a>
                        <?php endif; ?>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<script>
    // Update icon preview
    document.getElementById('iconInput').addEventListener('input', function () {
        const preview = document.getElementById('iconPreview');
        preview.innerHTML = '<i class="fas ' + this.value + '"></i>';
    });

    // Toggle content field label based on button type
    function toggleContentField() {
        const type = document.getElementById('buttonType').value;
        const label = document.getElementById('contentLabel');
        const modalTitleGroup = document.getElementById('modalTitleGroup');

        switch (type) {
            case 'modal':
                label.textContent = 'Modal Content (HTML)';
                modalTitleGroup.style.display = 'block';
                break;
            case 'link':
                label.textContent = 'URL';
                modalTitleGroup.style.display = 'none';
                break;
            case 'function':
                label.textContent = 'Function Name';
                modalTitleGroup.style.display = 'none';
                break;
        }
    }

    function resetForm() {
        window.location.href = 'course_buttons.php';
    }

    // Initialize
    toggleContentField();
</script>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
