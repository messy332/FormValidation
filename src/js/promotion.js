(function () {
    'use strict';

    var currentPage = 1;
    var ROWS_PER_PAGE = 5;

    // Flash modal
    function closeFlashModal() {
        var m = document.getElementById('flashModal');
        if (m) m.style.display = 'none';
    }

    // Revoke confirm modal
    function openRevokeConfirm(userId, name, currentRole) {
        var labels = { super_admin: 'Super Admin', admin: 'Admin', user: 'Member' };
        document.getElementById('revokeMsg').textContent =
            'This will revoke the "' + (labels[currentRole] || currentRole) + '" role from ' + name + ' and demote them to Member. Are you sure?';
        document.getElementById('revokeUserId').value = userId;
        document.getElementById('revokeModal').style.display = 'flex';
    }

    function closeRevokeConfirm() {
        var m = document.getElementById('revokeModal');
        if (m) m.style.display = 'none';
    }

    // Promote / change role modal
    function openRoleModal() {
        var sel = document.getElementById('modal-user-select');
        if (sel) sel.value = '';
        var uid = document.getElementById('modal-user-id');
        if (uid) uid.value = '';
        var btn = document.getElementById('modal-submit-btn');
        if (btn) btn.disabled = true;
        var warn = document.getElementById('modal-role-warn');
        if (warn) { warn.textContent = ''; warn.style.display = 'none'; }
        document.getElementById('roleModal').style.display = 'flex';
    }

    function closeRoleModal() {
        document.getElementById('roleModal').style.display = 'none';
    }

    function onUserSelect(sel) {
        if (!sel) return;
        var opt = sel.options[sel.selectedIndex];
        var btn = document.getElementById('modal-submit-btn');
        document.getElementById('modal-user-id').value = opt.value;
        if (opt.value) {
            var roleSel = document.getElementById('modal-role-select');
            if (roleSel) roleSel.value = opt.dataset.role || '';
            if (btn) btn.disabled = false;
        } else {
            if (btn) btn.disabled = true;
        }
        checkRoleSameWarning();
    }

    function checkRoleSameWarning() {
        var userSel = document.getElementById('modal-user-select');
        var roleSel = document.getElementById('modal-role-select');
        var warn    = document.getElementById('modal-role-warn');
        var btn     = document.getElementById('modal-submit-btn');
        if (!userSel || !roleSel || !warn) return;
        var opt = userSel.options[userSel.selectedIndex];
        var same = opt && opt.value && opt.dataset.role === roleSel.value;
        if (same) {
            warn.textContent = 'User already has this role. Select a different one.';
            warn.style.display = 'block';
            if (btn) btn.disabled = true;
        } else {
            warn.textContent = '';
            warn.style.display = 'none';
            if (btn && userSel.value) btn.disabled = false;
        }
    }

    // Filter + paginate
    function filterPromos() {
        currentPage = 1;
        renderPromos();
    }

    function renderPromos() {
        var q  = ((document.getElementById('promo-search') || {}).value || '').toLowerCase();
        var rl = (document.getElementById('promo-filter-role') || {}).value || '';
        var rows = Array.from(document.querySelectorAll('.promo-row'));

        var matched = rows.filter(function (row) {
            return (!q || row.dataset.text.includes(q)) && (!rl || row.dataset.role === rl);
        });

        var total      = matched.length;
        var totalPages = Math.max(1, Math.ceil(total / ROWS_PER_PAGE));
        if (currentPage > totalPages) currentPage = totalPages;

        rows.forEach(function (r) { r.style.display = 'none'; });
        matched.forEach(function (r, i) {
            var start = (currentPage - 1) * ROWS_PER_PAGE;
            if (i >= start && i < start + ROWS_PER_PAGE) r.style.display = '';
        });

        var info = document.getElementById('promo-page-info');
        if (info) info.textContent = 'Page ' + currentPage + ' of ' + totalPages + ' (' + total + ' user' + (total !== 1 ? 's' : '') + ')';

        var pager = document.getElementById('promo-pager-btns');
        if (!pager) return;
        if (totalPages <= 1) { pager.innerHTML = ''; return; }

        var base   = 'display:flex;align-items:center;justify-content:center;width:36px;height:36px;background:#fff;color:#374151;border:1px solid #d1d5db;font-size:13px;font-weight:500;cursor:pointer;text-decoration:none;';
        var active = 'display:flex;align-items:center;justify-content:center;width:36px;height:36px;background:#fff;color:#7f1d1d;border:1px solid #d1d5db;font-size:13px;font-weight:700;cursor:pointer;text-decoration:none;';
        var svgL = '<svg width="16" height="16" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="m15 19-7-7 7-7"/></svg>';
        var svgR = '<svg width="16" height="16" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="m9 5 7 7-7 7"/></svg>';
        var html = '';
        html += '<a href="#" onclick="promoGoPage(' + (currentPage - 1) + ');return false;" style="' + base + 'border-radius:6px 0 0 6px;' + (currentPage === 1 ? 'pointer-events:none;opacity:.4;' : '') + '">' + svgL + '</a>';
        for (var p = 1; p <= totalPages; p++) {
            html += '<a href="#" onclick="promoGoPage(' + p + ');return false;" style="' + (p === currentPage ? active : base) + '">' + p + '</a>';
        }
        html += '<a href="#" onclick="promoGoPage(' + (currentPage + 1) + ');return false;" style="' + base + 'border-radius:0 6px 6px 0;' + (currentPage === totalPages ? 'pointer-events:none;opacity:.4;' : '') + '">' + svgR + '</a>';
        pager.innerHTML = html;
    }

    function promoGoPage(p) {
        var q  = ((document.getElementById('promo-search') || {}).value || '').toLowerCase();
        var rl = (document.getElementById('promo-filter-role') || {}).value || '';
        var matched = Array.from(document.querySelectorAll('.promo-row')).filter(function (r) {
            return (!q || r.dataset.text.includes(q)) && (!rl || r.dataset.role === rl);
        });
        var totalPages = Math.max(1, Math.ceil(matched.length / ROWS_PER_PAGE));
        currentPage = Math.min(Math.max(1, p), totalPages);
        renderPromos();
    }

    document.addEventListener('DOMContentLoaded', renderPromos);
    window.closeFlashModal    = closeFlashModal;
    window.openRevokeConfirm  = openRevokeConfirm;
    window.closeRevokeConfirm = closeRevokeConfirm;
    window.openRoleModal      = openRoleModal;
    window.closeRoleModal     = closeRoleModal;
    window.onUserSelect       = onUserSelect;
    window.checkRoleSameWarning = checkRoleSameWarning;
    window.filterPromos       = filterPromos;
    window.promoGoPage        = promoGoPage;
})();
