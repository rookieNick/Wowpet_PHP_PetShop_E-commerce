<?php
require_once(__DIR__ . '/../includes/database/promotionDA.php');
session_start();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    
    // Initialize variables
    $errors = [];
    $promotionDA = new promotionDA();
    
    // Fetch form data
    $promotionid = trim($_POST['promoId'] ?? '');
    $description = trim($_POST['description'] ?? '');
    $discount = trim($_POST['discount'] ?? '');
    $startDate = date('Y-m-d', strtotime(trim($_POST['startDate'] ?? '')));
    $endDate = date('Y-m-d', strtotime(trim($_POST['endDate'] ?? ''))); //output date format: yyyy-mm-dd

    $promo = $promotionDA->getPromotionById($promotionid);
    $status = $promo['STATUS'];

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



    // If validation passes, create the new promo
    if (empty($errors)) {
        $newPromo = [
            'promotionid' => $promotionid,
            'description' => $description,
            'discount' => $discount,
            'startDate' => $startDate,
            'endDate' => $endDate,
            'status' => $status
        ];
        if (isset($_POST['updateBtn'])) {
            $success = $promotionDA->updatePromotion($promotionid, $newPromo);
            // if(!$success){
            //     $errors[] = "Failed to activate Promotion. Corrupted Date.";
            // }
        } elseif (isset($_POST['deactivateBtn'])) {
            $success = $promotionDA->setStatus($promotionid, 0);
        } elseif (isset($_POST['activateBtn'])) {
            $success = $promotionDA->promoSetActive($startDate, $endDate);  //check corrupted
            if(!$success){
                $errors[] = "Promotion Date Corrupted!";
            }
            else{
                $success = $promotionDA->setStatus($promotionid, 1);
            }

        } else {
            error_log("No recognized button pressed");
        }

        if($success){
            unset($_SESSION['newPromo']);
            header("Location: /views/admin/promoProfile.php?id={$newPromo['promotionid']}&success=1");
            exit;
        }
        else{
            $errors[] = "Failed to activate Promotion. Please try again.";
        }

        if($errors){

            $newPromo = [
                'description' => $description,
                'discount' => $discount,
                'startDate' => $startDate,
                'endDate' => $endDate
            ];
            
            $_SESSION['errors'] = $errors;
            $_SESSION['newPromo'] = $newPromo;
            header("Location: /views/admin/promoProfile.php?id={$promotionid}&error=1");
            exit;
        }

    } else {
        // If there are errors, redirect back with error messages and form data
        $newPromo = [
            'description' => $description,
            'discount' => $discount,
            'startDate' => $startDate,
            'endDate' => $endDate
        ];

        $_SESSION['newPromo'] = $newPromo;
        $_SESSION['errors'] = $errors;

        header("Location: /views/admin/promoProfile.php?id={$promotionid}&error=1");
        exit;
    }
}
?>