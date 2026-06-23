<?php
// Backend handler for the Dashboard page
// Returns: summary stats, 7-day registration trend, user status donut data

session_start();
require_once __DIR__ . '/roles.php';
requireLogin();

header('Content-Type: application/json');
require_once __DIR__ . '/db_connection.php';

try {
    // ── Summary cards ─────────────────────────────────────────────────────
    // Total active (approved) users
    $s = $pdo_conn->query("SELECT COUNT(*) FROM signup WHERE status='approved' AND is_deleted=0");
    $total_users = (int)$s->fetchColumn();

    // Total all users (excluding deleted)
    $s = $pdo_conn->query("SELECT COUNT(*) FROM signup WHERE is_deleted=0");
    $total_all = (int)$s->fetchColumn();

    // Pending approvals
    $s = $pdo_conn->query("SELECT COUNT(*) FROM signup WHERE status='pending' AND is_deleted=0");
    $pending = (int)$s->fetchColumn();

    // Suspended (blocked) accounts
    $s = $pdo_conn->query("SELECT COUNT(*) FROM signup WHERE status='blocked' AND is_deleted=0");
    $suspended = (int)$s->fetchColumn();

    // Total logins today from activity_logs
    $s = $pdo_conn->query("SELECT COUNT(*) FROM activity_logs WHERE action_type='login' AND DATE(created_at)=CURDATE()");
    $logins_today = (int)$s->fetchColumn();

    // ── 7-day registration trend ──────────────────────────────────────────
    // Count new registrations per day for the last 7 days
    $trend_stmt = $pdo_conn->query(
        "SELECT DATE(created_time) as day, COUNT(*) as count
         FROM signup
         WHERE created_time >= DATE_SUB(CURDATE(), INTERVAL 6 DAY)
           AND is_deleted = 0
         GROUP BY DATE(created_time)
         ORDER BY day ASC"
    );
    $trend_raw = $trend_stmt->fetchAll(PDO::FETCH_ASSOC);

    // Fill in missing days with 0 so the chart always has 7 points
    $trend_labels = [];
    $trend_data   = [];
    $trend_map    = [];
    foreach ($trend_raw as $row) {
        $trend_map[$row['day']] = (int)$row['count'];
    }
    for ($i = 6; $i >= 0; $i--) {
        $day = date('Y-m-d', strtotime("-$i days"));
        $trend_labels[] = date('M j', strtotime($day)); // e.g. "Jun 13"
        $trend_data[]   = $trend_map[$day] ?? 0;
    }

    // ── Bar chart: daily logins last 7 days ──────────────────────────────
    $bar_stmt = $pdo_conn->query(
        "SELECT DATE(created_at) as day, COUNT(*) as count
         FROM activity_logs
         WHERE action_type='login'
           AND created_at >= DATE_SUB(CURDATE(), INTERVAL 6 DAY)
         GROUP BY DATE(created_at)
         ORDER BY day ASC"
    );
    $bar_raw = $bar_stmt->fetchAll(PDO::FETCH_ASSOC);
    $bar_map = [];
    foreach ($bar_raw as $row) {
        $bar_map[$row['day']] = (int)$row['count'];
    }
    $bar_labels = [];
    $bar_data   = [];
    for ($i = 6; $i >= 0; $i--) {
        $day = date('Y-m-d', strtotime("-$i days"));
        $bar_labels[] = date('M j', strtotime($day));
        $bar_data[]   = $bar_map[$day] ?? 0;
    }

    // ── Donut chart: user status breakdown ───────────────────────────────
    $donut_stmt = $pdo_conn->query(
        "SELECT status, COUNT(*) as count
         FROM signup
         WHERE is_deleted = 0
         GROUP BY status"
    );
    $donut_raw    = $donut_stmt->fetchAll(PDO::FETCH_ASSOC);
    $donut_labels = [];
    $donut_data   = [];
    $donut_colors = [
        'approved' => '#22c55e',
        'pending'  => '#f59e0b',
        'rejected' => '#ef4444',
        'blocked'  => '#6b7280',
    ];
    $donut_bg = [];
    foreach ($donut_raw as $row) {
        $donut_labels[] = ucfirst($row['status'] === 'blocked' ? 'Suspended' : $row['status']);
        $donut_data[]   = (int)$row['count'];
        $donut_bg[]     = $donut_colors[$row['status']] ?? '#9ca3af';
    }

    echo json_encode([
        'status'        => 'success',
        'cards'         => [
            'total_users'  => $total_users,
            'total_all'    => $total_all,
            'pending'      => $pending,
            'suspended'    => $suspended,
            'logins_today' => $logins_today,
        ],
        'trend'  => ['labels' => $trend_labels, 'data' => $trend_data],
        'bar'    => ['labels' => $bar_labels,   'data' => $bar_data],
        'donut'  => ['labels' => $donut_labels, 'data' => $donut_data, 'colors' => $donut_bg],
    ]);

} catch (PDOException $e) {
    echo json_encode(['status' => 'error', 'message' => $e->getMessage()]);
} finally {
    $pdo_conn = null;
}
?>
