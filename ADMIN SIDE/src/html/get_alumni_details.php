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
    $sql = "SELECT * FROM users WHERE id = $id";
    $result = $conn->query($sql);

    if ($result->num_rows > 0) {
        $row = $result->fetch_assoc();
        // Display alumni details
        echo "<h5>Alumni ID: " . $row['id'] . "</h5>";
        echo "<p><strong>First Name:</strong> " . $row['first_name'] . "</p>";
        echo "<p><strong>Last Name:</strong> " . $row['last_name'] . "</p>";
        echo "<p><strong>Middle Name:</strong> " . $row['middle_name'] . "</p>";
        echo "<p><strong>Suffix:</strong> " . $row['suffix'] . "</p>";
        echo "<p><strong>Date of Birth:</strong> " . $row['dob'] . "</p>";
        echo "<p><strong>Marital Status:</strong> " . $row['marital_status'] . "</p>";
        echo "<p><strong>Gender:</strong> " . $row['gender'] . "</p>";
        echo "<p><strong>Family Name:</strong> " . $row['family_name'] . "</p>";
        echo "<p><strong>Student Number:</strong> " . $row['student_number'] . "</p>";
        echo "<p><strong>Program:</strong> " . $row['program'] . "</p>";
        echo "<p><strong>Year Graduated:</strong> " . $row['year_graduated'] . "</p>";
        echo "<p><strong>Admission Year:</strong> " . $row['admission_year'] . "</p>";
        echo "<p><strong>Major:</strong> " . $row['major'] . "</p>";
        echo "<p><strong>Present Employment:</strong> " . $row['present_employment'] . "</p>";
        echo "<p><strong>Email:</strong> " . $row['email'] . "</p>";
        echo "<p><strong>Profile Picture:</strong> <img src='" . $row['profile_picture'] . "' alt='Profile Picture' width='100'></p>";
        echo "<p><strong>Facebook:</strong> " . $row['facebook'] . "</p>";
        echo "<p><strong>Instagram:</strong> " . $row['instagram'] . "</p>";
        echo "<p><strong>LinkedIn:</strong> " . $row['linkedin'] . "</p>";
        echo "<p><strong>Telegram:</strong> " . $row['telegram'] . "</p>";
        echo "<p><strong>WhatsApp:</strong> " . $row['whatsapp'] . "</p>";
        echo "<p><strong>Status:</strong> " . $row['status'] . "</p>";
        echo "<p><strong>Created At:</strong> " . $row['created_at'] . "</p>";
        echo "<p><strong>Address:</strong> " . $row['address'] . "</p>";
        echo "<p><strong>Phone Number:</strong> " . $row['phone_number'] . "</p>";
        echo "<p><strong>Resume:</strong> <a href='" . $row['resume'] . "' target='_blank'>View Resume</a></p>";
    } else {
        echo "No details found.";
    }
}

// Close connection
$conn->close();
?>
