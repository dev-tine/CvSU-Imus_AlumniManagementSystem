<?php
ob_start(); // Start output buffering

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

// Handle form submission
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Extract data from form submission
    $first_name = $_POST['f1-first-name'] ?? '';
    $last_name = $_POST['f1-last-name'] ?? '';
    $middle_name = $_POST['f1-middle-name'] ?? '';
    $suffix = $_POST['f1-suffix'] ?? '';
    $dob = $_POST['f1-dob'] ?? '';
    $marital_status = $_POST['f1-marital-status'] ?? '';
    $gender = $_POST['f1-gender'] ?? '';
    $family_name = $_POST['f1-family-name'] ?? '';
    $address = $_POST['f1-address'] ?? '';
    $student_number = $_POST['f1-student-number'] ?? '';
    $program = $_POST['f1-program'] ?? '';
    $year_graduated = $_POST['f1-year-graduated'] ?? '';
    $admission_year = $_POST['f1-admission-year'] ?? '';
    $major = $_POST['f1-major'] ?? '';
    $present_employment = $_POST['f1-present-employment'] ?? '';
    $email = $_POST['f1-email'] ?? '';
    $password = $_POST['f1-password'] ?? '';
    $facebook = $_POST['f1-facebook'] ?? '';
    $instagram = $_POST['f1-instagram'] ?? '';
    $linkedin = $_POST['f1-linkedin'] ?? '';
    $telegram = $_POST['f1-telegram'] ?? '';
    $whatsapp = $_POST['f1-whatsapp'] ?? '';
    $phone_number = $_POST['f1-phone-number'] ?? '';

    // Directory where the uploaded files will be saved
    $upload_dir = "../uploads/"; // Adjust path to point to shared uploads directory
    if (!is_dir($upload_dir)) {
        mkdir($upload_dir, 0755, true); // Create the directory if it doesn't exist
    }

    // Handle file uploads
    $profile_picture_path = '';
    $resume_path = '';

    if (isset($_FILES['f1-profile-picture']) && $_FILES['f1-profile-picture']['error'] == UPLOAD_ERR_OK) {
        $profile_picture = $_FILES['f1-profile-picture'];
        $profile_picture_path = $upload_dir . basename($profile_picture['name']);
        move_uploaded_file($profile_picture['tmp_name'], $profile_picture_path);
    }

    if (isset($_FILES['f1-resume']) && $_FILES['f1-resume']['error'] == UPLOAD_ERR_OK) {
        $resume = $_FILES['f1-resume'];
        $resume_path = $upload_dir . basename($resume['name']);
        move_uploaded_file($resume['tmp_name'], $resume_path);
    }

    // SQL insert statement for user
    $sql = "INSERT INTO users (first_name, last_name, middle_name, suffix, dob, marital_status, gender, family_name, student_number, program, year_graduated, admission_year, major, present_employment, email, password, profile_picture, facebook, instagram, linkedin, telegram, whatsapp, address, phone_number, resume)
    VALUES ('$first_name', '$last_name', '$middle_name', '$suffix', '$dob', '$marital_status', '$gender', '$family_name', '$student_number', '$program', '$year_graduated', '$admission_year', '$major', '$present_employment', '$email', '$password', '$profile_picture_path', '$facebook', '$instagram', '$linkedin', '$telegram', '$whatsapp', '$address', '$phone_number', '$resume_path')";

    if ($conn->query($sql) === TRUE) {
        $user_id = $conn->insert_id; // Get the last inserted user ID

        // Insert work experiences
        if (isset($_POST['f1-company-name']) && !empty($_POST['f1-company-name'])) {
            $company_names = $_POST['f1-company-name'];
            $job_titles = $_POST['f1-job-title'] ?? [];
            $start_dates = $_POST['f1-start-date'] ?? [];
            $end_dates = $_POST['f1-end-date'] ?? [];

            for ($i = 0; $i < count($company_names); $i++) {
                $company_name = $company_names[$i] ?? '';
                $job_title = $job_titles[$i] ?? '';
                $start_date = $start_dates[$i] ?? '';
                $end_date = $end_dates[$i] ?? '';

                $sql_work_experience = "INSERT INTO work_experiences (user_id, company_name, job_title, start_date, end_date)
                VALUES ('$user_id', '$company_name', '$job_title', '$start_date', '$end_date')";

                if ($conn->query($sql_work_experience) !== TRUE) {
                    echo "Error: " . $sql_work_experience . "<br>" . $conn->error;
                }
            }
        }

        // Redirect to a new page to prevent form resubmission
        header("Location: register-success.php");
        exit(); // Ensure script termination after redirect
    } else {
        echo "Error: " . $sql . "<br>" . $conn->error;
    }
}

