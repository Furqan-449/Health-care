document
  .getElementById("profileImage")
  .addEventListener("change", function (e) {
    if (e.target.files && e.target.files[0]) {
      const reader = new FileReader();
      reader.onload = function (event) {
        const previewImg = document.getElementById("previewImage");

        // Show the selected image
        previewImg.src = event.target.result;
        previewImg.style.display = "block";
      };
      reader.readAsDataURL(e.target.files[0]);
    }
  });

// // Profile picture upload preview
// document.getElementById("upload-img").addEventListener("change", function (e) {
//   if (e.target.files && e.target.files[0]) {
//     const reader = new FileReader();

//     reader.onload = function (event) {
//       document.getElementById("profile-img").src = event.target.result;

//       // Show success message
//       const toast = document.createElement("div");
//       toast.style.position = "fixed";
//       toast.style.bottom = "20px";
//       toast.style.right = "20px";
//       toast.style.backgroundColor = "var(--success-color)";
//       toast.style.color = "white";
//       toast.style.padding = "12px 24px";
//       toast.style.borderRadius = "var(--border-radius)";
//       toast.style.boxShadow = "var(--box-shadow)";
//       toast.style.zIndex = "1000";
//       toast.innerHTML =
//         '<i class="fas fa-check-circle"></i> Profile picture updated successfully!';

//       document.body.appendChild(toast);

//       setTimeout(() => {
//         toast.style.transition = "opacity 0.5s";
//         toast.style.opacity = "0";
//         setTimeout(() => toast.remove(), 500);
//       }, 3000);
//     };

//     reader.readAsDataURL(e.target.files[0]);
//   }
// });

// // Edit button functionality
// document.querySelectorAll(".edit-btn").forEach((button) => {
//   button.addEventListener("click", function () {
//     alert("Edit functionality will be implemented here.");
//   });
// });
