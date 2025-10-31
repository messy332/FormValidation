// First password field (New Password)
const togglePassword = document.getElementById("togglePassword");
const passwordField = document.getElementById("auth1");
const eyeIcon = document.getElementById("eyeIcon");

// Second password field (Confirm Password)
const togglePassword1 = document.getElementById("togglePassword1");
const passwordField1 = document.getElementById("auth2");
const eyeIcon1 = document.getElementById("eyeIcon1");

// Third password field
const togglePassword2 = document.getElementById("togglePassword2");
const passwordField2 = document.getElementById("auth3");
const eyeIcon2 = document.getElementById("eyeIcon2");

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

// Toggle for third field
if (togglePassword2 && passwordField2 && eyeIcon2) {
    togglePassword2.addEventListener("click", function () {
        const isHidden = passwordField2.type === "password";
        passwordField2.type = isHidden ? "text" : "password";
        eyeIcon2.src = isHidden
            ? "../../images/icons/eye.png"
            : "../../images/icons/eye-slash.png";
    });
}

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
function clearAllFieldErrors() { ['id', 'auth1', 'auth2', 'auth3'].forEach(clearFieldError); }

function focusFirstError() {
    const ids = ['id', 'auth1', 'auth2', 'auth3'];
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

// Accepts string | string[] | { [field]: msg }
function renderErrorsFlexible(err) {
    let mapped = false;
    const asArray = Array.isArray(err) ? err : (typeof err === 'string' ? [err] : err);

    if (Array.isArray(asArray)) {
        asArray.forEach((msgRaw) => {
            const msg = String(msgRaw || '');
            if (/id\s*number|id\s*no|\bid\b/i.test(msg)) { setFieldError('id', msg); mapped = true; return; }
            if (/question\s*1|auth1/i.test(msg)) { setFieldError('auth1', msg); mapped = true; return; }
            if (/question\s*2|auth2/i.test(msg)) { setFieldError('auth2', msg); mapped = true; return; }
            if (/question\s*3|auth3/i.test(msg)) { setFieldError('auth3', msg); mapped = true; return; }
        });
    } else if (asArray && typeof asArray === 'object') {
        // key -> value mapping
        Object.keys(asArray).forEach((k) => {
            const key = k.toLowerCase();
            const msg = String(asArray[k] || '');
            if (['id', 'idno', 'id_no', 'idnumber'].includes(key)) { setFieldError('id', msg); mapped = true; return; }
            if (key.includes('auth1') || key.includes('q1')) { setFieldError('auth1', msg); mapped = true; return; }
            if (key.includes('auth2') || key.includes('q2')) { setFieldError('auth2', msg); mapped = true; return; }
            if (key.includes('auth3') || key.includes('q3')) { setFieldError('auth3', msg); mapped = true; return; }
        });
    }

    if (!mapped) {
        // Generic placement when we can't infer exact field
        setFieldError('auth1', typeof err === 'string' ? err : 'Invalid authentication credentials.');
        setFieldError('auth2', typeof err === 'string' ? err : 'Invalid authentication credentials.');
        setFieldError('auth3', typeof err === 'string' ? err : 'Invalid authentication credentials.');
    }
    focusFirstError();
}

const form = document.getElementById("form-log");
if (form) {
    form.addEventListener("submit", async function (event) {
        event.preventDefault();
        clearAllFieldErrors();
        const formData = new FormData(form);
        const idVal = (formData.get('id') || '').toString().trim();
        const a1 = (formData.get('auth1') || '').toString().trim();
        const a2 = (formData.get('auth2') || '').toString().trim();
        const a3 = (formData.get('auth3') || '').toString().trim();
        let hasClientError = false;
        if (!idVal) { setFieldError('id', 'ID No. is empty.'); hasClientError = true; }
        if (!a1) { setFieldError('auth1', 'Question 1 is empty.'); hasClientError = true; }
        if (!a2) { setFieldError('auth2', 'Question 2 is empty.'); hasClientError = true; }
        if (!a3) { setFieldError('auth3', 'Question 3 is empty.'); hasClientError = true; }
        if (hasClientError) { focusFirstError(); return; }
        try {
            const response = await fetch("../db/db_forgot_pass.php", {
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
                // Redirect silently on success
                window.location.replace("../pages/change_pass.php");
            }

        } catch (error) {
            // Network or unexpected error -> show under ID field as a general error
            setFieldError('id', 'Error: ' + error.message);
        }
    });
}

['id', 'auth1', 'auth2', 'auth3'].forEach(function (k) {
    const el = document.getElementById(k);
    if (el) el.addEventListener('input', function () { clearFieldError(k); });
});
