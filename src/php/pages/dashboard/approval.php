<?php
session_start();
require_once __DIR__ . '/../../db/roles.php';
requireMinRole('admin'); // restrict to admin and above — users are blocked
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
    <title>User Account Approvals</title>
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
            <h2 style="font-size:24px;font-weight:700;margin-bottom:4px;">User Account Approvals</h2>
            <p style="color:#9ca3af;margin-bottom:24px;">Review and approve or reject pending member registrations.</p>

            <!-- Toolbar: Filters -->
            <div style="display:flex;flex-wrap:nowrap;align-items:center;gap:10px;margin-bottom:16px;">

                <!-- Search -->
                <div style="position:relative;flex:1;min-width:0;">
                    <svg style="position:absolute;left:10px;top:50%;transform:translateY(-50%);width:14px;height:14px;color:#9ca3af;" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-4.35-4.35M17 11A6 6 0 1 1 5 11a6 6 0 0 1 12 0z"/>
                    </svg>
                    <input id="filterSearch" type="text" placeholder="Search name, username, email..."
                        oninput="applyFilters()"
                        style="width:100%;padding:9px 10px 9px 32px;border:1px solid #d1d5db;border-radius:8px;font-size:13px;color:#374151;box-sizing:border-box;">
                </div>

                <!-- Sex filter -->
                <select id="filterSex" onchange="applyFilters()"
                    style="padding:9px 12px;border:1px solid #d1d5db;border-radius:8px;font-size:13px;color:#374151;background:#fff;cursor:pointer;flex-shrink:0;">
                    <option value="">All Sex</option>
                    <option value="Male">Male</option>
                    <option value="Female">Female</option>
                </select>

                <!-- Date range: From -->
                <div style="display:flex;align-items:center;gap:6px;flex-shrink:0;">
                    <label style="font-size:12px;color:#6b7280;white-space:nowrap;">From:</label>
                    <input id="filterDateFrom" type="date" onchange="applyFilters()"
                        style="padding:9px 10px;border:1px solid #d1d5db;border-radius:8px;font-size:13px;color:#374151;">
                </div>

                <!-- Date range: To -->
                <div style="display:flex;align-items:center;gap:6px;flex-shrink:0;">
                    <label style="font-size:12px;color:#6b7280;white-space:nowrap;">To:</label>
                    <input id="filterDateTo" type="date" onchange="applyFilters()"
                        style="padding:9px 10px;border:1px solid #d1d5db;border-radius:8px;font-size:13px;color:#374151;">
                </div>
            </div>

            <!-- Table card -->
            <div style="background:#fff;border-radius:12px;overflow:hidden;border:1px solid #e5e7eb;">

                <div style="padding:16px 20px;border-bottom:1px solid #e5e7eb;display:flex;align-items:center;justify-content:space-between;">
                    <span style="color:#111827;font-weight:600;font-size:14px;">Pending Registrations</span>
                    <div style="display:flex;align-items:center;gap:8px;">
                        <label style="font-size:12px;color:#6b7280;">Rows per page:</label>
                        <select id="pageLimitSelect" onchange="changePageLimit()" style="padding:5px 10px;border:1px solid #d1d5db;border-radius:6px;font-size:13px;color:#374151;background:#fff;cursor:pointer;">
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
                                <th style="padding:12px 16px;text-align:left;">ID</th>
                                <th style="padding:12px 16px;text-align:left;">Full Name</th>
                                <th style="padding:12px 16px;text-align:left;">Username</th>
                                <th style="padding:12px 16px;text-align:left;">Email</th>
                                <th style="padding:12px 16px;text-align:left;">Registered</th>
                                <th style="padding:12px 16px;text-align:center;">Actions</th>
                            </tr>
                        </thead>
                        <tbody id="approval-tbody">
                            <tr>
                                <td colspan="6" style="padding:40px;text-align:center;color:#6b7280;">Loading...</td>
                            </tr>
                        </tbody>
                    </table>
                </div>

                <!-- Pagination row -->
                <div style="padding:14px 20px;border-top:1px solid #e5e7eb;display:flex;align-items:center;justify-content:space-between;flex-wrap:wrap;gap:8px;">
                    <span id="pagination-info" style="color:#6b7280;font-size:12px;"></span>
                    <nav aria-label="Approval pagination">
                        <ul id="pagination-list" class="flex -space-x-px text-sm"></ul>
                    </nav>
                </div>
            </div>

            <?php require_once __DIR__ . '/../../components/footer/footer.php' ?>
        </main>
    </div>
