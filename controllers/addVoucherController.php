<?php
require_once(__DIR__ . '/../includes/database/vouchersDA.php');
require_once(__DIR__ . '/../includes/utilities/generateVoucherId.php');
session_start();
$user = isset($_SESSION['user']) ? $_SESSION['user'] : null;
$userid = $user['id'] ?? null;
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    // Initialize variables
    $errors = [];
    $voucherDA = new voucherDA();

    // Fetch form data
    $voucherId = generateVoucherId();
    $description = trim($_POST['description'] ?? '');
    $discount = trim($_POST['discount'] ?? '');
    $limitedPrice = trim($_POST['limitedPrice'] ?? '');
    $pointsRequired = trim($_POST['pointsRequired'] ?? '');
    $createdDate = date('Y-m-d H:i:s');
    $createdBy = $userid;
    $status = 1;

    // Validate inputs
    if (empty($description)) {
        $errors[] = "Description cannot be empty.";
    }
    if ($discount < 0 || $discount > 99) {
        $errors[] = "Invalid discount percentage.";
    }
    if ($limitedPrice < 0) {
        $errors[] = "Limited price cannot be negative.";
    }
    if ($pointsRequired < 0) {
        $errors[] = "Points required cannot be negative.";
    }

    // If validation passes, create the new voucher
    if (empty($errors)) {
        $newVoucher = [
            'voucher_id' => $voucherId,
            'description' => $description,
            'discountPercent' => $discount,
            'limitedPrice' => $limitedPrice,
            'points_required' => $pointsRequired,
            'created_date' => $createdDate,
            'created_by' => $createdBy,
            'status' => $status
        ];

        if ($voucherDA->addVoucher($newVoucher)) {
            unset($_SESSION['newVoucher']);

            header("Location: /views/admin/addVoucher.php?success=1");
            exit;
        }
            $errors[] = "Failed to add Voucher. Please try again.";
        
    }
        // If there are errors, redirect back with error messages and form data
        $newVoucher = [
            'description' => $description,
            'discount' => $discount,
            'limitedPrice' => $limitedPrice,
            'pointsRequired' => $pointsRequired
        ];

        $_SESSION['newVoucher'] = $newVoucher;
        $_SESSION['errors'] = $errors;

        header("Location: /views/admin/addVoucher.php?error=1");
        exit;
}
?>
