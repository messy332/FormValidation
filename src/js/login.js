function showLoginSystemMessage(message, type) {
    var existing = document.getElementById('loginSystemMessage');
    if (existing) existing.remove();
    var modal = document.createElement('div');
    modal.id = 'loginSystemMessage';
    modal.className = 'alert-modal-backdrop open';
    modal.innerHTML = '<div class="alert-modal-box" role="alertdialog" aria-modal="true">' +
        '<div class="alert-modal-header"><h3 class="alert-modal-title">' +
        (type === 'warning' ? 'Attention' : 'System Message') + '</h3>' +
        '<button type="button" class="alert-modal-close" aria-label="Close">&times;</button></div>' +
        '<div class="alert-modal-body"><div class="alert-modal-icon">&#9888;</div>' +
        '<p class="alert-modal-msg">' + String(message || '') + '</p></div>' +
        '<div class="alert-modal-footer"><button type="button" class="alert-modal-btn">OK</button></div></div>';
    document.body.appendChild(modal);
    modal.querySelector('.alert-modal-msg').textContent = String(message || '');
    var close = function() { modal.remove(); };
    modal.querySelector('.alert-modal-close').addEventListener('click', close);
    modal.querySelector('.alert-modal-btn').addEventListener('click', close);
    modal.addEventListener('click', function(event) { if (event.target === modal) close(); });
}

