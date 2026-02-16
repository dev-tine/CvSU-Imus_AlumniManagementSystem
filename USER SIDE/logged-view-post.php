<?php
session_start(); // Start the session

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

// Initialize variables
$current_post_id = $_GET['id']; // Get the current post ID from URL parameter

// Prepare SQL query to fetch next and previous post IDs
$sql_next = "SELECT id FROM announcements WHERE id > ? AND status = 'posted' ORDER BY id ASC LIMIT 1";
$sql_prev = "SELECT id FROM announcements WHERE id < ? AND status = 'posted' ORDER BY id DESC LIMIT 1";

$stmt_next = $conn->prepare($sql_next);
$stmt_next->bind_param("i", $current_post_id);
$stmt_next->execute();
$result_next = $stmt_next->get_result();

$stmt_prev = $conn->prepare($sql_prev);
$stmt_prev->bind_param("i", $current_post_id);
$stmt_prev->execute();
$result_prev = $stmt_prev->get_result();

// Fetch next and previous post IDs
$next_post_id = ($result_next->num_rows > 0) ? $result_next->fetch_assoc()['id'] : null;
$prev_post_id = ($result_prev->num_rows > 0) ? $result_prev->fetch_assoc()['id'] : null;

// Fetch current post details
$sql_current = "SELECT id, classification, title, caption, publisher, photo_path, date 
                FROM announcements 
                WHERE id = ? AND status = 'posted'";
$stmt_current = $conn->prepare($sql_current);
$stmt_current->bind_param("i", $current_post_id);
$stmt_current->execute();
$result_current = $stmt_current->get_result();

// Check if post exists
if ($result_current->num_rows > 0) {
    // Fetch post details
    $post = $result_current->fetch_assoc();

    // Adjust photo_path format if needed
    $post['photo_path'] = str_replace('../../../uploads', '../uploads', $post['photo_path']);

} else {
    // Handle case where post is not found
    echo "Post not found.";
}

$stmt_next->close();
$stmt_prev->close();
$stmt_current->close();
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
            <a href="logged-news-event.php" class="nav-item nav-link active">News & Events</a>
            <a href="logged-contactus.php" class="nav-item nav-link">Contact Us</a>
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
                    <li class="breadcrumb-item active" aria-current="page">CvSU</li>
                </ol>
            </nav>
            <h1 class="display-3 text-white mb-4 animated slideInDown"><?php echo htmlspecialchars($post['classification']); ?></h1>
        </div>
    </div>
    <!-- Page Header End -->

    <!-- INSERT BODY HERE!!! -->
    <div class="container-xxl py-5">
        <div class="container">
            <div class="row g-5">
                <div class="col-lg-5 col-md-5 wow fadeInUp" data-wow-delay="0.1s">
                    <img class="img-fluid rounded" data-wow-delay="0.1s" src="<?php echo htmlspecialchars($post['photo_path']); ?>" style="width: 100%; height: 500px; object-fit: cover;">
                </div>
                <div class="col-lg-7 col-md-7 wow fadeInUp" data-wow-delay="0.3s">
                    <h1 class="display-5 mb-4"><?php echo htmlspecialchars($post['title']); ?></h1>
                    <p class="text-primary mb-4">BY: <?php echo htmlspecialchars(strtoupper($post['publisher'])); ?></p>
                    <p class="mb-4" style="text-align: justify;"><?php echo nl2br(htmlspecialchars($post['caption'])); ?></p>
                    <p class="mb-4" style="text-align: justify; color: gray"><i>Posted on: <?php echo htmlspecialchars($post['date']); ?></i></p>
                </div>
            </div>
        </div>
       <!-- Navigation buttons -->
<div class="align-items-right" style="position: relative; float: right;">
<?php if ($prev_post_id): ?>
        <a class="btn btn-primary py-2 px-4" href="logged-view-post.php?id=<?php echo $prev_post_id; ?>">Previous</a>
    <?php endif; ?>
    <?php if ($next_post_id): ?>
        <a class="btn btn-primary py-2 px-4" href="logged-view-post.php?id=<?php echo $next_post_id; ?>">Next</a>
    <?php endif; ?>

</div>
    </div>
    
    <!-- BODY END -->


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