// Close connection
$conn->close();
ob_end_flush(); // Flush the output buffer and send output
?>


<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>CvSU Imus Alumni - REGISTER</title>
    <link rel="shortcut icon" type="image/png" href="img/cvsu.png" />

    <!-- CSS -->
    <link rel="stylesheet" href="http://fonts.googleapis.com/css?family=Roboto:400,100,300,500">
    <link rel="stylesheet" href="assets/bootstrap/css/bootstrap.min.css">
    <link rel="stylesheet" href="assets/font-awesome/css/font-awesome.min.css">
    <link rel="stylesheet" href="assets/css/form-elements.css">
    <link rel="stylesheet" href="assets/css/style.css">
    <link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Poppins:400,100,300,500">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">



    <script src="https://oss.maxcdn.com/libs/html5shiv/3.7.0/html5shiv.js"></script>
    <script src="https://oss.maxcdn.com/libs/respond.js/1.4.2/respond.min.js"></script>


    <!-- Favicon and touch icons -->
    <link rel="apple-touch-icon-precomposed" sizes="144x144" href="assets/ico/apple-touch-icon-144-precomposed.png">
    <link rel="apple-touch-icon-precomposed" sizes="114x114" href="assets/ico/apple-touch-icon-114-precomposed.png">
    <link rel="apple-touch-icon-precomposed" sizes="72x72" href="assets/ico/apple-touch-icon-72-precomposed.png">
    <link rel="apple-touch-icon-precomposed" href="assets/ico/apple-touch-icon-57-precomposed.png">

    <style>
                            .input-error {
                                border: 1px solid red;
                            }
                            /* Ensure error messages do not affect layout */
.error-message {
    position: absolute;
    color: red;
    font-size: 12px;
    /* Adjust top and left properties as needed to position error messages */
    top: 100%; /* Position below the input field */
    left: 0;
}

.inline-error-message {
    display: block; /* Make sure it behaves like a block element */
    color: red;
    font-size: 12px;
    margin-top: 5px; /* Adjust as needed */
}


/* Adjust padding or margin around form elements to accommodate error messages */
.form-group {
    position: relative; /* Ensure relative positioning for absolute error messages */
    margin-bottom: 20px; /* Example adjustment for spacing */
}

    input::-webkit-outer-spin-button,
    input::-webkit-inner-spin-button {
         -webkit-appearance: none;
      }
                        </style>
</head>

