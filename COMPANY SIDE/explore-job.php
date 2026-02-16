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
    if (!$stmt_job) {
        die("Prepare failed: " . $conn->error);
    }
    $stmt_job->bind_param("is", $job_id, $_SESSION['email']);
    $stmt_job->execute();
    $result_job = $stmt_job->get_result();

    if ($result_job->num_rows > 0) {
        // Fetch job data
        $job_data = $result_job->fetch_assoc();
    } else {
        // Handle the case when the job is not found or not authorized
        echo "Job not found or you are not authorized to view this job.";
        exit();
    }

    // Close the statement
    $stmt_job->close();

    // Fetch company details
    $sql_company = "SELECT * FROM company WHERE email = ?";
    $stmt_company = $conn->prepare($sql_company);
    if (!$stmt_company) {
        die("Prepare failed: " . $conn->error);
    }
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
    header("Location: my-jobs.php?message=No job selected for viewing");
    exit();
}

// Close the connection
$conn->close();
?>



<head>

	<meta charset="utf-8">
	<meta http-equiv="X-UA-Compatible" content="IE=edge">
	<meta name="viewport" content="width=device-width, initial-scale=1">

	<title>CvSU Imus | Company	</title>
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

	<link rel="shortcut icon" href="img/cvsu.png">

	<link rel="stylesheet" type="text/css" href="bootstrap/css/bootstrap.min.css" media="screen">	
	<link href="css/animate.css" rel="stylesheet">
	<link href="css/main.css" rel="stylesheet">
	<link href="css/component.css" rel="stylesheet">
	
	<link rel="stylesheet" href="icons/linearicons/style.css">
	<link rel="stylesheet" href="icons/font-awesome/css/font-awesome.min.css">
	<link rel="stylesheet" href="icons/simple-line-icons/css/simple-line-icons.css">
	<link rel="stylesheet" href="icons/ionicons/css/ionicons.css">
	<link rel="stylesheet" href="icons/pe-icon-7-stroke/css/pe-icon-7-stroke.css">
	<link rel="stylesheet" href="icons/rivolicons/style.css">
	<link rel="stylesheet" href="icons/flaticon-line-icon-set/flaticon-line-icon-set.css">
	<link rel="stylesheet" href="icons/flaticon-streamline-outline/flaticon-streamline-outline.css">
	<link rel="stylesheet" href="icons/flaticon-thick-icons/flaticon-thick.css">
	<link rel="stylesheet" href="icons/flaticon-ventures/flaticon-ventures.css">

	<link href="css/style.css" rel="stylesheet">

	 <script type="text/javascript">
   function update(str)
   {
	   
	var txt;
    var r = confirm("Are you sure you want to apply this job , you can not UNDO");
    if (r == true) {
		document.getElementById("data").innerHTML = "Please wait...";
         var xmlhttp;

      if (window.XMLHttpRequest)
      {
        xmlhttp=new XMLHttpRequest();
      }
      else
      {
        xmlhttp=new ActiveXObject("Microsoft.XMLHTTP");
      }	

      xmlhttp.onreadystatechange = function() {
        if(xmlhttp.readyState == 4 && xmlhttp.status == 200)
        {
          document.getElementById("data").innerHTML = xmlhttp.responseText;
        }
      }

      xmlhttp.open("GET","app/apply-job.php?opt="+str, true);
      xmlhttp.send();
    } else {

    }

  }
</script>

	
</head>

<body class="not-transparent-header">

	<div class="container-wrapper">


		<header id="header">

		<nav class="navbar navbar-default navbar-fixed-top navbar-sticky-function">

