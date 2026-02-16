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

// Check if jobid is set in the URL
if (isset($_GET['jobid'])) {
    $job_id = intval($_GET['jobid']);

    // Fetch job details
    $sql_job = "SELECT * FROM jobs WHERE id = ? AND employer_email = ?";
    $stmt_job = $conn->prepare($sql_job);
    $stmt_job->bind_param("is", $job_id, $_SESSION['email']);
    $stmt_job->execute();
    $result_job = $stmt_job->get_result();

    if ($result_job->num_rows > 0) {
        // Fetch job data
        $job_data = $result_job->fetch_assoc();
    } else {
        // Handle the case when the job is not found or not authorized
        echo "Job not found or you are not authorized to edit this job.";
        exit();
    }

    // Close the statement
    $stmt_job->close();

    // Fetch company details
    $sql_company = "SELECT * FROM company WHERE email = ?";
    $stmt_company = $conn->prepare($sql_company);
    $stmt_company->bind_param("s", $_SESSION['email']);
    $stmt_company->execute();
    $result_company = $stmt_company->get_result();

    if ($result_company->num_rows > 0) {
        // Fetch company data
        $company_data = $result_company->fetch_assoc();
    } else {
        // Handle the case when the company data is not found
        echo "Company information not found.";
        exit();
    }

    // Close the statement
    $stmt_company->close();
} else {
    // Redirect back if no job ID is provided
    header("Location: my-jobs.php?message=No job selected for editing");
    exit();
}

// Close the connection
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

