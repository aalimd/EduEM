<?php
/**
 * Advanced Categories Management
 * Full CRUD with enable/disable, icons, colors, and drag-drop ordering
 */

require_once '../includes/auth.php';
checkRole('admin');

$pageTitle = 'Category Management';

$db = getDB();
$error = '';
$success = '';

// Handle AJAX requests for ordering
if (isset($_SERVER['HTTP_X_REQUESTED_WITH']) && $_SERVER['HTTP_X_REQUESTED_WITH'] === 'XMLHttpRequest') {
    header('Content-Type: application/json');

    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        if (!isset($_POST['csrf_token']) || !validateCSRFToken($_POST['csrf_token'])) {
            http_response_code(403);
            echo json_encode(['success' => false, 'message' => 'Security validation failed']);
            exit;
        }

        $action = $_POST['action'] ?? '';

        switch ($action) {
            case 'update_order':
                $ordersRaw = json_decode($_POST['orders'] ?? '[]', true);
                $orders = array_values(array_filter(array_map('intval', is_array($ordersRaw) ? $ordersRaw : []), static function ($id) {
                    return $id > 0;
                }));
                if (!empty($orders)) {
                    $stmt = $db->prepare("UPDATE categories SET display_order = ? WHERE id = ?");
                    foreach ($orders as $order => $id) {
                        $stmt->execute([$order, $id]);
                    }
                    echo json_encode(['success' => true]);
                } else {
                    echo json_encode(['success' => false, 'message' => 'Invalid data']);
                }
                exit;

            case 'toggle_status':
                $id = (int) ($_POST['id'] ?? 0);
                if ($id > 0) {
                    $stmt = $db->prepare("UPDATE categories SET is_active = NOT is_active WHERE id = ?");
                    $stmt->execute([$id]);

                    $stmt = $db->prepare("SELECT is_active FROM categories WHERE id = ?");
                    $stmt->execute([$id]);
                    $result = $stmt->fetch(PDO::FETCH_ASSOC) ?: [];

                    echo json_encode(['success' => true, 'is_active' => $result['is_active'] ?? null]);
                } else {
                    echo json_encode(['success' => false, 'message' => 'Invalid ID']);
                }
                exit;
        }
    }

    echo json_encode(['success' => false, 'message' => 'Invalid request']);
    exit;
}

// Handle form submissions
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!isset($_POST['csrf_token']) || !validateCSRFToken($_POST['csrf_token'])) {
        $error = 'Security validation failed. Please refresh and try again.';
    } else {
        $action = $_POST['action'] ?? '';

        try {
            switch ($action) {
                case 'add':
                    $name = trim($_POST['name'] ?? '');
                    $description = trim($_POST['description'] ?? '');
                    $icon = trim($_POST['icon'] ?? 'fa-folder');
                    $color = trim($_POST['color'] ?? '#3B82F6');
                    $is_active = isset($_POST['is_active']) ? 1 : 0;

                    if (empty($name)) {
                        throw new Exception('Category name is required');
                    }

                    // Generate slug
                    $slug = strtolower(preg_replace('/[^a-zA-Z0-9]+/', '-', $name));
                    $slug = trim($slug, '-');

                    // Check if exists
                    $stmt = $db->prepare("SELECT id FROM categories WHERE name = ? OR slug = ?");
                    $stmt->execute([$name, $slug]);
                    if ($stmt->fetch()) {
                        throw new Exception('A category with this name already exists');
                    }

                    // Get max order
                    $stmt = $db->query("SELECT MAX(display_order) as max_order FROM categories");
                    $maxOrder = (($stmt->fetch(PDO::FETCH_ASSOC) ?: [])['max_order'] ?? null) ?? 0;

                    $stmt = $db->prepare("INSERT INTO categories (name, slug, description, icon, color, is_active, display_order) VALUES (?, ?, ?, ?, ?, ?, ?)");
                    $stmt->execute([$name, $slug, $description, $icon, $color, $is_active, $maxOrder + 1]);

                    $success = 'Category added successfully!';
                    break;

                case 'edit':
                    $id = (int) ($_POST['id'] ?? 0);
                    $name = trim($_POST['name'] ?? '');
                    $description = trim($_POST['description'] ?? '');
                    $icon = trim($_POST['icon'] ?? 'fa-folder');
                    $color = trim($_POST['color'] ?? '#3B82F6');
                    $is_active = isset($_POST['is_active']) ? 1 : 0;

                    if ($id <= 0 || empty($name)) {
                        throw new Exception('Invalid data provided');
                    }

                    // Generate slug
                    $slug = strtolower(preg_replace('/[^a-zA-Z0-9]+/', '-', $name));
                    $slug = trim($slug, '-');

                    // Check if name exists for other category
                    $stmt = $db->prepare("SELECT id FROM categories WHERE (name = ? OR slug = ?) AND id != ?");
                    $stmt->execute([$name, $slug, $id]);
                    if ($stmt->fetch()) {
                        throw new Exception('A category with this name already exists');
                    }

                    $stmt = $db->prepare("UPDATE categories SET name = ?, slug = ?, description = ?, icon = ?, color = ?, is_active = ? WHERE id = ?");
                    $stmt->execute([$name, $slug, $description, $icon, $color, $is_active, $id]);

                    $success = 'Category updated successfully!';
                    break;

                case 'delete':
                    $id = (int) ($_POST['id'] ?? 0);

                    if ($id <= 0) {
                        throw new Exception('Invalid category ID');
                    }

                    // Check for courses in this category
                    $stmt = $db->prepare("SELECT COUNT(*) as count FROM courses WHERE category_id = ?");
                    $stmt->execute([$id]);
                    $count = (($stmt->fetch(PDO::FETCH_ASSOC) ?: [])['count'] ?? null);

                    if ($count > 0) {
                        throw new Exception("Cannot delete category with $count course(s). Please move or delete the courses first.");
                    }

                    $stmt = $db->prepare("DELETE FROM categories WHERE id = ?");
                    $stmt->execute([$id]);

                    $success = 'Category deleted successfully!';
                    break;
            }
        } catch (Exception $e) {
            $error = ($e instanceof PDOException)
                ? 'Database operation failed. Please try again.'
                : $e->getMessage();
            error_log('categories.php operation error: ' . $e->getMessage());
        }
    }
}

