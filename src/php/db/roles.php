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

function isValidActionReason(string $reason): bool {
    $reason = trim($reason);
    return preg_match('/\A\p{Lu}[\p{L}\p{M}\p{N}\s]*\z/u', $reason) === 1
        && preg_match('/[\p{L}\p{N}]/u', $reason) === 1;
}

function requireActionActorPassword(PDO $pdo, $password): void {
    $actorId = $_SESSION['user_id'] ?? '';
    if (!is_string($actorId) || $actorId === '' || !is_string($password) || $password === '') {
        http_response_code(403);
        echo json_encode(['status' => 'error', 'field' => 'actor_password', 'message' => 'Enter the password for your signed-in account to confirm this action.']);
        exit;
    }

    $stmt = $pdo->prepare("SELECT password, status FROM signup WHERE id = :id AND is_deleted = 0 LIMIT 1");
    $stmt->execute([':id' => $actorId]);
    $actor = $stmt->fetch(PDO::FETCH_ASSOC);
    if (!$actor || $actor['status'] !== 'approved' || !password_verify($password, (string)$actor['password'])) {
        http_response_code(403);
        echo json_encode(['status' => 'error', 'field' => 'actor_password', 'message' => 'The password for your signed-in account is incorrect.']);
        exit;
    }
}

// Redirects unauthenticated visitors to the login page
function requireLogin() {
    if (!isset($_SESSION['username'])) {
        header("Location: ../../pages/login.php");
        exit;
    }

    global $pdo_conn;
    require_once __DIR__ . '/db_connection.php';
    $stmt = $pdo_conn->prepare("SELECT role, status FROM signup WHERE id = :id AND is_deleted = 0 LIMIT 1");
    $stmt->execute([':id' => $_SESSION['user_id'] ?? '']);
    $account = $stmt->fetch(PDO::FETCH_ASSOC);
    if (!$account || $account['status'] === 'blocked' || $account['role'] !== ($_SESSION['user_role'] ?? '')) {
        $_SESSION = [];
        session_destroy();
        header("Location: ../../pages/login.php?suspended=1");
        exit;
    }
    $_SESSION['user_role'] = $account['role'];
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
        http_response_code(403);
        echo '<!DOCTYPE html><html lang="en"><head><meta charset="UTF-8"><meta name="viewport" content="width=device-width,initial-scale=1.0"><title>Access Denied</title><style>*{margin:0;padding:0;box-sizing:border-box;}body{font-family:sans-serif;background:#f3f4f6;display:flex;align-items:center;justify-content:center;min-height:100vh;}.card{background:#fff;border-radius:16px;box-shadow:0 4px 32px rgba(0,0,0,.10);padding:48px 40px;text-align:center;max-width:400px;width:90%;}.logo{width:72px;height:72px;object-fit:contain;margin-bottom:20px;}.icon-wrap{width:72px;height:72px;border-radius:50%;background:#fee2e2;border:2px solid #dc2626;display:flex;align-items:center;justify-content:center;margin:0 auto 20px;font-size:32px;font-weight:700;color:#dc2626;}h1{font-size:22px;font-weight:700;color:#7f1d1d;margin-bottom:10px;}p{font-size:14px;color:#6b7280;margin-bottom:28px;line-height:1.6;}.btn{display:inline-block;padding:10px 28px;background:#7f1d1d;color:#fff;border-radius:8px;font-size:14px;font-weight:600;text-decoration:none;}</style></head><body><div class="card"><img src="../../../images/logo/logo.png" alt="Logo" class="logo" onerror="this.style.display=\'none\'"><div class="icon-wrap">!</div><h1>Access Denied</h1><p>You do not have permission to view this page.</p></div></body></html>';
        exit;
    }
}

/**
 * Enforce a feature grant for JSON endpoints as well as dashboard controls.
 */
function requireFeaturePrivilege(PDO $pdo, string $feature, string $privilege): void {
    require_once __DIR__ . '/../lib/Grants.php';
    $grants = new Grants($pdo, (string)($_SESSION['user_id'] ?? ''), (string)($_SESSION['user_role'] ?? 'user'));
    if (!$grants->can($feature, $privilege)) {
        http_response_code(403);
        header('Content-Type: application/json');
        echo json_encode(['status' => 'error', 'message' => 'You do not have permission to perform this action.']);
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
 * Make one account active and immediately replace the current Super Admin.
 */
function replaceActiveSuperAdmin(PDO $pdo, string $newSuperAdminId, string $currentSuperAdminId): void {
    if ($newSuperAdminId === '' || $currentSuperAdminId === '' || $newSuperAdminId === $currentSuperAdminId) {
        throw new RuntimeException('Invalid Super Admin transition.');
    }

    $ownsTransaction = !$pdo->inTransaction();
    if ($ownsTransaction) $pdo->beginTransaction();
    try {
        $target = $pdo->prepare("SELECT role FROM signup WHERE id = :id AND is_deleted = 0 FOR UPDATE");
        $target->execute([':id' => $newSuperAdminId]);
        if ($target->fetchColumn() !== 'super_admin') {
            throw new RuntimeException('The selected account is not a Super Admin.');
        }

        $current = $pdo->prepare(
            "UPDATE signup SET status = 'blocked'
             WHERE id = :id AND role = 'super_admin' AND is_deleted = 0"
        );
        $current->execute([':id' => $currentSuperAdminId]);
        if ($current->rowCount() !== 1) {
            throw new RuntimeException('The current Super Admin account could not be suspended.');
        }

        $activate = $pdo->prepare(
            "UPDATE signup SET status = 'approved'
             WHERE id = :id AND role = 'super_admin' AND is_deleted = 0"
        );
        $activate->execute([':id' => $newSuperAdminId]);
        if ($ownsTransaction) $pdo->commit();
    } catch (Throwable $e) {
        if ($ownsTransaction && $pdo->inTransaction()) $pdo->rollBack();
        throw $e;
    }
}

function destroyCurrentSession(): void {
    $_SESSION = [];
    if (ini_get('session.use_cookies')) {
        $params = session_get_cookie_params();
        setcookie(session_name(), '', time() - 42000, $params['path'], $params['domain'], $params['secure'], $params['httponly']);
    }
    session_destroy();
}
?>
