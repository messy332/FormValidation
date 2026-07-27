var allClasses = [];
var filtered   = [];
var deleteId   = null;
var editMode   = false;
var currentPage = 1;
var perPage     = 5;

function fmtTime(t) {
    if (!t) return '';
    var p = t.split(':'), h = parseInt(p[0]), m = p[1];
    return (h % 12 || 12) + ':' + m + ' ' + (h >= 12 ? 'PM' : 'AM');
}

function load() {
    fetch('../../db/db_classes.php?action=list')
        .then(function(r) { return r.json(); })
        .then(function(d) {
            if (d.status !== 'success') {
                document.getElementById('classes-tbody').innerHTML =
                    '<tr><td colspan="9" style="padding:40px;text-align:center;color:#dc2626;">Error: ' + esc(d.message || 'Failed to load classes.') + '</td></tr>';
                return;
            }
            allClasses = d.classes;
            applyFilters();
        })
        .catch(function(e) {
            document.getElementById('classes-tbody').innerHTML =
                '<tr><td colspan="9" style="padding:40px;text-align:center;color:#dc2626;">Network error loading classes.</td></tr>';
        });
}

function applyFilters() {
    var q      = document.getElementById('search').value.toLowerCase();
    var status = document.getElementById('filter-status').value;
    var day    = document.getElementById('filter-day').value;
    filtered = allClasses.filter(function(c) {
        var matchQ      = (c.class_name + c.coach_name + c.schedule_day).toLowerCase().includes(q);
        var matchStatus = status === '' || String(c.is_active) === status;
        var matchDay    = day === '' || c.schedule_day === day;
        return matchQ && matchStatus && matchDay;
    });
    currentPage = 1;
    renderPage();
}

function renderPage() {
    var total = filtered.length;
    var pages = Math.ceil(total / perPage) || 1;
    if (currentPage > pages) currentPage = pages;
    var start = (currentPage - 1) * perPage;
    var slice = filtered.slice(start, start + perPage);

    document.getElementById('result-count').textContent = total + ' result' + (total !== 1 ? 's' : '');
    document.getElementById('page-info').textContent =
        'Showing ' + (total ? start + 1 : 0) + '–' + Math.min(start + perPage, total) + ' of ' + total;

    renderTable(slice, start);
    renderPagination(pages);
}

function renderPagination(pages) {
    var btns = document.getElementById('page-btns');
    var base   = 'display:flex;align-items:center;justify-content:center;width:36px;height:36px;background:#fff;color:#374151;border:1px solid #d1d5db;font-size:13px;font-weight:500;cursor:pointer;text-decoration:none;border-radius:0;';
    var active = 'display:flex;align-items:center;justify-content:center;width:36px;height:36px;background:#fff;color:#7f1d1d;border:1px solid #d1d5db;font-size:13px;font-weight:700;cursor:pointer;text-decoration:none;border-radius:0;';
    var svgL   = '<svg width="16" height="16" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="m15 19-7-7 7-7"/></svg>';
    var svgR   = '<svg width="16" height="16" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="m9 5 7 7-7 7"/></svg>';
    var html = '<ul style="display:flex;list-style:none;margin:0;padding:0;">';
    var prevDis = currentPage === 1 ? 'pointer-events:none;opacity:.4;' : '';
    html += '<li><a href="#" onclick="currentPage--;renderPage();return false;" style="' + base + 'border-radius:6px 0 0 6px;' + prevDis + '">' + svgL + '</a></li>';
    for (var i = 1; i <= pages; i++) {
        html += '<li><a href="#" onclick="currentPage=' + i + ';renderPage();return false;" style="' + (i === currentPage ? active : base) + '"' + (i === currentPage ? ' aria-current="page"' : '') + '>' + i + '</a></li>';
    }
    var nextDis = currentPage === pages ? 'pointer-events:none;opacity:.4;' : '';
    html += '<li><a href="#" onclick="currentPage++;renderPage();return false;" style="' + base + 'border-radius:0 6px 6px 0;' + nextDis + '">' + svgR + '</a></li>';
    html += '</ul>';
    btns.innerHTML = html;
}

