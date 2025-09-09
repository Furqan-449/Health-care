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
    $mname = $_POST['medican'];
    $dose = $_POST['dosage'];
    $fre = $_POST['frequency'];
    $tim = $_POST['time'];

    // SQL query to insert data
    $sql = "INSERT INTO drugs (user_id,medican,dosage,frequency,time) 
            VALUES ('$user_id','$mname','$dose','$fre','$tim')";

    $res = mysqli_query($conn, $sql);
    // Execute query
    if ($res) {
        header("location:../frontend/drug.php");
    } else {
        echo "Error: " . $sql . "<br>" . $conn->error;
    }

    // Close connection
    $conn->close();
}
