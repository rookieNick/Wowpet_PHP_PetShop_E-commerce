<?php 
require_once(__DIR__ . '/../../includes/helper/buttonHelper.php');
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Forgot Password</title>

    <!-- CSS -->
    <link rel="stylesheet" href="../../assets/css/forgotPassword.css">

    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script src="../../assets/js/forgotPassword.js"></script>
    <script src="../../assets/js/showForgotPassword.js"></script>
    <script src="/assets/js/blockInspect.js"></script>

</head>
<body>

    <section class="container forms">
        <div class="form forgot-password">
            <div class="form-content">
                <header>Forgot Password</header>
                <form id="forgotPasswordForm" method="post">

                    <div class="field input-field">
                        <?php html_email('gmail', "placeholder='Email' class='input' id='gmail' required"); ?>
                    </div>

                    <div class="otp">
                        <div class="field input-field">
                            <?php html_text('otp', "placeholder='Enter OTP' class='input' id='otp' disabled required"); ?>
                        </div>
                        <div class="field button-field" style="width:100px">
                            <button type="button" onclick="sendOTP()">Send OTP</button>
                        </div>
                    </div>

                    <div class="field input-field">
                        <?php html_password('newPassword', "placeholder='New Password' class='password' id='newPassword' disabled required"); ?>
                    </div>
                    <div>
                        <input type="checkbox" id="showPassword">
                        <label for="showPassword">Show Password</label>
                    </div>
                    <small style="color: red">Password length must be more than 6 and include at least 1 lower, upper, special, number character</small>

                    <div class="field button-field">
                        <button type="button" onclick="resetPassword()">Reset Password</button>
                    </div>
                </form>

                <div class="form-link">
                    <span>Remember your password? <a href="/views/auth/login.php" class="link">Login</a></span>
                </div>
            </div>
        </div>
    </section>

</body>

</html>