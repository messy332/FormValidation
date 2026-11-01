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
            <p class="page-subtitle">Review and act on deletion requests submitted by admins.</p>

            <!-- Tabs -->
            <div class="tab-bar">
                <button id="tab-users"    onclick="switchTab('users')"    class="tab-btn active">User Requests</button>
                <button id="tab-classes"  onclick="switchTab('classes')"  class="tab-btn inactive">Class Requests</button>
                <button id="tab-payments" onclick="switchTab('payments')" class="tab-btn inactive">Payment Requests</button>
            </div>

            <!-- ═══════════════════════════════════════════════════════════
                 SECTION: USER DELETE REQUESTS
            ════════════════════════════════════════════════════════════ -->
            <div id="section-users">
                <div class="toolbar-wrap">
                    <div class="toolbar-search">
                        <svg fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-4.35-4.35M17 11A6 6 0 1 1 5 11a6 6 0 0 1 12 0z"/>
                        </svg>
                        <input id="userSearch" type="text" placeholder="Search ID, name, username, reason..." oninput="applyUserFilters()" class="toolbar-input">
                    </div>
                    <div class="toolbar-date-group">
                        <label class="toolbar-date-label">From:</label>
                        <input id="userDateFrom" type="date" onchange="applyUserFilters()" class="toolbar-date-input">
                    </div>
                    <div class="toolbar-date-group">
                        <label class="toolbar-date-label">To:</label>
                        <input id="userDateTo" type="date" onchange="applyUserFilters()" class="toolbar-date-input">
                    </div>
                    <select id="userStatusFilter" onchange="usersLoaded=false;fetchUserRequests()" class="toolbar-select">
                        <option value="pending">Pending</option>
                        <option value="approved">Approved</option>
                        <option value="rejected">Rejected</option>
                        <option value="all">All</option>
                    </select>
                </div>
                <div class="table-card">
                    <div class="table-card-header">
                        <span class="table-card-title">User Deletion Requests</span>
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
                                    <th>Evidence</th>
                                    <th class="center" aria-label="Action" title="Action">Action</th>
                                </tr>
                            </thead>
                            <tbody id="user-tbody">
                                <tr><td colspan="8" style="padding:40px;text-align:center;color:#6b7280;">Loading...</td></tr>
                            </tbody>
                        </table>
                    </div>
                    <div class="table-footer" style="display:flex;align-items:center;justify-content:space-between;padding:12px 16px;border-top:1px solid #e5e7eb;">
                        <span style="display:flex;align-items:center;gap:8px;font-size:13px;color:#6b7280;">
                            <span id="user-page-info"></span>
                            &nbsp;|&nbsp; Rows per page:
                            <select id="userRowsPerPage" onchange="changePageLimit(this.value)"
                                style="border:1px solid #d1d5db;border-radius:6px;padding:2px 6px;font-size:13px;color:#374151;background:#fff;cursor:pointer;">
                                <option value="5" selected>5</option>
                                <option value="10">10</option>
                                <option value="25">25</option>
                                <option value="50">50</option>
                                <option value="all">All</option>
                            </select>
                        </span>
                        <nav><ul id="user-page-list" style="display:flex;list-style:none;margin:0;padding:0;gap:0;"></ul></nav>
                    </div>
                </div>
            </div>

            <!-- ═══════════════════════════════════════════════════════════
                 SECTION: CLASS DELETE REQUESTS
            ════════════════════════════════════════════════════════════ -->
            <div id="section-classes" style="display:none;">
                <div class="toolbar-wrap">
                    <div class="toolbar-search">
                        <svg fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-4.35-4.35M17 11A6 6 0 1 1 5 11a6 6 0 0 1 12 0z"/>
                        </svg>
                        <input id="classSearch" type="text" placeholder="Search ID, class, admin, reason..." oninput="applyClassFilters()" class="toolbar-input">
                    </div>
                    <div class="toolbar-date-group">
                        <label class="toolbar-date-label">From:</label>
                        <input id="classDateFrom" type="date" onchange="applyClassFilters()" class="toolbar-date-input">
                    </div>
                    <div class="toolbar-date-group">
                        <label class="toolbar-date-label">To:</label>
                        <input id="classDateTo" type="date" onchange="applyClassFilters()" class="toolbar-date-input">
                    </div>
                    <select id="classStatusFilter" onchange="classesLoaded=false;fetchClassRequests()" class="toolbar-select">
                        <option value="pending">Pending</option>
                        <option value="approved">Approved</option>
                        <option value="rejected">Rejected</option>
                        <option value="all">All</option>
                    </select>
                </div>
                <div class="table-card">
                    <div class="table-card-header">
                        <span class="table-card-title">Class Deletion Requests</span>
                    </div>
                    <div class="table-scroll">
                        <table class="data-table">
                            <thead>
                                <tr>
                                    <th>Class</th>
                                    <th>Coach</th>
                                    <th>Schedule</th>
                                    <th>Requested By</th>
                                    <th>Reason</th>
                                    <th>Submitted</th>
                                    <th>Status</th>
                                    <th class="center" aria-label="Action" title="Action">Action</th>
                                </tr>
                            </thead>
                            <tbody id="class-tbody">
                                <tr><td colspan="8" style="padding:40px;text-align:center;color:#6b7280;">Loading...</td></tr>
                            </tbody>
                        </table>
                    </div>
                    <div class="table-footer" style="display:flex;align-items:center;justify-content:space-between;padding:12px 16px;border-top:1px solid #e5e7eb;">
                        <span style="display:flex;align-items:center;gap:8px;font-size:13px;color:#6b7280;">
                            <span id="class-page-info"></span>
                            &nbsp;|&nbsp; Rows per page:
                            <select onchange="changePageLimit(this.value)"
                                style="border:1px solid #d1d5db;border-radius:6px;padding:2px 6px;font-size:13px;color:#374151;background:#fff;cursor:pointer;">
                                <option value="5" selected>5</option>
                                <option value="10">10</option>
                                <option value="25">25</option>
                                <option value="50">50</option>
                                <option value="all">All</option>
                            </select>
                        </span>
                        <nav><ul id="class-page-list" style="display:flex;list-style:none;margin:0;padding:0;gap:0;"></ul></nav>
                    </div>
                </div>
            </div>

            <!-- ═══════════════════════════════════════════════════════════
                 SECTION: PAYMENT DELETE REQUESTS
            ════════════════════════════════════════════════════════════ -->
            <div id="section-payments" style="display:none;">
                <div class="toolbar-wrap">
                    <div class="toolbar-search">
                        <svg fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-4.35-4.35M17 11A6 6 0 1 1 5 11a6 6 0 0 1 12 0z"/>
                        </svg>
                        <input id="paySearch" type="text" placeholder="Search ID, member, plan, admin, reason..." oninput="applyPayFilters()" class="toolbar-input">
                    </div>
                    <div class="toolbar-date-group">
                        <label class="toolbar-date-label">From:</label>
                        <input id="payDateFrom" type="date" onchange="applyPayFilters()" class="toolbar-date-input">
                    </div>
                    <div class="toolbar-date-group">
                        <label class="toolbar-date-label">To:</label>
                        <input id="payDateTo" type="date" onchange="applyPayFilters()" class="toolbar-date-input">
                    </div>
                    <select id="payStatusFilter" onchange="paymentsLoaded=false;fetchPayRequests()" class="toolbar-select">
                        <option value="pending">Pending</option>
                        <option value="approved">Approved</option>
                        <option value="rejected">Rejected</option>
                        <option value="all">All</option>
                    </select>
                </div>
                <div class="table-card">
                    <div class="table-card-header">
                        <span class="table-card-title">Payment Deletion Requests</span>
                    </div>
                    <div class="table-scroll">
                        <table class="data-table">
                            <thead>
                                <tr>
                                    <th>Member</th>
                                    <th>Plan</th>
                                    <th>Amount</th>
                                    <th>Requested By</th>
                                    <th>Reason</th>
                                    <th>Submitted</th>
                                    <th>Status</th>
                                    <th class="center" aria-label="Action" title="Action">Action</th>
                                </tr>
                            </thead>
                            <tbody id="pay-tbody">
                                <tr><td colspan="8" style="padding:40px;text-align:center;color:#6b7280;">Loading...</td></tr>
                            </tbody>
                        </table>
                    </div>
                    <div class="table-footer" style="display:flex;align-items:center;justify-content:space-between;padding:12px 16px;border-top:1px solid #e5e7eb;">
                        <span style="display:flex;align-items:center;gap:8px;font-size:13px;color:#6b7280;">
                            <span id="pay-page-info"></span>
                            &nbsp;|&nbsp; Rows per page:
                            <select onchange="changePageLimit(this.value)"
                                style="border:1px solid #d1d5db;border-radius:6px;padding:2px 6px;font-size:13px;color:#374151;background:#fff;cursor:pointer;">
                                <option value="5" selected>5</option>
                                <option value="10">10</option>
                                <option value="25">25</option>
                                <option value="50">50</option>
                                <option value="all">All</option>
                            </select>
                        </span>
                        <nav><ul id="pay-page-list" style="display:flex;list-style:none;margin:0;padding:0;gap:0;"></ul></nav>
                    </div>
                </div>
            </div>

            <?php require_once __DIR__ . '/../../components/footer/footer.php' ?>
        </main>
    </div>
