<?php
// Start the session
session_start();

// Enable error reporting for debugging
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Check if the user is logged in by verifying if the session variables are set
if (!isset($_SESSION['user_id']) || !isset($_SESSION['email'])) {
    header("Location: ../login.php");
    exit();
}

// Database credentials
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "alumni_management";

// Create connection
$conn = new mysqli($servername, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Get the logged-in user's email from the session
$user_email = $_SESSION['email'];

// Fetch current data from the company table where the email matches the logged-in user
$sql = "SELECT * FROM company WHERE email = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("s", $user_email);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows > 0) {
    $company = $result->fetch_assoc();
    $employer_phone = $company['phone_number']; 
} else {
    echo "No company data found for this user.";
    exit();
}

// Process form data when form is submitted
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Escape user inputs for security
    $job_name = $conn->real_escape_string($_POST['job_name']);
    $job_location = $conn->real_escape_string($_POST['job_location']);
    $job_schedule = $conn->real_escape_string($_POST['job_schedule']);
    $job_description = $conn->real_escape_string($_POST['job_description']);
    $job_responsibilities = $conn->real_escape_string($_POST['job_responsibilities']);
    $job_requirements = $conn->real_escape_string($_POST['job_requirements']);
    $preferredProgram = $conn->real_escape_string($_POST['preferred_program']);
    $deadline = $conn->real_escape_string($_POST['deadline']);
    $experience = $conn->real_escape_string($_POST['experience']);
    $submission_date = date('Y-m-d'); // Use the current date

    // Get the logged-in user's email
    $employer_email = $_SESSION['email'];

    // Fetch the company name from the logged-in user's data
    $sql = "SELECT company_name FROM company WHERE email = ?";
    $stmt = $conn->prepare($sql);

    // Check if prepare() failed
    if (!$stmt) {
        die("Prepare failed: " . $conn->error);
    }

    $stmt->bind_param("s", $employer_email);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows > 0) {
        $company = $result->fetch_assoc();
        $company_name = $company['company_name'];
    } else {
        echo "No company data found for this user.";
        exit();
    }

    // Insert data into mysql database
    $sql = "INSERT INTO jobs (employer_first_name, employer_last_name, employer_phone, employer_email, job_name, job_location, job_schedule, job_description, job_responsibilities, job_requirements, companyName, preferredProgram, status, reason_for_decline, date, deadline, experience) 
            VALUES (?, 'Company', ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, 'posted', '', ?, ?, ?)";

    $stmt = $conn->prepare($sql);

    // Check if prepare() failed
    if (!$stmt) {
        die("Prepare failed: " . $conn->error);
    }

    // Bind parameters
    $stmt->bind_param("ssssssssssssss", $company_name, $employer_phone, $employer_email, $job_name, $job_location, $job_schedule, $job_description, $job_responsibilities, $job_requirements, $company_name, $preferredProgram, $submission_date, $deadline, $experience);

    if ($stmt->execute()) {
        header("Location: my-jobs.php");
        exit();
    } else {
        echo "Error: " . $stmt->error;
    }

    // Close statement
    $stmt->close();
}

// Close the statement and connection
$stmt->close();
$conn->close();
?>


