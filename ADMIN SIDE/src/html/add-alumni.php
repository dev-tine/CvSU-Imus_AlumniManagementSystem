<?php
ob_start(); // Start output buffering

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

// Handle form submission
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Extract data from form submission
    $first_name = $_POST['f1-first-name'] ?? '';
    $last_name = $_POST['f1-last-name'] ?? '';
    $middle_name = $_POST['f1-middle-name'] ?? '';
    $suffix = $_POST['f1-suffix'] ?? '';
    $dob = $_POST['f1-dob'] ?? '';
    $marital_status = $_POST['f1-marital-status'] ?? '';
    $gender = $_POST['f1-gender'] ?? '';
    $family_name = $_POST['f1-family-name'] ?? '';
    $address = $_POST['f1-address'] ?? '';
    $student_number = $_POST['f1-student-number'] ?? '';
    $program = $_POST['f1-program'] ?? '';
    $year_graduated = $_POST['f1-year-graduated'] ?? '';
    $admission_year = $_POST['f1-admission-year'] ?? '';
    $major = $_POST['f1-major'] ?? '';
    $present_employment = $_POST['f1-present-employment'] ?? '';
    $email = $_POST['f1-email'] ?? '';
    $password = $_POST['f1-password'] ?? '';
    $profile_picture = $_POST['f1-profile-picture'] ?? '';
    $facebook = $_POST['f1-facebook'] ?? '';
    $instagram = $_POST['f1-instagram'] ?? '';
    $linkedin = $_POST['f1-linkedin'] ?? '';
    $telegram = $_POST['f1-telegram'] ?? '';
    $whatsapp = $_POST['f1-whatsapp'] ?? '';
    $phone_number = $_POST['f1-phone-number'] ?? '';
    $resume = $_POST['f1-resume'] ?? '';

    // SQL insert statement for user
    $sql = "INSERT INTO users (first_name, last_name, middle_name, suffix, dob, marital_status, gender, family_name, student_number, program, year_graduated, admission_year, major, present_employment, email, password, profile_picture, facebook, instagram, linkedin, telegram, whatsapp, address, phone_number, resume, status)
    VALUES ('$first_name', '$last_name', '$middle_name', '$suffix', '$dob', '$marital_status', '$gender', '$family_name', '$student_number', '$program', '$year_graduated', '$admission_year', '$major', '$present_employment', '$email', '$password', '$profile_picture', '$facebook', '$instagram', '$linkedin', '$telegram', '$whatsapp','$address','$phone_number','$resume', TRUE)";

    if ($conn->query($sql) === TRUE) {
        $user_id = $conn->insert_id; // Get the last inserted user ID

        // Insert work experiences
        if (isset($_POST['f1-company-name']) && !empty($_POST['f1-company-name'])) {
            $company_names = $_POST['f1-company-name'];
            $job_titles = $_POST['f1-job-title'] ?? [];
            $start_dates = $_POST['f1-start-date'] ?? [];
            $end_dates = $_POST['f1-end-date'] ?? [];

            for ($i = 0; $i < count($company_names); $i++) {
                $company_name = $company_names[$i] ?? '';
                $job_title = $job_titles[$i] ?? '';
                $start_date = $start_dates[$i] ?? '';
                $end_date = $end_dates[$i] ?? '';

                $sql_work_experience = "INSERT INTO work_experiences (user_id, company_name, job_title, start_date, end_date)
                VALUES ('$user_id', '$company_name', '$job_title', '$start_date', '$end_date')";

                if ($conn->query($sql_work_experience) !== TRUE) {
                    echo "Error: " . $sql_work_experience . "<br>" . $conn->error;
                }
            }
        }

        // Redirect to a new page to prevent form resubmission
        header("Location: alumni-list.php");
        exit(); // Ensure script termination after redirect
    } else {
        echo "Error: " . $sql . "<br>" . $conn->error;
    }
}

// Close connection
$conn->close();
ob_end_flush(); // Flush the output buffer and send output
?>

<!doctype html>
<html lang="en">

<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>CvSU Imus Alumni - Admin</title>
  <link rel="shortcut icon" type="image/png" href="../assets/images/custom/cvsu.png" />
  <link rel="stylesheet" href="../assets/css/styles.min.css" />
  <link rel="stylesheet" href="../assets/css/custom.css" />
</head>

<style>
  .form-group{

  }