// Fetch all categories with course counts
$stmt = $db->query("
    SELECT c.*,
           (SELECT COUNT(*) FROM courses WHERE category_id = c.id) as actual_courses_count
    FROM categories c
    ORDER BY c.display_order ASC, c.name ASC
");
$categories = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Available FontAwesome icons for picker
$availableIcons = [
    'fa-folder',
    'fa-stethoscope',
    'fa-heartbeat',
    'fa-brain',
    'fa-pills',
    'fa-ambulance',
    'fa-baby',
    'fa-syringe',
    'fa-lungs',
    'fa-bone',
    'fa-tooth',
    'fa-eye',
    'fa-ear-listen',
    'fa-bacteria',
    'fa-virus',
    'fa-dna',
    'fa-microscope',
    'fa-x-ray',
    'fa-hospital',
    'fa-user-md',
    'fa-notes-medical',
    'fa-file-medical',
    'fa-clipboard-list',
    'fa-book-medical',
    'fa-band-aid',
    'fa-thermometer',
    'fa-weight',
    'fa-smoking-ban',
    'fa-wheelchair'
];

require_once '../includes/header.php';
?>

<style>
    .category-card {
        background: var(--bg-primary);
        border-radius: 12px;
        padding: 1rem 1.25rem;
        margin-bottom: 0.75rem;
        box-shadow: 0 2px 8px rgba(0, 0, 0, 0.08);
        display: flex;
        align-items: center;
        gap: 1rem;
        transition: all 0.2s ease;
        border: 2px solid transparent;
    }

    .category-card:hover {
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.12);
    }

    .category-card.dragging {
        opacity: 0.5;
        border-color: #3B82F6;
    }

    .category-card.disabled {
        opacity: 0.6;
        background: var(--bg-secondary);
    }

    .drag-handle {
        cursor: grab;
        color: var(--text-tertiary);
        padding: 0.5rem;
    }

    .drag-handle:active {
        cursor: grabbing;
    }

    .category-icon {
        width: 48px;
        height: 48px;
        border-radius: 12px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1.25rem;
        color: white;
        flex-shrink: 0;
    }

    .category-info {
        flex: 1;
        min-width: 0;
    }

    .category-name {
        font-weight: 600;
        font-size: 1rem;
        color: var(--text-primary);
        margin-bottom: 0.25rem;
    }

    .category-meta {
        font-size: 0.875rem;
        color: var(--text-secondary);
    }

    .category-actions {
        display: flex;
        gap: 0.5rem;
        align-items: center;
    }

    .toggle-btn {
        padding: 0.5rem 1rem;
        border-radius: 9999px;
        font-size: 0.75rem;
        font-weight: 600;
        border: none;
        cursor: pointer;
        transition: all 0.2s;
    }

    .toggle-btn.active {
        background: #D1FAE5;
        color: #065F46;
    }

    .toggle-btn.inactive {
        background: #FEE2E2;
        color: #991B1B;
    }

    .icon-btn {
        width: 36px;
        height: 36px;
        border-radius: 8px;
        border: none;
        cursor: pointer;
        display: flex;
        align-items: center;
        justify-content: center;
        transition: all 0.2s;
    }

    .icon-btn.edit {
        background: var(--accent-light);
        color: var(--accent-primary);
    }

    .icon-btn.edit:hover {
        background: var(--bg-hover);
    }

    .icon-btn.delete {
        background: var(--error-light);
        color: var(--error);
    }

    .icon-btn.delete:hover {
        background: var(--bg-hover);
    }

    /* Modal */
    .modal-overlay {
        display: none;
        position: fixed;
        inset: 0;
        background: rgba(0, 0, 0, 0.5);
        z-index: 1000;
        align-items: center;
        justify-content: center;
    }

    .modal-overlay.show {
        display: flex;
    }

    .modal-content {
        background: var(--bg-primary);
        border-radius: 16px;
        width: 100%;
        max-width: 500px;
        max-height: 90vh;
        overflow-y: auto;
        box-shadow: 0 20px 40px rgba(0, 0, 0, 0.2);
    }

    .modal-header {
        padding: 1.25rem 1.5rem;
        border-bottom: 1px solid var(--border-color);
        display: flex;
        justify-content: space-between;
        align-items: center;
    }

    .modal-title {
        font-size: 1.125rem;
        font-weight: 600;
        color: var(--text-primary);
    }

    .modal-close {
        background: none;
        border: none;
        font-size: 1.5rem;
        color: var(--text-tertiary);
        cursor: pointer;
    }

    .modal-body {
        padding: 1.5rem;
    }

    /* Icon Picker */
    .icon-grid {
        display: grid;
        grid-template-columns: repeat(6, 1fr);
        gap: 0.5rem;
        max-height: 150px;
        overflow-y: auto;
        padding: 0.5rem;
        border: 1px solid var(--border-color);
        border-radius: 8px;
    }

    .icon-option {
        width: 40px;
        height: 40px;
        border: 2px solid transparent;
        border-radius: 8px;
        display: flex;
        align-items: center;
        justify-content: center;
        cursor: pointer;
        transition: all 0.2s;
        background: var(--bg-secondary);
    }

    .icon-option:hover {
        background: var(--accent-light);
        border-color: #93C5FD;
    }

    .icon-option.selected {
        background: #3B82F6;
        color: white;
        border-color: #3B82F6;
    }

    /* Color Picker */
    .color-options {
        display: flex;
        gap: 0.5rem;
        flex-wrap: wrap;
    }

    .color-option {
        width: 36px;
        height: 36px;
        border-radius: 50%;
        cursor: pointer;
        border: 3px solid transparent;
        transition: all 0.2s;
    }

    .color-option:hover {
        transform: scale(1.1);
    }

    .color-option.selected {
        border-color: var(--text-primary);
    }

    /* Form */
    .form-group {
        margin-bottom: 1.25rem;
    }

    .form-label {
        display: block;
        font-size: 0.875rem;
        font-weight: 600;
        color: var(--text-primary);
        margin-bottom: 0.5rem;
    }

    .form-input {
        width: 100%;
        padding: 0.75rem 1rem;
        border: 2px solid var(--border-color);
        border-radius: 8px;
        font-size: 0.875rem;
        transition: all 0.2s;
    }

    .form-input:focus {
        outline: none;
        border-color: #3B82F6;
        box-shadow: 0 0 0 3px rgba(59, 130, 246, 0.1);
    }

    .form-textarea {
        min-height: 80px;
        resize: vertical;
    }

    [data-theme="dark"] .category-card {
        box-shadow: var(--shadow-md);
    }

    [data-theme="dark"] .icon-option:hover {
        border-color: rgba(147, 197, 253, 0.75);
    }
