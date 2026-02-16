<?php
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


// Query to get the count of total alumni with status of 1
$sql_alumni = "SELECT COUNT(*) as count FROM users WHERE status = 1";
$result_alumni = $conn->query($sql_alumni);
$row_alumni = $result_alumni->fetch_assoc();
$total_alumni = $row_alumni['count'];

// Query to get the count of total jobs with status of "posted"
$sql_jobs = "SELECT COUNT(*) as count FROM jobs WHERE status = 'posted'";
$result_jobs = $conn->query($sql_jobs);
$row_jobs = $result_jobs->fetch_assoc();
$total_jobs = $row_jobs['count'];

// Query to get the count of total events with status of "posted"
$sql_events = "SELECT COUNT(*) as count FROM announcements WHERE status = 'posted'";
$result_events = $conn->query($sql_events);
$row_events = $result_events->fetch_assoc();
$total_events = $row_events['count'];

// Query to get the count of total messages with status of 0
$sql_messages = "SELECT COUNT(*) as count FROM messages WHERE is_read = 0";
$result_messages = $conn->query($sql_messages);
$row_messages = $result_messages->fetch_assoc();
$total_messages = $row_messages['count'];

// Function to fetch counts by month
function getCountsByMonth($conn, $table, $dateColumn, $statusColumn, $statusValue) {
  $counts = array_fill(0, 12, 0); // Initialize counts array for 12 months

  // Prepare the SQL statement using prepared statements for safety
  $sql = "SELECT MONTH($dateColumn) AS month, COUNT(*) AS count 
          FROM $table 
          WHERE $statusColumn = ? 
          GROUP BY MONTH($dateColumn)";
  
  // Prepare and bind parameters
  $stmt = $conn->prepare($sql);
  $stmt->bind_param("s", $statusValue); // Assuming $statusValue is a string
  
  // Execute the statement
  $stmt->execute();
  $result = $stmt->get_result();

  if ($result->num_rows > 0) {
      // Fetch and populate counts array
      while ($row = $result->fetch_assoc()) {
          $month = intval($row['month']) - 1; // Adjust month index (0-based)
          $counts[$month] = intval($row['count']);
      }
  }

  // Close statement and return counts
  $stmt->close();
  return $counts;
}

// Fetch counts by month for alumni with status 1
$totalAlumni = getCountsByMonth($conn, 'users', 'created_at', 'status', 1);

// Fetch counts by month for jobs with status 'posted'
$totalJobs = getCountsByMonth($conn, 'jobs', 'submission_date', 'status', 'posted');

// Fetch counts by month for announcements with status 'posted'
$totalAnnouncements = getCountsByMonth($conn, 'announcements', 'date', 'status', 'posted');

// Fetch counts by month for messages with is_read = 0
$totalMessages = getCountsByMonth($conn, 'messages', 'created_at', 'is_read', 0);


// Fetch data from users table
$sql_users = "SELECT 'Alumni' AS Activity, CONCAT(first_name, ' ', last_name) AS name, email, program, '' AS classification, status, created_at AS date FROM users ORDER BY created_at DESC";
$result_users = $conn->query($sql_users);

// Fetch data from jobs table
$sql_jobs = "SELECT 'Job' AS Activity, job_name AS name, employer_email AS email, preferredProgram AS program, '' AS classification, status, submission_date AS date FROM jobs ORDER BY submission_date DESC";
$result_jobs = $conn->query($sql_jobs);

// Fetch data from announcements table
$sql_announcements = "SELECT 'Announcement' AS Activity, title AS name, '' AS email, '' AS program, classification, status, date FROM announcements ORDER BY date DESC";
$result_announcements = $conn->query($sql_announcements);

// Fetch data from messages table
$sql_messages = "SELECT 'Message' AS Activity, CONCAT(first_name, ' ', last_name) AS name, email, '' AS program, '' AS classification, is_read AS status, created_at AS date FROM messages ORDER BY created_at DESC";
$result_messages = $conn->query($sql_messages);

