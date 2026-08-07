<?php
session_start();
require_once __DIR__ . '/../../db/roles.php';
requireMinRole('super_admin');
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
    <title>Deletion Requests</title>
</head>
<body>
<div id="layout">

<?php require_once __DIR__ . '/../../components/navbar/nav_topbar.php'; ?>

    <div id="page-body">
        <aside id="sidebar">
            <?php require_once __DIR__ . '/../../components/navbar/nav_dash.php' ?>
        </aside>

        <main id="main-content">
            <h2 class="page-title">Deletion Requests</h2>
            <p class="page-subtitle">Review and act on user deletion requests submitted by admins.</p>

            <!-- Toolbar -->
            <div class="toolbar">
                <!-- Search -->
                <div class="toolbar-search">
                    <svg fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-4.35-4.35M17 11A6 6 0 1 1 5 11a6 6 0 0 1 12 0z"/>
                    </svg>
                    <input id="searchInput" type="text" placeholder="Search user, admin, reason..."
                        oninput="applyFilters()" class="toolbar-input">
                </div>
                <!-- Status filter -->
                <select id="statusFilter" onchange="applyFilters()" class="toolbar-select">
                    <option value="pending">Pending</option>
                    <option value="all">All</option>
                </select>
            </div>

            <!-- Table card -->
            <div class="table-card">
                <div class="table-card-header">
                    <span class="table-card-title">Deletion Requests</span>
                    <span class="table-card-meta">Rows per page: 5</span>
                </div>
                <div class="table-scroll">
                    <table class="data-table">
                        <thead>
                            <tr>
                                <th>Target User</th>
                                <th>Role</th>
                                <th>Requested By</th>
                                <th>Reason</th>
                                <th>Submitted</th>
                                <th>Status</th>
                                <th class="center">Actions</th>
                            </tr>
                        </thead>
                        <tbody id="delreq-tbody">
                            <tr>
                                <td colspan="7" style="padding:40px;text-align:center;color:#6b7280;">Loading...</td>
                            </tr>
                        </tbody>
                    </table>
                </div>

                <!-- Pagination footer -->
                <div class="table-footer" style="display:flex;align-items:center;justify-content:space-between;padding:12px 16px;border-top:1px solid #e5e7eb;">
                    <span id="pagination-info" style="font-size:13px;color:#6b7280;"></span>
                    <nav aria-label="Deletion requests pagination">
                        <ul id="pagination-list" style="display:flex;list-style:none;margin:0;padding:0;gap:0;"></ul>
                    </nav>
                </div>
            </div>

            <?php require_once __DIR__ . '/../../components/footer/footer.php' ?>
        </main>
    </div>
</div>

<!-- Review Confirm Modal -->
<div id="reviewModal" style="display:none;position:fixed;inset:0;z-index:9999;background:rgba(0,0,0,0.5);backdrop-filter:blur(4px);align-items:center;justify-content:center;">
    <div class="modal-box" style="width:90%;max-width:420px;padding:0;border:2px solid #7f1d1d;box-shadow:0 20px 60px rgba(0,0,0,.2);overflow:hidden;">
        <div style="background:#7f1d1d;padding:10px 16px;display:flex;align-items:center;justify-content:space-between;border-radius:12px 12px 0 0;">
            <span id="reviewModalTitle" style="color:#fff;font-weight:700;font-size:15px;text-transform:uppercase;letter-spacing:.05em;"></span>
            <button onclick="closeReviewModal()" style="background:none;border:none;cursor:pointer;color:#fff;font-size:22px;line-height:1;">&times;</button>
        </div>
        <div style="padding:28px 24px 24px;text-align:center;background:#f8fafc;">
            <p id="reviewModalMsg" style="margin:0 0 24px;font-size:14px;color:#374151;line-height:1.7;"></p>
            <div style="display:flex;gap:12px;">
                <button onclick="closeReviewModal()" style="flex:1;padding:12px;background:#f3f4f6;color:#374151;border:1px solid #d1d5db;border-radius:10px;font-size:13px;font-weight:700;cursor:pointer;">Cancel</button>
                <button id="reviewConfirmBtn" style="flex:1;padding:12px;color:#fff;border:none;border-radius:10px;font-size:13px;font-weight:700;cursor:pointer;"></button>
            </div>
        </div>
    </div>
