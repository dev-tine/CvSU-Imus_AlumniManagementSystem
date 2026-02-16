<!doctype html>
<html lang="en">

<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>CvSU Imus Alumni - Admin</title>
  <link rel="shortcut icon" type="image/png" href="../assets/images/custom/cvsu.png" />
  <link rel="stylesheet" href="../assets/css/styles.min.css" />
  <link rel="stylesheet" href="../assets/css/custom.css" />
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.3/css/all.min.css">
  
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
    .inbox-table tbody tr.read {
      background-color: #f1f1f1;
    }
    .inbox-table tbody tr.unread {
      background-color: #ffffff;
      font-weight: bold;
    }
    .inbox-table tbody tr:hover {
      background-color: #e9ecef;
    }

  </style>
<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.5.1/jquery.min.js"></script>
<script src="https://maxcdn.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>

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
$sql = "SELECT * FROM messages";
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
$sql_paginated = "SELECT * FROM messages LIMIT $start_index, $results_per_page";
$result_paginated = $conn->query($sql_paginated);

// Handle form submission for updating data
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST["update_messages"])) {
    $id = $_POST["id"];
    $first_name = $_POST["first_name"];
    $last_name = $_POST["last_name"];
    $email = $_POST["email"];
    $phone_number = $_POST["phone_number"];
    $address = $_POST["address"];
    $message = $_POST["message"];

    $sql_update = "UPDATE messages SET first_name='$first_name', last_name='$last_name', email='$email', phone_number='$phone_number', address='$address' , message='$message'  WHERE id=$id";

    if ($conn->query($sql_update) === TRUE) {
        echo "Record updated successfully";
    } else {
        echo "Error updating record: " . $conn->error;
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
              <a class="sidebar-link" href="./reports-event.php" aria-expanded="false">
                <span>
                  <i class="ti ti-report"></i>
                </span>
                <span class="hide-menu">Event Reports</span>
              </a>
            </li>
            <li class="sidebar-item">
              <a class="sidebar-link active" href="./comm-analytics.php" aria-expanded="false">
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
                <p style="margin-top:15px; font-weight: 600; margin-left: -10px">INBOX</p>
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
    <div class="card w-100" >
        <div class="card-body p-0" >
          <div class="table-responsive">
          <table class="table text-nowrap mb-0 align-middle inbox-table">
  <thead class="text-dark fs-4">
    <tr>
      <th>Name</th>
      <th>Contact</th>
      <th>Address</th>
      <th>Date</th>
      <th>Action</th>
    </tr>
  </thead>
  <tbody>
    <?php while ($row = $result_paginated->fetch_assoc()): ?>
      <tr class="<?php echo $row['is_read'] ? 'read' : 'unread'; ?>">
        <td><?php echo $row["first_name"] . ' ' . $row["last_name"]; ?></td>
        <td><?php echo $row["email"] . '<br>' . $row['phone_number']; ?></td>
        <td><?php echo $row["address"]; ?></td>
        <td><span style="background-color: #346beb; color: white; padding: 5px; font-size: 11px; border-radius: 20px"><?php echo $row["created_at"]; ?></span></td>
        <td>
          <button class="btn btn-primary view-details" 
                  data-id="<?php echo $row['id']; ?>" 
                  data-first_name="<?php echo $row['first_name']; ?>" 
                  data-last_name="<?php echo $row['last_name']; ?>" 
                  data-email="<?php echo $row['email']; ?>" 
                  data-phone_number="<?php echo $row['phone_number']; ?>" 
                  data-address="<?php echo $row['address']; ?>" 
                  data-message="<?php echo $row['message']; ?>" 
                  data-toggle="modal" 
                  data-target="#detailsModal">
            <i class="far <?php echo $row['is_read'] ? 'fa-envelope-open' : 'fa-envelope'; ?>"></i>
          </button>
          <?php if (!$row['is_read']): ?>
            <button class="btn btn-success mark-as-read" 
                    data-id="<?php echo $row['id']; ?>">
              <i class="far fa-check-circle"></i>
            </button>
          <?php endif; ?>
        </td>
      </tr>
    <?php endwhile; ?>
  </tbody>
</table>
              </div>
              
<!-- Details Modal -->
<div class="modal fade" id="detailsModal" tabindex="-1" role="dialog" aria-labelledby="detailsModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content" style="padding: 20px; font-size: 15px">
            <div class="modal-header">
                <h4 class="modal-title" id="detailsModalLabel">Message Details</h4>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close" style="background-color: white; border:none;">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <p><strong>Message:</strong> <span id="modal_message"></span></p>
                
                
                <!-- Reply Form -->
                <form id="replyForm">
                    <div class="form-group">
                        <label for="replyMessage">Your Reply:</label>
                        <textarea class="form-control" id="replyMessage" name="replyMessage" rows="4" required></textarea>
                    </div>
                    <input type="hidden" id="replyEmail" name="replyEmail">
                    <button type="submit" class="btn btn-primary mt-3">Send Reply</button>
                </form>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
            </div>
        </div>
    </div>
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

  <script>
$(document).ready(function(){
    $('.view-details').on('click', function(){
        var message = $(this).data('message');
        var email = $(this).data('email'); // Capture email from data attribute

        // Populate the modal fields with the data
        $('#modal_message').text(message);

        // Set the reply email
        $('#replyEmail').val(email);
    });

    // Handle reply form submission
    $('#replyForm').on('submit', function(e) {
        e.preventDefault();

        $.ajax({
            url: 'send_reply.php',
            type: 'POST',
            data: $(this).serialize(),
            success: function(response) {
                alert(response);
                $('#detailsModal').modal('hide');
            },
            error: function(xhr, status, error) {
                alert('An error occurred: ' + error);
            }
        });
    });
});

</script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.5.1/jquery.min.js"></script>
  <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.bundle.min.js"></script>

  <script>
  $(document).ready(function() {
    // Mark message as read when "Mark as Read" button is clicked
    $('.mark-as-read').on('click', function() {
      var messageId = $(this).data('id');
      var row = $(this).closest('tr');

      $.ajax({
        url: 'markAsRead.php',
        method: 'POST',
        data: { id: messageId },
        success: function(response) {
          console.log('Message marked as read');
          row.removeClass('unread').addClass('read');
          row.find('.mark-as-read').remove(); // Remove "Mark as Read" button
          row.find('.view-details i').removeClass('fa-envelope').addClass('fa-envelope-open'); // Change the icon of "View" button
        },
        error: function(xhr, status, error) {
          console.error('Error marking message as read');
        }
      });
    });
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