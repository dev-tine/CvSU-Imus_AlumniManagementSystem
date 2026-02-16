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

// Fetch alumni directory data excluding the current user
$sql_alumni = "SELECT id, first_name, last_name, profile_picture, program, email, phone_number, year_graduated 
               FROM users 
               WHERE status = 1 AND id != ?";
$stmt_alumni = $conn->prepare($sql_alumni);
$stmt_alumni->bind_param("i", $user_id);
$stmt_alumni->execute();
$result_alumni = $stmt_alumni->get_result();

$alumni_directory = [];
if ($result_alumni->num_rows > 0) {
    while ($row = $result_alumni->fetch_assoc()) {
        $alumni_directory[] = $row;
    }
}

// Initialize variables to store search conditions and parameters
$search_conditions = [];
$search_params = ["i", $user_id]; // Start with user_id for all queries

// Check if search term is provided for program
if (isset($_GET['search_program']) && !empty($_GET['search_program'])) {
    $search_conditions[] = "program LIKE ?";
    $search_params[] = "%" . $_GET['search_program'] . "%";
}

// Check if search term is provided for first_name
if (isset($_GET['search_name']) && !empty($_GET['search_name'])) {
    $search_conditions[] = "first_name LIKE ? OR last_name LIKE ?";
    $search_params[] = "%" . $_GET['search_name'] . "%";
    $search_params[] = "%" . $_GET['search_name'] . "%";
}

// Check if search term is provided for email
if (isset($_GET['search_email']) && !empty($_GET['search_email'])) {
    $search_conditions[] = "email LIKE ?";
    $search_params[] = "%" . $_GET['search_email'] . "%";
}

// Build the WHERE clause based on search conditions
$where_clause = "";
if (!empty($search_conditions)) {
    $where_clause = " AND (" . implode(" OR ", $search_conditions) . ")";
}

// Prepare SQL statement with dynamic WHERE clause
$sql_alumni = "SELECT id, first_name, last_name, profile_picture, program, email, phone_number, year_graduated 
               FROM users 
               WHERE status = 1 AND id != ?" . $where_clause;
$stmt_alumni = $conn->prepare($sql_alumni);

// Bind parameters dynamically
foreach ($search_params as $key => $param) {
    $stmt_alumni->bind_param($key === 0 ? "i" : "s", $param);
}

// Execute SQL statement
$stmt_alumni->execute();
$result_alumni = $stmt_alumni->get_result();

// Fetch and store results in $alumni_directory array
$alumni_directory = [];
while ($row = $result_alumni->fetch_assoc()) {
    $alumni_directory[] = $row;
}

// Pagination variables
$results_per_page = 5; // Number of results per page
$total_results = count($alumni_directory); // Total number of results
$total_pages = ceil($total_results / $results_per_page); // Calculate total pages

// Determine current page
$current_page = isset($_GET['page']) ? $_GET['page'] : 1;
$offset = ($current_page - 1) * $results_per_page;

// Fetch alumni data for the current page
$sql_alumni = "SELECT id, first_name, last_name, profile_picture, program, email, phone_number, year_graduated 
               FROM users 
               WHERE status = 1 AND id != ?" . $where_clause . " LIMIT ?, ?";
$stmt_alumni = $conn->prepare($sql_alumni);
$stmt_alumni->bind_param("iii", $user_id, $offset, $results_per_page);
$stmt_alumni->execute();
$result_alumni = $stmt_alumni->get_result();

$alumni_directory = [];
while ($row = $result_alumni->fetch_assoc()) {
    $alumni_directory[] = $row;
}

// Fetch alumni profile and work experiences if id is provided in the URL
if (isset($_GET['id'])) {
    $alumni_id = $_GET['id'];

    // Fetch alumni details based on $alumni_id from the database
    $stmt_alumni_profile = $conn->prepare("SELECT * FROM users WHERE id = ?");
    $stmt_alumni_profile->bind_param("i", $alumni_id);
    $stmt_alumni_profile->execute();
    $result_alumni_profile = $stmt_alumni_profile->get_result();

    if ($result_alumni_profile->num_rows > 0) {
        $alumni_profile = $result_alumni_profile->fetch_assoc();

        // Fetch work experiences of the alumni
        $stmt_alumni_work = $conn->prepare("SELECT * FROM work_experiences WHERE user_id = ?");
        $stmt_alumni_work->bind_param("i", $alumni_id);
        $stmt_alumni_work->execute();
        $result_alumni_work = $stmt_alumni_work->get_result();

        // Store work experiences in an array
        $alumni_work_experiences = [];
        while ($row = $result_alumni_work->fetch_assoc()) {
            $alumni_work_experiences[] = $row;
        }

        // Close the prepared statement
        $stmt_alumni_work->close();
        
    } else {
        echo "Alumni not found.";
    }

    $stmt_alumni_profile->close();
}

