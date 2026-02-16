<?php
require 'vendor/autoload.php'; // Load PHPMailer
require 'send_email.php'; // Include the email sending logic

$conn = new mysqli('localhost', 'root', '', 'alumni_management');
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
$conn->set_charset('utf8');

session_start();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['register'])) {
        // Get form data
        $company_name = $_POST['name'];
        $established_in = $_POST['establishedIn'];
        $company_type = $_POST['type'];
        $city = $_POST['city'];
        $zip_code = $_POST['zipCode'];
        $country = $_POST['country'];
        $phone_number = $_POST['phone'];
        $website = $_POST['website'];
        $background = $_POST['background'];
        $password = $_POST['password'];
        $email = $_POST['email'];

        // Generate OTP and set expiration time (e.g., 10 minutes from now)
        $otp = rand(100000, 999999);
        $otp_expiration = time() + (10 * 60); // 10 minutes in seconds

        // Store OTP, email, and expiration time in session
        $_SESSION['otp'] = $otp;
        $_SESSION['otp_expiration'] = $otp_expiration;
        $_SESSION['email'] = $email;
        $_SESSION['form_data'] = $_POST; // Store form data for later use

        // Send OTP via email
        $sendResult = sendOTPEmail($email, $otp);

        if ($sendResult === true) {
            // Prepare and execute the SQL statement
            $stmt = $conn->prepare("INSERT INTO company (company_name, established_in, company_type, city, zip_code, country, phone_number, website, background, email, password, otp) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");
            $stmt->bind_param(
                'sssssssssssi',
                $company_name,
                $established_in,
                $company_type,
                $city,
                $zip_code,
                $country,
                $phone_number,
                $website,
                $background,
                $email,
                $password,
                $otp
            );

            if ($stmt->execute()) {
                // Success message or redirect
                header('Location: verify_otp.php'); // Redirect to OTP verification page
                exit();
            } else {
                echo "<div class='error-message'>Error: " . $stmt->error . "</div>";
            }
            $stmt->close();
        } else {
            echo "<div class='error-message'>$sendResult</div>";
        }
    }
}
$conn->close();
?>



<!doctype html>
<html lang="en">
<head>
<meta charset="utf-8">
<meta http-equiv="X-UA-Compatible" content="IE=edge">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>CvSU Imus - COMPANY</title>
<meta name="description" content="Online Job Management / Job Portal" />
<meta name="keywords" content="job, work, resume, applicants, application, employee, employer, hire, hiring, human resource management, hr, online job management, company, worker, career, recruiting, recruitment" />
<meta name="author" content="Cvsu Imus | Company">
<link rel="shortcut icon" href="img/cvsu.png">
<link rel="stylesheet" type="text/css" href="bootstrap/css/bootstrap.min.css" media="screen">    
<link href="css/animate.css" rel="stylesheet">
<link href="css/main.css" rel="stylesheet">
<link href="css/component.css" rel="stylesheet">
<link rel="stylesheet" href="icons/linearicons/style.css">
<link rel="stylesheet" href="icons/font-awesome/css/font-awesome.min.css">
<link rel="stylesheet" href="icons/simple-line-icons/css/simple-line-icons.css">
<link rel="stylesheet" href="icons/ionicons/css/ionicons.css">
<link rel="stylesheet" href="icons/pe-icon-7-stroke/css/pe-icon-7-stroke.css">
<link rel="stylesheet" href="icons/rivolicons/style.css">
<link rel="stylesheet" href="icons/flaticon-line-icon-set/flaticon-line-icon-set.css">
<link rel="stylesheet" href="icons/flaticon-streamline-outline/flaticon-streamline-outline.css">
<link rel="stylesheet" href="icons/flaticon-thick-icons/flaticon-thick.css">
<link rel="stylesheet" href="icons/flaticon-ventures/flaticon-ventures.css">
<link href="css/style.css" rel="stylesheet">
<!-- Bootstrap JavaScript -->
<script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>

