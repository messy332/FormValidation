<?php
session_start();
require_once __DIR__ . '/../../db/roles.php';
requireMinRole('super_admin'); // super_admin only
header('Cache-Control: no-cache, no-store, must-revalidate');
header('Pragma: no-cache');
header('Expires: 0');

require_once __DIR__ . '/../../db/db_connection.php';

// Fetch DB name
$db_name = 'prem_fitness_gym';

// Count tables in the database
$tbl_stmt = $pdo_conn->query(
    "SELECT TABLE_NAME, TABLE_ROWS, DATA_LENGTH, INDEX_LENGTH, TABLE_COLLATION, CREATE_TIME
     FROM information_schema.TABLES
     WHERE TABLE_SCHEMA = '$db_name'
     ORDER BY TABLE_NAME ASC"
);
$tables = $tbl_stmt->fetchAll(PDO::FETCH_ASSOC);
$table_count = count($tables);

// Total user records
$user_stmt = $pdo_conn->query("SELECT COUNT(*) FROM signup WHERE is_deleted = 0");
$total_users = (int)$user_stmt->fetchColumn();

// Total activity logs
$log_stmt = $pdo_conn->query("SELECT COUNT(*) FROM activity_logs");
$total_logs = (int)$log_stmt->fetchColumn();

// Total database size (sum of data + index across all tables)
$size_stmt = $pdo_conn->query(
    "SELECT SUM(DATA_LENGTH + INDEX_LENGTH) as total_size
     FROM information_schema.TABLES
     WHERE TABLE_SCHEMA = '$db_name'"
);
$total_size_bytes = (int)($size_stmt->fetchColumn() ?? 0);

$pdo_conn = null;

// Format bytes to human-readable
function formatBytes($bytes) {
    if ($bytes >= 1048576) return round($bytes / 1048576, 2) . ' MB';
    if ($bytes >= 1024)    return round($bytes / 1024, 2) . ' KB';
    return $bytes . ' B';
}

$total_size = formatBytes($total_size_bytes);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="icon" href="../../../images/logo/logo.png">
    <link rel="stylesheet" href="../../../css/tailwind.min.css?v=<?php echo time(); ?>">
    <link rel="stylesheet" href="../../../css/dashboard.css?v=<?php echo time(); ?>">
    <title>Database Management</title>
</head>
<body>
<div id="layout">
    <header id="topbar">
        <button onclick="toggleSidebar()" style="background:none;border:none;cursor:pointer;padding:4px;margin-right:12px;">
            <svg width="22" height="22" fill="none" stroke="#fff" stroke-width="2" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h16M4 18h16"/>
            </svg>
        </button>
        <span style="color:#fff;font-weight:600;font-size:15px;">Prem Fitness Gym</span>
    </header>
    <div id="page-body">
        <aside id="sidebar">
            <?php require_once __DIR__ . '/../../components/navbar/nav_dash.php' ?>
        </aside>
        <main id="main-content">
            <h2 style="font-size:24px;font-weight:700;margin-bottom:4px;">Database Management</h2>
            <p style="color:#9ca3af;margin-bottom:24px;">View database statistics and table information.</p>

            <!-- Tables list -->
            <div style="background:#fff;border-radius:12px;overflow:hidden;border:1px solid #e5e7eb;margin-bottom:20px;">
                <div style="padding:16px 20px;border-bottom:1px solid #e5e7eb;display:flex;align-items:center;justify-content:space-between;flex-wrap:wrap;gap:8px;">
                    <span style="color:#111827;font-weight:600;font-size:14px;">Tables in <code style="background:#f3f4f6;padding:2px 6px;border-radius:4px;font-size:12px;"><?php echo htmlspecialchars($db_name); ?></code></span>
                    <div style="display:flex;align-items:center;gap:8px;flex-wrap:wrap;">
                        <a href="http://localhost/phpmyadmin" target="_blank"
                           style="display:inline-flex;align-items:center;gap:6px;padding:7px 14px;background:#7f1d1d;color:#fff;border-radius:8px;font-size:12px;font-weight:600;text-decoration:none;">
                            <svg width="13" height="13" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"/>
                            </svg>
                            Open phpMyAdmin
                        </a>
                    </div>
                </div>
                <div style="overflow-x:auto;">
                    <table style="width:100%;border-collapse:collapse;font-size:13px;">
                        <thead>
                            <tr style="background:#f9fafb;color:#6b7280;text-transform:uppercase;font-size:11px;letter-spacing:.05em;">
                                <th style="padding:12px 20px;text-align:left;">#</th>
                                <th style="padding:12px 20px;text-align:left;">Table Name</th>
                                <th style="padding:12px 20px;text-align:right;">Rows</th>
                                <th style="padding:12px 20px;text-align:right;">Data Size</th>
                                <th style="padding:12px 20px;text-align:right;">Index Size</th>
                                <th style="padding:12px 20px;text-align:left;">Collation</th>
                                <th style="padding:12px 20px;text-align:left;">Created</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($tables as $i => $t):
                                $bg        = $i % 2 === 0 ? '#fff' : '#f9fafb';
                                $dataSize  = formatBytes(($t['DATA_LENGTH']  ?? 0));
                                $indexSize = formatBytes(($t['INDEX_LENGTH'] ?? 0));
                                $created   = $t['CREATE_TIME'] ? date('M j, Y', strtotime($t['CREATE_TIME'])) : '-';
                            ?>
                            <tr style="border-bottom:1px solid #e5e7eb;background:<?php echo $bg; ?>;" onmouseover="this.style.background='#f0f9ff'" onmouseout="this.style.background='<?php echo $bg; ?>'">
                                <td style="padding:11px 20px;color:#9ca3af;"><?php echo $i + 1; ?></td>
                                <td style="padding:11px 20px;">
                                    <code style="background:#f3f4f6;padding:2px 8px;border-radius:4px;font-size:12px;color:#111827;font-weight:600;"><?php echo htmlspecialchars($t['TABLE_NAME']); ?></code>
                                </td>
                                <td style="padding:11px 20px;text-align:right;color:#374151;font-weight:600;"><?php echo number_format((int)($t['TABLE_ROWS'] ?? 0)); ?></td>
                                <td style="padding:11px 20px;text-align:right;color:#6b7280;"><?php echo $dataSize; ?></td>
                                <td style="padding:11px 20px;text-align:right;color:#6b7280;"><?php echo $indexSize; ?></td>
                                <td style="padding:11px 20px;color:#6b7280;font-size:12px;"><?php echo htmlspecialchars($t['TABLE_COLLATION'] ?? '-'); ?></td>
                                <td style="padding:11px 20px;color:#6b7280;font-size:12px;"><?php echo $created; ?></td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>

            <?php require_once __DIR__ . '/../../components/footer/footer.php' ?>
        </main>
    </div>
</div>
<script src="../../../js/dashboard.js?v=<?php echo time(); ?>"></script>

</body>
</html>
