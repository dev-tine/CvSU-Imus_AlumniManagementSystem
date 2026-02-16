<?php
require 'vendor/autoload.php'; // Include PHPMailer autoload.php file

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

// Function to generate a random token (you should use a secure method for generating tokens in a real application)
function generate_reset_token() {
    return bin2hex(random_bytes(32)); // Generates a 64-character hexadecimal token
}

// Check if the request method is POST and the action is to send reset link
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['action']) && $_POST['action'] === 'send_reset_link') {
    // Retrieve email
    $email = isset($_POST['email']) ? trim($_POST['email']) : '';

    // Validate email (basic validation)
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        http_response_code(400); // Bad request
        echo "Invalid email format";
        exit;
    }

    // Generate reset token and link
    $reset_token = generate_reset_token(); // Generate reset token
    $reset_link = "http://localhost/ALUMNI%20MANAGEMENT%20SYSTEM/USER%20SIDE/reset_password_form.html?token=" . urlencode($reset_token);

    $mail = new PHPMailer(true); // Passing `true` enables exceptions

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
        $mail->setFrom('your_email@example.com', 'Your Name');
        $mail->addAddress($email); // Add a recipient

        // Content
        $mail->isHTML(true); // Set email format to HTML
        $mail->Subject = 'Password Reset Link'; // Email subject
        $mail->Body = 'Click the following link to reset your password: <a href="' . $reset_link . '">Reset Password</a>';

        $mail->send(); // Send email
        echo "Reset link sent successfully."; // Success message

    } catch (Exception $e) {
        echo "Email could not be sent. Mailer Error: {$mail->ErrorInfo}";
    }
} else {
    http_response_code(405); // Method not allowed
    echo "Method not allowed or invalid action";
    exit;
}
?>