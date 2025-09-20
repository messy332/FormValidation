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
        } else if(!strong.test(password)) {
            alert("Password is WEAK.");
        }else if(strong.test(password)) {
            alert("Password is STRONG.");
        }else{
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
                window.location.href = "../pages/login.php";
            }
            
        } catch (error) {
            alert("Error: " + error.message);
        }
    });
});