</style>

<div class="max-w-5xl mx-auto px-4 py-6">
    <!-- Header -->
    <div class="flex justify-between items-center mb-6">
        <div>
            <h1 class="text-2xl font-bold text-gray-900">📂 Category Management</h1>
            <p class="text-gray-600 mt-1">Manage course categories with drag & drop ordering</p>
        </div>
        <button onclick="openModal('add')"
            class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-lg font-medium flex items-center gap-2">
            <i class="fas fa-plus"></i> Add Category
        </button>
    </div>

    <!-- Messages -->
    <?php if ($success): ?>
        <div class="bg-green-50 border border-green-200 text-green-700 p-4 rounded-lg mb-6 flex items-center gap-2">
            <i class="fas fa-check-circle"></i>
            <?php echo htmlspecialchars($success); ?>
        </div>
    <?php endif; ?>

    <?php if ($error): ?>
        <div class="bg-red-50 border border-red-200 text-red-700 p-4 rounded-lg mb-6 flex items-center gap-2">
            <i class="fas fa-exclamation-circle"></i>
            <?php echo htmlspecialchars($error); ?>
        </div>
    <?php endif; ?>

    <!-- Categories List -->
    <div class="bg-gray-50 rounded-xl p-4">
        <div id="categories-list">
            <?php if (empty($categories)): ?>
                <div class="text-center py-12 text-gray-500">
                    <i class="fas fa-folder-open text-4xl mb-4"></i>
                    <p>No categories yet. Click "Add Category" to create one.</p>
                </div>
            <?php else: ?>
                <?php foreach ($categories as $cat): ?>
                    <div class="category-card <?php echo $cat['is_active'] ? '' : 'disabled'; ?>"
                        data-id="<?php echo $cat['id']; ?>" draggable="true">
                        <div class="drag-handle">
                            <i class="fas fa-grip-vertical"></i>
                        </div>
                        <div class="category-icon" style="background-color: <?php echo htmlspecialchars($cat['color']); ?>">
                            <i class="fas <?php echo htmlspecialchars($cat['icon']); ?>"></i>
                        </div>
                        <div class="category-info">
                            <div class="category-name"><?php echo htmlspecialchars($cat['name']); ?></div>
                            <div class="category-meta">
                                <?php echo $cat['actual_courses_count']; ?> course(s)
                                <?php if ($cat['description']): ?>
                                    · <?php echo htmlspecialchars(substr($cat['description'], 0, 50)); ?>...
                                <?php endif; ?>
                            </div>
                        </div>
                        <div class="category-actions">
                            <button class="toggle-btn <?php echo $cat['is_active'] ? 'active' : 'inactive'; ?>"
                                onclick="toggleStatus(<?php echo $cat['id']; ?>, this)">
                                <?php echo $cat['is_active'] ? '✓ Active' : '✗ Disabled'; ?>
                            </button>
                            <button class="icon-btn edit"
                                data-cat="<?php echo htmlspecialchars(json_encode($cat, JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT), ENT_QUOTES, 'UTF-8'); ?>"
                                data-cat-action="edit">
                                <i class="fas fa-pen"></i>
                            </button>
                            <button class="icon-btn delete"
                                data-cat-id="<?php echo (int) $cat['id']; ?>"
                                data-cat-name="<?php echo htmlspecialchars($cat['name'], ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8'); ?>"
                                data-cat-count="<?php echo (int) $cat['actual_courses_count']; ?>"
                                data-cat-action="delete">
                                <i class="fas fa-trash"></i>
                            </button>
                        </div>
                    </div>
                <?php endforeach; ?>
            <?php endif; ?>
        </div>
    </div>
