var sEmailTaken = false;
var originalEmail = "";
var pwPasswordTaken = false;

// ── Field error helper ────────────────────────────────────────────────────
function sShowErr(inputId, errId, msg) {
    var inp = document.getElementById(inputId);
    var err = document.getElementById(errId);
    if (inp) inp.classList.add('form-error');
    if (err) { err.textContent = msg; err.classList.add('visible'); }
    if (inp) {
        var onInputHandler = function() {
            inp.classList.remove('form-error');
            if (err) { err.textContent = ''; err.classList.remove('visible'); }
            inp.removeEventListener('input', onInputHandler);
        };
        inp.addEventListener('input', onInputHandler);
    }
}

function sClearErr(inputId, errId) {
    var inp = document.getElementById(inputId);
    var err = document.getElementById(errId);
    if (inp) inp.classList.remove('form-error');
    if (err) { err.textContent = ''; err.classList.remove('visible'); }
}

// ── Age auto-calculate ────────────────────────────────────────────────────
function sCalcAge() {
    var val = document.getElementById('s_birthdate').value;
    if (!val) return;
    var b = new Date(val), today = new Date();
    var age = today.getFullYear() - b.getFullYear();
    var m = today.getMonth() - b.getMonth();
    if (m < 0 || (m === 0 && today.getDate() < b.getDate())) age--;
    document.getElementById('s_age').value = age >= 0 ? age : '';
}

// ── Password strength + match for Change Password Form ────────────────────
function pwCheckPass() {
    var pw  = document.getElementById('pw_new').value;
    var el  = document.getElementById('pw_pass_strength');
    var err = document.getElementById('pw_err_new');
    if (err) { err.textContent = ''; err.classList.remove('visible'); }
    document.getElementById('pw_new').classList.remove('form-error');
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
    pwCheckPassMatch();
}