function renderTable(list, offset) {
    var tbody = document.getElementById('classes-tbody');
    if (!list.length) {
        tbody.innerHTML = '<tr><td colspan="9" style="padding:40px;text-align:center;color:#9ca3af;">No classes found.</td></tr>';
        return;
    }
    var html = '';
    list.forEach(function(c, i) {
        var isActive  = parseInt(c.is_active);
        var slots     = parseInt(c.max_slots);
        var enrolled  = parseInt(c.enrolled_count || 0);
        var slotLeft  = slots - enrolled;
        html +=
            '<tr style="border-bottom:1px solid #f3f4f6;" onmouseover="this.style.background=\'#f9fafb\'" onmouseout="this.style.background=\'#fff\'">' +
                '<td style="padding:12px 16px;color:#9ca3af;">' + (offset + i + 1) + '</td>' +
                '<td style="padding:12px 16px;font-weight:600;color:#111827;">' + esc(c.class_name) + '</td>' +
                '<td style="padding:12px 16px;color:#374151;">' + esc(c.coach_name) + '</td>' +
                '<td style="padding:12px 16px;color:#374151;">' + esc(c.schedule_day) + '</td>' +
                '<td style="padding:12px 16px;color:#374151;white-space:nowrap;">' + fmtTime(c.schedule_time) + ' – ' + fmtTime(c.schedule_end_time) + '</td>' +
                '<td style="padding:12px 16px;text-align:center;color:#374151;">' + slots + '</td>' +
                '<td style="padding:12px 16px;text-align:center;">' +
                    '<button onclick="showEnrollees(' + c.id + ', event)" style="background:none;border:none;cursor:pointer;font-weight:600;color:' + (slotLeft <= 3 ? '#dc2626' : '#1d4ed8') + ';text-decoration:underline;font-size:13px;">' + enrolled + ' / ' + slots + '</button>' +
                '</td>' +
                '<td style="padding:12px 16px;text-align:center;">' +
                    (isActive ? '<span class="badge-active">Active</span>' : '<span class="badge-inactive">Inactive</span>') +
                '</td>' +
                '<td style="padding:12px 16px;text-align:center;">' +
                    '<div style="display:flex;gap:6px;justify-content:center;">' +
                        '<button onclick="viewClass(' + c.id + ')" style="background:#1d4ed8;color:#fff;border:none;border-radius:6px;padding:5px 10px;font-size:12px;font-weight:600;cursor:pointer;">View</button>' +
                        '<button onclick="editClass(' + c.id + ')" style="background:#16a34a;color:#fff;border:none;border-radius:6px;padding:5px 10px;font-size:12px;font-weight:600;cursor:pointer;">Edit</button>' +
                        '<button onclick="askDelete(' + c.id + ',\'' + esc(c.class_name) + '\')" style="background:#dc2626;color:#fff;border:none;border-radius:6px;padding:5px 10px;font-size:12px;font-weight:600;cursor:pointer;">Delete</button>' +
                    '</div>' +
                '</td>' +
            '</tr>';
    });
    tbody.innerHTML = html;
}

/* ---- ADD ---- */
function openAdd() {
    editMode = false;
    document.getElementById('modal-title').textContent = 'Add New Class';
    document.getElementById('f-id').value    = '';
    document.getElementById('f-name').value  = '';
    document.getElementById('f-coach').value = '';
    document.getElementById('f-day').value   = 'Monday';
    document.getElementById('f-start').value = '06:00';
    document.getElementById('f-end').value   = '07:00';
    document.getElementById('f-slots').value = '20';
    document.getElementById('f-active').value = '1';
    document.getElementById('f-desc').value  = '';
    document.getElementById('f-client-id').value = '';
    document.getElementById('enroll-section').style.display = '';
    loadMemberOptions();
    openModal('form-modal');
}

function loadMemberOptions() {
    var sel = document.getElementById('f-client-id');
    sel.innerHTML = '<option value="">-- Select a member --</option>';
    fetch('../../db/db_classes.php?action=search_users&q=')
        .then(function(r) { return r.json(); })
        .then(function(d) {
            if (!d.users) return;
            d.users.forEach(function(u) {
                var opt = document.createElement('option');
                opt.value = u.id;
                opt.textContent = u.first_name + ' ' + u.last_name + ' (' + u.username + ')';
                sel.appendChild(opt);
            });
        });
}

