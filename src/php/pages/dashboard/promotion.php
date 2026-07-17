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
$is_admin       = hasRole('admin');
$is_privileged  = $is_super_admin || $is_admin; // admin or super_admin can see all requests
$current_role_level = getRoleLevel($role);
$flash = $_SESSION['promo_flash'] ?? null;
unset($_SESSION['promo_flash']);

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

        $check = $pdo_conn->prepare(
            "SELECT id FROM promotion_requests
             WHERE user_id = :user_id AND requested_role = :role AND status = 'pending'
             LIMIT 1"
        );
        $check->bindValue(':user_id', (string)($_SESSION['user_id'] ?? ''));
        $check->bindValue(':role', $requested_role);
        $check->execute();

        if ($check->fetchColumn()) {
            $_SESSION['promo_flash'] = ['type' => 'error', 'message' => 'You already have a pending promotion request for this role.'];
            header('Location: ' . $_SERVER['PHP_SELF']);
            exit;
        }

        $user_id = (string)($_SESSION['user_id'] ?? '');
        $username = (string)($_SESSION['username'] ?? '');
        $full_name = trim((string)($_SESSION['first_name'] ?? '') . ' ' . (string)($_SESSION['last_name'] ?? ''));

        $stmt = $pdo_conn->prepare(
            "INSERT INTO promotion_requests (user_id, username, full_name, current_role, requested_role, reason, status)
             VALUES (:user_id, :username, :full_name, :current_role, :requested_role, :reason, 'pending')"
        );
        $stmt->bindValue(':user_id', $user_id);
        $stmt->bindValue(':username', $username);
        $stmt->bindValue(':full_name', $full_name !== '' ? $full_name : null);
        $stmt->bindValue(':current_role', $role);
        $stmt->bindValue(':requested_role', $requested_role);
        $stmt->bindValue(':reason', $reason !== '' ? $reason : null);
        $stmt->execute();

        $_SESSION['promo_flash'] = ['type' => 'success', 'message' => 'Your promotion request has been submitted.'];
        header('Location: ' . $_SERVER['PHP_SELF']);
        exit;
    }

    if ($action === 'change_role_direct' && $is_super_admin) {
        $target_user_id  = trim($_POST['target_user_id'] ?? '');
        $new_role        = trim($_POST['new_role'] ?? '');

        if (empty($target_user_id) || !isset($roleOptions[$new_role])) {
            $_SESSION['promo_flash'] = ['type' => 'error', 'message' => 'Invalid user or role.'];
            header('Location: ' . $_SERVER['PHP_SELF']);
            exit;
        }

        $stmt = $pdo_conn->prepare("UPDATE signup SET role = :role WHERE id = :id AND is_deleted = 0");
        $stmt->bindValue(':role', $new_role);
        $stmt->bindValue(':id', $target_user_id);
        $stmt->execute();

        $_SESSION['promo_flash'] = [
            'type'    => $stmt->rowCount() > 0 ? 'success' : 'error',
            'message' => $stmt->rowCount() > 0 ? 'Role changed successfully.' : 'User not found.',
        ];
        header('Location: ' . $_SERVER['PHP_SELF']);
        exit;
    }

    if ($action === 'review_request' && $is_super_admin) {
        $request_id = (int)($_POST['request_id'] ?? 0);
        $review_action = trim($_POST['review_action'] ?? '');

        if ($request_id <= 0 || !in_array($review_action, ['approved', 'rejected'], true)) {
            $_SESSION['promo_flash'] = ['type' => 'error', 'message' => 'Invalid review action.'];
            header('Location: ' . $_SERVER['PHP_SELF']);
            exit;
        }

        $stmt = $pdo_conn->prepare(
            "UPDATE promotion_requests
             SET status = :status,
                 reviewed_by = :reviewed_by,
                 reviewed_at = :reviewed_at
             WHERE id = :id AND status = 'pending'"
        );
        $stmt->bindValue(':status', $review_action);
        $stmt->bindValue(':reviewed_by', (string)($_SESSION['username'] ?? 'super_admin'));
        $stmt->bindValue(':reviewed_at', date('Y-m-d H:i:s'));
        $stmt->bindValue(':id', $request_id, PDO::PARAM_INT);
        $stmt->execute();

        if ($stmt->rowCount() > 0 && $review_action === 'approved') {
            $req_stmt = $pdo_conn->prepare("SELECT requested_role FROM promotion_requests WHERE id = :id");
            $req_stmt->bindValue(':id', $request_id, PDO::PARAM_INT);
            $req_stmt->execute();
            $req_data = $req_stmt->fetch(PDO::FETCH_ASSOC);

            if ($req_data) {
                $update_user = $pdo_conn->prepare("UPDATE signup SET role = :role WHERE id = :user_id");
                $update_user->bindValue(':role', $req_data['requested_role']);
                $update_user->bindValue(':user_id', (string)($_POST['user_id'] ?? ''));
                $update_user->execute();
            }
        }

        $_SESSION['promo_flash'] = [
            'type' => $stmt->rowCount() > 0 ? 'success' : 'error',
            'message' => $stmt->rowCount() > 0 ? 'Promotion request processed successfully.' : 'Request was already handled or no longer pending.'
        ];
        header('Location: ' . $_SERVER['PHP_SELF']);
        exit;
    }
}

