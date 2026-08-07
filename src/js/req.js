var roleLabels = { user: 'Member', admin: 'Admin', super_admin: 'Super Admin' };

    function openGrantModal(userId, fullName, userRole) {
        var sel = document.getElementById('modal-user-select');
        var btn = document.getElementById('modal-submit-btn');
        sel.value = userId || '';
        document.getElementById('modal-user-id').value = userId || '';
        if (userId) {
            btn.disabled = false; btn.style.opacity = '';
        } else {
            btn.disabled = true; btn.style.opacity = '';
        }
        document.getElementById('grantModal').classList.add('open');
    }

    function onUserSelect(sel) {
        var opt = sel.options[sel.selectedIndex];
        var btn = document.getElementById('modal-submit-btn');
        document.getElementById('modal-user-id').value = opt.value;
        if (opt.value) {
            btn.disabled = false; btn.style.opacity = '';
        } else {
            btn.disabled = true; btn.style.opacity = '';
        }
    }


    function closeGrantModal() {
        document.getElementById('grantModal').classList.remove('open');
    }

    function openReqConfirm(action, requestId, name, feature) {
        var modal = document.getElementById('reqConfirmModal');
        if (!modal) return;
        var isApprove = action === 'approved';
        document.getElementById('reqConfirmTitle').textContent = isApprove ? 'Approve Request' : 'Reject Request';
        document.getElementById('reqConfirmIcon').innerHTML = isApprove ? '&#10003;' : '&#10005;';
        document.getElementById('reqConfirmIcon').style.background = isApprove ? '#dcfce7' : '#fee2e2';
        document.getElementById('reqConfirmIcon').style.color = isApprove ? '#166534' : '#991b1b';
        document.getElementById('reqConfirmMsg').textContent = isApprove
            ? 'Are you sure you want to approve the "' + feature + '" access request for ' + name + '?'
            : 'Are you sure you want to reject the "' + feature + '" access request for ' + name + '?';
        document.getElementById('reqConfirmRequestId').value = requestId;
        document.getElementById('reqConfirmAction').value = action;
        var btn = document.getElementById('reqConfirmBtn');
        btn.style.background = isApprove ? '#059669' : '#dc2626';
        btn.textContent = isApprove ? 'Approve' : 'Reject';
        modal.style.display = 'flex';
    }

    function closeReqConfirm() {
        var modal = document.getElementById('reqConfirmModal');
        if (modal) modal.style.display = 'none';
    }

    function openRequestModal() {
        document.getElementById('requestModal').classList.add('open');
    }
    function closeRequestModal() {
        document.getElementById('requestModal').classList.remove('open');
    }

    function reqShowErr(inputId, errId, msg) {
        var inp = document.getElementById(inputId);
        var err = document.getElementById(errId);
        if (!err) {
            err = document.createElement('div');
            err.id = errId;
            err.className = 'af-err';
            if (inp && inp.parentNode) inp.parentNode.insertBefore(err, inp.nextSibling);
        }
        if (inp) inp.classList.add('form-error');
        err.textContent = msg;
        if (inp) {
            var handler = function() {
                inp.classList.remove('form-error');
                err.textContent = '';
                inp.removeEventListener('input', handler);
                inp.removeEventListener('change', handler);
            };
            inp.addEventListener('input', handler);
            inp.addEventListener('change', handler);
        }
    }

    function validateRequestForm(event) {
        var form = event && event.target ? event.target : document.querySelector('#requestModal form');
        if (!form) return true;
        var requested = document.getElementById('requested_feature');
        var message = document.getElementById('message');
        var errors = [];

        var val_requested = requested ? requested.value.trim() : '';
        var val_message = message ? message.value : '';

        var spaces_only = /^\s+$/;
        var lead_space = /^\s/;
        var trailing_space = /\s$/;

        if (!val_requested) {
            errors.push({ id: 'requested_feature', errId: 'req-err-feature', msg: 'Please select a feature.' });
        }
        if (!val_message || val_message.trim() === '') {
            errors.push({ id: 'message', errId: 'req-err-message', msg: 'Input field required.' });
        } else if (spaces_only.test(val_message)) {
            errors.push({ id: 'message', errId: 'req-err-message', msg: 'Cannot be whitespace.' });
        } else if (lead_space.test(val_message)) {
            errors.push({ id: 'message', errId: 'req-err-message', msg: 'Must not contain leading spaces.' });
        } else if (trailing_space.test(val_message)) {
            errors.push({ id: 'message', errId: 'req-err-message', msg: 'Must not contain trailing spaces.' });
        } else if (val_message.trim().length < 10) {
            errors.push({ id: 'message', errId: 'req-err-message', msg: 'Please explain your reason with at least 10 characters.' });
        }

        if (errors.length > 0) {
            if (event) event.preventDefault();
            errors.forEach(function(err) { reqShowErr(err.id, err.errId, err.msg); });
            return false;
        }
        return true;
    }

    window.openGrantModal = openGrantModal;
    window.openRequestModal = openRequestModal;
    window.closeGrantModal = closeGrantModal;
    window.closeRequestModal = closeRequestModal;
    window.validateRequestForm = validateRequestForm;
    window.openReqConfirm = openReqConfirm;
    window.closeReqConfirm = closeReqConfirm;
   
    var reqCurrentPage = 1;

    function filterRequests() {
        reqCurrentPage = 1;
        renderRequests();
    }

    function renderRequests() {
        var q   = (document.getElementById('req-search') ? document.getElementById('req-search').value.toLowerCase() : '');
        var st  = (document.getElementById('req-filter-status') ? document.getElementById('req-filter-status').value : '');
        var from = document.getElementById('req-date-from') ? document.getElementById('req-date-from').value : '';
        var to   = document.getElementById('req-date-to')   ? document.getElementById('req-date-to').value   : '';
        var rpp = 5;
        var rows = Array.from(document.querySelectorAll('.req-row'));

        var matched = rows.filter(function(row) {
            var matchQ  = !q  || row.dataset.text.includes(q);
            var matchSt = !st || row.dataset.status === st;
            var matchDate = true;
            if (row.dataset.date) {
                if (from && row.dataset.date < from) matchDate = false;
                if (to   && row.dataset.date > to)   matchDate = false;
            }
            return matchQ && matchSt && matchDate;
        });

        var total = matched.length;
        var totalPages = (rpp === 0) ? 1 : Math.max(1, Math.ceil(total / rpp));
        if (reqCurrentPage > totalPages) reqCurrentPage = totalPages;

        rows.forEach(function(row) { row.style.display = 'none'; });
        matched.forEach(function(row, i) {
            if (rpp === 0 || (i >= (reqCurrentPage - 1) * rpp && i < reqCurrentPage * rpp)) {
                row.style.display = '';
            }
        });

        var countEl = document.getElementById('req-count');
        if (countEl) countEl.textContent = total + ' record' + (total !== 1 ? 's' : '');

        // Update page info
        var info = document.getElementById('req-page-info');
        if (info) info.textContent = 'Page ' + reqCurrentPage + ' of ' + totalPages + ' (' + total + ' request' + (total !== 1 ? 's' : '') + ')';

        // Pagination controls
        var pagerBtns = document.getElementById('req-pager-btns');
        if (!pagerBtns) return;
        if (rpp === 0 || totalPages <= 1) { pagerBtns.innerHTML = ''; return; }

        var base   = 'display:flex;align-items:center;justify-content:center;width:36px;height:36px;background:#fff;color:#374151;border:1px solid #d1d5db;font-size:13px;font-weight:500;cursor:pointer;text-decoration:none;';
        var active = 'display:flex;align-items:center;justify-content:center;width:36px;height:36px;background:#fff;color:#7f1d1d;border:1px solid #d1d5db;font-size:13px;font-weight:700;cursor:pointer;text-decoration:none;';
        var svgL   = '<svg width="16" height="16" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="m15 19-7-7 7-7"/></svg>';
        var svgR   = '<svg width="16" height="16" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="m9 5 7 7-7 7"/></svg>';
        var html = '';
        var prevDis = reqCurrentPage === 1 ? 'pointer-events:none;opacity:.4;' : '';
        html += '<a href="#" onclick="reqGoPage(' + (reqCurrentPage-1) + ');return false;" style="' + base + 'border-radius:6px 0 0 6px;' + prevDis + '">' + svgL + '</a>';
        for (var p = 1; p <= totalPages; p++) {
            html += '<a href="#" onclick="reqGoPage(' + p + ');return false;" style="' + (p === reqCurrentPage ? active : base) + '"' + (p === reqCurrentPage ? ' aria-current="page"' : '') + '>' + p + '</a>';
        }
        var nextDis = reqCurrentPage === totalPages ? 'pointer-events:none;opacity:.4;' : '';
        html += '<a href="#" onclick="reqGoPage(' + (reqCurrentPage+1) + ');return false;" style="' + base + 'border-radius:0 6px 6px 0;' + nextDis + '">' + svgR + '</a>';
        pagerBtns.innerHTML = html;
    }

    function reqGoPage(p) {
        var rpp = 5;
        var q   = document.getElementById('req-search') ? document.getElementById('req-search').value.toLowerCase() : '';
        var st  = document.getElementById('req-filter-status') ? document.getElementById('req-filter-status').value : '';
        var from = document.getElementById('req-date-from') ? document.getElementById('req-date-from').value : '';
        var to   = document.getElementById('req-date-to')   ? document.getElementById('req-date-to').value   : '';
        var matched = Array.from(document.querySelectorAll('.req-row')).filter(function(row) {
            var matchDate = true;
            if (row.dataset.date) {
                if (from && row.dataset.date < from) matchDate = false;
                if (to   && row.dataset.date > to)   matchDate = false;
            }
            return (!q || row.dataset.text.includes(q)) && (!st || row.dataset.status === st) && matchDate;
        });
        var totalPages = Math.max(1, Math.ceil(matched.length / rpp));
        reqCurrentPage = Math.min(Math.max(1, p), totalPages);
        renderRequests();
    }

    document.addEventListener('DOMContentLoaded', function() { renderRequests(); });