// Back Navigation Prevention using shared utility
if (window.Utils) {
    Utils.preventBackNavigation();
}

// Password toggle functionality
const togglePassword = document.getElementById("togglePassword");
const passwordField = document.getElementById("password");
const eyeIcon = document.getElementById("eyeIcon");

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

// Use shared utility functions
function setFieldError(inputId, message) {
    if (window.Utils) {
        Utils.setFieldError(inputId, message);
    }
}
function clearFieldError(inputId) { 
    if (window.Utils) {
        Utils.clearFieldError(inputId);
    }
}
function clearAllFieldErrors() { 
    ['password', 're-password'].forEach(clearFieldError); 
}
function focusFirstError() {
    if (window.Utils) {
        Utils.focusFirstError(['password', 're-password']);
    }
}
function passwordRuleProblems(pass) {
    if (window.Utils && window.Utils.passwordValidation) {
        return Utils.passwordValidation.getPasswordProblems(pass);
    }
    // Fallback if Utils not available
    const problems = [];
    if (pass.length < 8 || pass.length > 20) problems.push('8-20 characters');
    if (/\s/.test(pass)) problems.push('no spaces');
    if (!/[A-Z]/.test(pass)) problems.push('uppercase letter');
    if (!/[a-z]/.test(pass)) problems.push('lowercase letter');
    if (!/\d/.test(pass)) problems.push('digit');
    if (!/[\W_]/.test(pass)) problems.push('special character');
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

// Password strength validation functions
function isValidPassword(password) {
    return window.Utils ? Utils.passwordValidation.isValidPassword(password) : false;
}

function checkPasswordStrength(password) {
    return window.Utils ? Utils.passwordValidation.getPasswordStrength(password) : 'Weak';
}

// Function to check if passwords match
function checkPasswordMatch() {
    const passwordField = document.getElementById('password');
    const confirmPasswordField = document.getElementById('re-password');
    const matchMessage = document.getElementById('password-match-feedback');
    if (!passwordField || !confirmPasswordField) return false;

    if (passwordField.value.length === 0 || confirmPasswordField.value.length === 0) {
        if (matchMessage) {
            matchMessage.textContent = '';
            matchMessage.className = 'password-match hidden';
        }
        return false;
    }

    if (passwordField.value === confirmPasswordField.value) {
        if (matchMessage) {
            matchMessage.textContent = 'Passwords match.';
            matchMessage.className = 'password-match success';
            matchMessage.style.color = '#198754'; // Green
        }
        return true;
    } else {
        if (matchMessage) {
            matchMessage.textContent = 'Passwords do not match!';
            matchMessage.className = 'password-match error';
            matchMessage.style.color = '#dc3545'; // Red
        }
        return false;
    }
}

// Password validation function with strength indicator
function showPasswordStrength() {
    const passwordField = document.getElementById('password');
    const confirmPasswordField = document.getElementById('re-password');
    let strengthMessage = document.getElementById('password-strength-feedback');
    let matchMessage = document.getElementById('password-match-feedback');

    if (!passwordField) return false;

    const password = passwordField.value;

    // Create strength message element if it doesn't exist
    if (!strengthMessage && passwordField.parentElement) {
        const strengthDiv = document.createElement('div');
        strengthDiv.id = 'password-strength-feedback';
        strengthDiv.className = 'password-help';
        passwordField.parentElement.appendChild(strengthDiv);
        strengthMessage = strengthDiv;
    }

    // Create match message element if it doesn't exist
    if (!matchMessage && confirmPasswordField && confirmPasswordField.parentElement) {
        const matchDiv = document.createElement('div');
        matchDiv.id = 'password-match-feedback';
        matchDiv.className = 'password-match';
        confirmPasswordField.parentElement.appendChild(matchDiv);
        matchMessage = matchDiv;
    }

    // Always show password strength and requirements
    if (password.length > 0) {
        const strength = checkPasswordStrength(password);
        const isValid = isValidPassword(password);

        if (strengthMessage) {
            let displayText = `Password strength: ${strength}`;
            let className = `password-help ${strength.toLowerCase()}`;

            // Always show missing requirements while typing
            if (window.Utils) {
                const missingReqs = Utils.passwordValidation.getPasswordProblems(password);
                if (missingReqs.length > 0) {
                    displayText += ` | Missing: ${missingReqs.join(', ')}`;
                }
            }

            strengthMessage.textContent = displayText;
            strengthMessage.className = className;
            strengthMessage.style.display = 'block';
            strengthMessage.style.visibility = 'visible';
            strengthMessage.style.fontSize = '0.875rem';
            strengthMessage.style.marginTop = '0.25rem';
            strengthMessage.style.fontWeight = '500';

            // Set color based on strength
            if (strength === 'Strong') {
                strengthMessage.style.color = '#198754'; // Green
            } else if (strength === 'Medium') {
                strengthMessage.style.color = '#FFA500'; // Orange
            } else {
                strengthMessage.style.color = '#dc3545'; // Red
            }
        }
    } else {
        if (strengthMessage) {
            strengthMessage.textContent = '';
            strengthMessage.className = 'password-help hidden';
            strengthMessage.style.display = 'none';
        }
    }

    // Check if passwords match
    if (confirmPasswordField && confirmPasswordField.value.length > 0) {
        checkPasswordMatch();
    }

    return isValidPassword(password);
}

// Set up password field event listeners
const passwordFieldEl = document.getElementById('password');
const confirmPasswordFieldEl = document.getElementById('re-password');

if (passwordFieldEl) {
    passwordFieldEl.addEventListener('input', () => {
        showPasswordStrength();
        // Clear error messages when user types
        const fb = document.getElementById('password-feedback');
        if (fb) fb.textContent = '';
    });

    passwordFieldEl.addEventListener('focus', () => {
        showPasswordStrength();
    });
}

if (confirmPasswordFieldEl) {
    confirmPasswordFieldEl.addEventListener('input', () => {
        checkPasswordMatch();
        // Clear error messages when user types
        const fb = document.getElementById('re-password-feedback');
        if (fb) fb.textContent = '';
    });
}
