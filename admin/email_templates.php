<?php
/** @note PHP 8.4+ runtime target (EduBasic modernization) */
/**
 * Email Templates Management
 * Admin panel for managing email templates
 */

require_once '../includes/auth.php';
require_once '../includes/csrf.php';
checkRole('admin');

$pageTitle = 'Email Templates';
require_once '../includes/header.php';

$db = getDB();
$error = '';
$success = '';
$csrfToken = generateCSRFToken();

function normalizeVariables($variablesRaw, &$error)
{
    $variablesRaw = trim($variablesRaw ?? '');
    if ($variablesRaw === '') {
        return '';
    }

    $decoded = json_decode($variablesRaw, true);
    if (!is_array($decoded)) {
        $error = 'Variables must be a valid JSON array.';
        return null;
    }

    foreach ($decoded as $value) {
        if (!is_string($value) || trim($value) === '') {
            $error = 'Variables must be a JSON array of strings.';
            return null;
        }
    }

    return json_encode(array_values($decoded));
}

// Handle form submissions
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!isset($_POST['csrf_token']) || !validateCSRFToken($_POST['csrf_token'])) {
        $error = 'Security validation failed. Please refresh the page and try again.';
    } elseif (isset($_POST['action'])) {
        try {
            switch ($_POST['action']) {
                case 'update_template':
                    $template_id = (int)$_POST['template_id'];
                    $subject = trim($_POST['subject']);
                    $body = trim($_POST['body']);
                    $variables = normalizeVariables($_POST['variables'] ?? '', $error);
                    if ($variables === null) {
                        break;
                    }

                    if (empty($subject) || empty($body)) {
                        $error = 'Subject and body are required.';
                        break;
                    }

                    $stmt = $db->prepare("SELECT id FROM email_templates WHERE id = ?");
                    $stmt->execute([$template_id]);
                    if (!$stmt->fetch()) {
                        $error = 'Template not found.';
                        break;
                    }

                    $stmt = $db->prepare("UPDATE email_templates SET subject = ?, body = ?, variables = ? WHERE id = ?");
                    $stmt->execute([$subject, $body, $variables, $template_id]);
                    $success = 'Email template updated successfully.';
                    break;

                case 'add_template':
                    $template_key = trim($_POST['template_key']);
                    $subject = trim($_POST['subject']);
                    $body = trim($_POST['body']);
                    $variables = normalizeVariables($_POST['variables'] ?? '', $error);
                    if ($variables === null) {
                        break;
                    }

                    if (empty($template_key) || empty($subject) || empty($body)) {
                        $error = 'Template key, subject and body are required.';
                        break;
                    }

                    if (!preg_match('/^[a-z0-9_]+$/', $template_key)) {
                        $error = 'Template key must use lowercase letters, numbers, and underscores only.';
                        break;
                    }

                    // Check if template key already exists
                    $stmt = $db->prepare("SELECT id FROM email_templates WHERE template_key = ?");
                    $stmt->execute([$template_key]);
                    if ($stmt->fetch()) {
                        $error = 'Template key already exists.';
                        break;
                    }

                    $stmt = $db->prepare("INSERT INTO email_templates (template_key, subject, body, variables) VALUES (?, ?, ?, ?)");
                    $stmt->execute([$template_key, $subject, $body, $variables]);
                    $success = 'Email template added successfully.';
                    break;

                case 'delete_template':
                    $template_id = (int)$_POST['template_id'];

                    $stmt = $db->prepare("SELECT id FROM email_templates WHERE id = ?");
                    $stmt->execute([$template_id]);
                    if (!$stmt->fetch()) {
                        $error = 'Template not found.';
                        break;
                    }

                    $stmt = $db->prepare("DELETE FROM email_templates WHERE id = ?");
                    $stmt->execute([$template_id]);
                    $success = 'Email template deleted successfully.';
                    break;
            }
        } catch (Exception $e) {
            error_log("Error in email templates: " . $e->getMessage());
            $error = 'An error occurred while processing the request.';
        }
    }
}

// Get all templates
$templates = [];
try {
    $stmt = $db->prepare("SELECT * FROM email_templates ORDER BY template_key ASC");
    $stmt->execute();
    $templates = $stmt->fetchAll();
} catch (Exception $e) {
    error_log("Error fetching email templates: " . $e->getMessage());
    $error = 'Failed to load email templates.';
}
?>