<style>
    .floating-container {
        border: 1px solid #ddd;
        padding: 20px;
        border-radius: 8px;
        background-color: #f9f9f9;
        max-width: 600px; /* Adjust the maximum width */
        margin: 0 auto;  /* Center the container */
    }
    .form-group {
        margin-bottom: 15px;
    }
    .btn-register {
        display: block;
        margin: 20px auto; /* Center the button */
    }
    .success-message {
        display: none;
        padding: 20px;
        border: 1px solid #28a745;
        border-radius: 8px;
        background-color: #d4edda;
        color: #155724;
        text-align: center;
        margin-top: 20px;
    }
    .error-message {
            color: red;
            font-size: 0.875rem;
        }
        .form-control.error {
            border-color: red;
        }
        .form-control.error {
            border-color: red;
        }
        .form-control.success {
            border-color: green;
        }
</style>
</head>
<body class="not-transparent-header">
    <div class="container-wrapper">
        <header id="header">
            <nav class="navbar navbar-default navbar-fixed-top navbar-sticky-function">
                <div class="container">
                    <div class="logo-wrapper">
                        <div class="logo">
                            <a href="./"><img src="img/logo1.png" alt="Logo" /></a>
                        </div>
                    </div>
                    <div class="nav-mini-wrapper" style="float: right;">
                        <ul class="nav-mini sign-in">
                            <li><a href="login.php">login</a></li>
                            <li><a data-toggle="modal" href="#registerModal">register</a></li>                      
                        </ul>
                    </div>
                </div>
                <div id="slicknav-mobile"></div>
            </nav>
            <div id="registerModal" class="modal fade login-box-wrapper" tabindex="-1" style="display: none;" data-backdrop="static" data-keyboard="false" data-replace="true">
                <div class="modal-header">
                    <button type="button" class="close" data-dismiss="modal" aria-hidden="true">&times;</button>
                    <h4 class="modal-title text-center">Create your account for free</h4>
                </div>
                <div class="modal-body">
                    <div class="row gap-20">
                        <div class="col-sm-12 col-md-12">
                            <a href="register.php?p=Employer" class="btn btn-facebook btn-block mb-5-xs">Register as Employer</a>
                        </div>
                    </div>
                </div>
                <div class="modal-footer text-center">
                    <button type="button" data-dismiss="modal" class="btn btn-primary btn-inverse">Close</button>
                </div>
            </div>
        </header>
        <div class="main-wrapper">
            <div class="breadcrumb-wrapper">
                <div class="container">
                    <ol class="breadcrumb-list">
                        <li><a href="./">Home</a></li>
                        <li><span>Register</span></li>
                    </ol>
                </div>
            </div>
            <br>
            <div class="container floating-container">
                
                <form id="registrationForm" method="post" action="register.php">
                <div class="form-group">
                        <label for="name" class="required-field">Company Name <span style="color: red;">*</span></label>
                        <input type="text" id="name" name="name" class="form-control" required>
                    </div>
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="establishedIn" class="required-field">Established In <span style="color: red;">*</span></label>
                                <input type="text" id="establishedIn" name="establishedIn" class="form-control" placeholder="Year" required maxlength="4" pattern="\d{4}">
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="type" class="required-field">Company Type <span style="color: red;">*</span></label>
                                <input type="text" id="type" name="type" class="form-control" required>
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="city" class="required-field">City/Town <span style="color: red;">*</span></label>
                                <input type="text" id="city" name="city" class="form-control" required>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="zipCode" class="required-field">Zip Code <span style="color: red;">*</span></label>
                                <input type="text" id="zipCode" name="zipCode" class="form-control" required maxlength="4" pattern="\d*">
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="country" class="required-field">Country <span style="color: red;">*</span></label>
                                <select id="country" name="country" class="form-control" required>
                                    <option value="PH" selected>Philippines</option>
                                    <option value="AF">Afghanistan</option>
                                    <option value="AM">Armenia</option>
                                    <option value="AZ">Azerbaijan</option>
                                    <option value="BD">Bangladesh</option>
                                    <option value="BT">Bhutan</option>
                                    <option value="BN">Brunei</option>
                                    <option value="KH">Cambodia</option>
                                    <option value="CN">China</option>
                                    <option value="CY">Cyprus</option>
                                    <option value="GE">Georgia</option>
                                    <option value="IN">India</option>
                                    <option value="ID">Indonesia</option>
                                    <option value="IR">Iran</option>
                                    <option value="IQ">Iraq</option>
                                    <option value="IL">Israel</option>
                                    <option value="JP">Japan</option>
                                    <option value="JO">Jordan</option>
                                    <option value="KZ">Kazakhstan</option>
                                    <option value="KW">Kuwait</option>
                                    <option value="KG">Kyrgyzstan</option>
                                    <option value="LA">Laos</option>
                                    <option value="LB">Lebanon</option>
                                    <option value="MY">Malaysia</option>
                                    <option value="MV">Maldives</option>
                                    <option value="MN">Mongolia</option>
                                    <option value="MM">Myanmar</option>
                                    <option value="NP">Nepal</option>
                                    <option value="OM">Oman</option>
                                    <option value="PK">Pakistan</option>
                                    <option value="PH">Philippines</option>
                                    <option value="QA">Qatar</option>
                                    <option value="SA">Saudi Arabia</option>
                                    <option value="SG">Singapore</option>
                                    <option value="KR">South Korea</option>
                                    <option value="LK">Sri Lanka</option>
                                    <option value="SY">Syria</option>
                                    <option value="TJ">Tajikistan</option>
                                    <option value="TH">Thailand</option>
                                    <option value="TL">Timor-Leste</option>
                                    <option value="TR">Turkey</option>
                                    <option value="TM">Turkmenistan</option>
                                    <option value="AE">United Arab Emirates</option>
                                    <option value="UZ">Uzbekistan</option>
                                    <option value="VN">Vietnam</option>
                                    <option value="OutsideAsia">Outside Asia</option>
                                </select>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="phone" class="required-field">Phone Number <span style="color: red;">*</span></label>
                                <input type="text" id="phone" name="phone" class="form-control" required maxlength="11" pattern="\d*">
                            </div>
                        </div>
                    </div>
                    <div class="form-group">
                        <label for="website">Website</label>
                        <input type="url" id="website" name="website" class="form-control" placeholder="http://example.com">
                    </div>
                    <div class="form-group">
                        <label for="background" class="required-field">Company Background <span style="color: red;">*</span></label>
                        <textarea id="background" name="background" class="form-control" rows="3" required></textarea>
                    </div>
                    <div class="row">
                        <div class="col-md-12">
                        <div class="form-group">
            <label for="email">Email <span style="color: red;">*</span></label>
            <input type="email" id="email" name="email" class="form-control" required>
            <div id="emailError" class="error-message"></div>
        </div>

        <div class="form-group">
    <label for="password">Password <span style="color: red;">*</span></label>
    <div style="position: relative;">
        <input type="password" id="password" name="password" class="form-control" required style="padding-right: 40px;">
        <i class="fa fa-eye" id="togglePasswordEye" onclick="togglePasswordVisibility('password', 'togglePasswordEye')" style="position: absolute; right: 10px; top: 50%; transform: translateY(-50%); cursor: pointer;"></i>
    </div>
    <ul id="passwordError" class="error-message"></ul>
