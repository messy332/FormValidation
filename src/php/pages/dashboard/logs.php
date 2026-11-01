<?php
session_start();
require_once __DIR__ . '/../../db/roles.php';
requireLogin();
requireSetupComplete($pdo_conn);
header('Cache-Control: no-cache, no-store, must-revalidate');
header('Pragma: no-cache');
header('Expires: 0');

require_once __DIR__ . '/../../db/db_connection.php';
require_once __DIR__ . '/../../lib/Grants.php';
$_role   = $_SESSION['user_role'] ?? 'user';
$_uid    = $_SESSION['user_id']   ?? '';
$grants  = new Grants($pdo_conn, $_uid, $_role);

// Regular users always see only their own logs (no grant needed)
// Admins need a grant; super_admin bypasses
if ($_role === 'admin') {
    $logScope = $grants->logScope(); // null | view_all | view_admins_only | view_users_only | view_own_only
    if ($logScope === null) {
        http_response_code(403);
        echo '<!DOCTYPE html><html lang="en"><head><meta charset="UTF-8"><meta name="viewport" content="width=device-width,initial-scale=1.0"><title>Access Denied</title><style>*{margin:0;padding:0;box-sizing:border-box;}body{font-family:sans-serif;background:#f3f4f6;display:flex;align-items:center;justify-content:center;min-height:100vh;}.card{background:#fff;border-radius:16px;box-shadow:0 4px 32px rgba(0,0,0,.10);padding:48px 40px;text-align:center;max-width:400px;width:90%;}.logo{width:72px;height:72px;object-fit:contain;margin-bottom:20px;}.icon-wrap{width:72px;height:72px;border-radius:50%;background:#fee2e2;border:2px solid #dc2626;display:flex;align-items:center;justify-content:center;margin:0 auto 20px;font-size:32px;font-weight:700;color:#dc2626;}h1{font-size:22px;font-weight:700;color:#7f1d1d;margin-bottom:10px;}p{font-size:14px;color:#6b7280;margin-bottom:28px;line-height:1.6;}.btn{display:inline-block;padding:10px 28px;background:#7f1d1d;color:#fff;border-radius:8px;font-size:14px;font-weight:600;text-decoration:none;}</style></head><body><div class="card"><img src="../../../images/logo/logo.png" alt="Logo" class="logo" onerror="this.style.display=\'none\'"><div class="icon-wrap">!</div><h1>Access Denied</h1><p>You do not have permission to view Activity Logs.</p><a href="dashboard.php" class="btn">Go to Dashboard</a></div></body></html>';
        exit;
    }
} elseif ($_role === 'super_admin') {
    $logScope = 'view_all';
} else {
    $logScope = 'view_own_only';
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="icon" href="../../../images/logo/logo.png">
    <link rel="stylesheet" href="../../../css/tailwind.min.css?v=<?php echo time(); ?>">
    <link rel="stylesheet" href="../../../css/dashboard.css?v=<?php echo time(); ?>">
    <title>Activity Logs</title>
</head>
<body>
<div id="layout">

<?php require_once __DIR__ . '/../../components/navbar/nav_topbar.php'; ?>

    <div id="page-body">
        <aside id="sidebar">
            <?php require_once __DIR__ . '/../../components/navbar/nav_dash.php' ?>
        </aside>

        <main id="main-content">
            <h2 class="page-title">Activity Logs</h2>
            <p class="page-subtitle"><?php echo ($_SESSION['user_role'] ?? '') === 'user' ? 'Your personal activity history.' : 'Track all user actions and system events.'; ?></p>

            <!-- Filter Toolbar -->
            <div class="toolbar">

                <!-- Search -->
                <div class="toolbar-search">
                    <svg fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-4.35-4.35M17 11A6 6 0 1 1 5 11a6 6 0 0 1 12 0z"/>
                    </svg>
                    <input id="filterSearch" type="text" placeholder="Search ID, username, action, reason..."
                        oninput="applyFilters()" class="toolbar-input">
                </div>

                <!-- Role filter — depends on log scope -->
                <?php if ($logScope === 'view_all'): ?>
                <select id="filterRole" onchange="applyFilters()" class="toolbar-select">
                    <option value="">All Roles</option>
                    <option value="user">Member</option>
                    <option value="admin">Admin</option>
                    <?php if ($_role === 'super_admin'): ?>
                    <option value="super_admin">Super Admin</option>
                    <?php endif; ?>
                </select>
                <?php elseif ($logScope === 'view_admins_only'): ?>
                <input type="hidden" id="filterRole" value="admin">
                <?php elseif ($logScope === 'view_users_only'): ?>
                <input type="hidden" id="filterRole" value="user">
                <?php else: ?>
                <input type="hidden" id="filterRole" value="">
                <?php endif; ?>

                <!-- Action type filter -->
                <select id="filterActionType" onchange="applyFilters()" class="toolbar-select">
                    <option value="">All Actions</option>
                    <option value="login">Login</option>
                    <option value="logout">Logout</option>
                    <option value="register">Register</option>
                    <option value="insert">Add / Enroll</option>
                    <option value="update">Update</option>
                    <option value="delete">Delete / Unenroll</option>
                    <option value="restore">Restore</option>
                    <option value="approve">Approve</option>
                    <option value="reject">Reject</option>
                </select>

                <!-- From date -->
                <div class="toolbar-date-group">
                    <label class="toolbar-date-label">From:</label>
                    <input id="filterDateFrom" type="date" onchange="applyFilters()" class="toolbar-date-input">
                </div>

                <!-- To date -->
                <div class="toolbar-date-group">
                    <label class="toolbar-date-label">To:</label>
                    <input id="filterDateTo" type="date" onchange="applyFilters()" class="toolbar-date-input">
                </div>
            </div>

            <!-- Table card -->
            <div class="table-card">

                <div class="table-card-header">
                    <span class="table-card-title">All Logs</span>
                </div>

                <div class="table-scroll">
                    <table class="data-table">
                        <thead>
                            <tr>
                                <th style="width:120px;">ID Number</th>
                                <th style="width:140px;">Username</th>
                                <th style="width:180px;">User</th>
                                <th style="width:30%;">Action</th>
                                <th style="width:20%;">Reason</th>
                                <th style="width:160px;">Source</th>
                                <th style="width:160px;">Timestamp</th>
                            </tr>
                        </thead>
                        <tbody id="logs-tbody">
                            <tr>
                                <td colspan="7" style="padding:40px;text-align:center;color:#6b7280;">Loading...</td>
                            </tr>
                        </tbody>
                    </table>
                </div>

                <!-- Pagination -->
                <div class="table-footer">
                    <span style="display:flex;align-items:center;gap:8px;font-size:13px;color:#6b7280;">
                        <span id="pagination-info"></span>
                        &nbsp;|&nbsp; Rows per page:
                        <select id="logsRowsPerPage" onchange="changeLogsLimit(this.value)"
                            style="border:1px solid #d1d5db;border-radius:6px;padding:2px 6px;font-size:13px;color:#374151;background:#fff;cursor:pointer;">
                            <option value="5" selected>5</option>
                            <option value="10">10</option>
                            <option value="25">25</option>
                            <option value="50">50</option>
                            <option value="all">All</option>
                        </select>
                    </span>
                    <nav aria-label="Logs pagination">
                        <ul id="pagination-list" class="flex -space-x-px text-sm"></ul>
                    </nav>
                </div>
            </div>

            <!-- View Log Detail Modal -->
            <div id="viewModal" style="display:none;position:fixed;inset:0;z-index:9999;background:rgba(0,0,0,0.5);backdrop-filter:blur(4px);align-items:center;justify-content:center;">
                <div style="background:#fff;border-radius:16px;width:90%;max-width:520px;max-height:85vh;overflow-y:auto;border:1px solid #e5e7eb;box-shadow:0 20px 60px rgba(0,0,0,.15);">
                    <div style="background:#7f1d1d;padding:16px 20px;display:flex;align-items:center;justify-content:space-between;border-radius:16px 16px 0 0;">
                        <span style="color:#fff;font-weight:700;font-size:15px;">Log Details</span>
                        <button onclick="closeView()" style="background:none;border:none;cursor:pointer;color:#fff;font-size:20px;line-height:1;">&times;</button>
                    </div>
                    <div id="viewContent" style="padding:24px;"></div>
                </div>
            </div>

            <?php require_once __DIR__ . '/../../components/footer/footer.php' ?>
        </main>
    </div>
</div>

<!-- Toast -->
<div id="toast" class="toast"></div>

<script src="../../../js/dashboard.js?v=<?php echo time(); ?>"></script>
<script>
var logScope    = <?php echo json_encode($logScope); ?>;
var logScopeUid = <?php echo json_encode($_uid); ?>;
var currentPage    = 1;
var currentLimit   = 5;
var currentFilters = { search: '', role: '', action_type: '', date_from: '', date_to: '' };

function changeLogsLimit(val) {
    currentLimit = val === 'all' ? 'all' : Math.max(5, parseInt(val, 10) || 5);
    fetchLogs(1);
}

function buildLogsLimitOptions(total) {
    var sel = document.getElementById('logsRowsPerPage');
    if (!sel) return;
    var current = currentLimit === 'all' ? 'all' : String(currentLimit);
    var ceiling = Math.max(5, currentLimit === 'all' ? 5 : currentLimit, Math.ceil(total / 5) * 5);
    var html = '';
    for (var n = 5; n <= ceiling; n += 5) {
        html += '<option value="' + n + '"' + (current === String(n) ? ' selected' : '') + '>' + n + '</option>';
    }
    html += '<option value="all"' + (current === 'all' ? ' selected' : '') + '>All</option>';
    sel.innerHTML = html;
}

document.addEventListener('DOMContentLoaded', function() {
    fetchLogs(1);
    setInterval(function() {
        fetchLogs(currentPage);
    }, 15000);
});

// Collect filter values and reload from page 1
function applyFilters() {
    currentFilters.search      = document.getElementById('filterSearch').value.trim();
    currentFilters.role        = document.getElementById('filterRole').value;
    currentFilters.action_type = document.getElementById('filterActionType').value;
    currentFilters.date_from   = document.getElementById('filterDateFrom').value;
    currentFilters.date_to     = document.getElementById('filterDateTo').value;
    fetchLogs(1);
}

// Fetch logs from the backend
function fetchLogs(page) {
    currentPage = page;
    var limitParam = currentLimit === 'all' ? 99999 : currentLimit;
    var params = '?fetch=1&page=' + page
        + '&limit='       + limitParam
        + '&search='      + encodeURIComponent(currentFilters.search)
        + '&role='        + encodeURIComponent(currentFilters.role)
        + '&action_type=' + encodeURIComponent(currentFilters.action_type)
        + '&date_from='   + encodeURIComponent(currentFilters.date_from)
        + '&date_to='     + encodeURIComponent(currentFilters.date_to);

    // Restrict by scope
    if (logScope === 'view_own_only') {
        params += '&scope_user_id=' + encodeURIComponent(logScopeUid);
    } else if (logScope === 'view_admins_only') {
        params += '&scope_role=admin';
    } else if (logScope === 'view_users_only') {
        params += '&scope_role=user';
    }

    fetch('../../db/db_logs.php' + params)
        .then(function(r) { return r.json(); })
        .then(function(data) {
            if (data.status === 'error' && data.message && data.message.toLowerCase().includes('session')) {
                window.location.href = '../../pages/login.php';
                return;
            }
            if (data.status !== 'success') { showToast('Failed to load logs.', 'error'); return; }
            buildLogsLimitOptions(data.total);
            renderTable(data.logs);
            renderPagination(data.page, data.total_pages);
            document.getElementById('pagination-info').textContent = currentLimit === 'all'
                ? 'Showing all ' + data.total + ' record' + (data.total !== 1 ? 's' : '')
                : 'Page ' + data.page + ' of ' + (data.total_pages || 1) +
                    ' (' + data.total + ' record' + (data.total !== 1 ? 's' : '') + ')';
        })
        .catch(function() { showToast('Failed to load logs.', 'error'); });
}

// Build table rows: ID Number | Username | User | Action | Reason | Source | Timestamp
function renderTable(logs) {
    var tbody = document.getElementById('logs-tbody');
    if (!logs || logs.length === 0) {
        tbody.innerHTML = '<tr><td colspan="7" style="padding:48px;text-align:center;color:#9ca3af;">No logs found.</td></tr>';
        return;
    }
    var rows = '';
    for (var i = 0; i < logs.length; i++) {
        var l = logs[i];
        var t = (l.action_type || '').toLowerCase();

        // LOGIN column: date of the event
        var loginDt = l.created_at ? new Date(l.created_at).toLocaleString('en-PH', {
            year:'numeric', month:'short', day:'numeric', hour:'2-digit', minute:'2-digit'
        }) : '-';

        // Dot color by action type
        var dotColors = {
            login:    '#22c55e',
            logout:   '#9ca3af',
            insert:   '#3b82f6',
            update:   '#f59e0b',
            delete:   '#ef4444',
            restore:  '#10b981',
            approve:  '#6366f1',
            reject:   '#f97316',
            register: '#8b5cf6'
        };
        var dotColor = dotColors[t] || '#f59e0b';

        // Role badge
        var role = (l.user_role || '').toLowerCase();
        var rl = role === 'super_admin' ? 'SUPER ADMIN' : role === 'admin' ? 'ADMIN' : 'MEMBER';
        var rs = role === 'super_admin' ? 'background:#fef3c7;color:#92400e;'
               : role === 'admin'       ? 'background:#dbeafe;color:#1e40af;'
               :                          'background:#f3f4f6;color:#374151;';
        var roleBadge = '<span style="' + rs + 'padding:1px 8px;border-radius:999px;font-size:10px;font-weight:700;display:inline-block;margin-top:4px;">' + rl + '</span>';

        // Source with icons
        var ipValue = l.ip_address === '::1' ? '127.0.0.1' : (l.ip_address || '-');
        var ip  = esc(ipValue);
        var br  = esc(l.browser    || 'Unknown');
        var src = '<div style="display:flex;align-items:center;gap:5px;font-size:12px;color:#374151;margin-bottom:3px;">'
                +   '<svg width="13" height="13" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><rect x="2" y="3" width="20" height="14" rx="2"/><path d="M8 21h8M12 17v4"/></svg> ' + ip
                + '</div>'
                + '<div style="display:flex;align-items:center;gap:5px;font-size:12px;color:#374151;">'
                +   '<svg width="13" height="13" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><circle cx="12" cy="12" r="10"/><path d="M2 12h20M12 2a15.3 15.3 0 0 1 4 10 15.3 15.3 0 0 1-4 10 15.3 15.3 0 0 1-4-10 15.3 15.3 0 0 1 4-10z"/></svg> ' + br
                + '</div>';

        rows += '<tr style="border-bottom:1px solid #e5e7eb;cursor:pointer;" onclick="viewLog(' + l.id + ')" onmouseover="this.style.background=\'#f9fafb\'" onmouseout="this.style.background=\'\'">'
            // ID Number
            + '<td style="padding:12px 16px;font-size:12px;color:#6b7280;">' + esc(l.id_number || l.user_id || '-') + '</td>'
            // Username
            + '<td style="padding:12px 16px;font-size:12px;color:#374151;">' + esc(l.username || '-') + '</td>'
            // USER: full name + role badge
            + '<td style="padding:12px 16px;">'
            +   '<div style="font-weight:700;color:#111827;font-size:13px;">' + esc(l.full_name || l.username || 'Unknown') + '</div>'
            +   roleBadge
            + '</td>'
            // ACTION: bold label + description
            + '<td style="padding:12px 16px;">'
            +   '<div style="display:flex;align-items:center;gap:6px;margin-bottom:3px;">'
            +     '<span style="width:8px;height:8px;border-radius:50%;background:' + dotColor + ';flex-shrink:0;display:inline-block;"></span>'
            +     '<span style="font-weight:700;color:#111827;font-size:13px;">' + esc(l.action || '-') + '</span>'
            +   '</div>'
            +   '<div style="color:#6b7280;font-size:12px;margin-top:2px;">' + esc(l.action_description || '') + '</div>'
            +   (l.deletion_attachment_id
                ? '<a href="../../db/db_users.php?download_deletion_attachment=' + encodeURIComponent(l.deletion_attachment_id)
                    + '" onclick="event.stopPropagation()" target="_blank" rel="noopener" style="display:inline-block;margin-top:5px;color:#7f1d1d;font-size:12px;text-decoration:underline;">Evidence: '
                    + esc(l.deletion_attachment_name || 'Download file') + '</a>'
                : '')
            + '</td>'
            // REASON: independent reason column
            + '<td style="padding:12px 16px;color:#7f1d1d;font-size:12px;vertical-align:top;word-break:break-word;">' + esc(l.reason || '-') + '</td>'
            // SOURCE: IP + browser with icons
            + '<td style="padding:12px 16px;">' + src + '</td>'
            // TIMESTAMP: placed last to leave more room for the reason
            + '<td style="padding:12px 16px;">'
            +   '<div style="display:flex;align-items:center;gap:8px;">'
            +     '<span style="width:9px;height:9px;border-radius:50%;background:' + dotColor + ';flex-shrink:0;display:inline-block;"></span>'
            +     '<span style="color:#7f1d1d;font-size:13px;font-weight:600;">' + loginDt + '</span>'
            +   '</div>'
            + '</td>'
            + '</tr>';
    }
    tbody.innerHTML = rows;
}

// Pagination controls
function renderPagination(page, totalPages) {
    var list = document.getElementById('pagination-list');
    if (totalPages <= 1) { list.innerHTML = ''; return; }

    var base   = 'display:flex;align-items:center;justify-content:center;width:36px;height:36px;background:#fff;color:#374151;border:1px solid #d1d5db;font-size:13px;font-weight:500;text-decoration:none;';
    var active = 'display:flex;align-items:center;justify-content:center;width:36px;height:36px;background:#fff;color:#7f1d1d;border:1px solid #d1d5db;font-size:13px;font-weight:700;text-decoration:none;';
    var ellipsis = 'display:flex;align-items:center;justify-content:center;width:36px;height:36px;color:#6b7280;font-size:13px;';
    var html = '';

    var prevDis = page === 1 ? 'pointer-events:none;opacity:.4;' : '';
    html += '<li><a href="#" onclick="fetchLogs(' + (page-1) + ');return false;" style="' + base + 'border-radius:6px 0 0 6px;' + prevDis + '">'
          + '<svg width="16" height="16" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="m15 19-7-7 7-7"/></svg></a></li>';

    function appendPage(p) {
        html += '<li><a href="#" onclick="fetchLogs(' + p + ');return false;" style="' + (p === page ? active : base) + '">' + p + '</a></li>';
    }

    function appendEllipsis() {
        html += '<li><span style="' + ellipsis + '">...</span></li>';
    }

    if (totalPages <= 7) {
        for (var p = 1; p <= totalPages; p++) {
            appendPage(p);
        }
    } else {
        appendPage(1);
        if (page > 4) appendEllipsis();
        var start = Math.max(2, page - 1);
        var end = Math.min(totalPages - 1, page + 1);
        for (var p = start; p <= end; p++) {
            appendPage(p);
        }
        if (page < totalPages - 3) appendEllipsis();
        appendPage(totalPages);
    }

    var nextDis = page === totalPages ? 'pointer-events:none;opacity:.4;' : '';
    html += '<li><a href="#" onclick="fetchLogs(' + (page+1) + ');return false;" style="' + base + 'border-radius:0 6px 6px 0;' + nextDis + '">'
          + '<svg width="16" height="16" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="m9 5 7 7-7 7"/></svg></a></li>';

    list.innerHTML = html;
}

// View full log detail
function viewLog(id) {
    fetch('../../db/db_logs.php?get=1&id=' + encodeURIComponent(id))
        .then(function(r) { return r.json(); })
        .then(function(data) {
            if (data.status === 'error' && data.message && data.message.toLowerCase().includes('session')) {
                window.location.href = '../../pages/login.php';
                return;
            }
            if (data.status !== 'success') { showToast('Log not found.', 'error'); return; }
            var l = data.log;
            var rows = [
                ['Log ID',          l.id],
                ['ID No.',          l.id_number || l.user_id],
                ['Full Name',       l.full_name || '-'],
                ['Username',        l.username],
                ['Role',            l.user_role],
                ['Action',          l.action],
                ['Action Type',     l.action_type],
                ['Description',     l.description],
                ['Action Details',  l.action_description],
                ['Reason',          l.reason || '-'],
                ['IP Address',      l.ip_address === '::1' ? '127.0.0.1' : l.ip_address],
                ['Browser',         l.browser],
                ['Device',          l.device],
                ['OS',              l.operating_system],
                ['User Agent',      l.user_agent],
                ['Created At',      l.created_at],
                ['Logout At',       l.logout_at || '-'],
            ];
            var html = '<table style="width:100%;font-size:13px;border-collapse:collapse;">';
            rows.forEach(function(r) {
                html += '<tr style="border-bottom:1px solid #f3f4f6;">'
                    + '<td style="padding:8px 0;color:#9ca3af;width:130px;vertical-align:top;">' + r[0] + '</td>'
                    + '<td style="padding:8px 0;color:#111827;font-weight:500;word-break:break-word;">' + esc(String(r[1] ?? '-')) + '</td>'
                    + '</tr>';
            });
            html += '</table>';
            document.getElementById('viewContent').innerHTML = html;
            document.getElementById('viewModal').style.display = 'flex';
        });
}

function closeView() {
    document.getElementById('viewModal').style.display = 'none';
}

function showToast(msg, type) {
    showSystemMessage(msg, type);
}

function esc(str) {
    return String(str == null ? '' : str)
        .replace(/&/g,  '&amp;')
        .replace(/</g,  '&lt;')
        .replace(/>/g,  '&gt;')
        .replace(/"/g,  '&quot;')
        .replace(/'/g,  '&#39;');
}
</script>
</body>
</html>