</div>

<!-- Toast -->
<div id="toast" class="toast"></div>

<script src="../../../js/dashboard.js?v=<?php echo time(); ?>"></script>
<script>
var pendingReqId   = null;
var pendingReqType = null;
var allRequests    = [];
var currentPage    = 1;
var pageLimit      = 5;

// ── Fetch from server, then filter client-side ────────────────────────────
function fetchRequests() {
    var filter = document.getElementById('statusFilter').value;
    var form = new FormData();
    form.append('action', 'getDeleteRequests');
    form.append('filter', filter);

    fetch('../../db/db_users.php', { method: 'POST', body: form })
        .then(function(r) { return r.json(); })
        .then(function(d) {
            allRequests = d.requests || [];
            currentPage = 1;
            applyFilters();
        })
        .catch(function(e) { console.error(e); });
}

// ── Client-side search filter ─────────────────────────────────────────────
function applyFilters() {
    var q = (document.getElementById('searchInput').value || '').toLowerCase().trim();
    var filtered = allRequests.filter(function(r) {
        if (!q) return true;
        var name   = ((r.target_full_name || '') + ' ' + (r.first_name || '') + ' ' + (r.last_name || '')).toLowerCase();
        var uname  = (r.target_username || '').toLowerCase();
        var admin  = (r.admin_username  || '').toLowerCase();
        var reason = (r.reason          || '').toLowerCase();
        var id     = (r.target_user_id  || '').toLowerCase();
        return name.indexOf(q) > -1 || uname.indexOf(q) > -1
            || admin.indexOf(q) > -1 || reason.indexOf(q) > -1 || id.indexOf(q) > -1;
    });
    currentPage = 1;
    renderPage(filtered);
}

