<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Login</title>
  <link rel="stylesheet" href="css/login.css">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
</head>
<body>
  <div class="container">
    <div class="main-content">
      <div class="login">
        <h2><i class="fas fa-sign-in-alt"></i> Login</h2>
        <p>Welcome back! Please log in to continue.</p>

        <?php if (isset($_GET['error'])): ?>
          <div class="error-message"><?php echo htmlspecialchars($_GET['error']); ?></div>
        <?php endif; ?>

        <form id="login-form" method="POST" action="../database/datalogin.php">
          <label for="email">Email</label>
          <input type="email" id="email" name="email" placeholder="Enter your email" required>

          <label for="password">Password</label>
          <input type="password" id="password" name="password" placeholder="Enter your password" required>

          <a href="#" class="forgot-password">Forgot Password?</a>

          <button type="submit">Login</button>
        </form>

        <p class="signup-link">Don't have an account? <a href="registration.html">Sign Up</a></p>
      </div>
    </div>
  </div>
</body>
</html>