</div>

<!-- Confirmation Modal -->
<div id="confirmModal" style="display:none;position:fixed;inset:0;z-index:9999;background:rgba(0,0,0,0.5);backdrop-filter:blur(4px);align-items:center;justify-content:center;">
    <div style="background:#fff;border-radius:16px;width:90%;max-width:420px;padding:28px 24px;text-align:center;border:1px solid #e5e7eb;box-shadow:0 20px 60px rgba(0,0,0,0.15);">
        <div id="confirmIcon" style="width:60px;height:60px;border-radius:50%;display:flex;align-items:center;justify-content:center;margin:0 auto 16px;"></div>
        <h3 id="confirmTitle" style="font-size:17px;font-weight:700;color:#111827;margin-bottom:8px;"></h3>
        <p id="confirmMessage" style="font-size:13px;color:#6b7280;margin-bottom:16px;"></p>

        <!-- Optional message field — only shown when action is approve -->
        <div id="adminMessageWrap" style="display:none;margin-bottom:18px;text-align:left;">
            <label style="font-size:12px;color:#6b7280;display:block;margin-bottom:6px;">
                Personal message to user <span style="color:#9ca3af;">(optional)</span>
            </label>
            <textarea id="adminMessage" rows="3" placeholder="Write a short message to include in the approval email..."
                style="width:100%;background:#f9fafb;color:#374151;border:1px solid #d1d5db;border-radius:8px;padding:10px 12px;font-size:13px;resize:vertical;box-sizing:border-box;"></textarea>
        </div>

        <div style="display:flex;gap:12px;">
            <button onclick="closeConfirmModal()" style="flex:1;padding:10px;background:#f3f4f6;color:#374151;border:1px solid #e5e7eb;border-radius:8px;font-size:13px;font-weight:600;cursor:pointer;">
                Cancel
            </button>
            <button id="confirmActionBtn" style="flex:1;padding:10px;border:none;border-radius:8px;font-size:13px;font-weight:700;cursor:pointer;color:#fff;">
                Confirm
            </button>
        </div>
    </div>
</div>

<!-- Toast -->
<div id="toast" style="display:none;position:fixed;bottom:24px;right:24px;z-index:9999;padding:12px 20px;border-radius:8px;font-size:13px;font-weight:600;color:#fff;box-shadow:0 4px 20px rgba(0,0,0,0.3);"></div>

<script src="../../../js/dashboard.js?v=<?php echo time(); ?>"></script>
<script>
// Track current page and the pending action waiting for confirmation
let currentPage    = 1;
let currentLimit   = 5;
let currentFilters = { search: '', sex: '', date_from: '', date_to: '' };
let pendingAction  = null;

// Load first page on DOM ready
document.addEventListener('DOMContentLoaded', function() {
    fetchPending(1);
});

// Collect filter values and re-fetch from page 1
function applyFilters() {
    currentFilters.search    = document.getElementById('filterSearch').value.trim();
    currentFilters.sex       = document.getElementById('filterSex').value;
    currentFilters.date_from = document.getElementById('filterDateFrom').value;
    currentFilters.date_to   = document.getElementById('filterDateTo').value;
    fetchPending(1);
}

// Change rows per page and reset to page 1
function changePageLimit() {
    currentLimit = parseInt(document.getElementById('pageLimitSelect').value, 10);
    fetchPending(1);
}

// Fetch paginated pending users from the backend
function fetchPending(page) {
    currentPage = page;
    fetch('../../db/db_approval.php?fetch=1&page=' + page
        + '&limit='     + currentLimit
        + '&search='    + encodeURIComponent(currentFilters.search)
        + '&sex='       + encodeURIComponent(currentFilters.sex)
        + '&date_from=' + encodeURIComponent(currentFilters.date_from)
        + '&date_to='   + encodeURIComponent(currentFilters.date_to)
    )
        .then(function(r) { return r.json(); })
        .then(function(data) {
            if (data.status !== 'success') return;
            renderTable(data.users);
            renderPagination(data.page, data.total_pages, data.total);
        })
        .catch(function() { showToast('Failed to load data.', 'error'); });
}

