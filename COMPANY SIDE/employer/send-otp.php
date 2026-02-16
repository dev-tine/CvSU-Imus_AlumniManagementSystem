<?php
session_start();

// Enable error reporting for debugging
error_reporting(E_ALL);
ini_set('display_errors', 1);

require '../vendor/autoload.php';


// Check if the user is logged in by verifying if the session variables are set
if (!isset($_SESSION['user_id']) || !isset($_SESSION['email'])) {
    header("Location: ../login.php");
    exit();
}

// Use PHPMailer classes
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

// Generate a 4-digit OTP
$otp = rand(1000, 9999);

// Store the OTP in the session
$_SESSION['otp'] = $otp;

// Send the OTP to the user's email
$mail = new PHPMailer(true);
try {
    // Server settings

        $mail->isSMTP(); // Set mailer to use SMTP
        $mail->Host = 'smtp.gmail.com'; // Specify main and backup SMTP servers
        $mail->SMTPAuth = true; // Enable SMTP authentication
        $mail->Username = 'cvsuimus.alumniassoc@gmail.com'; // SMTP username
        $mail->Password = 'kwwy jeip tgbx ppea'; // SMTP password
        $mail->SMTPSecure = 'tls'; // Enable TLS encryption, `ssl` also accepted
        $mail->Port = 587; // TCP port to connect to

    // Recipients
    $mail->setFrom('cvsuimus.alumniassoc@gmail.com', 'CvSU Imus Alumni Association');
    $mail->addAddress($_SESSION['email']); // Send to the logged-in user's email

    // Content
    $mail->isHTML(true);
    $mail->Subject = 'Your OTP Code';
    $mail->Body = "Your OTP code is <b>$otp</b>";

    $mail->send();
    header("Location: change-password.php?status=otp-sent");
    exit();
} catch (Exception $e) {
    echo "Message could not be sent. Mailer Error: {$mail->ErrorInfo}";
}
?>
