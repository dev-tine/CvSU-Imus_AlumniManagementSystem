<?php
require 'vendor/autoload.php'; // Include necessary dependencies

// Database connection
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "alumni_management";

try {
    $conn = new PDO("mysql:host=$servername;dbname=$dbname", $username, $password);
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch(PDOException $e) {
    die("Could not connect to the database: " . $e->getMessage());
}

// Check if the request method is POST and the action is to reset password
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['action']) && $_POST['action'] === 'reset_password') {
    // Retrieve POST parameters
    $email = isset($_POST['email']) ? trim($_POST['email']) : '';
    $new_password = isset($_POST['new_password']) ? trim($_POST['new_password']) : '';
    $confirm_new_password = isset($_POST['confirm_new_password']) ? trim($_POST['confirm_new_password']) : '';
    $otp = isset($_POST['otp']) ? trim($_POST['otp']) : '';

    // Error array to store validation errors
    $errors = [];

    // Validate email
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors['email'] = "Invalid email format";
    }

    if (empty($errors)) {
        try {
            $stmt = $conn->prepare("SELECT * FROM password_resets WHERE email = :email AND otp = :otp AND expiration >= NOW()");
            $stmt->bindParam(':email', $email);
            $stmt->bindParam(':otp', $otp);
            $stmt->execute();
            $resetRequest = $stmt->fetch(PDO::FETCH_ASSOC);

            if (!$resetRequest) {
                echo json_encode(array("error" => "Invalid OTP or expired token"));
                exit;
            }

            // If valid, hash the new password
            $hashed_password = password_hash($new_password, PASSWORD_DEFAULT);

            // Update the user's password
            $stmt = $conn->prepare("UPDATE users SET password = :password WHERE LOWER(email) = LOWER(:email)");
            $stmt->bindParam(':password', $hashed_password);
            $stmt->bindParam(':email', $email);
            $stmt->execute();

            if ($stmt->rowCount() > 0) {
                // Delete the used reset request
                $stmt = $conn->prepare("DELETE FROM password_resets WHERE email = :email");
                $stmt->bindParam(':email', $email);
                $stmt->execute();

                echo json_encode(array("message" => "Password updated successfully"));
            } else {
                echo json_encode(array("error" => "No records updated. Email not found"));
            }
        } catch(PDOException $e) {
            echo json_encode(array("error" => "Error updating password: " . $e->getMessage()));
        }
    } else {
        echo json_encode(array("error" => "Validation failed", "errors" => $errors));
    }
} else {
    http_response_code(405); // Method not allowed
    echo json_encode(array("error" => "Method not allowed or invalid action"));
    exit;
}
?>