</style>

<?php
// Database connection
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

// SQL query to fetch data
$sql = "SELECT * FROM users";
$result = $conn->query($sql);

// Pagination
$results_per_page = 10;
$total_rows = $result->num_rows;
$total_pages = ceil($total_rows / $results_per_page);

if (!isset($_GET['page']) || !is_numeric($_GET['page']) || $_GET['page'] < 1 || $_GET['page'] > $total_pages) {
    $page = 1;
} else {
    $page = $_GET['page'];
}

$start_index = ($page - 1) * $results_per_page;
$end_index = $start_index + $results_per_page;

$sql_paginated = "SELECT * FROM users LIMIT $start_index, $results_per_page";
$result_paginated = $conn->query($sql_paginated);
?>

<body>
  <!--  Body Wrapper -->
  <div class="page-wrapper" id="main-wrapper" data-layout="vertical" data-navbarbg="skin6" data-sidebartype="full"
    data-sidebar-position="fixed" data-header-position="fixed">
    <!-- Sidebar Start -->
    <aside class="left-sidebar" id="asideleft">
      <!-- Sidebar scroll-->
      <div>
        <div class="brand-logo d-flex align-items-center justify-content-between">
          <a href="./index.php" class="text-nowrap logo-img">
            <img src="../assets/images/custom/logo1.png" width="220" alt="" style="margin-top: 5px;margin-left: -10px;"/>
          </a>
          <div class="close-btn d-xl-none d-block sidebartoggler cursor-pointer" id="sidebarCollapse" >
            <i class="ti ti-x fs-5" style="padding-left:10px"></i>
          </div>
        </div>
        <!-- Sidebar navigation-->
        <nav class="sidebar-nav scroll-sidebar" data-simplebar="">
          <ul id="sidebarnav">
          <div class="hello_admin">
            <img src="../assets/images/profile/user-1.jpg" alt="" width="70" height="70" class="rounded-circle">
          </div>
          <div class="text-admin" style="text-align: center; margin-top: 10px;">
            <span>Hello, <b>ADMIN!</b></span>
          </div>
            <li class="nav-small-cap">
              <i class="ti ti-dots nav-small-cap-icon fs-4"></i>
              <span class="hide-menu">Home</span>
            </li>
            <li class="sidebar-item">
              <a class="sidebar-link" href="./index.php" aria-expanded="false">
                <span>
                  <i class="ti ti-layout-dashboard"></i>
                </span>
                <span class="hide-menu">Dashboard</span>
              </a>
            </li>
            <li class="nav-small-cap">
              <i class="ti ti-dots nav-small-cap-icon fs-4"></i>
              <span class="hide-menu">ALUMNI MANAGEMENT</span>
            </li>
            
            <li class="sidebar-item">
              <a class="sidebar-link" href="./alumni-list.php" aria-expanded="false">
                <span>
                  <i class="ti ti-article"></i>
                </span>
                <span class="hide-menu">List of Alumni</span>
              </a>
            </li>
            <li class="sidebar-item">
  <a class="sidebar-link has-arrow" href="#alumniSubmenu" data-bs-toggle="collapse" aria-expanded="false">
    <span>
      <i class="ti ti-alert-circle"></i>
    </span>
    <span class="hide-menu">Alumni Requests</span>
    <span class="dropdown-icon" style="float: right;">
      <i class="ti ti-angle-down"></i>
    </span>
  </a>
  <ul id="alumniSubmenu" class="collapse first-level">
    <li class="sidebar-item">
      <a href="./alumni-requests.php" class="sidebar-link">
        <i class="mdi mdi-note-outline"></i>
        <span class="hide-menu">Pending Requests</span>
      </a>
    </li>
    <li class="sidebar-item">
      <a href="./declined-requests.php" class="sidebar-link">
        <i class="mdi mdi-note-plus"></i>
        <span class="hide-menu">Declined Requests</span>
      </a>
    </li>
  </ul>