<body>

        <div class="col-lg-12" style="margin-top: 15px;">
            <a href="index.php" class=" d-flex align-items-center px-4 px-lg-5">
                <img src="img/logo1.png" alt="cvsu-logo" style="height: 70px; width: auto;" />
            </a>
        </div>

    <!-- Top content -->
     
    <div class="top-content">
        <div class="container">
            <div class="row">
                <div class="col-sm-10 col-sm-offset-1 col-md-8 col-md-offset-2 col-lg-10 col-lg-offset-1 form-box" >
                <form role="form" id="registration-form" action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]); ?>" method="post" class="f1" enctype="multipart/form-data">   
                <h2><strong> REGISTER</strong></h2>
                        <div class="f1-steps"> 
                            <div class="f1-progress">
                                <div class="f1-progress-line" data-now-value="12.5" data-number-of-steps="4" style="width: 12.5%;"></div>
                            </div>
                            <div class="f1-step active">
                                <div class="f1-step-icon"><i class="fa fa-user"></i></div>
                                <p>About</p>
                            </div>
                            <div class="f1-step">
                                <div class="f1-step-icon"><i class="fa fa-graduation-cap"></i></div>
                                <p>Education</p>
                            </div>
                            <div class="f1-step">
                                <div class="f1-step-icon"><i class="fa fa-key"></i></div>
                                <p>Account</p>
                            </div>
                            <div class="f1-step">
                                <div class="f1-step-icon"><i class="fa fa-hashtag"></i></div>
                                <p>Social</p>
                            </div>
                        </div>

                        <!-- About Section -->
                        <fieldset>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <p style="font-size: 12px; margin: 0; margin-bottom: -5px; color: black;">First Name <span style="color: red;">*</span></p>
                                    <label class="sr-only" for="f1-first-name">First Name</label>
                                    <input type="text" name="f1-first-name" placeholder="First name" class="f1-first-name form-control" id="f1-first-name" required>
                                </div>
                                <div class="form-group">
                                    <p style="font-size: 12px; margin: 0; margin-bottom: -5px; color: black;">Last Name <span style="color: red;">*</span></p>
                                    <label class="sr-only" for="f1-last-name">Last Name</label>
                                    <input type="text" name="f1-last-name" placeholder="Last name" class="f1-last-name form-control" id="f1-last-name" required>
                                </div>
                                <div class="form-group">
            <p style="font-size: 12px; margin: 0; margin-bottom: -5px; color: black;">Date of Birth <span style="color: red;">*</span></p>
            <label class="sr-only" for="f1-dob">Date of Birth</label>
            <input type="date" name="f1-dob" class="f1-dob form-control dob" id="f1-dob" required oninput="calculateAge()">
        </div>
                                <div class="form-group">
                                    <p style="font-size: 12px; margin: 0; margin-bottom: -5px; color: black;">Marital Status <span style="color: red;">*</span></p>
                                    <label class="sr-only" for="f1-marital-status">Marital Status</label>
                                    <select name="f1-marital"class="form-control" style="height: 45px;" required>
                                        <option value="">Select Marital Status</option>
                                        <option value="Single">Single</option>
                                        <option value="Married">Married</option>
                                        <option value="Widowed">Widowed</option>
                                        <option value="Separated">Separated</option>
                                        <option value="Divorced">Divorced</option>
                                    </select>
                                </div>
                                <div class="form-group">
                                    <p style="font-size: 12px; margin: 0; margin-bottom: -5px; color: black;">Phone Number <span style="color: red;">*</span></p>
                                    <label class="sr-only" for="f1-phone-number">Phone Number</label>
                                    <input type="tel" name="f1-phone-number" placeholder="Phone number" class="f1-phone-number form-control" id="f1-phone-number" style="height: 45px;" required pattern="\d{11}" maxlength="11" oninput="validatePhoneNumber(this)">                                    <script>
        function validatePhoneNumber(input) {
            // Remove any non-digit characters
            input.value = input.value.replace(/\D/g, '');

            // Trim to 11 digits
            if (input.value.length > 11) {
                input.value = input.value.slice(0, 11);
            }
        }
    </script>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <p style="font-size: 12px; margin: 0; margin-bottom: -5px; color: black;">Middle Name</p>
                                    <label class="sr-only" for="f1-middle-name">Middle Name</label>
                                    <input type="text" name="f1-middle-name" placeholder="Middle name" class="f1-middle-name form-control" id="f1-middle-name">
                                </div>
                               

                                <div class="form-group">
                                    <p style="font-size: 12px; margin: 0; margin-bottom: -5px; color: black;">Suffix</p>
                                    <label class="sr-only" for="f1-suffix">Suffix</label>
                                    <input type="text" name="f1-suffix" placeholder="Suffix" class="f1-suffix form-control" id="f1-suffix">
                                </div>
                                <div class="form-group">
            <p style="font-size: 12px; margin: 0; margin-bottom: -5px; color: black;">Age <span style="color: red;">*</span></p>
            <label class="sr-only" for="f1-age">Age</label>
            <input type="text" name="f1-age" placeholder="Age" class="f1-age form-control" id="f1-age" disabled>
        </div>
        <script>
            function calculateAge() {
                    const dob = document.getElementById('f1-dob').value;
                    if (dob) {
                        const birthDate = new Date(dob);
                        const today = new Date();
                        let age = today.getFullYear() - birthDate.getFullYear();
                        const m = today.getMonth() - birthDate.getMonth();
                        if (m < 0 || (m === 0 && today.getDate() < birthDate.getDate())) {
                            age--;
                        }
                        document.getElementById('f1-age').value = age;
                    }
                }
        </script>
                                <div class="form-group">
                                    <p style="font-size: 12px; margin: 0; margin-bottom: -5px; color: black;">Gender <span style="color: red;">*</span></p>
                                    <label class="sr-only" for="f1-gender">Gender</label>
                                    <select name="f1-gender"class="form-control" style="height: 45px;" required>
                                        <option value="">Select Gender</option>
                                        <option value="Male">Male</option>
                                        <option value="Female">Female</option>
                                        <option value="Others">Others</option>
                                    </select>
                                </div>
                                <div class="form-group">
                                    <p style="font-size: 12px; margin: 0; margin-bottom: -5px; color: black;">Resume/CV</p>
                                    <label class="sr-only" for="f1-resume">Resume/CV</label>
                                    <input type="file" name="f1-resume" class="f1-resume form-control" id="f1-resume" style="height: 45px;">
                                </div>
                            </div>
                            <div class="col-md-12">
                                <div class="form-group">
                                    <p style="font-size: 12px; margin: 0; margin-bottom: -5px; color: black;">Address</p>
                                    <label class="sr-only" for="f1-address">Address</label>
                                    <input type="text" name="f1-address" placeholder="Address" class="f1-address form-control" id="f1-address" required>
                                </div>
                            </div>
                            <div class="col-md-12">
                            <div id="work-experience-forms">
                                    <!-- Work experience forms will be appended here -->
                                </div>
                                <button id="add-work-experience" type="button" class="btn btn-primary" style="margin-top: 15px;">Add Work Experience</button>
                            </div>
                            <div class="f1-buttons">
                                <button type="button" class="btn btn-next">Next</button>
                            </div>
                        </fieldset>
                        <!-- Education Section -->
                        <fieldset>
    <div class="col-md-6">
    <style>
    #icon-container {
        display: flex;
        align-items: center;
        justify-content: center;
        position: absolute;
        top: 50%;
        right: 10px;
        transform: translateY(-50%);
        font-size: 15px;
    }

    .fa-check-circle, .fa-times-circle {
        border: 2px solid;
        border-radius: 50%;
        padding: 5px;
        box-sizing: border-box;
        background: white;
        cursor: pointer; /* Pointer cursor on hover */
        transition: color 0.3s ease;
    }

    .fa-times-circle {
        transition: color 0.3s ease;
    }

    .fa-times-circle:hover {
        color: #cc0000; /* Darker red on hover */
    }

    @keyframes flow {
        0% {
            transform: scale(1);
        }
        50% {
            transform: scale(1.2);
        }
        100% {
            transform: scale(1);
        }
    }

    .animate-once {
        animation: flow 1s ease-out;
    }

    .floating-message {
        position: absolute;
        top: 100%; /* Position below the input field */
        left: 0;
        width: 100%;
        padding: 5px;
        background-color: rgba(0, 0, 0, 0.7); /* Semi-transparent background */
        color: #fff;
        font-size: 12px;
        text-align: center;
        border-radius: 4px;
        z-index: 10;
        display: none; /* Initially hidden */
        white-space: nowrap; /* Prevents text from wrapping */
    }

    .floating-message.show {
        display: block; /* Show floating message */
    }
