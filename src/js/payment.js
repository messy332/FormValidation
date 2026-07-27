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