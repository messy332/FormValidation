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
?>