<!doctype html>
<html lang="en">
<head>

	<meta charset="utf-8">
	<meta http-equiv="X-UA-Compatible" content="IE=edge">
	<meta name="viewport" content="width=device-width, initial-scale=1">

	<title>Cvsu Imus | Company	</title>
	<meta name="description" content="Online Job Management / Job Portal" />
	<meta name="keywords" content="job, work, resume, applicants, application, employee, employer, hire, hiring, human resource management, hr, online job management, company, worker, career, recruiting, recruitment" />
	<meta name="author" content="BwireSoft">
	<meta name="viewport" content="width=device-width, initial-scale=1, maximum-scale=1">
	<meta property="og:image" content="http://<?php echo "$actual_link"; ?>/images/banner.jpg" />
    <meta property="og:image:secure_url" content="https://<?php echo "$actual_link"; ?>/images/banner.jpg" />
    <meta property="og:image:type" content="image/jpeg" />
    <meta property="og:image:width" content="500" />
    <meta property="og:image:height" content="300" />
    <meta property="og:image:alt" content="Nightingale Jobs" />
    <meta property="og:description" content="Online Job Management / Job Portal" />

	<link rel="shortcut icon" href="../img/cvsu.png">

	<link rel="stylesheet" type="text/css" href="../bootstrap/css/bootstrap.min.css" media="screen">	
	<link href="../css/animate.css" rel="stylesheet">
	<link href="../css/main.css" rel="stylesheet">
	<link href="../css/component.css" rel="stylesheet">
	

	
	<link rel="stylesheet" href="../icons/linearicons/style.css">
	<link rel="stylesheet" href="../icons/font-awesome/css/font-awesome.min.css">
	<link rel="stylesheet" href="../icons/simple-line-icons/css/simple-line-icons.css">
	<link rel="stylesheet" href="../icons/ionicons/css/ionicons.css">
	<link rel="stylesheet" href="../icons/pe-icon-7-stroke/css/pe-icon-7-stroke.css">
	<link rel="stylesheet" href="../icons/rivolicons/style.css">
	<link rel="stylesheet" href="../icons/flaticon-line-icon-set/flaticon-line-icon-set.css">
	<link rel="stylesheet" href="../icons/flaticon-streamline-outline/flaticon-streamline-outline.css">
	<link rel="stylesheet" href="../icons/flaticon-thick-icons/flaticon-thick.css">
	<link rel="stylesheet" href="../icons/flaticon-ventures/flaticon-ventures.css">

	<link href="../css/style.css" rel="stylesheet">

	
</head>


<body class="not-transparent-header">

	<div class="container-wrapper">

	<header id="header">



<nav class="navbar navbar-default navbar-fixed-top navbar-sticky-function">

<header id="header">

<nav class="navbar navbar-default navbar-fixed-top navbar-sticky-function">

	<div class="container">
		
		<div class="logo-wrapper">
			<div class="logo">
				<a href="index.php"><img src="../img/logo1.png" alt="Logo" /></a>
			</div>
		</div>
		
		

		<div class="nav-mini-wrapper" style="float: right;">
			<ul class="nav-mini sign-in">
				<li><a href="../logout.php">logout</a></li>
				<li><a href="./">Profile</a></li>
			</ul>
		</div>
	
	</div>
	
	<div id="slicknav-mobile"></div>
	
</nav>


</header>
	
	<div id="slicknav-mobile"></div>
	
</nav>


