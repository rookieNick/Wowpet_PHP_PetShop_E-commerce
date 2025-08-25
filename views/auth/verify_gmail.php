<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Verify Gmail</title>

    <!-- CSS -->
    <link rel="stylesheet" href="../../assets/css/forgotPassword.css">

    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script src="/assets/js/blockInspect.js"></script>

    <script>
        function sendOTP() {
            var email = document.getElementById("gmail").value;

            if (email === "") {
                Swal.fire({
                    icon: 'error',
                    title: 'Error',
                    text: 'Please enter a valid email address.'
                });
                return false;
            }

            var formData = new FormData();
            formData.append('gmail', email);

            fetch('/controllers/verifyGmailController.php', {
                    method: 'POST',
                    body: formData
                })
                .then(response => response.text()) // Get the raw text response
                .then(responseText => {
                    console.log('Raw response:', responseText); // Log the raw response for debugging
                    if (responseText.includes("OTP sent")) {
                        Swal.fire({
                            icon: 'success',
                            title: 'OTP Sent',
                            text: 'An OTP has been sent to your email address.'
                        });
                        document.getElementById("gmail").disabled = true;
                        document.getElementById("otp").disabled = false;
                    } else if (responseText.includes("Failed to send OTP") || responseText.includes("Email not found") || responseText.includes("Email already in use")) {
                        Swal.fire({
                            icon: 'error',
                            title: 'Error',
                            text: responseText
                        });
                    }
                })
                .catch(error => {
                    console.error(error);
                    Swal.fire({
                        icon: 'error',
                        title: 'Error',
                        text: 'Something went wrong.'
                    });
                });
        }

        function checkOTP() {
            var otp = document.getElementById("otp").value;

            if (otp === "") {
                Swal.fire({
                    icon: 'error',
                    title: 'Error',
                    text: 'Please enter OTP and new password.'
                });
                return false;
            }



            var formData = new FormData();
            formData.append('otp', otp);

            fetch('/controllers/verifyGmailController.php', {
                    method: 'POST',
                    body: formData
                })
                .then(response => response.text()) // Get the raw text response
                .then(responseText => {
                    console.log('Raw response:', responseText); // Log the raw response for debugging
                    if (responseText.includes("Verified Gmail")) {
                        Swal.fire({
                            icon: 'success',
                            title: 'Gmail Verified',
                            text: 'Gmail Verified, proceed to Signup form.'
                        }).then(() => {
                            window.location.href = '/views/auth/signup.php'; // Redirect to login page
                        });
                    } else if (responseText.includes("Invalid OTP")) {
                        Swal.fire({
                            icon: 'error',
                            title: 'Error',
                            text: responseText
                        });
                    }
                })
                .catch(error => {
                    console.error(error);
                    Swal.fire({
                        icon: 'error',
                        title: 'Error',
                        text: 'Something went wrong.'
                    });
                });
        }
    </script>
</head>

<body>

    <section class="container forms">
        <div class="form forgot-password">
            <div class="form-content">
                <header>Verify Gmail</header>
                <form id="forgotPasswordForm" method="post">

                    <div class="field input-field">
                        <input type="email" placeholder="Email" class="input" name="gmail" id="gmail" required>
                    </div>

                    <div class="otp">
                        <div class="field input-field">
                            <input type="text" placeholder="Enter OTP" class="input" name="otp" id="otp" disabled required>
                        </div>
                        <div class="field button-field" style="width:100px">
                            <button type="button" onclick="sendOTP()">Send OTP</button>
                        </div>

                    </div>
                    <div class="field button-field">
                        <button type="button" onclick="checkOTP()">Proceed to Sign Up</button>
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