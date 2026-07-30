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
            <p style="color:#9ca3af;margin-bottom:12px;">View database statistics and table information.</p>

            <!-- Controls: Button, Search, Filter -->
            <div style="display:flex;align-items:center;gap:8px;margin-bottom:16px;width:100%;"><a href="http://localhost/phpmyadmin" target="_blank" style="display:inline-flex;align-items:center;gap:6px;padding:7px 14px;background:#7f1d1d;color:#fff;border-radius:8px;font-size:12px;font-weight:600;text-decoration:none;white-space:nowrap;"><svg width="13" height="13" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"/></svg>Open phpMyAdmin</a><div style="position:relative;display:inline-flex;align-items:center;flex:1;"><svg width="14" height="14" fill="none" stroke="#9ca3af" stroke-width="2" viewBox="0 0 24 24" style="position:absolute;left:9px;pointer-events:none;"><circle cx="11" cy="11" r="8"/><path stroke-linecap="round" d="M21 21l-4.35-4.35"/></svg><input id="tableSearch" type="text" placeholder="Search tables..." style="padding:7px 10px 7px 30px;border:1px solid #111827;border-radius:8px;font-size:12px;color:#374151;outline:none;width:100%;" oninput="filterTable()"/></div><select id="tableFilter" onchange="filterTable()" style="padding:7px 10px;border:1px solid #e5e7eb;border-radius:8px;font-size:12px;color:#374151;outline:none;cursor:pointer;background:#fff;"><option value="">All Tables</option><option value="small">Small (&lt; 10 rows)</option><option value="medium">Medium (10–100 rows)</option><option value="large">Large (&gt; 100 rows)</option></select></div>

            <!-- Tables list -->
            <div style="background:#fff;border-radius:12px;overflow:hidden;border:1px solid #e5e7eb;margin-bottom:20px;">
                <div style="padding:16px 20px;border-bottom:1px solid #e5e7eb;display:flex;align-items:center;justify-content:space-between;">
                    <span style="color:#111827;font-weight:600;font-size:14px;">Tables in <code style="background:#f3f4f6;padding:2px 6px;border-radius:4px;font-size:12px;"><?php echo htmlspecialchars($db_name); ?></code></span>
                    <span style="font-size:12px;color:#6b7280;white-space:nowrap;">Rows per page: <strong style="color:#374151;">5</strong></span>
                </div>
                <div style="overflow-x:auto;">
                    <table style="width:100%;border-collapse:collapse;font-size:13px;">
                        <thead>
                            <tr style="background:#f9fafb;color:#6b7280;text-transform:uppercase;font-size:11px;letter-spacing:.05em;">
                                <th style="padding:12px 16px;text-align:left;">#</th>
                                <th style="padding:12px 16px;text-align:left;">Table Name</th>
                                <th style="padding:12px 16px;text-align:right;">Rows</th>
                                <th style="padding:12px 16px;text-align:right;">Data Size</th>
                                <th style="padding:12px 16px;text-align:right;">Index Size</th>
                                <th style="padding:12px 16px;text-align:left;">Collation</th>
                                <th style="padding:12px 16px;text-align:left;">Created</th>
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
                                <td style="padding:12px 16px;color:#9ca3af;"><?php echo $i + 1; ?></td>
                                <td style="padding:12px 16px;">
                                    <code style="background:#f3f4f6;padding:2px 8px;border-radius:4px;font-size:12px;color:#111827;font-weight:600;"><?php echo htmlspecialchars($t['TABLE_NAME']); ?></code>
                                </td>
                                <td style="padding:12px 16px;text-align:right;color:#374151;font-weight:600;"><?php echo number_format((int)($t['TABLE_ROWS'] ?? 0)); ?></td>
                                <td style="padding:12px 16px;text-align:right;color:#6b7280;"><?php echo $dataSize; ?></td>
                                <td style="padding:12px 16px;text-align:right;color:#6b7280;"><?php echo $indexSize; ?></td>
                                <td style="padding:12px 16px;color:#6b7280;font-size:12px;"><?php echo htmlspecialchars($t['TABLE_COLLATION'] ?? '-'); ?></td>
                                <td style="padding:12px 16px;color:#6b7280;font-size:12px;"><?php echo $created; ?></td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
                <!-- Pagination footer -->
                <div style="padding:12px 20px;border-top:1px solid #e5e7eb;display:flex;align-items:center;justify-content:space-between;flex-wrap:wrap;gap:8px;">
                    <span id="pageInfo" style="font-size:12px;color:#6b7280;"></span>
                    <div style="display:flex;align-items:center;gap:4px;">
                            <button id="btnPrev" onclick="goToPage(currentPage - 1)" title="Previous"
                                    type="button"
                                    style="width:40px;height:40px;border:1px solid #e5e7eb;border-radius:10px;font-size:16px;background:#fff;color:#374151;cursor:pointer;display:flex;align-items:center;justify-content:center;">
                                ‹
                            </button>
                            <span id="pageButtons" style="display:flex;gap:4px;"></span>
                            <button id="btnNext" onclick="goToPage(currentPage + 1)" title="Next"
                                    type="button"
                                    style="width:40px;height:40px;border:1px solid #e5e7eb;border-radius:10px;font-size:16px;background:#fff;color:#374151;cursor:pointer;display:flex;align-items:center;justify-content:center;">
                                ›
                            </button>
                        </div>
                </div>
            </div>

            <?php require_once __DIR__ . '/../../components/footer/footer.php' ?>
        </main>
    </div>
