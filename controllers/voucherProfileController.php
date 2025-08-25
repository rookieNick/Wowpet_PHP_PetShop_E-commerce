<?php
require_once(__DIR__ . '/../includes/database/vouchersDA.php');
session_start();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    
    // Initialize variables
    $errors = [];
    $voucherDA = new voucherDA();
    
    // Fetch form data
    $voucherId = trim($_POST['voucherId'] ?? '');
    $description = trim($_POST['description'] ?? '');
    $discountPercent = trim($_POST['discountPercent'] ?? '');
    $limitedPrice = trim($_POST['limitedPrice'] ?? '');
    $pointsRequired = trim($_POST['pointsRequired'] ?? '');

    date_default_timezone_set('Asia/Kuala_Lumpur');
    $created_date= date('Y-m-d H:i:s');
    $created_by = $_SESSION['user']['id'] ?? null;

    // Fetch voucher details for status
    $voucher = $voucherDA->getVoucherById($voucherId);
    $status = $voucher['status'] ?? 0;

    // Validate discount percentage
    if (!isset($discountPercent) || $discountPercent === '') {
        $errors[] = "Discount percentage cannot be empty.";
    } elseif ($discountPercent < 0 || $discountPercent > 99) {
        $errors[] = "Invalid discount percentage.";
    }

    // Validate limited price
    if (!isset($limitedPrice) || $limitedPrice === '') {
        $errors[] = "Limited price cannot be empty.";
    } elseif ($limitedPrice < 0) {
        $errors[] = "Limited price must be 0 or higher.";
    }

    // Validate points required
    if (!isset($pointsRequired) || $pointsRequired === '') {
        $errors[] = "Points required cannot be empty.";
    } elseif ($pointsRequired < 0) {
        $errors[] = "Points required must be 0 or higher.";
    }


    // If validation passes, update the voucher
    if (empty($errors)) {
        $newVoucher = [
            'voucherId' => $voucherId,
            'description' => $description,
            'discountPercent' => $discountPercent,
            'limitedPrice' => $limitedPrice,
            'pointsRequired' => $pointsRequired,
            'created_date' => $created_date,
            'created_by' => $created_by,
            'status' => $status
        ];

        if (isset($_POST['updateBtn'])) {
            $success = $voucherDA->updateVoucher($voucherId, $newVoucher);
        } elseif (isset($_POST['deactivateBtn'])) {
            $success = $voucherDA->setStatus($voucherId, 0);
        } elseif (isset($_POST['activateBtn'])) {
            $success = $voucherDA->setStatus($voucherId, 1);
        } else {
            error_log("No recognized button pressed");
        }

        if ($success) {
            unset($_SESSION['newVoucher']);
            header("Location: /views/admin/voucherProfile.php?id={$newVoucher['voucherId']}&success=1");
            exit;
        } else {
            $errors[] = "Failed to update the voucher. Please try again.";
        }
    }

    // If errors exist, redirect back with error messages and form data
    if (!empty($errors)) {
        $newVoucher = [
            'description' => $description,
            'discountPercent' => $discountPercent,
            'limitedPrice' => $limitedPrice,
            'pointsRequired' => $pointsRequired,
            'startDate' => $startDate,
            'endDate' => $endDate
        ];
        
        $_SESSION['errors'] = $errors;
        $_SESSION['newVoucher'] = $newVoucher;
        header("Location: /views/admin/voucherProfile.php?id={$voucherId}&error=1");
        exit;
    }
}
?>
