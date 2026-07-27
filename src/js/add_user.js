// ── Add User Modal — full validation mirroring register.js + con_register.js ──

var afEmailTaken    = false;
var afUsernameTaken = false;
var afPasswordTaken = false;

// ── Open / Close ─────────────────────────────────────────────────────────
function openAddModal() {
    document.getElementById('addForm').reset();
    document.getElementById('af_id').value      = '';
    document.getElementById('af_age').value     = '';
    document.getElementById('af_pass_strength').textContent = '';
    document.getElementById('af_pass_match').textContent    = '';
    // Clear all error divs
    document.querySelectorAll('#addForm .af-err').forEach(function(el) {
        el.textContent = ''; el.classList.remove('visible');
    });
    document.querySelectorAll('#addForm .af-input').forEach(function(el) {
        el.classList.remove('form-error');
    });
    afEmailTaken = false; afUsernameTaken = false; afPasswordTaken = false;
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
    var len     = pw.length >= 8 && pw.length <= 20;
    var noSpace = !/\s/.test(pw);
    var missing = [];
    if (!len)     missing.push('8-20 characters');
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
    var fd = new FormData();
    fd.append(fieldId === 'af_email' ? 'email' : fieldId === 'af_username' ? 'username' : 'password', val);
    fd.append(checkParam, '1');
    fetch('../../db/db_register.php', { method: 'POST', body: fd })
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
            { test: function(v) { return !/[_]$/.test(v.trim()); },                         msg: 'Must not end with underscore.' },
            { test: function(v) { return !/_.*_/.test(v); },                                msg: 'Only one _ symbol allowed.' },
            { test: function(v) { return !/__/.test(v); },                                   msg: 'Consecutive underscores are not allowed.' },
            { test: function(v) { return /_/.test(v); },                                     msg: 'Must contain an underscore.' },
            { test: function(v) { return /_\d+$/.test(v); },                                msg: 'Underscore must be followed by digits.' },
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

    var checks = afGetChecks();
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
                break; // first error per field only
            }
        }
    }

    // Check duplicate flags set by blur listeners
    if (afEmailTaken)    errors.push({ id: 'af_email',    errId: 'af_err_email',    msg: 'Email already exists.' });
    if (afUsernameTaken) errors.push({ id: 'af_username', errId: 'af_err_username', msg: 'Username already exists.' });
    if (afPasswordTaken) errors.push({ id: 'af_password', errId: 'af_err_password', msg: 'Password already taken.' });

    if (errors.length > 0) {
        errors.forEach(function(err) { afShowErr(err.id, err.errId, err.msg); });
        var firstEl = document.getElementById(errors[0].id);
        if (firstEl) { firstEl.scrollIntoView({ behavior: 'smooth', block: 'center' }); setTimeout(function() { firstEl.focus(); }, 300); }
        return;
    }

    var form = new FormData();
    form.append('action',          'add');
    form.append('id',              document.getElementById('af_id').value.trim());
    form.append('first_name',      document.getElementById('af_first').value.trim());
    form.append('middle_initial',  document.getElementById('af_middle').value.trim());
    form.append('last_name',       document.getElementById('af_last').value.trim());
    form.append('extension_name',  document.getElementById('af_ext').value.trim());
    form.append('sex',             document.getElementById('af_sex').value);
    form.append('birthdate',       document.getElementById('af_birthdate').value);
    form.append('age',             document.getElementById('af_age').value);
    form.append('purok',           document.getElementById('af_purok').value.trim());
    form.append('barangay',        document.getElementById('af_barangay').value.trim());
    form.append('city',            document.getElementById('af_city').value.trim());
    form.append('province',        document.getElementById('af_province').value.trim());
    form.append('country',         document.getElementById('af_country').value.trim());
    form.append('zipcode',         document.getElementById('af_zip').value.trim());
    form.append('email',           document.getElementById('af_email').value.trim());
    form.append('username',        document.getElementById('af_username').value.trim());
    form.append('password',        document.getElementById('af_password').value);
    form.append('re_password',     document.getElementById('af_repassword').value);
    form.append('auth1',           document.getElementById('af_auth1').value.trim());
    form.append('auth2',           document.getElementById('af_auth2').value.trim());
    form.append('auth3',           document.getElementById('af_auth3').value.trim());

    fetch('../../db/db_users.php', { method: 'POST', body: form })
        .then(function(r) { return r.json(); })
        .then(function(data) {
            if (data.status === 'success') {
                closeModal('addModal');
                showToast('User registered successfully.', 'success');
                fetchUsers(currentPage);
            } else {
                showToast(data.message || 'Registration failed.', 'error');
            }
        })
        .catch(function() { showToast('Request failed.', 'error'); });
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
    bindEye('af_tog_auth1',  'af_auth1',     null);
    bindEye('af_tog_auth2',  'af_auth2',     null);
    bindEye('af_tog_auth3',  'af_auth3',     null);
    // Edit modal eye toggles
    bindEye('ef_tog_pass',   'ef_password',  'ef_eye_pass');
    bindEye('ef_tog_repass', 'ef_repassword','ef_eye_repass');

    // Blur duplicate checks
    var emailInp = document.getElementById('af_email');
    if (emailInp) {
        emailInp.addEventListener('blur', function() {
            afCheckExistence('af_email', 'af_err_email', 'check_email', 'Email already exists.', function(v) { afEmailTaken = v; });
        });
        emailInp.addEventListener('input', function() {
            afEmailTaken = false; afClearErr('af_email', 'af_err_email');
        });
    }
    var userInp = document.getElementById('af_username');
    if (userInp) {
        userInp.addEventListener('blur', function() {
            afCheckExistence('af_username', 'af_err_username', 'check_username', 'Username already exists.', function(v) { afUsernameTaken = v; });
        });
        userInp.addEventListener('input', function() {
            afUsernameTaken = false; afClearErr('af_username', 'af_err_username');
        });
    }
    var passInp = document.getElementById('af_password');
    if (passInp) {
        passInp.addEventListener('blur', function() {
            afCheckExistence('af_password', 'af_err_password', 'check_password', 'Password already taken.', function(v) {
                afPasswordTaken = v;
                if (v) { document.getElementById('af_pass_strength').textContent = ''; }
            });
        });
    }
});

// ── Edit Modal ────────────────────────────────────────────────────────────

// Reuse afGetChecks() rules but mapped to ef_ IDs
// Keeps password + repassword fields (edit requires re-setting password)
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

    // Fix: override ef_repassword to compare against ef_password (not af_password)
    var repassRule = mapped.find(function(r) { return r.id === 'ef_repassword'; });
    if (repassRule) {
        repassRule.validations = [
            { test: function(v) { return v.length > 0; }, msg: 'Input field required.' },
            { test: function(v) {
                var pw = document.getElementById('ef_password').value;
                return v === pw;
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
        len   = pw.length >= 8 && pw.length <= 20, noSp = !/\s/.test(pw);
    var missing = [];
    if (!len)  missing.push('8-20 characters');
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

            openModal('editModal');
        });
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
    form.append('password',      document.getElementById('ef_password').value);
    form.append('role',          document.getElementById('ef_role').value);
    form.append('status',        document.getElementById('ef_status').value);

    fetch('../../db/db_users.php', { method: 'POST', body: form })
        .then(function(r) { return r.json(); })
        .then(function(data) {
            if (data.status === 'success') {
                closeModal('editModal');
                showToast(data.message, 'success');
                fetchUsers(currentPage);
            } else {
                showToast(data.message || 'Failed.', 'error');
            }
        })
        .catch(function() { showToast('Request failed.', 'error'); });
}
