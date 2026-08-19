(function() {
    'use strict';

    var promoCurrentPage = 1;
    var roleLabels = {};

    function readPageData() {
        var script = document.getElementById('promo-page-data');
        if (!script) {
            return;
        }
        try {
            var data = JSON.parse(script.textContent || script.innerText || '{}');
            if (data.roleLabels) {
                roleLabels = data.roleLabels;
            }
        } catch (e) {
            console.warn('Failed to parse promo page data', e);
        }
    }

    function closeFlashModal() {
        var modal = document.getElementById('flashModal');
        if (modal) {
            modal.style.display = 'none';
        }
    }

    function openPromoConfirm(action, requestId, userId, name) {
        var modal = document.getElementById('promoConfirmModal');
        if (!modal) return;
        var isApprove   = action === 'approved';
        var isUnapprove = action === 'pending';
        var isUnreject  = action === 'unreject';

        var title   = isApprove ? 'Approve Request' : isUnapprove ? 'Unapprove Request' : isUnreject ? 'Unreject Request' : 'Reject Request';
        var icon    = isApprove ? '&#10003;' : isUnapprove ? '&#8635;' : isUnreject ? '&#8635;' : '&#10005;';
        var bg      = isApprove ? '#dcfce7'  : isUnapprove ? '#fef3c7' : isUnreject ? '#ffedd5' : '#fee2e2';
        var fg      = isApprove ? '#166534'  : isUnapprove ? '#92400e' : isUnreject ? '#c2410c' : '#991b1b';
        var msg     = isApprove   ? 'Are you sure you want to approve the promotion request for ' + name + '?'
                    : isUnapprove ? 'Are you sure you want to unapprove the promotion request for ' + name + '? This will revert it to pending.'
                    : isUnreject  ? 'Are you sure you want to unreject the promotion request for ' + name + '? This will revert it to pending.'
                    : 'Are you sure you want to reject the promotion request for ' + name + '?';
        var btnText = isApprove ? 'Approve' : isUnapprove ? 'Unapprove' : isUnreject ? 'Unreject' : 'Reject';
        var btnBg   = isApprove ? '#059669' : isUnapprove ? '#d97706'  : isUnreject ? '#ea580c'  : '#dc2626';

        document.getElementById('promoConfirmTitle').textContent = title;
        document.getElementById('promoConfirmIcon').innerHTML = icon;
        document.getElementById('promoConfirmIcon').style.background = bg;
        document.getElementById('promoConfirmIcon').style.color = fg;
        document.getElementById('promoConfirmMsg').textContent = msg;
        document.getElementById('promoConfirmRequestId').value = requestId;
        document.getElementById('promoConfirmUserId').value = userId;
        document.getElementById('promoConfirmAction').value = action;
        var btn = document.getElementById('promoConfirmBtn');
        btn.style.background = btnBg;
        btn.textContent = btnText;
        modal.style.display = 'flex';
    }

    function closePromoConfirm() {
        var modal = document.getElementById('promoConfirmModal');
        if (modal) modal.style.display = 'none';
    }

    function openRoleModal(userId, fullName, currentRole) {
        var sel = document.getElementById('modal-user-select');
        var btn = document.getElementById('modal-submit-btn');
        if (!sel || !btn) {
            return;
        }
        sel.value = userId || '';
        document.getElementById('modal-user-id').value = userId || '';
        if (userId) {
            updateModalInfo(fullName, currentRole);
            btn.disabled = false;
            btn.style.opacity = '';
        } else {
            btn.disabled = true;
            btn.style.opacity = '';
        }
        if (currentRole) {
            document.getElementById('modal-role-select').value = currentRole;
        }
        checkRoleSameWarning();
        document.getElementById('roleModal').style.display = 'flex';
    }

    function onUserSelect(sel) {
        if (!sel) {
            return;
        }
        var opt = sel.options[sel.selectedIndex];
        var btn = document.getElementById('modal-submit-btn');
        document.getElementById('modal-user-id').value = opt.value;
        if (opt.value) {
            updateModalInfo(opt.dataset.name, opt.dataset.role);
            document.getElementById('modal-role-select').value = opt.dataset.role;
            btn.disabled = false;
            btn.style.opacity = '';
        } else {
            btn.disabled = true;
            btn.style.opacity = '';
        }
        checkRoleSameWarning();
    }

    function updateModalInfo(name, role) {
        // user info pill removed
    }

    function checkRoleSameWarning() {
        var userSel = document.getElementById('modal-user-select');
        var roleSel = document.getElementById('modal-role-select');
        var warn    = document.getElementById('modal-role-warn');
        var btn     = document.getElementById('modal-submit-btn');
        if (!userSel || !roleSel || !warn) return;
        var opt = userSel.options[userSel.selectedIndex];
        var currentRole = opt ? opt.dataset.role : '';
        var newRole = roleSel.value;
        if (currentRole && newRole && currentRole === newRole) {
            warn.textContent = 'This user already has this role. Please select a different role.';
            warn.style.display = 'block';
            if (btn) { btn.disabled = true; }
        } else {
            warn.textContent = '';
            warn.style.display = 'none';
            if (btn && userSel.value) { btn.disabled = false; }
        }
    }

    function closeRoleModal() {
        document.getElementById('roleModal').style.display = 'none';
    }

    function openPromoModal() {
        var form = document.getElementById('promoForm');
        if (!form) {
            return;
        }
        form.reset();
        form.querySelectorAll('.af-err').forEach(function(el) {
            el.textContent = '';
            el.classList.remove('visible');
        });
        form.querySelectorAll('select, textarea').forEach(function(el) {
            el.classList.remove('form-error');
        });
        document.getElementById('promoModal').style.display = 'flex';
    }

    function closePromoModal() {
        document.getElementById('promoModal').style.display = 'none';
    }

    function promoShowErr(inputId, errId, msg) {
        var inp = document.getElementById(inputId);
        var err = document.getElementById(errId);
        if (inp) {
            inp.classList.add('form-error');
        }
        if (err) {
            err.textContent = msg;
            err.classList.add('visible');
        }
        if (inp) {
            var onInputHandler = function() {
                inp.classList.remove('form-error');
                if (err) {
                    err.textContent = '';
                    err.classList.remove('visible');
                }
                inp.removeEventListener('input', onInputHandler);
                inp.removeEventListener('change', onInputHandler);
            };
            inp.addEventListener('input', onInputHandler);
            inp.addEventListener('change', onInputHandler);
        }
    }

    function validatePromoForm(event) {
        var V = window.Validation || {};
        var spaces_only = V.spaces_only || /^\s+$/;
        var repeat_seq = V.repeat_seq || /(.)\1{3,}/;
        var lead_space = V.lead_space || /^\s/;
        var trailing_space = V.trailing_space || /\s$/;
        var double_space = V.double_space || /  /;
        var cons_spaces = V.cons_spaces || /\s{2,}/;
        var consecutive_letters = V.consecutive_letters || /(.)\1\1/;

        var form = document.getElementById('promoForm');
        if (!form) {
            return true;
        }

        form.querySelectorAll('.af-err').forEach(function(el) {
            el.textContent = '';
            el.classList.remove('visible');
        });
        form.querySelectorAll('select, textarea').forEach(function(el) {
            el.classList.remove('form-error');
        });

        var roleVal = document.getElementById('promo-role').value;
        var reasonVal = document.getElementById('promo-reason').value;
        var errors = [];

        if (!roleVal) {
            errors.push({ id: 'promo-role', errId: 'promo-err-role', msg: 'Please select a role.' });
        }

        if (!reasonVal) {
            errors.push({ id: 'promo-reason', errId: 'promo-err-reason', msg: 'Input field required.' });
        } else if (spaces_only.test(reasonVal)) {
            errors.push({ id: 'promo-reason', errId: 'promo-err-reason', msg: 'Cannot be whitespace.' });
        } else if (lead_space.test(reasonVal)) {
            errors.push({ id: 'promo-reason', errId: 'promo-err-reason', msg: 'Must not contain leading spaces.' });
        } else if (trailing_space.test(reasonVal)) {
            errors.push({ id: 'promo-reason', errId: 'promo-err-reason', msg: 'Must not contain trailing spaces.' });
        } else if (double_space.test(reasonVal) || cons_spaces.test(reasonVal)) {
            errors.push({ id: 'promo-reason', errId: 'promo-err-reason', msg: 'Must not contain double or multiple consecutive spaces.' });
        } else if (repeat_seq.test(reasonVal)) {
            errors.push({ id: 'promo-reason', errId: 'promo-err-reason', msg: 'Must not contain a repeated sequence.' });
        } else if (consecutive_letters.test(reasonVal)) {
            errors.push({ id: 'promo-reason', errId: 'promo-err-reason', msg: 'Cannot contain repeated letters.' });
        } else if (reasonVal.trim().length < 10) {
            errors.push({ id: 'promo-reason', errId: 'promo-err-reason', msg: 'Please explain your reason with at least 10 characters.' });
        } else if (reasonVal.trim().length > 300) {
            errors.push({ id: 'promo-reason', errId: 'promo-err-reason', msg: 'Maximum 300 characters allowed.' });
        }

        if (errors.length > 0) {
            event.preventDefault();
            errors.forEach(function(err) {
                promoShowErr(err.id, err.errId, err.msg);
            });
            return false;
        }
        return true;
    }

    function filterPromos() {
        promoCurrentPage = 1;
        renderPromos();
    }

    function renderPromos() {
        var q = (document.getElementById('promo-search') ? document.getElementById('promo-search').value.toLowerCase() : '');
        var st = (document.getElementById('promo-filter-status') ? document.getElementById('promo-filter-status').value : '');
        var rl = (document.getElementById('promo-filter-role') ? document.getElementById('promo-filter-role').value.toLowerCase() : '');
        var from = document.getElementById('promo-date-from') ? document.getElementById('promo-date-from').value : '';
        var to   = document.getElementById('promo-date-to')   ? document.getElementById('promo-date-to').value   : '';
        var rpp = 5;
        var rows = Array.from(document.querySelectorAll('.promo-row'));

        var matched = rows.filter(function(row) {
            var matchQ = !q || row.dataset.text.includes(q);
            var matchSt = !st || row.dataset.status === st;
            var matchRl = !rl || row.dataset.requested === rl;
            var matchDate = true;
            if (row.dataset.date) {
                if (from && row.dataset.date < from) matchDate = false;
                if (to   && row.dataset.date > to)   matchDate = false;
            }
            return matchQ && matchSt && matchRl && matchDate;
        });

        var total = matched.length;
        var totalPages = (rpp === 0) ? 1 : Math.max(1, Math.ceil(total / rpp));
        if (promoCurrentPage > totalPages) {
            promoCurrentPage = totalPages;
        }

        rows.forEach(function(row) { row.style.display = 'none'; });
        matched.forEach(function(row, i) {
            if (rpp === 0 || (i >= (promoCurrentPage - 1) * rpp && i < promoCurrentPage * rpp)) {
                row.style.display = '';
            }
        });

        var info = document.getElementById('promo-page-info');
        if (info) {
            info.textContent = 'Page ' + promoCurrentPage + ' of ' + totalPages + ' (' + total + ' request' + (total !== 1 ? 's' : '') + ')';
        }

        var pagerBtns = document.getElementById('promo-pager-btns');
        if (!pagerBtns) {
            return;
        }
        if (rpp === 0 || totalPages <= 1) {
            pagerBtns.innerHTML = '';
            return;
        }

        var base = 'display:flex;align-items:center;justify-content:center;width:36px;height:36px;background:#fff;color:#374151;border:1px solid #d1d5db;font-size:13px;font-weight:500;cursor:pointer;text-decoration:none;';
        var active = 'display:flex;align-items:center;justify-content:center;width:36px;height:36px;background:#fff;color:#7f1d1d;border:1px solid #d1d5db;font-size:13px;font-weight:700;cursor:pointer;text-decoration:none;';
        var svgL = '<svg width="16" height="16" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="m15 19-7-7 7-7"/></svg>';
        var svgR = '<svg width="16" height="16" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="m9 5 7 7-7 7"/></svg>';
        var html = '';
        var prevDis = promoCurrentPage === 1 ? 'pointer-events:none;opacity:.4;' : '';
        html += '<a href="#" onclick="promoGoPage(' + (promoCurrentPage - 1) + ');return false;" style="' + base + 'border-radius:6px 0 0 6px;' + prevDis + '">' + svgL + '</a>';
        for (var p = 1; p <= totalPages; p++) {
            html += '<a href="#" onclick="promoGoPage(' + p + ');return false;" style="' + (p === promoCurrentPage ? active : base) + '"' + (p === promoCurrentPage ? ' aria-current="page"' : '') + '>' + p + '</a>';
        }
        var nextDis = promoCurrentPage === totalPages ? 'pointer-events:none;opacity:.4;' : '';
        html += '<a href="#" onclick="promoGoPage(' + (promoCurrentPage + 1) + ');return false;" style="' + base + 'border-radius:0 6px 6px 0;' + nextDis + '">' + svgR + '</a>';
        pagerBtns.innerHTML = html;
    }

    function promoGoPage(p) {
        var rpp = 5;
        var q = document.getElementById('promo-search') ? document.getElementById('promo-search').value.toLowerCase() : '';
        var st = document.getElementById('promo-filter-status') ? document.getElementById('promo-filter-status').value : '';
        var rl = document.getElementById('promo-filter-role') ? document.getElementById('promo-filter-role').value.toLowerCase() : '';
        var from = document.getElementById('promo-date-from') ? document.getElementById('promo-date-from').value : '';
        var to   = document.getElementById('promo-date-to')   ? document.getElementById('promo-date-to').value   : '';
        var matched = Array.from(document.querySelectorAll('.promo-row')).filter(function(row) {
            var matchDate = true;
            if (row.dataset.date) {
                if (from && row.dataset.date < from) matchDate = false;
                if (to   && row.dataset.date > to)   matchDate = false;
            }
            return (!q || row.dataset.text.includes(q)) && (!st || row.dataset.status === st) && (!rl || row.dataset.requested === rl) && matchDate;
        });
        var totalPages = Math.max(1, Math.ceil(matched.length / rpp));
        promoCurrentPage = Math.min(Math.max(1, p), totalPages);
        renderPromos();
    }

    function initialize() {
        readPageData();
        document.addEventListener('DOMContentLoaded', renderPromos);
        window.openRoleModal = openRoleModal;
        window.onUserSelect = onUserSelect;
        window.closeRoleModal = closeRoleModal;
        window.checkRoleSameWarning = checkRoleSameWarning;
        window.openPromoModal = openPromoModal;
        window.closePromoModal = closePromoModal;
        window.validatePromoForm = validatePromoForm;
        window.filterPromos = filterPromos;
        window.promoGoPage = promoGoPage;
        window.closeFlashModal = closeFlashModal;
        window.openPromoConfirm = openPromoConfirm;
        window.closePromoConfirm = closePromoConfirm;
    }

    initialize();
})();