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
            <div style="display:flex;align-items:center;justify-content:space-between;margin-bottom:20px;flex-wrap:wrap;gap:12px;">
                <div>
                    <h2 style="font-size:24px;font-weight:700;margin-bottom:2px;">Payment Management</h2>
                    <p style="color:#6b7280;font-size:13px;">Add and manage member payment records.</p>
                </div>
                <button class="btn-primary" onclick="openAdd()">+ Add Payment</button>
            </div>

            <!-- Summary -->
            <div style="display:grid;grid-template-columns:repeat(4,1fr);gap:16px;margin-bottom:24px;">
                <div style="background:#fff;border-radius:12px;padding:16px 20px;border:1px solid #e5e7eb;">
                    <p style="font-size:12px;color:#6b7280;margin:0;">Total Records</p>
                    <p id="stat-total" style="font-size:26px;font-weight:800;color:#111827;margin:0;">-</p>
                </div>
                <div style="background:#fff;border-radius:12px;padding:16px 20px;border:1px solid #e5e7eb;">
                    <p style="font-size:12px;color:#6b7280;margin:0;">Paid</p>
                    <p id="stat-paid" style="font-size:26px;font-weight:800;color:#15803d;margin:0;">-</p>
                </div>
                <div style="background:#fff;border-radius:12px;padding:16px 20px;border:1px solid #e5e7eb;">
                    <p style="font-size:12px;color:#6b7280;margin:0;">Unpaid</p>
                    <p id="stat-unpaid" style="font-size:26px;font-weight:800;color:#a16207;margin:0;">-</p>
                </div>
                <div style="background:#fff;border-radius:12px;padding:16px 20px;border:1px solid #e5e7eb;">
                    <p style="font-size:12px;color:#6b7280;margin:0;">Overdue</p>
                    <p id="stat-overdue" style="font-size:26px;font-weight:800;color:#dc2626;margin:0;">-</p>
                </div>
            </div>

            <!-- Table -->
            <div style="background:#fff;border-radius:12px;border:1px solid #e5e7eb;overflow:hidden;">
                <div style="padding:14px 20px;border-bottom:1px solid #e5e7eb;display:flex;align-items:center;justify-content:space-between;flex-wrap:wrap;gap:8px;">
                    <span style="font-size:14px;font-weight:700;color:#111827;">All Payment Records</span>
                    <div style="display:flex;gap:8px;flex-wrap:wrap;">
                        <select id="filter-status" onchange="applyFilters()" style="padding:6px 10px;border:1px solid #d1d5db;border-radius:8px;font-size:13px;outline:none;">
                            <option value="">All Status</option>
                            <option value="paid">Paid</option>
                            <option value="unpaid">Unpaid</option>
                            <option value="overdue">Overdue</option>
                        </select>
                        <input id="search" type="text" placeholder="Search member..." oninput="applyFilters()" style="padding:6px 12px;border:1px solid #d1d5db;border-radius:8px;font-size:13px;outline:none;width:180px;">
                    </div>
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
            </div>

            <?php require_once __DIR__ . '/../../components/footer/footer.php'; ?>
        </main>
    </div>
</div>

<!-- Add/Edit Modal -->
<div class="modal-backdrop" id="form-modal">
    <div class="modal-box">
        <button onclick="closeModal('form-modal')" style="position:absolute;top:14px;right:16px;background:none;border:none;font-size:20px;cursor:pointer;color:#9ca3af;">&times;</button>
        <h3 id="modal-title" style="font-size:17px;font-weight:700;color:#111827;margin-bottom:20px;"></h3>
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
        <div style="display:flex;gap:10px;justify-content:flex-end;margin-top:20px;">
            <button class="btn-ghost" onclick="closeModal('form-modal')">Cancel</button>
            <button class="btn-primary" onclick="submitForm()">Save</button>
        </div>
    </div>
</div>

<!-- View Modal -->
<div class="modal-backdrop" id="view-modal">
    <div class="modal-box" style="max-width:400px;">
        <button onclick="closeModal('view-modal')" style="position:absolute;top:14px;right:16px;background:none;border:none;font-size:20px;cursor:pointer;color:#9ca3af;">&times;</button>
        <h3 style="font-size:17px;font-weight:700;color:#111827;margin-bottom:16px;">Payment Detail</h3>
        <div id="view-body" style="display:grid;gap:8px;font-size:13px;color:#374151;"></div>
    </div>
</div>

<!-- Delete Modal -->
<div class="modal-backdrop" id="del-modal">
    <div class="modal-box" style="max-width:360px;text-align:center;">
        <p style="font-size:17px;font-weight:700;color:#111827;margin-bottom:8px;">Delete Record?</p>
        <p id="del-msg" style="font-size:13px;color:#6b7280;margin-bottom:20px;"></p>
        <div style="display:flex;gap:10px;justify-content:center;">
            <button class="btn-ghost" onclick="closeModal('del-modal')">Cancel</button>
            <button class="btn-primary" style="background:#dc2626;" onclick="confirmDelete()">Delete</button>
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
            applyFilters();
            updateStats(allPayments);
        });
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
    var filtered = allPayments.filter(function(p){
        var matchQ  = (p.full_name + p.username + p.plan_name).toLowerCase().includes(q);
        var matchSt = !st || p.status === st;
        return matchQ && matchSt;
    });
    renderTable(filtered);
}

function renderTable(list) {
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
                '<td style="padding:12px 16px;color:#9ca3af;">' + (i+1) + '</td>' +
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
                        '<button class="action-btn" style="color:#1d4ed8;border-color:#bfdbfe;background:#eff6ff;" onclick="viewPayment(' + p.id + ')">View</button>' +
                        '<button class="action-btn" style="color:#7f1d1d;border-color:#fecaca;background:#fef2f2;" onclick="editPayment(' + p.id + ')">Edit</button>' +
                        '<button class="action-btn" style="color:#dc2626;border-color:#fecaca;background:#fff5f5;" onclick="askDelete(' + p.id + ',\'' + esc(name) + '\')">Delete</button>' +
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

function openModal(id)  { document.getElementById(id).classList.add('open'); }
function closeModal(id) { document.getElementById(id).classList.remove('open'); }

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
