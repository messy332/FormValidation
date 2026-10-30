# Prem Fitness Gym — Management System

A web-based gym management system built with PHP, MySQL, Tailwind CSS, and vanilla JavaScript.

---

## Tech Stack

- **Backend:** PHP (PDO, session-based auth)
- **Database:** MySQL (`prem_fitness_gym`)
- **Frontend:** Tailwind CSS, Chart.js, vanilla JavaScript
- **Email:** PHPMailer (account notifications and password reset)
- **Security:** CSRF tokens, rate limiting, progressive lockout, RBAC

---

## Features

### Authentication
- Secure login with session management and CSRF protection
- Progressive lockout (15s → 30s → 60s after repeated failures)
- Forgot password via email (PHPMailer)
- Password change with security questions
- Pending / rejected / blocked account states

### Role-Based Access Control (RBAC)
Three roles with increasing privileges:

| Role | Level | Description |
|------|-------|-------------|
| `user` | 1 | Regular gym member |
| `admin` | 2 | Staff / administrator |
| `super_admin` | 3 | Full system access |

Admins keep the role's default permissions. Super Admins can separately grant optional,
per-account privileges (adding users, classes, payments; permanently deleting users,
classes, or payments) and select which roles each Admin may assign.
These grants are stored in `admin_privilege_grants` and `admin_assignable_roles`; they do
not change the Admin role defaults. Admins can assign only the roles selected for their
account, and feature permissions are checked by the backend as well as the dashboard UI.

### Dashboard
- **Admin view:** stat cards (approved, pending, suspended, logins, total users), 6 charts (registrations trend, daily logins, user status donut, role distribution, approval rate, cumulative growth)
- **Member view:** personal stats (total logs, logins today, account status, member since), 6 personal charts (login activity, activity breakdown, engagement score, login times, weekly pattern, monthly goals)
- Super admin gets an extra right panel with a recent activity feed

### Member Management
- User registration with admin approval workflow
- View, search, filter, and paginate members
- Block / unblock accounts; approved deletions permanently remove accounts and related records
- Deletion requests (admins submit → super admin approves)

### Gym Classes
- Add, edit, view, and remove classes
- Deleting a class permanently removes its enrollments
- Enroll members into classes
- Filter by status, day, and date range
- Per-admin granular permissions (add / edit / delete)

### Payments
- Payment history per member (plan name, amount, due date, status)
- Status tracking: `paid`, `unpaid`, `overdue`
- Admin payment management panel
- Deleted payment records are permanently removed

- Promote members to admin or super admin
- Revoke roles back to member
- Accessible only to super admin

### Activity Logs
- Full audit trail of user actions (login, logout, account changes, etc.)
- Searchable and filterable log viewer

### Settings & Profile
- Profile management
- Password and security question updates
- Super Admin configuration of per-account Admin privileges

---

## Project Structure

```
src/
├── css/            # Stylesheets (Tailwind + custom)
├── images/         # Assets (backgrounds, icons, logo)
├── js/             # Client-side scripts per feature
├── php/
│   ├── components/ # Reusable navbars and forms
│   ├── config/     # Configuration files
│   ├── db/         # Database logic (one file per feature)
│   ├── lib/        # Core libraries (auth, CSRF, rate limit, access control)
│   └── pages/      # Page entry points
│       └── dashboard/  # All dashboard sub-pages
mysql/
└── prem_fitness_gym.sql  # Database schema and seed data
```

---

## Setup

1. Import `mysql/prem_fitness_gym.sql` into your MySQL server.
   For an existing installation, run `mysql/migrations/centralized_account_ids.sql` before enabling account creation. It removes the legacy ID trigger and reserves IDs found in account records and retained history without changing existing IDs.
   The per-account Admin privilege tables are created automatically when the application first loads Admin access.
2. Update credentials in `src/php/db/db_connection.php`:
   ```php
   $servername = 'mysql:host=localhost;dbname=prem_fitness_gym';
   $db_user    = 'your_db_user';
   $db_pass    = 'your_db_password';
   ```
3. Account notifications use PHPMailer directly. The ignored local file `src/php/config/account_mail.php` contains the sender Gmail, its existing app password, and SMTP settings; keep this file local and do not commit it. The shared mailer uses the same credentials as the existing account-creation email flow.
4. Serve via Apache/Nginx with PHP 8+. The `.htaccess` files in `src/css/` and `src/js/` restrict direct access to assets.
5. Log in using the default accounts listed in `ACCOUNT.md`.

---

## Security Notes

- All database queries use PDO prepared statements.
- Session cookies are `httponly`, `secure` (on HTTPS), and use strict mode.
- CSRF tokens are validated on every state-changing POST request.
- IP-based rate limiting is tracked in the `login_attempts` table.
- Approved account deletions permanently remove the account and related records from the database.

---

## Default Accounts

See `ACCOUNT.md` for default credentials. Change passwords immediately after first login.
