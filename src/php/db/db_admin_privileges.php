<?php
// Backend handler for Admin Privileges page
// Handles: fetch all admins with their privileges, toggle a single privilege, bulk grant/revoke

session_start();
require_once __DIR__ . '/roles.php';
requireMinRole('super_admin'); // super_admin only

header('Content-Type: application/json');
require_once __DIR__ . '/db_connection.php';

// Privilege columns and their display metadata
define('PRIVILEGE_MAP', [
    'can_manage_users'          => 'User Management',
    'can_view_activity_logs'    => 'Activity Logs',
    'can_approve_accounts'      => 'Account Approvals',
    'can_manage_access_requests'=> 'Access Requests',
    'can_manage_promotions'     => 'Promotion Requests',
    'can_manage_deletions'      => 'Delete Requests',
    'can_manage_database'       => 'Database Management',
    'can_manage_trash'          => 'Trash',
    'can_manage_settings'       => 'Settings',
]);

try {
    // Auto-create the admin_privileges table if not exists
    $pdo_conn->exec("CREATE TABLE IF NOT EXISTS `admin_privileges` (
        `id`                          INT AUTO_INCREMENT PRIMARY KEY,
        `admin_id`                    VARCHAR(10) NOT NULL,
        `can_manage_users`            TINYINT(1) NOT NULL DEFAULT 1,
        `can_view_activity_logs`      TINYINT(1) NOT NULL DEFAULT 1,
        `can_approve_accounts`        TINYINT(1) NOT NULL DEFAULT 0,
        `can_manage_access_requests`  TINYINT(1) NOT NULL DEFAULT 0,
        `can_manage_promotions`       TINYINT(1) NOT NULL DEFAULT 0,
        `can_manage_deletions`        TINYINT(1) NOT NULL DEFAULT 0,
        `can_manage_database`         TINYINT(1) NOT NULL DEFAULT 0,
        `can_manage_trash`            TINYINT(1) NOT NULL DEFAULT 0,
        `can_manage_settings`         TINYINT(1) NOT NULL DEFAULT 0,
        `updated_at`                  TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
        `updated_by`                  VARCHAR(10) DEFAULT NULL,
        UNIQUE KEY `unique_admin` (`admin_id`)
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4");

    // ── GET: fetch all admins with their privileges ───────────────────────
    if ($_SERVER['REQUEST_METHOD'] === 'GET' && isset($_GET['fetch'])) {
        $stmt = $pdo_conn->query(
            "SELECT id, first_name, last_name, username, email_address
             FROM signup
             WHERE role = 'admin' AND is_deleted = 0
             ORDER BY first_name, last_name"
        );
        $admins = $stmt->fetchAll(PDO::FETCH_ASSOC);

        // For each admin ensure a privileges row exists, then attach it
        foreach ($admins as &$admin) {
            $check = $pdo_conn->prepare("SELECT * FROM admin_privileges WHERE admin_id = :id LIMIT 1");
            $check->bindValue(':id', $admin['id']);
            $check->execute();

            if ($check->rowCount() === 0) {
                // Auto-insert default row
                $ins = $pdo_conn->prepare(
                    "INSERT INTO admin_privileges (admin_id, can_manage_users, can_view_activity_logs)
                     VALUES (:id, 1, 1)"
                );
                $ins->bindValue(':id', $admin['id']);
                $ins->execute();

                $check = $pdo_conn->prepare("SELECT * FROM admin_privileges WHERE admin_id = :id LIMIT 1");
                $check->bindValue(':id', $admin['id']);
                $check->execute();
            }

            $admin['privileges'] = $check->fetch(PDO::FETCH_ASSOC);
        }
        unset($admin);

        echo json_encode(['status' => 'success', 'admins' => $admins]);
        exit;
    }

    // ── POST: toggle single privilege ─────────────────────────────────────
    if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['privilege'])) {
        $admin_id  = trim($_POST['admin_id']  ?? '');
        $privilege = trim($_POST['privilege'] ?? '');
        $enabled   = (int)($_POST['enabled']  ?? 0);

        // Validate privilege key against allowed list
        if (!array_key_exists($privilege, PRIVILEGE_MAP) || empty($admin_id)) {
            echo json_encode(['status' => 'error', 'message' => 'Invalid request.']);
            exit;
        }

        $stmt = $pdo_conn->prepare(
            "UPDATE admin_privileges
             SET $privilege = :enabled, updated_by = :by
             WHERE admin_id = :id"
        );
        $stmt->bindValue(':enabled', $enabled, PDO::PARAM_INT);
        $stmt->bindValue(':by',      $_SESSION['username'] ?? 'system');
        $stmt->bindValue(':id',      $admin_id);
        $stmt->execute();

        // Log the privilege change
        require_once __DIR__ . '/db_activity_log.php';
        logActivity($pdo_conn, $_SESSION['user_id'] ?? 0, $_SESSION['username'] ?? 'system',
            $_SESSION['user_role'] ?? 'super_admin',
            'Privilege ' . ($enabled ? 'Granted' : 'Revoked'),
            ($enabled ? 'Granted' : 'Revoked') . ' "' . PRIVILEGE_MAP[$privilege] . '" for admin ID: ' . $admin_id,
            'update',
            ($enabled ? 'Granted' : 'Revoked') . ' privilege: ' . PRIVILEGE_MAP[$privilege] . ' → admin ID: ' . $admin_id
        );

        echo json_encode(['status' => 'success']);
        exit;
    }

    // ── POST: bulk grant or revoke all privileges ─────────────────────────
    if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['bulk'])) {
        $admin_id = trim($_POST['admin_id'] ?? '');
        $enabled  = (int)($_POST['enabled'] ?? 0);

        if (empty($admin_id)) {
            echo json_encode(['status' => 'error', 'message' => 'Missing admin ID.']);
            exit;
        }

        // Build SET clause from privilege map keys
        $sets = implode(', ', array_map(fn($k) => "$k = $enabled", array_keys(PRIVILEGE_MAP)));
        $stmt = $pdo_conn->prepare(
            "UPDATE admin_privileges SET $sets, updated_by = :by WHERE admin_id = :id"
        );
        $stmt->bindValue(':by', $_SESSION['username'] ?? 'system');
        $stmt->bindValue(':id', $admin_id);
        $stmt->execute();

        require_once __DIR__ . '/db_activity_log.php';
        logActivity($pdo_conn, $_SESSION['user_id'] ?? 0, $_SESSION['username'] ?? 'system',
            $_SESSION['user_role'] ?? 'super_admin',
            $enabled ? 'All Privileges Granted' : 'All Privileges Revoked',
            ($enabled ? 'Granted' : 'Revoked') . ' all privileges for admin ID: ' . $admin_id,
            'update',
            ($enabled ? 'Granted' : 'Revoked') . ' all privileges → admin ID: ' . $admin_id
        );

        echo json_encode(['status' => 'success']);
        exit;
    }

    echo json_encode(['status' => 'error', 'message' => 'Invalid request.']);

} catch (PDOException $e) {
    echo json_encode(['status' => 'error', 'message' => $e->getMessage()]);
} finally {
    $pdo_conn = null;
}
?>
