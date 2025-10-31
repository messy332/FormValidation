// First password field (New Password)
const togglePassword = document.getElementById("togglePassword");
const passwordField = document.getElementById("password");
const eyeIcon = document.getElementById("eyeIcon");

// Second password field (Confirm Password)
const togglePassword1 = document.getElementById("togglePassword1");
const passwordField1 = document.getElementById("re-password");
const eyeIcon1 = document.getElementById("eyeIcon1");

// Toggle for first field
if (togglePassword && passwordField && eyeIcon) {
    togglePassword.addEventListener("click", function () {
        const isHidden = passwordField.type === "password";
        passwordField.type = isHidden ? "text" : "password";
        eyeIcon.src = isHidden
            ? "../../images/icons/eye.png"
            : "../../images/icons/eye-slash.png";
    });
}

// Toggle for second field
if (togglePassword1 && passwordField1 && eyeIcon1) {
    togglePassword1.addEventListener("click", function () {
        const isHidden = passwordField1.type === "password";
        passwordField1.type = isHidden ? "text" : "password";
        eyeIcon1.src = isHidden
            ? "../../images/icons/eye.png"
            : "../../images/icons/eye-slash.png";
    });
}

// Reusable helpers (top-level for clarity)
function getOrCreateErrorEl(inputEl) {
    const id = inputEl.id + '-feedback';
    let el = document.getElementById(id);
    if (!el) {
        el = document.createElement('div');
        el.id = id;
        el.classList.add('field-error');
        inputEl.insertAdjacentElement('afterend', el);
    }
    return el;
}
function setFieldError(inputId, message) {
    const input = document.getElementById(inputId);
    if (!input) return;
    const el = getOrCreateErrorEl(input);
    el.textContent = message || '';
}
function clearFieldError(inputId) { setFieldError(inputId, ''); }
function clearAllFieldErrors() { ['password', 're-password'].forEach(clearFieldError); }
function focusFirstError() {
    const ids = ['password', 're-password'];
    for (let i = 0; i < ids.length; i++) {
        const el = document.getElementById(ids[i] + '-feedback');
        if (el && el.textContent.trim() !== '') {
            const input = document.getElementById(ids[i]);
            try { if (input) input.focus({ preventScroll: false }); } catch (e) { }
            try { el.scrollIntoView({ behavior: 'smooth', block: 'center' }); } catch (e) { }
            break;
        }
    }
}
function passwordRuleProblems(pass) {
    const problems = [];
    const hasSpace = /\s/;
    const hasUpper = /[A-Z]/;
    const hasLower = /[a-z]/;
    const hasDigit = /\d/;
    const hasSpecial = /[\W_]/;
    if (pass.length < 8 || pass.length > 20) problems.push('8-20 characters');
    if (hasSpace.test(pass)) problems.push('no spaces');
    if (!hasUpper.test(pass)) problems.push('uppercase letter');
    if (!hasLower.test(pass)) problems.push('lowercase letter');
    if (!hasDigit.test(pass)) problems.push('digit');
    if (!hasSpecial.test(pass)) problems.push('special character');
    return problems;
}
function renderErrorsFlexible(err) {
    const mapMsg = (msg) => String(msg || '');
    let mapped = false;
    if (Array.isArray(err)) {
        err.forEach((m) => {
            const msg = mapMsg(m);
            if (/confirm|re-?password/i.test(msg)) { setFieldError('re-password', msg); mapped = true; return; }
            if (/password/i.test(msg)) { setFieldError('password', msg); mapped = true; return; }
        });
    } else if (err && typeof err === 'object') {
        Object.keys(err).forEach((k) => {
            const key = k.toLowerCase();
            const msg = mapMsg(err[k]);
            if (key.includes('re-password') || key.includes('confirm')) { setFieldError('re-password', msg); mapped = true; return; }
            if (key.includes('password')) { setFieldError('password', msg); mapped = true; return; }
        });
    } else if (typeof err === 'string') {
        const msg = err;
        if (/confirm|re-?password/i.test(msg)) { setFieldError('re-password', msg); mapped = true; }
        else if (/password/i.test(msg)) { setFieldError('password', msg); mapped = true; }
    }
    if (!mapped) {
        setFieldError('password', typeof err === 'string' ? err : 'Invalid input.');
    }
    focusFirstError();
}

const form = document.getElementById("form-log");
if (form) {
    form.addEventListener("submit", async function (event) {
        event.preventDefault();

        clearAllFieldErrors();
        const formData = new FormData(form);
        const pass = (formData.get('password') || '').toString().trim();
        const repass = (formData.get('re-password') || '').toString().trim();

        let hasClientError = false;
        if (!pass) { setFieldError('password', 'Password is empty.'); hasClientError = true; }
        if (!repass) { setFieldError('re-password', 'Confirm password is empty.'); hasClientError = true; }

        if (pass) {
            const problems = passwordRuleProblems(pass);
            if (problems.length) {
                setFieldError('password', 'Missing: ' + problems.join(', '));
                hasClientError = true;
            }
        }
        if (pass && repass && pass !== repass) {
            setFieldError('re-password', 'Passwords do not match.');
            hasClientError = true;
        }
        if (hasClientError) { focusFirstError(); return; }

        try {
            const response = await fetch("../db/db_change_pass.php", {
                method: "POST",
                body: formData
            });

            if (!response.ok) {
                const text = await response.text();
                throw new Error("HTTP " + response.status + " " + response.statusText + " - " + text.slice(0, 120));
            }
            const result = await response.json();

            if (result.status === "error") {
                const payload = (typeof result.message !== 'undefined') ? result.message : (result.errors || result);
                renderErrorsFlexible(payload);
                return;
            }
            if (result.status === "success") {
                window.location.replace("../pages/login.php");
            }

        } catch (error) {
            setFieldError('password', 'Error: ' + error.message);
        }
    });
}

// Clear messages as user types
['password', 're-password'].forEach(function (k) {
    const el = document.getElementById(k);
    if (el) el.addEventListener('input', function () {
        // Only clear that field's message
        const fb = document.getElementById(k + '-feedback');
        if (fb) fb.textContent = '';
    });
});
