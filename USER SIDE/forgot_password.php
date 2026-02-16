<?php
session_start(); // Start the session

require 'vendor/autoload.php'; // Adjust the path as per your project structure

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

// Database connection
$host = 'localhost'; // Your database host
$dbname = 'alumni_management'; // Your database name
$username = 'root'; // Your database username
$password = ''; // Your database password

try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8mb4", $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    die("Could not connect to the database: " . $e->getMessage());
}

// Check if form is submitted
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Generate a random token
    $token = bin2hex(random_bytes(32));
    
    // Set the correct timezone
date_default_timezone_set('Asia/Manila'); // Adjust this to your local timezone

    // Generate a random OTP
    $otp = random_int(100000, 999999);

    // Assuming you have sanitized and validated the email input
    $email = $_POST['email'];

    // Store the token, OTP, and expiration time (15 minutes from now) in the database
    $expiration_time = date("Y-m-d H:i:s", strtotime("+15 minutes"));
    // Assuming you have a table named 'password_resets' with columns 'email', 'token', 'otp', and 'expiration'
    $stmt = $pdo->prepare("INSERT INTO password_resets (email, token, otp, expiration) VALUES (?, ?, ?, ?)");
    $stmt->execute([$email, $token, $otp, $expiration_time]);

    // Send the token and OTP to the user via email using PHPMailer
    $mail = new PHPMailer(true); // Passing true enables exceptions

    try {
        //Server settings
        $mail->SMTPDebug = 0; // Set to 2 for detailed debugging
        $mail->isSMTP();
        $mail->Host = 'smtp.gmail.com'; // Specify main and backup SMTP servers
        $mail->SMTPAuth = true; // Enable SMTP authentication
        $mail->Username = 'cvsuimus.alumniassoc@gmail.com'; // SMTP username
        $mail->Password = 'kwwy jeip tgbx ppea'; // SMTP password
        $mail->SMTPSecure = 'tls'; // Enable TLS encryption, `ssl` also accepted
        $mail->Port = 587; // TCP port to connect to

        //Recipients
        $mail->setFrom('your-email@example.com', 'CvSU Imus Alumni Association'); // Sender's email and name
        $mail->addAddress($email); // Recipient's email

        // Content
        $mail->isHTML(true); // Set email format to HTML
        $mail->Subject = 'Password Reset'; // Email subject
        $mail->Body    = 'Use the following link to reset your password: <a href="http://localhost/ALUMNI%20MANAGEMENT%20SYSTEM/USER%20SIDE/reset_password_form.html?token=' . $token . '">Reset Password</a><br><br>Your OTP is: ' . $otp . '<br><br>Please note that this link will expire in 15 minutes.'; // Email body in HTML format
        $mail->AltBody = 'Use the following link to reset your password: http://localhost/ALUMNI%20MANAGEMENT%20SYSTEM/USER%20SIDE/reset_password_form.html?token=' . $token . ' Your OTP is: ' . $otp . '. Please note that this link will expire in 15 minutes.'; // Plain text alternative if HTML is not supported

        $mail->send();
        $_SESSION['success_message'] = "Password reset link and OTP sent to your email.";
        header("Location: login.php"); // Redirect to login page after sending email
        exit();
    } catch (Exception $e) {
        $_SESSION['error_message'] = "Message could not be sent. Mailer Error: {$mail->ErrorInfo}";
    }
}
?>
