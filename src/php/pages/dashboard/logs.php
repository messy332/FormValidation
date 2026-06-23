<?php
session_start();
require_once __DIR__ . '/../../db/roles.php';
requireMinRole('admin'); // restrict to admin and above
header('Cache-Control: no-cache, no-store, must-revalidate');
header('Pragma: no-cache');
header('Expires: 0');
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

    <!-- Top Bar -->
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
            <h2 style="font-size:24px;font-weight:700;margin-bottom:4px;">Activity Logs</h2>
            <p style="color:#9ca3af;margin-bottom:24px;">Track all user actions and system events.</p>

            <!-- Filter Toolbar -->
            <div style="display:flex;flex-wrap:nowrap;align-items:center;gap:10px;margin-bottom:16px;">

                <!-- Search -->
                <div style="position:relative;flex:1;min-width:0;">
                    <svg style="position:absolute;left:10px;top:50%;transform:translateY(-50%);width:14px;height:14px;color:#9ca3af;" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-4.35-4.35M17 11A6 6 0 1 1 5 11a6 6 0 0 1 12 0z"/>
                    </svg>
                    <input id="filterSearch" type="text" placeholder="Search username, action..."
                        oninput="applyFilters()"
                        style="width:100%;padding:9px 10px 9px 32px;border:1px solid #d1d5db;border-radius:8px;font-size:13px;color:#374151;box-sizing:border-box;">
                </div>

                <!-- Role filter -->
                <select id="filterRole" onchange="applyFilters()"
                    style="padding:9px 12px;border:1px solid #d1d5db;border-radius:8px;font-size:13px;color:#374151;background:#fff;cursor:pointer;flex-shrink:0;">
                    <option value="">All Roles</option>
                    <option value="user">Member</option>
                    <option value="admin">Admin</option>
                    <option value="super_admin">Super Admin</option>
                </select>

                <!-- Action type filter -->
                <select id="filterActionType" onchange="applyFilters()"
                    style="padding:9px 12px;border:1px solid #d1d5db;border-radius:8px;font-size:13px;color:#374151;background:#fff;cursor:pointer;flex-shrink:0;">
                    <option value="">All Actions</option>
                    <option value="login">Login</option>
                    <option value="logout">Logout</option>
                    <option value="register">Register</option>
                    <option value="update">Update / Block</option>
                    <option value="delete">Delete</option>
                    <option value="approve">Approve</option>
                    <option value="reject">Reject</option>
                </select>

                <!-- From date -->
                <div style="display:flex;align-items:center;gap:6px;flex-shrink:0;">
                    <label style="font-size:12px;color:#6b7280;white-space:nowrap;">From:</label>
                    <input id="filterDateFrom" type="date" onchange="applyFilters()"
                        style="padding:9px 10px;border:1px solid #d1d5db;border-radius:8px;font-size:13px;color:#374151;">
                </div>

                <!-- To date -->
                <div style="display:flex;align-items:center;gap:6px;flex-shrink:0;">
                    <label style="font-size:12px;color:#6b7280;white-space:nowrap;">To:</label>
                    <input id="filterDateTo" type="date" onchange="applyFilters()"
                        style="padding:9px 10px;border:1px solid #d1d5db;border-radius:8px;font-size:13px;color:#374151;">
                </div>
            </div>

            <!-- Table card -->
            <div style="background:#fff;border-radius:12px;overflow:hidden;border:1px solid #e5e7eb;">

                <div style="padding:16px 20px;border-bottom:1px solid #e5e7eb;display:flex;align-items:center;justify-content:space-between;">
                    <span style="color:#111827;font-weight:600;font-size:14px;">All Logs</span>
                    <div style="display:flex;align-items:center;gap:8px;">
                        <label style="font-size:12px;color:#6b7280;">Rows per page:</label>
                        <select id="pageLimitSelect" onchange="changePageLimit()"
                            style="padding:5px 10px;border:1px solid #d1d5db;border-radius:6px;font-size:13px;color:#374151;background:#fff;cursor:pointer;">
                            <option value="5" selected>5</option>
                            <option value="10">10</option>
                            <option value="25">25</option>
                            <option value="50">50</option>
                        </select>
                    </div>
                </div>

                <div style="overflow-x:auto;">
                    <table style="width:100%;border-collapse:collapse;font-size:13px;">
                        <thead>
                            <tr style="background:#f9fafb;color:#6b7280;text-transform:uppercase;font-size:11px;letter-spacing:.05em;">
                                <th style="padding:12px 16px;text-align:left;width:200px;">Login</th>
                                <th style="padding:12px 16px;text-align:left;width:120px;">Logout</th>
                                <th style="padding:12px 16px;text-align:left;width:180px;">User</th>
                                <th style="padding:12px 16px;text-align:left;">Action</th>
                                <th style="padding:12px 16px;text-align:left;width:160px;">Source</th>
                            </tr>
                        </thead>
                        <tbody id="logs-tbody">
                            <tr>
                                <td colspan="5" style="padding:40px;text-align:center;color:#6b7280;">Loading...</td>
                            </tr>
                        </tbody>
                    </table>
                </div>

                <!-- Pagination -->
                <div style="padding:14px 20px;border-top:1px solid #e5e7eb;display:flex;align-items:center;justify-content:space-between;flex-wrap:wrap;gap:8px;">
                    <span id="pagination-info" style="color:#6b7280;font-size:12px;"></span>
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
<div id="toast" style="display:none;position:fixed;bottom:24px;right:24px;z-index:9999;padding:12px 20px;border-radius:8px;font-size:13px;font-weight:600;color:#fff;box-shadow:0 4px 20px rgba(0,0,0,0.3);"></div>

