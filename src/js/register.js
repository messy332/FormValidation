document.addEventListener("DOMContentLoaded", function() {
    function calculateAge() {
        const birthdateInput = document.getElementById('birthdate');
        const ageInput = document.getElementById('age');
        
        if (!birthdateInput || !ageInput) {
            console.log('Elements not found');
            return false;
        }
        
        if (!birthdateInput.value) {
            console.log('No birthdate selected');
            return false;
        }
        
        const birthdate = new Date(birthdateInput.value);
        const today = new Date();
        let age = today.getFullYear() - birthdate.getFullYear();
        const monthDiff = today.getMonth() - birthdate.getMonth();
        
        if (monthDiff < 0 || (monthDiff === 0 && today.getDate() < birthdate.getDate())) {
            age--;
        }
        
        ageInput.value = age;
        console.log('Age calculated:', age); // Debug log
        
        if (age < 18) {
            alert('You are underage and cannot proceed with the registration.');
            return false;
        } else {
            return true;
        }
    }
    
    window.calculateAge = calculateAge;
});

document.addEventListener("DOMContentLoaded", () => {
    const form = document.getElementById("form-reg");
    if (!form) return;

    const id = document.getElementById("id");
    const email = document.getElementById("email");
    const username = document.getElementById("username");
    const password = document.getElementById("password");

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
                alert(result.message);

                if (result.message === "id" && id) id.focus();
                if (result.message === "email" && email) email.focus();
                if (result.message === "username" && username) username.focus();
                if (result.message === "password" && password) password.focus();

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