// Combine all results into one array
$all_results = [];
if ($result_users->num_rows > 0) {
    while($row = $result_users->fetch_assoc()) {
        // Check and replace empty fields with 'N/A'
        $row['name'] = !empty($row['name']) ? $row['name'] : '<i>N/A</i>';
        $row['email'] = !empty($row['email']) ? $row['email'] : '<i>N/A</i>';
        $row['program'] = !empty($row['program']) ? $row['program'] : '<i>N/A</i>';
        $row['classification'] = !empty($row['classification']) ? $row['classification'] : '<i>N/A</i>';
        $all_results[] = $row;
    }
}
if ($result_jobs->num_rows > 0) {
    while($row = $result_jobs->fetch_assoc()) {
        // Check and replace empty fields with 'N/A'
        $row['name'] = !empty($row['name']) ? $row['name'] : '<i>N/A</i>';
        $row['email'] = !empty($row['email']) ? $row['email'] : '<i>N/A</i>';
        $row['program'] = !empty($row['program']) ? $row['program'] : '<i>N/A</i>';
        $row['classification'] = !empty($row['classification']) ? $row['classification'] : '<i>N/A</i>';
        $all_results[] = $row;
    }
}
if ($result_announcements->num_rows > 0) {
    while($row = $result_announcements->fetch_assoc()) {
        // Check and replace empty fields with 'N/A'
        $row['name'] = !empty($row['name']) ? $row['name'] : '<i>N/A</i>';
        $row['email'] = '<i>N/A</i>'; // No email for announcements
        $row['program'] = '<i>N/A</i>'; // No program for announcements
        $all_results[] = $row;
    }
}
if ($result_messages->num_rows > 0) {
    while($row = $result_messages->fetch_assoc()) {
        // Check and replace empty fields with 'N/A'
        $row['name'] = !empty($row['name']) ? $row['name'] : '<i>N/A</i>';
        $row['email'] = !empty($row['email']) ? $row['email'] : '<i>N/A</i>';
        $row['status'] = !empty($row['status']) ? $row['status'] : '<i>N/A</i>';
        $row['program'] = !empty($row['program']) ? $row['program'] : '<i>N/A</i>';
        $row['classification'] = !empty($row['classification']) ? $row['classification'] : '<i>N/A</i>';

        $all_results[] = $row;
    }
}

// Sort all_results by date in descending order
usort($all_results, function($a, $b) {
    return strtotime($b['date']) - strtotime($a['date']);
});

// Function to format the status
function formatStatus($activity, $status) {
    switch ($activity) {
        case 'Alumni':
            return $status == 0 ? 'Pending' : ($status == 1 ? 'Approved' : 'Declined');
        case 'Job':
            return ucfirst($status);
        case 'Announcement':
            return $status == 'pending' ? 'Draft' : ucfirst($status);
        case 'Message':
            return $status == 1 ? 'Read' : 'Unread';
        default:
            return 'Unknown';
    }
}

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
  <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

   <!-- Font Awesome -->