</style>

<div class="form-group">
    <p style="font-size: 12px; margin: 0; margin-bottom: -5px; color: black;">Student Number <span style="color: red;">*</span></p>
    <label class="sr-only" for="f1-student-number">Student Number</label>
    <div style="position: relative;">
        <input type="number" name="f1-student-number" placeholder="Student number" class="f1-student-number form-control" style="height: 45px;" id="f1-student-number" required>
        <div id="icon-container"></div>
        <div id="floating-message" class="floating-message"></div>
    </div>
</div>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        const studentNumberInput = document.getElementById('f1-student-number');
        const firstNameInput = document.getElementById('f1-first-name');
        const middleNameInput = document.getElementById('f1-middle-name');
        const lastNameInput = document.getElementById('f1-last-name');
        const dobInput = document.getElementById('f1-dob');
        const floatingMessage = document.getElementById('floating-message');
        let messageVisible = false; // Track floating message visibility

        studentNumberInput.addEventListener('input', function() {
            const studentNumber = studentNumberInput.value;
            const firstName = firstNameInput.value;
            const middleName = middleNameInput.value;
            const lastName = lastNameInput.value;
            const dob = dobInput.value;

            // Limit input to 9 digits
            if (studentNumber.length > 9) {
                studentNumberInput.value = studentNumber.slice(0, 9);
                return;
            }

            if (studentNumber.length === 9) {
                // Send AJAX request to validate the student number
                const xhr = new XMLHttpRequest();
                xhr.open('POST', 'validate_student_number.php', true);
                xhr.setRequestHeader('Content-Type', 'application/x-www-form-urlencoded');
                xhr.onreadystatechange = function() {
                    if (xhr.readyState === XMLHttpRequest.DONE) {
                        if (xhr.status === 200) {
                            const response = JSON.parse(xhr.responseText);
                            if (response.exists) {
                                if (response.valid) {
                                    studentNumberInput.style.borderColor = '#90EE90'; // Light green
                                    studentNumberInput.style.borderWidth = '2px'; // Thicker border
                                    studentNumberInput.style.borderStyle = 'solid';
                                    updateIcon('check'); // Show check icon
                                    floatingMessage.textContent = 'Valid Student Number'; // Updated error message
                                    floatingMessage.classList.remove('show'); // Hide floating message
                                    
                                } else {
                                    studentNumberInput.style.borderColor = '#FFCCCB'; // Light red
                                    studentNumberInput.style.borderWidth = '2px'; // Thicker border
                                    studentNumberInput.style.borderStyle = 'solid';
                                    updateIcon('cross'); // Show cross icon
                                    floatingMessage.textContent = 'Details provided do not match our records'; // Updated error message
                                    floatingMessage.classList.remove('show'); // Ensure message is hidden initially
                                }
                            } else {
                                studentNumberInput.style.borderColor = '#FFCCCB'; // Light red
                                studentNumberInput.style.borderWidth = '2px'; // Thicker border
                                studentNumberInput.style.borderStyle = 'solid';
                                updateIcon('cross'); // Show cross icon
                                floatingMessage.textContent = 'Student number does not exist'; // Error message
                                floatingMessage.classList.remove('show'); // Ensure message is hidden initially
                            }
                        }
                    }
                };
                xhr.send(
                    'student_number=' + encodeURIComponent(studentNumber) +
                    '&first_name=' + encodeURIComponent(firstName) +
                    '&middle_name=' + encodeURIComponent(middleName) +
                    '&last_name=' + encodeURIComponent(lastName) +
                    '&dob=' + encodeURIComponent(dob)
                );
            } else {
                studentNumberInput.style.borderColor = '';
                studentNumberInput.style.borderWidth = '';
                studentNumberInput.style.borderStyle = '';
                updateIcon(''); // Remove icon
                floatingMessage.classList.remove('show'); // Hide floating message
            }
        });

        function updateIcon(iconType) {
            const iconContainer = document.getElementById('icon-container');
            if (iconContainer) {
                iconContainer.remove();
            }

            if (iconType) {
                const container = document.createElement('div');
                container.id = 'icon-container';

                const icon = document.createElement('span');
                icon.className = iconType === 'check' ? 'fa fa-check-circle animate-once' : 'fa fa-times-circle animate-once';
                icon.style.color = iconType === 'check' ? 'green' : 'red';
                container.appendChild(icon);

                // Add click event listener to toggle floating message
                icon.addEventListener('click', function() {
                    messageVisible = !messageVisible;
                    floatingMessage.classList.toggle('show', messageVisible);
                });

                studentNumberInput.parentElement.style.position = 'relative';
                studentNumberInput.parentElement.appendChild(container);
            }
        }
    });
