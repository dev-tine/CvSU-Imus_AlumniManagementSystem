<?php
session_start();

// Enable error reporting for debugging
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Check if the user is logged in
if (!isset($_SESSION['user_id']) || !isset($_SESSION['email'])) {
    header("Location: ../login.php");
    exit();
}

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

// Get the logged-in user's email
$user_email = $_SESSION['email'];

// Fetch current data from the company table where the email matches the logged-in user
$sql = "SELECT * FROM company WHERE email = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("s", $user_email);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows > 0) {
    $company = $result->fetch_assoc();
} else {
    echo "No company data found for this user.";
    exit();
}

// Include Composer autoload file
require '../vendor/autoload.php';

// Use PHPMailer classes
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

// Handle OTP sending
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['send_otp'])) {
    // Generate a random OTP
    $_SESSION['otp'] = rand(1000, 9999);

    // Send OTP via email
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
        $mail->addAddress($user_email);

        $mail->isHTML(true);
        $mail->Subject = 'Your OTP Code';
        $mail->Body    = 'Your OTP code is: ' . $_SESSION['otp'];

        $mail->send();
        header("Location: change-password.php?status=otp-sent");
        exit();
    } catch (Exception $e) {
        echo "Message could not be sent. Mailer Error: {$mail->ErrorInfo}";
    }
}

// Handle OTP verification
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['otp'])) {
    if ($_POST['otp'] == $_SESSION['otp']) {
        $_SESSION['otp_verified'] = true;
        header("Location: change-password.php?status=otp-verified");
        exit();
    } else {
        header("Location: change-password.php?error=invalid-otp");
        exit();
    }
}

// Handle password change
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['password'])) {
    if (!isset($_SESSION['otp_verified']) || !$_SESSION['otp_verified']) {
        header("Location: change-password.php?error=otp-required");
        exit();
    }

    $password = $_POST['password'];
    $confirm_password = $_POST['confirmpassword'];

    if ($password != $confirm_password) {
        header("Location: change-password.php?error=password-mismatch");
        exit();
    }

    $hashed_password = password_hash($password, PASSWORD_DEFAULT);
    
    // Prepare and execute the update statement
    $stmt_update = $conn->prepare("UPDATE company SET password=? WHERE email=?");
    if ($stmt_update === false) {
        die("Prepare failed: " . $conn->error);
    }

    $stmt_update->bind_param("ss", $hashed_password, $user_email);

    if ($stmt_update->execute() === false) {
        die("Execute failed: " . $stmt_update->error);
    } else {
        echo "Password updated successfully."; // Debugging line
    }

    $stmt_update->close();

    // Clear OTP session variables
    unset($_SESSION['otp']);
    unset($_SESSION['otp_verified']);

    header("Location: change-password.php?status=password-updated");
    exit();
}

$conn->close();
?>


<!doctype html>
<html lang="en">
<head>
<meta charset="utf-8">
<meta http-equiv="X-UA-Compatible" content="IE=edge">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>CvSU Imus - COMPANY</title>
<meta name="description" content="Online Job Management / Job Portal" />
<meta name="keywords" content="job, work, resume, applicants, application, employee, employer, hire, hiring, human resource management, hr, online job management, company, worker, career, recruiting, recruitment" />
<meta name="author" content="BwireSoft">
<link rel="shortcut icon" href="../img/cvsu.png">
<link rel="stylesheet" type="text/css" href="../bootstrap/css/bootstrap.min.css" media="screen">    
<link href="../css/animate.css" rel="stylesheet">
<link href="../css/main.css" rel="stylesheet">
<link href="../css/component.css" rel="stylesheet">
<link rel="stylesheet" href="../icons/linearicons/style.css">
<link rel="stylesheet" href="../icons/font-awesome/css/font-awesome.min.css">
<link rel="stylesheet" href="../icons/simple-line-icons/css/simple-line-icons.css">
<link rel="stylesheet" href="../icons/ionicons/css/ionicons.css">
<link rel="stylesheet" href="../icons/pe-icon-7-stroke/css/pe-icon-7-stroke.css">
<link rel="stylesheet" href="../icons/rivolicons/style.css">
<link rel="stylesheet" href="../icons/flaticon-line-icon-set/flaticon-line-icon-set.css">
<link rel="stylesheet" href="../icons/flaticon-streamline-outline/flaticon-streamline-outline.css">
<link rel="stylesheet" href="../icons/flaticon-thick-icons/flaticon-thick.css">
<link rel="stylesheet" href="../icons/flaticon-ventures/flaticon-ventures.css">
<link href="../css/style.css" rel="stylesheet">
</head>

<body class="not-transparent-header">
<div class="container-wrapper">
<header id="header">
<nav class="navbar navbar-default navbar-fixed-top navbar-sticky-function">
    <div class="container">
        <div class="logo-wrapper">
            <div class="logo">
                <a href="index.php"><img src="../img/logo1.png" alt="Logo" /></a>
            </div>
        </div>
        <div class="nav-mini-wrapper" style="float: right;">
            <ul class="nav-mini sign-in">
                <li><a href="../logout.php">Logout</a></li>
                <li><a href="./">Profile</a></li>
            </ul>
        </div>
    </div>
    <div id="slicknav-mobile"></div>
</nav>
</header>

