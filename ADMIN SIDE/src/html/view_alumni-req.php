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

// Initialize variables
$alumni = array();
$work_experiences = array();

// Check if ID parameter is provided in the URL
if(isset($_GET['id'])) {
    // Sanitize the ID parameter to prevent SQL injection
    $id = intval($_GET['id']);

    // SQL query to fetch alumni information based on ID
    $sql_alumni = "SELECT * FROM users WHERE id = $id";

    // Execute the alumni query
    $result_alumni = $conn->query($sql_alumni);

    // Check if the alumni query was successful
    if($result_alumni && $result_alumni->num_rows > 0) {
        // Fetch the alumni data as an associative array
        $alumni = $result_alumni->fetch_assoc();

        // Fetch profile picture and resume paths
        $profile_picture = $alumni['profile_picture'];
        $resume = $alumni['resume'];
    } else {
        // If no alumni found with the provided ID, display an error message
        echo "No alumni found with the provided ID.";
        exit; // Exit the script to prevent further execution
    }

    // SQL query to fetch work experiences based on Alumni ID
    $sql_work_exp = "SELECT * FROM work_experiences WHERE user_id = $id";

    // Execute the work experiences query
    $result_work_exp = $conn->query($sql_work_exp);

    // Check if the work experiences query was successful
    if($result_work_exp && $result_work_exp->num_rows > 0) {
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

// Close the database connection
$conn->close();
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
              <a class="sidebar-link has-arrow active" href="#alumniSubmenu" data-bs-toggle="collapse" aria-expanded="false">
                <span>
                  <i class="ti ti-alert-circle"></i>
                </span>
                <span class="hide-menu">Alumni Requests</span>
                <span class="dropdown-icon" style="float: right;">
                  <i class="ti ti-angle-down"></i>
                </span>
              </a>
              <ul id="alumniSubmenu" class="collapse first-level">
                <li class="sidebar-item active">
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
                <p style="margin-top:15px; font-weight: 600; margin-left: -10px">ALUMNI REQUEST</p>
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
            <div class="card w-100" style="box-shadow: 0 0 7px rgba(0, 0, 0, 0.1); border-radius: 10px;padding: 20px; border:1px solid #c9c7c7">
                <div class="card-body">
                    <h5 class="card-title" style="font-weight:900; text-align: center; font-size: 30px">ALUMNI DETAILS</h5>
                    <!-- Profile picture -->
                    <div class="row mt-4">
                    <div class="col">
                <h4>Profile Picture</h4>
                <?php if (!empty($profile_picture)): ?>
                    <img src="../../<?php echo $profile_picture; ?>" class="profile-picture img-fluid" alt="Profile Picture">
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
                                    <td><strong>Name:</strong></td>
                                    <td><?php echo $alumni['first_name'] . ' ' . $alumni['middle_name'] . ' ' . $alumni['last_name'] . ' ' . $alumni['suffix']; ?></td>
                                </tr>
                                <tr>
                                    <td><strong>Gender:</strong></td>
                                    <td><?php echo $alumni['gender']; ?></td>
                                </tr>
                                <tr>
                                    <td><strong>Date of Birth:</strong></td>
                                    <td><?php echo $alumni['dob']; ?></td>
                                </tr>
                                <tr>
                                    <td><strong>Marital Status:</strong></td>
                                    <td><?php echo $alumni['marital_status']; ?></td>
                                </tr>
                                <tr>
                                    <td><strong>Family Name:</strong></td>
                                    <td><?php echo $alumni['family_name']; ?></td>
                                </tr>
                                <tr>
                                    <td><strong>Student Number:</strong></td>
                                    <td><?php echo $alumni['student_number']; ?></td>
                                </tr>
                                <tr>
                                    <td><strong>Program:</strong></td>
                                    <td><?php echo $alumni['program']; ?></td>
                                </tr>
                                <tr>
                                    <td><strong>Major:</strong></td>
                                    <td><?php echo $alumni['major']; ?></td>
                                </tr>
                            </table>
                        </div>
                        <div class="col-md-6 alum-details">
                            <table class="details-table">
                                <tr>
                                    <td><strong>Admission Year:</strong></td>
                                    <td><?php echo $alumni['admission_year']; ?></td>
                                </tr>
                                <tr>
                                    <td><strong>Year Graduated:</strong></td>
                                    <td><?php echo $alumni['year_graduated']; ?></td>
                                </tr>
                                <tr>
                                    <td><strong>Present Employment:</strong></td>
                                    <td><?php echo $alumni['present_employment']; ?></td>
                                </tr>
                                <tr>
                                    <td><strong>Address:</strong></td>
                                    <td><?php echo $alumni['address']; ?></td>
                                </tr>
                                <tr>
                                    <td><strong>Email Address:</strong></td>
                                    <td><?php echo $alumni['email']; ?></td>
                                </tr>
                                <tr>
                                    <td><strong>Phone Number:</strong></td>
                                    <td><?php echo $alumni['phone_number']; ?></td>
                                </tr>
                                <tr>
                                <td><strong>Resume/CV:</strong></td>
                                <td>
                                <?php if (!empty($resume)): ?>
                    <a href="../../<?php echo $resume; ?>" class="btn btn-secondary" target="_blank">Download Resume</a>
                <?php else: ?>
                    <p>No resume available</p>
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
    </div>         
</div>


    <div style="display: flex; gap: 20px; margin-bottom: 70px; align-items: center; justify-content:center;">
        <!-- Approve Alumni Button -->
<button type="button" id="approveButton" class="btn btn-primary" style="font-size: 20px; background-color: #32a852; border: none;" data-id="<?php echo $alumni['id']; ?>">Approve Alumni</button>


<!-- Decline Alumni Button - Trigger Modal -->
<button type="button" id="declineButton" class="btn btn-danger" style="font-size: 20px;" data-bs-toggle="modal" data-bs-target="#declineModal">Decline Alumni</button>

<!-- Modal for Decline Reason -->
<div class="modal fade" id="declineModal" tabindex="-1" aria-labelledby="declineModalLabel" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="declineModalLabel">REASON FOR DECLINE</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
<form id="declineForm">
    <div class="modal-body">
        <div class="mb-3">
            <label for="declineReason" class="form-label">Reason:</label>
            <textarea class="form-control" id="declineReason" name="declineReason" rows="4" required></textarea>
        </div>
    </div>
    <div class="modal-footer">
        <button type="submit" class="btn btn-primary">Send</button>
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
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
</div>
</div>
</div>

<script>
$(document).ready(function() {
    // Approve Alumni Button Click
    $('#approveButton').click(function() {
        var alumniId = $(this).attr('data-id');
        updateAlumniStatus(alumniId, 1); // Update status to 1 (approved)
    });

    // Function to update alumni status via AJAX
    function updateAlumniStatus(id, status) {
        $.ajax({
            type: 'POST',
            url: 'update_alumni_status.php', // URL to update alumni status
            data: {
                id: id,
                status: status
            },
            success: function(response) {
                alert('Alumni approved successfully.');
                // Redirect to alumni-requests.php after success
                window.location.href = 'alumni-requests.php';
            },
            error: function(xhr, status, error) {
                console.error('Error:', error);
                // Handle error scenarios
            }
        });
    }

    // Decline Form Submission
    $('#declineForm').submit(function(event) {
        event.preventDefault();
        var alumniId = <?php echo $alumni['id']; ?>;
        var declineReason = $('#declineReason').val();

        // AJAX call to update status to 2 (declined)
        $.ajax({
            type: 'POST',
            url: 'update_alumni_status.php', // URL to update alumni status
            data: {
                id: alumniId,
                status: 2, // Status code for declined
                reason: declineReason
            },
            success: function(response) {
                alert('Alumni declined successfully.');
                sendDeclineEmail(alumniId, declineReason); // Send decline email after declining
                $('#declineModal').modal('hide'); // Hide modal after success
                // Optionally, add additional handling or UI updates here
            },
            error: function(xhr, status, error) {
                console.error('Error:', error);
                // Handle error scenarios
            }
        });
    });

    // Function to send decline email via AJAX
    function sendDeclineEmail(id, reason) {
        $.ajax({
            type: 'POST',
            url: 'send_decline_email.php', // URL to send decline email
            data: {
                id: id,
                reason: reason
            },
            success: function(response) {
                alert('Decline email sent successfully.');
                // Optionally, update your UI after successful email sending
            },
            error: function(xhr, status, error) {
                console.error('Error sending decline email:', error);
                // Handle error scenarios
            }
        });
    }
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