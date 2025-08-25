<?php 
require_once(__DIR__ . '/../includes/database/vouchersDA.php');
require_once(__DIR__ . '/../includes/database/userVoucherDA.php');
require_once(__DIR__ . '/../includes/database/userDA.php');
session_start();
$voucherDA = new voucherDA();
$userVoucherDA = new userVoucherDA();
$userDA = new userDA();

if (isset($_GET['userVoucherid'])) {
    $userVoucherid = $_GET['userVoucherid'];
} else {
    die('User Voucher ID not provided.');
}

$thisVoucher = $userVoucherDA->getUserVoucherById($userVoucherid);

$updateSuccess = $userVoucherDA->deleteUserVoucherById($userVoucherid, false);

if ($updateSuccess) {
    // Redirect or show success message
    header('Location: /views/voucher/voucher.php?removed=true');
    exit;
    
} else {
    error_log($userVoucherid);
    error_log($thisVoucher['user_voucher_id']);
    die('Failed to remove user voucher. Please try again.');
}

?>