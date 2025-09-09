<?php
session_start();
?>

<!DOCTYPE html>
<html lang="en">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Mental Health | Wellness Portal</title>
    <link rel="stylesheet" href="css/mental.css" />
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
            <li><a href="mental.php" class="active">Mental Health</a></li>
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
      <!-- Mental Health Main Content -->
      <div class="main-content">
        <div class="mental-health">
          <h2><i class="fas fa-brain"></i> Mental Health</h2>
          <p>
            Take care of your mental well-being with these tools and resources.
          </p>

          <!-- Mood Tracker -->
          <div class="mood-tracker">
            <h3>How are you feeling today?</h3>
            <div class="mood-buttons">
              <button class="mood-btn" data-mood="happy">😊 Happy</button>
              <button class="mood-btn" data-mood="neutral">😐 Neutral</button>
              <button class="mood-btn" data-mood="sad">😢 Sad</button>
              <button class="mood-btn" data-mood="angry">😠 Angry</button>
            </div>
            <p id="mood-result">
              Your mood: <span id="selected-mood">Not selected</span>
            </p>
          </div>

          <!-- Mental Health Exercises -->
          <div class="exercises">
            <h3>Mental Health Exercises</h3>
            <div class="exercise-buttons">
              <button class="exercise-btn" data-exercise="breathing">
                <i class="fas fa-wind"></i> Breathing Exercise
              </button>
              <button class="exercise-btn" data-exercise="mindfulness">
                <i class="fas fa-spa"></i> Mindfulness
              </button>
              <button class="exercise-btn" data-exercise="cbt">
                <i class="fas fa-edit"></i> CBT Activity
              </button>
            </div>
            <div id="exercise-instruction">
              <p>Select an exercise to get started.</p>
            </div>
          </div>

          <!-- Resource Links -->
          <!-- <div class="resources">
            <h3>Helpful Resources</h3>
            <ul>
              <li>
                <a href="#" target="_blank"
                  ><i class="fas fa-book-open"></i> Article: Managing Stress</a
                >
              </li>
              <li>
                <a href="#" target="_blank"
                  ><i class="fas fa-video"></i> Video: Mindfulness Techniques</a
                >
              </li>
              <li>
                <a href="#" target="_blank"
                  ><i class="fas fa-phone-alt"></i> Helpline: 1-800-273-TALK</a
                >
              </li>
            </ul>
          </div> -->
        </div>
      </div>
    </div>

    <!-- JavaScript -->
    <script src="js/mental.js"></script>
  </body>
</html>
