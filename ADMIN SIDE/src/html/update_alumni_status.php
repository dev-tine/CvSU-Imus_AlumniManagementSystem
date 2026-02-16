<?php
// Database connection (assuming you already have this setup)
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

// Check if ID and status parameters are provided
if(isset($_POST['id']) && isset($_POST['status'])) {
    // Sanitize input to prevent SQL injection
    $id = intval($_POST['id']);
    $status = intval($_POST['status']);

    // Update SQL query
    $sql_update = "UPDATE users SET status = $status WHERE id = $id";

    if ($conn->query($sql_update) === TRUE) {
        // Optionally, handle decline reason if included in the request
        if(isset($_POST['reason'])) {
            $reason = $conn->real_escape_string($_POST['reason']);
            // Insert into decline_reasons table or handle as needed
            // Example: $sql_insert_reason = "INSERT INTO decline_reasons (user_id, reason) VALUES ($id, '$reason')";
        }
        echo "Success";
    } else {
        echo "Error updating record: " . $conn->error;
    }
} else {
    echo "ID or status parameter not provided";
}

// Close database connection
$conn->close();
?>