</div>

<!-- ── Shared Review Confirm Modal ──────────────────────────────────────── -->
<div id="reviewModal" style="display:none;position:fixed;inset:0;z-index:9999;background:rgba(0,0,0,0.5);backdrop-filter:blur(4px);align-items:center;justify-content:center;">
    <div class="modal-box" style="width:90%;max-width:420px;padding:0;border:2px solid #7f1d1d;box-shadow:0 20px 60px rgba(0,0,0,.2);overflow:hidden;">
        <div style="background:#7f1d1d;padding:10px 16px;display:flex;align-items:center;justify-content:space-between;border-radius:12px 12px 0 0;">
            <span id="reviewModalTitle" style="color:#fff;font-weight:700;font-size:15px;text-transform:uppercase;letter-spacing:.05em;"></span>
            <button onclick="closeReviewModal()" style="background:none;border:none;cursor:pointer;color:#fff;font-size:22px;line-height:1;">&times;</button>
        </div>
        <div style="padding:28px 24px 24px;text-align:center;background:#f8fafc;">
            <p id="reviewModalMsg" style="margin:0 0 24px;font-size:14px;color:#374151;line-height:1.7;"></p>
            <div style="margin-bottom:18px;text-align:left;">
                <label for="reviewReason" style="display:block;margin-bottom:6px;font-size:12px;font-weight:600;color:#374151;">Reason for this decision <span style="color:#dc2626;">*</span></label>
                <textarea id="reviewReason" rows="3" required placeholder="Explain why this deletion request is being approved or rejected..."
                    style="width:100%;box-sizing:border-box;border:1px solid #d1d5db;border-radius:8px;padding:10px 12px;font-size:13px;resize:vertical;"></textarea>
                <div id="reviewReasonError" class="field-error" role="alert" aria-live="polite" style="text-align:left;"></div>
            </div>
            <div id="reviewEvidenceWrap" style="display:none;margin-bottom:18px;text-align:left;">
                <label for="reviewEvidence" style="display:block;margin-bottom:6px;font-size:12px;font-weight:600;color:#374151;">
                    Supporting file (PDF, JPG, or PNG; max 5 MB) <span style="color:#dc2626;">*</span>
                </label>
                <input id="reviewEvidence" type="file" accept=".pdf,.jpg,.jpeg,.png,application/pdf,image/jpeg,image/png"
                    style="width:100%;box-sizing:border-box;font-size:12px;">
                <div id="reviewEvidenceError" class="field-error" role="alert" aria-live="polite" style="text-align:left;"></div>
            </div>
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
/* ═══════════════════════════════════════════════════════════
   SHARED STATE
════════════════════════════════════════════════════════════ */
var pageLimit = 5;
var pendingReqId   = null;

