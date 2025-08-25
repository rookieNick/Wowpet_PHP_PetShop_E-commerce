<?php 
require_once(__DIR__ . '/../includes/database/vouchersDA.php');
require_once(__DIR__ . '/../includes/database/userVoucherDA.php');
require_once(__DIR__ . '/../includes/database/userDA.php');
session_start();
$voucherDA = new voucherDA();
$userVoucherDA = new userVoucherDA();
$userDA = new userDA();

if (isset($_GET['voucher_id'])) {
    $voucherId = $_GET['voucher_id'];
} else {
    die('Voucher ID not provided.');
}

$thisVoucher = $voucherDA->getVoucherById($voucherId);

if (!$thisVoucher) {
    die('Voucher not found.');
}

$pointsRequired = $thisVoucher['points_required'];
$user = isset($_SESSION['user']) ? $_SESSION['user'] : null;

$balancePoints = $user['memberPoint'] ?? 0;
$userId = $user['id'] ?? null;
if ($balancePoints < $pointsRequired) {
    die('Not enough points to claim this voucher.');
}

// Deduct points and update the user's points
$pointsAfterDeduction = $balancePoints - $pointsRequired;
$updateSuccess = $userDA->updateUserPoints($userId, $pointsAfterDeduction);

if ($updateSuccess) {
    // Update session data
    $userMemberPoint = $userDA->getRecord($userId);
    $_SESSION['user']['memberPoint'] = $userMemberPoint['memberPoint'];
    $getVoucherSuccess = $userVoucherDA->addUserVoucher($userId, $voucherId);

    if (!$getVoucherSuccess) {
        $userDA->updateUserPoints($userId, $balancePoints); // Rollback points
        die('Failed to claim voucher. Please try again.');
    }
    else{
        // Redirect or show success message
        header('Location: /views/voucher/claimVoucher.php?success=true');
        exit;
    }

    
} else {
    die('Failed to update user points. Please try again.');
}

?>