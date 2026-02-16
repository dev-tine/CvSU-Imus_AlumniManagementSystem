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

// Fetch data from the announcements table for NEWS
$sql_news = "SELECT id, title, caption, photo_path FROM announcements WHERE classification = 'NEWS' AND status = 'posted'";
$result_news = $conn->query($sql_news);

// Fetch data from the announcements table for EVENTS
$sql_events = "SELECT id, title, caption, photo_path FROM announcements WHERE classification = 'EVENT' AND status = 'posted'";
$result_events = $conn->query($sql_events);

// Fetch data from the announcements table for the latest 3 posts
$sql_announcements = "SELECT id, classification, title, caption, publisher, photo_path, date 
                      FROM announcements 
                      WHERE status = 'posted' 
                      ORDER BY id DESC 
                      LIMIT 3";
$result_announcements = $conn->query($sql_announcements);

// Check if there are any results for announcements
$announcements = [];
if ($result_announcements->num_rows > 0) {
    // Fetch all announcements
    while($row = $result_announcements->fetch_assoc()) {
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
                    <a href="news-event.php" class="nav-item nav-link active">News & Events</a>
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

    <!-- INSERT BODY HERE!!! -->
    <style>
        
        
        .ml-2 {
            margin-left: 8vw;
        }

        .box {
            box-shadow: 0 0 7px rgba(0, 0, 0, 0.1);
            align-items: center;
            margin: 0 auto;
            padding: 5vh 5vw 5vh 5vw;
            justify-content: center;
            color: #000000;
            border-radius: 10px;
            text-align: justify;
        }

        .Objectives{
            font-weight: bold;
        }

       
        
        
     </style>


    <!-- Page Header Start -->
    <div class="container-fluid page-header py-5 mb-5 wow fadeIn" data-wow-delay="0.1s">
        <div class="container text-left py-5">
            <nav aria-label="breadcrumb animated slideInDown">
                <ol class="breadcrumb mb-0">
                    <li class="breadcrumb-item"><a href="#">Home</a></li>
                    <li class="breadcrumb-item active" aria-current="page">CvSU</li>
                </ol>
            </nav>
            <h1 class="display-3 text-white mb-4 animated slideInDown">News & Events</h1>
        </div>
    </div>
    <!-- Page Header End -->

    <!-- Service Start -->
<div class="container-xxl py-5">
    <div class="container" style="margin-bottom: 40px;">
        <!-- News Section -->
        <div class="text-center mx-auto wow fadeInUp" data-wow-delay="0.1s" style="max-width: 500px;">
            <h1 class="display-5 mb-2">NEWS</h1>
        </div>
        <div class="row g-4">
            <?php if ($result_news->num_rows > 0): ?>
                <?php while ($row_news = $result_news->fetch_assoc()): ?>
                    <div class="col-lg-4 col-md-6 wow fadeInUp mt-5" data-wow-delay="0.1s">
                        <div class="service-item rounded d-flex h-100">
                            <div class="service-img rounded">
                                <img class="img-fluid" src="<?php echo htmlspecialchars(str_replace('../../../uploads', '../uploads', $row_news['photo_path'])); ?>" alt="">
                            </div>
                            <div class="service-text rounded p-5" style="display: flex; align-items: center; justify-content: center; height: 400px;">
                                <div>
                                    <h4 class="mb-3"><?php echo htmlspecialchars($row_news['title']); ?></h4>
                                    <p class="mb-4"><?php 
                                    $caption = htmlspecialchars($row_news['caption']);
                                    echo mb_strlen($caption) > 150 ? mb_substr($caption, 0, 150) . '...' : $caption; 
                                ?></p>
                                    <a class="btn btn-sm" href="view-post.php?id=<?php echo $row_news['id']; ?>"><i class="fa fa-plus text-primary me-2"></i>Read More</a>
                                </div>
                            </div>
                        </div>
                    </div>
                <?php endwhile; ?>
            <?php else: ?>
                <p>No news available.</p>
            <?php endif; ?>
        </div>
        
        <!-- Events Section -->
        <div class="text-center mx-auto wow fadeInUp" data-wow-delay="0.1s" style="max-width: 500px; margin-top: 100px;">
            <h1 class="display-5 mb-2">EVENTS</h1>
        </div>
        <div class="row g-4">
            <?php if ($result_events->num_rows > 0): ?>
                <?php while ($row_events = $result_events->fetch_assoc()): ?>
                    <div class="col-lg-4 col-md-6 wow fadeInUp mt-5" data-wow-delay="0.1s">
                        <div class="service-item rounded d-flex h-100">
                            <div class="service-img rounded">
                                <img class="img-fluid" src="<?php echo htmlspecialchars(str_replace('../../../uploads', '../uploads', $row_events['photo_path'])); ?>" alt="">
                            </div>
                            <div class="service-text rounded p-5" style="display: flex; align-items: center; justify-content: center; height: 400px;">
                                <div>
                                    <h4 class="mb-3"><?php echo htmlspecialchars($row_events['title']); ?></h4>
                                    <p class="mb-4"><?php 
                                    $caption = htmlspecialchars($row_events['caption']);
                                    echo mb_strlen($caption) > 150 ? mb_substr($caption, 0, 150) . '...' : $caption; 
                                ?></p>
                                    <a class="btn btn-sm" href="view-post.php?id=<?php echo $row_events['id']; ?>"><i class="fa fa-plus text-primary me-2"></i>Read More</a>
                                </div>
                            </div>
                        </div>
                    </div>
                <?php endwhile; ?>
            <?php else: ?>
                <p>No events available.</p>
            <?php endif; ?>
        </div>
    </div>
</div>
<!-- Service End -->
    <!-- Footer Start -->
    <div class="container-fluid text-light footer mt-5 py-5 wow fadeIn" data-wow-delay="0.1s"
        style="background-image: url(img/footer-bg.jpg);">
        <div class="container py-7">
            <div class="row g-6">
                <div class="col-lg-12"
                    style="display: flex; align-items: center; margin-bottom: 20px;margin-top: 10px;">
                    <img src="img/cvsu.png" style="height: 70px;" />
                    <h2 class="text-white mb-2" style="margin-top: 10px;"> &nbsp; Cavite State University - Imus Campus
                        &nbsp;&nbsp;|&nbsp;&nbsp; <span style="font-family: 'Dancing Script', cursive;">Alumni</span>
                    </h2>
                </div>
                <hr style="opacity: 1;">
                <div class="col-lg-4 col-md-6">
                    <h4 class="text-white mb-4">CvSU Imus Campus</h4>
                    <p class="mb-2"><i class="fa fa-map-marker-alt me-3"></i>Cavite Civic Center, Palico IV</p>
                    <p class="mb-2"><i class="fa fa-phone-alt me-3"></i>(046) 471-6607 / (046) 436-6584</p>
                    <p class="mb-2"><i class="fa fa-clock me-3"></i> Monday - Thursday:7:00 AM - 6:00 PM</p>
                </div>
                <div class="col-lg-3 col-md-6">
                    <h4 class="text-white mb-4">Quick Links</h4>
                    <a class="btn btn-link" href="index.php">Home</a>
                    <a class="btn btn-link" href="aboutus.php">About</a>
                    <a class="btn btn-link" href="login.php">Community</a>
                    <a class="btn btn-link" href="news-event.php">News & Events</a>
                    <a class="btn btn-link" href="contactus.php">Contact Us</a>
                </div>
                <div class="col-lg-5 col-md-6">
                    <h4 class="text-white mb-4">GET IN TOUCH!</h4>
                    <p>Have questions or feedback? We'd love to hear from you. Drop us your email and we'll get back to
                        you soon!</p>
                    <div class="position-relative w-100">
                    <form action="https://getform.io/f/zazkkemb"  method="POST">
                        <input class="form-control bg-light border-light w-100 py-3 ps-4 pe-5" type="text" name="email"
                            placeholder="Your email">
                        <button type="submit" class="btn btn-primary py-2 position-absolute top-0 end-0 mt-2 me-2"><i
                                class="fa fa-paper-plane me-1"></i></button>
                                </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- Footer End -->


    <!-- Back to Top -->
    <a href="#" class="btn btn-lg btn-primary btn-lg-square rounded-circle back-to-top"><i
            class="bi bi-arrow-up"></i></a>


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