function changePageLimit(val) {
    pageLimit = val === 'all' ? Infinity : parseInt(val, 10);
    // Sync all dropdowns to the same value
    document.querySelectorAll('[onchange^="changePageLimit"]').forEach(function(el) { el.value = val; });
    applyUserFilters();
    applyClassFilters();
    applyPayFilters();
}

function buildDelReqLimitOptions(total) {
    var current = pageLimit === Infinity ? 'all' : String(pageLimit);
    var ceiling = Math.ceil(total / 5) * 5;
    if (ceiling < 5) ceiling = 5;
    var html = '';
    for (var n = 5; n <= ceiling; n += 5) {
        html += '<option value="' + n + '"' + (current === String(n) ? ' selected' : '') + '>' + n + '</option>';
    }
    html += '<option value="all"' + (current === 'all' ? ' selected' : '') + '>All</option>';
    document.querySelectorAll('[onchange^="changePageLimit"]').forEach(function(sel) {
        sel.innerHTML = html;
    });
}
var pendingReqType = null;   // 'approve' | 'reject'
var pendingSection = null;   // 'users' | 'classes' | 'payments'
var pendingReqLabel = '';

/* ═══════════════════════════════════════════════════════════
   TAB SWITCHING
════════════════════════════════════════════════════════════ */
function switchTab(tab) {
    ['users','classes','payments'].forEach(function(t) {
        document.getElementById('section-' + t).style.display = t === tab ? 'block' : 'none';
        var btn = document.getElementById('tab-' + t);
        btn.classList.remove('active','inactive');
        btn.classList.add(t === tab ? 'active' : 'inactive');
    });
    if (tab === 'users'    && !usersLoaded)    fetchUserRequests();
    if (tab === 'classes'  && !classesLoaded)  fetchClassRequests();
    if (tab === 'payments' && !paymentsLoaded) fetchPayRequests();
}

/* ═══════════════════════════════════════════════════════════
   USER REQUESTS
════════════════════════════════════════════════════════════ */
var allUserReqs  = [];
var userPage     = 1;
var usersLoaded  = false;

function fetchUserRequests() {
    var filter = document.getElementById('userStatusFilter').value;
    var form = new FormData();
    form.append('action', 'getDeleteRequests');
    form.append('filter', filter);
    fetch('../../db/db_users.php', { method:'POST', body:form })
        .then(function(r){
            if (!r.ok) { console.error('HTTP error fetching user delete requests:', r.status, r.statusText); }
            return r.text();
        })
        .then(function(text){
            var d;
            try { d = JSON.parse(text); } catch(e) {
                console.error('Non-JSON response from db_users.php (getDeleteRequests):', text);
                document.getElementById('user-tbody').innerHTML = '<tr><td colspan="8" style="padding:40px;text-align:center;color:#dc2626;">Server error loading requests. Check console.</td></tr>';
                return;
            }
            if (d.status !== 'success') {
                console.error('getDeleteRequests error:', d.message);
                document.getElementById('user-tbody').innerHTML = '<tr><td colspan="8" style="padding:40px;text-align:center;color:#dc2626;">'+esc(d.message||'Unknown error')+'</td></tr>';
                return;
            }
            allUserReqs = d.requests || [];
            userPage = 1;
            usersLoaded = true;
            applyUserFilters();
        }).catch(function(e){ console.error('Fetch error (user delete requests):', e); });
}

