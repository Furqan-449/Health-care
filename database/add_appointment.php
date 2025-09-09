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

// Check if form is submitted
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Sanitize and store form data
    $user_id = $_SESSION['user_id'];
    $date = $_POST['date'];
    $time = $_POST['time'];
    $doctor = $_POST['doctor'];
    // $password = password_hash($_POST['password'], PASSWORD_BCRYPT); // Secure password hashing
    $purpose = $_POST['purpose']; // Secure password hashing


    // SQL query to insert data
    $sql = "INSERT INTO appointment (user_id,date,time,doctor,purpose)  
            VALUES ('$user_id','$date','$time','$doctor','$purpose')";

    $res = mysqli_query($conn, $sql);
    // Execute query
    if ($res) {
        header("location:../frontend/appointment.php");
    } else {
        echo "Error: " . $sql . "<br>" . $conn->error;
    }

    // Close connection
    $conn->close();
}
