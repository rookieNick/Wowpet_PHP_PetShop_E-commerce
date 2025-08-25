<?php
// Include necessary files for database connection and session management
require_once(__DIR__ . '/../includes/database/userDA.php');

// Start the session to get user details (if needed)
session_start();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $amount = trim($_POST['amount']);


    // Proceed to update user balance
    try {
        // Assuming UserDA has a method for retrieving and updating user balance
        $userDA = new UserDA();

        $id = $_POST['id'];
        $wallet = $_POST['wallet'];

        // Get current balance of the user
        $currentBalance = $wallet;
        if($currentBalance == null){
            $currentBalance = 0;
        }

        // Add the amount to the current balance
        $newBalance = $currentBalance + $amount;

        // Update the user's balance
        $userDA->updateUserBalance($id, $newBalance);

        //update session user wallet
        $_SESSION['user']['wallet'] = $newBalance;

        header('Location: /views/user/profile.php');
    } catch (Exception $e) {
        // Handle exception (for example, if the database connection fails)
        $_SESSION['errors'] = ["An error occurred: " . $e->getMessage()];
        header('Location: /views/payment/topUp.php');
        exit;
    }
}