function pwCheckPassMatch() {
    var pw  = document.getElementById('pw_new').value;
    var re  = document.getElementById('pw_confirm').value;
    var el  = document.getElementById('pw_pass_match');
    var err = document.getElementById('pw_err_confirm');
    if (err) { err.textContent = ''; err.classList.remove('visible'); }
    document.getElementById('pw_confirm').classList.remove('form-error');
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

// ── Duplicate checks (blur) ───────────────────────────────────────────────
function sCheckExistence(fieldId, errId, checkParam, existsMsg, flagSetter) {
    var inp = document.getElementById(fieldId);
    if (!inp) return;
    var val = inp.value.trim();
    if (!val) { sClearErr(fieldId, errId); flagSetter(false); return; }
    var fd = new FormData();
    fd.append(fieldId === 's_email' ? 'email' : 'username', val);
    fd.append(checkParam, '1');
    fetch('../../db/db_register.php', { method: 'POST', body: fd })
        .then(function(r) { return r.json(); })
        .then(function(data) {
            if (data && data.exists) {
                sShowErr(fieldId, errId, existsMsg); flagSetter(true);
            } else {
                sClearErr(fieldId, errId); flagSetter(false);
            }
        })
        .catch(function() { sClearErr(fieldId, errId); flagSetter(false); });
}

// ── Validation rules (same as register.js) ───────────────────────────────
function sGetChecks() {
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
    var email_double_at      = V.email_double_at      || /@.*@/;

    return [
        // ── First Name ────────────────────────────────────────────────────
        { id: 's_first', errId: 's_err_first', validations: [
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
        { id: 's_middle', errId: 's_err_middle', validations: [
            { test: function(v) { return v === '' || !spaces_only.test(v); },               msg: 'Cannot be whitespace.' },
            { test: function(v) { return v === '' || v.trim().length <= 1; },               msg: 'Maximum 1 character allowed.' },
            { test: function(v) { return v === '' || !digit.test(v); },                     msg: 'Numbers not allowed.' },
            { test: function(v) { return v === '' || !/^[a-z]/.test(v); },                  msg: 'Must be capitalized.' },
            { test: function(v) { return v === '' || /^[\p{L}]+$/u.test(v); },             msg: 'Special characters not allowed.' }
        ]},
        // ── Last Name ─────────────────────────────────────────────────────
        { id: 's_last', errId: 's_err_last', validations: [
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
        { id: 's_ext', errId: 's_err_ext', validations: [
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
        { id: 's_sex', errId: 's_err_sex', validations: [
            { test: function(v) { return v.length > 0; },                                    msg: 'Input field required.' },
            { test: function(v) { return ['Male','Female'].includes(v); },                   msg: 'Please select a valid Sex.' }
        ]},
        // ── Birthdate ─────────────────────────────────────────────────────
        { id: 's_birthdate', errId: 's_err_birthdate', validations: [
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
        { id: 's_email', errId: 's_err_email', validations: [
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
        // ── Purok ─────────────────────────────────────────────────────────
        { id: 's_purok', errId: 's_err_purok', validations: [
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
        { id: 's_barangay', errId: 's_err_barangay', validations: [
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
        { id: 's_city', errId: 's_err_city', validations: [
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
        { id: 's_province', errId: 's_err_province', validations: [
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
        { id: 's_country', errId: 's_err_country', validations: [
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
        { id: 's_zip', errId: 's_err_zip', validations: [
            { test: function(v) { return v.length > 0; },                                    msg: 'Input field required.' },
            { test: function(v) { return !spaces_only.test(v); },                            msg: 'Cannot be whitespace.' },
            { test: function(v) { return !lead_space.test(v); },                             msg: 'Must not contain leading spaces.' },
            { test: function(v) { return !trailing_space.test(v); },                         msg: 'Must not contain trailing spaces.' },
            { test: function(v) { return !/[a-zA-Z]/.test(v); },                            msg: 'Cannot contain letters.' },
            { test: function(v) { return /^[\p{L}\d]+$/u.test(v); },                       msg: 'Special characters not allowed.' },
            { test: function(v) { return v.trim().length >= 4; },                            msg: 'Minimum 4 characters required.' },
            { test: function(v) { return v.trim().length <= 4; },                            msg: 'Maximum 4 characters allowed.' }
        ]}
    ];
}

// ── Validation rules for Password Form ────────────────────────────────────
function pwGetChecks() {
    var V = window.Validation || {};
    var spaces_only          = V.spaces_only          || /^\s+$/;
    var repeat_seq           = V.repeat_seq           || /(.)\1{3,}/;
    var lead_space           = V.lead_space           || /^\s/;
    var trailing_space       = V.trailing_space       || /\s$/;
    var disable_spaces       = V.disable_spaces       || /\s/;
    var consecutive_letters  = V.consecutive_letters  || /(.)\1\1/;
    var reserved_word        = V.reserved_word        || /^(password|admin|user)$/i;

    return [
        { id: 'pw_current', errId: 'pw_err_current', validations: [
            { test: function(v) { return v.length > 0; }, msg: 'Input field required.' }
        ]},
        { id: 'pw_new', errId: 'pw_err_new', validations: [
            { test: function(v) { return v.length > 0; },                                    msg: 'Input field required.' },
            { test: function(v) { return !spaces_only.test(v); },                            msg: 'Cannot be whitespace.' },
            { test: function(v) { return !repeat_seq.test(v); },                             msg: 'Must not be a repeated sequence.' },
            { test: function(v) { return !lead_space.test(v); },                             msg: 'Must not contain leading spaces.' },
            { test: function(v) { return !trailing_space.test(v); },                         msg: 'Must not contain trailing spaces.' },
            { test: function(v) { return !disable_spaces.test(v); },                        msg: 'Cannot contain space.' },
            { test: function(v) { return !consecutive_letters.test(v); },                   msg: 'Cannot contain repeated letters.' },
            { test: function(v) { return !reserved_word.test(v.trim()); },                  msg: 'Cannot be a reserved word.' },
            { test: function(v) { return !/^(.)\1+$/.test(v); },                            msg: 'Cannot be all the same character.' },
            { test: function(v) { return v.length >= 8 && v.length <= 20; },                msg: 'Password must be 8-20 characters.' },
            { test: function(v) { return /[A-Z]/.test(v); },                                 msg: 'Must contain an uppercase letter.' },
            { test: function(v) { return /[a-z]/.test(v); },                                 msg: 'Must contain a lowercase letter.' },
            { test: function(v) { return /\d/.test(v); },                                    msg: 'Must contain a digit.' },
            { test: function(v) { return /[\W_]/.test(v); },                                 msg: 'Must contain a special character.' }
        ]},
        { id: 'pw_confirm', errId: 'pw_err_confirm', validations: [
            { test: function(v) { return v.length > 0; }, msg: 'Input field required.' },
            { test: function(v) {
                var pw = document.getElementById('pw_new').value;
                return v === pw;
            }, msg: 'Passwords do not match.' }
        ]}
    ];
}

// ── DOMContentLoaded — load user data and bind event listeners ────────────
document.addEventListener('DOMContentLoaded', function() {
    // 1. Fetch current profile data
    fetch('../../db/db_profile.php?get=1')
        .then(function(r) { return r.json(); })
        .then(function(data) {
            if (data.status !== 'success') return;
            var u = data.user;
            document.getElementById('s_first').value    = u.first_name || '';
            document.getElementById('s_last').value     = u.last_name || '';
            document.getElementById('s_middle').value   = u.middle_initial || '';
            document.getElementById('s_ext').value      = u.ex_name || '';
            document.getElementById('s_sex').value      = (u.sex && u.sex !== 'unknown') ? u.sex : '';
            document.getElementById('s_birthdate').value = (u.birthdate && u.birthdate !== '2000-01-01') ? u.birthdate : '';
            document.getElementById('s_age').value      = (u.age && u.age > 0 && u.birthdate !== '2000-01-01') ? u.age : '';
            document.getElementById('s_purok').value    = u.purok || '';
            document.getElementById('s_barangay').value = u.barangay || '';
            document.getElementById('s_city').value     = u.city || '';
            document.getElementById('s_province').value = u.province || '';
            document.getElementById('s_country').value  = u.country || '';
            document.getElementById('s_zip').value      = u.zip_code || '';
            document.getElementById('s_email').value    = u.email_address || '';
            
            // Save original email to skip duplicate validation check on itself
            originalEmail = (u.email_address || '').trim();
        });

    // 2. Age Auto-calculator trigger
    var birthdateInp = document.getElementById('s_birthdate');
    if (birthdateInp) {
        birthdateInp.addEventListener('change', sCalcAge);
        birthdateInp.addEventListener('input', sCalcAge);
    }

    // 3. Email Taken / Existence checks
    var emailInp = document.getElementById('s_email');
    if (emailInp) {
        emailInp.addEventListener('blur', function() {
            var val = emailInp.value.trim();
            if (val.toLowerCase() === originalEmail.toLowerCase()) {
                sEmailTaken = false;
                sClearErr('s_email', 's_err_email');
                return;
            }
            sCheckExistence('s_email', 's_err_email', 'check_email', 'Email already exists.', function(v) { sEmailTaken = v; });
        });
        emailInp.addEventListener('input', function() {
            sEmailTaken = false;
            sClearErr('s_email', 's_err_email');
        });
    }

    // 4. Change Password live strength and match indicators
    var pwNewInp = document.getElementById('pw_new');
    var pwConfirmInp = document.getElementById('pw_confirm');
    if (pwNewInp) {
        pwNewInp.addEventListener('input', pwCheckPass);
        pwNewInp.addEventListener('focus', pwCheckPass);
        // Check if new password is already used by another account on blur
        pwNewInp.addEventListener('blur', function() {
            var val = pwNewInp.value.trim();
            if (!val) { pwPasswordTaken = false; sClearErr('pw_new', 'pw_err_new'); return; }
            fetch('../../db/db_profile.php?check_password=1&password=' + encodeURIComponent(val))
                .then(function(r) { return r.json(); })
                .then(function(data) {
                    if (data && data.exists) {
                        pwPasswordTaken = true;
                        sShowErr('pw_new', 'pw_err_new', 'This password is already in use. Please choose a different password.');
                        document.getElementById('pw_pass_strength').textContent = '';
                    } else {
                        pwPasswordTaken = false;
                    }
                })
                .catch(function() { pwPasswordTaken = false; });
        });
        pwNewInp.addEventListener('input', function() {
            pwPasswordTaken = false;
            sClearErr('pw_new', 'pw_err_new');
        });
    }
    if (pwConfirmInp) {
        pwConfirmInp.addEventListener('input', pwCheckPassMatch);
    }
});

// ── Submit Profile Form ───────────────────────────────────────────────────
function submitProfile(e) {
    e.preventDefault();

    // Clear previous errors
    document.querySelectorAll('#profileForm .af-err').forEach(function(el) {
        el.textContent = ''; el.classList.remove('visible');
    });
    document.querySelectorAll('#profileForm input, #profileForm select').forEach(function(el) {
        el.classList.remove('form-error');
    });

    var checks = sGetChecks();
    var errors = [];

    // Run validations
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

    if (sEmailTaken) {
        errors.push({ id: 's_email', errId: 's_err_email', msg: 'Email already exists.' });
    }

    if (errors.length > 0) {
        errors.forEach(function(err) { sShowErr(err.id, err.errId, err.msg); });
        var firstEl = document.getElementById(errors[0].id);
        if (firstEl) {
            firstEl.scrollIntoView({ behavior: 'smooth', block: 'center' });
            setTimeout(function() { firstEl.focus(); }, 300);
        }
        return;
    }

    var form = new FormData();
    form.append('action', 'update_profile');
    form.append('first_name', document.getElementById('s_first').value.trim());
    form.append('last_name', document.getElementById('s_last').value.trim());
    form.append('middle_initial', document.getElementById('s_middle').value.trim());
    form.append('ex_name', document.getElementById('s_ext').value.trim());
    form.append('sex', document.getElementById('s_sex').value);
    form.append('birthdate', document.getElementById('s_birthdate').value);
    form.append('age', document.getElementById('s_age').value);
    form.append('purok', document.getElementById('s_purok').value.trim());
    form.append('barangay', document.getElementById('s_barangay').value.trim());
    form.append('city', document.getElementById('s_city').value.trim());
    form.append('province', document.getElementById('s_province').value.trim());
    form.append('country', document.getElementById('s_country').value.trim());
    form.append('zip_code', document.getElementById('s_zip').value.trim());
    form.append('email_address', document.getElementById('s_email').value.trim());

    fetch('../../db/db_profile.php', {
        method: 'POST',
        body: form
    })
    .then(function(r) { return r.json(); })
    .then(function(data) {
        if (data.status === 'error' && data.field === 'extension_name') {
            sShowErr('s_ext', 's_err_ext', data.message);
            var extensionEl = document.getElementById('s_ext');
            if (extensionEl) { extensionEl.scrollIntoView({ behavior: 'smooth', block: 'center' }); extensionEl.focus(); }
        } else if (data.status === 'error' && data.field === 'email') {
            sShowErr('s_email', 's_err_email', data.message);
            var emailEl = document.getElementById('s_email');
            if (emailEl) { emailEl.scrollIntoView({ behavior: 'smooth', block: 'center' }); emailEl.focus(); }
        } else {
            showToast(data.message, data.status);
            if (data.status === 'success') {
                originalEmail = document.getElementById('s_email').value.trim();
                // Reload to refresh setup banner checklist after profile save
                setTimeout(function() { window.location.reload(); }, 1200);
            }
        }
    })
    .catch(function() { showToast('Request failed.', 'error'); });
}

// ── Submit Password Form ──────────────────────────────────────────────────
function submitPassword(e) {
    e.preventDefault();

    // Clear previous errors
    document.querySelectorAll('#passwordForm .af-err').forEach(function(el) {
        el.textContent = ''; el.classList.remove('visible');
    });
    document.querySelectorAll('#passwordForm input').forEach(function(el) {
        el.classList.remove('form-error');
    });

    var checks = pwGetChecks();
    var errors = [];

    // Run validations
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
        errors.forEach(function(err) { sShowErr(err.id, err.errId, err.msg); });
        var firstEl = document.getElementById(errors[0].id);
        if (firstEl) {
            firstEl.scrollIntoView({ behavior: 'smooth', block: 'center' });
            setTimeout(function() { firstEl.focus(); }, 300);
        }
        return;
    }

    if (pwPasswordTaken) {
        sShowErr('pw_new', 'pw_err_new', 'This password is already in use. Please choose a different password.');
        var pwEl = document.getElementById('pw_new');
        if (pwEl) { pwEl.scrollIntoView({ behavior: 'smooth', block: 'center' }); pwEl.focus(); }
        return;
    }

    var form = new FormData();
    form.append('action', 'change_password');
    form.append('current_password', document.getElementById('pw_current').value);
    form.append('new_password', document.getElementById('pw_new').value);
    form.append('confirm_password', document.getElementById('pw_confirm').value);

    fetch('../../db/db_profile.php', {
        method: 'POST',
        body: form
    })
    .then(function(r) { return r.json(); })
    .then(function(data) {
        if (data.status === 'error' && data.field === 'new_password') {
            sShowErr('pw_new', 'pw_err_new', data.message);
            document.getElementById('pw_new')?.focus();
            return;
        }
        showToast(data.message, data.status);
        if (data.status === 'success') {
            document.getElementById('passwordForm').reset();
            document.getElementById('pw_pass_strength').textContent = '';
            document.getElementById('pw_pass_match').textContent = '';
            // Reload to refresh setup banner checklist after password change
            setTimeout(function() { window.location.reload(); }, 1200);
        }
    })
    .catch(function() { showToast('Request failed.', 'error'); });
}

// Submit the three independent settings actions from one shared button.
function submitAllSettings(e) {
    if (e) e.preventDefault();

    var saveButton = document.getElementById('saveAllSettingsBtn');
    if (saveButton) saveButton.disabled = true;

    var profileForm = document.getElementById('profileForm');
    var passwordForm = document.getElementById('passwordForm');
    var securityForm = document.getElementById('securityForm');
    var passwordChanged = ['pw_current', 'pw_new', 'pw_confirm'].some(function(id) {
        var input = document.getElementById(id);
        return input && input.value.trim() !== '';
    });
    var securityChanged = securityForm && securityForm.style.display !== 'none' &&
        ['sq1_id', 'sq2_id', 'sq3_id', 'sq_auth1', 'sq_auth2', 'sq_auth3'].some(function(id) {
            var input = document.getElementById(id);
            return input && input.value.trim() !== '';
        });

    if (profileForm) profileForm.requestSubmit();
    if (passwordChanged && passwordForm) passwordForm.requestSubmit();
    if (securityChanged) securityForm.requestSubmit();

    window.setTimeout(function() {
        if (saveButton) saveButton.disabled = false;
    }, 1500);
}

// ── Toast Helper ──────────────────────────────────────────────────────────
function showToast(msg, type) {
    showSystemMessage(msg, type);
}


// ── Password visibility toggle for settings page ──────────────────────────
function toggleSettingPass(inputId, btn) {
    var inp = document.getElementById(inputId);
    if (!inp) return;
    var eyeOpen  = '<svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="none" stroke="#6b7280" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.477 0 8.268 2.943 9.542 7-1.274 4.057-5.065 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>';
    var eyeSlash = '<svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="none" stroke="#6b7280" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M13.875 18.825A10.05 10.05 0 0112 19c-4.477 0-8.268-2.943-9.542-7a9.97 9.97 0 011.563-3.029m5.858.908a3 3 0 114.243 4.243M9.878 9.878l4.242 4.242M9.88 9.88l-3.29-3.29m7.532 7.532l3.29 3.29M3 3l3.59 3.59m0 0A9.953 9.953 0 0112 5c4.478 0 8.268 2.943 9.543 7-1.274 4.057-5.065 7-9.542 7"/></svg>';
    if (inp.type === 'password') {
        // show password → switch to open eye
        inp.type = 'text';
        btn.innerHTML = eyeOpen;
    } else {
        // hide password → switch back to slash eye
        inp.type = 'password';
        btn.innerHTML = eyeSlash;
    }
}

// ── Force-Setup Gate ──────────────────────────────────────────────────────
// Runs on page load: checks setup status, shows banner, locks nav if needed
(function() {
    fetch('../../db/db_profile.php?setup_status=1')
        .then(function(r) { return r.json(); })
        .then(function(data) {
            if (data.status !== 'success') return;

            var banner    = document.getElementById('setupBanner');
            var checklist = document.getElementById('setupChecklist');

            // Check if security questions are already locked
            var securityDone = data.security_done;
            applySecutityLockUI(securityDone);

            if (!data.force_setup) return; // Setup already complete — nothing to gate

            // Show the setup banner
            if (banner) banner.style.display = 'block';

            // Render checklist chips
            if (checklist) {
                function chip(label, done) {
                    return '<span style="display:inline-flex;align-items:center;gap:4px;padding:3px 10px;border-radius:20px;background:' +
                        (done ? '#dcfce7;color:#166534' : '#fee2e2;color:#991b1b') +
                        '">' + (done ? '✓' : '✗') + ' ' + label + '</span>';
                }
                checklist.innerHTML =
                    chip('Profile Info', data.profile_done) +
                    chip('Password Changed', false) + // force_setup=1 means password not changed yet
                    chip('Security Questions', securityDone);
            }

            // Block all sidebar links except Settings and Logout
            document.querySelectorAll('nav a.sb-link').forEach(function(link) {
                var href = (link.getAttribute('href') || '').toLowerCase();
                if (href === '#' || href.indexOf('setting.php') !== -1) return; // allow logout and settings
                link.addEventListener('click', function(e) {
                    e.preventDefault();
                    showToast('Please complete your account setup in Settings first.', 'error');
                });
                link.style.opacity = '0.4';
                link.style.cursor  = 'not-allowed';
            });
        })
        .catch(function() {});
})();

// Applies the locked/unlocked UI state of the security questions form
function applySecutityLockUI(isLocked) {
    var badge  = document.getElementById('securityLockedBadge');
    var notice = document.getElementById('securityLockedNotice');
    var form   = document.getElementById('securityForm');
    var btn    = document.getElementById('securitySubmitBtn');

    if (isLocked) {
        if (badge)  badge.style.display  = 'inline-flex';
        if (notice) notice.style.display = 'block';
        if (form) {
            form.style.display = 'none';
        }
    } else {
        if (badge)  badge.style.display  = 'none';
        if (notice) notice.style.display = 'none';
        if (form) form.style.display = '';
    }
}

// ── Submit Security Questions ─────────────────────────────────────────────
function submitSecurity(e) {
    e.preventDefault();

    var sq1 = (document.getElementById('sq1_id').value || '').trim();
    var sq2 = (document.getElementById('sq2_id').value || '').trim();
    var sq3 = (document.getElementById('sq3_id').value || '').trim();
    var a1  = (document.getElementById('sq_auth1').value || '').trim();
    var a2  = (document.getElementById('sq_auth2').value || '').trim();
    var a3  = (document.getElementById('sq_auth3').value || '').trim();

    // Clear previous errors
    ['sq_err_sq1','sq_err_sq2','sq_err_sq3','sq_err_auth1','sq_err_auth2','sq_err_auth3'].forEach(function(id) {
        var el = document.getElementById(id);
        if (el) { el.textContent = ''; el.classList.remove('visible'); }
    });
    ['sq1_id','sq2_id','sq3_id','sq_auth1','sq_auth2','sq_auth3'].forEach(function(id) {
        var el = document.getElementById(id);
        if (el) el.classList.remove('form-error');
    });

    var hasErr = false;
    if (!sq1) { sShowErr('sq1_id', 'sq_err_sq1', 'Please select a question.'); hasErr = true; }
    if (!sq2) { sShowErr('sq2_id', 'sq_err_sq2', 'Please select a question.'); hasErr = true; }
    if (!sq3) { sShowErr('sq3_id', 'sq_err_sq3', 'Please select a question.'); hasErr = true; }
    if (!a1)  { sShowErr('sq_auth1', 'sq_err_auth1', 'Answer is required.'); hasErr = true; }
    if (!a2)  { sShowErr('sq_auth2', 'sq_err_auth2', 'Answer is required.'); hasErr = true; }
    if (!a3)  { sShowErr('sq_auth3', 'sq_err_auth3', 'Answer is required.'); hasErr = true; }
    if (hasErr) return;

    // Check uniqueness of selected questions
    if (sq1 === sq2 || sq2 === sq3 || sq1 === sq3) {
        sShowErr('sq1_id', 'sq_err_sq1', 'Each security question must be different.');
        return;
    }

    var form = new FormData();
    form.append('action', 'save_security_questions');
    form.append('sq1_id', sq1);
    form.append('sq2_id', sq2);
    form.append('sq3_id', sq3);
    form.append('auth1', a1);
    form.append('auth2', a2);
    form.append('auth3', a3);

    fetch('../../db/db_profile.php', { method: 'POST', body: form })
        .then(function(r) { return r.json(); })
        .then(function(data) {
            showToast(data.message, data.status);
            if (data.status === 'success') {
                applySecutityLockUI(true);
                // Reload to refresh setup banner/checklist
                setTimeout(function() { window.location.reload(); }, 1200);
            }
        })
        .catch(function() { showToast('Request failed.', 'error'); });
}
