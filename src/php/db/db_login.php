<?php
// SECURITY CONFIGURATIONS for session cookies
ini_set('session.cookie_httponly', 1);  // Prevent JavaScript from accessing session cookies (XSS protection)
ini_set('session.cookie_secure', (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') ? 1 : 0); // Secure cookies on HTTPS; keep local HTTP development functional
ini_set('session.use_strict_mode', 1);  // Reject uninitialized session IDs (session fixation protection)
session_start();                                       // Start secure session to track user login state
header('Content-Type: application/json');      // Tell browser we're sending JSON data back

require_once __DIR__ . '/../lib/PrivilegeMiddleware.php';
require_once __DIR__ . '/../lib/AccessControl.php';
require_once __DIR__ . '/../lib/RateLimit.php';
require_once __DIR__ . '/../lib/CsrfToken.php';

function resetExpiredLockout() {
    if (!isset($_SESSION['lock_until'])) {
        if (!isset($_SESSION['login_attempts'])) {
            $_SESSION['login_attempts'] = 0;
        }
        $_SESSION['lock_until'] = 0;
        return;
    }

    $lockUntil = (int) ($_SESSION['lock_until'] ?? 0);
    if ($lockUntil > 0 && time() >= $lockUntil) {
        // Expire only the timer; consecutive failures continue to the next tier.
        $_SESSION['lock_until'] = 0;
    }
}

try {
    // Check lockout status due to failed attempt
    if ($_SERVER["REQUEST_METHOD"] === "GET" && isset($_GET['check_lockout'])) {
        // Step 1: Initialize security counters if they don't exist yet
        // These track how many times user failed to login and when they're locked until
        if (!isset($_SESSION['login_attempts'])) $_SESSION['login_attempts'] = 0;           // Start with 0 failed attempts
        if (!isset($_SESSION['lock_until'])) $_SESSION['lock_until'] = 0;                   // Start with no lockout time
        resetExpiredLockout();                                                                // Clear stale lockout data once the timer expires
        // Get current time and lockout information
        $current_time = time();                                                             // Get current Unix timestamp
        $lock_until = $_SESSION['lock_until'];                                              // Get the timestamp when lockout should end
        $attempts = $_SESSION['login_attempts'];                                            // Get how many times user has failed to login
        // Step 3: Determine if user is currently locked out
        if ($current_time < $lock_until) {                                                  // If current time is before lockout end time
            // Calculate how much time is left
            $remaining = $lock_until - $current_time;                                       // Seconds remaining in lockout
            // Send lockout information to the browser
            echo json_encode([
                'status' => 'locked',                                                      // Account is locked
                'message' => "Too many attempts. Try again in {$remaining} seconds.",  
                'remaining' => $remaining,                                                 // Seconds left in lockout
                'attempts' => $attempts,                                                   // Total failed attempts
                'show_reset' => ($attempts >= 2)                                          // Show "Forgot Password" link?
            ]);
        } else {
            // USER IS NOT LOCKED: They can try to login
            echo json_encode([
                'status' => 'unlocked',                                         // Account is not locked
                'message' => 'Login form is available',   
                'remaining' => 0,                                              // No time remaining in lockout
                'attempts' => $attempts,                                       // Total failed attempts (for reference)
                'show_reset' => ($attempts >= 2)                               // Show "Forgot Password" after two failures
            ]);
        }
        exit;  // Stop processing
    }

    // Check the session status if currently login
    if ($_SERVER["REQUEST_METHOD"] === "GET" && isset($_GET['check_session'])) {
        // This ensures browsers don't cache login status, preventing security issues
        header('Cache-Control: no-cache, no-store, must-revalidate');   // Modern browsers
        header('Pragma: no-cache');                                     // Older browsers
        header('Expires: 0');                                           // Proxy servers
        // Check if user has a valid login session
        if (!isset($_SESSION['username'])) {
            // User is not logged in or session expired
            echo json_encode([
                'status' => 'unauthorized',                                     // Not logged in
                'message' => 'Session expired or invalid'                       // Explanation for user
            ]);
        } else {
            // User is logged in
            echo json_encode([
                'status' => 'authorized',                                       // Successfully logged in
                'username' => $_SESSION['username']                             // Return their username
            ]);
        }
        exit;  // Stop processing
    }

    // Lockout Preservation
    // If the user is successfully login then logout the login_session start back the lockout into 0
    if ($_SERVER["REQUEST_METHOD"] === "GET" && isset($_GET['logout'])) {
        // Log the logout before destroying the session
        if (isset($_SESSION['user_id']) && isset($_SESSION['username'])) {
            require_once __DIR__ . '/db_connection.php';
            require_once __DIR__ . '/db_activity_log.php';
            logActivity(
                $pdo_conn,
                $_SESSION['user_id'],
                $_SESSION['username'],
                $_SESSION['user_role'] ?? 'user',
                'User Logout',
                'Logged out',
                'logout',
                $_SESSION['username'] . ' logged out'
            );
            $pdo_conn = null;
        }

        // Clear all session data on logout.
        $_SESSION = [];
        // Regenerate session ID to prevent fixation and invalidate old session
        session_regenerate_id(true);                         // Create new session ID, destroy old one (security)
        // Clear browser cache headers
        header('Cache-Control: no-cache, no-store, must-revalidate');   // Don't cache this page
        header('Pragma: no-cache');                                     // For older browsers
        header('Expires: 0');                                           // Expire immediately
        // Redirect to login page
        header('Location: ../pages/login.php');                         // Send user back to login page
        exit;                                                                   // Stop processing here
    }

    // Process Login Attempt
    if ($_SERVER["REQUEST_METHOD"] == "POST") {
        require_once __DIR__ . '/db_connection.php';
        if (!CsrfToken::validate($_POST['csrf_token'] ?? '')) {
            http_response_code(403);
            echo json_encode(['status' => 'error', 'message' => 'Invalid request token. Refresh the page and try again.']);
            exit;
        }
        // Regenerate CSRF token after each POST so retries always get a fresh token
        CsrfToken::regenerate();
        $newCsrfToken = CsrfToken::generate();
        // Initialize security counters
        if (!isset($_SESSION['login_attempts'])) $_SESSION['login_attempts'] = 0;
        if (!isset($_SESSION['lock_until'])) $_SESSION['lock_until'] = 0;
        resetExpiredLockout();
        // Apply the progressive lockout before checking credentials.
        if (time() < $_SESSION['lock_until']) {
            $remaining = $_SESSION['lock_until'] - time();
            $attempts = $_SESSION['login_attempts'];
            $show_reset = ($attempts >= 2);
            echo json_encode([
                'status' => 'locked',
                'message' => "Too many attempts. Try again in {$remaining} seconds.",
                'remaining' => $remaining,
                'show_reset' => $show_reset,
                'csrf_token' => $newCsrfToken
            ]);
            exit;
        }
        // Validate required input fields
        $required_fields = ['username', 'password'];
        $missing = [];
        foreach ($required_fields as $field) {
            if (!isset($_POST[$field]) || trim($_POST[$field]) === '') {
                $missing[] = $field;
            }
        }
        if (!empty($missing)) {
            // Return validation error without counting as a failed attempt
            // (JS already blocks empty submissions; this handles direct POST abuse)
            echo json_encode(['status' => 'error', 'message' => 'Invalid username or password', 'show_reset' => ($_SESSION['login_attempts'] >= 2), 'csrf_token' => $newCsrfToken]);
            exit;
        }
        // Sanitize input data
        $username = trim($_POST['username']);
        $password = trim($_POST['password']);
        if (strlen($username) > 100 || strlen($password) > 4096) {
            $_SESSION['login_attempts']++;
            $r = failedLoginResponse();
            $r['csrf_token'] = $newCsrfToken;
            echo json_encode($r);
            exit;
        }
        // First check pending_registrations — users awaiting admin approval
        $pending_sql = "SELECT `username`, `password` FROM `pending_registrations` WHERE BINARY username = :username LIMIT 1";
        $pending_stmt = $pdo_conn->prepare($pending_sql);
        $pending_stmt->bindValue(':username', $username, PDO::PARAM_STR);
        $pending_stmt->execute();
        if ($pending_stmt->rowCount() > 0) {
            $pending_row = $pending_stmt->fetch(PDO::FETCH_ASSOC);
            if (password_verify($password, $pending_row['password'])) {
                // Correct credentials but still awaiting admin approval
                echo json_encode(['status' => 'pending', 'message' => 'Your account is pending approval.', 'csrf_token' => $newCsrfToken]);
                exit;
            } else {
                // Wrong password for a pending account — count as failed attempt
                $_SESSION['login_attempts']++;
                $r = failedLoginResponse('password');
                $r['csrf_token'] = $newCsrfToken;
                echo json_encode($r);
                exit;
            }
        }

        // Query database for user credentials (secure prepared statement)
        // role, status, is_deleted columns added — role for RBAC, status to block pending/rejected accounts, is_deleted to detect archived users
        $sql = "SELECT `id`, `username`, `password`, `role`, `status`, `force_setup`, `is_deleted` FROM `signup` WHERE BINARY username = :username LIMIT 1";
        $stmt = $pdo_conn->prepare($sql);
        $stmt->bindValue(':username', $username, PDO::PARAM_STR);
        $stmt->execute();
        // Process authentication results
        $response = [];
        if ($stmt->rowCount() > 0) {
            $row = $stmt->fetch(PDO::FETCH_ASSOC);
            // Check if user has been deleted/archived — do not reveal password details
            if (!empty($row['is_deleted'])) {
                $_SESSION['login_attempts']++;
                RateLimit::logAttempt($pdo_conn, $_SERVER['REMOTE_ADDR'], $username, false);
                echo json_encode([
                    'status' => 'error',
                    'message' => 'No account found with that username.',
                    'show_reset' => ($_SESSION['login_attempts'] >= 2),
                    'csrf_token' => $newCsrfToken
                ]);
                exit;
            }
            if (password_verify($password, $row['password'])) {
                // Check account approval status before allowing login
                if ($row['status'] === 'pending') {
                    // Account registered but not yet approved by admin
                    echo json_encode(['status' => 'pending', 'message' => 'Your account is pending approval.', 'csrf_token' => $newCsrfToken]);
                    exit;
                }
                if ($row['status'] === 'rejected') {
                    // Account was reviewed and denied by admin
                    echo json_encode(['status' => 'rejected', 'message' => 'Your account has been rejected. Please contact support.', 'csrf_token' => $newCsrfToken]);
                    exit;
                }
                if ($row['status'] === 'blocked') {
                    $message = $row['role'] === 'super_admin'
                        ? 'Your account has been suspended because a new Super Admin has been assigned.'
                        : 'Your account has been blocked. Please contact support.';
                    echo json_encode(['status' => 'rejected', 'message' => $message, 'csrf_token' => $newCsrfToken]);
                    exit;
                }
                
                // Load privileges — required for admins, optional for regular users
                $privileges = [];
                try {
                    $middleware = new PrivilegeMiddleware($pdo_conn, $row['id']);
                    $privileges = $middleware->getPrivileges();
                } catch (Exception $privException) {
                    // For admin/super_admin, a privilege load failure is a hard block
                    if (in_array($row['role'], ['admin', 'super_admin'], true)) {
                        error_log('Privilege check failed for admin ' . $row['id'] . ': ' . $privException->getMessage());
                        echo json_encode(['status' => 'error', 'message' => 'Unable to process the login request. Please try again.']);
                        exit;
                    }
                    // For regular users, log the warning but allow login to proceed
                    error_log('Privilege load warning for user ' . $row['id'] . ': ' . $privException->getMessage());
                }
                
                // Valid credentials - create secure session
                // CRITICAL FIX: Regenerate session ID BEFORE setting sensitive data
                session_regenerate_id(true);
                $_SESSION['user_id'] = $row['id'];
                $_SESSION['username'] = $row['username'];
                $_SESSION['user_role'] = $row['role'] ?? 'user'; // store role in session for RBAC checks across all pages
                $_SESSION['privileges'] = $privileges ?? [];
                $_SESSION['login_attempts'] = 0;
                $_SESSION['lock_until'] = 0;
                $_SESSION['login_time'] = time();
                
                // Log the successful login to activity_logs
                require_once __DIR__ . '/db_activity_log.php';
                logActivity(
                    $pdo_conn,
                    $row['id'],
                    $row['username'],
                    $row['role'] ?? 'user',
                    'User Login',
                    'Logged in successfully',
                    'login',
                    $row['username'] . ' logged in from ' . ($_SERVER['HTTP_USER_AGENT'] ?? 'unknown agent')
                );
                
                // Log successful attempt for rate limiting and clear prior failed attempts for this user/IP pair
                RateLimit::logAttempt($pdo_conn, $_SERVER['REMOTE_ADDR'] ?? '0.0.0.0', $username, true);
                RateLimit::resetUserAttempts($pdo_conn, $_SERVER['REMOTE_ADDR'] ?? '0.0.0.0', $username);

                $response = [
                    'status' => 'success',
                    'message' => 'Login successful',
                    'user_id' => $row['id'],
                    'setup_required' => (bool) ((int) ($row['force_setup'] ?? 0))
                ];
            } else {
                // Invalid password - increment attempts and apply security measures
                $_SESSION['login_attempts']++;
                RateLimit::logAttempt($pdo_conn, $_SERVER['REMOTE_ADDR'], $username, false);
                require_once __DIR__ . '/db_activity_log.php';
                logActivity($pdo_conn, 0, $username, 'unknown',
                    'Failed Login', 'Invalid password attempt',
                    'login', 'Failed login attempt for username: ' . $username);
                $response = failedLoginResponse('password');
                $response['csrf_token'] = $newCsrfToken;
            }
        } else {
            // Invalid username - increment attempts and apply security measures
            $_SESSION['login_attempts']++;
            RateLimit::logAttempt($pdo_conn, $_SERVER['REMOTE_ADDR'], $username, false);
            require_once __DIR__ . '/db_activity_log.php';
            logActivity($pdo_conn, 0, $username, 'unknown',
                'Failed Login', 'Username not found',
                'login', 'Failed login attempt — username not found: ' . $username);
            $response = failedLoginResponse('username');
            $response['csrf_token'] = $newCsrfToken;
        }
        echo json_encode($response);
    }
} catch (Exception $e) {
    error_log('Login error: ' . $e->getMessage());
    echo json_encode(['status' => 'error', 'message' => 'Unable to process the login request. Please try again.']);
} finally {
    // Only null the connection if it was actually created (POST path)
    if (isset($pdo_conn)) {
        $pdo_conn = null;
    }
}

// Using this function for the progressive lockout
function failedLoginResponse($invalid_field = null)
{
    $attempts = $_SESSION['login_attempts'];
    // Show "Forgot Password" link after two wrong attempts.
    $show_reset = ($attempts >= 2);
    // Progressive lockout: attempts 1-2 show reset help, then 15s/30s/60s.
    if ($attempts >= 9) {
        $_SESSION['lock_until'] = time() + 60;
        return [
            'status' => 'locked',
            'message' => 'Locked for 60 seconds',
            'remaining' => 60,
            'show_reset' => $show_reset
        ];
    } elseif ($attempts >= 6) {
        $_SESSION['lock_until'] = time() + 30;
        return [
            'status' => 'locked',
            'message' => 'Locked for 30 seconds',
            'remaining' => 30,
            'show_reset' => $show_reset
        ];
    } elseif ($attempts >= 3) {
        $_SESSION['lock_until'] = time() + 15;
        return [
            'status' => 'locked',
            'message' => 'Locked for 15 seconds',
            'remaining' => 15,
            'show_reset' => $show_reset
        ];
    }
    // Do not reveal whether a username exists.
    $message = 'Invalid username or password';
    return [
        'status' => 'error',
        'message' => $message,
        'show_reset' => $show_reset
    ];
}
?>
