<?php
// Start the session
session_start();

// Enable error reporting for debugging
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Check if the user is logged in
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

// Check if the form is submitted
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // Sanitize and validate input data
    $job_id = intval($_POST['job_id']);
    $job_name = trim($_POST['job_name']);
    $job_location = trim($_POST['job_location']);
    $preferred_program = trim($_POST['preferredProgram']);
    $job_schedule = trim($_POST['job_schedule']);
    $deadline = trim($_POST['deadline']);
    $experience = trim($_POST['experience']);
    $job_description = trim($_POST['job_description']);
    $job_responsibilities = trim($_POST['job_responsibilities']);
    $job_requirements = trim($_POST['job_requirements']);

    // Prepare SQL query to update job details
    $sql = "UPDATE jobs SET 
                job_name = ?, 
                job_location = ?, 
                preferredProgram = ?, 
                job_schedule = ?, 
                deadline = ?, 
                experience = ?, 
                job_description = ?, 
                job_responsibilities = ?, 
                job_requirements = ? 
            WHERE id = ? AND employer_email = ?";

    // Prepare and execute the statement
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("sssssssssss", 
        $job_name, 
        $job_location, 
        $preferred_program, 
        $job_schedule, 
        $deadline, 
        $experience, 
        $job_description, 
        $job_responsibilities, 
        $job_requirements, 
        $job_id,
        $_SESSION['email']
    );

    if ($stmt->execute()) {
        // Redirect to job list or success page
        header("Location: my-jobs.php?message=Job updated successfully");
    } else {
        echo "Error updating job: " . $stmt->error;
    }

    // Close the statement
    $stmt->close();
}

// Close the connection
$conn->close();
?>
