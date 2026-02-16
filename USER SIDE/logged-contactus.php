<?php
session_start();

// Check if the user is logged in
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php"); // Redirect to login page if not logged in
    exit();
}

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


$user_id = $_SESSION['user_id'];
$stmt = $conn->prepare("SELECT * FROM users WHERE id=?");
$stmt->bind_param("i", $user_id);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows > 0) {
    $user = $result->fetch_assoc();
} else {
    // Handle case where user is not found
    echo "User not found.";
    exit();
}

$stmt->close();

// Function to handle contact form submission
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['submit_contact_form'])) {
    $first_name = $_POST['first_name'];
    $last_name = $_POST['last_name'];
    $contact_email = $_POST['contact_email'];
    $phone_number = $_POST['phone_number'];
    $address = $_POST['address'];
    $message = $_POST['message'];

    // Validate inputs
    if (!empty($first_name) && !empty($last_name) && !empty($contact_email) && !empty($message)) {
        // Use prepared statements to prevent SQL injection
        $stmt = $conn->prepare("INSERT INTO messages (first_name, last_name, email, phone_number, address, message) VALUES (?, ?, ?, ?, ?, ?)");
        $stmt->bind_param("ssssss", $first_name, $last_name, $contact_email, $phone_number, $address, $message);

        if ($stmt->execute()) {
            $success_message = "Message sent successfully!";
        } else {
            $error_message = "Error: " . $stmt->error;
        }

        $stmt->close();
    } else {
        $error_message = "Please fill in all required fields.";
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

</head>

<body>
<style>
    .dropdown:hover .dropdown-menu {
        display: block;
        margin-top: 0;
        border: none;
        background-color: #529f56;
    }
    .dropdown-item:hover {
        background-color: green;
    }
</style>
<!-- Navbar Start -->
<nav class="navbar navbar-expand-lg sticky-top p-0">
    <a href="logged-index.php" class="navbar-brand d-flex align-items-center px-2 px-lg-5">
        <img src="img/logo1.png" alt="cvsu-logo" style="max-width:350px; width: 100%; height: auto;" />
    </a>
    <button type="button" class="navbar-toggler me-4" data-bs-toggle="collapse" data-bs-target="#navbarCollapse" style="color: white;">
        <span class="navbar-toggler-icon"><i class="fa fa-bars" style="margin-top: 5px;"></i></span>
    </button>
    <div class="collapse navbar-collapse" id="navbarCollapse">
        <div class="navbar-nav ms-auto p-4 p-lg-0">
            <a href="logged-index.php" class="nav-item nav-link">Home</a>
            <a href="logged-aboutus.php" class="nav-item nav-link">About</a>
            <a href="community.php" class="nav-item nav-link">Community</a>
            <a href="logged-news-event.php" class="nav-item nav-link">News & Events</a>
            <a href="logged-contactus.php" class="nav-item nav-link active">Contact Us</a>
        </div>
        <div class="dropdown">
            <button class="btn btn-primary px-lg-4 rounded-0" id="profileDropdown" data-bs-toggle="dropdown" aria-expanded="false">
            <?php
                $profile_picture_path = 'img/user.png';
                if (!empty($user['profile_picture'])) {
                    $profile_picture_path = htmlspecialchars($user['profile_picture']);
                }
            ?>
                <img src="<?php echo $profile_picture_path; ?>" class="card-img-top rounded-circle mx-auto mt-1" style="width: 60px; height: 60px; border: 2px solid #08582F; object-fit: cover;">
            </button>
            <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="profileDropdown">
                <li><a class="dropdown-item" href="profile.php" style="text-decoration: none; color: white;">My Profile</a></li>
                <li><a class="dropdown-item" href="#" data-bs-toggle="modal" data-bs-target="#logoutModal" style="text-decoration: none; color: white;">Logout</a></li>
            </ul>
        </div>
    </div>
</nav>
<!-- Navbar End -->

<!-- Logout Modal Start -->
<div class="modal fade" id="logoutModal" tabindex="-1" aria-labelledby="logoutModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="logoutModalLabel">Confirm Logout</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
        Are you sure you want to logout?
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
        <a href="index.php" class="btn btn-primary">Logout</a>
      </div>
    </div>
  </div>
</div>
<!-- Logout Modal End -->

    <!-- Page Header Start -->
    <div class="container-fluid page-header py-5 mb-5 wow fadeIn" data-wow-delay="0.1s">
        <div class="container text-left py-5">
            <nav aria-label="breadcrumb animated slideInDown">
                <ol class="breadcrumb mb-0">
                    <li class="breadcrumb-item"><a href="logged-index.php">Home</a></li>
                    <li class="breadcrumb-item active" aria-current="page">Contact Us</li>
                </ol>
            </nav>
            <h1 class="display-3 text-white mb-4 animated slideInDown">CONTACT US</h1>
        </div>
    </div>
    <!-- Page Header End -->

    <!-- INSERT BODY HERE!!! -->
    <div class="container-xxl py-5">
    <div class="container">
        <div class="row g-5">
            <div class="col-lg-6 wow fadeIn" data-wow-delay="0.1s">
                <h1 class="display-5 mb-5">If You Have Any Query, Please Contact Us</h1>
                <p class="mb-4">Need to get in touch with us? Either fill out the form or contact us through phone or send us an email.</p>
                
                <?php if (!empty($success_message)) : ?>
                    <div class="alert alert-success"><?= $success_message; ?></div>
                <?php endif; ?>
                
                <?php if (!empty($error_message)) : ?>
                    <div class="alert alert-danger"><?= $error_message; ?></div>
                <?php endif; ?>

                <form method="POST" action="">
                    <div class="row g-3">
                        <div class="col-md-6">
                            <div class="form-floating">
                                <input type="text" class="form-control" id="first_name" name="first_name" placeholder="First Name">
                                <label for="first_name">First Name</label>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-floating">
                                <input type="text" class="form-control" id="last_name" name="last_name" placeholder="Last Name">
                                <label for="last_name">Last Name</label>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-floating">
                                <input type="email" class="form-control" id="contact_email" name="contact_email" placeholder="Your Email">
                                <label for="contact_email">Email</label>
                            </div>
                        </div>
                        <div class="col-6">
                            <div class="form-floating">
                                <input type="text" class="form-control" id="phone_number" name="phone_number" placeholder="Phone Number">
                                <label for="phone_number">Phone Number</label>
                            </div>
                        </div>
                        <div class="col-12">
                            <div class="form-floating">
                                <input type="text" class="form-control" id="address" name="address" placeholder="Address">
                                <label for="address">Address</label>
                            </div>
                        </div>
                        <div class="col-12">
                            <div class="form-floating">
                                <textarea class="form-control" placeholder="Leave a message here" id="message" name="message" style="height: 100px"></textarea>
                                <label for="message">Message</label>
                            </div>
                        </div>
                        <div class="col-12">
                            <button class="btn btn-primary py-3 px-4" type="submit" name="submit_contact_form">Send Message</button>
                        </div>
                    </div>
                </form>
            </div>
            <div class="col-lg-6 wow fadeIn" data-wow-delay="0.5s" style="min-height: 450px;">
                <div class="position-relative rounded overflow-hidden h-100">
                    <iframe class="position-relative w-100 h-100"
                    src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3863.9774144955395!2d120.94439607587235!3d14.428465181266317!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x3397d25e0e88d16b%3A0xc2f8607cd4512597!2sCavite%20State%20University%20-%20Imus%20Campus!5e0!3m2!1sen!2sph!4v1718028885642!5m2!1sen!2sph"
                    frameborder="0" style="min-height: 450px; border:0;" allowfullscreen="" aria-hidden="false"
                    tabindex="0"></iframe>
                </div>
            </div>
        </div>
    </div>
</div>



    <!-- Footer Start -->
    <div class="container-fluid text-light footer mt-5 py-5 wow fadeIn" data-wow-delay="0.1s"
        style="background-image: url(img/footer-bg.jpg); background-repeat: no-repeat; background-size: cover; background-position: center;">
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
                    <p class="mb-2"><i class="fa fa-clock me-3"></i> Monday - Thursday: 7:00 AM - 6:00 PM</p>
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