</li>

            <li class="sidebar-item">
              <a class="sidebar-link" href="./featured-alumni.php" aria-expanded="false">
                <span>
                  <i class="ti ti-cards"></i>
                </span>
                <span class="hide-menu">Featured Alumni</span>
              </a>
            </li>
            <li class="nav-small-cap">
              <i class="ti ti-dots nav-small-cap-icon fs-4"></i>
              <span class="hide-menu">OPPORTUNITIES</span>
            </li>
            <li class="sidebar-item">
  <a class="sidebar-link has-arrow" href="#alumniSubmenu1" data-bs-toggle="collapse" aria-expanded="false">
    <span>
      <i class="ti ti-question-mark"></i>
    </span>
    <span class="hide-menu">Job Requests</span>
    <span class="dropdown-icon" style="float: right;">
      <i class="ti ti-angle-down"></i>
    </span>
  </a>
  <ul id="alumniSubmenu1" class="collapse first-level">
    <li class="sidebar-item">
      <a href="./alumni-requests.php" class="sidebar-link">
        <i class="mdi mdi-note-outline"></i>
        <span class="hide-menu">Pending Requests</span>
      </a>
    </li>
    <li class="sidebar-item">
      <a href="./declined-requests.php" class="sidebar-link">
        <i class="mdi mdi-note-plus"></i>
        <span class="hide-menu">Declined Requests</span>
      </a>
    </li>
  </ul>
</li>
            <li class="sidebar-item">
              <a class="sidebar-link" href="./posted-jobs.php" aria-expanded="false">
                <span>
                  <i class="ti ti-briefcase"></i>
                </span>
                <span class="hide-menu">Posted Jobs </span>
              </a>
            </li>
            <li class="sidebar-item">
              <a class="sidebar-link" href="./posted-events.php" aria-expanded="false">
                <span>
                  <i class="ti ti-calendar-event"></i>
                </span>
                <span class="hide-menu">Posted Events</span>
              </a>
            </li>
            <li class="nav-small-cap">
              <i class="ti ti-dots nav-small-cap-icon fs-4"></i>
              <span class="hide-menu">REPORTS</span>
            </li>
            <li class="sidebar-item">
              <a class="sidebar-link" href="./reports-alumni.php" aria-expanded="false">
                <span>
                  <i class="ti ti-clipboard-data"></i>
                </span>
                <span class="hide-menu">Alumni Reports</span>
              </a>
            </li>
            <li class="sidebar-item">
              <a class="sidebar-link" href="./reports-job.php" aria-expanded="false">
                <span>
                  <i class="ti ti-checkup-list"></i>
                </span>
                <span class="hide-menu">Job Reports</span>
              </a>
            </li>
            <li class="sidebar-item">
              <a class="sidebar-link" href="./reports-event.php" aria-expanded="false">
                <span>
                  <i class="ti ti-report"></i>
                </span>
                <span class="hide-menu">Event Reports</span>
              </a>
            </li>
            <li class="sidebar-item">
              <a class="sidebar-link" href="./comm-analytics.php" aria-expanded="false">
                <span>
                  <i class="ti ti-mail"></i>
                </span>
                <span class="hide-menu">Messages</span>
              </a>
            </li>
            <li class="nav-small-cap">
              <i class="ti ti-dots nav-small-cap-icon fs-4"></i>
              <span class="hide-menu">PAGES</span>
            </li>
            <li class="sidebar-item">
  <a class="sidebar-link has-arrow" href="#alumniSubmenu2" data-bs-toggle="collapse" aria-expanded="false">
    <span>
      <i class="ti ti-settings"></i>
    </span>
    <span class="hide-menu">Settings</span>
    <span class="dropdown-icon" style="float: right;">
      <i class="ti ti-angle-down"></i>
    </span>
  </a>
  <ul id="alumniSubmenu2" class="collapse first-level">
    <li class="sidebar-item">
      <a href="./edit-about.php" class="sidebar-link">
        <i class="mdi mdi-note-outline"></i>
        <span class="hide-menu">About Us</span>
      </a>
    </li>
    <li class="sidebar-item">
      <a href="./edit-committee.php" class="sidebar-link">
        <i class="mdi mdi-note-outline"></i>
        <span class="hide-menu">Committee</span>
      </a>
    </li>
    <li class="sidebar-item">
      <a href="./edit-faqs.php" class="sidebar-link">
        <i class="mdi mdi-note-plus"></i>
        <span class="hide-menu">FAQs</span>
      </a>
    </li>
  </ul>
