document.addEventListener("DOMContentLoaded", () => {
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
                window.location.href = "../pages/login.php";
            }
        } catch (error) {
            alert("Error: " + error.message);
        }
    });
});
