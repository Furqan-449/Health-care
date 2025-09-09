<?php
// Database configuration
$db_host = 'localhost';
$db_username = 'root';
$db_password = '';
$db_name = 'chatbot';

// Create database connection
$conn = new mysqli($db_host, $db_username, $db_password, $db_name);

// Check connection
if ($conn->connect_error) {
  die("Connection failed: " . $conn->connect_error);
}
session_start();
$user_id = $_SESSION['user_id'];
$sql = "SELECT * FROM drugs WHERE user_id = '$user_id'";
$result = $conn->query($sql);
$conn->close();
// }
?>

<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Drug Monitoring | Health Portal</title>
  <link rel="stylesheet" href="css/drug.css" />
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
          <li><a href="index.php">Home</a></li>
          <li><a href="symptom.php">Symptom Checker</a></li>
          <li><a href="mental.php">Mental Health</a></li>
          <li><a href="drug.html" class="active">Drug Monitoring</a></li>
          <li><a href="profile.php">Profile</a></li>
        </ul>
      </nav>
      <div class="cta-button">
        <a href="chat.html">AI Assistant</a>
      </div>
    </div>
  </header>

  <div class="container">
    <!-- Drug Monitoring Main Content -->
    <div class="main-content">
      <div class="drug-monitoring">
        <h2><i class="fas fa-pills"></i> Drug Monitoring</h2>
        <p>Track your medications and set reminders for a healthier you.</p>

        <!-- Medication List -->
        <div class="medication-list">
          <h3>
            <i class="fas fa-prescription-bottle-alt"></i> Your Medications
          </h3>
          <table id="medication-table">
            <thead>
              <tr>
                <th>Medication</th>
                <th>Dosage</th>
                <th>Frequency</th>
                <th>Time</th>
              </tr>
            </thead>
            <tbody>
              <!-- Will be populated by JavaScript -->
              <div class="empty-state">
                <?php if ($result->num_rows > 0) {
                  while ($row = $result->fetch_assoc()) { ?>
                    <tr>
                      <td><?php echo $row['medican'] ?></td>
                      <td><?php echo $row['dosage'] ?></td>
                      <td><?php echo $row['frequency'] ?></td>
                      <?php $timeFromDb = $row['time']; // or fetched from DB
                      $formattedTime = date("g:i A", strtotime($timeFromDb)); ?>
                      <td><?php echo $formattedTime ?></td>
                    </tr>
                  <?php
                  }
                } else { ?>
                  <tr class="empty-state-row">
                    <td colspan="4">
                      <i class="fas fa-prescription-bottle"></i>
                      <p>No medications added yet</p>
                    </td>
                  </tr>
                <?php } ?>
              </div>
            </tbody>
          </table>
        </div>

        <!-- Add Medication Form -->
        <div class="add-medication">
          <h3><i class="fas fa-plus-circle"></i> Add New Medication</h3>
          <form id="add-medication-form" action="../database/add_drugs.php" method="post">
            <input
              type="text"
              id="medication-name"
              placeholder="Medication Name"
              name="medican"
              required />
            <input
              type="text"
              id="dosage"
              placeholder="Dosage (e.g., 500mg)"
              name="dosage"
              required />
            <input
              type="text"
              id="frequency"
              placeholder="Frequency (e.g., Twice a Day)"
              name="frequency"
              required />
            <input type="time" id="time" name="time" required />
            <button type="submit">
              <i class="fas fa-plus"></i> Add Medication
            </button>
          </form>
        </div>
      </div>
    </div>
  </div>
</body>

</html>