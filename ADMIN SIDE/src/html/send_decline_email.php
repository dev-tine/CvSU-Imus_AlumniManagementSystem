<?php
// Import PHPMailer classes into the global namespace
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

// Load Composer's autoloader
require 'vendor/autoload.php';

// Database connection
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

// Get data from AJAX request
$id = $_POST['id'];
$reason = $_POST['reason'];

// Get alumni email address
$sql = "SELECT email FROM users WHERE id = $id";
$result = $conn->query($sql);

if ($result && $result->num_rows > 0) {
    $alumni = $result->fetch_assoc();
    $email = $alumni['email'];

    // Create a new PHPMailer instance
    $mail = new PHPMailer(true);

    try {
        // Server settings
        $mail->isSMTP();                                        // Send using SMTP
        $mail->Host       = 'smtp.gmail.com';                 // Set the SMTP server to send through
        $mail->SMTPAuth   = true;                               // Enable SMTP authentication
        $mail->Username   = 'cvsuimus.alumniassoc@gmail.com';           // SMTP username
        $mail->Password   = 'kwwy jeip tgbx ppea';              // SMTP password
        $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;     // Enable TLS encryption; `PHPMailer::ENCRYPTION_SMTPS` encouraged
        $mail->Port       = 587;                                // TCP port to connect to

        // Recipients
        $mail->setFrom('your_email@example.com', 'CvSU Imus Alumni Association');
        $mail->addAddress($email);                              // Add a recipient

        // Content
        $mail->isHTML(true);                                    // Set email format to HTML
        $mail->Subject = 'Alumni Application Declined';
        $mail->Body    = "Dear Alumni,<br><br>Your application has been declined for the following reason:<br><br>$reason<br><br>Best regards,<br>CvSU Imus Alumni Association";

        $mail->send();
        echo 'Decline email sent successfully';
    } catch (Exception $e) {
        echo "Decline email could not be sent. Mailer Error: {$mail->ErrorInfo}";
    }
} else {
    echo "Alumni email not found.";
}

// Close the database connection
$conn->close();
?>