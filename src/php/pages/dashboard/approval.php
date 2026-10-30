<?php
session_start();
require_once __DIR__ . '/../../db/roles.php';
requireMinRole('admin');
header('Cache-Control: no-cache, no-store, must-revalidate');
header('Pragma: no-cache');
header('Expires: 0');

require_once __DIR__ . '/../../db/db_connection.php';
require_once __DIR__ . '/../../lib/Grants.php';
$grants = new Grants($pdo_conn, $_SESSION['user_id'] ?? '', $_SESSION['user_role'] ?? 'user');

if (!$grants->can('account_approvals', 'view')) {
    http_response_code(403);
    echo '<!DOCTYPE html><html lang="en"><head><meta charset="UTF-8"><meta name="viewport" content="width=device-width,initial-scale=1.0"><title>Access Denied</title><style>*{margin:0;padding:0;box-sizing:border-box;}body{font-family:sans-serif;background:#f3f4f6;display:flex;align-items:center;justify-content:center;min-height:100vh;}.card{background:#fff;border-radius:16px;box-shadow:0 4px 32px rgba(0,0,0,.10);padding:48px 40px;text-align:center;max-width:400px;width:90%;}.logo{width:72px;height:72px;object-fit:contain;margin-bottom:20px;}.icon-wrap{width:72px;height:72px;border-radius:50%;background:#fee2e2;border:2px solid #dc2626;display:flex;align-items:center;justify-content:center;margin:0 auto 20px;font-size:32px;font-weight:700;color:#dc2626;}h1{font-size:22px;font-weight:700;color:#7f1d1d;margin-bottom:10px;}p{font-size:14px;color:#6b7280;margin-bottom:28px;line-height:1.6;}.btn{display:inline-block;padding:10px 28px;background:#7f1d1d;color:#fff;border-radius:8px;font-size:14px;font-weight:600;text-decoration:none;}</style></head><body><div class="card"><img src="../../../images/logo/logo.png" alt="Logo" class="logo" onerror="this.style.display=\'none\'"><div class="icon-wrap">!</div><h1>Access Denied</h1><p>You do not have permission to view User Account Approvals.</p><a href="dashboard.php" class="btn">Go to Dashboard</a></div></body></html>';
    exit;
}

$can_approve = $grants->can('account_approvals', 'approve');
$can_reject  = $grants->can('account_approvals', 'reject');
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

