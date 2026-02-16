<?php
session_start();

// Check if the user is logged in
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php"); // Redirect to login page if not logged in
    exit();
}

// Establish database connection
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "alumni_management";

$conn = new mysqli($servername, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Fetch user data from users table
$user_id = $_SESSION['user_id'];
$stmt_user = $conn->prepare("SELECT * FROM users WHERE id=?");
$stmt_user->bind_param("i", $user_id);
$stmt_user->execute();
$result_user = $stmt_user->get_result();

if ($result_user->num_rows > 0) {
    $user = $result_user->fetch_assoc();

    // Fetch alumni directory data excluding the current user
    $sql_alumni = "SELECT id, first_name, last_name, profile_picture, program, email, phone_number, year_graduated 
                   FROM users 
                   WHERE status = 1 AND id != ?";
    $stmt_alumni = $conn->prepare($sql_alumni);
    $stmt_alumni->bind_param("i", $user_id);
    $stmt_alumni->execute();
    $result_alumni = $stmt_alumni->get_result();

    $alumni_directory = [];
    while ($row = $result_alumni->fetch_assoc()) {
        $alumni_directory[] = $row;
    }

} else {
    // Handle case where user is not found
    echo "User not found.";
    exit();
}

$stmt_user->close();
$stmt_alumni->close();
$conn->close();
?>



<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <title>CvSU Imus Alumni</title>
    <link rel="shortcut icon" type="image/png" href="img/cvsu.png" />
    <meta content="width=device-width, initial-scale=1.0" name="viewport">
    <meta content="" name="keywords">
    <meta content="" name="description">

    <!-- Favicon -->
    <link href="img/favicon.ico" rel="icon">

    <!-- Google Web Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Jost:wght@500;600;700&family=Open+Sans:wght@400;500&display=swap" rel="stylesheet"> 
    <link href="https://fonts.googleapis.com/css2?family=Dancing+Script:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Poppins:400,100,300,500"> 

    <!-- Icon Font Stylesheet -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.10.0/css/all.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.4.1/font/bootstrap-icons.css" rel="stylesheet">

    <!-- Libraries Stylesheet -->
    <link href="lib/animate/animate.min.css" rel="stylesheet">
    <link href="lib/owlcarousel/assets/owl.carousel.min.css" rel="stylesheet">
    <link href="lib/lightbox/css/lightbox.min.css" rel="stylesheet">

    <!-- Customized Bootstrap Stylesheet -->
    <link href="css/bootstrap.min.css" rel="stylesheet">

    <!-- Template Stylesheet -->
    <link href="css/style.css" rel="stylesheet">

    <style>
        .profile-pic {
    width: 50px;
    height: 50px;
    border-radius: 50%;
    object-fit: cover;
}

.view-btn {
    padding: 8px 12px;
    color: #fff;
    background-color: #007bff;
    border: none;
    border-radius: 4px;
    cursor: pointer;
}

.view-btn:hover {
    background-color: #0056b3;
}
.scrollable-table {
    max-height: 550px;
    overflow-y: auto;
    border: 1px solid #dee2e6; /* Bootstrap-like border */
    border-radius: 10px; /* Rounded corners */
    scrollbar-width: thin; /* For Firefox */
    scrollbar-color: #6c757d #f8f9fa; /* For Firefox */

}

.scrollable-table::-webkit-scrollbar {
    width: 8px; /* Width of the scrollbar */
}

.scrollable-table::-webkit-scrollbar-track {
    background: #f8f9fa; /* Color of the track */
}

.scrollable-table::-webkit-scrollbar-thumb {
    background-color: #6c757d; /* Color of the thumb */
    border-radius: 10px; /* Rounded corners of the thumb */
}

.scrollable-table::-webkit-scrollbar-thumb:hover {
    background-color: #5a6268; /* Darker shade on hover */
}

    </style>
</head>

<body style="background-color: #F6F6F6;">

<style>
    .dropdown:hover .dropdown-menu {
        display: block;
        margin-top: 0;
        border: none;
        background-color: #529f56;
    }
    .dropdown-item:hover {
        background-color: green;
    }
</style>
<!-- Navbar Start -->
<nav class="navbar navbar-expand-lg sticky-top p-0">
    <a href="logged-index.php" class="navbar-brand d-flex align-items-center px-2 px-lg-5">
        <img src="img/logo1.png" alt="cvsu-logo" style="max-width:350px; width: 100%; height: auto;" />
    </a>
    <button type="button" class="navbar-toggler me-4" data-bs-toggle="collapse" data-bs-target="#navbarCollapse" style="color: white;">
        <span class="navbar-toggler-icon"><i class="fa fa-bars" style="margin-top: 5px;"></i></span>
    </button>
    <div class="collapse navbar-collapse" id="navbarCollapse">
        <div class="navbar-nav ms-auto p-4 p-lg-0">
            <a href="logged-index.php" class="nav-item nav-link">Home</a>
            <a href="logged-aboutus.php" class="nav-item nav-link">About</a>
            <a href="community.php" class="nav-item nav-link active">Community</a>
            <a href="logged-news-event.php" class="nav-item nav-link">News & Events</a>
            <a href="logged-contactus.php" class="nav-item nav-link">Contact Us</a>
        </div>
        <div class="dropdown">
            <button class="btn btn-primary px-lg-4 rounded-0" id="profileDropdown" data-bs-toggle="dropdown" aria-expanded="false">
            <?php
                $profile_picture_path = 'img/user.png';
                if (!empty($user['profile_picture'])) {
                    $profile_picture_path = htmlspecialchars($user['profile_picture']);
                }
            ?>
                <img src="<?php echo $profile_picture_path; ?>" class="card-img-top rounded-circle mx-auto mt-1" style="width: 60px; height: 60px; border: 2px solid #08582F; object-fit: cover;">
            </button>
            <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="profileDropdown">
                <li><a class="dropdown-item" href="profile.php" style="text-decoration: none; color: white;">My Profile</a></li>
                <li><a class="dropdown-item" href="#" data-bs-toggle="modal" data-bs-target="#logoutModal" style="text-decoration: none; color: white;">Logout</a></li>
            </ul>
        </div>
    </div>
</nav>
<!-- Navbar End -->

<!-- Logout Modal Start -->
<div class="modal fade" id="logoutModal" tabindex="-1" aria-labelledby="logoutModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="logoutModalLabel">Confirm Logout</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
        Are you sure you want to logout?
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
        <a href="index.php" class="btn btn-primary">Logout</a>
      </div>
    </div>
  </div>
</div>
<!-- Logout Modal End -->

    <div class="container mt-5 first" data-wow-delay="0.1s">
        <div class="row">
            <div class="col-md-3" >
                <div class="card profile-card text-center" style="display: flex;padding: 10px; border-radius: 20px; box-shadow: 0 0 7px rgba(0, 0, 0, 0.1); border: none;">
                    <div class="profile-img" style="display: flex;align-items: center;justify-content: center;">
                    <?php
        // Set default profile picture path
        $profile_picture_path = 'img/user.png'; // Default profile picture path
        if (!empty($user['profile_picture'])) {
            $profile_picture_path = htmlspecialchars($user['profile_picture']);
        }
        ?>
                        <img src="<?php echo $profile_picture_path; ?>" class="card-img-top rounded-circle mx-auto mt-1" style="width: 90px; height: 90px; border: 5px solid #08582F; object-fit: cover;">
                    </div>
                    <div class="card-body" style="padding: 0; margin-top: 10px;">
                        <h5 class="card-title" style="margin: 0;"><?php
// Concatenate first_name, middle_name initial, and last_name
$full_name = htmlspecialchars($user['first_name'] . ' ' . substr($user['middle_name'], 0, 1) . '. ' . $user['last_name']);
echo $full_name;
?>
</h5>
                        <p class="card-text" style="margin: 0; "><?php echo htmlspecialchars($user['program']); ?></p>
                        <p class="card-text" style="font-size: 14px;">Class of <?php echo htmlspecialchars($user['year_graduated']); ?></p>
                        <p class="card-text mb-1" style="background-color: #F6F6F6; color: black; font-size: 13px; padding: 5px; border-radius: 10px;"><i class="fa fa-map-pin me-1"></i><?php echo htmlspecialchars($user['address']); ?></p>
                    </div>
                </div>
                <div class="list-group mt-5">
                    <a href="community.php" class="list-group-item list-group-item-action" style="background-color: #F6F6F6; border: none; margin-bottom: 15px; padding: 15px; border-radius: 20px; font-weight: 500;">
                        <i class="fa fa-home me-3" style="margin-left: 10px; font-size: 18px;"></i> Community
                    </a>
                    <a href="alumni-directory.php" class="list-group-item list-group-item-action" style="box-shadow: 0 0 7px rgba(0, 0, 0, 0.1); border: none; margin-bottom: 15px; padding: 15px; border-radius: 20px; font-weight: 500;">
                        <i class="fa fa-users me-3" style="margin-left: 10px; font-size: 18px;"></i> Alumni Directory
                    </a>
                    <a href="careers.php" class="list-group-item list-group-item-action" style="background-color: #F6F6F6; border: none; margin-bottom: 15px; padding: 15px; border-radius: 20px; font-weight: 500;">
                        <i class="fa fa-network-wired me-3" style="margin-left: 10px; font-size: 18px;"></i> Careers & Networking
                    </a>
                    <a href="featured.php" class="list-group-item list-group-item-action" style="background-color: #F6F6F6; border: none; margin-bottom: 15px; padding: 15px; border-radius: 20px; font-weight: 500;">
                        <i class="fa fa-graduation-cap me-3" style="margin-left: 10px; font-size: 18px;"></i> Featured Alumni
                    </a>
                </div>
            </div>

                  <!-- INSERT BODY HERE !!!!!!! -->
    <div class="col-md-9 mx-auto" style="padding: 30px; border-radius: 20px; box-shadow: 0 0 7px rgba(0, 0, 0, 0.1); border: none; background-color: white;">
        <h2 class="mb-4">Alumni Directory</h2>
        <div class="row mb-3">
    <div class="col">
        <input type="text" id="searchInputName" name="search_name" class="form-control" placeholder="Search by Name">
    </div>
    <div class="col">
        <input type="text" id="searchInputProgram" name="search_program" class="form-control" placeholder="Search by Program">
    </div>
    <div class="col">
        <input type="text" id="searchInputEmail" name="search_email" class="form-control" placeholder="Search by Email">
    </div>
</div>
<div class="scrollable-table">
                    <table class="table text-nowrap">
                        <thead>
                            <tr>
                                <th></th>
                                <th>Name</th>
                                <th>Program</th>
                                <th>Contact</th>
                                <th>Information</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($alumni_directory as $alumni) : ?>
                                <tr>
                                    <td>
                                        <?php if (!empty($alumni['profile_picture'])) : ?>
                                            <img src="../uploads/<?php echo $alumni['profile_picture']; ?>" class="profile-pic">
                                        <?php else : ?>
                                            <img src="img/user.png" class="profile-pic">
                                        <?php endif; ?>
                                    </td>
                                    <td>
                                        <h6 class="fw-semibold"><?php echo $alumni['first_name'] . ' ' . $alumni['last_name']; ?></h6>
                                        <span>Class of <?php echo $alumni['year_graduated']; ?></span>
                                    </td>
                                    <td><?php echo $alumni['program']; ?></td>
                                    <td><?php echo $alumni['email']; ?><br>
                                        <span><?php echo $alumni['phone_number']; ?></span>
                                    </td>
                                    <td>
                                        <a href="alumni-profile.php?id=<?php echo $alumni['id']; ?>" class="view-btn btn btn-primary" style="background-color: green">View</a>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>

        </div>
    </div>
    <!-- END BODY !!!!!!! -->

        </div>
    </div>
    <br>
    <br>

    <script>
    // Function to handle input change for all search inputs
    function handleSearch() {
        var filterProgram = document.getElementById('searchInputProgram').value.toUpperCase();
        var filterName = document.getElementById('searchInputName').value.toUpperCase();
        var filterEmail = document.getElementById('searchInputEmail').value.toUpperCase();
        var rows = document.querySelector("table tbody").rows;

        for (var i = 0; i < rows.length; i++) {
            var programCol = rows[i].cells[2].textContent.toUpperCase();
            var nameCol = rows[i].cells[1].textContent.toUpperCase();
            var emailCol = rows[i].cells[3].textContent.toUpperCase();

            var programMatch = programCol.indexOf(filterProgram) > -1;
            var nameMatch = nameCol.indexOf(filterName) > -1;
            var emailMatch = emailCol.indexOf(filterEmail) > -1;

            if (programMatch && nameMatch && emailMatch) {
                rows[i].style.display = "";
            } else {
                rows[i].style.display = "none";
            }
        }
    }

    // Attach event listeners to all search inputs
    document.getElementById('searchInputProgram').addEventListener('input', handleSearch);
    document.getElementById('searchInputName').addEventListener('input', handleSearch);
    document.getElementById('searchInputEmail').addEventListener('input', handleSearch);
</script>



    <!-- JavaScript Libraries -->
    <script src="https://code.jquery.com/jquery-3.4.1.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="lib/wow/wow.min.js"></script>
    <script src="lib/easing/easing.min.js"></script>
    <script src="lib/waypoints/waypoints.min.js"></script>
    <script src="lib/owlcarousel/owl.carousel.min.js"></script>
    <script src="lib/counterup/counterup.min.js"></script>
    <script src="lib/parallax/parallax.min.js"></script>
    <script src="lib/isotope/isotope.pkgd.min.js"></script>
    <script src="lib/lightbox/js/lightbox.min.js"></script>

    <!-- Template Javascript -->
    <script src="js/main.js"></script>
</body>

</html>