function applyUserFilters() {
    var q = (document.getElementById('userSearch').value || '').toLowerCase().trim();
    var from = document.getElementById('userDateFrom').value;
    var to   = document.getElementById('userDateTo').value;
    var filtered = allUserReqs.filter(function(r) {
        var matchQ = !q || [r.target_full_name, r.first_name, r.last_name, r.target_username, r.admin_username, r.reason, r.target_user_id]
            .join(' ').toLowerCase().indexOf(q) > -1;
        var matchDate = true;
        if (r.created_at) {
            var d = r.created_at.substring(0, 10);
            if (from && d < from) matchDate = false;
            if (to   && d > to)   matchDate = false;
        }
        return matchQ && matchDate;
    });
    userPage = 1;
    renderUserPage(filtered);
}

function renderUserPage(filtered) {
    var total      = filtered.length;
    buildDelReqLimitOptions(total);
    var lim        = pageLimit === Infinity ? (total || 1) : pageLimit;
    var totalPages = Math.max(1, Math.ceil(total / lim));
    if (userPage > totalPages) userPage = totalPages;
    var start = (userPage - 1) * lim;
    var slice = filtered.slice(start, start + lim);
    var tbody = document.getElementById('user-tbody');
    document.getElementById('user-page-info').textContent = total === 0
        ? 'No records found'
        : 'Showing '+(start+1)+'–'+Math.min(start+lim,total)+' of '+total;

    if (!slice.length) {
        tbody.innerHTML = '        <tr><td colspan="8" style="padding:40px;text-align:center;color:#6b7280;">No user deletion requests found.</td></tr>';
        renderPager('user-page-list', totalPages, userPage, function(p){ userPage=p; renderUserPage(filtered); });
        return;
    }
    var roleColor   = { super_admin:'background:#fef3c7;color:#92400e;', admin:'background:#dbeafe;color:#1e40af;', user:'background:#f3f4f6;color:#374151;' };
    var statusColor = { pending:'background:#fef9c3;color:#854d0e;', approved:'background:#dcfce7;color:#166534;', rejected:'background:#fee2e2;color:#991b1b;' };
    var html = '';
    slice.forEach(function(r) {
        var date       = new Date(r.created_at).toLocaleDateString('en-PH',{year:'numeric',month:'short',day:'numeric'});
        var targetName = r.target_full_name || ((r.first_name||'')+' '+(r.last_name||'')).trim() || r.target_username || r.target_user_id;
        var tRole      = r.target_role || 'user';
        var roleLabel  = tRole === 'super_admin' ? 'Super Admin' : (tRole === 'admin' ? 'Admin' : 'Member');
        var sStyle     = statusColor[r.status] || statusColor.pending;
        var sLabel     = r.status.charAt(0).toUpperCase() + r.status.slice(1);
        var isPending  = r.status === 'pending';
        html += '<tr style="border-bottom:1px solid #e5e7eb;">'
            +'<td style="padding:12px 16px;"><div style="font-weight:600;color:#111827;font-size:13px;">'+esc(targetName)+'</div>'
            +'<div style="color:#9ca3af;font-size:11px;">@'+esc(r.target_username||'-')+' &bull; ID: '+esc(r.target_user_id)+'</div></td>'
            +'<td style="padding:12px 16px;"><span style="'+(roleColor[tRole]||roleColor.user)+'padding:3px 8px;border-radius:4px;font-size:11px;font-weight:600;">'+esc(roleLabel)+'</span></td>'
            +'<td style="padding:12px 16px;font-size:13px;color:#374151;">'+esc(r.admin_username)+'</td>'
            +'<td style="padding:12px 16px;max-width:200px;"><div style="font-size:12px;color:#374151;padding:6px 10px;word-break:break-word;">'+esc(r.reason)+'</div></td>'
            +'<td style="padding:12px 16px;font-size:12px;color:#6b7280;">'+date+'</td>'
            +'<td style="padding:12px 16px;"><span style="'+sStyle+'padding:3px 8px;border-radius:4px;font-size:11px;font-weight:600;">'+sLabel+'</span></td>'
            +'<td style="padding:12px 16px;font-size:12px;">'+(r.attachment_id
                ? '<a href="../../db/db_users.php?download_deletion_attachment='+encodeURIComponent(r.attachment_id)+'" target="_blank" rel="noopener" style="color:#7f1d1d;text-decoration:underline;">'+esc(r.attachment_name||'Download file')+'</a>'
                : '<span style="color:#9ca3af;">-</span>')+'</td>'
            +'<td style="padding:12px 16px;text-align:center;">'
            +(isPending
                ? '<details class="user-action-menu">'
                +   '<summary class="user-action-toggle" aria-label="Actions" title="Actions"></summary>'
                +   '<div class="user-action-list">'
                +     '<button class="is-active" data-action="approve" data-id="'+r.id+'" data-name="'+esc(targetName)+'" data-section="users">Approve</button>'
                +     '<button class="is-danger" data-action="reject" data-id="'+r.id+'" data-name="'+esc(targetName)+'" data-section="users">Reject</button>'
                +   '</div></details>'
                : '<span style="font-size:12px;color:#9ca3af;">Reviewed by '+esc(r.reviewed_by||'-')+'</span>')
            +'</td></tr>';
    });
    tbody.innerHTML = html;
    renderPager('user-page-list', totalPages, userPage, function(p){ userPage=p; renderUserPage(filtered); });
}
</script>
<script>
/* ═══════════════════════════════════════════════════════════
   CLASS REQUESTS
════════════════════════════════════════════════════════════ */
var allClassReqs  = [];
var classPage     = 1;
var classesLoaded = false;

