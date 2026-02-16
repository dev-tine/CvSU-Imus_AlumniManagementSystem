<?php
// Database connection (assuming you already have this part)
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "alumni_management";

// Create connection
$conn = new mysqli($servername, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Handle POST data
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = $_POST['id'];
    $status = 'closed'; 

    // Update job status
    $sql = "UPDATE jobs SET status='$status' WHERE id='$id'";

    if ($conn->query($sql) === TRUE) {
        echo "Job status updated successfully";
    } else {
        echo "Error updating job status: " . $conn->error;
    }
}

$conn->close();
?>
