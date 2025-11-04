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

// PASSWORD VISIBILITY TOGGLES SETUP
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

// Error handling element
function getOrCreateErrorElement(inputElement, suffix = '-feedback') {
    const id = inputElement.id + suffix;                    // Create error element ID (e.g., "auth1-feedback")
    let errorElement = document.getElementById(id);         // Look for existing error element with this ID
    if (!errorElement) {                                    // If no error element exists yet
        errorElement = document.createElement('div');       // Create a new div element for the error
        errorElement.id = id;                               // Set the calculated ID on the new element
        errorElement.classList.add('field-error');          // CSS class  
        inputElement.insertAdjacentElement('afterend', errorElement); // Place error element right after the input field
    }
    return errorElement;                                   // Return the error element (existing or new)
}

// Display error at the lower of the input field
function setFieldError(inputId, message, suffix = '-feedback') {
    const input = document.getElementById(inputId);         // Find the input field by its ID
    if (!input) return;                                     // Exit if input field doesn't exist (safety check)
    const errorElement = getOrCreateErrorElement(input, suffix); // Get or create the error display element
    errorElement.textContent = message || '';              // Set the error message text (or clear if empty)
}

// Clear the error message
function clearFieldError(inputId) {
    setFieldError(inputId, '');                           // Clear error by setting empty message
}

// Remove all the error message
function clearAllFieldErrors() {
    ['id', 'auth1', 'auth2', 'auth3'].forEach(clearFieldError);  // Loop through all field IDs and clear each error
}

// Focus on which field has an error - finds first field with error and focuses it
function focusFirstError() {
    const fieldIds = ['id', 'auth1', 'auth2', 'auth3'];    // Array of all form field IDs in order
    for (let i = 0; i < fieldIds.length; i++) {           // Loop through each field ID to find first error
        const errorElement = document.getElementById(fieldIds[i] + '-feedback'); // Get error feedback element for this field
        if (errorElement && errorElement.textContent.trim() !== '') { // Check if this field has an error message displayed
            const input = document.getElementById(fieldIds[i]);        // Get the actual input field element
            try {
                if (input) input.focus({ preventScroll: false });     // Focus cursor on the input field with error
            } catch (e) { }                                           // Ignore focus errors (some browsers restrict programmatic focus)
            try {
                errorElement.scrollIntoView({ behavior: 'smooth', block: 'center' }); // Smoothly scroll to show the error message
            } catch (e) { }                                           // Ignore scroll errors (older browsers may not support smooth scrolling)
            break;                                                    // Stop after focusing on first error found (don't check remaining fields)
        }
    }
}

// Flexible error renderer - accepts string, array of strings, or object with field-specific messages
function renderErrorsFlexible(err) {
    let mapped = false; // Track if we successfully mapped errors to specific fields
    const asArray = Array.isArray(err) ? err : (typeof err === 'string' ? [err] : err); // Normalize input to array or object
    if (Array.isArray(asArray)) {
        // Handle array of error messages - try to match each message to appropriate field using regex patterns
        asArray.forEach((msgRaw) => {
            const msg = String(msgRaw || ''); // Convert to string and handle null/undefined values
            if (/id\s*number|id\s*no|\bid\b/i.test(msg)) {
                setFieldError('id', msg);
                mapped = true; return;
            } // Match ID-related error messages
            if (/question\s*1|auth1/i.test(msg)) {
                setFieldError('auth1', msg);
                mapped = true; return;
            } // Match question 1 error messages
            if (/question\s*2|auth2/i.test(msg)) {
                setFieldError('auth2', msg);
                mapped = true; return;
            } // Match question 2 error messages
            if (/question\s*3|auth3/i.test(msg)) {
                setFieldError('auth3', msg);
                mapped = true; return;
            } // Match question 3 error messages
        });
    } else if (asArray && typeof asArray === 'object') {
        // Handle object with field keys and corresponding error messages
        Object.keys(asArray).forEach((k) => {
            const key = k.toLowerCase(); // Normalize key to lowercase for consistent comparison
            const msg = String(asArray[k] || ''); // Get error message for this field key
            if (['id', 'idno', 'id_no', 'idnumber'].includes(key)) { setFieldError('id', msg); mapped = true; return; } // Map various ID field name variations
            if (key.includes('auth1') || key.includes('q1')) {
                 setFieldError('auth1', msg);
                  mapped = true; 
                  return; } // Map auth1/question1 field variations
            if (key.includes('auth2') || key.includes('q2')) { 
                setFieldError('auth2', msg); 
                mapped = true; 
                return; 
            } // Map auth2/question2 field variations
            if (key.includes('auth3') || key.includes('q3')) { 
                setFieldError('auth3', msg); 
                mapped = true; 
                return; } // Map auth3/question3 field variations
        });
    }
    if (!mapped) {
        // Fallback: if we couldn't intelligently map errors to specific fields, show generic error on all auth fields
        setFieldError('auth1', typeof err === 'string' ? err : 'Invalid authentication credentials.');
        setFieldError('auth2', typeof err === 'string' ? err : 'Invalid authentication credentials.');
        setFieldError('auth3', typeof err === 'string' ? err : 'Invalid authentication credentials.');
    }
    focusFirstError(); // Focus on the first field that has an error message
}