function fetchClassRequests() {
    var filter = document.getElementById('classStatusFilter').value;
    fetch('../../db/db_classes.php?action=getDeleteRequests&filter=' + encodeURIComponent(filter))
        .then(function(r){ return r.text(); })
        .then(function(text){
            var d;
            try { d = JSON.parse(text); } catch(e) {
                console.error('Non-JSON response from db_classes.php (getDeleteRequests):', text); return;
            }
            if (d.status !== 'success') { console.error('getDeleteRequests (classes) error:', d.message); return; }
            allClassReqs = d.requests || [];
            classPage = 1;
            classesLoaded = true;
            applyClassFilters();
        }).catch(function(e){ console.error('Fetch error (class delete requests):', e); });
}

function applyClassFilters() {
    var q = (document.getElementById('classSearch').value || '').toLowerCase().trim();
    var from = document.getElementById('classDateFrom').value;
    var to   = document.getElementById('classDateTo').value;
    var filtered = allClassReqs.filter(function(r) {
        var matchQ = !q || [String(r.class_id||''), r.class_name, r.coach_name, r.admin_username, r.reason].join(' ').toLowerCase().indexOf(q) > -1;
        var matchDate = true;
        if (r.created_at) {
            var d = r.created_at.substring(0, 10);
            if (from && d < from) matchDate = false;
            if (to   && d > to)   matchDate = false;
        }
        return matchQ && matchDate;
    });
    classPage = 1;
    renderClassPage(filtered);
}

function renderClassPage(filtered) {
    var total      = filtered.length;
    buildDelReqLimitOptions(total);
    var lim        = pageLimit === Infinity ? (total || 1) : pageLimit;
    var totalPages = Math.max(1, Math.ceil(total / lim));
    if (classPage > totalPages) classPage = totalPages;
    var start = (classPage - 1) * lim;
    var slice = filtered.slice(start, start + lim);
    var tbody = document.getElementById('class-tbody');
    document.getElementById('class-page-info').textContent = total === 0
        ? 'No records found'
        : 'Showing '+(start+1)+'–'+Math.min(start+lim,total)+' of '+total;

    if (!slice.length) {
        tbody.innerHTML = '<tr><td colspan="8" style="padding:40px;text-align:center;color:#6b7280;">No class deletion requests found.</td></tr>';
        renderPager('class-page-list', totalPages, classPage, function(p){ classPage=p; renderClassPage(filtered); });
        return;
    }
    var statusColor = { pending:'background:#fef9c3;color:#854d0e;', approved:'background:#dcfce7;color:#166534;', rejected:'background:#fee2e2;color:#991b1b;' };
    var html = '';
    slice.forEach(function(r) {
        var date      = new Date(r.created_at).toLocaleDateString('en-PH',{year:'numeric',month:'short',day:'numeric'});
        var sStyle    = statusColor[r.status] || statusColor.pending;
        var sLabel    = r.status.charAt(0).toUpperCase() + r.status.slice(1);
        var isPending = r.status === 'pending';
        var time      = r.schedule_time ? r.schedule_time.substring(0,5) : '-';
        html += '<tr style="border-bottom:1px solid #e5e7eb;">'
            +'<td style="padding:12px 16px;font-weight:600;color:#111827;font-size:13px;">'+esc(r.class_name||'-')+'</td>'
            +'<td style="padding:12px 16px;font-size:13px;color:#374151;">'+esc(r.coach_name||'-')+'</td>'
            +'<td style="padding:12px 16px;font-size:12px;color:#6b7280;">'+esc((r.schedule_day||'-')+' '+time)+'</td>'
            +'<td style="padding:12px 16px;font-size:13px;color:#374151;">'+esc(r.admin_username)+'</td>'
            +'<td style="padding:12px 16px;max-width:200px;"><div style="font-size:12px;color:#374151;padding:6px 10px;word-break:break-word;">'+esc(r.reason)+'</div></td>'
            +'<td style="padding:12px 16px;font-size:12px;color:#6b7280;">'+date+'</td>'
            +'<td style="padding:12px 16px;"><span style="'+sStyle+'padding:3px 8px;border-radius:4px;font-size:11px;font-weight:600;">'+sLabel+'</span></td>'
            +'<td style="padding:12px 16px;text-align:center;">'
            +(isPending
                ? '<details class="user-action-menu">'
                +   '<summary class="user-action-toggle" aria-label="Actions" title="Actions"></summary>'
                +   '<div class="user-action-list">'
                +     '<button class="is-active" data-action="approve" data-id="'+r.id+'" data-name="'+esc(r.class_name||'this class')+'" data-section="classes">Approve</button>'
                +     '<button class="is-danger" data-action="reject" data-id="'+r.id+'" data-name="'+esc(r.class_name||'this class')+'" data-section="classes">Reject</button>'
                +   '</div></details>'
                : '<span style="font-size:12px;color:#9ca3af;">Reviewed by '+esc(r.reviewed_by||'-')+'</span>')
            +'</td></tr>';
    });
    tbody.innerHTML = html;
    renderPager('class-page-list', totalPages, classPage, function(p){ classPage=p; renderClassPage(filtered); });
}
</script>
<script>
/* ═══════════════════════════════════════════════════════════
   PAYMENT REQUESTS
════════════════════════════════════════════════════════════ */
var allPayReqs    = [];
var payPage       = 1;
var paymentsLoaded = false;

