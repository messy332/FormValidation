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
$is_admin       = ($role === 'admin');
$is_privileged  = ($role === 'admin' || $role === 'super_admin');
$current_role_level = getRoleLevel($role);
$flash = $_SESSION['promo_flash'] ?? null;
unset($_SESSION['promo_flash']);
$all_users = [];

try {
    $pdo_conn->exec("CREATE TABLE IF NOT EXISTS `promotion_requests` (
        `id` INT AUTO_INCREMENT PRIMARY KEY,
        `user_id` VARCHAR(10) NOT NULL,
        `username` VARCHAR(100) NOT NULL,
        `full_name` VARCHAR(200) DEFAULT NULL,
        `current_role` VARCHAR(20) NOT NULL DEFAULT 'user',
        `requested_role` VARCHAR(20) NOT NULL,
        `reason` TEXT DEFAULT NULL,
        `status` VARCHAR(20) NOT NULL DEFAULT 'pending',
        `reviewed_by` VARCHAR(100) DEFAULT NULL,
        `reviewed_at` DATETIME DEFAULT NULL,
        `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        `updated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
        INDEX `idx_promotion_requests_status` (`status`),
        INDEX `idx_promotion_requests_user_id` (`user_id`)
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4");
} catch (Throwable $e) {
    http_response_code(500);
    echo 'Failed to prepare promotion request storage.';
    exit;
}

$roleOptions = [
    'user'       => 'Member',
    'admin'      => 'Admin',
    'super_admin' => 'Super Admin',
];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = trim($_POST['action'] ?? '');

    if ($action === 'submit_request' && ($role === 'user' || $role === 'admin')) {
        $requested_role = trim($_POST['requested_role'] ?? '');
        $reason = trim($_POST['reason'] ?? '');

        if ($requested_role === '' || !isset($roleOptions[$requested_role])) {
            $_SESSION['promo_flash'] = ['type' => 'error', 'message' => 'Please choose a valid role to request.'];
            header('Location: ' . $_SERVER['PHP_SELF']);
            exit;
        }

        $requested_level = getRoleLevel($requested_role);
        if ($requested_level <= $current_role_level) {
            $_SESSION['promo_flash'] = ['type' => 'error', 'message' => 'You can only request a higher role level.'];
            header('Location: ' . $_SERVER['PHP_SELF']);
            exit;
        }

        // Block if user already has this role
        if ($requested_role === $role) {
            $_SESSION['promo_flash'] = ['type' => 'error', 'message' => 'You already have the "' . ($roleOptions[$requested_role] ?? $requested_role) . '" role. You cannot request it again.'];
            header('Location: ' . $_SERVER['PHP_SELF']);
            exit;
        }

        // Block if user already has an approved request (meaning they were already granted this role before)
        $checkApproved = $pdo_conn->prepare(
            "SELECT id FROM promotion_requests
             WHERE user_id = :user_id AND requested_role = :role AND status = 'approved'
             LIMIT 1"
        );
        $checkApproved->bindValue(':user_id', (string)($_SESSION['user_id'] ?? ''));
        $checkApproved->bindValue(':role', $requested_role);
        $checkApproved->execute();

        if ($checkApproved->fetchColumn()) {
            $_SESSION['promo_flash'] = ['type' => 'error', 'message' => 'Access to the "' . ($roleOptions[$requested_role] ?? $requested_role) . '" role has already been granted to you. You cannot request it again.'];
            header('Location: ' . $_SERVER['PHP_SELF']);
            exit;
        }

        // Block if user already has a pending request for this role
        $check = $pdo_conn->prepare(
            "SELECT id FROM promotion_requests
             WHERE user_id = :user_id AND requested_role = :role AND status = 'pending'
             LIMIT 1"
        );
        $check->bindValue(':user_id', (string)($_SESSION['user_id'] ?? ''));
        $check->bindValue(':role', $requested_role);
        $check->execute();

        if ($check->fetchColumn()) {
            $_SESSION['promo_flash'] = ['type' => 'error', 'message' => 'You already have a pending promotion request for the "' . ($roleOptions[$requested_role] ?? $requested_role) . '" role.'];
            header('Location: ' . $_SERVER['PHP_SELF']);
            exit;
        }

        $user_id = (string)($_SESSION['user_id'] ?? '');
        $username = (string)($_SESSION['username'] ?? '');
        $full_name = trim((string)($_SESSION['first_name'] ?? '') . ' ' . (string)($_SESSION['last_name'] ?? ''));

        $stmt = $pdo_conn->prepare(
            "INSERT INTO `promotion_requests` (`user_id`, `username`, `full_name`, `current_role`, `requested_role`, `reason`, `status`)
             VALUES (:user_id, :username, :full_name, :current_role, :requested_role, :reason, 'pending')"
        );
        $stmt->bindValue(':user_id', $user_id);
        $stmt->bindValue(':username', $username);
        $stmt->bindValue(':full_name', $full_name !== '' ? $full_name : null);
        $stmt->bindValue(':current_role', $role);
        $stmt->bindValue(':requested_role', $requested_role);
        $stmt->bindValue(':reason', $reason !== '' ? $reason : null);
        $stmt->execute();

        if ($stmt->rowCount() > 0) {
            require_once __DIR__ . '/db_activity_log.php';
            logActivity(
                $pdo_conn,
                $user_id,
                $username,
                $role,
                'Promotion Request Submit',
                'Submitted a promotion request to ' . $requested_role,
                'register',
                'User ' . $username . ' requested a promotion from ' . $role . ' to ' . $requested_role . '. Reason: ' . $reason
            );
        }

        $_SESSION['promo_flash'] = ['type' => 'success', 'message' => 'Your promotion request has been submitted.'];
        header('Location: ' . $_SERVER['PHP_SELF']);
        exit;
    }

    if ($action === 'change_role_direct' && ($is_super_admin || $is_admin)) {
        $target_user_id = trim($_POST['target_user_id'] ?? '');
        $new_role       = trim($_POST['new_role'] ?? '');

        // Admin can only assign 'user' or 'admin' roles — never super_admin
        $allowedRoles = $is_super_admin ? array_keys($roleOptions) : ['user', 'admin'];

        if (empty($target_user_id) || !in_array($new_role, $allowedRoles, true)) {
            $_SESSION['promo_flash'] = ['type' => 'error', 'message' => 'Invalid user or role.'];
            header('Location: ' . $_SERVER['PHP_SELF']);
            exit;
        }

        // Admin cannot change a super_admin's role
        $chk = $pdo_conn->prepare("SELECT role FROM signup WHERE id = :id AND is_deleted = 0 LIMIT 1");
        $chk->execute([':id' => $target_user_id]);
        $targetRole = $chk->fetchColumn();
        if ($is_admin && $targetRole === 'super_admin') {
            $_SESSION['promo_flash'] = ['type' => 'error', 'message' => 'You cannot change a Super Admin\'s role.'];
            header('Location: ' . $_SERVER['PHP_SELF']);
            exit;
        }

        // Block if the user already has the requested role
        if ($targetRole === $new_role) {
            $_SESSION['promo_flash'] = ['type' => 'error', 'message' => 'This user already has the "' . ($roleOptions[$new_role] ?? $new_role) . '" role. No change was made.'];
            header('Location: ' . $_SERVER['PHP_SELF']);
            exit;
        }

        // Verify user exists before updating
        $verify = $pdo_conn->prepare("SELECT id, username FROM signup WHERE id = :id AND is_deleted = 0 LIMIT 1");
        $verify->execute([':id' => $target_user_id]);
        $targetUser = $verify->fetch(PDO::FETCH_ASSOC);

        if (!$targetUser) {
            $_SESSION['promo_flash'] = ['type' => 'error', 'message' => 'User not found.'];
            header('Location: ' . $_SERVER['PHP_SELF']);
            exit;
        }

        $stmt = $pdo_conn->prepare("UPDATE signup SET role = :role WHERE id = :id AND is_deleted = 0");
        $stmt->bindValue(':role', $new_role);
        $stmt->bindValue(':id', $target_user_id);
        $stmt->execute();

        // rowCount() = 0 when the role is already the same value (MySQL no-op), but user still exists
        $t_user = $targetUser['username'];
        require_once __DIR__ . '/db_activity_log.php';
        logActivity(
            $pdo_conn,
            $_SESSION['user_id'] ?? 0,
            $_SESSION['username'] ?? 'system',
            $_SESSION['user_role'] ?? 'user',
            'Role Change Direct',
            'Directly changed user ' . $t_user . ' role to ' . $new_role,
            'update',
            'Admin changed user ID ' . $target_user_id . ' (' . $t_user . ') role to ' . $new_role
        );

        $_SESSION['promo_flash'] = [
            'type'    => 'success',
            'message' => 'Role changed successfully.',
        ];
        header('Location: ' . $_SERVER['PHP_SELF']);
        exit;
    }

    if ($action === 'review_request' && $is_privileged) {
        $request_id = (int)($_POST['request_id'] ?? 0);
        $review_action = trim($_POST['review_action'] ?? '');

        // 'pending' = unapprove, 'unreject' = undo reject (both revert to pending)
        if ($request_id <= 0 || !in_array($review_action, ['approved', 'rejected', 'pending', 'unreject'], true)) {
            $_SESSION['promo_flash'] = ['type' => 'error', 'message' => 'Invalid review action.'];
            header('Location: ' . $_SERVER['PHP_SELF']);
            exit;
        }

        // Map 'unreject' to 'pending' for storage
        $store_status = ($review_action === 'unreject') ? 'pending' : $review_action;

        $req_stmt = $pdo_conn->prepare("SELECT user_id, username, current_role, requested_role FROM promotion_requests WHERE id = :id");
        $req_stmt->bindValue(':id', $request_id, PDO::PARAM_INT);
        $req_stmt->execute();
        $req_data = $req_stmt->fetch(PDO::FETCH_ASSOC);

        // Admin cannot approve/reject requests for super_admin role
        if ($is_admin && $req_data && $req_data['requested_role'] === 'super_admin') {
            $_SESSION['promo_flash'] = ['type' => 'error', 'message' => 'Admins cannot review Super Admin promotion requests.'];
            header('Location: ' . $_SERVER['PHP_SELF']);
            exit;
        }

        $stmt = $pdo_conn->prepare(
            "UPDATE promotion_requests
             SET status = :status,
                 reviewed_by = :reviewed_by,
                 reviewed_at = :reviewed_at
             WHERE id = :id"
        );
        $stmt->bindValue(':status', $store_status);
        $stmt->bindValue(':reviewed_by', (string)($_SESSION['username'] ?? 'super_admin'));
        $stmt->bindValue(':reviewed_at', date('Y-m-d H:i:s'));
        $stmt->bindValue(':id', $request_id, PDO::PARAM_INT);
        $stmt->execute();

        if ($stmt->rowCount() > 0) {
            if ($review_action === 'approved' && $req_data) {
                $update_user = $pdo_conn->prepare("UPDATE signup SET role = :role WHERE id = :user_id");
                $update_user->bindValue(':role', $req_data['requested_role']);
                $update_user->bindValue(':user_id', (string)($_POST['user_id'] ?? ''));
                $update_user->execute();
            }

            if ($req_data) {
                require_once __DIR__ . '/db_activity_log.php';
                $act_label = match($review_action) {
                    'approved'  => 'Promotion Request Approval',
                    'rejected'  => 'Promotion Request Rejection',
                    'pending'   => 'Promotion Request Unapproved',
                    'unreject'  => 'Promotion Request Unrejected',
                    default     => 'Promotion Request Reviewed',
                };
                $act_desc = match($review_action) {
                    'approved'  => 'Approved promotion of ' . $req_data['username'] . ' to ' . $req_data['requested_role'],
                    'rejected'  => 'Rejected promotion of ' . $req_data['username'] . ' to ' . $req_data['requested_role'],
                    'pending'   => 'Unapproved promotion of ' . $req_data['username'] . ' (reverted to pending)',
                    'unreject'  => 'Unrejected promotion of ' . $req_data['username'] . ' (reverted to pending)',
                    default     => 'Reviewed promotion request for ' . $req_data['username'],
                };
                logActivity(
                    $pdo_conn,
                    $_SESSION['user_id'] ?? 0,
                    $_SESSION['username'] ?? 'system',
                    $_SESSION['user_role'] ?? 'user',
                    $act_label,
                    $act_desc,
                    in_array($review_action, ['pending', 'unreject']) ? 'update' : $review_action,
                    'Reviewed promotion request ID ' . $request_id . ' for user ' . $req_data['username'] . ' (' . $req_data['user_id'] . '). Action: ' . $review_action
                );
            }
        }

        $_SESSION['promo_flash'] = [
            'type' => $stmt->rowCount() > 0 ? 'success' : 'error',
            'message' => $stmt->rowCount() > 0 ? 'Promotion request updated successfully.' : 'Request not found.'
        ];
        header('Location: ' . $_SERVER['PHP_SELF']);
        exit;
    }
}

