<!doctype html>
<html lang="en">

<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>CvSU Imus Alumni - Admin</title>
  <link rel="shortcut icon" type="image/png" href="../assets/images/custom/cvsu.png" />
  <link rel="stylesheet" href="../assets/css/styles.min.css" />
  <link rel="stylesheet" href="../assets/css/custom.css" />

  <link href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css" rel="stylesheet">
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
$sql = "SELECT * FROM featured_alumni";
$result = $conn->query($sql);

// Pagination
$results_per_page = 3;
$total_rows = $result->num_rows;
$total_pages = ceil($total_rows / $results_per_page);

if (!isset($_GET['page']) || !is_numeric($_GET['page']) || $_GET['page'] < 1 || $_GET['page'] > $total_pages) {
    $page = 1;
} else {
    $page = $_GET['page'];
}

$start_index = ($page - 1) * $results_per_page;

// SQL query to fetch paginated data with status 0
$sql_paginated = "SELECT * FROM featured_alumni LIMIT $start_index, $results_per_page";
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
            <img src="../assets/images/custom/logo1.png" width="240" alt="" style="margin-top: 10px;margin-left: -10px;"/>
          </a>
          <div class="close-btn d-xl-none d-block sidebartoggler cursor-pointer" id="sidebarCollapse">
            <i class="ti ti-x fs-8"></i>
          </div>
        </div>
        <!-- Sidebar navigation-->
        <nav class="sidebar-nav scroll-sidebar" data-simplebar="">
          <div class="hello_admin">
            <img src="../assets/images/profile/user-1.jpg" alt="" width="70" height="70" class="rounded-circle">
          </div>
          <div class="text-admin" style="text-align: center; margin-top: 10px;">
            <span>Hello, <b>ADMIN!</b></span>
          </div>
          <ul id="sidebarnav">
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
              <a class="sidebar-link" href="./alumni-requests.php" aria-expanded="false">
                <span>
                  <i class="ti ti-alert-circle"></i>
                </span>
                <span class="hide-menu">Alumni Requests</span>
              </a>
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
              <a class="sidebar-link" href="./job-req.php" aria-expanded="false">
                <span>
                  <i class="ti ti-login"></i>
                </span>
                <span class="hide-menu">Job Requests</span>
              </a>
            </li>
            <li class="sidebar-item">
              <a class="sidebar-link" href="./posted-jobs.php" aria-expanded="false">
                <span>
                  <i class="ti ti-user-plus"></i>
                </span>
                <span class="hide-menu">Posted Jobs </span>
              </a>
            </li>
            <li class="sidebar-item">
              <a class="sidebar-link" href="./event-req.php" aria-expanded="false">
                <span>
                  <i class="ti ti-file-description"></i>
                </span>
                <span class="hide-menu">Event Requests</span>
              </a>
            </li>
            <li class="sidebar-item">
              <a class="sidebar-link" href="./posted-events.php" aria-expanded="false">
                <span>
                  <i class="ti ti-typography"></i>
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
                  <i class="ti ti-mood-happy"></i>
                </span>
                <span class="hide-menu">Alumni Reports</span>
              </a>
            </li>
            <li class="sidebar-item">
              <a class="sidebar-link" href="./reports-job.php" aria-expanded="false">
                <span>
                  <i class="ti ti-aperture"></i>
                </span>
                <span class="hide-menu">Job Reports</span>
              </a>
            </li>
            <li class="sidebar-item">
              <a class="sidebar-link" href="./reports-event.php" aria-expanded="false">
                <span>
                  <i class="ti ti-aperture"></i>
                </span>
                <span class="hide-menu">Event Reports</span>
              </a>
            </li>
            <li class="sidebar-item">
              <a class="sidebar-link" href="./comm-analytics.php" aria-expanded="false">
                <span>
                  <i class="ti ti-aperture"></i>
                </span>
                <span class="hide-menu">Communication Analytics</span>
              </a>
            </li>
            <div class="navbar-collapse justify-content-end px-0" id="navbarNav" style="margin-top: 40px; margin-bottom: 20px">
            <button id="logoutBtn" class="logout-btn">Logout</button>

