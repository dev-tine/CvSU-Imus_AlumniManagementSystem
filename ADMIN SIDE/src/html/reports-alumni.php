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
              <a class="sidebar-link active" href="./reports-alumni.php" aria-expanded="false">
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
                <p style="margin-top:15px; font-weight: 600; margin-left: -10px">ALUMNI REPORTS</p>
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
          <div class="col-lg-3 d-flex align-items-stretch">
            <div class="card w-100">
              <div class="card-body" style="background-color: #013220; border-radius: 20px; box-shadow: 0 0 7px rgba(0, 0, 0, 0.1); border: none">
                <div class="d-sm-flex d-block align-items-center mb-9">
                <div class="mt-2" style="margin-left: -10px;">
                  <i class="fa fa-user-graduate" style="color: #013220; font-size: 50px; background-color: white; padding: 20px; border-radius: 50%; width: 90px; height: 90px; text-align: center;"></i>
                </div>
                  <div class="mt-2" style="margin-left: 15px;">
                    <h1 style="color:white; font-weight:900;"><?php echo $status_counts['status_1']; ?></h1>
                    <h5 style="color:white">Registered Alumni</h5>
                  </div>
                </div>
              </div>
            </div>
          </div>
          <div class="col-lg-3 d-flex align-items-stretch">
            <div class="card w-100">
              <div class="card-body" style="background-color: #014421; border-radius: 20px; box-shadow: 0 0 7px rgba(0, 0, 0, 0.1); border: none">
                <div class="d-sm-flex d-block align-items-center mb-9">
                <div class="mt-2" style="margin-left: -10px;">
                  <i class="fas fa-hourglass-start" style="color: #014421; font-size: 50px; background-color: white; padding: 20px; border-radius:50%; width: 90px; height: 90px; text-align: center;"></i>
                </div>
                  <div class="mt-2" style="margin-left: 15px;">
                    <h1 style="color:white; font-weight:900;"><?php echo $status_counts['status_0']; ?></h1>
                    <h5 style="color:white">Pending</h5>
                  </div>
                </div>
              </div>
            </div>
          </div>
          <div class="col-lg-3 d-flex align-items-stretch">
            <div class="card w-100">
              <div class="card-body" style="background-color: #355e3b; border-radius: 20px; box-shadow: 0 0 7px rgba(0, 0, 0, 0.1); border: none">
                <div class="d-sm-flex d-block align-items-center mb-9">
                <div class="mt-2" style="margin-left: -10px;">
                  <i class="fa fa-times-circle" style="color: #355e3b; font-size: 50px; background-color: white; padding: 20px; border-radius:50%; width: 90px; height: 90px; text-align: center;"></i>
                </div>
                  <div class="mt-2" style="margin-left: 15px;">
                    <h1 style="color:white; font-weight:900;"><?php echo $status_counts['status_2']; ?></h1>
                    <h5 style="color:white">Declined</h5>
                  </div>
                </div>
              </div>
            </div>
          </div>
          <div class="col-lg-3 d-flex align-items-stretch">
            <div class="card w-100">
              <div class="card-body" style="background-color: #8a9a5b; border-radius: 20px; box-shadow: 0 0 7px rgba(0, 0, 0, 0.1); border: none">
                <div class="d-sm-flex d-block align-items-center mb-9">
                <div class="mt-2" style="margin-left: -10px;">
                  <i class="fas fa-book-reader" style="color: #8a9a5b; font-size: 50px; background-color: white; padding: 20px; border-radius:50%; width: 90px; height: 90px; text-align: center;"></i>
                </div>
                  <div class="mt-2" style="margin-left: 15px;">
                    <h1 style="color:white; font-weight:900;">10</h1>
                    <h5 style="color:white">Programs</h5>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>
            
        <div class="row">
        <div class="col-lg-6 d-flex align-items-stretch">
            <div class="card w-100" style="border:2px solid #013220; border-radius: 20px; box-shadow: 0 0 7px rgba(0, 0, 0, 0.1); overflow-x: auto">
                <div class="card-body" >
                    <div class="d-sm-flex d-block align-items-center mb-9">
                    <div class="chart-container">
        <div class="chart-title">Alumni Per Course</div>
        <div class="chart-content">
            <div class="chart-legend" id="chart-legend"></div>
            <div class="chart-canvas">
                <canvas id="alumniDonutChart"></canvas>
            </div>
        </div>
    </div>

    <script>
    fetch('?action=get_chart_data')
    .then(response => response.json())
    .then(data => {
        const colors = [
            "#800000",  
            "#000080", 
            "#FF8C00",  
            "#D4AF37",  
            "#D4AF37",
            "#FFA500",  
            "#808080", 
            "#FF0000", 
            "#000000",  
            "#4576ff"  
        ];

        const ctx = document.getElementById('alumniDonutChart').getContext('2d');
        const myChart = new Chart(ctx, {
            type: 'doughnut',
            data: {
                labels: Object.keys(data),
                datasets: [{
                    label: '# of Jobs',
                    data: Object.values(data),
                    backgroundColor: colors,
                    borderWidth: 2,
                    hoverBorderColor: colors
                }]
            },
            options: {
                responsive: true,
                cutout: '50%',
                plugins: {
                    legend: {
                        display: false // Hide the default legend
                    },
                    datalabels: {
                        display: true,
                        color: '#fff',
                        formatter: (value, ctx) => {
                            const total = ctx.chart._metasets[0].total;
                            const percentage = ((value / total) * 100).toFixed(2);
                            return percentage > 0 ? percentage + '%' : ''; // Only show if percentage > 0
                        },
                        font: {
                            weight: 'bold'
                        },
                        anchor: 'center',
                        align: 'center'
                    },
                    tooltip: {
                        callbacks: {
                            label: function(tooltipItem) {
                                return tooltipItem.label + ': ' + tooltipItem.raw;
                            }
                        }
                    }
                }
            },
            plugins: [ChartDataLabels] // Add the data labels plugin here
        });

        // Update data labels visibility when slices are hidden
        myChart.options.plugins.datalabels.listeners = {
            enter: (context) => {
                const chart = context.chart;
                const meta = chart.getDatasetMeta(0);
                const item = meta.data[context.dataIndex];
                return !item.hidden;
            }
        };

        // Populate custom legend and add click event for hiding/showing data
        const legendContainer = document.getElementById('chart-legend');
        const labels = myChart.data.labels;

        labels.forEach((label, index) => {
            const legendItem = document.createElement('div');
            legendItem.className = 'chart-legend-item';

            const colorBox = document.createElement('div');
            colorBox.className = 'chart-legend-color';
            colorBox.style.backgroundColor = colors[index];

            const labelText = document.createTextNode(label);

            legendItem.appendChild(colorBox);
            legendItem.appendChild(labelText);
            legendContainer.appendChild(legendItem);

            legendItem.addEventListener('click', function() {
                const meta = myChart.getDatasetMeta(0);
                const item = meta.data[index];
                item.hidden = !item.hidden;
                myChart.update();

                if (item.hidden) {
                    legendItem.style.textDecoration = 'line-through';
                } else {
                    legendItem.style.textDecoration = 'none';
                }
            });
        });
    });