</div>
<script src="../../../js/dashboard.js?v=<?php echo time(); ?>"></script>
<script>
const ROWS_PER_PAGE = 5;
let currentPage = 1;
let totalPages = 1;
let filteredRows = [];

function filterTable() {
    const search = document.getElementById('tableSearch').value.toLowerCase();
    const filter = document.getElementById('tableFilter').value;
    const allRows = Array.from(document.querySelectorAll('tbody tr'));

    filteredRows = allRows.filter(row => {
        const name = row.querySelector('td:nth-child(2)')?.textContent.toLowerCase() || '';
        const rowCount = parseInt(row.querySelector('td:nth-child(3)')?.textContent.replace(/,/g, '') || '0', 10);
        const matchSearch = name.includes(search);
        let matchFilter = true;
        if (filter === 'small')  matchFilter = rowCount < 10;
        if (filter === 'medium') matchFilter = rowCount >= 10 && rowCount <= 100;
        if (filter === 'large')  matchFilter = rowCount > 100;
        return matchSearch && matchFilter;
    });

    // Hide all rows first
    allRows.forEach(r => r.style.display = 'none');

    currentPage = 1;
    renderPage();
}

function goToPage(page) {
    if (page < 1 || page > totalPages) return;
    currentPage = page;
    renderPage();
}

function renderPage() {
    totalPages = Math.max(1, Math.ceil(filteredRows.length / ROWS_PER_PAGE));

    // Hide all, show only current page slice
    const allRows = Array.from(document.querySelectorAll('tbody tr'));
    allRows.forEach(r => r.style.display = 'none');

    const start = (currentPage - 1) * ROWS_PER_PAGE;
    const end   = start + ROWS_PER_PAGE;
    filteredRows.slice(start, end).forEach(r => r.style.display = '');

    // Page info
    document.getElementById('pageInfo').textContent =
        `Page ${currentPage} of ${totalPages} (${filteredRows.length} table${filteredRows.length !== 1 ? 's' : ''})`;

    // Numbered page buttons with ellipsis for large page counts
    const btnWrap = document.getElementById('pageButtons');
    btnWrap.innerHTML = '';
    const baseStyle = 'width:40px;height:40px;border:1px solid #e5e7eb;border-radius:10px;font-size:14px;cursor:pointer;background:#fff;color:#374151;font-weight:500;display:flex;align-items:center;justify-content:center;';
    const activeStyle = 'width:40px;height:40px;border:1px solid #7f1d1d;border-radius:10px;font-size:14px;cursor:pointer;background:#fff;color:#7f1d1d;font-weight:700;display:flex;align-items:center;justify-content:center;';
    const addButton = (p) => {
        const btn = document.createElement('button');
        btn.textContent = p;
        btn.type = 'button';
        btn.onclick = () => goToPage(p);
        btn.style.cssText = p === currentPage ? activeStyle : baseStyle;
        btnWrap.appendChild(btn);
    };
    const addEllipsis = () => {
        const dot = document.createElement('span');
        dot.textContent = '...';
        dot.style.cssText = 'width:40px;height:40px;display:inline-flex;align-items:center;justify-content:center;color:#6b7280;font-size:14px;';
        btnWrap.appendChild(dot);
    };

    if (totalPages <= 7) {
        for (let p = 1; p <= totalPages; p++) {
            addButton(p);
        }
    } else {
        addButton(1);
        if (currentPage > 4) addEllipsis();
        const start = Math.max(2, currentPage - 1);
        const end = Math.min(totalPages - 1, currentPage + 1);
        for (let p = start; p <= end; p++) {
            addButton(p);
        }
        if (currentPage < totalPages - 3) addEllipsis();
        addButton(totalPages);
    }

    // Disable prev/next as needed
    document.getElementById('btnPrev').disabled = currentPage === 1;
    document.getElementById('btnNext').disabled = currentPage === totalPages;

    ['btnPrev','btnNext'].forEach(id => {
        const el = document.getElementById(id);
        el.style.opacity = el.disabled ? '0.4' : '1';
        el.style.cursor  = el.disabled ? 'default' : 'pointer';
    });
}

// Init on load
window.addEventListener('DOMContentLoaded', () => {
    filteredRows = Array.from(document.querySelectorAll('tbody tr'));
    renderPage();
});
</script>
</body>
</html>