function fetchPayRequests() {
    var filter = document.getElementById('payStatusFilter').value;
    fetch('../../db/db_payments.php?action=getDeleteRequests&filter=' + encodeURIComponent(filter))
        .then(function(r){ return r.text(); })
        .then(function(text){
            var d;
            try { d = JSON.parse(text); } catch(e) {
                console.error('Non-JSON response from db_payments.php (getDeleteRequests):', text); return;
            }
            if (d.status !== 'success') { console.error('getDeleteRequests (payments) error:', d.message); return; }
            allPayReqs = d.requests || [];
            payPage = 1;
            paymentsLoaded = true;
            applyPayFilters();
        }).catch(function(e){ console.error('Fetch error (payment delete requests):', e); });
}

function applyPayFilters() {
    var q = (document.getElementById('paySearch').value || '').toLowerCase().trim();
    var from = document.getElementById('payDateFrom').value;
    var to   = document.getElementById('payDateTo').value;
    var filtered = allPayReqs.filter(function(r) {
        var matchQ = !q || [String(r.payment_id||''), r.member_name, r.member_username, r.plan_name, r.admin_username, r.reason].join(' ').toLowerCase().indexOf(q) > -1;
        var matchDate = true;
        if (r.created_at) {
            var d = r.created_at.substring(0, 10);
            if (from && d < from) matchDate = false;
            if (to   && d > to)   matchDate = false;
        }
        return matchQ && matchDate;
    });
    payPage = 1;
    renderPayPage(filtered);
}

