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

// Processing form data when form is submitted
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Escape user inputs for security
    $employer_first_name = $conn->real_escape_string($_POST['employerFirstName']);
    $employer_last_name = $conn->real_escape_string($_POST['employerLastName']);
    $employer_phone = $conn->real_escape_string($_POST['employerPhone']);
    $employer_email = $conn->real_escape_string($_POST['employerEmail']);
    $job_name = $conn->real_escape_string($_POST['jobName']);
    $job_location = $conn->real_escape_string($_POST['jobLocation']);
    $job_schedule = $conn->real_escape_string($_POST['jobSchedule']);
    $job_description = $conn->real_escape_string($_POST['jobDescription']);
    $job_responsibilities = $conn->real_escape_string($_POST['jobResponsibilities']);
    $job_requirements = $conn->real_escape_string($_POST['jobRequirements']);
    $job_company = $conn->real_escape_string($_POST['jobCompany']);
    $preferredProgram = $conn->real_escape_string($_POST['preferredProgram']);
    
    // Insert data into mysql database
    $sql = "INSERT INTO jobs (employer_first_name, employer_last_name, employer_phone, employer_email, job_name, job_location, job_schedule, job_description, job_responsibilities, job_requirements, companyName, preferredProgram, status)
            VALUES ('$employer_first_name', '$employer_last_name', '$employer_phone', '$employer_email', '$job_name', '$job_location', '$job_schedule', '$job_description', '$job_responsibilities', '$job_requirements', '$job_company', '$preferredProgram', 'pending')";
    
    if ($conn->query($sql) === TRUE) {
        header("Location: submit-success.php");
        exit();
    } else {
        echo "Error: " . $sql . "<br>" . $conn->error;
    }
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
                <p style="font-size: 25px; color: black; font-weight: 550;">Submit a Job</p>
                <p style="font-size: 17px;color: black; text-align: justify;">Are you looking to hire talented individuals from Cavite State University for your organization? We welcome submissions for job opportunities to be featured on our alumni website's careers page. Whether it's a position exclusively for CvSU alumni or open to the public, we invite you to share the details using the form below. Submissions are subject to review before publication. Thank you for enriching our community with career opportunities!</p>
                <form method="post" action="<?php echo $_SERVER["PHP_SELF"]; ?>">
                    <p style="font-size: 25px; color: black; font-weight: 550; margin-top: 40px;">About Employer (You)</p>
                    <div class="row">
                        <div class="col-lg-6">
                            <label for="employerFirstName">Employer First Name </label>
                            <input type="text" class="form-control" id="employerFirstName" name="employerFirstName" required placeholder="First Name">
                        </div>
                        <div class="col-lg-6">
                            <label for="employerLastName">Employer Last Name</label>
                            <input type="text" class="form-control" id="employerLastName" name="employerLastName" required placeholder="Last Name">
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-lg-6" style="margin-top: 15px;">
                            <label for="employerPhone">Employer Phone</label>
                            <input type="text" class="form-control" id="employerPhone" name="employerPhone" required placeholder="Phone Number">
                        </div>
                        <div class="col-lg-6" style="margin-top: 15px;">
                            <label for="employerEmail">Employer Email</label>
                            <input type="email" class="form-control" id="employerEmail" name="employerEmail" required placeholder="Email">
                        </div>
                    </div>
                    <p style="font-size: 25px; color: black; font-weight: 550; margin-top: 40px;">About the Job</p>
                    <div class="row">
                        <div class="col-lg-6">
                            <label for="jobName">Job Name</label>
                            <input type="text" class="form-control" id="jobName" name="jobName" required placeholder="Name of the Job">
                        </div>
                        <div class="col-lg-6">
                            <label for="jobCompany">Company Name</label>
                            <input type="text" class="form-control" id="jobCompany" name="jobCompany" required placeholder="Name of the Company">
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-lg-6" style="margin-top: 15px;">
                            <label for="jobLocation">Job Location</label>
                            <select class="form-control" id="jobLocation" name="jobLocation" required>
                                <option value="">Select Job Location</option>
                                <option value="Alfonso">Alfonso</option>
                                <option value="Amadeo">Amadeo</option>
                                <option value="Bacoor">Bacoor</option>
                                <option value="Carmona">Carmona</option>
                                <option value="Cavite City">Cavite City</option>
                                <option value="Dasmariñas">Dasmariñas</option>
                                <option value="General Trias">General Trias</option>
                                <option value="Imus">Imus</option>
                                <option value="Indang">Indang</option>
                                <option value="Kawit">Kawit</option>
                                <option value="Magallanes">Magallanes</option>
                                <option value="Maragondon">Maragondon</option>
                                <option value="Mendez">Mendez</option>
                                <option value="Naic">Naic</option>
                                <option value="Noveleta">Noveleta</option>
                                <option value="Rosario">Rosario</option>
                                <option value="Silang">Silang</option>
                                <option value="Tagaytay">Tagaytay</option>
                                <option value="Tanza">Tanza</option>
                                <option value="Trece Martires">Trece Martires</option>
                                <option value="Gen. Mariano Alvarez (GMA)">Gen. Mariano Alvarez (GMA)</option>
                                <option value="Outside Cavite">Outside Cavite</option>
                            </select>
                        </div>
                        <div class="col-lg-6" style="margin-top: 15px;">
                            <label for="workSchedule">Part Time or Full Time?</label>
                            <select class="form-control" id="workSchedule" name="jobSchedule" required>
                                <option value="">Select Work Schedule</option>
                                <option value="Part Time">Part Time</option>
                                <option value="Full Time">Full Time</option>
                            </select>
                        </div>
                        <div class="col-lg-12" style="margin-top: 15px;">
                        <label for="preferredProgram">Preferred Program</label>
            <select name="preferredProgram" class="form-control" id="preferredProgram" style="height: 43px" required>
                <option value="" disabled selected>Program...</option>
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
                    </div>
                    <div class="row">
                        <div class="col-lg-12" style="margin-top: 15px;">
                            <label for="jobDescription">Job Description</label>
                            <textarea class="form-control" id="jobDescription" name="jobDescription" required style="height: 150px;"></textarea>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-lg-12" style="margin-top: 15px;">
                            <label for="jobResponsibilities">Job Responsibilities</label>
                            <textarea class="form-control numbered-points" id="jobResponsibilities" name="jobResponsibilities" required style="height: 150px;"></textarea>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-lg-12" style="margin-top: 15px;">
                            <label for="jobRequirements">Job Requirements</label>
                            <textarea class="form-control numbered-points" id="jobRequirements" name="jobRequirements" required style="height: 150px;"></textarea>
                        </div>
                    </div>
                    <div class="button-submit" style="margin-top: 60px; display: flex; align-items: center; justify-content: center; margin-bottom: 60px;">
                        <button class="button-submit" type="submit" style="height: 40px; width: 150px; background-color: #355E3B; border-radius: 5px; color: white; border: none;">Submit</button>
                    </div>
                </form>
                </div>
            </div>
        </div>        
    </div>

    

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
                    <a class="btn btn-link" href="">Home</a>
                    <a class="btn btn-link" href="">About</a>
                    <a class="btn btn-link" href="">Community</a>
                    <a class="btn btn-link" href="">News & Events</a>
                    <a class="btn btn-link" href="">Contact Us</a>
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

            <script>
    function formatNumberedPoints(textarea) {
        const lines = textarea.value.split('\n');
        const formattedLines = lines.map((line, index) => {
            const trimmedLine = line.trim();
            if (trimmedLine && !/^\d+\.\s/.test(trimmedLine)) {
                return (index + 1) + '. ' + trimmedLine;
            }
            return line;
        });
        textarea.value = formattedLines.join('\n');
    }

    document.addEventListener('DOMContentLoaded', () => {
        const textareas = document.querySelectorAll('textarea.numbered-points');
        textareas.forEach(textarea => {
            textarea.addEventListener('input', () => formatNumberedPoints(textarea));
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