<?php
session_start(); // Start the session

// Database connection
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "alumni_management";

$conn = new mysqli($servername, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Function to verify username and password
$error_message = "";
if (isset($_POST['email']) && isset($_POST['password'])) {
    $email = $_POST['email'];
    $password = $_POST['password'];

    // Use prepared statements to prevent SQL injection
    $stmt = $conn->prepare("SELECT id, email, password FROM users WHERE email=? AND password=? AND status=1");
    $stmt->bind_param("ss", $email, $password);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows > 0) {
        $user = $result->fetch_assoc();
        $_SESSION['user_id'] = $user['id']; // Store user ID in session
        $_SESSION['user_email'] = $user['email']; // Store user email in session (optional)
        header("Location: logged-index.php"); // Redirect to personalized page
        exit();
    } else {
        $error_message = "Invalid username or password, or account not approved";
    }

    $stmt->close();
}
$conn->close();
?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <title>CvSU Imus Alumni - HOME</title>
    <link rel="shortcut icon" type="image/png" href="img/cvsu.png" />
    <meta content="width=device-width, initial-scale=1.0" name="viewport">
    <meta content="" name="keywords">
    <meta content="" name="description">

    <!-- Favicon -->
    <link href="img/favicon.ico" rel="icon">

    <!-- Google Web Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Jost:wght@500;600;700&family=Open+Sans:wght@400;500&display=swap" rel="stylesheet"> 
    <link href="https://fonts.googleapis.com/css2?family=Dancing+Script:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Poppins:400,100,300,500"> 

    <!-- Icon Font Stylesheet -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.10.0/css/all.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.4.1/font/bootstrap-icons.css" rel="stylesheet">

    <!-- Libraries Stylesheet -->
    <link href="lib/animate/animate.min.css" rel="stylesheet">
    <link href="lib/owlcarousel/assets/owl.carousel.min.css" rel="stylesheet">
    <link href="lib/lightbox/css/lightbox.min.css" rel="stylesheet">

    <!-- Customized Bootstrap Stylesheet -->
    <link href="css/bootstrap.min.css" rel="stylesheet">

    <!-- Template Stylesheet -->
    <link href="css/style.css" rel="stylesheet">

    <style>
        /* Floating Login Form Styles */
        .login-form-container {
            display: none;
            position: fixed;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
            z-index: 1050;
            background: #007427;
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0 5px 15px rgba(0,0,0,0.3);
            width: 561px;
            height: auto;
            font-family: 'Poppins', sans-serif;
            color: white;
            font-weight: bold;
            font-size: 20px;

        }


        .login-form-overlay {
            display: none;
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0, 0, 0, 0.5);
            z-index: 1040;
        }

        .login-form-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 20px;
        }

        .login-form-header h5 {
            margin: 0;
            color: white;
            padding-left: 220px;
        }

        .login-form-close {
            cursor: pointer;
        }
    </style>
</head>

<body>

  <!-- Navbar Start -->
  <nav class="navbar navbar-expand-lg sticky-top p-0">
            <a href="index.php" class="navbar-brand d-flex align-items-center px-2 px-lg-5">
                <img src="img/logo1.png" alt="cvsu-logo" style="max-width:350px; width: 100%; height: auto;" />
            </a>
            <button type="button" class="navbar-toggler me-4" data-bs-toggle="collapse" data-bs-target="#navbarCollapse" style="color: white;">
                <span class="navbar-toggler-icon"><i class="fa fa-bars" style="margin-top: 5px;"></i></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarCollapse">
                <div class="navbar-nav ms-auto p-4 p-lg-0">
                    <a href="index.php" class="nav-item nav-link">Home</a>
                    <a href="aboutus.php" class="nav-item nav-link">About</a>
                    <a href="login.php" class="nav-item nav-link">Community</a>
                    <a href="news-event.php" class="nav-item nav-link">News & Events</a>
                    <a href="contactus.php" class="nav-item nav-link">Contact Us</a>
                </div>
                <button class="btn btn-primary py-4 px-lg-4 rounded-0 d-none d-lg-block" id="login-btn">Login<i class="fa fa-arrow-right ms-3"></i></button>
            </div>
        </nav>
        <!-- Navbar End -->

             <!-- Floating Login Form -->