function renderPayPage(filtered) {
    var total      = filtered.length;
    buildDelReqLimitOptions(total);
    var lim        = pageLimit === Infinity ? (total || 1) : pageLimit;
    var totalPages = Math.max(1, Math.ceil(total / lim));
    if (payPage > totalPages) payPage = totalPages;
    var start = (payPage - 1) * lim;
    var slice = filtered.slice(start, start + lim);
    var tbody = document.getElementById('pay-tbody');
    document.getElementById('pay-page-info').textContent = total === 0
        ? 'No records found'
        : 'Showing '+(start+1)+'–'+Math.min(start+lim,total)+' of '+total;

    if (!slice.length) {
        tbody.innerHTML = '<tr><td colspan="8" style="padding:40px;text-align:center;color:#6b7280;">No payment deletion requests found.</td></tr>';
        renderPager('pay-page-list', totalPages, payPage, function(p){ payPage=p; renderPayPage(filtered); });
        return;
    }
    var statusColor = { pending:'background:#fef9c3;color:#854d0e;', approved:'background:#dcfce7;color:#166534;', rejected:'background:#fee2e2;color:#991b1b;' };
    var html = '';
    slice.forEach(function(r) {
        var date      = new Date(r.created_at).toLocaleDateString('en-PH',{year:'numeric',month:'short',day:'numeric'});
        var sStyle    = statusColor[r.status] || statusColor.pending;
        var sLabel    = r.status.charAt(0).toUpperCase() + r.status.slice(1);
        var isPending = r.status === 'pending';
        var amount    = r.amount ? '₱'+parseFloat(r.amount).toFixed(2) : '-';
        var memberName = (r.member_name||'').trim() || r.member_username || r.payment_label || '-';
        html += '<tr style="border-bottom:1px solid #e5e7eb;">'
            +'<td style="padding:12px 16px;"><div style="font-weight:600;color:#111827;font-size:13px;">'+esc(memberName)+'</div>'
            +'<div style="color:#9ca3af;font-size:11px;">@'+esc(r.member_username||'-')+'</div></td>'
            +'<td style="padding:12px 16px;font-size:13px;color:#374151;">'+esc(r.plan_name||'-')+'</td>'
            +'<td style="padding:12px 16px;font-size:13px;color:#111827;font-weight:600;">'+amount+'</td>'
            +'<td style="padding:12px 16px;font-size:13px;color:#374151;">'+esc(r.admin_username)+'</td>'
            +'<td style="padding:12px 16px;max-width:200px;"><div style="font-size:12px;color:#374151;padding:6px 10px;word-break:break-word;">'+esc(r.reason)+'</div></td>'
            +'<td style="padding:12px 16px;font-size:12px;color:#6b7280;">'+date+'</td>'
            +'<td style="padding:12px 16px;"><span style="'+sStyle+'padding:3px 8px;border-radius:4px;font-size:11px;font-weight:600;">'+sLabel+'</span></td>'
            +'<td style="padding:12px 16px;text-align:center;">'
            +(isPending
                ? '<details class="user-action-menu">'
                +   '<summary class="user-action-toggle" aria-label="Actions" title="Actions"></summary>'
                +   '<div class="user-action-list">'
                +     '<button class="is-active" data-action="approve" data-id="'+r.id+'" data-name="'+esc(memberName+' – '+r.plan_name)+'" data-section="payments">Approve</button>'
                +     '<button class="is-danger" data-action="reject" data-id="'+r.id+'" data-name="'+esc(memberName+' – '+r.plan_name)+'" data-section="payments">Reject</button>'
                +   '</div></details>'
                : '<span style="font-size:12px;color:#9ca3af;">Reviewed by '+esc(r.reviewed_by||'-')+'</span>')
            +'</td></tr>';
    });
    tbody.innerHTML = html;
    renderPager('pay-page-list', totalPages, payPage, function(p){ payPage=p; renderPayPage(filtered); });
}
</script>
<script>
/* ═══════════════════════════════════════════════════════════
   SHARED: REVIEW MODAL + EXECUTE
════════════════════════════════════════════════════════════ */
function openReviewModal(reqId, type, label, section) {
    pendingReqId   = reqId;
    pendingReqType = type;
    pendingSection = section;
    pendingReqLabel = label;
    var isApprove  = type === 'approve';
    var sectionLabel = section === 'users' ? 'User' : (section === 'classes' ? 'Class' : 'Payment');
    document.getElementById('reviewModalTitle').textContent = isApprove ? 'Approve Deletion' : 'Reject Deletion';
    document.getElementById('reviewModalMsg').textContent   = isApprove
        ? 'Approving will permanently delete "' + label + '". This cannot be undone.'
        : 'Reject this deletion request for "' + label + '"? The ' + sectionLabel.toLowerCase() + ' will remain in active records.';
    var btn = document.getElementById('reviewConfirmBtn');
    btn.style.background = isApprove ? '#059669' : '#dc2626';
    btn.textContent      = isApprove ? 'Yes, Approve' : 'Yes, Reject';
    btn.onclick          = executeReview;
    document.getElementById('reviewReason').value = '';
    clearRequiredFieldValidation('reviewReason', 'reviewReasonError');
    var evidenceWrap = document.getElementById('reviewEvidenceWrap');
    var evidenceInput = document.getElementById('reviewEvidence');
    var evidenceError = document.getElementById('reviewEvidenceError');
    if (evidenceWrap) evidenceWrap.style.display = section === 'users' && isApprove ? 'block' : 'none';
    if (evidenceInput) evidenceInput.value = '';
    if (evidenceError) evidenceError.textContent = '';
    document.getElementById('reviewModal').style.display = 'flex';
}

function closeReviewModal() {
    document.getElementById('reviewModal').style.display = 'none';
    pendingReqId = null; pendingReqType = null; pendingSection = null; pendingReqLabel = '';
}

function executeReview() {
    if (!pendingReqId || !pendingReqType || !pendingSection) return;
    var isApprove = pendingReqType === 'approve';
    var section   = pendingSection;
    var reqId     = pendingReqId;
    var label     = pendingReqLabel;
    if (!validateRequiredTextField('reviewReason', 'reviewReasonError')) return;
    var reason    = document.getElementById('reviewReason').value.trim();
    var evidenceInput = document.getElementById('reviewEvidence');
    var evidenceError = document.getElementById('reviewEvidenceError');
    if (section === 'users' && isApprove && (!evidenceInput || !evidenceInput.files.length)) {
        if (evidenceError) evidenceError.textContent = 'Attach a supporting file before approving deletion.';
        if (evidenceInput) evidenceInput.focus();
        return;
    }
    if (evidenceError) evidenceError.textContent = '';
    var deletionEvidence = section === 'users' && isApprove ? evidenceInput.files[0] : null;
    var sectionLabel = section === 'users' ? 'user' : (section === 'classes' ? 'class' : 'payment');
    var message = isApprove
        ? 'Permanently delete "' + label + '" after approval? This cannot be undone.'
        : 'Reject the deletion request for "' + label + '"? The ' + sectionLabel + ' will remain.';

    confirmSensitiveAction(message, isApprove ? 'Approve & Delete' : 'Reject Request', function(actorPassword) {
        closeReviewModal();
        return submitReviewAction(reqId, isApprove, section, reason, actorPassword, deletionEvidence);
    });
}

