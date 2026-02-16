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
} else {
    echo "No company data found for this user.";
    exit();
}

// Handle form submission
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Collect and sanitize form data
    $company_name = $_POST['company'];
    $established_in = $_POST['year'];
    $company_type = $_POST['type'];
    $people = $_POST['people'];
    $website = $_POST['website'];
    $city = $_POST['city'];
    $street = $_POST['street'];
    $zip_code = $_POST['zip_code'];
    $country = $_POST['country'];
    $phone_number = $_POST['phone_number'];
    $email = $_POST['email'];
    $background = $_POST['background'];
    $services = $_POST['services'];
    $expertise = $_POST['expertise'];

    // Prepare and execute the update statement
    $stmt_update = $conn->prepare("UPDATE company SET 
        company_name=?, 
        established_in=?, 
        company_type=?, 
        people=?, 
        website=?, 
        city=?, 
        street=?, 
        zip_code=?, 
        country=?, 
        phone_number=?, 
        email=?, 
        background=?, 
        services=?, 
        expertise=? 
        WHERE email=?");

    $stmt_update->bind_param("sssssssssssssss", 
        $company_name, 
        $established_in, 
        $company_type, 
        $people, 
        $website, 
        $city, 
        $street, 
        $zip_code, 
        $country, 
        $phone_number, 
        $email, 
        $background, 
        $services, 
        $expertise,
        $user_email
    );
    $stmt_update->execute();
    $stmt_update->close();

    // Handle file upload
    if (isset($_FILES['company_logo']) && $_FILES['company_logo']['error'] == 0) {
        $company_logo_path = '../../uploads/' . basename($_FILES['company_logo']['name']);
        
        // Move uploaded file to target directory
        if (move_uploaded_file($_FILES['company_logo']['tmp_name'], $company_logo_path)) {
            // Update the file path in the database
            $stmt_update_picture = $conn->prepare("UPDATE company SET company_logo=? WHERE email=?");
            $stmt_update_picture->bind_param("ss", $company_logo_path, $user_email);
            $stmt_update_picture->execute();
            $stmt_update_picture->close();
        } else {
            echo "Sorry, there was an error uploading your file.";
        }
    }

    // Redirect to the same page to see the updates
    header("Location: index.php");
    exit();
}

// Close the database connection
$conn->close();

// Set the time zone to Philippine time
date_default_timezone_set('Asia/Manila');
$last_login = date("F j, Y, g:i a"); // Format the date as per your requirement
?>


