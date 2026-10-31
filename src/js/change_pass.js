// Check if user is locked out - redirect to login if locked
(async function checkLoginLockout() {
    try {
        // Check if lockout flag is set in session storage (instant check)
        const isLocked = sessionStorage.getItem('login_locked') === '1';
        if (isLocked) {
            // Redirect back to login page immediately
            window.location.replace('../pages/login.php');
            return;
        }

        // Also verify with server to ensure accuracy
        const response = await fetch('../db/db_login.php?check_lockout=1');
        const result = await response.json();

        if (result.status === 'locked') {
            // Set lockout flag and redirect to login page
            sessionStorage.setItem('login_locked', '1');
            window.location.replace('../pages/login.php');
            return;
        }
    } catch (error) {
        console.error('Error checking lockout status:', error);
    }
})();

// Prevent Navigation Back
// Prevent users from going back after password change
function preventBackNavigation() {
    history.replaceState(null, '', window.location.href);
    // Add multiple forward entries to block back button
    for (let i = 0; i < 5; i++) {
        history.pushState(null, '', window.location.href);
    }
    // Block back button attempts
    window.addEventListener('popstate', function () {
        history.pushState(null, '', window.location.href);
    });
    // Block keyboard navigation shortcuts
    document.addEventListener('keydown', function (e) {
        if ((e.altKey && (e.key === 'ArrowLeft' || e.key === 'ArrowRight')) ||
            (e.key === 'Backspace' && !['INPUT', 'TEXTAREA'].includes(e.target.tagName))) {
            e.preventDefault();
        }
    });
    // Force reload if page comes from cache
    window.addEventListener('pageshow', function (e) {
        if (e.persisted) window.location.reload(true);
    });
}
preventBackNavigation();

// Setup password visibility toggle (show/hide password)
function setupPasswordToggle(buttonId, fieldId, iconId) {
    const button = document.getElementById(buttonId);
    const field = document.getElementById(fieldId);
    const icon = document.getElementById(iconId);
    if (button && field && icon) {
        button.addEventListener("click", function () {
            const isHidden = field.type === "password";
            // Toggle between hidden and visible
            field.type = isHidden ? "text" : "password";
            // Update icon
            icon.src = isHidden
                ? "../../images/icons/eye.png"
                : "../../images/icons/eye-slash.png";
        });
    }
}
// Setup toggles for both password fields
setupPasswordToggle("togglePassword", "password", "eyeIcon");
setupPasswordToggle("togglePassword1", "re-password", "eyeIcon1");

// Create or find error message element for a field
function getErrorElement(inputElement) {
    const errorId = inputElement.id + '-feedback';
    let errorElement = document.getElementById(errorId);
    if (!errorElement) {
        errorElement = document.createElement('div');
        errorElement.id = errorId;
        errorElement.classList.add('field-error');
        inputElement.insertAdjacentElement('afterend', errorElement);
    }
    return errorElement;
}
// Show error message under a field
function showError(fieldId, message) {
    const field = document.getElementById(fieldId);
    if (!field) return;
    const errorElement = getErrorElement(field);
    errorElement.textContent = message || '';
}

// Clear error message from a field
function clearError(fieldId) {
    showError(fieldId, '');
}

// Clear all error messages
function clearAllErrors() {
    clearError('password');
    clearError('re-password');
}

// Focus on first field that has an error
function focusFirstError() {
    const fields = ['password', 're-password'];
    for (const fieldId of fields) {
        const errorElement = document.getElementById(fieldId + '-feedback');
        if (errorElement && errorElement.textContent.trim() !== '') {
            const field = document.getElementById(fieldId);
            if (field) {
                try {
                    field.focus();
                    errorElement.scrollIntoView({ behavior: 'smooth', block: 'center' });
                } catch (e) {
                    // Ignore errors
                }
            }
            break;
        }
    }
}

