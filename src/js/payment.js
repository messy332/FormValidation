var allPayments = [];
var deleteId    = null;
var deleteName  = '';
var editMode    = false;
var members     = [];
var payPage     = 1;
var payLimit    = 5;
var filteredPayments = [];

function changePayLimit(val) {
    payLimit = val === 'all' ? Infinity : parseInt(val, 10);
    payPage = 1;
    renderPage();
}

function buildPayLimitOptions(total) {
    var sel = document.getElementById('payRowsPerPage');
    if (!sel) return;
    var current = payLimit === Infinity ? 'all' : String(payLimit);
    var ceiling = Math.ceil(total / 5) * 5;
    if (ceiling < 5) ceiling = 5;
    var html = '';
    for (var n = 5; n <= ceiling; n += 5) {
        html += '<option value="' + n + '"' + (current === String(n) ? ' selected' : '') + '>' + n + '</option>';
    }
    html += '<option value="all"' + (current === 'all' ? ' selected' : '') + '>All</option>';
    sel.innerHTML = html;
}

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

function populateMemberSelect(selectedId) {
    var sel = document.getElementById('f-member');
    sel.innerHTML = '<option value="">-- Select Member --</option>' + members.map(function(m){
        var name = (m.full_name.trim() || m.username);
        return '<option value="' + esc(m.id) + '"' + (selectedId && String(m.id) === String(selectedId) ? ' selected' : '') + '>' + esc(name) + ' (@' + esc(m.username) + ')</option>';
    }).join('');
}

function loadMembers(cb, selectedId) {
    if (members.length) {
        populateMemberSelect(selectedId);
        cb();
        return;
    }
    fetch('../../db/db_payments.php?action=members')
        .then(function(r){ return r.json(); })
        .then(function(d){
            members = d.members || [];
            populateMemberSelect(selectedId);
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
    var from = document.getElementById('filter-date-from') ? document.getElementById('filter-date-from').value : '';
    var to   = document.getElementById('filter-date-to')   ? document.getElementById('filter-date-to').value   : '';
    filteredPayments = allPayments.filter(function(p){
        var matchQ  = (String(p.id) + p.user_id + p.full_name + p.username + p.plan_name).toLowerCase().includes(q);
        var matchSt = !st || p.status === st;
        var matchPl = !pl || p.plan_name === pl;
        var matchDate = true;
        if (p.due_date) {
            var d = p.due_date.substring(0, 10);
            if (from && d < from) matchDate = false;
            if (to   && d > to)   matchDate = false;
        }
        return matchQ && matchSt && matchPl && matchDate;
    });
    payPage = 1;
    buildPayLimitOptions(filteredPayments.length);
    renderPage();
}

function renderPage() {
    var total = filteredPayments.length;
    var limit = payLimit === Infinity ? total || 1 : payLimit;
    var totalPages = Math.max(1, Math.ceil(total / limit));
    if (payPage > totalPages) payPage = totalPages;
    var start = (payPage - 1) * limit;
    var slice = filteredPayments.slice(start, start + limit);
    renderTable(slice, start);
    renderPayPagination(total, totalPages);
}

function renderPayPagination(total, totalPages) {
    var limit = payLimit === Infinity ? total || 1 : payLimit;
    var info = document.getElementById('pay-page-info');
    var list = document.getElementById('pay-page-list');
    var start = (payPage - 1) * limit + 1;
    var end   = Math.min(payPage * limit, total);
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
                    '<details class="user-action-menu">' +
                        '<summary class="user-action-toggle" aria-label="Actions" title="Actions"></summary>' +
                        '<div class="user-action-list">' +
                        '<button class="is-view" onclick="viewPayment(' + p.id + ')">View</button>' +
                        ((!window.payGrants || window.payGrants.canEdit)
                            ? '<button class="is-edit" onclick="editPayment(' + p.id + ')">Edit</button>'
                            : '') +
                        ((!window.payGrants || window.payGrants.canDelete)
                            ? (sessionRole === 'super_admin' || (window.payGrants && window.payGrants.canDeletePermanently)
                                ? '<button class="is-danger" data-action="delete" data-id="' + p.id + '" data-name="' + esc(name) + '">Delete</button>'
                                : '<button class="is-danger" data-action="delete-request" data-id="' + p.id + '" data-name="' + esc(name) + '" data-plan="' + esc(p.plan_name) + '">Delete</button>')
                            : '') +
                        '</div>' +
                    '</details>' +
                '</td>' +
            '</tr>';
    });
    tbody.innerHTML = html;
}

