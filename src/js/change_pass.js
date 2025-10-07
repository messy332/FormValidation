// First password field (New Password)
const togglePassword = document.getElementById("togglePassword");
const passwordField = document.getElementById("password");
const eyeIcon = document.getElementById("eyeIcon");

// Second password field (Confirm Password)
const togglePassword1 = document.getElementById("togglePassword1");
const passwordField1 = document.getElementById("re-password");
const eyeIcon1 = document.getElementById("eyeIcon1");

// Toggle for first field
if (togglePassword && passwordField && eyeIcon) {
    togglePassword.addEventListener("click", function () {
        const isHidden = passwordField.type === "password";
        passwordField.type = isHidden ? "text" : "password";
        eyeIcon.src = isHidden
            ? "../../images/icons/eye.png"
            : "../../images/icons/eye-slash.png";
    });
}

// Toggle for second field
if (togglePassword1 && passwordField1 && eyeIcon1) {
    togglePassword1.addEventListener("click", function () {
        const isHidden = passwordField1.type === "password";
        passwordField1.type = isHidden ? "text" : "password";
        eyeIcon1.src = isHidden
            ? "../../images/icons/eye.png"
            : "../../images/icons/eye-slash.png";
    });
}

const form = document.getElementById("form-log");
if (form) {
    form.addEventListener("submit", async function (event) {
        event.preventDefault();
        const formData = new FormData(form);
        try {
            const response = await fetch("../db/db_change_pass.php", {
                method: "POST",
                body: formData
            });

            if (!response.ok) {
                const text = await response.text();
                throw new Error("HTTP " + response.status + " " + response.statusText + " - " + text.slice(0, 120));
            }
            const result = await response.json();

            if (result.status === "error" && Array.isArray(result.message)) {
                for (let i = 0; i < result.message.length; i++) {
                    alert(result.message[i]);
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
}