<?php require_once __DIR__ . '/../../components/navbar/nav_topbar.php'; ?>

    <div id="page-body">
        <aside id="sidebar">
            <?php require_once __DIR__ . '/../../components/navbar/nav_dash.php' ?>
        </aside>

        <main id="main-content">
            <h2 class="page-title" style="display:flex;align-items:center;gap:10px;">
                User Account Approvals
                <span id="approval-notif-badge" title="Pending approvals" style="display:none;align-items:center;gap:5px;background:#fef2f2;border:1px solid #fca5a5;border-radius:20px;padding:3px 10px 3px 7px;font-size:12px;font-weight:700;color:#dc2626;">
                    <svg width="14" height="14" fill="none" stroke="#dc2626" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"/>
                    </svg>
                    <span id="approval-notif-count">0</span> pending
                </span>
            </h2>
            <p class="page-subtitle">Review and approve or reject pending member registrations.</p>

            <!-- Toolbar: Filters -->
            <div class="toolbar">

                <!-- Search -->
                <div class="toolbar-search">
                    <svg fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-4.35-4.35M17 11A6 6 0 1 1 5 11a6 6 0 0 1 12 0z"/>
                    </svg>
                    <input id="filterSearch" type="text" placeholder="Search ID, name, username, email..."
                        oninput="applyFilters()" class="toolbar-input">
                </div>

                <!-- Sex filter -->
                <select id="filterSex" onchange="applyFilters()" class="toolbar-select">
                    <option value="">All Sex</option>
                    <option value="Male">Male</option>
                    <option value="Female">Female</option>
                </select>

                <!-- Date range: From -->
                <div class="toolbar-date-group">
                    <label class="toolbar-date-label">From:</label>
                    <input id="filterDateFrom" type="date" onchange="applyFilters()" class="toolbar-date-input">
                </div>

                <!-- Date range: To -->
                <div class="toolbar-date-group">
                    <label class="toolbar-date-label">To:</label>
                    <input id="filterDateTo" type="date" onchange="applyFilters()" class="toolbar-date-input">
                </div>
            </div>

            <!-- Table card -->
            <div class="table-card">

                <div class="table-card-header">
                    <span class="table-card-title">Pending Registrations</span>
                </div>

                <div class="table-scroll">
                    <table class="data-table">
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Full Name</th>
                                <th>Username</th>
                                <th>Email</th>
                                <th>Registered</th>
                                <th class="center" aria-label="Action" title="Action">Action</th>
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
                <div class="table-footer">
                    <span style="display:flex;align-items:center;gap:8px;font-size:13px;color:#6b7280;">
                        <span id="pagination-info"></span>
                        &nbsp;|&nbsp; Rows per page:
                        <select id="approvalRowsPerPage" onchange="changeApprovalLimit(this.value)"
                            style="border:1px solid #d1d5db;border-radius:6px;padding:2px 6px;font-size:13px;color:#374151;background:#fff;cursor:pointer;">
                            <option value="5" selected>5</option>
                            <option value="10">10</option>
                            <option value="25">25</option>
                            <option value="50">50</option>
                            <option value="all">All</option>
                        </select>
                    </span>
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
    <div style="background:#e5e7eb;border-radius:12px;width:90%;max-width:420px;padding:0;border:2px solid #7f1d1d;box-shadow:0 20px 60px rgba(0,0,0,.2);overflow:hidden;">
        <div style="background:#7f1d1d;padding:10px 16px;display:flex;align-items:center;justify-content:space-between;">
            <span id="confirmHeaderTitle" style="color:#fff;font-weight:700;font-size:15px;text-transform:uppercase;letter-spacing:.05em;">Confirm Action</span>
            <button onclick="closeConfirmModal()" style="background:none;border:none;cursor:pointer;color:#fff;font-size:22px;line-height:1;">&times;</button>
        </div>
        <div style="padding:24px 20px;text-align:center;">
            <div id="confirmIcon" style="width:60px;height:60px;border-radius:50%;display:flex;align-items:center;justify-content:center;margin:0 auto 16px;"></div>
            <h3 id="confirmTitle" style="font-size:17px;font-weight:700;color:#111827;margin-bottom:8px;"></h3>
            <p id="confirmMessage" style="font-size:13px;color:#6b7280;margin-bottom:16px;"></p>

            <div id="adminMessageWrap" style="margin-bottom:18px;text-align:left;">
                <label for="adminMessage" style="font-size:12px;color:#6b7280;display:block;margin-bottom:6px;">
                    Reason for this decision <span style="color:#dc2626;">*</span>
                </label>
                <textarea id="adminMessage" rows="3" required placeholder="Explain why this account is being approved or rejected..."
                    style="width:100%;background:#f9fafb;color:#374151;border:1px solid #d1d5db;border-radius:8px;padding:10px 12px;font-size:13px;resize:vertical;box-sizing:border-box;"></textarea>
                <div id="adminMessageError" class="field-error" role="alert" aria-live="polite"></div>
            </div>

            <div style="display:flex;gap:12px;">
                <button onclick="closeConfirmModal()" style="flex:1;padding:10px;background:#f3f4f6;color:#374151;border:1px solid #d1d5db;border-radius:8px;font-size:13px;font-weight:600;cursor:pointer;">Cancel</button>
                <button id="confirmActionBtn" style="flex:1;padding:10px;border:none;border-radius:8px;font-size:13px;font-weight:700;cursor:pointer;color:#fff;">Confirm</button>
            </div>
        </div>
    </div>