<div id="logoutModal" class="modal">
    <div class="modal-content">
        <span class="close">&times;</span>
        <p style="margin-top: -20px">Are you sure you want to logout?</p>
        <button id="confirmLogout">Yes</button>
        <button id="cancelLogout">No</button>
    </div>
</div>

<script>
        document.getElementById('logoutBtn').onclick = function() {
            document.getElementById('logoutModal').style.display = "block";
        }

        document.getElementsByClassName('close')[0].onclick = function() {
            document.getElementById('logoutModal').style.display = "none";
        }

        document.getElementById('cancelLogout').onclick = function() {
            document.getElementById('logoutModal').style.display = "none";
        }

        document.getElementById('confirmLogout').onclick = function() {
            window.location.href = "login.php";
        }

        window.onclick = function(event) {
            if (event.target == document.getElementById('logoutModal')) {
                document.getElementById('logoutModal').style.display = "none";
            }
        }
    </script>
          </ul>
        </nav>
        <!-- End Sidebar navigation -->
      </div>
      <!-- End Sidebar scroll-->
    </aside>
    <!--  Sidebar End -->

<div class="body-wrapper">
    <div class="container-fluid">
        <div class="row">
            <div class="col-lg-12 d-flex align-items-stretch">
                <div class="card w-100" style="box-shadow: 0 0 7px rgba(0, 0, 0, 0.1); border-radius: 10px; padding: 20px; border: 1px solid #c9c7c7">
                    <div class="card-body p-4">
                        <div class="col-md-12" style="display: flex; justify-content: space-between; align-items: center;">
                            <h5 class="card-title fw-semibold mb-4" style="margin-top: 20px">POSTED EVENTS</h5>
                            <button type="button" class="btn btn-outline-success m-1" style="width: 200px" onclick="window.location.href='add-event.php'">+ &nbsp;&nbsp;Add Events</button>
                        </div>
                        <div class="table-responsive">
                            <table class="table text-nowrap mb-0 align-middle mt-3" style="border: 1px solid #c9c7c7">
                                <thead class="text-dark fs-4">
                                    <tr>
                                        <th class="border-bottom-0">
                                            <h6 class="fw-semibold mb-0">Post ID</h6>
                                        </th>
                                        <th class="border-bottom-0">
                                            <h6 class="fw-semibold mb-0">Event Name</h6>
                                        </th>
                                        <th class="border-bottom-0">
                                            <h6 class="fw-semibold mb-0">Date</h6>
                                        </th>
                                        <th class="border-bottom-0">
                                            <h6 class="fw-semibold mb-0">Time</h6>
                                        </th>
                                        <th class="border-bottom-0">
                                            <h6 class="fw-semibold mb-0">Event Picture</h6>
                                        </th>
                                        <th class="border-bottom-0">
                                            <h6 class="fw-semibold mb-0">Description</h6>
                                        </th>
                                        <th class="border-bottom-0">
                                            <h6 class="fw-semibold mb-0">Status</h6>
                                        </th>
                                        <th class="border-bottom-0">
                                            <h6 class="fw-semibold mb-0" style="padding-right: 70px;">Actions</h6>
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
                                                <p class="mb-0 fw-normal"><?php echo $row["title"]; ?></p>
                                            </td>
                                            <td class="border-bottom-0">
                                                <p class="mb-0 fw-normal"><?php echo $row["full_name"]; ?></p>
                                            </td>
                                            <td class="border-bottom-0">
                                                <p class="mb-0 fw-normal"><?php echo $row["publish_date"]; ?></p>
                                            </td>                                             
                                            <td class="border-bottom-0">
                                                <button class="btn btn-primary view-btn" data-id="<?php echo $row["id"]; ?>" data-toggle="modal" data-target="#jobModal">View</button>
                                            </td>
                                            <td class="border-bottom-0">
                                                <button class="btn btn-primary view-btn" data-id="<?php echo $row["id"]; ?>" data-toggle="modal" data-target="#jobModal">View</button>
                                            </td>                                             
                                            <td class="border-bottom-0">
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
                                                        case "draft":
                                                            $bg_color = "yellow";
                                                            $status_text = "Saved as Draft";
                                                            break;
                                                        case "deleted":
                                                            $bg_color = "red";
                                                            $status_text = "Deleted";
                                                            break;
                                                        default:
                                                            $bg_color = "white";
                                                            break;
                                                    }
                                                    ?>
                                                    <span class="badge rounded-3 fw-semibold" style="background: <?php echo $bg_color; ?>; width: 45px; height: 30px; display: flex; align-items: center; justify-content: center;"><?php echo $status_text; ?></span>
                                                </div>
                                            </td>

                                            <td class="border-bottom-0">
                                                <div class="d-flex gap-2" style="padding left: 100px;" >
                                                    <a href="accept_job.php?id=<?php echo $row["id"]; ?>" class="btn btn-success">Accept</a>
                                                    <a href="decline_job.php?id=<?php echo $row["id"]; ?>" class="btn btn-danger">Decline</a>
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


