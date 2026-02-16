<?php
session_start();

// Check if the user is logged in
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php"); // Redirect to login page if not logged in
    exit();
}

// Fetch user data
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


// Fetch data from 'aboutus' table
$aboutus_data = [];
$sql_aboutus = "SELECT * FROM aboutus";
$result_aboutus = $conn->query($sql_aboutus);

if ($result_aboutus->num_rows > 0) {
    $aboutus_data = $result_aboutus->fetch_assoc();
}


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
            height: 360px;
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
            padding-left: 150px;
        }

        .login-form-close {
            cursor: pointer;
        }
    </style>
</head>

<body>
    <!-- Spinner Start -->
    <div id="spinner" class="show bg-white position-fixed translate-middle w-100 vh-100 top-50 start-50 d-flex align-items-center justify-content-center">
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
            <a href="logged-aboutus.php" class="nav-item nav-link active">About</a>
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
                    <li class="breadcrumb-item"><a href="logged-index.php">Home</a></li>
                    <li class="breadcrumb-item active" aria-current="page">About</li>
                </ol>
            </nav>
            <h1 class="display-3 text-white mb-4 animated slideInDown">CVSU Imus Alumni Association</h1>
        </div>
    </div>
    <!-- Page Header End -->

    <!-- Body -->
     <div class="container">
        <div class="row">
      
     <div class = "col-lg-12 box">
        
            <p class="responsive-text animated slideInDown" data-wow-delay="0.1s" style="font-size: 20px;">
            <?php echo htmlspecialchars($aboutus_data['description']); ?>

                
            </p>
            <br>
            <p class="Objectives animated slideInDown" data-wow-delay="0.1s " style="font-size: 25px;"> Our Objectives:</p>
           
                <p class="responsive-text animated slideInDown" data-wow-delay="0.1s" style="font-size: 20px;"> 
                     <b>1. Networking:</b>
                We provide a platform for alumni to connect, collaborate, and build meaningful relationhips
                both personally and professionally. </p>
                <p class="responsive-text animated slideInDown" data-wow-delay="0.1s" style="font-size: 20px;"> 
                          
                     <b>2. Professional Development:</b>
                Through workshops, seminars, and mentorship programs, we support our members in advancing their careers
            and achieving their goals.   </p>
                <p class="responsive-text animated slideInDown" data-wow-delay="0.1s" style="font-size: 20px;"> 
                   
                    <b> 3. Community Engagement:</b>
                We are committed to giving back to society through various outreach programs, volunteer initiatives,
            and partnerships with local organizations.  </p>
                <p class="responsive-text animated slideInDown" data-wow-delay="0.1s" style="font-size: 20px;"> 
                   
                    <b> 4. Alumni Recognition:</b>
                We celebrate the achievements and contributions of our alumni, honoring their successes and inspiring
            future generations. </p>
                <p class="responsive-text animated slideInDown" data-wow-delay="0.1s" style="font-size: 20px;"> 
                    
                     <b>5. Supporting CVSU Imus:</b>
                We work closely with the university to support its programs, projects, and initiatives, contributing
            to its continuous growth and development. </p>
        

        
        </div>
    </div>
</div>

   


    <!-- Body End --> 


    


    <!-- Team Start -->
    <div class=" margin container-xxl py-5">
        <div class="container">
            <div class="text-center mx-auto wow fadeInUp" data-wow-delay="0.1s" style="max-width: 700px;">
                <h1 class="display-7 mb-7" style="font-size: 35px; color: #013220;">OUR HONORABLE COMMITTEE</h1><br>
            </div>
            <div class="row g-4">
            <?php
// Fetch data from 'committee' table
$sql = "SELECT id, photo, name, position, fb_link, twt_link, ig_link FROM committee";
$result = $conn->query($sql);
if ($result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        // Adjust photo path
        $row['photo'] = str_replace('../../../uploads', '../uploads', $row['photo']);
        
        // Output each committee member's details in HTML
        echo '<div class="col-lg-4 col-md-6 wow fadeInUp" data-wow-delay="0.1s">';
        echo '<div class="team-item rounded">';
        echo '<img class="img-fluid" src="' . htmlspecialchars($row['photo']) . '" style="width: 100%; height: 500px; object-fit: cover;">';
        echo '<div class="team-text">';
        echo '<h4 class="mb-0">' . htmlspecialchars($row['name']) . '</h4>';
        echo '<p class="text-primary">' . htmlspecialchars($row['position']) . '</p>';
        echo '<div class="team-social d-flex">';
        echo '<a class="btn btn-square rounded-circle me-2" href="' . htmlspecialchars($row['fb_link']) . '"><i class="fab fa-facebook-f"></i></a>';
        echo '<a class="btn btn-square rounded-circle me-2" href="' . htmlspecialchars($row['twt_link']) . '"><i class="fab fa-twitter"></i></a>';
        echo '<a class="btn btn-square rounded-circle me-2" href="' . htmlspecialchars($row['ig_link']) . '"><i class="fab fa-instagram"></i></a>';
        echo '</div>';
        echo '</div>';
        echo '</div>';
        echo '</div>';
    }
} else {
    echo '<p>No committee members found.</p>';
}
?>

            </div>
        </div>
    </div>

    <!-- Team End -->



 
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
                    <a class="btn btn-link" href="#">Home</a>
                    <a class="btn btn-link" href="aboutus.html">About</a>
                    <a class="btn btn-link" href="community.html">Community</a>
                    <a class="btn btn-link" href="news-event.html">News & Events</a>
                    <a class="btn btn-link" href="contactus.html">Contact Us</a>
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