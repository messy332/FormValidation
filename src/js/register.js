// Early back button trap: run ASAP to avoid navigating back
(function () {
    try {
        history.replaceState(null, '', window.location.href);
        history.pushState(null, '', window.location.href);
        window.addEventListener('popstate', function () {
            history.pushState(null, '', window.location.href);
        });
    } catch (e) { /* ignore */ }
})();

document.addEventListener("DOMContentLoaded", () => {
    // Toggle Password Visibility
    const password_field = document.getElementById("password");
    const re_password_field = document.getElementById("re_password");

    // Note: The form has two toggle buttons with the same id="togglePassword".
    // Make them independent: first eye toggles #password, second eye toggles #re_password.
    const toggleButtons = document.querySelectorAll('#togglePassword');

    const bindToggle = (btn, input) => {
        if (!btn || !input) return;
        const icon = btn.querySelector('img');
        btn.addEventListener('click', () => {
            const show = input.type === 'password';
            input.type = show ? 'text' : 'password';
            if (icon) icon.src = show ? "../../images/icons/eye.png" : "../../images/icons/eye-slash.png";
        });
    };

    if (toggleButtons.length > 0) {
        bindToggle(toggleButtons[0], password_field);
        if (toggleButtons.length > 1) {
            bindToggle(toggleButtons[1], re_password_field);
        }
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

    function calculateAge() {
        const birthdateInput = document.getElementById('birthdate');
        const ageInput = document.getElementById('age');
        const birthdate = new Date(birthdateInput.value);
        const today = new Date();
        let age = today.getFullYear() - birthdate.getFullYear();
        const monthDiff = today.getMonth() - birthdate.getMonth();
        if (monthDiff < 0 || (monthDiff === 0 && today.getDate() < birthdate.getDate())) {
            age -= 1;
        }
        ageInput.value = age;
    }
    window.calculateAge = calculateAge;

    function passWord() {
        const password = document.getElementById("password").value.trim();
        if (!password) {
            alert('Please enter a password.');
            return;
        }
        // Weak: only letters (any length >= 2)
        const weak = /^(?!.*\s)[A-Za-z]+$/;
        // Medium: letters + numbers
        const medium = /^(?!.*\s)(?=.*[A-Za-z])(?=.*\d)[A-Za-z\d]+$/;
        // Strong: 8+ chars, must have upper, lower, digit, special char
        const strong = /^(?!.*\s)(?=.*[a-z])(?=.*[A-Z])(?=.*\d)(?=.*[!@#$%^&*(),.?":{}|<>]).{8,}$/;

        if (weak.test(password) || (password.length >= 1 && password.length <= 3)) {
            alert("Password is WEAK.");
            return false;
        } else if (medium.test(password) || (password.length >= 4 && password.length <= 7)) {
            alert("Password is MEDIUM.");
            return false;
        } else if (!strong.test(password)) {
            alert("Password is WEAK.");
        } else if (strong.test(password)) {
            alert("Password is STRONG.");
        } else {
            alert("Password is WEAK.");
        }
    }
    window.passWord = passWord;

    const form = document.getElementById("form-reg");
    if (!form) return;
    form.addEventListener("submit", async function (event) {
        event.preventDefault();
        const formData = new FormData(form);
        try {
            const response = await fetch("../db/db_register.php", {
                method: "POST",
                body: formData
            });

            if (!response.ok) {
                const text = await response.text();
                throw new Error("HTTP " + response.status + " " + response.statusText + " - " + text.slice(0, 120));
            }
            const result = await response.json();

            if (result.status === "error" && Array.isArray(result.messages)) {
                for (let i = 0; i < result.messages.length; i++) {
                    alert(result.messages[i]);
                }
                return; // Stop here for multiple errors
            } else if (result.status === "error") {
                alert(result.message);
                return; // Stop here for single error
            }
            if (result.status === "success") {
                alert(result.message);
                // Use replace to avoid keeping register in history
                window.location.replace("../pages/login.php");
            }

        } catch (error) {
            alert("Error: " + error.message);
        }
    });
});
