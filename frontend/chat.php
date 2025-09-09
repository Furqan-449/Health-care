<?php
session_start();
?>

<!DOCTYPE html>
<html lang="en">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Health Chatbot | AI Assistant</title>
    <link rel="stylesheet" href="css/chat.css" />
    <link
      rel="stylesheet"
      href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css"
    />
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
            <li><a href="index.php">Home</a></li>
            <li><a href="symptom.php">Symptom Checker</a></li>
            <li><a href="mental.php">Mental Health</a></li>
            <li><a href="profile.php">Profile</a></li>
            <?php if (!isset($_SESSION['user_id'])) { ?>
            <li><a href="login.php">Login/sing</a></li>
            <?php } ?>
            <!-- <li><a href="login.php">Login/Signup</a></li> -->
          </ul>
        </nav>
        <div class="cta-button">
          <a href="chat.php">AI Assistant</a>
        </div>
      </div>
    </header>

    <div class="container">
      <!-- Chat Interface -->
      <div class="chat-container">
        <div class="chat-header">
          <h3><i class="fas fa-robot"></i> HealthBot Assistant</h3>
        </div>
        <div class="chat-box" id="chat-box">
          <div class="chat-message bot-message">
            <p>
              Hello! 👋 I'm your HealthBot assistant. How can I help you today?
            </p>
            <!-- <p>You can ask me about:</p> -->
            <!-- <ul style="margin-top: 0.5rem; padding-left: 1.25rem">
              <li>Symptoms and conditions</li>
              <li>Medication information</li>
              <li>Mental health support</li>
              <li>Appointment scheduling</li>
            </ul> -->
          </div>
        </div>
        <div class="chat-input">
          <input
            type="text"
            id="user-input"
            placeholder="Type your health question..."
            autocomplete="off"
          />
          <button id="send-btn"><i class="fas fa-paper-plane"></i></button>
        </div>
      </div>
    </div>

    <!-- JavaScript -->
    <script src="js/chat.js"></script>
  </body>
</html>
