// ==========================================
// SECURITY: PREVENT BACK NAVIGATION
// ==========================================
function preventBackNavigation() {
    history.replaceState(null, '', window.location.href);
    for (let i = 0; i < 5; i++) {
        history.pushState(null, '', window.location.href);
    }
    window.addEventListener('popstate', function () {
        history.pushState(null, '', window.location.href);
    });
    document.addEventListener('keydown', function (e) {
        if ((e.altKey && (e.keyCode === 37 || e.keyCode === 39)) ||
            (e.keyCode === 8 && !['INPUT', 'TEXTAREA'].includes(e.target.tagName))) {
            e.preventDefault();
            return false;
        }
    });
    window.addEventListener('pageshow', function (e) {
        if (e.persisted) window.location.reload(true);
    });
}
// Apply back navigation prevention
preventBackNavigation();

// ==========================================
// PASSWORD VISIBILITY TOGGLES SETUP
// ==========================================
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
// Set up password toggles for all three security question fields
setupPasswordToggle("togglePassword", "auth1", "eyeIcon");      // Security Question 1
setupPasswordToggle("togglePassword1", "auth2", "eyeIcon1");    // Security Question 2
setupPasswordToggle("togglePassword2", "auth3", "eyeIcon2");    // Security Question 3

// ==========================================
// ERROR HANDLING FUNCTIONS
// ==========================================
// FUNCTION: Get or create an error display element
// PURPOSE: Makes sure there's a place to show error messages under input fields
// HOW IT WORKS: Looks for existing error element, creates one if not found
// EXAMPLE: If input is 'auth1', creates 'auth1-feedback' element for errors
function getOrCreateErrorElement(inputElement, suffix = '-feedback') {
    const id = inputElement.id + suffix;                    // Create error element ID (e.g., "auth1-feedback")
    let errorElement = document.getElementById(id);         // Look for existing error element with this ID

    if (!errorElement) {                                    // If no error element exists yet
        errorElement = document.createElement('div');       // Create a new div element for the error
        errorElement.id = id;                              // Set the calculated ID on the new element
        errorElement.classList.add('field-error');        // Add CSS class for red styling
        inputElement.insertAdjacentElement('afterend', errorElement); // Place error element right after the input field
    }

    return errorElement;                                   // Return the error element (existing or new)
}

// FUNCTION: Display an error message under a form field
// HOW TO USE: setFieldError('auth1', 'This field is required')
// WHAT IT NEEDS: 
//   - inputId: which field to show error for (like 'auth1', 'auth2')
//   - message: what error text to show
//   - suffix: optional, adds to ID (usually '-feedback')
function setFieldError(inputId, message, suffix = '-feedback') {
    const input = document.getElementById(inputId);         // Find the input field by its ID
    if (!input) return;                                    // Exit if input field doesn't exist (safety check)

    const errorElement = getOrCreateErrorElement(input, suffix); // Get or create the error display element
    errorElement.textContent = message || '';              // Set the error message text (or clear if empty)
}
// FUNCTION: Remove error message from a field
// HOW TO USE: clearFieldError('auth1') - removes error from auth1 field
// SIMPLE: Just clears the error text, making it disappear
function clearFieldError(inputId) {
    setFieldError(inputId, '');                           // Clear error by setting empty message
}
// FUNCTION: Clear ALL error messages from the entire form
// WHEN TO USE: Before checking form again (like when user clicks submit)
// WHAT IT DOES: Removes all red error text from all fields
function clearAllFieldErrors() {
    ['id', 'auth1', 'auth2', 'auth3'].forEach(clearFieldError);  // Loop through all field IDs and clear each error
}
// FUNCTION: Jump to the first field that has an error
// USER EXPERIENCE: Automatically scrolls to first problem and puts cursor there
// HELPFUL: User doesn't have to hunt for errors - we show them where to look
function focusFirstError() {
    const fieldIds = ['id', 'auth1', 'auth2', 'auth3'];    // Array of all form field IDs in order

    for (let i = 0; i < fieldIds.length; i++) {           // Loop through each field ID
        const errorElement = document.getElementById(fieldIds[i] + '-feedback'); // Get error element for this field

        if (errorElement && errorElement.textContent.trim() !== '') { // If this field has an error message
            const input = document.getElementById(fieldIds[i]);        // Get the actual input field

            try {
                if (input) input.focus({ preventScroll: false });     // Focus cursor on the input field
            } catch (e) { }                                           // Ignore any focus errors (some browsers restrict this)

            try {
                errorElement.scrollIntoView({ behavior: 'smooth', block: 'center' }); // Scroll page to show the error
            } catch (e) { }                                           // Ignore any scroll errors

            break;                                                    // Stop after focusing on first error found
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
