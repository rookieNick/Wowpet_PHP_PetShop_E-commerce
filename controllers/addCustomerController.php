<?php
require_once(__DIR__ . '/../includes/database/userDA.php');
require_once(__DIR__ . '/../includes/utilities/generateUserId.php');
session_start();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $user = $_SESSION['user'];

    // Initialize variables
    $errors = [];
    $userDA = new UserDA();

    // Fetch form data
    $id = generateUserId();
    $ic = trim($_POST['ic'] ?? '');
    $firstName = trim($_POST['firstName'] ?? '');
    $lastName = trim($_POST['lastName'] ?? '');
    $username = trim($_POST['username'] ?? '');
    $gmail = trim($_POST['gmail'] ?? '');
    $phoneNumber = trim($_POST['phoneNumber'] ?? '');
    $address = trim($_POST['address'] ?? '');
    $gender = trim($_POST['gender'] ?? '');
    $birthday = trim($_POST['birthday'] ?? '');
    $password = $_POST['password'] ?? '';
    $wallet = $_POST['wallet'] ?? 0;
    $status = "Active";
    $position = "Customer";
    $createdBy = $user['id'] ?? '';
    $updatedBy = $user['id'] ?? '';
    date_default_timezone_set('Asia/Kuala_Lumpur');
    $createdDate = date("Y-m-d H:i:s");
    $updatedDate = date("Y-m-d H:i:s");
    $memberPoint = 0;

    // Validate inputs
    if (empty($firstName)) {
        $errors[] = "First name cannot be empty.";
    } elseif (!preg_match('/^[a-zA-Z ]+$/', $firstName)) {
        $errors[] = "First name can only contain alphabets and spaces.";
    }

    if (empty($lastName)) {
        $errors[] = "Last name cannot be empty.";
    } elseif (!preg_match('/^[a-zA-Z ]+$/', $lastName)) {
        $errors[] = "Last name can only contain alphabets and spaces.";
    }

    if (empty($gmail)) {
        $errors[] = "Email cannot be empty.";
    } elseif (!filter_var($gmail, FILTER_VALIDATE_EMAIL)) {
        $errors[] = "Invalid email format.";
    }

    if (empty($phoneNumber)) {
        $errors[] = "Phone number cannot be empty.";
    } elseif (!preg_match('/^\d+$/', $phoneNumber)) {
        $errors[] = "Phone number can only contain numbers.";
    }

    if (empty($birthday)) {
        $errors[] = "Birthday cannot be empty.";
    } elseif (!DateTime::createFromFormat('Y-m-d', $birthday) || new DateTime($birthday) > new DateTime()) {
        $errors[] = "Invalid or future date for birthday.";
    }

    if (empty($ic)) {
        $errors[] = "IC cannot be empty.";
    } elseif (strlen($ic) !== 12 || !ctype_digit($ic)) {
        $errors[] = "IC must be 12 digits long.";
    }

    if (empty($password)) {
        $errors[] = "Password cannot be empty.";
    } elseif (
        strlen($password) < 6 ||
        !preg_match('/[a-z]/', $password) || // At least one lowercase letter
        !preg_match('/[A-Z]/', $password) || // At least one uppercase letter
        !preg_match('/\d/', $password) ||    // At least one digit
        !preg_match('/[\W_]/', $password)    // At least one special character
    ) {
        $errors[] = "Invalid Password Format.";
    }


    // Check for duplicates
    if ($userDA->isDuplicateGmail($gmail)) {
        $errors[] = "Email is already in use.";
    }
    if ($userDA->isDuplicateUsername($username)) {
        $errors[] = "Username is already in use.";
    }
    if ($userDA->isDuplicatePhoneNumber($phoneNumber)) {
        $errors[] = "Phone number is already in use.";
    }
    if ($userDA->isDuplicateIc($ic)) {
        $errors[] = "IC is already in use.";
    }

    // If validation passes, create the new customer
    if (empty($errors)) {
        $newCustomer = [
            'id' => $id,
            'ic' => $ic,
            'firstName' => $firstName,
            'lastName' => $lastName,
            'username' => $username,
            'gmail' => $gmail,
            'phoneNumber' => $phoneNumber,
            'address' => $address,
            'gender' => $gender,
            'birthday' => $birthday,
            'password' => password_hash($password, PASSWORD_BCRYPT),
            'wallet' => $wallet,
            'status' => $status,
            'position' => $position,
            'created_by' => $createdBy,
            'updated_by' => $updatedBy,
            'created_date' => $createdDate,
            'updated_date' => $updatedDate,
            'memberPoint' => $memberPoint
        ];

        if ($userDA->addRecord($newCustomer)) {
            unset($_SESSION['newCustomer']);

            header("Location: /views/admin/addCustomer.php?success=1");
            exit;
        } else {
            $errors[] = "Failed to add customer. Please try again.";
        }
    } else {
        // If there are errors, redirect back with error messages
        $newCustomer = [
            'id' => $id,
            'ic' => $ic,
            'firstName' => $firstName,
            'lastName' => $lastName,
            'username' => $username,
            'gmail' => $gmail,
            'phoneNumber' => $phoneNumber,
            'address' => $address,
            'gender' => $gender,
            'birthday' => $birthday,
            'password' => $password,
            'wallet' => $wallet,
            'status' => $status,
            'position' => $position,
            'created_by' => $createdBy,
            'updated_by' => $updatedBy,
            'created_date' => $createdDate,
            'updated_date' => $updatedDate,
            'memberPoint' => $memberPoint
        ];

        $_SESSION['newCustomer'] = $newCustomer;

        $_SESSION['errors'] = $errors;
        header("Location: /views/admin/addCustomer.php?error=1");
        exit;
    }
}