</li>
<li class="mt-4 mb-5 " >
          <a class="sidebar-link btn btn-danger" href="#" onclick="showLogoutModal()" aria-expanded="false">
            <span>
              <i class="fa fa-sign-out-alt"> </i>
            </span>
            <span class="hide-menu"> Logout</span>
          </a>
        </li>
        
          </ul>
        </nav>
        <!-- End Sidebar navigation -->
      </div>
      <!-- End Sidebar scroll-->
    </aside>

    <!-- Logout Confirmation Modal -->
<div id="logoutModal" style="display: none; position: fixed; top: 0; left: 0; width: 100%; height: 100%; background-color: rgba(0, 0, 0, 0.5); z-index: 9999; text-align: center;">
  <div style="background-color: white; padding: 20px; border-radius: 5px; width: 300px; margin: 300px auto;">
    <p style="margin-bottom: 20px;">Are you sure you want to logout?</p>
    <button onclick="logout()" style="margin-right: 10px;" class="btn btn-success">Yes</button>
    <button onclick="hideLogoutModal()" class="btn btn-danger">No</button>
  </div>
</div>

<script>
  function showLogoutModal() {
    document.getElementById('logoutModal').style.display = 'block';
  }
  
  function hideLogoutModal() {
    document.getElementById('logoutModal').style.display = 'none';
  }
  
  function logout() {
    window.location.href = './login.php'; // Redirect to logout page
  }
