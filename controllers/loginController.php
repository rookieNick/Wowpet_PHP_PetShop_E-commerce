<?php
session_start();
require_once(__DIR__ . '/../includes/database/userDA.php');
require_once(__DIR__ . '/../includes/utilities/unsetStaffLogin.php');

// Initialize login attempts
if (!isset($_SESSION['login_attempts'])) {
    $_SESSION['login_attempts'] = 0;
    $_SESSION['last_attempt_time'] = null;
}

// Check if the user is blocked
if ($_SESSION['login_attempts'] >= 3) {
    $timeSinceLastAttempt = time() - $_SESSION['last_attempt_time'];
    $blockDuration = 300; // Block for 5 minutes (300 seconds)

    if ($timeSinceLastAttempt < $blockDuration) {
        // Still blocked
        header("Location: ../views/auth/login.php?error=too_many_attempts");
        exit;
    } else {
        // Reset attempts after timeout
        $_SESSION['login_attempts'] = 0;
        $_SESSION['last_attempt_time'] = null;
    }
}

// Redirect to login page with error if username or password is not set
if (empty($_POST['username']) || empty($_POST['password'])) {
    header("Location: ../views/auth/login.php?error=1");
    exit;
}

// Fetch username and password from POST request
$username = trim($_POST['username']);
$password = trim($_POST['password']);

// Initialize userDA object
$userDA = new UserDA();

try {
    // Call loginValidation function
    $user = $userDA->loginValidation($username, $password);

    if ($user) {

        // Reset login attempts on successful login
        $_SESSION['login_attempts'] = 0;
        $_SESSION['last_attempt_time'] = null;


        // Save user details in session
        $_SESSION['user'] = [
            'id' => $user['id'],
            'firstName' => $user['firstName'],
            'lastName' => $user['lastName'],
            'username' => $user['username'],
            'password' => $password, //unhashed version
            'gmail' => $user['gmail'],
            'phoneNumber' => $user['phoneNumber'],
            'gender' => $user['gender'],
            'address' => $user['address'],
            'ic' => $user['ic'],
            'birthday' => $user['birthday'],
            'position' => $user['position'],
            'status' => $user['status'],
            'wallet' => $user['wallet'],
            'created_by' => $user['created_by'],
            'updated_by' => $user['updated_by'],
            'created_date' => $user['created_date'],
            'updated_date' => $user['updated_date'],
            'profile_file_path' => $user['profile_file_path'],
            'memberPoint' => $user['memberPoint']
        ];

        // Handle Remember Me
        if ($_POST["remember_me"] == 'remember') {
            $hour = time() + 3600 * 24 * 30; // Set cookie for 30 days
            setcookie('username', $username, $hour, "/views/auth/login.php");
            setcookie('password', $password, $hour, "/views/auth/login.php");
        } else {
            // Unset the cookies if "Remember Me" is not ticked
            setcookie('username', '', time() - 3600, "/views/auth/login.php");
            setcookie('password', '', time() - 3600, "/views/auth/login.php");
        }

        // Redirect to index or appropriate page
        if ($user['position'] == 'Staff' || $user['position'] == 'Manager') { 
            header("Location: /views/admin/staffHome.php");
            exit;
        }
        else {
            header("Location: /");
            exit;
        }
        
    } else {

        //check if is the unset staff using accId and password to login
        unsetStaffLogin($username, $password);

        // Increment login attempts on failure
        $_SESSION['login_attempts']++;
        $_SESSION['last_attempt_time'] = time();

        if ($_SESSION['login_attempts'] >= 3) {
            header("Location: ../views/auth/login.php?error=too_many_attempts");
        } else {
            header("Location: ../views/auth/login.php?error=1");
        }
        exit;
    }
} catch (PDOException $ex) {
    // Log the error and redirect with error message
    error_log("Login Error: " . $ex->getMessage());
    header("Location: /views/auth/login.php?error=1");
    exit;
}
