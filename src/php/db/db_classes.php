<?php
session_start();
require_once __DIR__ . '/roles.php';
requireMinRole('admin');
header('Content-Type: application/json');
require_once __DIR__ . '/db_connection.php';

$action = $_GET['action'] ?? '';

try {
    // ── GET all classes ──────────────────────────────────────────────────
    if ($_SERVER['REQUEST_METHOD'] === 'GET' && $action === 'list') {
        $pdo_conn->exec("CREATE TABLE IF NOT EXISTS `gym_classes` (
            `id` int(11) NOT NULL AUTO_INCREMENT,
            `class_name` varchar(100) NOT NULL,
            `coach_name` varchar(100) NOT NULL,
            `schedule_day` enum('Monday','Tuesday','Wednesday','Thursday','Friday','Saturday','Sunday') NOT NULL,
            `schedule_time` time NOT NULL,
            `schedule_end_time` time NOT NULL,
            `description` text DEFAULT NULL,
            `max_slots` int(11) NOT NULL DEFAULT 20,
            `is_active` tinyint(1) NOT NULL DEFAULT 1,
            `deleted_at` datetime DEFAULT NULL,
            `created_at` datetime NOT NULL DEFAULT current_timestamp(),
            PRIMARY KEY (`id`)
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4");

        $pdo_conn->exec("CREATE TABLE IF NOT EXISTS `class_enrollments` (
            `id` int(11) NOT NULL AUTO_INCREMENT,
            `user_id` varchar(10) NOT NULL,
            `class_id` int(11) NOT NULL,
            `status` enum('active','cancelled') NOT NULL DEFAULT 'active',
            `enrolled_at` datetime NOT NULL DEFAULT current_timestamp(),
            PRIMARY KEY (`id`),
            UNIQUE KEY `unique_enrollment` (`user_id`, `class_id`)
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4");

        $col = $pdo_conn->query("SELECT COUNT(*) FROM information_schema.COLUMNS WHERE TABLE_SCHEMA=DATABASE() AND TABLE_NAME='gym_classes' AND COLUMN_NAME='deleted_at'")->fetchColumn();
        if (!$col) $pdo_conn->exec("ALTER TABLE gym_classes ADD COLUMN deleted_at DATETIME DEFAULT NULL");

        $stmt = $pdo_conn->query(
            "SELECT gc.id, gc.class_name, gc.coach_name, gc.schedule_day,
                    gc.schedule_time, gc.schedule_end_time, gc.description,
                    gc.max_slots, gc.is_active,
                    COUNT(ce.id) as enrolled_count
             FROM gym_classes gc
             LEFT JOIN class_enrollments ce ON ce.class_id = gc.id AND ce.status = 'active'
             WHERE gc.deleted_at IS NULL
             GROUP BY gc.id
             ORDER BY FIELD(gc.schedule_day,'Monday','Tuesday','Wednesday','Thursday','Friday','Saturday','Sunday')"
        );
        echo json_encode(['status' => 'success', 'classes' => $stmt->fetchAll(PDO::FETCH_ASSOC)]);
        exit;
    }

    // ── GET single class ─────────────────────────────────────────────────
    if ($_SERVER['REQUEST_METHOD'] === 'GET' && $action === 'get') {
        $id = (int)($_GET['id'] ?? 0);
        $stmt = $pdo_conn->prepare("SELECT * FROM gym_classes WHERE id = :id");
        $stmt->execute([':id' => $id]);
        $cls = $stmt->fetch(PDO::FETCH_ASSOC);
        echo json_encode($cls ? ['status' => 'success', 'class' => $cls] : ['status' => 'error', 'message' => 'Not found']);
        exit;
    }

    // ── SEARCH users (for enroll dropdown) ──────────────────────────────
    if ($_SERVER['REQUEST_METHOD'] === 'GET' && $action === 'search_users') {
        $q = '%' . trim($_GET['q'] ?? '') . '%';
        $stmt = $pdo_conn->prepare(
            "SELECT id, username, first_name, last_name FROM signup
             WHERE is_deleted = 0 AND status = 'approved'
             AND (id LIKE :q1 OR username LIKE :q2 OR first_name LIKE :q3 OR last_name LIKE :q4)
             ORDER BY first_name ASC"
        );
        $stmt->execute([':q1' => $q, ':q2' => $q, ':q3' => $q, ':q4' => $q]);
        echo json_encode(['status' => 'success', 'users' => $stmt->fetchAll(PDO::FETCH_ASSOC)]);
        exit;
    }

    // ── LIST enrollees for a class ───────────────────────────────────────
    if ($_SERVER['REQUEST_METHOD'] === 'GET' && $action === 'enrollees') {
        $id = (int)($_GET['id'] ?? 0);
        $stmt = $pdo_conn->prepare(
            "SELECT s.id, s.username, s.first_name, s.last_name
             FROM class_enrollments ce
             JOIN signup s ON s.id = ce.user_id
             WHERE ce.class_id = :id AND ce.status = 'active'
             ORDER BY s.first_name, s.last_name"
        );
        $stmt->execute([':id' => $id]);
        echo json_encode(['status' => 'success', 'enrollees' => $stmt->fetchAll(PDO::FETCH_ASSOC)]);
        exit;
    }

    // ── ENROLL user into class ───────────────────────────────────────────
    if ($_SERVER['REQUEST_METHOD'] === 'POST' && $action === 'enroll') {
        requireNotSuspended($pdo_conn);
        $d        = json_decode(file_get_contents('php://input'), true);
        $class_id = (int)($d['class_id'] ?? 0);
        $user_id  = trim((string)($d['user_id'] ?? ''));
        if (!$class_id || $user_id === '') {
            echo json_encode(['status' => 'error', 'message' => 'Invalid class or user.']); exit;
        }
        $chk = $pdo_conn->prepare("SELECT id FROM class_enrollments WHERE user_id=:uid AND class_id=:cid AND status='active' LIMIT 1");
        $chk->execute([':uid' => $user_id, ':cid' => $class_id]);
        if ($chk->fetch()) {
            echo json_encode(['status' => 'error', 'message' => 'User already enrolled in this class.']); exit;
        }
        $slot = $pdo_conn->prepare(
            "SELECT gc.max_slots, COUNT(ce.id) as taken FROM gym_classes gc
             LEFT JOIN class_enrollments ce ON ce.class_id = gc.id AND ce.status='active'
             WHERE gc.id = :cid GROUP BY gc.id"
        );
        $slot->execute([':cid' => $class_id]);
        $row = $slot->fetch(PDO::FETCH_ASSOC);
        if ($row && (int)$row['taken'] >= (int)$row['max_slots']) {
            echo json_encode(['status' => 'error', 'message' => 'Class is full.']); exit;
        }
        $ins = $pdo_conn->prepare("INSERT INTO class_enrollments (user_id, class_id) VALUES (:uid, :cid)");
        $ins->execute([':uid' => $user_id, ':cid' => $class_id]);
        require_once __DIR__ . '/db_activity_log.php';
        logActivity($pdo_conn, $_SESSION['user_id'] ?? 0, $_SESSION['username'] ?? 'system',
            $_SESSION['user_role'] ?? 'admin', 'User Enrolled in Class', 'Admin enrolled a member in a class',
            'insert', ($_SESSION['username'] ?? 'Admin') . ' enrolled user ID: ' . $user_id . ' in class ID: ' . $class_id);
        echo json_encode(['status' => 'success', 'message' => 'Client enrolled successfully.']);
        exit;
    }

    // ── ADD class ────────────────────────────────────────────────────────
    if ($_SERVER['REQUEST_METHOD'] === 'POST' && $action === 'add') {
        requireNotSuspended($pdo_conn);
        if (($_SESSION['user_role'] ?? '') !== 'super_admin') {
            echo json_encode(['status' => 'error', 'message' => 'Insufficient permissions.']); exit;
        }
        $d = json_decode(file_get_contents('php://input'), true);
        $stmt = $pdo_conn->prepare(
            "INSERT INTO gym_classes (class_name, coach_name, schedule_day, schedule_time, schedule_end_time, description, max_slots, is_active)
             VALUES (:name, :coach, :day, :start, :end, :desc, :slots, :active)"
        );
        $stmt->execute([
            ':name'   => trim($d['class_name'] ?? ''),
            ':coach'  => trim($d['coach_name'] ?? ''),
            ':day'    => $d['schedule_day'] ?? 'Monday',
            ':start'  => $d['schedule_time'] ?? '06:00:00',
            ':end'    => $d['schedule_end_time'] ?? '07:00:00',
            ':desc'   => trim($d['description'] ?? ''),
            ':slots'  => (int)($d['max_slots'] ?? 20),
            ':active' => isset($d['is_active']) ? (int)$d['is_active'] : 1,
        ]);
        require_once __DIR__ . '/db_activity_log.php';
        logActivity($pdo_conn, $_SESSION['user_id'] ?? 0, $_SESSION['username'] ?? 'system',
            $_SESSION['user_role'] ?? 'admin', 'Class Added', 'New gym class created',
            'insert', ($_SESSION['username'] ?? 'Admin') . ' added class: ' . trim($d['class_name'] ?? ''));
        echo json_encode(['status' => 'success', 'message' => 'Class added successfully.']);
        exit;
    }

    // ── EDIT class ───────────────────────────────────────────────────────
    if ($_SERVER['REQUEST_METHOD'] === 'POST' && $action === 'edit') {
        requireNotSuspended($pdo_conn);
        $d = json_decode(file_get_contents('php://input'), true);
        $id = (int)($d['id'] ?? 0);
        if (!$id) { echo json_encode(['status' => 'error', 'message' => 'Invalid ID']); exit; }
        $stmt = $pdo_conn->prepare(
            "UPDATE gym_classes SET class_name=:name, coach_name=:coach, schedule_day=:day,
             schedule_time=:start, schedule_end_time=:end, description=:desc,
             max_slots=:slots, is_active=:active WHERE id=:id"
        );
        $stmt->execute([
            ':name'   => trim($d['class_name'] ?? ''),
            ':coach'  => trim($d['coach_name'] ?? ''),
            ':day'    => $d['schedule_day'] ?? 'Monday',
            ':start'  => $d['schedule_time'] ?? '06:00:00',
            ':end'    => $d['schedule_end_time'] ?? '07:00:00',
            ':desc'   => trim($d['description'] ?? ''),
            ':slots'  => (int)($d['max_slots'] ?? 20),
            ':active' => isset($d['is_active']) ? (int)$d['is_active'] : 1,
            ':id'     => $id,
        ]);
        require_once __DIR__ . '/db_activity_log.php';
        logActivity($pdo_conn, $_SESSION['user_id'] ?? 0, $_SESSION['username'] ?? 'system',
            $_SESSION['user_role'] ?? 'admin', 'Class Updated', 'Gym class details edited',
            'update', ($_SESSION['username'] ?? 'Admin') . ' updated class ID: ' . $id);
        echo json_encode(['status' => 'success', 'message' => 'Class updated successfully.']);
        exit;
    }

    // ── DELETE class (soft) ──────────────────────────────────────────────
    if ($_SERVER['REQUEST_METHOD'] === 'POST' && $action === 'delete') {
        $d = json_decode(file_get_contents('php://input'), true);
        $id = (int)($d['id'] ?? 0);
        if (!$id) { echo json_encode(['status' => 'error', 'message' => 'Invalid ID']); exit; }
        $col = $pdo_conn->query("SELECT COUNT(*) FROM information_schema.COLUMNS WHERE TABLE_SCHEMA=DATABASE() AND TABLE_NAME='gym_classes' AND COLUMN_NAME='deleted_at'")->fetchColumn();
        if (!$col) $pdo_conn->exec("ALTER TABLE gym_classes ADD COLUMN deleted_at DATETIME DEFAULT NULL");
        $stmt = $pdo_conn->prepare("UPDATE gym_classes SET is_active=0, deleted_at=NOW() WHERE id=:id");
        $stmt->execute([':id' => $id]);
        require_once __DIR__ . '/db_activity_log.php';
        logActivity($pdo_conn, $_SESSION['user_id'] ?? 0, $_SESSION['username'] ?? 'system',
            $_SESSION['user_role'] ?? 'admin', 'Class Deleted', 'Gym class moved to archive',
            'delete', ($_SESSION['username'] ?? 'Admin') . ' deleted class ID: ' . $id);
        echo json_encode(['status' => 'success', 'message' => 'Class moved to archive.']);
        exit;
    }

    // ── Admin: submit delete request for a class ────────────────────────
    if ($_SERVER['REQUEST_METHOD'] === 'POST' && $action === 'requestDelete') {
        if (($_SESSION['user_role'] ?? '') !== 'admin') {
            echo json_encode(['status' => 'error', 'message' => 'Insufficient permissions.']); exit;
        }
        $d        = json_decode(file_get_contents('php://input'), true);
        $class_id = (int)($d['class_id'] ?? 0);
        $reason   = trim($d['reason'] ?? '');
        if (!$class_id || $reason === '') {
            echo json_encode(['status' => 'error', 'message' => 'Missing class ID or reason.']); exit;
        }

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

        $cls = $pdo_conn->prepare("SELECT class_name FROM gym_classes WHERE id=:id AND deleted_at IS NULL LIMIT 1");
        $cls->execute([':id' => $class_id]);
        $row = $cls->fetch(PDO::FETCH_ASSOC);
        if (!$row) { echo json_encode(['status' => 'error', 'message' => 'Class not found.']); exit; }

        $chk = $pdo_conn->prepare("SELECT id FROM access_requests WHERE role=:cid AND requested_feature='delete_class' AND status='pending' LIMIT 1");
        $chk->execute([':cid' => (string)$class_id]);
        if ($chk->fetch()) { echo json_encode(['status' => 'error', 'message' => 'A delete request for this class is already pending.']); exit; }

        $ins = $pdo_conn->prepare("INSERT INTO access_requests (user_id,username,full_name,role,requested_feature,message,status) VALUES (:uid,:uname,:fname,:cid,'delete_class',:reason,'pending')");
        $ins->execute([
            ':uid'    => $_SESSION['user_id']  ?? '',
            ':uname'  => $_SESSION['username'] ?? '',
            ':fname'  => $row['class_name'],
            ':cid'    => (string)$class_id,
            ':reason' => $reason,
        ]);
        require_once __DIR__ . '/db_activity_log.php';
        logActivity($pdo_conn, $_SESSION['user_id'] ?? 0, $_SESSION['username'] ?? 'system',
            $_SESSION['user_role'] ?? 'admin', 'Class Delete Requested', 'Admin submitted class deletion request',
            'delete', ($_SESSION['username'] ?? 'Admin') . ' requested deletion of class ID: ' . $class_id . ' — Reason: ' . $reason);
        echo json_encode(['status' => 'success', 'message' => 'Delete request submitted. Awaiting super admin approval.']);
        exit;
    }

    // ── Super admin: get class delete requests ───────────────────────────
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
        $where  = $filter === 'all' ? "WHERE ar.requested_feature='delete_class'" : "WHERE ar.requested_feature='delete_class' AND ar.status=:filter";
        $stmt = $pdo_conn->prepare(
            "SELECT ar.id, ar.user_id AS admin_id, ar.username AS admin_username,
                    ar.full_name AS class_name, ar.role AS class_id,
                    ar.message AS reason, ar.status, ar.reviewed_by, ar.reviewed_at, ar.created_at,
                    gc.coach_name, gc.schedule_day, gc.schedule_time
             FROM access_requests ar
             LEFT JOIN gym_classes gc ON gc.id = CAST(ar.role AS UNSIGNED)
             $where ORDER BY ar.created_at DESC"
        );
        if ($filter !== 'all') $stmt->bindValue(':filter', $filter);
        $stmt->execute();
        echo json_encode(['status' => 'success', 'requests' => $stmt->fetchAll(PDO::FETCH_ASSOC)]);
        exit;
    }

    // ── Super admin: approve class delete request ────────────────────────
    if ($_SERVER['REQUEST_METHOD'] === 'POST' && $action === 'approveDeleteRequest') {
        if (($_SESSION['user_role'] ?? '') !== 'super_admin') {
            echo json_encode(['status' => 'error', 'message' => 'Insufficient permissions.']); exit;
        }
        $d      = json_decode(file_get_contents('php://input'), true);
        $req_id = (int)($d['req_id'] ?? 0);
        if (!$req_id) { echo json_encode(['status' => 'error', 'message' => 'Missing request ID.']); exit; }
        $reqStmt = $pdo_conn->prepare("SELECT role AS class_id FROM access_requests WHERE id=:id AND requested_feature='delete_class' AND status='pending' LIMIT 1");
        $reqStmt->execute([':id' => $req_id]);
        $req = $reqStmt->fetch(PDO::FETCH_ASSOC);
        if (!$req) { echo json_encode(['status' => 'error', 'message' => 'Request not found or already reviewed.']); exit; }

        $pdo_conn->prepare("UPDATE gym_classes SET is_active=0, deleted_at=NOW() WHERE id=:id")->execute([':id' => (int)$req['class_id']]);
        $pdo_conn->prepare("UPDATE access_requests SET status='approved', reviewed_by=:rb, reviewed_at=:ra WHERE id=:id")
            ->execute([':rb' => $_SESSION['username'] ?? '', ':ra' => date('Y-m-d H:i:s'), ':id' => $req_id]);
        require_once __DIR__ . '/db_activity_log.php';
        logActivity($pdo_conn, $_SESSION['user_id'] ?? 0, $_SESSION['username'] ?? 'system',
            $_SESSION['user_role'] ?? 'super_admin', 'Class Delete Request Approved', 'Super admin approved class deletion request',
            'approve', ($_SESSION['username'] ?? 'Super Admin') . ' approved delete request ID: ' . $req_id . ' (class ID: ' . $req['class_id'] . ')');
        echo json_encode(['status' => 'success', 'message' => 'Approved. Class has been deleted.']);
        exit;
    }

    // ── Super admin: reject class delete request ─────────────────────────
    if ($_SERVER['REQUEST_METHOD'] === 'POST' && $action === 'rejectDeleteRequest') {
        if (($_SESSION['user_role'] ?? '') !== 'super_admin') {
            echo json_encode(['status' => 'error', 'message' => 'Insufficient permissions.']); exit;
        }
        $d      = json_decode(file_get_contents('php://input'), true);
        $req_id = (int)($d['req_id'] ?? 0);
        if (!$req_id) { echo json_encode(['status' => 'error', 'message' => 'Missing request ID.']); exit; }
        $upd = $pdo_conn->prepare("UPDATE access_requests SET status='rejected', reviewed_by=:rb, reviewed_at=:ra WHERE id=:id AND requested_feature='delete_class' AND status='pending'");
        $upd->execute([':rb' => $_SESSION['username'] ?? '', ':ra' => date('Y-m-d H:i:s'), ':id' => $req_id]);
        if ($upd->rowCount() > 0) {
            require_once __DIR__ . '/db_activity_log.php';
            logActivity($pdo_conn, $_SESSION['user_id'] ?? 0, $_SESSION['username'] ?? 'system',
                $_SESSION['user_role'] ?? 'super_admin', 'Class Delete Request Rejected', 'Super admin rejected class deletion request',
                'reject', ($_SESSION['username'] ?? 'Super Admin') . ' rejected delete request ID: ' . $req_id);
        }
        echo json_encode($upd->rowCount() > 0
            ? ['status' => 'success', 'message' => 'Delete request rejected.']
            : ['status' => 'error',   'message' => 'Request not found or already reviewed.']);
        exit;
    }

    // ── LIST deleted classes ─────────────────────────────────────────────
    if ($_SERVER['REQUEST_METHOD'] === 'GET' && $action === 'deleted') {
        $col = $pdo_conn->query("SELECT COUNT(*) FROM information_schema.COLUMNS WHERE TABLE_SCHEMA=DATABASE() AND TABLE_NAME='gym_classes' AND COLUMN_NAME='deleted_at'")->fetchColumn();
        if (!$col) $pdo_conn->exec("ALTER TABLE gym_classes ADD COLUMN deleted_at DATETIME DEFAULT NULL");
        $stmt = $pdo_conn->query(
            "SELECT id, class_name, coach_name, schedule_day, schedule_time, schedule_end_time, description, max_slots, deleted_at
             FROM gym_classes WHERE is_active=0 AND deleted_at IS NOT NULL
             ORDER BY deleted_at DESC"
        );
        echo json_encode(['status' => 'success', 'classes' => $stmt->fetchAll(PDO::FETCH_ASSOC)]);
        exit;
    }

    // ── RESTORE class ────────────────────────────────────────────────────
    if ($_SERVER['REQUEST_METHOD'] === 'POST' && $action === 'restore') {
        $d = json_decode(file_get_contents('php://input'), true);
        $id = (int)($d['id'] ?? 0);
        if (!$id) { echo json_encode(['status' => 'error', 'message' => 'Invalid ID']); exit; }
        $stmt = $pdo_conn->prepare("UPDATE gym_classes SET is_active=1, deleted_at=NULL WHERE id=:id");
        $stmt->execute([':id' => $id]);
        require_once __DIR__ . '/db_activity_log.php';
        logActivity($pdo_conn, $_SESSION['user_id'] ?? 0, $_SESSION['username'] ?? 'system',
            $_SESSION['user_role'] ?? 'super_admin', 'Class Restored', 'Gym class restored from archive',
            'restore', ($_SESSION['username'] ?? 'Admin') . ' restored class ID: ' . $id);
        echo json_encode(['status' => 'success', 'message' => 'Class restored.']);
        exit;
    }

    // ── PERMANENT DELETE class ───────────────────────────────────────────
    if ($_SERVER['REQUEST_METHOD'] === 'POST' && $action === 'permanentDelete') {
        if (($_SESSION['user_role'] ?? '') !== 'super_admin') {
            echo json_encode(['status' => 'error', 'message' => 'Insufficient permissions.']); exit;
        }
        $d = json_decode(file_get_contents('php://input'), true);
        $id = (int)($d['id'] ?? 0);
        if (!$id) { echo json_encode(['status' => 'error', 'message' => 'Invalid ID']); exit; }
        // Remove enrollments first to avoid orphaned records
        $pdo_conn->prepare("DELETE FROM class_enrollments WHERE class_id=:id")->execute([':id' => $id]);
        $stmt = $pdo_conn->prepare("DELETE FROM gym_classes WHERE id=:id AND is_active=0");
        $stmt->execute([':id' => $id]);
        require_once __DIR__ . '/db_activity_log.php';
        logActivity($pdo_conn, $_SESSION['user_id'] ?? 0, $_SESSION['username'] ?? 'system',
            $_SESSION['user_role'] ?? 'super_admin', 'Class Permanently Deleted', 'Gym class permanently removed',
            'delete', ($_SESSION['username'] ?? 'Admin') . ' permanently deleted class ID: ' . $id);
        echo json_encode(['status' => 'success', 'message' => 'Class permanently deleted.']);
        exit;
    }

    echo json_encode(['status' => 'error', 'message' => 'Invalid action']);
} catch (PDOException $e) {
    echo json_encode(['status' => 'error', 'message' => $e->getMessage()]);
} finally {
    $pdo_conn = null;
}
?>
