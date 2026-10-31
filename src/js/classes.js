var allClasses = [];
var filtered   = [];
var deleteId   = null;
var deleteName = '';
var editMode   = false;
var currentPage = 1;
var perPage     = 5;

function changeClassLimit(val) {
    perPage = val === 'all' ? Infinity : parseInt(val, 10);
    currentPage = 1;
    renderPage();
}

function buildClassLimitOptions(total) {
    var sel = document.getElementById('classRowsPerPage');
    if (!sel) return;
    var current = perPage === Infinity ? 'all' : String(perPage);
    var ceiling = Math.ceil(total / 5) * 5;
    if (ceiling < 5) ceiling = 5;
    var html = '';
    for (var n = 5; n <= ceiling; n += 5) {
        html += '<option value="' + n + '"' + (current === String(n) ? ' selected' : '') + '>' + n + '</option>';
    }
    html += '<option value="all"' + (current === 'all' ? ' selected' : '') + '>All</option>';
    sel.innerHTML = html;
}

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
    var from   = document.getElementById('filter-date-from').value;
    var to     = document.getElementById('filter-date-to').value;
    filtered = allClasses.filter(function(c) {
        var matchQ      = (String(c.id) + c.class_name + c.coach_name + c.schedule_day).toLowerCase().includes(q);
        var matchStatus = status === '' || String(c.is_active) === status;
        var matchDay    = day === '' || c.schedule_day === day;
        var matchDate   = true;
        if (c.created_at) {
            var d = c.created_at.substring(0, 10);
            if (from && d < from) matchDate = false;
            if (to   && d > to)   matchDate = false;
        }
        return matchQ && matchStatus && matchDay && matchDate;
    });
    currentPage = 1;
    buildClassLimitOptions(filtered.length);
    renderPage();
}

function renderPage() {
    var total = filtered.length;
    var limit = perPage === Infinity ? (total || 1) : perPage;
    var pages = Math.ceil(total / limit) || 1;
    if (currentPage > pages) currentPage = pages;
    var start = (currentPage - 1) * limit;
    var slice = filtered.slice(start, start + limit);

    document.getElementById('result-count').textContent = total + ' result' + (total !== 1 ? 's' : '');
    document.getElementById('page-info').textContent =
        'Showing ' + (total ? start + 1 : 0) + '–' + Math.min(start + limit, total) + ' of ' + total;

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
                    (isActive ? '<span class="badge-active">Active</span>' : '<span class="badge-inactive">Blocked</span>') +
                '</td>' +
                '<td style="padding:12px 16px;text-align:center;">' +
                    '<details class="user-action-menu">' +
                        '<summary class="user-action-toggle" aria-label="Actions" title="Actions"></summary>' +
                        '<div class="user-action-list">' +
                        '<button class="is-view" onclick="viewClass(' + c.id + ')">View</button>' +
                        ((!window.classGrants || window.classGrants.canEdit)
                            ? '<button class="is-edit" onclick="editClass(' + c.id + ')">Edit</button>'
                            : '') +
                        ((!window.classGrants || window.classGrants.canDelete)
                            ? (sessionRole === 'super_admin' || (window.classGrants && window.classGrants.canDeletePermanently)
                                ? '<button class="is-danger" data-action="delete" data-id="' + c.id + '" data-name="' + esc(c.class_name) + '">Delete</button>'
                                : '<button class="is-danger" data-action="delete-request" data-id="' + c.id + '" data-name="' + esc(c.class_name) + '">Delete</button>')
                            : '') +
                        '</div>' +
                    '</details>' +
                '</td>' +
            '</tr>';
    });
    tbody.innerHTML = html;
}

function clearFormErrors() {
    document.querySelectorAll('#form-modal .af-err').forEach(function(el) {
        el.textContent = ''; el.classList.remove('visible');
    });
    document.querySelectorAll('#form-modal .af-input').forEach(function(el) {
        el.classList.remove('form-error');
    });
}

function showInputError(inputId, errId, msg) {
    var inp = document.getElementById(inputId);
    var err = document.getElementById(errId);
    if (inp) inp.classList.add('form-error');
    if (err) { err.textContent = msg; err.classList.add('visible'); }
    if (inp) {
        inp.oninput = function() {
            inp.classList.remove('form-error');
            if (err) { err.textContent = ''; err.classList.remove('visible'); }
            inp.oninput = null;
        };
        inp.onchange = function() {
            inp.classList.remove('form-error');
            if (err) { err.textContent = ''; err.classList.remove('visible'); }
            inp.onchange = null;
        };
    }
}

