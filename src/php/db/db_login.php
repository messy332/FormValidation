<?php
/**
 * COMPREHENSIVE LOGIN SYSTEM
 * 
 * Purpose: Handles all login-related operations with security features
 * 
 * ENDPOINTS:
 * 1. GET ?check_lockout=1    - Check if account is locked due to failed attempts
 * 2. GET ?check_session=1    - Verify if user is currently logged in
 * 3. GET ?logout=1           - Logout with lockout state preservation
 * 4. POST (no parameters)    - Process login attempt
 * 
 * SECURITY FEATURES:
 * - Progressive lockout system (15s, 30s, 60s)
 * - Session security configurations
 * - Password verification with hashing
 * - Brute force attack prevention
 * - Session regeneration on successful login
 */

// SECURITY CONFIGURATIONS for session cookies
ini_set('session.cookie_httponly', 1);  // Prevent JavaScript from accessing session cookies (XSS protection)
ini_set('session.cookie_secure', 1);    // Only send cookies over HTTPS connections (man-in-middle protection)
ini_set('session.use_strict_mode', 1);  // Reject uninitialized session IDs (session fixation protection)

session_start();                         // Start secure session to track user login state
header('Content-Type: application/json'); // Tell browser we're sending JSON data back

try {
    // ==========================================
    // ENDPOINT 1: CHECK LOCKOUT STATUS
    // ==========================================
    // Purpose: Check if user is currently locked out due to failed login attempts
    // Usage: GET request with ?check_lockout=1 parameter
    // Returns: JSON with lockout status, remaining time, and reset link visibility
    
    if ($_SERVER["REQUEST_METHOD"] === "GET" && isset($_GET['check_lockout'])) {
        
        // Step 1: Initialize security counters if they don't exist yet
        // These track how many times user failed to login and when they're locked until
        if (!isset($_SESSION['login_attempts'])) $_SESSION['login_attempts'] = 0;  // Start with 0 failed attempts
        if (!isset($_SESSION['lock_until'])) $_SESSION['lock_until'] = 0;          // Start with no lockout time

        // Step 2: Get current time and lockout information
        $current_time = time();                    // Get current Unix timestamp (seconds since Jan 1, 1970)
        $lock_until = $_SESSION['lock_until'];     // Get the timestamp when lockout should end
        $attempts = $_SESSION['login_attempts'];   // Get how many times user has failed to login

        // Step 3: Determine if user is currently locked out
        if ($current_time < $lock_until) {         // If current time is before lockout end time
            // USER IS LOCKED: Calculate how much time is left
            $remaining = $lock_until - $current_time;  // Seconds remaining in lockout
            
            // Send lockout information to the browser
            echo json_encode([
                'status' => 'locked',                                                    // Account is locked
                'message' => "Too many attempts. Try again in {$remaining} seconds.",   // User-friendly message
                'remaining' => $remaining,                                               // Seconds left in lockout
                'attempts' => $attempts,                                                 // Total failed attempts
                'show_reset' => ($attempts >= 2)                                        // Show "Forgot Password" link?
            ]);
        } else {
            // USER IS NOT LOCKED: They can try to login
            echo json_encode([
                'status' => 'unlocked',                    // Account is not locked
                'message' => 'Login form is available',    // User-friendly message
                'remaining' => 0,                          // No time remaining in lockout
                'attempts' => $attempts,                   // Total failed attempts (for reference)
                'show_reset' => ($attempts >= 2)          // Show "Forgot Password" if they've failed before
            ]);
        }
        exit;  // Stop processing - we've sent our response
    }

    // ==========================================
    // ENDPOINT 2: CHECK SESSION STATUS
    // ==========================================
    // Purpose: Verify if user is currently logged in (session validation)
    // Usage: GET request with ?check_session=1 parameter
    // Returns: JSON with authorization status and username if logged in
    
    if ($_SERVER["REQUEST_METHOD"] === "GET" && isset($_GET['check_session'])) {
        
        // Step 1: Prevent caching of session status (security measure)
        // This ensures browsers don't cache login status, preventing security issues
        header('Cache-Control: no-cache, no-store, must-revalidate');  // Modern browsers
        header('Pragma: no-cache');                                     // Older browsers
        header('Expires: 0');                                           // Proxy servers

        // Step 2: Check if user has a valid login session
        if (!isset($_SESSION['username'])) {
            // NO VALID SESSION: User is not logged in or session expired
            echo json_encode([
                'status' => 'unauthorized',              // Not logged in
                'message' => 'Session expired or invalid' // Explanation for user
            ]);
        } else {
            // VALID SESSION: User is logged in
            echo json_encode([
                'status' => 'authorized',                 // Successfully logged in
                'username' => $_SESSION['username']       // Return their username
            ]);
        }
        exit;  // Stop processing - we've sent our response
    }

    // ==========================================
    // ENDPOINT 3: SMART LOGOUT WITH LOCKOUT PRESERVATION
    // ==========================================
    // Purpose: Logout user while preserving login attempt counters for security
    // Usage: GET request with ?logout=1 parameter
    // Feature: Maintains lockout state to prevent abuse after logout
    
    if ($_SERVER["REQUEST_METHOD"] === "GET" && isset($_GET['logout'])) {
        // Step 1: Preserve lockout state before clearing user session
        $login_attempts = $_SESSION['login_attempts'] ?? 0;  // Save current failed attempt count (or 0 if none)
        $lock_until = $_SESSION['lock_until'] ?? 0;          // Save current lockout end time (or 0 if none)

        // Step 2: Clear user session but preserve lockout state
        $_SESSION = [];                                      // Wipe out ALL session data (logout the user)

        // Step 3: Restore lockout state if it exists
        if ($login_attempts > 0 || $lock_until > 0) {       // If there were previous failed attempts or lockout
            $_SESSION['login_attempts'] = $login_attempts;   // Put back the failed attempt count
            $_SESSION['lock_until'] = $lock_until;           // Put back the lockout end time
        }

        // Step 4: Regenerate session ID to prevent fixation and invalidate old session
        session_regenerate_id(true);                        // Create new session ID, destroy old one (security)

        // Step 5: Clear browser cache headers
        header('Cache-Control: no-cache, no-store, must-revalidate'); // Don't cache this page
        header('Pragma: no-cache');                         // For older browsers
        header('Expires: 0');                               // Expire immediately

        // Step 6: Redirect to login page
        header('Location: ../pages/login.php');             // Send user back to login page
        exit;                                               // Stop processing here
    }

    // ==========================================
    // ENDPOINT 4: PROCESS LOGIN ATTEMPT
    // ==========================================
    // Purpose: Authenticate user credentials with security measures
    // Usage: POST request with username and password
    // Features: Progressive lockout, password verification, session management
    
    if ($_SERVER["REQUEST_METHOD"] == "POST") {
        require_once __DIR__ . '/../db/db_connection.php';

        // STEP 1: Initialize security counters
        if (!isset($_SESSION['login_attempts'])) $_SESSION['login_attempts'] = 0;
        if (!isset($_SESSION['lock_until'])) $_SESSION['lock_until'] = 0;

        // STEP 2: Check if account is currently locked
        if (time() < $_SESSION['lock_until']) {
            $remaining = $_SESSION['lock_until'] - time();
            $attempts = $_SESSION['login_attempts'];
            $show_reset = ($attempts >= 2);
            echo json_encode([
                'status' => 'locked',
                'message' => "Too many attempts. Try again in {$remaining} seconds.",
                'remaining' => $remaining,
                'show_reset' => $show_reset
            ]);
            exit;
        }

        // STEP 3: Validate required input fields
        $required_fields = ['username', 'password'];
        $missing = [];
        foreach ($required_fields as $field) {
            if (!isset($_POST[$field]) || trim($_POST[$field]) === '') {
                $missing[] = $field;
            }
        }
        if (!empty($missing)) {
            // Count as failed attempt even when fields are empty
            $_SESSION['login_attempts']++;

            // Use the same failedLoginResponse function to handle lockouts
            $response = failedLoginResponse();
            echo json_encode($response);
            exit;
        }

        // STEP 4: Sanitize input data
        $username = trim($_POST['username']);
        $password = trim($_POST['password']);

        // STEP 5: Query database for user credentials (secure prepared statement)
        $sql = "SELECT `id`, `username`, `password` FROM `signup` WHERE username = :username LIMIT 1";
        $stmt = $pdo_conn->prepare($sql);
        $stmt->bindValue(':username', $username, PDO::PARAM_STR);
        $stmt->execute();

        // STEP 6: Process authentication results
        $response = [];
        if ($stmt->rowCount() > 0) {
            $row = $stmt->fetch(PDO::FETCH_ASSOC);
            if (password_verify($password, $row['password'])) {
                // SUCCESS: Valid credentials - create secure session
                session_regenerate_id(true);
                $_SESSION['user_id'] = $row['id'];
                $_SESSION['username'] = $row['username'];
                $_SESSION['login_attempts'] = 0;
                $_SESSION['lock_until'] = 0;
                $response = ['status' => 'success', 'message' => 'Login successful', 'user_id' => $row['id']];
            } else {
                // FAILURE: Invalid password - increment attempts and apply security measures
                $_SESSION['login_attempts']++;
                $response = failedLoginResponse('password');
            }
        } else {
            // FAILURE: Invalid username - increment attempts and apply security measures
            $_SESSION['login_attempts']++;
            $response = failedLoginResponse('username');
        }
        echo json_encode($response);
    }
} catch (Exception $e) {
    echo json_encode(['status' => 'error', 'message' => $e->getMessage()]);
} finally {
    $pdo_conn = null;
}

/**
 * PROGRESSIVE LOCKOUT SYSTEM
 * 
 * Purpose: Implements escalating security measures based on failed login attempts
 * 
 * LOCKOUT SCHEDULE:
 * - 3-5 attempts: 15 second lockout
 * - 6-8 attempts: 30 second lockout  
 * - 9+ attempts: 60 second lockout
 * 
 * FEATURES:
 * - Shows "Forgot Password" link after 2 attempts
 * - Provides specific error messages for better UX
 * - Prevents brute force attacks
 */
function failedLoginResponse($invalid_field = null)
{
    $attempts = $_SESSION['login_attempts'];

    // Show "Forgot Password" link after 2 wrong attempts (user assistance)
    $show_reset = ($attempts >= 2);

    // PROGRESSIVE LOCKOUT IMPLEMENTATION:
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

    // Less than 3 attempts - return specific error message
    $message = 'Invalid username or password';
    if ($invalid_field === 'username') {
        $message = 'Invalid username';
    } elseif ($invalid_field === 'password') {
        $message = 'Invalid password';
    }

    return [
        'status' => 'error',
        'message' => $message,
        'show_reset' => $show_reset
    ];
}
