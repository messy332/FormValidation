/**
 * CHANGE PASSWORD PAGE FUNCTIONALITY
 * 
 * Purpose: Handles password change form with validation and security features
 * Features: Password visibility toggles, strength validation, real-time feedback
 * Note: All functions are now self-contained for easier debugging and tracing
 */

// ==========================================
// SECURITY: PREVENT BACK NAVIGATION
// ==========================================
// This prevents users from using browser back button to return to previous pages
// Important for security after password changes

function preventBackNavigation() {
    // Step 1: Replace current history entry to prevent back navigation
    history.replaceState(null, '', window.location.href);  // Replaces current page in browser history

    // Step 2: Add multiple forward entries to make back button ineffective
    for (let i = 0; i < 5; i++) {                          // Loop 5 times to create multiple entries
        history.pushState(null, '', window.location.href); // Each push adds a forward entry
    }

    // Step 3: Listen for back button attempts and push forward again
    window.addEventListener('popstate', function () {       // 'popstate' fires when user clicks back/forward
        history.pushState(null, '', window.location.href); // Immediately push forward to cancel back action
    });

    // Step 4: Prevent keyboard shortcuts for navigation
    document.addEventListener('keydown', function (e) {     // Listen for any key press
        // Block Alt+Left/Right (back/forward) and Backspace (when not in input)
        if ((e.altKey && (e.keyCode === 37 || e.keyCode === 39)) ||  // Alt+Arrow keys for navigation
            (e.keyCode === 8 && !['INPUT', 'TEXTAREA'].includes(e.target.tagName))) {  // Backspace outside inputs
            e.preventDefault();                             // Stop the default browser action
            return false;                                   // Extra prevention
        }
    });

    // Step 5: Handle page restoration from cache
    window.addEventListener('pageshow', function (e) {      // Fires when page is shown (including from cache)
        if (e.persisted) window.location.reload(true);     // If page came from cache, force reload
    });
}

// Apply back navigation prevention immediately
preventBackNavigation();

// ==========================================
// PASSWORD VISIBILITY TOGGLES SETUP
// ==========================================
// This sets up the "eye" icons that let users show/hide their passwords

/**
 * Sets up password visibility toggle for a single field
 * @param {string} toggleButtonId - ID of the clickable eye button
 * @param {string} passwordFieldId - ID of the password input field
 * @param {string} eyeIconId - ID of the eye icon image
 */
function setupPasswordToggle(toggleButtonId, passwordFieldId, eyeIconId) {
    // Step 1: Get references to the HTML elements we need
    const toggleButton = document.getElementById(toggleButtonId);   // Find the eye button by its ID
    const passwordField = document.getElementById(passwordFieldId); // Find the password input by its ID
    const eyeIcon = document.getElementById(eyeIconId);            // Find the eye image by its ID

    // Step 2: Set up the toggle functionality if all elements exist
    if (toggleButton && passwordField && eyeIcon) {               // Only proceed if all 3 elements found

        // Step 3: Add a click event listener to the toggle button
        toggleButton.addEventListener("click", function () {       // When user clicks the eye button

            // Step 4: Check the current state of the password field
            const isHidden = passwordField.type === "password";   // True if password is hidden, false if visible

            // Step 5: Toggle the field type to opposite state
            passwordField.type = isHidden ? "text" : "password";  // Switch between hidden and visible

            // Step 6: Update the eye icon to match the new state
            eyeIcon.src = isHidden                                // Change the icon image
                ? "../../images/icons/eye.png"                   // Open eye = password is now visible
                : "../../images/icons/eye-slash.png";            // Closed eye = password is now hidden
        });
    }
}

// Set up password toggles for both fields
setupPasswordToggle("togglePassword", "password", "eyeIcon");        // Setup for New Password field
setupPasswordToggle("togglePassword1", "re-password", "eyeIcon1");   // Setup for Confirm Password field


// ==========================================
// ERROR HANDLING FUNCTIONS
// ==========================================
// These functions manage error messages under form fields

/**
 * Gets an existing error element or creates a new one for displaying error messages
 * @param {Element} inputElement - The form input element
 * @param {string} suffix - Suffix to add to input ID for error element ID
 * @returns {Element} - The error display element
 */
function getOrCreateErrorElement(inputElement, suffix = '-feedback') {
    // Step 1: Create the expected ID for the error element
    const id = inputElement.id + suffix;

    // Step 2: Try to find an existing error element with this ID
    let errorElement = document.getElementById(id);

    // Step 3: If no error element exists, create a new one
    if (!errorElement) {
        errorElement = document.createElement('div');  // Create new div element
        errorElement.id = id;                          // Set the ID we calculated
        errorElement.classList.add('field-error');    // Add CSS class for styling

        // Step 4: Insert the error element right after the input field
        inputElement.insertAdjacentElement('afterend', errorElement);
    }

    return errorElement;
}

/**
 * Display an error message under a specific form field
 * @param {string} inputId - The ID of the input field (like 'password')
 * @param {string} message - The error message to show
 */