</script>



        <div class="form-group">
            <p style="font-size: 12px; margin: 0; margin-bottom: -5px; color: black;">Program <span style="color: red;">*</span></p>
            <label class="sr-only" for="f1-program">Program</label>
            <select name="f1-program" class="f1-program form-control" id="f1-program" style="height: 43px" required>
                <option value="">Program</option>
                <option value="BS Business Management">BS Business Management</option>
                <option value="BS Hospitality Management">BS Hospitality Management</option>
                <option value="BS Entrepreneurship">BS Entrepreneurship</option>
                <option value="BS Secondary Education">BS Secondary Education</option>
                <option value="BS Early Childhood Education">BS Early Childhood Education</option>
                <option value="BS Office Administration">BS Office Administration</option>
                <option value="AB Journalism">AB Journalism</option>
                <option value="BS Psychology">BS Psychology</option>
                <option value="BS Information Technology">BS Information Technology</option>
                <option value="BS Computer Science">BS Computer Science</option>
            </select>
        </div>

        <div class="form-group">
            <p style="font-size: 12px; margin: 0; margin-bottom: -5px; color: black;">Year Graduated <span style="color: red;">*</span></p>
            <label class="sr-only" for="f1-year-graduated">Year Graduated</label>
            <input type="number" style="height: 45px;" name="f1-year-graduated" placeholder="Year graduated" class="f1-year-graduated form-control" id="f1-year-graduated" required>
        </div>
    </div>
    <div class="col-md-6">
    <div class="form-group">
        <p style="font-size: 12px; margin: 0; margin-bottom: -5px; color: black;">Year of Admission <span style="color: red;">*</span></p>
        <label class="sr-only" for="f1-admission-year">Year of Admission</label>
        <input type="number" style="height: 45px;" name="f1-admission-year" placeholder="Year of admission" class="f1-admission-year form-control" id="f1-admission-year" required>
    </div>
    <div class="form-group">
                                        <p style="font-size: 12px; margin: 0; margin-bottom: -5px; color: black;">Major</p>
                                        <label class="sr-only" for="f1-major">Major</label>
                                        <select name="f1-major" class="f1-major form-control" style="height: 45px;" id="f1-major" disabled>
                                            <option value="">Select Major</option>
                                        </select>
                                    </div>
                                    <script>
