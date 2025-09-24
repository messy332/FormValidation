document.addEventListener("DOMContentLoaded", () => {
    // Toggle Password Visibility
    const password_field = document.getElementById("password");
    const toggle_password = document.getElementById("togglePassword");

    if (password_field && toggle_password) {
        toggle_password.addEventListener("click", () => {
            if (password_field.type === "password") {
                password_field.type = "text"; // Show password
                toggle_password.textContent = "Hide";
            } else {
                password_field.type = "password"; // Hide password
                toggle_password.textContent = "Show";
            }
        });
    }

    // Slideshow with Messages
    let images = [
        "../../images/bg/image_next_right.jpg",
        "../../images/bg/gym_girl.png",
        "../../images/bg/image_next_left.jpg",
        "../../images/bg/image_girl.jpg"
    ];

    let messages = [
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
        i++;
        if (i >= images.length) {
            i = 0; // reset to first image
        }
        showSlide(i);
    }

    if (img_id && msg_id) {
        setInterval(nextImage, 3000); // auto slide
    }

    // Left arrow
    const leftArrow = document.getElementById("imgs-left");
    if (leftArrow) {
        leftArrow.addEventListener("click", () => {
            i--;
            if (i < 0) {
                i = images.length - 1; // go to last image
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
    const form = document.getElementById("form-log");

    if (form) {
        form.addEventListener("submit", async (event) => {
            event.preventDefault();
            const formData = new FormData(form);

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

                // Error response
                if (result.status === "error") {
                    alert(result.message);

                    if (result.show_reset) {
                        document.getElementById("forgot-container").style.display = "flex";
                    }
                }

                // Locked response
                if (result.status === "locked") {
                    handleLockout(result.remaining);
                }

                // Success response
                if (result.status === "success") {
                    // Clear saved form inputs on successful login
                    clearFormInputs();
                    alert(result.message);
                    window.location.href = "../pages/home.php";
                }
            } catch (error) {
                alert("Error: " + error.message);
            }
        });
    }

    // Mark that user came from a link
    sessionStorage.setItem('cameFromLink', 'true');

    // Detect page show (e.g. browser back/forward or bfcache restore)
    window.addEventListener('pageshow', function (event) {
        if (event.persisted || (window.performance && window.performance.navigation.type === 2)) {
            window.location.reload();
        }
    });

    // Prevent going back if not from a link
    const cameFromLink = sessionStorage.getItem('cameFromLink');
    if (!cameFromLink) {
        // Push dummy states
        for (let i = 0; i < 10; i++) {
            history.pushState(null, '', window.location.href);
        }

        // Trap back button
        window.addEventListener('popstate', function () {
            history.pushState(null, '', window.location.href);
        });
    }

    // Optional: clear after landing
    sessionStorage.removeItem('cameFromLink');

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

    // Check lockout status on page load
    async function checkLockoutStatus() {
        try {
            const response = await fetch('../db/check_lockout.php');
            const result = await response.json();
            
            if (result.status === 'locked') {
                // Show lockout UI
                const lockMsg = document.getElementById('lock-message');
                const loginBtn = document.getElementById('submit');
                const usernameInput = document.getElementById('username');
                const passwordInput = document.getElementById('password');
                const registerLink = document.getElementById('register_link');
                const homeLink = document.getElementById('home_link');
                const logoutLink = document.getElementById('logout_link');
                
                // Disable form elements
                if (loginBtn) loginBtn.disabled = true;
                if (usernameInput) usernameInput.disabled = true;
                if (passwordInput) passwordInput.disabled = true;
                if (registerLink) registerLink.style.pointerEvents = 'none';
                if (homeLink) homeLink.style.pointerEvents = 'none';
                if (logoutLink) logoutLink.style.pointerEvents = 'none';
                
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
        const loginBtn = document.getElementById('submit');
        const usernameInput = document.getElementById('username');
        const passwordInput = document.getElementById('password');
        const registerLink = document.getElementById('register_link');
        const homeLink = document.getElementById('home_link');
        const logoutLink = document.getElementById('logout_link');
        
        const interval = setInterval(() => {
            remaining--;
            if (remaining <= 0) {
                clearInterval(interval);
                
                // Re-enable form elements
                if (loginBtn) loginBtn.disabled = false;
                if (usernameInput) usernameInput.disabled = false;
                if (passwordInput) passwordInput.disabled = false;
                if (registerLink) registerLink.style.pointerEvents = 'auto';
                if (homeLink) homeLink.style.pointerEvents = 'auto';
                if (logoutLink) logoutLink.style.pointerEvents = 'auto';
                if (lockMsg) {
                    lockMsg.style.display = 'none';
                    lockMsg.textContent = '';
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

    // Function to handle lockout state
    function handleLockout(remaining) {
        const RegisterLink = document.getElementById("register_link");
        const HomeLink = document.getElementById("home_link");
        const LogoutLink = document.getElementById("logout_link");
        const lockMsg = document.getElementById("lock-message");
        const loginBtn = document.getElementById("submit");
        const UsernameInput = document.getElementById("username");
        const PasswordInput = document.getElementById("password");

        // Disable fields + buttons
        if (RegisterLink) RegisterLink.style.pointerEvents = "none";
        if (HomeLink) HomeLink.style.pointerEvents = "none";
        if (LogoutLink) LogoutLink.style.pointerEvents = "none";
        if (loginBtn) loginBtn.disabled = true;
        if (UsernameInput) UsernameInput.disabled = true;
        if (PasswordInput) PasswordInput.disabled = true;

        if (lockMsg) {
            lockMsg.style.display = "block";
            lockMsg.textContent = `Access denied for ${remaining} seconds.`;
        }

        const interval = setInterval(() => {
            remaining--;
            if (remaining <= 0) {
                clearInterval(interval);

                if (loginBtn) loginBtn.disabled = false;
                if (UsernameInput) UsernameInput.disabled = false;
                if (PasswordInput) PasswordInput.disabled = false;
                if (HomeLink) HomeLink.style.pointerEvents = "auto";
                if (LogoutLink) LogoutLink.style.pointerEvents = "auto";
                if (RegisterLink) RegisterLink.style.pointerEvents = "auto";
                if (lockMsg) {
                    lockMsg.style.display = "none";
                    lockMsg.textContent = "";
                }
            } else {
                if (lockMsg) {
                    lockMsg.textContent = `Access denied for ${remaining} seconds.`;
                }
            }
        }, 1000);
    }

});
