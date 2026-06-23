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

                <?php if (!$is_super_admin): ?>
                <section style="background:#fff;border:1px solid #e5e7eb;border-radius:14px;padding:20px;margin-top:20px;box-shadow:0 10px 30px rgba(0,0,0,0.04);">
                    <div style="display:flex;flex-wrap:wrap;justify-content:space-between;gap:12px;align-items:flex-start;">
                        <div style="max-width:620px;">
                            <h3 style="font-size:18px;font-weight:700;color:#111827;margin-bottom:8px;">Request access to a feature</h3>
                            <p style="color:#6b7280;font-size:13px;line-height:1.6;">Choose the feature you need and add a short message. A Super Admin can approve or reject it from this same page.</p>
                        </div>
                        <div style="padding:10px 14px;border-radius:999px;background:#f9fafb;border:1px solid #e5e7eb;color:#6b7280;font-size:12px;font-weight:600;">Visible to members</div>
                    </div>

                    <form method="post" style="margin-top:18px;display:grid;grid-template-columns:1fr;gap:14px;max-width:720px;">
                        <input type="hidden" name="action" value="submit_request">

                        <label style="display:grid;gap:6px;font-size:13px;color:#374151;font-weight:600;">
                            Requested Feature
                            <select name="requested_feature" style="padding:11px 12px;border:1px solid #d1d5db;border-radius:10px;background:#fff;color:#374151;">
                                <option value="">Select a feature</option>
                                <?php foreach ($featureMap as $key => $label): ?>
                                <option value="<?php echo esc($key); ?>"><?php echo esc($label); ?></option>
                                <?php endforeach; ?>
                            </select>
                        </label>

                        <label style="display:grid;gap:6px;font-size:13px;color:#374151;font-weight:600;">
                            Message
                            <textarea name="message" rows="4" placeholder="Explain why you need this access..." style="padding:11px 12px;border:1px solid #d1d5db;border-radius:10px;background:#fff;color:#374151;resize:vertical;"></textarea>
                        </label>

                        <button type="submit" style="justify-self:start;padding:11px 16px;border:none;border-radius:10px;background:#7f1d1d;color:#fff;font-size:13px;font-weight:700;cursor:pointer;">Add Request</button>
                    </form>
                </section>
                <?php endif; ?>

                <section style="margin-top:22px;">
                    <div style="display:flex;align-items:center;justify-content:space-between;gap:12px;margin-bottom:12px;">
                        <h3 style="font-size:16px;font-weight:700;color:#111827;"><?php echo $is_super_admin ? 'Pending Requests' : 'My Requests'; ?></h3>
                        <span style="font-size:12px;color:#6b7280;"><?php echo count($requests); ?> record<?php echo count($requests) === 1 ? '' : 's'; ?></span>
                    </div>

                    <div style="background:#fff;border:1px solid #e5e7eb;border-radius:14px;overflow:hidden;">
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
                                        <tr style="border-top:1px solid #e5e7eb;">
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
                                                <form method="post" style="display:inline-block;">
                                                    <input type="hidden" name="action" value="review_request">
                                                    <input type="hidden" name="request_id" value="<?php echo esc($request['id']); ?>">
                                                    <input type="hidden" name="review_action" value="rejected">
                                                    <button type="submit" style="padding:8px 12px;border:1px solid #fecaca;border-radius:8px;background:#fff;color:#dc2626;font-size:12px;font-weight:700;cursor:pointer;">Reject</button>
                                                </form>
                                                <?php else: ?>
                                                <span style="color:#9ca3af;font-size:12px;">No actions</span>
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
                </section>

                <!-- Footer -->
                <?php require_once __DIR__ . '/../../components/footer/footer.php' ?>

            </main>
        </div>

    </div>
    <!-- Js Path -->
    <script src="../../../js/dashboard.js?v=<?php echo time(); ?>"></script>

</body>

</html>