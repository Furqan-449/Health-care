<?php
session_start();
?>

<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Health Chatbot - Main Page</title>
  <link rel="stylesheet" href="css/index.css" />
  <link
    rel="stylesheet"
    href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css" />
</head>

<body>
  <!-- Header -->
  <header>
    <div class="header-container">
      <div class="logo">
        <img src="images/healthcare.png" alt="Health Chatbot Logo" />
      </div>
      <nav>
        <ul>
          <li><a href="index.php" class="active">Home</a></li>
          <li><a href="symptom.php">Symptom Checker</a></li>
          <li><a href="mental.php">Mental Health</a></li>
          <!-- <li><a href="drug.html">Drug Monitoring</a></li> -->
          <!-- <li><a href="appointment.html">Appointments</a></li> -->
          <li><a href="profile.php">Profile</a></li>
          <?php if (!isset($_SESSION['user_id'])) { ?>
            <li><a href="login.php">Login/sing</a></li>
          <?php } ?>
          <!-- <li><a href="login.php">Login/sing</a></li> -->
        </ul>
      </nav>
      <div class="cta-button">
        <a href="chat.php">AI Assistant</a>
      </div>
    </div>
  </header>

  <!-- Hero Section -->
  <section class="hero">
    <div class="hero-content">
      <h1>Your Personal Health Assistant</h1>
      <p>Stay healthy and informed with our AI-powered health chatbot.</p>
      <!-- <div class="search-bar">
        <input type="text" placeholder="Search for symptoms, conditions, or treatments">
        <button><i class="fas fa-search"></i></button>
      </div> -->
    </div>
  </section>

  <!-- Features Section -->
  <section class="features">
    <h2>Why Choose Health Chatbot?</h2>
    <div class="feature-cards">
      <div class="feature-card">
        <i class="fas fa-stethoscope"></i>
        <h3>Symptom Checker</h3>
        <p>Get instant recommendations based on your symptoms.</p>
      </div>
      <div class="feature-card">
        <i class="fas fa-brain"></i>
        <h3>Mental Health</h3>
        <p>Access mental health resources and exercises.</p>
      </div>
      <div class="feature-card">
        <i class="fas fa-pills"></i>
        <h3>Drug Monitoring</h3>
        <p>Track your medications and set reminders.</p>
      </div>
      <div class="feature-card">
        <i class="fas fa-calendar-alt"></i>
        <h3>Appointments</h3>
        <p>Schedule and manage your healthcare appointments.</p>
      </div>
    </div>
  </section>

  <!-- Articles/Resources Section -->
  <section class="articles">
    <h2>Health Articles & Resources</h2>
    <div class="article-grid">
      <div class="article-card">
        <img src="images/img1.jpg" alt="Article Image" />
        <h3>10 Tips for a Healthy Lifestyle</h3>
        <p>
          Learn how to maintain a healthy lifestyle with these simple tips.
        </p>
        <a href="#">Read More</a>
      </div>
      <div class="article-card">
        <img src="images/img2.jpg" alt="Article Image" />
        <h3>Understanding Mental Health</h3>
        <p>Explore the importance of mental health and how to improve it.</p>
        <a href="#">Read More</a>
      </div>
      <div class="article-card">
        <img src="images/img3.jpg" alt="Article Image" />
        <h3>Managing Chronic Conditions</h3>
        <p>Discover strategies for managing chronic health conditions.</p>
        <a href="#">Read More</a>
      </div>
    </div>
  </section>

  <!-- Footer -->
  <footer>
    <div class="footer-container">
      <div class="footer-logo">
        <img src="images/logo.png" alt="Health Chatbot Logo" />
      </div>
      <div class="footer-links">
        <ul>
          <li><a href="#">About</a></li>
          <li><a href="#">Contact</a></li>
          <li><a href="#">Privacy Policy</a></li>
        </ul>
      </div>
      <div class="social-media">
        <a href="#"><i class="fab fa-facebook"></i></a>
        <a href="#"><i class="fab fa-twitter"></i></a>
        <a href="#"><i class="fab fa-instagram"></i></a>
      </div>
    </div>
    <p>&copy; 2025 Health Chatbot. All rights reserved.</p>
  </footer>
  <!-- JavaScript -->
  <!-- <script src="js/script.js"></script> -->
</body>

</html>