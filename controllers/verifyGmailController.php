<?php
session_start();
require_once(__DIR__ . '/../includes/database/userDA.php');
require_once(__DIR__ . '/../includes/utilities/emailSender.php');

$userDA = new UserDA();

if ($_SERVER['REQUEST_METHOD'] == 'POST') {

    // Handle sending OTP
    if (isset($_POST['gmail'])) {

        $email = $_POST['gmail'];

        //check email duplicate
        if (!($userDA->isDuplicateGmail($email))) {
            $otp = rand(100000, 999999); // Generate a 6-digit OTP
            $_SESSION['otp'] = $otp; // Store OTP in session for later verification
            $_SESSION['email'] = $email; // Store email for later
    
            // Send OTP to email
            $emailSender = new EmailSender();
            if ($emailSender->sendOTP($email, $otp)) {
                echo "OTP sent to your email."; // Send plain text response
            } else {
                echo "Failed to send OTP. Please try again."; // Send plain text response
            }
        } else {
            echo "Email already in use";
        }

        
    }

    // Handle resetting password
    if (isset($_POST['otp'])) {
        $enteredOtp = $_POST['otp'];
        $email = $_SESSION['email'];

        if ($enteredOtp == $_SESSION['otp']) {

            unset($_SESSION['otp']);
            // unset($_SESSION['email']);

            echo "Verified Gmail."; // Send plain text response
        } else {
            echo "Invalid OTP."; // Send plain text response
        }
    }
}
