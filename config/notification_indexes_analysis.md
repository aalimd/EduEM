# Notification Indexes Analysis

## Current Indexes in Database (from SQL dump)

Looking at lines 1129-1145 of the SQL dump, the `notifications` table currently has:

### Existing Indexes:
1. ✅ PRIMARY KEY (`id`)
2. ✅ `user_id` (`user_id`) - basic index
3. ✅ `type` (`type`)
4. ✅ `priority` (`priority`) - basic index (named `priority`, not `idx_priority`)
5. ✅ `is_read` (`is_read`) - basic index
6. ✅ `expires_at` (`expires_at`) - basic index
7. ✅ `created_at` (`created_at`) - basic index
8. ✅ `user_read` (`user_id`,`is_read`) - composite index
9. ✅ `idx_user_type` (`user_id`,`type`)
10. ✅ `idx_created_at` (`created_at`) - **DUPLICATE** of `created_at`
11. ✅ `idx_notifications_user_read_created` (`user_id`,`is_read`,`created_at`)
12. ✅ `idx_user_id` (`user_id`) - **DUPLICATE** of `user_id`
13. ✅ `idx_is_read` (`is_read`) - **DUPLICATE** of `is_read`
14. ✅ `idx_user_read` (`user_id`,`is_read`) - **DUPLICATE** of `user_read`
15. ✅ `idx_expires_at` (`expires_at`) - **DUPLICATE** of `expires_at`
16. ✅ `idx_user_expires_read` (`user_id`,`expires_at`,`is_read`)

## Missing Indexes:

### ❌ MISSING: `idx_user_created`
- **Purpose**: Optimizes queries for recent notifications by user
- **Columns**: (`user_id`, `created_at`)
- **Why needed**: The `getRecent()` method orders by `created_at DESC` filtered by `user_id`

### ⚠️ MISSING: `idx_priority` 
- **Purpose**: Optimizes filtering by priority level
- **Columns**: (`priority`)
- **Note**: There's a basic `priority` index, but we want `idx_priority` for consistency

## Summary:

**Only 2 indexes are missing:**
1. `idx_user_created` - **IMPORTANT** for recent notifications queries
2. `idx_priority` - Optional (for consistency, since `priority` index already exists)

## Recommended Action:

Run only these two CREATE INDEX statements:

```sql
-- Optimizes recent notifications queries (IMPORTANT)
CREATE INDEX `idx_user_created` ON `notifications` (`user_id`, `created_at`);

-- For consistency (optional, since priority index already exists)
CREATE INDEX `idx_priority` ON `notifications` (`priority`);
```

Note: The second one (`idx_priority`) might give a duplicate key error since `priority` index already exists, but that's fine - the functionality is already covered.

