<?php
// RBAC Helper — loaded by every dashboard page to enforce access control
// Numeric role levels used for hierarchy comparisons (higher = more access)
define('ROLE_USER', 1);
define('ROLE_ADMIN', 2);
define('ROLE_SUPER_ADMIN', 3);

// Converts a role string to its numeric level for comparison
function getRoleLevel($role) {
    switch ($role) {
        case 'super_admin': return ROLE_SUPER_ADMIN;
        case 'admin':       return ROLE_ADMIN;
        case 'user':
        default:            return ROLE_USER;
    }
}

// Returns a human-readable label for the given role (used in the nav badge)
function getRoleDisplayName($role = null) {
    if ($role === null) $role = $_SESSION['user_role'] ?? 'user';
    switch ($role) {
        case 'super_admin': return 'Super Admin';
        case 'admin':       return 'Admin';
        case 'user':
        default:            return 'Member';
    }
}

// Returns true only if both user_id and user_role are present in the session
function isLoggedIn() {
    return isset($_SESSION['user_id']) && isset($_SESSION['user_role']);
}

// Returns true if the logged-in user has exactly the specified role
function hasRole($requiredRole) {
    if (!isLoggedIn()) return false;
    return $_SESSION['user_role'] === $requiredRole;
}

// Returns true if the logged-in user meets or exceeds the required role level
function hasMinRole($requiredRole) {
    if (!isLoggedIn()) return false;
    return getRoleLevel($_SESSION['user_role']) >= getRoleLevel($requiredRole);
}

// Redirects unauthenticated visitors to the login page
function requireLogin() {
    if (!isset($_SESSION['username'])) {
        header("Location: ../../pages/login.php");
        exit;
    }

    global $pdo_conn;
    require_once __DIR__ . '/db_connection.php';
    require_once __DIR__ . '/db_activity_log.php';
    logPageView($pdo_conn);
}

// Blocks access to any page except setting.php when force_setup = 1
// Call this after requireLogin() on pages that should be gated
function requireSetupComplete(PDO $pdo = null) {
    if (!isset($_SESSION['user_id'])) return;
    // Avoid blocking the settings page itself
    $current = basename($_SERVER['PHP_SELF']);
    if ($current === 'setting.php') return;
    // Check force_setup flag
    if ($pdo === null) return; // can't check without DB connection
    $stmt = $pdo->prepare("SELECT force_setup FROM signup WHERE id = :id AND is_deleted = 0 LIMIT 1");
    $stmt->bindValue(':id', $_SESSION['user_id']);
    $stmt->execute();
    $forceSetup = (int)$stmt->fetchColumn();
    if ($forceSetup) {
        header("Location: setting.php");
        exit;
    }
}

// Blocks access with a 403 if the user's role is below the required level
// Always call requireLogin() first (this function does it internally)
function requireMinRole($requiredRole) {
    requireLogin(); // ensure the user is logged in before checking role
    if (!hasMinRole($requiredRole)) {
        http_response_code(403); // forbidden insufficient role
        echo '<p style="text-align:center;margin-top:60px;font-family:sans-serif;">Access denied.</p>';
        exit;
    }
}

/**
 * Abort with a JSON error if the currently logged-in user is blocked/suspended.
 * Call this before any write/edit operation so suspended accounts cannot mutate data.
 *
 * @param PDO $pdo  Active database connection
 */
function requireNotSuspended(PDO $pdo): void {
    if (!isset($_SESSION['user_id'])) return; // requireLogin() already guards this
    $stmt = $pdo->prepare("SELECT status FROM signup WHERE id = :id AND is_deleted = 0 LIMIT 1");
    $stmt->bindValue(':id', $_SESSION['user_id']);
    $stmt->execute();
    $status = $stmt->fetchColumn();
    if ($status === 'blocked') {
        // Auto-recover: if this account is a super_admin and somehow got blocked
        // (e.g. by a prior bug), restore it so they are not permanently locked out.
        if (($_SESSION['user_role'] ?? '') === 'super_admin') {
            $fix = $pdo->prepare("UPDATE signup SET status = 'approved' WHERE id = :id AND is_deleted = 0");
            $fix->bindValue(':id', $_SESSION['user_id']);
            $fix->execute();
            return; // allow the action to proceed
        }
        header('Content-Type: application/json');
        echo json_encode(['status' => 'error', 'message' => 'Your account is suspended. You cannot perform this action.']);
        exit;
    }
}

/**
 * Returns true if there is no other active (approved) super_admin in the system,
 * excluding both the currently logged-in user and an optional extra ID (used by
 * the unblock action to ignore the account being restored).
 */
function hasSuperAdminCreationSlot(PDO $pdo, string $excludeId = ''): bool {
    if (($_SESSION['user_role'] ?? '') !== 'super_admin') return false;

    $selfId    = $_SESSION['user_id'] ?? '';
    $excludeId = $excludeId ?: $selfId;

    // Count approved super admins that are neither the logged-in user nor the
    // account being created/unblocked. If any exist, the slot is taken.
    $stmt = $pdo->prepare(
        "SELECT COUNT(*) FROM signup
         WHERE role = 'super_admin'
           AND status = 'approved'
           AND id != :self_id
           AND id != :exclude_id
           AND is_deleted = 0"
    );
    $stmt->execute([':self_id' => $selfId, ':exclude_id' => $excludeId]);
    return (int)$stmt->fetchColumn() === 0;
}

function blockPreviousSuperAdmin(PDO $pdo): void {
    if (($_SESSION['user_role'] ?? '') !== 'super_admin' || empty($_SESSION['user_id'])) return;

    // Block any other active super admin in the system (there should only ever be one)
    $stmt = $pdo->prepare(
        "UPDATE signup SET status = 'blocked'
         WHERE role = 'super_admin'
           AND id != :current_id
           AND status = 'approved'
           AND is_deleted = 0"
    );
    $stmt->execute([':current_id' => $_SESSION['user_id'] ?? '']);
}
?>
