<?php
/**
 * Activity Log Helper
 * Include this file when need to insert an activity log entry.
 * Requires $pdo_conn to already be available.
 *
 * Usage:
 *   require_once __DIR__ . '/db_activity_log.php';
 *   logActivity($pdo_conn, $user_id, $username, $user_role, $action, $description, $action_type, $action_description);
 */

// Detect browser from User-Agent string
function detectBrowser($ua) {
    if (!$ua) return 'Unknown';
    if (strpos($ua, 'Edg')     !== false) return 'Edge';
    if (strpos($ua, 'OPR')     !== false) return 'Opera';
    if (strpos($ua, 'Chrome')  !== false) return 'Chrome';
    if (strpos($ua, 'Firefox') !== false) return 'Firefox';
    if (strpos($ua, 'Safari')  !== false) return 'Safari';
    return 'Other';
}

// Detect device type from User-Agent string
function detectDevice($ua) {
    if (!$ua) return 'Unknown';
    if (preg_match('/Mobile|Android|iPhone|iPod/i', $ua)) return 'Mobile';
    if (preg_match('/Tablet|iPad/i', $ua))                 return 'Tablet';
    return 'Desktop';
}

// Detect operating system from User-Agent string
function detectOS($ua) {
    if (!$ua) return 'Unknown';
    if (strpos($ua, 'Windows NT') !== false) return 'Windows';
    if (strpos($ua, 'Mac OS X')   !== false) return 'macOS';
    if (strpos($ua, 'Android')    !== false) return 'Android';
    if (strpos($ua, 'iPhone')     !== false) return 'iOS';
    if (strpos($ua, 'Linux')      !== false) return 'Linux';
    return 'Other';
}

// Get the real client IP address
function getClientIP() {
    foreach (['HTTP_CLIENT_IP', 'HTTP_X_FORWARDED_FOR', 'REMOTE_ADDR'] as $key) {
        if (!empty($_SERVER[$key])) {
            $ip = trim(explode(',', $_SERVER[$key])[0]);
            if (filter_var($ip, FILTER_VALIDATE_IP)) {
                return $ip === '::1' ? '127.0.0.1' : $ip;
            }
        }
    }
    return '0.0.0.0';
}

/**
 * Insert a record into activity_logs.
 *
 * @param PDO    $pdo              Active PDO connection
 * @param mixed  $user_id          ID of the user performing the action
 * @param string $username         Username
 * @param string $user_role        Role: user / admin / super_admin
 * @param string $action           Short action label e.g. "User Login"
 * @param string $description      Short description e.g. "Logged in successfully"
 * @param string $action_type      Category: login / logout / register / update / delete / approve / reject
 * @param string $action_description  Full detail text
 * @param string|null $reason      Optional reason provided by the actor (e.g. for block/unblock/delete)
 */
function logActivity($pdo, $user_id, $username, $user_role, $action, $description, $action_type, $action_description, $reason = null) {
    $ua = $_SERVER['HTTP_USER_AGENT'] ?? '';
    try {
        // Avoid MySQL DDL here: ALTER TABLE implicitly commits active transactions.
        $reasonColumn = $pdo->query("SHOW COLUMNS FROM activity_logs LIKE 'reason'")->fetch(PDO::FETCH_ASSOC);
        if (!$reasonColumn) {
            if ($pdo->inTransaction()) {
                throw new RuntimeException('The activity_logs.reason column must be added before starting a transaction.');
            }
            $pdo->exec("ALTER TABLE activity_logs ADD COLUMN reason TEXT DEFAULT NULL AFTER action_description");
        }

        $stmt = $pdo->prepare(
            "INSERT INTO activity_logs
                (user_id, username, user_role, action, description, action_type,
                 action_description, reason, ip_address, user_agent, browser, device, operating_system)
             VALUES
                (:user_id, :username, :user_role, :action, :description, :action_type,
                 :action_description, :reason, :ip_address, :user_agent, :browser, :device, :operating_system)"
        );
        $stmt->execute([
            ':user_id'            => $user_id,
            ':username'           => $username,
            ':user_role'          => $user_role,
            ':action'             => $action,
            ':description'        => $description,
            ':action_type'        => $action_type,
            ':action_description' => $action_description,
            ':reason'             => ($reason !== null && trim($reason) !== '') ? trim($reason) : null,
            ':ip_address'         => getClientIP(),
            ':user_agent'         => $ua,
            ':browser'            => detectBrowser($ua),
            ':device'             => detectDevice($ua),
            ':operating_system'   => detectOS($ua),
        ]);
    } catch (Exception $e) {
        // Log silently — activity log failure should never break the main action
        error_log('Activity log insert failed: ' . $e->getMessage());
    }
}

?>