// Build table rows from the users array
function renderTable(users) {
    var tbody = document.getElementById('approval-tbody');
    if (!users || users.length === 0) {
        tbody.innerHTML = '<tr><td colspan="6" style="padding:48px;text-align:center;color:#9ca3af;">No pending accounts found.</td></tr>';
        return;
    }
    var rows = '';
    for (var i = 0; i < users.length; i++) {
        var u    = users[i];
        var date = u.created_time
            ? new Date(u.created_time).toLocaleDateString('en-PH', { year:'numeric', month:'short', day:'numeric' })
            : '-';
        var parts = [];
        if (u.first_name)    parts.push(u.first_name);
        if (u.middle_initial) parts.push(u.middle_initial + '.');
        if (u.last_name)     parts.push(u.last_name);
        var fullName = parts.length ? parts.join(' ') : '-';

        rows += '<tr style="border-bottom:1px solid #e5e7eb;" onmouseover="this.style.background=\'#f9fafb\'" onmouseout="this.style.background=\'\'">'
            + '<td style="padding:12px 16px;color:#6b7280;">'        + esc(u.id)            + '</td>'
            + '<td style="padding:12px 16px;color:#111827;font-weight:500;">' + esc(fullName) + '</td>'
            + '<td style="padding:12px 16px;color:#374151;">'        + esc(u.username)      + '</td>'
            + '<td style="padding:12px 16px;color:#374151;">'        + esc(u.email_address) + '</td>'
            + '<td style="padding:12px 16px;color:#6b7280;">'        + date                 + '</td>'
            + '<td style="padding:12px 16px;text-align:center;">'
            +   '<div style="display:inline-flex;gap:8px;">'
            +     '<button onclick="openConfirmModal(\'approve\',\'' + esc(u.id) + '\',\'' + esc(fullName) + '\')" '
            +       'style="background:#059669;color:#fff;border:none;border-radius:6px;padding:5px 14px;font-size:12px;font-weight:600;cursor:pointer;">Approve</button>'
            +     '<button onclick="openConfirmModal(\'reject\',\'' + esc(u.id) + '\',\'' + esc(fullName) + '\')" '
            +       'style="background:#dc2626;color:#fff;border:none;border-radius:6px;padding:5px 14px;font-size:12px;font-weight:600;cursor:pointer;">Reject</button>'
            +   '</div>'
            + '</td></tr>';
    }
    tbody.innerHTML = rows;
}

// Build pagination controls
function renderPagination(page, totalPages, total) {
    var list = document.getElementById('pagination-list');
    var info = document.getElementById('pagination-info');
    info.textContent = 'Page ' + page + ' of ' + (totalPages || 1) + ' (' + (total || 0) + ' request' + (total !== 1 ? 's' : '') + ')';

    if (totalPages <= 1) { list.innerHTML = ''; return; }

    // Inline styles so background is always white regardless of compiled Tailwind classes
    var baseStyle   = 'display:flex;align-items:center;justify-content:center;width:36px;height:36px;background:#fff;color:#374151;border:1px solid #d1d5db;font-size:13px;font-weight:500;text-decoration:none;';
    var activeStyle = 'display:flex;align-items:center;justify-content:center;width:36px;height:36px;background:#fff;color:#7f1d1d;border:1px solid #d1d5db;font-size:13px;font-weight:700;text-decoration:none;';
    var html = '';

    // Previous arrow
    var prevExtra = page === 1 ? 'pointer-events:none;opacity:.4;border-radius:6px 0 0 6px;' : 'border-radius:6px 0 0 6px;';
    html += '<li><a href="#" onclick="changePage(' + (page - 1) + ');return false;" style="' + baseStyle + prevExtra + '">'
          + '<span style="position:absolute;width:1px;height:1px;overflow:hidden;clip:rect(0,0,0,0);">Previous</span>'
          + '<svg width="16" height="16" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">'
          + '<path stroke-linecap="round" stroke-linejoin="round" d="m15 19-7-7 7-7"/></svg></a></li>';

    // Page numbers
    for (var p = 1; p <= totalPages; p++) {
        var s = (p === page ? activeStyle : baseStyle);
        html += '<li><a href="#" onclick="changePage(' + p + ');return false;" style="' + s + '"'
              + (p === page ? ' aria-current="page"' : '') + '>' + p + '</a></li>';
    }

    // Next arrow
    var nextExtra = page === totalPages ? 'pointer-events:none;opacity:.4;border-radius:0 6px 6px 0;' : 'border-radius:0 6px 6px 0;';
    html += '<li><a href="#" onclick="changePage(' + (page + 1) + ');return false;" style="' + baseStyle + nextExtra + '">'
          + '<span style="position:absolute;width:1px;height:1px;overflow:hidden;clip:rect(0,0,0,0);">Next</span>'
          + '<svg width="16" height="16" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">'
          + '<path stroke-linecap="round" stroke-linejoin="round" d="m9 5 7 7-7 7"/></svg></a></li>';

    list.innerHTML = html;
}

