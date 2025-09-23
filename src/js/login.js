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
let images = [
    '../../images/bg/image_next_right.jpg',
    '../../images/bg/gym_girl.png',
    '../../images/bg/image_next_left.jpg',
    '../../images/bg/image_girl.jpg'
];
let messages = [
    "Boosts energy and stamina",
    "Improves overall health and immunity",
    "Strengthens mind and body",
    "Helps achieve your fitness goals"
];
let i = 0;
const img_id = document.getElementById("imgs-border");
const msg_id = document.getElementById("image-message"); // element to show message
// const tagline = document.getElementById("tagline"); // element to hide
// const benefits = document.getElementById("benefits"); // element to hide
// hide tagline when slideshow starts
// if (tagline.style.display !== "none" && benefits.style.display !== "none") {
//     tagline.style.display = "none";
//     benefits.style.display = "none";
// }
function nextImage() {
    i += 1;
    if (i >= images.length) i = 0;
    img_id.src = images[i];
    msg_id.innerHTML = `<img class="invert absolute w-6 h-6 animate-bounce shadow-lg" src="../../images/icons/arrow-right-stroke.png" alt=""> ${messages[i]}`;
}
// Automatic slide every 2 seconds
setInterval(nextImage, 3000);
// Left arrow click
document.getElementById("imgs-left").addEventListener("click", function (event) {
    i -= 1;
    if (i < 0) i = images.length - 1;
    img_id.src = images[i];
    msg_id.textContent = messages[i];
});
// Right arrow click
document.getElementById("imgs-right").addEventListener("click", function (event) {
    nextImage();
});
document.addEventListener("DOMContentLoaded", () => {
    const form = document.getElementById("form-log");
    if (!form) return;
    form.addEventListener("submit", async function (event) {
        event.preventDefault();
        const formData = new FormData(form);
        try {
            const response = await fetch("../db/db_login.php", {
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

                if (result.show_reset) {
                    document.getElementById("forgot-container").style.display = "flex";
                }
            }
            if (result.status === "success") {
                alert(result.message);
                window.location.href = "../pages/home.php";
            }

        } catch (error) {
            alert("Error: " + error.message);
        }
    });
});

