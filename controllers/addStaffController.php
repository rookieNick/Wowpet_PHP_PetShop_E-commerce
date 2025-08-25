<?php
require_once(__DIR__ . '/../includes/database/userDA.php');
require_once(__DIR__ . '/../includes/utilities/generateUserId.php');
session_start();
$userDA = new UserDA();
$user = isset($_SESSION['user']) ? $_SESSION['user'] : null;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = generateUserId();
    $gmail = trim($_POST['gmail'] ?? '');
    $password = trim($_POST['password'] ?? '');
    $confirmPassword = trim($_POST['confirmPassword'] ?? '');
    $position = "Staff";
    $createdBy = $user['id'] ?? '';
    $updatedBy = $user['id'] ?? '';
    date_default_timezone_set('Asia/Kuala_Lumpur');
    $createdDate = date("Y-m-d H:i:s");
    $status = "Unset";

    $errorMsg = "";

    if (
        strlen($password) < 6 ||
        !preg_match('/[a-z]/', $password) || // At least one lowercase letter
        !preg_match('/[A-Z]/', $password) || // At least one uppercase letter
        !preg_match('/\d/', $password) ||    // At least one digit
        !preg_match('/[\W_]/', $password)    // At least one special character
    ) {
        $errorMsg = "Invalid Password Format.\n";
    }
    if (!($password === $confirmPassword)) {
        $errorMsg .= "Password not match\n";
    }

    // Check for duplicates
    if ($userDA->isDuplicateGmail($gmail)) {
        $errorMsg .= "Email is already in use.\n";
    }


    // If validation passes, create the new staff
    if ($errorMsg === "") {
        $newStaff = [
            'id' => $id,
            'gmail' => $gmail,
            'password' => password_hash($password, PASSWORD_BCRYPT),
            'status' => $status,
            'position' => $position,
            'created_by' => $createdBy,
            'updated_by' => $updatedBy,
            'created_date' => $createdDate,
            'updated_date' => $createdDate
        ];

        //retrieve new account (updated ver)
        if($userDA->addNewStaff($newStaff)){
            $registerStaffAccount = $userDA->findAccountFromGmail($gmail);
            $newStaffId = $registerStaffAccount['id'];
            $returnedNewStaff = [
                'gmail' => $gmail,
                'password' => $password,  //dont hash, for manager screenshot
                'id' => $newStaffId,
                'created_by' => $createdBy,
                'updated_by' => $updatedBy
            ];
            $_SESSION['registerStaffAccount'] = $returnedNewStaff;

            header("Location: /views/admin/registerStaffSuccessful.php");
            exit;
        }
        else{

        }
    }
    else{
        $returnedNewStaff = [
            'gmail' => $gmail,
            'password' => $password,
            'confirmPassword' => $confirmPassword
        ];

        $_SESSION['returnedNewStaff'] = $returnedNewStaff;
        $_SESSION['errorMsg'] = $errorMsg;
        header("Location: /views/admin/addStaff.php?error=1");
        exit;
    }

}