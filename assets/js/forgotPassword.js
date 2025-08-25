
// Function to check password format
function checkPasswordFormat() {
    var password = document.getElementById("newPassword").value;
    var errorMessage = document.getElementById("passwordError");

    // Regular expression for password validation
    var passwordRegex = /^(?=.*[a-z])(?=.*[A-Z])(?=.*\d)(?=.*[@$!%*?&])[A-Za-z\d@$!%*?&]{6,}$/;

    if (!passwordRegex.test(password)) {
        return false;
    } else {
        return true;
    }
}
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

    fetch('/controllers/forgotPasswordController.php', {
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
                document.getElementById("newPassword").disabled = false;
                // document.getElementById("showPassword").disabled = false;
            } else if (responseText.includes("Failed to send OTP") || responseText.includes("Email not found")) {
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

function resetPassword() {
    var otp = document.getElementById("otp").value;
    var newPassword = document.getElementById("newPassword").value;

    if (otp === "" || newPassword === "") {
        Swal.fire({
            icon: 'error',
            title: 'Error',
            text: 'Please enter OTP and new password.'
        });
        return false;
    }

    if (checkPasswordFormat(newPassword) == false) {
        Swal.fire({
            icon: 'error',
            title: 'Error',
            text: 'Please enter valid password format.'
        });
        return false;
    }

    var formData = new FormData();
    formData.append('otp', otp);
    formData.append('newPassword', newPassword);

    fetch('/controllers/forgotPasswordController.php', {
        method: 'POST',
        body: formData
    })
        .then(response => response.text()) // Get the raw text response
        .then(responseText => {
            console.log('Raw response:', responseText); // Log the raw response for debugging
            if (responseText.includes("Password reset successfully")) {
                Swal.fire({
                    icon: 'success',
                    title: 'Password Reset',
                    text: 'Your password has been successfully reset.'
                }).then(() => {
                    window.location.href = '/views/auth/login.php'; // Redirect to login page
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
