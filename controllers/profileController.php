<?php
require_once(__DIR__ . '/../includes/database/userDA.php');

session_start();
date_default_timezone_set('Asia/Kuala_Lumpur');
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    // Initialize variables
    $errors = [];
    $userDA = new UserDA();

    // Fetch form data
    $id = trim($_POST['id']);

    // Check which action was triggered
    if (isset($_POST['delete'])) {
        // Handle deletion
        $deletedBy = $_SESSION['user']['id'];
        $deletedDate = date("Y-m-d H:i:s");

        if ($userDA->deleteRecord($id, $deletedBy, $deletedDate)) {
            header("Location: /views/auth/login.php");
            exit;
        } else {
            $errors[] = "Failed to delete user. Please try again.";
        }
    } elseif (isset($_POST['save'])) {
        // Handle save/update

        $ic = trim($_POST['ic']);
        $firstName = trim($_POST['firstName']);
        $lastName = trim($_POST['lastName']);
        $username = trim($_POST['username']);
        $gmail = trim($_POST['gmail']);
        $phoneNumber = trim($_POST['phoneNumber']);
        $address = trim($_POST['address']);
        $gender = trim($_POST['gender']);
        $birthday = trim($_POST['birthday']);
        $password = $_POST['password'];
        $wallet = $_POST['wallet'];


        $tempUser = $userDA->getRecord($id);
        $status = $tempUser['status'];
        $position = $tempUser['position'];
        $memberPoint = $tempUser['memberPoint'];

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


        // Check for duplicates (excluding the current user)
        if ($userDA->isDuplicateGmailById($gmail, $id)) {
            $errors[] = "Email is already in use.";
        }
        if ($userDA->isDuplicateUsernameById($username, $id)) {
            $errors[] = "Username is already in use.";
        }
        if ($userDA->isDuplicatePhoneNumberById($phoneNumber, $id)) {
            $errors[] = "Phone number is already in use.";
        }

        if ($userDA->isDuplicateIcById($ic, $id)) {
            $errors[] = "IC is already in use.";
        }


        // If validation passes, update the user
        if (empty($errors)) {
            $updatedUser = [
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
                'password' => password_hash($password, PASSWORD_BCRYPT), // Re-hash password
                'updated_by' => $_SESSION['user']['id'], // Assuming session stores the admin's user ID
                'updated_date' => date("Y-m-d H:i:s"),
                'wallet' => $wallet,
                'status' => $status,
                'position' => $position,
                'memberPoint' => $memberPoint
            ];

            if ($userDA->editRecord($updatedUser)) {
                // Update the session with the new values
                $_SESSION['user']['id'] = $updatedUser['id'];
                $_SESSION['user']['ic'] = $updatedUser['ic'];
                $_SESSION['user']['firstName'] = $updatedUser['firstName'];
                $_SESSION['user']['lastName'] = $updatedUser['lastName'];
                $_SESSION['user']['username'] = $updatedUser['username'];
                $_SESSION['user']['gmail'] = $updatedUser['gmail'];
                $_SESSION['user']['phoneNumber'] = $updatedUser['phoneNumber'];
                $_SESSION['user']['address'] = $updatedUser['address'];
                $_SESSION['user']['gender'] = $updatedUser['gender'];
                $_SESSION['user']['birthday'] = $updatedUser['birthday'];
                $_SESSION['user']['updated_by'] = $updatedUser['updated_by'];
                $_SESSION['user']['updated_date'] = $updatedUser['updated_date'];
                $_SESSION['user']['wallet'] = $updatedUser['wallet'];
                $_SESSION['user']['password'] = $password;
                $_SESSION['user']['status'] = $status;
                $_SESSION['user']['position'] = $position;
                $_SESSION['user']['memberPoint'] = $memberPoint;

                header("Location: /views/user/profile.php?success=1");
                exit;
            } else {
                $errors[] = "Failed to update profile. Please try again.";
            }
        }
    }

    // If there are errors, store them in the session and redirect back
    $_SESSION['errors'] = $errors;
    header("Location: /views/user/profile.php?error=1");
    exit;
}
