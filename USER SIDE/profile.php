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

// Fetch user data from users table
$user_id = $_SESSION['user_id'];
$stmt_users = $conn->prepare("SELECT * FROM users WHERE id=?");
$stmt_users->bind_param("i", $user_id);
$stmt_users->execute();
$result_users = $stmt_users->get_result();

if ($result_users->num_rows > 0) {
    $user = $result_users->fetch_assoc();

    // Fetch work experiences from work_experiences table
    $stmt_work = $conn->prepare("SELECT * FROM work_experiences WHERE user_id=?");
    $stmt_work->bind_param("i", $user_id);
    $stmt_work->execute();
    $result_work = $stmt_work->get_result();

    // Fetch all work experiences into an array
    $work_experiences = [];
    while ($row = $result_work->fetch_assoc()) {
        $work_experiences[] = $row;
    }

} else {
    // Handle case where user is not found
    echo "User not found.";
    exit();
}

$stmt_users->close();
$stmt_work->close();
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
        .alumni-dir:hover {
            background-image: url(img/cvsu2.jpg);
        }

        .myprofile {
            color: black;
            text-align: left;
            padding-left: 6vw;

        }
        
    </style>
</head>

<body style="background-color: #F6F6F6;">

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

    <div class="container mt-5 first" data-wow-delay="0.1s">
        <div class="row">
            <div class="col-md-3" >
                <div class="card profile-card text-center" style="display: flex;padding: 10px; border-radius: 20px; box-shadow: 0 0 7px rgba(0, 0, 0, 0.1); border: none;">
                    <div class="profile-img" style="display: flex;align-items: center;justify-content: center;">
                    <?php
        // Set default profile picture path
        $profile_picture_path = 'img/user.png'; // Default profile picture path
        if (!empty($user['profile_picture'])) {
            $profile_picture_path = htmlspecialchars($user['profile_picture']);
        }
        ?>
                        <img src="<?php echo $profile_picture_path; ?>" class="card-img-top rounded-circle mx-auto mt-1" style="width: 90px; height: 90px; border: 5px solid #08582F; object-fit: cover;">
                    </div>
                    <div class="card-body" style="padding: 0; margin-top: 10px;">
                        <h5 class="card-title" style="margin: 0;"><?php
// Concatenate first_name, middle_name initial, and last_name
$full_name = htmlspecialchars($user['first_name'] . ' ' . substr($user['middle_name'], 0, 1) . '. ' . $user['last_name']);
echo $full_name;
?>
</h5>
                        <p class="card-text" style="margin: 0; "><?php echo htmlspecialchars($user['program']); ?></p>
                        <p class="card-text" style="font-size: 14px;">Class of <?php echo htmlspecialchars($user['year_graduated']); ?></p>
                        <p class="card-text mb-1" style="background-color: #F6F6F6; color: black; font-size: 13px; padding: 5px; border-radius: 10px;"><i class="fa fa-map-pin me-1"></i><?php echo htmlspecialchars($user['address']); ?></p>
                    </div>
                </div>
                <div class="list-group mt-5">
                    <a href="community.php" class="list-group-item list-group-item-action" style="background-color: #F6F6F6; border: none; margin-bottom: 15px; padding: 15px; border-radius: 20px; font-weight: 500;">
                        <i class="fa fa-home me-3" style="margin-left: 10px; font-size: 18px;"></i> Community
                    </a>
                    <a href="alumni-directory.php" class="list-group-item list-group-item-action" style="background-color: #F6F6F6; border: none; margin-bottom: 15px; padding: 15px; border-radius: 20px; font-weight: 500;">
                        <i class="fa fa-users me-3" style="margin-left: 10px; font-size: 18px;"></i> Alumni Directory
                    </a>
                    <a href="careers.php" class="list-group-item list-group-item-action" style="background-color: #F6F6F6; border: none; margin-bottom: 15px; padding: 15px; border-radius: 20px; font-weight: 500;">
                        <i class="fa fa-network-wired me-3" style="margin-left: 10px; font-size: 18px;"></i> Careers & Networking
                    </a>
                    <a href="featured.php" class="list-group-item list-group-item-action" style="background-color: #F6F6F6; border: none; margin-bottom: 15px; padding: 15px; border-radius: 20px; font-weight: 500;">
                        <i class="fa fa-graduation-cap me-3" style="margin-left: 10px; font-size: 18px;"></i> Featured Alumni
                    </a>
                </div>
            </div>

            <div class="col-md-9" style="display: flex;padding: 30px; border-radius: 20px; box-shadow: 0 0 7px rgba(0, 0, 0, 0.1); border: none; background-color: white; margin-bottom:50px">
                <div class="col-md-12" style="text-align: center;">
                
               
                    <div class="container mt-5 first" data-wow-delay="0.1s">
        <div class="row">
            <div class="col-md-3">
                <div class="card profile-card text-center mb-5" style="display: flex;padding: 10px; border-radius: 20px; box-shadow: 0 0 7px rgba(0, 0, 0, 0.1); border: none;">
                    <div class="profile-img" style="display: flex;align-items: center;justify-content: center;">
                    <?php
        // Set default profile picture path
        $profile_picture_path = 'img/user.png'; // Default profile picture path
        if (!empty($user['profile_picture'])) {
            $profile_picture_path = htmlspecialchars($user['profile_picture']);
        }
        ?>
                        <img src="<?php echo $profile_picture_path; ?>" class="card-img-top mx-auto mt-1" style="width: 200px; height: 200px;object-fit: cover; border: 5px solid #08582F;">

                    </div>
                    <div class="card-body" style="padding: 0; margin-top: 10px;">
                        <form action="upload.php" method="post" enctype="multipart/form-data" style="margin-top: 10px;">
                            <input type="file" name="profilePicture" id="profilePicture" style="display: none;" onchange="this.form.submit();">
                        <h5 class="card-title" style="margin: 0;"><?php