function changePage(page) {
    if (page < 1) return;
    fetchPending(page);
}

// Open confirmation modal for approve or reject
function openConfirmModal(action, userId, name) {
    pendingAction = { action: action, user_id: userId, name: name };

    var isApprove = action === 'approve';
    var icon      = document.getElementById('confirmIcon');
    var title     = document.getElementById('confirmTitle');
    var message   = document.getElementById('confirmMessage');
    var btn       = document.getElementById('confirmActionBtn');
    var msgWrap   = document.getElementById('adminMessageWrap');
    var msgBox    = document.getElementById('adminMessage');

    icon.style.background = isApprove ? '#065f46' : '#7f1d1d';
    // Checkmark icon for approve, X icon for reject
    icon.innerHTML = isApprove
        ? '<svg width="28" height="28" fill="none" stroke="#6ee7b7" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/></svg>'
        : '<svg width="28" height="28" fill="none" stroke="#fca5a5" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/></svg>';

    title.textContent   = isApprove ? 'Approve Account?' : 'Reject Account?';
    message.textContent = 'Are you sure you want to ' + action + ' the account of "' + name + '"?';
    // Set text colors for white background
    title.style.color   = '#111827';
    message.style.color = '#6b7280';
    btn.style.background = isApprove ? '#059669' : '#dc2626';
    btn.textContent      = isApprove ? 'Yes, Approve' : 'Yes, Reject';
    btn.onclick          = executeAction; // bind confirm button to submit the action

    // Show optional message textarea only for approve
    msgWrap.style.display = isApprove ? 'block' : 'none';
    if (msgBox) msgBox.value = ''; // clear any previous message

    var modal = document.getElementById('confirmModal');
    modal.style.display = 'flex';
}

function closeConfirmModal() {
    document.getElementById('confirmModal').style.display = 'none';
    pendingAction = null;
}

// Send the approve/reject POST request
function executeAction() {
    if (!pendingAction) return;

    var action   = pendingAction.action;
    var user_id  = pendingAction.user_id;
    var msgBox   = document.getElementById('adminMessage');
    var adminMsg = (msgBox && action === 'approve') ? msgBox.value.trim() : ''; // only include message for approve
    closeConfirmModal();

    var form = new FormData();
    form.append('action',        action);
    form.append('user_id',       user_id);
    form.append('admin_message', adminMsg); // optional message to include in the email

    fetch('../../db/db_approval.php', { method: 'POST', body: form })
        .then(function(r) { return r.json(); })
        .then(function(data) {
            if (data.status === 'success') {
                showToast(data.message, action === 'approve' ? 'success' : 'reject');
                fetchPending(currentPage); // refresh table after action
            } else {
                showToast(data.message || 'Something went wrong.', 'error');
            }
        })
        .catch(function() { showToast('Request failed.', 'error'); });
}

// Show a short toast notification at the bottom right
function showToast(msg, type) {
    var toast  = document.getElementById('toast');
    var colors = { success: '#059669', reject: '#dc2626', error: '#dc2626' };
    toast.style.background = colors[type] || '#374151';
    toast.textContent      = msg;
    toast.style.display    = 'block';
    setTimeout(function() { toast.style.display = 'none'; }, 3000);
}

// Escape special HTML characters to prevent XSS in dynamically built HTML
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
