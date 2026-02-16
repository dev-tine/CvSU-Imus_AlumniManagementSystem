<?php
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require 'vendor/autoload.php';

// Establish database connection
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "alumni_management"; // Replace with your actual database name

$conn = new mysqli($servername, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Retrieve form data
    $fullName = $_POST['fullName'];
    $email = $_POST['email'];
    $coverLetter = $_POST['coverLetter'];
    $jobId = $_POST['jobId'];
    $jobPosition = $_POST['jobPosition'];

    // Retrieve file (resume)
    $resume = $_FILES['resume'];

    // Check if the user has already applied for this job
    session_start();
    if (!isset($_SESSION['user_id'])) {
        echo "User not logged in.";
        exit();
    }
    $user_id = $_SESSION['user_id'];

    if (hasUserApplied($user_id, $jobId, $conn)) {
        echo "You have already applied for this job.";
        exit();
    }

    // Initialize PHPMailer
    $mail = new PHPMailer(true);

    try {
        // Server settings
        $mail->isSMTP();
        $mail->Host = 'smtp.gmail.com'; // Set the SMTP server to send through
        $mail->SMTPAuth = true;
        $mail->Username = 'cvsuimus.alumniassoc@gmail.com'; // SMTP username
        $mail->Password = 'kwwy jeip tgbx ppea'; // SMTP password
        $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
        $mail->Port = 587;

        // Recipients
        $mail->setFrom($email, 'CvSU Imus Alumni Association');

        // Fetch employer email based on jobId
        $employerEmail = fetchEmployerEmail($conn, $jobId);
        if (!$employerEmail) {
            throw new Exception('Employer email not found for job ID ' . $jobId);
        }
        $mail->addAddress($employerEmail); // Add employer's email as recipient

        // Attachments
        $mail->addAttachment($resume['tmp_name'], $resume['name']); // Add resume attachment

        // Content
        $mail->isHTML(true);
        $mail->Subject = 'Job Application for Job Position: ' . $jobPosition;
        $mail->Body = '<h2>Applicant Details: </h2><p>Full Name: ' . $fullName . '</p><p>Email: ' . $email . '</p><p>Cover Letter: ' . $coverLetter . '</p>';

        // Send the email
        $mail->send();
        echo 'Application has been sent successfully!';

        // Insert application details into the database
        $stmt = $conn->prepare("INSERT INTO applications (user_id, job_id) VALUES (?, ?)");
        $stmt->bind_param("ii", $user_id, $jobId); // Assuming user_id is stored in session
        $stmt->execute();
        $stmt->close();
        
    } catch (Exception $e) {
        echo "Message could not be sent. Mailer Error: {$mail->ErrorInfo}";
    }
}

// Function to check if the user has already applied for a job
function hasUserApplied($user_id, $job_id, $conn) {
    $stmt = $conn->prepare("SELECT COUNT(*) AS count FROM applications WHERE user_id = ? AND job_id = ?");
    $stmt->bind_param("ii", $user_id, $job_id);
    $stmt->execute();
    $result = $stmt->get_result();
    $row = $result->fetch_assoc();
    $stmt->close();
    return $row['count'] > 0;
}

// Function to fetch employer email based on job ID
function fetchEmployerEmail($conn, $jobId) {
    $stmt = $conn->prepare("SELECT employer_email FROM jobs WHERE id = ?");
    $stmt->bind_param("i", $jobId);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows > 0) {
        $row = $result->fetch_assoc();
        return $row['employer_email'];
    } else {
        return false;
    }
}
?>
