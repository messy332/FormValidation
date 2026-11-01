<?php
// Backend handler for the Activity Logs page
// Handles: fetching paginated + filtered logs, and fetching a single log detail

session_start();
header('Content-Type: application/json'); // set before any redirect so AJAX always gets JSON

require_once __DIR__ . '/roles.php';

// For AJAX endpoints, return JSON instead of redirecting to login page
if (!isset($_SESSION['username'])) {
    echo json_encode(['status' => 'error', 'message' => 'Session expired. Please log in again.']);
    exit;
}

require_once __DIR__ . '/db_connection.php';

try {

    // ── GET single log detail ─────────────────────────────────────────────
    if ($_SERVER['REQUEST_METHOD'] === 'GET' && isset($_GET['get'])) {
        $id = (int)($_GET['id'] ?? 0);
        if (!$id) {
            echo json_encode(['status' => 'error', 'message' => 'Missing ID.']);
            exit;
        }
        $stmt = $pdo_conn->prepare(
            "SELECT al.*,
                    s.id AS id_number,
                    TRIM(CONCAT(
                        COALESCE(s.first_name, ''), ' ',
                        IF(s.middle_initial != '', CONCAT(s.middle_initial, '. '), ''),
                        COALESCE(s.last_name, ''), ' ',
                        COALESCE(s.ex_name, '')
                    )) AS full_name
             FROM activity_logs al
             LEFT JOIN signup s ON s.username = al.username AND s.is_deleted = 0
             WHERE al.id = :id
               AND NOT (al.action = 'Page Viewed' AND al.action_type = 'view')
               AND al.action != 'Failed Login'
             LIMIT 1"
        );        $stmt->bindValue(':id', $id, PDO::PARAM_INT);
        $stmt->execute();
        $log = $stmt->fetch(PDO::FETCH_ASSOC);

        if (!$log) {
            echo json_encode(['status' => 'error', 'message' => 'Log not found.']);
            exit;
        }

        // Users can only view their own log entries
        if (($_SESSION['user_role'] ?? '') === 'user' && (string)($log['username'] ?? '') !== (string)($_SESSION['username'] ?? '')) {
            echo json_encode(['status' => 'error', 'message' => 'Access denied.']);
            exit;
        }
        echo json_encode(['status' => 'success', 'log' => $log]);
        exit;
    }

    // ── GET paginated + filtered list ─────────────────────────────────────
    if ($_SERVER['REQUEST_METHOD'] === 'GET' && isset($_GET['fetch'])) {
        $page      = max(1, (int)($_GET['page'] ?? 1));
        $per_page  = max(1, min(99999, (int)($_GET['limit'] ?? 10)));
        $offset    = ($page - 1) * $per_page;

        $search      = '%' . trim($_GET['search']      ?? '') . '%';
        $role        = trim($_GET['role']        ?? '');
        $action_type = trim($_GET['action_type'] ?? '');
        $date_from   = trim($_GET['date_from']   ?? '');
        $date_to     = trim($_GET['date_to']     ?? '');

        // Build WHERE clause dynamically
        $where  = "WHERE NOT (al.action = 'Page Viewed' AND al.action_type = 'view') AND al.action != 'Failed Login'";
        $params = [];
        // User: own logs only — match by username only (user_id in activity_logs is int, session stores varchar like '2026-0030')
        if (($_SESSION['user_role'] ?? '') === 'user') {
            $where .= " AND al.username = :own_username";
            $params[':own_username'] = (string)($_SESSION['username'] ?? '');
        }
        // Admin: apply grant-based scope passed from logs.php
        elseif (($_SESSION['user_role'] ?? '') === 'admin') {
            $scope_user_id = trim($_GET['scope_user_id'] ?? '');
            $scope_role    = trim($_GET['scope_role']    ?? '');

            if ($scope_user_id !== '') {
                // view_own_only — match by username only for the same reason
                $where .= " AND al.username = :scope_uname";
                $params[':scope_uname'] = (string)($_SESSION['username'] ?? '');
            } elseif ($scope_role !== '') {
                // view_admins_only or view_users_only
                $where .= " AND al.user_role = :scope_role AND al.user_role != 'super_admin'";
                $params[':scope_role'] = $scope_role;
            } else {
                // view_all — still hide super_admin logs from admins
                $where .= " AND al.user_role != 'super_admin'";
            }
        }

        // Search across id, username, action, and reason fields
        if (trim($_GET['search'] ?? '') !== '') {
            $where .= ' AND (s.id LIKE :search OR al.username LIKE :search2 OR al.action LIKE :search3 OR al.action_description LIKE :search4 OR al.reason LIKE :search5)';
            $params[':search']  = $search;
            $params[':search2'] = $search;
            $params[':search3'] = $search;
            $params[':search4'] = $search;
            $params[':search5'] = $search;
        }

        // Role filter
        if ($role !== '') {
            $where .= ' AND al.user_role = :role';
            $params[':role'] = $role;
        }

        // Action type filter
        if ($action_type !== '') {
            $where .= ' AND al.action_type = :action_type';
            $params[':action_type'] = $action_type;
        }

        // Date range filter on created_at
        if ($date_from !== '') {
            $where .= ' AND DATE(al.created_at) >= :date_from';
            $params[':date_from'] = $date_from;
        }
        if ($date_to !== '') {
            $where .= ' AND DATE(al.created_at) <= :date_to';
            $params[':date_to'] = $date_to;
        }

        // Count total matching records
        $count_stmt = $pdo_conn->prepare(
            "SELECT COUNT(*) FROM activity_logs al LEFT JOIN signup s ON s.username = al.username AND s.is_deleted = 0 $where"
        );
        foreach ($params as $k => $v) $count_stmt->bindValue($k, $v);
        $count_stmt->execute();
        $total       = (int)$count_stmt->fetchColumn();
        $total_pages = (int)ceil($total / $per_page);

        // Fetch current page
        $attachmentSelect = 'NULL AS deletion_attachment_id, NULL AS deletion_attachment_name';
        $attachmentJoins = '';
        $attachmentTableExists = $pdo_conn->query("SHOW TABLES LIKE 'deletion_attachments'")->fetchColumn();
        if (($_SESSION['user_role'] ?? '') === 'super_admin' && $attachmentTableExists) {
            $attachmentSelect = 'da.id AS deletion_attachment_id, da.original_name AS deletion_attachment_name';
            $attachmentJoins = "
             LEFT JOIN access_requests dar
               ON dar.role = SUBSTRING_INDEX(al.action_description, 'ID: ', -1)
              AND (
                    (al.action = 'User Permanently Deleted' AND dar.requested_feature = 'deleted_user_id')
                 OR (al.action = 'Delete Request Approved' AND dar.requested_feature = 'delete_user' AND dar.status = 'approved')
              )
             LEFT JOIN deletion_attachments da ON da.request_id = dar.id";
        }
        $stmt = $pdo_conn->prepare(
            "SELECT al.id, al.user_id, s.id AS id_number, al.username, al.user_role, al.action, al.action_type,
                    al.action_description, al.description, al.reason, al.ip_address,
                    al.browser, al.device, al.operating_system, al.created_at, al.logout_at,
                    $attachmentSelect,
                    TRIM(CONCAT(
                        COALESCE(s.first_name, ''), ' ',
                        IF(s.middle_initial != '', CONCAT(s.middle_initial, '. '), ''),
                        COALESCE(s.last_name, ''), ' ',
                        COALESCE(s.ex_name, '')
                    )) AS full_name
             FROM activity_logs al
             LEFT JOIN signup s ON s.username = al.username AND s.is_deleted = 0
             $attachmentJoins
             $where
             ORDER BY al.created_at DESC
             LIMIT :limit OFFSET :offset"
        );
        foreach ($params as $k => $v) $stmt->bindValue($k, $v);
        $stmt->bindValue(':limit',  $per_page, PDO::PARAM_INT);
        $stmt->bindValue(':offset', $offset,   PDO::PARAM_INT);
        $stmt->execute();
        $logs = $stmt->fetchAll(PDO::FETCH_ASSOC);

        echo json_encode([
            'status'      => 'success',
            'logs'        => $logs,
            'total'       => $total,
            'page'        => $page,
            'total_pages' => $total_pages,
        ]);
        exit;
    }

    echo json_encode(['status' => 'error', 'message' => 'Invalid request.']);

} catch (PDOException $e) {
    echo json_encode(['status' => 'error', 'message' => $e->getMessage()]);
} finally {
    $pdo_conn = null;
}
?>