</div>

<!-- Toast -->
<div id="toast" class="toast"></div>

<script src="../../../js/dashboard.js?v=<?php echo time(); ?>"></script>
<script>
var approvalGrants = {
    canApprove: <?php echo $can_approve ? 'true' : 'false'; ?>,
    canReject:  <?php echo $can_reject  ? 'true' : 'false'; ?>,
};
// Track current page and the pending action waiting for confirmation
let currentPage    = 1;
let currentLimit   = 5;
let currentFilters = { search: '', sex: '', date_from: '', date_to: '' };
let pendingAction  = null;

function changeApprovalLimit(val) {
    currentLimit = Math.min(100, parseInt(val, 10) || 5);
    fetchPending(1);
}

function buildApprovalLimitOptions(total) {
    var sel = document.getElementById('approvalRowsPerPage');
    if (!sel) return;
    var current = String(currentLimit);
    var ceiling = Math.min(100, Math.max(10, currentLimit, Math.ceil(total / 5) * 5));
    if (ceiling < 5) ceiling = 5;
    var html = '';
    for (var n = 5; n <= ceiling; n += 5) {
        html += '<option value="' + n + '"' + (current === String(n) ? ' selected' : '') + '>' + n + '</option>';
    }
    sel.innerHTML = html;
}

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
            buildApprovalLimitOptions(data.total);
            renderTable(data.users);
            renderPagination(data.page, data.total_pages, data.total);
            // Update notification badge
            var badge = document.getElementById('approval-notif-badge');
            var countEl = document.getElementById('approval-notif-count');
            if (badge && countEl) {
                if (data.total > 0) {
                    countEl.textContent = data.total;
                    badge.style.display = 'inline-flex';
                } else {
                    badge.style.display = 'none';
                }
            }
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
            +   '<details class="user-action-menu">'
            +     '<summary class="user-action-toggle" aria-label="Actions" title="Actions"></summary>'
            +     '<div class="user-action-list">'
            + (approvalGrants.canApprove
                ? '<button class="is-active" data-action="approve" data-id="' + esc(u.id) + '" data-name="' + esc(fullName) + '">Approve</button>'
                : '')
            + (approvalGrants.canReject
                ? '<button class="is-danger" data-action="reject" data-id="' + esc(u.id) + '" data-name="' + esc(fullName) + '">Reject</button>'
                : '')
            +     '</div>'
            +   '</details>'
            + '</td></tr>';
    }
    tbody.innerHTML = rows;
}

// Build pagination controls
function renderPagination(page, totalPages, total) {
    var list = document.getElementById('pagination-list');
    var info = document.getElementById('pagination-info');
    info.textContent = total > 0
        ? 'Page ' + page + ' of ' + (totalPages || 1) + ' (' + total + ' request' + (total !== 1 ? 's' : '') + ')'
        : 'No records found';

    var base     = 'display:flex;align-items:center;justify-content:center;width:36px;height:36px;background:#fff;color:#374151;border:1px solid #d1d5db;font-size:13px;font-weight:500;text-decoration:none;';
    var active   = 'display:flex;align-items:center;justify-content:center;width:36px;height:36px;background:#fff;color:#7f1d1d;border:1px solid #d1d5db;font-size:13px;font-weight:700;text-decoration:none;';
    var ellipsis = 'display:flex;align-items:center;justify-content:center;width:36px;height:36px;color:#6b7280;font-size:13px;';
    var html = '';

    var prevDis = page === 1 ? 'pointer-events:none;opacity:.4;' : '';
    html += '<li><a href="#" onclick="fetchPending(' + (page - 1) + ');return false;" style="' + base + 'border-radius:6px 0 0 6px;' + prevDis + '">'
          + '<svg width="16" height="16" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="m15 19-7-7 7-7"/></svg></a></li>';

    function appendPage(p) {
        html += '<li><a href="#" onclick="fetchPending(' + p + ');return false;" style="' + (p === page ? active : base) + '">' + p + '</a></li>';
    }
    function appendEllipsis() {
        html += '<li><span style="' + ellipsis + '">...</span></li>';
    }

    if (totalPages <= 7) {
        for (var p = 1; p <= Math.max(1, totalPages); p++) appendPage(p);
    } else {
        appendPage(1);
        if (page > 4) appendEllipsis();
        var start = Math.max(2, page - 1);
        var end   = Math.min(totalPages - 1, page + 1);
        for (var p = start; p <= end; p++) appendPage(p);
        if (page < totalPages - 3) appendEllipsis();
        appendPage(totalPages);
    }

    var nextDis = page === totalPages ? 'pointer-events:none;opacity:.4;' : '';
    html += '<li><a href="#" onclick="fetchPending(' + (page + 1) + ');return false;" style="' + base + 'border-radius:0 6px 6px 0;' + nextDis + '">'
          + '<svg width="16" height="16" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="m9 5 7 7-7 7"/></svg></a></li>';

    list.innerHTML = html;
}

