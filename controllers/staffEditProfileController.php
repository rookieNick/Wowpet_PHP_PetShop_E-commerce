<?php
session_start();
require_once(__DIR__ . '/../includes/utilities/generateUserId.php');
require_once(__DIR__ . '/../includes/database/userDA.php');

//currentLogin user
$user = isset($_SESSION['user']) ? $_SESSION['user'] : null;


// Fetch form data
$accountID = trim($_POST['accountID']);
$ic = trim($_POST['ic']);
$firstName = trim($_POST['firstName']);
$lastName = trim($_POST['lastName']);
$gmail = trim($_POST['gmail']);
$phoneNumber = trim($_POST['phoneNumber']);
$gender = trim($_POST['gender']);
$username = trim($_POST['username']);
$birthday = $_POST['birthday'];
$password = $_POST['password'];
$status = "Active";
$created_date = $_POST['created_date'];
date_default_timezone_set('Asia/Kuala_Lumpur');
$updated_date = date('Y-m-d'); //auto set the updated date to today
$position = $user['position'];
$wallet = 0.0;

$created_by = $_POST['created_by'];
$updated_by = $user['id'];

// Validation variables
$errorMsgProfile = "";

// Password validation
if (empty($password)) {
    $errorMsgProfile .= "Password cannot be empty\n";
} elseif (strlen($password) < 6 || 
          !preg_match('/[a-z]/', $password) || 
          !preg_match('/[A-Z]/', $password) || 
          !preg_match('/[0-9]/', $password) || 
          !preg_match('/[\W_]/', $password)) {
    $errorMsgProfile .= "Password must be at least 6 characters and include a lowercase letter, uppercase letter, number, and special character\n";
}

// IC validation
if (empty($ic)) {
    $errorMsgProfile .= "IC cannot be empty\n";
} elseif (strlen($ic) !== 12 || !ctype_digit($ic)) {
    $errorMsgProfile .= "IC must be 12 digits and contain only numbers\n";
}

// Name validation
if (empty($firstName)) {
    $errorMsgProfile .= "First name cannot be empty\n";
} elseif (!preg_match('/^[a-zA-Z ]+$/', $firstName)) {
    $errorMsgProfile .= "First name can only contain alphabets and spaces\n";
}

if (empty($lastName)) {
    $errorMsgProfile .= "Last name cannot be empty\n";
} elseif (!preg_match('/^[a-zA-Z ]+$/', $lastName)) {
    $errorMsgProfile .= "Last name can only contain alphabets and spaces\n";
}

// Phone number validation
if (empty($phoneNumber)) {
    $errorMsgProfile .= "Phone number cannot be empty\n";
} elseif (!preg_match('/^\d+$/', $phoneNumber)) {
    $errorMsgProfile .= "Phone number can only contain numbers\n";
}

// Birthday validation
if (empty($birthday)) {
    $errorMsgProfile .= "Birthday cannot be empty\n";
} else {
    try {
        $birthdayDate = new DateTime($birthday);
        if ($birthdayDate > new DateTime()) {
            $errorMsgProfile .= "Birthday must be before today\n";
        }
    } catch (Exception $e) {
        $errorMsgProfile .= "Invalid birthday format\n";
    }
}


// Check for duplicate entries in the database
$userDA = new UserDA();
if ($userDA->isDuplicateIcById($ic, $accountID)) {
    $errorMsgProfile .= "IC already exists.\n";
}
if ($userDA->isDuplicateUsernameById($username, $accountID)) {
    $errorMsgProfile .= "Username already exists.\n";
}
if ($userDA->isDuplicatePhoneNumberById($phoneNumber, $accountID)) {
    $errorMsgProfile .= "Phone number already exists.\n";
}
if ($userDA->isDuplicateGmailById($gmail, $accountID)) {
    $errorMsgProfile .= "Email already exists.\n";
}

// If validation passes, update the account
if ($errorMsgProfile == "") {
    $account = [
        'id' => $accountID,
        'ic' => $ic,
        'firstName' => $firstName,
        'lastName' => $lastName,
        'password' => password_hash($password, PASSWORD_BCRYPT), // Hash password
        'gmail' => $gmail,
        'phoneNumber' => $phoneNumber,
        'gender' => $gender,
        'address' => null,
        'username' => $username,
        'birthday' => $birthday,
        'status' => $status,
        'created_date' => $created_date,
        'updated_date' => $updated_date, // Auto-set to today's date
        'position' => $position,
        'wallet' => $wallet,
        'created_by' => $created_by,
        'updated_by' => $updated_by
    ];

    if($userDA->editRecord($account)){
        // Retrieve updated account
        $updatedAccount = $userDA->getRecord($accountID);
        // $_SESSION['account'] = $updatedAccount;
        $_SESSION['user'] = $updatedAccount;

        // Redirect to success page
        header("Location: /views/admin/staffEditProfile.php?success=1");
        exit();
    }
    else{
        // Redirect back to form with error
        header("Location: /views/admin/staffEditProfile.php?error=1");
        exit();
    }




} else {
    // Store error messages and form data in session for re-rendering the form
    $_SESSION['errorMsgProfile'] = $errorMsgProfile;
    $_SESSION['accountReturn'] = [
        'id' => $accountID,
        'ic' => $ic,
        'firstName' => $firstName,
        'lastName' => $lastName,
        'gmail' => $gmail,
        'phoneNumber' => $phoneNumber,
        'gender' => $gender,
        'address' => $address,
        'username' => $username,
        'birthday' => $birthday,
        'position' => $position,
        'password' => $password,
    ];

    // Redirect back to form with error
    header("Location: /views/admin/staffEditProfile.php?error=1");
    exit();
}
?>
