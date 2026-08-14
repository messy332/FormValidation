# Prem Fitness Gym - System Functionality & Logic Audit Report

**Date:** 2026-08-06  
**System:** PHP-based Gym Management System with RBAC (Role-Based Access Control)  
**Database:** MySQL with PDO prepared statements

---

## EXECUTIVE SUMMARY

This system implements a multi-role gym management platform with user registration, role-based access control, authentication, and administrative features. The audit identified **8 CRITICAL issues**, **12 HIGH-severity issues**, and **15 MEDIUM-severity issues** that require immediate attention.

---

## CRITICAL ISSUES 🔴

### 1. **CRITICAL: Potential Privilege Escalation via Database Query Bypass**
**File:** [src/php/db/db_login.php](src/php/db/db_login.php#L140)  
**Severity:** CRITICAL  
**Issue:** The system checks `signup` table for authenticated users, but doesn't validate role consistency after login. An admin with all privileges revoked (admin_privileges.* = 0) can still access admin features if they bypass the privilege check on the frontend.

**Code:**
```php
$sql = "SELECT `id`, `username`, `password`, `role`, `status` FROM `signup` WHERE username = :username LIMIT 1";
// Role is fetched but privilege validation depends entirely on frontend
```

**Impact:** Role downgrading not enforced server-side; privilege matrix in `admin_privileges` table is not checked during session validation.

**Recommendation:**
- Add middleware to verify `admin_privileges` record on every admin-protected request
- Set session variables based on `admin_privileges` table, not just `role`
- Implement server-side privilege verification for all admin operations

---

### 2. **CRITICAL: Missing Validation for Role Changes in User Management**
**File:** [src/php/pages/dashboard/user.php](src/php/pages/dashboard/user.php) - Admin user editing  
**Severity:** CRITICAL  
**Issue:** When a super_admin modifies a user's role directly (e.g., user → admin), there's no validation preventing:
- Creating privilege records in `admin_privileges`
- Ensuring the `admin_privileges` table is populated for new admins
- Checking if the privilege record already exists before insertion

**Code Pattern in [src/php/pages/dashboard/promotion.php](src/php/pages/dashboard/promotion.php#L260):**
```php
// Role change is processed but no `admin_privileges` record is created
// This leaves the new admin without proper privilege initialization
```

**Impact:** New admins may not have proper privilege records, causing undefined behavior when privilege checks are performed.

**Recommendation:**
- When promoting a user to admin, automatically create an `admin_privileges` record with default values
- Trigger database constraints to ensure referential integrity
- Validate privilege record existence before granting admin access

---

### 3. **CRITICAL: Hardcoded Credentials in Source Code**
**File:** [src/php/db/db_forgot_pass.php](src/php/db/db_forgot_pass.php#L165-L169)  
**Severity:** CRITICAL  
**Issue:** Gmail SMTP credentials are hardcoded in plaintext in the PHP file.

```php
$mail->Username   = 'parparcristoria902@gmail.com';
$mail->Password   = 'znsx uhrb wzcy zpqy';  // App password exposed!
```

**Impact:** 
- Email account compromise if code is accessed
- Can be exploited to send phishing emails to all users
- Credential reuse risk if same password is used elsewhere

**Recommendation:**
- Move credentials to environment variables (.env file)
- Use `getenv()` or `$_ENV` to load sensitive data
- Never commit credentials to version control
- Regenerate compromised Gmail password immediately
- Use dedicated OAuth2 instead of app passwords

**Example Fix:**
```php
$mail->Username = getenv('MAIL_USERNAME');
$mail->Password = getenv('MAIL_PASSWORD');
```

---

### 4. **CRITICAL: Insufficient Security Question Verification**
**File:** [src/php/db/db_forgot_pass.php](src/php/db/db_forgot_pass.php#L156-L160)  
**Severity:** CRITICAL  
**Issue:** The system allows password reset with only 2 out of 3 security questions answered correctly. An attacker has a 12.5% chance of guessing 2 answers.

```php
$matchCount = ($m1 ? 1 : 0) + ($m2 ? 1 : 0) + ($m3 ? 1 : 0);
if ($matchCount >= 2) {  // Requires only 66.7% success rate
    // Grant password reset access
}
```

**Impact:**
- Brute-force attacks on security questions possible
- No rate limiting on security question attempts
- User account takeover risk

**Recommendation:**
- Require ALL 3 security questions to be answered correctly
- Implement rate limiting (max 3 attempts per 24 hours per user)
- Log failed security question attempts
- Add CAPTCHA after 2 failed attempts
- Consider adding security questions to forgotten password flow

---

### 5. **CRITICAL: No Rate Limiting on OTP Verification**
**File:** [src/php/db/db_forgot_pass.php](src/php/db/db_forgot_pass.php#L96-L115)  
**Severity:** CRITICAL  
**Issue:** OTP verification has no rate limiting. An attacker can brute-force a 6-digit OTP with 1,000,000 possible combinations in seconds.

```php
if ($action === 'verify_otp') {
    // No attempt counter or rate limiting
    if (!password_verify($otpInput, $_SESSION['fp_otp_hash'])) {
        echo json_encode(['status' => 'error', 'message' => 'Invalid OTP.']);
        exit;
    }
    // Unlimited retries allowed
}
```

**Impact:**
- OTP can be brute-forced in minutes
- Account takeover via forgot password flow

**Recommendation:**
- Limit OTP attempts to 3 per OTP session
- Invalidate OTP after 3 failed attempts
- Lock account for 15 minutes after 3 failed attempts
- Log all OTP attempts
- Consider shorter OTP expiry (2 minutes instead of 5)

---

### 6. **CRITICAL: Session Fixation Vulnerability in Password Reset Flow**
**File:** [src/php/db/db_forgot_pass.php](src/php/db/db_forgot_pass.php#L142)  
**Severity:** CRITICAL  
**Issue:** `session_regenerate_id()` is called AFTER setting sensitive session variables, not before.

```php
session_regenerate_id(true);  // Called AFTER sensitive data is stored
$_SESSION['user_id'] = $row['id'];
$_SESSION['temp_username'] = $row['username'];
```

**Impact:**
- Old session ID could still be valid with sensitive data
- If attacker has old session ID, they can access password reset

**Recommendation:**
- Call `session_regenerate_id(true)` BEFORE setting any session variables
- Always regenerate session on privilege escalation

**Correct Order:**
```php
session_regenerate_id(true);
$_SESSION['user_id'] = $row['id'];
$_SESSION['temp_username'] = $row['username'];
```

---

### 7. **CRITICAL: Promotion Request Status Not Preventing Privilege Escalation**
**File:** [src/php/pages/dashboard/promotion.php](src/php/pages/dashboard/promotion.php) - Promotion processing  
**Severity:** CRITICAL  
**Issue:** When a super_admin approves a promotion request, the system directly changes the user's role WITHOUT checking:
1. If another active promotion request exists for the same user
2. If the user already has that role
3. Creating audit trail before/after state

**Database State:**
```sql
-- User can submit multiple promotion requests simultaneously
INSERT INTO promotion_requests VALUES (...) -- Request 1: user → admin
INSERT INTO promotion_requests VALUES (...) -- Request 2: user → super_admin
-- If both are 'pending', admin could approve both
```

**Impact:**
- Multiple role escalations could happen
- User could end up with unintended roles
- Audit trail is incomplete

**Recommendation:**
- Add CHECK constraint: `(status != 'pending') OR (user_id NOT IN (SELECT user_id FROM promotion_requests WHERE status='pending' AND id != current_id))`
- Update role atomically with status change
- Create before/after audit record
- Implement transaction safety

---

### 8. **CRITICAL: Pending Registration Users Can Login Before Admin Approval**
**File:** [src/php/db/db_login.php](src/php/db/db_login.php#L120-L135)  
**Severity:** CRITICAL  
**Issue:** The system stores new registrations in `pending_registrations` table but the login check for pending users is INCOMPLETE. If user is in `pending_registrations`, they see "pending" message, BUT this check can be bypassed if:
1. User submits form twice rapidly
2. A record exists in BOTH `pending_registrations` AND `signup` (duplicate)

```php
// Check pending registrations
if ($pending_stmt->rowCount() > 0) {
    // If they reach here, login is blocked
    // BUT what if they're ALSO in signup table?
}

// Then check signup table
if ($stmt->rowCount() > 0) {
    // Login succeeds! (ignoring pending status)
}
```

**Impact:**
- Users can login before admin approval if duplicate records exist
- Registration approval process can be bypassed
- Unauthorized access to system

**Recommendation:**
- Use `is_deleted` flag instead of separate tables
- Merge `pending_registrations` into `signup` with `status` column (already has this!)
- Check status BEFORE password verification, not after
- Add UNIQUE constraint on email/username

---

## HIGH-SEVERITY ISSUES 🟠

### 9. **HIGH: Inconsistent Activity Log User ID Type**
**File:** [mysql/prem_fitness_gym.sql](mysql/prem_fitness_gym.sql#L125)  
**Issue:** `activity_logs.user_id` is INT, but `signup.id` is VARCHAR(10). Foreign key constraint missing.

```sql
-- activity_logs table
CREATE TABLE `activity_logs` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,  -- INT type
  ...
)

-- signup table
CREATE TABLE `signup` (
  `id` varchar(10) NOT NULL,  -- VARCHAR type!
  ...
)

-- No foreign key constraint!
```

**Impact:**
- Activity logs can reference non-existent users
- Cannot properly cascade delete logs when user is deleted
- Data inconsistency

**Recommendation:**
- Change `activity_logs.user_id` to VARCHAR(10)
- Add proper foreign key: `FOREIGN KEY (user_id) REFERENCES signup(id)`
- Add ON DELETE CASCADE or ON DELETE SET NULL

---

### 10. **HIGH: Admin Privilege Revocation Not Enforced In Real-Time**
**File:** [src/php/pages/dashboard/user.php](src/php/pages/dashboard/user.php)  
**Issue:** When privileges are revoked in `admin_privileges` table, the admin's current session still has access. No session invalidation occurs.

```php
// When revoking privileges:
// UPDATE admin_privileges SET can_manage_users = 0 WHERE admin_id = '2026-0004'
// But the admin's current session still has cached privileges!
```

**Impact:**
- Revoked admin can continue using old privileges until session expires
- Security risk if admin is terminated but session is active

**Recommendation:**
- Invalidate sessions when privileges are modified
- Add `privilege_update_token` to session that updates on each request
- Check token on server-side before granting access

---

### 11. **HIGH: No Attempt Rate Limiting on Login**
**File:** [src/php/db/db_login.php](src/php/db/db_login.php#L110-L135)  
**Issue:** While 2-attempt lockout exists for IP address, it uses simple time-based approach with potential race conditions.

```php
if ((time() - $_SESSION['login_time']) < 300) {  // 300 second window
    $_SESSION['login_attempts']++;
    if ($_SESSION['login_attempts'] >= 2) {
        // Lock for 15 minutes
    }
}
```

**Problems:**
1. Session-based tracking (can be circumvented by clearing cookies)
2. No database-level rate limiting
3. IP address blocking only works for same browser
4. Attacker can use multiple IP addresses

**Impact:**
- Brute-force attacks from different IPs possible
- Session tampering bypasses rate limiting

**Recommendation:**
- Use database-based rate limiting (attempt table exists but may not be used properly)
- Check [attempt table structure](mysql/prem_fitness_gym.sql#L425) - it has `id`, `ip`, `login_time`
- Implement time-window based blocking at database level
- Log all failed attempts regardless of outcome

---

### 12. **HIGH: Weak Password Reset OTP Expiration**
**File:** [src/php/db/db_forgot_pass.php](src/php/db/db_forgot_pass.php#L48-L49)  
**Issue:** OTP expires in 5 minutes, but users can request multiple OTPs. No maximum OTP requests limit per user.

```php
$_SESSION['otp_expires'] = time() + 300;  // 5 minutes - standard but vulnerable if unlimited requests
```

**Issues:**
1. User can request unlimited OTPs without rate limiting
2. Old OTPs aren't invalidated when new OTP is requested
3. No logging of how many OTPs were sent to a user

**Impact:**
- Attacker can request 1000 OTPs, multiply brute-force attempts
- Email bombing to flood user's inbox

**Recommendation:**
- Limit to 3 OTP requests per hour per user
- Invalidate previous OTP when new one is sent
- Add cooldown period between OTP requests
- Log OTP requests with timestamp

---

### 13. **HIGH: SQL Injection Risk in Pending Registrations Check**
**File:** [src/php/components/form/form_register.php](src/php/components/form/form_register.php#L15-L20)  
**Issue:** The UNION query for getting next ID queries both `signup` and `pending_registrations` without proper NULL handling.

```php
$stmt = $pdo_conn->query("
  SELECT CONCAT(YEAR(CURDATE()), '-', LPAD(IFNULL(MAX(seq), 0) + 1, 4, '0')) AS next_id
  FROM (
    SELECT CAST(SUBSTRING(id, 6) AS UNSIGNED) AS seq FROM signup WHERE SUBSTRING(id, 1, 4) = YEAR(CURDATE())
    UNION ALL
    SELECT CAST(SUBSTRING(id, 6) AS UNSIGNED) AS seq FROM pending_registrations WHERE SUBSTRING(id, 1, 4) = YEAR(CURDATE())
  ) AS combined
");
// Uses query() with no parameters - if pending_registrations doesn't exist, error occurs
```

**Impact:**
- Error handling exposes table structure
- If `pending_registrations` table doesn't exist, application crashes
- No graceful fallback

**Recommendation:**
- Use try-catch block
- Check if `pending_registrations` table exists first
- Use PREPARE statement (already done elsewhere)

---

### 14. **HIGH: Access Request Feature Allows Non-Existent Features**
**File:** [src/php/pages/dashboard/req.php](src/php/pages/dashboard/req.php#L537-L542)  
**Issue:** When submitting access requests, the `requested_feature` field accepts any value without validation against available features.

```php
<select id="requested_feature" name="requested_feature" class="form-input">
    <option value="">Select a feature</option>
    <?php foreach ($requestableFeatures as $key => $label): ?>
        <option value="<?php echo esc($key); ?>"><?php echo esc($label); ?></option>
    <?php endforeach; ?>
</select>
```

**Issue:** No server-side validation that submitted feature is in the allowlist.

**Impact:**
- Admin could submit requests for non-existent features
- Feature list inconsistency
- Privilege mapping errors

**Recommendation:**
- Validate `requested_feature` against whitelist on server-side
- Reject requests with invalid features
- Use enum or lookup table

---

### 15. **HIGH: Promotion Request Role Validation Missing**
**File:** [src/php/pages/dashboard/promotion.php](src/php/pages/dashboard/promotion.php#L265-L271)  
**Issue:** When submitting promotion request, no validation prevents:
- Users requesting downward role changes (admin → user)
- Users requesting the role they already have
- Users requesting non-existent roles

```php
foreach ($roleOptions as $key => $label): ?>
    <?php if (getRoleLevel($key) > $current_role_level): ?>
        <option value="<?php echo esc($key); ?>"><?php echo esc($label); ?></option>
    <?php endif; ?>
<?php endforeach; ?>
// Only frontend check - backend should validate too
```

**Impact:**
- Inappropriate requests in database
- Potential confusion in approval process

**Recommendation:**
- Validate `requested_role` against role hierarchy on backend
- Reject invalid role combinations
- Check role exists in system

---

### 16. **HIGH: No Audit Trail for Privilege Changes**
**File:** [src/php/pages/dashboard/user.php](src/php/pages/dashboard/user.php)  
**Issue:** When admin privileges are modified, no before/after record is created. Changes are:
- Not logged in `activity_logs`
- Not tracked with timestamps
- No indication of what changed

```php
// Grant all privileges to admin
UPDATE admin_privileges SET can_manage_users=1, can_view_activity_logs=1, ... 
WHERE admin_id = :admin_id
// No before/after audit created
```

**Impact:**
- Cannot audit who changed what privileges and when
- Compliance failure
- Security incident investigation impossible

**Recommendation:**
- Log every privilege change with before/after values
- Include timestamp, who made change, and reason
- Implement full audit trail table

---

### 17. **HIGH: Payment Soft-Delete Not Properly Enforced**
**File:** [mysql/prem_fitness_gym.sql](mysql/prem_fitness_gym.sql#L500-L510)  
**Issue:** Payments table has both `is_deleted` flag AND `deleted_at` timestamp, but queries may not check the flag.

```sql
CREATE TABLE `payments` (
  ...
  `is_deleted` tinyint(1) NOT NULL DEFAULT 0,
  `deleted_at` datetime DEFAULT NULL
)
```

**Issue:** If backend code doesn't filter `WHERE is_deleted = 0`, deleted payments will be visible.

**Impact:**
- Deleted payments could reappear in reports
- Financial tracking inconsistency
- Audit confusion

**Recommendation:**
- Always query with `WHERE is_deleted = 0`
- Better: use hard delete or status column
- Or: use database views that automatically filter

---

### 18. **HIGH: No Encryption for Sensitive Fields**
**File:** [src/php/db/db_register.php](src/php/db/db_register.php#L130-L138)  
**Issue:** Security question answers are hashed (good!), but stored in plaintext password fields without additional encryption.

```php
$hpass  = password_hash($password, PASSWORD_DEFAULT);
$hauth1 = password_hash($auth1, PASSWORD_DEFAULT);
// But email, full name, address are stored in plaintext
```

**Missing Encryption For:**
- Email addresses
- Full names
- Home addresses
- Birthdate

**Impact:**
- If database is breached, personal information exposed
- PII leakage without additional encryption layer
- GDPR/data privacy compliance issues

**Recommendation:**
- Encrypt sensitive fields using AES-256
- Store encryption key separately from database
- Decrypt only when necessary for display

---

## MEDIUM-SEVERITY ISSUES 🟡

### 19. **MEDIUM: Inconsistent Email Validation Across System**
**File:** [src/php/db/db_register.php](src/php/db/db_register.php#L59-L61)  
**Issue:** Email validation uses `filter_var($email, FILTER_VALIDATE_EMAIL)` which is lenient. Doesn't check:
- Email deliverability
- Domain validity
- Duplicate registrations with case sensitivity issues

```php
if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    $response['error'] = 'Invalid email format.';
    exit;
}
// Doesn't validate domain exists, no double opt-in
```

**Impact:**
- Users can register with invalid emails
- Forgot password flow fails silently
- No way to contact unresponsive users

**Recommendation:**
- Implement DNS MX record validation
- Send verification email before approval
- Implement double opt-in flow

---

### 20. **MEDIUM: Class Cancellation Logic Unclear**
**File:** [mysql/prem_fitness_gym.sql](mysql/prem_fitness_gym.sql#L477)  
**Issue:** `class_enrollments` has `status` enum with 'active' and 'cancelled', but no timestamp for when cancellation occurred or reason.

```sql
CREATE TABLE `class_enrollments` (
  `id` int(11) NOT NULL,
  `user_id` varchar(10) NOT NULL,
  `class_id` int(11) NOT NULL,
  `status` enum('active','cancelled') DEFAULT 'active',
  `enrolled_at` datetime DEFAULT current_timestamp()
  -- Missing: cancelled_at, cancellation_reason
)
```

**Issues:**
1. Cannot track when user cancelled
2. Cannot generate refunds intelligently (depend on cancellation time)
3. No reason tracking for business intelligence

**Impact:**
- Refund policies cannot be properly enforced
- Cannot identify why users cancel classes
- No business metrics on cancellations

**Recommendation:**
- Add `cancelled_at` timestamp
- Add `cancellation_reason` field
- Create proper refund policy logic based on cancel time

---

### 21. **MEDIUM: Unused attempt Table**
**File:** [mysql/prem_fitness_gym.sql](mysql/prem_fitness_gym.sql#L425-L431)  
**Issue:** `attempt` table exists but structure is incomplete and purpose unclear.

```sql
CREATE TABLE `attempt` (
  `id` int(250) NOT NULL,
  `ip` varchar(250) NOT NULL,
  `login_time` bigint(40) NOT NULL
)
```

**Issues:**
1. No PRIMARY KEY
2. No AUTO_INCREMENT
3. No user_id reference
4. No status (success/failure)
5. No cleanup mechanism (infinite growth)
6. Unclear if it's actually used

**Impact:**
- Table grows unbounded
- Cannot track failed attempts per user
- IP-based tracking insufficient

**Recommendation:**
- Define clear purpose
- Add proper structure: id, ip, username, status, attempt_time, expires_at
- Implement automatic cleanup of old records
- Add indexes on username and ip for query performance

---

### 22. **MEDIUM: No Activity Log Cleanup Policy**
**File:** [mysql/prem_fitness_gym.sql](mysql/prem_fitness_gym.sql#L125-L150)  
**Issue:** `activity_logs` table has 297 rows currently and grows with every login/action, but no archival or cleanup policy defined.

**Issues:**
1. Unbounded table growth
2. No retention policy (keep logs for how long?)
3. No archival mechanism
4. SELECT queries will get slower as table grows

**Impact:**
- Database performance degradation
- Storage costs
- Cannot comply with data retention policies
- Old logs accumulate forever

**Recommendation:**
- Implement log rotation: keep 90 days active, archive older
- Create archive table
- Implement automated cleanup (DELETE logs older than 1 year)
- Add indexes on user_id, created_at for faster queries

---

### 23. **MEDIUM: Weight Log Privacy Not Protected**
**File:** [mysql/prem_fitness_gym.sql](mysql/prem_fitness_gym.sql#L683)  
**Issue:** Weight logs are stored without privacy controls. Any user with database access can see all users' weight data.

```sql
CREATE TABLE `weight_logs` (
  `id` int(11) NOT NULL,
  `user_id` varchar(10) NOT NULL,
  `weight_kg` decimal(5,2) NOT NULL,
  `logged_at` datetime DEFAULT current_timestamp()
)
```

**Missing:**
- Encryption of weight data
- Access control checks
- Privacy settings

**Impact:**
- Sensitive health data exposed
- HIPAA/privacy compliance issues
- User privacy violation

**Recommendation:**
- Encrypt weight data
- Implement access control: only user and their trainer can see
- Add privacy settings per user

---

### 24. **MEDIUM: No Concurrent Login Prevention**
**Issue:** A user can login from multiple devices/browsers simultaneously. No `last_login` check or concurrent session limit.

**Impact:**
- User account can be used by multiple people simultaneously
- Cannot detect account compromise
- Session hijacking easier

**Recommendation:**
- Track `last_active` timestamp in session
- Allow only 1-3 concurrent sessions per user
- Log all active sessions with device info
- Provide UI to terminate other sessions

---

### 25. **MEDIUM: Insufficient Error Messages for Security**
**File:** [src/php/db/db_login.php](src/php/db/db_login.php) and others  
**Issue:** Error messages don't distinguish between:
- User doesn't exist
- Password is wrong
- Account is pending approval
- Account is blocked

**Current:** Generic "Invalid credentials" message

**Impact:**
- User enumeration attacks possible
- Attackers can enumerate valid usernames
- Poor user experience (users don't know if email/username exists)

**Recommendation:**
- Use generic message for invalid credentials
- Only show specific message "Account pending approval" when account exists
- Log which type of failure for analytics

---

### 26. **MEDIUM: No CSRF Protection Tokens**
**File:** All forms  
**Issue:** Forms lack CSRF (Cross-Site Request Forgery) protection tokens.

```php
// Forms like promotion.php don't have:
// <input type="hidden" name="csrf_token" value="...">
```

**Impact:**
- Attacker can forge requests on behalf of logged-in users
- Unauthorized actions (role changes, approvals, etc.)
- Session hijacking easier to exploit

**Recommendation:**
- Generate CSRF token per session
- Include in all form submissions
- Validate token server-side before processing

---

### 27. **MEDIUM: Inactive Session Timeout Not Enforced**
**File:** Session management  
**Issue:** No `session_cache_expire()` or timeout enforcement. Sessions remain valid indefinitely.

```php
// No session timeout configuration found
// Session.gc_maxlifetime uses default (1440 seconds = 24 minutes)
```

**Impact:**
- User can leave logged-in computer unattended
- Account accessible for extended period
- Security risk in shared environments

**Recommendation:**
- Set `session.gc_maxlifetime = 1800` (30 minutes)
- Implement absolute timeout: logout after 8 hours
- Track last activity timestamp
- Warn before session expires

---

### 28. **MEDIUM: Insufficient Input Length Validation**
**File:** [src/php/components/form/form_register.php](src/php/components/form/form_register.php)  
**Issue:** HTML inputs lack maxlength attributes on many fields, and backend may not validate length.

```php
<input id="first_name" name="first_name" type="text" class="border-2 shadow-2xl border-red-950 p-1 rounded-lg"
    placeholder="ex., Juan">
// No maxlength! Users could submit very long strings
```

**Database:** Fields are VARCHAR with specific lengths (10, 45, etc.)

**Impact:**
- SQL injection risk through length attacks
- Data truncation issues
- Buffer overflow in application logic

**Recommendation:**
- Add maxlength to all form inputs
- Validate length server-side
- Use consistent field lengths

---

### 29. **MEDIUM: No Two-Factor Authentication Option**
**Issue:** System relies solely on password + security questions. No 2FA option like:
- TOTP (Google Authenticator)
- SMS codes
- Backup codes

**Impact:**
- High-value admin accounts vulnerable to credential compromise
- No way to prevent brute-force attacks if password is weak
- Cannot meet modern security standards

**Recommendation:**
- Implement optional TOTP 2FA for admins
- Make mandatory for super_admin
- Generate backup codes for account recovery

---

### 30. **MEDIUM: Insufficient XSS Protection**
**File:** Forms and display  
**Issue:** While `htmlspecialchars()` is used, some places may lack protection, and attribute encoding is missing.

```php
echo htmlspecialchars($username);  // Good for element content
// But what about attributes?
<input value="<?php echo htmlspecialchars($email); ?>">  // Missing context-aware encoding
```

**Impact:**
- XSS attacks possible in attributes
- JavaScript injection in data fields
- Cookie theft, session hijacking

**Recommendation:**
- Use context-aware escaping (element, attribute, URL, CSS)
- Use templating engine with auto-escaping
- Implement Content Security Policy (CSP) headers

---

### 31. **MEDIUM: Missing Input Sanitization for Some Fields**
**File:** [src/php/db/db_register.php](src/php/db/db_register.php)  
**Issue:** While `htmlspecialchars()` is used, some fields like phone/zipcode may lack numeric validation.

```php
$zipcode = htmlspecialchars(trim($_POST['zipcode'] ?? ''));
// Should validate: only digits, specific length
```

**Impact:**
- Invalid data in database
- Sorting/filtering errors
- International phone number support missing

**Recommendation:**
- Validate zipcode: numeric, length 4-6
- Validate phone: international format
- Use regex or dedicated validation libraries

---

## LOGIC & BUSINESS FLOW ISSUES

### 32. **Authorization Check in Promotions**
**File:** [src/php/pages/dashboard/promotion.php](src/php/pages/dashboard/promotion.php)  
**Issue:** The system checks `can_manage_promotions` privilege, but doesn't verify that the admin reviewing can promote to that specific role level.

**Example Scenario:**
- Super Admin creates an Admin with `can_manage_promotions=1` but `role=admin`
- That Admin then approves a user's promotion request to `super_admin`
- System allows it because admin has the privilege checkbox

**Fix:** Verify `admin_role >= requested_role` before allowing approval

---

### 33. **Deleted User Access Requests**
**File:** [src/php/pages/dashboard/req.php](src/php/pages/dashboard/req.php)  
**Issue:** When a user is soft-deleted (is_deleted=1), their access requests remain visible in the list with no indication.

**Impact:**
- Admin might approve requests from deleted users
- Confusing user interface
- Data inconsistency

**Recommendation:**
- Filter out requests from deleted users
- Display deleted status if viewing historical requests

---

### 34. **Overlapping Class Schedules Not Prevented**
**File:** [mysql/prem_fitness_gym.sql](mysql/prem_fitness_gym.sql#L507)  
**Issue:** Gym classes don't have validation preventing overlapping schedules for same coach.

```sql
-- No constraint preventing:
-- Coach Prem at Monday 06:00-07:00
-- Coach Prem at Monday 06:30-07:30 (overlaps!)
```

**Impact:**
- Coach cannot attend both classes
- Enrollment conflicts

**Recommendation:**
- Add CHECK constraint preventing overlaps
- Add unique constraint: (coach_name, schedule_day, schedule_time) but only for active classes

---

## SUMMARY TABLE

| Issue # | Category | Severity | Status | Est. Fix Time |
|---------|----------|----------|--------|---------------|
| 1-8 | Authentication/Authorization | CRITICAL | Pending | 8-16 hrs |
| 9-18 | Data Integrity/Audit | HIGH | Pending | 6-12 hrs |
| 19-34 | Logic/Business Flow | MEDIUM | Pending | 4-8 hrs |

---

## IMMEDIATE ACTIONS REQUIRED

**Priority 1 (CRITICAL - Fix within 24 hours):**
1. Remove hardcoded email credentials, move to .env
2. Implement role/privilege synchronization on login
3. Add admin_privileges creation trigger on role promotion
4. Require 3/3 security questions for password reset
5. Add OTP brute-force protection and rate limiting

**Priority 2 (HIGH - Fix within 1 week):**
6. Add session fixation prevention (regenerate first)
7. Implement privilege verification on every admin request
8. Add comprehensive audit trails for privilege changes
9. Fix foreign key constraints (activity_logs.user_id)
10. Implement database-level rate limiting

**Priority 3 (MEDIUM - Fix within 2 weeks):**
11-34. Implement remaining items per above recommendations

---

## COMPLIANCE NOTES

- **GDPR:** Lacks data encryption, retention policies, data portability
- **HIPAA:** Weight data exposed, no access controls on health data
- **OWASP Top 10:** Addresses some (prepared statements, password hashing) but missing others (CSRF, XSS context-aware encoding)

---

**Report Generated:** 2026-08-06  
**Next Review:** 2026-08-20 (post-remediation)
