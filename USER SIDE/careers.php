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

// Fetch featured alumni details
$sql = "SELECT full_name, title, description, alumni_picture_path FROM featured_alumni WHERE status='posted'";
$result = $conn->query($sql);

$alumni_data = [];
if ($result->num_rows > 0) {
    while($row = $result->fetch_assoc()) {
        // Adjust the image path
        $row['alumni_picture_path'] = str_replace('../../../uploads', '../uploads', $row['alumni_picture_path']);
        $alumni_data[] = $row;
    }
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

    // Fetch job listings from jobs table
    $stmt_jobs = $conn->prepare("SELECT * FROM jobs WHERE status = 'posted'");
    $stmt_jobs->execute();
    $result_jobs = $stmt_jobs->get_result();

    // Close prepared statements
    $stmt_jobs->close();
} else {
    // Handle case where user is not found
    echo "User not found.";
    exit();
}

function truncateText($text, $limit) {
    // Check if the length of $text is greater than the limit
    if (strlen($text) > $limit) {
        // Truncate $text to the nearest word within the limit
        $text = substr($text, 0, $limit); 
        // Find the last space within the truncated text
        $text = substr($text, 0, strrpos($text, ' '));
        // Add "..." to indicate truncation
        $text = $text . '...';
    }
    return $text;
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
</head>

<body style="background-color: #F6F6F6 ">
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
                    <a href="community.php" class="list-group-item list-group-item-action" style= "background-color: #F6F6F6;border: none; margin-bottom: 15px; padding: 15px; border-radius: 20px; font-weight: 500;">
                        <i class="fa fa-home me-3" style="margin-left: 10px; font-size: 18px;"></i> Community
                    </a>
                    <a href="alumni-directory.php" class="list-group-item list-group-item-action" style="background-color: #F6F6F6; border: none; margin-bottom: 15px; padding: 15px; border-radius: 20px; font-weight: 500;">
                        <i class="fa fa-users me-3" style="margin-left: 10px; font-size: 18px;"></i> Alumni Directory
                    </a>
                    <a href="careers.php" class="list-group-item list-group-item-action" style="box-shadow: 0 0 7px rgba(0, 0, 0, 0.1); border: none; margin-bottom: 15px; padding: 15px; border-radius: 20px; font-weight: 500;">
                        <i class="fa fa-network-wired me-3" style="margin-left: 10px; font-size: 18px;"></i> Careers & Networking
                    </a>
                    <a href="featured.php" class="list-group-item list-group-item-action" style="background-color: #F6F6F6; border: none; margin-bottom: 15px; padding: 15px; border-radius: 20px; font-weight: 500;">
                        <i class="fa fa-graduation-cap me-3" style="margin-left: 10px; font-size: 18px;"></i> Featured Alumni
                    </a>
                </div>
            </div>
            <style>
                .conts {
                    padding: 30px;
                    border-radius: 20px;
                    box-shadow: 0 0 7px rgba(0, 0, 0, 0.1);
                    border: none;
                    background-color: white;
                    margin-bottom: 50px;
                }
                .addjob {
                    display: flex;
                    align-items: center;
                    justify-content: space-between; /* Optional: space between elements */
                }
                .addjob h3 {
                    margin-left: 15vw; /* Remove default margin to align properly */
                    font-family: 'Poppins', sans-serif;
                    color: black;
                }
                .addjob button {
                    margin-left: 20px; /* Adjust as needed */
                }
                .job-header {
                    display: flex;
                    justify-content: space-between;
                    align-items: center;
                    margin-bottom: 10px; /* Optional: adjust spacing */
                }
                .job-header p {
                    margin: 0;
                }
            </style>
            
            <div class="container conts col-md-9 d-flex justify-content-center align-items-start"> 
    <div class="row" style="text-align: center;">
        <div class="addjob mb-4">
            <h3 class="h3" style="font-family: 'Poppins'; color: black;">Careers & Networking</h3>
            <a href="submit.php" class="btn btn-outline-success">+ Add Job</a>
        </div>
        <div class="form-group">
<select id="programFilter" class="form-select mb-3">
                <option value="">All Programs</option>
                <option value="BS Business Management">BS Business Management</option>
                <option value="BS Hospitality Management">BS Hospitality Management</option>
                <option value="BS Entrepreneurship">BS Entrepreneurship</option>
                <option value="BS Secondary Education">BS Secondary Education</option>
                <option value="BS Early Childhood Education">BS Early Childhood Education</option>
                <option value="BS Office Administration">BS Office Administration</option>
                <option value="AB Journalism">AB Journalism</option>
                <option value="BS Psychology">BS Psychology</option>
                <option value="BS Information Technology">BS Information Technology</option>
                <option value="BS Computer Science">BS Computer Science</option>
            </select>
            </div>
            <?php while ($row = $result_jobs->fetch_assoc()) { ?>
                <div class="col-md-4 mb-3 job-card" data-program="<?php echo htmlspecialchars($row['preferredProgram']); ?>">
                <div class="card profile-card" style="display: flex; padding: 10px; border-radius: 20px; border: 1px solid #ddd;">
                    <div class="card-body">
                        <div class="job-header">
                        <?php
                        // Set background color based on program
                        $program = $row["preferredProgram"];
                        $bg_color = "";
                        switch ($program) {
                            case "BS Business Management":
                                $bg_color = "#800000"; // Maroon
                                break;
                            case "BS Hospitality Management":
                                $bg_color = "#000080"; // Navy Blue
                                break;
                            case "BS Entrepreneurship":
                                $bg_color = "#FF8C00"; // Dark Orange (Princeton Orange)
                                break;
                            case "BS Secondary Education":
                            case "BS Early Childhood Education":
                                $bg_color = "#D4AF37"; // Metallic Yellow
                                break;
                            case "BS Office Administration":
                                $bg_color = "#FFA500"; // Orange
                                break;
                            case "AB Journalism":
                                $bg_color = "#808080"; // Gray
                                break;
                            case "BS Psychology":
                                $bg_color = "#FF0000"; // Red
                                break;
                            case "BS Information Technology":
                                $bg_color = "#000000"; // Black
                                break;
                            case "BS Computer Science":
                                $bg_color = "#4576ff"; // Cadet Blue (Cerulean Blue)
                                break;
                            default:
                                $bg_color = "#FFFFFF"; // Default color (white or any other color you prefer)
                                break;
                        }
                        ?>
                            <p class="card-text mb-1" style="background-color: <?php echo $bg_color ?>; width: 20vh; font-size: 12px; border-radius: 20px; color: white">
                                
                            <?php echo htmlspecialchars($row['preferredProgram']); ?></p>
                            <p style="font-size: 10px;">
    <?php echo date("m/d/y", strtotime($row['submission_date'])); ?>
</p>
                        </div>
                        <div style="color: #013220; text-align: left; font-size: 2vh;"><strong><?php echo htmlspecialchars($row['job_name']); ?></strong></div>
                        <p style="font-size: 12px; text-align: left;">
                            <?php
                            // Truncate the job description to 150 characters and append "..." if necessary
                            $job_description = htmlspecialchars($row['job_description']);
                            echo strlen($job_description) > 150 ? substr($job_description, 0, 100) . '...' : $job_description;
                            ?>
                        </p>                        <div style="font-size: 1.5vh; color: black; text-align: start;">
                            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-geo-alt" viewBox="0 0 16 16">
                                <path d="M12.166 8.94c-.524 1.062-1.234 2.12-1.96 3.07A32 32 0 0 1 8 14.58a32 32 0 0 1-2.206-2.57c-.726-.95-1.436-2.008-1.96-3.07C3.304 7.867 3 6.862 3 6a5 5 0 0 1 10 0c0 .862-.305 1.867-.834 2.94M8 16s6-5.686 6-10A6 6 0 0 0 2 6c0 4.314 6 10 6 10"/>
                                <path d="M8 8a2 2 0 1 1 0-4 2 2 0 0 1 0 4m0 1a3 3 0 1 0 0-6 3 3 0 0 0 0 6"/>
                            </svg>
                            <strong><?php echo htmlspecialchars($row['job_location']); ?></strong>
                            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-geo-alt" viewBox="0 0 16 16">
                                <path d="M12.166 8.94c-.524 1.062-1.234 2.12-1.96 3.07A32 32 0 0 1 8 14.58a32 32 0 0 1-2.206-2.57c-.726-.95-1.436-2.008-1.96-3.07C3.304 7.867 3 6.862 3 6a5 5 0 0 1 10 0c0 .862-.305 1.867-.834 2.94M8 16s6-5.686 6-10A6 6 0 0 0 2 6c0 4.314 6 10 6 10"/>
                                <path d="M8 8a2 2 0 1 1 0-4 2 2 0 0 1 0 4m0 1a3 3 0 1 0 0-6 3 3 0 0 0 0 6"/>
                            </svg>
                            <strong><?php echo htmlspecialchars($row['job_schedule']); ?></strong>
                        </div>
                        <hr>
                        <div style="text-align: left; display: flex; justify-content: space-between; align-items: center;">
                            <div>
                                <svg xmlns="http://www.w3.org/2000/svg" width="25" height="25" fill="currentColor" class="bi bi-person-circle" viewBox="0 0 16 16">
                                    <path d="M11 6a3 3 0 1 1-6 0 3 3 0 0 1 6 0"/>
                                    <path fill-rule="evenodd" d="M0 8a8 8 0 1 1 16 0A8 8 0 0 1 0 8m8-7a7 7 0 0 0-5.468 11.37C3.242 11.226 4.805 10 8 10s4.757 1.225 5.468 2.37A7 7 0 0 0 8 1"/>
                                </svg>
                                &nbsp;&nbsp;<strong><?php echo htmlspecialchars($row['companyName']); ?></strong>
                            </div>
                            <a href="view-job.php?id=<?php echo $row['id']; ?>" class="btn btn-outline-success">View</a>
                        </div>
                    </div>
                </div>
            </div>
        <?php } ?>
        <!-- No Job Available message -->
        <div class="no-job-message" style="display: none; font-style: italic;">
            No jobs available for selected program.
        </div>
    </div>
</div>

        </div>
    </div>
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.5.1/jquery.min.js"></script>

<script>
    $(document).ready(function() {
        $('#programFilter').change(function() {
            var selectedProgram = $(this).val().toLowerCase(); // Get selected program

            var jobCards = $('.job-card');
            var noJobMessage = $('.no-job-message');

            jobCards.each(function() {
                var jobProgram = $(this).data('program').toLowerCase(); // Get job's program

                if (selectedProgram === '' || jobProgram === selectedProgram) {
                    $(this).show(); // Show job card if it matches selected program or no filter
                } else {
                    $(this).hide(); // Hide job card if it does not match selected program
                }
            });

            // Check if there are visible job cards
            var visibleJobs = jobCards.filter(':visible');

            // Show or hide the "No Job Available" message
            if (visibleJobs.length === 0) {
                noJobMessage.show(); // Show message if no jobs are visible
            } else {
                noJobMessage.hide(); // Hide message if jobs are visible
            }
        });
    });
</script>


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