document.getElementById('f1-program').addEventListener('change', function () {
                var program = this.value;
                var majorSelect = document.getElementById('f1-major');
                var majors = {
                    "BS Business Management": ["Financial Management", "Human Resource Management", "Marketing Management", "Operations Management"],
                    "BS Secondary Education": ["English", "Mathematics"]
                };

                // Clear previous options
                majorSelect.innerHTML = '<option value="">Select Major</option>';

                // Disable or enable the major field based on program selection
                if (majors[program]) {
                    majorSelect.disabled = false;
                    majors[program].forEach(function(major) {
                        var option = document.createElement('option');
                        option.value = major;
                        option.textContent = major;
                        majorSelect.appendChild(option);
                    });
                } else {
                    majorSelect.disabled = true;
                }


                        // Clear current major options
                        majorField.innerHTML = '<option value="">Select Major</option>';

                        if (majors[program]) {
                            majorField.disabled = false;
                            majors[program].forEach(function(major) {
                                var option = document.createElement('option');
                                option.value = major;
                                option.textContent = major;
                                majorField.appendChild(option);
                            });
                        } else {
                            majorField.disabled = true;
                        }
                 });
                 </script>
    <div class="form-group">
        <p style="font-size: 12px; margin: 0; margin-bottom: -5px; color: black;">Employment Status <span style="color: red;">*</span></p>
        <label class="sr-only" for="f1-employment-status">Employment Status</label>
        <select name="f1-employment-status" class="f1-employment-status form-control" id="f1-employment-status" style="height: 43px" required onchange="toggleEmploymentField()">
            <option value="">Select Employment Status</option>
            <option value="Employed">Employed</option>
            <option value="Unemployed">Unemployed</option>
        </select>
    </div>