<!-- Job Detail Modal -->
<style>
    .custom-modal-width {
        max-width: 80%;
    }
</style>

<div class="modal fade" id="jobModal" tabindex="2" role="dialog" aria-labelledby="jobModalLabel" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="jobModalLabel">Job Details</h5><br>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
<div id="job-details">
    <h4>IT Associate</h4>
    <p><strong>Employer's Name:</strong> Sage Chan - Tech Solutions Inc.</p>
    <p><strong>Employer's Email:</strong> sagechan@gmail.com</p>
    <p><strong>Employer's Phone:</strong> 09121820128</p>
    <p><strong>Job Name:</strong> IT Associate</p>
    <p><strong>Location:</strong> Ermita, Manila</p>
    <p><strong>Schedule:</strong> Full-time, Day Shift</p>
    <p><strong>Job Description:</strong> The IT Associate will be responsible for providing technical support and ensuring the smooth operation of computer systems and networks. The role includes troubleshooting hardware and software issues, managing IT infrastructure, and assisting in system upgrades and implementations.</p>
    <p><strong>Job Responsibilities:</strong>
        <ul>
            <li>Provide technical support to staff and clients.</li>
            <li>Maintain and troubleshoot hardware and software systems.</li>
                       <li>Monitor and maintain IT infrastructure, including servers, networks, and security systems.</li>
            <li>Assist in the implementation and management of new IT systems and upgrades.</li>
            <li>Ensure data security and backup processes are in place and functioning correctly.</li>
            <li>Respond to and resolve technical issues in a timely manner.</li>
            <li>Document IT processes, systems, and configurations.</li>
            <li>Train and support users on IT systems and software.</li>
        </ul>
    </p>
    <p><strong>Job Requirements:</strong>
        <ul>
            <li>Bachelor's degree in Information Technology, Computer Science, or a related field.</li>
            <li>Proven experience as an IT Associate, IT Support Specialist, or similar role.</li>
            <li>Familiarity with various operating systems and platforms (e.g., Windows, Linux, macOS).</li>
            <li>Strong troubleshooting and problem-solving skills.</li>
            <li>Excellent communication and interpersonal skills.</li>
            <li>Ability to work independently and as part of a team.</li>
            <li>Relevant certifications (e.g., CompTIA A+, Microsoft Certified Professional) are a plus.</li>
        </ul>
    </p>
</div>
 
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
            </div>
        </div>
    </div>
</div>




<script src="https://code.jquery.com/jquery-3.5.1.min.js"></script>
<script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>

<script>
    $(document).ready(function(){
        $('.view-btn').click(function(){
            var jobId = $(this).data('id');
            $.ajax({
                url: 'get_job_details.php',
                type: 'GET',
                data: { id: jobId },
                success: function(response){
                    $('#job-details').html(response);
                }
            });
        });
    });
</script>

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