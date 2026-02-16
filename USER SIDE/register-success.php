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

// Fetch data from the announcements table
$sql = "SELECT id, classification, title, caption, publisher, photo_path, date 
        FROM announcements 
        WHERE status = 'posted' 
        ORDER BY id DESC 
        LIMIT 3";
$result = $conn->query($sql);

// Check if there are any results
$announcements = [];
if ($result->num_rows > 0) {
    // Fetch all announcements
    while($row = $result->fetch_assoc()) {
        $row['photo_path'] = str_replace('../../../uploads', '../uploads', $row['photo_path']);
        $announcements[] = $row;
    }
}

$conn->close();
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <title>CvSU Imus Alumni</title>
    <link rel="shortcut icon" type="image/png" href="img/cvsu.png" />
    <meta content="width=device-width, initial-scale=1.0" name="viewport">
    <meta content="" name="keywords">
    <meta content="" name="description">

    <!-- Favicon -->
    <link href="img/favicon.ico" rel="icon">

    <!-- Google Web Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link
        href="https://fonts.googleapis.com/css2?family=Jost:wght@500;600;700&family=Open+Sans:wght@400;500&display=swap"
        rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Dancing+Script:wght@400;500;600;700&display=swap"
        rel="stylesheet">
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
        .container {
            display: flex;
            justify-content: center;
            align-items: center;
            flex-direction: column;
            margin-top: 100px;
        }
        .image-wrapper {
            display: flex;
            justify-content: center;
            align-items: center;
            width: 100%;
            margin-top: 50px;
        }
        .col-lg-12 {
            text-align: center;
        }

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
    <!-- Spinner Start -->
    <div id="spinner"
        class="show bg-white position-fixed translate-middle w-100 vh-100 top-50 start-50 d-flex align-items-center justify-content-center">
        <div class="spinner-border text-primary" role="status" style="width: 3rem; height: 3rem;"></div>
    </div>
    <!-- Spinner End -->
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
                    <a href="index.php" class="nav-item nav-link active">Home</a>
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
            <input type="email" class="form-control" id="login-email" name="email" aria-describedby="emailHelp" required>
        </div>
        <div class="mb-3">
            <label for="login-password" class="form-label">Password</label>
            <input type="password" class="form-control" id="login-password" name="password" required>
        </div>
        <div class="text-center">
            <button type="submit" class="btn btn-primary" style="background-color: #08582F;">Login</button>
        </div>
        <div style="color: white;">
            <button type="button" class="btn btn-link mt-2" id="" style="color: white;"><a href="registration.php" style="font-style: none; color: white;">Don't have an account?</a></button>
            <button type="button" class="btn btn-link mt-2" id="forgot-password-btn" style="color: white; padding-left: 123px;">Forgot Password?</button>
        </div>
    </form>
    <form id="forgot-password-form" style="display: none;">
        <div class="mb-3">
            <label for="forgot-password-email" class="form-label">Email</label>
            <input type="email" class="form-control" id="forgot-password-email" aria-describedby="emailHelp">
        </div>
        <div class="mb-3">
            <label for="new-password" class="form-label">New Password</label>
            <input type="password" class="form-control" id="new-password"> <br>
        </div>
        <div class="text-center">
            <button type="button" class="btn btn-primary" id="back-to-login-btn" style="background-color: #08582F;">Back to Login</button>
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
        document.querySelector('.login-form-header h5').textContent = 'FORGOT PASSWORD'; // Update the header text
    });

    // Show login form
    document.getElementById('back-to-login-btn').addEventListener('click', function() {
        document.getElementById('login-form-body').style.display = 'block';
        document.getElementById('forgot-password-form').style.display = 'none';
        document.querySelector('.login-form-header h5').textContent = 'LOGIN TO CONTINUE'; // Reset the header text
    });
</script>

    <!-- INSERT BODY HERE!!! -->
    <div class="container">
        <div class="content">
            <div class="col-lg-12">
                <div class="mb-4 image-wrapper">
                    <img src="img/check.png" style="width: 100px;">
                </div>
                <p style="font-size: 50px; color: black; font-weight: 500;">REGISTRATION COMPLETE</p>
                <p style="font-size: 17px;color: black;">Thank you for registering on CvSU Imus - Alumni. You are almost done.</p>
                <p style="font-size: 17px;color: black;">Please note that your organization administrator will also need to approve your registration for you to use all available functionalities in CvSU Imus - Alumni</p>
                <form>
                    <div class="button-submit" style="margin-top: 60px; display: flex; align-items: center; justify-content: center; margin-bottom: 60px;">
                        <a href="index.php" class="btn btn-primary button-submit" type="submit">Return to Home</a>
                    </div>
                </form>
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