function togglePaidAt() {
    document.getElementById('paid-at-row').style.display =
        document.getElementById('f-status').value === 'paid' ? 'block' : 'none';
}

function clearFormErrors() {
    document.querySelectorAll('#form-modal .af-err').forEach(function(el) {
        el.textContent = ''; el.classList.remove('visible');
    });
    document.querySelectorAll('#form-modal .form-input').forEach(function(el) {
        el.classList.remove('form-error');
    });
}

function showInputError(inputId, errId, msg) {
    var inp = document.getElementById(inputId);
    var err = document.getElementById(errId);
    if (inp) inp.classList.add('form-error');
    if (err) { err.textContent = msg; err.classList.add('visible'); }
    if (inp) {
        var onInputHandler = function() {
            inp.classList.remove('form-error');
            if (err) { err.textContent = ''; err.classList.remove('visible'); }
            inp.removeEventListener('input', onInputHandler);
            inp.removeEventListener('change', onInputHandler);
        };
        inp.addEventListener('input', onInputHandler);
        inp.addEventListener('change', onInputHandler);
    }
}

function openAdd() {
    editMode = false;
    clearFormErrors();
    loadMembers(function(){
        document.getElementById('modal-title').textContent = 'Add Payment Record';
        document.getElementById('f-id').value = '';
        document.getElementById('f-member').value = '';
        document.getElementById('f-plan').value = '';
        document.getElementById('f-amount').value = '';
        document.getElementById('f-due').value = '';
        document.getElementById('f-status').value = 'unpaid';
        document.getElementById('f-paid-at').value = '';
        togglePaidAt();
        openModal('form-modal');
    }, null);
}

function editPayment(id) {
    fetch('../../db/db_payments.php?action=get&id=' + id)
        .then(function(r){ return r.json(); })
        .then(function(d){
            if (d.status !== 'success') return;
            var p = d.payment;
            clearFormErrors();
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
            }, p.user_id);
        });
}

