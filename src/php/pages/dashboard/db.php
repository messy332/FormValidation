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
    <?php require_once __DIR__ . '/../../components/navbar/nav_topbar.php'; ?>
    <div id="page-body">
        <aside id="sidebar">
            <?php require_once __DIR__ . '/../../components/navbar/nav_dash.php' ?>
        </aside>
        <main id="main-content">
            <h2 class="page-title">Database Management</h2>
            <p class="page-subtitle">View database statistics and table information.</p>

            <!-- Controls: Button, Search, Filter -->
            <div class="db-controls"><a href="http://localhost/phpmyadmin" target="_blank" style="display:inline-flex;align-items:center;gap:6px;padding:7px 14px;background:#7f1d1d;color:#fff;border-radius:8px;font-size:12px;font-weight:600;text-decoration:none;white-space:nowrap;"><svg width="13" height="13" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"/></svg>Open phpMyAdmin</a><div class="db-search-wrap"><svg width="14" height="14" fill="none" stroke="#9ca3af" stroke-width="2" viewBox="0 0 24 24"><circle cx="11" cy="11" r="8"/><path stroke-linecap="round" d="M21 21l-4.35-4.35"/></svg><input id="tableSearch" type="text" placeholder="Search tables..." class="db-search-input" oninput="filterTable()"/></div></div>

            <!-- Tables list -->
            <div class="table-card" style="margin-bottom:20px;">
                <div class="table-card-header">
                    <span class="table-card-title">Tables in <code style="background:#f3f4f6;padding:2px 6px;border-radius:4px;font-size:12px;"><?php echo htmlspecialchars($db_name); ?></code></span>
                </div>
                <div class="table-scroll">
                    <table class="data-table">
                        <thead>
                            <tr>
                                <th>#</th>
                                <th>Table Name</th>
                                <th style="text-align:right;">Rows</th>
                                <th style="text-align:right;">Data Size</th>
                                <th style="text-align:right;">Index Size</th>
                                <th>Collation</th>
                                <th>Created</th>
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
                <div class="table-footer">
                    <span style="display:flex;align-items:center;gap:8px;font-size:13px;color:#6b7280;">
                        <span id="pageInfo"></span>
                        &nbsp;|&nbsp; Rows per page:
                        <select id="dbRowsPerPage" onchange="changeDbLimit(this.value)"
                            style="border:1px solid #d1d5db;border-radius:6px;padding:2px 6px;font-size:13px;color:#374151;background:#fff;cursor:pointer;">
                            <option value="5">5</option>
                            <option value="10" selected>10</option>
                            <option value="25">25</option>
                            <option value="all">All</option>
                        </select>
                    </span>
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
const ROWS_PER_PAGE = 10;
let dbRowsPerPage = 10;
let currentPage = 1;
let totalPages = 1;
let filteredRows = [];

function changeDbLimit(val) {
    dbRowsPerPage = val === 'all' ? Infinity : parseInt(val, 10);
    currentPage = 1;
    renderPage();
}

function buildDbLimitOptions(total) {
    var sel = document.getElementById('dbRowsPerPage');
    if (!sel) return;
    var current = dbRowsPerPage === Infinity ? 'all' : String(dbRowsPerPage);
    var ceiling = Math.ceil(total / 5) * 5;
    if (ceiling < 5) ceiling = 5;
    var html = '';
    for (var n = 5; n <= ceiling; n += 5) {
        html += '<option value="' + n + '"' + (current === String(n) ? ' selected' : '') + '>' + n + '</option>';
    }
    html += '<option value="all"' + (current === 'all' ? ' selected' : '') + '>All</option>';
    sel.innerHTML = html;
}

function filterTable() {
    const search = document.getElementById('tableSearch').value.toLowerCase();
    const allRows = Array.from(document.querySelectorAll('tbody tr'));

    filteredRows = allRows.filter(row => {
        const name = row.querySelector('td:nth-child(2)')?.textContent.toLowerCase() || '';
        return name.includes(search);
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
    buildDbLimitOptions(filteredRows.length);
    totalPages = Math.max(1, Math.ceil(filteredRows.length / (dbRowsPerPage === Infinity ? filteredRows.length || 1 : dbRowsPerPage)));

    // Hide all, show only current page slice
    const allRows = Array.from(document.querySelectorAll('tbody tr'));
    allRows.forEach(r => r.style.display = 'none');

    const start = (currentPage - 1) * (dbRowsPerPage === Infinity ? filteredRows.length : dbRowsPerPage);
    const end   = dbRowsPerPage === Infinity ? filteredRows.length : start + dbRowsPerPage;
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
