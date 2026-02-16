<?php
session_start();

// Check if the user is logged in
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php"); // Redirect to login page if not logged in
    exit();
}

// Establish database connection
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "alumni_management";

$conn = new mysqli($servername, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Fetch user data from users table
$user_id = $_SESSION['user_id'];
$stmt_user = $conn->prepare("SELECT * FROM users WHERE id=?");
$stmt_user->bind_param("i", $user_id);
$stmt_user->execute();
$result_user = $stmt_user->get_result();

if ($result_user->num_rows > 0) {
    $user = $result_user->fetch_assoc();

    // Fetch alumni directory data excluding the current user
    $sql_alumni = "SELECT id, first_name, last_name, profile_picture, program, email, phone_number, year_graduated 
                   FROM users 
                   WHERE status = 1 AND id != ?";
    $stmt_alumni = $conn->prepare($sql_alumni);
    $stmt_alumni->bind_param("i", $user_id);
    $stmt_alumni->execute();
    $result_alumni = $stmt_alumni->get_result();

    $alumni_directory = [];
    while ($row = $result_alumni->fetch_assoc()) {
        $alumni_directory[] = $row;
    }

} else {
    // Handle case where user is not found
    echo "User not found.";
    exit();
}


$stmt_user->close();
$stmt_alumni->close();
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

<body style="background-color: #d9d9d9;">
    <!-- Spinner Start -->
    <div id="spinner"
        class="show bg-white position-fixed translate-middle w-100 vh-100 top-50 start-50 d-flex align-items-center justify-content-center">
        <div class="spinner-border text-primary" role="status" style="width: 3rem; height: 3rem;"></div>
    </div>
    <!-- Spinner End -->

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

    <!-- INSERT BODY HERE!!! -->
    <div class="container">
        <div class="row">
            <div class="col-lg-12" style="margin-top: 50px; border-radius: 15px 15px 0 0; background-image: url('./img/cvsuimus.jpg'); background-size: cover; background-position: center;">
                <div class="col-lg-12" style="display: flex; align-items: center; justify-content: center; margin-top: 20px;">
                    <img src="img/cvsu.png" style="width: 8%;">
                </div>
                <p style="font-size: 30px; text-align: center; font-weight: 800; margin-top: 20px; color: white;">CAVITE STATE UNIVERSITY - IMUS CAMPUS</p>
            </div>
        </div>
        <div class="row">
            <div class="col-lg-12" style="border-radius: 0 0 15px 15px; background-color: white; padding: 20px; display: flex; align-items: center; justify-content: center;">
                <div class="col-lg-11" style="margin-top: 15px;">
                <p style="font-size: 25px; color: black; font-weight: 500;">SUBMISSION RECEIVED <span style="font-size: 10px; color: gray; padding: 2px 5px 2px 5px; background-color: #e0dede; border-radius: 5px;"><i>Pending</i></span></p>
                <p style="font-size: 17px;color: black;">Thank you for submitting your information. Your message has been received and will undergo evaluation by our team. We appreciate your patience during this process. Once your submission has been reviewed, we will notify you of the outcome. If you have any urgent inquiries, please feel free to contact us directly.</p>
                        <form>
                            <div class="button-submit" style="margin-top: 60px; display: flex; align-items: center; justify-content: center; margin-bottom: 60px;">
                                <a href="logged-index.php" class="btn btn-primary" style="height: 40px; width: 150px; background-color: #355E3B; border-radius: 5px; color: white; border: none;">Back to Home</a>
                            </div>
                        </form>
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