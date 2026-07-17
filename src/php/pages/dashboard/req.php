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
$flash = $_SESSION['req_flash'] ?? null;
unset($_SESSION['req_flash']);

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
    'database_management' => 'Database Management',
    'trash'               => 'Trash',
    'settings'            => 'Settings',
];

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

    if ($action === 'grant_feature_direct' && $is_super_admin) {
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

    if ($action === 'review_request' && $is_super_admin) {
        $request_id = (int)($_POST['request_id'] ?? 0);
        $review_action = trim($_POST['review_action'] ?? '');

        if ($request_id <= 0 || !in_array($review_action, ['approved', 'rejected'], true)) {
            $_SESSION['req_flash'] = ['type' => 'error', 'message' => 'Invalid review action.'];
            header('Location: ' . $_SERVER['PHP_SELF']);
            exit;
        }

        $stmt = $pdo_conn->prepare(
            "UPDATE access_requests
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

        $_SESSION['req_flash'] = [
            'type' => $stmt->rowCount() > 0 ? 'success' : 'error',
            'message' => $stmt->rowCount() > 0 ? 'Request updated successfully.' : 'Request was already handled or no longer pending.'
        ];
        header('Location: ' . $_SERVER['PHP_SELF']);
        exit;
    }
}

$requests = [];
if ($is_super_admin) {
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
                <h2 style="font-size:24px;font-weight:700;margin-bottom:6px;">Access Requests</h2>
                <p style="color:#9ca3af;">Request access to protected features or review pending requests.</p>

                <?php if ($flash): ?>
                <div style="margin:16px 0;padding:12px 14px;border-radius:10px;font-size:13px;font-weight:600;color:<?php echo $flash['type'] === 'success' ? '#166534' : '#991b1b'; ?>;background:<?php echo $flash['type'] === 'success' ? '#dcfce7' : '#fee2e2'; ?>;border:1px solid <?php echo $flash['type'] === 'success' ? '#86efac' : '#fecaca'; ?>;">
                    <?php echo esc($flash['message']); ?>
                </div>
                <?php endif; ?>

                <section style="margin-top:22px;">
                    <!-- Toolbar: + button, search, filter — all inline grouped -->
                    <div style="display:flex;align-items:center;gap:8px;margin-bottom:12px;flex-wrap:nowrap;width:100%;">
                        <?php if ($is_super_admin): ?>
                        <button onclick="openGrantModal()" style="padding:7px 14px;border:none;border-radius:8px;background:#7f1d1d;color:#fff;font-size:13px;font-weight:700;cursor:pointer;white-space:nowrap;">+ Grant Feature Access</button>
                        <?php else: ?>
                        <button onclick="openRequestModal()" style="padding:7px 14px;border:none;border-radius:8px;background:#7f1d1d;color:#fff;font-size:13px;font-weight:700;cursor:pointer;white-space:nowrap;">+ Add Request</button>
                        <?php endif; ?>
                        <div style="position:relative;flex:1;min-width:120px;">
                            <svg style="position:absolute;left:9px;top:50%;transform:translateY(-50%);width:13px;height:13px;color:#9ca3af;" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-4.35-4.35M17 11A6 6 0 115 11a6 6 0 0112 0z"/>
                            </svg>
                            <input id="req-search" type="text" placeholder="Search..." oninput="filterRequests()"
                                style="padding:7px 10px 7px 28px;border:1px solid #d1d5db;border-radius:8px;font-size:13px;outline:none;width:100%;">
                        </div>
                        <?php if ($is_super_admin): ?>
                        <select id="req-filter-status" onchange="filterRequests()" style="padding:7px 10px;border:1px solid #d1d5db;border-radius:8px;font-size:13px;outline:none;">
                            <option value="">All Status</option>
                            <option value="pending">Pending</option>
                            <option value="approved">Approved</option>
                            <option value="rejected">Rejected</option>
                        </select>
                        <?php endif; ?>
                        <span id="req-count" style="display:none;"></span>
                    </div>

                    <div style="background:#fff;border:1px solid #e5e7eb;border-radius:14px;overflow:hidden;">
                        <!-- Table header bar: title left, rows per page static text right -->
                        <div style="display:flex;align-items:center;justify-content:space-between;padding:10px 16px;border-bottom:1px solid #e5e7eb;">
                            <span style="font-size:13px;font-weight:700;color:#111827;"><?php echo $is_super_admin ? 'Pending Requests' : 'My Requests'; ?></span>
                            <span id="req-rpp-label" style="font-size:12px;color:#6b7280;">Rows per page: 5</span>
                        </div>
                        <div style="overflow-x:auto;">
                            <table style="width:100%;border-collapse:collapse;font-size:13px;">
                                <thead>
                                    <tr style="background:#f9fafb;color:#6b7280;text-transform:uppercase;font-size:11px;letter-spacing:.05em;">
                                        <?php if ($is_super_admin): ?>
                                        <th style="padding:12px 16px;text-align:left;">User</th>
                                        <?php endif; ?>
                                        <th style="padding:12px 16px;text-align:left;">Feature</th>
                                        <th style="padding:12px 16px;text-align:left;">Message</th>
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
                                        <td colspan="<?php echo $is_super_admin ? '6' : '4'; ?>" style="padding:38px;text-align:center;color:#6b7280;">No requests found.</td>
                                    </tr>
                                    <?php else: ?>
                                        <?php foreach ($requests as $request): ?>
                                        <?php $style = statusStyles($request['status'] ?? 'pending'); ?>
                                        <tr class="req-row"
                                            data-status="<?php echo esc($request['status'] ?? 'pending'); ?>"
                                            data-text="<?php echo esc(strtolower(($request['full_name'] ?? '') . ' ' . ($request['username'] ?? '') . ' ' . ($featureMap[$request['requested_feature']] ?? $request['requested_feature']))); ?>"
                                            style="border-top:1px solid #e5e7eb;">
                                            <?php if ($is_super_admin): ?>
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
                                            <?php if ($is_super_admin): ?>
                                            <td style="padding:14px 16px;text-align:center;white-space:nowrap;">
                                                <?php if (($request['status'] ?? 'pending') === 'pending'): ?>
                                                <form method="post" style="display:inline-block;margin-right:6px;">
                                                    <input type="hidden" name="action" value="review_request">
                                                    <input type="hidden" name="request_id" value="<?php echo esc($request['id']); ?>">
                                                    <input type="hidden" name="review_action" value="approved">
                                                    <button type="submit" style="padding:8px 12px;border:none;border-radius:8px;background:#059669;color:#fff;font-size:12px;font-weight:700;cursor:pointer;">Approve</button>
                                                </form>
                                                <form method="post" style="display:inline-block;margin-right:6px;">
                                                    <input type="hidden" name="action" value="review_request">
                                                    <input type="hidden" name="request_id" value="<?php echo esc($request['id']); ?>">
                                                    <input type="hidden" name="review_action" value="rejected">
                                                    <button type="submit" style="padding:8px 12px;border:1px solid #fecaca;border-radius:8px;background:#fff;color:#dc2626;font-size:12px;font-weight:700;cursor:pointer;">Reject</button>
                                                </form>
                                                <?php else: ?>
                                                <span style="color:#9ca3af;font-size:12px;margin-right:6px;">No actions</span>
                                                <?php endif; ?>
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
    <!-- Grant Feature Modal (super admin only) -->
    <?php if ($is_super_admin): ?>
    <div id="grantModal" onclick="if(event.target===this)closeGrantModal()" style="display:none;position:fixed;inset:0;z-index:9999;background:rgba(0,0,0,0.5);align-items:center;justify-content:center;">
        <div style="background:#fff;border-radius:16px;padding:28px;width:100%;max-width:440px;box-shadow:0 20px 60px rgba(0,0,0,0.2);">
            <h3 style="font-size:18px;font-weight:700;color:#111827;margin:0 0 4px;">Grant Feature Access</h3>
            <p style="font-size:13px;color:#6b7280;margin:0 0 20px;">Directly grant a user access to a feature.</p>
            <form method="post">
                <input type="hidden" name="action" value="grant_feature_direct">
                <input type="hidden" name="target_user_id" id="modal-user-id">

                <label style="display:block;font-size:13px;font-weight:600;color:#374151;margin-bottom:6px;">User</label>
                <select id="modal-user-select" onchange="onUserSelect(this)" style="width:100%;padding:11px 12px;border:1px solid #d1d5db;border-radius:10px;background:#fff;color:#374151;font-size:13px;margin-bottom:16px;">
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

                <!-- User info pill -->
                <div id="modal-user-info" style="display:none;background:#f9fafb;border:1px solid #e5e7eb;border-radius:10px;padding:12px 14px;margin-bottom:16px;align-items:center;gap:12px;">
                    <div id="modal-initials" style="width:40px;height:40px;border-radius:50%;background:#7f1d1d;color:#fff;display:flex;align-items:center;justify-content:center;font-size:14px;font-weight:700;flex-shrink:0;"></div>
                    <div>
                        <div id="modal-name" style="font-weight:700;color:#111827;font-size:14px;"></div>
                        <div id="modal-user-role" style="font-size:12px;color:#6b7280;margin-top:2px;"></div>
                    </div>
                </div>

                <label style="display:block;font-size:13px;font-weight:600;color:#374151;margin-bottom:6px;">Feature to Grant</label>
                <select name="granted_feature" id="modal-feature-select" style="width:100%;padding:11px 12px;border:1px solid #d1d5db;border-radius:10px;background:#fff;color:#374151;font-size:13px;margin-bottom:20px;">
                    <option value="">— Select a feature —</option>
                    <?php foreach ($featureMap as $key => $label): ?>
                    <option value="<?php echo esc($key); ?>"><?php echo esc($label); ?></option>
                    <?php endforeach; ?>
                </select>

                <div style="display:flex;gap:10px;justify-content:flex-end;">
                    <button type="button" onclick="closeGrantModal()" style="padding:10px 18px;border:1px solid #e5e7eb;border-radius:10px;background:#fff;color:#374151;font-size:13px;font-weight:600;cursor:pointer;">Cancel</button>
                    <button type="submit" id="modal-submit-btn" disabled style="padding:10px 18px;border:none;border-radius:10px;background:#7f1d1d;color:#fff;font-size:13px;font-weight:700;cursor:pointer;opacity:0.5;">Grant Access</button>
                </div>
            </form>
        </div>
    </div>

    <script>
    var roleLabels = { user: 'Member', admin: 'Admin', super_admin: 'Super Admin' };

    function openGrantModal(userId, fullName, userRole) {
        var sel = document.getElementById('modal-user-select');
        var btn = document.getElementById('modal-submit-btn');
        sel.value = userId || '';
        document.getElementById('modal-user-id').value = userId || '';
        if (userId) {
            updateModalInfo(fullName, userRole);
            btn.disabled = false; btn.style.opacity = '1';
        } else {
            document.getElementById('modal-user-info').style.display = 'none';
            btn.disabled = true; btn.style.opacity = '0.5';
        }
        document.getElementById('grantModal').style.display = 'flex';
    }

    function onUserSelect(sel) {
        var opt = sel.options[sel.selectedIndex];
        var btn = document.getElementById('modal-submit-btn');
        document.getElementById('modal-user-id').value = opt.value;
        if (opt.value) {
            updateModalInfo(opt.dataset.name, opt.dataset.role);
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
        document.getElementById('modal-user-role').textContent = 'Role: ' + (roleLabels[role] || role);
        document.getElementById('modal-user-info').style.display = 'flex';
    }

    function closeGrantModal() {
        document.getElementById('grantModal').style.display = 'none';
    }
    </script>
    <?php endif; ?>

    <?php if (!$is_super_admin): ?>
    <!-- Add Request Modal (member only) -->
    <div id="requestModal" onclick="if(event.target===this)closeRequestModal()" style="display:none;position:fixed;inset:0;z-index:9999;background:rgba(0,0,0,0.5);align-items:center;justify-content:center;">
        <div style="background:#fff;border-radius:16px;padding:28px;width:100%;max-width:480px;box-shadow:0 20px 60px rgba(0,0,0,0.2);">
            <div style="display:flex;align-items:center;justify-content:space-between;margin-bottom:4px;">
                <h3 style="font-size:18px;font-weight:700;color:#111827;margin:0;">Request Access to a Feature</h3>
                <button onclick="closeRequestModal()" style="background:none;border:none;cursor:pointer;color:#6b7280;font-size:20px;line-height:1;padding:0 4px;">&times;</button>
            </div>
            <p style="font-size:13px;color:#6b7280;margin:0 0 20px;">Choose the feature you need and add a short message. A Super Admin will review your request.</p>
            <form method="post">
                <input type="hidden" name="action" value="submit_request">

                <label style="display:block;font-size:13px;font-weight:600;color:#374151;margin-bottom:6px;">Requested Feature</label>
                <select name="requested_feature" style="width:100%;padding:11px 12px;border:1px solid #d1d5db;border-radius:10px;background:#fff;color:#374151;font-size:13px;margin-bottom:16px;">
                    <option value="">Select a feature</option>
                    <?php foreach ($featureMap as $key => $label): ?>
                    <option value="<?php echo esc($key); ?>"><?php echo esc($label); ?></option>
                    <?php endforeach; ?>
                </select>

                <label style="display:block;font-size:13px;font-weight:600;color:#374151;margin-bottom:6px;">Message</label>
                <textarea name="message" rows="4" placeholder="Explain why you need this access..." style="width:100%;padding:11px 12px;border:1px solid #d1d5db;border-radius:10px;background:#fff;color:#374151;resize:vertical;font-size:13px;box-sizing:border-box;margin-bottom:20px;"></textarea>

                <div style="display:flex;gap:10px;justify-content:flex-end;">
                    <button type="button" onclick="closeRequestModal()" style="padding:10px 18px;border:1px solid #e5e7eb;border-radius:10px;background:#fff;color:#374151;font-size:13px;font-weight:600;cursor:pointer;">Cancel</button>
                    <button type="submit" style="padding:10px 18px;border:none;border-radius:10px;background:#7f1d1d;color:#fff;font-size:13px;font-weight:700;cursor:pointer;">Add Request</button>
                </div>
            </form>
        </div>
    </div>
    <script>
    function openRequestModal() {
        document.getElementById('requestModal').style.display = 'flex';
    }
    function closeRequestModal() {
        document.getElementById('requestModal').style.display = 'none';
    }
    </script>
    <?php endif; ?>

    <!-- Js Path -->
    <script src="../../../js/dashboard.js?v=<?php echo time(); ?>"></script>
    <script>
    var reqCurrentPage = 1;

    function filterRequests() {
        reqCurrentPage = 1;
        renderRequests();
    }

    function renderRequests() {
        var q   = (document.getElementById('req-search') ? document.getElementById('req-search').value.toLowerCase() : '');
        var st  = (document.getElementById('req-filter-status') ? document.getElementById('req-filter-status').value : '');
        var rpp = parseInt((document.getElementById('req-rows-per-page') ? document.getElementById('req-rows-per-page').value : '5'));
        var rows = Array.from(document.querySelectorAll('.req-row'));

        var matched = rows.filter(function(row) {
            var matchQ  = !q  || row.dataset.text.includes(q);
            var matchSt = !st || row.dataset.status === st;
            return matchQ && matchSt;
        });

        var total = matched.length;
        var totalPages = (rpp === 0) ? 1 : Math.max(1, Math.ceil(total / rpp));
        if (reqCurrentPage > totalPages) reqCurrentPage = totalPages;

        rows.forEach(function(row) { row.style.display = 'none'; });
        matched.forEach(function(row, i) {
            if (rpp === 0 || (i >= (reqCurrentPage - 1) * rpp && i < reqCurrentPage * rpp)) {
                row.style.display = '';
            }
        });

        var countEl = document.getElementById('req-count');
        if (countEl) countEl.textContent = total + ' record' + (total !== 1 ? 's' : '');

        // Update page info
        var info = document.getElementById('req-page-info');
        if (info) info.textContent = 'Page ' + reqCurrentPage + ' of ' + totalPages + ' (' + total + ' request' + (total !== 1 ? 's' : '') + ')';

        // Update the top label
        var lbl = document.getElementById('req-rpp-label');
        if (lbl) lbl.textContent = 'Rows per page: ' + (rpp === 0 ? 'All' : rpp);

        // Pagination controls
        var pagerBtns = document.getElementById('req-pager-btns');
        if (!pagerBtns) return;
        if (rpp === 0 || totalPages <= 1) { pagerBtns.innerHTML = ''; return; }

        var base   = 'display:flex;align-items:center;justify-content:center;width:36px;height:36px;background:#fff;color:#374151;border:1px solid #d1d5db;font-size:13px;font-weight:500;cursor:pointer;text-decoration:none;';
        var active = 'display:flex;align-items:center;justify-content:center;width:36px;height:36px;background:#fff;color:#7f1d1d;border:1px solid #d1d5db;font-size:13px;font-weight:700;cursor:pointer;text-decoration:none;';
        var svgL   = '<svg width="16" height="16" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="m15 19-7-7 7-7"/></svg>';
        var svgR   = '<svg width="16" height="16" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="m9 5 7 7-7 7"/></svg>';
        var html = '';
        var prevDis = reqCurrentPage === 1 ? 'pointer-events:none;opacity:.4;' : '';
        html += '<a href="#" onclick="reqGoPage(' + (reqCurrentPage-1) + ');return false;" style="' + base + 'border-radius:6px 0 0 6px;' + prevDis + '">' + svgL + '</a>';
        for (var p = 1; p <= totalPages; p++) {
            html += '<a href="#" onclick="reqGoPage(' + p + ');return false;" style="' + (p === reqCurrentPage ? active : base) + '"' + (p === reqCurrentPage ? ' aria-current="page"' : '') + '>' + p + '</a>';
        }
        var nextDis = reqCurrentPage === totalPages ? 'pointer-events:none;opacity:.4;' : '';
        html += '<a href="#" onclick="reqGoPage(' + (reqCurrentPage+1) + ');return false;" style="' + base + 'border-radius:0 6px 6px 0;' + nextDis + '">' + svgR + '</a>';
        pagerBtns.innerHTML = html;
    }

    function reqGoPage(p) {
        var rpp = parseInt(document.getElementById('req-rows-per-page').value);
        var q   = document.getElementById('req-search') ? document.getElementById('req-search').value.toLowerCase() : '';
        var st  = document.getElementById('req-filter-status') ? document.getElementById('req-filter-status').value : '';
        var matched = Array.from(document.querySelectorAll('.req-row')).filter(function(row) {
            return (!q || row.dataset.text.includes(q)) && (!st || row.dataset.status === st);
        });
        var totalPages = Math.max(1, Math.ceil(matched.length / rpp));
        reqCurrentPage = Math.min(Math.max(1, p), totalPages);
        renderRequests();
    }

    document.addEventListener('DOMContentLoaded', function() { renderRequests(); });
    </script>
</body>

</html>