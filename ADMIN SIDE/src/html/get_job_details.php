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

if (isset($_GET['id'])) {
    $id = $_GET['id'];
    $sql = "SELECT * FROM jobs WHERE id = $id";
    $result = $conn->query($sql);

    if ($result->num_rows > 0) {
        $row = $result->fetch_assoc();
        // Display job details
        echo "<h4>" . $row['job_name'] . " - " . $row['companyName'] . "</h4>";
        echo "<h6>Job ID: " . $row['id'] . "</h6><br>";
        echo "<p><strong>Employer First Name:</strong> " . $row['employer_first_name'] . "</p>";
        echo "<p><strong>Employer Last Name:</strong> " . $row['employer_last_name'] . "</p>";
        echo "<p><strong>Employer Phone Number:</strong> " . $row['employer_phone'] . "</p>";
        echo "<p><strong>Employer Email:</strong> " . $row['employer_email'] . "</p>";
        echo "<p><strong>Job Location:</strong> " . $row['job_location'] . "</p>";
        echo "<p><strong>Job Schedule:</strong> " . $row['job_schedule'] . "</p>";
        echo "<p><strong>Job Description:<br></strong> " . $row['job_description'] . "</p>";
        echo "<p><strong>Job Responsibilities:<br></strong> " . nl2br(htmlspecialchars($row['job_responsibilities'])) . "</p>";
        echo "<p><strong>Job Requirements:<br></strong> " . nl2br(htmlspecialchars($row['job_requirements'])) . "</p>";
        echo "<p><strong>Preferred Program:</strong> " . $row['preferredProgram'] . "</p>";
        echo "<p><strong>Submission Date:</strong> " . $row['submission_date'] . "</p>";
        echo "<p><strong>Status:</strong> " . $row['status'] . "</p>";

        // Conditionally display reason for decline
        if ($row['status'] === 'declined') {
            echo "<p><strong>Reason for Decline:</strong> " . $row['reason_for_decline'] . "</p>";
        }
    } else {
        echo "No details found.";
    }
}


// Close connection
$conn->close();
?>
