# Prem Fitness Gym - Web Management System

A web-based gym management system built with PHP, MySQL, and Tailwind CSS. Handles member registration, class management, payments, activity logging, and admin oversight through a unified role-based dashboard.

---

## Tech Stack

| Layer | Technology |
|---|---|
| Backend | PHP 8.2+ with PDO |
| Database | MySQL / MariaDB 10.4+ |
| Frontend | Tailwind CSS v3, Vanilla JavaScript |
| Email | PHPMailer (Gmail SMTP) |
| Icons | Boxicons |

---

## Roles

Three roles with hierarchical access levels:

| Role | Level | Description |
|---|:---:|---|
| `user` | 1 | Regular gym member |
| `admin` | 2 | Staff - additional features via granted privileges |
| `super_admin` | 3 | Full system access |

### Feature Access Matrix

| Feature | Member | Admin | Super Admin |
|---|:---:|:---:|:---:|
| Dashboard (personal stats) | YES | YES | YES |
| Dashboard (system stats and charts) | - | YES | YES |
| Profile and Settings | YES | YES | YES |
| Payment Status | YES | YES | YES |
| My Classes / Schedule | YES | YES | YES |
| Activity Logs (own only) | YES | - | - |
| Activity Logs (scoped by grant) | - | YES | - |
| Activity Logs (all users) | - | - | YES |
| User Management | - | YES (with grant) | YES |
| Account Approvals | - | YES (with grant) | YES |
| Promotions | - | YES (with grant) | YES |
| Classes Management | - | YES (with grant) | YES |
| Payments Management | - | YES (with grant) | YES |
| Delete Requests | - | YES (with grant) | YES |
| Archive / Trash | - | YES (with grant) | YES |
| Access Requests (manage grants) | - | - | YES |
| Database Management | - | - | YES |
| Right panel (activity feed, archive) | - | - | YES |

---

## Project Structure

```
project-root/
+-- mysql/
|   +-- prem_fitness_gym.sql       <- full database schema + seed data
+-- documentation/
|   +-- rbac_setup.md              <- role hierarchy and access control guide
|   +-- approval_setup.md          <- registration approval flow + PHPMailer setup
|   +-- user_management_setup.md   <- user CRUD, filters, soft delete
|   +-- 02_offline__setup.md       <- Tailwind CSS offline build guide
+-- src/
|   +-- css/
|   |   +-- tailwind.input.css     <- Tailwind source directives
|   |   +-- tailwind.min.css       <- generated output used by all pages
|   |   +-- dashboard.css, login.css, register.css, media.css, index.css
|   +-- images/
|   |   +-- bg/                    <- background images
|   |   +-- icons/                 <- UI icons
|   |   +-- logo/
|   +-- js/
|   |   +-- login.js               <- auth UI, lockout timer, image carousel
|   |   +-- register.js, con_register.js
|   |   +-- dashboard.js           <- dashboard interactivity
|   |   +-- classes.js, payment.js, promotion.js
|   |   +-- forgot_pass.js, change_pass.js
|   |   +-- req.js                 <- access requests UI
|   |   +-- add_user.js, setting_validation.js
|   |   +-- validation/validation.js
|   +-- php/
|       +-- db/
|       |   +-- db_connection.php  <- PDO connection to prem_fitness_gym
|       |   +-- roles.php          <- RBAC constants and helper functions
|       |   +-- db_login.php       <- auth, session management, progressive lockout
|       |   +-- db_register.php    <- new member registration
|       |   +-- db_approval.php    <- admin approval + PHPMailer email
|       |   +-- db_users.php       <- user CRUD, block/unblock, soft delete
|       |   +-- db_dashboard.php   <- stats and chart data
|       |   +-- db_activity_log.php
|       |   +-- db_classes.php, db_payments.php, db_promotion.php
|       |   +-- db_profile.php, db_change_pass.php, db_forgot_pass.php
|       |   +-- db_logs.php, db_req.php, db_member_widgets.php
|       +-- lib/
|       |   +-- AccessControl.php       <- maps permissions to DB privilege columns
|       |   +-- AuditLog.php            <- privilege change audit trail
|       |   +-- CsrfToken.php           <- CSRF token generation and validation
|       |   +-- Grants.php              <- feature:privilege model for admins
|       |   +-- PrivilegeMiddleware.php <- enforces role + privilege checks
|       |   +-- RateLimit.php           <- DB-backed login attempt tracking
|       |   +-- PHPMailer/              <- SMTP email library
|       +-- components/
|       |   +-- navbar/                 <- nav_dash, nav_home, nav_login, nav_register, nav_topbar
|       |   +-- form/                   <- form_login, form_register, form_change_pass, etc.
|       +-- pages/
|           +-- login.php, register.php, home.php
|           +-- forgot_pass.php, change_pass.php, con_registration.php
|           +-- dashboard/
|               +-- dashboard.php, prof.php, setting.php
|               +-- approval.php, user.php, logs.php
|               +-- payment.php, payments_manage.php
|               +-- classes.php, my_class.php, schedule.php
|               +-- promotion.php, req.php, archieve.php
|               +-- del_req.php, db.php, progress.php
+-- tailwind.config.js
+-- tailwindcss.exe                <- standalone Tailwind CLI (do not commit)
```

