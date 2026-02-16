<?php
session_start();

$error_message = '';
$success_message = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['verify'])) {
        $enteredOtp = $_POST['otp'];

        // Ensure OTP is set in the session
        if (isset($_SESSION['otp'])) {
            if ($enteredOtp == $_SESSION['otp']) {
                // Retrieve stored form data
                $form_data = $_SESSION['form_data'];
                $name = $form_data['name'];
                $established_in = $form_data['establishedIn'];
                $type = $form_data['type'];
                $city = $form_data['city'];
                $zip_code = $form_data['zipCode'];
                $country = $form_data['country'];
                $phone = $form_data['phone'];
                $website = $form_data['website'];
                $background = $form_data['background'];
                $password = password_hash($form_data['password'], PASSWORD_BCRYPT);
                $email = $form_data['email'];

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

                // Insert data into the database
                $sql = "INSERT INTO company (company_name, established_in, company_type, city, zip_code, country, phone_number, website, background, password, email, people, street, services, expertise) 
                        VALUES ('$name', '$established_in', '$type', '$city', '$zip_code', '$country', '$phone', '$website', '$background', '$password', '$email', NULL, NULL, NULL, NULL)";

                if ($conn->query($sql) === TRUE) {
                    $success_message = "Registration successful!";
                    // Clear OTP session
                    unset($_SESSION['otp']);
                    unset($_SESSION['email']);
                    unset($_SESSION['form_data']);
                    header('Location: login.php');
                    exit();
                } else {
                    $error_message = "Database Error: " . $conn->error;
                }
            } else {
                $error_message = "The OTP is incorrect!";
            }
        } else {
            $error_message = "The OTP is Expired.";
        }
    }
}

// Enable error reporting
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);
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
<meta name="author" content="Cvsu Imus | Company">
<link rel="shortcut icon" href="img/cvsu.png">
<link rel="stylesheet" type="text/css" href="bootstrap/css/bootstrap.min.css" media="screen">    
<link href="css/animate.css" rel="stylesheet">
<link href="css/main.css" rel="stylesheet">
<link href="css/component.css" rel="stylesheet">
<link rel="stylesheet" href="icons/linearicons/style.css">
<link rel="stylesheet" href="icons/font-awesome/css/font-awesome.min.css">
<link rel="stylesheet" href="icons/simple-line-icons/css/simple-line-icons.css">
<link rel="stylesheet" href="icons/ionicons/css/ionicons.css">
<link rel="stylesheet" href="icons/pe-icon-7-stroke/css/pe-icon-7-stroke.css">
<link rel="stylesheet" href="icons/rivolicons/style.css">
<link rel="stylesheet" href="icons/flaticon-line-icon-set/flaticon-line-icon-set.css">
<link rel="stylesheet" href="icons/flaticon-streamline-outline/flaticon-streamline-outline.css">
<link rel="stylesheet" href="icons/flaticon-thick-icons/flaticon-thick.css">
<link rel="stylesheet" href="icons/flaticon-ventures/flaticon-ventures.css">
<link href="css/style.css" rel="stylesheet">
<style>
    .floating-container {
        border: 1px solid #ddd;
        padding: 20px;
        border-radius: 8px;
        background-color: #f9f9f9;
        max-width: 600px; /* Adjust the maximum width */
        margin: 0 auto;  /* Center the container */
    }
    .form-group {
        margin-bottom: 15px;
    }
    .btn-register {
        display: block;
        margin: 20px auto; /* Center the button */
    }
    .success-message, .error-message {
        padding: 20px;
        border-radius: 8px;
        margin-top: 20px;
    }
    .success-message {
        border: 1px solid #28a745;
        background-color: #d4edda;
        color: #155724;
        text-align: center;
    }
    .error-message {
        border: 1px solid #dc3545;
        background-color: #f8d7da;
        color: #721c24;
        text-align: center;
    }
</style>
</head>
<body class="not-transparent-header">
    <div class="container-wrapper">
        <header id="header">
            <nav class="navbar navbar-default navbar-fixed-top navbar-sticky-function">
                <div class="container">
                    <div class="logo-wrapper">
                        <div class="logo">
                            <a href="./"><img src="img/logo1.png" alt="Logo" /></a>
                        </div>
                    </div>
                    <div class="nav-mini-wrapper" style="float: right;">
                        <ul class="nav-mini sign-in">
                            <li><a href="login.php">login</a></li>
                            <li><a data-toggle="modal" href="#registerModal">register</a></li>                      
                        </ul>
                    </div>
                </div>
                <div id="slicknav-mobile"></div>
            </nav>
        </header>
        <div class="main-wrapper">
            <div class="container"> <br><br><br><br><br><br>
                <div class="floating-container">
                    <h2 class="text-center">Verify OTP</h2>       
                    <?php if ($error_message): ?>
                        <div class="error-message"><?php echo htmlspecialchars($error_message); ?></div>
                    <?php endif; ?>
                    <?php if ($success_message): ?>
                        <div class="success-message"><?php echo htmlspecialchars($success_message); ?></div>
                    <?php endif; ?><br>
                    <form method="post" action="verify_otp.php">                    

                        <div class="form-group">                    


                            <label for="otp">Enter OTP</label>
                            <input type="text" id="otp" name="otp" class="form-control" required>
                        </div>
                        <button type="submit" name="verify" class="btn btn-primary btn-register">Verify OTP</button>                    


                    </form>

                </div>
            </div>
        </div>
    </div>
</body>
</html>
