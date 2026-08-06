<?php
session_start();
require_once __DIR__ . '/roles.php';
requireMinRole('admin');
header('Content-Type: application/json');
require_once __DIR__ . '/db_connection.php';

$action = $_GET['action'] ?? '';

try {
    // ── LIST all payments with member info ───────────────────────────────
    if ($_SERVER['REQUEST_METHOD'] === 'GET' && $action === 'list') {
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
        if (($_SESSION['user_role'] ?? '') !== 'super_admin') {
            echo json_encode(['status' => 'error', 'message' => 'Insufficient permissions.']); exit;
        }
        $d = json_decode(file_get_contents('php://input'), true);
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
        echo json_encode(['status' => 'success', 'message' => 'Payment record added.']);
        exit;
    }

    // ── EDIT payment ─────────────────────────────────────────────────────
    if ($_SERVER['REQUEST_METHOD'] === 'POST' && $action === 'edit') {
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
        echo json_encode(['status' => 'success', 'message' => 'Payment updated.']);
        exit;
    }

    // ── DELETE payment ───────────────────────────────────────────────────
    if ($_SERVER['REQUEST_METHOD'] === 'POST' && $action === 'delete') {
        $d  = json_decode(file_get_contents('php://input'), true);
        $id = (int)($d['id'] ?? 0);
        if (!$id) { echo json_encode(['status' => 'error', 'message' => 'Invalid ID']); exit; }
        $stmt = $pdo_conn->prepare("UPDATE payments SET is_deleted=1, deleted_at=NOW() WHERE id=:id");
        $stmt->execute([':id' => $id]);
        echo json_encode(['status' => 'success', 'message' => 'Payment record moved to archive.']);
        exit;
    }

    // ── LIST deleted payments ────────────────────────────────────────────
    if ($_SERVER['REQUEST_METHOD'] === 'GET' && $action === 'deleted') {
        $stmt = $pdo_conn->query(
            "SELECT p.id, p.user_id, p.plan_name, p.amount, p.status, p.paid_at, p.due_date, p.deleted_at,
                    CONCAT(COALESCE(s.first_name,''), ' ', COALESCE(s.last_name,'')) AS full_name,
                    s.username
             FROM payments p
             JOIN signup s ON s.id = p.user_id
             WHERE p.is_deleted = 1
             ORDER BY p.deleted_at DESC"
        );
        echo json_encode(['status' => 'success', 'payments' => $stmt->fetchAll(PDO::FETCH_ASSOC)]);
        exit;
    }

    // ── RESTORE payment ──────────────────────────────────────────────────
    if ($_SERVER['REQUEST_METHOD'] === 'POST' && $action === 'restore') {
        $d  = json_decode(file_get_contents('php://input'), true);
        $id = (int)($d['id'] ?? 0);
        if (!$id) { echo json_encode(['status' => 'error', 'message' => 'Invalid ID']); exit; }
        $stmt = $pdo_conn->prepare("UPDATE payments SET is_deleted=0, deleted_at=NULL WHERE id=:id");
        $stmt->execute([':id' => $id]);
        echo json_encode(['status' => 'success', 'message' => 'Payment record restored.']);
        exit;
    }

    echo json_encode(['status' => 'error', 'message' => 'Invalid action']);
} catch (PDOException $e) {
    echo json_encode(['status' => 'error', 'message' => $e->getMessage()]);
} finally {
    $pdo_conn = null;
}
?>