</div>
<div class="col-md-12">
    <div class="form-group">
        <p style="font-size: 12px; margin: 0; margin-bottom: -5px; color: black;">Present Employment <span style="color: red;">*</span></p>
        <label class="sr-only" for="f1-present-employment">Present Employment</label>
        <input type="text" name="f1-present-employment" placeholder="Present employment" class="f1-present-employment form-control" id="f1-present-employment" disabled>
    </div>
</div>
<div class="f1-buttons">
    <button type="button" class="btn btn-previous">Previous</button>
    <button type="button" class="btn btn-next">Next</button>
</div>
<script>
function toggleEmploymentField() {
    var employmentStatus = document.getElementById('f1-employment-status').value;
    var presentEmploymentInput = document.getElementById('f1-present-employment');
    if (employmentStatus === 'Employed') {
        presentEmploymentInput.disabled = false;
    } else {
        presentEmploymentInput.disabled = true;
        presentEmploymentInput.value = ''; // Clear the field when disabled
    }
}
</script>


</fieldset>



                       <!-- Account Section -->
                       <fieldset>
                            <div class="col-md-6">
                            <div class="form-group">
    <p style="font-size: 12px; margin: 0; margin-bottom: -5px; color: black;">Email <span style="color: red;">*</span></p>
    <label class="sr-only" for="f1-email">Email</label>
    <input type="email" name="f1-email" placeholder="Email" class="f1-email form-control emailbox" id="f1-email" required>
    <div id="email-error" style="font-size: 12px; color: red; margin-top: 5px;"></div>
</div>

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script>
    $(document).ready(function() {
        $('#f1-email').on('keyup', function() {
            var email = $(this).val();
            $.ajax({
                url: 'check_email.php',
                type: 'POST',
                data: {email: email},
                success: function(response) {
                    if(response == 'exists') {
                        $('#f1-email').css('border-color', 'red');
                        $('#email-error').text('This email is already registered.');
                    } else {
                        $('#f1-email').css('border-color', '');
                        $('#email-error').text('');
                    }
                }
            });
        });
    });