// Form submission handler - validates input and sends data to server
const form = document.getElementById("form-log");
if (form) {
    form.addEventListener("submit", async function (event) {
        event.preventDefault(); // Prevent default form submission to handle it with JavaScript
        clearAllFieldErrors(); // Clear any existing error messages before validation
        const formData = new FormData(form); // Extract all form data into FormData object
        const idVal = (formData.get('id') || '').toString().trim(); // Get and clean ID field value
        const a1 = (formData.get('auth1') || '').toString().trim(); // Get and clean auth1 field value
        const a2 = (formData.get('auth2') || '').toString().trim(); // Get and clean auth2 field value
        const a3 = (formData.get('auth3') || '').toString().trim(); // Get and clean auth3 field value
        let hasClientError = false; // Track if any client-side validation errors occur
        if (!idVal) { setFieldError('id', 'ID No. is empty.'); hasClientError = true; } // Validate ID field is not empty
        if (!a1) { setFieldError('auth1', 'Question 1 is empty.'); hasClientError = true; } // Validate question 1 is not empty
        if (!a2) { setFieldError('auth2', 'Question 2 is empty.'); hasClientError = true; } // Validate question 2 is not empty
        if (!a3) { setFieldError('auth3', 'Question 3 is empty.'); hasClientError = true; } // Validate question 3 is not empty
        if (hasClientError) { focusFirstError(); return; } // If validation failed, focus first error and stop submission
        try {
            const response = await fetch("../db/db_forgot_pass.php", { // Send POST request to server endpoint
                method: "POST",
                body: formData // Send form data as request body
            });
            if (!response.ok) { // Check if HTTP response indicates an error
                const text = await response.text(); // Get response text for error details
                throw new Error("HTTP " + response.status + " " + response.statusText + " - " + text.slice(0, 120)); // Create descriptive error with status and partial response
            }
            const result = await response.json(); // Parse JSON response from server
            if (result.status === "error") { // Server returned an error status
                const payload = (typeof result.message !== 'undefined') ? result.message : (result.errors || result); // Extract error message/object from response
                renderErrorsFlexible(payload); // Display server errors using flexible error renderer
                return; // Stop processing after showing errors
            }
            if (result.status === "success") { // Server returned success status
                // Redirect silently on success - replace current page in history to prevent back navigation
                window.location.replace("../pages/change_pass.php");
            }
        } catch (error) {
            // Network error or JSON parsing error -> show under ID field as a general error
            setFieldError('id', 'Error: ' + error.message);
        }
    });
}
// Add input event listeners to clear errors when user starts typing in fields
['id', 'auth1', 'auth2', 'auth3'].forEach(function (k) {
    const el = document.getElementById(k); // Get the input element by ID
    if (el) el.addEventListener('input', function () { clearFieldError(k); }); // Clear error message when user types in this field
});
