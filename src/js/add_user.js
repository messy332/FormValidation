// ── Add User Modal — simplified: ID, username, temp password, role, email ─

var afUsernameTaken = false;
var afPasswordTaken = false;
var afEmailTaken    = false;
var efAdminAccessState = { privileges: [], roles: [] };

// ── Open / Close ─────────────────────────────────────────────────────────
function openAddModal() {
    document.getElementById('addForm').reset();
    afConfigureAddRoleOptions();
    document.getElementById('af_id').value = '';
    document.getElementById('af_pass_strength').textContent = '';
    document.getElementById('af_pass_match').textContent    = '';
    // Clear all error divs
    document.querySelectorAll('#addForm .af-err').forEach(function(el) {
        el.textContent = ''; el.classList.remove('visible');
    });
    document.querySelectorAll('#addForm .af-input').forEach(function(el) {
        el.classList.remove('form-error');
    });
    afUsernameTaken = false; afPasswordTaken = false; afEmailTaken = false;
    // Reset access panel
    document.getElementById('af_access_wrap').style.display = 'none';
    document.getElementById('af_access_body').style.display = 'none';
    document.getElementById('af_access_content').innerHTML = '';
    // Fetch next auto-generated ID
    fetch('../../db/db_users.php?next_id=1')
        .then(function(r) { return r.json(); })
        .then(function(d) { if (d.status === 'success') document.getElementById('af_id').value = d.next_id; });
    openModal('addModal');
}

function closeAddModal() { closeModal('addModal'); }

// ── Age auto-calculate ────────────────────────────────────────────────────
function afCalcAge() {
    var val = document.getElementById('af_birthdate').value;
    if (!val) return;
    var b = new Date(val), today = new Date();
    var age = today.getFullYear() - b.getFullYear();
    var m = today.getMonth() - b.getMonth();
    if (m < 0 || (m === 0 && today.getDate() < b.getDate())) age--;
    document.getElementById('af_age').value = age >= 0 ? age : '';
}

// ── Password strength + match ─────────────────────────────────────────────
function afCheckPass() {
    var pw  = document.getElementById('af_password').value;
    var el  = document.getElementById('af_pass_strength');
    var err = document.getElementById('af_err_password');
    err.textContent = ''; err.classList.remove('visible');
    document.getElementById('af_password').classList.remove('form-error');
    if (!pw) { el.textContent = ''; return; }
    var upper   = /[A-Z]/.test(pw);
    var lower   = /[a-z]/.test(pw);
    var hasDigit= /\d/.test(pw);
    var special = /[\W_]/.test(pw);
    var len     = pw.length >= 8 && pw.length <= 12;
    var noSpace = !/\s/.test(pw);
    var missing = [];
    if (!len)     missing.push('8-12 characters');
    if (!noSpace) missing.push('no spaces');
    if (!upper)   missing.push('uppercase letter');
    if (!lower)   missing.push('lowercase letter');
    if (!hasDigit)missing.push('digit');
    if (!special) missing.push('special character');
    var score    = [upper, lower, hasDigit, special, len, noSpace].filter(Boolean).length;
    var strength = score >= 6 ? 'Strong' : score >= 4 ? 'Medium' : 'Weak';
    el.textContent = 'Password strength: ' + strength + (missing.length ? '. Missing: ' + missing.join(', ') : '');
    el.style.color = strength === 'Strong' ? '#059669' : strength === 'Medium' ? '#d97706' : '#dc2626';
    el.style.fontSize = '11px'; el.style.fontWeight = '600';
    afCheckPassMatch();
}

function afCheckPassMatch() {
    var pw  = document.getElementById('af_password').value;
    var re  = document.getElementById('af_repassword').value;
    var el  = document.getElementById('af_pass_match');
    if (!pw || !re) { el.textContent = ''; return; }
    if (pw === re) {
        el.textContent = 'Passwords match.';
        el.style.color = '#059669';
    } else {
        el.textContent = 'Passwords do not match!';
        el.style.color = '#dc2626';
    }
    el.style.fontSize = '11px'; el.style.fontWeight = '600';
}

// ── Field error helper ────────────────────────────────────────────────────
function afShowErr(inputId, errId, msg) {
    var inp = document.getElementById(inputId);
    var err = document.getElementById(errId);
    if (inp) inp.classList.add('form-error');
    if (err) { err.textContent = msg; err.classList.add('visible'); }
    if (inp) inp.oninput = function() {
        inp.classList.remove('form-error');
        if (err) { err.textContent = ''; err.classList.remove('visible'); }
        inp.oninput = null;
    };
}

function afClearErr(inputId, errId) {
    var inp = document.getElementById(inputId);
    var err = document.getElementById(errId);
    if (inp) inp.classList.remove('form-error');
    if (err) { err.textContent = ''; err.classList.remove('visible'); }
}

// ── Duplicate checks (blur) ───────────────────────────────────────────────
function afCheckExistence(fieldId, errId, checkParam, existsMsg, flagSetter) {
    var inp = document.getElementById(fieldId);
    if (!inp) return;
    var val = inp.value.trim();
    if (!val) { afClearErr(fieldId, errId); flagSetter(false); return; }

    // Password uniqueness uses a dedicated GET endpoint in db_users.php
    // (bcrypt hashes are non-deterministic; must use password_verify server-side)
    if (checkParam === 'check_password') {
        fetch('../../db/db_users.php?check_password=1&password=' + encodeURIComponent(val))
            .then(function(r) { return r.json(); })
            .then(function(data) {
                if (data && data.exists) {
                    afShowErr(fieldId, errId, existsMsg); flagSetter(true);
                } else {
                    afClearErr(fieldId, errId); flagSetter(false);
                }
            })
            .catch(function() { afClearErr(fieldId, errId); flagSetter(false); });
        return;
    }

    var fd = new FormData();
    fd.append(fieldId === 'af_email' ? 'email' : 'username', val);
    fd.append(checkParam, '1');
    fetch('../../db/db_users.php', { method: 'POST', body: fd })
        .then(function(r) { return r.json(); })
        .then(function(data) {
            if (data && data.exists) {
                afShowErr(fieldId, errId, existsMsg); flagSetter(true);
            } else {
                afClearErr(fieldId, errId); flagSetter(false);
            }
        })
        .catch(function() { afClearErr(fieldId, errId); flagSetter(false); });
}

