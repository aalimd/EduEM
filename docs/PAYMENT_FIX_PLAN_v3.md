# 🛠️ Payment & Subscription System - Final Implementation Plan v3.0

**Date:** 2026-02-07  
**Status:** FINAL - Expert Reviewed  
**Revision:** Incorporated external expert feedback

---

## Executive Summary

| Issue Type | Count | Phases |
|------------|-------|--------|
| Critical Security | 3 | Phase 2 |
| Critical Integrity | 6 | Phase 3-4 |
| Schema Alignment | 4 | Phase 5 |
| Currency/Analytics | 3 | Phase 6 |
| Hardening | 3 | Phase 7 |

### Approved Decisions
- Provider column: **VARCHAR(50)**
- Pending policy: **Single transaction per user**
- Historical backfill: **Automatic** (trigger-safe)

---

## ⚠️ CRITICAL GAPS IDENTIFIED BY EXPERT

> [!CAUTION]
> **1. DANGEROUS TRIGGERS EXIST**
> ```sql
> -- fresh_structure.sql lines 3266-3272
> TRIGGER enforce_user_deactivation_on_payment_update
> -- ANY update to payment_transactions where status != 'completed' 
> -- DEACTIVATES THE USER!
> ```
> **Impact:** Backfilling `plan_id` on `pending/failed/refunded` rows will deactivate active users.

> [!WARNING]
> **2. SCHEMA DRIFT**
> - `config/subscription_schema.sql` uses `gateway` but code uses `provider`
> - `payment_transactions.description` missing from schema but used in code
> 
> **3. CURRENCY MISMATCH**
> - Amount from plan, currency from payment method = nonsense like "99 EUR" for USD plan

---

## Phase 0: Pre-Flight Checks

### 0.1 Database Backup
```bash
mysqldump -u root -p edubasic > backup_$(date +%Y%m%d_%H%M%S).sql
git rev-parse HEAD > backup_commit_hash.txt
```

### 0.2 Schema Discovery (MANDATORY)
```sql
-- Run ALL of these on production:
SHOW CREATE TABLE payment_methods;
SHOW CREATE TABLE payment_transactions;
SHOW TRIGGERS LIKE 'payment_transactions%';
SHOW TRIGGERS LIKE 'user_subscriptions%';

-- Check critical columns:
SHOW COLUMNS FROM payment_transactions LIKE 'description';
SHOW COLUMNS FROM payment_methods LIKE 'provider';
SHOW COLUMNS FROM payment_methods LIKE 'gateway';
```

### 0.3 Environment Check
```bash
grep CSRF_SECRET .env  # Must exist for consistent CSRF tokens
```

### 0.4 Schema Fingerprint Checklist
| Check | Expected | If Different |
|-------|----------|--------------|
| `payment_methods.provider` exists | Yes | Add column |
| `payment_methods.gateway` exists | No | Rename to provider |
| `payment_transactions.description` exists | Yes | Add column |
| `payment_transactions.plan_id` exists | No | Add column |
| Deactivation triggers exist | Check | Handle in Phase 1 |

---

## Phase 1: Trigger Safety

> [!CAUTION]
> **MUST DO BEFORE ANY DATA MIGRATIONS**

### 1.1 Document Existing Triggers
```sql
-- Record which triggers exist:
SHOW TRIGGERS WHERE `Table` IN ('payment_transactions', 'user_subscriptions');
```

### 1.2 Disable Dangerous Triggers for Migration
```sql
-- Option A: Drop temporarily (keep backup)
DROP TRIGGER IF EXISTS enforce_user_deactivation_on_payment_update;
DROP TRIGGER IF EXISTS enforce_user_deactivation_on_payment_insert;

-- Run migrations/backfill here...

-- Then recreate with safer logic (see Phase 8.3)
```

### 1.3 Create Safer Trigger Version
```sql
-- New trigger: only deactivate on NEW pending transactions, not updates
CREATE TRIGGER enforce_user_deactivation_on_payment_insert
AFTER INSERT ON payment_transactions
FOR EACH ROW
BEGIN
  IF NEW.status = 'pending' THEN
    UPDATE users SET subscription_status = 'pending' WHERE id = NEW.user_id;
    -- Note: removed is_active = 0 to prevent locking out users
  END IF;
END;

-- Remove the UPDATE trigger entirely (too dangerous)
```

---

## Phase 2: Security Patches

### 2.1 SQL Injection Fix
**File:** `admin/subscriptions.php` (Line 870)