<div class="max-w-7xl mx-auto px-4 py-8">
    <div class="mb-8">
        <div class="flex justify-between items-center">
            <div>
                <h1 class="text-3xl font-bold text-gray-900">Email Templates</h1>
                <p class="text-gray-600 mt-2">Manage email templates for system notifications</p>
            </div>
            <button onclick="openAddModal()" class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-lg flex items-center">
                <i class="fas fa-plus mr-2"></i>Add Template
            </button>
        </div>
    </div>

    <?php if ($error): ?>
    <div class="bg-red-50 text-red-700 p-4 rounded-lg mb-6 flex items-center">
        <i class="fas fa-exclamation-circle mr-2"></i>
        <?php echo htmlspecialchars($error, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8'); ?>
    </div>
    <?php endif; ?>

    <?php if ($success): ?>
    <div class="bg-green-50 text-green-700 p-4 rounded-lg mb-6 flex items-center">
        <i class="fas fa-check-circle mr-2"></i>
        <?php echo htmlspecialchars($success, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8'); ?>
    </div>
    <?php endif; ?>

    <!-- Templates Table -->
    <div class="bg-white rounded-lg shadow overflow-hidden">
        <div class="px-6 py-4 border-b border-gray-200">
            <h2 class="text-lg font-medium text-gray-900">Email Templates (<?php echo count($templates); ?>)</h2>
        </div>

        <?php if (empty($templates)): ?>
        <div class="px-6 py-8 text-center text-gray-500">
            <i class="fas fa-envelope text-4xl mb-4"></i>
            <p>No email templates found.</p>
        </div>
        <?php else: ?>
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-200">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Template Key</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Subject</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Variables</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Updated</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Actions</th>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y divide-gray-200">
                    <?php foreach ($templates as $template): ?>
                    <tr>
                        <td class="px-6 py-4 whitespace-nowrap">
                            <div class="text-sm font-medium text-gray-900"><?php echo htmlspecialchars($template['template_key'], ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8'); ?></div>
                        </td>
                        <td class="px-6 py-4">
                            <div class="text-sm text-gray-900 max-w-sm truncate" title="<?php echo htmlspecialchars($template['subject'], ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8'); ?>">
                                <?php echo htmlspecialchars($template['subject'], ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8'); ?>
                            </div>
                        </td>
                        <td class="px-6 py-4">
                            <div class="text-sm text-gray-500 max-w-xs truncate" title="<?php echo htmlspecialchars($template['variables'] ?? '', ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8'); ?>">
                                <?php
                                $variables = json_decode($template['variables'] ?? '[]', true);
                                if (is_array($variables) && !empty($variables)) {
                                    echo htmlspecialchars(implode(', ', $variables));
                                } else {
                                    echo 'No variables';
                                }
                                ?>
                            </div>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                            <?php echo date('M j, Y g:i A', strtotime($template['updated_at'])); ?>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                            <button onclick='openEditModal(<?php echo (int)$template["id"]; ?>, <?php echo htmlspecialchars(json_encode($template["template_key"]), ENT_QUOTES, "UTF-8"); ?>, <?php echo htmlspecialchars(json_encode($template["subject"]), ENT_QUOTES, "UTF-8"); ?>, <?php echo htmlspecialchars(json_encode($template["body"]), ENT_QUOTES, "UTF-8"); ?>, <?php echo htmlspecialchars(json_encode($template["variables"] ?? ""), ENT_QUOTES, "UTF-8"); ?>)' class="text-blue-600 hover:text-blue-900 mr-3">
                                <i class="fas fa-edit mr-1"></i>Edit
                            </button>
                            <button onclick='openPreviewModal(<?php echo htmlspecialchars(json_encode($template["subject"]), ENT_QUOTES, "UTF-8"); ?>, <?php echo htmlspecialchars(json_encode($template["body"]), ENT_QUOTES, "UTF-8"); ?>)' class="text-green-600 hover:text-green-900 mr-3">
                                <i class="fas fa-eye mr-1"></i>Preview
                            </button>
                            <button onclick='openDeleteModal(<?php echo (int)$template["id"]; ?>, <?php echo htmlspecialchars(json_encode($template["template_key"]), ENT_QUOTES, "UTF-8"); ?>)' class="text-red-600 hover:text-red-900">
                                <i class="fas fa-trash mr-1"></i>Delete
                            </button>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
        <?php endif; ?>
    </div>
</div>

<!-- Edit Modal -->
<div id="editModal" class="fixed inset-0 bg-gray-600 bg-opacity-50 overflow-y-auto h-full w-full hidden z-50">
    <div class="relative top-20 mx-auto p-5 border w-11/12 md:w-4/5 lg:w-3/4 shadow-lg rounded-md bg-white max-h-screen overflow-y-auto">
        <div class="mt-3">
            <h3 class="text-lg font-medium text-gray-900 mb-4">Edit Email Template</h3>

            <form method="POST" id="editForm">
                <input type="hidden" name="action" value="update_template">
                <input type="hidden" name="template_id" id="edit_template_id">
                <input type="hidden" name="csrf_token" value="<?php echo htmlspecialchars($csrfToken, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8'); ?>">

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div class="md:col-span-2">
                        <label class="block text-sm font-medium text-gray-700 mb-2">Template Key</label>
                        <div class="bg-gray-50 p-3 rounded-md">
                            <span id="edit_template_key" class="font-medium text-gray-900"></span>
                        </div>
                    </div>

                    <div class="md:col-span-2">
                        <label for="edit_subject" class="block text-sm font-medium text-gray-700">Subject *</label>
                        <input type="text" name="subject" id="edit_subject" class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm py-2 px-3 focus:outline-none focus:ring-blue-500 focus:border-blue-500" required>
                    </div>

                    <div class="md:col-span-2">
                        <label for="edit_variables" class="block text-sm font-medium text-gray-700">Variables (JSON array)</label>
                        <input type="text" name="variables" id="edit_variables" class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm py-2 px-3 focus:outline-none focus:ring-blue-500 focus:border-blue-500" placeholder='["first_name", "last_name"]'>
                        <p class="text-xs text-gray-500 mt-1">JSON array of variable names that can be used in the template</p>
                    </div>

                    <div class="md:col-span-2">
                        <label for="edit_body" class="block text-sm font-medium text-gray-700">Email Body *</label>
                        <textarea name="body" id="edit_body" rows="12" class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm py-2 px-3 focus:outline-none focus:ring-blue-500 focus:border-blue-500 font-mono text-sm" placeholder="Hello {first_name},

Welcome to our platform..." required></textarea>
                        <p class="text-xs text-gray-500 mt-1">Use {variable_name} syntax to insert dynamic content</p>
                    </div>
                </div>

                <div class="flex justify-end space-x-3 mt-6">
                    <button type="button" onclick="closeEditModal()" class="px-4 py-2 border border-gray-300 rounded-md text-gray-700 hover:bg-gray-50">
                        Cancel
                    </button>
                    <button type="submit" class="px-4 py-2 bg-blue-600 text-white rounded-md hover:bg-blue-700">
                        <i class="fas fa-save mr-2"></i>Update Template
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Add Modal -->
<div id="addModal" class="fixed inset-0 bg-gray-600 bg-opacity-50 overflow-y-auto h-full w-full hidden z-50">
    <div class="relative top-20 mx-auto p-5 border w-11/12 md:w-4/5 lg:w-3/4 shadow-lg rounded-md bg-white max-h-screen overflow-y-auto">
        <div class="mt-3">
            <h3 class="text-lg font-medium text-gray-900 mb-4">Add New Email Template</h3>

            <form method="POST" id="addForm">
                <input type="hidden" name="action" value="add_template">
                <input type="hidden" name="csrf_token" value="<?php echo htmlspecialchars($csrfToken, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8'); ?>">

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <label for="add_template_key" class="block text-sm font-medium text-gray-700">Template Key *</label>
                        <input type="text" name="template_key" id="add_template_key" class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm py-2 px-3 focus:outline-none focus:ring-blue-500 focus:border-blue-500" placeholder="e.g., welcome_email" required>
                        <p class="text-xs text-gray-500 mt-1">Unique identifier, use lowercase with underscores</p>
                    </div>

                    <div class="md:col-span-2">
                        <label for="add_subject" class="block text-sm font-medium text-gray-700">Subject *</label>
                        <input type="text" name="subject" id="add_subject" class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm py-2 px-3 focus:outline-none focus:ring-blue-500 focus:border-blue-500" placeholder="Email subject line" required>
                    </div>

                    <div class="md:col-span-2">
                        <label for="add_variables" class="block text-sm font-medium text-gray-700">Variables (JSON array)</label>
                        <input type="text" name="variables" id="add_variables" class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm py-2 px-3 focus:outline-none focus:ring-blue-500 focus:border-blue-500" placeholder='["first_name", "last_name"]'>
                        <p class="text-xs text-gray-500 mt-1">JSON array of variable names that can be used in the template</p>
                    </div>

                    <div class="md:col-span-2">
                        <label for="add_body" class="block text-sm font-medium text-gray-700">Email Body *</label>
                        <textarea name="body" id="add_body" rows="12" class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm py-2 px-3 focus:outline-none focus:ring-blue-500 focus:border-blue-500 font-mono text-sm" placeholder="Hello {first_name},

Welcome to our platform..." required></textarea>
                        <p class="text-xs text-gray-500 mt-1">Use {variable_name} syntax to insert dynamic content</p>
                    </div>
                </div>

                <div class="flex justify-end space-x-3 mt-6">
                    <button type="button" onclick="closeAddModal()" class="px-4 py-2 border border-gray-300 rounded-md text-gray-700 hover:bg-gray-50">
                        Cancel
                    </button>
                    <button type="submit" class="px-4 py-2 bg-green-600 text-white rounded-md hover:bg-green-700">
                        <i class="fas fa-plus mr-2"></i>Add Template
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Preview Modal -->
<div id="previewModal" class="fixed inset-0 bg-gray-600 bg-opacity-50 overflow-y-auto h-full w-full hidden z-50">
    <div class="relative top-20 mx-auto p-5 border w-11/12 md:w-4/5 lg:w-3/4 shadow-lg rounded-md bg-white">
        <div class="mt-3">
            <h3 class="text-lg font-medium text-gray-900 mb-4">Email Preview</h3>

            <div class="bg-gray-50 border rounded-lg p-4 mb-4">
                <h4 class="font-medium text-gray-900 mb-2">Subject:</h4>
                <div id="preview_subject" class="text-gray-700 mb-4 p-2 bg-white rounded border"></div>

                <h4 class="font-medium text-gray-900 mb-2">Body:</h4>
                <div id="preview_body" class="text-gray-700 p-2 bg-white rounded border whitespace-pre-line font-mono text-sm"></div>
            </div>

            <div class="flex justify-end">
                <button type="button" onclick="closePreviewModal()" class="px-4 py-2 bg-gray-600 text-white rounded-md hover:bg-gray-700">
                    <i class="fas fa-times mr-2"></i>Close
                </button>
            </div>
        </div>
    </div>
</div>

<!-- Delete Modal -->
<div id="deleteModal" class="fixed inset-0 bg-gray-600 bg-opacity-50 overflow-y-auto h-full w-full hidden z-50">
    <div class="relative top-20 mx-auto p-5 border w-11/12 md:w-3/4 lg:w-1/2 shadow-lg rounded-md bg-white">
        <div class="mt-3">
            <h3 class="text-lg font-medium text-gray-900 mb-4">Delete Email Template</h3>
            <div class="bg-red-50 border-l-4 border-red-400 p-4 mb-4">
                <div class="flex">
                    <div class="flex-shrink-0">
                        <i class="fas fa-exclamation-triangle text-red-400"></i>
                    </div>
                    <div class="ml-3">
                        <p class="text-sm text-red-700">
                            Are you sure you want to delete the email template "<span id="delete_template_name" class="font-medium"></span>"?
                            This action cannot be undone and may affect system functionality.
                        </p>
                    </div>
                </div>
            </div>

            <form method="POST" id="deleteForm">
                <input type="hidden" name="action" value="delete_template">
                <input type="hidden" name="template_id" id="delete_template_id">
                <input type="hidden" name="csrf_token" value="<?php echo htmlspecialchars($csrfToken, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8'); ?>">

                <div class="flex justify-end space-x-3">
                    <button type="button" onclick="closeDeleteModal()" class="px-4 py-2 border border-gray-300 rounded-md text-gray-700 hover:bg-gray-50">
                        Cancel
                    </button>
                    <button type="submit" class="px-4 py-2 bg-red-600 text-white rounded-md hover:bg-red-700">
                        <i class="fas fa-trash mr-2"></i>Delete Template
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
function openEditModal(id, key, subject, body, variables) {
    document.getElementById('edit_template_id').value = id;
    document.getElementById('edit_template_key').textContent = key;
    document.getElementById('edit_subject').value = subject;
    document.getElementById('edit_body').value = body;
    document.getElementById('edit_variables').value = variables;
    document.getElementById('editModal').classList.remove('hidden');
}

function closeEditModal() {
    document.getElementById('editModal').classList.add('hidden');
}

function openAddModal() {
    document.getElementById('add_template_key').value = '';
    document.getElementById('add_subject').value = '';
    document.getElementById('add_body').value = '';
    document.getElementById('add_variables').value = '';
    document.getElementById('addModal').classList.remove('hidden');
}

function closeAddModal() {
    document.getElementById('addModal').classList.add('hidden');
}

function openPreviewModal(subject, body) {
    document.getElementById('preview_subject').textContent = subject;
    document.getElementById('preview_body').textContent = body;
    document.getElementById('previewModal').classList.remove('hidden');
}

function closePreviewModal() {
    document.getElementById('previewModal').classList.add('hidden');
}

function openDeleteModal(id, key) {
    document.getElementById('delete_template_id').value = id;
    document.getElementById('delete_template_name').textContent = key;
    document.getElementById('deleteModal').classList.remove('hidden');
}

function closeDeleteModal() {
    document.getElementById('deleteModal').classList.add('hidden');
}

// Close modals when clicking outside
document.getElementById('editModal').addEventListener('click', function(e) {
    if (e.target === this) closeEditModal();
});

document.getElementById('addModal').addEventListener('click', function(e) {
    if (e.target === this) closeAddModal();
});

document.getElementById('previewModal').addEventListener('click', function(e) {
    if (e.target === this) closePreviewModal();
});

document.getElementById('deleteModal').addEventListener('click', function(e) {
    if (e.target === this) closeDeleteModal();
});
</script>

<?php require_once '../includes/footer.php'; ?>