</div>

<div class="form-group">
    <label for="confirmPassword">Confirm Password <span style="color: red;">*</span></label>
    <div style="position: relative;">
        <input type="password" id="confirmPassword" name="confirmPassword" class="form-control" required style="padding-right: 40px;">
        <i class="fa fa-eye" id="toggleConfirmPasswordEye" onclick="togglePasswordVisibility('confirmPassword', 'toggleConfirmPasswordEye')" style="position: absolute; right: 10px; top: 50%; transform: translateY(-50%); cursor: pointer;"></i>
    </div>
    <div id="confirmPasswordError" class="error-message"></div>
</div>

<script>
function togglePasswordVisibility(fieldId, eyeId) {
    const passwordField = document.getElementById(fieldId);
    const toggleEye = document.getElementById(eyeId);
    
    if (passwordField.type === 'password') {
        passwordField.type = 'text';
        toggleEye.classList.remove('fa-eye');
        toggleEye.classList.add('fa-eye-slash');
    } else {
        passwordField.type = 'password';
        toggleEye.classList.remove('fa-eye-slash');
        toggleEye.classList.add('fa-eye');
    }
}

const passwordInput = document.getElementById('password');
const confirmPasswordInput = document.getElementById('confirmPassword');
const passwordError = document.getElementById('passwordError');
const confirmPasswordError = document.getElementById('confirmPasswordError');
let passwordTouched = false;
let confirmPasswordTouched = false;