// ── Validation rules (same as register.js / con_register.js) ─────────────
function afGetChecks() {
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
    var disable_spaces       = V.disable_spaces       || /\s/;
    var consecutive_hyphens  = V.consecutive_hyphens  || /--/;
    var reserved_word        = V.reserved_word        || /^(password|admin|user)$/i;
    var email_double_at      = V.email_double_at      || /@.*@/;

    return [
        // ── First Name ────────────────────────────────────────────────────
        { id: 'af_first', errId: 'af_err_first', validations: [
            { test: function(v) { return v.length > 0; },                                    msg: 'Input field required.' },
            { test: function(v) { return !spaces_only.test(v); },                            msg: 'Cannot be whitespace.' },
            { test: function(v) { return !repeat_seq.test(v); },                             msg: 'Must not be a repeated sequence.' },
            { test: function(v) { return !lead_space.test(v); },                             msg: 'Must not contain leading spaces.' },
            { test: function(v) { return !trailing_space.test(v); },                         msg: 'Must not contain trailing spaces.' },
            { test: function(v) { return !/\s{3,}/.test(v); },                              msg: 'Cannot contain 3 or more consecutive spaces.' },
            { test: function(v) { return !double_space.test(v); },                           msg: 'Must not contain double spaces.' },
            { test: function(v) { return !digit.test(v); },                                  msg: 'Numbers not allowed.' },
            { test: function(v) { return v.trim().length >= 2; },                            msg: 'Minimum 2 characters required.' },
            { test: function(v) { return !/^[a-z]/.test(v); },                              msg: 'First letter must be capitalized.' },
            { test: function(v) { return !start_with_lowercase.test(v); },                  msg: 'First letter of each word must be capitalized.' },
            { test: function(v) { return /^[\p{L}\s'-]+$/u.test(v); },                      msg: 'Special characters not allowed.' },
            { test: function(v) { return !consecutive_letters.test(v); },                   msg: 'Cannot contain repeated letters.' },
            { test: function(v) { return !/--/.test(v); },                                   msg: 'Consecutive hyphens are not allowed.' },
            { test: function(v) { return !/''/.test(v); },                                   msg: 'Consecutive apostrophes are not allowed.' },
            { test: function(v) { return !/^[-]/.test(v.trim()); },                         msg: 'Must not start with hyphen.' },
            { test: function(v) { return !/^[']/.test(v.trim()); },                         msg: 'Must not start with apostrophe.' },
            { test: function(v) { return !/[-]$/.test(v.trim()); },                         msg: 'Must not end with hyphen.' },
            { test: function(v) { return !/[']$/.test(v.trim()); },                         msg: 'Must not end with apostrophe.' },
            { test: function(v) { return /^[A-Z][a-z']*(?:-[A-Z]?[a-z']+)*(?:\s+[A-Z][a-z']*(?:-[A-Z]?[a-z']+)*)*$/.test(v); }, msg: 'Subsequent letters must be lowercase.' },
            { test: function(v) { return v.trim().length <= 15; },                           msg: 'Maximum 15 characters allowed.' }
        ]},
        // ── Middle Initial ────────────────────────────────────────────────
        { id: 'af_middle', errId: 'af_err_middle', validations: [
            { test: function(v) { return v === '' || !spaces_only.test(v); },               msg: 'Cannot be whitespace.' },
            { test: function(v) { return v === '' || v.trim().length <= 1; },               msg: 'Maximum 1 character allowed.' },
            { test: function(v) { return v === '' || !digit.test(v); },                     msg: 'Numbers not allowed.' },
            { test: function(v) { return v === '' || !/^[a-z]/.test(v); },                  msg: 'Must be capitalized.' },
            { test: function(v) { return v === '' || /^[\p{L}]+$/u.test(v); },             msg: 'Special characters not allowed.' }
        ]},
        // ── Last Name ─────────────────────────────────────────────────────
        { id: 'af_last', errId: 'af_err_last', validations: [
            { test: function(v) { return v.length > 0; },                                    msg: 'Input field required.' },
            { test: function(v) { return !spaces_only.test(v); },                            msg: 'Cannot be whitespace.' },
            { test: function(v) { return !repeat_seq.test(v); },                             msg: 'Must not be a repeated sequence.' },
            { test: function(v) { return !lead_space.test(v); },                             msg: 'Must not contain leading spaces.' },
            { test: function(v) { return !trailing_space.test(v); },                         msg: 'Must not contain trailing spaces.' },
            { test: function(v) { return !/\s{3,}/.test(v); },                              msg: 'Cannot contain 3 or more consecutive spaces.' },
            { test: function(v) { return !double_space.test(v); },                           msg: 'Must not contain double spaces.' },
            { test: function(v) { return !digit.test(v); },                                  msg: 'Numbers not allowed.' },
            { test: function(v) { return v.trim().length >= 2; },                            msg: 'Minimum 2 characters required.' },
            { test: function(v) { return !/^[a-z]/.test(v); },                              msg: 'First letter must be capitalized.' },
            { test: function(v) { return !start_with_lowercase.test(v); },                  msg: 'First letter of each word must be capitalized.' },
            { test: function(v) { return /^[\p{L}\s'-]+$/u.test(v); },                      msg: 'Special characters not allowed.' },
            { test: function(v) { return !consecutive_letters.test(v); },                   msg: 'Cannot contain repeated letters.' },
            { test: function(v) { return !/--/.test(v); },                                   msg: 'Consecutive hyphens are not allowed.' },
            { test: function(v) { return !/''/.test(v); },                                   msg: 'Consecutive apostrophes are not allowed.' },
            { test: function(v) { return !/^[-]/.test(v.trim()); },                         msg: 'Must not start with hyphen.' },
            { test: function(v) { return !/^[']/.test(v.trim()); },                         msg: 'Must not start with apostrophe.' },
            { test: function(v) { return !/[-]$/.test(v.trim()); },                         msg: 'Must not end with hyphen.' },
            { test: function(v) { return !/[']$/.test(v.trim()); },                         msg: 'Must not end with apostrophe.' },
            { test: function(v) { return /^[A-Z][a-z']*(?:-[A-Z]?[a-z']+)*(?:\s+[A-Z][a-z']*(?:-[A-Z]?[a-z']+)*)*$/.test(v); }, msg: 'Subsequent letters must be lowercase.' },
            { test: function(v) { return v.trim().length <= 15; },                           msg: 'Maximum 15 characters allowed.' }
        ]},
        // ── Extension Name ────────────────────────────────────────────────
        { id: 'af_ext', errId: 'af_err_ext', validations: [
            { test: function(v) { return v === '' || !spaces_only.test(v); },               msg: 'Cannot be whitespace.' },
            { test: function(v) { return v === '' || !disable_spaces.test(v); },            msg: 'Cannot contain space.' },
            { test: function(v) { return v === '' || !digit.test(v); },                     msg: 'Numbers not allowed.' },
            { test: function(v) { return v === '' || v.trim().length <= 4; },               msg: 'Maximum 4 characters allowed.' },
            { test: function(v) { return v === '' || !/^[a-z]/.test(v); },                  msg: 'First letter must be capitalized.' },
            { test: function(v) { return v === '' || /^[\p{L}\s]+$/u.test(v); },           msg: 'Special characters not allowed.' },
            { test: function(v) { if (v === '') return true; var t = v.trim().toUpperCase(); if (['JR','SR'].includes(t)) return ['Jr','Sr'].includes(v.trim()); return true; }, msg: 'Subsequent letters must be lowercase.' },
            { test: function(v) { return v.trim() === '' || ['Jr','Sr','I','II','III','IV','V','VI','VII','VIII','IX','X'].includes(v.trim()); }, msg: 'Invalid Extension Name.' }
        ]},
        // ── Sex ───────────────────────────────────────────────────────────
        { id: 'af_sex', errId: 'af_err_sex', validations: [
            { test: function(v) { return v.length > 0; },                                    msg: 'Input field required.' },
            { test: function(v) { return ['Male','Female'].includes(v); },                   msg: 'Please select a valid Sex.' }
        ]},
        // ── Birthdate ─────────────────────────────────────────────────────
        { id: 'af_birthdate', errId: 'af_err_birthdate', validations: [
            { test: function(v) { return v.length > 0; },                                    msg: 'Input field required.' },
            { test: function(v) { return !isNaN(new Date(v).getTime()); },                  msg: 'Please enter a valid date.' },
            { test: function(v) { return new Date(v) <= new Date(); },                       msg: 'Please enter a valid birthdate.' },
            { test: function(v) {
                var b = new Date(v), t = new Date();
                var age = t.getFullYear() - b.getFullYear();
                var m = t.getMonth() - b.getMonth();
                if (m < 0 || (m === 0 && t.getDate() < b.getDate())) age--;
                return age >= 18;
            }, msg: 'At least 18 years old to register.' }
        ]},
        // ── Email ─────────────────────────────────────────────────────────
        { id: 'af_email', errId: 'af_err_email', validations: [
            { test: function(v) { return v.length > 0; },                                    msg: 'Input field required.' },
            { test: function(v) { return !spaces_only.test(v); },                            msg: 'Cannot be whitespace.' },
            { test: function(v) { return !lead_space.test(v); },                             msg: 'Must not contain leading spaces.' },
            { test: function(v) { return !trailing_space.test(v); },                         msg: 'Must not contain trailing spaces.' },
            { test: function(v) { return !repeat_seq.test(v); },                             msg: 'Must not be a repeated sequence.' },
            { test: function(v) { return v.trim().length >= 2; },                            msg: 'Minimum 2 characters required.' },
            { test: function(v) { return !/^\./.test(v); },                                  msg: 'Cannot start with a dot.' },
            { test: function(v) { return v.includes('@'); },                                 msg: 'Missing: @ symbol.' },
            { test: function(v) { return !email_double_at.test(v); },                       msg: 'Only one @ symbol allowed.' },
            { test: function(v) { if (!v.includes('@')) return true; var p = v.split('@'); return p[0].length >= 3; }, msg: 'Must have at least 3 characters before @.' },
            { test: function(v) { if (!v.includes('@')) return true; var p = v.split('@'); return p[1] && p[1].length >= 2; }, msg: 'Must have at least 5 characters after @.' },
            { test: function(v) { return !/\.@/.test(v); },                                  msg: 'Cannot have dot directly before @.' },
            { test: function(v) { return !/@\./.test(v); },                                  msg: 'Cannot have dot directly after @.' },
            { test: function(v) { return /^[\p{L}\d.@_\-]+$/u.test(v); },                  msg: 'Special characters not allowed.' },
            { test: function(v) { return !consecutive_letters.test(v); },                   msg: 'Cannot contain repeated letters.' },
            { test: function(v) {
                if (!v.includes('@')) return false;
                var p = v.split('@'); if (p.length !== 2) return false;
                var loc = p[0], dom = p[1];
                if (!loc || !dom || !dom.includes('.')) return false;
                if (dom.startsWith('.') || dom.endsWith('.')) return false;
                if (loc.startsWith('.') || loc.endsWith('.')) return false;
                return true;
            }, msg: 'Invalid email format.' },
            { test: function(v) {
                if (!v.includes('@')) return false;
                var dom = (v.split('@')[1] || '').toLowerCase();
                return dom === 'gmail.com' || dom === 'csucc.edu.ph';
            }, msg: 'Invalid domain. Use gmail.com or csucc.edu.ph.' },
            { test: function(v) { return v.trim().length <= 64; },                           msg: 'Maximum 64 characters allowed.' }
        ]},
        // ── Username ──────────────────────────────────────────────────────
        { id: 'af_username', errId: 'af_err_username', validations: [
            { test: function(v) { return v.length > 0; },                                    msg: 'Input field required.' },
            { test: function(v) { return !spaces_only.test(v); },                            msg: 'Cannot be whitespace.' },
            { test: function(v) { return !repeat_seq.test(v); },                             msg: 'Must not be a repeated sequence.' },
            { test: function(v) { return !lead_space.test(v); },                             msg: 'Must not contain leading spaces.' },
            { test: function(v) { return !trailing_space.test(v); },                         msg: 'Must not contain trailing spaces.' },
            { test: function(v) { return !disable_spaces.test(v); },                        msg: 'Cannot contain space.' },
            { test: function(v) { return v.trim().length >= 3; },                            msg: 'Minimum 3 characters required.' },
            { test: function(v) { return !/^\d+$/.test(v); },                               msg: 'Cannot contain only numbers.' },
            { test: function(v) { return !/^[0-9]/.test(v); },                              msg: 'Must not start with number.' },
            { test: function(v) { return !/^[a-z]/.test(v); },                              msg: 'First letter must be capitalized.' },
            { test: function(v) { return /^[\p{L}\d_]+$/u.test(v); },                      msg: 'Special characters not allowed.' },
            { test: function(v) { return !consecutive_letters.test(v); },                   msg: 'Cannot contain repeated letters.' },
            { test: function(v) { return !/^[_]/.test(v.trim()); },                         msg: 'Must not start with underscore.' },
            { test: function(v) { return !/_.*_/.test(v); },                                msg: 'Only one _ symbol allowed.' },
            { test: function(v) { return !/__/.test(v); },                                   msg: 'Consecutive underscores are not allowed.' },
            { test: function(v) { return /_/.test(v); },                                     msg: 'Must contain an underscore.' },
            { test: function(v) { return /_\d{3}$/.test(v); },                               msg: 'Underscore must be followed by exactly 3 digits.' },
            { test: function(v) { return /^[A-Z][a-z0-9_]*(?:_[A-Z]?[a-z0-9_]+)*(?:\s+[A-Z][a-z0-9_]*(?:_[A-Z]?[a-z0-9_]+)*)*$/.test(v); }, msg: 'Subsequent letters must be lowercase.' },
            { test: function(v) { return v.trim().length <= 15; },                           msg: 'Maximum 15 characters allowed.' }
        ]},
        // ── Password ──────────────────────────────────────────────────────
        { id: 'af_password', errId: 'af_err_password', validations: [
            { test: function(v) { return v.length > 0; },                                    msg: 'Input field required.' },
            { test: function(v) { return !spaces_only.test(v); },                            msg: 'Cannot be whitespace.' },
            { test: function(v) { return !repeat_seq.test(v); },                             msg: 'Must not be a repeated sequence.' },
            { test: function(v) { return !lead_space.test(v); },                             msg: 'Must not contain leading spaces.' },
            { test: function(v) { return !trailing_space.test(v); },                         msg: 'Must not contain trailing spaces.' },
            { test: function(v) { return !disable_spaces.test(v); },                        msg: 'Cannot contain space.' },
            { test: function(v) { return !consecutive_letters.test(v); },                   msg: 'Cannot contain repeated letters.' },
            { test: function(v) { return !reserved_word.test(v.trim()); },                  msg: 'Cannot be a reserved word.' },
            { test: function(v) { return !/^(.)\1+$/.test(v); },                            msg: 'Cannot be all the same character.' }
        ]},
        // ── Re-enter Password ─────────────────────────────────────────────
        { id: 'af_repassword', errId: 'af_err_repassword', validations: [
            { test: function(v) { return v.length > 0; },                                    msg: 'Input field required.' },
            { test: function(v) {
                var pw = document.getElementById('af_password').value;
                return v === pw;
            }, msg: 'Passwords do not match.' }
        ]},
        // ── Purok ─────────────────────────────────────────────────────────
        { id: 'af_purok', errId: 'af_err_purok', validations: [
            { test: function(v) { return v.length > 0; },                                    msg: 'Input field required.' },
            { test: function(v) { return !spaces_only.test(v); },                            msg: 'Cannot be whitespace.' },
            { test: function(v) { return !repeat_seq.test(v); },                             msg: 'Must not be a repeated sequence.' },
            { test: function(v) { return !lead_space.test(v); },                             msg: 'Must not contain leading spaces.' },
            { test: function(v) { return !trailing_space.test(v); },                         msg: 'Must not contain trailing spaces.' },
            { test: function(v) { return !/\s{3,}/.test(v); },                              msg: 'Cannot contain 3 or more consecutive spaces.' },
            { test: function(v) { return !double_space.test(v); },                           msg: 'Must not contain double spaces.' },
            { test: function(v) { return v.trim().length >= 2; },                            msg: 'Minimum 2 characters required.' },
            { test: function(v) { return !/^[a-z]/.test(v); },                              msg: 'First letter must be capitalized.' },
            { test: function(v) { return !/^\d+$/.test(v); },                               msg: 'Cannot contain only numbers.' },
            { test: function(v) { return !start_with_lowercase.test(v); },                  msg: 'First letter of each word must be capitalized.' },
            { test: function(v) { return /^[\p{L}\s\d,\-]+$/u.test(v); },                  msg: 'Special characters not allowed.' },
            { test: function(v) { return !consecutive_letters.test(v); },                   msg: 'Cannot contain repeated letters.' },
            { test: function(v) { return !consecutive_hyphens.test(v); },                   msg: 'Cannot contain consecutive hyphens.' },
            { test: function(v) { return !/,{2,}/.test(v); },                               msg: 'Cannot contain consecutive commas.' },
            { test: function(v) { return !/^[-]/.test(v.trim()); },                         msg: 'Must not start with hyphen.' },
            { test: function(v) { return !/[-]$/.test(v.trim()); },                         msg: 'Must not end with hyphen.' },
            { test: function(v) { return !/^[,]/.test(v.trim()); },                         msg: 'Must not start with comma.' },
            { test: function(v) { return !/[,]$/.test(v.trim()); },                         msg: 'Must not end with comma.' },
            { test: function(v) { return /^[A-Z][a-z\d,\-]*(?:\s+[A-Z0-9][a-z\d,\-]*)*$/.test(v); }, msg: 'Subsequent letters must be lowercase.' },
            { test: function(v) { return v.trim().length <= 30; },                           msg: 'Maximum 30 characters allowed.' }
        ]},
        // ── Barangay ──────────────────────────────────────────────────────
        { id: 'af_barangay', errId: 'af_err_barangay', validations: [
            { test: function(v) { return v.length > 0; },                                    msg: 'Input field required.' },
            { test: function(v) { return !spaces_only.test(v); },                            msg: 'Cannot be whitespace.' },
            { test: function(v) { return !repeat_seq.test(v); },                             msg: 'Must not be a repeated sequence.' },
            { test: function(v) { return !lead_space.test(v); },                             msg: 'Must not contain leading spaces.' },
            { test: function(v) { return !trailing_space.test(v); },                         msg: 'Must not contain trailing spaces.' },
            { test: function(v) { return !/\s{3,}/.test(v); },                              msg: 'Cannot contain 3 or more consecutive spaces.' },
            { test: function(v) { return !double_space.test(v); },                           msg: 'Must not contain double spaces.' },
            { test: function(v) { return v.trim().length >= 2; },                            msg: 'Minimum 2 characters required.' },
            { test: function(v) { return !/^[a-z]/.test(v); },                              msg: 'First letter must be capitalized.' },
            { test: function(v) { return !/^\d+$/.test(v); },                               msg: 'Cannot contain only numbers.' },
            { test: function(v) { return !/^[0-9]/.test(v); },                              msg: 'Must not start with number.' },
            { test: function(v) { return !start_with_lowercase.test(v); },                  msg: 'First letter of each word must be capitalized.' },
            { test: function(v) { return /^[\p{L}\s\d-]+$/u.test(v); },                    msg: 'Special characters not allowed.' },
            { test: function(v) { return !consecutive_letters.test(v); },                   msg: 'Cannot contain repeated letters.' },
            { test: function(v) { return !consecutive_hyphens.test(v); },                   msg: 'Cannot contain consecutive hyphens.' },
            { test: function(v) { return !/^[-]/.test(v.trim()); },                         msg: 'Must not start with hyphen.' },
            { test: function(v) { return !/[-]$/.test(v.trim()); },                         msg: 'Must not end with hyphen.' },
            { test: function(v) { return /^[A-Z][a-z\d-]*(?:\s+[A-Z0-9][a-z\d-]*)*$/.test(v); }, msg: 'Subsequent letters must be lowercase.' },
            { test: function(v) { return v.trim().length <= 30; },                           msg: 'Maximum 30 characters allowed.' }
        ]},
        // ── City ──────────────────────────────────────────────────────────
        { id: 'af_city', errId: 'af_err_city', validations: [
            { test: function(v) { return v.length > 0; },                                    msg: 'Input field required.' },
            { test: function(v) { return !spaces_only.test(v); },                            msg: 'Cannot be whitespace.' },
            { test: function(v) { return !repeat_seq.test(v); },                             msg: 'Must not be a repeated sequence.' },
            { test: function(v) { return !lead_space.test(v); },                             msg: 'Must not contain leading spaces.' },
            { test: function(v) { return !trailing_space.test(v); },                         msg: 'Must not contain trailing spaces.' },
            { test: function(v) { return !/\s{3,}/.test(v); },                              msg: 'Cannot contain 3 or more consecutive spaces.' },
            { test: function(v) { return !double_space.test(v); },                           msg: 'Must not contain double spaces.' },
            { test: function(v) { return !digit.test(v); },                                  msg: 'Numbers not allowed.' },
            { test: function(v) { return v.trim().length >= 2; },                            msg: 'Minimum 2 characters required.' },
            { test: function(v) { return !/^[a-z]/.test(v); },                              msg: 'First letter must be capitalized.' },
            { test: function(v) { return !start_with_lowercase.test(v); },                  msg: 'First letter of each word must be capitalized.' },
            { test: function(v) { return /^[\p{L}\s]+$/u.test(v); },                       msg: 'Special characters not allowed.' },
            { test: function(v) { return !consecutive_letters.test(v); },                   msg: 'Cannot contain repeated letters.' },
            { test: function(v) { return /^[A-Z][a-z'-]*(\s+[A-Z][a-z'-]*)*$/.test(v); }, msg: 'Subsequent letters must be lowercase.' },
            { test: function(v) { return v.trim().length <= 30; },                           msg: 'Maximum 30 characters allowed.' }
        ]},
        // ── Province ──────────────────────────────────────────────────────
        { id: 'af_province', errId: 'af_err_province', validations: [
            { test: function(v) { return v.length > 0; },                                    msg: 'Input field required.' },
            { test: function(v) { return !spaces_only.test(v); },                            msg: 'Cannot be whitespace.' },
            { test: function(v) { return !repeat_seq.test(v); },                             msg: 'Must not be a repeated sequence.' },
            { test: function(v) { return !lead_space.test(v); },                             msg: 'Must not contain leading spaces.' },
            { test: function(v) { return !trailing_space.test(v); },                         msg: 'Must not contain trailing spaces.' },
            { test: function(v) { return !/\s{3,}/.test(v); },                              msg: 'Cannot contain 3 or more consecutive spaces.' },
            { test: function(v) { return !double_space.test(v); },                           msg: 'Must not contain double spaces.' },
            { test: function(v) { return !digit.test(v); },                                  msg: 'Numbers not allowed.' },
            { test: function(v) { return v.trim().length >= 2; },                            msg: 'Minimum 2 characters required.' },
            { test: function(v) { return !/^[a-z]/.test(v); },                              msg: 'First letter must be capitalized.' },
            { test: function(v) { return !start_with_lowercase.test(v); },                  msg: 'First letter of each word must be capitalized.' },
            { test: function(v) { return /^[\p{L}\s]+$/u.test(v); },                       msg: 'Special characters not allowed.' },
            { test: function(v) { return !consecutive_letters.test(v); },                   msg: 'Cannot contain repeated letters.' },
            { test: function(v) { return /^[A-Z][a-z'-]*(\s+[A-Z][a-z'-]*)*$/.test(v); }, msg: 'Subsequent letters must be lowercase.' },
            { test: function(v) { return v.trim().length <= 30; },                           msg: 'Maximum 30 characters allowed.' }
        ]},
        // ── Country ───────────────────────────────────────────────────────
        { id: 'af_country', errId: 'af_err_country', validations: [
            { test: function(v) { return v.length > 0; },                                    msg: 'Input field required.' },
            { test: function(v) { return !spaces_only.test(v); },                            msg: 'Cannot be whitespace.' },
            { test: function(v) { return !repeat_seq.test(v); },                             msg: 'Must not be a repeated sequence.' },
            { test: function(v) { return !lead_space.test(v); },                             msg: 'Must not contain leading spaces.' },
            { test: function(v) { return !trailing_space.test(v); },                         msg: 'Must not contain trailing spaces.' },
            { test: function(v) { return !/\s{3,}/.test(v); },                              msg: 'Cannot contain 3 or more consecutive spaces.' },
            { test: function(v) { return !double_space.test(v); },                           msg: 'Must not contain double spaces.' },
            { test: function(v) { return !digit.test(v); },                                  msg: 'Numbers not allowed.' },
            { test: function(v) { return v.trim().length >= 2; },                            msg: 'Minimum 2 characters required.' },
            { test: function(v) { return !/^[a-z]/.test(v); },                              msg: 'First letter must be capitalized.' },
            { test: function(v) { return !start_with_lowercase.test(v); },                  msg: 'First letter of each word must be capitalized.' },
            { test: function(v) { return /^[\p{L}\s]+$/u.test(v); },                       msg: 'Special characters not allowed.' },
            { test: function(v) { return !consecutive_letters.test(v); },                   msg: 'Cannot contain repeated letters.' },
            { test: function(v) { return /^[A-Z][a-z'-]*(\s+[A-Z][a-z'-]*)*$/.test(v); }, msg: 'Subsequent letters must be lowercase.' },
            { test: function(v) { return v.trim().length <= 30; },                           msg: 'Maximum 30 characters allowed.' }
        ]},
        // ── Zip Code ──────────────────────────────────────────────────────
        { id: 'af_zip', errId: 'af_err_zip', validations: [
            { test: function(v) { return v.length > 0; },                                    msg: 'Input field required.' },
            { test: function(v) { return !spaces_only.test(v); },                            msg: 'Cannot be whitespace.' },
            { test: function(v) { return !lead_space.test(v); },                             msg: 'Must not contain leading spaces.' },
            { test: function(v) { return !trailing_space.test(v); },                         msg: 'Must not contain trailing spaces.' },
            { test: function(v) { return !/[a-zA-Z]/.test(v); },                            msg: 'Cannot contain letters.' },
            { test: function(v) { return /^[\p{L}\d]+$/u.test(v); },                       msg: 'Special characters not allowed.' },
            { test: function(v) { return v.trim().length >= 4; },                            msg: 'Minimum 4 characters required.' },
            { test: function(v) { return v.trim().length <= 4; },                            msg: 'Maximum 4 characters allowed.' }
        ]},
        // ── Security Q1 ───────────────────────────────────────────────────
        { id: 'af_auth1', errId: 'af_err_auth1', validations: [
            { test: function(v) { return v.length > 0; },                                    msg: 'Input field required.' },
            { test: function(v) { return !spaces_only.test(v); },                            msg: 'Cannot be whitespace.' },
            { test: function(v) { return !repeat_seq.test(v); },                             msg: 'Must not be a repeated sequence.' },
            { test: function(v) { return !lead_space.test(v); },                             msg: 'Must not contain leading spaces.' },
            { test: function(v) { return !trailing_space.test(v); },                         msg: 'Must not contain trailing spaces.' },
            { test: function(v) { return !/\s{3,}/.test(v); },                              msg: 'Cannot contain 3 or more consecutive spaces.' },
            { test: function(v) { return !double_space.test(v); },                           msg: 'Must not contain double spaces.' },
            { test: function(v) { return !digit.test(v); },                                  msg: 'Numbers not allowed.' },
            { test: function(v) { return v.trim().length >= 2; },                            msg: 'Minimum 2 characters required.' },
            { test: function(v) { return !/^[a-z]/.test(v); },                              msg: 'First letter must be capitalized.' },
            { test: function(v) { return !start_with_lowercase.test(v); },                  msg: 'First letter of each word must be capitalized.' },
            { test: function(v) { return /^[\p{L}\s'-]+$/u.test(v); },                     msg: 'Special characters not allowed.' },
            { test: function(v) { return !consecutive_letters.test(v); },                   msg: 'Cannot contain repeated letters.' },
            { test: function(v) { return !consecutive_hyphens.test(v); },                   msg: 'Cannot contain consecutive hyphens.' },
            { test: function(v) { return !/''/.test(v); },                                   msg: 'Consecutive apostrophes are not allowed.' },
            { test: function(v) { return !/^[-]/.test(v.trim()); },                         msg: 'Must not start with hyphen.' },
            { test: function(v) { return !/^[']/.test(v.trim()); },                         msg: 'Must not start with apostrophe.' },
            { test: function(v) { return !/[-]$/.test(v.trim()); },                         msg: 'Must not end with hyphen.' },
            { test: function(v) { return !/[']$/.test(v.trim()); },                         msg: 'Must not end with apostrophe.' },
            { test: function(v) { return /^[A-Z][a-z']*(?:-[A-Z]?[a-z']*)*(?:\s+[A-Z][a-z']*(?:-[A-Z]?[a-z']*)*)*$/.test(v); }, msg: 'Subsequent letters must be lowercase.' },
            { test: function(v) { return v.trim().length <= 64; },                           msg: 'Maximum 64 characters allowed.' }
        ]},
        // ── Security Q2 ───────────────────────────────────────────────────
        { id: 'af_auth2', errId: 'af_err_auth2', validations: [
            { test: function(v) { return v.length > 0; },                                    msg: 'Input field required.' },
            { test: function(v) { return !spaces_only.test(v); },                            msg: 'Cannot be whitespace.' },
            { test: function(v) { return !repeat_seq.test(v); },                             msg: 'Must not be a repeated sequence.' },
            { test: function(v) { return !lead_space.test(v); },                             msg: 'Must not contain leading spaces.' },
            { test: function(v) { return !trailing_space.test(v); },                         msg: 'Must not contain trailing spaces.' },
            { test: function(v) { return !/\s{3,}/.test(v); },                              msg: 'Cannot contain 3 or more consecutive spaces.' },
            { test: function(v) { return !double_space.test(v); },                           msg: 'Must not contain double spaces.' },
            { test: function(v) { return !digit.test(v); },                                  msg: 'Numbers not allowed.' },
            { test: function(v) { return v.trim().length >= 2; },                            msg: 'Minimum 2 characters required.' },
            { test: function(v) { return !/^[a-z]/.test(v); },                              msg: 'First letter must be capitalized.' },
            { test: function(v) { return !start_with_lowercase.test(v); },                  msg: 'First letter of each word must be capitalized.' },
            { test: function(v) { return /^[\p{L}\s'-]+$/u.test(v); },                     msg: 'Special characters not allowed.' },
            { test: function(v) { return !consecutive_letters.test(v); },                   msg: 'Cannot contain repeated letters.' },
            { test: function(v) { return !consecutive_hyphens.test(v); },                   msg: 'Cannot contain consecutive hyphens.' },
            { test: function(v) { return !/''/.test(v); },                                   msg: 'Consecutive apostrophes are not allowed.' },
            { test: function(v) { return !/^[-]/.test(v.trim()); },                         msg: 'Must not start with hyphen.' },
            { test: function(v) { return !/^[']/.test(v.trim()); },                         msg: 'Must not start with apostrophe.' },
            { test: function(v) { return !/[-]$/.test(v.trim()); },                         msg: 'Must not end with hyphen.' },
            { test: function(v) { return !/[']$/.test(v.trim()); },                         msg: 'Must not end with apostrophe.' },
            { test: function(v) { return /^[A-Z][a-z']*(?:-[A-Z]?[a-z']*)*(?:\s+[A-Z][a-z']*(?:-[A-Z]?[a-z']*)*)*$/.test(v); }, msg: 'Subsequent letters must be lowercase.' },
            { test: function(v) { return v.trim().length <= 64; },                           msg: 'Maximum 64 characters allowed.' }
        ]},
        // ── Security Q3 ───────────────────────────────────────────────────
        { id: 'af_auth3', errId: 'af_err_auth3', validations: [
            { test: function(v) { return v.length > 0; },                                    msg: 'Input field required.' },
            { test: function(v) { return !spaces_only.test(v); },                            msg: 'Cannot be whitespace.' },
            { test: function(v) { return !repeat_seq.test(v); },                             msg: 'Must not be a repeated sequence.' },
            { test: function(v) { return !lead_space.test(v); },                             msg: 'Must not contain leading spaces.' },
            { test: function(v) { return !trailing_space.test(v); },                         msg: 'Must not contain trailing spaces.' },
            { test: function(v) { return !/\s{3,}/.test(v); },                              msg: 'Cannot contain 3 or more consecutive spaces.' },
            { test: function(v) { return !double_space.test(v); },                           msg: 'Must not contain double spaces.' },
            { test: function(v) { return !digit.test(v); },                                  msg: 'Numbers not allowed.' },
            { test: function(v) { return v.trim().length >= 2; },                            msg: 'Minimum 2 characters required.' },
            { test: function(v) { return !/^[a-z]/.test(v); },                              msg: 'First letter must be capitalized.' },
            { test: function(v) { return !start_with_lowercase.test(v); },                  msg: 'First letter of each word must be capitalized.' },
            { test: function(v) { return /^[\p{L}\s'-]+$/u.test(v); },                     msg: 'Special characters not allowed.' },
            { test: function(v) { return !consecutive_letters.test(v); },                   msg: 'Cannot contain repeated letters.' },
            { test: function(v) { return !consecutive_hyphens.test(v); },                   msg: 'Cannot contain consecutive hyphens.' },
            { test: function(v) { return !/''/.test(v); },                                   msg: 'Consecutive apostrophes are not allowed.' },
            { test: function(v) { return !/^[-]/.test(v.trim()); },                         msg: 'Must not start with hyphen.' },
            { test: function(v) { return !/^[']/.test(v.trim()); },                         msg: 'Must not start with apostrophe.' },
            { test: function(v) { return !/[-]$/.test(v.trim()); },                         msg: 'Must not end with hyphen.' },
            { test: function(v) { return !/[']$/.test(v.trim()); },                         msg: 'Must not end with apostrophe.' },
            { test: function(v) { return /^[A-Z][a-z']*(?:-[A-Z]?[a-z']*)*(?:\s+[A-Z][a-z']*(?:-[A-Z]?[a-z']*)*)*$/.test(v); }, msg: 'Subsequent letters must be lowercase.' },
            { test: function(v) { return v.trim().length <= 64; },                           msg: 'Maximum 64 characters allowed.' }
        ]}
    ];
}

// ── Submit handler ────────────────────────────────────────────────────────
function submitAdd(e) {
    e.preventDefault();

    // Clear previous errors
    document.querySelectorAll('#addForm .af-err').forEach(function(el) {
        el.textContent = ''; el.classList.remove('visible');
    });
    document.querySelectorAll('#addForm .af-input').forEach(function(el) {
        el.classList.remove('form-error');
    });
    afCheckPass();

    var errors = [];

    // ── Validate username ──────────────────────────────────────────────
    var usernameChecks = afGetChecks().filter(function(c) { return c.id === 'af_username'; });
    usernameChecks.forEach(function(rule) {
        var inp = document.getElementById(rule.id);
        if (!inp) return;
        var val = inp.value || '';
        for (var j = 0; j < rule.validations.length; j++) {
            var v = rule.validations[j];
            if (!v.test(val)) {
                errors.push({ id: rule.id, errId: rule.errId, msg: typeof v.msg === 'function' ? v.msg(val) : v.msg });
                break;
            }
        }
    });

    // ── Validate password ──────────────────────────────────────────────
    var pw  = (document.getElementById('af_password').value  || '');
    var re  = (document.getElementById('af_repassword').value || '');
    var passwordProblems = [];

    if (!pw) {
        errors.push({ id: 'af_password', errId: 'af_err_password', msg: 'Input field required.' });
    } else {
        if (pw.length < 8 || pw.length > 12) passwordProblems.push('8-12 characters');
        if (/\s/.test(pw)) passwordProblems.push('no spaces');
        if (!/[A-Z]/.test(pw)) passwordProblems.push('uppercase letter');
        if (!/[a-z]/.test(pw)) passwordProblems.push('lowercase letter');
        if (!/\d/.test(pw)) passwordProblems.push('digit');
        if (!/[\W_]/.test(pw)) passwordProblems.push('special character');
        if (passwordProblems.length) {
            errors.push({
                id: 'af_password',
                errId: 'af_err_password',
                msg: 'Password requirements missing: ' + passwordProblems.join(', ') + '.'
            });
        }
    }

    if (!re) {
        errors.push({ id: 'af_repassword', errId: 'af_err_repassword', msg: 'Input field required.' });
    } else if (pw && re !== pw) {
        errors.push({ id: 'af_repassword', errId: 'af_err_repassword', msg: 'Passwords do not match.' });
    }

    // ── Validate role ──────────────────────────────────────────────────
    var role = document.getElementById('af_role').value;
    if (!role) errors.push({ id: 'af_role', errId: 'af_err_role', msg: 'Please select a role.' });

    // ── Validate email ────────────────────────────────────────────────
    var email = (document.getElementById('af_email').value || '').trim();
    var emailDoubleAt = /@.*@/;
    if (!email) {
        errors.push({ id: 'af_email', errId: 'af_err_email', msg: 'Input field required.' });
    } else if (!email.includes('@')) {
        errors.push({ id: 'af_email', errId: 'af_err_email', msg: 'Missing: @ symbol.' });
    } else if (emailDoubleAt.test(email)) {
        errors.push({ id: 'af_email', errId: 'af_err_email', msg: 'Only one @ symbol allowed.' });
    } else {
        var emailDom = (email.split('@')[1] || '').toLowerCase();
        if (emailDom !== 'gmail.com' && emailDom !== 'csucc.edu.ph') {
            errors.push({ id: 'af_email', errId: 'af_err_email', msg: 'Invalid domain. Use gmail.com or csucc.edu.ph.' });
        }
    }

    // Duplicate flags from blur listeners
    if (afUsernameTaken) errors.push({ id: 'af_username', errId: 'af_err_username', msg: 'Username already exists.' });
    if (afPasswordTaken) errors.push({ id: 'af_password', errId: 'af_err_password', msg: 'This password is already in use. Please choose a different password.' });
    if (afEmailTaken)    errors.push({ id: 'af_email',    errId: 'af_err_email',    msg: 'Email already exists.' });

    if (errors.length > 0) {
        errors.forEach(function(err) { afShowErr(err.id, err.errId, err.msg); });
        var firstEl = document.getElementById(errors.length ? errors[0].id : 'af_password');
        if (firstEl) { firstEl.scrollIntoView({ behavior: 'smooth', block: 'center' }); setTimeout(function() { firstEl.focus(); }, 300); }
        return;
    }

    var form = new FormData();
    form.append('action',      'add');
    form.append('username',    document.getElementById('af_username').value.trim());
    form.append('password',    document.getElementById('af_password').value);
    form.append('re_password', document.getElementById('af_repassword').value);
    form.append('role',        role);
    form.append('email',       document.getElementById('af_email').value.trim());
    if (window.userGrants && userGrants.canManageAdminAccess && role === 'admin') {
        form.append('manage_admin_access', '1');
        document.querySelectorAll('#af_access_content [data-access-privilege]:checked').forEach(function(input) {
            form.append('additional_privileges[]', input.value);
        });
        form.append('assignable_roles[]', 'user');
    }

    showActionReasonModal(function(reason) {
        form.set('reason', reason);
        confirmSensitiveAction(
            'Create this account with the selected role and access? A notification email will be sent to the account email address.',
            'Create Account',
            function(actorPassword) {
                form.set('actor_password', actorPassword);
                return fetch('../../db/db_users.php', { method: 'POST', body: form })
                    .then(function(r) {
                        var contentType = r.headers.get('content-type') || '';
                        if (!contentType.includes('application/json')) {
                            return r.text().then(function(text) {
                                throw new Error('Server returned non-JSON: ' + text.substring(0, 200));
                            });
                        }
                        return r.json();
                    })
                    .then(function(data) {
                        if (data.status === 'success') {
                            closeModal('addModal');
                            showToast(data.message || 'Account created successfully.', data.email_sent === false ? 'error' : 'success');
                            if (data.force_logout) {
                                window.location.replace('../../pages/login.php');
                            } else {
                                fetchUsers(currentPage);
                            }
                        }
                        return data;
                    });
            }
        );
    }, 'Enter the reason for creating this account.');
}

// ── DOMContentLoaded — eye toggles + blur duplicate checks ───────────────
document.addEventListener('DOMContentLoaded', function() {
    // Eye toggle helper
    function bindEye(btnId, inputId, iconId) {
        var btn  = document.getElementById(btnId);
        var inp  = document.getElementById(inputId);
        var icon = iconId ? document.getElementById(iconId) : (btn ? btn.querySelector('img') : null);
        if (!btn || !inp) return;
        btn.addEventListener('click', function() {
            var show = inp.type === 'password';
            inp.type = show ? 'text' : 'password';
            if (icon) icon.src = show ? '../../../images/icons/eye.png' : '../../../images/icons/eye-slash.png';
        });
    }
    bindEye('af_tog_pass',   'af_password',  'af_eye_pass');
    bindEye('af_tog_repass', 'af_repassword','af_eye_repass');
    // Edit modal eye toggles
    bindEye('ef_tog_pass',   'ef_password',  'ef_eye_pass');
    bindEye('ef_tog_repass', 'ef_repassword','ef_eye_repass');

    // Blur duplicate check: username
    var userInp = document.getElementById('af_username');
    if (userInp) {
        userInp.addEventListener('blur', function() {
            afCheckExistence('af_username', 'af_err_username', 'check_username', 'Username already exists.', function(v) { afUsernameTaken = v; });
        });
        userInp.addEventListener('input', function() {
            afUsernameTaken = false; afClearErr('af_username', 'af_err_username');
        });
    }
    // Blur duplicate check: email
    var emailInp = document.getElementById('af_email');
    if (emailInp) {
        emailInp.addEventListener('blur', function() {
            afCheckExistence('af_email', 'af_err_email', 'check_email', 'Email already exists.', function(v) { afEmailTaken = v; });
        });
        emailInp.addEventListener('input', function() {
            afEmailTaken = false; afClearErr('af_email', 'af_err_email');
        });
    }
    // Blur duplicate check: password
    var passInp = document.getElementById('af_password');
    if (passInp) {
        passInp.addEventListener('blur', function() {
            afCheckExistence('af_password', 'af_err_password', 'check_password', 'This password is already in use. Please choose a different password.', function(v) {
                afPasswordTaken = v;
                if (v) { document.getElementById('af_pass_strength').textContent = ''; }
            });
        });
    }
});

// ── Edit Modal ────────────────────────────────────────────────────────────

// Reuse afGetChecks() rules but mapped to ef_ IDs
// Password fields are optional on edit — only validated if either is filled
function efGetChecks() {
    var checks = afGetChecks();
    var mapped = checks.map(function(rule) {
        return {
            id:          rule.id.replace(/^af_/, 'ef_'),
            errId:       rule.errId.replace(/^af_err_/, 'ef_err_'),
            validations: rule.validations
        };
    // Skip security questions — not re-entered on edit
    }).filter(function(rule) {
        return rule.id !== 'ef_auth1' && rule.id !== 'ef_auth2' && rule.id !== 'ef_auth3';
    });

    var pwVal     = function() { return (document.getElementById('ef_password')   || {}).value || ''; };
    var reVal     = function() { return (document.getElementById('ef_repassword') || {}).value || ''; };
    var anyFilled = function() { return pwVal().length > 0 || reVal().length > 0; };

    // Override ef_password: only validate if something is typed
    var passRule = mapped.find(function(r) { return r.id === 'ef_password'; });
    if (passRule) {
        passRule.validations = [
            { test: function(v) { if (!anyFilled()) return true; return v.length >= 8 && v.length <= 12; }, msg: '8–12 characters required.' },
            { test: function(v) { if (!anyFilled()) return true; return /[A-Z]/.test(v); }, msg: 'Needs an uppercase letter.' },
            { test: function(v) { if (!anyFilled()) return true; return /[a-z]/.test(v); }, msg: 'Needs a lowercase letter.' },
            { test: function(v) { if (!anyFilled()) return true; return /\d/.test(v); }, msg: 'Needs a digit.' },
            { test: function(v) { if (!anyFilled()) return true; return /[\W_]/.test(v); }, msg: 'Needs a special character.' },
            { test: function(v) { if (!anyFilled()) return true; return !/\s/.test(v); }, msg: 'No spaces allowed.' }
        ];
    }

    // Override ef_repassword: only validate if something is typed
    var repassRule = mapped.find(function(r) { return r.id === 'ef_repassword'; });
    if (repassRule) {
        repassRule.validations = [
            { test: function(v) { if (!anyFilled()) return true; return v.length > 0; }, msg: 'Please retype the new password.' },
            { test: function(v) {
                if (!anyFilled()) return true;
                return v === pwVal();
            }, msg: 'Passwords do not match.' }
        ];
    }

    return mapped;
}

// Password strength + match for edit modal
function efCheckPass() {
    var pw  = document.getElementById('ef_password').value;
    var el  = document.getElementById('ef_pass_strength');
    var err = document.getElementById('ef_err_password');
    err.textContent = ''; err.classList.remove('visible');
    document.getElementById('ef_password').classList.remove('form-error');
    if (!pw) { el.textContent = ''; return; }
    var upper = /[A-Z]/.test(pw), lower = /[a-z]/.test(pw),
        hasD  = /\d/.test(pw),    spec  = /[\W_]/.test(pw),
        len   = pw.length >= 8 && pw.length <= 12, noSp = !/\s/.test(pw);
    var missing = [];
    if (!len)  missing.push('8-12 characters');
    if (!noSp) missing.push('no spaces');
    if (!upper)missing.push('uppercase letter');
    if (!lower)missing.push('lowercase letter');
    if (!hasD) missing.push('digit');
    if (!spec) missing.push('special character');
    var score    = [upper, lower, hasD, spec, len, noSp].filter(Boolean).length;
    var strength = score >= 6 ? 'Strong' : score >= 4 ? 'Medium' : 'Weak';
    el.textContent = 'Password strength: ' + strength + (missing.length ? '. Missing: ' + missing.join(', ') : '');
    el.style.color = strength === 'Strong' ? '#059669' : strength === 'Medium' ? '#d97706' : '#dc2626';
    el.style.fontSize = '11px'; el.style.fontWeight = '600';
    efCheckPassMatch();
}

function efCheckPassMatch() {
    var pw = document.getElementById('ef_password').value;
    var re = document.getElementById('ef_repassword').value;
    var el = document.getElementById('ef_pass_match');
    
    // Always clear first
    el.textContent = '';
    el.style.color = '';
    
    if (!pw || !re) { 
        return; 
    }
    
    if (pw === re) { 
        el.textContent = 'Passwords match.'; 
        el.style.color = '#059669'; 
    } else { 
        el.textContent = 'Passwords do not match!'; 
        el.style.color = '#dc2626'; 
    }
    
    el.style.fontSize = '11px'; 
    el.style.fontWeight = '600';
}

// Age auto-calc for edit modal
function efCalcAge() {
    var val = document.getElementById('ef_birthdate').value;
    if (!val) return;
    var b = new Date(val), today = new Date();
    var age = today.getFullYear() - b.getFullYear();
    var m = today.getMonth() - b.getMonth();
    if (m < 0 || (m === 0 && today.getDate() < b.getDate())) age--;
    document.getElementById('ef_age').value = age >= 0 ? age : '';
}

function openEditModal(userId) {
    fetch('../../db/db_users.php?get=1&id=' + encodeURIComponent(userId))
        .then(function(r) { return r.json(); })
        .then(function(data) {
            if (data.status !== 'success') { showToast('User not found.', 'error'); return; }
            var u = data.user;

            // Clear previous errors
            document.querySelectorAll('#editForm .af-err').forEach(function(el) {
                el.textContent = ''; el.classList.remove('visible');
            });
            document.querySelectorAll('#editForm .af-input').forEach(function(el) {
                el.classList.remove('form-error');
            });
            document.getElementById('ef_pass_strength').textContent = '';
            document.getElementById('ef_pass_match').textContent    = '';

            // Populate fields
            document.getElementById('editUserId').value    = u.id;
            document.getElementById('ef_first').value      = u.first_name     || '';
            document.getElementById('ef_middle').value     = u.middle_initial || '';
            document.getElementById('ef_last').value       = u.last_name      || '';
            document.getElementById('ef_ext').value        = u.ex_name        || '';
            document.getElementById('ef_sex').value        = u.sex            || '';
            document.getElementById('ef_birthdate').value  = u.birthdate      || '';
            document.getElementById('ef_age').value        = u.age            || '';
            document.getElementById('ef_purok').value      = u.purok          || '';
            document.getElementById('ef_barangay').value   = u.barangay       || '';
            document.getElementById('ef_city').value       = u.city           || '';
            document.getElementById('ef_province').value   = u.province       || '';
            document.getElementById('ef_country').value    = u.country        || '';
            document.getElementById('ef_zip').value        = u.zip_code       || '';
            document.getElementById('ef_email').value      = u.email_address  || '';
            document.getElementById('ef_username').value   = u.username       || '';
            document.getElementById('ef_password').value   = '';
            document.getElementById('ef_repassword').value = '';
            document.getElementById('ef_role').value       = u.role           || 'user';
            document.getElementById('ef_status').value     = u.status         || 'pending';

            var roleSelect = document.getElementById('ef_role');
            afConfigureEditRoleOptions(roleSelect, u.role || 'user');

            // Admin actors: role is always locked (cannot reassign roles)
            // Super admin: role is always editable
            roleSelect.disabled = window.sessionRole !== 'super_admin';

            // Admin actors: status is editable only for regular users (not other admins/super admins)
            // Super admin: status is always editable
            var targetIsElevated = (u.role === 'admin' || u.role === 'super_admin');
            document.getElementById('ef_status').disabled = (window.sessionRole === 'admin' && targetIsElevated);

            efUpdateRoleAvailability();
            efAdminAccessState = {
                privileges: data.additional_privileges || [],
                roles: data.assignable_roles || []
            };
            afRenderAdminAccess(u.role || 'user', data.additional_privileges || [], data.assignable_roles || []);

            openModal('editModal');
        });
}

function efUpdateRoleAvailability() {
    var roleSelect = document.getElementById('ef_role');
    var statusSelect = document.getElementById('ef_status');
    var roleNote = document.getElementById('ef_role_blocked_note');
    if (!roleSelect || !statusSelect) return;

    var statusIsActive = statusSelect.value === 'approved';
    roleSelect.disabled = window.sessionRole !== 'super_admin' || !statusIsActive;
    if (roleNote) {
        roleNote.style.display = (!statusIsActive && window.sessionRole === 'super_admin') ? 'block' : 'none';
    }
}

function submitEdit(e) {
    e.preventDefault();

    // Clear previous errors
    document.querySelectorAll('#editForm .af-err').forEach(function(el) {
        el.textContent = ''; el.classList.remove('visible');
    });
    document.querySelectorAll('#editForm .af-input').forEach(function(el) {
        el.classList.remove('form-error');
    });
    // Run validation
    var checks = efGetChecks();
    var errors = [];
    for (var i = 0; i < checks.length; i++) {
        var rule = checks[i];
        var inp  = document.getElementById(rule.id);
        if (!inp) continue;
        var val  = inp.value || '';
        for (var j = 0; j < rule.validations.length; j++) {
            var v = rule.validations[j];
            if (!v.test(val)) {
                errors.push({ id: rule.id, errId: rule.errId, msg: typeof v.msg === 'function' ? v.msg(val) : v.msg });
                break;
            }
        }
    }

    if (errors.length > 0) {
        errors.forEach(function(err) { afShowErr(err.id, err.errId, err.msg); });
        var firstEl = document.getElementById(errors[0].id);
        if (firstEl) {
            firstEl.scrollIntoView({ behavior: 'smooth', block: 'center' });
            setTimeout(function() { firstEl.focus(); }, 300);
        }
        return;
    }

    var userId = document.getElementById('editUserId').value;
    var form = new FormData();
    form.append('action',        'edit');
    form.append('user_id',       userId);
    form.append('first_name',    document.getElementById('ef_first').value.trim());
    form.append('middle_initial',document.getElementById('ef_middle').value.trim());
    form.append('last_name',     document.getElementById('ef_last').value.trim());
    form.append('ex_name',       document.getElementById('ef_ext').value.trim());
    form.append('sex',           document.getElementById('ef_sex').value);
    form.append('birthdate',     document.getElementById('ef_birthdate').value);
    form.append('age',           document.getElementById('ef_age').value);
    form.append('purok',         document.getElementById('ef_purok').value.trim());
    form.append('barangay',      document.getElementById('ef_barangay').value.trim());
    form.append('city',          document.getElementById('ef_city').value.trim());
    form.append('province',      document.getElementById('ef_province').value.trim());
    form.append('country',       document.getElementById('ef_country').value.trim());
    form.append('zip_code',      document.getElementById('ef_zip').value.trim());
    form.append('email_address', document.getElementById('ef_email').value.trim());
    form.append('username',      document.getElementById('ef_username').value.trim());
    var newPass = document.getElementById('ef_password').value;
    if (newPass.length > 0) { form.append('password', newPass); }
    form.append('role',          document.getElementById('ef_role').value);
    form.append('status',        document.getElementById('ef_status').value);
    if (window.userGrants && userGrants.canManageAdminAccess && document.getElementById('ef_role').value === 'admin') {
        form.append('manage_admin_access', '1');
        document.querySelectorAll('#ef_admin_access_content [data-access-privilege]:checked').forEach(function(input) {
            form.append('additional_privileges[]', input.value);
        });
        form.append('assignable_roles[]', 'user');
    }

    showActionReasonModal(function(reason) {
        form.append('reason', reason);
        confirmSensitiveAction(
            'Save changes to this account? This may update its profile and access.',
            'Save Changes',
            function(actorPassword) {
                form.append('actor_password', actorPassword);
                return fetch('../../db/db_users.php', { method: 'POST', body: form })
                    .then(function(r) { return r.json(); })
                    .then(function(data) {
                        if (data.status === 'success') {
                            closeModal('editModal');
                            showToast(data.message, data.email_sent === false ? 'error' : 'success');
                            if (data.force_logout) {
                                window.location.replace('../../pages/login.php');
                            } else {
                                fetchUsers(currentPage);
                            }
                        } else if (data.field !== 'actor_password') {
                            var editMessage = data.message || '';
                            if (data.field === 'password' || editMessage.toLowerCase().includes('password')) {
                                afShowErr('ef_password', 'ef_err_password', editMessage || 'This password is already in use. Please change the password.');
                                var passwordInput = document.getElementById('ef_password');
                                if (passwordInput) {
                                    passwordInput.scrollIntoView({ behavior: 'smooth', block: 'center' });
                                    passwordInput.focus();
                                }
                            } else {
                                showToast(editMessage || 'Failed.', 'error');
                            }
                        }
                        return data;
                    });
            }
        );
    });
}

var currentPage   = 1;
var currentFilters = { search: '', role: '', status: '', date_from: '', date_to: '' };
var currentLimit  = 5; // default rows per page

// Called when the rows-per-page dropdown changes
function changeLimit(val) {
    currentLimit = val === 'all' ? 'all' : parseInt(val, 10);
    fetchUsers(1);
}

// Rebuild the rows-per-page dropdown options based on total record count
function buildLimitOptions(total) {
    var sel = document.getElementById('rowsPerPage');
    if (!sel) return;
    var current = currentLimit === 'all' ? 'all' : String(currentLimit);
    var html = '';
    var ceiling = Math.max(5, currentLimit === 'all' ? 5 : currentLimit, Math.ceil(total / 5) * 5);
    if (ceiling < 5) ceiling = 5;
    for (var n = 5; n <= ceiling; n += 5) {
        html += '<option value="' + n + '"' + (current === String(n) ? ' selected' : '') + '>' + n + '</option>';
    }
    html += '<option value="all"' + (current === 'all' ? ' selected' : '') + '>All</option>';
    sel.innerHTML = html;
}
var pendingDelete = null;
var pendingDeleteName = '';
var pendingBlock  = null;
// var sessionRole = '<?php echo htmlspecialchars($_SESSION['user_role'] ?? 'user'); ?>';

// Load first page on DOM ready
document.addEventListener('DOMContentLoaded', function() {
    fetchUsers(1);
});

// Collect filter values and re-fetch from page 1
function applyFilters() {
    currentFilters.search    = document.getElementById('filterSearch').value.trim();
    currentFilters.role      = document.getElementById('filterRole').value;
    currentFilters.status    = document.getElementById('filterStatus').value;
    currentFilters.date_from = document.getElementById('filterDateFrom').value;
    currentFilters.date_to   = document.getElementById('filterDateTo').value;
    fetchUsers(1);
}

// Reset all filters and reload
function clearFilters() {
    document.getElementById('filterSearch').value   = '';
    document.getElementById('filterRole').value     = '';
    document.getElementById('filterStatus').value   = '';
    document.getElementById('filterDateFrom').value = '';
    document.getElementById('filterDateTo').value   = '';
    currentFilters = { search: '', role: '', status: '', date_from: '', date_to: '' };
    fetchUsers(1);
}

// Fetch users from the backend with current filters and page
function fetchUsers(page) {
    currentPage = page;
    var limitParam = currentLimit === 'all' ? 99999 : currentLimit;
    var params = '?fetch=1&page=' + page
        + '&limit='     + limitParam
        + '&search='    + encodeURIComponent(currentFilters.search)
        + '&role='      + encodeURIComponent(currentFilters.role)
        + '&status='    + encodeURIComponent(currentFilters.status)
        + '&date_from=' + encodeURIComponent(currentFilters.date_from)
        + '&date_to='   + encodeURIComponent(currentFilters.date_to);

    fetch('../../db/db_users.php' + params)
        .then(function(r) { return r.json(); })
        .then(function(data) {
            if (data.status !== 'success') return;
            buildLimitOptions(data.total);
            renderTable(data.users);
            renderPagination(data.page, data.total_pages, data.total);
            document.getElementById('pagination-info').textContent = data.total > 0
                ? 'Page ' + data.page + ' of ' + (data.total_pages || 1) +
                    ' (' + data.total + ' record' + (data.total !== 1 ? 's' : '') + ')'
                : 'No users found';
        })
        .catch(function() { showToast('Failed to load users.', 'error'); });
}

// Role label helper
function roleLabel(role) {
    if (role === 'super_admin') return '<span style="background:#fef3c7;color:#92400e;padding:2px 8px;border-radius:999px;font-size:11px;font-weight:700;">Super Admin</span>';
    if (role === 'admin')       return '<span style="background:#dbeafe;color:#1e40af;padding:2px 8px;border-radius:999px;font-size:11px;font-weight:700;">Admin</span>';
    return '<span style="background:#f3f4f6;color:#374151;padding:2px 8px;border-radius:999px;font-size:11px;font-weight:700;">Member</span>';
}

// Status badge helper
function statusBadge(status) {
    var map = {
        approved:  'background:#dcfce7;color:#166534;',
        pending:   'background:#fef9c3;color:#854d0e;',
        rejected:  'background:#fee2e2;color:#991b1b;',
        blocked:   'background:#fef2f2;color:#dc2626;',
        suspended: 'background:#fef3c7;color:#92400e;'
    };
    var label = status === 'approved' ? 'Active' : (status === 'blocked' ? 'Blocked' : status.charAt(0).toUpperCase() + status.slice(1));
    var s = map[status] || 'background:#f3f4f6;color:#374151;';
    return '<span style="' + s + 'padding:2px 8px;border-radius:999px;font-size:11px;font-weight:700;">' + esc(label) + '</span>';
}

// Build table rows
function renderTable(users) {
    var tbody = document.getElementById('user-tbody');
    if (!users || users.length === 0) {
        tbody.innerHTML = '<tr><td colspan="7" style="padding:48px;text-align:center;color:#9ca3af;">No users found.</td></tr>';
        return;
    }
    var rows = '';
    for (var i = 0; i < users.length; i++) {
        var u = users[i];
        var fullName = [u.first_name, u.middle_initial ? u.middle_initial + '.' : '', u.last_name]
            .filter(Boolean).join(' ') || '-';
        var actionName = fullName === '-' ? u.username : fullName;
        var isBlocked = u.status === 'blocked';
        var deleteRequestPending = Number(u.pending_delete_request) === 1;
        var canDeletePermanently = window.sessionRole === 'super_admin'
            || Boolean(window.userGrants && window.userGrants.canDeletePermanently);
        var blockLabel  = isBlocked ? 'Unblock' : 'Block';
        var blockColor  = isBlocked ? '#059669' : '#d97706';

        rows += '<tr style="border-bottom:1px solid #e5e7eb;" onmouseover="this.style.background=\'#f9fafb\'" onmouseout="this.style.background=\'\'">'
            // ID
            + '<td style="padding:12px 16px;color:#6b7280;font-size:12px;">' + esc(u.id) + '</td>'
            // Identity
            + '<td style="padding:12px 16px;">'
            +   '<div style="font-weight:600;color:#111827;font-size:13px;">' + esc(fullName) + '</div>'
            +   '<div style="color:#9ca3af;font-size:11px;">' + esc(u.sex || '') + (u.age ? ' &bull; Age ' + esc(u.age) : '') + '</div>'
            + '</td>'
            // Contact
            + '<td style="padding:12px 16px;">'
            +   '<div style="color:#374151;font-size:13px;">' + esc(u.email_address) + '</div>'
            +   '<div style="color:#9ca3af;font-size:11px;">' + esc([u.city, u.province].filter(Boolean).join(', ') || '') + '</div>'
            + '</td>'
            // Credentials
            + '<td style="padding:12px 16px;">'
            +   '<div style="color:#111827;font-size:13px;font-weight:500;">' + esc(u.username) + '</div>'
            +   '<div style="color:#9ca3af;font-size:11px;">Joined ' + (u.created_time ? new Date(u.created_time).toLocaleDateString('en-PH', {year:'numeric',month:'short',day:'numeric'}) : '-') + '</div>'
            + '</td>'
            // Role
            + '<td style="padding:12px 16px;">' + roleLabel(u.role) + '</td>'
            // Status
            + '<td style="padding:12px 16px;">' + statusBadge(u.status) + '</td>'
            // Actions
            + '<td style="padding:12px 16px;text-align:center;">'
            +   '<details class="user-action-menu">'
            +     '<summary class="user-action-toggle" aria-label="Actions" title="Actions"></summary>'
            +     '<div class="user-action-list">'
            +       '<button class="is-view" data-action="view" data-id="' + esc(u.id) + '">View</button>'
            +       (u.status === 'pending'
                ? ''
                : ((!window.userGrants || window.userGrants.canEdit)
                ? (u.force_setup == 1
                    ? '<button class="is-edit" disabled title="Editing is unavailable until the user completes their personal information." style="opacity:0.45;cursor:not-allowed;pointer-events:none;" aria-disabled="true">Edit</button>'
                    : (deleteRequestPending
                        ? '<button class="is-edit" disabled title="Accounts with a pending deletion request cannot be edited." style="opacity:0.45;cursor:not-allowed;pointer-events:none;" aria-disabled="true">Edit</button>'
                        : (isBlocked
                        ? '<button class="is-edit" disabled title="Blocked accounts cannot be edited until unblocked." style="opacity:0.45;cursor:not-allowed;pointer-events:none;" aria-disabled="true">Edit</button>'
                        : '<button class="is-edit" data-action="edit" data-id="' + esc(u.id) + '">Edit</button>')))
                : ''))
            +       ((!window.userGrants || window.userGrants.canBlock)
                ? (u.status === 'pending' || (window.sessionRole === 'admin' && (u.role === 'admin' || u.role === 'super_admin'))
                    ? ''
                    : (deleteRequestPending
                        ? '<button class="' + (isBlocked ? 'is-active' : 'is-warning') + '" disabled title="Accounts with a pending deletion request cannot be blocked or unblocked." style="opacity:0.45;cursor:not-allowed;pointer-events:none;" aria-disabled="true">' + blockLabel + '</button>'
                        : '<button class="' + (isBlocked ? 'is-active' : 'is-warning') + '" data-action="block" data-id="' + esc(u.id) + '" data-status="' + esc(u.status) + '" data-role="' + esc(u.role) + '" data-name="' + esc(actionName) + '">' + blockLabel + '</button>'))
                : '')
            +       ((!window.userGrants || window.userGrants.canDelete)
                ? (u.status === 'pending'
                    ? ''
                    : (!canDeletePermanently && window.sessionRole === 'admin' && deleteRequestPending
                        ? '<button class="is-danger" disabled title="A deletion request for this user is already pending." style="opacity:0.45;cursor:not-allowed;pointer-events:none;" aria-disabled="true">Request Pending</button>'
                        : '<button class="is-danger" data-action="delete" data-id="' + esc(u.id) + '" data-name="' + esc(actionName) + '">' + (canDeletePermanently ? 'Delete' : 'Request Delete') + '</button>'))
                : '')
            +     '</div>'
            +   '</details>'
            + '</td>'
            + '</tr>';
    }
    tbody.innerHTML = rows;
}

// Build pagination controls
function renderPagination(page, totalPages) {
    var list = document.getElementById('pagination-list');
    if (totalPages <= 1) { list.innerHTML = ''; return; }

    var btn      = 'display:flex;align-items:center;justify-content:center;width:44px;height:44px;background:#fff;color:#374151;border:1px solid #d1d5db;font-size:13px;font-weight:500;text-decoration:none;';
    var activBtn = 'display:flex;align-items:center;justify-content:center;width:44px;height:44px;background:#fff;color:#7f1d1d;border:1px solid #d1d5db;font-size:13px;font-weight:700;text-decoration:none;';
    var ellipsis = 'display:flex;align-items:center;justify-content:center;width:44px;height:44px;color:#6b7280;font-size:13px;';
    var html = '';

    var prevDis = page === 1 ? 'pointer-events:none;opacity:.4;' : '';
    html += '<li><a href="#" onclick="fetchUsers(' + (page - 1) + ');return false;" style="' + btn + 'border-radius:6px 0 0 6px;' + prevDis + '">'
          + '<svg width="14" height="14" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="m15 19-7-7 7-7"/></svg>'
          + '</a></li>';

    function appendPage(p) {
        html += '<li><a href="#" onclick="fetchUsers(' + p + ');return false;" style="' + (p === page ? activBtn : btn) + '"' +
            (p === page ? ' aria-current="page"' : '') + '>' + p + '</a></li>';
    }

    if (totalPages <= 7) {
        for (var p = 1; p <= totalPages; p++) appendPage(p);
    } else {
        appendPage(1);
        if (page > 4) html += '<li><span style="' + ellipsis + '">...</span></li>';
        var start = Math.max(2, page - 1);
        var end = Math.min(totalPages - 1, page + 1);
        for (var p = start; p <= end; p++) appendPage(p);
        if (page < totalPages - 3) html += '<li><span style="' + ellipsis + '">...</span></li>';
        appendPage(totalPages);
    }

    var nextDis = page === totalPages ? 'pointer-events:none;opacity:.4;' : '';
    html += '<li><a href="#" onclick="fetchUsers(' + (page + 1) + ');return false;" style="' + btn + 'border-radius:0 6px 6px 0;' + nextDis + '">'
          + '<svg width="14" height="14" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="m9 5 7 7-7 7"/></svg>'
          + '</a></li>';

    list.innerHTML = html;
}

// ── View Modal ────────────────────────────────────────────────────────────
function openViewModal(userId) {
    fetch('../../db/db_users.php?get=1&id=' + encodeURIComponent(userId))
        .then(function(r) { return r.json(); })
        .then(function(data) {
            if (data.status !== 'success') { showToast('User not found.', 'error'); return; }
            var u = data.user;

            var fullName = [u.first_name, u.middle_initial ? u.middle_initial + '.' : '', u.last_name, u.ex_name]
                .filter(Boolean).join(' ') || '-';

            // Role badge colors
            var roleMeta = {
                super_admin: { label: 'Super Admin', bg: '#7f1d1d', color: '#fff' },
                admin:       { label: 'Admin',       bg: '#1d4ed8', color: '#fff' },
                user:        { label: 'Member',      bg: '#f3f4f6', color: '#374151' }
            };
            var rm = roleMeta[u.role] || roleMeta['user'];

            // Status badge colors
            var statusMeta = {
                approved: { label: 'Active', bg: '#d1fae5', color: '#065f46' },
                pending:  { label: 'Pending',  bg: '#fef3c7', color: '#92400e' },
                rejected: { label: 'Rejected', bg: '#fee2e2', color: '#991b1b' },
                blocked:  { label: 'Blocked', bg: '#fef2f2', color: '#dc2626' }
            };
            var sm = statusMeta[u.status] || { label: u.status || '-', bg: '#f3f4f6', color: '#374151' };

            function field(label, value) {
                return '<div>'
                    + '<label class="profile-field-label">' + esc(label) + '</label>'
                    + '<div class="profile-field-value">' + esc(String(value || '-')) + '</div>'
                    + '</div>';
            }

            var html = '';

            // ── Top card ──
            html += '<div class="profile-info-card" style="margin:16px 16px 0;">';
            html += '<div style="display:flex;align-items:center;gap:18px;flex-wrap:wrap;">';
            html += '<div style="min-width:0;">';
            html += '<div style="font-size:18px;font-weight:700;color:#111827;">' + esc(fullName) + '</div>';
            html += '<div style="color:#6b7280;font-size:13px;margin-top:4px;">@' + esc(u.username || '-') + '</div>';
            html += '<div style="display:inline-flex;align-items:center;padding:5px 12px;border-radius:999px;font-size:12px;font-weight:700;margin-top:10px;background:' + rm.bg + ';color:' + rm.color + ';">' + rm.label + '</div>';
            html += '</div></div>';

            // top info strip
            html += '<div class="profile-top-info">';
            html += '<div><div class="profile-top-info-label">Email</div><div class="profile-top-info-value">' + esc(u.email_address || '-') + '</div></div>';
            html += '<div><div class="profile-top-info-label">Registered</div><div class="profile-top-info-value">' + esc(u.created_time || '-') + '</div></div>';
            html += '<div><div class="profile-top-info-label">Status</div><div class="profile-top-info-value"><span style="display:inline-block;padding:3px 10px;border-radius:999px;font-size:12px;font-weight:700;background:' + sm.bg + ';color:' + sm.color + ';">' + sm.label + '</span></div></div>';
            html += '</div>';
            html += '</div>'; // end top card

            // ── Personal Information ──
            html += '<div class="profile-section-card" style="margin:12px 16px 0;">';
            html += '<div class="profile-section-body">';
            html += '<h3 class="profile-section-title">Personal Information</h3>';
            html += '<div class="profile-info-grid">';
            html += field('ID', u.id);
            html += field('First Name', u.first_name);
            html += field('Middle Initial', u.middle_initial);
            html += field('Last Name', u.last_name);
            html += field('Extension', u.ex_name);
            html += field('Sex', u.sex);
            html += field('Birthdate', u.birthdate);
            html += field('Age', u.age);
            html += field('Reviewed By', u.reviewed_by);
            html += field('Approved By', u.approved_by);
            html += '</div>';
            html += '</div></div>';

            // ── Address ──
            html += '<div class="profile-section-card" style="margin:12px 16px 16px;">';
            html += '<div class="profile-section-body">';
            html += '<h3 class="profile-section-title">Address</h3>';
            html += '<div class="profile-info-grid">';
            html += field('Purok/Street', u.purok);
            html += field('Barangay', u.barangay);
            html += field('Municipality/City', u.city);
            html += field('Province', u.province);
            html += field('Country', u.country);
            html += field('Zip Code', u.zip_code);
            html += '</div>';
            html += '</div></div>';

            document.getElementById('viewContent').innerHTML = html;
            // remove default padding since cards carry their own
            document.getElementById('viewContent').style.padding = '0';
            openModal('viewModal');
        });
}

// ── Delete Modal ──────────────────────────────────────────────────────────
function openDeleteModal(userId, name) {
    pendingDelete = userId;
    pendingDeleteName = name;

    var canDeletePermanently = (typeof sessionRole !== 'undefined' && sessionRole === 'super_admin')
        || (window.userGrants && userGrants.canDeletePermanently);
    var titleEl  = document.getElementById('deleteModalTitle');
    var msgEl    = document.getElementById('deleteMsg');
    var noteEl   = document.getElementById('deleteAdminNote');
    var confirmBtn = document.getElementById('deleteConfirmBtn');
    var evidenceWrap = document.getElementById('deleteEvidenceWrap');
    var evidenceInput = document.getElementById('deleteEvidence');
    var evidenceError = document.getElementById('deleteEvidenceErr');

    if (titleEl) titleEl.textContent = canDeletePermanently ? 'Remove User' : 'Request User Deletion';
    msgEl.textContent = canDeletePermanently
        ? 'This will permanently delete "' + name + '" and their related records. This cannot be undone.'
        : 'Submit a deletion request for "' + name + '". The super admin will review your reason.';
    if (noteEl) noteEl.style.display = canDeletePermanently ? 'none' : 'block';
    if (confirmBtn) confirmBtn.textContent = canDeletePermanently ? 'Yes, Remove' : 'Submit Request';
    if (evidenceWrap) evidenceWrap.style.display = canDeletePermanently ? 'block' : 'none';
    if (evidenceInput) evidenceInput.value = '';
    if (evidenceError) evidenceError.textContent = '';

    // Always show the reason field for all roles
    var reasonWrap = document.getElementById('deleteReasonWrap');
    if (reasonWrap) reasonWrap.style.display = 'block';

    // Clear previous reason
    var reasonEl = document.getElementById('deleteReason');
    if (reasonEl) reasonEl.value = '';
    clearRequiredFieldValidation('deleteReason', 'deleteReasonErr');

    document.getElementById('deleteConfirmBtn').onclick = executeDelete;
    openModal('deleteModal');
}

function executeDelete() {
    if (!validateRequiredTextField('deleteReason', 'deleteReasonErr')) return;
    var reason = document.getElementById('deleteReason').value.trim();

    if (!pendingDelete) return;
    var canDeletePermanently = (typeof sessionRole !== 'undefined' && sessionRole === 'super_admin')
        || (window.userGrants && userGrants.canDeletePermanently);
    var evidenceInput = document.getElementById('deleteEvidence');
    var evidenceError = document.getElementById('deleteEvidenceErr');
    if (canDeletePermanently && (!evidenceInput || !evidenceInput.files.length)) {
        if (evidenceError) evidenceError.textContent = 'Attach a supporting file before deleting the user.';
        if (evidenceInput) evidenceInput.focus();
        return;
    }
    if (evidenceError) evidenceError.textContent = '';
    var userId = pendingDelete;
    var userName = pendingDeleteName;
    var deletionEvidence = canDeletePermanently ? evidenceInput.files[0] : null;
    confirmSensitiveAction(
        canDeletePermanently
            ? 'Permanently delete "' + userName + '" and their related records? This cannot be undone.'
            : 'Submit a deletion request for "' + userName + '" to the super admin?',
        canDeletePermanently ? 'Delete Permanently' : 'Submit Request',
        function(actorPassword) {
            var form = new FormData();
            form.append('action', canDeletePermanently ? 'delete' : 'requestDelete');
            form.append('user_id', userId);
            form.append('reason', reason);
            form.append('actor_password', actorPassword);
            if (deletionEvidence) form.append('deletion_attachment', deletionEvidence);
            pendingDelete = null;
            pendingDeleteName = '';
            closeModal('deleteModal');

            return fetch('../../db/db_users.php', { method: 'POST', body: form })
                .then(function(r) { return r.json(); })
                .then(function(data) {
                    if (data.status === 'success') {
                        showToast(data.message || 'Done.', data.email_sent !== false ? 'success' : 'error');
                        fetchUsers(currentPage);
                    }
                    return data;
                });
        }
    );
}

// ── Block / Unblock Modal ────────────────────────────────────────────────
function openBlockModal(userId, currentStatus, name, currentRole) {
    var isBlocked  = currentStatus === 'blocked';
    var action     = isBlocked ? 'unblock' : 'block';
    pendingBlock   = { user_id: userId, action: action, name: name, role: currentRole };

    var icon  = document.getElementById('blockIcon');
    var title = document.getElementById('blockTitle');
    var msg   = document.getElementById('blockMsg');
    var btn   = document.getElementById('blockConfirmBtn');
    var reasonEl = document.getElementById('blockReason');
    var roleWrap = document.getElementById('unblockRoleWrap');
    var roleSelect = document.getElementById('unblockRole');
    if (roleWrap) roleWrap.style.display = isBlocked && currentRole === 'super_admin' ? 'block' : 'none';
    if (roleSelect) roleSelect.value = 'super_admin';

    icon.style.background = isBlocked ? '#dcfce7' : '#fef3c7';
    icon.innerHTML = isBlocked
        ? '<svg width="28" height="28" fill="none" stroke="#16a34a" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>'
        : '<svg width="28" height="28" fill="none" stroke="#d97706" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M18.364 18.364A9 9 0 005.636 5.636m12.728 12.728A9 9 0 015.636 5.636m12.728 12.728L5.636 5.636"/></svg>';

    title.textContent = isBlocked ? 'Unblock User?' : 'Block User?';
    msg.textContent   = 'Are you sure you want to ' + action + ' "' + name + '"?';
    btn.style.background = isBlocked ? '#059669' : '#d97706';
    btn.textContent      = isBlocked ? 'Yes, Unblock' : 'Yes, Block';
    btn.onclick          = executeBlock;
    var headerTitle = document.getElementById('blockHeaderTitle');
    if (headerTitle) headerTitle.textContent = isBlocked ? 'Unblock User' : 'Block User';

    // Reset reason
    if (reasonEl) reasonEl.value = '';
    clearRequiredFieldValidation('blockReason', 'blockReasonErr');

    openModal('blockModal');
}

function executeBlock() {
    if (!pendingBlock) return;

    var reasonEl = document.getElementById('blockReason');
    var reason   = (reasonEl ? reasonEl.value : '').trim();

    if (!validateRequiredTextField('blockReason', 'blockReasonErr')) return;

    var action = pendingBlock.action;
    var userId = pendingBlock.user_id;
    var userName = pendingBlock.name;
    var targetRole = pendingBlock.role;
    var unblockRole = targetRole === 'super_admin'
        ? (document.getElementById('unblockRole') || {}).value || 'super_admin'
        : '';
    var actionLabel = action === 'block' ? 'Block' : 'Unblock';
    confirmSensitiveAction(
        'Are you sure you want to ' + action + ' "' + userName + '"?',
        'Confirm ' + actionLabel,
        function(actorPassword) {
            var form = new FormData();
            form.append('action', action);
            form.append('user_id', userId);
            form.append('reason', reason);
            form.append('actor_password', actorPassword);
            if (action === 'unblock' && targetRole === 'super_admin') {
                form.append('unblock_role', unblockRole);
            }
            pendingBlock = null;
            closeModal('blockModal');
            return fetch('../../db/db_users.php', { method: 'POST', body: form })
                .then(function(r) { return r.json(); })
                .then(function(data) {
                    if (data.status === 'success') {
                        showToast(data.message || 'Done.', data.email_sent !== false ? 'success' : 'error');
                        if (data.force_logout) {
                            window.location.replace('../../pages/login.php');
                        } else {
                            fetchUsers(currentPage);
                        }
                    }
                    return data;
                });
        }
    );
}

// ── Modal helpers ─────────────────────────────────────────────────────────
function openModal(id) {
    document.getElementById(id).style.display = 'flex';
}
function closeModal(id) {
    document.getElementById(id).style.display = 'none';
}

// ── Toast ─────────────────────────────────────────────────────────────────
function showToast(msg, type) {
    showSystemMessage(msg, type);
}

// ── XSS escape ────────────────────────────────────────────────────────────
function esc(str) {
    return String(str == null ? '' : str)
        .replace(/&/g,  '&amp;')
        .replace(/</g,  '&lt;')
        .replace(/>/g,  '&gt;')
        .replace(/"/g,  '&quot;')
        .replace(/'/g,  '&#39;');
}

// ── Role Features Panel ───────────────────────────────────────────────────
var AF_ROLE_FEATURES = {
    super_admin: {
        label: 'Super Admin',
        description: 'Full unrestricted access to all system features and administration tools.',
        sections: [
            {
                title: 'Management',
                features: [
                    { name: 'User Management', perms: ['View', 'Add', 'Edit', 'Block/Unblock', 'Delete'] },
                    { name: 'Gym Classes', perms: ['View', 'Add', 'Edit', 'Delete'] },
                    { name: 'Payment Management', perms: ['View', 'Edit', 'Delete'] },
                    { name: 'User Approvals', perms: ['View', 'Approve', 'Reject'] },
                    { name: 'Activity Logs', perms: ['View All'] }
                ]
            },
            {
                title: 'Administration',
                features: [
                    { name: 'Deletion Requests', perms: ['View', 'Approve', 'Reject'] },
                    { name: 'Role Management', perms: ['View', 'Promote', 'Demote'] }
                ]
            },
            {
                title: 'Account',
                features: [
                    { name: 'Profile', perms: ['View', 'Edit'] }
                ]
            }
        ]
    },
    admin: {
        label: 'Admin',
        description: 'Manages members and day-to-day operations. No access to system administration.',
        sections: [
            {
                title: 'Management',
                features: [
                    { name: 'User Management', perms: ['View', 'Edit', 'Block/Unblock', 'Delete'] },
                    { name: 'Gym Classes', perms: ['View', 'Edit', 'Delete'] },
                    { name: 'Payment Management', perms: ['View', 'Edit', 'Delete'] },
                    { name: 'User Approvals', perms: ['View', 'Approve', 'Reject'] },
                    { name: 'Activity Logs', perms: ['View All'] }
                ]
            },
            {
                title: 'Account',
                features: [
                    { name: 'Profile', perms: ['View', 'Edit'] }
                ]
            }
        ],
        restricted: ['Deletion Requests', 'Role Management']
    },
    user: {
        label: 'Member',
        description: 'Standard gym member with access to personal features only.',
        sections: [
            {
                title: 'Gym',
                features: [
                    { name: 'My Class', perms: ['View', 'Enroll'] },
                    { name: 'My Progress', perms: ['View'] },
                    { name: 'Payment Status', perms: ['View'] }
                ]
            },
            {
                title: 'Account',
                features: [
                    { name: 'Activity Logs', perms: ['View Own'] },
                    { name: 'Profile', perms: ['View', 'Edit'] }
                ]
            }
        ],
        restricted: ['User Management', 'Gym Classes (Admin)', 'Payment Management', 'User Approvals', 'Deletion Requests', 'Role Management']
    }
};

function afRoleLabel(role) {
    var labels = { user: 'User', admin: 'Admin', super_admin: 'Super Admin' };
    return labels[role] || role;
}

function afConfigureAddRoleOptions() {
    var select = document.getElementById('af_role');
    if (!select || !window.userGrants) return;
    var roles = window.sessionRole === 'super_admin'
        ? Object.keys(userGrants.adminAccessConfig.roles)
        : (userGrants.assignableRoles || []).filter(function(role) { return role === 'user'; });
    select.innerHTML = '<option value="">Select Role</option>';
    roles.forEach(function(role) {
        var option = document.createElement('option');
        option.value = role;
        option.textContent = afRoleLabel(role);
        select.appendChild(option);
    });
}

function afConfigureEditRoleOptions(select, currentRole) {
    if (!select || !window.userGrants) return;
    var roles = window.sessionRole === 'super_admin'
        ? Object.keys(userGrants.adminAccessConfig.roles)
        : (userGrants.assignableRoles || []).filter(function(role) { return role === 'user'; });
    if (roles.indexOf(currentRole) === -1) roles.push(currentRole);
    roles.forEach(function(role) {
        if (!Array.prototype.some.call(select.options, function(option) { return option.value === role; })) {
            var option = document.createElement('option');
            option.value = role;
            option.textContent = afRoleLabel(role);
            select.appendChild(option);
        }
    });
    Array.prototype.forEach.call(select.options, function(option) {
        option.disabled = option.value !== currentRole && roles.indexOf(option.value) === -1;
    });
}

function afBuildAdminAccessHtml(prefix, selectedPrivileges) {
    var config = userGrants.adminAccessConfig;
    var html = '<p style="font-size:12px;font-weight:700;color:#374151;margin:0 0 6px;">Default Privileges</p>';
    AF_ROLE_FEATURES.admin.sections.forEach(function(section) {
        section.features.forEach(function(feature) {
            html += '<div style="display:flex;align-items:flex-start;justify-content:space-between;padding:6px 0;border-bottom:1px solid #f3f4f6;">'
                + '<span style="font-size:12px;font-weight:600;color:#374151;min-width:140px;">' + esc(feature.name) + '</span>'
                + '<div style="display:flex;flex-wrap:wrap;justify-content:flex-end;gap:3px;flex:1;">';
            feature.perms.forEach(function(permission) {
                html += '<span style="font-size:10px;padding:2px 6px;border-radius:12px;background:#dcfce7;color:#166534;font-weight:600;text-align:center;white-space:nowrap;">'
                    + esc(permission) + '</span>';
            });
            html += '</div></div>';
        });
    });
    html += '<p style="font-size:12px;font-weight:700;color:#374151;margin:12px 0 6px;">Additional Privileges</p>'
        + '<p style="font-size:11px;color:#6b7280;margin:0 0 6px;">Select only the extra access this Admin account should receive.</p>';
    Object.keys(config.additional).forEach(function(key) {
        var checked = selectedPrivileges.indexOf(key) !== -1 ? ' checked' : '';
        html += '<label style="display:flex;align-items:center;gap:7px;font-size:12px;color:#374151;padding:4px 0;">'
            + '<input type="checkbox" id="' + prefix + '_priv_' + esc(key.replace(/[^a-z0-9]+/gi, '_')) + '"'
            + ' data-access-privilege value="' + esc(key) + '"' + checked + '>'
            + esc(config.additional[key]) + '</label>';
    });
    return html;
}

function afRenderAdminAccess(role, selectedPrivileges, selectedRoles) {
    var wrap = document.getElementById('ef_admin_access_wrap');
    var content = document.getElementById('ef_admin_access_content');
    if (!wrap || !content) return;
    var visible = window.userGrants && userGrants.canManageAdminAccess && role === 'admin';
    wrap.style.display = visible ? 'block' : 'none';
    if (!visible) {
        content.innerHTML = '';
        return;
    }
    efAdminAccessState = {
        privileges: selectedPrivileges.slice(),
        roles: selectedRoles.slice()
    };
    content.innerHTML = afBuildAdminAccessHtml('ef', selectedPrivileges);
}

function efUpdateAdminAccess() {
    var wrap = document.getElementById('ef_admin_access_wrap');
    if (wrap && wrap.style.display !== 'none') {
        efAdminAccessState.privileges = Array.prototype.map.call(
            document.querySelectorAll('#ef_admin_access_content [data-access-privilege]:checked'),
            function(input) { return input.value; }
        );
        efAdminAccessState.roles = Array.prototype.map.call(
            document.querySelectorAll('#ef_admin_access_content [data-assignable-role]:checked'),
            function(input) { return input.value; }
        );
    }
    afRenderAdminAccess(
        document.getElementById('ef_role').value,
        efAdminAccessState.privileges,
        efAdminAccessState.roles
    );
}

function afUpdateRoleFeatures() {
    var role = document.getElementById('af_role').value;
    var wrap = document.getElementById('af_access_wrap');
    var content = document.getElementById('af_access_content');
    var body = document.getElementById('af_access_body');
    var chevron = document.getElementById('af_access_chevron');

    if (!role) {
        wrap.style.display = 'none';
        return;
    }

    var data = AF_ROLE_FEATURES[role];
    if (!data) { wrap.style.display = 'none'; return; }
    var showAdminConfig = role === 'admin' && window.userGrants && userGrants.canManageAdminAccess;

    var html = '';

    // Role badge + description
    var badgeColor = role === 'super_admin' ? '#7f1d1d' : role === 'admin' ? '#1e3a5f' : '#065f46';
    html += '<div style="display:flex;align-items:center;gap:8px;margin-bottom:10px;">'
          +   '<span style="background:' + badgeColor + ';color:#fff;font-size:11px;font-weight:700;padding:2px 10px;border-radius:20px;letter-spacing:.04em;white-space:nowrap;">' + esc(data.label) + '</span>'
          +   '<span style="font-size:12px;color:#6b7280;">' + esc(data.description) + '</span>'
          + '</div>';

    if (!showAdminConfig) {
        data.sections.forEach(function(section) {
            html += '<p style="font-size:11px;font-weight:700;color:#9ca3af;text-transform:uppercase;letter-spacing:.06em;margin:10px 0 6px;">' + esc(section.title) + '</p>';
            section.features.forEach(function(feat) {
                html += '<div style="display:flex;align-items:flex-start;justify-content:space-between;padding:6px 0;border-bottom:1px solid #f3f4f6;">'
                      +   '<span style="font-size:12px;font-weight:600;color:#374151;min-width:140px;">' + esc(feat.name) + '</span>'
                      +   '<div style="display:grid;grid-template-columns:repeat(5,1fr);gap:3px;flex:1;">';
                feat.perms.forEach(function(p) {
                    html += '<span style="font-size:10px;padding:2px 4px;border-radius:12px;background:#dcfce7;color:#166534;font-weight:600;text-align:center;white-space:nowrap;overflow:hidden;text-overflow:ellipsis;">' + esc(p) + '</span>';
                });
                html += '</div></div>';
            });
        });
    }

    // Restricted features
    if (!showAdminConfig && data.restricted && data.restricted.length) {
        html += '<p style="font-size:11px;font-weight:700;color:#9ca3af;text-transform:uppercase;letter-spacing:.06em;margin:10px 0 6px;">No Access</p>';
        html += '<div style="display:flex;flex-wrap:wrap;gap:4px;">';
        data.restricted.forEach(function(r) {
            html += '<span style="font-size:10px;padding:2px 8px;border-radius:12px;background:#fee2e2;color:#991b1b;font-weight:600;">' + esc(r) + '</span>';
        });
        html += '</div>';
    }

    if (showAdminConfig) {
        html += '<div style="margin-top:12px;padding-top:10px;border-top:1px solid #e5e7eb;">'
            + afBuildAdminAccessHtml('af', [])
            + '</div>';
    }

    content.innerHTML = html;
    wrap.style.display = 'block';
    // Auto-open when role is selected
    body.style.display = 'block';
    body.style.maxHeight = '220px';
    body.style.overflowY = 'auto';
    chevron.style.transform = 'rotate(180deg)';
}

function afToggleAccess() {
    var body = document.getElementById('af_access_body');
    var chevron = document.getElementById('af_access_chevron');
    var open = body.style.display !== 'none';
    body.style.display = open ? 'none' : 'block';
    chevron.style.transform = open ? 'rotate(0deg)' : 'rotate(180deg)';
}
