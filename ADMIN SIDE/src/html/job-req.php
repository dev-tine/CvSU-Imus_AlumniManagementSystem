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
    thead{
      text-align: center;
      background-color: #f6f6f6;
    }
    tr td{
      text-align: center;
    }
    tr{
      border-bottom: 1px solid #c9c7c7;
    }
  </style>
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

// SQL query to fetch data with status 0
$sql = "SELECT * FROM jobs WHERE status = 'pending'";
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

// SQL query to fetch paginated data with status 0
$sql_paginated = "SELECT * FROM jobs  WHERE status = 'pending' LIMIT $start_index, $results_per_page";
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
                  <a href="./job-req.php" class="sidebar-link active">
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
            <li class="sidebar-item">
      <a class="sidebar-link" href="./company.php" aria-expanded="false">
        <span>
          <i class="ti ti-building"></i>
        </span>
        <span class="hide-menu">Company</span>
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
                <p style="margin-top:15px; font-weight: 600; margin-left: -10px">OPPORTUNITIES</p>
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
        <div class="row" style="MARGIN-TOP: 20PX">
            <div class="col-lg-12 d-flex align-items-stretch">
                <div class="card w-100" style="box-shadow: 0 0 7px rgba(0, 0, 0, 0.1); border-radius: 10px; padding: 20px; border: 1px solid #c9c7c7">
                    <div class="card-body p-4">
                        <div class="col-md-12" style="display: flex; justify-content: space-between; align-items: center;">
                            <h5 class="card-title fw-semibold mb-4" style="margin-top: 20px">JOB REQUESTS</h5>
                        </div>
                        <div class="table-responsive">
                            <table class="table text-nowrap mb-0 align-middle mt-3" style="border: 1px solid #c9c7c7">
                                <thead class="text-dark fs-4">
                                    <tr>
                                        <th class="border-bottom-0">
                                            <h6 class="fw-semibold mb-0">Job ID</h6>
                                        </th>
                                        <th class="border-bottom-0">
                                            <h6 class="fw-semibold mb-0">Job Title</h6>
                                        </th>
                                        <th class="border-bottom-0">
                                            <h6 class="fw-semibold mb-0">Company Name</h6>
                                        </th>
                                        <th class="border-bottom-0">
                                            <h6 class="fw-semibold mb-0">Preferred Program</h6>
                                        </th>
                                        <th class="border-bottom-0">
                                            <h6 class="fw-semibold mb-0">Status</h6>
                                        </th>
                                        <th class="border-bottom-0">
                                            <h6 class="fw-semibold mb-0">Job Information</h6>
                                        </th>
                                        <th class="border-bottom-0">
                                            <h6 class="fw-semibold mb-0">Actions</h6>
                                        </th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php while ($row = $result_paginated->fetch_assoc()): ?>
                                        <tr>
                                            <td class="border-bottom-0">
                                                <h6 class="fw-semibold mb-0"><?php echo $row["id"]; ?></h6>
                                            </td>
                                            <td class="border-bottom-0">
                                                <p class="mb-0 fw-normal"><?php echo $row["job_name"]; ?></p>
                                            </td>
                                            <td class="border-bottom-0">
                                                <p class="mb-0 fw-normal"><?php echo $row['companyName']; ?></p>
                                            </td>
                                            <td class="border-bottom-0">
 
                                            <?php
                        // Set background color based on program
                        $program = $row["preferredProgram"];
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
                        <span class="badge rounded-3 fw-semibold" style="background: <?php echo $bg_color; ?>"><?php echo $program; ?></span>
                </td>                                         
                                            <td class="border-bottom-0" >
                                                <div class="d-flex align-items-center gap-2" style="justify-content: center;">
                                                    <?php
                                                    // Set background color based on program
                                                    $program = $row["status"];
                                                    $bg_color = "";
                                                    $status_text = "";
                                                    switch ($program) {
                                                        case "posted":
                                                            $bg_color = "green";
                                                            $status_text = "Posted";
                                                            break;
                                                        case "pending":
                                                            $bg_color = "yellow; color: black";
                                                            $status_text = "Pending";
                                                            break;
                                                        case "declined":
                                                            $bg_color = "red"; 
                                                            $status_text = "Declined";
                                                            break;
                                                        case "closed":
                                                          $bg_color = "blue"; 
                                                          $status_text = "Closed";
                                                          break;
                                                        default:
                                                            $bg_color = "white";
                                                            break;
                                                    }
                                                    ?>
                                                    <span class="badge rounded-3 fw-semibold" style="background: <?php echo $bg_color; ?>"><?php echo $status_text; ?></span>
                                                </div>
                                            </td>
                                            <td class="border-bottom-0">
                                            <button class="btn btn-primary" onclick="viewJobDetails(<?php echo $row['id']; ?>)">View</button>
                                          </td> 

                                          <td class="border-bottom-0">
                                              <div style="display: flex; gap: 10px; align-items: center; justify-content:center;">
                                                  <!-- Approve Alumni Button -->
                                                  <button type="button" id="approveButton" class="btn btn-success" style=" background-color: #32a852; border: none;" data-id="<?php echo $row['id']; ?>">Approve</button>
                                                  <!-- Decline Alumni Button - Trigger Modal -->
                                                  <button type="button" id="declineButton" class="btn btn-danger" data-bs-toggle="modal" data-bs-target="#declineModal" data-id="<?php echo $row['id']; ?>">Decline</button>
                                              </div>
                                          </td>
                                        </tr>
                                    <?php endwhile; ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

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
                    <button type="submit" class="btn btn-primary">Save</button>
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                </div>
            </form>
        </div>
    </div>
