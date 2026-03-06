<?php
session_start();
include('../dboperation.php');
$obj = new dboperation();

$random_number = random_int(100000, 999999);
$_SESSION['otp'] = $random_number;

$username = $_GET["username"];
if ($username == "Admin") {
    ?>
    <script>
        alert("invalid username");
        window.location = "./login.php";
    </script>
    <?php
    die();
}

// Checking username in customer table
$sqlquery = "select * from tbl_customer where username='$username'";
$result = $obj->executequery($sqlquery);

if (mysqli_num_rows($result) == 1) {
    $user = mysqli_fetch_array($result);
    $user_email = $user['email'];
}else{
  ?>
  <script>
    alert("username not found");
    window.location="index.php";
  </script>
  <?php
}

// Send OTP email using PHPMailer
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require 'PHPMailer/src/Exception.php';
require 'PHPMailer/src/PHPMailer.php';
require 'PHPMailer/src/SMTP.php';

$mail = new PHPMailer(true);

try {
    $mail->isSMTP();
    $mail->Host = 'smtp.gmail.com';
    $mail->SMTPAuth = true;
    $mail->Username = 'urbandriveofficial@gmail.com';
    $mail->Password = 'lphk mjbu auzm plgd'; // Gmail App Password
    $mail->SMTPSecure = 'ssl';
    $mail->Port = 465;

    $mail->setFrom('urbandriveofficial@gmail.com', 'Urban Drive Support');
    $mail->addAddress($user_email);
    $mail->Subject = "Change Your Password - OTP";
    $mail->CharSet = 'UTF-8';
    $mail->isHTML(true);
    $mail->Body = "<p>Dear $username,</p><p>This is your OTP to change password: <b>$random_number</b></p>";
    $mail->AltBody = "Hello $username,\n\nOTP to change password: $random_number";
    $mail->send();
    echo "<script>alert('OTP has been sent to your email.');</script>";
} catch (Exception $e) {
    echo 'Email could not be sent. Error: ', $mail->ErrorInfo;
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <title>Change Password</title>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <link rel="icon" type="image/png" href="login/images/icons/favicon.ico" />
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet" />
    <style>
        body, html {
            height: 100%;
            /* overlay shade above the background image (keeps image visible but darker for contrast) */
            background:
                linear-gradient(rgba(155, 157, 161, 0.45), rgba(15,23,36,0.45)),
                url('img/bg-1.jpg') no-repeat center center fixed;
            background-size: cover;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }
        .login-container {
            background: rgba(255, 255, 255, 0.9);
            max-width: 420px;
            margin: 5% auto;
            padding: 40px 30px;
            border-radius: 15px;
            box-shadow: 0 8px 24px rgba(0,0,0,0.2);
            position: relative;
        }
        .login-logo {
            display: block;
            margin: 0 auto 20px;
            width: 130px;
            border-radius: 50%;
            box-shadow: 0 4px 15px rgba(0,0,0,0.3);
        }
        h2 {
            text-align: center;
            margin-bottom: 30px;
            font-weight: 700;
            color: #333;
        }
        .form-label {
            font-weight: 600;
            color: #555;
        }
        .form-control:focus {
            border-color: #1b9e77;
            box-shadow: 0 0 8px #1b9e77a1;
        }
        .btn-login {
            background-color: #1b9e77;
            border: none;
            font-weight: 700;
            padding: 12px;
            width: 100%;
            border-radius: 8px;
            transition: background-color 0.3s ease;
            position: relative;
        }
        .btn-login:hover {
            background-color: #157b5a;
        }
        .spinner-border {
            position: absolute;
            top: 50%;
            left: 50%;
            width: 1rem;
            height: 1rem;
            margin-top: -0.5rem;
            margin-left: -0.5rem;
            display: none;
        }
        .btn-login.loading .btn-text {
            visibility: hidden;
        }
        .btn-login.loading .spinner-border {
            display: inline-block;
        }
        .invalid-feedback {
            display: none;
            color: red;
            font-weight: 600;
        }
        input.is-invalid + .invalid-feedback {
            display: block;
        }
    </style>
</head>

<body>
    <form action="forgotpasswordaction.php" method="POST" novalidate>
        <input type="hidden" name="username" value="<?php echo htmlspecialchars($username); ?>" />

        <div class="login-container shadow-lg">
            <img src="img/ud_logo.png" alt="Logo" class="login-logo" />
            <h2>Change Password</h2>

            <div class="mb-3">
                <label for="otpInput" class="form-label">Enter OTP sent to your email</label>
                <input type="password" class="form-control" id="otpInput" name="otp" required placeholder="Enter OTP" />
                <div id="otp-error" class="invalid-feedback">OTP does not match.</div>
            </div>
            <div class="mb-4">
                <label for="newPass" class="form-label">New Password</label>
                <input type="password" class="form-control" id="newPass" name="new_pass" required placeholder="Enter new password" />
                <div class="invalid-feedback">Enter new Password</div>
            </div>
            <div class="mb-4">
                <label for="reNewPass" class="form-label">Confirm Password</label>
                <input type="password" class="form-control" id="reNewPass" name="re_new_pass" required placeholder="Re-enter new password" />
                <div class="invalid-feedback">Re-enter the password</div>
            </div>

            <button type="submit" class="btn btn-login" disabled name="submit">
                <span class="btn-text">Submit</span>
                <div class="spinner-border text-light" role="status">
                    <span class="visually-hidden">Loading...</span>
                </div>
            </button>
        </div>
    </form>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        (() => {
            'use strict';

            const form = document.querySelector('form');
            const submitBtn = form.querySelector('button[type="submit"]');
            const otpInput = document.getElementById('otpInput');
            const otpError = document.getElementById('otp-error');
            const newPass = document.getElementById('newPass');
            const reNewPass = document.getElementById('reNewPass');

            // OTP from PHP session
            const generatedOtp = <?php echo json_encode($_SESSION['otp']); ?>;

            submitBtn.disabled = true;
            otpError.style.display = 'none';

            otpInput.addEventListener('input', () => {
                const otpVal = otpInput.value.trim();
                if (otpVal === '') {
                    otpError.style.display = 'none';
                    otpInput.classList.remove('is-invalid');
                    submitBtn.disabled = true;
                } else if (otpVal === String(generatedOtp)) {
                    otpError.style.display = 'none';
                    otpInput.classList.remove('is-invalid');
                    // Also check if new password and confirm password both filled and match to enable submit
                    if (newPass.value && reNewPass.value && newPass.value === reNewPass.value) {
                        submitBtn.disabled = false;
                    } else {
                        submitBtn.disabled = true;
                    }
                } else {
                    otpError.style.display = 'block';
                    otpInput.classList.add('is-invalid');
                    submitBtn.disabled = true;
                }
            });

            function validatePasswords() {
                if (newPass.value && reNewPass.value && newPass.value === reNewPass.value) {
                    if (otpInput.value.trim() === String(generatedOtp)) {
                        submitBtn.disabled = false;
                    } else {
                        submitBtn.disabled = true;
                    }
                } else {
                    submitBtn.disabled = true;
                }
            }

            newPass.addEventListener('input', validatePasswords);
            reNewPass.addEventListener('input', validatePasswords);

            form.addEventListener('submit', (event) => {
                otpInput.classList.remove('is-invalid');
                otpError.style.display = 'none';
                newPass.classList.remove('is-invalid');
                reNewPass.classList.remove('is-invalid');

                if (!form.checkValidity()) {
                    event.preventDefault();
                    event.stopPropagation();
                } else {
                    if (newPass.value !== reNewPass.value) {
                        newPass.classList.add('is-invalid');
                        reNewPass.classList.add('is-invalid');
                        alert("New password and Confirm password do not match.");
                        event.preventDefault();
                        event.stopPropagation();
                        return;
                    }

                    submitBtn.classList.add('loading');
                    submitBtn.disabled = true;
                }
                form.classList.add('was-validated');
            });
        })();
    </script>
</body>

</html>