</script>

                                <div class="form-group">
                                    <p style="font-size: 12px; margin: 0; margin-bottom: -5px; color: black;">Password <span style="color: red;">*</span></p>
                                    <label class="sr-only" for="f1-password">Password</label>
                                    <input type="password" name="f1-password" placeholder="Password" class="f1-password form-control" id="f1-password" required>
                                </div>
                                <div class="form-group">
                                    <p style="font-size: 12px; margin: 0; margin-bottom: -5px; color: black;">Confirm Password <span style="color: red;">*</span></p>
                                    <label class="sr-only" for="f1-confirm-password">Confirm Password</label>
                                    <input type="password" name="f1-confirm-password" placeholder="Confirm Password" class="f1-confirm-password form-control" id="f1-confirm-password" required>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <p style="font-size: 12px; margin: 0; margin-bottom: -5px; color: black;">Profile Picture</p>
                                    <label class="sr-only" for="f1-profile-picture">Profile Picture</label>
                                    <input type="file" name="f1-profile-picture" class="f1-profile-picture form-control" id="f1-profile-picture">
                                </div>
                            </div>
                            <div class="f1-buttons">
                                <button type="button" class="btn btn-previous">Previous</button>
                                <button type="button" class="btn btn-next">Next</button>
                            </div>
                        </fieldset>

                        <!-- Social Section -->
                        <fieldset>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <p style="font-size: 12px; margin: 0; margin-bottom: -5px; color: black;">Facebook</p>
                                    <label class="sr-only" for="f1-facebook">Facebook</label>
                                    <input type="text" name="f1-facebook" placeholder="Facebook link" class="f1-facebook form-control" id="f1-facebook">
                                </div>
                                <div class="form-group">
                                    <p style="font-size: 12px; margin: 0; margin-bottom: -5px; color: black;">Instagram</p>
                                    <label class="sr-only" for="f1-instagram">Instagram</label>
                                    <input type="text" name="f1-instagram" placeholder="Instagram link" class="f1-instagram form-control" id="f1-instagram">
                                </div>
                                <div class="form-group">
                                    <p style="font-size: 12px; margin: 0; margin-bottom: -5px; color: black;">LinkedIn</p>
                                    <label class="sr-only" for="f1-linkedin">LinkedIn</label>
                                    <input type="text" name="f1-linkedin" placeholder="LinkedIn link" class="f1-linkedin form-control" id="f1-linkedin">
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <p style="font-size: 12px; margin: 0; margin-bottom: -5px; color: black;">Telegram</p>
                                    <label class="sr-only" for="f1-telegram">Telegram</label>
                                    <input type="text" name="f1-telegram" placeholder="Telegram link" class="f1-telegram form-control" id="f1-telegram">
                                </div>
                                <div class="form-group">
                                    <p style="font-size: 12px; margin: 0; margin-bottom: -5px; color: black;">WhatsApp</p>
                                    <label class="sr-only" for="f1-whatsapp">WhatsApp</label>
                                    <input type="text" name="f1-whatsapp" placeholder="WhatsApp link" class="f1-whatsapp form-control" id="f1-whatsapp">
                                </div>
                            </div>
                            <div class="f1-buttons">
                                <button type="button" class="btn btn-previous">Previous</button>
                                 <button type="submit" class="btn btn-next">Submit</button>
                            </div>
                        </fieldset>
                    </form>
                    <div style="display: flex; justify-content: center; margin-top:20px">
                        <p style="color: LIGHTGRAY">Already have an account? &nbsp;</p><a href="login.php" style="color: LIGHTGREEN;"><u>Back to Login</u></a>
                    </div>
                </div>
            </div>
        </div>
    </div>


    <script>
    document.getElementById('add-work-experience').addEventListener('click', function() {
        // Create a new div element to hold the new work experience form
        var newWorkExperienceDiv = document.createElement('div');
        newWorkExperienceDiv.classList.add('work-experience-entry');
    
        // Create and append form groups for company name, job title, start date, and end date
        newWorkExperienceDiv.innerHTML = `
            <div class="form-group">
                <p style="font-size: 12px; margin: 0; margin-bottom: -5px; color: black;">Company Name</p>
                <label class="sr-only" for="f1-company-name">Company Name</label>
                <input type="text" name="f1-company-name[]" placeholder="Company name" class="f1-company-name form-control" id="f1-company-name" required>
            </div>
            <div class="form-group">
                <p style="font-size: 12px; margin: 0; margin-bottom: -5px; color: black;">Job Title</p>
                <label class="sr-only" for="f1-job-title">Job Title</label>
                <input type="text" name="f1-job-title[]" placeholder="Job title" class="f1-job-title form-control" id="f1-job-title" required>
            </div>
            <div class="form-group">
                <p style="font-size: 12px; margin: 0; margin-bottom: -5px; color: black;">Start Date</p>
                <label class="sr-only" for="f1-start-date">Start Date</label>
                <input type="date" name="f1-start-date[]" class="f1-start-date form-control" id="f1-start-date" required>
            </div>
            <div class="form-group">
                <p style="font-size: 12px; margin: 0; margin-bottom: -5px; color: black;">End Date</p>
                <label class="sr-only" for="f1-end-date">End Date</label>
                <input type="date" name="f1-end-date[]" class="f1-end-date form-control" id="f1-end-date" required>
            </div>
            <hr>
        `;
    
        // Append the new work experience form to the work-experience-forms div
        document.getElementById('work-experience-forms').appendChild(newWorkExperienceDiv);
    });
</script>


        
        
    <!-- Javascript -->
    <script src="assets/js/jquery-1.11.1.min.js"></script>
    <script src="assets/bootstrap/js/bootstrap.min.js"></script>
    <script src="assets/js/jquery.backstretch.min.js"></script>
    <script src="assets/js/retina-1.1.0.min.js"></script>
    <script src="assets/js/scripts.js"></script>

</body>

</html>