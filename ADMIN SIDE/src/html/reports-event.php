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

// Initialize alumni data array
$alumni_data = array(
    "BS Business Management" => 0,
    "BS Hospitality Management" => 0,
    "BS Entrepreneurship" => 0,
    "BS Secondary Education" => 0,
    "BS Early Childhood Education" => 0,
    "BS Office Administration" => 0,
    "AB Journalism" => 0,
    "BS Psychology" => 0,
    "BS Information Technology" => 0,
    "BS Computer Science" => 0
);

// Fetch alumni data for the chart and table
$sql = "SELECT program, COUNT(*) as count FROM users WHERE status = 1 GROUP BY program";
$result = $conn->query($sql);


if ($result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        if (isset($alumni_data[$row['program']])) {
            $alumni_data[$row['program']] = $row['count'];
        }
    }
}

if (isset($_GET['action']) && $_GET['action'] == 'get_chart_data') {
    echo json_encode($alumni_data);
    exit();
}

$sql = "SELECT * FROM users";
$result = $conn->query($sql);

// Pagination
$results_per_page = 100000;
$total_rows = $result->num_rows;
$total_pages = ceil($total_rows / $results_per_page);

if (!isset($_GET['page']) || !is_numeric($_GET['page']) || $_GET['page'] < 1 || $_GET['page'] > $total_pages) {
    $page = 1;
} else {
    $page = $_GET['page'];
}

$start_index = ($page - 1) * $results_per_page;

$sql_paginated = "SELECT * FROM users LIMIT $start_index, $results_per_page";
$result_paginated = $conn->query($sql_paginated);

// Count alumni with different statuses
$status_counts = array(
  'status_0' => 0,
  'status_1' => 0,
  'status_2' => 0
);

$sql_status_count = "SELECT status, COUNT(*) AS count FROM users WHERE status IN (0, 1, 2) GROUP BY status";
$result_status_count = $conn->query($sql_status_count);

if ($result_status_count->num_rows > 0) {
  while ($row = $result_status_count->fetch_assoc()) {
      switch ($row['status']) {
          case 0:
              $status_counts['status_0'] = $row['count'];
              break;
          case 1:
              $status_counts['status_1'] = $row['count'];
              break;
          case 2:
              $status_counts['status_2'] = $row['count'];
              break;
      }
  }
}
// Fetch year-wise graduation counts
$year_counts = array();

$sql_years = "SELECT year_graduated, COUNT(*) AS count FROM users WHERE year_graduated IS NOT NULL AND status = 1 GROUP BY year_graduated ORDER BY year_graduated";
$result_years = $conn->query($sql_years);

if ($result_years->num_rows > 0) {
    while ($row = $result_years->fetch_assoc()) {
        $year_counts[$row['year_graduated']] = $row['count'];
    }
}

// Prepare data for Chart.js
$year_labels = array_keys($year_counts);
$year_data = array_values($year_counts);

// Initialize counts for Event and News
$event_count = 0;
$news_count = 0;

// Fetch data from announcements table
$sql_announcements = "SELECT classification FROM announcements WHERE status = 'posted'";
$result_announcements = $conn->query($sql_announcements);

if ($result_announcements->num_rows > 0) {
    while ($row = $result_announcements->fetch_assoc()) {
        // Check classification and increment counts accordingly
        switch ($row['classification']) {
            case 'Event':
                $event_count++;
                break;
            case 'News':
                $news_count++;
                break;
            // Add more cases if there are other classifications
        }
    }
}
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
  <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
  <script src="https://cdn.jsdelivr.net/npm/chartjs-plugin-datalabels"></script>
  <script src="https://cdn.jsdelivr.net/npm/chartjs-plugin-datalabels@0.7.0/dist/chartjs-plugin-datalabels.min.js"></script>


  <!-- Font Awesome -->
<link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css" rel="stylesheet">
<link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/v4-shims.min.css" rel="stylesheet">

