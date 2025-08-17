const passwordField = document.getElementById("password");
const togglePassword = document.getElementById("togglePassword");

togglePassword.addEventListener("click", () => {
    if (passwordField.type === "password") {
        passwordField.type = "text";
        togglePassword.textContent = "Hide";
    } else {
        passwordField.type = "password";
        togglePassword.textContent = "Show";
    }
});
