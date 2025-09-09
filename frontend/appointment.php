<?php
session_start();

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
if (!isset($_SESSION['user_id'])) {
  header("Location: login.php");
  exit();
}
$user_id = $_SESSION['user_id'];

$sql = "SELECT * FROM appointment WHERE user_id = '$user_id'";
$result = $conn->query($sql);
$conn->close();
// }
?>

<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Appointments | Health Portal</title>
  <link rel="stylesheet" href="css/appointment.css" />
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
          <li><a href="appointment.html" class="active">Appointments</a></li>
          <li><a href="profile.php">Profile</a></li>
        </ul>
      </nav>
      <div class="cta-button">
        <a href="chat.php">AI Assistant</a>
      </div>
    </div>
  </header>

  <div class="container">
    <!-- Appointments Main Content -->
    <div class="main-content">
      <div class="appointments">
        <h2><i class="fas fa-calendar-alt"></i> Appointments</h2>
        <p>Schedule and manage your healthcare appointments.</p>

        <!-- Appointment List -->
        <div class="appointment-list">
          <h3>Your Appointments</h3>
          <table id="appointment-table">
            <thead>
              <tr>
                <th>Date</th>
                <th>Time</th>
                <th>Doctor</th>
                <th>Purpose</th>
              </tr>
            </thead>
            <tbody>
              <div class="empty-state">
                <?php if ($result->num_rows > 0) {
                  while ($row = $result->fetch_assoc()) { ?>
                    <tr>
                      <td><?php echo $row['date'] ?></td>
                      <?php $timeFromDb = $row['time']; // or fetched from DB
                      $formattedTime = date("g:i A", strtotime($timeFromDb)); ?>
                      <td><?php echo $formattedTime ?></td>
                      <td><?php echo $row['doctor'] ?></td>
                      <td><?php echo $row['purpose'] ?></td>
                    </tr>
                  <?php
                  }
                } else { ?>
                  <tr class="empty-state-row">
                    <td colspan="4">
                      <i class="fas fa-calendar-plus"></i>
                      <p>No appointments scheduled yet</p>
                    </td>
                  </tr>
                <?php } ?>
              </div>
            </tbody>
          </table>
        </div>

        <!-- Schedule Appointment Form -->
        <div class="schedule-appointment">
          <h3>Schedule New Appointment</h3>
          <form
            id="schedule-appointment-form"
            action="../database/add_appointment.php"
            method="post">
            <input
              type="date"
              id="appointment-date"
              name="date"
              required
              min="<?php echo date('Y-m-d'); ?>" />
            <input type="time" id="appointment-time" name="time" required />
            <input
              type="text"
              id="doctor-name"
              placeholder="Doctor's Name"
              name="doctor"
              required />
            <input
              type="text"
              id="purpose"
              placeholder="Purpose of Visit"
              name="purpose"
              required />
            <button type="submit">
              <i class="fas fa-calendar-plus"></i> Schedule Appointment
            </button>
          </form>
        </div>
      </div>
    </div>
  </div>

  <!-- JavaScript -->
  <!-- <script src="js/show_appontment.js"></script> -->
</body>

</html>