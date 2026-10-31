<?php
session_start();
require_once __DIR__ . '/roles.php';
requireMinRole('admin');
header('Content-Type: application/json');
require_once __DIR__ . '/db_connection.php';
require_once __DIR__ . '/../lib/Grants.php';

$action = $_GET['action'] ?? '';

try {
    // ── LIST all payments with member info ───────────────────────────────
    if ($_SERVER['REQUEST_METHOD'] === 'GET' && $action === 'list') {
        requireFeaturePrivilege($pdo_conn, 'payment_management', 'view');
        $stmt = $pdo_conn->query(
            "SELECT p.id, p.user_id, p.plan_name, p.amount, p.status, p.paid_at, p.due_date, p.created_at,
                    CONCAT(COALESCE(s.first_name,''), ' ', COALESCE(s.last_name,'')) AS full_name,
                    s.username
             FROM payments p
             JOIN signup s ON s.id = p.user_id
             WHERE p.is_deleted = 0
             ORDER BY p.due_date DESC"
        );
        echo json_encode(['status' => 'success', 'payments' => $stmt->fetchAll(PDO::FETCH_ASSOC)]);
        exit;
    }

    // ── LIST members for dropdown ────────────────────────────────────────
    if ($_SERVER['REQUEST_METHOD'] === 'GET' && $action === 'members') {
        requireFeaturePrivilege($pdo_conn, 'payment_management', 'view');
        $stmt = $pdo_conn->query(
            "SELECT id, username, CONCAT(COALESCE(first_name,''), ' ', COALESCE(last_name,'')) AS full_name
             FROM signup WHERE role='user' AND status='approved' AND is_deleted=0
             ORDER BY first_name"
        );
        echo json_encode(['status' => 'success', 'members' => $stmt->fetchAll(PDO::FETCH_ASSOC)]);
        exit;
    }

    // ── GET single payment ───────────────────────────────────────────────
    if ($_SERVER['REQUEST_METHOD'] === 'GET' && $action === 'get') {
        requireFeaturePrivilege($pdo_conn, 'payment_management', 'view');
        $id = (int)($_GET['id'] ?? 0);
        $stmt = $pdo_conn->prepare(
            "SELECT p.*, CONCAT(COALESCE(s.first_name,''), ' ', COALESCE(s.last_name,'')) AS full_name, s.username
             FROM payments p JOIN signup s ON s.id = p.user_id WHERE p.id = :id"
        );
        $stmt->execute([':id' => $id]);
        $row = $stmt->fetch(PDO::FETCH_ASSOC);
        echo json_encode($row ? ['status' => 'success', 'payment' => $row] : ['status' => 'error', 'message' => 'Not found']);
        exit;
    }

    // ── ADD payment ──────────────────────────────────────────────────────
    if ($_SERVER['REQUEST_METHOD'] === 'POST' && $action === 'add') {
        requireFeaturePrivilege($pdo_conn, 'payment_management', 'add');
        requireNotSuspended($pdo_conn);
        $d = json_decode(file_get_contents('php://input'), true);
        $reason = trim($d['reason'] ?? '');
        if (!isValidActionReason($reason)) {
            echo json_encode(['status' => 'error', 'field' => 'reason', 'message' => 'Please enter a valid reason.']);
            exit;
        }
        requireActionActorPassword($pdo_conn, $d['actor_password'] ?? '');
        $paid_at = ($d['status'] === 'paid' && !empty($d['paid_at'])) ? $d['paid_at'] : null;
        $stmt = $pdo_conn->prepare(
            "INSERT INTO payments (user_id, plan_name, amount, status, paid_at, due_date)
             VALUES (:uid, :plan, :amount, :status, :paid_at, :due)"
        );
        $stmt->execute([
            ':uid'     => $d['user_id'],
            ':plan'    => trim($d['plan_name'] ?? ''),
            ':amount'  => (float)($d['amount'] ?? 0),
            ':status'  => $d['status'] ?? 'unpaid',
            ':paid_at' => $paid_at,
            ':due'     => $d['due_date'],
        ]);
        require_once __DIR__ . '/db_activity_log.php';
        logActivity($pdo_conn, $_SESSION['user_id'] ?? 0, $_SESSION['username'] ?? 'system',
            $_SESSION['user_role'] ?? 'super_admin', 'Payment Added', 'New payment record created',
            'insert', ($_SESSION['username'] ?? 'Admin') . ' added payment for user ID: ' . $d['user_id'], $reason);
        echo json_encode(['status' => 'success', 'message' => 'Payment record added.']);
        exit;
    }

    // ── EDIT payment ─────────────────────────────────────────────────────
    if ($_SERVER['REQUEST_METHOD'] === 'POST' && $action === 'edit') {
        requireFeaturePrivilege($pdo_conn, 'payment_management', 'edit');
        requireNotSuspended($pdo_conn);
        $d  = json_decode(file_get_contents('php://input'), true);
        $id = (int)($d['id'] ?? 0);
        if (!$id) { echo json_encode(['status' => 'error', 'message' => 'Invalid ID']); exit; }
        $paid_at = ($d['status'] === 'paid' && !empty($d['paid_at'])) ? $d['paid_at'] : null;
        $stmt = $pdo_conn->prepare(
            "UPDATE payments SET user_id=:uid, plan_name=:plan, amount=:amount,
             status=:status, paid_at=:paid_at, due_date=:due WHERE id=:id"
        );
        $stmt->execute([
            ':uid'     => $d['user_id'],
            ':plan'    => trim($d['plan_name'] ?? ''),
            ':amount'  => (float)($d['amount'] ?? 0),
            ':status'  => $d['status'] ?? 'unpaid',
            ':paid_at' => $paid_at,
            ':due'     => $d['due_date'],
            ':id'      => $id,
        ]);
        require_once __DIR__ . '/db_activity_log.php';
        logActivity($pdo_conn, $_SESSION['user_id'] ?? 0, $_SESSION['username'] ?? 'system',
            $_SESSION['user_role'] ?? 'admin', 'Payment Updated', 'Payment record edited',
            'update', ($_SESSION['username'] ?? 'Admin') . ' updated payment ID: ' . $id);
        echo json_encode(['status' => 'success', 'message' => 'Payment updated.']);
        exit;
    }

    // ── DELETE payment ───────────────────────────────────────────────────
    if ($_SERVER['REQUEST_METHOD'] === 'POST' && $action === 'delete') {
        requireFeaturePrivilege($pdo_conn, 'payment_management', 'delete_permanently');
        $d  = json_decode(file_get_contents('php://input'), true);
        $id = (int)($d['id'] ?? 0);
        $reason = trim($d['reason'] ?? '');
        if (!$id || !isValidActionReason($reason)) { echo json_encode(['status' => 'error', 'message' => 'Special characters are not allowed']); exit; }
        requireActionActorPassword($pdo_conn, $d['actor_password'] ?? '');
        $stmt = $pdo_conn->prepare("DELETE FROM payments WHERE id=:id");
        $stmt->execute([':id' => $id]);
        if ($stmt->rowCount() === 0) {
            echo json_encode(['status' => 'error', 'message' => 'Payment record not found.']); exit;
        }
        require_once __DIR__ . '/db_activity_log.php';
        logActivity($pdo_conn, $_SESSION['user_id'] ?? 0, $_SESSION['username'] ?? 'system',
            $_SESSION['user_role'] ?? 'super_admin', 'Payment Permanently Deleted', 'Payment record permanently removed',
            'delete', ($_SESSION['username'] ?? 'Admin') . ' deleted payment ID: ' . $id, $reason);
        echo json_encode(['status' => 'success', 'message' => 'Payment record permanently deleted.']);
        exit;
    }

    // ── Admin: submit delete request for a payment ──────────────────────
    if ($_SERVER['REQUEST_METHOD'] === 'POST' && $action === 'requestDelete') {
        requireFeaturePrivilege($pdo_conn, 'payment_management', 'delete');
        if (($_SESSION['user_role'] ?? '') !== 'admin') {
            echo json_encode(['status' => 'error', 'message' => 'Insufficient permissions.']); exit;
        }
        $d          = json_decode(file_get_contents('php://input'), true);
        $payment_id = (int)($d['payment_id'] ?? 0);
        $reason     = trim($d['reason'] ?? '');
        if (!$payment_id || !isValidActionReason($reason)) {
            echo json_encode(['status' => 'error', 'message' => 'Special characters are not allowed']); exit;
        }
        requireActionActorPassword($pdo_conn, $d['actor_password'] ?? '');

        // Ensure the access_requests table exists before inserting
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

        $pay = $pdo_conn->prepare(
            "SELECT p.id, p.plan_name, CONCAT(COALESCE(s.first_name,''),' ',COALESCE(s.last_name,'')) AS member_name
             FROM payments p JOIN signup s ON s.id=p.user_id WHERE p.id=:id AND p.is_deleted=0 LIMIT 1"
        );
        $pay->execute([':id' => $payment_id]);
        $row = $pay->fetch(PDO::FETCH_ASSOC);
        if (!$row) { echo json_encode(['status' => 'error', 'message' => 'Payment not found.']); exit; }

        $chk = $pdo_conn->prepare("SELECT id FROM access_requests WHERE role=:pid AND requested_feature='delete_payment' AND status='pending' LIMIT 1");
        $chk->execute([':pid' => (string)$payment_id]);
        if ($chk->fetch()) { echo json_encode(['status' => 'error', 'message' => 'A delete request for this payment is already pending.']); exit; }

        $label = trim($row['member_name']) . ' — ' . $row['plan_name'];
        $ins = $pdo_conn->prepare("INSERT INTO access_requests (user_id,username,full_name,role,requested_feature,message,status) VALUES (:uid,:uname,:fname,:pid,'delete_payment',:reason,'pending')");
        $ins->execute([
            ':uid'    => $_SESSION['user_id']  ?? '',
            ':uname'  => $_SESSION['username'] ?? '',
            ':fname'  => $label,
            ':pid'    => (string)$payment_id,
            ':reason' => $reason,
        ]);
        require_once __DIR__ . '/db_activity_log.php';
        logActivity($pdo_conn, $_SESSION['user_id'] ?? 0, $_SESSION['username'] ?? 'system',
            $_SESSION['user_role'] ?? 'admin', 'Payment Delete Requested', 'Admin submitted payment deletion request',
            'delete', ($_SESSION['username'] ?? 'Admin') . ' requested deletion of payment ID: ' . $payment_id . ' — Reason: ' . $reason);
        echo json_encode(['status' => 'success', 'message' => 'Delete request submitted. Awaiting super admin approval.']);
        exit;
    }

    // ── Super admin: get payment delete requests ─────────────────────────
    if ($_SERVER['REQUEST_METHOD'] === 'GET' && $action === 'getDeleteRequests') {
        if (($_SESSION['user_role'] ?? '') !== 'super_admin') {
            echo json_encode(['status' => 'error', 'message' => 'Insufficient permissions.']); exit;
        }

        // Ensure table exists before querying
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

        $filter = trim($_GET['filter'] ?? 'pending');
        $allowed = ['pending','approved','rejected','all'];
        if (!in_array($filter, $allowed)) $filter = 'pending';
        $where  = $filter === 'all' ? "WHERE ar.requested_feature='delete_payment'" : "WHERE ar.requested_feature='delete_payment' AND ar.status=:filter";
        $stmt = $pdo_conn->prepare(
            "SELECT ar.id, ar.user_id AS admin_id, ar.username AS admin_username,
                    ar.full_name AS payment_label, ar.role AS payment_id,
                    ar.message AS reason, ar.status, ar.reviewed_by, ar.reviewed_at, ar.created_at,
                    p.plan_name, p.amount, p.status AS pay_status,
                    CONCAT(COALESCE(s.first_name,''),' ',COALESCE(s.last_name,'')) AS member_name, s.username AS member_username
             FROM access_requests ar
             LEFT JOIN payments p ON p.id = CAST(ar.role AS UNSIGNED)
             LEFT JOIN signup s ON s.id = p.user_id
             $where ORDER BY ar.created_at DESC"
        );
        if ($filter !== 'all') $stmt->bindValue(':filter', $filter);
        $stmt->execute();
        echo json_encode(['status' => 'success', 'requests' => $stmt->fetchAll(PDO::FETCH_ASSOC)]);
        exit;
    }

    // ── Super admin: approve payment delete request ──────────────────────
    if ($_SERVER['REQUEST_METHOD'] === 'POST' && $action === 'approveDeleteRequest') {
        if (($_SESSION['user_role'] ?? '') !== 'super_admin') {
            echo json_encode(['status' => 'error', 'message' => 'Insufficient permissions.']); exit;
        }
        $d      = json_decode(file_get_contents('php://input'), true);
        $req_id = (int)($d['req_id'] ?? 0);
        $review_reason = trim($d['review_reason'] ?? '');
        if (!$req_id || !isValidActionReason($review_reason)) { echo json_encode(['status' => 'error', 'message' => 'Special characters are not allowed']); exit; }
        requireActionActorPassword($pdo_conn, $d['actor_password'] ?? '');
        $reqStmt = $pdo_conn->prepare("SELECT role AS payment_id FROM access_requests WHERE id=:id AND requested_feature='delete_payment' AND status='pending' LIMIT 1");
        $reqStmt->execute([':id' => $req_id]);
        $req = $reqStmt->fetch(PDO::FETCH_ASSOC);
        if (!$req) { echo json_encode(['status' => 'error', 'message' => 'Request not found or already reviewed.']); exit; }

        $pdo_conn->beginTransaction();
        $deletePayment = $pdo_conn->prepare("DELETE FROM payments WHERE id=:id");
        $deletePayment->execute([':id' => (int)$req['payment_id']]);
        if ($deletePayment->rowCount() === 0) {
            $pdo_conn->rollBack();
            echo json_encode(['status' => 'error', 'message' => 'Payment record not found or already deleted.']); exit;
        }
        $pdo_conn->prepare("UPDATE access_requests SET status='approved', reviewed_by=:rb, reviewed_at=:ra WHERE id=:id AND status='pending'")
            ->execute([':rb' => $_SESSION['username'] ?? '', ':ra' => date('Y-m-d H:i:s'), ':id' => $req_id]);
        $pdo_conn->commit();
        require_once __DIR__ . '/db_activity_log.php';
        logActivity($pdo_conn, $_SESSION['user_id'] ?? 0, $_SESSION['username'] ?? 'system',
            $_SESSION['user_role'] ?? 'super_admin', 'Payment Delete Request Approved', 'Super admin approved payment deletion request',
            'approve', ($_SESSION['username'] ?? 'Super Admin') . ' approved delete request ID: ' . $req_id . ' (payment ID: ' . $req['payment_id'] . ')',
            $review_reason);
        echo json_encode(['status' => 'success', 'message' => 'Approved. Payment has been deleted.']);
        exit;
    }

    // ── Super admin: reject payment delete request ───────────────────────
    if ($_SERVER['REQUEST_METHOD'] === 'POST' && $action === 'rejectDeleteRequest') {
        if (($_SESSION['user_role'] ?? '') !== 'super_admin') {
            echo json_encode(['status' => 'error', 'message' => 'Insufficient permissions.']); exit;
        }
        $d      = json_decode(file_get_contents('php://input'), true);
        $req_id = (int)($d['req_id'] ?? 0);
        $review_reason = trim($d['review_reason'] ?? '');
        if (!$req_id || !isValidActionReason($review_reason)) { echo json_encode(['status' => 'error', 'message' => 'Special characters are not allowed']); exit; }
        requireActionActorPassword($pdo_conn, $d['actor_password'] ?? '');
        $upd = $pdo_conn->prepare("UPDATE access_requests SET status='rejected', reviewed_by=:rb, reviewed_at=:ra WHERE id=:id AND requested_feature='delete_payment' AND status='pending'");
        $upd->execute([':rb' => $_SESSION['username'] ?? '', ':ra' => date('Y-m-d H:i:s'), ':id' => $req_id]);
        if ($upd->rowCount() > 0) {
            require_once __DIR__ . '/db_activity_log.php';
            logActivity($pdo_conn, $_SESSION['user_id'] ?? 0, $_SESSION['username'] ?? 'system',
                $_SESSION['user_role'] ?? 'super_admin', 'Payment Delete Request Rejected', 'Super admin rejected payment deletion request',
                'reject', ($_SESSION['username'] ?? 'Super Admin') . ' rejected delete request ID: ' . $req_id,
                $review_reason);
        }
        echo json_encode($upd->rowCount() > 0
            ? ['status' => 'success', 'message' => 'Delete request rejected.']
            : ['status' => 'error',   'message' => 'Request not found or already reviewed.']);
        exit;
    }

    echo json_encode(['status' => 'error', 'message' => 'Invalid action']);
} catch (PDOException $e) {
    if ($pdo_conn->inTransaction()) {
        $pdo_conn->rollBack();
    }
    echo json_encode(['status' => 'error', 'message' => $e->getMessage()]);
} finally {
    $pdo_conn = null;
}
?>
