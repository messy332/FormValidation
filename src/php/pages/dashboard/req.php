<?php
session_start();
require_once __DIR__ . '/../../db/roles.php';
requireLogin();
requireSetupComplete($pdo_conn);
requireMinRole('super_admin');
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

    // Remove any records that used the removed 'admin_privileges' feature key
    $pdo_conn->exec("DELETE FROM access_requests WHERE requested_feature LIKE 'admin_privileges%'");
} catch (Throwable $e) {
    http_response_code(500);
    echo 'Failed to prepare access request storage.';
    exit;
}

$featureMap = [
    'user_management'     => 'User Management',
    'activity_logs'       => 'Activity Logs',
    'account_approvals'   => 'User Account Approvals',
    'gym_classes'         => 'Gym Classes',
    'payment_management'  => 'Payment Management',
    'access_requests'     => 'Access Control',
    'promotion_requests'  => 'Promotions',
    'database_management' => 'Database Management',
    'trash'               => 'Archive',
    'settings'            => 'Settings',
];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = trim($_POST['action'] ?? '');

    if ($action === 'grant_feature_direct' && $is_super_admin) {
        $target_user_id = trim($_POST['target_user_id'] ?? '');
        $feature        = trim($_POST['granted_feature'] ?? '');
        $privilege      = trim($_POST['granted_privilege'] ?? '');

        $allowed_privileges = ['view', 'add', 'edit', 'delete', 'block_unblock',
                               'view_all', 'view_admins_only', 'view_users_only', 'view_own_only'];
        if (empty($target_user_id) || !isset($featureMap[$feature]) || !in_array($privilege, $allowed_privileges)) {
            $_SESSION['req_flash'] = ['type' => 'error', 'message' => 'Invalid user, feature, or privilege.'];
            header('Location: ' . $_SERVER['PHP_SELF']);
            exit;
        }

        // Store as "feature:privilege" e.g. "user_management:edit"
        $requested_feature = $feature . ':' . $privilege;

        $u = $pdo_conn->prepare("SELECT username, first_name, last_name, role FROM signup WHERE id = :id AND is_deleted = 0 LIMIT 1");
        $u->bindValue(':id', $target_user_id);
        $u->execute();
        $uRow = $u->fetch(PDO::FETCH_ASSOC);

        if (!$uRow) {
            $_SESSION['req_flash'] = ['type' => 'error', 'message' => 'User not found.'];
            header('Location: ' . $_SERVER['PHP_SELF']);
            exit;
        }

        $dupCheck = $pdo_conn->prepare(
            "SELECT id FROM access_requests WHERE user_id = :user_id AND requested_feature = :feature AND status = 'approved' LIMIT 1"
        );
        $dupCheck->bindValue(':user_id', $target_user_id);
        $dupCheck->bindValue(':feature', $requested_feature);
        $dupCheck->execute();

        if ($dupCheck->fetchColumn()) {
            $featureName = ($featureMap[$feature] ?? $feature) . ' — ' . ucfirst($privilege);
            $userName    = trim($uRow['first_name'] . ' ' . $uRow['last_name']) ?: $uRow['username'];
            $_SESSION['req_flash'] = ['type' => 'error', 'message' => '"' . $featureName . '" has already been granted to ' . $userName . '.'];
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
        $stmt->bindValue(':feature',     $requested_feature);
        $stmt->bindValue(':message',     'Granted directly by super admin.');
        $stmt->bindValue(':reviewed_by', (string)($_SESSION['username'] ?? 'super_admin'));
        $stmt->bindValue(':reviewed_at', date('Y-m-d H:i:s'));
        $stmt->execute();

        $_SESSION['req_flash'] = ['type' => 'success', 'message' => 'Feature access granted successfully.'];
        header('Location: ' . $_SERVER['PHP_SELF']);
        exit;
    }

    if ($action === 'revoke_feature' && $is_super_admin) {
        $request_id = (int)($_POST['request_id'] ?? 0);
        if ($request_id <= 0) {
            $_SESSION['req_flash'] = ['type' => 'error', 'message' => 'Invalid request.'];
            header('Location: ' . $_SERVER['PHP_SELF']);
            exit;
        }

        $stmt = $pdo_conn->prepare("DELETE FROM access_requests WHERE id = :id AND status = 'approved'");
        $stmt->bindValue(':id', $request_id, PDO::PARAM_INT);
        $stmt->execute();

        $_SESSION['req_flash'] = [
            'type'    => $stmt->rowCount() > 0 ? 'success' : 'error',
            'message' => $stmt->rowCount() > 0 ? 'Access revoked successfully.' : 'Record not found.',
        ];
        header('Location: ' . $_SERVER['PHP_SELF']);
        exit;
    }
}

