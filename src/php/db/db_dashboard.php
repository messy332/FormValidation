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

    // ── Member-specific data ─────────────────────────────────────────────
    $member_id = $_SESSION['user_id'] ?? null;

    // Member login trend (last 7 days)
    $m_trend_stmt = $pdo_conn->prepare(
        "SELECT DATE(created_at) as day, COUNT(*) as count
         FROM activity_logs
         WHERE username = :uname AND action_type = 'login'
           AND created_at >= DATE_SUB(CURDATE(), INTERVAL 6 DAY)
         GROUP BY DATE(created_at)
         ORDER BY day ASC"
    );
    $m_trend_stmt->execute([':uname' => $_SESSION['username'] ?? '']);
    $m_trend_raw = $m_trend_stmt->fetchAll(PDO::FETCH_ASSOC);
    $m_trend_map = [];
    foreach ($m_trend_raw as $row) {
        $m_trend_map[$row['day']] = (int)$row['count'];
    }
    $m_trend_labels = [];
    $m_trend_data   = [];
    for ($i = 6; $i >= 0; $i--) {
        $day = date('Y-m-d', strtotime("-$i days"));
        $m_trend_labels[] = date('M j', strtotime($day));
        $m_trend_data[]   = $m_trend_map[$day] ?? 0;
    }

    // Member activity breakdown by type (last 30 days)
    $m_bar_stmt = $pdo_conn->prepare(
        "SELECT action_type, COUNT(*) as count
         FROM activity_logs
         WHERE username = :uname
           AND created_at >= DATE_SUB(CURDATE(), INTERVAL 29 DAY)
         GROUP BY action_type"
    );
    $m_bar_stmt->execute([':uname' => $_SESSION['username'] ?? '']);
    $m_bar_raw    = $m_bar_stmt->fetchAll(PDO::FETCH_ASSOC);
    $m_bar_labels = [];
    $m_bar_data   = [];
    foreach ($m_bar_raw as $row) {
        $m_bar_labels[] = ucfirst($row['action_type']);
        $m_bar_data[]   = (int)$row['count'];
    }

    // Member profile info (join date, status)
    $m_prof_stmt = $pdo_conn->prepare(
        "SELECT status, created_time FROM signup WHERE id = :uid AND is_deleted = 0 LIMIT 1"
    );
    $m_prof_stmt->execute([':uid' => $member_id]);
    $m_prof = $m_prof_stmt->fetch(PDO::FETCH_ASSOC);

    // Total logins by this member — match by username to stay consistent with the logs page
    $m_username = $_SESSION['username'] ?? '';
    $m_login_stmt = $pdo_conn->prepare(
        "SELECT COUNT(*) FROM activity_logs WHERE username = :uname AND action_type = 'login'"
    );
    $m_login_stmt->execute([':uname' => $m_username]);
    $m_total_logins = (int)$m_login_stmt->fetchColumn();

    // Logins today by this member
    $m_today_stmt = $pdo_conn->prepare(
        "SELECT COUNT(*) FROM activity_logs WHERE username = :uname AND action_type = 'login' AND DATE(created_at) = CURDATE()"
    );
    $m_today_stmt->execute([':uname' => $m_username]);
    $m_logins_today = (int)$m_today_stmt->fetchColumn();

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
        'member' => [
            'login_trend'    => ['labels' => $m_trend_labels, 'data' => $m_trend_data],
            'activity_bar'   => ['labels' => $m_bar_labels,   'data' => $m_bar_data],
            'status'         => $m_prof['status'] ?? 'unknown',
            'joined'         => $m_prof['created_time'] ?? null,
            'total_logins'   => $m_total_logins,
            'logins_today'   => $m_logins_today,
        ],
    ]);

} catch (PDOException $e) {
    echo json_encode(['status' => 'error', 'message' => $e->getMessage()]);
} finally {
    $pdo_conn = null;
}
?>
