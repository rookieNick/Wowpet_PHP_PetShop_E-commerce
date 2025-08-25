<?php
require_once(__DIR__ . '/../includes/database/promotionDA.php');
require_once(__DIR__ . '/../includes/utilities/generatePromoId.php');
session_start();
$user = isset($_SESSION['user']) ? $_SESSION['user'] : null;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    // Initialize variables
    $errors = [];
    $promotionDA = new promotionDA();

    // Fetch form data
    $promotionid = generatePromotionId();
    $description = trim($_POST['description'] ?? '');
    $discount = trim($_POST['discount'] ?? '');
    $startDate = date('Y-m-d', strtotime(trim($_POST['startDate'] ?? '')));
    $endDate = date('Y-m-d', strtotime(trim($_POST['endDate'] ?? ''))); //output date format: yyyy-mm-dd
    $status = 0;

    // Validate inputs
    if (!is_numeric($discount) || $discount < 0 || $discount > 99) {
        $errors[] = "Invalid discount Amount.";
    }
    if (empty($startDate)) {
        $errors[] = "startDate cannot be empty.";
    }
    if (empty($endDate)) {
        $errors[] = "endDate cannot be empty.";
    }

    // Check if endDate is after startDate
    if (!empty($startDate) && !empty($endDate)) {
        $startDateObj = new DateTime($startDate);
        $endDateObj = new DateTime($endDate);
        if ($endDateObj < $startDateObj) {
            $errors[] = "End date must be after the start date.";
        }
    }

    // If validation passes, create the new category
    if (empty($errors)) {
        $newPromo = [
            'promotionid' => $promotionid,
            'description' => $description,
            'discount' => $discount,
            'startDate' => $startDate,
            'endDate' => $endDate,
            'status' => $status,
            'created_by' => $user['id']
        ];

        if ($promotionDA->addPromotion($newPromo)) {
            unset($_SESSION['newPromo']);

            header("Location: /views/admin/addPromotion.php?success=1");
            exit;
        }
            $errors[] = "Failed to add Promotion. Please try again.";
        
    }
        // If there are errors, redirect back with error messages and form data
        $newPromo = [
            'description' => $description,
            'discount' => $discount,
            'startDate' => $startDate,
            'endDate' => $endDate
        ];

        $_SESSION['newPromo'] = $newPromo;
        $_SESSION['errors'] = $errors;

        header("Location: /views/admin/addPromotion.php?error=1");
        exit;
    
}
?>
