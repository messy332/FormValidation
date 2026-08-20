# Prem Fitness Gym — System Documentation

## Overview

Prem Fitness Gym is a web-based gym management system built with PHP, MySQL, and Tailwind CSS. It supports three roles — **Super Admin**, **Admin**, and **Member** — each with distinct access levels and capabilities.

---

## Roles at a Glance

| Feature | Member | Admin | Super Admin |
|---|:---:|:---:|:---:|
| Dashboard (own stats) | ✅ | ✅ | ✅ |
| Dashboard (system stats & charts) | — | ✅ | ✅ |
| Right panel (activity feed, archive) | — | — | ✅ |
| Profile & Settings | ✅ | ✅ | ✅ |
| Payment Status | ✅ | ✅ | ✅ |
| My Classes / Schedule | ✅ | ✅ | ✅ |
| Activity Logs (own only) | ✅ | — | — |
| Activity Logs (scoped by grant) | — | ✅ | — |
| Activity Logs (all users) | — | — | ✅ |
| User Management | — | ✅ (with grant) | ✅ |
| Account Approvals | — | ✅ (with grant) | ✅ |
| Promotions | — | ✅ (with grant) | ✅ |
| Classes Management | — | ✅ (with grant) | ✅ |
| Payments Management | — | ✅ (with grant) | ✅ |
| Delete Requests | — | ✅ (with grant) | ✅ |
| Archive / Trash | — | ✅ (with grant) | ✅ |
| Access Requests (manage grants) | — | — | ✅ |
| Database Management | — | — | ✅ |

---

## System Processes

### Registration & Approval Flow

```
User fills out registration form
        ↓
Account saved as "pending" in pending_registrations
        ↓
Admin/Super Admin reviews in Account Approvals
        ↓
    Approve → account moved to signup table, status = "approved"
              → user receives email notification
    Reject  → account status = "rejected"
              → user cannot log in
```

### Login Flow

```
User submits username + password
        ↓
System checks pending_registrations first
  → if found and credentials match → "pending approval" message
        ↓
System checks signup table
  → deleted account   → "No account found"
  → pending status    → "pending approval"
  → rejected status   → "account rejected"
  → blocked status    → "account blocked"
  → wrong password    → failed attempt counter increments
        ↓
Progressive lockout:
  3 failed attempts → locked 15 seconds
  6 failed attempts → locked 30 seconds
  9 failed attempts → locked 60 seconds
  (Forgot Password link appears after 2 failed attempts)
        ↓
Successful login → session created, activity logged
        ↓
Redirect to Dashboard
```

### Forgot Password Flow

```
User clicks "Forgot Password" on login page
        ↓
Enters username + answers to 3 security questions
        ↓
System verifies answers
        ↓
User sets a new password
        ↓
Redirect to login
```

---

## Role-by-Role Guide

---

### Member (User)

Members are gym clients who register through the public registration form.

#### Getting Started

1. Go to the **Registration** page and fill in:
   - Personal details (name, sex, birthdate)
   - Contact credentials (email, username, password)
   - Address information
   - 3 security questions (used for password recovery)
2. Submit the form. Your account will be marked **pending** until an admin approves it.
3. Once approved, you'll receive an email confirmation. Log in with your username and password.

#### Dashboard

After login, you land on your personal dashboard showing:
- Total login count
- Logins today
- Account status
- Member since date
- Personal activity charts (login trend, activity breakdown, engagement score, preferred login times, weekly pattern, monthly goals)

#### Available Pages

- **Dashboard** — personal stats and activity charts
- **My Classes** — view gym classes you're enrolled in
- **Schedule** — view the class schedule
- **Payment Status** — see your membership payment history (plan, amount, due date, status)
- **Profile / Settings** — update personal info, address, email, and password
- **Activity Logs** — view your own login and logout history
- **Delete Account Request** — submit a request to delete your account

#### Settings

Go to **Settings** to:
- Update name, sex, birthdate, email, and address
- Change your password (requires current password + new password confirmation)

---

### Admin

Admins are staff members assigned by the Super Admin. They can only access features they have been explicitly granted through the access request system.

#### Login

Admins log in the same way as members. Privilege loading is mandatory — if privileges fail to load, login is blocked.

#### Dashboard

Admins see the full system dashboard:
- Approved member count
- Pending approvals count
- Suspended accounts count
- Logins today
- Total users
- Charts: new registrations trend, daily logins, user status breakdown, role distribution, approval rate, cumulative user growth

#### Feature Access (Grant-Based)

Each feature below requires the Super Admin to approve an access request first.

**User Management** (`manage_users`)
- View all registered users (filter by role, status, date)
- Add a new user directly (bypasses public registration + approval)
- Edit user info (name, credentials, address, role, status)
- Block / Unblock users
- Delete users (soft delete / archive)

**Account Approvals** (`approve_accounts`)
- Review pending registrations
- Approve an account (optionally include a personal message sent via email)
- Reject an account

**Activity Logs** (`view_logs`)
- Scope depends on the grant assigned:
  - `view_all` — see all users' and admins' logs
  - `view_admins_only` — see only admin logs
  - `view_users_only` — see only member logs
  - `view_own_only` — see only own logs

**Promotions** (`manage_promotions`)
- Create, edit, and delete gym promotions

**Classes Management** (`manage_access_requests`)
- Add and manage gym classes

**Payments Management**
- View and manage member payment records

**Delete Requests** (`manage_deletions`)
- Review and process member-submitted account deletion requests

**Archive / Trash** (`manage_trash`)
- View archived (soft-deleted) users
- Restore or permanently delete archived records

#### Settings

Same as member — update profile info and change password.

---

### Super Admin

The Super Admin has unrestricted access to all features in the system. No grant checks apply.

#### Dashboard

Same as admin dashboard, plus an additional **right panel** showing:
- Most recent user activity feed
- Notes tab
- Archive/history tab

#### All Admin Features (Unrestricted)

The Super Admin can perform every admin action without needing any grants.

#### Access Requests Management

The Super Admin is the only role that can approve or reject admin access requests.

- Go to **Access Requests** (req.php)
- Review pending requests from admins for specific feature grants and privilege scopes
- Approve to grant the privilege, or reject to deny

**Available features and privileges admins can request:**

| Feature | Grantable Privileges |
|---|---|
| `user_management` | `add`, `edit`, `block_unblock`, `delete` |
| `account_approvals` | `approve`, `reject` |
| `activity_logs` | `view_all`, `view_admins_only`, `view_users_only`, `view_own_only` |
| `manage_promotions` | `add`, `edit`, `delete` |
| `gym_classes` | `add`, `edit`, `delete` |
| `payments` | `view`, `manage` |
| `delete_requests` | `process` |
| `archive_trash` | `restore`, `permanent_delete` |

#### User Management (Full)

- Add, edit, block/unblock, and delete any user including other admins
- Role filter includes Super Admin accounts (only visible to super_admin)
- Can assign or change any user's role

#### Database Management

Accessible only to Super Admin — manage system-level database operations.

---

## Security Notes

- All sessions use `httponly`, `samesite`, and `secure` cookie flags
- Session IDs are regenerated on login to prevent fixation attacks
- Passwords are hashed using `password_hash()` / `password_verify()`
- CSRF tokens are validated on all POST requests
- Progressive lockout activates after repeated failed login attempts
- Deleted/archived users cannot log in even with correct credentials
- Activity logs record every login, logout, and significant action with IP, browser, and OS info