/* ---- ADD ---- */
function openAdd() {
    editMode = false;
    clearFormErrors();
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
            clearFormErrors();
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
    var V = window.Validation || {};
    var spaces_only          = V.spaces_only          || /^\s+$/;
    var repeat_seq           = V.repeat_seq           || /(.)\1{3,}/;
    var lead_space           = V.lead_space           || /^\s/;
    var trailing_space       = V.trailing_space       || /\s$/;
    var double_space         = V.double_space         || /  /;
    var cons_spaces          = V.cons_spaces          || /\s{2,}/;
    var digit                = V.digit                || /\d/;
    var consecutive_letters  = V.consecutive_letters  || /(.)\1\1/;
    var start_with_lowercase = V.start_with_lowercase || /(?<=[A-Z][a-z]* )[a-z]/;
    var consecutive_hyphens  = V.consecutive_hyphens  || /--/;

    clearFormErrors();

    var nameVal   = document.getElementById('f-name').value;
    var coachVal  = document.getElementById('f-coach').value;
    var dayVal    = document.getElementById('f-day').value;
    var startVal  = document.getElementById('f-start').value;
    var endVal    = document.getElementById('f-end').value;
    var slotsVal  = document.getElementById('f-slots').value;
    var activeVal = document.getElementById('f-active').value;
    var descVal   = document.getElementById('f-desc').value;

    var checks = [
        // Class Name
        { id: 'f-name', errId: 'f-err-name', validations: [
            { test: function(v) { return v.length > 0; },                                    msg: 'Input field required.' },
            { test: function(v) { return !spaces_only.test(v); },                            msg: 'Cannot be whitespace.' },
            { test: function(v) { return !lead_space.test(v); },                             msg: 'Must not contain leading spaces.' },
            { test: function(v) { return !trailing_space.test(v); },                         msg: 'Must not contain trailing spaces.' },
            { test: function(v) { return !double_space.test(v) && !cons_spaces.test(v); },  msg: 'Must not contain double/consecutive spaces.' },
            { test: function(v) { return !repeat_seq.test(v); },                             msg: 'Must not be a repeated sequence.' },
            { test: function(v) { return !consecutive_letters.test(v); },                   msg: 'Cannot contain repeated letters.' },
            { test: function(v) { return !consecutive_hyphens.test(v); },                   msg: 'Consecutive hyphens are not allowed.' },
            { test: function(v) { return /^[\p{L}\s\d'-]+$/u.test(v); },                    msg: 'Special characters not allowed.' },
            { test: function(v) { return v.trim().length >= 3; },                            msg: 'Minimum 3 characters required.' },
            { test: function(v) { return v.trim().length <= 30; },                           msg: 'Maximum 30 characters allowed.' }
        ]},
        // Coach Name — same rules as First/Last Name in registration
        { id: 'f-coach', errId: 'f-err-coach', validations: [
            { test: function(v) { return v.length > 0; },                                    msg: 'Input field required.' },
            { test: function(v) { return !spaces_only.test(v); },                            msg: 'Cannot be whitespace.' },
            { test: function(v) { return !repeat_seq.test(v); },                             msg: 'Must not be a repeated sequence.' },
            { test: function(v) { return !lead_space.test(v); },                             msg: 'Must not contain leading spaces.' },
            { test: function(v) { return !trailing_space.test(v); },                         msg: 'Must not contain trailing spaces.' },
            { test: function(v) { return !double_space.test(v) && !cons_spaces.test(v); },  msg: 'Must not contain double/consecutive spaces.' },
            { test: function(v) { return !digit.test(v); },                                  msg: 'Numbers not allowed.' },
            { test: function(v) { return v.trim().length >= 2; },                            msg: 'Minimum 2 characters required.' },
            { test: function(v) { return !/^[a-z]/.test(v); },                              msg: 'First letter must be capitalized.' },
            { test: function(v) { return !start_with_lowercase.test(v); },                  msg: 'First letter of each word must be capitalized.' },
            { test: function(v) {
                var specialChars = v.match(/[^\p{L}\s'-]/gu);
                return !specialChars || specialChars.length === 0;
            }, msg: function(v) {
                var specialChars = v.match(/[^\p{L}\s'-]/gu);
                if (specialChars && specialChars.length > 0) {
                    var unique = Array.from(new Set(specialChars)).join(', ');
                    return 'Special character ' + unique + ' not allowed.';
                }
                return 'Special characters not allowed.';
            }},
            { test: function(v) { return !consecutive_letters.test(v); },                   msg: 'Cannot contain repeated letters.' },
            { test: function(v) { return !consecutive_hyphens.test(v); },                   msg: 'Consecutive hyphens are not allowed.' },
            { test: function(v) { return !/''/.test(v); },                                  msg: 'Consecutive apostrophes are not allowed.' },
            { test: function(v) { return !/^[-]/.test(v.trim()); },                         msg: 'Must not start with hyphen.' },
            { test: function(v) { return !/^[']/.test(v.trim()); },                         msg: 'Must not start with apostrophe.' },
            { test: function(v) { return !/[-]$/.test(v.trim()); },                         msg: 'Must not end with hyphen.' },
            { test: function(v) { return !/[']$/.test(v.trim()); },                         msg: 'Must not end with apostrophe.' },
            { test: function(v) {
                var words = v.split(/\s+/);
                return !words.every(function(word) {
                    var lettersOnly = word.replace(/['-]/g, '');
                    return lettersOnly.length > 0 && lettersOnly === lettersOnly.toUpperCase();
                });
            }, msg: 'Cannot be all uppercase.' },
            { test: function(v) {
                return /^[A-Z][a-z']*(?:-[A-Z]?[a-z']+)*(?:\s+[A-Z][a-z']*(?:-[A-Z]?[a-z']+)*)*$/.test(v);
            }, msg: 'Subsequent letters must be lowercase.' },
            { test: function(v) { return v.trim().length <= 30; },                           msg: 'Maximum 30 characters allowed.' }
        ]},
        // Day
        { id: 'f-day', errId: 'f-err-day', validations: [
            { test: function(v) { return v.length > 0; },                                    msg: 'Input field required.' }
        ]},
        // Start Time
        { id: 'f-start', errId: 'f-err-start', validations: [
            { test: function(v) { return v.length > 0; },                                    msg: 'Input field required.' }
        ]},
        // End Time
        { id: 'f-end', errId: 'f-err-end', validations: [
            { test: function(v) { return v.length > 0; },                                    msg: 'Input field required.' },
            { test: function(v) {
                var startVal = document.getElementById('f-start').value;
                if (!startVal || !v) return true;
                var startMins = parseInt(startVal.split(':')[0]) * 60 + parseInt(startVal.split(':')[1]);
                var endMins = parseInt(v.split(':')[0]) * 60 + parseInt(v.split(':')[1]);
                return endMins > startMins;
            }, msg: 'End time must be after start time.' }
        ]},
        // Max Slots
        { id: 'f-slots', errId: 'f-err-slots', validations: [
            { test: function(v) { return v.length > 0; },                                    msg: 'Input field required.' },
            { test: function(v) { var n = parseInt(v); return !isNaN(n) && n > 0; },         msg: 'Must be a positive number.' },
            { test: function(v) { var n = parseInt(v); return !isNaN(n) && n <= 100; },      msg: 'Maximum 100 slots allowed.' }
        ]},
        // Description (Optional)
        { id: 'f-desc', errId: 'f-err-desc', validations: [
            { test: function(v) { if (!v) return true; return !spaces_only.test(v); },       msg: 'Cannot be whitespace only.' },
            { test: function(v) { if (!v) return true; return !lead_space.test(v); },        msg: 'Must not contain leading spaces.' },
            { test: function(v) { if (!v) return true; return !trailing_space.test(v); },    msg: 'Must not contain trailing spaces.' },
            { test: function(v) { if (!v) return true; return !double_space.test(v) && !cons_spaces.test(v); }, msg: 'Must not contain double/consecutive spaces.' },
            { test: function(v) { if (!v) return true; return v.trim().length <= 200; },      msg: 'Maximum 200 characters allowed.' }
        ]}
    ];

    var errors = [];
    for (var i = 0; i < checks.length; i++) {
        var rule = checks[i];
        var inp = document.getElementById(rule.id);
        if (!inp) continue;
        var val = inp.value || '';
        for (var j = 0; j < rule.validations.length; j++) {
            var validation = rule.validations[j];
            if (!validation.test(val)) {
                var msg = typeof validation.msg === 'function' ? validation.msg(val) : validation.msg;
                errors.push({ id: rule.id, errId: rule.errId, msg: msg });
                break;
            }
        }
    }

    if (errors.length > 0) {
        errors.forEach(function(err) {
            showInputError(err.id, err.errId, err.msg);
        });
        var firstEl = document.getElementById(errors[0].id);
        if (firstEl) {
            firstEl.scrollIntoView({ behavior: 'smooth', block: 'center' });
            setTimeout(function() { firstEl.focus(); }, 300);
        }
        return;
    }

    var payload = {
        id:               document.getElementById('f-id').value,
        class_name:       nameVal.trim(),
        coach_name:       coachVal.trim(),
        schedule_day:     dayVal,
        schedule_time:    startVal + ':00',
        schedule_end_time:endVal + ':00',
        max_slots:        parseInt(slotsVal),
        is_active:        parseInt(activeVal),
        description:      descVal.trim(),
    };

    var url = editMode ? '../../db/db_classes.php?action=edit' : '../../db/db_classes.php?action=add';
    function saveClass() {
        return fetch(url, { method:'POST', headers:{'Content-Type':'application/json'}, body:JSON.stringify(payload) })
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
                            return d;
                        }
                    }
                    load();
                }
                return d;
            });
    }

    if (editMode) {
        saveClass();
        return;
    }

    showActionReasonModal(function(reason) {
        payload.reason = reason;
        confirmSensitiveAction(
            'Add the "' + payload.class_name + '" class with this schedule?',
            'Add Class',
            function(actorPassword) {
                payload.actor_password = actorPassword;
                return saveClass();
            }
        );
    }, 'Enter the reason for adding this class.');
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
                parseInt(c.is_active) ? '<span class="badge-active">Active</span>' : '<span class="badge-inactive">Blocked</span>';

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

/* ---- DELETE (super_admin direct) ---- */
function askDelete(id, name) {
    deleteId = id;
    deleteName = name;
    document.getElementById('del-msg').textContent = 'Permanently delete "' + name + '" and its enrollments? This cannot be undone.';
    document.getElementById('delete-reason').value = '';
    clearRequiredFieldValidation('delete-reason', 'delete-reason-err');
    openModal('del-modal');
}

function confirmDelete() {
    if (!deleteId) return;
    if (!validateRequiredTextField('delete-reason', 'delete-reason-err')) return;
    var reason = document.getElementById('delete-reason').value.trim();
    var classId = deleteId;
    var className = deleteName;
    confirmSensitiveAction(
        'Permanently delete "' + className + '" and its enrollments? This cannot be undone.',
        'Delete Permanently',
        function(actorPassword) {
            return fetch('../../db/db_classes.php?action=delete', {
                method:'POST', headers:{'Content-Type':'application/json'}, body:JSON.stringify({id: classId, reason: reason, actor_password: actorPassword})
            })
            .then(function(r) { return r.json(); })
            .then(function(d) {
                if (d.status === 'success') { showToast(d.message, 'success'); closeModal('del-modal'); load(); }
                return d;
            });
        }
    );
}

/* ---- DELETE REQUEST (admin submit to super_admin) ---- */
var deleteReqId   = null;
var deleteReqName = null;

function askDeleteRequest(id, name) {
    deleteReqId   = id;
    deleteReqName = name;
    document.getElementById('del-req-class-name').textContent = '"' + name + '"';
    document.getElementById('del-req-reason').value = '';
    clearRequiredFieldValidation('del-req-reason', 'del-req-reason-err');
    openModal('del-req-modal');
}

function submitDeleteRequest() {
    if (!validateRequiredTextField('del-req-reason', 'del-req-reason-err')) return;
    var reason = document.getElementById('del-req-reason').value.trim();
    var classId = deleteReqId;
    var className = deleteReqName;
    confirmSensitiveAction(
        'Submit a deletion request for "' + className + '" to the super admin?',
        'Submit Request',
        function(actorPassword) {
            return fetch('../../db/db_classes.php?action=requestDelete', {
                method:'POST', headers:{'Content-Type':'application/json'},
                body: JSON.stringify({ class_id: classId, reason: reason, actor_password: actorPassword })
            })
            .then(function(r){ return r.json(); })
            .then(function(d){
                if (d.status === 'success') { showToast(d.message, 'success'); closeModal('del-req-modal'); }
                return d;
            });
        }
    );
}

// Delegated click handler for class action menu buttons
document.addEventListener('click', function(e) {
    if (activeUserActionMenu && activeUserActionMenu.menu.contains(e.target)) {
        var btn = e.target.closest('button[data-action]');
        if (btn) {
            var act  = btn.getAttribute('data-action');
            var id   = btn.getAttribute('data-id');
            var name = btn.getAttribute('data-name');
            if (act === 'delete')         askDelete(id, name);
            if (act === 'delete-request') askDeleteRequest(id, name);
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