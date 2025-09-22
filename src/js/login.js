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

let images=[
    '../../images/bg/image_next_right.jpg',
    '../../images/bg/image_next_left.jpg',
    '../../images/bg/image_right.jpg'
];
let i=0;
const img_id=document.getElementById("imgs-border");
// Left arrow click
document.getElementById("imgs-left").addEventListener("click", function(event) {
  i-=1;
  if(i < 0) i = images.length - 1;
  img_id.src =images[i];
});
// Right arrow click
document.getElementById("imgs-right").addEventListener("click", function(event) {
    i+=1;
  if(i >= images.length) i=0;
  img_id.src =images[i];
});
