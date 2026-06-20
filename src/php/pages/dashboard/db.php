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

            <!-- Summary Cards -->
            <div style="display:grid;grid-template-columns:repeat(auto-fill,minmax(180px,1fr));gap:16px;margin-bottom:24px;">

                <div style="background:#fff;border-radius:12px;padding:20px;border:1px solid #e5e7eb;display:flex;align-items:center;gap:16px;">
                    <svg width="22" height="22" fill="none" stroke="#06b6d4" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M4 7v10c0 2 1 3 3 3h10c2 0 3-1 3-3V7M4 7c0-2 1-3 3-3h10c2 0 3 1 3 3M4 7h16M10 11h4"/>
                    </svg>
                    <div>
                        <p style="font-size:12px;color:black;margin-bottom:2px;">Total Tables</p>
                        <p style="font-size:24px;font-weight:800;color:#111827;margin:0;"><?php echo $table_count; ?></p>
                    </div>
                </div>

                <div style="background:#fff;border-radius:12px;padding:20px;border:1px solid #e5e7eb;display:flex;align-items:center;gap:16px;">
                    <svg width="22" height="22" fill="none" stroke="#16a34a" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"/>
                    </svg>
                    <div>
                        <p style="font-size:12px;color:black;margin-bottom:2px;">User Records</p>
                        <p style="font-size:24px;font-weight:800;color:#111827;margin:0;"><?php echo $total_users; ?></p>
                    </div>
                </div>

                <div style="background:#fff;border-radius:12px;padding:20px;border:1px solid #e5e7eb;display:flex;align-items:center;gap:16px;">
                    <svg width="22" height="22" fill="none" stroke="#8b5cf6" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                    </svg>
                    <div>
                        <p style="font-size:12px;color:black;margin-bottom:2px;">Activity Logs</p>
                        <p style="font-size:24px;font-weight:800;color:#111827;margin:0;"><?php echo $total_logs; ?></p>
                    </div>
                </div>

                <div style="background:#fff;border-radius:12px;padding:20px;border:1px solid #e5e7eb;display:flex;align-items:center;gap:16px;">
                    <svg width="22" height="22" fill="none" stroke="#f59e0b" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M5 12h14M5 12a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v4a2 2 0 01-2 2M5 12a2 2 0 00-2 2v4a2 2 0 002 2h14a2 2 0 002-2v-4a2 2 0 00-2-2"/>
                    </svg>
                    <div>
                        <p style="font-size:12px;color:black;margin-bottom:2px;">Engine</p>
                        <p style="font-size:24px;font-weight:800;color:#111827;margin:0;">MySQL</p>
                    </div>
                </div>

                <!-- 5th card: Total DB Size -->
                <div style="background:#fff;border-radius:12px;padding:20px;border:1px solid #e5e7eb;display:flex;align-items:center;gap:16px;">
                    <svg width="22" height="22" fill="none" stroke="#ec4899" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/>
                    </svg>
                    <div>
                        <p style="font-size:12px;color:black;margin-bottom:2px;">DB Size</p>
                        <p style="font-size:24px;font-weight:800;color:#111827;margin:0;"><?php echo htmlspecialchars($total_size); ?></p>
                    </div>
                </div>
            </div>

            <!-- Tables list -->
            <div style="background:#fff;border-radius:12px;overflow:hidden;border:1px solid #e5e7eb;margin-bottom:20px;">
                <div style="padding:16px 20px;border-bottom:1px solid #e5e7eb;display:flex;align-items:center;justify-content:space-between;">
                    <span style="color:#111827;font-weight:600;font-size:14px;">Tables in <code style="background:#f3f4f6;padding:2px 6px;border-radius:4px;font-size:12px;"><?php echo htmlspecialchars($db_name); ?></code></span>
                    <a href="http://localhost/phpmyadmin" target="_blank"
                       style="display:inline-flex;align-items:center;gap:6px;padding:7px 14px;background:#7f1d1d;color:#fff;border-radius:8px;font-size:12px;font-weight:600;text-decoration:none;">
                        <svg width="13" height="13" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"/>
                        </svg>
                        Open phpMyAdmin
                    </a>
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