$requests = [];
if ($is_privileged) {
    $stmt = $pdo_conn->query(
        "SELECT id, user_id, username, full_name, current_role, requested_role, reason, status, reviewed_by, reviewed_at, created_at
         FROM promotion_requests
         ORDER BY CASE status WHEN 'pending' THEN 0 WHEN 'approved' THEN 1 ELSE 2 END, created_at DESC"
    );
    $requests = $stmt->fetchAll(PDO::FETCH_ASSOC);

    if ($is_super_admin) {
        // Only super admin needs the user list for direct role change
        $users_stmt = $pdo_conn->query(
            "SELECT id, first_name, last_name, username, role FROM signup WHERE is_deleted = 0 ORDER BY first_name, last_name"
        );
        $all_users = $users_stmt->fetchAll(PDO::FETCH_ASSOC);
    }
} else {
    $stmt = $pdo_conn->prepare(
        "SELECT id, current_role, requested_role, reason, status, reviewed_by, reviewed_at, created_at
         FROM promotion_requests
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
    <title>Promotion Requests</title>

</head>

<body>

    <div id="layout">
        <!-- Top Bar -->
        <header id="topbar">
            <button onclick="toggleSidebar()" style="background:none;border:none;cursor:pointer;padding:4px;margin-right:12px;">
                <svg width="22" height="22" fill="none" stroke="#fff" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h16M4 18h16" />
                </svg>
            </button>
            <span style="color:#fff;font-weight:600;font-size:15px;">Prem Fitness Gym</span>
        </header>
        <div id="page-body">

            <!-- Path Sidebar -->
            <aside id="sidebar">
                <?php require_once __DIR__ . '/../../components/navbar/nav_dash.php' ?>
            </aside>

            <!-- Main Content -->
            <main id="main-content">
                <h2 style="font-size:24px;font-weight:700;margin-bottom:6px;">Promotion Requests</h2>
                <p style="color:#9ca3af;">Request a role upgrade or review promotion workflow.</p>

                <?php if ($flash): ?>
                <div style="margin:16px 0;padding:12px 14px;border-radius:10px;font-size:13px;font-weight:600;color:<?php echo $flash['type'] === 'success' ? '#166534' : '#991b1b'; ?>;background:<?php echo $flash['type'] === 'success' ? '#dcfce7' : '#fee2e2'; ?>;border:1px solid <?php echo $flash['type'] === 'success' ? '#86efac' : '#fecaca'; ?>;">
                    <?php echo esc($flash['message']); ?>
                </div>
                <?php endif; ?>



                <?php if ($role === 'user' || $role === 'admin'): ?>
                <section style="background:#fff;border:1px solid #e5e7eb;border-radius:14px;padding:20px;margin-top:20px;box-shadow:0 10px 30px rgba(0,0,0,0.04);">
                    <div style="display:flex;flex-wrap:wrap;justify-content:space-between;gap:12px;align-items:flex-start;">
                        <div style="max-width:620px;">
                            <h3 style="font-size:18px;font-weight:700;color:#111827;margin-bottom:8px;">Request a role upgrade</h3>
                            <p style="color:#6b7280;font-size:13px;line-height:1.6;">Choose the role you wish to be promoted to and explain your reasons. A Super Admin will review and approve or reject your request.</p>
                        </div>
                        <div style="padding:10px 14px;border-radius:999px;background:#f9fafb;border:1px solid #e5e7eb;color:#6b7280;font-size:12px;font-weight:600;">Your current role: <?php echo esc($roleOptions[$role] ?? $role); ?></div>
                    </div>
                    <div style="margin-top:16px;">
                        <button onclick="openPromoModal()" style="padding:10px 16px;border:none;border-radius:10px;background:#7f1d1d;color:#fff;font-size:13px;font-weight:700;cursor:pointer;">+ Submit Request</button>
                    </div>
                </section>
                <?php endif; ?>

                <section style="margin-top:22px;">
                    <!-- Toolbar: filters + search — all inline grouped -->
                    <div style="display:flex;align-items:center;gap:8px;margin-bottom:12px;flex-wrap:nowrap;width:100%;">
                        <?php if ($is_super_admin): ?>
                        <button onclick="openRoleModal(null,null,null)" style="padding:7px 14px;border:none;border-radius:8px;background:#7f1d1d;color:#fff;font-size:13px;font-weight:700;cursor:pointer;white-space:nowrap;">+ Change User Role</button>
                        <?php endif; ?>
                        <div style="position:relative;flex:1;min-width:120px;">
                            <svg style="position:absolute;left:9px;top:50%;transform:translateY(-50%);width:13px;height:13px;color:#9ca3af;" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-4.35-4.35M17 11A6 6 0 115 11a6 6 0 0112 0z"/>
                            </svg>
                            <input id="promo-search" type="text" placeholder="Search..." oninput="filterPromos()"
                                style="padding:7px 10px 7px 28px;border:1px solid #000;border-radius:8px;font-size:13px;outline:none;width:100%;">
                        </div>
                        <?php if ($is_privileged): ?>
                        <select id="promo-filter-status" onchange="filterPromos()" style="padding:7px 10px;border:1px solid #d1d5db;border-radius:8px;font-size:13px;outline:none;">
                            <option value="">All Status</option>
                            <option value="pending">Pending</option>
                            <option value="approved">Approved</option>
                            <option value="rejected">Rejected</option>
                        </select>
                        <select id="promo-filter-role" onchange="filterPromos()" style="padding:7px 10px;border:1px solid #d1d5db;border-radius:8px;font-size:13px;outline:none;">
                            <option value="">All Roles</option>
                            <option value="member">Member</option>
                            <option value="admin">Admin</option>
                            <option value="super_admin">Super Admin</option>
                        </select>
                        <?php endif; ?>
                        <?php if ($role === 'user' || $role === 'admin'): ?>
                        <button onclick="openPromoModal()" title="Submit Request" style="padding:7px 12px;border:none;border-radius:8px;background:#7f1d1d;color:#fff;font-size:15px;font-weight:700;cursor:pointer;line-height:1;">+</button>
                        <?php endif; ?>
                        <span id="promo-count" style="display:none;"></span>
                    </div>

                    <div style="background:#fff;border:1px solid #e5e7eb;border-radius:14px;overflow:hidden;">
                        <!-- Table header bar: title left, rows per page static text right -->
                        <div style="display:flex;align-items:center;justify-content:space-between;padding:10px 16px;border-bottom:1px solid #e5e7eb;">
                            <span style="font-size:13px;font-weight:700;color:#111827;"><?php echo $is_privileged ? 'Promotion Requests' : 'My Promotion Requests'; ?></span>
                            <span id="promo-rpp-label" style="font-size:12px;color:#6b7280;">Rows per page: 5</span>
                        </div>
                        <div style="overflow-x:auto;">
                            <table style="width:100%;border-collapse:collapse;font-size:13px;">
                                <thead>
                                    <tr style="background:#f9fafb;color:#6b7280;text-transform:uppercase;font-size:11px;letter-spacing:.05em;">
                                        <?php if ($is_privileged): ?>
                                        <th style="padding:12px 16px;text-align:left;">User</th>
                                        <?php endif; ?>
                                        <th style="padding:12px 16px;text-align:left;">Current Role</th>
                                        <th style="padding:12px 16px;text-align:left;">Requested Role</th>
                                        <th style="padding:12px 16px;text-align:left;">Reason</th>
                                        <th style="padding:12px 16px;text-align:left;">Status</th>
                                        <th style="padding:12px 16px;text-align:left;">Created</th>
                                        <?php if ($is_super_admin): ?>
                                        <th style="padding:12px 16px;text-align:center;">Actions</th>
                                        <?php endif; ?>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php if (empty($requests)): ?>
                                    <tr>
                                        <td colspan="<?php echo $is_super_admin ? '7' : ($is_admin ? '6' : '5'); ?>" style="padding:38px;text-align:center;color:#6b7280;">No requests found.</td>
                                    </tr>
                                    <?php else: ?>
                                        <?php foreach ($requests as $request): ?>
                                        <?php $style = statusStyles($request['status'] ?? 'pending'); ?>
                                        <tr class="promo-row"
                                            data-status="<?php echo esc($request['status'] ?? 'pending'); ?>"
                                            data-requested="<?php echo esc(strtolower($request['requested_role'] ?? '')); ?>"
                                            data-text="<?php echo esc(strtolower(($request['full_name'] ?? '') . ' ' . ($request['username'] ?? '') . ' ' . ($request['current_role'] ?? '') . ' ' . ($request['requested_role'] ?? ''))); ?>"
                                            style="border-top:1px solid #e5e7eb;">
                                            <?php if ($is_privileged): ?>
                                            <td style="padding:14px 16px;color:#111827;">
                                                <div style="font-weight:700;"><?php echo esc($request['full_name'] ?: $request['username']); ?></div>
                                                <div style="font-size:12px;color:#6b7280;">@<?php echo esc($request['username']); ?></div>
                                            </td>
                                            <?php endif; ?>
                                            <td style="padding:14px 16px;color:#111827;font-weight:600;">
                                                <?php echo esc($roleOptions[$request['current_role']] ?? $request['current_role']); ?>
                                            </td>
                                            <td style="padding:14px 16px;color:#111827;font-weight:600;">
                                                <?php echo esc($roleOptions[$request['requested_role']] ?? $request['requested_role']); ?>
                                            </td>
                                            <td style="padding:14px 16px;color:#6b7280;max-width:320px;">
                                                <?php echo esc($request['reason'] ?: 'No reason provided.'); ?>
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
                                            <?php if ($is_super_admin): ?>
                                            <td style="padding:14px 16px;text-align:center;white-space:nowrap;">
                                                <?php if (($request['status'] ?? 'pending') === 'pending'): ?>
                                                <form method="post" style="display:inline-block;margin-right:6px;">
                                                    <input type="hidden" name="action" value="review_request">
                                                    <input type="hidden" name="request_id" value="<?php echo esc($request['id']); ?>">
                                                    <input type="hidden" name="user_id" value="<?php echo esc($request['user_id']); ?>">
                                                    <input type="hidden" name="review_action" value="approved">
                                                    <button type="submit" style="padding:8px 12px;border:none;border-radius:8px;background:#059669;color:#fff;font-size:12px;font-weight:700;cursor:pointer;">Approve</button>
                                                </form>
                                                <form method="post" style="display:inline-block;margin-right:6px;">
                                                    <input type="hidden" name="action" value="review_request">
                                                    <input type="hidden" name="request_id" value="<?php echo esc($request['id']); ?>">
                                                    <input type="hidden" name="user_id" value="<?php echo esc($request['user_id']); ?>">
                                                    <input type="hidden" name="review_action" value="rejected">
                                                    <button type="submit" style="padding:8px 12px;border:1px solid #fecaca;border-radius:8px;background:#fff;color:#dc2626;font-size:12px;font-weight:700;cursor:pointer;">Reject</button>
                                                </form>
                                                <?php else: ?>
                                                <span style="color:#9ca3af;font-size:12px;margin-right:6px;">No actions</span>
                                                <?php endif; ?>
                                                <!-- Change Role button always visible for super admin -->
                                                <button
                                                    onclick="openRoleModal('<?php echo esc($request['user_id']); ?>','<?php echo esc($request['full_name'] ?: $request['username']); ?>','<?php echo esc($request['current_role']); ?>')"
                                                    style="padding:8px 12px;border:1px solid #dbeafe;border-radius:8px;background:#fff;color:#1d4ed8;font-size:12px;font-weight:700;cursor:pointer;">
                                                    Change Role
                                                </button>
                                            </td>
                                            <?php endif; ?>
                                        </tr>
                                        <?php endforeach; ?>
                                    <?php endif; ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                    <div style="margin-top:0;padding:10px 16px;background:#fff;border:1px solid #e5e7eb;border-top:none;border-radius:0 0 14px 14px;display:flex;align-items:center;justify-content:space-between;gap:10px;flex-wrap:wrap;">
                        <span id="promo-page-info" style="font-size:12px;color:#6b7280;"></span>
                        <div id="promo-pager-btns" style="display:flex;align-items:center;gap:0;"></div>
                    </div>
                </section>

                <!-- Footer -->
                <?php require_once __DIR__ . '/../../components/footer/footer.php' ?>

            </main>
        </div>

    </div>
    <!-- Change Role Modal (super admin only) -->
    <?php if ($is_super_admin): ?>
    <div id="roleModal" onclick="if(event.target===this)closeRoleModal()" style="display:none;position:fixed;inset:0;z-index:9999;background:rgba(0,0,0,0.5);align-items:center;justify-content:center;">
        <div style="background:#fff;border-radius:16px;padding:28px;width:100%;max-width:440px;box-shadow:0 20px 60px rgba(0,0,0,0.2);">
            <h3 style="font-size:18px;font-weight:700;color:#111827;margin:0 0 4px;">Change User Role</h3>
            <p style="font-size:13px;color:#6b7280;margin:0 0 20px;">Directly assign a new role to a user.</p>

            <form method="post">
                <input type="hidden" name="action" value="change_role_direct">
                <input type="hidden" name="target_user_id" id="modal-user-id">

                <label style="display:block;font-size:13px;font-weight:600;color:#374151;margin-bottom:6px;">User</label>
                <select id="modal-user-select" onchange="onUserSelect(this)" style="width:100%;padding:11px 12px;border:1px solid #d1d5db;border-radius:10px;background:#fff;color:#374151;font-size:13px;margin-bottom:16px;">
                    <option value="">— Select a user —</option>
                    <?php foreach ($all_users as $u):
                        $uName = trim($u['first_name'] . ' ' . $u['last_name']) ?: $u['username'];
                    ?>
                    <option value="<?php echo esc($u['id']); ?>"
                            data-role="<?php echo esc($u['role']); ?>"
                            data-name="<?php echo esc($uName); ?>">
                        <?php echo esc($uName); ?> (@<?php echo esc($u['username']); ?>) — <?php echo esc($roleOptions[$u['role']] ?? $u['role']); ?>
                    </option>
                    <?php endforeach; ?>
                </select>

                <!-- User info pill — shown after selection -->
                <div id="modal-user-info" style="display:none;background:#f9fafb;border:1px solid #e5e7eb;border-radius:10px;padding:12px 14px;margin-bottom:16px;display:none;align-items:center;gap:12px;">
                    <div id="modal-initials" style="width:40px;height:40px;border-radius:50%;background:#7f1d1d;color:#fff;display:flex;align-items:center;justify-content:center;font-size:14px;font-weight:700;flex-shrink:0;"></div>
                    <div>
                        <div id="modal-name" style="font-weight:700;color:#111827;font-size:14px;"></div>
                        <div id="modal-current-role" style="font-size:12px;color:#6b7280;margin-top:2px;"></div>
                    </div>
                </div>

                <label style="display:block;font-size:13px;font-weight:600;color:#374151;margin-bottom:6px;">New Role</label>
                <select name="new_role" id="modal-role-select" style="width:100%;padding:11px 12px;border:1px solid #d1d5db;border-radius:10px;background:#fff;color:#374151;font-size:13px;margin-bottom:20px;">
                    <?php foreach ($roleOptions as $key => $label): ?>
                    <option value="<?php echo esc($key); ?>"><?php echo esc($label); ?></option>
                    <?php endforeach; ?>
                </select>

                <div style="display:flex;gap:10px;justify-content:flex-end;">
                    <button type="button" onclick="closeRoleModal()" style="padding:10px 18px;border:1px solid #e5e7eb;border-radius:10px;background:#fff;color:#374151;font-size:13px;font-weight:600;cursor:pointer;">Cancel</button>
                    <button type="submit" id="modal-submit-btn" disabled style="padding:10px 18px;border:none;border-radius:10px;background:#7f1d1d;color:#fff;font-size:13px;font-weight:700;cursor:pointer;opacity:0.5;">Save Role</button>
                </div>
            </form>
        </div>
    </div>

    <script>
    var roleLabels = <?php echo json_encode($roleOptions); ?>;

    function openRoleModal(userId, fullName, currentRole) {
        var sel = document.getElementById('modal-user-select');
        var btn = document.getElementById('modal-submit-btn');
        sel.value = userId || '';
        document.getElementById('modal-user-id').value = userId || '';
        if (userId) {
            updateModalInfo(fullName, currentRole);
            btn.disabled = false; btn.style.opacity = '1';
        } else {
            document.getElementById('modal-user-info').style.display = 'none';
            btn.disabled = true; btn.style.opacity = '0.5';
        }
        if (currentRole) document.getElementById('modal-role-select').value = currentRole;
        document.getElementById('roleModal').style.display = 'flex';
    }

    function onUserSelect(sel) {
        var opt = sel.options[sel.selectedIndex];
        var btn = document.getElementById('modal-submit-btn');
        document.getElementById('modal-user-id').value = opt.value;
        if (opt.value) {
            updateModalInfo(opt.dataset.name, opt.dataset.role);
            document.getElementById('modal-role-select').value = opt.dataset.role;
            btn.disabled = false; btn.style.opacity = '1';
        } else {
            document.getElementById('modal-user-info').style.display = 'none';
            btn.disabled = true; btn.style.opacity = '0.5';
        }
    }

    function updateModalInfo(name, role) {
        var initials = (name || '?').split(' ').map(function(w){ return w.charAt(0); }).slice(0,2).join('').toUpperCase();
        document.getElementById('modal-initials').textContent = initials;
        document.getElementById('modal-name').textContent = name || '';
        document.getElementById('modal-current-role').textContent = 'Current role: ' + (roleLabels[role] || role);
        var info = document.getElementById('modal-user-info');
        info.style.display = 'flex';
    }

    function closeRoleModal() {
        document.getElementById('roleModal').style.display = 'none';
    }
    </script>
    <?php endif; ?>

    <?php if ($role === 'user' || $role === 'admin'): ?>
    <!-- Submit Promotion Request Modal (member only) -->
    <div id="promoModal" onclick="if(event.target===this)closePromoModal()" style="display:none;position:fixed;inset:0;z-index:9999;background:rgba(0,0,0,0.5);align-items:center;justify-content:center;">
        <div style="background:#fff;border-radius:16px;padding:28px;width:100%;max-width:480px;box-shadow:0 20px 60px rgba(0,0,0,0.2);">
            <div style="display:flex;align-items:center;justify-content:space-between;margin-bottom:4px;">
                <h3 style="font-size:18px;font-weight:700;color:#111827;margin:0;">Request a Role Upgrade</h3>
                <button onclick="closePromoModal()" style="background:none;border:none;cursor:pointer;color:#6b7280;font-size:20px;line-height:1;padding:0 4px;">&times;</button>
            </div>
            <p style="font-size:13px;color:#6b7280;margin:0 0 20px;">Choose the role you wish to be promoted to and explain your reasons. A Super Admin will review your request.</p>
            <form method="post">
                <input type="hidden" name="action" value="submit_request">

                <label style="display:block;font-size:13px;font-weight:600;color:#374151;margin-bottom:6px;">Requested Role</label>
                <select name="requested_role" style="width:100%;padding:11px 12px;border:1px solid #d1d5db;border-radius:10px;background:#fff;color:#374151;font-size:13px;margin-bottom:16px;">
                    <option value="">Select a role</option>
                    <?php foreach ($roleOptions as $key => $label): ?>
                        <?php if (getRoleLevel($key) > $current_role_level): ?>
                        <option value="<?php echo esc($key); ?>"><?php echo esc($label); ?></option>
                        <?php endif; ?>
                    <?php endforeach; ?>
                </select>

                <label style="display:block;font-size:13px;font-weight:600;color:#374151;margin-bottom:6px;">Reason for Promotion</label>
                <textarea name="reason" rows="4" placeholder="Explain why you deserve this promotion..." style="width:100%;padding:11px 12px;border:1px solid #d1d5db;border-radius:10px;background:#fff;color:#374151;resize:vertical;font-size:13px;box-sizing:border-box;margin-bottom:20px;"></textarea>

                <div style="display:flex;gap:10px;justify-content:flex-end;">
                    <button type="button" onclick="closePromoModal()" style="padding:10px 18px;border:1px solid #e5e7eb;border-radius:10px;background:#fff;color:#374151;font-size:13px;font-weight:600;cursor:pointer;">Cancel</button>
                    <button type="submit" style="padding:10px 18px;border:none;border-radius:10px;background:#7f1d1d;color:#fff;font-size:13px;font-weight:700;cursor:pointer;">Submit Request</button>
                </div>
            </form>
        </div>
    </div>
    <script>
    function openPromoModal() {
        document.getElementById('promoModal').style.display = 'flex';
    }
    function closePromoModal() {
        document.getElementById('promoModal').style.display = 'none';
    }
    </script>
    <?php endif; ?>

    <!-- Js Path -->
    <script src="../../../js/dashboard.js?v=<?php echo time(); ?>"></script>
    <script>
    var promoCurrentPage = 1;

    function filterPromos() {
        promoCurrentPage = 1;
        renderPromos();
    }

    function renderPromos() {
        var q    = (document.getElementById('promo-search') ? document.getElementById('promo-search').value.toLowerCase() : '');
        var st   = (document.getElementById('promo-filter-status') ? document.getElementById('promo-filter-status').value : '');
        var rl   = (document.getElementById('promo-filter-role') ? document.getElementById('promo-filter-role').value.toLowerCase() : '');
        var rppEl = document.getElementById('promo-rows-per-page');
        var rpp  = rppEl ? parseInt(rppEl.value) : 5;
        var rows = Array.from(document.querySelectorAll('.promo-row'));

        var matched = rows.filter(function(row) {
            var matchQ  = !q  || row.dataset.text.includes(q);
            var matchSt = !st || row.dataset.status === st;
            var matchRl = !rl || row.dataset.requested === rl;
            return matchQ && matchSt && matchRl;
        });

        var total = matched.length;
        var totalPages = (rpp === 0) ? 1 : Math.max(1, Math.ceil(total / rpp));
        if (promoCurrentPage > totalPages) promoCurrentPage = totalPages;

        rows.forEach(function(row) { row.style.display = 'none'; });
        matched.forEach(function(row, i) {
            if (rpp === 0 || (i >= (promoCurrentPage - 1) * rpp && i < promoCurrentPage * rpp)) {
                row.style.display = '';
            }
        });

        var lbl = document.getElementById('promo-rpp-label');
        if (lbl) lbl.textContent = 'Rows per page: ' + (rpp === 0 ? 'All' : rpp);

        // Update page info
        var info = document.getElementById('promo-page-info');
        if (info) info.textContent = 'Page ' + promoCurrentPage + ' of ' + totalPages + ' (' + total + ' request' + (total !== 1 ? 's' : '') + ')';

        var pagerBtns = document.getElementById('promo-pager-btns');
        if (!pagerBtns) return;
        if (rpp === 0 || totalPages <= 1) { pagerBtns.innerHTML = ''; return; }

        var base   = 'display:flex;align-items:center;justify-content:center;width:36px;height:36px;background:#fff;color:#374151;border:1px solid #d1d5db;font-size:13px;font-weight:500;cursor:pointer;text-decoration:none;';
        var active = 'display:flex;align-items:center;justify-content:center;width:36px;height:36px;background:#fff;color:#7f1d1d;border:1px solid #d1d5db;font-size:13px;font-weight:700;cursor:pointer;text-decoration:none;';
        var svgL   = '<svg width="16" height="16" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="m15 19-7-7 7-7"/></svg>';
        var svgR   = '<svg width="16" height="16" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="m9 5 7 7-7 7"/></svg>';
        var html = '';
        var prevDis = promoCurrentPage === 1 ? 'pointer-events:none;opacity:.4;' : '';
        html += '<a href="#" onclick="promoGoPage(' + (promoCurrentPage-1) + ');return false;" style="' + base + 'border-radius:6px 0 0 6px;' + prevDis + '">' + svgL + '</a>';
        for (var p = 1; p <= totalPages; p++) {
            html += '<a href="#" onclick="promoGoPage(' + p + ');return false;" style="' + (p === promoCurrentPage ? active : base) + '"' + (p === promoCurrentPage ? ' aria-current="page"' : '') + '>' + p + '</a>';
        }
        var nextDis = promoCurrentPage === totalPages ? 'pointer-events:none;opacity:.4;' : '';
        html += '<a href="#" onclick="promoGoPage(' + (promoCurrentPage+1) + ');return false;" style="' + base + 'border-radius:0 6px 6px 0;' + nextDis + '">' + svgR + '</a>';
        pagerBtns.innerHTML = html;
    }

    function promoGoPage(p) {
        var rppEl = document.getElementById('promo-rows-per-page');
        var rpp = rppEl ? parseInt(rppEl.value) : 5;
        var q   = document.getElementById('promo-search') ? document.getElementById('promo-search').value.toLowerCase() : '';
        var st  = document.getElementById('promo-filter-status') ? document.getElementById('promo-filter-status').value : '';
        var rl  = document.getElementById('promo-filter-role') ? document.getElementById('promo-filter-role').value.toLowerCase() : '';
        var matched = Array.from(document.querySelectorAll('.promo-row')).filter(function(row) {
            return (!q || row.dataset.text.includes(q)) && (!st || row.dataset.status === st) && (!rl || row.dataset.requested === rl);
        });
        var totalPages = Math.max(1, Math.ceil(matched.length / rpp));
        promoCurrentPage = Math.min(Math.max(1, p), totalPages);
        renderPromos();
    }

    document.addEventListener('DOMContentLoaded', function() { renderPromos(); });
    </script>

</body>

</html>