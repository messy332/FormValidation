<?php
session_start();
require_once __DIR__ . '/roles.php';
requireLogin();
requireMinRole('super_admin');
require_once __DIR__ . '/db_connection.php';
header('Cache-Control: no-cache, no-store, must-revalidate');
header('Pragma: no-cache');
header('Expires: 0');

$role = $_SESSION['user_role'] ?? 'user';
$is_super_admin = ($role === 'super_admin');

$flash = $_SESSION['promo_flash'] ?? null;
unset($_SESSION['promo_flash']);

$roleOptions = [
    'user'        => 'Member',
    'admin'       => 'Admin',
    'super_admin' => 'Super Admin',
];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = trim($_POST['action'] ?? '');

    // Assign / change a user's role directly
    if ($action === 'change_role_direct') {
        // Block suspended accounts from performing any edits
        $suspChk = $pdo_conn->prepare("SELECT status FROM signup WHERE id = :id AND is_deleted = 0 LIMIT 1");
        $suspChk->execute([':id' => $_SESSION['user_id'] ?? '']);
        if ($suspChk->fetchColumn() === 'blocked') {
            $_SESSION['promo_flash'] = ['type' => 'error', 'message' => 'Your account is suspended. You cannot perform this action.'];
            header('Location: ' . $_SERVER['PHP_SELF']); exit;
        }
        $target_user_id = trim($_POST['target_user_id'] ?? '');
        $new_role       = trim($_POST['new_role'] ?? '');

        if (empty($target_user_id) || !array_key_exists($new_role, $roleOptions)) {
            $_SESSION['promo_flash'] = ['type' => 'error', 'message' => 'Invalid user or role.'];
            header('Location: ' . $_SERVER['PHP_SELF']); exit;
        }

        // Prevent changing own role
        if ((string)$target_user_id === (string)($_SESSION['user_id'] ?? '')) {
            $_SESSION['promo_flash'] = ['type' => 'error', 'message' => 'You cannot change your own role.'];
            header('Location: ' . $_SERVER['PHP_SELF']); exit;
        }

        $chk = $pdo_conn->prepare("SELECT role, username FROM signup WHERE id = :id AND is_deleted = 0 LIMIT 1");
        $chk->execute([':id' => $target_user_id]);
        $targetUser = $chk->fetch(PDO::FETCH_ASSOC);

        if (!$targetUser) {
            $_SESSION['promo_flash'] = ['type' => 'error', 'message' => 'User not found.'];
            header('Location: ' . $_SERVER['PHP_SELF']); exit;
        }

        if ($targetUser['role'] === $new_role) {
            $_SESSION['promo_flash'] = ['type' => 'error', 'message' => 'User already has the "' . ($roleOptions[$new_role] ?? $new_role) . '" role.'];
            header('Location: ' . $_SERVER['PHP_SELF']); exit;
        }

        if ($new_role === 'super_admin' && !canActivateSuperAdmin($pdo_conn)) {
            $_SESSION['promo_flash'] = ['type' => 'error', 'message' => 'The maximum limit of 2 active Super Admin accounts has been reached.'];
            header('Location: ' . $_SERVER['PHP_SELF']); exit;
        }

        $stmt = $pdo_conn->prepare(
            "UPDATE signup SET role = :role,
                    approved_by = CASE WHEN :assigned_role = 'super_admin' THEN :creator ELSE approved_by END
             WHERE id = :id AND is_deleted = 0"
        );
        $stmt->bindValue(':role', $new_role);
        $stmt->bindValue(':assigned_role', $new_role);
        $stmt->bindValue(':creator', $_SESSION['username'] ?? '');
        $stmt->bindValue(':id', $target_user_id);
        $stmt->execute();

        if ($new_role === 'super_admin') {
            blockPreviousSuperAdmin($pdo_conn);
        }

        require_once __DIR__ . '/db_activity_log.php';
        logActivity($pdo_conn,
            $_SESSION['user_id'] ?? 0,
            $_SESSION['username'] ?? 'system',
            $role,
            'Role Change',
            'Changed role of ' . $targetUser['username'] . ' to ' . $new_role,
            'update',
            'Super Admin changed user ID ' . $target_user_id . ' (' . $targetUser['username'] . ') from ' . $targetUser['role'] . ' to ' . $new_role
        );

        $_SESSION['promo_flash'] = ['type' => 'success', 'message' => 'Role updated successfully.'];
        header('Location: ' . $_SERVER['PHP_SELF']); exit;
    }

    // Revoke: demote user back to Member
    if ($action === 'revoke_role') {
        // Block suspended accounts from performing any edits
        $suspChk = $pdo_conn->prepare("SELECT status FROM signup WHERE id = :id AND is_deleted = 0 LIMIT 1");
        $suspChk->execute([':id' => $_SESSION['user_id'] ?? '']);
        if ($suspChk->fetchColumn() === 'blocked') {
            $_SESSION['promo_flash'] = ['type' => 'error', 'message' => 'Your account is suspended. You cannot perform this action.'];
            header('Location: ' . $_SERVER['PHP_SELF']); exit;
        }
        $target_user_id = trim($_POST['target_user_id'] ?? '');

        if (empty($target_user_id)) {
            $_SESSION['promo_flash'] = ['type' => 'error', 'message' => 'Invalid user.'];
            header('Location: ' . $_SERVER['PHP_SELF']); exit;
        }

        if ((string)$target_user_id === (string)($_SESSION['user_id'] ?? '')) {
            $_SESSION['promo_flash'] = ['type' => 'error', 'message' => 'You cannot revoke your own role.'];
            header('Location: ' . $_SERVER['PHP_SELF']); exit;
        }

        $chk = $pdo_conn->prepare("SELECT role, username FROM signup WHERE id = :id AND is_deleted = 0 LIMIT 1");
        $chk->execute([':id' => $target_user_id]);
        $targetUser = $chk->fetch(PDO::FETCH_ASSOC);

        if (!$targetUser) {
            $_SESSION['promo_flash'] = ['type' => 'error', 'message' => 'User not found.'];
            header('Location: ' . $_SERVER['PHP_SELF']); exit;
        }

        if ($targetUser['role'] === 'user') {
            $_SESSION['promo_flash'] = ['type' => 'error', 'message' => 'User is already a Member.'];
            header('Location: ' . $_SERVER['PHP_SELF']); exit;
        }

        $stmt = $pdo_conn->prepare("UPDATE signup SET role = 'user' WHERE id = :id AND is_deleted = 0");
        $stmt->bindValue(':id', $target_user_id);
        $stmt->execute();

        require_once __DIR__ . '/db_activity_log.php';
        logActivity($pdo_conn,
            $_SESSION['user_id'] ?? 0,
            $_SESSION['username'] ?? 'system',
            $role,
            'Role Revoked',
            'Revoked role of ' . $targetUser['username'] . ' from ' . $targetUser['role'] . ' to Member',
            'update',
            'Super Admin revoked user ID ' . $target_user_id . ' (' . $targetUser['username'] . ') from ' . $targetUser['role'] . ' to user'
        );

        $_SESSION['promo_flash'] = ['type' => 'success', 'message' => $targetUser['username'] . '\'s role has been revoked to Member.'];
        header('Location: ' . $_SERVER['PHP_SELF']); exit;
    }
}

// Fetch all users except the current super admin
$users_stmt = $pdo_conn->prepare(
    "SELECT id, first_name, last_name, username, role, created_time
     FROM signup
     WHERE is_deleted = 0 AND id != :self_id
     ORDER BY FIELD(role, 'super_admin', 'admin', 'user'), first_name, last_name"
);
$users_stmt->execute([':self_id' => (string)($_SESSION['user_id'] ?? '')]);
$all_users = $users_stmt->fetchAll(PDO::FETCH_ASSOC);