<link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css" rel="stylesheet">
<link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/v4-shims.min.css" rel="stylesheet">
<style>
        .badge {
            padding: 0.5em;
            border-radius: 0.5em;
            color: #fff;
        }
        .maroon { background-color: #800000; }
        .navy-blue { background-color: #000080; }
        .dark-orange { background-color: #FF8C00; }
        .metallic-yellow { background-color: #D4AF37; }
        .orange { background-color: #FFA500; }
        .gray { background-color: #808080; }
        .red { background-color: #FF0000; }
        .black { background-color: #000000; }
        .cadet-blue { background-color: #4576ff; }
        .default { background-color: #FFFFFF; color: #000; }
        .green { background-color: green; }
        .yellow { background-color: yellow; color: black; }
        .blue { background-color: blue; }
        .white { background-color: white; }
        <style>
        th {
        cursor: pointer;
        position: relative;
        padding-right: 10px; /* Ensure there's space for the arrow */
    }
    th.sorted-asc::after,
    th.sorted-desc::after {
        content: '';
        position: absolute;
        transform: translateY(-90%);
    }
    th.sorted-asc::after {
        content: '▲';
        padding-left: 70px;
    }
    th.sorted-desc::after {
        content: '▼';
        padding-left: 70px;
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
            <li class="nav-item">
              <a class="nav-link" href="javascript:void(0)">
                <p style="margin-top:15px; font-weight: 600; margin-left: -10px">DASHBOARD</p>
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
        <div class="row mt-4">
          <div class="row">
          <div class="col-lg-3 d-flex align-items-stretch">
            <div class="card w-100">
              <div class="card-body" style="background-color: rgba(255, 99, 132, 1); border-radius: 20px; box-shadow: 0 0 7px rgba(0, 0, 0, 0.1); border: none">
                <div class="d-sm-flex d-block align-items-center mb-3">
                <div class="mt-2" style="margin-left: -10px;">
                  <i class="fa fa-user-graduate" style="color: rgba(255, 99, 132, 1); font-size: 50px; background-color: white; padding: 20px; border-radius: 50%; width: 90px; height: 90px; text-align: center;"></i>
                </div>
                  <div class="mt-2" style="margin-left: 15px;">
                    <h1 style="color:white; font-weight:900;"><?php echo $total_alumni; ?></h1>
                    <h5 style="color:white">ALUMNI</h5>
                  </div>
                </div>
              </div>
            </div>
          </div>
          <div class="col-lg-3 d-flex align-items-stretch">
            <div class="card w-100">
              <div class="card-body" style="background-color: rgba(54, 162, 235, 1); border-radius: 20px; box-shadow: 0 0 7px rgba(0, 0, 0, 0.1); border: none">
                <div class="d-sm-flex d-block align-items-center mb-3">
                <div class="mt-2" style="margin-left: -10px;">
                  <i class="fas fa-briefcase" style="color: rgba(54, 162, 235, 1); font-size: 50px; background-color: white; padding: 20px; border-radius:50%; width: 90px; height: 90px; text-align: center;"></i>
                </div>
                  <div class="mt-2" style="margin-left: 15px;">
                    <h1 style="color:white; font-weight:900;"><?php echo $total_jobs; ?></h1>
                    <h5 style="color:white">JOBS</h5>
                  </div>
                </div>
              </div>
            </div>
          </div>
          <div class="col-lg-3 d-flex align-items-stretch">
            <div class="card w-100">
              <div class="card-body" style="background-color: rgba(255, 206, 86, 1); border-radius: 20px; box-shadow: 0 0 7px rgba(0, 0, 0, 0.1); border: none">
                <div class="d-sm-flex d-block align-items-center mb-3">
                <div class="mt-2" style="margin-left: -10px;">
                  <i class="fa fa-calendar" style="color: rgba(255, 206, 86, 1); font-size: 50px; background-color: white; padding: 20px; border-radius:50%; width: 90px; height: 90px; text-align: center;"></i>
                </div>
                  <div class="mt-2" style="margin-left: 15px;">
                    <h1 style="color:white; font-weight:900;"><?php echo $total_events; ?></h1>
                    <h5 style="color:white">ANNOUNCEMENTS</h5>
                  </div>
                </div>
              </div>
            </div>
          </div>
          <div class="col-lg-3 d-flex align-items-stretch">
            <div class="card w-100">
              <div class="card-body" style="background-color: rgba(75, 192, 192, 1); border-radius: 20px; box-shadow: 0 0 7px rgba(0, 0, 0, 0.1); border: none">
                <div class="d-sm-flex d-block align-items-center mb-3">
                <div class="mt-2" style="margin-left: -10px;">
                  <i class="fas fa-envelope" style="color: rgba(75, 192, 192, 1); font-size: 50px; background-color: white; padding: 20px; border-radius:50%; width: 90px; height: 90px; text-align: center;"></i>
                </div>
                  <div class="mt-2" style="margin-left: 15px;">
                    <h1 style="color:white; font-weight:900;"><?php echo $total_messages; ?></h1>
                    <h5 style="color:white">INBOX</h5>
                  </div>
                </div>
              </div>
            </div>
          </div>
          </div>
          <div class="card w-100" style="box-shadow: 0 0 5px rgba(0, 0, 0, 0.1); border-radius: 10px;padding: 20px;">
          <div class="canvas-container" style="        position: relative;
        width: 100%;
        height: 100%;">
        
          <canvas id="lineChart" width="800" height="250" style="        display: block;
        width: 100%;
        height: 100%;"></canvas>
        </div>
        <script>
    // PHP variables to JavaScript
    var totalAlumni = <?php echo json_encode($totalAlumni); ?>;
    var totalJobs = <?php echo json_encode($totalJobs); ?>;
    var totalAnnouncements = <?php echo json_encode($totalAnnouncements); ?>;
    var totalMessages = <?php echo json_encode($totalMessages); ?>;

    // Months array for labels
    var months = ['January', 'February', 'March', 'April', 'May', 'June', 'July', 'August', 'September', 'October', 'November', 'December'];

    // Create a line chart
    var ctx = document.getElementById('lineChart').getContext('2d');
    var lineChart = new Chart(ctx, {
        type: 'line',
        data: {
            labels: months,
            datasets: [
                {
                    label: 'Alumni',
                    data: totalAlumni,
                    borderColor: 'rgba(255, 99, 132, 1)', // Red color
                    tension: 0.1,
                    fill: false
                },
                {
                    label: 'Jobs',
                    data: totalJobs,
                    borderColor: 'rgba(54, 162, 235, 1)', // Blue color
                    tension: 0.1,
                    fill: false
                },
                {
                    label: 'Announcements',
                    data: totalAnnouncements,
                    borderColor: 'rgba(255, 206, 86, 1)', // Yellow color
                    tension: 0.1,
                    fill: false
                },
                {
                    label: 'Messages',
                    data: totalMessages,
                    borderColor: 'rgba(75, 192, 192, 1)', // Green color
                    tension: 0.1,
                    fill: false
                }
            ]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            scales: {
                y: {
                    beginAtZero: true
                }
            },
            plugins: {
                tooltip: {
                    enabled: true,
                    mode: 'index',
                    intersect: false,
                    callbacks: {
                        label: function(context) {
                            return context.dataset.label + ': ' + context.raw;
                        }
                    }
                }
            },
            interaction: {
                mode: 'nearest',
                axis: 'x',
                intersect: false
            }
        }
    });

    // Debounce function to limit resize event calls
    function debounce(func, wait, immediate) {
        var timeout;
        return function() {
            var context = this, args = arguments;
            var later = function() {
                timeout = null;
                if (!immediate) func.apply(context, args);
            };
            var callNow = immediate && !timeout;
            clearTimeout(timeout);
            timeout = setTimeout(later, wait);
            if (callNow) func.apply(context, args);
        };
    };

    // Resize canvas with debounce
    window.addEventListener('resize', debounce(function() {
        lineChart.resize();
    }, 250));
</script>
        </div>
        <div class="card w-100" style="box-shadow: 0 0 5px rgba(0, 0, 0, 0.1); border-radius: 10px;padding: 20px;">
        <div class="table-responsive">
        <table class="table text-nowrap align-middle">
        <thead class="text-dark fs-4 text-center">
            <tr>
                <th id="activity-header" class="border-bottom-2">
                    <h6 class="fw-semibold mb-0">ACTIVITY</h6>
                </th>
                <th id="name-header" class="border-bottom-2">
                    <h6 class="fw-semibold mb-0">NAME</h6>
                </th>
                <th id="email-header" class="border-bottom-2">
                    <h6 class="fw-semibold mb-0">EMAIL</h6>
                </th>
                <th id="program-header" class="border-bottom-2">
                    <h6 class="fw-semibold mb-0">PROGRAM</h6>
                </th>
                <th id="classification-header" class="border-bottom-2">
                    <h6 class="fw-semibold mb-0">CLASSIFICATION</h6>
                </th>
                <th id="status-header" class="border-bottom-2">
                    <h6 class="fw-semibold mb-0">STATUS</h6>
                </th>
                <th id="date-header" class="border-bottom-2">
                    <h6 class="fw-semibold mb-0">DATE</h6>
                </th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($all_results as $row): ?>
                <tr>
                    <td class="border-bottom-0"><h6 class="fw-semibold mb-0"><?php echo $row['Activity']; ?></h6></td>
                    <td class="border-bottom-0"><p class="mb-0 fw-normal"><?php echo $row['name']; ?></p></td>
                    <td class="border-bottom-0"><p class="mb-0 fw-normal"><?php echo $row['email']; ?></p></td>
                    <td class="border-bottom-0">
                        <?php if (!empty($row['program'])): ?>
                            <?php
                            $program = $row['program'];
                            $bg_class = '';
                            switch ($program) {
                                case "BS Business Management": $bg_class = 'maroon'; break;
                                case "BS Hospitality Management": $bg_class = 'navy-blue'; break;
                                case "BS Entrepreneurship": $bg_class = 'dark-orange'; break;
                                case "BS Secondary Education":
                                case "BS Early Childhood Education": $bg_class = 'metallic-yellow'; break;
                                case "BS Office Administration": $bg_class = 'orange'; break;
                                case "AB Journalism": $bg_class = 'gray'; break;
                                case "BS Psychology": $bg_class = 'red'; break;
                                case "BS Information Technology": $bg_class = 'black'; break;
                                case "BS Computer Science": $bg_class = 'cadet-blue'; break;
                                default: $bg_class = 'default'; break;
                            }
                            ?>
                            <span class="badge <?php echo $bg_class; ?>"><?php echo $program; ?></span>
                        <?php endif; ?>
                    </td>
                    <td class="border-bottom-0"><p class="mb-0 fw-normal"><?php echo $row['classification']; ?></p></td>
                    <td class="border-bottom-0">
                        <div class="d-flex align-items-center gap-2" style="justify-content: center;">
                            <?php
                            $status_text = formatStatus($row['Activity'], $row['status']);
                            $status_class = '';
                            switch ($status_text) {
                                case 'Posted': $status_class = 'green'; break;
                                case 'Draft': $status_class = 'yellow'; break;
                                case 'Closed': $status_class = 'blue'; break;
                                case 'Pending': $status_class = 'yellow'; break;
                                case 'Approved': $status_class = 'green'; break;
                                case 'Declined': $status_class = 'red'; break;
                                case 'Read': $status_class = 'green'; break;
                                case 'Unread': $status_class = 'red'; break;
                                default: $status_class = 'white'; break;
                            }
                            ?>
                            <span class="badge <?php echo $status_class; ?>"><?php echo $status_text; ?></span>
                        </div>
                    </td>
                    <td class="border-bottom-0"><h6 style="background-color: #346beb; color: white; padding: 5px; font-size: 11px; border-radius: 20px; text-align: center"><?php echo $row['date']; ?></h6></td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>

    <script>
        document.querySelectorAll('th').forEach(headerCell => {
            headerCell.addEventListener('click', () => {
                const tableElement = headerCell.parentElement.parentElement.parentElement;
                const headerIndex = Array.prototype.indexOf.call(headerCell.parentElement.children, headerCell);
                const currentIsAscending = headerCell.classList.contains('sorted-asc');
                
                sortTableByColumn(tableElement, headerIndex, !currentIsAscending);
            });
        });

        function sortTableByColumn(table, column, asc = true) {
            const dirModifier = asc ? 1 : -1;
            const tBody = table.tBodies[0];
            const rows = Array.from(tBody.querySelectorAll('tr'));

// Sort each row
const sortedRows = rows.sort((a, b) => {
    const aColText = a.querySelector(`td:nth-child(${column + 1})`).textContent.trim();
    const bColText = b.querySelector(`td:nth-child(${column + 1})`).textContent.trim();

    return aColText > bColText ? (1 * dirModifier) : (-1 * dirModifier);
});

// Remove all existing TRs from the table
while (tBody.firstChild) {
    tBody.removeChild(tBody.firstChild);
}

// Re-add the newly sorted rows
tBody.append(...sortedRows);

// Remember how the column is currently sorted
table.querySelectorAll('th').forEach(th => th.classList.remove('sorted-asc', 'sorted-desc'));
table.querySelector(`th:nth-child(${column + 1})`).classList.toggle('sorted-asc', asc);
table.querySelector(`th:nth-child(${column + 1})`).classList.toggle('sorted-desc', !asc);
}
</script>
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