<div class="container">
	
	<div class="logo-wrapper">
		<div class="logo">
			<a href="../"><img src="../img/logo1.png" alt="Logo" /></a>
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

		<div class="main-wrapper">
		
			<div class="breadcrumb-wrapper">
			
				<div class="container">
				
					<ol class="breadcrumb-list booking-step">
						<li><a href="../">Home</a></li>
						<li><a href="../"><?= htmlspecialchars($job_data['employer_first_name']); ?></a></li>
						<li><a href="../"><?= htmlspecialchars($job_data['job_name']); ?></a></li>
					</ol>
					
				</div>
				
			</div>

			
			<div class="section sm">
			
				<div class="container">
				
					<div class="row">
						
							<div class="col-sm-5 col-md-4">
							<div class="GridLex-col-3_sm-4_xs-12">
                                <div class="admin-sidebar">
                                    <div class="admin-user-item for-employer">
                                    <div class="image">
                                        <?php if (!empty($company_data['company_logo'])): ?> 
                                            <img src="<?= htmlspecialchars($company_data['company_logo']) ?>" alt="Company Logo" style="max-width: 150px; max-height: 150px;object-fit: cover;">
                                        <?php else: ?>
                                            <center>No Logo Available</center><br>
                                        <?php endif; ?>
                                    </div>
                                        <h4><b><?= !empty($company_data['company_name']) ? htmlspecialchars($company_data['company_name']) : '--' ?></b></h4>
										<p>Email: <i><?= !empty($company_data['email']) ? htmlspecialchars($company_data['email']) : '--' ?></i></p>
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
											<h3 class="text-left"><b><?= htmlspecialchars($job_data['job_name']); ?></b></h3>
										</div>

										<form class="post-form-wrapper" action="update-job.php" method="POST" autocomplete="off">
    <!-- Include this hidden field in the form -->
    <input type="hidden" name="job_id" value="<?= htmlspecialchars($job_data['id']); ?>">

    <!-- Job Title -->
    <div class="col-sm-12 col-md-12">
        <div class="form-group">
            <label>Job Name</label>
            <input name="job_name" value="<?= htmlspecialchars($job_data['job_name']); ?>" required type="text" class="form-control job-name-input" placeholder="Enter Job Name">
        </div>
    </div>

    <!-- City -->
    <div class="col-sm-4 col-md-4">
        <div class="form-group">
            <label>City/Town</label>
            <input name="job_location" value="<?= htmlspecialchars($job_data['job_location']); ?>" required type="text" class="form-control" placeholder="Enter City/Town">
        </div>
    </div>

    <!-- Preferred Program -->
    <div class="col-sm-4 col-md-4">
        <div class="form-group">
            <label>Preferred Program</label>
            <select name="preferredProgram" required class="selectpicker show-tick form-control" data-live-search="true">
                <option value="" disabled>Program</option>
                <option value="BS Business Management" <?= $job_data['preferredProgram'] == 'BS Business Management' ? 'selected' : ''; ?>>BS Business Management</option>
                <option value="BS Hospitality Management" <?= $job_data['preferredProgram'] == 'BS Hospitality Management' ? 'selected' : ''; ?>>BS Hospitality Management</option>
                <option value="BS Entrepreneurship" <?= $job_data['preferredProgram'] == 'BS Entrepreneurship' ? 'selected' : ''; ?>>BS Entrepreneurship</option>
                <option value="BS Secondary Education" <?= $job_data['preferredProgram'] == 'BS Secondary Education' ? 'selected' : ''; ?>>BS Secondary Education</option>
                <option value="BS Early Childhood Education" <?= $job_data['preferredProgram'] == 'BS Early Childhood Education' ? 'selected' : ''; ?>>BS Early Childhood Education</option>
                <option value="BS Office Administration" <?= $job_data['preferredProgram'] == 'BS Office Administration' ? 'selected' : ''; ?>>BS Office Administration</option>
                <option value="AB Journalism" <?= $job_data['preferredProgram'] == 'AB Journalism' ? 'selected' : ''; ?>>AB Journalism</option>
                <option value="BS Psychology" <?= $job_data['preferredProgram'] == 'BS Psychology' ? 'selected' : ''; ?>>BS Psychology</option>
                <option value="BS Information Technology" <?= $job_data['preferredProgram'] == 'BS Information Technology' ? 'selected' : ''; ?>>BS Information Technology</option>
                <option value="BS Computer Science" class="course-black" <?= $job_data['preferredProgram'] == 'BS Computer Science' ? 'selected' : ''; ?>>BS Computer Science</option>
            </select>
        </div>
    </div>

    <!-- Job Type -->
    <div class="col-sm-4 col-md-4">
        <div class="form-group">
            <label>Job Type:</label>
            <select name="job_schedule" required class="selectpicker show-tick form-control" data-live-search="false" data-selected-text-format="count > 3" data-done-button="true" data-done-button-text="OK" data-none-selected-text="All">
                <option value="" <?= empty($job_data['job_schedule']) ? 'selected' : ''; ?>>Select</option>
                <option value="Full-time" <?= $job_data['job_schedule'] == 'Full-time' ? 'selected' : ''; ?>>Full-time</option>
                <option value="Part-time" <?= $job_data['job_schedule'] == 'Part-time' ? 'selected' : ''; ?>>Part-time</option>
            </select>
        </div>
    </div>

    <!-- Closing Date -->
    <div class="col-sm-4 col-md-4">
        <div class="form-group">
            <label>Closing Date</label>
            <input name="deadline" value="<?= htmlspecialchars($job_data['deadline']); ?>" required type="date" class="form-control">
        </div>
    </div>

    <!-- Experience -->
    <div class="col-sm-4 col-md-4">
        <div class="form-group">
            <label>Experience:</label>
            <select name="experience" required class="selectpicker show-tick form-control" data-live-search="false">
                <option value="" <?= empty($job_data['experience']) ? 'selected' : ''; ?>>Select</option>
                <option value="Expert" <?= $job_data['experience'] == 'Expert' ? 'selected' : ''; ?>>Expert</option>
                <option value="2 Years" <?= $job_data['experience'] == '2 Years' ? 'selected' : ''; ?>>2 Years</option>
                <option value="3 Years" <?= $job_data['experience'] == '3 Years' ? 'selected' : ''; ?>>3 Years</option>
                <option value="4 Years" <?= $job_data['experience'] == '4 Years' ? 'selected' : ''; ?>>4 Years</option>
                <option value="5 Years" <?= $job_data['experience'] == '5 Years' ? 'selected' : ''; ?>>5 Years</option>
            </select>
        </div>
    </div>

    <!-- Job Overview -->
    <div class="col-sm-12 col-md-12">
        <div class="form-group bootstrap3-wysihtml5-wrapper">
            <label>Job Overview</label>
            <textarea class="form-control bootstrap3-wysihtml5" name="job_description" required placeholder="Enter job overview..." style="height: 200px;"><?= htmlspecialchars($job_data['job_description']); ?></textarea>
        </div>
    </div>

    <!-- Job Responsibilities -->
    <div class="col-sm-12 col-md-12">
        <div class="form-group bootstrap3-wysihtml5-wrapper">
            <label>Job Responsibilities</label>
            <textarea name="job_responsibilities" required class="form-control bootstrap3-wysihtml5" placeholder="Enter responsibilities..." style="height: 200px;"><?= htmlspecialchars($job_data['job_responsibilities']); ?></textarea>
        </div>
    </div>

    <!-- Job Requirements -->
    <div class="col-sm-12 col-md-12">
        <div class="form-group bootstrap3-wysihtml5-wrapper">
            <label>Job Requirements</label>
            <textarea name="job_requirements" required class="form-control bootstrap3-wysihtml5" placeholder="Enter requirements..." style="height: 200px;"><?= htmlspecialchars($job_data['job_requirements']); ?></textarea>
        </div>
    </div>

    <!-- Submit Button -->
    <div class="col-sm-12 mt-30 text-center">
        <button type="submit" class="btn btn-light-blue btn-lg">Update Job</button>
    </div>
</form>
										
									</div>
									
							


								</div>

							</div>
						
						</div>
						
					</div>
				
				</div>
			
			</div>

		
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