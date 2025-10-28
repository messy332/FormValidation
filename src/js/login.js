// Eye Password Visibility
document.addEventListener("DOMContentLoaded", () => {
    const password_field = document.getElementById("password");
    const toggle_password = document.getElementById("togglePassword");
    const eyeIcon = document.querySelector('#togglePassword img');

    if (password_field && toggle_password && eyeIcon) {
        toggle_password.addEventListener("click", () => {
            if (password_field.type === "password") {
                password_field.type = "text";
                eyeIcon.src = "../../images/icons/eye.png";
            } else {
                password_field.type = "password";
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

    // Login Form Handling - REMOVED CLIENT-SIDE ERROR COUNTER
    function ensureForgotVisible() {
        const forgotContainer = document.getElementById('forgot-container');
        if (forgotContainer) forgotContainer.style.display = 'flex';
        try { sessionStorage.setItem('forgot_visible', '1'); } catch (e) { }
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
        try {
            if (message) {
                sessionStorage.setItem('err_' + inputId, message);
            } else {
                sessionStorage.removeItem('err_' + inputId);
            }
        } catch (e) { }
    }

    function clearFieldError(inputId) {
        setFieldError(inputId, '');
        try { sessionStorage.removeItem('err_' + inputId); } catch (e) { }
    }

    function clearAllFieldErrors() {
        clearFieldError('username');
        clearFieldError('password');
    }

    const form = document.getElementById("form-log");
    if (form) {
        form.addEventListener("submit", async (event) => {
            event.preventDefault();
            clearAllFieldErrors();

            const formData = new FormData(form);
            const uname = (formData.get('username') || '').toString().trim();
            const pword = (formData.get('password') || '').toString().trim();

            // Client-side validation for empty fields
            let hasClientError = false;
            if (!uname) {
                setFieldError('username', 'Username is empty.');
                hasClientError = true;
            }
            if (!pword) {
                setFieldError('password', 'Password is empty.');
                hasClientError = true;
            }

            // IMPORTANT: Still send to server even if empty to count attempts
            if (hasClientError) {
                // Don't return - let server handle the attempt counting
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

                // Handle show_reset from server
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

    // Enhanced Browser History Management
    function preventBackNavigation() {
        history.replaceState(null, '', window.location.href);
        for (let i = 0; i < 10; i++) {
            history.pushState(null, '', window.location.href);
        }
        window.addEventListener('popstate', function (event) {
            history.pushState(null, '', window.location.href);
        });
        document.addEventListener('keydown', function (event) {
            if (event.altKey && event.keyCode === 37) {
                event.preventDefault();
                event.stopPropagation();
                return false;
            }
            if (event.altKey && event.keyCode === 39) {
                event.preventDefault();
                event.stopPropagation();
                return false;
            }
            if (event.keyCode === 8 && !['INPUT', 'TEXTAREA'].includes(event.target.tagName)) {
                event.preventDefault();
                event.stopPropagation();
                return false;
            }
        });
    }

    window.addEventListener('pageshow', function (event) {
        if (event.persisted || (window.performance && window.performance.navigation.type === 2)) {
            window.location.reload(true);
        }
    });

    window.addEventListener('beforeunload', function (event) {
        sessionStorage.removeItem('cameFromLink');
        // Keep inputs and error messages in sessionStorage so they persist across refresh
    });

    preventBackNavigation();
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
        try {
            history.replaceState(null, '', window.location.href);
            history.pushState(null, '', window.location.href);
        } catch (e) { }

        function lockPopHandler() {
            try {
                history.pushState(null, '', window.location.href);
                window.location.replace('../pages/login.php');
            } catch (e) { }
        }
        window.onpopstate = lockPopHandler;
        window.addEventListener('popstate', lockPopHandler);
    }

    async function checkLockoutStatus() {
        try {
            const response = await fetch('../db/check_lockout.php');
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

    // Formats seconds to MM:SS string, clamping negatives to 0
    function formatMMSS(totalSeconds) {
        const sec = Math.max(0, Math.floor(totalSeconds || 0));
        const m = Math.floor(sec / 60);
        const s = sec % 60;
        const mm = String(m).padStart(2, '0');
        const ss = String(s).padStart(2, '0');
        return mm + ':' + ss;
    }

    function startCountdown(remaining) {
        const lockMsg = document.getElementById('lock-message');
        const loginBtn = document.querySelector('#form-log button[type="submit"]');
        const usernameInput = document.getElementById('username');
        const passwordInput = document.getElementById('password');
        const eye_Icon = document.getElementById('togglePassword');
        const overlay = document.getElementById('lock-overlay');

        if (lockMsg) {
            lockMsg.classList.add('visible');
            lockMsg.textContent = 'Account locked. Try again in ' + formatMMSS(remaining) + '.';
        }

        const interval = setInterval(() => {
            remaining--;
            if (lockMsg && remaining > 0) {
                lockMsg.textContent = 'Account locked. Try again in ' + formatMMSS(remaining) + '.';
            }
            if (remaining <= 0) {
                clearInterval(interval);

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
                if (eye_Icon) {
                    eye_Icon.disabled = false;
                    try { eye_Icon.removeAttribute('disabled'); } catch (e) { }
                }
                if (loginBtn) {
                    loginBtn.disabled = false;
                    try { loginBtn.removeAttribute('disabled'); } catch (e) { }
                    try { loginBtn.style.pointerEvents = 'auto'; } catch (e) { }
                }
                if (lockMsg) {
                    lockMsg.classList.remove('visible');
                    lockMsg.textContent = "";
                }
                if (overlay) {
                    overlay.style.display = 'none';
                    overlay.style.pointerEvents = 'none';
                }
                try {
                    sessionStorage.removeItem('login_locked');
                    sessionStorage.removeItem('err_username');
                    sessionStorage.removeItem('err_password');
                } catch (e) { }
            }
        }, 1000);
    }

    function handleLockout(remaining) {
        const eye_Icon = document.getElementById('togglePassword');
        const lockMsg = document.getElementById('lock-message');
        const loginBtn = document.querySelector('#form-log button[type="submit"]');
        const UsernameInput = document.getElementById('username');
        const PasswordInput = document.getElementById('password');
        const overlay = document.getElementById('lock-overlay');

        try { saveFormInputs(); } catch (e) { }

        if (eye_Icon) eye_Icon.disabled = true;
        if (loginBtn) loginBtn.disabled = true;
        if (UsernameInput) UsernameInput.disabled = true;
        if (PasswordInput) PasswordInput.disabled = true;
        if (overlay) {
            overlay.style.display = 'block';
            overlay.style.background = 'rgba(255,255,255,0.5)';
            overlay.style.pointerEvents = 'auto';
        }
        try { sessionStorage.setItem('login_locked', '1'); } catch (e) { }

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

        activateStrongBackTrap();

        if (lockMsg) {
            lockMsg.classList.add('visible');
            lockMsg.textContent = 'Account locked. Try again in ' + formatMMSS(remaining) + '.';
        }

        ensureForgotVisible();

        const interval = setInterval(() => {
            remaining--;
            if (lockMsg && remaining > 0) {
                lockMsg.textContent = 'Account locked. Try again in ' + formatMMSS(remaining) + '.';
            }
            if (remaining <= 0) {
                clearInterval(interval);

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
                if (eye_Icon) {
                    eye_Icon.disabled = false;
                    try { eye_Icon.removeAttribute('disabled'); } catch (e) { }
                }
                if (loginBtn) {
                    loginBtn.disabled = false;
                    try { loginBtn.removeAttribute('disabled'); } catch (e) { }
                    try { loginBtn.style.pointerEvents = 'auto'; } catch (e) { }
                }
                if (lockMsg) {
                    lockMsg.classList.remove('visible');
                    lockMsg.textContent = '';
                }
                if (overlay) {
                    overlay.style.display = 'none';
                    overlay.style.pointerEvents = 'none';
                }
                try {
                    sessionStorage.removeItem('login_locked');
                    sessionStorage.removeItem('err_username');
                    sessionStorage.removeItem('err_password');
                } catch (e) { }
            }
        }, 1000);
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

function handleLockout(remaining) {
    const eye_Icon = document.getElementById('togglePassword');
    const lockMsg = document.getElementById('lock-message');
    const loginBtn = document.querySelector('#form-log button[type="submit"]');
    const UsernameInput = document.getElementById('username');
    const PasswordInput = document.getElementById('password');
    const overlay = document.getElementById('lock-overlay');

    try { saveFormInputs(); } catch (e) { }

    if (eye_Icon) eye_Icon.disabled = true;
    if (loginBtn) loginBtn.disabled = true;
    if (UsernameInput) UsernameInput.disabled = true;
    if (PasswordInput) PasswordInput.disabled = true;
    if (overlay) {
        overlay.style.display = 'block';
        overlay.style.background = 'rgba(255,255,255,0.5)';
        overlay.style.pointerEvents = 'auto';
    }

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

    activateStrongBackTrap();

    if (lockMsg) {
        lockMsg.style.display = 'block';
        lockMsg.textContent = 'Account locked. Try again in ' + formatMMSS(remaining) + '.';
    }

    ensureForgotVisible();

    const interval = setInterval(() => {
        remaining--;
        if (lockMsg && remaining > 0) {
            lockMsg.textContent = 'Account locked. Try again in ' + formatMMSS(remaining) + '.';
        }
        if (remaining <= 0) {
            clearInterval(interval);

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
            if (eye_Icon) {
                eye_Icon.disabled = false;
                try { eye_Icon.removeAttribute('disabled'); } catch (e) { }
            }
            if (loginBtn) {
                loginBtn.disabled = false;
                try { loginBtn.removeAttribute('disabled'); } catch (e) { }
                try { loginBtn.style.pointerEvents = 'auto'; } catch (e) { }
            }
            if (lockMsg) {
                lockMsg.classList.remove('visible');
                lockMsg.textContent = '';
            }
            if (overlay) {
                overlay.style.display = 'none';
                overlay.style.pointerEvents = 'none';
            }
        }
    }, 1000);
}