// Password validation function
function validatePassword() {
    const password = passwordInput.value;
    const lengthPattern = /.{8,}/;
    const uppercasePattern = /[A-Z]/;
    const lowercasePattern = /[a-z]/;
    const numberPattern = /[0-9]/;
    const specialCharPattern = /[!@#$%^&*(),.?":{}|<>]/;

    let errors = [];
    passwordError.innerHTML = ''; // Clear previous errors

    if (!lengthPattern.test(password)) {
        errors.push('Password must be at least 8 characters long.');
    }
    if (!uppercasePattern.test(password)) {
        errors.push('Password must include an uppercase letter.');
    }
    if (!lowercasePattern.test(password)) {
        errors.push('Password must include a lowercase letter.');
    }
    if (!numberPattern.test(password)) {
        errors.push('Password must include a number.');
    }
    if (!specialCharPattern.test(password)) {
        errors.push('Password must include a special character.');
    }

    if (errors.length > 0) {
        if (passwordTouched) { // Only show error if the user has interacted with the field
            passwordInput.classList.add('error');
            errors.forEach(error => {
                const li = document.createElement('li');
                li.textContent = error;
                passwordError.appendChild(li);
            });
            passwordError.style.display = 'block';
        }
        return false;
    } else {
        passwordInput.classList.remove('error');
        passwordInput.classList.add('success');
        passwordError.style.display = 'none';
        return true;
    }
}

// Confirm password validation function
function validateConfirmPassword() {
    if (passwordInput.value !== confirmPasswordInput.value) {
        if (confirmPasswordTouched) { // Only show error if the user has interacted with the field
            confirmPasswordInput.classList.add('error');
            confirmPasswordError.style.display = 'block';
            confirmPasswordError.textContent = 'Password does not match.';
        }
        return false;
    } else {
        confirmPasswordInput.classList.remove('error');
        confirmPasswordInput.classList.add('success');
        confirmPasswordError.style.display = 'none';
        return true;
    }
}

// Event listeners for real-time validation
passwordInput.addEventListener('input', () => {
    passwordTouched = true;
    validatePassword();
});

confirmPasswordInput.addEventListener('input', () => {
    confirmPasswordTouched = true;
    validateConfirmPassword();
});

// Additionally, handle blur event to show errors when the user leaves the field
passwordInput.addEventListener('blur', validatePassword);
confirmPasswordInput.addEventListener('blur', validateConfirmPassword);

// Final validation on form submit
document.getElementById('registrationForm').addEventListener('submit', function(event) {
    if (!validatePassword() || !validateConfirmPassword()) {
        event.preventDefault(); // Prevent form submission if validation fails
    }
});
</script>
                    <button type="submit" name="register" class="btn btn-primary btn-register">Register</button>
                </form>
            </div>

        </div>

    </div>
    <br>
    <br>
</body>
</html>