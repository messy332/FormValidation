# User Management — Prem Fitness Gym

## Overview

The User Management page (`user.php`) allows admins and super_admins to view, search, filter, and manage all registered users. Super admins have full edit access across all fields. All admins can block, unblock, and soft-delete users.

---

## Database Changes

`blocked` was added to the `status` ENUM:

```sql
ALTER TABLE signup MODIFY COLUMN status ENUM('pending','approved','rejected','blocked') NOT NULL DEFAULT 'pending';
```

`blocked` in the DB maps to "Suspended" in the UI — the label shown in the status badge is "Suspended" but the stored value is `blocked`.

---

## Files Created

### `src/php/db/db_users.php`
Backend API for the user management page. All endpoints require `admin` minimum role.

**GET `?fetch=1&page=N&limit=N&search=...&role=...&status=...&date_from=...&date_to=...`**
- Returns paginated + filtered list of users
- `search` matches against `first_name`, `last_name`, `username`, `email_address`
- `role` filter: `user`, `admin`, `super_admin`
- `status` filter: `approved`, `pending`, `rejected`, `blocked`
- `date_from` / `date_to` filter on `created_time` (registration date, format `YYYY-MM-DD`)
- `limit` defaults to 5, max 100
- Excludes soft-deleted records (`is_deleted = 0`)
- Ordered by `created_time DESC`
- Response: `users[]`, `total`, `page`, `total_pages`

**GET `?get=1&id=...`**
- Returns full details of a single user for the View and Edit modals
- Includes all personal, address, account, and audit columns

**POST `action=edit`** *(super_admin only)*
- Updates all user fields: personal info, address, email, username, role, status
- Server enforces `super_admin` check — non-super_admin POST returns 403

**POST `action=delete`**
- Soft delete: sets `is_deleted = 1` and records `deleted_time`
- Row is preserved in the DB but hidden from all queries

**POST `action=block`**
- Sets `status = 'blocked'`
- Only applies if account is not already blocked

**POST `action=unblock`**
- Sets `status = 'approved'`
- Only applies if account is currently blocked

---

## Files Modified

### `src/php/pages/dashboard/user.php`
Full user management UI page.

**Filter toolbar (above table):**
- Search input (name, username, email — live filtering)
- Role dropdown (All Roles / Member / Admin / Super Admin)
- Status dropdown (All Status / Approved / Pending / Rejected / Suspended)
- From date / To date inputs — filters by `created_time` registration date range
- Add New User button (opens edit/add modal)

**Table header:**
- Rows-per-page dropdown (5, 10, 25, 50 — default 5) inline on the right

**Table columns:**
| Column | Contents |
|---|---|
| ID | User's ID from the DB |
| Identity | Full name + sex & age |
| Contact | Email + city/province |
| Credentials | Username + joined date |
| Role | Color-coded badge (Member / Admin / Super Admin) |
| Status | Color-coded badge (Approved / Pending / Rejected / Suspended) |
| Actions | View, Edit*, Block/Unblock, Delete |

*Edit button only visible to `super_admin` — controlled via PHP-injected `sessionRole` JS variable.

**Status badge color mapping:**
| Status | Badge Color |
|---|---|
| Approved | Green |
| Pending | Yellow |
| Rejected | Red |
| Suspended (blocked) | Gray |

**Modals:**

View modal — read-only table of all user fields including audit columns (reviewed_by, approved_by).

Edit/Add modal — three sections matching the registration form layout:
- Personal Information: First Name, Last Name, M.I., Extension Name, Sex, Birthdate, Age
- Address: Purok, Barangay, City, Province, Country, Zip Code
- Account: Email, Username, Role, Status
- Section headers use dark red (`#7f1d1d`) matching register.php style

Delete modal — confirmation with warning that deletion is permanent (soft delete).

Block/Unblock modal — confirmation that changes between `blocked` ↔ `approved`.

**JavaScript functions:**
| Function | Purpose |
|---|---|
| `fetchUsers(page)` | Fetches filtered + paginated users from `db_users.php` |
| `applyFilters()` | Reads filter inputs and resets to page 1 |
| `clearFilters()` | Resets all filters and reloads |
| `changePageLimit()` | Updates rows-per-page and resets to page 1 |
| `renderTable(users)` | Builds table rows |
| `renderPagination(page, totalPages)` | Builds inline-styled pagination |
| `roleLabel(role)` | Returns colored badge HTML for a role |
| `statusBadge(status)` | Returns colored badge HTML, maps `blocked` → "Suspended" |
| `openViewModal(userId)` | Fetches and displays user details |
| `openAddModal()` | Opens blank edit form for new user |
| `openEditModal(userId)` | Fetches user and populates edit form |
| `submitEdit(e)` | POSTs all form fields to backend |
| `openDeleteModal(userId, name)` | Opens delete confirmation |
| `executeDelete()` | Sends soft-delete POST |
| `openBlockModal(userId, status, name)` | Opens block/unblock confirmation |
| `executeBlock()` | Sends block or unblock POST |
| `showToast(msg, type)` | 3-second bottom-right notification |
| `esc(str)` | HTML-escapes strings to prevent XSS |

### `src/php/db/db_login.php`
Added `blocked` status check:
- `blocked` accounts are denied login with message: "Your account has been blocked. Please contact support."

---

## Access Control

| Action | Required Role |
|---|---|
| View the page | `admin` |
| View user details | `admin` |
| Block / Unblock | `admin` |
| Soft delete | `admin` |
| Edit all user fields | `super_admin` only |
| Add new user | `super_admin` only |

The Edit button is hidden in the UI for non-super_admins. The backend also enforces the same check independently.
