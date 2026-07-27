<?php
session_start();
require_once __DIR__ . '/../../db/roles.php';
requireMinRole('admin');
header('Cache-Control: no-cache, no-store, must-revalidate');
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="icon" href="../../../images/logo/logo.png">
    <link rel="stylesheet" href="../../../css/tailwind.min.css?v=<?php echo time(); ?>">
    <link rel="stylesheet" href="../../../css/dashboard.css?v=<?php echo time(); ?>">
    <title>Payment Management</title>
    <style>
        .modal-backdrop { display:none; position:fixed; inset:0; background:rgba(0,0,0,.5); z-index:9998; align-items:center; justify-content:center; }
        .modal-backdrop.open { display:flex; }
        .modal-box { background:#fff; border-radius:14px; padding:28px; width:90%; max-width:480px; position:relative; box-shadow:0 20px 60px rgba(0,0,0,.25); max-height:90vh; overflow-y:auto; }
        .form-label { font-size:12px; font-weight:600; color:#374151; margin-bottom:4px; display:block; }
        .form-input { width:100%; padding:8px 12px; border:1px solid #d1d5db; border-radius:8px; font-size:13px; color:#111827; outline:none; box-sizing:border-box; }
        .form-input:focus { border-color:#7f1d1d; box-shadow:0 0 0 2px rgba(127,29,29,.15); }
        .btn-primary { padding:9px 20px; background:#7f1d1d; color:#fff; border:none; border-radius:8px; font-size:13px; font-weight:600; cursor:pointer; }
        .btn-primary:hover { background:#991b1b; }
        .btn-ghost { padding:9px 20px; background:#f3f4f6; color:#374151; border:none; border-radius:8px; font-size:13px; font-weight:600; cursor:pointer; }
        .action-btn { padding:4px 10px; border-radius:6px; font-size:12px; font-weight:600; cursor:pointer; border:1px solid; }
    </style>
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
            <?php require_once __DIR__ . '/../../components/navbar/nav_dash.php'; ?>
        </aside>
        <main id="main-content">
            <!-- Header + Filters + Add Button -->
            <div style="margin-bottom:20px;">
                <div style="margin-bottom:12px;">
                    <h2 style="font-size:24px;font-weight:700;margin-bottom:2px;">Payment Management</h2>
                    <p style="color:#6b7280;font-size:13px;">Add and manage member payment records.</p>
                </div>
                <div style="display:flex;align-items:center;gap:8px;flex-wrap:nowrap;">
                    <button class="btn-primary" onclick="openAdd()" style="white-space:nowrap;">+ Add Payment</button>
                    <input id="search" type="text" placeholder="Search member..." oninput="applyFilters()" style="padding:6px 12px;border:1px solid #000;border-radius:8px;font-size:13px;outline:none;flex:1;min-width:0;">
                    <select id="filter-status" onchange="applyFilters()" style="padding:6px 10px;border:1px solid #000;border-radius:8px;font-size:13px;outline:none;white-space:nowrap;">
                        <option value="">All Status</option>
                        <option value="paid">Paid</option>
                        <option value="unpaid">Unpaid</option>
                        <option value="overdue">Overdue</option>
                    </select>
                    <select id="filter-plan" onchange="applyFilters()" style="padding:6px 10px;border:1px solid #000;border-radius:8px;font-size:13px;outline:none;white-space:nowrap;">
                        <option value="">All Plans</option>
                    </select>
                </div>
            </div>

            <!-- Table -->
            <div style="background:#fff;border-radius:12px;border:1px solid #e5e7eb;overflow:hidden;">
                <div style="padding:14px 20px;border-bottom:1px solid #e5e7eb;display:flex;align-items:center;justify-content:space-between;">
                    <span style="font-size:14px;font-weight:700;color:#111827;">All Payment Records</span>
                    <span style="font-size:12px;color:#6b7280;">Rows per page: 5</span>
                </div>
                <div style="overflow-x:auto;">
                    <table style="width:100%;border-collapse:collapse;font-size:13px;">
                        <thead>
                            <tr style="background:#f9fafb;border-bottom:1px solid #e5e7eb;">
                                <th style="padding:11px 16px;text-align:left;color:#6b7280;font-size:11px;text-transform:uppercase;">#</th>
                                <th style="padding:11px 16px;text-align:left;color:#6b7280;font-size:11px;text-transform:uppercase;">Member</th>
                                <th style="padding:11px 16px;text-align:left;color:#6b7280;font-size:11px;text-transform:uppercase;">Plan</th>
                                <th style="padding:11px 16px;text-align:left;color:#6b7280;font-size:11px;text-transform:uppercase;">Amount</th>
                                <th style="padding:11px 16px;text-align:left;color:#6b7280;font-size:11px;text-transform:uppercase;">Due Date</th>
                                <th style="padding:11px 16px;text-align:left;color:#6b7280;font-size:11px;text-transform:uppercase;">Paid On</th>
                                <th style="padding:11px 16px;text-align:center;color:#6b7280;font-size:11px;text-transform:uppercase;">Status</th>
                                <th style="padding:11px 16px;text-align:center;color:#6b7280;font-size:11px;text-transform:uppercase;">Actions</th>
                            </tr>
                        </thead>
                        <tbody id="pay-tbody">
                            <tr><td colspan="8" style="padding:40px;text-align:center;color:#9ca3af;">Loading...</td></tr>
                        </tbody>
                    </table>
                </div>
                <!-- Pagination -->
                <div style="padding:14px 20px;border-top:1px solid #e5e7eb;display:flex;align-items:center;justify-content:space-between;flex-wrap:wrap;gap:8px;">
                    <span id="pay-page-info" style="color:#6b7280;font-size:12px;"></span>
                    <div style="display:flex;align-items:center;gap:8px;">
                        <nav><ul id="pay-page-list" style="display:flex;gap:4px;list-style:none;margin:0;padding:0;"></ul></nav>
                    </div>
                </div>
            </div>

            <?php require_once __DIR__ . '/../../components/footer/footer.php'; ?>
        </main>
    </div>
</div>

<!-- Add/Edit Modal -->
<div id="form-modal" style="display:none;position:fixed;inset:0;z-index:9999;background:rgba(0,0,0,0.5);backdrop-filter:blur(4px);align-items:center;justify-content:center;">
    <div style="background:#e5e7eb;border-radius:12px;width:90%;max-width:500px;padding:0;border:2px solid #7f1d1d;box-shadow:0 20px 60px rgba(0,0,0,.2);overflow:hidden;">
        <div style="background:#7f1d1d;padding:10px 16px;display:flex;align-items:center;justify-content:space-between;">
            <span id="modal-title" style="color:#fff;font-weight:700;font-size:15px;text-transform:uppercase;letter-spacing:.05em;"></span>
            <button onclick="closeModal('form-modal')" style="background:none;border:none;cursor:pointer;color:#fff;font-size:22px;line-height:1;">&times;</button>
        </div>
        <div style="padding:20px;">
        <input type="hidden" id="f-id">
        <div style="display:grid;grid-template-columns:1fr 1fr;gap:12px;">
            <div style="grid-column:1/-1;">
                <label class="form-label">Member</label>
                <select class="form-input" id="f-member"></select>
            </div>
            <div>
                <label class="form-label">Plan Name</label>
                <input class="form-input" id="f-plan" placeholder="e.g. Monthly, Annual">
            </div>
            <div>
                <label class="form-label">Amount (₱)</label>
                <input class="form-input" id="f-amount" type="number" min="0" step="0.01" placeholder="0.00">
            </div>
            <div>
                <label class="form-label">Due Date</label>
                <input class="form-input" id="f-due" type="date">
            </div>
            <div>
                <label class="form-label">Status</label>
                <select class="form-input" id="f-status" onchange="togglePaidAt()">
                    <option value="unpaid">Unpaid</option>
                    <option value="paid">Paid</option>
                    <option value="overdue">Overdue</option>
                </select>
            </div>
            <div id="paid-at-row" style="grid-column:1/-1;display:none;">
                <label class="form-label">Paid On</label>
                <input class="form-input" id="f-paid-at" type="datetime-local">
            </div>
        </div>
        <div style="display:flex;gap:10px;justify-content:flex-end;">
            <button onclick="closeModal('form-modal')" style="padding:10px 16px;background:#f3f4f6;color:#374151;border:1px solid #d1d5db;border-radius:8px;font-size:13px;font-weight:600;cursor:pointer;">Cancel</button>
            <button onclick="submitForm()" style="padding:10px 16px;background:#7f1d1d;color:#fff;border:none;border-radius:8px;font-size:13px;font-weight:700;cursor:pointer;">Save</button>
        </div>
        </div>
    </div>
</div>

<!-- View Modal -->
<div id="view-modal" style="display:none;position:fixed;inset:0;z-index:9999;background:rgba(0,0,0,0.5);backdrop-filter:blur(4px);align-items:center;justify-content:center;">
    <div style="background:#e5e7eb;border-radius:12px;width:90%;max-width:420px;padding:0;border:2px solid #7f1d1d;box-shadow:0 20px 60px rgba(0,0,0,.2);overflow:hidden;">
        <div style="background:#7f1d1d;padding:10px 16px;display:flex;align-items:center;justify-content:space-between;">
            <span style="color:#fff;font-weight:700;font-size:15px;text-transform:uppercase;letter-spacing:.05em;">Payment Detail</span>
            <button onclick="closeModal('view-modal')" style="background:none;border:none;cursor:pointer;color:#fff;font-size:22px;line-height:1;">&times;</button>
        </div>
        <div style="padding:20px;">
            <div id="view-body" style="display:grid;gap:8px;font-size:13px;color:#374151;"></div>
        </div>
    </div>
</div>

<!-- Delete Modal -->
<div id="del-modal" style="display:none;position:fixed;inset:0;z-index:9999;background:rgba(0,0,0,0.5);backdrop-filter:blur(4px);align-items:center;justify-content:center;">
    <div style="background:#e5e7eb;border-radius:12px;width:90%;max-width:380px;padding:0;border:2px solid #7f1d1d;box-shadow:0 20px 60px rgba(0,0,0,.2);overflow:hidden;">
        <div style="background:#7f1d1d;padding:10px 16px;display:flex;align-items:center;justify-content:space-between;">
            <span style="color:#fff;font-weight:700;font-size:15px;text-transform:uppercase;letter-spacing:.05em;">Delete Record</span>
            <button onclick="closeModal('del-modal')" style="background:none;border:none;cursor:pointer;color:#fff;font-size:22px;line-height:1;">&times;</button>
        </div>
        <div style="padding:24px 20px;text-align:center;">
            <div style="width:60px;height:60px;border-radius:50%;background:#fee2e2;border:2px solid #dc2626;display:flex;align-items:center;justify-content:center;margin:0 auto 16px;">
                <svg width="28" height="28" fill="none" stroke="#dc2626" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                </svg>
            </div>
            <h3 style="font-size:17px;font-weight:700;color:#111827;margin-bottom:8px;">Delete Record?</h3>
            <p id="del-msg" style="font-size:13px;color:#6b7280;margin-bottom:24px;"></p>
            <div style="display:flex;gap:12px;">
                <button onclick="closeModal('del-modal')" style="flex:1;padding:10px;background:#f3f4f6;color:#374151;border:1px solid #d1d5db;border-radius:8px;font-size:13px;font-weight:600;cursor:pointer;">Cancel</button>
                <button onclick="confirmDelete()" style="flex:1;padding:10px;background:#dc2626;color:#fff;border:none;border-radius:8px;font-size:13px;font-weight:700;cursor:pointer;">Yes, Delete</button>
            </div>
        </div>
    </div>
</div>

<div id="toast" style="display:none;position:fixed;bottom:24px;right:24px;z-index:9999;padding:12px 20px;border-radius:8px;font-size:13px;font-weight:600;color:#fff;"></div>

<script src="../../../js/dashboard.js?v=<?php echo time(); ?>"></script>
<script>
var allPayments = [];
var deleteId    = null;
var editMode    = false;
var members     = [];
var payPage     = 1;
var payLimit    = 5;
var filteredPayments = [];

var STATUS_COLORS = {
    paid:    { bg:'#dcfce7', text:'#15803d' },
    unpaid:  { bg:'#fef9c3', text:'#a16207' },
    overdue: { bg:'#fef2f2', text:'#dc2626' }
};

function fmtDate(d) { return d ? new Date(d).toLocaleDateString('en-US',{month:'short',day:'numeric',year:'numeric'}) : '-'; }
function fmtDateTime(d) { return d ? new Date(d).toLocaleString('en-US',{month:'short',day:'numeric',year:'numeric',hour:'numeric',minute:'2-digit'}) : '-'; }

function load() {
    fetch('../../db/db_payments.php?action=list')
        .then(function(r){ return r.json(); })
        .then(function(d){
            if (d.status !== 'success') return;
            allPayments = d.payments;
            populatePlanFilter(allPayments);
            applyFilters();
            updateStats(allPayments);
        });
}

function populatePlanFilter(list) {
    var plans = [];
    list.forEach(function(p){ if (p.plan_name && plans.indexOf(p.plan_name) === -1) plans.push(p.plan_name); });
    plans.sort();
    var sel = document.getElementById('filter-plan');
    var current = sel.value;
    sel.innerHTML = '<option value="">All Plans</option>' +
        plans.map(function(pl){ return '<option value="' + esc(pl) + '">' + esc(pl) + '</option>'; }).join('');
    if (current) sel.value = current;
}

function loadMembers(cb) {
    if (members.length) { cb(); return; }
    fetch('../../db/db_payments.php?action=members')
        .then(function(r){ return r.json(); })
        .then(function(d){
            members = d.members || [];
            var sel = document.getElementById('f-member');
            sel.innerHTML = members.map(function(m){
                var name = (m.full_name.trim() || m.username);
                return '<option value="' + esc(m.id) + '">' + esc(name) + ' (@' + esc(m.username) + ')</option>';
            }).join('');
            cb();
        });
}

function updateStats(list) {
    var paid = 0, unpaid = 0, overdue = 0;
    list.forEach(function(p){ if(p.status==='paid') paid++; else if(p.status==='overdue') overdue++; else unpaid++; });
    document.getElementById('stat-total').textContent   = list.length;
    document.getElementById('stat-paid').textContent    = paid;
    document.getElementById('stat-unpaid').textContent  = unpaid;
    document.getElementById('stat-overdue').textContent = overdue;
}

function applyFilters() {
    var q  = document.getElementById('search').value.toLowerCase();
    var st = document.getElementById('filter-status').value;
    var pl = document.getElementById('filter-plan').value;
    filteredPayments = allPayments.filter(function(p){
        var matchQ  = (p.full_name + p.username + p.plan_name).toLowerCase().includes(q);
        var matchSt = !st || p.status === st;
        var matchPl = !pl || p.plan_name === pl;
        return matchQ && matchSt && matchPl;
    });
    payPage = 1;
    renderPage();
}

function renderPage() {
    var total = filteredPayments.length;
    var totalPages = Math.max(1, Math.ceil(total / payLimit));
    if (payPage > totalPages) payPage = totalPages;
    var start = (payPage - 1) * payLimit;
    var slice = filteredPayments.slice(start, start + payLimit);
    renderTable(slice, start);
    renderPayPagination(total, totalPages);
}

function renderPayPagination(total, totalPages) {
    var info = document.getElementById('pay-page-info');
    var list = document.getElementById('pay-page-list');
    var start = (payPage - 1) * payLimit + 1;
    var end   = Math.min(payPage * payLimit, total);
    info.textContent = total ? (start + '–' + end + ' of ' + total + ' record' + (total !== 1 ? 's' : '')) : '0 records';

    var base   = 'display:flex;align-items:center;justify-content:center;width:36px;height:36px;background:#fff;color:#374151;border:1px solid #d1d5db;font-size:13px;font-weight:500;cursor:pointer;text-decoration:none;border-radius:0;';
    var active = 'display:flex;align-items:center;justify-content:center;width:36px;height:36px;background:#fff;color:#7f1d1d;border:1px solid #d1d5db;font-size:13px;font-weight:700;cursor:pointer;text-decoration:none;border-radius:0;';
    var svgL   = '<svg width="16" height="16" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="m15 19-7-7 7-7"/></svg>';
    var svgR   = '<svg width="16" height="16" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="m9 5 7 7-7 7"/></svg>';
    var html = '<ul style="display:flex;list-style:none;margin:0;padding:0;">';
    var prevDis = payPage === 1 ? 'pointer-events:none;opacity:.4;' : '';
    html += '<li><a href="#" onclick="goPayPage(' + (payPage-1) + ');return false;" style="' + base + 'border-radius:6px 0 0 6px;' + prevDis + '">' + svgL + '</a></li>';
    for (var i = 1; i <= totalPages; i++) {
        html += '<li><a href="#" onclick="goPayPage(' + i + ');return false;" style="' + (i === payPage ? active : base) + '"' + (i === payPage ? ' aria-current="page"' : '') + '>' + i + '</a></li>';
    }
    var nextDis = payPage >= totalPages ? 'pointer-events:none;opacity:.4;' : '';
    html += '<li><a href="#" onclick="goPayPage(' + (payPage+1) + ');return false;" style="' + base + 'border-radius:0 6px 6px 0;' + nextDis + '">' + svgR + '</a></li>';
    html += '</ul>';
    list.innerHTML = html;
}

function goPayPage(p) { payPage = p; renderPage(); }

function renderTable(list, offset) {
    var tbody = document.getElementById('pay-tbody');
    if (!list.length) {
        tbody.innerHTML = '<tr><td colspan="8" style="padding:40px;text-align:center;color:#9ca3af;">No records found.</td></tr>';
        return;
    }
    var html = '';
    list.forEach(function(p, i){
        var c    = STATUS_COLORS[p.status] || STATUS_COLORS.unpaid;
        var name = (p.full_name || '').trim() || p.username;
        html +=
            '<tr style="border-bottom:1px solid #f3f4f6;" onmouseover="this.style.background=\'#f9fafb\'" onmouseout="this.style.background=\'#fff\'">' +
                '<td style="padding:12px 16px;color:#9ca3af;">' + (offset + i + 1) + '</td>' +
                '<td style="padding:12px 16px;font-weight:600;color:#111827;">' + esc(name) + '<br><span style="font-size:11px;color:#9ca3af;">@' + esc(p.username) + '</span></td>' +
                '<td style="padding:12px 16px;color:#374151;">' + esc(p.plan_name) + '</td>' +
                '<td style="padding:12px 16px;color:#111827;font-weight:600;">₱' + parseFloat(p.amount).toFixed(2) + '</td>' +
                '<td style="padding:12px 16px;color:#374151;">' + fmtDate(p.due_date) + '</td>' +
                '<td style="padding:12px 16px;color:#374151;">' + (p.paid_at ? fmtDate(p.paid_at) : '-') + '</td>' +
                '<td style="padding:12px 16px;text-align:center;">' +
                    '<span style="padding:3px 10px;background:' + c.bg + ';color:' + c.text + ';border-radius:999px;font-size:11px;font-weight:600;">' +
                        p.status.charAt(0).toUpperCase() + p.status.slice(1) +
                    '</span>' +
                '</td>' +
                '<td style="padding:12px 16px;text-align:center;">' +
                    '<div style="display:flex;gap:6px;justify-content:center;">' +
                        '<button class="action-btn" style="color:#fff;border-color:#1d4ed8;background:#1d4ed8;" onclick="viewPayment(' + p.id + ')">View</button>' +
                        '<button class="action-btn" style="color:#fff;border-color:#15803d;background:#15803d;" onclick="editPayment(' + p.id + ')">Edit</button>' +
                        '<button class="action-btn" style="color:#fff;border-color:#dc2626;background:#dc2626;" onclick="askDelete(' + p.id + ',\'' + esc(name) + '\')">Delete</button>' +
                    '</div>' +
                '</td>' +
            '</tr>';
    });
    tbody.innerHTML = html;
}

function togglePaidAt() {
    document.getElementById('paid-at-row').style.display =
        document.getElementById('f-status').value === 'paid' ? 'block' : 'none';
}

function openAdd() {
    editMode = false;
    loadMembers(function(){
        document.getElementById('modal-title').textContent = 'Add Payment Record';
        document.getElementById('f-id').value = '';
        document.getElementById('f-plan').value = '';
        document.getElementById('f-amount').value = '';
        document.getElementById('f-due').value = '';
        document.getElementById('f-status').value = 'unpaid';
        document.getElementById('f-paid-at').value = '';
        togglePaidAt();
        openModal('form-modal');
    });
}

function editPayment(id) {
    fetch('../../db/db_payments.php?action=get&id=' + id)
        .then(function(r){ return r.json(); })
        .then(function(d){
            if (d.status !== 'success') return;
            var p = d.payment;
            loadMembers(function(){
                editMode = true;
                document.getElementById('modal-title').textContent = 'Edit Payment Record';
                document.getElementById('f-id').value      = p.id;
                document.getElementById('f-member').value  = p.user_id;
                document.getElementById('f-plan').value    = p.plan_name;
                document.getElementById('f-amount').value  = p.amount;
                document.getElementById('f-due').value     = (p.due_date || '').substring(0,10);
                document.getElementById('f-status').value  = p.status;
                document.getElementById('f-paid-at').value = p.paid_at ? p.paid_at.substring(0,16) : '';
                togglePaidAt();
                openModal('form-modal');
            });
        });
}

function submitForm() {
    var status  = document.getElementById('f-status').value;
    var paidAt  = status === 'paid' ? document.getElementById('f-paid-at').value : null;
    var payload = {
        id:        document.getElementById('f-id').value,
        user_id:   document.getElementById('f-member').value,
        plan_name: document.getElementById('f-plan').value.trim(),
        amount:    document.getElementById('f-amount').value,
        due_date:  document.getElementById('f-due').value,
        status:    status,
        paid_at:   paidAt,
    };
    if (!payload.user_id || !payload.plan_name || !payload.due_date) {
        showToast('Member, plan, and due date are required.', 'error'); return;
    }
    var url = editMode ? '../../db/db_payments.php?action=edit' : '../../db/db_payments.php?action=add';
    fetch(url, { method:'POST', headers:{'Content-Type':'application/json'}, body:JSON.stringify(payload) })
        .then(function(r){ return r.json(); })
        .then(function(d){
            showToast(d.message, d.status === 'success' ? 'success' : 'error');
            if (d.status === 'success') { closeModal('form-modal'); load(); }
        });
}

function viewPayment(id) {
    fetch('../../db/db_payments.php?action=get&id=' + id)
        .then(function(r){ return r.json(); })
        .then(function(d){
            if (d.status !== 'success') return;
            var p = d.payment;
            var c = STATUS_COLORS[p.status] || STATUS_COLORS.unpaid;
            var name = (p.full_name || '').trim() || p.username;
            document.getElementById('view-body').innerHTML =
                vrow('Member',   name + ' (@' + p.username + ')') +
                vrow('Plan',     p.plan_name) +
                vrow('Amount',   '₱' + parseFloat(p.amount).toFixed(2)) +
                vrow('Due Date', fmtDate(p.due_date)) +
                vrow('Paid On',  p.paid_at ? fmtDateTime(p.paid_at) : '-') +
                '<div style="display:flex;gap:8px;padding:8px 0;">' +
                    '<span style="font-weight:600;min-width:100px;color:#6b7280;">Status</span>' +
                    '<span style="padding:3px 10px;background:' + c.bg + ';color:' + c.text + ';border-radius:999px;font-size:12px;font-weight:600;">' +
                        p.status.charAt(0).toUpperCase() + p.status.slice(1) + '</span></div>';
            openModal('view-modal');
        });
}

function vrow(label, val) {
    return '<div style="display:flex;gap:8px;padding:8px 0;border-bottom:1px solid #f3f4f6;">' +
        '<span style="font-weight:600;min-width:100px;color:#6b7280;">' + label + '</span>' +
        '<span>' + esc(String(val)) + '</span></div>';
}

function askDelete(id, name) {
    deleteId = id;
    document.getElementById('del-msg').textContent = 'Delete payment record for "' + name + '"? This cannot be undone.';
    openModal('del-modal');
}

function confirmDelete() {
    if (!deleteId) return;
    fetch('../../db/db_payments.php?action=delete', {
        method:'POST', headers:{'Content-Type':'application/json'}, body:JSON.stringify({id: deleteId})
    })
    .then(function(r){ return r.json(); })
    .then(function(d){
        showToast(d.message, d.status === 'success' ? 'success' : 'error');
        if (d.status === 'success') { closeModal('del-modal'); load(); }
    });
}

function openModal(id)  { document.getElementById(id).style.display = 'flex'; }
function closeModal(id) { document.getElementById(id).style.display = 'none'; }

function showToast(msg, type) {
    var t = document.getElementById('toast');
    t.textContent = msg;
    t.style.background = type === 'error' ? '#dc2626' : '#15803d';
    t.style.display = 'block';
    setTimeout(function(){ t.style.display = 'none'; }, 3000);
}

function esc(s) {
    return String(s == null ? '' : s)
        .replace(/&/g,'&amp;').replace(/</g,'&lt;').replace(/>/g,'&gt;')
        .replace(/"/g,'&quot;').replace(/'/g,'&#39;');
}

load();
</script>
</body>
</html>
