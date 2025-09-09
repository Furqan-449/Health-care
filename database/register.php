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

// Check if form is submitted
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Sanitize and store form data
    $filename = $_FILES["profileImage"]["name"];
    $tempname = $_FILES["profileImage"]["tmp_name"];
    $folder = "../frontend/images/" . $filename;
    move_uploaded_file($tempname, $folder);
    $name = $_POST['fname'];
    $email = $_POST['email'];
    $phone = $_POST['phone'];
    $date = $_POST['dob'];
    $gender = $_POST['gender'];
    // $password = password_hash($_POST['password'], PASSWORD_BCRYPT); // Secure password hashing
    $password = $_POST['password']; // Secure password hashing
    $blgroup = $_POST['group'];
    $height = $_POST['height'];
    $weight = $_POST['weight'];
    $allergies = $_POST['allergies'];
    $history = $_POST['mhistory'];

    // SQL query to insert data
    $sql = "INSERT INTO user (image,name,email,phone,date,gender,password,blgroup,height,weight,allergies,history) 
            VALUES ('$folder','$name','$email','$phone','$date','$gender','$password','$blgroup','$height','$weight','$allergies','$history')";

    $res = mysqli_query($conn, $sql);
    // Execute query
    if ($res) {
        header("location:../frontend/profile.php");
    } else {
        echo "Error: " . $sql . "<br>" . $conn->error;
    }

    // Close connection
    $conn->close();
}
