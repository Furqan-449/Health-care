// Password toggle functionality
const togglePassword = document.querySelector("#togglePassword");
const password = document.querySelector("#password");
const toggleConfirmPassword = document.querySelector("#toggleConfirmPassword");
const confirmPassword = document.querySelector("#confirm-password");

togglePassword.addEventListener("click", function () {
  const type =
    password.getAttribute("type") === "password" ? "text" : "password";
  password.setAttribute("type", type);
  this.classList.toggle("fa-eye-slash");
});

toggleConfirmPassword.addEventListener("click", function () {
  const type =
    confirmPassword.getAttribute("type") === "password" ? "text" : "password";
  confirmPassword.setAttribute("type", type);
  this.classList.toggle("fa-eye-slash");
});

// Profile image preview
const profileImage = document.getElementById("profileImage");
const previewImage = document.getElementById("previewImage");
const imagePreview = document.getElementById("imagePreview");
const defaultIcon = imagePreview.querySelector("i");

profileImage.addEventListener("change", function () {
  const file = this.files[0];
  if (file) {
    const reader = new FileReader();

    reader.onload = function (e) {
      previewImage.src = e.target.result;
      previewImage.style.display = "block";
      defaultIcon.style.display = "none";
    };

    reader.readAsDataURL(file);
  } else {
    previewImage.style.display = "none";
    defaultIcon.style.display = "block";
  }
});

// Form validation
document
  .getElementById("registration-form")
  .addEventListener("submit", function (e) {
    const password = document.getElementById("password").value;
    const confirmPassword = document.getElementById("confirm-password").value;

    if (password !== confirmPassword) {
      e.preventDefault();
      alert("Passwords do not match!");
      return false;
    }

    if (!document.getElementById("terms").checked) {
      e.preventDefault();
      alert("You must agree to the terms and conditions");
      return false;
    }
  });

// Input validation styling
document.querySelectorAll("input, select, textarea").forEach((input) => {
  input.addEventListener("blur", () => {
    if (input.checkValidity()) {
      input.classList.add("valid");
      input.classList.remove("invalid");
    } else {
      input.classList.add("invalid");
      input.classList.remove("valid");
    }
  });
});
