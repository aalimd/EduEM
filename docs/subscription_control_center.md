# Subscription Control Center

This document describes how to use the unified admin page:

- `/Applications/XAMPP/xamppfiles/htdocs/EduBasic/admin/subscription_control_center.php`

It consolidates plan management, plan-course matrix, subscriptions, payments, registrations, and audit in one place.

## Modes

The page works in two modes controlled by system setting:

- `subscription_control_center_enabled = false`:
  - Preview mode.
  - Read-only; write actions are blocked.
- `subscription_control_center_enabled = true`:
  - Live mode.
  - Write actions are enabled.

You can switch modes from inside the control center header with the mode toggle button.

## What You Can Manage

## 1) Plans tab

- Create plans.
- Toggle active/inactive.
- Update max course limit (`-1` means unlimited, `0+` means enforced limit).
- Delete plans (only if they have no subscription history).
- Manage subscription features (create/update/delete).
- Manage subscription FAQs (create/update/delete).
- Manage payment methods (create/update/delete with transaction-usage protection).
- Toggle subscription system enforcement (`subscription_system_enabled`).
- Update general settings (`trial_auto_assign`, `free_course_limit`, default currency).
- Update pricing settings (`price_update_mode`, `currency_display_mode`).
- Bulk update active plan prices across currencies.
- Bulk set plan levels for selected plans.

## 2) Course Matrix tab

- Set per-course access for a plan: `inherit`, `allow`, `deny`.
- Bulk apply one access type to all courses in a plan.
- Copy permissions from one plan to another.

## 3) Subscriptions tab

- Assign plan to student.
- Cancel existing subscription.
- Delete subscription records with optimistic-lock protection.

## 4) Payments tab

- Update payment transaction status (`pending`, `processing`, `completed`, etc.).
- Filter by status/provider/method/date/search.
- Export filtered transactions to CSV.
- Send "bank transfer not received" notices for manual/bank-transfer payments.
- Review recent payment-related audit entries.

## 5) Registrations tab

- Approve user.
- Reject user.
- Force activate user (bypass pending email verification).
- Remove stale pending registration entries.

## 6) Audit tab

- Filtered timeline by actor/action/resource/severity/date.
- 30-day stats cards (total, errors, warnings, active users).
- Pagination and page-size controls.

## Safety Controls

- Admin-only access enforced.
- CSRF enforced on all POST actions.
- Preview mode blocks writes, with CSV export allowed as a safe read action.
- Idempotency key applied on write requests:
  - Stored in `idempotency_keys` table.
  - Prevents duplicate write execution from repeated clicks/retries.
- Optimistic lock checks on plan, subscription cancel, and payment status updates:
  - Forms submit `expected_updated_at`.
  - Stale admin edits are rejected with a refresh-required error.
- Legacy pages stay available:
  - `admin/subscriptions.php`
  - `admin/course_plan_assignment.php`
  - `admin/payment_center.php`
  - `admin/user_activation.php`

## Rollout Checklist

1. Keep in preview mode and validate all read tabs.
2. Enable live mode and test one action per tab.
3. Confirm old legacy pages still behave as expected.
4. Keep audit logs monitored during first live days.
5. If needed, switch back to preview mode instantly using the toggle.
