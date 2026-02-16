<!doctype html>
<html lang="en">

<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>CvSU Imus Alumni - Admin</title>
  <link rel="shortcut icon" type="image/png" href="../assets/images/custom/cvsu.png" />
  <link rel="stylesheet" href="../assets/css/styles.min.css" />
  <link rel="stylesheet" href="../assets/css/custom.css" />
  <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.5.1/jquery.min.js"></script>
</head>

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

// Check if ID parameter is provided in the URL
if(isset($_GET['id'])) {
    // Sanitize the ID parameter to prevent SQL injection
    $id = htmlspecialchars($_GET['id']);

    // SQL query to fetch alumni information based on ID
    $sql_alumni = "SELECT * FROM users WHERE id = $id";

    // Execute the alumni query
    $result_alumni = $conn->query($sql_alumni);

    // Check if the alumni query was successful
    if($result_alumni->num_rows > 0) {
        // Fetch the alumni data as an associative array
        $alumni = $result_alumni->fetch_assoc();
    } else {
        // If no alumni found with the provided ID, display an error message
        echo "No alumni found with the provided ID.";
        exit; // Exit the script to prevent further execution
    }

    // SQL query to fetch work experiences based on Alumni ID
    $sql_work_exp = "SELECT * FROM work_experiences WHERE user_id = $id";

    // Execute the work experiences query
    $result_work_exp = $conn->query($sql_work_exp);

    // Initialize an array to store work experiences
    $work_experiences = array();

    // Check if the work experiences query was successful
    if($result_work_exp->num_rows > 0) {
        // Fetch each work experience as an associative array and add it to the work experiences array
        while($row = $result_work_exp->fetch_assoc()) {
            $work_experiences[] = $row;
        }
    }
} else {
    // If ID parameter is not provided, display an error message
    echo "Alumni ID not provided.";
    exit; // Exit the script to prevent further execution
}

// Check if the form is submitted
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Sanitize input data
    $first_name = mysqli_real_escape_string($conn, $_POST['first_name']);
    $middle_name = mysqli_real_escape_string($conn, $_POST['middle_name']);
    $last_name = mysqli_real_escape_string($conn, $_POST['last_name']);
    $gender = mysqli_real_escape_string($conn, $_POST['gender']);
    $dob = mysqli_real_escape_string($conn, $_POST['dob']);
    $marital_status = mysqli_real_escape_string($conn, $_POST['marital_status']);
    $family_name = mysqli_real_escape_string($conn, $_POST['family_name']);
    $student_number = mysqli_real_escape_string($conn, $_POST['student_number']);
    $program = mysqli_real_escape_string($conn, $_POST['program']);
    $major = mysqli_real_escape_string($conn, $_POST['major']);
    $admission_year = mysqli_real_escape_string($conn, $_POST['admission_year']);
    $year_graduated = mysqli_real_escape_string($conn, $_POST['year_graduated']);
    $present_employment = mysqli_real_escape_string($conn, $_POST['present_employment']);
    $address = mysqli_real_escape_string($conn, $_POST['address']);
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $phone_number = mysqli_real_escape_string($conn, $_POST['phone_number']);

    // Update alumni details in the database
    $sql_update = "UPDATE users SET 
                    first_name='$first_name',
                    middle_name='$middle_name',
                    last_name='$last_name',
                    gender='$gender',
                    dob='$dob',
                    marital_status='$marital_status',
                    family_name='$family_name',
                    student_number='$student_number',
                    program='$program',
                    major='$major',
                    admission_year='$admission_year',
                    year_graduated='$year_graduated',
                    present_employment='$present_employment',
                    address='$address',
                    email='$email',
                    phone_number='$phone_number'
                    WHERE id=$id";

