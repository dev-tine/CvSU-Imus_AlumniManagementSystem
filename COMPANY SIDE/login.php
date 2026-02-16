<?php
// Start the session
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

// Initialize error message variable
$_SESSION['error_message'] = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Get form data
    $email = $_POST['email'];
    $password = $_POST['password'];

    // Prepare and bind
    $stmt = $conn->prepare("SELECT id, password FROM company WHERE email = ?");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $stmt->store_result();

    if ($stmt->num_rows > 0) {
        // Bind result variables
        $stmt->bind_result($user_id, $hashed_password);
        $stmt->fetch();

        // Verify password
        if (password_verify($password, $hashed_password)) {
            // Set session variables
            $_SESSION['user_id'] = $user_id;
            $_SESSION['email'] = $email;

            // Redirect to employer/index.php
            header("Location: employer/index.php");
            exit();
        } else {
            $_SESSION['error_message'] = "Invalid password.";
        }
    } else {
        $_SESSION['error_message'] = "No account found with that email address.";
    }

    $stmt->close();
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
<meta name="viewport" content="width=device-width, initial-scale=1, maximum-scale=1">
<meta property="og:image" content="http://example.com/img/cvsu1.jpg" />
<meta property="og:image:secure_url" content="https://example.com/img/cvsu1.jpg" />
<meta property="og:image:type" content="image/jpeg" />
<meta property="og:image:width" content="500" />
<meta property="og:image:height" content="300" />
<meta property="og:image:alt" content="Nightingale Jobs" />
<meta property="og:description" content="Online Job Management / Job Portal" />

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
            
            <div id="registerModal" class="modal fade login-box-wrapper" tabindex="-1" style="display: none;" data-backdrop="static" data-keyboard="false" data-replace="true">
                
                <div class="modal-header">
                    <button type="button" class="close" data-dismiss="modal" aria-hidden="true">&times;</button>
                    <h4 class="modal-title text-center">Create your account for free</h4>
                </div>
                
                <div class="modal-body">
                
                    <div class="row gap-20">
                    
                        <div class="col-sm-12 col-md-12">
                            <a href="register.php?p=Employer" class="btn btn-facebook btn-block mb-5-xs">Register as Employer</a>
                        </div>
                    </div>
                
                </div>
                
                <div class="modal-footer text-center">
                    <button type="button" data-dismiss="modal" class="btn btn-primary btn-inverse">Close</button>
                </div>
                
            </div>

        </header>

        <div class="main-wrapper">

            <div class="breadcrumb-wrapper">
                
                <div class="container">
                
                    <ol class="breadcrumb-list">
                        <li><a href="./">Home</a></li>
                        <li><span>Access your account</span></li>
                    </ol>
                    
                </div>
                
            </div>

            <div class="login-container-wrapper">    
                <div class="container">
                
                    <div class="row">
                    
                        <div class="col-md-10 col-md-offset-1">
                        
                            <div class="row">

                                <div class="col-sm-6 col-sm-offset-3">
                                
                                <form name="frm" action="login.php" method="POST" autocomplete="off">
                                        <div class="login-box-wrapper">
                                        <div class="modal-header">
                                            <h3 class="modal-title text-center" style="text-transform: uppercase;">company login</h3>
                                        </div>
                                            
                                            
                                            
                                            <div class="modal-body">
                                                <div class="row gap-20">
                                                <?php if (!empty($_SESSION['error_message'])): ?>
                                                <div class="alert alert-danger text-center" style="color: #b94a48; background-color: #f2dede; border-color: #ebccd1;">
                                                    <?php echo htmlspecialchars($_SESSION['error_message']); ?>
                                                </div>
                                                <?php $_SESSION['error_message'] = ''; // Clear the message after displaying ?>
                                            <?php endif; ?>
                                                    <div class="col-sm-12 col-md-12">
                                                        <div class="form-group">
                                                            <label>Email Address</label>
                                                            <input class="form-control" placeholder="Enter your email address" name="email" required type="text">
                                                        </div>
                                                    </div>
                                                    <div class="col-sm-12 col-md-12">
                                                        <div class="form-group">
                                                            <label>Password</label>
                                                            <div style="position: relative;">
            <input class="form-control" placeholder="Enter your password" name="password" required type="password" id="password" style="padding-right: 40px;">
            <i class="fa fa-eye" id="toggleEye" onclick="togglePasswordVisibility()" style="position: absolute; right: 10px; top: 50%; transform: translateY(-50%); cursor: pointer;"></i>
        </div>
                                                        </div>
                                                    </div>
                                                    <div class="col-sm-12 col-md-12">
                                                        <div class="login-box-link-action">
                                                            <a data-toggle="modal" onclick="reset_text()" href="#forgotPasswordModal">Forgot password?</a>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="modal-footer text-center">
                                                <button type="submit" class="btn btn-primary">Login</button>
                                            </div>
                                        </div>
                                    </form>

                                    <script>
