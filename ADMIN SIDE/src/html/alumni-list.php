<!doctype html>
<html lang="en">

<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>CvSU Imus Alumni - Admin</title>
  <link rel="shortcut icon" type="image/png" href="../assets/images/custom/cvsu.png" />
  <link rel="stylesheet" href="../assets/css/styles.min.css" />
  <link rel="stylesheet" href="../assets/css/custom.css" />
  <style>
    thead {
      text-align: center;
      background-color: #f6f6f6;
    }

    tr td {
      text-align: center;
    }

    tr {
      border-bottom: 1px solid #c9c7c7;
    }

    .search-container {
      display: flex;
      gap: 10px;
      align-items: center;
    }

    .search-bar {
      flex: 1;
    }

    .search-bar input {
      width: 100%;
    }
/* Print Styles */
@media print {
      .no-print {
        display: none;
      }
      table {
        width: 100%;
        border-collapse: collapse;
      }
      th, td {
        border: 1px solid #ddd;
        padding: 8px;
      }
      th {
        background-color: #f2f2f2;
      }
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

// Get sort and filter parameters
$sort_column = isset($_GET['sort_column']) ? $_GET['sort_column'] : 'id';
$sort_order = isset($_GET['sort_order']) ? $_GET['sort_order'] : 'ASC';
$filter_course = isset($_GET['filter_course']) ? $_GET['filter_course'] : '';
$search_name = isset($_GET['search_name']) ? $_GET['search_name'] : '';
$search_year = isset($_GET['search_year']) ? $_GET['search_year'] : '';

// Base SQL query
$sql = "SELECT * FROM users WHERE status=1";

// Apply course filter
if ($filter_course != '') {
    $sql .= " AND program = '$filter_course'";
}

// Apply search filters
if ($search_name != '') {
    $sql .= " AND (first_name LIKE '%$search_name%' OR last_name LIKE '%$search_name%')";
}

if ($search_year != '') {
    $sql .= " AND year_graduated = '$search_year'";
}

// Pagination
$results_per_page = 10;
$result = $conn->query($sql);
$total_rows = $result->num_rows;
$total_pages = ceil($total_rows / $results_per_page);

if (!isset($_GET['page']) || !is_numeric($_GET['page']) || $_GET['page'] < 1 || $_GET['page'] > $total_pages) {
    $page = 1;
} else {
    $page = $_GET['page'];
}

$start_index = ($page - 1) * $results_per_page;

// Apply sorting and pagination
$sql .= " ORDER BY $sort_column $sort_order LIMIT $start_index, $results_per_page";
$result_paginated = $conn->query($sql);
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
                <p style="margin-top:15px; font-weight: 600; margin-left: -10px">ALUMNI MANAGEMENT</p>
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
          <div class="row">
            <div class="col-lg-12 d-flex align-items-stretch">
              <div class="card w-100" style="box-shadow: 0 0 7px rgba(0, 0, 0, 0.1); border-radius: 10px;padding: 20px; border:1px solid #c9c7c7;">
                <div class="card-body p-4">
                  <div class="col-md-12" style="display: flex; justify-content: space-between; align-items: center;">
                    <h5 class="card-title fw-semibold mb-4" style=" margin-top:20px">ALUMNI DIRECTORY</h5>
                    <button type="button" class="btn btn-outline-success m-1" style="width: 200px" onclick="window.location.href='add-alumni.php'">+ &nbsp;&nbsp;Add Alumni</button>
                  </div>
                  <hr>
                  <div class="search-container mb-3">
                    <div class="search-bar">
                      <label for="searchName" class="form-label">Search by Name</label>
                      <input id="searchName" type="text" class="form-control" placeholder="Search by Name" oninput="debounceSearchByName()">
                    </div>
                    <div class="search-bar">
                      <label for="searchYear" class="form-label">Search by Year</label>
                      <input id="searchYear" type="number" class="form-control" placeholder="Search by Year" oninput="debounceSearchByYear()">
                    </div>
                  </div>
                  <div class="table-responsive">
                    <div class="mb-3">
                      <label for="filterCourse" class="form-label">Filter by Course</label>
                      <select id="filterCourse" class="form-select" onchange="filterByCourse()">
                        <option value="">All Courses</option>
                        <option value="BS Business Management" <?php if ($filter_course == 'BS Business Management') echo 'selected'; ?>>BS Business Management</option>
                        <option value="BS Hospitality Management" <?php if ($filter_course == 'BS Hospitality Management') echo 'selected'; ?>>BS Hospitality Management</option>
                        <option value="BS Entrepreneurship" <?php if ($filter_course == 'BS Entrepreneurship') echo 'selected'; ?>>BS Entrepreneurship</option>
                        <option value="BS Secondary Education" <?php if ($filter_course == 'BS Secondary Education') echo 'selected'; ?>>BS Secondary Education</option>
                        <option value="BS Early Childhood Education" <?php if ($filter_course == 'BS Early Childhood Education') echo 'selected'; ?>>BS Early Childhood Education</option>
                        <option value="BS Office Administration" <?php if ($filter_course == 'BS Office Administration') echo 'selected'; ?>>BS Office Administration</option>
                        <option value="AB Journalism" <?php if ($filter_course == 'AB Journalism') echo 'selected'; ?>>AB Journalism</option>
                        <option value="BS Psychology" <?php if ($filter_course == 'BS Psychology') echo 'selected'; ?>>BS Psychology</option>
                        <option value="BS Information Technology" <?php if ($filter_course == 'BS Information Technology') echo 'selected'; ?>>BS Information Technology</option>
                        <option value="BS Computer Science" <?php if ($filter_course == 'BS Computer Science') echo 'selected'; ?>>BS Computer Science</option>
                      </select>
                    </div>

                    <table class="table text-nowrap mb-0 align-middle mt-3" style="border: 1px solid #c9c7c7">
                      <thead class="text-dark fs-4">
                        <tr>
                          <th class="border-bottom-0"><a href="?sort_column=id&sort_order=<?php echo $sort_order == 'ASC' ? 'DESC' : 'ASC'; ?>&filter_course=<?php echo $filter_course; ?>">Alumni ID</a></th>
                          <th class="border-bottom-0"><a href="?sort_column=first_name&sort_order=<?php echo $sort_order == 'ASC' ? 'DESC' : 'ASC'; ?>&filter_course=<?php echo $filter_course; ?>">First Name</a></th>
                          <th class="border-bottom-0"><a href="?sort_column=last_name&sort_order=<?php echo $sort_order == 'ASC' ? 'DESC' : 'ASC'; ?>&filter_course=<?php echo $filter_course; ?>">Last Name</a></th>
                          <th class="border-bottom-0"><a href="?sort_column=program&sort_order=<?php echo $sort_order == 'ASC' ? 'DESC' : 'ASC'; ?>&filter_course=<?php echo $filter_course; ?>">Program</a></th>
                          <th class="border-bottom-0"><a href="?sort_column=student_number&sort_order=<?php echo $sort_order == 'ASC' ? 'DESC' : 'ASC'; ?>&filter_course=<?php echo $filter_course; ?>">Student Number</a></th>
                          <th class="border-bottom-0"><a href="?sort_column=email&sort_order=<?php echo $sort_order == 'ASC' ? 'DESC' : 'ASC'; ?>&filter_course=<?php echo $filter_course; ?>">Email Address</a></th>
                          <th class="border-bottom-0"><a href="?sort_column=year_graduated&sort_order=<?php echo $sort_order == 'ASC' ? 'DESC' : 'ASC'; ?>&filter_course=<?php echo $filter_course; ?>">Year Graduated</a></th>
                          <th class="border-bottom-0">Information</th>
                        </tr>
                      </thead>
                      <tbody>
                        <?php while ($row = $result_paginated->fetch_assoc()): ?>
                        <tr>
                          <td class="border-bottom-0"><h6 class="fw-semibold mb-0"><?php echo $row["id"]; ?></h6></td>
                          <td class="border-bottom-0"><p class="mb-0 fw-normal"><?php echo $row["first_name"]; ?></p></td>
                          <td class="border-bottom-0"><p class="mb-0 fw-normal"><?php echo $row["last_name"]; ?></p></td>
                          <td class="border-bottom-0">
                            <div class="d-flex align-items-center gap-2">
                              <?php
                                $program = $row["program"];
                                $bg_color = "";
                                switch ($program) {
                                  case "BS Business Management": $bg_color = "#800000"; break;
                                  case "BS Hospitality Management": $bg_color = "#000080"; break;
                                  case "BS Entrepreneurship": $bg_color = "#00FF00"; break;
                                  case "BS Secondary Education": $bg_color = "#D4AF37"; break;
                                  case "BS Early Childhood Education": $bg_color = "#D4AF37"; break;
                                  case "BS Office Administration": $bg_color = "#FFA500"; break;
                                  case "AB Journalism": $bg_color = "#808080"; break;
                                  case "BS Psychology": $bg_color = "#FF0000"; break;
                                  case "BS Information Technology": $bg_color = "#000000"; break;
                                  case "BS Computer Science": $bg_color = "#4576ff"; break;
                                }
                              ?>
                              <span class="badge" style="background-color: <?php echo $bg_color; ?>;"><?php echo $row["program"]; ?></span>
                            </div>
                          </td>
                          <td class="border-bottom-0"><p class="mb-0 fw-normal"><?php echo $row["student_number"]; ?></p></td>
                          <td class="border-bottom-0"><p class="mb-0 fw-normal"><?php echo $row["email"]; ?></p></td>
                          <td class="border-bottom-0"><p class="mb-0 fw-normal"><?php echo $row["year_graduated"]; ?></p></td>
                          <td class="border-bottom-0"><button type="button" class="btn btn-outline-info m-1" onclick="window.location.href='alumni-profile.php?id=<?php echo $row['id']; ?>'">View</button></td>
                        </tr>
                        <?php endwhile; ?>
                      </tbody>
                    </table>
                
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

 <script>
    function filterByCourse() {
      const filterCourse = document.getElementById('filterCourse').value;
      window.location.href = `?filter_course=${filterCourse}&search_name=<?php echo htmlspecialchars($search_name); ?>&search_year=<?php echo htmlspecialchars($search_year); ?>`;
    }

    function debounceSearchByName() {
      clearTimeout(window.debounceTimeout);
      window.debounceTimeout = setTimeout(() => {
        const searchName = document.getElementById('searchName').value;
        window.location.href = `?search_name=${searchName}&filter_course=<?php echo $filter_course; ?>&search_year=<?php echo htmlspecialchars($search_year); ?>`;
      }, 3000); // Adjust delay as needed
    }

    function debounceSearchByYear() {
      clearTimeout(window.debounceTimeout);
      window.debounceTimeout = setTimeout(() => {
        const searchYear = document.getElementById('searchYear').value;
        window.location.href = `?search_year=${searchYear}&filter_course=<?php echo $filter_course; ?>&search_name=<?php echo htmlspecialchars($search_name); ?>`;
      }, 3000); // Adjust delay as needed
    }
  </script>

<div class="button-container mb-5" style="display: flex; gap: 20px; align-items: center; justify-content: center;">
    <button class="btn btn-secondary" onclick="exportToExcel()">Print Alumni List</button>
</div>

<!-- JavaScript -->
<script src="../assets/js/scripts.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/xlsx/0.18.5/xlsx.full.min.js"></script>
<script>
    function exportToExcel() {
        // Create a new workbook
        var wb = XLSX.utils.book_new();

        // Create a new worksheet from the table
        var ws = XLSX.utils.table_to_sheet(document.querySelector('table'));

        // Create a new array to hold the data excluding the last "Information" column
        const newData = [];

        // Get the headers from the original table (excluding the last column)
        const headers = [];
        const headerCells = Array.from(document.querySelectorAll('table thead tr th'));
        
        // Keep all headers except the last one
        headerCells.forEach((cell, index) => {
            if (index < headerCells.length - 1) { // Exclude the last column ("Information")
                headers.push(cell.innerText);
            }
        });
        
        newData.push(headers);

        // Iterate through the original worksheet and exclude the last column
        const rowCount = ws['!ref'].split(':')[1].replace(/[^0-9]/g, '');
        
        for (let i = 1; i < rowCount; i++) { // Start from 1 to skip the header row
            const row = [];
            for (let j = 0; j < headerCells.length - 1; j++) { // Exclude the last column
                const cellAddress = XLSX.utils.encode_cell({ r: i, c: j });
                const cell = ws[cellAddress];
                if (cell) {
                    // If the column is "Student Number", ensure it's a string
                    if (j === 4) { // Assuming "Student Number" is the 5th column (index 4)
                        row.push({ v: cell.v, t: 's' }); // Ensure it's treated as a string
                    } else {
                        row.push(cell.v);
                    }
                } else {
                    row.push(null);
                }
            }
            newData.push(row);
        }

        // Create a new worksheet from the new data array
        const newWs = XLSX.utils.aoa_to_sheet(newData);

        // Apply bold styling to the header row in the new worksheet
        for (let col = 0; col < headers.length; col++) {
            const cellAddress = XLSX.utils.encode_cell({ r: 0, c: col });
            newWs[cellAddress].s = { font: { bold: true } }; // Set bold for each header cell
        }

        // Append the new sheet to the workbook
        XLSX.utils.book_append_sheet(wb, newWs, 'Alumni Directory');

        // Export the workbook to file
        XLSX.writeFile(wb, 'Alumni_Directory.xlsx');
    }
</script>

</body>

</html>