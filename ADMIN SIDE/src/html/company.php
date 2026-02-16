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
      <a class="sidebar-link has-arrow" href="#opportunitiesSubmenu" data-bs-toggle="collapse" aria-expanded="false">
        <span>
          <i class="ti ti-question-mark"></i>
        </span>
        <span class="hide-menu">Job Requests</span>
        <span class="dropdown-icon" style="float: right;">
          <i class="ti ti-angle-down"></i>
        </span>
      </a>
      <ul id="opportunitiesSubmenu" class="collapse first-level">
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
        <span class="hide-menu">Posted Jobs</span>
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
    <!-- New Sidebar Item for Company.php under OPPORTUNITIES -->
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
    <li class="mt-4 mb-5">
      <a class="sidebar-link btn btn-danger" href="#" onclick="showLogoutModal()" aria-expanded="false">
        <span>
          <i class="fa fa-sign-out-alt"></i>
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
      <?php
              // db_connection.php

              // Database configuration
              $host = 'localhost';       // Database host (usually 'localhost')
              $dbname = 'alumni_management'; // Your database name
              $username = 'root';        // Your database username
              $password = '';            // Your database password (if any)

              // Create a connection to the database using mysqli
              $mysqli = new mysqli($host, $username, $password, $dbname);

              // Check for connection errors
              if ($mysqli->connect_error) {
                  die("Connection failed: " . $mysqli->connect_error);
              }

              // Set the character set to UTF-8
              $mysqli->set_charset("utf8");

              echo "Connected successfully";

              // Close the connection (optional, usually handled elsewhere)
              $mysqli->close();
              ?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>List of Companies</title>
    <link rel="stylesheet" href="path_to_your_stylesheet.css">
</head>
<body>
    <div class="container-fluid">
        <div class="row">
            <div class="row" style="margin-top:20px">
                <div class="col-lg-12 d-flex align-items-stretch">
                    <div class="card w-100" style="box-shadow: 0 0 7px rgba(0, 0, 0, 0.1); border-radius: 10px; padding: 20px; border:1px solid #c9c7c7">
                        <div class="card-body p-4">
                            <div class="col-md-12" style="display: flex; justify-content: space-between; align-items: center;">
                                <h5 class="card-title fw-semibold mb-4" style="margin-top:20px">LIST OF COMPANIES</h5>
                            </div>
                            <div class="table-responsive">
                                <table class="table text-nowrap mb-0 align-middle mt-3" style="border: 1px solid #c9c7c7">
                                    <thead class="text-dark fs-4">
                                        <tr style="text-align:center">
                                            <th class="border-bottom-0">
                                                <h6 class="fw-semibold mb-0">ID</h6>
                                            </th>
                                            <th class="border-bottom-0">
                                                <h6 class="fw-semibold mb-0">Company Logo</h6>
                                            </th>
                                            <th class="border-bottom-0">
                                                <h6 class="fw-semibold mb-0">Company Name</h6>
                                            </th>
                                            <th class="border-bottom-0">
                                                <h6 class="fw-semibold mb-0">Email</h6>
                                            </th>
                                            <th class="border-bottom-0">
                                                <h6 class="fw-semibold mb-0">Phone</h6>
                                            </th>
                                            <th class="border-bottom-0">
                                                <h6 class="fw-semibold mb-0">Action</h6>
                                            </th>
                                        </tr>
                                    </thead>
                                    <tbody>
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

                                            $sql = "SELECT * FROM company";
                                            $result = $conn->query($sql);

                                            if ($result->num_rows > 0) {
                                                while($row = $result->fetch_assoc()) {
                                                    $logoPath = "path_to_logos/" . htmlspecialchars($row["id"]) . ".png";

                                                    echo '<tr style="text-align:center">';
                                                    echo '<td>' . htmlspecialchars($row["id"]) . '</td>';
                                                    echo '<td>';
                                                    if (!empty($row["company_logo"])) {
                                                        echo '<img src="../' . htmlspecialchars($row["company_logo"]) . '" alt="Company Logo" style="width: 50px; height: 50px; border-radius: 50%; object-fit:cover;">';
                                                    } else {
                                                        echo '<img src="../../../uploads/user.png" alt="Default Logo" style="width: 50px; height: 50px; border-radius: 50%;">';
                                                    }
                                                    echo '</td>';
                                                                                                        echo '<td>' . htmlspecialchars($row["company_name"]) . '</td>';
                                                    echo '<td>' . htmlspecialchars($row["email"]) . '</td>';
                                                    echo '<td>' . htmlspecialchars($row["phone_number"]) . '</td>';
                                                    echo '<td><a href="view_company.php?id=' . htmlspecialchars($row["id"]) . '" class="btn btn-primary">View</a></td>';
                                                    echo '</tr>';
                                                }
                                            } else {
                                                echo '<tr><td colspan="6">No companies found.</td></tr>';
                                            }

                                            $conn->close();
                                        ?>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>
</html>







<br>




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