<style>
        .chart-container {
            display: flex;
            justify-content: center;
            align-items: center;
            flex-direction: column;
            max-width: 900px;
            margin: auto;
            border-radius: 20px;
            color: #013220;
        }
        .chart-title {
            font-size: 24px;
            margin-bottom: 20px;
            text-align: center;
            font-weight: 600;
        }
        .chart-content {
            display: flex;
            justify-content: space-between;
            align-items: center;
            
        }
        .chart-legend {
            display: flex;
            flex-direction: column;
            margin-right: 50px;
        }
        .chart-legend-item {
            display: flex;
            align-items: center;
            margin-bottom: 10px;
            cursor: pointer;
        }
        .chart-legend-color {
            width: 20px;
            height: 20px;
            margin-right: 10px;
            border-radius: 3px;
        }
        .chart-canvas {
            max-width: 500px;
        }
        
    </style>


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
              <a class="sidebar-link active" href="./reports-event.php" aria-expanded="false">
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
                <p style="margin-top:15px; font-weight: 600; margin-left: -10px">EVENT/NEWS REPORTS</p>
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
        <div class="row" style="margin-top: 20px">
          <div class="col-lg-6 d-flex align-items-stretch">
            <div class="card w-100">
              <div class="card-body" style="background-color: #013220; border-radius: 20px; box-shadow: 0 0 7px rgba(0, 0, 0, 0.1); border: none">
                <div class="d-sm-flex d-block align-items-center mb-9">
                <div class="mt-2" style="margin-left: -10px;">
                  <i class="fa fa-user-graduate" style="color: #013220; font-size: 50px; background-color: white; padding: 20px; border-radius: 50%; width: 90px; height: 90px; text-align: center;"></i>
                </div>
                  <div class="mt-2" style="margin-left: 15px;">
                    <h1 style="color:white; font-weight:900;"><?php echo $event_count; ?></h1>
                    <h5 style="color:white">Posted Events</h5>
                  </div>
                </div>
              </div>
            </div>
          </div>
          <div class="col-lg-6 d-flex align-items-stretch">
            <div class="card w-100">
              <div class="card-body" style="background-color: #014421; border-radius: 20px; box-shadow: 0 0 7px rgba(0, 0, 0, 0.1); border: none">
                <div class="d-sm-flex d-block align-items-center mb-9">
                <div class="mt-2" style="margin-left: -10px;">
                  <i class="fas fa-hourglass-start" style="color: #014421; font-size: 50px; background-color: white; padding: 20px; border-radius:50%; width: 90px; height: 90px; text-align: center;"></i>
                </div>
                  <div class="mt-2" style="margin-left: 15px;">
                    <h1 style="color:white; font-weight:900;"><?php echo $news_count; ?></h1>
                    <h5 style="color:white">Posted News</h5>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>
          

        <!--  Main wrapper -->
          <div class="row">
        <div class="col-lg-12 d-flex align-items-stretch">
        <div class="card w-100" style="box-shadow: 0 0 7px rgba(0, 0, 0, 0.1); border-radius: 10px;padding: 20px; border: 2px solid #013220;">
        <div class="card-body p-4">
            <h5 class="card-title fw-semibold mb-4">ANNOUNCEMENT POST ACTIVITIES</h5>
            <hr>
            <div class="table-responsive">
            <?php
// Assuming your database connection is already established as shown in your previous code snippet

// Fetch data from announcements table
$sql_announcements = "SELECT * FROM announcements WHERE status = 'posted'";
$result_announcements = $conn->query($sql_announcements);

?>

