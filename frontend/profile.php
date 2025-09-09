<?php
session_start();

// Redirect to login if not authenticated
if (!isset($_SESSION['user_id'])) {
  header("Location: login.php");
  exit();
}

$servername = "localhost";
$username = "root";
$password = "";
$dbname = "chatbot";

// Create connection
$conn = new mysqli($servername, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) {
  die("Connection failed: " . $conn->connect_error);
}

// Get logged-in user's data
$user_id = $_SESSION['user_id'];
$stmt = $conn->prepare("SELECT * FROM user WHERE id = ?");
$stmt->bind_param("i", $user_id);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows > 0) {
  $user = $result->fetch_assoc();
} else {
  // User not found, redirect to login
  header("Location: login.php");
  exit();
}
$stmt->close();
$conn->close();
?>

<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Profile</title>
  <link rel="stylesheet" href="css/profile.css" />
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css" />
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
          <!-- <li><a href="drug.html">Drug Monitoring</a></li>
          <li><a href="appointment.html">Appointments</a></li> -->
          <li><a href="profile.php" class="active">Profile</a></li>
        </ul>
      </nav>
      <div class="cta-button">
        <a href="chat.php">AI Assistant</a>
      </div>
    </div>
  </header>

  <div class="container">
    <div class="main-content">
      <!-- Profile Sidebar -->
      <div class="profile-card">
        <div class="profile-picture">
          <?php
          // Extract just the filename from the stored path
          $imagePath = $user['image'];
          $filename = basename($imagePath); // This will extract "1.jpg" from "../frontend/images/1.jpg"

          // Build the correct path for the img tag (assuming images are in frontend/images/)
          $displayPath = "images/" . $filename;

          // Check if file exists
          if (!empty($user['image']) && file_exists("../frontend/images/" . $filename)): ?>
            <img src="<?php echo $displayPath; ?>"
              alt="Profile Picture"
              id="profile-img" />
          <?php else: ?>
            <img src="https://ui-avatars.com/api/?name=<?php echo urlencode($user['name']); ?>&background=4f46e5&color=fff&size=150"
              alt="Profile Picture"
              id="profile-img" />
          <?php endif; ?>
          <!-- <input
            type="file"
            id="upload-img"
            accept="image/*"
            style="display: none" />
          <button onclick="document.getElementById('upload-img').click()">
            <i class="fas fa-camera"></i> Change Picture
          </button> -->
        </div>

        <h2><i class="fas fa-user"></i> <?php echo htmlspecialchars($user['name']); ?></h2>
        <p>Member since <?php echo date('M Y', strtotime($user['created_at'] ?? 'now')); ?></p>

        <div class="health-badges">
          <div class="badge badge-primary">
            <i class="fas fa-tint"></i> <?php echo htmlspecialchars($user['blgroup']); ?>
          </div>
          <?php if (!empty($user['allergies'])): ?>
            <div class="badge badge-warning">
              <i class="fas fa-allergies"></i> Allergies
            </div>
          <?php endif; ?>
        </div>

        <div class="profile-nav">
          <ul>
            <li><a href="#personal" class="active"><i class="fas fa-user-circle"></i> Personal Info</a></li>
            <li><a href="#health-data"><i class="fas fa-heartbeat"></i> Health Data</a></li>
            <li><a href="appointment.php"><i class="fas fa-calendar-check"></i> Appointments</a></li>
            <li><a href="drug.php"><i class="fa-solid fa-pills"></i>Drug Monitoring</a></li>
            <li><a href="../database/logout.php"><i class="fa-solid fa-right-from-bracket"></i> Logout</a></li>
            <!-- <li><a href="#"><i class="fas fa-cog"></i> Settings</a></li> -->
          </ul>
        </div>
      </div>

      <!-- Main Profile Content -->
      <div class="profile-content">
        <!-- Personal Information Section -->
        <div class="info-section">
          <h3 id="personal"><i class="fas fa-id-card"></i> Personal Information</h3>

          <div class="info-grid">
            <div class="info-item">
              <label>Full Name</label>
              <div class="info-value"><?php echo htmlspecialchars($user['name']); ?></div>
            </div>

            <div class="info-item">
              <label>Email Address</label>
              <div class="info-value"><?php echo htmlspecialchars($user['email']); ?></div>
            </div>

            <div class="info-item">
              <label>Phone Number</label>
              <div class="info-value"><?php echo htmlspecialchars($user['phone']); ?></div>
            </div>

            <div class="info-item">
              <label>Date of Birth</label>
              <div class="info-value"><?php echo !empty($user['date']) ? date('M d, Y', strtotime($user['date'])) : 'Not specified'; ?></div>
            </div>

            <div class="info-item">
              <label>Gender</label>
              <div class="info-value"><?php echo !empty($user['gender']) ? htmlspecialchars($user['gender']) : 'Not specified'; ?></div>
            </div>

            <div class="info-item">
              <label>Address</label>
              <div class="info-value"><?php echo !empty($user['address']) ? htmlspecialchars($user['address']) : 'Not specified'; ?></div>
            </div>
          </div>

          <!-- <button class="edit-btn">
            <i class="fas fa-edit"></i> Edit Information
          </button> -->
        </div>

        <!-- Health Information Section -->
        <div class="info-section">
          <h3 id="health-data"><i class="fas fa-heartbeat"></i> Health Information</h3>

          <div class="info-grid">
            <div class="info-item">
              <label>Blood Group</label>
              <div class="info-value"><?php echo htmlspecialchars($user['blgroup']); ?></div>
            </div>

            <div class="info-item">
              <label>Height</label>
              <div class="info-value"><?php echo !empty($user['height']) ? htmlspecialchars($user['height']) . ' cm' : 'Not specified'; ?></div>
            </div>

            <div class="info-item">
              <label>Weight</label>
              <div class="info-value"><?php echo !empty($user['weight']) ? htmlspecialchars($user['weight']) . ' kg' : 'Not specified'; ?></div>
            </div>

            <div class="info-item">
              <label>BMI</label>
              <div class="info-value">
                <?php
                if (!empty($user['height']) && !empty($user['weight'])) {
                  $heightInMeters = $user['height'] / 100;
                  $bmi = $user['weight'] / ($heightInMeters * $heightInMeters);
                  echo number_format($bmi, 1);
                } else {
                  echo 'Not available';
                }
                ?>
              </div>
            </div>
          </div>

          <div class="info-item">
            <label>Allergies</label>
            <div class="info-value"><?php echo !empty($user['allergies']) ? htmlspecialchars($user['allergies']) : 'No known allergies'; ?></div>
          </div>

          <div class="info-item">
            <label>Medical History</label>
            <div class="info-value"><?php echo !empty($user['history']) ? htmlspecialchars($user['history']) : 'No significant medical history'; ?></div>
          </div>

          <!-- <button class="edit-btn">
            <i class="fas fa-edit"></i> Update Health Info
          </button> -->
        </div>

        <!-- Emergency Contacts Section -->
        <!-- <div class="info-section">
          <h3><i class="fas fa-exclamation-triangle"></i> Emergency Contacts</h3>
          <p class="info-value" style="color: var(--gray-color); margin-bottom: 1rem;">
            No emergency contacts added yet.
          </p>
          <button class="edit-btn">
            <i class="fas fa-plus"></i> Add Emergency Contact
          </button>
        </div> -->
      </div>
    </div>
  </div>

  <!-- <scrip src="js/profile.js"></scrip> -->
</body>

</html>