```php
// FIXED with whitelist validation:
$allowedStatuses = ['active', 'expired', 'cancelled', 'pending'];
if (isset($_GET['status'])) {
    if (!in_array($_GET['status'], $allowedStatuses, true)) {
        // Invalid status - ignore filter entirely (not force 'active')
        $status = null;
    } else {
        $status = $_GET['status'];
    }
}

if ($status) {
    $whereConditions[] = "us.status = ?";
    $params[] = $status;
}
```

**Line 881 - Fix JOIN logic:**
```sql
-- Define "none" = no subscription rows ever
-- Get latest subscription per user:
LEFT JOIN (
    SELECT user_id, MAX(id) as latest_id 
    FROM user_subscriptions 
    GROUP BY user_id
) latest ON u.id = latest.user_id
LEFT JOIN user_subscriptions us ON us.id = latest.latest_id
```

### 2.2 CSRF Protection
**Files:** `admin/subscriptions.php`, `admin/payment_methods.php`

```php
<?php
// At TOP of file (before any output):
require_once '../includes/admin_auth.php';
require_once '../includes/csrf.php';

// Use built-in function for proper 403 response:
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    requireCSRFToken();  // Dies with proper 403 if invalid
}

require_once '../includes/header.php';
// ... rest of file
?>

<!-- In every form: -->
<?php echo csrfTokenField(); ?>
```

---

## Phase 3: Schema Migrations (Additive Only)

> [!IMPORTANT]
> Day 2 - Run these FIRST, they are non-breaking.

### 3.1 Add Missing Columns
```sql
-- Add plan_id to transactions (nullable = safe)
ALTER TABLE payment_transactions 
ADD COLUMN plan_id INT(11) DEFAULT NULL AFTER subscription_id,
ADD INDEX idx_plan_id (plan_id);

-- Add description if missing
ALTER TABLE payment_transactions 
ADD COLUMN description TEXT DEFAULT NULL;

-- Add unique index for transaction_id
ALTER TABLE payment_transactions
ADD UNIQUE INDEX idx_transaction_id_unique (transaction_id);
```

### 3.2 Add provider Column (if gateway exists)
```sql
-- Conditional migration:
-- IF gateway exists AND provider doesn't:
ALTER TABLE payment_methods 
ADD COLUMN provider VARCHAR(50) DEFAULT NULL;

UPDATE payment_methods SET provider = gateway;
-- Later (after code deployed): DROP COLUMN gateway
```

---

## Phase 4: Schema Migrations (Invasive)

> [!WARNING]
> Day 3 - These require staging test + rollback plan.

### 4.1 Status ENUM to VARCHAR
```sql
-- Option A: Extend ENUM (lower risk)
ALTER TABLE payment_transactions 
MODIFY COLUMN status ENUM('pending','processing','completed','failed',
    'cancelled','refunded','rejected','chargeback') NOT NULL DEFAULT 'pending';

-- Option B: Convert to VARCHAR (more flexible)
ALTER TABLE payment_transactions 
MODIFY COLUMN status VARCHAR(20) NOT NULL DEFAULT 'pending';
-- Add index:
ALTER TABLE payment_transactions ADD INDEX idx_status (status);
```

### 4.2 Rollback Plan
```sql
-- If something breaks:
ALTER TABLE payment_transactions 
MODIFY COLUMN status ENUM('pending','processing','completed','failed',
    'cancelled','refunded') NOT NULL DEFAULT 'pending';
```

---

## Phase 5: Core Integrity Fix

### 5.1 Write plan_id at Transaction Creation
**File:** `auth/payment.php`

```php
$stmt = $db->prepare("
    INSERT INTO payment_transactions 
    (user_id, payment_method_id, plan_id, amount, currency, 
     transaction_id, status, description, created_at)
    VALUES (?, ?, ?, ?, ?, ?, 'pending', ?, NOW())
");
$stmt->execute([
    $userId,
    $paymentMethodId,
    $planId,  // <-- NEW: Store the purchased plan
    $selectedPlan['price'],
    $selectedPlan['currency'],  // <-- FIX: Use plan currency, not payment method
    $transactionId,
    "Subscription to " . ($selectedPlan['name'] ?? 'Unknown')
]);
```

### 5.2 Update ALL Queries Reading Plan Name

| File | Query Location | Change |
|------|---------------|--------|
| `admin/payment_center.php` | Main list | Join on `pt.plan_id` |
| `admin/payment_center.php` | CSV export | Join on `pt.plan_id` |
| `admin/payment_center_print.php` | Print view | Join on `pt.plan_id` |
| `subscription_functions.php` | Email templates | Use transaction plan |

