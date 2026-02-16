<?php
// Start the session
session_start();

// Check if the user is logged in by verifying if the session variables are set
if (!isset($_SESSION['user_id']) || !isset($_SESSION['email'])) {
    header("Location: ../login.php");
    exit();
}

// Database credentials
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

// Check if the job ID is set in the URL
if (isset($_GET['job_id'])) {
    // Get the job ID from the URL
    $job_id = intval($_GET['job_id']);

    // Prepare the SQL statement to delete the job
    $sql_delete = "DELETE FROM jobs WHERE id = ? AND employer_email = ?";
    $stmt_delete = $conn->prepare($sql_delete);

    // Bind the job ID and logged-in user's email to the SQL statement
    $stmt_delete->bind_param("is", $job_id, $_SESSION['email']);

    // Execute the statement
    if ($stmt_delete->execute()) {
        // Redirect to the job listing page with a success message
        header("Location: my-jobs.php?message=Job deleted successfully");
        exit();
    } else {
        // Handle the error, e.g., log it or display an error message
        echo "Error deleting job: " . $stmt_delete->error;
    }

    // Close the statement
    $stmt_delete->close();
} else {
    // Redirect back if no job ID is provided
    header("Location: my-jobs.php?message=No job selected for deletion");
    exit();
}

// Close the connection
$conn->close();
?>