</script>
    
    <!--  Sidebar End -->
    <!--  Main wrapper -->
    <div class="body-wrapper">
      <!--  Header Start -->
      <header class="app-header" style=" box-shadow: 0 0 5px rgba(0, 0, 0, 0.2);">
        <nav class="navbar navbar-expand-lg navbar-light">
          <ul class="navbar-nav">
            <li class="nav-item d-block d-xl-none">
              <a class="nav-link sidebartoggler nav-icon-hover" id="headerCollapse" href="javascript:void(0)">
                <i class="ti ti-menu-2"></i>
              </a>
            </li>
            <li class="nav-item" style="width: 250px">
              <a class="nav-link" href="javascript:void(0)">
                <p style="margin-top:15px; font-weight: 600; margin-left: -10px;">ALUMNI MANAGEMENT</p>
              </a>
            </li>
          </ul>
          <div class="navbar-collapse justify-content-end px-0" id="navbarNav">
            <ul class="navbar-nav flex-row ms-auto align-items-center justify-content-end">
            <li class="nav-item d-block d-xl-none">
            <a class="nav-link nav-icon-hover" href="javascript:void(0)">
            <img src="../assets/images/custom/cvsu.png" alt="" width="50" height="45" class="rounded-circle">
                </a>
             
            </li>
            </ul>
          </div>
        </nav>
      </header>
      <!--  Header End -->

      <div class="container-fluid">
        <div class="container-fluid col-lg-10"  style="margin-top:20px">
          <div class="card"  >
            <div class="card-body">
              <h5 class="card-title fw-semibold mb-4">ADD AN ALUMNI</h5>
              <div class="card">
                <div class="card-body">
                <form role="form" id="registration-form" action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]); ?>" method="post" class="f1">
                  <div class="col-md-12">
                                <div class="form-group" style="margin-bottom: 20px">
                                    <label class="sr-only" for="f1-first-name">First Name</label>
                                    <input type="text" name="f1-first-name" placeholder="First name..." class="f1-first-name form-control" id="f1-first-name">
                                </div>
                                <div class="form-group" style="margin-bottom: 20px">
                                    <label class="sr-only" for="f1-last-name">Last Name</label>
                                    <input type="text" name="f1-last-name" placeholder="Last name..." class="f1-last-name form-control" id="f1-last-name">
                                </div>
                                <div class="form-group"style="margin-bottom: 20px">
                                    <label class="sr-only" for="f1-dob">Date of Birth</label>
                                    <input type="date" name="f1-dob" class="f1-dob form-control dob" id="f1-dob">
                                </div>
                                <div class="form-group"style="margin-bottom: 20px">
                                    <label class="sr-only" for="f1-marital-status">Marital Status</label>
                                    <input type="text" name="f1-marital-status" placeholder="Marital status..." class="f1-marital-status form-control" id="f1-marital-status">
                                </div>
                                <div class="form-group"style="margin-bottom: 20px">
                                    <label class="sr-only" for="f1-phone-number">Phone Number</label>
                                    <input type="text" name="f1-phone-number" placeholder="Phone number..." class="f1-phone-number form-control" id="f1-phone-number">
                                </div>
                            </div>
                            <div class="col-md-12">
                                <div class="form-group"style="margin-bottom: 20px">
                                    <label class="sr-only" for="f1-middle-name">Middle Name</label>
                                    <input type="text" name="f1-middle-name" placeholder="Middle name..." class="f1-middle-name form-control" id="f1-middle-name">
                                </div>
                                <div class="form-group"style="margin-bottom: 20px">
                                    <label class="sr-only" for="f1-suffix">Suffix</label>
                                    <input type="text" name="f1-suffix" placeholder="Suffix..." class="f1-suffix form-control" id="f1-suffix">
                                </div>
                                <div class="form-group"style="margin-bottom: 20px">
                                    <label class="sr-only" for="f1-gender">Gender</label>
                                    <input type="text" name="f1-gender" placeholder="Gender..." class="f1-gender form-control" id="f1-gender">
                                </div>
                                <div class="form-group"style="margin-bottom: 20px">
                                    <label class="sr-only" for="f1-family-name">Family Name</label>
                                    <input type="text" name="f1-family-name" placeholder="Family name..." class="f1-family-name form-control" id="f1-family-name">
                                </div>
                                <div class="form-group"style="margin-bottom: 20px">
                                    <label class="sr-only" for="f1-resume">Resume/CV</label>
                                    <input type="file" name="f1-resume" class="f1-resume form-control" id="f1-resume">
                                </div>
                            </div>
                            <div class="col-md-12">
                                <div class="form-group"style="margin-bottom: 20px">
                                    <label class="sr-only" for="f1-address">Address</label>
                                    <input type="text" name="f1-address" placeholder="Address..." class="f1-address form-control" id="f1-address">
                                </div>
                            </div>
                            <div class="col-md-12">
                            <div id="work-experience-forms">
                                    <!-- Work experience forms will be appended here -->
                                </div>
                                <button id="add-work-experience" type="button" class="btn btn-primary" style="margin-bottom: 20px">Add Work Experience</button>
                            </div>
                            <div class="col-md-12">
                                <div class="form-group"style="margin-bottom: 20px">
                                    <label class="sr-only" for="f1-student-number">Student Number</label>
                                    <input type="text" name="f1-student-number" placeholder="Student number..." class="f1-student-number form-control" id="f1-student-number">
                                </div>
                                <div class="form-group"style="margin-bottom: 20px">
                                    <label class="sr-only" for="f1-program">Program</label>
                                    <select name="f1-program" class="f1-program form-control" id="f1-program" style="height: 43px">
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

                                <div class="form-group"style="margin-bottom: 20px">
                                    <label class="sr-only" for="f1-year-graduated">Year Graduated</label>
                                    <input type="text" name="f1-year-graduated" placeholder="Year graduated..." class="f1-year-graduated form-control" id="f1-year-graduated">
                                </div>
                            </div>
                            <div class="col-md-12">
                                <div class="form-group"style="margin-bottom: 20px">
                                    <label class="sr-only" for="f1-admission-year">Year of Admission</label>
                                    <input type="text" name="f1-admission-year" placeholder="Year of admission..." class="f1-admission-year form-control" id="f1-admission-year">
                                </div>
                                <div class="form-group"style="margin-bottom: 20px">
                                    <label class="sr-only" for="f1-major">Major</label>
                                    <input type="text" name="f1-major" placeholder="Major..." class="f1-major form-control" id="f1-major">
                                </div>
                                <div class="form-group"style="margin-bottom: 20px">
                                    <label class="sr-only" for="f1-present-employment">Present Employment</label>
                                    <input type="text" name="f1-present-employment" placeholder="Present employment..." class="f1-present-employment form-control" id="f1-present-employment">
                                </div>
                            </div>
                            <div class="col-md-12">
                                <div class="form-group"style="margin-bottom: 20px">
                                    <label class="sr-only" for="f1-email">Email</label>
                                    <input type="email" name="f1-email" placeholder="Email..." class="f1-email form-control emailbox" id="f1-email">
                                </div>
                                <div class="form-group"style="margin-bottom: 20px">
                                    <label class="sr-only" for="f1-password">Password</label>
                                    <input type="password" name="f1-password" placeholder="Password..." class="f1-password form-control" id="f1-password">
                                </div>
                                <div class="form-group"style="margin-bottom: 20px">
                                    <label class="sr-only" for="f1-confirm-password">Confirm Password</label>
                                    <input type="password" name="f1-confirm-password" placeholder="Confirm Password..." class="f1-confirm-password form-control" id="f1-confirm-password">
                                </div>
                            </div>
                            <div class="col-md-12">
                                <div class="form-group"style="margin-bottom: 20px">
                                    <label class="sr-only" for="f1-profile-picture">Profile Picture</label>
                                    <input type="file" name="f1-profile-picture" class="f1-profile-picture form-control" id="f1-profile-picture">
                                </div>
                            </div>
                            <div class="col-md-12">
                                <div class="form-group"style="margin-bottom: 20px">
                                    <label class="sr-only" for="f1-facebook">Facebook</label>
                                    <input type="text" name="f1-facebook" placeholder="Facebook link..." class="f1-facebook form-control" id="f1-facebook">
                                </div>
                                <div class="form-group"style="margin-bottom: 20px">
                                    <label class="sr-only" for="f1-instagram">Instagram</label>
                                    <input type="text" name="f1-instagram" placeholder="Instagram link..." class="f1-instagram form-control" id="f1-instagram">
                                </div>
                                <div class="form-group"style="margin-bottom: 20px">
                                    <label class="sr-only" for="f1-linkedin">LinkedIn</label>
                                    <input type="text" name="f1-linkedin" placeholder="LinkedIn link..." class="f1-linkedin form-control" id="f1-linkedin">
                                </div>
                            </div>
                            <div class="col-md-12">
                                <div class="form-group"style="margin-bottom: 20px">
                                    <label class="sr-only" for="f1-telegram">Telegram</label>
                                    <input type="text" name="f1-telegram" placeholder="Telegram link..." class="f1-telegram form-control" id="f1-telegram">
                                </div>
                                <div class="form-group"style="margin-bottom: 20px">
                                    <label class="sr-only" for="f1-whatsapp">WhatsApp</label>
                                    <input type="text" name="f1-whatsapp" placeholder="WhatsApp link..." class="f1-whatsapp form-control" id="f1-whatsapp">
                                </div>
                            </div>
                    <button type="submit" class="btn btn-primary btn-submit">Submit</button>
                  </form>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>