/* ---- EDIT ---- */
function editClass(id) {
    fetch('../../db/db_classes.php?action=get&id=' + id)
        .then(function(r) { return r.json(); })
        .then(function(d) {
            if (d.status !== 'success') return;
            var c = d.class;
            editMode = true;
            document.getElementById('modal-title').textContent = 'Edit Class';
            document.getElementById('f-id').value     = c.id;
            document.getElementById('f-name').value   = c.class_name;
            document.getElementById('f-coach').value  = c.coach_name;
            document.getElementById('f-day').value    = c.schedule_day;
            document.getElementById('f-start').value  = (c.schedule_time || '').substring(0,5);
            document.getElementById('f-end').value    = (c.schedule_end_time || '').substring(0,5);
            document.getElementById('f-slots').value  = c.max_slots;
            document.getElementById('f-active').value = c.is_active;
            document.getElementById('f-desc').value   = c.description || '';
            document.getElementById('enroll-section').style.display = 'none';
            openModal('form-modal');
        });
}

function submitForm() {
    var payload = {
        id:               document.getElementById('f-id').value,
        class_name:       document.getElementById('f-name').value.trim(),
        coach_name:       document.getElementById('f-coach').value.trim(),
        schedule_day:     document.getElementById('f-day').value,
        schedule_time:    document.getElementById('f-start').value + ':00',
        schedule_end_time:document.getElementById('f-end').value + ':00',
        max_slots:        parseInt(document.getElementById('f-slots').value) || 20,
        is_active:        parseInt(document.getElementById('f-active').value),
        description:      document.getElementById('f-desc').value.trim(),
    };
    if (!payload.class_name) { showToast('Class name is required.', 'error'); return; }
    var url = editMode ? '../../db/db_classes.php?action=edit' : '../../db/db_classes.php?action=add';
    fetch(url, { method:'POST', headers:{'Content-Type':'application/json'}, body:JSON.stringify(payload) })
        .then(function(r) { return r.json(); })
        .then(function(d) {
            showToast(d.message, d.status === 'success' ? 'success' : 'error');
            if (d.status === 'success') {
                closeModal('form-modal');
                // If adding and a client was selected, enroll them
                if (!editMode) {
                    var clientId = document.getElementById('f-client-id').value;
                    if (clientId) {
                        // Re-fetch list to get the new class id, then enroll
                        fetch('../../db/db_classes.php?action=list')
                            .then(function(r) { return r.json(); })
                            .then(function(ld) {
                                if (ld.status !== 'success') { load(); return; }
                                var newest = ld.classes.reduce(function(a, b) { return a.id > b.id ? a : b; });
                                fetch('../../db/db_classes.php?action=enroll', {
                                    method:'POST', headers:{'Content-Type':'application/json'},
                                    body: JSON.stringify({ class_id: newest.id, user_id: parseInt(clientId) })
                                })
                                .then(function(r) { return r.json(); })
                                .then(function(ed) { showToast(ed.message, ed.status === 'success' ? 'success' : 'error'); load(); });
                            });
                        return;
                    }
                }
                load();
            }
        });
}




/* ---- VIEW ---- */
function viewClass(id) {
    fetch('../../db/db_classes.php?action=get&id=' + id)
        .then(function(r) { return r.json(); })
        .then(function(d) {
            if (d.status !== 'success') return;
            var c = d.class;
            document.getElementById('view-name').textContent = c.class_name;
            document.getElementById('view-status').innerHTML =
                parseInt(c.is_active) ? '<span class="badge-active">Active</span>' : '<span class="badge-inactive">Inactive</span>';

            fetch('../../db/db_classes.php?action=enrollees&id=' + id)
                .then(function(r) { return r.json(); })
                .then(function(ed) {
                    var enrolleeHtml = '';
                    if (ed.enrollees && ed.enrollees.length) {
                        var names = ed.enrollees.map(function(u) {
                            return '<div style="padding:5px 0;border-bottom:1px solid #f3f4f6;display:flex;align-items:center;gap:8px;">' +
                                '<span style="width:28px;height:28px;border-radius:50%;background:#7f1d1d;color:#fff;display:inline-flex;align-items:center;justify-content:center;font-size:11px;font-weight:700;flex-shrink:0;">' +
                                    esc((u.first_name.charAt(0) + u.last_name.charAt(0)).toUpperCase()) +
                                '</span>' +
                                '<span style="color:#111827;font-weight:600;">' + esc(u.first_name + ' ' + u.last_name) + '</span>' +
                                '<span style="color:#9ca3af;font-size:12px;">@' + esc(u.username) + '</span>' +
                            '</div>';
                        }).join('');
                        enrolleeHtml = '<div style="padding:8px 0;">' +
                            '<div style="font-weight:600;color:#6b7280;min-width:100px;margin-bottom:6px;">Enrolled (' + ed.enrollees.length + ')</div>' +
                            '<div style="max-height:160px;overflow-y:auto;">' + names + '</div>' +
                        '</div>';
                    } else {
                        enrolleeHtml = row('Enrolled', 'No clients enrolled yet.');
                    }
                    document.getElementById('view-body').innerHTML =
                        row('Coach', c.coach_name) +
                        row('Day', c.schedule_day) +
                        row('Time', fmtTime(c.schedule_time) + ' – ' + fmtTime(c.schedule_end_time)) +
                        row('Max Slots', c.max_slots) +
                        row('Description', c.description || '—') +
                        enrolleeHtml;
                    openModal('view-modal');
                });
        });
}