<div class="main-wrapper">
    <div class="breadcrumb-wrapper">
        <div class="container">
            <ol class="breadcrumb-list booking-step">
                <li><a href="../">Company</a></li>
                <li><span>Change Password</span></li>
            </ol>
        </div>
    </div>

    <div class="admin-container-wrapper">
        <div class="container">
            <div class="GridLex-gap-15-wrappper">
                <div class="GridLex-grid-noGutter-equalHeight">
				<div class="GridLex-col-3_sm-4_xs-12">
                                <div class="admin-sidebar">
                                    <div class="admin-user-item for-employer">
                                    <div class="image">
                                        <?php if (!empty($company['company_logo'])): ?> 
                                            <img src="<?= htmlspecialchars($company['company_logo']) ?>" alt="Company Logo" style="max-width: 150px; max-height: 150px;object-fit: cover;">
                                        <?php else: ?>
                                            <center>No Logo Available</center><br>
                                        <?php endif; ?>
                                    </div>
                                        <h4><b><?= !empty($company['company_name']) ? htmlspecialchars($company['company_name']) : '--' ?></b></h4>
                                    </div>
                                    <div class="admin-user-action text-center">
                                        <a href="post-job.php" class="btn btn-primary btn-sm btn-inverse">Post a Job</a>
                                    </div>
                                    <ul class="admin-user-menu clearfix">
                                        <li>
                                            <a href="./"><i class="fa fa-user"></i> Profile</a>
                                        </li>
                                        <li  class="active">
                                            <a href="change-password.php"><i class="fa fa-key"></i> Change Password</a>
                                        </li>
                                        
                                        <li>
                                            <a href="my-jobs.php"><i class="fa fa-bookmark"></i> Posted Jobs</a>
                                        </li>
                                        <li>
                                            <a href="../logout.php"><i class="fa fa-sign-out"></i> Logout</a>
                                        </li>
                                    </ul>
                                </div>
                            </div>
                    <div class="GridLex-col-9_sm-8_xs-12">
                        <div class="admin-content-wrapper">
                            <div class="admin-section-title">
                                <h2 style="text-transform: uppercase;">Change Password</h2>
                            </div>
                            <!-- OTP Form -->
                            <form name="otp-form" class="post-form-wrapper" action="change-password.php" method="POST">
                                <div class="row gap-20">
                                    <?php 
                                    if (isset($_GET['status']) && $_GET['status'] == 'otp-sent') {
                                        echo '<div class="col-sm-12"><div class="alert alert-success">OTP has been sent to your email.</div></div>';
                                    }
                                    if (isset($_GET['error']) && $_GET['error'] == 'invalid-otp') {
                                        echo '<div class="col-sm-12"><div class="alert alert-danger">Incorrect OTP. Please try again.</div></div>';
                                    }
                                    if (isset($_GET['error']) && $_GET['error'] == 'password-mismatch') {
                                        echo '<div class="col-sm-12"><div class="alert alert-danger">Passwords do not match. Please try again.</div></div>';
                                    }
                                    if (isset($_GET['error']) && $_GET['error'] == 'otp-required') {
                                        echo '<div class="col-sm-12"><div class="alert alert-danger">Please verify your OTP before changing your password.</div></div>';
                                    }
                                    if (isset($_GET['status']) && $_GET['status'] == 'password-updated') {
                                        echo '<div class="col-sm-12"><div class="alert alert-success">Password has been updated successfully.</div></div>';
                                    }
                                    if (isset($_GET['status']) && $_GET['status'] == 'otp-verified') {
                                        echo '<div class="col-sm-12"><div class="alert alert-success">OTP has been verified. You can now change your password.</div></div>';
                                    }
                                    ?>
 <div class="col-sm-10 col-md-6">
  <div class="form-group">
      <label>OTP</label>
      <div style="display: flex;">
      <input type="text" class="form-control" name="otp" required placeholder="Enter the OTP sent to your email"> &nbsp;
      <button type="submit" class="btn btn-primary">Verify OTP</button> 
      </div>
  </div>
                                    <div class="col-sm-6 col-md-4">
                                        <div class="form-group">
         
                                        </div>
                                    </div>
                                </div>
                            </form>

                            <!-- Send OTP Form -->
                            <form name="send-otp-form" class="post-form-wrapper" action="change-password.php" method="POST">
                                <div class="row gap-20" >
                                    <div class="col-sm-12">
                                        <div class="form-group">
                                            <button type="submit" name="send_otp" class="btn btn-primary" style="margin-left:10px; margin-top:-20px">Send OTP</button>
                                        </div>
                                    </div>
                                </div>
                            </form>

                            <!-- Password Change Form -->
                            <?php if (isset($_SESSION['otp_verified']) && $_SESSION['otp_verified']) : ?>
                            <form name="password-form" class="post-form-wrapper" action="change-password.php" method="POST">
                                <div class="row gap-20">
                                    <div class="col-sm-6 col-md-4">
                                        <div class="form-group">
                                            <label>New Password</label>
                                            <input type="password" class="form-control" name="password" required placeholder="Enter new password">
                                        </div>
                                    </div>
                                    <div class="col-sm-6 col-md-4">
                                        <div class="form-group">
                                            <label>Confirm New Password</label>
                                            <input type="password" class="form-control" name="confirmpassword" required placeholder="Confirm new password">
                                        </div>
                                    </div>
                                    <div class="col-sm-12">
                                        <div class="form-group">
                                            <button type="submit" class="btn btn-primary">Change Password</button>
                                        </div>
                                    </div>
                                </div>
                            </form>
                            <?php endif; ?>

                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
</body>
</html>