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
          VALUES ('$employer_first_name', '$employer_last_name', '$employer_phone', '$employer_email', '$job_name', '$job_location', '$job_schedule', '$job_description', '$job_responsibilities', '$job_requirements', '$job_company', '$preferredProgram', 'posted')";
  
  if ($conn->query($sql) === TRUE) {
      header("Location: posted-jobs.php");
      exit();
  } else {
      echo "Error: " . $sql . "<br>" . $conn->error;
  }
}

ob_end_flush(); // Flush the output buffer and send output
?>

<?php
// Close connection
$conn->close();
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
                <p style="margin-top:15px; font-weight: 600; margin-left: -10px;">OPPORTUNITIES</p>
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
        <div class="container-fluid col-lg-10" style="margin-top:20px">
          <div class="card" style="box-shadow: 0 0 7px rgba(0, 0, 0, 0.1); border-radius: 10px;padding: 20px; " >
            <div class="card-body">
              <h5 class="card-title fw-semibold mb-4">ADD JOB POST</h5>
              <div class="card">
                <div class="card-body">
                <form method="post" action="<?php echo $_SERVER["PHP_SELF"]; ?>">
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
        </div>
      </div>
    </div>
  </div>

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
  
  <script src="../assets/libs/jquery/dist/jquery.min.js"></script>
  <script src="../assets/libs/bootstrap/dist/js/bootstrap.bundle.min.js"></script>
  <script src="../assets/js/sidebarmenu.js"></script>
  <script src="../assets/js/app.min.js"></script>
  <script src="../assets/libs/apexcharts/dist/apexcharts.min.js"></script>
  <script src="../assets/libs/simplebar/dist/simplebar.js"></script>
  <script src="../assets/js/dashboard.js"></script>
</body>

</html>