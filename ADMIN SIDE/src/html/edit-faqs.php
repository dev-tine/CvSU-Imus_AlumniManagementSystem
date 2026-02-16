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

$success = false;
$error = "";

// Handle form submission to update FAQ
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST["update"])) {
    $id = intval($_POST["id"]);
    $new_question = $conn->real_escape_string($_POST["question"]);
    $new_answer = $conn->real_escape_string($_POST["answer"]);

    $update_sql = "UPDATE faqs SET question='$new_question', answer='$new_answer' WHERE id=$id";

    if ($conn->query($update_sql) === TRUE) {
        $success = true;
    } else {
        $error = "Error updating record: " . $conn->error;
    }
}

// Handle form submission to add a new FAQ
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST["add"])) {
    $new_question = $conn->real_escape_string($_POST["new_question"]);
    $new_answer = $conn->real_escape_string($_POST["new_answer"]);

    $add_sql = "INSERT INTO faqs (question, answer) VALUES ('$new_question', '$new_answer')";

    if ($conn->query($add_sql) === TRUE) {
        $success = true;
    } else {
        $error = "Error adding record: " . $conn->error;
    }
}

// Handle form submission to delete an FAQ
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST["delete"])) {
    $id = intval($_POST["id"]);

    $delete_sql = "DELETE FROM faqs WHERE id=$id";

    if ($conn->query($delete_sql) === TRUE) {
        $success = true;
    } else {
        $error = "Error deleting record: " . $conn->error;
    }
}

// Fetch all FAQs
$faqs = [];
$sql = "SELECT id, question, answer FROM faqs";
$result = $conn->query($sql);

if ($result->num_rows > 0) {
    while($row = $result->fetch_assoc()) {
        $faqs[] = $row;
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
  <style>
        .success-message {
            display: none;
            background-color: #d4edda;
            color: #155724;
            padding: 15px;
            margin-bottom: 20px;
            border: 1px solid #c3e6cb;
            border-radius: 4px;
        }
        .error-message {
            display: none;
            background-color: #f8d7da;
            color: #721c24;
            padding: 15px;
            margin-bottom: 20px;
            border: 1px solid #f5c6cb;
            border-radius: 4px;
        }
    </style>
        <script>
        function confirmDelete() {
            return confirm("Are you sure you want to delete?");
        }
    </script>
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
  <a class="sidebar-link has-arrow active" href="#alumniSubmenu2" data-bs-toggle="collapse" aria-expanded="false">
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
      <a href="./edit-faqs.php" class="sidebar-link active">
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
                <p style="margin-top:15px; font-weight: 600; margin-left: -10px;">UPDATE PAGE</p>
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
      <!--  Header End -->
      <div class="container-fluid" >
        <div class="container-fluid col-lg-10" style="margin-top:20px">
        <div class="card" style="box-shadow: 0 0 7px rgba(0, 0, 0, 0.1); border-radius: 10px; padding: 20px; border: 1px solid #c9c7c7">
    <div class="card-body">
        <h5 class="card-title fw-semibold mb-4">UPDATE FAQS</h5>
        <div class="card">
            <div class="card-body">
                <?php if ($success): ?>
                    <div class="success-message" id="success-message">Action completed successfully!</div>
                <?php endif; ?>
                <?php if ($error): ?>
                    <div class="error-message" id="error-message"><?php echo $error; ?></div>
                <?php endif; ?>

                <?php foreach ($faqs as $faq): ?>
                    <form role="form" action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]); ?>" method="post" enctype="multipart/form-data" class="f1">
                        <input type="hidden" name="id" value="<?php echo $faq['id']; ?>">
                        <div class="col-md-12">
                            <div class="form-group" style="margin-bottom: 20px">
                                <label class="sr-only" for="question">Question</label>
                                <textarea class="form-control" id="question" name="question" rows="4" placeholder="<?php echo htmlspecialchars($faq['question']); ?>"><?php echo htmlspecialchars($faq['question']); ?></textarea>
                            </div>
                            <div class="form-group" style="margin-bottom: 20px">
                                <label class="sr-only" for="answer">Answer</label>
                                <textarea class="form-control" id="answer" name="answer" rows="6" placeholder="<?php echo htmlspecialchars($faq['answer']); ?>"><?php echo htmlspecialchars($faq['answer']); ?></textarea>
                            </div>
                        </div>
                        <button type="submit" name="update" value="update" class="btn btn-primary btn-submit">Update</button>
                        <button type="submit" name="delete" value="delete" class="btn btn-danger btn-submit" onclick="return confirmDelete();">Delete</button>
                    </form>
                    <hr>
                <?php endforeach; ?>

                <h5 class="card-title fw-semibold mb-4">ADD NEW FAQ</h5>
                <form role="form" action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]); ?>" method="post" enctype="multipart/form-data" class="f1">
                    <div class="col-md-12">
                        <div class="form-group" style="margin-bottom: 20px">
                            <label class="sr-only" for="new_question">Question</label>
                            <textarea class="form-control" id="new_question" name="new_question" rows="4" placeholder="Enter new question..."></textarea>
                        </div>
                        <div class="form-group" style="margin-bottom: 20px">
                            <label class="sr-only" for="new_answer">Answer</label>
                            <textarea class="form-control" id="new_answer" name="new_answer" rows="6" placeholder="Enter new answer..."></textarea>
                        </div>
                    </div>
                    <button type="submit" name="add" value="add" class="btn btn-primary btn-submit">Add</button>
                </form>
            </div>
        </div>
    </div>
</div>


<script>
    window.onload = function() {
        <?php if ($success): ?>
            document.getElementById("success-message").style.display = "block";
        <?php endif; ?>
        <?php if ($error): ?>
            document.getElementById("error-message").style.display = "block";
        <?php endif; ?>
    }
</script>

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