</script>

                    </div>
                </div>
            </div>
        </div>
        <div class="col-lg-6 d-flex align-items-stretch">
            <div class="card w-100" style="border:2px solid #013220; border-radius: 20px; box-shadow: 0 0 7px rgba(0, 0, 0, 0.1); overflow-x: auto">
                <div class="card-body" >
                <div class="chart-title" style="color:#013220">Graduates Per Year</div>
                    <div class="d-sm-flex d-block align-items-center mb-9">
                    <canvas id="myChart" height="150" ></canvas>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            var ctx = document.getElementById('myChart').getContext('2d');
            var myChart = new Chart(ctx, {
                type: 'bar', // Choose 'line' for a line chart
                data: {
                    labels: <?php echo json_encode($year_labels); ?>,
                    datasets: [{
                        label: 'Users Graduated by Year',
                        data: <?php echo json_encode($year_data); ?>,
                        backgroundColor: [
                            'rgba(255, 99, 132, 1)',  // Red
                            'rgba(54, 162, 235, 1)',  // Blue
                            'rgba(255, 206, 86, 1)',  // Yellow
                            'rgba(75, 192, 192, 1)',  // Green
                            'rgba(153, 102, 255, 1)', // Purple
                            'rgba(255, 159, 64, 1)',  // Orange
                            'rgba(255, 99, 132, 1)',  // Red (duplicate for more bars)
                            'rgba(54, 162, 235, 1)',  // Blue (duplicate for more bars)
                            'rgba(255, 206, 86, 1)',  // Yellow (duplicate for more bars)
                            'rgba(75, 192, 192, 1)'   // Green (duplicate for more bars)
                        ],
                        borderColor: [
                            'rgba(255, 99, 132, 1)',   // Red
                            'rgba(54, 162, 235, 1)',   // Blue
                            'rgba(255, 206, 86, 1)',   // Yellow
                            'rgba(75, 192, 192, 1)',   // Green
                            'rgba(153, 102, 255, 1)',  // Purple
                            'rgba(255, 159, 64, 1)',   // Orange
                            'rgba(255, 99, 132, 1)',   // Red (duplicate for more bars)
                            'rgba(54, 162, 235, 1)',   // Blue (duplicate for more bars)
                            'rgba(255, 206, 86, 1)',   // Yellow (duplicate for more bars)
                            'rgba(75, 192, 192, 1)'    // Green (duplicate for more bars)
                        ],
                        borderWidth: 1
                    }]
                },
                options: {
                    scales: {
                        y: {
                            beginAtZero: true,
                            title: {
                                display: true,
                                text: 'Count'
                            }
                        },
                        x: {
                            title: {
                                display: true,
                                text: 'Year'
                            }
                        }
                    }
                }
            });
        });
    </script>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="row">
      <style>
         /* Define custom scrollbar styles */
    .wew {
        /* Ensure overflow and set height */
        overflow-y: auto;
        height: 450px;
        
        /* Styling for the scrollbar */
        scrollbar-width: thin; /* "auto" hides the scrollbar in Firefox */
        scrollbar-color: #013220 transparent; /* thumb and track colors */
    }

    .wew::-webkit-scrollbar {
        width: 8px; /* width of the scrollbar */
        background: none;
        height: 90%;
    }

    .web::-webkit-scrollbar-button{
      color: white;
    }

    .wew::-webkit-scrollbar-track {
        background: #f1f1f1; /* color of the track */
    }

    .wew::-webkit-scrollbar-thumb {
        background-color: #013220; /* color of the thumb */
        border-radius: 20px; /* roundness of the thumb */
        border: 2px solid #f1f1f1; /* border around the thumb */
    }

    .wew::-webkit-scrollbar-thumb:hover {
        background-color: #00a651; /* color of the thumb on hover */
    }
