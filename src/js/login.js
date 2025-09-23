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

                // ]Locked response
                if (result.status === "locked") {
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

                    let remaining = result.remaining;
                    if (lockMsg) {
                        lockMsg.style.display = "block";
                        lockMsg.textContent = `Access denied for ${remaining} seconds.`;
                    }

                    let interval = setInterval(() => {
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

                // Success response
                if (result.status === "success") {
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

});
