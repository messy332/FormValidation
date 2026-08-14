# Remediation Guide - Critical & High-Priority Fixes

---

## 1. MOVE EMAIL CREDENTIALS TO ENVIRONMENT VARIABLES

### Current Issue (CRITICAL)
**File:** [src/php/db/db_forgot_pass.php#L165-L169](src/php/db/db_forgot_pass.php#L165)

```php
$mail->Username   = 'parparcristoria902@gmail.com';  // EXPOSED!
$mail->Password   = 'znsx uhrb wzcy zpqy';           // EXPOSED!
```

### Remediation Steps

#### Step 1: Create `.env` file in project root
```bash
# Create c:\xampp\htdocs\Prem Fitness Gym\.env
MAIL_DRIVER=smtp
MAIL_HOST=smtp.gmail.com
MAIL_PORT=587
MAIL_USERNAME=your-email@gmail.com
MAIL_PASSWORD=your-app-password
MAIL_ENCRYPTION=tls
MAIL_FROM_NAME="Prem Fitness Gym"
DB_HOST=127.0.0.1
DB_USERNAME=root
DB_PASSWORD=
DB_NAME=prem_fitness_gym
SESSION_TIMEOUT=1800
CSRF_TOKEN_LIFETIME=3600
```

#### Step 2: Create `config/env.php` file to load environment variables
```php
<?php
// File: src/php/config/env.php
if (!function_exists('env')) {
    function env($key, $default = null) {
        $envFile = __DIR__ . '/../../.env';
        
        if (!file_exists($envFile)) {
            throw new Exception('.env file not found');
        }
        
        if (!isset($_ENV[$key])) {
            $lines = file($envFile, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
            foreach ($lines as $line) {
                if (strpos($line, '=') === false || strpos($line, '#') === 0) {
                    continue;
                }
                [$name, $value] = explode('=', $line, 2);
                $name = trim($name);
                $value = trim($value, '\'"');
                $_ENV[$name] = $value;
            }
        }
        
        return $_ENV[$key] ?? $default;
    }
}
?>
```

#### Step 3: Update `db_forgot_pass.php` to use environment variables
```php
<?php
// File: src/php/db/db_forgot_pass.php (around line 165)

function sendOtpEmail(string $toEmail, string $otp): array {
    require_once __DIR__ . '/../lib/PHPMailer/PHPMailer.php';
    require_once __DIR__ . '/../lib/PHPMailer/SMTP.php';
    require_once __DIR__ . '/../lib/PHPMailer/Exception.php';
    require_once __DIR__ . '/../config/env.php';  // Load env config
    
    $gymName = 'Prem Fitness Gym';
    $mail = new PHPMailer\PHPMailer\PHPMailer(true);
    
    try {
        $mail->isSMTP();
        $mail->Host = env('MAIL_HOST', 'smtp.gmail.com');
        $mail->SMTPAuth = true;
        $mail->Username = env('MAIL_USERNAME');
        $mail->Password = env('MAIL_PASSWORD');
        $mail->SMTPSecure = env('MAIL_ENCRYPTION', PHPMailer\PHPMailer\PHPMailer::ENCRYPTION_STARTTLS);
        $mail->Port = env('MAIL_PORT', 587);
        
        $mail->setFrom(env('MAIL_USERNAME'), $gymName);
        $mail->addAddress($toEmail);
        $mail->isHTML(true);
        $mail->Subject = "Your OTP Code - $gymName";
        $mail->Body = "
<div style='font-family:Arial,sans-serif;max-width:480px;margin:auto;padding:24px;border:1px solid #e5e7eb;border-radius:8px;'>
  <h2 style='color:#7f1d1d;margin-bottom:8px;'>Password Reset OTP</h2>
  <p style='color:#374151;'>Your one-time password for <strong>{$gymName}</strong>:</p>
  <div style='font-size:2.2rem;font-weight:700;letter-spacing:.4rem;color:#1e3a4a;text-align:center;padding:16px 0;'>{$otp}</div>
  <p style='color:#6b7280;font-size:.85rem;'>Expires in <strong>5 minutes</strong>. Do not share this code.</p>
  <hr style='border:none;border-top:1px solid #e5e7eb;margin:16px 0;'>
  <p style='color:#9ca3af;font-size:.75rem;'>&copy; " . date('Y') . " {$gymName}.</p>
</div>";
        
        $mail->send();
        return ['ok' => true];
    } catch (\Exception $e) {
        return ['ok' => false, 'error' => $e->getMessage()];
    }
}
?>
```

#### Step 4: Add `.env` to `.gitignore`
```bash
# .gitignore
.env
.env.local
*.log
node_modules/
vendor/
```

#### Step 5: Regenerate Gmail password
1. Go to https://myaccount.google.com/security
2. Enable "2-Step Verification" if not already enabled
3. Generate new "App password" for Gmail
4. Update `.env` with new password

---

## 2. IMPLEMENT SERVER-SIDE PRIVILEGE VERIFICATION

### Current Issue (CRITICAL)
Admin privileges are checked only on frontend; backend doesn't verify.

### Remediation

#### Step 1: Create privilege verification middleware
```php
<?php
// File: src/php/lib/PrivilegeMiddleware.php

class PrivilegeMiddleware {
    private $pdo;
    private $userId;
    private $userRole;
    private $privileges = [];
    
    public function __construct($pdo, $userId) {
        $this->pdo = $pdo;
        $this->userId = $userId;
        $this->loadUserData();
    }
    
    private function loadUserData() {
        // Get user role from signup table
        $stmt = $this->pdo->prepare(
            "SELECT role, status FROM signup WHERE id = :id LIMIT 1"
        );
        $stmt->execute([':id' => $this->userId]);
        $user = $stmt->fetch(PDO::FETCH_ASSOC);
        
        if (!$user || $user['status'] !== 'approved') {
            throw new Exception('User not authorized or account not approved');
        }
        
        $this->userRole = $user['role'];
        
        // Load privileges if admin
        if ($this->userRole === 'admin') {
            $stmt = $this->pdo->prepare(
                "SELECT * FROM admin_privileges WHERE admin_id = :id LIMIT 1"
            );
            $stmt->execute([':id' => $this->userId]);
            $this->privileges = $stmt->fetch(PDO::FETCH_ASSOC) ?: [];
        }
    }
    
    public function requireRole($role) {
        if ($this->userRole !== $role) {
            throw new Exception("Insufficient privileges. Required: {$role}");
        }
    }
    
    public function requirePrivilege($privilege) {
        if ($this->userRole !== 'super_admin' && 
            !isset($this->privileges[$privilege]) || 
            !$this->privileges[$privilege]) {
            throw new Exception("Access denied. Required privilege: {$privilege}");
        }
    }
    
    public function requireAnyRole(...$roles) {
        if (!in_array($this->userRole, $roles)) {
            throw new Exception("Insufficient privileges");
        }
    }
    
    public function getRole() {
        return $this->userRole;
    }
    
    public function getPrivileges() {
        return $this->privileges;
    }
}
?>
```

#### Step 2: Create privilege check helper
```php
<?php
// File: src/php/lib/AccessControl.php

class AccessControl {
    const PERMISSION_MAP = [
        'manage_users' => 'can_manage_users',
        'view_logs' => 'can_view_activity_logs',
        'approve_accounts' => 'can_approve_accounts',
        'manage_access_requests' => 'can_manage_access_requests',
        'manage_promotions' => 'can_manage_promotions',
        'manage_deletions' => 'can_manage_deletions',
        'manage_database' => 'can_manage_database',
        'manage_trash' => 'can_manage_trash',
        'manage_settings' => 'can_manage_settings'
    ];
    
    public static function checkPermission($permission, $middleware) {
        if ($middleware->getRole() === 'super_admin') {
            return true; // Super admin has all permissions
        }
        
        if ($middleware->getRole() !== 'admin') {
            return false;
        }
        
        $privilegeColumn = self::PERMISSION_MAP[$permission] ?? null;
        if (!$privilegeColumn) {
            throw new Exception("Unknown permission: {$permission}");
        }
        
        $privileges = $middleware->getPrivileges();
        return !empty($privileges[$privilegeColumn]);
    }
    
    public static function requirePermission($permission, $middleware) {
        if (!self::checkPermission($permission, $middleware)) {
            http_response_code(403);
            throw new Exception("Access denied: {$permission}");
        }
    }
}
?>
```

#### Step 3: Update login to initialize privilege check
```php
<?php
// File: src/php/db/db_login.php (after successful login)

if (password_verify($password, $row['password'])) {
    // Check account approval status
    if ($row['status'] === 'pending') {
        echo json_encode(['status' => 'pending', 'message' => 'Your account is pending approval.']);
        exit;
    }
    
    if ($row['status'] === 'blocked') {
        echo json_encode(['status' => 'blocked', 'message' => 'Your account has been blocked.']);
        exit;
    }
    
    // ===== NEW: Load and verify privileges =====
    try {
        require_once __DIR__ . '/../lib/PrivilegeMiddleware.php';
        session_start();
        $middleware = new PrivilegeMiddleware($pdo_conn, $row['id']);
        
        // Regenerate session ID after privilege verification
        session_regenerate_id(true);
        
        // Store user info AND privilege token
        $_SESSION['user_id'] = $row['id'];
        $_SESSION['username'] = $row['username'];
        $_SESSION['role'] = $row['role'];
        $_SESSION['privileges'] = $middleware->getPrivileges();
        $_SESSION['privilege_token'] = hash('sha256', json_encode($middleware->getPrivileges()) . microtime());
        $_SESSION['login_time'] = time();
        
    } catch (Exception $e) {
        echo json_encode(['status' => 'error', 'message' => 'Authorization error: ' . $e->getMessage()]);
        exit;
    }
    
    // Log successful login
    logActivity($pdo_conn, $row['id'], $row['username'], $row['role'], 'User Login', 
                'Logged in successfully', 'login', $row['username'] . ' logged in', $_SERVER['REMOTE_ADDR']);
    
    echo json_encode(['status' => 'success', 'message' => 'Login successful', 'redirect' => '../pages/home.php']);
    exit;
}
?>
```

#### Step 4: Protect admin pages with privilege check
```php
<?php
// File: src/php/pages/dashboard/user.php (top of file)

require_once __DIR__ . '/../../lib/PrivilegeMiddleware.php';
require_once __DIR__ . '/../../lib/AccessControl.php';

session_start();

try {
    if (!isset($_SESSION['user_id'])) {
        header('Location: ../pages/login.php');
        exit;
    }
    
    $middleware = new PrivilegeMiddleware($pdo_conn, $_SESSION['user_id']);
    $middleware->requireRole('admin');
    AccessControl::requirePermission('manage_users', $middleware);
    
    // If we reach here, user is authorized
    $is_privileged = true;
    
} catch (Exception $e) {
    http_response_code(403);
    die('Access Denied: ' . htmlspecialchars($e->getMessage()));
}
?>
```

---

## 3. FIX SESSION FIXATION VULNERABILITY

### Current Issue (CRITICAL)
Session is regenerated AFTER sensitive data is stored.

### Current Code (WRONG)
```php
// WRONG ORDER
$_SESSION['user_id'] = $row['id'];
session_regenerate_id(true);
```

### Fixed Code
```php
<?php
// File: src/php/db/db_forgot_pass.php (line ~142)

// CORRECT ORDER - Regenerate FIRST
session_regenerate_id(true);

// THEN store sensitive data
$_SESSION['user_id'] = $row['id'];
$_SESSION['temp_username'] = $row['username'];
$_SESSION['otp_verified'] = false;

// Invalidate old session
unset($_SESSION['otp_verified'], $_SESSION['fp_id'], $_SESSION['fp_email'],
      $_SESSION['otp_sent_at'], $_SESSION['otp_expires']);
?>
```

### Add to all session elevation points
```php
<?php
// Security configuration
ini_set('session.cookie_httponly', 1);
ini_set('session.cookie_secure', 1);    // HTTPS only
ini_set('session.use_strict_mode', 1);
ini_set('session.gc_maxlifetime', 1800); // 30 minutes

// Whenever changing privilege level:
session_regenerate_id(true);
// THEN set new session variables
?>
```

---

## 4. REQUIRE ALL 3 SECURITY QUESTIONS WITH RATE LIMITING

### Current Issue (CRITICAL)
Only 2/3 required; unlimited attempts allowed.

### Fix: db_forgot_pass.php
```php
<?php
// File: src/php/db/db_forgot_pass.php (around line 120)

// STEP 3: Verify Security Questions - IMPROVED
if ($action === 'verify_security') {
    if (empty($_SESSION['otp_verified']) || empty($_SESSION['fp_id'])) {
        echo json_encode(['status' => 'error', 'message' => 'Unauthorized. Complete OTP verification first.']);
        exit;
    }
    
    // ===== NEW: Rate limiting for security question attempts =====
    $_SESSION['sec_attempts'] = ($_SESSION['sec_attempts'] ?? 0) + 1;
    if ($_SESSION['sec_attempts'] > 3) {
        unset($_SESSION['fp_id'], $_SESSION['otp_verified'], $_SESSION['otp_expires']);
        echo json_encode([
            'status' => 'error', 
            'message' => 'Too many attempts. Please start the password reset process again.'
        ]);
        exit;
    }
    
    $auth1  = trim($_POST['auth1'] ?? '');
    $auth2  = trim($_POST['auth2'] ?? '');
    $auth3  = trim($_POST['auth3'] ?? '');
    $errors = [];
    
    if ($auth1 === '') $errors['auth1'] = 'Input field is required.';
    if ($auth2 === '') $errors['auth2'] = 'Input field is required.';
    if ($auth3 === '') $errors['auth3'] = 'Input field is required.';
    
    if (!empty($errors)) {
        echo json_encode(['status' => 'error', 'errors' => $errors]);
        exit;
    }
    
    $stmt = $pdo_conn->prepare(
        "SELECT `id`, `username`, `auth1`, `auth2`, `auth3` FROM `signup` WHERE `id` = :id LIMIT 1"
    );
    $stmt->bindValue(':id', $_SESSION['fp_id'], PDO::PARAM_STR);
    $stmt->execute();
    $row = $stmt->fetch(PDO::FETCH_ASSOC);
    
    if (!$row) {
        echo json_encode(['status' => 'error', 'message' => 'User not found.']);
        exit;
    }
    
    $m1 = password_verify($auth1, $row['auth1']);
    $m2 = password_verify($auth2, $row['auth2']);
    $m3 = password_verify($auth3, $row['auth3']);
    
    // ===== CHANGED: Require ALL 3 to match (was >= 2) =====
    if ($m1 && $m2 && $m3) {
        session_regenerate_id(true);
        $_SESSION['user_id'] = $row['id'];
        $_SESSION['temp_username'] = $row['username'];
        unset($_SESSION['otp_verified'], $_SESSION['fp_id'], $_SESSION['fp_email'],
              $_SESSION['otp_sent_at'], $_SESSION['otp_expires'], $_SESSION['sec_attempts']);
        echo json_encode(['status' => 'success', 'message' => 'Authentication successful.']);
        exit;
    }
    
    // All questions must be answered correctly
    echo json_encode([
        'status' => 'error',
        'message' => 'One or more security questions answered incorrectly. Please try again.',
        'attempts_remaining' => 3 - $_SESSION['sec_attempts']
    ]);
    exit;
}
?>
```

---

## 5. ADD OTP BRUTE-FORCE PROTECTION

### Current Issue (CRITICAL)
No rate limiting on OTP attempts.

### Fix: db_forgot_pass.php
```php
<?php
// File: src/php/db/db_forgot_pass.php (around line 96)

if ($action === 'verify_otp') {
    $otpInput = trim($_POST['otp'] ?? '');
    
    if (!isset($_SESSION['fp_otp_hash'], $_SESSION['otp_expires'], $_SESSION['fp_id'])) {
        echo json_encode(['status' => 'error', 'message' => 'Session expired. Please start again.']);
        exit;
    }
    
    // ===== NEW: OTP attempt rate limiting =====
    if (!isset($_SESSION['otp_attempts'])) {
        $_SESSION['otp_attempts'] = 0;
        $_SESSION['otp_attempt_time'] = time();
    }
    
    // Reset attempt counter if 15 minutes have passed
    if (time() - $_SESSION['otp_attempt_time'] > 900) {
        $_SESSION['otp_attempts'] = 0;
        $_SESSION['otp_attempt_time'] = time();
    }
    
    // Lock after 3 failed attempts
    if ($_SESSION['otp_attempts'] >= 3) {
        echo json_encode([
            'status' => 'error',
            'message' => 'Too many failed attempts. OTP has been invalidated. Request a new one.'
        ]);
        unset($_SESSION['fp_otp_hash'], $_SESSION['otp_expires'], $_SESSION['fp_id'], $_SESSION['otp_attempts']);
        exit;
    }
    
    if (time() > $_SESSION['otp_expires']) {
        unset($_SESSION['fp_otp_hash'], $_SESSION['otp_expires'], $_SESSION['otp_attempts']);
        echo json_encode(['status' => 'error', 'message' => 'OTP has expired. Request a new one.']);
        exit;
    }
    
    if ($otpInput === '' || strlen($otpInput) !== 6) {
        $_SESSION['otp_attempts']++;
        echo json_encode([
            'status' => 'error',
            'message' => 'Please enter the 6-digit OTP.',
            'attempts_remaining' => 3 - $_SESSION['otp_attempts']
        ]);
        exit;
    }
    
    if (!password_verify($otpInput, $_SESSION['fp_otp_hash'])) {
        $_SESSION['otp_attempts']++;
        echo json_encode([
            'status' => 'error',
            'message' => 'Invalid OTP. Please try again.',
            'attempts_remaining' => 3 - $_SESSION['otp_attempts']
        ]);
        exit;
    }
    
    // Success - clear attempt counter
    $_SESSION['otp_verified'] = true;
    unset($_SESSION['fp_otp_hash'], $_SESSION['otp_attempts'], $_SESSION['otp_attempt_time']);
    
    $stmt = $pdo_conn->prepare("SELECT `username` FROM `signup` WHERE `id` = :id LIMIT 1");
    $stmt->bindValue(':id', $_SESSION['fp_id'], PDO::PARAM_STR);
    $stmt->execute();
    $uRow = $stmt->fetch(PDO::FETCH_ASSOC);
    
    echo json_encode([
        'status' => 'success',
        'message' => 'OTP verified.',
        'user_id' => $_SESSION['fp_id'],
        'username' => $uRow['username'] ?? ''
    ]);
    exit;
}
?>
```

---

## 6. FIX DATABASE FOREIGN KEY CONSTRAINTS

### Current Issue (HIGH)
activity_logs.user_id is INT but signup.id is VARCHAR.

### Database Migration Script
```sql
-- File: database/migrations/001_fix_foreign_keys.sql

-- Step 1: Add temporary column
ALTER TABLE `activity_logs` ADD COLUMN `user_id_new` VARCHAR(10);

-- Step 2: Copy data
UPDATE `activity_logs` SET `user_id_new` = CAST(`user_id` AS CHAR(10));

-- Step 3: Drop old column
ALTER TABLE `activity_logs` DROP COLUMN `user_id`;

-- Step 4: Rename new column
ALTER TABLE `activity_logs` CHANGE COLUMN `user_id_new` `user_id` VARCHAR(10) NOT NULL;

-- Step 5: Add foreign key constraint
ALTER TABLE `activity_logs` ADD CONSTRAINT `fk_activity_logs_user`
    FOREIGN KEY (`user_id`) REFERENCES `signup`(`id`) ON DELETE CASCADE ON UPDATE CASCADE;

-- Step 6: Add index for performance
ALTER TABLE `activity_logs` ADD INDEX `idx_activity_logs_user_id` (`user_id`);
ALTER TABLE `activity_logs` ADD INDEX `idx_activity_logs_created_at` (`created_at`);

-- Verify other foreign keys
ALTER TABLE `payments` ADD CONSTRAINT `fk_payments_user`
    FOREIGN KEY (`user_id`) REFERENCES `signup`(`id`) ON DELETE CASCADE;

ALTER TABLE `weight_logs` ADD CONSTRAINT `fk_weight_logs_user`
    FOREIGN KEY (`user_id`) REFERENCES `signup`(`id`) ON DELETE CASCADE;

ALTER TABLE `class_enrollments` ADD CONSTRAINT `fk_class_enrollments_user`
    FOREIGN KEY (`user_id`) REFERENCES `signup`(`id`) ON DELETE CASCADE;

ALTER TABLE `class_enrollments` ADD CONSTRAINT `fk_class_enrollments_class`
    FOREIGN KEY (`class_id`) REFERENCES `gym_classes`(`id`) ON DELETE CASCADE;
```

### PHP Migration Executor
```php
<?php
// File: src/php/lib/Database.php - Migration runner

class Migration {
    public static function run($pdo, $sqlFile) {
        $sql = file_get_contents($sqlFile);
        $statements = array_filter(array_map('trim', explode(';', $sql)), fn($s) => !empty($s));
        
        foreach ($statements as $statement) {
            try {
                $pdo->exec($statement);
                echo "✓ Executed: " . substr($statement, 0, 50) . "...\n";
            } catch (PDOException $e) {
                echo "✗ Error: " . $e->getMessage() . "\n";
                throw $e;
            }
        }
    }
}

// Usage:
// Migration::run($pdo_conn, __DIR__ . '/../../database/migrations/001_fix_foreign_keys.sql');
?>
```

---

## 7. IMPLEMENT AUDIT TRAIL FOR PRIVILEGE CHANGES

### Create Audit Table
```sql
CREATE TABLE `privilege_audit` (
    `id` INT AUTO_INCREMENT PRIMARY KEY,
    `admin_id` VARCHAR(10) NOT NULL,
    `changed_by` VARCHAR(10) NOT NULL,
    `action` ENUM('grant', 'revoke') NOT NULL,
    `privilege` VARCHAR(50) NOT NULL,
    `before_value` TINYINT(1),
    `after_value` TINYINT(1),
    `changed_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    `ip_address` VARCHAR(45),
    `reason` TEXT,
    KEY (`admin_id`),
    KEY (`changed_by`),
    KEY (`changed_at`),
    FOREIGN KEY (`admin_id`) REFERENCES `signup`(`id`) ON DELETE CASCADE,
    FOREIGN KEY (`changed_by`) REFERENCES `signup`(`id`) ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
```

### Logging Function
```php
<?php
// File: src/php/lib/AuditLog.php

class PrivilegeAuditLog {
    public static function logChange($pdo, $adminId, $changedBy, $privilege, $beforeValue, $afterValue, $reason = null) {
        $stmt = $pdo->prepare(
            "INSERT INTO `privilege_audit` 
            (admin_id, changed_by, action, privilege, before_value, after_value, ip_address, reason)
            VALUES (:admin_id, :changed_by, :action, :privilege, :before, :after, :ip, :reason)"
        );
        
        $action = $afterValue > $beforeValue ? 'grant' : 'revoke';
        
        $stmt->execute([
            ':admin_id' => $adminId,
            ':changed_by' => $changedBy,
            ':action' => $action,
            ':privilege' => $privilege,
            ':before' => $beforeValue,
            ':after' => $afterValue,
            ':ip' => $_SERVER['REMOTE_ADDR'] ?? null,
            ':reason' => $reason
        ]);
    }
}
?>
```

### Usage When Changing Privileges
```php
<?php
// When updating admin privileges
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['update_privilege'])) {
    $adminId = htmlspecialchars($_POST['admin_id']);
    $privilege = htmlspecialchars($_POST['privilege']); // e.g., 'can_manage_users'
    $newValue = intval($_POST['value']);
    
    // Get old value
    $stmt = $pdo->prepare("SELECT `{$privilege}` FROM `admin_privileges` WHERE admin_id = :id");
    $stmt->execute([':id' => $adminId]);
    $oldValue = $stmt->fetchColumn();
    
    // Update
    $stmt = $pdo->prepare("UPDATE `admin_privileges` SET `{$privilege}` = :value WHERE admin_id = :id");
    $stmt->execute([':value' => $newValue, ':id' => $adminId]);
    
    // Log the change
    PrivilegeAuditLog::logChange(
        $pdo,
        $adminId,
        $_SESSION['user_id'],
        $privilege,
        $oldValue,
        $newValue,
        $_POST['reason'] ?? null
    );
}
?>
```

---

## 8. ADD CSRF PROTECTION TO ALL FORMS

### Create CSRF Token Generator
```php
<?php
// File: src/php/lib/CsrfToken.php

