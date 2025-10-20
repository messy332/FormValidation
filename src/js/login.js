// Eye Password Visibility
document.addEventListener("DOMContentLoaded", () => {
    const password_field = document.getElementById("password");
    const toggle_password = document.getElementById("togglePassword");
    const eyeIcon = document.querySelector('#togglePassword img');

    if (password_field && toggle_password && eyeIcon) {
        toggle_password.addEventListener("click", () => {
            if (password_field.type === "password") {
                password_field.type = "text"; // Show password
                eyeIcon.src = "../../images/icons/eye.png";
            } else {
                password_field.type = "password"; // Hide password
                eyeIcon.src = "../../images/icons/eye-slash.png";
            }
        });
    }

    // Slide show
    const images = [
        "../../images/bg/image_next_left.jpg",
        "../../images/bg/image_girl.jpg",
        "../../images/bg/gym_girl.png",
        "../../images/bg/image_next_right.jpg",
        "../../images/bg/image_right.jpg",
    ];
    const messages = [
        "Boosts energy and stamina",
        "Improves overall health and immunity",
        "Strengthens mind and body",
        "Helps achieve your fitness goals"
    ];
    let i = 0;
    const img_id = document.getElementById("imgs-border");
    const msg_id = document.getElementById("image-message");
    function showSlide(index) {
        img_id.src = images[index];
        msg_id.innerHTML = `<img class="invert absolute w-6 h-6 animate-bounce shadow-lg" 
            src="../../images/icons/arrow-right-stroke.png" alt=""> ${messages[index]}`;
    }
    function nextImage() {
        i += 1;
        if (i >= images.length) {
            i = 0;
        }
        showSlide(i);
    }
    if (img_id) {
        setInterval(nextImage, 3000);
    }
    // Left arrow
    const leftArrow = document.getElementById("imgs-left");
    if (leftArrow) {
        leftArrow.addEventListener("click", () => {
            i -= 1;
            if (i < 0) {
                i = images.length - 1;
            }
            showSlide(i);
        });
    }
    // Right arrow
    const rightArrow = document.getElementById("imgs-right");
    if (rightArrow) {
        rightArrow.addEventListener("click", nextImage);
    }

    // Login Form Handling
    // Error counter (persists via sessionStorage)
    function getErrCount() { return parseInt(sessionStorage.getItem('login_err_count') || '0', 10) || 0; }
    function setErrCount(n) { sessionStorage.setItem('login_err_count', String(n)); }
    function incErrCount() { setErrCount(getErrCount() + 1); }
    function resetErrCount() { setErrCount(0); }
    function ensureForgotVisible() {
        const forgotContainer = document.getElementById('forgot-container');
        if (forgotContainer) forgotContainer.style.display = 'flex';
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
    function clearAllFieldErrors() { clearFieldError('username'); clearFieldError('password'); }

    const form = document.getElementById("form-log");
    if (form) {
        form.addEventListener("submit", async (event) => {
            event.preventDefault();
            clearAllFieldErrors();
            const formData = new FormData(form);
            const uname = (formData.get('username') || '').toString().trim();
            const pword = (formData.get('password') || '').toString().trim();
            let hasClientError = false;
            if (!uname) { setFieldError('username', 'Username is empty.'); hasClientError = true; }
            if (!pword) { setFieldError('password', 'Password is empty.'); hasClientError = true; }
            if (hasClientError) {
                incErrCount();
                if (getErrCount() >= 2) ensureForgotVisible();
                return;
            }
            try {
                const response = await fetch("../db/db_login.php", {
                    method: "POST",
                    body: formData
                });
                if (!response.ok) {
                    const text = await response.text();
                    throw new Error("HTTP " + response.status + " " + response.statusText + " - " + text.slice(0, 120));
                }
                const result = await response.json();
                // Error response -> inline beneath fields
                if (result.status === "error" && Array.isArray(result.messages)) {
                    let mapped = false;
                    for (let i = 0; i < result.messages.length; i++) {
                        const msg = String(result.messages[i] || '');
                        if (/user\s*name|username/i.test(msg)) { setFieldError('username', msg); mapped = true; }
                        if (/pass\s*word|password/i.test(msg)) { setFieldError('password', msg); mapped = true; }
                    }
                    if (!mapped) {
                        // Generic case: show both
                        setFieldError('username', 'Username is invalid.');
                        setFieldError('password', 'Password is invalid.');
                    }
                    incErrCount();
                    if (result.show_reset || getErrCount() >= 2) ensureForgotVisible();
                    return; // Stop here for multiple errors
                } else if (result.status === "error") {
                    const msg = String(result.message || 'Invalid username or password');
                    const mentionsUser = /user\s*name|username/i.test(msg);
                    const mentionsPass = /pass\s*word|password/i.test(msg);
                    if (mentionsUser) setFieldError('username', msg);
                    if (mentionsPass) setFieldError('password', msg);
                    if (!mentionsUser && !mentionsPass) {
                        // Generic: mark both
                        setFieldError('username', 'Username is invalid.');
                        setFieldError('password', 'Password is invalid.');
                    }
                    incErrCount();
                    if (result.show_reset || getErrCount() >= 2) ensureForgotVisible();
                    return; // Stop here for single error
                }

                // Locked response
                if (result.status === "locked") {
                    handleLockout(result.remaining);
                }
                // Success response
                if (result.status === "success") {
                    // Clear saved form inputs on successful login
                    clearFormInputs();
                    resetErrCount();
                    alert(result.message);
                    window.location.replace("../pages/home.php");
                }
            } catch (error) {
                alert("Error: " + error.message);
            }
        });
    }
    // Enhanced Browser History Management - Prevent Back Navigation
    function preventBackNavigation() {
        // Clear any existing history state
        history.replaceState(null, '', window.location.href);
        // Push multiple dummy states to prevent back navigation
        for (let i = 0; i < 10; i++) {
            history.pushState(null, '', window.location.href);
        }
        // Listen for popstate events (back/forward button clicks)
        window.addEventListener('popstate', function (event) {
            // Prevent going back by pushing the current state again
            history.pushState(null, '', window.location.href);
            // Optional: Show a message to the user
            // alert('Navigation back is not allowed from this page.');
        });
        // Prevent page navigation using keyboard shortcuts
        document.addEventListener('keydown', function (event) {
            // Prevent Alt+Left Arrow (back)
            if (event.altKey && event.keyCode === 37) {
                event.preventDefault();
                event.stopPropagation();
                return false;
            }
            // Prevent Alt+Right Arrow (forward)
            if (event.altKey && event.keyCode === 39) {
                event.preventDefault();
                event.stopPropagation();
                return false;
            }
            // Prevent Backspace key navigation (when not in input fields)
            if (event.keyCode === 8 && !['INPUT', 'TEXTAREA'].includes(event.target.tagName)) {
                event.preventDefault();
                event.stopPropagation();
                return false;
            }
        });
    }
    // Detect page show events (back/forward navigation or page cache restore)
    window.addEventListener('pageshow', function (event) {
        if (event.persisted || (window.performance && window.performance.navigation.type === 2)) {
            // Page was loaded from cache or via back/forward button
            window.location.reload(true); // Force reload
        }
    });
    // Detect beforeunload to handle browser refresh/close
    window.addEventListener('beforeunload', function (event) {
        // Clear any session storage that might interfere
        sessionStorage.removeItem('cameFromLink');
    });
    // Initialize back navigation prevention
    preventBackNavigation();
    // Check lockout status on page load
    checkLockoutStatus();
    // Restore form inputs from sessionStorage
    restoreFormInputs();
    // Add event listeners to save form inputs as user types
    const usernameInput = document.getElementById('username');
    const passwordInput = document.getElementById('password');
    if (usernameInput) {
        usernameInput.addEventListener('input', saveFormInputs);
    }
    if (passwordInput) {
        passwordInput.addEventListener('input', saveFormInputs);
    }

    // Utility: Strong back-button trap used during lockout
    function activateStrongBackTrap() {
        try {
            history.replaceState(null, '', window.location.href);
            history.pushState(null, '', window.location.href);
        } catch (e) { }

        function lockPopHandler() {
            try {
                history.pushState(null, '', window.location.href);
                // Forcefully stay on login page without adding to history
                window.location.replace('../pages/login.php');
            } catch (e) { }
        }
        // Assign and also listen to ensure widest coverage
        window.onpopstate = lockPopHandler;
        window.addEventListener('popstate', lockPopHandler);
    }

    // Check lockout status on page load
    async function checkLockoutStatus() {
        try {
            const response = await fetch('../db/check_lockout.php');
            const result = await response.json();

            if (result.status === 'locked') {
                // Show lockout UI
                const lockMsg = document.getElementById('lock-message');
                const loginBtn = document.querySelector('#form-log button[type="submit"]');
                const usernameInput = document.getElementById('username');
                const passwordInput = document.getElementById('password');
                const eye_Icon = document.getElementById('togglePassword');
                const overlay = document.getElementById('lock-overlay');
                // Persist current values so they survive reload during lockout
                try { saveFormInputs(); } catch (e) { }

                // Disable form elements
                if (loginBtn) loginBtn.disabled = true;
                if (usernameInput) usernameInput.disabled = true;
                if (eye_Icon) eye_Icon.disabled = true;
                if (passwordInput) passwordInput.disabled = true;
                // Rely on overlay to block clicks site-wide
                if (overlay) {
                    overlay.style.display = 'block';
                    overlay.style.background = 'rgba(255,255,255,0.5)';
                    overlay.style.pointerEvents = 'auto';
                }
                // Hide caret and show not-allowed cursor during lockout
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

                // Show lockout message and start countdown
                if (lockMsg) {
                    lockMsg.style.display = 'block';
                    lockMsg.textContent = `Access denied for ${result.remaining} seconds.`;
                }

                // Show forgot password link if attempts >= 2 (even when locked)
                if (result.show_reset) {
                    const forgotContainer = document.getElementById('forgot-container');
                    if (forgotContainer) {
                        forgotContainer.style.display = 'flex';
                    }
                }

                // Activate strong back trap during lockout window
                activateStrongBackTrap();

                // Start countdown timer
                startCountdown(result.remaining);
            } else if (result.show_reset) {
                // Show forgot password link if attempts >= 2
                const forgotContainer = document.getElementById('forgot-container');
                if (forgotContainer) {
                    forgotContainer.style.display = 'flex';
                }
            }
        } catch (error) {
            console.error('Error checking lockout status:', error);
        }
    }

    // Function to start countdown timer
    function startCountdown(remaining) {
        const lockMsg = document.getElementById('lock-message');
        const loginBtn = document.querySelector('#form-log button[type="submit"]');
        const usernameInput = document.getElementById('username');
        const passwordInput = document.getElementById('password');
        const eye_Icon = document.getElementById('togglePassword');
        const overlay = document.getElementById('lock-overlay');

        const interval = setInterval(() => {
            remaining--;
            if (remaining <= 0) {
                clearInterval(interval);

                // Re-enable form elements
                if (usernameInput) {
                    usernameInput.disabled = false;
                    // restore caret and cursor after lockout
                    usernameInput.style.caretColor = '';
                    usernameInput.style.cursor = 'text';
                    usernameInput.removeAttribute('tabindex');
                }
                if (passwordInput) {
                    passwordInput.disabled = false;
                    // restore caret and cursor after lockout
                    passwordInput.style.caretColor = '';
                    passwordInput.style.cursor = 'text';
                    passwordInput.removeAttribute('tabindex');
                }
                if (eye_Icon) {
                    eye_Icon.disabled = false;
                    try { eye_Icon.removeAttribute('disabled'); } catch (e) { }
                }
                if (loginBtn) {
                    loginBtn.disabled = false;
                    try { loginBtn.removeAttribute('disabled'); } catch (e) { }
                    try { loginBtn.style.pointerEvents = 'auto'; } catch (e) { }
                }
                // Overlay is removed; interaction restored globally
                if (lockMsg) {
                    lockMsg.style.display = "none";
                    lockMsg.textContent = "";
                }
                if (overlay) {
                    overlay.style.display = 'none';
                    overlay.style.pointerEvents = 'none';
                }
            } else {
                if (lockMsg) {
                    lockMsg.textContent = `Access denied for ${remaining} seconds.`;
                }
            }
        }, 1000);
    }

    // Function to save form inputs to sessionStorage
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

    // Function to restore form inputs from sessionStorage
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

    // Function to clear saved form inputs
    function clearFormInputs() {
        sessionStorage.removeItem('login_username');
        sessionStorage.removeItem('login_password');
    }

    // Function to handle lockout state (explicit trigger path)
    function handleLockout(remaining) {
        const eye_Icon = document.getElementById('togglePassword');
        const lockMsg = document.getElementById('lock-message');
        const loginBtn = document.querySelector('#form-log button[type="submit"]');
        const UsernameInput = document.getElementById('username');
        const PasswordInput = document.getElementById('password');
        const overlay = document.getElementById('lock-overlay');

        // Persist current values so they survive reload during lockout
        try { saveFormInputs(); } catch (e) { }

        // Disable fields + buttons
        // Rely on overlay to block clicks site-wide
        if (eye_Icon) eye_Icon.disabled = true;
        if (loginBtn) loginBtn.disabled = true;
        if (UsernameInput) UsernameInput.disabled = true;
        if (PasswordInput) PasswordInput.disabled = true;
        if (overlay) {
            overlay.style.display = 'block';
            overlay.style.background = 'rgba(255,255,255,0.5)';
            overlay.style.pointerEvents = 'auto';
        }

        // Hide caret, remove focus, and set not-allowed cursor while locked
        if (UsernameInput) {
            try { UsernameInput.blur(); } catch (e) { }
            UsernameInput.style.caretColor = 'transparent';
            UsernameInput.style.cursor = 'not-allowed';
            UsernameInput.setAttribute('tabindex', '-1');
        }
        if (PasswordInput) {
            try { PasswordInput.blur(); } catch (e) { }
            PasswordInput.style.caretColor = 'transparent';
            PasswordInput.style.cursor = 'not-allowed';
            PasswordInput.setAttribute('tabindex', '-1');
        }

        // Extra strong back trap during countdown
        activateStrongBackTrap();

        if (lockMsg) {
            lockMsg.style.display = 'block';
            lockMsg.textContent = `Access denied for ${remaining} seconds.`;
        }

        const interval = setInterval(() => {
            remaining--;
            if (remaining <= 0) {
                clearInterval(interval);

                if (loginBtn) loginBtn.disabled = false;
                if (eye_Icon) eye_Icon.disabled = false;
                if (UsernameInput) {
                    UsernameInput.disabled = false;
                    UsernameInput.style.caretColor = '';
                    UsernameInput.style.cursor = 'text';
                    UsernameInput.removeAttribute('tabindex');
                }
                if (PasswordInput) {
                    PasswordInput.disabled = false;
                    PasswordInput.style.caretColor = '';
                    PasswordInput.style.cursor = 'text';
                    PasswordInput.removeAttribute('tabindex');
                }
                // Overlay is removed; interaction restored globally
                if (lockMsg) {
                    lockMsg.style.display = 'none';
                    lockMsg.textContent = '';
                }
                if (overlay) {
                    overlay.style.display = 'none';
                    overlay.style.pointerEvents = 'none';
                }
            } else {
                if (lockMsg) {
                    lockMsg.textContent = `Access denied for ${remaining} seconds.`;
                }
            }
        }, 1000);
    }

});