// Password validation rules
const passwordRules = {
    // Check individual requirements
    hasUppercase: (pwd) => /[A-Z]/.test(pwd),
    hasLowercase: (pwd) => /[a-z]/.test(pwd),
    hasNumber: (pwd) => /\d/.test(pwd),
    hasSpecialChar: (pwd) => /[\W_]/.test(pwd),
    hasNoSpaces: (pwd) => !/\s/.test(pwd),
    isCorrectLength: (pwd) => pwd.length >= 8 && pwd.length <= 12,
    // Get list of missing requirements
    getMissingRequirements: function (password) {
        const missing = [];
        if (!this.isCorrectLength(password)) missing.push('8-12 characters');
        if (!this.hasNoSpaces(password)) missing.push('no spaces');
        if (!this.hasUppercase(password)) missing.push('uppercase letter');
        if (!this.hasLowercase(password)) missing.push('lowercase letter');
        if (!this.hasNumber(password)) missing.push('number');
        if (!this.hasSpecialChar(password)) missing.push('special character');
        return missing;
    },

    // Check if password is valid
    isValid: function (password) {
        return this.hasUppercase(password) &&
            this.hasLowercase(password) &&
            this.hasNumber(password) &&
            this.hasSpecialChar(password) &&
            this.isCorrectLength(password) &&
            this.hasNoSpaces(password);
    },

    // Get password strength
    getStrength: function (password) {
        if (password.length === 0) return 'Weak';
        const criteriaCount = [
            this.hasUppercase(password),
            this.hasLowercase(password),
            this.hasNumber(password),
            this.hasSpecialChar(password),
            this.isCorrectLength(password)
        ].filter(Boolean).length;
        if (criteriaCount >= 5) return 'Strong';
        if (criteriaCount >= 3) return 'Medium';
        return 'Weak';
    }
};

// Handle different types of errors from server
function handleServerErrors(errors) {
    let errorMapped = false;
    if (Array.isArray(errors)) {
        // Handle array of error messages
        errors.forEach((msg) => {
            const message = String(msg || '');
            if (/confirm|re-?password/i.test(message)) {
                showError('re-password', message);
                errorMapped = true;
            } else if (/password/i.test(message)) {
                showError('password', message);
                errorMapped = true;
            }
        });
    } else if (errors && typeof errors === 'object') {
        // Handle object with field names as keys
        Object.keys(errors).forEach((key) => {
            const fieldName = key.toLowerCase();
            const message = String(errors[key] || '');

            if (fieldName.includes('re-password') || fieldName.includes('confirm')) {
                showError('re-password', message);
                errorMapped = true;
            } else if (fieldName.includes('password')) {
                showError('password', message);
                errorMapped = true;
            }
        });
    } else if (typeof errors === 'string') {
        // Handle single string error
        if (/confirm|re-?password/i.test(errors)) {
            showError('re-password', errors);
            errorMapped = true;
        } else if (/password/i.test(errors)) {
            showError('password', errors);
            errorMapped = true;
        }
    }

    // If we couldn't map the error, show it on password field
    if (!errorMapped) {
        showError('password', typeof errors === 'string' ? errors : 'Invalid input.');
    }
    focusFirstError();
}

// Form submission handler
const form = document.getElementById("form-log");
if (form) {
    form.addEventListener("submit", async function (event) {
        event.preventDefault();
        clearAllErrors();
        // Get form data
        const formData = new FormData(form);
        const password = (formData.get('password') || '').toString().trim();
        const confirmPassword = (formData.get('re-password') || '').toString().trim();
        // Validate inputs
        let hasErrors = false;
        if (!password) {
            showError('password', 'Input field required.');
            hasErrors = true;
        }
        // Check if password field has value before requiring confirm password
        if (!password && confirmPassword) {
            showError('re-password', 'Enter your password before confirming.');
            hasErrors = true;
        }

        if (!confirmPassword) {
            // Check if "Please confirm your password" message is already showing
            const matchMessage = document.getElementById('password-match-feedback');
            if (matchMessage && matchMessage.textContent === 'Please confirm your password.') {
                // Skip this validation, the match message is already showing
                hasErrors = true;
            } else {
                showError('re-password', 'Input field required.');
                hasErrors = true;
            }
        }
        // Check password requirements
        if (password) {
            const missing = passwordRules.getMissingRequirements(password);
            if (missing.length > 0) {
                showError('password', 'Missing: ' + missing.join(', '));
                hasErrors = true;
            }
        }
        // Check passwords match
        if (password && confirmPassword && password !== confirmPassword) {
            showError('re-password', 'Passwords do not match.');
            hasErrors = true;
        }
        if (hasErrors) {
            focusFirstError();
            return;
        }
        // Send to server
        try {
            const response = await fetch("../db/db_change_pass.php", {
                method: "POST",
                body: formData,
                credentials: "same-origin"
            });
            if (!response.ok) {
                const text = await response.text();
                throw new Error(`HTTP ${response.status} - ${text.slice(0, 100)}`);
            }

            const result = await response.json();

            if (result.status === "error") {
                if (result.code === 'RESET_SESSION_REQUIRED') {
                    window.location.replace("../pages/forgot_pass.php");
                    return;
                }
                const errorData = result.message || result.errors || result;
                handleServerErrors(errorData);
                return;
            }

            if (result.status === "success") {
                console.log('[change_pass] mail_sent:', result.mail_sent, '| mail_error:', result.mail_error);
                window.location.replace("../pages/login.php");
            }

        } catch (error) {
            showError('password', 'Error: ' + error.message);
        }
    });
}