</header>

		<div class="main-wrapper">
		
			<div class="breadcrumb-wrapper">
			
				<div class="container">
				
					<ol class="breadcrumb-list booking-step">
						<li><a href="../">Home</a></li>
						<li><a ><?= !empty($company['company_name']) ? htmlspecialchars($company['company_name']) : '--' ?></a></li>
						<li><span>Post a Job</span></li>
					</ol>
					
				</div>
				
			</div>

			
			<div class="section sm">
			
				<div class="container">
				
					<div class="row">
						
							<div class="col-sm-5 col-md-4" style="height: 100%">
							
							<div class="GridLex-col-3_sm-4_xs-12" >
                                <div class="admin-sidebar" >
                                    <div class="admin-user-item for-employer">
                                    <div class="image">
                                        <?php if (!empty($company['company_logo'])): ?> 
                                            <img src="<?= htmlspecialchars($company['company_logo']) ?>" alt="Company Logo" style="max-width: 150px; max-height: 150px;object-fit: cover;">
                                        <?php else: ?>
                                            <center>No Logo Available</center><br>
                                        <?php endif; ?>
                                    </div>	
                                        <h4><b><?= !empty($company['company_name']) ? htmlspecialchars($company['company_name']) : '--' ?></b></h4>
										<p>Email: <i><?= !empty($company['email']) ? htmlspecialchars($company['email']) : '--' ?></i></p>
                                    </div>
                                    <div class="admin-user-action text-center">
                                        <a href="post-job.php" class="btn btn-primary btn-sm btn-inverse">Post a Job</a>
                                    </div>
                                    <ul class="admin-user-menu clearfix">
                                        <li>
                                            <a href="./"><i class="fa fa-user"></i> Profile</a>
                                        </li>
                                        <li>
                                            <a href="change-password.php"><i class="fa fa-key"></i> Change Password</a>
                                        </li>
                                        <li>
                                            <a href="my-jobs.php"><i class="fa fa-bookmark"></i> Posted Jobs</a>
                                        </li>
                                        <li>
                                            <a href="../logout.php"><i class="fa fa-sign-out"></i> Logout</a>
                                        </li>
                                    </ul>
                                </div>
                            </div>
					
							</div>
							
							<div class="col-sm-7 col-md-8">
							
								<div class="company-detail-wrapper">

									<div class="company-detail-company-overview  mt-0 clearfix">
										
										<div class="section-title-02">
											<h3 class="text-left" style="text-transform: uppercase;">Post a Job</h3>
										</div>

										<div class="container-rounded">
										<form class="post-form-wrapper" action="post-job.php" method="POST" autocomplete="off">
    <div class="row gap-20">

        <!-- Job Title -->
        <div class="col-sm-12 col-md-12">
            <div class="form-group">
                <label>Job Name</label>
                <input name="job_name" required type="text" class="form-control job-name-input" placeholder="Enter Job Name">
            </div>
        </div>

        <!-- City -->
        <div class="col-sm-4 col-md-4">
            <div class="form-group">
                <label>City/Town</label>
                <input name="job_location" required type="text" class="form-control" placeholder="Enter City/Town">
            </div>
        </div>

        <!-- Preferred Program -->
        <div class="col-sm-4 col-md-4">
            <div class="form-group">
                <label>Preferred Program</label>
                <select name="preferred_program" required class="selectpicker show-tick form-control" data-live-search="true">
                    <option value="" disabled selected>Program</option>
                    <option value="BS Business Management">BS Business Management</option>
                    <option value="BS Hospitality Management">BS Hospitality Management</option>
                    <option value="BS Entrepreneurship">BS Entrepreneurship</option>
                    <option value="BS Secondary Education">BS Secondary Education</option>
                    <option value="BS Early Childhood Education">BS Early Childhood Education</option>
                    <option value="BS Office Administration">BS Office Administration</option>
                    <option value="AB Journalism">AB Journalism</option>
                    <option value="BS Psychology">BS Psychology</option>
                    <option value="BS Information Technology">BS Information Technology</option>
                    <option value="BS Computer Science" class="course-black">BS Computer Science</option>
                </select>
            </div>
        </div>

        <!-- Job Type -->
        <div class="col-sm-4 col-md-4">
            <div class="form-group">
                <label>Job Type:</label>
                <select name="job_schedule" required class="selectpicker show-tick form-control" data-live-search="false" data-selected-text-format="count > 3" data-done-button="true" data-done-button-text="OK" data-none-selected-text="All">
                    <option value="" selected>Select</option>
                    <option value="Full-time">Full-time</option>
                    <option value="Part-time">Part-time</option>
                </select>
            </div>
        </div>

        <!-- Closing Date -->
        <div class="col-sm-4 col-md-4">
            <div class="form-group">
                <label>Closing Date</label>
                <input name="deadline" required type="date" class="form-control">
            </div>
        </div>

        <!-- Experience -->
        <div class="col-sm-4 col-md-4">
            <div class="form-group">
                <label>Experience:</label>
                <select name="experience" required class="selectpicker show-tick form-control" data-live-search="false">
                    <option value="" selected>Select</option>
                    <option value="Expert">Expert</option>
                    <option value="2 Years">2 Years</option>
                    <option value="3 Years">3 Years</option>
                    <option value="4 Years">4 Years</option>
                    <option value="5 Years">5 Years</option>
                    <option value="Optional">Optional</option>
                </select>
            </div>
        </div>

        <!-- Job Overview -->
        <div class="col-sm-12 col-md-12">
            <div class="form-group bootstrap3-wysihtml5-wrapper">
                <label>Job Overview</label>
                <textarea class="form-control bootstrap3-wysihtml5" name="job_description" required placeholder="Enter job overview..." style="height: 200px;"></textarea>
            </div>
        </div>

        <!-- Job Responsibilities -->
        <div class="col-sm-12 col-md-12">
            <div class="form-group bootstrap3-wysihtml5-wrapper">
                <label>Job Responsibilities</label>
                <textarea name="job_responsibilities" required class="form-control bootstrap3-wysihtml5" placeholder="Enter responsibilities..." style="height: 200px;"></textarea>
            </div>
        </div>

        <!-- Job Requirements -->
        <div class="col-sm-12 col-md-12">
            <div class="form-group bootstrap3-wysihtml5-wrapper">
                <label>Job Requirements</label>
                <textarea name="job_requirements" required class="form-control bootstrap3-wysihtml5" placeholder="Enter requirements..." style="height: 200px;"></textarea>
            </div>
        </div>

        <!-- Submit Button -->
        <div class="col-sm-12 mt-30 text-center">
            <button type="submit" class="btn btn-light-blue btn-lg">Post Your Job</button>
        </div>

    </div>