<!doctype html>
<html lang="en">
<head>

    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>CvSU Imus - COMPANY</title>
    <meta name="description" content="Online Job Management / Job Portal" />
    <meta name="keywords" content="job, work, resume, applicants, application, employee, employer, hire, hiring, human resource management, hr, online job management, company, worker, career, recruiting, recruitment" />
    <meta name="author" content="BwireSoft">
    <meta name="viewport" content="width=device-width, initial-scale=1, maximum-scale=1">
    <meta property="og:image" content="http://yourlink.com/images/banner.jpg" />
    <meta property="og:image:secure_url" content="https://yourlink.com/images/banner.jpg" />
    <meta property="og:image:type" content="image/jpeg" />
    <meta property="og:image:width" content="500" />
    <meta property="og:image:height" content="300" />
    <meta property="og:image:alt" content="Bwire Jobs" />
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
                            <li><a href="../logout.php">Logout</a></li>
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
                        <li><a href="../">CvSU Imus | Company</a></li>
                        <li><span>Profile</span></li>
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
                                        <?php if (!empty($company['company_logo'])): ?> 
                                            <img src="<?= htmlspecialchars($company['company_logo']) ?>" alt="Company Logo" style="max-width: 150px; max-height: 150px;object-fit: cover;">
                                        <?php else: ?>
                                            <center>No Logo Available</center><br>
                                        <?php endif; ?>
                                    </div>
                                        <h4><b><?= !empty($company['company_name']) ? htmlspecialchars($company['company_name']) : '--' ?></b></h4>
                                    </div>
                                    <div class="admin-user-action text-center">
                                        <a href="post-job.php" class="btn btn-primary btn-sm btn-inverse">Post a Job</a>
                                    </div>
                                    <ul class="admin-user-menu clearfix">
                                        <li class="active">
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

                            

                            <div class="GridLex-col-9_sm-8_xs-12">
        <div class="admin-content-wrapper">
            <div class="admin-section-title">
                <h2 style="text-transform: uppercase;">Profile</h2>
                <p>Your last login: <span class="text-primary"><?= $last_login ?></span></p>
            </div>

            <!-- Static Content for View Mode -->
            <div id="static-view" class="post-form-wrapper">
                <div class="row gap-20">
                    <!-- Static Content for View Mode -->
                    <div class="col-sm-12 col-md-8">
                        <div class="form-group">
                            <label>Company Name</label>
                            <p class="form-control-static"><?= !empty($company['company_name']) ? htmlspecialchars($company['company_name']) : '--' ?></p>
                        </div>
                    </div>
                    <div class="clear"></div>

                    <div class="col-sm-6 col-md-4">
                        <div class="form-group">
                            <label>Established In</label>
                            <p class="form-control-static"><?= htmlspecialchars($company['established_in']) ?></p>
                        </div>
                    </div>
                    
                    <div class="col-sm-6 col-md-4">
                        <div class="form-group">
                            <label>Type</label>
                            <p class="form-control-static"><?= !empty($company['company_type']) ? htmlspecialchars($company['company_type']) : '--' ?></p>
                        </div>
                    </div>

                    <div class="clear"></div>

                    <div class="form-group">
                        <div class="col-sm-6 col-md-4">
                            <label>People</label>
                            <p class="form-control-static"><?= !empty($company['people']) ? htmlspecialchars($company['people']) : '--' ?></p>
                        </div>
                        <div class="col-sm-6 col-md-4">
                            <label>Website</label>
                            <p class="form-control-static"><?= !empty($company['website']) ? htmlspecialchars($company['website']) : '--' ?></p>
                        </div>
                    </div>

                    <div class="clear"></div>

                    <div class="col-sm-6 col-md-4">
                        <div class="form-group">
                            <label>City/Town</label>
                            <p class="form-control-static"><?= !empty($company['city']) ? htmlspecialchars($company['city']) : '--' ?></p>
                        </div>
                    </div>

                    <div class="col-sm-6 col-md-4">
                        <div class="form-group">
                            <label>Street</label>
                            <p class="form-control-static"><?= !empty($company['street']) ? htmlspecialchars($company['street']) : '--' ?></p>
                        </div>
                    </div>

                    <div class="clear"></div>

                    <div class="col-sm-6 col-md-4">
                        <div class="form-group">
                            <label>Zip Code</label>
                            <p class="form-control-static"><?= !empty($company['zip_code']) ? htmlspecialchars($company['zip_code']) : '--' ?></p>
                        </div>
                    </div>

                    <div class="col-sm-6 col-md-4">
                        <div class="form-group">
                            <label>Country</label>
                            <p class="form-control-static"><?= !empty($company['country']) ? htmlspecialchars($company['country']) : '--' ?></p>
                        </div>
                    </div>

                    <div class="clear"></div>

                    <div class="col-sm-6 col-md-4">
                        <div class="form-group">
                            <label>Phone Number</label>
                            <p class="form-control-static"><?= !empty($company['phone_number']) ? htmlspecialchars($company['phone_number']) : '--' ?></p>
                        </div>
                    </div>

                    <div class="col-sm-6 col-md-4">
                        <div class="form-group">
                            <label>Email Address</label>
                            <p class="form-control-static"><?= !empty($company['email']) ? htmlspecialchars($company['email']) : '--' ?></p>
                        </div>
                    </div>

                    <div class="clear"></div>

                    <div class="col-sm-12 col-md-12">
                        <div class="form-group">
                            <label>Company Background</label>
                            <p class="form-control-static"><?= !empty($company['background']) ? htmlspecialchars($company['background']) : '--' ?></p>
                        </div>
                    </div>

                    <div class="clear"></div>

                    <div class="col-sm-12 col-md-12">
                        <div class="form-group">
                            <label>Services</label>
                            <p class="form-control-static"><?= !empty($company['services']) ? htmlspecialchars($company['services']) : '--' ?></p>
                        </div>
                    </div>

                    <div class="clear"></div>

                    <div class="col-sm-12 col-md-12">
                        <div class="form-group">
                            <label>Expertise</label>
                            <p class="form-control-static"><?= !empty($company['expertise']) ? htmlspecialchars($company['expertise']) : '--' ?></p>
                        </div>
                    </div>

                    <div class="clear"></div>

                    <div class="col-sm-12 mt-10">
                        <a href="#" id="edit-profile-btn" class="btn btn-primary">Edit Profile</a>
                    </div>
                </div>
            </div>

            <!-- Static Content for Edit Mode -->
            <div id="edit-view" class="post-form-wrapper" style="display: none;">
                <form action="index.php" method="POST" autocomplete="off" enctype="multipart/form-data">
                    <div class="row gap-20">
                        <div class="clear"></div>

                        <!-- Editable Form Content -->
                        <div class="col-sm-12 col-md-8">
                            <div class="form-group">
                                <label>Company Name</label>
                                <input name="company" placeholder="Enter company name" type="text" class="form-control" value="<?= !empty($company['company_name']) ? htmlspecialchars($company['company_name']) : '' ?>">
                            </div>
                        </div>
                        <div class="clear"></div>

                        <div class="col-sm-6 col-md-4">
                            <div class="form-group">
                                <label>Established In</label>
                                <input name="year" placeholder="Enter year eg: 2016, 2017, 2018" type="text" class="form-control" value="<?= !empty($company['established_in']) ? htmlspecialchars($company['established_in']) : '' ?>" >
                            </div>
                        </div>

                        <div class="col-sm-6 col-md-4">
                            <div class="form-group">
                                <label>Type</label>
                                <input class="form-control" placeholder="Eg: Booking, Travel" name="type"  type="text" value="<?= !empty($company['company_type']) ? htmlspecialchars($company['company_type']) : '' ?>" >
                            </div>
                        </div>

                        <div class="clear"></div>

                        <div class="form-group">
                            <div class="col-sm-6 col-md-4">
                                <label>People</label>
                                <select name="people"  class="selectpicker show-tick form-control mb-15" data-live-search="false">
                                    <option value="1-10" <?= !empty($company['people']) && $company['people'] == '1-10' ? 'selected' : '' ?>>1-10</option>
                                    <option value="11-100" <?= !empty($company['people']) && $company['people'] == '11-100' ? 'selected' : '' ?>>11-100</option>
                                    <option value="200-500" <?= !empty($company['people']) && $company['people'] == '200-500' ? 'selected' : '' ?>>200-500</option>
                                    <option value="500" <?= !empty($company['people']) && $company['people'] == '500' ? 'selected' : '' ?>>500+</option>
                                </select>
                            </div>
                            <div class="col-sm-6 col-md-4">
                                <label>Website</label>
                                <input name="website" placeholder="Enter company website URL" type="text" class="form-control" value="<?= !empty($company['website']) ? htmlspecialchars($company['website']) : '' ?>">
                            </div>
                        </div>

                        <div class="clear"></div>

                        <div class="col-sm-6 col-md-4">
                            <div class="form-group">
                                <label>City/Town</label>
                                <input name="city" placeholder="Enter city/town" type="text" class="form-control" value="<?= !empty($company['city']) ? htmlspecialchars($company['city']) : '' ?>">
                            </div>
                        </div>

                        <div class="col-sm-6 col-md-4">
                            <div class="form-group">
                                <label>Street</label>
                                <input name="street" placeholder="Enter street" type="text" class="form-control" value="<?= !empty($company['street']) ? htmlspecialchars($company['street']) : '' ?>">
                            </div>
                        </div>

                        <div class="clear"></div>

                        <div class="col-sm-6 col-md-4">
                            <div class="form-group">
                                <label>Zip Code</label>
                                <input name="zip_code" placeholder="Enter zip code" type="text" class="form-control" value="<?= !empty($company['zip_code']) ? htmlspecialchars($company['zip_code']) : '' ?>">
                            </div>
                        </div>

                        <div class="col-sm-6 col-md-4">
                            <div class="form-group">
                                <label>Country</label>
                                <select name="country" class="selectpicker show-tick form-control mb-15">
                                    <!-- Include options for countries here -->
                                    <option value="Philippines" <?= !empty($company['country']) && $company['country'] == 'Philippines' ? 'selected' : '' ?>>Philippines</option>
                                    <!-- Add more countries or 'Outside Asia' option -->
                                </select>
                            </div>
                        </div>

                        <div class="clear"></div>

                        <div class="col-sm-6 col-md-4">
                            <div class="form-group">
                                <label>Phone Number</label>
                                <input name="phone_number" placeholder="Enter phone number" type="text" class="form-control" value="<?= !empty($company['phone_number']) ? htmlspecialchars($company['phone_number']) : '' ?>">
                            </div>
                        </div>

                        <div class="col-sm-6 col-md-4">
                            <div class="form-group">
                                <label>Email Address</label>
                                <input name="email" placeholder="Enter email address" type="email" class="form-control" value="<?= !empty($company['email']) ? htmlspecialchars($company['email']) : '' ?>">
                            </div>
                        </div>

                        <div class="clear"></div>

                        <div class="col-sm-12 col-md-12">
                            <div class="form-group">
                                <label>Company Background</label>
                                <textarea name="background" class="form-control" rows="4"><?= !empty($company['background']) ? htmlspecialchars($company['background']) : '' ?></textarea>
                            </div>
                        </div>

                        <div class="clear"></div>

                        <div class="col-sm-12 col-md-12">
                            <div class="form-group">
                                <label>Services</label>
                                <textarea name="services" class="form-control" rows="4"><?= !empty($company['services']) ? htmlspecialchars($company['services']) : '' ?></textarea>
                            </div>
                        </div>

                        <div class="clear"></div>

                        <div class="col-sm-12 col-md-12">
                            <div class="form-group">
                                <label>Expertise</label>
                                <textarea name="expertise" class="form-control" rows="4"><?= !empty($company['expertise']) ? htmlspecialchars($company['expertise']) : '' ?></textarea>
                            </div>
                        </div>

                        <div class="clear"></div>

                        <div class="col-sm-12 col-md-12">
            <div class="form-group">
                <label>Company Logo</label>
                <input type="file" name="company_logo" class="form-control">
                <?php if (!empty($company['company_logo'])): ?>
                    <img src="<?= htmlspecialchars($company['company_logo']) ?>" alt="Company Logo" style="max-width: 150px; margin-top: 10px;">
                <?php endif; ?>
            </div>
        </div>

                        <div class="col-sm-12 mt-10">
                            <button type="submit" class="btn btn-primary">Save Changes</button>
                        </div>
                    </div>
                </form>
            </div>

        </div>
    </div>

    <!-- Include jQuery and Bootstrap JS or any other required scripts here -->
    <script src="path/to/jquery.min.js"></script>
    <script src="path/to/bootstrap.min.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            var editProfileBtn = document.getElementById('edit-profile-btn');
            var staticView = document.getElementById('static-view');
            var editView = document.getElementById('edit-view');

            editProfileBtn.addEventListener('click', function(e) {
                e.preventDefault();
                staticView.style.display = 'none';
                editView.style.display = 'block';
            });
        });
    </script>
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