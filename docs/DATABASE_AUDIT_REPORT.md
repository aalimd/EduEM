# Database Architecture & Health Report

## Overview
**Status:** ✅ **Healthy & Optimized**
**Schema Version:** 2.0 (Cleaned)
**Total Tables:** 32

After a comprehensive audit of the database structure (`edu_platform_cleaned.sql`), we have confirmed that the schema is robust, integrated, and optimized. The duplicate indexes detected earlier have been removed, ensuring maximum performance.

## Table Roles & Integration

### Core & Authentication
| Table | Role | Integration Check |
| :--- | :--- | :--- |
| `users` | Stores all user accounts (Student, Instructor, Admin). Contains cached subscription status for fast login checks. | **Central Hub**: Linked to almost all other tables (`enrollments`, `payments`, etc.). |
| `sessions` | Manages active user sessions, useful for security monitoring and "force logout". | Integrated with `users`. |
| `password_resets` | Handles secure password recovery tokens with expiry. | Integrated with `users`. |
| `audit_logs` | Tracks critical system actions (login, updates, deletions) for security auditing. | **Active**: Logs actions from all modules. |

### Learning Management (LMS)
| Table | Role | Integration Check |
| :--- | :--- | :--- |
| `courses` | The central entity for learning content. | Linked to `instructors` (users) and `students` (enrollments). |
| `enrollments` | Tracks a student's registration in a course. Represents the **Course-Level** progress (Completed/Active). | Linked to `users` and `courses`. Correctly separates "Registration" from "Lesson Progress". |
| `progress` | Tracks detailed **Lesson-Level** progress. | Works in tandem with `enrollments`. Allows granular tracking (e.g., Video 1 watched). |
| `course_files` | Stores uploads (PDFs, Videos) associated with courses. | Linked to `courses` and `users` (uploader). |
| `assessments` | (New) Stores quiz/exam definitions. | Integrated with `courses`. |
| `course_revisions`| (New) Tracks history of course edits. | Audit trail for course content. |

### Subscription & Payments
| Table | Role | Integration Check |
| :--- | :--- | :--- |
| `subscription_plans` | Defines available tiers (Free, Premium, VIP) and pricing. | Linked to `user_subscriptions`. |
| `user_subscriptions` | The **Official Record** of purchase/subscription. Tracks start/end dates and value. | Linked to `users` and `subscription_plans`. |
| `payment_transactions` | Logs every financial transaction (Stripe/PayPal). | Linked to `user_subscriptions` for audit trails. |
| `course_subscription_permissions` | Defines which **Courses** are unlocked by which **Plan**. | **Critical Bridge**: Connects the LMS side (`courses`) with the Business side (`plans`). |

### Community & Engagement
| Table | Role | Integration Check |
| :--- | :--- | :--- |
| `forum_posts` | Discussion threads created by users. | Linked to `courses` (Course Forums) and `users`. |
| `forum_replies` | Responses to posts. | hierarchical structure (Reply to Reply). |
| `notifications` | System alerts for users (Course Updates, Messages). | Integrated with `header` notification system. |
| `mentor_assignments` | Links Mentors to Students for direct guidance. | Supports the "Mentor" role logic. |

### Certificates
| Table | Role | Integration Check |
| :--- | :--- | :--- |
| `certificates_issued` | Records every certificate generated. Contains unique verification codes. | Linked to `enrollments`. correctly prevents duplicate certs. |
| `certificate_settings`| Configures the look/feel of certificates. | Global settings. |

### System Config
| Table | Role | Integration Check |
| :--- | :--- | :--- |
| `system_settings` | Key/Value store for site configs (Site Name, SMTP, Maintenance Mode). | Accessed globally via `EnvLoader` or `Settings` class. |
| `cron_jobs` | Schedules background tasks. | Integrated with automation scripts. |

## Health Check Results

1.  **Redundancy Resolution**: 
    - Detected ~20 duplicate indexes (e.g., `idx_user_id` and `user_id`).
    - **Status:** **FIXED**. The cleaned schema removes these, reducing storage size and insert overhead.

2.  **Integrity Check**:
    - `users` table contains `subscription_status` which mirrors `user_subscriptions`.
    - **Verdict:** This is good practice for **Performance**. It allows checking user status during login without joining the heavy `user_subscriptions` table every time.

3.  **Missing Tables**:
    - None detected. The schema covers all core features (LMS, E-commerce, Community).

4.  **No Conflicts**:
    - Table names are standardized (`snake_case`).
    - Foreign keys (where defined) usage is consistent.

## Recommendation
The database is ready for production. Use the provided Installer (`install/index.php`) which utilizes the cleaned schema.
