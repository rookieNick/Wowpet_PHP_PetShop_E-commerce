<?php
require_once(__DIR__ . '/../includes/database/userDA.php');
require_once(__DIR__ . '/../includes/utilities/generateUserId.php');

session_start();
date_default_timezone_set('Asia/Kuala_Lumpur');
if ($_SERVER['REQUEST_METHOD'] === 'POST') {




    // Call the function to generate a new user ID
    $id = generateUserId();

    // Retrieve other parameters from the form submission
    $firstName = trim($_POST['firstName']);
    $lastName = trim($_POST['lastName']);
    $gmail = trim($_POST['gmail']);
    $phoneNumber = trim($_POST['phoneNumber']);
    $gender = trim($_POST['gender']);
    $address = trim($_POST['address']);
    $ic = trim($_POST['ic']);
    $username = trim($_POST['username']);
    $password = $_POST['password'];
    $confirmPassword = $_POST['confirmPassword'];
    $birthday = $_POST['birthday'];
    $position = "Customer";  // Default position for the user
    $created_by = $id;       // Use the generated ID for created_by
    $updated_by = $id;       // Use the generated ID for updated_by
    $memberPoint = 0;       // Use the generated ID for updated_by

    $user = [
        'firstName' => $firstName,
        'lastName' => $lastName,
        'password' => $password,
        'confirmPassword' => $confirmPassword,
        'gmail' => $gmail,
        'phoneNumber' => $phoneNumber,
        'gender' => $gender,
        'address' => $address,
        'ic' => $ic,
        'username' => $username,
        'birthday' => $birthday
    ];

    $errors = [];

    // Validate inputs

    // First name validation
    if (empty($firstName)) {
        $errors[] = "First name cannot be empty.";
    } elseif (!preg_match('/^[a-zA-Z ]+$/', $firstName)) {
        $errors[] = "First name can only contain alphabets and spaces.";
    }

    // Last name validation
    if (empty($lastName)) {
        $errors[] = "Last name cannot be empty.";
    } elseif (!preg_match('/^[a-zA-Z ]+$/', $lastName)) {
        $errors[] = "Last name can only contain alphabets and spaces.";
    }

    // Email validation
    if (empty($gmail)) {
        $errors[] = "Email cannot be empty.";
    } elseif (!filter_var($gmail, FILTER_VALIDATE_EMAIL)) {
        $errors[] = "Invalid email format.";
    }

    // Phone number validation
    if (empty($phoneNumber)) {
        $errors[] = "Phone number cannot be empty.";
    } elseif (!preg_match('/^\d+$/', $phoneNumber)) {
        $errors[] = "Phone number can only contain numbers.";
    }

    // IC validation
    if (empty($ic)) {
        $errors[] = "IC cannot be empty.";
    } elseif (strlen($ic) !== 12 || !ctype_digit($ic)) {
        $errors[] = "IC must be 12 digits long.";
    }

    // Password and confirm password validation
    if (empty($password) || empty($confirmPassword)) {
        $errors[] = "Password and confirm password cannot be empty.";
    } elseif ($password !== $confirmPassword) {
        $errors[] = "Passwords do not match.";
    } elseif (
        strlen($password) < 6 ||
        !preg_match('/[a-z]/', $password) || // At least one lowercase letter
        !preg_match('/[A-Z]/', $password) || // At least one uppercase letter
        !preg_match('/\d/', $password) ||    // At least one digit
        !preg_match('/[\W_]/', $password)    // At least one special character
    ) {
        $errors[] = "Invalid password format.";
    }

    // Birthday validation
    if (empty($birthday)) {
        $errors[] = "Birthday cannot be empty.";
    } else {
        if (!DateTime::createFromFormat('Y-m-d', $birthday) || new DateTime($birthday) > new DateTime()) {
            $errors[] = "Invalid or future date for birthday.";
        }
    }


    // Check for duplicates in the database using UserDA
    $userDA = new UserDA();
    if ($userDA->isDuplicateIC($ic)) {
        $errors[] = "IC already exists.";
    }
    if ($userDA->isDuplicateUsername($username)) {
        $errors[] = "Username already exists.";
    }
    if ($userDA->isDuplicatePhoneNumber($phoneNumber)) {
        $errors[] = "Phone number already exists.";
    }
    if ($userDA->isDuplicateGmail($gmail)) {
        $errors[] = "Email already exists.";
    }

    // If no errors, save the account
    if (empty($errors)) {

        // Store user data in an associative array
        $user = [
            'id' => $id,
            'firstName' => $firstName,
            'lastName' => $lastName,
            'password' => password_hash($password, PASSWORD_BCRYPT), // Hash password
            'gmail' => $gmail,
            'phoneNumber' => $phoneNumber,
            'gender' => $gender,
            'address' => $address,
            'ic' => $ic,
            'username' => $username,
            'birthday' => $birthday,
            'position' => $position,
            'status' => 'Active',
            'wallet' => '0.00', // Example wallet amount, change as needed
            'created_by' => $created_by,
            'updated_by' => $updated_by,
            'created_date' => date("Y-m-d H:i:s"),
            'updated_date' => date("Y-m-d H:i:s"),
            'memberPoint' => $memberPoint
        ];

        if ($userDA->addRecord($user)) {
            header("Location:  /views/auth/login.php?success=1");
            exit;
        } else {
            $errors[] = "Failed to save the account.";
        }
    }

    // Redirect back to the signup page with errors
    if (!empty($errors)) {
        $_SESSION['errors'] = $errors;
        $_SESSION['account'] = $user;
        header("Location: /views/auth/signup.php?error=1");
        exit;
    }
}
