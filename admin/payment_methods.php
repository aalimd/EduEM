<?php
/** @note PHP 8.4+ runtime target (EduBasic modernization) */
/**
 * Payment Methods Management
 * Admin interface for managing payment methods
 */

require_once '../includes/auth.php';
require_once '../includes/subscription_functions.php';
checkRole('admin');

require_once '../config/db.php';
require_once '../includes/csrf.php';

$db = getDB();
$error = '';
$success = '';

// Handle form submission for adding/editing payment methods
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    requireCSRFToken();
    try {
        if (isset($_POST['action'])) {
            if ($_POST['action'] === 'add' || $_POST['action'] === 'edit') {
                $name = trim($_POST['name'] ?? '');
                $description = trim($_POST['description'] ?? '');
                $provider = $_POST['provider'] ?? 'other';
                $provider_config_input = trim($_POST['provider_config'] ?? '');
                $bank_name = trim($_POST['bank_name'] ?? '');
                $account_name = trim($_POST['account_name'] ?? '');
                $account_number = trim($_POST['account_number'] ?? '');
                $iban = trim($_POST['iban'] ?? '');
                $swift = trim($_POST['swift'] ?? '');
                $instructions = trim($_POST['instructions'] ?? '');
                $provider_config = $provider === 'bank_transfer'
                    ? json_encode([
                        'bank_name' => $bank_name,
                        'account_name' => $account_name,
                        'account_number' => $account_number,
                        'iban' => $iban,
                        'swift' => $swift,
                        'instructions' => $instructions
                    ], JSON_UNESCAPED_UNICODE)
                    : $provider_config_input;
                $currency = strtoupper(preg_replace('/[^A-Za-z]/', '', (string) ($_POST['currency'] ?? 'SAR')));
                $currency = substr($currency, 0, 8);
                if ($currency === '') { $currency = 'SAR'; }
                $is_active = isset($_POST['is_active']) ? 1 : 0;
                $sort_order = (int) ($_POST['sort_order'] ?? 0);
                $processing_fee = (float) ($_POST['processing_fee'] ?? 0);
                $min_amount = (float) ($_POST['min_amount'] ?? 0);
                $max_amount = (float) ($_POST['max_amount'] ?? 999999.99);
                $test_mode = isset($_POST['test_mode']) ? 1 : 0;

                if (empty($name)) {
                    throw new Exception('Payment method name is required.');
                }

                if ($processing_fee < 0 || $processing_fee > 100) {
                    throw new Exception('Processing fee must be between 0 and 100.');
                }

                if ($min_amount < 0) {
                    throw new Exception('Minimum amount cannot be negative.');
                }

                if ($max_amount < $min_amount) {
                    throw new Exception('Maximum amount must be greater than minimum amount.');
                }

                $data = [
                    'name' => $name,
                    'description' => $description,
                    'provider' => $provider,
                    'provider_config' => $provider_config,
                    'currency' => $currency,
                    'is_active' => $is_active,
                    'sort_order' => $sort_order,
                    'processing_fee' => $processing_fee,
                    'min_amount' => $min_amount,
                    'max_amount' => $max_amount,
                    'test_mode' => $test_mode
                ];

                if ($_POST['action'] === 'add') {
                    $stmt = $db->prepare("INSERT INTO payment_methods (name, description, provider, provider_config, currency, is_active, sort_order, processing_fee, min_amount, max_amount, test_mode) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");
                    $stmt->execute([
                        $data['name'],
                        $data['description'],
                        $data['provider'],
                        $data['provider_config'],
                        $data['currency'],
                        $data['is_active'],
                        $data['sort_order'],
                        $data['processing_fee'],
                        $data['min_amount'],
                        $data['max_amount'],
                        $data['test_mode']
                    ]);
                    $success = 'Payment method added successfully.';
                } else {
                    $id = (int) $_POST['id'];
                    $stmt = $db->prepare("UPDATE payment_methods SET name=?, description=?, provider=?, provider_config=?, currency=?, is_active=?, sort_order=?, processing_fee=?, min_amount=?, max_amount=?, test_mode=? WHERE id=?");
                    $stmt->execute([
                        $data['name'],
                        $data['description'],
                        $data['provider'],
                        $data['provider_config'],
                        $data['currency'],
                        $data['is_active'],
                        $data['sort_order'],
                        $data['processing_fee'],
                        $data['min_amount'],
                        $data['max_amount'],
                        $data['test_mode'],
                        $id
                    ]);
                    $success = 'Payment method updated successfully.';
                }
            } elseif ($_POST['action'] === 'delete') {
                $id = (int) $_POST['id'];
                $usageStmt = $db->prepare("SELECT COUNT(*) FROM payment_transactions WHERE payment_method_id = ?");
                $usageStmt->execute([$id]);
                $usageCount = (int) $usageStmt->fetchColumn();
                if ($usageCount > 0) {
                    throw new Exception('Cannot delete this payment method because it has ' . $usageCount . ' transaction(s). Disable it instead.');
                }
                $stmt = $db->prepare("DELETE FROM payment_methods WHERE id=?");
                $stmt->execute([$id]);
                $success = 'Payment method deleted successfully.';
            } elseif ($_POST['action'] === 'toggle') {
                $id = (int) $_POST['id'];
                $stmt = $db->prepare("UPDATE payment_methods SET is_active = NOT is_active WHERE id=?");
                $stmt->execute([$id]);
                $success = 'Payment method status updated successfully.';
            }
        }
    } catch (Exception $e) {
        $error = ($e instanceof PDOException)
            ? 'Database operation failed. Please try again.'
            : $e->getMessage();
        error_log("Payment methods error: " . $e->getMessage());
    }
}

