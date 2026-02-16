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
    while ($row = $result->fetch_assoc()) {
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
    $stmt_jobs = $conn->prepare("SELECT * FROM jobs");
    $stmt_jobs->execute();
    $result_jobs = $stmt_jobs->get_result();

    // Close prepared statements
    $stmt_jobs->close();
} else {
    // Handle case where user is not found
    echo "User not found.";
    exit();
}

// Function to fetch job details from database based on job_id
function fetchJobDetails($conn, $job_id) {
    $job_details = [];

    // Prepare and execute SQL statement to fetch job details
    $stmt = $conn->prepare("SELECT * FROM jobs WHERE id = ?");
    $stmt->bind_param("i", $job_id);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows > 0) {
        $job_details = $result->fetch_assoc();
    }

    $stmt->close();
    return $job_details;
}

// Example job_id from URL parameter or form submission
$job_id = isset($_GET['id']) ? intval($_GET['id']) : null; // Sanitize job ID
// Fetch job details if job_id is provided
if ($job_id) {
    $job_details = fetchJobDetails($conn, $job_id);

    if (!$job_details) {
        echo "Job not found or database error!";
        exit;
    }

    // Assign fetched job details to variables
    $job_name = $job_details['job_name'];
    $job_location = $job_details['job_location'];
    $job_schedule = $job_details['job_schedule'];
    $job_description = $job_details['job_description'];
    $job_responsibilities = $job_details['job_responsibilities'];
    $job_requirements = $job_details['job_requirements'];
    $employer_first_name = $job_details['employer_first_name'];
    $employer_last_name = $job_details['employer_last_name'];
    $employer_email = $job_details['employer_email'];
    $submission_date = $job_details['submission_date'];
    $preferredProgram = $job_details['preferredProgram'];
    $companyName = $job_details['companyName'];
    $employer_full = $employer_first_name . " " . $employer_last_name;

    // Store the job ID in a separate variable
    $fetched_job_id = $job_details['id'];
    
} else {
    echo "No job ID provided!";
    exit();
}