// Password strength indicator
function showPasswordStrength() {
    const passwordField = document.getElementById('password');
    if (!passwordField) return;
    const password = passwordField.value;
    let strengthElement = document.getElementById('password-strength-feedback');
    // Create strength indicator if it doesn't exist
    if (!strengthElement && passwordField.parentElement) {
        strengthElement = document.createElement('div');
        strengthElement.id = 'password-strength-feedback';
        strengthElement.className = 'password-help';
        passwordField.parentElement.appendChild(strengthElement);
    }
    if (password.length > 0) {
        const strength = passwordRules.getStrength(password);
        const missing = passwordRules.getMissingRequirements(password);
        let message = `Strength: ${strength}`;
        if (missing.length > 0) {
            message += ` | Missing: ${missing.join(', ')}`;
        }
        strengthElement.textContent = message;
        strengthElement.style.display = 'block';
        // Set color based on strength
        if (strength === 'Strong') {
            strengthElement.style.color = '#198754'; // Green
        } else if (strength === 'Medium') {
            strengthElement.style.color = '#FFA500'; // Orange
        } else {
            strengthElement.style.color = '#dc3545'; // Red
        }
    } else {
        strengthElement.textContent = '';
        strengthElement.style.display = 'none';
    }
}

// Password match checker
function checkPasswordMatch() {
    const passwordField = document.getElementById('password');
    const confirmField = document.getElementById('re-password');
    let matchElement = document.getElementById('password-match-feedback');
    if (!passwordField || !confirmField) return;
    // Create match indicator if it doesn't exist
    if (!matchElement && confirmField.parentElement) {
        matchElement = document.createElement('div');
        matchElement.id = 'password-match-feedback';
        matchElement.className = 'password-match';
        confirmField.parentElement.appendChild(matchElement);
    }
    const password = passwordField.value;
    const confirm = confirmField.value;

    // If both fields are empty, hide the message
    if (password.length === 0 && confirm.length === 0) {
        matchElement.textContent = '';
        matchElement.className = 'password-match hidden';
        return;
    }

    // If password is empty but confirm has value, hide message
    if (password.length === 0 && confirm.length > 0) {
        matchElement.textContent = '';
        matchElement.className = 'password-match hidden';
        return;
    }

    // If password has value but confirm is empty, show prompt
    if (password.length > 0 && confirm.length === 0) {
        matchElement.textContent = 'Please confirm your password.';
        matchElement.className = 'password-match error';
        matchElement.style.color = '#dc3545'; // Red

        // Hide the "Input field required" error message
        clearError('re-password');
        return;
    }

    // Both fields have values - check if they match
    if (password === confirm) {
        matchElement.textContent = 'Passwords match';
        matchElement.className = 'password-match success';
        matchElement.style.color = '#198754'; // Green
    } else {
        matchElement.textContent = 'Passwords do not match';
        matchElement.className = 'password-match error';
        matchElement.style.color = '#dc3545'; // Red
    }
}

// Setup event listeners
const passwordField = document.getElementById('password');
const confirmField = document.getElementById('re-password');
if (passwordField) {
    passwordField.addEventListener('input', () => {
        showPasswordStrength();
        clearError('password'); // Clear errors when typing
        // Always check password match (even if confirm password is empty)
        if (confirmField) {
            checkPasswordMatch();
        }
    });
    passwordField.addEventListener('focus', showPasswordStrength);
}
if (confirmField) {
    confirmField.addEventListener('input', () => {
        checkPasswordMatch();
        clearError('re-password'); // Clear errors when typing
    });
}