</div>

<!-- Add/Edit Modal -->
<div class="modal-overlay" id="categoryModal">
    <div class="modal-content">
        <div class="modal-header">
            <h3 class="modal-title" id="modalTitle">Add Category</h3>
            <button class="modal-close" onclick="closeModal()">&times;</button>
        </div>
        <div class="modal-body">
            <form method="POST" id="categoryForm">
                <input type="hidden" name="csrf_token" value="<?php echo htmlspecialchars(generateCSRFToken()); ?>">
                <input type="hidden" name="action" id="formAction" value="add">
                <input type="hidden" name="id" id="formId" value="">

                <div class="form-group">
                    <label class="form-label">Category Name *</label>
                    <input type="text" name="name" id="formName" class="form-input" required
                        placeholder="e.g., Emergency Medicine">
                </div>

                <div class="form-group">
                    <label class="form-label">Description</label>
                    <textarea name="description" id="formDescription" class="form-input form-textarea"
                        placeholder="Brief description of this category"></textarea>
                </div>

                <div class="form-group">
                    <label class="form-label">Icon</label>
                    <input type="hidden" name="icon" id="formIcon" value="fa-folder">
                    <div class="icon-grid">
                        <?php foreach ($availableIcons as $icon): ?>
                            <div class="icon-option <?php echo $icon === 'fa-folder' ? 'selected' : ''; ?>"
                                data-icon="<?php echo $icon; ?>" onclick="selectIcon('<?php echo $icon; ?>')">
                                <i class="fas <?php echo $icon; ?>"></i>
                            </div>
                        <?php endforeach; ?>
                    </div>
                </div>

                <div class="form-group">
                    <label class="form-label">Color</label>
                    <input type="hidden" name="color" id="formColor" value="#3B82F6">
                    <div class="color-options">
                        <?php
                        $colors = ['#EF4444', '#F59E0B', '#10B981', '#3B82F6', '#8B5CF6', '#EC4899', '#6B7280', '#1F2937'];
                        foreach ($colors as $color):
                            ?>
                            <div class="color-option <?php echo $color === '#3B82F6' ? 'selected' : ''; ?>"
                                style="background-color: <?php echo $color; ?>" data-color="<?php echo $color; ?>"
                                onclick="selectColor('<?php echo $color; ?>')">
                            </div>
                        <?php endforeach; ?>
                    </div>
                </div>

                <div class="form-group">
                    <label class="flex items-center gap-2 cursor-pointer">
                        <input type="checkbox" name="is_active" id="formIsActive" checked class="w-5 h-5 rounded">
                        <span class="font-medium">Active (visible to students)</span>
                    </label>
                </div>

                <div class="flex gap-3 mt-6">
                    <button type="submit"
                        class="flex-1 bg-blue-600 hover:bg-blue-700 text-white py-2.5 rounded-lg font-medium">
                        <i class="fas fa-save mr-2"></i> Save Category
                    </button>
                    <button type="button" onclick="closeModal()"
                        class="px-6 py-2.5 border border-gray-300 rounded-lg text-gray-700 hover:bg-gray-50">
                        Cancel
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Delete Confirmation -->
<div class="modal-overlay" id="deleteModal">
    <div class="modal-content" style="max-width: 400px;">
        <div class="modal-header">
            <h3 class="modal-title">Delete Category</h3>
            <button class="modal-close" onclick="closeDeleteModal()">&times;</button>
        </div>
        <div class="modal-body">
            <p class="text-gray-600 mb-4" id="deleteMessage"></p>
            <form method="POST" id="deleteForm">
                <input type="hidden" name="csrf_token" value="<?php echo htmlspecialchars(generateCSRFToken()); ?>">
                <input type="hidden" name="action" value="delete">
                <input type="hidden" name="id" id="deleteId" value="">
                <div class="flex gap-3">
                    <button type="submit"
                        class="flex-1 bg-red-600 hover:bg-red-700 text-white py-2.5 rounded-lg font-medium">
                        <i class="fas fa-trash mr-2"></i> Delete
                    </button>
                    <button type="button" onclick="closeDeleteModal()"
                        class="px-6 py-2.5 border border-gray-300 rounded-lg text-gray-700 hover:bg-gray-50">
                        Cancel
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
    const csrfToken = <?php echo json_encode(generateCSRFToken()); ?>;

    // Modal functions
    document.addEventListener('click', function (ev) {
        const btn = ev.target.closest && ev.target.closest('[data-cat-action]');
        if (!btn) return;
        const action = btn.getAttribute('data-cat-action');
        if (action === 'edit') {
            let data = null;
            try { data = JSON.parse(btn.getAttribute('data-cat') || 'null'); } catch (_) { data = null; }
            openModal('edit', data);
        } else if (action === 'delete') {
            const id = parseInt(btn.getAttribute('data-cat-id') || '0', 10);
            const name = btn.getAttribute('data-cat-name') || '';
            const count = parseInt(btn.getAttribute('data-cat-count') || '0', 10);
            confirmDelete(id, name, count);
        }
    });

    function openModal(mode, data = null) {
        document.getElementById('categoryModal').classList.add('show');
        document.getElementById('formAction').value = mode;

        if (mode === 'edit' && data) {
            document.getElementById('modalTitle').textContent = 'Edit Category';
            document.getElementById('formId').value = data.id;
            document.getElementById('formName').value = data.name;
            document.getElementById('formDescription').value = data.description || '';
            document.getElementById('formIsActive').checked = data.is_active == 1;
            selectIcon(data.icon || 'fa-folder');
            selectColor(data.color || '#3B82F6');
        } else {
            document.getElementById('modalTitle').textContent = 'Add Category';
            document.getElementById('formId').value = '';
            document.getElementById('formName').value = '';
            document.getElementById('formDescription').value = '';
            document.getElementById('formIsActive').checked = true;
            selectIcon('fa-folder');
            selectColor('#3B82F6');
        }
    }

    function closeModal() {
        document.getElementById('categoryModal').classList.remove('show');
    }

    function selectIcon(icon) {
        document.getElementById('formIcon').value = icon;
        document.querySelectorAll('.icon-option').forEach(el => {
            el.classList.toggle('selected', el.dataset.icon === icon);
        });
    }

    function selectColor(color) {
        document.getElementById('formColor').value = color;
        document.querySelectorAll('.color-option').forEach(el => {
            el.classList.toggle('selected', el.dataset.color === color);
        });
    }

    // Toggle status
    function toggleStatus(id, btn) {
        fetch(window.location.href, {
            method: 'POST',
            headers: { 'Content-Type': 'application/x-www-form-urlencoded', 'X-Requested-With': 'XMLHttpRequest' },
            body: `action=toggle_status&id=${id}&csrf_token=${encodeURIComponent(csrfToken)}`
        })
            .then(r => r.json())
            .then(data => {
                if (data.success) {
                    const card = btn.closest('.category-card');
                    if (data.is_active) {
                        btn.className = 'toggle-btn active';
                        btn.textContent = '✓ Active';
                        card.classList.remove('disabled');
                    } else {
                        btn.className = 'toggle-btn inactive';
                        btn.textContent = '✗ Disabled';
                        card.classList.add('disabled');
                    }
                }
            });
    }

    // Delete
    function confirmDelete(id, name, count) {
        if (count > 0) {
            const p = document.getElementById('deleteMessage');
            p.textContent = '';
            const span = document.createElement('span');
            span.className = 'text-red-600 font-medium';
            span.textContent = 'Cannot delete "' + String(name == null ? '' : name) + '"';
            p.appendChild(span);
            p.appendChild(document.createElement('br'));
            p.appendChild(document.createTextNode('This category has ' + Number(count) + ' course(s). Please move or delete them first.'));
            document.querySelector('#deleteForm button[type="submit"]').style.display = 'none';
        } else {
            document.getElementById('deleteMessage').textContent = `Are you sure you want to delete "${name}"?`;
            document.querySelector('#deleteForm button[type="submit"]').style.display = '';
        }
        document.getElementById('deleteId').value = id;
        document.getElementById('deleteModal').classList.add('show');
    }

    function closeDeleteModal() {
        document.getElementById('deleteModal').classList.remove('show');
    }

    // Drag and drop
    let draggedItem = null;

    document.querySelectorAll('.category-card').forEach(card => {
        card.addEventListener('dragstart', function (e) {
            draggedItem = this;
            this.classList.add('dragging');
        });

        card.addEventListener('dragend', function (e) {
            this.classList.remove('dragging');
            saveOrder();
        });

        card.addEventListener('dragover', function (e) {
            e.preventDefault();
            const list = document.getElementById('categories-list');
            const afterElement = getDragAfterElement(list, e.clientY);
            if (afterElement == null) {
                list.appendChild(draggedItem);
            } else {
                list.insertBefore(draggedItem, afterElement);
            }
        });
    });

    function getDragAfterElement(container, y) {
        const elements = [...container.querySelectorAll('.category-card:not(.dragging)')];
        return elements.reduce((closest, child) => {
            const box = child.getBoundingClientRect();
            const offset = y - box.top - box.height / 2;
            if (offset < 0 && offset > closest.offset) {
                return { offset: offset, element: child };
            } else {
                return closest;
            }
        }, { offset: Number.NEGATIVE_INFINITY }).element;
    }

    function saveOrder() {
        const cards = document.querySelectorAll('.category-card');
        const orders = [];
        cards.forEach(card => orders.push(card.dataset.id));

        fetch(window.location.href, {
            method: 'POST',
            headers: { 'Content-Type': 'application/x-www-form-urlencoded', 'X-Requested-With': 'XMLHttpRequest' },
            body: `action=update_order&orders=${encodeURIComponent(JSON.stringify(orders))}&csrf_token=${encodeURIComponent(csrfToken)}`
        });
    }

    // Close modals on click outside
    document.querySelectorAll('.modal-overlay').forEach(modal => {
        modal.addEventListener('click', function (e) {
            if (e.target === this) {
                this.classList.remove('show');
            }
        });
    });
</script>

<?php require_once '../includes/footer.php'; ?>