---

## Database

Database name: `prem_fitness_gym`

Import the full schema using phpMyAdmin or the MySQL CLI:

```bash
mysql -u root -p prem_fitness_gym < mysql/prem_fitness_gym.sql
```

### Core Tables

| Table | Purpose |
|---|---|
| `signup` | All users - id, username, password (bcrypt), role, status, personal info |
| `pending_registrations` | Registration queue awaiting admin approval |
| `activity_logs` | Login/logout history and admin actions |
| `admin_privileges` | Per-admin feature access flags |
| `access_requests` | Admin requests for additional feature grants |
| `login_attempts` | Failed login tracking for rate limiting |
| `privilege_audit` | Audit trail of privilege changes |
| `classes` | Gym class definitions |
| `payments` | Member payment records |
| `promotions` | Promotion and announcement records |

### Assigning Roles

New registrations default to `role = 'user'`. To promote an existing account:

```sql
-- Promote to super admin
UPDATE signup SET role = 'super_admin' WHERE username = 'your_username';

-- Promote to admin
UPDATE signup SET role = 'admin' WHERE username = 'another_username';
```

---

## Local Setup

### Requirements

- PHP 8.2+
- MySQL / MariaDB 10.4+
- XAMPP, Laragon, or any local PHP server
- A Gmail account with an App Password (for approval emails)

### Steps

1. Clone or copy the project into your server web root (e.g. `htdocs/` for XAMPP).
2. Create the database and import the schema:
   ```bash
   mysql -u root -p -e "CREATE DATABASE prem_fitness_gym;"
   mysql -u root -p prem_fitness_gym < mysql/prem_fitness_gym.sql
   ```
3. Update credentials in `src/php/db/db_connection.php`:
   ```php
   $servername = 'mysql:host=localhost;dbname=prem_fitness_gym';
   $db_user    = 'your_db_user';
   $db_pass    = 'your_db_password';
   ```
4. Update Gmail SMTP credentials in `src/php/db/db_approval.php` for approval emails.
5. Open `http://localhost/[project-folder]/src/php/pages/login.php` in your browser.

### Tailwind CSS

The compiled `tailwind.min.css` is already included. If you add new Tailwind classes, rebuild it:

```bash
./tailwindcss.exe -i ./src/css/tailwind.input.css -o ./src/css/tailwind.min.css --minify
```

See `documentation/02_offline__setup.md` for the full offline build guide.

---

## System Flows

### Registration and Approval

```
User fills registration form
        |
Account saved as "pending" in pending_registrations
        |
Admin/Super Admin reviews in Account Approvals
        |
Approve -> account moved to signup, status = "approved"
           user receives email notification via PHPMailer
Reject  -> status = "rejected" -> user cannot log in
```

### Login

```
User submits username + password
        |
Check pending_registrations -> if match, show "pending approval" message
        |
Check signup table -> blocked/rejected/pending -> deny with reason
        |
Verify password (password_verify)
        |
Failed attempt -> progressive lockout:
  3 attempts -> 15s | 6 attempts -> 30s | 9 attempts -> 60s
  (Forgot Password link shown after 2 failures)
        |
Success -> regenerate session ID, store user_id/username/role
        |
Log activity -> redirect to Dashboard
```

### Forgot Password

```
User clicks "Forgot Password" -> enters username + 3 security question answers
        |
System verifies answers -> user sets new password -> redirect to login
```

---

## Security

| Feature | Implementation |
|---|---|
| Password hashing | `password_hash()` / `password_verify()` (bcrypt) |
| SQL injection | PDO prepared statements with `bindValue()` throughout |
| CSRF protection | `CsrfToken` class - token validated on every POST request |
| Session security | httponly cookies, samesite=Lax, strict mode, ID regeneration on login |
| Progressive lockout | Session counter + `RateLimit` DB-backed IP tracking (15-min window) |
| Role enforcement | `requireMinRole()` and `PrivilegeMiddleware` on every protected page |
| Soft delete | Deleted users flagged `is_deleted=1`, excluded from all queries |
| Audit logging | Privilege changes recorded in `privilege_audit` via `AuditLog.php` |
| Direct file access | `.htaccess` blocks direct access to `src/css/` and `src/js/` |

---

## Documentation

| File | Description |
|---|---|
| `documentation/rbac_setup.md` | Role hierarchy, nav visibility, RBAC implementation details |
| `documentation/approval_setup.md` | Registration approval flow and PHPMailer Gmail SMTP setup |
| `documentation/user_management_setup.md` | User CRUD, filtering, block/unblock, soft delete |
| `documentation/02_offline__setup.md` | Tailwind CSS offline build guide |
