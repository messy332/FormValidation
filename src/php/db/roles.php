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
 */
function requireNotSuspended(PDO $pdo): void {
    if (!isset($_SESSION['user_id'])) return;
    $stmt = $pdo->prepare("SELECT status FROM signup WHERE id = :id AND is_deleted = 0 LIMIT 1");
    $stmt->bindValue(':id', $_SESSION['user_id']);
    $stmt->execute();
    $status = $stmt->fetchColumn();
    if ($status === 'blocked') {
        header('Content-Type: application/json');
        echo json_encode(['status' => 'error', 'message' => 'Your account is suspended. You cannot perform this action.']);
        exit;
    }
}

/**
 * Returns the count of ACTIVE (approved, non-deleted) super admins.
 */
function countActiveSuperAdmins(PDO $pdo): int {
    $stmt = $pdo->query(
        "SELECT COUNT(*) FROM signup
         WHERE role = 'super_admin'
           AND status = 'approved'
           AND is_deleted = 0"
    );
    return (int)$stmt->fetchColumn();
}

/**
 * Returns true if active super admin count is below the max of 2.
 * Pass $excludeId when checking an unblock so that account is not counted yet.
 */
function canActivateSuperAdmin(PDO $pdo, string $excludeId = ''): bool {
    $sql = "SELECT COUNT(*) FROM signup
            WHERE role = 'super_admin'
              AND status = 'approved'
              AND is_deleted = 0";
    if ($excludeId !== '') {
        $stmt = $pdo->prepare($sql . " AND id != :exclude_id");
        $stmt->execute([':exclude_id' => $excludeId]);
    } else {
        $stmt = $pdo->query($sql);
    }
    return (int)$stmt->fetchColumn() < 2;
}

// Alias kept so existing callers still work
function hasSuperAdminCreationSlot(PDO $pdo, string $excludeId = ''): bool {
    return canActivateSuperAdmin($pdo, $excludeId);
}

function blockPreviousSuperAdmin(PDO $pdo): void {
    // No longer used — max-2 rule replaces the old single-slot logic.
}
?>
