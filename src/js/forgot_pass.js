// Check if user is locked out - redirect to login if locked
(async function checkLoginLockout() {
    try {
        // Check if lockout flag is set in session storage
        const isLocked = sessionStorage.getItem('login_locked') === '1';
        if (isLocked) {
            // Redirect back to login page immediately
            window.location.replace('../pages/login.php');
            return;
        }
        
        // Also check with server
        const response = await fetch('../db/db_login.php?check_lockout=1');
        const result = await response.json();
        
        if (result.status === 'locked') {
            // Set lockout flag and redirect
            sessionStorage.setItem('login_locked', '1');
            window.location.replace('../pages/login.php');
            return;
        }
    } catch (error) {
        console.error('Error checking lockout status:', error);
    }
})();

// Prevent Navigation Back
function preventBackNavigation() {
    history.replaceState(null, '', window.location.href);
    for (let i = 0; i < 5; i++) {
        history.pushState(null, '', window.location.href);
    }
    window.addEventListener('popstate', function () {
        history.pushState(null, '', window.location.href);
    });
    document.addEventListener('keydown', function (e) {
        if ((e.altKey && (e.key === 'ArrowLeft' || e.key === 'ArrowRight')) ||
            (e.key === 'Backspace' && !['INPUT', 'TEXTAREA'].includes(e.target.tagName))) {
            e.preventDefault();
            return false;
        }
    });
    window.addEventListener('pageshow', function (e) {
        if (e.persisted) window.location.reload(true);
    });
}
preventBackNavigation();

// Password visibility toggle setup
function setupPasswordToggle(toggleButtonId, passwordFieldId, eyeIconId) {
    const toggleButton = document.getElementById(toggleButtonId);
    const passwordField = document.getElementById(passwordFieldId);
    const eyeIcon = document.getElementById(eyeIconId);
    
    if (toggleButton && passwordField && eyeIcon) {
        toggleButton.addEventListener("click", function () {
            const isHidden = passwordField.type === "password";
            passwordField.type = isHidden ? "text" : "password";
            eyeIcon.src = isHidden
                ? "../../images/icons/eye.png"
                : "../../images/icons/eye-slash.png";
        });
    }
}
// Set up password toggles for security question fields
setupPasswordToggle("togglePassword", "auth1", "eyeIcon");
setupPasswordToggle("togglePassword1", "auth2", "eyeIcon1");
setupPasswordToggle("togglePassword2", "auth3", "eyeIcon2");

// Create or get error display element for a field
function getOrCreateErrorElement(inputElement, suffix = '-feedback') {
    const id = inputElement.id + suffix;
    let errorElement = document.getElementById(id);
    if (!errorElement) {
        errorElement = document.createElement('div');
        errorElement.id = id;
        errorElement.classList.add('field-error');
        inputElement.insertAdjacentElement('afterend', errorElement);
    }
    return errorElement;
}

// Display error message for a specific field
function setFieldError(inputId, message, suffix = '-feedback') {
    const input = document.getElementById(inputId);
    if (!input) return;
    const errorElement = getOrCreateErrorElement(input, suffix);
    errorElement.textContent = message || '';
}

// Clear error message for a specific field
function clearFieldError(inputId) {
    setFieldError(inputId, '');
}

// Clear all error messages
function clearAllFieldErrors() {
    ['id', 'auth1', 'auth2', 'auth3'].forEach(clearFieldError);
}

// Focus on first field that has an error
function focusFirstError() {
    // for this id
    const fieldIds = ['id', 'auth1', 'auth2', 'auth3'];
    for (const fieldId of fieldIds) {
        const errorElement = document.getElementById(fieldId + '-feedback');
        if (errorElement && errorElement.textContent.trim() !== '') {
            const input = document.getElementById(fieldId);
            try {
                if (input) input.focus({ preventScroll: false });
            } catch (e) { /* Ignore focus errors */ }
            
            try {
                errorElement.scrollIntoView({ behavior: 'smooth', block: 'center' });
            } catch (e) { /* Ignore scroll errors */ }
            break;
        }
    }
}

// Smart error renderer - handles different error formats from server
function renderErrorsFlexible(err) {
    let mapped = false;
    const asArray = Array.isArray(err) ? err : (typeof err === 'string' ? [err] : err);
    if (Array.isArray(asArray)) {
        // Handle array of error messages - match to fields using patterns
        asArray.forEach((msgRaw) => {
            const msg = String(msgRaw || '');
            // id field
            if (/id\s*number|id\s*no|\bid\b/i.test(msg)) {
                setFieldError('id', msg);
                mapped = true;
                return;
            }
            // auth1 
            if (/question\s*1|auth1/i.test(msg)) {
                setFieldError('auth1', msg);
                mapped = true;
                return;
            }
            // auth2
            if (/question\s*2|auth2/i.test(msg)) {
                setFieldError('auth2', msg);
                mapped = true;
                return;
            }
            // auth3
            if (/question\s*3|auth3/i.test(msg)) {
                setFieldError('auth3', msg);
                mapped = true;
                return;
            }
        });
    } else if (asArray && typeof asArray === 'object') {
        // Handle object with field keys and error messages
        Object.keys(asArray).forEach((k) => {
            const key = k.toLowerCase();
            const msg = String(asArray[k] || '');
                if (['id', 'idno', 'id_no', 'idnumber'].includes(key)) {
                setFieldError('id', msg);
                mapped = true;
                return;
            }
            if (key.includes('auth1') || key.includes('q1')) {
                setFieldError('auth1', msg);
                mapped = true;
                return;
            }
            if (key.includes('auth2') || key.includes('q2')) {
                setFieldError('auth2', msg);
                mapped = true;
                return;
            }
            if (key.includes('auth3') || key.includes('q3')) {
                setFieldError('auth3', msg);
                mapped = true;
                return;
            }
        });
    }
    if (!mapped) {
        // Fallback: show generic error on all auth fields
        const genericMsg = typeof err === 'string' ? err : 'Invalid authentication credentials.';
        setFieldError('auth1', genericMsg);
        setFieldError('auth2', genericMsg);
        setFieldError('auth3', genericMsg);
    }
    focusFirstError();
}

// Form submission handler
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
        // Client-side validation
        let hasClientError = false;
        if (!idVal) { setFieldError('id', 'Input field is required.'); hasClientError = true; }
        if (!a1) { setFieldError('auth1', 'Input field is required.'); hasClientError = true; }
        if (!a2) { setFieldError('auth2', 'Input field is required.'); hasClientError = true; }
        if (!a3) { setFieldError('auth3', 'Input field is required.'); hasClientError = true; }
        if (hasClientError) {
            focusFirstError();
            return;
        }
        try {
            const response = await fetch("../db/db_forgot_pass.php", {
                method: "POST",
                body: formData
            });
            if (!response.ok) {
                const text = await response.text();
                throw new Error(`HTTP ${response.status} ${response.statusText} - ${text.slice(0, 120)}`);
            }
            const result = await response.json();
            if (result.status === "error") {
                const payload = result.message !== undefined ? result.message : (result.errors || result);
                renderErrorsFlexible(payload);
                return;
            }
            if (result.status === "success") {
                window.location.replace("../pages/change_pass.php");
            }
        } catch (error) {
            setFieldError('id', 'Error: ' + error.message);
        }
    });
}
// Clear errors when user starts typing
['id', 'auth1', 'auth2', 'auth3'].forEach(function (fieldId) {
    const element = document.getElementById(fieldId);
    if (element) {
        element.addEventListener('input', function () {
            clearFieldError(fieldId);
        });
    }
});