// Open confirmation modal for approve or reject
function openConfirmModal(action, userId, name) {
    pendingAction = { action: action, user_id: userId, name: name };

    var isApprove = action === 'approve';
    var icon      = document.getElementById('confirmIcon');
    var title     = document.getElementById('confirmTitle');
    var message   = document.getElementById('confirmMessage');
    var btn       = document.getElementById('confirmActionBtn');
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

    if (msgBox) msgBox.value = ''; // clear any previous message
    clearRequiredFieldValidation('adminMessage', 'adminMessageError');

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
    var userName = pendingAction.name;
    var msgBox   = document.getElementById('adminMessage');
    if (!validateRequiredTextField('adminMessage', 'adminMessageError')) return;
    var adminMsg = msgBox ? msgBox.value.trim() : '';
    confirmSensitiveAction(
        'Are you sure you want to ' + action + ' the account of "' + userName + '"?',
        action === 'approve' ? 'Approve Account' : 'Reject Account',
        function(actorPassword) {
            closeConfirmModal();
            return submitApprovalAction(action, user_id, adminMsg, actorPassword);
        }
    );
}

function submitApprovalAction(action, user_id, adminMsg, actorPassword) {
    var form = new FormData();
    form.append('action',        action);
    form.append('user_id',       user_id);
    form.append('admin_message', adminMsg); // include the required decision reason in the notification email
    form.append('actor_password', actorPassword);

    return fetch('../../db/db_approval.php', { method: 'POST', body: form })
        .then(function(r) {
            var contentType = r.headers.get('content-type') || '';
            if (!contentType.includes('application/json')) {
                return r.text().then(function(text) {
                    throw new Error('Server returned non-JSON: ' + text.substring(0, 200));
                });
            }
            return r.json();
        })
        .then(function(data) {
            if (data.status === 'success') {
                showToast(data.message, data.email_sent === false ? 'error' : (action === 'approve' ? 'success' : 'reject'));
                fetchPending(currentPage); // refresh table after action
            }
            return data;
        })
        .catch(function(err) {
            console.error('Approval action failed:', err);
            throw err;
        });
}

// Show a short toast notification at the bottom right
function showToast(msg, type) {
    showSystemMessage(msg, type === 'reject' ? 'error' : type);
}

// Delegated click handler for approval action menu buttons
document.addEventListener('click', function(e) {
    if (activeUserActionMenu && activeUserActionMenu.menu.contains(e.target)) {
        var btn = e.target.closest('button[data-action]');
        if (btn) {
            var act  = btn.getAttribute('data-action');
            var id   = btn.getAttribute('data-id');
            var name = btn.getAttribute('data-name');
            if (act === 'approve' || act === 'reject') openConfirmModal(act, id, name);
            window.setTimeout(closeUserActionMenu, 0);
        }
    }
});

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