<?php
// Close connection
$conn->close();
?>

<script>
        document.getElementById('add-work-experience').addEventListener('click', function() {
            // Create a new div element to hold the new work experience form
            var newWorkExperienceDiv = document.createElement('div');
            newWorkExperienceDiv.classList.add('work-experience-entry');
        
            // Create and append form groups for company name, job title, start date, and end date
            newWorkExperienceDiv.innerHTML = `
                <div class="form-group" style="margin-bottom: 20px">
                    <label class="sr-only" for="f1-company-name">Company Name</label>
                    <input type="text" name="f1-company-name[]" placeholder="Company name..." class="f1-company-name form-control" id="f1-company-name">
                </div>
                <div class="form-group" style="margin-bottom: 20px">
                    <label class="sr-only" for="f1-job-title">Job Title</label>
                    <input type="text" name="f1-job-title[]" placeholder="Job title..." class="f1-job-title form-control" id="f1-job-title">
                </div>
                <div class="form-group" style="margin-bottom: 20px">
                    <label class="sr-only" for="f1-start-date">Start Date</label>
                    <input type="date" name="f1-start-date[]" class="f1-start-date form-control" id="f1-start-date">
                </div>
                <div class="form-group" style="margin-bottom: 20px">
                    <label class="sr-only" for="f1-end-date">End Date</label>
                    <input type="date" name="f1-end-date[]" class="f1-end-date form-control" id="f1-end-date">
                </div>
            `;
        
            // Append the new work experience form to the work-experience-forms div
            document.getElementById('work-experience-forms').appendChild(newWorkExperienceDiv);
        });
        </script>
        
  <script src="../assets/libs/jquery/dist/jquery.min.js"></script>
  <script src="../assets/libs/bootstrap/dist/js/bootstrap.bundle.min.js"></script>
  <script src="../assets/js/sidebarmenu.js"></script>
  <script src="../assets/js/app.min.js"></script>
  <script src="../assets/libs/apexcharts/dist/apexcharts.min.js"></script>
  <script src="../assets/libs/simplebar/dist/simplebar.js"></script>
  <script src="../assets/js/dashboard.js"></script>
</body>

</html>