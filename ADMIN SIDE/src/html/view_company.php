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

// Get company ID from the URL
$company_id = isset($_GET['id']) ? intval($_GET['id']) : 0;

if ($company_id > 0) {
    // Fetch company details
    $sql = "SELECT * FROM company WHERE id = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $company_id);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows > 0) {
        $company = $result->fetch_assoc();

        // Fetch jobs posted by this company
        $jobs_sql = "SELECT * FROM jobs WHERE companyName = ?";
        $stmt = $conn->prepare($jobs_sql);
        $stmt->bind_param("s", $company['company_name']);
        $stmt->execute();
        $jobs_result = $stmt->get_result();
    } else {
        echo "Company not found.";
        exit;
    }
} else {
    echo "Invalid company ID.";
    exit;
}

$conn->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Company Details</title>
    <link rel="stylesheet" href="path_to_your_stylesheet.css">
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
    <style>
        body {
            background-color: #f0f2f5;
            font-family: Arial, sans-serif;
        }
        .card {
            background-color: #fff;
            border-radius: 10px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
            padding: 20px;
            max-width: 700px;
            margin: 20px auto;
        }
        .company-logo {
            text-align: center;
            margin-bottom: 20px;
        }
        .company-logo img {
            width: 150px;
            height: 150px;
            border-radius: 50%;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
        }
        .job-posting {
            margin-top: 20px;
            padding: 10px;
            border: 1px solid #ccc;
            border-radius: 5px;
        }
        .modal-content {
            padding: 20px;
            font-size: 15px;
        }
    </style>
</head>
<body>
    <div class="card">
        <div class="card-body">
            <a href="company.php" style="color: black; font-weight: 700; font-style: none;">< Back</a>
            <div class="company-logo">
            <?php if (isset($company)) { ?>
    <?php if (!empty($company['company_logo'])) { ?>
        <img src="../<?php echo htmlspecialchars($company['company_logo']); ?>" alt="Company Logo" style="object-fit: cover">
    <?php } else { ?>
        <img src="../../../uploads/user.png" alt="Default Company Logo">
    <?php } ?>
<?php } ?>

            </div>
            <h2><?php echo htmlspecialchars($company['company_name']); ?></h2>
            <p><strong>Email:</strong> <?php echo htmlspecialchars($company['email']); ?></p>
            <p><strong>Phone:</strong> <?php echo htmlspecialchars($company['phone_number']); ?></p>
            <p><strong>Website:</strong> <a href="<?php echo htmlspecialchars($company['website']); ?>" target="_blank"><?php echo htmlspecialchars($company['website']); ?></a></p>
            
            <h3>Posted Jobs</h3>
            <?php if ($jobs_result->num_rows > 0) {
                while ($job = $jobs_result->fetch_assoc()) { ?>
                    <div class="job-posting">
                        <h4><?php echo htmlspecialchars($job['job_name']); ?></h4>
                        <p><strong>Location:</strong> <?php echo htmlspecialchars($job['job_location']); ?></p>
                        <p><strong>Schedule:</strong> <?php echo htmlspecialchars($job['job_schedule']); ?></p>
                        <!-- Button to open the modal -->
                        <button type="button" class="btn btn-info" data-toggle="modal" data-target="#detailsModal" data-id="<?php echo htmlspecialchars($job['id']); ?>" data-name="<?php echo htmlspecialchars($job['job_name']); ?>" data-location="<?php echo htmlspecialchars($job['job_location']); ?>" data-schedule="<?php echo htmlspecialchars($job['job_schedule']); ?>" data-description="<?php echo htmlspecialchars($job['job_description']); ?>" data-responsibilities="<?php echo htmlspecialchars($job['job_responsibilities']); ?>" data-requirements="<?php echo htmlspecialchars($job['job_requirements']); ?>" data-experience="<?php echo htmlspecialchars($job['experience']); ?>" data-submission-date="<?php echo htmlspecialchars($job['submission_date']); ?>" data-deadline="<?php echo htmlspecialchars($job['deadline']); ?>">View Details</button>
                    </div>
                <?php }
            } else {
                echo "<p>No job postings yet.</p>";
            } ?>
        </div>
    </div>

    <!-- Details Modal -->
    <div class="modal fade" id="detailsModal" tabindex="-1" role="dialog" aria-labelledby="detailsModalLabel" aria-hidden="true">
      <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content">
          <div class="modal-header">
            <h4 class="modal-title" id="detailsModalLabel">Job Details</h4>
            <button type="button" class="close" data-dismiss="modal" aria-label="Close" style="background-color: white; border:none;">
              <span aria-hidden="true">&times;</span>
            </button>
          </div>
          <div class="modal-body">
            <p><strong>ID:</strong> <span id="modal_job_id"></span></p>
            <p><strong>Name:</strong> <span id="modal_job_name"></span></p>
            <p><strong>Location:</strong> <span id="modal_job_location"></span></p>
            <p><strong>Schedule:</strong> <span id="modal_job_schedule"></span></p>
            <p><strong>Description:</strong> <span id="modal_job_description"></span></p>
            <p><strong>Responsibilities:</strong> <span id="modal_job_responsibilities"></span></p>
            <p><strong>Requirements:</strong> <span id="modal_job_requirements"></span></p>
            <p><strong>Experience:</strong> <span id="modal_job_experience"></span></p>
            <p><strong>Submission Date:</strong> <span id="modal_job_submission_date"></span></p>
            <p><strong>Deadline:</strong> <span id="modal_job_deadline"></span></p>
          </div>
          <div class="modal-footer">
            <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
          </div>
        </div>
      </div>
    </div>

    <script src="https://code.jquery.com/jquery-3.5.1.slim.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.5.4/dist/umd/popper.min.js"></script>
    <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>
    <script>
  // Script to populate modal with job details
  $('#detailsModal').on('show.bs.modal', function (event) {
    var button = $(event.relatedTarget); // Button that triggered the modal
    var jobId = button.data('id');
    var jobName = button.data('name');
    var jobLocation = button.data('location');
    var jobSchedule = button.data('schedule');
    var jobDescription = button.data('description');
    var jobResponsibilities = button.data('responsibilities');
    var jobRequirements = button.data('requirements');
    var jobExperience = button.data('experience');
    var jobSubmissionDate = button.data('submission-date');
    var jobDeadline = button.data('deadline');
    
    var modal = $(this);
    modal.find('#modal_job_id').text(jobId);
    modal.find('#modal_job_name').text(jobName);
    modal.find('#modal_job_location').text(jobLocation);
    modal.find('#modal_job_schedule').text(jobSchedule);
    modal.find('#modal_job_description').text(jobDescription);
    modal.find('#modal_job_responsibilities').html(jobResponsibilities); 
    modal.find('#modal_job_requirements').html(jobRequirements); 
    modal.find('#modal_job_experience').text(jobExperience);
    modal.find('#modal_job_submission_date').text(jobSubmissionDate);
    modal.find('#modal_job_deadline').text(jobDeadline);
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