</div>
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script>
$(document).ready(function() {
    // Handle the Approve button click
    $('#approveButton').on('click', function() {
        if (confirm("Are you sure you want to publish this job?")) {
            const jobId = $(this).data('id');
            $.ajax({
                url: 'update_job_status.php',
                type: 'POST',
                data: {
                    id: jobId,
                    status: 'posted'
                },
                success: function(response) {
                    alert(response);
                    location.reload();
                }
            });
        }
    });

    // Handle the Decline form submission
    $('#declineForm').on('submit', function(e) {
        e.preventDefault();
        const jobId = $('#declineButton').data('id');
        const declineReason = $('#declineReason').val();
        $.ajax({
            url: 'update_job_status.php',
            type: 'POST',
            data: {
                id: jobId,
                status: 'declined',
                reason: declineReason
            },
            success: function(response) {
                alert(response);
                location.reload();
            }
        });
    });
});
</script>


<!-- JOB DETAILS Modal -->
<div class="modal fade" id="jobModal" tabindex="-1" aria-labelledby="jobModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-lg">
    <div class="modal-content" style="padding: 20px">
      <div class="modal-header">
        <h5 class="modal-title" id="jobModalLabel">Job Details</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
        <!-- Details will be loaded here -->
        <div id="job-details"></div>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
      </div>
    </div>
  </div>
</div>

<script>
  function viewJobDetails(id) {
    $.ajax({
      url: 'get_job_details.php',
      type: 'GET',
      data: { id: id },
      success: function(response) {
        $('#job-details').html(response);
        $('#jobModal').modal('show');
      }
    });
  }
</script>

<script src="https://code.jquery.com/jquery-3.5.1.min.js"></script>
<script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>



<br>
<!-- Pagination -->
<div class="pagination">
    <ul class="pagination">
        <?php for ($i = 1; $i <= $total_pages; $i++): ?>
            <li class="page-item <?php echo ($i == $page) ? 'active' : ''; ?>"><a class="page-link" href="?page=<?php echo $i; ?>"><?php echo $i; ?></a></li>
        <?php endfor; ?>
    </ul>
</div>
<?php
// Close connection
$conn->close();
?>


            </div>
        </div>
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