$requests = [];
$stmt = $pdo_conn->query(
    "SELECT id, user_id, username, full_name, role, requested_feature, message, reviewed_by, reviewed_at, created_at
     FROM access_requests
     WHERE status = 'approved'
     ORDER BY created_at DESC"
);
$requests = $stmt->fetchAll(PDO::FETCH_ASSOC);

$users_stmt = $pdo_conn->query(
    "SELECT id, first_name, last_name, username, role FROM signup WHERE is_deleted = 0 AND role != 'super_admin' ORDER BY first_name, last_name"
);
$all_users = $users_stmt->fetchAll(PDO::FETCH_ASSOC);

function esc($value) {
    return htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8');
}

// Helper: decode "feature:privilege" into a readable label
function featureLabel($raw, $featureMap) {
    if (strpos($raw, ':') !== false) {
        [$feat, $priv] = explode(':', $raw, 2);
        return ($featureMap[$feat] ?? $feat) . ' — ' . ucfirst($priv);
    }
    return $featureMap[$raw] ?? $raw;
}

// Build user access overview: each user and their approved features
$userAccessOverview = [];
if ($is_super_admin) {
    $usersStmt = $pdo_conn->query(
        "SELECT s.id, s.username, s.first_name, s.last_name, s.role,
                GROUP_CONCAT(ar.requested_feature ORDER BY ar.requested_feature SEPARATOR ',') AS granted_features
         FROM signup s
         LEFT JOIN access_requests ar ON ar.user_id = s.id AND ar.status = 'approved'
         WHERE s.is_deleted = 0
         GROUP BY s.id, s.username, s.first_name, s.last_name, s.role
         ORDER BY s.first_name, s.last_name"
    );
    $userAccessOverview = $usersStmt->fetchAll(PDO::FETCH_ASSOC);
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
    <title>Access Control</title>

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
                <h2 class="page-title">Access Control</h2>
                <p class="page-subtitle">Manage access requests and view each user's granted permissions.</p>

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

                <!-- Tabs -->
                <div style="display:flex;gap:0;border-bottom:2px solid #e5e7eb;margin-top:22px;margin-bottom:0;">
                    <button type="button" id="tab-requests" onclick="switchTab('requests')"
                        style="padding:10px 24px;border:none;background:none;font-weight:700;font-size:14px;cursor:pointer;border-bottom:3px solid #111827;margin-bottom:-2px;color:#111827;">
                        Access Control
                    </button>
                    <button type="button" id="tab-overview" onclick="switchTab('overview')"
                        style="padding:10px 24px;border:none;background:none;font-weight:700;font-size:14px;cursor:pointer;border-bottom:3px solid transparent;margin-bottom:-2px;color:#6b7280;">
                        User Access Overview
                    </button>
                </div>

                <!-- TAB: Access Requests -->
                <section id="panel-requests" style="margin-top:22px;">
                    <!-- Toolbar -->
                    <div class="toolbar-wrap" style="margin-bottom:12px;">
                        <button type="button" onclick="openGrantModal()" class="btn-primary">+ Grant Feature Access</button>
                        <div class="toolbar-search">
                            <svg fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-4.35-4.35M17 11A6 6 0 115 11a6 6 0 0112 0z"/>
                            </svg>
                            <input id="req-search" type="text" placeholder="Search name, username, feature..." oninput="filterRequests()" class="toolbar-input">
                        </div>
                        <div class="toolbar-date-group">
                            <label class="toolbar-date-label">From:</label>
                            <input id="req-date-from" type="date" oninput="filterRequests()" class="toolbar-date-input">
                        </div>
                        <div class="toolbar-date-group">
                            <label class="toolbar-date-label">To:</label>
                            <input id="req-date-to" type="date" oninput="filterRequests()" class="toolbar-date-input">
                        </div>
                    </div>

                    <div class="table-card">
                        <div class="table-card-header">
                            <span class="table-card-title">Granted Access</span>
                            <span class="table-card-meta">Rows per page: 5</span>
                        </div>
                        <div class="table-scroll">
                            <table class="data-table">
                                <thead>
                                    <tr>
                                        <th>User</th>
                                        <th>Feature</th>
                                        <th>Granted By</th>
                                        <th>Granted On</th>
                                        <th class="center">Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php if (empty($requests)): ?>
                                    <tr>
                                        <td colspan="5" style="padding:38px;text-align:center;color:#6b7280;">No granted access records found.</td>
                                    </tr>
                                    <?php else: ?>
                                        <?php foreach ($requests as $request): ?>
                                        <tr class="req-row"
                                            data-date="<?php echo esc(substr($request['created_at'], 0, 10)); ?>"
                                            data-text="<?php echo esc(strtolower(($request['full_name'] ?? '') . ' ' . ($request['username'] ?? '') . ' ' . ($featureMap[$request['requested_feature']] ?? $request['requested_feature']))); ?>"
                                            style="border-top:1px solid #e5e7eb;">
                                            <td style="padding:14px 16px;color:#111827;">
                                                <div style="font-weight:700;"><?php echo esc($request['full_name'] ?: $request['username']); ?></div>
                                                <div style="font-size:12px;color:#6b7280;">@<?php echo esc($request['username']); ?> · <?php echo esc($request['role']); ?></div>
                                            </td>
                                            <td style="padding:14px 16px;color:#111827;font-weight:600;">
                                                <?php echo esc(featureLabel($request['requested_feature'], $featureMap)); ?>
                                            </td>
                                            <td style="padding:14px 16px;color:#6b7280;">
                                                <?php echo esc($request['reviewed_by'] ?: '—'); ?>
                                            </td>
                                            <td style="padding:14px 16px;color:#6b7280;white-space:nowrap;">
                                                <?php echo esc(date('M d, Y h:i A', strtotime($request['created_at']))); ?>
                                            </td>
                                            <td style="padding:14px 16px;text-align:center;">
                                                <button type="button"
                                                    onclick="openRevokeModal(<?php echo esc($request['id']); ?>, '<?php echo esc(addslashes(featureLabel($request['requested_feature'], $featureMap))); ?>', '<?php echo esc(addslashes($request['full_name'] ?: $request['username'])); ?>')"
                                                    style="padding:8px 14px;border:1px solid #dc2626;border-radius:8px;background:#dc2626;color:#fff;font-size:12px;font-weight:700;cursor:pointer;">Revoke</button>
                                            </td>
                                        </tr>
                                        <?php endforeach; ?>
                                    <?php endif; ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                    <div id="req-pager" style="margin-top:0;padding:10px 16px;background:#fff;border:1px solid transparent;border-top:none;border-radius:0 0 14px 14px;display:flex;align-items:center;justify-content:space-between;gap:10px;flex-wrap:wrap;box-shadow:inset 0 2px 3px -2px rgba(69,10,10,.7),0 0 3px 1px rgba(69,10,10,.25);">
                        <span id="req-page-info" style="font-size:12px;color:#450a0a;"></span>
                        <div id="req-pager-btns" style="display:flex;align-items:center;gap:0;"></div>
                    </div>
                </section>

                <!-- TAB: User Access Overview -->
                <section id="panel-overview" style="margin-top:22px;display:none;">
                    <div class="toolbar-wrap" style="margin-bottom:12px;">
                        <div class="toolbar-search">
                            <svg fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-4.35-4.35M17 11A6 6 0 115 11a6 6 0 0112 0z"/>
                            </svg>
                            <input id="overview-search" type="text" placeholder="Search name, username, role, feature..." oninput="filterOverview()" class="toolbar-input">
                        </div>
                        <select id="overview-filter-role" onchange="filterOverview()" class="toolbar-select">
                            <option value="">All Roles</option>
                            <option value="user">Member</option>
                            <option value="admin">Admin</option>
                            <option value="super_admin">Super Admin</option>
                        </select>
                    </div>
                    <div class="table-card">
                        <div class="table-card-header">
                            <span class="table-card-title">User Access Overview</span>
                            <span class="table-card-meta">Rows per page: 5</span>
                        </div>
                        <div class="table-scroll">
                            <table class="data-table">
                                <thead>
                                    <tr>
                                        <th>User</th>
                                        <th>Role</th>
                                        <th>Granted Features</th>
                                        <th class="center">Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php if (empty($userAccessOverview)): ?>
                                    <tr>
                                        <td colspan="4" style="padding:38px;text-align:center;color:#6b7280;">No users found.</td>
                                    </tr>
                                    <?php else: ?>
                                        <?php
                                        $roleLabels = ['user' => 'Member', 'admin' => 'Admin', 'super_admin' => 'Super Admin'];
                                        $roleBadgeStyle = [
                                            'user'        => 'background:#eff6ff;color:#1d4ed8;',
                                            'admin'       => 'background:#fef9c3;color:#854d0e;',
                                            'super_admin' => 'background:#fce7f3;color:#9d174d;',
                                        ];

                                        // Default access every role has by nature (not stored in access_requests)
                                        $defaultAccess = [
                                            'user' => [
                                                'My Profile'           => ['View', 'Edit Personal Info'],
                                                'Settings'             => ['View', 'Change Password'],
                                                'My Class'             => ['View'],
                                                'My Progress'          => ['View'],
                                                'Payment Status'       => ['View'],
                                                'Activity Logs'        => ['View Own Only'],
                                            ],
                                            'admin' => [
                                                'My Profile'           => ['View', 'Edit Personal Info'],
                                                'Settings'             => ['View', 'Change Password'],
                                                'Dashboard'            => ['View'],
                                                'User Management'      => ['View', 'Edit', 'Block/Unblock', 'Delete (Request to Super Admin)'],
                                                'Activity Logs'        => ['View All (Admins & Users)'],
                                                'User Account Approvals' => ['View', 'Approve', 'Reject'],
                                                'Gym Classes'          => ['View', 'Edit', 'Delete (Request)'],
                                                'Payment Management'   => ['View', 'Edit', 'Delete (Request)'],
                                            ],
                                            'super_admin' => [], // super admin gets "Full Access" label
                                        ];

                                        foreach ($userAccessOverview as $uRow):
                                            $fullName = trim($uRow['first_name'] . ' ' . $uRow['last_name']) ?: $uRow['username'];
                                            $features = $uRow['granted_features'] ? explode(',', $uRow['granted_features']) : [];
                                            $featureLabels = array_map(fn($f) => featureLabel($f, $featureMap), $features);
                                            $badgeStyle = $roleBadgeStyle[$uRow['role']] ?? 'background:#f3f4f6;color:#374151;';
                                            $searchText = strtolower($fullName . ' ' . $uRow['username'] . ' ' . $uRow['role'] . ' ' . implode(' ', $featureLabels));

                                            // Build granted privileges grouped by feature label
                                            $grouped = [];
                                            foreach ($features as $fkey) {
                                                if (strpos($fkey, ':') !== false) {
                                                    [$feat, $priv] = explode(':', $fkey, 2);
                                                    $grouped[$featureMap[$feat] ?? $feat][] = ucfirst(str_replace('_', ' ', $priv));
                                                } else {
                                                    $grouped[$featureMap[$fkey] ?? $fkey][] = 'Access';
                                                }
                                            }

                                            $modalData = json_encode([
                                                'name'    => $fullName,
                                                'username'=> $uRow['username'],
                                                'role'    => $roleLabels[$uRow['role']] ?? $uRow['role'],
                                                'grouped' => $grouped,
                                                'default' => $defaultAccess[$uRow['role']] ?? [],
                                            ], JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_HEX_AMP);
                                        ?>
                                        <tr class="overview-row"
                                            data-role="<?php echo esc($uRow['role']); ?>"
                                            data-text="<?php echo esc($searchText); ?>"
                                            style="border-top:1px solid #e5e7eb;">
                                            <td style="padding:14px 16px;">
                                                <div style="font-weight:700;color:#111827;"><?php echo esc($fullName); ?></div>
                                                <div style="font-size:12px;color:#6b7280;">@<?php echo esc($uRow['username']); ?></div>
                                            </td>
                                            <td style="padding:14px 16px;">
                                                <span style="display:inline-flex;align-items:center;padding:4px 10px;border-radius:999px;font-size:11px;font-weight:700;<?php echo $badgeStyle; ?>">
                                                    <?php echo esc($roleLabels[$uRow['role']] ?? $uRow['role']); ?>
                                                </span>
                                            </td>
                                            <td style="padding:14px 16px;">
                                                <?php if (empty($featureLabels)): ?>
                                                    <span style="color:#9ca3af;font-size:13px;">No extra features granted</span>
                                                <?php else: ?>
                                                    <div style="display:flex;flex-wrap:wrap;gap:6px;">
                                                    <?php foreach ($featureLabels as $fl): ?>
                                                        <span style="display:inline-flex;align-items:center;padding:3px 9px;border-radius:999px;background:#dcfce7;color:#166534;font-size:11px;font-weight:600;">
                                                            <?php echo esc($fl); ?>
                                                        </span>
                                                    <?php endforeach; ?>
                                                    </div>
                                                <?php endif; ?>
                                            </td>
                                            <td style="padding:14px 16px;text-align:center;">
                                                <button type="button"
                                                    data-access="<?php echo esc($modalData); ?>"
                                                    onclick="openAccessModal(JSON.parse(this.getAttribute('data-access')))"
                                                    style="padding:7px 14px;border:1px solid #bfdbfe;border-radius:8px;background:#fff;color:#2563eb;font-size:12px;font-weight:700;cursor:pointer;">
                                                    View
                                                </button>
                                            </td>
                                        </tr>
                                        <?php endforeach; ?>
                                    <?php endif; ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                    <div id="ov-pager" style="margin-top:0;padding:10px 16px;background:#fff;border:1px solid #e5e7eb;border-top:none;border-radius:0 0 14px 14px;display:flex;align-items:center;justify-content:space-between;gap:10px;flex-wrap:wrap;">
                        <span id="ov-page-info" style="font-size:12px;color:#6b7280;"></span>
                        <div id="ov-pager-btns" style="display:flex;align-items:center;gap:0;"></div>
                    </div>
                </section>

                <!-- Footer -->
                <?php require_once __DIR__ . '/../../components/footer/footer.php' ?>

            </main>
        </div>

    </div>
    <!-- Grant Feature Modal -->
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
                <select name="granted_feature" id="modal-feature-select" class="form-input" style="margin-bottom:16px;" onchange="onFeatureSelect(this)">
                    <option value="">— Select a feature —</option>
                    <?php foreach ($featureMap as $key => $label): ?>
                    <option value="<?php echo esc($key); ?>"><?php echo esc($label); ?></option>
                    <?php endforeach; ?>
                </select>

                <div id="modal-privilege-wrap" style="display:none;margin-bottom:20px;">
                    <label class="form-label" for="modal-privilege-select">Privilege <span class="required">*</span></label>
                    <select name="granted_privilege" id="modal-privilege-select" class="form-input" onchange="onPrivilegeSelect(this)">
                        <option value="">— Select a privilege —</option>
                    </select>
                </div>

                <div class="modal-footer">
                    <button type="button" onclick="closeGrantModal()" class="btn-ghost">Cancel</button>
                    <button type="submit" id="modal-submit-btn" class="btn-primary" disabled>Grant Access</button>
                </div>
            </form>
            </div>
        </div>
    </div>

    <?php
        // Build a map of user_id => [approved "feature:privilege" keys] for the grant modal
        $grantedStmt = $pdo_conn->query(
            "SELECT user_id, requested_feature FROM access_requests WHERE status = 'approved'"
        );
        $grantedMap = [];
        foreach ($grantedStmt->fetchAll(PDO::FETCH_ASSOC) as $row) {
            $grantedMap[$row['user_id']][] = $row['requested_feature']; // already stored as "feature:privilege"
        }
    ?>
    <script>
        var grantedFeaturesMap = <?php echo json_encode($grantedMap, JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_HEX_AMP); ?>;
    </script>
    <script src="../../../js/req.js?v=<?php echo time(); ?>"></script>

    <!-- User Access Detail Modal -->
    <div id="accessModal" class="modal-backdrop" style="display:none;" onclick="if(event.target===this)closeAccessModal()">
        <div class="modal-box" style="border-radius:18px;overflow:hidden;max-width:480px;">
            <div class="modal-header">
                <h3 class="modal-title" id="accessModalTitle">User Access</h3>
                <button type="button" onclick="closeAccessModal()" class="modal-close">&times;</button>
            </div>
            <div class="modal-body" style="padding:20px 24px;max-height:60vh;overflow-y:auto;">
                <div id="accessModalMeta" style="margin-bottom:18px;padding-bottom:14px;border-bottom:1px solid #e5e7eb;"></div>
                <div id="accessModalContent"></div>
            </div>
            <div class="modal-footer">
                <button type="button" onclick="closeAccessModal()" class="btn-primary">Close</button>
            </div>
        </div>
    </div>

    <!-- Access already-granted toast -->
    <div id="access-toast" style="
        position:fixed;top:20px;right:20px;z-index:99999;
        display:none;align-items:center;gap:12px;
        background:#fff;border:1px solid #fecaca;border-left:4px solid #dc2626;
        border-radius:10px;padding:14px 18px;box-shadow:0 4px 24px rgba(0,0,0,.12);
        min-width:280px;max-width:380px;animation:slideInToast .25s ease;">
        <div style="flex-shrink:0;width:32px;height:32px;border-radius:50%;background:#fee2e2;display:flex;align-items:center;justify-content:center;color:#dc2626;font-size:16px;font-weight:700;">✕</div>
        <div style="flex:1;">
            <div style="font-weight:700;font-size:13px;color:#111827;margin-bottom:2px;">Already Granted</div>
            <div id="access-toast-msg" style="font-size:12px;color:#6b7280;"></div>
        </div>
        <button onclick="closeAccessToast()" style="background:none;border:none;cursor:pointer;color:#9ca3af;font-size:18px;line-height:1;padding:0;flex-shrink:0;">&times;</button>
    </div>
    <style>
    @keyframes slideInToast {
        from { opacity:0; transform:translateX(40px); }
        to   { opacity:1; transform:translateX(0); }
    }
    </style>

    <!-- Revoke Confirm Modal -->
    <div id="revokeModal" style="display:none;position:fixed;inset:0;z-index:9999;background:rgba(0,0,0,0.5);backdrop-filter:blur(4px);align-items:center;justify-content:center;">
        <div class="modal-box" style="width:90%;max-width:380px;padding:0;border:2px solid #7f1d1d;box-shadow:0 20px 60px rgba(0,0,0,.2);overflow:hidden;">
            <div style="background:#7f1d1d;padding:10px 16px;display:flex;align-items:center;justify-content:space-between;">
                <span style="color:#fff;font-weight:700;font-size:15px;text-transform:uppercase;letter-spacing:.05em;">Revoke Access</span>
                <button onclick="closeRevokeModal()" style="background:none;border:none;cursor:pointer;color:#fff;font-size:22px;line-height:1;">&times;</button>
            </div>
            <div style="padding:24px 20px;text-align:center;">
                <div style="width:60px;height:60px;border-radius:50%;background:#fee2e2;display:flex;align-items:center;justify-content:center;margin:0 auto 16px;">
                    <svg width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="#dc2626" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <circle cx="12" cy="12" r="10"/><line x1="15" y1="9" x2="9" y2="15"/><line x1="9" y1="9" x2="15" y2="15"/>
                    </svg>
                </div>
                <h3 id="revokeTitle" style="font-size:17px;font-weight:700;color:#111827;margin-bottom:8px;"></h3>
                <p id="revokeMsg" style="font-size:13px;color:#6b7280;margin-bottom:24px;"></p>
                <div style="display:flex;gap:12px;">
                    <button onclick="closeRevokeModal()" style="flex:1;padding:10px;background:#f3f4f6;color:#374151;border:1px solid black;border-radius:8px;font-size:13px;font-weight:600;cursor:pointer;">Cancel</button>
                    <button id="revokeConfirmBtn" style="flex:1;padding:10px;background:#dc2626;color:#fff;border:none;border-radius:8px;font-size:13px;font-weight:700;cursor:pointer;">Revoke</button>
                </div>
            </div>
        </div>
    </div>
    <form id="revokeForm" method="post" style="display:none;">
        <input type="hidden" name="action" value="revoke_feature">
        <input type="hidden" name="request_id" id="revokeRequestId">
    </form>
    <script>
    function openRevokeModal(id, feature, name) {
        document.getElementById('revokeRequestId').value = id;
        document.getElementById('revokeTitle').textContent = 'Revoke Access?';
        document.getElementById('revokeMsg').textContent = 'Revoke \u2018' + feature + '\u2019 for ' + name + '?';
        document.getElementById('revokeConfirmBtn').onclick = function() {
            document.getElementById('revokeForm').submit();
        };
        document.getElementById('revokeModal').style.display = 'flex';
    }
    function closeRevokeModal() {
        document.getElementById('revokeModal').style.display = 'none';
    }
    </script>

    <!-- Js Path -->
    <script src="../../../js/dashboard.js?v=<?php echo time(); ?>"></script>
    <script>
    // Toast helpers
    function showAccessToast(msg) {
        var toast = document.getElementById('access-toast');
        document.getElementById('access-toast-msg').textContent = msg;
        toast.style.display = 'flex';
        clearTimeout(window._toastTimer);
        window._toastTimer = setTimeout(closeAccessToast, 4000);
    }
    function closeAccessToast() {
        document.getElementById('access-toast').style.display = 'none';
    }

    // Override req.js duplicate alert to use toast instead of injecting a modal
    window.showAlreadyGrantedAlert = function(userName) {
        showAccessToast('All features have already been granted to ' + userName + '.');
    };

    // Also show toast when the privilege is already granted (on form submit)
    document.addEventListener('DOMContentLoaded', function() {
        var form = document.querySelector('#grantModal form');
        if (form) {
            form.addEventListener('submit', function(e) {
                var uid   = document.getElementById('modal-user-id').value;
                var feat  = document.getElementById('modal-feature-select').value;
                var priv  = document.getElementById('modal-privilege-select').value;
                if (!uid || !feat || !priv) return;
                var key = feat + ':' + priv.toLowerCase().replace(/\//g, '_');
                var granted = (typeof grantedFeaturesMap !== 'undefined' && grantedFeaturesMap[uid]) || [];
                if (granted.indexOf(key) !== -1) {
                    e.preventDefault();
                    var featLabel = document.getElementById('modal-feature-select').options[document.getElementById('modal-feature-select').selectedIndex].text;
                    var userName  = document.getElementById('modal-user-select').options[document.getElementById('modal-user-select').selectedIndex].text.split(' (@')[0];
                    showAccessToast('"' + featLabel + ' — ' + priv + '" is already granted to ' + userName + '.');
                }
            });
        }
    });
    var featurePrivileges = {
        'user_management':     ['View', 'Add', 'Edit', 'Block/Unblock', 'Delete'],
        'activity_logs':       ['View All', 'View Admins Only', 'View Users Only', 'View Own Only'],
        'account_approvals':   ['View', 'Approve', 'Reject'],
        'gym_classes':         ['View', 'Add', 'Edit', 'Delete'],
        'payment_management':  ['View', 'Add', 'Edit', 'Delete'],
        'access_requests':     ['View', 'Grant', 'Revoke'],
        'promotion_requests':  ['View', 'Approve', 'Reject', 'Change Role'],
        'database_management': ['View'],
        'trash':               ['View', 'Restore'],
        'settings':            ['View', 'Edit'],
    };
    window.openGrantModal = function(userId, fullName, userRole) {
        var sel      = document.getElementById('modal-user-select');
        var featSel  = document.getElementById('modal-feature-select');
        var privSel  = document.getElementById('modal-privilege-select');
        var privWrap = document.getElementById('modal-privilege-wrap');
        var btn      = document.getElementById('modal-submit-btn');

        // Reset
        sel.value = userId || '';
        document.getElementById('modal-user-id').value = userId || '';
        featSel.value = '';
        privSel.value = '';
        while (privSel.options.length > 1) privSel.remove(1);
        privWrap.style.display = 'none';
        btn.disabled = true;

        // Restore feature options (strip any "(already granted)" labels)
        for (var i = 0; i < featSel.options.length; i++) {
            featSel.options[i].disabled = false;
            featSel.options[i].text = featSel.options[i].text.replace(' (already granted)', '');
        }

        if (userId) {
            // Re-use req.js onUserSelect for feature-level disable logic
            onUserSelect(sel);
        }
        document.getElementById('grantModal').classList.add('open');
    };

    window.onFeatureSelect = function(sel) {
        var privWrap = document.getElementById('modal-privilege-wrap');
        var privSel  = document.getElementById('modal-privilege-select');
        privSel.value = '';

        // Clear old options (keep placeholder)
        while (privSel.options.length > 1) privSel.remove(1);

        if (!sel.value) {
            privWrap.style.display = 'none';
            checkGrantReady();
            return;
        }

        var uid     = document.getElementById('modal-user-id').value;
        var granted = (typeof grantedFeaturesMap !== 'undefined' && uid && grantedFeaturesMap[uid]) || [];

        // Populate with feature-specific privileges, marking already-granted ones
        var privs = featurePrivileges[sel.value] || ['View'];
        privs.forEach(function(p) {
            var key = sel.value + ':' + p.toLowerCase().replace(/\//g, '_');
            var opt = document.createElement('option');
            opt.value = p.toLowerCase().replace(/\//g, '_');
            var alreadyGranted = granted.indexOf(key) !== -1;
            opt.textContent = alreadyGranted ? p + ' (already granted)' : p;
            opt.disabled = alreadyGranted;
            privSel.appendChild(opt);
        });

        privWrap.style.display = '';
        checkGrantReady();
    };

    window.onPrivilegeSelect = function(sel) {
        checkGrantReady();
    };

    function checkGrantReady() {
        var uid  = document.getElementById('modal-user-id').value;
        var feat = document.getElementById('modal-feature-select').value;
        var priv = document.getElementById('modal-privilege-select').value;
        document.getElementById('modal-submit-btn').disabled = !(uid && feat && priv);
    }

    function switchTab(tab) {
        var panels = ['requests', 'overview'];
        panels.forEach(function(t) {
            var panel = document.getElementById('panel-' + t);
            var btn   = document.getElementById('tab-' + t);
            if (t === tab) {
                panel.style.display = '';
                btn.style.borderBottomColor = '#111827';
                btn.style.color = '#111827';
            } else {
                panel.style.display = 'none';
                btn.style.borderBottomColor = 'transparent';
                btn.style.color = '#6b7280';
            }
        });
    }

    function filterOverview() {
        ovCurrentPage = 1;
        renderOverview();
    }

    var ovCurrentPage = 1;

    function renderOverview() {
        var search = (document.getElementById('overview-search').value || '').toLowerCase();
        var role   = (document.getElementById('overview-filter-role').value || '').toLowerCase();
        var rpp    = 5;
        var rows   = Array.from(document.querySelectorAll('.overview-row'));

        var matched = rows.filter(function(row) {
            var matchSearch = !search || (row.dataset.text || '').includes(search);
            var matchRole   = !role   || (row.dataset.role || '') === role;
            return matchSearch && matchRole;
        });

        var total      = matched.length;
        var totalPages = Math.max(1, Math.ceil(total / rpp));
        if (ovCurrentPage > totalPages) ovCurrentPage = totalPages;

        rows.forEach(function(row) { row.style.display = 'none'; });
        matched.forEach(function(row, i) {
            if (i >= (ovCurrentPage - 1) * rpp && i < ovCurrentPage * rpp) {
                row.style.display = '';
            }
        });

        var info = document.getElementById('ov-page-info');
        if (info) info.textContent = 'Page ' + ovCurrentPage + ' of ' + totalPages + ' (' + total + ' user' + (total !== 1 ? 's' : '') + ')';

        var pagerBtns = document.getElementById('ov-pager-btns');
        if (!pagerBtns) return;

        var wrap   = 'display:inline-flex;align-items:center;border:1px solid #d1d5db;border-radius:10px;overflow:hidden;';
        var base   = 'display:flex;align-items:center;justify-content:center;width:38px;height:38px;background:#fff;color:#9ca3af;font-size:15px;font-weight:400;cursor:pointer;text-decoration:none;border:none;border-right:1px solid #d1d5db;';
        var active = 'display:flex;align-items:center;justify-content:center;width:38px;height:38px;background:#fff;color:#7f1d1d;font-size:15px;font-weight:700;cursor:pointer;text-decoration:none;border:none;border-right:1px solid #d1d5db;';
        var html = '<div style="' + wrap + '">';
        var prevDis = ovCurrentPage === 1 ? 'pointer-events:none;opacity:.35;' : '';
        html += '<a href="#" onclick="ovGoPage(' + (ovCurrentPage - 1) + ');return false;" style="' + base + prevDis + '">&#8249;</a>';
        for (var p = 1; p <= totalPages; p++) {
            var isLast = (p === totalPages);
            var s = (p === ovCurrentPage ? active : base) + (isLast ? 'border-right:none;' : '');
            html += '<a href="#" onclick="ovGoPage(' + p + ');return false;" style="' + s + '"' + (p === ovCurrentPage ? ' aria-current="page"' : '') + '>' + p + '</a>';
        }
        var nextDis = ovCurrentPage === totalPages ? 'pointer-events:none;opacity:.35;' : '';
        html += '<a href="#" onclick="ovGoPage(' + (ovCurrentPage + 1) + ');return false;" style="' + base + 'border-right:none;' + nextDis + '">&#8250;</a>';
        html += '</div>';
        pagerBtns.innerHTML = html;
    }

    function ovGoPage(p) {
        var rpp     = 5;
        var search  = (document.getElementById('overview-search').value || '').toLowerCase();
        var role    = (document.getElementById('overview-filter-role').value || '').toLowerCase();
        var matched = Array.from(document.querySelectorAll('.overview-row')).filter(function(row) {
            return (!search || (row.dataset.text || '').includes(search)) &&
                   (!role   || (row.dataset.role || '') === role);
        });
        var totalPages = Math.max(1, Math.ceil(matched.length / rpp));
        ovCurrentPage  = Math.min(Math.max(1, p), totalPages);
        renderOverview();
    }

    function openAccessModal(data) {
        document.getElementById('accessModalTitle').textContent = data.name + ' — Access';

        var roleColors = {
            'Member':      'background:#eff6ff;color:#1d4ed8;',
            'Admin':       'background:#fef9c3;color:#854d0e;',
            'Super Admin': 'background:#fce7f3;color:#9d174d;',
        };
        var badgeStyle = roleColors[data.role] || 'background:#f3f4f6;color:#374151;';
        document.getElementById('accessModalMeta').innerHTML =
            '<div style="display:flex;align-items:center;gap:10px;flex-wrap:wrap;">'
            + '<span style="font-size:13px;color:#6b7280;">@' + data.username + '</span>'
            + '<span style="padding:3px 10px;border-radius:999px;font-size:11px;font-weight:700;' + badgeStyle + '">' + data.role + '</span>'
            + '</div>';

        var html = '';

        if (data.role === 'Super Admin') {
            html = '<div style="text-align:center;padding:20px 0;">'
                + '<div style="display:inline-flex;align-items:center;gap:8px;padding:10px 18px;border-radius:10px;background:#dcfce7;color:#166534;font-weight:700;font-size:13px;">'
                + '&#10003; Full Access — All features and privileges granted'
                + '</div></div>';
        } else {
            // Section helper
            function renderSection(title, badgeBg, badgeFg, items) {
                if (!items || Object.keys(items).length === 0) return '';
                var s = '<div style="margin-bottom:6px;font-size:11px;font-weight:700;text-transform:uppercase;letter-spacing:.06em;color:#9ca3af;">' + title + '</div>';
                Object.keys(items).forEach(function(feat) {
                    s += '<div style="margin-bottom:10px;padding:11px 14px;border:1px solid #e5e7eb;border-radius:10px;background:#fafafa;">'
                        + '<div style="font-weight:700;font-size:13px;color:#111827;margin-bottom:7px;">' + feat + '</div>'
                        + '<div style="display:flex;flex-wrap:wrap;gap:5px;">';
                    items[feat].forEach(function(p) {
                        s += '<span style="padding:3px 9px;border-radius:999px;background:' + badgeBg + ';color:' + badgeFg + ';font-size:11px;font-weight:600;">' + p + '</span>';
                    });
                    s += '</div></div>';
                });
                return s;
            }

            var defaultItems = data.default || {};
            var grantedItems = data.grouped || {};

            html += renderSection('Default Access', '#e0f2fe', '#075985', defaultItems);

            if (Object.keys(grantedItems).length > 0) {
                if (Object.keys(defaultItems).length > 0) {
                    html += '<div style="border-top:1px solid #e5e7eb;margin:14px 0;"></div>';
                }
                html += renderSection('Granted Access', '#dcfce7', '#166534', grantedItems);
            }

            if (!html) {
                html = '<p style="color:#9ca3af;font-size:13px;text-align:center;padding:20px 0;">No access information available.</p>';
            }
        }

        document.getElementById('accessModalContent').innerHTML = html;
        document.getElementById('accessModal').style.display = 'flex';
    }

    function closeAccessModal() {
        document.getElementById('accessModal').style.display = 'none';
    }
    </script>
</body>

</html>