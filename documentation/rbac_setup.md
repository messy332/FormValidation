# RBAC Setup 

## Overview
Implemented a role-based access control system using a single shared UI. All users see the same dashboard layout, but nav items and page access are restricted based on the user's role stored in the session. There are no separate dashboards per role — one dashboard, different visibility and access rules.

---
## Roles
| Role | Level | Description |
|---|---|---|
| `user` | 1 | Regular gym member — can only access Dashboard, My Profile, Settings |
| `admin` | 2 | Staff — can also access User Management, Activity Logs, User Account Approvals |
| `super_admin` | 3 | Full system access — can access everything including Administration and System sections |
Role levels are numeric so comparisons like "admin and above" work with a single `>=` check.
---

## Database Changes

### `mysql/prem_fitness_gym.sql`
Added a `role` column to the `signup` table:
```sql
`role` ENUM('user', 'admin', 'super_admin') NOT NULL DEFAULT 'user'
```

For existing databases, run manually:
```sql
ALTER TABLE signup ADD COLUMN role ENUM('user','admin','super_admin') NOT NULL DEFAULT 'user';
```

Assign roles to existing accounts:
```sql
-- Make a specific user a super admin
UPDATE signup SET role = 'super_admin' WHERE username = 'your_username';
-- Make a specific user an admin
UPDATE signup SET role = 'admin' WHERE username = 'another_username';
```
New registrations default to `role = 'user'` automatically
---

## Files Created
### `src/php/db/roles.php`
Central RBAC helper file. Every dashboard page includes this at the top.
**Constants defined:**
```php
define('ROLE_USER',       1);
define('ROLE_ADMIN',      2);
define('ROLE_SUPER_ADMIN', 3);
```

**Functions:**

| Function | Description |
|---|---|
| `getRoleLevel($role)` | Converts role string to numeric level for comparison |
| `getRoleDisplayName($role)` | Returns human-readable label: `Member`, `Admin`, `Super Admin` |
| `isLoggedIn()` | Returns `true` if both `user_id` and `user_role` are in session |
| `hasRole($requiredRole)` | Returns `true` if user has exactly the specified role |
| `hasMinRole($requiredRole)` | Returns `true` if user's level is >= the required level |
| `requireLogin()` | Redirects to login page if no session exists |
| `requireMinRole($role)` | Calls `requireLogin()` then returns HTTP 403 if role is insufficient |

**Why `requireMinRole` instead of just `requireRole`:**
Using minimum role means `requireMinRole('admin')` allows both `admin` and `super_admin` to access the page. An exact role match would lock out super_admin from admin pages unnecessarily.

---

## Files Modified
### `src/php/db/db_login.php`
Added `role` and `status` to the SELECT query:
```php
SELECT id, username, password, role, status FROM signup WHERE username = :username LIMIT 1
```

On successful password verification:
- Checks `status` — blocks login if `pending` or `rejected`
- Stores `role` in session:
```php
$_SESSION['user_role'] = $row['role'] ?? 'user';
```

New JSON responses added:
```json
{ "status": "pending",  "message": "Your account is pending approval." }
{ "status": "rejected", "message": "Your account has been rejected." }
{ "status": "rejected", "message": "Your account has been blocked. Please contact support." }
```
Note: `blocked` accounts return the `rejected` status key so `login.js` shows the same field error without a special modal.
---

### `src/php/components/navbar/nav_dash.php`

Single nav component shared by all roles. Uses `getRoleLevel($role)` to conditionally render sections.

**Visibility rules:**

| Nav Section | Items | Minimum Role |
|---|---|---|
| (always visible) | Dashboard | `user` |
| Management | User Management, Activity Logs, User Account Approvals | `admin` |
| Administration | Admin Privileges, Access Requests, Promotion Requests | `super_admin` |
| System | Database Management, Trash | `super_admin` |
| Account | My Profile, Settings, Logout | `user` |

The role badge under the avatar avatar shows dynamically:
- `user` → **Member**
- `admin` → **Admin**
- `super_admin` → **Super Admin**

The nav also includes `roles.php` via a guard at the top:
```php
if (!defined('ROLE_USER')) {
    require_once __DIR__ . '/../../db/roles.php';
}
```
This prevents re-declaration errors when the page already loaded `roles.php`.

---

### Dashboard Pages — Access Guards

All dashboard pages were updated to replace the old manual session check with RBAC guards from `roles.php`.

**Old pattern (removed):**
```php
session_start();
if (!isset($_SESSION['username'])) {
    header("Location: ../../pages/login.php");
    exit;
}
```

**New pattern:**
```php
session_start();
require_once __DIR__ . '/../../db/roles.php';
requireLogin();           // for pages all logged-in users can access
// or
requireMinRole('admin');  // for admin+ pages
// or
requireMinRole('super_admin'); // for super_admin only pages
```

**Full access matrix:**

| Page | File | Required Role |
|---|---|---|
| Dashboard | `dashboard.php` | Any logged-in user |
| My Profile | `prof.php` | Any logged-in user |
| Settings | `setting.php` | Any logged-in user |
| User Management | `user.php` | `admin` |
| Activity Logs | `logs.php` | `admin` |
| User Account Approvals | `approval.php` | `admin` |
| Admin Privileges | `admin.php` | `super_admin` |
| Access Requests | `req.php` | `super_admin` |
| Promotion Requests | `promotion.php` | `super_admin` |
| Database Management | `db.php` | `super_admin` |
| Trash | `archieve.php` | `super_admin` |
| Delete Requests | `del_req.php` | `super_admin` |

If a user guesses a URL and navigates directly to a restricted page, the server returns HTTP 403. The sidebar not showing the link is only the UI layer — server-side enforcement is always active regardless.

---

## How It All Connects

```
User logs in
    → db_login.php fetches role + status from DB
    → role stored in $_SESSION['user_role']

User visits any dashboard page
    → page calls requireLogin() or requireMinRole()
    → roles.php checks $_SESSION['user_role'] against required level
    → if insufficient: HTTP 403, execution stops

nav_dash.php is included in every dashboard page sidebar
    → reads $_SESSION['user_role']
    → renders only the nav sections the user is allowed to see
    → shows role badge (Member / Admin / Super Admin)
```
