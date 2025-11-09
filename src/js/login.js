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
        // Update the image source to show the current slide
        img_id.src = images[index];
        // Update the message with an arrow icon and motivational text
        msg_id.innerHTML = `<img class="invert absolute w-6 h-6 animate-bounce shadow-lg" 
            src="../../images/icons/arrow-right-stroke.png" alt=""> ${messages[index]}`;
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
    if (form) {
        // Add event listener for form submission
        form.addEventListener("submit", async (event) => {
            // Prevent from submitting the form without passing the error validation
            event.preventDefault();
            // Clear any previous error messages
            clearAllFieldErrors();
            // Get the form data that user entered
            const formData = new FormData(form);
            const uname = (formData.get('username') || '').toString().trim();  // Get username, remove spaces
            const pword = (formData.get('password') || '').toString().trim();  // Get password, remove spaces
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
                // Make an HTTP request to our login PHP script
                const response = await fetch("../db/db_login.php", {  // Send to login processing file
                    method: "POST",                                   // Use POST for security (data not in URL)
                    body: formData                                    // Send username and password data
                });
                // Check if the server responded successfully
                if (!response.ok) {                                   // If HTTP status is not 200-299
                    const text = await response.text();              // Get error details from server
                    throw new Error("HTTP " + response.status + " " + response.statusText + " - " + text.slice(0, 120));
                }
                // Parse the server's JSON response
                const result = await response.json();                // Convert JSON string to JavaScript object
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
                // Locked response
                if (result.status === "locked") {
                    handleLockout(result.remaining);
                    return; // Important: Stop execution here
                }
                // Success response the user successfully login
                if (result.status === "success") {
                    // Form is clear when it is successfully login
                    clearFormInputs();
                    // Then restore or hide back the forgot password
                    try { sessionStorage.removeItem('forgot_visible'); } catch (e) { }
                    window.location.replace("../pages/home.php");
                }
            } catch (error) {
                alert("Error: " + error.message);
            }
        });
    }

    // This prevent from navigation back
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
    // Prevents users from navigating back; redirects to login page instead
    function activateStrongBackTrap() {
        // Prevent back/forward navigation - keep user on login.php
        history.replaceState({ locked: true }, '', window.location.href);
        
        window.onpopstate = function () {
            history.pushState({ locked: true }, '', window.location.href);
            // Don't allow any navigation away from login.php
            return false;
        };
        
        // Note: We don't block page refresh (F5) - only navigation to other pages
        // The immediate lockout check will restore the lockout state on refresh
        
        // Block all link clicks during lockout
        document.addEventListener('click', function(e) {
            const isLocked = sessionStorage.getItem('login_locked') === '1';
            if (isLocked) {
                const link = e.target.closest('a');
                if (link && link.href) {
                    e.preventDefault();
                    e.stopPropagation();
                    alert('Account is locked. Please wait for the timer to expire.');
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
                    lockMsg.textContent = 'Account locked. Try again in ' + formatMMSS(result.remaining) + '.';
                }
                // Show forgot password if there is 2 consecutive error
                if (result.show_reset) {
                    ensureForgotVisible();
                }
                activateStrongBackTrap();
                startCountdown(result.remaining); // Timer will start
            } else if (result.show_reset) {
                // Not locked but show forgot password
                ensureForgotVisible(); // Stay visible even the timer is done
            }
        } catch (error) { // Error handling
            console.error('Error checking lockout status:', error);
        }
    }

    // Converts into a readable minutes and seconds
    function formatMMSS(totalSeconds) {
        // if the second is not given used 0 instead
        // Insure the value is not negative
        const sec = Math.max(0, Math.floor(totalSeconds || 0));
        // This removes any decimal
        // Converts seconds to minutes
        const m = Math.floor(sec / 60);
        // Give the remaining seconds
        const s = sec % 60;
        // Convert minutes to string
        const mm = String(m).padStart(2, '0');
        const ss = String(s).padStart(2, '0');
        // This join the two value with colon
        return mm + ':' + ss;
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
                el.textContent = 'Account locked. Try again in ' + formatMMSS(remaining) + '.';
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
        activateStrongBackTrap(); //Prevent user from pressing the back button
        ensureForgotVisible(); // this insured that the forgot password link is visible
        return elements; // reuse the elements
    }

    function unlockElements(elements) {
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
        const elements = lockoutElements(remaining);
        const interval = setInterval(() => {
            // It decrease the time
            remaining--;
            // This update the message on the screen
            if (elements.lockMsg && remaining > 0) {
                elements.lockMsg.textContent = 'Account locked. Try again in ' + formatMMSS(remaining) + '.';
            }
            // If the timer stop it enable the web pages
            if (remaining <= 0) {
                clearInterval(interval);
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
            // save the username in the temporary variable and the key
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

// After the lockout time the page that is lock it will restore back to normal
function restoreFormInputs() {
    const usernameInput = document.getElementById('username');
    const passwordInput = document.getElementById('password');
    if (usernameInput) {
        // Read the data that is stored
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
        sessionStorage.removeItem('login_password');
    }
}