<div class="container">
	
	<div class="logo-wrapper">
		<div class="logo">
			<a href="employer/index.php"><img src="img/logo1.png" alt="Logo" /></a>
		</div>
	</div>
	
	

	<div class="nav-mini-wrapper" style="float: right;">
		<ul class="nav-mini sign-in">
			<li><a href="index.php">logout</a></li>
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
						<li><a href="employer/my-jobs.php">Posted Jobs</a></li>
						<li><a target="_blank" href="employer/index.php"><?= htmlspecialchars($company_data['company_name']); ?></a></li>
						<li><span><?= htmlspecialchars($job_data['job_name']); ?></span></li>
					</ol>
					
				</div>
				
			</div>
			
			<div class="section sm">
			
				<div class="container">
				
					<div class="row">
						
						<div class="col-md-10 col-md-offset-1">
						
							<div class="job-detail-wrapper">
							
								<div class="job-detail-header text-center">
											
									<h2 class="heading mb-15"><b><?= htmlspecialchars($job_data['job_name']); ?></b></h2>
								
									<div class="meta-div clearfix mb-25">
										<span>at <a target="_blank" href="employer/index.php"><?= htmlspecialchars($job_data['employer_first_name']); ?></a> as </span>
										<?= htmlspecialchars($job_data['job_schedule']); ?> worker
									</div>
									
									<ul class="meta-list clearfix">
										<li>
											<h4 class="heading">Location:</h4>
											<?= htmlspecialchars($job_data['job_location']); ?>
										</li>
										<li>
											<h4 class="heading">Deadline:</h4>
											<?= htmlspecialchars($job_data['deadline']); ?>
										</li>
										<li>
											<h4 class="heading">Experience</h4>
											<?= htmlspecialchars($job_data['experience']); ?>
										</li>
										<li>
											<h4 class="heading">Posted: </h4>
											<?= htmlspecialchars($job_data['submission_date']); ?>
										</li>
									</ul>
									
								</div>
					
								
								<div class="job-detail-content mt-30 clearfix">
								
									<h3>Job Description</h3>

									<p><?= htmlspecialchars($job_data['job_description']); ?></p>

									
									<h3>Job Responsibilities</h3>
									
                                    <p><?= $job_data['job_responsibilities']; ?></p>
									
									<h3>Requirements:</h3>
                                    <p><?= $job_data['job_requirements']; ?></p>
								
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

<script type="text/javascript" src="js/jquery-1.11.3.min.js"></script>
<script type="text/javascript" src="js/jquery-migrate-1.2.1.min.js"></script>
<script type="text/javascript" src="bootstrap/js/bootstrap.min.js"></script>
<script type="text/javascript" src="js/bootstrap-modalmanager.js"></script>
<script type="text/javascript" src="js/bootstrap-modal.js"></script>
<script type="text/javascript" src="js/smoothscroll.js"></script>
<script type="text/javascript" src="js/jquery.easing.1.3.js"></script>
<script type="text/javascript" src="js/jquery.waypoints.min.js"></script>
<script type="text/javascript" src="js/wow.min.js"></script>
<script type="text/javascript" src="js/jquery.slicknav.min.js"></script>
<script type="text/javascript" src="js/jquery.placeholder.min.js"></script>
<script type="text/javascript" src="js/bootstrap-tokenfield.js"></script>
<script type="text/javascript" src="js/typeahead.bundle.min.js"></script>
<script type="text/javascript" src="js/bootstrap3-wysihtml5.min.js"></script>
<script type="text/javascript" src="js/bootstrap-select.min.js"></script>
<script type="text/javascript" src="js/jquery-filestyle.min.js"></script>
<script type="text/javascript" src="js/bootstrap-select.js"></script>
<script type="text/javascript" src="js/ion.rangeSlider.min.js"></script>
<script type="text/javascript" src="js/handlebars.min.js"></script>
<script type="text/javascript" src="js/jquery.countimator.js"></script>
<script type="text/javascript" src="js/jquery.countimator.wheel.js"></script>
<script type="text/javascript" src="js/slick.min.js"></script>
<script type="text/javascript" src="js/easy-ticker.js"></script>
<script type="text/javascript" src="js/jquery.introLoader.min.js"></script>
<script type="text/javascript" src="js/jquery.responsivegrid.js"></script>
<script type="text/javascript" src="js/customs.js"></script>


</body>

</html>