// Wait for the entire page to load before running our code
// This ensures all HTML elements exist before we try to use them
document.addEventListener("DOMContentLoaded", () => {
    // Password Visibility allows users to show/hide their password by clicking an eye icon
    const password_field = document.getElementById("password");        // The password input box
    const toggle_password = document.getElementById("togglePassword"); // The clickable eye icon
    const eyeIcon = document.querySelector('#togglePassword img');     // The actual eye image
    // Only set up the toggle if all elements exist on the page
    if (password_field && toggle_password && eyeIcon) {
        // Add a click event listener to the eye icon
        toggle_password.addEventListener("click", () => {
            // Check current password field type and toggle it
            if (password_field.type === "password") {
                // Currently hidden - show the password as plain text
                password_field.type = "text";
                eyeIcon.src = "../../images/icons/eye.png";        // Show "open eye" icon
            } else {
                // Currently visible - hide the password
                password_field.type = "password";
                eyeIcon.src = "../../images/icons/eye-slash.png";  // Show "closed eye" icon
            }
        });
    }

    // Automatic slideshow feature
    // This creates a rotating slideshow of gym images with motivational messages
    //  Define all the images we want to show in the slideshow
    const images = [
        "../../images/bg/image_next_left.jpg",
        "../../images/bg/image_girl.jpg",
        "../../images/bg/gym_girl.png",
        "../../images/bg/image_next_right.jpg",
        "../../images/bg/image_right.jpg",
    ];
    // Define motivational messages that match each image
    const messages = [
        "Boosts energy and stamina",
        "Improves overall health and immunity",
        "Strengthens mind and body",
        "Helps achieve your fitness goals"
    ];
    // Set up slideshow variables
    let i = 0;  // Current slide index (starts at 0 = first image)
    const img_id = document.getElementById("imgs-border");
    const msg_id = document.getElementById("image-message");
    // Function to display a specific slide
    function showSlide(index) {
        if (!img_id || !msg_id) return;
        // Clamp index to valid range
        const safeIndex = ((index % images.length) + images.length) % images.length;
        // Update the image source to show the current slide
        img_id.src = images[safeIndex];
        // Update the message with an arrow icon and motivational text
        msg_id.innerHTML = `<img class="invert absolute w-6 h-6 animate-bounce shadow-lg" 
            src="../../images/icons/arrow-right-stroke.png" alt=""> ${messages[safeIndex % messages.length]}`;
    }

    // Function to move to the next slide
    function nextImage() {
        i += 1;  // Move to next slide
        // If we've reached the end, go back to the first slide (loop)
        if (i >= images.length) {
            i = 0;
        }
        showSlide(i);  // Display the new slide
    }
    // Start the automatic slideshow if the image element exists
    if (img_id) {
        setInterval(nextImage, 3000);  // Change slide every 3 seconds (3000 milliseconds)
    }
    // Manual Slideshow navigation
    const leftArrow = document.getElementById("imgs-left");
    if (leftArrow) {
        leftArrow.addEventListener("click", () => {
            i -= 1;  // Go to previous slide
            // If we're at the first slide, wrap around to the last slide
            if (i < 0) {
                i = images.length - 1;  // Go to last slide
            }
            showSlide(i);  // Display the new slide
        });
    }
    // Right arrow button - go to next slide
    const rightArrow = document.getElementById("imgs-right");
    if (rightArrow) {
        // Use the same nextImage function we created for automatic slideshow
        rightArrow.addEventListener("click", nextImage);
    }

    // Show the forgot password when two consecutive error
    function ensureForgotVisible() {
        const forgotContainer = document.getElementById('forgot-container');
        if (forgotContainer) forgotContainer.style.display = 'flex';  // Make it visible
        // Remember this setting in browser storage so it persists across page reloads
        try {
            sessionStorage.setItem('forgot_visible', '1');
        } catch (e) {
            // Ignore storage errors (some browsers block this in private mode)
        }
    }

    // Error handling
    // Function to get or create error display element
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

    // Function to display error messages under form fields
    function setFieldError(inputId, message) {
        // Update the visual error display
        const input = document.getElementById(inputId);
        if (input) {
            const errorElement = getOrCreateErrorElement(input);
            errorElement.textContent = message || '';
        }
        //Also save error to browser storage for persistence
        try {
            if (message) {
                sessionStorage.setItem('err_' + inputId, message);  // Save error message
            } else {
                sessionStorage.removeItem('err_' + inputId);        // Remove error message
            }
        } catch (e) {
            // Ignore storage errors
        }
    }

    // When successfully login error message clear
    // Function to clear error messages from form fields
    function clearFieldError(inputId) {
        // Clear the visual error by setting empty message
        setFieldError(inputId, '');
        // Remove error from browser storage
        try {
            sessionStorage.removeItem('err_' + inputId);
        } catch (e) {
            // Ignore storage errors
        }
    }

    // Function to clear all error messages at once
    function clearAllFieldErrors() {
        clearFieldError('username');  // Clear username field errors
        clearFieldError('password');  // Clear password field errors
    }

    // Login Form Submission
    const form = document.getElementById("form-log");  // Get the login form
    console.log("Form element found:", form ? "YES" : "NO", form);
    if (form) {
        // Add event listener for form submission
        form.addEventListener("submit", async (event) => {
            console.log("Form submit event fired!");
            // Prevent from submitting the form without passing the error validation
            event.preventDefault();
            // Clear any previous error messages
            clearAllFieldErrors();
            // Get the form data that user entered
            const formData = new FormData(form);
            const uname = (formData.get('username') || '').toString().trim();  // Get username, remove spaces
            const pword = (formData.get('password') || '').toString().trim();  // Get password, remove spaces
            console.log("Form data:", {uname, pword, hasCSRF: formData.has('csrf_token')});
            // Step 4: Check if fields are empty (client-side validation)
            let hasClientError = false;

            // Check for empty username
            if (!uname) {
                setFieldError('username', 'This field is required.');
                hasClientError = true;
            }

            // Check for empty password
            if (!pword) {
                setFieldError('password', 'This field is required.');
                hasClientError = true;
            }

            // Don't send to server if ANY field is empty (prevents lockout counting)
            // Lockout only counts when both fields have values but are invalid
            if (hasClientError) {
                return; // Stop execution - don't send request to server
            }
            //  Send login data to server for authentication
            try {
                console.log("Sending fetch to db_login.php...");
                // Make an HTTP request to our login PHP script
                const response = await fetch("../db/db_login.php", {  // Send to login processing file
                    method: "POST",                                   // Use POST for security (data not in URL)
                    body: formData                                    // Send username and password data
                });
                console.log("Response received:", response.status);
                // Check if the server responded successfully
                if (!response.ok) {                                   // If HTTP status is not 200-299
                    if (response.status === 403) {
                        // CSRF token likely expired — ask user to refresh
                        showLoginSystemMessage('Your session has expired. Please refresh the page and try again.', 'error');
                        return;
                    }
                    const text = await response.text();              // Get error details from server
                    throw new Error("HTTP " + response.status + " " + response.statusText + " - " + text.slice(0, 120));
                }
                // Parse the server's JSON response
                const result = await response.json();                // Convert JSON string to JavaScript object
                console.log("Login response:", result);

                // Refresh CSRF token in form if backend rotated it
                if (result.csrf_token) {
                    const csrfField = form.querySelector('input[name="csrf_token"]');
                    if (csrfField) csrfField.value = result.csrf_token;
                }
                // Step 8: Check if server wants us to show "Forgot Password" link
                // This happens after multiple failed login attempts 2 failed
                if (result.show_reset) {
                    ensureForgotVisible();
                }
                // Error response
                if (result.status === "error") {
                    //  loop the error message of username and the password
                    if (Array.isArray(result.messages)) {
                        let mapped = false;
                        for (let i = 0; i < result.messages.length; i++) {
                            const msg = String(result.messages[i] || '');
                            // This check if the username is valid
                            if (/user\s*name|username/i.test(msg)) {
                                setFieldError('username', msg);
                                mapped = true;
                            }
                            // This check if the Password is valid
                            if (/pass\s*word|password/i.test(msg)) {
                                setFieldError('password', msg);
                                mapped = true;
                            }
                        }
                        // This fall if no match at the upper conditions show one error or both error depend on the conditions
                        if (!mapped) {
                            setFieldError('username', 'Username is invalid.');
                            setFieldError('password', 'Password is invalid.');
                        }
                    } else {
                        const msg = String(result.message || 'Invalid username or password');
                        // Handle specific error messages from server
                        if (msg === 'Invalid username') {
                            setFieldError('username', msg);
                        } else if (msg === 'Invalid password') {
                            setFieldError('password', msg);
                        } else {
                            // Fallback for other messages - check if they mention username or password
                            const mentionsUser = /user\s*name|username/i.test(msg);
                            const mentionsPass = /pass\s*word|password/i.test(msg);
                            // It is either the username is invalid or the password is invalid it only display one error
                            if (mentionsUser && !mentionsPass) {
                                setFieldError('username', msg);
                            } else if (mentionsPass && !mentionsUser) {
                                setFieldError('password', msg);
                            } else {
                                // Generic message - show on both fields
                                setFieldError('username', 'Username is invalid.');
                                setFieldError('password', 'Password is invalid.');
                            }
                        }
                    }
                    return;
                }
                // Blocked accounts are returned as rejected by the login endpoint.
                if (result.status === "rejected") {
                    showLoginSystemMessage(result.message || 'Your account has been blocked. Please contact support.', 'error');
                    return;
                }
                // Locked response
                if (result.status === "locked") {
                    handleLockout(result.remaining);
                    return; // Important: Stop execution here
                }
                // Pending account response
                if (result.status === "pending") {
                    showPendingModal();
                    return;
                }
                // Success response the user successfully login
                if (result.status === "success") {
                    // Form is clear when it is successfully login
                    clearFormInputs();
                    // Then restore or hide back the forgot password
                    try { sessionStorage.removeItem('forgot_visible'); } catch (e) { }
                    window.location.replace(result.setup_required
                        ? "dashboard/setting.php?setup=1"
                        : "dashboard/dashboard.php");
                }
            } catch (error) {
                showLoginSystemMessage("Error: " + error.message, 'error');
            }
        });
    }

    // Keep normal browser navigation behavior; do not trap history since it triggers browser warnings.
    function preventBackNavigation() {
        document.addEventListener('keydown', function (e) {
            if ((e.altKey && (e.keyCode === 37 || e.keyCode === 39)) ||
                (e.keyCode === 8 && !['INPUT', 'TEXTAREA'].includes(e.target.tagName))) {
                e.preventDefault();
                return false;
            }
        });
    }
    // Account Pending Approval modal when login is blocked due to pending status
    // Also called on page load when ?registered=1 is present (after successful registration)
    function showPendingModal() {
        // Create modal if it doesn't exist yet
        let modal = document.getElementById('pendingModal');
        if (!modal) {
            modal = document.createElement('div');
            modal.id = 'pendingModal';
            modal.style.cssText = 'position:fixed;inset:0;z-index:9999;display:flex;align-items:center;justify-content:center;background:rgba(0,0,0,0.5);backdrop-filter:blur(4px);';
            modal.innerHTML = `
                <div style="background:#fff;border-radius:16px;width:90%;max-width:420px;overflow:hidden;box-shadow:0 20px 60px rgba(0,0,0,0.3);">
                    <!-- Modal header — red to match existing modals -->
                    <div style="background:#7f1d1d;padding:16px 20px;display:flex;align-items:center;justify-content:space-between;">
                        <div style="display:flex;align-items:center;gap:10px;">
                            <svg width="20" height="20" fill="none" stroke="#fff" stroke-width="2" viewBox="0 0 24 24">
                                <circle cx="12" cy="12" r="10"/><path stroke-linecap="round" stroke-linejoin="round" d="M12 6v6l4 2"/>
                            </svg>
                            <span style="color:#fff;font-weight:700;font-size:15px;">Account Pending Approval</span>
                        </div>
                        <button onclick="document.getElementById('pendingModal').remove()" style="background:none;border:none;cursor:pointer;color:#fff;font-size:20px;line-height:1;">&times;</button>
                    </div>
                    <!-- Modal body -->
                    <div style="padding:32px 24px;text-align:center;">
                        <!-- Icon -->
                        <div style="margin-bottom:20px;">
                            <div style="width:72px;height:72px;background:#fee2e2;border-radius:50%;display:flex;align-items:center;justify-content:center;margin:0 auto;">
                                <svg width="38" height="38" fill="none" stroke="#dc2626" stroke-width="1.5" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 12c2.7 0 4.8-2.1 4.8-4.8S14.7 2.4 12 2.4 7.2 4.5 7.2 7.2 9.3 12 12 12z"/>
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 14.4c-3.2 0-9.6 1.6-9.6 4.8v2.4h19.2v-2.4c0-3.2-6.4-4.8-9.6-4.8z"/>
                                    <circle cx="17" cy="17" r="5" fill="#fff" stroke="#dc2626" stroke-width="1.5"/>
                                    <path d="M17 14.5v3l1.5 1.5" stroke="#dc2626" stroke-width="1.5" stroke-linecap="round" fill="none"/>
                                </svg>
                            </div>
                        </div>
                        <h3 style="font-size:20px;font-weight:800;color:#111827;margin-bottom:10px;">Wait a moment!</h3>
                        <p style="font-size:14px;color:#6b7280;margin-bottom:20px;line-height:1.6;">
                            Thank you for registering with <strong>Prem Fitness Gym</strong>. Your account is currently
                            <strong>pending for administration approval</strong>. This process usually takes 24–48 hours.
                        </p>
                        <!-- Info box -->
                        <div style="background:#fee2e2;border-radius:8px;padding:12px 16px;display:flex;align-items:flex-start;gap:10px;text-align:left;margin-bottom:24px;">
                            <svg width="18" height="18" fill="#dc2626" viewBox="0 0 24 24" style="flex-shrink:0;margin-top:1px;">
                                <path d="M12 2a10 10 0 100 20A10 10 0 0012 2zm1 14h-2v-4h2v4zm0-6h-2V8h2v2z"/>
                            </svg>
                            <span style="font-size:13px;color:#991b1b;">You will receive a notification once your account has been reviewed and approved.</span>
                        </div>
                        <!-- Button -->
                        <button onclick="document.getElementById('pendingModal').remove()"
                            style="background:#7f1d1d;color:#fff;border:none;border-radius:8px;padding:12px 40px;font-size:15px;font-weight:700;cursor:pointer;width:100%;">
                            I Understand
                        </button>
                    </div>
                </div>`;
            document.body.appendChild(modal);
        }
        modal.style.display = 'flex';
    }

    // Show pending modal immediately if redirected here after successful registration
    const urlParams = new URLSearchParams(window.location.search);
    if (urlParams.get('registered') === '1') {
        showPendingModal();
    }

    // Apply back navigation prevention
    preventBackNavigation();
    window.addEventListener('pageshow', function (e) {
        if (e.persisted) window.location.reload(true);
    });
    // how long those the lockout time
    checkLockoutStatus();
    // After the lockout of the page it will back
    restoreFormInputs();
    // Restore saved field errors if present (e.g., after refresh during lock)
    // When refresh when the error still appeared it will not vanish
    try {
        const eUser = sessionStorage.getItem('err_username');
        const ePass = sessionStorage.getItem('err_password');
        if (eUser) setFieldError('username', eUser);
        if (ePass) setFieldError('password', ePass);
    } catch (e) { }

    // This display the forget-password
    (function ensureForgotFromSession() {
        try {
            const shouldShow = sessionStorage.getItem('forgot_visible') === '1';
            if (shouldShow) {
                const forgotContainer = document.getElementById('forgot-container');
                if (forgotContainer) forgotContainer.style.display = 'flex';
            }
        } catch (e) { }
    })();

    // This save from the browser the user input field
    const usernameInput = document.getElementById('username');
    const passwordInput = document.getElementById('password');
    if (usernameInput) {
        usernameInput.addEventListener('input', saveFormInputs);
    }
    if (passwordInput) {
        passwordInput.addEventListener('input', saveFormInputs);
    }

    // how long those the lockout time
    checkLockoutStatus();

    // Lockout interval handle — must be declared before lockout functions use it
    let activeLockoutInterval = null;
    let lockHistoryTrapActive = false;
    let lockHistoryTrapListenerInstalled = false;

    function activateLockedHistoryTrap() {
        if (lockHistoryTrapActive) return;
        lockHistoryTrapActive = true;
        try {
            window.history.pushState({ loginLocked: true }, '', window.location.href);
        } catch (e) {
            lockHistoryTrapActive = false;
            return;
        }
        if (lockHistoryTrapListenerInstalled) return;
        lockHistoryTrapListenerInstalled = true;
        window.addEventListener('popstate', function () {
            if (!lockHistoryTrapActive) return;
            window.history.pushState({ loginLocked: true }, '', window.location.href);
            showLoginSystemMessage('Account is locked. Please wait for the timer to expire.', 'warning');
        });
    }

    function deactivateLockedHistoryTrap() {
        if (!lockHistoryTrapActive) return;
        lockHistoryTrapActive = false;
        window.history.replaceState(null, '', window.location.href);
    }

    try {
        if (sessionStorage.getItem('login_locked') === '1') activateLockedHistoryTrap();
    } catch (e) { }

    // Prevents users from navigating back when account is locked
    function activateStrongBackTrap() {
        // Do not trap browser history; it triggers browser warnings and breaks normal navigation.
        document.addEventListener('click', function (e) {
            const isLocked = sessionStorage.getItem('login_locked') === '1';
            if (isLocked) {
                const link = e.target.closest('a');
                if (link && link.href) {
                    e.preventDefault();
                    e.stopPropagation();
                    showLoginSystemMessage('Account is locked. Please wait for the timer to expire.', 'warning');
                    return false;
                }
            }
        }, true);
    }

    async function checkLockoutStatus() {
        try {
            const response = await fetch('../db/db_login.php?check_lockout=1');
            const result = await response.json();
            // Ref. on the db_login.php json
            if (result.status === 'locked') {
                const remainingSeconds = Number(result.remaining) || 0;
                if (remainingSeconds <= 0) {
                    try {
                        sessionStorage.removeItem('login_locked');
                        sessionStorage.removeItem('err_username');
                        sessionStorage.removeItem('err_password');
                    } catch (e) { }
                    return;
                }

                const lockMsg = document.getElementById('lock-message'); // Ref. to the form_login.php id to display the timer
                const loginBtn = document.querySelector('#form-log button[type="submit"]'); // This is the html button on the form_login.php type
                const usernameInput = document.getElementById('username');
                const passwordInput = document.getElementById('password');
                const eye_Icon = document.getElementById('togglePassword');
                const overlay = document.getElementById('lock-overlay');
                // try if the username and the password is invalid or how many attempts
                try { saveFormInputs(); } catch (e) { }
                // This disable the function of the login button, username input and the password input
                if (loginBtn) loginBtn.disabled = true;
                if (usernameInput) usernameInput.disabled = true;
                if (eye_Icon) eye_Icon.disabled = true;
                if (passwordInput) passwordInput.disabled = true;
                // If it is time start the login.php page will be all lock
                if (overlay) {
                    overlay.style.display = 'block';
                    overlay.style.background = 'rgba(0,0,0,0.08)';
                    overlay.style.pointerEvents = 'auto';
                }
                try { sessionStorage.setItem('login_locked', '1'); } catch (e) { }
                // This lock the page of the login.php and the cursor will be not pointer
                if (usernameInput) {
                    try { usernameInput.blur(); } catch (e) { }
                    usernameInput.style.caretColor = 'transparent';
                    usernameInput.style.cursor = 'not-allowed';
                    usernameInput.setAttribute('tabindex', '-1');
                }
                if (passwordInput) {
                    try { passwordInput.blur(); } catch (e) { }
                    passwordInput.style.caretColor = 'transparent';
                    passwordInput.style.cursor = 'not-allowed';
                    passwordInput.setAttribute('tabindex', '-1');
                }
                // If lock it will show the message the format is minutes per seconds.
                if (lockMsg) {
                    lockMsg.style.display = 'block';
                    lockMsg.classList.add('visible');
                    lockMsg.textContent = 'Account locked ' + formatSS(remainingSeconds) + '.';
                }
                // Show forgot password if there is 2 consecutive error
                if (result.show_reset) {
                    ensureForgotVisible();
                }
                activateStrongBackTrap();
                startCountdown(remainingSeconds); // Timer will start
            } else {
                deactivateLockedHistoryTrap();
                try {
                    sessionStorage.removeItem('login_locked');
                    sessionStorage.removeItem('err_username');
                    sessionStorage.removeItem('err_password');
                } catch (e) { }

                const lockMsg = document.getElementById('lock-message');
                const loginBtn = document.querySelector('#form-log button[type="submit"]');
                const usernameInput = document.getElementById('username');
                const passwordInput = document.getElementById('password');
                const eyeIcon = document.getElementById('togglePassword');
                const overlay = document.getElementById('lock-overlay');

                if (lockMsg) {
                    lockMsg.textContent = '';
                    lockMsg.classList.remove('visible');
                    lockMsg.style.display = 'none';
                }
                if (loginBtn) loginBtn.disabled = false;
                if (usernameInput) {
                    usernameInput.disabled = false;
                    usernameInput.style.caretColor = '';
                    usernameInput.style.cursor = 'text';
                    usernameInput.removeAttribute('tabindex');
                }
                if (passwordInput) {
                    passwordInput.disabled = false;
                    passwordInput.style.caretColor = '';
                    passwordInput.style.cursor = 'text';
                    passwordInput.removeAttribute('tabindex');
                }
                if (eyeIcon) eyeIcon.disabled = false;
                if (overlay) {
                    overlay.style.display = 'none';
                    overlay.style.pointerEvents = 'none';
                }

                if (result.show_reset) {
                    ensureForgotVisible();
                }
            }
        } catch (error) { // Error handling
            console.error('Error checking lockout status:', error);
        }
    }

    // Converts into a readable seconds format
    function formatSS(totalSeconds) {
        // if the second is not given used 0 instead
        // Insure the value is not negative
        const sec = Math.max(0, Math.floor(totalSeconds || 0));
        // Return seconds with 's' suffix
        return sec + 's';
    }

    // Consolidated lockout handling functions
    // Gather the element in the login.php
    function lockoutElements(remaining) {
        // An object that contain a key and a value
        const elements = {
            lockMsg: document.getElementById('lock-message'),
            loginBtn: document.querySelector('#form-log button[type="submit"]'),
            usernameInput: document.getElementById('username'),
            passwordInput: document.getElementById('password'),
            eyeIcon: document.getElementById('togglePassword'),
            overlay: document.getElementById('lock-overlay')
        };
        // Save the current username and the password in the sessionStorage so the data is not lost
        try { saveFormInputs(); } catch (e) { }

        // loops all the elements
        Object.entries(elements).forEach(([key, el]) => {
            // If it does not exists it will skip
            if (!el) return;
            // Show the lock message and the update of the remaining time
            if (key === 'lockMsg') {
                el.style.display = 'block';
                el.classList.add('visible');
                el.textContent = 'Account locked ' + formatSS(remaining) + '.';
                // This show the semi-transparent block interaction with the form
            } else if (key === 'overlay') {
                el.style.display = 'block';
                el.classList.add('active');
                el.style.pointerEvents = 'auto';
                // Disable the all the input buttons
            } else {
                el.disabled = true;
                if (key.includes('Input')) {
                    try { el.blur(); } catch (e) { } // remove focus
                    el.style.caretColor = 'transparent'; // hide typing cursor
                    el.style.cursor = 'not-allowed'; // this show the cursor the not allowed
                    el.setAttribute('tabindex', '-1'); // disable tab navigation
                }
            }
        });
        // Add visual locked state to form container
        const formContainer = document.querySelector('.form-padding');
        if (formContainer) {
            formContainer.classList.add('locked');
        }

        // This stored in the session that this account or the web is currently locked
        try { sessionStorage.setItem('login_locked', '1'); } catch (e) { }
        ensureForgotVisible(); // this insured that the forgot password link is visible
        return elements; // reuse the elements
    }

    function unlockElements(elements) {
        if (activeLockoutInterval) {
            clearInterval(activeLockoutInterval);
            activeLockoutInterval = null;
        }
        deactivateLockedHistoryTrap();

        Object.entries(elements).forEach(([key, el]) => {
            if (!el) return;
            // This remove the locked message
            if (key === 'lockMsg') {
                el.classList.remove('visible');
                el.style.display = 'none';
                el.textContent = '';
                // This hide the overlay of the web page
            } else if (key === 'overlay') {
                el.classList.remove('active');
                el.style.display = 'none';
                el.style.pointerEvents = 'none';
                // Re-enables form fields and the buttons
            } else {
                el.disabled = false;
                if (key.includes('Input')) {
                    el.style.caretColor = '';
                    el.style.cursor = 'text';
                    el.removeAttribute('tabindex');
                } else if (key === 'eyeIcon' || key === 'loginBtn') {
                    try { el.removeAttribute('disabled'); } catch (e) { }
                    if (key === 'loginBtn') {
                        try { el.style.pointerEvents = 'auto'; } catch (e) { }
                    }
                }
            }
        });
        // Remove visual locked state from form container
        const formContainer = document.querySelector('.form-padding');
        if (formContainer) {
            formContainer.classList.remove('locked');
        }

        // this remove the lockout and the error flags
        try {
            sessionStorage.removeItem('login_locked');
            sessionStorage.removeItem('err_username');
            sessionStorage.removeItem('err_password');
        } catch (e) { }
    }

    // Starts and controls the countdown timer during account lockout
    function startCountdown(remaining) {
        remaining = Math.max(0, Number(remaining) || 0);
        if (remaining <= 0) {
            try {
                sessionStorage.removeItem('login_locked');
            } catch (e) { }
            return;
        }

        if (activeLockoutInterval) {
            clearInterval(activeLockoutInterval);
            activeLockoutInterval = null;
        }

        const elements = lockoutElements(remaining);
        activateLockedHistoryTrap();
        activeLockoutInterval = setInterval(() => {
            remaining = Math.max(0, remaining - 1);

            if (elements.lockMsg && remaining > 0) {
                elements.lockMsg.textContent = 'Account locked ' + formatSS(remaining) + '.';
            }

            if (remaining <= 0) {
                clearInterval(activeLockoutInterval);
                activeLockoutInterval = null;
                unlockElements(elements);
            }
        }, 1000);
    }
    // This is used when the timer start and the lockouts begin on how many the probably detects failed attempts
    function handleLockout(remaining) {
        startCountdown(remaining);
    }
});

