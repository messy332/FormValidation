document.addEventListener("DOMContentLoaded", () => {
    const form = document.getElementById("form-reg");
    if (!form) return;

    const idInput = document.getElementById("id");
    const emailInput = document.getElementById("email");
    const usernameInput = document.getElementById("username");
    const passwordInput = document.getElementById("password");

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

            if (result.status === "error") {
                if (result.field === "id" && idInput) idInput.focus();
                if (result.field === "email" && emailInput) emailInput.focus();
                if (result.field === "username" && usernameInput) usernameInput.focus();
                if (result.field === "password" && passwordInput) passwordInput.focus();

                alert(result.message);
                return;
            }

            if (result.status === "success") {
                alert(result.message);
                window.location.href = "../pages/login.php";
            }
        } catch (error) {
            alert("Error: " + error.message);
        }
    });
});
