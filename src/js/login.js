/**
 * LOGIN PAGE FUNCTIONALITY
 * This file handles all interactive features on the login page
 */

// Wait for the entire page to load before running our code
// This ensures all HTML elements exist before we try to use them
document.addEventListener("DOMContentLoaded", () => {
    
    // ==========================================
    // PASSWORD VISIBILITY TOGGLE FEATURE
    // ==========================================
    // This allows users to show/hide their password by clicking an eye icon
    
    // Step 1: Get references to the HTML elements we need
    const password_field = document.getElementById("password");        // The password input box
    const toggle_password = document.getElementById("togglePassword"); // The clickable eye icon
    const eyeIcon = document.querySelector('#togglePassword img');     // The actual eye image

    // Step 2: Only set up the toggle if all elements exist on the page
    if (password_field && toggle_password && eyeIcon) {
        
        // Step 3: Add a click event listener to the eye icon
        toggle_password.addEventListener("click", () => {
            
            // Step 4: Check current password field type and toggle it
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

    // ==========================================
    // AUTOMATIC SLIDESHOW FEATURE
    // ==========================================
    // This creates a rotating slideshow of gym images with motivational messages
    
    // Step 1: Define all the images we want to show in the slideshow
    const images = [
        "../../images/bg/image_next_left.jpg",   // Gym equipment image
        "../../images/bg/image_girl.jpg",        // Woman exercising
        "../../images/bg/gym_girl.png",          // Fitness motivation
        "../../images/bg/image_next_right.jpg",  // Workout scene
        "../../images/bg/image_right.jpg",       // Fitness lifestyle
    ];
    
    // Step 2: Define motivational messages that match each image
    const messages = [
        "Boosts energy and stamina",           // Message for first image
        "Improves overall health and immunity", // Message for second image
        "Strengthens mind and body",           // Message for third image
        "Helps achieve your fitness goals"     // Message for fourth image
    ];
    
    // Step 3: Set up slideshow variables
    let i = 0;  // Current slide index (starts at 0 = first image)
    const img_id = document.getElementById("imgs-border");    // The image element to update
    const msg_id = document.getElementById("image-message");  // The message element to update
    
    // Step 4: Function to display a specific slide
    function showSlide(index) {
        // Update the image source to show the current slide
        img_id.src = images[index];
        
        // Update the message with an arrow icon and motivational text
        msg_id.innerHTML = `<img class="invert absolute w-6 h-6 animate-bounce shadow-lg" 
            src="../../images/icons/arrow-right-stroke.png" alt=""> ${messages[index]}`;
    }
    
    // Step 5: Function to move to the next slide
    function nextImage() {
        i += 1;  // Move to next slide
        
        // If we've reached the end, go back to the first slide (loop)
        if (i >= images.length) {
            i = 0;
        }
        
        showSlide(i);  // Display the new slide
    }
    
    // Step 6: Start the automatic slideshow if the image element exists
    if (img_id) {
        setInterval(nextImage, 3000);  // Change slide every 3 seconds (3000 milliseconds)
    }
    
    // ==========================================
    // MANUAL SLIDESHOW NAVIGATION
    // ==========================================
    // These allow users to manually navigate through slides using arrow buttons
    
    // Step 7: Left arrow button - go to previous slide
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
    
    // Step 8: Right arrow button - go to next slide
    const rightArrow = document.getElementById("imgs-right");
    if (rightArrow) {
        // Use the same nextImage function we created for automatic slideshow
        rightArrow.addEventListener("click", nextImage);
    }

    // ==========================================
    // LOGIN FORM ERROR HANDLING FUNCTIONS
    // ==========================================
    // These functions manage error messages and "Forgot Password" link visibility
    
    // Function to show the "Forgot Password" link when user has login troubles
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

    // ==========================================
    // ERROR HANDLING FUNCTIONS (STANDALONE)
    // ==========================================
    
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
        // Step 1: Update the visual error display
        const input = document.getElementById(inputId);
        if (input) {
            const errorElement = getOrCreateErrorElement(input);
            errorElement.textContent = message || '';
        }
        
        // Step 2: Also save error to browser storage for persistence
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

    // ==========================================
    // LOGIN FORM SUBMISSION HANDLING
    // ==========================================
    // This handles what happens when user clicks the "Login" button
    
    const form = document.getElementById("form-log");  // Get the login form
    if (form) {
        // Add event listener for form submission
        form.addEventListener("submit", async (event) => {
            // Step 1: Prevent the default form submission (we'll handle it with JavaScript)
            event.preventDefault();
            
            // Step 2: Clear any previous error messages
            clearAllFieldErrors();

            // Step 3: Get the form data that user entered
            const formData = new FormData(form);
            const uname = (formData.get('username') || '').toString().trim();  // Get username, remove spaces
            const pword = (formData.get('password') || '').toString().trim();  // Get password, remove spaces

            // Step 4: Check if fields are empty (client-side validation)
            let hasClientError = false;
            if (!uname) {
                setFieldError('username', 'Username is empty.');
                hasClientError = true;
            }
            if (!pword) {
                setFieldError('password', 'Password is empty.');
                hasClientError = true;
            }

            // IMPORTANT: Even if fields are empty, we still send to server
            // This is because the server needs to count failed login attempts for security
            if (hasClientError) {
                // Don't return here - let server handle the attempt counting
            }

            // Step 5: Send login data to server for authentication
            try {
                // Make an HTTP request to our login PHP script
                const response = await fetch("../db/db_login.php", {  // Send to login processing file
                    method: "POST",                                   // Use POST for security (data not in URL)
                    body: formData                                    // Send username and password data
                });

                // Step 6: Check if the server responded successfully
                if (!response.ok) {                                   // If HTTP status is not 200-299
                    const text = await response.text();              // Get error details from server
                    throw new Error("HTTP " + response.status + " " + response.statusText + " - " + text.slice(0, 120));
                }

                // Step 7: Parse the server's JSON response
                const result = await response.json();                // Convert JSON string to JavaScript object

                // Step 8: Check if server wants us to show "Forgot Password" link
                // This happens after multiple failed login attempts
                if (result.show_reset) {
                    ensureForgotVisible();
                }

                // Error response
                if (result.status === "error") {
                    if (Array.isArray(result.messages)) {
                        let mapped = false;
                        for (let i = 0; i < result.messages.length; i++) {
                            const msg = String(result.messages[i] || '');
                            if (/user\s*name|username/i.test(msg)) {
                                setFieldError('username', msg);
                                mapped = true;
                            }
                            if (/pass\s*word|password/i.test(msg)) {
                                setFieldError('password', msg);
                                mapped = true;
                            }
                        }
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

                // Locked response
                if (result.status === "locked") {
                    handleLockout(result.remaining);
                    return; // Important: Stop execution here
                }

                // Success response
                if (result.status === "success") {
                    clearFormInputs();
                    try { sessionStorage.removeItem('forgot_visible'); } catch (e) { }
                    window.location.replace("../pages/home.php");
                }
            } catch (error) {
                alert("Error: " + error.message);
            }
        });
    }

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

    window.addEventListener('pageshow', function (e) {
        if (e.persisted) window.location.reload(true);
    });
    checkLockoutStatus();
    restoreFormInputs();
    // Restore saved field errors if present (e.g., after refresh during lock)
    try {
        const eUser = sessionStorage.getItem('err_username');
        const ePass = sessionStorage.getItem('err_password');
        if (eUser) setFieldError('username', eUser);
        if (ePass) setFieldError('password', ePass);
    } catch (e) { }

    (function ensureForgotFromSession() {
        try {
            const shouldShow = sessionStorage.getItem('forgot_visible') === '1';
            if (shouldShow) {
                const forgotContainer = document.getElementById('forgot-container');
                if (forgotContainer) forgotContainer.style.display = 'flex';
            }
        } catch (e) { }
    })();

    const usernameInput = document.getElementById('username');
    const passwordInput = document.getElementById('password');
    if (usernameInput) {
        usernameInput.addEventListener('input', saveFormInputs);
    }
    if (passwordInput) {
        passwordInput.addEventListener('input', saveFormInputs);
    }

    function activateStrongBackTrap() {
        history.replaceState(null, '', window.location.href);
        window.onpopstate = function () {
            history.pushState(null, '', window.location.href);
            window.location.replace('../pages/login.php');
        };
    }

    async function checkLockoutStatus() {
        try {
            const response = await fetch('../db/db_login.php?check_lockout=1');
            const result = await response.json();

            if (result.status === 'locked') {
                const lockMsg = document.getElementById('lock-message');
                const loginBtn = document.querySelector('#form-log button[type="submit"]');
                const usernameInput = document.getElementById('username');
                const passwordInput = document.getElementById('password');
                const eye_Icon = document.getElementById('togglePassword');
                const overlay = document.getElementById('lock-overlay');

                try { saveFormInputs(); } catch (e) { }

                if (loginBtn) loginBtn.disabled = true;
                if (usernameInput) usernameInput.disabled = true;
                if (eye_Icon) eye_Icon.disabled = true;
                if (passwordInput) passwordInput.disabled = true;

                if (overlay) {
                    overlay.style.display = 'block';
                    overlay.style.background = 'rgba(255,255,255,0.5)';
                    overlay.style.pointerEvents = 'auto';
                }
                try { sessionStorage.setItem('login_locked', '1'); } catch (e) { }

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

                if (lockMsg) {
                    lockMsg.classList.add('visible');
                    lockMsg.textContent = 'Account locked. Try again in ' + formatMMSS(result.remaining) + '.';
                }

                // Show forgot password if server says so
                if (result.show_reset) {
                    ensureForgotVisible();
                }

                activateStrongBackTrap();
                startCountdown(result.remaining);
            } else if (result.show_reset) {
                // Not locked but show forgot password
                ensureForgotVisible();
            }
        } catch (error) {
            console.error('Error checking lockout status:', error);
        }
    }

    // ==========================================
    // TIME FORMATTING UTILITY
    // ==========================================
    function formatMMSS(totalSeconds) {
        const sec = Math.max(0, Math.floor(totalSeconds || 0));
        const m = Math.floor(sec / 60);
        const s = sec % 60;
        const mm = String(m).padStart(2, '0');
        const ss = String(s).padStart(2, '0');
        return mm + ':' + ss;
    }

    // Consolidated lockout handling functions
    function lockoutElements(remaining) {
        const elements = {
            lockMsg: document.getElementById('lock-message'),
            loginBtn: document.querySelector('#form-log button[type="submit"]'),
            usernameInput: document.getElementById('username'),
            passwordInput: document.getElementById('password'),
            eyeIcon: document.getElementById('togglePassword'),
            overlay: document.getElementById('lock-overlay')
        };

        // Save form inputs and disable elements
        try { saveFormInputs(); } catch (e) { }
        
        Object.entries(elements).forEach(([key, el]) => {
            if (!el) return;
            if (key === 'lockMsg') {
                el.classList.add('visible');
                el.textContent = 'Account locked. Try again in ' + formatMMSS(remaining) + '.';
            } else if (key === 'overlay') {
                el.style.display = 'block';
                el.style.background = 'rgba(255,255,255,0.5)';
                el.style.pointerEvents = 'auto';
            } else {
                el.disabled = true;
                if (key.includes('Input')) {
                    try { el.blur(); } catch (e) { }
                    el.style.caretColor = 'transparent';
                    el.style.cursor = 'not-allowed';
                    el.setAttribute('tabindex', '-1');
                }
            }
        });

        try { sessionStorage.setItem('login_locked', '1'); } catch (e) { }
        activateStrongBackTrap();
        ensureForgotVisible();

        return elements;
    }

    function unlockElements(elements) {
        Object.entries(elements).forEach(([key, el]) => {
            if (!el) return;
            if (key === 'lockMsg') {
                el.classList.remove('visible');
                el.textContent = '';
            } else if (key === 'overlay') {
                el.style.display = 'none';
                el.style.pointerEvents = 'none';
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

        try {
            sessionStorage.removeItem('login_locked');
            sessionStorage.removeItem('err_username');
            sessionStorage.removeItem('err_password');
        } catch (e) { }
    }

    function startCountdown(remaining) {
        const elements = lockoutElements(remaining);
        
        const interval = setInterval(() => {
            remaining--;
            if (elements.lockMsg && remaining > 0) {
                elements.lockMsg.textContent = 'Account locked. Try again in ' + formatMMSS(remaining) + '.';
            }
            if (remaining <= 0) {
                clearInterval(interval);
                unlockElements(elements);
            }
        }, 1000);
    }

    function handleLockout(remaining) {
        startCountdown(remaining);
    }
});

function saveFormInputs() {
    const usernameInput = document.getElementById('username');
    const passwordInput = document.getElementById('password');

    if (usernameInput) {
        if (usernameInput.value.trim() !== '') {
            sessionStorage.setItem('login_username', usernameInput.value);
        } else {
            sessionStorage.removeItem('login_username');
        }
    }
    if (passwordInput) {
        if (passwordInput.value.trim() !== '') {
            sessionStorage.setItem('login_password', passwordInput.value);
        } else {
            sessionStorage.removeItem('login_password');
        }
    }
}

function restoreFormInputs() {
    const usernameInput = document.getElementById('username');
    const passwordInput = document.getElementById('password');

    if (usernameInput) {
        const savedUsername = sessionStorage.getItem('login_username');
        if (savedUsername) {
            usernameInput.value = savedUsername;
        }
    }

    if (passwordInput) {
        const savedPassword = sessionStorage.getItem('login_password');
        if (savedPassword) {
            passwordInput.value = savedPassword;
        }
    }
}

function clearFormInputs() {
    const usernameInput = document.getElementById('username');
    const passwordInput = document.getElementById('password');

    if (usernameInput) {
        usernameInput.value = '';
        sessionStorage.removeItem('login_username');
    }

    if (passwordInput) {
        passwordInput.value = '';
        sessionStorage.removeItem('login_password');
    }
}