// Concatenate first_name, middle_name initial, and last_name
$full_name = htmlspecialchars($user['first_name'] . ' ' . substr($user['middle_name'], 0, 1) . '. ' . $user['last_name']);
echo $full_name;
?>
</h5>
                        <p class="card-text" style="margin: 0;"><?php echo htmlspecialchars($user['program']); ?></p>
                        <p class="card-text" style="font-size: 14px;">Class of <?php echo htmlspecialchars($user['year_graduated']); ?></p>
                        <br> 
                            <strong>Socials:</strong><br>
                                                    <a class="bi bi-facebook me-2" href="<?php echo htmlspecialchars($user['facebook']); ?>" style="font-size: 20px"></a>
                                                    <a class="bi bi-instagram me-2" href="<?php echo htmlspecialchars($user['instagram']); ?>" style="font-size: 20px"></a>
                                                    <a class="bi bi-linkedin me-2" href="<?php echo htmlspecialchars($user['linkedin']); ?>" style="font-size: 20px"></a>
                                                    <a class="bi bi-telegram me-2" href="<?php echo htmlspecialchars($user['telegram']); ?>" style="font-size: 20px"></a>
                                                    <a class="bi bi-whatsapp me-2" href="<?php echo htmlspecialchars($user['whatsapp']); ?>" style="font-size: 20px"></a>

                          </div>

              </div>
              <a href="applied-jobs.php" class="btn btn-success">View Applied Jobs</a>
                    
                </div>
                        
                        <div class="myprofile col-md-9">
                           <style>
  .profile-section {
    display: flex;
    align-items: center;
  }
  .profile-heading {
    font-size: 24px;
    font-weight: bold;
     }
  .edit-profile-link {
    font-size: 16px;
    text-decoration: underline;
    margin-left: 15px;
  }
</style>


<div class="profile-section">
  <h1 class="profile-heading"><h1>My Profile</h1> 
  <p><a href="edit-profile.php" class="edit-profile-link">Edit Profile</a></p>
</div>


                        <p style="margin-bottom: 10px;"><strong>Description:</strong><br><?php echo htmlspecialchars($user['description']); ?></p>
                        <p style="margin-bottom: 10px;"><strong>Address:</strong><br><?php echo htmlspecialchars($user['address']); ?></p>
                        <p style="margin-bottom: 10px;"><strong>Contact Number:</strong><br><?php echo htmlspecialchars($user['phone_number']); ?></p>
                        <p style="margin-bottom: 10px;"><strong>Email:</strong><br><?php echo htmlspecialchars($user['email']); ?></p>
                        <p style="margin-bottom: 10px;"><strong>Present Employment:</strong><br><?php echo htmlspecialchars($user['present_employment']); ?></p>
                        <p style="margin-bottom: 10px;"><strong>Resume:</strong><br> <a href="path/to/resume.pdf" style="color: #006400; text-decoration: none;"><?php if (!empty($user['resume'])): ?>
                    <a href="<?php echo $user['resume']; ?>" class="btn btn-outline-primary mb-2" target="_blank">Download Resume</a>
                <?php else: ?>
                    <p>No resume available</p>
                <?php endif; ?></a></p> 
                <hr>
                <p style="margin-bottom: 10px;"><strong>Work Experiences:</strong><br></p>
                <?php foreach ($work_experiences as $experience): ?>
                    <div  style="border: 1px solid #c2c2c2; padding: 10px; border-radius: 10px">
                    <p style="margin-bottom: 10px;"><strong>Company Name: </strong><?php echo htmlspecialchars($experience['company_name']); ?></p>
                    <p style="margin-bottom: 10px;"><strong>Job Title: </strong><?php echo htmlspecialchars($experience['job_title']); ?></p>
                    <p style="margin-bottom: 10px;"><strong>Start Date: </strong><?php echo htmlspecialchars($experience['start_date']); ?></p>
                    <p style="margin-bottom: 10px;"><strong>End Date: </strong><?php echo htmlspecialchars($experience['end_date']); ?></p>
                    </div>
                    <br>
                <?php endforeach; ?>
                        
                </div>
          
        </div>
    </div>
    <br>
    <br>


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