class CsrfToken {
    const SESSION_KEY = 'csrf_token';
    const FORM_FIELD_NAME = 'csrf_token';
    
    public static function generate() {
        if (empty($_SESSION[self::SESSION_KEY])) {
            $_SESSION[self::SESSION_KEY] = bin2hex(random_bytes(32));
        }
        return $_SESSION[self::SESSION_KEY];
    }
    
    public static function getField() {
        return '<input type="hidden" name="' . self::FORM_FIELD_NAME . '" value="' . htmlspecialchars(self::generate()) . '">';
    }
    
    public static function validate($token) {
        if (empty($_SESSION[self::SESSION_KEY])) {
            return false;
        }
        return hash_equals($_SESSION[self::SESSION_KEY], $token ?? '');
    }
}
?>
```

### Add to Forms
```php
<?php
// In form files like form_register.php, form_login.php
?>
<form action="../db/db_register.php" method="POST">
    <?php require_once __DIR__ . '/../../lib/CsrfToken.php'; ?>
    <?php echo CsrfToken::getField(); ?>
    
    <!-- rest of form -->
</form>
```

### Validate in Backend
```php
<?php
// In db_*.php files at the start

require_once __DIR__ . '/../lib/CsrfToken.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $token = $_POST['csrf_token'] ?? '';
    
    if (!CsrfToken::validate($token)) {
        http_response_code(403);
        die('CSRF token validation failed');
    }
    
    // Process form...
}
?>
```

---

## 9. IMPLEMENT DATABASE-LEVEL RATE LIMITING

### Create Rate Limit Table
```sql
CREATE TABLE `login_attempts` (
    `id` INT AUTO_INCREMENT PRIMARY KEY,
    `ip_address` VARCHAR(45) NOT NULL,
    `username` VARCHAR(100),
    `attempt_time` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    `success` BOOLEAN DEFAULT 0,
    `user_agent` TEXT,
    INDEX (`ip_address`, `attempt_time`),
    INDEX (`username`, `attempt_time`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
```

### Rate Limit Checker Function
```php
<?php
// File: src/php/lib/RateLimit.php

class RateLimit {
    const MAX_ATTEMPTS = 5;
    const WINDOW_SECONDS = 900; // 15 minutes
    
    public static function checkLoginAttempt($pdo, $ipAddress, $username = null) {
        $cutoffTime = date('Y-m-d H:i:s', time() - self::WINDOW_SECONDS);
        
        // Count failed attempts in time window
        $stmt = $pdo->prepare(
            "SELECT COUNT(*) FROM login_attempts 
             WHERE ip_address = :ip AND success = 0 AND attempt_time > :cutoff"
        );
        $stmt->execute([':ip' => $ipAddress, ':cutoff' => $cutoffTime]);
        $failedCount = $stmt->fetchColumn();
        
        return $failedCount < self::MAX_ATTEMPTS;
    }
    
    public static function logAttempt($pdo, $ipAddress, $username, $success = false) {
        $stmt = $pdo->prepare(
            "INSERT INTO login_attempts (ip_address, username, success, user_agent)
             VALUES (:ip, :username, :success, :user_agent)"
        );
        
        $stmt->execute([
            ':ip' => $ipAddress,
            ':username' => $username,
            ':success' => $success ? 1 : 0,
            ':user_agent' => $_SERVER['HTTP_USER_AGENT'] ?? null
        ]);
    }
    
    public static function cleanup($pdo) {
        $cutoffTime = date('Y-m-d H:i:s', time() - (86400 * 30)); // 30 days
        $stmt = $pdo->prepare("DELETE FROM login_attempts WHERE attempt_time < :cutoff");
        $stmt->execute([':cutoff' => $cutoffTime]);
    }
}
?>
```

### Use in Login
```php
<?php
// In db_login.php

require_once __DIR__ . '/../lib/RateLimit.php';

$ipAddress = $_SERVER['REMOTE_ADDR'];
$username = trim($_POST['username']);

// Check rate limit BEFORE checking credentials
if (!RateLimit::checkLoginAttempt($pdo_conn, $ipAddress, $username)) {
    echo json_encode([
        'status' => 'locked',
        'message' => 'Too many login attempts. Please try again in 15 minutes.'
    ]);
    exit;
}

// Try to authenticate...
$authenticated = false;
// ... authentication logic ...

// Log the attempt
RateLimit::logAttempt($pdo_conn, $ipAddress, $username, $authenticated);

// Cleanup old attempts (run periodically)
RateLimit::cleanup($pdo_conn);
?>
```

---

## Implementation Priority

1. **Immediate (Today):** Issues #1, #3, #6
2. **This Week:** Issues #2, #4, #5, #9
3. **Next Week:** Issues #7, #8

---

## Testing Checklist

- [ ] Email credentials moved to .env
- [ ] Admin privilege checks working server-side
- [ ] Session fixation fixed
- [ ] 3/3 security questions required
- [ ] OTP rate limiting prevents brute-force
- [ ] Foreign key constraints in place
- [ ] CSRF tokens on all forms
- [ ] Database rate limiting functional
- [ ] Privilege audit log recording changes
- [ ] All tests passing

---

**Next Review:** After implementing all critical fixes