$pageTitle = 'Payment Methods Management';
require_once '../includes/header.php';

// Fetch all payment methods
try {
    $stmt = $db->query("SELECT * FROM payment_methods ORDER BY sort_order, name");
    $paymentMethods = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch (Exception $e) {
    error_log("Error fetching payment methods: " . $e->getMessage());
    $paymentMethods = [];
}
?>

<div class="max-w-7xl mx-auto px-4 py-8">
    <div class="mb-8">
        <h1 class="text-3xl font-bold text-gray-800"><?php echo $pageTitle; ?></h1>
        <p class="text-gray-600 mt-2">Manage payment methods for the platform</p>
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

    <!-- Add New Payment Method Button -->
    <div class="mb-6">
        <button onclick="openModal('addModal')"
            class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-lg font-medium transition-colors duration-200">
            <i class="fas fa-plus mr-2"></i>Add Payment Method
        </button>
    </div>

    <!-- Payment Methods Table -->
    <div class="bg-white rounded-lg shadow-md overflow-hidden">
        <div class="px-6 py-4 border-b border-gray-200">
            <h2 class="text-xl font-semibold text-gray-800">Payment Methods</h2>
        </div>
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-200">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Name
                        </th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                            Provider</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                            Currency</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Fee
                        </th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                            Limits</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                            Status</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                            Actions</th>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y divide-gray-200">
                    <?php foreach ($paymentMethods as $method): ?>
                        <tr>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <div class="text-sm font-medium text-gray-900">
                                    <?php echo htmlspecialchars($method['name'], ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8'); ?>
                                </div>
                                <div class="text-sm text-gray-500">
                                    <?php echo htmlspecialchars($method['description'] ?? '', ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8'); ?>
                                </div>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <span
                                    class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-blue-100 text-blue-800">
                                    <?php echo htmlspecialchars(ucfirst(str_replace('_', ' ', $method['provider']))); ?>
                                </span>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                <?php echo htmlspecialchars($method['currency'], ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8'); ?>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                <?php echo number_format($method['processing_fee'], 2); ?>%
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                <?php echo number_format($method['min_amount'], 2); ?> -
                                <?php echo number_format($method['max_amount'], 2); ?>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <form method="post" class="inline">
                                    <?php echo csrfTokenField(); ?>
                                    <input type="hidden" name="action" value="toggle">
                                    <input type="hidden" name="id" value="<?php echo $method['id']; ?>">
                                    <button type="submit"
                                        class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium <?php echo $method['is_active'] ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800'; ?>">
                                        <?php echo $method['is_active'] ? 'Active' : 'Inactive'; ?>
                                    </button>
                                </form>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                                <button onclick="editMethod(<?php echo $method['id']; ?>)"
                                    class="text-indigo-600 hover:text-indigo-900 mr-4">
                                    <i class="fas fa-edit"></i> Edit
                                </button>
                                <form method="post" class="inline"
                                    onsubmit="return confirm('Are you sure you want to delete this payment method?')">
                                    <?php echo csrfTokenField(); ?>
                                    <input type="hidden" name="action" value="delete">
                                    <input type="hidden" name="id" value="<?php echo $method['id']; ?>">
                                    <button type="submit" class="text-red-600 hover:text-red-900">
                                        <i class="fas fa-trash"></i> Delete
                                    </button>
                                </form>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
        <?php if (empty($paymentMethods)): ?>
            <div class="px-6 py-4 text-center text-gray-500">
                No payment methods found. <button onclick="openModal('addModal')"
                    class="text-blue-600 hover:text-blue-800">Add your first payment method</button>.
            </div>
        <?php endif; ?>
    </div>
</div>

<!-- Add/Edit Modal -->
<div id="addModal" class="fixed inset-0 bg-gray-600 bg-opacity-50 overflow-y-auto h-full w-full hidden z-50">
    <div class="relative top-20 mx-auto p-5 border w-11/12 md:w-3/4 lg:w-1/2 shadow-lg rounded-md bg-white">
        <div class="mt-3">
            <div class="flex items-center justify-between mb-4">
                <h3 class="text-lg font-medium text-gray-900" id="modalTitle">Add Payment Method</h3>
                <button onclick="closeModal('addModal')" class="text-gray-400 hover:text-gray-600">
                    <i class="fas fa-times"></i>
                </button>
            </div>
            <form method="post" id="paymentMethodForm">
                <?php echo csrfTokenField(); ?>
                <input type="hidden" name="action" value="add" id="formAction">
                <input type="hidden" name="id" id="methodId">

                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700">Name *</label>
                        <input type="text" name="name" id="methodName" required
                            class="mt-1 block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500">
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700">Provider</label>
                        <select name="provider" id="methodProvider"
                            class="mt-1 block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500">
                            <option value="credit_card">Credit Card</option>
                            <option value="mada">Mada</option>
                            <option value="apple_pay">Apple Pay</option>
                            <option value="google_pay">Google Pay</option>
                            <option value="stc_pay">STC Pay</option>
                            <option value="paypal">PayPal</option>
                            <option value="stripe">Stripe</option>
                            <option value="bank_transfer">Bank Transfer</option>
                            <option value="manual">Manual / Cash</option>
                            <option value="cash">Cash (Legacy)</option>
                            <option value="other" selected>Other</option>
                        </select>
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700">Currency</label>
                        <select name="currency" id="methodCurrency"
                            class="mt-1 block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500">
                            <?php
                            $currencies = function_exists('getSupportedCurrencies') ? getSupportedCurrencies() : [
                                'USD' => ['name' => 'US Dollar', 'symbol' => '$'],
                                'EUR' => ['name' => 'Euro', 'symbol' => '€'],
                                'GBP' => ['name' => 'British Pound', 'symbol' => '£'],
                                'SAR' => ['name' => 'Saudi Riyal', 'symbol' => 'SAR'],
                                'AED' => ['name' => 'UAE Dirham', 'symbol' => 'AED']
                            ];
                            foreach ($currencies as $code => $info) {
                                echo '<option value="' . $code . '">' . $code . ' - ' . $info['name'] . '</option>';
                            }
                            ?>
                        </select>
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700">Processing Fee (%)</label>
                        <input type="number" name="processing_fee" id="methodProcessingFee" step="0.01" min="0"
                            max="100" value="0.00"
                            class="mt-1 block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500">
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700">Minimum Amount</label>
                        <input type="number" name="min_amount" id="methodMinAmount" step="0.01" min="0" value="0.00"
                            class="mt-1 block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500">
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700">Maximum Amount</label>
                        <input type="number" name="max_amount" id="methodMaxAmount" step="0.01" min="0"
                            value="999999.99"
                            class="mt-1 block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500">
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700">Sort Order</label>
                        <input type="number" name="sort_order" id="methodSortOrder" min="0" value="0"
                            class="mt-1 block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500">
                    </div>

                    <div class="flex items-center space-x-4">
                        <div class="flex items-center">
                            <input type="checkbox" name="is_active" id="methodIsActive" checked
                                class="h-4 w-4 text-blue-600 focus:ring-blue-500 border-gray-300 rounded">
                            <label for="methodIsActive" class="ml-2 block text-sm text-gray-900">Active</label>
                        </div>
                        <div class="flex items-center">
                            <input type="checkbox" name="test_mode" id="methodTestMode" checked
                                class="h-4 w-4 text-blue-600 focus:ring-blue-500 border-gray-300 rounded">
                            <label for="methodTestMode" class="ml-2 block text-sm text-gray-900">Test Mode</label>
                        </div>
                    </div>
                </div>

                <div class="mt-4">
                    <label class="block text-sm font-medium text-gray-700">Description</label>
                    <textarea name="description" id="methodDescription" rows="3"
                        class="mt-1 block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500"></textarea>
                </div>

                <div class="mt-4 hidden" id="bankTransferFields">
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-700">Bank Name</label>
                            <input type="text" name="bank_name" id="bankName"
                                class="mt-1 block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700">Account Name</label>
                            <input type="text" name="account_name" id="accountName"
                                class="mt-1 block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700">Account Number</label>
                            <input type="text" name="account_number" id="accountNumber"
                                class="mt-1 block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700">IBAN</label>
                            <input type="text" name="iban" id="iban"
                                class="mt-1 block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700">SWIFT</label>
                            <input type="text" name="swift" id="swift"
                                class="mt-1 block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700">Instructions</label>
                            <input type="text" name="instructions" id="bankInstructions"
                                class="mt-1 block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500">
                        </div>
                    </div>
                </div>

                <div class="mt-4" id="providerConfigFields">
                    <label class="block text-sm font-medium text-gray-700">Provider Configuration (JSON)</label>
                    <textarea name="provider_config" id="methodProviderConfig" rows="4"
                        placeholder='{"api_key": "your_key", "webhook_secret": "your_secret"}'
                        class="mt-1 block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500 font-mono text-sm"></textarea>
                    <p class="mt-1 text-sm text-gray-500">JSON configuration for the payment provider (API keys,
                        webhooks, etc.)</p>
                </div>

                <div class="flex justify-end mt-6 space-x-3">
                    <button type="button" onclick="closeModal('addModal')"
                        class="px-4 py-2 border border-gray-300 rounded-md text-gray-700 hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500">
                        Cancel
                    </button>
                    <button type="submit"
                        class="px-4 py-2 bg-blue-600 border border-transparent rounded-md text-white hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500">
                        <span id="submitText">Add Payment Method</span>
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
    // Modal functions
    function openModal(modalId) {
        document.getElementById(modalId).classList.remove('hidden');
        document.getElementById('modalTitle').textContent = 'Add Payment Method';
        document.getElementById('formAction').value = 'add';
        document.getElementById('submitText').textContent = 'Add Payment Method';
        document.getElementById('paymentMethodForm').reset();
        togglePaymentFields();
    }

    function closeModal(modalId) {
        document.getElementById(modalId).classList.add('hidden');
    }

    function editMethod(id) {
        // In a real implementation, you would fetch the method data via AJAX
        // For now, we'll use a simple approach
        fetch(`get_payment_method.php?id=${id}`)
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    const method = data.method;
                    document.getElementById('modalTitle').textContent = 'Edit Payment Method';
                    document.getElementById('formAction').value = 'edit';
                    document.getElementById('methodId').value = method.id;
                    document.getElementById('methodName').value = method.name;
                    document.getElementById('methodDescription').value = method.description || '';
                    document.getElementById('methodProvider').value = method.provider;
                    document.getElementById('methodCurrency').value = method.currency;
                    document.getElementById('methodProcessingFee').value = method.processing_fee;
                    document.getElementById('methodMinAmount').value = method.min_amount;
                    document.getElementById('methodMaxAmount').value = method.max_amount;
                    document.getElementById('methodSortOrder').value = method.sort_order;
                    document.getElementById('methodIsActive').checked = method.is_active == 1;
                    document.getElementById('methodTestMode').checked = method.test_mode == 1;
                    document.getElementById('methodProviderConfig').value = method.provider_config || '';
                    let config = {};
                    try {
                        config = method.provider_config ? JSON.parse(method.provider_config) : {};
                    } catch (e) {
                        config = {};
                    }
                    document.getElementById('bankName').value = config.bank_name || '';
                    document.getElementById('accountName').value = config.account_name || '';
                    document.getElementById('accountNumber').value = config.account_number || '';
                    document.getElementById('iban').value = config.iban || '';
                    document.getElementById('swift').value = config.swift || '';
                    document.getElementById('bankInstructions').value = config.instructions || '';
                    togglePaymentFields();
                    document.getElementById('submitText').textContent = 'Update Payment Method';
                    document.getElementById('addModal').classList.remove('hidden');
                }
            })
            .catch(error => {
                alert('Error loading payment method data');
                console.error('Error:', error);
            });
    }

    function togglePaymentFields() {
        const provider = document.getElementById('methodProvider').value;
        const bankFields = document.getElementById('bankTransferFields');
        const providerFields = document.getElementById('providerConfigFields');
        if (provider === 'bank_transfer') {
            bankFields.classList.remove('hidden');
            providerFields.classList.add('hidden');
        } else {
            bankFields.classList.add('hidden');
            providerFields.classList.remove('hidden');
        }
    }

    document.getElementById('methodProvider').addEventListener('change', togglePaymentFields);

    // Close modal when clicking outside
    document.getElementById('addModal').addEventListener('click', function (e) {
        if (e.target === this) {
            closeModal('addModal');
        }
    });
</script>

<?php require_once '../includes/footer.php'; ?>
