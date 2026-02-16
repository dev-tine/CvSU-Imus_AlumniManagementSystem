<?php
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "alumni_management";

$conn = new mysqli($servername, $username, $password, $dbname);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

if (isset($_POST['student_number']) && isset($_POST['first_name']) && isset($_POST['middle_name']) && isset($_POST['last_name']) && isset($_POST['dob'])) {
    $studentNumber = $conn->real_escape_string($_POST['student_number']);
    $firstName = $conn->real_escape_string($_POST['first_name']);
    $middleName = $conn->real_escape_string($_POST['middle_name']);
    $lastName = $conn->real_escape_string($_POST['last_name']);
    $dob = $conn->real_escape_string($_POST['dob']);

    $sql = "SELECT first_name, middle_name, last_name, birth_date FROM students WHERE student_number = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("s", $studentNumber);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows > 0) {
        $row = $result->fetch_assoc();
        $isValid = ($row['first_name'] === $firstName) &&
                   ($row['middle_name'] === $middleName) &&
                   ($row['last_name'] === $lastName) &&
                   ($row['birth_date'] === $dob);

        echo json_encode([
            'exists' => true,
            'valid' => $isValid
        ]);
    } else {
        echo json_encode([
            'exists' => false,
            'valid' => false
        ]);
    }

    $stmt->close();
}

$conn->close();
?>