<script src="../../../js/dashboard.js?v=<?php echo time(); ?>"></script>
<script>
var currentPage    = 1;
var currentLimit   = 5;
var currentFilters = { search: '', role: '', action_type: '', date_from: '', date_to: '' };

document.addEventListener('DOMContentLoaded', function() {
    fetchLogs(1);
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

function changePageLimit() {
    currentLimit = parseInt(document.getElementById('pageLimitSelect').value, 10);
    fetchLogs(1);
}

// Fetch logs from the backend
function fetchLogs(page) {
    currentPage = page;
    var params = '?fetch=1&page=' + page
        + '&limit='       + currentLimit
        + '&search='      + encodeURIComponent(currentFilters.search)
        + '&role='        + encodeURIComponent(currentFilters.role)
        + '&action_type=' + encodeURIComponent(currentFilters.action_type)
        + '&date_from='   + encodeURIComponent(currentFilters.date_from)
        + '&date_to='     + encodeURIComponent(currentFilters.date_to);

    fetch('../../db/db_logs.php' + params)
        .then(function(r) { return r.json(); })
        .then(function(data) {
            if (data.status !== 'success') { showToast('Failed to load logs.', 'error'); return; }
            renderTable(data.logs);
            renderPagination(data.page, data.total_pages);
            document.getElementById('pagination-info').textContent =
                'Page ' + data.page + ' of ' + (data.total_pages || 1) +
                ' (' + data.total + ' record' + (data.total !== 1 ? 's' : '') + ')';
        })
        .catch(function() { showToast('Failed to load logs.', 'error'); });
}

// Build table rows matching screenshot: Login | Logout | User | Action | Source
function renderTable(logs) {
    var tbody = document.getElementById('logs-tbody');
    if (!logs || logs.length === 0) {
        tbody.innerHTML = '<tr><td colspan="5" style="padding:48px;text-align:center;color:#9ca3af;">No logs found.</td></tr>';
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

        // LOGOUT column: only populated for logout entries
        var logoutDt = '-';
        if (t === 'logout' && l.created_at) {
            logoutDt = loginDt;
        } else if (l.logout_at) {
            logoutDt = new Date(l.logout_at).toLocaleString('en-PH', {
                year:'numeric', month:'short', day:'numeric', hour:'2-digit', minute:'2-digit'
            });
        }

        // Dot: green=login, gray=logout, amber=other action
        var dotColor = t === 'login' ? '#22c55e' : t === 'logout' ? '#9ca3af' : '#f59e0b';

        // Role badge
        var role = (l.user_role || '').toLowerCase();
        var rl = role === 'super_admin' ? 'SUPER ADMIN' : role === 'admin' ? 'ADMIN' : 'MEMBER';
        var rs = role === 'super_admin' ? 'background:#fef3c7;color:#92400e;'
               : role === 'admin'       ? 'background:#dbeafe;color:#1e40af;'
               :                          'background:#f3f4f6;color:#374151;';
        var roleBadge = '<span style="' + rs + 'padding:1px 8px;border-radius:999px;font-size:10px;font-weight:700;display:inline-block;margin-top:4px;">' + rl + '</span>';

        // Source with icons
        var ip  = esc(l.ip_address || '-');
        var br  = esc(l.browser    || 'Unknown');
        var src = '<div style="display:flex;align-items:center;gap:5px;font-size:12px;color:#374151;margin-bottom:3px;">'
                +   '<svg width="13" height="13" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><rect x="2" y="3" width="20" height="14" rx="2"/><path d="M8 21h8M12 17v4"/></svg> ' + ip
                + '</div>'
                + '<div style="display:flex;align-items:center;gap:5px;font-size:12px;color:#374151;">'
                +   '<svg width="13" height="13" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><circle cx="12" cy="12" r="10"/><path d="M2 12h20M12 2a15.3 15.3 0 0 1 4 10 15.3 15.3 0 0 1-4 10 15.3 15.3 0 0 1-4-10 15.3 15.3 0 0 1 4-10z"/></svg> ' + br
                + '</div>';

        rows += '<tr style="border-bottom:1px solid #e5e7eb;cursor:pointer;" onclick="viewLog(' + l.id + ')" onmouseover="this.style.background=\'#f9fafb\'" onmouseout="this.style.background=\'\'">'
            // LOGIN: dot + date in dark red
            + '<td style="padding:12px 16px;">'
            +   '<div style="display:flex;align-items:center;gap:8px;">'
            +     '<span style="width:9px;height:9px;border-radius:50%;background:' + dotColor + ';flex-shrink:0;display:inline-block;"></span>'
            +     '<span style="color:#7f1d1d;font-size:13px;font-weight:600;">' + loginDt + '</span>'
            +   '</div>'
            + '</td>'
            // LOGOUT: time or dash
            + '<td style="padding:12px 16px;color:#9ca3af;font-size:13px;">' + logoutDt + '</td>'
            // USER: bold username + role badge below
            + '<td style="padding:12px 16px;">'
            +   '<div style="font-weight:700;color:#111827;font-size:13px;">' + esc(l.username || 'Unknown') + '</div>'
            +   roleBadge
            + '</td>'
            // ACTION: bold label + description below
            + '<td style="padding:12px 16px;">'
            +   '<div style="font-weight:700;color:#111827;font-size:13px;">' + esc(l.action || '-') + '</div>'
            +   '<div style="color:#6b7280;font-size:12px;margin-top:2px;">' + esc(l.action_description || '') + '</div>'
            + '</td>'
            // SOURCE: IP + browser with icons
            + '<td style="padding:12px 16px;">' + src + '</td>'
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
    var html = '';

    var prevDis = page === 1 ? 'pointer-events:none;opacity:.4;' : '';
    html += '<li><a href="#" onclick="fetchLogs(' + (page-1) + ');return false;" style="' + base + 'border-radius:6px 0 0 6px;' + prevDis + '">'
          + '<svg width="16" height="16" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="m15 19-7-7 7-7"/></svg></a></li>';

    for (var p = 1; p <= totalPages; p++) {
        html += '<li><a href="#" onclick="fetchLogs(' + p + ');return false;" style="' + (p === page ? active : base) + '">' + p + '</a></li>';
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
            if (data.status !== 'success') { showToast('Log not found.', 'error'); return; }
            var l = data.log;
            var rows = [
                ['Log ID',          l.id],
                ['User ID',         l.user_id],
                ['Username',        l.username],
                ['Role',            l.user_role],
                ['Action',          l.action],
                ['Action Type',     l.action_type],
                ['Description',     l.description],
                ['Action Details',  l.action_description],
                ['IP Address',      l.ip_address],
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
    var toast  = document.getElementById('toast');
    var colors = { success: '#059669', error: '#dc2626' };
    toast.style.background = colors[type] || '#374151';
    toast.textContent      = msg;
    toast.style.display    = 'block';
    setTimeout(function() { toast.style.display = 'none'; }, 3000);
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