$stmt_user->close();
$stmt_work->close();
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
            <a href="community.php" class="nav-item nav-link active">Community</a>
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
                    <a href="alumni-directory.php" class="list-group-item list-group-item-action" style="box-shadow: 0 0 7px rgba(0, 0, 0, 0.1); border: none; margin-bottom: 15px; padding: 15px; border-radius: 20px; font-weight: 500;">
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

                        <div class="col-md-9" style="display: flex;padding: 30px; border-radius: 25px; box-shadow: 0 0 7px rgba(0, 0, 0, 0.1); border: none; background-color: white;">
                    <body>
                            <div class="container">
                                <a class="btn btn-outline-primary mb-4" href="alumni-directory.php" style="font-style: none; font-size: 12px">← Back to Directory</a>

                                     <div class="col-md-4 text-center">
                                     <?php
        // Set default profile picture path
        $profile_picture_path = 'img/user.png'; // Default profile picture path
        if (!empty($alumni_profile['profile_picture'])) {
            $profile_picture_path = htmlspecialchars($alumni_profile['profile_picture']);
        }
        ?>
                        <img src="<?php echo $profile_picture_path; ?>" class="card-img-top rounded-circle mx-auto mt-1" style="width: 200px; height: 200px; border: 5px solid #08582F; object-fit: cover;">
                                    </div>
                                    <div style="text-align: center;">
                                            <p class="mt-4" style="font-weight: 700; color:#08582F;"><?php
// Concatenate first_name, middle_name initial, and last_name
$full_name = htmlspecialchars($alumni_profile['first_name'] . ' ' . substr($alumni_profile['middle_name'], 0, 1) . '. ' . $alumni_profile['last_name']);
echo $full_name;
?></p>
                                            <p><?php echo htmlspecialchars($alumni_profile['program']);?></p>
                                            <p>Class of <?php echo htmlspecialchars($alumni_profile['year_graduated']);?></p>
                                            <strong>Socials:</strong><br>
                                                    <a class="bi bi-facebook me-2" href="<?php echo htmlspecialchars($alumni_profile['facebook']);?>" style="font-size: 20px;"></a>
                                                    <a class="bi bi-instagram me-2" href="<?php echo htmlspecialchars($alumni_profile['instagram']);?>" style="font-size: 20px;"></a>
                                                    <a class="bi bi-linkedin me-2" href="<?php echo htmlspecialchars($alumni_profile['linkedin']);?>" style="font-size: 20px;"></a>
                                                    <a class="bi bi-telegram me-2" href="<?php echo htmlspecialchars($alumni_profile['telegram']);?>" style="font-size: 20px;"></a>
                                                    <a class="bi bi-whatsapp me-2" href="<?php echo htmlspecialchars($alumni_profile['whatsapp']);?>" style="font-size: 20px;"></a>
                                                </div>
                                        </div>
                                        <div class="vertical-divider d-none d-md-block" style="border-left: 1px solid black; height: auto; margin: 0 10px;"></div>


                                        <div class="col-md-9">
                                    <div class="profile-content" style="padding: 20px">
                                        <h2>Alumni Profile</h2>
                                        <strong>Description:</strong>
                                        <?php if (!empty($alumni_profile['description'])): ?><p><?php echo htmlspecialchars($alumni_profile['description']);?><?php else: ?><p><i>No description</i></p><?php endif; ?></p>
                                        <div class="row">
                                            <div class="col-md-12">
                                                <strong>Address:</strong>
                                                <p><?php echo htmlspecialchars($alumni_profile['address']);?></p>
                                            </div>
                                            <div class="col-md-6">
                                                <strong>Contact Number:</strong>
                                                <p><?php echo htmlspecialchars($alumni_profile['phone_number']);?></p>
                                            </div>
                                            <div class="col-md-6">
                                                <strong>Email:</strong>
                                                <p><?php echo htmlspecialchars($alumni_profile['email']);?></p>
                                            </div>
                                            <div class="col-md-12">
                                                <strong>Present Employment:</strong>
                                                <p><?php echo htmlspecialchars($alumni_profile['present_employment']);?></p>
                                            </div>
                                            <div class="col-md-12">
                                                <strong>Resume:</strong><?php if (!empty($alumni_profile['resume'])): ?>
                                                <a href="<?php echo $alumni_profile['resume']; ?>" class="btn btn-outline-primary mb-2" target="_blank">Download Resume</a>
                <?php else: ?>
                    <p><i>No resume available</i></p>
                <?php endif; ?></a></p> 
                                            </div>
                                            <hr>
                                            <p style="margin-bottom: 10px;"><strong>Work Experiences:</strong><br></p>
                                            <?php if (!empty($alumni_profile['resume'])): ?> 
                                            <?php foreach ($alumni_work_experiences as $work_exp): ?>
                                                <div  style="border: 1px solid #c2c2c2; padding: 10px; border-radius: 10px; margin-bottom: 10px; width: 80%;">
                                                <p style="margin-bottom: 10px;"><strong>Company Name: </strong><?php echo htmlspecialchars($work_exp['company_name']); ?></p>
                                                <p style="margin-bottom: 10px;"><strong>Job Title: </strong><?php echo htmlspecialchars($work_exp['job_title']); ?></p>
                                                <p style="margin-bottom: 10px;"><strong>Start Date: </strong><?php echo htmlspecialchars($work_exp['start_date']); ?></p>
                                                <p style="margin-bottom: 10px;"><strong>End Date: </strong><?php echo htmlspecialchars($work_exp['end_date']); ?></p>
                                                </div>
                                                <br>
                                            <?php endforeach; ?>
                                            <?php else: ?>
                    <p><i>No work exprience</i></p>
                <?php endif; ?>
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
                </div>
            </div>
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