<div class="login-form-overlay" id="login-overlay"></div>
<div class="login-form-container" id="login-form">
    <div class="login-form-header">
        <h5>LOGIN</h5>
        <span class="login-form-close" id="login-close">&times;</span>
    </div>
    <form id="login-form-body" method="post">
        <?php
        // Display error message if it exists
        if (!empty($error_message)) {
            echo '<p style="color: red; font-size:13px">' . $error_message . '</p>';
        }
        ?>
        <div class="mb-3">
            <label for="login-email" class="form-label">Email</label>
            <input type="email" class="form-control" id="login-email" name="email" placeholder="Enter your email" aria-describedby="emailHelp" required>
        </div>
        <div class="mb-3">
    <label for="password" class="form-label">Password</label>
    <div class="input-group">
        <input type="password" class="form-control" id="password" name="password" placeholder="Enter your password" required>
        <span class="input-group-text" id="togglePassword">
            <i class="fa fa-eye"></i>
        </span>
    </div>
</div>
<!-- Include Font Awesome for the eye icon -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">

<script>
    const togglePassword = document.querySelector("#togglePassword");
    const password = document.querySelector("#password");

    togglePassword.addEventListener("click", function () {
        // Toggle the type attribute
        const type = password.getAttribute("type") === "password" ? "text" : "password";
        password.setAttribute("type", type);

        // Toggle the eye / eye-slash icon
        this.querySelector("i").classList.toggle("fa-eye");
        this.querySelector("i").classList.toggle("fa-eye-slash");
    });
</script>
        <div class="text-center">
            <button type="submit" class="btn btn-primary" style="background-color: #08582F;">Login</button>
        </div>
        <div style="color: white;">
            <button type="button" class="btn btn-link mt-2" id="" style="color: white;"><a href="registration.php" style="font-style: none; color: white;">Don't have an account?</a></button>
            <button type="button" class="btn btn-link mt-2" id="forgot-password-btn" style="color: white; padding-left: 123px;">Forgot Password?</button>
        </div>
    </form>
    <form id="forgot-password-form" style="display: none;" action="forgot_password.php" method="POST">
    <div class="mb-3">
        
                        <label for="forgot-password-email" class="form-label">Email</label>
                        <input type="email" class="form-control" id="forgot-password-email" name="email" aria-describedby="emailHelp" required>
                    </div>
                    <p style="font-size: 12px; font-weight: 400">Enter your email to reset your password.</p>
                    <div class="d-flex"style="justify-content: space-between">
                    <button type="submit" class="btn btn-primary">Send Reset Link</button>
                    <button type="submit" id="back-to-login-btn" class="btn btn-outline-primary" style="color: white">Back to Login</button>
                    </div>
    </form>
</div>
<script>
    // JavaScript to handle the floating login form
    document.getElementById('login-btn').addEventListener('click', function() {
        document.getElementById('login-overlay').style.display = 'block';
        document.getElementById('login-form').style.display = 'block';
    });

    document.getElementById('login-close').addEventListener('click', function() {
        document.getElementById('login-overlay').style.display = 'none';
        document.getElementById('login-form').style.display = 'none';
    });

    document.getElementById('login-overlay').addEventListener('click', function() {
        document.getElementById('login-overlay').style.display = 'none';
        document.getElementById('login-form').style.display = 'none';
    });

    // Show forgot password form
    document.getElementById('forgot-password-btn').addEventListener('click', function() {
        document.getElementById('login-form-body').style.display = 'none';
        document.getElementById('forgot-password-form').style.display = 'block';
    });

    // Show login form
    document.getElementById('back-to-login-btn').addEventListener('click', function() {
        document.getElementById('login-form-body').style.display = 'block';
        document.getElementById('forgot-password-form').style.display = 'none';
    });
</script>

    <!-- Page Header Start -->
    <div class="container-fluid page-header py-2 mb-5 wow fadeIn" data-wow-delay="0.1s">
        <div class="container text-left py-5">
            <nav aria-label="breadcrumb animated slideInDown">
                <ol class="breadcrumb mb-0">
                    <li class="breadcrumb-item">Want to access this part of the website?</li>
                </ol>
            </nav>
            <h1 class="display-3 text-white mb-4 animated slideInDown">Login to Continue</h1>
        </div>
    </div>
    <!-- Page Header End -->