// Check if the username and the password id not a null if not if it match on the database
function saveFormInputs() {
    const usernameInput = document.getElementById('username');
    const passwordInput = document.getElementById('password');
    // It check if this field exist on the html 
    if (usernameInput) {
        // It check if the user typed on the field
        if (usernameInput.value.trim() !== '') {
            // save the username in the variable and the key
            sessionStorage.setItem('login_username', usernameInput.value);
        } else {
            sessionStorage.removeItem('login_username');
        }
    }
    if (passwordInput) {
        if (passwordInput.value.trim() !== '') {
            // Do not persist password in sessionStorage for security
        } else {
            sessionStorage.removeItem('login_password');
        }
    }
}

// After the lockout time the page that is lock it will restore back to normal
function restoreFormInputs() {
    const usernameInput = document.getElementById('username');
    if (usernameInput) {
        // Read the data that is stored
        const savedUsername = sessionStorage.getItem('login_username');
        if (savedUsername) {
            usernameInput.value = savedUsername;
        }
    }
    // Password is never saved to sessionStorage for security — nothing to restore
}

// This clear the input fields of the username and the password if user successfully login
function clearFormInputs() {
    const usernameInput = document.getElementById('username');
    const passwordInput = document.getElementById('password');
    if (usernameInput) {
        usernameInput.value = '';
        sessionStorage.removeItem('login_username');
    }
    if (passwordInput) {
        passwordInput.value = '';
    }
}
