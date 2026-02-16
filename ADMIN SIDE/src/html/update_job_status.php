<?php
// Database connection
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

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = $_POST['id'];
    $status = $_POST['status'];
    $reason = isset($_POST['reason']) ? $_POST['reason'] : null;

    if ($status === 'posted') {
        $sql = "UPDATE jobs SET status='posted', submission_date = NOW() WHERE id='$id'";
    } elseif ($status === 'declined' && $reason !== null) {
        $sql = "UPDATE jobs SET status='declined', reason_for_decline='$reason' WHERE id='$id'";
    } else {
        echo "Invalid request.";
        exit;
    }

    if ($conn->query($sql) === TRUE) {
        echo "Record updated successfully.";
    } else {
        echo "Error updating record: " . $conn->error;
    }
}

$conn->close();
?>