function togglePasswordVisibility() {
    const passwordField = document.getElementById('password');
    const toggleEye = document.getElementById('toggleEye');

    if (passwordField.type === 'password') {
        passwordField.type = 'text';
        toggleEye.classList.remove('fa-eye');
        toggleEye.classList.add('fa-eye-slash');
    } else {
        passwordField.type = 'password';
        toggleEye.classList.remove('fa-eye-slash');
        toggleEye.classList.add('fa-eye');
    }
}
</script>



                                <div id="forgotPasswordModal" class="modal fade login-box-wrapper" tabindex="-1" style="display: none;" data-backdrop="static" data-keyboard="false" data-replace="true">
                
                                    <div class="modal-header">
                                        <button type="button" class="close" data-dismiss="modal" aria-hidden="true">&times;</button>
                                        <h4 class="modal-title text-center">Restore your forgotten password</h4>
                                    </div>

                                    <div class="modal-body">
                                        <div class="row gap-20">
                                            
                                            <div class="col-sm-12 col-md-12">
                                                <p class="mb-20">Enter the email address associated to your account, we will send you the link to reset your password</p>
                                            </div>
                                            
                                            <div class="col-sm-12 col-md-12">
                                       
                                                <div class="form-group"> 

                                                    <label>Email Address</label>
                                                    <input id="mymail" autocomplete="off" name="email" class="form-control" placeholder="Enter your email address" type="email" required> 
                                                </div>
                                            
                                            </div>

                                            <div class="col-sm-12 col-md-12">
                                                <div class="login-box-box-action">
                                                    Return to <a data-dismiss="modal">Log-in</a>
                                                    <p id="data"></p>
                                                </div>
                                                
                                            </div>
                                            
                                        </div>
                                    </div>
                                    
                                    <div class="modal-footer text-center">
                                        <button onclick="update(mymail.value)" type="submit" class="btn btn-primary">Restore</button>
                                        <button type="button" data-dismiss="modal" class="btn btn-primary btn-inverse">Close</button>
                                    </div>
                            
                                </div>
                                
                                </div>
                            
                            </div>
                            
                        </div>
                        
                    </div>
                    
                </div>
            
            </div>
            
        </div>

    </div> 

<div id="back-to-top">
   <a href="#"><i class="ion-ios-arrow-up"></i></a>
</div>

<script type="text/javascript" src="js/jquery-1.11.3.min.js"></script>
<script type="text/javascript" src="js/jquery-migrate-1.2.1.min.js"></script>
<script type="text/javascript" src="bootstrap/js/bootstrap.min.js"></script>
<script type="text/javascript" src="js/bootstrap-modalmanager.js"></script>
<script type="text/javascript" src="js/bootstrap-modal.js"></script>
<script type="text/javascript" src="js/smoothscroll.js"></script>
<script type="text/javascript" src="js/jquery.easing.1.3.js"></script>
<script type="text/javascript" src="js/jquery.waypoints.min.js"></script>
<script type="text/javascript" src="js/wow.min.js"></script>
<script type="text/javascript" src="js/jquery.slicknav.min.js"></script>
<script type="text/javascript" src="js/jquery.placeholder.min.js"></script>
<script type="text/javascript" src="js/bootstrap-tokenfield.js"></script>
<script type="text/javascript" src="js/typeahead.bundle.min.js"></script>
<script type="text/javascript" src="js/bootstrap3-wysihtml5.min.js"></script>
<script type="text/javascript" src="js/bootstrap-select.min.js"></script>
<script type="text/javascript" src="js/jquery-filestyle.min.js"></script>
<script type="text/javascript" src="js/bootstrap-select.js"></script>
<script type="text/javascript" src="js/ion.rangeSlider.min.js"></script>
<script type="text/javascript" src="js/handlebars.min.js"></script>
<script type="text/javascript" src="js/jquery.countimator.js"></script>
<script type="text/javascript" src="js/jquery.countimator.wheel.js"></script>
<script type="text/javascript" src="js/slick.min.js"></script>
<script type="text/javascript" src="js/easy-ticker.js"></script>
<script type="text/javascript" src="js/jquery.introLoader.min.js"></script>
<script type="text/javascript" src="js/jquery.responsivegrid.js"></script>
<script type="text/javascript" src="js/customs.js"></script>
<script>
function update(email) {
    // Ensure email is not empty
    if (email.trim() === '') {
        alert('Please enter your email address.');
        return;
    }

    // Send AJAX request to server to handle OTP sending
    $.ajax({
        type: 'POST',
        url: 'send_otp.php', // This PHP script will handle sending OTP
        data: { email: email },
        success: function(response) {
            // Handle response from server
            if (response === 'OTP sent') {
                alert('An OTP has been sent to your email address.');
            } else {
                alert('Success: ' + response);
            }
        },
        error: function() {
            alert('An error occurred. Please try again.');
        }
    });
}

</script
</body>

</html>