// ── Render table + pagination ─────────────────────────────────────────────
function renderPage(filtered) {
    var total      = filtered.length;
    var totalPages = Math.max(1, Math.ceil(total / pageLimit));
    if (currentPage > totalPages) currentPage = totalPages;

    var start = (currentPage - 1) * pageLimit;
    var slice = filtered.slice(start, start + pageLimit);
    var tbody = document.getElementById('delreq-tbody');
    var info  = document.getElementById('pagination-info');

    info.textContent = total === 0
        ? 'No records found'
        : 'Showing ' + (start + 1) + '–' + Math.min(start + pageLimit, total) + ' of ' + total;

    if (!slice.length) {
        tbody.innerHTML = '<tr><td colspan="7" style="padding:40px;text-align:center;color:#6b7280;">No deletion requests found.</td></tr>';
        renderPagination(0, filtered);
        return;
    }

    var roleColor   = { super_admin:'background:#fef3c7;color:#92400e;', admin:'background:#dbeafe;color:#1e40af;', user:'background:#f3f4f6;color:#374151;' };
    var statusColor = { pending:'background:#fef9c3;color:#854d0e;', approved:'background:#dcfce7;color:#166534;', rejected:'background:#fee2e2;color:#991b1b;' };

    var html = '';
    slice.forEach(function(r) {
        var date       = new Date(r.created_at).toLocaleDateString('en-PH', { year:'numeric', month:'short', day:'numeric' });
        var targetName = (r.target_full_name || ((r.first_name || '') + ' ' + (r.last_name || '')).trim() || r.target_username || r.target_user_id);
        var tRole      = r.target_role || 'user';
        var roleLabel  = tRole === 'super_admin' ? 'Super Admin' : (tRole === 'admin' ? 'Admin' : 'Member');
        var rStyle     = roleColor[tRole] || roleColor.user;
        var sStyle     = statusColor[r.status] || statusColor.pending;
        var sLabel     = r.status.charAt(0).toUpperCase() + r.status.slice(1);
        var isPending  = r.status === 'pending';

        html += '<tr style="border-bottom:1px solid #e5e7eb;" onmouseover="this.style.background=\'#f9fafb\'" onmouseout="this.style.background=\'\'">'
            + '<td style="padding:12px 16px;">'
            +   '<div style="font-weight:600;color:#111827;font-size:13px;">' + esc(targetName) + '</div>'
            +   '<div style="color:#9ca3af;font-size:11px;">@' + esc(r.target_username || '-') + ' &bull; ID: ' + esc(r.target_user_id) + '</div>'
            + '</td>'
            + '<td style="padding:12px 16px;"><span style="' + rStyle + 'padding:3px 8px;border-radius:4px;font-size:11px;font-weight:600;">' + esc(roleLabel) + '</span></td>'
            + '<td style="padding:12px 16px;font-size:13px;color:#374151;">' + esc(r.admin_username) + '</td>'
            + '<td style="padding:12px 16px;max-width:240px;">'
            +   '<div style="font-size:12px;color:#374151;background:#fff7ed;border-left:3px solid #fb923c;padding:6px 10px;border-radius:0 6px 6px 0;word-break:break-word;">'
            +     esc(r.reason)
            +   '</div>'
            + '</td>'
            + '<td style="padding:12px 16px;font-size:12px;color:#6b7280;">' + date + '</td>'
            + '<td style="padding:12px 16px;"><span style="' + sStyle + 'padding:3px 8px;border-radius:4px;font-size:11px;font-weight:600;">' + sLabel + '</span></td>'
            + '<td style="padding:12px 16px;text-align:center;">'
            + (isPending
                ? '<div style="display:inline-flex;gap:6px;">'
                +   '<button onclick="openReviewModal(' + r.id + ',\'approve\',\'' + esc(targetName) + '\')" style="background:#059669;color:#fff;border:none;border-radius:6px;padding:5px 12px;font-size:12px;font-weight:600;cursor:pointer;">Approve</button>'
                +   '<button onclick="openReviewModal(' + r.id + ',\'reject\',\'' + esc(targetName) + '\')" style="background:#dc2626;color:#fff;border:none;border-radius:6px;padding:5px 12px;font-size:12px;font-weight:600;cursor:pointer;">Reject</button>'
                + '</div>'
                : '<span style="font-size:12px;color:#9ca3af;">Reviewed by ' + esc(r.reviewed_by || '-') + '</span>')
            + '</td>'
            + '</tr>';
    });
    tbody.innerHTML = html;
    renderPagination(totalPages, filtered);
}

// ── Pagination controls ───────────────────────────────────────────────────
function renderPagination(totalPages, filtered) {
    var list   = document.getElementById('pagination-list');
    var btn    = 'display:flex;align-items:center;justify-content:center;min-width:32px;height:32px;padding:0 6px;background:#fff;color:#374151;border:1px solid #d1d5db;font-size:13px;font-weight:500;text-decoration:none;cursor:pointer;';
    var active = 'display:flex;align-items:center;justify-content:center;min-width:32px;height:32px;padding:0 6px;background:#fff;color:#7f1d1d;border:1px solid #d1d5db;font-size:13px;font-weight:700;text-decoration:none;cursor:pointer;';
    var disBtn = 'display:flex;align-items:center;justify-content:center;min-width:32px;height:32px;padding:0 6px;background:#fff;color:#d1d5db;border:1px solid #e5e7eb;font-size:13px;cursor:default;pointer-events:none;text-decoration:none;';
    var svgL   = '<svg width="14" height="14" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="m15 19-7-7 7-7"/></svg>';
    var svgR   = '<svg width="14" height="14" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="m9 5 7 7-7 7"/></svg>';

    if (totalPages < 1) { list.innerHTML = ''; return; }

    var html = '';
    html += '<li><a href="#" onclick="goToPage(' + (currentPage - 1) + ',event)" style="' + (currentPage === 1 ? disBtn : btn) + 'border-radius:6px 0 0 6px;">' + svgL + '</a></li>';

    for (var i = 1; i <= totalPages; i++) {
        html += '<li><a href="#" onclick="goToPage(' + i + ',event)" style="' + (i === currentPage ? active : btn) + '"' + (i === currentPage ? ' aria-current="page"' : '') + '>' + i + '</a></li>';
    }

    html += '<li><a href="#" onclick="goToPage(' + (currentPage + 1) + ',event)" style="' + (currentPage === totalPages ? disBtn : btn) + 'border-radius:0 6px 6px 0;">' + svgR + '</a></li>';
    list.innerHTML = html;
}

