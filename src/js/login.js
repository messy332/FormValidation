const password_field = document.getElementById("password");
const toggle_password = document.getElementById("togglePassword");

// TogglePassword visibility when button is clicked
toggle_password.addEventListener("click", () => {
    if (password_field.type === "password") {
        password_field.type = "text"; // Show password
        toggle_password.textContent = "Hide"; // Change the button
    } else {
        password_field.type = "password"; // Hide password
        toggle_password.textContent = "Show"; // Change the button
    }
});
