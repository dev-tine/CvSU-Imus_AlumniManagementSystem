<?php
// Database connection parameters
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "alumni_management";

// Function to open database connection
function open_database_connection() {
    global $servername, $username, $password, $dbname;

    // Create connection
    $conn = new mysqli($servername, $username, $password, $dbname);

    // Check connection
    if ($conn->connect_error) {
        die("Connection failed: " . $conn->connect_error);
    }

    return $conn;
}
?>