// Function to check if the user has applied for a job
function hasUserApplied($user_id, $job_id, $conn) {
    $stmt = $conn->prepare("SELECT COUNT(*) AS count FROM applications WHERE user_id = ? AND job_id = ?");
    $stmt->bind_param("ii", $user_id, $job_id);
    $stmt->execute();
    $result = $stmt->get_result();
    $row = $result->fetch_assoc();
    $stmt->close();
    return $row['count'] > 0;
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
        .alumni-dir:hover {
            background-image: url(img/cvsu2.jpg);
        }


         .job-header {
            display: flex;
            text-align: center;
            gap:2vw;        
        }

       

        .name {
            font-size: 14px;
            margin: 0 auto;
            color: black;
           text-align: right;
          
        }

        .button {
            display: flex;
            justify-content: space-between;
            margin-top: 10px;
        }
        .button .btn-success {
    background-color: #28a745; /* Green color */
    pointer-events: none; /* Disable pointer events to prevent clicking again */
}

        
    </style>
</head>

<body style="background-color: #F6F6F6;">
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
                <button class="btn btn-primary px-lg-4 rounded-0 d-none d-lg-block" id="login-btn">
    <a href="profile.php">
        <?php
        // Set default profile picture path
        $profile_picture_path = 'img/user.png'; // Default profile picture path
        if (!empty($user['profile_picture'])) {
            $profile_picture_path = htmlspecialchars($user['profile_picture']);
        }
        ?>
        <img src="<?php echo $profile_picture_path; ?>" class="card-img-top rounded-circle mx-auto mt-1" style="width: 60px; height: 60px; border: 2px solid #08582F; object-fit: cover;">
    </a>
</button>
            </div>
        </nav>
        <!-- Navbar End -->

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

            <div class="col-md-9" style="display: flex;padding: 30px; border-radius: 20px; box-shadow: 0 0 7px rgba(0, 0, 0, 0.1); border: none; background-color: white;">
                <div class="col-md-12" style="text-align: center;">
               
                <div class="row">
                    <div class="eprofile">
                        <h3 class="h3" style="color:black;">Careers & Networking</h3>
                </div>
                       <div class ="job-header" style="display: flex; justify-content: space-between">
                             <div>
                             <?php
                        // Set background color based on program
                        $program = $preferredProgram;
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
                              <p style = "padding: 10px; background-color:<?php echo $bg_color?>; border-radius: 30px; font-size:14px; color:white"><?php echo htmlspecialchars($preferredProgram); ?></p>
                              </div>
                            <div style="display: flex">
                                <p style="color:black; font-size:1.5vh;padding-top: 10px; margin-right: 20px"><strong><svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" fill="currentColor" class="bi bi-geo-alt" viewBox="0 0 16 16">
                                        <path d="M12.166 8.94c-.524 1.062-1.234 2.12-1.96 3.07A32 32 0 0 1 8 14.58a32 32 0 0 1-2.206-2.57c-.726-.95-1.436-2.008-1.96-3.07C3.304 7.867 3 6.862 3 6a5 5 0 0 1 10 0c0 .862-.305 1.867-.834 2.94M8 16s6-5.686 6-10A6 6 0 0 0 2 6c0 4.314 6 10 6 10"/>
                                        <path d="M8 8a2 2 0 1 1 0-4 2 2 0 0 1 0 4m0 1a3 3 0 1 0 0-6 3 3 0 0 0 0 6"/>

                                    </svg><?php echo htmlspecialchars($job_location); ?></strong>

                                </p>
                                <p style="color:black; font-size: 1.5vh;padding-top: 10px;"><strong><svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" fill="currentColor" class="bi bi-geo-alt" viewBox="0 0 16 16">
                                        <path d="M12.166 8.94c-.524 1.062-1.234 2.12-1.96 3.07A32 32 0 0 1 8 14.58a32 32 0 0 1-2.206-2.57c-.726-.95-1.436-2.008-1.96-3.07C3.304 7.867 3 6.862 3 6a5 5 0 0 1 10 0c0 .862-.305 1.867-.834 2.94M8 16s6-5.686 6-10A6 6 0 0 0 2 6c0 4.314 6 10 6 10"/>
                                        <path d="M8 8a2 2 0 1 1 0-4 2 2 0 0 1 0 4m0 1a3 3 0 1 0 0-6 3 3 0 0 0 0 6"/>


                                    </svg><?php echo htmlspecialchars($job_schedule); ?></strong>

                                </p>
                            </div> 
                                
                               
                        </div>

                
                <div style = "color: #013220; text-align: left;font-size: 20px"><strong><?php echo htmlspecialchars($job_name); ?></strong>
                    
                       <div class = "col-md-12 mt-1" style=" font-size: 15px;">
                          <strong style = "color: black; margin-left:5px">Job Overview: </strong>
                                <p style = "color: black; margin-left:5px;font: 'Poppins';"><?php echo $job_description; ?></p>
                       </div>
                    
                </div>

                <div style = "color: #013220; text-align: left; font-size: 15px;">
                    
                       <div class = "col-md-12">
                          <strong style = "color: black; margin-left:5px">Responsibilities </strong>
                                <p style = "color: black; margin-left:5px;font: 'Poppins';">
                                <?php echo $job_responsibilities; ?><br>
                                </p>
                       </div>
                       <div class = "col-md-12">
                          <strong style = "color: black; margin-left:5px">Requirements: </strong>
                                <p style = "color: black; margin-left:5px;font: 'Poppins';">
                                <?php echo $job_requirements ; ?><br>
                                </p>
                                <p>
                            If interested, please contact: &nbsp; <strong><?php echo htmlspecialchars($employer_full); ?> </strong>  &nbsp;&nbsp;| &nbsp; &nbsp; <strong> <?php echo htmlspecialchars($employer_email); ?></strong></p>
                       </div>                   
                 </div>
                 <?php
$user_id = $_SESSION['user_id'];
$user_has_applied = hasUserApplied($user_id, $fetched_job_id, $conn);
?>
                 <div class="container">
                    <div class="button">
                        <a href="careers.php" class="btn btn-outline-success"><&nbsp; Back</a>
                        <?php if ($user_has_applied): ?>
            <button class="btn btn-success" disabled>Applied</button>
        <?php else: ?>
            <a class="btn btn-outline-success" data-bs-toggle="modal" data-bs-target="#applyModal">Apply</a>
        <?php endif; ?>
                    </div>


<!-- Apply Modal -->
<div class="modal fade" id="applyModal" tabindex="-1" aria-labelledby="applyModalLabel" aria-hidden="true" style="margin-top: 170px">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="applyModalLabel">Job Application</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
            <form id="applyForm" enctype="multipart/form-data">
    <input type="hidden" id="jobId" name="jobId" value="<?php echo htmlspecialchars($fetched_job_id); ?>">
    <div class="mb-3" style="text-align:left;">
        <label for="fullName" class="form-label">Full Name</label>
        <input type="text" class="form-control" id="fullName" name="fullName" required>
    </div>
    <div class="mb-3" style="text-align:left;">
        <label for="email" class="form-label">Email</label>
        <input type="email" class="form-control" id="email" name="email" required>
    </div>
    <div class="mb-3" style="text-align:left;">
        <label for="resume" class="form-label">Resume</label>
        <input type="file" class="form-control" id="resume" name="resume" required>
    </div>
    <div class="mb-3" style="text-align:left;">
        <label for="coverLetter" class="form-label">Cover Letter</label>
        <textarea class="form-control" id="coverLetter" name="coverLetter" rows="3" required></textarea>
    </div>
    <input type="hidden" id="jobId" name="jobId" value="<?php echo htmlspecialchars($fetched_job_id); ?>">
    <input type="hidden" id="jobPosition" name="jobPosition" value="<?php echo htmlspecialchars($job_name); ?>">

    <button type="submit" class="btn btn-primary">Submit Application</button>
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

    <script>
    // Apply form submission handler
    document.getElementById('applyForm').addEventListener('submit', function(event) {
        event.preventDefault();

        // Get form data
        var fullName = document.getElementById('fullName').value;
        var email = document.getElementById('email').value;
        var resume = document.getElementById('resume').files[0];
        var coverLetter = document.getElementById('coverLetter').value;
        
        // Fetch job_id from hidden input field
        var jobId = document.getElementById('jobId').value;
        var jobPosition = document.getElementById('jobPosition').value;

        // Create FormData object
        var formData = new FormData();
        formData.append('fullName', fullName);
        formData.append('email', email);
        formData.append('resume', resume);
        formData.append('coverLetter', coverLetter);
        formData.append('jobId', jobId);
        formData.append('jobPosition', jobPosition);

        // Send form data to the server using Fetch API
        fetch('apply.php', {
            method: 'POST',
            body: formData
        })
        .then(response => response.text())
        .then(data => {
            // Display success message
            alert(data);

            // Update button to show 'Applied'
            var applyButton = document.querySelector('.button .btn-outline-success[data-bs-target="#applyModal"]');
            applyButton.classList.remove('btn-outline-success');
            applyButton.classList.add('btn-success');
            applyButton.innerHTML = '<i class="bi bi-check"></i>&nbsp;&nbsp; Applied';

            // Close the modal
            var applyModal = new bootstrap.Modal(document.getElementById('applyModal'));
            applyModal.hide();
        })
        .catch(error => {
            console.error('Error:', error);
        });
    });
</script>

</body>

</html>