$requests = [];
if ($is_privileged) {
    if ($is_super_admin) {
        // Super admin sees all requests
        $stmt = $pdo_conn->query(
            "SELECT id, user_id, username, full_name, current_role, requested_role, reason, status, reviewed_by, reviewed_at, created_at
             FROM promotion_requests
             ORDER BY CASE status WHEN 'pending' THEN 0 WHEN 'approved' THEN 1 ELSE 2 END, created_at DESC"
        );
    } else {
        // Admin only sees requests that are NOT for the super_admin role,
        // and only from users who are not super_admin themselves
        $stmt = $pdo_conn->query(
            "SELECT pr.id, pr.user_id, pr.username, pr.full_name, pr.current_role, pr.requested_role, pr.reason, pr.status, pr.reviewed_by, pr.reviewed_at, pr.created_at
             FROM promotion_requests pr
             JOIN signup s ON s.id = pr.user_id
             WHERE pr.requested_role != 'super_admin'
               AND s.role != 'super_admin'
             ORDER BY CASE pr.status WHEN 'pending' THEN 0 WHEN 'approved' THEN 1 ELSE 2 END, pr.created_at DESC"
        );
    }
    $requests = $stmt->fetchAll(PDO::FETCH_ASSOC);

    if ($is_super_admin) {
        // Super admin sees all users
        $users_stmt = $pdo_conn->query(
            "SELECT id, first_name, last_name, username, role FROM signup WHERE is_deleted = 0 ORDER BY first_name, last_name"
        );
    } else {
        // Admin only sees users with role 'user' or 'admin' (not super_admin)
        $users_stmt = $pdo_conn->query(
            "SELECT id, first_name, last_name, username, role FROM signup WHERE is_deleted = 0 AND role != 'super_admin' ORDER BY first_name, last_name"
        );
    }
    $all_users = $users_stmt->fetchAll(PDO::FETCH_ASSOC);
} else {
    $stmt = $pdo_conn->prepare(
        "SELECT id, user_id, username, full_name, current_role, requested_role, reason, status, reviewed_by, reviewed_at, created_at
         FROM promotion_requests
         WHERE user_id = :user_id
         ORDER BY created_at DESC"
    );
    $stmt->bindValue(':user_id', (string)($_SESSION['user_id'] ?? ''));
    $stmt->execute();
    $requests = $stmt->fetchAll(PDO::FETCH_ASSOC);
}