```sql
SELECT pt.*, 
       COALESCE(sp1.name, sp2.name, 'Unknown') as plan_name
FROM payment_transactions pt
LEFT JOIN subscription_plans sp1 ON pt.plan_id = sp1.id
LEFT JOIN user_subscriptions us ON pt.subscription_id = us.id  
LEFT JOIN subscription_plans sp2 ON us.plan_id = sp2.id
```

### 5.3 Fix Activation Logic
**File:** `subscription_functions.php`

Priority order (with logging):
```php
$planId = (int) ($transaction['plan_id'] ?? 0);
$resolutionMethod = 'transaction.plan_id';

if ($planId <= 0 && !empty($transaction['subscription_id'])) {
    // Try subscription lookup
    $stmt = $db->prepare("SELECT plan_id FROM user_subscriptions WHERE id = ?");
    $stmt->execute([(int) $transaction['subscription_id']]);
    $planId = (int) ($stmt->fetchColumn() ?: 0);
    $resolutionMethod = 'subscription.plan_id';
}

if ($planId <= 0 && !empty($transaction['description'])) {
    // Parse from description (match name OR name_ar)
    if (preg_match('/Subscription to\s+(.+)$/i', $transaction['description'], $m)) {
        $stmt = $db->prepare("SELECT id FROM subscription_plans WHERE name = ? OR name_ar = ?");
        $stmt->execute([trim($m[1]), trim($m[1])]);
        $planId = (int) ($stmt->fetchColumn() ?: 0);
        $resolutionMethod = 'description.parse';
    }
}

if ($planId <= 0) {
    error_log("CRITICAL: Could not resolve plan for transaction {$transactionId}");
    throw new Exception("Cannot activate: plan unknown");
}

error_log("Plan resolved via {$resolutionMethod} for txn {$transactionId}");
```

---

## Phase 6: Currency & Revenue

### 6.1 Currency Enforcement
**File:** `auth/payment.php`

```php
// Enforce: payment method currency MUST match plan currency
if ($paymentMethod['currency'] !== $selectedPlan['currency']) {
    throw new Exception("Currency mismatch: payment method is {$paymentMethod['currency']}, plan is {$selectedPlan['currency']}");
}

// Use plan currency as source of truth
$currency = $selectedPlan['currency'];
```

### 6.2 Write amount_paid on Completion
**File:** `subscription_functions.php`

```php
if ($newStatus === 'completed') {
    $stmt = $db->prepare("
        UPDATE user_subscriptions 
        SET amount_paid = ?, currency = ?, transaction_id = ?
        WHERE id = ?
    ");
    $stmt->execute([
        $transaction['amount'],
        $transaction['currency'],
        $transaction['transaction_id'],
        $subscriptionId
    ]);
}
```

### 6.3 Fix Stats Keys
```php
// getSubscriptionStatistics() must return:
return [
    'total_subscriptions' => $total,
    'total_active' => $active,  // Match admin UI expectation
    'total_revenue' => $revenue,
    // Note: revenue only meaningful if single currency
];
```

---

## Phase 7: Hardening

### 7.1 CSV Formula Injection
```php
function sanitizeCSVField($value) {
    $dangerous = ['=', '+', '-', '@', "\t", "\r"];
    if (!empty($value) && in_array(substr((string)$value, 0, 1), $dangerous, true)) {
        return "'" . $value;
    }
    return $value;
}

// Apply to ALL fields:
fputcsv($output, array_map('sanitizeCSVField', [
    $row['transaction_id'],
    $row['first_name'] . ' ' . $row['last_name'],
    $row['email'],
    $row['plan_name'],
    // ...
]));
```

### 7.2 Secure Transaction IDs
```php
$transactionId = 'TXN_' . bin2hex(random_bytes(16));
// Already covered by unique index from Phase 3
```

### 7.3 Pending Transaction Policy
**Files:** `student/subscription.php`, `auth/payment.php`

```php
// Check at BOTH entry points:
$stmt = $db->prepare("
    SELECT id FROM payment_transactions 
    WHERE user_id = ? AND status IN ('pending', 'processing')
    LIMIT 1
");
$stmt->execute([$userId]);

if ($stmt->fetch()) {
    $error = 'You have a pending payment awaiting processing.';
    // Show link to check status
}
```

---

## Phase 8: Trigger-Safe Backfill

> [!CAUTION]
> Run this AFTER disabling deactivation triggers (Phase 1)

