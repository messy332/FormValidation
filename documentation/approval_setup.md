# User Account Approval System — Prem Fitness Gym

## Overview

After a user registers, their account is set to `pending` by default. An admin or super_admin must review and approve or reject the account through the User Account Approvals page before the user can log in. On approval, an automated email is sent to the user via Gmail SMTP using PHPMailer.

---

## Database Changes

The `signup` table requires these columns (added manually via phpMyAdmin or MySQL client):

```sql
ALTER TABLE `signup`
  ADD COLUMN `status`        ENUM('pending','approved','rejected','blocked') NOT NULL DEFAULT 'pending',
  ADD COLUMN `force_setup`   TINYINT(1)   NOT NULL DEFAULT 0,
  ADD COLUMN `reviewed_by`   VARCHAR(10)  DEFAULT NULL,
  ADD COLUMN `approved_by`   VARCHAR(10)  DEFAULT NULL,
  ADD COLUMN `reviewed_time` DATETIME     DEFAULT NULL,
  ADD COLUMN `approval_time` DATETIME     DEFAULT NULL,
  ADD COLUMN `is_deleted`    TINYINT(1)   NOT NULL DEFAULT 0,
  ADD COLUMN `deleted_time`  DATETIME     DEFAULT NULL,
  ADD COLUMN `created_time`  DATETIME     NOT NULL DEFAULT CURRENT_TIMESTAMP;
```

If the `status` column already exists without `blocked`, run:
```sql
ALTER TABLE signup MODIFY COLUMN status ENUM('pending','approved','rejected','blocked') NOT NULL DEFAULT 'pending';
```

| Column | Purpose |
|---|---|
| `status` | Account state: `pending` (default), `approved`, `rejected`, or `blocked` (suspended) |
| `force_setup` | Flag to force a setup flow on admin-created accounts |
| `reviewed_by` | Username of the admin who reviewed the account |
| `approved_by` | Username of the admin who approved (only set on approve) |
| `reviewed_time` | Timestamp of the review action |
| `approval_time` | Timestamp of approval specifically |
| `is_deleted` | Soft delete flag — `1` hides the record from all queries |
| `deleted_time` | Timestamp of soft deletion |
| `created_time` | Auto-set by MySQL on registration |

---

## Files Created

### 1. `src/php/db/db_approval.php`
Backend API handler for the approval page.

**GET `?fetch=1&page=N&limit=N&search=...&sex=...&date_from=...&date_to=...`**
- Returns a paginated list of pending users
- Supports search (name, username, email), sex filter, and date range filter
- `date_from` / `date_to` filter on `created_time` (registration date, format `YYYY-MM-DD`)
- `limit` defaults to 5, max 100
- Response includes: `users[]`, `total`, `page`, `total_pages`
- Only returns records where `status = 'pending'` and `is_deleted = 0`

**POST `action=approve|reject&user_id=...&admin_message=...`**
- Updates `status`, `reviewed_by`, `reviewed_time` for both actions
- For `approve`: also updates `approved_by` and `approval_time`
- On approve: fetches user details and calls `sendApprovalEmail()`
- `admin_message` is optional — only included in the email if the admin typed something

**`sendApprovalEmail()` function**
- Loads PHPMailer from `src/php/lib/PHPMailer/`
- Connects to Gmail SMTP on port 587 using STARTTLS
- `$mail->CharSet = 'UTF-8'` set explicitly to avoid garbled characters in subject/body
- Email subject uses plain hyphen (no em dash) to avoid encoding issues
- Sends a styled HTML email with:
  - Red branded header matching the dashboard theme
  - Personalized greeting with the user's full name
  - Optional admin message block (only rendered if provided)
  - Login credentials box showing username and email
  - Footer with copyright

---

### 2. `src/php/pages/dashboard/approval.php`
Admin-facing UI page for reviewing pending accounts.

