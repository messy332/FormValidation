<?php
// Member dashboard widgets: enrolled class, schedule, weight progress, payment status
session_start();
require_once __DIR__ . '/roles.php';
requireLogin();

header('Content-Type: application/json');
require_once __DIR__ . '/db_connection.php';

$uid    = (string)($_SESSION['user_id'] ?? '');
$action = $_GET['action'] ?? 'get';

try {
    // ── Unenroll from a class (POST) ────────────────────────────────────
    if ($_SERVER['REQUEST_METHOD'] === 'POST' && $action === 'unenroll') {
        $class_id = isset($_POST['class_id']) ? (int)$_POST['class_id'] : 0;
        if (!$class_id || $uid === '') {
            echo json_encode(['status' => 'error', 'message' => 'Invalid request']);
            exit;
        }
        $stmt = $pdo_conn->prepare(
            "UPDATE class_enrollments SET status = 'cancelled'
             WHERE user_id = :uid AND class_id = :cid AND status = 'active'"
        );
        $stmt->execute([':uid' => $uid, ':cid' => $class_id]);

        if ($stmt->rowCount() > 0) {
            require_once __DIR__ . '/db_activity_log.php';
            logActivity($pdo_conn, $uid, $_SESSION['username'] ?? 'unknown',
                $_SESSION['user_role'] ?? 'user', 'Class Unenrolled', 'Member unenrolled from a class',
                'delete', ($_SESSION['username'] ?? 'Member') . ' unenrolled from class ID: ' . $class_id);
            echo json_encode(['status' => 'success', 'message' => 'Unenrolled successfully.']);
        } else {
            echo json_encode(['status' => 'error', 'message' => 'No active enrollment found for this class.']);
        }
        exit;
    }

    // ── Enroll in a class (POST) ─────────────────────────────────────────
    if ($_SERVER['REQUEST_METHOD'] === 'POST' && $action === 'enroll') {
        $class_id = isset($_POST['class_id']) ? (int)$_POST['class_id'] : 0;
        if (!$class_id) { echo json_encode(['status' => 'error', 'message' => 'Invalid class']); exit; }

        // Check slots
        $slot_stmt = $pdo_conn->prepare(
            "SELECT gc.max_slots, gc.schedule_day, gc.schedule_time, gc.schedule_end_time,
                    COUNT(ce.id) as taken
             FROM gym_classes gc
             LEFT JOIN class_enrollments ce ON ce.class_id = gc.id AND ce.status = 'active'
             WHERE gc.id = :cid AND gc.is_active = 1
             GROUP BY gc.id"
        );
        $slot_stmt->execute([':cid' => $class_id]);
        $slot = $slot_stmt->fetch(PDO::FETCH_ASSOC);
        if (!$slot) { echo json_encode(['status' => 'error', 'message' => 'Class not found']); exit; }
        if ($slot['taken'] >= $slot['max_slots']) { echo json_encode(['status' => 'error', 'message' => 'Class is full']); exit; }

        // Already enrolled in this class?
        $already = $pdo_conn->prepare(
            "SELECT id FROM class_enrollments WHERE user_id=:uid AND class_id=:cid AND status='active' LIMIT 1"
        );
        $already->execute([':uid' => $uid, ':cid' => $class_id]);
        if ($already->fetch()) { echo json_encode(['status' => 'error', 'message' => 'Already enrolled in this class']); exit; }

        // Conflict check — same day, overlapping time with any active enrollment
        $conflict_stmt = $pdo_conn->prepare(
            "SELECT gc.class_name
             FROM class_enrollments ce
             JOIN gym_classes gc ON gc.id = ce.class_id
             WHERE ce.user_id = :uid AND ce.status = 'active'
               AND gc.schedule_day = :day
               AND gc.schedule_time    < :end_time
               AND gc.schedule_end_time > :start_time
             LIMIT 1"
        );
        $conflict_stmt->execute([
            ':uid'        => $uid,
            ':day'        => $slot['schedule_day'],
            ':start_time' => $slot['schedule_time'],
            ':end_time'   => $slot['schedule_end_time'],
        ]);
        $conflict = $conflict_stmt->fetch(PDO::FETCH_ASSOC);
        if ($conflict) {
            echo json_encode(['status' => 'error', 'message' => 'Schedule conflict with ' . $conflict['class_name']]);
            exit;
        }

        // Enroll
        $ins = $pdo_conn->prepare("INSERT INTO class_enrollments (user_id, class_id) VALUES (:uid, :cid)");
        $ins->execute([':uid' => $uid, ':cid' => $class_id]);
        require_once __DIR__ . '/db_activity_log.php';
        logActivity($pdo_conn, $uid, $_SESSION['username'] ?? 'unknown',
            $_SESSION['user_role'] ?? 'user', 'Class Enrolled', 'Member enrolled in a class',
            'insert', ($_SESSION['username'] ?? 'Member') . ' enrolled in class ID: ' . $class_id);
        echo json_encode(['status' => 'success', 'message' => 'Successfully enrolled!']);
        exit;
    }

    // ── Log weight (POST) ────────────────────────────────────────────────
    if ($_SERVER['REQUEST_METHOD'] === 'POST' && $action === 'log_weight') {
        $weight = isset($_POST['weight']) ? (float)$_POST['weight'] : 0;
        if ($weight <= 0 || $weight > 500) {
            echo json_encode(['status' => 'error', 'message' => 'Invalid weight']);
            exit;
        }
        // Ensure weight_logs table exists
        $pdo_conn->exec("CREATE TABLE IF NOT EXISTS `weight_logs` (
            `id` INT AUTO_INCREMENT PRIMARY KEY,
            `user_id` VARCHAR(10) NOT NULL,
            `weight_kg` DECIMAL(5,2) NOT NULL,
            `logged_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
            INDEX `idx_weight_logs_user_id` (`user_id`)
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4");
        // One log per day
        $check = $pdo_conn->prepare(
            "SELECT id FROM weight_logs WHERE user_id = :uid AND DATE(logged_at) = CURDATE() LIMIT 1"
        );
        $check->execute([':uid' => $uid]);
        if ($check->fetch()) {
            // Update today's entry
            $upd = $pdo_conn->prepare(
                "UPDATE weight_logs SET weight_kg = :w WHERE user_id = :uid AND DATE(logged_at) = CURDATE()"
            );
            $upd->execute([':w' => $weight, ':uid' => $uid]);
        } else {
            $ins = $pdo_conn->prepare(
                "INSERT INTO weight_logs (user_id, weight_kg) VALUES (:uid, :w)"
            );
            $ins->execute([':uid' => $uid, ':w' => $weight]);
        }
        require_once __DIR__ . '/db_activity_log.php';
        logActivity($pdo_conn, $uid, $_SESSION['username'] ?? 'unknown',
            $_SESSION['user_role'] ?? 'user', 'Weight Logged', 'Member logged body weight',
            'insert', ($_SESSION['username'] ?? 'Member') . ' logged weight: ' . $weight . ' kg');
        echo json_encode(['status' => 'success']);
        exit;
    }

    // ── GET data ─────────────────────────────────────────────────────────

    // Ensure weight_logs table exists
    $pdo_conn->exec("CREATE TABLE IF NOT EXISTS `weight_logs` (
        `id` INT AUTO_INCREMENT PRIMARY KEY,
        `user_id` VARCHAR(10) NOT NULL,
        `weight_kg` DECIMAL(5,2) NOT NULL,
        `logged_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
        INDEX `idx_weight_logs_user_id` (`user_id`)
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4");

    // All enrolled classes
    $class_stmt = $pdo_conn->prepare(
        "SELECT gc.id, gc.class_name, gc.coach_name, gc.schedule_day, gc.schedule_time, gc.schedule_end_time, gc.description,
                ce.enrolled_at
         FROM class_enrollments ce
         JOIN gym_classes gc ON gc.id = ce.class_id
         WHERE ce.user_id = :uid AND ce.status = 'active'
         ORDER BY FIELD(gc.schedule_day,'Monday','Tuesday','Wednesday','Thursday','Friday','Saturday','Sunday')"
    );
    $class_stmt->execute([':uid' => $uid]);
    $enrolled_classes = $class_stmt->fetchAll(PDO::FETCH_ASSOC);
    $enrolled_class   = !empty($enrolled_classes) ? $enrolled_classes[0] : null; // keep for backward compat

    // Next session: find the next upcoming day of the week for that class
    $next_session = null;
    if ($enrolled_class) {
        $days_map = ['Sunday'=>0,'Monday'=>1,'Tuesday'=>2,'Wednesday'=>3,'Thursday'=>4,'Friday'=>5,'Saturday'=>6];
        $target_day = $days_map[$enrolled_class['schedule_day']] ?? null;
        if ($target_day !== null) {
            $today     = (int)date('w');
            $diff      = ($target_day - $today + 7) % 7;
            $diff      = $diff === 0 ? 7 : $diff; // if today, show next week
            $next_date = date('M j, Y', strtotime("+{$diff} days"));
            $next_session = $next_date . ' at ' . $enrolled_class['schedule_time'];
        }
    }

    // Weight logs — last 7 entries
    $weight_stmt = $pdo_conn->prepare(
        "SELECT DATE_FORMAT(logged_at, '%b %e') as label, weight_kg
         FROM weight_logs
         WHERE user_id = :uid
         ORDER BY logged_at DESC
         LIMIT 7"
    );
    $weight_stmt->execute([':uid' => $uid]);
    $weight_rows = array_reverse($weight_stmt->fetchAll(PDO::FETCH_ASSOC));
    $weight_labels = array_column($weight_rows, 'label');
    $weight_data   = array_map('floatval', array_column($weight_rows, 'weight_kg'));

    // Latest payment record
    $pay_stmt = $pdo_conn->prepare(
        "SELECT amount, status, paid_at, due_date, plan_name
         FROM payments WHERE user_id = :uid AND is_deleted = 0 ORDER BY due_date DESC LIMIT 1"
    );
    $pay_stmt->execute([':uid' => $uid]);
    $payment = $pay_stmt->fetch(PDO::FETCH_ASSOC);

    // All payment history
    $all_pay_stmt = $pdo_conn->prepare(
        "SELECT plan_name, amount, status, paid_at, due_date
         FROM payments WHERE user_id = :uid AND is_deleted = 0 ORDER BY due_date DESC"
    );
    $all_pay_stmt->execute([':uid' => $uid]);
    $all_payments = $all_pay_stmt->fetchAll(PDO::FETCH_ASSOC);

    // All active classes with enrollment counts
    $all_classes_stmt = $pdo_conn->query(
        "SELECT gc.id, gc.class_name, gc.coach_name, gc.schedule_day, gc.schedule_time, gc.schedule_end_time,
                gc.description, gc.max_slots,
                COUNT(ce.id) as enrolled_count
         FROM gym_classes gc
         LEFT JOIN class_enrollments ce ON ce.class_id = gc.id AND ce.status = 'active'
         WHERE gc.is_active = 1
         GROUP BY gc.id
         ORDER BY FIELD(gc.schedule_day,'Monday','Tuesday','Wednesday','Thursday','Friday','Saturday','Sunday')"
    );
    $all_classes = $all_classes_stmt->fetchAll(PDO::FETCH_ASSOC);

    echo json_encode([
        'status'          => 'success',
        'enrolled_class'  => $enrolled_class,
        'enrolled_classes'=> $enrolled_classes,
        'next_session'    => $next_session,
        'weight'          => ['labels' => $weight_labels, 'data' => $weight_data],
        'payment'         => $payment,
        'all_payments'    => $all_payments,
        'all_classes'     => $all_classes,
    ]);

} catch (PDOException $e) {
    echo json_encode(['status' => 'error', 'message' => $e->getMessage()]);
} finally {
    $pdo_conn = null;
}
?>
