<?php
require_once(__DIR__ . '/../includes/database/vouchersDA.php');
require_once(__DIR__ . '/../includes/database/userVoucherDA.php');
$voucherDA = new VoucherDA(); // Ensure this is the correct class for handling voucher DB operations
$userVoucherDA = new UserVoucherDA();

// Initialize variables
$totalAmount = isset($_POST['totalAmount']) ? floatval($_POST['totalAmount']) : 0;
$afterShipping = isset($_POST['afterShipping']) ? floatval($_POST['afterShipping']) : 0;
$voucher_id = isset($_POST['voucher_id']) ? $_POST['voucher_id'] : null;  // Fix here, use correct POST parameter for voucher_id
$orderID = isset($_POST['orderId']) ? $_POST['orderId'] : null;  // Fix here, use correct POST parameter for orderID
$userID = isset($_POST['userID']) ? $_POST['userID'] : null;  // Fix here, use correct POST parameter for userID

$discountAmount = 0;
$finalAmount = $afterShipping; // Default is no discount applied
$voucherError = '';
$voucherAppliedSuccess = false; // Boolean to track if voucher was successfully applied
$searchBy = $_GET['searchBy'] ?? '';
$sortBy = $_GET['sortBy'] ?? 'expiry_date';
$sortOrder = $_GET['sortOrder'] ?? 'ASC';
$page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
$itemsPerPage = 5; // Change as needed

// Check if a voucher is selected
if ($voucher_id && $userID) {
    // 1. Get voucher details from the `vouchers` table
    $voucherDetails = $userVoucherDA->getVoucherInfoByUVId($voucher_id);

    if ($voucherDetails) {
        // Fetch all user vouchers based on filters
        $vouchers = $userVoucherDA->getAllAvailableUserVouchersFiltered(0, $searchBy, $sortBy, $sortOrder, $page, $itemsPerPage, $userID);

        if ($vouchers) {
            // Check if the voucher is redeemed
            if ($vouchers[0]['is_redeemed'] == 1) {
                $voucherError = "This voucher has already been redeemed.";
            } elseif (strtotime($vouchers[0]['expiry_date']) < time()) {
                // Check if the voucher is expired
                $voucherError = "This voucher has expired.";
            } else {
                // Voucher is valid, calculate discount
                $discountAmount = ($voucherDetails['discountPercent'] / 100) * $totalAmount;

                // Apply limited price cap if needed
                if ($voucherDetails['limitedPrice'] > 0 && $discountAmount > $voucherDetails['limitedPrice']) {
                    $discountAmount = $voucherDetails['limitedPrice'];
                }

                // Calculate final amount
                $finalAmount = $totalAmount - $discountAmount;
                $finalAmount = max($finalAmount, 0); // Ensure the final amount doesn't go below 0

                // Set voucher applied success to true
                $voucherAppliedSuccess = true;
            }
        } else {
            // User doesn't have the selected voucher
            $voucherError = "You don't have the selected voucher.";
        }
    } else {
        // Voucher not found in the database or inactive
        $voucherError = "Invalid or inactive voucher.";
    }
} else {
    // Redirect to orderdetails.php with the order ID, final amount, and voucher details as query parameters
    header("Location: /views/order/orderdetails.php?orderId=" . urlencode($orderID) . 
        "&totalAmount=" . urlencode($finalAmount) . 
        "&voucher_id=" . urlencode($voucher_id) . 
        "&voucher_code=" . urlencode($voucherDetails['voucher_code']) . 
        "&discountAmount=" . urlencode($discountAmount) . 
        "&voucherAppliedSuccess=" . urlencode($voucherAppliedSuccess)); // Pass the boolean as a query parameter
    exit;
}

// If no error, redirect to the order details page
if (empty($voucherError) && $orderID) {
    // Redirect to orderdetails.php with the order ID, final amount, and voucher details as query parameters
    header("Location: /views/order/orderdetails.php?orderId=" . urlencode($orderID) . 
        "&totalAmount=" . urlencode($finalAmount) . 
        "&voucher_id=" . urlencode($voucher_id) . 
        "&voucher_code=" . urlencode($voucherDetails['voucher_code']) . 
        "&discountAmount=" . urlencode($discountAmount) . 
        "&voucherAppliedSuccess=" . urlencode($voucherAppliedSuccess)); // Pass the boolean as a query parameter
    exit;
}
?>
