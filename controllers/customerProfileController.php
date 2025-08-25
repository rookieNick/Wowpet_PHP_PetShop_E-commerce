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
            header("Location: /views/admin/customerProfile.php?id=".$id."&deleted=1");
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
                'updated_by' => $_SESSION['user']['id'], // Assuming session stores the admin's user ID
                'updated_date' => date("Y-m-d H:i:s")
            ];

            if ($userDA->staffEditRecord($updatedUser)) {

                header("Location: /views/admin/customerProfile.php?id=".$id."&success=1");
                exit;
            } else {
                $errors[] = "Failed to update profile. Please try again.";
            }
        }
    } elseif (isset($_POST['activate'])) {
        // Handle activation of the user
        $activatedBy = $_SESSION['user']['id'];
        $activatedDate = date("Y-m-d H:i:s");

        if ($userDA->activateUser($id, $activatedBy, $activatedDate)) {
            header("Location: /views/admin/customerProfile.php?id=".$id."&activated=1");
            exit;
        } else {
            $errors[] = "Failed to activate user. Please try again.";
        }
    }


    // If there are errors, store them in the session and redirect back
    $_SESSION['errors'] = $errors;
    header("Location: /views/admin/customerProfile.php?id=".$id."&error=1");
    exit;
}
