function FormValidation() {
    const form = document.forms["form-reg"];

    const id = form["id"];
    const first_name = form["first_name"];
    const middle_initial = form["middle_initial"];
    const last_name = form["last_name"];
    const extension_name = form["extension_name"];
    const sex = form["sex"];
    const birthdate = form["birthdate"];
    const age = form["age"];
    const purok = form["purok"];
    const barangay = form["barangay"];
    const city = form["city"];
    const province = form["province"];
    const country = form["country"];
    const zipcode = form["zipcode"];
    const email = form["email"];
    const username = form["username"];
    const password = form["password"];
    const re_password = form["re_password"];
    const agree = form["agree"];

    var error = [];
    // Declaring and Iniziating RegularExpression
    var CapitalLetters = /^[A-Z]+$/

    // Empty Input Field
    if (id.value.trim() == null || id.value.trim() == "") {
        error.push("ID Number is Required");
    }
    if (first_name.value.trim() == null || first_name.value.trim() == "") {
        error.push("First Name is Required");
    }
    // if (middle_initial.value.trim() == null || middle_initial.value.trim() == "") {
    //     error.push("Middle Initial is Required");
    // }
    if (last_name.value.trim() == null || last_name.value.trim() == "") {
        error.push("Last Name is Required");
    }
    // if (extension_name.value.trim() == null || extension_name.value.trim() == "") {
    //     error.push("Extension Name is Required");
    // }
    if (sex.value.trim() == null || sex.value.trim() == "") {
        error.push("Sex is Required");
    }
    if (purok.value.trim() == null || purok.value.trim() == "") {
        error.push("Purok is Required");
    }
    if (barangay.value.trim() == null || barangay.value.trim() == "") {
        error.push("Barangay is Required");
        barangay.focus();
    }
    if (city.value.trim() == null || city.value.trim() == "") {
        error.push("City is Required");
    }
    if (province.value.trim() == null || province.value.trim() == "") {
        error.push("Province is Required");
    }
    if (country.value.trim() == null || country.value.trim() == "") {
        error.push("Country is Required");
    }
    if (zipcode.value.trim() == null || zipcode.value.trim() == "") {
        error.push("Zipcode is Required");
    }
    if (email.value.trim() == null || email.value.trim() == "") {
        error.push("Email is Required");
    }
    if (username.value.trim() == null || username.value.trim() == "") {
        error.push("Username is Required");
    }
    if (password.value.trim() == null || password.value.trim() == "") {
        error.push("Password is Required");
    }
    if (re_password.value.trim() == null || re_password.value.trim() == "") {
        error.push("Re-Password is Required");
    }
    if (!agree.checked) {
        error.push("You must agree to the Privacy Notice");
    }

    // Capital Letters
    if (CapitalLetters.test(id.value)) {
        error.push("ID No. field must not contain Letters.")
    }
    if (CapitalLetters.test(first_name.value)) {
        error.push("FirstName field must not contain all CapitalLetters.")
    }
    if (CapitalLetters.test(middle_initial)) {
        error.push("Middle Initial field must not contain all CapitalLetters.")
    }
    if (CapitalLetters.test(last_name)) {
        error.push("Last Name field must not contain all CapitalLetters.")
    }
    // if (CapitalLetters.test(extension_name.value)) {
    //     error.push("Extension Name field must not contain all CapitalLetters.")
    // }
    if (CapitalLetters.test(sex.value)) {
        error.push("Sex field must not contain all CapitalLetters.")
    }
    if (CapitalLetters.test(purok.value)) {
        error.push("Purok field must not contain all CapitalLetters.")
    }
    if (CapitalLetters.test(barangay.value)) {
        error.push("Barangay field must not contain all CapitalLetters.")
    }
    if (CapitalLetters.test(city.value)) {
        error.push("City field must not contain all CapitalLetters.")
    }
    if (CapitalLetters.test(province.value)) {
        error.push("Province field must not contain all CapitalLetters.")
    }
    if (CapitalLetters.test(country.value)) {
        error.push("Country field must not contain all CapitalLetters.")
    }
    if (CapitalLetters.test(zipcode.value)) {
        error.push("Zipcode field must not contain all CapitalLetters.")
    }
    if (CapitalLetters.test(email.value)) {
        error.push("Email field must not contain all CapitalLetters.")
    }
    if (CapitalLetters.test(username.value)) {
        error.push("Username field must not contain all CapitalLetters.")
    }
    if (CapitalLetters.test(password.value)) {
        error.push("Password field must not contain all CapitalLetters.")
    }
    if (CapitalLetters.test(re_password.value)) {
        error.push("Re-Password field must not contain all CapitalLetters.")
    }

    // Condition and Decision
    if (error.length > 0) {
        for (var i = 0; i < error.length; i++) {
            alert(error[i]);
        }
        return false;
    }
    return true;
}

// Get the registration form 
const form = document.getElementById("form-reg");
form.addEventListener("submit", async function (event) {
    event.preventDefault(); // Prevent the form from refreshing the page
    const formData = new FormData(form); // Read all the data from the form
    try {
        const url = "../../components/db/db_register.php";
        const response = await fetch(url, {
            method: "POST",
            body: formData
        });
        const result = await response.json();
        if (response.ok && result.status === "success") {
            alert(result.message);
            window.location.href = "../../components/pages/login.php"; //Redirect to the login page
        } else {
            alert("Registration failed: " + (result.message || "Unknown error"));
        }
    } catch (error) {
        alert("Error: " + error.message);
    }
});