function goToPage(page, e) {
    if (e) e.preventDefault();
    var q = (document.getElementById('searchInput').value || '').toLowerCase().trim();
    var filtered = allRequests.filter(function(r) {
        if (!q) return true;
        var name   = ((r.target_full_name || '') + ' ' + (r.first_name || '') + ' ' + (r.last_name || '')).toLowerCase();
        var uname  = (r.target_username || '').toLowerCase();
        var admin  = (r.admin_username  || '').toLowerCase();
        var reason = (r.reason          || '').toLowerCase();
        var id     = (r.target_user_id  || '').toLowerCase();
        return name.indexOf(q) > -1 || uname.indexOf(q) > -1
            || admin.indexOf(q) > -1 || reason.indexOf(q) > -1 || id.indexOf(q) > -1;
    });
    var totalPages = Math.max(1, Math.ceil(filtered.length / pageLimit));
    if (page < 1 || page > totalPages) return;
    currentPage = page;
    renderPage(filtered);
}

// ── Review modal ──────────────────────────────────────────────────────────
function openReviewModal(reqId, type, name) {
    pendingReqId   = reqId;
    pendingReqType = type;
    var isApprove  = type === 'approve';
    document.getElementById('reviewModalTitle').textContent = isApprove ? 'Approve Deletion' : 'Reject Deletion';
    document.getElementById('reviewModalMsg').textContent   = isApprove
        ? 'Approving will move "' + name + '" to the archive. This cannot be undone.'
        : 'Reject this deletion request for "' + name + '"? The user will remain active.';
    var btn = document.getElementById('reviewConfirmBtn');
    btn.style.background = isApprove ? '#059669' : '#dc2626';
    btn.textContent      = isApprove ? 'Yes, Approve' : 'Yes, Reject';
    btn.onclick          = executeReview;
    document.getElementById('reviewModal').style.display = 'flex';
}

function closeReviewModal() {
    document.getElementById('reviewModal').style.display = 'none';
    pendingReqId = null; pendingReqType = null;
}

function executeReview() {
    if (!pendingReqId || !pendingReqType) return;
    var action = pendingReqType === 'approve' ? 'approveDeleteRequest' : 'rejectDeleteRequest';
    var form = new FormData();
    form.append('action', action);
    form.append('req_id', pendingReqId);
    closeReviewModal();
    fetch('../../db/db_users.php', { method: 'POST', body: form })
        .then(function(r) { return r.json(); })
        .then(function(d) {
            showToast(d.message || 'Done.', d.status === 'success' ? 'success' : 'error');
            if (d.status === 'success') fetchRequests();
        });
}

// ── Helpers ───────────────────────────────────────────────────────────────
function esc(str) {
    return String(str == null ? '' : str)
        .replace(/&/g,'&amp;').replace(/</g,'&lt;').replace(/>/g,'&gt;')
        .replace(/"/g,'&quot;').replace(/'/g,'&#39;');
}

function showToast(msg, type) {
    var t = document.getElementById('toast');
    t.style.background = type === 'success' ? '#059669' : '#dc2626';
    t.textContent = msg;
    t.style.display = 'block';
    setTimeout(function() { t.style.display = 'none'; }, 3000);
}

document.addEventListener('DOMContentLoaded', fetchRequests);
</script>
</body>
</html>