**Features:**
- Filter toolbar: search bar (name/username/email) + Sex dropdown + From/To date range
- Rows-per-page dropdown (5, 10, 25, 50 — default 5) inline with table header
- Table columns: ID, Full Name, Username, Email, Registered, Actions
- Approve and Reject buttons per row (solid green/red, white text)
- Confirmation modal before any action — white card on dark overlay
  - Approve: shows optional personal message textarea
  - Reject: no textarea
- Toast notification on success or error (3 seconds, bottom-right)
- Empty state when no pending accounts remain
- Access restricted to `admin` and above via `requireMinRole('admin')`

**JavaScript functions:**
| Function | Purpose |
|---|---|
| `fetchPending(page)` | Fetches filtered + paginated pending users |
| `applyFilters()` | Reads filter inputs and resets to page 1 |
| `changePageLimit()` | Updates rows-per-page and resets to page 1 |
| `renderTable(users)` | Builds table rows from response |
| `renderPagination(page, totalPages)` | Builds inline-styled pagination controls |
| `openConfirmModal(action, userId, name)` | Opens confirm modal, shows textarea for approve |
| `closeConfirmModal()` | Closes and resets the modal |
| `executeAction()` | POSTs approve/reject + optional message |
| `showToast(msg, type)` | 3-second bottom-right notification |
| `esc(str)` | HTML-escapes strings to prevent XSS |

---

### 3. `src/php/lib/PHPMailer/` *(manually installed)*
PHPMailer without Composer. Three files from the official GitHub release:

```
src/php/lib/PHPMailer/
    PHPMailer.php
    SMTP.php
    Exception.php
```

Download: [github.com/PHPMailer/PHPMailer](https://github.com/PHPMailer/PHPMailer) → Code → Download ZIP → copy from `src/` folder inside the ZIP.

---

## Files Modified

### `src/php/db/db_login.php`
- Query selects `status` alongside credentials
- `blocked` status blocks login with a rejected-style message
- `pending` → returns `{ status: 'pending' }`, blocks login
- `rejected` → returns `{ status: 'rejected' }`, blocks login
- `blocked` → returns `{ status: 'rejected', message: '...blocked...' }`, blocks login
- Only `approved` accounts proceed to dashboard

### `src/js/login.js`
- Handles `pending` response: shows `showPendingModal()` — red theme, "I Understand" button
- Handles `rejected`/`blocked` response: shows error under username field
- On page load: checks `?registered=1` in URL, auto-shows the pending modal if present
- URL cleaned with `history.replaceState` after showing modal

### `src/js/con_register.js`
- On successful registration, redirects to `login.php?registered=1`
- The `?registered=1` triggers the pending modal in `login.js`

---

## PHPMailer — Gmail SMTP Setup

**Requirements:** Gmail account with 2-Step Verification ON + App Password

**Get App Password:**
1. [myaccount.google.com](https://myaccount.google.com) → Security → App passwords
2. Generate for Mail → copy the 16-character code

**SMTP config in `db_approval.php`:**
```php
$mail->Host       = 'smtp.gmail.com';
$mail->SMTPAuth   = true;
$mail->Username   = 'your_gmail@gmail.com';
$mail->Password   = 'xxxx xxxx xxxx xxxx';   // 16-char App Password
$mail->SMTPSecure = PHPMailer\PHPMailer\PHPMailer::ENCRYPTION_STARTTLS;
$mail->Port       = 587;
$mail->CharSet    = 'UTF-8';
```

---

## Approval Flow

```
User registers
    → status = 'pending'
    → redirected to login.php?registered=1
    → "Account Pending Approval" modal shown

User tries to log in while pending/rejected/blocked
    → login blocked with appropriate message

Admin opens approval.php
    → filters by search / sex if needed
    → clicks Approve or Reject
    → confirm modal (Approve shows optional message textarea)
    → db_approval.php updates DB
    → if approved: email sent via PHPMailer

User receives approval email → can now log in
```