function setFieldError(inputId, message, suffix = '-feedback') {
    // Step 1: Find the input field by its ID
    const input = document.getElementById(inputId);
    if (!input) return;  // Exit if input field doesn't exist

    // Step 2: Get or create the error display element for this field
    const errorElement = getOrCreateErrorElement(input, suffix);

    // Step 3: Set the error message text (or clear it if message is empty)
    errorElement.textContent = message || '';
}

/**
 * Clear/remove an error message from a specific form field
 * @param {string} inputId - The ID of the input field to clear
 */
function clearFieldError(inputId) {
    setFieldError(inputId, '');  // Clear by setting empty message
}

/**
 * Clear all error messages from both password fields at once
 * This is useful when starting a new form submission attempt
 */
function clearAllFieldErrors() {
    // Loop through both password field IDs and clear their errors
    ['password', 're-password'].forEach(clearFieldError);
}

/**
 * Focus on the first field that has an error message
 * This improves user experience by directing attention to the problem
 */
function focusFirstError() {
    const fieldIds = ['password', 're-password'];

    // Loop through field IDs to find the first one with an error
    for (let i = 0; i < fieldIds.length; i++) {
        const errorElement = document.getElementById(fieldIds[i] + '-feedback');

        // If this field has an error message, focus on it
        if (errorElement && errorElement.textContent.trim() !== '') {
            const input = document.getElementById(fieldIds[i]);

            try {
                if (input) input.focus({ preventScroll: false });
            } catch (e) {
                // Ignore focus errors
            }

            try {
                errorElement.scrollIntoView({ behavior: 'smooth', block: 'center' });
            } catch (e) {
                // Ignore scroll errors
            }

            break;  // Stop after focusing on first error
        }
    }
}

// ==========================================
// PASSWORD VALIDATION FUNCTIONS
// ==========================================
// These functions check password strength and requirements

/**
 * Password validation helper functions
 */
const passwordValidation = {
    hasUpper: (password) => /[A-Z]/.test(password),           // Check for uppercase letter
    hasLower: (password) => /[a-z]/.test(password),           // Check for lowercase letter
    hasDigit: (password) => /\d/.test(password),              // Check for digit
    hasSpecial: (password) => /[\W_]/.test(password),         // Check for special character
    hasSpace: (password) => /\s/.test(password),              // Check for spaces (not allowed)
    isValidLength: (password) => password.length >= 8 && password.length <= 20,  // Check length

    /**
     * Get list of missing password requirements
     * @param {string} password - The password to validate
     * @returns {Array} - Array of missing requirements
     */
    getPasswordProblems: function (password) {
        const problems = [];
        if (!this.isValidLength(password)) problems.push('8-20 characters');
        if (this.hasSpace(password)) problems.push('no spaces');
        if (!this.hasUpper(password)) problems.push('uppercase letter');
        if (!this.hasLower(password)) problems.push('lowercase letter');
        if (!this.hasDigit(password)) problems.push('digit');
        if (!this.hasSpecial(password)) problems.push('special character');
        return problems;
    },

    /**
     * Check if password meets all requirements
     * @param {string} password - The password to validate
     * @returns {boolean} - True if password is valid
     */
    isValidPassword: function (password) {
        return this.hasUpper(password) &&
            this.hasLower(password) &&
            this.hasDigit(password) &&
            this.hasSpecial(password) &&
            this.isValidLength(password) &&
            !this.hasSpace(password);
    },

    /**
     * Get password strength rating
     * @param {string} password - The password to evaluate
     * @returns {string} - 'Weak', 'Medium', or 'Strong'
     */
    getPasswordStrength: function (password) {
        if (password.length === 0) return 'Weak';

        // Count how many criteria are met
        const criteriaCount = [
            this.hasUpper(password),
            this.hasLower(password),
            this.hasDigit(password),
            this.hasSpecial(password),
            this.isValidLength(password)
        ].filter(Boolean).length;

        if (criteriaCount >= 5) return 'Strong';
        if (criteriaCount >= 3) return 'Medium';
        return 'Weak';
    }
};
/**
 * Check what password requirements are missing from a given password
 * @param {string} pass - The password to validate
 * @returns {Array} - Array of missing requirements (empty if password is valid)
 */
/**
 * Check what password requirements are missing from a given password
 * @param {string} pass - The password to validate
 * @returns {Array} - Array of missing requirements (empty if password is valid)
 */
function passwordRuleProblems(pass) {
    // Use our local password validation object (no more Utils dependency)
    return passwordValidation.getPasswordProblems(pass);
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

// Password strength validation functions (now using local passwordValidation object)
function isValidPassword(password) {
    return passwordValidation.isValidPassword(password);
}

function checkPasswordStrength(password) {
    return passwordValidation.getPasswordStrength(password);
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
            const missingReqs = passwordValidation.getPasswordProblems(password);
            if (missingReqs.length > 0) {
                displayText += ` | Missing: ${missingReqs.join(', ')}`;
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
