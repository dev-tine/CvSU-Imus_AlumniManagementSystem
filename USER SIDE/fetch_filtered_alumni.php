<?php
session_start();

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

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

$user_id = $_SESSION['user_id'];
$selectedProgram = $_POST['program'];

// Prepare and bind SQL statement
$sql = "SELECT id, first_name, last_name, profile_picture, program, email, phone_number, year_graduated 
        FROM users 
        WHERE status = 1 AND id != ? AND program = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("is", $user_id, $selectedProgram);
$stmt->execute();
$result = $stmt->get_result();

// Fetch results into an array
$rows = [];
while ($row = $result->fetch_assoc()) {
    $rows[] = $row;
}

$stmt->close();
$conn->close();

// Generate HTML for filtered rows
$html = '';
foreach ($rows as $alumni) {
    $html .= '<tr>';
    $html .= '<td><img src="../uploads/' . $alumni['profile_picture'] . '" style="border-radius: 50%;width: 50px; height:50px; object-fit: cover;"></td>';
    $html .= '<td><h6 class="fw-semibold" style="margin:0">' . $alumni['first_name'] . ' ' . $alumni['last_name'] . '</h6><span>Class of ' . $alumni['year_graduated'] . '</span></td>';
    $html .= '<td>' . $alumni['program'] . '</td>';
    $html .= '<td class="bi bi-envelope">' . $alumni['email'] . '<br><span class="bi bi-telephone">' . $alumni['phone_number'] . '</span></td>';
    $html .= '<td><button class="view-profile btn btn-primary">View</button></td>';
    $html .= '</tr>';
}

echo $html;
?>