function submitForm() {
    var V = window.Validation || {};
    var spaces_only          = V.spaces_only          || /^\s+$/;
    var repeat_seq           = V.repeat_seq           || /(.)\1{3,}/;
    var lead_space           = V.lead_space           || /^\s/;
    var trailing_space       = V.trailing_space       || /\s$/;
    var double_space         = V.double_space         || /  /;
    var cons_spaces          = V.cons_spaces          || /\s{2,}/;
    var consecutive_letters  = V.consecutive_letters  || /(.)\1\1/;
    var consecutive_hyphens  = V.consecutive_hyphens  || /--/;

    clearFormErrors();

    var memberVal = document.getElementById('f-member').value;
    var planVal   = document.getElementById('f-plan').value;
    var amountVal = document.getElementById('f-amount').value;
    var dueVal    = document.getElementById('f-due').value;
    var statusVal = document.getElementById('f-status').value;
    var paidAtVal = statusVal === 'paid' ? document.getElementById('f-paid-at').value : null;

    var errors = [];

    // Member Validation
    if (!memberVal) {
        errors.push({ id: 'f-member', errId: 'f-err-member', msg: 'Please select a member.' });
    }

    // Plan Name Validation
    if (!planVal) {
        errors.push({ id: 'f-plan', errId: 'f-err-plan', msg: 'Input field required.' });
    } else if (spaces_only.test(planVal)) {
        errors.push({ id: 'f-plan', errId: 'f-err-plan', msg: 'Cannot be whitespace.' });
    } else if (lead_space.test(planVal)) {
        errors.push({ id: 'f-plan', errId: 'f-err-plan', msg: 'Must not contain leading spaces.' });
    } else if (trailing_space.test(planVal)) {
        errors.push({ id: 'f-plan', errId: 'f-err-plan', msg: 'Must not contain trailing spaces.' });
    } else if (/\s{3,}/.test(planVal)) {
        errors.push({ id: 'f-plan', errId: 'f-err-plan', msg: 'Cannot contain 3 or more consecutive spaces.' });
    } else if (double_space.test(planVal) || cons_spaces.test(planVal)) {
        errors.push({ id: 'f-plan', errId: 'f-err-plan', msg: 'Must not contain double/consecutive spaces.' });
    } else if (repeat_seq.test(planVal)) {
        errors.push({ id: 'f-plan', errId: 'f-err-plan', msg: 'Must not be a repeated sequence.' });
    } else if (consecutive_letters.test(planVal)) {
        errors.push({ id: 'f-plan', errId: 'f-err-plan', msg: 'Cannot contain repeated letters.' });
    } else if (consecutive_hyphens.test(planVal)) {
        errors.push({ id: 'f-plan', errId: 'f-err-plan', msg: 'Consecutive hyphens are not allowed.' });
    } else if (/''/.test(planVal)) {
        errors.push({ id: 'f-plan', errId: 'f-err-plan', msg: 'Consecutive apostrophes are not allowed.' });
    } else if (/^[-]/.test(planVal.trim())) {
        errors.push({ id: 'f-plan', errId: 'f-err-plan', msg: 'Must not start with a hyphen.' });
    } else if (/[-]$/.test(planVal.trim())) {
        errors.push({ id: 'f-plan', errId: 'f-err-plan', msg: 'Must not end with a hyphen.' });
    } else if (!/^[\p{L}\s\d'\-]+$/u.test(planVal)) {
        (function(){
            var specialChars = planVal.match(/[^\p{L}\s\d'\-]/gu);
            var msg = specialChars && specialChars.length > 0
                ? 'Special character ' + [...new Set(specialChars)].join(', ') + ' not allowed.'
                : 'Special characters not allowed.';
            errors.push({ id: 'f-plan', errId: 'f-err-plan', msg: msg });
        })();
    } else if (planVal.trim().length < 3) {
        errors.push({ id: 'f-plan', errId: 'f-err-plan', msg: 'Minimum 3 characters required.' });
    } else if (planVal.trim().length > 30) {
        errors.push({ id: 'f-plan', errId: 'f-err-plan', msg: 'Maximum 30 characters allowed.' });
    }

    // Amount Validation
    var amountNum = parseFloat(amountVal);
    if (!amountVal) {
        errors.push({ id: 'f-amount', errId: 'f-err-amount', msg: 'Input field required.' });
    } else if (isNaN(amountNum) || amountNum <= 0) {
        errors.push({ id: 'f-amount', errId: 'f-err-amount', msg: 'Must be a positive number.' });
    } else if (amountNum > 100000) {
        errors.push({ id: 'f-amount', errId: 'f-err-amount', msg: 'Maximum ₱100,000 allowed.' });
    }

    // Due Date Validation
    if (!dueVal) {
        errors.push({ id: 'f-due', errId: 'f-err-due', msg: 'Input field required.' });
    } else if (isNaN(new Date(dueVal).getTime())) {
        errors.push({ id: 'f-due', errId: 'f-err-due', msg: 'Please enter a valid date.' });
    }

    // Paid On Validation (Required if status is paid)
    if (statusVal === 'paid') {
        if (!paidAtVal) {
            errors.push({ id: 'f-paid-at', errId: 'f-err-paid-at', msg: 'Input field required when status is Paid.' });
        } else if (isNaN(new Date(paidAtVal).getTime())) {
            errors.push({ id: 'f-paid-at', errId: 'f-err-paid-at', msg: 'Please enter a valid date and time.' });
        }
    }

    if (errors.length > 0) {
        errors.forEach(function(err) {
            showInputError(err.id, err.errId, err.msg);
        });
        return;
    }

    var payload = {
        id:        document.getElementById('f-id').value,
        user_id:   memberVal,
        plan_name: planVal.trim(),
        amount:    amountNum,
        due_date:  dueVal,
        status:    statusVal,
        paid_at:   paidAtVal,
    };

    var url = editMode ? '../../db/db_payments.php?action=edit' : '../../db/db_payments.php?action=add';
    function savePayment() {
        return fetch(url, { method:'POST', headers:{'Content-Type':'application/json'}, body:JSON.stringify(payload) })
            .then(function(r){ return r.json(); })
            .then(function(d){
                showToast(d.message, d.status === 'success' ? 'success' : 'error');
                if (d.status === 'success') { closeModal('form-modal'); load(); }
                return d;
            });
    }

    if (editMode) {
        savePayment();
        return;
    }

    var memberOption = document.getElementById('f-member').selectedOptions[0];
    var memberName = memberOption ? memberOption.textContent : 'selected member';
    showActionReasonModal(function(reason) {
        payload.reason = reason;
        confirmSensitiveAction(
            'Add a payment for ' + memberName + ' under the "' + payload.plan_name + '" plan?',
            'Add Payment',
            function(actorPassword) {
                payload.actor_password = actorPassword;
                return savePayment();
            }
        );
    }, 'Enter the reason for adding this payment.');
}

// Payment Modal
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
    deleteName = name;
    document.getElementById('del-msg').textContent = 'Delete payment record for "' + name + '"? This cannot be undone.';
    document.getElementById('delete-reason').value = '';
    clearRequiredFieldValidation('delete-reason', 'delete-reason-err');
    openModal('del-modal');
}

function confirmDelete() {
    if (!deleteId) return;
    if (!validateRequiredTextField('delete-reason', 'delete-reason-err')) return;
    var reason = document.getElementById('delete-reason').value.trim();
    var paymentId = deleteId;
    var paymentName = deleteName;
    confirmSensitiveAction(
        'Permanently delete the payment record for "' + paymentName + '"? This cannot be undone.',
        'Delete Permanently',
        function(actorPassword) {
            return fetch('../../db/db_payments.php?action=delete', {
                method:'POST', headers:{'Content-Type':'application/json'}, body:JSON.stringify({id: paymentId, reason: reason, actor_password: actorPassword})
            })
            .then(function(r){ return r.json(); })
            .then(function(d){
                if (d.status === 'success') { showToast(d.message, 'success'); closeModal('del-modal'); load(); }
                return d;
            });
        }
    );
}

/* ---- DELETE REQUEST (admin submit to super_admin) ---- */
var deleteReqId   = null;
var deleteReqMeta = '';

function askDeleteRequest(id, memberName, planName) {
    deleteReqId   = id;
    deleteReqMeta = memberName + ' — ' + planName;
    document.getElementById('pay-del-req-label').textContent = '"' + deleteReqMeta + '"';
    document.getElementById('pay-del-req-reason').value = '';
    clearRequiredFieldValidation('pay-del-req-reason', 'pay-del-req-reason-err');
    openModal('pay-del-req-modal');
}

function submitDeleteRequest() {
    if (!validateRequiredTextField('pay-del-req-reason', 'pay-del-req-reason-err')) return;
    var reason = document.getElementById('pay-del-req-reason').value.trim();
    var paymentId = deleteReqId;
    var paymentLabel = deleteReqMeta;
    confirmSensitiveAction(
        'Submit a deletion request for "' + paymentLabel + '" to the super admin?',
        'Submit Request',
        function(actorPassword) {
            return fetch('../../db/db_payments.php?action=requestDelete', {
                method:'POST', headers:{'Content-Type':'application/json'},
                body: JSON.stringify({ payment_id: paymentId, reason: reason, actor_password: actorPassword })
            })
            .then(function(r){ return r.json(); })
            .then(function(d){
                if (d.status === 'success') { showToast(d.message, 'success'); closeModal('pay-del-req-modal'); }
                return d;
            });
        }
    );
}

// Delegated click handler for payment action menu buttons
document.addEventListener('click', function(e) {
    if (activeUserActionMenu && activeUserActionMenu.menu.contains(e.target)) {
        var btn = e.target.closest('button[data-action]');
        if (btn) {
            var act  = btn.getAttribute('data-action');
            var id   = btn.getAttribute('data-id');
            var name = btn.getAttribute('data-name');
            var plan = btn.getAttribute('data-plan') || '';
            if (act === 'delete')         askDelete(id, name);
            if (act === 'delete-request') askDeleteRequest(id, name, plan);
            window.setTimeout(closeUserActionMenu, 0);
        }
    }
});

function openModal(id)  { document.getElementById(id).style.display = 'flex'; }
function closeModal(id) { document.getElementById(id).style.display = 'none'; }

function showToast(msg, type) {
    showSystemMessage(msg, type);
}

function esc(s) {
    return String(s == null ? '' : s)
        .replace(/&/g,'&amp;').replace(/</g,'&lt;').replace(/>/g,'&gt;')
        .replace(/"/g,'&quot;').replace(/'/g,'&#39;');
}

load();