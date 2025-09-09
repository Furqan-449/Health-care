// Login Logic
document.getElementById("login-form").addEventListener("submit", function (e) {
  e.preventDefault();

  // Get form values
  const email = document.getElementById("email").value;
  const password = document.getElementById("password").value;

  // Simulate login validation
  if (email === "user@example.com" && password === "password123") {
    alert("Login successful!");
    // Redirect to the dashboard or home page
    window.location.href = "dashboard.html";
  } else {
    alert("Invalid email or password. Please try again.");
  }
});
