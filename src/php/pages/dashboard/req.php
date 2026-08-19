<?php
session_start();
require_once __DIR__ . '/../../db/roles.php';
requireLogin();
require_once __DIR__ . '/../../db/db_connection.php';
header('Cache-Control: no-cache, no-store, must-revalidate');
header('Pragma: no-cache');
header('Expires: 0');

$role = $_SESSION['user_role'] ?? 'user';
$is_super_admin = hasRole('super_admin');
$is_admin = hasRole('admin');
$is_privileged = $is_super_admin || $is_admin;
$flash = $_SESSION['req_flash'] ?? null;
unset($_SESSION['req_flash']);
$all_users = [];

try {
    $pdo_conn->exec("CREATE TABLE IF NOT EXISTS `access_requests` (
        `id` INT AUTO_INCREMENT PRIMARY KEY,
        `user_id` VARCHAR(10) NOT NULL,
        `username` VARCHAR(100) NOT NULL,
        `full_name` VARCHAR(200) DEFAULT NULL,
        `role` VARCHAR(20) NOT NULL DEFAULT 'user',
        `requested_feature` VARCHAR(120) NOT NULL,
        `message` TEXT DEFAULT NULL,
        `status` VARCHAR(20) NOT NULL DEFAULT 'pending',
        `reviewed_by` VARCHAR(100) DEFAULT NULL,
        `reviewed_at` DATETIME DEFAULT NULL,
        `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        `updated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
        INDEX `idx_access_requests_status` (`status`),
        INDEX `idx_access_requests_user_id` (`user_id`)
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4");
} catch (Throwable $e) {
    http_response_code(500);
    echo 'Failed to prepare access request storage.';
    exit;
}

$featureMap = [
    'user_management'     => 'User Management',
    'activity_logs'       => 'Activity Logs',
    'account_approvals'   => 'User Account Approvals',
    'access_requests'     => 'Access Requests',
    'promotion_requests'  => 'Promotion Requests',
    'admin_privileges'    => 'Admin Privileges',
    'database_management' => 'Database Management',
    'trash'               => 'Archive',
    'settings'            => 'Settings',
];

// Features already available to each role (exclude from their request dropdown)
$roleFeatures = [
    'admin' => [
        'user_management',
        'account_approvals',
        'access_requests',
        'promotion_requests',
        'settings',
    ],
    'user' => [
        'access_requests',
        'promotion_requests',
        'settings',
    ],
];

// Features this user can actually request (ones they don't already have)
$requestableFeatures = [];
if (!$is_super_admin) {
    $alreadyHas = $roleFeatures[$role] ?? [];
    foreach ($featureMap as $key => $label) {
        if (!in_array($key, $alreadyHas, true)) {
            $requestableFeatures[$key] = $label;
        }
    }
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = trim($_POST['action'] ?? '');

    if ($action === 'submit_request' && !$is_super_admin) {
        $requested_feature = trim($_POST['requested_feature'] ?? '');
        $message = trim($_POST['message'] ?? '');

        if ($requested_feature === '' || !isset($featureMap[$requested_feature])) {
            $_SESSION['req_flash'] = ['type' => 'error', 'message' => 'Please choose a valid feature to request.'];
            header('Location: ' . $_SERVER['PHP_SELF']);
            exit;
        }

        // Reject if the user already has this feature for their role
        $alreadyHas = $roleFeatures[$role] ?? [];
        if (in_array($requested_feature, $alreadyHas, true)) {
            $_SESSION['req_flash'] = ['type' => 'error', 'message' => 'You already have access to that feature.'];
            header('Location: ' . $_SERVER['PHP_SELF']);
            exit;
        }

        $check = $pdo_conn->prepare(
            "SELECT id FROM access_requests
             WHERE user_id = :user_id AND requested_feature = :feature AND status = 'pending'
             LIMIT 1"
        );
        $check->bindValue(':user_id', (string)($_SESSION['user_id'] ?? ''));
        $check->bindValue(':feature', $requested_feature);
        $check->execute();

        if ($check->fetchColumn()) {
            $_SESSION['req_flash'] = ['type' => 'error', 'message' => 'You already have a pending request for this feature.'];
            header('Location: ' . $_SERVER['PHP_SELF']);
            exit;
        }

        $user_id = (string)($_SESSION['user_id'] ?? '');
        $username = (string)($_SESSION['username'] ?? '');
        $full_name = trim((string)($_SESSION['first_name'] ?? '') . ' ' . (string)($_SESSION['last_name'] ?? ''));

        $stmt = $pdo_conn->prepare(
            "INSERT INTO access_requests (user_id, username, full_name, role, requested_feature, message, status)
             VALUES (:user_id, :username, :full_name, :role, :requested_feature, :message, 'pending')"
        );
        $stmt->bindValue(':user_id', $user_id);
        $stmt->bindValue(':username', $username);
        $stmt->bindValue(':full_name', $full_name !== '' ? $full_name : null);
        $stmt->bindValue(':role', $role);
        $stmt->bindValue(':requested_feature', $requested_feature);
        $stmt->bindValue(':message', $message !== '' ? $message : null);
        $stmt->execute();

        $_SESSION['req_flash'] = ['type' => 'success', 'message' => 'Your access request has been submitted.'];
        header('Location: ' . $_SERVER['PHP_SELF']);
        exit;
    }

    if ($action === 'grant_feature_direct' && $is_privileged) {
        $target_user_id  = trim($_POST['target_user_id'] ?? '');
        $feature         = trim($_POST['granted_feature'] ?? '');

        if (empty($target_user_id) || !isset($featureMap[$feature])) {
            $_SESSION['req_flash'] = ['type' => 'error', 'message' => 'Invalid user or feature.'];
            header('Location: ' . $_SERVER['PHP_SELF']);
            exit;
        }

        // Insert as an already-approved access request
        $u = $pdo_conn->prepare("SELECT username, first_name, last_name, role FROM signup WHERE id = :id AND is_deleted = 0 LIMIT 1");
        $u->bindValue(':id', $target_user_id);
        $u->execute();
        $uRow = $u->fetch(PDO::FETCH_ASSOC);

        if (!$uRow) {
            $_SESSION['req_flash'] = ['type' => 'error', 'message' => 'User not found.'];
            header('Location: ' . $_SERVER['PHP_SELF']);
            exit;
        }

        // Check if this feature is already granted (approved) for this user
        $dupCheck = $pdo_conn->prepare(
            "SELECT id FROM access_requests
             WHERE user_id = :user_id AND requested_feature = :feature AND status = 'approved'
             LIMIT 1"
        );
        $dupCheck->bindValue(':user_id', $target_user_id);
        $dupCheck->bindValue(':feature', $feature);
        $dupCheck->execute();

        if ($dupCheck->fetchColumn()) {
            $featureName = $featureMap[$feature] ?? $feature;
            $userName    = trim($uRow['first_name'] . ' ' . $uRow['last_name']) ?: $uRow['username'];
            $_SESSION['req_flash'] = [
                'type'    => 'error',
                'message' => '"' . $featureName . '" has already been granted to ' . $userName . '.',
            ];
            header('Location: ' . $_SERVER['PHP_SELF']);
            exit;
        }

        $stmt = $pdo_conn->prepare(
            "INSERT INTO access_requests (user_id, username, full_name, role, requested_feature, message, status, reviewed_by, reviewed_at)
             VALUES (:user_id, :username, :full_name, :role, :feature, :message, 'approved', :reviewed_by, :reviewed_at)"
        );
        $stmt->bindValue(':user_id',     $target_user_id);
        $stmt->bindValue(':username',    $uRow['username']);
        $stmt->bindValue(':full_name',   trim($uRow['first_name'] . ' ' . $uRow['last_name']));
        $stmt->bindValue(':role',        $uRow['role']);
        $stmt->bindValue(':feature',     $feature);
        $stmt->bindValue(':message',     'Granted directly by super admin.');
        $stmt->bindValue(':reviewed_by', (string)($_SESSION['username'] ?? 'super_admin'));
        $stmt->bindValue(':reviewed_at', date('Y-m-d H:i:s'));
        $stmt->execute();

        $_SESSION['req_flash'] = ['type' => 'success', 'message' => 'Feature access granted successfully.'];
        header('Location: ' . $_SERVER['PHP_SELF']);
        exit;
    }

    if ($action === 'change_role' && $is_super_admin) {
        $request_id  = (int)($_POST['request_id'] ?? 0);
        $new_role    = trim($_POST['new_role'] ?? '');
        $allowed_roles = ['user', 'admin', 'super_admin'];

        if ($request_id <= 0 || !in_array($new_role, $allowed_roles, true)) {
            $_SESSION['req_flash'] = ['type' => 'error', 'message' => 'Invalid role change.'];
            header('Location: ' . $_SERVER['PHP_SELF']);
            exit;
        }

        // Fetch the request to get the target user_id
        $rStmt = $pdo_conn->prepare("SELECT user_id FROM access_requests WHERE id = :id LIMIT 1");
        $rStmt->bindValue(':id', $request_id, PDO::PARAM_INT);
        $rStmt->execute();
        $reqRow = $rStmt->fetch(PDO::FETCH_ASSOC);

        if (!$reqRow) {
            $_SESSION['req_flash'] = ['type' => 'error', 'message' => 'Request not found.'];
            header('Location: ' . $_SERVER['PHP_SELF']);
            exit;
        }

        // Update the role in signup table
        $uStmt = $pdo_conn->prepare("UPDATE signup SET role = :role WHERE id = :user_id AND is_deleted = 0");
        $uStmt->bindValue(':role',    $new_role);
        $uStmt->bindValue(':user_id', $reqRow['user_id']);
        $uStmt->execute();

        // Also update the role column in access_requests so it stays in sync
        $arStmt = $pdo_conn->prepare("UPDATE access_requests SET role = :role WHERE id = :id");
        $arStmt->bindValue(':role', $new_role);
        $arStmt->bindValue(':id',   $request_id, PDO::PARAM_INT);
        $arStmt->execute();

        $_SESSION['req_flash'] = ['type' => 'success', 'message' => 'Role changed to ' . $new_role . ' successfully.'];
        header('Location: ' . $_SERVER['PHP_SELF']);
        exit;
    }

    if ($action === 'review_request' && $is_privileged) {
        $request_id = (int)($_POST['request_id'] ?? 0);
        $review_action = trim($_POST['review_action'] ?? '');

        if ($request_id <= 0 || !in_array($review_action, ['approved', 'rejected', 'pending', 'unreject'], true)) {
            $_SESSION['req_flash'] = ['type' => 'error', 'message' => 'Invalid review action.'];
            header('Location: ' . $_SERVER['PHP_SELF']);
            exit;
        }

        // 'pending' = unapprove, 'unreject' = undo reject — both revert to pending
        $store_status = in_array($review_action, ['pending', 'unreject']) ? 'pending' : $review_action;

        $stmt = $pdo_conn->prepare(
            "UPDATE access_requests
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

        $_SESSION['req_flash'] = [
            'type' => $stmt->rowCount() > 0 ? 'success' : 'error',
            'message' => $stmt->rowCount() > 0 ? 'Request updated successfully.' : 'Request not found.'
        ];
        header('Location: ' . $_SERVER['PHP_SELF']);
        exit;
    }
}

$requests = [];
if ($is_privileged) {
    $stmt = $pdo_conn->query(
        "SELECT id, user_id, username, full_name, role, requested_feature, message, status, reviewed_by, reviewed_at, created_at
         FROM access_requests
         ORDER BY CASE status WHEN 'pending' THEN 0 WHEN 'approved' THEN 1 ELSE 2 END, created_at DESC"
    );
    $requests = $stmt->fetchAll(PDO::FETCH_ASSOC);

    $users_stmt = $pdo_conn->query(
        "SELECT id, first_name, last_name, username, role FROM signup WHERE is_deleted = 0 ORDER BY first_name, last_name"
    );
    $all_users = $users_stmt->fetchAll(PDO::FETCH_ASSOC);
} else {
    $stmt = $pdo_conn->prepare(
        "SELECT id, requested_feature, message, status, reviewed_by, reviewed_at, created_at
         FROM access_requests
         WHERE user_id = :user_id
         ORDER BY created_at DESC"
    );
    $stmt->bindValue(':user_id', (string)($_SESSION['user_id'] ?? ''));
    $stmt->execute();
    $requests = $stmt->fetchAll(PDO::FETCH_ASSOC);
}

function esc($value) {
    return htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8');
}

function statusStyles($status) {
    switch ($status) {
        case 'approved': return ['bg' => '#dcfce7', 'fg' => '#166534', 'label' => 'Approved'];
        case 'rejected': return ['bg' => '#fee2e2', 'fg' => '#991b1b', 'label' => 'Rejected'];
        default: return ['bg' => '#fef3c7', 'fg' => '#92400e', 'label' => 'Pending'];
    }
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="icon" href="../../../images/logo/logo.png">

    <!-- Path Css -->
    <link rel="stylesheet" href="../../../css/tailwind.min.css?v=<?php echo time(); ?>">
    <link rel="stylesheet" href="../../../css/dashboard.css?v=<?php echo time(); ?>">
    <title>Access Requests</title>

</head>

<body>

    <div id="layout">
    <?php require_once __DIR__ . '/../../components/navbar/nav_topbar.php'; ?>
        <div id="page-body">

            <!-- Path Sidebar -->
            <aside id="sidebar">
                <?php require_once __DIR__ . '/../../components/navbar/nav_dash.php' ?>
            </aside>

            <!-- Main Content -->
            <main id="main-content">
                <h2 class="page-title">Access Requests</h2>
                <p class="page-subtitle">Request access to protected features or review pending requests.</p>

                <?php if ($flash): ?>
                <div id="flashModal" class="modal-backdrop" onclick="if (event.target === this) closeFlashModal()">
                    <div class="modal-box" style="border-radius:18px;overflow:hidden;">
                        <div class="modal-header">
                            <h3 class="modal-title"><?php echo $flash['type'] === 'success' ? 'Success' : 'Attention'; ?></h3>
                            <button type="button" onclick="closeFlashModal()" class="modal-close">&times;</button>
                        </div>
                        <div class="modal-body">
                            <div class="modal-icon" style="background:<?php echo $flash['type'] === 'success' ? '#dcfce7' : '#fee2e2'; ?>;color:<?php echo $flash['type'] === 'success' ? '#166534' : '#991b1b'; ?>;"><?php echo $flash['type'] === 'success' ? '&#10003;' : '&#10005;'; ?></div>
                            <p style="text-align:center;"><?php echo esc($flash['message']); ?></p>
                        </div>
                        <div class="modal-footer">
                            <button type="button" onclick="closeFlashModal()" class="btn-primary">OK</button>
                        </div>
                    </div>
                </div>
                <script>
                    function closeFlashModal() {
                        var modal = document.getElementById('flashModal');
                        if (modal) modal.style.display = 'none';
                    }
                    document.addEventListener('DOMContentLoaded', function() {
                        var modal = document.getElementById('flashModal');
                        if (modal) modal.style.display = 'flex';
                    });
                </script>
                <?php endif; ?>

                <section style="margin-top:22px;">
                    <!-- Toolbar: + button, search, filter — all inline grouped -->
                    <div class="toolbar-wrap" style="margin-bottom:12px;">
                        <?php if ($role === 'user' || $role === 'admin'): ?>
                        <button type="button" onclick="openRequestModal()" class="btn-primary">+ Add Request</button>
                        <?php endif; ?>
                        <?php if ($is_privileged): ?>
                        <button type="button" onclick="openGrantModal()" class="btn-primary">+ Grant Feature Access</button>
                        <?php endif; ?>
                        <div class="toolbar-search">
                            <svg fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-4.35-4.35M17 11A6 6 0 115 11a6 6 0 0112 0z"/>
                            </svg>
                            <input id="req-search" type="text" placeholder="Search ID, name, username, feature..." oninput="filterRequests()" class="toolbar-input">
                        </div>
                        <div class="toolbar-date-group">
                            <label class="toolbar-date-label">From:</label>
                            <input id="req-date-from" type="date" oninput="filterRequests()" class="toolbar-date-input">
                        </div>
                        <div class="toolbar-date-group">
                            <label class="toolbar-date-label">To:</label>
                            <input id="req-date-to" type="date" oninput="filterRequests()" class="toolbar-date-input">
                        </div>
                        <?php if ($is_privileged): ?>
                        <select id="req-filter-status" onchange="filterRequests()" class="toolbar-select">
                            <option value="">All Status</option>
                            <option value="pending">Pending</option>
                            <option value="approved">Approved</option>
                            <option value="rejected">Rejected</option>
                        </select>
                        <?php endif; ?>
                    </div>

                    <div class="table-card">
                        <!-- Table header bar: title left, rows per page static text right -->
                        <div class="table-card-header">
                            <span class="table-card-title"><?php echo $is_privileged ? 'Pending Requests' : 'My Requests'; ?></span>
                            <span class="table-card-meta">Rows per page: 5</span>
                        </div>
                        <div class="table-scroll">
                            <table class="data-table">
                                <thead>
                                    <tr>
                                        <?php if ($is_privileged): ?>
                                        <th>User</th>
                                        <?php endif; ?>
                                        <th>Feature</th>
                                        <th>Message</th>
                                        <th>Status</th>
                                        <th>Created</th>
                                        <?php if ($is_privileged): ?>
                                        <th class="center">Actions</th>
                                        <?php endif; ?>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php if (empty($requests)): ?>
                                    <tr>
                                        <td colspan="<?php echo $is_privileged ? '6' : '4'; ?>" style="padding:38px;text-align:center;color:#6b7280;">No requests found.</td>
                                    </tr>
                                    <?php else: ?>
                                        <?php foreach ($requests as $request): ?>
                                        <?php $style = statusStyles($request['status'] ?? 'pending'); ?>
                                        <tr class="req-row"
                                            data-status="<?php echo esc($request['status'] ?? 'pending'); ?>"
                                            data-date="<?php echo esc(substr($request['created_at'], 0, 10)); ?>"
                                            data-text="<?php echo esc(strtolower(($request['user_id'] ?? '') . ' ' . ($request['full_name'] ?? '') . ' ' . ($request['username'] ?? '') . ' ' . ($featureMap[$request['requested_feature']] ?? $request['requested_feature']))); ?>"
                                            style="border-top:1px solid #e5e7eb;">
                                            <?php if ($is_privileged): ?>
                                            <td style="padding:14px 16px;color:#111827;">
                                                <div style="font-weight:700;"><?php echo esc($request['full_name'] ?: $request['username']); ?></div>
                                                <div style="font-size:12px;color:#6b7280;">@<?php echo esc($request['username']); ?> · <?php echo esc($request['role']); ?></div>
                                            </td>
                                            <?php endif; ?>
                                            <td style="padding:14px 16px;color:#111827;font-weight:600;">
                                                <?php echo esc($featureMap[$request['requested_feature']] ?? $request['requested_feature']); ?>
                                            </td>
                                            <td style="padding:14px 16px;color:#6b7280;max-width:320px;">
                                                <?php echo esc($request['message'] ?: 'No message provided.'); ?>
                                            </td>
                                            <td style="padding:14px 16px;">
                                                <span style="display:inline-flex;align-items:center;padding:5px 10px;border-radius:999px;background:<?php echo $style['bg']; ?>;color:<?php echo $style['fg']; ?>;font-size:11px;font-weight:700;">
                                                    <?php echo esc($style['label']); ?>
                                                </span>
                                                <?php if (!empty($request['reviewed_by'])): ?>
                                                <div style="margin-top:6px;font-size:11px;color:#9ca3af;">Reviewed by <?php echo esc($request['reviewed_by']); ?></div>
                                                <?php endif; ?>
                                            </td>
                                            <td style="padding:14px 16px;color:#6b7280;white-space:nowrap;">
                                                <?php echo esc(date('M d, Y h:i A', strtotime($request['created_at']))); ?>
                                            </td>
                                            <?php if ($is_privileged): ?>
                                            <td style="padding:14px 16px;text-align:center;white-space:nowrap;">
                                                <?php if ($request['status'] === 'approved'): ?>
                                                <button type="button"
                                                    onclick="openReqConfirm('pending','<?php echo esc($request['id']); ?>','<?php echo esc(addslashes($request['full_name'] ?: $request['username'])); ?>','<?php echo esc(addslashes($featureMap[$request['requested_feature']] ?? $request['requested_feature'])); ?>')"
                                                    style="padding:8px 12px;border:1px solid #a7f3d0;border-radius:8px;background:#fff;color:#059669;font-size:12px;font-weight:700;cursor:pointer;margin-right:6px;">Unapprove</button>
                                                <?php else: ?>
                                                <button type="button"
                                                    onclick="openReqConfirm('approved','<?php echo esc($request['id']); ?>','<?php echo esc(addslashes($request['full_name'] ?: $request['username'])); ?>','<?php echo esc(addslashes($featureMap[$request['requested_feature']] ?? $request['requested_feature'])); ?>')"
                                                    style="padding:8px 12px;border:none;border-radius:8px;background:#059669;color:#fff;font-size:12px;font-weight:700;cursor:pointer;margin-right:6px;">Approve</button>
                                                <?php endif; ?>
                                                <?php if ($request['status'] === 'rejected'): ?>
                                                <button type="button"
                                                    onclick="openReqConfirm('unreject','<?php echo esc($request['id']); ?>','<?php echo esc(addslashes($request['full_name'] ?: $request['username'])); ?>','<?php echo esc(addslashes($featureMap[$request['requested_feature']] ?? $request['requested_feature'])); ?>')"
                                                    style="padding:8px 12px;border:1px solid #fed7aa;border-radius:8px;background:#fff;color:#ea580c;font-size:12px;font-weight:700;cursor:pointer;margin-right:6px;">Unreject</button>
                                                <?php else: ?>
                                                <button type="button"
                                                    onclick="openReqConfirm('rejected','<?php echo esc($request['id']); ?>','<?php echo esc(addslashes($request['full_name'] ?: $request['username'])); ?>','<?php echo esc(addslashes($featureMap[$request['requested_feature']] ?? $request['requested_feature'])); ?>')"
                                                    style="padding:8px 12px;border:1px solid #fecaca;border-radius:8px;background:#fff;color:#dc2626;font-size:12px;font-weight:700;cursor:pointer;margin-right:6px;">Reject</button>
                                                <?php endif; ?>
                                                <button type="button"
                                                    onclick="openChangeRoleModal('<?php echo esc($request['id']); ?>','<?php echo esc(addslashes($request['full_name'] ?: $request['username'])); ?>','<?php echo esc($request['role']); ?>')"
                                                    style="padding:8px 12px;border:1px solid #bfdbfe;border-radius:8px;background:#fff;color:#2563eb;font-size:12px;font-weight:700;cursor:pointer;">Change Role</button>
                                            </td>
                                            <?php endif; ?>
                                        </tr>
                                        <?php endforeach; ?>
                                    <?php endif; ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                    <div id="req-pager" style="margin-top:0;padding:10px 16px;background:#fff;border:1px solid #e5e7eb;border-top:none;border-radius:0 0 14px 14px;display:flex;align-items:center;justify-content:space-between;gap:10px;flex-wrap:wrap;">
                        <span id="req-page-info" style="font-size:12px;color:#6b7280;"></span>
                        <div id="req-pager-btns" style="display:flex;align-items:center;gap:0;"></div>
                    </div>
                </section>

                <!-- Footer -->
                <?php require_once __DIR__ . '/../../components/footer/footer.php' ?>

            </main>
        </div>

    </div>
    <!-- Grant Feature Modal (admin and super admin) -->
    <?php if ($is_privileged): ?>
    <div id="grantModal" class="modal-backdrop" onclick="if (event.target === this) closeGrantModal()">
        <div class="modal-box" style="border-radius:18px;overflow:hidden;">
            <div class="modal-header">
                <h3 class="modal-title">Grant Feature Access</h3>
                <button type="button" onclick="closeGrantModal()" class="modal-close">&times;</button>
            </div>
            <div class="modal-body">
                <form method="post">
                <input type="hidden" name="action" value="grant_feature_direct">
                <input type="hidden" name="target_user_id" id="modal-user-id">

                <label class="form-label" for="modal-user-select">User <span class="required">*</span></label>
                <select id="modal-user-select" onchange="onUserSelect(this)" class="form-input" style="margin-bottom:16px;">
                    <option value="">— Select a user —</option>
                    <?php foreach ($all_users as $u):
                        $uName = trim($u['first_name'] . ' ' . $u['last_name']) ?: $u['username'];
                        $roleLabelsPhp = ['user' => 'Member', 'admin' => 'Admin', 'super_admin' => 'Super Admin'];
                    ?>
                    <option value="<?php echo esc($u['id']); ?>" data-name="<?php echo esc($uName); ?>" data-role="<?php echo esc($u['role']); ?>">
                        <?php echo esc($uName); ?> (@<?php echo esc($u['username']); ?>) — <?php echo esc($roleLabelsPhp[$u['role']] ?? $u['role']); ?>
                    </option>
                    <?php endforeach; ?>
                </select>


                <label class="form-label" for="modal-feature-select">Feature to Grant <span class="required">*</span></label>
                <select name="granted_feature" id="modal-feature-select" class="form-input" style="margin-bottom:20px;" onchange="onFeatureSelect(this)">
                    <option value="">— Select a feature —</option>
                    <?php foreach ($featureMap as $key => $label): ?>
                    <option value="<?php echo esc($key); ?>"><?php echo esc($label); ?></option>
                    <?php endforeach; ?>
                </select>

                <div class="modal-footer">
                    <button type="button" onclick="closeGrantModal()" class="btn-ghost">Cancel</button>
                    <button type="submit" id="modal-submit-btn" class="btn-primary" disabled>Grant Access</button>
                </div>
            </form>
            </div>
        </div>
    </div>
    <?php endif; ?>

    <?php if ($is_privileged):
        // Build a map of user_id => [approved features] for the grant modal
        $grantedStmt = $pdo_conn->query(
            "SELECT user_id, requested_feature FROM access_requests WHERE status = 'approved'"
        );
        $grantedMap = [];
        foreach ($grantedStmt->fetchAll(PDO::FETCH_ASSOC) as $row) {
            $grantedMap[$row['user_id']][] = $row['requested_feature'];
        }
    ?>
    <script>
        var grantedFeaturesMap = <?php echo json_encode($grantedMap, JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_HEX_AMP); ?>;
    </script>
    <?php endif; ?>
    <script src="../../../js/req.js?v=<?php echo time(); ?>"></script>

    <?php if ($role === 'user' || $role === 'admin'): ?>
    <!-- Add Request Modal (member and admin) -->
    <div id="requestModal" class="modal-backdrop" onclick="if (event.target === this) closeRequestModal()">
        <div class="modal-box" style="border-radius:18px;overflow:hidden;">
            <div class="modal-header">
                <h3 class="modal-title">Request Access</h3>
                <button type="button" onclick="closeRequestModal()" class="modal-close">&times;</button>
            </div>
            <div class="modal-body">
                <form method="post" onsubmit="return validateRequestForm(event)">
                <input type="hidden" name="action" value="submit_request">

                <label class="form-label" for="requested_feature">Requested Feature <span class="required">*</span></label>
                <select id="requested_feature" name="requested_feature" class="form-input">
                    <option value="">Select a feature</option>
                    <?php foreach ($requestableFeatures as $key => $label): ?>
                    <option value="<?php echo esc($key); ?>"><?php echo esc($label); ?></option>
                    <?php endforeach; ?>
                </select>
                <span id="req-err-feature" class="field-error"></span>

                <label class="form-label" for="message" style="margin-top:16px;">Reason <span class="required">*</span></label>
                <textarea id="message" name="message" rows="4" class="form-input" placeholder="Explain why you need this access..." style="resize:vertical;"></textarea>
                <span id="req-err-message" class="field-error"></span>

                <div class="modal-footer">
                    <button type="button" onclick="closeRequestModal()" class="btn-ghost">Cancel</button>
                    <button type="submit" class="btn-primary">Add Request</button>
                </div>
            </form>
            </div>
        </div>
    </div>
    <?php endif; ?>

    <!-- Req Confirm Modal -->
    <?php if ($is_privileged): ?>
    <div id="reqConfirmModal" class="modal-backdrop" onclick="if(event.target===this)closeReqConfirm()">
        <div class="modal-box" style="border-radius:18px;overflow:hidden;max-width:400px;">
            <div class="modal-header">
                <h3 class="modal-title" id="reqConfirmTitle">Confirm Action</h3>
                <button type="button" onclick="closeReqConfirm()" class="modal-close">&times;</button>
            </div>
            <div class="modal-body" style="text-align:center;">
                <div id="reqConfirmIcon" class="modal-icon"></div>
                <p id="reqConfirmMsg" style="margin-top:10px;font-size:14px;color:#374151;"></p>
            </div>
            <div class="modal-footer">
                <button type="button" onclick="closeReqConfirm()" class="btn-ghost">Cancel</button>
                <form method="post" id="reqConfirmForm" style="display:inline;">
                    <input type="hidden" name="action" value="review_request">
                    <input type="hidden" name="request_id" id="reqConfirmRequestId">
                    <input type="hidden" name="review_action" id="reqConfirmAction">
                    <button type="submit" id="reqConfirmBtn" class="btn-primary">Confirm</button>
                </form>
            </div>
        </div>
    </div>
    <?php endif; ?>

    <!-- Change Role Modal -->
    <?php if ($is_privileged): ?>
    <div id="changeRoleModal" class="modal-backdrop" onclick="if(event.target===this)closeChangeRoleModal()">
        <div class="modal-box" style="border-radius:18px;overflow:hidden;max-width:400px;">
            <div class="modal-header">
                <h3 class="modal-title">Change Role</h3>
                <button type="button" onclick="closeChangeRoleModal()" class="modal-close">&times;</button>
            </div>
            <div class="modal-body">
                <p id="changeRoleMsg" style="font-size:14px;color:#374151;margin-bottom:16px;"></p>
                <form method="post" id="changeRoleForm">
                    <input type="hidden" name="action" value="change_role">
                    <input type="hidden" name="request_id" id="changeRoleRequestId">
                    <label class="form-label" for="changeRoleSelect">New Role <span class="required">*</span></label>
                    <select name="new_role" id="changeRoleSelect" class="form-input" style="margin-bottom:20px;">
                        <option value="user">Member (user)</option>
                        <option value="admin">Admin</option>
                        <option value="super_admin">Super Admin</option>
                    </select>
                    <div class="modal-footer">
                        <button type="button" onclick="closeChangeRoleModal()" class="btn-ghost">Cancel</button>
                        <button type="submit" class="btn-primary">Change Role</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
    <?php endif; ?>

    <!-- Js Path -->
    <script src="../../../js/dashboard.js?v=<?php echo time(); ?>"></script>
</body>

</html>