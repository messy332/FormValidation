// First password field (New Password)
const togglePassword = document.getElementById("togglePassword");
const passwordField = document.getElementById("auth1");
const eyeIcon = document.getElementById("eyeIcon");

// Second password field (Confirm Password)
const togglePassword1 = document.getElementById("togglePassword1");
const passwordField1 = document.getElementById("auth2");
const eyeIcon1 = document.getElementById("eyeIcon1");

// Toggle for first field
togglePassword.addEventListener("click", function () {
    const isHidden = passwordField.type === "password";
    passwordField.type = isHidden ? "text" : "password";
    eyeIcon.src = isHidden
        ? "../../images/icons/eye.png"
        : "../../images/icons/eye-slash.png";
});

// Toggle for second field
togglePassword1.addEventListener("click", function () {
    const isHidden = passwordField1.type === "password";
    passwordField1.type = isHidden ? "text" : "password";
    eyeIcon1.src = isHidden
        ? "../../images/icons/eye.png"
        : "../../images/icons/eye-slash.png";
});
