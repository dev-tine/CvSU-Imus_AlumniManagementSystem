<?php
require 'vendor/autoload.php'; // Load PHPMailer

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

session_start();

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

// Initialize response variable
$response = '';

// Check if email is set
if (isset($_POST['email'])) {
    $email = $_POST['email'];

    // Generate OTP and set expiration time
    $otp = rand(100000, 999999);
    $otp_expiration = time() + (10 * 60); // 10 minutes in seconds

    // Store OTP, email, and expiration time in session
    $_SESSION['otp'] = $otp;
    $_SESSION['otp_expiration'] = $otp_expiration;
    $_SESSION['email'] = $email;

    // Create reset password link
    $reset_link = "http://localhost/ALUMNI%20MANAGEMENT%20SYSTEM/COMPANY%20SIDE/reset-password.php?email=" . urlencode($email) . "&otp=" . urlencode($otp);

    // Send OTP and reset link via email
    $mail = new PHPMailer(true);
    try {
        $mail->isSMTP();
        $mail->Host = 'smtp.gmail.com';
        $mail->SMTPAuth = true;
        $mail->Username = 'cvsuimus.alumniassoc@gmail.com'; // SMTP username
        $mail->Password = 'kwwy jeip tgbx ppea'; // SMTP password
        $mail->SMTPSecure = 'tls';
        $mail->Port = 587;

        $mail->setFrom('cvsuimus.alumniassoc@gmail.com', 'CvSU Imus Alumni Association');
        $mail->addAddress($email);
        $mail->isHTML(true);
        $mail->Subject = 'Password Reset Request';
        $mail->Body    = "To reset your password, please use the following OTP: <br><br>" .
                         "<strong>OTP: $otp</strong><br><br>" .
                         "You can also reset your password by clicking the following " .
                         "<a href='" . $reset_link . "' style='text-decoration: underline;'>reset link</a>.<br><br>" .
                         "If you did not request this password reset, please ignore this email.";

        $mail->send();
        $response = 'OTP and reset link sent';
    } catch (Exception $e) {
        $response = 'Message could not be sent. Mailer Error: ' . $mail->ErrorInfo;
    }
}

echo $response;
?>
