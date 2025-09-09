<?php
session_start();
?>

<!DOCTYPE html>
<html lang="en">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Symptom Checker</title>
    <link rel="stylesheet" href="css/symptom.css" />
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
            <li><a href="symptom.php" class="active">Symptom Checker</a></li>
            <li><a href="mental.php">Mental Health</a></li>
            <!-- <li><a href="drug.html">Drug Monitoring</a></li>
            <li><a href="appointment.html">Appointments</a></li> -->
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

    <main class="symptom-container">
      <h1><i class="fas fa-stethoscope"></i> Symptom Checker</h1>
      <form id="symptomsForm">
        <div class="form-group">
          <label for="symptom">Describe your symptoms:</label>
          <textarea
            id="symptom"
            name="symptom"
            placeholder="E.g. headache, nausea, anxiety..."
            required
          ></textarea>
        </div>
        <button type="submit" class="btn-primary">
          <i class="fas fa-search"></i> Analyze Symptoms
        </button>
      </form>

      <div id="results" class="results-container hidden">
        <h2>Analysis Results</h2>
        <div class="result-card">
          <h3 id="diagnosis"></h3>
          <p id="recommendations"></p>
          <div class="urgency-badge" id="urgency"></div>
        </div>
      </div>
    </main>

    <script src="js/symptom.js"></script>
  </body>
</html>