<table class="table text-nowrap mb-0 align-middle mt-3" style="border: 1px solid #c9c7c7;">
    <thead class="text-dark fs-4">
        <tr>
            <th class="border-bottom-0">
                <h6 class="fw-semibold mb-0">Post ID</h6>
            </th>
            <th class="border-bottom-0">
                <h6 class="fw-semibold mb-0">Classification</h6>
            </th>
            <th class="border-bottom-0">
                <h6 class="fw-semibold mb-0">Title</h6>
            </th>
            <th class="border-bottom-0">
                <h6 class="fw-semibold mb-0">Publisher</h6>
            </th>
            <th class="border-bottom-0">
                <h6 class="fw-semibold mb-0">Date</h6>
            </th>
            <th class="border-bottom-0">
                <h6 class="fw-semibold mb-0">Status</h6>
            </th>
        </tr>
    </thead>
    <tbody>
        <?php
        if ($result_announcements->num_rows > 0) {
            while ($row_announcement = $result_announcements->fetch_assoc()) {
                ?>
                <tr>
                    <td class="border-bottom-0"><h6 class="fw-semibold mb-0"><?php echo $row_announcement["id"]; ?></h6></td>
                    <td class="border-bottom-0"><p class="mb-0 fw-normal"><?php echo $row_announcement["classification"]; ?></p></td>
                    <td class="border-bottom-0"><p class="mb-0 fw-normal"><?php echo $row_announcement["title"]; ?></p></td>
                    <td class="border-bottom-0"><p class="mb-0 fw-normal"><?php echo $row_announcement["publisher"]; ?></p></td>
                    <td class="border-bottom-0"><p class="mb-0 fw-normal"><?php echo $row_announcement["date"]; ?></p></td>
                    <td class="border-bottom-0">
                        <div class="d-flex align-items-center gap-2">
                            <?php
                            $status = $row_announcement["status"];
                            $bg_color = "";
                            $status_text = "";

                            switch ($status) {
                                case "posted":
                                    $bg_color = "green";
                                    $status_text = "POSTED";
                                    break;
                                case "archived":
                                    $bg_color = "gray";
                                    $status_text = "ARCHIVED";
                                    break;
                                default:
                                    $bg_color = "white";
                                    $status_text = $status;
                                    break;
                            }
                            ?>
                            <span class="badge rounded-3 fw-semibold" style="background: <?php echo $bg_color; ?>"><?php echo $status_text; ?></span>
                        </div>
                    </td>
                </tr>
            <?php
            }
        } else {
            ?>
            <tr>
                <td colspan="6" class="text-center">No announcements found.</td>
            </tr>
        <?php
        }
        ?>
    </tbody>
</table>
<br>
<?php
// Close connection
$conn->close();
?>


            </div>
        </div>
    </div>
</div>

      </div>
      <div class="button-container" style="display: flex; gap: 20px; align-items: center; justify-content: center;">
                                  <button class="btn btn-secondary" onclick="printAlumniDetails()">Print Events Report</button>
                                </div>
    </div>


      </div>
    </div>
    <script>

function printAlumniDetails() {
    var container = document.createElement('div');

    // Add total alumni counts
    var totalAlumniCounts = document.createElement('div');
    totalAlumniCounts.innerHTML = `
        <h3>Total Posts Count:</h3>
        <ul>
            <li>Posted Events: <?php echo htmlspecialchars($event_count); ?></li>
            <li>Posted News: <?php echo htmlspecialchars($news_count); ?></li>

        </ul><br>
    `;
    container.appendChild(totalAlumniCounts);

    // Add all tables with class 'table'
    var tables = document.querySelectorAll('.table');
    tables.forEach(function(table) {
        var clonedTable = table.cloneNode(true);
        container.appendChild(clonedTable);
    });

    var printWindow = window.open('', '', 'height=650,width=900');
    printWindow.document.write('<html><head><title>Events Report</title>');
    printWindow.document.write('<style>');
    printWindow.document.write('body { font-family: Arial, sans-serif; padding: 20px; }');
    printWindow.document.write('.details-table { width: 100%; border-collapse: collapse; margin-top: 20px; }');
    printWindow.document.write('.details-table td { padding: 8px; border: 1px solid #ddd; }');
    printWindow.document.write('.profile-picture { max-width: 150px; }');
    // Additional styles can be added here for customization
    printWindow.document.write('</style>');
    printWindow.document.write('</head><body>');
    printWindow.document.write(container.innerHTML);
    
    printWindow.document.write('</body></html>');
    printWindow.document.close();

    printWindow.document.title = 'Event Report';
    printWindow.print();
}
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