<!-- ENTER login form HERE -->
<div class="container">
    <div class="row justify-content-center wow fadeIn" data-wow-delay="0.1s">
        <div class="col-lg-6 col-md-8">
            <div class="card" style="padding: 50px;">
                <div class="card-body">
                    <h3 class="card-title text-center mb-4">LOGIN</h3>
                    <form id="login-form" action="login.php" method="POST">
                        <?php if (!empty($error_message)): ?>
                            <div class="alert alert-danger" role="alert">
                                <?php echo $error_message; ?>
                            </div>
                        <?php endif; ?>
                        <div class="mb-3">
                            <label for="email" class="form-label">Email</label>
                            <input type="email" class="form-control" id="email" name="email" placeholder="Enter your email" required>
                        </div>
                        <div class="mb-3">
    <label for="password" class="form-label">Password</label>
    <div class="input-group">
        <input type="password" class="form-control" id="password" name="password" placeholder="Enter your password" required>
        <span class="input-group-text" id="togglePassword">
            <i class="fa fa-eye"></i>
        </span>
    </div>
</div>
<!-- Include Font Awesome for the eye icon -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">

<script>
    const togglePassword = document.querySelector("#togglePassword");
    const password = document.querySelector("#password");

    togglePassword.addEventListener("click", function () {
        // Toggle the type attribute
        const type = password.getAttribute("type") === "password" ? "text" : "password";
        password.setAttribute("type", type);

        // Toggle the eye / eye-slash icon
        this.querySelector("i").classList.toggle("fa-eye");
        this.querySelector("i").classList.toggle("fa-eye-slash");
    });
</script>
                        <div class="d-grid">
                            <button type="submit" class="btn btn-primary mt-3">Login</button>
                        </div>
                    </form>
                    <div class="d-flex justify-content-center mt-5 align-items-center">
                        <p style="margin: 0;">Don't have an account?</p>
                        <a href="registration.php" style="margin: 0; padding: 0; padding-left: 5px; font-weight: 500; text-decoration: underline;">Register</a>
                        <span style="margin: 0 5px;">|</span> <!-- Separator between links -->
                        <a href="#" id="forgot-password-link" style="margin: 0; padding: 0; font-weight: 500; text-decoration: underline;">Forgot Password?</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Forgot Password Modal -->
<div class="modal fade" id="forgotPasswordModal" tabindex="-1" aria-labelledby="forgotPasswordModalLabel" aria-hidden="true" style="margin-top: 250px">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="forgotPasswordModalLabel">Forgot Password?</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <form id="forgot-password-form" action="forgot_password.php" method="POST">
                    <div class="mb-3">
                        <label for="forgot-password-email" class="form-label">Email</label>
                        <input type="email" class="form-control" id="forgot-password-email" name="email" aria-describedby="emailHelp" required>
                    </div>
                    <button type="submit" class="btn btn-primary">Send Reset Link</button>
                </form>
            </div>
        </div>
    </div>
</div>

<!-- JavaScript to handle modal interaction -->
<script>
    // Show forgot password modal
    document.getElementById('forgot-password-link').addEventListener('click', function(event) {
        event.preventDefault();
        $('#forgotPasswordModal').modal('show');
    });

    // Close modal after submission
    $('#forgot-password-form').submit(function(event) {
        // Perform form submission via AJAX or submit normally and handle the response
        $('#forgotPasswordModal').modal('hide'); // Hide the modal after submission
    });
</script>


                    </form>
                </div>
            </div>
        </div>
    </div>
</div>


    <!-- JavaScript Libraries -->
    <script src="https://code.jquery.com/jquery-3.4.1.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="lib/wow/wow.min.js"></script>
    <script src="lib/easing/easing.min.js"></script>
    <script src="lib/waypoints/waypoints.min.js"></script>
    <script src="lib/owlcarousel/owl.carousel.min.js"></script>
    <script src="lib/counterup/counterup.min.js"></script>
    <script src="lib/parallax/parallax.min.js"></script>
    <script src="lib/isotope/isotope.pkgd.min.js"></script>
    <script src="lib/lightbox/js/lightbox.min.js"></script>

    <!-- Template Javascript -->
    <script src="js/main.js"></script>
</body>
</html>