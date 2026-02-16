<?php
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

// Load Composer's autoloader
require 'vendor/autoload.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Assuming you have sanitized and validated input data
    $replyMessage = $_POST["replyMessage"];
    $replyEmail = $_POST["replyEmail"];

    // Validate email
    if (!filter_var($replyEmail, FILTER_VALIDATE_EMAIL)) {
        echo "Invalid email format";
        exit;
    }

    // Sanitize inputs if not already done
    $replyMessage = htmlspecialchars($replyMessage);
    $replyEmail = filter_var($replyEmail, FILTER_SANITIZE_EMAIL);

    // SMTP configuration
    $smtpHost = 'smtp.gmail.com';
    $smtpPort = 587; // TLS port
    $smtpUsername = 'cvsuimus.alumniassoc@gmail.com';
    $smtpPassword = 'kwwy jeip tgbx ppea'; 

    // Create PHPMailer instance
    $mail = new PHPMailer(true);

    try {
        //Server settings
        $mail->isSMTP();
        $mail->Host = $smtpHost;
        $mail->SMTPAuth = true;
        $mail->Username = $smtpUsername;
        $mail->Password = $smtpPassword;
        $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
        $mail->Port = $smtpPort;

        //Recipients
        $mail->setFrom($smtpUsername, 'CvSU Imus Alumni Admin');
        $mail->addAddress($replyEmail); // Add a recipient

        // Content
        $mail->isHTML(true);
        $mail->Subject = 'Reply from CvSU Imus Alumni Admin';
        $mail->Body = $replyMessage;

        $mail->send();
        echo 'Reply sent successfully';
    } catch (Exception $e) {
        echo "Failed to send reply. Error: {$mail->ErrorInfo}";
    }
}
?>