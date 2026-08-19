var roleLabels = { user: 'Member', admin: 'Admin', super_admin: 'Super Admin' };

    function openGrantModal(userId, fullName, userRole) {
        var sel = document.getElementById('modal-user-select');
        var btn = document.getElementById('modal-submit-btn');
        var featureSel = document.getElementById('modal-feature-select');

        // Reset feature dropdown state
        if (featureSel) {
            featureSel.value = '';
            for (var i = 0; i < featureSel.options.length; i++) {
                featureSel.options[i].disabled = false;
                featureSel.options[i].text = featureSel.options[i].text.replace(' (already granted)', '');
            }
        }

        sel.value = userId || '';
        document.getElementById('modal-user-id').value = userId || '';
        if (userId) {
            onUserSelect(sel);
        } else {
            btn.disabled = true; btn.style.opacity = '';
        }
        document.getElementById('grantModal').classList.add('open');
    }

    function onUserSelect(sel) {
        var opt = sel.options[sel.selectedIndex];
        var btn = document.getElementById('modal-submit-btn');
        var featureSel = document.getElementById('modal-feature-select');
        document.getElementById('modal-user-id').value = opt.value;

        // Filter feature dropdown based on already-granted features
        if (opt.value && featureSel) {
            var granted = (typeof grantedFeaturesMap !== 'undefined' && grantedFeaturesMap[opt.value]) || [];
            var availableCount = 0;
            for (var i = 0; i < featureSel.options.length; i++) {
                var fOpt = featureSel.options[i];
                if (!fOpt.value) continue; // skip placeholder
                if (granted.indexOf(fOpt.value) !== -1) {
                    fOpt.disabled = true;
                    fOpt.text = fOpt.text.replace(' (already granted)', '') + ' (already granted)';
                } else {
                    fOpt.disabled = false;
                    fOpt.text = fOpt.text.replace(' (already granted)', '');
                    availableCount++;
                }
            }
            // Reset selection if currently selected option became disabled
            if (featureSel.value && granted.indexOf(featureSel.value) !== -1) {
                featureSel.value = '';
            }

            if (availableCount === 0) {
                btn.disabled = true;
                showAlreadyGrantedAlert(opt.text);
            } else {
                btn.disabled = false;
            }
        } else {
            // No user selected — reset feature dropdown
            if (featureSel) {
                for (var j = 0; j < featureSel.options.length; j++) {
                    featureSel.options[j].disabled = false;
                    featureSel.options[j].text = featureSel.options[j].text.replace(' (already granted)', '');
                }
            }
            btn.disabled = true;
        }
    }

    function showAlreadyGrantedAlert(userName) {
        // Reuse the flash modal pattern for a consistent look
        var existing = document.getElementById('grantDupModal');
        if (existing) existing.remove();
        var html = '<div id="grantDupModal" class="modal-backdrop" style="display:flex;" onclick="if(event.target===this)this.remove()">'
            + '<div class="modal-box" style="border-radius:18px;overflow:hidden;max-width:380px;">'
            + '<div class="modal-header"><h3 class="modal-title">Already Granted</h3>'
            + '<button type="button" onclick="document.getElementById(\'grantDupModal\').remove()" class="modal-close">&times;</button></div>'
            + '<div class="modal-body">'
            + '<div class="modal-icon" style="background:#fee2e2;color:#991b1b;">&#10005;</div>'
            + '<p style="text-align:center;font-size:14px;color:#374151;margin-top:10px;">All features have already been granted to <strong>' + userName + '</strong>. No additional features can be assigned.</p>'
            + '</div>'
            + '<div class="modal-footer"><button type="button" class="btn-primary" onclick="document.getElementById(\'grantDupModal\').remove()">OK</button></div>'
            + '</div></div>';
        document.body.insertAdjacentHTML('beforeend', html);
    }


    function closeGrantModal() {
        document.getElementById('grantModal').classList.remove('open');
    }

    function openReqConfirm(action, requestId, name, feature) {
        var modal = document.getElementById('reqConfirmModal');
        if (!modal) return;
        var isApprove   = action === 'approved';
        var isUnapprove = action === 'pending';
        var isUnreject  = action === 'unreject';

        var title   = isApprove ? 'Approve Request' : isUnapprove ? 'Unapprove Request' : isUnreject ? 'Unreject Request' : 'Reject Request';
        var icon    = isApprove ? '&#10003;' : isUnapprove ? '&#8635;' : isUnreject ? '&#8635;' : '&#10005;';
        var bg      = isApprove ? '#dcfce7'  : isUnapprove ? '#fef3c7' : isUnreject ? '#ffedd5' : '#fee2e2';
        var fg      = isApprove ? '#166534'  : isUnapprove ? '#92400e' : isUnreject ? '#c2410c' : '#991b1b';
        var msg     = isApprove   ? 'Are you sure you want to approve the "' + feature + '" access request for ' + name + '?'
                    : isUnapprove ? 'Are you sure you want to unapprove the "' + feature + '" access request for ' + name + '? This will revert it to pending.'
                    : isUnreject  ? 'Are you sure you want to unreject the "' + feature + '" access request for ' + name + '? This will revert it to pending.'
                    : 'Are you sure you want to reject the "' + feature + '" access request for ' + name + '?';
        var btnText = isApprove ? 'Approve' : isUnapprove ? 'Unapprove' : isUnreject ? 'Unreject' : 'Reject';
        var btnBg   = isApprove ? '#059669' : isUnapprove ? '#d97706'  : isUnreject ? '#ea580c'  : '#dc2626';

        document.getElementById('reqConfirmTitle').textContent = title;
        document.getElementById('reqConfirmIcon').innerHTML = icon;
        document.getElementById('reqConfirmIcon').style.background = bg;
        document.getElementById('reqConfirmIcon').style.color = fg;
        document.getElementById('reqConfirmMsg').textContent = msg;
        document.getElementById('reqConfirmRequestId').value = requestId;
        document.getElementById('reqConfirmAction').value = action;
        var btn = document.getElementById('reqConfirmBtn');
        btn.style.background = btnBg;
        btn.textContent = btnText;
        modal.style.display = 'flex';
    }

    function openChangeRoleModal(requestId, name, currentRole) {
        var modal = document.getElementById('changeRoleModal');
        if (!modal) return;
        document.getElementById('changeRoleMsg').textContent = 'Change role for ' + name + ' (current: ' + currentRole + ')';
        document.getElementById('changeRoleRequestId').value = requestId;
        var sel = document.getElementById('changeRoleSelect');
        // Pre-select current role
        for (var i = 0; i < sel.options.length; i++) {
            sel.options[i].selected = sel.options[i].value === currentRole;
        }
        modal.style.display = 'flex';
    }

    function closeChangeRoleModal() {
        var modal = document.getElementById('changeRoleModal');
        if (modal) modal.style.display = 'none';
    }

    function closeReqConfirm() {
        var modal = document.getElementById('reqConfirmModal');
        if (modal) modal.style.display = 'none';
    }

    function clearRequestModalErrors() {
        ['requested_feature', 'message'].forEach(function(id) {
            var el = document.getElementById(id);
            if (el) el.classList.remove('form-error');
        });
        ['req-err-feature', 'req-err-message'].forEach(function(id) {
            var el = document.getElementById(id);
            if (el) el.textContent = '';
        });
    }

    function openRequestModal() {
        clearRequestModalErrors();
        var form = document.querySelector('#requestModal form');
        if (form) form.reset();
        document.getElementById('requestModal').classList.add('open');
    }
    function closeRequestModal() {
        document.getElementById('requestModal').classList.remove('open');
        clearRequestModalErrors();
    }

    function reqShowErr(inputId, errId, msg) {
        var inp = document.getElementById(inputId);
        var err = document.getElementById(errId);
        if (!err) return;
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

        if (!val_requested) {
            errors.push({ id: 'requested_feature', errId: 'req-err-feature', msg: 'Please select a feature.' });
        }
        if (!val_message || val_message.trim() === '') {
            errors.push({ id: 'message', errId: 'req-err-message', msg: 'This field is required.' });
        } else if (/^\s+$/.test(val_message)) {
            errors.push({ id: 'message', errId: 'req-err-message', msg: 'Cannot be whitespace only.' });
        } else if (/^\s/.test(val_message)) {
            errors.push({ id: 'message', errId: 'req-err-message', msg: 'Must not start with a space.' });
        } else if (/\s$/.test(val_message)) {
            errors.push({ id: 'message', errId: 'req-err-message', msg: 'Must not end with a space.' });
        } else if (val_message.trim().length < 10) {
            errors.push({ id: 'message', errId: 'req-err-message', msg: 'Please explain with at least 10 characters.' });
        }

        if (errors.length > 0) {
            if (event) event.preventDefault();
            errors.forEach(function(err) { reqShowErr(err.id, err.errId, err.msg); });
            return false;
        }
        return true;
    }

    function onFeatureSelect(sel) {
        var userId = document.getElementById('modal-user-id').value;
        var btn = document.getElementById('modal-submit-btn');
        var granted = (typeof grantedFeaturesMap !== 'undefined' && userId && grantedFeaturesMap[userId]) || [];
        if (!sel.value || granted.indexOf(sel.value) !== -1) {
            btn.disabled = true;
        } else {
            btn.disabled = false;
        }
    }

    window.openGrantModal = openGrantModal;
    window.onUserSelect = onUserSelect;
    window.onFeatureSelect = onFeatureSelect;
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