function row(label, val) {
    return '<div style="display:flex;gap:8px;padding:8px 0;border-bottom:1px solid #f3f4f6;">' +
        '<span style="font-weight:600;min-width:100px;color:#6b7280;">' + label + '</span>' +
        '<span>' + esc(String(val)) + '</span></div>';
}

/* ---- DELETE ---- */
function askDelete(id, name) {
    deleteId = id;
    document.getElementById('del-msg').textContent = 'Move "' + name + '" to archive? You can restore it later.';
    openModal('del-modal');
}

function confirmDelete() {
    if (!deleteId) return;
    fetch('../../db/db_classes.php?action=delete', {
        method:'POST', headers:{'Content-Type':'application/json'}, body:JSON.stringify({id: deleteId})
    })
    .then(function(r) { return r.json(); })
    .then(function(d) {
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
    setTimeout(function() { t.style.display = 'none'; }, 3000);
}

function esc(s) {
    return String(s == null ? '' : s)
        .replace(/&/g,'&amp;').replace(/</g,'&lt;').replace(/>/g,'&gt;')
        .replace(/"/g,'&quot;').replace(/'/g,'&#39;');
}

/* ---- ENROLLEES POPOVER ---- */
function showEnrollees(classId, event) {
    var existing = document.getElementById('enrollee-popover');
    if (existing) existing.remove();

    var pop = document.createElement('div');
    pop.id = 'enrollee-popover';
    pop.style.cssText = 'position:fixed;z-index:9997;background:#fff;border:1px solid #e5e7eb;border-radius:10px;box-shadow:0 8px 32px rgba(0,0,0,.15);padding:14px 16px;min-width:220px;max-width:300px;max-height:260px;overflow-y:auto;font-size:13px;';
    pop.innerHTML = '<div style="color:#6b7280;font-size:12px;">Loading...</div>';

    var x = event.clientX, y = event.clientY;
    pop.style.left = (x + 10) + 'px';
    pop.style.top  = (y + 10) + 'px';
    document.body.appendChild(pop);

    setTimeout(function() {
        document.addEventListener('click', function handler(e) {
            if (!pop.contains(e.target)) { pop.remove(); document.removeEventListener('click', handler); }
        });
    }, 0);

    fetch('../../db/db_classes.php?action=enrollees&id=' + classId)
        .then(function(r) { return r.json(); })
        .then(function(d) {
            if (!d.enrollees || !d.enrollees.length) {
                pop.innerHTML = '<div style="color:#9ca3af;font-size:13px;">No clients enrolled yet.</div>';
                return;
            }
            var html = '<div style="font-weight:700;color:#111827;margin-bottom:8px;">Enrolled Clients (' + d.enrollees.length + ')</div>';
            d.enrollees.forEach(function(u) {
                html += '<div style="display:flex;align-items:center;gap:8px;padding:5px 0;border-bottom:1px solid #f3f4f6;">' +
                    '<span style="width:26px;height:26px;border-radius:50%;background:#7f1d1d;color:#fff;display:inline-flex;align-items:center;justify-content:center;font-size:10px;font-weight:700;flex-shrink:0;">' +
                        esc((u.first_name.charAt(0) + u.last_name.charAt(0)).toUpperCase()) +
                    '</span>' +
                    '<div><div style="font-weight:600;color:#111827;line-height:1.3;">' + esc(u.first_name + ' ' + u.last_name) + '</div>' +
                    '<div style="color:#9ca3af;font-size:11px;">@' + esc(u.username) + '</div></div>' +
                '</div>';
            });
            pop.innerHTML = html;
        });
}

load();