</style>
          <div class="col-lg-6 d-flex align-items-stretch">
              <div class="card wew w-100" style="border: 2px solid #013220; border-radius: 20px; box-shadow: 0 0 7px rgba(0, 0, 0, 0.1); height: 450px; overflow-y: auto">
                  <div class="card-body">
                      <div class="d-sm-flex d-block align-items-center mb-9" >
                      <table class="table text-nowrap mb-0 align-middle " style="height: 400px">
                              <thead>
                                  <tr>
                                  <th class="border-bottom-0">
                  <h5 class="fw-semibold mb-0">PROGRAM</h5>
              </th>
              <th class="border-bottom-0">
                  <h5 class="fw-semibold mb-0" style="text-align: center;">REGISTERED ALUMNI</h5>
              </th>
                                  </tr>
                              </thead>
                              <tbody>
                                  <?php foreach ($alumni_data as $program => $count): ?>
                                  <tr>
                                      <td><?php echo htmlspecialchars($program); ?></td>
                                      <td style="text-align: center;"><?php echo htmlspecialchars($count); ?></td>
                                  </tr>
                                  <?php endforeach; ?>
                              </tbody>
                          </table>
                      </div>
                  </div>
              </div>
          </div>
        
        <style>
    /* Define custom scrollbar styles */
    .wew {
        /* Ensure overflow and set height */
        overflow-y: auto;
        height: 450px;
        
        /* Styling for the scrollbar */
        scrollbar-width: thin; /* "auto" hides the scrollbar in Firefox */
        scrollbar-color: #013220 transparent; /* thumb and track colors */
    }

    .wew::-webkit-scrollbar {
        width: 8px; /* width of the scrollbar */
        background: none;
        height: 90%;
    }

    .web::-webkit-scrollbar-button{
      color: white;
    }

    .wew::-webkit-scrollbar-track {
        background: #f1f1f1; /* color of the track */
    }

    .wew::-webkit-scrollbar-thumb {
        background-color: #013220; /* color of the thumb */
        border-radius: 20px; /* roundness of the thumb */
        border: 2px solid #f1f1f1; /* border around the thumb */
    }

    .wew::-webkit-scrollbar-thumb:hover {
        background-color: #00a651; /* color of the thumb on hover */
    }
