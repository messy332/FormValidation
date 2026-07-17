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
        $stmt = $pdo_conn->query(
            "SELECT gc.id, gc.class_name, gc.coach_name, gc.schedule_day,
                    gc.schedule_time, gc.schedule_end_time, gc.description,
                    gc.max_slots, gc.is_active,
                    COUNT(ce.id) as enrolled_count
             FROM gym_classes gc
             LEFT JOIN class_enrollments ce ON ce.class_id = gc.id AND ce.status = 'active'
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

    // ── ADD class ────────────────────────────────────────────────────────
    if ($_SERVER['REQUEST_METHOD'] === 'POST' && $action === 'add') {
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
        // Auto-add deleted_at column if missing
        try {
            $pdo_conn->query("SELECT deleted_at FROM gym_classes LIMIT 1");
        } catch (PDOException $col_e) {
            $pdo_conn->exec("ALTER TABLE gym_classes ADD COLUMN deleted_at DATETIME DEFAULT NULL");
        }
        $stmt = $pdo_conn->prepare("UPDATE gym_classes SET is_active=0, deleted_at=NOW() WHERE id=:id");
        $stmt->execute([':id' => $id]);
        echo json_encode(['status' => 'success', 'message' => 'Class moved to archive.']);
        exit;
    }

    // ── LIST deleted classes ─────────────────────────────────────────────
    if ($_SERVER['REQUEST_METHOD'] === 'GET' && $action === 'deleted') {
        // Check if deleted_at column exists, add it if not
        try {
            $pdo_conn->query("SELECT deleted_at FROM gym_classes LIMIT 1");
        } catch (PDOException $col_e) {
            $pdo_conn->exec("ALTER TABLE gym_classes ADD COLUMN deleted_at DATETIME DEFAULT NULL");
        }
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
