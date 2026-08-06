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
        echo json_encode(['status' => 'success', 'message' => 'Client enrolled successfully.']);
        exit;
    }

    // ── ADD class ────────────────────────────────────────────────────────
    if ($_SERVER['REQUEST_METHOD'] === 'POST' && $action === 'add') {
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
        echo json_encode(['status' => 'success', 'message' => 'Class added successfully.']);
        exit;
    }

    // ── EDIT class ───────────────────────────────────────────────────────
    if ($_SERVER['REQUEST_METHOD'] === 'POST' && $action === 'edit') {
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
        echo json_encode(['status' => 'success', 'message' => 'Class moved to archive.']);
        exit;
    }

    // ── LIST deleted classes ─────────────────────────────────────────────
    if ($_SERVER['REQUEST_METHOD'] === 'GET' && $action === 'deleted') {
        $col = $pdo_conn->query("SELECT COUNT(*) FROM information_schema.COLUMNS WHERE TABLE_SCHEMA=DATABASE() AND TABLE_NAME='gym_classes' AND COLUMN_NAME='deleted_at'")->fetchColumn();
        if (!$col) $pdo_conn->exec("ALTER TABLE gym_classes ADD COLUMN deleted_at DATETIME DEFAULT NULL");
        $stmt = $pdo_conn->query(
            "SELECT id, class_name, coach_name, schedule_day, schedule_time, schedule_end_time, description, max_slots, deleted_at
             FROM gym_classes WHERE is_active=0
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
        echo json_encode(['status' => 'success', 'message' => 'Class restored.']);
        exit;
    }

    echo json_encode(['status' => 'error', 'message' => 'Invalid action']);
} catch (PDOException $e) {
    echo json_encode(['status' => 'error', 'message' => $e->getMessage()]);
} finally {
    $pdo_conn = null;
}
?>
