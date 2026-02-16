<?php
session_start();

// Check if the user is logged in
if (!isset($_SESSION['user_id'])) {
    echo "User not logged in.";
    exit();
}

// Database connection
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "alumni_management";

$conn = new mysqli($servername, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Prepare and bind parameters
$user_id = $_SESSION['user_id'];
$companyName = $_POST['companyName'];
$jobTitle = $_POST['jobTitle'];
$startDate = $_POST['startDate'];
$endDate = $_POST['endDate'];

// Insert into work_experiences table
$stmt = $conn->prepare("INSERT INTO work_experiences (user_id, company_name, job_title, start_date, end_date) VALUES (?, ?, ?, ?, ?)");
$stmt->bind_param("issss", $user_id, $companyName, $jobTitle, $startDate, $endDate);

if ($stmt->execute()) {
    echo "Work experience added successfully.";
} else {
    echo "Error: " . $stmt->error;
}

$stmt->close();
$conn->close();
?>