function submitReviewAction(reqId, isApprove, section, reason, actorPassword, deletionEvidence) {
    if (section === 'users') {
        var form = new FormData();
        form.append('action', isApprove ? 'approveDeleteRequest' : 'rejectDeleteRequest');
        form.append('req_id', reqId);
        form.append('review_reason', reason);
        form.append('actor_password', actorPassword);
        if (deletionEvidence) form.append('deletion_attachment', deletionEvidence);
        return fetch('../../db/db_users.php', { method:'POST', body:form })
            .then(function(r){ return r.json(); })
            .then(function(d){
                if (d.status==='success') { showToast(d.message||'Done.','success'); usersLoaded=false; fetchUserRequests(); }
                return d;
            });
    } else if (section === 'classes') {
        return fetch('../../db/db_classes.php?action='+(isApprove?'approveDeleteRequest':'rejectDeleteRequest'), {
            method: 'POST',
            headers: {'Content-Type':'application/json'},
            body: JSON.stringify({ req_id: reqId, review_reason: reason, actor_password: actorPassword })
        }).then(function(r){ return r.json(); })
          .then(function(d){
            if (d.status==='success') { showToast(d.message||'Done.','success'); classesLoaded=false; fetchClassRequests(); }
            return d;
        });
    } else if (section === 'payments') {
        return fetch('../../db/db_payments.php?action='+(isApprove?'approveDeleteRequest':'rejectDeleteRequest'), {
            method: 'POST',
            headers: {'Content-Type':'application/json'},
            body: JSON.stringify({ req_id: reqId, review_reason: reason, actor_password: actorPassword })
        }).then(function(r){ return r.json(); })
          .then(function(d){
            if (d.status==='success') { showToast(d.message||'Done.','success'); paymentsLoaded=false; fetchPayRequests(); }
            return d;
        });
    }
}

/* ═══════════════════════════════════════════════════════════
   SHARED: PAGINATION RENDERER
════════════════════════════════════════════════════════════ */
// Map listId → go-to-page callback so onclick can look it up by name
var _pagerCallbacks = {};

function renderPager(listId, totalPages, currentPage, goFn) {
    _pagerCallbacks[listId] = goFn;
    var list   = document.getElementById(listId);
    var btn    = 'display:flex;align-items:center;justify-content:center;min-width:32px;height:32px;padding:0 6px;background:#fff;color:#374151;border:1px solid #d1d5db;font-size:13px;font-weight:500;text-decoration:none;cursor:pointer;';
    var active = 'display:flex;align-items:center;justify-content:center;min-width:32px;height:32px;padding:0 6px;background:#fff;color:#7f1d1d;border:1px solid #d1d5db;font-size:13px;font-weight:700;text-decoration:none;cursor:pointer;';
    var disBtn = 'display:flex;align-items:center;justify-content:center;min-width:32px;height:32px;padding:0 6px;background:#fff;color:#d1d5db;border:1px solid #e5e7eb;font-size:13px;cursor:default;pointer-events:none;text-decoration:none;';
    var svgL   = '<svg width="14" height="14" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="m15 19-7-7 7-7"/></svg>';
    var svgR   = '<svg width="14" height="14" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="m9 5 7 7-7 7"/></svg>';
    if (totalPages < 1) { list.innerHTML = ''; return; }
    var cid = JSON.stringify(listId);
    var html = '';
    html += '<li><a href="#" onclick="event.preventDefault();_pagerGo('+cid+','+(currentPage-1)+')" style="'+(currentPage===1?disBtn:btn)+'border-radius:6px 0 0 6px;">'+svgL+'</a></li>';
    for (var i=1;i<=totalPages;i++) {
        html += '<li><a href="#" onclick="event.preventDefault();_pagerGo('+cid+','+i+')" style="'+(i===currentPage?active:btn)+'"'+(i===currentPage?' aria-current="page"':'')+'>'+i+'</a></li>';
    }
    html += '<li><a href="#" onclick="event.preventDefault();_pagerGo('+cid+','+(currentPage+1)+')" style="'+(currentPage===totalPages?disBtn:btn)+'border-radius:0 6px 6px 0;">'+svgR+'</a></li>';
    list.innerHTML = html;
}

function _pagerGo(listId, page) {
    var fn = _pagerCallbacks[listId];
    if (fn) fn(page);
}

/* ═══════════════════════════════════════════════════════════
   HELPERS
════════════════════════════════════════════════════════════ */
// Delegated click handler for del_req action menu buttons
document.addEventListener('click', function(e) {
    if (activeUserActionMenu && activeUserActionMenu.menu.contains(e.target)) {
        var btn = e.target.closest('button[data-action]');
        if (btn) {
            var act     = btn.getAttribute('data-action');
            var id      = btn.getAttribute('data-id');
            var name    = btn.getAttribute('data-name');
            var section = btn.getAttribute('data-section');
            if (act === 'approve' || act === 'reject') openReviewModal(id, act, name, section);
            window.setTimeout(closeUserActionMenu, 0);
        }
    }
});

function esc(str) {
    return String(str == null ? '' : str)
        .replace(/&/g,'&amp;').replace(/</g,'&lt;').replace(/>/g,'&gt;')
        .replace(/"/g,'&quot;').replace(/'/g,'&#39;');
}

function showToast(msg, type) {
    showSystemMessage(msg, type);
}

document.addEventListener('DOMContentLoaded', function() {
    fetchUserRequests();
});
</script>
</body>
</html>