</style>
          <div class="col-lg-6 d-flex align-items-stretch">
              <div class="card wew w-100" style="border: 2px solid #013220; border-radius: 20px; box-shadow: 0 0 7px rgba(0, 0, 0, 0.1); height: 450px; overflow-y: auto">
                  <div class="card-body">
                      <div class="d-sm-flex d-block align-items-center mb-9" >
                      <table class="table text-nowrap mb-0 align-middle" style="height: 400px">
            <thead>
                <tr>
                    <th class="border-bottom-0">
                        <h5 class="fw-semibold mb-0">YEAR</h5>
                    </th>
                    <th class="border-bottom-0">
                        <h5 class="fw-semibold mb-0" style="text-align: center;">GRADUATES</h5>
                    </th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($year_counts as $year => $count): ?>
                <tr>
                    <td><?php echo htmlspecialchars($year); ?></td>
                    <td style="text-align: center;"><?php echo htmlspecialchars($count); ?></td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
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
            <h5 class="card-title fw-semibold mb-4">ALUMNI RECENT ACTIVITIES</h5>
            <hr>
            <div class="table-responsive">
            <table class="table text-nowrap mb-0 align-middle mt-3" style="border: 1px solid #c9c7c7;">
    <thead class="text-dark fs-4">
        <tr>
            <th class="border-bottom-0">
                <h6 class="fw-semibold mb-0">Alumni ID</h6>
            </th>
            <th class="border-bottom-0">
                <h6 class="fw-semibold mb-0">First Name</h6>
            </th>
            <th class="border-bottom-0">
                <h6 class="fw-semibold mb-0">Last Name</h6>
            </th>
            <th class="border-bottom-0">
                <h6 class="fw-semibold mb-0">Program</h6>
            </th>
            <th class="border-bottom-0">
                <h6 class="fw-semibold mb-0">Student Number</h6>
            </th>
            <th class="border-bottom-0">
                <h6 class="fw-semibold mb-0">Email Address</h6>
            </th>
            <th class="border-bottom-0">
                <h6 class="fw-semibold mb-0">Year Graduated</h6>
            </th>
            <th class="border-bottom-0">
                <h6 class="fw-semibold mb-0">Status</h6>
            </th>
        </tr>
    </thead>
    <tbody>
        <?php while ($row = $result_paginated->fetch_assoc()): ?>
            <tr>
                <td class="border-bottom-0"><h6 class="fw-semibold mb-0"><?php echo $row["id"]; ?></h6></td>
                <td class="border-bottom-0">
                    <p class="mb-0 fw-normal"><?php echo $row["first_name"]; ?></p>
                </td>
                <td class="border-bottom-0">
                    <p class="mb-0 fw-normal"><?php echo $row["last_name"]; ?></p>
                </td>
                <td class="border-bottom-0">
                    <div class="d-flex align-items-center gap-2">
                        <?php
                        // Set background color based on program
                        $program = $row["program"];
                        $bg_color = "";
                        switch ($program) {
                            case "BS Business Management":
                                $bg_color = "#1E90FF"; // Dodger Blue
                                break;
                            case "BS Hospitality Management":
                                $bg_color = "#32CD32"; // Lime Green
                                break;
                            case "BS Entrepreneurship":
                                $bg_color = "#FFA07A"; // Light Salmon
                                break;
                            case "BS Secondary Education":
                                $bg_color = "#8A2BE2"; // Blue Violet
                                break;
                            case "BS Early Childhood Education":
                                $bg_color = "#FF69B4"; // Hot Pink
                                break;
                            case "BS Office Administration":
                                $bg_color = "#FF4500"; // Orange Red
                                break;
                            case "AB Journalism":
                                $bg_color = "#FFD700"; // Gold
                                break;
                            case "BS Psychology":
                                $bg_color = "#20B2AA"; // Light Sea Green
                                break;
                            case "BS Information Technology":
                                $bg_color = "#4a4a4a"; // Light Gray
                                break;
                            case "BS Computer Science":
                                $bg_color = "#2F4F4F"; // Dark Slate Gray
                                break;
                            default:
                                $bg_color = "white";
                                break;
                        }
                        ?>
                        <span class="badge rounded-3 fw-semibold" style="background: <?php echo $bg_color; ?>"><?php echo $program; ?></span>
                    </div>
                </td>
                <td class="border-bottom-0">
                    <h6 class="fw-semibold mb-0 fs-4"><?php echo $row["student_number"]; ?></h6>
                </td>
                <td class="border-bottom-0">
                    <p class="mb-0 fw-normal"><?php echo $row["email"]; ?></p>
                </td>
                <td class="border-bottom-0">
                    <p class="mb-0 fw-normal"><?php echo $row["year_graduated"]; ?></p>
                </td>
                <td class="border-bottom-0">
                <div class="d-flex align-items-center gap-2">
                <?php
$status = $row["status"];
$bg_color = "";
$status_text = "";

switch ($status) {
  case "0":
      $bg_color = "yellow";
      $status_text = "PENDING";
      break;
  case "1":
      $bg_color = "green";
      $status_text = "APPROVED";
      break;
  case "2":
    $bg_color = "red";
    $status_text = "DECLINED";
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
        <?php endwhile; ?>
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
                                  <button class="btn btn-secondary" onclick="printAlumniDetails()">Print Alumni Report</button>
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
        <h3>Total Alumni Counts</h3>
        <ul>
            <li>Pending Requests: <?php echo htmlspecialchars($status_counts['status_0']); ?></li>
            <li>Approved Alumni: <?php echo htmlspecialchars($status_counts['status_1']); ?></li>
            <li>Declined Alumni: <?php echo htmlspecialchars($status_counts['status_2']); ?></li>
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
    printWindow.document.write('<html><head><title>Alumni Report</title>');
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

    printWindow.document.title = 'Alumni Report';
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