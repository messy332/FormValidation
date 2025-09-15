form.addEventListener("submit", async function (event) {
    event.preventDefault();

    const form = document.getElementById("form-reg");
    const formData = new FormData(form);

    try {
        const response = await fetch("../db/db_register.php", {
            method: "POST",
            body: formData
        });

        const result = await response.json();

        if (result.status === "error") {
            alert(result.message);

            // Check Duplicate id, email, username and password
            if (result.field === "id") id.focus();
            if (result.field === "email") email.focus();
            if (result.field === "username") username.focus();
            if (result.field === "password") password.focus();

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