if ($conn->query($sql_update) === TRUE) {
    // Redirect to view_alumni.php
    header("Location: view_alumni.php?id=$id");
    exit(); // Ensure that subsequent code is not executed after redirection
} else {
    echo "Error updating alumni details: " . $conn->error;
}
}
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
              <a class="sidebar-link active" href="./alumni-list.php" aria-expanded="false">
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
                  <a href="alumni-requests.php" class="sidebar-link">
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
                  <a href="./job-req.php" class="sidebar-link">
                    <i class="mdi mdi-note-outline"></i>
                    <span class="hide-menu">Pending Requests</span>
                  </a>
                </li>
                <li class="sidebar-item">
                  <a href="./declined-posts.php" class="sidebar-link">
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
                <p style="margin-top:15px; font-weight: 600; margin-left: -10px">UPDATE ALUMNI</p>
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
    <!-- Row 1 -->
    <div class="row">
      <div class="row" style="MARGIN-TOP:20PX">
        <div class="col-lg-12 d-flex align-items-center">
            <div class="card w-100"  style="box-shadow: 0 0 7px rgba(0, 0, 0, 0.1); border-radius: 10px;padding: 20px; border:1px solid #c9c7c7">
                <div class="card-body">
                    <form method="post">
                    <h5 class="card-title" style="font-weight:900; text-align: center; font-size: 30px">ALUMNI DETAILS</h5>
                    <!-- Profile picture -->
                    <div class="row mt-4">
                        <div class="col">
                            <?php if (!empty($alumni['profile_picture'])): ?>
                                <img src="<?php echo $alumni['profile_picture']; ?>" class="img-fluid" alt="Profile Picture">
                            <?php else: ?>
                                <p>No profile picture available</p>
                            <?php endif; ?>
                        </div>
                    </div>
                    <div class="col-md-6 alum-details">
                            <table class="details-table">
                                <tr>
                                    <td><strong>Alumni ID:</strong></td>
                                    <td><?php echo $alumni['id']; ?></td>
                                </tr>
                                <tr>
                                    <td><strong> First Name:</strong></td>
                                    <td><input type="text" name="first_name" value="<?php echo htmlspecialchars($alumni['first_name']); ?>" placeholder="First Name" class="form-control"></td>
                                </tr>
                                <tr>
                                    <td><strong> Middle Name:</strong></td>
                                    <td><input type="text" name="middle_name" value="<?php echo htmlspecialchars($alumni['middle_name']); ?>" placeholder="Middle Name" class="form-control"></td>
                                </tr>
                                <tr>
                                    <td><strong> Last Name:</strong></td>
                                    <td><input type="text" name="last_name" value="<?php echo htmlspecialchars($alumni['last_name']); ?>" placeholder="Last Name" class="form-control"></td>
                                </tr>
                                <tr>
                                    <td><strong>Gender:</strong></td>
                                    <td><input type="text" name="gender" value="<?php echo htmlspecialchars($alumni['gender']); ?>" placeholder="Gender" class="form-control"></td>
                                </tr>
                                <tr>
                                    <td><strong>Date of Birth:</strong></td>
                                    <td><input type="date" name="dob" value="<?php echo htmlspecialchars($alumni['dob']); ?>" class="form-control"></td>
                                </tr>
                                <tr>
                                    <td><strong>Marital Status:</strong></td>
                                    <td><input type="text" name="marital_status" value="<?php echo htmlspecialchars($alumni['marital_status']); ?>" placeholder="Marital Status" class="form-control"></td>
                                </tr>
                                <tr>
                                    <td><strong>Family Name:</strong></td>
                                    <td><input type="text" name="family_name" value="<?php echo htmlspecialchars($alumni['family_name']); ?>" placeholder="Family Name" class="form-control"></td>
                                </tr>
                                <tr>
                                    <td><strong>Student Number:</strong></td>
                                    <td><input type="text" name="student_number" value="<?php echo htmlspecialchars($alumni['student_number']); ?>" placeholder="Student Number" class="form-control"></td>
                                </tr>
                                <tr>
                                    <td><strong>Program:</strong></td>
                                    <td>
                                    <select name="program" class="form-control">
                                        <option value="" disabled>Program...</option>
                                        <option value="BS Business Management" <?php if ($alumni['program'] == 'BS Business Management') echo 'selected'; ?>>BS Business Management</option>
                                        <option value="BS Hospitality Management" <?php if ($alumni['program'] == 'BS Hospitality Management') echo 'selected'; ?>>BS Hospitality Management</option>
                                        <option value="BS Entrepreneurship" <?php if ($alumni['program'] == 'BS Entrepreneurship') echo 'selected'; ?>>BS Entrepreneurship</option>
                                        <option value="BS Secondary Education" <?php if ($alumni['program'] == 'BS Secondary Education') echo 'selected'; ?>>BS Secondary Education</option>
                                        <option value="BS Early Childhood Education" <?php if ($alumni['program'] == 'BS Early Childhood Education') echo 'selected'; ?>>BS Early Childhood Education</option>
                                        <option value="BS Office Administration" <?php if ($alumni['program'] == 'BS Office Administration') echo 'selected'; ?>>BS Office Administration</option>
                                        <option value="AB Journalism" <?php if ($alumni['program'] == 'AB Journalism') echo 'selected'; ?>>AB Journalism</option>
                                        <option value="BS Psychology" <?php if ($alumni['program'] == 'BS Psychology') echo 'selected'; ?>>BS Psychology</option>
                                        <option value="BS Information Technology" <?php if ($alumni['program'] == 'BS Information Technology') echo 'selected'; ?>>BS Information Technology</option>
                                        <option value="BS Computer Science" <?php if ($alumni['program'] == 'BS Computer Science') echo 'selected'; ?>>BS Computer Science</option>
                                    </select></td>
                                </tr>
                                <tr>
                                    <td><strong>Major:</strong></td>
                                    <td><input type="text" name="major" value="<?php echo htmlspecialchars($alumni['major']); ?>" placeholder="Major" class="form-control"></td>
                                </tr>
                            </table>
                        </div>
                        <div class="col-md-6 alum-details">
                            <table class="details-table">
                                <tr>
                                    <td><strong>Admission Year:</strong></td>
                                    <td><input type="text" name="admission_year" value="<?php echo htmlspecialchars($alumni['admission_year']); ?>" placeholder="Admission Year" class="form-control"></td>
                                </tr>
                                <tr>
                                    <td><strong>Year Graduated:</strong></td>
                                    <td><input type="text" name="year_graduated" value="<?php echo htmlspecialchars($alumni['year_graduated']); ?>" placeholder="Year Graduated" class="form-control"></td>
                                </tr>
                                <tr>
                                    <td><strong>Present Employment:</strong></td>
                                    <td><input type="text" name="present_employment" value="<?php echo htmlspecialchars($alumni['present_employment']); ?>" placeholder="Present Employment" class="form-control"></td>
                                </tr>
                                <tr>
                                    <td><strong>Address:</strong></td>
                                    <td><input type="text" name="address" value="<?php echo htmlspecialchars($alumni['address']); ?>" placeholder="Address" class="form-control"></td>
                                </tr>
                                <tr>
                                    <td><strong>Email Address:</strong></td>
                                    <td><input type="text" name="email" value="<?php echo htmlspecialchars($alumni['email']); ?>" placeholder="Email" class="form-control"></td>
                                </tr>
                                <tr>
                                    <td><strong>Phone Number:</strong></td>
                                    <td><input type="text" name="phone_number" value="<?php echo htmlspecialchars($alumni['phone_number']); ?>" placeholder="Phone Number" class="form-control"></td>
                                </tr>
                                <tr>
                                <td><strong>Resume/CV:</strong></td>
                                <td>
                                    <?php if ($alumni["resume"]): ?>
                                        <?php 
                                        // Extract the file name from the path
                                        $cv_file = basename($alumni["resume"]);
                                        ?>
                                        <a href="<?php echo $alumni["resume"]; ?>" class="btn btn-secondary" target="_blank"><?php echo $cv_file; ?><img src="../assets/images/custom/pdf.png" style="height:30px; margin-left:10px"/></a>
                                    <?php else: ?>
                                    <span>No CV</span>
                                    <?php endif; ?>
                                </td>
                                </tr>
                            </table>
                        </div>

                        <div class="col-md-6 alum-details work-exp">
        <table class="details-table" id="work_table">
            <tr>
                <td colspan="2"><strong>Work Experience:</strong></td>
            </tr>
            <?php foreach ($work_experiences as $experience): ?>
                <tr>
                    <td><strong>Position:</strong></td>
                    <td><?php echo $experience['job_title']; ?></td>
                </tr>
                <tr>
                    <td><strong>Company:</strong></td>
                    <td><?php echo $experience['company_name']; ?></td>
                </tr>
                <tr>
                    <td><strong>Start Date:</strong></td>
                    <td><?php echo $experience['start_date']; ?></td>
                </tr>
                <tr>
                    <td><strong>End Date:</strong></td>
                    <td><?php echo $experience['end_date']; ?></td>
                </tr>
                <tr>
                    <td style="border-bottom: 1px solid #d1d1d1" colspan="2"></td>
                </tr>
            <?php endforeach; ?>
        </table>
        <button type="submit"  class="btn btn-primary" style="margin-top:20px; width: 200px">SAVE DETAILS</button>
        </form>
    </div>         
</div>

</div>
</div>

      </div>
    </div>
  </div>
  <script src="../assets/libs/jquery/dist/jquery.min.js"></script>
  <script src="../assets/libs/bootstrap/dist/js/bootstrap.bundle.min.js"></script>
  <script src="../assets/js/sidebarmenu.js"></script>
  <script src="../assets/js/app.min.js"></script>
  <script src="../assets/libs/apexcharts/dist/apexcharts.min.js"></script>
  <script src="../assets/libs/simplebar/dist/simplebar.js"></script>
  <script src="../assets/js/dashboard.js"></script>
</body>

</html>