### 8.1 Backfill Completed Transactions First
```php
<?php
// backfill_plan_ids.php - Run in staging first!

$db = getDB();
$dryRun = true;  // Set false for actual run
$log = [];

// ONLY process completed transactions first (safest)
$stmt = $db->query("
    SELECT id, description, subscription_id 
    FROM payment_transactions 
    WHERE plan_id IS NULL AND status = 'completed'
");

while ($row = $stmt->fetch()) {
    $planId = null;
    $method = null;
    
    // Priority 1: subscription_id
    if ($row['subscription_id']) {
        $sub = $db->prepare("SELECT plan_id FROM user_subscriptions WHERE id = ?");
        $sub->execute([$row['subscription_id']]);
        $planId = $sub->fetchColumn();
        $method = 'subscription_id';
    }
    
    // Priority 2: description parse
    if (!$planId && preg_match('/Subscription to\s+(.+)$/i', $row['description'], $m)) {
        $plan = $db->prepare("SELECT id FROM subscription_plans WHERE name = ? OR name_ar = ?");
        $plan->execute([trim($m[1]), trim($m[1])]);
        $planId = $plan->fetchColumn();
        $method = 'description';
    }
    
    $log[] = "txn:{$row['id']} -> plan:{$planId} via {$method}";
    
    if (!$dryRun && $planId) {
        $db->prepare("UPDATE payment_transactions SET plan_id = ? WHERE id = ?")
           ->execute([$planId, $row['id']]);
    }
}

file_put_contents('backfill_log.txt', implode("\n", $log));
echo "Processed " . count($log) . " transactions. Check backfill_log.txt";
```

### 8.2 Backfill Non-Completed (After Trigger Fix)
```php
// Only after deactivation triggers are disabled/fixed:
$stmt = $db->query("
    SELECT id, description, subscription_id 
    FROM payment_transactions 
    WHERE plan_id IS NULL AND status != 'completed'
");
// Same logic as above
```

### 8.3 Recreate Safe Triggers
```sql
-- After all backfill complete, recreate with safe logic:
DELIMITER //
CREATE TRIGGER enforce_user_deactivation_on_payment_insert
AFTER INSERT ON payment_transactions
FOR EACH ROW
BEGIN
  -- Only set pending status, don't deactivate
  IF NEW.status = 'pending' THEN
    UPDATE users SET subscription_status = 'pending' WHERE id = NEW.user_id;
  END IF;
END//
DELIMITER ;

-- DO NOT recreate the UPDATE trigger - it's too dangerous
```

---

## Phase 9: Verification

### Test Matrix (Extended)

| # | Test Case | Pass Criteria |
|---|-----------|---------------|
| 1 | Create payment method with `mada` provider | No SQL error |
| 2 | Student selects free plan | Immediate activation |
| 3 | Student selects paid plan | Transaction has `plan_id` |
| 4 | **NEW:** User changes plan after payment, admin approves | Original plan activated (from transaction) |
| 5 | Admin views payment center | Shows correct plan |
| 6 | Admin approves payment | Correct plan, amount_paid set |
| 7 | Admin sets status to `rejected` | Success, user handled correctly |
| 8 | Admin sets status to `chargeback` | Success |
| 9 | Submit form without CSRF | 403 error |
| 10 | Submit form with CSRF | Success |
| 11 | Filter by each subscription status | Correct results |
| 12 | Export CSV, open in Excel | No formula execution |
| 13 | **NEW:** Backfill with triggers active | No users deactivated |
| 14 | **NEW:** CSV/Print/PDF show same plan source | All match |
| 15 | **NEW:** Currency mismatch attempt | Error shown |

---

## Rollout Schedule (Revised)

| Day | Tasks | Rollback |
|-----|-------|----------|
| **1** | Backup, schema discovery, trigger audit | N/A |
| **2A** | Additive migrations only (plan_id, indexes) | DROP COLUMN |
| **2B** | Disable deactivation triggers | Recreate from backup |
| **3** | Deploy security patches (CSRF + SQLi) | Git revert |
| **4** | Deploy integrity fixes (plan_id write) | Git revert |
| **5** | Run backfill script (completed first) | Restore DB |
| **6** | Run backfill (non-completed) | N/A |
| **7A** | Invasive migrations (status VARCHAR) | ALTER back to ENUM |
| **7B** | Recreate safe triggers | Script provided |
| **8** | Full verification + production | Full rollback procedure |

---

## Rollback Procedures

### Code Rollback
```bash
git checkout <previous_commit>
composer install  # if needed
```

### Database Rollback
```bash
mysql -u root -p edubasic < backup_YYYYMMDD.sql
```

### Partial Rollback (plan_id only)
```sql
ALTER TABLE payment_transactions DROP COLUMN plan_id;
```

---

**Ready for implementation. All expert feedback incorporated.**