</form>


									</div>

		          <style>
								.container-rounded {
								border: 1px solid #ddd; /* Border color */
								border-radius: 8px; /* Rounded corners */
								padding: 20px; /* Padding inside the container */
								background-color: #fff; /* Background color */
								box-shadow: 0 2px 4px rgba(0,0,0,0.1); /* Optional shadow for better visual effect */
								max-width: 1200px; /* Optional: Adjust the maximum width of the container */
								margin: auto; /* Center the container */
							}

							/* Style for the form elements and submit button */
							.post-form-wrapper {
								border: none; /* Remove the form border */
							}

							/* Custom class for job title input */
							.job-title-input {
								width: 100%; /* Full width to align with other elements */
							}

							/* Style for the submit button */
							.btn-light-blue {
								background-color: #add8e6; /* Light blue color */
								color: #000; /* Text color */
								border: none; /* Remove border */
								border-radius: 4px; /* Rounded corners */
								padding: 10px 20px; /* Padding */
							}

							.btn-light-blue:hover {
								background-color: #87ceeb; /* Slightly darker blue on hover */
							}

							/* Centering the button */
							.text-center {
								text-align: center;
							}

					</style>	
				</div> 
			</div>
		</div>
	</div>
</div> 

<div> 

</div>

<div id="back-to-top">
   <a href="#"><i class="ion-ios-arrow-up"></i></a>
</div>


<script type="text/javascript" src="../js/jquery-1.11.3.min.js"></script>
<script type="text/javascript" src="../js/jquery-migrate-1.2.1.min.js"></script>
<script type="text/javascript" src="../bootstrap/js/bootstrap.min.js"></script>
<script type="text/javascript" src="../js/bootstrap-modalmanager.js"></script>
<script type="text/javascript" src="../js/bootstrap-modal.js"></script>
<script type="text/javascript" src="../js/smoothscroll.js"></script>
<script type="text/javascript" src="../js/jquery.easing.1.3.js"></script>
<script type="text/javascript" src="../js/jquery.waypoints.min.js"></script>
<script type="text/javascript" src="../js/wow.min.js"></script>
<script type="text/javascript" src="../js/jquery.slicknav.min.js"></script>
<script type="text/javascript" src="../js/jquery.placeholder.min.js"></script>
<script type="text/javascript" src="../js/bootstrap-tokenfield.js"></script>
<script type="text/javascript" src="../js/typeahead.bundle.min.js"></script>
<script type="text/javascript" src="../js/bootstrap3-wysihtml5.min.js"></script>
<script type="text/javascript" src="../js/bootstrap-select.min.js"></script>
<script type="text/javascript" src="../js/jquery-filestyle.min.js"></script>
<script type="text/javascript" src="../js/bootstrap-select.js"></script>
<script type="text/javascript" src="../js/ion.rangeSlider.min.js"></script>
<script type="text/javascript" src="../js/handlebars.min.js"></script>
<script type="text/javascript" src="../js/jquery.countimator.js"></script>
<script type="text/javascript" src="../js/jquery.countimator.wheel.js"></script>
<script type="text/javascript" src="../js/slick.min.js"></script>
<script type="text/javascript" src="../js/easy-ticker.js"></script>
<script type="text/javascript" src="../js/jquery.introLoader.min.js"></script>
<script type="text/javascript" src="../js/jquery.responsivegrid.js"></script>
<script type="text/javascript" src="../js/customs.js"></script>

<script type="text/javascript" src="../js/fileinput.min.js"></script>
<script type="text/javascript" src="../js/customs-fileinput.js"></script>




<script type="text/javascript" src="../js/jquery.sheepItPlugin.js"></script>
<script type="text/javascript" src="../js/customs-sheepItPlugin.js"></script>

</body>

</html>