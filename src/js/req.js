var roleLabels = { user: 'Member', admin: 'Admin', super_admin: 'Super Admin' };

    function openGrantModal(userId, fullName, userRole) {
        var sel = document.getElementById('modal-user-select');
        var btn = document.getElementById('modal-submit-btn');
        sel.value = userId || '';
        document.getElementById('modal-user-id').value = userId || '';
        if (userId) {
            updateModalInfo(fullName, userRole);
            btn.disabled = false; btn.style.opacity = '1';
        } else {
            document.getElementById('modal-user-info').style.display = 'none';
            btn.disabled = true; btn.style.opacity = '0.5';
        }
        document.getElementById('grantModal').style.display = 'flex';
    }

    function onUserSelect(sel) {
        var opt = sel.options[sel.selectedIndex];
        var btn = document.getElementById('modal-submit-btn');
        document.getElementById('modal-user-id').value = opt.value;
        if (opt.value) {
            updateModalInfo(opt.dataset.name, opt.dataset.role);
            btn.disabled = false; btn.style.opacity = '1';
        } else {
            document.getElementById('modal-user-info').style.display = 'none';
            btn.disabled = true; btn.style.opacity = '0.5';
        }
    }

    function updateModalInfo(name, role) {
        var initials = (name || '?').split(' ').map(function(w){ return w.charAt(0); }).slice(0,2).join('').toUpperCase();
        document.getElementById('modal-initials').textContent = initials;
        document.getElementById('modal-name').textContent = name || '';
        document.getElementById('modal-user-role').textContent = 'Role: ' + (roleLabels[role] || role);
        document.getElementById('modal-user-info').style.display = 'flex';
    }

    function closeGrantModal() {
        document.getElementById('grantModal').style.display = 'none';
    }

    function openRequestModal() {
        document.getElementById('requestModal').style.display = 'flex';
    }
    function closeRequestModal() {
        document.getElementById('requestModal').style.display = 'none';
    }
   
    var reqCurrentPage = 1;

    function filterRequests() {
        reqCurrentPage = 1;
        renderRequests();
    }

    function renderRequests() {
        var q   = (document.getElementById('req-search') ? document.getElementById('req-search').value.toLowerCase() : '');
        var st  = (document.getElementById('req-filter-status') ? document.getElementById('req-filter-status').value : '');
        var rpp = parseInt((document.getElementById('req-rows-per-page') ? document.getElementById('req-rows-per-page').value : '5'));
        var rows = Array.from(document.querySelectorAll('.req-row'));

        var matched = rows.filter(function(row) {
            var matchQ  = !q  || row.dataset.text.includes(q);
            var matchSt = !st || row.dataset.status === st;
            return matchQ && matchSt;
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

        // Update the top label
        var lbl = document.getElementById('req-rpp-label');
        if (lbl) lbl.textContent = 'Rows per page: ' + (rpp === 0 ? 'All' : rpp);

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
        var rpp = parseInt(document.getElementById('req-rows-per-page').value);
        var q   = document.getElementById('req-search') ? document.getElementById('req-search').value.toLowerCase() : '';
        var st  = document.getElementById('req-filter-status') ? document.getElementById('req-filter-status').value : '';
        var matched = Array.from(document.querySelectorAll('.req-row')).filter(function(row) {
            return (!q || row.dataset.text.includes(q)) && (!st || row.dataset.status === st);
        });
        var totalPages = Math.max(1, Math.ceil(matched.length / rpp));
        reqCurrentPage = Math.min(Math.max(1, p), totalPages);
        renderRequests();
    }

    document.addEventListener('DOMContentLoaded', function() { renderRequests(); });