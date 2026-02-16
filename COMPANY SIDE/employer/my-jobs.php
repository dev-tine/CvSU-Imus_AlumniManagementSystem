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

// Fetch company data for the logged-in user
$sql_company = "SELECT * FROM company WHERE email = ?";
$stmt_company = $conn->prepare($sql_company);
$stmt_company->bind_param("s", $user_email);
$stmt_company->execute();
$result_company = $stmt_company->get_result();

$company_data = [];
if ($result_company->num_rows > 0) {
    $company_data = $result_company->fetch_assoc();
}

// Fetch jobs data for the logged-in user
$sql_jobs = "SELECT * FROM jobs WHERE employer_email = ? ORDER BY id DESC";
$stmt_jobs = $conn->prepare($sql_jobs);
$stmt_jobs->bind_param("s", $user_email);
$stmt_jobs->execute();
$result_jobs = $stmt_jobs->get_result();

$jobs_data = [];
if ($result_jobs->num_rows > 0) {
    while ($row = $result_jobs->fetch_assoc()) {
        $jobs_data[] = $row;
    }
}

// Close the connections
$stmt_company->close();
$stmt_jobs->close();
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

		<div class="main-wrapper">
		
			<div class="breadcrumb-wrapper">
			
				<div class="container">
				
					<ol class="breadcrumb-list booking-step">
						<li><a href="../"><?= !empty($company_data['company_name']) ? htmlspecialchars($company_data['company_name']) : '--' ?></a></li>
						<li><span>My Jobs</span></li>
					</ol>
					
				</div>
				
			</div>

			
			<div class="admin-container-wrapper">
    <div class="container">
        <div class="GridLex-gap-15-wrappper">
            <div class="GridLex-grid-noGutter-equalHeight">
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
                                        <li >
                                            <a href="./"><i class="fa fa-user"></i> Profile</a>
                                        </li>
                                        <li>
                                            <a href="change-password.php"><i class="fa fa-key"></i> Change Password</a>
                                        </li>
                                        <li class="active">
                                            <a href="my-jobs.php"><i class="fa fa-bookmark"></i> Posted Jobs</a>
                                        </li>
                                        <li>
                                            <a href="../logout.php"><i class="fa fa-sign-out"></i> Logout</a>
                                        </li>
                                    </ul>
                                </div>
                            </div>
                <div class="GridLex-col-9_sm-8_xs-12">
                    <div class="admin-content-wrapper">
                        <div class="admin-section-title">
                            <h2 style="text-transform: uppercase;">Posted Jobs</h2>
                        </div>
                        <div class="job-item-grid-wrapper">
                            <div class="GridLex-gap-30">
							<div class="GridLex-grid-noGutter-equalHeight">
    <?php
    foreach ($jobs_data as $job) {
        $jobcity = htmlspecialchars($job['preferredProgram']);
        $jobcountry = htmlspecialchars($job['job_location']);
        $type = htmlspecialchars($job['job_schedule']);
        $title = htmlspecialchars($job['job_name']);
        $deadline = htmlspecialchars($job['deadline']);

        // Determine the job type label
        $sta = '';
        if ($type == "Freelance") {
            $sta = '<span class="label label-success">Freelance</span>';
        } elseif ($type == "Part-time") {
            $sta = '<span class="label label-danger">Part-time</span>';
        } elseif ($type == "Full-time") {
            $sta = '<span class="label label-warning">Full-time</span>';
        }
    ?>
    <div class="GridLex-col-4_sm-6_xs-6_xss-12">
        <div class="job-item-grid">
            <div class="labeling">
                <?php echo $sta; ?>
            </div>
            <a target="_blank" href="../explore-job.php?jobid=<?php echo urlencode($job['id']); ?>">
                <div class="image">
                    <div class="vertical-middle">
                        <?php if (!empty($company_data['company_logo'])): ?> 
                            <img src="<?= htmlspecialchars($company_data['company_logo']) ?>" alt="Company Logo" style="width: 250px; height: 130px; object-fit: cover;">
                        <?php else: ?>
                            <center>No Logo Available</center><br>
                        <?php endif; ?>
                    </div>
                </div>
                <div class="content">
                    <h4 class="heading"><?php echo $title; ?></h4>
                    <p class="location"><i class="fa fa-map-marker text-primary"></i> <strong class="text-primary"><?php echo $jobcountry; ?></strong> - <?php echo $jobcity; ?></p>
                    <p class="date text-muted font12 font-italic">Deadline - <?php echo $deadline; ?></p>
                </div>
            </a>
            <div class="content-bottom">
                <div class="sub-category">
                    <a href="edit-job.php?jobid=<?php echo urlencode($job['id']); ?>">Edit Job</a>
                    <a onclick="return confirm('Are you sure you want to delete this job?')" href="drop-job.php?job_id=<?= $job['id']; ?>">Delete Job</a>
                </div>
            </div>
        </div>
    </div>
    <?php
    }
    ?>
</div>

                            </div>
                        </div>
                        <div class="pager-wrapper">
                            <ul class="pager-list">
                                <!-- Pagination logic will need to be added here if necessary -->
                                <li class="paging-nav"><a href="my-jobs.php?page=PrevPage"><i class="fa fa-chevron-left"></i></a></li>
                                <li class="paging-nav active"><a href="my-jobs.php?page=1">1</a></li>
                                <li class="paging-nav"><a href="my-jobs.php?page=NextPage"><i class="fa fa-chevron-right"></i></a></li>
                            </ul>
                        </div>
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


</body>



</html>